<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Peserta</title>
  <style>
    /* Reset dasar */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background: #f5f6fa;
      color: #2f3640;
      padding: 20px;
    }

    h3 {
      margin-bottom: 15px;
      font-size: 22px;
      color: #273c75;
      text-align: center;
    }

    .card {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    thead {
      background: #273c75;
      color: #fff;
    }

    th, td {
      padding: 10px 12px;
      text-align: left;
      border-bottom: 1px solid #ddd;
      font-size: 14px;
    }

    tr:hover {
      background: #f1f2f6;
    }

    img {
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    .action-btn a {
      text-decoration: none;
      padding: 6px 12px;
      margin: 2px;
      border-radius: 6px;
      font-size: 13px;
      transition: 0.3s;
    }

    .tambah {
      background: #00a8ff;
      color: #fff;
    }

    .tambah:hover {
      background: #0097e6;
    }

    .edit {
      background: #fbc531;
      color: #2f3640;
    }

    .edit:hover {
      background: #e1b12c;
    }

    .delete {
      background: #e84118;
      color: #fff;
    }

    .delete:hover {
      background: #c23616;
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

  <div class="card">
    <h3>Data Pendaftar</h3>
    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Email</th>
          <th>No HP</th>
          <th>Alamat</th>
          <th>Foto</th>
          <th>Status</th>
          <th>Tgl Daftar</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $q = mysqli_query($conn, "SELECT * FROM user ORDER BY id DESC");
        $no = 1;
        while($r = mysqli_fetch_assoc($q)){
            echo "<tr>";
            echo "<td>".$no++."</td>";
            echo "<td>".htmlspecialchars($r['nama'])."</td>";
            echo "<td>".htmlspecialchars($r['email'])."</td>";
            echo "<td>".htmlspecialchars($r['no_hp'])."</td>";
            echo "<td>".substr(htmlspecialchars($r['alamat']),0,60)."</td>";

            // tampilkan foto
            if(!empty($r['foto'])){
                echo "<td><img src='../uploads/".htmlspecialchars($r['foto'])."' width='60'></td>";
            } else {
                echo "<td>-</td>";
            }

            echo "<td>".htmlspecialchars($r['status'])."</td>";
            echo "<td>".htmlspecialchars($r['tgl_daftar'])."</td>";

            echo "<td class='action-btn'>
                    <a href='tambah.php?id=".$r['id']."' class='tambah'>Tambah</a>
                    <a href='edit.php?id=".$r['id']."' class='edit'>Edit</a>
                    <a href='hapus.php?id=".$r['id']."' class='delete' onclick=\"return confirm('Yakin hapus data ini?')\">Hapus</a>
                  </td>";
            echo "</tr>";
        }
        
        ?>
      </tbody>
    </table>
    <div>
      <a href="dashboard.php" class="btn btn-secondary">← Kembali</a>
    </div>
  </div>

</body>
</html>
