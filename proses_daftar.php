<?php
include '../koneksi.php';

// ambil data
$nama   = mysqli_real_escape_string($conn, $_POST['nama']);
$email  = mysqli_real_escape_string($conn, $_POST['email']);
$no_hp  = mysqli_real_escape_string($conn, $_POST['no_hp']);
$alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

// upload foto
$fotoName = null;
if (!empty($_FILES['foto']['name'])) {
    $ext       = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $fotoName  = time() . "_" . uniqid() . "." . $ext; // biar unik
    $fotoTmp   = $_FILES['foto']['tmp_name'];
    $folder    = "uploads/" . $fotoName;

    move_uploaded_file($fotoTmp, $folder);
}

// simpan ke tabel `user`
$query = "INSERT INTO user (nama, email, no_hp, alamat, foto, status) 
          VALUES ('$nama', '$email', '$no_hp', '$alamat', '$fotoName', 'pending')";
mysqli_query($conn, $query) or die(mysqli_error($conn));

// ambil ID terakhir
$id = mysqli_insert_id($conn);

// redirect ke kartu.php
header("Location: kartu.php?id=$id");
exit;
?>
