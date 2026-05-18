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

$dataPersen = mysqli_query($conn,"
SELECT * FROM persentase LIMIT 1
");

$p = mysqli_fetch_assoc($dataPersen);

$persenTabungan = $p['tabungan'] ?? 30;
$persenKebutuhan = $p['kebutuhan'] ?? 50;
$persenHiburan = $p['hiburan'] ?? 20;
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Statistik</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
    margin-bottom:30px;
}

canvas{
    max-height:400px;
}

</style>

</head>

<body>

<h1 class="mb-4">
Statistik Keuangan
</h1>

<div class="card">

    <h4 class="mb-4">
        Pemasukan vs Pengeluaran
    </h4>

    <canvas id="barChart"></canvas>

</div>

<div class="card">

    <h4 class="mb-4">
        Pembagian Keuangan
    </h4>

    <canvas id="pieChart"></canvas>

</div>

<script>

const barChart = document.getElementById('barChart');

new Chart(barChart, {

    type: 'bar',

    data: {

        labels: ['Pemasukan', 'Pengeluaran'],

        datasets: [{

            label: 'Jumlah',

            data: [
                <?= $totalPemasukan ?>,
                <?= $totalPengeluaran ?>
            ],

            borderWidth: 1

        }]

    },

    options: {
        responsive: true
    }

});

const pieChart = document.getElementById('pieChart');

new Chart(pieChart, {

    type: 'pie',

    data: {

        labels: [
            'Tabungan',
            'Kebutuhan',
            'Hiburan'
        ],

        datasets: [{

            data: [
                <?= $persenTabungan ?>,
                <?= $persenKebutuhan ?>,
                <?= $persenHiburan ?>
            ]

        }]

    }

});

</script>

</body>
</html>