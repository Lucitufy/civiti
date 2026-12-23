<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

// Proses aksi POST verifikasi prestasi (KF-11)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('Permintaan tidak valid.', 'error');
        redirect('admin/achievements.php');
    }

    $ach_id = (int) ($_POST['ach_id'] ?? 0);
    $aksi   = $_POST['aksi'] ?? '';

    $q = db()->prepare('SELECT a.id, a.judul, u.nama FROM achievements a JOIN users u ON u.id = a.user_id WHERE a.id = ?');
    $q->execute([$ach_id]);
    $target = $q->fetch();

    if (!$target) {
        set_flash('Prestasi tidak ditemukan.', 'error');
        redirect('admin/achievements.php');
    }

    if ($aksi === 'setujui_prestasi') {
        $u = db()->prepare('UPDATE achievements SET status_verifikasi = "terverifikasi" WHERE id = ?');
        $u->execute([$ach_id]);
        set_flash("Klaim prestasi \"{$target['judul']}\" oleh {$target['nama']} berhasil disetujui (Terverifikasi).", 'sukses');
    } elseif ($aksi === 'tolak_prestasi') {
        $u = db()->prepare('UPDATE achievements SET status_verifikasi = "ditolak" WHERE id = ?');
        $u->execute([$ach_id]);
        set_flash("Klaim prestasi \"{$target['judul']}\" oleh {$target['nama']} telah ditolak.", 'error');
    }

    redirect('admin/achievements.php');
}

// Filter dan pencarian
$q_search = trim($_GET['q'] ?? '');
$filter_status = trim($_GET['status'] ?? '');
$filter_tingkat = trim($_GET['tingkat'] ?? '');

$sql = 'SELECT a.*, u.nama, u.nim, u.username, u.prodi 
        FROM achievements a 
        JOIN users u ON u.id = a.user_id 
        WHERE 1=1';
$params = [];

if ($q_search !== '') {
    $sql .= ' AND (a.judul LIKE ? OR a.penyelenggara LIKE ? OR u.nama LIKE ? OR u.nim LIKE ?)';
    $term = '%' . $q_search . '%';
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
}

if ($filter_status !== '' && in_array($filter_status, ['menunggu', 'terverifikasi', 'ditolak'], true)) {
    $sql .= ' AND a.status_verifikasi = ?';
    $params[] = $filter_status;
}

if ($filter_tingkat !== '' && in_array($filter_tingkat, array_keys(daftar_tingkat_prestasi()), true)) {
    $sql .= ' AND a.tingkat = ?';
    $params[] = $filter_tingkat;
}

$sql .= ' ORDER BY CASE WHEN a.status_verifikasi = "menunggu" THEN 0 ELSE 1 END, a.created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$achievements = $stmt->fetchAll();

$ada_filter = $q_search !== '' || $filter_status !== '' || $filter_tingkat !== '';

$judul_halaman = 'Verifikasi Prestasi Mahasiswa';
require __DIR__ . '/../includes/header.php';
?>
<main class="page">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Verifikasi Prestasi Mahasiswa</h1>
                <p class="page-head__lead">Periksa lampiran sertifikat dan verifikasi keaslian klaim prestasi mahasiswa (KF-11 & KF-12).</p>
            </div>
            <div class="admin-nav-actions">
                <a href="<?= url('admin/users.php') ?>" class="btn btn--ghost btn--small">Kelola Pengguna</a>
                <a href="<?= url('admin/dashboard.php') ?>" class="btn btn--ghost btn--small">Dashboard Admin</a>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="panel filter-panel">
            <form action="<?= url('admin/achievements.php') ?>" method="get" class="filter-form">
                <div class="filter-form__grid filter-form__grid--ach">
                    <div class="field" style="margin-bottom: 0;">
                        <label for="q">Pencarian</label>
                        <input type="text" id="q" name="q" value="<?= e($q_search) ?>" placeholder="Cari judul prestasi, penyelenggara, nama mahasiswa, NIM...">
                    </div>
                    <div class="field" style="margin-bottom: 0;">
                        <label for="status">Status Verifikasi</label>
                        <select id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="menunggu" <?= $filter_status === 'menunggu' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                            <option value="terverifikasi" <?= $filter_status === 'terverifikasi' ? 'selected' : '' ?>>Terverifikasi</option>
                            <option value="ditolak" <?= $filter_status === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                        </select>
                    </div>
                    <div class="field" style="margin-bottom: 0;">
                        <label for="tingkat">Tingkat</label>
                        <select id="tingkat" name="tingkat">
                            <option value="">Semua Tingkat</option>
                            <?php foreach (daftar_tingkat_prestasi() as $val => $label): ?>
                                <option value="<?= e($val) ?>" <?= $filter_tingkat === $val ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="filter-form__actions">
                    <button type="submit" class="btn btn--primary btn--small">Terapkan Filter</button>
                    <?php if ($ada_filter): ?>
                        <a href="<?= url('admin/achievements.php') ?>" class="btn btn--ghost btn--small">Reset Filter</a>
                    <?php endif; ?>
                    <span class="filter-result-count">Ditemukan <strong><?= count($achievements) ?></strong> entri prestasi</span>
                </div>
            </form>
        </div>

        <!-- Tabel Prestasi -->
        <div class="panel panel--table">
            <?php if (!$achievements): ?>
                <div class="panel__empty">
                    <p>Tidak ada entri prestasi yang sesuai dengan kriteria filter.</p>
                </div>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Mahasiswa / NIM</th>
                            <th>Prestasi & Penyelenggara</th>
                            <th>Bukti Sertifikat</th>
                            <th>Status Verifikasi</th>
                            <th class="col-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($achievements as $a): ?>
                            <tr>
                                <td>
                                    <div class="cell-user">
                                        <div class="avatar avatar--sm" aria-hidden="true"><?= e(inisial($a['nama'])) ?></div>
                                        <div>
                                            <a href="<?= url('profile.php?u=' . urlencode($a['username'])) ?>" class="author-link">
                                                <?= e($a['nama']) ?>
                                            </a>
                                            <div style="font-size: .85rem; color: var(--text-muted);">
                                                <strong><?= $a['nim'] ? 'NIM ' . e($a['nim']) : 'NIM: -' ?></strong>
                                            </div>
                                            <div class="cell-note cell-note--sm"><?= e($a['prodi'] ?: 'TI Polnes') ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="plist__tags">
                                        <span class="badge badge--<?= e($a['tingkat']) ?>"><?= ucfirst(e($a['tingkat'])) ?></span>
                                        <small class="plist__year">Tahun <?= e($a['tahun']) ?></small>
                                    </div>
                                    <strong><?= e($a['judul']) ?></strong>
                                    <?php if (!empty($a['penyelenggara'])): ?>
                                        <div style="font-size: .85rem; color: var(--text-muted);"><?= e($a['penyelenggara']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($a['sertifikat'])): ?>
                                        <a href="<?= url('actions/certificate-view.php?id=' . (int) $a['id']) ?>" target="_blank" class="link-external">
                                            📄 Periksa Berkas ↗
                                        </a>
                                    <?php else: ?>
                                        <span class="cell-note cell-note--italic">Tidak ada file</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($a['status_verifikasi'] === 'menunggu'): ?>
                                        <span class="badge badge--nasional">Menunggu Verifikasi</span>
                                    <?php elseif ($a['status_verifikasi'] === 'terverifikasi'): ?>
                                        <span class="badge badge--aktif">✓ Terverifikasi</span>
                                    <?php else: ?>
                                        <span class="badge badge--nonaktif">✕ Ditolak</span>
                                    <?php endif; ?>
                                </td>
                                <td class="col-right">
                                    <div class="table-actions">
                                        <?php if ($a['status_verifikasi'] === 'menunggu'): ?>
                                            <!-- Tombol Aksi Verifikasi (KF-11) -->
                                            <form action="<?= url('admin/achievements.php') ?>" method="post" style="display: inline;"
                                                  data-confirm-title="Setujui Klaim Prestasi?"
                                                  data-confirm-nama="<?= e($a['judul']) ?> oleh <?= e($a['nama']) ?>"
                                                  data-confirm="Setujui dan beri label 'Terverifikasi' pada prestasi ini? Prestasi akan tampil resmi di profil publik mahasiswa.">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="ach_id" value="<?= (int) $a['id'] ?>">
                                                <input type="hidden" name="aksi" value="setujui_prestasi">
                                                <button type="submit" class="btn btn--small btn--primary">
                                                    ✓ Setujui
                                                </button>
                                            </form>

                                            <form action="<?= url('admin/achievements.php') ?>" method="post" style="display: inline;"
                                                  data-confirm-title="Tolak Klaim Prestasi?"
                                                  data-confirm-nama="<?= e($a['judul']) ?> oleh <?= e($a['nama']) ?>"
                                                  data-confirm="Tolak klaim prestasi ini jika bukti sertifikat tidak valid atau tidak sesuai?">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="ach_id" value="<?= (int) $a['id'] ?>">
                                                <input type="hidden" name="aksi" value="tolak_prestasi">
                                                <button type="submit" class="btn btn--small btn--danger">
                                                    ✕ Tolak
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="cell-note">Selesai diproses</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
