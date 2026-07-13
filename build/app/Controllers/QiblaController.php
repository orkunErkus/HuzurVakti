<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class QiblaController extends Controller
{
    public function index(): void
    {
        $db = Database::getInstance();
        $user = $this->getAuthUser();

        $kaabaLat = 21.4225;
        $kaabaLng = 39.8262;

        $userLat = null;
        $userLng = null;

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

        $this->view('qibla/index', [
            'title' => 'Kıble Pusulası - Huzur Vakti',
            'kaabaLat' => $kaabaLat,
            'kaabaLng' => $kaabaLng,
            'userLat' => $userLat,
            'userLng' => $userLng,
        ]);
    }
}
