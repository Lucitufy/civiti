<?php
require_once __DIR__ . '/includes/auth.php';
if (is_login()) { redirect('dashboard.php'); }

$judul_halaman = 'Masuk';
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
require __DIR__ . '/includes/header.php';
?>
<main class="auth">
    <div class="auth__card">
        <h1>Masuk ke CIVITI</h1>
        <p class="auth__lead">Kelola portofolio dan prestasimu.</p>

        <form action="<?= url('actions/login-process.php') ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="field">
                <label for="identifier">Email atau NIM</label>
                <input type="text" id="identifier" name="identifier" value="<?= e($old['identifier'] ?? '') ?>" required placeholder="nama@email.com atau NIM Anda" autocomplete="username">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <div class="pw">
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                    <button type="button" data-toggle-pw="password">Lihat</button>
                </div>
            </div>
            <button type="submit" class="btn btn--primary btn--block">Masuk</button>
        </form>
        <p class="auth__alt">Belum punya akun? <a href="<?= url('register.php') ?>">Daftar akun mahasiswa</a></p>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
