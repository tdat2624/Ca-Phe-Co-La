<?php
session_start();
include 'config.php';

// Kiểm tra nếu admin đã đăng nhập
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Xử lý thêm sản phẩm
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $image = "";

    // Xử lý tải lên ảnh
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        $image = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $image);
    }

    if (!empty($name) && $price > 0 && !empty($image) && !empty($category)) {
        $stmt = $conn->prepare("INSERT INTO products (name, price, image, category, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsss", $name, $price, $image, $category, $description);

        if ($stmt->execute()) {
            echo "<script>alert('✅ Thêm sản phẩm thành công!'); window.location='admin_dashboard.php';</script>";
        } else {
            echo "<script>alert('⚠️ Lỗi khi thêm sản phẩm: " . $stmt->error . "');</script>";
        }
    } else {
        echo "<script>alert('⚠️ Vui lòng nhập đầy đủ thông tin và giá hợp lệ.');</script>";
    }
}

// Xử lý xóa sản phẩm
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('❌ Đã xóa sản phẩm!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('⚠️ Lỗi khi xóa sản phẩm: " . $stmt->error . "');</script>";
    }
}

// Lấy danh sách sản phẩm
$result = $conn->query("SELECT * FROM products");
if (!$result) {
    die("❌ Lỗi truy vấn: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📋 Quản Lý Sản Phẩm</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background-color: #f8f8f8; text-align: center; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #5C3D2E; margin-bottom: 20px; }
        
        /* Form nhập sản phẩm */
        .product-form { display: flex; flex-direction: column; gap: 10px; padding: 15px; text-align: left; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px; border: none; border-radius: 4px; cursor: pointer; background-color: #5C3D2E; color: white; font-size: 16px; transition: 0.3s; }
        button:hover { background-color: #8B5A2B; }

        /* Hiển thị sản phẩm */
        .product-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin-top: 20px; }
        .product-card { background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); text-align: center; transition: 0.3s; }
        .product-card:hover { box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); }
        .product-card img { width: 100%; height: 150px; object-fit: cover; border-radius: 5px; }
        .product-card h3 { font-size: 18px; color: #5C3D2E; margin: 10px 0; }
        .product-card .category { font-size: 14px; color: #777; margin-bottom: 5px; }
        .product-card .description { font-size: 14px; color: #555; height: 40px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

        /* Nút hành động */
        .actions { margin-top: 10px; }
        .btn { display: inline-block; padding: 8px 12px; text-decoration: none; border-radius: 4px; color: white; font-size: 14px; }
        .add { background-color: #28a745; }
        .edit { background-color: #ffc107; }
        .delete { background-color: #dc3545; }
        .btn:hover { opacity: 0.8; }

        /* Footer */
        .footer-links { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📋 Quản Lý Sản Phẩm</h2>

        <!-- Form Thêm Sản Phẩm -->
        <form method="POST" enctype="multipart/form-data" class="product-form">
            <label>Tên sản phẩm:</label>
            <input type="text" name="name" required>

            <label>Giá:</label>
            <input type="number" name="price" required min="0">

            <label>Hình ảnh:</label>
            <input type="file" name="image" required accept="image/*">

            <label>Danh mục:</label>
            <select name="category" required>
                <option value="">-- Chọn Danh Mục --</option>
                <option value="coffee">☕ Cà phê</option>
                <option value="cake">🍰 Bánh ngọt</option>
            </select>

            <label>Mô tả:</label>
            <textarea name="description" rows="3"></textarea>

            <button type="submit" name="add_product" class="btn add">➕ Thêm Sản Phẩm</button>
        </form>

        <!-- Danh sách sản phẩm -->
        <div class="product-list">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="/<?= htmlspecialchars($row['image']) ?>" alt="Sản phẩm" loading="lazy">
                    <h3><?= htmlspecialchars($row['name']) ?></h3>
                    <p><?= number_format($row['price'], 0, ',', '.') ?>đ</p>
                    <p class="category"><?= ucfirst($row['category']) ?></p>
                    <p class="description"><?= nl2br(htmlspecialchars($row['description'])) ?></p>
                    <div class="actions">
                    <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn edit">✏️ Sửa</a>
                        <a href="admin_dashboard.php?delete=<?= $row['id'] ?>" class="btn delete" onclick="return confirm('Bạn có chắc muốn xóa?')">❌ Xóa</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="footer-links">
            <a href="admin_logout.php" class="btn">🚪 Đăng Xuất</a>
            <a href="stats.php" class="btn">📊 Thống kê</a>
            <a href="orders.php" class="btn">Lịch sử mua hàng</a>
            <a href="users.php" class="btn">Quản lí khách hàng</a>
            <a href="add_table.php" class="btn">Thêm bàn </a>
            <a href="manage_assignments.php" class="btn">Quản lí nhân viên</a>    
        </div>
    </div>
</body>
</html>