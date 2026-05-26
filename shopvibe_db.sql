-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2026 at 09:17 AM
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
-- Database: `shopvibe_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `parent_id` int(11) DEFAULT 0,
  `product_category` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `product_category`, `image`, `created_at`) VALUES
(1, 'Men\'s Fashion', 'mens-fashion', 0, 'Fashion', 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=400', '2026-05-25 08:26:14'),
(2, 'Women\'s Fashion', 'womens-fashion', 0, 'Fashion', 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400', '2026-05-25 08:26:14'),
(3, 'Electronics', 'electronics', 0, 'Electronics', 'https://images.unsplash.com/photo-1498049794561-7780e7231661?w=400', '2026-05-25 08:26:14'),
(4, 'T-Shirts', 't-shirts', 1, 'Fashion', NULL, '2026-05-25 08:26:14'),
(5, 'Shirts', 'shirts', 1, 'Fashion', NULL, '2026-05-25 08:26:14'),
(6, 'Jeans', 'jeans', 1, 'Fashion', NULL, '2026-05-25 08:26:14'),
(7, 'Jackets', 'jackets', 1, 'Fashion', NULL, '2026-05-25 08:26:14'),
(8, 'Sneakers', 'sneakers', 1, 'Fashion', NULL, '2026-05-25 08:26:14'),
(9, 'Watches', 'watches', 1, 'Fashion', NULL, '2026-05-25 08:26:14'),
(10, 'Dresses', 'dresses', 2, 'Fashion', NULL, '2026-05-25 08:26:14'),
(11, 'Tops', 'tops', 2, 'Fashion', NULL, '2026-05-25 08:26:14'),
(12, 'Skirts', 'skirts', 2, 'Fashion', NULL, '2026-05-25 08:26:14'),
(13, 'Handbags', 'handbags', 2, 'Fashion', NULL, '2026-05-25 08:26:14'),
(14, 'Shoes', 'shoes', 2, 'Fashion', NULL, '2026-05-25 08:26:14'),
(15, 'Jewelry', 'jewelry', 2, 'Fashion', NULL, '2026-05-25 08:26:14'),
(16, 'Smartphones', 'smartphones', 3, 'Electronics', NULL, '2026-05-25 08:26:14'),
(17, 'Laptops', 'laptops', 3, 'Electronics', NULL, '2026-05-25 08:26:14'),
(18, 'Headphones', 'headphones', 3, 'Electronics', NULL, '2026-05-25 08:26:14'),
(19, 'Smartwatches', 'smartwatches', 3, 'Electronics', NULL, '2026-05-25 08:26:14'),
(20, 'Cameras', 'cameras', 3, 'Electronics', NULL, '2026-05-25 08:26:14'),
(21, 'Gaming', 'gaming', 3, 'Electronics', NULL, '2026-05-25 08:26:14');

-- --------------------------------------------------------

--
-- Table structure for table `category_banners`
--

CREATE TABLE `category_banners` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `image_url` varchar(500) NOT NULL,
  `button_text` varchar(100) DEFAULT 'Shop Now',
  `button_link` varchar(255) DEFAULT '#',
  `gradient_overlay` varchar(100) DEFAULT 'rgba(233,30,99,0.8),rgba(255,111,0,0.8)',
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category_banners`
--

INSERT INTO `category_banners` (`id`, `title`, `subtitle`, `image_url`, `button_text`, `button_link`, `gradient_overlay`, `display_order`, `is_active`, `created_at`) VALUES
(1, 'Women\'s Collection', 'New Arrivals', 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800&h=400&fit=crop', 'Shop Now', 'category.php?category=Women', 'rgba(233,30,99,0.8),rgba(255,111,0,0.8)', 1, 1, '2026-05-25 13:47:36'),
(2, 'Men\'s Essentials', 'Trending Now', 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&h=400&fit=crop', 'Explore', 'category.php?category=Men', 'rgba(26,26,46,0.9),rgba(22,33,62,0.8)', 2, 1, '2026-05-25 13:47:36');

-- --------------------------------------------------------

--
-- Table structure for table `daily_deals`
--

CREATE TABLE `daily_deals` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `deal_price` decimal(10,2) NOT NULL,
  `end_date` datetime NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `daily_deals`
--

INSERT INTO `daily_deals` (`id`, `product_id`, `deal_price`, `end_date`, `is_active`, `created_at`) VALUES
(1, 15, 122.00, '2026-05-28 15:15:00', 0, '2026-05-22 09:49:30'),
(2, 18, 65464.00, '2026-05-30 15:40:00', 1, '2026-05-22 10:10:20');

-- --------------------------------------------------------

--
-- Table structure for table `instagram_posts`
--

CREATE TABLE `instagram_posts` (
  `id` int(11) NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `post_url` varchar(500) DEFAULT NULL,
  `caption` text DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instagram_posts`
--

INSERT INTO `instagram_posts` (`id`, `image_url`, `post_url`, `caption`, `display_order`, `is_active`, `created_at`) VALUES
(1, 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400&h=400&fit=crop', 'https://instagram.com', 'New collection drop! 🔥', 1, 1, '2026-05-25 13:15:13'),
(2, 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=400&h=400&fit=crop', 'https://instagram.com', 'Summer vibes ☀️', 2, 1, '2026-05-25 13:15:13'),
(4, 'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=400&h=400&fit=crop', 'https://instagram.com', 'Style inspiration 💫', 4, 1, '2026-05-25 13:15:13'),
(5, 'https://images.unsplash.com/photo-1492707892479-7bc8d5a4ee93?w=400&h=400&fit=crop', 'https://instagram.com', 'Trending now 📈', 5, 1, '2026-05-25 13:15:13'),
(6, 'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=400&h=400&fit=crop', 'https://instagram.com', 'Must have! ✨', 6, 1, '2026-05-25 13:15:13');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`id`, `email`, `subscribed_at`, `is_active`) VALUES
(1, 'designerventure.vc@gmail.com', '2026-05-25 10:36:37', 1),
(2, 'kashif@bluconnet.com', '2026-05-25 10:42:58', 1),
(3, 'seo.bluconnet@gmail.com', '2026-05-25 10:50:03', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `status` enum('Pending','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price_at_purchase` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `stock` int(11) DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `colors` varchar(255) DEFAULT '#000,#e91e63,#2196f3'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `brand`, `price`, `old_price`, `image`, `category`, `description`, `stock`, `created_at`, `colors`) VALUES
(1, 'Classic Leather Jacket', 'Urban Edge', 189.99, 299.99, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&h=600&fit=crop', 'Fashion', 'Premium genuine leather jacket.', 10, '2026-05-11 10:25:12', '#000,#e91e63,#2196f3'),
(4, 'Floral Summer Dress', 'ZARA', 49.99, 89.99, 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=600&h=600&fit=crop', 'Fashion', 'Beautiful floral print summer dress perfect for casual outings', 10, '2026-05-12 06:43:33', '#ff6b9d,#ffeaa7,#fd79a8'),
(5, 'Women Denim Jacket', 'H&M', 59.99, 99.99, 'https://images.unsplash.com/photo-1523205771623-e0faa4d2813d?w=600&h=600&fit=crop', 'Fashion', 'Classic blue denim jacket for women', 10, '2026-05-12 06:43:33', '#74b9ff,#0984e3'),
(6, 'Women Handbag', 'GUESS', 79.99, 129.99, 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=600&h=600&fit=crop', 'Accessories', 'Stylish leather handbag with multiple compartments', 10, '2026-05-12 06:43:33', '#d63031,#e17055,#fdcb6e'),
(7, 'Running Shoes Women', 'NIKE', 89.99, 139.99, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=600&fit=crop', 'Fashion', 'Lightweight running shoes with air cushioning', 10, '2026-05-12 06:43:33', '#e84393,#fd79a8'),
(8, 'Men Casual Shirt', 'ZARA', 39.99, 69.99, 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=600&h=600&fit=crop', 'Fashion', 'Premium cotton casual shirt for men', 10, '2026-05-12 06:44:01', '#0984e3,#74b9ff,#dfe6e9'),
(9, 'Men Leather Jacket', 'ZARA', 129.99, 199.99, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&h=600&fit=crop', 'Fashion', 'Genuine leather jacket with modern fit', 10, '2026-05-12 06:44:01', '#2d3436,#636e72'),
(10, 'Men Watch', 'FOSSIL', 99.99, 159.99, 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=600&h=600&fit=crop', 'Accessories', 'Classic analog watch with leather strap', 10, '2026-05-12 06:44:01', '#2d3436,#b2bec3'),
(11, 'Men Sneakers', 'ADIDAS', 79.99, 119.99, 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600&h=600&fit=crop', 'Fashion', 'Comfortable sports sneakers for daily wear', 10, '2026-05-12 06:44:01', '#00b894,#55efc4'),
(12, 'Wireless Headphones', 'SONY', 149.99, 249.99, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&h=600&fit=crop', 'Electronics', 'Premium noise-cancelling wireless headphones', 10, '2026-05-12 06:44:42', '#2d3436,#636e72'),
(13, 'Smart Watch', 'APPLE', 299.99, 399.99, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&h=600&fit=crop', 'Electronics', 'Feature-rich smartwatch with health tracking', 10, '2026-05-12 06:44:42', '#dfe6e9,#b2bec3'),
(14, 'Laptop Stand', 'LOGITECH', 49.99, 79.99, 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=600&h=600&fit=crop', 'Electronics', 'Ergonomic aluminum laptop stand', 10, '2026-05-12 06:44:42', '#636e72,#2d3436'),
(15, 'Bluetooth Speaker', 'JBL', 69.99, 99.99, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=600&h=600&fit=crop', 'Electronics', 'Portable waterproof bluetooth speaker', 10, '2026-05-12 06:44:42', '#e17055,#d63031'),
(16, 'Table Lamp', 'IKEA', 34.99, 59.99, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=600&h=600&fit=crop', 'Home', 'Modern minimalist table lamp for bedroom', 10, '2026-05-12 06:45:08', '#fdcb6e,#f39c12'),
(18, 'Cushion Set', 'H&M HOME', 29.99, 49.99, 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=600&h=600&fit=crop', 'Home', 'Set of 4 decorative cushions', 10, '2026-05-12 06:45:08', '#fd79a8,#e84393,#a29bfe'),
(19, 'Plant Pot', 'IKEA', 19.99, 34.99, 'https://images.unsplash.com/photo-1485955900006-10f4d324d411?w=600&h=600&fit=crop', 'Home', 'Ceramic plant pot with drainage hole', 10, '2026-05-12 06:45:08', '#00b894,#55efc4'),
(20, 'Classic Sneakers', 'NIKE', 99.99, 149.99, 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600&h=600&fit=crop', 'Fashion', 'Classic white sneakers with logo', 10, '2026-05-12 06:45:33', '#d63031,#0984e3'),
(21, 'Formal Shoes', 'CLARKS', 89.99, 139.99, 'https://images.unsplash.com/photo-1614252369475-531eba835eb1?w=600&h=600&fit=crop', 'Fashion', 'Genuine leather formal shoes', 10, '2026-05-12 06:45:33', '#2d3436,#636e72');

-- --------------------------------------------------------

--
-- Table structure for table `product_variations`
--

CREATE TABLE `product_variations` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `color_name` varchar(50) DEFAULT NULL,
  `color_code` varchar(20) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_variations`
--

INSERT INTO `product_variations` (`id`, `product_id`, `color_name`, `color_code`, `image`) VALUES
(1, 1, 'Black', '#000000', 'asset/images/black-shoe.jpg'),
(2, 1, 'Pink', '#e91e63', 'asset/images/pink-shoe.jpg'),
(3, 1, 'Blue', '#2196f3', 'asset/images/blue-shoe.jpg'),
(7, 1, 'Black', '#000000', '../asset/images/jacket-black.jpg'),
(8, 1, 'Brown', '#795548', '../asset/images/jacket-brown.jpg'),
(9, 4, 'Pink', '#e91e63', '../asset/images/dress-pink.jpg'),
(10, 4, 'White', '#ffffff', '../asset/images/dress-white.jpg'),
(11, 5, 'Blue', '#2196f3', '../asset/images/denim-blue.jpg'),
(12, 5, 'Black', '#000000', '../asset/images/denim-black.jpg'),
(13, 6, 'Red', '#ff0000', '../asset/images/bag-red.jpg'),
(14, 6, 'Brown', '#795548', '../asset/images/bag-brown.jpg'),
(15, 7, 'Pink', '#e91e63', '../asset/images/shoe-pink.jpg'),
(16, 7, 'Black', '#000000', '../asset/images/shoe-black.jpg'),
(17, 8, 'White', '#ffffff', '../asset/images/shirt-white.jpg'),
(18, 8, 'Blue', '#2196f3', '../asset/images/shirt-blue.jpg'),
(19, 9, 'Black', '#000000', '../asset/images/leather-black.jpg'),
(20, 9, 'Brown', '#795548', '../asset/images/leather-brown.jpg'),
(21, 10, 'Black', '#000000', '../asset/images/watch-black.jpg'),
(22, 10, 'Silver', '#9e9e9e', '../asset/images/watch-silver.jpg'),
(23, 11, 'White', '#ffffff', '../asset/images/sneaker-white.jpg'),
(24, 11, 'Blue', '#2196f3', '../asset/images/sneaker-blue.jpg'),
(25, 12, 'Black', '#000000', '../asset/images/headphone-black.jpg'),
(26, 12, 'Blue', '#2196f3', '../asset/images/headphone-blue.jpg'),
(27, 13, 'Black', '#000000', '../asset/images/smartwatch-black.jpg'),
(28, 13, 'Red', '#ff0000', '../asset/images/smartwatch-red.jpg'),
(29, 14, 'Silver', '#9e9e9e', '../asset/images/laptopstand-silver.jpg'),
(30, 14, 'Black', '#000000', '../asset/images/laptopstand-black.jpg'),
(31, 15, 'Black', '#000000', '../asset/images/speaker-black.jpg'),
(32, 15, 'Red', '#ff0000', '../asset/images/speaker-red.jpg'),
(33, 16, 'Black', '#000000', '../asset/images/lamp-black.jpg'),
(34, 16, 'White', '#ffffff', '../asset/images/lamp-white.jpg'),
(35, 18, 'Blue', '#2196f3', '../asset/images/cushion-blue.jpg'),
(36, 18, 'Pink', '#e91e63', '../asset/images/cushion-pink.jpg'),
(37, 19, 'Green', '#4caf50', '../asset/images/pot-green.jpg'),
(38, 19, 'White', '#ffffff', '../asset/images/pot-white.jpg'),
(39, 20, 'Black', '#000000', '../asset/images/classicshoe-black.jpg'),
(40, 20, 'Blue', '#2196f3', '../asset/images/classicshoe-blue.jpg'),
(41, 21, 'Black', '#000000', '../asset/images/formal-black.jpg'),
(42, 21, 'Brown', '#795548', '../asset/images/formal-brown.jpg'),
(43, 1, 'Black', '#000000', 'https://picsum.photos/600?random=11'),
(44, 1, 'Brown', '#795548', 'https://picsum.photos/600?random=12'),
(45, 4, 'Pink', '#e91e63', 'https://picsum.photos/600?random=13'),
(46, 4, 'White', '#ffffff', 'https://picsum.photos/600?random=14'),
(47, 5, 'Blue', '#2196f3', 'https://picsum.photos/600?random=15'),
(48, 5, 'Black', '#000000', 'https://picsum.photos/600?random=16'),
(49, 6, 'Red', '#ff0000', 'https://picsum.photos/600?random=17'),
(50, 6, 'Brown', '#795548', 'https://picsum.photos/600?random=18'),
(51, 7, 'Pink', '#e91e63', 'https://picsum.photos/600?random=19'),
(52, 7, 'Black', '#000000', 'https://picsum.photos/600?random=20'),
(53, 8, 'White', '#ffffff', 'https://picsum.photos/600?random=21'),
(54, 8, 'Blue', '#2196f3', 'https://picsum.photos/600?random=22'),
(55, 9, 'Black', '#000000', 'https://picsum.photos/600?random=23'),
(56, 9, 'Brown', '#795548', 'https://picsum.photos/600?random=24'),
(57, 10, 'Black', '#000000', 'https://picsum.photos/600?random=25'),
(58, 10, 'Silver', '#9e9e9e', 'https://picsum.photos/600?random=26'),
(59, 11, 'White', '#ffffff', 'https://picsum.photos/600?random=27'),
(60, 11, 'Blue', '#2196f3', 'https://picsum.photos/600?random=28'),
(61, 12, 'Black', '#000000', 'https://picsum.photos/600?random=29'),
(62, 12, 'Blue', '#2196f3', 'https://picsum.photos/600?random=30'),
(63, 13, 'Black', '#000000', 'https://picsum.photos/600?random=31'),
(64, 13, 'Red', '#ff0000', 'https://picsum.photos/600?random=32'),
(65, 14, 'Silver', '#9e9e9e', 'https://picsum.photos/600?random=33'),
(66, 14, 'Black', '#000000', 'https://picsum.photos/600?random=34'),
(67, 15, 'Black', '#000000', 'https://picsum.photos/600?random=35'),
(68, 15, 'Red', '#ff0000', 'https://picsum.photos/600?random=36'),
(69, 16, 'Black', '#000000', 'https://picsum.photos/600?random=37'),
(70, 16, 'White', '#ffffff', 'https://picsum.photos/600?random=38'),
(71, 18, 'Blue', '#2196f3', 'https://picsum.photos/600?random=39'),
(72, 18, 'Pink', '#e91e63', 'https://picsum.photos/600?random=40'),
(73, 19, 'Green', '#4caf50', 'https://picsum.photos/600?random=41'),
(74, 19, 'White', '#ffffff', 'https://picsum.photos/600?random=42'),
(75, 20, 'Black', '#000000', 'https://picsum.photos/600?random=43'),
(76, 20, 'Blue', '#2196f3', 'https://picsum.photos/600?random=44'),
(77, 21, 'Black', '#000000', 'https://picsum.photos/600?random=45'),
(78, 21, 'Brown', '#795548', 'https://picsum.photos/600?random=46');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `rating` int(1) NOT NULL,
  `review_text` text NOT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `is_approved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `user_name`, `user_email`, `rating`, `review_text`, `is_verified`, `is_approved`, `created_at`) VALUES
(1, NULL, 1, 'Sarah Johnson', 'sarah@email.com', 5, 'Absolutely love the quality!', 1, 1, '2026-05-25 11:11:50'),
(2, NULL, 2, 'Michael Chen', 'michael@email.com', 5, 'Best online shopping experience!', 1, 1, '2026-05-25 11:11:50'),
(3, NULL, 3, 'Emma Williams', 'emma@email.com', 4, 'Highly recommend!', 1, 1, '2026-05-25 11:11:50'),
(5, NULL, 2, 'Michael Chen', 'michael@email.com', 5, 'Best online shopping experience!', 1, 1, '2026-05-25 11:18:14'),
(6, NULL, 3, 'Emma Williams', 'emma@email.com', 4, 'Highly recommend!', 1, 1, '2026-05-25 11:18:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Shubham Dey', 'shubhamsdey@gmail.com', '$2y$10$nE8hrmrWgVa2mYgrx8Avvuoq3B1rtNmN8bo.YwSvdScQXtuoOnBD6', '2026-05-12 12:04:30');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`, `added_at`) VALUES
(3, 1, 21, '2026-05-22 10:26:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category_banners`
--
ALTER TABLE `category_banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `daily_deals`
--
ALTER TABLE `daily_deals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `instagram_posts`
--
ALTER TABLE `instagram_posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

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
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_variations`
--
ALTER TABLE `product_variations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_wishlist` (`user_id`,`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `category_banners`
--
ALTER TABLE `category_banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `daily_deals`
--
ALTER TABLE `daily_deals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `instagram_posts`
--
ALTER TABLE `instagram_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `product_variations`
--
ALTER TABLE `product_variations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `product_variations`
--
ALTER TABLE `product_variations`
  ADD CONSTRAINT `product_variations_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
