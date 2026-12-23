<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

// Tanpa ?id= berarti tambah proyek; dengan ?id=5 berarti ubah proyek 5.
$id = (int) ($_GET['id'] ?? 0);
$proyek = [];
if ($id > 0) {
    $q = db()->prepare('SELECT * FROM projects WHERE id = ? AND user_id = ?');   // hanya milik sendiri
    $q->execute([$id, $_SESSION['user_id']]);
    $proyek = $q->fetch();
    if (!$proyek) {
        set_flash('Proyek tidak ditemukan.', 'error');
        redirect('my-projects.php');
    }
}

$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
$nilai = function ($kolom, $default = '') use ($old, $proyek) {
    return $old[$kolom] ?? ($proyek[$kolom] ?? $default);
};
$mode_ubah = $id > 0;

$judul_halaman = $mode_ubah ? 'Ubah Proyek' : 'Tambah Proyek';
require __DIR__ . '/includes/header.php';
?>
<main class="auth">
    <div class="auth__card auth__card--wide">
        <h1><?= $mode_ubah ? 'Ubah proyek' : 'Tambah proyek' ?></h1>
        <p class="auth__lead">Ceritakan karyamu dengan singkat dan jelas.</p>

        <form action="<?= url('actions/project-save.php') ?>" method="post" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $id ?>">

            <div class="field">
                <label for="judul">Judul proyek</label>
                <input type="text" id="judul" name="judul" value="<?= e($nilai('judul')) ?>" maxlength="150" required>
            </div>
            <div class="field-row">
                <div class="field">
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" required>
                        <option value="">Pilih kategori</option>
                        <?php foreach (daftar_kategori() as $k): ?>
                            <option value="<?= e($k) ?>" <?= $nilai('kategori') === $k ? 'selected' : '' ?>><?= e($k) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="tahun">Tahun</label>
                    <input type="number" id="tahun" name="tahun" value="<?= e($nilai('tahun', date('Y'))) ?>" min="2015" max="<?= date('Y') ?>" required>
                </div>
            </div>
            <div class="field">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" maxlength="1500" required placeholder="Apa yang kamu buat, teknologi yang dipakai, dan peranmu."><?= e($nilai('deskripsi')) ?></textarea>
                <small><span id="deskCount">0</span>/1500 karakter</small>
            </div>
            <div class="field">
                <label for="tautan">Tautan (opsional)</label>
                <input type="url" id="tautan" name="tautan" value="<?= e($nilai('tautan')) ?>" maxlength="255" placeholder="https://github.com/username/proyek atau link YouTube">
                <small>Bisa berupa tautan GitHub, website demo, atau YouTube (thumbnail video otomatis dideteksi).</small>
            </div>
            <div class="field">
                <label for="gambar">Gambar Cover Proyek (opsional)</label>
                
                <label for="gambar" class="file-dropzone" id="gambarDropzone">
                    <div class="file-dropzone__icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                            <polyline points="21 15 16 10 5 21"></polyline>
                        </svg>
                    </div>
                    <div class="file-dropzone__text">
                        <strong>Klik atau seret gambar ke sini</strong>
                        <small>Format JPG, PNG, atau WebP &bull; Maksimal 2 MB</small>
                    </div>
                    <span class="file-dropzone__btn">
                        <span>Pilih Berkas Gambar 📁</span>
                    </span>
                    <span class="file-dropzone__filename" id="gambarFilename"></span>
                </label>
                <input type="file" id="gambar" name="gambar" class="file-dropzone__input" accept="image/jpeg,image/png,image/webp">
                
                <small style="margin-top: .6rem;">Bisa dikosongkan. Jika tautan YouTube diisi di atas, thumbnail video akan otomatis dideteksi bila gambar tidak diunggah.<?= $mode_ubah && !empty($proyek['gambar']) ? ' Pilih file baru untuk mengganti gambar saat ini.' : '' ?></small>
                <small class="field__warn" id="gambarInfo"></small>
                <?php 
                $ada_gambar = $mode_ubah && !empty($proyek['gambar']);
                $yt_thumb = ambil_thumbnail_youtube($nilai('tautan'));
                $initial_preview = $ada_gambar ? url('uploads/projects/' . $proyek['gambar']) : ($yt_thumb ?: '');
                ?>
                <img id="preview" class="preview" alt="Pratinjau gambar"
                     src="<?= e($initial_preview) ?>" <?= $initial_preview ? '' : 'hidden' ?>>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn--primary"><?= $mode_ubah ? 'Simpan perubahan' : 'Simpan proyek' ?></button>
                <a href="<?= url('my-projects.php') ?>" class="btn btn--ghost">Batal</a>
            </div>
        </form>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
