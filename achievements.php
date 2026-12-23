<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$edit_id = (int) ($_GET['id'] ?? 0);
$edit_data = [];

if ($edit_id > 0) {
    $q = db()->prepare('SELECT * FROM achievements WHERE id = ? AND user_id = ?');
    $q->execute([$edit_id, $_SESSION['user_id']]);
    $edit_data = $q->fetch();
    if (!$edit_data) {
        set_flash('Prestasi tidak ditemukan.', 'error');
        redirect('achievements.php');
    }
}

$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
$nilai = function ($kolom, $default = '') use ($old, $edit_data) {
    return $old[$kolom] ?? ($edit_data[$kolom] ?? $default);
};

// Ambil semua prestasi milik pengguna
$q = db()->prepare('SELECT * FROM achievements WHERE user_id = ? ORDER BY tahun DESC, created_at DESC');
$q->execute([$_SESSION['user_id']]);
$prestasi = $q->fetchAll();

$mode_ubah = $edit_id > 0;
$judul_halaman = 'Prestasi & Penghargaan';
require __DIR__ . '/includes/header.php';
?>
<main class="page">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Prestasi & Kompetisi</h1>
                <p style="color: var(--text-muted); margin-top: .25rem;">Catat pencapaian lomba, kompetisi, sertifikasi, atau penghargaan resmi Anda.</p>
            </div>
        </div>

        <div class="ach-grid">
            <!-- Kolom Form Tambah/Ubah -->
            <div class="ach-form-wrap">
                <div class="panel">
                    <h2><?= $mode_ubah ? 'Ubah prestasi' : 'Tambah prestasi baru' ?></h2>
                    <form action="<?= url('actions/achievement-save.php') ?>" method="post" enctype="multipart/form-data" novalidate>
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $edit_id ?>">

                        <div class="field">
                            <label for="judul">Nama prestasi / kompetisi</label>
                            <input type="text" id="judul" name="judul" value="<?= e($nilai('judul')) ?>"
                                   maxlength="150" required placeholder="Contoh: Juara 1 KMIPN Bidang Animasi">
                        </div>

                        <div class="field">
                            <label for="tingkat">Tingkat</label>
                            <select id="tingkat" name="tingkat" required>
                                <option value="">Pilih tingkat prestasi</option>
                                <?php foreach (daftar_tingkat_prestasi() as $val => $label): ?>
                                    <option value="<?= e($val) ?>" <?= $nilai('tingkat', 'kampus') === $val ? 'selected' : '' ?>>
                                        <?= e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="field">
                            <label for="penyelenggara">Penyelenggara (opsional)</label>
                            <input type="text" id="penyelenggara" name="penyelenggara" value="<?= e($nilai('penyelenggara')) ?>"
                                   maxlength="120" placeholder="Contoh: Kemendikbudristek / Polnes">
                        </div>

                        <div class="field">
                            <label for="tahun">Tahun diraih</label>
                            <input type="number" id="tahun" name="tahun" value="<?= e($nilai('tahun', date('Y'))) ?>"
                                   min="2015" max="<?= date('Y') ?>" required>
                        </div>

                        <!-- Upload Berkas Sertifikat (KF-10) -->
                        <div class="field">
                            <label for="sertifikat">Unggah berkas bukti sertifikat (privat)</label>
                            
                            <label for="sertifikat" class="file-dropzone" id="sertifikatDropzone">
                                <div class="file-dropzone__icon" style="background: var(--accent-amber-soft); color: var(--accent-amber);">
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                        <line x1="16" y1="13" x2="8" y2="13"></line>
                                        <line x1="16" y1="17" x2="8" y2="17"></line>
                                        <polyline points="10 9 9 9 8 9"></polyline>
                                    </svg>
                                </div>
                                <div class="file-dropzone__text">
                                    <strong>Klik atau seret file sertifikat ke sini</strong>
                                    <small>Format PDF, JPG, PNG, atau WebP &bull; Maksimal 3 MB</small>
                                </div>
                                <span class="file-dropzone__btn" style="background: var(--accent-amber);">
                                    <span>Pilih Berkas Sertifikat 📄</span>
                                </span>
                                <span class="file-dropzone__filename" id="sertifikatFilename"></span>
                            </label>
                            <input type="file" id="sertifikat" name="sertifikat" class="file-dropzone__input" accept=".pdf,image/jpeg,image/png,image/webp">
                            
                            <small style="margin-top: .6rem;">File ini tersimpan aman secara privat dan hanya dapat dibuka oleh Admin untuk memverifikasi keaslian prestasi.</small>
                            <?php if ($mode_ubah && !empty($edit_data['sertifikat'])): ?>
                                <div style="margin-top: .5rem;">
                                    <a href="<?= url('actions/certificate-view.php?id=' . (int) $edit_data['id']) ?>" target="_blank" class="link-external">
                                        📄 Lihat Sertifikat yang Saat Ini Diunggah ↗
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn--primary"><?= $mode_ubah ? 'Simpan perubahan' : 'Ajukan prestasi' ?></button>
                            <?php if ($mode_ubah): ?>
                                <a href="<?= url('achievements.php') ?>" class="btn btn--ghost">Batal</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Kolom Daftar Prestasi -->
            <div class="ach-list-wrap">
                <div class="panel">
                    <h2>Daftar prestasi Anda (<?= count($prestasi) ?>)</h2>
                    <?php if (!$prestasi): ?>
                        <div class="panel__empty">
                            <p>Belum ada prestasi yang ditambahkan. Gunakan formulir di samping untuk menambahkan prestasi atau sertifikat pertamamu.</p>
                        </div>
                    <?php else: ?>
                        <ul class="plist">
                            <?php foreach ($prestasi as $p): ?>
                                <li>
                                    <div class="plist__info">
                                        <div style="display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; margin-bottom: .35rem;">
                                            <span class="badge badge--<?= e($p['tingkat']) ?>">
                                                <?= e(daftar_tingkat_prestasi()[$p['tingkat']] ?? ucfirst($p['tingkat'])) ?>
                                            </span>

                                            <!-- Label Status Verifikasi (KF-12) -->
                                            <?php if (($p['status_verifikasi'] ?? 'menunggu') === 'terverifikasi'): ?>
                                                <span class="badge badge--aktif">✓ Terverifikasi</span>
                                            <?php elseif (($p['status_verifikasi'] ?? '') === 'ditolak'): ?>
                                                <span class="badge badge--nonaktif">✕ Ditolak</span>
                                            <?php else: ?>
                                                <span class="badge badge--nasional">⏳ Menunggu Verifikasi Admin</span>
                                            <?php endif; ?>

                                            <span style="font-size: .85rem; color: var(--text-muted); font-weight: 600;">• <?= e($p['tahun']) ?></span>
                                        </div>

                                        <strong><?= e($p['judul']) ?></strong>

                                        <?php if (!empty($p['penyelenggara'])): ?>
                                            <small>Penyelenggara: <?= e($p['penyelenggara']) ?></small>
                                        <?php endif; ?>

                                        <?php if (!empty($p['sertifikat'])): ?>
                                            <div style="margin-top: .4rem;">
                                                <a href="<?= url('actions/certificate-view.php?id=' . (int) $p['id']) ?>" target="_blank" class="link-external" style="font-size: .82rem;">
                                                    📄 Lihat Bukti Sertifikat Privat ↗
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <small style="color: var(--text-muted); font-style: italic; margin-top: .2rem;">Belum ada lampiran sertifikat.</small>
                                        <?php endif; ?>
                                    </div>
                                    <div class="plist__actions">
                                        <a href="<?= url('achievements.php?id=' . (int) $p['id']) ?>" class="btn btn--ghost btn--small">Ubah</a>
                                        <form action="<?= url('actions/achievement-delete.php') ?>" method="post"
                                              data-confirm-title="Hapus prestasi ini?"
                                              data-confirm-nama="<?= e($p['judul']) ?>"
                                              data-confirm="Prestasi ini beserta lampiran sertifikatnya akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                            <button type="submit" class="btn btn--danger btn--small">Hapus</button>
                                        </form>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
