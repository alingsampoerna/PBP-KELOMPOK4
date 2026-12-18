<?= $this->extend('layouts/student') ?>

<?= $this->section('content') ?>
<?php
$formError  = session('form_error');
$errors     = session('errors') ?? [];
$old        = session('old') ?? [];
$success    = session()->getFlashdata('success');

$errProfil  = $formError === 'profil'   ? $errors : [];
$errPass    = $formError === 'password' ? $errors : [];

$nilaiNama  = $formError === 'profil' ? ($old['nama']  ?? '') : $profil['nama'];
$nilaiEmail = $formError === 'profil' ? ($old['email'] ?? '') : $profil['email'];

$inisial    = cc_user_initials($profil['nama']);
?>

<div class="cc-page">
    <div class="container">

        <!-- ── Header ──────────────────────────────────────── -->
        <div class="cc-page__header">
            <div class="d-flex align-items-center gap-4">
                <!-- Avatar besar -->
                <div class="cc-profil-avatar" aria-hidden="true">
                    <?= esc($inisial) ?>
                </div>
                <div>
                    <h1 class="mb-1"><?= esc($profil['nama']) ?></h1>
                    <p class="text-muted-cc mb-0">
                        <i class="bi bi-person-badge" aria-hidden="true"></i>
                        NIM <?= esc($profil['nim']) ?>
                        &nbsp;·&nbsp;
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <?= esc($profil['email']) ?>
                    </p>
                </div>
            </div>
        </div>

        <?= $success ? cc_alert('success', $success) : '' ?>

        <div class="row g-5">

            <!-- ── Kolom kiri: data profil ─────────────────── -->
            <div class="col-lg-6">
                <section class="cc-form-card h-100" aria-labelledby="judul-data-profil">
                    <div class="cc-form-card__header">
                        <span class="cc-form-card__icon" aria-hidden="true">
                            <i class="bi bi-person-fill"></i>
                        </span>
                        <div>
                            <h2 id="judul-data-profil" class="h4 mb-0">Data Profil</h2>
                            <p class="cc-caption mb-0">Perbarui nama dan email akun Anda.</p>
                        </div>
                    </div>

                    <?= cc_error_summary($errProfil) ?>

                    <form action="<?= site_url('mahasiswa/profil') ?>" method="post" novalidate>
                        <?= csrf_field() ?>

                        <p class="cc-caption mb-4">
                            Kolom bertanda <span aria-hidden="true">*</span><span class="visually-hidden">bintang</span> wajib diisi.
                        </p>

                        <?= cc_input([
                            'id'           => 'nama',
                            'name'         => 'nama',
                            'label'        => 'Nama lengkap',
                            'value'        => $nilaiNama,
                            'error'        => $errProfil['nama'] ?? null,
                            'autocomplete' => 'name',
                        ]) ?>

                        <div class="mb-3">
                            <label for="nim" class="form-label cc-label">NIM</label>
                            <div class="cc-input-readonly-wrap">
                                <i class="bi bi-lock-fill cc-input-readonly-icon" aria-hidden="true"></i>
                                <input class="form-control cc-input-readonly-pad" type="text"
                                       id="nim" name="nim_tampil"
                                       value="<?= esc($profil['nim'], 'attr') ?>"
                                       readonly aria-describedby="nim-hint">
                            </div>
                            <p id="nim-hint" class="cc-hint">
                                NIM tidak dapat diubah. Hubungi admin jika ada kesalahan.
                            </p>
                        </div>

                        <?= cc_input([
                            'id'           => 'email',
                            'name'         => 'email',
                            'label'        => 'Email',
                            'type'         => 'email',
                            'value'        => $nilaiEmail,
                            'error'        => $errProfil['email'] ?? null,
                            'autocomplete' => 'email',
                            'inputmode'    => 'email',
                        ]) ?>

                        <div class="cc-form-actions">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-lg" aria-hidden="true"></i>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </section>
            </div>

            <!-- ── Kolom kanan: ubah password ──────────────── -->
            <div class="col-lg-6">
                <section class="cc-form-card h-100" aria-labelledby="judul-password">
                    <div class="cc-form-card__header">
                        <span class="cc-form-card__icon cc-form-card__icon--warning" aria-hidden="true">
                            <i class="bi bi-shield-lock-fill"></i>
                        </span>
                        <div>
                            <h2 id="judul-password" class="h4 mb-0">Keamanan</h2>
                            <p class="cc-caption mb-0">Ubah password akun Anda secara berkala.</p>
                        </div>
                    </div>

                    <?= cc_error_summary($errPass) ?>

                    <form action="<?= site_url('mahasiswa/profil/password') ?>" method="post" novalidate>
                        <?= csrf_field() ?>

                        <?= cc_input([
                            'id'           => 'password_lama',
                            'name'         => 'password_lama',
                            'label'        => 'Password lama',
                            'type'         => 'password',
                            'error'        => $errPass['password_lama'] ?? null,
                            'autocomplete' => 'current-password',
                        ]) ?>

                        <?= cc_input([
                            'id'           => 'password_baru',
                            'name'         => 'password_baru',
                            'label'        => 'Password baru',
                            'type'         => 'password',
                            'error'        => $errPass['password_baru'] ?? null,
                            'hint'         => 'Minimal 8 karakter, kombinasi huruf dan angka.',
                            'autocomplete' => 'new-password',
                        ]) ?>

                        <?= cc_input([
                            'id'           => 'password_konfirmasi',
                            'name'         => 'password_konfirmasi',
                            'label'        => 'Konfirmasi password baru',
                            'type'         => 'password',
                            'error'        => $errPass['password_konfirmasi'] ?? null,
                            'autocomplete' => 'new-password',
                        ]) ?>

                        <div class="cc-form-actions">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-shield-lock" aria-hidden="true"></i>
                                Ubah Password
                            </button>
                        </div>
                    </form>
                </section>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/auth.js') ?>"></script>
<?= $this->endSection() ?>
