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

if (empty($cart_items)) {
    echo "<script>alert('❌ Giỏ hàng trống! Vui lòng thêm sản phẩm.'); window.location='index.php';</script>";
    exit();
}

// Lấy dữ liệu sản phẩm từ giỏ hàng
$product_ids = implode(",", array_keys($cart_items));
$stmt = $conn->prepare("SELECT id, price FROM products WHERE id IN ($product_ids)");
$stmt->execute();
$result = $stmt->get_result();
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[$row['id']] = $row['price'];
}

// Tính tổng tiền đơn hàng
foreach ($cart_items as $id => $quantity) {
    $total_price += $products[$id] * $quantity;
}

// Xử lý đặt hàng khi form được gửi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Chỉ nhập thông tin khách hàng, không lưu vào CSDL
    $customer_name = $_POST['customer_name'];
    $customer_phone = $_POST['customer_phone'];
    $customer_address = $_POST['customer_address'];

    // Lưu đơn hàng vào CSDL (KHÔNG LƯU THÔNG TIN KHÁCH HÀNG)
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, order_date, payment_method, status) VALUES (?, ?, NOW(), 'cod', 'pending')");
    $stmt->bind_param("id", $user_id, $total_price);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Lưu chi tiết đơn hàng
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($cart_items as $id => $quantity) {
        $stmt->bind_param("iiid", $order_id, $id, $quantity, $products[$id]);
        $stmt->execute();
    }

    // Xóa giỏ hàng
    unset($_SESSION['cart']);

    // Hiển thị thông báo đặt hàng thành công
    echo "<script>alert('✅ Đặt hàng thành công!'); window.location='order_detail.php?id=$order_id';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin đặt hàng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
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
        h2 {
            text-align: center;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        input[type="text"], input[type="tel"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.3s;
        }
        .btn-submit:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Nhập Thông Tin Đặt Hàng</h2>
        <form method="POST">
            <div class="form-group">
                <label for="customer_name">Tên khách hàng:</label>
                <input type="text" id="customer_name" name="customer_name" required>
            </div>
            <div class="form-group">
                <label for="customer_phone">Số điện thoại:</label>
                <input type="tel" id="customer_phone" name="customer_phone" required>
            </div>
            <div class="form-group">
                <label for="customer_address">Địa chỉ:</label>
                <input type="text" id="customer_address" name="customer_address" required>
            </div>
            <a href="payment_gateway.php" class="btn">Chuyển đến thanh toán </a>
        </form>
    </div>
</body>
</html>