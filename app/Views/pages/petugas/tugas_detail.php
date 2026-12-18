<?= $this->extend('layouts/officer') ?>

<?= $this->section('content') ?>
<?php
$kodeLaporan  = sprintf('CC-%04d', (int) $report['id']);
$errors       = session('errors') ?? [];
$old          = session('old') ?? [];
$success      = session()->getFlashdata('success');
$error        = session()->getFlashdata('error');
$bisaDiajukan = $report['status'] === 'diproses';
?>

<div class="cc-page">
    <div class="container-fluid px-3 px-lg-4">

        <a class="cc-back" href="<?= site_url('petugas/tugas') ?>">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Kembali ke Tugas Saya
        </a>

        <!-- ── Header ──────────────────────────────────────── -->
        <div class="cc-page__header">
            <div>
                <p class="cc-caption mb-1" style="color:var(--cc-text-subtle);">
                    <i class="bi bi-hash" aria-hidden="true"></i><?= esc($kodeLaporan) ?>
                </p>
                <h1 class="mb-0"><?= esc($report['judul']) ?></h1>
            </div>
            <div><?= cc_status_badge($report['status']) ?></div>
        </div>

        <?= $success ? cc_alert('success', $success) : '' ?>
        <?= $error   ? cc_alert('error',   $error)   : '' ?>
        <?= $errors  ? cc_error_summary($errors)      : '' ?>

        <?php if (! empty($report['catatan_admin'])): ?>
            <?= cc_alert('warning', esc($report['catatan_admin']), 'Catatan dari Admin') ?>
        <?php endif; ?>

        <div class="row g-4">

            <!-- ── Kolom kiri: informasi laporan ───────────── -->
            <div class="col-xl-7">
                <section class="cc-detail-card" aria-labelledby="judul-isi">

                    <h2 id="judul-isi" class="cc-detail-card__title">
                        <i class="bi bi-file-text-fill" aria-hidden="true"></i>
                        Informasi Laporan
                    </h2>

                    <dl class="cc-dl mb-5">
                        <dt>Kategori</dt>
                        <dd><span class="cc-table__pill"><?= esc($report['kategori']) ?></span></dd>

                        <dt>Lokasi</dt>
                        <dd>
                            <i class="bi bi-geo-alt text-muted me-1" aria-hidden="true"></i>
                            <?= esc($report['lokasi']) ?>
                        </dd>

                        <dt>Pelapor</dt>
                        <dd>
                            <?= esc($report['pelapor']) ?>
                            <?php if (! empty($report['nim'])): ?>
                                <span class="cc-caption ms-1" style="color:var(--cc-text-subtle);">
                                    NIM <?= esc($report['nim']) ?>
                                </span>
                            <?php endif; ?>
                        </dd>

                        <dt>Tanggal Laporan</dt>
                        <dd>
                            <time datetime="<?= esc(date('c', strtotime($report['created_at'])), 'attr') ?>">
                                <?= esc(cc_datetime_id($report['created_at'])) ?>
                            </time>
                        </dd>

                        <dt>Tanggal Ditugaskan</dt>
                        <dd>
                            <time datetime="<?= esc(date('c', strtotime($report['tanggal_tugas'] ?? $report['created_at'])), 'attr') ?>">
                                <?= esc(cc_datetime_id($report['tanggal_tugas'] ?? $report['created_at'])) ?>
                            </time>
                        </dd>
                    </dl>

                    <h3 class="cc-detail-card__subtitle">Deskripsi Kerusakan</h3>
                    <div class="cc-detail-card__body">
                        <p class="mb-0"><?= nl2br(esc($report['deskripsi'])) ?></p>
                    </div>

                    <!-- Foto kerusakan -->
                    <h3 class="cc-detail-card__subtitle mt-4">Foto Kerusakan</h3>
                    <?php if ($fotoUrl !== null): ?>
                        <div class="cc-detail-photo">
                            <img src="<?= esc($fotoUrl, 'attr') ?>"
                                 alt="<?= esc($fotoAlt, 'attr') ?>" loading="lazy">
                        </div>
                        <p class="mt-2 mb-0">
                            <a href="<?= esc($fotoUrl, 'attr') ?>" target="_blank" rel="noopener"
                               class="d-inline-flex align-items-center gap-1">
                                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                Buka foto ukuran penuh
                                <span class="visually-hidden"> (di tab baru)</span>
                            </a>
                        </p>
                    <?php else: ?>
                        <div class="cc-detail-card__no-photo">
                            <i class="bi bi-image" aria-hidden="true"></i>
                            <p class="mb-0 cc-caption">Tidak ada foto yang dilampirkan.</p>
                        </div>
                    <?php endif; ?>

                    <!-- Foto bukti & catatan petugas (tampil jika sudah pernah diajukan) -->
                    <?php if (! empty($report['catatan_petugas']) || $fotoBuktiUrl !== null): ?>
                        <h3 class="cc-detail-card__subtitle mt-4">
                            <i class="bi bi-clipboard2-check" aria-hidden="true"
                               style="color:var(--cc-primary);margin-right:.35rem;"></i>
                            Bukti Pekerjaan Sebelumnya
                        </h3>

                        <?php if (! empty($report['catatan_petugas'])): ?>
                            <div class="cc-detail-card__body mb-3">
                                <p class="mb-0" style="white-space:pre-line;"><?= esc($report['catatan_petugas']) ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if ($fotoBuktiUrl !== null): ?>
                            <div class="cc-detail-photo">
                                <img src="<?= esc($fotoBuktiUrl, 'attr') ?>"
                                     alt="Foto bukti pekerjaan" loading="lazy">
                            </div>
                            <p class="mt-2 mb-0">
                                <a href="<?= esc($fotoBuktiUrl, 'attr') ?>" target="_blank" rel="noopener"
                                   class="d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                    Buka foto bukti ukuran penuh
                                </a>
                            </p>
                        <?php endif; ?>
                    <?php endif; ?>

                </section>
            </div>

            <!-- ── Kolom kanan: tindakan + riwayat ─────────── -->
            <div class="col-xl-5">

                <!-- Panel tindakan petugas -->
                <section class="cc-detail-card mb-4" aria-labelledby="judul-tindakan">
                    <h2 id="judul-tindakan" class="cc-detail-card__title">
                        <i class="bi bi-lightning-charge-fill" aria-hidden="true"></i>
                        Tindakan
                    </h2>

                    <?php if ($bisaDiajukan): ?>
                    <!-- ── FORM AJUKAN PENYELESAIAN ─────────── -->

                        <p class="cc-caption mb-4" style="color:var(--cc-text-muted);">
                            Isi catatan pekerjaan dan (opsional) unggah foto bukti, lalu kirim untuk diverifikasi admin.
                        </p>

                        <form action="<?= site_url('petugas/tugas/' . (int) $report['id'] . '/ajukan') ?>"
                              method="post" enctype="multipart/form-data" novalidate>
                            <?= csrf_field() ?>

                            <?= cc_textarea([
                                'id'          => 'catatan_petugas',
                                'name'        => 'catatan_petugas',
                                'label'       => 'Catatan Pekerjaan',
                                'value'       => $old['catatan_petugas'] ?? '',
                                'error'       => $errors['catatan_petugas'] ?? null,
                                'hint'        => 'Jelaskan pekerjaan yang sudah dilakukan. Minimal 10 karakter.',
                                'rows'        => 4,
                                'max'         => 1000,
                                'required'    => true,
                                'placeholder' => 'Contoh: Lampu sudah diganti dengan yang baru, kabel diperiksa dan dalam kondisi baik.',
                            ]) ?>

                            <div class="mb-4">
                                <label for="foto_bukti" class="form-label fw-medium cc-label">
                                    Foto Bukti Pekerjaan
                                    <span class="cc-caption fw-normal" style="color:var(--cc-text-muted);">
                                        (opsional, maks. 2 MB, JPG/PNG)
                                    </span>
                                </label>
                                <input type="file"
                                       class="form-control<?= isset($errors['foto_bukti']) ? ' is-invalid' : '' ?>"
                                       id="foto_bukti" name="foto_bukti"
                                       accept="image/jpeg,image/png">
                                <?php if (isset($errors['foto_bukti'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['foto_bukti']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="cc-action-buttons">
                                <button type="submit" class="btn btn-primary"
                                        onclick="return confirm('Ajukan penyelesaian? Pastikan pekerjaan sudah selesai.')">
                                    <i class="bi bi-send-check-fill" aria-hidden="true"></i>
                                    Ajukan Penyelesaian
                                </button>
                            </div>
                        </form>

                    <?php elseif ($report['status'] === 'menunggu_verifikasi'): ?>
                    <!-- ── MENUNGGU VERIFIKASI ──────────────── -->

                        <div class="cc-final-note" style="background:var(--cc-warning-soft);color:var(--cc-warning-text);">
                            <i class="bi bi-hourglass-split" aria-hidden="true"></i>
                            <span>
                                Pengajuan Anda sudah diterima dan sedang ditinjau admin.
                                Tunggu konfirmasi sebelum melakukan tindakan lain.
                            </span>
                        </div>

                    <?php elseif ($report['status'] === 'selesai'): ?>
                    <!-- ── SELESAI ──────────────────────────── -->

                        <div class="cc-final-note" style="background:var(--cc-success-soft);color:var(--cc-success-text);">
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            <span>
                                Pekerjaan <strong>selesai</strong> dan telah diverifikasi admin.
                                Terima kasih atas pekerjaan Anda.
                            </span>
                        </div>

                    <?php else: ?>

                        <div class="cc-final-note">
                            <i class="bi bi-info-circle" aria-hidden="true"></i>
                            <span>
                                Status laporan ini adalah <?= cc_status_badge($report['status']) ?>.
                                Tidak ada tindakan yang tersedia saat ini.
                            </span>
                        </div>

                    <?php endif; ?>
                </section>

                <!-- Riwayat status -->
                <section class="cc-detail-card" aria-labelledby="judul-riwayat">
                    <h2 id="judul-riwayat" class="cc-detail-card__title">
                        <i class="bi bi-clock-history" aria-hidden="true"></i>
                        Riwayat Status
                    </h2>
                    <?= $this->setVar('riwayat', $riwayat)
                             ->setVar('status', $report['status'])
                             ->include('partials/status_timeline') ?>
                </section>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
