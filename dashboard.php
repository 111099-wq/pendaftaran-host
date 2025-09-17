<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin Pelatihan</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">Admin Pelatihan</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
              data-bs-target="#navbarNav" aria-controls="navbarNav" 
              aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="data_peserta.php">Peserta</a></li>
          <li class="nav-item"><a class="nav-link" href="statistik.php">Statistik</a></li>
          <li class="nav-item"><a class="nav-link" href="export_csv.php">Export csv</a></li>
          <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Konten Dashboard -->
  <div class="container mt-4">
    <h2 class="mb-4">Selamat Datang di Dashboard Admin Pelatihan</h2>

    <div class="row">
      <!-- Card Peserta -->
      <div class="col-md-3">
        <div class="card text-bg-info shadow mb-4">
          <div class="card-body text-center">
            <h5 class="card-title">Peserta</h5>
            <p>Total Peserta Terdaftar</p>
            <a href="data_peserta.php" class="btn btn-light btn-sm">Lihat Data</a>
          </div>
        </div>
      </div>
      <!-- Card Program -->
      <div class="col-md-3">
        <div class="card text-bg-success shadow mb-4">
          <div class="card-body text-center">
            <h5 class="card-title">Statistik</h5>
            <p>Kumpulan data</p>
            <a href="statistik.php" class="btn btn-light btn-sm">Statistik</a>
          </div>
        </div>
      </div>

    <!-- Bagian Laporan -->
    <div class="card shadow">
      <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Laporan Pendaftaran Terbaru</h5>
      </div>
      <div class="card-body">
        <table class="table table-striped table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Peserta</th>
              <th>Tanggal Daftar</th>
              <th>Status</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>

  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
