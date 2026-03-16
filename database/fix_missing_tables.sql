-- Fix Missing Tables (Image Packs & Resolutions)
-- Generated to match BlarStock requirements

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Table structure for table `image_packs`
--

DROP TABLE IF EXISTS `image_packs`;
CREATE TABLE `image_packs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(8,2) NOT NULL DEFAULT 0.00,
  `discount_percent` decimal(8,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `image_packs`
--

INSERT INTO `image_packs` (`id`, `name`, `quantity`, `price`, `discount_percent`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, '1 Image', 1, 16.00, 0.00, 1, 1, NOW(), NOW()),
(2, '2 Images Pack', 2, 25.00, 21.88, 1, 2, NOW(), NOW()),
(3, '5 Images Pack', 5, 47.00, 41.25, 1, 3, NOW(), NOW()),
(4, '10 Images Pack', 10, 79.00, 50.63, 1, 4, NOW(), NOW()),
(5, '25 Images Pack', 25, 189.00, 52.75, 1, 5, NOW(), NOW());

-- --------------------------------------------------------

--
-- Table structure for table `resolutions`
--

DROP TABLE IF EXISTS `resolutions`;
CREATE TABLE `resolutions` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `resolution` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `base_price` decimal(8,2) NOT NULL DEFAULT 0.00,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `resolutions`
--

INSERT INTO `resolutions` (`id`, `resolution`, `slug`, `name`, `base_price`, `status`, `created_at`, `updated_at`) VALUES
(1, '1920x1080', 'fhd', 'Full HD', 5.00, 1, NOW(), NOW()),
(2, '3840x2160', '4k', '4K', 10.00, 1, NOW(), NOW()),
(3, '1280x720', 'hd', 'HD', 2.00, 1, NOW(), NOW());

COMMIT;
