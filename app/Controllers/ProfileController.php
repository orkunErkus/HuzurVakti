<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class ProfileController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $db = Database::getInstance();
        $user = $this->getAuthUser();

        $freshUser = $db->fetch("SELECT * FROM users WHERE id = ?", [$user['id']]);
        if ($freshUser) {
            unset($freshUser['password']);
            $user = $freshUser;
            $_SESSION['user'] = $freshUser;
        }

        $settings = $db->fetch(
            "SELECT * FROM user_settings WHERE user_id = ?",
            [$user['id']]
        );

        if ($settings) {
            $settings['theme'] = $user['theme'] ?? 'system';
            $settings['language'] = $user['language'] ?? 'tr';
        }

        $stats = [
            'total_prayers' => (int) $db->fetch(
                "SELECT COUNT(*) as cnt FROM tasbih_sessions WHERE user_id = ?",
                [$user['id']]
            )['cnt'],
            'total_khatims' => (int) $db->fetch(
                "SELECT COUNT(*) as cnt FROM khatims WHERE user_id = ?",
                [$user['id']]
            )['cnt'],
            'completed_khatims' => (int) $db->fetch(
                "SELECT COUNT(*) as cnt FROM khatims WHERE user_id = ? AND status = 'completed'",
                [$user['id']]
            )['cnt'],
            'quran_pages_read' => (int) $db->fetch(
                "SELECT COUNT(DISTINCT page) as cnt FROM quran_reading_history WHERE user_id = ? AND page IS NOT NULL",
                [$user['id']]
            )['cnt'],
            'favorites_count' => (int) $db->fetch(
                "SELECT COUNT(*) as cnt FROM favorites WHERE user_id = ?",
                [$user['id']]
            )['cnt'],
        ];

        $recentActivity = $db->fetchAll(
            "SELECT 'tasbih' as type, dhikr_name as title, current_count as detail, created_at
             FROM tasbih_sessions WHERE user_id = ?
             UNION ALL
             SELECT 'khatim' as type, title, CONCAT(completed_juz, '/', target_juz) as detail, created_at
             FROM khatims WHERE user_id = ?
             ORDER BY created_at DESC
             LIMIT 10",
            [$user['id'], $user['id']]
        );

        $this->view('profile/index', [
            'title' => 'Profilim - Huzur Vakti',
            'user' => $user,
            'settings' => $settings,
            'stats' => $stats,
            'recentActivity' => $recentActivity,
        ]);
    }

    public function edit(): void
    {
        $this->requireAuth();

        $db = Database::getInstance();
        $user = $this->getAuthUser();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $updateData = [
                'full_name' => $input['full_name'] ?? $user['full_name'],
                'email' => $input['email'] ?? $user['email'],
                'phone' => $input['phone'] ?? $user['phone'],
                'updated_at' => now(),
            ];

            if (!empty($_FILES['avatar']['tmp_name']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $avatarUrl = $this->uploadAvatar($_FILES['avatar'], $user['id']);
                if ($avatarUrl) {
                    $updateData['avatar'] = $avatarUrl;
                }
            }

            $db->update('users', $updateData, 'id = ?', [$user['id']]);

            $freshUser = $db->fetch("SELECT * FROM users WHERE id = ?", [$user['id']]);
            if ($freshUser) {
                unset($freshUser['password']);
                $_SESSION['user'] = $freshUser;
            }

            $this->redirect('/profil/duzenle');
            return;
        }

        $freshUser = $db->fetch("SELECT * FROM users WHERE id = ?", [$user['id']]);
        if ($freshUser) {
            unset($freshUser['password']);
            $user = $freshUser;
        }

        $this->view('profile/edit', [
            'title' => 'Profil Düzenle - Huzur Vakti',
            'user' => $user,
        ]);
    }

    private function uploadAvatar(array $file, int $userId): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $maxSize = 5 * 1024 * 1024;
        if ($file['size'] > $maxSize || $file['size'] === 0) {
            return null;
        }

        $originalName = $file['name'] ?? 'unknown.jpg';
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($ext, $allowedExts)) {
            $ext = 'jpg';
        }

        $uploadDir = ROOT_PATH . '/storage/uploads/avatars';
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                return null;
            }
        }

        $filename = 'avatar_' . $userId . '_' . time() . '.' . $ext;
        $filepath = $uploadDir . '/' . $filename;

        if (!@move_uploaded_file($file['tmp_name'], $filepath)) {
            return null;
        }

        $db = Database::getInstance();
        $row = $db->fetch("SELECT avatar FROM users WHERE id = ?", [$userId]);
        $oldAvatar = $row['avatar'] ?? null;
        if ($oldAvatar) {
            $oldFile = ROOT_PATH . '/storage/uploads/avatars/' . basename($oldAvatar);
            if (file_exists($oldFile)) {
                @unlink($oldFile);
            }
        }

        return '/avatar/' . $filename;
    }

    public function serveAvatar(string $filename): void
    {
        $path = ROOT_PATH . '/storage/uploads/avatars/' . basename($filename);
        if (!file_exists($path)) {
            http_response_code(404);
            echo '404 Not Found';
            exit;
        }

        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($path));
        header('Cache-Control: public, max-age=86400');
        readfile($path);
        exit;
    }

    public function notifications(): void
    {
        $this->requireAuth();

        $db = Database::getInstance();
        $user = $this->getAuthUser();

        $settings = $db->fetch(
            "SELECT * FROM user_settings WHERE user_id = ?",
            [$user['id']]
        );

        if (!$settings) {
            $db->insert('user_settings', [
                'user_id' => $user['id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $settings = $db->fetch(
                "SELECT * FROM user_settings WHERE user_id = ?",
                [$user['id']]
            ) ?: [];
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $updateData = [
                'notification_fajr' => isset($input['notification_fajr']) ? 1 : 0,
                'notification_dhuhr' => isset($input['notification_dhuhr']) ? 1 : 0,
                'notification_asr' => isset($input['notification_asr']) ? 1 : 0,
                'notification_maghrib' => isset($input['notification_maghrib']) ? 1 : 0,
                'notification_isha' => isset($input['notification_isha']) ? 1 : 0,
                'notification_friday' => isset($input['notification_friday']) ? 1 : 0,
                'friday_mute_enabled' => isset($input['friday_mute_enabled']) ? 1 : 0,
                'notification_kandil' => isset($input['notification_kandil']) ? 1 : 0,
                'notification_ramadan' => isset($input['notification_ramadan']) ? 1 : 0,
                'notification_daily_verse' => isset($input['notification_daily_verse']) ? 1 : 0,
                'notification_daily_hadith' => isset($input['notification_daily_hadith']) ? 1 : 0,
                'notification_khatim' => isset($input['notification_khatim']) ? 1 : 0,
                'reminder_minutes' => (int)($input['reminder_minutes'] ?? 10),
                'adhan_sound' => $input['adhan_sound'] ?? 'marmara',
                'vibration' => isset($input['vibration']) ? 1 : 0,
                'updated_at' => now(),
            ];

            $db->update('user_settings', $updateData, 'user_id = ?', [$user['id']]);

            $this->redirect('/profil/bildirimler');
            return;
        }

        $this->view('profile/notifications', [
            'title' => 'Bildirimler - Huzur Vakti',
            'settings' => $settings,
        ]);
    }

    public function location(): void
    {
        $this->requireAuth();

        $db = Database::getInstance();
        $user = $this->getAuthUser();

        $settings = $db->fetch(
            "SELECT * FROM user_settings WHERE user_id = ?",
            [$user['id']]
        );

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $updateData = [
                'city' => $input['city'] ?? $settings['city'],
                'district' => $input['district'] ?? $settings['district'],
                'auto_location' => isset($input['auto_location']) ? 1 : ($settings['auto_location'] ?? 0),
                'updated_at' => now(),
            ];

            $db->update('user_settings', $updateData, 'user_id = ?', [$user['id']]);

            $this->redirect('/profil/konum');
            return;
        }

        $this->view('profile/location', [
            'title' => 'Konum Ayarları - Huzur Vakti',
            'settings' => $settings,
        ]);
    }

    public function security(): void
    {
        $this->requireAuth();

        $db = Database::getInstance();
        $user = $this->getAuthUser();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();
            $currentPassword = $input['current_password'] ?? '';
            $newPassword = $input['new_password'] ?? '';
            $confirmPassword = $input['confirm_password'] ?? '';

            if (!password_verify($currentPassword, $user['password'])) {
                $this->view('profile/security', [
                    'title' => 'Hesap Güvenliği - Huzur Vakti',
                    'error' => 'Mevcut şifre yanlış.',
                ]);
                return;
            }

            if ($newPassword !== $confirmPassword) {
                $this->view('profile/security', [
                    'title' => 'Hesap Güvenliği - Huzur Vakti',
                    'error' => 'Yeni şifreler eşleşmiyor.',
                ]);
                return;
            }

            if (strlen($newPassword) < 8) {
                $this->view('profile/security', [
                    'title' => 'Hesap Güvenliği - Huzur Vakti',
                    'error' => 'Yeni şifre en az 8 karakter olmalıdır.',
                ]);
                return;
            }

            $db->update('users', [
                'password' => password_hash($newPassword, PASSWORD_ARGON2ID),
                'updated_at' => now(),
            ], 'id = ?', [$user['id']]);

            $this->view('profile/security', [
                'title' => 'Hesap Güvenliği - Huzur Vakti',
                'success' => 'Şifre başarıyla güncellendi.',
            ]);
            return;
        }

        $this->view('profile/security', [
            'title' => 'Hesap Güvenliği - Huzur Vakti',
        ]);
    }

    public function privacy(): void
    {
        $this->requireAuth();

        $db = Database::getInstance();
        $user = $this->getAuthUser();

        $settings = $db->fetch(
            "SELECT * FROM user_settings WHERE user_id = ?",
            [$user['id']]
        );

        $this->view('profile/privacy', [
            'title' => 'Gizlilik - Huzur Vakti',
            'settings' => $settings,
        ]);
    }

    public function about(): void
    {
        $this->requireAuth();

        $this->view('profile/about', [
            'title' => 'Hakkında - Huzur Vakti',
        ]);
    }

    public function privacyPolicy(): void
    {
        $this->requireAuth();
        $this->view('profile/privacy-policy', [
            'title' => 'Gizlilik Politikası - Huzur Vakti',
        ]);
    }

    public function terms(): void
    {
        $this->requireAuth();
        $this->view('profile/terms', [
            'title' => 'Kullanım Şartları - Huzur Vakti',
        ]);
    }

    public function feedback(): void
    {
        $this->requireAuth();
        $user = $this->getAuthUser();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();
            $category = $input['category'] ?? 'oneri';
            $subject = $input['subject'] ?? '';
            $description = $input['description'] ?? '';

            $allowedCategories = ['yapi_kur', 'istek', 'oneri', 'sikayet'];
            if (!in_array($category, $allowedCategories)) {
                $category = 'oneri';
            }

            if (empty($subject) || empty($description)) {
                $this->view('profile/feedback', [
                    'title' => 'Geri Bildirim - Huzur Vakti',
                    'error' => 'Konu ve mesaj boş olamaz.',
                    'old' => $input,
                ]);
                return;
            }

            $db = Database::getInstance();
            $db->insert('feedback', [
                'user_id' => $user['id'],
                'category' => $category,
                'subject' => $subject,
                'description' => $description,
                'device_info' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                'status' => 'new',
                'created_at' => now(),
            ]);

            $this->view('profile/feedback', [
                'title' => 'Geri Bildirim - Huzur Vakti',
                'success' => 'Geri bildiriminiz başarıyla gönderildi. Teşekkür ederiz!',
            ]);
            return;
        }

        $this->view('profile/feedback', [
            'title' => 'Geri Bildirim - Huzur Vakti',
        ]);
    }

    public function settings(): void
    {
        $this->requireAuth();

        $db = Database::getInstance();
        $user = $this->getAuthUser();

        $dbSettings = $db->fetch(
            "SELECT * FROM user_settings WHERE user_id = ?",
            [$user['id']]
        );

        if (!$dbSettings) {
            $db->insert('user_settings', [
                'user_id' => $user['id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $dbSettings = $db->fetch(
                "SELECT * FROM user_settings WHERE user_id = ?",
                [$user['id']]
            ) ?: [];
        }

        $settings = array_merge([
            'font_size' => 16,
            'adhan_sound' => 'marmara',
            'adhan_volume' => 80,
            'vibration' => 1,
            'calculation_method' => 'diyanet',
            'city' => '',
            'district' => '',
            'notification_fajr' => 1,
            'notification_dhuhr' => 1,
            'notification_asr' => 1,
            'notification_maghrib' => 1,
            'notification_isha' => 1,
            'notification_friday' => 1,
            'friday_mute_enabled' => 0,
            'notification_kandil' => 1,
            'notification_ramadan' => 1,
            'notification_daily_verse' => 1,
            'notification_daily_hadith' => 1,
            'notification_khatim' => 1,
            'dark_mode' => 0,
            'auto_location' => 1,
            'notification_enabled' => 1,
        ], $dbSettings);

        $settings['theme'] = $user['theme'] ?? 'system';
        $settings['language'] = $user['language'] ?? 'tr';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $updateData = [
                'font_size' => (int) ($input['font_size'] ?? $settings['font_size']),
                'notification_fajr' => isset($input['notification_fajr']) ? 1 : 0,
                'notification_dhuhr' => isset($input['notification_dhuhr']) ? 1 : 0,
                'notification_asr' => isset($input['notification_asr']) ? 1 : 0,
                'notification_maghrib' => isset($input['notification_maghrib']) ? 1 : 0,
                'notification_isha' => isset($input['notification_isha']) ? 1 : 0,
                'notification_friday' => isset($input['notification_friday']) ? 1 : 0,
                'friday_mute_enabled' => isset($input['friday_mute_enabled']) ? 1 : 0,
                'notification_kandil' => isset($input['notification_kandil']) ? 1 : 0,
                'notification_ramadan' => isset($input['notification_ramadan']) ? 1 : 0,
                'notification_daily_verse' => isset($input['notification_daily_verse']) ? 1 : 0,
                'notification_daily_hadith' => isset($input['notification_daily_hadith']) ? 1 : 0,
                'notification_khatim' => isset($input['notification_khatim']) ? 1 : 0,
                'adhan_sound' => $input['adhan_sound'] ?? $settings['adhan_sound'],
                'adhan_volume' => (int) ($input['adhan_volume'] ?? $settings['adhan_volume']),
                'vibration' => isset($input['vibration']) ? 1 : 0,
                'calculation_method' => $input['calculation_method'] ?? $settings['calculation_method'],
                'dark_mode' => isset($input['dark_mode']) ? 1 : 0,
                'updated_at' => now(),
            ];

            if (isset($input['auto_location'])) {
                $updateData['auto_location'] = $input['auto_location'] == '1' ? 1 : 0;
            }
            if (isset($input['city']) && $input['city'] !== '') {
                $updateData['city'] = $input['city'];
            }
            if (isset($input['district']) && $input['district'] !== '') {
                $updateData['district'] = $input['district'];
            }

            $db->update('user_settings', $updateData, 'user_id = ?', [$user['id']]);

            if (isset($input['theme'])) {
                $db->update('users', [
                    'theme' => $input['theme'],
                    'updated_at' => now(),
                ], 'id = ?', [$user['id']]);
                $_SESSION['user']['theme'] = $input['theme'];
            }

            if (isset($input['language'])) {
                $db->update('users', [
                    'language' => $input['language'],
                    'updated_at' => now(),
                ], 'id = ?', [$user['id']]);
                $_SESSION['user']['language'] = $input['language'];
            }

            $this->redirect('/ayarlar');
            return;
        }

        $this->view('profile/settings', [
            'title' => 'Ayarlar - Huzur Vakti',
            'user' => $user,
            'settings' => $settings,
        ]);
    }
}
