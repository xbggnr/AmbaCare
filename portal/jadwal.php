<?php

require_once __DIR__ . '/../app/bootstrap.php';

require_pasien();

$schedules = query(
    'SELECT j.id, j.hari, j.jam_mulai, j.jam_selesai, j.ruangan, j.kuota,
            d.nama AS nama_dokter, d.spesialisasi
     FROM jadwal_praktik j
     JOIN dokter d ON d.id = j.dokter_id
     WHERE j.aktif = 1 AND d.aktif = 1
     ORDER BY j.hari ASC, j.jam_mulai ASC, d.nama ASC'
)->fetchAll();

$layoutMode = 'app';
$pageTitle = 'Jadwal Dokter - ' . APP_NAME;
$activeNav = 'jadwal';
$breadcrumbs = [['label' => 'Portal pasien', 'url' => 'portal/dashboard.php'], ['label' => 'Jadwal Dokter']];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Jadwal praktik dokter</h1>
    <p class="text-muted small mb-0">Jadwal dokter aktif, diurutkan berdasarkan hari dan jam.</p>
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
                    <th class="d-none d-md-table-cell">Spesialisasi</th>
                    <th class="d-none d-md-table-cell">Ruangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($schedules)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada jadwal praktik aktif.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($schedules as $row): ?>
                        <tr>
                            <td class="fw-medium text-navy"><?= e(hari_nama((int) $row['hari'])) ?></td>
                            <td>
                                <div><?= e(format_jam($row['jam_mulai'], $row['jam_selesai'])) ?></div>
                                <div class="small text-muted d-md-none"><?= e($row['nama_dokter']) ?> · <?= e($row['ruangan']) ?></div>
                            </td>
                            <td class="d-none d-md-table-cell fw-medium"><?= e($row['nama_dokter']) ?></td>
                            <td class="d-none d-md-table-cell text-muted"><?= e($row['spesialisasi']) ?></td>
                            <td class="d-none d-md-table-cell text-muted"><?= e($row['ruangan']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>