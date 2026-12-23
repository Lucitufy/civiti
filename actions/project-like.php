<?php
require_once __DIR__ . '/../includes/auth.php';

// KF-08: Pengguna harus login untuk memberi like
if (!is_login()) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'pesan' => 'Silakan masuk terlebih dahulu untuk menyukai karya ini.']);
        exit;
    }
    set_flash('Silakan masuk terlebih dahulu untuk menyukai karya.', 'error');
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('Permintaan tidak valid.', 'error');
    redirect('explore.php');
}

$project_id = (int) ($_POST['project_id'] ?? 0);
$user_id    = (int) $_SESSION['user_id'];

// Pastikan proyek ada
$q = db()->prepare('SELECT id FROM projects WHERE id = ?');
$q->execute([$project_id]);
if (!$q->fetch()) {
    set_flash('Proyek tidak ditemukan.', 'error');
    redirect('explore.php');
}

// Cek apakah sudah pernah like (Toggle Like)
$cek = db()->prepare('SELECT id FROM project_likes WHERE project_id = ? AND user_id = ?');
$cek->execute([$project_id, $user_id]);
$liked = $cek->fetch();

if ($liked) {
    $del = db()->prepare('DELETE FROM project_likes WHERE id = ?');
    $del->execute([$liked['id']]);
    $status_like = false;
} else {
    $ins = db()->prepare('INSERT INTO project_likes (project_id, user_id) VALUES (?, ?)');
    $ins->execute([$project_id, $user_id]);
    $status_like = true;
}

$jml_like = hitung_like_proyek($project_id);

// Jika request dari JavaScript (AJAX)
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'liked'   => $status_like,
        'count'   => $jml_like,
    ]);
    exit;
}

$kembali = $_SERVER['HTTP_REFERER'] ?? ('project-detail.php?id=' . $project_id);
header('Location: ' . $kembali);
exit;
