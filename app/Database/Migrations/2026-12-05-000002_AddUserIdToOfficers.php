<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration 9 — Hubungkan tabel officers ke tabel users.
 *
 * Menambahkan kolom user_id (nullable) ke officers dan foreign key ke users.
 * Officers lama yang belum punya akun tetap valid dengan user_id = NULL.
 * Saat admin membuat akun petugas baru, user_id akan diisi.
 *
 * UNIQUE constraint pada user_id memastikan satu akun hanya bisa
 * terhubung ke satu profil petugas.
 */
class AddUserIdToOfficers extends Migration
{
    public function up(): void
    {
        // Tambah kolom user_id setelah id; nullable agar officers lama tidak error
        $this->db->query(
            "ALTER TABLE `officers`
             ADD COLUMN `user_id` INT(10) UNSIGNED NULL DEFAULT NULL
             AFTER `id`"
        );

        // Index unik: satu akun user hanya bisa punya satu profil petugas
        // NULL dikecualikan dari UNIQUE oleh MySQL (beberapa NULL diperbolehkan)
        $this->db->query(
            "ALTER TABLE `officers`
             ADD UNIQUE INDEX `uq_officers_user_id` (`user_id`)"
        );

        // Foreign key: jika akun user dihapus, user_id di officers menjadi NULL
        // (ON DELETE SET NULL). Ini lebih aman daripada CASCADE karena
        // data riwayat officers tetap terjaga.
        $this->db->query(
            "ALTER TABLE `officers`
             ADD CONSTRAINT `fk_officers_user`
             FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
             ON UPDATE CASCADE
             ON DELETE SET NULL"
        );
    }

    public function down(): void
    {
        // Urutan penting: hapus FK dulu, baru index, baru kolom
        $this->db->query(
            "ALTER TABLE `officers` DROP FOREIGN KEY `fk_officers_user`"
        );

        $this->db->query(
            "ALTER TABLE `officers` DROP INDEX `uq_officers_user_id`"
        );

        $this->db->query(
            "ALTER TABLE `officers` DROP COLUMN `user_id`"
        );
    }
}
