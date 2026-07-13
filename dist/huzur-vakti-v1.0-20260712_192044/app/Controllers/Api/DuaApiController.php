<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Database;

class DuaApiController extends Controller
{
    public function index(): void
    {
        $input = $this->getInput();
        $page = (int) ($input['page'] ?? 1);
        $perPage = (int) ($input['per_page'] ?? 20);

        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $total = (int) $db->fetch("SELECT COUNT(*) as cnt FROM duas")['cnt'];

        $duas = $db->fetchAll(
            "SELECT * FROM duas ORDER BY id ASC LIMIT {$perPage} OFFSET {$offset}"
        );

        $this->success([
            'data' => $duas,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ]);
    }

    public function detail(string $id): void
    {
        $db = Database::getInstance();
        $dua = $db->fetch("SELECT * FROM duas WHERE id = ?", [(int) $id]);

        if (!$dua) {
            $this->error('Dua bulunamadı.', [], 404);
            return;
        }

        $this->success(['dua' => $dua]);
    }

    public function byCategory(string $category): void
    {
        $input = $this->getInput();
        $page = (int) ($input['page'] ?? 1);
        $perPage = (int) ($input['per_page'] ?? 20);

        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;
        $searchTerm = "%{$category}%";

        $total = (int) $db->fetch(
            "SELECT COUNT(*) as cnt FROM duas WHERE category LIKE ? OR category_key LIKE ?",
            [$searchTerm, $searchTerm]
        )['cnt'];

        $duas = $db->fetchAll(
            "SELECT * FROM duas WHERE category LIKE ? OR category_key LIKE ? ORDER BY id ASC LIMIT {$perPage} OFFSET {$offset}",
            [$searchTerm, $searchTerm]
        );

        $this->success([
            'category' => $category,
            'data' => $duas,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ]);
    }

    public function random(): void
    {
        $db = Database::getInstance();
        $dua = $db->fetch("SELECT * FROM duas ORDER BY RAND() LIMIT 1");

        if (!$dua) {
            $this->error('Dua bulunamadı.', [], 404);
            return;
        }

        $this->success(['dua' => $dua]);
    }
}
