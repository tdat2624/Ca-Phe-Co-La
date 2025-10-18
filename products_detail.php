<?php
session_start();
include 'config.php'; // Kết nối database

// Kiểm tra ID sản phẩm
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($product_id <= 0) {
    die("<p style='color: red;'>Sản phẩm không tồn tại!</p>");
}

// Lấy thông tin sản phẩm
$stmt = $conn->prepare("SELECT name, price, image, category, description FROM products WHERE id = ?");
if (!$stmt) {
    die("Lỗi truy vấn sản phẩm.");
}
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    die("<p style='color: red;'>Sản phẩm không tồn tại!</p>");
}
$product = $result->fetch_assoc();

// Truy vấn đánh giá sản phẩm
$review_stmt = $conn->prepare("SELECT reviews.user_id, users.username, reviews.rating, reviews.comment, reviews.created_at FROM reviews JOIN users ON reviews.user_id = users.id WHERE reviews.product_id = ? ORDER BY reviews.created_at DESC");
$review_stmt->bind_param("i", $product_id);
$review_stmt->execute();
$reviews = $review_stmt->get_result();

// Tính trung bình đánh giá
$avg_stmt = $conn->prepare("SELECT AVG(rating) as avg_rating FROM reviews WHERE product_id = ?");
$avg_stmt->bind_param("i", $product_id);
$avg_stmt->execute();
$avg_result = $avg_stmt->get_result();
$avg_rating = round($avg_result->fetch_assoc()['avg_rating'] ?? 0, 1);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['name']) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1e1e1e;
            color: #f5f5f5;
            text-align: center;
            padding: 20px;
        }
        .product-container {
            max-width: 600px;
            margin: auto;
            background: #2c2c2c;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
        }
        .product-img {
            width: 100%;
            border-radius: 12px;
        }
        .category {
            font-style: italic;
            color: #a0a0a0;
        }
        .price {
            font-size: 22px;
            font-weight: bold;
            color: #ffb300;
        }
        .review-container {
            margin-top: 20px;
            text-align: left;
        }
        .review {
            background: #3a3a3a;
            padding: 12px;
            margin-top: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
            transition: transform 0.2s;
        }
        .review:hover {
            transform: scale(1.02);
        }
        .rating {
            color: #ffcc00;
            font-size: 18px;
        }
        .review-username {
            font-weight: bold;
            color: #ffb300;
        }
        .review-date {
            font-size: 12px;
            color: #a0a0a0;
        }
        form {
            background: #3a3a3a;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
            text-align: left;
        }
        textarea, select, button {
            width: 100%;
            padding: 8px;
            margin-top: 10px;
            border-radius: 5px;
            border: none;
        }
        textarea {
            background: #2c2c2c;
            color: #f5f5f5;
            resize: vertical;
        }
        button {
            background-color: #ffb300;
            color: black;
            font-weight: bold;
            cursor: pointer;
            padding: 10px;
        }
        button:hover {
            background-color: #ffa000;
        }
    </style>
</head>
<body>
<div class="product-container">
    <h2><?= htmlspecialchars($product['name']) ?></h2>
    <img class="product-img" src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
    <p class="category">Loại: <?= htmlspecialchars($product['category']) ?></p>
    <p class="price"><?= number_format($product['price'], 0, ',', '.') ?> VND</p>
    <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
    
    <h3>⭐ Đánh giá trung bình: <?= $avg_rating ?> / 5</h3>

    <div class="review-container">
        <h3>📝 Đánh giá của khách hàng:</h3>
        <?php while ($review = $reviews->fetch_assoc()): ?>
            <div class="review">
                <p class="review-username">🔹 <?= htmlspecialchars($review['username']) ?></p>
                <p class="review-date">🕒 <?= date("d/m/Y H:i", strtotime($review['created_at'])) ?></p>
                <p class="rating">⭐ <?= $review['rating'] ?>/5</p>
                <p><?= htmlspecialchars($review['comment']) ?></p>
            </div>
        <?php endwhile; ?>
    </div>

    <?php if (isset($_SESSION['user_id'])): ?>
        <form method="POST" action="submit_review.php">
            <input type="hidden" name="product_id" value="<?= $product_id ?>">
            <label for="rating">Chọn đánh giá:</label>
            <select name="rating" required>
                <option value="5">⭐⭐⭐⭐⭐</option>
                <option value="4">⭐⭐⭐⭐</option>
                <option value="3">⭐⭐⭐</option>
                <option value="2">⭐⭐</option>
                <option value="1">⭐</option>
            </select>
            <textarea name="comment" placeholder="Nhập đánh giá của bạn..." required></textarea>
            <button type="submit">Gửi đánh giá</button>
        </form>
    <?php else: ?>
        <p><a href="login.php">Đăng nhập</a> để viết đánh giá.</p>
    <?php endif; ?>

    <br>
    <a href="index.php">⬅ Quay lại</a>
</div>
</body>
</html>