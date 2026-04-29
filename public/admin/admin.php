<?php
session_start();
require_once(__DIR__ . "/../../app/config/koneksi.php");

// 🔐 Auth check
if (!isset($_SESSION['username']) || $_SESSION['hak'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Admin</title>
    <style>
        body{
            margin: 0;
            padding: 0;
            background: url(../assets/gambar/mk0.png);
            background-size: cover;
        }

        header{
            background: #4f4f4f;
            height: 95px;
        }

        h1{
            margin: 0;
            padding: 15px 0px 0px 30px;
            font-family: agency fb;
            color: #ffb630;
            font-size: 50px;
        }

        nav{
            background: #ffb630;
            padding: 18px;
        }

        a{
            color: white;
            text-decoration: none;
            margin-left: 40px;
            font-family: sans-serif;
            font-size: 18px;
            border: 2px dashed white;
            padding: 5px;
            transition: 0.5s;
        }

        #log{
            float: right;
            margin-right: 40px;
        }

        a:hover{
            background: tomato;
            border: 2px solid white;
        }

        #log:hover{
            background: red;
        }
    </style>
</head>
<body>

<header>
    <h1>Halaman Admin</h1>
</header>

<nav>
    <a href="admin-user.php">Daftar User</a>
    <a href="admin-menu.php">Daftar Makanan</a>
    <a href="admin-minuman.php">Daftar Minuman</a>
    <a href="../logout.php" id="log">Logout</a>
</nav>

</body>
</html>