<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: login.php");
    exit();
}

$order_id = $_GET['id'];
$sql = "SELECT * FROM orders WHERE id = $order_id AND user_id = " . $_SESSION['user_id'];
$order = $conn->query($sql)->fetch_assoc();

if (!$order) {
    echo "Đơn hàng không tồn tại!";
    exit();
}

$sql = "SELECT products.name, order_items.quantity, order_items.price 
        FROM order_items 
        JOIN products ON order_items.product_id = products.id
        WHERE order_items.order_id = $order_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; }
        a { text-decoration: none; background: #333; color: white; padding: 10px 20px; border-radius: 5px; }
    </style>
</head>
<body>

<h2>Chi tiết đơn hàng #<?php echo $order['id']; ?></h2>
<p>Ngày đặt: <?php echo $order['order_date']; ?></p>
<p>Tổng tiền: <?php echo number_format($order['total_price'], 0, ',', '.'); ?> VND</p>

<table>
    <tr>
        <th>Sản phẩm</th>
        <th>Số lượng</th>
        <th>Giá</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['quantity']; ?></td>
        <td><?php echo number_format($row['price'], 0, ',', '.'); ?> VND</td>
    </tr>
    <?php } ?>
</table>

<a href="index.php">Quay lại </a>

</body>
</html>
