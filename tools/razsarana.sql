CREATE DATABASE IF NOT EXISTS razsarana;
USE razsarana;

DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS alat;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS peminjam;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin', 'petugas') NOT NULL DEFAULT 'petugas',
    foto VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE peminjam (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_peminjam VARCHAR(30) NOT NULL UNIQUE,
    nama_peminjam VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    kelas VARCHAR(100) DEFAULT NULL,
    identitas VARCHAR(50) DEFAULT NULL,
    no_hp VARCHAR(20) DEFAULT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE alat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_alat VARCHAR(30) NOT NULL UNIQUE,
    nama_alat VARCHAR(150) NOT NULL,
    id_kategori INT NOT NULL,
    kondisi ENUM('baik', 'rusak_ringan', 'rusak_berat') DEFAULT 'baik',
    status ENUM('tersedia', 'dipinjam', 'maintenance') DEFAULT 'tersedia',
    stok INT DEFAULT 1,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id) ON DELETE RESTRICT
);

CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_peminjaman VARCHAR(30) NOT NULL UNIQUE,
    id_peminjam INT NOT NULL,
    id_alat INT NOT NULL,
    jumlah INT DEFAULT 1,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NOT NULL,
    tanggal_dikembalikan DATE NULL,
    status ENUM('dipinjam', 'dikembalikan', 'terlambat') DEFAULT 'dipinjam',
    id_petugas INT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_peminjam) REFERENCES peminjam(id) ON DELETE RESTRICT,
    FOREIGN KEY (id_alat) REFERENCES alat(id) ON DELETE RESTRICT,
    FOREIGN KEY (id_petugas) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO users (username, password, nama_lengkap, role) VALUES
('admin', '$2y$10$QhR.BV.tji86XHNaXhsqRu4akp/tz.1ZPvq02LdMG6fPBYN7whPIy', 'Administrator', 'admin'),
('petugas', '$2y$10$QhR.BV.tji86XHNaXhsqRu4akp/tz.1ZPvq02LdMG6fPBYN7whPIy', 'Petugas Sarana', 'petugas');

INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Elektronik', 'Peralatan elektronik'),
('Olahraga', 'Alat olahraga'),
('Lab', 'Peralatan laboratorium');
