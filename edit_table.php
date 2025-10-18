<?php
// edit_table.php
include 'config.php';

// Lấy ID bàn từ URL
if (!isset($_GET['id'])) {
    die("Không tìm thấy ID bàn!");
}
$id = intval($_GET['id']);

// Lấy dữ liệu bàn cần sửa
$sql = "SELECT * FROM DiningTable WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Không tìm thấy bàn!");
}
$table = $result->fetch_assoc();

// Cập nhật khi submit form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $table_name = $_POST['table_name'];
    $status = $_POST['status'];

    $update_sql = "UPDATE DiningTable SET table_name='$table_name', status='$status' WHERE id=$id";
    if ($conn->query($update_sql) === TRUE) {
        header("Location: list_table.php"); // Quay lại danh sách bàn
        exit;
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa bàn</title>
</head>
<body>
    <h2>Sửa thông tin bàn</h2>
    <form method="post">
        <label>Tên bàn:</label>
        <input type="text" name="table_name" value="<?php echo $table['table_name']; ?>" required>
        <br><br>

        <label>Trạng thái:</label>
        <select name="status">
            <option value="available" <?php if($table['status']=='available') echo 'selected'; ?>>Trống</option>
            <option value="reserved" <?php if($table['status']=='reserved') echo 'selected'; ?>>Đã đặt</option>
            <option value="occupied" <?php if($table['status']=='occupied') echo 'selected'; ?>>Đang dùng</option>
        </select>
        <br><br>

        <button type="submit">💾 Cập nhật</button>
        <a href="list_table.php">⬅ Quay lại</a>
    </form>
</body>
</html>
