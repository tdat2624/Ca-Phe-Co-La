<?php
include 'config.php';

// Truy vấn danh sách đồ uống
$sql = "SELECT * FROM products WHERE category = 'coffee' ORDER BY name";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Đồ Uống</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #3E2723;
            color: #fff;
            text-align: center;
        }

        h1 {
            background-color: #5C3D2E;
            color: white;
            padding: 20px;
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }

        .menu {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
        }

        .menu a {
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 8px;
            background: #8B5A2B;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }

        .menu a:hover {
            background: #5C3D2E;
        }

        .product-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            padding: 30px;
            max-width: 1200px;
            margin: auto;
        }

        .product {
            background: #6D4C41;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
            padding: 20px;
            transition: transform 0.3s;
            text-align: center;
        }

        .product:hover {
            transform: scale(1.05);
        }

        .product img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #3E2723;
        }

        .product h3 {
            font-size: 20px;
            color: #FFCCBC;
            margin: 15px 0;
        }

        .product p {
            font-size: 18px;
            color: #FFD180;
            font-weight: bold;
        }

        .rating {
            margin-top: 10px;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            color: #FFEB3B;
        }

        .review-link {
            color: #FF9800;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .review-link:hover {
            text-decoration: underline;
        }

        .product form {
            margin-top: 15px;
        }

        .product button {
            width: 100%;
            padding: 12px;
            border: none;
            background: #8B5A2B;
            color: white;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
        }

        .product button:hover {
            background: #5C3D2E;
        }
    </style>
</head>
<body>

<h1>🥤 Menu Đồ Uống 🥤</h1>

<div class="menu">
    <a href="index.php">🏠 Trang chủ</a>
    <a href="menu_banh.php">🍰 Bánh ngọt</a>
    <a href="cart.php">🛒 Giỏ hàng</a>
    <a href="logout.php">🚪 Đăng xuất</a>
</div>

<div class="product-container">
    <?php while ($row = $result->fetch_assoc()) { 
        $product_id = $row['id'];

        // Lấy đánh giá trung bình
        $review_sql = "SELECT AVG(rating) as avg_rating FROM reviews WHERE product_id = $product_id";
        $review_result = $conn->query($review_sql);
        $avg_rating = round($review_result->fetch_assoc()['avg_rating'] ?? 0, 1);
    ?>
        <div class="product">
        <img src="/<?= htmlspecialchars($row['image']) ?>" alt="Sản phẩm" loading="lazy">
            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
            <p><?php echo number_format($row['price'], 0, ',', '.'); ?> VND</p>

            <!-- Hiển thị đánh giá -->
            <div class="rating">
                ⭐ <?php echo $avg_rating; ?> / 5
                <a href="review.php?product_id=<?php echo $product_id; ?>" class="review-link">✍️ Viết đánh giá</a>
            </div>

            <form action="cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                <button type="submit">🛒 Thêm vào giỏ</button>
            </form>
        </div>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
