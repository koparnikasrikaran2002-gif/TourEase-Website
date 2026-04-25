-- TourEase Database Schema & Sample Data
-- Created for Core PHP conversion

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Table structure for table `categories`
--

CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Nature', 'Beautiful natural landscapes, beaches, and lagoons.', NOW(), NOW()),
(2, 'History', 'Historical landmarks, forts, and ancient sites.', NOW(), NOW()),
(3, 'Culture', 'Temples, museums, and cultural centers.', NOW(), NOW());

--
-- Table structure for table `places`
--

CREATE TABLE IF NOT EXISTS `places` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `google_maps_link` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(8,2) DEFAULT NULL,
  `opening_hours` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `travel_tips` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approximate_distance` decimal(5,2) DEFAULT NULL,
  `estimated_visit_time` int(11) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `places_category_id_foreign` (`category_id`),
  CONSTRAINT `places_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `places`
--

INSERT INTO `places` (`id`, `category_id`, `name`, `short_description`, `description`, `location`, `image`, `price`, `opening_hours`, `travel_tips`, `approximate_distance`, `estimated_visit_time`, `created_at`, `updated_at`) VALUES
(1, 1, 'Kallady Beach', 'A serene beach known for its golden sands and the famous Kallady Bridge.', 'Kallady Beach is one of the most popular beaches in Batticaloa. It offers a tranquil environment for relaxing and enjoying the sunrise. The nearby Kallady Bridge is a landmark with its own history.', 'Kallady, Batticaloa', 'https://images.unsplash.com/photo-1544413660-299165566b1d?auto=format&fit=crop&w=800', 0.00, 'Always Open', 'Best visited during early morning or late evening.', 3.50, 60, NOW(), NOW()),
(2, 2, 'Batticaloa Fort', 'A historic Dutch fort built in 1628, showcasing colonial architecture.', 'The Batticaloa Fort was originally built by the Portuguese and later captured by the Dutch. It houses several government offices today but remains a significant historical site with thick walls and old cannons.', 'Puliyanthivu, Batticaloa', 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=800', 0.00, '9:00 AM - 5:00 PM', 'Wear comfortable walking shoes.', 1.20, 45, NOW(), NOW()),
(3, 3, 'Koneswaram Temple', 'A classical-medieval Hindu temple complex with stunning ocean views.', 'Though slightly further out, this magnificent temple is a must-visit for its intricate carvings and spiritual atmosphere. It overlooks the sea, providing breathtaking panoramic views.', 'Trincomalee Road', 'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=800', 0.00, '6:00 AM - 1:00 PM, 4:00 PM - 7:00 PM', 'Dress modestly as it is a religious site.', 15.00, 90, NOW(), NOW()),
(4, 1, 'Batticaloa Lagoon', 'Famous for its "Singing Fish" and peaceful boat rides.', 'The lagoon is the heart of Batticaloa. It is famous for the musical sounds heard from its waters during full moon nights. Visitors can enjoy boat rides and observe local fishing techniques.', 'Main Street, Batticaloa', 'https://images.unsplash.com/photo-1559666126-84f389727b9a?auto=format&fit=crop&w=800', 500.00, '8:00 AM - 6:00 PM', 'Check boat availability in advance.', 0.50, 120, NOW(), NOW());

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `is_admin`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@tourease.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW()),
(2, 'Test User', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, NOW(), NOW());

--
-- Table structure for table `itineraries`
--

CREATE TABLE IF NOT EXISTS `itineraries` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `itinerary_items`
--

CREATE TABLE IF NOT EXISTS `itinerary_items` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `itinerary_id` bigint(20) UNSIGNED NOT NULL,
  `place_id` bigint(20) UNSIGNED NOT NULL,
  `day_number` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `itinerary_items_itinerary_id_foreign` (`itinerary_id`),
  KEY `itinerary_items_place_id_foreign` (`place_id`),
  CONSTRAINT `itinerary_items_itinerary_id_foreign` FOREIGN KEY (`itinerary_id`) REFERENCES `itineraries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `itinerary_items_place_id_foreign` FOREIGN KEY (`place_id`) REFERENCES `places` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
