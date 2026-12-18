<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OfficerModel;
use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;

class Petugas extends BaseController
{
    // ------------------------------------------------------------
    // DAFTAR PETUGAS
    // ------------------------------------------------------------

    public function index(): string
    {
        return view('pages/admin/petugas_index', [
            'title'     => 'Kelola Petugas - CampusCare Admin',
            'activeNav' => 'petugas',
            'items'     => (new OfficerModel())->denganStatistik(),
        ]);
    }

    // ------------------------------------------------------------
    // TAMBAH PETUGAS + BUAT AKUN
    // ------------------------------------------------------------

    public function create(): string
    {
        return view('pages/admin/petugas_form', [
            'title'     => 'Tambah Petugas - CampusCare Admin',
            'activeNav' => 'petugas',
            'mode'      => 'tambah',
            'item'      => null,
        ]);
    }

    public function store()
    {
        $kembali = site_url('admin/petugas/baru');

        if (! $this->validate($this->aturanTambah())) {
            return $this->kembaliDenganError($kembali, $this->validator->getErrors());
        }

        $officerModel = new OfficerModel();
        $userModel    = new UserModel();
        $nama         = $this->bersihkan((string) $this->request->getPost('nama'));
        $email        = strtolower(trim((string) $this->request->getPost('email')));

        if ($officerModel->namaSudahAda($nama)) {
            return $this->kembaliDenganError($kembali, ['nama' => 'Petugas dengan nama tersebut sudah ada.']);
        }

        if ($userModel->emailSudahAda($email)) {
            return $this->kembaliDenganError($kembali, ['email' => 'Email ini sudah dipakai akun lain.']);
        }

        // Buat akun + profil dalam satu transaksi
        $db = \Config\Database::connect();
        $db->transException(true)->transStart();

        $userId = $userModel->insert([
            'nama'      => $nama,
            'nim'       => null,
            'email'     => $email,
            'password'  => (string) $this->request->getPost('password'),  // di-hash UserModel
            'role'      => 'petugas',
            'is_active' => 1,
        ]);

        $officerModel->insert([
            'user_id' => $userId,
            'nama'    => $nama,
            'bidang'  => $this->bersihkan((string) $this->request->getPost('bidang')),
            'kontak'  => trim((string) $this->request->getPost('kontak')),
        ]);

        $db->transComplete();

        return redirect()->to(site_url('admin/petugas'))
            ->with('success', 'Petugas "' . $nama . '" berhasil ditambahkan beserta akun loginnya.');
    }

    // ------------------------------------------------------------
    // UBAH DATA PETUGAS
    // ------------------------------------------------------------

    public function edit(int $id): string
    {
        $petugas = (new OfficerModel())->denganAkun($id);

        if ($petugas === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('pages/admin/petugas_form', [
            'title'     => 'Ubah Petugas - CampusCare Admin',
            'activeNav' => 'petugas',
            'mode'      => 'ubah',
            'item'      => $petugas,
        ]);
    }

    public function update(int $id)
    {
        $officerModel = new OfficerModel();
        $petugas      = $officerModel->denganAkun($id);

        if ($petugas === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $kembali = site_url('admin/petugas/' . $id . '/ubah');

        if (! $this->validate($this->aturanUbah($id, $petugas))) {
            return $this->kembaliDenganError($kembali, $this->validator->getErrors());
        }

        $nama  = $this->bersihkan((string) $this->request->getPost('nama'));
        $email = strtolower(trim((string) $this->request->getPost('email')));

        if ($officerModel->namaSudahAda($nama, $id)) {
            return $this->kembaliDenganError($kembali, ['nama' => 'Petugas dengan nama tersebut sudah ada.']);
        }

        $userId = $petugas['user_id'] !== null ? (int) $petugas['user_id'] : null;
        $userModel = new UserModel();

        if ($userId !== null && $userModel->emailSudahAda($email, $userId)) {
            return $this->kembaliDenganError($kembali, ['email' => 'Email ini sudah dipakai akun lain.']);
        }

        $db = \Config\Database::connect();
        $db->transException(true)->transStart();

        // Perbarui profil petugas
        $officerModel->update($id, [
            'nama'   => $nama,
            'bidang' => $this->bersihkan((string) $this->request->getPost('bidang')),
            'kontak' => trim((string) $this->request->getPost('kontak')),
        ]);

        // Perbarui akun jika sudah ada
        if ($userId !== null) {
            $dataAkun = ['nama' => $nama, 'email' => $email];

            // Ganti password hanya jika diisi
            $passwordBaru = trim((string) $this->request->getPost('password'));
            if ($passwordBaru !== '') {
                $dataAkun['password'] = $passwordBaru;  // di-hash UserModel
            }

            $userModel->update($userId, $dataAkun);
        }

        $db->transComplete();

        return redirect()->to(site_url('admin/petugas'))
            ->with('success', 'Data petugas "' . $nama . '" berhasil diubah.');
    }

    // ------------------------------------------------------------
    // AKTIFKAN / NONAKTIFKAN AKUN
    // ------------------------------------------------------------

    public function toggleAktif(int $id)
    {
        $officerModel = new OfficerModel();
        $petugas      = $officerModel->denganAkun($id);

        if ($petugas === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($petugas['user_id'] === null) {
            return redirect()->to(site_url('admin/petugas'))
                ->with('error', 'Petugas "' . $petugas['nama'] . '" belum memiliki akun login.');
        }

        $aktifSekarang = (int) $petugas['is_active'];
        $aktifBaru     = $aktifSekarang === 1 ? false : true;
        $labelAksi     = $aktifBaru ? 'diaktifkan' : 'dinonaktifkan';

        (new UserModel())->setAktif((int) $petugas['user_id'], $aktifBaru);

        return redirect()->to(site_url('admin/petugas'))
            ->with('success', 'Akun petugas "' . $petugas['nama'] . '" berhasil ' . $labelAksi . '.');
    }

    // ------------------------------------------------------------
    // HAPUS PETUGAS
    // ------------------------------------------------------------

    public function delete(int $id)
    {
        $officerModel = new OfficerModel();
        $petugas      = $officerModel->find($id);

        if ($petugas === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $tujuan = site_url('admin/petugas');
        $total  = $officerModel->jumlahPenugasan($id);

        if ($total > 0) {
            return redirect()->to($tujuan)
                ->with('error', 'Petugas "' . $petugas['nama'] . '" tidak dapat dihapus karena pernah ditugaskan pada ' . $total . ' laporan.');
        }

        try {
            // Hapus akun user jika ada (FK officers.user_id ON DELETE SET NULL sudah dihandle migration)
            if (! empty($petugas['user_id'])) {
                (new UserModel())->delete((int) $petugas['user_id']);
            }

            $officerModel->delete($id);
        } catch (DatabaseException $e) {
            log_message('error', 'Gagal menghapus petugas: ' . $e->getMessage());

            return redirect()->to($tujuan)
                ->with('error', 'Petugas "' . $petugas['nama'] . '" tidak dapat dihapus karena sedang dipakai.');
        }

        return redirect()->to($tujuan)
            ->with('success', 'Petugas "' . $petugas['nama'] . '" beserta akunnya berhasil dihapus.');
    }

    // ------------------------------------------------------------
    // BANTUAN
    // ------------------------------------------------------------

    /**
     * Aturan validasi saat TAMBAH — email & password wajib diisi.
     */
    private function aturanTambah(): array
    {
        return array_merge($this->aturanDasar(), [
            'email' => [
                'label'  => 'Email',
                'rules'  => ['required', 'valid_email', 'max_length[100]'],
                'errors' => [
                    'required'    => 'Email wajib diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'max_length'  => 'Email maksimal 100 karakter.',
                ],
            ],
            'password' => [
                'label'  => 'Password',
                'rules'  => ['required', 'min_length[8]', 'max_length[72]', 'regex_match[/^(?=.*[A-Za-z])(?=.*[0-9]).+$/]'],
                'errors' => [
                    'required'    => 'Password wajib diisi.',
                    'min_length'  => 'Password minimal 8 karakter.',
                    'max_length'  => 'Password maksimal 72 karakter.',
                    'regex_match' => 'Password harus mengandung huruf dan angka.',
                ],
            ],
            'password_confirm' => [
                'label'  => 'Konfirmasi password',
                'rules'  => ['required', 'matches[password]'],
                'errors' => [
                    'required' => 'Konfirmasi password wajib diisi.',
                    'matches'  => 'Konfirmasi password tidak sama.',
                ],
            ],
        ]);
    }

    /**
     * Aturan validasi saat UBAH — email wajib, password opsional.
     */
    private function aturanUbah(int $officerId, array $petugas): array
    {
        $aturan = array_merge($this->aturanDasar(), [
            'email' => [
                'label'  => 'Email',
                'rules'  => ['required', 'valid_email', 'max_length[100]'],
                'errors' => [
                    'required'    => 'Email wajib diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'max_length'  => 'Email maksimal 100 karakter.',
                ],
            ],
        ]);

        // Password hanya divalidasi jika diisi
        $aturan['password'] = [
            'label'  => 'Password baru',
            'rules'  => ['permit_empty', 'min_length[8]', 'max_length[72]', 'regex_match[/^(?=.*[A-Za-z])(?=.*[0-9]).+$/]'],
            'errors' => [
                'min_length'  => 'Password minimal 8 karakter.',
                'max_length'  => 'Password maksimal 72 karakter.',
                'regex_match' => 'Password harus mengandung huruf dan angka.',
            ],
        ];

        $aturan['password_confirm'] = [
            'label'  => 'Konfirmasi password baru',
            'rules'  => ['permit_empty', 'matches[password]'],
            'errors' => [
                'matches' => 'Konfirmasi password tidak sama.',
            ],
        ];

        return $aturan;
    }

    /**
     * Aturan validasi data profil petugas (sama untuk tambah & ubah).
     */
    private function aturanDasar(): array
    {
        return [
            'nama' => [
                'label'  => 'Nama petugas',
                'rules'  => ['required', 'min_length[3]', 'max_length[100]', 'regex_match[/^[\p{L}\s.\'-]+$/u]'],
                'errors' => [
                    'required'    => 'Nama petugas wajib diisi.',
                    'min_length'  => 'Nama minimal 3 karakter.',
                    'max_length'  => 'Nama maksimal 100 karakter.',
                    'regex_match' => 'Nama hanya boleh berisi huruf, spasi, titik, apostrof, dan tanda hubung.',
                ],
            ],
            'bidang' => [
                'label'  => 'Bidang',
                'rules'  => ['required', 'min_length[3]', 'max_length[60]', 'regex_match[/^[\p{L}\p{N}\s&\-\/.()]+$/u]'],
                'errors' => [
                    'required'    => 'Bidang wajib diisi.',
                    'min_length'  => 'Bidang minimal 3 karakter.',
                    'max_length'  => 'Bidang maksimal 60 karakter.',
                    'regex_match' => 'Bidang hanya boleh berisi huruf, angka, spasi, dan tanda & - / . ( ).',
                ],
            ],
            'kontak' => [
                'label'  => 'Nomor kontak',
                'rules'  => ['required', 'regex_match[/^[0-9+\-\s]{8,20}$/]'],
                'errors' => [
                    'required'    => 'Nomor kontak wajib diisi.',
                    'regex_match' => 'Nomor kontak harus 8–20 karakter berisi angka, spasi, tanda + atau -.',
                ],
            ],
        ];
    }

    private function kembaliDenganError(string $url, array $errors)
    {
        return redirect()->to($url)
            ->with('errors', $errors)
            ->with('old', $this->request->getPost(['nama', 'bidang', 'kontak', 'email']));
    }

    private function bersihkan(string $nilai): string
    {
        return (string) preg_replace('/\s+/u', ' ', trim($nilai));
    }
}
