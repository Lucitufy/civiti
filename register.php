<?php
require_once __DIR__ . '/includes/auth.php';
if (is_login()) { redirect('dashboard.php'); }   // sudah login, tidak perlu daftar lagi

$judul_halaman = 'Daftar Akun Mahasiswa';
$old = $_SESSION['old'] ?? [];                    // isian sebelumnya jika ada error
unset($_SESSION['old']);
require __DIR__ . '/includes/header.php';
?>
<main class="auth">
    <div class="auth__card auth__card--wide">
        <h1>Buat akun CIVITI</h1>
        <p class="auth__lead">Daftarkan akun portofolio mahasiswa Jurusan Teknologi Informasi Polnes.</p>

        <form action="<?= url('actions/register-process.php') ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="field-row">
                <div class="field">
                    <label for="nama">Nama lengkap</label>
                    <input type="text" id="nama" name="nama" value="<?= e($old['nama'] ?? '') ?>" maxlength="100" required autocomplete="name" placeholder="Nama lengkap Anda">
                </div>
                <div class="field">
                    <label for="nim">NIM (Nomor Induk Mahasiswa)</label>
                    <input type="text" id="nim" name="nim" value="<?= e($old['nim'] ?? '') ?>" maxlength="20" required placeholder="Contoh: 256651050">
                    <small>NIM resmi Polnes untuk verifikasi akun.</small>
                </div>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="prodi">Program studi</label>
                    <select id="prodi" name="prodi" required>
                        <option value="">Pilih program studi</option>
                        <?php foreach (daftar_prodi() as $p): ?>
                            <option value="<?= e($p) ?>" <?= ($old['prodi'] ?? '') === $p ? 'selected' : '' ?>><?= e($p) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?= e($old['username'] ?? '') ?>" maxlength="30" required autocomplete="username" placeholder="Contoh: bagas_aryanto">
                    <small>3-30 karakter: huruf, angka, garis bawah.</small>
                </div>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required autocomplete="email" placeholder="nama@email.com">
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="password">Password</label>
                    <div class="pw">
                        <input type="password" id="password" name="password" minlength="8" required autocomplete="new-password">
                        <button type="button" data-toggle-pw="password">Lihat</button>
                    </div>
                    <small>Minimal 8 karakter.</small>
                </div>
                <div class="field">
                    <label for="password2">Ulangi password</label>
                    <div class="pw">
                        <input type="password" id="password2" name="password2" required autocomplete="new-password">
                        <button type="button" data-toggle-pw="password2">Lihat</button>
                    </div>
                    <small class="field__warn" id="pwInfo"></small>
                </div>
            </div>

            <button type="submit" class="btn btn--primary btn--block">Daftar Akun Baru</button>
        </form>
        <p class="auth__alt">Sudah punya akun? <a href="<?= url('login.php') ?>">Masuk</a></p>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
