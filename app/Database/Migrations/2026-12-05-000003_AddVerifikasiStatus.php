<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration 10 — Tambah status 'menunggu_verifikasi' dan kolom bukti pekerjaan.
 *
 * Perubahan:
 * 1. reports.status        : ENUM diperluas dengan 'menunggu_verifikasi'
 * 2. report_histories.status: ENUM diperluas dengan 'menunggu_verifikasi'
 * 3. reports.foto_bukti    : file bukti yang diunggah petugas (nullable)
 * 4. reports.catatan_petugas: catatan hasil pekerjaan dari petugas (nullable)
 *
 * SAFE: MODIFY ENUM hanya menambah nilai baru; data lama tidak berubah.
 * Kolom baru NULL; laporan lama tetap valid.
 */
class AddVerifikasiStatus extends Migration
{
    public function up(): void
    {
        // Perluas ENUM status pada tabel reports
        $this->db->query(
            "ALTER TABLE `reports`
             MODIFY COLUMN `status`
             ENUM('menunggu','diproses','menunggu_verifikasi','selesai','ditolak')
             NOT NULL DEFAULT 'menunggu'"
        );

        // Tambah kolom foto bukti pekerjaan petugas
        // Menyimpan nama file acak di writable/uploads/bukti/
        $this->db->query(
            "ALTER TABLE `reports`
             ADD COLUMN `foto_bukti` VARCHAR(100) NULL DEFAULT NULL
             AFTER `foto_alt`"
        );

        // Tambah kolom catatan dari petugas tentang hasil pengerjaannya
        $this->db->query(
            "ALTER TABLE `reports`
             ADD COLUMN `catatan_petugas` TEXT NULL DEFAULT NULL
             AFTER `foto_bukti`"
        );

        // Perluas ENUM status pada tabel report_histories
        // (riwayat harus bisa mencatat semua nilai status yang ada di reports)
        $this->db->query(
            "ALTER TABLE `report_histories`
             MODIFY COLUMN `status`
             ENUM('menunggu','diproses','menunggu_verifikasi','selesai','ditolak')
             NOT NULL"
        );
    }

    public function down(): void
    {
        // Hapus kolom tambahan dulu sebelum mempersempit ENUM
        $this->db->query(
            "ALTER TABLE `reports` DROP COLUMN `catatan_petugas`"
        );

        $this->db->query(
            "ALTER TABLE `reports` DROP COLUMN `foto_bukti`"
        );

        // Kembalikan ENUM ke 4 nilai lama.
        // PERHATIAN: hanya aman jika belum ada row dengan status='menunggu_verifikasi'.
        $this->db->query(
            "ALTER TABLE `reports`
             MODIFY COLUMN `status`
             ENUM('menunggu','diproses','selesai','ditolak')
             NOT NULL DEFAULT 'menunggu'"
        );

        $this->db->query(
            "ALTER TABLE `report_histories`
             MODIFY COLUMN `status`
             ENUM('menunggu','diproses','selesai','ditolak')
             NOT NULL"
        );
    }
}
