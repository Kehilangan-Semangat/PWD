CREATE DATABASE IF NOT EXISTS db_perpustakaan
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE db_perpustakaan;

CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    penulis VARCHAR(150) NOT NULL,
    edisi VARCHAR(50) NOT NULL,
    stok INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO buku (id, judul, penulis, edisi, stok) VALUES
(1, 'UI/UX Ala Prabowo', 'Prabowo', 'Edisi Terbatas', 12),
