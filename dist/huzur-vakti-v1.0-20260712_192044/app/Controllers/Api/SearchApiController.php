<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Database;

class SearchApiController extends Controller
{
    public function search(): void
    {
        $input = $this->getInput();
        $query = trim($input['q'] ?? '');

        if (strlen($query) < 2) {
            $this->error('Arama sorgusu en az 2 karakter olmalıdır.', [], 422);
            return;
        }

        $db = Database::getInstance();
        $searchTerm = "%{$query}%";
        $limit = (int) ($input['limit'] ?? 10);
        $type = $input['type'] ?? 'all';

        $results = [];

        if ($type === 'all' || $type === 'quran') {
            $quranResults = $db->fetchAll(
                "SELECT v.id, v.surah_id, v.verse_number as ayet_number, v.translation as content,
                        s.turkish_name as title, s.latin_name, 'quran' as type
                 FROM quran_verses v
                 JOIN quran_surahs s ON v.surah_id = s.id
                 WHERE v.translation LIKE ? OR s.turkish_name LIKE ?
                 LIMIT ?",
                [$searchTerm, $searchTerm, $limit]
            );
            $results = array_merge($results, $quranResults);
        }

        if ($type === 'all' || $type === 'hadith') {
            $hadithResults = $db->fetchAll(
                "SELECT id, title, content, category, source, 'hadith' as type
                 FROM hadiths
                 WHERE (title LIKE ? OR content LIKE ?) AND status = 'active'
                 LIMIT ?",
                [$searchTerm, $searchTerm, $limit]
            );
            $results = array_merge($results, $hadithResults);
        }

        if ($type === 'all' || $type === 'dua') {
            $duaResults = $db->fetchAll(
                "SELECT id, title, translation as content, category, source, 'dua' as type
                 FROM duas
                 WHERE (title LIKE ? OR translation LIKE ?) AND status = 'active'
                 LIMIT ?",
                [$searchTerm, $searchTerm, $limit]
            );
            $results = array_merge($results, $duaResults);
        }

        if ($type === 'all' || $type === 'esma') {
            $esmaResults = $db->fetchAll(
                "SELECT id, pronunciation as title, turkish_meaning as content, arabic, 'esma' as type
                 FROM esmaul_husna
                 WHERE pronunciation LIKE ? OR turkish_meaning LIKE ? OR arabic LIKE ?
                 LIMIT ?",
                [$searchTerm, $searchTerm, $searchTerm, $limit]
            );
            $results = array_merge($results, $esmaResults);
        }

        $counts = [
            'quran' => count(array_filter($results, fn($r) => $r['type'] === 'quran')),
            'hadith' => count(array_filter($results, fn($r) => $r['type'] === 'hadith')),
            'dua' => count(array_filter($results, fn($r) => $r['type'] === 'dua')),
            'esma' => count(array_filter($results, fn($r) => $r['type'] === 'esma')),
        ];

        $this->success([
            'query' => $query,
            'total' => count($results),
            'results' => array_slice($results, 0, $limit),
            'counts' => $counts,
        ]);
    }
}
