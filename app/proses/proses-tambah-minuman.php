<?php
session_start();
require_once(__DIR__ . "/../config/koneksi.php");

if (!isset($_SESSION['username']) || $_SESSION['hak'] !== 'admin') {
    header("Location: /login.php");
    exit();
}

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Invalid CSRF token");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['simpan'])) {
    echo "<script>alert('Form belum disubmit'); window.location.href='/admin/tambah-minuman.php';</script>";
    exit();
}

$nama = trim($_POST['nama']);
$harga = (int) $_POST['harga'];
$deskripsi = trim($_POST['deskripsi']);

if ($nama === '' || $harga < 0 || $deskripsi === '') {
    echo "<script>alert('Input tidak valid'); window.location.href='p/admin/tambah-minuman.php';</script>";
    exit();
}

if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
    echo "<script>alert('Gagal mengunggah foto'); window.location.href='/admin/tambah-minuman.php';</script>";
    exit();
}

$file = $_FILES['foto'];

if ($file['size'] > 2 * 1024 * 1024) {
    echo "<script>alert('Ukuran file terlalu besar. Maksimal 2MB'); window.location.href='/admin/tambah-minuman.php';</script>";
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
    echo "<script>alert('Format file tidak valid'); window.location.href='/admin/tambah-minuman.php';</script>";
    exit();
}

$ext = $allowedMime[$mime];
$newName = bin2hex(random_bytes(16)) . "." . $ext;

$uploadPath = __DIR__ . "//assets/foto-minuman/" . $newName;

if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
    echo "<script>alert('Gagal menyimpan foto'); window.location.href='/admin/tambah-minuman.php';</script>";
    exit();
}

$stmt = $konek->prepare("INSERT INTO minuman (nama, harga, foto, deskripsi) VALUES (?, ?, ?, ?)");
$stmt->bind_param("siss", $nama, $harga, $newName, $deskripsi);

if ($stmt->execute()) {
    echo "<script>alert('Minuman berhasil ditambahkan'); window.location.href='/admin/admin-minuman.php';</script>";
} else {
    echo "<script>alert('Gagal menyimpan ke database'); window.location.href='/admin/tambah-minuman.php';</script>";
}

$stmt->close();
exit();