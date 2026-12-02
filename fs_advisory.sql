-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 22, 2026 at 09:17 AM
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
-- Database: `fs_advisory`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `consultations`
--

CREATE TABLE `consultations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `interest` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `consultations`
--

INSERT INTO `consultations` (`id`, `name`, `email`, `phone`, `interest`, `message`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Integration Test Lead', 'faraz@fsadvisory.ae', '+971524474422', 'Property Investor', 'Looking for a 4-bedroom villa in Palm Jumeirah', 'pending', '2026-10-22 01:33:00', '2026-10-22 01:33:00'),
(2, 'Babar Ali Khan', 'bak20047@gmail.com', '+923333054572', 'Off-Plan Investment', 'dfgdfgdfgdfg\n[Market Updates & Launch Alerts: Subscribed]', 'pending', '2026-10-22 01:35:11', '2026-10-22 01:35:11'),
(3, 'Live Webhook Verification', 'faraz@fsadvisory.ae', '+971524474422', 'Property Investor', 'Looking for luxury off-plan villa', 'pending', '2026-10-22 01:42:36', '2026-10-22 01:42:36'),
(4, 'Sub Source Verification', 'faraz@fsadvisory.ae', '+971524474422', 'Property Investor', 'Looking for villa in Palm Jumeirah', 'pending', '2026-10-22 01:46:05', '2026-10-22 01:46:05'),
(5, 'Babar Ali Khan', 'bak20047@gmail.com', '+923333054572', 'Off-Plan Investment', 'ccdfdfdfdf\n[Market Updates & Launch Alerts: Subscribed]', 'pending', '2026-10-22 01:48:15', '2026-10-22 01:48:15'),
(6, 'Babar Ali Khan', 'bak20047@gmail.com', '+923333054572', 'HNW / Family Office', 'dddddddddddd\n[Market Updates & Launch Alerts: Subscribed]', 'pending', '2026-10-22 01:48:53', '2026-10-22 01:48:53'),
(7, 'Checkbox Ticked Lead', 'faraz@fsadvisory.ae', '+971524474422', 'Property Investor', 'Looking for 5-bed beachfront villa\n[Market Updates & Launch Alerts: Subscribed]', 'pending', '2026-10-22 01:52:45', '2026-10-22 01:52:45');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hero_slides`
--

CREATE TABLE `hero_slides` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subtitle` varchar(255) NOT NULL DEFAULT 'ADVISORY FIRST. ALWAYS.',
  `title_line1` varchar(255) NOT NULL DEFAULT 'BETTER ADVICE.',
  `title_line2_accent` varchar(255) NOT NULL DEFAULT 'STRONGER DECISIONS.',
  `title_line3` varchar(255) NOT NULL DEFAULT 'LASTING VALUE.',
  `description` text DEFAULT NULL,
  `primary_cta_text` varchar(255) NOT NULL DEFAULT 'BOOK CONSULTATION',
  `primary_cta_link` varchar(255) NOT NULL DEFAULT '#book-consultation',
  `secondary_cta_text` varchar(255) NOT NULL DEFAULT 'EXPLORE OPPORTUNITIES',
  `secondary_cta_link` varchar(255) NOT NULL DEFAULT '#opportunities',
  `image_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_files`
--

CREATE TABLE `media_files` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `size` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `uploaded_at` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media_files`
--

INSERT INTO `media_files` (`id`, `name`, `url`, `size`, `type`, `uploaded_at`, `created_at`, `updated_at`) VALUES
('med-1792496204-2EkEx', '11.jpg', 'http://localhost/storage/media/1792496203_11.jpg', '228 KB', 'JPG', 'Just now', '2026-10-20 06:36:44', '2026-10-20 06:36:44'),
('med-1792496829-MURRV', '11.jpg', 'http://localhost:8000/storage/media/1792496829_11.jpg', '228 KB', 'JPG', 'Just now', '2026-10-20 06:47:09', '2026-10-20 06:47:09');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_09_15_000001_create_hero_slides_table', 1),
(5, '2026_09_15_000002_create_consultations_table', 1),
(6, '2026_09_15_073656_create_personal_access_tokens_table', 1),
(7, '2026_09_22_070531_create_oauth_auth_codes_table', 1),
(8, '2026_09_22_070532_create_oauth_access_tokens_table', 1),
(9, '2026_09_22_070533_create_oauth_refresh_tokens_table', 1),
(10, '2026_09_22_070534_create_oauth_clients_table', 1),
(11, '2026_09_22_070535_create_oauth_device_codes_table', 1),
(12, '2026_09_22_070853_create_permission_tables', 1),
(13, '2026_09_22_100001_create_cms_tables', 1),
(14, '2026_09_23_000001_add_seo_metadata_to_pages_table', 1),
(15, '2026_10_20_091659_add_canonical_url_to_pages_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1);

-- --------------------------------------------------------

--
-- Table structure for table `oauth_access_tokens`
--

CREATE TABLE `oauth_access_tokens` (
  `id` char(80) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `client_id` char(36) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `scopes` text DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oauth_access_tokens`
--

INSERT INTO `oauth_access_tokens` (`id`, `user_id`, `client_id`, `name`, `scopes`, `revoked`, `created_at`, `updated_at`, `expires_at`) VALUES
('00839ca17c95287fd758e0b3b400fc52468b6c78198d8aafd7e53ebb4874f092d7030cf2be249912', 1, '01a157c9-572b-7228-a41d-8f4faf4b79c5', 'CMS Admin Access Token', '[]', 0, '2026-10-20 00:30:16', '2026-10-20 00:30:16', '2027-10-20 05:30:16'),
('21135e9acfe54184f99a32b99c26535f02e557d0733c88da6b8b3d6be2b0416d33cd1e926f9b1f68', 1, '01a157c9-572b-7228-a41d-8f4faf4b79c5', 'CMS Admin Access Token', '[]', 0, '2026-10-20 00:47:46', '2026-10-20 00:47:46', '2027-10-20 05:47:46'),
('2779db0298f6389dbac34d2e693c352e31a02d870ae61f6b954e95c935115d6328f9ddeed2bc2b82', 1, '01a157c9-572b-7228-a41d-8f4faf4b79c5', 'CMS Admin Access Token', '[]', 0, '2026-10-20 00:33:40', '2026-10-20 00:33:40', '2027-10-20 05:33:40'),
('47f2cc5a5c9b7ec96eba0e33e1b6ca646faadbf2cbf06a8bd1c3d7f9797958c5d6c51e9a784ea2c5', 1, '01a157c9-572b-7228-a41d-8f4faf4b79c5', 'CMS Admin Access Token', '[]', 0, '2026-10-20 00:29:46', '2026-10-20 00:29:46', '2027-10-20 05:29:46');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_auth_codes`
--

CREATE TABLE `oauth_auth_codes` (
  `id` char(80) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` char(36) NOT NULL,
  `scopes` text DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_clients`
--

CREATE TABLE `oauth_clients` (
  `id` char(36) NOT NULL,
  `owner_type` varchar(255) DEFAULT NULL,
  `owner_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `secret` varchar(255) DEFAULT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `redirect_uris` text NOT NULL,
  `grant_types` text NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oauth_clients`
--

INSERT INTO `oauth_clients` (`id`, `owner_type`, `owner_id`, `name`, `secret`, `provider`, `redirect_uris`, `grant_types`, `revoked`, `created_at`, `updated_at`) VALUES
('01a157c9-572b-7228-a41d-8f4faf4b79c5', NULL, NULL, 'FS Advisory CMS Client', '$2y$12$c1sl4NGyvf8/HnSwa5sxvO0mkxOib/epFXEwyYNqbd/BRtDSTMXXy', 'users', '[]', '[\"personal_access\"]', 0, '2026-10-20 00:29:35', '2026-10-20 00:29:35');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_device_codes`
--

CREATE TABLE `oauth_device_codes` (
  `id` char(80) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `client_id` char(36) NOT NULL,
  `user_code` char(8) NOT NULL,
  `scopes` text NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `user_approved_at` datetime DEFAULT NULL,
  `last_polled_at` datetime DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_refresh_tokens`
--

CREATE TABLE `oauth_refresh_tokens` (
  `id` char(80) NOT NULL,
  `access_token_id` char(80) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` enum('Published','Draft') NOT NULL DEFAULT 'Published',
  `template` varchar(255) NOT NULL DEFAULT 'Custom',
  `is_fixed` tinyint(1) NOT NULL DEFAULT 0,
  `author` varchar(255) NOT NULL DEFAULT 'FS Core System',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `last_edited` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `slug`, `status`, `template`, `is_fixed`, `author`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `last_edited`, `created_at`, `updated_at`) VALUES
('core-about', 'About Us', 'about', 'Published', 'About', 1, 'FS Core System', 'About Us | FS Real Estate & Investment Advisory', 'Learn about FS Advisory, our mission, values, and client-first strategy across global markets.', 'about fs advisory, real estate company dubai, independent property advisors', NULL, 'Just now', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('core-advisory', 'Advisory Services', 'advisory', 'Published', 'Advisory', 1, 'FS Core System', 'Advisory Services | Independent Real Estate Framework Dubai', 'Disciplined advisory framework for families, investors, and international clients in Dubai.', 'advisory framework, real estate consulting, property advisory dubai', NULL, 'Just now', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('core-contact', 'Contact Us', 'contact', 'Published', 'Contact', 1, 'FS Core System', 'Contact Us | Book Strategy Session FS Real Estate', 'Book a 30-minute confidential strategy session with senior property advisors in Business Bay, Dubai.', 'contact fs advisory, real estate consultation dubai, business bay office', NULL, 'Just now', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('core-home', 'Home Page', 'home', 'Published', 'Home', 1, 'FS Core System', 'FS Real Estate | Premier Luxury Properties & Advisory Dubai', 'Independent luxury real estate advisory and curated property investment opportunities for families and investors across Dubai and the UAE.', 'dubai real estate, luxury property, property advisory, dubai villas, penthouses, real estate investment', NULL, 'Just now', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('core-insights', 'Insights', 'insights', 'Published', 'Insights', 1, 'FS Core System', 'Insights | Dubai Real Estate Market Intelligence', 'Stay informed with the latest market trends, expert analysis, and investment guides across Dubai.', 'dubai real estate market insights, property investment guide', NULL, 'Just now', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('core-market-insights', 'Market Insights', 'market-insights', 'Published', 'Insights', 1, 'FS Core System', 'Market Insights | Intelligence & Reports Archive', 'Comprehensive market reports, price trends, and buyer guides for Dubai real estate.', 'market intelligence, dubai property reports, real estate research', NULL, 'Just now', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('core-opportunities', 'Opportunities', 'opportunities', 'Published', 'Opportunities', 1, 'FS Core System', 'Opportunities | Curated Dubai Property Investment Opportunities', 'Explore curated off-plan and luxury property opportunities across Dubai.', 'dubai property opportunities, off-plan projects, emaar properties', NULL, 'Just now', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('core-services', 'Services', 'services', 'Published', 'Services', 1, 'FS Core System', 'Services | Complete Advisory, Management & Legal Services Dubai', 'From property advisory and management to Golden Visa assistance and succession planning across the UAE.', 'dubai real estate services, property management dubai, golden visa assistance, power of attorney uae', NULL, 'Just now', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('custom-sssssss-1792474360', 'sssssss', 'sssssss', 'Published', 'Custom', 0, 'FS Advisory Admin', 'sssssss | FS Real Estate Dubai', 'Explore sssssss on FS Real Estate Advisory.', NULL, NULL, 'Just now', '2026-10-20 00:32:40', '2026-10-20 07:09:14'),
('legal-cookie-policy', 'Cookie Policy', 'cookie-policy', 'Published', 'Legal', 1, 'FS Core System', 'Cookie Policy | FS Real Estate Advisory Dubai', 'Understand how cookies and tracking technologies are utilized across the FS Real Estate Advisory website.', 'cookie policy, cookies, tracking technologies, analytics, advertising tags, fs advisory', 'https://fsadvisory.ae/cookie-policy', NULL, '2026-10-20 07:24:09', '2026-10-20 07:24:09'),
('legal-disclaimer', 'Disclaimer', 'disclaimer', 'Published', 'Legal', 1, 'FS Core System', 'Disclaimer | FS Real Estate Advisory Dubai', 'Important disclosures, general information statements, and regulatory details regarding FS Real Estate Advisory.', 'disclaimer, real estate disclaimer, investment disclosure, uae real estate rules, fs advisory', 'https://fsadvisory.ae/disclaimer', NULL, '2026-10-20 07:24:09', '2026-10-20 07:24:09'),
('legal-privacy-policy', 'Privacy Policy', 'privacy-policy', 'Published', 'Legal', 1, 'FS Core System', 'Privacy Policy | FS Real Estate Advisory Dubai', 'Learn how FS Real Estate Advisory collects, uses, and protects your personal data in accordance with UAE PDPL and GDPR.', 'privacy policy, data protection, uae pdpl, gdpr, fs advisory privacy', 'https://fsadvisory.ae/privacy-policy', NULL, '2026-10-20 07:24:09', '2026-10-20 07:24:09'),
('legal-terms-conditions', 'Terms & Conditions', 'terms-conditions', 'Published', 'Legal', 1, 'FS Core System', 'Terms & Conditions | FS Real Estate Advisory Dubai', 'Review the Terms & Conditions governing your use of the FS Real Estate Advisory platform and advisory services.', 'terms and conditions, terms of use, legal agreement, real estate advisory terms, fs advisory', 'https://fsadvisory.ae/terms-conditions', NULL, '2026-10-20 07:24:09', '2026-10-20 07:24:09');

-- --------------------------------------------------------

--
-- Table structure for table `page_blocks`
--

CREATE TABLE `page_blocks` (
  `id` varchar(255) NOT NULL,
  `page_id` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'section',
  `section_key` varchar(255) DEFAULT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`content`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `page_blocks`
--

INSERT INTO `page_blocks` (`id`, `page_id`, `type`, `section_key`, `is_visible`, `order`, `content`, `created_at`, `updated_at`) VALUES
('about-hero', 'core-about', 'text', 'AboutHeroSection', 1, 1, '{\"sectionName\":\"1. About Hero Section\",\"isVisible\":true,\"subtitle\":\"ABOUT FS ADVISORY\",\"title\":\"<h1>WE EXIST TO BRING CLARITY, INTEGRITY AND STRATEGY TO REAL ESTATE DECISIONS.<\\/h1>\",\"body\":\"FS Advisory was founded on a simple belief \\u2014 that real estate decisions are too important to be based on sales pressure or incomplete information.\\n\\nWe are here to guide families and investors to build wealth and a better life through property.\",\"buttonText\":\"READ MORE\",\"buttonUrl\":\"\\/contact\",\"images\":[{\"id\":\"abt-img-1\",\"url\":\"\\/about_hero.png\",\"alt\":\"FS Advisory Office\",\"caption\":\"FS Office (\\/about_hero.png)\"}]}', '2026-10-19 03:40:25', '2026-10-20 06:03:06'),
('about-stats', 'core-about', 'section', 'StatsSection', 1, 2, '{\"sectionName\":\"2. Track Record & Stats\",\"isVisible\":true,\"title\":\"Track Record & Stats Bar\",\"body\":\"Client First \\u2022 Families Advised \\u2022 Transaction Value \\u2022 Markets\",\"bgColor\":\"white\",\"items\":[{\"label\":\"10+\",\"value\":\"Client First\"},{\"label\":\"500+\",\"value\":\"Families Advised\"},{\"label\":\"AED 1.2B+\",\"value\":\"Transaction Value\"},{\"label\":\"3\",\"value\":\"Markets\"}]}', '2026-10-19 03:40:25', '2026-10-20 06:02:31'),
('about-values', 'core-about', 'text', 'AboutSection', 1, 3, '{\"sectionName\":\"3. Our Values & Global Markets\",\"isVisible\":true,\"title\":\"OUR VALUES\",\"subtitle\":\"OUR MARKETS\",\"body\":\"Uncompromising independence, proprietary quantitative research, and discretion for high-net-worth families in Dubai, Karachi, and Miami.\",\"alignment\":\"left\",\"bgColor\":\"white\",\"items\":[{\"label\":\"Client First\",\"value\":\"Your goals come before everything else.\",\"icon\":\"\\/client.png\"},{\"label\":\"Integrity\",\"value\":\"Independent advice you can trust.\",\"icon\":\"\\/integrity.png\"},{\"label\":\"Excellence\",\"value\":\"We set high standards in everything we do.\",\"icon\":\"\\/excellence.png\"},{\"label\":\"Long-Term Thinking\",\"value\":\"We build relationships that last.\",\"icon\":\"\\/long term.png\"}],\"images\":[{\"id\":\"abt-img-dubai\",\"url\":\"\\/dubai.png\",\"alt\":\"Dubai, UAE\",\"caption\":\"Dubai, UAE\"},{\"id\":\"abt-img-karachi\",\"url\":\"\\/karachi.png\",\"alt\":\"Karachi, Pakistan\",\"caption\":\"Karachi, Pakistan\"},{\"id\":\"abt-img-miami\",\"url\":\"\\/miami.png\",\"alt\":\"Miami, USA\",\"caption\":\"Miami, USA\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('advisory-areas', 'core-advisory', 'text', 'AreasOfAdvisorySection', 1, 5, '{\"sectionName\":\"5. Our Areas of Advisory Section\",\"isVisible\":true,\"title\":\"Our Areas of Advisory\",\"alignment\":\"center\",\"bgColor\":\"white\",\"items\":[{\"label\":\"Family Advisory\",\"value\":\"Family Advisory\",\"icon\":\"\\/famm.png\"},{\"label\":\"Investment Advisory\",\"value\":\"Investment Advisory\",\"icon\":\"\\/investment (2).png\"},{\"label\":\"Portfolio Advisory\",\"value\":\"Portfolio Advisory\",\"icon\":\"\\/portfolio.png\"},{\"label\":\"Cross-Border Advisory\",\"value\":\"Cross-Border Advisory\",\"icon\":\"\\/explore.png\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('advisory-banner', 'core-advisory', 'button', 'AdvisoryStrategyBannerSection', 1, 4, '{\"sectionName\":\"4. Strategy Call-to-Action Banner\",\"isVisible\":true,\"subtitle\":\"STRATEGY THAT WORKS\",\"title\":\"Independent. Objective.\",\"body\":\"Aligned With Your Goals.\",\"buttonText\":\"BOOK STRATEGY SESSION\",\"buttonUrl\":\"\\/contact\",\"alignment\":\"left\",\"bgColor\":\"white\",\"items\":[{\"label\":\"UAE MARKET EXPERTISE\",\"subtitle\":\"UAE MARKET\",\"badge\":\"EXPERTISE\",\"value\":\"In-depth local insight.\",\"icon\":\"\\/uae market.png\"},{\"label\":\"DATA-DRIVEN STRATEGY\",\"subtitle\":\"DATA-DRIVEN\",\"badge\":\"STRATEGY\",\"value\":\"Clarity in every decision.\",\"icon\":\"\\/datadriven.png\"},{\"label\":\"YOUR GOALS, OUR FOCUS\",\"subtitle\":\"YOUR GOALS,\",\"badge\":\"OUR FOCUS\",\"value\":\"Tailored strategies that deliver.\",\"icon\":\"\\/goals.png\"}],\"images\":[{\"id\":\"banner-img-1\",\"url\":\"\\/pillarimg.png\",\"alt\":\"FS Advisory Strategy Architecture\",\"caption\":\"Right Side Architecture Building (\\/pillarimg.png)\"},{\"id\":\"banner-img-2\",\"url\":\"\\/fs.png\",\"alt\":\"FS Monogram Watermark\",\"caption\":\"FS Watermark Monogram (\\/fs.png)\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('advisory-clients', 'core-advisory', 'text', 'WhoWeWorkWithSection', 1, 3, '{\"sectionName\":\"3. Who We Work With Section\",\"isVisible\":true,\"title\":\"Who We Work With\",\"body\":\"\",\"alignment\":\"center\",\"bgColor\":\"white\",\"items\":[{\"label\":\"Families\",\"value\":\"Finding The Right Home In The Right Community.\",\"icon\":\"\\/families.png\"},{\"label\":\"Investors\",\"value\":\"Building Wealth Through Strategic Real Estate Investments.\",\"icon\":\"\\/investor.png\"},{\"label\":\"Global Clients\",\"value\":\"Cross-Border Advisory With Local Expertise You Can Trust.\",\"icon\":\"\\/global.png\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('advisory-framework', 'core-advisory', 'section', 'AdvisoryFrameworkSection', 1, 2, '{\"sectionName\":\"2. Five-Step Advisory Framework\",\"isVisible\":true,\"title\":\"Our Advisory Framework\",\"body\":\"We follow a disciplined advisory framework to help you make confident real estate decisions.\",\"bgColor\":\"white\",\"items\":[{\"badge\":\"01\",\"label\":\"Understand\",\"value\":\"We learn about your goals, lifestyle and investment objectives.\",\"icon\":\"\\/understand.png\"},{\"badge\":\"02\",\"label\":\"Analyses\",\"value\":\"We research the market and evaluate all variables.\",\"icon\":\"\\/analyses.png\"},{\"badge\":\"03\",\"label\":\"Curate\",\"value\":\"We shortlist the most relevant opportunities for you.\",\"icon\":\"\\/curate.png\"},{\"badge\":\"04\",\"label\":\"Advise\",\"value\":\"We provide independent recommendations with clarity.\",\"icon\":\"\\/advise.png\"},{\"badge\":\"05\",\"label\":\"Support\",\"value\":\"We stay with you beyond the purchase for the long run.\",\"icon\":\"\\/support.png\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('advisory-hero', 'core-advisory', 'text', 'AdvisoryHeroSection', 1, 1, '{\"sectionName\":\"1. Advisory Hero Section\",\"isVisible\":true,\"title\":\"OUR ADVISORY\",\"subtitle\":\"APPROACH\",\"body\":\"We follow a disciplined advisory framework to help you make confident real estate decisions.\",\"buttonText\":\"BOOK CONSULTATION\",\"buttonUrl\":\"\\/contact\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\",\"images\":[{\"id\":\"adv-hero-img\",\"url\":\"\\/advisoryhero.png\",\"alt\":\"Advisory Approach\",\"caption\":\"Advisory Hero (\\/advisoryhero.png)\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('block-1792474360021-1', 'custom-sssssss-1792474360', 'text', 'HeroSection', 1, 1, '{\"sectionName\":\"1. Home Hero Section\",\"isVisible\":true,\"subtitle\":\"ADVISORY FIRST. ALWAYS.\",\"title\":\"BETTER ADVICE. STRONGER DECISIONS. LASTING VALUE.\",\"body\":\"Independent real estate advisory and curated opportunities for families and investors across the UAE and beyond.\",\"buttonText\":\"BOOK CONSULTATION\",\"buttonUrl\":\"\\/contact\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"img-hero\",\"url\":\"\\/home_hero.png\",\"alt\":\"Luxury Villa Showcase\",\"caption\":\"Primary Hero Background (\\/home_hero.png)\"}]}', '2026-10-20 00:32:40', '2026-10-20 00:32:40'),
('block-1792474360021-2', 'custom-sssssss-1792474360', 'text', 'WhoWeAreHomeSection', 1, 2, '{\"sectionName\":\"2. Who We Are - Strategy Pillars\",\"isVisible\":true,\"subtitle\":\"WHO WE ARE\",\"title\":\"We don\'t sell properties. We build strategies.\",\"body\":\"Our role is to understand your goals, analyse the market and guide you with independent advice that puts your interests first.\",\"buttonText\":\"LEARN MORE ABOUT US\",\"buttonUrl\":\"\\/about\",\"alignment\":\"left\",\"bgColor\":\"white\",\"items\":[{\"label\":\"Goal-Focused\",\"value\":\"Solutions aligned with your vision\",\"icon\":\"\\/g.png\"},{\"label\":\"Market Insight\",\"value\":\"Data-driven analysis for confident decisions\",\"icon\":\"\\/mar.png\"},{\"label\":\"Independent advice\",\"value\":\"Unbiased guidance that protects your Intersets.\",\"icon\":\"\\/ind.png\"}],\"images\":[{\"id\":\"img-whoweare\",\"url\":\"\\/whoweare.png\",\"alt\":\"Who We Are Villa Showcase\",\"caption\":\"Right Side Villa & Pool Showcase (\\/whoweare.png)\"}]}', '2026-10-20 00:32:40', '2026-10-20 00:32:40'),
('block-1792474360021-3', 'custom-sssssss-1792474360', 'section', 'FeaturedOpportunitiesSection', 1, 3, '{\"sectionName\":\"3. Curated Opportunities Cards\",\"isVisible\":true,\"subtitle\":\"FEATURED OPPORTUNITIES\",\"title\":\"Curated opportunities for your goals.\",\"buttonText\":\"View Opportunity\",\"buttonUrl\":\"\\/opportunities\",\"bgColor\":\"white\",\"items\":[{\"label\":\"The Valley\",\"subtitle\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"score\":\"92\",\"value\":\"A master-planned community designed for modern families.\",\"image\":\"\\/the vally.png\",\"link\":\"\\/opportunities\"},{\"label\":\"Grand Polo Club & Resort\",\"subtitle\":\"By Emaar\",\"badge\":\"LIFESTYLE\",\"score\":\"89\",\"value\":\"Inspired by equestrian living and crafted for exceptional lifestyles.\",\"image\":\"\\/grndpolo.png\",\"link\":\"\\/opportunities\"},{\"label\":\"Oasis by Emaar\",\"subtitle\":\"By Emaar\",\"badge\":\"INVESTMENT\",\"score\":\"95\",\"value\":\"Waterfront living re-imagined with unparalleled architectural distinction.\",\"image\":\"\\/oasis.png\",\"link\":\"\\/opportunities\"}],\"images\":[]}', '2026-10-20 00:32:40', '2026-10-20 00:32:40'),
('block-1792474360021-4', 'custom-sssssss-1792474360', 'section', 'ReviewsHomeSection', 1, 4, '{\"sectionName\":\"4. Client Reviews & Testimonials Carousel\",\"isVisible\":true,\"subtitle\":\"CLIENT VOICES\",\"title\":\"Real feedback from those we have guided.\",\"items\":[{\"label\":\"Nadeem Al-Hassan\",\"subtitle\":\"Verified Property Investor\",\"badge\":\"5.0\",\"value\":\"FS Advisory provided honest analysis on off-plan projects in Dubai Hills. Truly independent advice.\"},{\"label\":\"Sara Jenkins\",\"subtitle\":\"Family Relocation Client\",\"badge\":\"5.0\",\"value\":\"Found our dream family villa in Palm Jumeirah. The strategic framework made every step seamless.\"},{\"label\":\"Yulia Kravchenko\",\"subtitle\":\"International Private Investor\",\"badge\":\"5.0\",\"value\":\"God sent me an intelligent advisory team who has undoubtedly the utmost competence in Dubai real estate.\"},{\"label\":\"Marcus Sterling\",\"subtitle\":\"Portfolio Wealth Manager\",\"badge\":\"5.0\",\"value\":\"Their quantitative research on luxury yields helped our family fund allocate AED 45M with complete confidence.\"}],\"images\":[]}', '2026-10-20 00:32:40', '2026-10-20 00:32:40'),
('block-1792474360021-5', 'custom-sssssss-1792474360', 'section', 'BuyerGuideHomeSection', 1, 5, '{\"sectionName\":\"5. Buyer Guide & FAQ Accordions\",\"isVisible\":true,\"subtitle\":\"BUYER\\u2019S GUIDE\",\"title\":\"Frequently asked questions about buying in Dubai.\",\"body\":\"Answers to common questions about buying off-plan and ready properties in Dubai.\",\"items\":[{\"label\":\"What is the standard payment plan for off-plan property in Dubai?\",\"value\":\"Most developers offer construction-linked payment plans (e.g., 60\\/40, 70\\/30, or 80\\/20) with payments spread over 3 to 5 years, with the final installment due on completion.\"},{\"label\":\"Can foreign nationals purchase freehold real estate in the UAE?\",\"value\":\"Yes, designated freehold areas throughout Dubai allow foreign investors and international residents of all nationalities to own 100% freehold titles without restrictions.\"},{\"label\":\"Does purchasing real estate qualify for the UAE Golden Visa?\",\"value\":\"Purchasing a property valued at AED 2,000,000 or more qualifies the investor and immediate family for the 10-year renewable UAE Golden Residency Visa.\"},{\"label\":\"How does FS Advisory differ from regular real estate brokerages?\",\"value\":\"We do not engage in high-pressure sales. We operate as fiduciary advisors conducting objective data analysis across the entire UAE market to protect your interests.\"}],\"images\":[]}', '2026-10-20 00:32:40', '2026-10-20 00:32:40'),
('cnt-form', 'core-contact', 'button', 'BookingFormSection', 1, 3, '{\"sectionName\":\"3. Booking Modal & WhatsApp Trigger\",\"isVisible\":true,\"buttonText\":\"Book Strategy Session On WhatsApp\",\"buttonUrl\":\"https:\\/\\/wa.me\\/971524474422\",\"alignment\":\"center\",\"bgColor\":\"accent-light\",\"images\":[]}', '2026-10-19 03:40:25', '2026-10-22 01:10:08'),
('cnt-hero', 'core-contact', 'text', 'ContactHeroSection', 1, 1, '{\"sectionName\":\"1. Contact & Strategy Overview\",\"isVisible\":true,\"title\":\"Let\'s Build Your Property Strategy\",\"subtitle\":\"Free 30-Minute Confidential Consultation\",\"body\":\"Speak directly with a senior property advisor to review your investment criteria, existing holdings, and upcoming market opportunities.\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"cnt-office\",\"url\":\"https:\\/\\/images.unsplash.com\\/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80\",\"alt\":\"Business Bay Office Dubai\",\"caption\":\"Business Bay Advisory Office\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('cnt-info', 'core-contact', 'section', 'ContactDetailsSection', 1, 2, '{\"sectionName\":\"2. Office & Contact Details\",\"isVisible\":true,\"title\":\"Office & Advisory Communications\",\"body\":\"Phone: +971 52 447 4422 \\u2022 Email: faraz@fsadvisory.ae \\u2022 Office: 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates \\u2022 Hours: Monday\\u2013Friday 9AM\\u20136PM.\",\"bgColor\":\"accent-light\",\"images\":[],\"address\":\"3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates\",\"office\":\"3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates\",\"phone\":\"+971 52 447 4422\",\"email\":\"faraz@fsadvisory.ae\"}', '2026-10-19 03:40:25', '2026-10-22 00:53:04'),
('home-buyerguide', 'core-home', 'section', 'BuyerGuideHomeSection', 1, 8, '{\"sectionName\":\"8. Buyer Guide & FAQ Section\",\"isVisible\":true,\"subtitle\":\"BUYER GUIDE\",\"title\":\"FREQUENTLY ASKED QUESTIONS\",\"body\":\"Answers to common questions about buying off-plan and ready properties in Dubai.\",\"buttonText\":\"DOWNLOAD BUYER GUIDE\",\"buttonUrl\":\"\\/market-insights\",\"items\":[{\"id\":\"left-1\",\"label\":\"What Does \\\"Off-Plan\\\" Actually Mean?\",\"question\":\"What Does \\\"Off-Plan\\\" Actually Mean?\",\"value\":\"Buying off-plan means purchasing a property before it is constructed or during its construction phase, directly from the developer based on architectural drawings, specifications, and building timelines.\",\"answer\":\"Buying off-plan means purchasing a property before it is constructed or during its construction phase, directly from the developer based on architectural drawings, specifications, and building timelines.\"},{\"id\":\"left-2\",\"label\":\"How Do Off-Plan Payment Plans Typically Work?\",\"question\":\"How Do Off-Plan Payment Plans Typically Work?\",\"value\":\"Developers offer structured payment plans tied to construction milestones. You pay an initial down payment (usually 10\\u201320%), followed by linked installments throughout construction, and settle the final balance upon completion.\",\"answer\":\"Developers offer structured payment plans tied to construction milestones. You pay an initial down payment (usually 10\\u201320%), followed by linked installments throughout construction, and settle the final balance upon completion.\"},{\"id\":\"left-3\",\"label\":\"Can An Off-Plan Purchase Qualify Me For A UAE Residency Visa?\",\"question\":\"Can An Off-Plan Purchase Qualify Me For A UAE Residency Visa?\",\"value\":\"Yes. Properties valued at AED 750,000 or above may qualify the buyer for a standard UAE investor visa, while investments of AED 2,000,000 or more can qualify for the prestigious 10-year UAE Golden Visa.\",\"answer\":\"Yes. Properties valued at AED 750,000 or above may qualify the buyer for a standard UAE investor visa, while investments of AED 2,000,000 or more can qualify for the prestigious 10-year UAE Golden Visa.\"},{\"id\":\"left-4\",\"label\":\"How Are Off-Plan Buyer Payments Protected?\",\"question\":\"How Are Off-Plan Buyer Payments Protected?\",\"value\":\"All off-plan buyer payments in the UAE are strictly regulated by authorities such as RERA in Dubai. Payments are deposited directly into legally designated project escrow accounts.\",\"answer\":\"All off-plan buyer payments in the UAE are strictly regulated by authorities such as RERA in Dubai. Payments are deposited directly into legally designated project escrow accounts.\"},{\"id\":\"right-1\",\"label\":\"Which Cities And Areas See The Most Off-Plan Activity?\",\"question\":\"Which Cities And Areas See The Most Off-Plan Activity?\",\"value\":\"Dubai and Abu Dhabi lead the UAE off-plan market. The most active hotspots include Downtown Dubai, Dubai Creek Harbour, Palm Jumeirah, Business Bay, JVC, and Yas Island.\",\"answer\":\"Dubai and Abu Dhabi lead the UAE off-plan market. The most active hotspots include Downtown Dubai, Dubai Creek Harbour, Palm Jumeirah, Business Bay, JVC, and Yas Island.\"}]}', '2026-10-19 03:40:25', '2026-10-20 03:33:18'),
('home-hero', 'core-home', 'text', 'HeroSection', 1, 1, '{\"sectionName\":\"1. Hero Section\",\"isVisible\":true,\"subtitle\":\"ADVISORY FIRST. ALWAYS.\",\"title\":\"<h1>BETTER ADVICE. \\nSTRONGER DECISIONS. \\nLASTING VALUE.<\\/h1>\",\"body\":\"Independent real estate advisory and curated opportunities for families and investors across the UAE and beyond.\",\"buttonText\":\"BOOK CONSULTATION\",\"buttonUrl\":\"\\/contact\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"h-img-1\",\"url\":\"\\/home_hero.png\",\"alt\":\"Luxury Villa Showcase\",\"caption\":\"Primary Hero Background (\\/home_hero.png)\"}]}', '2026-10-19 03:40:25', '2026-10-20 02:27:57'),
('home-insights', 'core-home', 'section', 'InsightsSection', 1, 5, '{\"sectionName\":\"5. Market Insights Section\",\"isVisible\":true,\"subtitle\":\"MARKET INSIGHTS\",\"title\":\"Intelligence that drives better decisions.\",\"buttonText\":\"Explore All Insights\",\"buttonUrl\":\"\\/insights\",\"bgColor\":\"white\",\"items\":[{\"label\":\"Market Outlook\",\"value\":\"dubai real estate market outlook 2024\",\"image\":\"\\/outlook.png\",\"link\":\"\\/insights\"},{\"label\":\"Investment Guide\",\"value\":\"villa vs apartment: which is right for you?\",\"image\":\"\\/invest.png\",\"link\":\"\\/insights\"},{\"label\":\"Buyer Guide\",\"value\":\"understanding payment plans in dubai\",\"image\":\"\\/buyer.png\",\"link\":\"\\/insights\"},{\"label\":\"Community Spotlight\",\"value\":\"why family living communities are in demand\",\"image\":\"\\/spotlight.png\",\"link\":\"\\/insights\"}],\"images\":[{\"id\":\"ins-img-1\",\"url\":\"\\/outlook.png\",\"alt\":\"Market Outlook 2024\",\"caption\":\"Market Outlook (\\/outlook.png)\"},{\"id\":\"ins-img-2\",\"url\":\"\\/invest.png\",\"alt\":\"Investment Guide: Villa vs Apartment\",\"caption\":\"Investment Guide (\\/invest.png)\"},{\"id\":\"ins-img-3\",\"url\":\"\\/buyer.png\",\"alt\":\"Buyer Guide: Understanding Payment Plans\",\"caption\":\"Buyer Guide (\\/buyer.png)\"},{\"id\":\"ins-img-4\",\"url\":\"\\/spotlight.png\",\"alt\":\"Community Spotlight: Family Living Communities\",\"caption\":\"Community Spotlight (\\/spotlight.png)\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('home-offplan', 'core-home', 'section', 'OffPlanPropertiesSection', 1, 6, '{\"sectionName\":\"6. Off-Plan Properties in Dubai\",\"isVisible\":true,\"subtitle\":\"OFF-PLAN GUIDE & PROJECTS\",\"title\":\"<p>Off-Plan Properties in Dubai<\\/p>\",\"body\":\"<h2>Off-Plan Properties in Dubai<\\/h2><p>Off-plan property in Dubai refers to the purchase of a new home directly from the developer before construction is complete, typically at a launch price and with a flexible, staged payment plan. It has become the most widely used route into the Dubai real estate market, accounting for roughly three-quarters of all transactions in the emirate.<\\/p><p>Offplans.com lists more than 2,000 live off-plan projects from Dubai\'s leading developers, complete with verified pricing, detailed payment plans, and floor plans, giving investors a single, reliable source to research and compare opportunities across the city.<\\/p><p>If you are new to off-plan investing, we recommend starting with our complete Off-Plan Dubai Guide, browsing our curated list of off-plan projects in Dubai and off-plan apartments in Dubai, comparing payment plans across developers, or exploring the full catalogue of live off-plan projects currently on the market.<\\/p><h2>Why Buy Off-Plan Property in Dubai?<\\/h2><ul><li><p>Off-plan is the preferred entry point for most investors because it brings together several distinct advantages in a single transaction:<\\/p><\\/li><li><p>Lower entry price. Off-plan units are typically priced below comparable ready properties, since developers offer launch-stage pricing to attract early buyers.<\\/p><\\/li><li><p>Staged payments. Rather than paying the full purchase price upfront, buyers pay in instalments spread across the construction period, keeping capital available for other investments.<\\/p><\\/li><li><p>Favourable tax environment. Dubai imposes no annual property tax, no tax on rental income, and no capital gains tax, allowing investors to retain a greater share of their returns.<\\/p><\\/li><li><p>Golden Visa eligibility. A property purchase of AED 2 million or more can qualify the buyer for a 10-year UAE Golden Visa, offering long-term residency benefits.<\\/p><\\/li><li><p>Escrow-protected payments. Every off-plan payment is held in a government-regulated escrow account and released to the developer only once construction milestones have been independently certified, ensuring that funds are tied directly to verified progress on site.<\\/p><\\/li><\\/ul><p>Together, these factors make off-plan property one of the most accessible and structurally protected ways to enter the Dubai real estate market, whether for personal use or investment purposes.<\\/p><h2>How to Buy an Off-Plan Property in Dubai<\\/h2><p>The purchasing process is transparent and well-regulated, and it is open to international buyers with no residency requirement. It generally follows five key stages:<\\/p><ol><li><p>Shortlist and compare. Identify suitable projects based on community, developer reputation, budget, and expected handover date, and compare the available payment plans.<\\/p><\\/li><li><p>Reserve the unit. Pay a booking fee and sign the developer\'s reservation form to secure your chosen unit.<\\/p><\\/li><li><p>Sign the Sales &amp; Purchase Agreement (SPA). Formalise the purchase and pay the initial down payment, usually between 10% and 20% of the property value.<\\/p><\\/li><li><p>Register with the Dubai Land Department. Pay the applicable registration fee and receive your Oqood, the interim title document confirming your ownership during the off-plan period.<\\/p><\\/li><li><p>Complete the payment plan and take handover. Continue instalment payments through the construction period, then receive the finished unit along with the full title deed upon completion.<\\/p><\\/li><\\/ol><h2>Off-Plan vs. Ready Property in Dubai<\\/h2><p>Both off-plan and ready properties have a place in a well-balanced investment strategy, and the right choice depends largely on an investor\'s goals and timeline.<\\/p><p>A ready property generates rental income immediately and allows buyers to inspect the exact unit before purchase, but it typically requires a larger upfront payment and comes at a higher overall price point. An off-plan property, by contrast, trades that immediate income for a lower entry cost, a longer and more manageable payment schedule, and the opportunity for the property\'s value to appreciate before the buyer even takes possession.<\\/p><p>Many experienced investors in Dubai use both strategies in tandem \\u2014 allocating capital to off-plan projects to build a growing portfolio over time, while relying on ready units to maintain steady rental cash flow. We encourage you to browse our full range of off-plan projects to compare current prices, developers, and payment structures side by side.<\\/p><img src=\\\"http:\\/\\/localhost:8000\\/storage\\/media\\/1792496829_11.jpg\\\" alt=\\\"Content image\\\" width=\\\"100%\\\" data-alignment=\\\"left\\\" style=\\\"width: 100%; max-width: 100%; height: auto; display: block; margin: 12px auto 12px 0px;\\\"><h2>Popular Off-Plan Areas in Dubai<\\/h2><ul><li><p>Dubai Marina<\\/p><\\/li><li><p>Business Bay<\\/p><\\/li><li><p>Downtown Dubai<\\/p><\\/li><li><p>Dubai Creek Harbour<\\/p><\\/li><li><p>Dubai Hills Estate<\\/p><\\/li><li><p>Jumeirah Village Circle (JVC)<\\/p><\\/li><li><p>Dubai South<\\/p><\\/li><li><p>Palm Jumeirah<\\/p><\\/li><\\/ul><h2>Leading Off-Plan Developers in Dubai<\\/h2><ul><li><p>Emaar<\\/p><\\/li><li><p>DAMAC<\\/p><\\/li><li><p>Sobha<\\/p><\\/li><li><p>Binghatti<\\/p><\\/li><li><p>Nakheel<\\/p><\\/li><li><p>Danube<\\/p><\\/li><\\/ul><p><\\/p>\",\"buttonText\":\"EXPLORE OFF-PLAN PROJECTS\",\"buttonUrl\":\"\\/opportunities\",\"items\":[{\"label\":\"Lower Entry Price\",\"value\":\"Off-plan units are typically priced below comparable ready properties.\"},{\"label\":\"Staged Payments\",\"value\":\"Instalments spread across the construction period.\"},{\"label\":\"Capital Appreciation\",\"value\":\"Strong potential for capital growth upon project handover.\"}]}', '2026-10-19 03:40:25', '2026-10-22 01:32:38'),
('home-opportunities', 'core-home', 'section', 'FeaturedOpportunitiesSection', 1, 4, '{\"sectionName\":\"4. Featured Opportunities Section\",\"isVisible\":true,\"subtitle\":\"FEATURED OPPORTUNITIES\",\"title\":\"Curated opportunities for your goals.\",\"buttonText\":\"View Opportunity\",\"buttonUrl\":\"\\/opportunities\",\"bgColor\":\"white\",\"items\":[{\"label\":\"The Valley\",\"subtitle\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"score\":\"92\",\"value\":\"A master-planned community designed for modern families.\",\"image\":\"\\/the vally.png\",\"link\":\"\\/opportunities\"},{\"label\":\"Grand Polo Club & Resort\",\"subtitle\":\"By Emaar\",\"badge\":\"LIFESTYLE\",\"score\":\"89\",\"value\":\"Inspired by equestrian living and crafted for exceptional lifestyles.\",\"image\":\"\\/grndpolo.png\",\"link\":\"\\/opportunities\"},{\"label\":\"Dubai Hills Estate\",\"subtitle\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"score\":\"87\",\"value\":\"Green spaces, great schools and connected living.\",\"image\":\"\\/dubaihill.png\",\"link\":\"\\/opportunities\"}],\"images\":[{\"id\":\"opp-img-1\",\"url\":\"\\/the vally.png\",\"alt\":\"The Valley by Emaar\",\"caption\":\"The Valley (Score: 92 | Family Living)\"},{\"id\":\"opp-img-2\",\"url\":\"\\/grndpolo.png\",\"alt\":\"Grand Polo Club & Resort by Emaar\",\"caption\":\"Grand Polo Club & Resort (Score: 89 | Lifestyle)\"},{\"id\":\"opp-img-3\",\"url\":\"\\/dubaihill.png\",\"alt\":\"Dubai Hills Estate by Emaar\",\"caption\":\"Dubai Hills Estate (Score: 87 | Family Living)\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('home-reviews', 'core-home', 'section', 'ReviewsHomeSection', 1, 7, '{\"sectionName\":\"7. Client Reviews Section\",\"isVisible\":true,\"subtitle\":\"REVIEWS\",\"title\":\"WHAT OUR CLIENTS SAY\",\"buttonText\":\"READ MORE REVIEWS\",\"buttonUrl\":\"\\/about\",\"items\":[{\"id\":\"1\",\"label\":\"Omer Khan\",\"name\":\"Omer Khan\",\"subtitle\":\"Verified Client\",\"role\":\"Verified Client\",\"badge\":\"4\",\"rating\":4,\"value\":\"I was looking at the real estate market of Dubai and got in contact with Ms. Hana Taghdis of FS Advisory. She showed me multiple projects and finally I was able to select a unit of my choice. I\'ve had a great experience..\",\"review\":\"I was looking at the real estate market of Dubai and got in contact with Ms. Hana Taghdis of FS Advisory. She showed me multiple projects and finally I was able to select a unit of my choice. I\'ve had a great experience..\",\"image\":\"https:\\/\\/images.unsplash.com\\/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&h=150&q=80\",\"avatar\":\"https:\\/\\/images.unsplash.com\\/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&h=150&q=80\",\"score\":\"4\"},{\"id\":\"2\",\"label\":\"Nathalie Syvak\",\"name\":\"Nathalie Syvak\",\"subtitle\":\"Verified Client\",\"role\":\"Verified Client\",\"badge\":\"5\",\"rating\":5,\"value\":\"Our real estate agent is Yulia Kravchenko, we are very pleased with her work and I would like to note her approach to the client. Starting from the first conversation, where I was asked all the necessary questions..\",\"review\":\"Our real estate agent is Yulia Kravchenko, we are very pleased with her work and I would like to note her approach to the client. Starting from the first conversation, where I was asked all the necessary questions..\",\"image\":\"https:\\/\\/images.unsplash.com\\/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=150&h=150&q=80\",\"avatar\":\"https:\\/\\/images.unsplash.com\\/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=150&h=150&q=80\",\"score\":\"3\"},{\"id\":\"3\",\"label\":\"Mike Mike\",\"name\":\"Mike Mike\",\"subtitle\":\"Verified Client\",\"role\":\"Verified Client\",\"badge\":\"5\",\"rating\":5,\"value\":\"Ultimate admiration! I wanted to know more about the real estate business in Dubai. God sent me a unique intelligent young lady Yulia Kravchenko, who has undoubtedly the utmost competence in this skill. Very content..\",\"review\":\"Ultimate admiration! I wanted to know more about the real estate business in Dubai. God sent me a unique intelligent young lady Yulia Kravchenko, who has undoubtedly the utmost competence in this skill. Very content..\",\"image\":\"https:\\/\\/images.unsplash.com\\/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&h=150&q=80\",\"avatar\":\"https:\\/\\/images.unsplash.com\\/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&h=150&q=80\"},{\"id\":\"4\",\"label\":\"Giuseppe Iorio\",\"name\":\"Giuseppe Iorio\",\"subtitle\":\"Verified Client\",\"role\":\"Verified Client\",\"badge\":\"5\",\"rating\":5,\"value\":\"Nadia is the person to talk with. She loves her job and is really prepared for any question you may have. Love makes business with her and hopefully we will make so many more..\",\"review\":\"Nadia is the person to talk with. She loves her job and is really prepared for any question you may have. Love makes business with her and hopefully we will make so many more..\",\"image\":\"https:\\/\\/images.unsplash.com\\/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&h=150&q=80\",\"avatar\":\"https:\\/\\/images.unsplash.com\\/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&h=150&q=80\"}]}', '2026-10-19 03:40:25', '2026-10-20 03:32:21'),
('home-stats', 'core-home', 'section', 'HomeStatsSection', 1, 2, '{\"sectionName\":\"2. Home Key Statistics Bar\",\"isVisible\":true,\"title\":\"Advisory Performance Metrics\",\"body\":\"<ul><li>500+ Families Advised<\\/li><li>AED 1.2B+ Transaction Value<\\/li><li>100% Client First Approach<\\/li><li>10+ Years of Experience<\\/li><\\/ul>\",\"bgColor\":\"accent-light\",\"items\":[{\"label\":\"500+\",\"value\":\"Families Advised\"},{\"label\":\"AED 1.2B+\",\"value\":\"Transaction Value\"},{\"label\":\"100%\",\"value\":\"Client First Approach\"},{\"label\":\"10+\",\"value\":\"Years of Experience\"}]}', '2026-10-19 03:40:25', '2026-10-20 02:29:29'),
('home-whoweare', 'core-home', 'text', 'WhoWeAreHomeSection', 1, 3, '{\"sectionName\":\"3. Who We Are Section\",\"isVisible\":true,\"subtitle\":\"WHO WE ARE\",\"title\":\"<h2>We don\'t sell properties. We build strategies.<\\/h2>\",\"body\":\"Our role is to understand your goals, analyse the market and guide you with independent advice that puts your interests first.\",\"buttonText\":\"LEARN MORE ABOUT US\",\"buttonUrl\":\"\\/about\",\"alignment\":\"left\",\"bgColor\":\"white\",\"items\":[{\"label\":\"Goal-Focused\",\"value\":\"Solutions aligned with your vision\",\"icon\":\"\\/g.png\"},{\"label\":\"Market Insight\",\"value\":\"Data-driven analysis for confident decisions\",\"icon\":\"\\/mar.png\"},{\"label\":\"Independent advice\",\"value\":\"Unbiased guidance that protects your Intersets.\",\"icon\":\"\\/ind.png\"}],\"images\":[{\"id\":\"whoweare-img-1\",\"url\":\"\\/whoweare.png\",\"alt\":\"Who We Are Villa Showcase\",\"caption\":\"Right Side Villa & Pool Showcase (\\/whoweare.png)\"}]}', '2026-10-19 03:40:25', '2026-10-20 02:32:10'),
('ins-cards', 'core-insights', 'section', 'InsightsCardsSection', 1, 2, '{\"sectionName\":\"2. Insights Cards Grid\",\"isVisible\":true,\"subtitle\":\"MARKET INSIGHTS\",\"title\":\"Intelligence that drives better decisions.\",\"buttonText\":\"Explore All Insights\",\"buttonUrl\":\"\\/market-insights\",\"bgColor\":\"white\",\"items\":[{\"label\":\"Market Outlook\",\"value\":\"dubai real estate market outlook 2024\",\"image\":\"\\/outlook.png\",\"link\":\"\\/market-insights\"},{\"label\":\"Investment Guide\",\"value\":\"villa vs apartment: which is right for you?\",\"image\":\"\\/invest.png\",\"link\":\"\\/market-insights\"},{\"label\":\"Buyer Guide\",\"value\":\"understanding payment plans in dubai\",\"image\":\"\\/buyer.png\",\"link\":\"\\/market-insights\"},{\"label\":\"Community Spotlight\",\"value\":\"why family living communities are in demand\",\"image\":\"\\/spotlight.png\",\"link\":\"\\/market-insights\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('ins-hero', 'core-insights', 'text', 'InsightsHeroSection', 1, 1, '{\"sectionName\":\"1. Insights Hero Section\",\"isVisible\":true,\"subtitle\":\"MARKET INSIGHTS\",\"title\":\"INTELLIGENCE THAT DRIVES BETTER DECISIONS.\",\"body\":\"Stay informed with the latest market trends, expert analysis and investment guides from across the UAE.\",\"buttonText\":\"EXPLORE ALL INSIGHTS\",\"buttonUrl\":\"\\/market-insights\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"ins-hero-img\",\"url\":\"\\/insight_hero.png\",\"alt\":\"Insights Hero Banner\",\"caption\":\"Dubai Skyline Insights (\\/insight_hero.png)\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('legal-cookie-content', 'legal-cookie-policy', 'text', 'LegalContentSection', 1, 2, '{\"sectionName\":\"Cookie Policy Document Body\",\"title\":\"Cookie Policy Details\",\"lastUpdated\":\"21 August 2026\",\"notice\":\"Note: This policy describes cookies this website may use once analytics and advertising tags are installed (e.g. Google Ads, Meta Pixel, LinkedIn Insight Tag). Before turning on any such tag for visitors in the EU\\/EEA or UK, GDPR\\/ePrivacy rules generally require a consent banner that blocks non-essential cookies until the visitor opts in \\u2014 this page alone does not satisfy that requirement. Update the list below to match the exact tools actually installed, and add a consent banner before running EU-facing ads or analytics.\",\"body\":\"<h2>1. What Are Cookies?<\\/h2>\\n<p>Cookies are small text files placed on your device when you visit a website. They help the site function, remember your preferences, and &mdash; where used for marketing &mdash; understand how visitors interact with ads and content. \\\"Similar technologies\\\" includes things like pixels, tags and local storage that work in a comparable way.<\\/p>\\n\\n<h2>2. Types of Cookies We Use<\\/h2>\\n<ul>\\n  <li><strong>Strictly Necessary<\\/strong><br\\/>Required for the website to function &mdash; for example, remembering that you\'ve opened the mobile menu or an enquiry form. These cannot be switched off without affecting core site functionality.<\\/li>\\n  <li><strong>Analytics &amp; Performance<\\/strong><br\\/>Help us understand how visitors use the site (pages viewed, time on page, general location at a city\\/country level) so we can improve it. These may be set by tools such as Google Analytics.<\\/li>\\n  <li><strong>Advertising &amp; Marketing<\\/strong><br\\/>Used to measure the performance of our paid advertising (Google Ads, Meta\\/Facebook and Instagram ads, LinkedIn ads) and to show you relevant remarketing ads if you\'ve previously visited our site. These are typically set by the advertising platform itself.<\\/li>\\n  <li><strong>Functional<\\/strong><br\\/>Remember choices you\'ve made (such as a form you\'ve partially filled in) to improve your experience on return visits.<\\/li>\\n<\\/ul>\\n\\n<h2>3. Third-Party Cookies<\\/h2>\\n<p>Some cookies on this Site may be set by third parties we work with, including advertising and analytics platforms (e.g. Google, Meta, LinkedIn) and embedded media (e.g. our lifestyle video player). These third parties are responsible for their own cookies and privacy practices; we recommend reviewing their respective privacy and cookie policies.<\\/p>\\n\\n<h2>4. Cookies and Your Region<\\/h2>\\n<ul>\\n  <li><strong>EU\\/EEA and UK visitors:<\\/strong> non-essential cookies (analytics, advertising, functional) should only be set with your prior consent, and you should be able to withdraw consent at any time.<\\/li>\\n  <li><strong>US visitors:<\\/strong> depending on your state, you may have the right to opt out of the \\\"sale\\\" or \\\"sharing\\\" of your data via cookies for cross-context behavioral advertising &mdash; see our Privacy Policy for how to exercise this.<\\/li>\\n  <li><strong>UAE\\/GCC visitors:<\\/strong> we aim to only use cookies as reasonably necessary and disclosed in this policy, consistent with the UAE Personal Data Protection Law.<\\/li>\\n<\\/ul>\\n\\n<h2>5. How to Control Cookies<\\/h2>\\n<ul>\\n  <li>Most browsers let you block or delete cookies via their settings menu &mdash; check your browser\'s help section for instructions.<\\/li>\\n  <li>You can opt out of Google\'s advertising cookies via <strong>Google Ads Settings<\\/strong>.<\\/li>\\n  <li>You can manage Meta\\/Facebook ad preferences via your <strong>Facebook Ad Preferences<\\/strong>.<\\/li>\\n  <li>You can opt out of many advertising networks at once via the <strong>Your Online Choices (EU)<\\/strong> or <strong>Digital Advertising Alliance (US)<\\/strong> opt-out pages.<\\/li>\\n  <li>Blocking essential cookies may prevent parts of this Site &mdash; such as our enquiry forms &mdash; from working correctly.<\\/li>\\n<\\/ul>\\n\\n<h2>6. Changes to This Policy<\\/h2>\\n<p>We may update this Cookie Policy as we add or change the tools this Site uses. The \\\"Last updated\\\" date above reflects the most recent revision.<\\/p>\\n\\n<h2>7. Contact Us<\\/h2>\\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br\\/>Email: <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a><br\\/>Phone \\/ WhatsApp: <a href=\\\"tel:+971524474422\\\">+971 52 447 4422<\\/a><\\/p>\"}', '2026-10-20 07:24:09', '2026-10-20 07:24:09'),
('legal-cookie-hero', 'legal-cookie-policy', 'text', 'LegalHeaderSection', 1, 1, '{\"sectionName\":\"Legal Page Header\",\"category\":\"LEGAL\",\"title\":\"Cookie Policy\",\"subtitle\":\"How we use cookies and similar technologies on this website, and how you can control them.\"}', '2026-10-20 07:24:09', '2026-10-20 07:24:09'),
('legal-disclaimer-content', 'legal-disclaimer', 'text', 'LegalContentSection', 1, 2, '{\"sectionName\":\"Disclaimer Document Body\",\"title\":\"Disclaimer Details\",\"lastUpdated\":\"21 August 2026\",\"notice\":\"This is a general disclaimer template. It is a starting point, not legal advice \\u2014 have it reviewed by a qualified lawyer before publishing, particularly given real estate advertising rules differ across the UAE\\/GCC, EU\\/EEA and USA.\",\"body\":\"<h2>1. General Information Only<\\/h2>\\n<p>The content on this website &mdash; including community descriptions, pricing, payment plans, rental yield ranges, and market commentary &mdash; is provided for general informational purposes only. It does not constitute an offer, solicitation, or recommendation to buy, sell, or invest in any property.<\\/p>\\n\\n<h2>2. No Guarantee of Returns, Yield or Appreciation<\\/h2>\\n<p>Any rental yield percentage, return on investment (ROI), or capital appreciation figure referenced on this Site is an <strong>indicative estimate<\\/strong> based on general market information at the time of publication. It is not a forecast, promise, or guarantee of future performance. Actual returns depend on factors outside our control, including market conditions, tenancy, service charges, and the specific unit purchased. Past performance of any community or developer is not a reliable indicator of future results.<\\/p>\\n\\n<h2>3. Not Financial, Legal, Tax or Immigration Advice<\\/h2>\\n<p>Nothing on this website constitutes financial, legal, tax, or immigration advice, including in relation to Golden Visa eligibility, mortgage suitability, or investment structuring. You should obtain independent professional advice specific to your circumstances before making any decision.<\\/p>\\n\\n<h2>4. Developer &amp; Property Information<\\/h2>\\n<p>Prices, availability, floor plans, payment plans, and handover dates referenced on this Site are supplied or derived from developer marketing materials (including, where applicable, Emaar Properties) and are subject to change by the developer without notice. We recommend confirming current figures directly with us before making any commitment.<\\/p>\\n\\n<h2>5. Regulatory Status<\\/h2>\\n<p>FS Real Estate Advisory is a real estate advisory firm operating under DED License No: 1589638. We are licensed to operate in Dubai\'s real estate market; we are not RERA, the Dubai Land Department, or any other government authority, and nothing on this Site should be read as an official government communication.<\\/p>\\n\\n<h2>6. Testimonials<\\/h2>\\n<p>Client testimonials published on this Site reflect the genuine, individual experience of that client at the time it was given. Testimonials are not necessarily representative of the experience of every client, and past client outcomes do not guarantee similar results for you.<\\/p>\\n\\n<h2>7. Third-Party Links<\\/h2>\\n<p>This Site may link to third-party websites for your convenience. We do not endorse and are not responsible for the content, accuracy, or practices of any third-party site.<\\/p>\\n\\n<h2>8. Accuracy of Information<\\/h2>\\n<p>While we take reasonable care to keep information on this Site accurate and up to date, we make no warranty as to its completeness or accuracy, and we accept no liability for any error or omission. See also our Terms &amp; Conditions for our limitation of liability.<\\/p>\\n\\n<h2>9. Contact Us<\\/h2>\\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br\\/>Email: <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a><br\\/>Phone \\/ WhatsApp: <a href=\\\"tel:+971524474422\\\">+971 52 447 4422<\\/a><\\/p>\"}', '2026-10-20 07:24:09', '2026-10-20 07:24:09'),
('legal-disclaimer-hero', 'legal-disclaimer', 'text', 'LegalHeaderSection', 1, 1, '{\"sectionName\":\"Legal Page Header\",\"category\":\"LEGAL\",\"title\":\"Disclaimer\",\"subtitle\":\"Important information about how to interpret the content on this website.\"}', '2026-10-20 07:24:09', '2026-10-20 07:24:09');
INSERT INTO `page_blocks` (`id`, `page_id`, `type`, `section_key`, `is_visible`, `order`, `content`, `created_at`, `updated_at`) VALUES
('legal-privacy-content', 'legal-privacy-policy', 'text', 'LegalContentSection', 1, 2, '{\"sectionName\":\"Privacy Policy Document Body\",\"title\":\"Privacy Policy Details\",\"lastUpdated\":\"21 August 2026\",\"notice\":\"This is a general template data protection policy. It covers the UAE Personal Data Protection Law (PDPL), the EU\\/UK General Data Protection Regulation (GDPR), and US state privacy laws (including California Consumer Privacy Act \\/ CCPA\\/CPRA) \\u2014 as you seem to operate globally and engage international buyers and investors. Have this reviewed by a qualified lawyer before publishing.\",\"body\":\"<h2>1. Who We Are<\\/h2>\\n<p>FS Real Estate Advisory is the trading name of FS Advisory for Real Estate L.L.C. (\\\"we\\\", \\\"us\\\", \\\"our\\\"), a company registered in Dubai, United Arab Emirates (DED License No: 1589638). This Privacy Policy explains how we handle personal data collected through our website (fsadvisory.ae), direct inquiries via email, phone, or messaging platforms, and through our interactions with clients, prospective investors, and visitors to our platform.<\\/p>\\n<p>Contact for privacy questions: <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a> | <a href=\\\"tel:+971524474422\\\">+971 52 447 4422<\\/a><\\/p>\\n\\n<h2>2. Personal Data We Collect<\\/h2>\\n<p>We collect personal data that you provide directly, and data about how you interact with our website, including:<\\/p>\\n<ul>\\n  <li><strong>Contact details<\\/strong> &mdash; such as full name, email address, phone number, country of residence.<\\/li>\\n  <li><strong>Property preferences<\\/strong> &mdash; details on your investment requirements (e.g. buying criteria, property types, budgets, timelines, preferred developers or communities).<\\/li>\\n  <li><strong>Communications<\\/strong> &mdash; records of calls, WhatsApp messages, emails, and notes from advisory consultations.<\\/li>\\n  <li><strong>Technical &amp; usage data<\\/strong> &mdash; IP address, browser type, device type, pages viewed, time spent on site, referral source, geolocation data at city\\/country level, and cookie identifiers.<\\/li>\\n  <li><strong>Advertising data<\\/strong> &mdash; information collected via advertising platforms (e.g. Google Ads, Meta\\/Facebook, LinkedIn) when you interact with our ads on outside websites, search engines, and social platforms.<\\/li>\\n  <li><strong>Data from third parties<\\/strong> &mdash; where developers, mortgage providers, or partners share information relevant to an instruction you have asked us to assist with.<\\/li>\\n<\\/ul>\\n\\n<h2>3. How We Use Your Data<\\/h2>\\n<ul>\\n  <li>To respond to your inquiries and deliver the real estate advisory services you request.<\\/li>\\n  <li>To send property recommendations, market updates, and relevant opportunities in Dubai\'s real estate market (including off-plan releases and developer presentations you opt into).<\\/li>\\n  <li>To connect you with accredited developers (Emaar, Nakheel, Sobha, etc.) or partner platforms if you are pursuing a specific property purchase.<\\/li>\\n  <li>To improve our website performance, content, and user experience.<\\/li>\\n  <li>To comply with legal, regulatory, and licensing obligations (including RERA\\/Dubai Land Department requirements where applicable).<\\/li>\\n  <li>To detect and prevent fraud or misuse of our services.<\\/li>\\n<\\/ul>\\n\\n<h2>4. Legal Basis for Processing (EU\\/EEA &amp; UK Visitors)<\\/h2>\\n<p>Where GDPR applies, we rely on your consent (e.g. for marketing communications and non-essential cookies), our legitimate interests (e.g. responding to inquiries, improving our platform, fraud prevention), or performance of a contract (e.g. once you formally engage us for a mandate). You may withdraw consent at any time without affecting the lawfulness of processing before withdrawal.<\\/p>\\n\\n<h2>5. Who We Share Data With<\\/h2>\\n<ul>\\n  <li><strong>Developers (e.g. Emaar and other Dubai developers)<\\/strong> &mdash; where necessary to progress a property enquiry, booking, or transaction on your behalf.<\\/li>\\n  <li><strong>Service providers<\\/strong> &mdash; mortgage consultants, legal advisors, conveyance agents, and property management companies we refer you to, with your prior knowledge and permission.<\\/li>\\n  <li><strong>Advertising &amp; analytics platforms<\\/strong> &mdash; Google, Meta, and similar platforms, which process data under their own privacy policies to help us deliver relevant advertising and measure performance.<\\/li>\\n  <li><strong>Internal providers<\\/strong> &mdash; hosting, CRM, and cloud communication tools we use to operate our business.<\\/li>\\n  <li><strong>Authorities<\\/strong> &mdash; where required by law, regulation, court order, or legal request (e.g. RERA, Dubai Land Department, courts).<\\/li>\\n<\\/ul>\\n<p>We do not sell your personal data. Where US State laws define a \\\"sale\\\" or \\\"share\\\" for cross-context behavioral advertising, refer to section 8 on your rights.<\\/p>\\n\\n<h2>6. Email &amp; WhatsApp Marketing<\\/h2>\\n<p>We send market updates and recommendations only to people who have expressly requested or opted in to receive marketing communications from us. We do not distribute spam or mass unverified lists.<\\/p>\\n<p>We never purchase, rent, lease or exchange email lists, and we do not scrape or harvest addresses from property portals, public registries or social media.<\\/p>\\n<p>Every marketing email contains an unsubscribe link, honored within 48 hours. You can also ask us to stop WhatsApp updates at any time with a simple reply.<\\/p>\\n\\n<h2>7. International Data Transfers<\\/h2>\\n<p>We are based in the UAE. If you are located in the EU\\/EEA, UK, or elsewhere, your data may be transferred to and processed in the UAE and other countries where our service providers operate. Where required, we rely on appropriate safeguards such as Standard Contractual Clauses or equivalent mechanisms for transfers.<\\/p>\\n\\n<h2>8. Your Rights<\\/h2>\\n<p>If you are in the EU\\/EEA or UK (GDPR): you have the right to access, correct, delete, restrict, or object to processing of your data, request data portability, withdraw consent, and lodge a complaint with your local data protection authority.<\\/p>\\n<p>If you are resident in the UAE: the UAE PDPL and equivalent laws grant you similar rights to access, correct, erase, and object to processing of your personal data, and to request restriction of processing.<\\/p>\\n<p>If you are in California or another US state with a comprehensive privacy law (CCPA\\/CPRA and similar): you have a right to know what personal data we collect, access it, delete it, correct inaccuracies, opt out of the \\\"sale\\\" or \\\"sharing\\\" of personal data for cross-context behavioral advertising, and not be discriminated against for exercising these rights.<\\/p>\\n<p>To exercise any of these rights, contact us at <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a>. We may need to verify your identity before handling a request.<\\/p>\\n\\n<h2>9. Data Retention<\\/h2>\\n<p>We retain personal data for as long as needed to provide our services, maintain business records, execute instructions (including UAE real estate documentation), and to comply with applicable records retention rules. Inactive inquiry data is archived and periodically deleted unless ongoing communications or transaction requirements require retention.<\\/p>\\n\\n<h2>10. Security<\\/h2>\\n<p>We use reasonable technical and organizational measures to protect your personal data, but no method of transmission or electronic storage is 100% secure. Use caution when sharing sensitive information online.<\\/p>\\n\\n<h2>11. Children\'s Privacy<\\/h2>\\n<p>Our services are directed at adults seeking property advisory services. We do not knowingly collect personal data from children.<\\/p>\\n\\n<h2>12. Changes to this Policy<\\/h2>\\n<p>We may update this Privacy Policy from time to time. The \\\"Last updated\\\" date at the top reflects the most recent revision. All updates will be published on this page.<\\/p>\\n\\n<h2>13. Contact Us<\\/h2>\\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br\\/>Website: <a href=\\\"https:\\/\\/fsadvisory.ae\\\">fsadvisory.ae<\\/a><br\\/>Email: <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a><br\\/>Phone \\/ WhatsApp: <a href=\\\"tel:+971524474422\\\">+971 52 447 4422<\\/a><\\/p>\"}', '2026-10-20 07:24:09', '2026-10-20 07:24:09'),
('legal-privacy-hero', 'legal-privacy-policy', 'text', 'LegalHeaderSection', 1, 1, '{\"sectionName\":\"Legal Page Header\",\"category\":\"LEGAL\",\"title\":\"Privacy Policy\",\"subtitle\":\"How we collect, use and protect your personal data.\"}', '2026-10-20 07:24:09', '2026-10-20 07:24:09'),
('legal-terms-content', 'legal-terms-conditions', 'text', 'LegalContentSection', 1, 2, '{\"sectionName\":\"Terms & Conditions Document Body\",\"title\":\"Terms & Conditions Details\",\"lastUpdated\":\"21 August 2026\",\"notice\":\"This is a general terms-of-use template for a Dubai-based real estate advisory business providing marketing and advisory for off-plan property. Adapt and have this reviewed by a qualified lawyer before publishing to ensure it accurately reflects your client agreement terms and broker\\/agency relationship.\",\"body\":\"<h2>1. Acceptance of These Terms<\\/h2>\\n<p>By access or use of the FS Real Estate Advisory website or the services we offer (from here \\\"Site\\\"), or by engaging us for advisory services, you agree to be bound by these Terms &amp; Conditions. If you do not agree, please do not use the Site or our services.<\\/p>\\n\\n<h2>2. Who We Are<\\/h2>\\n<p>FS Real Estate Advisory is the trading name of FS Advisory for Real Estate L.L.C., a licensed real estate company registered in Dubai, United Arab Emirates (DED License No: 1589638). We provide independent advisory and curation for Dubai\'s leading developers &mdash; we are an advisory intermediary, not the developer, seller, or principal counter-party in any transaction we assist with.<\\/p>\\n\\n<h2>3. Our Role &amp; Fees<\\/h2>\\n<p>Our advisory services are generally free to buyers and investors &mdash; commission or referral remuneration is typically paid by the relevant developer or seller entity upon successful completion of your transaction. If any bespoke advisory service (such as detailed legal structuring, independent snagging, or property management) carries a separate fee, this will always be discussed and agreed with you before we engage together.<\\/p>\\n\\n<h2>4. No Professional, Legal, Financial or Investment Advice<\\/h2>\\n<p>Nothing on this website or in our communications constitutes binding legal, tax, financial, or investment advice. FS Real Estate Advisory is purely a property advisory and marketing consultant, operating under general market information and data sourced from developers and official government sources. You should always consult independent licensed professionals (lawyer, tax advisor, certified accountant) before committing to any property purchase, investment, or contract.<\\/p>\\n\\n<h2>5. Acceptable Use of This Site<\\/h2>\\n<p>You agree not to:<\\/p>\\n<ul>\\n  <li>Use this Site for any unlawful purpose or in violation of applicable laws.<\\/li>\\n  <li>Attempt to gain unauthorized access to our hosting, servers, networks, or databases.<\\/li>\\n  <li>Scrape, copy, or reproduce Site content for commercial purposes without our written permission.<\\/li>\\n  <li>Submit false, misleading, or fraudulent information through our forms or contact channels.<\\/li>\\n  <li>Use the Site to transmit malware or engage in any activity that damages the Site\'s operation.<\\/li>\\n<\\/ul>\\n\\n<h2>6. Intellectual Property<\\/h2>\\n<p>All text, graphics, logos, and other content on this Site (other than third-party developer imagery and content used with permission or under fair use) is owned by or licensed to FS Real Estate Advisory and may not be reproduced without our written consent.<\\/p>\\n\\n<h2>7. Third-Party Content &amp; Links<\\/h2>\\n<p>This Site may reference or display content from third-party developers (including Emaar Properties) and links to third-party websites. We do not control and are not responsible for the accuracy, reliability, or content of third-party material. Any property information sourced from a developer is subject to change by the developer without notice.<\\/p>\\n\\n<h2>8. Submissions Through Our Forms<\\/h2>\\n<p>When you submit an enquiry, you confirm the information you provide is accurate and that you consent to being contacted by phone, email, or WhatsApp regarding your enquiry, in line with our Privacy Policy.<\\/p>\\n\\n<h2>9. Limitation of Liability<\\/h2>\\n<p>To the fullest extent permitted by law, FS Real Estate Advisory is not liable for any indirect, incidental, or consequential loss arising from your use of this Site or reliance on any information published on it, including indicative pricing, yield estimates, or appreciation projections that do not materialize as expected. Nothing in these Terms excludes liability that cannot be excluded under applicable law.<\\/p>\\n\\n<h2>10. Indemnification<\\/h2>\\n<p>You agree to indemnify and hold FS Real Estate Advisory harmless from any claims or demands arising from your misuse of the Site or breach of these Terms.<\\/p>\\n\\n<h2>11. Governing Law &amp; Jurisdiction<\\/h2>\\n<p>These Terms are governed by the laws of the United Arab Emirates and, where applicable, the Emirate of Dubai. Any disputes arising from these Terms or your use of the Site shall be subject to the exclusive jurisdiction of the courts of Dubai, UAE, without prejudice to any mandatory consumer protection rights you may have under the law of your own country of residence.<\\/p>\\n\\n<h2>12. Changes to These Terms<\\/h2>\\n<p>We may update these Terms from time to time. Continued use of the Site after changes are posted constitutes acceptance of the updated Terms.<\\/p>\\n\\n<h2>13. Contact Us<\\/h2>\\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br\\/>Website: <a href=\\\"https:\\/\\/fsadvisory.ae\\\">fsadvisory.ae<\\/a><br\\/>Email: <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a><br\\/>Phone \\/ WhatsApp: <a href=\\\"tel:+971524474422\\\">+971 52 447 4422<\\/a><\\/p>\"}', '2026-10-20 07:24:09', '2026-10-20 07:24:09'),
('legal-terms-hero', 'legal-terms-conditions', 'text', 'LegalHeaderSection', 1, 1, '{\"sectionName\":\"Legal Page Header\",\"category\":\"LEGAL\",\"title\":\"Terms & Conditions\",\"subtitle\":\"The terms that apply when you use our website or engage our advisory services.\"}', '2026-10-20 07:24:09', '2026-10-20 07:24:09'),
('mkt-grid', 'core-market-insights', 'section', 'MarketInsightsGridSection', 1, 2, '{\"sectionName\":\"2. Market Insights Filter & Grid\",\"isVisible\":true,\"title\":\"Market Insights & Research Grid\",\"body\":\"Filter and search through our comprehensive library of Dubai real estate reports.\",\"bgColor\":\"white\",\"items\":[{\"label\":\"DUBAI REAL ESTATE MARKET OUTLOOK 2026\",\"subtitle\":\"JAN 10, 2026\",\"badge\":\"MARKET OUTLOOK\",\"value\":\"Key trends, price movements and what investors should watch this year.\",\"image\":\"\\/marketoutlook2.png\"},{\"label\":\"VILLA VS APARTMENT: WHICH IS RIGHT FOR YOU?\",\"subtitle\":\"JAN 28, 2026\",\"badge\":\"BUYER GUIDES\",\"value\":\"A complete comparison to help you make the right choice for your lifestyle.\",\"image\":\"\\/buyersguide2.png\"},{\"label\":\"UNDERSTANDING PAYMENT PLANS IN DUBAI\",\"subtitle\":\"DEC 15, 2026\",\"badge\":\"INVESTMENT GUIDES\",\"value\":\"Types of payment plans and how to choose wisely for your investment.\",\"image\":\"\\/investment guide.png\"},{\"label\":\"WHY FAMILY LIVING COMMUNITIES ARE IN DEMAND\",\"subtitle\":\"JAN 10, 2026\",\"badge\":\"COMMUNITY INSIGHT\",\"value\":\"What makes these communities ideal for the future of family life.\",\"image\":\"\\/community spotlight.png\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('mkt-hero', 'core-market-insights', 'text', 'MarketInsightsHeroSection', 1, 1, '{\"sectionName\":\"1. Market Insights Hero Section\",\"isVisible\":true,\"subtitle\":\"MARKET INTELLIGENCE\",\"title\":\"INSIGHTS THAT KEEP YOU AHEAD\",\"body\":\"Stay informed with the latest market trends, expert analysis and investment guides from across the UAE.\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"mkt-hero-img\",\"url\":\"\\/marketinsight_hero.png\",\"alt\":\"Market Insights Hero Banner\",\"caption\":\"Market Insights Architecture (\\/marketinsight_hero.png)\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('opp-categories', 'core-opportunities', 'section', 'OpportunitiesSection', 1, 2, '{\"sectionName\":\"2. Explore Opportunities By\",\"isVisible\":true,\"title\":\"EXPLORE OPPORTUNITIES BY\",\"subtitle\":\"OPPORTUNITIES\",\"body\":\"Discover properties and communities that match your lifestyle, your goals, and your vision for the future.\",\"buttonText\":\"visit properties.fsadvisory.ae\",\"buttonUrl\":\"https:\\/\\/properties.fsadvisory.ae\",\"bgColor\":\"white\",\"items\":[{\"label\":\"Family Living\",\"value\":\"Communities designed for families and long-term happiness.\",\"image\":\"\\/fam_livin.png\",\"icon\":\"\\/Layer_1.png\"},{\"label\":\"Investment\",\"value\":\"High-potential opportunities focused on capital growth and rental returns.\",\"image\":\"\\/investment.png\",\"icon\":\"\\/Layer_1 (1).png\"},{\"label\":\"Luxury\",\"value\":\"Exceptional properties for those who seek the finest in lifestyle and design.\",\"image\":\"\\/luxury.png\",\"icon\":\"\\/Layer_1 (2).png\"}],\"images\":[{\"id\":\"opp-laptop-ss\",\"url\":\"\\/laptop_Ss.png\",\"alt\":\"FS Advisory Platform Screenshot\",\"caption\":\"Platform Screenshot (\\/laptop_Ss.png)\"},{\"id\":\"opp-laptop-frame\",\"url\":\"\\/laptopimg.png\",\"alt\":\"Laptop Frame Overlay\",\"caption\":\"Laptop Bezel Frame (\\/laptopimg.png)\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('opp-hero', 'core-opportunities', 'text', 'OpportunitiesHeroSection', 1, 1, '{\"sectionName\":\"1. Opportunities Hero Section\",\"isVisible\":true,\"title\":\"CURATED REAL ESTATE\",\"subtitle\":\"OPPORTUNITIES\",\"body\":\"Every opportunity is evaluated through our proprietary framework to ensure it aligns with your goals for lifestyle and value\",\"buttonText\":\"EXPLORE OPPORTUNITIES\",\"buttonUrl\":\"\\/opportunities\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"opp-hero-img\",\"url\":\"\\/opportunityhero.png\",\"alt\":\"Curated Opportunities\",\"caption\":\"Opportunity Hero (\\/opportunityhero.png)\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('opp-platform', 'core-opportunities', 'section', 'OpportunitiesPlatformSection', 1, 3, '{\"sectionName\":\"3. Platform Showcase & Key Pillars\",\"isVisible\":true,\"subtitle\":\"OPPORTUNITIES\",\"title\":\"EXPLORE ALL OPPORTUNITIES\",\"body\":\"ON OUR DEDICATED PLATFORM.\",\"buttonText\":\"visit properties.fsadvisory.ae\",\"buttonUrl\":\"https:\\/\\/properties.fsadvisory.ae\",\"bgColor\":\"white\",\"items\":[{\"label\":\"Expert Analysis\",\"subtitle\":\"Data-Driven Insight\",\"value\":\"For Every Opportunity\",\"icon\":\"\\/expert_analysis.png\"},{\"label\":\"Transparent Process\",\"subtitle\":\"Clear Information And\",\"value\":\"Complete Transparency.\",\"icon\":\"\\/transparent.png\"},{\"label\":\"Better Decisions\",\"subtitle\":\"Guidance That Helps You\",\"value\":\"Invest With Confidence\",\"icon\":\"\\/better_dec.png\"}],\"images\":[{\"id\":\"plat-laptop-ss\",\"url\":\"\\/laptop_Ss.png\",\"alt\":\"FS Advisory Platform Screenshot\",\"caption\":\"Platform Screenshot (\\/laptop_Ss.png)\"},{\"id\":\"plat-laptop-frame\",\"url\":\"\\/laptopimg.png\",\"alt\":\"Laptop Frame Overlay\",\"caption\":\"Laptop Bezel Frame (\\/laptopimg.png)\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('serv-disciplines', 'core-services', 'section', 'ServicesDisciplinesSection', 1, 2, '{\"sectionName\":\"2. Six Core Advisory Disciplines & Banner\",\"isVisible\":true,\"title\":\"Every service your investment in the UAE will ever need, under one advisory\",\"subtitle\":\"Six disciplines, one point of contact nothing gets missed.\",\"buttonText\":\"View All Services\",\"buttonUrl\":\"\\/services\",\"bannerTitle\":\"Need A Service Tailored To Your Needs?\",\"bannerBody\":\"Tell us where you\'re starting from we\'ll map the advisory, legal and visa steps that apply to you.\",\"bannerButtonText\":\"Book Strategy Session\",\"bannerButtonUrl\":\"\\/contact\",\"bgColor\":\"white\",\"items\":[{\"badge\":\"01\",\"label\":\"Property Advisory\",\"value\":\"Independent advisory for buying, investing and building a resilient property portfolio.\",\"link\":\"\\/services\"},{\"badge\":\"02\",\"label\":\"Property Management\",\"value\":\"End-to-end management for residential and investment properties, handled with care.\",\"link\":\"\\/services\"},{\"badge\":\"03\",\"label\":\"Golden Visa Assistance\",\"value\":\"We help you secure your UAE Golden Visa through qualifying property investment.\",\"link\":\"\\/services\"},{\"badge\":\"04\",\"label\":\"Investor Visa Assistance\",\"value\":\"Guidance and support for investor visa pathways and long-term residency in the UAE.\",\"link\":\"\\/services\"},{\"badge\":\"05\",\"label\":\"Power of Attorney\",\"value\":\"Secure and reliable Power of Attorney services, prepared and executed in the UAE.\",\"link\":\"\\/services\"},{\"badge\":\"06\",\"label\":\"Estate & Succession Planning\",\"value\":\"Wills, asset protection and succession planning built around peace of mind.\",\"link\":\"\\/services\"}],\"images\":[{\"id\":\"serv-monogram\",\"url\":\"\\/fs.png\",\"alt\":\"FS Monogram Watermark\",\"caption\":\"FS Watermark & Monogram Asset (\\/fs.png)\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25'),
('serv-hero', 'core-services', 'text', 'ServicesHeroSection', 1, 1, '{\"sectionName\":\"1. Services Hero Section\",\"isVisible\":true,\"title\":\"COMPREHENSIVE SERVICES, BEYOND REAL ESTATE\",\"subtitle\":\"COMPREHENSIVE SERVICES\",\"body\":\"From advisory and management to legal and immigration support, our services are designed to protect your interests and simplify your journey across the UAE.\",\"buttonText\":\"BOOK STRATEGY SESSION\",\"buttonUrl\":\"\\/contact\",\"secondaryButtonText\":\"VIEW OUR SERVICES\",\"secondaryButtonUrl\":\"#services-list\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"serv-hero-img\",\"url\":\"\\/servicehero.png\",\"alt\":\"Luxury Architecture & Interior\",\"caption\":\"Services Hero Background (\\/servicehero.png)\"}]}', '2026-10-19 03:40:25', '2026-10-19 03:40:25');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view pages', 'web', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(2, 'view pages', 'api', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(3, 'create pages', 'web', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(4, 'create pages', 'api', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(5, 'edit pages', 'web', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(6, 'edit pages', 'api', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(7, 'delete pages', 'web', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(8, 'delete pages', 'api', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(9, 'publish pages', 'web', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(10, 'publish pages', 'api', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(11, 'manage media', 'web', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(12, 'manage media', 'api', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(13, 'view consultations', 'web', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(14, 'view consultations', 'api', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(15, 'manage settings', 'web', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(16, 'manage settings', 'api', '2026-10-19 03:40:24', '2026-10-19 03:40:24');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'web', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(2, 'Super Admin', 'api', '2026-10-19 03:40:24', '2026-10-19 03:40:24'),
(3, 'Admin', 'web', '2026-10-19 03:40:24', '2026-10-19 03:40:24');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 3),
(3, 3),
(5, 3),
(7, 3),
(9, 3),
(11, 3),
(13, 3),
(15, 3);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`value`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'search_engine_indexing', '\"0\"', '2026-10-20 00:31:31', '2026-10-20 00:32:08');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'FS Advisory Admin', 'admin@fsadvisory.ae', NULL, '$2y$12$LSQE0kHg3TDXHkOLRj664.IzdQ1KoBusyaxLMdYy/5IdYSIWCQlOC', NULL, '2026-10-19 03:40:25', '2026-10-19 03:40:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `consultations`
--
ALTER TABLE `consultations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `hero_slides`
--
ALTER TABLE `hero_slides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media_files`
--
ALTER TABLE `media_files`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `oauth_access_tokens`
--
ALTER TABLE `oauth_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_access_tokens_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_auth_codes`
--
ALTER TABLE `oauth_auth_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_auth_codes_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_clients_owner_type_owner_id_index` (`owner_type`,`owner_id`);

--
-- Indexes for table `oauth_device_codes`
--
ALTER TABLE `oauth_device_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `oauth_device_codes_user_code_unique` (`user_code`),
  ADD KEY `oauth_device_codes_user_id_index` (`user_id`),
  ADD KEY `oauth_device_codes_client_id_index` (`client_id`);

--
-- Indexes for table `oauth_refresh_tokens`
--
ALTER TABLE `oauth_refresh_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

--
-- Indexes for table `page_blocks`
--
ALTER TABLE `page_blocks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `page_blocks_page_id_foreign` (`page_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_settings_key_unique` (`key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `consultations`
--
ALTER TABLE `consultations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hero_slides`
--
ALTER TABLE `hero_slides`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `page_blocks`
--
ALTER TABLE `page_blocks`
  ADD CONSTRAINT `page_blocks_page_id_foreign` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
