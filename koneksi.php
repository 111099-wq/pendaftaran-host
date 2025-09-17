<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pendaftaran";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Konfigurasi
define('WA_API_TOKEN', 'ISI_API_KEY_FONNTE_KAMU'); // ganti dengan token mu
define('BASE_URL', 'http://localhost/pendaftaran'); // ganti sesuai path lokal/ngrok
?>