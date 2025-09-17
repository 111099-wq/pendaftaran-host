<?php
include "../koneksi.php";

// Ambil ID user
$id = $_GET['id'];

// Query ambil foto
$query = mysqli_query($conn, "SELECT foto FROM user WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

// Tampilkan sebagai gambar
header("Content-type: image/jpeg"); 
echo $data['foto'];
?>
