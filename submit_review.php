<?php
session_start();
include 'config.php'; // Kết nối database

// Kiểm tra nếu người dùng chưa đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo "Bạn cần đăng nhập để bình luận!";
    exit();
}

// Kiểm tra dữ liệu gửi từ form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $rating = $_POST['rating'];
    $comment = trim($_POST['comment']);

    // Kiểm tra dữ liệu hợp lệ
    if (empty($comment) || !is_numeric($rating) || $rating < 1 || $rating > 5) {
        echo "Dữ liệu không hợp lệ!";
        exit();
    }

    // Chèn đánh giá vào database
    $stmt = $conn->prepare("INSERT INTO reviews (user_id, product_id, rating, comment, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("iiis", $user_id, $product_id, $rating, $comment);

    if ($stmt->execute()) {
        // Chuyển hướng lại trang chi tiết sản phẩm
        header("Location: product_detail.php?id=" . $product_id);
        exit();
    } else {
        echo "Lỗi khi gửi đánh giá!";
    }
}
?>
