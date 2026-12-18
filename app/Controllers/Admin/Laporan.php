<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AssignmentModel;
use App\Models\CategoryModel;
use App\Models\OfficerModel;
use App\Models\ReportHistoryModel;
use App\Models\ReportModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Files\File;

class Laporan extends BaseController
{
    private const PER_PAGE         = 8;
    private const UPLOAD_DIR       = 'uploads/laporan';    // foto kerusakan
    private const UPLOAD_BUKTI     = 'uploads/bukti';      // foto bukti pekerjaan

    // ------------------------------------------------------------
    // SEMUA LAPORAN
    // ------------------------------------------------------------

    public function index(): string
    {
        $model      = new ReportModel();
        $kategori   = (new CategoryModel())->daftar();
        $statusList = cc_status_list();

        $q          = mb_substr($this->getString('q'), 0, 100);
        $status     = $this->getString('status');
        $kategoriId = (int) $this->getString('kategori');
        $dari       = $this->tanggalValid($this->getString('dari'));
        $sampai     = $this->tanggalValid($this->getString('sampai'));

        if (! isset($statusList[$status])) {
            $status = '';
        }
        $kategoriId = isset($kategori[$kategoriId]) ? (string) $kategoriId : '';

        if ($dari !== '' && $sampai !== '' && $dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $filter = [
            'q'        => $q,
            'status'   => $status,
            'kategori' => $kategoriId,
            'dari'     => $dari,
            'sampai'   => $sampai,
        ];

        $total        = $model->hitungAdmin($filter);
        $totalHalaman = max(1, (int) ceil($total / self::PER_PAGE));
        $halaman      = min(max((int) $this->getString('page'), 1), $totalHalaman);

        $items = $model->daftarAdmin($filter, self::PER_PAGE, ($halaman - 1) * self::PER_PAGE);

        return view('pages/admin/laporan_index', [
            'title'      => 'Semua Laporan - CampusCare Admin',
            'activeNav'  => 'laporan',
            'reports'    => $items,
            'total'      => $total,
            'totalSemua' => $model->statistik()['total'],
            'perPage'    => self::PER_PAGE,
            'page'       => $halaman,
            'totalPages' => $totalHalaman,
            'filter'     => $filter,
            'query'      => array_filter($filter, static fn (string $v): bool => $v !== ''),
            'kategori'   => $kategori,
            'statusList' => $statusList,
        ]);
    }

    // ------------------------------------------------------------
    // DETAIL LAPORAN
    // ------------------------------------------------------------

    public function show(int $id): string
    {
        $report  = $this->laporanAtau404($id);
        $riwayat = (new ReportHistoryModel())->forReport($id);

        // Hanya petugas aktif yang bisa dipilih untuk penugasan
        $opsiPetugas = [];
        foreach ((new OfficerModel())->daftarAktif() as $petugasId => $petugas) {
            $opsiPetugas[$petugasId] = $petugas['nama'] . ' (' . $petugas['bidang'] . ')';
        }

        // Alasan penolakan diambil dari catatan riwayat terakhir (status ditolak)
        $alasanDitolak = null;
        if ($report['status'] === 'ditolak' && $riwayat !== []) {
            $terakhir      = end($riwayat);
            $alasanDitolak = $terakhir['catatan'] ?? null;
        }

        // Catatan pengembalian (admin menolak hasil petugas)
        $catatanKembali = null;
        if ($report['status'] === 'diproses' && $riwayat !== []) {
            // Ambil riwayat terakhir; jika sebelumnya menunggu_verifikasi maka ada catatan kembali
            $terakhir = end($riwayat);
            if (($terakhir['status'] ?? '') === 'diproses'
                && str_starts_with($terakhir['catatan'] ?? '', 'Pengajuan ditolak:')) {
                $catatanKembali = $terakhir['catatan'];
            }
        }

        $adaFoto      = $this->pathFoto($report) !== null;
        $adaFotoBukti = $this->pathFotoBukti($report) !== null;

        return view('pages/admin/laporan_detail', [
            'title'          => 'Detail Laporan - CampusCare Admin',
            'activeNav'      => 'laporan',
            'report'         => $report,
            'riwayat'        => $riwayat,
            'opsiPetugas'    => $opsiPetugas,
            'alasanDitolak'  => $alasanDitolak,
            'catatanKembali' => $catatanKembali,
            'fotoUrl'        => $adaFoto
                                 ? site_url('admin/laporan/' . (int) $report['id'] . '/foto')
                                 : null,
            'fotoBuktiUrl'   => $adaFotoBukti
                                 ? site_url('admin/laporan/' . (int) $report['id'] . '/foto-bukti')
                                 : null,
            'fotoAlt'        => ! empty($report['foto_alt'])
                                 ? $report['foto_alt']
                                 : 'Foto kerusakan: ' . $report['judul'],
        ]);
    }

    // ------------------------------------------------------------
    // UBAH STATUS
    // ------------------------------------------------------------

    public function updateStatus(int $id)
    {
        $model   = new ReportModel();
        $report  = $this->laporanAtau404($id);
        $petugas = (new OfficerModel())->daftarAktif();
        $tujuan  = site_url('admin/laporan/' . $id);
        $aksi    = (string) $this->request->getPost('aksi');

        /**
         * Alur status yang didukung:
         *   proses      : menunggu           → diproses           (admin tugaskan petugas)
         *   tolak       : menunggu           → ditolak            (admin tolak laporan)
         *   verifikasi  : menunggu_verifikasi → selesai           (admin setujui hasil)
         *   kembalikan  : menunggu_verifikasi → diproses          (admin minta perbaikan)
         */
        $alur = [
            'proses'      => ['menunggu',            'diproses'],
            'tolak'       => ['menunggu',             'ditolak'],
            'verifikasi'  => ['menunggu_verifikasi',  'selesai'],
            'kembalikan'  => ['menunggu_verifikasi',  'diproses'],
        ];

        if (! isset($alur[$aksi]) || $report['status'] !== $alur[$aksi][0]) {
            $labelSaatIni = cc_status_list()[$report['status']] ?? $report['status'];

            return redirect()->to($tujuan)
                ->with('error', 'Tindakan tersebut tidak dapat dilakukan karena laporan berstatus ' . $labelSaatIni . '.');
        }

        [$statusLama, $statusBaru] = $alur[$aksi];

        // Validasi per aksi
        $rules = match ($aksi) {
            'proses' => [
                'petugas_id' => [
                    'label'  => 'Petugas',
                    'rules'  => ['required', 'in_list[' . (implode(',', array_keys($petugas)) ?: '0') . ']'],
                    'errors' => [
                        'required' => 'Pilih petugas yang akan menangani laporan.',
                        'in_list'  => 'Pilih petugas aktif yang tersedia pada daftar.',
                    ],
                ],
                'catatan_proses' => [
                    'label'  => 'Catatan',
                    'rules'  => ['permit_empty', 'max_length[300]'],
                    'errors' => ['max_length' => 'Catatan maksimal 300 karakter.'],
                ],
            ],
            'tolak' => [
                'alasan' => [
                    'label'  => 'Alasan penolakan',
                    'rules'  => ['required', 'min_length[10]', 'max_length[300]'],
                    'errors' => [
                        'required'   => 'Alasan penolakan wajib diisi.',
                        'min_length' => 'Alasan minimal 10 karakter agar mahasiswa memahaminya.',
                        'max_length' => 'Alasan maksimal 300 karakter.',
                    ],
                ],
            ],
            'verifikasi' => [
                'catatan_verifikasi' => [
                    'label'  => 'Catatan verifikasi',
                    'rules'  => ['required', 'min_length[5]', 'max_length[300]'],
                    'errors' => [
                        'required'   => 'Catatan verifikasi wajib diisi.',
                        'min_length' => 'Catatan minimal 5 karakter.',
                        'max_length' => 'Catatan maksimal 300 karakter.',
                    ],
                ],
            ],
            'kembalikan' => [
                'catatan_kembalikan' => [
                    'label'  => 'Catatan perbaikan',
                    'rules'  => ['required', 'min_length[10]', 'max_length[300]'],
                    'errors' => [
                        'required'   => 'Catatan perbaikan wajib diisi.',
                        'min_length' => 'Catatan minimal 10 karakter agar petugas memahaminya.',
                        'max_length' => 'Catatan maksimal 300 karakter.',
                    ],
                ],
            ],
        };

        if (! $this->validate($rules)) {
            return redirect()->to($tujuan)
                ->with('errors', $this->validator->getErrors())
                ->with('old', $this->request->getPost([
                    'petugas_id', 'catatan_proses', 'alasan',
                    'catatan_verifikasi', 'catatan_kembalikan',
                ]))
                ->with('form_error', $aksi);
        }

        // Siapkan data perubahan
        $officerId = null;
        $catatan   = '';
        $pesan     = '';

        switch ($aksi) {
            case 'proses':
                $officerId   = (int) $this->request->getPost('petugas_id');
                $namaPetugas = $petugas[$officerId]['nama'];
                $tambahan    = trim((string) $this->request->getPost('catatan_proses'));
                $catatan     = 'Petugas ' . $namaPetugas . ' ditugaskan.'
                               . ($tambahan !== '' ? ' ' . $tambahan : '');
                $pesan       = 'Laporan diproses dan ' . $namaPetugas . ' ditugaskan.';
                break;

            case 'tolak':
                $catatan = trim((string) $this->request->getPost('alasan'));
                $pesan   = 'Laporan ditolak. Alasan akan terlihat oleh mahasiswa.';
                break;

            case 'verifikasi':
                $catatan = trim((string) $this->request->getPost('catatan_verifikasi'));
                $pesan   = 'Pekerjaan petugas diverifikasi. Laporan ditandai selesai.';
                break;

            case 'kembalikan':
                $catatan = 'Pengajuan ditolak: ' . trim((string) $this->request->getPost('catatan_kembalikan'));
                $pesan   = 'Pengajuan petugas ditolak. Status dikembalikan ke Diproses.';
                break;
        }

        try {
            $berhasil = $model->ubahStatus(
                $id,
                $statusLama,
                $statusBaru,
                $officerId,
                $catatan,
                $this->userId()
            );
        } catch (\Throwable $e) {
            log_message('error', 'Gagal mengubah status laporan #' . $id . ': ' . $e->getMessage());

            return redirect()->to($tujuan)
                ->with('error', 'Perubahan gagal disimpan. Tidak ada data yang berubah. Silakan coba lagi.');
        }

        if (! $berhasil) {
            return redirect()->to($tujuan)
                ->with('error', 'Status laporan baru saja diubah oleh admin lain. Halaman telah dimuat ulang dengan data terbaru.');
        }

        return redirect()->to($tujuan)->with('success', $pesan);
    }

    // ------------------------------------------------------------
    // SAJIKAN FOTO KERUSAKAN
    // ------------------------------------------------------------

    public function foto(int $id)
    {
        $report = $this->laporanAtau404($id);
        $path   = $this->pathFoto($report);

        if ($path === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->sajiGambar($path);
    }

    // ------------------------------------------------------------
    // SAJIKAN FOTO BUKTI PEKERJAAN
    // ------------------------------------------------------------

    public function fotoBukti(int $id)
    {
        $report = $this->laporanAtau404($id);
        $path   = $this->pathFotoBukti($report);

        if ($path === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->sajiGambar($path);
    }

    // ------------------------------------------------------------
    // BANTUAN
    // ------------------------------------------------------------

    private function laporanAtau404(int $id): array
    {
        $report = (new ReportModel())->findAdmin($id);

        if ($report === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $report;
    }

    private function pathFoto(array $report): ?string
    {
        if (empty($report['foto'])) {
            return null;
        }
        $path = WRITEPATH . self::UPLOAD_DIR . '/' . basename($report['foto']);
        return is_file($path) ? $path : null;
    }

    private function pathFotoBukti(array $report): ?string
    {
        if (empty($report['foto_bukti'])) {
            return null;
        }
        $path = WRITEPATH . self::UPLOAD_BUKTI . '/' . basename($report['foto_bukti']);
        return is_file($path) ? $path : null;
    }

    private function sajiGambar(string $path)
    {
        $mime = (new File($path))->getMimeType();
        if (! in_array($mime, ['image/jpeg', 'image/png'], true)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody((string) file_get_contents($path));
    }

    private function getString(string $key): string
    {
        $value = $this->request->getGet($key);
        return is_string($value) ? trim($value) : '';
    }

    private function tanggalValid(string $value): string
    {
        $date = \DateTime::createFromFormat('Y-m-d', $value);
        return ($date !== false && $date->format('Y-m-d') === $value) ? $value : '';
    }
}
