-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Dec 15, 2026 at 09:59 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ambacare_clinic`
--

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `spesialisasi` varchar(80) NOT NULL,
  `no_sip` varchar(50) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`id`, `nama`, `spesialisasi`, `no_sip`, `no_hp`, `aktif`, `created_at`) VALUES
(1, 'dr. Nabila Putri', 'Dokter umum', 'SIP-001', '081200000001', 1, '2026-12-14 13:23:25'),
(2, 'dr. Arif Pratama', 'Dokter gigi', 'SIP-002', '081200000002', 1, '2026-12-14 13:23:25'),
(3, 'dr. Maya Wulandari', 'Dokter umum', 'SIP-003', '081200000003', 1, '2026-12-14 13:23:25'),
(4, 'dr. Reza Akbar', 'Dokter umum', 'SIP-004', '081200000004', 0, '2026-12-14 13:23:25'),
(5, 'dr. Aimar Priotanpo Busono', 'Dokter Bedah Plastik', 'SIP-666', '80392490234', 1, '2026-12-15 08:42:07');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_praktik`
--

CREATE TABLE `jadwal_praktik` (
  `id` int(11) NOT NULL,
  `dokter_id` int(11) NOT NULL,
  `hari` tinyint(4) NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `ruangan` varchar(50) NOT NULL,
  `kuota` int(11) NOT NULL DEFAULT 12,
  `aktif` tinyint(1) NOT NULL DEFAULT 1
) ;

--
-- Dumping data for table `jadwal_praktik`
--

INSERT INTO `jadwal_praktik` (`id`, `dokter_id`, `hari`, `jam_mulai`, `jam_selesai`, `ruangan`, `kuota`, `aktif`) VALUES
(1, 1, 1, '08:00:00', '11:00:00', 'Ruang 01', 12, 1),
(2, 2, 1, '13:00:00', '16:00:00', 'Ruang 02', 10, 1),
(3, 3, 2, '09:00:00', '12:00:00', 'Ruang 03', 12, 1),
(4, 1, 5, '08:00:00', '11:00:00', 'Ruang 01', 12, 1),
(5, 5, 2, '12:00:00', '17:00:00', 'Ruang 13', 20, 1);

-- --------------------------------------------------------

--
-- Table structure for table `kunjungan`
--

CREATE TABLE `kunjungan` (
  `id` int(11) NOT NULL,
  `pasien_id` int(11) NOT NULL,
  `jadwal_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `no_antrian` int(11) NOT NULL,
  `keluhan` text NOT NULL,
  `diagnosis` text DEFAULT NULL,
  `tindakan` text DEFAULT NULL,
  `status` enum('menunggu','diperiksa','selesai','batal') NOT NULL DEFAULT 'menunggu',
  `petugas_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kunjungan`
--

INSERT INTO `kunjungan` (`id`, `pasien_id`, `jadwal_id`, `tanggal`, `no_antrian`, `keluhan`, `diagnosis`, `tindakan`, `status`, `petugas_id`, `created_at`) VALUES
(1, 1, 1, '2026-12-14', 1, 'Batuk kering dan demam ringan sejak kemarin', 'ISPA ringan', 'Pemberian obat oral dan istirahat cukup', 'selesai', 2, '2026-12-14 13:23:25'),
(2, 2, 1, '2026-12-14', 2, 'Batuk dan nyeri tenggorokan', NULL, NULL, 'diperiksa', 2, '2026-12-14 13:23:25'),
(3, 3, 1, '2026-12-14', 3, 'Pusing sejak pagi', NULL, NULL, 'menunggu', 2, '2026-12-14 13:23:25'),
(4, 4, 3, '2026-12-09', 1, 'Kontrol kesehatan rutin', NULL, NULL, 'batal', 2, '2026-12-14 13:23:25'),
(5, 5, 4, '2026-12-18', 1, 'Demam berdahak', NULL, NULL, 'batal', 4, '2026-12-15 08:50:41');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nik` char(16) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `golongan_darah` varchar(3) NOT NULL DEFAULT '',
  `alergi` varchar(255) NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`id`, `user_id`, `nik`, `nama`, `tanggal_lahir`, `jenis_kelamin`, `no_hp`, `alamat`, `golongan_darah`, `alergi`, `created_at`) VALUES
(1, NULL, '3273010101950001', 'Ayu Lestari', '1995-04-12', 'P', '081300000001', 'Jl. Kenanga No. 5', 'A', '', '2026-12-14 13:23:25'),
(2, NULL, '3273011708980002', 'Bima Saputra', '1998-08-17', 'L', '081300000002', 'Jl. Melati No. 12', 'O', 'Amoksisilin', '2026-12-14 13:23:25'),
(3, NULL, '3273010203840003', 'Siti Maharani', '1984-03-02', 'P', '081300000003', 'Jl. Anggrek No. 8', 'B', 'Ibuprofen', '2026-12-14 13:23:25'),
(4, NULL, '3273010405910004', 'Dimas Putra', '1991-05-04', 'L', '081300000004', 'Jl. Mawar No. 19', 'AB', '', '2026-12-14 13:23:25'),
(5, 4, '9128930809840123', 'Listyo Sigit', '2026-12-15', 'P', '2093801283098', 'Jalan Jomokerto', 'B', 'Uang', '2026-12-15 08:25:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `role` enum('admin','petugas','pasien') NOT NULL DEFAULT 'petugas',
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `nama`, `role`, `aktif`, `created_at`) VALUES
(1, 'admin', '$2y$12$.F4XSBkK0aCpSkwbEAz.LO8DaExUkJyyUNmBOhEDs6NZIDeS4VUTW', 'Dewi', 'admin', 1, '2026-12-14 13:23:25'),
(2, 'petugas', '$2y$12$eKDoUvEB5M8i3ma9g3jFjeOHO3sC.ToNwVbqcQ55fMG4pIf8phbq2', 'Rina', 'petugas', 1, '2026-12-14 13:23:25'),
(3, 'Gofar', '$2y$10$i4JhUJY9W4..wEYgYgJfOOqDXYHeUPLQIX6VhxzietRzXk3KOhpxO', 'Gofar Hilman', 'admin', 1, '2026-12-15 07:21:09'),
(4, 'sigit', '$2y$10$y9jPXnIJzTpquXD.wvhh8.lIKXGvQFBZ5klT65iVs54WOhoaSU5Sa', 'Listyo Sigit', 'pasien', 1, '2026-12-15 08:24:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_dokter_sip` (`no_sip`);

--
-- Indexes for table `jadwal_praktik`
--
ALTER TABLE `jadwal_praktik`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_jadwal_dokter_hari` (`dokter_id`,`hari`);

--
-- Indexes for table `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_kunjungan_antrian` (`jadwal_id`,`tanggal`,`no_antrian`),
  ADD KEY `idx_kunjungan_tanggal_status` (`tanggal`,`status`),
  ADD KEY `idx_kunjungan_pasien` (`pasien_id`,`tanggal`),
  ADD KEY `fk_kunjungan_petugas` (`petugas_id`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_pasien_nik` (`nik`),
  ADD UNIQUE KEY `uq_pasien_user` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dokter`
--
ALTER TABLE `dokter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jadwal_praktik`
--
ALTER TABLE `jadwal_praktik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kunjungan`
--
ALTER TABLE `kunjungan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jadwal_praktik`
--
ALTER TABLE `jadwal_praktik`
  ADD CONSTRAINT `fk_jadwal_dokter` FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD CONSTRAINT `fk_kunjungan_jadwal` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal_praktik` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kunjungan_pasien` FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kunjungan_petugas` FOREIGN KEY (`petugas_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `pasien`
--
ALTER TABLE `pasien`
  ADD CONSTRAINT `fk_pasien_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
