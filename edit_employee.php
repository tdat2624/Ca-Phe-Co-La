<?php
include 'config.php'; // Kết nối đến database

// Kiểm tra nếu có tham số ID được truyền vào
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Lấy thông tin nhân viên theo ID
    $stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $employee = $result->fetch_assoc();

    // Kiểm tra nếu nhân viên không tồn tại
    if (!$employee) {
        die("Nhân viên không tồn tại!");
    }
}

// Xử lý khi người dùng gửi form sửa nhân viên
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employee_code = $_POST['employee_code'];

    $stmt = $conn->prepare("UPDATE employees SET employee_code = ? WHERE id = ?");
    $stmt->bind_param("si", $employee_code, $id);

    if ($stmt->execute()) {
        echo "Cập nhật thành công!";
        header("Location: employees.php"); // Chuyển về trang danh sách nhân viên
        exit();
    } else {
        echo "Lỗi: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Nhân Viên</title>
</head>
<body>
    <h2>Sửa Nhân Viên</h2>
    <form method="POST">
        <label>Mã Nhân Viên:</label>
        <input type="text" name="employee_code" value="<?php echo htmlspecialchars($employee['employee_code']); ?>" required>
        <br><br>
        <button type="submit">Cập Nhật</button>
    </form>
    <a href="employees.php">Quay lại danh sách</a>
</body>
</html>
