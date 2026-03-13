<?php
session_start();
include 'config/koneksi.php';

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

    if (mysqli_num_rows($query) > 0) {

        $_SESSION['login'] = true;
        header("Location: admin/dashboard.php");

    } else {

        $error = "Username atau Password salah";

    }

}
?>

<!DOCTYPE html>
<html>
 
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>Login Admin - Paguyuban 76</title>

    <link rel="stylesheet" href="assets/css/admin.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

</head>

<body class="login-body">

    <header class="login-header">

        <h1>Paguyuban 76</h1>
        <p>Halaman Login Administrator</p>

    </header>

    <div class="login-container">

        <div class="login-card">

            <h2>Login Admin</h2>

            <?php if (isset($error)) { ?>

                <div class="login-error">
                    <?= $error ?>
                </div>

            <?php } ?>

            <form method="POST" class="login-form">

                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>

                <button name="login" class="btn-login">
                    Masuk
                </button>

            </form>

            <a href="index.php" class="btn-back-login">
                Kembali ke Website
            </a>

        </div>

    </div>

</body>

</html>