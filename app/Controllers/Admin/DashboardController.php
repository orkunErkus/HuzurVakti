<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $db = Database::getInstance();

        $stats = [
            'total_users' => $db->count('users'),
            'active_users' => $db->count('users', "status = 'active'"),
            'total_khatims' => $db->count('khatims'),
            'active_khatims' => $db->count('khatims', "status = 'active'"),
            'completed_khatims' => $db->count('khatims', "status = 'completed'"),
            'total_tasbih_sessions' => $db->count('tasbih_sessions'),
            'total_quran_bookmarks' => $db->count('quran_bookmarks'),
            'total_feedback' => $db->count('feedback'),
            'new_feedback' => $db->count('feedback', "status = 'new'"),
        ];

        $recentUsers = $db->fetchAll(
            "SELECT id, full_name, email, role, status, created_at
             FROM users ORDER BY created_at DESC LIMIT 10"
        );

        $recentKhatims = $db->fetchAll(
            "SELECT k.*, u.full_name as user_name
             FROM khatims k
             JOIN users u ON k.user_id = u.id
             ORDER BY k.created_at DESC LIMIT 10"
        );

        $recentFeedback = $db->fetchAll(
            "SELECT f.*, u.full_name as user_name
             FROM feedback f
             LEFT JOIN users u ON f.user_id = u.id
             ORDER BY f.created_at DESC LIMIT 10"
        );

        $this->viewAdmin('dashboard/index', [
            'title' => 'Admin Panel - Huzur Vakti',
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'recentKhatims' => $recentKhatims,
            'recentFeedback' => $recentFeedback,
        ]);
    }

    public function statistics(): void
    {
        $this->requireAdmin();

        $db = Database::getInstance();

        $dailyLogins = $db->fetchAll(
            "SELECT DATE(created_at) as date, COUNT(*) as count
             FROM audit_logs WHERE action = 'login'
             AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
             GROUP BY DATE(created_at)
             ORDER BY date ASC"
        );

        $userRoles = $db->fetchAll(
            "SELECT role, COUNT(*) as count FROM users GROUP BY role"
        );

        $khatimStats = $db->fetchAll(
            "SELECT status, COUNT(*) as count FROM khatims GROUP BY status"
        );

        $feedbackStats = $db->fetchAll(
            "SELECT status, COUNT(*) as count FROM feedback GROUP BY status"
        );

        $this->viewAdmin('dashboard/statistics', [
            'title' => 'İstatistikler - Admin Panel',
            'dailyLogins' => $dailyLogins,
            'userRoles' => $userRoles,
            'khatimStats' => $khatimStats,
            'feedbackStats' => $feedbackStats,
        ]);
    }

    public function sendNotification(): void
    {
        $this->requireAdmin();

        $db = Database::getInstance();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $errors = $this->validate($input, [
                'title' => 'required|max:200',
                'body' => 'required',
                'type' => 'required|in:general,prayer,quran,event',
            ]);

            if (!empty($errors)) {
                $this->viewAdmin('dashboard/send-notification', [
                    'title' => 'Bildirim Gönder - Admin Panel',
                    'errors' => $errors,
                    'old' => $input,
                ]);
                return;
            }

            $targetType = $input['target_type'] ?? 'all';
            $targetUserIds = [];

            if ($targetType === 'specific' && !empty($input['user_ids'])) {
                $targetUserIds = array_map('intval', $input['user_ids']);
            } elseif ($targetType === 'all') {
                $allUsers = $db->fetchAll("SELECT id FROM users WHERE status = 'active'");
                $targetUserIds = array_column($allUsers, 'id');
            }

            $insertCount = 0;
            foreach ($targetUserIds as $userId) {
                $db->insert('notifications', [
                    'user_id' => $userId,
                    'type' => $input['type'],
                    'title' => $input['title'],
                    'body' => $input['body'],
                    'sent_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $insertCount++;
            }

            $db->insert('audit_logs', [
                'user_id' => $this->getAuthUser()['id'],
                'action' => 'send_notification',
                'entity_type' => 'notification',
                'new_values' => json_encode([
                    'title' => $input['title'],
                    'target_type' => $targetType,
                    'recipient_count' => $insertCount,
                ]),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->viewAdmin('dashboard/send-notification', [
                'title' => 'Bildirim Gönder - Admin Panel',
                'success' => "{$insertCount} kullanıcıya bildirim gönderildi.",
            ]);
            return;
        }

        $this->viewAdmin('dashboard/send-notification', [
            'title' => 'Bildirim Gönder - Admin Panel',
        ]);
    }
}
