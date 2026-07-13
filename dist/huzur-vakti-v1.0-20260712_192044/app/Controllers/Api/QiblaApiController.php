<?php

namespace App\Controllers\Api;

use App\Core\Controller;

class QiblaApiController extends Controller
{
    private const KAABA_LAT = 21.4225;
    private const KAABA_LNG = 39.8262;

    public function calculate(): void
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

        $qiblaDirection = $this->calculateQiblaDirection($lat, $lng);
        $distance = $this->calculateDistance($lat, $lng, self::KAABA_LAT, self::KAABA_LNG);

        $this->success([
            'qibla_direction' => round($qiblaDirection, 2),
            'distance_km' => round($distance, 2),
            'kaaba' => [
                'latitude' => self::KAABA_LAT,
                'longitude' => self::KAABA_LNG,
            ],
        ]);
    }

    private function calculateQiblaDirection(float $lat, float $lng): float
    {
        $latRad = deg2rad($lat);
        $lngRad = deg2rad($lng);
        $kaabaLatRad = deg2rad(self::KAABA_LAT);
        $kaabaLngRad = deg2rad(self::KAABA_LNG);

        $dLng = $kaabaLngRad - $lngRad;

        $y = sin($dLng);
        $x = cos($latRad) * tan($kaabaLatRad) - sin($latRad) * cos($dLng);

        $bearing = rad2deg(atan2($y, $x));

        return fmod($bearing + 360, 360);
    }

    private function calculateDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371;

        $latRad1 = deg2rad($lat1);
        $latRad2 = deg2rad($lat2);
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2 + cos($latRad1) * cos($latRad2) * sin($dLng / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
