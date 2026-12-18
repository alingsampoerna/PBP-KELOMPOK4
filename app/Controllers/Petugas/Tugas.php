<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\OfficerModel;
use App\Models\ReportHistoryModel;
use App\Models\ReportModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Files\File;

class Tugas extends BaseController
{
    private const PER_PAGE        = 8;
    private const UPLOAD_DIR      = 'uploads/laporan';   // foto kerusakan asli
    private const UPLOAD_BUKTI    = 'uploads/bukti';     // foto bukti pekerjaan
    private const MAX_BUKTI_KB    = 2048;                // 2 MB

    // ------------------------------------------------------------
    // SEMUA TUGAS
    // ------------------------------------------------------------

    public function index(): string
    {
        return $this->daftarTugas('Tugas Saya - CampusCare', 'tugas', []);
    }

    // ------------------------------------------------------------
    // FILTER CEPAT
    // ------------------------------------------------------------

    public function diproses(): string
    {
        return $this->daftarTugas('Dalam Proses - CampusCare', 'diproses', ['status' => 'diproses']);
    }

    public function menungguVerifikasi(): string
    {
        return $this->daftarTugas('Menunggu Verifikasi - CampusCare', 'menunggu_verifikasi', ['status' => 'menunggu_verifikasi']);
    }

    public function riwayat(): string
    {
        return $this->daftarTugas('Riwayat Pekerjaan - CampusCare', 'riwayat', ['status' => 'selesai']);
    }

    // ------------------------------------------------------------
    // DETAIL TUGAS
    // ------------------------------------------------------------

    public function show(int $id): string
    {
        $officerId = $this->officerIdAtau404();
        $report    = $this->tugasSayaAtau404($id, $officerId);
        $riwayat   = (new ReportHistoryModel())->forReport($id);

        $adaFoto      = $this->pathFoto($report) !== null;
        $adaFotoBukti = $this->pathFotoBukti($report) !== null;

        return view('pages/petugas/tugas_detail', [
            'title'         => 'Detail Tugas - CampusCare',
            'activeNav'     => 'tugas',
            'report'        => $report,
            'riwayat'       => $riwayat,
            'fotoUrl'       => $adaFoto
                                ? site_url('petugas/tugas/' . $id . '/foto-bukti?jenis=laporan')
                                : null,
            'fotoBuktiUrl'  => $adaFotoBukti
                                ? site_url('petugas/tugas/' . $id . '/foto-bukti?jenis=bukti')
                                : null,
            'fotoAlt'       => ! empty($report['foto_alt']) ? $report['foto_alt'] : 'Foto kerusakan',
            'maxBuktiKb'    => self::MAX_BUKTI_KB,
        ]);
    }

    // ------------------------------------------------------------
    // AJUKAN PENYELESAIAN
    // ------------------------------------------------------------

    public function ajukanSelesai(int $id)
    {
        $officerId = $this->officerIdAtau404();
        $report    = $this->tugasSayaAtau404($id, $officerId);
        $tujuan    = site_url('petugas/tugas/' . $id);

        // Hanya laporan berstatus 'diproses' yang bisa diajukan
        if ($report['status'] !== 'diproses') {
            return redirect()->to($tujuan)
                ->with('error', 'Laporan ini tidak dalam status Diproses, pengajuan tidak dapat dilakukan.');
        }

        $rules = [
            'catatan_petugas' => [
                'label'  => 'Catatan pekerjaan',
                'rules'  => ['required', 'min_length[10]', 'max_length[1000]'],
                'errors' => [
                    'required'   => 'Catatan pekerjaan wajib diisi.',
                    'min_length' => 'Catatan minimal 10 karakter.',
                    'max_length' => 'Catatan maksimal 1000 karakter.',
                ],
            ],
        ];

        // Validasi foto bukti jika diunggah
        $file   = $this->request->getFile('foto_bukti');
        $adaFile = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;

        if ($adaFile) {
            $rules['foto_bukti'] = [
                'label'  => 'Foto bukti',
                'rules'  => [
                    'uploaded[foto_bukti]',
                    'is_image[foto_bukti]',
                    'mime_in[foto_bukti,image/jpg,image/jpeg,image/png]',
                    'ext_in[foto_bukti,jpg,jpeg,png]',
                    'max_size[foto_bukti,' . self::MAX_BUKTI_KB . ']',
                ],
                'errors' => [
                    'uploaded' => 'Foto bukti gagal diunggah.',
                    'is_image' => 'File bukan gambar yang valid.',
                    'mime_in'  => 'Format foto harus JPG atau PNG.',
                    'ext_in'   => 'Format foto harus JPG atau PNG.',
                    'max_size' => 'Ukuran foto maksimal 2 MB.',
                ],
            ];
        }

        if (! $this->validate($rules)) {
            return redirect()->to($tujuan)
                ->with('errors', $this->validator->getErrors())
                ->with('old', $this->request->getPost(['catatan_petugas']));
        }

        // Simpan foto bukti jika ada
        $namaFileBukti = null;
        if ($adaFile && $file->isValid() && ! $file->hasMoved()) {
            // Pastikan direktori ada
            $dir = WRITEPATH . self::UPLOAD_BUKTI;
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $namaFileBukti = $file->getRandomName();
            $file->move($dir, $namaFileBukti);
        }

        $catatan = trim((string) $this->request->getPost('catatan_petugas'));
        $sekarang = date('Y-m-d H:i:s');

        try {
            $db = \Config\Database::connect();
            $db->transException(true)->transStart();

            // Update status laporan dan isi catatan + foto bukti
            $updateData = [
                'status'          => 'menunggu_verifikasi',
                'catatan_petugas' => $catatan,
                'updated_at'      => $sekarang,
            ];

            if ($namaFileBukti !== null) {
                // Hapus foto bukti lama jika ada
                if (! empty($report['foto_bukti'])) {
                    $lamaBukti = WRITEPATH . self::UPLOAD_BUKTI . '/' . basename($report['foto_bukti']);
                    if (is_file($lamaBukti)) {
                        @unlink($lamaBukti);
                    }
                }
                $updateData['foto_bukti'] = $namaFileBukti;
            }

            $db->table('reports')
               ->where('id', $id)
               ->where('status', 'diproses')
               ->update($updateData);

            if ($db->affectedRows() !== 1) {
                $db->transRollback();
                if ($namaFileBukti !== null) {
                    @unlink(WRITEPATH . self::UPLOAD_BUKTI . '/' . $namaFileBukti);
                }
                return redirect()->to($tujuan)
                    ->with('error', 'Status laporan sudah berubah. Halaman dimuat ulang.');
            }

            // Catat riwayat
            (new ReportHistoryModel())->insert([
                'report_id'  => $id,
                'status'     => 'menunggu_verifikasi',
                'catatan'    => 'Petugas mengajukan penyelesaian: ' . mb_substr($catatan, 0, 200),
                'changed_by' => $this->userId(),
                'waktu'      => $sekarang,
            ]);

            $db->transComplete();
        } catch (\Throwable $e) {
            if ($namaFileBukti !== null) {
                @unlink(WRITEPATH . self::UPLOAD_BUKTI . '/' . $namaFileBukti);
            }
            log_message('error', 'Petugas ajukan selesai #' . $id . ': ' . $e->getMessage());
            return redirect()->to($tujuan)
                ->with('error', 'Gagal menyimpan pengajuan. Silakan coba lagi.');
        }

        return redirect()->to($tujuan)
            ->with('success', 'Pengajuan penyelesaian berhasil dikirim. Menunggu verifikasi admin.');
    }

    // ------------------------------------------------------------
    // SAJIKAN FOTO (kerusakan & bukti)
    // ------------------------------------------------------------

    public function fotoBukti(int $id)
    {
        $officerId = $this->officerIdAtau404();
        $report    = $this->tugasSayaAtau404($id, $officerId);

        $jenis = $this->request->getGet('jenis') === 'bukti' ? 'bukti' : 'laporan';
        $path  = $jenis === 'bukti'
            ? $this->pathFotoBukti($report)
            : $this->pathFoto($report);

        if ($path === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $mime = (new File($path))->getMimeType();
        if (! in_array($mime, ['image/jpeg', 'image/png'], true)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody((string) file_get_contents($path));
    }

    // ------------------------------------------------------------
    // BANTUAN PRIVAT
    // ------------------------------------------------------------

    /**
     * Render halaman daftar tugas dengan filter tertentu.
     */
    private function daftarTugas(string $title, string $activeNav, array $filterDefault): string
    {
        $officerId = $this->officerIdAtau404();
        $model     = new ReportModel();

        $q      = mb_substr($this->getString('q'), 0, 100);
        $status = $filterDefault['status'] ?? $this->getString('status');

        // Validasi nilai status
        $statusValid = array_keys(cc_status_list());
        if (! in_array($status, $statusValid, true)) {
            $status = '';
        }

        $filter = ['q' => $q, 'status' => $status];

        $total        = $model->hitungPetugas($officerId, $filter);
        $totalHalaman = max(1, (int) ceil($total / self::PER_PAGE));
        $halaman      = min(max((int) $this->getString('page'), 1), $totalHalaman);

        $items = $model->daftarPetugas($officerId, $filter, self::PER_PAGE, ($halaman - 1) * self::PER_PAGE);

        return view('pages/petugas/tugas_index', [
            'title'       => $title,
            'activeNav'   => $activeNav,
            'reports'     => $items,
            'total'       => $total,
            'perPage'     => self::PER_PAGE,
            'page'        => $halaman,
            'totalPages'  => $totalHalaman,
            'filter'      => $filter,
            'filterDefault' => $filterDefault,
            'statusList'  => cc_status_list(),
            'judulHalaman' => match ($activeNav) {
                'diproses'            => 'Tugas Dalam Proses',
                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                'riwayat'             => 'Riwayat Pekerjaan',
                default               => 'Semua Tugas Saya',
            },
        ]);
    }

    /**
     * Dapatkan officer_id dari session, atau 404 jika tidak ditemukan.
     */
    private function officerIdAtau404(): int
    {
        $officerId = cc_officer_id();

        if ($officerId === 0) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $officerId;
    }

    /**
     * Ambil laporan yang ditugaskan ke petugas ini, atau 404.
     */
    private function tugasSayaAtau404(int $reportId, int $officerId): array
    {
        $report = (new ReportModel())->findForOfficer($reportId, $officerId);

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

    private function getString(string $key): string
    {
        $value = $this->request->getGet($key);
        return is_string($value) ? trim($value) : '';
    }
}
