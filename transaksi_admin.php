<?php
session_start();
include 'koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Semua Transaksi</title>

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

.table{
    color:white;
}

.table tbody tr{
    background:#111827;
}

</style>

</head>
<body>

<div class="sidebar">

    <h2>
        <i class="bi bi-shield-lock"></i>
        Admin
    </h2>

    <a href="admin.php">
        <i class="bi bi-grid"></i>
        Dashboard
    </a>

    <a href="users.php">
        <i class="bi bi-people"></i>
        Users
    </a>

    <a href="transaksi_admin.php">
        <i class="bi bi-cash-stack"></i>
        Semua Transaksi
    </a>

    <a href="logout.php">
        <i class="bi bi-box-arrow-right"></i>
        Logout
    </a>

</div>

<div class="main">

    <div class="card card-custom p-4">

        <h2 class="mb-4">
            Semua Transaksi User
        </h2>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>User</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>

                    </tr>

                </thead>

                <tbody>

                <?php
                $data = mysqli_query($conn, "
                SELECT transaksi.*, users.username
                FROM transaksi
                JOIN users
                ON transaksi.user_id = users.id
                ORDER BY transaksi.id DESC
                ");

                while($d = mysqli_fetch_array($data)) {
                ?>

                    <tr>

                        <td><?= $d['username'] ?></td>

                        <td><?= $d['tanggal'] ?></td>

                        <td><?= $d['keterangan'] ?></td>

                        <td><?= $d['jenis'] ?></td>

                        <td>
                            Rp <?= number_format($d['jumlah']) ?>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>