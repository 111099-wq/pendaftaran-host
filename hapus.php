<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location:login_admin.php'); exit; }
include __DIR__.'/../koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT foto FROM user WHERE id='$id'"));

if ($data['foto'] && file_exists("../uploads/".$data['foto'])) {
    unlink("../uploads/".$data['foto']); // hapus file foto
}
mysqli_query($conn,"DELETE FROM user WHERE id='$id'");
header("Location: dashboard.php");
