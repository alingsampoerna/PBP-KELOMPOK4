<?= $this->extend('layouts/student') ?>

<?= $this->section('content') ?>
<?php
$kodeLaporan   = sprintf('CC-%04d', (int) $report['id']);
$langkahBerikut = [
    'menunggu'            => 'Menunggu ditinjau oleh admin',
    'diproses'            => 'Menunggu penyelesaian oleh petugas',
    'menunggu_verifikasi' => 'Pekerjaan sedang diverifikasi oleh admin',
];
$jumlahRiwayat = count($riwayat);
?>

<div class="cc-page">
    <div class="container">

        <a class="cc-back" href="<?= site_url('mahasiswa/laporan') ?>">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Kembali ke Laporan Saya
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

        <?php if ($alasanDitolak): ?>
            <?= cc_alert('error', $alasanDitolak, 'Laporan ditolak') ?>
        <?php endif; ?>

        <div class="row g-4">

            <!-- ── Kolom kiri: isi laporan ─────────────────── -->
            <div class="col-lg-7">
                <section class="cc-detail-card" aria-labelledby="judul-isi">

                    <h2 id="judul-isi" class="cc-detail-card__title">
                        <i class="bi bi-file-text-fill" aria-hidden="true"></i>
                        Informasi Laporan
                    </h2>

                    <!-- Metadata grid -->
                    <dl class="cc-dl mb-5">
                        <dt>Kategori</dt>
                        <dd>
                            <span class="cc-table__pill">
                                <?= esc($report['kategori']) ?>
                            </span>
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

                    <!-- Deskripsi -->
                    <h3 class="cc-detail-card__subtitle">Deskripsi Kerusakan</h3>
                    <div class="cc-detail-card__body">
                        <p class="mb-0"><?= nl2br(esc($report['deskripsi'])) ?></p>
                    </div>

                    <!-- Foto -->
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

                </section>
            </div>

            <!-- ── Kolom kanan: riwayat status ─────────────── -->
            <div class="col-lg-5">
                <section class="cc-detail-card" aria-labelledby="judul-riwayat">

                    <h2 id="judul-riwayat" class="cc-detail-card__title">
                        <i class="bi bi-clock-history" aria-hidden="true"></i>
                        Riwayat Status
                    </h2>

                    <?php if ($riwayat === []): ?>
                        <p class="text-muted-cc mb-0">Belum ada riwayat.</p>
                    <?php else: ?>
                        <ol class="cc-timeline">
                            <?php foreach ($riwayat as $i => $item): ?>
                                <?php $terbaru = ($i === $jumlahRiwayat - 1); ?>
                                <li class="cc-timeline__item"
                                    <?= $terbaru ? 'aria-current="step"' : '' ?>>
                                    <span class="cc-timeline__dot" aria-hidden="true"></span>
                                    <?= cc_status_badge($item['status']) ?>
                                    <?php if ($terbaru): ?>
                                        <span class="cc-timeline__current">Status saat ini</span>
                                    <?php endif; ?>
                                    <p class="cc-timeline__time">
                                        <time datetime="<?= esc(date('c', strtotime($item['waktu'])), 'attr') ?>">
                                            <?= esc(cc_datetime_id($item['waktu'])) ?>
                                        </time>
                                    </p>
                                    <?php if (!empty($item['catatan'])): ?>
                                        <p class="cc-timeline__note"><?= esc($item['catatan']) ?></p>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>

                            <?php if (isset($langkahBerikut[$report['status']])): ?>
                                <li class="cc-timeline__item is-pending">
                                    <span class="cc-timeline__dot" aria-hidden="true"></span>
                                    <p class="cc-timeline__pending">
                                        <i class="bi bi-hourglass-split me-1" aria-hidden="true"></i>
                                        <?= esc($langkahBerikut[$report['status']]) ?>
                                    </p>
                                </li>
                            <?php endif; ?>
                        </ol>
                    <?php endif; ?>

                </section>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
