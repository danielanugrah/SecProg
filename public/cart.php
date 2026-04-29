<?php
session_start();
require_once(__DIR__ . "/../app/config/koneksi.php");

if (!isset($_SESSION['pelanggan'])) {
    header("Location: login.php");
    exit();
}

if (empty($_SESSION['cart'])) {
    echo "<script>alert('Keranjang kosong'); window.location.href='index.php';</script>";
    exit();
}

$totalorder = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang</title>
    <style>
        body{
            background: url(assets/gambar/mk0.png);
            background-size: cover;
            margin: 0;
            padding: 0;
        }
        header{
            background: tomato;
            height: 100px;
        }
        h1{
            margin: 0;
            color: white;
            font-family: Agency FB;
            font-size: 65px;
            padding: 10px 20px 20px 50px;
        }
        .bungkus{
            margin-top: 20px;
            margin-left: 300px;
            width: 100%;
        }
        .nav a{
            background: orange;
            padding: 5px 10px;
            color: white;
            text-decoration: none;
            font-family: sans-serif;
            font-size: 18px;
            border: 2px solid white;
        }
        table{
            margin-top: 10px;
            font-family: sans-serif;
            background: rgba(0,0,0,0.5);
            width: 60%;
            text-align: center;
        }
        table th{
            background: #e8e27d;
            height: 25px;
        }
        table td{
            background: #e8bb7c;
        }
        a{
            color: red;
            font-weight: bold;
            text-decoration: none;
        }
        .box{
            margin-top: 10px;
            background: #e8e27d;
            width: 280px;
            padding: 20px;
            border: 3px dashed white;
        }
        input[type="text"], input[type="email"]{
            border: none;
            font-family: sans-serif;
            margin-bottom: 5px;
            margin-left: 20px;
            background: #e8e27d;
        }
        label{
            font-family: sans-serif;
        }
    </style>
</head>
<body>

<header>
    <h1>Keranjang</h1>
</header>

<div class="bungkus">

    <div class="nav">
        <a href="menu.php">Menu</a>
        
    </div>

    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Tindakan</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $nomor = 1;

        foreach ($_SESSION['cart'] as $cartKey => $item):
            $id = (int) $item['id'];
            $type = $item['type'];
            $jumlah = (int) $item['qty'];

            if (!in_array($type, ['makanan', 'minuman'])) {
                continue;
            }

            $table = ($type === 'makanan') ? 'menu' : 'minuman';

            $stmt = $konek->prepare("SELECT nama, harga FROM $table WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $data = $result->fetch_assoc();
            $stmt->close();

            if (!$data) {
                continue;
            }

            $total = $data['harga'] * $jumlah;
            $totalorder += $total;
        ?>
            <tr>
                <td><?php echo $nomor; ?></td>
                <td><?php echo htmlspecialchars($type); ?></td>
                <td><?php echo htmlspecialchars($data['nama']); ?></td>
                <td>Rp. <?php echo number_format($data['harga']); ?></td>
                <td><?php echo $jumlah; ?></td>
                <td>Rp. <?php echo number_format($total); ?></td>
                <td bgcolor="#93baf9">
                    <a href="/hapus-cart.php?key=<?php echo urlencode($cartKey); ?>"
                       onclick="return confirm('Hapus item ini?')">
                       Hapus
                    </a>
                </td>
            </tr>
        <?php
            $nomor++;
        endforeach;
        ?>
        </tbody>

        <tfoot>
            <tr>
                <th colspan="5">Total Orderan</th>
                <th colspan="2">Rp. <?php echo number_format($totalorder); ?></th>
            </tr>
        </tfoot>
    </table>

    <?php $_SESSION['cart_total'] = $totalorder; ?>

    <div class="box">
        <form action="nota.php" method="post">
            <label>Nama :</label>
            <input type="text" readonly value="<?php echo htmlspecialchars($_SESSION['pelanggan']['nama']); ?>"><br>

            <label>E-mail :</label>
            <input type="email" readonly value="<?php echo htmlspecialchars($_SESSION['pelanggan']['email']); ?>"><br>

            <label>Alamat :</label>
            <input type="text" readonly value="<?php echo htmlspecialchars($_SESSION['pelanggan']['alamat']); ?>">

            <input type="submit" name="cetak" value="Cetak Nota">
        </form>
    </div>

</div>

</body>
</html>