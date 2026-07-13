<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Database;

class KhatimApiController extends Controller
{
    public function create(): void
    {
        $input = $this->getJsonInput();
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $errors = $this->validate($input, [
            'title' => 'required|max:255',
        ]);

        if (!empty($errors)) {
            $this->error('Doğrulama hatası.', $errors, 422);
            return;
        }

        $db = Database::getInstance();
        $khatimId = $db->insert('khatims', [
            'user_id' => $userId,
            'title' => $input['title'],
            'description' => $input['description'] ?? null,
            'total_pages' => 604,
            'completed_pages' => 0,
            'status' => 'active',
        ]);

        $this->success([
            'khatim_id' => $khatimId,
            'title' => $input['title'],
            'total_pages' => 604,
            'completed_pages' => 0,
            'status' => 'active',
        ], 'Khatim oluşturuldu.', 201);
    }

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
        $status = $input['status'] ?? null;

        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $where = 'user_id = ?';
        $params = [$userId];

        if ($status) {
            $where .= " AND status = ?";
            $params[] = $status;
        }

        $total = (int) $db->fetch(
            "SELECT COUNT(*) as cnt FROM khatims WHERE {$where}",
            $params
        )['cnt'];

        $khatims = $db->fetchAll(
            "SELECT * FROM khatims WHERE {$where} ORDER BY id DESC LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        $khatims = array_map(function ($khatim) use ($db) {
            $progress = $db->fetch(
                "SELECT * FROM khatim_progress WHERE khatim_id = ? ORDER BY page_number ASC",
                [$khatim['id']]
            );
            $khatim['progress'] = $progress ? [$progress] : [];
            $khatim['progress_percentage'] = $khatim['total_pages'] > 0
                ? round(($khatim['completed_pages'] / $khatim['total_pages']) * 100, 2)
                : 0;
            return $khatim;
        }, $khatims);

        $this->success([
            'data' => $khatims,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ]);
    }

    public function updateProgress(): void
    {
        $input = $this->getJsonInput();
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $errors = $this->validate($input, [
            'khatim_id' => 'required|numeric',
            'page_number' => 'required|numeric',
        ]);

        if (!empty($errors)) {
            $this->error('Doğrulama hatası.', $errors, 422);
            return;
        }

        $db = Database::getInstance();
        $khatim = $db->fetch(
            "SELECT * FROM khatims WHERE id = ? AND user_id = ?",
            [$input['khatim_id'], $userId]
        );

        if (!$khatim) {
            $this->error('Khatim bulunamadı.', [], 404);
            return;
        }

        $pageNumber = (int) $input['page_number'];
        if ($pageNumber < 1 || $pageNumber > (int) $khatim['total_pages']) {
            $this->error('Geçersiz sayfa numarası.', [], 422);
            return;
        }

        $existingProgress = $db->fetch(
            "SELECT id FROM khatim_progress WHERE khatim_id = ? AND page_number = ?",
            [$input['khatim_id'], $pageNumber]
        );

        if ($existingProgress) {
            $db->delete('khatim_progress', 'id = ?', [$existingProgress['id']]);
            $newCompleted = max(0, (int) $khatim['completed_pages'] - 1);
        } else {
            $db->insert('khatim_progress', [
                'khatim_id' => $input['khatim_id'],
                'page_number' => $pageNumber,
            ]);
            $newCompleted = (int) $khatim['completed_pages'] + 1;
        }

        $status = $newCompleted >= (int) $khatim['total_pages'] ? 'completed' : 'active';
        $db->update('khatims', [
            'completed_pages' => $newCompleted,
            'status' => $status,
        ], 'id = ?', [$input['khatim_id']]);

        $this->success([
            'khatim_id' => (int) $input['khatim_id'],
            'completed_pages' => $newCompleted,
            'total_pages' => (int) $khatim['total_pages'],
            'status' => $status,
        ], 'İlerleme güncellendi.');
    }

    public function delete(string $id): void
    {
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $db = Database::getInstance();
        $khatim = $db->fetch(
            "SELECT * FROM khatims WHERE id = ? AND user_id = ?",
            [(int) $id, $userId]
        );

        if (!$khatim) {
            $this->error('Khatim bulunamadı.', [], 404);
            return;
        }

        $db->delete('khatim_progress', 'khatim_id = ?', [(int) $id]);
        $db->delete('khatims', 'id = ? AND user_id = ?', [(int) $id, $userId]);

        $this->success(null, 'Khatim silindi.');
    }
}
