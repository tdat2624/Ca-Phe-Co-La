-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1:3306
-- Thời gian đã tạo: Th3 15, 2025 lúc 04:26 AM
-- Phiên bản máy phục vụ: 9.1.0
-- Phiên bản PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `coffee_shop`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', 'e10adc3949ba59abbe56e057f20f883e'),
(6, 'hai2004', '$2y$10$2rrQ9HmfgoYYxORRRvxnP.hVPDzDy8Qp.s2NGBbXtug'),
(7, 'admin1', '$2y$10$rbdDtyT9tdqCTVB1iVYohuIKt.8btbbGkneo2TVdSps'),
(13, 'Việt', 'viet2004');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `quantity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `comments`
--

DROP TABLE IF EXISTS `comments`;
CREATE TABLE IF NOT EXISTS `comments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `user_id` int NOT NULL,
  `rating` int DEFAULT NULL,
  `comment` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `username` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `user_id` (`user_id`)
) ;

--
-- Đang đổ dữ liệu cho bảng `comments`
--

INSERT INTO `comments` (`id`, `product_id`, `user_id`, `rating`, `comment`, `created_at`, `username`) VALUES
(1, 14, 0, NULL, 'đồ uống ngon ', '2025-02-27 04:45:46', 'Hải'),
(2, 16, 0, NULL, 'Bánh ngon cùng trải nghiệm tuyệt vời ', '2025-03-08 09:14:17', 'Hải');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `coupons`
--

DROP TABLE IF EXISTS `coupons`;
CREATE TABLE IF NOT EXISTS `coupons` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `discount` decimal(5,2) NOT NULL,
  `expires_at` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `discount`, `expires_at`) VALUES
(1, 'COFFEE10', 10.00, '2025-12-31'),
(2, 'WELCOME15', 15.00, '2025-06-30');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `employees`
--

DROP TABLE IF EXISTS `employees`;
CREATE TABLE IF NOT EXISTS `employees` (
  `id` int NOT NULL AUTO_INCREMENT,
  `employee_code` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employee_code` (`employee_code`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `employees`
--

INSERT INTO `employees` (`id`, `employee_code`) VALUES
(1, 'NV12345'),
(2, 'NV67890');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_price`, `status`, `created_at`, `order_date`) VALUES
(25, 4, 155000.00, 'pending', '2025-03-08 14:23:28', '2025-03-08 21:23:28'),
(2, 4, 50000.00, 'pending', '2025-02-19 06:12:10', '2025-02-19 13:17:45'),
(3, 4, 35000.00, 'pending', '2025-02-19 06:14:03', '2025-02-19 13:17:45'),
(4, 4, 35000.00, 'pending', '2025-02-19 06:14:47', '2025-02-19 13:17:45'),
(5, 4, 30000.00, 'pending', '2025-02-19 06:25:24', '2025-02-19 13:25:24'),
(6, 4, 30000.00, 'pending', '2025-02-19 06:29:39', '2025-02-19 13:29:39'),
(7, 4, 35000.00, 'pending', '2025-02-19 06:58:10', '2025-02-19 13:58:10'),
(8, 4, 235000.00, 'pending', '2025-02-19 06:59:29', '2025-02-19 13:59:29'),
(18, 4, 110000.00, 'pending', '2025-02-19 11:06:22', '2025-02-19 18:06:22'),
(10, 4, 35000.00, 'pending', '2025-02-19 07:44:14', '2025-02-19 14:44:14'),
(19, 4, 35000.00, 'pending', '2025-02-19 15:39:13', '2025-02-19 22:39:13'),
(12, 4, 35000.00, 'pending', '2025-02-19 08:12:18', '2025-02-19 15:12:18'),
(21, 7, 30000.00, 'pending', '2025-02-20 03:46:32', '2025-02-20 10:46:32'),
(20, 4, 105000.00, 'pending', '2025-02-19 15:50:20', '2025-02-19 22:50:20'),
(23, 4, 260000.00, 'pending', '2025-03-08 09:26:22', '2025-03-08 16:26:22'),
(22, 8, 65000.00, 'pending', '2025-02-25 00:37:31', '2025-02-25 07:37:31'),
(24, 4, 420000.00, 'pending', '2025-03-08 14:11:04', '2025-03-08 21:11:04'),
(26, 4, 150000.00, 'pending', '2025-03-08 14:36:39', '2025-03-08 21:36:39'),
(27, 4, 80000.00, 'pending', '2025-03-08 14:43:09', '2025-03-08 21:43:09'),
(28, 4, 300000.00, 'pending', '2025-03-14 17:23:14', '2025-03-15 00:23:14');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 2, 3, 1, 50000.00),
(2, 3, 2, 1, 35000.00),
(3, 4, 2, 1, 35000.00),
(4, 5, 1, 1, 30000.00),
(5, 6, 1, 1, 30000.00),
(6, 7, 2, 1, 35000.00),
(7, 8, 1, 2, 30000.00),
(8, 8, 2, 1, 35000.00),
(9, 8, 3, 1, 50000.00),
(10, 8, 4, 2, 45000.00),
(11, 9, 1, 1, 30000.00),
(12, 9, 2, 1, 35000.00),
(13, 10, 2, 1, 35000.00),
(14, 11, 3, 1, 50000.00),
(15, 11, 2, 1, 35000.00),
(16, 12, 2, 1, 35000.00),
(17, 13, 1, 1, 30000.00),
(18, 13, 3, 1, 50000.00),
(19, 14, 2, 1, 35000.00),
(20, 15, 3, 1, 50000.00),
(21, 16, 1, 1, 30000.00),
(22, 17, 7, 1, 50000.00),
(23, 17, 6, 1, 35000.00),
(24, 18, 1, 1, 30000.00),
(25, 18, 8, 1, 45000.00),
(26, 18, 2, 1, 35000.00),
(27, 19, 6, 1, 35000.00),
(28, 20, 5, 2, 30000.00),
(29, 20, 4, 1, 45000.00),
(30, 21, 5, 1, 30000.00),
(31, 22, 5, 1, 30000.00),
(32, 22, 2, 1, 35000.00),
(33, 23, 17, 1, 35000.00),
(34, 23, 16, 3, 75000.00),
(35, 24, 16, 4, 75000.00),
(36, 24, 17, 3, 40000.00),
(37, 25, 17, 2, 40000.00),
(38, 25, 16, 1, 75000.00),
(39, 26, 16, 2, 75000.00),
(40, 27, 17, 2, 40000.00),
(41, 28, 16, 4, 75000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` enum('coffee','cake') NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `category`, `description`, `created_at`) VALUES
(16, 'Matcha cake', 75000.00, 'uploads/tải xuống (21).jpg', 'cake', 'Chiếc bánh **Matcha Tiramisu** này là sự kết hợp hoàn hảo giữa hương vị thơm béo của kem mascarpone và vị đắng nhẹ tinh tế của bột trà xanh Nhật Bản.  \r\n\r\n✨ **Đặc điểm nổi bật:**  \r\n✔ **Lớp kem mịn mượt**: Được làm từ mascarpone cao cấp, tan ngay trong miệng.  \r\n✔ **Bánh ladyfinger thấm vị**: Ngấm vừa đủ vị trà xanh, cân bằng giữa ngọt và đắng.  \r\n✔ **Bột matcha nguyên chất**: Rắc phủ trên bề mặt, tăng thêm độ thơm và đậm đà.  \r\n✔ **Không quá ngọt**: Phù hợp với những ai yêu thích sự thanh nhẹ, tinh tế.  \r\n\r\n📍 **Thích hợp làm quà tặng hoặc thưởng thức cùng trà chiều!**  \r\n👉 Đặt hàng ngay để trải nghiệm hương vị matcha thơm ngon khó cưỡng! 🍵✨', '2025-03-08 07:46:39'),
(17, 'Cà Phê Muối', 40000.00, 'uploads/tải xuống (22).jpg', 'coffee', '**Cà phê muối – Sự kết hợp độc đáo, hương vị khó quên**  \r\n\r\nCà phê muối là một thức uống đặc trưng có nguồn gốc từ Huế, mang đến trải nghiệm mới lạ với sự hòa quyện giữa vị đắng nhẹ của cà phê, chút béo thơm của sữa và hương vị mằn mặn đặc trưng của muối.  \r\n\r\n✨ **Điểm đặc biệt của cà phê muối:**  \r\n✔ **Hương vị cân bằng**: Muối giúp làm dịu vị đắng gắt của cà phê, đồng thời làm nổi bật vị ngọt béo của sữa.  \r\n✔ **Kết cấu kem mịn**: Lớp bọt sánh mịn tạo cảm giác mềm mại, hấp dẫn khi thưởng thức.  \r\n✔ **Cách pha chế tinh tế**: Cà phê được pha phin truyền thống, nhỏ giọt chậm rãi để giữ trọn vẹn hương vị nguyên bản.  \r\n\r\n☕ **Thưởng thức cà phê muối như thế nào?**  \r\nCà phê muối ngon nhất khi uống lạnh. Bạn có thể khuấy đều để cảm nhận sự hòa quyện hoàn hảo hoặc nhấp từng ngụm để tận hưởng sự thay đổi hương vị qua từng lớp.  \r\n\r\n📍 **Nếu bạn là tín đồ cà phê, nhất định phải thử cà phê muối – một trải nghiệm vừa lạ vừa cuốn hút!**', '2025-03-08 08:47:42');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `rating` int DEFAULT NULL,
  `comment` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`)
) ;

--
-- Đang đổ dữ liệu cho bảng `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `rating`, `comment`, `created_at`) VALUES
(4, 4, 0, 5, '123456', '2025-02-19 09:47:32'),
(5, 4, 0, 5, 'verry good', '2025-02-19 09:58:15'),
(6, 4, 1, 5, 'khá ổn', '2025-02-19 09:58:38'),
(7, 4, 1, 3, 'cũng đc ', '2025-02-19 09:58:58'),
(8, 4, 0, 5, 'AVB', '2025-02-19 10:10:26'),
(9, 4, 0, 4, 'ngon vcl', '2025-02-19 11:07:01'),
(10, 4, 2, 5, '1234', '2025-02-19 11:07:24'),
(11, 4, 2, 3, 'qứdefgh', '2025-02-19 11:07:40'),
(12, 4, 0, 5, 'ngon vcl luôn ', '2025-02-19 15:40:19'),
(13, 4, 1, 5, 'ydghujdnod', '2025-02-19 15:43:18'),
(14, 4, 5, 5, 'qưer', '2025-02-19 15:43:37'),
(15, 4, 5, 3, 'qưef', '2025-02-19 15:43:42'),
(18, 4, 9, 1, 'ưef', '2025-02-19 15:51:22'),
(19, 7, 0, 5, 'tốt ', '2025-02-20 03:46:53'),
(20, 7, 4, 2, 'rtwygd', '2025-02-20 03:47:53'),
(21, 8, 0, 5, 'ghj', '2025-02-25 00:50:17'),
(22, 4, 14, 5, 'oke ngon khá ổn', '2025-02-27 04:49:26'),
(23, 4, 14, 5, 'oke ngon khá ổn', '2025-02-27 04:50:34'),
(24, 4, 16, 5, 'Bánh ngon cùng trải nghiệm tuyệt vời', '2025-03-08 09:13:46');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `role`, `created_at`) VALUES
(2, 'user1', '$2y$10$abcdef1234567890abcdef1234567890abcdef1234567890abcdef', 'user1@shop.com', 'customer', '2025-02-19 03:24:38'),
(5, 'trungonlan', '$2y$10$oxRA3wde6fsY/SSlL3v29.YyvdhgJf1GjkKWy1aO3A3qoZtOY9gT2', 'Trunganlon123@gmail.com', 'customer', '2025-02-19 11:28:49'),
(4, 'hai0212', '$2y$10$ZK1lmUwr3k9CnFIm3Ne/qO678P9hRQsJRGUY5kRtn1k2ef2/yN/CW', 'hai0212@gmail.com', 'customer', '2025-02-19 04:09:27'),
(7, 'hai123', '$2y$10$IJXhPzyJHtP.sD6EQZRo4uMI9PQvnGJ.PMneRtdzORlfUOWlKh7B6', 'hai123@gmail.com', 'customer', '2025-02-20 03:45:41'),
(8, 'hai12', '$2y$10$moIiY3.RvnrnMHR9PquLl.TJHydQxy6OJQbb6RjnpEbyoFHPsJAgW', 'hai11@gmail.com', 'customer', '2025-02-25 00:36:40');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
