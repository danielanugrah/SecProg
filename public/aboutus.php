<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>About Us</title>

    <style>
        body{
            margin: 0;
            padding: 0;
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
            padding: 0 80px;
            box-sizing: border-box;
        }

        nav img{
            width: 60px;
            height: 60px;
        }

        nav ul{
            list-style: none;
            display: flex;
            gap: 25px;
            margin-left: auto;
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
            padding: 70px 20px 40px;
        }

        .hero h1{
            font-size: 55px;
            margin-bottom: 10px;
            color: orange;
        }

        .hero p{
            max-width: 700px;
            margin: auto;
            line-height: 1.7;
            color: #eee;
        }

        .container{
            width: 85%;
            margin: 40px auto;
        }

        .about-card{
            display: flex;
            gap: 30px;
            background: rgba(255,255,255,.1);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,.4);
            margin-bottom: 40px;
        }

        .about-card img{
            width: 45%;
            object-fit: cover;
        }

        .about-content{
            padding: 35px;
        }

        .about-content h2{
            color: orange;
            font-size: 35px;
            margin-top: 0;
        }

        .about-content p{
            line-height: 1.8;
            color: #f1f1f1;
        }

        .team-title{
            text-align: center;
            font-size: 40px;
            color: orange;
            margin: 60px 0 30px;
        }

        .team{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 25px;
        }

        .member{
            background: rgba(255,255,255,.12);
            border-radius: 15px;
            overflow: hidden;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,.35);
            transition: .3s;
        }

        .member:hover{
            transform: translateY(-8px);
            background: rgba(255,165,0,.25);
        }

        .member img{
            width: 100%;
            height: 280px;
            object-fit: cover;
        }

        .member-info{
            padding: 20px;
        }

        .member-info h3{
            margin: 0;
            color: white;
            font-size: 24px;
        }

        .member-info p{
            margin: 8px 0;
            color: #ddd;
            font-size: 14px;
        }

        .role{
            color: orange !important;
            font-weight: bold;
        }

        footer{
            margin-top: 60px;
            background: black;
            padding: 25px;
            text-align: center;
            color: #aaa;
        }
    </style>
</head>

<body>

<nav>
    <img src="assets/gambar/logo.png">
    <ul>
        <li><a href="index.php">HOME</a></li>
        <li><a href="menu.php">MENU</a></li>
        <li><a href="menu.php">ORDER</a></li>
        <li><a href="aboutus.php">ABOUT US</a></li>
    </ul>
</nav>

<section class="hero">
    <h1>About Happy Food</h1>
    <p>
        Happy Food is a restaurant website designed to make food ordering simple,
        fast, and enjoyable. We focus on good food, comfortable service, and an
        easy online ordering experience.
    </p>
</section>

<div class="container">

    <div class="about-card">
        <img src="assets/gambar/resto.jpg">
        <div class="about-content">
            <h2>Happy Food Resto</h2>
            <p>
                Happy Food Resto was created as a modern food catalogue and ordering
                platform. Customers can browse menus, view food and drink options,
                and place orders easily through the website.
            </p>
            <p>
                This project combines simple design, restaurant branding, and secure
                web programming practices.
            </p>
        </div>
    </div>

    <h2 class="team-title">Our Team</h2>

    <div class="team">

        <div class="member">
            <img src="assets/gambar/IMG_6876.jpg">
            <div class="member-info">
                <h3>Daniel Anugrah</h3>
                <p class="role">Project Manager</p>
                <p>Cilacap</p>
                <p>Daniel.Anugrah03@gmail.com</p>
            </div>
        </div>

        <div class="member">
            <img src="assets/gambar/messi.jpg">
            <div class="member-info">
                <h3>Lionel Messi</h3>
                <p class="role">System Analyst</p>
                <p>Pondok Indah</p>
                <p>Messi13@gmail.com</p>
            </div>
        </div>

        <div class="member">
            <img src="assets/gambar/ronaldo.jpg">
            <div class="member-info">
                <h3>Cristiano Ronaldo</h3>
                <p class="role">Frontend Developer</p>
                <p>Garut</p>
                <p>Ronaldo69@gmail.com</p>
            </div>
        </div>

        <div class="member">
            <img src="assets/gambar/yamal.jpg">
            <div class="member-info">
                <h3>Lamine Yamal</h3>
                <p class="role">Backend Developer</p>
                <p>Bogor</p>
                <p>Lyamal28@gmail.com</p>
            </div>
        </div>

    </div>

</div>

<footer>
    &copy; 2024 Happy Food. All Rights Reserved.
</footer>

</body>
</html>