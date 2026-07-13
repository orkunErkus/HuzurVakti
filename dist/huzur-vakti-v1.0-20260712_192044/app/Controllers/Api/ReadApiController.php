<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Database;

class ReadApiController extends Controller
{
    public function toggle(): void
    {
        $userId = $this->getAuthUser()['id'] ?? null;
        if (!$userId) {
            $this->error('Giris yapmaniz gerekiyor.', [], 401);
            return;
        }

        $input = $this->getJsonInput();
        $errors = $this->validate($input, [
            'surah_id' => 'required|numeric',
            'verse_number' => 'required|numeric',
        ]);

        if (!empty($errors)) {
            $this->error('Dogrulama hatasi.', $errors, 422);
            return;
        }

        $db = Database::getInstance();
        $surahId = (int) $input['surah_id'];
        $verseNumber = (int) $input['verse_number'];

        $existing = $db->fetch(
            "SELECT id FROM quran_read_verses WHERE user_id = ? AND surah_id = ? AND verse_number = ?",
            [$userId, $surahId, $verseNumber]
        );

        if ($existing) {
            $db->delete('quran_read_verses', 'id = ?', [$existing['id']]);
            $this->success(['read' => false], 'Ayet isaretlenmedi.');
        } else {
            $db->insert('quran_read_verses', [
                'user_id' => $userId,
                'surah_id' => $surahId,
                'verse_number' => $verseNumber,
            ]);
            $this->success(['read' => true], 'Ayet okundu olarak isaretlendi.');
        }
    }

    public function toggleAll(): void
    {
        $userId = $this->getAuthUser()['id'] ?? null;
        if (!$userId) {
            $this->error('Giris yapmaniz gerekiyor.', [], 401);
            return;
        }

        $input = $this->getJsonInput();
        $errors = $this->validate($input, [
            'surah_id' => 'required|numeric',
        ]);

        if (!empty($errors)) {
            $this->error('Dogrulama hatasi.', $errors, 422);
            return;
        }

        $db = Database::getInstance();
        $surahId = (int) $input['surah_id'];

        $totalVerses = $db->fetch(
            "SELECT COUNT(*) as cnt FROM quran_verses WHERE surah_id = ?",
            [$surahId]
        )['cnt'];

        $readCount = $db->fetch(
            "SELECT COUNT(*) as cnt FROM quran_read_verses WHERE user_id = ? AND surah_id = ?",
            [$userId, $surahId]
        )['cnt'];

        if ($readCount >= $totalVerses) {
            $db->query("DELETE FROM quran_read_verses WHERE user_id = ? AND surah_id = ?", [$userId, $surahId]);
            $this->success(['read' => false, 'read_count' => 0, 'total' => $totalVerses], 'Tum ayetler isaretleri kaldirildi.');
        } else {
            $existing = $db->fetchAll(
                "SELECT verse_number FROM quran_read_verses WHERE user_id = ? AND surah_id = ?",
                [$userId, $surahId]
            );
            $existingNums = array_column($existing, 'verse_number');

            $allVerses = $db->fetchAll(
                "SELECT verse_number FROM quran_verses WHERE surah_id = ? ORDER BY verse_number ASC",
                [$surahId]
            );

            foreach ($allVerses as $v) {
                if (!in_array($v['verse_number'], $existingNums)) {
                    $db->insert('quran_read_verses', [
                        'user_id' => $userId,
                        'surah_id' => $surahId,
                        'verse_number' => $v['verse_number'],
                    ]);
                }
            }

            $this->success(['read' => true, 'read_count' => $totalVerses, 'total' => $totalVerses], 'Tum ayetler okundu olarak isaretlendi.');
        }
    }

    public function status(): void
    {
        $userId = $this->getAuthUser()['id'] ?? null;
        if (!$userId) {
            $this->error('Giris yapmaniz gerekiyor.', [], 401);
            return;
        }

        $surahId = (int) ($this->getInput()['surah_id'] ?? 0);
        if ($surahId <= 0) {
            $this->error('surah_id gerekli.', [], 422);
            return;
        }

        $db = Database::getInstance();

        $readVerses = $db->fetchAll(
            "SELECT verse_number FROM quran_read_verses WHERE user_id = ? AND surah_id = ?",
            [$userId, $surahId]
        );

        $totalVerses = $db->fetch(
            "SELECT COUNT(*) as cnt FROM quran_verses WHERE surah_id = ?",
            [$surahId]
        )['cnt'];

        $this->success([
            'read_verses' => array_column($readVerses, 'verse_number'),
            'read_count' => count($readVerses),
            'total' => $totalVerses,
        ]);
    }

    public function allStatus(): void
    {
        $userId = $this->getAuthUser()['id'] ?? null;
        if (!$userId) {
            $this->error('Giris yapmaniz gerekiyor.', [], 401);
            return;
        }

        $db = Database::getInstance();

        $status = $db->fetchAll(
            "SELECT surah_id, COUNT(*) as read_count
             FROM quran_read_verses
             WHERE user_id = ?
             GROUP BY surah_id",
            [$userId]
        );

        $this->success(['status' => $status]);
    }
}
