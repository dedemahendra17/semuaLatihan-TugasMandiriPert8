
<?php
require_once __DIR__ . '/auth_check.php';

// Hanya admin yang boleh mengubah data pengguna.
if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Akses ditolak');
}

require_once __DIR__ . '/users.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($id <= 0 || $nama === '' || $email === '') {
        exit('Data tidak valid.');
    }

    $userObj = new user();

    $hasil = $userObj->updateUser(
        $id,
        $nama,
        $email,
        $role,
        $password
    );

    if ($hasil) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Gagal memperbarui data pengguna.";
    }
} else {
    header("Location: admin.php");
    exit();
}
?>
