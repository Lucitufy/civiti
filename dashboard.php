<?php
require_once __DIR__ . '/includes/auth.php';
require_login();                                   // harus SEBELUM header.php

$id = (int) $_SESSION['user_id'];

// Data lengkap pengguna
$q = db()->prepare('SELECT id, nama, username, nim, prodi, angkatan, bio, foto, role, status_verifikasi, created_at FROM users WHERE id = ?');
$q->execute([$id]);
$user = $q->fetch();
if (!$user) { redirect('logout.php'); }            // akun sudah tidak ada

// Statistik utama
$q = db()->prepare('SELECT COUNT(*) FROM projects WHERE user_id = ?');
$q->execute([$id]);
$jml_proyek = (int) $q->fetchColumn();

$q = db()->prepare('SELECT COUNT(*) FROM achievements WHERE user_id = ?');
$q->execute([$id]);
$jml_prestasi = (int) $q->fetchColumn();

// Total apresiasi (likes) yang diterima oleh seluruh proyek mahasiswa ini
$q = db()->prepare('SELECT COUNT(*) FROM project_likes pl JOIN projects p ON p.id = pl.project_id WHERE p.user_id = ?');
$q->execute([$id]);
$jml_likes = (int) $q->fetchColumn();

// 4 proyek terbaru beserta thumbnail & detail
$q = db()->prepare('SELECT p.id, p.judul, p.kategori, p.deskripsi, p.gambar, p.tautan, p.tahun 
                    FROM projects p 
                    WHERE p.user_id = ? 
                    ORDER BY p.created_at DESC LIMIT 4');
$q->execute([$id]);
$proyek_terbaru = $q->fetchAll();

// 4 prestasi terbaru beserta status verifikasinya
$q = db()->prepare('SELECT id, judul, penyelenggara, tingkat, tahun, sertifikat, status_verifikasi 
                    FROM achievements 
                    WHERE user_id = ? 
                    ORDER BY tahun DESC, created_at DESC LIMIT 4');
$q->execute([$id]);
$prestasi_terbaru = $q->fetchAll();

// Kelengkapan profil
$cek = [
    'Foto profil'           => !empty($user['foto']),
    'Nomor Induk Mahasiswa' => !empty($user['nim']),
    'Program studi'         => !empty($user['prodi']),
    'Angkatan'              => !empty($user['angkatan']),
    'Bio singkat'           => !empty($user['bio']),
    'Minimal satu proyek'   => $jml_proyek > 0,
    'Minimal satu prestasi' => $jml_prestasi > 0,
];
$persen = (int) round(count(array_filter($cek)) / count($cek) * 100);
$kurang = array_keys(array_filter($cek, function ($ok) { return !$ok; }));

$public_url = url('profile.php?u=' . urlencode($user['username']));

$judul_halaman = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<main class="page">
    <div class="container">
        <!-- BENTO IDENTITY HEADER -->
        <header class="dash-header-bento">
            <div class="dash-header-bento__profile">
                <div class="dash-header-bento__avatar-wrap">
                    <?php $foto_besar = url_foto_profil($user['foto'] ?? null); ?>
                    <?php if ($foto_besar): ?>
                        <button type="button" class="avatar-zoom" data-zoom-src="<?= e($foto_besar) ?>" data-zoom-nama="<?= e($user['nama']) ?>" aria-label="Perbesar foto profil <?= e($user['nama']) ?>" title="Klik untuk memperbesar">
                            <?= render_avatar($user['foto'] ?? null, $user['nama'], 'avatar--lg') ?>
                        </button>
                    <?php else: ?>
                        <?= render_avatar($user['foto'] ?? null, $user['nama'], 'avatar--lg') ?>
                    <?php endif; ?>
                    <a href="<?= url('edit-profile.php') ?>" class="dash-header-bento__edit-avatar" title="Ganti foto profil" aria-label="Ganti foto profil">
                        📷
                    </a>
                </div>

                <div class="dash-header-bento__info">
                    <div class="dash-header-bento__title-row">
                        <h1><?= e($user['nama']) ?></h1>
                        <?php if ($user['role'] === 'admin'): ?>
                            <span class="badge badge--admin">👑 Admin</span>
                        <?php endif; ?>

                        <?php if ($user['status_verifikasi'] === 'disetujui'): ?>
                            <span class="badge-verified-pill" title="Status: Disetujui Admin Jurusan">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                <span>Terverifikasi POLNES</span>
                            </span>
                        <?php else: ?>
                            <span class="badge-pending-pill" title="Status: Menunggu verifikasi berkas">
                                ⏳ Verifikasi Diproses
                            </span>
                        <?php endif; ?>
                    </div>

                    <p class="dash-header-bento__meta">
                        <?= $user['nim'] ? 'NIM ' . e($user['nim']) . ' &bull; ' : '' ?>
                        <?= e($user['prodi'] ?: 'Program studi belum diisi') ?>
                        <?= $user['angkatan'] ? ' &bull; Angkatan ' . e($user['angkatan']) : '' ?>
                    </p>

                    <?php if (!empty($user['bio'])): ?>
                        <p class="dash-header-bento__bio"><?= e($user['bio']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="dash-header-bento__actions">
                <a href="<?= e($public_url) ?>" class="btn btn--primary btn--small">
                    <span>Lihat Profil Publik</span>
                    <span>↗</span>
                </a>
                <a href="<?= url('edit-profile.php') ?>" class="btn btn--ghost btn--small">
                    <span>Edit Profil</span>
                    <span>✏️</span>
                </a>
                <a href="<?= e($public_url) ?>#cetak" onclick="window.open('<?= e($public_url) ?>', '_blank');" class="btn btn--ghost btn--small print-btn" title="Buka profil dan cetak PDF">
                    <span>Cetak PDF</span>
                    <span>📄</span>
                </a>
            </div>
        </header>

        <!-- NOTICE STATUS VERIFIKASI (JIKA BELUM DISETUJUI) -->
        <?php if ($user['status_verifikasi'] !== 'disetujui'): ?>
            <div class="notice notice--warn" style="margin-bottom: 1.75rem;">
                <p>
                    <strong>Pemberitahuan Akun:</strong> Akun Anda sedang dalam proses peninjauan oleh Tim Admin Jurusan TI Polnes. Anda tetap dapat melengkapi biodata, mengunggah karya, dan mencatat prestasi.
                </p>
            </div>
        <?php endif; ?>

        <?php if ($user['role'] === 'admin'): ?>
            <div class="notice notice--info" style="margin-bottom: 1.75rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: .75rem;">
                <p style="margin: 0;">
                    <strong>Mode Administrator:</strong> Anda memiliki akses pengelolaan seluruh akun mahasiswa, kurasi karya, dan verifikasi sertifikat prestasi.
                </p>
                <a href="<?= url('admin/dashboard.php') ?>" class="btn btn--small btn--primary">
                    Buka Panel Admin Jurusan &rarr;
                </a>
            </div>
        <?php endif; ?>

        <!-- QUICK ACTION BAR -->
        <div class="dash-quick-bar">
            <a href="<?= url('project-form.php') ?>" class="btn btn--primary btn--small">
                <span>+ Unggah Proyek Baru</span>
            </a>
            <a href="<?= url('achievements.php') ?>" class="btn btn--ghost btn--small">
                <span>+ Tambah Prestasi &amp; Lomba</span>
            </a>
            <a href="<?= url('my-projects.php') ?>" class="btn btn--ghost btn--small">
                <span>Kelola Galeri Proyek</span>
            </a>
        </div>

        <!-- 4-STAT BENTO GRID -->
        <div class="dash-stats-grid">
            <!-- Stat 1: Proyek -->
            <a href="<?= url('my-projects.php') ?>" class="dash-stat-card">
                <div>
                    <div class="dash-stat-card__head">
                        <span class="dash-stat-card__label">Karya Portofolio</span>
                        <div class="dash-stat-card__icon">🚀</div>
                    </div>
                    <div class="dash-stat-card__num"><?= $jml_proyek ?></div>
                    <div class="dash-stat-card__sub">Proyek terpublikasi</div>
                </div>
                <div class="dash-stat-card__footer">
                    <span>Buka galeri proyek</span>
                    <span>&rarr;</span>
                </div>
            </a>

            <!-- Stat 2: Prestasi -->
            <a href="<?= url('achievements.php') ?>" class="dash-stat-card">
                <div>
                    <div class="dash-stat-card__head">
                        <span class="dash-stat-card__label">Prestasi &amp; Lomba</span>
                        <div class="dash-stat-card__icon dash-stat-card__icon--amber">🏆</div>
                    </div>
                    <div class="dash-stat-card__num"><?= $jml_prestasi ?></div>
                    <div class="dash-stat-card__sub">Rekam jejak terdata</div>
                </div>
                <div class="dash-stat-card__footer">
                    <span>Kelola prestasi</span>
                    <span>&rarr;</span>
                </div>
            </a>

            <!-- Stat 3: Likes / Kudos Diterima -->
            <div class="dash-stat-card">
                <div>
                    <div class="dash-stat-card__head">
                        <span class="dash-stat-card__label">Apresiasi Komunitas</span>
                        <div class="dash-stat-card__icon dash-stat-card__icon--heart">&#9829;</div>
                    </div>
                    <div class="dash-stat-card__num"><?= $jml_likes ?></div>
                    <div class="dash-stat-card__sub">Total likes karya Anda</div>
                </div>
                <div class="dash-stat-card__footer" style="color: var(--text-muted);">
                    <span>Dukungan mahasiswa TI</span>
                    <span>✨</span>
                </div>
            </div>

            <!-- Stat 4: Kelengkapan Profil -->
            <div class="dash-stat-card dash-stat-card--progress">
                <div>
                    <div class="dash-stat-card__head">
                        <span class="dash-stat-card__label">Kelengkapan Profil</span>
                        <span style="font-weight: 800; font-size: 1.15rem; color: var(--brand-blue);"><?= $persen ?>%</span>
                    </div>
                    <div class="bar" style="margin: .75rem 0 .5rem;" role="progressbar" aria-valuenow="<?= $persen ?>" aria-valuemin="0" aria-valuemax="100">
                        <span style="width: <?= $persen ?>%"></span>
                    </div>
                    <div class="dash-stat-card__sub">
                        <?php if ($kurang): ?>
                            Belum diisi: <strong><?= e(implode(', ', array_slice($kurang, 0, 2))) ?><?= count($kurang) > 2 ? ' +' . (count($kurang) - 2) : '' ?></strong>
                        <?php else: ?>
                            🎉 Profil Anda sudah lengkap dan prima!
                        <?php endif; ?>
                    </div>
                </div>
                <div class="dash-stat-card__footer">
                    <a href="<?= url('edit-profile.php') ?>" style="color: inherit; text-decoration: none;">
                        <?= $kurang ? 'Lengkapi profil Anda &rarr;' : 'Perbarui data &rarr;' ?>
                    </a>
                </div>
            </div>
        </div>

        <!-- 2-COLUMN BENTO GRID: RECENT PROJECTS & RECENT ACHIEVEMENTS -->
        <div class="dash-bento-grid">
            <!-- Panel Proyek Terbaru -->
            <section class="dash-panel">
                <div class="dash-panel__head">
                    <h2>Karya Terbaru</h2>
                    <a href="<?= url('my-projects.php') ?>" class="dash-panel__link">Lihat semua (<?= $jml_proyek ?>) &rarr;</a>
                </div>

                <?php if (!$proyek_terbaru): ?>
                    <div class="empty" style="padding: 2.5rem 1rem; margin: auto 0;">
                        <p>Anda belum mempublikasikan karya proyek.</p>
                        <a href="<?= url('project-form.php') ?>" class="btn btn--primary btn--small">+ Tambah Proyek Pertama</a>
                    </div>
                <?php else: ?>
                    <ul class="dash-item-list">
                        <?php foreach ($proyek_terbaru as $p): ?>
                            <?php $thumb_url = url_gambar_proyek($p['gambar'], $p['tautan'] ?? null); ?>
                            <li class="dash-item">
                                <div class="dash-item__main">
                                    <div class="dash-item__thumb">
                                        <?php if ($thumb_url): ?>
                                            <img src="<?= e($thumb_url) ?>" alt="" loading="lazy">
                                        <?php else: ?>
                                            <span><?= e(mb_substr($p['kategori'], 0, 3)) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="dash-item__info">
                                        <strong><?= e($p['judul']) ?></strong>
                                        <small><?= e($p['kategori']) ?> &bull; Tahun <?= e($p['tahun']) ?></small>
                                    </div>
                                </div>
                                <div class="dash-item__actions">
                                    <a href="<?= url('project-detail.php?id=' . (int) $p['id']) ?>" class="btn btn--ghost btn--small" title="Lihat detail">
                                        Lihat
                                    </a>
                                    <a href="<?= url('project-form.php?id=' . (int) $p['id']) ?>" class="btn btn--ghost btn--small" title="Ubah proyek">
                                        Ubah
                                    </a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>

            <!-- Panel Prestasi Terbaru -->
            <section class="dash-panel">
                <div class="dash-panel__head">
                    <h2>Prestasi &amp; Sertifikasi</h2>
                    <a href="<?= url('achievements.php') ?>" class="dash-panel__link">Lihat semua (<?= $jml_prestasi ?>) &rarr;</a>
                </div>

                <?php if (!$prestasi_terbaru): ?>
                    <div class="empty" style="padding: 2.5rem 1rem; margin: auto 0;">
                        <p>Anda belum mencatatkan prestasi atau kompetisi.</p>
                        <a href="<?= url('achievements.php') ?>" class="btn btn--primary btn--small">+ Tambah Prestasi Pertama</a>
                    </div>
                <?php else: ?>
                    <ul class="dash-item-list">
                        <?php foreach ($prestasi_terbaru as $ach): ?>
                            <li class="dash-item">
                                <div class="dash-item__main">
                                    <div class="dash-item__thumb" style="background: linear-gradient(135deg, #e88a25, #f59e0b); font-size: 1.1rem;">
                                        🏆
                                    </div>
                                    <div class="dash-item__info">
                                        <strong><?= e($ach['judul']) ?></strong>
                                        <small>
                                            <span class="badge badge--<?= e($ach['tingkat']) ?>"><?= e(ucfirst($ach['tingkat'])) ?></span>
                                            &bull; <?= e($ach['tahun']) ?>
                                            <?php if ($ach['status_verifikasi'] === 'terverifikasi'): ?>
                                                &bull; <span style="color: #10b981; font-weight: 600;">✓ Sah</span>
                                            <?php else: ?>
                                                &bull; <span style="color: #f59e0b; font-weight: 600;">⏳ Proses</span>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                </div>
                                <div class="dash-item__actions">
                                    <a href="<?= url('achievements.php') ?>" class="btn btn--ghost btn--small">
                                        Kelola
                                    </a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>

        <!-- QUICK SHARE STRIP -->
        <div class="dash-share-strip">
            <div class="dash-share-strip__text">
                <span class="dash-share-strip__icon">🌐</span>
                <div>
                    <strong>Tautan Portofolio Publik Anda</strong>
                    <small>Bagikan link ini di CV, LinkedIn, atau surat lamaran magang Anda.</small>
                </div>
            </div>
            <div class="dash-share-strip__box">
                <span class="dash-share-strip__url" id="publicUrlText"><?= e($public_url) ?></span>
                <button type="button" class="btn btn--primary btn--small" id="btnCopyUrl" title="Salin ke papan klip">
                    Salin Link 📋
                </button>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var btn = document.getElementById("btnCopyUrl");
    var urlText = document.getElementById("publicUrlText");
    if (btn && urlText) {
        btn.addEventListener("click", function () {
            var text = urlText.textContent.trim();
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(function () {
                    var oldText = btn.textContent;
                    btn.textContent = "Tersalin! ✓";
                    btn.style.background = "#10b981";
                    setTimeout(function () {
                        btn.textContent = oldText;
                        btn.style.background = "";
                    }, 2000);
                });
            } else {
                // Fallback selection
                var range = document.createRange();
                range.selectNodeContents(urlText);
                var sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(range);
                document.execCommand("copy");
                alert("Tautan portofolio telah disalin ke clipboard!");
            }
        });
    }
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
