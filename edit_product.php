<?php
session_start();
include 'config.php';

// Kiểm tra nếu admin đã đăng nhập
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Kiểm tra nếu có ID sản phẩm
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("⚠️ Sản phẩm không hợp lệ!");
}

$id = intval($_GET['id']);

// Truy vấn dữ liệu sản phẩm
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("⚠️ Không tìm thấy sản phẩm!");
}

$product = $result->fetch_assoc();

// Xử lý cập nhật sản phẩm
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_product'])) {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $image = $product['image']; // Giữ nguyên ảnh cũ nếu không cập nhật ảnh mới

    // Xử lý tải lên ảnh mới nếu có
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        $new_image = $target_dir . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $new_image)) {
            $image = $new_image;
        }
    }

    // Cập nhật vào CSDL
    if (!empty($name) && $price > 0 && !empty($category)) {
        $stmt = $conn->prepare("UPDATE products SET name=?, price=?, image=?, category=?, description=? WHERE id=?");
        $stmt->bind_param("sdsssi", $name, $price, $image, $category, $description, $id);

        if ($stmt->execute()) {
            echo "<script>alert('✅ Cập nhật sản phẩm thành công!'); window.location='admin_dashboard.php';</script>";
        } else {
            echo "<script>alert('⚠️ Lỗi khi cập nhật: " . $stmt->error . "');</script>";
        }
    } else {
        echo "<script>alert('⚠️ Vui lòng nhập đầy đủ thông tin và giá hợp lệ.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>✏️ Sửa Sản Phẩm</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background-color: #f8f8f8; text-align: center; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #5C3D2E; margin-bottom: 20px; }
        form { display: flex; flex-direction: column; gap: 10px; text-align: left; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px; border: none; border-radius: 4px; cursor: pointer; background-color: #5C3D2E; color: white; font-size: 16px; transition: 0.3s; }
        button:hover { background-color: #8B5A2B; }
        .img-preview { width: 100px; height: 100px; object-fit: cover; border-radius: 5px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>✏️ Sửa Sản Phẩm</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Tên sản phẩm:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

            <label>Giá:</label>
            <input type="number" name="price" value="<?= htmlspecialchars($product['price']) ?>" required min="0">

            <label>Hình ảnh hiện tại:</label><br>
            <img src="../<?= htmlspecialchars($product['image']) ?>" class="img-preview" alt="Sản phẩm"><br>

            <label>Chọn ảnh mới (nếu có):</label>
            <input type="file" name="image" accept="image/*">

            <label>Danh mục:</label>
            <select name="category" required>
                <option value="coffee" <?= $product['category'] == 'coffee' ? 'selected' : '' ?>>☕ Cà phê</option>
                <option value="cake" <?= $product['category'] == 'cake' ? 'selected' : '' ?>>🍰 Bánh ngọt</option>
            </select>

            <label>Mô tả:</label>
            <textarea name="description" rows="3"><?= htmlspecialchars($product['description']) ?></textarea>

            <button type="submit" name="update_product">💾 Lưu Thay Đổi</button>
        </form>
        <br>
        <a href="admin_dashboard.php">⬅️ Quay lại danh sách</a>
    </div>
</body>
</html>
