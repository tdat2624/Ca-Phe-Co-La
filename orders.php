<?php
session_start();
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử đơn hàng</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; }
        a { text-decoration: none; background: #333; color: white; padding: 10px 20px; border-radius: 5px; }
    </style>
</head>
<body>

<h2>📜 Lịch sử đơn hàng</h2>

<?php if ($result->num_rows > 0) { ?>
    <table>
        <tr>
            <th>ID Đơn hàng</th>
            <th>Ngày đặt</th>
            <th>Tổng tiền</th>
            <th>Chi tiết</th>
        </tr>
        <?php while ($order = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $order['id']; ?></td>
            <td><?php echo $order['order_date']; ?></td>
            <td><?php echo number_format($order['total_price'], 0, ',', '.'); ?> VND</td>
            <td><a href="order_detail.php?id=<?php echo $order['id']; ?>">Xem</a></td>
        </tr>
        <?php } ?>
    </table>
<?php } else { ?>
    <p>Bạn chưa có đơn hàng nào.</p>
    <a href="index.php">Mua hàng ngay</a>
<?php } ?> 

<script>
function goBack() {
    window.history.back();
}
</script>

</body>
</html>
