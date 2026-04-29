<?php
session_start();
require_once(__DIR__ . "/../config/koneksi.php");

if (!isset($_SESSION['username']) || $_SESSION['hak'] !== 'admin') {
    header("Location: /login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['simpan'])) {
    echo "<script>alert('Form tidak valid'); window.location.href='/admin/admin-menu.php';</script>";
    exit();
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$nama = trim($_POST['nama'] ?? '');
$harga = isset($_POST['harga']) ? (int) $_POST['harga'] : -1;
$jenis = trim($_POST['jenis'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');

if ($id <= 0 || $nama === '' || $harga < 0 || $jenis === '' || $deskripsi === '') {
    echo "<script>alert('Input tidak valid'); window.location.href='/admin/admin-menu.php';</script>";
    exit();
}

$stmt = $konek->prepare("SELECT foto FROM menu WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$oldData = $result->fetch_assoc();
$stmt->close();

if (!$oldData) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href='/admin/admin-menu.php';</script>";
    exit();
}

$newFileName = null;

if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        echo "<script>alert('Upload foto gagal'); window.location.href='/admin/edit-menu.php?id={$id}';</script>";
        exit();
    }

    $file = $_FILES['foto'];

    if ($file['size'] > 2 * 1024 * 1024) {
        echo "<script>alert('File terlalu besar. Maksimal 2MB'); window.location.href='/admin/edit-menu.php?id={$id}';</script>";
        exit();
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif'
    ];

    if (!array_key_exists($mime, $allowedMime)) {
        echo "<script>alert('Format file tidak valid'); window.location.href='/admin/edit-menu.php?id={$id}';</script>";
        exit();
    }

    $ext = $allowedMime[$mime];
    $newFileName = bin2hex(random_bytes(16)) . "." . $ext;
    $uploadPath = __DIR__ . "//assets/foto-menu/" . $newFileName;

    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        echo "<script>alert('Gagal menyimpan foto'); window.location.href='/admin/edit-menu.php?id={$id}';</script>";
        exit();
    }

    if (!empty($oldData['foto'])) {
        $oldPath = __DIR__ . "//assets/foto-menu/" . basename($oldData['foto']);

        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    $stmt = $konek->prepare("UPDATE menu SET nama = ?, harga = ?, foto = ?, jenis = ?, deskripsi = ? WHERE id = ?");
    $stmt->bind_param("sisssi", $nama, $harga, $newFileName, $jenis, $deskripsi, $id);
} else {
    $stmt = $konek->prepare("UPDATE menu SET nama = ?, harga = ?, jenis = ?, deskripsi = ? WHERE id = ?");
    $stmt->bind_param("sissi", $nama, $harga, $jenis, $deskripsi, $id);
}

if ($stmt->execute()) {
    echo "<script>alert('Data berhasil diupdate'); window.location.href='/admin/admin-menu.php';</script>";
} else {
    echo "<script>alert('Data gagal diupdate'); window.location.href='/admin/edit-menu.php?id={$id}';</script>";
}

$stmt->close();
exit();