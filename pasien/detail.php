<?php

require_once __DIR__ . '/../app/bootstrap.php';

$user = require_login();

$id = get_int('id', 0);
$pasien = query('SELECT * FROM pasien WHERE id = ?', [$id])->fetch();
if (!$pasien) {
    not_found('pasien/index.php', 'Kembali ke daftar pasien');
}

$riwayat = query(
    'SELECT k.id, k.tanggal, k.no_antrian, k.keluhan, k.status, d.nama AS nama_dokter
     FROM kunjungan k
     JOIN jadwal_praktik j ON j.id = k.jadwal_id
     JOIN dokter d ON d.id = j.dokter_id
     WHERE k.pasien_id = ?
     ORDER BY k.tanggal DESC, k.no_antrian DESC',
    [$id]
)->fetchAll();

$jkLabel = $pasien['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan';
$rm = no_rm((int) $pasien['id']);

$layoutMode = 'app';
$pageTitle = 'Detail pasien - ' . APP_NAME;
$activeNav = 'pasien';
$breadcrumbs = [
    ['label' => 'Ruang kerja', 'url' => 'dashboard.php'],
    ['label' => 'Pasien', 'url' => 'pasien/index.php'],
    ['label' => 'Detail pasien'],
];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="mb-3">
    <a href="<?= e(url('pasien/index.php')) ?>" class="small text-decoration-none fw-medium" style="color: var(--blue);">‹ Daftar pasien</a>
    <h1 class="h3 fw-bold mt-2 mb-1">Detail pasien</h1>
    <p class="text-muted small mb-0">Lihat identitas pasien dan riwayat kunjungan klinik.</p>
</div>

<div class="card ambacare-card mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h2 class="h4 fw-bold mb-0"><?= e($pasien['nama']) ?></h2>
            <div class="d-flex gap-2">
                <a href="<?= e(url('kunjungan/form.php?pasien_id=' . (int) $pasien['id'])) ?>" class="btn btn-primary btn-sm fw-semibold">+ Daftarkan kunjungan</a>
                <a href="<?= e(url('pasien/form.php?id=' . (int) $pasien['id'])) ?>" class="btn btn-outline-secondary btn-sm fw-medium">Edit pasien</a>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="meta-label">No. RM</div>
                <div class="meta-value"><?= e($rm) ?></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="meta-label">NIK</div>
                <div class="meta-value"><?= e($pasien['nik']) ?></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="meta-label">Tanggal lahir</div>
                <div class="meta-value"><?= e(format_tanggal($pasien['tanggal_lahir'])) ?></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="meta-label">Jenis kelamin</div>
                <div class="meta-value"><?= e($jkLabel) ?></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="meta-label">No. HP</div>
                <div class="meta-value"><?= e($pasien['no_hp']) ?></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="meta-label">Alamat</div>
                <div class="meta-value"><?= e($pasien['alamat']) ?></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="meta-label">Golongan darah</div>
                <div class="meta-value"><?= $pasien['golongan_darah'] !== '' ? e($pasien['golongan_darah']) : '-' ?></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="meta-label">Alergi</div>
                <div class="meta-value">
                    <?php if (trim($pasien['alergi']) !== ''): ?>
                        <span class="text-danger"><?= e($pasien['alergi']) ?></span>
                    <?php else: ?>
                        Tidak ada
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card ambacare-card overflow-hidden">
    <div class="card-header bg-white border-bottom ambacare-border-light py-3 px-4">
        <h2 class="h6 fw-bold mb-0">Riwayat kunjungan</h2>
    </div>
    <div class="table-responsive">
        <table class="table ambacare-table mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>No. antrian</th>
                    <th>Dokter</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($riwayat)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat kunjungan untuk pasien ini.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($riwayat as $row): ?>
                        <tr>
                            <td class="text-nowrap"><?= e(format_tanggal($row['tanggal'])) ?></td>
                            <td class="fw-semibold text-navy"><?= e(no_antrian_fmt((int) $row['no_antrian'])) ?></td>
                            <td><?= e($row['nama_dokter']) ?></td>
                            <td class="text-muted"><?= e($row['keluhan']) ?></td>
                            <td><?= status_badge($row['status']) ?></td>
                            <td>
                                <a href="<?= e(url('kunjungan/periksa.php?id=' . (int) $row['id'])) ?>" class="ambacare-action-link">Lihat</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
