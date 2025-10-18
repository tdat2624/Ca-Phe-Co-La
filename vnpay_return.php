<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');

$vnp_HashSecret = "PQFX0OBNPIYSFRD5CYA5K44CDMBR9P36";

$vnp_SecureHash = $_GET['vnp_SecureHash'] ?? '';
$inputData = array();
foreach ($_GET as $key => $value) {
    if ($key != "vnp_SecureHash" && $key != "vnp_SecureHashType") {
        $inputData[$key] = $value;
    }
}
ksort($inputData);
$hashData = urldecode(http_build_query($inputData));
$secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

$status = "error";
$message = "Chữ ký không hợp lệ";

if ($secureHash == $vnp_SecureHash) {
    $orderId    = $_GET['vnp_TxnRef']; // ID đơn hàng trong bảng orders
    $amount     = $_GET['vnp_Amount'] / 100;
    $respCode   = $_GET['vnp_ResponseCode'];
    $payDate    = $_GET['vnp_PayDate'];

    if ($respCode == '00') {
        $status = "success";
        $message = "Thanh toán thành công!";

        // Kết nối DB
        $conn = new mysqli("localhost", "root", "", "coffee_shop");
        if ($conn->connect_error) {
            die("Kết nối DB thất bại: " . $conn->connect_error);
        }

        // Lấy thông tin người nhận (truyền từ form đặt hàng bằng SESSION)
        session_start();
        $customer_name    = $_SESSION['customer_name'] ?? '';
        $customer_phone   = $_SESSION['customer_phone'] ?? '';
        $customer_address = $_SESSION['customer_address'] ?? '';

        // Cập nhật đơn hàng
        $stmt = $conn->prepare("UPDATE orders 
                                SET status = 'completed', 
                                    payment_method = 'vnpay', 
                                    total_price = ?, 
                                    customer_name = ?, 
                                    customer_phone = ?, 
                                    customer_address = ?
                                WHERE id = ?");
        $stmt->bind_param("dsssi", $amount, $customer_name, $customer_phone, $customer_address, $orderId);
        $stmt->execute();
        $stmt->close();
        $conn->close();

        // Xóa thông tin tạm lưu
        unset($_SESSION['customer_name'], $_SESSION['customer_phone'], $_SESSION['customer_address']);
    } else {
        $status = "fail";
        $message = "Thanh toán thất bại!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả thanh toán VNPay</title>
    <style>
        body { font-family: Arial; background: #f9f9f9; padding: 20px; }
        .result { max-width: 600px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 8px rgba(0,0,0,0.1);}
        h2 { text-align: center; color: #333; }
        .success { color: green; font-weight: bold; }
        .fail { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="result">
        <h2>KẾT QUẢ THANH TOÁN VNPAY</h2>
        <p><b>ID đơn hàng:</b> <?= htmlspecialchars($_GET['vnp_TxnRef'] ?? '') ?></p>
        <p><b>Số tiền:</b> <?= isset($_GET['vnp_Amount']) ? number_format($_GET['vnp_Amount']/100, 0, ',', '.') . " VND" : '' ?></p>
        <p><b>Mã phản hồi:</b> <?= $_GET['vnp_ResponseCode'] ?? '' ?></p>
        <p><b>Thời gian thanh toán:</b> <?= $_GET['vnp_PayDate'] ?? '' ?></p>
        <p><b>Kết quả:</b> 
            <span class="<?= $status == 'success' ? 'success' : 'fail' ?>">
                <?= $message ?>
            </span>
        </p>
    </div>
</body>
</html>
