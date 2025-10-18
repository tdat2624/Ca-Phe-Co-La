<?php
include 'config.php';

// Thêm phân công
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_assignment'])) {
    $employee_code = $_POST['employee_code'];
    $task = $_POST['task'];
    $assigned_date = $_POST['assigned_date'];

    $stmt = $conn->prepare("INSERT INTO employee_assignments (employee_code, task, assigned_date) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $employee_code, $task, $assigned_date);
    $stmt->execute();
}

// Sửa phân công
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_assignment'])) {
    $id = $_POST['id'];
    $task = $_POST['task'];
    $assigned_date = $_POST['assigned_date'];

    $stmt = $conn->prepare("UPDATE employee_assignments SET task = ?, assigned_date = ? WHERE id = ?");
    $stmt->bind_param("ssi", $task, $assigned_date, $id);
    $stmt->execute();
}

// Xóa phân công
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM employee_assignments WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Lấy danh sách phân công
$result = $conn->query("SELECT * FROM employee_assignments");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý phân công nhân viên</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; text-align: center; }
        table { width: 80%; margin: auto; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4a261; }
        .form-container { width: 50%; margin: auto; padding: 20px; background: #f4f4f4; border-radius: 5px; }
        .form-container input, .form-container select, .form-container button { width: 100%; padding: 10px; margin: 5px 0; }
        .delete-btn { color: red; text-decoration: none; }
    </style>
</head>
<body>

<h2>📋 Quản lý phân công nhân viên</h2>

<div class="form-container">
    <h3>Thêm phân công</h3>
    <form method="POST">
        <input type="text" name="employee_code" placeholder="Mã nhân viên" required>
        <input type="text" name="task" placeholder="Công việc" required>
        <input type="date" name="assigned_date" required>
        <button type="submit" name="add_assignment">Thêm</button>
    </form>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Mã nhân viên</th>
        <th>Công việc</th>
        <th>Ngày phân công</th>
        <th>Hành động</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['employee_code'] ?></td>
            <td><?= $row['task'] ?></td>
            <td><?= $row['assigned_date'] ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="text" name="task" value="<?= $row['task'] ?>" required>
                    <input type="date" name="assigned_date" value="<?= $row['assigned_date'] ?>" required>
                    <button type="submit" name="edit_assignment">Sửa</button>
                </form>
                <a class="delete-btn" href="manage_assignments.php?delete=<?= $row['id'] ?>" onclick="return confirm('Xóa phân công này?')">Xóa</a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
