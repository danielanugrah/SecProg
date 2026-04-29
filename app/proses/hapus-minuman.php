<?php
session_start();
require_once(__DIR__ . "/../config/koneksi.php");

// Admin only
if (!isset($_SESSION['username']) || $_SESSION['hak'] !== 'admin') {
    header("Location: /login.php");
    exit();
}

// Validate ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('ID tidak valid'); window.location.href='/admin/admin-minuman.php';</script>";
    exit();
}

$id = (int) $_GET['id'];

// Secure delete
$stmt = $konek->prepare("DELETE FROM minuman WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>alert('Data berhasil dihapus'); window.location.href='/admin/admin-minuman.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data'); window.location.href='/admin/admin-minuman.php';</script>";
}

$stmt->close();
exit();