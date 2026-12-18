<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$role = cc_user_role();
?>

<!-- =====================================================
     HERO
     ===================================================== -->
<section class="cc-hero" id="beranda" aria-labelledby="judul-hero">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Kolom kiri: teks + CTA -->
            <div class="col-lg-6" data-cc-anim="fade-up">

                <span class="cc-eyebrow">
                    <i class="bi bi-stars" aria-hidden="true"></i>
                    Pelaporan Fasilitas Kampus
                </span>

                <h1 id="judul-hero" class="cc-hero__title mt-2">
                    Laporkan kerusakan,<br>
                    <span class="cc-text-gradient">pantau sampai selesai.</span>
                </h1>

                <p class="cc-hero__lead mt-4">
                    <?= esc(cc_app_name()) ?> membantu mahasiswa melaporkan fasilitas yang
                    rusak secara cepat, transparan, dan terdokumentasi — sehingga pihak
                    kampus dapat menindaklanjutinya lebih terorganisir.
                </p>

                <!-- Trust bar -->
                <ul class="list-unstyled d-flex flex-wrap gap-3 mt-4 mb-0 cc-trust-bar">
                    <li class="d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check-fill text-success" aria-hidden="true"></i>
                        <span class="cc-caption">Aman &amp; terenkripsi</span>
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <i class="bi bi-clock-fill" style="color:var(--cc-primary);" aria-hidden="true"></i>
                        <span class="cc-caption">Respon cepat</span>
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <i class="bi bi-graph-up-arrow" style="color:var(--cc-accent);" aria-hidden="true"></i>
                        <span class="cc-caption">Terlacak real-time</span>
                    </li>
                </ul>

                <!-- CTA buttons -->
                <div class="d-flex flex-column flex-sm-row gap-3 mt-5">
                    <?php if ($role === 'admin'): ?>
                        <a class="btn btn-primary btn-lg" href="<?= site_url('admin/dashboard') ?>">
                            <i class="bi bi-speedometer2" aria-hidden="true"></i>
                            Buka Dashboard Admin
                        </a>
                    <?php elseif ($role === 'mahasiswa'): ?>
                        <a class="btn btn-primary btn-lg" href="<?= site_url('mahasiswa/laporan/baru') ?>">
                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                            Buat Laporan
                        </a>
                        <a class="btn btn-outline-primary btn-lg" href="<?= site_url('mahasiswa/dashboard') ?>">
                            <i class="bi bi-grid-1x2" aria-hidden="true"></i>
                            Dashboard Saya
                        </a>
                    <?php else: ?>
                        <a class="btn btn-primary btn-lg" href="<?= site_url('register') ?>">
                            <i class="bi bi-person-plus-fill" aria-hidden="true"></i>
                            Daftar Gratis
                        </a>
                        <a class="btn btn-outline-primary btn-lg" href="<?= site_url('login') ?>">
                            Masuk
                        </a>
                    <?php endif; ?>
                </div>

            </div>

            <!-- Kolom kanan: mock card aplikasi -->
            <div class="col-lg-6" aria-hidden="true" data-cc-anim="fade-up" data-cc-anim-delay="150">

                <div class="cc-mock-wrap">

                    <!-- Card utama -->
                    <div class="cc-mock cc-mock--main">
                        <div class="cc-mock__header">
                            <div class="cc-mock__dot cc-mock__dot--red"></div>
                            <div class="cc-mock__dot cc-mock__dot--yellow"></div>
                            <div class="cc-mock__dot cc-mock__dot--green"></div>
                            <span class="cc-mock__label ms-2">Detail Laporan</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-start gap-3 mt-3">
                            <div>
                                <p class="cc-caption mb-1" style="color:var(--cc-text-subtle);">CC-0042</p>
                                <p class="fw-bold mb-1" style="font-size:1rem;line-height:1.3;">
                                    AC tidak dingin di ruang 204
                                </p>
                                <p class="cc-caption mb-0">
                                    <i class="bi bi-geo-alt-fill" style="color:var(--cc-primary);"></i>
                                    Gedung A, Lantai 2
                                </p>
                            </div>
                            <span class="cc-badge cc-badge--processing flex-shrink-0">
                                <i class="bi bi-gear-fill"></i> Diproses
                            </span>
                        </div>

                        <!-- Timeline mini -->
                        <div class="cc-mock__divider"></div>
                        <p class="cc-caption fw-semibold mb-2" style="color:var(--cc-text-muted);">Riwayat Status</p>
                        <ul class="cc-mock__timeline">
                            <li>
                                <span class="cc-mock__tl-dot cc-mock__tl-dot--done"></span>
                                <span class="cc-mock__tl-text">
                                    <span class="fw-semibold">Laporan dikirim</span>
                                    <span class="cc-caption" style="color:var(--cc-text-subtle);">12 Nov 2026, 09:14</span>
                                </span>
                            </li>
                            <li>
                                <span class="cc-mock__tl-dot cc-mock__tl-dot--done"></span>
                                <span class="cc-mock__tl-text">
                                    <span class="fw-semibold">Petugas ditugaskan</span>
                                    <span class="cc-caption" style="color:var(--cc-text-subtle);">12 Nov 2026, 11:30</span>
                                </span>
                            </li>
                            <li class="cc-mock__tl-pending">
                                <span class="cc-mock__tl-dot cc-mock__tl-dot--pending"></span>
                                <span class="cc-mock__tl-text">
                                    <span style="color:var(--cc-text-subtle);">Menunggu penyelesaian…</span>
                                </span>
                            </li>
                        </ul>
                    </div>

                    <!-- Card badge mengambang: stat selesai -->
                    <div class="cc-mock-badge cc-mock-badge--tl">
                        <i class="bi bi-check-circle-fill" style="color:var(--cc-success);font-size:1.25rem;"></i>
                        <div>
                            <p class="mb-0 fw-bold" style="font-size:1.125rem;line-height:1;">24</p>
                            <p class="mb-0 cc-caption" style="color:var(--cc-text-muted);">Selesai bulan ini</p>
                        </div>
                    </div>

                    <!-- Card badge mengambang: stat menunggu -->
                    <div class="cc-mock-badge cc-mock-badge--br">
                        <i class="bi bi-lightning-charge-fill" style="color:var(--cc-warning);font-size:1.125rem;"></i>
                        <div>
                            <p class="mb-0 fw-bold" style="font-size:1.125rem;line-height:1;">3</p>
                            <p class="mb-0 cc-caption" style="color:var(--cc-text-muted);">Menunggu review</p>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>


<!-- =====================================================
     CARA KERJA
     ===================================================== -->
<section class="cc-section" id="cara-kerja" aria-labelledby="judul-cara-kerja">
    <div class="container">

        <div class="text-center mb-2">
            <span class="cc-section__eyebrow">Alur Kerja</span>
        </div>
        <h2 id="judul-cara-kerja" class="text-center mb-2">Cara Kerja</h2>
        <p class="cc-section__intro text-center mx-auto">
            Tiga langkah sederhana dari laporan masuk sampai masalah teratasi.
        </p>

        <div class="cc-steps">

            <div class="cc-step" data-cc-anim="fade-up">
                <div class="cc-step__number" aria-hidden="true">1</div>
                <div class="cc-card cc-card--hoverable">
                    <div class="cc-step__icon">
                        <i class="bi bi-camera-fill" aria-hidden="true"></i>
                    </div>
                    <h3 class="mt-3 mb-2">Lapor</h3>
                    <p class="cc-caption mb-0" style="color:var(--cc-text-muted);line-height:1.6;">
                        Isi judul, kategori, lokasi, dan deskripsi kerusakan —
                        lalu unggah foto sebagai bukti pendukung.
                    </p>
                </div>
            </div>

            <div class="cc-step__connector" aria-hidden="true">
                <i class="bi bi-arrow-right"></i>
            </div>

            <div class="cc-step" data-cc-anim="fade-up" data-cc-anim-delay="100">
                <div class="cc-step__number" aria-hidden="true">2</div>
                <div class="cc-card cc-card--hoverable">
                    <div class="cc-step__icon cc-step__icon--accent">
                        <i class="bi bi-person-check-fill" aria-hidden="true"></i>
                    </div>
                    <h3 class="mt-3 mb-2">Diproses</h3>
                    <p class="cc-caption mb-0" style="color:var(--cc-text-muted);line-height:1.6;">
                        Admin meninjau laporan dan menugaskan petugas
                        yang tepat untuk menanganinya.
                    </p>
                </div>
            </div>

            <div class="cc-step__connector" aria-hidden="true">
                <i class="bi bi-arrow-right"></i>
            </div>

            <div class="cc-step" data-cc-anim="fade-up" data-cc-anim-delay="200">
                <div class="cc-step__number" aria-hidden="true">3</div>
                <div class="cc-card cc-card--hoverable">
                    <div class="cc-step__icon cc-step__icon--success">
                        <i class="bi bi-patch-check-fill" aria-hidden="true"></i>
                    </div>
                    <h3 class="mt-3 mb-2">Selesai</h3>
                    <p class="cc-caption mb-0" style="color:var(--cc-text-muted);line-height:1.6;">
                        Pantau perkembangan laporan dan terima notifikasi
                        saat masalah telah diselesaikan.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>


<!-- =====================================================
     FITUR UTAMA
     ===================================================== -->
<section class="cc-section cc-section--white" id="fitur" aria-labelledby="judul-fitur">
    <div class="container">

        <div class="text-center mb-2">
            <span class="cc-section__eyebrow">Keunggulan Platform</span>
        </div>
        <h2 id="judul-fitur" class="text-center mb-2">Fitur Utama</h2>
        <p class="cc-section__intro text-center mx-auto">
            Dirancang agar mudah dipakai mahasiswa dan efisien bagi admin kampus.
        </p>

        <div class="row g-4">

            <div class="col-md-4" data-cc-anim="fade-up">
                <div class="cc-card cc-card--hoverable h-100">
                    <span class="cc-icon" aria-hidden="true">
                        <i class="bi bi-camera-fill"></i>
                    </span>
                    <h3 class="mb-2">Lapor dengan mudah</h3>
                    <p class="mb-0" style="color:var(--cc-text-muted);font-size:.9375rem;line-height:1.65;">
                        Form singkat dengan dukungan unggah foto.
                        Bisa diisi dari desktop maupun smartphone.
                    </p>
                </div>
            </div>

            <div class="col-md-4" data-cc-anim="fade-up" data-cc-anim-delay="80">
                <div class="cc-card cc-card--hoverable h-100">
                    <span class="cc-icon cc-icon--accent" aria-hidden="true">
                        <i class="bi bi-eye-fill"></i>
                    </span>
                    <h3 class="mb-2">Status yang jelas</h3>
                    <p class="mb-0" style="color:var(--cc-text-muted);font-size:.9375rem;line-height:1.65;">
                        Ketahui apakah laporan masih menunggu, sedang diproses,
                        selesai, atau ditolak — lengkap dengan ikon dan warna.
                    </p>
                </div>
            </div>

            <div class="col-md-4" data-cc-anim="fade-up" data-cc-anim-delay="160">
                <div class="cc-card cc-card--hoverable h-100">
                    <span class="cc-icon cc-icon--success" aria-hidden="true">
                        <i class="bi bi-clock-history"></i>
                    </span>
                    <h3 class="mb-2">Riwayat lengkap</h3>
                    <p class="mb-0" style="color:var(--cc-text-muted);font-size:.9375rem;line-height:1.65;">
                        Setiap perubahan status tercatat sehingga prosesnya
                        transparan dan dapat ditelusuri kapan saja.
                    </p>
                </div>
            </div>

        </div>

        <!-- Status badge showcase -->
        <div class="cc-status-showcase mt-5" data-cc-anim="fade-up">
            <p class="cc-caption fw-semibold mb-3" style="color:var(--cc-text-muted);">
                Status laporan — menggunakan ikon, teks, dan warna agar mudah dibedakan semua pengguna:
            </p>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="cc-badge cc-badge--waiting">
                    <i class="bi bi-clock" aria-hidden="true"></i> Menunggu
                </span>
                <span class="cc-badge cc-badge--processing">
                    <i class="bi bi-gear-fill" aria-hidden="true"></i> Diproses
                </span>
                <span class="cc-badge cc-badge--done">
                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i> Selesai
                </span>
                <span class="cc-badge cc-badge--rejected">
                    <i class="bi bi-x-circle-fill" aria-hidden="true"></i> Ditolak
                </span>
            </div>
        </div>

    </div>
</section>


<!-- =====================================================
     STATISTIK / SOCIAL PROOF
     ===================================================== -->
<section class="cc-section cc-section--subtle" aria-labelledby="judul-stats">
    <div class="container">

        <h2 id="judul-stats" class="visually-hidden">Angka platform</h2>

        <div class="row g-4 text-center">
            <div class="col-6 col-md-3" data-cc-anim="fade-up">
                <div class="cc-stat-simple">
                    <p class="cc-stat-simple__value">100%</p>
                    <p class="cc-stat-simple__label">Transparan</p>
                </div>
            </div>
            <div class="col-6 col-md-3" data-cc-anim="fade-up" data-cc-anim-delay="80">
                <div class="cc-stat-simple">
                    <p class="cc-stat-simple__value">4</p>
                    <p class="cc-stat-simple__label">Status terlacak</p>
                </div>
            </div>
            <div class="col-6 col-md-3" data-cc-anim="fade-up" data-cc-anim-delay="160">
                <div class="cc-stat-simple">
                    <p class="cc-stat-simple__value">Real-time</p>
                    <p class="cc-stat-simple__label">Pembaruan status</p>
                </div>
            </div>
            <div class="col-6 col-md-3" data-cc-anim="fade-up" data-cc-anim-delay="240">
                <div class="cc-stat-simple">
                    <p class="cc-stat-simple__value">Mobile</p>
                    <p class="cc-stat-simple__label">Responsif penuh</p>
                </div>
            </div>
        </div>

    </div>
</section>


<!-- =====================================================
     CTA
     ===================================================== -->
<section class="cc-cta" aria-labelledby="judul-cta">
    <div class="container text-center">

        <div class="cc-cta__inner mx-auto">
            <span class="cc-eyebrow cc-eyebrow--light mb-3 d-inline-flex">
                <i class="bi bi-rocket-takeoff-fill" aria-hidden="true"></i>
                Mulai Sekarang
            </span>

            <h2 id="judul-cta" class="mb-3" style="color:#fff;font-size:clamp(1.5rem,3.5vw,2.25rem);">
                Temukan fasilitas yang rusak?<br>Laporkan sekarang.
            </h2>

            <p class="mb-5" style="color:rgba(255,255,255,.8);font-size:1.0625rem;max-width:34rem;margin-left:auto;margin-right:auto;">
                Daftar dengan akun mahasiswa dan buat laporan pertama Anda
                dalam hitungan menit — gratis dan mudah.
            </p>

            <?php if ($role === null): ?>
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                    <a class="btn btn-light btn-lg" href="<?= site_url('register') ?>">
                        <i class="bi bi-person-plus-fill" aria-hidden="true"></i>
                        Daftar Sekarang
                    </a>
                    <a class="btn btn-lg" href="<?= site_url('login') ?>"
                       style="color:#fff;border:2px solid rgba(255,255,255,.4);background:rgba(255,255,255,.1);">
                        Sudah punya akun? Masuk
                    </a>
                </div>
            <?php else: ?>
                <a class="btn btn-light btn-lg" href="<?= cc_dashboard_url() ?>">
                    <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i>
                    Buka Dashboard
                </a>
            <?php endif; ?>

        </div>

    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
/* Landing page: animasi masuk ringan berbasis IntersectionObserver */
(function () {
    if (!window.IntersectionObserver) { return; }

    var style = document.createElement('style');
    style.textContent = [
        '[data-cc-anim]{opacity:0;transform:translateY(20px);transition:opacity .5s ease,transform .5s ease;}',
        '[data-cc-anim].cc-visible{opacity:1;transform:none;}'
    ].join('');
    document.head.appendChild(style);

    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) { return; }
            var el    = entry.target;
            var delay = el.getAttribute('data-cc-anim-delay') || '0';
            setTimeout(function () { el.classList.add('cc-visible'); }, parseInt(delay, 10));
            io.unobserve(el);
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('[data-cc-anim]').forEach(function (el) { io.observe(el); });
}());
</script>
<?= $this->endSection() ?>
