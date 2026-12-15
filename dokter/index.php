<?php

require_once __DIR__ . '/../app/bootstrap.php';

$user = require_login();

$q = get_str('q');
$page = max(1, get_int('page', 1));

$where = '1 = 1';
$params = [];

if ($q !== '') {
    $pattern = like($q);
    $where = '(nama LIKE ? OR spesialisasi LIKE ? OR no_sip LIKE ?)';
    $params = [$pattern, $pattern, $pattern];
}

$countSql = "SELECT COUNT(*) FROM dokter WHERE {$where}";
$dataSql = "SELECT id, nama, spesialisasi, no_sip, no_hp, aktif FROM dokter WHERE {$where} ORDER BY id ASC";
$pager = paginate($countSql, $dataSql, $params, $page, 10);

$layoutMode = 'app';
$pageTitle = 'Daftar dokter - ' . APP_NAME;
$activeNav = 'dokter';
$breadcrumbs = [['label' => 'Ruang kerja', 'url' => 'dashboard.php'], ['label' => 'Dokter']];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Daftar dokter</h1>
        <p class="text-muted small mb-0">Kelola data dokter dan status praktik.</p>
    </div>
    <?php if (is_admin()): ?>
        <a href="<?= e(url('dokter/form.php')) ?>" class="btn btn-primary fw-semibold">+ Tambah dokter</a>
    <?php endif; ?>
</div>

<div class="card ambacare-card mb-3">
    <div class="card-body p-3">
        <form method="get" action="<?= e(url('dokter/index.php')) ?>" class="row g-2 align-items-center">
            <div class="col-12 col-md">
                <input type="search"
                       class="form-control"
                       name="q"
                       value="<?= e($q) ?>"
                       placeholder="Cari nama, spesialisasi, atau No. SIP">
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary px-3 fw-semibold">Cari</button>
                <a href="<?= e(url('dokter/index.php')) ?>" class="btn btn-outline-secondary">Reset</a>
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
                    <th>Nama dokter</th>
                    <th>Spesialisasi</th>
                    <th>No. SIP</th>
                    <th>No. HP</th>
                    <th>Status</th>
                    <?php if (is_admin()): ?>
                        <th>Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pager['rows'])): ?>
                    <tr>
                        <td colspan="<?= is_admin() ? '6' : '5' ?>" class="text-center text-muted py-4">Tidak ada data dokter yang cocok.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pager['rows'] as $row): ?>
                        <tr>
                            <td class="fw-medium text-navy"><?= e($row['nama']) ?></td>
                            <td class="text-muted"><?= e($row['spesialisasi']) ?></td>
                            <td class="text-muted"><?= e($row['no_sip']) ?></td>
                            <td class="text-muted"><?= e($row['no_hp']) ?></td>
                            <td>
                                <?php if ((int) $row['aktif'] === 1): ?>
                                    <span class="status-pill status-selesai">Aktif</span>
                                <?php else: ?>
                                    <span class="status-pill status-batal">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <?php if (is_admin()): ?>
                                <td class="text-nowrap">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <a href="<?= e(url('dokter/form.php?id=' . (int) $row['id'])) ?>" class="ambacare-action-link">Edit</a>
                                        <button type="button"
                                                class="ambacare-action-danger"
                                                data-confirm-url="<?= e(url('dokter/delete.php?id=' . (int) $row['id'])) ?>"
                                                data-confirm-title="Hapus dokter?"
                                                data-confirm-message="Hapus <?= e($row['nama']) ?> (<?= e($row['no_sip']) ?>) dari daftar dokter? Data yang dihapus tidak dapat dikembalikan.">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?= render_pagination($pager, 'dokter/index.php', ['q' => $q], 'dokter') ?>
</div>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
