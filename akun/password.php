<?php

require_once __DIR__ . '/../app/bootstrap.php';

$user = require_login_any();
$isPasien = ($user['role'] ?? '') === 'pasien';
$backUrl  = $isPasien ? 'portal/dashboard.php' : 'dashboard.php';
$backRoot = $isPasien ? 'Portal pasien' : 'Ruang kerja';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $oldPassword = (string) ($_POST['password_lama'] ?? '');
    $newPassword = (string) ($_POST['password_baru'] ?? '');
    $confirmPassword = (string) ($_POST['konfirmasi_password'] ?? '');

    if ($oldPassword === '') {
        $errors[] = 'Password lama wajib diisi.';
    }
    if (strlen($newPassword) < 8) {
        $errors[] = 'Password baru minimal 8 karakter.';
    }
    if ($newPassword !== $confirmPassword) {
        $errors[] = 'Konfirmasi password baru tidak cocok.';
    }

    if (empty($errors)) {
        $account = query('SELECT password_hash FROM users WHERE id = ?', [$user['id']])->fetch();
        if (!$account || !password_verify($oldPassword, $account['password_hash'])) {
            $errors[] = 'Password lama tidak sesuai.';
        } else {
            $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
            query('UPDATE users SET password_hash = ? WHERE id = ?', [$newHash, $user['id']]);
            flash('success', 'Password berhasil diperbarui.');
            redirect('akun/password.php');
        }
    }
}

$layoutMode = 'app';
$pageTitle = 'Ganti password - ' . APP_NAME;
$activeNav = '';
$breadcrumbs = [
    ['label' => $backRoot, 'url' => $backUrl],
    ['label' => 'Akun'],
    ['label' => 'Ganti password'],
];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="mb-3">
    <a href="<?= e(url('dashboard.php')) ?>" class="small text-decoration-none fw-medium" style="color: var(--blue);">‹ Dashboard</a>
    <h1 class="h3 fw-bold mt-2 mb-1">Ganti password</h1>
    <p class="text-muted small mb-0">Perbarui kata sandi akun yang sedang digunakan.</p>
</div>

<div class="card ambacare-card" style="max-width: 540px;">
    <div class="card-body p-4">
        <?= render_errors($errors) ?>

        <form method="post" action="<?= e(url('akun/password.php')) ?>" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="password_lama" class="form-label small fw-medium text-navy">Password lama <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="password_lama" name="password_lama" placeholder="Masukkan password lama" required>
                <div class="invalid-feedback">Password lama wajib diisi.</div>
            </div>

            <div class="mb-3">
                <label for="password_baru" class="form-label small fw-medium text-navy">Password baru <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="password_baru" name="password_baru" placeholder="Masukkan password baru" minlength="8" required>
                <div class="form-text">Minimal 8 karakter.</div>
                <div class="invalid-feedback">Password baru minimal 8 karakter.</div>
            </div>

            <div class="mb-4">
                <label for="konfirmasi_password" class="form-label small fw-medium text-navy">Konfirmasi password baru <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" placeholder="Ulangi password baru" minlength="8" data-match-target="#password_baru" required>
                <div class="invalid-feedback">Konfirmasi password baru harus sama.</div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= e(url('dashboard.php')) ?>" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary fw-semibold">Simpan password</button>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
