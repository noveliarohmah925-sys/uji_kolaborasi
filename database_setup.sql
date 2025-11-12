-- Membuat database untuk aplikasi Data Barang
CREATE DATABASE IF NOT EXISTS databarang_db;

-- Menggunakan database
USE databarang_db;

-- Membuat tabel databarang
CREATE TABLE IF NOT EXISTS databarang (
    id_barang INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(50) NOT NULL,
    nama_barang VARCHAR(100) NOT NULL
);

-- Membuat tabel users untuk autentikasi
CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
