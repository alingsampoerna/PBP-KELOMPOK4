<footer class="cc-footer-app" aria-label="Footer aplikasi">
    <div class="container-fluid px-3 px-lg-4">
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
            <p class="mb-0 cc-caption" style="color:var(--cc-text-muted);">
                &copy; <?= date('Y') ?>
                <a href="<?= base_url('/') ?>" class="fw-semibold text-decoration-none"
                   style="color:var(--cc-primary);"><?= esc(cc_app_name()) ?></a>
            </p>
            <p class="mb-0 cc-caption" style="color:var(--cc-text-subtle);">
                Sistem Pelaporan Fasilitas Kampus
            </p>
        </div>
    </div>
</footer>
