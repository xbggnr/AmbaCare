CREATE DATABASE IF NOT EXISTS akucare_clinic CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE akucare_clinic;

CREATE TABLE IF NOT EXISTS users (
    id INT NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    role ENUM('admin', 'petugas') NOT NULL DEFAULT 'petugas',
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS dokter (
    id INT NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    spesialisasi VARCHAR(80) NOT NULL,
    no_sip VARCHAR(50) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_dokter_sip (no_sip)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pasien (
    id INT NOT NULL AUTO_INCREMENT,
    nik CHAR(16) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    golongan_darah VARCHAR(3) NOT NULL DEFAULT '',
    alergi VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pasien_nik (nik)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS jadwal_praktik (
    id INT NOT NULL AUTO_INCREMENT,
    dokter_id INT NOT NULL,
    hari TINYINT NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    ruangan VARCHAR(50) NOT NULL,
    kuota INT NOT NULL DEFAULT 12,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    KEY idx_jadwal_dokter_hari (dokter_id, hari),
    CONSTRAINT fk_jadwal_dokter FOREIGN KEY (dokter_id) REFERENCES dokter(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_jadwal_hari CHECK (hari BETWEEN 1 AND 7),
    CONSTRAINT chk_jadwal_jam CHECK (jam_selesai > jam_mulai),
    CONSTRAINT chk_jadwal_kuota CHECK (kuota > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS kunjungan (
    id INT NOT NULL AUTO_INCREMENT,
    pasien_id INT NOT NULL,
    jadwal_id INT NOT NULL,
    tanggal DATE NOT NULL,
    no_antrian INT NOT NULL,
    keluhan TEXT NOT NULL,
    diagnosis TEXT NULL,
    tindakan TEXT NULL,
    status ENUM('menunggu', 'diperiksa', 'selesai', 'batal') NOT NULL DEFAULT 'menunggu',
    petugas_id INT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_kunjungan_antrian (jadwal_id, tanggal, no_antrian),
    KEY idx_kunjungan_tanggal_status (tanggal, status),
    KEY idx_kunjungan_pasien (pasien_id, tanggal),
    CONSTRAINT fk_kunjungan_pasien FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_kunjungan_jadwal FOREIGN KEY (jadwal_id) REFERENCES jadwal_praktik(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_kunjungan_petugas FOREIGN KEY (petugas_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO users (id, username, password_hash, nama, role, aktif) VALUES
(1, 'admin', '$2y$12$.F4XSBkK0aCpSkwbEAz.LO8DaExUkJyyUNmBOhEDs6NZIDeS4VUTW', 'Dewi', 'admin', 1),
(2, 'petugas', '$2y$12$eKDoUvEB5M8i3ma9g3jFjeOHO3sC.ToNwVbqcQ55fMG4pIf8phbq2', 'Rina', 'petugas', 1);

INSERT IGNORE INTO dokter (id, nama, spesialisasi, no_sip, no_hp, aktif) VALUES
(1, 'dr. Nabila Putri', 'Dokter umum', 'SIP-001', '081200000001', 1),
(2, 'dr. Arif Pratama', 'Dokter gigi', 'SIP-002', '081200000002', 1),
(3, 'dr. Maya Wulandari', 'Dokter umum', 'SIP-003', '081200000003', 1),
(4, 'dr. Reza Akbar', 'Dokter umum', 'SIP-004', '081200000004', 0);

INSERT IGNORE INTO pasien (id, nik, nama, tanggal_lahir, jenis_kelamin, no_hp, alamat, golongan_darah, alergi) VALUES
(1, '3273010101950001', 'Ayu Lestari', '1995-04-12', 'P', '081300000001', 'Jl. Kenanga No. 5', 'A', ''),
(2, '3273011708980002', 'Bima Saputra', '1998-08-17', 'L', '081300000002', 'Jl. Melati No. 12', 'O', 'Amoksisilin'),
(3, '3273010203840003', 'Siti Maharani', '1984-03-02', 'P', '081300000003', 'Jl. Anggrek No. 8', 'B', 'Ibuprofen'),
(4, '3273010405910004', 'Dimas Putra', '1991-05-04', 'L', '081300000004', 'Jl. Mawar No. 19', 'AB', '');

INSERT IGNORE INTO jadwal_praktik (id, dokter_id, hari, jam_mulai, jam_selesai, ruangan, kuota, aktif) VALUES
(1, 1, WEEKDAY(CURDATE()) + 1, '08:00:00', '11:00:00', 'Ruang 01', 12, 1),
(2, 2, WEEKDAY(CURDATE()) + 1, '13:00:00', '16:00:00', 'Ruang 02', 10, 1),
(3, 3, IF(WEEKDAY(CURDATE()) + 1 = 1, 2, 1), '09:00:00', '12:00:00', 'Ruang 03', 12, 1),
(4, 1, IF(WEEKDAY(CURDATE()) + 1 = 5, 4, 5), '08:00:00', '11:00:00', 'Ruang 01', 12, 1);

INSERT IGNORE INTO kunjungan (id, pasien_id, jadwal_id, tanggal, no_antrian, keluhan, diagnosis, tindakan, status, petugas_id) VALUES
(1, 1, 1, CURDATE(), 1, 'Batuk kering dan demam ringan sejak kemarin', 'ISPA ringan', 'Pemberian obat oral dan istirahat cukup', 'selesai', 2),
(2, 2, 1, CURDATE(), 2, 'Batuk dan nyeri tenggorokan', NULL, NULL, 'diperiksa', 2),
(3, 3, 1, CURDATE(), 3, 'Pusing sejak pagi', NULL, NULL, 'menunggu', 2),
(4, 4, 3, DATE_SUB(CURDATE(), INTERVAL 5 DAY), 1, 'Kontrol kesehatan rutin', NULL, NULL, 'batal', 2);
