<?php
session_start();

include 'koneksi.php';

$user_id = $_SESSION['id_user'];

$tabungan = $_POST['tabungan'];
$kebutuhan = $_POST['kebutuhan'];
$hiburan = $_POST['hiburan'];

mysqli_query($conn,"
UPDATE persentase
SET
tabungan='$tabungan',
kebutuhan='$kebutuhan',
hiburan='$hiburan'
WHERE user_id='$user_id'
");

header("Location:index.php");
exit;
?>