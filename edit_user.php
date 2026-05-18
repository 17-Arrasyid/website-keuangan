<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location: login.php");
    exit;
}

if($_SESSION['role'] != 'admin'){

    header("Location: user.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    mysqli_query($conn, "
    UPDATE users
    SET
    username='$username',
    password='$password',
    role='$role'
    WHERE id='$id'
    ");

    echo "
    <script>
    alert('User berhasil diupdate!');
    window.location='users.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="card p-4">

        <h3>Edit User</h3>

        <form method="POST">

            <div class="mb-3">

                <label>Username</label>

                <input type="text"
                       name="username"
                       class="form-control"
                       value="<?= $user['username']; ?>"
                       required>

            </div>

            <div class="mb-3">

                <label>Password</label>

                <input type="text"
                       name="password"
                       class="form-control"
                       value="<?= $user['password']; ?>"
                       required>

            </div>

            <div class="mb-3">

                <label>Role</label>

                <select name="role" class="form-control">

                    <option value="admin"
                    <?= $user['role']=='admin' ? 'selected' : ''; ?>>

                    Admin

                    </option>

                    <option value="user"
                    <?= $user['role']=='user' ? 'selected' : ''; ?>>

                    User

                    </option>

                </select>

            </div>

            <button type="submit"
                    name="update"
                    class="btn btn-primary">

                Update

            </button>

        </form>

    </div>

</div>

</body>
</html>