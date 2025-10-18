<?php
include 'config.php';

// Lấy danh sách sản phẩm
$product_sql = "SELECT * FROM products";
$product_result = $conn->query($product_sql);

// Lấy danh sách bàn
$table_sql = "SELECT * FROM diningtable";
$table_result = $conn->query($table_sql);

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $table_id = $_POST['table_id'];
    $customer_name = $_POST['customer_name'];
    $items = $_POST['items']; 

    // Thêm đơn hàng (ban đầu chưa có total_amount)
    $sql = "INSERT INTO orders (table_id, customer_name, order_date, status, total_amount) 
            VALUES ('$table_id', '$customer_name', NOW(), 'Unpaid', 0)";
    if ($conn->query($sql) === TRUE) {
        $order_id = $conn->insert_id;
        $total_amount = 0; // tính tổng tiền

        // Lưu chi tiết đơn hàng
        foreach ($items as $product_id => $quantity) {
            if ($quantity > 0) {
                $price_sql = "SELECT price FROM products WHERE id=$product_id";
                $price_result = $conn->query($price_sql)->fetch_assoc();
                $price = $price_result['price'];

                $subtotal = $price * $quantity;
                $total_amount += $subtotal;

                $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) 
                              VALUES ('$order_id','$product_id','$quantity','$price')");
            }
        }

        // Cập nhật tổng tiền vào đơn hàng
        $conn->query("UPDATE orders SET total_amount = '$total_amount' WHERE id = '$order_id'");

        $message = "<div class='alert alert-success'>
                        ✅ Đặt bàn & gọi món thành công! 
                        Mã đơn: <b>$order_id</b><br>
                        💰 Tổng tiền: <b>" . number_format($total_amount, 0, ',', '.') . " đ</b>
                    </div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Lỗi: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt bàn & gọi món</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white text-center">
            <h2>🍽️ Đặt bàn & gọi món tại quán</h2>
        </div>
        <div class="card-body">

            <?= $message ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Chọn bàn</label>
                    <select name="table_id" class="form-select" required>
                        <?php while($row = $table_result->fetch_assoc()){ ?>
                            <option value="<?= $row['id'] ?>">Bàn số <?= $row['id'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tên khách</label>
                    <input type="text" name="customer_name" class="form-control" required>
                </div>

                <h4 class="mt-4">📋 Chọn món</h4>
                <div class="row">
                    <?php while($row = $product_result->fetch_assoc()){ ?>
                        <div class="col-md-6 mb-3">
                            <div class="card p-3 border-0 shadow-sm">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <b><?= $row['name'] ?></b><br>
                                        <span class="text-muted"><?= number_format($row['price'], 0, ',', '.') ?> đ</span>
                                    </div>
                                    <input type="number" name="items[<?= $row['id'] ?>]" value="0" min="0" class="form-control w-25">
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-success px-4 py-2">✅ Xác nhận đặt bàn</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
