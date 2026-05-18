<?php
session_start();

if(!isset($_SESSION['login'])){

    header("Location: login.php");
    exit;
}

if($_SESSION['role'] != 'user'){

    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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
    padding:12px;
    border-radius:10px;
    margin-bottom:10px;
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

</style>

</head>

<body>

<div class="sidebar">

    <h2>
        <i class="bi bi-person-circle"></i>
        User
    </h2>

    <a href="user.php">

        <i class="bi bi-grid"></i>
        Dashboard

    </a>

    <a href="transaksi.php">

        <i class="bi bi-cash-stack"></i>
        Transaksi

    </a>

    <a href="logout.php">

        <i class="bi bi-box-arrow-right"></i>
        Logout

    </a>

</div>

<div class="main">

    <div class="mb-4">

        <h1>User Dashboard</h1>

        <p class="text-secondary">

            Selamat datang,
            <?= $_SESSION['username']; ?> 👋

        </p>

    </div>

    <div class="row g-4">

        <div class="col-md-6">

            <div class="card card-custom p-4">

                <h4>
                    <i class="bi bi-wallet2"></i>
                    Kelola Transaksi
                </h4>

                <p class="text-secondary">
                    Tambahkan pemasukan dan pengeluaran keuangan.
                </p>

                <a href="transaksi.php"
                   class="btn btn-primary">

                    Buka Transaksi

                </a>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card card-custom p-4">

                <h4>
                    <i class="bi bi-person"></i>
                    Akun Saya
                </h4>

                <p class="text-secondary">
                    Login sebagai user biasa.
                </p>

            </div>

        </div>

    </div>

</div>

</body>
</html>