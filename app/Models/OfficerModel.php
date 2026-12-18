<?php

namespace App\Models;

use CodeIgniter\Model;

class OfficerModel extends Model
{
    protected $table         = 'officers';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['user_id', 'nama', 'bidang', 'kontak'];

    /**
     * Semua petugas aktif (punya akun dan akun aktif): [id => ['id','nama','bidang','kontak']].
     * Digunakan untuk dropdown penugasan laporan oleh admin — hanya tampilkan yang bisa login.
     */
    public function daftarAktif(): array
    {
        $rows = $this->db->table('officers o')
            ->select('o.id, o.nama, o.bidang, o.kontak')
            ->join('users u', 'u.id = o.user_id', 'inner')
            ->where('u.is_active', 1)
            ->where('u.role', 'petugas')
            ->orderBy('o.id', 'ASC')
            ->get()
            ->getResultArray();

        $hasil = [];
        foreach ($rows as $row) {
            $id         = (int) $row['id'];
            $hasil[$id] = [
                'id'     => $id,
                'nama'   => $row['nama'],
                'bidang' => $row['bidang'],
                'kontak' => $row['kontak'],
            ];
        }

        return $hasil;
    }

    /**
     * Semua petugas (dengan atau tanpa akun): [id => ['id','nama','bidang','kontak']].
     * Dipakai untuk referensi umum dan backward-compat dengan kode lama.
     */
    public function daftar(): array
    {
        $hasil = [];

        foreach ($this->orderBy('id', 'ASC')->findAll() as $row) {
            $id         = (int) $row['id'];
            $hasil[$id] = [
                'id'     => $id,
                'nama'   => $row['nama'],
                'bidang' => $row['bidang'],
                'kontak' => $row['kontak'],
            ];
        }

        return $hasil;
    }

    /**
     * Petugas beserta data akun dan statistik penugasan.
     * Digunakan di halaman daftar petugas admin.
     */
    public function denganStatistik(): array
    {
        $rows = $this->db->table('officers o')
            ->select(
                "o.id, o.nama, o.bidang, o.kontak, o.user_id,
                 u.email, u.is_active,
                 COUNT(DISTINCT ra.report_id) AS total,
                 COUNT(DISTINCT CASE WHEN r.status = 'diproses' THEN ra.report_id END) AS aktif",
                false
            )
            ->join('users u', 'u.id = o.user_id', 'left')
            ->join('report_assignments ra', 'ra.officer_id = o.id', 'left')
            ->join('reports r', 'r.id = ra.report_id', 'left')
            ->groupBy('o.id, o.nama, o.bidang, o.kontak, o.user_id, u.email, u.is_active')
            ->orderBy('o.id', 'ASC')
            ->get()
            ->getResultArray();

        return array_map(static fn (array $row): array => [
            'id'        => (int) $row['id'],
            'nama'      => $row['nama'],
            'bidang'    => $row['bidang'],
            'kontak'    => $row['kontak'],
            'user_id'   => $row['user_id'] !== null ? (int) $row['user_id'] : null,
            'email'     => $row['email'] ?? null,
            'is_active' => $row['is_active'] !== null ? (int) $row['is_active'] : null,
            'aktif'     => (int) $row['aktif'],
            'total'     => (int) $row['total'],
        ], $rows);
    }

    /**
     * Satu petugas beserta data akun usernya.
     */
    public function denganAkun(int $id): ?array
    {
        $row = $this->db->table('officers o')
            ->select('o.*, u.email, u.is_active')
            ->join('users u', 'u.id = o.user_id', 'left')
            ->where('o.id', $id)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    /**
     * Cari profil petugas berdasarkan user_id (untuk dashboard petugas yang login).
     */
    public function findByUserId(int $userId): ?array
    {
        return $this->where('user_id', $userId)->first();
    }

    /**
     * Jumlah laporan yang pernah ditugaskan kepada petugas ini.
     */
    public function jumlahPenugasan(int $id): int
    {
        $row = $this->db->table('report_assignments')
            ->select('COUNT(DISTINCT report_id) AS n', false)
            ->where('officer_id', $id)
            ->get()
            ->getRowArray();

        return (int) ($row['n'] ?? 0);
    }

    public function namaSudahAda(string $nama, ?int $kecualiId = null): bool
    {
        $builder = $this->db->table('officers')->where('nama', $nama);

        if ($kecualiId !== null) {
            $builder->where('id !=', $kecualiId);
        }

        return $builder->countAllResults() > 0;
    }
}
