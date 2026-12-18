CREATE DATABASE IF NOT EXISTS perpustakaan_p10
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE perpustakaan_p10;

CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    penulis VARCHAR(150) NOT NULL,
    edisi VARCHAR(50) NOT NULL,
    stok INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user (
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    level TINYINT NOT NULL DEFAULT 1,
    PRIMARY KEY (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO buku (id, judul, penulis, edisi, stok) VALUES
(1, 'UI/UX Ala Prabowo', 'Prabowo', 'Edisi Terbatas', 12),
(2, 'Pemrograman Web OOP dengan PHP', 'Budi Santoso', 'Edisi 2', 8),
(3, 'Keamanan Aplikasi Web Modern', 'Siti Rahmawati', 'Edisi 1', 5);
