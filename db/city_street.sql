-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 18, 2023 at 01:06 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `city_street`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `username`, `password`, `email`) VALUES
(1, 'Sayyam Afzal', 'admin', 'admin', 'buttsayyam630@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `banner`
--

CREATE TABLE `banner` (
  `id` int(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `heading` varchar(500) NOT NULL,
  `sub_heading` varchar(500) NOT NULL,
  `status` varchar(100) NOT NULL,
  `added_on` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `banner`
--

INSERT INTO `banner` (`id`, `image`, `heading`, `sub_heading`, `status`, `added_on`) VALUES
(6, 'banner.jpg', 'Welcome to City Street', 'Look Our New COLLECTION', '1', '2023-04-18 12:06:44');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `order_number` int(11) NOT NULL,
  `url` varchar(10) NOT NULL,
  `status` int(11) NOT NULL,
  `added_on` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `category`, `order_number`, `url`, `status`, `added_on`) VALUES
(2, 'Men\'s', 1, 'mens', 1, '2023-04-15 08:55:53'),
(3, 'Women\'s', 2, 'womens', 1, '2023-04-15 08:56:12'),
(4, 'Kid\'s', 3, 'kids', 1, '2023-04-15 08:56:20'),
(5, 'Other', 4, 'others', 1, '2023-04-15 08:56:28');

-- --------------------------------------------------------

--
-- Table structure for table `contact_info`
--

CREATE TABLE `contact_info` (
  `id` int(11) NOT NULL,
  `location` varchar(100) NOT NULL,
  `mobile` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `facebook_link` varchar(255) NOT NULL,
  `instagram_link` varchar(255) NOT NULL,
  `twitter_link` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_info`
--

INSERT INTO `contact_info` (`id`, `location`, `mobile`, `email`, `facebook_link`, `instagram_link`, `twitter_link`) VALUES
(1, 'Sargoudha Punjab Pakistan                                ', '+923434570572', 'Support24/7@example.com ', 'https://www.facebook.com/facebook/', 'https://www.instagram.com/instagram/?hl=en', 'https://twitter.com/Twitter?ref_src=twsrc%5Egoogle%7Ctwcamp%5Eserp%7Ctwgr%5Eauthor ');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int(11) NOT NULL,
  `name` varchar(40) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(200) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` varchar(200) NOT NULL,
  `added_on` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `name`, `mobile`, `email`, `subject`, `message`, `added_on`) VALUES
(2, 'Khawaja Muhammad Saad ', '0324 690 9380 ', 'saadbutt.bcs045@gmail.com', 'test subject', 'dfdf ', '2023-04-16 02:13:50 ');

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

CREATE TABLE `order_detail` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_detail_id` int(11) NOT NULL,
  `price` int(100) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `order_detail`
--

INSERT INTO `order_detail` (`id`, `order_id`, `product_detail_id`, `price`, `qty`) VALUES
(1, 1, 9, 1500, 1),
(2, 2, 11, 2500, 10);

-- --------------------------------------------------------

--
-- Table structure for table `order_master`
--

CREATE TABLE `order_master` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `mobile` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `total_price` float NOT NULL,
  `zipcode` varchar(10) NOT NULL,
  `payment_status` varchar(11) NOT NULL,
  `order_status` int(11) NOT NULL,
  `added_on` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `order_master`
--

INSERT INTO `order_master` (`id`, `user_id`, `name`, `email`, `mobile`, `address`, `total_price`, `zipcode`, `payment_status`, `order_status`, `added_on`) VALUES
(1, 35, 'Sayyam', ' buttsayyam630@gmail.com', '999 9999', 'test', 1500, '12', 'Pending', 2, '2023-04-18 03:43:03'),
(2, 37, 'Khawaja Muhammad Saad', ' saadbutt.bcs045@gmail.com', '0324 690 9380', 'Mohallah Mujahid Pura,Street no 25,Gujranwala', 25000, '50250', 'pending', 1, '2023-04-18 11:35:15');

-- --------------------------------------------------------

--
-- Table structure for table `order_status`
--

CREATE TABLE `order_status` (
  `id` int(11) NOT NULL,
  `order_status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `order_status`
--

INSERT INTO `order_status` (`id`, `order_status`) VALUES
(1, 'Pending'),
(2, 'Canceled'),
(3, 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `product` varchar(100) NOT NULL,
  `product_detail` text NOT NULL,
  `image` varchar(100) NOT NULL,
  `price` varchar(100) NOT NULL,
  `status` int(11) NOT NULL,
  `added_on` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `category_id`, `product`, `product_detail`, `image`, `price`, `status`, `added_on`) VALUES
(21, 2, 'Mens White Shirt Pure Cotton', 'Winter Pocket Zipper Jacket For Men/Stylish Zipper Pocket Style Jacket For Men/Upper For Men/Bomber Jacket For Men', 'white1.jpg', '2500', 1, '2023-04-18 12:32:53'),
(22, 2, 'Mens Black Shirt Pure Cotton', 'Winter Pocket Zipper Jacket For Men/Stylish Zipper Pocket Style Jacket For Men/Upper For Men/Bomber Jacket For Men', 'black2.jpg', '2500', 1, '2023-04-18 12:34:38'),
(23, 2, 'Mens Green Shirt Pure Cotton', 'Winter Pocket Zipper Jacket For Men/Stylish Zipper Pocket Style Jacket For Men/Upper For Men/Bomber Jacket For Men', 'green1.jpg', '2500', 1, '2023-04-18 12:35:50'),
(24, 2, 'Mens Brown Shirt Pure Cotton', 'Winter Pocket Zipper Jacket For Men/Stylish Zipper Pocket Style Jacket For Men/Upper For Men/Bomber Jacket For Men', 'brown1.jpg', '2500', 1, '2023-04-18 12:36:49'),
(25, 2, 'Mens Halfblue Shirt Pure Cotton', 'Winter Pocket Zipper Jacket For Men/Stylish Zipper Pocket Style Jacket For Men/Upper For Men/Bomber Jacket For Men', 'halfblue.jpg', '2500', 1, '2023-04-18 12:37:48'),
(26, 3, 'Baby Pink Shirt', 'Winter Pocket Zipper Jacket For Women/Stylish Zipper Pocket Style Jacket For Women/Upper For Women/Bomber Jacket For Women', 'babypinkgirl.jpg', '2500', 1, '2023-04-18 12:41:40');

-- --------------------------------------------------------

--
-- Table structure for table `product_cart`
--

CREATE TABLE `product_cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_detail_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `added_on` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_detail`
--

CREATE TABLE `product_detail` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `attribute` varchar(100) NOT NULL,
  `status` int(11) NOT NULL,
  `added_on` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `product_detail`
--

INSERT INTO `product_detail` (`id`, `product_id`, `attribute`, `status`, `added_on`) VALUES
(1, 13, 'Small', 1, '2023-04-14 12:12:19'),
(4, 6, 'Small', 1, '2023-04-14 12:14:18'),
(5, 14, 'Small', 1, '2023-04-14 12:25:25'),
(6, 13, 'Medium', 1, '2023-04-14 02:10:01'),
(7, 16, 'Full', 1, '2023-04-15 09:39:19'),
(8, 17, 'Small', 1, '2023-04-15 10:08:40'),
(9, 18, 'Small', 1, '2023-04-15 10:09:43'),
(10, 18, 'Medium', 1, '2023-04-15 10:09:43'),
(11, 19, 'Small', 1, '2023-04-17 12:15:11'),
(12, 19, 'Medium', 0, '2023-04-17 12:15:11'),
(13, 19, 'Large', 0, '2023-04-17 12:15:11'),
(14, 20, 'Small', 1, '2023-04-18 03:16:19'),
(15, 20, 'full', 1, '2023-04-18 03:22:49'),
(16, 21, 'Small', 1, '2023-04-18 12:32:53'),
(17, 21, 'Medium', 1, '2023-04-18 12:32:53'),
(18, 21, 'Large', 1, '2023-04-18 12:32:53'),
(19, 22, 'Small', 1, '2023-04-18 12:34:38'),
(20, 22, 'Medium', 1, '2023-04-18 12:34:38'),
(21, 22, 'Large', 1, '2023-04-18 12:34:38'),
(22, 23, 'Small', 1, '2023-04-18 12:35:50'),
(23, 23, 'Medium', 1, '2023-04-18 12:35:50'),
(24, 23, 'Large', 1, '2023-04-18 12:35:50'),
(25, 24, 'Small', 1, '2023-04-18 12:36:49'),
(26, 24, 'Medium', 1, '2023-04-18 12:36:49'),
(27, 24, 'Large', 1, '2023-04-18 12:36:49'),
(28, 25, 'Small', 1, '2023-04-18 12:37:48'),
(29, 25, 'Medium', 1, '2023-04-18 12:37:48'),
(30, 25, 'Large', 1, '2023-04-18 12:37:48'),
(31, 26, 'Small', 1, '2023-04-18 12:41:40'),
(32, 26, 'Medium', 1, '2023-04-18 12:41:40'),
(33, 26, 'Large', 1, '2023-04-18 12:41:40');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `password` varchar(100) NOT NULL,
  `status` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `added_on` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `mobile`, `password`, `status`, `token`, `added_on`) VALUES
(35, 'Sayyam', 'buttsayyam630@gmail.com', '999 9999', '$2y$10$K97dNsozGCyPhBlrBnENtOB9g.A2KAR/KfdNSWmflNOnWnShbYSC.', 1, '12a67a0371d713e97843c84977664721', '2023-03-24 02:30:12'),
(37, 'Muhammad Saad', 'saadbutt.bcs045@gmail.com', '0324 690 9380', '$2y$10$0783rS3NT9qchB1U0l8zlulh81eZ9Ca1T/R3rH5evrVYbQcDanAne', 1, '', '2023-04-18 12:19:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_info`
--
ALTER TABLE `contact_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_master`
--
ALTER TABLE `order_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_status`
--
ALTER TABLE `order_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_cart`
--
ALTER TABLE `product_cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_detail`
--
ALTER TABLE `product_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `banner`
--
ALTER TABLE `banner`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contact_info`
--
ALTER TABLE `contact_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_detail`
--
ALTER TABLE `order_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_master`
--
ALTER TABLE `order_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_status`
--
ALTER TABLE `order_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `product_cart`
--
ALTER TABLE `product_cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `product_detail`
--
ALTER TABLE `product_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
