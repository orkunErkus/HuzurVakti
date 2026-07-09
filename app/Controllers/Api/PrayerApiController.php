<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Database;
use App\Models\PrayerTime;

class PrayerApiController extends Controller
{
    private PrayerTime $prayerModel;

    public function __construct()
    {
        $this->prayerModel = new PrayerTime();
    }

    public function today(): void
    {
        $input = $this->getInput();
        $locationId = (int) ($input['location_id'] ?? 1);

        $prayerTime = $this->prayerModel->getToday($locationId);

        if (!$prayerTime) {
            $this->error('Bugünkü namaz vakitleri bulunamadı.', [], 404);
            return;
        }

        $this->success([
            'prayer_time' => $prayerTime,
            'times' => $this->prayerModel->getPrayerTimesArray($prayerTime),
        ]);
    }

    public function week(): void
    {
        $input = $this->getInput();
        $locationId = (int) ($input['location_id'] ?? 1);

        $prayerTimes = $this->prayerModel->getWeek($locationId);

        $result = array_map(function ($pt) {
            return [
                'prayer_time' => $pt,
                'times' => $this->prayerModel->getPrayerTimesArray($pt),
            ];
        }, $prayerTimes);

        $this->success(['week' => $result]);
    }

    public function month(): void
    {
        $input = $this->getInput();
        $locationId = (int) ($input['location_id'] ?? 1);
        $year = (int) ($input['year'] ?? date('Y'));
        $month = (int) ($input['month'] ?? date('m'));

        $prayerTimes = $this->prayerModel->getMonth($locationId, $year, $month);

        $result = array_map(function ($pt) {
            return [
                'prayer_time' => $pt,
                'times' => $this->prayerModel->getPrayerTimesArray($pt),
            ];
        }, $prayerTimes);

        $this->success([
            'year' => $year,
            'month' => $month,
            'month_data' => $result,
        ]);
    }

    public function byLocation(): void
    {
        $input = $this->getInput();
        $lat = $input['lat'] ?? null;
        $lng = $input['lng'] ?? null;

        if ($lat === null || $lng === null) {
            $this->error('Enlem ve boylam parametreleri gerekli.', [], 422);
            return;
        }

        $lat = (float) $lat;
        $lng = (float) $lng;

        if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            $this->error('Geçersiz enlem veya boylam değeri.', [], 422);
            return;
        }

        $db = Database::getInstance();
        $location = $db->fetch(
            "SELECT * FROM locations ORDER BY ABS(latitude - ?) + ABS(longitude - ?) ASC LIMIT 1",
            [$lat, $lng]
        );

        if (!$location) {
            $this->error('Konum bulunamadı.', [], 404);
            return;
        }

        $prayerTime = $this->prayerModel->getToday($location['id']);

        $this->success([
            'location' => $location,
            'prayer_time' => $prayerTime,
            'times' => $prayerTime ? $this->prayerModel->getPrayerTimesArray($prayerTime) : null,
        ]);
    }

    public function next(): void
    {
        $input = $this->getInput();
        $locationId = (int) ($input['location_id'] ?? 1);

        $nextPrayer = $this->prayerModel->getNextPrayer($locationId);

        if (!$nextPrayer) {
            $this->error('Sıradaki namaz vakti bulunamadı.', [], 404);
            return;
        }

        $this->success(['next_prayer' => $nextPrayer]);
    }
}
