<?= $this->extend('layouts/officer') ?>

<?= $this->section('content') ?>
<?php
$success        = session()->getFlashdata('success');
$error          = session()->getFlashdata('error');
$statusTerkunci = $filterDefault['status'] ?? '';
$adaFilter      = $filter['q'] !== '' || ($statusTerkunci === '' && $filter['status'] !== '');
$awal           = $total > 0 ? (($page - 1) * $perPage) + 1 : 0;
$akhir          = min($page * $perPage, $total);
?>

<div class="cc-page">
    <div class="container-fluid px-3 px-lg-4">

        <!-- ── Header ──────────────────────────────────────── -->
        <div class="cc-page__header">
            <div>
                <h1><?= esc($judulHalaman) ?></h1>
                <p class="text-muted-cc mb-0">Tugas yang diberikan admin kepada Anda.</p>
            </div>
        </div>

        <?= $success ? cc_alert('success', $success) : '' ?>
        <?= $error   ? cc_alert('error',   $error)   : '' ?>

        <?php if ($total === 0 && ! $adaFilter): ?>

            <div class="cc-panel">
                <div class="cc-empty">
                    <i class="bi bi-clipboard2 cc-empty__icon" aria-hidden="true"></i>
                    <h2 class="h3 mt-2 mb-1">
                        <?php if ($statusTerkunci === 'diproses'): ?>
                            Tidak ada tugas yang sedang diproses
                        <?php elseif ($statusTerkunci === 'menunggu_verifikasi'): ?>
                            Tidak ada tugas yang menunggu verifikasi
                        <?php elseif ($statusTerkunci === 'selesai'): ?>
                            Belum ada riwayat pekerjaan selesai
                        <?php else: ?>
                            Belum ada tugas
                        <?php endif; ?>
                    </h2>
                    <p class="cc-caption mb-0">Tugas yang diberikan admin akan muncul di sini.</p>
                </div>
            </div>

        <?php else: ?>

            <!-- ── Filter ───────────────────────────────────── -->
            <div class="cc-filter mb-4">
                <form action="" method="get" role="search" aria-labelledby="judul-filter-tugas">
                    <h2 id="judul-filter-tugas" class="cc-section-label mb-3">
                        <i class="bi bi-funnel" aria-hidden="true"></i>
                        Cari &amp; Saring
                    </h2>

                    <div class="row g-3 align-items-end">

                        <div class="col-12 col-lg-6">
                            <label for="q" class="form-label cc-label">Cari tugas</label>
                            <div class="cc-input-with-icon">
                                <i class="bi bi-search cc-input-icon" aria-hidden="true"></i>
                                <input type="search" class="form-control cc-input-icon-pad"
                                       id="q" name="q"
                                       value="<?= esc($filter['q'], 'attr') ?>" maxlength="100"
                                       placeholder="Judul atau lokasi…">
                            </div>
                        </div>

                        <?php if ($statusTerkunci === ''): ?>
                        <div class="col-6 col-lg-3">
                            <label for="status" class="form-label cc-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Semua status</option>
                                <?php foreach ($statusList as $nilai => $label): ?>
                                    <?php if (in_array($nilai, ['diproses', 'menunggu_verifikasi', 'selesai'], true)): ?>
                                        <option value="<?= esc($nilai, 'attr') ?>"
                                                <?= $filter['status'] === $nilai ? 'selected' : '' ?>>
                                            <?= esc($label) ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>

                        <div class="col-12 col-lg-<?= $statusTerkunci === '' ? '3' : '6' ?> d-flex flex-wrap gap-2 justify-content-lg-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                Terapkan Filter
                            </button>
                            <?php if ($adaFilter): ?>
                                <a class="btn btn-outline-primary" href="?">
                                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                                    Atur Ulang
                                </a>
                            <?php endif; ?>
                        </div>

                    </div>
                </form>
            </div>

            <!-- ── Daftar tugas ───────────────────────────── -->
            <section aria-labelledby="judul-daftar">
                <h2 id="judul-daftar" class="visually-hidden">Daftar tugas</h2>

                <div class="cc-result-info">
                    <p class="cc-caption mb-0" role="status" aria-live="polite">
                        <?php if ($total === 0): ?>
                            Tidak ada tugas yang cocok dengan filter.
                        <?php else: ?>
                            Menampilkan
                            <strong><?= (int) $awal ?>&ndash;<?= (int) $akhir ?></strong>
                            dari <strong><?= (int) $total ?></strong> tugas<?= $adaFilter ? ' (hasil filter)' : '' ?>.
                        <?php endif; ?>
                    </p>
                    <?php if ($adaFilter): ?>
                        <a class="cc-caption fw-semibold d-flex align-items-center gap-1" href="?">
                            <i class="bi bi-x-circle" aria-hidden="true"></i>
                            Atur ulang filter
                        </a>
                    <?php endif; ?>
                </div>

                <div class="cc-panel">
                    <?php if ($total === 0): ?>
                        <div class="cc-empty">
                            <i class="bi bi-search cc-empty__icon" aria-hidden="true"></i>
                            <h3 class="mt-2 mb-1">Tugas tidak ditemukan</h3>
                            <p class="cc-caption mb-4">Coba ubah kata kunci atau filter yang digunakan.</p>
                            <a class="btn btn-outline-primary" href="?">
                                <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                                Atur ulang filter
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table cc-table">
                                <caption class="visually-hidden">Daftar tugas petugas</caption>
                                <thead>
                                    <tr>
                                        <th scope="col">Laporan</th>
                                        <th scope="col">Lokasi</th>
                                        <th scope="col">Pelapor</th>
                                        <th scope="col">Tanggal Tugas</th>
                                        <th scope="col">Status</th>
                                        <th scope="col"><span class="visually-hidden">Aksi</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reports as $item): ?>
                                        <tr class="cc-table__row">
                                            <td style="max-width:22rem;">
                                                <p class="cc-table__title">
                                                    <?= esc(mb_strimwidth($item['judul'], 0, 60, '…')) ?>
                                                </p>
                                                <p class="cc-table__sub">
                                                    <span class="cc-table__pill"><?= esc($item['kategori']) ?></span>
                                                </p>
                                            </td>
                                            <td class="cc-table__date">
                                                <i class="bi bi-geo-alt text-muted me-1" aria-hidden="true"></i>
                                                <?= esc(mb_strimwidth($item['lokasi'], 0, 35, '…')) ?>
                                            </td>
                                            <td class="cc-table__date">
                                                <?= esc($item['pelapor']) ?>
                                                <?php if (! empty($item['nim'])): ?>
                                                    <span class="d-block cc-caption" style="color:var(--cc-text-subtle);">
                                                        <?= esc($item['nim']) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="cc-table__date">
                                                <time datetime="<?= esc(date('Y-m-d', strtotime($item['tanggal_tugas'] ?? $item['created_at'])), 'attr') ?>">
                                                    <?= esc(cc_date_id($item['tanggal_tugas'] ?? $item['created_at'])) ?>
                                                </time>
                                            </td>
                                            <td><?= cc_status_badge($item['status']) ?></td>
                                            <td class="text-end">
                                                <a class="btn btn-outline-primary btn-sm"
                                                   href="<?= site_url('petugas/tugas/' . (int) $item['id']) ?>">
                                                    Lihat
                                                    <span class="visually-hidden"> detail tugas <?= esc($item['judul']) ?></span>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if ($totalPages > 1): ?>
                            <div class="mt-5">
                                <?php
                                $q = $filter['q'] !== '' ? '&q=' . urlencode($filter['q']) : '';
                                $s = ($statusTerkunci === '' && $filter['status'] !== '') ? '&status=' . urlencode($filter['status']) : '';
                                ?>
                                <?= $this->setVar('page',       $page)
                                         ->setVar('totalPages', $totalPages)
                                         ->setVar('query',      array_filter($filter))
                                         ->setVar('baseUrl',    current_url())
                                         ->include('partials/pagination') ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

            </section>

        <?php endif; ?>

    </div>
</div>

<?= $this->endSection() ?>
