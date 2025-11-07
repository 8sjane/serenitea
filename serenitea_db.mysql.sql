-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 07, 2025 at 07:51 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `serenitea_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `product` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `payment_method` varchar(100) DEFAULT NULL,
  `delivery_option` varchar(100) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(100) NOT NULL,
  `prod` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `username`, `fullname`, `address`, `payment_method`, `delivery_option`, `total_amount`, `order_date`, `status`, `prod`, `qty`, `price`) VALUES
(1, 'jeyn', 'jhane d', 'cabiraoan', 'Cash on Delivery', 'Delivery', 120.00, '2025-11-05 05:40:37', 'Completed', 0, 0, 0),
(7, 'jeyn', 'jhane d', 'cabiraoan', 'Cash on Delivery', 'Pickup', 240.00, '2025-11-05 13:31:38', 'Completed', 0, 0, 0),
(8, 'jeyn', 'jhane d', 'cabiraoan', 'Cash on Delivery', 'Delivery', 130.00, '2025-11-06 01:49:03', '', 0, 0, 0),
(9, 'jeyn', 'jhane d', 'cabiraoan', 'Cash on Delivery', 'Pickup', 130.00, '2025-11-06 02:20:02', '', 0, 0, 0),
(10, 'jeyn', 'jhane d', 'cabiraoan', 'Cash on Delivery', 'Pickup', 130.00, '2025-11-06 02:27:44', '', 0, 0, 0),
(12, 'jeyn', 'jhane d', 'cabiraoan', 'Cash on Delivery', 'Pickup', 130.00, '2025-11-06 02:42:33', 'Completed', 0, 0, 0),
(14, 'jeyn', 'jhane d', 'cabiraoan', 'Cash on Delivery', 'Pickup', 100.00, '2025-11-06 04:15:03', 'Cancelled', 0, 0, 0),
(15, 'jeyn', 'jhane d', 'cabiraoan', 'Cash on Delivery', 'Pickup', 130.00, '2025-11-06 04:21:17', 'Cancelled', 0, 0, 0),
(17, 'j', 'jhane d', 'gonzaga', 'Cash on Delivery', 'Delivery', 300.00, '2025-11-07 03:53:18', 'Cancelled', 0, 0, 0),
(19, 'j', 'jhane d', 'gonzaga', 'Cash on Delivery', 'Pickup', 200.00, '2025-11-07 04:15:35', 'Pending', 0, 0, 0),
(20, 'j', 'jhane d', 'gonzaga', 'Cash on Delivery', 'Pickup', 200.00, '2025-11-07 04:16:12', 'Pending', 0, 0, 0),
(21, 'j', 'jhane d', 'gonzaga', 'Cash on Delivery', 'Pickup', 200.00, '2025-11-07 04:27:07', 'Pending', 0, 0, 0),
(22, 'j', 'jhane d', 'gonzaga', 'Cash on Delivery', 'Pickup', 100.00, '2025-11-07 04:31:47', 'Pending', 0, 0, 0),
(23, 'j', 'jhane d', 'gonzaga', 'Cash on Delivery', 'Pickup', 200.00, '2025-11-07 04:40:36', 'Pending', 0, 0, 0),
(25, 'jeynd', 'jhane', 'gonzaga\r\n', 'Cash on Delivery', 'Pickup', 300.00, '2025-11-07 06:25:06', 'Out for Delivery', 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `images` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_name`, `quantity`, `price`, `subtotal`, `images`) VALUES
(1, 25, 'strawberry matcha', 3, 100.00, 300.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `receipts`
--

CREATE TABLE `receipts` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `order_id` int(11) NOT NULL,
  `saved_at` datetime DEFAULT current_timestamp(),
  `receipt_content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `receipts`
--

INSERT INTO `receipts` (`id`, `username`, `order_id`, `saved_at`, `receipt_content`) VALUES
(1, 'jeynd', 24, '2025-11-07 06:55:49', '{\"id\":\"24\",\"username\":\"jeynd\",\"fullname\":\"jhane\",\"address\":\"gonzaga\r\n\",\"payment_method\":\"Cash on Delivery\",\"delivery_option\":\"Pickup\",\"total_amount\":\"100.00\",\"order_date\":\"2025-11-07 13:35:50\",\"status\":\"Cancelled\",\"prod\":\"0\",\"qty\":\"0\",\"price\":\"0\"}');

-- --------------------------------------------------------

--
-- Table structure for table `store_status`
--

CREATE TABLE `store_status` (
  `id` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `store_status`
--

INSERT INTO `store_status` (`id`, `status`, `updated_at`) VALUES
(1, 'Open', '2025-11-07 14:10:30');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `fullname` varchar(200) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` int(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `fullname`, `username`, `email`, `password`, `phone`, `created_at`, `status`) VALUES
(1, '', 'jhane', 'jhane@gmail.com', '$2y$10$UYXTEZsBTBgHiX4GY2vngepeqqJOHIFh8QTOXWgesU9P7vTWneXai', 0, '2025-11-07 05:16:23', ''),
(2, 'jhane daalmaceda', 'jeynd', 'jeynd@gmail.com', '$2y$10$e./QdWvLpD.Lg1MfAR5bnuoa7hvHxrjXUKHDg3BtMRawB0ulQmVjq', 0, '2025-11-07 05:35:01', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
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
-- Indexes for table `receipts`
--
ALTER TABLE `receipts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `store_status`
--
ALTER TABLE `store_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `receipts`
--
ALTER TABLE `receipts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
