-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 04, 2026 at 06:20 AM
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
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `category` varchar(255) DEFAULT 'Buyer Guide',
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'What Does \"Off-Plan\" Actually Mean?', 'Buying off-plan means purchasing a property before it is constructed or during its construction phase, directly from the developer based on architectural drawings, specifications, and building timelines.', 'Buyer Guide', 1, 1, '2026-10-26 02:08:44', '2026-10-26 02:08:44'),
(2, 'How Do Off-Plan Payment Plans Typically Work?', 'Developers offer structured payment plans tied to construction milestones. You pay an initial down payment (usually 10–20%), followed by linked installments throughout construction, and settle the final balance upon completion or through a post-handover plan.', 'Buyer Guide', 2, 1, '2026-10-26 02:08:44', '2026-10-26 02:08:44'),
(3, 'Can Foreigners Buy Off-Plan Property in Dubai?', 'Yes. Foreign nationals can buy freehold off-plan properties in designated investment zones across Dubai, with 100% foreign ownership rights and qualification for UAE residency visas based on property value.', 'Buyer Guide', 3, 1, '2026-10-26 02:08:44', '2026-10-26 02:08:44'),
(4, 'What Protections Exist for Off-Plan Buyers in Dubai?', 'All off-plan projects must be registered with RERA (Real Estate Regulatory Agency). Buyer funds are safeguarded in an official government-monitored escrow account, released to the developer only as construction stages are verified.', 'Buyer Guide', 4, 1, '2026-10-26 02:08:44', '2026-10-26 02:08:44'),
(5, 'Can I Sell an Off-Plan Property Before Handover?', 'Yes, off-plan properties can be resold on the secondary market once a minimum percentage (usually 30–40% depending on the developer) has been paid and a No Objection Certificate (NOC) is obtained.', 'Buyer Guide', 5, 1, '2026-10-26 02:08:44', '2026-10-26 02:08:44'),
(6, 'What Fees Are Involved in Buying Off-Plan in Dubai?', 'Key fees include the 4% Dubai Land Department (DLD) transfer fee, Oqood registration fee (AED 3,000–5,000), and developer administrative fees. Buying direct via advisory incurs 0% agency commission on primary launches.', 'Buyer Guide', 6, 1, '2026-10-26 02:08:44', '2026-10-26 02:08:44');

-- --------------------------------------------------------

--
-- Table structure for table `global_sections`
--

CREATE TABLE `global_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `section_key` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT 'Home Page',
  `screenshot` varchar(255) DEFAULT NULL,
  `blade_view` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `global_sections`
--

INSERT INTO `global_sections` (`id`, `name`, `section_key`, `category`, `screenshot`, `blade_view`, `description`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Home - Key Statistics Counter', 'home-stats', 'Home Page', '/uploads/global-sections/gs_home_stats.png', 'partials.global_sections.home-stats', '4-Metric statistics bar showcasing Families Advised, Transaction Value, and Experience.', 2, 1, '2026-11-02 03:19:54', '2026-11-03 01:34:00'),
(2, 'About - Global Markets (Dubai, Karachi, Miami)', 'about-markets', 'About Page', '/uploads/global-sections/gs_about_markets.png', 'partials.global_sections.about-markets', '3 international market cards with city photography and regional coverage details.', 11, 1, '2026-11-02 04:35:40', '2026-11-03 01:34:00'),
(3, 'Opportunities - Explore by Category', 'explore-opportunities', 'Opportunities Page', '/uploads/global-sections/gs_opportunities_categories.png', 'partials.global_sections.opportunities-categories', '3 lifestyle categories: Family Living, Investment, and Luxury properties.', 19, 1, '2026-11-02 05:30:40', '2026-11-03 01:34:00'),
(6, 'Home - Who We Are (3 Pillars)', 'home-whoweare', 'Home Page', '/uploads/global-sections/gs_home_whoweare.png', 'partials.global_sections.home-whoweare', '3 core value feature pillars (Goal-Focused, Market Insight, Independent Advice).', 3, 1, '2026-11-03 01:34:00', '2026-11-03 01:34:00'),
(7, 'Home - Featured Opportunities', 'home-opportunities', 'Home Page', '/uploads/global-sections/gs_home_opportunities.png', 'partials.global_sections.home-opportunities', '3 curated luxury property showcase cards (The Valley, Grand Polo Club, Dubai Hills).', 4, 1, '2026-11-03 01:34:00', '2026-11-03 01:34:00'),
(8, 'Home - Off-Plan Investment Showcase', 'home-offplan', 'Home Page', '/uploads/global-sections/gs_home_offplan.png', 'partials.global_sections.home-offplan', 'Dark luxury off-plan showcase banner with investment thesis and private booking.', 5, 1, '2026-11-03 01:34:00', '2026-11-03 01:34:00'),
(9, 'Home - Client Reviews Carousel', 'home-reviews', 'Home Page', '/uploads/global-sections/gs_home_reviews.png', 'partials.global_sections.home-reviews', 'Verified high-net-worth client testimonials carousel with ratings.', 6, 1, '2026-11-03 01:34:00', '2026-11-03 01:34:00'),
(10, 'Home - Buyer Guide & FAQs', 'home-faqs', 'Home Page', '/uploads/global-sections/gs_home_faqs.png', 'partials.global_sections.home-faqs', 'Interactive 2-column buyer guide FAQ accordion covering off-plan, visa, and escrow.', 7, 1, '2026-11-03 01:34:00', '2026-11-03 01:34:00'),
(12, 'About - Key Stats Counter', 'about-stats', 'About Page', '/uploads/global-sections/gs_about_stats.png', 'partials.global_sections.about-stats', 'About page 4-metric statistics bar with client-first performance figures.', 9, 1, '2026-11-03 01:34:00', '2026-11-03 01:34:00'),
(13, 'About - Our Values (4 Cards)', 'about-values', 'About Page', '/uploads/global-sections/gs_about_values.png', 'partials.global_sections.about-values', '4 foundational values cards (Client First, Integrity, Excellence, Long-Term Thinking).', 10, 1, '2026-11-03 01:34:00', '2026-11-03 01:34:00'),
(15, 'Advisory - 5-Step Advisory Framework', 'advisory-framework', 'Advisory Page', '/uploads/global-sections/gs_advisory_framework.png', 'partials.global_sections.advisory-framework', '5 sequential advisory steps (Understand, Analyse, Curate, Advise, Support) with custom icons.', 13, 1, '2026-11-03 01:34:00', '2026-11-03 01:34:00'),
(16, 'Advisory - Who We Work With', 'advisory-whoweworkwith', 'Advisory Page', '/uploads/global-sections/gs_advisory_whoweworkwith.png', 'partials.global_sections.advisory-whoweworkwith', '3 client profile cards: Families, High-Yield Investors, and Global HNW Clients.', 14, 1, '2026-11-03 01:34:00', '2026-11-03 01:34:00'),
(18, 'Services - Six Disciplines Grid', 'services-disciplines', 'Services Page', '/uploads/global-sections/gs_services_disciplines.png', 'partials.global_sections.services-disciplines', '6 core advisory disciplines (Property Advisory, Off-Plan, Investor Visa, Golden Visa, POA, Management).', 16, 1, '2026-11-03 01:34:00', '2026-11-03 01:34:00'),
(19, 'Services - Strategy Consultation Banner', 'consultation-banner', 'Services Page', '/uploads/global-sections/gs_services_consultation.png', 'partials.global_sections.consultation-banner', 'Dark luxury full-width callout banner with direct WhatsApp and booking buttons.', 17, 1, '2026-11-03 01:34:00', '2026-11-03 01:34:00'),
(21, 'Opportunities - Digital Platform Showcase', 'opportunities-platform', 'Opportunities Page', '/uploads/global-sections/gs_opportunities_platform.png', 'partials.global_sections.opportunities-platform', 'Proprietary digital platform presentation with photorealistic laptop mockup.', 20, 1, '2026-11-03 01:34:00', '2026-11-03 01:34:00'),
(22, 'Opportunities - Platform Features', 'opportunities-features', 'Opportunities Page', '/uploads/global-sections/gs_opportunities_features.png', 'partials.global_sections.opportunities-features', '3 core technology highlights: Expert Analysis, Transparent Process, Better Decisions.', 21, 1, '2026-11-03 01:34:00', '2026-11-03 01:34:00'),
(24, 'Insights - Market Intelligence Articles Grid', 'insights-cards', 'Insights Page', '/uploads/global-sections/gs_insights_cards.png', 'partials.global_sections.insights-cards', '4 featured intelligence reports: Market Outlook, Villa vs Apt, Payment Plans, Community Spotlight.', 23, 1, '2026-11-03 01:34:00', '2026-11-03 01:34:00');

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
(15, '2026_10_20_091659_add_canonical_url_to_pages_table', 2),
(16, '2026_10_29_161500_create_global_sections_and_page_link_table', 3);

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
  `page_name` varchar(255) DEFAULT NULL,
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
  `global_sections` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`global_sections`)),
  `last_edited` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `page_name`, `title`, `slug`, `status`, `template`, `is_fixed`, `author`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `global_sections`, `last_edited`, `created_at`, `updated_at`) VALUES
('core-about', 'About FS Advisory', 'About FS Advisory', 'about', 'Published', 'About', 1, 'FS Core System', 'About Us | FS Advisory', 'Learn more about FS Advisory', NULL, 'https://fsadvisory.ae/about', '[\"explore-opportunities\"]', 'Just now', '2026-10-19 03:40:25', '2026-11-03 03:07:54'),
('core-advisory', 'Advisory Services', 'Advisory Services', 'advisory', 'Published', 'Advisory', 1, 'FS Core System', NULL, NULL, NULL, 'https://fsadvisory.ae/advisory', '[]', 'Just now', '2026-10-19 03:40:25', '2026-11-03 03:07:54'),
('core-contact', 'Contact Us', 'Contact Us', 'contact', 'Published', 'Contact', 1, 'FS Core System', 'Contact Us | Book Strategy Session FS Real Estate', 'Book a 30-minute confidential strategy session with senior property advisors in Business Bay, Dubai.', 'contact fs advisory, real estate consultation dubai, business bay office', 'https://fsadvisory.ae/contact', NULL, 'Just now', '2026-10-19 03:40:25', '2026-11-03 03:07:54'),
('core-home', 'Home Page', 'Home Page', 'home', 'Published', 'Home', 1, 'FS Core System', NULL, NULL, NULL, 'https://fsadvisory.ae/', NULL, 'Just now', '2026-10-19 03:40:25', '2026-11-03 03:07:54'),
('core-insights', 'Insights', 'Insights', 'insights', 'Published', 'Insights', 1, 'FS Core System', 'Insights | Dubai Real Estate Market Intelligence', 'Stay informed with the latest market trends, expert analysis, and investment guides across Dubai.', 'dubai real estate market insights, property investment guide', 'https://fsadvisory.ae/insights', NULL, 'Just now', '2026-10-19 03:40:25', '2026-11-03 03:07:54'),
('core-opportunities', 'Opportunities', 'Opportunities', 'opportunities', 'Published', 'Opportunities', 1, 'FS Core System', 'Opportunities | Curated Dubai Property Investment Opportunities', 'Explore curated off-plan and luxury property opportunities across Dubai.', 'dubai property opportunities, off-plan projects, emaar properties', 'https://fsadvisory.ae/opportunities', NULL, 'Just now', '2026-10-19 03:40:25', '2026-11-03 03:07:54'),
('core-services', 'Services', 'Services', 'services', 'Published', 'Services', 1, 'FS Core System', 'Services | Complete Advisory, Management & Legal Services Dubai', 'From property advisory and management to Golden Visa assistance and succession planning across the UAE.', 'dubai real estate services, property management dubai, golden visa assistance, power of attorney uae', 'https://fsadvisory.ae/services', NULL, 'Just now', '2026-10-19 03:40:25', '2026-11-03 03:07:54'),
('legal-cookie-policy', 'Cookie Policy', 'Cookie Policy', 'cookie-policy', 'Published', 'Legal', 1, 'FS Core System', 'Cookie Policy | FS Real Estate Advisory Dubai', 'Understand how cookies and tracking technologies are utilized across the FS Real Estate Advisory website.', 'cookie policy, cookies, tracking technologies, analytics, advertising tags, fs advisory', 'https://fsadvisory.ae/cookie-policy', NULL, NULL, '2026-10-20 07:24:09', '2026-11-03 03:07:54'),
('legal-disclaimer', 'Disclaimer', 'Disclaimer', 'disclaimer', 'Published', 'Legal', 1, 'FS Core System', 'Disclaimer | FS Real Estate Advisory Dubai', 'Important disclosures, general information statements, and regulatory details regarding FS Real Estate Advisory.', 'disclaimer, real estate disclaimer, investment disclosure, uae real estate rules, fs advisory', 'https://fsadvisory.ae/disclaimer', NULL, NULL, '2026-10-20 07:24:09', '2026-11-03 03:07:54'),
('legal-privacy-policy', 'Privacy Policy', 'Privacy Policy', 'privacy-policy', 'Published', 'Legal', 1, 'FS Core System', 'Privacy Policy | FS Real Estate Advisory Dubai', 'Learn how FS Real Estate Advisory collects, uses, and protects your personal data in accordance with UAE PDPL and GDPR.', 'privacy policy, data protection, uae pdpl, gdpr, fs advisory privacy', 'https://fsadvisory.ae/privacy-policy', NULL, NULL, '2026-10-20 07:24:09', '2026-11-03 03:07:54'),
('legal-terms-conditions', 'Terms & Conditions', 'Terms & Conditions', 'terms-conditions', 'Published', 'Legal', 1, 'FS Core System', 'Terms & Conditions | FS Real Estate Advisory Dubai', 'Review the Terms & Conditions governing your use of the FS Real Estate Advisory platform and advisory services.', 'terms and conditions, terms of use, legal agreement, real estate advisory terms, fs advisory', 'https://fsadvisory.ae/terms-conditions', NULL, NULL, '2026-10-20 07:24:09', '2026-11-03 03:07:54'),
('service-fffff-1793690670', 'fffff', 'fffff', 'fffff', 'Published', 'Service', 0, 'FS Advisory Admin', 'fffff | FS Real Estate Advisory Dubai', 'Explore comprehensive fffff solutions engineered for high-net-worth investors across Dubai and the UAE.', 'fffff, dubai real estate, luxury property advisory, fs advisory', 'https://fsadvisory.ae/services/fffff', '[]', '2026-11-03 07:24:30', '2026-11-03 02:24:30', '2026-11-03 03:07:54');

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
('about-hero', 'core-about', 'text', 'AboutHeroSection', 1, 1, '{\"sectionName\":\"1. About Hero Section\",\"isVisible\":true,\"subtitle\":\"ABOUT FS ADVISORY\",\"title\":\"WE EXIST TO BRING CLARITY, INTEGRITY AND STRATEGY TO REAL ESTATE DECISIONS\",\"body\":\"FS Advisory was founded on a simple belief \\u2014 that real estate decisions are too important to be based on sales pressure or incomplete information.\\r\\n\\r\\nWe are here to guide families and investors to build wealth and a better life through property.\",\"buttonText\":\"READ MORE\",\"buttonUrl\":\"\\/contact\",\"images\":[{\"id\":\"abt-img-1\",\"url\":\"\\/about_hero.png\",\"alt\":\"FS Advisory Office\",\"caption\":\"FS Office (\\/about_hero.png)\"}],\"page_name\":\"WE EXIST TO BRING CLARITY, INTEGRITY AND STRATEGY TO REAL ESTATE DECISIONS\",\"heading\":\"WE EXIST TO BRING CLARITY, INTEGRITY AND STRATEGY TO REAL ESTATE DECISIONS\",\"image\":\"\\/about_hero.png\"}', '2026-10-19 03:40:25', '2026-11-02 04:36:42'),
('about-markets', 'core-about', 'section', 'AboutMarketsSection', 1, 4, '{\"sectionName\":\"4. Our Markets\",\"heading\":\"OUR MARKETS\",\"title\":\"OUR MARKETS\",\"subtitle\":\"GLOBAL REACH\",\"items\":[{\"title\":\"Dubai, UAE\",\"figure\":\"Dubai, UAE\",\"label\":\"Dubai, UAE\",\"text\":\"\",\"value\":\"\",\"description\":\"\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/dubai.png\",\"link\":\"\",\"icon\":\"\\/dubai.png\"},{\"title\":\"Karachi, Pakistan\",\"figure\":\"Karachi, Pakistan\",\"label\":\"Karachi, Pakistan\",\"text\":\"\",\"value\":\"\",\"description\":\"\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/karachi.png\",\"link\":\"\",\"icon\":\"\\/karachi.png\"},{\"title\":\"Miami, USA\",\"figure\":\"Miami, USA\",\"label\":\"Miami, USA\",\"text\":\"\",\"value\":\"\",\"description\":\"\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/miami.png\",\"link\":\"\",\"icon\":\"\\/miami.png\"}],\"page_name\":\"OUR MARKETS\"}', '2026-10-27 02:39:29', '2026-11-02 04:36:42'),
('about-stats', 'core-about', 'section', 'StatsSection', 1, 2, '{\"sectionName\":\"2. Track Record & Stats\",\"isVisible\":true,\"title\":\"Track Record & Stats Bar\",\"body\":\"10+ Client First \\u2022 500+ Families Advised \\u2022 AED 1.2B+ Transaction Value \\u2022 3 Markets\",\"bgColor\":\"white\",\"items\":[{\"title\":\"10+\",\"figure\":\"10+\",\"label\":\"10+\",\"text\":\"Client First\",\"value\":\"Client First\",\"description\":\"Client First\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"},{\"title\":\"500+\",\"figure\":\"500+\",\"label\":\"500+\",\"text\":\"Families Advised\",\"value\":\"Families Advised\",\"description\":\"Families Advised\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"},{\"title\":\"AED 1.2B+\",\"figure\":\"AED 1.2B+\",\"label\":\"AED 1.2B+\",\"text\":\"Transaction Value\",\"value\":\"Transaction Value\",\"description\":\"Transaction Value\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"},{\"title\":\"3\",\"figure\":\"3\",\"label\":\"3\",\"text\":\"Markets\",\"value\":\"Markets\",\"description\":\"Markets\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"}],\"page_name\":\"Track Record & Stats Bar\",\"heading\":\"Track Record & Stats Bar\"}', '2026-10-19 03:40:25', '2026-10-27 01:39:23'),
('about-values', 'core-about', 'text', 'AboutValuesSection', 1, 3, '{\"sectionName\":\"3. Our Values\",\"isVisible\":true,\"title\":\"OUR VALUES\",\"subtitle\":\"OUR MARKETS\",\"body\":\"Uncompromising independence, proprietary quantitative research, and discretion for high-net-worth families in Dubai, Karachi, and Miami.\",\"alignment\":\"left\",\"bgColor\":\"white\",\"items\":[{\"title\":\"Client First\",\"figure\":\"Client First\",\"label\":\"Client First\",\"text\":\"Your goals come before everything else.\",\"value\":\"Your goals come before everything else.\",\"description\":\"Your goals come before everything else.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/client.png\",\"link\":\"\",\"icon\":\"\\/client.png\"},{\"title\":\"Integrity\",\"figure\":\"Integrity\",\"label\":\"Integrity\",\"text\":\"Independent advice you can trust.\",\"value\":\"Independent advice you can trust.\",\"description\":\"Independent advice you can trust.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/integrity.png\",\"link\":\"\",\"icon\":\"\\/integrity.png\"},{\"title\":\"Excellence\",\"figure\":\"Excellence\",\"label\":\"Excellence\",\"text\":\"We set high standards in everything we do.\",\"value\":\"We set high standards in everything we do.\",\"description\":\"We set high standards in everything we do.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/excellence.png\",\"link\":\"\",\"icon\":\"\\/excellence.png\"},{\"title\":\"Long-Term Thinking\",\"figure\":\"Long-Term Thinking\",\"label\":\"Long-Term Thinking\",\"text\":\"We build relationships that last.\",\"value\":\"We build relationships that last.\",\"description\":\"We build relationships that last.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/long term.png\",\"link\":\"\",\"icon\":\"\\/long term.png\"}],\"images\":[{\"id\":\"abt-img-dubai\",\"url\":\"\\/dubai.png\",\"alt\":\"Dubai, UAE\",\"caption\":\"Dubai, UAE\"},{\"id\":\"abt-img-karachi\",\"url\":\"\\/karachi.png\",\"alt\":\"Karachi, Pakistan\",\"caption\":\"Karachi, Pakistan\"},{\"id\":\"abt-img-miami\",\"url\":\"\\/miami.png\",\"alt\":\"Miami, USA\",\"caption\":\"Miami, USA\"}],\"page_name\":\"OUR VALUES\",\"heading\":\"OUR VALUES\",\"image\":\"\\/dubai.png\"}', '2026-10-19 03:40:25', '2026-11-02 04:36:42'),
('advisory-clients', 'core-advisory', 'text', 'WhoWeWorkWithSection', 1, 3, '{\"sectionName\":\"3. Who We Work With Section\",\"isVisible\":true,\"title\":\"Who We Work With\",\"body\":\"\",\"alignment\":\"center\",\"bgColor\":\"white\",\"items\":[{\"title\":\"Families\",\"figure\":\"Families\",\"label\":\"Families\",\"text\":\"Finding The Right Home In The Right Community.\",\"value\":\"Finding The Right Home In The Right Community.\",\"description\":\"Finding The Right Home In The Right Community.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/families.png\",\"link\":\"\",\"icon\":\"\\/families.png\"},{\"title\":\"Investors\",\"figure\":\"Investors\",\"label\":\"Investors\",\"text\":\"Building Wealth Through Strategic Real Estate Investments.\",\"value\":\"Building Wealth Through Strategic Real Estate Investments.\",\"description\":\"Building Wealth Through Strategic Real Estate Investments.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/investor.png\",\"link\":\"\",\"icon\":\"\\/investor.png\"},{\"title\":\"Global Clients\",\"figure\":\"Global Clients\",\"label\":\"Global Clients\",\"text\":\"Cross-Border Advisory With Local Expertise You Can Trust.\",\"value\":\"Cross-Border Advisory With Local Expertise You Can Trust.\",\"description\":\"Cross-Border Advisory With Local Expertise You Can Trust.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/global.png\",\"link\":\"\",\"icon\":\"\\/global.png\"}],\"page_name\":\"Who We Work With\",\"heading\":\"Who We Work With\"}', '2026-10-19 03:40:25', '2026-10-27 03:24:36'),
('advisory-framework', 'core-advisory', 'section', 'AdvisoryFrameworkSection', 1, 2, '{\"sectionName\":\"2. Five-Step Advisory Framework\",\"isVisible\":true,\"title\":\"Our Advisory Framework\",\"body\":\"We follow a disciplined advisory framework to help you make confident real estate decisions.\",\"bgColor\":\"white\",\"items\":[{\"title\":\"Understand\",\"figure\":\"Understand\",\"label\":\"Understand\",\"text\":\"We learn about your goals, lifestyle and investment objectives.\",\"value\":\"We learn about your goals, lifestyle and investment objectives.\",\"description\":\"We learn about your goals, lifestyle and investment objectives.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"01\",\"category\":\"01\",\"score\":\"\",\"image\":\"\\/understand.png\",\"link\":\"\",\"icon\":\"\\/understand.png\"},{\"title\":\"Analyses\",\"figure\":\"Analyses\",\"label\":\"Analyses\",\"text\":\"We research the market and evaluate all variables.\",\"value\":\"We research the market and evaluate all variables.\",\"description\":\"We research the market and evaluate all variables.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"02\",\"category\":\"02\",\"score\":\"\",\"image\":\"\\/analyses.png\",\"link\":\"\",\"icon\":\"\\/analyses.png\"},{\"title\":\"Curate\",\"figure\":\"Curate\",\"label\":\"Curate\",\"text\":\"We shortlist the most relevant opportunities for you.\",\"value\":\"We shortlist the most relevant opportunities for you.\",\"description\":\"We shortlist the most relevant opportunities for you.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"03\",\"category\":\"03\",\"score\":\"\",\"image\":\"\\/curate.png\",\"link\":\"\",\"icon\":\"\\/curate.png\"},{\"title\":\"Advise\",\"figure\":\"Advise\",\"label\":\"Advise\",\"text\":\"We provide independent recommendations with clarity.\",\"value\":\"We provide independent recommendations with clarity.\",\"description\":\"We provide independent recommendations with clarity.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"04\",\"category\":\"04\",\"score\":\"\",\"image\":\"\\/advise.png\",\"link\":\"\",\"icon\":\"\\/advise.png\"},{\"title\":\"Support\",\"figure\":\"Support\",\"label\":\"Support\",\"text\":\"We stay with you beyond the purchase for the long run.\",\"value\":\"We stay with you beyond the purchase for the long run.\",\"description\":\"We stay with you beyond the purchase for the long run.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"05\",\"category\":\"05\",\"score\":\"\",\"image\":\"\\/support.png\",\"link\":\"\",\"icon\":\"\\/support.png\"}],\"page_name\":\"Our Advisory Framework\",\"heading\":\"Our Advisory Framework\"}', '2026-10-19 03:40:25', '2026-10-27 03:17:20'),
('advisory-hero', 'core-advisory', 'text', 'AdvisoryHeroSection', 1, 1, '{\"sectionName\":\"1. Advisory Hero Section\",\"isVisible\":true,\"title\":\"OUR ADVISORY\",\"subtitle\":\"APPROACH\",\"body\":\"We follow a disciplined advisory framework to help you make confident real estate decisions.\",\"buttonText\":\"BOOK CONSULTATION\",\"buttonUrl\":\"\\/contact\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\",\"images\":[{\"id\":\"adv-hero-img\",\"url\":\"\\/advisoryhero.png\",\"alt\":\"Advisory Approach\",\"caption\":\"Advisory Hero (\\/advisoryhero.png)\"}],\"page_name\":\"OUR ADVISORY\",\"heading\":\"OUR ADVISORY\",\"image\":\"\\/advisoryhero.png\"}', '2026-10-19 03:40:25', '2026-11-02 03:45:15'),
('cnt-form', 'core-contact', 'button', 'BookingFormSection', 1, 3, '{\"sectionName\":\"3. Booking Modal & WhatsApp Trigger\",\"isVisible\":true,\"buttonText\":\"Book Strategy Session On WhatsApp\",\"buttonUrl\":\"https:\\/\\/wa.me\\/971524474422\",\"alignment\":\"center\",\"bgColor\":\"accent-light\",\"images\":[]}', '2026-10-19 03:40:25', '2026-10-22 01:10:08'),
('cnt-hero', 'core-contact', 'text', 'ContactHeroSection', 1, 1, '{\"sectionName\":\"1. Contact & Strategy Overview\",\"isVisible\":true,\"title\":\"Let\'s Build Your Property Strategy\",\"subtitle\":\"Free 30-Minute Confidential Consultation\",\"body\":\"Speak directly with a senior property advisor to review your investment criteria, existing holdings, and upcoming market opportunities.\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"cnt-office\",\"url\":\"https:\\/\\/images.unsplash.com\\/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80\",\"alt\":\"Business Bay Office Dubai\",\"caption\":\"Business Bay Advisory Office\"}],\"page_name\":\"Let\'s Build Your Property Strategy\",\"heading\":\"Let\'s Build Your Property Strategy\"}', '2026-10-19 03:40:25', '2026-10-26 03:02:21'),
('cnt-info', 'core-contact', 'section', 'ContactDetailsSection', 1, 2, '{\"sectionName\":\"2. Office & Contact Details\",\"isVisible\":true,\"title\":\"Office & Advisory Communications\",\"body\":\"Phone: +971 52 447 4422 \\u2022 Email: faraz@fsadvisory.ae \\u2022 Office: 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates \\u2022 Hours: Monday\\u2013Friday 9AM\\u20136PM.\",\"bgColor\":\"accent-light\",\"images\":[],\"address\":\"3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates\",\"office\":\"3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates\",\"phone\":\"+971 52 447 4422\",\"email\":\"faraz@fsadvisory.ae\",\"page_name\":\"Office & Advisory Communications\",\"heading\":\"Office & Advisory Communications\"}', '2026-10-19 03:40:25', '2026-10-26 03:02:21'),
('home-hero', 'core-home', 'text', 'HeroSection', 1, 1, '{\"sectionName\":\"1. Hero Section\",\"isVisible\":true,\"subtitle\":\"ADVISORY FIRST. ALWAYS.\",\"title\":\"BETTER ADVICE. STRONGER DECISIONS. LASTING VALUE.\",\"body\":\"Independent real estate advisory and curated opportunities for families and investors across the UAE and beyond.\",\"buttonText\":\"BOOK CONSULTATION\",\"buttonUrl\":\"\\/contact\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"h-img-1\",\"url\":\"\\/home_hero.png\",\"alt\":\"Luxury Villa Showcase\",\"caption\":\"Primary Hero Background (\\/home_hero.png)\"}],\"page_name\":\"BETTER ADVICE. STRONGER DECISIONS. LASTING VALUE.\",\"heading\":\"BETTER ADVICE. STRONGER DECISIONS. LASTING VALUE.\"}', '2026-10-19 03:40:25', '2026-10-27 00:55:25'),
('home-offplan', 'core-home', 'section', 'OffPlanPropertiesSection', 1, 5, '{\"sectionName\":\"5. Off-Plan Properties in Dubai\",\"isVisible\":true,\"subtitle\":\"OFF-PLAN GUIDE & PROJECTS\",\"title\":\"Off-Plan Properties in Dubai\",\"body\":\"<h2>Off-Plan Properties in Dubai<\\/h2><p>Off-plan property in Dubai refers to the purchase of a new home directly from the developer before construction is complete, typically at a launch price and with a flexible, staged payment plan. It has become the most widely used route into the Dubai real estate market, accounting for roughly three-quarters of all transactions in the emirate.<\\/p><p>Offplans.com lists more than 2,000 live off-plan projects from Dubai\'s leading developers, complete with verified pricing, detailed payment plans, and floor plans, giving investors a single, reliable source to research and compare opportunities across the city.<\\/p><p>If you are new to off-plan investing, we recommend starting with our complete Off-Plan Dubai Guide, browsing our curated list of off-plan projects in Dubai and off-plan apartments in Dubai, comparing payment plans across developers, or exploring the full catalogue of live off-plan projects currently on the market.<\\/p><h2>Why Buy Off-Plan Property in Dubai?<\\/h2><ul><li><p>Off-plan is the preferred entry point for most investors because it brings together several distinct advantages in a single transaction:<\\/p><\\/li><li><p>Lower entry price. Off-plan units are typically priced below comparable ready properties, since developers offer launch-stage pricing to attract early buyers.<\\/p><\\/li><li><p>Staged payments. Rather than paying the full purchase price upfront, buyers pay in instalments spread across the construction period, keeping capital available for other investments.<\\/p><\\/li><li><p>Favourable tax environment. Dubai imposes no annual property tax, no tax on rental income, and no capital gains tax, allowing investors to retain a greater share of their returns.<\\/p><\\/li><li><p>Golden Visa eligibility. A property purchase of AED 2 million or more can qualify the buyer for a 10-year UAE Golden Visa, offering long-term residency benefits.<\\/p><\\/li><li><p>Escrow-protected payments. Every off-plan payment is held in a government-regulated escrow account and released to the developer only once construction milestones have been independently certified, ensuring that funds are tied directly to verified progress on site.<\\/p><\\/li><\\/ul><p>Together, these factors make off-plan property one of the most accessible and structurally protected ways to enter the Dubai real estate market, whether for personal use or investment purposes.<\\/p><h2>How to Buy an Off-Plan Property in Dubai<\\/h2><p>The purchasing process is transparent and well-regulated, and it is open to international buyers with no residency requirement. It generally follows five key stages:<\\/p><ol><li><p>Shortlist and compare. Identify suitable projects based on community, developer reputation, budget, and expected handover date, and compare the available payment plans.<\\/p><\\/li><li><p>Reserve the unit. Pay a booking fee and sign the developer\'s reservation form to secure your chosen unit.<\\/p><\\/li><li><p>Sign the Sales &amp; Purchase Agreement (SPA). Formalise the purchase and pay the initial down payment, usually between 10% and 20% of the property value.<\\/p><\\/li><li><p>Register with the Dubai Land Department. Pay the applicable registration fee and receive your Oqood, the interim title document confirming your ownership during the off-plan period.<\\/p><\\/li><li><p>Complete the payment plan and take handover. Continue instalment payments through the construction period, then receive the finished unit along with the full title deed upon completion.<\\/p><p><img src=\\\"http:\\/\\/localhost:8001\\/uploads\\/pages\\/1793080991_ad5J9P40.jpg\\\" style=\\\"max-width: 100%; width: 100%;\\\" alt=\\\"25.jpg\\\"><br><\\/p><\\/li><\\/ol><h2>Off-Plan vs. Ready Property in Dubai<\\/h2><p>Both off-plan and ready properties have a place in a well-balanced investment strategy, and the right choice depends largely on an investor\'s goals and timeline.<\\/p><p>A ready property generates rental income immediately and allows buyers to inspect the exact unit before purchase, but it typically requires a larger upfront payment and comes at a higher overall price point. An off-plan property, by contrast, trades that immediate income for a lower entry cost, a longer and more manageable payment schedule, and the opportunity for the property\'s value to appreciate before the buyer even takes possession.<\\/p><p>Many experienced investors in Dubai use both strategies in tandem \\u2014 allocating capital to off-plan projects to build a growing portfolio over time, while relying on ready units to maintain steady rental cash flow. We encourage you to browse our full range of off-plan projects to compare current prices, developers, and payment structures side by side.<\\/p><img src=\\\"http:\\/\\/localhost:8000\\/storage\\/media\\/1792496829_11.jpg\\\" alt=\\\"Content image\\\" width=\\\"100%\\\" data-alignment=\\\"left\\\" style=\\\"width: 100%; max-width: 100%; display: block; margin: 12px auto 12px 0px;\\\"><h2>Popular Off-Plan Areas in Dubai<\\/h2><ul><li><p>Dubai Marina<\\/p><\\/li><li><p>Business Bay<\\/p><\\/li><li><p>Downtown Dubai<\\/p><\\/li><li><p>Dubai Creek Harbour<\\/p><\\/li><li><p>Dubai Hills Estate<\\/p><\\/li><li><p>Jumeirah Village Circle (JVC)<\\/p><\\/li><li><p>Dubai South<\\/p><\\/li><li><p>Palm Jumeirah<\\/p><\\/li><\\/ul><h2>Leading Off-Plan Developers in Dubai<\\/h2><ul><li><p>Emaar<\\/p><\\/li><li><p>DAMAC<\\/p><\\/li><li><p>Sobha<\\/p><\\/li><li><p>Binghatti<\\/p><\\/li><li><p>Nakheel<\\/p><\\/li><li><p>Danube<\\/p><\\/li><\\/ul><p><\\/p>\",\"buttonText\":\"EXPLORE OFF-PLAN PROJECTS\",\"buttonUrl\":\"\\/opportunities\",\"items\":[{\"label\":\"Lower Entry Price\",\"value\":\"Off-plan units are typically priced below comparable ready properties.\"},{\"label\":\"Staged Payments\",\"value\":\"Instalments spread across the construction period.\"},{\"label\":\"Capital Appreciation\",\"value\":\"Strong potential for capital growth upon project handover.\"}],\"page_name\":\"Off-Plan Properties in Dubai\",\"heading\":\"Off-Plan Properties in Dubai\"}', '2026-10-19 03:40:25', '2026-10-27 01:03:32'),
('home-opportunities', 'core-home', 'section', 'FeaturedOpportunitiesSection', 1, 4, '{\"sectionName\":\"4. Featured Opportunities Section\",\"isVisible\":true,\"subtitle\":\"FEATURED OPPORTUNITIES\",\"title\":\"Curated opportunities for your goals.\",\"buttonText\":\"View Opportunity\",\"buttonUrl\":\"\\/opportunities\",\"bgColor\":\"white\",\"items\":[{\"title\":\"The Valley\",\"figure\":\"The Valley\",\"label\":\"The Valley\",\"text\":\"A master-planned community designed for modern families.\",\"value\":\"A master-planned community designed for modern families.\",\"description\":\"A master-planned community designed for modern families.\",\"subtitle\":\"By Emaar\",\"developer\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"category\":\"FAMILY LIVING\",\"score\":\"92\",\"image\":\"\\/the vally.png\",\"link\":\"\\/opportunities\",\"icon\":\"\"},{\"title\":\"Grand Polo Club & Resort\",\"figure\":\"Grand Polo Club & Resort\",\"label\":\"Grand Polo Club & Resort\",\"text\":\"Inspired by equestrian living and crafted for exceptional lifestyles.\",\"value\":\"Inspired by equestrian living and crafted for exceptional lifestyles.\",\"description\":\"Inspired by equestrian living and crafted for exceptional lifestyles.\",\"subtitle\":\"By Emaar\",\"developer\":\"By Emaar\",\"badge\":\"LIFESTYLE\",\"category\":\"LIFESTYLE\",\"score\":\"89\",\"image\":\"\\/grndpolo.png\",\"link\":\"\\/opportunities\",\"icon\":\"\"},{\"title\":\"Dubai Hills Estate\",\"figure\":\"Dubai Hills Estate\",\"label\":\"Dubai Hills Estate\",\"text\":\"Green spaces, great schools and connected living.\",\"value\":\"Green spaces, great schools and connected living.\",\"description\":\"Green spaces, great schools and connected living.\",\"subtitle\":\"By Emaar\",\"developer\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"category\":\"FAMILY LIVING\",\"score\":\"87\",\"image\":\"\\/dubaihill.png\",\"link\":\"\\/opportunities\",\"icon\":\"\"}],\"images\":[{\"id\":\"opp-img-1\",\"url\":\"\\/the vally.png\",\"alt\":\"The Valley by Emaar\",\"caption\":\"The Valley (Score: 92 | Family Living)\"},{\"id\":\"opp-img-2\",\"url\":\"\\/grndpolo.png\",\"alt\":\"Grand Polo Club & Resort by Emaar\",\"caption\":\"Grand Polo Club & Resort (Score: 89 | Lifestyle)\"},{\"id\":\"opp-img-3\",\"url\":\"\\/dubaihill.png\",\"alt\":\"Dubai Hills Estate by Emaar\",\"caption\":\"Dubai Hills Estate (Score: 87 | Family Living)\"}],\"page_name\":\"Curated opportunities for your goals.\",\"heading\":\"Curated opportunities for your goals.\"}', '2026-10-19 03:40:25', '2026-10-27 01:02:32'),
('home-stats', 'core-home', 'section', 'HomeStatsSection', 1, 2, '{\"sectionName\":\"2. Home Key Statistics Bar\",\"isVisible\":true,\"title\":\"Advisory Performance Metrics\",\"body\":\"500+ Families Advised \\u2022 AED1.2B+ Transaction Value \\u2022 100% Client First Approach \\u2022 10+ Years of Experience\",\"bgColor\":\"accent-light\",\"items\":[{\"title\":\"500+\",\"figure\":\"500+\",\"label\":\"500+\",\"text\":\"Families Advised\",\"value\":\"Families Advised\",\"description\":\"Families Advised\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"},{\"title\":\"AED1.2B+\",\"figure\":\"AED1.2B+\",\"label\":\"AED1.2B+\",\"text\":\"Transaction Value\",\"value\":\"Transaction Value\",\"description\":\"Transaction Value\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"},{\"title\":\"100%\",\"figure\":\"100%\",\"label\":\"100%\",\"text\":\"Client First Approach\",\"value\":\"Client First Approach\",\"description\":\"Client First Approach\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"},{\"title\":\"10+\",\"figure\":\"10+\",\"label\":\"10+\",\"text\":\"Years of Experience\",\"value\":\"Years of Experience\",\"description\":\"Years of Experience\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"}],\"page_name\":\"Advisory Performance Metrics\",\"heading\":\"Advisory Performance Metrics\"}', '2026-10-19 03:40:25', '2026-10-27 00:59:55'),
('home-whoweare', 'core-home', 'text', 'WhoWeAreHomeSection', 1, 3, '{\"sectionName\":\"3. Who We Are Section\",\"isVisible\":true,\"subtitle\":\"WHO WE ARE\",\"title\":\"We don\'t sell properties. We build strategies.\",\"body\":\"Our role is to understand your goals, analyse the market and guide you with independent advice that puts your interests first.\",\"buttonText\":\"LEARN MORE ABOUT US\",\"buttonUrl\":\"\\/about\",\"alignment\":\"left\",\"bgColor\":\"white\",\"items\":[{\"title\":\"Goal-Focused\",\"figure\":\"Goal-Focused\",\"label\":\"Goal-Focused\",\"text\":\"Solutions aligned with your vision\",\"value\":\"Solutions aligned with your vision\",\"description\":\"Solutions aligned with your vision\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"g.png\"},{\"title\":\"Market Insight\",\"figure\":\"Market Insight\",\"label\":\"Market Insight\",\"text\":\"Data-driven analysis for decisions\",\"value\":\"Data-driven analysis for decisions\",\"description\":\"Data-driven analysis for decisions\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"mar.png\"},{\"title\":\"Independent advice\",\"figure\":\"Independent advice\",\"label\":\"Independent advice\",\"text\":\"Unbiased guidance protecting interests\",\"value\":\"Unbiased guidance protecting interests\",\"description\":\"Unbiased guidance protecting interests\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"ind.png\"}],\"images\":[{\"id\":\"whoweare-img-1\",\"url\":\"\\/whoweare.png\",\"alt\":\"Who We Are Villa Showcase\",\"caption\":\"Right Side Villa & Pool Showcase (\\/whoweare.png)\"}],\"page_name\":\"We don\'t sell properties. We build strategies.\",\"heading\":\"We don\'t sell properties. We build strategies.\"}', '2026-10-19 03:40:25', '2026-10-27 01:01:44'),
('ins-cards', 'core-insights', 'section', 'InsightsCardsSection', 1, 2, '{\"sectionName\":\"2. Insights Cards Grid\",\"isVisible\":true,\"subtitle\":\"MARKET INSIGHTS\",\"title\":\"Intelligence that drives better decisions.\",\"buttonText\":\"Explore All Insights\",\"buttonUrl\":\"\\/market-insights\",\"bgColor\":\"white\",\"items\":[{\"label\":\"Market Outlook\",\"value\":\"dubai real estate market outlook 2024\",\"image\":\"\\/outlook.png\",\"link\":\"\\/market-insights\"},{\"label\":\"Investment Guide\",\"value\":\"villa vs apartment: which is right for you?\",\"image\":\"\\/invest.png\",\"link\":\"\\/market-insights\"},{\"label\":\"Buyer Guide\",\"value\":\"understanding payment plans in dubai\",\"image\":\"\\/buyer.png\",\"link\":\"\\/market-insights\"},{\"label\":\"Community Spotlight\",\"value\":\"why family living communities are in demand\",\"image\":\"\\/spotlight.png\",\"link\":\"\\/market-insights\"}],\"page_name\":\"Intelligence that drives better decisions.\",\"heading\":\"Intelligence that drives better decisions.\"}', '2026-10-19 03:40:25', '2026-10-26 03:02:21'),
('ins-hero', 'core-insights', 'text', 'InsightsHeroSection', 1, 1, '{\"sectionName\":\"1. Insights Hero Section\",\"isVisible\":true,\"subtitle\":\"MARKET INSIGHTS\",\"title\":\"INTELLIGENCE THAT DRIVES BETTER DECISIONS.\",\"body\":\"Stay informed with the latest market trends, expert analysis and investment guides from across the UAE.\",\"buttonText\":\"EXPLORE ALL INSIGHTS\",\"buttonUrl\":\"\\/market-insights\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"ins-hero-img\",\"url\":\"\\/insight_hero.png\",\"alt\":\"Insights Hero Banner\",\"caption\":\"Dubai Skyline Insights (\\/insight_hero.png)\"}],\"page_name\":\"INTELLIGENCE THAT DRIVES BETTER DECISIONS.\",\"heading\":\"INTELLIGENCE THAT DRIVES BETTER DECISIONS.\"}', '2026-10-19 03:40:25', '2026-10-26 03:02:21'),
('legal-cookie-content', 'legal-cookie-policy', 'text', 'LegalContentSection', 1, 2, '{\"sectionName\":\"Cookie Policy Document Body\",\"title\":\"Cookie Policy Details\",\"lastUpdated\":\"21 August 2026\",\"notice\":\"Note: This policy describes cookies this website may use once analytics and advertising tags are installed (e.g. Google Ads, Meta Pixel, LinkedIn Insight Tag). Before turning on any such tag for visitors in the EU\\/EEA or UK, GDPR\\/ePrivacy rules generally require a consent banner that blocks non-essential cookies until the visitor opts in \\u2014 this page alone does not satisfy that requirement. Update the list below to match the exact tools actually installed, and add a consent banner before running EU-facing ads or analytics.\",\"body\":\"<h2>1. What Are Cookies?<\\/h2>\\n<p>Cookies are small text files placed on your device when you visit a website. They help the site function, remember your preferences, and &mdash; where used for marketing &mdash; understand how visitors interact with ads and content. \\\"Similar technologies\\\" includes things like pixels, tags and local storage that work in a comparable way.<\\/p>\\n\\n<h2>2. Types of Cookies We Use<\\/h2>\\n<ul>\\n  <li><strong>Strictly Necessary<\\/strong><br\\/>Required for the website to function &mdash; for example, remembering that you\'ve opened the mobile menu or an enquiry form. These cannot be switched off without affecting core site functionality.<\\/li>\\n  <li><strong>Analytics &amp; Performance<\\/strong><br\\/>Help us understand how visitors use the site (pages viewed, time on page, general location at a city\\/country level) so we can improve it. These may be set by tools such as Google Analytics.<\\/li>\\n  <li><strong>Advertising &amp; Marketing<\\/strong><br\\/>Used to measure the performance of our paid advertising (Google Ads, Meta\\/Facebook and Instagram ads, LinkedIn ads) and to show you relevant remarketing ads if you\'ve previously visited our site. These are typically set by the advertising platform itself.<\\/li>\\n  <li><strong>Functional<\\/strong><br\\/>Remember choices you\'ve made (such as a form you\'ve partially filled in) to improve your experience on return visits.<\\/li>\\n<\\/ul>\\n\\n<h2>3. Third-Party Cookies<\\/h2>\\n<p>Some cookies on this Site may be set by third parties we work with, including advertising and analytics platforms (e.g. Google, Meta, LinkedIn) and embedded media (e.g. our lifestyle video player). These third parties are responsible for their own cookies and privacy practices; we recommend reviewing their respective privacy and cookie policies.<\\/p>\\n\\n<h2>4. Cookies and Your Region<\\/h2>\\n<ul>\\n  <li><strong>EU\\/EEA and UK visitors:<\\/strong> non-essential cookies (analytics, advertising, functional) should only be set with your prior consent, and you should be able to withdraw consent at any time.<\\/li>\\n  <li><strong>US visitors:<\\/strong> depending on your state, you may have the right to opt out of the \\\"sale\\\" or \\\"sharing\\\" of your data via cookies for cross-context behavioral advertising &mdash; see our Privacy Policy for how to exercise this.<\\/li>\\n  <li><strong>UAE\\/GCC visitors:<\\/strong> we aim to only use cookies as reasonably necessary and disclosed in this policy, consistent with the UAE Personal Data Protection Law.<\\/li>\\n<\\/ul>\\n\\n<h2>5. How to Control Cookies<\\/h2>\\n<ul>\\n  <li>Most browsers let you block or delete cookies via their settings menu &mdash; check your browser\'s help section for instructions.<\\/li>\\n  <li>You can opt out of Google\'s advertising cookies via <strong>Google Ads Settings<\\/strong>.<\\/li>\\n  <li>You can manage Meta\\/Facebook ad preferences via your <strong>Facebook Ad Preferences<\\/strong>.<\\/li>\\n  <li>You can opt out of many advertising networks at once via the <strong>Your Online Choices (EU)<\\/strong> or <strong>Digital Advertising Alliance (US)<\\/strong> opt-out pages.<\\/li>\\n  <li>Blocking essential cookies may prevent parts of this Site &mdash; such as our enquiry forms &mdash; from working correctly.<\\/li>\\n<\\/ul>\\n\\n<h2>6. Changes to This Policy<\\/h2>\\n<p>We may update this Cookie Policy as we add or change the tools this Site uses. The \\\"Last updated\\\" date above reflects the most recent revision.<\\/p>\\n\\n<h2>7. Contact Us<\\/h2>\\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br\\/>Email: <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a><br\\/>Phone \\/ WhatsApp: <a href=\\\"tel:+971524474422\\\">+971 52 447 4422<\\/a><\\/p>\",\"page_name\":\"Cookie Policy Details\",\"heading\":\"Cookie Policy Details\"}', '2026-10-20 07:24:09', '2026-10-26 03:02:21'),
('legal-cookie-hero', 'legal-cookie-policy', 'text', 'LegalHeaderSection', 1, 1, '{\"sectionName\":\"Legal Page Header\",\"category\":\"LEGAL\",\"title\":\"Cookie Policy\",\"subtitle\":\"How we use cookies and similar technologies on this website, and how you can control them.\",\"page_name\":\"Cookie Policy\",\"heading\":\"Cookie Policy\"}', '2026-10-20 07:24:09', '2026-10-26 03:02:21'),
('legal-disclaimer-content', 'legal-disclaimer', 'text', 'LegalContentSection', 1, 2, '{\"sectionName\":\"Disclaimer Document Body\",\"title\":\"Disclaimer Details\",\"lastUpdated\":\"21 August 2026\",\"notice\":\"This is a general disclaimer template. It is a starting point, not legal advice \\u2014 have it reviewed by a qualified lawyer before publishing, particularly given real estate advertising rules differ across the UAE\\/GCC, EU\\/EEA and USA.\",\"body\":\"<h2>1. General Information Only<\\/h2>\\n<p>The content on this website &mdash; including community descriptions, pricing, payment plans, rental yield ranges, and market commentary &mdash; is provided for general informational purposes only. It does not constitute an offer, solicitation, or recommendation to buy, sell, or invest in any property.<\\/p>\\n\\n<h2>2. No Guarantee of Returns, Yield or Appreciation<\\/h2>\\n<p>Any rental yield percentage, return on investment (ROI), or capital appreciation figure referenced on this Site is an <strong>indicative estimate<\\/strong> based on general market information at the time of publication. It is not a forecast, promise, or guarantee of future performance. Actual returns depend on factors outside our control, including market conditions, tenancy, service charges, and the specific unit purchased. Past performance of any community or developer is not a reliable indicator of future results.<\\/p>\\n\\n<h2>3. Not Financial, Legal, Tax or Immigration Advice<\\/h2>\\n<p>Nothing on this website constitutes financial, legal, tax, or immigration advice, including in relation to Golden Visa eligibility, mortgage suitability, or investment structuring. You should obtain independent professional advice specific to your circumstances before making any decision.<\\/p>\\n\\n<h2>4. Developer &amp; Property Information<\\/h2>\\n<p>Prices, availability, floor plans, payment plans, and handover dates referenced on this Site are supplied or derived from developer marketing materials (including, where applicable, Emaar Properties) and are subject to change by the developer without notice. We recommend confirming current figures directly with us before making any commitment.<\\/p>\\n\\n<h2>5. Regulatory Status<\\/h2>\\n<p>FS Real Estate Advisory is a real estate advisory firm operating under DED License No: 1589638. We are licensed to operate in Dubai\'s real estate market; we are not RERA, the Dubai Land Department, or any other government authority, and nothing on this Site should be read as an official government communication.<\\/p>\\n\\n<h2>6. Testimonials<\\/h2>\\n<p>Client testimonials published on this Site reflect the genuine, individual experience of that client at the time it was given. Testimonials are not necessarily representative of the experience of every client, and past client outcomes do not guarantee similar results for you.<\\/p>\\n\\n<h2>7. Third-Party Links<\\/h2>\\n<p>This Site may link to third-party websites for your convenience. We do not endorse and are not responsible for the content, accuracy, or practices of any third-party site.<\\/p>\\n\\n<h2>8. Accuracy of Information<\\/h2>\\n<p>While we take reasonable care to keep information on this Site accurate and up to date, we make no warranty as to its completeness or accuracy, and we accept no liability for any error or omission. See also our Terms &amp; Conditions for our limitation of liability.<\\/p>\\n\\n<h2>9. Contact Us<\\/h2>\\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br\\/>Email: <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a><br\\/>Phone \\/ WhatsApp: <a href=\\\"tel:+971524474422\\\">+971 52 447 4422<\\/a><\\/p>\",\"page_name\":\"Disclaimer Details\",\"heading\":\"Disclaimer Details\"}', '2026-10-20 07:24:09', '2026-10-26 03:02:21'),
('legal-disclaimer-hero', 'legal-disclaimer', 'text', 'LegalHeaderSection', 1, 1, '{\"sectionName\":\"Legal Page Header\",\"category\":\"LEGAL\",\"title\":\"Disclaimer\",\"subtitle\":\"Important information about how to interpret the content on this website.\",\"page_name\":\"Disclaimer\",\"heading\":\"Disclaimer\"}', '2026-10-20 07:24:09', '2026-10-26 03:02:21'),
('legal-privacy-content', 'legal-privacy-policy', 'text', 'LegalContentSection', 1, 2, '{\"sectionName\":\"Privacy Policy Document Body\",\"title\":\"Privacy Policy Details\",\"lastUpdated\":\"21 August 2026\",\"notice\":\"This is a general template data protection policy. It covers the UAE Personal Data Protection Law (PDPL), the EU\\/UK General Data Protection Regulation (GDPR), and US state privacy laws (including California Consumer Privacy Act \\/ CCPA\\/CPRA) \\u2014 as you seem to operate globally and engage international buyers and investors. Have this reviewed by a qualified lawyer before publishing.\",\"body\":\"<h2>1. Who We Are<\\/h2>\\n<p>FS Real Estate Advisory is the trading name of FS Advisory for Real Estate L.L.C. (\\\"we\\\", \\\"us\\\", \\\"our\\\"), a company registered in Dubai, United Arab Emirates (DED License No: 1589638). This Privacy Policy explains how we handle personal data collected through our website (fsadvisory.ae), direct inquiries via email, phone, or messaging platforms, and through our interactions with clients, prospective investors, and visitors to our platform.<\\/p>\\n<p>Contact for privacy questions: <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a> | <a href=\\\"tel:+971524474422\\\">+971 52 447 4422<\\/a><\\/p>\\n\\n<h2>2. Personal Data We Collect<\\/h2>\\n<p>We collect personal data that you provide directly, and data about how you interact with our website, including:<\\/p>\\n<ul>\\n  <li><strong>Contact details<\\/strong> &mdash; such as full name, email address, phone number, country of residence.<\\/li>\\n  <li><strong>Property preferences<\\/strong> &mdash; details on your investment requirements (e.g. buying criteria, property types, budgets, timelines, preferred developers or communities).<\\/li>\\n  <li><strong>Communications<\\/strong> &mdash; records of calls, WhatsApp messages, emails, and notes from advisory consultations.<\\/li>\\n  <li><strong>Technical &amp; usage data<\\/strong> &mdash; IP address, browser type, device type, pages viewed, time spent on site, referral source, geolocation data at city\\/country level, and cookie identifiers.<\\/li>\\n  <li><strong>Advertising data<\\/strong> &mdash; information collected via advertising platforms (e.g. Google Ads, Meta\\/Facebook, LinkedIn) when you interact with our ads on outside websites, search engines, and social platforms.<\\/li>\\n  <li><strong>Data from third parties<\\/strong> &mdash; where developers, mortgage providers, or partners share information relevant to an instruction you have asked us to assist with.<\\/li>\\n<\\/ul>\\n\\n<h2>3. How We Use Your Data<\\/h2>\\n<ul>\\n  <li>To respond to your inquiries and deliver the real estate advisory services you request.<\\/li>\\n  <li>To send property recommendations, market updates, and relevant opportunities in Dubai\'s real estate market (including off-plan releases and developer presentations you opt into).<\\/li>\\n  <li>To connect you with accredited developers (Emaar, Nakheel, Sobha, etc.) or partner platforms if you are pursuing a specific property purchase.<\\/li>\\n  <li>To improve our website performance, content, and user experience.<\\/li>\\n  <li>To comply with legal, regulatory, and licensing obligations (including RERA\\/Dubai Land Department requirements where applicable).<\\/li>\\n  <li>To detect and prevent fraud or misuse of our services.<\\/li>\\n<\\/ul>\\n\\n<h2>4. Legal Basis for Processing (EU\\/EEA &amp; UK Visitors)<\\/h2>\\n<p>Where GDPR applies, we rely on your consent (e.g. for marketing communications and non-essential cookies), our legitimate interests (e.g. responding to inquiries, improving our platform, fraud prevention), or performance of a contract (e.g. once you formally engage us for a mandate). You may withdraw consent at any time without affecting the lawfulness of processing before withdrawal.<\\/p>\\n\\n<h2>5. Who We Share Data With<\\/h2>\\n<ul>\\n  <li><strong>Developers (e.g. Emaar and other Dubai developers)<\\/strong> &mdash; where necessary to progress a property enquiry, booking, or transaction on your behalf.<\\/li>\\n  <li><strong>Service providers<\\/strong> &mdash; mortgage consultants, legal advisors, conveyance agents, and property management companies we refer you to, with your prior knowledge and permission.<\\/li>\\n  <li><strong>Advertising &amp; analytics platforms<\\/strong> &mdash; Google, Meta, and similar platforms, which process data under their own privacy policies to help us deliver relevant advertising and measure performance.<\\/li>\\n  <li><strong>Internal providers<\\/strong> &mdash; hosting, CRM, and cloud communication tools we use to operate our business.<\\/li>\\n  <li><strong>Authorities<\\/strong> &mdash; where required by law, regulation, court order, or legal request (e.g. RERA, Dubai Land Department, courts).<\\/li>\\n<\\/ul>\\n<p>We do not sell your personal data. Where US State laws define a \\\"sale\\\" or \\\"share\\\" for cross-context behavioral advertising, refer to section 8 on your rights.<\\/p>\\n\\n<h2>6. Email &amp; WhatsApp Marketing<\\/h2>\\n<p>We send market updates and recommendations only to people who have expressly requested or opted in to receive marketing communications from us. We do not distribute spam or mass unverified lists.<\\/p>\\n<p>We never purchase, rent, lease or exchange email lists, and we do not scrape or harvest addresses from property portals, public registries or social media.<\\/p>\\n<p>Every marketing email contains an unsubscribe link, honored within 48 hours. You can also ask us to stop WhatsApp updates at any time with a simple reply.<\\/p>\\n\\n<h2>7. International Data Transfers<\\/h2>\\n<p>We are based in the UAE. If you are located in the EU\\/EEA, UK, or elsewhere, your data may be transferred to and processed in the UAE and other countries where our service providers operate. Where required, we rely on appropriate safeguards such as Standard Contractual Clauses or equivalent mechanisms for transfers.<\\/p>\\n\\n<h2>8. Your Rights<\\/h2>\\n<p>If you are in the EU\\/EEA or UK (GDPR): you have the right to access, correct, delete, restrict, or object to processing of your data, request data portability, withdraw consent, and lodge a complaint with your local data protection authority.<\\/p>\\n<p>If you are resident in the UAE: the UAE PDPL and equivalent laws grant you similar rights to access, correct, erase, and object to processing of your personal data, and to request restriction of processing.<\\/p>\\n<p>If you are in California or another US state with a comprehensive privacy law (CCPA\\/CPRA and similar): you have a right to know what personal data we collect, access it, delete it, correct inaccuracies, opt out of the \\\"sale\\\" or \\\"sharing\\\" of personal data for cross-context behavioral advertising, and not be discriminated against for exercising these rights.<\\/p>\\n<p>To exercise any of these rights, contact us at <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a>. We may need to verify your identity before handling a request.<\\/p>\\n\\n<h2>9. Data Retention<\\/h2>\\n<p>We retain personal data for as long as needed to provide our services, maintain business records, execute instructions (including UAE real estate documentation), and to comply with applicable records retention rules. Inactive inquiry data is archived and periodically deleted unless ongoing communications or transaction requirements require retention.<\\/p>\\n\\n<h2>10. Security<\\/h2>\\n<p>We use reasonable technical and organizational measures to protect your personal data, but no method of transmission or electronic storage is 100% secure. Use caution when sharing sensitive information online.<\\/p>\\n\\n<h2>11. Children\'s Privacy<\\/h2>\\n<p>Our services are directed at adults seeking property advisory services. We do not knowingly collect personal data from children.<\\/p>\\n\\n<h2>12. Changes to this Policy<\\/h2>\\n<p>We may update this Privacy Policy from time to time. The \\\"Last updated\\\" date at the top reflects the most recent revision. All updates will be published on this page.<\\/p>\\n\\n<h2>13. Contact Us<\\/h2>\\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br\\/>Website: <a href=\\\"https:\\/\\/fsadvisory.ae\\\">fsadvisory.ae<\\/a><br\\/>Email: <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a><br\\/>Phone \\/ WhatsApp: <a href=\\\"tel:+971524474422\\\">+971 52 447 4422<\\/a><\\/p>\",\"page_name\":\"Privacy Policy Details\",\"heading\":\"Privacy Policy Details\"}', '2026-10-20 07:24:09', '2026-10-26 03:02:21'),
('legal-privacy-hero', 'legal-privacy-policy', 'text', 'LegalHeaderSection', 1, 1, '{\"sectionName\":\"Legal Page Header\",\"category\":\"LEGAL\",\"title\":\"Privacy Policy\",\"subtitle\":\"How we collect, use and protect your personal data.\",\"page_name\":\"Privacy Policy\",\"heading\":\"Privacy Policy\"}', '2026-10-20 07:24:09', '2026-10-26 03:02:21');
INSERT INTO `page_blocks` (`id`, `page_id`, `type`, `section_key`, `is_visible`, `order`, `content`, `created_at`, `updated_at`) VALUES
('legal-terms-content', 'legal-terms-conditions', 'text', 'LegalContentSection', 1, 2, '{\"sectionName\":\"Terms & Conditions Document Body\",\"title\":\"Terms & Conditions Details\",\"lastUpdated\":\"21 August 2026\",\"notice\":\"This is a general terms-of-use template for a Dubai-based real estate advisory business providing marketing and advisory for off-plan property. Adapt and have this reviewed by a qualified lawyer before publishing to ensure it accurately reflects your client agreement terms and broker\\/agency relationship.\",\"body\":\"<h2>1. Acceptance of These Terms<\\/h2>\\n<p>By access or use of the FS Real Estate Advisory website or the services we offer (from here \\\"Site\\\"), or by engaging us for advisory services, you agree to be bound by these Terms &amp; Conditions. If you do not agree, please do not use the Site or our services.<\\/p>\\n\\n<h2>2. Who We Are<\\/h2>\\n<p>FS Real Estate Advisory is the trading name of FS Advisory for Real Estate L.L.C., a licensed real estate company registered in Dubai, United Arab Emirates (DED License No: 1589638). We provide independent advisory and curation for Dubai\'s leading developers &mdash; we are an advisory intermediary, not the developer, seller, or principal counter-party in any transaction we assist with.<\\/p>\\n\\n<h2>3. Our Role &amp; Fees<\\/h2>\\n<p>Our advisory services are generally free to buyers and investors &mdash; commission or referral remuneration is typically paid by the relevant developer or seller entity upon successful completion of your transaction. If any bespoke advisory service (such as detailed legal structuring, independent snagging, or property management) carries a separate fee, this will always be discussed and agreed with you before we engage together.<\\/p>\\n\\n<h2>4. No Professional, Legal, Financial or Investment Advice<\\/h2>\\n<p>Nothing on this website or in our communications constitutes binding legal, tax, financial, or investment advice. FS Real Estate Advisory is purely a property advisory and marketing consultant, operating under general market information and data sourced from developers and official government sources. You should always consult independent licensed professionals (lawyer, tax advisor, certified accountant) before committing to any property purchase, investment, or contract.<\\/p>\\n\\n<h2>5. Acceptable Use of This Site<\\/h2>\\n<p>You agree not to:<\\/p>\\n<ul>\\n  <li>Use this Site for any unlawful purpose or in violation of applicable laws.<\\/li>\\n  <li>Attempt to gain unauthorized access to our hosting, servers, networks, or databases.<\\/li>\\n  <li>Scrape, copy, or reproduce Site content for commercial purposes without our written permission.<\\/li>\\n  <li>Submit false, misleading, or fraudulent information through our forms or contact channels.<\\/li>\\n  <li>Use the Site to transmit malware or engage in any activity that damages the Site\'s operation.<\\/li>\\n<\\/ul>\\n\\n<h2>6. Intellectual Property<\\/h2>\\n<p>All text, graphics, logos, and other content on this Site (other than third-party developer imagery and content used with permission or under fair use) is owned by or licensed to FS Real Estate Advisory and may not be reproduced without our written consent.<\\/p>\\n\\n<h2>7. Third-Party Content &amp; Links<\\/h2>\\n<p>This Site may reference or display content from third-party developers (including Emaar Properties) and links to third-party websites. We do not control and are not responsible for the accuracy, reliability, or content of third-party material. Any property information sourced from a developer is subject to change by the developer without notice.<\\/p>\\n\\n<h2>8. Submissions Through Our Forms<\\/h2>\\n<p>When you submit an enquiry, you confirm the information you provide is accurate and that you consent to being contacted by phone, email, or WhatsApp regarding your enquiry, in line with our Privacy Policy.<\\/p>\\n\\n<h2>9. Limitation of Liability<\\/h2>\\n<p>To the fullest extent permitted by law, FS Real Estate Advisory is not liable for any indirect, incidental, or consequential loss arising from your use of this Site or reliance on any information published on it, including indicative pricing, yield estimates, or appreciation projections that do not materialize as expected. Nothing in these Terms excludes liability that cannot be excluded under applicable law.<\\/p>\\n\\n<h2>10. Indemnification<\\/h2>\\n<p>You agree to indemnify and hold FS Real Estate Advisory harmless from any claims or demands arising from your misuse of the Site or breach of these Terms.<\\/p>\\n\\n<h2>11. Governing Law &amp; Jurisdiction<\\/h2>\\n<p>These Terms are governed by the laws of the United Arab Emirates and, where applicable, the Emirate of Dubai. Any disputes arising from these Terms or your use of the Site shall be subject to the exclusive jurisdiction of the courts of Dubai, UAE, without prejudice to any mandatory consumer protection rights you may have under the law of your own country of residence.<\\/p>\\n\\n<h2>12. Changes to These Terms<\\/h2>\\n<p>We may update these Terms from time to time. Continued use of the Site after changes are posted constitutes acceptance of the updated Terms.<\\/p>\\n\\n<h2>13. Contact Us<\\/h2>\\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br\\/>Website: <a href=\\\"https:\\/\\/fsadvisory.ae\\\">fsadvisory.ae<\\/a><br\\/>Email: <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a><br\\/>Phone \\/ WhatsApp: <a href=\\\"tel:+971524474422\\\">+971 52 447 4422<\\/a><\\/p>\",\"page_name\":\"Terms & Conditions Details\",\"heading\":\"Terms & Conditions Details\"}', '2026-10-20 07:24:09', '2026-10-26 03:02:21'),
('legal-terms-hero', 'legal-terms-conditions', 'text', 'LegalHeaderSection', 1, 1, '{\"sectionName\":\"Legal Page Header\",\"category\":\"LEGAL\",\"title\":\"Terms & Conditions\",\"subtitle\":\"The terms that apply when you use our website or engage our advisory services.\",\"page_name\":\"Terms & Conditions\",\"heading\":\"Terms & Conditions\"}', '2026-10-20 07:24:09', '2026-10-26 03:02:21'),
('opp-categories', 'core-opportunities', 'section', 'OpportunitiesSection', 1, 2, '{\"sectionName\":\"2. Explore Opportunities By\",\"isVisible\":true,\"title\":\"EXPLORE OPPORTUNITIES BY\",\"subtitle\":\"OPPORTUNITIES\",\"body\":\"Discover properties and communities that match your lifestyle, your goals, and your vision for the future.\",\"buttonText\":\"visit properties.fsadvisory.ae\",\"buttonUrl\":\"https:\\/\\/properties.fsadvisory.ae\",\"bgColor\":\"white\",\"items\":[{\"title\":\"Family Living\",\"figure\":\"Family Living\",\"label\":\"Family Living\",\"text\":\"Communities designed for families and long-term happiness.\",\"value\":\"Communities designed for families and long-term happiness.\",\"description\":\"Communities designed for families and long-term happiness.\",\"subtitle\":\"By Emaar\",\"developer\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"category\":\"FAMILY LIVING\",\"score\":\"90\",\"image\":\"\\/fam_livin.png\",\"link\":\"\\/opportunities\",\"icon\":\"\\/Layer_1.png\"},{\"title\":\"Investment\",\"figure\":\"Investment\",\"label\":\"Investment\",\"text\":\"High-potential opportunities focused on capital growth and rental returns.\",\"value\":\"High-potential opportunities focused on capital growth and rental returns.\",\"description\":\"High-potential opportunities focused on capital growth and rental returns.\",\"subtitle\":\"By Emaar\",\"developer\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"category\":\"FAMILY LIVING\",\"score\":\"90\",\"image\":\"\\/investment.png\",\"link\":\"\\/opportunities\",\"icon\":\"\\/Layer_1 (1).png\"},{\"title\":\"Luxury\",\"figure\":\"Luxury\",\"label\":\"Luxury\",\"text\":\"Exceptional properties for those who seek the finest in lifestyle and design.\",\"value\":\"Exceptional properties for those who seek the finest in lifestyle and design.\",\"description\":\"Exceptional properties for those who seek the finest in lifestyle and design.\",\"subtitle\":\"By Emaar\",\"developer\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"category\":\"FAMILY LIVING\",\"score\":\"90\",\"image\":\"\\/luxury.png\",\"link\":\"\\/opportunities\",\"icon\":\"\\/Layer_1 (2).png\"}],\"images\":[{\"id\":\"opp-laptop-ss\",\"url\":\"\\/laptop_Ss.png\",\"alt\":\"FS Advisory Platform Screenshot\",\"caption\":\"Platform Screenshot (\\/laptop_Ss.png)\"},{\"id\":\"opp-laptop-frame\",\"url\":\"\\/laptopimg.png\",\"alt\":\"Laptop Frame Overlay\",\"caption\":\"Laptop Bezel Frame (\\/laptopimg.png)\"}],\"page_name\":\"EXPLORE OPPORTUNITIES BY\",\"heading\":\"EXPLORE OPPORTUNITIES BY\"}', '2026-10-19 03:40:25', '2026-10-27 04:15:12'),
('opp-hero', 'core-opportunities', 'text', 'OpportunitiesHeroSection', 1, 1, '{\"sectionName\":\"1. Opportunities Hero Section\",\"isVisible\":true,\"title\":\"CURATED REAL ESTATE\",\"subtitle\":\"OPPORTUNITIES\",\"body\":\"Every opportunity is evaluated through our proprietary framework to ensure it aligns with your goals for lifestyle and value\",\"buttonText\":\"EXPLORE OPPORTUNITIES\",\"buttonUrl\":\"\\/opportunities\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"opp-hero-img\",\"url\":\"\\/opportunityhero.png\",\"alt\":\"Curated Opportunities\",\"caption\":\"Opportunity Hero (\\/opportunityhero.png)\"}],\"page_name\":\"CURATED REAL ESTATE\",\"heading\":\"CURATED REAL ESTATE\",\"items\":[{\"title\":\"The Valley\",\"figure\":\"The Valley\",\"label\":\"The Valley\",\"text\":\"A master-planned community designed for modern families.\",\"value\":\"A master-planned community designed for modern families.\",\"description\":\"A master-planned community designed for modern families.\",\"subtitle\":\"By Emaar\",\"developer\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"category\":\"FAMILY LIVING\",\"score\":\"92\",\"image\":\"\\/the vally.png\",\"link\":\"\\/opportunities\",\"icon\":\"\\/the vally.png\"},{\"title\":\"Grand Polo Club & Resort\",\"figure\":\"Grand Polo Club & Resort\",\"label\":\"Grand Polo Club & Resort\",\"text\":\"Inspired by equestrian living and crafted for exceptional lifestyles.\",\"value\":\"Inspired by equestrian living and crafted for exceptional lifestyles.\",\"description\":\"Inspired by equestrian living and crafted for exceptional lifestyles.\",\"subtitle\":\"By Emaar\",\"developer\":\"By Emaar\",\"badge\":\"LIFESTYLE\",\"category\":\"LIFESTYLE\",\"score\":\"89\",\"image\":\"\\/grndpolo.png\",\"link\":\"\\/opportunities\",\"icon\":\"\\/grndpolo.png\"},{\"title\":\"Dubai Hills Estate\",\"figure\":\"Dubai Hills Estate\",\"label\":\"Dubai Hills Estate\",\"text\":\"Green spaces, great schools and connected living.\",\"value\":\"Green spaces, great schools and connected living.\",\"description\":\"Green spaces, great schools and connected living.\",\"subtitle\":\"By Emaar\",\"developer\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"category\":\"FAMILY LIVING\",\"score\":\"87\",\"image\":\"\\/dubaihill.png\",\"link\":\"\\/opportunities\",\"icon\":\"\\/dubaihill.png\"}]}', '2026-10-19 03:40:25', '2026-10-27 04:16:27'),
('opp-platform', 'core-opportunities', 'section', 'OpportunitiesPlatformSection', 1, 3, '{\"sectionName\":\"3. Platform Showcase & Key Pillars\",\"isVisible\":true,\"subtitle\":\"OPPORTUNITIES\",\"title\":\"EXPLORE ALL OPPORTUNITIES\",\"body\":\"ON OUR DEDICATED PLATFORM.\",\"buttonText\":\"visit properties.fsadvisory.ae\",\"buttonUrl\":\"https:\\/\\/properties.fsadvisory.ae\",\"bgColor\":\"white\",\"items\":[{\"label\":\"Expert Analysis\",\"subtitle\":\"Data-Driven Insight\",\"value\":\"For Every Opportunity\",\"icon\":\"\\/expert_analysis.png\"},{\"label\":\"Transparent Process\",\"subtitle\":\"Clear Information And\",\"value\":\"Complete Transparency.\",\"icon\":\"\\/transparent.png\"},{\"label\":\"Better Decisions\",\"subtitle\":\"Guidance That Helps You\",\"value\":\"Invest With Confidence\",\"icon\":\"\\/better_dec.png\"}],\"images\":[{\"id\":\"plat-laptop-ss\",\"url\":\"\\/laptop_Ss.png\",\"alt\":\"FS Advisory Platform Screenshot\",\"caption\":\"Platform Screenshot (\\/laptop_Ss.png)\"},{\"id\":\"plat-laptop-frame\",\"url\":\"\\/laptopimg.png\",\"alt\":\"Laptop Frame Overlay\",\"caption\":\"Laptop Bezel Frame (\\/laptopimg.png)\"}],\"page_name\":\"EXPLORE ALL OPPORTUNITIES\",\"heading\":\"EXPLORE ALL OPPORTUNITIES\"}', '2026-10-19 03:40:25', '2026-10-26 03:02:21'),
('serv-disciplines', 'core-services', 'section', 'ServicesDisciplinesSection', 1, 2, '{\"sectionName\":\"2. Six Core Advisory Disciplines & Banner\",\"isVisible\":true,\"title\":\"Every service your investment in the UAE will ever need, under one advisory\",\"subtitle\":\"Six disciplines, one point of contact nothing gets missed.\",\"buttonText\":\"View All Services\",\"buttonUrl\":\"\\/services\",\"bannerTitle\":\"Need A Service Tailored To Your Needs?\",\"bannerBody\":\"Tell us where you\'re starting from we\'ll map the advisory, legal and visa steps that apply to you.\",\"bannerButtonText\":\"Book Strategy Session\",\"bannerButtonUrl\":\"\\/contact\",\"bgColor\":\"white\",\"items\":[{\"badge\":\"01\",\"label\":\"Property Advisory\",\"value\":\"Independent advisory for buying, investing and building a resilient property portfolio.\",\"link\":\"\\/services\"},{\"badge\":\"02\",\"label\":\"Property Management\",\"value\":\"End-to-end management for residential and investment properties, handled with care.\",\"link\":\"\\/services\"},{\"badge\":\"03\",\"label\":\"Golden Visa Assistance\",\"value\":\"We help you secure your UAE Golden Visa through qualifying property investment.\",\"link\":\"\\/services\"},{\"badge\":\"04\",\"label\":\"Investor Visa Assistance\",\"value\":\"Guidance and support for investor visa pathways and long-term residency in the UAE.\",\"link\":\"\\/services\"},{\"badge\":\"05\",\"label\":\"Power of Attorney\",\"value\":\"Secure and reliable Power of Attorney services, prepared and executed in the UAE.\",\"link\":\"\\/services\"},{\"badge\":\"06\",\"label\":\"Estate & Succession Planning\",\"value\":\"Wills, asset protection and succession planning built around peace of mind.\",\"link\":\"\\/services\"}],\"images\":[{\"id\":\"serv-monogram\",\"url\":\"\\/fs.png\",\"alt\":\"FS Monogram Watermark\",\"caption\":\"FS Watermark & Monogram Asset (\\/fs.png)\"}],\"page_name\":\"Every service your investment in the UAE will ever need, under one advisory\",\"heading\":\"Every service your investment in the UAE will ever need, under one advisory\"}', '2026-10-19 03:40:25', '2026-10-26 03:02:21'),
('serv-hero', 'core-services', 'text', 'ServicesHeroSection', 1, 1, '{\"sectionName\":\"1. Services Hero Section\",\"isVisible\":true,\"title\":\"COMPREHENSIVE SERVICES, BEYOND REAL ESTATE\",\"subtitle\":\"COMPREHENSIVE SERVICES\",\"body\":\"From advisory and management to legal and immigration support, our services are designed to protect your interests and simplify your journey across the UAE.\",\"buttonText\":\"BOOK STRATEGY SESSION\",\"buttonUrl\":\"\\/contact\",\"secondaryButtonText\":\"VIEW OUR SERVICES\",\"secondaryButtonUrl\":\"#services-list\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"serv-hero-img\",\"url\":\"\\/servicehero.png\",\"alt\":\"Luxury Architecture & Interior\",\"caption\":\"Services Hero Background (\\/servicehero.png)\"}],\"page_name\":\"COMPREHENSIVE SERVICES, BEYOND REAL ESTATE\",\"heading\":\"COMPREHENSIVE SERVICES, BEYOND REAL ESTATE\"}', '2026-10-19 03:40:25', '2026-10-26 03:02:21'),
('svc-fffff-content', 'service-fffff-1793690670', 'ServiceContentSection', 'serv-content', 1, 2, '{\"heading\":\"Overview & Strategic Methodology\",\"title\":\"Overview & Strategic Methodology\",\"subtitle\":\"IN-DEPTH ADVISORY SCOPE\",\"body\":\"\"}', '2026-11-03 02:24:30', '2026-11-03 02:24:30'),
('svc-fffff-hero', 'service-fffff-1793690670', 'ServiceHeroSection', 'serv-hero', 1, 1, '{\"heading\":\"fffff\",\"title\":\"fffff\",\"subtitle\":\"PREMIER ADVISORY DISCIPLINE\",\"body\":\"\",\"image\":\"\\/servicehero.png\",\"images\":[{\"url\":\"\\/servicehero.png\",\"alt\":\"fffff\"}],\"buttonText\":\"BOOK STRATEGY SESSION\",\"buttonUrl\":\"#booking-modal\",\"secondaryButtonText\":\"EXPLORE SERVICES\",\"secondaryButtonUrl\":\"\\/services\"}', '2026-11-03 02:24:30', '2026-11-03 02:24:30');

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
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_name` varchar(255) NOT NULL,
  `client_role` varchar(255) DEFAULT 'Verified Client',
  `avatar` varchar(255) DEFAULT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `review_text` text NOT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `client_name`, `client_role`, `avatar`, `rating`, `review_text`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Omer Khan', 'Verified Client', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&h=150&q=80', 5, 'I was looking at the real estate market of Dubai and got in contact with Ms. Hana Taghdis of FS Advisory. She showed me multiple off-plan projects tailored to my portfolio requirements.', 1, 1, '2026-10-26 02:08:44', '2026-10-26 02:08:44'),
(2, 'Nathalie Syvak', 'Verified Client', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=150&h=150&q=80', 5, 'Our real estate advisor was Yulia Kravchenko, we are very pleased with her work and I would like to note her professional approach to client needs and investment security.', 2, 1, '2026-10-26 02:08:44', '2026-10-26 02:08:44'),
(3, 'Mike Mike', 'Verified Client', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&h=150&q=80', 5, 'Ultimate admiration! I wanted to understand Dubai property structuring. God sent me a unique intelligent advisor who made every step seamless and transparent.', 3, 1, '2026-10-26 02:08:44', '2026-10-26 02:08:44'),
(4, 'Giuseppe Iorio', 'Verified Client', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&h=150&q=80', 5, 'Nadia is the person to talk with. She loves her job and is prepared for any question you may have. High integrity, market data accuracy and exceptional follow-through.', 4, 1, '2026-10-26 02:08:44', '2026-10-26 02:08:44');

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

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1toHUSbrQnGzef9niZKht39MNOJdg3eMwwyCIcTq', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUU0zV2NWZVVjWmpuYUpJaGk0aW1kRXE3a2lObXd4YkhYVVRyYjQ1MiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwLnhtbCI7czo1OiJyb3V0ZSI7czo3OiJzaXRlbWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793696257),
('A2bPkZF8XywFPSRVeKjgecZPToFWN6DYFmbtRUaP', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiamptQUpobGViNTNWSXZESlNkOVJ5Nnp1aVc4ZTlzNk1jZDNTN3E2biI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kdWJhaS1nb2xkZW4tdmlzYS1hZHZpc29yeSI7czo1OiJyb3V0ZSI7czoxMjoicGFnZS5keW5hbWljIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793690163),
('A6Fe6JAB3U5GKo52dhpM5Bo2QirDVWSjVs3sJagz', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRERCdktYNVk4eXhBb1Izbm8yNVc2T1pXVnF0WkNRdHBKZWxtdjF2SiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793693379),
('Ba4teqbriQ4unO3IOhhhg87cZcdriHAduOUmlm7C', NULL, '127.0.0.1', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRXdiTFhyc09sOEZPV3N3bHJ5UFFKN29EaEV2aGl6YXlrdUIybWdKTCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwL3Byb2plY3Qtc2l0ZW1hcC54bWwiO3M6NToicm91dGUiO3M6MTY6InNpdGVtYXAucHJvamVjdHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1793694604),
('bQ5kWFbDvzbQLyfL0btJ1ylYrvxQwUWYYT5RX6kP', NULL, '127.0.0.1', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUTVFbGd1NEFPb3c1bUl6b3gzUUZSb1hVSUs5ZWRCd2J0SXNxSmhidSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9mc2Fkdmlzb3J5LmFlL3JvYm90cy50eHQiO3M6NToicm91dGUiO3M6Njoicm9ib3RzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793694925),
('Buo5VM4p9OJ9A9EcVWq59frfSzJTRb0zLLxYzXyv', NULL, '127.0.0.1', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUklkcnoyd1g0ZUgxOGY5cG1CNVQwTXhKTVNNWmlTMWdJWHFjb0FuUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwL2R5bmFtaWMtc2l0ZW1hcC54bWwiO3M6NToicm91dGUiO3M6MTU6InNpdGVtYXAuZHluYW1pYyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1793694605),
('crniZfqsU1gl43kOvwsskQM4iocLv4kCZnUv8Z9d', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibWY1S01Eb3pNQWwyTTJDRWc0NnY1TVF1cXYyY2l4aHdIT095eXRZUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793693363),
('Cs7nJgbivN8xwcrbRsIzU1yQszFoeiIerqCG6LSM', NULL, '127.0.0.1', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTkxRcHB6a3NIRm80YzdzQTlnUHJ5S2tlZWc0SGt1VmJmRk1LV3VEOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwL3BhZ2Utc2l0ZW1hcC54bWwiO3M6NToicm91dGUiO3M6MTM6InNpdGVtYXAucGFnZXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1793694604),
('FaV5MvJVvc2K7M7eU4WBnyBwEipesJ4y7K7pd9i2', NULL, '127.0.0.1', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ0pWdVc1dW9YdTk4OEVJOFFzSGhSaUJNUEk2ek1IZTR3SWtaV2ZSayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwL2NpdHktc2l0ZW1hcC54bWwiO3M6NToicm91dGUiO3M6MTQ6InNpdGVtYXAuY2l0aWVzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793694604),
('G7z55pW0BTiNNzJiWY9zVtsCDjQtv65IiTA3G1qQ', NULL, '127.0.0.1', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibjZKWWNwYm1QZ1I0S0Z2TG03SDZvVEp4dUd0bXhkRnhIU2RBTXFubyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwL2FyZWEtc2l0ZW1hcC54bWwiO3M6NToicm91dGUiO3M6MTM6InNpdGVtYXAuYXJlYXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1793694605),
('GOePIacYmExlZ8npO2S5fc2VSH1pCCHPK91Li7EY', NULL, '127.0.0.1', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidUZtbmlOVDdDRWtXTzV5NFpDUFBNekoxYVVNd01lTG9iQjdxQldYTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwLnhtbCI7czo1OiJyb3V0ZSI7czo3OiJzaXRlbWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793694603),
('gRgKB5keuBqF07vTPZawZ8vJEmTZW5xf6l7O4PSi', NULL, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUDd1N3lqMGx3V2tnZjVudTRza0lWMEtqNWJsd3EySTdiZ1VnWWMwQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjA6Imh0dHA6Ly9mc2Fkdmlzb3J5LmFlIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1793691402),
('HrBIlLkeMelO9YZE01ADgBQyZmBNDIMJugubzkDm', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUmZSSkNsSG9Bdnk0Y3Q0cWdDRUN6eXQ5bWpLdEtrRWw2a0hsVmJoViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwL2luc2lnaHQtc2l0ZW1hcC54bWwiO3M6NToicm91dGUiO3M6MTY6InNpdGVtYXAuaW5zaWdodHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1793696539),
('I6X5McUr10iqMT6z5A78jsyf8ApTVePgYGslJgts', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS1pWcDNERHJ5QXJ6NGlnWnRBNmZXYkF4WFRNUEFwanRlTFl4TmtmTCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly9mc2Fkdmlzb3J5LmFlL3NpdGVtYXAueG1sIjtzOjU6InJvdXRlIjtzOjc6InNpdGVtYXAiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1793695453),
('jaAX3CD3uY4jJWBp7ygUeO23Rv3wur5G5X0NAth6', NULL, '127.0.0.1', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNmthVGFaRjFBYWxCcTY3bUZEZllDcjY1bVN4RThSbFlHQ0kzekxKbSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly9mc2Fkdmlzb3J5LmFlL3NpdGVtYXAueG1sIjtzOjU6InJvdXRlIjtzOjc6InNpdGVtYXAiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1793694800),
('jRKf617N7PGNCqUluz5VLKYPxX9jnrMEknhclL9c', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM3NyeXA5NjRMbUI1WklIZzZmUzdjSDRVUTBTemVkb1hMUk52RmdZZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwL2R5bmFtaWMtc2l0ZW1hcC54bWwiO3M6NToicm91dGUiO3M6MTU6InNpdGVtYXAuZHluYW1pYyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1793696593),
('kZCiuYowFDwV27eIolZYyW9ycC8ynnbWSgDBxotk', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN3JPQ3hBTmp6TDNOSlpzUkZBQXJONjk5OEtrek1rZFMxNU9meG41biI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yb2JvdHMudHh0IjtzOjU6InJvdXRlIjtzOjY6InJvYm90cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1793769335),
('LtDhRvspZ4phHHlgvekaB3lXbISSEtLKj9MzEnGO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ0xOUjJZTFVYVGFoc0N6am1rVzJvMVE1N1lOTExhZUdBSlRwNDB4bSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793769304),
('LuZGYBh6Jk1Ol5e7Q8DksHOfaKGyW7D3L4fm3OU7', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZmt1Vnhwdkk2aHRPOWRTRTFiUDV3czVQZmQ2ZVBlSDZpVzlxekFaUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwLnhtbCI7czo1OiJyb3V0ZSI7czo3OiJzaXRlbWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793695720),
('lWjFR6mo3vHRCvHxOaIl4dgdbi2TuFwJ7eaPTFiL', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMlAwTzVZbmh5WHc1b0JKTlR5WUxiRU5QWFc1ZW9CUWJ5bkhMRHVwNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwLnhtbCI7czo1OiJyb3V0ZSI7czo3OiJzaXRlbWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793695176),
('MLxNcmcHIJW1psKEvHZfYtHvgCm51I7Sr2671N3h', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVlZIVWFtTWI2SUU0ekx5ZVJBakltZWZaNUttaVRPNmhocUNrQzJDOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwL2xlZ2FsLXNpdGVtYXAueG1sIjtzOjU6InJvdXRlIjtzOjEzOiJzaXRlbWFwLmxlZ2FsIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793698171),
('nOATEII6i0aEliyJFIjdwqnvtIHSYSru6nNuJrGv', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibGduN1FBYkJvb0toUkVhMVVYSThRNWZSeDJJdHdxa1V6QUxzanpsUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwL3Byb2plY3Qtc2l0ZW1hcC54bWwiO3M6NToicm91dGUiO3M6MTY6InNpdGVtYXAucHJvamVjdHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1793694626),
('oJEPNJMTJ7E7bsXXOQMfdfVPh065xAPrYucnW7oh', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNVFDWUhNRElnZDBlR2YxVUlYRU9YdnFDSkJsR0J4aTBCbExtYzl5TiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793769347),
('oX8x2neaRbVPoXQpKTbxzqyVjAcJpye3cQIJzDix', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibjVIWDBNYTlDdzlTN0ZoS3M2TGVjc0pCcERHdkJ6enNEcGdKMjV0WCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwL3BhZ2Utc2l0ZW1hcC54bWwiO3M6NToicm91dGUiO3M6MTM6InNpdGVtYXAucGFnZXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1793696379),
('pNJ1Y2ObYw27wDadYIacaAzBbhrWlzopbtPTNqfG', NULL, '127.0.0.1', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ292dEpUcmk5ZEVVbVc2cGpNVUZ2VTJ2YmRmT2VUaUpEZVlaZmw0bSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9mc2Fkdmlzb3J5LmFlL3JvYm90cy50eHQiO3M6NToicm91dGUiO3M6Njoicm9ib3RzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793694857),
('qiH8QAnOXa8z3CTUMDHEZiYCUCggMd8WWnscBSJ8', NULL, '127.0.0.1', '', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUUtFY0dLQ29GYURYRjNqVTZWMlE5SktGZVNSUkRnYTI5M3VEekp5eiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMDoiaHR0cDovL2Ntcy5mc2Fkdmlzb3J5LmFlL2FkbWluIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly9jbXMuZnNhZHZpc29yeS5hZS9hZG1pbiI7czo1OiJyb3V0ZSI7czoxNToiYWRtaW4uZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793694799),
('QPwk6fQ2OcEmeuHv0DgLdx4nhjQqU3cgze6sDkB3', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRXdLbExUWmxRM1JxemVqa3JFTlU3TE1CR09TZFd1bndXNG5jV1RsMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwL3BhZ2Utc2l0ZW1hcC54bWwiO3M6NToicm91dGUiO3M6MTM6InNpdGVtYXAucGFnZXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1793694640),
('qVzieSB5TbaiyiYVr27GF42cYC6RSAFrCdGEj8yW', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib0dHajEwRGlrS3JGdjJmSVE4ZDlVMzdZRmZUaVAzOVBybGVNOVlpUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yb2JvdHMudHh0IjtzOjU6InJvdXRlIjtzOjY6InJvYm90cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1793698215),
('r0kF7v1IKekskiR2wH9BmbiVvRNK389Hy9DzZGXj', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM01mT1AwYlJVbGNrb3hHcmoxU2hVOVlKT2k0VFVVZ0d3Q1RzRUF6NyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwL2NpdHktc2l0ZW1hcC54bWwiO3M6NToicm91dGUiO3M6MTQ6InNpdGVtYXAuY2l0aWVzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793695251),
('RoVbSogWQxOiZdrfh8he4kuiJGkk8CMrzsSQQBSm', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYXZhRnJQOXdzb29FOE96SFJ0WWU2Q1Z2d09seGRBMG9aZW4xSHpzNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwLnhtbCI7czo1OiJyb3V0ZSI7czo3OiJzaXRlbWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793695438),
('rqdAwLevyS8tkBRF4NKHxXpS1auexOs7IUXXEPDK', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWmxpTHQzR08wOGpIaDdGSkFrM0dKSm9oUlNMUEJBbHI1TXBQb2NGViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwL3Byb2plY3Qtc2l0ZW1hcC54bWwiO3M6NToicm91dGUiO3M6MTY6InNpdGVtYXAucHJvamVjdHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1793695231),
('rQZ2G2eoOiJOhrRtdlAgXhwTZ9hFc0Z0vSLUr1Ib', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMWpTdTNUd0s5aDBZaTRjU29VWVFmN1lndGM1WEtzcmhhd0xuODFBMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwL3NlcnZpY2Utc2l0ZW1hcC54bWwiO3M6NToicm91dGUiO3M6MTY6InNpdGVtYXAuc2VydmljZXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1793696528),
('UGOAbmxeH09lj7lgy9ki0Y5YVf2oFrwgSLlKVLSU', NULL, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRlpic2p2UmpTNGE0ZGZGZXA3WlhrZGZybG01cW94VVd3NXUxMzU1cCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHBzOi8vZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793693286),
('uXUPoX8szsLV6RUPi4kbYO0iPupK6gkCQ0zeRTWt', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRmVCRTRxZDhrTGhEd3IzS0lZSHN1OEhYMUxYUmNsTzFUOFd2cVRWNyI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMyOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvcm9ib3RzLnR4dCI7czo1OiJyb3V0ZSI7czo2OiJyb2JvdHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1793703036),
('wqoRTxIIZnGri3Win1CYtWVvdNMcMb9JbDAryrge', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieXc0NjVvN3UzbDlFcERMenRXYmc2SXpkZDlMdGFKbHBJTWpzcU1HSSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwLnhtbCI7czo1OiJyb3V0ZSI7czo3OiJzaXRlbWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793695137),
('xRO1dgrUjc9qCgoOHThqTaFAn6n09MqjV5bODXk3', NULL, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieFY1Mzdmb3BJYWJkRlFoREJrWncxWVZXaG1EMEdLWldjelY1aGpJNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHBzOi8vZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1793692751),
('YldrvfEUF7QNYGjHiZ9Y0Qoq8RtbI7JqZIuh6eyw', NULL, '127.0.0.1', 'curl/8.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR0NXTXNmcVN4bTFXNDN3NFJJeEY4NGxMNFJwbE1TbXB4bE5rclNyQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hYm91dCI7czo1OiJyb3V0ZSI7czo1OiJhYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1793769512),
('yNJaYcXNYp7JaxpRGCOwXXoHM9HajRW9Nh8b5CLk', NULL, '127.0.0.1', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSVZmTnRmS3ljZmZ5amVUVUo2b1RmdzZrSUQzQnpTSjczcU42Wk1tbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXRlbWFwL2Jsb2ctc2l0ZW1hcC54bWwiO3M6NToicm91dGUiO3M6MTM6InNpdGVtYXAuYmxvZ3MiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1793694605);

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
(1, 'search_engine_indexing', '\"0\"', '2026-10-20 00:31:31', '2026-11-04 00:13:30');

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
(1, 'Admin', 'admin@fsadvisory.ae', NULL, '$2y$12$Bq5WB33hAvaJXgbDfyZ5MOukc/a6MQSBfU849t587cskXweJz9pNe', NULL, '2026-10-19 03:40:25', '2026-10-25 06:04:42');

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
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `global_sections`
--
ALTER TABLE `global_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `global_sections_section_key_unique` (`section_key`);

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
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `global_sections`
--
ALTER TABLE `global_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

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
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
