<?php
include 'config.php';

header('Content-Type: application/json');

// Bật hiển thị lỗi để kiểm tra
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Lấy doanh thu theo sản phẩm từ order_items và products
$revenueQuery = "
    SELECT p.id AS product_id, p.name AS product_name, 
           SUM(oi.quantity * oi.price) AS revenue 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    GROUP BY p.id, p.name
    ORDER BY revenue DESC
";
$revenueResult = $conn->query($revenueQuery);
$revenueData = $revenueResult->fetch_all(MYSQLI_ASSOC);

// Lấy đánh giá trung bình theo từng sản phẩm từ reviews và products
$reviewQuery = "
    SELECT p.id AS product_id, p.name AS product_name, 
           IFNULL(AVG(r.rating), 0) AS avg_rating 
    FROM products p
    LEFT JOIN reviews r ON p.id = r.product_id
    GROUP BY p.id, p.name
    ORDER BY avg_rating DESC
";
$reviewResult = $conn->query($reviewQuery);
$reviewData = $reviewResult->fetch_all(MYSQLI_ASSOC);

// Lấy tổng số đơn hàng theo tháng
$orderQuery = "
    SELECT DATE_FORMAT(order_date, '%Y-%m') AS month, COUNT(id) AS order_count 
    FROM orders
    GROUP BY month
    ORDER BY month DESC
";
$orderResult = $conn->query($orderQuery);
$orderData = $orderResult->fetch_all(MYSQLI_ASSOC);

// Lấy doanh thu theo tháng
$monthlyRevenueQuery = "
    SELECT DATE_FORMAT(order_date, '%Y-%m') AS month, SUM(total_price) AS revenue 
    FROM orders
    GROUP BY month
    ORDER BY month DESC
";
$monthlyRevenueResult = $conn->query($monthlyRevenueQuery);
$monthlyRevenueData = $monthlyRevenueResult->fetch_all(MYSQLI_ASSOC);

// Trả về dữ liệu JSON
echo json_encode([
    "revenue" => $revenueData,
    "reviews" => $reviewData,
    "orders" => $orderData,
    "monthly_revenue" => $monthlyRevenueData
]);

?>
