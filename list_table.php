<?php
// list_table.php
include 'config.php'; // file kết nối database
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh Sách Bàn</title>
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #f2f2f2;
        }
        .available { color: green; font-weight: bold; }
        .reserved { color: orange; font-weight: bold; }
        .occupied { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Danh Sách Bàn</h2>
    <p><a href="add_table.php">➕ Thêm bàn mới</a></p>

    <table>
        <tr>
            <th>ID</th>
            <th>Tên bàn</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
        <?php
        $sql = "SELECT * FROM DiningTable ORDER BY id ASC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['table_name']}</td>
                        <td class='{$row['status']}'>{$row['status']}</td>
                        <td>
                            <a href='edit_table.php?id={$row['id']}'>✏️ Sửa</a> | 
                            <a href='delete_table.php?id={$row['id']}' onclick=\"return confirm('Bạn có chắc muốn xóa bàn này?');\">🗑 Xóa</a>
                        </td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>Chưa có bàn nào</td></tr>";
        }
        ?>
    </table>
</body>
</html>
