<?php

require_once __DIR__ . '/../app/bootstrap.php';

$user = require_pasien();
$pasien = current_pasien();

$jadwalList = jadwal_aktif_options();
$today = date('Y-m-d');

// Hitung kuota terisi khusus hari ini untuk filter di sisi klien
$terisiToday = [];
$rows = query(
    "SELECT jadwal_id, COUNT(*) AS c
     FROM kunjungan
     WHERE tanggal = ? AND status <> 'batal'
     GROUP BY jadwal_id",
    [$today]
)->fetchAll();
foreach ($rows as $r) {
    $terisiToday[(int) $r['jadwal_id']] = (int) $r['c'];
}

$errors = [];
$form = ['tanggal' => '', 'jadwal_id' => '', 'keluhan' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $form['tanggal']   = post_str('tanggal');
    $form['jadwal_id'] = post_str('jadwal_id');
    $form['keluhan']   = post_str('keluhan');

    $jadwalId = (int) $form['jadwal_id'];

    if ($jadwalId <= 0) {
        $errors[] = 'Pilih jadwal praktik dokter.';
    }
    if (empty($errors)) {
        try {
            $result = simpan_kunjungan(
                null,
                (int) $pasien['id'],
                $jadwalId,
                $form['tanggal'],
                $form['keluhan'],
                (int) $user['id']
            );
            flash('success', 'Pengajuan kunjungan tersimpan dengan No. Antrian '
                . no_antrian_fmt($result['no_antrian'])
                . '. Silakan datang sesuai jadwal.');
            redirect('portal/riwayat.php');
        } catch (RuntimeException $ex) {
            $errors[] = $ex->getMessage();
        }
    }
}

$layoutMode = 'app';
$pageTitle = 'Ajukan Kunjungan - ' . APP_NAME;
$activeNav = 'ajukan';
$breadcrumbs = [
    ['label' => 'Portal pasien', 'url' => 'portal/dashboard.php'],
    ['label' => 'Ajukan Kunjungan'],
];
require __DIR__ . '/../app/layout/header.php';
?>
<div class="welcome-banner mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
    <div>
        <div class="small opacity-75 mb-1"><i class="bi bi-clipboard2-plus me-1"></i>Portal pasien</div>
        <h1 class="h3 fw-bold mb-1">Ajukan kunjungan</h1>
        <p class="mb-0 opacity-75">Pilih tanggal, pilih jadwal dokter yang tersedia, lalu tuliskan keluhan Anda.</p>
    </div>
</div>

<div class="card ambacare-card" style="max-width: 720px;">
    <div class="card-header bg-white border-bottom ambacare-border-light py-3 px-3 px-md-4">
        <h2 class="h6 fw-bold mb-0"><i class="bi bi-clipboard2-pulse"></i>Formulir kunjungan</h2>
    </div>
    <div class="card-body p-3 p-md-4">
        <?= render_errors($errors) ?>

        <form method="post" action="<?= e(url('portal/ajukan.php')) ?>" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="tanggal" class="form-label small fw-medium text-navy">Tanggal kunjungan <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="tanggal" name="tanggal"
                       value="<?= e($form['tanggal']) ?>" min="<?= e(date('Y-m-d')) ?>" required>
                <div class="form-text">Jadwal di bawah menyesuaikan hari praktik dan jam yang masih tersedia.</div>
                <div class="invalid-feedback">Tanggal kunjungan wajib diisi.</div>
            </div>

            <div class="mb-3">
                <label for="jadwal_id" class="form-label small fw-medium text-navy">Jadwal praktik <span class="text-danger">*</span></label>
                <select class="form-select" id="jadwal_id" name="jadwal_id" required>
                    <?php foreach ($jadwalList as $j): ?>
                        <option value="<?= e($j['id']) ?>"
                                data-hari="<?= e($j['hari']) ?>"
                                data-mulai="<?= e(substr($j['jam_mulai'], 0, 5)) ?>"
                                data-selesai="<?= e(substr($j['jam_selesai'], 0, 5)) ?>"
                                data-kuota="<?= e($j['kuota']) ?>"
                                data-terisi-today="<?= e($terisiToday[(int) $j['id']] ?? 0) ?>"
                                <?= $form['jadwal_id'] === (string) $j['id'] ? 'selected' : '' ?>>
                            <?= e(hari_nama((int) $j['hari'])) ?>, <?= e(format_jam($j['jam_mulai'], $j['jam_selesai'])) ?> · <?= e($j['nama_dokter']) ?> (<?= e($j['ruangan']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">Pilih jadwal praktik dokter.</div>
            </div>

            <div class="mb-4">
                <label for="keluhan" class="form-label small fw-medium text-navy">Keluhan utama <span class="text-danger">*</span></label>
                <textarea class="form-control" id="keluhan" name="keluhan" rows="3"
                          maxlength="500" placeholder="Contoh: Batuk kering dan demam ringan sejak kemarin" required><?= e($form['keluhan']) ?></textarea>
                <div class="invalid-feedback">Keluhan wajib diisi.</div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= e(url('portal/dashboard.php')) ?>" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary fw-semibold" id="btnSubmit">Ajukan kunjungan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var tanggalEl = document.getElementById('tanggal');
    var jadwalEl  = document.getElementById('jadwal_id');
    var submitEl  = document.getElementById('btnSubmit');
    if (!tanggalEl || !jadwalEl) return;

    var allOptions = Array.prototype.slice.call(jadwalEl.options).map(function (o) {
        return {
            value: o.value,
            text: o.textContent.trim(),
            hari: Number(o.getAttribute('data-hari') || 0),
            selesai: o.getAttribute('data-selesai') || '',
            kuota: Number(o.getAttribute('data-kuota') || 0),
            terisiToday: Number(o.getAttribute('data-terisi-today') || 0)
        };
    });

    function todayStr() {
        var d = new Date();
        return d.getFullYear() + '-' +
            String(d.getMonth() + 1).padStart(2, '0') + '-' +
            String(d.getDate()).padStart(2, '0');
    }

    function nowHM() {
        var d = new Date();
        return String(d.getHours()).padStart(2, '0') + ':' +
               String(d.getMinutes()).padStart(2, '0');
    }

    function rebuild() {
        var val = tanggalEl.value;
        var selected = jadwalEl.value;

        jadwalEl.innerHTML = '';

        if (!val) {
            jadwalEl.add(new Option('Pilih tanggal terlebih dahulu', ''));
            jadwalEl.disabled = true;
            if (submitEl) submitEl.disabled = true;
            return;
        }

        var d = new Date(val + 'T00:00:00');
        var dow = d.getDay();
        if (dow === 0) dow = 7;

        var isToday = (val === todayStr());
        var now = nowHM();

        var matched = allOptions.filter(function (o) {
            if (o.value === '') return false;
            if (o.hari !== dow) return false;
            if (isToday) {
                if (o.selesai <= now) return false;          // jam sudah lewat
                if (o.terisiToday >= o.kuota) return false;  // kuota hari ini penuh
            }
            return true;
        });

        if (matched.length === 0) {
            jadwalEl.add(new Option('Tidak ada jadwal yang tersedia pada tanggal ini', ''));
            jadwalEl.disabled = true;
            if (submitEl) submitEl.disabled = true;
            return;
        }

        jadwalEl.disabled = false;
        if (submitEl) submitEl.disabled = false;

        jadwalEl.add(new Option('Pilih jadwal praktik', ''));
        matched.forEach(function (o) {
            var opt = new Option(o.text, o.value);
            if (o.value === selected) opt.selected = true;
            jadwalEl.add(opt);
        });
    }

    tanggalEl.addEventListener('change', rebuild);
    rebuild();
});
</script>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>