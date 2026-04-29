<?php
session_start();
require_once(__DIR__ . "/../app/config/koneksi.php");

if (!isset($_SESSION['pelanggan'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'], $_GET['type']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id'];
$type = $_GET['type'];

if (!in_array($type, ['makanan', 'minuman'])) {
    header("Location: index.php");
    exit();
}

$table = ($type === 'makanan') ? 'menu' : 'minuman';

$stmt = $konek->prepare("SELECT id FROM $table WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

if ($result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$cartKey = $type . "_" . $id;

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$cartKey])) {
    $_SESSION['cart'][$cartKey]['qty'] += 1;
} else {
    $_SESSION['cart'][$cartKey] = [
        'id' => $id,
        'type' => $type,
        'qty' => 1
    ];
}

header("Location: menu.php");
exit();