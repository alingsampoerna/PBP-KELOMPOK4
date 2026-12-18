<?php
/**
 * Navigasi halaman.
 * Parameter:
 *   $page       : halaman aktif
 *   $totalPages : jumlah halaman
 *   $query      : filter aktif (tanpa 'page'), array
 *   $baseUrl    : alamat dasar
 */
$linkTo = static function (int $target) use ($baseUrl, $query): string {
    return $baseUrl . '?' . http_build_query(array_merge($query, ['page' => $target]));
};

$start = max(1, $page - 2);
$end   = min($totalPages, $page + 2);
?>
<nav class="cc-pagination-wrap" aria-label="Navigasi halaman laporan">

    <ul class="pagination justify-content-center mb-2">

        
        <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>">
            <?php if ($page > 1): ?>
                <a class="page-link" href="<?= esc($linkTo(1), 'attr') ?>"
                   aria-label="Halaman pertama">
                    <i class="bi bi-chevron-double-left" aria-hidden="true"></i>
                </a>
            <?php else: ?>
                <span class="page-link" aria-disabled="true" aria-label="Halaman pertama (tidak tersedia)">
                    <i class="bi bi-chevron-double-left" aria-hidden="true"></i>
                </span>
            <?php endif; ?>
        </li>

        
        <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>">
            <?php if ($page > 1): ?>
                <a class="page-link" href="<?= esc($linkTo($page - 1), 'attr') ?>"
                   aria-label="Halaman sebelumnya">
                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                </a>
            <?php else: ?>
                <span class="page-link" aria-disabled="true" aria-label="Halaman sebelumnya (tidak tersedia)">
                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                </span>
            <?php endif; ?>
        </li>

        
        <?php if ($start > 1): ?>
            <li class="page-item disabled d-none d-sm-block">
                <span class="page-link cc-page-ellipsis">…</span>
            </li>
        <?php endif; ?>

        <?php for ($n = $start; $n <= $end; $n++): ?>
            <?php if ($n === $page): ?>
                <li class="page-item active">
                    <span class="page-link" aria-current="page">
                        <span class="visually-hidden">Halaman </span><?= $n ?>
                    </span>
                </li>
            <?php else: ?>
                <li class="page-item">
                    <a class="page-link" href="<?= esc($linkTo($n), 'attr') ?>">
                        <span class="visually-hidden">Halaman </span><?= $n ?>
                    </a>
                </li>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($end < $totalPages): ?>
            <li class="page-item disabled d-none d-sm-block">
                <span class="page-link cc-page-ellipsis">…</span>
            </li>
        <?php endif; ?>

        
        <li class="page-item<?= $page >= $totalPages ? ' disabled' : '' ?>">
            <?php if ($page < $totalPages): ?>
                <a class="page-link" href="<?= esc($linkTo($page + 1), 'attr') ?>"
                   aria-label="Halaman berikutnya">
                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                </a>
            <?php else: ?>
                <span class="page-link" aria-disabled="true" aria-label="Halaman berikutnya (tidak tersedia)">
                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                </span>
            <?php endif; ?>
        </li>

        
        <li class="page-item<?= $page >= $totalPages ? ' disabled' : '' ?>">
            <?php if ($page < $totalPages): ?>
                <a class="page-link" href="<?= esc($linkTo($totalPages), 'attr') ?>"
                   aria-label="Halaman terakhir">
                    <i class="bi bi-chevron-double-right" aria-hidden="true"></i>
                </a>
            <?php else: ?>
                <span class="page-link" aria-disabled="true" aria-label="Halaman terakhir (tidak tersedia)">
                    <i class="bi bi-chevron-double-right" aria-hidden="true"></i>
                </span>
            <?php endif; ?>
        </li>

    </ul>

    <p class="cc-caption text-center mb-0" aria-live="polite">
        Halaman <strong><?= (int) $page ?></strong> dari <strong><?= (int) $totalPages ?></strong>
    </p>

</nav>
