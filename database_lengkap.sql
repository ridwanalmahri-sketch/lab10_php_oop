CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4;
USE latihan_oop;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, role VARCHAR(20) NOT NULL DEFAULT 'user');
CREATE TABLE kategori(id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL UNIQUE);
CREATE TABLE artikel(id INT AUTO_INCREMENT PRIMARY KEY, judul VARCHAR(200) NOT NULL, kategori_id INT NULL, status VARCHAR(20) NOT NULL DEFAULT 'draft', tag VARCHAR(255) NOT NULL DEFAULT '', isi TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(kategori_id) REFERENCES kategori(id) ON DELETE SET NULL);
-- Akun uji, password: Uji12345!
INSERT INTO users(nama,email,password_hash,role) VALUES ('Admin Uji','admin@test.local','$2y$10$MDw9dcRxX1tJKtD32YiqkO5OCdVlIJRVFXYGlneCNhZDqYnE5kJT.','admin'),('User Uji','user@test.local','$2y$10$MDw9dcRxX1tJKtD32YiqkO5OCdVlIJRVFXYGlneCNhZDqYnE5kJT.','user');
INSERT INTO kategori(nama) VALUES ('Pemrograman'),('Database');
INSERT INTO artikel(judul,kategori_id,status,tag,isi) VALUES ('Mengenal OOP di PHP',1,'publish','PHP,OOP','Class dan object adalah dasar pemrograman berorientasi objek.'),('Dasar MySQL',2,'publish','MySQL','Perintah SELECT, INSERT, UPDATE, dan DELETE untuk mengelola data.'),('Fetch API',1,'draft','JavaScript','Mengambil data JSON tanpa memuat ulang halaman.');
