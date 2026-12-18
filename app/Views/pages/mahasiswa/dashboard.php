<?= $this->extend('layouts/student') ?>

<?= $this->section('content') ?>
<?php
$cards = [
    [
        'label'    => 'Total Laporan',
        'value'    => $stats['total'],
        'icon'     => 'bi-collection-fill',
        'modifier' => 'total',
        'note'     => $stats['ditolak'] > 0 ? $stats['ditolak'] . ' ditolak' : null,
    ],
    [
        'label'    => 'Menunggu',
        'value'    => $stats['menunggu'],
        'icon'     => 'bi-clock-fill',
        'modifier' => 'waiting',
        'note'     => null,
    ],
    [
        'label'    => 'Diproses',
        'value'    => $stats['diproses'],
        'icon'     => 'bi-gear-fill',
        'modifier' => 'processing',
        'note'     => null,
    ],
    [
        'label'    => 'Selesai',
        'value'    => $stats['selesai'],
        'icon'     => 'bi-check-circle-fill',
        'modifier' => 'done',
        'note'     => null,
    ],
];
?>

<div class="cc-page">
    <div class="container">

        <!-- ── Sapaan ─────────────────────────────────────────── -->
        <div class="cc-dash-welcome">
            <div class="cc-dash-welcome__text">
                <div class="cc-dash-welcome__avatar" aria-hidden="true">
                    <?= esc(cc_user_initials(session()->get('nama') ?? '')) ?>
                </div>
                <div>
                    <h1 class="cc-dash-welcome__title">
                        Halo, <?= esc($namaDepan) ?>! 👋
                    </h1>
                    <p class="cc-dash-welcome__sub">
                        Pantau dan kelola laporan kerusakan fasilitas kampus Anda.
                    </p>
                </div>
            </div>
            <a class="btn btn-primary btn-lg" href="<?= site_url('mahasiswa/laporan/baru') ?>">
                <i class="bi bi-plus-circle-fill" aria-hidden="true"></i>
                Buat Laporan
            </a>
        </div>

        <?php $flashSuccess = session()->getFlashdata('success'); ?>
        <?= $flashSuccess ? cc_alert('success', $flashSuccess) : '' ?>
        <?php $flashError = session()->getFlashdata('error'); ?>
        <?= $flashError ? cc_alert('error', $flashError) : '' ?>

        <!-- ── Kartu statistik ────────────────────────────────── -->
        <section aria-labelledby="judul-ringkasan" class="mb-5">
            <h2 id="judul-ringkasan" class="cc-section-label">Ringkasan Laporan</h2>

            <ul class="list-unstyled row g-3 mb-0">
                <?php foreach ($cards as $card): ?>
                    <li class="col-6 col-lg-3">
                        <div class="cc-stat cc-stat--<?= esc($card['modifier'], 'attr') ?>">
                            <span class="cc-stat__icon" aria-hidden="true">
                                <i class="bi <?= esc($card['icon'], 'attr') ?>"></i>
                            </span>
                            <div>
                                <p class="cc-stat__label"><?= esc($card['label']) ?></p>
                                <p class="cc-stat__value"><?= (int) $card['value'] ?></p>
                                <?php if (!empty($card['note'])): ?>
                                    <p class="cc-stat__note"><?= esc($card['note']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <!-- ── Progress bar penyelesaian ─────────────────────── -->
        <?php if ($stats['total'] > 0): ?>
        <?php
            $pctSelesai  = (int) round($stats['selesai']  / $stats['total'] * 100);
            $pctDiproses = (int) round($stats['diproses'] / $stats['total'] * 100);
            $pctMenunggu = (int) round($stats['menunggu'] / $stats['total'] * 100);
        ?>
        <section aria-labelledby="judul-progress" class="mb-5">
            <div class="cc-progress-card">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 id="judul-progress" class="cc-section-label mb-0">Progress Keseluruhan</h2>
                    <span class="cc-caption fw-semibold" style="color:var(--cc-text);">
                        <?= $pctSelesai ?>% selesai
                    </span>
                </div>

                <!-- Stacked progress bar -->
                <div class="cc-stacked-bar" role="img"
                     aria-label="Progress: <?= $pctSelesai ?>% selesai, <?= $pctDiproses ?>% diproses, <?= $pctMenunggu ?>% menunggu">
                    <?php if ($pctSelesai > 0): ?>
                        <div class="cc-stacked-bar__segment cc-stacked-bar__segment--done"
                             style="width:<?= $pctSelesai ?>%"></div>
                    <?php endif; ?>
                    <?php if ($pctDiproses > 0): ?>
                        <div class="cc-stacked-bar__segment cc-stacked-bar__segment--processing"
                             style="width:<?= $pctDiproses ?>%"></div>
                    <?php endif; ?>
                    <?php if ($pctMenunggu > 0): ?>
                        <div class="cc-stacked-bar__segment cc-stacked-bar__segment--waiting"
                             style="width:<?= $pctMenunggu ?>%"></div>
                    <?php endif; ?>
                </div>

                <div class="cc-stacked-bar__legend mt-3">
                    <span><span class="cc-legend-dot cc-legend-dot--done"></span>Selesai <?= $pctSelesai ?>%</span>
                    <span><span class="cc-legend-dot cc-legend-dot--processing"></span>Diproses <?= $pctDiproses ?>%</span>
                    <span><span class="cc-legend-dot cc-legend-dot--waiting"></span>Menunggu <?= $pctMenunggu ?>%</span>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- ── Quick actions ─────────────────────────────────── -->
        <section aria-labelledby="judul-aksi-cepat" class="mb-5">
            <h2 id="judul-aksi-cepat" class="cc-section-label">Aksi Cepat</h2>
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <a class="cc-quick-action" href="<?= site_url('mahasiswa/laporan/baru') ?>">
                        <span class="cc-quick-action__icon cc-quick-action__icon--primary">
                            <i class="bi bi-plus-circle-fill" aria-hidden="true"></i>
                        </span>
                        <span class="cc-quick-action__label">Buat Laporan</span>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a class="cc-quick-action" href="<?= site_url('mahasiswa/laporan') ?>">
                        <span class="cc-quick-action__icon cc-quick-action__icon--accent">
                            <i class="bi bi-card-list" aria-hidden="true"></i>
                        </span>
                        <span class="cc-quick-action__label">Laporan Saya</span>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a class="cc-quick-action" href="<?= site_url('mahasiswa/laporan?status=menunggu') ?>">
                        <span class="cc-quick-action__icon cc-quick-action__icon--warning">
                            <i class="bi bi-clock-fill" aria-hidden="true"></i>
                        </span>
                        <span class="cc-quick-action__label">Menunggu</span>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a class="cc-quick-action" href="<?= site_url('mahasiswa/profil') ?>">
                        <span class="cc-quick-action__icon cc-quick-action__icon--neutral">
                            <i class="bi bi-person-circle" aria-hidden="true"></i>
                        </span>
                        <span class="cc-quick-action__label">Profil Saya</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- ── Laporan terbaru ───────────────────────────────── -->
        <section aria-labelledby="judul-terbaru">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 id="judul-terbaru" class="cc-section-label mb-0">Laporan Terbaru</h2>
                <?php if ($latest !== []): ?>
                    <a class="cc-caption fw-semibold d-flex align-items-center gap-1"
                       href="<?= site_url('mahasiswa/laporan') ?>">
                        Lihat semua
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
            </div>

            <div class="cc-panel">
                <?php if ($latest === []): ?>
                    <div class="cc-empty">
                        <i class="bi bi-inbox cc-empty__icon" aria-hidden="true"></i>
                        <h3 class="mt-2 mb-1">Belum ada laporan</h3>
                        <p class="cc-caption mb-3">Temukan fasilitas yang rusak? Buat laporan pertama Anda.</p>
                        <a class="btn btn-primary" href="<?= site_url('mahasiswa/laporan/baru') ?>">
                            <i class="bi bi-plus-circle-fill" aria-hidden="true"></i>
                            Buat Laporan
                        </a>
                    </div>
                <?php else: ?>
                    <?= $this->setVar('reports', $latest)
                             ->setVar('caption', 'Lima laporan terbaru Anda')
                             ->include('partials/report_table') ?>
                <?php endif; ?>
            </div>
        </section>

    </div>
</div>

<?= $this->endSection() ?>
