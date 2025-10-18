<?php
session_start();

// Hàm tạo mã giảm giá ngẫu nhiên
function generateDiscountCode($length = 8) {
    return strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, $length));
}

// Kiểm tra nếu chưa có mã hoặc đã quá 3 giờ thì tạo mã mới
if (!isset($_SESSION['discount_code']) || !isset($_SESSION['discount_expire']) || time() > $_SESSION['discount_expire']) {
    $_SESSION['discount_code'] = generateDiscountCode();
    $_SESSION['discount_expire'] = time() + (3 * 3600); // 3 giờ
}

// Lấy thông tin mã giảm giá từ session
$discountCode = $_SESSION['discount_code'];
$expirationTime = date("H:i:s d/m/Y", $_SESSION['discount_expire']);

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎟️ Phiếu Giảm Giá</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #3E2723;
            color: white;
            text-align: center;
            padding: 20px;
        }
        .voucher-container {
            background: #5D4037;
            padding: 20px;
            border-radius: 10px;
            width: 50%;
            margin: auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .voucher-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .discount-code {
            font-size: 20px;
            font-weight: bold;
            background: #D7CCC8;
            color: #5D4037;
            padding: 10px;
            display: inline-block;
            border-radius: 5px;
        }
        .expiration {
            margin-top: 10px;
            font-size: 16px;
        }
        .conditions {
            font-size: 14px;
            margin-top: 15px;
        }
        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #FF9800;
            color: white;
            font-weight: bold;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn:hover {
            background: #F57C00;
        }
    </style>
</head>
<body>
    <div class="voucher-container">
        <div class="voucher-title">🎉 Phiếu Giảm Giá Đặc Biệt!</div>
        <div class="discount-code">MÃ: <?= $discountCode ?></div>
        <p>✨ Giảm 50.000đ cho đơn hàng từ 200.000đ trở lên!</p>
        <p class="expiration">⏳ Hạn sử dụng: <?= $expirationTime ?></p>
        <p class="conditions">📌 Áp dụng cho tất cả sản phẩm cà phê và bánh ngọt.</p>
        <a href="index.php" class="btn">🛒 Sử Dụng Ngay</a>
    </div>
</body>
</html>
