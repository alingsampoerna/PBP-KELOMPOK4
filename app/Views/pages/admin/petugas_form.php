<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$errors = session('errors') ?? [];
$old    = session('old') ?? [];
$tambah = $mode === 'tambah';
$action = $tambah
    ? site_url('admin/petugas')
    : site_url('admin/petugas/' . (int) $item['id']);

// Nilai awal field akun
$emailValue = $old['email'] ?? ($item['email'] ?? '');
?>

<div class="cc-page">
    <div class="container-fluid px-3 px-lg-4">

        <a class="cc-back" href="<?= site_url('admin/petugas') ?>">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Kembali ke Kelola Petugas
        </a>

        <div class="cc-page__header">
            <div>
                <h1><?= $tambah ? 'Tambah Petugas' : 'Ubah Petugas' ?></h1>
                <p class="text-muted-cc mb-0">
                    <?= $tambah
                        ? 'Isi data petugas dan akun login yang akan dibuat.'
                        : 'Perbarui data petugas ' . esc($item['nama'] ?? '') . '.' ?>
                </p>
            </div>
        </div>

        <?= cc_error_summary($errors) ?>

        <form action="<?= $action ?>" method="post" novalidate>
            <?= csrf_field() ?>

            <!-- ── Bagian 1: Data Profil ─────────────────────── -->
            <div class="cc-form-card mb-4">
                <div class="cc-form-card__header">
                    <span class="cc-form-card__icon" aria-hidden="true">
                        <i class="bi bi-person-gear"></i>
                    </span>
                    <div>
                        <h2 class="h4 mb-0">Data Profil Petugas</h2>
                        <p class="cc-caption mb-0">Informasi identitas dan bidang pekerjaan.</p>
                    </div>
                </div>

                <p class="cc-caption mb-4">
                    Kolom bertanda <span aria-hidden="true">*</span><span class="visually-hidden">bintang</span> wajib diisi.
                </p>

                <?= cc_input([
                    'id'           => 'nama',
                    'name'         => 'nama',
                    'label'        => 'Nama petugas',
                    'value'        => $old['nama'] ?? ($item['nama'] ?? ''),
                    'error'        => $errors['nama'] ?? null,
                    'autocomplete' => 'off',
                    'placeholder'  => 'Nama lengkap petugas',
                    'required'     => true,
                ]) ?>

                <?= cc_input([
                    'id'           => 'bidang',
                    'name'         => 'bidang',
                    'label'        => 'Bidang keahlian',
                    'value'        => $old['bidang'] ?? ($item['bidang'] ?? ''),
                    'error'        => $errors['bidang'] ?? null,
                    'hint'         => 'Contoh: Listrik dan Elektronik, Jaringan dan IT.',
                    'autocomplete' => 'off',
                    'placeholder'  => 'Bidang keahlian petugas',
                    'required'     => true,
                ]) ?>

                <?= cc_input([
                    'id'           => 'kontak',
                    'name'         => 'kontak',
                    'label'        => 'Nomor kontak',
                    'type'         => 'tel',
                    'value'        => $old['kontak'] ?? ($item['kontak'] ?? ''),
                    'error'        => $errors['kontak'] ?? null,
                    'hint'         => 'Angka, spasi, tanda + atau −, contoh: 0812-3456-7890.',
                    'inputmode'    => 'tel',
                    'autocomplete' => 'off',
                    'placeholder'  => '0812-3456-7890',
                    'required'     => true,
                ]) ?>
            </div>

            <!-- ── Bagian 2: Akun Login ───────────────────────── -->
            <div class="cc-form-card mb-4">
                <div class="cc-form-card__header">
                    <span class="cc-form-card__icon" aria-hidden="true">
                        <i class="bi bi-shield-lock"></i>
                    </span>
                    <div>
                        <h2 class="h4 mb-0">Akun Login</h2>
                        <p class="cc-caption mb-0">
                            <?= $tambah
                                ? 'Petugas akan login menggunakan email dan password ini.'
                                : 'Kosongkan kolom password jika tidak ingin menggantinya.' ?>
                        </p>
                    </div>
                </div>

                <?= cc_input([
                    'id'           => 'email',
                    'name'         => 'email',
                    'label'        => 'Email',
                    'type'         => 'email',
                    'value'        => $emailValue,
                    'error'        => $errors['email'] ?? null,
                    'hint'         => 'Digunakan untuk login. Harus unik di seluruh sistem.',
                    'autocomplete' => 'off',
                    'placeholder'  => 'email@kampus.ac.id',
                    'required'     => true,
                ]) ?>

                <?= cc_input([
                    'id'           => 'password',
                    'name'         => 'password',
                    'label'        => $tambah ? 'Password' : 'Password Baru',
                    'type'         => 'password',
                    'value'        => '',
                    'error'        => $errors['password'] ?? null,
                    'hint'         => $tambah
                        ? 'Minimal 8 karakter, harus mengandung huruf dan angka.'
                        : 'Isi hanya jika ingin mengganti password. Minimal 8 karakter, huruf dan angka.',
                    'autocomplete' => 'new-password',
                    'required'     => $tambah,
                ]) ?>

                <?= cc_input([
                    'id'           => 'password_confirm',
                    'name'         => 'password_confirm',
                    'label'        => $tambah ? 'Konfirmasi Password' : 'Konfirmasi Password Baru',
                    'type'         => 'password',
                    'value'        => '',
                    'error'        => $errors['password_confirm'] ?? null,
                    'hint'         => 'Ketik ulang password untuk konfirmasi.',
                    'autocomplete' => 'new-password',
                    'required'     => $tambah,
                ]) ?>
            </div>

            <!-- ── Tombol Aksi ─────────────────────────────────── -->
            <div class="cc-form-actions">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-check-lg" aria-hidden="true"></i>
                    <?= $tambah ? 'Tambah Petugas' : 'Simpan Perubahan' ?>
                </button>
                <a class="btn btn-outline-primary btn-lg"
                   href="<?= site_url('admin/petugas') ?>">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/admin-crud.js') ?>"></script>
<?= $this->endSection() ?>
