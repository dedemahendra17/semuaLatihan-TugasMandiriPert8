
<?php
require_once __DIR__ . '/auth_check.php';

// Hanya admin yang boleh menghapus pengguna.
if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Akses ditolak');
}

require_once __DIR__ . '/users.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        exit('ID pengguna tidak valid.');
    }

    $userObj = new user();

    $hasil = $userObj->deleteUser($id);

    if ($hasil) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Gagal menghapus pengguna.";
    }
} else {
    header("Location: admin.php");
    exit();
}
?>
