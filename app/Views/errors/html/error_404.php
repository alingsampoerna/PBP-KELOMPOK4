<?php
$dashboard = function_exists('cc_dashboard_url') ? cc_dashboard_url() : null;
$appName   = function_exists('cc_app_name')      ? cc_app_name()      : 'CampusCare';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Halaman tidak ditemukan &mdash; <?= esc($appName) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/campuscare.css') ?>" rel="stylesheet">
</head>
<body style="background:var(--cc-gradient-hero,#f1f5f9);">

    <main class="cc-error" id="konten-utama">
        <div class="cc-error__card">

            <!-- Ikon dekoratif -->
            <div class="cc-error__icon" aria-hidden="true">
                <i class="bi bi-map"></i>
            </div>

            <p class="cc-error__code" aria-hidden="true">404</p>
            <h1 class="mt-2 mb-3">Halaman tidak ditemukan</h1>

            <p style="color:var(--cc-text-muted,#475569);font-size:.9375rem;line-height:1.65;margin:0 0 1.5rem;">
                Alamat yang Anda buka tidak tersedia atau sudah dipindahkan.
                Periksa kembali alamatnya, atau kembali ke halaman utama.
            </p>

            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a class="btn btn-primary" href="<?= site_url('/') ?>">
                    <i class="bi bi-house-fill" aria-hidden="true"></i>
                    Kembali ke Beranda
                </a>
                <?php if ($dashboard !== null): ?>
                    <a class="btn btn-outline-primary" href="<?= $dashboard ?>">
                        <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i>
                        Ke Dashboard
                    </a>
                <?php endif; ?>
            </div>

            <p style="margin-top:2rem;font-size:.8125rem;color:var(--cc-text-subtle,#94a3b8);">
                <?= esc($appName) ?> &mdash; Sistem Pelaporan Fasilitas Kampus
            </p>

        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
