<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Database;

class FavoriteApiController extends Controller
{
    public function add(): void
    {
        $input = $this->getJsonInput();
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $errors = $this->validate($input, [
            'item_type' => 'required|in:quran,hadith,dua,esma',
            'item_id' => 'required|numeric',
        ]);

        if (!empty($errors)) {
            $this->error('Doğrulama hatası.', $errors, 422);
            return;
        }

        $db = Database::getInstance();

        $existing = $db->fetch(
            "SELECT id FROM favorites WHERE user_id = ? AND item_type = ? AND item_id = ?",
            [$userId, $input['item_type'], $input['item_id']]
        );

        if ($existing) {
            $this->error('Bu öğe zaten favorilerde.', [], 409);
            return;
        }

        $favoriteId = $db->insert('favorites', [
            'user_id' => $userId,
            'item_type' => $input['item_type'],
            'item_id' => $input['item_id'],
        ]);

        $this->success([
            'id' => $favoriteId,
            'item_type' => $input['item_type'],
            'item_id' => $input['item_id'],
        ], 'Favorilere eklendi.', 201);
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
        $type = $input['type'] ?? null;

        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $where = 'user_id = ?';
        $params = [$userId];

        if ($type) {
            $where .= " AND item_type = ?";
            $params[] = $type;
        }

        $total = (int) $db->fetch(
            "SELECT COUNT(*) as cnt FROM favorites WHERE {$where}",
            $params
        )['cnt'];

        $favorites = $db->fetchAll(
            "SELECT * FROM favorites WHERE {$where} ORDER BY id DESC LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        $this->success([
            'data' => $favorites,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ]);
    }

    public function remove(): void
    {
        $input = $this->getJsonInput();
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $favoriteId = $input['id'] ?? null;
        $itemType = $input['item_type'] ?? null;
        $itemId = $input['item_id'] ?? null;

        $db = Database::getInstance();

        if ($favoriteId) {
            $deleted = $db->delete('favorites', 'id = ? AND user_id = ?', [$favoriteId, $userId]);
        } elseif ($itemType && $itemId) {
            $deleted = $db->delete(
                'favorites',
                'user_id = ? AND item_type = ? AND item_id = ?',
                [$userId, $itemType, $itemId]
            );
        } else {
            $this->error('ID, item_type ve item_id parametrelerinden biri gerekli.', [], 422);
            return;
        }

        if (!$deleted) {
            $this->error('Favori bulunamadı.', [], 404);
            return;
        }

        $this->success(null, 'Favorilerden kaldırıldı.');
    }
}
