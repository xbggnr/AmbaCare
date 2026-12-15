<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/kunjungan.php';
require_once __DIR__ . '/config.php';

date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    $cookiePath = BASE_URL === '' ? '/' : BASE_URL . '/';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $cookiePath,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (!headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
}

require_once __DIR__ . '/helpers.php';
