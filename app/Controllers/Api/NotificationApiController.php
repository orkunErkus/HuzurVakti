<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Database;

class NotificationApiController extends Controller
{
    public function index(): void
    {
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $input = $this->getInput();
        $page = (int) ($input['page'] ?? 1);
        $perPage = (int) ($input['per_page'] ?? 20);
        $unreadOnly = ($input['unread_only'] ?? 'false') === 'true';

        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $where = 'user_id = ?';
        $params = [$userId];

        if ($unreadOnly) {
            $where .= " AND is_read = 0";
        }

        $total = (int) $db->fetch(
            "SELECT COUNT(*) as cnt FROM notifications WHERE {$where}",
            $params
        )['cnt'];

        $unreadCount = (int) $db->fetch(
            "SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0",
            [$userId]
        )['cnt'];

        $notifications = $db->fetchAll(
            "SELECT * FROM notifications WHERE {$where} ORDER BY id DESC LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        $this->success([
            'data' => $notifications,
            'unread_count' => $unreadCount,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ]);
    }

    public function markRead(): void
    {
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $input = $this->getJsonInput();
        $notificationId = $input['id'] ?? null;

        $db = Database::getInstance();

        if ($notificationId) {
            $db->update(
                'notifications',
                ['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')],
                'id = ? AND user_id = ?',
                [$notificationId, $userId]
            );
        } else {
            $db->update(
                'notifications',
                ['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')],
                'user_id = ? AND is_read = 0',
                [$userId]
            );
        }

        $this->success(null, 'Bildirimler okundu olarak işaretlendi.');
    }

    public function delete(string $id): void
    {
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $db = Database::getInstance();
        $deleted = $db->delete('notifications', 'id = ? AND user_id = ?', [(int) $id, $userId]);

        if (!$deleted) {
            $this->error('Bildirim bulunamadı.', [], 404);
            return;
        }

        $this->success(null, 'Bildirim silindi.');
    }
}
