<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ReportModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $model    = new ReportModel();
        $kategori = (new CategoryModel())->daftar();

        $stats = $model->statistik();
        $total = $stats['total'];

        // Distribusi status (jumlah dan persentase)
        $distribusi = [];
        foreach (cc_status_list() as $nilai => $label) {
            $jumlah       = $stats[$nilai] ?? 0;
            $distribusi[] = [
                'status' => $nilai,
                'label'  => $label,
                'jumlah' => $jumlah,
                'persen' => $total > 0 ? (int) round($jumlah / $total * 100) : 0,
            ];
        }

        // Laporan per kategori (untuk grafik)
        $perKategori = $model->perKategori($kategori);
        $counts      = array_column($perKategori, 'jumlah');
        $maxKategori = $counts === [] ? 1 : max(1, ...$counts);

        return view('pages/admin/dashboard', [
            'title'          => 'Dashboard Admin - CampusCare',
            'activeNav'      => 'dashboard',
            'stats'          => $stats,
            'distribusi'     => $distribusi,
            'tingkatSelesai' => $total > 0 ? (int) round($stats['selesai'] / $total * 100) : 0,
            'perKategori'    => $perKategori,
            'maxKategori'    => $maxKategori,
            'latest'         => $model->terbaruAdmin(5),
        ]);
    }
}