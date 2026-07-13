<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class QuranController extends Controller
{
    public function index(): void
    {
        $db = Database::getInstance();

        $surahs = $db->fetchAll(
            "SELECT * FROM quran_surahs ORDER BY number ASC"
        );

        $user = $this->getAuthUser();
        $bookmarks = [];
        $lastRead = null;

        if ($user) {
            $bookmarks = $db->fetchAll(
                "SELECT qb.*, qs.turkish_name, qs.number as surah_number, qs.latin_name
                 FROM quran_bookmarks qb
                 JOIN quran_surahs qs ON qb.surah_id = qs.id
                 WHERE qb.user_id = ?
                 ORDER BY qb.created_at DESC",
                [$user['id']]
            );

            $lastRead = $db->fetch(
                "SELECT qrh.*, qs.turkish_name, qs.number as surah_number
                 FROM quran_reading_history qrh
                 JOIN quran_surahs qs ON qrh.surah_id = qs.id
                 WHERE qrh.user_id = ?
                 ORDER BY qrh.read_at DESC
                 LIMIT 1",
                [$user['id']]
            );

            $readStatusRows = $db->fetchAll(
                "SELECT surah_id, COUNT(*) as read_count
                 FROM quran_read_verses
                 WHERE user_id = ?
                 GROUP BY surah_id",
                [$user['id']]
            );
            $readStatus = [];
            foreach ($readStatusRows as $row) {
                $readStatus[$row['surah_id']] = (int) $row['read_count'];
            }
        } else {
            $readStatus = [];
        }

        $this->view('quran/index', [
            'title' => 'Kuran-ı Kerim - Huzur Vakti',
            'surahs' => $surahs,
            'bookmarks' => $bookmarks,
            'lastRead' => $lastRead,
            'readStatus' => $readStatus,
        ]);
    }

    public function surah(string $id): void
    {
        $db = Database::getInstance();
        $surahId = (int) $id;

        $surah = $db->fetch(
            "SELECT * FROM quran_surahs WHERE id = ? OR number = ?",
            [$surahId, $surahId]
        );

        if (!$surah) {
            $this->redirect('/kuran');
            return;
        }

        $verses = $db->fetchAll(
            "SELECT * FROM quran_verses WHERE surah_id = ? ORDER BY verse_number ASC",
            [$surah['id']]
        );

        $user = $this->getAuthUser();
        $readVerseNumbers = [];
        if ($user && !empty($verses)) {
            $firstVerse = $verses[0];
            $db->insert('quran_reading_history', [
                'user_id' => $user['id'],
                'surah_id' => $surah['id'],
                'verse_number' => $firstVerse['verse_number'],
                'page' => $firstVerse['page'] ?? null,
                'read_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $readRows = $db->fetchAll(
                "SELECT verse_number FROM quran_read_verses WHERE user_id = ? AND surah_id = ?",
                [$user['id'], $surah['id']]
            );
            $readVerseNumbers = array_column($readRows, 'verse_number');
        }

        $prevSurah = $db->fetch(
            "SELECT * FROM quran_surahs WHERE number = ?",
            [$surah['number'] - 1]
        );

        $nextSurah = $db->fetch(
            "SELECT * FROM quran_surahs WHERE number = ?",
            [$surah['number'] + 1]
        );

        $this->view('quran/surah', [
            'title' => $surah['turkish_name'] . ' - Kuran-ı Kerim',
            'surah' => $surah,
            'verses' => $verses,
            'prevSurah' => $prevSurah,
            'nextSurah' => $nextSurah,
            'readVerses' => $readVerseNumbers,
            'readCount' => count($readVerseNumbers),
            'totalVerses' => count($verses),
        ]);
    }

    public function juz(string $id): void
    {
        $db = Database::getInstance();
        $juzNumber = (int) $id;

        if ($juzNumber < 1 || $juzNumber > 30) {
            $this->redirect('/kuran');
            return;
        }

        $verses = $db->fetchAll(
            "SELECT qv.*, qs.turkish_name, qs.number as surah_number, qs.latin_name
             FROM quran_verses qv
             JOIN quran_surahs qs ON qv.surah_id = qs.id
             WHERE qv.juz = ?
             ORDER BY qs.number ASC, qv.verse_number ASC",
            [$juzNumber]
        );

        $surahsInJuz = [];
        foreach ($verses as $verse) {
            $surahId = $verse['surah_id'];
            if (!isset($surahsInJuz[$surahId])) {
                $surahsInJuz[$surahId] = [
                    'surah' => [
                        'id' => $surahId,
                        'turkish_name' => $verse['turkish_name'],
                        'number' => $verse['surah_number'],
                        'latin_name' => $verse['latin_name'],
                    ],
                    'verses' => [],
                ];
            }
            $surahsInJuz[$surahId]['verses'][] = $verse;
        }

        $readVerseNumbers = [];
        $user = $this->getAuthUser();
        if ($user) {
            $verseIds = array_column($verses, 'surah_id');
            if (!empty($verseIds)) {
                $placeholders = implode(',', array_fill(0, count($verseIds), '?'));
                $readRows = $db->fetchAll(
                    "SELECT surah_id, verse_number FROM quran_read_verses WHERE user_id = ? AND surah_id IN ($placeholders)",
                    array_merge([$user['id']], $verseIds)
                );
                foreach ($readRows as $row) {
                    $readVerseNumbers[$row['surah_id'] . '-' . $row['verse_number']] = true;
                }
            }
        }

        $this->view('quran/juz', [
            'title' => "Cuz {$juzNumber} - Kuran-ı Kerim",
            'juzNumber' => $juzNumber,
            'verses' => $verses,
            'surahsInJuz' => array_values($surahsInJuz),
            'prevJuz' => $juzNumber > 1 ? $juzNumber - 1 : null,
            'nextJuz' => $juzNumber < 30 ? $juzNumber + 1 : null,
            'readVerses' => $readVerseNumbers,
        ]);
    }

    public function page(string $id): void
    {
        $db = Database::getInstance();
        $pageNumber = (int) $id;

        if ($pageNumber < 1 || $pageNumber > 604) {
            $this->redirect('/kuran');
            return;
        }

        $verses = $db->fetchAll(
            "SELECT qv.*, qs.turkish_name, qs.number as surah_number, qs.latin_name
             FROM quran_verses qv
             JOIN quran_surahs qs ON qv.surah_id = qs.id
             WHERE qv.page = ?
             ORDER BY qs.number ASC, qv.verse_number ASC",
            [$pageNumber]
        );

        $user = $this->getAuthUser();
        $readVerseNumbers = [];
        if ($user && !empty($verses)) {
            $firstVerse = $verses[0];
            $existing = $db->fetch(
                "SELECT id FROM quran_reading_history WHERE user_id = ? AND surah_id = ? AND verse_number = ?",
                [$user['id'], $firstVerse['surah_id'], $firstVerse['verse_number']]
            );
            if (!$existing) {
                $db->insert('quran_reading_history', [
                    'user_id' => $user['id'],
                    'surah_id' => $firstVerse['surah_id'],
                    'verse_number' => $firstVerse['verse_number'],
                    'page' => $pageNumber,
                    'read_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $readRows = $db->fetchAll(
                "SELECT verse_number FROM quran_read_verses WHERE user_id = ? AND surah_id = ?",
                [$user['id'], $firstVerse['surah_id']]
            );
            $readVerseNumbers = array_column($readRows, 'verse_number');
        }

        $this->view('quran/page', [
            'title' => "Sayfa {$pageNumber} - Kuran-ı Kerim",
            'pageNumber' => $pageNumber,
            'verses' => $verses,
            'prevPage' => $pageNumber > 1 ? $pageNumber - 1 : null,
            'nextPage' => $pageNumber < 604 ? $pageNumber + 1 : null,
            'readVerses' => $readVerseNumbers,
        ]);
    }
}
