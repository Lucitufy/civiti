<?php
// Konfigurasi utama. Dipanggil di setiap halaman paling atas.
define('BASE_URL', '/civiti');          // ubah jika nama folder berbeda
define('DB_HOST', 'localhost');
define('DB_NAME', 'civiti');
define('DB_USER', 'root');              // default XAMPP
define('DB_PASS', '');                  // default XAMPP kosong

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi PDO (dibuat sekali, dipakai ulang): panggil db() di mana saja.
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER, DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
            );

            // Auto-migrasi kolom & tabel baru jika pengguna menjalankan database yang sudah ada
            static $migrated = false;
            if (!$migrated) {
                try {
                    // 1. Kolom baru di tabel users
                    $colsNim = $pdo->query("SHOW COLUMNS FROM users LIKE 'nim'")->fetch();
                    if (!$colsNim) {
                        $pdo->exec("ALTER TABLE users ADD COLUMN nim VARCHAR(20) DEFAULT NULL UNIQUE AFTER nama");
                    }
                    $colsFoto = $pdo->query("SHOW COLUMNS FROM users LIKE 'foto'")->fetch();
                    if (!$colsFoto) {
                        $pdo->exec("ALTER TABLE users ADD COLUMN foto VARCHAR(255) DEFAULT NULL AFTER bio");
                    }
                    $colsVerif = $pdo->query("SHOW COLUMNS FROM users LIKE 'status_verifikasi'")->fetch();
                    if (!$colsVerif) {
                        $pdo->exec("ALTER TABLE users ADD COLUMN status_verifikasi ENUM('menunggu','disetujui','ditolak') NOT NULL DEFAULT 'disetujui' AFTER aktif");
                    }

                    // 2. Kolom baru di tabel achievements (KF-10, KF-11, KF-12)
                    $colsCert = $pdo->query("SHOW COLUMNS FROM achievements LIKE 'sertifikat'")->fetch();
                    if (!$colsCert) {
                        $pdo->exec("ALTER TABLE achievements ADD COLUMN sertifikat VARCHAR(255) DEFAULT NULL AFTER tahun");
                    }
                    $colsAchVerif = $pdo->query("SHOW COLUMNS FROM achievements LIKE 'status_verifikasi'")->fetch();
                    if (!$colsAchVerif) {
                        $pdo->exec("ALTER TABLE achievements ADD COLUMN status_verifikasi ENUM('menunggu','terverifikasi','ditolak') NOT NULL DEFAULT 'terverifikasi' AFTER sertifikat");
                    }

                    // 3. Tabel baru project_likes (KF-08)
                    $pdo->exec("
                        CREATE TABLE IF NOT EXISTS project_likes (
                            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                            project_id INT UNSIGNED NOT NULL,
                            user_id INT UNSIGNED NOT NULL,
                            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                            UNIQUE KEY uq_like (project_id, user_id),
                            FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
                            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
                        ) ENGINE=InnoDB;
                    ");
                } catch (Throwable $ignore) {
                    // Abaikan jika tabel belum dibuat atau migration diabaikan
                }
                $migrated = true;
            }
        } catch (PDOException $ex) {
            exit('Koneksi database gagal. Pastikan MySQL menyala dan civiti.sql sudah diimport.');
        }
    }
    return $pdo;
}
