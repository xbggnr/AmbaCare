<?php

require_once __DIR__ . '/../app/bootstrap.php';

$user = require_pasien(true);
$pasien = current_pasien();
$hasData = $pasien !== null;
$isEditMode = !$hasData || get_int('edit', 0) === 1;

$form = [
    'nik'            => $hasData ? $pasien['nik']            : '',
    'nama'           => $hasData ? $pasien['nama']           : $user['nama'],
    'tanggal_lahir'  => $hasData ? $pasien['tanggal_lahir']  : '',
    'jenis_kelamin'  => $hasData ? $pasien['jenis_kelamin']  : '',
    'no_hp'          => $hasData ? $pasien['no_hp']          : '',
    'alamat'         => $hasData ? $pasien['alamat']         : '',
    'golongan_darah' => $hasData ? $pasien['golongan_darah'] : '',
    'alergi'         => $hasData ? $pasien['alergi']         : '',
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $form['nama']           = post_str('nama');
    $form['tanggal_lahir']  = post_str('tanggal_lahir');
    $form['jenis_kelamin']  = post_str('jenis_kelamin');
    $form['no_hp']          = post_str('no_hp');
    $form['alamat']         = post_str('alamat');
    $form['golongan_darah'] = post_str('golongan_darah');
    $form['alergi']         = post_str('alergi');
    if (!$hasData) {
        $form['nik'] = post_str('nik');
    }

    if (!$hasData) {
        if (!preg_match('/^\d{16}$/', $form['nik'])) {
            $errors[] = 'NIK harus terdiri dari 16 digit angka.';
        } elseif (query('SELECT id FROM pasien WHERE nik = ?', [$form['nik']])->fetch()) {
            $errors[] = 'NIK sudah terdaftar. Hubungi petugas pendaftaran.';
        }
    }
    if ($form['nama'] === '' || mb_strlen($form['nama']) > 100) {
        $errors[] = 'Nama lengkap wajib diisi (maksimal 100 karakter).';
    }
    if (!valid_date($form['tanggal_lahir']) || $form['tanggal_lahir'] < '1900-01-01' || $form['tanggal_lahir'] > date('Y-m-d')) {
        $errors[] = 'Tanggal lahir tidak valid.';
    }
    if (!in_array($form['jenis_kelamin'], ['L', 'P'], true)) {
        $errors[] = 'Jenis kelamin wajib dipilih.';
    }
    if (!preg_match('/^[0-9+\-\s]{8,20}$/', $form['no_hp'])) {
        $errors[] = 'Nomor HP harus terdiri dari 8–20 karakter angka atau tanda + / -.';
    }
    if ($form['alamat'] === '') {
        $errors[] = 'Alamat wajib diisi.';
    }
    if (!in_array($form['golongan_darah'], ['', 'A', 'B', 'AB', 'O'], true)) {
        $errors[] = 'Golongan darah tidak valid.';
    }
    if (mb_strlen($form['alergi']) > 255) {
        $errors[] = 'Alergi maksimal 255 karakter.';
    }

    if (empty($errors)) {
        if ($hasData) {
            query(
                'UPDATE pasien
                 SET nama = ?, tanggal_lahir = ?, jenis_kelamin = ?, no_hp = ?,
                     alamat = ?, golongan_darah = ?, alergi = ?
                 WHERE id = ?',
                [$form['nama'], $form['tanggal_lahir'], $form['jenis_kelamin'], $form['no_hp'],
                 $form['alamat'], $form['golongan_darah'], $form['alergi'], (int) $pasien['id']]
            );
            flash('success', 'Data diri berhasil diperbarui.');
            redirect('portal/profil.php');
        } else {
            query(
                'INSERT INTO pasien (user_id, nik, nama, tanggal_lahir, jenis_kelamin, no_hp, alamat, golongan_darah, alergi)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [(int) $user['id'], $form['nik'], $form['nama'], $form['tanggal_lahir'],
                 $form['jenis_kelamin'], $form['no_hp'], $form['alamat'],
                 $form['golongan_darah'], $form['alergi']]
            );
            flash('success', 'Data diri berhasil disimpan. Selamat datang di portal pasien.');
            redirect('portal/dashboard.php');
        }
    }

    $isEditMode = true;
}

$layoutMode = 'app';
$pageTitle = 'Data Diri - ' . APP_NAME;
$activeNav = 'profil';
$breadcrumbs = [['label' => 'Portal pasien', 'url' => 'portal/dashboard.php'], ['label' => 'Data Diri']];
require __DIR__ . '/../app/layout/header.php';
?>

<?php if (!$isEditMode && $hasData): ?>
    <div class="welcome-banner mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="doc-avatar" style="width:56px;height:56px;border-radius:16px;font-size:1.4rem;background:#fff;background-image:none;color:var(--blue-dark);"><?= e(strtoupper(substr((string) $pasien['nama'], 0, 1))) ?></div>
            <div>
                <div class="small opacity-75 mb-1"><i class="bi bi-person-vcard me-1"></i>Data diri</div>
                <h1 class="h3 fw-bold mb-1"><?= e($pasien['nama']) ?></h1>
                <p class="mb-0 opacity-75"><?= e(no_rm((int) $pasien['id'])) ?></p>
            </div>
        </div>
        <a href="<?= e(url('portal/profil.php?edit=1')) ?>" class="btn btn-light-cta"><i class="bi bi-pencil me-1"></i>Edit data diri</a>
    </div>

    <div class="card ambacare-card" style="max-width: 720px;">
        <div class="card-header bg-white border-bottom ambacare-border-light py-3 px-3 px-md-4">
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-person-vcard"></i>Informasi identitas</h2>
        </div>
        <div class="card-body p-3 p-md-4">

            <dl class="row small mb-0">
                <dt class="col-sm-4 text-muted fw-normal">No. Rekam Medis</dt>
                <dd class="col-sm-8 fw-medium text-navy mb-3"><?= e(no_rm((int) $pasien['id'])) ?></dd>

                <dt class="col-sm-4 text-muted fw-normal">NIK</dt>
                <dd class="col-sm-8 mb-3"><?= e($pasien['nik']) ?></dd>

                <dt class="col-sm-4 text-muted fw-normal">Nama lengkap</dt>
                <dd class="col-sm-8 fw-medium mb-3"><?= e($pasien['nama']) ?></dd>

                <dt class="col-sm-4 text-muted fw-normal">Tanggal lahir</dt>
                <dd class="col-sm-8 mb-3">
                    <?= e(format_tanggal($pasien['tanggal_lahir'])) ?>
                    (<?= e(hitung_umur($pasien['tanggal_lahir'])) ?> tahun)
                </dd>

                <dt class="col-sm-4 text-muted fw-normal">Jenis kelamin</dt>
                <dd class="col-sm-8 mb-3"><?= $pasien['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></dd>

                <dt class="col-sm-4 text-muted fw-normal">No. HP</dt>
                <dd class="col-sm-8 mb-3"><?= e($pasien['no_hp']) ?></dd>

                <dt class="col-sm-4 text-muted fw-normal">Golongan darah</dt>
                <dd class="col-sm-8 mb-3"><?= e($pasien['golongan_darah'] ?: '-') ?></dd>

                <dt class="col-sm-4 text-muted fw-normal">Alergi</dt>
                <dd class="col-sm-8 mb-3"><?= e($pasien['alergi'] ?: '-') ?></dd>

                <dt class="col-sm-4 text-muted fw-normal">Alamat</dt>
                <dd class="col-sm-8 mb-0"><?= nl2br(e($pasien['alamat'])) ?></dd>
            </dl>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="<?= e(url('portal/dashboard.php')) ?>" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>
    </div>

<?php else: ?>
    <div class="welcome-banner mb-4">
        <div class="small opacity-75 mb-1"><i class="bi bi-person-vcard me-1"></i>Portal pasien</div>
        <h1 class="h3 fw-bold mb-1"><?= e($hasData ? 'Edit data diri' : 'Lengkapi data diri') ?></h1>
        <p class="mb-0 opacity-75">
            <?= e($hasData
                ? 'Perbarui data diri Anda. NIK tidak dapat diubah setelah tersimpan.'
                : 'Data ini wajib dilengkapi sebelum Anda dapat mengajukan kunjungan.') ?>
        </p>
    </div>

    <div class="card ambacare-card" style="max-width: 720px;">
        <div class="card-header bg-white border-bottom ambacare-border-light py-3 px-3 px-md-4">
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-pencil-square"></i>Formulir data diri</h2>
        </div>
        <div class="card-body p-3 p-md-4">
            <?= render_errors($errors) ?>

            <form method="post" action="<?= e(url('portal/profil.php' . ($hasData ? '?edit=1' : ''))) ?>" class="needs-validation" novalidate>
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nik" class="form-label small fw-medium text-navy">NIK <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nik" name="nik"
                               value="<?= e($form['nik']) ?>"
                               pattern="\d{16}" maxlength="16"
                               placeholder="16 digit angka"
                               <?= $hasData ? 'readonly' : 'required' ?>>
                        <?php if ($hasData): ?>
                            <div class="form-text">NIK terkunci setelah tersimpan.</div>
                        <?php else: ?>
                            <div class="invalid-feedback">NIK harus 16 digit angka.</div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="nama" class="form-label small fw-medium text-navy">Nama lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama" name="nama"
                               value="<?= e($form['nama']) ?>" maxlength="100" required>
                        <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal_lahir" class="form-label small fw-medium text-navy">Tanggal lahir <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                               value="<?= e($form['tanggal_lahir']) ?>"
                               min="1900-01-01" max="<?= e(date('Y-m-d')) ?>" required>
                        <div class="invalid-feedback">Tanggal lahir wajib diisi.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="jenis_kelamin" class="form-label small fw-medium text-navy">Jenis kelamin <span class="text-danger">*</span></label>
                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih</option>
                            <option value="L" <?= $form['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="P" <?= $form['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                        <div class="invalid-feedback">Jenis kelamin wajib dipilih.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="no_hp" class="form-label small fw-medium text-navy">No. HP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp"
                               value="<?= e($form['no_hp']) ?>" maxlength="20" required>
                        <div class="invalid-feedback">Nomor HP wajib diisi.</div>
                    </div>

                    <div class="col-md-3">
                        <label for="golongan_darah" class="form-label small fw-medium text-navy">Gol. darah</label>
                        <select class="form-select" id="golongan_darah" name="golongan_darah">
                            <option value="">-</option>
                            <?php foreach (['A', 'B', 'AB', 'O'] as $g): ?>
                                <option value="<?= e($g) ?>" <?= $form['golongan_darah'] === $g ? 'selected' : '' ?>><?= e($g) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="alergi" class="form-label small fw-medium text-navy">Alergi</label>
                        <input type="text" class="form-control" id="alergi" name="alergi"
                               value="<?= e($form['alergi']) ?>" maxlength="255" placeholder="Opsional">
                    </div>

                    <div class="col-12">
                        <label for="alamat" class="form-label small fw-medium text-navy">Alamat <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="2" required><?= e($form['alamat']) ?></textarea>
                        <div class="invalid-feedback">Alamat wajib diisi.</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="<?= e(url($hasData ? 'portal/profil.php' : 'portal/dashboard.php')) ?>" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary fw-semibold">Simpan data diri</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../app/layout/footer.php'; ?>