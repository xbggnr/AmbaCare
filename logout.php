<?php

require_once __DIR__ . '/app/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $u = current_user();
    if ($u !== null) {
        redirect(($u['role'] ?? '') === 'pasien' ? 'portal/dashboard.php' : 'dashboard.php');
    }
    redirect('login.php');
}

verify_csrf();

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}
session_destroy();

session_start();
flash('success', 'Anda telah keluar dari sistem.');
redirect('login.php');
