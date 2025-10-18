<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header Quán Cà Phê</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .header {
            background-color: #8B5A2B; /* Màu gỗ */
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 30px;
            font-family: Arial, sans-serif;
        }
        .left, .right {
            display: flex;
            align-items: center;
        }
        .left a {
            color: #FFD700; /* Vàng sáng để nổi bật trên nền gỗ */
            text-decoration: none;
            font-weight: bold;
            margin-right: 15px;
        }
        .social-icons a {
            color: #fff;
            font-size: 18px;
            margin-left: 10px;
            transition: 0.3s;
        }
        .social-icons a:hover {
            color: #FFD700;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #FFD700; /* Màu vàng sang trọng */
        }
        .right .search-icon {
            color: #fff;
            font-size: 18px;
            margin-right: 15px;
            cursor: pointer;
        }
        .right .button {
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            margin-left: 10px;
            transition: 0.3s;
        }
        .login-btn {
            background-color: #D2691E; /* Nâu đất */
            color: white;
        }
        .login-btn:hover {
            background-color: #A0522D; /* Đậm hơn khi hover */
        }
        .register-btn {
            background-color: #B8860B; /* Vàng nâu */
            color: white;
        }
        .register-btn:hover {
            background-color: #8B6914;
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <!-- Bên trái -->
    <div class="left">
        <a href="tel:0889607413">HOTLINE 0889.607.413</a>
        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fas fa-envelope"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
    </div>

    <!-- Logo -->
    <div class="logo">
        Coffee and cake.vn
    </div>

    <!-- Bên phải -->
    <div class="right">
        <i class="fas fa-search search-icon"></i>
        <a href="#" class="button login-btn">ĐĂNG NHẬP</a>
        <a href="#" class="button register-btn">ĐĂNG KÝ</a>
    </div>
</div>

</body>
</html>
