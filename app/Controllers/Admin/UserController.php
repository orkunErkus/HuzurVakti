<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;

class UserController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $db = Database::getInstance();
        $input = $this->getInput();

        $page = max(1, (int) ($input['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        $search = $input['search'] ?? '';
        $role = $input['role'] ?? '';
        $status = $input['status'] ?? '';

        $where = '1=1';
        $params = [];

        if ($search) {
            $where .= " AND (full_name LIKE ? OR email LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        if ($role) {
            $where .= " AND role = ?";
            $params[] = $role;
        }

        if ($status) {
            $where .= " AND status = ?";
            $params[] = $status;
        }

        $total = (int) $db->fetch(
            "SELECT COUNT(*) as cnt FROM users WHERE {$where}",
            $params
        )['cnt'];

        $users = $db->fetchAll(
            "SELECT id, uuid, full_name, email, phone, role, status, language, theme, notification_enabled, last_login, created_at
             FROM users WHERE {$where}
             ORDER BY created_at DESC
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        $this->viewAdmin('users/index', [
            'title' => 'Kullanıcı Yönetimi - Admin Panel',
            'users' => $users,
            'currentPage' => $page,
            'totalPages' => (int) ceil($total / $perPage),
            'total' => $total,
            'search' => $search,
            'role' => $role,
            'status' => $status,
        ]);
    }

    public function detail(string $id): void
    {
        $this->requireAdmin();

        $db = Database::getInstance();
        $userId = (int) $id;

        $user = $db->fetch(
            "SELECT id, uuid, full_name, email, phone, role, status, language, theme, notification_enabled, email_verified_at, last_login, created_at, updated_at
             FROM users WHERE id = ?",
            [$userId]
        );

        if (!$user) {
            $this->redirect('/admin/kullanicilar');
            return;
        }

        $settings = $db->fetch(
            "SELECT * FROM user_settings WHERE user_id = ?",
            [$userId]
        );

        $stats = [
            'total_khatims' => $db->count('khatims', "user_id = ?", [$userId]),
            'completed_khatims' => $db->count('khatims', "user_id = ? AND status = 'completed'", [$userId]),
            'total_tasbih' => $db->count('tasbih_sessions', "user_id = ?", [$userId]),
            'quran_pages' => (int) $db->fetch(
                "SELECT COUNT(DISTINCT page) as cnt FROM quran_reading_history WHERE user_id = ? AND page IS NOT NULL",
                [$userId]
            )['cnt'],
            'favorites' => $db->count('favorites', "user_id = ?", [$userId]),
        ];

        $recentActivity = $db->fetchAll(
            "SELECT action, entity_type, entity_id, created_at
             FROM audit_logs WHERE user_id = ?
             ORDER BY created_at DESC LIMIT 20",
            [$userId]
        );

        $this->viewAdmin('users/detail', [
            'title' => $user['full_name'] . ' - Kullanıcı Detayı',
            'user' => $user,
            'settings' => $settings,
            'stats' => $stats,
            'recentActivity' => $recentActivity,
        ]);
    }

    public function update(string $id): void
    {
        $this->requireAdmin();

        $db = Database::getInstance();
        $userId = (int) $id;

        $user = $db->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
        if (!$user) {
            $this->redirect('/admin/kullanicilar');
            return;
        }

        $input = $this->getInput();

        $updateData = [
            'full_name' => $input['full_name'] ?? $user['full_name'],
            'email' => $input['email'] ?? $user['email'],
            'phone' => $input['phone'] ?? $user['phone'],
            'role' => $input['role'] ?? $user['role'],
            'status' => $input['status'] ?? $user['status'],
            'updated_at' => now(),
        ];

        if (!empty($input['password'])) {
            $updateData['password'] = password_hash($input['password'], PASSWORD_ARGON2ID);
        }

        $errors = $this->validate($updateData, [
            'full_name' => 'required|min:3|max:150',
            'email' => 'required|email',
            'role' => 'required|in:user,admin,super_admin',
            'status' => 'required|in:active,inactive,banned',
        ]);

        if (!empty($errors)) {
            $this->viewAdmin('users/detail', [
                'title' => $user['full_name'] . ' - Kullanıcı Detayı',
                'user' => $user,
                'errors' => $errors,
                'old' => $input,
            ]);
            return;
        }

        $existingEmail = $db->fetch(
            "SELECT id FROM users WHERE email = ? AND id != ?",
            [$updateData['email'], $userId]
        );
        if ($existingEmail) {
            $errors['email'] = ['Bu e-posta adresi zaten kullanımda.'];
            $this->viewAdmin('users/detail', [
                'title' => $user['full_name'] . ' - Kullanıcı Detayı',
                'user' => $user,
                'errors' => $errors,
                'old' => $input,
            ]);
            return;
        }

        $db->update('users', $updateData, 'id = ?', [$userId]);

        $db->insert('audit_logs', [
            'user_id' => $this->getAuthUser()['id'],
            'action' => 'update_user',
            'entity_type' => 'user',
            'entity_id' => $userId,
            'old_values' => json_encode([
                'full_name' => $user['full_name'],
                'role' => $user['role'],
                'status' => $user['status'],
            ]),
            'new_values' => json_encode([
                'full_name' => $updateData['full_name'],
                'role' => $updateData['role'],
                'status' => $updateData['status'],
            ]),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->redirect('/admin/kullanici/' . $userId);
    }

    public function delete(string $id): void
    {
        $this->requireAdmin();

        $db = Database::getInstance();
        $userId = (int) $id;

        $user = $db->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
        if (!$user) {
            $this->redirect('/admin/kullanicilar');
            return;
        }

        if ($user['role'] === 'super_admin') {
            $this->redirect('/admin/kullanicilar');
            return;
        }

        $currentUser = $this->getAuthUser();
        if ($currentUser['id'] == $userId) {
            $this->redirect('/admin/kullanicilar');
            return;
        }

        $db->delete('api_tokens', 'user_id = ?', [$userId]);
        $db->delete('user_settings', 'user_id = ?', [$userId]);
        $db->delete('tasbih_sessions', 'user_id = ?', [$userId]);
        $db->delete('khatims', 'user_id = ?', [$userId]);
        $db->delete('quran_bookmarks', 'user_id = ?', [$userId]);
        $db->delete('quran_reading_history', 'user_id = ?', [$userId]);
        $db->delete('favorites', 'user_id = ?', [$userId]);
        $db->delete('notifications', 'user_id = ?', [$userId]);
        $db->delete('user_devices', 'user_id = ?', [$userId]);
        $db->delete('users', 'id = ?', [$userId]);

        $db->insert('audit_logs', [
            'user_id' => $currentUser['id'],
            'action' => 'delete_user',
            'entity_type' => 'user',
            'entity_id' => $userId,
            'old_values' => json_encode([
                'full_name' => $user['full_name'],
                'email' => $user['email'],
            ]),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->redirect('/admin/kullanicilar');
    }
}
