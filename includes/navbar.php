<?php
$nav_username = $_SESSION['username'] ?? null;
$nav_foto = $_SESSION['foto'] ?? null;
if (is_login() && (empty($nav_username) || !isset($_SESSION['foto']))) {
    $q_u = db()->prepare('SELECT username, foto FROM users WHERE id = ?');
    $q_u->execute([$_SESSION['user_id']]);
    $u_data = $q_u->fetch();
    if ($u_data) {
        $nav_username = $_SESSION['username'] = $u_data['username'];
        $nav_foto = $_SESSION['foto'] = $u_data['foto'];
    }
}
?>
<header class="navbar" id="navbar">
    <div class="container navbar__inner">
        <a href="<?= url('index.php') ?>" class="brand" aria-label="CIVITI, beranda">
            <img src="<?= url('assets/img/logo.png') ?>" alt="Logo CIVITI" class="brand__logo" width="36" height="36">
            <span class="brand__name">CIVITI</span>
        </a>
        <nav class="nav" id="nav" aria-label="Navigasi utama">
            <a href="<?= url('explore.php') ?>">Jelajahi</a>
            <a href="<?= url('about.php') ?>">Tentang</a>
            <?php if (is_login()): ?>
                <a href="<?= url('dashboard.php') ?>">Dashboard</a>
                <a href="<?= url('my-projects.php') ?>">Proyek saya</a>
                <a href="<?= url('achievements.php') ?>">Prestasi</a>
                <?php if (is_admin()): ?><a href="<?= url('admin/dashboard.php') ?>">Admin</a><?php endif; ?>
                <a href="<?= url('logout.php') ?>" class="btn btn--small btn--ghost">Keluar</a>
            <?php else: ?>
                <a href="<?= url('login.php') ?>">Masuk</a>
                <a href="<?= url('register.php') ?>" class="btn btn--small btn--primary">Daftar</a>
            <?php endif; ?>
        </nav>
        <div class="navbar__actions">
            <button class="theme-btn" id="themeBtn" type="button" aria-label="Ganti mode terang/gelap" title="Ganti mode terang/gelap">
                <svg class="theme-icon theme-icon--sun" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="5"></circle>
                    <line x1="12" y1="1" x2="12" y2="3"></line>
                    <line x1="12" y1="21" x2="12" y2="23"></line>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                    <line x1="1" y1="12" x2="3" y2="12"></line>
                    <line x1="21" y1="12" x2="23" y2="12"></line>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                </svg>
                <svg class="theme-icon theme-icon--moon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
            </button>
            <?php if (is_login() && $nav_username): ?>
                <a href="<?= url('profile.php?u=' . urlencode($nav_username)) ?>" class="nav-profile-btn" title="Lihat Profil Saya (@<?= e($nav_username) ?>)" aria-label="Lihat Profil Saya">
                    <?= render_avatar($nav_foto, $_SESSION['nama'] ?? 'User', 'avatar--nav') ?>
                </a>
            <?php endif; ?>
            <button class="menu-btn" id="menuBtn" type="button" aria-expanded="false" aria-controls="nav" aria-label="Buka menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
