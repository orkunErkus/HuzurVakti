<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;

class SettingController extends Controller
{
    public function logs(): void
    {
        $this->requireAdmin();

        $db = Database::getInstance();
        $input = $this->getInput();

        $page = max(1, (int) ($input['page'] ?? 1));
        $perPage = 50;
        $offset = ($page - 1) * $perPage;
        $action = $input['action'] ?? '';
        $userId = $input['user_id'] ?? '';
        $dateFrom = $input['date_from'] ?? '';
        $dateTo = $input['date_to'] ?? '';

        $where = '1=1';
        $params = [];

        if ($action) {
            $where .= " AND al.action = ?";
            $params[] = $action;
        }

        if ($userId) {
            $where .= " AND al.user_id = ?";
            $params[] = (int) $userId;
        }

        if ($dateFrom) {
            $where .= " AND al.created_at >= ?";
            $params[] = $dateFrom . ' 00:00:00';
        }

        if ($dateTo) {
            $where .= " AND al.created_at <= ?";
            $params[] = $dateTo . ' 23:59:59';
        }

        $total = (int) $db->fetch(
            "SELECT COUNT(*) as cnt FROM audit_logs al WHERE {$where}",
            $params
        )['cnt'];

        $logs = $db->fetchAll(
            "SELECT al.*, u.full_name as user_name, u.email as user_email
             FROM audit_logs al
             LEFT JOIN users u ON al.user_id = u.id
             WHERE {$where}
             ORDER BY al.created_at DESC
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        $actions = $db->fetchAll(
            "SELECT DISTINCT action FROM audit_logs ORDER BY action ASC"
        );

        $this->viewAdmin('settings/logs', [
            'title' => 'Denetim Günlükleri - Admin Panel',
            'logs' => $logs,
            'actions' => $actions,
            'currentPage' => $page,
            'totalPages' => (int) ceil($total / $perPage),
            'total' => $total,
            'filters' => [
                'action' => $action,
                'user_id' => $userId,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ],
        ]);
    }
}
