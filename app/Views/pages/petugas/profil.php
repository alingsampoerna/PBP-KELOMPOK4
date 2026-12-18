<?= $this->extend('layouts/officer') ?>

<?= $this->section('content') ?>
<?php
$errors    = session('errors') ?? [];
$old       = session('old') ?? [];
$success   = session()->getFlashdata('success');
$error     = session()->getFlashdata('error');
$formError = session()->getFlashdata('form_error');
?>

<div class="cc-page">
    <div class="container-fluid px-3 px-lg-4">

        <div class="cc-page__header">
            <div>
                <h1>Profil Saya</h1>
                <p class="text-muted-cc mb-0">Kelola informasi akun dan ganti password.</p>
            </div>
        </div>

        <?= $success ? cc_alert('success', $success) : '' ?>
        <?= $error   ? cc_alert('error',   $error)   : '' ?>

        <div class="row g-4">

            <!-- ── Profil dasar ──────────────────────────────── -->
            <div class="col-lg-6">
                <div class="cc-form-card">
                    <div class="cc-form-card__header">
                        <span class="cc-form-card__icon" aria-hidden="true">
                            <i class="bi bi-person-circle"></i>
                        </span>
                        <div>
                            <h2 class="h4 mb-0">Informasi Akun</h2>
                            <p class="cc-caption mb-0">Nama dan email untuk login.</p>
                        </div>
                    </div>

                    <!-- Info bidang & kontak (read-only) -->
                    <div class="mb-4 p-3 rounded" style="background:var(--cc-surface-alt,#f8f9fa);">
                        <p class="cc-caption fw-semibold mb-2" style="color:var(--cc-text-muted);">
                            Data Petugas (dikelola Admin)
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <span class="cc-caption">
                                <i class="bi bi-tools" aria-hidden="true"></i>
                                <?= esc($profil['bidang']) ?>
                            </span>
                            <span class="cc-caption">
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                                <?= esc($profil['kontak']) ?>
                            </span>
                        </div>
                    </div>

                    <?= $formError === 'profil' ? cc_error_summary($errors) : '' ?>

                    <form action="<?= site_url('petugas/profil') ?>" method="post" novalidate>
                        <?= csrf_field() ?>

                        <?= cc_input([
                            'id'    => 'nama',
                            'name'  => 'nama',
                            'label' => 'Nama lengkap',
                            'value' => $old['nama'] ?? $profil['nama'],
                            'error' => $errors['nama'] ?? null,
                            'required' => true,
                        ]) ?>

                        <?= cc_input([
                            'id'    => 'email',
                            'name'  => 'email',
                            'type'  => 'email',
                            'label' => 'Email',
                            'value' => $old['email'] ?? $profil['email'],
                            'error' => $errors['email'] ?? null,
                            'hint'  => 'Email ini digunakan untuk login.',
                            'required' => true,
                        ]) ?>

                        <div class="cc-form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg" aria-hidden="true"></i>
                                Simpan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ── Ubah password ─────────────────────────────── -->
            <div class="col-lg-6">
                <div class="cc-form-card">
                    <div class="cc-form-card__header">
                        <span class="cc-form-card__icon" aria-hidden="true">
                            <i class="bi bi-shield-lock"></i>
                        </span>
                        <div>
                            <h2 class="h4 mb-0">Ubah Password</h2>
                            <p class="cc-caption mb-0">Gunakan password yang kuat.</p>
                        </div>
                    </div>

                    <?= $formError === 'password' ? cc_error_summary($errors) : '' ?>

                    <form action="<?= site_url('petugas/profil/password') ?>" method="post" novalidate>
                        <?= csrf_field() ?>

                        <?= cc_input([
                            'id'           => 'password_lama',
                            'name'         => 'password_lama',
                            'label'        => 'Password lama',
                            'type'         => 'password',
                            'value'        => '',
                            'error'        => $errors['password_lama'] ?? null,
                            'autocomplete' => 'current-password',
                            'required'     => true,
                        ]) ?>

                        <?= cc_input([
                            'id'           => 'password_baru',
                            'name'         => 'password_baru',
                            'label'        => 'Password baru',
                            'type'         => 'password',
                            'value'        => '',
                            'error'        => $errors['password_baru'] ?? null,
                            'hint'         => 'Minimal 8 karakter, harus mengandung huruf dan angka.',
                            'autocomplete' => 'new-password',
                            'required'     => true,
                        ]) ?>

                        <?= cc_input([
                            'id'           => 'password_konfirmasi',
                            'name'         => 'password_konfirmasi',
                            'label'        => 'Konfirmasi password baru',
                            'type'         => 'password',
                            'value'        => '',
                            'error'        => $errors['password_konfirmasi'] ?? null,
                            'autocomplete' => 'new-password',
                            'required'     => true,
                        ]) ?>

                        <div class="cc-form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-shield-check" aria-hidden="true"></i>
                                Ubah Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
