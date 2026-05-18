<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "
    SELECT * FROM users 
    WHERE username='$username' 
    AND password='$password'
    ");

    $data = mysqli_fetch_assoc($query);

    if($data){

        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $data['id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        // cek role
        if($data['role'] == 'admin'){

            header("Location: admin.php");

        } elseif($data['role'] == 'user') {

            header("Location: index.php");

        } else {

            echo "
            <script>
            alert('Role user tidak ditemukan!');
            window.location='login.php';
            </script>
            ";
        }

        exit;

    } else {

        echo "
        <script>
        alert('Username atau Password salah!');
        window.location='login.php';
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-4">

            <div class="card p-4">

                <h3 class="text-center mb-4">Login</h3>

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

                    <button type="submit"
                            name="login"
                            class="btn btn-primary w-100">

                        Login

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>