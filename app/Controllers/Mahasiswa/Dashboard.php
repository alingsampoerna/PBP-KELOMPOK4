<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\ReportModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $userId = $this->userId();
        $model  = new ReportModel();

        $nama      = trim((string) session()->get('nama'));
        $namaDepan = $nama !== '' ? explode(' ', $nama)[0] : 'Mahasiswa';

        return view('pages/mahasiswa/dashboard', [
            'title'     => 'Dashboard - CampusCare',
            'activeNav' => 'dashboard',
            'namaDepan' => $namaDepan,
            'stats'     => $model->statistikUser($userId),
            'latest'    => $model->terbaruUser($userId, 5),
        ]);
    }
}