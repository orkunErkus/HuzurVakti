<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class PrayerTime extends Model
{
    protected string $table = 'prayer_times';
    protected array $fillable = ['location_id', 'date', 'fajr', 'sunrise', 'dhuhr', 'asr', 'maghrib', 'isha'];

    public function getToday(int $locationId): ?array
    {
        return $this->where('location_id', $locationId)
                    ->where('date', date('Y-m-d'))
                    ->first();
    }

    public function getWeek(int $locationId): array
    {
        $db = Database::getInstance();
        $startDate = date('Y-m-d');
        $endDate = date('Y-m-d', strtotime('+6 days'));

        return $db->fetchAll(
            "SELECT * FROM prayer_times WHERE location_id = ? AND date BETWEEN ? AND ? ORDER BY date ASC",
            [$locationId, $startDate, $endDate]
        );
    }

    public function getMonth(int $locationId, int $year, int $month): array
    {
        $db = Database::getInstance();
        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = date('Y-m-t', strtotime($startDate));

        return $db->fetchAll(
            "SELECT * FROM prayer_times WHERE location_id = ? AND date BETWEEN ? AND ? ORDER BY date ASC",
            [$locationId, $startDate, $endDate]
        );
    }

    public function getNextPrayer(int $locationId): ?array
    {
        $now = date('H:i:s');
        $today = date('Y-m-d');

        $db = Database::getInstance();
        $result = $db->fetch(
            "SELECT * FROM prayer_times WHERE location_id = ? AND date >= ? ORDER BY date ASC, fajr ASC LIMIT 1",
            [$locationId, $today]
        );

        if (!$result) return null;

        $times = [
            'fajr' => $result['fajr'],
            'sunrise' => $result['sunrise'],
            'dhuhr' => $result['dhuhr'],
            'asr' => $result['asr'],
            'maghrib' => $result['maghrib'],
            'isha' => $result['isha'],
        ];

        $labels = [
            'fajr' => 'İmsak',
            'sunrise' => 'Güneş',
            'dhuhr' => 'Öğle',
            'asr' => 'İkindi',
            'maghrib' => 'Akşam',
            'isha' => 'Yatsı',
        ];

        if ($result['date'] === $today) {
            foreach ($times as $key => $time) {
                if ($time > $now) {
                    $diff = strtotime($time) - strtotime($now);
                    $hours = (int) ($diff / 3600);
                    $minutes = (int) (($diff % 3600) / 60);
                    $seconds = $diff % 60;

                    return [
                        'name' => $labels[$key],
                        'key' => $key,
                        'time' => $time,
                        'date' => $result['date'],
                        'remaining' => sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds),
                        'remaining_seconds' => $diff,
                    ];
                }
            }
        }

        $firstPrayer = array_key_first($times);
        $diff = strtotime($today . ' ' . $times[$firstPrayer]) - strtotime($now);
        if ($diff < 0) {
            $diff += 86400;
        }
        $hours = (int) ($diff / 3600);
        $minutes = (int) (($diff % 3600) / 60);
        $seconds = $diff % 60;

        return [
            'name' => $labels[$firstPrayer],
            'key' => $firstPrayer,
            'time' => $times[$firstPrayer],
            'date' => $result['date'],
            'remaining' => sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds),
            'remaining_seconds' => $diff,
        ];
    }

    public function getPrayerTimesArray(array $prayerTime): array
    {
        return [
            ['key' => 'fajr', 'name' => 'İmsak', 'time' => $prayerTime['fajr']],
            ['key' => 'sunrise', 'name' => 'Güneş', 'time' => $prayerTime['sunrise']],
            ['key' => 'dhuhr', 'name' => 'Öğle', 'time' => $prayerTime['dhuhr']],
            ['key' => 'asr', 'name' => 'İkindi', 'time' => $prayerTime['asr']],
            ['key' => 'maghrib', 'name' => 'Akşam', 'time' => $prayerTime['maghrib']],
            ['key' => 'isha', 'name' => 'Yatsı', 'time' => $prayerTime['isha']],
        ];
    }

    public function isPrayerTimePassed(string $time): bool
    {
        return $time < date('H:i:s');
    }
}
