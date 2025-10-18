<?php
include 'config.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    if (!isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] = 1;
    } else {
        $_SESSION['cart'][$product_id]++;
    }

    echo "<script>alert('Sản phẩm đã được thêm vào giỏ hàng!');</script>";
    echo "<script>window.location='cart.php';</script>";
} else {
    echo "<script>alert('Lỗi! Không tìm thấy sản phẩm.');</script>";
    echo "<script>window.location='index.php';</script>";
}
?>

