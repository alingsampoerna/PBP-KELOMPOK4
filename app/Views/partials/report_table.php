<?php
/**
 * Tabel laporan mahasiswa (layar >= md) + card list (mobile).
 * Parameter:
 *   $reports : array laporan (id, judul, kategori, lokasi, status, created_at)
 *   $caption : teks keterangan tabel untuk pembaca layar
 */
$caption = $caption ?? 'Daftar laporan';
?>


<div class="d-none d-md-block table-responsive">
    <table class="table cc-table">
        <caption class="visually-hidden"><?= esc($caption) ?></caption>
        <thead>
            <tr>
                <th scope="col">Laporan</th>
                <th scope="col">Kategori</th>
                <th scope="col">Tanggal</th>
                <th scope="col">Status</th>
                <th scope="col"><span class="visually-hidden">Aksi</span></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reports as $report): ?>
                <tr class="cc-table__row">
                    <td style="max-width:22rem;">
                        <p class="cc-table__title"><?= esc($report['judul']) ?></p>
                        <p class="cc-table__sub">
                            <i class="bi bi-geo-alt" aria-hidden="true"></i>
                            <?= esc($report['lokasi']) ?>
                        </p>
                    </td>
                    <td>
                        <span class="cc-table__pill">
                            <?= esc($report['kategori']) ?>
                        </span>
                    </td>
                    <td class="cc-table__date">
                        <time datetime="<?= esc(date('Y-m-d', strtotime($report['created_at'])), 'attr') ?>">
                            <?= esc(cc_date_id($report['created_at'])) ?>
                        </time>
                    </td>
                    <td><?= cc_status_badge($report['status']) ?></td>
                    <td class="text-end">
                        <a class="btn btn-outline-primary btn-sm"
                           href="<?= site_url('mahasiswa/laporan/' . (int) $report['id']) ?>">
                            Lihat
                            <span class="visually-hidden"> detail laporan <?= esc($report['judul']) ?></span>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>


<ul class="cc-report-list d-md-none" aria-label="<?= esc($caption) ?>">
    <?php foreach ($reports as $report): ?>
        <li class="cc-report-item">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <p class="cc-report-item__title mb-0"><?= esc($report['judul']) ?></p>
                <?= cc_status_badge($report['status']) ?>
            </div>
            <div class="cc-report-item__meta">
                <span class="cc-report-item__meta-tag">
                    <i class="bi bi-tags" aria-hidden="true"></i>
                    <?= esc($report['kategori']) ?>
                </span>
                <span class="cc-report-item__meta-tag">
                    <i class="bi bi-geo-alt" aria-hidden="true"></i>
                    <?= esc($report['lokasi']) ?>
                </span>
                <span class="cc-report-item__meta-tag">
                    <i class="bi bi-calendar3" aria-hidden="true"></i>
                    <time datetime="<?= esc(date('Y-m-d', strtotime($report['created_at'])), 'attr') ?>">
                        <?= esc(cc_date_id($report['created_at'])) ?>
                    </time>
                </span>
            </div>
            <a class="btn btn-outline-primary btn-sm"
               href="<?= site_url('mahasiswa/laporan/' . (int) $report['id']) ?>">
                <i class="bi bi-eye" aria-hidden="true"></i>
                Lihat Detail
                <span class="visually-hidden"> laporan <?= esc($report['judul']) ?></span>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
