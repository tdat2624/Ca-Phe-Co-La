<?php
// add_table.php
include 'config.php'; // file kết nối CSDL

$message = "";
$message_type = ""; // Dùng để xác định class CSS cho thông báo (success, error)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $table_name = trim($_POST['table_name']);

    if (!empty($table_name)) {
        // Chuẩn bị câu lệnh SQL để tránh SQL Injection
        $sql = "INSERT INTO DiningTable (table_name, status) VALUES (?, 'available')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $table_name);

        if ($stmt->execute()) {
            $message = "✅ Thêm bàn mới thành công!";
            $message_type = "success";
        } else {
            $message = "❌ Lỗi khi thêm bàn: " . $conn->error;
            $message_type = "error";
        }
        $stmt->close();
    } else {
        $message = "⚠️ Vui lòng nhập tên bàn.";
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Bàn Mới</title>
    <style>
        /* CSS Reset and Basic Styling */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #3E2723; /* Nền màu nâu sẫm, tone màu cà phê */
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* Container for the form */
        .container {
            background-color: #5D4037; /* Nền form màu nâu nhạt hơn */
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 450px;
            text-align: center;
        }

        h2 {
            font-size: 26px;
            margin-bottom: 20px;
            color: #FFECB3; /* Màu vàng kem cho tiêu đề */
        }

        /* Form styling */
        form {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 16px;
            text-align: left;
            margin-bottom: 8px;
            color: #D7CCC8;
        }

        input[type="text"] {
            padding: 12px;
            font-size: 16px;
            border: 2px solid #8D6E63;
            background-color: #4E342E;
            color: #fff;
            border-radius: 8px;
            margin-bottom: 20px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #FFAB91; /* Màu cam nhạt khi focus */
            box-shadow: 0 0 10px rgba(255, 171, 145, 0.3);
        }

        button {
            padding: 12px;
            font-size: 18px;
            font-weight: bold;
            color: #fff;
            background-color: #A1887F; /* Nút màu nâu be */
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #8D6E63; /* Màu đậm hơn khi hover */
        }

        /* Message styling */
        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 500;
        }

        .success {
            background-color: #4CAF50; /* Màu xanh lá cho thành công */
            color: white;
        }

        .error {
            background-color: #F44336; /* Màu đỏ cho lỗi */
            color: white;
        }

        /* Link styling */
        .link-container {
            margin-top: 25px;
        }

        .link-container a {
            color: #FFCC80; /* Màu vàng nhạt cho link */
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }

        .link-container a:hover {
            color: #FFA726; /* Màu đậm hơn khi hover */
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Thêm Bàn Mới</h2>

        <?php if (!empty($message)): ?>
            <p class="message <?php echo $message_type; ?>"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" action="add_table.php">
            <label for="table_name">Tên bàn:</label>
            <input type="text" id="table_name" name="table_name" placeholder="Ví dụ: Bàn 1, Bàn VIP 2..." required>
            <button type="submit">Thêm Bàn</button>
        </form>

        <div class="link-container">
            <a href="list_table.php">‹‹ Quay lại danh sách bàn</a>
        </div>
    </div>
</body>
</html>