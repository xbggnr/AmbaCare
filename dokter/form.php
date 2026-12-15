<?php

require_once __DIR__ . '/../app/bootstrap.php';

$user = require_role('admin');

$id = get_int('id', 0);
$isEdit = $id > 0;
$form = [
    'nama' => '',
    'spesialisasi' => '',
    'no_sip' => '',
    'no_hp' => '',
    'aktif' => '1',
];

if ($isEdit) {
    $row = query('SELECT * FROM dokter WHERE id = ?', [$id])->fetch();
    if (!$row) {
        not_found('dokter/index.php', 'Kembali ke daftar dokter');
    }
    $form = [
        'nama' => $row['nama'],
        'spesialisasi' => $row['spesialisasi'],
        'no_sip' => $row['no_sip'],
        'no_hp' => $row['no_hp'],
        'aktif' => (string) $row['aktif'],
    ];
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $form['nama'] = post_str('nama');
    $form['spesialisasi'] = post_str('spesialisasi');
    $form['no_sip'] = post_str('no_sip');
    $form['no_hp'] = post_str('no_hp');
    $form['aktif'] = post_str('aktif', '1');

    if ($form['nama'] === '') {
        $errors[] = 'Nama dokter wajib diisi.';
    }
    if ($form['spesialisasi'] === '') {
        $errors[] = 'Spesialisasi wajib diisi.';
    }
    if ($form['no_sip'] === '') {
        $errors[] = 'Nomor SIP wajib diisi.';
    }
    if (!preg_match('/^[0-9+\-\s]{8,20}$/', $form['no_hp'])) {
        $errors[] = 'Nomor HP harus terdiri dari 8–20 karakter angka atau tanda + / -.';
    }
    if (!in_array($form['aktif'], ['0', '1'], true)) {
        $errors[] = 'Status dokter tidak valid.';
    }

    if (empty($errors)) {
        $dup = query('SELECT id FROM dokter WHERE no_sip = ? AND id <> ?', [$form['no_sip'], $id])->fetch();
        if ($dup) {
            $errors[] = 'Nomor SIP sudah digunakan oleh dokter lain.';
        }
    }

    if (empty($errors)) {
        try {
            if ($isEdit) {
                query(
                    'UPDATE dokter SET nama = ?, spesialisasi = ?, no_sip = ?, no_hp = ?, aktif = ? WHERE id = ?',
                    [$form['nama'], $form['spesialisasi'], $form['no_sip'], $form['no_hp'], (int) $form['aktif'], $id]
                );
                flash('success', 'Data dokter ' . $form['nama'] . ' berhasil diperbarui.');
            } else {
                query(
                    'INSERT INTO dokter (nama, spesialisasi, no_sip, no_hp, aktif) VALUES (?, ?, ?, ?, ?)',
                    [$form['nama'], $form['spesialisasi'], $form['no_sip'], $form['no_hp'], (int) $form['aktif']]
                );
                flash('success', 'Dokter baru ' . $form['nama'] . ' berhasil ditambahkan.');
            }
            redirect('dokter/index.php');
        } catch (PDOException $ex) {
            if ((string) $ex->getCode() === '23000') {
                $errors[] = 'Nomor SIP sudah digunakan oleh dokter lain.';
            } else {
                throw $ex;
            }
        }
    }
}

$layoutMode = 'app';
$pageTitle = ($isEdit ? 'Edit dokter' : 'Tambah dokter') . ' - ' . APP_NAME;
$activeNav = 'dokter';
$breadcrumbs = [
    ['label' => 'Ruang kerja', 'url' => 'dashboard.php'],
    ['label' => 'Dokter', 'url' => 'dokter/index.php'],
    ['label' => $isEdit ? 'Edit dokter' : 'Tambah dokter'],
];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="mb-3">
    <a href="<?= e(url('dokter/index.php')) ?>" class="small text-decoration-none fw-medium" style="color: var(--blue);">‹ Daftar dokter</a>
    <h1 class="h3 fw-bold mt-2 mb-1"><?= e($isEdit ? 'Edit dokter' : 'Tambah dokter') ?></h1>
    <p class="text-muted small mb-0">Isi data dokter yang bertugas di klinik.</p>
</div>

<div class="card ambacare-card">
    <div class="card-body p-4">
        <?= render_errors($errors) ?>

        <form method="post" action="<?= e(url('dokter/form.php' . ($isEdit ? '?id=' . $id : ''))) ?>" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama" class="form-label small fw-medium text-navy">Nama dokter <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control"
                           id="nama"
                           name="nama"
                           value="<?= e($form['nama']) ?>"
                           placeholder="Contoh: dr. Nabila Putri"
                           maxlength="100"
                           required>
                    <div class="invalid-feedback">Nama dokter wajib diisi.</div>
                </div>

                <div class="col-md-6">
                    <label for="spesialisasi" class="form-label small fw-medium text-navy">Spesialisasi <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control"
                           id="spesialisasi"
                           name="spesialisasi"
                           value="<?= e($form['spesialisasi']) ?>"
                           placeholder="Contoh: Dokter umum"
                           maxlength="80"
                           required>
                    <div class="invalid-feedback">Spesialisasi wajib diisi.</div>
                </div>

                <div class="col-md-6">
                    <label for="no_sip" class="form-label small fw-medium text-navy">No. SIP <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control"
                           id="no_sip"
                           name="no_sip"
                           value="<?= e($form['no_sip']) ?>"
                           placeholder="Contoh: SIP-001"
                           maxlength="50"
                           required>
                    <div class="invalid-feedback">Nomor SIP wajib diisi.</div>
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
                    <label for="aktif" class="form-label small fw-medium text-navy">Status <span class="text-danger">*</span></label>
                    <select class="form-select" id="aktif" name="aktif" required>
                        <option value="1" <?= $form['aktif'] === '1' ? 'selected' : '' ?>>Aktif</option>
                        <option value="0" <?= $form['aktif'] === '0' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="<?= e(url('dokter/index.php')) ?>" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary fw-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
