<?php
$host = "localhost";
$user = "root"; // ganti sesuai username MySQL kamu
$pass = "";     // ganti jika MySQL kamu ada password
$db   = "crud01";

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
