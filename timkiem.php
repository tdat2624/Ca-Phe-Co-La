<?php
include 'config.php';

$min_price = isset($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 10000000; // Giới hạn tối đa

$stmt = $conn->prepare("SELECT * FROM products WHERE price BETWEEN ? AND ?");
$stmt->bind_param("ii", $min_price, $max_price);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔎 Tìm Kiếm Sản Phẩm</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: #f4f4f4;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            max-width: 1000px;
            margin: auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #5C3D2E;
        }
        form {
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        input[type="number"] {
            padding: 8px;
            width: 120px;
            border: 1px solid #ccc;
            border-radius: 5px;
            text-align: center;
        }
        .btn {
            padding: 8px 15px;
            background: #5C3D2E;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn:hover {
            background: #8B5A2B;
        }
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        .product {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            padding: 15px;
            text-align: center;
        }
        .product img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
        }
        .product h3 {
            font-size: 16px;
            margin: 10px 0;
        }
        .price {
            font-size: 14px;
            color: #8B5A2B;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🔎 Tìm Kiếm Sản Phẩm Theo Giá</h2>
    <form method="GET">
        <input type="number" name="min_price" value="<?= $min_price ?>" min="0" placeholder="Từ giá">
        <input type="number" name="max_price" value="<?= $max_price ?>" min="0" placeholder="Đến giá">
        <button type="submit" class="btn">Tìm kiếm</button>
    </form>

    <h3>Kết Quả:</h3>
    <div class="products">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="product">
                <img src="<?= htmlspecialchars($row['image']) ?>" alt="Sản phẩm">
                <h3><?= htmlspecialchars($row['name']) ?></h3>
                <p class="price"><?= number_format($row['price'], 0, ',', '.') ?>đ</p>
                <a href="product_detail.php?id=<?= $row['id'] ?>" class="btn">Xem chi tiết</a>
            </div>
        <?php endwhile; ?>
    </div>
    <a href="index.php">Trang chủ</a>
</div>

</body>
</html>
