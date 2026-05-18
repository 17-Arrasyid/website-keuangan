<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit;
}

include 'koneksi.php';

$user_id = $_SESSION['id_user'];

$pemasukan = mysqli_query($conn,"
SELECT SUM(jumlah) as total
FROM transaksi
WHERE jenis='Pemasukan'
AND user_id='$user_id'
");

$dataPemasukan = mysqli_fetch_assoc($pemasukan);
$totalPemasukan = $dataPemasukan['total'] ?? 0;

$pengeluaran = mysqli_query($conn,"
SELECT SUM(jumlah) as total
FROM transaksi
WHERE jenis='Pengeluaran'
AND user_id='$user_id'
");

$dataPengeluaran = mysqli_fetch_assoc($pengeluaran);
$totalPengeluaran = $dataPengeluaran['total'] ?? 0;

$saldo = $totalPemasukan - $totalPengeluaran;

$dataPersen = mysqli_query($conn,"
SELECT * FROM persentase
WHERE user_id='$user_id'
");

$p = mysqli_fetch_assoc($dataPersen);

$persenTabungan = $p['tabungan'] ?? 30;
$persenKebutuhan = $p['kebutuhan'] ?? 50;
$persenHiburan = $p['hiburan'] ?? 20;

$tabungan = $totalPemasukan * $persenTabungan / 100;
$kebutuhan = $totalPemasukan * $persenKebutuhan / 100;
$hiburan = $totalPemasukan * $persenHiburan / 100;

$dataTarget = mysqli_query($conn,"
SELECT * FROM target LIMIT 1
");

$t = mysqli_fetch_assoc($dataTarget);

$target = $t['nominal'] ?? 0;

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
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Finance</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#0f172a;
    color:white;
}

.sidebar{
    width:250px;
    height:100vh;
    background:#111827;
    position:fixed;
    padding:25px;
}

.sidebar h2{
    margin-bottom:40px;
}

.sidebar a{
    display:block;
    color:#cbd5e1;
    text-decoration:none;
    margin-bottom:10px;
    padding:12px;
    border-radius:10px;
}

.sidebar a:hover{
    background:#1e293b;
    color:white;
}

.main{
    margin-left:270px;
    padding:30px;
}

.card-custom{
    background:#1e293b;
    border:none;
    border-radius:20px;
    color:white;
}

.form-control,
.form-select{
    background:#111827;
    border:none;
    color:white;
}

.form-control:focus,
.form-select:focus{
    background:#111827;
    color:white;
    box-shadow:none;
}

.form-control::placeholder{
    color:#94a3b8;
}

.progress{
    height:30px;
    background:#111827;
}

.progress-bar{
    font-weight:bold;
}

</style>

</head>

<body>

<div class="sidebar">

    <h2>Finance</h2>

    <a href="index.php">Dashboard</a>

    <a href="transaksi.php">Transaksi</a>

    <a href="statistik.php">Statistik</a>

    <a href="target.php">Target</a>

    <a href="logout.php">Logout</a>

</div>

<div class="main">

    <h1 class="mb-4">
        Halo, <?= $_SESSION['username'] ?> 👋
    </h1>

    <!-- CARD TOTAL -->

    <div class="row g-4 mb-4">

        <div class="col-md-4">

            <div class="card card-custom p-4">

                <h5>Total Saldo</h5>

                <h2>
                    Rp <?= number_format($saldo) ?>
                </h2>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-custom p-4">

                <h5>Pemasukan</h5>

                <h2>
                    Rp <?= number_format($totalPemasukan) ?>
                </h2>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-custom p-4">

                <h5>Pengeluaran</h5>

                <h2>
                    Rp <?= number_format($totalPengeluaran) ?>
                </h2>

            </div>

        </div>

    </div>

    <!-- TAMBAH TRANSAKSI -->

    <div class="card card-custom p-4 mb-4">

        <h4 class="mb-4">
            Tambah Transaksi
        </h4>

        <form action="tambah_transaksi.php" method="POST">

            <div class="row">

                <div class="col-md-3 mb-3">

                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           required>

                </div>

                <div class="col-md-3 mb-3">

                    <input type="text"
                           name="keterangan"
                           class="form-control"
                           placeholder="Keterangan"
                           required>

                </div>

                <div class="col-md-3 mb-3">

                    <select name="jenis"
                            class="form-select">

                        <option>Pemasukan</option>
                        <option>Pengeluaran</option>

                    </select>

                </div>

                <div class="col-md-3 mb-3">

                    <input type="number"
                           name="jumlah"
                           class="form-control"
                           placeholder="Jumlah"
                           required>

                </div>

            </div>

            <button type="submit"
                    class="btn btn-primary">

                Tambah Transaksi

            </button>

        </form>

    </div>

    <!-- PEMBAGIAN UANG -->

    <div class="row g-4">

        <div class="col-md-4">

            <div class="card card-custom p-4">

                <h5>
                    Tabungan (<?= $persenTabungan ?>%)
                </h5>

                <h3>
                    Rp <?= number_format($tabungan) ?>
                </h3>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-custom p-4">

                <h5>
                    Kebutuhan (<?= $persenKebutuhan ?>%)
                </h5>

                <h3>
                    Rp <?= number_format($kebutuhan) ?>
                </h3>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-custom p-4">

                <h5>
                    Hiburan (<?= $persenHiburan ?>%)
                </h5>

                <h3>
                    Rp <?= number_format($hiburan) ?>
                </h3>

            </div>

        </div>

    </div>

    <!-- EDIT PERSENTASE -->

    <div class="card card-custom p-4 mt-4">

        <h4 class="mb-4">
            Edit Persentase Keuangan
        </h4>

        <form action="update_persen.php" method="POST">

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label>Tabungan (%)</label>

                    <input type="number"
                           name="tabungan"
                           class="form-control"
                           value="<?= $persenTabungan ?>">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Kebutuhan (%)</label>

                    <input type="number"
                           name="kebutuhan"
                           class="form-control"
                           value="<?= $persenKebutuhan ?>">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Hiburan (%)</label>

                    <input type="number"
                           name="hiburan"
                           class="form-control"
                           value="<?= $persenHiburan ?>">

                </div>

            </div>

            <button type="submit"
                    class="btn btn-primary">

                Simpan Persentase

            </button>

        </form>

    </div>

    <!-- PROGRESS TARGET -->

    <div class="card card-custom p-4 mt-4">

        <h4 class="mb-4">
            Progress Target Tabungan
        </h4>

        <div class="progress mb-3">

            <div class="progress-bar"
                 style="width:<?= $progress ?>%">

                <?= round($progress) ?>%

            </div>

        </div>

        <h5>

            Rp <?= number_format($tabungan) ?>

            /

            Rp <?= number_format($target) ?>

        </h5>

    </div>

</div>

</body>
</html>