# Guide Penggunaan Website AmbaCare

AmbaCare adalah sistem informasi klinik berbasis web. Admin dan petugas memakainya untuk mengelola pasien, dokter, jadwal praktik, antrian, dan pemeriksaan. Pasien memakainya untuk mendaftar akun, mengajukan kunjungan, dan melihat riwayat berobat.

Dokumen ini menjelaskan cara memakai setiap halaman. Cara memasang aplikasi ada di bagian paling bawah.

## Daftar isi

1. [Tiga jenis pengguna](#tiga-jenis-pengguna)
2. [Beranda publik](#beranda-publik)
3. [Daftar dan masuk](#daftar-dan-masuk)
4. [Panduan untuk pasien](#panduan-untuk-pasien)
5. [Panduan untuk petugas dan admin](#panduan-untuk-petugas-dan-admin)
6. [Alur status kunjungan](#alur-status-kunjungan)
7. [Aturan dan batasan](#aturan-dan-batasan)
8. [Pesan error yang sering muncul](#pesan-error-yang-sering-muncul)
9. [Instalasi dan konfigurasi](#instalasi-dan-konfigurasi)
10. [Struktur folder](#struktur-folder)

## Tiga jenis pengguna

| Peran | Dapat apa | Masuk ke |
| :--- | :--- | :--- |
| Pasien | Mengisi data diri, melihat jadwal dokter, mengajukan dan membatalkan kunjungan, melihat riwayat | Portal pasien |
| Petugas | Mengelola pasien, mendaftarkan kunjungan, memeriksa pasien, melihat data dokter dan jadwal | Dashboard |
| Admin | Semua yang bisa dilakukan petugas, ditambah mengelola dokter dan jadwal praktik, serta menghapus data | Dashboard |

Akun petugas dan admin dibuat lewat database, tidak lewat halaman daftar. Halaman daftar hanya membuat akun pasien.

Akun demo setelah import database:

| Peran | Username | Password |
| :--- | :--- | :--- |
| Admin | `admin` | `Admin123!` |
| Petugas | `petugas` | `Petugas123!` |

Ganti kedua password ini sebelum aplikasi dipakai di hosting.

## Beranda publik

Alamat: `index.php`. Siapa saja bisa membukanya tanpa login.

- Hero di bagian atas berisi tombol ke jadwal praktik dan layanan.
- Layanan klinik menampilkan tiga layanan utama.
- Alur layanan menjelaskan tiga langkah: daftar akun, pilih jadwal, datang dan diperiksa.
- Jadwal praktik dokter menampilkan hari, jam, dokter, spesialisasi, dan ruangan. Hanya jadwal aktif yang tampil.
- Bagian darurat berisi nomor 119 (medis) dan 112 (darurat). Di ponsel, nomor ini bisa diketuk untuk menelepon.
- Tombol Masuk dan Daftar ada di pojok kanan atas.

## Daftar dan masuk

### Membuat akun pasien

1. Klik Daftar di beranda, atau buka `register.php`.
2. Isi nama lengkap (3 sampai 100 karakter).
3. Isi username (3 sampai 50 karakter, boleh huruf, angka, titik, garis bawah, dan tanda hubung).
4. Isi kata sandi minimal 8 karakter, lalu ulangi di kolom konfirmasi.
5. Kirim formulir. Jika username belum dipakai, akun langsung jadi.

### Masuk

1. Buka `login.php` atau klik Masuk.
2. Isi username dan kata sandi.
3. Sistem mengarahkan pasien ke portal pasien. Petugas dan admin diarahkan ke dashboard.

Pengguna yang sudah login dan membuka halaman login atau daftar akan langsung diarahkan ke halaman utamanya.

### Keluar dan ganti password

- Keluar: buka menu akun di pojok kanan atas, lalu pilih keluar.
- Ganti password: pilih Ganti password di menu akun. Isi password lama, password baru minimal 8 karakter, dan konfirmasinya.

## Panduan untuk pasien

Portal pasien punya lima menu di sidebar: Dashboard, Jadwal Dokter, Ajukan Kunjungan, Riwayat, dan Data Diri.

### 1. Lengkapi data diri

Setelah daftar dan masuk untuk pertama kali, kamu harus mengisi data diri sebelum bisa memakai fitur lain.

| Kolom | Wajib | Aturan |
| :--- | :--- | :--- |
| NIK | Ya | 16 digit angka, tidak boleh sama dengan pasien lain |
| Nama lengkap | Ya | Maksimal 100 karakter |
| Tanggal lahir | Ya | Tanggal yang valid |
| Jenis kelamin | Ya | Pilih satu |
| No. HP | Ya | 8 sampai 20 karakter, boleh angka, `+`, dan `-` |
| Golongan darah | Tidak | Pilih dari daftar |
| Alergi | Tidak | Maksimal 255 karakter. Isi bila ada alergi obat atau makanan |
| Alamat | Ya | Alamat lengkap |

Jika NIK sudah terdaftar, hubungi petugas pendaftaran. Setelah tersimpan, data bisa diubah lewat tombol Edit data diri di halaman Data Diri.

### 2. Lihat jadwal dokter

Menu Jadwal Dokter menampilkan hari praktik, jam, dokter, spesialisasi, ruangan, dan kuota. Cek menu ini dulu supaya kamu tahu hari mana dokter yang kamu butuhkan praktik.

### 3. Ajukan kunjungan

1. Buka menu Ajukan Kunjungan.
2. Pilih tanggal kunjungan. Tanggal paling awal adalah hari ini.
3. Pilih jadwal praktik. Hari pada tanggal yang dipilih harus sama dengan hari praktik jadwal tersebut.
4. Tulis keluhan utama.
5. Klik Ajukan kunjungan.

Setelah berhasil, muncul pesan berisi nomor antrian. Datanglah ke klinik sesuai tanggal dan jadwal itu.

Pengajuan ditolak jika:
- jam praktik pada hari ini sudah berakhir (pilih tanggal lain),
- kamu sudah terdaftar pada jadwal dan tanggal yang sama,
- kuota jadwal pada tanggal itu sudah penuh,
- keluhan kosong.

### 4. Lihat riwayat dan batalkan kunjungan

Menu Riwayat menampilkan semua kunjungan beserta statusnya. Kunjungan yang masih berstatus Menunggu punya tombol Batalkan. Setelah dokter mulai memeriksa, kunjungan tidak bisa dibatalkan dari portal. Hubungi petugas jika perlu.

## Panduan untuk petugas dan admin

Sidebar dashboard punya lima menu: Dashboard, Pasien, Dokter, Jadwal Praktik, dan Kunjungan. Fitur yang khusus Admin ditandai di tiap bagian.

### Dashboard

Halaman ini merangkum kondisi klinik hari ini:

- Empat kartu angka: total pasien, dokter aktif, jadwal hari ini, dan kunjungan hari ini.
- Rekap status hari ini: jumlah kunjungan Menunggu, Diperiksa, Selesai, dan Batal.
- Tabel antrian hari ini. Tombol Periksa atau Lihat di kolom Aksi membuka halaman pemeriksaan.
- Kotak Dokter hari ini menampilkan jam, ruangan, dan bar kuota (jumlah terisi dari total).
- Tombol Daftarkan kunjungan di banner atas membuka formulir pendaftaran kunjungan.

### Pasien

Menu Pasien dipakai untuk mencari dan mengelola data pasien.

- Cari: ketik nama, NIK, nomor rekam medis, atau nomor HP di kolom pencarian.
- Tambah pasien: klik tombol tambah, isi formulir (kolom sama seperti data diri pasien di atas), lalu simpan. Nomor rekam medis dibuat otomatis dengan format `RM-000001`.
- Detail: buka satu pasien untuk melihat data lengkap dan riwayat kunjungannya. Jika pasien punya alergi, peringatannya tampil di halaman ini.
- Edit: ubah data pasien. NIK tetap tidak boleh sama dengan pasien lain.
- Hapus (Admin saja): pasien yang sudah punya riwayat kunjungan tidak bisa dihapus.

### Dokter

- Semua pengguna dashboard bisa melihat daftar dokter.
- Admin bisa menambah, mengedit, dan menghapus dokter.
- Kolom wajib: nama dokter, spesialisasi, No. SIP, dan No. HP. Status dokter (aktif atau tidak) bisa diatur.
- No. SIP harus unik. Dokter yang masih punya jadwal tidak bisa dihapus.

### Jadwal praktik

- Semua pengguna dashboard bisa melihat jadwal.
- Admin bisa menambah, mengedit, dan menghapus jadwal.
- Kolom: dokter, hari, jam mulai, jam selesai, ruangan, kuota, dan status.
- Jam selesai harus lebih besar dari jam mulai.
- Kuota harus lebih dari 0.
- Sistem menolak jadwal yang bentrok dengan jadwal aktif dokter yang sama pada hari dan jam tersebut.
- Jadwal yang sudah dipakai kunjungan tidak bisa dihapus. Ubah statusnya menjadi tidak aktif jika jadwal tidak dipakai lagi.

### Kunjungan

Menu ini adalah pusat kerja harian.

**Mendaftarkan kunjungan**

1. Klik Daftarkan kunjungan.
2. Pilih pasien, jadwal praktik, dan tanggal.
3. Tulis keluhan.
4. Simpan. Nomor antrian dibuat otomatis per jadwal dan per tanggal.

Aturan validasi sama dengan pengajuan oleh pasien: hari harus cocok dengan hari praktik, kuota tidak boleh penuh, dan satu pasien tidak bisa mendaftar dua kali pada jadwal dan tanggal yang sama. Pengajuan dari pasien juga muncul di daftar ini.

**Memeriksa pasien**

1. Buka kunjungan lewat tombol Periksa.
2. Halaman pemeriksaan menampilkan data pasien, keluhan, dan peringatan alergi jika ada. Baca alergi sebelum memberi tindakan.
3. Klik Mulai periksa. Status berubah menjadi Diperiksa.
4. Isi diagnosis (wajib) dan tindakan (boleh kosong), lalu klik Selesaikan. Status berubah menjadi Selesai.

**Membatalkan dan menghapus**

- Kunjungan berstatus Menunggu atau Diperiksa bisa dibatalkan dari halaman pemeriksaan.
- Hanya kunjungan berstatus Batal yang bisa dihapus, dan hanya oleh Admin.
- Kunjungan Selesai tidak bisa dibatalkan atau dihapus, karena menyimpan catatan medis.

## Alur status kunjungan

```text
Menunggu --> Diperiksa --> Selesai
    |            |
    +--> Batal <-+
```

| Status | Artinya | Yang bisa dilakukan |
| :--- | :--- | :--- |
| Menunggu | Pasien terdaftar, belum diperiksa | Mulai periksa, batalkan. Pasien juga bisa membatalkan sendiri dari portal |
| Diperiksa | Dokter sedang memeriksa | Isi diagnosis dan tindakan lalu selesaikan, atau batalkan |
| Selesai | Pemeriksaan selesai dan catatan medis tersimpan | Hanya dilihat |
| Batal | Kunjungan dibatalkan | Admin bisa menghapusnya |

Urutan harus dijalankan satu per satu. Misalnya, kunjungan tidak bisa langsung diselesaikan dari status Menunggu.

## Aturan dan batasan

- Nomor antrian dihitung per jadwal dan per tanggal, mulai dari 001. Kunjungan berstatus Batal tidak dihitung ke kuota.
- Kuota dihitung per tanggal. Jadwal yang penuh pada satu tanggal masih bisa dipakai pada tanggal lain.
- Tanggal kunjungan tidak boleh sebelum hari ini. Untuk hari ini, jam praktik belum boleh berakhir.
- Setiap formulir punya proteksi CSRF. Jika halaman dibiarkan terbuka terlalu lama lalu dikirim, muat ulang halaman dan isi lagi.
- Data yang dihapus tidak bisa dikembalikan. Sistem akan meminta konfirmasi lewat jendela pop-up sebelum menghapus.
- Pasien hanya bisa melihat dan mengubah data miliknya sendiri. Halaman dashboard tidak bisa dibuka oleh pasien, dan sebaliknya.

## Pesan error yang sering muncul

| Pesan | Penyebab | Solusi |
| :--- | :--- | :--- |
| Username sudah digunakan | Username sudah terdaftar | Pakai username lain |
| NIK sudah terdaftar | NIK dipakai pasien lain | Hubungi petugas pendaftaran |
| Kuota jadwal praktik pada tanggal tersebut sudah penuh | Antrian sudah mencapai kuota | Pilih tanggal atau jadwal lain |
| Pasien sudah terdaftar pada jadwal dan tanggal tersebut | Pendaftaran ganda | Cek riwayat kunjungan |
| Jadwal praktik pada hari ini sudah berakhir | Jam selesai jadwal sudah lewat | Pilih tanggal lain |
| Jadwal bentrok dengan jadwal aktif dokter | Dokter sudah punya jadwal di jam itu | Ubah jam atau hari |
| Diagnosis wajib diisi sebelum menyelesaikan pemeriksaan | Kolom diagnosis kosong | Isi diagnosis |
| Pasien tidak dapat dihapus karena sudah memiliki riwayat kunjungan | Pasien punya kunjungan | Biarkan datanya |
| Koneksi database gagal | MySQL belum jalan, kredensial salah, atau ekstensi `pdo_mysql` belum aktif | Cek bagian instalasi |

## Instalasi dan konfigurasi

Teknologi: PHP 8 atau lebih baru dengan ekstensi `pdo_mysql`, MySQL atau MariaDB, dan Bootstrap 5.3.

### Menjalankan di komputer lokal (XAMPP)

1. Simpan folder proyek di `C:\xampp\htdocs\AmbaCare`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, lalu import `database/ambacare_clinic.sql`.
4. Buka `http://localhost/AmbaCare/`.

Tanpa XAMPP, kamu tetap perlu server MySQL dan PHP dengan `pdo_mysql` aktif. Setelah itu, jalankan `php -S localhost:8000` di folder proyek dan buka `http://localhost:8000`. Live Server milik editor tidak cocok, karena hanya melayani file statis dan tidak menjalankan PHP.

### Deploy ke hosting (InfinityFree)

`app/config.php` memakai konfigurasi lokal saat diakses dari `localhost` atau `127.0.0.1`. Di luar itu, ia membaca `app/config.hosting.php`.

1. Buat database MySQL di panel hosting, lalu import `database/ambacare_clinic.sql` lewat phpMyAdmin. Lewati baris `CREATE DATABASE` dan `USE` jika panel sudah menyediakan nama database.
2. Buat `app/config.hosting.php` di hosting:

```php
<?php

$server = "NAMA_HOST_MYSQL";
$user = "USERNAME_MYSQL";
$password = "PASSWORD_MYSQL";
$nama_database = "NAMA_DATABASE_MYSQL";
```

3. Upload seluruh file proyek ke `htdocs`.

File `app/config.hosting.php` masuk `.gitignore`, jadi kredensial hosting tidak ikut terunggah ke repository.

## Struktur folder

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
├── database/ambacare_clinic.sql
├── dokter/{index.php, form.php, delete.php}
├── jadwal/{index.php, form.php, delete.php}
├── kunjungan/{index.php, form.php, periksa.php, delete.php}
├── pasien/{index.php, form.php, detail.php, delete.php}
├── portal/{dashboard.php, jadwal.php, ajukan.php, riwayat.php, profil.php}
├── dashboard.php
├── index.php
├── login.php
├── register.php
└── logout.php
```
