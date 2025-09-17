<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah Data</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container py-4">

  <h2>Tambah Pendaftar</h2>
  <form method="post">
    <div class="mb-3">
      <label>Nama</label>
      <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>No HP</label>
      <input type="text" name="no_hp" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Tanggal</label>
      <input type="date" name="tanggal" class="form-control" required>
    </div>
    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>

  <?php
  if (isset($_POST['simpan'])) {
      $nama = $_POST['nama'];
      $email = $_POST['email'];
      $no_hp = $_POST['no_hp'];
      $tanggal = $_POST['tanggal'];

      $sql = "INSERT INTO pendaftar (nama,email,no_hp,tanggal) 
              VALUES ('$nama','$email','$no_hp','$tanggal')";
      mysqli_query($conn, $sql);
      echo "<script>alert('Data berhasil disimpan'); window.location='index.php';</script>";
  }
  ?>
</body>
</html>
