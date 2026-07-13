<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;

class ContentController extends Controller
{
    public function storeDua(): void
    {
        $this->requireAdmin();

        $db = Database::getInstance();
        $input = $this->getInput();

        $errors = $this->validate($input, [
            'category' => 'required|max:100',
            'title' => 'required|max:300',
            'arabic' => 'required',
            'translation' => 'required',
            'source' => 'required|max:300',
        ]);

        if (!empty($errors)) {
            $this->error('Doğrulama hatası.', $errors, 422);
            return;
        }

        $duaId = $db->insert('duas', [
            'category' => $input['category'],
            'title' => $input['title'],
            'arabic' => $input['arabic'],
            'pronunciation' => $input['pronunciation'] ?? null,
            'translation' => $input['translation'],
            'source' => $input['source'],
            'description' => $input['description'] ?? null,
            'audio_url' => $input['audio_url'] ?? null,
            'is_daily' => isset($input['is_daily']) ? 1 : 0,
            'status' => $input['status'] ?? 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $db->insert('audit_logs', [
            'user_id' => $this->getAuthUser()['id'],
            'action' => 'store_dua',
            'entity_type' => 'dua',
            'entity_id' => $duaId,
            'new_values' => json_encode(['title' => $input['title'], 'category' => $input['category']]),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->success(['id' => $duaId], 'Dua eklendi.', 201);
    }

    public function updateDua(string $id): void
    {
        $this->requireAdmin();

        $db = Database::getInstance();
        $duaId = (int) $id;

        $dua = $db->fetch("SELECT * FROM duas WHERE id = ?", [$duaId]);
        if (!$dua) {
            $this->error('Dua bulunamadı.', [], 404);
            return;
        }

        $input = $this->getInput();

        $updateData = [
            'category' => $input['category'] ?? $dua['category'],
            'title' => $input['title'] ?? $dua['title'],
            'arabic' => $input['arabic'] ?? $dua['arabic'],
            'pronunciation' => $input['pronunciation'] ?? $dua['pronunciation'],
            'translation' => $input['translation'] ?? $dua['translation'],
            'source' => $input['source'] ?? $dua['source'],
            'description' => $input['description'] ?? $dua['description'],
            'audio_url' => $input['audio_url'] ?? $dua['audio_url'],
            'is_daily' => isset($input['is_daily']) ? 1 : ($dua['is_daily'] ?? 0),
            'status' => $input['status'] ?? $dua['status'],
            'updated_at' => now(),
        ];

        $db->update('duas', $updateData, 'id = ?', [$duaId]);

        $db->insert('audit_logs', [
            'user_id' => $this->getAuthUser()['id'],
            'action' => 'update_dua',
            'entity_type' => 'dua',
            'entity_id' => $duaId,
            'old_values' => json_encode(['title' => $dua['title']]),
            'new_values' => json_encode(['title' => $updateData['title']]),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->success(['id' => $duaId], 'Dua güncellendi.');
    }

    public function deleteDua(string $id): void
    {
        $this->requireAdmin();

        $db = Database::getInstance();
        $duaId = (int) $id;

        $dua = $db->fetch("SELECT * FROM duas WHERE id = ?", [$duaId]);
        if (!$dua) {
            $this->error('Dua bulunamadı.', [], 404);
            return;
        }

        $db->delete('duas', 'id = ?', [$duaId]);

        $db->insert('audit_logs', [
            'user_id' => $this->getAuthUser()['id'],
            'action' => 'delete_dua',
            'entity_type' => 'dua',
            'entity_id' => $duaId,
            'old_values' => json_encode(['title' => $dua['title'], 'category' => $dua['category']]),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->success(null, 'Dua silindi.');
    }

    public function storeHadith(): void
    {
        $this->requireAdmin();

        $db = Database::getInstance();
        $input = $this->getInput();

        $errors = $this->validate($input, [
            'category' => 'required|max:100',
            'source' => 'required|max:200',
            'content' => 'required',
        ]);

        if (!empty($errors)) {
            $this->error('Doğrulama hatası.', $errors, 422);
            return;
        }

        $hadithId = $db->insert('hadiths', [
            'category' => $input['category'],
            'source' => $input['source'],
            'book' => $input['book'] ?? null,
            'chapter' => $input['chapter'] ?? null,
            'hadith_number' => $input['hadith_number'] ?? null,
            'title' => $input['title'] ?? null,
            'content_arabic' => $input['content_arabic'] ?? null,
            'content' => $input['content'],
            'narrator' => $input['narrator'] ?? null,
            'reliability_note' => $input['reliability_note'] ?? null,
            'is_daily' => isset($input['is_daily']) ? 1 : 0,
            'status' => $input['status'] ?? 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $db->insert('audit_logs', [
            'user_id' => $this->getAuthUser()['id'],
            'action' => 'store_hadith',
            'entity_type' => 'hadith',
            'entity_id' => $hadithId,
            'new_values' => json_encode(['category' => $input['category'], 'source' => $input['source']]),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->success(['id' => $hadithId], 'Hadis eklendi.', 201);
    }

    public function updateHadith(string $id): void
    {
        $this->requireAdmin();

        $db = Database::getInstance();
        $hadithId = (int) $id;

        $hadith = $db->fetch("SELECT * FROM hadiths WHERE id = ?", [$hadithId]);
        if (!$hadith) {
            $this->error('Hadis bulunamadı.', [], 404);
            return;
        }

        $input = $this->getInput();

        $updateData = [
            'category' => $input['category'] ?? $hadith['category'],
            'source' => $input['source'] ?? $hadith['source'],
            'book' => $input['book'] ?? $hadith['book'],
            'chapter' => $input['chapter'] ?? $hadith['chapter'],
            'hadith_number' => $input['hadith_number'] ?? $hadith['hadith_number'],
            'title' => $input['title'] ?? $hadith['title'],
            'content_arabic' => $input['content_arabic'] ?? $hadith['content_arabic'],
            'content' => $input['content'] ?? $hadith['content'],
            'narrator' => $input['narrator'] ?? $hadith['narrator'],
            'reliability_note' => $input['reliability_note'] ?? $hadith['reliability_note'],
            'is_daily' => isset($input['is_daily']) ? 1 : ($hadith['is_daily'] ?? 0),
            'status' => $input['status'] ?? $hadith['status'],
            'updated_at' => now(),
        ];

        $db->update('hadiths', $updateData, 'id = ?', [$hadithId]);

        $db->insert('audit_logs', [
            'user_id' => $this->getAuthUser()['id'],
            'action' => 'update_hadith',
            'entity_type' => 'hadith',
            'entity_id' => $hadithId,
            'old_values' => json_encode(['category' => $hadith['category']]),
            'new_values' => json_encode(['category' => $updateData['category']]),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->success(['id' => $hadithId], 'Hadis güncellendi.');
    }

    public function deleteHadith(string $id): void
    {
        $this->requireAdmin();

        $db = Database::getInstance();
        $hadithId = (int) $id;

        $hadith = $db->fetch("SELECT * FROM hadiths WHERE id = ?", [$hadithId]);
        if (!$hadith) {
            $this->error('Hadis bulunamadı.', [], 404);
            return;
        }

        $db->delete('hadiths', 'id = ?', [$hadithId]);

        $db->insert('audit_logs', [
            'user_id' => $this->getAuthUser()['id'],
            'action' => 'delete_hadith',
            'entity_type' => 'hadith',
            'entity_id' => $hadithId,
            'old_values' => json_encode(['category' => $hadith['category'], 'source' => $hadith['source']]),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->success(null, 'Hadis silindi.');
    }

    public function storeEvent(): void
    {
        $this->requireAdmin();

        $db = Database::getInstance();
        $input = $this->getInput();

        $errors = $this->validate($input, [
            'name' => 'required|max:200',
            'type' => 'required|in:kandil,bayram,ramadan,arefe,other',
            'hijri_date' => 'required|max:50',
            'miladi_date' => 'required',
        ]);

        if (!empty($errors)) {
            $this->error('Doğrulama hatası.', $errors, 422);
            return;
        }

        $eventId = $db->insert('islamic_events', [
            'name' => $input['name'],
            'type' => $input['type'],
            'hijri_date' => $input['hijri_date'],
            'miladi_date' => $input['miladi_date'],
            'description' => $input['description'] ?? null,
            'notification_enabled' => isset($input['notification_enabled']) ? 1 : 0,
            'status' => $input['status'] ?? 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $db->insert('audit_logs', [
            'user_id' => $this->getAuthUser()['id'],
            'action' => 'store_event',
            'entity_type' => 'islamic_event',
            'entity_id' => $eventId,
            'new_values' => json_encode(['name' => $input['name'], 'type' => $input['type']]),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->success(['id' => $eventId], 'Etkinlik eklendi.', 201);
    }
}
