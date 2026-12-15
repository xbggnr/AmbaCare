<?php

$layoutMode = $layoutMode ?? 'app';
$pageTitle = $pageTitle ?? APP_NAME;
$activeNav = $activeNav ?? '';
$breadcrumbs = $breadcrumbs ?? [];
$authUser = current_user();
$flash = pull_flash();

// Nav sadar-role
$userRole = $authUser['role'] ?? '';

if ($userRole === 'pasien') {
    $navItems = [
        ['key' => 'dashboard', 'num' => '01', 'label' => 'Dashboard',       'url' => 'portal/dashboard.php'],
        ['key' => 'jadwal',    'num' => '02', 'label' => 'Jadwal Dokter',   'url' => 'portal/jadwal.php'],
        ['key' => 'ajukan',    'num' => '03', 'label' => 'Ajukan Kunjungan', 'url' => 'portal/ajukan.php'],
        ['key' => 'riwayat',   'num' => '04', 'label' => 'Riwayat',         'url' => 'portal/riwayat.php'],
        ['key' => 'profil',    'num' => '05', 'label' => 'Data Diri',       'url' => 'portal/profil.php'],
    ];
    $sectionLabel = 'Portal pasien';
    $brandHref    = 'portal/dashboard.php';
} else {
    $navItems = [
        ['key' => 'dashboard', 'num' => '01', 'label' => 'Dashboard',      'url' => 'dashboard.php'],
        ['key' => 'pasien',    'num' => '02', 'label' => 'Pasien',         'url' => 'pasien/index.php'],
        ['key' => 'dokter',    'num' => '03', 'label' => 'Dokter',         'url' => 'dokter/index.php'],
        ['key' => 'jadwal',    'num' => '04', 'label' => 'Jadwal Praktik', 'url' => 'jadwal/index.php'],
        ['key' => 'kunjungan', 'num' => '05', 'label' => 'Kunjungan',      'url' => 'kunjungan/index.php'],
    ];
    $sectionLabel = 'Ruang kerja';
    $brandHref    = 'dashboard.php';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" type="image/png" href="<?= e(url('assets/img/logo.png')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(url('assets/css/app.css')) ?>" rel="stylesheet">
</head>
<body class="ambacare-body">
<?php if ($layoutMode === 'public'): ?>
<header class="ambacare-public-nav sticky-top">
    <div class="container py-2 d-flex align-items-center justify-content-between gap-3">
        <a href="<?= e(url('index.php')) ?>" class="ambacare-brand text-decoration-none">
            <span class="brand-mark" aria-hidden="true">+</span>
            <span>
                <span class="brand-title"><?= e(APP_NAME) ?></span>
                <span class="brand-sub"><?= e(APP_TAGLINE) ?></span>
            </span>
        </a>
        <div class="d-flex align-items-center gap-3 gap-md-4">
            <nav class="d-none d-md-flex align-items-center gap-4 ambacare-public-links">
                <a href="#layanan">Layanan</a>
                <a href="#jadwal">Jadwal praktik</a>
                <a href="#darurat">Darurat</a>
            </nav>
            <?php if ($authUser): ?>
                <a href="<?= e(url($brandHref)) ?>" class="btn btn-primary btn-sm px-3 fw-semibold">Dashboard</a>
            <?php else: ?>
                <a href="<?= e(url('login.php')) ?>" class="btn btn-outline-primary btn-sm px-3 fw-semibold">Masuk</a>
                <a href="<?= e(url('register.php')) ?>" class="btn btn-primary btn-sm px-3 fw-semibold">Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main>
<?php elseif ($layoutMode === 'auth'): ?>
<main class="min-vh-100 d-flex align-items-center justify-content-center py-4 px-3">
<?php else: ?>
<?php
$roleLabel = match($userRole) {
    'admin'   => 'Admin',
    'petugas' => 'Petugas',
    'pasien'  => 'Pasien',
    default   => 'Pengguna',
};
$userDisplay = ($authUser['nama'] ?? 'Pengguna') . ' · ' . $roleLabel;
?>
<div class="ambacare-shell">
    <aside class="ambacare-sidebar d-none d-lg-flex flex-column">
        <div class="p-3 pb-2">
            <a href="<?= e(url($brandHref)) ?>" class="ambacare-brand text-decoration-none">
                <span class="brand-mark" aria-hidden="true">+</span>
                <span>
                    <span class="brand-title"><?= e(APP_NAME) ?></span>
                    <span class="brand-sub"><?= e(APP_TAGLINE) ?></span>
                </span>
            </a>
        </div>
        <div class="px-3 pt-3 pb-2">
            <div class="sidebar-section-label mb-2"><?= e($sectionLabel) ?></div>
            <nav class="nav flex-column gap-1">
                <?php foreach ($navItems as $item): ?>
                    <a href="<?= e(url($item['url'])) ?>"
                       class="ambacare-nav-link <?= $activeNav === $item['key'] ? 'active' : '' ?>">
                        <span><?= e($item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
        <div class="mt-auto p-3 border-top ambacare-border-light small text-muted">
            <a href="<?= e(url('index.php')) ?>" class="text-decoration-none text-muted">Lihat beranda publik</a>
        </div>
    </aside>

    <div class="offcanvas offcanvas-start d-lg-none ambacare-mobile-drawer" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel">
        <div class="offcanvas-header border-bottom ambacare-border-light">
            <div class="ambacare-brand" id="mobileNavLabel">
                <span class="brand-mark" aria-hidden="true">+</span>
                <span>
                    <span class="brand-title"><?= e(APP_NAME) ?></span>
                    <span class="brand-sub"><?= e(APP_TAGLINE) ?></span>
                </span>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="offcanvas">× Tutup</button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <div class="ambacare-user-pill mb-3"><?= e($userDisplay) ?></div>
            <nav class="nav flex-column gap-1 mb-4">
                <?php foreach ($navItems as $item): ?>
                    <a href="<?= e(url($item['url'])) ?>"
                       class="ambacare-nav-link <?= $activeNav === $item['key'] ? 'active' : '' ?>">
                        <span><?= e($item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
            <div class="sidebar-section-label mb-2">Akun</div>
            <div class="d-grid gap-2">
                <a href="<?= e(url('akun/password.php')) ?>" class="btn btn-outline-secondary btn-sm text-start">Ganti password</a>
                <form method="post" action="<?= e(url('logout.php')) ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100 text-start">Keluar</button>
                </form>
            </div>
        </div>
    </div>

    <div class="ambacare-content-wrap">
        <header class="ambacare-topbar">
            <div class="d-flex align-items-center justify-content-between gap-2 w-100">
                <div class="d-flex align-items-center gap-2 d-lg-none">
                    <button class="btn btn-sm btn-outline-secondary px-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-label="Buka menu">
                        ☰
                    </button>
                    <a href="<?= e(url($brandHref)) ?>" class="ambacare-brand text-decoration-none">
                        <span class="brand-mark brand-mark-sm" aria-hidden="true">+</span>
                        <span class="brand-title fs-6"><?= e(APP_NAME) ?></span>
                    </a>
                </div>

                <nav aria-label="breadcrumb" class="d-none d-lg-block">
                    <ol class="breadcrumb mb-0 small">
                        <?php foreach ($breadcrumbs as $idx => $crumb): ?>
                            <?php $isLast = ($idx === count($breadcrumbs) - 1); ?>
                            <?php if (!$isLast && !empty($crumb['url'])): ?>
                                <li class="breadcrumb-item">
                                    <a href="<?= e(url($crumb['url'])) ?>" class="text-decoration-none text-muted"><?= e($crumb['label']) ?></a>
                                </li>
                            <?php else: ?>
                                <li class="breadcrumb-item <?= $isLast ? 'active text-dark fw-medium' : 'text-muted' ?>"><?= e($crumb['label']) ?></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ol>
                </nav>

                <div class="dropdown">
                    <button class="btn btn-sm ambacare-account-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="d-none d-sm-inline"><?= e($userDisplay) ?></span>
                        <span class="d-sm-none"><?= e($authUser['nama'] ?? 'Akun') ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item" href="<?= e(url('akun/password.php')) ?>">Ganti password</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="post" action="<?= e(url('logout.php')) ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="dropdown-item text-danger">Keluar</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="ambacare-main">
            <?php if ($flash): ?>
                <?php
                $alertClass = match ($flash['type']) {
                    'success' => 'alert-success ambacare-alert-success',
                    'danger' => 'alert-danger ambacare-alert-danger',
                    'warning' => 'alert-warning',
                    default => 'alert-info',
                };
                ?>
                <div class="alert <?= $alertClass ?> alert-dismissible fade show py-2 px-3 mb-3" role="alert">
                    <?= e($flash['message']) ?>
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>
<?php endif; ?>