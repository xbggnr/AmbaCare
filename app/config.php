<?php

$host = $_SERVER['HTTP_HOST'] ?? '';
$is_local = ($host === '' || strpos($host, 'localhost') === 0 || strpos($host, '127.0.0.1:3307'));

if (!$is_local) {
    if (file_exists(__DIR__ . '/config.hosting.php')) {
        include __DIR__ . '/config.hosting.php';
    } elseif (file_exists(dirname(__DIR__) . '/config.hosting.php')) {
        include dirname(__DIR__) . '/config.hosting.php';
    }
}

if (!defined('DB_HOST')) {
    define('DB_HOST', $server ?? ($db_host ?? '127.0.0.1:3307'));
}
if (!defined('DB_NAME')) {
    define('DB_NAME', $nama_database ?? ($db_name ?? 'ambacare_clinic'));
}
if (!defined('DB_USER')) {
    define('DB_USER', $user ?? ($db_user ?? 'root'));
}
if (!defined('DB_PASS')) {
    define('DB_PASS', $password ?? ($db_pass ?? ''));
}
define('APP_NAME', 'AmbaCare');
define('APP_TAGLINE', 'Klinik Inklusif');
define('CLINIC_ADDRESS', 'Jl. Ngawi Timur No. 1, Ngawi, Jawa Tengah');
define('CLINIC_PHONE',   '(62) 821-9382-0392');
define('CLINIC_HOURS',   'Senin - Sabtu, 08.00 - 20.00');

$appRoot = str_replace('\\', '/', dirname(__DIR__));
$docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
$baseUrl = '';

if ($docRoot !== '' && stripos($appRoot, $docRoot) === 0) {
    $baseUrl = rtrim(substr($appRoot, strlen($docRoot)), '/');
} elseif (!empty($_SERVER['SCRIPT_FILENAME']) && !empty($_SERVER['SCRIPT_NAME'])) {
    $scriptDir = str_replace('\\', '/', dirname(realpath($_SERVER['SCRIPT_FILENAME']) ?: ''));
    if (stripos($scriptDir, $appRoot) === 0) {
        $relDir = trim(substr($scriptDir, strlen($appRoot)), '/');
        $urlDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        if ($relDir !== '') {
            $suffix = '/' . $relDir;
            if (strlen($urlDir) >= strlen($suffix) && substr($urlDir, -strlen($suffix)) === $suffix) {
                $urlDir = substr($urlDir, 0, -strlen($suffix));
            }
        }
        $baseUrl = $urlDir;
    }
}

define('BASE_URL', $baseUrl);
