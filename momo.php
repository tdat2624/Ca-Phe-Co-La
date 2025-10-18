<?php
session_start();
include 'config.php';

if (!isset($_GET['amount'])) {
    die("Thiếu số tiền!");
}

$amount = intval($_GET['amount']);

// Cấu hình MoMo Sandbox
$endpoint   = "https://test-payment.momo.vn/v2/gateway/api/create";
$partnerCode = "MOMO";
$accessKey   = "F8BBA842ECF85";
$secretKey   = "K951B6PE1waDMi640xX08PD3vg6EkVlz";


$orderId   = time() . "";
$orderInfo = "Thanh toán đơn hàng tại Coffee Shop";
$redirectUrl = "http://localhost/thankyou.php";
$ipnUrl      = "http://localhost/momo_ipn.php";
$extraData   = "";

$requestId   = time() . "";
$requestType = "captureWallet";

// Tạo chữ ký
$rawHash = "accessKey=" . $accessKey .
    "&amount=" . $amount .
    "&extraData=" . $extraData .
    "&ipnUrl=" . $ipnUrl .
    "&orderId=" . $orderId .
    "&orderInfo=" . $orderInfo .
    "&partnerCode=" . $partnerCode .
    "&redirectUrl=" . $redirectUrl .
    "&requestId=" . $requestId .
    "&requestType=" . $requestType;

$signature = hash_hmac("sha256", $rawHash, $secretKey);

// Tạo payload gửi MoMo
$data = array(
    'partnerCode' => $partnerCode,
    'partnerName' => "Test",
    "storeId"     => "MomoTestStore",
    'requestId'   => $requestId,
    'amount'      => $amount,
    'orderId'     => $orderId,
    'orderInfo'   => $orderInfo,
    'redirectUrl' => $redirectUrl,
    'ipnUrl'      => $ipnUrl,
    'lang'        => 'vi',
    'extraData'   => $extraData,
    'requestType' => $requestType,
    'signature'   => $signature
);

// Gửi request bằng CURL
$ch = curl_init($endpoint);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

// ⚠️ Tắt SSL Verify để chạy localhost (KHÔNG dùng trên server thật)
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$result = curl_exec($ch);
if ($result === false) {
    die("Lỗi CURL: " . curl_error($ch));
}
curl_close($ch);

$response = json_decode($result, true);

if (isset($response['payUrl'])) {
    header('Location: ' . $response['payUrl']);
    exit;
} else {
    echo "❌ Lỗi tạo thanh toán MoMo!<br>";
    echo "Phản hồi từ MoMo API:<pre>";
    print_r($response);
    echo "</pre>";
}
