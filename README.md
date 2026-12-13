# AkuCare - Sistem Informasi Manajemen Klinik

Aplikasi web manajemen klinik berbasis PHP Native, MySQL (PDO), dan Bootstrap 5 untuk mengelola data pasien, dokter, jadwal praktik, antrian kunjungan, dan pencatatan pemeriksaan.

## Fitur Utama

- Beranda publik: informasi layanan klinik, jadwal praktik dokter aktif, dan nomor darurat.
- Autentikasi dan hak akses: login dengan `password_verify()`, ganti password, proteksi CSRF, serta pemisahan peran `Admin` dan `Petugas`.
- Dashboard operasional: ringkasan total pasien, dokter aktif, jadwal hari ini, kunjungan hari ini, antrian berjalan, dan sisa kuota dokter.
- Manajemen Pasien: pencarian (nama, NIK, No. RM, no. HP), nomor rekam medis otomatis (`RM-000001`), riwayat kunjungan, dan hapus data khusus Admin.
- Manajemen Dokter dan Jadwal Praktik: CRUD dokter dan jadwal khusus Admin, validasi jadwal bentrok, serta proteksi hapus bila data masih berelasi.
- Pendaftaran Kunjungan dan Pemeriksaan: nomor antrian otomatis per jadwal dan tanggal, validasi hari praktik dan kuota, peringatan alergi pasien, serta alur status `Menunggu` -> `Diperiksa` -> `Selesai` / `Batal`.

## Teknologi

- PHP 8+ (Native, PDO prepared statements)
- MySQL / MariaDB
- HTML5, CSS3, Bootstrap 5.3, JavaScript (validasi form & modal konfirmasi)

## Cara Menjalankan di Lokal (XAMPP)

1. Simpan atau clone folder proyek ini ke `C:\xampp\htdocs\AmbaCare`.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, lalu import file `database/akucare_clinic.sql`.
4. Buka aplikasi melalui `http://localhost/AmbaCare/`.

## Konfigurasi Hosting (InfinityFree)

File `app/config.php` secara otomatis memakai konfigurasi lokal saat diakses dari `localhost` atau `127.0.0.1`. Untuk deploy ke hosting:

1. Buat database MySQL di panel hosting dan import isi `database/akucare_clinic.sql` lewat phpMyAdmin pada database tersebut (lewati baris `CREATE DATABASE` dan `USE` jika panel hosting sudah menyediakan nama database).
2. Buat file `app/config.hosting.php` pada hosting dengan format:

```php
<?php

$server = "NAMA_HOST_MYSQL";
$user = "USERNAME_MYSQL";
$password = "PASSWORD_MYSQL";
$nama_database = "NAMA_DATABASE_MYSQL";
```

File `app/config.hosting.php` sudah masuk `.gitignore` agar kredensial hosting tidak ikut terunggah ke repository publik.

## Akun Demo

| Peran | Username | Password |
| :--- | :--- | :--- |
| Admin | `admin` | `Admin123!` |
| Petugas | `petugas` | `Petugas123!` |

## Struktur Folder

```text
AmbaCare/
├── akun/password.php
├── app/
│   ├── config.php
│   ├── bootstrap.php
│   ├── helpers.php
│   ├── kunjungan.php
│   └── layout/{header.php, footer.php}
├── assets/
│   ├── css/app.css
│   ├── img/
│   └── js/app.js
├── database/akucare_clinic.sql
├── dokter/{index.php, form.php, delete.php}
├── jadwal/{index.php, form.php, delete.php}
├── kunjungan/{index.php, form.php, periksa.php, delete.php}
├── pasien/{index.php, form.php, detail.php, delete.php}
├── dashboard.php
├── index.php
├── login.php
└── logout.php
```
