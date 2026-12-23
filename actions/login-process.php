<?php
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('Permintaan tidak valid. Silakan coba lagi.', 'error');
    redirect('login.php');
}

$identifier = trim($_POST['identifier'] ?? ($_POST['email'] ?? ''));
$password   = $_POST['password'] ?? '';

if ($identifier === '' || $password === '') {
    $_SESSION['old'] = ['identifier' => $identifier];
    set_flash('Silakan masukkan Email atau NIM dan password Anda.', 'error');
    redirect('login.php');
}

// Cari pengguna berdasarkan Email, NIM, atau Username (KF-03)
$cari = db()->prepare(
    'SELECT id, nama, username, nim, email, role, password, aktif, status_verifikasi 
     FROM users 
     WHERE email = ? OR nim = ? OR username = ? 
     LIMIT 1'
);
$cari->execute([strtolower($identifier), strtoupper($identifier), $identifier]);
$user = $cari->fetch();

// Pesan dibuat umum jika password atau akun tidak ditemukan
if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['old'] = ['identifier' => $identifier];
    set_flash('Email/NIM atau password salah.', 'error');
    redirect('login.php');
}

// Cek apakah pendaftaran masih menunggu persetujuan Admin (KF-03)
$status_verif = $user['status_verifikasi'] ?? 'disetujui';
if ($status_verif === 'menunggu') {
    $_SESSION['old'] = ['identifier' => $identifier];
    set_flash('Akun Anda masih menunggu verifikasi dan persetujuan oleh Admin.', 'error');
    redirect('login.php');
}

// Cek apakah pendaftaran ditolak oleh Admin
if ($status_verif === 'ditolak') {
    $_SESSION['old'] = ['identifier' => $identifier];
    set_flash('Pendaftaran akun Anda ditolak oleh Admin. Silakan hubungi pengelola jurusan.', 'error');
    redirect('login.php');
}

// Cek apakah akun dinonaktifkan
if (!$user['aktif']) {
    set_flash('Akun ini telah dinonaktifkan. Hubungi admin untuk informasi lebih lanjut.', 'error');
    redirect('login.php');
}

session_regenerate_id(true);   // ganti ID sesi setelah login (anti session fixation)
$_SESSION['user_id']  = (int) $user['id'];
$_SESSION['nama']     = $user['nama'];
$_SESSION['username'] = $user['username'];
$_SESSION['role']     = $user['role'];
$_SESSION['foto']     = $user['foto'] ?? null;

set_flash('Selamat datang kembali, ' . $user['nama'] . '.');
redirect('dashboard.php');
