-- CIVITI: import lewat phpMyAdmin (tab Import)
CREATE DATABASE IF NOT EXISTS civiti CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE civiti;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nim VARCHAR(20) DEFAULT NULL UNIQUE,
    username VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('mahasiswa','admin') NOT NULL DEFAULT 'mahasiswa',
    prodi ENUM(
        'Teknik Informatika Multimedia (D4)',
        'Teknologi Rekayasa Komputer (D4)',
        'Teknik Informatika (D3)',
        'Teknik Komputer (D3)'
    ) DEFAULT NULL,
    angkatan YEAR DEFAULT NULL,
    bio TEXT DEFAULT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    status_verifikasi ENUM('menunggu','disetujui','ditolak') NOT NULL DEFAULT 'menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS projects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    judul VARCHAR(150) NOT NULL,
    kategori VARCHAR(30) NOT NULL,
    deskripsi TEXT NOT NULL,
    tautan VARCHAR(255) DEFAULT NULL,
    gambar VARCHAR(255) DEFAULT NULL,
    tahun YEAR NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS achievements (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    judul VARCHAR(150) NOT NULL,
    penyelenggara VARCHAR(120) DEFAULT NULL,
    tingkat ENUM('kampus','regional','nasional','internasional') NOT NULL DEFAULT 'kampus',
    tahun YEAR NOT NULL,
    sertifikat VARCHAR(255) DEFAULT NULL,
    status_verifikasi ENUM('menunggu','terverifikasi','ditolak') NOT NULL DEFAULT 'menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS project_likes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_like (project_id, user_id),
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Panduan pembaruan tabel lama (jika database sudah ada):
-- ALTER TABLE users ADD COLUMN nim VARCHAR(20) DEFAULT NULL UNIQUE AFTER nama;
-- ALTER TABLE users ADD COLUMN status_verifikasi ENUM('menunggu','disetujui','ditolak') NOT NULL DEFAULT 'disetujui' AFTER aktif;
-- ALTER TABLE achievements ADD COLUMN sertifikat VARCHAR(255) DEFAULT NULL AFTER tahun;
-- ALTER TABLE achievements ADD COLUMN status_verifikasi ENUM('menunggu','terverifikasi','ditolak') NOT NULL DEFAULT 'terverifikasi' AFTER sertifikat;

-- Untuk membuat admin:
-- UPDATE users SET role='admin', status_verifikasi='disetujui', aktif=1 WHERE username='usernameanda';
