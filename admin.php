<?php
session_start();
include 'koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("Location:index.php");
}

$totalUser = mysqli_query($conn,
"SELECT COUNT(*) as total FROM users");

$dataUser = mysqli_fetch_assoc($totalUser);

$totalPemasukan = mysqli_query($conn, "
SELECT SUM(jumlah) as total
FROM transaksi
WHERE jenis='Pemasukan'
");

$dataPemasukan = mysqli_fetch_assoc($totalPemasukan);

$totalPengeluaran = mysqli_query($conn, "
SELECT SUM(jumlah) as total
FROM transaksi
WHERE jenis='Pengeluaran'
");

$dataPengeluaran = mysqli_fetch_assoc($totalPengeluaran);
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

    <div class="mb-4">

        <h1>Admin Dashboard</h1>

        <p class="text-secondary">
            Halo Admin 👋
        </p>

    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-4">

            <div class="card card-custom p-4">

                <h5>Total User</h5>

                <h2>
                    <?= $dataUser['total'] ?>
                </h2>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-custom p-4">

                <h5>Total Pemasukan</h5>

                <h2>
                    Rp <?= number_format($dataPemasukan['total'] ?? 0) ?>
                </h2>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-custom p-4">

                <h5>Total Pengeluaran</h5>

                <h2>
                    Rp <?= number_format($dataPengeluaran['total'] ?? 0) ?>
                </h2>

            </div>

        </div>

    </div>

    <div class="card card-custom p-4 mb-4">

        <h4 class="mb-4">Statistik Global</h4>

        <canvas id="chartGlobal"></canvas>

    </div>

    <div class="card card-custom p-4">

        <h4 class="mb-4">Daftar User</h4>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php
                $users = mysqli_query($conn,
                "SELECT * FROM users ORDER BY id DESC");

                while($u = mysqli_fetch_array($users)) {
                ?>

                    <tr>

                        <td><?= $u['id'] ?></td>

                        <td><?= $u['username'] ?></td>

                        <td><?= $u['role'] ?></td>

                        <td>

                            <a href="edit_user.php?id=<?= $u['id'] ?>"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <a href="hapus_user.php?id=<?= $u['id'] ?>"
                               class="btn btn-danger btn-sm">

                                Hapus

                            </a>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>

const ctx = document.getElementById('chartGlobal');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: ['Pemasukan', 'Pengeluaran'],

        datasets: [{

            data: [
                <?= $dataPemasukan['total'] ?? 0 ?>,
                <?= $dataPengeluaran['total'] ?? 0 ?>
            ]

        }]

    }

});

</script>

</body>
</html>