<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_items = $_SESSION['cart'] ?? [];
$total_price = 0;

// Kiểm tra giỏ hàng có sản phẩm không
if (empty($cart_items)) {
    echo "<script>alert('❌ Giỏ hàng trống! Vui lòng thêm sản phẩm.'); window.location='index.php';</script>";
    exit();
}

// Lấy dữ liệu sản phẩm
$product_ids = implode(",", array_keys($cart_items));
$stmt = $conn->prepare("SELECT id, name, price FROM products WHERE id IN ($product_ids)");
$stmt->execute();
$result = $stmt->get_result();
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[$row['id']] = $row;
}

// Tính tổng giá đơn hàng
foreach ($cart_items as $id => $quantity) {
    $total_price += $products[$id]['price'] * $quantity;
}

// Xử lý đặt hàng khi nhấn nút
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $payment_method = $_POST['payment_method'] ?? 'cod';

    if ($payment_method === 'cod') {
        echo "<script>
            if (confirm('Xác nhận thanh toán khi nhận hàng?')) {
                window.location.href = 'xacnhanthanhtoan.php';
            } else {
                window.location.href = 'checkout.php';
            }
        </script>";
        exit();
    } else {
        echo "<script>alert('✅ Chuyển đến cổng thanh toán online!'); window.location='xacnhanthanhtoanonl.php?total=$total_price';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 50%;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        h2, h3 {
            text-align: center;
        }
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .cart-table th, .cart-table td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        .total-row {
            background: #f8f8f8;
            font-size: 18px;
        }
        label {
            display: block;
            padding: 10px;
            font-size: 16px;
            cursor: pointer;
        }
        .btn-pay {
            display: block;
            width: 100%;
            padding: 12px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.3s;
        }
        .btn-pay:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Thanh toán</h2>
        <table class="cart-table">
            <tr>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá</th>
            </tr>
            <?php foreach ($cart_items as $id => $quantity): ?>
                <tr>
                    <td><?php echo $products[$id]['name']; ?></td>
                    <td><?php echo $quantity; ?></td>
                    <td><?php echo number_format($products[$id]['price'] * $quantity, 0, ',', '.'); ?> đ</td>
                </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="2"><strong>Tổng tiền:</strong></td>
                <td><strong><?php echo number_format($total_price, 0, ',', '.'); ?> đ</strong></td>
            </tr>
        </table>

        <form method="POST">
            <h3>Chọn phương thức thanh toán:</h3>
            <label>
                <input type="radio" name="payment_method" value="cod" checked> Thanh toán khi nhận hàng (COD)
            </label>
            <label>
                <input type="radio" name="payment_method" value="online"> Thanh toán Online (VNPay, MoMo)
            </label>
            <button type="submit" class="btn-pay">Đặt hàng</button>
        </form>
    </div>
</body>
</html> 