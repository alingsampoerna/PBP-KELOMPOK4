<?php

namespace App\Database\Seeds;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

class OfficerSeeder extends Seeder
{
    public function run(): void
    {
        $petugas = [
            ['nama' => 'Budi Santoso',  'bidang' => 'Listrik dan Elektronik', 'kontak' => '0812-1000-0001'],
            ['nama' => 'Rudi Hartono',  'bidang' => 'Jaringan dan IT',        'kontak' => '0812-1000-0002'],
            ['nama' => 'Slamet Riyadi', 'bidang' => 'Sanitasi dan Plumbing',  'kontak' => '0812-1000-0003'],
            ['nama' => 'Dewi Lestari',  'bidang' => 'Peralatan dan Perabot',  'kontak' => '0812-1000-0004'],
            ['nama' => 'Agus Wijaya',   'bidang' => 'Bangunan dan Sipil',     'kontak' => '0812-1000-0005'],
        ];

        $ditambah = 0;

        foreach ($petugas as $data) {
            $ada = $this->db->table('officers')->where('nama', $data['nama'])->countAllResults();
            if ($ada > 0) {
                continue;
            }

            $this->db->table('officers')->insert($data + [
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $ditambah++;
        }

        CLI::write('Petugas ditambahkan: ' . $ditambah . ' dari ' . count($petugas) . '.', 'green');
    }
}