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
        $now = date('Y-m-d H:i:s');
        $khatimId = $db->insert('khatims', [
            'user_id' => $userId,
            'title' => $input['title'],
            'start_date' => date('Y-m-d'),
            'target_juz' => 30,
            'completed_juz' => 0,
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->success([
            'khatim_id' => $khatimId,
            'title' => $input['title'],
            'target_juz' => 30,
            'completed_juz' => 0,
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
            'juz_number' => 'required|numeric',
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

        $juzNumber = (int) $input['juz_number'];
        if ($juzNumber < 1 || $juzNumber > 30) {
            $this->error('Geçersiz cüz numarası.', [], 422);
            return;
        }

        $existingProgress = $db->fetch(
            "SELECT id FROM khatim_progress WHERE khatim_id = ? AND juz_number = ?",
            [$input['khatim_id'], $juzNumber]
        );

        if ($existingProgress) {
            $db->delete('khatim_progress', 'id = ?', [$existingProgress['id']]);
            $newCompleted = max(0, (int) $khatim['completed_juz'] - 1);
        } else {
            $db->insert('khatim_progress', [
                'khatim_id' => $input['khatim_id'],
                'juz_number' => $juzNumber,
                'completed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $newCompleted = (int) $khatim['completed_juz'] + 1;
        }

        $targetJuz = (int) ($khatim['target_juz'] ?? 30);
        $status = $newCompleted >= $targetJuz ? 'completed' : 'active';
        $db->update('khatims', [
            'completed_juz' => $newCompleted,
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [$input['khatim_id']]);

        $this->success([
            'khatim_id' => (int) $input['khatim_id'],
            'completed_juz' => $newCompleted,
            'target_juz' => $targetJuz,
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
