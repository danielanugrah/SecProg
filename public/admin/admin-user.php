<?php
session_start();
require_once(__DIR__ . "/../../app/config/koneksi.php");

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['hak'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Admin - User</title>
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
            color: white;
            font-size: 50px;
        }
        p{
            background: rgba(0,0,0,.5);
            width: 200px;
            text-align: center;
            margin: 20px 0 0 100px;
            padding: 8px;
        }
        table{
            border: none;
            width: 85%;
            color: white;
            background: rgba(0,0,0,.5);
        }
        table thead{
            background: rgba(225,60,64,.5);
        }
        table th{
            height: 30px;
        }
        table tbody{
            background: rgba(255,220,0,.6);
        }
        table tbody td{
            height: 30px;
            text-align: center;
        }
        table tfoot td{
            background: rgba(0,0,0,.5);
            height: 30px;
        }
        a{
            color: white;
            text-decoration: none;
        }
        nav{
            background: #ffb630;
            padding: 18px;
        }
        .nav{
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
            border: 2px dashed white;
            padding: 5px;
        }
        .nav:hover{
            background: mediumseagreen;
        }
        #log:hover{
            background: red;
        }
    </style>
</head>
<body>

<header>
    <h1>Halaman Admin - User</h1>
</header>

<nav>
    <a href="admin-menu.php" class="nav">Daftar Makanan</a>
    <a href="admin-minuman.php" class="nav">Daftar Minuman</a>
    <a href="../logout.php" id="log">Logout</a>
</nav>

<p>
    <a href="../register.php">[+] Tambah Data Baru</a>
</p>

<table align="center">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>E-mail</th>
            <th>Username</th>
            <th>Role</th>
            <th>Alamat</th>
            <th>Tindakan</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $stmt = $konek->prepare("SELECT id, nama, email, username, hak, alamat FROM user");
        $stmt->execute();
        $result = $stmt->get_result();

        $nomor = 1;

        while ($data = $result->fetch_assoc()):
        ?>
            <tr>
                <td><?php echo $nomor; ?></td>
                <td><?php echo htmlspecialchars($data['nama']); ?></td>
                <td><?php echo htmlspecialchars($data['email']); ?></td>
                <td><?php echo htmlspecialchars($data['username']); ?></td>
                <td><?php echo htmlspecialchars($data['hak']); ?></td>
                <td><?php echo htmlspecialchars($data['alamat']); ?></td>
                <td>
                    <a href="edit-user.php?id=<?php echo (int) $data['id']; ?>">Edit</a> |
                    <a href="/proses/hapus.php?id=<?php echo (int) $data['id']; ?>" onclick="return confirm('Yakin ingin hapus user ini?')">Hapus</a>
                </td>
            </tr>
        <?php
            $nomor++;
        endwhile;
        ?>
    </tbody>

    <tfoot>
        <tr>
            <td colspan="7">Total : <?php echo $result->num_rows; ?></td>
        </tr>
    </tfoot>
</table>

</body>
</html>

<?php
$stmt->close();
?>