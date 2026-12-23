<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$user_id = (int) $_SESSION['user_id'];

$q = db()->prepare('SELECT id, judul, kategori, deskripsi, tahun, gambar, tautan, 
                           (SELECT COUNT(*) FROM project_likes WHERE project_id = projects.id) AS jml_like 
                    FROM projects 
                    WHERE user_id = ? 
                    ORDER BY created_at DESC');
$q->execute([$user_id]);
$proyek = $q->fetchAll();

// Total like akumulasi
$total_likes = 0;
foreach ($proyek as $p) {
    $total_likes += (int) $p['jml_like'];
}

$judul_halaman = 'Proyek Saya';
require __DIR__ . '/includes/header.php';
?>
<main class="page">
    <div class="container">
        <!-- HEADER BENTO -->
        <header class="my-projects-head">
            <div class="my-projects-head__info">
                <span class="section-tag">✦ KELOLA PORTOFOLIO MAHASISWA</span>
                <h1>Galeri Proyek Saya</h1>
                <p class="my-projects-head__lead">Kelola, sunting, dan pantau karya digital yang Anda publikasikan di CIVITI.</p>
            </div>
            <div class="my-projects-head__actions">
                <?php if (!empty($_SESSION['username'])): ?>
                    <a href="<?= url('profile.php?u=' . urlencode($_SESSION['username'])) ?>" class="btn btn--ghost btn--small">
                        Lihat Profil Publik ↗
                    </a>
                <?php endif; ?>
                <a href="<?= url('project-form.php') ?>" class="btn btn--primary btn--small">
                    + Unggah Proyek Baru
                </a>
            </div>
        </header>

        <!-- MINI STAT RIBBON -->
        <div class="my-projects-ribbon">
            <div class="ribbon-item">
                <span>Total Karya:</span>
                <strong><?= count($proyek) ?> Proyek</strong>
            </div>
            <div class="ribbon-item">
                <span>Total Apresiasi Komunitas:</span>
                <strong style="color: #ef4444;">&#9829; <?= $total_likes ?> Likes</strong>
            </div>
        </div>

        <?php if (!$proyek): ?>
            <div class="empty" style="padding: 4rem 1.5rem; text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🚀</div>
                <h3 style="font-size: 1.4rem; color: var(--text-main); margin-bottom: .5rem;">Belum Ada Proyek yang Dipublikasikan</h3>
                <p style="color: var(--text-muted); max-width: 480px; margin: 0 auto 1.5rem; line-height: 1.6;">
                    Mulai bangun portofolio digitalmu. Publikasikan tugas kuliah, tugas akhir, side-project aplikasi, desain UI/UX, atau riset teknologi terbaikmu.
                </p>
                <a href="<?= url('project-form.php') ?>" class="btn btn--primary">
                    Mulai Unggah Proyek Pertama Anda ↗
                </a>
            </div>
        <?php else: ?>
            <div class="my-projects-grid">
                <?php foreach ($proyek as $p): ?>
                    <?php 
                    $thumb_url = url_gambar_proyek($p['gambar'], $p['tautan'] ?? null); 
                    $is_yt = !empty($p['tautan']) && (bool) ekstrak_youtube_id($p['tautan']);
                    ?>
                    <article class="my-project-card">
                        <a href="<?= url('project-detail.php?id=' . (int) $p['id']) ?>" class="my-project-card__thumb" tabindex="-1" aria-hidden="true">
                            <?php if ($thumb_url): ?>
                                <img src="<?= e($thumb_url) ?>" alt="" loading="lazy">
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
                                <?= e(mb_strimwidth($p['deskripsi'] ?? '', 0, 120, '...')) ?>
                            </p>

                            <div class="my-project-card__footer">
                                <span class="my-project-card__likes" title="<?= (int) $p['jml_like'] ?> orang menyukai proyek ini">
                                    &#9829; <?= (int) $p['jml_like'] ?> Likes
                                </span>

                                <div class="my-project-card__actions">
                                    <a href="<?= url('project-detail.php?id=' . (int) $p['id']) ?>" class="btn btn--ghost btn--small" title="Lihat detail proyek">
                                        Lihat
                                    </a>
                                    <a href="<?= url('project-form.php?id=' . (int) $p['id']) ?>" class="btn btn--ghost btn--small" title="Ubah proyek">
                                        Ubah
                                    </a>
                                    <form action="<?= url('actions/project-delete.php') ?>" method="post"
                                          data-confirm-title="Hapus proyek ini?"
                                          data-confirm-nama="<?= e($p['judul']) ?>"
                                          data-confirm="Proyek beserta gambarnya akan dihapus secara permanen dan tidak akan tampil lagi di portofolio publik Anda. Tindakan ini tidak dapat dibatalkan.">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                        <button type="submit" class="btn btn--danger btn--small" title="Hapus proyek">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
