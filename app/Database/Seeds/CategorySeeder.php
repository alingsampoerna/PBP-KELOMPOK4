<?php

namespace App\Database\Seeds;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            'Fasilitas Kelas',
            'Listrik',
            'Internet',
            'Toilet',
            'Peralatan',
            'Gedung',
            'Lainnya',
        ];

        $ditambah = 0;

        foreach ($kategori as $nama) {
            $ada = $this->db->table('categories')->where('nama', $nama)->countAllResults();
            if ($ada > 0) {
                continue;
            }

            $this->db->table('categories')->insert([
                'nama'       => $nama,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $ditambah++;
        }

        CLI::write('Kategori ditambahkan: ' . $ditambah . ' dari ' . count($kategori) . '.', 'green');
    }
}