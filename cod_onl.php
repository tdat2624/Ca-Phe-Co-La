<?php
session_start();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh Toán</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #1c1c1c;
            color: #fff;
            font-family: Arial, sans-serif;
        }
        .container {
            margin-top: 80px;
        }
        .card {
            background-color: #2a2a2a;
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.5);
            padding: 30px;
            text-align: center;
        }
        .btn-option {
            margin: 10px;
            padding: 15px 30px;
            border-radius: 12px;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div class="card">
            <h2 class="mb-4">Chọn Hình Thức Thanh Toán</h2>
            <a href="order_table.php" class="btn btn-warning btn-option">🍽️ Đặt bàn tại quán</a>
            <a href="checkout.php" class="btn btn-success btn-option">🛵 Đặt hàng online</a>
        </div>
    </div>
</body>
</html>
