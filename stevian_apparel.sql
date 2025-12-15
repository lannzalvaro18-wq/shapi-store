-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2025 at 04:42 PM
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
-- Database: `stevian_apparel`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`) VALUES
(1, 'T-Shirts', 'shirt1.jpg'),
(2, 'Polo Shirts', 'poloshirt1.jpg'),
(3, 'Jeans', 'jeans1.jpg'),
(4, 'Pants', 'pants1.jpg'),
(5, 'Hoodies', 'hoodie.jpg'),
(6, 'Suits', 'suit1.jpg'),
(7, 'Shorts', 'shorts1.jpg'),
(8, 'Dress Shirt', 'dress_shirt1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(50) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `name` varchar(255) NOT NULL,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_name`, `address`, `phone`, `total`, `order_date`, `created_at`, `name`, `total_price`) VALUES
(1, 'christian', 'manaoag', '0909', 450.00, '2025-12-08 05:09:20', '2025-12-08 05:14:44', '', 0.00),
(2, 'christian', 'manaoag', '0909', 2550.00, '2025-12-08 05:10:21', '2025-12-08 05:14:44', '', 0.00),
(3, '', 'manaoag', '123', 0.00, '2025-12-08 05:21:38', '2025-12-08 05:21:38', 'juev', 0.00),
(4, '', 'manaoag', '0909', 0.00, '2025-12-08 05:25:46', '2025-12-08 05:25:46', 'juev', 0.00),
(5, '', 'manaoag', '0909', 0.00, '2025-12-08 05:27:20', '2025-12-08 05:27:20', 'juev', 300.00),
(6, '', 'manaoag', '0909', 0.00, '2025-12-08 05:27:20', '2025-12-08 05:27:20', 'juev', 300.00),
(7, '', 'manaoag', '0909', 0.00, '2025-12-08 05:32:08', '2025-12-08 05:32:08', 'juev', 750.00),
(8, '', 'manaoag', '0909', 0.00, '2025-12-08 05:34:19', '2025-12-08 05:34:19', 'juev', 150.00);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `size` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_name`, `price`, `size`) VALUES
(1, 1, 'Khaki T-Shirt', 150.00, 'Small'),
(2, 1, 'Khaki T-Shirt', 150.00, 'Small'),
(3, 1, 'Khaki T-Shirt', 150.00, 'Small'),
(4, 2, 'Khaki T-Shirt', 150.00, 'Small'),
(5, 2, 'Khaki T-Shirt', 150.00, 'Small'),
(6, 2, 'Khaki T-Shirt', 150.00, 'Small'),
(7, 2, 'Khaki T-Shirt', 150.00, 'Small'),
(8, 2, 'Khaki T-Shirt', 150.00, 'Small'),
(9, 2, 'Khaki T-Shirt', 150.00, 'Small'),
(10, 2, 'Khaki T-Shirt', 150.00, 'Small'),
(11, 2, 'Khaki T-Shirt', 150.00, 'Small'),
(12, 2, 'Khaki T-Shirt', 150.00, 'Small'),
(13, 2, 'Gray T-Shirt', 200.00, 'Small'),
(14, 2, 'Gray T-Shirt', 200.00, 'Small'),
(15, 2, 'Gray T-Shirt', 200.00, 'Small'),
(16, 2, 'Gray T-Shirt', 200.00, 'Small'),
(17, 2, 'Gray T-Shirt', 200.00, 'Small'),
(18, 2, 'Gray T-Shirt', 200.00, 'Small'),
(19, 3, 'Gray T-Shirt', 200.00, 'Small'),
(20, 3, 'Basic T-Shirt', 120.00, 'Small'),
(21, 3, 'Khaki T-Shirt', 150.00, 'Small'),
(22, 3, 'Khaki T-Shirt', 150.00, 'Small'),
(23, 4, 'Khaki T-Shirt', 150.00, 'Small'),
(24, 4, 'Khaki T-Shirt', 150.00, 'Small'),
(25, 4, 'Khaki T-Shirt', 150.00, 'Small'),
(26, 4, 'Khaki T-Shirt', 150.00, 'Small'),
(27, 4, 'Khaki T-Shirt', 150.00, 'Small'),
(28, 4, 'Khaki T-Shirt', 150.00, 'Small'),
(29, 6, 'Khaki T-Shirt', 150.00, 'Small'),
(30, 6, 'Khaki T-Shirt', 150.00, 'Small'),
(31, 7, 'Khaki T-Shirt', 150.00, 'Small'),
(32, 7, 'Khaki T-Shirt', 150.00, 'Small'),
(33, 7, 'Khaki T-Shirt', 150.00, 'Small'),
(34, 7, 'Khaki T-Shirt', 150.00, 'Small'),
(35, 7, 'Khaki T-Shirt', 150.00, 'Small'),
(36, 8, 'Khaki T-Shirt', 150.00, 'Small');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `size` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `price`, `image`, `size`, `description`) VALUES
(1, 1, 'Khaki T-Shirt', 150.00, 'shirt2.jpg', 'S,M,L,XL', 'Lightweight T-shirt'),
(2, 1, 'Gray T-Shirt', 200.00, 'shirt3.jpg', 'S,M,L,XL', 'Soft and comfortable'),
(3, 2, 'White Polo Shirt', 300.00, 'poloshirt1.jpg', 'S,M,L,XL', 'Classic polo style'),
(4, 5, 'Navy Blue Hoodie', 600.00, 'hoodie.jpg', 'M,L,XL', 'Warm and comfortable'),
(5, 6, 'Formal Suit', 2500.00, 'suit1.jpg', 'M,L,XL', 'Premium office suit');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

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
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
