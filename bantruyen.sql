-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 06, 2026 at 10:05 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bantruyen`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

DROP TABLE IF EXISTS `addresses`;
CREATE TABLE IF NOT EXISTS `addresses` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `full_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `district` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ward` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `zip_code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `addresses_user_id_foreign` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `full_name`, `phone`, `address`, `city`, `district`, `ward`, `zip_code`, `is_default`, `created_at`, `updated_at`) VALUES
(4, 2, 'Nguyễn Thành Khải', '0123456789', '180 Cao Lỗ', 'HCM', 'Quận 8', 'Chánh Hưng', NULL, 0, '2025-12-25 11:20:11', '2025-12-25 11:20:11');

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

DROP TABLE IF EXISTS `authors`;
CREATE TABLE IF NOT EXISTS `authors` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `authors_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `authors`
--

INSERT INTO `authors` (`id`, `name`, `slug`, `bio`, `created_at`, `updated_at`) VALUES
(1, 'Fujiko F. Fujio', 'fujiko-f-fujio', 'Fujiko F. Fujio (1933-1996) là bút danh của Hiroshi Fujimoto, một họa sĩ truyện tranh Nhật Bản nổi tiếng với tác phẩm Doraemon...', NULL, NULL),
(2, 'Akira Toriyama', 'akira-toriyama', 'Toriyama Akira là một họa sĩ và tác giả truyện tranh người Nhật Bản, nổi tiếng với tác phẩm Dr. Slump và Dragon Ball', NULL, '2025-12-01 20:53:26'),
(4, 'Oda Eiichiro', 'oda-eiichiro', 'Oda là một trong những tác giả truyện hư cấu bán chạy nhất lịch sử. Độ nổi tiếng của tác phẩm khiến cho Oda được ghi danh là một trong những họa sĩ làm thay đổi lịch sử manga', '2025-12-01 20:54:11', '2025-12-01 20:54:11');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
CREATE TABLE IF NOT EXISTS `carts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `carts_user_id_foreign` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 2, '2025-12-25 08:39:21', '2025-12-25 08:39:21');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
CREATE TABLE IF NOT EXISTS `cart_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `cart_id` bigint UNSIGNED NOT NULL,
  `comic_id` bigint UNSIGNED NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cart_items_cart_id_foreign` (`cart_id`),
  KEY `cart_items_comic_id_foreign` (`comic_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Phiêu lưu', 'phieu-luu', 'Truyện về các cuộc phiêu lưu, mạo hiểm', NULL, NULL),
(2, 'Thiếu nhi', 'thieu-nhi', 'Tuyển tập các truyện tranh dành cho lứa tuổi thiếu nhi với nội dung trong sáng, giáo dục', NULL, NULL),
(3, 'Romance', 'romance', 'Thể loại tình cảm lãng mạn', NULL, NULL),
(4, 'Trinh thám', 'trinh-tham', 'Thể loại truyện điều tra, phá án, suy luận', NULL, NULL),
(5, 'Kinh dị', 'kinh-di', 'Truyện có nội dung đáng sợ, kinh dị, yếu tố ghê rợn', NULL, '2025-12-02 16:15:36');

-- --------------------------------------------------------

--
-- Table structure for table `comics`
--

DROP TABLE IF EXISTS `comics`;
CREATE TABLE IF NOT EXISTS `comics` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `author_id` bigint UNSIGNED DEFAULT NULL,
  `publisher_id` bigint UNSIGNED DEFAULT NULL,
  `format` enum('physical','digital') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'physical',
  `status` enum('in_stock','out_of_stock','pre_order') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'in_stock',
  `stock_quantity` int NOT NULL DEFAULT '0',
  `pages` int DEFAULT NULL,
  `publish_date` date DEFAULT NULL,
  `isbn` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `cover_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `weight` decimal(8,2) DEFAULT NULL,
  `dimensions` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `comics_slug_unique` (`slug`),
  KEY `comics_author_id_foreign` (`author_id`),
  KEY `comics_publisher_id_foreign` (`publisher_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comics`
--

INSERT INTO `comics` (`id`, `title`, `slug`, `author_id`, `publisher_id`, `format`, `status`, `stock_quantity`, `pages`, `publish_date`, `isbn`, `description`, `cover_image`, `price`, `weight`, `dimensions`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Doraemon Tập 1', 'doraemon-tap-1', 1, 1, 'physical', 'in_stock', 50, 180, '2023-05-15', '978-604-2-12345-6', 'Câu chuyện về chú mèo máy đến từ tương lai', 'uploads/comics/AwA28wpL1y5pFSNO8gcN6MAydq0A5t4JqMp8iGpP.png', 25000.00, 200.00, NULL, 1, NULL, '2025-12-05 03:33:15'),
(2, 'Doraemon Tập 2', 'doraemon-tap-2', 1, 1, 'physical', 'in_stock', 50, 180, '2023-05-15', '978-604-2-12345-5', 'Câu chuyện về chú mèo máy đến từ tương lai', 'uploads/comics/8G1n8blx2oFEz26BGcMnu88CCW11f244dFz0kORQ.png', 25000.00, 200.00, NULL, 1, NULL, '2025-12-05 03:33:05'),
(6, 'Doraemon Tập 3', 'doraemon-tap-3', 1, 1, 'physical', 'in_stock', 50, 180, NULL, NULL, 'Chú mèo máy đến từ tương lai', 'uploads/comics/5IAAsKgFfb8gmARMNN3lBYAVhjXpiVRA0JMkZ4UP.png', 25000.00, NULL, NULL, 1, '2025-12-02 21:12:37', '2025-12-11 21:32:32'),
(7, 'Doraemon Tập 4', 'doraemon-tap-4', 1, 1, 'physical', 'in_stock', 50, 180, NULL, NULL, 'Chú mèo máy đến từ tương lai', 'uploads/comics/RALEPp73ZRH8CtnEpb9xDmSxfnim53DqtiKUxL34.png', 25000.00, NULL, NULL, 1, '2025-12-02 21:15:27', '2025-12-11 21:32:24'),
(8, 'Doraemon Tập 5', 'doraemon-tap-5', 1, 1, 'physical', 'in_stock', 50, 180, NULL, NULL, NULL, 'uploads/comics/sqJA9FcfH99iV5Yd5XFOGg4Qwg2xj7GkJivjuzap.png', 25000.00, NULL, NULL, 1, '2025-12-02 21:16:07', '2025-12-11 21:37:40'),
(9, 'Bảy viên ngọc rồng 1', 'bay-vien-ngoc-rong', 2, 1, 'physical', 'in_stock', 50, 180, NULL, NULL, 'Cuộc phiêu lưu đi tìm 7 viên ngọc rồng', 'uploads/comics/sx68CELCPbld8QQ0qGPAnQgS470fmF3BEkIvErB8.png', 35000.00, NULL, NULL, 1, '2025-12-11 21:30:40', '2026-01-04 18:23:52'),
(10, 'One Piece 1', 'one-piece-1', 4, 1, 'physical', 'in_stock', 50, 180, NULL, NULL, 'Cuộc phiêu lưu trên biển của thời đại hải tặc', 'uploads/comics/vIMEVavOyPZ3NgnxHamF30xXmWLKjlXeR2sTcBVm.png', 30000.00, NULL, NULL, 1, '2025-12-11 21:36:22', '2026-01-04 18:23:41'),
(11, 'One Piece 2', 'one-piece-2', 4, 1, 'physical', 'in_stock', 50, 180, NULL, NULL, 'Cuộc phiêu lưu trên biển của thời đại hải tặc', 'uploads/comics/LYppxHabW5YWlKWLvqMIKliAwBwq2bz4NTB87ANR.png', 30000.00, NULL, NULL, 1, '2025-12-11 21:39:13', '2026-01-04 18:23:24'),
(13, 'One Piece 3', 'one-piece-tap-3', 4, 1, 'physical', 'in_stock', 50, NULL, NULL, NULL, 'Cuộc phiêu lưu của thời đại hải tặc', 'uploads/comics/GMmoELw2rsrN1XvHUCDwI5aCVADLUCyFEQJKaLHT.png', 30000.00, NULL, NULL, 1, '2026-01-05 02:16:48', '2026-01-05 02:25:02'),
(16, 'One Piece 4', 'one-piece-4', 4, 1, 'physical', 'in_stock', 30, NULL, NULL, NULL, 'Cuộc phiêu lưu của thời đại hải tặc', 'uploads/comics/CNTgofLvFeuuonMT3WLjBzIbu3HQwOwHbDvfTO8S.png', 30000.00, NULL, NULL, 1, '2026-01-05 02:34:58', '2026-01-05 02:34:58');

-- --------------------------------------------------------

--
-- Table structure for table `comic_category`
--

DROP TABLE IF EXISTS `comic_category`;
CREATE TABLE IF NOT EXISTS `comic_category` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `comic_id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comic_category_comic_id_foreign` (`comic_id`),
  KEY `comic_category_category_id_foreign` (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comic_category`
--

INSERT INTO `comic_category` (`id`, `comic_id`, `category_id`, `created_at`, `updated_at`) VALUES
(1, 1, 2, NULL, NULL),
(2, 2, 2, NULL, NULL),
(7, 6, 2, NULL, NULL),
(8, 7, 2, NULL, NULL),
(9, 8, 2, NULL, NULL),
(10, 9, 1, NULL, NULL),
(11, 9, 2, NULL, NULL),
(12, 10, 1, NULL, NULL),
(13, 11, 1, NULL, NULL),
(15, 13, 1, NULL, NULL),
(18, 16, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `comic_discount`
--

DROP TABLE IF EXISTS `comic_discount`;
CREATE TABLE IF NOT EXISTS `comic_discount` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `comic_id` bigint UNSIGNED NOT NULL,
  `discount_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comic_discount_comic_id_foreign` (`comic_id`),
  KEY `comic_discount_discount_id_foreign` (`discount_id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comic_discount`
--

INSERT INTO `comic_discount` (`id`, `comic_id`, `discount_id`, `created_at`, `updated_at`) VALUES
(29, 16, 2, NULL, NULL),
(30, 13, 8, NULL, NULL),
(31, 11, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `discounts`
--

DROP TABLE IF EXISTS `discounts`;
CREATE TABLE IF NOT EXISTS `discounts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('percentage','fixed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'percentage',
  `value` decimal(10,2) NOT NULL,
  `min_order_value` decimal(10,2) DEFAULT NULL,
  `usage_limit` int DEFAULT NULL,
  `used_count` int NOT NULL DEFAULT '0',
  `start_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `end_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `discounts_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `discounts`
--

INSERT INTO `discounts` (`id`, `name`, `code`, `type`, `value`, `min_order_value`, `usage_limit`, `used_count`, `start_date`, `end_date`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Giảm 25% truyện hot', NULL, 'percentage', 25.00, NULL, NULL, 0, '2025-11-29 17:00:00', '2026-03-30 17:00:00', 1, '2025-11-30 16:41:49', '2026-01-04 18:09:43'),
(2, 'Giảm 10K đơn bất kỳ', NULL, 'fixed', 10000.00, NULL, NULL, 0, '2025-11-29 17:00:00', '2026-03-30 17:00:00', 1, '2025-11-30 16:41:49', '2026-01-04 18:22:27'),
(8, 'Giảm 15k', NULL, 'fixed', 15000.00, NULL, NULL, 0, '2025-12-01 17:00:00', '2026-02-28 17:00:00', 1, '2025-12-02 19:18:38', '2026-01-04 18:09:30');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2025_11_29_204122_create_users_table', 1),
(2, '2025_11_29_204141_create_categories_table', 1),
(3, '2025_11_29_204203_create_authors_table', 1),
(4, '2025_11_29_204246_create_publishers_table', 1),
(5, '2025_11_29_204302_create_comics_table', 1),
(6, '2025_11_29_204434_create_comic_category_table', 1),
(7, '2025_11_29_204453_create_addresses_table', 1),
(8, '2025_11_29_204537_create_shipping_methods_table', 1),
(9, '2025_11_29_204551_create_carts_table', 1),
(10, '2025_11_29_204604_create_cart_items_table', 1),
(11, '2025_11_29_204615_create_orders_table', 1),
(12, '2025_11_29_204629_create_order_items_table', 1),
(13, '2025_11_29_204644_create_payments_table', 1),
(14, '2025_11_29_204730_create_reviews_table', 1),
(15, '2025_11_29_204746_create_wishlists_table', 1),
(16, '2025_11_29_204803_create_discounts_table', 1),
(17, '2025_11_29_204843_create_comic_discount_table', 1),
(18, '2025_12_01_032450_add_remember_token_to_users_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `address_id` bigint UNSIGNED NOT NULL,
  `shipping_method_id` bigint UNSIGNED DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `shipping_cost` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_price` decimal(12,2) NOT NULL,
  `payment_method` enum('momo','vnpay','cod') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cod',
  `status` enum('pending','confirmed','shipping','delivered','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `tracking_number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_code_unique` (`order_code`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_address_id_foreign` (`address_id`),
  KEY `orders_shipping_method_id_foreign` (`shipping_method_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `address_id`, `shipping_method_id`, `subtotal`, `shipping_cost`, `total_price`, `payment_method`, `status`, `tracking_number`, `notes`, `created_at`, `updated_at`) VALUES
(3, 'OD20251225stMwDK', 2, 4, NULL, 50000.00, 0.00, 50000.00, 'cod', 'cancelled', NULL, NULL, '2025-12-25 12:31:20', '2025-12-25 12:58:51'),
(4, 'OD20251225PLYfxZ', 2, 4, NULL, 25000.00, 0.00, 25000.00, 'cod', 'confirmed', NULL, NULL, '2025-12-25 12:37:04', '2026-01-05 02:13:10'),
(7, 'OD20251225G1FIKh', 2, 4, NULL, 45000.00, 0.00, 45000.00, 'cod', 'cancelled', NULL, NULL, '2025-12-25 13:22:55', '2025-12-25 21:22:25'),
(8, 'OD20260105gFbWbz', 2, 4, NULL, 60000.00, 0.00, 60000.00, 'cod', 'pending', NULL, NULL, '2026-01-05 02:13:50', '2026-01-05 02:13:50');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` bigint UNSIGNED NOT NULL,
  `comic_id` bigint UNSIGNED NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_comic_id_foreign` (`comic_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `comic_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(2, 3, 1, 2, 25000.00, '2025-12-25 12:31:20', '2025-12-25 12:31:20'),
(3, 4, 11, 1, 25000.00, '2025-12-25 12:37:04', '2025-12-25 12:37:04'),
(6, 7, 1, 2, 10000.00, '2025-12-25 13:22:55', '2025-12-25 13:22:55'),
(7, 7, 10, 1, 25000.00, '2025-12-25 13:22:55', '2025-12-25 13:22:55'),
(8, 8, 9, 1, 35000.00, '2026-01-05 02:13:50', '2026-01-05 02:13:50'),
(9, 8, 1, 1, 25000.00, '2026-01-05 02:13:50', '2026-01-05 02:13:50');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` bigint UNSIGNED NOT NULL,
  `payment_method` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` enum('pending','success','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_order_id_foreign` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `publishers`
--

DROP TABLE IF EXISTS `publishers`;
CREATE TABLE IF NOT EXISTS `publishers` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `publishers_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `publishers`
--

INSERT INTO `publishers` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Kim Đồng', 'kim-dong', NULL, NULL),
(2, 'Nhà Xuất Bản Trẻ', 'nha-xuat-ban-tre', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `comic_id` bigint UNSIGNED NOT NULL,
  `rating` int NOT NULL DEFAULT '5',
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_user_id_foreign` (`user_id`),
  KEY `reviews_comic_id_foreign` (`comic_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `comic_id`, `rating`, `comment`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 5, 'hay', '2025-12-07 19:55:05', '2025-12-07 19:55:05'),
(9, 2, 1, 5, 'Hay', '2025-12-08 18:04:50', '2025-12-08 18:04:50'),
(10, 2, 11, 4, 'Cũng hay', '2025-12-11 21:57:50', '2025-12-11 21:57:50');

-- --------------------------------------------------------

--
-- Table structure for table `shipping_methods`
--

DROP TABLE IF EXISTS `shipping_methods`;
CREATE TABLE IF NOT EXISTS `shipping_methods` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cost` decimal(10,2) NOT NULL,
  `estimated_days` int NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `role` enum('user','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `remember_token`, `phone`, `address`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Thanh Sơn', 'son@gmail.com', '$2y$12$QZbrLcXMXryj9/IyyFxv..Ku6KVcmveXnrh7wqa7YhAFm01DDUfeW', NULL, NULL, NULL, 'admin', '2025-11-30 19:40:20', '2025-11-30 19:40:20'),
(2, 'Thành Khải', 'khai@gmail.com', '$2y$12$9z0bjMztfSq6xXqXk24qNOmi1l44uj.iblLoVCSxC12CNVU6Gr36y', NULL, '0123456789', '180 Cao lỗ', 'user', '2025-11-30 20:13:01', '2025-12-11 23:18:24');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
CREATE TABLE IF NOT EXISTS `wishlists` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `comic_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `wishlists_user_id_foreign` (`user_id`),
  KEY `wishlists_comic_id_foreign` (`comic_id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `comic_id`, `created_at`, `updated_at`) VALUES
(23, 2, 9, '2025-12-25 21:45:17', '2025-12-25 21:45:17');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_comic_id_foreign` FOREIGN KEY (`comic_id`) REFERENCES `comics` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comics`
--
ALTER TABLE `comics`
  ADD CONSTRAINT `comics_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `authors` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `comics_publisher_id_foreign` FOREIGN KEY (`publisher_id`) REFERENCES `publishers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `comic_category`
--
ALTER TABLE `comic_category`
  ADD CONSTRAINT `comic_category_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comic_category_comic_id_foreign` FOREIGN KEY (`comic_id`) REFERENCES `comics` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comic_discount`
--
ALTER TABLE `comic_discount`
  ADD CONSTRAINT `comic_discount_comic_id_foreign` FOREIGN KEY (`comic_id`) REFERENCES `comics` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comic_discount_discount_id_foreign` FOREIGN KEY (`discount_id`) REFERENCES `discounts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_shipping_method_id_foreign` FOREIGN KEY (`shipping_method_id`) REFERENCES `shipping_methods` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_comic_id_foreign` FOREIGN KEY (`comic_id`) REFERENCES `comics` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_comic_id_foreign` FOREIGN KEY (`comic_id`) REFERENCES `comics` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_comic_id_foreign` FOREIGN KEY (`comic_id`) REFERENCES `comics` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
