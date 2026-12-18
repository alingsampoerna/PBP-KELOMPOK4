<?= $this->extend('layouts/admin') ?>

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
        'note'     => $stats['menunggu'] > 0 ? 'Perlu ditinjau' : null,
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
        'note'     => $stats['total'] > 0 ? $tingkatSelesai . '% tingkat selesai' : null,
    ],
];
?>

<div class="cc-page">
    <div class="container-fluid px-3 px-lg-4">

        <!-- ── Header halaman ─────────────────────────────────── -->
        <div class="cc-page__header">
            <div>
                <h1>Dashboard</h1>
                <p class="text-muted-cc mb-0">
                    Selamat datang kembali,
                    <strong><?= esc(explode(' ', (string) session()->get('nama'))[0]) ?></strong>.
                    Berikut ringkasan pengaduan hari ini.
                </p>
            </div>
            <a class="btn btn-primary" href="<?= site_url('admin/laporan') ?>">
                <i class="bi bi-card-list" aria-hidden="true"></i>
                Semua Laporan
            </a>
        </div>

        <?php
        $flashSuccess = session()->getFlashdata('success');
        $flashError   = session()->getFlashdata('error');
        ?>
        <?= $flashSuccess ? cc_alert('success', $flashSuccess) : '' ?>
        <?= $flashError   ? cc_alert('error',   $flashError)   : '' ?>

        <!-- Alert laporan menunggu -->
        <?php if ($stats['menunggu'] > 0): ?>
            <div class="cc-alert cc-alert--warning mb-4" role="status">
                <i class="bi bi-exclamation-circle-fill cc-alert__icon" aria-hidden="true"></i>
                <div>
                    <span class="visually-hidden">Perhatian: </span>
                    <p>
                        <strong><?= (int) $stats['menunggu'] ?> laporan</strong> menunggu untuk ditinjau.
                        <a href="<?= site_url('admin/laporan?status=menunggu') ?>" class="fw-semibold">
                            Tinjau sekarang <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Alert menunggu verifikasi -->
        <?php if (($stats['menunggu_verifikasi'] ?? 0) > 0): ?>
            <div class="cc-alert cc-alert--warning mb-5" role="status">
                <i class="bi bi-hourglass-split cc-alert__icon" aria-hidden="true"></i>
                <div>
                    <span class="visually-hidden">Perhatian: </span>
                    <p>
                        <strong><?= (int) $stats['menunggu_verifikasi'] ?> pengajuan</strong>
                        petugas menunggu verifikasi Anda.
                        <a href="<?= site_url('admin/laporan?status=menunggu_verifikasi') ?>" class="fw-semibold">
                            Verifikasi sekarang <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <!-- ── Kartu statistik ────────────────────────────────── -->
        <section aria-labelledby="judul-ringkasan" class="mb-5">
            <h2 id="judul-ringkasan" class="cc-section-label">Ringkasan Laporan</h2>
            <ul class="list-unstyled row g-3 mb-0">
                <?php foreach ($cards as $card): ?>
                    <li class="col-6 col-xl-3">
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

        <!-- ── Progress bar + distribusi ─────────────────────── -->
        <?php if ($stats['total'] > 0): ?>
        <?php
            $pctSelesai  = $tingkatSelesai;
            $pctDiproses = (int) round($stats['diproses'] / $stats['total'] * 100);
            $pctMenunggu = (int) round($stats['menunggu'] / $stats['total'] * 100);
        ?>
        <section aria-labelledby="judul-progress" class="mb-5">
            <div class="cc-progress-card">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 id="judul-progress" class="cc-section-label mb-0">Tingkat Penyelesaian</h2>
                    <span class="cc-caption fw-semibold" style="color:var(--cc-text);">
                        <?= $pctSelesai ?>% dari <?= (int) $stats['total'] ?> laporan selesai
                    </span>
                </div>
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

        <!-- ── Grafik + statistik distribusi ─────────────────── -->
        <div class="row g-4 mb-5">

            <!-- Laporan per kategori -->
            <div class="col-xl-7">
                <section class="cc-admin-panel" aria-labelledby="judul-grafik">
                    <div class="cc-admin-panel__header">
                        <div>
                            <h2 id="judul-grafik" class="cc-section-label mb-0">Laporan per Kategori</h2>
                            <p class="cc-caption mb-0">Jumlah laporan berdasarkan kategori fasilitas.</p>
                        </div>
                        <a class="btn btn-outline-primary btn-sm" href="<?= site_url('admin/statistik') ?>">
                            <i class="bi bi-bar-chart-line" aria-hidden="true"></i>
                            Detail Statistik
                        </a>
                    </div>

                    <?php if ($perKategori === []): ?>
                        <p class="cc-caption mt-3 mb-0" style="color:var(--cc-text-muted);">Belum ada data.</p>
                    <?php else: ?>
                        <ul class="cc-bars mt-4">
                            <?php foreach ($perKategori as $item): ?>
                                <?php
                                $persen = (int) round($item['jumlah'] / $maxKategori * 100);
                                if ($item['jumlah'] > 0 && $persen < 4) { $persen = 4; }
                                ?>
                                <li class="cc-bars__row">
                                    <span class="cc-bars__label"><?= esc($item['nama']) ?></span>
                                    <span class="cc-bars__track" aria-hidden="true">
                                        <span class="cc-bars__fill" style="width:<?= $persen ?>%;"></span>
                                    </span>
                                    <span class="cc-bars__value">
                                        <?= (int) $item['jumlah'] ?><span class="visually-hidden"> laporan</span>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <details class="cc-details mt-3">
                            <summary>
                                <i class="bi bi-table" aria-hidden="true"></i>
                                Lihat dalam bentuk tabel
                            </summary>
                            <div class="table-responsive mt-2">
                                <table class="table cc-table">
                                    <caption class="visually-hidden">Jumlah laporan per kategori fasilitas</caption>
                                    <thead>
                                        <tr>
                                            <th scope="col">Kategori</th>
                                            <th scope="col" class="text-end">Jumlah</th>
                                            <th scope="col" class="text-end">Persentase</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($perKategori as $item): ?>
                                            <tr>
                                                <th scope="row" class="fw-normal"><?= esc($item['nama']) ?></th>
                                                <td class="text-end"><?= (int) $item['jumlah'] ?></td>
                                                <td class="text-end">
                                                    <?= $stats['total'] > 0
                                                        ? (int) round($item['jumlah'] / $stats['total'] * 100)
                                                        : 0 ?>%
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </details>
                    <?php endif; ?>
                </section>
            </div>

            <!-- Distribusi status -->
            <div class="col-xl-5">
                <section class="cc-admin-panel" aria-labelledby="judul-distribusi">
                    <div class="cc-admin-panel__header mb-4">
                        <div>
                            <h2 id="judul-distribusi" class="cc-section-label mb-0">Distribusi Status</h2>
                            <p class="cc-caption mb-0">Proporsi status seluruh laporan.</p>
                        </div>
                    </div>

                    <ul class="cc-status-list">
                        <?php foreach ($distribusi as $item): ?>
                            <li>
                                <div class="d-flex align-items-center gap-2">
                                    <?= cc_status_badge($item['status']) ?>
                                </div>
                                <div class="text-end">
                                    <span class="cc-status-list__count"><?= (int) $item['jumlah'] ?></span>
                                    <span class="cc-caption ms-1" style="color:var(--cc-text-muted);">
                                        <?= (int) $item['persen'] ?>%
                                    </span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <p class="cc-caption mt-4 mb-0" style="color:var(--cc-text-subtle);">
                        Persentase dibulatkan; total bisa sedikit berbeda dari 100%.
                    </p>
                </section>
            </div>

        </div>

        <!-- ── Laporan terbaru ───────────────────────────────── -->
        <section aria-labelledby="judul-terbaru">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 id="judul-terbaru" class="cc-section-label mb-0">Laporan Terbaru</h2>
                <a class="cc-caption fw-semibold d-flex align-items-center gap-1"
                   href="<?= site_url('admin/laporan') ?>">
                    Lihat semua
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="cc-panel">
                <?php if ($latest === []): ?>
                    <div class="cc-empty">
                        <i class="bi bi-inbox cc-empty__icon" aria-hidden="true"></i>
                        <h3 class="mt-2 mb-1">Belum ada laporan masuk</h3>
                        <p class="cc-caption mb-0">Laporan dari mahasiswa akan muncul di sini.</p>
                    </div>
                <?php else: ?>
                    <?= $this->setVar('reports', $latest)
                             ->setVar('caption', 'Lima laporan terbaru dari mahasiswa')
                             ->include('partials/admin_report_table') ?>
                <?php endif; ?>
            </div>
        </section>

    </div>
</div>

<?= $this->endSection() ?>
