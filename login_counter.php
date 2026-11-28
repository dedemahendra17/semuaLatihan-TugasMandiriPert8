
<?php
$n = isset($_COOKIE['login_count'])
    ? (int)$_COOKIE['login_count'] + 1
    : 1;

setcookie('login_count', $n, time() + 30 * 24 * 3600, '/');

echo "Anda sudah login sebanyak $n kali.";
?>
