<?= $this->extend('layouts/student') ?>

<?= $this->section('content') ?>
<?php
$errors     = session('errors') ?? [];
$old        = session('old') ?? [];
$fotoReset  = (bool) session('foto_reset');
$flashError = session()->getFlashdata('error');
?>

<div class="cc-page">
    <div class="container">

        <!-- ── Header ──────────────────────────────────────── -->
        <div class="cc-page__header">
            <div>
                <h1>Buat Laporan Kerusakan</h1>
                <p class="text-muted-cc mb-0">
                    Ceritakan fasilitas yang rusak agar dapat segera ditindaklanjuti.
                </p>
            </div>
        </div>

        <div class="cc-form-card">

            <!-- Progress langkah (dekoratif) -->
            <div class="cc-form-steps mb-5" aria-hidden="true">
                <div class="cc-form-step cc-form-step--active">
                    <span class="cc-form-step__dot">1</span>
                    <span class="cc-form-step__label">Info Laporan</span>
                </div>
                <div class="cc-form-step__line"></div>
                <div class="cc-form-step">
                    <span class="cc-form-step__dot">2</span>
                    <span class="cc-form-step__label">Foto &amp; Detail</span>
                </div>
                <div class="cc-form-step__line"></div>
                <div class="cc-form-step">
                    <span class="cc-form-step__dot">3</span>
                    <span class="cc-form-step__label">Kirim</span>
                </div>
            </div>

            <?= $flashError ? cc_alert('error', $flashError) : '' ?>
            <?= cc_error_summary($errors) ?>

            <form id="form-laporan"
                  action="<?= site_url('mahasiswa/laporan') ?>" method="post"
                  enctype="multipart/form-data" novalidate>
                <?= csrf_field() ?>

                <p class="cc-caption mb-4">
                    Kolom bertanda <span aria-hidden="true">*</span><span class="visually-hidden">bintang</span> wajib diisi.
                </p>

                <!-- ── Seksi 1: Identifikasi laporan ── -->
                <div class="cc-form-section">
                    <h2 class="cc-form-section__title">
                        <span class="cc-form-section__num" aria-hidden="true">1</span>
                        Identifikasi Kerusakan
                    </h2>

                    <?= cc_input([
                        'id'          => 'judul',
                        'name'        => 'judul',
                        'label'       => 'Judul laporan',
                        'value'       => $old['judul'] ?? '',
                        'error'       => $errors['judul'] ?? null,
                        'hint'        => 'Ringkas dan jelas, contoh: AC tidak dingin di ruang 204.',
                        'placeholder' => 'Contoh: Lampu mati di koridor Gedung B',
                    ]) ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <?= cc_select([
                                'id'          => 'kategori_id',
                                'name'        => 'kategori_id',
                                'label'       => 'Kategori fasilitas',
                                'options'     => $kategori,
                                'selected'    => $old['kategori_id'] ?? '',
                                'error'       => $errors['kategori_id'] ?? null,
                                'placeholder' => 'Pilih kategori…',
                            ]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= cc_input([
                                'id'          => 'lokasi',
                                'name'        => 'lokasi',
                                'label'       => 'Lokasi kerusakan',
                                'value'       => $old['lokasi'] ?? '',
                                'error'       => $errors['lokasi'] ?? null,
                                'hint'        => 'Gedung, lantai, ruangan — contoh: Gedung A, Lt.2, R.204.',
                                'placeholder' => 'Contoh: Gedung A, Lantai 2, Ruang 204',
                            ]) ?>
                        </div>
                    </div>
                </div>

                <!-- ── Seksi 2: Deskripsi ── -->
                <div class="cc-form-section">
                    <h2 class="cc-form-section__title">
                        <span class="cc-form-section__num" aria-hidden="true">2</span>
                        Deskripsi &amp; Foto
                    </h2>

                    <?= cc_textarea([
                        'id'    => 'deskripsi',
                        'name'  => 'deskripsi',
                        'label' => 'Deskripsi kerusakan',
                        'value' => $old['deskripsi'] ?? '',
                        'error' => $errors['deskripsi'] ?? null,
                        'hint'  => 'Jelaskan apa yang rusak, sejak kapan, dan seberapa parah.',
                        'max'   => 500,
                        'rows'  => 5,
                    ]) ?>

                    <!-- Upload zona foto -->
                    <div class="mb-3">
                        <label for="foto" class="form-label cc-label">
                            Foto kerusakan
                            <span class="cc-label-optional">opsional</span>
                        </label>

                        <div class="cc-upload-zone" id="upload-zone">
                            <input class="cc-upload-zone__input form-control<?= isset($errors['foto']) ? ' is-invalid' : '' ?>"
                                   type="file" id="foto" name="foto"
                                   accept="image/jpeg,image/png"
                                   data-max-bytes="<?= (int) $maxFotoKb * 1024 ?>"
                                   <?= isset($errors['foto']) ? 'aria-invalid="true"' : '' ?>
                                   aria-describedby="foto-hint<?= isset($errors['foto']) ? ' foto-error' : '' ?> foto-client-error">

                            <div class="cc-upload-zone__ui" aria-hidden="true">
                                <i class="bi bi-cloud-arrow-up-fill cc-upload-zone__icon"></i>
                                <p class="cc-upload-zone__label">
                                    Klik atau seret foto ke sini
                                </p>
                                <p class="cc-upload-zone__sub">
                                    JPG / PNG · maks. <?= (int) ($maxFotoKb / 1024) ?> MB
                                </p>
                            </div>
                        </div>

                        <p id="foto-hint" class="cc-hint">
                            Format JPG atau PNG, maksimal <?= (int) ($maxFotoKb / 1024) ?> MB.
                            <?php if ($fotoReset): ?>
                                Browser tidak menyimpan file sebelumnya — pilih foto lagi.
                            <?php endif; ?>
                        </p>

                        <?php if (isset($errors['foto'])): ?>
                            <p id="foto-error" class="cc-field-error">
                                <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                                <span><span class="visually-hidden">Kesalahan: </span><?= esc($errors['foto']) ?></span>
                            </p>
                        <?php endif; ?>

                        <p id="foto-client-error" class="cc-field-error d-none" role="alert"></p>

                        <!-- Pratinjau foto -->
                        <div id="foto-preview" class="cc-photo-preview d-none">
                            <img id="foto-preview-img" alt="Pratinjau foto yang akan diunggah">
                            <button type="button" id="foto-remove"
                                    class="btn btn-outline-primary btn-sm align-self-start">
                                <i class="bi bi-trash" aria-hidden="true"></i>
                                Hapus foto
                            </button>
                        </div>
                    </div>

                    <?= cc_input([
                        'id'          => 'foto_alt',
                        'name'        => 'foto_alt',
                        'label'       => 'Deskripsi foto',
                        'value'       => $old['foto_alt'] ?? '',
                        'error'       => $errors['foto_alt'] ?? null,
                        'hint'        => 'Opsional. Contoh: Unit AC terlihat berembun dan menetes ke lantai.',
                        'required'    => false,
                        'placeholder' => 'Deskripsikan isi foto untuk pengguna pembaca layar',
                    ]) ?>
                </div>

                <!-- ── Tombol aksi ── -->
                <div class="cc-form-actions">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-send-fill" aria-hidden="true"></i>
                        <span class="cc-submit-label">Kirim Laporan</span>
                    </button>
                    <a class="btn btn-outline-primary btn-lg"
                       href="<?= site_url('mahasiswa/dashboard') ?>">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                        Batal
                    </a>
                </div>

            </form>
        </div>

    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/laporan-form.js') ?>"></script>
<?= $this->endSection() ?>
