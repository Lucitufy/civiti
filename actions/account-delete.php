<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('Permintaan tidak valid. Silakan coba lagi.', 'error');
    redirect('edit-profile.php');
}

$password = $_POST['password'] ?? '';
$user_id  = (int) $_SESSION['user_id'];

// Ambil data user saat ini untuk verifikasi password
$q = db()->prepare('SELECT id, password FROM users WHERE id = ?');
$q->execute([$user_id]);
$user = $q->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    set_flash('Password yang Anda masukkan salah. Akun gagal dihapus.', 'error');
    redirect('edit-profile.php');
}

// 1. Bersihkan semua file gambar proyek milik pengguna ini dari folder uploads
$q = db()->prepare('SELECT gambar FROM projects WHERE user_id = ? AND gambar IS NOT NULL');
$q->execute([$user_id]);
$gambar_list = $q->fetchAll(PDO::FETCH_COLUMN);

foreach ($gambar_list as $gambar) {
    hapus_gambar_proyek($gambar);
}

// 2. Hapus pengguna dari database (Foreign Key ON DELETE CASCADE akan otomatis menghapus proyek & prestasi)
$del = db()->prepare('DELETE FROM users WHERE id = ?');
$del->execute([$user_id]);

// 3. Bersihkan sesi pengguna yang sedang login
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// Mulai sesi baru untuk menampilkan pesan konfirmasi berhasil
session_start();
set_flash('Akun Anda beserta seluruh portofolio dan data prestasi telah berhasil dihapus secara permanen.', 'sukses');
redirect('index.php');
