<?php
session_start();

header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");

if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");
}

$timeout_duration = 1800;

if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$_SESSION['LAST_ACTIVITY'] = time();

if (!isset($_SESSION['hak']) || $_SESSION['hak'] == "") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Happy Food</title>

    <style>
        body{
            margin: 0;
            padding: 0;
            font-family: sans-serif;
            background-image: url(assets/gambar/bg0.jpg);
            background-size: cover;
            background-attachment: fixed;
        }

        @font-face{
            font-family: web;
            src: url(assets/font/DeValencia.otf);
        }

        @font-face{
            font-family: webe;
            src: url(assets/font/Mona-Free.otf);
        }

        nav{
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 70px;
            background: rgba(0,0,0,0.6);
            padding: 0 100px;
            box-sizing: border-box;
            z-index: 10;
        }

        nav .brand{
            float: left;
            line-height: 70px;
        }

        nav .brand img{
            width: 70px;
            height: 70px;
        }

        nav ul{
            float: right;
            display: flex;
            margin: 0;
            padding: 0;
        }

        nav ul li{
            list-style: none;
        }

        nav ul li a{
            position: relative;
            display: block;
            height: 70px;
            line-height: 70px;
            padding: 0 20px;
            box-sizing: border-box;
            color: white;
            text-decoration: none;
            text-transform: uppercase;
            transition: .5s;
        }

        nav ul li a:hover{
            color: #262626;
        }

        nav ul li a:before{
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            transform-origin: right;
            z-index: -1;
            transform: scaleX(0);
            transition: transform .5s;
        }

        nav ul li a:hover:before{
            transform-origin: left;
            transform: scaleX(1);
        }

        .sec1{
            width: 100%;
            height: 415px;
            box-sizing: border-box;
            padding-top: 1px;
        }

        .sec2{
            background-color: white;
            height: 500px;
            padding-top: 1px;
        }

        .sec3{
            padding: 200px;
            background-image: url(assets/gambar/bg3.jpg);
            background-size: cover;
            background-attachment: fixed;
        }

        .sec4{
            padding: 50px;
            background-color: #00b386;
            height: 440px;
        }

        .sec6{
            height: 260px;
            background-color: black;
            padding-top: 20px;
        }

        h1.main-title{
            margin-top: 250px;
            margin-left: 400px;
            margin-bottom: 0;
            color: white;
            font-family: web;
            font-size: 100px;
        }

        #p{
            margin-top: 10px;
            margin-left: 420px;
            color: white;
            font-family: webe;
            font-size: 30px;
        }

        .order{
            color: black;
            text-align: center;
            font-family: web;
            font-size: 50px;
            margin-top: 0;
            margin-bottom: 0;
        }

        #satu{
            width: 250px;
            height: 250px;
            margin-top: 25px;
            border-radius: 8px;
            margin-left: 120px;
            border: 3px dashed black;
        }

        p{
            margin-left: 100px;
            font-family: verdana;
            color: white;
        }

        .h1{
            margin-top: 0;
            font-size: 50px;
            padding: 30px;
            margin-left: 480px;
            font-family: web;
            color: #3d5c5c;
        }

        .h3{
            color: white;
            font-family: web;
            text-align: center;
            font-size: 60px;
            margin-top: 0;
            padding: 0;
        }

        .p3{
            margin-left: 320px;
            margin-bottom: 60px;
        }

        #p3{
            border: 10px solid #ff8000;
            border-radius: 5px;
            width: 130px;
            margin-left: 400px;
            background-color: #ff8000;
            font-weight: bold;
        }

        .border{
            border: 5px solid #ff8000;
            border-radius: 5px;
            width: 110px;
            margin-left: 610px;
            margin-top: 0;
            background-color: #ff8000;
            font-weight: bold;
        }

        .border2{
            margin-top: 0;
            color: black;
        }

        table{
            margin-top: 50px;
        }

        td{
            color: #3d5c5c;
        }

        .imgsec5{
            margin-top: 20px;
            margin-left: 650px;
            width: 50px;
            height: 50px;
        }

        h5{
            margin-left: 550px;
        }

        .h5{
            margin-left: 600px;
        }

        .h5copy{
            margin-left: 610px;
        }

        a{
            color: white;
            text-decoration: none;
        }
    </style>
</head>

<body>

<nav>
    <div class="brand">
        <img src="assets/gambar/logo.png">
    </div>

    <ul>
        <li><a href="#">HOME</a></li>
        <li><a href="#2">MENU</a></li>
        <li><a href="menu.php">ORDER</a></li>
        <li><a href="#4">CONTACT</a></li>
        <li><a href="aboutus.php">ABOUT US</a></li>

        <?php if(isset($_SESSION['pelanggan'])): ?>
            <li><a href="logout.php">LOGOUT</a></li>
            <li><a href="#">[<?php echo htmlspecialchars($_SESSION['username']); ?>]</a></li>
        <?php else: ?>
            <li><a href="login.php">LOGIN</a></li>
        <?php endif; ?>
    </ul>
</nav>

<section class="sec1">
    <h1 class="main-title">HAPPY FOOD</h1>
    <p id="p">"This site is the best restaurant, site available"</p>
</section>

<section class="sec2">
    <u style="color: #3d5c5c"><h1 class="h1">GUEST REVIEW</h1></u>

    <table align="center">
        <tr>
            <td width="500" align="center"><u>Lionel Messi</u></td>
            <td width="500" align="center"><u>Cristiano Ronaldo</u></td>
            <td width="500" align="center"><u>Neymar Jr</u></td>
        </tr>
        <tr>
            <td align="center">
                <br>this is my first time eating here.<br>
                I heard from my friends that the food here is delicious,<br>
                but I did not immediately believe it before I tasted it directly.<br>
                after I tasted it, it turned out to be truly amazing.<br><br>
                Aug, 18/09/2024
            </td>
            <td align="center">
                <br>my experience of eating here is very satisfying.<br>
                the menus here will not make you disappointed,<br>
                why did I say that because it was proven that<br>
                many people eat here and on average they say<br>
                the food here is very tasty.<br><br>
                July, 01/02/2024
            </td>
            <td align="center">
                <br>one word for happy food perfect.<br>
                the service here is very good and also the food here is very delicious.<br>
                customer cleanliness and comfort are number one in food.<br><br>
                Aug, 22/05/2024
            </td>
        </tr>
    </table>
</section>

<div id="2">
    <section class="sec3">
        <u style="color: white"><h3 class="h3">READY FOR DINNER ?</h3></u>
        <p class="p3">You Can See The Menu In Here</p>
        <p id="p3" align="center"><a href="menu.php">See The Menu</a></p>
    </section>
</div>

<div id="3">
    <section class="sec4">
        <p class="order"><u>ONLINE ORDERING</u></p>

        <table>
            <tr>
                <td><img src="assets/gambar/3.jpg" id="satu"></td>
                <td>
                    <p class="border2" align="center">
                        hungry but lazy to go out? just order here.<br>
                        guaranteed full stomach without the need to leave the house..
                    </p>
                </td>
            </tr>
        </table>

        <p class="border" align="center"><a href="menu.php">Order here!</a></p>
    </section>
</div>

<div id="4">
    <section class="sec6">
        <img src="assets/gambar/lokasi1.png" class="imgsec5">
        <h5 style="color: white">Palmerah, Jakarta Barat, Indonesia</h5>
        <h5 style="color: white" class="h5">Call. (0090) 216 456 2828 <br>Info@happyfood.com/</h5>
        <hr>
        <h5 style="color: white" class="h5copy">&copy; HappyFood.2024</h5>
    </section>
</div>

</body>
</html>