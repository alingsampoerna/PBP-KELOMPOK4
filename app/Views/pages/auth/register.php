<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<?php
$errors = session('errors') ?? [];
$old    = session('old') ?? [];
$error  = session()->getFlashdata('error');
?>

<section class="cc-auth-split" aria-label="Halaman daftar">
    <div class="cc-auth-split__inner">

        <!-- ======================================================
             SISI KIRI — Branding panel
             ====================================================== -->
        <div class="cc-auth-split__brand" aria-hidden="true">

            <div class="cc-auth-split__bg-circles">
                <span class="cc-auth-split__circle cc-auth-split__circle--1"></span>
                <span class="cc-auth-split__circle cc-auth-split__circle--2"></span>
                <span class="cc-auth-split__circle cc-auth-split__circle--3"></span>
            </div>

            <div class="cc-auth-split__brand-content">

                <a class="cc-auth-split__logo" href="<?= base_url('/') ?>" tabindex="-1">
                    <span class="cc-auth-split__logo-icon">
                        <i class="bi bi-building-fill"></i>
                    </span>
                    <span><?= esc(cc_app_name()) ?></span>
                </a>

                <h2 class="cc-auth-split__headline">
                    Bergabung dan mulai<br>laporkan fasilitas<br>
                    <span class="cc-auth-split__headline-accent">kampus yang rusak.</span>
                </h2>

                <ul class="cc-auth-split__features">
                    <li>
                        <span class="cc-auth-split__feat-icon">
                            <i class="bi bi-person-check-fill"></i>
                        </span>
                        <span>Daftar gratis dengan email kampus</span>
                    </li>
                    <li>
                        <span class="cc-auth-split__feat-icon">
                            <i class="bi bi-shield-lock-fill"></i>
                        </span>
                        <span>Data aman &amp; terenkripsi</span>
                    </li>
                    <li>
                        <span class="cc-auth-split__feat-icon">
                            <i class="bi bi-bell-fill"></i>
                        </span>
                        <span>Pantau laporan Anda kapan saja</span>
                    </li>
                </ul>

                <!-- Statistik dekoratif -->
                <div class="cc-auth-split__stats">
                    <div class="cc-auth-split__stat">
                        <p class="cc-auth-split__stat-value">3</p>
                        <p class="cc-auth-split__stat-label">Langkah daftar</p>
                    </div>
                    <div class="cc-auth-split__stat-divider"></div>
                    <div class="cc-auth-split__stat">
                        <p class="cc-auth-split__stat-value">100%</p>
                        <p class="cc-auth-split__stat-label">Gratis</p>
                    </div>
                    <div class="cc-auth-split__stat-divider"></div>
                    <div class="cc-auth-split__stat">
                        <p class="cc-auth-split__stat-value"><i class="bi bi-lock-fill" style="font-size:1.5rem;"></i></p>
                        <p class="cc-auth-split__stat-label">Aman</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- ======================================================
             SISI KANAN — Form daftar
             ====================================================== -->
        <div class="cc-auth-split__form-col">
            <div class="cc-auth-split__form-wrap">

                <!-- Logo mobile -->
                <a class="cc-auth-split__logo-mobile d-flex d-lg-none" href="<?= base_url('/') ?>">
                    <span class="cc-brand-icon" aria-hidden="true">
                        <i class="bi bi-building-fill"></i>
                    </span>
                    <span><?= esc(cc_app_name()) ?></span>
                </a>

                <div class="cc-auth-split__form-header">
                    <h1>Buat akun mahasiswa</h1>
                    <p class="text-muted-cc mb-0">
                        Sudah punya akun?
                        <a href="<?= site_url('login') ?>" class="fw-semibold">Masuk di sini</a>
                    </p>
                </div>

                <?= cc_error_summary($errors) ?>
                <?= $error ? cc_alert('error', $error) : '' ?>

                <form action="<?= site_url('register') ?>" method="post" novalidate>
                    <?= csrf_field() ?>

                    <p class="cc-caption mb-4">
                        Kolom bertanda <span aria-hidden="true">*</span><span class="visually-hidden">bintang</span> wajib diisi.
                    </p>

                    <?= cc_input([
                        'id'           => 'nama',
                        'name'         => 'nama',
                        'label'        => 'Nama lengkap',
                        'value'        => $old['nama'] ?? '',
                        'error'        => $errors['nama'] ?? null,
                        'autocomplete' => 'name',
                        'placeholder'  => 'Nama sesuai KTM',
                    ]) ?>

                    <?= cc_input([
                        'id'           => 'nim',
                        'name'         => 'nim',
                        'label'        => 'NIM',
                        'value'        => $old['nim'] ?? '',
                        'error'        => $errors['nim'] ?? null,
                        'hint'         => 'Hanya angka, 8 sampai 15 digit.',
                        'inputmode'    => 'numeric',
                        'autocomplete' => 'off',
                        'placeholder'  => 'Nomor Induk Mahasiswa',
                    ]) ?>

                    <?= cc_input([
                        'id'           => 'email',
                        'name'         => 'email',
                        'label'        => 'Email',
                        'type'         => 'email',
                        'value'        => $old['email'] ?? '',
                        'error'        => $errors['email'] ?? null,
                        'autocomplete' => 'email',
                        'inputmode'    => 'email',
                        'placeholder'  => 'nama@email.com',
                    ]) ?>

                    <!-- Password dalam 2 kolom di layar lebar -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <?= cc_input([
                                'id'           => 'password',
                                'name'         => 'password',
                                'label'        => 'Password',
                                'type'         => 'password',
                                'error'        => $errors['password'] ?? null,
                                'hint'         => 'Min. 8 karakter, huruf + angka.',
                                'autocomplete' => 'new-password',
                            ]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= cc_input([
                                'id'           => 'password_confirm',
                                'name'         => 'password_confirm',
                                'label'        => 'Konfirmasi password',
                                'type'         => 'password',
                                'error'        => $errors['password_confirm'] ?? null,
                                'autocomplete' => 'new-password',
                            ]) ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 mt-2">
                        <i class="bi bi-person-plus-fill" aria-hidden="true"></i>
                        Buat Akun
                    </button>
                </form>

                <div class="cc-auth-split__form-footer">
                    <p class="mb-0">
                        Sudah punya akun?
                        <a href="<?= site_url('login') ?>" class="fw-semibold">Masuk di sini</a>
                    </p>
                </div>

            </div>
        </div>

    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/auth.js') ?>"></script>
<?= $this->endSection() ?>
