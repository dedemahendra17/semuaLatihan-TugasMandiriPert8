
<?php
require_once __DIR__ . '/auth_check.php';

// Hanya admin yang boleh menambahkan pengguna.
if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Akses ditolak');
}

require_once __DIR__ . '/users.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'viewer';

    $userObj = new user();

    $hasil = $userObj->createUser(
        $nama,
        $email,
        $password,
        $role
    );

    if ($hasil) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Gagal menambahkan pengguna.";
    }
}
?>
