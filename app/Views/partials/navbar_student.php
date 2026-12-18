<?php
$activeNav = $activeNav ?? '';
$navItems  = [
    'dashboard'    => ['Dashboard',    site_url('mahasiswa/dashboard'), 'bi-grid-1x2-fill'],
    'buat-laporan' => ['Buat Laporan', site_url('mahasiswa/laporan/baru'), 'bi-plus-circle-fill'],
    'laporan-saya' => ['Laporan Saya', site_url('mahasiswa/laporan'), 'bi-card-list'],
];
$namaPengguna = (string) session()->get('nama');
$inisial      = cc_user_initials($namaPengguna);
?>
<header>
    <nav class="navbar navbar-expand-lg cc-navbar" id="cc-navbar-student" aria-label="Navigasi mahasiswa">
        <div class="container">

            
            <a class="navbar-brand" href="<?= site_url('mahasiswa/dashboard') ?>">
                <span class="cc-brand-icon" aria-hidden="true">
                    <i class="bi bi-building-fill"></i>
                </span>
                <span><?= esc(cc_app_name()) ?></span>
            </a>

            
            <button class="navbar-toggler border-0 p-2" type="button"
                    data-bs-toggle="collapse" data-bs-target="#menu-mahasiswa"
                    aria-controls="menu-mahasiswa" aria-expanded="false"
                    aria-label="Buka atau tutup menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            
            <div class="collapse navbar-collapse" id="menu-mahasiswa">

                
                <ul class="navbar-nav me-auto align-items-lg-center gap-lg-1">
                    <?php foreach ($navItems as $key => [$label, $url, $icon]): ?>
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center gap-2" href="<?= $url ?>"
                               <?= $activeNav === $key ? 'aria-current="page"' : '' ?>>
                                <i class="bi <?= esc($icon) ?> d-lg-none" aria-hidden="true"></i>
                                <?= esc($label) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                
                <ul class="navbar-nav align-items-lg-center gap-lg-1 mt-2 mt-lg-0">

                    
                    <li class="nav-item dropdown cc-nav-dropdown d-none d-lg-block">
                        <button class="btn p-0 border-0 bg-transparent d-flex align-items-center gap-2"
                                type="button"
                                id="dropdown-profil"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                aria-label="Menu akun <?= esc($namaPengguna) ?>">
                            <span class="cc-avatar" aria-hidden="true"><?= esc($inisial) ?></span>
                            <span class="fw-medium text-body d-none d-xl-inline" style="max-width:9rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                <?= esc($namaPengguna) ?>
                            </span>
                            <i class="bi bi-chevron-down text-muted" style="font-size:.75rem;" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown-profil">
                            <li>
                                <div class="px-3 py-2 border-bottom" style="border-color:var(--cc-border)!important;">
                                    <p class="mb-0 fw-semibold" style="font-size:.8125rem;"><?= esc($namaPengguna) ?></p>
                                    <p class="mb-0 text-muted" style="font-size:.75rem;">Mahasiswa</p>
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?= site_url('mahasiswa/profil') ?>"
                                   <?= $activeNav === 'profil' ? 'aria-current="page"' : '' ?>>
                                    <i class="bi bi-person-circle" aria-hidden="true"></i>
                                    Profil Saya
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?= site_url('mahasiswa/laporan/baru') ?>">
                                    <i class="bi bi-plus-circle" aria-hidden="true"></i>
                                    Buat Laporan
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="<?= site_url('logout') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                        Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>

                    
                    <li class="nav-item d-lg-none">
                        <a class="nav-link d-flex align-items-center gap-2" href="<?= site_url('mahasiswa/profil') ?>"
                           <?= $activeNav === 'profil' ? 'aria-current="page"' : '' ?>>
                            <i class="bi bi-person-circle" aria-hidden="true"></i>
                            Profil Saya
                        </a>
                    </li>
                    <li class="nav-item d-lg-none">
                        <form action="<?= site_url('logout') ?>" method="post" class="d-grid">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                Keluar
                            </button>
                        </form>
                    </li>

                </ul>
            </div>

        </div>
    </nav>
</header>
