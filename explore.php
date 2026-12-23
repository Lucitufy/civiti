<?php
require_once __DIR__ . '/includes/auth.php';

$q_search = trim($_GET['q'] ?? '');
$filter_kategori = trim($_GET['kategori'] ?? '');
$filter_prodi    = trim($_GET['prodi'] ?? '');

$sql = 'SELECT p.id, p.judul, p.kategori, p.deskripsi, p.tautan, p.gambar, p.tahun, 
               u.nama, u.username, u.prodi, u.nim, u.foto
        FROM projects p 
        JOIN users u ON u.id = p.user_id
        WHERE u.aktif = 1 AND u.status_verifikasi = "disetujui"';
$params = [];

if ($q_search !== '') {
    $sql .= ' AND (p.judul LIKE ? OR p.deskripsi LIKE ? OR u.nama LIKE ? OR u.nim LIKE ?)';
    $searchTerm = '%' . $q_search . '%';
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

if ($filter_kategori !== '' && in_array($filter_kategori, daftar_kategori(), true)) {
    $sql .= ' AND p.kategori = ?';
    $params[] = $filter_kategori;
}

if ($filter_prodi !== '' && in_array($filter_prodi, daftar_prodi(), true)) {
    $sql .= ' AND u.prodi = ?';
    $params[] = $filter_prodi;
}

$sql .= ' ORDER BY p.created_at DESC';

$stmt = db()->prepare($sql);
$stmt->execute($params);
$karya = $stmt->fetchAll();

$ada_filter = $q_search !== '' || $filter_kategori !== '' || $filter_prodi !== '';

// Tautan kategori: mempertahankan pencarian dan program studi yang sedang aktif.
$url_kategori = function (string $kat) use ($q_search, $filter_prodi): string {
    $p = array_filter(['q' => $q_search, 'prodi' => $filter_prodi, 'kategori' => $kat], function ($v) { return $v !== ''; });
    return url('explore.php') . ($p ? '?' . http_build_query($p) : '');
};

$judul_halaman = 'Jelajahi Karya';
require __DIR__ . '/includes/header.php';
?>
<main class="page">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Jelajahi Karya Mahasiswa</h1>
                <p class="page-head__lead">Temukan portofolio, inovasi, dan karya terbaik mahasiswa Jurusan Teknologi Informasi Polnes.</p>
            </div>
        </div>

        <div class="explore">
            <!-- Sidebar filter -->
            <aside class="explore__side" aria-label="Filter karya">
                <form action="<?= url('explore.php') ?>" method="get">
                    <?php if ($filter_kategori !== ''): ?>
                        <input type="hidden" name="kategori" value="<?= e($filter_kategori) ?>">
                    <?php endif; ?>
                    <div class="field">
                        <label for="q">Pencarian</label>
                        <input type="text" id="q" name="q" value="<?= e($q_search) ?>" placeholder="Judul, nama, atau NIM">
                    </div>
                    <div class="field">
                        <label for="prodi">Program Studi</label>
                        <select id="prodi" name="prodi">
                            <option value="">Semua Program Studi</option>
                            <?php foreach (daftar_prodi() as $prodi): ?>
                                <option value="<?= e($prodi) ?>" <?= $filter_prodi === $prodi ? 'selected' : '' ?>><?= e($prodi) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn--primary btn--small btn--block">Terapkan</button>
                </form>

                <h2>Kategori</h2>
                <ul class="cat-list">
                    <li><a href="<?= e($url_kategori('')) ?>" <?= $filter_kategori === '' ? 'aria-current="true"' : '' ?>>Semua kategori</a></li>
                    <?php foreach (daftar_kategori() as $kat): ?>
                        <li><a href="<?= e($url_kategori($kat)) ?>" <?= $filter_kategori === $kat ? 'aria-current="true"' : '' ?>><?= e($kat) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </aside>

            <!-- Hasil -->
            <section aria-label="Daftar karya">
                <div class="explore__bar">
                    <span>Ditemukan <strong><?= count($karya) ?></strong> karya</span>
                    <?php if ($ada_filter): ?>
                        <a href="<?= url('explore.php') ?>">Reset filter</a>
                    <?php endif; ?>
                </div>

                <?php if (!$karya): ?>
                    <div class="empty">
                        <p>Tidak ada karya yang sesuai dengan kriteria pencarian Anda.</p>
                        <?php if ($ada_filter): ?>
                            <a href="<?= url('explore.php') ?>" class="btn btn--ghost btn--small">Lihat Semua Karya</a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="tiles">
                        <?php foreach ($karya as $k): ?>
                            <article class="tile">
                                <a href="<?= url('project-detail.php?id=' . (int) $k['id']) ?>" class="tile__thumb" tabindex="-1" aria-hidden="true">
                                    <?php $thumb_url = url_gambar_proyek($k['gambar'], $k['tautan'] ?? null); ?>
                                    <?php if ($thumb_url): ?>
                                        <img src="<?= e($thumb_url) ?>" alt="" loading="lazy">
                                    <?php else: ?>
                                        <span class="work__ph"><?= e($k['kategori']) ?></span>
                                    <?php endif; ?>
                                </a>
                                <div class="tile__row">
                                    <p class="tile__meta"><?= e($k['kategori']) ?>, <?= e($k['tahun']) ?></p>
                                    <div class="work__tools">
                                        <!-- Tombol Like Mini (KF-08) -->
                                        <form action="<?= url('actions/project-like.php') ?>" method="post" class="like-form">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="project_id" value="<?= (int) $k['id'] ?>">
                                            <button type="submit" class="btn-like-pill <?= user_sudah_like((int) $k['id'], $_SESSION['user_id'] ?? null) ? 'is-liked' : '' ?>" title="Sukai karya ini">
                                                &#9829; <?= hitung_like_proyek((int) $k['id']) ?>
                                            </button>
                                        </form>
                                        <?php if (!empty($k['tautan'])): ?>
                                            <a href="<?= e($k['tautan']) ?>" target="_blank" rel="noopener noreferrer" class="link-external" title="Kunjungi tautan proyek" aria-label="Kunjungi proyek">
                                                &#8599; Link
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <h3>
                                    <a href="<?= url('project-detail.php?id=' . (int) $k['id']) ?>" class="work__title-link">
                                        <?= e($k['judul']) ?>
                                    </a>
                                </h3>
                                <p class="tile__desc"><?= e($k['deskripsi']) ?></p>
                                <a href="<?= url('profile.php?u=' . urlencode($k['username'])) ?>" class="tile__by">
                                    <?= render_avatar($k['foto'] ?? null, $k['nama'], 'avatar--sm') ?>
                                    <span>
                                        <strong><?= e($k['nama']) ?></strong><br>
                                        <small><?= $k['nim'] ? 'NIM ' . e($k['nim']) . ' &bull; ' : '' ?><?= e($k['prodi'] ?: 'Mahasiswa TI') ?></small>
                                    </span>
                                </a>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
