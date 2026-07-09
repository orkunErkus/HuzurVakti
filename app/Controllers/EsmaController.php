<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class EsmaController extends Controller
{
    public function index(): void
    {
        $db = Database::getInstance();

        $esmas = $db->fetchAll(
            "SELECT * FROM esmaul_husna ORDER BY number ASC"
        );

        $this->view('esma/index', [
            'title' => 'Esmaül Hüsna - Huzur Vakti',
            'esmas' => $esmas,
        ]);
    }

    public function detail(string $id): void
    {
        $db = Database::getInstance();
        $esmaId = (int) $id;

        $esma = $db->fetch(
            "SELECT * FROM esmaul_husna WHERE id = ?",
            [$esmaId]
        );

        if (!$esma) {
            $this->redirect('/esma');
            return;
        }

        $prevEsma = $db->fetch(
            "SELECT * FROM esmaul_husna WHERE number = ?",
            [$esma['number'] - 1]
        );

        $nextEsma = $db->fetch(
            "SELECT * FROM esmaul_husna WHERE number = ?",
            [$esma['number'] + 1]
        );

        $this->view('esma/detail', [
            'title' => $esma['pronunciation'] . ' - Esmaül Hüsna',
            'esma' => $esma,
            'prevEsma' => $prevEsma,
            'nextEsma' => $nextEsma,
        ]);
    }
}
