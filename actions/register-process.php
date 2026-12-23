<?php
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('Permintaan tidak valid. Silakan coba lagi.', 'error');
    redirect('register.php');
}

$nama      = trim($_POST['nama'] ?? '');
$nim       = strtoupper(trim($_POST['nim'] ?? ''));
$prodi     = trim($_POST['prodi'] ?? '');
$username  = trim($_POST['username'] ?? '');
$email     = strtolower(trim($_POST['email'] ?? ''));
$password  = $_POST['password'] ?? '';
$password2 = $_POST['password2'] ?? '';

// Simpan isian (kecuali password) agar form tidak kosong saat ada error.
$_SESSION['old'] = [
    'nama'     => $nama,
    'nim'      => $nim,
    'prodi'    => $prodi,
    'username' => $username,
    'email'    => $email,
];

// Validasi berurutan: error pertama yang ditemukan langsung ditampilkan.
$error = null;
if ($nama === '' || mb_strlen($nama) > 100) {
    $error = 'Nama lengkap wajib diisi (maksimal 100 karakter).';
} elseif ($nim === '' || !preg_match('/^[A-Za-z0-9]{5,20}$/', $nim)) {
    $error = 'NIM harus berupa 5-20 karakter alfanumerik tanpa spasi.';
} elseif ($prodi === '' || !in_array($prodi, daftar_prodi(), true)) {
    $error = 'Pilih salah satu Program Studi Jurusan TI yang tersedia.';
} elseif (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
    $error = 'Username 3-30 karakter, hanya huruf, angka, dan garis bawah.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Format email tidak valid.';
} elseif (strlen($password) < 8) {
    $error = 'Password minimal 8 karakter.';
} elseif ($password !== $password2) {
    $error = 'Konfirmasi password tidak sama.';
}

// Cek apakah email, username, atau NIM sudah pernah terdaftar
if (!$error) {
    $cek = db()->prepare('SELECT email, username, nim FROM users WHERE email = ? OR username = ? OR nim = ? LIMIT 1');
    $cek->execute([$email, $username, $nim]);
    $ada = $cek->fetch();
    if ($ada) {
        if (!empty($ada['nim']) && strtoupper($ada['nim']) === $nim) {
            $error = 'NIM ' . $nim . ' sudah pernah didaftarkan.';
        } elseif (strtolower($ada['email']) === $email) {
            $error = 'Email sudah terdaftar.';
        } else {
            $error = 'Username sudah dipakai.';
        }
    }
}

if ($error) {
    set_flash($error, 'error');
    redirect('register.php');
}

// Simpan dengan status menunggu verifikasi dari Admin (KF-01)
$simpan = db()->prepare(
    'INSERT INTO users (nama, nim, prodi, username, email, password, aktif, status_verifikasi) 
     VALUES (?, ?, ?, ?, ?, ?, 0, "menunggu")'
);
$simpan->execute([
    $nama,
    $nim,
    $prodi,
    $username,
    $email,
    password_hash($password, PASSWORD_DEFAULT),
]);

unset($_SESSION['old']);
set_flash('Pendaftaran berhasil! Akun Anda sedang menunggu verifikasi oleh Admin sebelum dapat digunakan.', 'sukses');
redirect('login.php');
