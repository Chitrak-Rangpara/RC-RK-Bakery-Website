-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 22, 2025 at 05:55 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rc_rk_bakery`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `created_at`) VALUES
(10, 5, 3, 2, '2025-08-31 04:55:47'),
(68, 12, 6, 1, '2025-09-17 17:23:55'),
(69, 12, 7, 1, '2025-09-17 17:23:56'),
(70, 12, 8, 1, '2025-09-17 17:23:58');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`) VALUES
(1, 'Breads', 'bread', '2025-08-30 16:08:19'),
(2, 'Pastries', 'pastry', '2025-08-30 16:08:19'),
(3, 'Cakes', 'cake', '2025-08-30 16:08:19'),
(4, 'Cookies', 'cookie', '2025-08-30 16:08:19'),
(5, 'Namkeens', 'namkeen', '2025-09-17 06:15:02');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `message`, `created_at`) VALUES
(1, 'Munir Shekh', 'munirshekh344@gmail.com', '8758608060', 'Hello, my dear friends Chitrak and Kevin. your bakery is amazing  and your service is impressive.', '2025-08-31 09:59:56');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `delivery_fee` decimal(10,2) DEFAULT 50.00,
  `status` enum('pending','confirmed','preparing','ready','delivered','cancelled') DEFAULT 'pending',
  `delivery_address` text DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `delivery_fee`, `status`, `delivery_address`, `phone`, `created_at`, `updated_at`) VALUES
(1, 2, 80.00, 50.00, 'delivered', 'lathi', '972452098h8', '2025-08-30 16:11:25', '2025-09-16 02:57:17'),
(2, 3, 550.00, 50.00, 'delivered', 'amreli', '972452098h8', '2025-08-30 16:20:09', '2025-09-07 04:13:48'),
(3, 6, 1130.00, 50.00, 'delivered', 'bus stand AT. Lathi, Amreli', '8758608060', '2025-08-31 05:05:57', '2025-08-31 05:08:43'),
(4, 6, 90.00, 50.00, 'delivered', 'Lathi bus stand, at Lathi, Amreli', '8758608060', '2025-08-31 05:22:13', '2025-08-31 05:23:34'),
(5, 6, 1395.00, 50.00, 'cancelled', 'kamani science collage, Lathi road, at Amreli.', '8758608060', '2025-08-31 09:45:36', '2025-08-31 09:51:21'),
(6, 6, 1455.00, 50.00, 'delivered', 'kamani science collage, Lathi road, at Amreli.', '8758608060', '2025-08-31 09:50:55', '2025-08-31 09:52:39'),
(7, 7, 1780.00, 50.00, 'delivered', 'lathi, amreli', '9408317699', '2025-09-08 02:07:53', '2025-09-08 02:09:25'),
(8, 8, 680.00, 50.00, 'delivered', 'jesar road G.E.B ,savarkundla', '7069689006', '2025-09-10 03:50:06', '2025-09-13 02:52:37'),
(9, 9, 1310.00, 50.00, 'delivered', 'amreli', '9924445022', '2025-09-10 04:52:02', '2025-09-16 02:57:02'),
(10, 8, 600.00, 50.00, 'delivered', 'amreli', '9924445022', '2025-09-10 05:17:02', '2025-09-16 02:56:56'),
(11, 10, 3350.00, 50.00, 'delivered', 'Home 4, SBI Bank, Chavand Get, At Lathi, District Amreli.', '8654239756', '2025-09-16 17:21:12', '2025-09-16 17:26:42'),
(12, 11, 1850.00, 50.00, 'confirmed', 'Home 4, HDFC Bank, South Bopal, At Ahmedabad', '972452098h8', '2025-09-16 18:21:56', '2025-09-16 18:46:43'),
(13, 10, 700.00, 50.00, 'pending', 'ahmedabad', '8758608060', '2025-09-17 02:46:44', '2025-09-17 02:46:44'),
(14, 10, 340.00, 50.00, 'ready', 'amreli', '9924445022', '2025-09-17 05:22:09', '2025-09-17 05:22:47'),
(15, 12, 1530.00, 50.00, 'pending', 'lathi', '9016911855', '2025-09-17 17:18:50', '2025-09-17 17:18:50'),
(16, 1, 500.00, 50.00, 'preparing', 'lathi gujrat', '9408317699', '2025-09-18 02:26:08', '2025-09-18 03:16:57'),
(17, 10, 60.00, 50.00, 'pending', 'main bazaar, damnagar', '9090909090', '2025-09-18 03:16:22', '2025-09-18 03:16:22');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 2, 1, 80.00),
(2, 2, 3, 1, 550.00),
(3, 3, 2, 1, 80.00),
(4, 3, 3, 1, 550.00),
(5, 3, 7, 1, 500.00),
(6, 4, 5, 1, 90.00),
(7, 5, 25, 1, 600.00),
(8, 5, 24, 1, 580.00),
(9, 5, 26, 1, 60.00),
(10, 5, 21, 1, 45.00),
(11, 5, 22, 1, 110.00),
(12, 6, 25, 1, 600.00),
(13, 6, 24, 1, 580.00),
(14, 6, 21, 1, 45.00),
(15, 6, 22, 1, 110.00),
(16, 6, 16, 1, 120.00),
(17, 7, 25, 2, 600.00),
(18, 7, 24, 1, 580.00),
(19, 8, 25, 1, 600.00),
(20, 8, 2, 1, 80.00),
(21, 9, 22, 1, 110.00),
(22, 9, 12, 1, 1200.00),
(23, 10, 25, 1, 600.00),
(24, 11, 23, 1, 460.00),
(25, 11, 16, 1, 120.00),
(26, 11, 15, 1, 140.00),
(27, 11, 24, 1, 580.00),
(28, 11, 3, 1, 550.00),
(29, 11, 8, 1, 300.00),
(30, 11, 12, 1, 1200.00),
(31, 12, 25, 1, 600.00),
(32, 12, 24, 1, 580.00),
(33, 12, 16, 1, 120.00),
(34, 12, 3, 1, 550.00),
(35, 13, 24, 1, 580.00),
(36, 13, 26, 2, 60.00),
(37, 14, 19, 1, 80.00),
(38, 14, 13, 1, 260.00),
(39, 15, 28, 1, 500.00),
(40, 15, 18, 1, 220.00),
(41, 15, 13, 1, 260.00),
(42, 15, 3, 1, 550.00),
(43, 16, 7, 1, 500.00),
(44, 17, 26, 1, 60.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `category_id`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Classic French Baguette', 'Traditional French-style baguette with crispy crust and soft interior', 70.00, 1, '68b33eb975921.jpg', 1, '2025-08-30 16:08:19', '2025-08-30 18:12:25'),
(2, 'Chocolate Croissant', 'Flaky croissant filled with rich dark chocolate', 80.00, 2, '68b340acb02d3.jpg', 1, '2025-08-30 16:08:19', '2025-08-30 18:19:24'),
(3, 'Red Velvet Cake (6-inch)', 'Moist red velvet cake with cream cheese frosting', 550.00, 3, '68b339cc7309c.jpg', 1, '2025-08-30 16:08:19', '2025-08-30 17:50:04'),
(4, 'Chocolate Chip Cookie', 'Classic cookie loaded with chocolate chips', 80.00, 4, '68b34260394e3.jpg', 1, '2025-08-30 16:08:19', '2025-08-31 09:12:23'),
(5, 'Whole Wheat Loaf', 'Healthy whole wheat bread perfect for sandwiches', 90.00, 1, '68b34311894cf.jpg', 1, '2025-08-30 16:08:19', '2025-08-30 18:29:37'),
(6, 'Almond Danish', 'Puff pastry filled with almond paste and sliced almonds', 100.00, 2, '68b3442609f57.jpg', 1, '2025-08-30 16:08:19', '2025-08-30 18:34:14'),
(7, 'Carrot Cake (6-inch)', 'Moist carrot cake with cream cheese frosting and walnuts', 500.00, 3, '68b345b535dbc.jpg', 1, '2025-08-30 16:08:19', '2025-08-30 18:40:53'),
(8, 'Macarons (6-pack)', 'Assorted French macarons in various flavors', 300.00, 2, '68b34644821c0.jpg', 1, '2025-08-30 16:08:19', '2025-08-30 18:43:16'),
(9, 'Sourdough Loaf', 'Artisan sourdough with perfect crust and tangy flavor', 120.00, 1, '68b346c9292d1.jpg', 1, '2025-08-30 16:08:19', '2025-08-30 18:45:29'),
(10, 'Eclair', 'Choux pastry filled with vanilla custard and chocolate glaze', 100.00, 2, '68b34741bd515.jpg', 1, '2025-08-30 16:08:19', '2025-08-30 18:58:56'),
(11, 'Oatmeal Raisin Cookie 200gm', 'Chewy oatmeal cookie with plump raisins', 120.00, 4, '68b34843cf7b5.jpg', 1, '2025-08-30 16:08:19', '2025-08-30 18:54:25'),
(12, 'Black Forest Cake (6-inch)', 'Chocolate cake with cherries and whipped cream', 1200.00, 3, '68b34992f1dcd.jpg', 1, '2025-08-30 16:08:19', '2025-08-31 03:30:45'),
(13, 'Butter Khari', 'A flaky, puff pastry biscuit with a rich, buttery flavor and a crisp, melt-in-your-mouth texture.', 260.00, 1, '68b334c235660.jpg', 1, '2025-08-30 16:26:07', '2025-08-30 17:28:34'),
(14, 'Nutty Buddy Cookies 200gm', 'A combination of crunchy, chocolate-covered, peanut butter cream-filled wafers or soft-baked peanut butter cookies with a chocolatey coating', 190.00, 4, '68b3ff6f07cb4.jpg', 1, '2025-08-31 07:53:19', '2025-08-31 07:53:19'),
(15, 'Nuts Mix Dry Fruit Cookies', 'Enjoy our Nuts Mix Dry Fruit Stick, featuring refined wheat flour, a medley of cashews, almonds, pistachios, and a touch of vanilla, offering a crunchy and flavorful snack', 140.00, 4, '68b40a7041f60.jpg', 1, '2025-08-31 08:40:16', '2025-08-31 08:40:16'),
(16, 'Strawberry Springroll Cookies', 'Indulge in our strawberry Springroll Cookies, crafted with refined wheat flour, coconut powder, and a swirl of mixed fruit jam, providing a delightful burst of flavor.', 120.00, 4, '68b40c4161963.jpg', 1, '2025-08-31 08:48:01', '2025-08-31 08:48:01'),
(17, 'Premium Fruit & Nut Biscuits', 'Indulge in our Premium Fruit & Nut Biscuits, a delightful snack infused with papaya cubes, cashews, and milk solids, perfect for any occasion.', 160.00, 4, '68b40de079f2a.jpg', 1, '2025-08-31 08:54:56', '2025-08-31 08:54:56'),
(18, 'Peanut Butter Cookies', 'Enjoy the rich flavor of peanuts in our Peanut Butter Cookies, crafted with refined wheat flour, oats, peanut butter, and chocolate chips for a delightful treat.', 220.00, 4, '68b40edad9d66.jpg', 1, '2025-08-31 08:59:06', '2025-08-31 08:59:06'),
(19, 'Burgar Bun 4pcs', 'Create mouthwatering burgers at home with our Burger Buns, a set of soft and sturdy buns, designed to hold all your favorite fillings and toppings.', 80.00, 1, '68b40fd59f7a8.jpg', 1, '2025-08-31 09:03:17', '2025-08-31 09:03:17'),
(20, 'Vanilla Cream Bun Cake', 'This fluffy, brioche-like bun is the perfect partner for a filling of velvety crème légère – vanilla pastry cream lightened with pillows of whipped cream.', 340.00, 3, '68b410b69a225.jpg', 1, '2025-08-31 09:07:02', '2025-08-31 09:07:02'),
(21, 'Vada Pav Bun 8pcs', '“Transport yourself to the streets of Mumbai with our Vada Pav Buns, a set of soft and pillowy buns, ideal for crafting delicious vada pav snacks at home.”.', 45.00, 1, '68b411c6b053e.jpg', 1, '2025-08-31 09:11:34', '2025-08-31 09:11:34'),
(22, 'Chocolate brownie Cookies', 'Classic and dark chocolate with high fiber cookies.', 110.00, 4, '68b4131e6feb1.jpg', 1, '2025-08-31 09:17:18', '2025-08-31 09:17:18'),
(23, 'Butter Scotch Cake 1kg', 'Indulge in nostalgia with our Butter Scotch Cake, featuring rich buttery sponge, caramel sauce, and crunchy toffee bits for a timeless treat.', 460.00, 3, '68b414fcc1bf2.jpg', 1, '2025-08-31 09:21:48', '2025-08-31 09:25:16'),
(24, 'Crunchy Fruit Cake', 'Elevate your celebrations with our Premium Fruit Cake, featuring a rich blend of soaked fruits and nuts, infused with warm spices for a festive delight.', 580.00, 3, '68b41656074e0.jpg', 1, '2025-08-31 09:31:02', '2025-09-16 17:08:22'),
(25, 'Choco Oreo Cake', 'A choco oreo cake flavored with melted chocolate, oreo biscuits, cocoa powder, or fresh milk.', 600.00, 3, '68b4181d3e4d7.jpg', 1, '2025-08-31 09:38:37', '2025-08-31 09:38:37'),
(26, 'Chocolate Pudding', 'Indulge in creamy bliss with our Chocolate Pudding, featuring velvety chocolate custard topped with a dollop of whipped cream for a comforting treat.', 60.00, 2, '68b418b73a426.jpg', 1, '2025-08-31 09:41:11', '2025-09-16 03:21:01'),
(28, 'chocolate cream khari', 'etc', 500.00, 1, '68ca447dd656a.jpg', 0, '2025-09-17 05:17:49', '2025-09-17 17:29:42'),
(29, 'GARLIC BHAKHARVADI', 'ETC', 440.00, 5, '68caf15e29d03.jpg', 1, '2025-09-17 17:35:26', '2025-09-17 17:35:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `verification_code` varchar(10) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `mobile`, `password`, `role`, `verification_code`, `is_verified`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@rcrkbakery.com', '8866013076', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, 1, '2025-08-30 16:08:19', '2025-09-18 02:59:35'),
(2, 'User', NULL, '9328258524', NULL, 'customer', NULL, 1, '2025-08-30 16:09:25', '2025-08-30 17:40:11'),
(3, 'User', NULL, '9785555888', NULL, 'customer', NULL, 1, '2025-08-30 16:19:32', '2025-08-30 16:19:43'),
(4, 'User', NULL, '8956485612', NULL, 'customer', NULL, 1, '2025-08-30 18:04:41', '2025-08-30 18:04:49'),
(5, 'User', NULL, '8954647852', NULL, 'customer', NULL, 1, '2025-08-31 04:55:20', '2025-08-31 04:55:33'),
(6, 'munirshekh344', 'munirshekh344@gmail.com', NULL, NULL, 'customer', NULL, 1, '2025-08-31 05:03:50', '2025-08-31 05:19:28'),
(7, 'User', NULL, '9408317699', NULL, 'customer', NULL, 1, '2025-09-08 02:06:34', '2025-09-08 02:06:44'),
(8, 'kevalsiddhpura', 'kevalsiddhpura@gmail.com', NULL, NULL, 'customer', NULL, 1, '2025-09-10 03:47:02', '2025-09-14 09:50:33'),
(9, 'viralbutani', 'viralbutani@gmail.com', NULL, NULL, 'customer', NULL, 1, '2025-09-10 04:50:12', '2025-09-18 02:28:00'),
(10, 'kevinrathod', 'kevinrathod@gmail.com', NULL, NULL, 'customer', NULL, 1, '2025-09-16 03:00:13', '2025-09-18 03:13:22'),
(11, 'rathodkvn25', 'rathodkvn25@gmail.com', NULL, NULL, 'customer', NULL, 1, '2025-09-16 18:15:56', '2025-09-16 18:16:49'),
(12, 'User', NULL, '9016911855', NULL, 'customer', NULL, 1, '2025-09-17 17:16:16', '2025-09-17 17:16:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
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
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `mobile` (`mobile`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
