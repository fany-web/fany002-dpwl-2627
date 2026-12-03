CREATE DATABASE IF NOT EXISTS db_rental_mobil CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_rental_mobil;

CREATE TABLE IF NOT EXISTS penyewa (
    id_penyewa INT AUTO_INCREMENT PRIMARY KEY,
    nm_penyewa VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    telp VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL,
    foto_ktp VARCHAR(255) NOT NULL,
    foto_sim VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
