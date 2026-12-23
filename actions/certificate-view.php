<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    http_response_code(404);
    exit('Sertifikat tidak ditemukan.');
}

$q = db()->prepare('SELECT id, user_id, judul, sertifikat FROM achievements WHERE id = ?');
$q->execute([$id]);
$ach = $q->fetch();

if (!$ach || empty($ach['sertifikat'])) {
    http_response_code(404);
    exit('File sertifikat tidak ditemukan.');
}

// KF-10: File sertifikat bersifat privat, hanya dapat dilihat oleh Admin atau pemilik sertifikat sendiri
$adalah_pemilik = (int) $ach['user_id'] === (int) $_SESSION['user_id'];
if (!$adalah_pemilik && !is_admin()) {
    http_response_code(403);
    exit('Akses ditolak. Berkas sertifikat bersifat privat dan hanya dapat diperiksa oleh pemilik atau Administrator.');
}

$filePath = FOLDER_SERTIFIKAT . basename($ach['sertifikat']);
if (!is_file($filePath)) {
    http_response_code(404);
    exit('File fisik sertifikat tidak ada di server.');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($filePath);

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($filePath));
header('Content-Disposition: inline; filename="' . basename($ach['sertifikat']) . '"');
header('Cache-Control: private, max-age=3600');
readfile($filePath);
exit;
