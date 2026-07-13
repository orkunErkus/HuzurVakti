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

        $this->success(['theme' => $input['theme']], 'Tema güncellendi.');
    }
}
