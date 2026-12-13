<?php

require_once __DIR__ . '/../app/bootstrap.php';

require_role('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('jadwal/index.php');
}

verify_csrf();

$id = get_int('id', 0);
$result = delete_row(
    'jadwal_praktik',
    $id,
    'Jadwal praktik tidak dapat dihapus karena sudah digunakan pada kunjungan.'
);

if ($result['ok']) {
    flash('success', 'Jadwal praktik berhasil dihapus.');
} else {
    flash('danger', $result['error']);
}

redirect('jadwal/index.php');
