<?php
session_start();
include 'config.php';

$product_id = $_GET['product_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['user_id'])) {
        echo "<p style='color: red;'>⚠️ Bạn cần đăng nhập để đánh giá.</p>";
    } else {
        $user_id = $_SESSION['user_id'];
        $rating = $_POST['rating'];
        $comment = trim($_POST['comment']);

        if (empty($comment)) {
            echo "<p style='color: red;'>⚠️ Vui lòng nhập nội dung đánh giá.</p>";
        } else {
            $sql = "INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iiis", $product_id, $user_id, $rating, $comment);
            
            if ($stmt->execute()) {
                echo "<p class='success'>🎉 Đánh giá đã được gửi!</p>";
            } else {
                echo "<p class='error'>⚠️ Lỗi: " . $stmt->error . "</p>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đánh giá sản phẩm</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #3E2723;
            color: white;
            text-align: center;
            padding: 20px;
        }
        .container {
            max-width: 500px;
            background: #5C3D2E;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            margin: auto;
        }
        h2 {
            margin-bottom: 15px;
        }
        select, textarea, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            border: none;
            font-size: 16px;
        }
        select {
            background: #FFCC80;
        }
        textarea {
            resize: none;
            height: 100px;
            background: #FFF3E0;
        }
        button {
            background: #8B5A2B;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #6D4C41;
        }
        .success {
            color: #4CAF50;
            font-weight: bold;
        }
        .error {
            color: #FF5722;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📢 Đánh giá sản phẩm</h2>
        <form method="POST">
            <label for="rating">Chọn đánh giá:</label>
            <select name="rating" required>
                <option value="5">⭐⭐⭐⭐⭐ - Tuyệt vời</option>
                <option value="4">⭐⭐⭐⭐ - Tốt</option>
                <option value="3">⭐⭐⭐ - Bình thường</option>
                <option value="2">⭐⭐ - Tệ</option>
                <option value="1">⭐ - Rất tệ</option>
            </select>
            <textarea name="comment" placeholder="Nhập đánh giá của bạn..." required></textarea>
            <button type="submit">📩 Gửi đánh giá</button>
            <a href="index.php">Trang chủ </a>
        </form>
    </div>
</body>
</html>
