<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class DuaController extends Controller
{
    public function index(): void
    {
        $db = Database::getInstance();
        $input = $this->getInput();
        $page = max(1, (int) ($input['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $total = $db->count('duas', "status = 'active'");
        $duas = $db->fetchAll(
            "SELECT * FROM duas WHERE status = 'active' ORDER BY id DESC LIMIT {$perPage} OFFSET {$offset}"
        );

        $categories = $db->fetchAll(
            "SELECT category, COUNT(*) as count FROM duas WHERE status = 'active' GROUP BY category ORDER BY count DESC"
        );

        $dailyDua = $db->fetch(
            "SELECT d.*
             FROM daily_content dc
             JOIN duas d ON dc.content_id = d.id
             WHERE dc.date = ? AND dc.type = 'dua'
             LIMIT 1",
            [date('Y-m-d')]
        );

        $this->view('dua/index', [
            'title' => 'Dualar - Huzur Vakti',
            'duas' => $duas,
            'categories' => $categories,
            'dailyDua' => $dailyDua,
            'currentPage' => $page,
            'totalPages' => (int) ceil($total / $perPage),
            'total' => $total,
        ]);
    }

    public function category(string $category): void
    {
        $db = Database::getInstance();
        $input = $this->getInput();
        $page = max(1, (int) ($input['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $category = urldecode($category);

        $total = $db->count('duas', "category = ? AND status = 'active'", [$category]);
        $duas = $db->fetchAll(
            "SELECT * FROM duas WHERE category = ? AND status = 'active' ORDER BY id ASC LIMIT {$perPage} OFFSET {$offset}",
            [$category]
        );

        $categories = $db->fetchAll(
            "SELECT category, COUNT(*) as count FROM duas WHERE status = 'active' GROUP BY category ORDER BY count DESC"
        );

        $this->view('dua/category', [
            'title' => $category . ' - Dualar',
            'duas' => $duas,
            'category' => $category,
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => (int) ceil($total / $perPage),
            'total' => $total,
        ]);
    }

    public function detail(string $id): void
    {
        $db = Database::getInstance();
        $duaId = (int) $id;

        $dua = $db->fetch(
            "SELECT * FROM duas WHERE id = ? AND status = 'active'",
            [$duaId]
        );

        if (!$dua) {
            $this->redirect('/dualar');
            return;
        }

        $relatedDuas = $db->fetchAll(
            "SELECT * FROM duas WHERE category = ? AND id != ? AND status = 'active' ORDER BY RAND() LIMIT 5",
            [$dua['category'], $duaId]
        );

        $this->view('dua/detail', [
            'title' => $dua['title'] . ' - Dualar',
            'dua' => $dua,
            'relatedDuas' => $relatedDuas,
        ]);
    }
}
