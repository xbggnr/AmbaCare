<?php

require_once __DIR__ . '/../app/bootstrap.php';

require_role('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dokter/index.php');
}

verify_csrf();

$id = get_int('id', 0);
$result = delete_row(
    'dokter',
    $id,
    'Dokter tidak dapat dihapus karena masih memiliki jadwal praktik.'
);

if ($result['ok']) {
    flash('success', 'Data dokter berhasil dihapus.');
} else {
    flash('danger', $result['error']);
}

redirect('dokter/index.php');
