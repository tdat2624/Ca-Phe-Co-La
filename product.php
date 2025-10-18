<?php
session_start();
include 'config.php'; // Kết nối database

// Kiểm tra nếu product_id có trong URL hoặc POST
$product_id = isset($_GET['product_id']) ? $_GET['product_id'] : (isset($_POST['product_id']) ? $_POST['product_id'] : '');
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đánh Giá Sản Phẩm</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .review-form {
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .review-form h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .review-form label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        .review-form select,
        .review-form textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        .review-form button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background: #ff6600;
            color: white;
            border: none;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .review-form button:hover {
            background: #cc5200;
        }
    </style>
</head>
<body>

<form class="review-form" action="add_review.php" method="post">
    <h2>Đánh Giá Sản Phẩm</h2>
    <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product_id); ?>">

    <label for="rating">Chọn đánh giá:</label>
    <select name="rating" required>
        <option value="5">⭐⭐⭐⭐⭐ - Tuyệt vời</option>
        <option value="4">⭐⭐⭐⭐ - Tốt</option>
        <option value="3">⭐⭐⭐ - Bình thường</option>
        <option value="2">⭐⭐ - Kém</option>
        <option value="1">⭐ - Rất tệ</option>
    </select>

    <label for="comment">Nhận xét:</label>
    <textarea name="comment" rows="4" placeholder="Viết nhận xét của bạn..." required></textarea>

    <button type="submit">Gửi đánh giá</button>
</form>

</body>
</html>
