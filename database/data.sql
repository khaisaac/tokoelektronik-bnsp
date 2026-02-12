-- =============================================
-- DATA.SQL - Database Toko Elektronik
-- =============================================
-- File ini berisi struktur tabel dan data awal
-- untuk aplikasi admin toko elektronik.
-- =============================================

-- Buat database (jika menggunakan MySQL)
-- CREATE DATABASE IF NOT EXISTS toko_elektronik;
-- USE toko_elektronik;

-- =============================================
-- TABEL: users (untuk login admin)
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABEL: products (data produk elektronik)
-- =============================================
CREATE TABLE IF NOT EXISTS products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    thumbnail VARCHAR(255) NULL COMMENT 'Path gambar produk',
    produk VARCHAR(255) NOT NULL COMMENT 'Nama produk',
    kategori VARCHAR(255) NOT NULL COMMENT 'Kategori produk',
    harga DECIMAL(15,2) NOT NULL DEFAULT 0 COMMENT 'Harga produk dalam Rupiah',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABEL: cache (untuk Laravel cache)
-- =============================================
CREATE TABLE IF NOT EXISTS cache (
    `key` VARCHAR(255) NOT NULL PRIMARY KEY,
    value MEDIUMTEXT NOT NULL,
    expiration INT NOT NULL
);

CREATE TABLE IF NOT EXISTS cache_locks (
    `key` VARCHAR(255) NOT NULL PRIMARY KEY,
    owner VARCHAR(255) NOT NULL,
    expiration INT NOT NULL
);

-- =============================================
-- TABEL: sessions (untuk Laravel session)
-- =============================================
CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(255) NOT NULL PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    payload LONGTEXT NOT NULL,
    last_activity INT NOT NULL,
    INDEX sessions_user_id_index (user_id),
    INDEX sessions_last_activity_index (last_activity)
);

-- =============================================
-- INSERT DATA ADMIN
-- =============================================
-- Password: password (bcrypt hash)
INSERT INTO users (name, email, password, created_at, updated_at) VALUES
('Admin', 'admin@admin.com', '$2y$12$LKeJQQ0kTb1TGBHECUsVruulHoXpfE/hE6WPxnIxLhqhP6x4gPjKe', NOW(), NOW());

-- =============================================
-- INSERT DATA PRODUK
-- =============================================
INSERT INTO products (thumbnail, produk, kategori, harga, created_at, updated_at) VALUES
(NULL, 'Iphone 13 Pro', 'Iphone', 12000000.00, NOW(), NOW()),
(NULL, 'Samsung Z Flip', 'Android', 20000000.00, NOW(), NOW()),
(NULL, 'Xiaomi Redmi Note 11 Pro', 'Android', 3200000.00, NOW(), NOW());

-- =============================================
-- SELESAI
-- =============================================
-- Untuk menjalankan file ini di MySQL:
-- mysql -u root -p < data.sql
--
-- Atau import melalui phpMyAdmin.
-- =============================================
