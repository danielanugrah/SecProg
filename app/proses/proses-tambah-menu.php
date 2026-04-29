<?php
session_start();
require_once(__DIR__ . "/../config/koneksi.php");

// 🔐 Admin only
if (!isset($_SESSION['username']) || $_SESSION['hak'] !== 'admin') {
    header("Location: /login.php");
    exit();
}

// 🛡️ CSRF check
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Invalid CSRF token");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validate input
    $nama = trim($_POST['nama']);
    $harga = (int) $_POST['harga'];
    $jenis = trim($_POST['jenis']);
    $deskripsi = trim($_POST['deskripsi']);

    if ($nama === '' || $harga < 0 || $jenis === '' || $deskripsi === '') {
        echo "<script>alert('Input tidak valid'); window.location.href='/admin/tambah-menu.php';</script>";
        exit();
    }

    // FILE UPLOAD
    if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        echo "<script>alert('Upload gagal'); window.location.href='/admin/tambah-menu.php';</script>";
        exit();
    }

    $file = $_FILES['foto'];

    // Limit size (2MB)
    if ($file['size'] > 2 * 1024 * 1024) {
        echo "<script>alert('File terlalu besar (max 2MB)'); window.location.href='/admin/tambah-menu.php';</script>";
        exit();
    }

    // Validate MIME type (REAL check)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif'
    ];

    if (!array_key_exists($mime, $allowedMime)) {
        echo "<script>alert('Format file tidak valid'); window.location.href='/admin/tambah-menu.php';</script>";
        exit();
    }

    // Generate safe random filename
    $ext = $allowedMime[$mime];
    $newName = bin2hex(random_bytes(16)) . "." . $ext;

    // Correct path
    $uploadPath = __DIR__ . "/assets/foto-menu/" . $newName;

    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        echo "<script>alert('Gagal menyimpan file'); window.location.href='/admin/tambah-menu.php';</script>";
        exit();
    }

    // Insert DB
    $stmt = $konek->prepare("INSERT INTO menu (nama, harga, jenis, deskripsi, foto) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisss", $nama, $harga, $jenis, $deskripsi, $newName);

    if ($stmt->execute()) {
        echo "<script>alert('Menu berhasil ditambahkan'); window.location.href='/admin/admin-menu.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan ke database'); window.location.href='/admin/tambah-menu.php';</script>";
    }

    $stmt->close();
}