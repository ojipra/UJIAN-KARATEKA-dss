<?php
session_start();
require_once('konek-db.php');
require_once('functions.php');

// Cek jika user memilih tahun & semester
if (isset($_POST['set_periode'])) {
    $_SESSION['tahun_aktif'] = $_POST['tahun'];
    $_SESSION['semester_aktif'] = $_POST['semester'];
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Jika belum ada, isi default
if (!isset($_SESSION['tahun_aktif'])) {
    $_SESSION['tahun_aktif'] = date('Y');
}
if (!isset($_SESSION['semester_aktif'])) {
    $_SESSION['semester_aktif'] = 'Ganjil';
}

?>