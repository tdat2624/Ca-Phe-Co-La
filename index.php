<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cà Phê Cỏ Lạ </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background:rgb(239, 182, 125);
            color: #333;
        }

        /* ===== Navbar ===== */
        .navbar {
            background: #4A2C20;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 30px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .menu-title {
            font-size: 22px;
            font-weight: bold;
            display: flex;
            align-items: center;
        }
        .menu-title i { margin-right: 10px; color: #FFD700; }
        .menu-links a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: 500;
            transition: 0.3s;
        }
        .menu-links a:hover { color: #FFD700; }

        /* ===== Dropdown User Menu ===== */
        .dropdown {
            position: relative;
        }
        .menu-icon {
            font-size: 24px;
            cursor: pointer;
            color: white;
            background: none;
            border: none;
        }
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 45px;
            background: #5C3D2E;
            border-radius: 8px;
            min-width: 160px;
            overflow: hidden;
            box-shadow: 0 5px 10px rgba(0,0,0,0.2);
        }
        .dropdown-menu a {
            display: block;
            padding: 12px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }
        .dropdown-menu a:hover { background: #8B5A2B; }
        .show { display: block; }

        /* ===== Heading ===== */
        h1.page-title {
            text-align: center;
            font-size: 28px;
            padding: 25px;
            background:rgb(200, 131, 21);
            color: #4A2C20;
            margin-top: 10px;
            border-bottom: 2px solid #e0c097;
        }

        /* ===== Menu Tabs ===== */
        .menu {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 25px 0;
        }
        .menu a {
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            background: #8B5A2B;
            color: white;
            font-weight: 600;
            transition: 0.3s;
        }
        .menu a:hover { background: #5C3D2E; }

        /* ===== Products Grid ===== */
        .product-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 25px;
            padding: 30px;
            max-width: 1200px;
            margin: auto;
        }
        .product {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
            padding: 15px;
            text-align: center;
            transition: transform 0.3s;
        }
        .product:hover { transform: translateY(-5px); }
        .product img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 10px;
        }
        .product h3 {
            font-size: 18px;
            margin: 12px 0 5px;
            color: #4A2C20;
        }
        .product p {
            font-size: 16px;
            font-weight: bold;
            color: #8B5A2B;
        }
        .rating {
            margin: 8px 0;
            font-size: 14px;
            color: #FFD700;
            display: flex;
            justify-content: center;
            gap: 5px;
            align-items: center;
        }
        .review-link {
            font-size: 13px;
            color: #FF9800;
            margin-left: 5px;
        }
        .product a, .product button {
            display: block;
            margin-top: 8px;
            padding: 10px;
            border-radius: 8px;
            background: #8B5A2B;
            color: white;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }
        .product a:hover, .product button:hover {
            background: #5C3D2E;
        }
        .cart-btn { width: 100%; border: none; cursor: pointer; }
    </style>
</head>

<body>

<!-- Navbar -->
<div class="navbar">
    <div class="menu-title">
        <i class="fas fa-coffee"></i> Cà Phê Cỏ Lạ 
    </div>
    <div class="menu-links">
        <a href="gioi_thieu.php">Giới thiệu</a>
        <a href="tin_tuc.php">Tin tức</a>
        <a href="phieu_giam_gia.php">Khuyến mãi</a>
    </div>
    <div class="dropdown">
        <button class="menu-icon" onclick="toggleMenu()">☰</button>
        <div class="dropdown-menu" id="menuDropdown">
            <a href="index.php">☕ Khách</a>
            <a href="login.php">👤 Người dùng</a>
            <a href="admin_login.php">👤 admin </a>
            <a href="logout.php">🚪 Đăng xuất</a>

        </div>
    </div>
</div>

<!-- Heading -->
<h1 class="page-title">☕Cà Phê Cỏ Lạ ☕</h1>

<!-- Menu Tabs -->
<div class="menu">
    <a href="menu_do_uong.php">☕ Cà phê</a>
    <a href="menu_banh.php">🍰 Bánh ngọt</a>
    <a href="cart.php">🛒 Giỏ hàng</a>
    <a href="timkiem.php">🔎 Tìm kiếm theo giá</a>
</div>

<!-- Products -->
<div class="product-container">
    <?php
    $sql = "SELECT * FROM products ORDER BY category";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        $product_id = $row['id'];
        $review_sql = "SELECT AVG(rating) as avg_rating FROM reviews WHERE product_id = $product_id";
        $review_result = $conn->query($review_sql);
        $avg_rating = round($review_result->fetch_assoc()['avg_rating'] ?? 0, 1);
    ?>
        <div class="product">
            <img src="/<?= htmlspecialchars($row['image']) ?>" alt="Sản phẩm" loading="lazy">
            <h3><?= htmlspecialchars($row['name']); ?></h3>
            <p><?= number_format($row['price'], 0, ',', '.'); ?> VND</p>
            <div class="rating">
                ⭐ <?= $avg_rating; ?>/5
                <a href="review.php?product_id=<?= $product_id; ?>" class="review-link">Viết đánh giá</a>
            </div>
            <form action="cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?= $product_id; ?>">
                <button type="submit" class="cart-btn">🛒 Thêm vào giỏ hàng</button>
            </form>
            <a href="product_detail.php?id=<?= $product_id; ?>">🔍 Xem chi tiết</a>
        </div>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>

<script>
function toggleMenu() {
    document.getElementById("menuDropdown").classList.toggle("show");
}
window.onclick = function(e) {
    if (!e.target.matches('.menu-icon')) {
        let dropdown = document.getElementById("menuDropdown");
        if (dropdown.classList.contains('show')) dropdown.classList.remove('show');
    }
}
</script>

</body>
</html>
