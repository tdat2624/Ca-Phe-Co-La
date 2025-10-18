<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_items = $_SESSION['cart'] ?? [];

if (empty($cart_items)) {
    echo "<script>alert('❌ Giỏ hàng trống!'); window.location='index.php';</script>";
    exit();
}

// Lấy sản phẩm từ DB
$product_ids = implode(",", array_map('intval', array_keys($cart_items)));
$query = "SELECT id, name, price FROM products WHERE id IN ($product_ids)";
$result = $conn->query($query);

$products = [];
$total_price = 0;

while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    $products[$id] = $row;
    $total_price += $row['price'] * $cart_items[$id];
}

$shipping_fee = 30000;
$grand_total = $total_price + $shipping_fee;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xác Nhận Thanh Toán</title>
    <style>
        body { font-family: Arial, sans-serif; background:#111; color:#fff; }
        .container { max-width:650px; margin:40px auto; padding:20px; background:#222; border-radius:10px; }
        h2 { text-align:center; }
        table { width:100%; border-collapse: collapse; margin:20px 0; }
        table th, table td { border:1px solid #555; padding:10px; text-align:left; }
        table th { background:#333; }
        .total { font-size:18px; font-weight:bold; color:#ff4c4c; }
        .qr { text-align:center; margin-top:20px; }
        .qr img { width:250px; }
        .btn { display:inline-block; margin-top:20px; padding:12px 20px; border:none; border-radius:8px;
               font-size:16px; cursor:pointer; transition:0.3s; }
        .btn-success { background:#28a745; color:white; }
        .btn-success:hover { background:#218838; }
    </style>
</head>
<body>
<div class="container">
    <h2>✅ Xác Nhận Thanh Toán</h2>

    <table>
        <tr>
            <th>Sản phẩm</th>
            <th>SL</th>
            <th>Giá</th>
            <th>Thành tiền</th>
        </tr>
        <?php foreach ($cart_items as $id => $qty): ?>
            <tr>
                <td><?= htmlspecialchars($products[$id]['name']) ?></td>
                <td><?= $qty ?></td>
                <td><?= number_format($products[$id]['price'], 0, ',', '.') ?> VNĐ</td>
                <td><?= number_format($products[$id]['price'] * $qty, 0, ',', '.') ?> VNĐ</td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3">Tổng tiền hàng</td>
            <td><?= number_format($total_price, 0, ',', '.') ?> VNĐ</td>
        </tr>
        <tr>
            <td colspan="3">Phí vận chuyển</td>
            <td><?= number_format($shipping_fee, 0, ',', '.') ?> VNĐ</td>
        </tr>
        <tr class="total">
            <td colspan="3">Tổng thanh toán</td>
            <td><?= number_format($grand_total, 0, ',', '.') ?> VNĐ</td>
        </tr>
    </table>

    <div class="qr">
        <p>📷 Quét mã QR để thanh toán:</p>
        <img src="uploads/1.png" alt="QR Code Thanh Toán">
        <p>Số tiền cần chuyển: <b><?= number_format($grand_total, 0, ',', '.') ?> VNĐ</b></p>
    </div>

    <!-- Nút xác nhận đã thanh toán -->
    <form action="thankyou.php" method="POST" style="text-align:center;">
        <button type="submit" class="btn btn-success">✔ Tôi đã thanh toán</button>
    </form>
</div>
</body>
</html>
