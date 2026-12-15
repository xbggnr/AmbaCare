<?php

require_once __DIR__ . '/../app/bootstrap.php';

$user = require_role('admin');

$id = get_int('id', 0);
$isEdit = $id > 0;
$form = [
    'dokter_id' => '',
    'hari' => '',
    'jam_mulai' => '08:00',
    'jam_selesai' => '11:00',
    'ruangan' => '',
    'kuota' => '12',
    'aktif' => '1',
];

if ($isEdit) {
    $row = query('SELECT * FROM jadwal_praktik WHERE id = ?', [$id])->fetch();
    if (!$row) {
        not_found('jadwal/index.php', 'Kembali ke daftar jadwal');
    }
    $form = [
        'dokter_id' => (string) $row['dokter_id'],
        'hari' => (string) $row['hari'],
        'jam_mulai' => substr($row['jam_mulai'], 0, 5),
        'jam_selesai' => substr($row['jam_selesai'], 0, 5),
        'ruangan' => $row['ruangan'],
        'kuota' => (string) $row['kuota'],
        'aktif' => (string) $row['aktif'],
    ];
}

$dokterSql = 'SELECT id, nama, spesialisasi, aktif FROM dokter WHERE aktif = 1';
$dokterParams = [];
if ($isEdit && $form['dokter_id'] !== '') {
    $dokterSql .= ' OR id = ?';
    $dokterParams[] = (int) $form['dokter_id'];
}
$dokterSql .= ' ORDER BY nama ASC';
$dokters = query($dokterSql, $dokterParams)->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $form['dokter_id'] = post_str('dokter_id');
    $form['hari'] = post_str('hari');
    $form['jam_mulai'] = substr(post_str('jam_mulai'), 0, 5);
    $form['jam_selesai'] = substr(post_str('jam_selesai'), 0, 5);
    $form['ruangan'] = post_str('ruangan');
    $form['kuota'] = post_str('kuota');
    $form['aktif'] = post_str('aktif', '1');

    $dokterId = (int) $form['dokter_id'];
    $hari = (int) $form['hari'];
    $kuota = (int) $form['kuota'];

    $dokterExists = query('SELECT id FROM dokter WHERE id = ?', [$dokterId])->fetch();
    if (!$dokterExists) {
        $errors[] = 'Pilih dokter yang valid.';
    }
    if ($hari < 1 || $hari > 7) {
        $errors[] = 'Pilih hari praktik yang valid.';
    }
    if (!valid_time_hm($form['jam_mulai']) || !valid_time_hm($form['jam_selesai'])) {
        $errors[] = 'Format jam mulai dan jam selesai tidak valid.';
    } elseif ($form['jam_selesai'] <= $form['jam_mulai']) {
        $errors[] = 'Jam selesai harus lebih besar dari jam mulai.';
    }
    if ($form['ruangan'] === '') {
        $errors[] = 'Nama ruangan wajib diisi.';
    }
    if ($kuota <= 0) {
        $errors[] = 'Kuota pasien harus lebih dari 0.';
    }
    if (!in_array($form['aktif'], ['0', '1'], true)) {
        $errors[] = 'Status jadwal tidak valid.';
    }

    if (empty($errors) && $form['aktif'] === '1') {
        $jamMulaiSql = $form['jam_mulai'] . ':00';
        $jamSelesaiSql = $form['jam_selesai'] . ':00';
        $overlap = query(
            'SELECT id FROM jadwal_praktik
             WHERE dokter_id = ? AND hari = ? AND aktif = 1 AND id <> ?
               AND jam_mulai < ? AND jam_selesai > ?',
            [$dokterId, $hari, $id, $jamSelesaiSql, $jamMulaiSql]
        )->fetch();

        if ($overlap) {
            $errors[] = 'Jadwal bentrok dengan jadwal aktif dokter pada hari dan jam tersebut.';
        }
    }

    if (empty($errors)) {
        $jamMulaiSql = $form['jam_mulai'] . ':00';
        $jamSelesaiSql = $form['jam_selesai'] . ':00';
        if ($isEdit) {
            query(
                'UPDATE jadwal_praktik
                 SET dokter_id = ?, hari = ?, jam_mulai = ?, jam_selesai = ?, ruangan = ?, kuota = ?, aktif = ?
                 WHERE id = ?',
                [$dokterId, $hari, $jamMulaiSql, $jamSelesaiSql, $form['ruangan'], $kuota, (int) $form['aktif'], $id]
            );
            flash('success', 'Jadwal praktik berhasil diperbarui.');
        } else {
            query(
                'INSERT INTO jadwal_praktik (dokter_id, hari, jam_mulai, jam_selesai, ruangan, kuota, aktif)
                 VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$dokterId, $hari, $jamMulaiSql, $jamSelesaiSql, $form['ruangan'], $kuota, (int) $form['aktif']]
            );
            flash('success', 'Jadwal praktik baru berhasil ditambahkan.');
        }
        redirect('jadwal/index.php');
    }
}

$layoutMode = 'app';
$pageTitle = ($isEdit ? 'Edit jadwal praktik' : 'Tambah jadwal praktik') . ' - ' . APP_NAME;
$activeNav = 'jadwal';
$breadcrumbs = [
    ['label' => 'Ruang kerja', 'url' => 'dashboard.php'],
    ['label' => 'Jadwal Praktik', 'url' => 'jadwal/index.php'],
    ['label' => $isEdit ? 'Edit jadwal' : 'Tambah jadwal'],
];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="mb-3">
    <a href="<?= e(url('jadwal/index.php')) ?>" class="small text-decoration-none fw-medium" style="color: var(--blue);">‹ Daftar jadwal praktik</a>
    <h1 class="h3 fw-bold mt-2 mb-1"><?= e($isEdit ? 'Edit jadwal praktik' : 'Tambah jadwal praktik') ?></h1>
    <p class="text-muted small mb-0">Atur jadwal praktik dokter agar tidak bentrok pada hari dan jam yang sama.</p>
</div>

<div class="card ambacare-card">
    <div class="card-body p-4">
        <?= render_errors($errors) ?>

        <form method="post" action="<?= e(url('jadwal/form.php' . ($isEdit ? '?id=' . $id : ''))) ?>" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="dokter_id" class="form-label small fw-medium text-navy">Dokter <span class="text-danger">*</span></label>
                    <select class="form-select" id="dokter_id" name="dokter_id" required>
                        <option value="">Pilih dokter</option>
                        <?php foreach ($dokters as $doc): ?>
                            <option value="<?= e($doc['id']) ?>" <?= $form['dokter_id'] === (string) $doc['id'] ? 'selected' : '' ?>>
                                <?= e($doc['nama']) ?> (<?= e($doc['spesialisasi']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Pilih dokter yang bertugas.</div>
                </div>

                <div class="col-md-6">
                    <label for="hari" class="form-label small fw-medium text-navy">Hari praktik <span class="text-danger">*</span></label>
                    <select class="form-select" id="hari" name="hari" required>
                        <option value="">Pilih hari</option>
                        <?php foreach (hari_list() as $hNum => $hName): ?>
                            <option value="<?= e($hNum) ?>" <?= $form['hari'] === (string) $hNum ? 'selected' : '' ?>><?= e($hName) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Pilih hari praktik.</div>
                </div>

                <div class="col-md-6">
                    <label for="jam_mulai" class="form-label small fw-medium text-navy">Jam mulai <span class="text-danger">*</span></label>
                    <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" value="<?= e($form['jam_mulai']) ?>" required>
                    <div class="invalid-feedback">Jam mulai wajib diisi.</div>
                </div>

                <div class="col-md-6">
                    <label for="jam_selesai" class="form-label small fw-medium text-navy">Jam selesai <span class="text-danger">*</span></label>
                    <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" value="<?= e($form['jam_selesai']) ?>" required>
                    <div class="invalid-feedback">Jam selesai harus lebih besar dari jam mulai.</div>
                </div>

                <div class="col-md-6">
                    <label for="ruangan" class="form-label small fw-medium text-navy">Ruangan <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control"
                           id="ruangan"
                           name="ruangan"
                           value="<?= e($form['ruangan']) ?>"
                           placeholder="Contoh: Ruang 01"
                           maxlength="50"
                           required>
                    <div class="invalid-feedback">Ruangan wajib diisi.</div>
                </div>

                <div class="col-md-3">
                    <label for="kuota" class="form-label small fw-medium text-navy">Kuota <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="kuota" name="kuota" value="<?= e($form['kuota']) ?>" min="1" required>
                    <div class="invalid-feedback">Kuota minimal 1.</div>
                </div>

                <div class="col-md-3">
                    <label for="aktif" class="form-label small fw-medium text-navy">Status <span class="text-danger">*</span></label>
                    <select class="form-select" id="aktif" name="aktif" required>
                        <option value="1" <?= $form['aktif'] === '1' ? 'selected' : '' ?>>Aktif</option>
                        <option value="0" <?= $form['aktif'] === '0' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="<?= e(url('jadwal/index.php')) ?>" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary fw-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
