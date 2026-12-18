<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filter akses: harus login, akunnya harus masih ada di database,
 * dan (opsional) harus berperan tertentu.
 * Pemakaian di route: 'filter' => 'auth'          (semua peran)
 *                     'filter' => 'auth:admin'    (hanya admin)
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $userId  = (int) $session->get('user_id');

        // Belum login
        if ($userId === 0) {
            return redirect()->to(site_url('login'))
                ->with('info', 'Silakan masuk terlebih dahulu.');
        }

        // Akun di session harus masih ada di database
        $user = (new UserModel())->select('id, nama, nim, email, role, is_active')->find($userId);

        if ($user === null) {
            $session->remove(['user_id', 'nama', 'nim', 'email', 'role']);
            $session->regenerate(true);

            return redirect()->to(site_url('login'))
                ->with('error', 'Sesi Anda sudah tidak berlaku. Silakan masuk kembali.');
        }

        // Akun yang dinonaktifkan admin tidak boleh mengakses apapun
        if (isset($user['is_active']) && (int) $user['is_active'] === 0) {
            $session->remove(['user_id', 'nama', 'nim', 'email', 'role']);
            $session->regenerate(true);

            return redirect()->to(site_url('login'))
                ->with('error', 'Akun Anda telah dinonaktifkan. Hubungi administrator.');
        }

        // Samakan data session dengan database (nama, email, dan terutama peran)
        $session->set([
            'nama'  => $user['nama'],
            'nim'   => $user['nim'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ]);

        // Peran tidak sesuai dengan halaman yang dibuka
        if (! empty($arguments) && ! in_array($user['role'], $arguments, true)) {
            $tujuan = match ($user['role']) {
                'admin'    => 'admin/dashboard',
                'petugas'  => 'petugas/dashboard',
                default    => 'mahasiswa/dashboard',
            };

            return redirect()->to(site_url($tujuan))
                ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Halaman yang butuh login tidak boleh disimpan di cache browser
        // (agar tombol Kembali setelah logout tidak menampilkan data lama).
        return $response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate');
    }
}