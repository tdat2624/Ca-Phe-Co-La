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

// Lấy sản phẩm trong giỏ hàng
$product_ids = implode(",", array_map('intval', array_keys($cart_items)));
$query = "SELECT id, price FROM products WHERE id IN ($product_ids)";
$result = $conn->query($query);

if ($result->num_rows === 0) {
    echo "<script>alert('❌ Không tìm thấy sản phẩm!'); window.location='index.php';</script>";
    exit();
}

$products = [];
$total_price = 0;
while ($row = $result->fetch_assoc()) {
    $products[$row['id']] = $row['price'];
}
foreach ($cart_items as $id => $quantity) {
    $total_price += $products[$id] * $quantity;
}

$shipping_fee = 30000;
$grand_total = $total_price + $shipping_fee;

// Khi bấm nút thanh toán
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $payment_method = $_POST['payment_method'];

    // 1️⃣ Tạo đơn hàng pending trước
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, order_date, payment_method, status) VALUES (?, ?, NOW(), ?, 'pending')");
    $stmt->bind_param("ids", $user_id, $grand_total, $payment_method);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // 2️⃣ Lưu chi tiết đơn hàng
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($cart_items as $id => $qty) {
        $stmt->bind_param("iiid", $order_id, $id, $qty, $products[$id]);
        $stmt->execute();
    }

    // 3️⃣ Lưu order_id vào session
    $_SESSION['order_id'] = $order_id;

    // 4️⃣ Redirect sang cổng thanh toán
    switch ($payment_method) {
        case 'vnpay':
            $redirect_url = "vnpay_pay.php?order_id=$order_id&amount=$grand_total";
            break;
        case 'momo':
            $redirect_url = "momo.php?order_id=$order_id&amount=$grand_total";
            break;
        case 'qr':
            $redirect_url = "confirm_payment.php?order_id=$order_id&amount=$grand_total";
            break;
        default:
            echo "<script>alert('❌ Cổng thanh toán không hợp lệ!'); window.location='index.php';</script>";
            exit();
    }

    header("Location: $redirect_url");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Thanh Toán Đơn Hàng</title>
<style>
body { background: #0f172a; font-family: "Segoe UI", sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
.checkout-container { background: #1e293b; padding: 30px; border-radius: 16px; box-shadow: 0px 6px 25px rgba(0,0,0,0.3); width: 400px; color: #f8fafc; text-align: center; }
.checkout-container h2 { margin-bottom: 20px; font-size: 22px; color: #38bdf8; }
.payment-options { background: #0f172a; border-radius: 12px; padding: 15px; margin-bottom: 20px; text-align: left; }
.payment-options label { display: block; margin: 8px 0; cursor: pointer; }
.summary { background: #0f172a; padding: 15px; border-radius: 12px; margin-bottom: 20px; font-size: 15px; }
.summary p { margin: 8px 0; }
.summary strong { color: #e2e8f0; }
.summary .total { color: #f87171; font-size: 16px; }
.btn-pay { width: 100%; padding: 12px; background: #3b82f6; color: #fff; border: none; border-radius: 10px; cursor: pointer; font-size: 16px; font-weight: bold; transition: background 0.2s ease-in-out; }
.btn-pay:hover { background: #2563eb; }
</style>
</head>
<body>
<div class="checkout-container">
    <h2>💳 Thanh Toán Đơn Hàng</h2>
    <form method="POST">
        <div class="payment-options">
            <label><input type="radio" name="payment_method" value="vnpay" required> VNPay</label>
            <label><input type="radio" name="payment_method" value="momo"> MoMo</label>
        </div>
        <div class="summary">
            <p><strong>Tổng tiền hàng:</strong> <?= number_format($total_price,0,',','.') ?> VND</p>
            <p><strong>Phí vận chuyển:</strong> <?= number_format($shipping_fee,0,',','.') ?> VND</p>
            <p class="total"><strong>Tổng thanh toán:</strong> <?= number_format($grand_total,0,',','.') ?> VND</p>
        </div>
        <button type="submit" class="btn-pay">💰 Tiến hành thanh toán</button>
    </form>
</div>
</body>
</html>
