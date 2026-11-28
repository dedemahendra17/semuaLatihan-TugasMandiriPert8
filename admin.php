<?php
require_once __DIR__ . '/auth_check.php';

// Hanya admin yang boleh mengakses admin.php.
if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Akses ditolak');
}

require_once __DIR__ . '/users.php';

$userObj = new user();

echo "Selamat datang di halaman Admin, " .
    htmlspecialchars($_SESSION['user_nama'], ENT_QUOTES, 'UTF-8');

echo "<h3>Daftar Pengguna</h3>";

$userObj->getALLusers();

echo "<h3>Tambah Pengguna</h3>";

echo "
<form method='POST' action='tambah_user.php'>
    Nama: <input type='text' name='nama' required><br><br>

    Email: <input type='email' name='email' required><br><br>

    Password: <input type='password' name='password' required><br><br>

    Role:
    <select name='role'>
        <option value='admin'>Admin</option>
        <option value='editor'>Editor</option>
        <option value='viewer' selected>Viewer</option>
    </select><br><br>

    <button type='submit'>Tambah Pengguna</button>
</form>
";

echo "<br><a href='dashboard.php'>Kembali ke Dashboard</a>";
echo "<br><a href='logout.php'>Logout</a>";
?>
