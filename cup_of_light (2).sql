-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主机： 127.0.0.1
-- 生成日期： 2025-12-27 16:29:09
-- 服务器版本： 10.4.32-MariaDB
-- PHP 版本： 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 数据库： `cup_of_light`
--

-- --------------------------------------------------------

--
-- 表的结构 `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `cart_items`
--

INSERT INTO `cart_items` (`id`, `user_id`, `product_id`, `quantity`, `created_at`) VALUES
(11, 1, 2, 1, '2025-12-27 18:41:04');

-- --------------------------------------------------------

--
-- 表的结构 `gift_items`
--

CREATE TABLE `gift_items` (
  `id` int(11) NOT NULL,
  `gift_order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `gift_items`
--

INSERT INTO `gift_items` (`id`, `gift_order_id`, `product_id`, `quantity`) VALUES
(1, 1, 1, 1),
(2, 1, 2, 1),
(3, 1, 3, 3),
(4, 2, 2, 1),
(5, 3, 1, 2),
(6, 3, 4, 1),
(7, 4, 1, 1),
(8, 5, 2, 1),
(9, 5, 4, 1),
(10, 6, 1, 2),
(11, 7, 1, 1);

-- --------------------------------------------------------

--
-- 表的结构 `gift_orders`
--

CREATE TABLE `gift_orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `customer_address` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `gift_orders`
--

INSERT INTO `gift_orders` (`id`, `customer_name`, `customer_phone`, `customer_address`, `message`, `total`, `created_at`) VALUES
(1, 'qihua wang', '0132458536', 'seri kambangan', '', 580.00, '2025-11-21 17:58:56'),
(2, 'qihua wang', '0132458536', 'seri kambangan', '', 98.00, '2025-11-21 17:59:31'),
(3, 'qihua wang', '0132458536', 'seri kambangan', '', 344.00, '2025-11-21 19:26:09'),
(4, 'qihua wang', '0132458536', 'seri kambangan', '', 128.00, '2025-11-21 20:45:41'),
(5, 'qihua wang', '0132458536', 'seri kambangan', '', 186.00, '2025-12-21 22:43:50'),
(6, 'qihua wang', '+60132458536', 'seri kambangan', '', 256.00, '2025-12-27 18:27:51'),
(7, 'qihua wang', '+60132458536', 'seri kambangan', '打点', 128.00, '2025-12-27 18:29:41');

-- --------------------------------------------------------

--
-- 表的结构 `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `content` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `phone`, `subject`, `content`, `created_at`) VALUES
(1, 'qihua wang', '1813573876@qq.com', '0132458536', 'fs', 'ffsf', '2025-11-21 18:48:16'),
(2, 'qihua wang', '1813573876@qq.com', '+60132458536', 'fs', '发放', '2025-12-27 18:30:10');

-- --------------------------------------------------------

--
-- 表的结构 `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_no` varchar(50) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `payment` varchar(50) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_no`, `customer_name`, `phone`, `address`, `payment`, `total_price`, `created_at`) VALUES
(1, NULL, '202511211210324528', 'qihua wang', '18749708111', 'seri kambangan', '微信支付', 344.00, '2025-11-21 19:10:32'),
(2, NULL, '202511211227076277', 'qihua wang', '0132458536', 'seri kambangan', '微信支付', 128.00, '2025-11-21 19:27:07'),
(3, NULL, '202511211232131303', 'qihua wang', '0132458536', 'seri kambangan', 'wechat', 128.00, '2025-11-21 19:32:13'),
(4, 1, '202511211308406758', 'qihua wang', '0132458536', 'seri kambangan', 'wechat', 128.00, '2025-11-21 20:08:40'),
(5, 3, '202511211345128906', 'qihua wang', '0132458536', 'seri kambangan', 'wechat', 128.00, '2025-11-21 20:45:12'),
(6, 3, '202511211346109087', 'qihua wang', '0132458536', 'seri kambangan', 'wechat', 98.00, '2025-11-21 20:46:10'),
(7, 1, '202511211404221864', 'qihua wang', '0132458536', 'seri kambangan', 'wechat', 128.00, '2025-11-21 21:04:22'),
(8, 1, '202512211543336687', 'qihua wang', '0132458536', 'seri kambangan', 'wechat', 384.00, '2025-12-21 22:43:33'),
(9, 1, '202512271127146817', 'qihua wang', '0132458536', 'seri kambangan', 'wechat', 128.00, '2025-12-27 18:27:14'),
(10, 1, '202512271128577580', 'qihua wang', '0132458536', 'seri kambangan', 'wechat', 128.00, '2025-12-27 18:28:57'),
(11, 1, '202512271133008058', 'qihua wang', '0132458536', 'seri kambangan', 'wechat', 226.00, '2025-12-27 18:33:00'),
(12, 1, '202512271133523278', 'qihua wang', '0132458536', 'seri kambangan', 'wechat', 128.00, '2025-12-27 18:33:52'),
(13, 1, '202512271141571965', 'qihua wang', '+60132458536', 'seri kambangan', 'wechat', 256.00, '2025-12-27 18:41:57');

-- --------------------------------------------------------

--
-- 表的结构 `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `unit_price`, `quantity`, `subtotal`) VALUES
(1, 1, 1, '埃塞俄比亚耶加雪菲', 128.00, 1, 128.00),
(2, 1, 2, '哥伦比亚蕙兰', 98.00, 1, 98.00),
(3, 1, 3, '肯尼亚AA级', 118.00, 1, 118.00),
(4, 2, 1, '埃塞俄比亚耶加雪菲', 128.00, 1, 128.00),
(5, 3, 1, '埃塞俄比亚耶加雪菲', 128.00, 1, 128.00),
(6, 4, 1, '埃塞俄比亚耶加雪菲', 128.00, 1, 128.00),
(7, 5, 1, '埃塞俄比亚耶加雪菲', 128.00, 1, 128.00),
(8, 6, 2, '哥伦比亚蕙兰', 98.00, 1, 98.00),
(9, 7, 1, '埃塞俄比亚耶加雪菲', 128.00, 1, 128.00),
(10, 8, 1, '埃塞俄比亚耶加雪菲', 128.00, 3, 384.00),
(11, 9, 1, '埃塞俄比亚耶加雪菲', 128.00, 1, 128.00),
(12, 10, 1, '埃塞俄比亚耶加雪菲', 128.00, 1, 128.00),
(13, 11, 2, '哥伦比亚蕙兰', 98.00, 1, 98.00),
(14, 11, 1, '埃塞俄比亚耶加雪菲', 128.00, 1, 128.00),
(15, 12, 1, '埃塞俄比亚耶加雪菲', 128.00, 1, 128.00),
(16, 13, 1, '埃塞俄比亚耶加雪菲', 128.00, 2, 256.00);

-- --------------------------------------------------------

--
-- 表的结构 `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `products`
--

INSERT INTO `products` (`id`, `name`, `image`, `description`, `price`, `status`, `created_at`) VALUES
(1, '埃塞俄比亚耶加雪菲', 'uploads/p_20251227_105308_96d18caf.jpg', '来自埃塞俄比亚高地，柑橘与花香风味，酸度明亮，回甘悠长', 128.00, 1, '2025-11-21 17:16:18'),
(2, '哥伦比亚蕙兰', 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxMTEhUSEhMTFRUVFRUVFRUVGBUVFRUVFRUWFhUVFRUYHSggGBolHRUVITEhJSkrLi4uFx8zODMtNygtLisBCgoKDg0OGhAQGislHyUtLS0tKy0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLSstKystK//AABEIALcBEwMBIgACEQEDEQH/', '平衡型咖啡豆，坚果与焦糖香气，口感顺滑，适合日常饮用', 98.00, 1, '2025-11-21 17:16:18'),
(3, '肯尼亚AA级', 'images/coffee3.jpg', '莓果类风味，酸度活泼，层次丰富，适合手冲', 118.00, 1, '2025-11-21 17:16:18'),
(4, '巴西 Santos', 'images/coffee4.jpg', '低酸度，巧克力与坚果风味，口感醇厚，适合意式浓缩', 88.00, 1, '2025-11-21 17:16:18'),
(5, '危地马拉安提瓜', 'images/coffee5.jpg', '焦糖与香料风味，中等酸度，回甘持久，适合多种冲煮方式', 108.00, 1, '2025-11-21 17:16:18'),
(6, '苏门答腊曼特宁', 'images/coffee6.jpg', '泥土与草本香气，低酸度，口感厚重，带有独特的木质风味', 138.00, 1, '2025-11-21 17:16:18'),
(7, 'mark', 'da', '大大大大', 112.00, 1, '2025-11-21 18:51:00'),
(10, '埃塞俄比亚耶加雪菲', 'uploads/p_20251227_114954_87ae255e.jpg', '打点', 111.00, 0, '2025-12-27 18:49:54'),
(11, '埃塞俄比亚耶加雪菲', 'uploads/p_20251227_115001_d9188e09.jpg', '打点', 111.00, 0, '2025-12-27 18:50:01');

-- --------------------------------------------------------

--
-- 表的结构 `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `created_at`) VALUES
(1, 'huazi', '1813573876@qq.com', '$2y$10$6rWhMbN3XtpJqoZpPp7Yt.Txaw9lCVLSx2UmuXCzhPdhwZS2K9.uC', '2025-11-21 19:55:01'),
(2, '386287964', '4364643@33.com', '$2y$10$vsRQeSDblXW2z4/FzqhRWuR7mCXsYqlu7DfWC.vt7G9fkmR05m4jK', '2025-11-21 20:09:17'),
(3, '386287964', '123@123.com', '$2y$10$jPYEF5E7GCh7YVuzaBZzh.koQ1RUsE2HVenjnxOyBGH3SMV0L.71G', '2025-11-21 20:09:56');

--
-- 转储表的索引
--

--
-- 表的索引 `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_product` (`user_id`,`product_id`);

--
-- 表的索引 `gift_items`
--
ALTER TABLE `gift_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gift_order_id` (`gift_order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- 表的索引 `gift_orders`
--
ALTER TABLE `gift_orders`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_items_order` (`order_id`);

--
-- 表的索引 `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- 在导出的表使用AUTO_INCREMENT
--

--
-- 使用表AUTO_INCREMENT `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- 使用表AUTO_INCREMENT `gift_items`
--
ALTER TABLE `gift_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- 使用表AUTO_INCREMENT `gift_orders`
--
ALTER TABLE `gift_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- 使用表AUTO_INCREMENT `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- 使用表AUTO_INCREMENT `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- 使用表AUTO_INCREMENT `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- 使用表AUTO_INCREMENT `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- 使用表AUTO_INCREMENT `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- 限制导出的表
--

--
-- 限制表 `gift_items`
--
ALTER TABLE `gift_items`
  ADD CONSTRAINT `gift_items_ibfk_1` FOREIGN KEY (`gift_order_id`) REFERENCES `gift_orders` (`id`),
  ADD CONSTRAINT `gift_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- 限制表 `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
