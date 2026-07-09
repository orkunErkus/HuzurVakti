<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\PrayerTime;

class PrayerController extends Controller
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
        $input = $this->getInput();

        $locationId = (int) ($input['location_id'] ?? 1);
        $city = $input['city'] ?? null;

        if ($city) {
            $location = $db->fetch(
                "SELECT * FROM locations WHERE city = ? LIMIT 1",
                [$city]
            );
            if ($location) {
                $locationId = $location['id'];
            }
        } elseif ($user) {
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
        $weekTimes = $this->prayerModel->getWeek($locationId);

        $weekData = array_map(function ($pt) {
            return [
                'prayer_time' => $pt,
                'times' => $this->prayerModel->getPrayerTimesArray($pt),
            ];
        }, $weekTimes);

        $locations = $db->fetchAll(
            "SELECT DISTINCT city FROM locations ORDER BY city ASC"
        );

        $currentLocation = $db->fetch("SELECT * FROM locations WHERE id = ?", [$locationId]);

        $this->view('prayer/index', [
            'title' => 'Namaz Vakitleri - Huzur Vakti',
            'prayerTime' => $prayerTime,
            'prayerTimes' => $prayerTimes,
            'nextPrayer' => $nextPrayer,
            'weekData' => $weekData,
            'locations' => $locations,
            'currentLocation' => $currentLocation,
            'locationId' => $locationId,
        ]);
    }
}
