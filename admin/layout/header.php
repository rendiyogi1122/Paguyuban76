<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Paguyuban 76</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <header class="admin-header">
        <div class="admin-container">
            <div class="logo-area">
                <img src="/assets/img/logo.png" alt="Logo Paguyuban 76">
            </div>
            <nav>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="dana_masuk.php">Dana Masuk</a></li>
                    <li><a href="dana_keluar.php">Dana Keluar</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>

            <div class="burger" id="burger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </header>

    <script>
        const burger = document.getElementById("burger");
        const navMenu = document.getElementById("navMenu");

        burger.addEventListener("click", function () {
            navMenu.classList.toggle("active");
            burger.classList.toggle("active");
        });
    </script>
    <main class="admin-main"></main>