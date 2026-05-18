<?php
session_start();

include 'koneksi.php';

$user_id = $_SESSION['id_user'];

$target = $_POST['target'];

mysqli_query($conn,"
UPDATE target
SET nominal='$target'
WHERE user_id='$user_id'
");

header("Location:target.php");
exit;
?>