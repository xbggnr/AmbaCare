<?php

require_once __DIR__ . '/../app/bootstrap.php';

$user = require_pasien();
$pasien = current_pasien();

$today    = date('Y-m-d');
$todayDow = (int) date('N');

$jadwalHariIni = query(
    'SELECT j.id, j.jam_mulai, j.jam_selesai, j.ruangan, j.kuota,
            d.nama AS nama_dokter, d.spesialisasi
     FROM jadwal_praktik j
     JOIN dokter d ON d.id = j.dokter_id
     WHERE j.hari = ? AND j.aktif = 1 AND d.aktif = 1
     ORDER BY j.jam_mulai ASC',
    [$todayDow]
)->fetchAll();

$kunjunganAktif = query(
    "SELECT k.id, k.tanggal, k.no_antrian, k.status, k.keluhan,
            j.jam_mulai, j.jam_selesai, j.ruangan,
            d.nama AS nama_dokter, d.spesialisasi
     FROM kunjungan k
     JOIN jadwal_praktik j ON j.id = k.jadwal_id
     JOIN dokter d ON d.id = j.dokter_id
     WHERE k.pasien_id = ? AND k.tanggal >= ? AND k.status IN ('menunggu','diperiksa')
     ORDER BY k.tanggal ASC, j.jam_mulai ASC
     LIMIT 5",
    [(int) $pasien['id'], $today]
)->fetchAll();

$layoutMode = 'app';
$pageTitle = 'Dashboard - ' . APP_NAME;
$activeNav = 'dashboard';
$breadcrumbs = [['label' => 'Portal pasien'], ['label' => 'Dashboard']];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Halo, <?= e($user['nama']) ?></h1>
        <p class="text-muted small mb-0"><?= e(format_tanggal($today, true)) ?> · Selamat datang di portal pasien <?= e(APP_NAME) ?></p>
    </div>
    <a href="<?= e(url('portal/ajukan.php')) ?>" class="btn btn-primary fw-semibold">+ Ajukan kunjungan</a>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-7">
        <div class="card ambacare-card h-100">
            <div class="card-header bg-white border-bottom ambacare-border-light py-3 px-3 px-md-4">
                <h2 class="h6 fw-bold mb-0">Informasi klinik</h2>
            </div>
            <div class="card-body p-3 p-md-4">
                <div class="fw-bold text-navy mb-1"><?= e(APP_NAME) ?> · <?= e(APP_TAGLINE) ?></div>
                <p class="small text-muted mb-3">Layanan poliklinik umum dan spesialis untuk pasien rawat jalan.</p>
                <dl class="row small mb-0">
                    <dt class="col-4 text-muted fw-normal">Alamat</dt>
                    <dd class="col-8 mb-2"><?= e(CLINIC_ADDRESS) ?></dd>
                    <dt class="col-4 text-muted fw-normal">Telepon</dt>
                    <dd class="col-8 mb-2"><?= e(CLINIC_PHONE) ?></dd>
                    <dt class="col-4 text-muted fw-normal">Jam operasional</dt>
                    <dd class="col-8 mb-2"><?= e(CLINIC_HOURS) ?></dd>
                    <dt class="col-4 text-muted fw-normal">Darurat</dt>
                    <dd class="col-8 mb-0">
                        <a href="tel:119" class="text-decoration-none">119 · Medis</a> ·
                        <a href="tel:112" class="text-decoration-none">112 · Darurat</a>
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card ambacare-card h-100">
            <div class="card-header bg-white border-bottom ambacare-border-light py-3 px-3 px-md-4">
                <h2 class="h6 fw-bold mb-0">Data diri</h2>
            </div>
            <div class="card-body p-3 p-md-4">
                <div class="mb-2">
                    <div class="meta-label">No. Rekam Medis</div>
                    <div class="meta-value"><?= e(no_rm((int) $pasien['id'])) ?></div>
                </div>
                <div class="mb-2">
                    <div class="meta-label">Nama</div>
                    <div class="meta-value"><?= e($pasien['nama']) ?></div>
                </div>
                <div class="mb-2">
                    <div class="meta-label">NIK</div>
                    <div class="meta-value"><?= e($pasien['nik']) ?></div>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="small text-muted">Gol. darah: <?= e($pasien['golongan_darah'] ?: '-') ?> · Alergi: <?= e($pasien['alergi'] ?: '-') ?></span>
                    <a href="<?= e(url('portal/profil.php')) ?>" class="ambacare-action-link">Ubah</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card ambacare-card h-100 overflow-hidden">
            <div class="card-header bg-white border-bottom ambacare-border-light py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Kunjungan aktif Anda</h2>
                <a href="<?= e(url('portal/riwayat.php')) ?>" class="small text-decoration-none fw-medium" style="color: var(--blue);">Riwayat lengkap</a>
            </div>
            <?php if (empty($kunjunganAktif)): ?>
                <div class="card-body p-3 p-md-4 text-center">
                    <p class="text-muted small mb-2">Belum ada kunjungan aktif.</p>
                    <a href="<?= e(url('portal/ajukan.php')) ?>" class="btn btn-sm btn-primary">Ajukan kunjungan sekarang</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table ambacare-table mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Antrian</th>
                                <th>Dokter</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kunjunganAktif as $row): ?>
                                <tr>
                                    <td>
                                        <div class="fw-medium text-navy"><?= e(format_tanggal($row['tanggal'])) ?></div>
                                        <div class="small text-muted"><?= e(format_jam($row['jam_mulai'], $row['jam_selesai'])) ?> · <?= e($row['ruangan']) ?></div>
                                    </td>
                                    <td class="fw-bold text-navy"><?= e(no_antrian_fmt((int) $row['no_antrian'])) ?></td>
                                    <td class="text-muted"><?= e($row['nama_dokter']) ?></td>
                                    <td><?= status_badge($row['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card ambacare-card h-100">
            <div class="card-header bg-white border-bottom ambacare-border-light py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Jadwal praktik hari ini</h2>
                <a href="<?= e(url('portal/jadwal.php')) ?>" class="small text-decoration-none fw-medium" style="color: var(--blue);">Semua jadwal</a>
            </div>
            <div class="card-body p-3">
                <?php if (empty($jadwalHariIni)): ?>
                    <p class="text-muted small mb-0">Tidak ada jadwal praktik aktif hari ini.</p>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($jadwalHariIni as $j): ?>
                            <div class="border ambacare-border-light rounded-3 p-3 bg-light-subtle">
                                <div class="fw-bold text-navy"><?= e($j['nama_dokter']) ?></div>
                                <div class="small text-muted mb-1"><?= e($j['spesialisasi']) ?></div>
                                <div class="small">
                                    <?= e(format_jam($j['jam_mulai'], $j['jam_selesai'])) ?> · <?= e($j['ruangan']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>