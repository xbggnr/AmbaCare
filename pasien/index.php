<?php

require_once __DIR__ . '/../app/bootstrap.php';

$user = require_login();

$q = get_str('q');
$page = max(1, get_int('page', 1));

$where = '1 = 1';
$params = [];

if ($q !== '') {
    $pattern = like($q);
    $where = "(nama LIKE ? OR nik LIKE ? OR no_hp LIKE ? OR CONCAT('RM-', LPAD(id, 6, '0')) LIKE ?)";
    $params = [$pattern, $pattern, $pattern, $pattern];
}

$countSql = "SELECT COUNT(*) FROM pasien WHERE {$where}";
$dataSql = "SELECT id, nik, nama, tanggal_lahir, jenis_kelamin, no_hp FROM pasien WHERE {$where} ORDER BY id ASC";
$pager = paginate($countSql, $dataSql, $params, $page, 10);

$layoutMode = 'app';
$pageTitle = 'Daftar pasien - ' . APP_NAME;
$activeNav = 'pasien';
$breadcrumbs = [['label' => 'Ruang kerja', 'url' => 'dashboard.php'], ['label' => 'Pasien']];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Daftar pasien</h1>
        <p class="text-muted small mb-0">Cari, lihat, dan perbarui data pasien klinik.</p>
    </div>
    <a href="<?= e(url('pasien/form.php')) ?>" class="btn btn-primary fw-semibold">+ Tambah pasien</a>
</div>

<div class="card ambacare-card mb-3">
    <div class="card-body p-3">
        <form method="get" action="<?= e(url('pasien/index.php')) ?>" class="row g-2 align-items-center">
            <div class="col-12 col-md">
                <input type="search"
                       class="form-control"
                       name="q"
                       value="<?= e($q) ?>"
                       placeholder="Cari nama, NIK, No. RM, atau no. HP">
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary px-3 fw-semibold">Cari</button>
                <a href="<?= e(url('pasien/index.php')) ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card ambacare-card overflow-hidden">
    <div class="small text-muted d-md-none px-3 pt-2">Geser tabel untuk melihat kolom lain →</div>
    <div class="table-responsive">
        <table class="table ambacare-table mb-0">
            <thead>
                <tr>
                    <th>No. RM</th>
                    <th>Nama pasien</th>
                    <th>NIK</th>
                    <th>Umur</th>
                    <th>JK</th>
                    <th>No. HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pager['rows'])): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada data pasien yang cocok.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pager['rows'] as $row): ?>
                        <?php $rm = no_rm((int) $row['id']); ?>
                        <tr>
                            <td class="fw-semibold text-navy text-nowrap"><?= e($rm) ?></td>
                            <td class="fw-medium"><?= e($row['nama']) ?></td>
                            <td class="text-muted"><?= e($row['nik']) ?></td>
                            <td class="text-muted"><?= e(hitung_umur($row['tanggal_lahir'])) ?></td>
                            <td class="text-muted"><?= e($row['jenis_kelamin']) ?></td>
                            <td class="text-muted"><?= e($row['no_hp']) ?></td>
                            <td class="text-nowrap">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <a href="<?= e(url('pasien/detail.php?id=' . (int) $row['id'])) ?>" class="ambacare-action-link">Detail</a>
                                    <a href="<?= e(url('pasien/form.php?id=' . (int) $row['id'])) ?>" class="ambacare-action-link">Edit</a>
                                    <?php if (is_admin()): ?>
                                        <button type="button"
                                                class="ambacare-action-danger"
                                                data-confirm-url="<?= e(url('pasien/delete.php?id=' . (int) $row['id'])) ?>"
                                                data-confirm-title="Hapus pasien?"
                                                data-confirm-message="Hapus <?= e($row['nama']) ?> (<?= e($rm) ?>) dari daftar pasien? Data yang dihapus tidak dapat dikembalikan.">
                                            Hapus
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?= render_pagination($pager, 'pasien/index.php', ['q' => $q], 'pasien') ?>
</div>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
