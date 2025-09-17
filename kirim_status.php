<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login_admin.php'); exit;
}
include __DIR__.'/../koneksi.php';

require __DIR__ . '/phpmailer/src/Exception.php';
require __DIR__ . '/phpmailer/src/PHPMailer.php';
require __DIR__ . '/phpmailer/src/SMTP.php';



use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_GET['id']) || !isset($_GET['status'])) {
    die("Data tidak lengkap");
}

$id = intval($_GET['id']);
$status = ($_GET['status'] == 'diterima') ? 'Diterima' : 'Ditolak';

// ambil data user
$q = mysqli_query($conn, "SELECT * FROM user WHERE id=$id");
$user = mysqli_fetch_assoc($q);
if (!$user) die("User tidak ditemukan");

// update status di database
mysqli_query($conn, "UPDATE user SET status='$status' WHERE id=$id");

// kirim email
$mail = new PHPMailer(true);
try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'lpkcti05@gmail.com'; 
    $mail->Password   = 'lpkcti633'; // harus pakai App Password Gmail
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Recipients
    $mail->setFrom('lpkcti05@gmail.com', 'Admin PKL');
    $mail->addAddress($user['email'], $user['nama']);

    // Content
    $mail->isHTML(true);
    if ($status == 'Diterima') {
        $mail->Subject = "Hasil Seleksi PKL - Diterima";
        $mail->Body    = "Halo <b>".$user['nama']."</b>,<br><br>
                         Selamat! Anda <b>DITERIMA</b> untuk PKL.<br><br>
                         Terima kasih.";
    } else {
        $mail->Subject = "Hasil Seleksi PKL - Ditolak";
        $mail->Body    = "Halo <b>".$user['nama']."</b>,<br><br>
                         Mohon maaf, Anda <b>TIDAK DITERIMA</b> untuk PKL.<br><br>
                         Semoga sukses ke depannya.";
    }

    $mail->send();
    echo "<script>alert('Status berhasil diperbarui dan email terkirim'); window.location='dashboard.php';</script>";
} catch (Exception $e) {
    echo "Gagal kirim email. Error: {$mail->ErrorInfo}";
}
