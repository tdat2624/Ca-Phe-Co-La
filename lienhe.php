<?php
session_start();
include 'config.php'; // Kết nối database

$message = "";

// Xử lý khi form được gửi đi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $msg = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($msg)) {
        // Lưu vào database
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $msg);

        if ($stmt->execute()) {
            $message = "<div class='success'>✅ Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm nhất.</div>";
        } else {
            $message = "<div class='error'>❌ Có lỗi xảy ra, vui lòng thử lại.</div>";
        }
    } else {
        $message = "<div class='error'>❗ Vui lòng điền đầy đủ thông tin.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>📩 Liên Hệ - Cà phê & Bánh Ngọt</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background: #F5EBDC;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
        }
        h2 {
            color: #5C3D2E;
            margin-bottom: 10px;
        }
        p {
            color: #777;
            margin-bottom: 20px;
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
            transition: 0.3s;
            font-size: 14px;
        }
        input:focus, textarea:focus {
            border-color: #5C3D2E;
            outline: none;
            box-shadow: 0px 0px 5px rgba(92, 61, 46, 0.3);
        }
        textarea {
            resize: none;
            height: 100px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #5C3D2E;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #8B5A2B;
        }
        .message {
            margin-top: 15px;
            padding: 10px;
            border-radius: 6px;
            font-weight: bold;
        }
        .success {
            background: #D4EDDA;
            color: #155724;
            border: 1px solid #C3E6CB;
        }
        .error {
            background: #F8D7DA;
            color: #721C24;
            border: 1px solid #F5C6CB;
        }
        .links {
            margin-top: 15px;
        }
        .links a {
            text-decoration: none;
            color: #5C3D2E;
            font-weight: bold;
            margin: 0 10px;
            transition: 0.3s;
        }
        .links a:hover {
            color: #8B5A2B;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📩 Liên Hệ Với Chúng Tôi</h2>
    <p>Gửi tin nhắn cho chúng tôi nếu bạn có bất kỳ câu hỏi nào!</p>

    <?php if ($message) { echo "<div class='message'>$message</div>"; } ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Họ và tên" required>
        <input type="email" name="email" placeholder="Email của bạn" required>
        <textarea name="message" placeholder="Nhập tin nhắn của bạn" required></textarea>
        <button type="submit">📤 Gửi Tin Nhắn</button>
    </form>

    <div class="links">
        <a href="index.php">🏠 Về Trang Chủ</a>
    </div>
</div>

</body>
</html>
