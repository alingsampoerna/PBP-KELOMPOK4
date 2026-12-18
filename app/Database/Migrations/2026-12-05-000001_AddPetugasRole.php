<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration 8 — Perluas ENUM role dan tambah kolom is_active ke users.
 *
 * SAFE: hanya menambah nilai ENUM baru dan kolom baru.
 * Data mahasiswa dan admin yang sudah ada tidak tersentuh.
 */
class AddPetugasRole extends Migration
{
    public function up(): void
    {
        // Perluas ENUM role: tambah nilai 'petugas'
        $this->db->query(
            "ALTER TABLE `users`
             MODIFY COLUMN `role`
             ENUM('mahasiswa', 'admin', 'petugas') NOT NULL DEFAULT 'mahasiswa'"
        );

        // Tambah kolom is_active: 1 = aktif (default), 0 = dinonaktifkan admin
        // Semua akun lama (mahasiswa dan admin) otomatis menjadi aktif.
        $this->db->query(
            "ALTER TABLE `users`
             ADD COLUMN `is_active` TINYINT(1) UNSIGNED NOT NULL DEFAULT 1
             AFTER `role`"
        );
    }

    public function down(): void
    {
        // Hapus kolom is_active
        // Catatan: DROP COLUMN aman karena tidak ada constraint yang bergantung padanya.
        $this->db->query(
            "ALTER TABLE `users` DROP COLUMN `is_active`"
        );

        // Kembalikan ENUM ke dua nilai lama.
        // PERHATIAN: rollback ini hanya aman jika belum ada row dengan role='petugas'.
        $this->db->query(
            "ALTER TABLE `users`
             MODIFY COLUMN `role`
             ENUM('mahasiswa', 'admin') NOT NULL DEFAULT 'mahasiswa'"
        );
    }
}
