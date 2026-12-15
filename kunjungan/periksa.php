<?php

require_once __DIR__ . '/../app/bootstrap.php';

$user = require_login();

$id = get_int('id', 0);
$sql = 'SELECT k.*, p.nama AS nama_pasien, p.alergi,
               d.nama AS nama_dokter, j.ruangan, j.jam_mulai, j.jam_selesai
        FROM kunjungan k
        JOIN pasien p ON p.id = k.pasien_id
        JOIN jadwal_praktik j ON j.id = k.jadwal_id
        JOIN dokter d ON d.id = j.dokter_id
        WHERE k.id = ?';
$visit = query($sql, [$id])->fetch();
if (!$visit) {
    not_found('kunjungan/index.php', 'Kembali ke daftar kunjungan');
}

$errors = [];
$diagnosisInput = (string) ($visit['diagnosis'] ?? '');
$tindakanInput = (string) ($visit['tindakan'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = post_str('action');

    if ($action === 'mulai') {
        if ($visit['status'] !== 'menunggu') {
            flash('danger', 'Pemeriksaan hanya dapat dimulai dari status Menunggu.');
        } else {
            query("UPDATE kunjungan SET status = 'diperiksa' WHERE id = ?", [$id]);
            flash('success', 'Status kunjungan diubah menjadi Diperiksa.');
        }
        redirect('kunjungan/periksa.php?id=' . $id);
    } elseif ($action === 'selesai') {
        if ($visit['status'] !== 'diperiksa') {
            flash('danger', 'Kunjungan hanya dapat diselesaikan dari status Diperiksa.');
            redirect('kunjungan/periksa.php?id=' . $id);
        }
        $diagnosisInput = post_str('diagnosis');
        $tindakanInput = post_str('tindakan');
        if ($diagnosisInput === '') {
            $errors[] = 'Diagnosis wajib diisi sebelum menyelesaikan pemeriksaan.';
        } else {
            query(
                "UPDATE kunjungan SET diagnosis = ?, tindakan = ?, status = 'selesai' WHERE id = ?",
                [$diagnosisInput, $tindakanInput !== '' ? $tindakanInput : null, $id]
            );
            flash('success', 'Pemeriksaan selesai dan catatan medis berhasil disimpan.');
            redirect('kunjungan/periksa.php?id=' . $id);
        }
    } elseif ($action === 'batal') {
        if (!in_array($visit['status'], ['menunggu', 'diperiksa'], true)) {
            flash('danger', 'Kunjungan ini sudah selesai atau dibatalkan.');
        } else {
            query("UPDATE kunjungan SET status = 'batal' WHERE id = ?", [$id]);
            flash('success', 'Kunjungan berhasil dibatalkan.');
        }
        redirect('kunjungan/periksa.php?id=' . $id);
    }
}

$rm = no_rm((int) $visit['pasien_id']);
$antrianStr = no_antrian_fmt((int) $visit['no_antrian']);

$layoutMode = 'app';
$pageTitle = 'Pemeriksaan pasien - ' . APP_NAME;
$activeNav = 'kunjungan';
$breadcrumbs = [
    ['label' => 'Ruang kerja', 'url' => 'dashboard.php'],
    ['label' => 'Kunjungan', 'url' => 'kunjungan/index.php'],
    ['label' => 'Pemeriksaan pasien'],
];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="mb-3">
    <a href="<?= e(url('kunjungan/index.php')) ?>" class="small text-decoration-none fw-medium" style="color: var(--blue);">‹ Daftar kunjungan</a>
    <h1 class="h3 fw-bold mt-2 mb-1">Pemeriksaan pasien</h1>
    <p class="text-muted small mb-0">Catat hasil pemeriksaan sesuai instruksi dokter.</p>
</div>

<div class="card ambacare-card mb-3">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h4 fw-bold mb-0">
                <a href="<?= e(url('pasien/detail.php?id=' . (int) $visit['pasien_id'])) ?>" class="text-decoration-none text-navy">
                    <?= e($visit['nama_pasien']) ?>
                </a>
            </h2>
            <?= status_badge($visit['status']) ?>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-6 col-md-3">
                <div class="meta-label">No. RM</div>
                <div class="meta-value"><?= e($rm) ?></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="meta-label">No. antrian</div>
                <div class="meta-value"><?= e($antrianStr) ?></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="meta-label">Dokter</div>
                <div class="meta-value"><?= e($visit['nama_dokter']) ?></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="meta-label">Tanggal</div>
                <div class="meta-value"><?= e(format_tanggal($visit['tanggal'])) ?></div>
            </div>
        </div>

        <?php if (trim((string) $visit['alergi']) !== ''): ?>
            <div class="allergy-alert mb-3">Alergi: <?= e($visit['alergi']) ?></div>
        <?php endif; ?>

        <div class="small text-muted">
            <strong class="text-navy">Keluhan:</strong> <?= e($visit['keluhan']) ?>
        </div>
    </div>
</div>

<?php if ($visit['status'] === 'menunggu'): ?>
    <div class="card ambacare-card">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-2">Mulai pemeriksaan</h2>
            <p class="text-muted small mb-4">Diagnosis dan tindakan dapat diisi setelah status menjadi Diperiksa.</p>

            <div class="d-flex flex-wrap justify-content-end gap-2">
                <form method="post" action="<?= e(url('kunjungan/periksa.php?id=' . $id)) ?>" class="m-0">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="batal">
                    <button type="submit" class="btn btn-danger fw-semibold">Batalkan kunjungan</button>
                </form>
                <form method="post" action="<?= e(url('kunjungan/periksa.php?id=' . $id)) ?>" class="m-0">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="mulai">
                    <button type="submit" class="btn btn-primary fw-semibold">Mulai periksa</button>
                </form>
            </div>
        </div>
    </div>
<?php elseif ($visit['status'] === 'diperiksa'): ?>
    <div class="card ambacare-card">
        <div class="card-body p-4">
            <?= render_errors($errors) ?>

            <form method="post" action="<?= e(url('kunjungan/periksa.php?id=' . $id)) ?>" id="examFinishForm" class="needs-validation" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="selesai">
                <div class="row g-3 mb-2">
                    <div class="col-md-6">
                        <label for="diagnosis" class="form-label small fw-medium text-navy">Diagnosis <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control"
                               id="diagnosis"
                               name="diagnosis"
                               value="<?= e($diagnosisInput) ?>"
                               placeholder="Tulis diagnosis"
                               required>
                        <div class="invalid-feedback">Diagnosis wajib diisi sebelum menyelesaikan pemeriksaan.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="tindakan" class="form-label small fw-medium text-navy">Tindakan</label>
                        <input type="text"
                               class="form-control"
                               id="tindakan"
                               name="tindakan"
                               value="<?= e($tindakanInput) ?>"
                               placeholder="Tulis tindakan bila ada">
                    </div>
                </div>
                <p class="text-muted small mb-4">Diagnosis wajib diisi sebelum menyelesaikan pemeriksaan.</p>
            </form>

            <div class="d-flex flex-wrap justify-content-end gap-2">
                <form method="post" action="<?= e(url('kunjungan/periksa.php?id=' . $id)) ?>" class="m-0">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="batal">
                    <button type="submit" class="btn btn-danger fw-semibold">Batalkan kunjungan</button>
                </form>
                <button type="submit" form="examFinishForm" class="btn btn-primary fw-semibold">Selesaikan</button>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="card ambacare-card">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Ringkasan hasil kunjungan</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="meta-label">Diagnosis</div>
                    <div class="meta-value"><?= $diagnosisInput !== '' ? e($diagnosisInput) : '-' ?></div>
                </div>
                <div class="col-md-6">
                    <div class="meta-label">Tindakan</div>
                    <div class="meta-value"><?= $tindakanInput !== '' ? e($tindakanInput) : '-' ?></div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
