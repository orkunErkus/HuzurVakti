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

        $settings = $db->fetch(
            "SELECT * FROM user_settings WHERE user_id = ?",
            [$user['id']]
        );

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

            $db->update('users', $updateData, 'id = ?', [$user['id']]);

            $_SESSION['user'] = array_merge($user, $updateData);

            $this->redirect('/profil/duzenle');
            return;
        }

        $this->view('profile/edit', [
            'title' => 'Profil Düzenle - Huzur Vakti',
            'user' => $user,
        ]);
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

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $updateData = [
                'notification_fajr' => isset($input['notification_fajr']) ? 1 : 0,
                'notification_dhuhr' => isset($input['notification_dhuhr']) ? 1 : 0,
                'notification_asr' => isset($input['notification_asr']) ? 1 : 0,
                'notification_maghrib' => isset($input['notification_maghrib']) ? 1 : 0,
                'notification_isha' => isset($input['notification_isha']) ? 1 : 0,
                'notification_friday' => isset($input['notification_friday']) ? 1 : 0,
                'notification_kandil' => isset($input['notification_kandil']) ? 1 : 0,
                'notification_ramadan' => isset($input['notification_ramadan']) ? 1 : 0,
                'notification_daily_verse' => isset($input['notification_daily_verse']) ? 1 : 0,
                'notification_daily_hadith' => isset($input['notification_daily_hadith']) ? 1 : 0,
                'notification_khatim' => isset($input['notification_khatim']) ? 1 : 0,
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
                'auto_location' => isset($input['auto_location']) ? 1 : 0,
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
            $subject = $input['subject'] ?? '';
            $description = $input['description'] ?? '';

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
            );
        }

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
                'notification_kandil' => isset($input['notification_kandil']) ? 1 : 0,
                'notification_ramadan' => isset($input['notification_ramadan']) ? 1 : 0,
                'notification_daily_verse' => isset($input['notification_daily_verse']) ? 1 : 0,
                'notification_daily_hadith' => isset($input['notification_daily_hadith']) ? 1 : 0,
                'notification_khatim' => isset($input['notification_khatim']) ? 1 : 0,
                'adhan_sound' => $input['adhan_sound'] ?? $settings['adhan_sound'],
                'adhan_volume' => (int) ($input['adhan_volume'] ?? $settings['adhan_volume']),
                'vibration' => isset($input['vibration']) ? 1 : 0,
                'auto_location' => isset($input['auto_location']) ? 1 : 0,
                'calculation_method' => $input['calculation_method'] ?? $settings['calculation_method'],
                'city' => $input['city'] ?? $settings['city'],
                'district' => $input['district'] ?? $settings['district'],
                'dark_mode' => isset($input['dark_mode']) ? 1 : 0,
                'updated_at' => now(),
            ];

            $db->update('user_settings', $updateData, 'user_id = ?', [$user['id']]);

            if (isset($input['theme'])) {
                $db->update('users', [
                    'theme' => $input['theme'],
                    'updated_at' => now(),
                ], 'id = ?', [$user['id']]);
            }

            if (isset($input['language'])) {
                $db->update('users', [
                    'language' => $input['language'],
                    'updated_at' => now(),
                ], 'id = ?', [$user['id']]);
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
