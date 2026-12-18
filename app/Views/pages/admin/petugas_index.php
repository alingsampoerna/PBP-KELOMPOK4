<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$success = session()->getFlashdata('success');
$error   = session()->getFlashdata('error');
?>

<div class="cc-page">
    <div class="container-fluid px-3 px-lg-4">

        <!-- ── Header ──────────────────────────────────────── -->
        <div class="cc-page__header">
            <div>
                <h1>Kelola Petugas</h1>
                <p class="text-muted-cc mb-0">
                    Petugas yang dapat ditugaskan untuk menangani laporan.
                </p>
            </div>
            <a class="btn btn-primary" href="<?= site_url('admin/petugas/baru') ?>">
                <i class="bi bi-plus-circle-fill" aria-hidden="true"></i>
                Tambah Petugas
            </a>
        </div>

        <?= $success ? cc_alert('success', $success) : '' ?>
        <?= $error   ? cc_alert('error',   $error)   : '' ?>

        <div class="cc-panel">
            <?php if ($items === []): ?>
                <div class="cc-empty">
                    <i class="bi bi-person-gear cc-empty__icon" aria-hidden="true"></i>
                    <h2 class="h3 mt-2 mb-1">Belum ada petugas</h2>
                    <p class="cc-caption mb-4">Tambahkan petugas agar laporan dapat ditugaskan.</p>
                    <a class="btn btn-primary" href="<?= site_url('admin/petugas/baru') ?>">
                        <i class="bi bi-plus-circle-fill" aria-hidden="true"></i>
                        Tambah Petugas
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table cc-table">
                        <caption class="visually-hidden">Daftar petugas</caption>
                        <thead>
                            <tr>
                                <th scope="col">Petugas</th>
                                <th scope="col">Bidang</th>
                                <th scope="col">Kontak</th>
                                <th scope="col">Email / Akun</th>
                                <th scope="col" class="text-center">Status Akun</th>
                                <th scope="col" class="text-center">Tugas Aktif</th>
                                <th scope="col" class="text-center">Total</th>
                                <th scope="col"><span class="visually-hidden">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <th scope="row">
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="cc-officer-avatar" aria-hidden="true">
                                                <?= esc(cc_user_initials($item['nama'])) ?>
                                            </span>
                                            <span class="fw-semibold"><?= esc($item['nama']) ?></span>
                                        </div>
                                    </th>
                                    <td>
                                        <span class="cc-table__pill">
                                            <?= esc($item['bidang']) ?>
                                        </span>
                                    </td>
                                    <td class="cc-caption" style="color:var(--cc-text-muted);">
                                        <i class="bi bi-telephone" aria-hidden="true"></i>
                                        <?= esc($item['kontak']) ?>
                                    </td>
                                    <td class="cc-caption">
                                        <?php if ($item['email'] !== null): ?>
                                            <i class="bi bi-envelope" aria-hidden="true"></i>
                                            <?= esc($item['email']) ?>
                                        <?php else: ?>
                                            <span style="color:var(--cc-text-subtle);">
                                                <i class="bi bi-dash-circle" aria-hidden="true"></i>
                                                Belum punya akun
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($item['user_id'] === null): ?>
                                            <span class="cc-badge cc-badge--neutral">Tanpa Akun</span>
                                        <?php elseif ((int) $item['is_active'] === 1): ?>
                                            <span class="cc-badge cc-badge--done">
                                                <i class="bi bi-check-circle-fill" aria-hidden="true"></i> Aktif
                                            </span>
                                        <?php else: ?>
                                            <span class="cc-badge cc-badge--rejected">
                                                <i class="bi bi-x-circle-fill" aria-hidden="true"></i> Nonaktif
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($item['aktif'] > 0): ?>
                                            <span class="cc-count-badge cc-count-badge--warning">
                                                <?= (int) $item['aktif'] ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="cc-caption" style="color:var(--cc-text-subtle);">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($item['total'] > 0): ?>
                                            <span class="cc-count-badge cc-count-badge--neutral">
                                                <?= (int) $item['total'] ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="cc-caption" style="color:var(--cc-text-subtle);">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="cc-row-actions">
                                            <a class="btn btn-outline-primary btn-sm"
                                               href="<?= site_url('admin/petugas/' . (int) $item['id'] . '/ubah') ?>">
                                                <i class="bi bi-pencil" aria-hidden="true"></i>
                                                Ubah
                                                <span class="visually-hidden"> petugas <?= esc($item['nama']) ?></span>
                                            </a>

                                            <?php if ($item['user_id'] !== null): ?>
                                                <!-- Tombol aktifkan / nonaktifkan -->
                                                <form action="<?= site_url('admin/petugas/' . (int) $item['id'] . '/toggle-aktif') ?>"
                                                      method="post" class="d-inline">
                                                    <?= csrf_field() ?>
                                                    <?php if ((int) $item['is_active'] === 1): ?>
                                                        <button type="submit" class="btn btn-outline-warning btn-sm"
                                                                onclick="return confirm('Nonaktifkan akun <?= esc($item['nama'], 'attr') ?>? Petugas tidak bisa login.')">
                                                            <i class="bi bi-pause-circle" aria-hidden="true"></i>
                                                            Nonaktifkan
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="submit" class="btn btn-outline-success btn-sm"
                                                                onclick="return confirm('Aktifkan kembali akun <?= esc($item['nama'], 'attr') ?>?')">
                                                            <i class="bi bi-play-circle" aria-hidden="true"></i>
                                                            Aktifkan
                                                        </button>
                                                    <?php endif; ?>
                                                </form>
                                            <?php endif; ?>

                                            <?php if ($item['total'] === 0): ?>
                                                <button type="button" class="btn btn-outline-danger btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modal-hapus"
                                                        data-action="<?= esc(site_url('admin/petugas/' . (int) $item['id'] . '/hapus'), 'attr') ?>"
                                                        data-nama="<?= esc($item['nama'], 'attr') ?>"
                                                        data-jenis="petugas">
                                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                                    Hapus
                                                    <span class="visually-hidden"> petugas <?= esc($item['nama']) ?></span>
                                                </button>
                                            <?php else: ?>
                                                <span class="cc-locked-badge"
                                                      title="Tidak dapat dihapus — pernah ditugaskan <?= (int) $item['total'] ?> laporan">
                                                    <i class="bi bi-lock-fill" aria-hidden="true"></i>
                                                    <span class="visually-hidden">
                                                        Tidak dapat dihapus
                                                    </span>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3 border-top" style="border-color:var(--cc-border)!important;">
                    <p class="cc-caption mb-0" style="color:var(--cc-text-subtle);">
                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                        <strong>Tugas Aktif</strong> = laporan berstatus Diproses saat ini.
                        Petugas yang pernah ditugaskan tidak dapat dihapus agar riwayat laporan tetap utuh.
                    </p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?= $this->include('partials/confirm_delete_modal') ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/admin-crud.js') ?>"></script>
<?= $this->endSection() ?>
