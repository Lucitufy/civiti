<?php
$judul_halaman = 'Portofolio Digital Mahasiswa TI';
require __DIR__ . '/includes/header.php';

// 6 karya terbaru beserta detail pembuat dan metrik
$karya = db()->query(
    'SELECT p.id, p.judul, p.kategori, p.deskripsi, p.tautan, p.gambar, p.tahun, 
            u.nama, u.username, u.prodi, u.nim, u.foto
     FROM projects p JOIN users u ON u.id = p.user_id
     WHERE u.aktif = 1 AND u.status_verifikasi = "disetujui"
     ORDER BY p.created_at DESC LIMIT 6'
)->fetchAll();

// Angka ringkas untuk strip statistik di hero
$stat_mhs = (int) db()->query('SELECT COUNT(*) FROM users WHERE role = "mahasiswa" AND aktif = 1 AND status_verifikasi = "disetujui"')->fetchColumn();
$stat_karya = (int) db()->query('SELECT COUNT(*) FROM projects p JOIN users u ON u.id = p.user_id WHERE u.aktif = 1 AND u.status_verifikasi = "disetujui"')->fetchColumn();
$stat_prestasi = (int) db()->query('SELECT COUNT(*) FROM achievements WHERE status_verifikasi = "terverifikasi"')->fetchColumn();

// Kategori & Icon untuk Category Bar
$kategori_list = daftar_kategori();
$cat_icons = [
    'Web' => '🌐',
    'Mobile' => '📱',
    'UI/UX' => '🎨',
    'Fotografi/Videografi' => '🎬',
    'Jaringan' => '🔒',
    'Data' => '📊',
    'IoT' => '⚡',
    'Lainnya' => '💡',
];
?>
<main>
    <!-- HERO SECTION GEN Z & PROFESSIONAL -->
    <section class="hero">
        <div class="container hero__grid">
            <div>
                <div class="hero__badge">
                    <span class="badge-pulse"></span>
                    <span>Jurusan Teknologi Informasi POLNES &bull; Etalase Portofolio &amp; Prestasi</span>
                </div>
                
                <h1 class="hero__title">
                    Karyamu layak diakui.<br>
                    <span class="hero__title-highlight">Bukan sekadar tersimpan di drive.</span>
                </h1>
                
                <p class="hero__lead-genz">
                    CIVITI mengurasi proyek, sertifikat kompetensi, dan prestasi mahasiswa TI Polnes dalam satu portofolio digital yang terverifikasi, estetik, dan siap dipresentasikan ke industri.
                </p>
                
                <div class="hero__actions">
                    <?php if (!is_login()): ?>
                        <a href="<?= url('register.php') ?>" class="btn btn--primary btn--hero">
                            <span>Mulai Buat Portofolio</span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
                        </a>
                        <a href="<?= url('explore.php') ?>" class="btn btn--ghost btn--hero">
                            <span>Jelajahi Galeri Karya</span>
                            <span>⚡</span>
                        </a>
                    <?php else: ?>
                        <a href="<?= url('dashboard.php') ?>" class="btn btn--primary btn--hero">
                            <span>Buka Dashboard Saya</span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </a>
                        <a href="<?= url('project-form.php') ?>" class="btn btn--ghost btn--hero">
                            <span>+ Unggah Karya Baru</span>
                        </a>
                    <?php endif; ?>
                </div>
                
                <dl class="hero__metrics">
                    <div class="metric-item">
                        <dd><?= number_format($stat_mhs) ?>+</dd>
                        <dt>Mahasiswa Aktif</dt>
                    </div>
                    <div class="metric-divider" aria-hidden="true"></div>
                    <div class="metric-item">
                        <dd><?= number_format($stat_karya) ?>+</dd>
                        <dt>Karya Terpublikasi</dt>
                    </div>
                    <div class="metric-divider" aria-hidden="true"></div>
                    <div class="metric-item">
                        <dd><?= number_format($stat_prestasi) ?>+</dd>
                        <dt>Prestasi Terverifikasi</dt>
                    </div>
                </dl>
            </div>
            
            <!-- Bento Profile Mockup Card -->
            <div class="hero__bento-preview" aria-label="Simulasi Tampilan Portofolio Mahasiswa">
                <div class="mockup-card">
                    <div class="mockup-card__status">
                        <span class="status-indicator">
                            <span class="status-indicator__dot"></span>
                            Siap Magang &amp; Kolaborasi
                        </span>
                        <span class="mockup-pill-dept">POLNES &bull; TI</span>
                    </div>

                    <div class="mockup-profile">
                        <div class="mockup-profile__avatar">BA</div>
                        <div class="mockup-profile__details">
                            <div class="mockup-profile__name-row">
                                <strong>Bagas Adhek Aryanto</strong>
                                <span class="verified-icon" title="Mahasiswa Terverifikasi" aria-label="Terverifikasi">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                </span>
                            </div>
                            <span class="mockup-profile__prodi">Teknologi Rekayasa Komputer (D4) &bull; 2023</span>
                        </div>
                    </div>

                    <div class="mockup-chips">
                        <span class="chip">#FullstackWeb</span>
                        <span class="chip">#FlutterMobile</span>
                        <span class="chip">#IoTSystems</span>
                        <span class="chip">#UIUX</span>
                    </div>

                    <div class="mockup-project">
                        <div class="mockup-project__cover">
                            <span class="mockup-play-badge">▶ Video Demo YouTube</span>
                        </div>
                        <div class="mockup-project__info">
                            <div class="mockup-project__badge-row">
                                <span class="mockup-tag">IoT &bull; Smart Campus</span>
                                <span class="mockup-likes">&#9829; 48 Likes</span>
                            </div>
                            <strong class="mockup-project__title">Smart Lab Monitoring &amp; Energy Control</strong>
                            <p class="mockup-project__desc">Sistem monitoring daya perangkat lab real-time berbasis ESP32, MQTT broker, dan dashboard interaktif.</p>
                        </div>
                    </div>

                    <div class="mockup-ach-strip">
                        <span class="ach-trophy">🏆</span>
                        <div class="mockup-ach-info">
                            <strong>Juara 1 Lomba Inovasi PusBI Kaltim</strong>
                            <small>Tervalidasi resmi oleh Admin Jurusan TI</small>
                        </div>
                    </div>

                    <div class="mockup-card__footer">
                        <span>✦ Standar Portofolio Industri &bull; Ekspor CV PDF 1-Klik</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HORIZONTAL QUICK CATEGORY STRIP -->
    <section class="cat-strip" aria-label="Filter Kategori Cepat">
        <div class="container">
            <div class="cat-strip__inner">
                <span class="cat-strip__label">Eksplorasi Bidang:</span>
                <div class="cat-strip__scroll">
                    <a href="<?= url('explore.php') ?>" class="cat-pill is-active">
                        <span>✨</span>
                        <span>Semua Karya</span>
                    </a>
                    <?php foreach ($kategori_list as $kat): ?>
                        <a href="<?= url('explore.php?kategori=' . urlencode($kat)) ?>" class="cat-pill">
                            <span><?= $cat_icons[$kat] ?? '📁' ?></span>
                            <span><?= e($kat) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION KARYA TERBARU MAHASISWA -->
    <section class="section section--tint">
        <div class="container">
            <div class="section-head--between">
                <div>
                    <span class="section-tag">✦ GALERI KARYA TERBARU</span>
                    <h2 style="font-size: clamp(1.8rem, 3.5vw, 2.3rem); margin: 0;">Eksplorasi Karya Mahasiswa</h2>
                    <p style="color: var(--text-muted); margin-top: .4rem; font-size: 1rem;">Proyek perangkat lunak, sistem cerdas, dan desain multimedia yang baru dipublikasikan.</p>
                </div>
                <a href="<?= url('explore.php') ?>" class="btn btn--ghost btn--small">
                    Jelajahi Semua Karya &rarr;
                </a>
            </div>

            <?php if (!$karya): ?>
                <div class="empty">
                    <p>Belum ada karya yang dipublikasikan.</p>
                    <a href="<?= is_login() ? url('project-form.php') : url('register.php') ?>" class="btn btn--primary">Jadi yang pertama mengunggah</a>
                </div>
            <?php else: ?>
                <div class="works-bento-grid">
                    <?php foreach ($karya as $k): ?>
                        <?php 
                        $thumb_url = url_gambar_proyek($k['gambar'], $k['tautan'] ?? null); 
                        $is_yt = !empty($k['tautan']) && (bool) ekstrak_youtube_id($k['tautan']);
                        $likes = hitung_like_proyek((int) $k['id']);
                        ?>
                        <article class="work-bento-card">
                            <a href="<?= url('project-detail.php?id=' . (int) $k['id']) ?>" class="work-bento-card__thumb" tabindex="-1" aria-hidden="true">
                                <?php if ($thumb_url): ?>
                                    <img src="<?= e($thumb_url) ?>" alt="" loading="lazy">
                                <?php else: ?>
                                    <div class="work-bento-card__ph"><?= e($k['kategori']) ?></div>
                                <?php endif; ?>

                                <div class="work-bento-card__badges">
                                    <span class="card-pill-cat"><?= e($k['kategori']) ?></span>
                                    <span class="card-pill-year"><?= e($k['tahun']) ?></span>
                                </div>

                                <?php if ($is_yt): ?>
                                    <span class="work-bento-card__yt-badge">▶ Video Demo</span>
                                <?php endif; ?>
                            </a>

                            <div class="work-bento-card__body">
                                <h3>
                                    <a href="<?= url('project-detail.php?id=' . (int) $k['id']) ?>" class="work-bento-card__title">
                                        <?= e($k['judul']) ?>
                                    </a>
                                </h3>
                                <p class="work-bento-card__desc">
                                    <?= e(mb_strimwidth($k['deskripsi'], 0, 130, '...')) ?>
                                </p>

                                <div class="work-bento-card__footer">
                                    <a href="<?= url('profile.php?u=' . urlencode($k['username'])) ?>" class="work-bento-card__author" title="Lihat profil <?= e($k['nama']) ?>">
                                        <?= render_avatar($k['foto'] ?? null, $k['nama'], 'avatar--sm') ?>
                                        <div class="work-bento-card__author-info">
                                            <strong><?= e($k['nama']) ?></strong>
                                            <small><?= e($k['prodi'] ?: 'Mahasiswa TI') ?></small>
                                        </div>
                                    </a>
                                    <span class="work-bento-card__like" title="<?= $likes ?> orang menyukai karya ini">
                                        &#9829; <?= $likes ?>
                                    </span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- SECTION BENTO GRID: MENGAPA CIVITI -->
    <section class="section">
        <div class="container">
            <div style="text-align: center; max-width: 640px; margin: 0 auto 3rem;">
                <span class="section-tag">✦ KEUNGGULAN PLATFORM</span>
                <h2 style="font-size: clamp(1.8rem, 3.5vw, 2.4rem); letter-spacing: -0.02em; margin: 0;">
                    Dibangun Khusus untuk Ekosistem Mahasiswa TI
                </h2>
                <p style="color: var(--text-muted); margin-top: .6rem; font-size: 1.05rem; line-height: 1.55;">
                    Dari proyek perkuliahan, riset mandiri, hingga sertifikasi lomba—semua terorganisasi rapi dalam rekam jejak digital yang terverifikasi.
                </p>
            </div>

            <div class="bento-features">
                <!-- Card 1: Span 2 Multi-Format -->
                <div class="bento-box bento-box--span2">
                    <div class="bento-box__top">
                        <span class="bento-box__tag">Showcase Multi-Format</span>
                        <h3>Pamerkan Karya Lebih dari Sekadar Screenshot</h3>
                        <p>Hubungkan video demonstrasi YouTube, repositori kode GitHub, hingga tautan live demo aplikasi yang aktif. Dosen penguji dan mitra industri dapat langsung menguji karyamu secara transparan.</p>
                    </div>
                    <div class="bento-box__chips">
                        <span class="bento-chip">🚀 Live Demo URL</span>
                        <span class="bento-chip">🎬 YouTube Auto-Preview</span>
                        <span class="bento-chip">💻 GitHub Repo</span>
                        <span class="bento-chip">📱 Mobile &amp; Web</span>
                        <span class="bento-chip">⚡ IoT Hardware</span>
                    </div>
                </div>

                <!-- Card 2: Validasi Akademik Resmi -->
                <div class="bento-box">
                    <div class="bento-box__top">
                        <span class="bento-box__tag">Kredibilitas Terjamin</span>
                        <h3>Rekam Jejak Tervalidasi Resmi</h3>
                        <p>Setiap sertifikat kompetensi dan prestasi lomba ditinjau dan divalidasi langsung oleh Admin Jurusan TI Polnes.</p>
                    </div>
                    <div>
                        <span class="bento-badge-callout">
                            🛡️ Terverifikasi Admin Jurusan
                        </span>
                    </div>
                </div>

                <!-- Card 3: 1-Click PDF Resume -->
                <div class="bento-box">
                    <div class="bento-box__top">
                        <span class="bento-box__tag">Siap Magang &amp; Kerja</span>
                        <h3>Cetak PDF Portofolio Instan</h3>
                        <p>Ekspor seluruh biodata, portofolio karya, dan riwayat prestasimu menjadi dokumen PDF rapi 1-halaman dalam sekali klik.</p>
                    </div>
                    <div>
                        <span class="bento-badge-callout" style="background: var(--accent-amber-soft); color: var(--accent-amber); border-color: rgba(232, 138, 37, 0.2);">
                            📄 Format ATS &amp; Industri Friendly
                        </span>
                    </div>
                </div>

                <!-- Card 4: Span 2 Sinergi 4 Prodi -->
                <div class="bento-box bento-box--span2">
                    <div class="bento-box__top">
                        <span class="bento-box__tag">Ekosistem Kampus</span>
                        <h3>Sinergi 4 Program Studi Teknologi Informasi</h3>
                        <p>Wadah kolaborasi interaktif yang menyatukan seluruh mahasiswa dari berbagai bidang keahlian di lingkungan Jurusan TI Politeknik Negeri Samarinda.</p>
                    </div>
                    <div class="bento-box__chips">
                        <span class="bento-chip">🎓 D4 Teknik Informatika Multimedia</span>
                        <span class="bento-chip">🎓 D4 Teknologi Rekayasa Komputer</span>
                        <span class="bento-chip">🎓 D3 Teknik Informatika</span>
                        <span class="bento-chip">🎓 D3 Teknik Komputer</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION CTA BANNER PENUTUP -->
    <section class="section section--cta">
        <div class="container">
            <div class="cta-banner">
                <div class="cta-banner__content">
                    <span class="cta-banner__tag">✦ GABUNG SEKARANG</span>
                    <h2>Karyamu Adalah Portofolio Masa Depanmu.</h2>
                    <p>Bergabunglah bersama ratusan mahasiswa TI Polnes lainnya. Publikasikan karyamu, validasi prestasimu, dan jadilah talenta teknologi yang siap direkrut industri.</p>
                </div>
                <div class="cta-banner__actions">
                    <?php if (!is_login()): ?>
                        <a href="<?= url('register.php') ?>" class="btn--cta-primary">
                            Daftar Akun Mahasiswa ↗
                        </a>
                        <a href="<?= url('login.php') ?>" class="btn--cta-ghost">
                            Sudah Punya Akun? Masuk
                        </a>
                    <?php else: ?>
                        <a href="<?= url('project-form.php') ?>" class="btn--cta-primary">
                            + Unggah Proyek Baru ↗
                        </a>
                        <a href="<?= url('dashboard.php') ?>" class="btn--cta-ghost">
                            Buka Dashboard Saya
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
