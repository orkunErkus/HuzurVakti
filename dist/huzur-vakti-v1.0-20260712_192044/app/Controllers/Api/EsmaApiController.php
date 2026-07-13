<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Database;

class EsmaApiController extends Controller
{
    public function index(): void
    {
        $input = $this->getInput();
        $page = (int) ($input['page'] ?? 1);
        $perPage = (int) ($input['per_page'] ?? 99);

        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $total = (int) $db->fetch("SELECT COUNT(*) as cnt FROM esmaul_husna")['cnt'];

        $esmas = $db->fetchAll(
            "SELECT * FROM esmaul_husna ORDER BY id ASC LIMIT {$perPage} OFFSET {$offset}"
        );

        $this->success([
            'data' => $esmas,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ]);
    }

    public function detail(string $id): void
    {
        $db = Database::getInstance();
        $esma = $db->fetch("SELECT * FROM esmaul_husna WHERE id = ?", [(int) $id]);

        if (!$esma) {
            $this->error('Esma bulunamadı.', [], 404);
            return;
        }

        $this->success(['esma' => $esma]);
    }
}
