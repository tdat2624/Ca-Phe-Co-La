<?php
session_start();
// Xóa giỏ hàng sau khi thanh toán thành công
unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cảm ơn khách hàng</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f8f9fa; text-align:center; padding:50px; }
        .box { background:white; max-width:500px; margin:auto; padding:30px; border-radius:12px; 
               box-shadow:0 4px 12px rgba(0,0,0,0.1); }
        h2 { color:#28a745; margin-bottom:20px; }
        p { font-size:18px; margin-bottom:20px; }
        .btn { display:inline-block; padding:12px 20px; font-size:16px; border:none; border-radius:8px;
               cursor:pointer; text-decoration:none; }
        .btn-home { background:#007bff; color:white; }
        .btn-home:hover { background:#0056b3; }
    </style>
</head>
<body>
    <div class="box">
        <h2>🎉 Cảm ơn bạn đã đặt hàng!</h2>
        <p>Đơn hàng của bạn đang được xử lý. Chúng tôi sẽ liên hệ sớm.</p>
        <a href="index.php" class="btn btn-home">⬅ Tiếp tục mua hàng</a>
    </div>
</body>
</html>
