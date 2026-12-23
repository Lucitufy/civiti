<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$q = db()->prepare('SELECT nama, nim, username, email, prodi, angkatan, bio, foto FROM users WHERE id = ?');
$q->execute([$_SESSION['user_id']]);
$user = $q->fetch();
if (!$user) { redirect('logout.php'); }

// Jika ada error saat menyimpan, tampilkan isian terakhir; jika tidak, data dari database.
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
$nilai = function ($kolom) use ($old, $user) {
    return $old[$kolom] ?? ($user[$kolom] ?? '');
};

$judul_halaman = 'Edit Profil';
require __DIR__ . '/includes/header.php';
?>
<main class="auth">
    <!-- Formulir Edit Profil -->
    <div class="auth__card auth__card--wide">
        <h1>Edit profil</h1>
        <p class="auth__lead">Informasi ini tampil di portofolio publik Anda.</p>

        <form action="<?= url('actions/profile-save.php') ?>" method="post" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>

            <!-- Ganti Foto Profil -->
            <div class="photo-field">
                <span class="photo-field__title">Foto Profil</span>
                <div class="photo-edit">
                    <div class="avatar-edit">
                        <div id="avatarBox">
                            <?= render_avatar($user['foto'], $user['nama'], 'avatar--xl') ?>
                        </div>
                        <label for="foto" class="avatar-edit__badge" title="Ganti foto profil" aria-label="Ganti foto profil">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                                <circle cx="12" cy="13" r="4"></circle>
                            </svg>
                        </label>
                    </div>
                    <div class="photo-edit__side">
                        <input type="file" id="foto" name="foto" class="visually-hidden" accept="image/jpeg,image/png,image/webp">
                        <label for="foto" class="btn btn--ghost btn--small">Pilih foto baru</label>
                        <small>Foto formal/rapi berformat JPG, PNG, atau WebP (maks. 2 MB).</small>
                        <small class="field__warn" id="fotoInfo"></small>
                        <?php if (!empty($user['foto'])): ?>
                            <label class="check">
                                <input type="checkbox" name="hapus_foto" value="1">
                                <span>Hapus foto saat ini dan kembali ke inisial</span>
                            </label>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="field">
                <label for="nama">Nama lengkap</label>
                <input type="text" id="nama" name="nama" value="<?= e($nilai('nama')) ?>" maxlength="100" required>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" value="<?= e($user['nim'] ?: 'Belum diisi') ?>" disabled>
                </div>
                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" value="<?= e($user['username']) ?>" disabled>
                </div>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" value="<?= e($user['email']) ?>" disabled>
            </div>
            <small class="field__note">NIM, username, dan email resmi tidak dapat diubah sendiri demi validitas data.</small>

            <div class="field">
                <label for="prodi">Program studi</label>
                <select id="prodi" name="prodi">
                    <option value="">Pilih program studi</option>
                    <?php foreach (daftar_prodi() as $p): ?>
                        <option value="<?= e($p) ?>" <?= $nilai('prodi') === $p ? 'selected' : '' ?>><?= e($p) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="angkatan">Angkatan</label>
                <input type="number" id="angkatan" name="angkatan" value="<?= e($nilai('angkatan')) ?>" min="2015" max="<?= date('Y') ?>" placeholder="Contoh: 2024">
            </div>
            <div class="field">
                <label for="bio">Bio singkat</label>
                <textarea id="bio" name="bio" rows="4" maxlength="500" placeholder="Ceritakan minat dan keahlianmu."><?= e($nilai('bio')) ?></textarea>
                <small><span id="bioCount">0</span>/500 karakter</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn--primary">Simpan perubahan</button>
                <a href="<?= url('dashboard.php') ?>" class="btn btn--ghost">Batal</a>
            </div>
        </form>
    </div>

    <!-- Formulir Ganti Password -->
    <div class="auth__card auth__card--wide" style="margin-top: 2rem;">
        <h2>Keamanan &amp; Password</h2>
        <p class="auth__lead">Perbarui kata sandi akun Anda secara berkala.</p>

        <form action="<?= url('actions/change-password.php') ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="field">
                <label for="password_lama">Password saat ini</label>
                <div class="pw">
                    <input type="password" id="password_lama" name="password_lama" required autocomplete="current-password">
                    <button type="button" data-toggle-pw="password_lama">Lihat</button>
                </div>
            </div>
            <div class="field-row">
                <div class="field">
                    <label for="password_baru">Password baru</label>
                    <div class="pw">
                        <input type="password" id="password_baru" name="password_baru" minlength="8" required autocomplete="new-password">
                        <button type="button" data-toggle-pw="password_baru">Lihat</button>
                    </div>
                </div>
                <div class="field">
                    <label for="password_konfirmasi">Konfirmasi password baru</label>
                    <div class="pw">
                        <input type="password" id="password_konfirmasi" name="password_konfirmasi" minlength="8" required autocomplete="new-password">
                        <button type="button" data-toggle-pw="password_konfirmasi">Lihat</button>
                    </div>
                </div>
            </div>
            <small class="field__note">Minimal 8 karakter.</small>

            <div class="form-actions" style="margin-top: 1.5rem;">
                <button type="submit" class="btn btn--primary">Ubah Password</button>
            </div>
        </form>
    </div>

    <!-- Danger Zone: Hapus Akun -->
    <div class="auth__card auth__card--wide danger-card" style="margin-top: 2rem;">
        <h2 style="color: var(--danger);">Hapus Akun</h2>
        <p class="auth__lead" style="color: var(--text-main);">
            Tindakan ini permanen. Semua data profil, proyek portofolio, riwayat prestasi, dan berkas yang Anda unggah akan dihapus dari sistem CIVITI.
        </p>

        <form action="<?= url('actions/account-delete.php') ?>" method="post"
              data-confirm-title="Hapus Akun Permanen?"
              data-confirm-nama="<?= e($user['nama']) ?> (<?= e($user['username']) ?>)"
              data-confirm="PERINGATAN: Semua proyek, gambar, dan prestasi Anda akan dihapus permanen. Tindakan ini TIDAK DAPAT DIBATALKAN. Anda yakin ingin melanjutkan?">
            <?= csrf_field() ?>
            <div class="field">
                <label for="konfirmasi_password">Masukkan password Anda untuk konfirmasi</label>
                <div class="pw">
                    <input type="password" id="konfirmasi_password" name="password" required autocomplete="current-password" placeholder="Password saat ini">
                    <button type="button" data-toggle-pw="konfirmasi_password">Lihat</button>
                </div>
            </div>
            <div class="form-actions" style="margin-top: 1.5rem;">
                <button type="submit" class="btn btn--danger">Hapus Akun Saya</button>
            </div>
        </form>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
