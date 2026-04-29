<?php
session_start();
require_once(__DIR__ . "/../app/config/koneksi.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Menu</title>

    <style>
        body{
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(rgba(0,0,0,.65), rgba(0,0,0,.65)),
                        url(assets/gambar/bg0.jpg);
            background-size: cover;
            background-attachment: fixed;
            color: white;
        }

        nav{
            height: 70px;
            background: rgba(0,0,0,.75);
            display: flex;
            align-items: center;
            padding: 0 70px;
            box-sizing: border-box;
        }

        nav img{
            width: 58px;
            height: 58px;
        }

        nav ul{
            list-style: none;
            display: flex;
            gap: 24px;
            margin-left: auto;
            padding: 0;
        }

        nav a{
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        nav a:hover{
            color: orange;
        }

        .hero{
            text-align: center;
            padding: 60px 20px 30px;
        }

        .hero h1{
            margin: 0;
            font-size: 52px;
            color: orange;
        }

        .hero p{
            color: #eee;
            margin-top: 12px;
        }

        .menu-section{
            width: 88%;
            margin: 30px auto 60px;
        }

        .section-title{
            font-size: 34px;
            color: orange;
            margin: 35px 0 20px;
            border-left: 6px solid orange;
            padding-left: 15px;
        }

        .grid{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
        }

        .card{
            background: rgba(255,255,255,.12);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,.35);
            transition: .3s;
        }

        .card:hover{
            transform: translateY(-8px);
            background: rgba(255,165,0,.22);
        }

        .card img{
            width: 100%;
            height: 210px;
            object-fit: cover;
        }

        .content{
            padding: 18px;
        }

        .content h3{
            margin: 0;
            font-size: 24px;
        }

        .price{
            color: orange;
            font-weight: bold;
            margin: 8px 0;
        }

        .desc{
            font-size: 14px;
            color: #eee;
            line-height: 1.5;
            min-height: 55px;
        }

        .btn{
            display: inline-block;
            margin-top: 12px;
            padding: 9px 15px;
            background: orange;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .btn:hover{
            background: tomato;
        }

        footer{
            background: black;
            color: #aaa;
            text-align: center;
            padding: 22px;
            margin-top: 50px;
        }
    </style>
</head>

<body>

<nav>
    <img src="assets/gambar/logo.png">
    <ul>
        <li><a href="index.php">HOME</a></li>
        <li><a href="menu.php">MENU</a></li>
        <li><a href="cart.php">CART</a></li>
        <li><a href="aboutus.php">ABOUT US</a></li>
    </ul>
</nav>

<section class="hero">
    <h1>Our Menu</h1>
    <p>Choose your favorite food and drink from Happy Food.</p>
</section>

<div class="menu-section">

    <h2 class="section-title">Makanan</h2>

    <div class="grid">
        <?php
        $stmt = $konek->prepare("SELECT id, nama, harga, deskripsi, foto FROM menu");
        $stmt->execute();
        $result = $stmt->get_result();

        while ($data = $result->fetch_assoc()):
        ?>
            <div class="card">
                <img src="assets/foto-menu/<?php echo htmlspecialchars($data['foto']); ?>">

                <div class="content">
                    <h3><?php echo htmlspecialchars($data['nama']); ?></h3>
                    <div class="price">Rp. <?php echo number_format($data['harga']); ?></div>
                    <div class="desc"><?php echo htmlspecialchars($data['deskripsi']); ?></div>

                    <?php if(isset($_SESSION['pelanggan'])): ?>
                        <a class="btn" href="order.php?id=<?php echo (int)$data['id']; ?>&type=makanan">Order</a>
                    <?php else: ?>
                        <a class="btn" href="login.php">Login to Order</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; $stmt->close(); ?>
    </div>

    <h2 class="section-title">Minuman</h2>

    <div class="grid">
        <?php
        $stmt = $konek->prepare("SELECT id, nama, harga, deskripsi, foto FROM minuman");
        $stmt->execute();
        $result = $stmt->get_result();

        while ($data = $result->fetch_assoc()):
        ?>
            <div class="card">
                <img src="assets/foto-minuman/<?php echo htmlspecialchars($data['foto']); ?>">

                <div class="content">
                    <h3><?php echo htmlspecialchars($data['nama']); ?></h3>
                    <div class="price">Rp. <?php echo number_format($data['harga']); ?></div>
                    <div class="desc"><?php echo htmlspecialchars($data['deskripsi']); ?></div>

                    <?php if(isset($_SESSION['pelanggan'])): ?>
                        <a class="btn" href="order.php?id=<?php echo (int)$data['id']; ?>&type=minuman">Order</a>
                    <?php else: ?>
                        <a class="btn" href="login.php">Login to Order</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; $stmt->close(); ?>
    </div>

</div>

<footer>
    &copy; 2024 Happy Food. All Rights Reserved.
</footer>

</body>
</html>