<?php
session_start();

// Hapus semua session
$_SESSION = array();

// Hancurkan session
session_destroy();

// Kembali ke halaman login utama
header("Location: login.php");
exit();
?>