<?php
include __DIR__. '/../koneksi.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=pendaftar_'.date('Ymd_His').'.csv');

$output = fopen('php://output', 'w');
fputcsv($output, array('ID','Nama','Email','No HP','Alamat','Status','Tgl Daftar'));

$q = mysqli_query($conn, "SELECT * FROM user ORDER BY id ASC");
while($r = mysqli_fetch_assoc($q)){
    fputcsv($output, array($r['id'],$r['nama'],$r['email'],$r['no_hp'],$r['alamat'],$r['status'],$r['tgl_daftar']));
}
fclose($output);
exit;
?>