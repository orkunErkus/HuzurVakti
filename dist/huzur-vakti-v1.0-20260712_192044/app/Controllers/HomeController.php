<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\PrayerTime;

class HomeController extends Controller
{
    private PrayerTime $prayerModel;

    public function __construct()
    {
        $this->prayerModel = new PrayerTime();
    }

    public function index(): void
    {
        $db = Database::getInstance();
        $user = $this->getAuthUser();
        $locationId = 1;

        if ($user) {
            $settings = $db->fetch(
                "SELECT * FROM user_settings WHERE user_id = ?",
                [$user['id']]
            );
            if ($settings && $settings['latitude'] && $settings['longitude']) {
                $location = $db->fetch(
                    "SELECT * FROM locations ORDER BY ABS(latitude - ?) + ABS(longitude - ?) ASC LIMIT 1",
                    [(float) $settings['latitude'], (float) $settings['longitude']]
                );
                if ($location) {
                    $locationId = $location['id'];
                }
            }
        }

        $prayerTime = $this->prayerModel->getToday($locationId);
        $prayerTimes = $prayerTime ? $this->prayerModel->getPrayerTimesArray($prayerTime) : [];
        $nextPrayer = $this->prayerModel->getNextPrayer($locationId);

        $dailyVerse = $db->fetch(
            "SELECT qv.*, qs.turkish_name, qs.number as surah_number
             FROM daily_content dc
             JOIN quran_verses qv ON dc.content_id = qv.id
             JOIN quran_surahs qs ON qv.surah_id = qs.id
             WHERE dc.date = ? AND dc.type = 'verse'
             LIMIT 1",
            [date('Y-m-d')]
        );

        $dailyHadith = $db->fetch(
            "SELECT h.*
             FROM daily_content dc
             JOIN hadiths h ON dc.content_id = h.id
             WHERE dc.date = ? AND dc.type = 'hadith'
             LIMIT 1",
            [date('Y-m-d')]
        );

        $khatimProgress = null;
        if ($user) {
            $khatimProgress = $db->fetch(
                "SELECT k.*, COUNT(kp.id) as completed_count
                 FROM khatims k
                 LEFT JOIN khatim_progress kp ON k.id = kp.khatim_id
                 WHERE k.user_id = ? AND k.status = 'active'
                 GROUP BY k.id
                 ORDER BY k.id DESC
                 LIMIT 1",
                [$user['id']]
            );
        }

        $lastRead = null;
        if ($user) {
            $lastRead = $db->fetch(
                "SELECT qrh.*, qs.turkish_name, qs.number as surah_number, qs.latin_name
                 FROM quran_reading_history qrh
                 JOIN quran_surahs qs ON qrh.surah_id = qs.id
                 WHERE qrh.user_id = ?
                 ORDER BY qrh.read_at DESC
                 LIMIT 1",
                [$user['id']]
            );
        }

        $location = $db->fetch("SELECT * FROM locations WHERE id = ?", [$locationId]);

        $this->view('home/index', [
            'title' => 'Ana Sayfa - Huzur Vakti',
            'prayerTime' => $prayerTime,
            'prayerTimes' => $prayerTimes,
            'nextPrayer' => $nextPrayer,
            'dailyVerse' => $dailyVerse,
            'dailyHadith' => $dailyHadith,
            'khatimProgress' => $khatimProgress,
            'lastRead' => $lastRead,
            'location' => $location,
            'hijriDate' => hijri_date(),
        ]);
    }
}
