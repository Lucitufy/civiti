<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('Permintaan tidak valid. Silakan coba lagi.', 'error');
    redirect('achievements.php');
}

$id = (int) ($_POST['id'] ?? 0);

$q = db()->prepare('SELECT id, sertifikat FROM achievements WHERE id = ? AND user_id = ?');
$q->execute([$id, $_SESSION['user_id']]);
$ach = $q->fetch();

if (!$ach) {
    set_flash('Prestasi tidak ditemukan.', 'error');
    redirect('achievements.php');
}

$q = db()->prepare('DELETE FROM achievements WHERE id = ? AND user_id = ?');
$q->execute([$id, $_SESSION['user_id']]);

if (!empty($ach['sertifikat'])) {
    hapus_sertifikat($ach['sertifikat']);
}

set_flash('Prestasi berhasil dihapus.');
redirect('achievements.php');
