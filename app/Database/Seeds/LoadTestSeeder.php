<?php

namespace App\Database\Seeds;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

class LoadTestSeeder extends Seeder
{
    public function run(): void
    {
        $jumlah = 5000;
        $email  = 'loadtest@kampus.ac.id';
        $now    = date('Y-m-d H:i:s');

        $user = $this->db->table('users')->where('email', $email)->get()->getRowArray();

        if ($user === null) {
            $this->db->table('users')->insert([
                'nama'       => 'Pengguna Uji Beban',
                'nim'        => '9999999999',
                'email'      => $email,
                'password'   => password_hash('UjiBeban123', PASSWORD_DEFAULT),
                'role'       => 'mahasiswa',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $userId = (int) $this->db->insertID();
        } else {
            $userId = (int) $user['id'];
        }

        $kategori = array_column($this->db->table('categories')->select('id')->get()->getResultArray(), 'id');
        if ($kategori === []) {
            CLI::error('Belum ada kategori. Jalankan DatabaseSeeder lebih dulu.');

            return;
        }

        $status = ['menunggu', 'diproses', 'selesai', 'ditolak'];
        $baris  = [];

        for ($i = 1; $i <= $jumlah; $i++) {
            $waktu   = date('Y-m-d H:i:s', time() - random_int(0, 365 * 24 * 3600));
            $baris[] = [
                'user_id'     => $userId,
                'kategori_id' => $kategori[array_rand($kategori)],
                'judul'       => 'Laporan uji beban ' . $i,
                'lokasi'      => 'Gedung ' . chr(65 + $i % 5) . ', Lantai ' . (1 + $i % 4),
                'deskripsi'   => 'Data uji beban nomor ' . $i . ' untuk pengukuran performa.',
                'status'      => $status[array_rand($status)],
                'created_at'  => $waktu,
                'updated_at'  => $waktu,
            ];
        }

        foreach (array_chunk($baris, 500) as $bagian) {
            $this->db->table('reports')->insertBatch($bagian);
        }

        CLI::write($jumlah . ' laporan uji dibuat untuk ' . $email . ' (password: UjiBeban123).', 'yellow');
        CLI::write('Hapus setelah uji dengan perintah SQL pembersihan di panduan.', 'yellow');
    }
}