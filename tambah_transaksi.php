<?php
session_start();
include 'koneksi.php';

$user_id = $_SESSION['id_user'];

$tanggal = $_POST['tanggal'];
$keterangan = $_POST['keterangan'];
$jenis = $_POST['jenis'];
$jumlah = $_POST['jumlah'];

mysqli_query($conn,
"INSERT INTO transaksi
(user_id,tanggal,keterangan,jenis,jumlah)
VALUES
('$user_id','$tanggal','$keterangan','$jenis','$jumlah')");

header("Location:index.php");
?>