-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 12, 2025 at 07:26 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `glasses`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(6, 'Colored Frame'),
(8, 'Black Frame'),
(9, 'Trendy'),
(10, 'Metal Frame');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_code` varchar(255) NOT NULL,
  `note` text DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `tax_fee` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_code`, `note`, `status`, `subtotal`, `tax_fee`, `total`, `created_at`, `updated_at`) VALUES
(4, 4, 'ORD1754473022599', '', 'Pending', 490.00, 0.00, 445.50, '2025-08-06 11:37:02', '2025-08-06 11:37:02'),
(5, 4, 'ORD1754473075255', '', 'processing', 1116.00, 0.00, 977.60, '2025-08-06 11:37:55', '2025-08-06 11:37:55'),
(6, 4, 'ORD1754477707429', '', 'Pending', 685.00, 0.00, 611.25, '2025-08-06 12:55:07', '2025-08-06 12:55:07'),
(7, 3, 'ORD1754584038928', '', 'shipping', 1185.00, 0.00, 1036.25, '2025-08-07 18:27:18', '2025-08-07 18:27:18'),
(8, 3, 'ORD1754671887456', '', 'Pending', 716.00, 0.00, 637.60, '2025-08-08 18:51:27', '2025-08-08 18:51:27'),
(9, 3, 'ORD1754671930110', '', 'Pending', 700.00, 0.00, 624.00, '2025-08-08 18:52:10', '2025-08-08 18:52:10'),
(10, 3, 'ORD1754671980353', '', 'Pending', 200.00, 0.00, 199.00, '2025-08-08 18:53:00', '2025-08-08 18:53:00'),
(11, 3, 'ORD1754672487167', '', 'shipping', 396.00, 0.00, 365.60, '2025-08-08 19:01:27', '2025-08-08 19:01:27');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `price`, `quantity`, `subtotal`) VALUES
(1, 4, 29, 145.00, 1, 145.00),
(2, 4, 30, 345.00, 1, 345.00),
(3, 5, 27, 425.00, 1, 425.00),
(4, 5, 28, 456.00, 1, 456.00),
(5, 5, 31, 235.00, 1, 235.00),
(6, 6, 26, 450.00, 1, 450.00),
(7, 6, 31, 235.00, 1, 235.00),
(8, 7, 31, 235.00, 1, 235.00),
(9, 7, 49, 450.00, 1, 450.00),
(10, 7, 51, 500.00, 1, 500.00),
(11, 8, 53, 123.00, 2, 246.00),
(12, 8, 57, 70.00, 1, 70.00),
(13, 8, 68, 400.00, 1, 400.00),
(14, 9, 67, 300.00, 1, 300.00),
(15, 9, 68, 400.00, 1, 400.00),
(16, 10, 59, 100.00, 1, 100.00),
(17, 10, 60, 100.00, 1, 100.00),
(18, 11, 61, 78.00, 2, 156.00),
(19, 11, 62, 100.00, 1, 100.00),
(20, 11, 64, 140.00, 1, 140.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `descriptions` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `category_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `descriptions`, `thumbnail`, `stock`, `category_id`, `created_at`, `updated_at`) VALUES
(21, 'Martin', 230.00, 'Aviator Glasses in Glossy Silver Metal', 'thumb_6892e90bb7e8a.avif', 45, 10, '2025-08-06 07:32:59', '2025-08-06 07:32:59'),
(22, 'Rrr', 234.00, 'Square Glasses in Glossy Silver Metal', 'thumb_6892e9a868f24.avif', 34, 10, '2025-08-06 07:35:36', '2025-08-06 07:35:36'),
(24, 'Kro', 135.00, 'Square Glasses in Glossy Silver Metal', 'thumb_6892edc9ca8c8.avif', 23, 10, '2025-08-06 07:53:13', '2025-08-06 07:53:13'),
(25, 'Yona', 135.00, 'Round Glasses in Gold Metal', 'thumb_6892f17d4e244.avif', 45, 10, '2025-08-06 08:09:01', '2025-08-06 08:09:01'),
(26, 'Paradoxx', 450.00, 'Wraparound Glasses in White Acetate', 'thumb_6892f265bfe40.avif', 15, 6, '2025-08-06 08:12:53', '2025-08-06 08:14:48'),
(27, 'Awave', 425.00, 'Wraparound Glasses in Green Clear Acetate', 'thumb_6892f329b1519.avif', 12, 6, '2025-08-06 08:16:09', '2025-08-06 08:16:09'),
(28, 'Third Kind', 456.00, 'Wraparound Glasses in Yellow Acetate', 'thumb_6892f3f2a093d.avif', 12, 6, '2025-08-06 08:19:30', '2025-08-06 08:19:30'),
(29, 'Catta', 145.00, 'Square Glasses in Clear Mixed Materials', 'thumb_6892f467372f0.avif', 67, 9, '2025-08-06 08:21:27', '2025-08-06 08:21:27'),
(30, 'Ash', 345.00, 'Bold square sunglasses in pink acetate', 'thumb_6892f506b16e5.avif', 45, 6, '2025-08-06 08:24:06', '2025-08-06 08:24:06'),
(31, 'Melrose', 235.00, 'Modern square sunglasses in black acetate', 'thumb_6892f76060e06.avif', 35, 8, '2025-08-06 08:34:08', '2025-08-06 08:34:08'),
(32, 'Sasaki', 236.00, 'Bold wraparound glasses in gray acetate', 'thumb_6893323fc1524.avif', 56, 6, '2025-08-06 12:45:19', '2025-08-06 12:45:19'),
(33, 'Orbit', 245.00, 'Round glasses in black acetate', 'thumb_689332ab0d661.avif', 47, 8, '2025-08-06 12:47:07', '2025-08-06 12:47:07'),
(34, 'Mugler', 345.00, 'Wraparound Sunglasses in Clear Nylon', 'thumb_6893359c4ea96.avif', 3, 9, '2025-08-06 12:59:40', '2025-08-06 12:59:40'),
(35, 'TEKKEN', 500.00, 'Wraparound Sunglasses in Silver Nylon', 'thumb_689335ea1d710.avif', 2, 9, '2025-08-06 13:00:58', '2025-08-06 13:00:58'),
(36, 'Overwatch', 2000.00, 'Wraparound Sunglasses in White Acetate', 'thumb_6893368dc712d.avif', 1, 9, '2025-08-06 13:03:41', '2025-08-06 13:03:41'),
(37, 'D’heygere - Rings', 500.00, 'Square Sunglasses in Black Mixed Materials', 'thumb_68933735192f5.avif', 3, 9, '2025-08-06 13:06:29', '2025-08-06 13:06:29'),
(38, 'D’heygere - Tiara', 340.00, 'Wraparound Sunglasses in Glossy Silver Metal', 'thumb_6893688751a00.avif', 4, 9, '2025-08-06 16:36:55', '2025-08-06 16:36:55'),
(39, 'D’heygere - Pierced', 340.00, 'Oval Sunglasses in Glossy Silver Metal', 'thumb_689368ceea85b.avif', 4, 9, '2025-08-06 16:38:06', '2025-08-06 16:38:06'),
(40, 'Moncler - Swipe', 500.00, 'Wraparound Sunglasses in Gray Clear Mixed Materials', 'thumb_6893696046983.avif', 4, 9, '2025-08-06 16:40:32', '2025-08-06 16:40:32'),
(41, 'Coperni', 450.00, 'Wraparound Sunglasses in White Acetate', 'thumb_68936b5e97c3d.avif', 5, 9, '2025-08-06 16:49:02', '2025-08-06 16:49:02'),
(42, 'Heron Preston', 460.00, 'Square Sunglasses in Blue Acetate', 'thumb_68936bb076b72.avif', 5, 9, '2025-08-06 16:50:24', '2025-08-06 16:50:24'),
(43, 'World of Warcraft-Spectral Sight', 600.00, 'Square Sunglasses in Silver Metal', 'thumb_68936bf8b3db0.avif', 4, 9, '2025-08-06 16:51:36', '2025-08-06 16:51:36'),
(44, 'Marine Serre', 300.00, 'Wraparound Sunglasses in Black Acetate', 'thumb_6893717179dae.avif', 11, 9, '2025-08-06 17:14:57', '2025-08-06 17:14:57'),
(45, 'SANKUANZ', 400.00, 'Cat-eye Sunglasses in Gray Acetate', 'thumb_689371be94d8b.avif', 34, 9, '2025-08-06 17:16:14', '2025-08-06 17:16:14'),
(46, 'Alexander Wang', 300.00, 'Cat-eye Sunglasses in Clear Acetate', 'thumb_689372f30a936.avif', 23, 9, '2025-08-06 17:21:23', '2025-08-06 17:21:23'),
(47, 'Alexander Wang - Black', 300.00, 'Cat-eye Sunglasses in Black Acetate', 'thumb_68937369293a9.avif', 23, 8, '2025-08-06 17:23:21', '2025-08-06 17:23:21'),
(48, 'Ambush', 450.00, 'Wraparound Sunglasses in Orange Acetate', 'thumb_689375f64ff4b.avif', 12, 9, '2025-08-06 17:34:14', '2025-08-06 17:34:14'),
(49, 'Ambush - Blue', 450.00, 'Wraparound Sunglasses in Blue Acetate', 'thumb_6893765ae415d.avif', 12, 6, '2025-08-06 17:35:54', '2025-08-06 17:35:54'),
(50, 'Henrik Vibskov - Pencil Glasses Yellow Pen', 500.00, 'Round Sunglasses in Green Metal', 'thumb_689376e195744.avif', 5, 6, '2025-08-06 17:38:09', '2025-08-06 17:38:09'),
(51, 'Henrik Vibskov - Matches Glasses', 500.00, 'Round Sunglasses in Black Metal', 'thumb_6893772b2333a.avif', 5, 9, '2025-08-06 17:39:23', '2025-08-06 17:39:23'),
(52, 'Epic', 700.00, 'Modern square glasses in gold metal', 'thumb_689378196d5ba.avif', 34, 10, '2025-08-06 17:43:21', '2025-08-06 17:43:21'),
(53, 'Gauss', 123.00, 'Square Glasses in Black Acetate', 'thumb_6894d73698712.avif', 87, 8, '2025-08-07 18:41:26', '2025-08-07 18:41:26'),
(54, 'Karl', 80.00, 'Square Glasses in Gray Clear Acetate', 'thumb_6894d7e76b6c0.avif', 90, 8, '2025-08-07 18:44:23', '2025-08-07 18:44:23'),
(55, 'Beca', 50.00, 'Square Glasses in Black Mixed Materials', 'thumb_6894d88db93d0.avif', 100, 8, '2025-08-07 18:47:09', '2025-08-07 18:47:09'),
(56, 'Vene', 69.00, 'Square Glasses in Black Mixed Materials', 'thumb_6894d94e84b61.avif', 70, 8, '2025-08-07 18:50:22', '2025-08-07 18:50:22'),
(57, 'Milan', 70.00, 'Round Glasses in Black Acetate', 'thumb_6894d9abb8b38.avif', 34, 8, '2025-08-07 18:51:55', '2025-08-07 18:51:55'),
(58, 'Kro', 90.00, 'Square Glasses in Glossy Silver Metal', 'thumb_6894da36819cf.avif', 60, 10, '2025-08-07 18:54:14', '2025-08-07 18:54:14'),
(59, 'Gisele', 100.00, 'Modern cat-eye sunglasses in black acetate', 'thumb_6894dab5c7ec3.avif', 60, 8, '2025-08-07 18:56:21', '2025-08-07 18:56:21'),
(60, 'Duns', 100.00, 'Modern cat-eye sunglasses in black acetate', 'thumb_6894db0556262.avif', 60, 8, '2025-08-07 18:57:41', '2025-08-07 18:57:41'),
(61, 'Devon', 78.00, 'Modern cat-eye sunglasses in translucent brown acetate', 'thumb_6894dba420784.avif', 68, 6, '2025-08-07 19:00:20', '2025-08-07 19:00:20'),
(62, 'Solid Loop', 100.00, 'Sophisticated square sunglasses in pink mixed material', 'thumb_6894dc2637130.avif', 50, 6, '2025-08-07 19:02:30', '2025-08-07 19:02:30'),
(63, 'Nemesis', 120.00, 'Bold cat-eye sunglasses in translucent gray mixed material', 'thumb_6894dc7e2178b.avif', 40, 6, '2025-08-07 19:03:58', '2025-08-07 19:03:58'),
(64, 'Ninishe', 140.00, 'Curved oval sunglasses with a brown clear acetate frame', 'thumb_6894df68ab7e0.avif', 40, 6, '2025-08-07 19:16:24', '2025-08-07 19:16:24'),
(65, 'Glitz', 200.00, 'Oval sunglasses in silver metal, reminiscent of precious jewelry', 'thumb_6894e0ed0e932.avif', 30, 10, '2025-08-07 19:22:53', '2025-08-07 19:22:53'),
(66, 'Gleam', 230.00, 'Oval sunglasses in silver metal, reminiscent of precious jewelry', 'thumb_6894e14e143c0.avif', 30, 10, '2025-08-07 19:24:30', '2025-08-07 19:24:30'),
(67, 'Kiira', 300.00, 'Square sunglasses in silver metal, reminiscent of precious jewelry', 'thumb_6894e1b47ee1c.avif', 20, 10, '2025-08-07 19:26:12', '2025-08-07 19:26:12'),
(68, 'Briolette', 400.00, 'Oval sunglasses in silver metal, reminiscent of precious jewelry', 'thumb_6894e21332ee0.avif', 20, 10, '2025-08-07 19:27:47', '2025-08-07 19:27:47'),
(69, 'Bijou De', 500.00, 'Oval sunglasses in silver metal, reminiscent of precious jewelry', 'thumb_6894e26d80bd8.avif', 10, 10, '2025-08-07 19:29:17', '2025-08-07 19:29:17');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `product_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `image_url`, `product_id`) VALUES
(21, 'img_6892e90bba4ff.avif', 21),
(22, 'img_6892e9a86a516.avif', 22),
(24, 'img_6892edc9cb625.avif', 24),
(25, 'img_6892f17d4ecb3.avif', 25),
(26, 'img_6892f265c0acd.avif', 26),
(27, 'img_6892f329b1f15.avif', 27),
(28, 'img_6892f3f2a1516.avif', 28),
(29, 'img_6892f46737c78.avif', 29),
(30, 'img_6892f506b1de0.avif', 30),
(31, 'img_6892f76061def.avif', 31),
(32, 'img_6893323fc1d88.avif', 32),
(33, 'img_689332ab0e2c0.avif', 33),
(34, 'img_6893359c4faab.avif', 34),
(35, 'img_689335ea1dd96.avif', 35),
(36, 'img_6893368dc7a29.avif', 36),
(37, 'img_6893373519ca0.avif', 37),
(38, 'img_68936887558c9.avif', 38),
(39, 'img_689368ceeb395.avif', 39),
(40, 'img_68936960476f1.avif', 40),
(41, 'img_68936b5e98951.avif', 41),
(42, 'img_68936bb077c25.avif', 42),
(43, 'img_68936bf8b4ac8.avif', 43),
(44, 'img_689371717b57b.avif', 44),
(45, 'img_689371be964fd.avif', 45),
(46, 'img_689372f30bbdd.avif', 46),
(47, 'img_689373692a8a0.avif', 47),
(48, 'img_689375f650d5a.avif', 48),
(49, 'img_6893765ae4a26.avif', 49),
(50, 'img_689376e196443.avif', 50),
(51, 'img_6893772b23bf8.avif', 51),
(52, 'img_689378196e127.avif', 52),
(53, 'img_6894d73699522.avif', 53),
(54, 'img_6894d7e76c7d0.avif', 54),
(55, 'img_6894d88dbabe9.avif', 55),
(56, 'img_6894d94e85f1e.avif', 56),
(57, 'img_6894d9abb925f.avif', 57),
(58, 'img_6894da36823c4.avif', 58),
(59, 'img_6894dab5c8863.avif', 59),
(60, 'img_6894db0556f02.avif', 60),
(61, 'img_6894dba421493.avif', 61),
(62, 'img_6894dc2637f39.avif', 62),
(63, 'img_6894dc7e2208b.avif', 63),
(64, 'img_6894df68ac510.avif', 64),
(65, 'img_6894e0ed0fa29.avif', 65),
(66, 'img_6894e14e15fae.avif', 66),
(67, 'img_6894e1b47fd7d.avif', 67),
(68, 'img_6894e2133388c.avif', 68),
(69, 'img_6894e26d81616.avif', 69);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `address`) VALUES
(3, 'User', 'user@gmail.com', '01234565678', '$2y$10$MqpBJJHAuDZDcH0qiZvLuewGpBlG.T/TTXXkyo2agVA7/1bFqq7w.', 'user', 'HCM, Viet Nam'),
(4, 'Vy', 'admin@example.com', '01234565678', '$2y$10$5X6NPz7mYdAJVznkzC4FduGednMibqbE93JskYtHlvbY/X9XLPYGu', 'admin', NULL),
(5, 'User', 'mm@gmail.com', '1234565456', '$2y$10$0T1YJxueDPeWYCH8w5gy3.wwGLA4N9dFWRjWIr4a4Vh4KxWC34FLG', 'user', NULL),
(6, 'User2', 'User2@gmail.com', '09876543432', '$2y$10$dAjzro3TVNBb4OI89auVQuF3/J6T71PmaslHF0UmxbzaHnzkYPdIO', 'user', NULL),
(7, 'User', 'user1@gmail.com', '09876543432', '$2y$10$/usmBn92d0ZxFL8pzDBuEuJoqMR.wbX7myxS6yq/Z6nq7yrwX6UQC', 'user', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
