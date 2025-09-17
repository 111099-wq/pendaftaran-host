<?php
include '../koneksi.php';
require_once(__DIR__ . '/fpdf186/fpdf.php');

// Pastikan ID ada
if (!isset($_GET['id'])) {
    exit('ID tidak ditemukan');
}
$id = intval($_GET['id']);

// Ambil data peserta
$res = mysqli_query($conn, "SELECT * FROM user WHERE id=$id");
if (mysqli_num_rows($res) == 0) exit('Data tidak ditemukan');
$row = mysqli_fetch_assoc($res);

// Pastikan BASE_URL ada
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    define('BASE_URL', $protocol . $_SERVER['HTTP_HOST']);
}

// Buat QR code ke URL kartu
$codeText = BASE_URL . "/kartu.php?id=" . $id;

// Simpan QR di folder 'tmp'
$tmpDir = __DIR__ . '/tmp';
if (!is_dir($tmpDir)) {
    mkdir($tmpDir, 0755, true);
}
$qrFile = $tmpDir . "/qrcode_" . $id . ".png";


// Buat PDF
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Kartu Pendaftaran', 0, 1, 'C');

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(40, 10, 'Nama', 0, 0);
$pdf->Cell(0, 10, ': ' . $row['nama'], 0, 1);

$pdf->Cell(40, 10, 'Email', 0, 0);
$pdf->Cell(0, 10, ': ' . $row['email'], 0, 1);

$pdf->Cell(40, 10, 'No HP', 0, 0);
$pdf->Cell(0, 10, ': ' . $row['no_hp'], 0, 1);

$pdf->Cell(40, 10, 'Tanggal', 0, 0);
$pdf->Cell(0, 10, ': ' . $row['tgl_daftar'], 0, 1);

$pdf->Ln(5);

// Foto peserta
if (!empty($row['foto']) && file_exists(__DIR__ . '/uploads/' . $row['foto'])) {
    $pdf->Image(__DIR__ . '/uploads/' . $row['foto'], 10, 70, 30, 30);
}

// QR code
if (file_exists($qrFile)) {
    $pdf->Image($qrFile, 160, 70, 30, 30, 'PNG');
}

$pdf->SetY(110);
$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(0, 6, 'Tunjukkan kartu ini saat registrasi di lokasi.', 0, 1);

// Output PDF
$pdf->Output('I', 'kartu_pendaftaran_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $row['nama']) . '.pdf');

// Hapus QR sementara
@unlink($qrFile);

?>