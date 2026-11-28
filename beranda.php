<?php
require_once __DIR__ . '/auth_check.php';

// Semua role (admin, editor, viewer) boleh mengakses beranda.php.
echo "Selamat datang di halaman Beranda, " . htmlspecialchars($_SESSION['user_nama'], ENT_QUOTES, 'UTF-8');
echo "<br>Role: " . htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8');
echo "<br><a href='dashboard.php'>Kembali ke Dashboard</a>";
echo "<br><a href='logout.php'>Logout</a>";
?>