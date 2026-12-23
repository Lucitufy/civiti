<?php
require_once __DIR__ . '/includes/auth.php';

// Hapus seluruh data sesi, lalu mulai sesi baru hanya untuk pesan.
$_SESSION = [];
session_destroy();
session_start();
set_flash('Anda telah keluar.');
redirect('index.php');