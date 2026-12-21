Lab10Web - PHP OOP, Framework Modular, Autentikasi, dan REST API, dan Testing

Praktikum 10, 11, 12, dan 13 Pemrograman Web: PHP OOP, class library (Form dan Database), struktur aplikasi modular, front controller, routing whitelist, URL rewrite .htaccess, autentikasi (registrasi, login, logout, session, dan hak akses role), serta REST API dengan JSON dan Fetch/AJAX (Praktikum 12), serta testing, debugging, performa, pagination, dan pencarian AJAX (Praktikum 13).

Nama: M.Ridwan Al Mahri
NIM: 312510157
Kelas: I251B
Deskripsi Project

Aplikasi ini menerapkan konsep OOP pada PHP. Class Form menghasilkan elemen form secara dinamis, dan class Database mengelola koneksi serta operasi data dengan prepared statement. Aplikasi disusun secara modular dengan direktori class, module, dan template. Semua request masuk lewat index.php (front controller), dicocokkan dengan whitelist route, lalu .htaccess membuat URL tidak perlu menuliskan index.php.

Contoh CRUD yang dibuat: modul artikel (judul, kategori, status, tag, isi) dan modul kategori.

Praktikum 11 menambahkan class Auth, modul auth (register, login, logout), dashboard, profil, dan admin, serta memperluas Database. Halaman tambah, ubah, dan hapus data hanya bisa diakses setelah login, dan route admin/kelola hanya untuk role admin.

Kebutuhan Perangkat
XAMPP atau Laragon (PHP 7.4+, Apache dengan mod_rewrite, MySQL/MariaDB)
Browser
Visual Studio Code
Git
Instalasi
Salin folder lab10_php_oop ke C:\xampp\htdocs\ (XAMPP) atau C:\laragon\www\ (Laragon). Nama folder harus persis lab10_php_oop.
Jalankan Apache dan MySQL dari XAMPP Control Panel.
Aktifkan mod_rewrite dan .htaccess di C:\xampp\apache\conf\httpd.conf:
Pastikan baris LoadModule rewrite_module modules/mod_rewrite.so tidak diawali tanda #.
Pada blok <Directory "C:/xampp/htdocs"> ubah AllowOverride None menjadi AllowOverride All.
Restart Apache.
Siapkan database (lihat bagian berikutnya).
Buka http://localhost/lab10_php_oop/artikel/index.

Tampilkan Gambar

Konfigurasi Database
Buka phpMyAdmin (http://localhost/phpmyadmin).
Cara tercepat: import database_lengkap.sql (satu file, sudah berisi semua tabel akhir Praktikum 10 dan 11: users, kategori, artikel, beserta data contoh). Jika memakai file ini, lewati langkah 3 sampai 4 di bawah. Alternatif bertahap: import database.sql untuk instalasi baru. File ini membuat database latihan_oop beserta tabel users, kategori, dan artikel, lengkap dengan data contoh.
Jika database latihan_oop versi lama sudah ada dan datanya ingin dipertahankan, import database_update.sql satu kali saja.
Untuk Praktikum 11, jalankan database_praktikum11.sql satu kali. File ini menambahkan kolom password_hash dan role pada tabel users. Akun uji lama (tanpa hash) dihapus.
Sesuaikan config.php bila perlu:
php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
Struktur Folder
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php                 (front controller dan router)
├── database.sql
├── database_update.sql
├── database_praktikum11.sql
├── database_lengkap.sql      (semua tabel Praktikum 10 + 11)
├── mobil.php                 (class Mobil)
├── latihan1_mahasiswa.php    (Latihan 1)
├── produk.php                (Latihan Pengayaan A)
├── form_input.php            (Form dinamis, Latihan 2)
├── test_koneksi.php          (uji koneksi Database)
├── form_user.php             (integrasi Form dan Database)
├── JAWABAN_PERTANYAAN.md
├── JAWABAN_PRAKTIKUM_11.md
├── JAWABAN_PRAKTIKUM_12.md
├── LANGKAH_PENGERJAAN.md
├── api/                      (Praktikum 12)
│   ├── artikel.php           (endpoint REST API artikel)
│   └── artikel-list.php      (pagination dan pencarian, Praktikum 13)
├── assets/
│   ├── css/app.css           (tampilan aplikasi)
│   └── js/
│       ├── artikel-api.js    (Fetch API, Praktikum 12)
│       └── artikel-list.js   (daftar artikel, Praktikum 13)
├── bukti/                    (screenshot pengujian Praktikum 13)
├── LAPORAN_PRAKTIKUM_13.md
├── class/
│   ├── Form.php
│   ├── Database.php          (+ method API Praktikum 12)
│   └── Auth.php              (Praktikum 11)
├── module/
│   ├── artikel/              (index, tambah, ubah, hapus, api-demo, _opsi)
│   ├── kategori/             (index, tambah, ubah)
│   ├── auth/                 (register, login, logout)
│   ├── dashboard/            (index)
│   ├── profil/               (index)
│   └── admin/                (kelola)
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
Daftar Route
URL	Fungsi
/lab10_php_oop/artikel/index	Daftar artikel
/lab10_php_oop/artikel/tambah	Tambah artikel
/lab10_php_oop/artikel/ubah?id=N	Ubah artikel
/lab10_php_oop/artikel/hapus (POST)	Hapus artikel
/lab10_php_oop/kategori/index	Daftar kategori
/lab10_php_oop/kategori/tambah	Tambah kategori
/lab10_php_oop/kategori/ubah?id=N	Ubah kategori
/lab10_php_oop/auth/register	Registrasi pengguna
/lab10_php_oop/auth/login	Login
/lab10_php_oop/auth/logout	Logout
/lab10_php_oop/dashboard/index	Dashboard (wajib login)
/lab10_php_oop/profil/index	Profil (wajib login)
/lab10_php_oop/admin/kelola	Kelola pengguna (khusus admin)
/lab10_php_oop/artikel/api-demo	Halaman demo Fetch API (Praktikum 12)
route lain	Halaman 404

Route yang wajib login: dashboard/index, profil/index, artikel/tambah, artikel/ubah, artikel/hapus, kategori/tambah, kategori/ubah.

Skema Tabel users (Praktikum 11)
Kolom	Tipe	Keterangan
id	INT AUTO_INCREMENT	Primary key
nama	VARCHAR(100)	Nama pengguna
email	VARCHAR(120)	UNIQUE
password_hash	VARCHAR(255)	Hasil password_hash()
role	VARCHAR(20)	Default user
Akun Uji
Email	Role	Password
admin@example.com	admin	(dibuat sendiri saat registrasi, tidak dicantumkan)
(akun user biasa)	user	(dibuat sendiri saat registrasi, tidak dicantumkan)

Role admin diatur lewat phpMyAdmin: UPDATE users SET role = 'admin' WHERE email = 'admin@example.com'; Form registrasi tidak menyediakan pilihan role.

Dokumentasi REST API (Praktikum 12)

Endpoint: http://localhost/lab10_php_oop/api/artikel.php

Respons selalu berupa JSON (Content-Type: application/json; charset=utf-8).

Method	URL	Fungsi	Login	Status sukses
GET	/api/artikel.php	Daftar artikel	Tidak	200
GET	/api/artikel.php?id=N	Satu artikel	Tidak	200
POST	/api/artikel.php	Tambah artikel	Ya	201
PUT	/api/artikel.php?id=N	Ganti artikel (judul dan isi)	Ya	200
PATCH	/api/artikel.php?id=N	Ubah sebagian	Ya	200
DELETE	/api/artikel.php?id=N	Hapus artikel	Ya	200
Format request dan response

GET daftar artikel

json
{
  "success": true,
  "data": [
    { "id": 2, "judul": "Artikel Kedua", "isi": "..." },
    { "id": 1, "judul": "Artikel Pertama", "isi": "..." }
  ]
}

POST tambah artikel (header Content-Type: application/json dan X-CSRF-Token)

json
{ "judul": "Belajar API", "isi": "Isi artikel" }

Respons 201:

json
{ "success": true, "message": "Artikel berhasil ditambahkan", "id": 3 }

Respons gagal

json
{ "success": false, "message": "Judul dan isi wajib diisi" }
Status HTTP yang digunakan
Status	Kondisi
200	Berhasil (GET, PUT, PATCH, DELETE)
201	Data berhasil dibuat (POST)
400	Input tidak valid (judul atau isi kosong, ID tidak valid, body bukan JSON)
401	Belum login pada endpoint tulis
403	Token CSRF tidak valid
404	Artikel tidak ditemukan
405	Method tidak didukung
500	Kesalahan server (pesan umum, detail hanya di error log)
Autentikasi dan keamanan
Endpoint tulis (POST, PUT, PATCH, DELETE) memakai session login Praktikum 11. Tanpa login, balasan 401 berupa JSON, bukan redirect HTML.
Perlindungan CSRF: token disimpan di session, ditanam di halaman demo (data-csrf), dan dikirim JavaScript lewat header X-CSRF-Token. Token yang salah menghasilkan 403.
Validasi dilakukan di server dan semua query memakai prepared statement.
Pesan error ke client bersifat umum, tidak membocorkan detail exception atau database.
Data ditampilkan di halaman dengan textContent, sehingga karakter HTML tampil sebagai teks.
Cara menjalankan
Pastikan Apache dan MySQL berjalan dan database sudah diimport (database_lengkap.sql).
Buka http://localhost/lab10_php_oop/api/artikel.php untuk melihat JSON.

Tampilkan Gambar

Buka http://localhost/lab10_php_oop/artikel/api-demo untuk halaman pemanggil API (Fetch). Login dulu agar bisa menambah, mengubah, dan menghapus artikel.

Tampilkan Gambar

Alur Kerja Aplikasi
Browser
   | Request: /artikel/tambah
   v
Apache + .htaccess
   v
index.php (Front Controller / Router)
   +--> Memuat class library
   +--> Memilih route artikel/tambah (whitelist)
   +--> template/header.php
   +--> module/artikel/tambah.php
   |        +--> Form.php
   |        +--> Database.php
   +--> template/footer.php
   v
Response HTML ke Browser
Langkah Pengujian dan Hasil
1. Class dan Object (Praktikum 10)

Class Mobil - http://localhost/lab10_php_oop/mobil.php

Tampilkan Gambar

Class Mahasiswa - http://localhost/lab10_php_oop/latihan1_mahasiswa.php

Setelah program studi Andi diubah, Budi dan Citra tidak berubah, membuktikan object bersifat independen.

Tampilkan Gambar

2. Form dan Database

Penggunaan Form - http://localhost/lab10_php_oop/form_input.php

Tampilkan Gambar

Koneksi Database - http://localhost/lab10_php_oop/test_koneksi.php

Tampilkan Gambar

3. Struktur, Routing, dan CRUD

Struktur direktori project

Tampilkan Gambar Tampilkan Gambar

URL rewrite - http://localhost/lab10_php_oop/artikel/index terbuka tanpa index.php

Tampilkan Gambar

CRUD artikel - daftar artikel dan validasi form (pesan kesalahan tampil, data input tidak hilang)

Tampilkan Gambar

Halaman 404 - http://localhost/lab10_php_oop/admin/rahasia

Tampilkan Gambar

4. Autentikasi (Praktikum 11)

Registrasi - http://localhost/lab10_php_oop/auth/register

Tampilkan Gambar

Password tersimpan sebagai hash (phpMyAdmin, tabel users)

Tampilkan Gambar

Akses dashboard tanpa login (dialihkan ke halaman login)

Tampilkan Gambar

5. REST API dan Fetch (Praktikum 12)

JSON endpoint - http://localhost/lab10_php_oop/api/artikel.php

Tampilkan Gambar

Halaman pemanggil API (Fetch) - http://localhost/lab10_php_oop/artikel/api-demo

Tampilkan Gambar

POST berhasil tanpa reload (status 201, Network tab)

Tampilkan Gambar

POST tanpa login (status 401, JSON bukan redirect HTML)

Tampilkan Gambar

Praktikum 13: Testing, Debugging, Performa, dan Usability

Laporan lengkap: LAPORAN_PRAKTIKUM_13.md.

Fitur dan perbaikan
Daftar artikel: pencarian judul dan isi (debounce 350 ms), tombol halaman bernomor, pilihan 5/10/20 data, urutan terbaru/terlama.
Semua form POST aplikasi utama memakai token CSRF.
Tampilan baru yang responsif (assets/css/app.css).
database_lengkap.sql untuk instalasi baru. Akun uji: admin@test.local dan user@test.local, password Uji12345! (hanya untuk localhost).
Endpoint daftar artikel

GET /lab10_php_oop/api/artikel-list.php?q=php&page=1&per_page=10&sort=baru

Respons JSON berisi success, data, dan pagination (current_page, per_page, total, total_pages).

Hasil pengujian

TC-01 s.d. TC-10 dan AJ-01 s.d. AJ-08 berstatus PASS (Chromium headless, PHP built-in server, MariaDB, 200 artikel uji). Ukuran halaman daftar turun dari 62.313 ke 10.519 byte, sedangkan jumlah request naik dari 1 ke 4. Usability, Lighthouse, dan pengujian di XAMPP belum dilakukan.

Bukti

Halaman pertama

Halaman pertama

Halaman berikutnya

Halaman berikutnya

Pencarian cocok

Pencarian cocok

Pencarian tidak ditemukan

Tidak ditemukan

Request gagal (simulasi)

Request gagal