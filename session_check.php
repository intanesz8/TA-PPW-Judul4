<?php
session_start();

// Timeout 30 menit
$timeout = 1800;

// Jika tidak ada aktivitas sebelumnya, set sekarang
if (!isset($_SESSION['last_activity'])) {
    $_SESSION['last_activity'] = time();
}

if (time() - $_SESSION['last_activity'] > $timeout) {
    session_unset();
    session_destroy();
    header("Location: index.php?timeout=1");
    exit;
}

// Update timestamp aktivitas
$_SESSION['last_activity'] = time();

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
?>
