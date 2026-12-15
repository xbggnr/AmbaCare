<?php

require_once __DIR__ . '/../app/bootstrap.php';

$user = require_login();

$id = get_int('id', 0);
$isEdit = $id > 0;
$form = [
    'nik' => '',
    'nama' => '',
    'tanggal_lahir' => '',
    'jenis_kelamin' => '',
    'no_hp' => '',
    'golongan_darah' => '',
    'alamat' => '',
    'alergi' => '',
];

if ($isEdit) {
    $row = query('SELECT * FROM pasien WHERE id = ?', [$id])->fetch();
    if (!$row) {
        not_found('pasien/index.php', 'Kembali ke daftar pasien');
    }
    $form = array_merge($form, $row);
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $form['nik'] = post_str('nik');
    $form['nama'] = post_str('nama');
    $form['tanggal_lahir'] = post_str('tanggal_lahir');
    $form['jenis_kelamin'] = post_str('jenis_kelamin');
    $form['no_hp'] = post_str('no_hp');
    $form['golongan_darah'] = post_str('golongan_darah');
    $form['alamat'] = post_str('alamat');
    $form['alergi'] = post_str('alergi');

    if (!preg_match('/^\d{16}$/', $form['nik'])) {
        $errors[] = 'NIK harus terdiri dari 16 digit angka.';
    }
    if ($form['nama'] === '') {
        $errors[] = 'Nama lengkap wajib diisi.';
    }
    if (!valid_date($form['tanggal_lahir']) || $form['tanggal_lahir'] > date('Y-m-d')) {
        $errors[] = 'Tanggal lahir tidak valid.';
    }
    if (!in_array($form['jenis_kelamin'], ['L', 'P'], true)) {
        $errors[] = 'Jenis kelamin wajib dipilih.';
    }
    if (!preg_match('/^[0-9+\-\s]{8,20}$/', $form['no_hp'])) {
        $errors[] = 'Nomor HP harus terdiri dari 8–20 karakter angka atau tanda + / -.';
    }
    if (!in_array($form['golongan_darah'], ['', 'A', 'B', 'AB', 'O'], true)) {
        $errors[] = 'Golongan darah tidak valid.';
    }
    if ($form['alamat'] === '') {
        $errors[] = 'Alamat wajib diisi.';
    }

    if (empty($errors)) {
        $dup = query('SELECT id FROM pasien WHERE nik = ? AND id <> ?', [$form['nik'], $id])->fetch();
        if ($dup) {
            $errors[] = 'NIK sudah terdaftar pada pasien lain.';
        }
    }

    if (empty($errors)) {
        try {
            if ($isEdit) {
                query(
                    'UPDATE pasien
                     SET nik = ?, nama = ?, tanggal_lahir = ?, jenis_kelamin = ?, no_hp = ?, golongan_darah = ?, alamat = ?, alergi = ?
                     WHERE id = ?',
                    [
                        $form['nik'],
                        $form['nama'],
                        $form['tanggal_lahir'],
                        $form['jenis_kelamin'],
                        $form['no_hp'],
                        $form['golongan_darah'],
                        $form['alamat'],
                        $form['alergi'],
                        $id,
                    ]
                );
                flash('success', 'Data pasien ' . no_rm($id) . ' berhasil diperbarui.');
                redirect('pasien/detail.php?id=' . $id);
            } else {
                query(
                    'INSERT INTO pasien (nik, nama, tanggal_lahir, jenis_kelamin, no_hp, golongan_darah, alamat, alergi)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $form['nik'],
                        $form['nama'],
                        $form['tanggal_lahir'],
                        $form['jenis_kelamin'],
                        $form['no_hp'],
                        $form['golongan_darah'],
                        $form['alamat'],
                        $form['alergi'],
                    ]
                );
                $newId = (int) db()->lastInsertId();
                flash('success', 'Pasien baru berhasil ditambahkan dengan No. RM ' . no_rm($newId) . '.');
                redirect('pasien/index.php');
            }
        } catch (PDOException $ex) {
            if ((string) $ex->getCode() === '23000') {
                $errors[] = 'NIK sudah terdaftar pada pasien lain.';
            } else {
                throw $ex;
            }
        }
    }
}

$layoutMode = 'app';
$pageTitle = ($isEdit ? 'Edit pasien' : 'Tambah pasien') . ' - ' . APP_NAME;
$activeNav = 'pasien';
$breadcrumbs = [
    ['label' => 'Ruang kerja', 'url' => 'dashboard.php'],
    ['label' => 'Pasien', 'url' => 'pasien/index.php'],
    ['label' => $isEdit ? 'Edit pasien' : 'Tambah pasien'],
];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="mb-3">
    <a href="<?= e(url('pasien/index.php')) ?>" class="small text-decoration-none fw-medium" style="color: var(--blue);">‹ Daftar pasien</a>
    <h1 class="h3 fw-bold mt-2 mb-1"><?= e($isEdit ? 'Edit pasien' : 'Tambah pasien') ?></h1>
    <p class="text-muted small mb-0">
        <?= $isEdit ? 'Perbarui data identitas pasien (' . e(no_rm($id)) . ').' : 'Isi data pasien. No. RM dibuat otomatis setelah data disimpan.' ?>
    </p>
</div>

<div class="card ambacare-card">
    <div class="card-body p-4">
        <?= render_errors($errors) ?>

        <form method="post" action="<?= e(url('pasien/form.php' . ($isEdit ? '?id=' . $id : ''))) ?>" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nik" class="form-label small fw-medium text-navy">NIK <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control"
                           id="nik"
                           name="nik"
                           value="<?= e($form['nik']) ?>"
                           placeholder="Masukkan 16 digit NIK"
                           pattern="\d{16}"
                           maxlength="16"
                           required>
                    <div class="invalid-feedback">NIK harus tepat 16 digit angka.</div>
                </div>

                <div class="col-md-6">
                    <label for="nama" class="form-label small fw-medium text-navy">Nama lengkap <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control"
                           id="nama"
                           name="nama"
                           value="<?= e($form['nama']) ?>"
                           placeholder="Masukkan nama sesuai identitas"
                           maxlength="100"
                           required>
                    <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
                </div>

                <div class="col-md-6">
                    <label for="tanggal_lahir" class="form-label small fw-medium text-navy">Tanggal lahir <span class="text-danger">*</span></label>
                    <input type="date"
                           class="form-control"
                           id="tanggal_lahir"
                           name="tanggal_lahir"
                           value="<?= e($form['tanggal_lahir']) ?>"
                           max="<?= e(date('Y-m-d')) ?>"
                           required>
                    <div class="invalid-feedback">Tanggal lahir valid wajib diisi.</div>
                </div>

                <div class="col-md-6">
                    <label for="jenis_kelamin" class="form-label small fw-medium text-navy">Jenis kelamin <span class="text-danger">*</span></label>
                    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option value="L" <?= $form['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= $form['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                    <div class="invalid-feedback">Pilih jenis kelamin pasien.</div>
                </div>

                <div class="col-md-6">
                    <label for="no_hp" class="form-label small fw-medium text-navy">No. HP <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control"
                           id="no_hp"
                           name="no_hp"
                           value="<?= e($form['no_hp']) ?>"
                           placeholder="Contoh: 081200000000"
                           maxlength="20"
                           required>
                    <div class="invalid-feedback">Nomor HP wajib diisi.</div>
                </div>

                <div class="col-md-6">
                    <label for="golongan_darah" class="form-label small fw-medium text-navy">Golongan darah</label>
                    <select class="form-select" id="golongan_darah" name="golongan_darah">
                        <option value="">Pilih golongan darah</option>
                        <?php foreach (['A', 'B', 'AB', 'O'] as $goldar): ?>
                            <option value="<?= e($goldar) ?>" <?= $form['golongan_darah'] === $goldar ? 'selected' : '' ?>><?= e($goldar) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="alamat" class="form-label small fw-medium text-navy">Alamat <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control"
                           id="alamat"
                           name="alamat"
                           value="<?= e($form['alamat']) ?>"
                           placeholder="Masukkan alamat lengkap"
                           required>
                    <div class="invalid-feedback">Alamat wajib diisi.</div>
                </div>

                <div class="col-md-6">
                    <label for="alergi" class="form-label small fw-medium text-navy">Alergi</label>
                    <input type="text"
                           class="form-control"
                           id="alergi"
                           name="alergi"
                           value="<?= e($form['alergi']) ?>"
                           placeholder="Isi bila ada alergi obat atau makanan"
                           maxlength="255">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="<?= e(url($isEdit ? 'pasien/detail.php?id=' . $id : 'pasien/index.php')) ?>" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary fw-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
