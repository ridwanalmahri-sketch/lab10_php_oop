# PRAKTIKUM PEMOGRAMAN WEB - PHP - OOP

Aplikasi praktikum Pemrograman Web berbasis PHP yang menerapkan pemrograman berorientasi objek, struktur aplikasi modular, autentikasi pengguna, REST API, dan pengujian fitur.

| Informasi | Detail |
|---|---|
| Mata kuliah | Pemrograman Web |
| Praktikum | 10, 11, 12, dan 13 |
| Nama | M.Ridwan Al Mahri |
| NIM | 312510157 |
| Kelas | I251B |

---

## 1. Deskripsi

Lab10Web merupakan project praktikum untuk menerapkan konsep PHP OOP dalam aplikasi web. Kode disusun dengan pemisahan antara class, module, dan template agar setiap bagian memiliki tanggung jawab yang jelas.

Seluruh request halaman diproses melalui `index.php` sebagai *front controller*. Router memeriksa route berdasarkan whitelist sebelum memuat module yang sesuai. Apache `mod_rewrite` digunakan agar URL halaman tidak perlu menampilkan `index.php`.

Fitur yang diimplementasikan:

- Class `Form` untuk membangun elemen form secara dinamis.
- Class `Database` untuk koneksi dan operasi database menggunakan prepared statement.
- Class `Auth` untuk proses autentikasi pengguna.
- CRUD artikel dan kategori.
- Registrasi, login, logout, session, dan pembatasan akses berdasarkan role.
- REST API artikel dengan respons JSON.
- Fetch API untuk komunikasi asynchronous.
- Pagination dan pencarian artikel menggunakan AJAX.
- Pengujian validasi input, respons HTTP, dan kondisi error.

## 2. Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | PHP 7.4+ |
| Database | MySQL / MariaDB |
| Web server | Apache |
| URL rewrite | Apache `mod_rewrite` |
| Frontend | HTML, CSS, JavaScript |
| API | REST API, JSON, Fetch API |
| Lingkungan lokal | XAMPP atau Laragon |
| Editor | Visual Studio Code |
| Database manager | phpMyAdmin |

## 3. Instalasi

### 3.1. Persiapan project

Letakkan folder project dengan nama `lab10_php_oop` pada direktori web server.

**XAMPP**

```text
C:\xampp\htdocs\lab10_php_oop
```

**Laragon**

```text
C:\laragon\www\lab10_php_oop
```

### 3.2. Aktifkan Apache mod_rewrite

Untuk XAMPP, buka file berikut:

```text
C:\xampp\apache\conf\httpd.conf
```

Pastikan baris ini aktif dan tidak diawali tanda `#`:

```apache
LoadModule rewrite_module modules/mod_rewrite.so
```

Pada konfigurasi direktori `htdocs`, gunakan `AllowOverride All`:

```apache
<Directory "C:/xampp/htdocs">
    AllowOverride All
</Directory>
```

Simpan perubahan, kemudian restart Apache.

### 3.3. Jalankan service

Buka XAMPP Control Panel atau Laragon, lalu jalankan Apache dan MySQL.

### 3.4. Siapkan database

Buka phpMyAdmin melalui alamat:

```text
http://localhost/phpmyadmin
```

Terdapat dua metode instalasi database.

**Opsi A — Import database lengkap**

Import file `database_lengkap.sql`. File ini berisi tabel akhir Praktikum 10 dan 11, yaitu `users`, `kategori`, dan `artikel`, beserta data contoh.

Jika menggunakan opsi ini, langkah import bertahap pada Opsi B tidak perlu dilakukan.

**Opsi B — Import bertahap**

- Import `database.sql` untuk membuat database `latihan_oop`, tabel, dan data contoh.
- Gunakan `database_update.sql` satu kali apabila database versi lama perlu diperbarui dengan tetap mempertahankan data.
- Jalankan `database_praktikum11.sql` satu kali untuk menambahkan kebutuhan autentikasi Praktikum 11.

`database_praktikum11.sql` menambahkan kolom `password_hash` dan `role` pada tabel `users`. Sesuai dokumentasi project, akun uji lama yang belum menggunakan hash akan dihapus. Cadangkan data sebelum menjalankan perubahan database.

### 3.5. Konfigurasi database

Periksa pengaturan pada `config.php`:

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
```

Sesuaikan username, password, dan nama database dengan konfigurasi MySQL/MariaDB di komputer yang digunakan.

### 3.6. Jalankan aplikasi

Halaman daftar artikel:

```text
http://localhost/lab10_php_oop/artikel/index
```

Halaman demo Fetch API:

```text
http://localhost/lab10_php_oop/artikel/api-demo
```

Endpoint REST API:

```text
http://localhost/lab10_php_oop/api/artikel.php
```

## 4. Struktur Direktori

```text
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
```

Direktori `class` menyimpan class inti aplikasi. Direktori `module` berisi halaman dan proses berdasarkan fitur. Direktori `template` menyimpan komponen tampilan bersama. Folder `api` berisi endpoint REST API, sedangkan `assets` menyimpan CSS dan JavaScript.

Folder `bukti` dan `screenshots` ditampilkan sesuai dokumentasi project. Pastikan path gambar di bawah sesuai dengan nama folder dan file yang benar-benar ada di repository.

## 5. Arsitektur dan Alur Request

`index.php` berfungsi sebagai *front controller*. Request halaman diarahkan melalui `.htaccess`, kemudian diperiksa oleh router. Hanya route yang terdaftar pada whitelist yang akan diproses.

```text
Browser
   |
   | Request URL
   v
Apache + .htaccess
   |
   v
index.php (Front Controller)
   |
   +-- Memuat class yang diperlukan
   |
   +-- Memeriksa route (whitelist)
   |
   +-- Memuat template/header.php
   |
   +-- Memuat module berdasarkan route
   |      |
   |      +-- Form.php
   |      +-- Database.php
   |      +-- Auth.php
   |
   +-- Memuat template/footer.php
   |
   v
Response ke Browser
```

Pemisahan class, module, dan template memisahkan operasi data, alur aplikasi, dan penyajian tampilan.

## 6. Implementasi Praktikum

### Praktikum 10 — PHP OOP dan aplikasi modular

- Class dan object, termasuk latihan class `Mobil` dan `Mahasiswa`.
- Class `Form` untuk membuat elemen input secara dinamis.
- Class `Database` untuk koneksi dan operasi database.
- Integrasi form dengan database.
- CRUD artikel dengan atribut judul, kategori, status, tag, dan isi.
- Modul kategori.
- Template header, sidebar, dan footer.
- Front controller, whitelist routing, dan URL rewrite.

### Praktikum 11 — Autentikasi dan hak akses

- Registrasi, login, dan logout.
- Pengelolaan session pengguna.
- Penyimpanan password menggunakan `password_hash()`.
- Verifikasi password ketika login.
- Dashboard dan halaman profil.
- Role `admin` dan `user`.
- Pembatasan halaman pengelolaan pengguna untuk admin.
- Pembatasan akses halaman tertentu bagi pengguna yang belum login.

### Praktikum 12 — REST API dan Fetch API

- Endpoint artikel dengan respons JSON.
- Pengambilan daftar artikel dan detail artikel.
- Operasi tambah, ubah, dan hapus melalui HTTP method.
- Pemanggilan API menggunakan Fetch API.
- Halaman demo API tanpa reload.
- Validasi input dan perlindungan CSRF untuk endpoint tulis.

### Praktikum 13 — Pengujian dan pengembangan lanjutan

- Pengujian fitur dan validasi input.
- Pemeriksaan respons ketika database atau jaringan bermasalah.
- Pagination daftar artikel.
- Pencarian artikel menggunakan AJAX.
- Pemeriksaan request melalui browser Network tab.

## 7. Daftar Route

Base URL aplikasi:

```text
http://localhost/lab10_php_oop
```

| Route | Method | Fungsi | Akses |
|---|---|---|---|
| `/artikel/index` | GET | Daftar artikel | Publik |
| `/artikel/tambah` | GET/POST | Tambah artikel | Login |
| `/artikel/ubah?id=N` | GET/POST | Ubah artikel | Login |
| `/artikel/hapus` | POST | Hapus artikel | Login |
| `/kategori/index` | GET | Daftar kategori | Publik |
| `/kategori/tambah` | GET/POST | Tambah kategori | Login |
| `/kategori/ubah?id=N` | GET/POST | Ubah kategori | Login |
| `/auth/register` | GET/POST | Registrasi | Publik |
| `/auth/login` | GET/POST | Login | Publik |
| `/auth/logout` | GET | Logout | Login |
| `/dashboard/index` | GET | Dashboard | Login |
| `/profil/index` | GET | Profil | Login |
| `/admin/kelola` | GET | Kelola pengguna | Admin |
| `/artikel/api-demo` | GET | Demo Fetch API | Halaman demo |

Route yang tidak terdaftar pada whitelist akan menampilkan halaman 404. Operasi tulis pada REST API memerlukan session login.

## 8. Database dan Role Pengguna

### 8.1. Struktur tabel `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT AUTO_INCREMENT | Primary key |
| `nama` | VARCHAR(100) | Nama pengguna |
| `email` | VARCHAR(120) | Email unik |
| `password_hash` | VARCHAR(255) | Hash password |
| `role` | VARCHAR(20) | Role pengguna, default `user` |

### 8.2. Mengatur role admin

Form registrasi tidak menyediakan pilihan role. Pengaturan role admin dilakukan melalui phpMyAdmin:

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'admin@example.com';
```

Ganti `admin@example.com` dengan email akun yang akan diberi role admin.

## 9. Dokumentasi REST API

### 9.1. Endpoint

```text
http://localhost/lab10_php_oop/api/artikel.php
```

Respons menggunakan format JSON dengan header:

```http
Content-Type: application/json; charset=utf-8
```

| Method | URL | Fungsi | Login | Status sukses |
|---|---|---|---|---|
| GET | `/api/artikel.php` | Daftar artikel | Tidak | 200 |
| GET | `/api/artikel.php?id=N` | Detail artikel | Tidak | 200 |
| POST | `/api/artikel.php` | Tambah artikel | Ya | 201 |
| PUT | `/api/artikel.php?id=N` | Ganti judul dan isi | Ya | 200 |
| PATCH | `/api/artikel.php?id=N` | Ubah sebagian data | Ya | 200 |
| DELETE | `/api/artikel.php?id=N` | Hapus artikel | Ya | 200 |

### 9.2. Contoh respons GET

```json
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
```

### 9.3. Contoh request POST

Header request:

```http
Content-Type: application/json
X-CSRF-Token: <token-csrf>
```

Body:

```json
{
  "judul": "Belajar API",
  "isi": "Isi artikel"
}
```

Contoh respons berhasil dengan status `201`:

```json
{
  "success": true,
  "message": "Artikel berhasil ditambahkan",
  "id": 3
}
```

### 9.4. Status HTTP

| Status | Keterangan |
|---|---|
| `200` | Request berhasil |
| `201` | Data berhasil dibuat |
| `400` | Input tidak valid, ID tidak valid, atau body bukan JSON |
| `401` | Belum login untuk endpoint tulis |
| `403` | Token CSRF tidak valid |
| `404` | Artikel tidak ditemukan |
| `405` | HTTP method tidak didukung |
| `500` | Kesalahan internal server |

### 9.5. Validasi dan keamanan API

- Endpoint POST, PUT, PATCH, dan DELETE menggunakan session login.
- Token CSRF dikirim melalui header `X-CSRF-Token`.
- Validasi input dilakukan di sisi server.
- Query database menggunakan prepared statement.
- Pesan error untuk client tidak membocorkan detail exception atau database.
- Data dari API ditampilkan menggunakan `textContent` agar konten HTML diperlakukan sebagai teks.

### 9.6. Menjalankan demo API

1. Pastikan Apache dan MySQL/MariaDB aktif.
2. Pastikan database sudah diimport.
3. Buka `/api/artikel.php` untuk melihat respons JSON.
4. Buka `/artikel/api-demo` untuk mencoba Fetch API.
5. Login untuk mencoba operasi tambah, ubah, dan hapus artikel.

## 10. Hasil Pengujian

Screenshot berikut mendokumentasikan hasil implementasi dan pengujian project. Pastikan file gambar tersedia pada folder `screenshots` di repository agar dapat ditampilkan oleh GitHub.

### 10.1. Praktikum 10 — OOP, Form, Database, dan CRUD

**Class Mobil**

![Class Mobil](screenshots/01-class-mobil.png)

**Class Mahasiswa**

Tiga object dibuat dengan data berbeda. Perubahan program studi pada object Andi tidak mengubah data object Budi dan Citra.

![Class Mahasiswa](screenshots/02-latihan1-mahasiswa.png)

**Kode class Form**

![Kode class Form](screenshots/03-class-form-kode.png)

**Penggunaan Form**

![Penggunaan Form](screenshots/04-penggunaan-form.png)

**Hasil pengiriman data form**

![Hasil POST Form](screenshots/05-form-hasil-post.png)

**Koneksi database**

![Koneksi database](screenshots/06-koneksi-database.png)

**Insert user menggunakan prepared statement**

![Form user](screenshots/07-form-user.png)

**Data pada tabel users**

![Tabel users](screenshots/08-tabel-users.png)

**Struktur direktori**

![Struktur direktori](screenshots/09-struktur-direktori.png)

**Template aplikasi**

![Template](screenshots/10-template.png)

**Kode routing**

![Kode router](screenshots/11-routing-kode.png)

**URL rewrite**

![URL rewrite](screenshots/12-url-rewrite.png)

**Daftar artikel**

![Daftar artikel](screenshots/13-artikel-index.png)

**Tambah artikel**

![Tambah artikel](screenshots/14-artikel-tambah.png)

**Validasi artikel**

![Validasi artikel](screenshots/15-artikel-validasi.png)

**Ubah artikel**

![Ubah artikel](screenshots/16-artikel-ubah.png)

**Hapus artikel**

![Hapus artikel](screenshots/17-artikel-hapus.png)

**Pengujian karakter khusus**

![Karakter khusus](screenshots/18-artikel-karakter-khusus.png)

**Class Produk**

![Class Produk](screenshots/19-class-produk.png)

**Daftar kategori**

![Daftar kategori](screenshots/20-kategori-index.png)

**Tambah dan ubah kategori**

![Tambah dan ubah kategori](screenshots/21-kategori-tambah-ubah.png)

**Menu kategori pada sidebar**

![Sidebar kategori](screenshots/22-sidebar-kategori.png)

**Halaman 404**

![Halaman 404](screenshots/23-halaman-404.png)

### 10.2. Praktikum 11 — Autentikasi dan hak akses

**Struktur Praktikum 11**

![Struktur Praktikum 11](screenshots/24-struktur-praktikum11.png)

**Registrasi**

![Form registrasi](screenshots/25-registrasi.png)

**Validasi registrasi**

![Validasi registrasi](screenshots/26-registrasi-validasi.png)

**Password tersimpan sebagai hash**

![Hash password](screenshots/27-hash-password.png)

**Login gagal**

![Login gagal](screenshots/28-login-gagal.png)

**Dashboard setelah login**

![Dashboard](screenshots/29-dashboard.png)

**Sidebar setelah login**

![Sidebar login](screenshots/30-sidebar-login.png)

**Halaman profil**

![Profil](screenshots/31-profil.png)

**Logout**

![Logout](screenshots/32-logout.png)

**Akses dashboard tanpa login**

![Akses tanpa login](screenshots/33-akses-tanpa-login.png)

**Admin mengakses halaman kelola pengguna**

![Admin kelola](screenshots/34-admin-kelola.png)

**User biasa ditolak dengan status 403**

![Role 403](screenshots/35-role-403.png)

### 10.3. Praktikum 12 dan 13 — REST API, Fetch, dan pengujian

**Endpoint JSON**

![JSON endpoint](screenshots/36-json-endpoint.png)

**Struktur Praktikum 12**

![Struktur Praktikum 12](screenshots/37-struktur-praktikum12.png)

**Halaman demo Fetch API**

![Halaman api-demo](screenshots/38-api-demo.png)

**Request GET melalui Network tab**

![Network GET](screenshots/39-network-get.png)

**POST berhasil tanpa reload dengan status 201**

![POST berhasil](screenshots/40-post-berhasil.png)

**Data tersimpan di database**

![Data database](screenshots/41-data-database.png)

**Validasi input dengan status 400**

![Validasi 400](screenshots/42-validasi-400.png)

**Request tanpa login dengan status 401**

![Tanpa login 401](screenshots/43-tanpa-login-401.png)

**HTTP method tidak didukung dengan status 405**

![Method 405](screenshots/44-method-405.png)

**Pengujian PUT/PATCH dan DELETE**

![PUT dan DELETE](screenshots/45-put-delete.png)

**Karakter HTML ditampilkan sebagai teks**

![Karakter HTML](screenshots/46-karakter-html.png)

**Error state ketika database atau jaringan gagal**

![Error state](screenshots/47-error-state.png)

## 11. Catatan

- Gunakan `database_lengkap.sql` untuk instalasi baru dengan struktur akhir Praktikum 10 dan 11.
- Cadangkan database sebelum menjalankan file SQL yang mengubah struktur atau menghapus data.
- Sesuaikan `config.php` dengan kredensial database lokal.
- Pastikan Apache `mod_rewrite` dan konfigurasi `.htaccess` aktif.
- Jangan mengunggah password, token, atau kredensial pribadi ke repository.
- Periksa kembali lokasi file screenshot agar seluruh gambar pada dokumentasi dapat dimuat.

---

## Author

**M.Ridwan Al Mahri**  
NIM 312510157 · Kelas I251B

Praktikum Pemrograman Web — Praktikum 10, 11, 12, dan 13.
