<?php
require_once __DIR__ . '/includes/auth.php';

$judul_halaman = 'Tentang CIVITI';
require __DIR__ . '/includes/header.php';
?>
<main class="page">
    <div class="container">
        <!-- HERO SECTION ABOUT -->
        <header class="about-hero">
            <img src="<?= url('assets/img/logo.png') ?>" alt="Logo CIVITI" class="about-hero__logo">
            
            <div class="hero__badge">
                <span class="badge-pulse"></span>
                <span>Jurusan Teknologi Informasi POLNES &bull; Profil &amp; Visi Platform</span>
            </div>

            <h1 class="about-hero__title">
                Pusat Etalase &amp; Kurasi Talenta<br>
                <span class="hero__title-highlight">Teknologi Informasi POLNES</span>
            </h1>

            <p class="about-hero__lead">
                CIVITI (Civilization &amp; Information Technology) adalah ekosistem digital untuk mendokumentasikan, memvalidasi, dan memamerkan karya inovatif serta capaian prestasi mahasiswa Jurusan Teknologi Informasi Politeknik Negeri Samarinda.
            </p>

            <div class="about-tags-row">
                <span class="about-tag">#PendidikanVokasi</span>
                <span class="about-tag">#PortofolioTerverifikasi</span>
                <span class="about-tag">#4ProgramStudi</span>
                <span class="about-tag">#SiapKerja</span>
                <span class="about-tag">#PolnesSamarinda</span>
            </div>
        </header>

        <!-- BENTO SPLIT: LATAR BELAKANG & SOLUSI -->
        <section class="about-bento-split">
            <div class="about-bento-card">
                <div>
                    <span class="about-bento-tag">✦ LATAR BELAKANG</span>
                    <h2>Mengapa CIVITI Diciptakan?</h2>
                    <p>
                        Selama ini, hasil kreasi aplikasi, riset teknologi, dan sertifikat prestasi mahasiswa sering kali tersimpan terpisah di Google Drive pribadi, media sosial, atau CV statis yang sulit dibuktikan keabsahannya. Dosen, pembimbing, dan mitra industri membutuhkan satu pintu masuk yang kredibel untuk melihat portofolio nyata mahasiswa.
                    </p>
                </div>
                <div class="about-bento-callout">
                    <span>💡</span>
                    <span>Menghilangkan sekat data dan menyatukan karya mahasiswa dalam satu repositori terstandarisasi.</span>
                </div>
            </div>

            <div class="about-bento-card about-bento-card--accent">
                <div>
                    <span class="about-bento-tag about-bento-tag--amber">✦ SOLUSI &amp; KREDIBILITAS</span>
                    <h2>Repositori Terpusat &amp; Terpercaya</h2>
                    <p>
                        CIVITI hadir sebagai <em>single source of truth</em> yang mengintegrasikan proyek kode, media digital, dan rekam jejak kompetisi. Setiap akun mahasiswa dan sertifikat yang diunggah divalidasi langsung oleh Admin Jurusan melalui pencocokan data akademik resmi kampus.
                    </p>
                </div>
                <div class="about-bento-callout">
                    <span>🛡️</span>
                    <span>100% Terverifikasi resmi dengan jaminan privasi data sertifikat mahasiswa.</span>
                </div>
            </div>
        </section>

        <!-- 4 PROGRAM STUDI TI POLNES -->
        <section class="section section--tint" style="border-radius: 24px; padding: clamp(2rem, 5vw, 3.5rem) clamp(1.25rem, 4vw, 2.5rem); margin-bottom: 3.5rem;">
            <div style="text-align: center; max-width: 680px; margin: 0 auto 2.5rem;">
                <span class="section-tag">✦ EKOSISTEM PENDIDIKAN VOKASI</span>
                <h2 style="font-size: clamp(1.8rem, 3.5vw, 2.3rem); margin: 0 0 .5rem;">4 Program Studi Unggulan</h2>
                <p style="color: var(--text-muted); font-size: 1rem; margin: 0;">CIVITI mewadahi talenta dan lulusan dari seluruh program studi di bawah Jurusan Teknologi Informasi Polnes.</p>
            </div>

            <div class="prodi-grid-modern">
                <!-- TIM -->
                <div class="prodi-card-modern">
                    <div>
                        <div class="prodi-card-modern__head">
                            <div class="prodi-card-modern__icon">🎬</div>
                            <span class="prodi-card-modern__badge">Sarjana Terapan (D4)</span>
                        </div>
                        <h3>Teknik Informatika Multimedia</h3>
                        <p>Fokus pada pengembangan aplikasi interaktif, antarmuka pengguna (UI/UX), animasi digital, media visual, game development, dan sistem informasi multimedia modern.</p>
                    </div>
                    <div class="prodi-card-modern__chips">
                        <span class="prodi-chip">#UIUX</span>
                        <span class="prodi-chip">#GameDev</span>
                        <span class="prodi-chip">#MotionDesign</span>
                        <span class="prodi-chip">#InteractiveApp</span>
                    </div>
                </div>

                <!-- TRK -->
                <div class="prodi-card-modern">
                    <div>
                        <div class="prodi-card-modern__head">
                            <div class="prodi-card-modern__icon">⚡</div>
                            <span class="prodi-card-modern__badge">Sarjana Terapan (D4)</span>
                        </div>
                        <h3>Teknologi Rekayasa Komputer</h3>
                        <p>Fokus pada integrasi rekayasa perangkat keras dan lunak, sistem tertanam (embedded systems), Internet of Things (IoT), robotika cerdas, dan automasi industri.</p>
                    </div>
                    <div class="prodi-card-modern__chips">
                        <span class="prodi-chip">#IoT</span>
                        <span class="prodi-chip">#EmbeddedSystem</span>
                        <span class="prodi-chip">#Robotics</span>
                        <span class="prodi-chip">#HardwareDesign</span>
                    </div>
                </div>

                <!-- TI -->
                <div class="prodi-card-modern">
                    <div>
                        <div class="prodi-card-modern__head">
                            <div class="prodi-card-modern__icon">💻</div>
                            <span class="prodi-card-modern__badge">Ahli Madya (D3)</span>
                        </div>
                        <h3>Teknik Informatika</h3>
                        <p>Fokus pada rekayasa perangkat lunak aplikasi web &amp; mobile, perancangan dan pengelolaan basis data, serta implementasi solusi sistem informasi terapan.</p>
                    </div>
                    <div class="prodi-card-modern__chips">
                        <span class="prodi-chip">#FullstackWeb</span>
                        <span class="prodi-chip">#MobileDev</span>
                        <span class="prodi-chip">#DatabaseAdmin</span>
                        <span class="prodi-chip">#SoftwareEng</span>
                    </div>
                </div>

                <!-- TK -->
                <div class="prodi-card-modern">
                    <div>
                        <div class="prodi-card-modern__head">
                            <div class="prodi-card-modern__icon">🔒</div>
                            <span class="prodi-card-modern__badge">Ahli Madya (D3)</span>
                        </div>
                        <h3>Teknik Komputer</h3>
                        <p>Fokus pada perancangan infrastruktur jaringan komputer, sistem operasi server, komputasi awan (cloud), pemeliharaan hardware, dan keamanan siber (cyber security).</p>
                    </div>
                    <div class="prodi-card-modern__chips">
                        <span class="prodi-chip">#Networking</span>
                        <span class="prodi-chip">#CyberSecurity</span>
                        <span class="prodi-chip">#CloudInfra</span>
                        <span class="prodi-chip">#SysAdmin</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- FITUR UTAMA CIVITI -->
        <section class="section" style="padding-top: 0; margin-bottom: 3.5rem;">
            <div style="text-align: center; max-width: 650px; margin: 0 auto 2.5rem;">
                <span class="section-tag">✦ KAPABILITAS SISTEM</span>
                <h2 style="font-size: clamp(1.8rem, 3.5vw, 2.3rem); margin: 0 0 .5rem;">Fitur Unggulan Platform</h2>
                <p style="color: var(--text-muted); font-size: 1rem; margin: 0;">Dirancang dari nol untuk menonjolkan kemampuan mahasiswa dan mempermudah validasi portofolio.</p>
            </div>

            <div class="about-features-grid">
                <div class="about-feature-box">
                    <div class="about-feature-box__icon">🎨</div>
                    <h3>Showcase &amp; Auto-Thumbnail</h3>
                    <p>Mendukung karya multi-kategori (Web, Mobile, UI/UX, IoT, Jaringan) lengkap dengan deteksi otomatis thumbnail untuk video YouTube demo.</p>
                </div>

                <div class="about-feature-box">
                    <div class="about-feature-box__icon">🛡️</div>
                    <h3>Verifikasi Akun Kampus</h3>
                    <p>Pendaftaran akun disaring melalui pencocokan NIM dan Program Studi aktif oleh Admin Jurusan untuk menjamin keaslian data civitas akademika.</p>
                </div>

                <div class="about-feature-box">
                    <div class="about-feature-box__icon">🏆</div>
                    <h3>Rekam Jejak Prestasi Resmi</h3>
                    <p>Catat capaian kompetisi, lomba akademik/non-akademik, dan sertifikasi profesi mulai tingkat Kampus, Regional, Nasional, hingga Internasional.</p>
                </div>

                <div class="about-feature-box">
                    <div class="about-feature-box__icon">🔒</div>
                    <h3>Sertifikat Privat &amp; Aman</h3>
                    <p>Berkas sertifikat mahasiswa tersimpan privat (hanya dapat diakses oleh pemilik dan Admin verifikator) dengan lencana keabsahan resmi.</p>
                </div>

                <div class="about-feature-box">
                    <div class="about-feature-box__icon">❤️</div>
                    <h3>Apresiasi Karya Komunitas</h3>
                    <p>Fitur interaktif likes secara real-time untuk mendukung karya sesama rekan kampus dan menumbuhkan ekosistem inovasi yang sehat.</p>
                </div>

                <div class="about-feature-box">
                    <div class="about-feature-box__icon">📄</div>
                    <h3>Ekspor CV &amp; Portofolio PDF</h3>
                    <p>Cetak profil dan seluruh rekam jejak karyamu menjadi dokumen PDF ringkas berstandar industri dalam 1-klik untuk kebutuhan melamar magang.</p>
                </div>
            </div>
        </section>

        <!-- ALUR PENGGUNAAN (4 LANGKAH ALA SLIDE PPT: 01, 02, 03, 04) -->
        <section class="section section--tint" style="border-radius: 24px; padding: clamp(2rem, 5vw, 3.5rem) clamp(1.25rem, 4vw, 2.5rem); margin-bottom: 3.5rem;">
            <div style="text-align: center; max-width: 600px; margin: 0 auto 2.5rem;">
                <span class="section-tag">✦ ALUR KERJA SISTEM</span>
                <h2 style="font-size: clamp(1.8rem, 3.5vw, 2.3rem); margin: 0 0 .5rem;">4 Tahap Membangun Reputasi</h2>
                <p style="color: var(--text-muted); font-size: 1rem; margin: 0;">Langkah terstruktur untuk memulai dan mempublikasikan karya terbaik Anda.</p>
            </div>

            <div class="steps-grid-modern">
                <div class="step-card-modern">
                    <div class="step-card-modern__num step-card-modern__num--amber">01</div>
                    <div>
                        <h4>Pendaftaran Akun</h4>
                        <p>Daftar akun baru dengan mengisi NIM aktif, Program Studi, Nama Lengkap, Email, dan kata sandi Anda.</p>
                    </div>
                </div>

                <div class="step-card-modern">
                    <div class="step-card-modern__num">02</div>
                    <div>
                        <h4>Validasi Admin</h4>
                        <p>Admin Jurusan TI memvalidasi kecocokan data akademik Anda sebelum mengaktifkan hak akses publikasi.</p>
                    </div>
                </div>

                <div class="step-card-modern">
                    <div class="step-card-modern__num step-card-modern__num--amber">03</div>
                    <div>
                        <h4>Unggah Karya &amp; Prestasi</h4>
                        <p>Unggah portofolio karya, sematkan tautan video demo atau repo GitHub, dan lampirkan sertifikat lomba.</p>
                    </div>
                </div>

                <div class="step-card-modern">
                    <div class="step-card-modern__num">04</div>
                    <div>
                        <h4>Bagikan &amp; Cetak PDF</h4>
                        <p>Gunakan URL profil publik Anda di LinkedIn/CV serta ekspor dokumen PDF resmi untuk melamar magang industri.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- INFORMASI PENGEMBANG & KOLOFON AKADEMIK -->
        <section class="section" style="padding-top: 0; margin-bottom: 2rem;">
            <div class="about-dev-card">
                <div class="about-dev-card__profile">
                    <div class="about-dev-card__avatar">BA</div>
                    <div class="about-dev-card__details">
                        <span class="about-dev-card__tag">✦ PENGEMBANG UTAMA &bull; PROYEK AKADEMIK</span>
                        <h3 class="about-dev-card__name">Bagas Adhek Aryanto</h3>
                        <p class="about-dev-card__meta">
                            NIM: <strong>256651050</strong> &bull; Kelas <strong>TIM 3B</strong> &bull; D4 Teknik Informatika Multimedia<br>
                            Jurusan Teknologi Informasi, Politeknik Negeri Samarinda
                        </p>
                    </div>
                </div>
                <div class="about-dev-card__actions">
                    <a href="<?= url('explore.php') ?>" class="btn btn--ghost">
                        Jelajahi Karya ⚡
                    </a>
                    <a href="<?= is_login() ? url('dashboard.php') : url('register.php') ?>" class="btn btn--primary">
                        <?= is_login() ? 'Buka Dashboard Saya ↗' : 'Mulai Bergabung ↗' ?>
                    </a>
                </div>
            </div>
        </section>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
