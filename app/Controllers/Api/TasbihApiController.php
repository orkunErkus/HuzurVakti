<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Database;

class TasbihApiController extends Controller
{
    public function start(): void
    {
        $input = $this->getJsonInput();
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $errors = $this->validate($input, [
            'dhikr_type' => 'required|max:100',
        ]);

        if (!empty($errors)) {
            $this->error('Doğrulama hatası.', $errors, 422);
            return;
        }

        $db = Database::getInstance();
        $sessionId = $db->insert('tasbih_sessions', [
            'user_id' => $userId,
            'dhikr_type' => $input['dhikr_type'],
            'target_count' => $input['target_count'] ?? 33,
            'current_count' => 0,
        ]);

        $this->success([
            'session_id' => $sessionId,
            'dhikr_type' => $input['dhikr_type'],
            'target_count' => $input['target_count'] ?? 33,
            'current_count' => 0,
        ], 'Tasbih oturumu başlatıldı.', 201);
    }

    public function save(): void
    {
        $input = $this->getJsonInput();
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $errors = $this->validate($input, [
            'session_id' => 'required|numeric',
            'current_count' => 'required|numeric',
        ]);

        if (!empty($errors)) {
            $this->error('Doğrulama hatası.', $errors, 422);
            return;
        }

        $db = Database::getInstance();
        $session = $db->fetch(
            "SELECT * FROM tasbih_sessions WHERE id = ? AND user_id = ?",
            [$input['session_id'], $userId]
        );

        if (!$session) {
            $this->error('Oturum bulunamadı.', [], 404);
            return;
        }

        $currentCount = (int) $input['current_count'];
        $completed = $currentCount >= (int) $session['target_count'] ? 1 : 0;

        $db->update('tasbih_sessions', [
            'current_count' => $currentCount,
            'completed' => $completed,
        ], 'id = ? AND user_id = ?', [$input['session_id'], $userId]);

        $this->success([
            'session_id' => (int) $input['session_id'],
            'current_count' => $currentCount,
            'completed' => (bool) $completed,
        ], 'Tasbih kaydedildi.');
    }

    public function history(): void
    {
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $input = $this->getInput();
        $page = (int) ($input['page'] ?? 1);
        $perPage = (int) ($input['per_page'] ?? 20);

        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $total = (int) $db->fetch(
            "SELECT COUNT(*) as cnt FROM tasbih_sessions WHERE user_id = ?",
            [$userId]
        )['cnt'];

        $sessions = $db->fetchAll(
            "SELECT * FROM tasbih_sessions WHERE user_id = ? ORDER BY id DESC LIMIT {$perPage} OFFSET {$offset}",
            [$userId]
        );

        $this->success([
            'data' => $sessions,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ]);
    }

    public function deleteHistory(): void
    {
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $input = $this->getJsonInput();
        $sessionId = $input['session_id'] ?? null;

        $db = Database::getInstance();

        if ($sessionId) {
            $deleted = $db->delete('tasbih_sessions', 'id = ? AND user_id = ?', [$sessionId, $userId]);
            if (!$deleted) {
                $this->error('Oturum bulunamadı.', [], 404);
                return;
            }
        } else {
            $db->delete('tasbih_sessions', 'user_id = ?', [$userId]);
        }

        $this->success(null, 'Tasbih geçmişi silindi.');
    }
}
