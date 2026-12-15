<?php

require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/kunjungan.php';

$user = require_login();

$id = get_int('id', 0);
$isEdit = $id > 0;
$form = [
    'pasien_id' => get_str('pasien_id'),
    'jadwal_id' => '',
    'tanggal' => date('Y-m-d'),
    'keluhan' => '',
];

if ($isEdit) {
    $row = query('SELECT * FROM kunjungan WHERE id = ?', [$id])->fetch();
    if (!$row) {
        not_found('kunjungan/index.php', 'Kembali ke daftar kunjungan');
    }
    if (in_array($row['status'], ['selesai', 'batal'], true)) {
        flash('warning', 'Kunjungan yang sudah selesai atau dibatalkan tidak dapat diubah.');
        redirect('kunjungan/periksa.php?id=' . $id);
    }
    $form = [
        'pasien_id' => (string) $row['pasien_id'],
        'jadwal_id' => (string) $row['jadwal_id'],
        'tanggal' => $row['tanggal'],
        'keluhan' => $row['keluhan'],
    ];
}

$pasiens = query('SELECT id, nama, nik FROM pasien ORDER BY nama ASC')->fetchAll();
$jadwals = jadwal_aktif_options($isEdit ? (int) $form['jadwal_id'] : null);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $form['pasien_id'] = post_str('pasien_id');
    $form['jadwal_id'] = post_str('jadwal_id');
    $form['tanggal'] = post_str('tanggal');
    $form['keluhan'] = post_str('keluhan');

    try {
        $result = simpan_kunjungan(
            $isEdit ? $id : null,
            (int) $form['pasien_id'],
            (int) $form['jadwal_id'],
            $form['tanggal'],
            $form['keluhan'],
            (int) $user['id']
        );
        $antrianStr = no_antrian_fmt($result['no_antrian']);
        if ($isEdit) {
            flash('success', 'Data kunjungan ' . $result['nama_pasien'] . ' diperbarui. Nomor antrian: ' . $antrianStr . '.');
        } else {
            flash('success', 'Kunjungan ' . $result['nama_pasien'] . ' berhasil didaftarkan. Nomor antrian: ' . $antrianStr . '.');
        }
        redirect('kunjungan/index.php');
    } catch (RuntimeException $ex) {
        $errors[] = $ex->getMessage();
    }
}

$layoutMode = 'app';
$pageTitle = ($isEdit ? 'Edit kunjungan' : 'Daftarkan kunjungan') . ' - ' . APP_NAME;
$activeNav = 'kunjungan';
$breadcrumbs = [
    ['label' => 'Ruang kerja', 'url' => 'dashboard.php'],
    ['label' => 'Kunjungan', 'url' => 'kunjungan/index.php'],
    ['label' => $isEdit ? 'Edit kunjungan' : 'Daftarkan kunjungan'],
];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="mb-3">
    <a href="<?= e(url('kunjungan/index.php')) ?>" class="small text-decoration-none fw-medium" style="color: var(--blue);">‹ Daftar kunjungan</a>
    <h1 class="h3 fw-bold mt-2 mb-1"><?= e($isEdit ? 'Edit kunjungan' : 'Daftarkan kunjungan') ?></h1>
    <p class="text-muted small mb-0">Nomor antrian dibuat otomatis sesuai jadwal praktik dan tanggal kunjungan.</p>
</div>

<div class="card ambacare-card">
    <div class="card-body p-4">
        <?= render_errors($errors) ?>

        <form method="post" action="<?= e(url('kunjungan/form.php' . ($isEdit ? '?id=' . $id : ''))) ?>" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="pasien_id" class="form-label small fw-medium text-navy">Pasien <span class="text-danger">*</span></label>
                    <select class="form-select" id="pasien_id" name="pasien_id" required>
                        <option value="">Pilih pasien</option>
                        <?php foreach ($pasiens as $p): ?>
                            <option value="<?= e($p['id']) ?>" <?= $form['pasien_id'] === (string) $p['id'] ? 'selected' : '' ?>>
                                <?= e(no_rm((int) $p['id'])) ?> — <?= e($p['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Pilih pasien yang berkunjung.</div>
                </div>

                <div class="col-md-6">
                    <label for="tanggal" class="form-label small fw-medium text-navy">Tanggal kunjungan <span class="text-danger">*</span></label>
                    <input type="date"
                           class="form-control"
                           id="tanggal"
                           name="tanggal"
                           value="<?= e($form['tanggal']) ?>"
                           min="<?= e(date('Y-m-d')) ?>"
                           required>
                    <div class="form-text">Harus sesuai hari praktik pada jadwal yang dipilih.</div>
                    <div class="invalid-feedback">Tanggal kunjungan minimal hari ini.</div>
                </div>

                <div class="col-12">
                    <label for="jadwal_id" class="form-label small fw-medium text-navy">Jadwal praktik dokter <span class="text-danger">*</span></label>
                    <select class="form-select" id="jadwal_id" name="jadwal_id" required>
                        <option value="">Pilih jadwal praktik</option>
                        <?php foreach ($jadwals as $j): ?>
                            <option value="<?= e($j['id']) ?>" <?= $form['jadwal_id'] === (string) $j['id'] ? 'selected' : '' ?>>
                                <?= e(hari_nama((int) $j['hari'])) ?>, <?= e(format_jam($j['jam_mulai'], $j['jam_selesai'])) ?> — <?= e($j['nama_dokter']) ?> (<?= e($j['ruangan']) ?>, kuota <?= e($j['kuota']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Pilih jadwal praktik dokter.</div>
                </div>

                <div class="col-12">
                    <label for="keluhan" class="form-label small fw-medium text-navy">Keluhan <span class="text-danger">*</span></label>
                    <textarea class="form-control"
                              id="keluhan"
                              name="keluhan"
                              rows="3"
                              placeholder="Tuliskan keluhan utama pasien saat datang"
                              required><?= e($form['keluhan']) ?></textarea>
                    <div class="invalid-feedback">Keluhan pasien wajib diisi.</div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="<?= e(url('kunjungan/index.php')) ?>" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary fw-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
