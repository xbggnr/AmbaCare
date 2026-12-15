<?php

require_once __DIR__ . '/app/bootstrap.php';

if (current_user() !== null) {
    $u = current_user();
    redirect(($u['role'] ?? '') === 'pasien' ? 'portal/dashboard.php' : 'dashboard.php');
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = post_str('username');
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = query(
            'SELECT id, username, password_hash, nama, role, aktif FROM users WHERE username = ?',
            [$username]
        );
        $account = $stmt->fetch();

        if ($account && (int) $account['aktif'] === 1 && password_verify($password, $account['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $account['id'],
                'username' => $account['username'],
                'nama' => $account['nama'],
                'role' => $account['role'],
            ];
            flash('success', 'Selamat datang, ' . $account['nama'] . '.');
            redirect($account['role'] === 'pasien' ? 'portal/dashboard.php' : 'dashboard.php');
        }

        $error = 'Username atau password salah.';
    }
}

$flash = pull_flash();
$layoutMode = 'auth';
$pageTitle = 'Masuk - ' . APP_NAME;
require __DIR__ . '/app/layout/header.php';
?>
<div class="card ambacare-card shadow-sm ambacare-login-card">
    <div class="card-body p-4 p-md-5">
        <div class="ambacare-brand mb-4">
            <span class="brand-mark" aria-hidden="true">+</span>
            <span>
                <span class="brand-title"><?= e(APP_NAME) ?></span>
                <span class="brand-sub"><?= e(APP_TAGLINE) ?></span>
            </span>
        </div>

        <h1 class="h3 fw-bold mb-1">Masuk ke <?= e(APP_NAME) ?></h1>
        <p class="text-muted small mb-4">Akses untuk pasien, petugas, dan admin klinik.</p>

        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?> py-2 px-3 small mb-3" role="alert">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert ambacare-alert-danger py-2 px-3 small mb-3" role="alert">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('login.php')) ?>" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="username" class="form-label fw-medium small text-navy">Nama pengguna</label>
                <input type="text" class="form-control" id="username" name="username"
                       value="<?= e($username) ?>" placeholder="Masukkan username"
                       autocomplete="username" required autofocus>
                <div class="invalid-feedback">Username wajib diisi.</div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-medium small text-navy">Kata sandi</label>
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                <div class="invalid-feedback">Kata sandi wajib diisi.</div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">Masuk</button>
        </form>

        <div class="d-flex justify-content-between align-items-center">
            <a href="<?= e(url('index.php')) ?>" class="small text-decoration-none fw-medium" style="color: var(--blue);">
                &lsaquo; Kembali ke beranda
            </a>
            <a href="<?= e(url('register.php')) ?>" class="small text-decoration-none fw-medium" style="color: var(--blue);">
                Belum punya akun? Daftar
            </a>
        </div>
    </div>
</div>
<?php require __DIR__ . '/app/layout/footer.php'; ?>