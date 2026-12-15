<?php

require_once __DIR__ . '/../app/bootstrap.php';

$user = require_login();

$q = get_str('q');
$tanggal = get_str('tanggal');
$status = get_str('status');
$page = max(1, get_int('page', 1));

$clauses = ['1 = 1'];
$params = [];

if ($q !== '') {
    $pattern = like($q);
    $clauses[] = "(p.nama LIKE ? OR d.nama LIKE ? OR CONCAT('RM-', LPAD(p.id, 6, '0')) LIKE ?)";
    $params[] = $pattern;
    $params[] = $pattern;
    $params[] = $pattern;
}

if ($tanggal !== '' && valid_date($tanggal)) {
    $clauses[] = 'k.tanggal = ?';
    $params[] = $tanggal;
}

if (in_array($status, ['menunggu', 'diperiksa', 'selesai', 'batal'], true)) {
    $clauses[] = 'k.status = ?';
    $params[] = $status;
}

$where = implode(' AND ', $clauses);
$countSql = "SELECT COUNT(*)
             FROM kunjungan k
             JOIN pasien p ON p.id = k.pasien_id
             JOIN jadwal_praktik j ON j.id = k.jadwal_id
             JOIN dokter d ON d.id = j.dokter_id
             WHERE {$where}";
$dataSql = "SELECT k.id, k.tanggal, k.no_antrian, k.status,
                   p.id AS pasien_id, p.nama AS nama_pasien,
                   d.nama AS nama_dokter
            FROM kunjungan k
            JOIN pasien p ON p.id = k.pasien_id
            JOIN jadwal_praktik j ON j.id = k.jadwal_id
            JOIN dokter d ON d.id = j.dokter_id
            WHERE {$where}
            ORDER BY k.tanggal DESC, k.no_antrian DESC, k.id DESC";
$pager = paginate($countSql, $dataSql, $params, $page, 10);

$layoutMode = 'app';
$pageTitle = 'Daftar kunjungan - ' . APP_NAME;
$activeNav = 'kunjungan';
$breadcrumbs = [['label' => 'Ruang kerja', 'url' => 'dashboard.php'], ['label' => 'Kunjungan']];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Daftar kunjungan</h1>
        <p class="text-muted small mb-0">Pantau status dan nomor antrian pasien.</p>
    </div>
    <a href="<?= e(url('kunjungan/form.php')) ?>" class="btn btn-primary fw-semibold">+ Daftarkan kunjungan</a>
</div>

<div class="card ambacare-card mb-3">
    <div class="card-body p-3">
        <form method="get" action="<?= e(url('kunjungan/index.php')) ?>" class="row g-2 align-items-center">
            <div class="col-12 col-md">
                <input type="search"
                       class="form-control"
                       name="q"
                       value="<?= e($q) ?>"
                       placeholder="Cari nama pasien, No. RM, atau dokter">
            </div>
            <div class="col-6 col-md-auto">
                <input type="date" class="form-control" name="tanggal" value="<?= e($tanggal) ?>" aria-label="Filter tanggal">
            </div>
            <div class="col-6 col-md-auto" style="min-width: 150px;">
                <select name="status" class="form-select" aria-label="Filter status">
                    <option value="">Semua status</option>
                    <?php foreach (['menunggu', 'diperiksa', 'selesai', 'batal'] as $st): ?>
                        <option value="<?= e($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= e(status_label($st)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary px-3 fw-semibold">Cari</button>
                <a href="<?= e(url('kunjungan/index.php')) ?>" class="btn btn-outline-secondary">Reset</a>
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
                    <th>Tanggal</th>
                    <th>No. antrian</th>
                    <th>No. RM</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pager['rows'])): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada data kunjungan yang cocok.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pager['rows'] as $row): ?>
                        <?php $rm = no_rm((int) $row['pasien_id']); ?>
                        <tr>
                            <td class="text-nowrap"><?= e(format_tanggal($row['tanggal'])) ?></td>
                            <td class="fw-bold text-navy"><?= e(no_antrian_fmt((int) $row['no_antrian'])) ?></td>
                            <td class="text-muted text-nowrap"><?= e($rm) ?></td>
                            <td class="fw-medium">
                                <a href="<?= e(url('pasien/detail.php?id=' . (int) $row['pasien_id'])) ?>" class="text-decoration-none text-navy">
                                    <?= e($row['nama_pasien']) ?>
                                </a>
                            </td>
                            <td class="text-muted"><?= e($row['nama_dokter']) ?></td>
                            <td><?= status_badge($row['status']) ?></td>
                            <td class="text-nowrap">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <?php if (in_array($row['status'], ['menunggu', 'diperiksa'], true)): ?>
                                        <a href="<?= e(url('kunjungan/periksa.php?id=' . (int) $row['id'])) ?>" class="ambacare-action-link">Periksa</a>
                                        <a href="<?= e(url('kunjungan/form.php?id=' . (int) $row['id'])) ?>" class="ambacare-action-link">Edit</a>
                                    <?php else: ?>
                                        <a href="<?= e(url('kunjungan/periksa.php?id=' . (int) $row['id'])) ?>" class="ambacare-action-link">Lihat</a>
                                    <?php endif; ?>
                                    <?php if ($row['status'] === 'batal' && is_admin()): ?>
                                        <button type="button"
                                                class="ambacare-action-danger"
                                                data-confirm-url="<?= e(url('kunjungan/delete.php?id=' . (int) $row['id'])) ?>"
                                                data-confirm-title="Hapus kunjungan?"
                                                data-confirm-message="Hapus data kunjungan <?= e($row['nama_pasien']) ?> tanggal <?= e(format_tanggal($row['tanggal'])) ?>? Data yang dihapus tidak dapat dikembalikan.">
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

    <?= render_pagination($pager, 'kunjungan/index.php', ['q' => $q, 'tanggal' => $tanggal, 'status' => $status], 'kunjungan') ?>
</div>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
