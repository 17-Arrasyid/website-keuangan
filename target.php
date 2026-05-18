<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit;
}

include 'koneksi.php';

$user_id = $_SESSION['id_user'];

$dataTarget = mysqli_query($conn,"
SELECT * FROM target LIMIT 1
");

$t = mysqli_fetch_assoc($dataTarget);

$target = $t['nominal'] ?? 0;

$pemasukan = mysqli_query($conn,"
SELECT SUM(jumlah) as total
FROM transaksi
WHERE jenis='Pemasukan'
AND user_id='$user_id'
");

$dataPemasukan = mysqli_fetch_assoc($pemasukan);

$totalPemasukan = $dataPemasukan['total'] ?? 0;

$dataPersen = mysqli_query($conn,"
SELECT * FROM target
WHERE user_id='$user_id'
");

$p = mysqli_fetch_assoc($dataPersen);

$persenTabungan = $p['tabungan'] ?? 30;

$tabungan = $totalPemasukan * $persenTabungan / 100;

$progress = 0;

if($target > 0){

    $progress = ($tabungan / $target) * 100;

    if($progress > 100){
        $progress = 100;
    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Target Tabungan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#0f172a;
    color:white;
    padding:30px;
}

.card{
    background:#1e293b;
    border:none;
    border-radius:20px;
    padding:30px;
    color:white;
}

.form-control{
    background:#111827;
    border:none;
    color:white;
}

.form-control:focus{
    background:#111827;
    color:white;
    box-shadow:none;
}

.progress-bar{
    color:white;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="card">

    <h2 class="mb-4">
        Target Tabungan
    </h2>

    <form action="update_target.php" method="POST">

        <input type="number"
               name="target"
               class="form-control mb-3"
               value="<?= $target ?>">

        <button type="submit"
                class="btn btn-success w-100">

            Simpan Target

        </button>

    </form>

    <hr class="my-4">

    <h5 class="mb-3">
        Progress Target
    </h5>

    <div class="progress mb-3">

        <div class="progress-bar"
             style="width:<?= $progress ?>%">

            <?= round($progress) ?>%

        </div>

    </div>

    <p>

        Rp <?= number_format($tabungan) ?>

        /

        Rp <?= number_format($target) ?>

    </p>

</div>

</body>
</html>