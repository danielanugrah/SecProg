<?php
session_start();

//  Only admin allowed
if (!isset($_SESSION['username']) || $_SESSION['hak'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Menu</title>
    <link rel="stylesheet" href="../assets/css/tambah-menu.css">
</head>
<body>

<div class="box">
    <div class="right"></div>
    <div class="left">
        <div class="formbox">

            <form method="post" action="/proses/proses-tambah-menu.php" enctype="multipart/form-data">

                <!-- CSRF -->
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                <label>Nama</label>
                <input type="text" name="nama" placeholder="Nama" required maxlength="100">

                <label>Harga (Rp)</label>
                <input type="number" name="harga" placeholder="Harga" required min="0">

                <label>Jenis</label>
                <input type="text" name="jenis" placeholder="Jenis" required maxlength="50">

                <label>Deskripsi</label>
                <textarea name="deskripsi" placeholder="Deskripsi" required maxlength="255"></textarea>

                <label>Foto</label>
                <input type="file" name="foto" accept="image/*" required>

                <input type="submit" name="simpan" value="Simpan">
            </form>

        </div>
    </div>
</div>

</body>
</html>