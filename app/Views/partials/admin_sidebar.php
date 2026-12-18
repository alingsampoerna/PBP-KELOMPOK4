<?php
$activeNav    = $activeNav ?? '';
$namaPengguna = (string) session()->get('nama');
$inisial      = cc_user_initials($namaPengguna);
$pending      = cc_pending_count();

$items = [
    'dashboard'  => ['Dashboard',       'admin/dashboard',  'bi-grid-1x2-fill'],
    'laporan'    => ['Semua Laporan',   'admin/laporan',    'bi-card-list'],
    'kategori'   => ['Kelola Kategori', 'admin/kategori',   'bi-tags-fill'],
    'petugas'    => ['Kelola Petugas',  'admin/petugas',    'bi-person-gear'],
    'statistik'  => ['Statistik',       'admin/statistik',  'bi-bar-chart-line-fill'],
    'pengaturan' => ['Pengaturan',      'admin/pengaturan', 'bi-gear-fill'],
];
?>
<div class="cc-sidebar">
    <div class="cc-sidebar__inner">
        <div class="offcanvas-lg offcanvas-start cc-sidebar__panel" tabindex="-1"
             id="sidebar-admin" aria-labelledby="sidebar-admin-judul">

            
            <div class="offcanvas-header pb-0">
                <span class="visually-hidden" id="sidebar-admin-judul">Menu navigasi admin</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="offcanvas"
                        data-bs-target="#sidebar-admin" aria-label="Tutup menu"></button>
            </div>

            <div class="offcanvas-body p-0">
                <div class="cc-sidebar__content">

                    
                    <a class="cc-sidebar__brand" href="<?= site_url('admin/dashboard') ?>">
                        <span class="cc-brand-icon" aria-hidden="true">
                            <i class="bi bi-building-fill"></i>
                        </span>
                        <span><?= esc(cc_app_name()) ?></span>
                    </a>

                    
                    <div class="cc-sidebar__user">
                        <span class="cc-avatar flex-shrink-0" aria-hidden="true"><?= esc($inisial) ?></span>
                        <div class="cc-sidebar__user-info">
                            <p class="cc-sidebar__user-name"><?= esc($namaPengguna) ?></p>
                            <p class="cc-sidebar__user-role">Administrator</p>
                        </div>
                    </div>

                    
                    <nav aria-label="Navigasi admin">
                        <p class="cc-sidebar__label">Menu</p>
                        <ul class="cc-sidebar__list">
                            <?php foreach ($items as $key => [$label, $path, $icon]): ?>
                                <li>
                                    <a class="cc-sidebar__link"
                                       href="<?= site_url($path) ?>"
                                       <?= $activeNav === $key ? 'aria-current="page"' : '' ?>>
                                        <span class="cc-sidebar__link-inner">
                                            <i class="bi <?= esc($icon) ?>" aria-hidden="true"
                                               style="font-size:1rem;width:1.25rem;text-align:center;flex-shrink:0;"></i>
                                            <span><?= esc($label) ?></span>
                                        </span>
                                        <?php if ($key === 'laporan' && $pending > 0): ?>
                                            <span class="cc-badge-count" aria-label="<?= (int) $pending ?> laporan menunggu">
                                                <?= $pending > 99 ? '99+' : (int) $pending ?>
                                            </span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>

                    
                    <div class="cc-sidebar__footer">
                        <form action="<?= site_url('logout') ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-primary w-100">
                                <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                Keluar
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
