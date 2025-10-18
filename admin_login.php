<?php
session_start();
include 'config.php'; // Kết nối database

// Kiểm tra nếu admin đã đăng nhập
if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        // So sánh mật khẩu trực tiếp (không mã hóa)
        if ($password === $admin['password']) {
            // Lưu ID của admin vào session
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "❌ Mật khẩu không đúng!";
        }
    } else {
        $error = "❌ Tài khoản không tồn tại!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>🔑 Đăng Nhập Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f2f2f2; text-align: center; padding-top: 100px; }
        form { background: #fff; padding: 20px; display: inline-block; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 20px; background-color: #5C3D2E; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #8B5A2B; }
        .error { color: red; }
    </style>
</head>
<body>

<h2>🔑 Đăng Nhập Admin</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Tên đăng nhập" required><br>
    <input type="password" name="password" placeholder="Mật khẩu" required><br>
    <button type="submit">Đăng Nhập</button>
    <p class="error"><?= htmlspecialchars($error) ?></p>
    <a href="admin_register.php" class="btn">Đăng ký</a>
    <a href="index_admin.php" class="btn">Về trang chủ</a>
</form>

</body>
</html>
