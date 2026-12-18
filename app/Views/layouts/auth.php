<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= esc(cc_app_name()) ?> — sistem pengaduan dan pelaporan kerusakan fasilitas kampus.">
    <title><?= esc(cc_page_title($title ?? '')) ?></title>

    <!-- Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Design System CampusCare -->
    <link href="<?= base_url('assets/css/campuscare.css') ?>" rel="stylesheet">
</head>
<body class="cc-auth-body">

    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

    <main id="konten-utama" tabindex="-1">
        <?= $this->renderSection('content') ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/js/campuscare.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>

</body>
</html>
