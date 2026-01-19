<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_sekolah";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Base URL helper
function base_url($path = '') {
    return "/Ahmad%20Shawity_Praktikum/" . $path;
}

// Security Helper
function anti_injection($data) {
    global $koneksi;
    return mysqli_real_escape_string($koneksi, stripslashes(strip_tags(htmlspecialchars($data, ENT_QUOTES))));
}
?>
