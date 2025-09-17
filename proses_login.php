<?php
session_start();
include '../koneksi.php';

if (!isset($_POST['login'])) { 
    header('Location: login_admin.php'); 
    exit; 
}

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

$res = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' LIMIT 1");

if (!$res) {
    die("Query error: " . mysqli_error($conn));
}

if (mysqli_num_rows($res) == 1) {
    $row = mysqli_fetch_assoc($res);

    // Debug sementara
    // var_dump($row['password']);
    // var_dump($password);
    // die();

    if (password_verify($password, $row['password'])) {
        $_SESSION['admin'] = $row['username'];
        header('Location: dashboard.php');
        exit;
    } else {
        echo "<script>alert('Password salah');window.location='login_admin.php';</script>";
    }
} else {
    echo "<script>alert('Username tidak ditemukan');window.location='login_admin.php';</script>";
}
?>
