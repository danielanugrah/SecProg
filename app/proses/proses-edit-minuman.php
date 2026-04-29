<?php
session_start();
require_once(__DIR__ . "/../config/koneksi.php");

// Admin check
if (!isset($_SESSION['username']) || $_SESSION['hak'] !== 'admin') {
    header("Location: /login.php");
    exit();
}

// Validate request
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['simpan'])) {
    header("Location: /admin/admin-minuman.php");
    exit();
}

// Get & validate input
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$nama = trim($_POST['nama'] ?? '');
$harga = isset($_POST['harga']) ? (int) $_POST['harga'] : -1;
$deskripsi = trim($_POST['deskripsi'] ?? '');

if ($id <= 0 || $nama === '' || $harga < 0 || $deskripsi === '') {
    echo "<script>alert('Input tidak valid'); window.location.href='/admin/admin-minuman.php';</script>";
    exit();
}

// Get old data
$stmt = $konek->prepare("SELECT foto FROM minuman WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$oldData = $result->fetch_assoc();
$stmt->close();

if (!$oldData) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href='/admin/admin-minuman.php';</script>";
    exit();
}

$newFileName = null;

// Handle upload (if new file exists)
if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        echo "<script>alert('Upload gagal'); window.location.href='/admin/edit-minuman.php?id={$id}';</script>";
        exit();
    }

    $file = $_FILES['foto'];

    // Max 2MB
    if ($file['size'] > 2 * 1024 * 1024) {
        echo "<script>alert('File terlalu besar'); window.location.href='/admin/edit-minuman.php?id={$id}';</script>";
        exit();
    }

    // MIME validation
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif'
    ];

    if (!isset($allowed[$mime])) {
        echo "<script>alert('Format file tidak valid'); window.location.href='/admin/edit-minuman.php?id={$id}';</script>";
        exit();
    }

    // Generate safe filename
    $ext = $allowed[$mime];
    $newFileName = bin2hex(random_bytes(16)) . "." . $ext;

    $uploadPath = __DIR__ . "//assets/foto-minuman/" . $newFileName;

    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        echo "<script>alert('Gagal simpan foto'); window.location.href='/admin/edit-minuman.php?id={$id}';</script>";
        exit();
    }

    // Delete old file
    if (!empty($oldData['foto'])) {
        $oldPath = __DIR__ . "//assets/foto-minuman/" . basename($oldData['foto']);
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    // Update with photo
    $stmt = $konek->prepare("UPDATE minuman SET nama=?, harga=?, foto=?, deskripsi=? WHERE id=?");
    $stmt->bind_param("sissi", $nama, $harga, $newFileName, $deskripsi, $id);

} else {
    // Update without photo
    $stmt = $konek->prepare("UPDATE minuman SET nama=?, harga=?, deskripsi=? WHERE id=?");
    $stmt->bind_param("sisi", $nama, $harga, $deskripsi, $id);
}

// Execute
if ($stmt->execute()) {
    echo "<script>alert('Data berhasil diupdate'); window.location.href='/admin/admin-minuman.php';</script>";
} else {
    echo "<script>alert('Gagal update'); window.location.href='/admin/edit-minuman.php?id={$id}';</script>";
}

$stmt->close();
exit();