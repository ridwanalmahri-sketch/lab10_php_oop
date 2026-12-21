Lab10Web_php_oop
Aplikasi praktikum Pemrograman Web berbasis PHP yang mencakup pemrograman berorientasi objek, arsitektur modular, autentikasi, REST API, dan pengujian aplikasi.
Informasi	Detail
Mata kuliah	Pemrograman Web
Cakupan	Praktikum 10, 11, 12, dan 13
Nama	M.Ridwan Al Mahri
NIM	312510157
Kelas	I251B
1. Gambaran Umum
Lab10Web merupakan project praktikum untuk menerapkan konsep PHP OOP dalam aplikasi web yang memiliki pemisahan tanggung jawab antara class, module, dan template.

Aplikasi menggunakan index.php sebagai front controller. Setiap permintaan halaman diproses melalui mekanisme routing berbasis whitelist sebelum module yang sesuai dimuat. URL rewrite pada Apache digunakan agar alamat halaman tidak perlu menampilkan index.php.

Fitur utama yang dikembangkan meliputi:
- Class Form untuk membangun elemen formulir secara dinamis.
- Class Database untuk mengelola koneksi dan operasi database menggunakan prepared statement.
- Class Auth untuk menangani autentikasi pengguna.
- Modul CRUD artikel dan kategori.
- Registrasi, login, logout, session, serta pembatasan akses berdasarkan role.
- REST API berbasis JSON dengan method GET, POST, PUT, PATCH, dan DELETE.
- Pemanggilan API menggunakan Fetch API.
- Pagination dan pencarian artikel melalui AJAX.
- Pengujian validasi, respons HTTP, dan kondisi error.
Project ini merupakan implementasi materi praktikum, bukan framework PHP mandiri.
2. Teknologi dan Kebutuhan Sistem
Komponen	Keterangan
Bahasa backend	PHP 7.4 atau lebih baru
Database	MySQL / MariaDB
Web server	Apache
URL rewrite	Apache mod_rewrite
Frontend	HTML, CSS, JavaScript
Komunikasi data	REST API, JSON, Fetch API
Lingkungan pengembangan	XAMPP atau Laragon
Editor	Visual Studio Code
Pengelolaan database	phpMyAdmin
Pastikan Apache, MySQL/MariaDB, dan ekstensi PHP yang dibutuhkan oleh konfigurasi lokal sudah tersedia sebelum menjalankan aplikasi.
3. Instalasi
3.1 Menempatkan project
Salin folder project ke direktori web server. Nama folder pada contoh ini adalah lab10_php_oop.

XAMPP
C:\xampp\htdocs\lab10_php_oop
Laragon
C:\laragon\www\lab10_php_oop
3.2 Mengaktifkan URL rewrite
Untuk XAMPP, buka file:
C:\xampp\apache\conf\httpd.conf
Pastikan baris berikut aktif dan tidak diawali tanda #:
LoadModule rewrite_module modules/mod_rewrite.so
Pada konfigurasi direktori htdocs, pastikan AllowOverride menggunakan nilai All:
<Directory "C:/xampp/htdocs">
    AllowOverride All
</Directory>
Simpan perubahan, kemudian restart Apache.
3.3 Menjalankan service
Buka XAMPP Control Panel atau Laragon, lalu jalankan Apache dan MySQL.
3.4 Menyiapkan database
Buka phpMyAdmin:
http://localhost/phpmyadmin
Tersedia dua cara untuk menyiapkan database.

Opsi A — Database lengkap

Import file database_lengkap.sql. File ini berisi struktur akhir Praktikum 10 dan 11, termasuk tabel users, kategori, dan artikel, beserta data contoh.

Apabila menggunakan file ini, proses import bertahap di Opsi B tidak perlu dilakukan.

Opsi B — Database bertahap
1. Import database.sql untuk membuat database latihan_oop, tabel, dan data contoh.
2. Gunakan database_update.sql satu kali apabila database versi lama perlu diperbarui dengan tetap mempertahankan data.
3. Jalankan database_praktikum11.sql satu kali untuk menambahkan kebutuhan autentikasi Praktikum 11.
database_praktikum11.sql menambahkan kolom password_hash dan role pada tabel users. Sesuai dokumentasi project, akun uji lama yang belum menggunakan hash akan dihapus pada proses tersebut. Pastikan data penting sudah dicadangkan sebelum menjalankan perubahan database.
3.5 Mengatur koneksi database
Periksa konfigurasi pada config.php:
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
Sesuaikan nilai username, password, dan db_name dengan konfigurasi MySQL/MariaDB pada komputer yang digunakan.
3.6 Mengakses aplikasi
Halaman daftar artikel:
http://localhost/lab10_php_oop/artikel/index
Halaman demo Fetch API:
http://localhost/lab10_php_oop/artikel/api-demo
Endpoint REST API:
http://localhost/lab10_php_oop/api/artikel.php
4. Struktur Direktori
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php
├── database.sql
├── database_update.sql
├── database_praktikum11.sql
├── database_lengkap.sql
├── mobil.php
├── latihan1_mahasiswa.php
├── produk.php
├── form_input.php
├── test_koneksi.php
├── form_user.php
├── JAWABAN_PERTANYAAN.md
├── JAWABAN_PRAKTIKUM_11.md
├── JAWABAN_PRAKTIKUM_12.md
├── LANGKAH_PENGERJAAN.md
├── LAPORAN_PRAKTIKUM_13.md
├── api/
│   ├── artikel.php
│   └── artikel-list.php
├── assets/
│   ├── css/
│   │   └── app.css
│   └── js/
│       ├── artikel-api.js
│       └── artikel-list.js
├── class/
│   ├── Form.php
│   ├── Database.php
│   └── Auth.php
├── module/
│   ├── artikel/
│   ├── kategori/
│   ├── auth/
│   ├── dashboard/
│   ├── profil/
│   └── admin/
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── bukti/
└── screenshots/
Direktori class menyimpan class inti aplikasi. Direktori module berisi halaman dan proses berdasarkan fitur. Direktori template menyimpan komponen tampilan yang digunakan bersama. Folder api berisi endpoint, sedangkan assets menyimpan CSS dan JavaScript.

Dokumentasi gambar pada bagian pengujian menggunakan path screenshots/.... Pastikan file gambar tersedia pada path tersebut di repository. Jika gambar disimpan di folder bukti, sesuaikan path gambar pada README atau nama foldernya.
5. Struktur Aplikasi dan Alur Request
index.php berperan sebagai front controller. Permintaan halaman diarahkan melalui .htaccess, kemudian diproses oleh router. Router memeriksa route terhadap daftar yang diizinkan (whitelist) sebelum memuat module dan template.
Browser
   |
   | Request URL
   v
Apache + .htaccess
   |
   v
index.php
   |
   +-- Memuat class yang diperlukan
   |
   +-- Memeriksa route berdasarkan whitelist
   |
   +-- Memuat template/header.php
   |
   +-- Memuat module sesuai route
   |       |
   |       +-- Menggunakan class/Form.php
   |       +-- Menggunakan class/Database.php
   |       +-- Menggunakan class/Auth.php
   |
   +-- Memuat template/footer.php
   |
   v
Response ke Browser
Pemisahan ini membuat pemrosesan request, operasi data, dan penyajian tampilan berada pada bagian yang berbeda.
6. Modul yang Diimplementasikan
Praktikum 10 — PHP OOP dan Modularisasi
Implementasi pada tahap ini meliputi:
- Class dan object, termasuk latihan class Mobil dan Mahasiswa.
- Class Form untuk menghasilkan beberapa jenis elemen input.
- Class Database untuk koneksi dan operasi data.
- Integrasi form dengan database.
- CRUD artikel dengan atribut judul, kategori, status, tag, dan isi.
- Modul kategori.
- Template header, sidebar, dan footer.
- Front controller, whitelist routing, serta URL rewrite.
Praktikum 11 — Autentikasi dan Hak Akses
Tahap ini menambahkan class Auth dan modul autentikasi yang terdiri dari registrasi, login, dan logout.

Fitur terkait meliputi:
- Pengelolaan session pengguna.
- Penyimpanan password dalam bentuk hash menggunakan password_hash().
- Verifikasi password saat login.
- Halaman dashboard dan profil.
- Pembagian role admin dan user.
- Pembatasan halaman pengelolaan pengguna untuk role admin.
- Pembatasan akses halaman tertentu bagi pengguna yang belum login.
Praktikum 12 — REST API dan Fetch API
Aplikasi menyediakan endpoint artikel yang menghasilkan respons JSON. Operasi pengambilan dan perubahan data dilakukan melalui method HTTP yang sesuai.

Halaman artikel/api-demo digunakan untuk mencoba pemanggilan API menggunakan Fetch API, termasuk operasi yang tidak memerlukan pemuatan ulang halaman.
Praktikum 13 — Pengujian dan Pengembangan Lanjutan
Tahap ini mencakup pengujian proses aplikasi, validasi, respons error, serta pengembangan daftar artikel dengan pagination dan pencarian AJAX.
7. Daftar Route
Base URL aplikasi:
http://localhost/lab10_php_oop
Route	Method	Fungsi	Ketentuan akses
/artikel/index	GET	Menampilkan daftar artikel	Publik
/artikel/tambah	GET/POST	Menambah artikel	Login
/artikel/ubah?id=N	GET/POST	Mengubah artikel	Login
/artikel/hapus	POST	Menghapus artikel	Login
/kategori/index	GET	Menampilkan kategori	Publik
/kategori/tambah	GET/POST	Menambah kategori	Login
/kategori/ubah?id=N	GET/POST	Mengubah kategori	Login
/auth/register	GET/POST	Registrasi pengguna	Publik
/auth/login	GET/POST	Login pengguna	Publik
/auth/logout	GET	Logout pengguna	Login
/dashboard/index	GET	Dashboard	Login
/profil/index	GET	Profil pengguna	Login
/admin/kelola	GET	Pengelolaan pengguna	Admin
/artikel/api-demo	GET	Halaman demo Fetch API	Halaman demo
Route yang tidak terdaftar pada whitelist akan diarahkan ke halaman 404. Operasi tulis pada REST API juga memerlukan session login.
8. Database dan Hak Akses
8.1 Struktur tabel users
Kolom	Tipe	Keterangan
id	INT AUTO_INCREMENT	Primary key
nama	VARCHAR(100)	Nama pengguna
email	VARCHAR(120)	Email unik
password_hash	VARCHAR(255)	Hash password
role	VARCHAR(20)	Role pengguna, default user
8.2 Mengatur role admin
Form registrasi tidak menyediakan pilihan role. Pengaturan admin dilakukan melalui phpMyAdmin atau query SQL:
UPDATE users
SET role = 'admin'
WHERE email = 'admin@example.com';
Ganti admin@example.com dengan alamat email akun yang akan diberi role admin.
9. Dokumentasi REST API
9.1 Endpoint
Endpoint utama:
http://localhost/lab10_php_oop/api/artikel.php
Respons API menggunakan format JSON dengan header:
Content-Type: application/json; charset=utf-8
Method	URL	Operasi	Login	Status sukses
GET	/api/artikel.php	Mengambil daftar artikel	Tidak	200
GET	/api/artikel.php?id=N	Mengambil satu artikel	Tidak	200
POST	/api/artikel.php	Menambahkan artikel	Ya	201
PUT	/api/artikel.php?id=N	Mengganti judul dan isi artikel	Ya	200
PATCH	/api/artikel.php?id=N	Memperbarui sebagian data	Ya	200
DELETE	/api/artikel.php?id=N	Menghapus artikel	Ya	200
9.2 Contoh respons GET
{
  "success": true,
  "data": [
    {
      "id": 2,
      "judul": "Artikel Kedua",
      "isi": "Isi artikel kedua"
    },
    {
      "id": 1,
      "judul": "Artikel Pertama",
      "isi": "Isi artikel pertama"
    }
  ]
}
9.3 Contoh request POST
Request menggunakan Content-Type: application/json dan header token CSRF:
Content-Type: application/json
X-CSRF-Token: <token-csrf>
Body:
{
  "judul": "Belajar API",
  "isi": "Isi artikel"
}
Contoh respons berhasil dengan status 201:
{
  "success": true,
  "message": "Artikel berhasil ditambahkan",
  "id": 3
}
9.4 Status HTTP
Status	Keterangan
200	Request berhasil
201	Data berhasil dibuat
400	Input tidak valid, ID tidak valid, atau body bukan JSON
401	Pengguna belum login untuk endpoint tulis
403	Token CSRF tidak valid
404	Artikel tidak ditemukan
405	HTTP method tidak didukung
500	Kesalahan internal server
9.5 Penanganan dan keamanan API
Implementasi API menerapkan ketentuan berikut:
- Operasi POST, PUT, PATCH, dan DELETE menggunakan session login.
- Permintaan tulis menyertakan token CSRF melalui header X-CSRF-Token.
- Validasi input dilakukan di sisi server.
- Query database menggunakan prepared statement.
- Pesan error yang dikirim ke client bersifat umum; detail exception disimpan pada error log.
- Data dari API pada halaman demo ditampilkan menggunakan textContent agar konten HTML diperlakukan sebagai teks.
9.6 Menjalankan demo
1. Pastikan Apache dan MySQL/MariaDB aktif.
2. Pastikan database sudah diimport.
3. Buka /api/artikel.php untuk melihat respons JSON.
4. Buka /artikel/api-demo untuk mencoba pemanggilan API melalui Fetch.
5. Login untuk menjalankan operasi tambah, ubah, dan hapus artikel.
10. Hasil Pengujian
Bagian ini mendokumentasikan hasil implementasi dan pengujian berdasarkan screenshot project. Gambar ditampilkan dari folder screenshots.
<details>
<summary><strong>Praktikum 10 — OOP, Form, Database, dan CRUD</strong></summary>
Class Mobil

Class Mahasiswa

Tiga object dibuat dengan data berbeda. Perubahan program studi pada object Andi tidak mengubah data object Budi dan Citra.

Implementasi class Form

Penggunaan Form

Hasil pengiriman data form

Pengujian koneksi database

Insert user menggunakan prepared statement

Data pada tabel users

Struktur direktori project

Template aplikasi

Implementasi routing

URL rewrite

Daftar artikel

Tambah artikel

Validasi input artikel

Ubah artikel

Hapus artikel

Pengujian tanda kutip dan karakter khusus

Class Produk

Modul kategori

Menu kategori pada sidebar

Halaman 404

</details><details>
<summary><strong>Praktikum 11 — Autentikasi dan Hak Akses</strong></summary>Struktur modul autentikasi

Registrasi pengguna

Validasi registrasi

Password tersimpan dalam bentuk hash

Login gagal

Login berhasil dan dashboard

Sidebar setelah login

Halaman profil

Logout

Akses dashboard tanpa login

Admin mengakses halaman kelola pengguna

User biasa ditolak dengan status 403

</details><details>
<summary><strong>Praktikum 12 dan 13 — REST API, Fetch, dan Pengujian</strong></summary>Endpoint JSON

Struktur file Praktikum 12

Halaman demo Fetch API

Pengujian request GET melalui Network tab

POST berhasil tanpa reload dengan status 201

Data tersimpan pada database

Penolakan input tidak valid dengan status 400

Permintaan tanpa login menghasilkan status 401

HTTP method tidak didukung menghasilkan status 405

Pengujian PUT/PATCH dan DELETE

Karakter HTML ditampilkan sebagai teks

Error state ketika database atau jaringan bermasalah

</details>11. Catatan Penggunaan
- Gunakan database_lengkap.sql untuk instalasi baru yang membutuhkan struktur akhir Praktikum 10 dan 11.
- Cadangkan database sebelum menjalankan file SQL yang mengubah struktur atau menghapus data.
- Sesuaikan config.php dengan kredensial database pada lingkungan masing-masing.
- Pastikan mod_rewrite dan konfigurasi .htaccess aktif jika menggunakan route tanpa index.php.
- Jangan menyimpan password, token, atau kredensial pribadi di repository.
- Sertakan direktori gambar pengujian agar dokumentasi pada README dapat ditampilkan dengan benar.
Author
M.Ridwan Al Mahri
NIM 312510157 · Kelas I251B

Project ini disusun sebagai dokumentasi implementasi Praktikum 10, 11, 12, dan 13 pada mata kuliah Pemrograman Web.
