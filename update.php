<?php
include 'koneksi.php';

$id = $_POST['id'];
$tanggal = $_POST['tanggal'];
$keterangan = $_POST['keterangan'];
$jenis = $_POST['jenis'];
$jumlah = $_POST['jumlah'];

mysqli_query($conn,"
UPDATE transaksi
SET
tanggal='$tanggal',
keterangan='$keterangan',
jenis='$jenis',
jumlah='$jumlah'
WHERE id='$id'
");

header("Location:transaksi.php");
exit;
?>