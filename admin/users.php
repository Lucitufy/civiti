<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

// Proses aksi POST (Verifikasi Akun / Ubah Status / Ubah Peran / Hapus Pengguna)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('Permintaan tidak valid.', 'error');
        redirect('admin/users.php');
    }

    $target_id = (int) ($_POST['user_id'] ?? 0);
    $aksi = $_POST['aksi'] ?? '';

    // Tidak boleh mengubah atau menghapus akun sendiri
    if ($target_id === (int) $_SESSION['user_id']) {
        set_flash('Anda tidak dapat mengubah status, peran, atau menghapus akun Anda sendiri.', 'error');
        redirect('admin/users.php');
    }

    $q = db()->prepare('SELECT id, nama, nim, role, aktif, status_verifikasi FROM users WHERE id = ?');
    $q->execute([$target_id]);
    $target = $q->fetch();

    if (!$target) {
        set_flash('Pengguna tidak ditemukan.', 'error');
        redirect('admin/users.php');
    }

    if ($aksi === 'setujui_akun') {
        // KF-02: Admin menyetujui pendaftaran akun
        $u = db()->prepare('UPDATE users SET status_verifikasi = "disetujui", aktif = 1 WHERE id = ?');
        $u->execute([$target_id]);
        set_flash("Akun mahasiswa {$target['nama']} (NIM: {$target['nim']}) berhasil diverifikasi dan disetujui.", 'sukses');
    } elseif ($aksi === 'tolak_akun') {
        // KF-02: Admin menolak pendaftaran akun
        $u = db()->prepare('UPDATE users SET status_verifikasi = "ditolak", aktif = 0 WHERE id = ?');
        $u->execute([$target_id]);
        set_flash("Pendaftaran akun {$target['nama']} (NIM: {$target['nim']}) telah ditolak.", 'error');
    } elseif ($aksi === 'toggle_status') {
        $status_baru = $target['aktif'] ? 0 : 1;
        $u = db()->prepare('UPDATE users SET aktif = ? WHERE id = ?');
        $u->execute([$status_baru, $target_id]);
        $teks = $status_baru ? 'diaktifkan kembali.' : 'dinonaktifkan.';
        set_flash("Akun {$target['nama']} berhasil {$teks}");
    } elseif ($aksi === 'toggle_role') {
        $role_baru = ($target['role'] === 'admin') ? 'mahasiswa' : 'admin';
        $u = db()->prepare('UPDATE users SET role = ? WHERE id = ?');
        $u->execute([$role_baru, $target_id]);
        set_flash("Peran akun {$target['nama']} berhasil diubah menjadi {$role_baru}.");
    } elseif ($aksi === 'hapus_user') {
        // Hapus file gambar proyek dari penyimpanan
        $q = db()->prepare('SELECT gambar FROM projects WHERE user_id = ? AND gambar IS NOT NULL');
        $q->execute([$target_id]);
        $gambar_list = $q->fetchAll(PDO::FETCH_COLUMN);
        foreach ($gambar_list as $gambar) {
            hapus_gambar_proyek($gambar);
        }
        $d = db()->prepare('DELETE FROM users WHERE id = ?');
        $d->execute([$target_id]);
        set_flash("Akun {$target['nama']} berhasil dihapus secara permanen beserta datanya.");
    }

    redirect('admin/users.php');
}

// Filter dan pencarian
$q_search = trim($_GET['q'] ?? '');
$filter_prodi = trim($_GET['prodi'] ?? '');
$filter_verif = trim($_GET['verif'] ?? '');
$filter_status = trim($_GET['status'] ?? '');

$sql = 'SELECT u.id, u.nama, u.nim, u.username, u.email, u.role, u.prodi, u.angkatan, u.aktif, u.status_verifikasi, u.created_at,
               (SELECT COUNT(*) FROM projects WHERE user_id = u.id) AS jml_proyek,
               (SELECT COUNT(*) FROM achievements WHERE user_id = u.id) AS jml_prestasi
        FROM users u WHERE 1=1';
$params = [];

if ($q_search !== '') {
    $sql .= ' AND (u.nama LIKE ? OR u.nim LIKE ? OR u.username LIKE ? OR u.email LIKE ?)';
    $term = '%' . $q_search . '%';
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
}

if ($filter_prodi !== '' && in_array($filter_prodi, daftar_prodi(), true)) {
    $sql .= ' AND u.prodi = ?';
    $params[] = $filter_prodi;
}

if ($filter_verif !== '' && in_array($filter_verif, ['menunggu', 'disetujui', 'ditolak'], true)) {
    $sql .= ' AND u.status_verifikasi = ?';
    $params[] = $filter_verif;
}

if ($filter_status === '1') {
    $sql .= ' AND u.aktif = 1';
} elseif ($filter_status === '0') {
    $sql .= ' AND u.aktif = 0';
}

$sql .= ' ORDER BY CASE WHEN u.status_verifikasi = "menunggu" THEN 0 ELSE 1 END, u.created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

$ada_filter = $q_search !== '' || $filter_prodi !== '' || $filter_verif !== '' || $filter_status !== '';

$judul_halaman = 'Manajemen Pengguna';
require __DIR__ . '/../includes/header.php';
?>
<main class="page">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Kelola Pengguna & Pendaftaran</h1>
                <p class="page-head__lead">Verifikasi pendaftar baru, kelola status keaktifan, dan atur akun mahasiswa Jurusan TI.</p>
            </div>
            <div class="admin-nav-actions">
                <a href="<?= url('admin/dashboard.php') ?>" class="btn btn--ghost btn--small">← Dashboard Admin</a>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="panel filter-panel">
            <form action="<?= url('admin/users.php') ?>" method="get" class="filter-form">
                <div class="filter-form__grid filter-form__grid--users">
                    <div class="field">
                        <label for="q">Pencarian</label>
                        <input type="text" id="q" name="q" value="<?= e($q_search) ?>" placeholder="Cari nama, NIM, username, email...">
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
                    <div class="field">
                        <label for="verif">Status Verifikasi</label>
                        <select id="verif" name="verif">
                            <option value="">Semua Verifikasi</option>
                            <option value="menunggu" <?= $filter_verif === 'menunggu' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                            <option value="disetujui" <?= $filter_verif === 'disetujui' ? 'selected' : '' ?>>Disetujui</option>
                            <option value="ditolak" <?= $filter_verif === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="status">Keaktifan</label>
                        <select id="status" name="status">
                            <option value="">Semua</option>
                            <option value="1" <?= $filter_status === '1' ? 'selected' : '' ?>>Aktif</option>
                            <option value="0" <?= $filter_status === '0' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="filter-form__actions">
                    <button type="submit" class="btn btn--primary btn--small">Terapkan Filter</button>
                    <?php if ($ada_filter): ?>
                        <a href="<?= url('admin/users.php') ?>" class="btn btn--ghost btn--small">Reset Filter</a>
                    <?php endif; ?>
                    <span class="filter-result-count">Ditemukan <strong><?= count($users) ?></strong> akun</span>
                </div>
            </form>
        </div>

        <!-- Tabel Pengguna -->
        <div class="panel panel--table">
            <?php if (!$users): ?>
                <div class="panel__empty">
                    <p>Tidak ada pengguna yang sesuai dengan kriteria filter Anda.</p>
                </div>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Mahasiswa / NIM</th>
                            <th>Program Studi</th>
                            <th>Portofolio</th>
                            <th>Status Akun</th>
                            <th class="col-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td>
                                    <div class="cell-user">
                                        <div class="avatar avatar--sm" aria-hidden="true"><?= e(inisial($u['nama'])) ?></div>
                                        <div>
                                            <a href="<?= url('profile.php?u=' . urlencode($u['username'])) ?>" class="author-link">
                                                <?= e($u['nama']) ?>
                                            </a>
                                            <div class="cell-note">
                                                <strong><?= $u['nim'] ? 'NIM ' . e($u['nim']) : 'NIM: -' ?></strong> • @<?= e($u['username']) ?>
                                            </div>
                                            <div class="cell-note cell-note--sm"><?= e($u['email']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div><?= e($u['prodi'] ?: 'Belum diisi') ?></div>
                                    <small class="cell-muted"><?= $u['angkatan'] ? 'Angkatan ' . e($u['angkatan']) : '-' ?></small>
                                </td>
                                <td>
                                    <div><strong><?= $u['jml_proyek'] ?></strong> <small class="cell-muted">karya</small></div>
                                    <div><strong><?= $u['jml_prestasi'] ?></strong> <small class="cell-muted">prestasi</small></div>
                                </td>
                                <td>
                                    <div class="cell-stack">
                                        <!-- Badge Status Verifikasi -->
                                        <?php if ($u['status_verifikasi'] === 'menunggu'): ?>
                                            <span class="badge badge--nasional">Menunggu Verifikasi</span>
                                        <?php elseif ($u['status_verifikasi'] === 'ditolak'): ?>
                                            <span class="badge badge--nonaktif">Ditolak</span>
                                        <?php else: ?>
                                            <span class="badge badge--aktif">Terverifikasi</span>
                                        <?php endif; ?>

                                        <div class="rows__tags">
                                            <span class="badge badge--<?= e($u['role']) ?>"><?= ucfirst(e($u['role'])) ?></span>
                                            <?php if ($u['status_verifikasi'] === 'disetujui'): ?>
                                                <span class="badge badge--<?= $u['aktif'] ? 'aktif' : 'nonaktif' ?>"><?= $u['aktif'] ? 'Aktif' : 'Nonaktif' ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-right">
                                    <div class="table-actions">
                                        <?php if ($u['status_verifikasi'] === 'menunggu'): ?>
                                            <!-- Tombol Aksi Verifikasi Pendaftar Baru (KF-02) -->
                                            <form action="<?= url('admin/users.php') ?>" method="post"
                                                  data-confirm-title="Setujui Pendaftaran Akun?"
                                                  data-confirm-nama="<?= e($u['nama']) ?> (NIM: <?= e($u['nim']) ?>)"
                                                  data-confirm="Setujui pendaftaran mahasiswa ini? Akun akan langsung aktif dan pengguna dapat login.">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                                                <input type="hidden" name="aksi" value="setujui_akun">
                                                <button type="submit" class="btn btn--small btn--primary">
                                                    ✓ Setujui
                                                </button>
                                            </form>

                                            <form action="<?= url('admin/users.php') ?>" method="post"
                                                  data-confirm-title="Tolak Pendaftaran Akun?"
                                                  data-confirm-nama="<?= e($u['nama']) ?> (NIM: <?= e($u['nim']) ?>)"
                                                  data-confirm="Tolak pendaftaran akun mahasiswa ini? Calon pengguna tidak akan dapat login.">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                                                <input type="hidden" name="aksi" value="tolak_akun">
                                                <button type="submit" class="btn btn--small btn--danger">
                                                    ✕ Tolak
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <a href="<?= url('profile.php?u=' . urlencode($u['username'])) ?>" class="btn btn--ghost btn--small" target="_blank" title="Lihat profil publik">
                                                Lihat
                                            </a>

                                            <?php if ((int) $u['id'] !== (int) $_SESSION['user_id']): ?>
                                                <!-- Tombol Ubah Status Aktif/Nonaktif -->
                                                <form action="<?= url('admin/users.php') ?>" method="post"
                                                      data-confirm-title="<?= $u['aktif'] ? 'Nonaktifkan Akun?' : 'Aktifkan Akun?' ?>"
                                                      data-confirm-nama="<?= e($u['nama']) ?> (@<?= e($u['username']) ?>)"
                                                      data-confirm="<?= $u['aktif'] ? 'Akun yang dinonaktifkan tidak akan tampil di halaman publik explore.' : 'Akun akan diaktifkan kembali dan dapat diakses publik.' ?>">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                                                    <input type="hidden" name="aksi" value="toggle_status">
                                                    <button type="submit" class="btn btn--small <?= $u['aktif'] ? 'btn--ghost' : 'btn--primary' ?>">
                                                        <?= $u['aktif'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                                                    </button>
                                                </form>

                                                <!-- Tombol Ubah Peran -->
                                                <form action="<?= url('admin/users.php') ?>" method="post"
                                                      data-confirm-title="Ubah Peran Pengguna?"
                                                      data-confirm-nama="<?= e($u['nama']) ?>"
                                                      data-confirm="Ubah peran akun ini menjadi <?= $u['role'] === 'admin' ? 'Mahasiswa' : 'Admin' ?>?">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                                                    <input type="hidden" name="aksi" value="toggle_role">
                                                    <button type="submit" class="btn btn--ghost btn--small">
                                                        <?= $u['role'] === 'admin' ? 'Jadikan Mhs' : 'Jadikan Admin' ?>
                                                    </button>
                                                </form>

                                                <!-- Tombol Hapus Akun Pengguna -->
                                                <form action="<?= url('admin/users.php') ?>" method="post"
                                                      data-confirm-title="Hapus Akun Pengguna Permanen?"
                                                      data-confirm-nama="<?= e($u['nama']) ?> (@<?= e($u['username']) ?>)"
                                                      data-confirm="Hapus akun ini beserta seluruh proyek dan prestasinya secara permanen? Tindakan ini tidak dapat dibatalkan.">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                                                    <input type="hidden" name="aksi" value="hapus_user">
                                                    <button type="submit" class="btn btn--danger btn--small">Hapus</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="cell-note cell-note--italic">Akun Anda</span>
                                            <?php endif; ?>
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
