<?php
include 'config.php';

// Truy vấn danh sách bánh từ database
$sql = "SELECT * FROM products WHERE category = 'cake' ORDER BY name";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Bánh Ngọt</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #EDE0D4;
            text-align: center;
            color: #5C3D2E;
        }

        h1 {
            background-color: #8B5A2B;
            color: white;
            padding: 20px;
            margin: 0;
            font-size: 24px;
        }

        .menu {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 20px 0;
        }

        .menu a {
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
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
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: auto;
        }

        .product {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 15px;
            transition: transform 0.3s;
            text-align: center;
        }

        .product:hover {
            transform: scale(1.05);
        }

        .product img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
        }

        .product h3 {
            font-size: 18px;
            color: #333;
            margin: 10px 0;
        }

        .product p {
            font-size: 16px;
            color: #5C3D2E;
            font-weight: bold;
        }

        .product button {
            width: 100%;
            padding: 10px;
            border: none;
            background: #8B5A2B;
            color: white;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .product button:hover {
            background: #5C3D2E;
        }
    </style>
</head>
<body>

<h1>🍰 Menu Bánh Ngọt 🍰</h1>

<div class="menu">
<a href="index.php">🏠 Trang chủ</a>
    <a href="menu_do_uong.php">☕ Đồ uống</a>
    <a href="cart.php">🛒 Giỏ hàng</a>
    <a href="logout.php">🚪 Đăng xuất</a>
</div>

<div class="product-container">
    <?php 
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) { ?>
            <div class="product">
            <img src="/<?= htmlspecialchars($row['image']) ?>" alt="Sản phẩm" loading="lazy">

                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p><?php echo number_format($row['price'], 0, ',', '.'); ?> VND</p>
                <form action="cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                    <button type="submit">🛒 Thêm vào giỏ</button>
                </form>
            </div>
        <?php } 
    } else {
        echo "<p style='color: red;'>Không có loại bánh nào trong menu!</p>";
    }
    ?>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
