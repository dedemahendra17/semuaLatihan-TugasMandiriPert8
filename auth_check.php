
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

$idleTimeout = 2 * 60;
$absoluteTimeout = 30 * 60;

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

$idleExpired = !isset($_SESSION['last_activity']) ||
    (time() - $_SESSION['last_activity']) >= $idleTimeout;

$absoluteExpired = !isset($_SESSION['login_time']) ||
    (time() - $_SESSION['login_time']) >= $absoluteTimeout;

if ($idleExpired || $absoluteExpired) {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();

        setcookie(
    session_name(),
    '',
    [
        'expires' => time() - 42000,
        'path' => $p['path'],
        'domain' => $p['domain'],
        'secure' => $p['secure'],
        'httponly' => $p['httponly'],
        'samesite' => $p['samesite']
    ]
);
    }

    session_destroy();

    header("Location: login.php?timeout=1");
    exit();
}

$_SESSION['last_activity'] = time();
?>
