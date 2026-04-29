<?php
session_start();
require_once(__DIR__ . "/../../app/config/koneksi.php");

if (!isset($_SESSION['username']) || $_SESSION['hak'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('Data tidak ada'); window.location.href='admin-menu.php';</script>";
    exit();
}

$id = (int) $_GET['id'];

$stmt = $konek->prepare("SELECT id, nama, harga, jenis, deskripsi, foto FROM menu WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$query = $stmt->get_result();
$data = $query->fetch_assoc();

if (!$data) {
    echo "<script>alert('Tidak ada menu yang diedit'); window.location.href='admin-menu.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu</title>
    <link rel="stylesheet" href="../assets/css/tambah-menu.css">
</head>
<body>

<div class="box">
    <div class="right"></div>
    <div class="left">
        <div class="formbox">

            <form action="/proses-edit-menu.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo (int) $data['id']; ?>">

                <label>Nama</label>
                <input type="text" name="nama" placeholder="Name" required value="<?php echo htmlspecialchars($data['nama']); ?>">

                <label>Harga</label>
                <input type="number" name="harga" placeholder="Harga" required value="<?php echo htmlspecialchars($data['harga']); ?>">

                <label>Jenis</label>
                <input type="text" name="jenis" placeholder="Jenis" required value="<?php echo htmlspecialchars($data['jenis']); ?>">

                <label>Deskripsi</label>
                <textarea placeholder="Deskripsi" name="deskripsi" required><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>

                <label>Ganti Foto</label>
                <input type="file" name="foto" accept="image/*">

                <br>
                <img src="../assets/foto-menu/<?php echo htmlspecialchars($data['foto']); ?>" width="100" alt="Foto Menu">

                <input type="submit" name="simpan" value="Simpan">
            </form>

        </div>
    </div>
</div>

</body>
</html>

<?php
$stmt->close();
?>