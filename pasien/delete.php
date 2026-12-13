<?php

require_once __DIR__ . '/../app/bootstrap.php';

require_role('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pasien/index.php');
}

verify_csrf();

$id = get_int('id', 0);
$result = delete_row(
    'pasien',
    $id,
    'Pasien tidak dapat dihapus karena sudah memiliki riwayat kunjungan.'
);

if ($result['ok']) {
    flash('success', 'Data pasien berhasil dihapus.');
} else {
    flash('danger', $result['error']);
}

redirect('pasien/index.php');
