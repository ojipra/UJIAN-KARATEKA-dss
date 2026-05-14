<?php
session_start();

if (isset($_POST['tahun'])) {
    $_SESSION['tahun_aktif'] = $_POST['tahun'];
}

// Kembali ke halaman sebelumnya
$referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header("Location: $referer");
exit;
