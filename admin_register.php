<?php
session_start();
include 'config.php'; // Kết nối database

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employee_code = trim($_POST['employee_code']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Kiểm tra trống
    if (empty($employee_code) || empty($username) || empty($password) || empty($confirm_password)) {
        $error = "❌ Vui lòng điền đầy đủ thông tin!";
    } elseif ($password !== $confirm_password) {
        $error = "❌ Mật khẩu xác nhận không khớp!";
    } else {
        // Kiểm tra mã nhân viên có hợp lệ không
        $stmt = $conn->prepare("SELECT id FROM employees WHERE employee_code = ?");
        $stmt->bind_param("s", $employee_code);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $error = "❌ Mã nhân viên không hợp lệ!";
        } else {
            // Kiểm tra username đã tồn tại chưa
            $stmt = $conn->prepare("SELECT id FROM admins WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $error = "❌ Tên đăng nhập đã tồn tại!";
            } else {
                // Chèn admin mới vào database
                $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
                $stmt->bind_param("ss", $username, $password);
                if ($stmt->execute()) {
                    $success = "✅ Đăng ký thành công!";
                } else {
                    $error = "❌ Lỗi khi đăng ký!";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>📝 Đăng Ký Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f2f2f2; text-align: center; padding-top: 100px; }
        form { background: #fff; padding: 20px; display: inline-block; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 20px; background-color: #5C3D2E; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #8B5A2B; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>

<h2>📝 Đăng Ký Admin</h2>

<form method="POST">
    <input type="text" name="employee_code" placeholder="Mã nhân viên" required><br>
    <input type="text" name="username" placeholder="Tên đăng nhập" required><br>
    <input type="password" name="password" placeholder="Mật khẩu" required><br>
    <input type="password" name="confirm_password" placeholder="Xác nhận mật khẩu" required><br>
    <button type="submit">Đăng Ký</button>
    <p class="error"><?= htmlspecialchars($error) ?></p>
    <p class="success"><?= htmlspecialchars($success) ?></p>
    <a href="admin_login.php" class="btn">Đăng nhập</a>
</form>
</body>
</html>
