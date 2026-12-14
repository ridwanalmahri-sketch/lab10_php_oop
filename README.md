# Lab10Web - PHP OOP, Framework Modular, Autentikasi, dan REST API

Praktikum 10, 11, dan 12 Pemrograman Web: PHP OOP, class library (Form dan Database), struktur aplikasi modular, front controller, routing whitelist, URL rewrite `.htaccess`, autentikasi (registrasi, login, logout, session, dan hak akses role), serta REST API dengan JSON dan Fetch/AJAX (Praktikum 12).

- **Nama: M.Ridwan Al Mahri**
- **NIM: 312510157**
- **Kelas: I251B**

## Deskripsi Project

Aplikasi ini menerapkan konsep OOP pada PHP. Class `Form` menghasilkan elemen form secara dinamis, dan class `Database` mengelola koneksi serta operasi data dengan prepared statement. Aplikasi disusun secara modular dengan direktori `class`, `module`, dan `template`. Semua request masuk lewat `index.php` (front controller), dicocokkan dengan whitelist route, lalu `.htaccess` membuat URL tidak perlu menuliskan `index.php`.

Contoh CRUD yang dibuat: modul **artikel** (judul, kategori, status, tag, isi) dan modul **kategori**.

Praktikum 11 menambahkan class `Auth`, modul `auth` (register, login, logout), `dashboard`, `profil`, dan `admin`, serta memperluas `Database`. Halaman tambah, ubah, dan hapus data hanya bisa diakses setelah login, dan route `admin/kelola` hanya untuk role admin.

## Kebutuhan Perangkat

- XAMPP atau Laragon (PHP 7.4+, Apache dengan `mod_rewrite`, MySQL/MariaDB)
- Browser
- Visual Studio Code
- Git

## Instalasi

1. Salin folder `lab10_php_oop` ke `C:\xampp\htdocs\` (XAMPP) atau `C:\laragon\www\` (Laragon). Nama folder harus persis `lab10_php_oop`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Aktifkan `mod_rewrite` dan `.htaccess` di `C:\xampp\apache\conf\httpd.conf`:
   - Pastikan baris `LoadModule rewrite_module modules/mod_rewrite.so` tidak diawali tanda `#`.
   - Pada blok `<Directory "C:/xampp/htdocs">` ubah `AllowOverride None` menjadi `AllowOverride All`.
   - Restart Apache.
4. Siapkan database (lihat bagian berikutnya).
5. Buka `http://localhost/lab10_php_oop/artikel/index`.
<img width="1912" height="875" alt="image" src="https://github.com/user-attachments/assets/91c02e5e-06d0-452d-8373-c0ea63abb0a2" />

## Konfigurasi Database

1. Buka phpMyAdmin (`http://localhost/phpmyadmin`).
2. **Cara tercepat:** import `database_lengkap.sql` (satu file, sudah berisi semua tabel akhir Praktikum 10 dan 11: `users`, `kategori`, `artikel`, beserta data contoh). Jika memakai file ini, lewati langkah 3 sampai 4 di bawah.
   Alternatif bertahap: import `database.sql` untuk instalasi baru. File ini membuat database `latihan_oop` beserta tabel `users`, `kategori`, dan `artikel`, lengkap dengan data contoh.
3. Jika database `latihan_oop` versi lama sudah ada dan datanya ingin dipertahankan, import `database_update.sql` satu kali saja.
4. Untuk Praktikum 11, jalankan `database_praktikum11.sql` satu kali. File ini menambahkan kolom `password_hash` dan `role` pada tabel `users`. Akun uji lama (tanpa hash) dihapus.
5. Sesuaikan `config.php` bila perlu:

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
```

## Struktur Folder

```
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
│   └── artikel.php           (endpoint REST API artikel)
├── assets/js/
│   └── artikel-api.js        (Fetch API, Praktikum 12)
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
```

## Daftar Route

| URL | Fungsi |
|---|---|
| `/lab10_php_oop/artikel/index` | Daftar artikel |
| `/lab10_php_oop/artikel/tambah` | Tambah artikel |
| `/lab10_php_oop/artikel/ubah?id=N` | Ubah artikel |
| `/lab10_php_oop/artikel/hapus` (POST) | Hapus artikel |
| `/lab10_php_oop/kategori/index` | Daftar kategori |
| `/lab10_php_oop/kategori/tambah` | Tambah kategori |
| `/lab10_php_oop/kategori/ubah?id=N` | Ubah kategori |
| `/lab10_php_oop/auth/register` | Registrasi pengguna |
| `/lab10_php_oop/auth/login` | Login |
| `/lab10_php_oop/auth/logout` | Logout |
| `/lab10_php_oop/dashboard/index` | Dashboard (wajib login) |
| `/lab10_php_oop/profil/index` | Profil (wajib login) |
| `/lab10_php_oop/admin/kelola` | Kelola pengguna (khusus admin) |
| `/lab10_php_oop/artikel/api-demo` | Halaman demo Fetch API (Praktikum 12) |
| route lain | Halaman 404 |

Route yang wajib login: `dashboard/index`, `profil/index`, `artikel/tambah`, `artikel/ubah`, `artikel/hapus`, `kategori/tambah`, `kategori/ubah`.

## Skema Tabel users (Praktikum 11)

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT AUTO_INCREMENT | Primary key |
| nama | VARCHAR(100) | Nama pengguna |
| email | VARCHAR(120) | UNIQUE |
| password_hash | VARCHAR(255) | Hasil `password_hash()` |
| role | VARCHAR(20) | Default `user` |

## Akun Uji

| Email | Role | Password |
|---|---|---|
| admin@example.com | admin | (dibuat sendiri saat registrasi, tidak dicantumkan) |
| (akun user biasa) | user | (dibuat sendiri saat registrasi, tidak dicantumkan) |

Role admin diatur lewat phpMyAdmin: `UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';` Form registrasi tidak menyediakan pilihan role.

## Dokumentasi REST API (Praktikum 12)

Endpoint: `http://localhost/lab10_php_oop/api/artikel.php`

Respons selalu berupa JSON (`Content-Type: application/json; charset=utf-8`).

| Method | URL | Fungsi | Login | Status sukses |
|---|---|---|---|---|
| GET | `/api/artikel.php` | Daftar artikel | Tidak | 200 |
| GET | `/api/artikel.php?id=N` | Satu artikel | Tidak | 200 |
| POST | `/api/artikel.php` | Tambah artikel | Ya | 201 |
| PUT | `/api/artikel.php?id=N` | Ganti artikel (judul dan isi) | Ya | 200 |
| PATCH | `/api/artikel.php?id=N` | Ubah sebagian | Ya | 200 |
| DELETE | `/api/artikel.php?id=N` | Hapus artikel | Ya | 200 |

### Format request dan response

**GET daftar artikel**

```json
{
  "success": true,
  "data": [
    { "id": 2, "judul": "Artikel Kedua", "isi": "..." },
    { "id": 1, "judul": "Artikel Pertama", "isi": "..." }
  ]
}
```

**POST tambah artikel** (header `Content-Type: application/json` dan `X-CSRF-Token`)

```json
{ "judul": "Belajar API", "isi": "Isi artikel" }
```

Respons 201:

```json
{ "success": true, "message": "Artikel berhasil ditambahkan", "id": 3 }
```

**Respons gagal**

```json
{ "success": false, "message": "Judul dan isi wajib diisi" }
```

### Status HTTP yang digunakan

| Status | Kondisi |
|---|---|
| 200 | Berhasil (GET, PUT, PATCH, DELETE) |
| 201 | Data berhasil dibuat (POST) |
| 400 | Input tidak valid (judul atau isi kosong, ID tidak valid, body bukan JSON) |
| 401 | Belum login pada endpoint tulis |
| 403 | Token CSRF tidak valid |
| 404 | Artikel tidak ditemukan |
| 405 | Method tidak didukung |
| 500 | Kesalahan server (pesan umum, detail hanya di error log) |

### Autentikasi dan keamanan

- Endpoint tulis (POST, PUT, PATCH, DELETE) memakai session login Praktikum 11. Tanpa login, balasan **401 berupa JSON**, bukan redirect HTML.
- Perlindungan CSRF: token disimpan di session, ditanam di halaman demo (`data-csrf`), dan dikirim JavaScript lewat header `X-CSRF-Token`. Token yang salah menghasilkan 403.
- Validasi dilakukan di server dan semua query memakai prepared statement.
- Pesan error ke client bersifat umum, tidak membocorkan detail exception atau database.
- Data ditampilkan di halaman dengan `textContent`, sehingga karakter HTML tampil sebagai teks.

### Cara menjalankan

1. Pastikan Apache dan MySQL berjalan dan database sudah diimport (`database_lengkap.sql`).
2. Buka `http://localhost/lab10_php_oop/api/artikel.php` untuk melihat JSON.
<img width="1919" height="186" alt="image" src="https://github.com/user-attachments/assets/a9d07109-f757-4063-9157-623ffa33efde" />

3. Buka `http://localhost/lab10_php_oop/artikel/api-demo` untuk halaman pemanggil API (Fetch). Login dulu agar bisa menambah, mengubah, dan menghapus artikel.
<img width="1919" height="880" alt="image" src="https://github.com/user-attachments/assets/dcbbf84a-ee1a-43a4-b427-08aba285cbbc" />

## Alur Kerja Aplikasi

```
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
```

## Langkah Pengujian dan Hasil

### 1. Class dan Object

**Class Mobil** - `http://localhost/lab10_php_oop/mobil.php`

<img width="1919" height="422" alt="image" src="https://github.com/user-attachments/assets/80769c9d-0722-4e59-9990-1489bc4890b2" />

**Latihan 1: class Mahasiswa** - `http://localhost/lab10_php_oop/latihan1_mahasiswa.php`

Tiga object dibuat dengan data berbeda. Setelah program studi Andi diubah, Budi dan Citra tidak berubah, membuktikan object bersifat independen.
<img width="1919" height="602" alt="image" src="https://github.com/user-attachments/assets/71b0066d-924b-44f0-88a2-24fac9a14b9c" />

### 2. Class Form

**Kode class Form** - `class/Form.php`

![Kode class Form](screenshots/03-class-form-kode.png)

**Penggunaan Form** - `http://localhost/lab10_php_oop/form_input.php`

Semua tipe input tampil: text, password, date, radio, select, checkbox, dan textarea.

<img width="1919" height="456" alt="image" src="https://github.com/user-attachments/assets/0bbf0af8-70ca-40f3-83c9-018ed215fcd8" />


**Hasil pengiriman data (checkbox lebih dari satu nilai)**

![Hasil POST Form](screenshots/05-form-hasil-post.png)

### 3. Class Database

**Koneksi Database** - `http://localhost/lab10_php_oop/test_koneksi.php`

![Koneksi database berhasil](screenshots/06-koneksi-database.png)

**Insert user dengan prepared statement** - `http://localhost/lab10_php_oop/form_user.php`

![Form user dan pesan berhasil](screenshots/07-form-user.png)

**Data tersimpan di tabel users (phpMyAdmin)**

![Tabel users](screenshots/08-tabel-users.png)

### 4. Struktur Direktori, Template, dan Routing

**Struktur direktori project di VS Code**

![Struktur direktori](screenshots/09-struktur-direktori.png)

**Template (header, sidebar, footer)**

![Template](screenshots/10-template.png)

**Routing** - `index.php` dengan whitelist route

![Kode router](screenshots/11-routing-kode.png)

**URL rewrite** - `http://localhost/lab10_php_oop/artikel/index` terbuka tanpa `index.php`

![URL rewrite](screenshots/12-url-rewrite.png)

### 5. Hasil Pengujian CRUD Artikel

**Daftar artikel (Read)**

![Daftar artikel](screenshots/13-artikel-index.png)

**Tambah artikel (Create)**

![Tambah artikel](screenshots/14-artikel-tambah.png)

**Validasi server-side: pesan kesalahan tampil dan data input tidak hilang**

![Validasi artikel](screenshots/15-artikel-validasi.png)

**Ubah artikel (Update)**

![Ubah artikel](screenshots/16-artikel-ubah.png)

**Hapus artikel (Delete)**

![Hapus artikel](screenshots/17-artikel-hapus.png)

**Uji tanda kutip dan karakter khusus (prepared statement)**

![Karakter khusus](screenshots/18-artikel-karakter-khusus.png)

### 6. Latihan Pengayaan

**A. Class Produk** - `http://localhost/lab10_php_oop/produk.php`

![Class Produk](screenshots/19-class-produk.png)

**D. Modul kategori** - daftar, tambah, dan ubah

![Daftar kategori](screenshots/20-kategori-index.png)

![Tambah dan ubah kategori](screenshots/21-kategori-tambah-ubah.png)

**Menu kategori pada sidebar**

![Sidebar kategori](screenshots/22-sidebar-kategori.png)

### 7. Praktikum 11: Autentikasi

**Struktur direktori Praktikum 11 (Auth.php, module/auth, module/dashboard)**

![Struktur Praktikum 11](screenshots/24-struktur-praktikum11.png)

**Registrasi** - `http://localhost/lab10_php_oop/auth/register`

![Form registrasi](screenshots/25-registrasi.png)

**Validasi registrasi (password kurang dari 8 karakter, email sudah terdaftar)**

![Validasi registrasi](screenshots/26-registrasi-validasi.png)

**Password tersimpan sebagai hash di tabel users (phpMyAdmin)**

![Hash password](screenshots/27-hash-password.png)

**Login gagal (pesan umum)**

![Login gagal](screenshots/28-login-gagal.png)

**Login berhasil dan dashboard**

![Dashboard](screenshots/29-dashboard.png)

**Sidebar setelah login**

![Sidebar login](screenshots/30-sidebar-login.png)

**Halaman profil**

![Profil](screenshots/31-profil.png)

**Logout**

![Logout](screenshots/32-logout.png)

**Akses dashboard tanpa login (dialihkan ke halaman login)**

![Akses tanpa login](screenshots/33-akses-tanpa-login.png)

**Pengujian role: admin membuka kelola pengguna**

![Admin kelola](screenshots/34-admin-kelola.png)

**Pengujian role: user biasa ditolak (403)**

![Role 403](screenshots/35-role-403.png)

### 8. Halaman 404

Route yang tidak terdaftar, contoh `http://localhost/lab10_php_oop/admin/rahasia`, menampilkan 404 dengan template tetap tampil.

![Halaman 404](screenshots/23-halaman-404.png)

### 9. Praktikum 12: REST API dan Fetch

**JSON endpoint GET** - `http://localhost/lab10_php_oop/api/artikel.php`

![JSON endpoint](screenshots/36-json-endpoint.png)

**Struktur direktori Praktikum 12 (api, assets/js, api-demo)**

![Struktur Praktikum 12](screenshots/37-struktur-praktikum12.png)

**Halaman pemanggil API (Fetch) menampilkan daftar artikel**

![Halaman api-demo](screenshots/38-api-demo.png)

**Network tab: request GET (URL, method, status 200, response)**

![Network GET](screenshots/39-network-get.png)

**POST berhasil tanpa reload (status 201) dan request payload di Network tab**

![POST berhasil](screenshots/40-post-berhasil.png)

**Data tersimpan di database (phpMyAdmin)**

![Data di database](screenshots/41-data-database.png)

**Penolakan input tidak valid (status 400)**

![Validasi 400](screenshots/42-validasi-400.png)

**Uji tanpa login (status 401, JSON bukan redirect HTML)**

![Tanpa login 401](screenshots/43-tanpa-login-401.png)

**Method tidak didukung (status 405)**

![Method 405](screenshots/44-method-405.png)

**Pengayaan: PUT/PATCH dan DELETE**

![PUT dan DELETE](screenshots/45-put-delete.png)

**Karakter HTML tampil sebagai teks (bukan dieksekusi)**

![Karakter HTML](screenshots/46-karakter-html.png)

**Error state saat database mati atau jaringan gagal**

![Error state](screenshots/47-error-state.png)
