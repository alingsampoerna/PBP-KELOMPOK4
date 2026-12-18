<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration 11 — Tambah kolom catatan ke report_assignments.
 *
 * Admin bisa memberikan instruksi/catatan saat menugaskan petugas.
 * Petugas dapat membaca catatan ini di halaman detail tugas.
 *
 * SAFE: ADD COLUMN NULL; semua penugasan lama tetap valid dengan catatan = NULL.
 */
class AddCatatanToAssignments extends Migration
{
    public function up(): void
    {
        $this->db->query(
            "ALTER TABLE `report_assignments`
             ADD COLUMN `catatan` VARCHAR(300) NULL DEFAULT NULL
             AFTER `officer_id`"
        );
    }

    public function down(): void
    {
        $this->db->query(
            "ALTER TABLE `report_assignments` DROP COLUMN `catatan`"
        );
    }
}
