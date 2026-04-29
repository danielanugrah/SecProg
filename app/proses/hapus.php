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
    echo "<script>alert('ID tidak valid'); window.location.href='/admin/admin-user.php';</script>";
    exit();
}

$id = (int) $_GET['id'];

// Prevent admin deleting themselves (important)
if (isset($_SESSION['pelanggan']['id']) && $_SESSION['pelanggan']['id'] == $id) {
    echo "<script>alert('Tidak bisa menghapus akun sendiri'); window.location.href='/admin/admin-user.php';</script>";
    exit();
}

// Delete user
$stmt = $konek->prepare("DELETE FROM user WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>alert('Data berhasil dihapus'); window.location.href='/admin/admin-user.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data'); window.location.href='/admin/admin-user.php';</script>";
}

$stmt->close();
exit();