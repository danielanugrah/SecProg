<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once(__DIR__ . "/../config/koneksi.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("ERROR: Not POST request");
}

if (!isset($_POST['csrf_token'])) {
    die("ERROR: CSRF token missing from form");
}

if (!isset($_SESSION['csrf_token'])) {
    die("ERROR: CSRF token missing from session");
}

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("ERROR: CSRF token mismatch");
}

$nama = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$alamat = trim($_POST['alamat'] ?? '');

if ($nama === '' || $username === '' || $email === '' || $password === '' || $alamat === '') {
    die("ERROR: Missing required field");
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$hak = "user";

$stmt = $konek->prepare("INSERT INTO user (nama, email, username, pass, alamat, hak) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $nama, $email, $username, $hashedPassword, $alamat, $hak);

if (!$stmt->execute()) {
    die("ERROR: Insert failed - " . $stmt->error);
}

$stmt->close();

echo "<script>alert('Registrasi berhasil'); window.location='/login.php';</script>";
exit();