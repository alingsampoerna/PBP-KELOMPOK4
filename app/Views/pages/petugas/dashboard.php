<?= $this->extend('layouts/officer') ?>

<?= $this->section('content') ?>
<?php
$cards = [
    [
        'label'    => 'Total Tugas',
        'value'    => $stats['total'],
        'icon'     => 'bi-clipboard2-check-fill',
        'modifier' => 'total',
        'note'     => null,
    ],
    [
        'label'    => 'Dalam Proses',
        'value'    => $stats['diproses'],
        'icon'     => 'bi-gear-fill',
        'modifier' => 'processing',
        'note'     => $stats['diproses'] > 0 ? 'Sedang dikerjakan' : null,
    ],
    [
        'label'    => 'Menunggu Verifikasi',
        'value'    => $stats['menunggu_verifikasi'],
        'icon'     => 'bi-hourglass-split',
        'modifier' => 'waiting',
        'note'     => $stats['menunggu_verifikasi'] > 0 ? 'Menunggu admin' : null,
    ],
    [
        'label'    => 'Pekerjaan Selesai',
        'value'    => $stats['selesai'],
        'icon'     => 'bi-check-circle-fill',
        'modifier' => 'done',
        'note'     => $stats['total'] > 0
            ? (int) round($stats['selesai'] / $stats['total'] * 100) . '% tingkat selesai'
            : null,
    ],
];
?>

<div class="cc-page">
    <div class="container-fluid px-3 px-lg-4">

        <!-- ── Header ─────────────────────────────────────────── -->
        <div class="cc-page__header">
            <div>
                <h1>Dashboard</h1>
                <p class="text-muted-cc mb-0">
                    Halo, <strong><?= esc($namaDepan) ?></strong>. Berikut ringkasan tugas Anda hari ini.
                </p>
            </div>
            <a class="btn btn-primary" href="<?= site_url('petugas/tugas') ?>">
                <i class="bi bi-clipboard2-check-fill" aria-hidden="true"></i>
                Lihat Semua Tugas
            </a>
        </div>

        <?php $flash = session()->getFlashdata('success'); ?>
        <?= $flash ? cc_alert('success', $flash) : '' ?>
        <?php $flashErr = session()->getFlashdata('error'); ?>
        <?= $flashErr ? cc_alert('error', $flashErr) : '' ?>

        <?php if ($officer === null): ?>
            <div class="cc-alert cc-alert--warning mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill cc-alert__icon" aria-hidden="true"></i>
                <div>
                    <strong>Profil petugas belum tersedia.</strong>
                    Hubungi administrator untuk menghubungkan akun Anda dengan profil petugas.
                </div>
            </div>
        <?php endif; ?>

        <?php if ($stats['menunggu_verifikasi'] > 0): ?>
            <div class="cc-alert cc-alert--warning mb-4" role="status">
                <i class="bi bi-hourglass-split cc-alert__icon" aria-hidden="true"></i>
                <div>
                    <strong><?= (int) $stats['menunggu_verifikasi'] ?> pengajuan</strong> menunggu verifikasi admin.
                </div>
            </div>
        <?php endif; ?>

        <!-- ── Kartu statistik ────────────────────────────────── -->
        <section aria-labelledby="judul-ringkasan" class="mb-5">
            <h2 id="judul-ringkasan" class="cc-section-label">Ringkasan Pekerjaan</h2>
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
                                <?php if (! empty($card['note'])): ?>
                                    <p class="cc-stat__note"><?= esc($card['note']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <!-- ── Aksi cepat ─────────────────────────────────────── -->
        <section aria-labelledby="judul-aksi" class="mb-5">
            <h2 id="judul-aksi" class="cc-section-label">Aksi Cepat</h2>
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <a class="cc-quick-action" href="<?= site_url('petugas/tugas/diproses') ?>">
                        <span class="cc-quick-action__icon cc-quick-action__icon--primary">
                            <i class="bi bi-gear-fill" aria-hidden="true"></i>
                        </span>
                        <span class="cc-quick-action__label">Dalam Proses</span>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a class="cc-quick-action" href="<?= site_url('petugas/tugas/menunggu-verifikasi') ?>">
                        <span class="cc-quick-action__icon cc-quick-action__icon--warning">
                            <i class="bi bi-hourglass-split" aria-hidden="true"></i>
                        </span>
                        <span class="cc-quick-action__label">Menunggu Verifikasi</span>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a class="cc-quick-action" href="<?= site_url('petugas/riwayat') ?>">
                        <span class="cc-quick-action__icon cc-quick-action__icon--accent">
                            <i class="bi bi-clock-history" aria-hidden="true"></i>
                        </span>
                        <span class="cc-quick-action__label">Riwayat</span>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a class="cc-quick-action" href="<?= site_url('petugas/profil') ?>">
                        <span class="cc-quick-action__icon cc-quick-action__icon--neutral">
                            <i class="bi bi-person-circle" aria-hidden="true"></i>
                        </span>
                        <span class="cc-quick-action__label">Profil Saya</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- ── Tugas terbaru ──────────────────────────────────── -->
        <section aria-labelledby="judul-terbaru">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 id="judul-terbaru" class="cc-section-label mb-0">Tugas Terbaru</h2>
                <?php if ($latest !== []): ?>
                    <a class="cc-caption fw-semibold d-flex align-items-center gap-1"
                       href="<?= site_url('petugas/tugas') ?>">
                        Lihat semua <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
            </div>

            <div class="cc-panel">
                <?php if ($latest === []): ?>
                    <div class="cc-empty">
                        <i class="bi bi-clipboard2 cc-empty__icon" aria-hidden="true"></i>
                        <h3 class="mt-2 mb-1">Belum ada tugas</h3>
                        <p class="cc-caption mb-0">Tugas yang diberikan admin akan muncul di sini.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table cc-table">
                            <caption class="visually-hidden">Lima tugas terbaru Anda</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Laporan</th>
                                    <th scope="col">Lokasi</th>
                                    <th scope="col">Tanggal Tugas</th>
                                    <th scope="col">Status</th>
                                    <th scope="col"><span class="visually-hidden">Aksi</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($latest as $item): ?>
                                    <tr>
                                        <th scope="row" class="fw-semibold">
                                            <?= esc(mb_strimwidth($item['judul'], 0, 50, '…')) ?>
                                            <div class="cc-caption" style="color:var(--cc-text-muted);font-weight:400;">
                                                <?= esc($item['kategori']) ?>
                                            </div>
                                        </th>
                                        <td class="cc-caption">
                                            <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                            <?= esc(mb_strimwidth($item['lokasi'], 0, 40, '…')) ?>
                                        </td>
                                        <td class="cc-caption">
                                            <?= cc_date_id($item['tanggal_tugas'] ?? $item['created_at']) ?>
                                        </td>
                                        <td><?= cc_status_badge($item['status']) ?></td>
                                        <td>
                                            <a class="btn btn-outline-primary btn-sm"
                                               href="<?= site_url('petugas/tugas/' . (int) $item['id']) ?>">
                                                <i class="bi bi-eye" aria-hidden="true"></i>
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </section>

    </div>
</div>

<?= $this->endSection() ?>
