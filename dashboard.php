<?php

require_once __DIR__ . '/app/bootstrap.php';

$user = require_login();

$today = date('Y-m-d');
$todayDow = (int) date('N');

$totalPasien = (int) query('SELECT COUNT(*) FROM pasien')->fetchColumn();
$dokterAktif = (int) query('SELECT COUNT(*) FROM dokter WHERE aktif = 1')->fetchColumn();
$jadwalHariIniCount = (int) query(
    'SELECT COUNT(*) FROM jadwal_praktik j
     JOIN dokter d ON d.id = j.dokter_id
     WHERE j.hari = ? AND j.aktif = 1 AND d.aktif = 1',
    [$todayDow]
)->fetchColumn();
$kunjunganHariIniCount = (int) query(
    'SELECT COUNT(*) FROM kunjungan WHERE tanggal = ?',
    [$today]
)->fetchColumn();

$statusRows = query(
    'SELECT status, COUNT(*) AS jumlah FROM kunjungan WHERE tanggal = ? GROUP BY status',
    [$today]
)->fetchAll();
$rekapStatus = ['menunggu' => 0, 'diperiksa' => 0, 'selesai' => 0, 'batal' => 0];
foreach ($statusRows as $sr) {
    $key = $sr['status'];
    if (array_key_exists($key, $rekapStatus)) {
        $rekapStatus[$key] = (int) $sr['jumlah'];
    }
}

$antrianHariIni = query(
    'SELECT k.id, k.no_antrian, k.status, p.id AS pasien_id, p.nama AS nama_pasien,
            d.nama AS nama_dokter, j.jam_mulai
     FROM kunjungan k
     JOIN pasien p ON p.id = k.pasien_id
     JOIN jadwal_praktik j ON j.id = k.jadwal_id
     JOIN dokter d ON d.id = j.dokter_id
     WHERE k.tanggal = ?
     ORDER BY j.jam_mulai ASC, k.no_antrian ASC, k.id ASC
     LIMIT 8',
    [$today]
)->fetchAll();

$dokterHariIni = query(
    "SELECT j.id, j.jam_mulai, j.jam_selesai, j.ruangan, j.kuota, d.nama AS nama_dokter,
            COUNT(k.id) AS terisi
     FROM jadwal_praktik j
     JOIN dokter d ON d.id = j.dokter_id
     LEFT JOIN kunjungan k ON k.jadwal_id = j.id AND k.tanggal = ? AND k.status <> 'batal'
     WHERE j.hari = ? AND j.aktif = 1 AND d.aktif = 1
     GROUP BY j.id, j.jam_mulai, j.jam_selesai, j.ruangan, j.kuota, d.nama
     ORDER BY j.jam_mulai ASC",
    [$today, $todayDow]
)->fetchAll();

$layoutMode = 'app';
$pageTitle = 'Dashboard - ' . APP_NAME;
$activeNav = 'dashboard';
$breadcrumbs = [['label' => 'Ruang kerja'], ['label' => 'Dashboard']];
require __DIR__ . '/app/layout/header.php';
?>
<div class="welcome-banner mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
    <div>
        <div class="small opacity-75 mb-1"><i class="bi bi-calendar3 me-1"></i><?= e(format_tanggal($today, true)) ?></div>
        <h1 class="h3 fw-bold mb-1">Halo, <?= e(explode(' ', trim((string) ($authUser['nama'] ?? 'Pengguna')))[0]) ?>!</h1>
        <p class="mb-0 opacity-75">Ringkasan operasional klinik hari ini.</p>
    </div>
    <a href="<?= e(url('kunjungan/form.php')) ?>" class="btn btn-light-cta"><i class="bi bi-plus-lg me-1"></i>Daftarkan kunjungan</a>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
        <div class="card ambacare-card kpi-card  h-100">
            <div class="card-body p-3">
                <span class="icon-chip"><i class="bi bi-people-fill"></i></span>
                <div>
                    <div class="kpi-value mb-1"><?= e($totalPasien) ?></div>
                    <div class="kpi-label">Total pasien</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card ambacare-card kpi-card k-teal h-100">
            <div class="card-body p-3">
                <span class="icon-chip"><i class="bi bi-person-badge-fill"></i></span>
                <div>
                    <div class="kpi-value mb-1"><?= e($dokterAktif) ?></div>
                    <div class="kpi-label">Dokter aktif</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card ambacare-card kpi-card k-violet h-100">
            <div class="card-body p-3">
                <span class="icon-chip"><i class="bi bi-calendar2-week-fill"></i></span>
                <div>
                    <div class="kpi-value mb-1"><?= e($jadwalHariIniCount) ?></div>
                    <div class="kpi-label">Jadwal hari ini</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card ambacare-card kpi-card k-amber h-100">
            <div class="card-body p-3">
                <span class="icon-chip"><i class="bi bi-clipboard2-pulse-fill"></i></span>
                <div>
                    <div class="kpi-value mb-1"><?= e($kunjunganHariIniCount) ?></div>
                    <div class="kpi-label">Kunjungan hari ini</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mb-4">
    <div class="fw-semibold text-navy small mb-2">Rekap status hari ini</div>
    <div class="status-recap">
        <?php foreach (['menunggu', 'diperiksa', 'selesai', 'batal'] as $st): ?>
            <div class="recap-item"><?= status_badge($st) ?><strong><?= e($rekapStatus[$st]) ?></strong></div>
        <?php endforeach; ?>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card ambacare-card h-100 overflow-hidden">
            <div class="card-header bg-white border-bottom ambacare-border-light py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-list-ol"></i>Antrian hari ini</h2>
                <a href="<?= e(url('kunjungan/index.php')) ?>" class="small text-decoration-none fw-medium" style="color: var(--blue);">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table ambacare-table mb-0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Jam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($antrianHariIni)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada antrian kunjungan hari ini.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($antrianHariIni as $row): ?>
                                <tr>
                                    <td class="fw-bold text-navy"><?= e(no_antrian_fmt((int) $row['no_antrian'])) ?></td>
                                    <td class="fw-medium">
                                        <a href="<?= e(url('pasien/detail.php?id=' . (int) $row['pasien_id'])) ?>" class="text-decoration-none text-navy">
                                            <?= e($row['nama_pasien']) ?>
                                        </a>
                                    </td>
                                    <td class="text-muted"><?= e($row['nama_dokter']) ?></td>
                                    <td class="text-muted"><?= e(format_jam($row['jam_mulai'])) ?></td>
                                    <td><?= status_badge($row['status']) ?></td>
                                    <td>
                                        <?php $aksiLabel = in_array($row['status'], ['menunggu', 'diperiksa'], true) ? 'Periksa' : 'Lihat'; ?>
                                        <a href="<?= e(url('kunjungan/periksa.php?id=' . (int) $row['id'])) ?>" class="ambacare-action-link">
                                            <?= e($aksiLabel) ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card ambacare-card h-100">
            <div class="card-header bg-white border-bottom ambacare-border-light py-3 px-3 px-md-4">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-person-badge"></i>Dokter hari ini</h2>
            </div>
            <div class="card-body p-3">
                <?php if (empty($dokterHariIni)): ?>
                    <p class="text-muted small mb-0">Tidak ada jadwal praktik aktif hari ini.</p>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($dokterHariIni as $doc): ?>
                            <?php $pct = (int) $doc['kuota'] > 0 ? min(100, (int) round(((int) $doc['terisi'] / (int) $doc['kuota']) * 100)) : 0; ?>
                            <div class="doc-card">
                                <div class="doc-avatar"><?= e(strtoupper(substr(preg_replace('/^dr\.?\s*/i', '', (string) $doc['nama_dokter']), 0, 1))) ?></div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-navy"><?= e($doc['nama_dokter']) ?></div>
                                    <div class="small text-muted"><?= e(format_jam($doc['jam_mulai'], $doc['jam_selesai'])) ?> · <?= e($doc['ruangan']) ?></div>
                                    <div class="quota-bar"><span style="width: <?= $pct ?>%"></span></div>
                                    <div class="small fw-semibold mt-1" style="color: var(--blue);"><?= e($doc['terisi']) ?> dari <?= e($doc['kuota']) ?> terisi</div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/app/layout/footer.php'; ?>
