<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\OfficerModel;
use App\Models\ReportModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $userId    = $this->userId();
        $officer   = (new OfficerModel())->findByUserId($userId);

        // Petugas belum punya profil officers (kasus lama / data inkonsisten)
        if ($officer === null) {
            return view('pages/petugas/dashboard', [
                'title'      => 'Dashboard Petugas - CampusCare',
                'activeNav'  => 'dashboard',
                'namaDepan'  => explode(' ', (string) session()->get('nama'))[0],
                'officer'    => null,
                'stats'      => ['total' => 0, 'diproses' => 0, 'menunggu_verifikasi' => 0, 'selesai' => 0],
                'latest'     => [],
            ]);
        }

        $officerId  = (int) $officer['id'];
        $model      = new ReportModel();
        $nama       = trim((string) session()->get('nama'));
        $namaDepan  = $nama !== '' ? explode(' ', $nama)[0] : 'Petugas';

        return view('pages/petugas/dashboard', [
            'title'     => 'Dashboard Petugas - CampusCare',
            'activeNav' => 'dashboard',
            'namaDepan' => $namaDepan,
            'officer'   => $officer,
            'stats'     => $model->statistikPetugas($officerId),
            'latest'    => $model->terbaruPetugas($officerId, 5),
        ]);
    }
}
