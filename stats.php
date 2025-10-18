<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thống kê chi tiết</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            text-align: center;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .chart-container {
            display: grid;
            grid-template-columns: 1fr 1fr; /* 2 cột */
            gap: 20px;
            margin-top: 20px;
        }
        .chart-box {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            height: 350px;
        }
        canvas {
            width: 100% !important;
            height: 250px !important;
        }
        @media (max-width: 768px) {
            .chart-container {
                grid-template-columns: 1fr; /* 1 cột khi màn hình nhỏ */
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Thống kê chi tiết</h2>
        <div class="chart-container">
            <div class="chart-box">
                <h3>Doanh thu theo sản phẩm</h3>
                <canvas id="revenueChart"></canvas>
            </div>
            <div class="chart-box">
                <h3>Đánh giá trung bình</h3>
                <canvas id="reviewChart"></canvas>
            </div>
            <div class="chart-box">
                <h3>Tổng số đơn hàng</h3>
                <canvas id="orderChart"></canvas>
            </div>
            <div class="chart-box">
                <h3>Doanh thu theo tháng</h3>
                <canvas id="monthlyRevenueChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        fetch('get_data.php')
            .then(response => response.json())
            .then(data => {
                // Biểu đồ doanh thu (Cột)
                new Chart(document.getElementById('revenueChart').getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: data.revenue.map(item => 'SP ' + item.product_id),
                        datasets: [{
                            label: 'Doanh thu (VND)',
                            data: data.revenue.map(item => item.revenue),
                            backgroundColor: 'rgba(54, 162, 235, 0.6)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
                });

                // Biểu đồ đánh giá trung bình (Cột)
                new Chart(document.getElementById('reviewChart').getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: data.reviews.map(item => 'SP ' + item.product_id),
                        datasets: [{
                            label: 'Đánh giá trung bình',
                            data: data.reviews.map(item => item.avg_rating),
                            backgroundColor: 'rgba(255, 99, 132, 0.6)',
                            borderColor: 'rgba(255, 99, 132, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
                });

                // Biểu đồ tổng số đơn hàng
                new Chart(document.getElementById('orderChart').getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: data.orders.map(item => item.month),
                        datasets: [{
                            label: 'Số đơn hàng',
                            data: data.orders.map(item => item.order_count),
                            backgroundColor: 'rgba(75, 192, 192, 0.6)',
                            borderColor: 'rgba(75, 192, 192, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
                });

                // Biểu đồ doanh thu theo tháng
                new Chart(document.getElementById('monthlyRevenueChart').getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: data.monthly_revenue.map(item => item.month),
                        datasets: [{
                            label: 'Doanh thu theo tháng (VND)',
                            data: data.monthly_revenue.map(item => item.revenue),
                            backgroundColor: 'rgba(153, 102, 255, 0.6)',
                            borderColor: 'rgba(153, 102, 255, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
                });
            });
    </script>

<button onclick="goBack()" style="padding: 10px 15px; font-size: 16px; cursor: pointer;">
    ⬅ Quay lại
</button>

<script>
function goBack() {
    window.history.back();
}
</script>

</body>
</html>   