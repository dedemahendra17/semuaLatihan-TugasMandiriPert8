<?php
require_once __DIR__ . '/auth_check.php';

// Admin dan editor boleh mengakses editor.php.
if ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'editor') {
    http_response_code(403);
    exit('Akses ditolak');
}

echo "Selamat datang di halaman Editor, " . htmlspecialchars($_SESSION['user_nama'], ENT_QUOTES, 'UTF-8');
echo "<br><a href='dashboard.php'>Kembali ke Dashboard</a>";
echo "<br><a href='logout.php'>Logout</a>";
?>
