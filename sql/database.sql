-- Database: hotel_management
-- Thiết kế lại toàn bộ cho hệ thống đặt phòng khách sạn

SET FOREIGN_KEY_CHECKS = 0;

-- Xóa các bảng cũ (nếu có) để tránh xung đột
DROP TABLE IF EXISTS `booking_details`;
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `promotions`;
DROP TABLE IF EXISTS `banners`;
DROP TABLE IF EXISTS `slides`;
DROP TABLE IF EXISTS `room_types`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- 1. Bảng Users (Người dùng) - Độc lập
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `role` int(11) DEFAULT 0 COMMENT '0: Khách hàng, 1: Admin, 2: Lễ tân',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Bảng Room Types (Loại phòng) - Độc lập (Thay thế Products)
CREATE TABLE `room_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `base_price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `capacity` int(11) DEFAULT 2,
  `size` int(11) DEFAULT NULL COMMENT 'Diện tích m2',
  `total_rooms` int(11) DEFAULT 5 COMMENT 'Tổng số phòng của loại này',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Bảng Slides (Slider & Banner) - Độc lập
CREATE TABLE `slides` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bảng Banners (Quảng cáo) - Độc lập
CREATE TABLE `banners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Bảng Promotions (Mã giảm giá) - Phụ thuộc Room Types
CREATE TABLE `promotions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contents` varchar(50) NOT NULL COMMENT 'Mã Code',
  `discount_percent` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL COMMENT 'Áp dụng cho loại phòng cụ thể (NULL = tất cả)',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `promotions_fk_room_type` FOREIGN KEY (`product_id`) REFERENCES `room_types` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Bảng Bookings (Đơn đặt phòng) - Phụ thuộc Users (Thay thế Orders)
CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `note` text,
  `total_price` decimal(12,2) NOT NULL,
  `status` int(11) DEFAULT 0 COMMENT '0: Chờ xử lý, 1: Đã xác nhận, 2: Đã Check-in, 3: Đã Check-out, 4: Hủy',
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `bookings_fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Bảng Booking Details (Chi tiết đặt phòng) - Phụ thuộc Bookings & Room Types
CREATE TABLE `booking_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `room_type_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL COMMENT 'Giá tại thời điểm đặt',
  PRIMARY KEY (`id`),
  KEY `booking_id` (`booking_id`),
  KEY `room_type_id` (`room_type_id`),
  CONSTRAINT `booking_details_fk_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `booking_details_fk_room_type` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- DỮ LIỆU MẪU (SEEDING)
-- ==========================================

-- Users
INSERT INTO `users` (`username`, `password`, `fullname`, `email`, `role`) VALUES
('admin', '21232f297a57a5a743894a0e4a801fc3', 'Administrator', 'admin@hotel.com', 1), -- Pass: admin
('customer', 'e10adc3949ba59abbe56e057f20f883e', 'Khách Hàng Mẫu', 'customer@gmail.com', 0); -- Pass: 123456

-- Room Types
INSERT INTO `room_types` (`name`, `base_price`, `image_url`, `capacity`, `description`, `total_rooms`) VALUES
('Standard Single', 500000, 'images/room_std_single.jpg', 1, 'Phòng đơn tiêu chuẩn, tiện nghi cơ bản.', 10),
('Standard Double', 800000, 'images/room_std_double.jpg', 2, 'Phòng đôi tiêu chuẩn, không gian thoáng đãng.', 10),
('Deluxe King', 1500000, 'images/room_deluxe.jpg', 2, 'Phòng Deluxe giường King, view đẹp, nội thất sang trọng.', 5),
('Family Suite', 2500000, 'images/room_suite.jpg', 4, 'Căn hộ Suite cao cấp dành cho gia đình.', 3);

-- Slides
INSERT INTO `slides` (`image`) VALUES
('images/slider1.jpg'), ('images/slider2.jpg'), ('images/slider3.jpg');

-- Banners
INSERT INTO `banners` (`image`, `name`) VALUES
('images/banner1.jpg', 'Banner Khuyến Mãi'), ('images/banner2.jpg', 'Banner Sự Kiện');

-- Promotions (Mã giảm giá mẫu)
INSERT INTO `promotions` (`contents`, `discount_percent`, `product_id`, `start_date`, `end_date`) VALUES
('WELCOME', 10, NULL, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY)),
('SUMMER2025', 20, NULL, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 60 DAY));