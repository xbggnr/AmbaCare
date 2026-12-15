<?php

require_once __DIR__ . '/app/bootstrap.php';

$u = current_user();
if ($u !== null) {
    redirect(($u['role'] ?? '') === 'pasien' ? 'portal/dashboard.php' : 'dashboard.php');
}

$errors = [];
$form = ['nama' => '', 'username' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $form['nama'] = post_str('nama');
    $form['username'] = post_str('username');
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['password_confirm'] ?? '');

    if (mb_strlen($form['nama']) < 3 || mb_strlen($form['nama']) > 100) {
        $errors[] = 'Nama lengkap harus terdiri dari 3 sampai 100 karakter.';
    }
    if (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $form['username'])) {
        $errors[] = 'Username harus 3 sampai 50 karakter (huruf, angka, titik, garis bawah, atau hubung).';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Kata sandi minimal 8 karakter.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Konfirmasi kata sandi tidak sama.';
    }

    if (empty($errors)) {
        $exists = query('SELECT id FROM users WHERE username = ?', [$form['username']])->fetch();
        if ($exists) {
            $errors[] = 'Username sudah digunakan.';
        }
    }

    if (empty($errors)) {
        try {
            query(
                'INSERT INTO users (username, password_hash, nama, role, aktif) VALUES (?, ?, ?, ?, ?)',
                [$form['username'], password_hash($password, PASSWORD_DEFAULT), $form['nama'], 'pasien', 1]
            );
            $newId = (int) db()->lastInsertId();
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id'       => $newId,
                'username' => $form['username'],
                'nama'     => $form['nama'],
                'role'     => 'pasien',
            ];
            flash('success', 'Akun berhasil dibuat. Silakan lengkapi data diri Anda.');
            redirect('portal/profil.php');
        } catch (PDOException $ex) {
            if ((string) $ex->getCode() === '23000') {
                $errors[] = 'Username sudah digunakan.';
            } else {
                throw $ex;
            }
        }
    }
}

$layoutMode = 'auth';
$pageTitle = 'Daftar Akun - ' . APP_NAME;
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

        <h1 class="h3 fw-bold mb-1">Daftar Akun Pasien</h1>
        <p class="text-muted small mb-4">Buat akun pasien untuk mengakses portal pasien.</p>

        <?= render_errors($errors) ?>

        <form method="post" action="<?= e(url('register.php')) ?>" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="nama" class="form-label fw-medium small text-navy">Nama lengkap</label>
                <input type="text" class="form-control" id="nama" name="nama"
                       value="<?= e($form['nama']) ?>" placeholder="Masukkan nama lengkap"
                       minlength="3" maxlength="100" required autofocus>
                <div class="invalid-feedback">Nama lengkap minimal 3 karakter.</div>
            </div>

            <div class="mb-3">
                <label for="username" class="form-label fw-medium small text-navy">Nama pengguna</label>
                <input type="text" class="form-control" id="username" name="username"
                       value="<?= e($form['username']) ?>" placeholder="Contoh: budi.santoso"
                       pattern="[a-zA-Z0-9._\-]{3,50}" maxlength="50"
                       autocomplete="username" required>
                <div class="invalid-feedback">Username minimal 3 karakter tanpa spasi.</div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-medium small text-navy">Kata sandi</label>
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Minimal 8 karakter" minlength="8"
                       autocomplete="new-password" required>
                <div class="invalid-feedback">Kata sandi minimal 8 karakter.</div>
            </div>

            <div class="mb-4">
                <label for="password_confirm" class="form-label fw-medium small text-navy">Konfirmasi kata sandi</label>
                <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                       placeholder="Ulangi kata sandi" data-match-target="#password"
                       autocomplete="new-password" required>
                <div class="invalid-feedback">Konfirmasi kata sandi harus sama.</div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">Daftar</button>
        </form>

        <a href="<?= e(url('login.php')) ?>" class="small text-decoration-none fw-medium" style="color: var(--blue);">
            &lsaquo; Sudah punya akun? Masuk
        </a>
    </div>
</div>
<?php require __DIR__ . '/app/layout/footer.php'; ?>