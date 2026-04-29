<?php
session_start();
require_once(__DIR__ . "/../config/koneksi.php");

header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /login.php");
    exit();
}

if (
    !isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    session_destroy();
    die("CSRF validation failed");
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    echo "<script>alert('Username and password required'); window.location='/login.php';</script>";
    exit();
}

if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
    echo "<script>alert('Invalid input'); window.location='/login.php';</script>";
    exit();
}

$stmt = $konek->prepare("SELECT id, nama, email, username, pass, hak, alamat FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if ($user && password_verify($password, $user['pass'])) {
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['hak'] = $user['hak'];
    $_SESSION['LAST_ACTIVITY'] = time();

    $_SESSION['pelanggan'] = [
        'id' => $user['id'],
        'nama' => $user['nama'],
        'email' => $user['email'],
        'username' => $user['username'],
        'hak' => $user['hak'],
        'alamat' => $user['alamat']
    ];

    if ($user['hak'] === "admin") {
        header("Location: /admin/admin.php");
    } else {
        header("Location: /index.php");
    }
    exit();
}

echo "<script>alert('Invalid username or password'); window.location='/login.php';</script>";
exit();