<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<?php
$errors  = session('errors') ?? [];
$old     = session('old') ?? [];
$success = session()->getFlashdata('success');
$info    = session()->getFlashdata('info');
$error   = session()->getFlashdata('error');
?>

<section class="cc-auth-split" aria-label="Halaman masuk">
    <div class="cc-auth-split__inner">

        <!-- ======================================================
             SISI KIRI — Branding panel
             ====================================================== -->
        <div class="cc-auth-split__brand" aria-hidden="true">

            <!-- Dekorasi latar -->
            <div class="cc-auth-split__bg-circles">
                <span class="cc-auth-split__circle cc-auth-split__circle--1"></span>
                <span class="cc-auth-split__circle cc-auth-split__circle--2"></span>
                <span class="cc-auth-split__circle cc-auth-split__circle--3"></span>
            </div>

            <div class="cc-auth-split__brand-content">

                <!-- Logo -->
                <a class="cc-auth-split__logo" href="<?= base_url('/') ?>" tabindex="-1">
                    <span class="cc-auth-split__logo-icon">
                        <i class="bi bi-building-fill"></i>
                    </span>
                    <span><?= esc(cc_app_name()) ?></span>
                </a>

                <!-- Headline -->
                <h2 class="cc-auth-split__headline">
                    Laporkan kerusakan<br>fasilitas kampus dengan<br>
                    <span class="cc-auth-split__headline-accent">mudah &amp; transparan.</span>
                </h2>

                <!-- Feature list -->
                <ul class="cc-auth-split__features">
                    <li>
                        <span class="cc-auth-split__feat-icon">
                            <i class="bi bi-camera-fill"></i>
                        </span>
                        <span>Lapor beserta foto bukti kerusakan</span>
                    </li>
                    <li>
                        <span class="cc-auth-split__feat-icon">
                            <i class="bi bi-clock-history"></i>
                        </span>
                        <span>Pantau status laporan secara real-time</span>
                    </li>
                    <li>
                        <span class="cc-auth-split__feat-icon">
                            <i class="bi bi-patch-check-fill"></i>
                        </span>
                        <span>Riwayat lengkap setiap perubahan status</span>
                    </li>
                </ul>

                <!-- Mock card dekoratif -->
                <div class="cc-auth-split__mock">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="font-size:.75rem;color:rgba(255,255,255,.5);">CC-0021</span>
                        <span class="cc-badge cc-badge--done" style="font-size:.6875rem;">
                            <i class="bi bi-check-circle-fill"></i> Selesai
                        </span>
                    </div>
                    <p style="font-size:.875rem;font-weight:600;color:#fff;margin:0 0 .25rem;">
                        Lampu koridor padam — Gedung B
                    </p>
                    <p style="font-size:.75rem;color:rgba(255,255,255,.55);margin:0;">
                        Diselesaikan dalam 6 jam
                    </p>
                </div>

            </div>
        </div>

        <!-- ======================================================
             SISI KANAN — Form masuk
             ====================================================== -->
        <div class="cc-auth-split__form-col">
            <div class="cc-auth-split__form-wrap">

                <!-- Logo mobile (hanya tampil di layar kecil) -->
                <a class="cc-auth-split__logo-mobile d-flex d-lg-none" href="<?= base_url('/') ?>">
                    <span class="cc-brand-icon" aria-hidden="true">
                        <i class="bi bi-building-fill"></i>
                    </span>
                    <span><?= esc(cc_app_name()) ?></span>
                </a>

                <div class="cc-auth-split__form-header">
                    <h1>Masuk ke akun</h1>
                    <p class="text-muted-cc mb-0">
                        Belum punya akun?
                        <a href="<?= site_url('register') ?>" class="fw-semibold">Daftar gratis</a>
                    </p>
                </div>

                <?= $success ? cc_alert('success', $success) : '' ?>
                <?= $info    ? cc_alert('info',    $info)    : '' ?>
                <?= $error   ? cc_alert('error',   $error)   : '' ?>
                <?= cc_error_summary($errors) ?>

                <form action="<?= site_url('login') ?>" method="post" novalidate>
                    <?= csrf_field() ?>

                    <p class="cc-caption mb-4">
                        Kolom bertanda <span aria-hidden="true">*</span><span class="visually-hidden">bintang</span> wajib diisi.
                    </p>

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

                    <?= cc_input([
                        'id'           => 'password',
                        'name'         => 'password',
                        'label'        => 'Password',
                        'type'         => 'password',
                        'error'        => $errors['password'] ?? null,
                        'autocomplete' => 'current-password',
                    ]) ?>

                    <button type="submit" class="btn btn-primary btn-lg w-100 mt-2">
                        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                        Masuk
                    </button>
                </form>

                <div class="cc-auth-split__form-footer">
                    <p class="mb-0">
                        Belum punya akun?
                        <a href="<?= site_url('register') ?>" class="fw-semibold">Daftar sekarang</a>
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
