<?php
session_start();

if (!isset($_SESSION['pelanggan'])) {
    header("Location: /login.php");
    exit();
}

if (!isset($_GET['key'])) {
    header("Location: /cart.php");
    exit();
}

$key = $_GET['key'];

if (isset($_SESSION['cart'][$key])) {
    unset($_SESSION['cart'][$key]);
}

if (empty($_SESSION['cart'])) {
    unset($_SESSION['cart'], $_SESSION['cart_total']);
}

header("Location: /cart.php");
exit();