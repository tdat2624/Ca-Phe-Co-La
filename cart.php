<?php
session_start();


include 'config.php';

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Thêm sản phẩm vào giỏ hàng
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = isset($_POST['quantity']) ? max(1, intval($_POST['quantity'])) : 1;

    // Kiểm tra điểm đánh giá trung bình
    $stmt = $conn->prepare("SELECT AVG(rating) AS avg_rating FROM reviews WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $average_rating = $row['avg_rating'];

    if ($average_rating !== null && $average_rating < 3) {
        if (!isset($_POST['confirm_low_rating'])) {
            echo "<form id='confirmForm' method='POST' style='display:none;'>
                    <input type='hidden' name='product_id' value='$product_id'>
                    <input type='hidden' name='quantity' value='$quantity'>
                    <input type='hidden' name='confirm_low_rating' value='1'>
                  </form>
                  <script>
                    if (confirm('⚠️ Sản phẩm này có đánh giá thấp ($average_rating sao), bạn có chắc muốn mua?')) {
                        document.getElementById('confirmForm').submit();
                    } else {
                        window.history.back();
                    }
                  </script>";
            exit();
        }
    }

    // Nếu điểm đánh giá tốt, thêm vào giỏ hàng
    $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + $quantity;

    echo "<script>alert('✅ Sản phẩm đã được thêm vào giỏ hàng!'); window.location='cart.php';</script>";
    exit();
}

// Tăng hoặc giảm số lượng sản phẩm
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_id'], $_POST['action'])) {
    $update_id = intval($_POST['update_id']);
    $action = $_POST['action'];

    if (isset($_SESSION['cart'][$update_id])) {
        if ($action == "increase") {
            $_SESSION['cart'][$update_id]++;
        } elseif ($action == "decrease" && $_SESSION['cart'][$update_id] > 1) {
            $_SESSION['cart'][$update_id]--;
        } elseif ($action == "decrease" && $_SESSION['cart'][$update_id] == 1) {
            unset($_SESSION['cart'][$update_id]);
        }

        header("Location: cart.php");
        exit();
    }
}

// Xóa sản phẩm khỏi giỏ hàng
if (isset($_GET['remove'])) {
    $product_id = intval($_GET['remove']);
    unset($_SESSION['cart'][$product_id]);
    header("Location: cart.php");
    exit();
}

// Tính tổng giá trị giỏ hàng
$total = 0;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🛒 Giỏ Hàng</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f8f8;
            text-align: center;
            padding: 20px;
        }
        h2 {
            color: #5C3D2E;
        }
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #8B5A2B;
            color: white;
        }
        tr:hover {
            background: #f2f2f2;
        }
        .product-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
        }
        .actions a {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }
        .total {
            font-size: 18px;
            font-weight: bold;
            color: #8B5A2B;
        }
        .btn {
            display: inline-block;
            margin: 10px;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            background: #5C3D2E;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn:hover {
            background: #8B5A2B;
        }
    </style>
</head>
<body>

<h2>🛒 Giỏ Hàng Của Bạn</h2>

<table>
    <tr>
        <th>Hình ảnh</th>
        <th>Sản phẩm</th>
        <th>Số lượng</th>
        <th>Giá</th>
        <th>Tổng</th>
        <th>Hành động</th>
    </tr>

    <?php
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $product_id => $quantity):
            $stmt = $conn->prepare("SELECT name, price, image FROM products WHERE id = ?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();

            if ($product) {
                $subtotal = $product['price'] * $quantity;
                $total += $subtotal;
    ?>
    <tr>
        <td><img src="<?= htmlspecialchars($product['image']) ?>" alt="Sản phẩm" class="product-img"></td>
        <td><?= htmlspecialchars($product['name']) ?></td>
        <td>
            <form method="POST" action="cart.php" style="display:flex; align-items:center;">
                <input type="hidden" name="update_id" value="<?= $product_id ?>">
                <button type="submit" name="action" value="decrease" style="padding:5px;">➖</button>
                <span style="margin:0 10px;"><?= $quantity ?></span>
                <button type="submit" name="action" value="increase" style="padding:5px;">➕</button>
            </form>
        </td>
        <td><?= number_format($product['price'], 0, ',', '.') ?>đ</td>
        <td><?= number_format($subtotal, 0, ',', '.') ?>đ</td>
        <td class="actions">
            <a href="cart.php?remove=<?= $product_id ?>">❌ Xóa</a>
        </td>
    </tr>
    <?php
            }
        endforeach;
    } else {
        echo "<tr><td colspan='6'>🛍 Giỏ hàng của bạn đang trống!</td></tr>";
    }
    ?>
</table>

<p class="total">🛒 Tổng cộng: <?= number_format($total, 0, ',', '.') ?>đ</p>

<a href="cod_onl.php" class="btn">🛍 Thanh Toán</a>
<a href="index.php" class="btn">Tiếp Tục Mua Hàng</a>

</body>
</html> 