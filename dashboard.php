
<?php
require_once __DIR__ . '/auth_check.php';

// Viewer hanya boleh mengakses beranda.php.
if ($_SESSION['role'] === 'viewer') {
    header("Location: beranda.php");
    exit();
}

require_once __DIR__ . '/users.php';

$nama = htmlspecialchars($_SESSION['user_nama'], ENT_QUOTES, 'UTF-8');
$role = $_SESSION['role'];

$userObj = new user();
$loginCount = $userObj->getLoginCount($_SESSION['user_id']);

echo "Hallo, selamat datang " . $nama;
echo "<br>Role: " . htmlspecialchars($role, ENT_QUOTES, 'UTF-8');

echo "<br>Anda sudah login sebanyak " . $loginCount . " kali (Database).";

$loginCount = isset($_COOKIE['login_count'])
    ? (int)$_COOKIE['login_count']
    : 0;

echo "<br>Anda sudah login sebanyak " . $loginCount . " kali.";

echo "<br><br>Halaman yang dapat diakses:";
echo "<br><a href='beranda.php'>Beranda</a>";

if ($role === 'admin' || $role === 'editor') {
    echo "<br><a href='editor.php'>Halaman Editor</a>";
}

if ($role === 'admin') {
    echo "<br><a href='admin.php'>Halaman Admin</a>";
}

echo "<br><br><a href='logout.php'>Logout</a>";
?>
