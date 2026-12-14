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

### 1. Class dan Object (Praktikum 10)

**Class Mobil** - `http://localhost/lab10_php_oop/mobil.php`

<img width="1919" height="422" alt="image" src="https://github.com/user-attachments/assets/80769c9d-0722-4e59-9990-1489bc4890b2" />

**Class Mahasiswa** - `http://localhost/lab10_php_oop/latihan1_mahasiswa.php`

Setelah program studi Andi diubah, Budi dan Citra tidak berubah, membuktikan object bersifat independen.

<img width="1919" height="602" alt="image" src="https://github.com/user-attachments/assets/71b0066d-924b-44f0-88a2-24fac9a14b9c" />

### 2. Form dan Database

**Penggunaan Form** - `http://localhost/lab10_php_oop/form_input.php`

<img width="1919" height="456" alt="image" src="https://github.com/user-attachments/assets/0bbf0af8-70ca-40f3-83c9-018ed215fcd8" />

**Koneksi Database** - `http://localhost/lab10_php_oop/test_koneksi.php`

<img width="1919" height="153" alt="image" src="https://github.com/user-attachments/assets/c55d2af7-9898-4a2a-af35-2bca88bdf4eb" />

### 3. Struktur, Routing, dan CRUD

**Struktur direktori project**

<img width="1846" height="804" alt="Screenshot 2026-12-14 145440" src="https://github.com/user-attachments/assets/7b70a406-4ab4-48eb-b615-9bafec6c9a80" />
<img width="1846" height="804" alt="Screenshot 2026-12-14 145440" src="https://github.com/user-attachments/assets/f543f9ac-3e1f-4ab6-8475-5303769b1911" />


**URL rewrite** - `http://localhost/lab10_php_oop/artikel/index` terbuka tanpa `index.php`

<img width="1918" height="883" alt="image" src="https://github.com/user-attachments/assets/e4ee913c-cea8-4b82-8601-d7b0eaab929e" />


**CRUD artikel** - daftar artikel dan validasi form (pesan kesalahan tampil, data input tidak hilang)

<img width="1919" height="487" alt="image" src="https://github.com/user-attachments/assets/f11511c9-4f17-4636-bfbc-9c35e2c3ec06" />

**Halaman 404** - `http://localhost/lab10_php_oop/admin/rahasia`

<img width="1918" height="476" alt="image" src="https://github.com/user-attachments/assets/809cefba-8c07-4a76-8c72-f1bbfa8ca5b8" />


### 4. Autentikasi (Praktikum 11)

**Registrasi** - `http://localhost/lab10_php_oop/auth/register`

<img width="1919" height="575" alt="image" src="https://github.com/user-attachments/assets/b90c1768-0457-4742-90e9-b1471dacec20" />


**Password tersimpan sebagai hash** (phpMyAdmin, tabel `users`)

<img width="1918" height="644" alt="image" src="https://github.com/user-attachments/assets/df5bde28-ee5f-4c3d-a873-eb7f7fdbcdf4" />


**Akses dashboard tanpa login** (dialihkan ke halaman login)

<img width="1919" height="440" alt="image" src="https://github.com/user-attachments/assets/97acb936-3f5f-4c70-a997-a14888bfd6d8" />

### 5. REST API dan Fetch (Praktikum 12)

**JSON endpoint** - `http://localhost/lab10_php_oop/api/artikel.php`

<img width="1919" height="231" alt="image" src="https://github.com/user-attachments/assets/0e0ddc7f-30d4-479a-8c32-4a51adcc90a6" />


**Halaman pemanggil API (Fetch)** - `http://localhost/lab10_php_oop/artikel/api-demo`

<img width="1919" height="880" alt="image" src="https://github.com/user-attachments/assets/3a9b196a-266b-450a-a25d-d842c53a8c41" />

**POST berhasil tanpa reload** (status 201, Network tab)

<img width="1919" height="985" alt="image" src="https://github.com/user-attachments/assets/2e5d6281-810b-4a00-81ad-56822d4e7fb1" />


**POST tanpa login** (status 401, JSON bukan redirect HTML)

<img width="1919" height="1002" alt="image" src="https://github.com/user-attachments/assets/0e37433e-9f61-4f3a-a76c-ef46b8f540e4" />
