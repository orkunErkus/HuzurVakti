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
