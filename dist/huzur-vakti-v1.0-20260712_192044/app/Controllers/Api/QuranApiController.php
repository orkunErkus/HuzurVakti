<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Database;

class QuranApiController extends Controller
{
    public function surahs(): void
    {
        $db = Database::getInstance();
        $surahs = $db->fetchAll("SELECT * FROM quran_surahs ORDER BY number ASC");

        $this->success(['surahs' => $surahs]);
    }

    public function surah(string $id): void
    {
        $db = Database::getInstance();
        $surah = $db->fetch("SELECT * FROM quran_surahs WHERE id = ? OR number = ?", [$id, $id]);

        if (!$surah) {
            $this->error('Sure bulunamadı.', [], 404);
            return;
        }

        $verses = $db->fetchAll(
            "SELECT * FROM quran_verses WHERE surah_id = ? ORDER BY ayah_number ASC",
            [$surah['id']]
        );

        $this->success([
            'surah' => $surah,
            'verses' => $verses,
        ]);
    }

    public function juz(string $id): void
    {
        $db = Database::getInstance();
        $juzNumber = (int) $id;

        if ($juzNumber < 1 || $juzNumber > 30) {
            $this->error('Cüz numarası 1 ile 30 arasında olmalıdır.', [], 422);
            return;
        }

        $verses = $db->fetchAll(
            "SELECT v.*, s.name as surah_name, s.number as surah_number
             FROM quran_verses v
             JOIN quran_surahs s ON v.surah_id = s.id
             WHERE v.juz_number = ?
             ORDER BY s.number ASC, v.ayah_number ASC",
            [$juzNumber]
        );

        $this->success([
            'juz' => $juzNumber,
            'verses' => $verses,
        ]);
    }

    public function page(string $id): void
    {
        $db = Database::getInstance();
        $pageNumber = (int) $id;

        if ($pageNumber < 1 || $pageNumber > 604) {
            $this->error('Sayfa numarası 1 ile 604 arasında olmalıdır.', [], 422);
            return;
        }

        $verses = $db->fetchAll(
            "SELECT v.*, s.name as surah_name, s.number as surah_number
             FROM quran_verses v
             JOIN quran_surahs s ON v.surah_id = s.id
             WHERE v.page_number = ?
             ORDER BY s.number ASC, v.ayah_number ASC",
            [$pageNumber]
        );

        $this->success([
            'page' => $pageNumber,
            'verses' => $verses,
        ]);
    }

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

        $results = $db->fetchAll(
            "SELECT v.*, s.name as surah_name, s.number as surah_number
             FROM quran_verses v
             JOIN quran_surahs s ON v.surah_id = s.id
             WHERE v.text LIKE ? OR v.text_transliteration LIKE ?
             ORDER BY s.number ASC, v.ayah_number ASC
             LIMIT 50",
            [$searchTerm, $searchTerm]
        );

        $this->success([
            'query' => $query,
            'total' => count($results),
            'results' => $results,
        ]);
    }

    public function addBookmark(): void
    {
        $input = $this->getJsonInput();
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $errors = $this->validate($input, [
            'surah_id' => 'required|numeric',
            'ayah_number' => 'required|numeric',
        ]);

        if (!empty($errors)) {
            $this->error('Doğrulama hatası.', $errors, 422);
            return;
        }

        $db = Database::getInstance();

        $existing = $db->fetch(
            "SELECT id FROM quran_bookmarks WHERE user_id = ? AND surah_id = ? AND ayah_number = ?",
            [$userId, $input['surah_id'], $input['ayah_number']]
        );

        if ($existing) {
            $this->error('Bu ayet zaten yer imlerinde.', [], 409);
            return;
        }

        $bookmarkId = $db->insert('quran_bookmarks', [
            'user_id' => $userId,
            'surah_id' => $input['surah_id'],
            'ayah_number' => $input['ayah_number'],
            'note' => $input['note'] ?? null,
        ]);

        $this->success([
            'id' => $bookmarkId,
            'message' => 'Yer imi eklendi.',
        ], 'Yer imi eklendi.', 201);
    }

    public function removeBookmark(): void
    {
        $input = $this->getJsonInput();
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $bookmarkId = $input['id'] ?? null;

        if (!$bookmarkId) {
            $this->error('Yer imi ID gerekli.', [], 422);
            return;
        }

        $db = Database::getInstance();
        $deleted = $db->delete('quran_bookmarks', 'id = ? AND user_id = ?', [$bookmarkId, $userId]);

        if (!$deleted) {
            $this->error('Yer imi bulunamadı.', [], 404);
            return;
        }

        $this->success(null, 'Yer imi silindi.');
    }
}
