<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Home::index');

// ID numerik wajar (maksimal 9 digit). ID yang lebih panjang tidak cocok dengan route mana pun (404).
$routes->addPlaceholder('id', '[0-9]{1,9}');

// Hanya untuk tamu: pengguna yang sudah login diarahkan ke dashboard-nya
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::attemptLogin');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::attemptRegister');
});

// Logout (harus sedang login)
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);

// Area mahasiswa
$routes->group('mahasiswa', ['namespace' => 'App\Controllers\Mahasiswa', 'filter' => 'auth:mahasiswa'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    // Laporan
    $routes->get('laporan', 'Laporan::index');
    $routes->get('laporan/baru', 'Laporan::create');
    $routes->post('laporan', 'Laporan::store');
    $routes->get('laporan/(:id)', 'Laporan::show/$1');
    $routes->get('laporan/(:id)/foto', 'Laporan::foto/$1');

    // Profil
    $routes->get('profil', 'Profil::index');
    $routes->post('profil', 'Profil::update');
    $routes->post('profil/password', 'Profil::updatePassword');
});

// Area petugas
$routes->group('petugas', ['namespace' => 'App\Controllers\Petugas', 'filter' => 'auth:petugas'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    // Tugas
    $routes->get('tugas', 'Tugas::index');
    $routes->get('tugas/diproses', 'Tugas::diproses');
    $routes->get('tugas/menunggu-verifikasi', 'Tugas::menungguVerifikasi');
    $routes->get('tugas/(:id)', 'Tugas::show/$1');
    $routes->post('tugas/(:id)/ajukan', 'Tugas::ajukanSelesai/$1');
    $routes->get('tugas/(:id)/foto-bukti', 'Tugas::fotoBukti/$1');

    // Riwayat
    $routes->get('riwayat', 'Tugas::riwayat');

    // Profil
    $routes->get('profil', 'Profil::index');
    $routes->post('profil', 'Profil::update');
    $routes->post('profil/password', 'Profil::updatePassword');
});

// Area admin
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth:admin'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->post('pengaturan/password', 'Pengaturan::updatePassword');

    // Laporan
    $routes->get('laporan', 'Laporan::index');
    $routes->get('laporan/(:id)', 'Laporan::show/$1');
    $routes->post('laporan/(:id)/status', 'Laporan::updateStatus/$1');
    $routes->get('laporan/(:id)/foto', 'Laporan::foto/$1');
    $routes->get('laporan/(:id)/foto-bukti', 'Laporan::fotoBukti/$1');

    // Kategori
    $routes->get('kategori', 'Kategori::index');
    $routes->get('kategori/baru', 'Kategori::create');
    $routes->post('kategori', 'Kategori::store');
    $routes->get('kategori/(:id)/ubah', 'Kategori::edit/$1');
    $routes->post('kategori/(:id)', 'Kategori::update/$1');
    $routes->post('kategori/(:id)/hapus', 'Kategori::delete/$1');

    // Petugas
    $routes->get('petugas', 'Petugas::index');
    $routes->get('petugas/baru', 'Petugas::create');
    $routes->post('petugas', 'Petugas::store');
    $routes->get('petugas/(:id)/ubah', 'Petugas::edit/$1');
    $routes->post('petugas/(:id)', 'Petugas::update/$1');
    $routes->post('petugas/(:id)/hapus', 'Petugas::delete/$1');
    $routes->post('petugas/(:id)/toggle-aktif', 'Petugas::toggleAktif/$1');

    // Statistik
    $routes->get('statistik', 'Statistik::index');

    // Pengaturan
    $routes->get('pengaturan', 'Pengaturan::index');
    $routes->post('pengaturan', 'Pengaturan::updateAplikasi');
    $routes->post('pengaturan/profil', 'Pengaturan::updateProfil');
});