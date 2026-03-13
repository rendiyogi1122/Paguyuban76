<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Paguyuban 76</title>

    <link rel="stylesheet" href="/css/style.css">
    <link href="https:
        rel=" stylesheet">
</head>

<body>

    <header>
        <div class="container navbar">

            <div class="logo-area">
                <img src="/assets/img/logo.png" alt="Logo Paguyuban 76">
            </div>

            <nav>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="/index.php">Beranda</a></li>
                    <li><a href="/tentang.php">Tentang</a></li>
                    <li><a href="/program.php">Program</a></li>
                    <li><a href="/dana.php">Kas</a></li>
                    <a href="/login.php" class="login-btn">Login</a>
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

    <main>