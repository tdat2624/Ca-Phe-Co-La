<?php
session_start();
include 'config.php'; // Kết nối database

if (!isset($_SESSION['user_id'])) {
    echo "<p style='color: red;'>Bạn cần đăng nhập để đánh giá sản phẩm!</p>";
    echo "<a href='login.php'>🔑 Đăng nhập ngay</a>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];
    $user_id = $_SESSION['user_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    $sql = "INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiis", $product_id, $user_id, $rating, $comment);
    
    if ($stmt->execute()) {
        echo "<p style='color: green;'>🎉 Đánh giá đã được gửi thành công!</p>";
    } else {
        echo "<p style='color: red;'>⚠️ Lỗi: " . $stmt->error . "</p>";
    }
}
?>

<a href="index.php" style="display: inline-block; margin-top: 10px; padding: 10px 20px; background-color: #3498db; color: white; text-decoration: none; border-radius: 5px;">🏠 Về trang chủ</a>
