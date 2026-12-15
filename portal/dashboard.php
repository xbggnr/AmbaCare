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

$totalKunjungan = (int) query(
    "SELECT COUNT(*) FROM kunjungan WHERE pasien_id = ? AND status = 'selesai'",
    [(int) $pasien['id']]
)->fetchColumn();

$layoutMode = 'app';
$pageTitle = 'Dashboard - ' . APP_NAME;
$activeNav = 'dashboard';
$breadcrumbs = [['label' => 'Portal pasien'], ['label' => 'Dashboard']];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="welcome-banner mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
    <div>
        <div class="small opacity-75 mb-1"><i class="bi bi-calendar3 me-1"></i><?= e(format_tanggal($today, true)) ?></div>
        <h1 class="h3 fw-bold mb-1">Halo, <?= e(explode(' ', trim((string) $user['nama']))[0]) ?>!</h1>
        <p class="mb-0 opacity-75">Selamat datang di portal pasien <?= e(APP_NAME) ?>.</p>
    </div>
    <a href="<?= e(url('portal/ajukan.php')) ?>" class="btn btn-light-cta"><i class="bi bi-plus-lg me-1"></i>Ajukan kunjungan</a>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
        <div class="card ambacare-card kpi-card h-100">
            <div class="card-body p-3">
                <span class="icon-chip"><i class="bi bi-clipboard2-pulse-fill"></i></span>
                <div>
                    <div class="kpi-value mb-1"><?= e(count($kunjunganAktif)) ?></div>
                    <div class="kpi-label">Kunjungan aktif</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card ambacare-card kpi-card k-teal h-100">
            <div class="card-body p-3">
                <span class="icon-chip"><i class="bi bi-check2-circle"></i></span>
                <div>
                    <div class="kpi-value mb-1"><?= e($totalKunjungan) ?></div>
                    <div class="kpi-label">Kunjungan selesai</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card ambacare-card kpi-card k-violet h-100">
            <div class="card-body p-3">
                <span class="icon-chip"><i class="bi bi-calendar2-week-fill"></i></span>
                <div>
                    <div class="kpi-value mb-1"><?= e(count($jadwalHariIni)) ?></div>
                    <div class="kpi-label">Jadwal hari ini</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card ambacare-card kpi-card k-amber h-100">
            <div class="card-body p-3">
                <span class="icon-chip"><i class="bi bi-person-vcard-fill"></i></span>
                <div>
                    <div class="kpi-value mb-1 fs-5"><?= e(no_rm((int) $pasien['id'])) ?></div>
                    <div class="kpi-label">No. Rekam Medis</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card ambacare-card h-100 overflow-hidden">
            <div class="card-header bg-white border-bottom ambacare-border-light py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-list-ol"></i>Kunjungan aktif Anda</h2>
                <a href="<?= e(url('portal/riwayat.php')) ?>" class="small text-decoration-none fw-medium" style="color: var(--blue);">Riwayat lengkap</a>
            </div>
            <?php if (empty($kunjunganAktif)): ?>
                <div class="card-body p-4 text-center">
                    <span class="icon-chip mb-2"><i class="bi bi-calendar-plus"></i></span>
                    <p class="text-muted small mb-3">Belum ada kunjungan aktif.</p>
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

    <div class="col-lg-4">
        <div class="card ambacare-card h-100">
            <div class="card-header bg-white border-bottom ambacare-border-light py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-person-badge"></i>Dokter hari ini</h2>
                <a href="<?= e(url('portal/jadwal.php')) ?>" class="small text-decoration-none fw-medium" style="color: var(--blue);">Semua jadwal</a>
            </div>
            <div class="card-body p-3">
                <?php if (empty($jadwalHariIni)): ?>
                    <p class="text-muted small mb-0">Tidak ada jadwal praktik aktif hari ini.</p>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($jadwalHariIni as $j): ?>
                            <div class="doc-card">
                                <div class="doc-avatar"><?= e(strtoupper(substr(preg_replace('/^dr\.?\s*/i', '', (string) $j['nama_dokter']), 0, 1))) ?></div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-navy"><?= e($j['nama_dokter']) ?></div>
                                    <div class="small text-muted"><?= e($j['spesialisasi']) ?></div>
                                    <div class="small fw-semibold mt-1" style="color: var(--blue);"><?= e(format_jam($j['jam_mulai'], $j['jam_selesai'])) ?> · <?= e($j['ruangan']) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card ambacare-card h-100">
            <div class="card-header bg-white border-bottom ambacare-border-light py-3 px-3 px-md-4">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-hospital"></i>Informasi klinik</h2>
            </div>
            <div class="card-body p-3 p-md-4">
                <div class="fw-bold text-navy mb-1"><?= e(APP_NAME) ?> · <?= e(APP_TAGLINE) ?></div>
                <p class="small text-muted mb-3">Layanan poliklinik umum dan spesialis untuk pasien rawat jalan.</p>
                <dl class="row small mb-0">
                    <dt class="col-4 text-muted fw-normal"><i class="bi bi-geo-alt me-1"></i>Alamat</dt>
                    <dd class="col-8 mb-2"><?= e(CLINIC_ADDRESS) ?></dd>
                    <dt class="col-4 text-muted fw-normal"><i class="bi bi-telephone me-1"></i>Telepon</dt>
                    <dd class="col-8 mb-2"><?= e(CLINIC_PHONE) ?></dd>
                    <dt class="col-4 text-muted fw-normal"><i class="bi bi-clock me-1"></i>Operasional</dt>
                    <dd class="col-8 mb-2"><?= e(CLINIC_HOURS) ?></dd>
                    <dt class="col-4 text-muted fw-normal"><i class="bi bi-exclamation-triangle me-1"></i>Darurat</dt>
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
            <div class="card-header bg-white border-bottom ambacare-border-light py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-person-vcard"></i>Data diri</h2>
                <a href="<?= e(url('portal/profil.php')) ?>" class="ambacare-action-link">Ubah</a>
            </div>
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="doc-avatar"><?= e(strtoupper(substr((string) $pasien['nama'], 0, 1))) ?></div>
                    <div>
                        <div class="fw-bold text-navy"><?= e($pasien['nama']) ?></div>
                        <div class="small text-muted">NIK <?= e($pasien['nik']) ?></div>
                    </div>
                </div>
                <div class="status-recap">
                    <div class="recap-item"><span class="small text-muted">Gol. darah</span><strong><?= e($pasien['golongan_darah'] ?: '-') ?></strong></div>
                    <div class="recap-item"><span class="small text-muted">Alergi</span><strong class="fs-6"><?= e($pasien['alergi'] ?: '-') ?></strong></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
