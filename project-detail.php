<?php
require_once __DIR__ . '/includes/auth.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    redirect('explore.php');
}

$q = db()->prepare(
    'SELECT p.*, u.nama, u.nim, u.username, u.prodi, u.angkatan, u.bio, u.foto 
     FROM projects p 
     JOIN users u ON u.id = p.user_id 
     WHERE p.id = ? AND u.aktif = 1 AND u.status_verifikasi = "disetujui"'
);
$q->execute([$id]);
$proyek = $q->fetch();

if (!$proyek) {
    http_response_code(404);
    $judul_halaman = 'Proyek Tidak Ditemukan';
    require __DIR__ . '/includes/header.php';
    ?>
    <main class="page">
        <div class="container container--narrow">
            <div class="empty">
                <h2>Proyek Tidak Ditemukan</h2>
                <p>Karya yang Anda cari tidak tersedia atau pemilik akun belum terverifikasi.</p>
                <a href="<?= url('explore.php') ?>" class="btn btn--primary btn--small">Kembali ke Jelajahi</a>
            </div>
        </div>
    </main>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$adalah_pemilik = is_login() && (int) $_SESSION['user_id'] === (int) $proyek['user_id'];
$jml_like = hitung_like_proyek((int) $proyek['id']);
$sudah_like = user_sudah_like((int) $proyek['id'], $_SESSION['user_id'] ?? null);

$judul_halaman = $proyek['judul'];
require __DIR__ . '/includes/header.php';
?>
<main class="page">
    <div class="container">
        <!-- Breadcrumb / Tombol Kembali -->
        <div class="detail-nav">
            <a href="<?= url('explore.php') ?>" class="detail-back">← Kembali ke Jelajahi</a>
            <?php if ($adalah_pemilik): ?>
                <div class="detail-owner-actions">
                    <a href="<?= url('project-form.php?id=' . (int) $proyek['id']) ?>" class="btn btn--ghost btn--small">Ubah Proyek</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="detail-grid">
            <!-- Kolom Konten Utama -->
            <article class="detail-main panel">
                <header class="detail-header">
                    <div class="detail-meta detail-meta--split">
                        <div class="detail-meta__tags">
                            <span class="badge badge--kampus"><?= e($proyek['kategori']) ?></span>
                            <span class="detail-year">Tahun: <strong><?= e($proyek['tahun']) ?></strong></span>
                        </div>

                        <!-- Tombol Like Karya (KF-08) -->
                        <form action="<?= url('actions/project-like.php') ?>" method="post" class="like-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="project_id" value="<?= (int) $proyek['id'] ?>">
                            <button type="submit" class="btn-like <?= $sudah_like ? 'is-liked' : '' ?>" title="<?= $sudah_like ? 'Batal menyukai karya' : 'Sukai karya ini' ?>">
                                <span class="like-icon"><?= $sudah_like ? '♥' : '♡' ?></span>
                                <span class="like-count"><?= $jml_like ?></span>
                                <span class="like-label"><?= $sudah_like ? 'Disukai' : 'Suka' ?></span>
                            </button>
                        </form>
                    </div>
                    <h1 class="detail-title"><?= e($proyek['judul']) ?></h1>
                </header>

                <?php 
                $yt_id = ekstrak_youtube_id($proyek['tautan'] ?? null);
                $cover_img = url_gambar_proyek($proyek['gambar'], $proyek['tautan'] ?? null);
                ?>
                <?php if ($yt_id): ?>
                    <div class="video-responsive">
                        <iframe src="https://www.youtube-nocookie.com/embed/<?= e($yt_id) ?>" 
                                title="Video karya <?= e($proyek['judul']) ?>" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen></iframe>
                    </div>
                <?php elseif ($cover_img): ?>
                    <div class="detail-cover">
                        <img src="<?= e($cover_img) ?>" alt="<?= e($proyek['judul']) ?>">
                    </div>
                <?php endif; ?>

                <div class="detail-body">
                    <h2>Deskripsi Proyek</h2>
                    <div class="detail-desc">
                        <?= nl2br(e($proyek['deskripsi'])) ?>
                    </div>

                    <?php if (!empty($proyek['tautan'])): ?>
                        <div class="detail-cta">
                            <a href="<?= e($proyek['tautan']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn--primary">
                                ↗ Kunjungi Tautan / Demo Proyek
                            </a>
                            <small class="detail-link-raw"><?= e($proyek['tautan']) ?></small>
                        </div>
                    <?php endif; ?>
                </div>
            </article>

            <!-- Kolom Samping (Profil Pembuat) -->
            <aside class="detail-sidebar">
                <div class="panel author-card">
                    <h3>Tentang Pembuat</h3>
                    <div class="author-card__head">
                        <?php $foto_besar = url_foto_profil($proyek['foto'] ?? null); ?>
                        <?php if ($foto_besar): ?>
                            <button type="button" class="avatar-zoom" data-zoom-src="<?= e($foto_besar) ?>" data-zoom-nama="<?= e($proyek['nama']) ?>" aria-label="Perbesar foto profil <?= e($proyek['nama']) ?>" title="Klik untuk memperbesar">
                                <?= render_avatar($proyek['foto'] ?? null, $proyek['nama'], 'avatar--lg') ?>
                            </button>
                        <?php else: ?>
                            <?= render_avatar($proyek['foto'] ?? null, $proyek['nama'], 'avatar--lg') ?>
                        <?php endif; ?>
                        <div class="author-card__who">
                            <a href="<?= url('profile.php?u=' . urlencode($proyek['username'])) ?>" class="author-card__name">
                                <?= e($proyek['nama']) ?>
                            </a>
                            <p class="author-card__prodi">
                                <?= $proyek['nim'] ? 'NIM ' . e($proyek['nim']) . '<br>' : '' ?>
                                <?= e($proyek['prodi'] ?: 'Teknologi Informasi Polnes') ?>
                            </p>
                            <?php if ($proyek['angkatan']): ?>
                                <small class="author-card__year">Angkatan <?= e($proyek['angkatan']) ?></small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (!empty($proyek['bio'])): ?>
                        <p class="author-card__bio"><?= nl2br(e($proyek['bio'])) ?></p>
                    <?php endif; ?>

                    <div class="author-card__action">
                        <a href="<?= url('profile.php?u=' . urlencode($proyek['username'])) ?>" class="btn btn--ghost btn--small btn--block">
                            Lihat Profil Lengkap
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
