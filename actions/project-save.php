<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_POST['id'] ?? 0);
$kembali = $id > 0 ? 'project-form.php?id=' . $id : 'project-form.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('Permintaan tidak valid. Silakan coba lagi.', 'error');
    redirect('my-projects.php');
}

// Jika mengubah: pastikan proyek ada DAN milik pengguna yang login.
$lama = null;
if ($id > 0) {
    $q = db()->prepare('SELECT id, gambar FROM projects WHERE id = ? AND user_id = ?');
    $q->execute([$id, $_SESSION['user_id']]);
    $lama = $q->fetch();
    if (!$lama) {
        set_flash('Proyek tidak ditemukan.', 'error');
        redirect('my-projects.php');
    }
}

$judul     = trim($_POST['judul'] ?? '');
$kategori  = trim($_POST['kategori'] ?? '');
$tahun     = trim($_POST['tahun'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');
$tautan    = trim($_POST['tautan'] ?? '');

$_SESSION['old'] = compact('judul', 'kategori', 'tahun', 'deskripsi', 'tautan');

$error = null;
if ($judul === '' || mb_strlen($judul) > 150) {
    $error = 'Judul wajib diisi (maksimal 150 karakter).';
} elseif (!in_array($kategori, daftar_kategori(), true)) {
    $error = 'Pilih kategori yang tersedia.';
} elseif (!ctype_digit($tahun) || (int) $tahun < 2015 || (int) $tahun > (int) date('Y')) {
    $error = 'Tahun harus antara 2015 dan ' . date('Y') . '.';
} elseif ($deskripsi === '' || mb_strlen($deskripsi) > 1500) {
    $error = 'Deskripsi wajib diisi (maksimal 1500 karakter).';
} elseif ($tautan !== '' && (!preg_match('~^https?://~i', $tautan) || !filter_var($tautan, FILTER_VALIDATE_URL) || mb_strlen($tautan) > 255)) {
    $error = 'Tautan harus diawali http:// atau https:// dan berformat benar.';
}

// Upload gambar hanya diproses jika data teks sudah valid.
$gambar_baru = null;
if (!$error) {
    [$gambar_baru, $error] = simpan_gambar_proyek($_FILES['gambar'] ?? []);
}

if ($error) {
    set_flash($error, 'error');
    redirect($kembali);
}

if ($lama) {
    $gambar = $gambar_baru ?? $lama['gambar'];
    $q = db()->prepare('UPDATE projects SET judul = ?, kategori = ?, tahun = ?, deskripsi = ?, tautan = ?, gambar = ? WHERE id = ? AND user_id = ?');
    $q->execute([$judul, $kategori, (int) $tahun, $deskripsi, $tautan ?: null, $gambar, $id, $_SESSION['user_id']]);
    if ($gambar_baru) { hapus_gambar_proyek($lama['gambar']); }   // buang gambar lama
    $pesan = 'Proyek berhasil diperbarui.';
} else {
    $q = db()->prepare('INSERT INTO projects (user_id, judul, kategori, deskripsi, tautan, gambar, tahun) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $q->execute([$_SESSION['user_id'], $judul, $kategori, $deskripsi, $tautan ?: null, $gambar_baru, (int) $tahun]);
    $pesan = 'Proyek berhasil ditambahkan.';
}

unset($_SESSION['old']);
set_flash($pesan);
redirect('my-projects.php');