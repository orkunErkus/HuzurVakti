<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class HadithController extends Controller
{
    public function index(): void
    {
        $db = Database::getInstance();
        $input = $this->getInput();
        $page = max(1, (int) ($input['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $total = $db->count('hadiths', "status = 'active'");
        $hadiths = $db->fetchAll(
            "SELECT * FROM hadiths WHERE status = 'active' ORDER BY id DESC LIMIT {$perPage} OFFSET {$offset}"
        );

        $categories = $db->fetchAll(
            "SELECT category, COUNT(*) as count FROM hadiths WHERE status = 'active' GROUP BY category ORDER BY count DESC"
        );

        $dailyHadith = $db->fetch(
            "SELECT h.*
             FROM daily_content dc
             JOIN hadiths h ON dc.content_id = h.id
             WHERE dc.date = ? AND dc.type = 'hadith'
             LIMIT 1",
            [date('Y-m-d')]
        );

        $this->view('hadith/index', [
            'title' => 'Hadis-i Şerifler - Huzur Vakti',
            'hadiths' => $hadiths,
            'categories' => $categories,
            'dailyHadith' => $dailyHadith,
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

        $total = $db->count('hadiths', "category = ? AND status = 'active'", [$category]);
        $hadiths = $db->fetchAll(
            "SELECT * FROM hadiths WHERE category = ? AND status = 'active' ORDER BY id ASC LIMIT {$perPage} OFFSET {$offset}",
            [$category]
        );

        $categories = $db->fetchAll(
            "SELECT category, COUNT(*) as count FROM hadiths WHERE status = 'active' GROUP BY category ORDER BY count DESC"
        );

        $this->view('hadith/category', [
            'title' => $category . ' - Hadis-i Şerifler',
            'hadiths' => $hadiths,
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
        $hadithId = (int) $id;

        $hadith = $db->fetch(
            "SELECT * FROM hadiths WHERE id = ? AND status = 'active'",
            [$hadithId]
        );

        if (!$hadith) {
            $this->redirect('/hadis');
            return;
        }

        $relatedHadiths = $db->fetchAll(
            "SELECT * FROM hadiths WHERE category = ? AND id != ? AND status = 'active' ORDER BY RAND() LIMIT 5",
            [$hadith['category'], $hadithId]
        );

        $this->view('hadith/detail', [
            'title' => ($hadith['title'] ?? 'Hadis') . ' - Hadis-i Şerifler',
            'hadith' => $hadith,
            'relatedHadiths' => $relatedHadiths,
        ]);
    }
}
