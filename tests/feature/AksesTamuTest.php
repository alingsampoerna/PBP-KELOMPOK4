<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class AksesTamuTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testBerandaDapatDibuka(): void
    {
        $result = $this->get('/');

        $result->assertOK();
        $result->assertSee('pantau sampai selesai');
    }

    public function testHalamanLoginDanRegisterDapatDibuka(): void
    {
        $this->get('login')->assertOK();
        $this->get('register')->assertOK();
    }

    public function testAreaMahasiswaMengalihkanTamuKeLogin(): void
    {
        foreach (['mahasiswa/dashboard', 'mahasiswa/laporan', 'mahasiswa/laporan/baru', 'mahasiswa/profil'] as $path) {
            $this->get($path)->assertRedirectTo(site_url('login'));
        }
    }

    public function testAreaAdminMengalihkanTamuKeLogin(): void
    {
        foreach (['admin/dashboard', 'admin/laporan', 'admin/kategori', 'admin/petugas', 'admin/statistik', 'admin/pengaturan'] as $path) {
            $this->get($path)->assertRedirectTo(site_url('login'));
        }
    }
}