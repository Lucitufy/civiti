<?php
// Cara pakai di halaman: $judul_halaman = 'Judul'; require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/auth.php';
$judul_halaman = $judul_halaman ?? 'CIVITI';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul_halaman) ?> | CIVITI</title>
    
    <!-- Favicon Resmi CIVITI -->
    <link rel="icon" type="image/png" href="<?= url('assets/img/favicon.png') ?>">
    <link rel="apple-touch-icon" href="<?= url('assets/img/logo.png') ?>">

    <!-- Script Deteksi Tema Anti-Kedip (FOUC Prevention) -->
    <script>
        (function() {
            var saved = localStorage.getItem('civiti-theme');
            var prefDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            var theme = saved ? saved : (prefDark ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>
<?php require __DIR__ . '/navbar.php'; ?>
<?php if ($flash): ?>
    <div class="flash flash--<?= e($flash['jenis']) ?>" role="status"><?= e($flash['pesan']) ?></div>
<?php endif; ?>
