<footer class="footer">
    <div class="container footer__inner">
        <div>
            <div style="display: flex; align-items: center; gap: .75rem; margin-bottom: .4rem;">
                <img src="<?= url('assets/img/logo.png') ?>" alt="Logo CIVITI" width="34" height="34" style="object-fit: contain; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));">
                <strong class="footer__brand" style="margin: 0;">CIVITI</strong>
            </div>
            <p>Student Portfolio &amp; Achievement Platform<br>Jurusan Teknologi Informasi, Politeknik Negeri Samarinda</p>
            <p style="margin-top: .5rem; font-size: .88rem;">
                <a href="<?= url('explore.php') ?>" style="color: inherit; text-decoration: underline;">Jelajahi Karya</a> &bull;
                <a href="<?= url('about.php') ?>" style="color: inherit; text-decoration: underline;">Tentang CIVITI</a>
                <?php if (!is_login()): ?>
                    &bull; <a href="<?= url('register.php') ?>" style="color: inherit; text-decoration: underline;">Daftar Akun</a>
                <?php endif; ?>
            </p>
        </div>
        <p>&copy; <?= date('Y') ?> CIVITI. Proyek UAS Pemrograman Web Interaktif.</p>
    </div>
</footer>
<script src="<?= url('assets/js/main.js') ?>"></script>
</body>
</html>
