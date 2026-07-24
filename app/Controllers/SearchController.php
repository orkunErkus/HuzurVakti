<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class SearchController extends Controller
{
    public function index(): void
    {
        $db = Database::getInstance();
        $input = $this->getInput();
        $query = trim($input['q'] ?? '');

        $results = [
            'quran' => [],
            'hadith' => [],
            'dua' => [],
            'esma' => [],
        ];

        $totalResults = 0;

        if (strlen($query) >= 2) {
            $likeQuery = "%{$query}%";

            $results['quran'] = $db->fetchAll(
                "SELECT qv.*, qs.turkish_name, qs.number as surah_number, qs.latin_name
                 FROM quran_verses qv
                 JOIN quran_surahs qs ON qv.surah_id = qs.id
                 WHERE qv.translation LIKE ? OR qs.turkish_name LIKE ?
                 ORDER BY qs.number ASC, qv.verse_number ASC
                 LIMIT 20",
                [$likeQuery, $likeQuery]
            );

            $results['hadith'] = $db->fetchAll(
                "SELECT * FROM hadiths
                 WHERE (content LIKE ? OR title LIKE ? OR category LIKE ?) AND status = 'active'
                 ORDER BY id DESC
                 LIMIT 20",
                [$likeQuery, $likeQuery, $likeQuery]
            );

            $results['dua'] = $db->fetchAll(
                "SELECT id, title, translation as content, category, source, 'dua' as type
                 FROM duas
                 WHERE (title LIKE ? OR translation LIKE ?) AND status = 'active'
                 ORDER BY id DESC
                 LIMIT 20",
                [$likeQuery, $likeQuery]
            );

            $results['esma'] = $db->fetchAll(
                "SELECT id, pronunciation as title, turkish_meaning as content, arabic, 'esma' as type
                 FROM esmaul_husna
                 WHERE pronunciation LIKE ? OR turkish_meaning LIKE ? OR arabic LIKE ?
                 ORDER BY number ASC
                 LIMIT 20",
                [$likeQuery, $likeQuery, $likeQuery]
            );

            $totalResults = count($results['quran']) + count($results['hadith']) + count($results['dua']) + count($results['esma']);
        }

        $this->view('search/index', [
            'title' => 'Arama - Huzur Vakti',
            'query' => $query,
            'results' => $results,
            'totalResults' => $totalResults,
            'activeTab' => $input['type'] ?? 'all',
        ]);
    }
}
