<?php

require_once __DIR__ . '/../app/bootstrap.php';

require_role('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('kunjungan/index.php');
}

verify_csrf();

$id = get_int('id', 0);
$visit = query('SELECT id, status FROM kunjungan WHERE id = ?', [$id])->fetch();

if (!$visit) {
    flash('danger', 'Data kunjungan tidak ditemukan.');
    redirect('kunjungan/index.php');
}

if ($visit['status'] !== 'batal') {
    flash('danger', 'Hanya kunjungan berstatus Batal yang dapat dihapus.');
    redirect('kunjungan/index.php');
}

$result = delete_row(
    'kunjungan',
    $id,
    'Kunjungan tidak dapat dihapus karena masih terkait dengan data lain.'
);

if ($result['ok']) {
    flash('success', 'Data kunjungan berhasil dihapus.');
} else {
    flash('danger', $result['error']);
}

redirect('kunjungan/index.php');
