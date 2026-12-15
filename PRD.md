# Product Requirements Document (PRD): AmbaCare Clinic

| Informasi Dokumen | Keterangan |
| :--- | :--- |
| **Nama Produk** | AmbaCare Clinic (Sistem Informasi Manajemen Klinik Rawat Jalan) |
| **Tagline** | *"Sehatmu adalah kepedulianku"* — Klinik Inklusif |
| **Versi Dokumen** | 2.0 (Termasuk Pembaruan Portal Pasien & Multi-Role Access) |
| **Penyusun / PIC PRD** | Benedictus Imanuel Wicaksono (NRP: 5025251039) |
| **Tim Pengembang** | Nabil Khairie (5025251066), Asher Yedhijah Hoesono (5025251106), Benedictus Imanuel Wicaksono (5025251039) |
| **Status** | Rancangan |

---

## 1. Ringkasan Eksekutif & Latar Belakang

### 1.1 Gambaran Umum Produk

**AmbaCare Clinic** adalah aplikasi web sistem informasi manajemen klinik berbasis **PHP Native** yang dirancang untuk mengelola administrasi pasien, master data dokter, jadwal praktik, serta alur kunjungan dan antrean poliklinik secara terpadu pada satu unit klinik rawat jalan. Selain melayani operasional internal bagi Administrator dan Petugas Pendaftaran, sistem ini juga menyediakan **Portal Mandiri Pasien** agar pasien dapat mendaftar akun, melengkapi profil medis dasar, melihat jadwal dokter aktif, mengajukan kunjungan secara daring (*online*), serta memantau status antrean dan hasil pemeriksaan.

### 1.2 Masalah yang Diselesaikan

1. **Lambatnya Proses Registrasi Loket:** Pencatatan manual atau sistem yang tidak terintegrasi memperlambat penerbitan nomor antrean bagi pasien baru maupun pasien lama.
2. **Ketidakkonsistenan Data & Bentrok Jadwal:** Risiko terjadinya nomor antrean ganda, tabrakan jam praktik dokter pada hari yang sama, dan pendaftaran yang melebihi kuota sesi poliklinik.
3. **Keterbatasan Akses Informasi Pasien:** Pasien tidak dapat mengecek ketersediaan jadwal dokter, mengajukan kunjungan dari rumah, maupun melihat ringkasan riwayat diagnosis serta tindakan medis secara mandiri.

### 1.3 Target & Metrik Keberhasilan (*Success Metrics*)

* **Kecepatan Layanan Pendaftaran:** Petugas mampu mencatat pasien baru maupun pasien lama ke dalam jadwal dokter hingga menerbitkan nomor antrean dalam waktu **kurang dari 2 menit**.
* **Integritas Data & Zero-Conflict:** 100% bebas dari nomor antrean ganda pada jadwal dan tanggal yang sama, bebas bentrok jadwal praktik dokter, serta bebas pendaftaran yang melampaui kuota poli.
* **Responsivitas Antarmuka:** Seluruh halaman dapat diakses dengan baik pada rentang layar *mobile* (`360px`) hingga *desktop* (`1366px`).

### 1.4 Batasan Ruang Lingkup (*Scope & Out-of-Scope*)

* **In-Scope:**
  * Landing page publik (profil klinik, jadwal dokter aktif, panggilan darurat `119` & `112`).
  * Autentikasi multi-role (`admin`, `petugas`, `pasien`) dan manajemen akun staf oleh Administrator.
  * Portal mandiri pasien (registrasi akun, pengisian profil medis dasar, pengajuan kunjungan, pembatalan kunjungan berstatus `menunggu`, dan riwayat pemeriksaan *read-only*).
  * Manajemen data pasien, dokter, jadwal praktik, serta alur kunjungan dan pemeriksaan medis dasar (keluhan, diagnosis, tindakan).
* **Out-of-Scope:**
  * Modul farmasi / manajemen stok obat dan apotek.
  * Modul kasir, penagihan (*billing*), dan pembayaran.
  * Pengubahan catatan klinis (diagnosis, tindakan, status pemeriksaan) oleh akun pasien.

---

## 2. Persona Pengguna & Matriks Hak Akses (*Role-Based Access Control*)

Sistem membagi pengguna ke dalam **1 akses publik tanpa akun** dan **3 *role* terautentikasi** dengan isolasi akses ketat (*role isolation*) pada sisi *server*.

| Modul / Fitur | Pengunjung Publik | Pasien (`pasien`) | Petugas Pendaftaran (`petugas`) | Administrator (`admin`) |
| :--- | :---: | :---: | :---: | :---: |
| **Landing Page & Jadwal Publik** | Lihat | Lihat | Lihat | Lihat |
| **Registrasi Akun Mandiri (`register.php`)** | Buat Akun (`pasien`) | \- | \- | \- |
| **Dashboard Statistik Harian Staf** | \- | \- | Lihat | Lihat |
| **Dashboard Portal & Info Klinik** | \- | Lihat milik sendiri | \- | \- |
| **Data Diri / Master Pasien** | \- | Isi wajib awal, lihat & ubah milik sendiri (NIK terkunci) | Lihat, Tambah, Ubah | Lihat, Tambah, Ubah, Hapus |
| **Master Data Dokter** | \- | Lihat dokter aktif | Lihat | Lihat, Tambah, Ubah, Hapus |
| **Jadwal Praktik Dokter** | Lihat dokter aktif | Lihat dokter aktif | Lihat | Lihat, Tambah, Ubah, Hapus |
| **Pengajuan Kunjungan** | \- | Ajukan atas nama sendiri & batalkan saat `menunggu` | Lihat, Tambah, Ubah, Hapus | Lihat, Tambah, Ubah, Hapus |
| **Pemeriksaan & Catatan Klinis** | \- | Lihat hasil milik sendiri (*read-only*) | Lihat, Tambah, Ubah, Hapus | Lihat, Tambah, Ubah, Hapus |
| **Kelola Akun Staf (`petugas`/`admin`)** | \- | \- | \- | Lihat, Tambah, Nonaktifkan |
| **Ubah Password Pribadi** | \- | Ubah | Ubah | Ubah |

---

## 3. Spesifikasi Fungsional (*Functional Requirements*)

### 3.1 Modul Publik & Autentikasi

* **FR-01 Landing Page (`index.php`):** Menampilkan identitas klinik, layanan utama, jadwal praktik dokter berstatus `aktif = 1`, tombol pintasan panggilan darurat (`119` dan `112`), serta navigasi menuju halaman Masuk (`login.php`) dan Daftar (`register.php`).
* **FR-02 Registrasi Mandiri Pasien (`register.php`):** Pengunjung dapat membuat akun dengan mengisi Nama Lengkap, Username, dan Password. Sistem otomatis menetapkan *role* `pasien`, melakukan *auto-login*, dan mengarahkan (*redirect*) pengguna ke `portal/profil.php`. Pendaftaran akun staf dari halaman publik tidak tersedia.
* **FR-03 Login & Pengalihan Berbasis Role (`login.php`):** Sistem memverifikasi kredensial dan status `aktif` pengguna, meregenerasi *session ID*, lalu mengarahkan `pasien` ke `portal/dashboard.php` dan `petugas`/`admin` ke `dashboard.php`.
* **FR-04 Manajemen Password (`akun/password.php`):** Setiap pengguna yang telah masuk dapat memperbarui kata sandi pribadi dengan memverifikasi kata sandi lama.

### 3.2 Modul Portal Mandiri Pasien (`portal/`)

* **FR-05 Wajib Lengkapi Profil (`portal/profil.php`):** Pasien baru wajib mengisi 16 digit NIK, tanggal lahir, jenis kelamin, nomor HP, alamat, golongan darah, dan riwayat alergi sebelum dapat mengakses halaman portal lainnya. Setelah disimpan pertama kali, kolom **NIK terkunci permanen**, sedangkan kontak dan alamat tetap dapat diperbarui.
* **FR-06 Dashboard Portal (`portal/dashboard.php`):** Menampilkan informasi umum klinik (nama, *tagline*, alamat, jam operasional, nomor telepon, kontak darurat `119` & `112`), daftar poli berdasarkan spesialisasi dokter aktif, jadwal dokter hari ini, ringkasan kunjungan mendatang, dan pintasan ajukan kunjungan.
* **FR-07 Jadwal Praktik Aktif (`portal/jadwal.php`):** Menampilkan jadwal praktik seluruh dokter aktif per hari secara *read-only*.
* **FR-08 Pengajuan Kunjungan Mandiri (`portal/ajukan.php`):** Pasien memilih tanggal kunjungan (minimal hari ini). Skrip klien otomatis menyaring (*filter*) daftar jadwal dokter yang bertugas pada hari tersebut. Setelah keluhan diisi, sistem menerbitkan nomor antrean berstatus `menunggu`.
* **FR-09 Riwayat Kunjungan & Pembatalan (`portal/riwayat.php`):** Pasien dapat memantau status antrean secara waktu nyata, melihat hasil diagnosis dan tindakan dokter setelah pemeriksaan selesai, serta membatalkan kunjungan selama status masih `menunggu`.

### 3.3 Modul Operasional Staf & Administrator

* **FR-10 Dashboard Staf (`dashboard.php`):** Menampilkan 4 *summary card* (Total Pasien, Dokter Aktif, Jadwal Praktik Hari Ini, Total Kunjungan Aktif Hari Ini), daftar dokter yang bertugas hari ini, serta tabel antrean yang diurutkan berdasarkan jam praktik dan nomor urut antrean.
* **FR-11 Manajemen Pasien (`pasien/`):** Mendukung operasi CRUD (hapus khusus `admin`), pencarian, dan paginasi. Nomor Rekam Medis berformat `RM000001` dibentuk secara dinamis dari *primary key* pasien, dan usia dihitung otomatis dari `tanggal_lahir`.
* **FR-12 Manajemen Dokter (`dokter/`):** Administrator dapat menambah, mengubah, menonaktifkan (`aktif = 0`), atau menghapus data dokter beserta nomor SIP dan spesialisasi. Petugas Pendaftaran memiliki akses *read-only*.
* **FR-13 Manajemen Jadwal Praktik (`jadwal/`):** Administrator mengatur sesi praktik dokter (hari 1–7, jam mulai, jam selesai, ruangan, kuota). Jika jadwal sudah memiliki riwayat kunjungan, kolom dokter dan hari otomatis dikunci saat penyuntingan.
* **FR-14 Manajemen Kunjungan & Pemeriksaan (`kunjungan/`):**
  * Pendaftaran kunjungan melalui loket (`kunjungan/form.php`) menggunakan mesin validasi yang sama dengan portal pasien (`app/kunjungan.php`).
  * Halaman pemeriksaan (`kunjungan/periksa.php`) menampilkan peringatan alergi pasien secara visual, mengubah status dari `menunggu` ke `diperiksa`, memungkinkan pengisian `diagnosis` dan `tindakan`, serta menyelesaikan sesi ke status `selesai`.

---

## 4. Aturan Bisnis & Validasi Data (*Business Rules*)

Seluruh aturan divalidasi berlapis di *client-side* (HTML5 & Vanilla JavaScript) dan diverifikasi ulang secara mutlak di *server-side* (PHP & SQL Constraints).

1. **Validasi Akun & Kredensial:**
   * `username`: Unik, 3–50 karakter alfanumerik.
   * `nama`: 3–100 karakter.
   * `password`: Minimal 8 karakter, disimpan menggunakan `password_hash()` bawaan PHP.
   * Relasi `pasien.user_id` bersifat `UNIQUE` dan `NULLABLE` (pasien yang didaftarkan langsung di loket tidak wajib memiliki akun portal).
2. **Validasi Identitas Pasien:**
   * `nik`: Wajib tepat 16 digit angka dan `UNIQUE`. Jika NIK sudah terdaftar, registrasi melalui portal ditolak dengan arahan menghubungi petugas loket.
   * `tanggal_lahir`: Rentang `1900-01-01` hingga tanggal hari ini (`CURDATE()`).
   * `jenis_kelamin`: Bernilai `'L'` atau `'P'`.
   * `no_hp`: Diawali angka `'0'`, panjang 10–15 digit.
   * `gol_darah`: `'A'`, `'B'`, `'AB'`, `'O'`, atau `NULL`.
   * `alergi`: Maksimal 255 karakter (`NULLABLE`).
3. **Validasi Jadwal Praktik:**
   * `jam_selesai > jam_mulai` dan `kuota` bernilai `1` hingga `100`.
   * **Anti-Bentrok Jadwal:** Satu dokter tidak boleh memiliki dua sesi pada hari yang sama jika `jam_mulai_baru < jam_selesai_lama` DAN `jam_selesai_baru > jam_mulai_lama`.
   * Dokter dengan `aktif = 0` disembunyikan dari jadwal publik dan seluruh *dropdown* pengajuan kunjungan.
4. **Validasi Kunjungan & Penerbitan Antrean (`app/kunjungan.php`):**
   * Dokter tujuan wajib berstatus aktif (`aktif = 1`).
   * `tanggal` kunjungan tidak boleh sebelum hari ini, dan indeks hari (`1`–`7`) dari tanggal tersebut wajib sama dengan `jadwal_praktik.hari`.
   * Total kunjungan dengan status `!= 'batal'` pada jadwal dan tanggal terkait tidak boleh melebihi `kuota`.
   * Satu pasien dilarang memiliki lebih dari satu kunjungan aktif (`menunggu` atau `diperiksa`) pada sesi jadwal dan tanggal yang sama.
   * **Penomoran Antrean:** `no_antrian = MAX(no_antrian) + 1` pada `(jadwal_id, tanggal)` terkait. Nomor dari kunjungan yang dibatalkan **tidak pernah dipakai ulang**.
5. **Siklus Status Pemeriksaan (*State Machine*):**
   * Alur bergerak searah: `menunggu` $\rightarrow$ `diperiksa` atau `batal`; `diperiksa` $\rightarrow$ `selesai` atau `batal`.
   * Status `selesai` dan `batal` bersifat **final** (tidak dapat diubah kembali).
   * Status `selesai` hanya dapat disimpan apabila kolom `diagnosis` telah diisi.
   * Penghapusan data kunjungan oleh staf hanya diizinkan saat status masih `menunggu` atau `batal`.

---

## 5. Spesifikasi Teknis & Arsitektur Sistem

### 5.1 Tumpukan Teknologi (*Tech Stack*)

* **Frontend:** HTML5, CSS3 (`assets/css/app.css`), Bootstrap 5.3.3, Bootstrap Icons 1.11.3, Tipografi DM Sans & Plus Jakarta Sans, serta Vanilla JavaScript (`assets/js/app.js`).
* **Backend:** PHP Native $\ge 8.0$ dengan pola *Post-Redirect-Get (PRG)* dan pemetaan URL langsung ke berkas PHP.
* **Database:** MySQL / MariaDB, *storage engine* `InnoDB`, *charset* `utf8mb4_unicode_ci`, dan ekstensi `PDO`.
* **Web Server:** Apache HTTP Server (XAMPP) dengan zona waktu `Asia/Jakarta`.

### 5.2 Perancangan Basis Data (`ambacare_clinic`)

Skema basis data menerapkan normalisasi **3NF** dengan lima tabel utama dan kebijakan integritas referensial `RESTRICT` (kecuali `pasien.user_id` menggunakan `ON DELETE SET NULL`):

* **`users`**: `id` (PK), `username` (UNIQUE), `password_hash`, `nama`, `role` (`ENUM('admin','petugas','pasien')`), `aktif` (`TINYINT(1)`), `created_at`.
* **`dokter`**: `id` (PK), `no_sip` (UNIQUE), `nama`, `spesialisasi`, `no_hp`, `aktif` (`TINYINT(1)`), `created_at`.
* **`pasien`**: `id` (PK), `user_id` (UNIQUE FK $\rightarrow$ `users.id`), `nik` (`CHAR(16)` UNIQUE), `nama`, `tanggal_lahir`, `jenis_kelamin`, `no_hp`, `alamat`, `gol_darah`, `alergi`, `created_at`.
* **`jadwal_praktik`**: `id` (PK), `dokter_id` (FK $\rightarrow$ `dokter.id`), `hari` (`1..7`), `jam_mulai`, `jam_selesai`, `ruangan`, `kuota` (`1..100`).
* **`kunjungan`**: `id` (PK), `pasien_id` (FK $\rightarrow$ `pasien.id`), `jadwal_id` (FK $\rightarrow$ `jadwal_praktik.id`), `tanggal`, `no_antrian`, `keluhan`, `diagnosis`, `tindakan`, `status` (`ENUM('menunggu','diperiksa','selesai','batal')`), `created_at`.

### 5.3 Keamanan & Konkurensi (*Security & Concurrency*)

* **Pencegahan *Race Condition*:** Fungsi `simpan_kunjungan()` di `app/kunjungan.php` membungkus proses cek kuota dan penerbitan antrean dalam transaksi basis data menggunakan penguncian baris pesimistis (`SELECT ... FOR UPDATE` pada `jadwal_praktik`).
* **Proteksi Serangan Web:**
  * *SQL Injection:* PDO *prepared statements* dengan `ATTR_EMULATE_PREPARES => false`.
  * *XSS:* *Output escaping* terpusat melalui fungsi pembantu berbasis `htmlspecialchars()`.
  * *CSRF:* Token acak 32-byte per sesi yang divalidasi otomatis pada setiap permintaan `POST` di `app/bootstrap.php`.
  * *Session Hijacking:* Regenerasi ID sesi saat login (`session_regenerate_id(true)`) dan pengaturan *cookie* `HttpOnly` serta `SameSite`.
  * *Directory & File Protection:* Pembatasan akses langsung peramban ke folder internal menggunakan `app/.htaccess` dan `database/.htaccess`.

---

## 6. Desain Antarmuka & Artefak Pengiriman (*Deliverables*)

### 6.1 Daftar Layar Desain UI (Figma — 19 Layar)

1. Beranda Publik (*Desktop* & *Mobile View* `360px`)
2. Halaman Masuk (*Login*)
3. Dashboard Utama Staf
4. Daftar Pasien (*Desktop* & *Mobile View*), Form Data Pasien, Rincian Data Pasien, dan Modal Konfirmasi Hapus Pasien
5. Daftar Dokter & Form Data Dokter
6. Daftar Jadwal Praktik & Form Jadwal Praktik
7. Daftar Kunjungan, Form Pendaftaran Kunjungan, Halaman Pemeriksaan Status `menunggu`, dan Halaman Pemeriksaan Status `diperiksa`
8. Halaman Ganti Password & Sidebar Navigasi Petugas (*Mobile View*)

### 6.2 Pembagian Peran Tim

* **Benedictus Imanuel Wicaksono (5025251039):** Penyusunan *Product Requirements Document (PRD)*, pengembangan kode (*Coding*), dan riview kode.
* **Asher Yedhijah Hoesono (5025251106):** Perancangan *UI/UX Design* di Figma, pengembangan kode (*Coding*), dan Demo Youtube.
* **Nabil Khairie (5025251066):** Pengembangan kode (*Coding*) , review kode, dan *Deployment* aplikasi.