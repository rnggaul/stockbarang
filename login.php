<?php
require 'function.php';

// Cek Login
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $cekdatabase = mysqli_query($conn, "SELECT * FROM login where email='$email' and password='$password'");
    $hitung = mysqli_num_rows($cekdatabase);

    if ($hitung>0){
        $_SESSION['log'] = 'True';
        header('location:index.php');
    } else {
        header('location:login.php');
    };
}

if(isset($_SESSION['log'])){
    header('location:index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
    <style>
        body {
            background-image: url('https://www.mas-software.com/wp-content/uploads/2024/04/pengertian-stok-barang.jpg.webp');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background-color: rgba(0, 0, 0, 0.7);
            padding: 30px;
            border-radius: 10px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        .login-card h3 {
            color: #fff;
            font-weight: bold;
            text-align: center;
            margin-bottom: 25px;
        }

        .login-card label {
            color: #ddd;
        }

        .login-card .form-control {
            border-radius: 5px;
        }

        .btn-login {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h3>Login</h3>
        <form method="post">
            <div class="form-group">
                <label for="inputEmailAddress">Email</label>
                <input class="form-control" name="email" id="inputEmailAddress" type="email" placeholder="Enter email address" required />
            </div>
            <div class="form-group">
                <label for="inputPassword">Password</label>
                <input class="form-control" name="password" id="inputPassword" type="password" placeholder="Enter password" required />
            </div>
            <button class="btn btn-primary btn-login" name="login">Login</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
