<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Pendaftaran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
    }
    .form-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
      padding: 30px;
      width: 100%;
      max-width: 450px;
      animation: fadeIn 0.8s ease-in-out;
    }
    .form-card h2 {
      font-weight: 600;
      color: #2a5298;
      margin-bottom: 20px;
      text-align: center;
    }
    .btn-submit {
      background: #2a5298;
      border: none;
      transition: 0.3s;
    }
    .btn-submit:hover {
      background: #1e3c72;
      transform: scale(1.03);
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
    /* Media Query untuk tablet */
    @media (max-width: 900px) {
      .container {
        grid-template-columns: 1fr 1fr;
      }
    }
    /* Media Query untuk hp */
    @media (max-width: 600px) {
      nav {
        flex-direction: column;
        align-items: center;
      }

      .container {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="form-card">
    <h2>Form Pendaftaran</h2>
    
    <form action="proses_daftar.php" method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">No HP</label>
        <input type="text" name="no_hp" class="form-control" placeholder="081234567890" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" rows="3" required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Foto (jpg/png, max 2MB)</label>
        <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png" required>
      </div>
      <button type="submit" class="btn btn-submit w-100 py-2">Daftar</button>
    </form>
  </div>
</body>
</html>
