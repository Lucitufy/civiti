<?php
// Pengecekan login dan role. Pakai di halaman yang perlu dilindungi.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

function is_login(): bool
{
    return isset($_SESSION['user_id']);
}

function is_admin(): bool
{
    return is_login() && ($_SESSION['role'] ?? '') === 'admin';
}

// Taruh di baris atas halaman mahasiswa: require_login();
function require_login(): void
{
    if (!is_login()) {
        set_flash('Silakan masuk terlebih dahulu.', 'error');
        redirect('login.php');
    }
}

// Taruh di baris atas halaman admin: require_admin();
function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        exit('Akses ditolak.');
    }
}