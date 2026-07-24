<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class QiblaController extends Controller
{
    private const KAABA_LAT = 21.4225;
    private const KAABA_LNG = 39.8262;

    public function index(): void
    {
        $db = Database::getInstance();
        $user = $this->getAuthUser();

        $userLat = null;
        $userLng = null;
        $qiblaDirection = null;

        if ($user) {
            $settings = $db->fetch(
                "SELECT latitude, longitude FROM user_settings WHERE user_id = ?",
                [$user['id']]
            );
            if ($settings && $settings['latitude'] && $settings['longitude']) {
                $userLat = (float) $settings['latitude'];
                $userLng = (float) $settings['longitude'];
            }
        }

        if ($userLat !== null && $userLng !== null) {
            $qiblaDirection = $this->calculateQiblaDirection($userLat, $userLng);
        }

        $this->view('qibla/index', [
            'title' => 'Kıble Pusulası - Huzur Vakti',
            'kaabaLat' => self::KAABA_LAT,
            'kaabaLng' => self::KAABA_LNG,
            'userLat' => $userLat,
            'userLng' => $userLng,
            'qiblaDirection' => $qiblaDirection,
        ]);
    }

    public function declination(): void
    {
        $lat = $_GET['lat'] ?? null;
        $lon = $_GET['lon'] ?? null;
        if ($lat === null || $lon === null) {
            $this->json(['error' => 'lat and lon required'], 400);
            return;
        }
        $url = "https://www.ngdc.noaa.gov/geomag-web/calculators/calculateDeclination?lat1={$lat}&lon1={$lon}&resultFormat=json";
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_USERAGENT => 'HuzurVakti/1.0',
            CURLOPT_FOLLOWLOCATION => true,
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($httpCode !== 200 || !$response) {
            $this->json(['error' => 'API failed'], 502);
            return;
        }
        header('Content-Type: application/json');
        echo $response;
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
}
