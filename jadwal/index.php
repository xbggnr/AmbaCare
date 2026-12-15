<?php

require_once __DIR__ . '/../app/bootstrap.php';

$user = require_login();

$q = get_str('q');
$hari = get_int('hari', 0);
$page = max(1, get_int('page', 1));

$clauses = ['1 = 1'];
$params = [];

if ($q !== '') {
    $pattern = like($q);
    $clauses[] = '(d.nama LIKE ? OR j.ruangan LIKE ? OR d.spesialisasi LIKE ?)';
    $params[] = $pattern;
    $params[] = $pattern;
    $params[] = $pattern;
}

if ($hari >= 1 && $hari <= 7) {
    $clauses[] = 'j.hari = ?';
    $params[] = $hari;
}

$where = implode(' AND ', $clauses);
$countSql = "SELECT COUNT(*) FROM jadwal_praktik j JOIN dokter d ON d.id = j.dokter_id WHERE {$where}";
$dataSql = "SELECT j.id, j.hari, j.jam_mulai, j.jam_selesai, j.ruangan, j.kuota, j.aktif,
                   d.nama AS nama_dokter, d.spesialisasi
            FROM jadwal_praktik j
            JOIN dokter d ON d.id = j.dokter_id
            WHERE {$where}
            ORDER BY j.hari ASC, j.jam_mulai ASC, d.nama ASC";
$pager = paginate($countSql, $dataSql, $params, $page, 10);

$layoutMode = 'app';
$pageTitle = 'Daftar jadwal praktik - ' . APP_NAME;
$activeNav = 'jadwal';
$breadcrumbs = [['label' => 'Ruang kerja', 'url' => 'dashboard.php'], ['label' => 'Jadwal Praktik']];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Daftar jadwal praktik</h1>
        <p class="text-muted small mb-0">Atur hari, jam praktik, ruangan, dan kuota pasien per dokter.</p>
    </div>
    <?php if (is_admin()): ?>
        <a href="<?= e(url('jadwal/form.php')) ?>" class="btn btn-primary fw-semibold">+ Tambah jadwal</a>
    <?php endif; ?>
</div>

<div class="card ambacare-card mb-3">
    <div class="card-body p-3">
        <form method="get" action="<?= e(url('jadwal/index.php')) ?>" class="row g-2 align-items-center">
            <div class="col-12 col-md">
                <input type="search"
                       class="form-control"
                       name="q"
                       value="<?= e($q) ?>"
                       placeholder="Cari nama dokter atau ruangan">
            </div>
            <div class="col-12 col-sm-auto" style="min-width: 170px;">
                <select name="hari" class="form-select">
                    <option value="0">Semua hari</option>
                    <?php foreach (hari_list() as $hNum => $hName): ?>
                        <option value="<?= e($hNum) ?>" <?= $hari === $hNum ? 'selected' : '' ?>><?= e($hName) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary px-3 fw-semibold">Cari</button>
                <a href="<?= e(url('jadwal/index.php')) ?>" class="btn btn-outline-secondary">Reset</a>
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
                    <th>Hari</th>
                    <th>Jam praktik</th>
                    <th>Dokter</th>
                    <th>Ruangan</th>
                    <th>Kuota</th>
                    <th>Status</th>
                    <?php if (is_admin()): ?>
                        <th>Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pager['rows'])): ?>
                    <tr>
                        <td colspan="<?= is_admin() ? '7' : '6' ?>" class="text-center text-muted py-4">Tidak ada jadwal praktik yang cocok.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pager['rows'] as $row): ?>
                        <tr>
                            <td class="fw-medium text-navy"><?= e(hari_nama((int) $row['hari'])) ?></td>
                            <td class="text-nowrap"><?= e(format_jam($row['jam_mulai'], $row['jam_selesai'])) ?></td>
                            <td class="fw-medium"><?= e($row['nama_dokter']) ?></td>
                            <td class="text-muted"><?= e($row['ruangan']) ?></td>
                            <td class="text-muted"><?= e($row['kuota']) ?></td>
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
                                        <a href="<?= e(url('jadwal/form.php?id=' . (int) $row['id'])) ?>" class="ambacare-action-link">Edit</a>
                                        <button type="button"
                                                class="ambacare-action-danger"
                                                data-confirm-url="<?= e(url('jadwal/delete.php?id=' . (int) $row['id'])) ?>"
                                                data-confirm-title="Hapus jadwal?"
                                                data-confirm-message="Hapus jadwal <?= e($row['nama_dokter']) ?> hari <?= e(hari_nama((int) $row['hari'])) ?> (<?= e(format_jam($row['jam_mulai'], $row['jam_selesai'])) ?>)? Data yang dihapus tidak dapat dikembalikan.">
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

    <?= render_pagination($pager, 'jadwal/index.php', ['q' => $q, 'hari' => $hari], 'jadwal') ?>
</div>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
