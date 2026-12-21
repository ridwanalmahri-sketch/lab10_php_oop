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
<img width="1919" height="993" alt="image" src="https://github.com/user-attachments/assets/a8baa54e-c102-4310-9665-6017ee15d3d2" />

Halaman demo Fetch API:

```text
http://localhost/lab10_php_oop/artikel/api-demo
```
<img width="1906" height="987" alt="image" src="https://github.com/user-attachments/assets/10771de7-a93d-409f-9dc0-d3c31756aeb6" />

Endpoint REST API:

```text
http://localhost/lab10_php_oop/api/artikel.php
```
<img width="1919" height="534" alt="image" src="https://github.com/user-attachments/assets/8ef4841d-0592-4064-bb1f-e948acedb7bd" />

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
<img width="1917" height="561" alt="image" src="https://github.com/user-attachments/assets/e8ebaf23-c4ac-4afa-ae16-f3b9d7caf648" />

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

Pengujian dilakukan untuk memastikan setiap fitur aplikasi berjalan sesuai fungsinya. Pengujian mencakup implementasi OOP, pengelolaan database, CRUD, autentikasi, hak akses, REST API, dan pemrosesan data secara asynchronous.

**Base URL aplikasi:**

```text
http://localhost/lab10_php_oop
```
<img width="1919" height="634" alt="image" src="https://github.com/user-attachments/assets/6e6395bf-36fe-4a6f-9a9f-e039f0a04b40" />

### 10.1. Praktikum 10 — OOP, Form, Database, dan CRUD

| No. | Pengujian | URL / Lokasi | Hasil yang Diharapkan |
|---|---|---|---|
| 1 | Class Mobil | `/mobil.php` | Object Mobil menampilkan atribut dan perilaku sesuai class. |
| 2 | Class Mahasiswa | `/latihan1_mahasiswa.php` | Tiga object memiliki data independen. |
| 3 | Class Form | `class/Form.php` | Class dapat menghasilkan elemen form dinamis. |
| 4 | Penggunaan Form | `/form_input.php` | Seluruh jenis input ditampilkan dengan benar. |
| 5 | Pengiriman Form (POST) | `/form_input.php` | Data form diterima dan ditampilkan sesuai input. |
| 6 | Koneksi Database | `/test_koneksi.php` | Koneksi database berhasil. |
| 7 | Insert User | `/form_user.php` | Data pengguna berhasil disimpan menggunakan prepared statement. |
| 8 | Verifikasi Database | `http://localhost/phpmyadmin` | Data pengguna muncul pada tabel `users`. |
| 9 | Struktur dan Template | VS Code | Direktori class, module, dan template tersusun sesuai rancangan. |
| 10 | Routing dan URL Rewrite | `/artikel/index` | Halaman dapat diakses tanpa menuliskan `index.php`. |
| 11 | Daftar Artikel (Read) | `/artikel/index` | Data artikel ditampilkan dari database. |
| 12 | Tambah Artikel (Create) | `/artikel/tambah` | Artikel baru berhasil disimpan. |
| 13 | Validasi Artikel | `/artikel/tambah` | Input tidak valid ditolak dan pesan kesalahan ditampilkan. |
| 14 | Ubah Artikel (Update) | `/artikel/ubah?id=N` | Data artikel berhasil diperbarui. |
| 15 | Hapus Artikel (Delete) | `/artikel/index` | Artikel berhasil dihapus melalui aksi pada halaman daftar. |
| 16 | Karakter Khusus | `/artikel/tambah` | Input dengan tanda kutip dan karakter khusus diproses dengan aman. |
| 17 | Class Produk | `/produk.php` | Object produk menampilkan atribut sesuai class. |
| 18 | Daftar Kategori | `/kategori/index` | Data kategori ditampilkan. |
| 19 | Tambah Kategori | `/kategori/tambah` | Kategori baru berhasil disimpan. |
| 20 | Ubah Kategori | `/kategori/ubah?id=N` | Data kategori berhasil diperbarui. |
| 21 | Halaman 404 | `/admin/rahasia` | Route yang tidak terdaftar menampilkan halaman 404. |

### 10.2. Praktikum 11 — Autentikasi dan Hak Akses

| No. | Pengujian | URL / Lokasi | Hasil yang Diharapkan |
|---|---|---|---|
| 1 | Registrasi | `/auth/register` | Pengguna baru berhasil didaftarkan. |
| 2 | Validasi Registrasi | `/auth/register` | Password kurang dari 8 karakter dan email duplikat ditolak. |
| 3 | Password Hash | `http://localhost/phpmyadmin` | Password tersimpan dalam bentuk hash pada tabel `users`. |
| 4 | Login Gagal | `/auth/login` | Sistem menampilkan pesan kesalahan ketika kredensial tidak sesuai. |
| 5 | Login Berhasil | `/auth/login` | Pengguna berhasil masuk ke aplikasi. |
| 6 | Dashboard | `/dashboard/index` | Dashboard hanya dapat diakses setelah login. |
| 7 | Sidebar Setelah Login | `/dashboard/index` | Menu sesuai hak akses pengguna ditampilkan. |
| 8 | Halaman Profil | `/profil/index` | Informasi profil pengguna ditampilkan. |
| 9 | Logout | `/auth/logout` | Session pengguna diakhiri. |
| 10 | Akses Tanpa Login | `/dashboard/index` | Pengguna yang belum login diarahkan ke halaman login. |
| 11 | Akses Admin | `/admin/kelola` | Admin dapat membuka halaman pengelolaan pengguna. |
| 12 | Pembatasan Role | `/admin/kelola` | Pengguna biasa ditolak dengan respons 403. |

### 10.3. Praktikum 12 — REST API dan Fetch API

**Endpoint utama:**

```text
http://localhost/lab10_php_oop/api/artikel.php
```
<img width="1919" height="508" alt="image" src="https://github.com/user-attachments/assets/aaa37941-423f-4571-99ff-1f9fc65382dd" />

| No. | Pengujian | Method | URL | Hasil yang Diharapkan |
|---|---|---|---|---|
| 1 | Mengambil daftar artikel | GET | `/api/artikel.php` | Menghasilkan daftar artikel dalam JSON. |
| 2 | Mengambil detail artikel | GET | `/api/artikel.php?id=N` | Menghasilkan detail artikel berdasarkan ID. |
| 3 | Demo Fetch API | GET | `/artikel/api-demo` | Daftar artikel ditampilkan melalui Fetch API. |
| 4 | Tambah artikel | POST | `/api/artikel.php` | Artikel berhasil dibuat dengan status 201. |
| 5 | Validasi input | POST | `/api/artikel.php` | Input tidak valid menghasilkan status 400. |
| 6 | Pengujian tanpa login | POST | `/api/artikel.php` | Request ditolak dengan status 401 dalam format JSON. |
| 7 | Pengujian tanpa CSRF valid | POST | `/api/artikel.php` | Request ditolak dengan status 403. |
| 8 | Method tidak didukung | Method tidak valid | `/api/artikel.php` | Menghasilkan status 405. |
| 9 | Update artikel | PUT | `/api/artikel.php?id=N` | Judul dan isi artikel berhasil diperbarui. |
| 10 | Update sebagian data | PATCH | `/api/artikel.php?id=N` | Sebagian data artikel berhasil diperbarui. |
| 11 | Hapus artikel | DELETE | `/api/artikel.php?id=N` | Artikel berhasil dihapus. |
| 12 | Pengujian karakter HTML | GET / Fetch | `/artikel/api-demo` | Karakter HTML ditampilkan sebagai teks, bukan dieksekusi. |

Pengujian POST, PUT, PATCH, dan DELETE dilakukan melalui halaman demo Fetch API atau request API dengan header dan body yang sesuai. Operasi tulis membutuhkan session login dan token CSRF yang valid.

Pemeriksaan request dilakukan melalui **Browser Developer Tools → Network**, untuk melihat URL, HTTP method, status code, request payload, dan response JSON.

### 10.4. Praktikum 13 — Testing dan Pengembangan Lanjutan

| No. | Pengujian | URL / Lokasi | Hasil yang Diharapkan |
|---|---|---|---|
| 1 | Pagination Artikel | `/artikel/index` | Data artikel ditampilkan dalam beberapa halaman. |
| 2 | Pencarian AJAX | `/artikel/index` | Hasil pencarian diperbarui tanpa reload halaman. |
| 3 | Endpoint Daftar Artikel | `/api/artikel-list.php` | Menghasilkan data daftar artikel untuk pagination dan pencarian. |
| 4 | Pemeriksaan Network | Browser Developer Tools → Network | Request AJAX dan respons server dapat diperiksa. |
| 5 | Error Database | `/artikel/index` | Aplikasi menangani kegagalan koneksi database. |
| 6 | Error Jaringan | `/artikel/index` | Aplikasi menampilkan kondisi error ketika request gagal. |

### 10.5. Kesimpulan Pengujian

Berdasarkan rangkaian pengujian, project mencakup implementasi PHP OOP, struktur aplikasi modular, pengelolaan data menggunakan CRUD, autentikasi dan otorisasi berbasis role, serta komunikasi REST API menggunakan Fetch API.

Pengujian juga mencakup validasi input, prepared statement, perlindungan CSRF, respons HTTP, pagination, pencarian AJAX, dan penanganan kondisi error.

Seluruh dokumentasi hasil pengujian dilengkapi dengan screenshot sebagai bukti implementasi fitur.

**Catatan:** URL di atas menggunakan lingkungan lokal XAMPP dengan nama folder `lab10_php_oop`. Untuk pengujian yang memerlukan data, login, atau request HTTP tertentu, lakukan melalui halaman dan method yang sesuai. Ganti `N` dengan ID artikel atau kategori yang tersedia.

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
