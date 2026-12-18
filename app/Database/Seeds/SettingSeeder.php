<?php

namespace App\Database\Seeds;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $pengaturan = [
            'nama_aplikasi'  => 'CampusCare',
            'maks_upload_mb' => '2',
        ];

        $ditambah = 0;

        foreach ($pengaturan as $kunci => $nilai) {
            // Nilai yang sudah pernah diatur admin tidak ditimpa
            $ada = $this->db->table('settings')->where('kunci', $kunci)->countAllResults();
            if ($ada > 0) {
                continue;
            }

            $this->db->table('settings')->insert([
                'kunci'      => $kunci,
                'nilai'      => $nilai,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $ditambah++;
        }

        CLI::write('Pengaturan ditambahkan: ' . $ditambah . ' dari ' . count($pengaturan) . '.', 'green');
    }
}