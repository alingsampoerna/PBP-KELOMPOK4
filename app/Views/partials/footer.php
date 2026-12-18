<footer class="cc-footer" aria-label="Footer">
    <div class="container">

        <div class="row g-5">

            <!-- Brand & deskripsi -->
            <div class="col-lg-4">
                <a class="d-inline-flex align-items-center gap-2 text-decoration-none mb-3" href="<?= base_url('/') ?>">
                    <span class="cc-brand-icon" aria-hidden="true">
                        <i class="bi bi-building-fill"></i>
                    </span>
                    <span class="fw-bold fs-5" style="color:#fff;"><?= esc(cc_app_name()) ?></span>
                </a>
                <p style="color:#94A3B8;font-size:.9375rem;line-height:1.65;max-width:22rem;">
                    Sistem pengaduan dan pelaporan kerusakan fasilitas kampus —
                    transparan, cepat, dan terdokumentasi.
                </p>
            </div>

            <!-- Navigasi -->
            <div class="col-6 col-lg-2 offset-lg-2">
                <p class="cc-footer__heading">Platform</p>
                <nav aria-label="Navigasi footer platform">
                    <ul class="list-unstyled cc-footer__list">
                        <li><a href="<?= base_url('/#cara-kerja') ?>">Cara Kerja</a></li>
                        <li><a href="<?= base_url('/#fitur') ?>">Fitur</a></li>
                        <li><a href="<?= base_url('/#beranda') ?>">Beranda</a></li>
                    </ul>
                </nav>
            </div>

            <!-- Akun -->
            <div class="col-6 col-lg-2">
                <p class="cc-footer__heading">Akun</p>
                <nav aria-label="Navigasi footer akun">
                    <ul class="list-unstyled cc-footer__list">
                        <li><a href="<?= site_url('login') ?>">Masuk</a></li>
                        <li><a href="<?= site_url('register') ?>">Daftar</a></li>
                    </ul>
                </nav>
            </div>

            <!-- Status badge -->
            <div class="col-lg-2">
                <p class="cc-footer__heading">Status Laporan</p>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><span class="cc-badge cc-badge--waiting"><i class="bi bi-clock" aria-hidden="true"></i> Menunggu</span></li>
                    <li><span class="cc-badge cc-badge--processing"><i class="bi bi-gear-fill" aria-hidden="true"></i> Diproses</span></li>
                    <li><span class="cc-badge cc-badge--done"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Selesai</span></li>
                    <li><span class="cc-badge cc-badge--rejected"><i class="bi bi-x-circle-fill" aria-hidden="true"></i> Ditolak</span></li>
                </ul>
            </div>

        </div>

        <hr class="my-5" style="border-color:rgba(255,255,255,.08);">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <p class="mb-0" style="color:#64748B;font-size:.875rem;">
                &copy; <?= date('Y') ?> <?= esc(cc_app_name()) ?>. Seluruh hak dilindungi.
            </p>
            <p class="mb-0" style="color:#64748B;font-size:.875rem;">
                Dibuat dengan <i class="bi bi-heart-fill" style="color:#EF4444;" aria-label="cinta"></i>
                untuk kampus yang lebih baik.
            </p>
        </div>

    </div>
</footer>
