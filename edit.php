<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location:login_admin.php'); exit; }
include __DIR__.'/../koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM user WHERE id='$id'"));

if (isset($_POST['update'])) {
    $nama   = $_POST['nama'];
    $email  = $_POST['email'];
    $no_hp  = $_POST['no_hp'];
    $alamat = $_POST['alamat'];
    $status = $_POST['status'];

    $foto = $data['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $foto = time()."_".basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/".$foto);
    }

    mysqli_query($conn,"UPDATE user SET 
        nama='$nama', email='$email', no_hp='$no_hp',
        alamat='$alamat', foto='$foto', status='$status'
        WHERE id='$id'");
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Data</title></head>
<body>
  <h2>Edit Data Pendaftar</h2>
  <form method="post" enctype="multipart/form-data">
    Nama: <input type="text" name="nama" value="<?= $data['nama'] ?>"><br><br>
    Email: <input type="email" name="email" value="<?= $data['email'] ?>"><br><br>
    No HP: <input type="text" name="no_hp" value="<?= $data['no_hp'] ?>"><br><br>
    Alamat: <textarea name="alamat"><?= $data['alamat'] ?></textarea><br><br>
    Foto: <input type="file" name="foto"><br>
    <?= $data['foto']? "<img src='../uploads/".$data['foto']."' width='60'>" : "" ?><br><br>
    Status: <select name="status">
        <option <?= $data['status']=="Pending"?"selected":"" ?>>Pending</option>
        <option <?= $data['status']=="Diterima"?"selected":"" ?>>Diterima</option>
        <option <?= $data['status']=="Ditolak"?"selected":"" ?>>Ditolak</option>
    </select><br><br>
    <button type="submit" name="update">Update</button>
  </form>
</body>
</html>
