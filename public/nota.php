<?php
session_start();
require_once(__DIR__ . "/../app/config/koneksi.php");

if (!isset($_SESSION['pelanggan']) || !isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$namauser = $_SESSION['pelanggan']['nama'];
$tanggal = date("Y-m-d");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cetak'])) {
    $total = 0;

    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $id = (int) $item['id'];
            $qty = (int) $item['qty'];
            $type = $item['type'];

            if (!in_array($type, ['makanan', 'minuman'])) {
                continue;
            }

            $table = ($type === 'makanan') ? 'menu' : 'minuman';

            $stmt = $konek->prepare("SELECT harga FROM $table WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $data = $result->fetch_assoc();
            $stmt->close();

            if ($data) {
                $total += ((int)$data['harga'] * $qty);
            }
        }

        if ($total > 0) {
            $stmt = $konek->prepare("INSERT INTO nota (user_id, nama_pelanggan, tanggal, total) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("issi", $user_id, $namauser, $tanggal, $total);
            $stmt->execute();
            $stmt->close();

            unset($_SESSION['cart'], $_SESSION['cart_total']);

            header("Location: /nota.php");
            exit();
        }
    }
}

$stmt = $konek->prepare("SELECT id, nama_pelanggan, tanggal, total FROM nota WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$ambil = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nota</title>
    <style>
        body{
            margin:0;
            font-family: Arial, sans-serif;
            background:#f4f4f4;
        }

        .header{
            background: tomato;
            padding: 30px 70px;
            color: white;
            font-size: 48px;
            font-weight: bold;
        }

        .container{
            width: 750px;
            margin: 40px auto;
        }

        .card{
            background: white;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .title{
            font-size: 26px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        table{
            width:100%;
            border-collapse: collapse;
        }

        th{
            text-align:left;
            padding:12px;
            background:#f1f1f1;
        }

        td{
            padding:12px;
            border-bottom:1px solid #eee;
        }

        .empty{
            text-align:center;
            padding:30px;
            color:#777;
        }

        .actions{
            margin-top:25px;
            display:flex;
            gap:10px;
        }

        .btn{
            padding:10px 18px;
            text-decoration:none;
            border-radius:6px;
            color:white;
            font-weight:bold;
        }

        .home{ background:orange; }
        .menu{ background:#3498db; }
        .logout{ background:#e74c3c; }

        .btn:hover{
            opacity:0.85;
        }
    </style>
</head>

<body>

<div class="header">
    Nota Pembelian
</div>

<div class="container">
    <div class="card">

        <div class="title">Riwayat Transaksi Anda</div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($ambil->num_rows > 0): ?>
                    <?php $no = 1; ?>
                    <?php while($row = $ambil->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
                            <td><?php echo htmlspecialchars($row['tanggal']); ?></td>
                            <td>Rp <?php echo number_format($row['total']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="empty">Belum ada transaksi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="actions">
            <a href="/index.php" class="btn home">Home</a>
            <a href="/menu.php" class="btn menu">Menu</a>
            <a href="/logout.php" class="btn logout">Logout</a>
        </div>

    </div>
</div>

</body>
</html>

<?php
$stmt->close();
?>