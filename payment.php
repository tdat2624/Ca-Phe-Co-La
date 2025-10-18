<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'];

// Lấy thông tin đơn hàng
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    echo "<script>alert('⚠️ Đơn hàng không tồn tại!'); window.location='order_status.php';</script>";
    exit();
}

// Tạo mã thanh toán duy nhất
$payment_code = strtoupper(substr(md5($order_id . time()), 0, 10));

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_code = $_POST['payment_code'] ?? '';

    if ($user_code === $payment_code) {
        // Cập nhật trạng thái đơn hàng
        $stmt = $conn->prepare("UPDATE orders SET status = 'paid' WHERE id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();

        echo "<script>alert('✅ Thanh toán thành công!'); window.location='order_status.php';</script>";
        exit();
    } else {
        echo "<script>alert('❌ Mã thanh toán không hợp lệ!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán đơn hàng</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 0; }
        .container { width: 50%; margin: 50px auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); }
        h2, h3 { text-align: center; }
        .form-group { margin-bottom: 15px; text-align: center; }
        input[type="text"] { width: 80%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        .btn-pay { display: block; width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 5px; font-size: 18px; cursor: pointer; margin-top: 15px; transition: 0.3s; }
        .btn-pay:hover { background: #218838; }
        .code-box { background: #f8f8f8; padding: 10px; text-align: center; font-size: 18px; font-weight: bold; border-radius: 5px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Thanh toán đơn hàng</h2>
        <p><strong>Mã đơn hàng:</strong> #<?php echo $order['id']; ?></p>
        <p><strong>Tổng tiền:</strong> <?php echo number_format($order['total_price'], 0, ',', '.'); ?> đ</p>

        <h3>Mã thanh toán của bạn:</h3>
        <div class="code-box"><?php echo $payment_code; ?></div>

        <form method="POST">
            <div class="form-group">
                <label>Nhập mã thanh toán để xác nhận:</label>
                <input type="text" name="payment_code" required>
            </div>
            <button type="submit" class="btn-pay">Xác nhận thanh toán</button>
        </form>
    </div>
</body>
</html>
