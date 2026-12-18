<?php
$activeNav    = $activeNav ?? '';
$namaPengguna = (string) session()->get('nama');
$inisial      = cc_user_initials($namaPengguna);

// Hitung tugas baru (status diproses yang ditugaskan ke petugas ini)
$officerId    = cc_officer_id();
$tugasBaru    = 0;

if ($officerId > 0) {
    try {
        $row = \Config\Database::connect()
            ->table('reports')
            ->join('report_assignments ra', 'ra.report_id = reports.id')
            ->where('ra.officer_id', $officerId)
            ->where('reports.status', 'diproses')
            ->countAllResults();
        $tugasBaru = (int) $row;
    } catch (\Throwable $e) {
        $tugasBaru = 0;
    }
}

$items = [
    'dashboard'           => ['Dashboard',             'petugas/dashboard',                'bi-grid-1x2-fill'],
    'tugas'               => ['Tugas Saya',             'petugas/tugas',                    'bi-clipboard2-check-fill'],
    'diproses'            => ['Dalam Proses',           'petugas/tugas/diproses',           'bi-gear-fill'],
    'menunggu_verifikasi' => ['Menunggu Verifikasi',    'petugas/tugas/menunggu-verifikasi','bi-hourglass-split'],
    'riwayat'             => ['Riwayat Pekerjaan',      'petugas/riwayat',                 'bi-clock-history'],
    'profil'              => ['Profil Saya',            'petugas/profil',                   'bi-person-circle'],
];
?>
<div class="cc-sidebar">
    <div class="cc-sidebar__inner">
        <div class="offcanvas-lg offcanvas-start cc-sidebar__panel" tabindex="-1"
             id="sidebar-officer" aria-labelledby="sidebar-officer-judul">

            <div class="offcanvas-header pb-0">
                <span class="visually-hidden" id="sidebar-officer-judul">Menu navigasi petugas</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="offcanvas"
                        data-bs-target="#sidebar-officer" aria-label="Tutup menu"></button>
            </div>

            <div class="offcanvas-body p-0">
                <div class="cc-sidebar__content">

                    <!-- Brand -->
                    <a class="cc-sidebar__brand" href="<?= site_url('petugas/dashboard') ?>">
                        <span class="cc-brand-icon" aria-hidden="true">
                            <i class="bi bi-tools"></i>
                        </span>
                        <span><?= esc(cc_app_name()) ?></span>
                    </a>

                    <!-- Info pengguna -->
                    <div class="cc-sidebar__user">
                        <span class="cc-avatar flex-shrink-0" aria-hidden="true"><?= esc($inisial) ?></span>
                        <div class="cc-sidebar__user-info">
                            <p class="cc-sidebar__user-name"><?= esc($namaPengguna) ?></p>
                            <p class="cc-sidebar__user-role">Petugas</p>
                        </div>
                    </div>

                    <!-- Navigasi -->
                    <nav aria-label="Navigasi petugas">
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
                                        <?php if ($key === 'tugas' && $tugasBaru > 0): ?>
                                            <span class="cc-badge-count" aria-label="<?= (int) $tugasBaru ?> tugas aktif">
                                                <?= $tugasBaru > 99 ? '99+' : (int) $tugasBaru ?>
                                            </span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>

                    <!-- Keluar -->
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
