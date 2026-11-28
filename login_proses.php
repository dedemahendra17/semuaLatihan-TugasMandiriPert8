<?php
ini_set('session.use_strict_mode', 1);
ini_set('session.use_only_cookies', 1);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

require_once __DIR__ . '/users.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $userObj = new user();
    $loggedInUser = $userObj->login($email, $password);

    if ($loggedInUser) {

    // Login Counter menggunakan Cookie
    $n = isset($_COOKIE['login_count'])
        ? (int)$_COOKIE['login_count'] + 1
        : 1;

    setcookie('login_count', $n, time() + 30 * 24 * 3600, '/');

    // Menambahkan jumlah login ke database
    $userObj->incrementLoginCount($loggedInUser['id']);

    session_regenerate_id(true);

        $_SESSION['login'] = true;
        $_SESSION['is_login'] = true;
        $_SESSION['user_id'] = $loggedInUser['id'];
        $_SESSION['last_activity'] = time();
        $_SESSION['login_time'] = time();
        $_SESSION['user'] = $loggedInUser['nama'];
        $_SESSION['user_nama'] = $loggedInUser['nama'];
        $_SESSION['user_email'] = $loggedInUser['email'];
        $_SESSION['role'] = $loggedInUser['role'];

        header("Location: dashboard.php");
        exit();
    } else {
        echo "Email atau password salah. <a href='login.php'>Kembali ke Login</a>";
    }
}
?>
