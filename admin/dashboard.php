<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

// Total statistik
$total_users = (int) db()->query('SELECT COUNT(*) FROM users WHERE role = "mahasiswa" AND status_verifikasi = "disetujui"')->fetchColumn();
$users_menunggu = (int) db()->query('SELECT COUNT(*) FROM users WHERE status_verifikasi = "menunggu"')->fetchColumn();
$prestasi_menunggu = (int) db()->query('SELECT COUNT(*) FROM achievements WHERE status_verifikasi = "menunggu"')->fetchColumn();
$total_proyek = (int) db()->query('SELECT COUNT(*) FROM projects')->fetchColumn();
$total_prestasi = (int) db()->query('SELECT COUNT(*) FROM achievements WHERE status_verifikasi = "terverifikasi"')->fetchColumn();

// Distribusi mahasiswa per prodi
$prodi_counts = [];
foreach (daftar_prodi() as $p) {
    $q = db()->prepare('SELECT COUNT(*) FROM users WHERE prodi = ? AND role = "mahasiswa" AND status_verifikasi = "disetujui"');
    $q->execute([$p]);
    $prodi_counts[$p] = (int) $q->fetchColumn();
}

// 5 Pengguna yang baru mendaftar
$users_terbaru = db()->query(
    'SELECT id, nama, nim, username, email, prodi, angkatan, aktif, status_verifikasi, created_at 
     FROM users 
     ORDER BY created_at DESC LIMIT 5'
)->fetchAll();

// 5 Proyek terbaru
$proyek_terbaru = db()->query(
    'SELECT p.id, p.judul, p.kategori, p.tahun, p.created_at, u.nama, u.username 
     FROM projects p 
     JOIN users u ON u.id = p.user_id 
     ORDER BY p.created_at DESC LIMIT 5'
)->fetchAll();

$judul_halaman = 'Panel Admin';
require __DIR__ . '/../includes/header.php';
?>
<main class="page">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Dashboard Administrator</h1>
                <p class="page-head__lead">Pantau verifikasi akun, sertifikat prestasi, dan pertumbuhan portofolio mahasiswa Jurusan TI.</p>
            </div>
            <div class="admin-nav-actions">
                <a href="<?= url('admin/achievements.php') ?>" class="btn btn--ghost btn--small">
                    Verifikasi Prestasi <?= $prestasi_menunggu > 0 ? "({$prestasi_menunggu})" : '' ?>
                </a>
                <a href="<?= url('admin/users.php') ?>" class="btn btn--primary btn--small">
                    Kelola Pengguna <?= $users_menunggu > 0 ? "({$users_menunggu})" : '' ?>
                </a>
            </div>
        </div>

        <?php if ($users_menunggu > 0): ?>
            <!-- Notifikasi Pendaftar Baru Menunggu Persetujuan (KF-02, KF-13) -->
            <div class="notice notice--warn">
                <div>
                    <strong class="notice__title">
                        Ada <?= $users_menunggu ?> Pendaftaran Akun Mahasiswa Menunggu Verifikasi
                    </strong>
                    <p class="notice__text">
                        Periksa kecocokan NIM dan Program Studi pendaftar sebelum menyetujui akun mereka.
                    </p>
                </div>
                <a href="<?= url('admin/users.php?verif=menunggu') ?>" class="btn btn--amber btn--small">
                    Verifikasi Pendaftar (<?= $users_menunggu ?>) →
                </a>
            </div>
        <?php endif; ?>

        <?php if ($prestasi_menunggu > 0): ?>
            <!-- Notifikasi Prestasi Menunggu Verifikasi Sertifikat (KF-11) -->
            <div class="notice">
                <div>
                    <strong class="notice__title">
                        Ada <?= $prestasi_menunggu ?> Klaim Prestasi Mahasiswa Menunggu Verifikasi Sertifikat
                    </strong>
                    <p class="notice__text">
                        Buka lampiran berkas sertifikat dan pastikan keaslian data sebelum memberikan status Terverifikasi.
                    </p>
                </div>
                <a href="<?= url('admin/achievements.php?status=menunggu') ?>" class="btn btn--primary btn--small">
                    Periksa Sertifikat (<?= $prestasi_menunggu ?>) →
                </a>
            </div>
        <?php endif; ?>

        <!-- Kartu Statistik Utama -->
        <div class="figures admin-figures admin-figures--auto">
            <div>
                <strong><?= $total_users ?></strong>
                <span>Mahasiswa Aktif</span>
            </div>
            <div>
                <strong class="<?= $users_menunggu > 0 ? 'figures__num--warn' : '' ?>"><?= $users_menunggu ?></strong>
                <span>Akun Menunggu</span>
            </div>
            <div>
                <strong class="<?= $prestasi_menunggu > 0 ? 'figures__num--info' : '' ?>"><?= $prestasi_menunggu ?></strong>
                <span>Prestasi Menunggu</span>
            </div>
            <div>
                <strong><?= $total_proyek ?></strong>
                <span>Total Proyek</span>
            </div>
            <div>
                <strong><?= $total_prestasi ?></strong>
                <span>Prestasi Valid</span>
            </div>
        </div>

        <!-- Distribusi Prodi -->
        <section class="panel panel--mb">
            <h2>Distribusi Mahasiswa Berdasarkan Program Studi</h2>
            <div class="prodi-grid">
                <?php foreach ($prodi_counts as $nama_prodi => $jml): ?>
                    <div class="prodi-card">
                        <strong><?= $jml ?></strong>
                        <p><?= e($nama_prodi) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Tabel Ringkasan Aktivitas Terbaru -->
        <div class="ach-grid">
            <section class="panel">
                <div class="panel__head">
                    <h2>Pendaftaran Terbaru</h2>
                    <a href="<?= url('admin/users.php') ?>" class="panel__link">Lihat semua</a>
                </div>
                <?php if (!$users_terbaru): ?>
                    <p class="panel__empty">Belum ada pengguna terdaftar.</p>
                <?php else: ?>
                    <ul class="rows">
                        <?php foreach ($users_terbaru as $u): ?>
                            <li>
                                <div>
                                    <a href="<?= url('profile.php?u=' . urlencode($u['username'])) ?>" class="row-link">
                                        <?= e($u['nama']) ?>
                                    </a>
                                    <div class="row-sub">
                                        <?= $u['nim'] ? 'NIM ' . e($u['nim']) . ' • ' : '' ?>@<?= e($u['username']) ?>
                                    </div>
                                </div>
                                <div class="rows__tags">
                                    <?php if ($u['status_verifikasi'] === 'menunggu'): ?>
                                        <span class="badge badge--nasional">Menunggu</span>
                                    <?php elseif ($u['status_verifikasi'] === 'ditolak'): ?>
                                        <span class="badge badge--nonaktif">Ditolak</span>
                                    <?php else: ?>
                                        <span class="badge badge--aktif">Disetujui</span>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>

            <section class="panel">
                <div class="panel__head">
                    <h2>Karya Terbaru Diunggah</h2>
                    <a href="<?= url('explore.php') ?>" class="panel__link">Jelajahi karya</a>
                </div>
                <?php if (!$proyek_terbaru): ?>
                    <p class="panel__empty">Belum ada karya yang diunggah.</p>
                <?php else: ?>
                    <ul class="rows">
                        <?php foreach ($proyek_terbaru as $p): ?>
                            <li>
                                <div>
                                    <a href="<?= url('project-detail.php?id=' . (int) $p['id']) ?>" class="row-link">
                                        <?= e($p['judul']) ?>
                                    </a>
                                    <div class="row-sub">
                                        Oleh <?= e($p['nama']) ?> • <?= e($p['kategori']) ?> (<?= e($p['tahun']) ?>)
                                    </div>
                                </div>
                                <a href="<?= url('project-detail.php?id=' . (int) $p['id']) ?>" class="btn btn--ghost btn--small">Detail</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
