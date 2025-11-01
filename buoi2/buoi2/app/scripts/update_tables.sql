CREATE TABLE IF NOT EXISTS `category` (
    `id` int NOT NULL AUTO_INCREMENT,
    `name` varchar(100) NOT NULL,
    `description` text,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 	COLLATE=utf8mb4_0900_ai_ci;
CREATE TABLE IF NOT EXISTS `customer` (
    `id` int NOT NULL AUTO_INCREMENT,
    `Customer_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
    `phone` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
CREATE TABLE IF NOT EXISTS `discount` (
    `id` int NOT NULL AUTO_INCREMENT,
    `maDiscount` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
    `tenDiscount` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
CREATE TABLE IF NOT EXISTS `orders` (
    `id` int NOT NULL AUTO_INCREMENT,
    `user_id` int NOT NULL,
    `payment_method` varchar(50) NOT NULL,
    `customer_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
    `phone` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    `status` varchar(50) NOT NULL DEFAULT 'Đang chuẩn bị',
    `discount_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
    `discount_amount` decimal(10,2) DEFAULT '0.00',
    `original_total` decimal(10,2) DEFAULT NULL,
    `final_total` decimal(10,2) DEFAULT NULL,
    `cancel_reason` text,
    `table_number` varchar(50) DEFAULT NULL COMMENT 'số bàn khi ăn tại quán',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
CREATE TABLE IF NOT EXISTS `order_details` (
    `id` int NOT NULL AUTO_INCREMENT,
    `order_id` int NOT NULL,
    `product_id` int NOT NULL,
    `quantity` int NOT NULL,
    `sugar_level` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
    `ice_level` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
    `cup_size` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
    `price` decimal(13,2) NOT NULL,
    `original_price` decimal(12,2) DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `order_id` (`order_id`),
    CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
CREATE TABLE IF NOT EXISTS `product` (
    `id` int NOT NULL AUTO_INCREMENT,
    `name` varchar(100) NOT NULL,
    `description` text,
    `price` decimal(10,2) NOT NULL,
    `image` varchar(255) NOT NULL,
    `category_id` int DEFAULT NULL,
    `hidden` tinyint(1) DEFAULT '0',
    PRIMARY KEY (`id`),
    KEY `category_id` (`category_id`),
    CONSTRAINT `product_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
CREATE TABLE IF NOT EXISTS `users` (
    `id` int NOT NULL AUTO_INCREMENT,
    `username` varchar(255) NOT NULL,
    `password` varchar(255) NOT NULL,
    `phone` varchar(255) DEFAULT NULL,
    `email` varchar(255) DEFAULT NULL,
    `role` enum('admin','employee') NOT NULL DEFAULT 'employee',
    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
 
 
-- -----------------------
-- Tài khoản đăng nhập
INSERT INTO `users` (`id`, `username`, `password`, `phone`, `email`, `role`, `created_at`) VALUES
	(2, 'admin', '$2y$10$lwfn6laadT0BR7Q2PbAVD.WZW/ou2uKl0HT6VxC8BLCww3AehyYn6', '0966106760', 'admin@gmail.com', 'admin', '2025-08-22 18:23:19'),
	(3, 'ThanhDuy', '$2y$10$yYZqyHFOkD848ytgpfifiuCyCj7yxVPnbeX4ClWcjTJUZ7zGzq5gu', '0928178691', 'thanh@gmai.com', 'employee', '2025-08-22 18:23:52');

-- Seed data: categories, products, customer, discounts
INSERT INTO `category` (`id`, `name`, `description`) VALUES
    (1, 'Trà sữa', 'Các loại trà sữa thơm ngon'),
    (2, 'Cà phê', 'Cà phê rang xay'),
    (3, 'Nước ép', 'Nước ép trái cây tươi');

INSERT INTO `product` (`id`, `name`, `description`, `price`, `image`, `category_id`, `hidden`) VALUES
    (1, 'Trà sữa trân châu', 'Trà sữa truyền thống với trân châu', 35000.00, 'uploads/tbs.jpg', 1, 0),
    (2, 'Cà phê sữa', 'Cà phê phin với sữa đặc', 30000.00, 'uploads/cfs.jpg', 2, 0),
    (3, 'Nước ép cam', 'Nước ép cam tươi', 25000.00, 'uploads/nectar.jpg', 3, 0);

INSERT INTO `customer` (`id`, `Customer_name`, `phone`) VALUES
    (1, 'Khách lẻ', '0123456789');

INSERT INTO `discount` (`id`, `maDiscount`, `tenDiscount`) VALUES
    (1, 'VIP10', 'Giảm 10% cho khách VIP');

-- Note: If you prefer to create an admin with a known password, run the helper
-- script app/scripts/create_admin.php