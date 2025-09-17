<?php
// koneksi ke database
include '../koneksi.php';

// ambil id dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// ambil data peserta berdasarkan id
$sql = "SELECT * FROM user WHERE id=$id";
$result = mysqli_query($conn, $sql) or die("Query error: " . mysqli_error($conn));
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data dengan ID $id tidak ditemukan di tabel user.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kartu Pendaftaran</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #4facfe, #00f2fe);
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .card {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      max-width: 450px;
      width: 100%;
    }
    h2 {
      margin-bottom: 20px;
      color: #333;
    }
    .foto {
      width: 100px;
      height: 120px;
      object-fit: cover;
      border-radius: 8px;
      border: 2px solid #ddd;
      margin-bottom: 15px;
    }
    .info {
      text-align: left;
      margin: 10px 0;
    }
    .info b {
      display: inline-block;
      width: 120px;
    }
    .btn {
      display: inline-block;
      margin: 15px 8px 0 8px;
      padding: 10px 18px;
      border: none;
      border-radius: 8px;
      text-decoration: none;
      font-size: 14px;
      cursor: pointer;
      transition: 0.3s;
    }
    .btn-pdf {
      background: #007bff;
      color: #fff;
    }
    .btn-pdf:hover {
      background: #0056b3;
    }
    .btn-back {
      background: #6c757d;
      color: #fff;
    }
    .btn-back:hover {
      background: #5a6268;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>Kartu Pendaftaran</h2>

    <!-- Data peserta -->
    <div class="info"><b>Nama:</b> <?php echo htmlspecialchars($data['nama']); ?></div>
    <div class="info"><b>Email:</b> <?php echo htmlspecialchars($data['email']); ?></div>
    <div class="info"><b>No HP:</b> <?php echo htmlspecialchars($data['no_hp']); ?></div>
    <div class="info"><b>Alamat:</b> <?php echo htmlspecialchars($data['alamat']); ?></div>
    <div class="info"><b>Status:</b> <?php echo htmlspecialchars($data['status']); ?></div>
    <div class="info"><b>Tanggal Daftar:</b> <?php echo htmlspecialchars($data['tgl_daftar']); ?></div>

    <!-- Tombol -->
    <div>
      <a href="cetak_pdf.php?id=<?php echo $data['id']; ?>" class="btn btn-pdf">📄 Cetak PDF</a>
      <a href="../beranda.php" class="btn btn-back">← Kembali</a>
    </div>
  </div>
</body>
</html>
