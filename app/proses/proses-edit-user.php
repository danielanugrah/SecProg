<?php
session_start();
require_once(__DIR__ . "/../config/koneksi.php");

if (!isset($_SESSION['username']) || $_SESSION['hak'] !== 'admin') {
    header("Location: /login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['update'])) {
    header("Location: /admin/admin-user.php");
    exit();
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

if ($id <= 0 || $nama === '' || $email === '' || $username === '' || $alamat === '') {
    echo "<script>alert('Input tidak valid'); window.location.href='/admin/admin-user.php';</script>";
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Format email tidak valid'); window.location.href='/admin/edit-user.php?id={$id}';</script>";
    exit();
}

if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
    echo "<script>alert('Username tidak valid'); window.location.href='/admin/edit-user.php?id={$id}';</script>";
    exit();
}

$stmt = $konek->prepare("SELECT id FROM user WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    echo "<script>alert('User tidak ditemukan'); window.location.href='/admin/admin-user.php';</script>";
    exit();
}

$stmt->close();

$stmt = $konek->prepare("SELECT id FROM user WHERE (username = ? OR email = ?) AND id != ?");
$stmt->bind_param("ssi", $username, $email, $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $stmt->close();
    echo "<script>alert('Username atau email sudah digunakan'); window.location.href='/admin/edit-user.php?id={$id}';</script>";
    exit();
}

$stmt->close();

if ($password !== '') {
    if (strlen($password) < 8) {
        echo "<script>alert('Password minimal 8 karakter'); window.location.href='/admin/edit-user.php?id={$id}';</script>";
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $konek->prepare("UPDATE user SET nama = ?, email = ?, username = ?, pass = ?, alamat = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $nama, $email, $username, $hashedPassword, $alamat, $id);
} else {
    $stmt = $konek->prepare("UPDATE user SET nama = ?, email = ?, username = ?, alamat = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $nama, $email, $username, $alamat, $id);
}

if ($stmt->execute()) {
    echo "<script>alert('Data berhasil diedit'); window.location.href='/admin/admin-user.php';</script>";
} else {
    echo "<script>alert('Data gagal diedit'); window.location.href='/admin/edit-user.php?id={$id}';</script>";
}

$stmt->close();
exit();