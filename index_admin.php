<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang quản quán cà phê</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #3E2723;
            color: #fff;
        }
        .navbar {
            background-color: #4A2C20;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
        }
        .navbar .menu-title {
            font-size: 22px;
            font-weight: bold;
            display: flex;
            align-items: center;
        }
        .menu-title i {
            margin-right: 10px;
        }
        .menu-links a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            margin: 0 10px;
            transition: 0.3s;
        }
        .menu-links a:hover {
            color: #FFD700;
        }
        h1 {
            text-align: center;
            background-color: #5C3D2E;
            padding: 20px;
            font-size: 28px;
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
        .product a, .product button {
            display: block;
            margin-top: 10px;
            padding: 12px;
            background: #8B5A2B;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
            text-align: center;
        }
        .product a:hover, .product button:hover {
            background: #5C3D2E;
        }
        .cart-btn {
            width: 100%;
            border: none;
            cursor: pointer;
        }
        /* CSS cho biểu tượng menu */
.menu-icon {
    font-size: 28px;
    cursor: pointer;
    color: white;
    background: none;
    border: none;
    padding: 10px;
}

/* CSS cho menu dropdown */
.dropdown-menu {
    display: none;
    position: absolute;
    left : 20px;
    top: 60px;
    background-color: #4A2C20;
    min-width: 160px;
    box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.3);
    border-radius: 8px;
    z-index: 10;
}

.dropdown-menu a {
    color: white;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    transition: 0.3s;
}

.dropdown-menu a:hover {
    background-color: #8B5A2B;
}

/* Hiện menu khi được kích hoạt */
.show {
    display: block;
}

    </style>
</head>

<body>

<div class="navbar">
    <div class="menu-title">
        <i class="fas fa-coffee"></i> Cà Phê Cỏ Lạ 
</div>

<h1>☕ Admin ☕</h1>
 <h1><div class="dropdown"></h1>
    <button class="menu-icon" onclick="toggleMenu()">☰</button>
    <div class="dropdown-menu" id="menuDropdown">
        <a href="admin_login.php">🔧 Admin</a>
        <a href="admin_logout.php">🚪 Đăng xuất</a>
    </div>
</div>

<div class="menu">
    <a href="menu_do_uong.php">☕ Cà phê</a>
    <a href="menu_banh.php">🍰 Bánh ngọt</a>
</div>

<div class="product-container">
    <?php
    $sql = "SELECT * FROM products ORDER BY category";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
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

            <div class="rating">
                ⭐ <?php echo $avg_rating; ?> / 5
                <a href="review.php?product_id=<?php echo $product_id; ?>" class="review-link">✍️ Viết đánh giá</a>
            </div>

            <form action="cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                <button type="submit" class="cart-btn">🛒 Thêm vào giỏ hàng</button>
            </form>
            <a href="product_detail.php?id=<?php echo $product_id; ?>">🔍 Xem chi tiết</a>
        </div>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>

<script>
function toggleMenu() {
    var menu = document.getElementById("menuDropdown");
    menu.classList.toggle("show");
}

// Ẩn menu khi nhấn ra ngoài
window.onclick = function(event) {
    if (!event.target.matches('.menu-icon')) {
        var dropdowns = document.getElementsByClassName("dropdown-menu");
        for (var i = 0; i < dropdowns.length; i++) {
            var openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('show')) {
                openDropdown.classList.remove('show');
            }
        }
    }
}
</script>

</body>
</html>
