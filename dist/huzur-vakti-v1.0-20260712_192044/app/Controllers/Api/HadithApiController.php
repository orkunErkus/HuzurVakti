<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Database;

class HadithApiController extends Controller
{
    public function index(): void
    {
        $input = $this->getInput();
        $page = (int) ($input['page'] ?? 1);
        $perPage = (int) ($input['per_page'] ?? 20);
        $collection = $input['collection'] ?? null;

        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $where = '1=1';
        $params = [];

        if ($collection) {
            $where .= " AND collection = ?";
            $params[] = $collection;
        }

        $total = (int) $db->fetch("SELECT COUNT(*) as cnt FROM hadiths WHERE {$where}", $params)['cnt'];

        $hadiths = $db->fetchAll(
            "SELECT * FROM hadiths WHERE {$where} ORDER BY id ASC LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        $this->success([
            'data' => $hadiths,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ]);
    }

    public function detail(string $id): void
    {
        $db = Database::getInstance();
        $hadith = $db->fetch("SELECT * FROM hadiths WHERE id = ?", [(int) $id]);

        if (!$hadith) {
            $this->error('Hadis bulunamadı.', [], 404);
            return;
        }

        $this->success(['hadith' => $hadith]);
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
            "SELECT COUNT(*) as cnt FROM hadiths WHERE category LIKE ? OR category_key LIKE ?",
            [$searchTerm, $searchTerm]
        )['cnt'];

        $hadiths = $db->fetchAll(
            "SELECT * FROM hadiths WHERE category LIKE ? OR category_key LIKE ? ORDER BY id ASC LIMIT {$perPage} OFFSET {$offset}",
            [$searchTerm, $searchTerm]
        );

        $this->success([
            'category' => $category,
            'data' => $hadiths,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ]);
    }

    public function random(): void
    {
        $db = Database::getInstance();
        $hadith = $db->fetch("SELECT * FROM hadiths ORDER BY RAND() LIMIT 1");

        if (!$hadith) {
            $this->error('Hadis bulunamadı.', [], 404);
            return;
        }

        $this->success(['hadith' => $hadith]);
    }
}
