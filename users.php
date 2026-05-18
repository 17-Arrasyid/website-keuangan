<?php
session_start();
include 'koneksi.php';

// proteksi login
if(!isset($_SESSION['login'])){

    header("Location: login.php");
    exit;
}

// proteksi admin
if($_SESSION['role'] != 'admin'){

    header("Location: user.php");
    exit;
}

// tambah user
if(isset($_POST['submit'])){

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = $_POST['role'];

    $cek = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($cek) > 0){

        echo "
        <script>
        alert('Username sudah digunakan!');
        </script>
        ";

    } else {

        mysqli_query($conn, "
        INSERT INTO users(username,password,role)
        VALUES(
        '$username',
        '$password',
        '$role'
        )
        ");

        echo "
        <script>
        alert('User berhasil ditambahkan!');
        window.location='users.php';
        </script>
        ";
    }
}

// hapus user
if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn,
    "DELETE FROM users WHERE id='$id'");

    echo "
    <script>
    alert('User berhasil dihapus!');
    window.location='users.php';
    </script>
    ";
}

$data = mysqli_query($conn,
"SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manajemen User</title>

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

.table{
    color:white;
}

.table tbody tr{
    background:#111827;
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

        <h1>Manajemen User</h1>

        <p class="text-secondary">

            Tambah, edit, dan hapus user.

        </p>

    </div>

    <div class="card card-custom p-4 mb-4">

        <form method="POST">

            <div class="mb-3">

                <label>Username</label>

                <input type="text"
                       name="username"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label>Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label>Role</label>

                <select name="role"
                        class="form-select"
                        required>

                    <option value="user">
                        User
                    </option>

                    <option value="admin">
                        Admin
                    </option>

                </select>

            </div>

            <button type="submit"
                    name="submit"
                    class="btn btn-primary">

                Tambah User

            </button>

        </form>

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

                <?php while($row = mysqli_fetch_assoc($data)){ ?>

                    <tr>

                        <td><?= $row['id']; ?></td>

                        <td><?= $row['username']; ?></td>

                        <td><?= $row['role']; ?></td>

                        <td>

                            <a href="edit_user.php?id=<?= $row['id']; ?>"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <a href="users.php?hapus=<?= $row['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus user?')">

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

</body>
</html>