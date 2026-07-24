<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Database;
use App\Models\User;

class ProfileApiController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index(): void
    {
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $user = $this->userModel->find($userId);

        if (!$user) {
            $this->error('Kullanıcı bulunamadı.', [], 404);
            return;
        }

        unset($user['password']);

        $settings = $this->userModel->getSettings($userId);

        $db = Database::getInstance();
        $favoriteCount = $db->count('favorites', 'user_id = ?', [$userId]);
        $bookmarkCount = $db->count('quran_bookmarks', 'user_id = ?', [$userId]);
        $khatimCount = $db->count('khatims', 'user_id = ?', [$userId]);

        $this->success([
            'user' => $user,
            'settings' => $settings,
            'stats' => [
                'favorites' => $favoriteCount,
                'bookmarks' => $bookmarkCount,
                'khatims' => $khatimCount,
            ],
        ]);
    }

    public function update(): void
    {
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $input = $this->getJsonInput();

        $errors = $this->validate($input, [
            'full_name' => 'min:3|max:150',
        ]);

        if (!empty($errors)) {
            $this->error('Doğrulama hatası.', $errors, 422);
            return;
        }

        $updateData = [];
        if (!empty($input['full_name'])) {
            $updateData['full_name'] = sanitize($input['full_name']);
        }
        if (!empty($input['phone'])) {
            $updateData['phone'] = $input['phone'];
        }
        if (!empty($input['theme']) && in_array($input['theme'], ['light', 'dark', 'system'])) {
            $updateData['theme'] = $input['theme'];
        }
        if (!empty($input['language']) && in_array($input['language'], ['tr', 'en', 'ar'])) {
            $updateData['language'] = $input['language'];
        }

        if (!empty($input['password'])) {
            if (($input['password'] ?? '') !== ($input['password_confirmation'] ?? '')) {
                $this->error('Şifreler eşleşmiyor.', ['password' => ['Şifreler eşleşmiyor.']], 422);
                return;
            }
            if (strlen($input['password']) < 8) {
                $this->error('Şifre en az 8 karakter olmalıdır.', ['password' => ['Şifre en az 8 karakter olmalıdır.']], 422);
                return;
            }
            $updateData['password'] = password_hash($input['password'], PASSWORD_ARGON2ID);
        }

        if (empty($updateData)) {
            $this->error('Güncellenecek alan belirtin.', [], 422);
            return;
        }

        $db = Database::getInstance();
        $db->update('users', $updateData, 'id = ?', [$userId]);

        $user = $this->userModel->find($userId);
        unset($user['password']);

        if (isset($updateData['theme'])) {
            $_SESSION['user']['theme'] = $user['theme'];
        }
        if (isset($updateData['language'])) {
            $_SESSION['user']['language'] = $user['language'];
        }

        $this->success(['user' => $user], 'Profil güncellendi.');
    }

    public function updateSettings(): void
    {
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $input = $this->getJsonInput();

        $allowedSettings = [
            'language', 'notification_enabled', 'prayer_notification',
            'azan_notification', 'vibration', 'font_size',
            'location_id', 'calculation_method', 'madhab',
            'adhan_sound', 'adhan_volume', 'auto_location',
            'notification_fajr', 'notification_dhuhr', 'notification_asr',
            'notification_maghrib', 'notification_isha', 'notification_friday',
            'friday_mute_enabled',
            'notification_kandil', 'notification_ramadan',
            'notification_daily_verse', 'notification_daily_hadith',
            'notification_khatim', 'notification_countdown',
            'reminder_minutes', 'dark_mode',
        ];

        $updateData = array_intersect_key($input, array_flip($allowedSettings));

        if (empty($updateData)) {
            $this->error('Güncellenecek ayar belirtin.', [], 422);
            return;
        }

        $this->userModel->updateSettings($userId, $updateData);

        $settings = $this->userModel->getSettings($userId);

        $this->success(['settings' => $settings], 'Ayarlar güncellendi.');
    }

    public function saveLocation(): void
    {
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $input = $this->getJsonInput();

        $db = Database::getInstance();
        $updateData = [
            'updated_at' => now(),
        ];

        if (isset($input['city'])) {
            $updateData['city'] = $input['city'];
        }
        if (isset($input['district'])) {
            $updateData['district'] = $input['district'] ?: ($input['city'] ?? null);
        }
        if (isset($input['auto_location'])) {
            $updateData['auto_location'] = $input['auto_location'] ? 1 : 0;
        }

        if (count($updateData) > 1) {
            $db->update('user_settings', $updateData, 'user_id = ?', [$userId]);
        }

        $this->success([], 'Konum kaydedildi.');
    }

    public function updateTheme(): void
    {
        $userId = $this->getAuthUser()['id'] ?? null;

        if (!$userId) {
            $this->error('Giriş yapmanız gerekiyor.', [], 401);
            return;
        }

        $input = $this->getJsonInput();

        $errors = $this->validate($input, [
            'theme' => 'required|in:light,dark,system',
        ]);

        if (!empty($errors)) {
            $this->error('Doğrulama hatası.', $errors, 422);
            return;
        }

        $db = Database::getInstance();
        $db->update('users', ['theme' => $input['theme']], 'id = ?', [$userId]);

        $_SESSION['user']['theme'] = $input['theme'];

        $this->success(['theme' => $input['theme']], 'Tema güncellendi.');
    }
}
