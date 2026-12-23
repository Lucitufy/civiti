<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('Permintaan tidak valid. Silakan coba lagi.', 'error');
    redirect('edit-profile.php');
}

$nama     = trim($_POST['nama'] ?? '');
$prodi    = trim($_POST['prodi'] ?? '');
$angkatan = trim($_POST['angkatan'] ?? '');
$bio      = trim($_POST['bio'] ?? '');

// Simpan isian agar form tidak kosong jika ada error.
$_SESSION['old'] = ['nama' => $nama, 'prodi' => $prodi, 'angkatan' => $angkatan, 'bio' => $bio];

$error = null;
if ($nama === '' || mb_strlen($nama) > 100) {
    $error = 'Nama wajib diisi (maksimal 100 karakter).';
} elseif ($prodi !== '' && !in_array($prodi, daftar_prodi(), true)) {
    $error = 'Program studi tidak valid.';
} elseif ($angkatan !== '' && (!ctype_digit($angkatan) || (int) $angkatan < 2015 || (int) $angkatan > (int) date('Y'))) {
    $error = 'Angkatan harus berupa tahun antara 2015 dan ' . date('Y') . '.';
} elseif (mb_strlen($bio) > 500) {
    $error = 'Bio maksimal 500 karakter.';
}

// Ambil data foto profil saat ini
$q = db()->prepare('SELECT foto FROM users WHERE id = ?');
$q->execute([$_SESSION['user_id']]);
$user_lama = $q->fetch();
$foto_lama = $user_lama['foto'] ?? null;

$foto_baru = null;
if (!$error && !empty($_FILES['foto']) && ($_FILES['foto']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    [$foto_baru, $err_foto] = simpan_foto_profil($_FILES['foto']);
    if ($err_foto) {
        $error = $err_foto;
    }
}

if ($error) {
    set_flash($error, 'error');
    redirect('edit-profile.php');
}

$hapus_foto = !empty($_POST['hapus_foto']);
$foto_final = $foto_lama;

if ($foto_baru) {
    if ($foto_lama) {
        hapus_foto_profil($foto_lama);
    }
    $foto_final = $foto_baru;
} elseif ($hapus_foto) {
    if ($foto_lama) {
        hapus_foto_profil($foto_lama);
    }
    $foto_final = null;
}

$simpan = db()->prepare('UPDATE users SET nama = ?, prodi = ?, angkatan = ?, bio = ?, foto = ? WHERE id = ?');
$simpan->execute([
    $nama,
    $prodi === '' ? null : $prodi,
    $angkatan === '' ? null : (int) $angkatan,
    $bio === '' ? null : $bio,
    $foto_final,
    $_SESSION['user_id'],
]);

$_SESSION['nama'] = $nama;
$_SESSION['foto'] = $foto_final;

unset($_SESSION['old']);
set_flash('Profil berhasil diperbarui.');
redirect('dashboard.php');
