<?php
session_start();
require_once(__DIR__ . "/../../app/config/koneksi.php");

// Admin only
if (!isset($_SESSION['username']) || $_SESSION['hak'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Validate ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('Data tidak ada'); window.location.href='admin-user.php';</script>";
    exit();
}

$id = (int) $_GET['id'];

// Secure query
$stmt = $konek->prepare("SELECT id, nama, username, email, alamat FROM user WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$query = $stmt->get_result();
$data = $query->fetch_assoc();

if (!$data) {
    echo "<script>alert('Tidak ada data yang diedit'); window.location.href='admin-user.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="../assets/css/register.css">
</head>
<body>

<div class="box">
    <div class="right"></div>
    <div class="left">
        <div class="formbox">

            <form action="/proses-edit-user.php" method="post">
                <input type="hidden" name="id" value="<?php echo (int)$data['id']; ?>">

                <label>Nama</label>
                <input type="text" name="nama" required 
                       value="<?php echo htmlspecialchars($data['nama']); ?>">

                <label>Username</label>
                <input type="text" name="username" required 
                       value="<?php echo htmlspecialchars($data['username']); ?>">

                <label>E-mail</label>
                <input type="email" name="email" required 
                       value="<?php echo htmlspecialchars($data['email']); ?>">

                <!-- 🔴 IMPORTANT FIX -->
                <label>Password (kosongkan jika tidak ingin diubah)</label>
                <input type="password" name="password" placeholder="Password baru">

                <label>Alamat</label>
                <textarea name="alamat"><?php echo htmlspecialchars($data['alamat']); ?></textarea>

                <input type="submit" name="update" value="Update">
            </form>

        </div>
    </div>
</div>

</body>
</html>

<?php
$stmt->close();
?>