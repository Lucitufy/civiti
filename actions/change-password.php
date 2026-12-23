<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('Permintaan tidak valid. Silakan coba lagi.', 'error');
    redirect('edit-profile.php');
}

$password_lama       = $_POST['password_lama'] ?? '';
$password_baru       = $_POST['password_baru'] ?? '';
$password_konfirmasi = $_POST['password_konfirmasi'] ?? '';

$user_id = (int) $_SESSION['user_id'];

$q = db()->prepare('SELECT id, password FROM users WHERE id = ?');
$q->execute([$user_id]);
$user = $q->fetch();

if (!$user || !password_verify($password_lama, $user['password'])) {
    set_flash('Password saat ini tidak sesuai.', 'error');
    redirect('edit-profile.php');
}

if (mb_strlen($password_baru) < 8) {
    set_flash('Password baru minimal harus 8 karakter.', 'error');
    redirect('edit-profile.php');
}

if ($password_baru !== $password_konfirmasi) {
    set_flash('Konfirmasi password baru tidak cocok.', 'error');
    redirect('edit-profile.php');
}

if (password_verify($password_baru, $user['password'])) {
    set_flash('Password baru tidak boleh sama dengan password saat ini.', 'error');
    redirect('edit-profile.php');
}

$hash_baru = password_hash($password_baru, PASSWORD_DEFAULT);
$u = db()->prepare('UPDATE users SET password = ? WHERE id = ?');
$u->execute([$hash_baru, $user_id]);

set_flash('Password akun Anda berhasil diperbarui.', 'sukses');
redirect('edit-profile.php');
