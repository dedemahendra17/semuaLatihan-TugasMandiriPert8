
<?php
require_once __DIR__ . '/auth_check.php';

if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Akses ditolak');
}

require_once __DIR__ . '/users.php';

$userObj = new user();

$id = (int)($_GET['id'] ?? 0);

$data = $userObj->getUserById($id);

if (!$data) {
    exit('Pengguna tidak ditemukan.');
}
?>

<h3>Edit Pengguna</h3>

<form method="POST" action="proses_edit_user.php">
    <input type="hidden" name="id"
        value="<?php echo $data['id']; ?>">

    Nama:
    <input type="text" name="nama"
        value="<?php echo htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8'); ?>"
        required><br><br>

    Email:
    <input type="email" name="email"
        value="<?php echo htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8'); ?>"
        required><br><br>

    Password Baru:
    <input type="password" name="password"
        placeholder="Kosongkan jika tidak diubah"><br><br>

    Role:
    <select name="role">
        <option value="admin" <?php if ($data['role'] === 'admin') echo 'selected'; ?>>Admin</option>
        <option value="editor" <?php if ($data['role'] === 'editor') echo 'selected'; ?>>Editor</option>
        <option value="viewer" <?php if ($data['role'] === 'viewer') echo 'selected'; ?>>Viewer</option>
    </select><br><br>

    <button type="submit">Simpan Perubahan</button>
</form>

<br>
<a href="admin.php">Kembali ke Admin</a>
