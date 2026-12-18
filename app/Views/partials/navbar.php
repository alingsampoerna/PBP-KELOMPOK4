<header>
    <nav class="navbar navbar-expand-lg cc-navbar" id="cc-navbar-main" aria-label="Navigasi utama">
        <div class="container">

            
            <a class="navbar-brand" href="<?= base_url('/') ?>">
                <span class="cc-brand-icon" aria-hidden="true">
                    <i class="bi bi-building-fill"></i>
                </span>
                <span><?= esc(cc_app_name()) ?></span>
            </a>

            
            <button class="navbar-toggler border-0 p-2" type="button"
                    data-bs-toggle="collapse" data-bs-target="#menu-utama"
                    aria-controls="menu-utama" aria-expanded="false"
                    aria-label="Buka atau tutup menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            
            <div class="collapse navbar-collapse" id="menu-utama">
                <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/') ?>"
                           <?= ($activeNav ?? '') === 'beranda' ? 'aria-current="page"' : '' ?>>
                            Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/#cara-kerja') ?>">
                            Cara Kerja
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/#fitur') ?>">
                            Fitur
                        </a>
                    </li>
                </ul>

                <?php $dashboardUrl = cc_dashboard_url(); ?>

                <ul class="navbar-nav align-items-lg-center gap-lg-1 ms-lg-auto mt-2 mt-lg-0">
                    <?php if ($dashboardUrl !== null): ?>
                        <li class="nav-item d-grid d-lg-block">
                            <a class="btn btn-primary" href="<?= $dashboardUrl ?>">
                                <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item d-grid d-lg-block">
                            <form action="<?= site_url('logout') ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-outline-primary w-100">
                                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                    Keluar
                                </button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li class="nav-item d-grid d-lg-block">
                            <a class="btn btn-outline-primary" href="<?= site_url('login') ?>"
                               <?= ($activeNav ?? '') === 'login' ? 'aria-current="page"' : '' ?>>
                                Masuk
                            </a>
                        </li>
                        <li class="nav-item d-grid d-lg-block">
                            <a class="btn btn-primary" href="<?= site_url('register') ?>"
                               <?= ($activeNav ?? '') === 'register' ? 'aria-current="page"' : '' ?>>
                                Daftar Gratis
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

        </div>
    </nav>
</header>
