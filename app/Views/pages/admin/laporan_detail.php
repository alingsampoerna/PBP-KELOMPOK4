<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$kodeLaporan = sprintf('CC-%04d', (int) $report['id']);
$actionUrl   = site_url('admin/laporan/' . (int) $report['id'] . '/status');

$formError       = session('form_error');
$errors          = session('errors') ?? [];
$old             = session('old') ?? [];
$success         = session()->getFlashdata('success');
$flashErr        = session()->getFlashdata('error');

$errProses       = $formError === 'proses'       ? $errors : [];
$errTolak        = $formError === 'tolak'        ? $errors : [];
$errVerifikasi   = $formError === 'verifikasi'   ? $errors : [];
$errKembalikan   = $formError === 'kembalikan'   ? $errors : [];
?>

<div class="cc-page">
    <div class="container-fluid px-3 px-lg-4">

        <a class="cc-back" href="<?= site_url('admin/laporan') ?>">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Kembali ke Semua Laporan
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

        <?= $success  ? cc_alert('success', $success)  : '' ?>
        <?= $flashErr ? cc_alert('error',   $flashErr)  : '' ?>
        <?php if ($alasanDitolak): ?>
            <?= cc_alert('error', $alasanDitolak, 'Laporan ditolak') ?>
        <?php endif; ?>
        <?php if (! empty($catatanKembali)): ?>
            <?= cc_alert('warning', $catatanKembali, 'Pengajuan petugas dikembalikan') ?>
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
                        <dt>Pelapor</dt>
                        <dd>
                            <span class="fw-semibold"><?= esc($report['pelapor']) ?></span>
                            <span class="cc-caption ms-1" style="color:var(--cc-text-subtle);">
                                NIM <?= esc($report['nim']) ?>
                            </span>
                        </dd>

                        <dt>Kategori</dt>
                        <dd>
                            <span class="cc-table__pill"><?= esc($report['kategori']) ?></span>
                        </dd>

                        <dt>Lokasi</dt>
                        <dd>
                            <i class="bi bi-geo-alt text-muted me-1" aria-hidden="true"></i>
                            <?= esc($report['lokasi']) ?>
                        </dd>

                        <dt>Dibuat pada</dt>
                        <dd>
                            <time datetime="<?= esc(date('c', strtotime($report['created_at'])), 'attr') ?>">
                                <?= esc(cc_datetime_id($report['created_at'])) ?>
                            </time>
                        </dd>

                        <dt>Petugas</dt>
                        <dd>
                            <?php if ($report['petugas']): ?>
                                <i class="bi bi-person-check-fill text-success me-1" aria-hidden="true"></i>
                                <?= esc($report['petugas']) ?>
                            <?php else: ?>
                                <span class="text-muted-cc">
                                    <i class="bi bi-clock me-1" aria-hidden="true"></i>
                                    Belum ditugaskan
                                </span>
                            <?php endif; ?>
                        </dd>
                    </dl>

                    <h3 class="cc-detail-card__subtitle">Deskripsi Kerusakan</h3>
                    <div class="cc-detail-card__body">
                        <p class="mb-0"><?= nl2br(esc($report['deskripsi'])) ?></p>
                    </div>

                    <!-- Foto kerusakan -->
                    <h3 class="cc-detail-card__subtitle mt-4">Foto Kerusakan</h3>
                    <?php if ($fotoUrl): ?>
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

                    <!-- Bukti pekerjaan petugas -->
                    <?php if (in_array($report['status'], ['menunggu_verifikasi', 'selesai'], true)): ?>
                        <h3 class="cc-detail-card__subtitle mt-4">
                            <i class="bi bi-image-fill" aria-hidden="true" style="color:var(--cc-primary);"></i>
                            Bukti Pekerjaan Petugas
                        </h3>

                        <?php if (! empty($report['catatan_petugas'])): ?>
                            <div class="p-3 mb-3 rounded" style="background:var(--cc-surface-alt,#f8f9fa);border-left:4px solid var(--cc-primary);">
                                <p class="cc-caption fw-semibold mb-1">Catatan Petugas:</p>
                                <p class="mb-0" style="white-space:pre-line;"><?= esc($report['catatan_petugas']) ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if ($fotoBuktiUrl): ?>
                            <div class="cc-detail-photo">
                                <img src="<?= esc($fotoBuktiUrl, 'attr') ?>"
                                     alt="Foto bukti pekerjaan petugas" loading="lazy">
                            </div>
                            <p class="mt-2 mb-0">
                                <a href="<?= esc($fotoBuktiUrl, 'attr') ?>" target="_blank" rel="noopener"
                                   class="d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                    Buka foto bukti ukuran penuh
                                </a>
                            </p>
                        <?php else: ?>
                            <p class="cc-caption" style="color:var(--cc-text-muted);">
                                <i class="bi bi-dash-circle" aria-hidden="true"></i>
                                Petugas tidak melampirkan foto bukti.
                            </p>
                        <?php endif; ?>
                    <?php endif; ?>

                </section>
            </div>

            <!-- ── Kolom kanan: tindakan + riwayat ─────────── -->
            <div class="col-xl-5">

                <!-- Panel tindakan admin -->
                <section class="cc-detail-card mb-4" aria-labelledby="judul-tindakan">
                    <h2 id="judul-tindakan" class="cc-detail-card__title">
                        <i class="bi bi-lightning-charge-fill" aria-hidden="true"></i>
                        Tindakan Admin
                    </h2>

                    <?php if ($report['status'] === 'menunggu'): ?>
                    <!-- ── TUGASKAN PETUGAS ──────────────────── -->

                        <?= cc_error_summary($errProses) ?>
                        <form action="<?= $actionUrl ?>" method="post" novalidate>
                            <?= csrf_field() ?>
                            <input type="hidden" name="aksi" value="proses">

                            <?= cc_select([
                                'id'          => 'petugas_id',
                                'name'        => 'petugas_id',
                                'label'       => 'Tugaskan petugas',
                                'options'     => $opsiPetugas,
                                'selected'    => $old['petugas_id'] ?? '',
                                'error'       => $errProses['petugas_id'] ?? null,
                                'placeholder' => 'Pilih petugas aktif…',
                                'hint'        => 'Hanya petugas dengan akun aktif yang ditampilkan.',
                            ]) ?>

                            <?= cc_input([
                                'id'          => 'catatan_proses',
                                'name'        => 'catatan_proses',
                                'label'       => 'Catatan untuk petugas (opsional)',
                                'value'       => $old['catatan_proses'] ?? '',
                                'error'       => $errProses['catatan_proses'] ?? null,
                                'required'    => false,
                                'placeholder' => 'Instruksi atau catatan tambahan untuk petugas…',
                            ]) ?>

                            <div class="cc-action-buttons">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-gear-fill" aria-hidden="true"></i>
                                    Proses Laporan
                                </button>
                                <button type="button" class="btn btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#modal-tolak">
                                    <i class="bi bi-x-circle" aria-hidden="true"></i>
                                    Tolak Laporan
                                </button>
                            </div>
                        </form>

                    <?php elseif ($report['status'] === 'diproses'): ?>
                    <!-- ── SEDANG DIPROSES ───────────────────── -->

                        <div class="cc-detail-card__info-row mb-4">
                            <i class="bi bi-person-fill" aria-hidden="true"></i>
                            <span>
                                Ditangani oleh
                                <strong><?= $report['petugas'] ? esc($report['petugas']) : '—' ?></strong>
                            </span>
                        </div>

                        <div class="cc-final-note" style="background:var(--cc-surface-alt,#f8f9fa);">
                            <i class="bi bi-info-circle" aria-hidden="true"></i>
                            <span>
                                Menunggu petugas mengajukan penyelesaian.
                                Status akan berubah ke <strong>Menunggu Verifikasi</strong>
                                setelah petugas mengirim bukti pekerjaan.
                            </span>
                        </div>

                    <?php elseif ($report['status'] === 'menunggu_verifikasi'): ?>
                    <!-- ── VERIFIKASI HASIL PETUGAS ──────────── -->

                        <div class="cc-detail-card__info-row mb-3" style="background:rgba(var(--cc-warning-rgb,245,158,11),.1);border-radius:8px;padding:.75rem;">
                            <i class="bi bi-hourglass-split" style="color:var(--cc-warning,#f59e0b);" aria-hidden="true"></i>
                            <span>
                                <strong><?= $report['petugas'] ? esc($report['petugas']) : 'Petugas' ?></strong>
                                telah mengajukan penyelesaian.
                                Tinjau bukti di sebelah kiri, lalu ambil tindakan.
                            </span>
                        </div>

                        <!-- Form: Setujui -->
                        <?= cc_error_summary($errVerifikasi) ?>
                        <form action="<?= $actionUrl ?>" method="post" novalidate class="mb-3">
                            <?= csrf_field() ?>
                            <input type="hidden" name="aksi" value="verifikasi">

                            <?= cc_textarea([
                                'id'          => 'catatan_verifikasi',
                                'name'        => 'catatan_verifikasi',
                                'label'       => 'Catatan penyelesaian',
                                'value'       => $old['catatan_verifikasi'] ?? '',
                                'error'       => $errVerifikasi['catatan_verifikasi'] ?? null,
                                'hint'        => 'Catatan ini akan tampil di riwayat laporan mahasiswa.',
                                'rows'        => 3,
                                'required'    => true,
                                'placeholder' => 'Contoh: Perbaikan sudah selesai dan fasilitas berfungsi normal.',
                            ]) ?>

                            <button type="submit" class="btn btn-primary w-100 mb-2"
                                    onclick="return confirm('Setujui penyelesaian pekerjaan? Laporan akan ditandai Selesai.')">
                                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                Setujui & Tandai Selesai
                            </button>
                        </form>

                        <!-- Form: Kembalikan -->
                        <hr style="border-color:var(--cc-border);">
                        <p class="cc-caption fw-semibold mb-2" style="color:var(--cc-danger,#ef4444);">
                            Tolak pengajuan & minta perbaikan:
                        </p>
                        <?= cc_error_summary($errKembalikan) ?>
                        <form action="<?= $actionUrl ?>" method="post" novalidate>
                            <?= csrf_field() ?>
                            <input type="hidden" name="aksi" value="kembalikan">

                            <?= cc_textarea([
                                'id'          => 'catatan_kembalikan',
                                'name'        => 'catatan_kembalikan',
                                'label'       => 'Catatan perbaikan untuk petugas',
                                'value'       => $old['catatan_kembalikan'] ?? '',
                                'error'       => $errKembalikan['catatan_kembalikan'] ?? null,
                                'hint'        => 'Petugas akan melihat catatan ini dan harus mengajukan ulang.',
                                'rows'        => 3,
                                'required'    => true,
                                'placeholder' => 'Contoh: Foto bukti belum jelas, mohon ulangi pekerjaan dan unggah foto yang lebih detail.',
                            ]) ?>

                            <button type="submit" class="btn btn-outline-danger w-100"
                                    onclick="return confirm('Tolak pengajuan? Status akan kembali ke Diproses dan petugas harus mengajukan ulang.')">
                                <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                                Tolak & Kembalikan ke Petugas
                            </button>
                        </form>

                    <?php else: ?>
                    <!-- ── STATUS FINAL ──────────────────────── -->

                        <div class="cc-final-note">
                            <i class="bi bi-lock-fill" aria-hidden="true"></i>
                            <span>
                                Laporan ini berstatus <?= cc_status_badge($report['status']) ?>
                                dan sudah final. Statusnya tidak dapat diubah lagi.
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

<!-- Modal: tolak laporan (hanya saat status menunggu) -->
<?php if ($report['status'] === 'menunggu'): ?>
<div class="modal fade" id="modal-tolak" tabindex="-1"
     aria-labelledby="modal-tolak-judul" aria-hidden="true"
     <?= $errTolak !== [] ? 'data-auto-open="true"' : '' ?>>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= $actionUrl ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="aksi" value="tolak">

                <div class="modal-header">
                    <h2 class="modal-title h5" id="modal-tolak-judul">
                        <i class="bi bi-x-circle-fill text-danger me-2" aria-hidden="true"></i>
                        Tolak Laporan
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <?= cc_error_summary($errTolak) ?>
                    <p class="cc-caption mb-3">
                        Anda akan menolak laporan
                        <strong><?= esc($report['judul']) ?></strong>.
                        Setelah ditolak, status tidak dapat diubah lagi.
                    </p>

                    <?= cc_textarea([
                        'id'          => 'alasan',
                        'name'        => 'alasan',
                        'label'       => 'Alasan penolakan',
                        'value'       => $old['alasan'] ?? '',
                        'error'       => $errTolak['alasan'] ?? null,
                        'hint'        => 'Alasan ini akan terlihat oleh mahasiswa pelapor.',
                        'rows'        => 4,
                        'placeholder' => 'Jelaskan alasan penolakan laporan ini…',
                    ]) ?>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle" aria-hidden="true"></i>
                        Tolak Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/admin-laporan.js') ?>"></script>
<?= $this->endSection() ?>
