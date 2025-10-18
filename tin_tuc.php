<?php
// Danh sách sự kiện (mô phỏng dữ liệu từ CSDL)
$events = [
    [
        "title" => "🎉 Khai Trương Cửa Hàng Mới",
        "image" => "images/grand_opening.jpg",
        "description" => "Hãy đến và tham gia sự kiện khai trương với nhiều ưu đãi hấp dẫn!",
        "start_date" => "2025-03-01",
        "end_date" => "2025-03-03"
    ],
    [
        "title" => "☕ Thử Thách Barista",
        "image" => "images/barista_challenge.jpg",
        "description" => "Thử tài pha chế cà phê của bạn và nhận ngay phần thưởng giá trị.",
        "start_date" => "2025-03-10",
        "end_date" => "2025-03-12"
    ],
    [
        "title" => "🎶 Đêm Nhạc Acoustic",
        "image" => "images/acoustic_night.jpg",
        "description" => "Thưởng thức âm nhạc nhẹ nhàng bên ly cà phê thơm ngon.",
        "start_date" => "2025-03-15",
        "end_date" => "2025-03-17"
    ]
];

// Chuyển đổi định dạng ngày
function formatDate($date) {
    return date("d/m/Y", strtotime($date));
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tin tức & Sự kiện - Quán Cà Phê</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #3E2723;
            color: white;
            text-align: center;
            padding: 20px;
        }
        .container {
            width: 80%;
            margin: auto;
        }
        .title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .cafe-info {
            background: #5D4037;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .events {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .event {
            background: #6D4C41;
            padding: 15px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            text-align: left;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .event img {
            width: 150px;
            height: 100px;
            border-radius: 5px;
            margin-right: 15px;
        }
        .event-info {
            flex-grow: 1;
        }
        .event-title {
            font-size: 20px;
            font-weight: bold;
        }
        .event-date {
            font-size: 14px;
            color: #FFD54F;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="title">📰 Tin tức & Sự kiện</div>

        <div class="cafe-info">
            <h2>☕ Chào mừng đến với Quán Cà Phê của chúng tôi!</h2>
            <p>Thưởng thức hương vị cà phê tuyệt hảo và những món bánh ngọt đặc biệt tại không gian ấm cúng của chúng tôi.</p>
        </div>

        <div class="events">
            <?php foreach ($events as $event) : ?>
                <div class="event">
                    <img src="<?= $event['image'] ?>" alt="Sự kiện">
                    <div class="event-info">
                        <div class="event-title"><?= $event['title'] ?></div>
                        <p><?= $event['description'] ?></p>
                        <div class="event-date">📅 <?= formatDate($event['start_date']) ?> - <?= formatDate($event['end_date']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <a href="index.php">Trang chủ</a>
</body>
</html>
