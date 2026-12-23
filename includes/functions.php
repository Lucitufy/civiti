<?php
// Fungsi bantu umum.

// Amankan teks sebelum dicetak ke HTML (wajib untuk semua data dari pengguna).
function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

// Pesan sekali tampil (mis. "Berhasil login"). jenis: sukses | error
function set_flash(string $pesan, string $jenis = 'sukses'): void
{
    $_SESSION['flash'] = ['pesan' => $pesan, 'jenis' => $jenis];
}

function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function daftar_kategori(): array
{
    return ['Web', 'Mobile', 'UI/UX', 'Fotografi/Videografi', 'Jaringan', 'Data', 'IoT', 'Lainnya'];
}

/* === TAHAP 2: proteksi CSRF untuk form === */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Taruh di dalam form dengan: echo csrf_field();
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

// Dipanggil di file proses untuk memastikan form berasal dari website kita.
function csrf_valid(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

/* === TAHAP 3: profil === */
function daftar_prodi(): array
{
    return [
        'Teknik Informatika Multimedia (D4)',
        'Teknologi Rekayasa Komputer (D4)',
        'Teknik Informatika (D3)',
        'Teknik Komputer (D3)',
    ];
}

function daftar_tingkat_prestasi(): array
{
    return [
        'kampus' => 'Kampus',
        'regional' => 'Regional',
        'nasional' => 'Nasional',
        'internasional' => 'Internasional',
    ];
}

// "Bagas Aryan" -> "BA" (untuk avatar)
function inisial(string $nama): string
{
    $kata = preg_split('/\s+/', trim($nama));
    $hasil = mb_substr($kata[0] ?? '', 0, 1);
    if (count($kata) > 1) {
        $hasil .= mb_substr($kata[1], 0, 1);
    }
    return mb_strtoupper($hasil);
}

/* === FITUR FOTO PROFIL MAHASISWA === */
const FOLDER_AVATAR = __DIR__ . '/../uploads/avatars/';

function simpan_foto_profil(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [null, 'Upload foto profil gagal.'];
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return [null, 'Ukuran foto profil maksimal 2 MB.'];
    }

    if (!is_dir(FOLDER_AVATAR)) {
        mkdir(FOLDER_AVATAR, 0755, true);
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $ekstensi = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($ekstensi[$mime]) || @getimagesize($file['tmp_name']) === false) {
        return [null, 'Foto profil harus berformat JPG, PNG, atau WebP.'];
    }

    $nama = 'avatar_' . bin2hex(random_bytes(16)) . '.' . $ekstensi[$mime];
    if (!move_uploaded_file($file['tmp_name'], FOLDER_AVATAR . $nama)) {
        return [null, 'Gagal menyimpan foto profil ke server.'];
    }
    return [$nama, null];
}

function hapus_foto_profil(?string $nama): void
{
    if (!$nama) { return; }
    $path = FOLDER_AVATAR . basename($nama);
    if (is_file($path)) { unlink($path); }
}

function url_foto_profil(?string $foto): ?string
{
    if (!empty($foto) && is_file(FOLDER_AVATAR . basename($foto))) {
        return url('uploads/avatars/' . $foto);
    }
    return null;
}

// Render elemen avatar: foto asli (jika ada) atau inisial nama
function render_avatar(?string $foto, string $nama, string $kelas = ''): string
{
    $url = url_foto_profil($foto);
    if ($url) {
        return '<img src="' . e($url) . '" alt="' . e($nama) . '" class="avatar avatar--img ' . e($kelas) . '">';
    }
    return '<div class="avatar ' . e($kelas) . '" aria-hidden="true">' . e(inisial($nama)) . '</div>';
}

/* === TAHAP 4A: upload gambar proyek === */
const FOLDER_PROYEK = __DIR__ . '/../uploads/projects/';

// Mengembalikan [nama_file_baru atau null, pesan_error atau null].
// Jika tidak ada file yang dipilih: [null, null].
function simpan_gambar_proyek(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [null, 'Upload gambar gagal. Pastikan ukuran file maksimal 2 MB.'];
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return [null, 'Ukuran gambar maksimal 2 MB.'];
    }

    // Jenis file dicek dari ISI file, bukan dari nama/ekstensinya.
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $ekstensi = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($ekstensi[$mime]) || @getimagesize($file['tmp_name']) === false) {
        return [null, 'Gambar harus berformat JPG, PNG, atau WebP.'];
    }

    $nama = bin2hex(random_bytes(16)) . '.' . $ekstensi[$mime];   // nama acak
    if (!move_uploaded_file($file['tmp_name'], FOLDER_PROYEK . $nama)) {
        return [null, 'Gambar tidak dapat disimpan. Pastikan folder uploads/projects ada.'];
    }
    return [$nama, null];
}

function hapus_gambar_proyek(?string $nama): void
{
    if (!$nama) { return; }
    $path = FOLDER_PROYEK . basename($nama);
    if (is_file($path)) { unlink($path); }
}

/* === KF-05: DETEKSI & AUTO-THUMBNAIL YOUTUBE === */
function ekstrak_youtube_id(?string $url): ?string
{
    if (empty($url)) {
        return null;
    }
    // Mendukung youtube.com/watch?v=..., youtu.be/..., embed/..., shorts/...
    if (preg_match('~(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})~i', trim($url), $matches)) {
        return $matches[1];
    }
    return null;
}

function ambil_thumbnail_youtube(?string $url): ?string
{
    $id = ekstrak_youtube_id($url);
    if ($id) {
        return "https://img.youtube.com/vi/{$id}/hqdefault.jpg";
    }
    return null;
}

// Mengembalikan URL gambar proyek: file upload lokal atau auto-thumbnail YouTube
function url_gambar_proyek(?string $gambar, ?string $tautan = null): ?string
{
    if (!empty($gambar)) {
        return url('uploads/projects/' . $gambar);
    }
    if (!empty($tautan)) {
        $yt = ambil_thumbnail_youtube($tautan);
        if ($yt) {
            return $yt;
        }
    }
    return null;
}

/* === KF-10: UPLOAD SERTIFIKAT PRESTASI (PRIVAT) === */
const FOLDER_SERTIFIKAT = __DIR__ . '/../uploads/certificates/';

// Mengembalikan [nama_file atau null, error atau null]
function simpan_sertifikat(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [null, 'Gagal mengunggah berkas sertifikat.'];
    }
    if ($file['size'] > 3 * 1024 * 1024) {
        return [null, 'Ukuran file sertifikat maksimal 3 MB.'];
    }

    if (!is_dir(FOLDER_SERTIFIKAT)) {
        mkdir(FOLDER_SERTIFIKAT, 0755, true);
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $ekstensi = [
        'application/pdf' => 'pdf',
        'image/jpeg'      => 'jpg',
        'image/png'       => 'png',
        'image/webp'      => 'webp',
    ];

    if (!isset($ekstensi[$mime])) {
        return [null, 'File sertifikat harus berformat PDF, JPG, PNG, atau WebP.'];
    }

    $nama = 'cert_' . bin2hex(random_bytes(16)) . '.' . $ekstensi[$mime];
    if (!move_uploaded_file($file['tmp_name'], FOLDER_SERTIFIKAT . $nama)) {
        return [null, 'Gagal menyimpan file sertifikat ke server.'];
    }

    return [$nama, null];
}

function hapus_sertifikat(?string $nama): void
{
    if (!$nama) { return; }
    $path = FOLDER_SERTIFIKAT . basename($nama);
    if (is_file($path)) { unlink($path); }
}

/* === KF-08: HELPER LIKE KARYA === */
function hitung_like_proyek(int $project_id): int
{
    try {
        $q = db()->prepare('SELECT COUNT(*) FROM project_likes WHERE project_id = ?');
        $q->execute([$project_id]);
        return (int) $q->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}

function user_sudah_like(int $project_id, ?int $user_id): bool
{
    if (!$user_id) return false;
    try {
        $q = db()->prepare('SELECT id FROM project_likes WHERE project_id = ? AND user_id = ?');
        $q->execute([$project_id, $user_id]);
        return (bool) $q->fetch();
    } catch (Throwable $e) {
        return false;
    }
}
