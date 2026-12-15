<?php

function jadwal_aktif_options(?int $includeId = null): array
{
    $sql = 'SELECT j.id, j.hari, j.jam_mulai, j.jam_selesai, j.ruangan, j.kuota, d.nama AS nama_dokter, d.spesialisasi
            FROM jadwal_praktik j
            JOIN dokter d ON d.id = j.dokter_id
            WHERE (j.aktif = 1 AND d.aktif = 1)';
    $params = [];
    if ($includeId !== null && $includeId > 0) {
        $sql .= ' OR j.id = ?';
        $params[] = $includeId;
    }
    $sql .= ' ORDER BY j.hari ASC, j.jam_mulai ASC, d.nama ASC';
    return query($sql, $params)->fetchAll();
}

function simpan_kunjungan(?int $id, int $pasienId, int $jadwalId, string $tanggal, string $keluhan, int $petugasId): array
{
    if ($id === null && $tanggal === date('Y-m-d') && substr($jadwal['jam_selesai'], 0, 5) <= date('H:i')) {
        throw new RuntimeException('Jadwal praktik pada hari ini sudah berakhir. Pilih tanggal lain.');
    }

    if (!valid_date($tanggal)) {
        throw new RuntimeException('Format tanggal kunjungan tidak valid.');
    }

    if ($tanggal < date('Y-m-d')) {
        throw new RuntimeException('Tanggal kunjungan minimal hari ini.');
    }

    if ($keluhan === '') {
        throw new RuntimeException('Keluhan pasien wajib diisi.');
    }

    $pdo = db();
    $pdo->beginTransaction();

    try {
        $pasien = query('SELECT id, nama FROM pasien WHERE id = ?', [$pasienId])->fetch();
        if (!$pasien) {
            throw new RuntimeException('Data pasien tidak ditemukan.');
        }

        $jadwal = query(
            'SELECT j.*, d.nama AS nama_dokter, d.aktif AS dokter_aktif
             FROM jadwal_praktik j
             JOIN dokter d ON d.id = j.dokter_id
             WHERE j.id = ?
             FOR UPDATE',
            [$jadwalId]
        )->fetch();

        if (!$jadwal || (int) $jadwal['aktif'] !== 1 || (int) $jadwal['dokter_aktif'] !== 1) {
            throw new RuntimeException('Jadwal praktik atau dokter sudah tidak aktif.');
        }

        $hariTanggal = (int) date('N', strtotime($tanggal));
        if ($hariTanggal !== (int) $jadwal['hari']) {
            throw new RuntimeException('Tanggal kunjungan harus jatuh pada hari ' . hari_nama((int) $jadwal['hari']) . ' sesuai jadwal dokter.');
        }

        $existing = null;
        if ($id !== null) {
            $existing = query('SELECT * FROM kunjungan WHERE id = ? FOR UPDATE', [$id])->fetch();
            if (!$existing) {
                throw new RuntimeException('Data kunjungan tidak ditemukan.');
            }
            if (in_array($existing['status'], ['selesai', 'batal'], true)) {
                throw new RuntimeException('Kunjungan yang sudah selesai atau dibatalkan tidak dapat diubah.');
            }
        }

        $excludeId = $id ?? 0;

        $dup = query(
            "SELECT id FROM kunjungan
             WHERE pasien_id = ? AND jadwal_id = ? AND tanggal = ? AND status <> 'batal' AND id <> ?",
            [$pasienId, $jadwalId, $tanggal, $excludeId]
        )->fetch();
        if ($dup) {
            throw new RuntimeException('Pasien sudah terdaftar pada jadwal dan tanggal tersebut.');
        }

        $slotRows = query(
            'SELECT no_antrian, status FROM kunjungan WHERE jadwal_id = ? AND tanggal = ? AND id <> ? FOR UPDATE',
            [$jadwalId, $tanggal, $excludeId]
        )->fetchAll();

        $activeCount = 0;
        $maxQueue = 0;
        foreach ($slotRows as $row) {
            if ($row['status'] !== 'batal') {
                $activeCount++;
            }
            if ((int) $row['no_antrian'] > $maxQueue) {
                $maxQueue = (int) $row['no_antrian'];
            }
        }

        if ($activeCount >= (int) $jadwal['kuota']) {
            throw new RuntimeException('Kuota jadwal praktik pada tanggal tersebut sudah penuh.');
        }

        $sameSlot = ($existing !== null && (int) $existing['jadwal_id'] === $jadwalId && $existing['tanggal'] === $tanggal);
        $noAntrian = $sameSlot ? (int) $existing['no_antrian'] : ($maxQueue + 1);

        if ($id !== null) {
            query(
                'UPDATE kunjungan
                 SET pasien_id = ?, jadwal_id = ?, tanggal = ?, no_antrian = ?, keluhan = ?
                 WHERE id = ?',
                [$pasienId, $jadwalId, $tanggal, $noAntrian, $keluhan, $id]
            );
            $savedId = $id;
        } else {
            query(
                'INSERT INTO kunjungan (pasien_id, jadwal_id, tanggal, no_antrian, keluhan, status, petugas_id)
                 VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$pasienId, $jadwalId, $tanggal, $noAntrian, $keluhan, 'menunggu', $petugasId]
            );
            $savedId = (int) $pdo->lastInsertId();
        }

        $pdo->commit();
        return ['id' => $savedId, 'no_antrian' => $noAntrian, 'nama_pasien' => $pasien['nama']];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($e instanceof RuntimeException) {
            throw $e;
        }
        throw new RuntimeException('Gagal menyimpan pendaftaran kunjungan.', 0, $e);
    }
}
