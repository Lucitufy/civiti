<?php
require_once __DIR__ . '/includes/auth.php';

$username = trim($_GET['u'] ?? '');
if ($username === '') {
    // Jika tidak ada parameter u tapi sedang login, arahkan ke profil sendiri
    if (is_login()) {
        $q = db()->prepare('SELECT username FROM users WHERE id = ?');
        $q->execute([$_SESSION['user_id']]);
        $curr = $q->fetch();
        if ($curr) {
            redirect('profile.php?u=' . urlencode($curr['username']));
        }
    }
    set_flash('Profil tidak ditemukan.', 'error');
    redirect('explore.php');
}

$q = db()->prepare('SELECT id, nama, nim, username, email, prodi, angkatan, bio, foto, aktif, status_verifikasi, role, created_at FROM users WHERE username = ?');
$q->execute([$username]);
$user = $q->fetch();

// Jika akun nonaktif atau belum disetujui, dan bukan admin/pemilik akun, sembunyikan profil
$bisa_lihat_nonaktif = is_admin() || (is_login() && ($user['id'] ?? 0) === $_SESSION['user_id']);
if (!$user || ((!$user['aktif'] || $user['status_verifikasi'] !== 'disetujui') && !$bisa_lihat_nonaktif)) {
    http_response_code(404);
    $judul_halaman = 'Profil Tidak Ditemukan';
    require __DIR__ . '/includes/header.php';
    ?>
    <main class="page">
        <div class="container container--narrow">
            <div class="empty">
                <h2>Profil Tidak Ditemukan</h2>
                <p>Pengguna dengan username <strong><?= e($username) ?></strong> tidak ditemukan atau akun belum disetujui.</p>
                <a href="<?= url('explore.php') ?>" class="btn btn--primary btn--small">Kembali ke Jelajahi</a>
            </div>
        </div>
    </main>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$user_id = (int) $user['id'];
$adalah_pemilik = is_login() && (int) $_SESSION['user_id'] === $user_id;

// Ambil semua proyek mahasiswa ini beserta jumlah like
$q = db()->prepare('SELECT id, user_id, judul, kategori, deskripsi, tautan, gambar, tahun, created_at, 
                           (SELECT COUNT(*) FROM project_likes WHERE project_id = projects.id) AS jml_like 
                    FROM projects 
                    WHERE user_id = ? 
                    ORDER BY tahun DESC, created_at DESC');
$q->execute([$user_id]);
$proyek = $q->fetchAll();

// Total like akumulasi
$q = db()->prepare('SELECT COUNT(*) FROM project_likes pl JOIN projects p ON p.id = pl.project_id WHERE p.user_id = ?');
$q->execute([$user_id]);
$total_likes = (int) $q->fetchColumn();

// Ambil prestasi: pemilik & admin dapat melihat semua, publik hanya yang terverifikasi (KF-11, KF-12)
if ($adalah_pemilik || is_admin()) {
    $q = db()->prepare('SELECT * FROM achievements WHERE user_id = ? ORDER BY tahun DESC, created_at DESC');
    $q->execute([$user_id]);
} else {
    $q = db()->prepare('SELECT * FROM achievements WHERE user_id = ? AND status_verifikasi = "terverifikasi" ORDER BY tahun DESC, created_at DESC');
    $q->execute([$user_id]);
}
$prestasi = $q->fetchAll();

$profile_url = url('profile.php?u=' . urlencode($user['username']));
$judul_halaman = 'Portofolio ' . $user['nama'];
require __DIR__ . '/includes/header.php';
?>
<main class="page">
    <div class="container">
        <!-- PRINT ONLY OFFICIAL INSTITUTION HEADER -->
        <div class="print-only print-header-banner">
            <div class="print-header-banner__inst">
                <h3>POLITEKNIK NEGERI SAMARINDA</h3>
                <h4>JURUSAN TEKNOLOGI INFORMASI</h4>
                <p>PORTAL PORTOFOLIO &amp; REKOGNISI MAHASISWA (CIVITI)</p>
            </div>
            <div class="print-header-banner__meta">
                <span class="print-badge-cv">CURRICULUM VITAE &amp; PORTOFOLIO</span>
                <span class="print-date">Tanggal Cetak: <?= date('d/m/Y') ?></span>
            </div>
        </div>

        <!-- BENTO PROFILE HERO CARD (COMPACT & BALANCED) -->
        <header class="profile-hero-card">
            <div class="profile-hero-card__main">
                <?php $foto_besar = url_foto_profil($user['foto'] ?? null); ?>
                <?php if ($foto_besar): ?>
                    <button type="button" class="avatar-zoom" data-zoom-src="<?= e($foto_besar) ?>" data-zoom-nama="<?= e($user['nama']) ?>" aria-label="Perbesar foto profil <?= e($user['nama']) ?>" title="Klik untuk memperbesar">
                        <?= render_avatar($user['foto'] ?? null, $user['nama'], 'avatar--lg') ?>
                    </button>
                <?php else: ?>
                    <?= render_avatar($user['foto'] ?? null, $user['nama'], 'avatar--lg') ?>
                <?php endif; ?>

                <div class="profile-hero-card__info">
                    <div class="profile-hero-card__title-row">
                        <h1><?= e($user['nama']) ?></h1>
                        <?php if ($user['role'] === 'admin'): ?>
                            <span class="badge badge--admin">👑 Admin</span>
                        <?php endif; ?>

                        <?php if ($user['status_verifikasi'] === 'disetujui'): ?>
                            <span class="badge-verified-pill" title="Akun Terverifikasi Resmi Polnes">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                <span>Terverifikasi POLNES</span>
                            </span>
                        <?php else: ?>
                            <span class="badge-pending-pill">⏳ Belum Disetujui</span>
                        <?php endif; ?>

                        <?php if (!$user['aktif']): ?>
                            <span class="badge badge--nonaktif">Akun Nonaktif</span>
                        <?php endif; ?>
                    </div>

                    <p class="profile-hero-card__meta">
                        <?= $user['nim'] ? 'NIM ' . e($user['nim']) . ' &bull; ' : '' ?>
                        <?= e($user['prodi'] ?: 'Jurusan Teknologi Informasi') ?>
                        <?= $user['angkatan'] ? ' &bull; Angkatan ' . e($user['angkatan']) : '' ?>
                    </p>

                    <?php if (!empty($user['bio'])): ?>
                        <p class="profile-hero-card__bio"><?= nl2br(e($user['bio'])) ?></p>
                    <?php else: ?>
                        <p class="profile-hero-card__bio profile-hero-card__bio--empty">Mahasiswa belum menambahkan bio singkat.</p>
                    <?php endif; ?>

                    <div class="profile-hero-card__tags">
                        <span class="status-indicator">
                            <span class="status-indicator__dot"></span>
                            Siap Magang
                        </span>
                        <?php if (!empty($user['email'])): ?>
                            <a href="mailto:<?= e($user['email']) ?>" class="profile-contact-pill" title="Kirim email ke <?= e($user['nama']) ?>">
                                ✉️ <?= e($user['email']) ?>
                            </a>
                        <?php endif; ?>
                        <span class="mockup-pill-dept">POLNES TI</span>
                    </div>
                </div>
            </div>

            <div class="profile-hero-card__actions">
                <div class="profile-stats-modern">
                    <div class="profile-stat-col">
                        <strong><?= count($proyek) ?></strong>
                        <span>Karya</span>
                    </div>
                    <div class="profile-stat-col">
                        <strong><?= count($prestasi) ?></strong>
                        <span>Prestasi</span>
                    </div>
                    <div class="profile-stat-col">
                        <strong style="color: #ef4444;">&#9829; <?= $total_likes ?></strong>
                        <span>Likes</span>
                    </div>
                </div>

                <div class="profile-btn-group-modern">
                    <button type="button" onclick="window.print()" class="btn btn--primary btn--small print-btn" title="Cetak halaman atau simpan sebagai PDF">
                        <span>📄 Cetak CV / PDF</span>
                    </button>
                    <button type="button" id="btnCopyProfile" class="btn btn--ghost btn--small btn-copy-profile" data-url="<?= e($profile_url) ?>" title="Salin link profil ini">
                        <span>🔗 Salin Link</span>
                    </button>
                    <?php if ($adalah_pemilik): ?>
                        <a href="<?= url('edit-profile.php') ?>" class="btn btn--ghost btn--small">
                            <span>✏️ Edit Profil</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <!-- BAGIAN KARYA MAHASISWA -->
        <section class="profile-section">
            <div class="profile-section__head">
                <h2>Portofolio Karya (<?= count($proyek) ?>)</h2>
                <?php if ($adalah_pemilik): ?>
                    <a href="<?= url('project-form.php') ?>" class="btn btn--primary btn--small">+ Tambah Proyek</a>
                <?php endif; ?>
            </div>

            <?php if (!$proyek): ?>
                <div class="empty">
                    <p class="print-hide"><?= $adalah_pemilik ? 'Anda belum menambahkan karya portofolio.' : 'Mahasiswa ini belum mempublikasikan karya.' ?></p>
                    <p class="print-only">Belum ada karya portofolio yang dipublikasikan.</p>
                    <?php if ($adalah_pemilik): ?>
                        <a href="<?= url('project-form.php') ?>" class="btn btn--primary btn--small print-hide">Tambah Proyek Pertama</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="profile-works-grid">
                    <?php foreach ($proyek as $p): ?>
                        <?php 
                        $thumb_url = url_gambar_proyek($p['gambar'], $p['tautan'] ?? null); 
                        $is_yt = !empty($p['tautan']) && (bool) ekstrak_youtube_id($p['tautan']);
                        ?>
                        <article class="my-project-card">
                            <a href="<?= url('project-detail.php?id=' . (int) $p['id']) ?>" class="my-project-card__thumb" tabindex="-1" aria-hidden="true">
                                <?php if ($thumb_url): ?>
                                    <img src="<?= e($thumb_url) ?>" alt="Tampilan <?= e($p['judul']) ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="my-project-card__ph"><?= e($p['kategori']) ?></div>
                                <?php endif; ?>

                                <div class="my-project-card__badges">
                                    <span class="card-pill-cat"><?= e($p['kategori']) ?></span>
                                    <span class="card-pill-year"><?= e($p['tahun']) ?></span>
                                </div>

                                <?php if ($is_yt): ?>
                                    <span class="my-project-card__yt-badge">▶ Video Demo</span>
                                <?php endif; ?>
                            </a>

                            <div class="my-project-card__body">
                                <h3>
                                    <a href="<?= url('project-detail.php?id=' . (int) $p['id']) ?>" class="my-project-card__title">
                                        <?= e($p['judul']) ?>
                                    </a>
                                </h3>
                                <p class="my-project-card__desc">
                                    <?= e(mb_strimwidth($p['deskripsi'] ?? '', 0, 130, '...')) ?>
                                </p>

                                <div class="my-project-card__footer">
                                    <div style="display: flex; align-items: center; gap: .5rem;">
                                        <!-- Tombol Like Mini (KF-08) -->
                                        <form action="<?= url('actions/project-like.php') ?>" method="post" class="like-form">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="project_id" value="<?= (int) $p['id'] ?>">
                                            <button type="submit" class="btn-like-pill <?= user_sudah_like((int) $p['id'], $_SESSION['user_id'] ?? null) ? 'is-liked' : '' ?>" title="Sukai karya ini">
                                                &#9829; <?= hitung_like_proyek((int) $p['id']) ?>
                                            </button>
                                        </form>

                                        <?php if (!empty($p['tautan'])): ?>
                                            <a href="<?= e($p['tautan']) ?>" target="_blank" rel="noopener noreferrer" class="link-external" title="Kunjungi tautan proyek">
                                                ↗ Link
                                            </a>
                                            <span class="print-only print-project-url">🔗 <?= e($p['tautan']) ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="my-project-card__actions">
                                        <a href="<?= url('project-detail.php?id=' . (int) $p['id']) ?>" class="btn btn--ghost btn--small">Lihat</a>
                                        <?php if ($adalah_pemilik): ?>
                                            <a href="<?= url('project-form.php?id=' . (int) $p['id']) ?>" class="btn btn--ghost btn--small">Ubah</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- BAGIAN PRESTASI & REKOGNISI -->
        <section class="profile-section">
            <div class="profile-section__head">
                <h2>Prestasi &amp; Sertifikasi Kompetensi (<?= count($prestasi) ?>)</h2>
                <?php if ($adalah_pemilik): ?>
                    <a href="<?= url('achievements.php') ?>" class="btn btn--ghost btn--small">Kelola Prestasi</a>
                <?php endif; ?>
            </div>

            <?php if (!$prestasi): ?>
                <div class="empty">
                    <p class="print-hide"><?= $adalah_pemilik ? 'Anda belum mencatat prestasi atau kompetisi.' : 'Belum ada prestasi terverifikasi yang dicatat.' ?></p>
                    <p class="print-only">Belum ada catatan rekognisi atau sertifikasi kompetensi yang dicatat.</p>
                    <?php if ($adalah_pemilik): ?>
                        <a href="<?= url('achievements.php') ?>" class="btn btn--ghost btn--small print-hide">Catat Prestasi Pertama</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="profile-ach-grid">
                    <?php foreach ($prestasi as $ach): ?>
                        <article class="profile-ach-card">
                            <div>
                                <div class="profile-ach-card__head">
                                    <div class="profile-ach-card__icon">🏆</div>
                                    <div style="display: flex; gap: .4rem; align-items: center; flex-wrap: wrap;">
                                        <span class="badge badge--<?= e($ach['tingkat']) ?>">
                                            <?= e(daftar_tingkat_prestasi()[$ach['tingkat']] ?? ucfirst($ach['tingkat'])) ?>
                                        </span>
                                        <?php if (($ach['status_verifikasi'] ?? 'menunggu') === 'terverifikasi'): ?>
                                            <span class="badge badge--aktif" title="Tervalidasi Resmi Admin Jurusan">✓ Sah</span>
                                        <?php else: ?>
                                            <span class="badge badge--nasional" title="Menunggu verifikasi Admin">⏳ Menunggu</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <h3><?= e($ach['judul']) ?></h3>
                                <?php if (!empty($ach['penyelenggara'])): ?>
                                    <p>Penyelenggara: <strong><?= e($ach['penyelenggara']) ?></strong></p>
                                <?php endif; ?>
                            </div>

                            <div class="profile-ach-card__footer">
                                <span style="font-weight: 600; color: var(--text-muted); font-size: .84rem;">
                                    Tahun <?= e($ach['tahun']) ?>
                                </span>

                                <?php if (!empty($ach['sertifikat']) && ($adalah_pemilik || is_admin())): ?>
                                    <a href="<?= url('actions/certificate-view.php?id=' . (int) $ach['id']) ?>" target="_blank" class="link-external" title="Lihat sertifikat">
                                        📄 Sertifikat ↗
                                    </a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
        <!-- PRINT ONLY FOOTER NOTE -->
        <footer class="print-only print-doc-footer">
            <p>Dokumen portofolio ini dicetak otomatis dari sistem resmi CIVITI &bull; Jurusan Teknologi Informasi Politeknik Negeri Samarinda.</p>
            <p class="print-doc-footer__sub">Verifikasi digital keaslian portofolio &amp; prestasi mahasiswa: <?= e($profile_url) ?></p>
        </footer>
    </div>
</main>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var btn = document.getElementById("btnCopyProfile");
    if (btn) {
        btn.addEventListener("click", function () {
            var url = btn.getAttribute("data-url");
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(function () {
                    var oldText = btn.innerHTML;
                    btn.innerHTML = "<span>Tersalin! ✓</span>";
                    btn.style.color = "#10b981";
                    setTimeout(function () {
                        btn.innerHTML = oldText;
                        btn.style.color = "";
                    }, 2000);
                });
            } else {
                prompt("Salin tautan profil ini:", url);
            }
        });
    }

    // Auto-trigger print jika ada hash #cetak
    if (window.location.hash === "#cetak") {
        setTimeout(function() {
            window.print();
        }, 500);
    }
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
