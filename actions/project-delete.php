<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

// Hapus hanya lewat POST + token CSRF, tidak pernah lewat tautan biasa.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('Permintaan tidak valid. Silakan coba lagi.', 'error');
    redirect('my-projects.php');
}

$id = (int) ($_POST['id'] ?? 0);

// Pastikan proyek ada DAN milik pengguna yang login.
$q = db()->prepare('SELECT gambar FROM projects WHERE id = ? AND user_id = ?');
$q->execute([$id, $_SESSION['user_id']]);
$proyek = $q->fetch();

if (!$proyek) {
    set_flash('Proyek tidak ditemukan.', 'error');
    redirect('my-projects.php');
}

$q = db()->prepare('DELETE FROM projects WHERE id = ? AND user_id = ?');
$q->execute([$id, $_SESSION['user_id']]);

hapus_gambar_proyek($proyek['gambar']);   // hapus juga file gambarnya dari folder uploads

set_flash('Proyek berhasil dihapus.');
redirect('my-projects.php');