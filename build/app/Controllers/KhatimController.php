<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class KhatimController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $db = Database::getInstance();
        $user = $this->getAuthUser();

        $khatims = $db->fetchAll(
            "SELECT k.*, COUNT(kp.id) as completed_count
             FROM khatims k
             LEFT JOIN khatim_progress kp ON k.id = kp.khatim_id
             WHERE k.user_id = ?
             GROUP BY k.id
             ORDER BY k.id DESC",
            [$user['id']]
        );

        foreach ($khatims as &$khatim) {
            $khatim['progress_percentage'] = $khatim['target_juz'] > 0
                ? round(($khatim['completed_juz'] / $khatim['target_juz']) * 100, 1)
                : 0;
            $khatim['completed_juzes'] = $db->fetchAll(
                "SELECT juz_number FROM khatim_progress WHERE khatim_id = ? ORDER BY juz_number ASC",
                [$khatim['id']]
            );
        }
        unset($khatim);

        $activeKhatim = null;
        foreach ($khatims as $khatim) {
            if ($khatim['status'] === 'active') {
                $activeKhatim = $khatim;
                break;
            }
        }

        $this->view('khatim/index', [
            'title' => 'Hatim Takibi - Huzur Vakti',
            'khatims' => $khatims,
            'activeKhatim' => $activeKhatim,
        ]);
    }
}
