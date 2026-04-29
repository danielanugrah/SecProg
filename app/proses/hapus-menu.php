<?php
session_start();
require_once(__DIR__ . "/../config/koneksi.php");

if (!isset($_SESSION['username']) || $_SESSION['hak'] !== 'admin') {
    header("Location: /login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('ID tidak valid'); window.location.href='/admin/admin-menu.php';</script>";
    exit();
}

$id = (int) $_GET['id'];

$stmt = $konek->prepare("DELETE FROM menu WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>alert('Data berhasil dihapus'); window.location.href='/admin/admin-menu.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data'); window.location.href='/admin/admin-menu.php';</script>";
}

$stmt->close();
exit();