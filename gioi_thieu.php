<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới Thiệu - Quán Cà Phê</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #3E2723;
            color: white;
        }
        /* Thanh điều hướng */
        .navbar {
            background-color: #4A2C20;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 30px;
        }
        .navbar .menu-title {
            font-size: 20px;
            font-weight: bold;
            display: flex;
            align-items: center;
        }
        .menu-title i {
            margin-right: 8px;
        }
        .navbar .menu-links {
            display: flex;
            gap: 20px;
        }
        .menu-links a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }
        .menu-links a:hover {
            color: #FFD700;
        }
        /* Nội dung chính */
        .container {
            max-width: 900px;
            margin: auto;
            text-align: center;
            padding: 40px 20px;
        }
        h1 {
            font-size: 30px;
            margin-bottom: 20px;
            color: #FFCCBC;
        }
        p {
            font-size: 18px;
            line-height: 1.6;
            color: #FFD180;
        }
        .highlight {
            color: #FF9800;
            font-weight: bold;
        }
        /* Ảnh minh họa */
        .about-image {
            width: 100%;
            max-width: 600px;
            border-radius: 12px;
            margin-top: 20px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
        }
        /* Footer */
        .footer {
            text-align: center;
            padding: 20px;
            background: #4A2C20;
            margin-top: 30px;
        }
    </style>
</head>
<body>

<!-- Thanh điều hướng -->
<div class="navbar">
    <div class="menu-title">
        <i class="fas fa-coffee"></i> Giới Thiệu
    </div>
    <div class="menu-links">
        <a href="index.php">Trang chủ</a>
        <a href="lienhe.php">Liên hệ</a>
    </div>
</div>

<!-- Nội dung chính -->
<div class="container">
    <h1>Chào Mừng Đến Với <span class="highlight">Quán Cà Phê</span></h1>
    <p>Chúng tôi tự hào mang đến cho bạn những ly cà phê <span class="highlight">đậm đà hương vị</span>, 
    cùng với không gian ấm cúng để tận hưởng những khoảnh khắc thư giãn.</p>

    <p>Với nguồn nguyên liệu tuyển chọn và công thức pha chế đặc biệt, chúng tôi luôn cam kết mang đến 
    <span class="highlight">trải nghiệm tuyệt vời</span> nhất cho khách hàng.</p>

    <img src="images/about.jpg" alt="Không gian quán" class="about-image">

    <footer style="background: url('images/footer-bg.jpg') center/cover; color: white; padding: 30px; text-align: center;">
    <div style="display: flex; justify-content: space-around; flex-wrap: wrap; max-width: 1200px; margin: auto;">
        
        <!-- Thông tin liên hệ -->
        <div style="max-width: 300px; text-align: left;">
            <img src="images/logo.png" alt="Coffee and cake" style="width: 120px; margin-bottom: 10px;">
            <p>📍 Số 36 Ngõ 123 Nam Từ Liêm ,TP. Hà Nội</p>
            <p>📞 0889607413</p>
        </div>


        <!-- Thông tin công ty -->
        <div style="text-align: left;">
            <h3>BÁNH NGỌT và CAFFE</h3>
            <p>Địa chỉ tên miền: coffeandbakery.vn</p>
            <p>MST/ĐKKD/QTLT: 0104802706</p>
            <p>Ngày cấp: 21/07/2010</p>
            <p>Nơi cấp: Sở Kế hoạch và Đầu tư Tp. Hà Nội</p>
        </div>

        <!-- Nhập email -->
        <div style="text-align: left;">
            <h3>NHẬP EMAIL NHẬN KHUYẾN MÃI</h3>
            <input type="email" placeholder="Nhập email của bạn..." style="padding: 8px; width: 200px;">
            <button style="padding: 8px 12px; background: #ff9800; color: white; border: none;">Gửi</button>
        </div>
    </div>

    <p style="margin-top: 20px;">© 2025 clover2004 All rights reserved.</p>
    <a href="index.php" class="btn">Trang chủ</a>
</footer>
</body>
</html>
