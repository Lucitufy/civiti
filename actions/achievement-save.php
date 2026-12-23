<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('Permintaan tidak valid. Silakan coba lagi.', 'error');
    redirect('achievements.php');
}

$id = (int) ($_POST['id'] ?? 0);
$kembali = $id > 0 ? 'achievements.php?id=' . $id : 'achievements.php';

// Jika mengubah: pastikan data ada dan milik user yang sedang login
$lama = null;
if ($id > 0) {
    $q = db()->prepare('SELECT id, judul, penyelenggara, tingkat, tahun, sertifikat, status_verifikasi FROM achievements WHERE id = ? AND user_id = ?');
    $q->execute([$id, $_SESSION['user_id']]);
    $lama = $q->fetch();
    if (!$lama) {
        set_flash('Prestasi tidak ditemukan.', 'error');
        redirect('achievements.php');
    }
}

$judul         = trim($_POST['judul'] ?? '');
$penyelenggara = trim($_POST['penyelenggara'] ?? '');
$tingkat       = trim($_POST['tingkat'] ?? '');
$tahun         = trim($_POST['tahun'] ?? '');

$tingkat_valid = array_keys(daftar_tingkat_prestasi());

$error = null;
if ($judul === '' || mb_strlen($judul) > 150) {
    $error = 'Judul prestasi wajib diisi (maksimal 150 karakter).';
} elseif ($penyelenggara !== '' && mb_strlen($penyelenggara) > 120) {
    $error = 'Nama penyelenggara maksimal 120 karakter.';
} elseif (!in_array($tingkat, $tingkat_valid, true)) {
    $error = 'Pilih tingkat prestasi yang valid.';
} elseif (!ctype_digit($tahun) || (int) $tahun < 2015 || (int) $tahun > (int) date('Y')) {
    $error = 'Tahun harus antara 2015 dan ' . date('Y') . '.';
}

// Upload sertifikat (KF-10)
$sertifikat_baru = null;
if (!$error && isset($_FILES['sertifikat'])) {
    [$sertifikat_baru, $error] = simpan_sertifikat($_FILES['sertifikat']);
}

if ($error) {
    $_SESSION['old'] = compact('judul', 'penyelenggara', 'tingkat', 'tahun');
    set_flash($error, 'error');
    redirect($kembali);
}

if ($lama) {
    $file_sertifikat = $sertifikat_baru ?? $lama['sertifikat'];
    // Jika mengunggah sertifikat baru, reset status verifikasi ke 'menunggu' (KF-11)
    // Reset juga jika data prestasi berubah, bukan hanya saat sertifikat diganti.
    $data_berubah = $lama['judul'] !== $judul
        || (string) ($lama['penyelenggara'] ?? '') !== $penyelenggara
        || $lama['tingkat'] !== $tingkat
        || (int) $lama['tahun'] !== (int) $tahun;
    $status_verif = ($sertifikat_baru || $data_berubah) ? 'menunggu' : $lama['status_verifikasi'];

    $q = db()->prepare('UPDATE achievements SET judul = ?, penyelenggara = ?, tingkat = ?, tahun = ?, sertifikat = ?, status_verifikasi = ? WHERE id = ? AND user_id = ?');
    $q->execute([$judul, $penyelenggara ?: null, $tingkat, (int) $tahun, $file_sertifikat, $status_verif, $id, $_SESSION['user_id']]);
    
    if ($sertifikat_baru && !empty($lama['sertifikat'])) {
        hapus_sertifikat($lama['sertifikat']);
    }
    $pesan = 'Prestasi berhasil diperbarui.';
} else {
    // Prestasi baru dimulai dengan status menunggu verifikasi (KF-09)
    $q = db()->prepare('INSERT INTO achievements (user_id, judul, penyelenggara, tingkat, tahun, sertifikat, status_verifikasi) VALUES (?, ?, ?, ?, ?, ?, "menunggu")');
    $q->execute([$_SESSION['user_id'], $judul, $penyelenggara ?: null, $tingkat, (int) $tahun, $sertifikat_baru]);
    $pesan = 'Prestasi berhasil ditambahkan dan diajukan untuk verifikasi Admin.';
}

unset($_SESSION['old']);
set_flash($pesan);
redirect('achievements.php');
