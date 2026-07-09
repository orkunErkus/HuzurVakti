<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class TasbihController extends Controller
{
    public function index(): void
    {
        $db = Database::getInstance();
        $user = $this->getAuthUser();

        $dhikrList = [
            ['name' => 'Sübhanallah', 'target' => 33, 'description' => 'Allah\'ı tüm noksanlıklardan tenzih ederim.'],
            ['name' => 'Elhamdülillah', 'target' => 33, 'description' => 'Hamd Allah\'a mahsustur.'],
            ['name' => 'Allahu Ekber', 'target' => 33, 'description' => 'Allah en büyüktür.'],
            ['name' => 'La ilahe illallah', 'target' => 100, 'description' => 'Allah\'tan başka ilah yoktur.'],
            ['name' => 'Estağfirullah', 'target' => 100, 'description' => 'Allah\'dan bağışlanma dilerim.'],
            ['name' => 'Sübhanallahil azimi ve bihamdihi', 'target' => 100, 'description' => 'Allah\'ı tüm noksanlıklardan tenzih eder, O\'nu hamd ile anarım.'],
            ['name' => 'La havle ve la kuvvete illa billah', 'target' => 100, 'description' => 'Güç ve kuvvet ancak Allah\'tandır.'],
            ['name' => 'Salavat-ı Şerife', 'target' => 100, 'description' => 'Peygamberimiz (s.a.v.)\'e salat ve selam okumak.'],
        ];

        $history = [];
        if ($user) {
            $history = $db->fetchAll(
                "SELECT * FROM tasbih_sessions WHERE user_id = ? ORDER BY created_at DESC LIMIT 10",
                [$user['id']]
            );
        }

        $this->view('tasbih/index', [
            'title' => 'Dijital Tesbih - Huzur Vakti',
            'dhikrList' => $dhikrList,
            'history' => $history,
        ]);
    }
}
