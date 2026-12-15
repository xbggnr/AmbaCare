<?php

require_once __DIR__ . '/app/bootstrap.php';

$schedules = query(
    'SELECT j.id, j.hari, j.jam_mulai, j.jam_selesai, j.ruangan, j.kuota, d.nama AS nama_dokter, d.spesialisasi
     FROM jadwal_praktik j
     JOIN dokter d ON d.id = j.dokter_id
     WHERE j.aktif = 1 AND d.aktif = 1
     ORDER BY j.hari ASC, j.jam_mulai ASC, d.nama ASC'
)->fetchAll();

$services = [
    [
        'num' => '01',
        'title' => 'Pendaftaran Pasien',
        'desc' => 'Pendaftaran cepat di meja petugas klinik dengan nomor rekam medis otomatis.',
        'img' => 'assets/img/layanan-rekam-medis.png',
    ],
    [
        'num' => '02',
        'title' => 'Jadwal Dokter',
        'desc' => 'Cek hari, jam praktik, spesialisasi dokter, dan ruangan layanan sebelum datang.',
        'img' => 'assets/img/layanan-konsultasi.png',
    ],
    [
        'num' => '03',
        'title' => 'Antrian Teratur',
        'desc' => 'Nomor antrian dibuat terurut otomatis sesuai jadwal praktik yang dipilih.',
        'img' => 'assets/img/hero.png',
    ],
];

$layoutMode = 'public';
$pageTitle = APP_NAME . ' - ' . APP_TAGLINE;
require __DIR__ . '/app/layout/header.php';
?>
<section class="ambacare-hero py-5">
    <div class="container py-md-2">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <div class="hero-eyebrow mb-2">Layanan Klinik</div>
                <h1 class="fw-bold mb-3">Sehatmu adalah <span class="text-gradient">kepedulianku</span></h1>
                <p class="lead text-muted mb-4">Lihat layanan klinik dan cek jadwal praktik dokter sebelum datang.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#jadwal" class="btn btn-primary px-4 py-2 fw-semibold">Lihat jadwal praktik</a>
                    <a href="#layanan" class="btn btn-outline-primary px-4 py-2 fw-semibold">Layanan kami</a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat"><strong><?= e(count($schedules)) ?></strong><span>Jadwal praktik aktif</span></div>
                    <div class="hero-stat"><strong><?= e(count($services)) ?></strong><span>Layanan klinik</span></div>
                    <div class="hero-stat"><strong>24/7</strong><span>Info darurat</span></div>
                </div>
            </div>
            <div class="col-lg-5 d-flex justify-content-lg-end">
                <div class="hero-visual">
                    <div class="hero-img-frame shadow-sm w-100">
                        <img src="<?= e(url('assets/img/hero.png')) ?>" alt="Layanan Klinik AmbaCare">
                    </div>
                    <div class="float-card fc-1"><span class="icon-chip"><i class="bi bi-people-fill"></i></span><div><strong>Antrian otomatis</strong><span class="sub">Nomor urut tanpa ribet</span></div></div>
                    <div class="float-card fc-2"><span class="icon-chip teal"><i class="bi bi-shield-check"></i></span><div><strong>Data aman</strong><span class="sub">Rekam medis terpusat</span></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="layanan" class="py-5">
    <div class="container">
        <h2 class="h3 fw-bold mb-4 section-title">Layanan klinik</h2>
        <div class="row g-3">
            <?php foreach ($services as $svc): ?>
                <div class="col-md-4">
                    <div class="card ambacare-card card-hover h-100">
                        <div class="card-body d-flex align-items-start gap-3 p-3 p-md-4">
                            <img src="<?= e(url($svc['img'])) ?>" alt="<?= e($svc['title']) ?>" class="service-thumb">
                            <div>
                                <div class="service-num mb-1"><?= e($svc['num']) ?></div>
                                <h3 class="h6 fw-bold mb-1 text-navy"><?= e($svc['title']) ?></h3>
                                <p class="small text-muted mb-0"><?= e($svc['desc']) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <h2 class="h3 fw-bold mb-2 section-title">Alur layanan</h2>
        <p class="section-sub mb-4">Tiga langkah mudah dari daftar sampai diperiksa.</p>
        <div class="row g-3 steps-row">
            <div class="col-md-4"><div class="card ambacare-card h-100"><div class="step-card"><div class="step-num"><i class="bi bi-person-plus"></i></div><h3 class="h6 fw-bold text-navy">1. Daftar akun</h3><p class="small text-muted mb-0">Buat akun pasien dan lengkapi data diri sekali saja.</p></div></div></div>
            <div class="col-md-4"><div class="card ambacare-card h-100"><div class="step-card"><div class="step-num"><i class="bi bi-calendar2-check"></i></div><h3 class="h6 fw-bold text-navy">2. Pilih jadwal</h3><p class="small text-muted mb-0">Ajukan kunjungan sesuai hari dan dokter yang tersedia.</p></div></div></div>
            <div class="col-md-4"><div class="card ambacare-card h-100"><div class="step-card"><div class="step-num"><i class="bi bi-heart-pulse"></i></div><h3 class="h6 fw-bold text-navy">3. Datang &amp; diperiksa</h3><p class="small text-muted mb-0">Datang sesuai nomor antrian dan dapatkan pemeriksaan.</p></div></div></div>
        </div>
    </div>
</section>

<section id="jadwal" class="pb-5">
    <div class="container">
        <div class="mb-3">
            <h2 class="h3 fw-bold mb-2 section-title">Jadwal praktik dokter</h2>
            <p class="text-muted mb-0">Jadwal dokter aktif, diurutkan berdasarkan hari dan jam.</p>
        </div>
        <div class="card ambacare-card overflow-hidden">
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
                                    <td><span class="day-badge"><?= e(hari_nama((int) $row['hari'])) ?></span></td>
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
    </div>
</section>

<section class="pb-4">
    <div class="container">
        <div class="cta-band d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h2 class="h3 fw-bold mb-1">Siap berobat tanpa antre lama?</h2>
                <p class="mb-0 opacity-75">Daftar sekarang dan pantau riwayat kunjunganmu kapan saja.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= e(url('register.php')) ?>" class="btn btn-light-cta px-4 py-2">Daftar sekarang</a>
                <a href="<?= e(url('login.php')) ?>" class="btn btn-ghost-cta px-4 py-2">Masuk</a>
            </div>
        </div>
    </div>
</section>

<section id="darurat" class="pb-4">
    <div class="container">
        <div class="emergency-banner p-3 p-md-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h2 class="h6 fw-bold mb-1" style="color: #9b1c28;">Butuh bantuan darurat?</h2>
                <p class="small mb-0" style="color: #b42318;">Hubungi nomor darurat berikut.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="tel:119" class="emergency-pill">Medis · 119</a>
                <a href="tel:112" class="emergency-pill">Darurat · 112</a>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/app/layout/footer.php'; ?>
