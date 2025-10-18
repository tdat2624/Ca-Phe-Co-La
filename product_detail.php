<?php
include 'config.php';

if (!isset($_GET['id'])) {
    echo "Sản phẩm không tồn tại!";
    exit();
}

$product_id = $_GET['id'];

// Lấy thông tin sản phẩm từ database
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

// Nếu không tìm thấy sản phẩm
if (!$product) {
    echo "Sản phẩm không tồn tại!";
    exit();
}

// Lấy danh sách bình luận
$stmt = $conn->prepare("SELECT * FROM comments WHERE product_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$comments = $stmt->get_result();

// Xử lý thêm bình luận
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['comment'])) {
    $username = htmlspecialchars($_POST['username']);
    $comment = htmlspecialchars($_POST['comment']);

    $stmt = $conn->prepare("INSERT INTO comments (product_id, username, comment) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $product_id, $username, $comment);
    $stmt->execute();

    // Reload lại trang để hiển thị bình luận mới
    header("Location: product_detail.php?id=" . $product_id);
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($product['name']) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .container {
            max-width: 800px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .product {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .product-img {
            width: 40%;
            border-radius: 8px;
        }

        .product-info {
            width: 60%;
        }

        h2 {
            color: #333;
        }

        .description {
            font-size: 14px;
            color: #555;
            margin-bottom: 10px;
        }

        .price {
            font-size: 18px;
            font-weight: bold;
            color: #d9534f;
        }

        button {
            padding: 10px 15px;
            background: brown;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: darkred;
        }

        .promo-box, .comment-box {
            margin-top: 20px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .comment {
            background: #f9f9f9;
            padding: 10px;
            border-radius: 4px;
            margin-top: 10px;
            border-left: 4px solid brown;
        }

        footer {
            text-align: center;
            padding: 15px;
            background: #333;
            color: white;
            width: 100%;
            border-radius: 8px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="product">
        <img class="product-img" src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        <div class="product-info">
            <h2><?= htmlspecialchars($product['name']) ?></h2>
            <p class="description"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            <p><strong>Giá:</strong> <span class="price" id="original-price" data-price="<?= $product['price'] ?>"> <?= number_format($product['price'], 0, ',', '.') ?> VND</span></p>
            <form action="cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                <input type="hidden" id="final-price" name="discounted_price" value="<?= $product['price'] ?>">
                <button type="submit" class="cart-btn">🛒 Thêm vào giỏ hàng</button>
            </form>
        </div>
    </div>

    <div class="promo-box">
        <h3>Nhập mã khuyến mãi</h3>
        <input type="text" id="promo-code" placeholder="Nhập mã..."><br>
        <button onclick="applyDiscount()">Áp dụng</button>
        <p><strong>Giá sau giảm:</strong> <span id="discounted-price">0 VND</span></p>
    </div>

    <h3>Bình luận</h3>
    <form method="POST" class="comment-box">
        <input type="text" name="username" placeholder="Tên của bạn" required>
        <textarea name="comment" placeholder="Nhập bình luận của bạn..." required></textarea>
        <button type="submit">Gửi bình luận</button>
    </form>

    <?php while ($row = $comments->fetch_assoc()) : ?>
        <div class="comment">
            <strong><?= htmlspecialchars($row['username']) ?>:</strong>
            <p><?= nl2br(htmlspecialchars($row['comment'])) ?></p>
            <small><?= $row['created_at'] ?></small>
        </div>
    <?php endwhile; ?>
</div>

<script>
function applyDiscount() {
    const originalPrice = parseFloat(document.getElementById("original-price").dataset.price);
    const promoCode = document.getElementById("promo-code").value;
    let discount = 0;
    
    if (promoCode === "SALE10") discount = 0.1;
    if (promoCode === "SALE20") discount = 0.2;
    
    const discountedPrice = originalPrice - (originalPrice * discount);
    document.getElementById("discounted-price").textContent = discountedPrice.toLocaleString() + " VND";
    document.getElementById("final-price").value = discountedPrice;
}
</script>

<?php include 'footer.php'; ?>
</body>
</html>