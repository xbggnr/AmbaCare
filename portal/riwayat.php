<?php

require_once __DIR__ . '/../app/bootstrap.php';

$user = require_pasien();
$pasien = current_pasien();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && post_str('action') === 'batal') {
    verify_csrf();
    $kid = post_int('id');
    $row = query(
        'SELECT id, status FROM kunjungan WHERE id = ? AND pasien_id = ?',
        [$kid, (int) $pasien['id']]
    )->fetch();
    if ($row && $row['status'] === 'menunggu') {
        query("UPDATE kunjungan SET status = 'batal' WHERE id = ?", [$kid]);
        flash('success', 'Kunjungan berhasil dibatalkan.');
    } else {
        flash('danger', 'Kunjungan tidak dapat dibatalkan.');
    }
    redirect('portal/riwayat.php');
}

$page = max(1, get_int('page', 1));
$countSql = 'SELECT COUNT(*) FROM kunjungan WHERE pasien_id = ?';
$dataSql  = 'SELECT k.id, k.tanggal, k.no_antrian, k.keluhan, k.diagnosis, k.tindakan, k.status,
                    j.jam_mulai, j.jam_selesai, j.ruangan,
                    d.nama AS nama_dokter, d.spesialisasi
             FROM kunjungan k
             JOIN jadwal_praktik j ON j.id = k.jadwal_id
             JOIN dokter d ON d.id = j.dokter_id
             WHERE k.pasien_id = ?
             ORDER BY k.tanggal DESC, j.jam_mulai DESC, k.id DESC';
$pager = paginate($countSql, $dataSql, [(int) $pasien['id']], $page, 10);

$layoutMode = 'app';
$pageTitle = 'Riwayat Kunjungan - ' . APP_NAME;
$activeNav = 'riwayat';
$breadcrumbs = [['label' => 'Portal pasien', 'url' => 'portal/dashboard.php'], ['label' => 'Riwayat']];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="welcome-banner mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
    <div>
        <div class="small opacity-75 mb-1"><i class="bi bi-clock-history me-1"></i>Portal pasien</div>
        <h1 class="h3 fw-bold mb-1">Riwayat kunjungan</h1>
        <p class="mb-0 opacity-75">Semua kunjungan yang pernah Anda ajukan.</p>
    </div>
    <a href="<?= e(url('portal/ajukan.php')) ?>" class="btn btn-light-cta"><i class="bi bi-plus-lg me-1"></i>Ajukan kunjungan</a>
</div>

<div class="card ambacare-card overflow-hidden">
    <div class="card-header bg-white border-bottom ambacare-border-light py-3 px-3 px-md-4">
        <h2 class="h6 fw-bold mb-0"><i class="bi bi-list-ol"></i>Daftar kunjungan</h2>
    </div>
    <div class="table-responsive">
        <table class="table ambacare-table mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Antrian</th>
                    <th>Dokter</th>
                    <th>Keluhan</th>
                    <th>Hasil</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pager['rows'])): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada riwayat kunjungan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pager['rows'] as $row): ?>
                        <tr>
                            <td>
                                <div class="fw-medium text-navy"><?= e(format_tanggal($row['tanggal'])) ?></div>
                                <div class="small text-muted"><?= e(format_jam($row['jam_mulai'], $row['jam_selesai'])) ?></div>
                            </td>
                            <td class="fw-bold text-navy"><?= e(no_antrian_fmt((int) $row['no_antrian'])) ?></td>
                            <td class="text-muted">
                                <?= e($row['nama_dokter']) ?>
                                <div class="small text-muted"><?= e($row['spesialisasi']) ?> · <?= e($row['ruangan']) ?></div>
                            </td>
                            <td class="text-muted small"><?= e($row['keluhan']) ?></td>
                            <td class="small">
                                <?php if ($row['diagnosis']): ?>
                                    <div><span class="text-muted">Diagnosis:</span> <?= e($row['diagnosis']) ?></div>
                                <?php endif; ?>
                                <?php if ($row['tindakan']): ?>
                                    <div><span class="text-muted">Tindakan:</span> <?= e($row['tindakan']) ?></div>
                                <?php endif; ?>
                                <?php if (!$row['diagnosis'] && !$row['tindakan']): ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= status_badge($row['status']) ?></td>
                            <td>
                                <?php if ($row['status'] === 'menunggu'): ?>
                                    <form method="post" action="<?= e(url('portal/riwayat.php')) ?>" class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="batal">
                                        <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                                        <button type="submit" class="ambacare-action-danger">Batalkan</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?= render_pagination($pager, 'portal/riwayat.php', [], 'kunjungan') ?>
</div>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>