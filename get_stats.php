<?php
include __DIR__. '/../koneksi.php';

$data = [];
$labels = [];

// ambil data 7 hari terakhir
for ($i=6; $i>=0; $i--) {
    $tanggal = date('Y-m-d', strtotime("-$i days"));
    $labels[] = $tanggal;
    $q = mysqli_query($conn, "SELECT COUNT(*) as jml FROM user WHERE DATE(tgl_daftar)='$tanggal'");
    $row = mysqli_fetch_assoc($q);
    $data[] = $row['jml'];
}

echo json_encode([
    'labels' => $labels,
    'data' => $data
]);

