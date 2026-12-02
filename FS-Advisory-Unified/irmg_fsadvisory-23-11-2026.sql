-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 23, 2026 at 05:36 AM
-- Server version: 11.4.14-MariaDB
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `irmg_fsadvisory`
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
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`content`)),
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `global_sections`
--

INSERT INTO `global_sections` (`id`, `name`, `section_key`, `category`, `screenshot`, `blade_view`, `description`, `content`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Home - Key Statistics Counter', 'home-stats', 'Home Page', '/uploads/global-sections/gs_home_stats.png', 'partials.global_sections.home-stats', '4-Metric statistics bar showcasing Families Advised, Transaction Value, and Experience.', '{\"heading\":\"Key Statistics\",\"subtitle\":\"OUR TRACK RECORD\",\"items\":[{\"figure\":\"500+\",\"title\":\"500+\",\"label\":\"500+\",\"text\":\"Families Advised\",\"value\":\"Families Advised\"},{\"figure\":\"AED 1.2B+\",\"title\":\"AED 1.2B+\",\"label\":\"AED 1.2B+\",\"text\":\"Transaction Value\",\"value\":\"Transaction Value\"},{\"figure\":\"100%\",\"title\":\"100%\",\"label\":\"100%\",\"text\":\"Client First Approach\",\"value\":\"Client First Approach\"},{\"figure\":\"10+\",\"title\":\"10+\",\"label\":\"10+\",\"text\":\"Years of Experience\",\"value\":\"Years of Experience\"}]}', 2, 1, '2026-11-02 03:19:54', '2026-11-17 01:11:33'),
(2, 'About - Global Markets (Dubai, Karachi, Miami)', 'about-markets', 'About Page', '/uploads/global-sections/gs_about_markets.png', 'partials.global_sections.about-markets', '3 international market cards with city photography and regional coverage details.', '{\"heading\":\"OUR MARKETS\",\"title\":\"OUR MARKETS\",\"subtitle\":\"GLOBAL REACH\",\"items\":[{\"title\":\"Dubai, UAE\",\"image\":\"dubai.png\"},{\"title\":\"Karachi, Pakistan\",\"image\":\"karachi.png\"},{\"title\":\"Miami, USA\",\"image\":\"miami.png\"}]}', 11, 1, '2026-11-02 04:35:40', '2026-11-17 01:11:33'),
(3, 'Opportunities - Explore by Category', 'explore-opportunities', 'Opportunities Page', '/uploads/global-sections/gs_opportunities_categories.png', 'partials.global_sections.opportunities-categories', '3 lifestyle categories: Family Living, Investment, and Luxury properties.', '{\"heading\":\"EXPLORE OPPORTUNITIES BY CATEGORY\",\"title\":\"EXPLORE OPPORTUNITIES BY CATEGORY\",\"subtitle\":\"CATEGORIES\",\"body\":\"Discover properties and communities that match your lifestyle, your goals, and your vision for the future.\",\"items\":[{\"title\":\"Family Living\",\"text\":\"Communities designed for families and long-term happiness.\",\"image\":\"fam_livin.png\",\"icon\":\"Layer_1.png\"},{\"title\":\"Investment\",\"text\":\"High-potential opportunities focused on capital growth and rental returns.\",\"image\":\"investment.png\",\"icon\":\"Layer_1 (1).png\"},{\"title\":\"Luxury\",\"text\":\"Exceptional properties for those who seek the finest in lifestyle and design.\",\"image\":\"luxury.png\",\"icon\":\"Layer_1 (2).png\"}]}', 19, 1, '2026-11-02 05:30:40', '2026-11-17 01:11:33'),
(6, 'Home - Who We Are (3 Pillars)', 'home-whoweare', 'Home Page', '/uploads/global-sections/gs_home_whoweare.png', 'partials.global_sections.home-whoweare', '3 core value feature pillars (Goal-Focused, Market Insight, Independent Advice).', '{\"heading\":\"We don\'t sell properties. We build strategies.\",\"title\":\"We don\'t sell properties. We build strategies.\",\"subtitle\":\"WHO WE ARE\",\"body\":\"Our role is to understand your goals, analyse the market and guide you with independent advice that puts your interests first.\",\"buttonText\":\"BOOK STRATEGY CALL\",\"buttonUrl\":\"#booking-modal\",\"image\":\"whoweare.png\",\"items\":[{\"title\":\"Goal-Focused\",\"text\":\"Solutions aligned with your vision\",\"icon\":\"g.png\",\"image\":\"g.png\"},{\"title\":\"Market Insight\",\"text\":\"Data-driven analysis for decisions\",\"icon\":\"mar.png\",\"image\":\"mar.png\"},{\"title\":\"Independent advice\",\"text\":\"Unbiased guidance protecting interests\",\"icon\":\"ind.png\",\"image\":\"ind.png\"}]}', 3, 1, '2026-11-03 01:34:00', '2026-11-17 01:11:33'),
(7, 'Home - Featured Opportunities', 'home-opportunities', 'Home Page', '/uploads/global-sections/gs_home_opportunities.png', 'partials.global_sections.home-opportunities', '3 curated luxury property showcase cards (The Valley, Grand Polo Club, Dubai Hills).', '{\"heading\":\"Curated opportunities for your goals.\",\"title\":\"Curated opportunities for your goals.\",\"subtitle\":\"FEATURED OPPORTUNITIES\",\"buttonText\":\"View All Opportunities\",\"buttonUrl\":\"\\/opportunities\",\"items\":[{\"title\":\"The Valley\",\"subtitle\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"score\":\"92\",\"text\":\"A master-planned community designed for modern families.\",\"image\":\"the vally.png\",\"link\":\"\\/opportunities\"},{\"title\":\"Grand Polo Club & Resort\",\"subtitle\":\"By Emaar\",\"badge\":\"LIFESTYLE\",\"score\":\"89\",\"text\":\"Inspired by equestrian living and crafted for exceptional lifestyles.\",\"image\":\"grndpolo.png\",\"link\":\"\\/opportunities\"},{\"title\":\"Dubai Hills Estate\",\"subtitle\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"score\":\"87\",\"text\":\"Green spaces, great schools and connected living.\",\"image\":\"dubaihill.png\",\"link\":\"\\/opportunities\"}]}', 4, 1, '2026-11-03 01:34:00', '2026-11-17 01:11:33'),
(8, 'Home - Off-Plan Investment Showcase', 'home-offplan', 'Home Page', '/uploads/global-sections/gs_home_offplan.png', 'partials.global_sections.home-offplan', 'Dark luxury off-plan showcase banner with investment thesis and private booking.', '{\"heading\":\"Off-Plan Properties in Dubai\",\"title\":\"Off-Plan Properties in Dubai\",\"subtitle\":\"OFF-PLAN GUIDE & PROJECTS\",\"body\":\"<p>Off-plan property in Dubai refers to the purchase of a new home directly from the developer before construction is complete, typically at a launch price and with a flexible, staged payment plan. It has become the most widely used route into the Dubai real estate market, accounting for roughly three-quarters of all transactions in the emirate.<\\/p><p>We list more than 2,000 live off-plan projects from Dubai\'s leading developers, complete with verified pricing, detailed payment plans, and floor plans, giving investors a single, reliable source to research and compare opportunities across the city.<\\/p>\"}', 5, 1, '2026-11-03 01:34:00', '2026-11-17 01:11:33'),
(9, 'Home - Client Reviews Carousel', 'home-reviews', 'Home Page', '/uploads/global-sections/gs_home_reviews.png', 'partials.global_sections.home-reviews', 'Verified high-net-worth client testimonials carousel with ratings.', '{\"heading\":\"WHAT OUR CLIENTS SAY\",\"title\":\"WHAT OUR CLIENTS SAY\",\"subtitle\":\"5.0 RATED REVIEWS\"}', 6, 1, '2026-11-03 01:34:00', '2026-11-17 01:11:33'),
(10, 'Home - Buyer Guide & FAQs', 'home-faqs', 'Home Page', '/uploads/global-sections/gs_home_faqs.png', 'partials.global_sections.home-faqs', 'Interactive 2-column buyer guide FAQ accordion covering off-plan, visa, and escrow.', '{\"heading\":\"FREQUENTLY ASKED QUESTIONS\",\"title\":\"FREQUENTLY ASKED QUESTIONS\",\"subtitle\":\"ANSWERS TO COMMON INQUIRIES\"}', 7, 1, '2026-11-03 01:34:00', '2026-11-17 01:11:33'),
(12, 'About - Key Stats Counter', 'about-stats', 'About Page', '/uploads/global-sections/gs_about_stats.png', 'partials.global_sections.about-stats', 'About page 4-metric statistics bar with client-first performance figures.', '{\"heading\":\"Key Statistics\",\"subtitle\":\"AT A GLANCE\",\"items\":[{\"figure\":\"10+\",\"title\":\"10+\",\"label\":\"10+\",\"text\":\"Client First\",\"value\":\"Client First\"},{\"figure\":\"500+\",\"title\":\"500+\",\"label\":\"500+\",\"text\":\"Families Advised\",\"value\":\"Families Advised\"},{\"figure\":\"AED 1.2B+\",\"title\":\"AED 1.2B+\",\"label\":\"AED 1.2B+\",\"text\":\"Transaction Value\",\"value\":\"Transaction Value\"},{\"figure\":\"3\",\"title\":\"3\",\"label\":\"3\",\"text\":\"Markets\",\"value\":\"Markets\"}]}', 9, 1, '2026-11-03 01:34:00', '2026-11-17 01:11:33'),
(13, 'About - Our Values (4 Cards)', 'about-values', 'About Page', '/uploads/global-sections/gs_about_values.png', 'partials.global_sections.about-values', '4 foundational values cards (Client First, Integrity, Excellence, Long-Term Thinking).', '{\"heading\":\"OUR VALUES\",\"title\":\"OUR VALUES\",\"subtitle\":\"CORE PRINCIPLES\",\"body\":\"Uncompromising independence, proprietary quantitative research, and discretion for high-net-worth families in Dubai, Karachi, and Miami.\",\"items\":[{\"title\":\"CLIENT FIRST\",\"text\":\"Your goals come before everything else.\",\"icon\":\"client.png\",\"image\":\"client.png\"},{\"title\":\"INTEGRITY\",\"text\":\"Independent advice you can trust.\",\"icon\":\"integrity.png\",\"image\":\"integrity.png\"},{\"title\":\"EXCELLENCE\",\"text\":\"We set high standards in everything we do.\",\"icon\":\"excellence.png\",\"image\":\"excellence.png\"},{\"title\":\"LONG-TERM THINKING\",\"text\":\"We build relationships that last.\",\"icon\":\"long term.png\",\"image\":\"long term.png\"}]}', 10, 1, '2026-11-03 01:34:00', '2026-11-17 01:11:33'),
(15, 'Advisory - 5-Step Advisory Framework', 'advisory-framework', 'Advisory Page', '/uploads/global-sections/gs_advisory_framework.png', 'partials.global_sections.advisory-framework', '5 sequential advisory steps (Understand, Analyse, Curate, Advise, Support) with custom icons.', '{\"heading\":\"Our Advisory Framework\",\"title\":\"Our Advisory Framework\",\"subtitle\":\"STEP-BY-STEP PROCESS\",\"items\":[{\"badge\":\"STEP 1\",\"subtitle\":\"STEP 1\",\"title\":\"Understand\",\"text\":\"We start by understanding your goals, timeline, and risk appetite.\",\"icon\":\"understand.png\",\"image\":\"understand.png\"},{\"badge\":\"STEP 2\",\"subtitle\":\"STEP 2\",\"title\":\"Analyse\",\"text\":\"We review the market and identify developments that fit your criteria.\",\"icon\":\"analyse.png\",\"image\":\"analyse.png\"},{\"badge\":\"STEP 3\",\"subtitle\":\"STEP 3\",\"title\":\"Curate\",\"text\":\"We present a shortlist of options with clear analysis of each.\",\"icon\":\"curate.png\",\"image\":\"curate.png\"},{\"badge\":\"STEP 4\",\"subtitle\":\"STEP 4\",\"title\":\"Advise\",\"text\":\"We help you evaluate, negotiate, and decide with confidence.\",\"icon\":\"advise.png\",\"image\":\"advise.png\"},{\"badge\":\"STEP 5\",\"subtitle\":\"STEP 5\",\"title\":\"Complete\",\"text\":\"We support you through paperwork, handover, and ongoing management.\",\"icon\":\"complete.png\",\"image\":\"complete.png\"}]}', 13, 1, '2026-11-03 01:34:00', '2026-11-17 01:11:33'),
(16, 'Advisory - Who We Work With', 'advisory-whoweworkwith', 'Advisory Page', '/uploads/global-sections/gs_advisory_whoweworkwith.png', 'partials.global_sections.advisory-whoweworkwith', '3 client profile cards: Families, High-Yield Investors, and Global HNW Clients.', '{\"heading\":\"Who We Work With\",\"title\":\"Who We Work With\",\"subtitle\":\"OUR CLIENTELE\",\"items\":[{\"title\":\"Families\",\"text\":\"Finding The Right Home In The Right Community.\",\"icon\":\"families.png\",\"image\":\"families.png\"},{\"title\":\"Investors\",\"text\":\"Building Wealth Through Strategic Real Estate Investments.\",\"icon\":\"investor.png\",\"image\":\"investor.png\"},{\"title\":\"Global Clients\",\"text\":\"Cross-Border Advisory With Local Expertise You Can Trust.\",\"icon\":\"global.png\",\"image\":\"global.png\"}]}', 14, 1, '2026-11-03 01:34:00', '2026-11-17 01:11:33'),
(18, 'Services - Six Disciplines Grid', 'services-disciplines', 'Services Page', '/uploads/global-sections/gs_services_disciplines.png', 'partials.global_sections.services-disciplines', '6 core advisory disciplines (Property Advisory, Off-Plan, Investor Visa, Golden Visa, POA, Management).', '{\"heading\":\"Our Services & Disciplines\",\"title\":\"Our Services & Disciplines\",\"subtitle\":\"COMPREHENSIVE ADVISORY\",\"items\":[{\"badge\":\"01\",\"title\":\"Property Advisory\",\"text\":\"Independent advisory for buying, investing and building a resilient property portfolio.\"},{\"badge\":\"02\",\"title\":\"Property Management\",\"text\":\"End-to-end management for residential and investment properties, handled with care.\"},{\"badge\":\"03\",\"title\":\"Golden Visa Assistance\",\"text\":\"We help you secure your UAE Golden Visa through qualifying property investment.\"},{\"badge\":\"04\",\"title\":\"Investor Visa Assistance\",\"text\":\"Guidance and support for investor visa pathways and long-term residency in the UAE.\"},{\"badge\":\"05\",\"title\":\"Power of Attorney\",\"text\":\"Secure and reliable Power of Attorney services, prepared and executed in the UAE.\"},{\"badge\":\"06\",\"title\":\"Estate & Succession Planning\",\"text\":\"Wills, asset protection and succession planning built around peace of mind.\"}]}', 16, 1, '2026-11-03 01:34:00', '2026-11-17 01:11:33'),
(19, 'Services - Strategy Consultation Banner', 'consultation-banner', 'Services Page', '/uploads/global-sections/gs_services_consultation.png', 'partials.global_sections.consultation-banner', 'Dark luxury full-width callout banner with direct WhatsApp and booking buttons.', '{\"heading\":\"Need A Service Tailored To Your Needs?\",\"title\":\"Need A Service Tailored To Your Needs?\",\"subtitle\":\"STRATEGY SESSION\",\"body\":\"Tell us where you\'re starting from \\u2014 we\'ll map the advisory, legal and visa steps that apply to you.\",\"buttonText\":\"Book Strategy Session\",\"buttonUrl\":\"#booking-modal\",\"secondaryButtonText\":\"WhatsApp Advisory\",\"secondaryButtonUrl\":\"https:\\/\\/wa.me\\/971524474422\"}', 17, 1, '2026-11-03 01:34:00', '2026-11-17 01:11:33'),
(21, 'Opportunities - Digital Platform Showcase', 'opportunities-platform', 'Opportunities Page', '/uploads/global-sections/gs_opportunities_platform.png', 'partials.global_sections.opportunities-platform', 'Proprietary digital platform presentation with photorealistic laptop mockup.', '{\"heading\":\"EXPLORE ALL OPPORTUNITIES ON OUR DEDICATED PLATFORM.\",\"title\":\"EXPLORE ALL OPPORTUNITIES ON OUR DEDICATED PLATFORM.\",\"subtitle\":\"OPPORTUNITIES\",\"buttonText\":\"visit properties.fsadvisory.ae\",\"buttonUrl\":\"https:\\/\\/properties.fsadvisory.ae\",\"image\":\"laptop_Ss.png\"}', 20, 1, '2026-11-03 01:34:00', '2026-11-17 01:11:33'),
(22, 'Opportunities - Platform Features', 'opportunities-features', 'Opportunities Page', '/uploads/global-sections/gs_opportunities_features.png', 'partials.global_sections.opportunities-features', '3 core technology highlights: Expert Analysis, Transparent Process, Better Decisions.', '{\"heading\":\"Why Choose Our Platform\",\"title\":\"Why Choose Our Platform\",\"subtitle\":\"PLATFORM BENEFITS\",\"items\":[{\"title\":\"Expert Analysis\",\"subtitle\":\"Data-Driven Insight\",\"text\":\"For Every Opportunity\",\"icon\":\"expert_analysis.png\",\"image\":\"expert_analysis.png\"},{\"title\":\"Transparent Process\",\"subtitle\":\"Clear Information And\",\"text\":\"Complete Transparency.\",\"icon\":\"transparent.png\",\"image\":\"transparent.png\"},{\"title\":\"Better Decisions\",\"subtitle\":\"Guidance That Helps You\",\"text\":\"Invest With Confidence\",\"icon\":\"better_dec.png\",\"image\":\"better_dec.png\"}]}', 21, 1, '2026-11-03 01:34:00', '2026-11-17 01:11:33'),
(24, 'Insights - Market Intelligence Articles Grid', 'insights-cards', 'Insights Page', '/uploads/global-sections/gs_insights_cards.png', 'partials.global_sections.insights-cards', '4 featured intelligence reports: Market Outlook, Villa vs Apt, Payment Plans, Community Spotlight.', '{\"heading\":\"Latest Market Reports & Perspectives\",\"title\":\"Latest Market Reports & Perspectives\",\"subtitle\":\"RESEARCH & ANALYSIS\",\"items\":[{\"image\":\"outlook.png\",\"subtitle\":\"MARKET OUTLOOK\",\"badge\":\"MARKET OUTLOOK\",\"title\":\"DUBAI REAL ESTATE\",\"text\":\"MARKET OUTLOOK 2024\",\"link\":\"\\/insights\\/dubai-real-estate-market-outlook-2024\"},{\"image\":\"invest.png\",\"subtitle\":\"INVESTMENT GUIDE\",\"badge\":\"INVESTMENT GUIDE\",\"title\":\"VILLA VS APARTMENT:\",\"text\":\"WHICH IS RIGHT FOR YOU?\",\"link\":\"\\/insights\\/villa-vs-apartment-which-is-right-for-you\"},{\"image\":\"buyer.png\",\"subtitle\":\"BUYER GUIDE\",\"badge\":\"BUYER GUIDE\",\"title\":\"UNDERSTANDING PAYMENT\",\"text\":\"PLANS IN DUBAI\",\"link\":\"\\/insights\\/understanding-payment-plans-in-dubai\"},{\"image\":\"spotlight.png\",\"subtitle\":\"COMMUNITY SPOTLIGHT\",\"badge\":\"COMMUNITY SPOTLIGHT\",\"title\":\"WHY FAMILY LIVING\",\"text\":\"COMMUNITIES ARE IN DEMAND\",\"link\":\"\\/insights\\/why-family-living-communities-are-in-demand\"}]}', 23, 1, '2026-11-03 01:34:00', '2026-11-17 01:11:33');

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
(16, '2026_10_29_161500_create_global_sections_and_page_link_table', 3),
(17, '2026_11_05_000001_add_full_content_blocks_to_all_pages', 4),
(18, '2026_11_05_000002_add_faq_blocks_to_all_pages', 4),
(19, '2026_11_05_000003_add_content_to_global_sections_table', 4),
(20, '2026_11_17_000001_sync_opportunities_pillars_and_clean_blocks', 5);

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
('47f2cc5a5c9b7ec96eba0e33e1b6ca646faadbf2cbf06a8bd1c3d7f9797958c5d6c51e9a784ea2c5', 1, '01a157c9-572b-7228-a41d-8f4faf4b79c5', 'CMS Admin Access Token', '[]', 0, '2026-10-20 00:29:46', '2026-10-20 00:29:46', '2027-10-20 05:29:46'),
('d0e4e8efb43d67298285a62ed8b757d60e7fb5736a8c88f658b62fd8d39fd4581a87e4122f329734', 1, '01a157c9-572b-7228-a41d-8f4faf4b79c5', 'CMS Admin Access Token', '[]', 0, '2026-11-04 09:21:39', '2026-11-04 09:21:39', '2027-11-04 09:21:39');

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
('core-about', 'About FS Advisory', 'About FS Advisory', 'about', 'Published', 'About', 1, 'FS Core System', 'About Us | FS Advisory', 'Learn more about FS Advisory', NULL, 'https://fsadvisory.ae/about', '[]', 'Just now', '2026-10-19 03:40:25', '2026-11-19 11:18:35'),
('core-advisory', 'Advisory', 'Advisory', 'advisory', 'Published', 'Advisory', 1, 'FS Core System', NULL, NULL, NULL, 'https://fsadvisory.ae/advisory', '[]', 'Just now', '2026-10-19 03:40:25', '2026-11-18 10:44:22'),
('core-contact', 'Contact Us', 'Contact Us', 'contact', 'Published', 'Contact', 1, 'FS Core System', 'Contact Us | Book Strategy Session FS Real Estate', 'Book a 30-minute confidential strategy session with senior property advisors in Business Bay, Dubai.', 'contact fs advisory, real estate consultation dubai, business bay office', 'https://fsadvisory.ae/contact', '[]', 'Just now', '2026-10-19 03:40:25', '2026-11-18 09:57:23'),
('core-home', 'Home Page', 'Home Page', 'home', 'Published', 'Home', 1, 'FS Core System', NULL, NULL, NULL, 'https://fsadvisory.ae/', '[\"insights-cards\"]', 'Just now', '2026-10-19 03:40:25', '2026-11-18 06:44:18'),
('core-insights', 'Insights', 'Insights', 'insights', 'Published', 'Insights', 1, 'FS Core System', 'Insights | Dubai Real Estate Market Intelligence', 'Stay informed with the latest market trends, expert analysis, and investment guides across Dubai.', 'dubai real estate market insights, property investment guide', 'https://fsadvisory.ae/insights', NULL, 'Just now', '2026-10-19 03:40:25', '2026-11-03 03:07:54'),
('core-opportunities', 'Opportunities', 'Opportunities', 'opportunities', 'Published', 'Opportunities', 1, 'FS Core System', 'Opportunities | Curated Dubai Property Investment Opportunities', 'Explore curated off-plan and luxury property opportunities across Dubai.', 'dubai property opportunities, off-plan projects, emaar properties', 'https://fsadvisory.ae/opportunities', '[]', 'Just now', '2026-10-19 03:40:25', '2026-11-18 10:59:32'),
('core-services', 'Services', 'Services', 'services', 'Published', 'Services', 1, 'FS Core System', 'Services | Complete Advisory, Management & Legal Services Dubai', 'From property advisory and management to Golden Visa assistance and succession planning across the UAE.', 'dubai real estate services, property management dubai, golden visa assistance, power of attorney uae', 'https://fsadvisory.ae/services', '[]', 'Just now', '2026-10-19 03:40:25', '2026-11-18 11:57:41'),
('legal-cookie-policy', 'Cookie Policy', 'Cookie Policy', 'cookie-policy', 'Published', 'Legal', 1, 'FS Core System', 'Cookie Policy | FS Real Estate Advisory Dubai', 'Understand how cookies and tracking technologies are utilized across the FS Real Estate Advisory website.', 'cookie policy, cookies, tracking technologies, analytics, advertising tags, fs advisory', 'https://fsadvisory.ae/cookie-policy', NULL, NULL, '2026-10-20 07:24:09', '2026-11-03 03:07:54'),
('legal-disclaimer', 'Disclaimer', 'Disclaimer', 'disclaimer', 'Published', 'Legal', 1, 'FS Core System', 'Disclaimer | FS Real Estate Advisory Dubai', 'Important disclosures, general information statements, and regulatory details regarding FS Real Estate Advisory.', 'disclaimer, real estate disclaimer, investment disclosure, uae real estate rules, fs advisory', 'https://fsadvisory.ae/disclaimer', NULL, NULL, '2026-10-20 07:24:09', '2026-11-03 03:07:54'),
('legal-privacy-policy', 'Privacy Policy', 'Privacy Policy', 'privacy-policy', 'Published', 'Legal', 1, 'FS Core System', 'Privacy Policy | FS Real Estate Advisory Dubai', 'Learn how FS Real Estate Advisory collects, uses, and protects your personal data in accordance with UAE PDPL and GDPR.', 'privacy policy, data protection, uae pdpl, gdpr, fs advisory privacy', 'https://fsadvisory.ae/privacy-policy', '[]', NULL, '2026-10-20 07:24:09', '2026-11-18 07:20:54'),
('legal-terms-conditions', 'Terms & Conditions', 'Terms & Conditions', 'terms-conditions', 'Published', 'Legal', 1, 'FS Core System', 'Terms & Conditions | FS Real Estate Advisory Dubai', 'Review the Terms & Conditions governing your use of the FS Real Estate Advisory platform and advisory services.', 'terms and conditions, terms of use, legal agreement, real estate advisory terms, fs advisory', 'https://fsadvisory.ae/terms-conditions', '[]', NULL, '2026-10-20 07:24:09', '2026-11-04 10:34:07'),
('service-golden-visa-1795069883', 'Golden Visa', 'Golden Visa', 'golden-visa', 'Published', 'Service', 0, 'FS Advisory Admin', 'Golden Visa | FS Real Estate Advisory Dubai', 'Explore comprehensive Golden Visa solutions engineered for high-net-worth investors across Dubai and the UAE.', 'Golden Visa, dubai real estate, luxury property advisory, fs advisory', 'https://fsadvisory.ae/services/golden-visa', '[\"home-stats\",\"home-whoweare\",\"home-opportunities\",\"home-reviews\"]', '2026-11-19 06:31:44', '2026-11-19 06:31:23', '2026-11-19 06:31:44');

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
('about-hero', 'core-about', 'text', 'AboutHeroSection', 1, 1, '{\"sectionName\":\"1. About Hero Section\",\"isVisible\":true,\"subtitle\":\"ABOUT FS ADVISORY\",\"title\":\"WE EXIST TO BRING CLARITY, INTEGRITY AND STRATEGY TO REAL ESTATE DECISIONS\",\"body\":\"FS Advisory was founded on a simple belief \\u2014 that real estate decisions are too important to be based on sales pressure or incomplete information.\\r\\n\\r\\nWe are here to guide families and investors to build wealth and a better life through property.\",\"buttonText\":\"READ MORE\",\"buttonUrl\":\"\\/contact\",\"images\":[{\"id\":\"abt-img-1\",\"url\":\"\\/about_hero.png\",\"alt\":\"FS Advisory Office\",\"caption\":\"FS Office (\\/about_hero.png)\"}],\"page_name\":\"WE EXIST TO BRING CLARITY, INTEGRITY AND STRATEGY TO REAL ESTATE DECISIONS\",\"heading\":\"WE EXIST TO BRING CLARITY, INTEGRITY AND STRATEGY TO REAL ESTATE DECISIONS\",\"image\":\"\\/about_hero.png\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\"}', '2026-10-19 03:40:25', '2026-11-19 11:18:35'),
('about-markets', 'core-about', 'section', 'AboutMarketsSection', 1, 4, '{\"sectionName\":\"4. Our Markets\",\"heading\":\"OUR MARKETS\",\"title\":\"OUR MARKETS\",\"subtitle\":\"GLOBAL REACH\",\"items\":[{\"title\":\"Dubai, UAE\",\"figure\":\"Dubai, UAE\",\"label\":\"Dubai, UAE\",\"text\":\"\",\"value\":\"\",\"description\":\"\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/dubai.png\",\"link\":\"\",\"icon\":\"\\/dubai.png\"},{\"title\":\"Karachi, Pakistan\",\"figure\":\"Karachi, Pakistan\",\"label\":\"Karachi, Pakistan\",\"text\":\"\",\"value\":\"\",\"description\":\"\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/karachi.png\",\"link\":\"\",\"icon\":\"\\/karachi.png\"},{\"title\":\"Miami, USA\",\"figure\":\"Miami, USA\",\"label\":\"Miami, USA\",\"text\":\"\",\"value\":\"\",\"description\":\"\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/miami.png\",\"link\":\"\",\"icon\":\"\\/miami.png\"}],\"page_name\":\"OUR MARKETS\",\"buttonText\":\"\",\"buttonUrl\":\"\"}', '2026-10-27 02:39:29', '2026-11-19 11:18:35'),
('about-stats', 'core-about', 'section', 'StatsSection', 1, 2, '{\"sectionName\":\"2. Track Record & Stats\",\"isVisible\":true,\"title\":\"Track Record & Stats Bar\",\"body\":\"10+ Client First \\u2022 500+ Families Advised \\u2022 AED 1.2B+ Transaction Value \\u2022 3 Markets\",\"bgColor\":\"white\",\"items\":[{\"title\":\"10+\",\"figure\":\"10+\",\"label\":\"10+\",\"text\":\"Client First\",\"value\":\"Client First\",\"description\":\"Client First\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"},{\"title\":\"500+\",\"figure\":\"500+\",\"label\":\"500+\",\"text\":\"Families Advised\",\"value\":\"Families Advised\",\"description\":\"Families Advised\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"},{\"title\":\"AED 1.2B+\",\"figure\":\"AED 1.2B+\",\"label\":\"AED 1.2B+\",\"text\":\"Transaction Value\",\"value\":\"Transaction Value\",\"description\":\"Transaction Value\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"},{\"title\":\"3\",\"figure\":\"3\",\"label\":\"3\",\"text\":\"Markets\",\"value\":\"Markets\",\"description\":\"Markets\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"}],\"page_name\":\"Track Record & Stats Bar\",\"heading\":\"Track Record & Stats Bar\"}', '2026-10-19 03:40:25', '2026-11-19 11:18:35'),
('about-values', 'core-about', 'text', 'AboutValuesSection', 1, 3, '{\"sectionName\":\"3. Our Values\",\"isVisible\":true,\"title\":\"OUR VALUES\",\"subtitle\":\"OUR MARKETS\",\"body\":\"Uncompromising independence, proprietary quantitative research, and discretion for high-net-worth families in Dubai, Karachi, and Miami.\",\"alignment\":\"left\",\"bgColor\":\"white\",\"items\":[{\"title\":\"Client First\",\"figure\":\"Client First\",\"label\":\"Client First\",\"text\":\"Your goals come before everything else.\",\"value\":\"Your goals come before everything else.\",\"description\":\"Your goals come before everything else.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/client.png\",\"link\":\"\",\"icon\":\"\\/client.png\"},{\"title\":\"Integrity\",\"figure\":\"Integrity\",\"label\":\"Integrity\",\"text\":\"Independent advice you can trust.The standard every real estate consultant on our team is held to.\",\"value\":\"Independent advice you can trust.The standard every real estate consultant on our team is held to.\",\"description\":\"Independent advice you can trust.The standard every real estate consultant on our team is held to.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/integrity.png\",\"link\":\"\",\"icon\":\"\\/integrity.png\"},{\"title\":\"Excellence\",\"figure\":\"Excellence\",\"label\":\"Excellence\",\"text\":\"We set high standards in everything we do.\",\"value\":\"We set high standards in everything we do.\",\"description\":\"We set high standards in everything we do.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/excellence.png\",\"link\":\"\",\"icon\":\"\\/excellence.png\"},{\"title\":\"Long-Term Thinking\",\"figure\":\"Long-Term Thinking\",\"label\":\"Long-Term Thinking\",\"text\":\"We build relationships that last.\",\"value\":\"We build relationships that last.\",\"description\":\"We build relationships that last.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/long term.png\",\"link\":\"\",\"icon\":\"\\/long term.png\"}],\"images\":[{\"id\":\"abt-img-dubai\",\"url\":\"\\/dubai.png\",\"alt\":\"Dubai, UAE\",\"caption\":\"Dubai, UAE\"},{\"id\":\"abt-img-karachi\",\"url\":\"\\/karachi.png\",\"alt\":\"Karachi, Pakistan\",\"caption\":\"Karachi, Pakistan\"},{\"id\":\"abt-img-miami\",\"url\":\"\\/miami.png\",\"alt\":\"Miami, USA\",\"caption\":\"Miami, USA\"}],\"page_name\":\"OUR VALUES\",\"heading\":\"OUR VALUES\",\"image\":\"\\/dubai.png\",\"buttonText\":\"BOOK STRATEGY SESSION\",\"buttonUrl\":\"#booking-modal\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\"}', '2026-10-19 03:40:25', '2026-11-19 11:18:35'),
('advisory-clients', 'core-advisory', 'text', 'WhoWeWorkWithSection', 1, 3, '{\"sectionName\":\"3. Who We Work With Section\",\"isVisible\":true,\"title\":\"Who We Work With\",\"body\":\"\",\"alignment\":\"center\",\"bgColor\":\"white\",\"items\":[{\"title\":\"Families\",\"figure\":\"Families\",\"label\":\"Families\",\"text\":\"Finding The Right Home In The Right Community.\",\"value\":\"Finding The Right Home In The Right Community.\",\"description\":\"Finding The Right Home In The Right Community.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/families.png\",\"link\":\"\",\"icon\":\"\\/families.png\"},{\"title\":\"Investors\",\"figure\":\"Investors\",\"label\":\"Investors\",\"text\":\"Building Wealth Through Strategic Real Estate Investments.\",\"value\":\"Building Wealth Through Strategic Real Estate Investments.\",\"description\":\"Building Wealth Through Strategic Real Estate Investments.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/investor.png\",\"link\":\"\",\"icon\":\"\\/investor.png\"},{\"title\":\"Global Clients\",\"figure\":\"Global Clients\",\"label\":\"Global Clients\",\"text\":\"Cross-Border Advisory With Local Expertise You Can Trust.\",\"value\":\"Cross-Border Advisory With Local Expertise You Can Trust.\",\"description\":\"Cross-Border Advisory With Local Expertise You Can Trust.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/global.png\",\"link\":\"\",\"icon\":\"\\/global.png\"}],\"page_name\":\"Who We Work With\",\"heading\":\"Who We Work With\",\"subtitle\":\"\"}', '2026-10-19 03:40:25', '2026-11-18 10:44:22'),
('advisory-framework', 'core-advisory', 'section', 'AdvisoryFrameworkSection', 1, 2, '{\"sectionName\":\"2. Five-Step Advisory Framework\",\"isVisible\":true,\"title\":\"Our Advisory Framework\",\"body\":\"We follow a disciplined advisory framework to help you make confident real estate decisions.......\",\"bgColor\":\"white\",\"items\":[{\"title\":\"Understand\",\"figure\":\"Understand\",\"label\":\"Understand\",\"text\":\"We learn about your goals, lifestyle and investment objectives.\",\"value\":\"We learn about your goals, lifestyle and investment objectives.\",\"description\":\"We learn about your goals, lifestyle and investment objectives.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"01\",\"category\":\"01\",\"score\":\"\",\"image\":\"\\/understand.png\",\"link\":\"\",\"icon\":\"\\/understand.png\"},{\"title\":\"Analyses\",\"figure\":\"Analyses\",\"label\":\"Analyses\",\"text\":\"We research the market and evaluate all variables.\",\"value\":\"We research the market and evaluate all variables.\",\"description\":\"We research the market and evaluate all variables.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"02\",\"category\":\"02\",\"score\":\"\",\"image\":\"\\/analyses.png\",\"link\":\"\",\"icon\":\"\\/analyses.png\"},{\"title\":\"Curate\",\"figure\":\"Curate\",\"label\":\"Curate\",\"text\":\"We shortlist the most relevant opportunities for you.\",\"value\":\"We shortlist the most relevant opportunities for you.\",\"description\":\"We shortlist the most relevant opportunities for you.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"03\",\"category\":\"03\",\"score\":\"\",\"image\":\"\\/curate.png\",\"link\":\"\",\"icon\":\"\\/curate.png\"},{\"title\":\"Advise\",\"figure\":\"Advise\",\"label\":\"Advise\",\"text\":\"We provide independent recommendations with clarity.\",\"value\":\"We provide independent recommendations with clarity.\",\"description\":\"We provide independent recommendations with clarity.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"04\",\"category\":\"04\",\"score\":\"\",\"image\":\"\\/advise.png\",\"link\":\"\",\"icon\":\"\\/advise.png\"},{\"title\":\"Support\",\"figure\":\"Support\",\"label\":\"Support\",\"text\":\"We stay with you beyond the purchase for the long run.\",\"value\":\"We stay with you beyond the purchase for the long run.\",\"description\":\"We stay with you beyond the purchase for the long run.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"05\",\"category\":\"05\",\"score\":\"\",\"image\":\"\\/support.png\",\"link\":\"\",\"icon\":\"\\/support.png\"}],\"page_name\":\"Our Advisory Framework\",\"heading\":\"Our Advisory Framework\"}', '2026-10-19 03:40:25', '2026-11-18 10:44:22'),
('advisory-hero', 'core-advisory', 'text', 'AdvisoryHeroSection', 1, 1, '{\"sectionName\":\"1. Advisory Hero Section\",\"isVisible\":true,\"title\":\"OUR ADVISORY\",\"subtitle\":\"APPROACH\",\"body\":\"We follow a disciplined advisory framework to help you make confident real estate decisions.\",\"buttonText\":\"BOOK CONSULTATION\",\"buttonUrl\":\"\\/contact\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\",\"images\":[{\"id\":\"adv-hero-img\",\"url\":\"\\/advisoryhero.png\",\"alt\":\"Advisory Approach\",\"caption\":\"Advisory Hero (\\/advisoryhero.png)\"}],\"page_name\":\"OUR ADVISORY\",\"heading\":\"OUR ADVISORY\",\"image\":\"\\/advisoryhero.png\"}', '2026-10-19 03:40:25', '2026-11-18 10:44:22'),
('block-about-faqs', 'core-about', 'FaqSection', 'FaqSection', 1, 6, '{\"sectionName\":\"FAQs\",\"heading\":\"Frequently Asked Questions\",\"subtitle\":\"ANSWERS & COMMON INQUIRIES\",\"items\":[{\"question\":\"What advisory services are provided for About FS Advisory?\",\"answer\":\"FS Advisory provides end-to-end bespoke guidance, regulatory compliance, portfolio structuring, and dedicated acquisition advisory tailored specifically to your objectives.\",\"title\":\"What advisory services are provided for About FS Advisory?\",\"label\":\"What advisory services are provided for About FS Advisory?\",\"text\":\"FS Advisory provides end-to-end bespoke guidance, regulatory compliance, portfolio structuring, and dedicated acquisition advisory tailored specifically to your objectives.\",\"value\":\"FS Advisory provides end-to-end bespoke guidance, regulatory compliance, portfolio structuring, and dedicated acquisition advisory tailored specifically to your objectives.\"},{\"question\":\"How can I schedule a consultation with an FS Advisory partner?\",\"answer\":\"You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.\",\"title\":\"How can I schedule a consultation with an FS Advisory partner?\",\"label\":\"How can I schedule a consultation with an FS Advisory partner?\",\"text\":\"You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.\",\"value\":\"You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.\"}],\"title\":\"Frequently Asked Questions\",\"page_name\":\"Frequently Asked Questions\"}', '2026-11-17 00:49:32', '2026-11-19 11:18:35'),
('block-about-fullcontent', 'core-about', 'FullContentSection', 'FullContentSection', 1, 5, '{\"sectionName\":\"Full In-Depth Content\",\"heading\":\"About FS Advisory\",\"title\":\"About FS Advisory\",\"subtitle\":\"IN-DEPTH OVERVIEW & INSIGHTS\",\"body\":\"\",\"page_name\":\"About FS Advisory\",\"buttonText\":\"\",\"buttonUrl\":\"\"}', '2026-11-17 00:49:32', '2026-11-19 11:18:35'),
('block-advisory-faqs', 'core-advisory', 'FaqSection', 'FaqSection', 1, 5, '{\"sectionName\":\"FAQs\",\"heading\":\"Frequently Asked Questions\",\"subtitle\":\"ANSWERS & COMMON INQUIRIES\",\"items\":[{\"question\":\"What makes FS Real Estate & Advisory\'s approach different from a typical agency?\",\"answer\":\"Our five-stage framework \\u2014 Understand, Analyse, Curate, Advise, Support \\u2014 puts your goals ahead of any specific property, and our advisory relationship continues well beyond the purchase itself.\",\"title\":\"What makes FS Real Estate & Advisory\'s approach different from a typical agency?\",\"label\":\"What makes FS Real Estate & Advisory\'s approach different from a typical agency?\",\"text\":\"Our five-stage framework \\u2014 Understand, Analyse, Curate, Advise, Support \\u2014 puts your goals ahead of any specific property, and our advisory relationship continues well beyond the purchase itself.\",\"value\":\"Our five-stage framework \\u2014 Understand, Analyse, Curate, Advise, Support \\u2014 puts your goals ahead of any specific property, and our advisory relationship continues well beyond the purchase itself.\"},{\"question\":\"What does real estate advisory in Dubai actually involve?\",\"answer\":\"It involves understanding a client\'s goals, researching the market thoroughly, shortlisting genuinely relevant opportunities, providing independent recommendations, and staying involved long after the transaction closes.\",\"title\":\"What does real estate advisory in Dubai actually involve?\",\"label\":\"What does real estate advisory in Dubai actually involve?\",\"text\":\"It involves understanding a client\'s goals, researching the market thoroughly, shortlisting genuinely relevant opportunities, providing independent recommendations, and staying involved long after the transaction closes.\",\"value\":\"It involves understanding a client\'s goals, researching the market thoroughly, shortlisting genuinely relevant opportunities, providing independent recommendations, and staying involved long after the transaction closes.\"},{\"question\":\"How is Dubai property advisors\' guidance different from a real estate agent\'s advice?\",\"answer\":\"An agent is typically focused on closing a specific sale. Dubai property advisors take a broader view, evaluating how a property fits your overall goals, financing, and long-term strategy.\",\"title\":\"How is Dubai property advisors\' guidance different from a real estate agent\'s advice?\",\"label\":\"How is Dubai property advisors\' guidance different from a real estate agent\'s advice?\",\"text\":\"An agent is typically focused on closing a specific sale. Dubai property advisors take a broader view, evaluating how a property fits your overall goals, financing, and long-term strategy.\",\"value\":\"An agent is typically focused on closing a specific sale. Dubai property advisors take a broader view, evaluating how a property fits your overall goals, financing, and long-term strategy.\"},{\"question\":\"Who benefits most from advisory services like these?\",\"answer\":\"Families searching for the right community, investors building or diversifying a portfolio, and global clients navigating the UAE market from abroad all benefit from a structured advisory relationship.\",\"title\":\"Who benefits most from advisory services like these?\",\"label\":\"Who benefits most from advisory services like these?\",\"text\":\"Families searching for the right community, investors building or diversifying a portfolio, and global clients navigating the UAE market from abroad all benefit from a structured advisory relationship.\",\"value\":\"Families searching for the right community, investors building or diversifying a portfolio, and global clients navigating the UAE market from abroad all benefit from a structured advisory relationship.\"},{\"question\":\"What is Family Advisory within your areas of advisory?\",\"answer\":\"Family Advisory focuses on finding the right home in the right community, weighing factors like schools, lifestyle, and long-term livability rather than just price and size.\",\"title\":\"What is Family Advisory within your areas of advisory?\",\"label\":\"What is Family Advisory within your areas of advisory?\",\"text\":\"Family Advisory focuses on finding the right home in the right community, weighing factors like schools, lifestyle, and long-term livability rather than just price and size.\",\"value\":\"Family Advisory focuses on finding the right home in the right community, weighing factors like schools, lifestyle, and long-term livability rather than just price and size.\"},{\"question\":\"How does Portfolio Advisory differ from Investment Advisory?\",\"answer\":\"Investment Advisory focuses on evaluating a specific opportunity\'s yield and growth potential, while Portfolio Advisory looks at how that opportunity fits alongside a client\'s existing holdings and broader strategy.\",\"title\":\"How does Portfolio Advisory differ from Investment Advisory?\",\"label\":\"How does Portfolio Advisory differ from Investment Advisory?\",\"text\":\"Investment Advisory focuses on evaluating a specific opportunity\'s yield and growth potential, while Portfolio Advisory looks at how that opportunity fits alongside a client\'s existing holdings and broader strategy.\",\"value\":\"Investment Advisory focuses on evaluating a specific opportunity\'s yield and growth potential, while Portfolio Advisory looks at how that opportunity fits alongside a client\'s existing holdings and broader strategy.\"},{\"question\":\"Is real estate advisory only useful for first-time buyers?\",\"answer\":\"No. Experienced investors benefit just as much, particularly around portfolio balance, exit timing, and identifying risks a purely transactional relationship might not surface.\",\"title\":\"Is real estate advisory only useful for first-time buyers?\",\"label\":\"Is real estate advisory only useful for first-time buyers?\",\"text\":\"No. Experienced investors benefit just as much, particularly around portfolio balance, exit timing, and identifying risks a purely transactional relationship might not surface.\",\"value\":\"No. Experienced investors benefit just as much, particularly around portfolio balance, exit timing, and identifying risks a purely transactional relationship might not surface.\"},{\"question\":\"What does \\\"cross-border advisory\\\" mean for global clients?\",\"answer\":\"It means translating UAE-specific regulations, processes, and market dynamics into something genuinely understandable and actionable for clients based outside the country.\",\"title\":\"What does \\\"cross-border advisory\\\" mean for global clients?\",\"label\":\"What does \\\"cross-border advisory\\\" mean for global clients?\",\"text\":\"It means translating UAE-specific regulations, processes, and market dynamics into something genuinely understandable and actionable for clients based outside the country.\",\"value\":\"It means translating UAE-specific regulations, processes, and market dynamics into something genuinely understandable and actionable for clients based outside the country.\"},{\"question\":\"How does data-driven strategy improve real estate decisions in Dubai?\",\"answer\":\"It replaces guesswork with evidence. Pricing trends, developer track records, and market data all inform recommendations, giving clients clarity rather than relying on instinct alone\",\"title\":\"How does data-driven strategy improve real estate decisions in Dubai?\",\"label\":\"How does data-driven strategy improve real estate decisions in Dubai?\",\"text\":\"It replaces guesswork with evidence. Pricing trends, developer track records, and market data all inform recommendations, giving clients clarity rather than relying on instinct alone\",\"value\":\"It replaces guesswork with evidence. Pricing trends, developer track records, and market data all inform recommendations, giving clients clarity rather than relying on instinct alone\"},{\"question\":\"What happens after I book a strategy session?\",\"answer\":\"We begin with the Understand stage of our framework, learning about your goals, lifestyle, and investment objectives before any specific property or advisory area enters the conversation.\",\"title\":\"What happens after I book a strategy session?\",\"label\":\"What happens after I book a strategy session?\",\"text\":\"We begin with the Understand stage of our framework, learning about your goals, lifestyle, and investment objectives before any specific property or advisory area enters the conversation.\",\"value\":\"We begin with the Understand stage of our framework, learning about your goals, lifestyle, and investment objectives before any specific property or advisory area enters the conversation.\"}],\"title\":\"Frequently Asked Questions\",\"page_name\":\"Frequently Asked Questions\"}', '2026-11-17 00:49:32', '2026-11-18 10:44:22'),
('block-advisory-fullcontent', 'core-advisory', 'FullContentSection', 'FullContentSection', 1, 4, '{\"sectionName\":\"Full In-Depth Content\",\"heading\":\"Advisory\",\"title\":\"Advisory\",\"subtitle\":\"IN-DEPTH OVERVIEW & INSIGHTS\",\"body\":\"<p>Good decisions rarely happen by accident. They happen because someone followed a disciplined process, weighed the right variables, and resisted the temptation to rush toward the nearest available option. That\'s the philosophy behind every engagement we run, and it\'s why real estate advisory in Dubai looks fundamentally different when it\'s built around a framework rather than a sales pitch.<\\/p><h2 class=\\\"\\\">A Framework, Not a Formula<\\/h2><p>Real estate advisory in Dubai only works if it\'s repeatable, transparent, and fully centred on the client rather than the transaction. Our five-stage framework exists precisely for that reason.<\\/p><ul><li><b>Understanding<\\/b> comes first, always. Before any property enters the conversation, we learn about your goals, lifestyle, and investment objectives, because a family relocating for schools has almost nothing in common, strategically, with an investor diversifying a portfolio, even if they end up looking at similar properties.<\\/li><li><b>Analysis<\\/b> is where the market gets interrogated properly. We research pricing trends, developer track records, community trajectories, and dozens of other variables that a quick portal search simply won\'t surface. The backbone of any credible advisory services business is the willingness to do the unglamorous research before making a single recommendation.<\\/li><li><b>Curating<\\/b> narrows that research into a genuinely relevant shortlist. Rather than presenting an overwhelming list of \\\"options,\\\" we filter down to what actually fits your goals, so every property you\'re shown has already earned its place on the list.<\\/li><li><b>Advice<\\/b> is where independence matters most. We provide recommendations with clarity, including telling clients directly when something isn\'t the right fit. This is a standard most advisory business services in this market don\'t consistently hold themselves to.<\\/li><li><b>Support<\\/b> doesn\'t end at signing. We stay with clients beyond the purchase for the long run, because a property decision\'s real consequences like rental performance, resale timing, visa implications play out over years, not days.<\\/li><\\/ul><h2 class=\\\"\\\">Who We Work With<\\/h2><p>Real estate advisory in Dubai looks different depending on who\'s sitting across the table, and we\'ve built distinct approaches for three types of clients.<\\/p><h3 class=\\\"\\\">Families<\\/h3><p>Families come to us looking for more than a floor plan. They want the right home in the right community, weighed against schools, lifestyle, and long-term livability.&nbsp;<\\/p><h3 class=\\\"\\\">Investors<\\/h3><p>Investors are focused on building wealth through strategic real estate decisions, where portfolio balance and yield matter more than any single property\'s curb appeal.<\\/p><h3 class=\\\"\\\">Global Clients&nbsp;<\\/h3><p>Global clients need something else entirely: cross-border advisory with local expertise they can trust, bridging the gap between unfamiliar UAE regulations and the standards they\'re used to in their home market.<\\/p><p>Each of these relationships draws on the same underlying framework, but the emphasis shifts. A family\'s advisory conversation leans heavily on lifestyle and community fit. An investor\'s leans on yield, liquidity, and portfolio construction. A global client\'s leans on translation, making an unfamiliar market feel navigable.<\\/p><h2 class=\\\"\\\">Strategy That Works: Independent, Objective, Aligned With Your Goals<\\/h2><p>Three pillars hold up everything we do.&nbsp;<\\/p><h3 class=\\\"\\\">UAE Market Expertise<\\/h3><p>UAE market expertise gives us in-depth local insight that goes beyond headline statistics. The kind of granular, on-the-ground knowledge that only comes from years of tracking this specific market.&nbsp;<\\/p><h3 class=\\\"\\\">Data-Driven Strategy<\\/h3><p>Data-driven strategy brings clarity to every decision, replacing gut instinct with evidence wherever possible.&nbsp;<\\/p><h3 class=\\\"\\\">A Focus On Your Goals<\\/h3><p>And your goals, our focus means every recommendation is built around tailored strategies that actually deliver for the person in front of us, not a generic buyer profile.<\\/p><p>This is what separates genuine real estate advisory from a transactional sales relationship. Advisory means the incentive structure is built around your outcome, not our next commission,&nbsp; and that distinction shapes every conversation from the first meeting onward.<\\/p><h2 class=\\\"\\\">Our Areas of Advisory<\\/h2><p>Because no two clients need exactly the same guidance, we\'ve organised our expertise into four focused areas.&nbsp;<\\/p><ul><li><b>Family Advisory<\\/b> covers everything from community selection to school proximity and long-term lifestyle fit.&nbsp;<\\/li><li><b>Investment Advisory<\\/b> focuses on yield, growth potential, and matching properties to a client\'s specific return expectations.&nbsp;<\\/li><li><b>Portfolio Advisory<\\/b> looks at the bigger picture, how a new acquisition fits alongside existing holdings, and whether diversification or consolidation makes more sense at a given stage.<\\/li><li><b>Cross-border<\\/b> Advisory supports clients navigating the UAE market from abroad, translating unfamiliar processes into something genuinely manageable.<\\/li><\\/ul><p>Together, these four areas make up a genuinely comprehensive Dubai property advisors practice, one built to handle a first-time family purchase and a multi-property investment strategy with equal seriousness.<\\/p><h2 class=\\\"\\\">Why the Framework Matters More Than the Property<\\/h2><p>It\'s tempting to think the property is the product and the advisory is just the process around it. We\'d argue it\'s the other way around. The framework: understand, analyse, curate, advise, support, is what actually determines whether a purchase performs the way it was supposed to, years after the transaction closes. A beautifully designed unit purchased without proper analysis of the developer\'s track record, or without understanding how it fits a client\'s broader portfolio, is still a poorly advised decision, regardless of how the building itself turns out.<\\/p><p>That\'s the real reason advisory services matter so much more in a market like Dubai\'s, where volume and marketing noise can easily drown out the more careful, unglamorous work of actually matching a property to a client\'s goals. Every stage of our framework exists to slow that process down just enough to get it right.<\\/p><p>Whether you\'re a family searching for the right community, an investor building a resilient portfolio, or a global client navigating this market for the first time, our approach to real estate advisory Dubai clients rely on starts the same way every time, that is, with your goals, not our inventory.<\\/p><p><b>Book a strategy session, or explore the opportunities we currently recommend, and experience a process built around getting the decision right, not just getting it done.<\\/b><\\/p>\",\"page_name\":\"Advisory\",\"buttonText\":\"\",\"buttonUrl\":\"\"}', '2026-11-17 00:49:32', '2026-11-18 10:44:22'),
('block-contact-faqs', 'core-contact', 'FaqSection', 'FaqSection', 1, 5, '{\"sectionName\":\"FAQs\",\"heading\":\"Frequently Asked Questions\",\"subtitle\":\"ANSWERS & COMMON INQUIRIES\",\"items\":[{\"question\":\"What advisory services are provided for Contact Us?\",\"answer\":\"FS Advisory provides end-to-end bespoke guidance, regulatory compliance, portfolio structuring, and dedicated acquisition advisory tailored specifically to your objectives.\",\"title\":\"What advisory services are provided for Contact Us?\",\"label\":\"What advisory services are provided for Contact Us?\",\"text\":\"FS Advisory provides end-to-end bespoke guidance, regulatory compliance, portfolio structuring, and dedicated acquisition advisory tailored specifically to your objectives.\",\"value\":\"FS Advisory provides end-to-end bespoke guidance, regulatory compliance, portfolio structuring, and dedicated acquisition advisory tailored specifically to your objectives.\"},{\"question\":\"How can I schedule a consultation with an FS Advisory partner?\",\"answer\":\"You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.\",\"title\":\"How can I schedule a consultation with an FS Advisory partner?\",\"label\":\"How can I schedule a consultation with an FS Advisory partner?\",\"text\":\"You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.\",\"value\":\"You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.\"}],\"title\":\"Frequently Asked Questions\",\"page_name\":\"Frequently Asked Questions\"}', '2026-11-17 00:49:32', '2026-11-18 09:57:23'),
('block-contact-fullcontent', 'core-contact', 'FullContentSection', 'FullContentSection', 1, 4, '{\"sectionName\":\"Full In-Depth Content\",\"heading\":\"Contact Us\",\"title\":\"Contact Us\",\"subtitle\":\"IN-DEPTH OVERVIEW & INSIGHTS\",\"body\":\"\",\"page_name\":\"Contact Us\",\"buttonText\":\"\",\"buttonUrl\":\"\"}', '2026-11-17 00:49:32', '2026-11-18 09:57:23'),
('block-cookie-policy-faqs', 'legal-cookie-policy', 'FaqSection', 'FaqSection', 1, 4, '{\"sectionName\":\"FAQs\",\"heading\":\"Frequently Asked Questions\",\"subtitle\":\"ANSWERS & COMMON INQUIRIES\",\"items\":[{\"question\":\"What advisory services are provided for Cookie Policy?\",\"answer\":\"FS Advisory provides end-to-end bespoke guidance, regulatory compliance, portfolio structuring, and dedicated acquisition advisory tailored specifically to your objectives.\"},{\"question\":\"How can I schedule a consultation with an FS Advisory partner?\",\"answer\":\"You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.\"}]}', '2026-11-17 00:49:32', '2026-11-17 00:49:32'),
('block-cookie-policy-fullcontent', 'legal-cookie-policy', 'FullContentSection', 'FullContentSection', 1, 3, '{\"sectionName\":\"Full In-Depth Content\",\"heading\":\"Cookie Policy\",\"title\":\"Cookie Policy\",\"subtitle\":\"IN-DEPTH OVERVIEW & INSIGHTS\",\"body\":\"\"}', '2026-11-17 00:49:32', '2026-11-17 00:49:32'),
('block-disclaimer-faqs', 'legal-disclaimer', 'FaqSection', 'FaqSection', 1, 4, '{\"sectionName\":\"FAQs\",\"heading\":\"Frequently Asked Questions\",\"subtitle\":\"ANSWERS & COMMON INQUIRIES\",\"items\":[{\"question\":\"What advisory services are provided for Disclaimer?\",\"answer\":\"FS Advisory provides end-to-end bespoke guidance, regulatory compliance, portfolio structuring, and dedicated acquisition advisory tailored specifically to your objectives.\"},{\"question\":\"How can I schedule a consultation with an FS Advisory partner?\",\"answer\":\"You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.\"}]}', '2026-11-17 00:49:32', '2026-11-17 00:49:32'),
('block-disclaimer-fullcontent', 'legal-disclaimer', 'FullContentSection', 'FullContentSection', 1, 3, '{\"sectionName\":\"Full In-Depth Content\",\"heading\":\"Disclaimer\",\"title\":\"Disclaimer\",\"subtitle\":\"IN-DEPTH OVERVIEW & INSIGHTS\",\"body\":\"\"}', '2026-11-17 00:49:32', '2026-11-17 00:49:32'),
('block-home-faqs', 'core-home', 'FaqSection', 'FaqSection', 1, 6, '{\"sectionName\":\"FAQs\",\"heading\":\"Frequently Asked Questions\",\"subtitle\":\"ANSWERS & COMMON INQUIRIES\",\"items\":[{\"question\":\"What does \\\"advisory first\\\" actually mean at FS Real Estate & Advisory?\",\"answer\":\"It means every recommendation starts with understanding your goals, not with a property we\'re trying to move. Advice comes before any specific listing enters the conversation.\",\"title\":\"What does \\\"advisory first\\\" actually mean at FS Real Estate & Advisory?\",\"label\":\"What does \\\"advisory first\\\" actually mean at FS Real Estate & Advisory?\",\"text\":\"It means every recommendation starts with understanding your goals, not with a property we\'re trying to move. Advice comes before any specific listing enters the conversation.\",\"value\":\"It means every recommendation starts with understanding your goals, not with a property we\'re trying to move. Advice comes before any specific listing enters the conversation.\"},{\"question\":\"How is FS Real Estate & Advisory different from a typical real estate agent Dubai based agency?\",\"answer\":\"Most agents are incentivised to close whatever\'s in front of them. Our advisory model is built around independent, client-first guidance, including telling clients when a popular property isn\'t the right fit.\",\"title\":\"How is FS Real Estate & Advisory different from a typical real estate agent Dubai based agency?\",\"label\":\"How is FS Real Estate & Advisory different from a typical real estate agent Dubai based agency?\",\"text\":\"Most agents are incentivised to close whatever\'s in front of them. Our advisory model is built around independent, client-first guidance, including telling clients when a popular property isn\'t the right fit.\",\"value\":\"Most agents are incentivised to close whatever\'s in front of them. Our advisory model is built around independent, client-first guidance, including telling clients when a popular property isn\'t the right fit.\"},{\"question\":\"What kind of clients does FS Real Estate & Advisory typically work with?\",\"answer\":\"3. What kind of clients does FS Real Estate & Advisory typically work with?\\r\\n We work with both families searching for a long-term home and investors building or expanding a property portfolio across the UAE and beyond.\",\"title\":\"What kind of clients does FS Real Estate & Advisory typically work with?\",\"label\":\"What kind of clients does FS Real Estate & Advisory typically work with?\",\"text\":\"3. What kind of clients does FS Real Estate & Advisory typically work with?\\r\\n We work with both families searching for a long-term home and investors building or expanding a property portfolio across the UAE and beyond.\",\"value\":\"3. What kind of clients does FS Real Estate & Advisory typically work with?\\r\\n We work with both families searching for a long-term home and investors building or expanding a property portfolio across the UAE and beyond.\"},{\"question\":\"What are the Featured Opportunities based on?\",\"answer\":\"Every featured opportunity, including The Valley, Grand Polo Club & Resort, and Dubai Hills Estate, has passed through our internal advisory standards before being presented to clients.\",\"title\":\"What are the Featured Opportunities based on?\",\"label\":\"What are the Featured Opportunities based on?\",\"text\":\"Every featured opportunity, including The Valley, Grand Polo Club & Resort, and Dubai Hills Estate, has passed through our internal advisory standards before being presented to clients.\",\"value\":\"Every featured opportunity, including The Valley, Grand Polo Club & Resort, and Dubai Hills Estate, has passed through our internal advisory standards before being presented to clients.\"},{\"question\":\"Why should I read the Market Insights before making a Dubai property investment?\",\"answer\":\"Our guides on market outlook, payment plans, and community trends are designed to make you a more informed buyer before you ever sit down with an advisor, so the eventual conversation is more productive.\",\"title\":\"Why should I read the Market Insights before making a Dubai property investment?\",\"label\":\"Why should I read the Market Insights before making a Dubai property investment?\",\"text\":\"Our guides on market outlook, payment plans, and community trends are designed to make you a more informed buyer before you ever sit down with an advisor, so the eventual conversation is more productive.\",\"value\":\"Our guides on market outlook, payment plans, and community trends are designed to make you a more informed buyer before you ever sit down with an advisor, so the eventual conversation is more productive.\"},{\"question\":\"Is Dubai real estate investment still a strong option for foreign buyers?\",\"answer\":\"Yes. With over AED 1.2 billion in transaction value guided through our advisory alone, and full freehold ownership available to international buyers, Dubai remains one of the more accessible major property markets globally.\",\"title\":\"Is Dubai real estate investment still a strong option for foreign buyers?\",\"label\":\"Is Dubai real estate investment still a strong option for foreign buyers?\",\"text\":\"Yes. With over AED 1.2 billion in transaction value guided through our advisory alone, and full freehold ownership available to international buyers, Dubai remains one of the more accessible major property markets globally.\",\"value\":\"Yes. With over AED 1.2 billion in transaction value guided through our advisory alone, and full freehold ownership available to international buyers, Dubai remains one of the more accessible major property markets globally.\"},{\"question\":\"Do I need a real estate consultant Dubai based if I\'m already familiar with the market?\",\"answer\":\"Even experienced investors benefit from independent advice, particularly around exit strategy, portfolio balance, and identifying blind spots a purely transactional relationship wouldn\'t surface.\",\"title\":\"Do I need a real estate consultant Dubai based if I\'m already familiar with the market?\",\"label\":\"Do I need a real estate consultant Dubai based if I\'m already familiar with the market?\",\"text\":\"Even experienced investors benefit from independent advice, particularly around exit strategy, portfolio balance, and identifying blind spots a purely transactional relationship wouldn\'t surface.\",\"value\":\"Even experienced investors benefit from independent advice, particularly around exit strategy, portfolio balance, and identifying blind spots a purely transactional relationship wouldn\'t surface.\"},{\"question\":\"How does a property consultant Dubai based help with property decisions?\",\"answer\":\"A consultant weighs your lifestyle goals and investment horizon against the real trade-offs between property types, which is exactly the kind of comparison covered in our Villa vs Apartment investment guide.\",\"title\":\"How does a property consultant Dubai based help with property decisions?\",\"label\":\"How does a property consultant Dubai based help with property decisions?\",\"text\":\"A consultant weighs your lifestyle goals and investment horizon against the real trade-offs between property types, which is exactly the kind of comparison covered in our Villa vs Apartment investment guide.\",\"value\":\"A consultant weighs your lifestyle goals and investment horizon against the real trade-offs between property types, which is exactly the kind of comparison covered in our Villa vs Apartment investment guide.\"},{\"question\":\"What should I expect from a consultation with a real estate broker in Dubai through FS Real Estate & Advisory?\",\"answer\":\"Expect a conversation focused on your goals first, whether it is budget, timeline, and priorities, before any specific property or community is discussed.\",\"title\":\"What should I expect from a consultation with a real estate broker in Dubai through FS Real Estate & Advisory?\",\"label\":\"What should I expect from a consultation with a real estate broker in Dubai through FS Real Estate & Advisory?\",\"text\":\"Expect a conversation focused on your goals first, whether it is budget, timeline, and priorities, before any specific property or community is discussed.\",\"value\":\"Expect a conversation focused on your goals first, whether it is budget, timeline, and priorities, before any specific property or community is discussed.\"},{\"question\":\"How do I get started if I\'m not sure what I\'m looking for yet?\",\"answer\":\"Book a consultation directly, or start by exploring our current opportunities and market insights to get a clearer sense of what fits your goals before your first conversation with our team.\",\"title\":\"How do I get started if I\'m not sure what I\'m looking for yet?\",\"label\":\"How do I get started if I\'m not sure what I\'m looking for yet?\",\"text\":\"Book a consultation directly, or start by exploring our current opportunities and market insights to get a clearer sense of what fits your goals before your first conversation with our team.\",\"value\":\"Book a consultation directly, or start by exploring our current opportunities and market insights to get a clearer sense of what fits your goals before your first conversation with our team.\"}],\"title\":\"Frequently Asked Questions\",\"page_name\":\"Frequently Asked Questions\"}', '2026-11-17 00:49:32', '2026-11-18 06:44:18'),
('block-insights-faqs', 'core-insights', 'FaqSection', 'FaqSection', 1, 4, '{\"sectionName\":\"FAQs\",\"heading\":\"Frequently Asked Questions\",\"subtitle\":\"ANSWERS & COMMON INQUIRIES\",\"items\":[{\"question\":\"What advisory services are provided for Insights?\",\"answer\":\"FS Advisory provides end-to-end bespoke guidance, regulatory compliance, portfolio structuring, and dedicated acquisition advisory tailored specifically to your objectives.\"},{\"question\":\"How can I schedule a consultation with an FS Advisory partner?\",\"answer\":\"You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.\"}]}', '2026-11-17 00:49:32', '2026-11-17 00:49:32'),
('block-insights-fullcontent', 'core-insights', 'FullContentSection', 'FullContentSection', 1, 3, '{\"sectionName\":\"Full In-Depth Content\",\"heading\":\"Insights\",\"title\":\"Insights\",\"subtitle\":\"IN-DEPTH OVERVIEW & INSIGHTS\",\"body\":\"\"}', '2026-11-17 00:49:32', '2026-11-17 00:49:32');
INSERT INTO `page_blocks` (`id`, `page_id`, `type`, `section_key`, `is_visible`, `order`, `content`, `created_at`, `updated_at`) VALUES
('block-opportunities-faqs', 'core-opportunities', 'FaqSection', 'FaqSection', 0, 6, '{\"sectionName\":\"FAQs\",\"heading\":\"Frequently Asked Questions\",\"subtitle\":\"ANSWERS & COMMON INQUIRIES\",\"items\":[{\"question\":\"How to invest in a property in Dubai?\",\"answer\":\"Clarify your goal, choose the right area and property type, verify the seller or developer, and complete the purchase through a signed contract and Dubai Land Department registration.\",\"title\":\"How to invest in a property in Dubai?\",\"label\":\"How to invest in a property in Dubai?\",\"text\":\"Clarify your goal, choose the right area and property type, verify the seller or developer, and complete the purchase through a signed contract and Dubai Land Department registration.\",\"value\":\"Clarify your goal, choose the right area and property type, verify the seller or developer, and complete the purchase through a signed contract and Dubai Land Department registration.\"},{\"question\":\"Why invest in Dubai property?\",\"answer\":\"Full freehold ownership for foreigners, no annual property tax, strong rental yields, and a Golden Visa pathway make it one of the more attractive global property markets.\",\"title\":\"Why invest in Dubai property?\",\"label\":\"Why invest in Dubai property?\",\"text\":\"Full freehold ownership for foreigners, no annual property tax, strong rental yields, and a Golden Visa pathway make it one of the more attractive global property markets.\",\"value\":\"Full freehold ownership for foreigners, no annual property tax, strong rental yields, and a Golden Visa pathway make it one of the more attractive global property markets.\"},{\"question\":\"Where to invest in Dubai properties?\",\"answer\":\"It depends on your goal.JVC and Dubai South for yield, Downtown Dubai and Dubai Marina for prestige and liquidity, and Arabian Ranches or Dubai Hills Estate for family villa living.\",\"title\":\"Where to invest in Dubai properties?\",\"label\":\"Where to invest in Dubai properties?\",\"text\":\"It depends on your goal.JVC and Dubai South for yield, Downtown Dubai and Dubai Marina for prestige and liquidity, and Arabian Ranches or Dubai Hills Estate for family villa living.\",\"value\":\"It depends on your goal.JVC and Dubai South for yield, Downtown Dubai and Dubai Marina for prestige and liquidity, and Arabian Ranches or Dubai Hills Estate for family villa living.\"},{\"question\":\"What makes these Dubai investment properties different from a standard listings site?\",\"answer\":\"Every property here has already been evaluated through our proprietary framework for lifestyle fit and long-term value, so you\'re browsing a curated shortlist rather than an unfiltered feed of listings.\",\"title\":\"What makes these Dubai investment properties different from a standard listings site?\",\"label\":\"What makes these Dubai investment properties different from a standard listings site?\",\"text\":\"Every property here has already been evaluated through our proprietary framework for lifestyle fit and long-term value, so you\'re browsing a curated shortlist rather than an unfiltered feed of listings.\",\"value\":\"Every property here has already been evaluated through our proprietary framework for lifestyle fit and long-term value, so you\'re browsing a curated shortlist rather than an unfiltered feed of listings.\"},{\"question\":\"How are opportunities organised on this page?\",\"answer\":\"We group investment properties Dubai buyers are exploring into three categories: Family Living, Investment, and Luxury, each built around a different buyer intent rather than just price or location.\",\"title\":\"How are opportunities organised on this page?\",\"label\":\"How are opportunities organised on this page?\",\"text\":\"We group investment properties Dubai buyers are exploring into three categories: Family Living, Investment, and Luxury, each built around a different buyer intent rather than just price or location.\",\"value\":\"We group investment properties Dubai buyers are exploring into three categories: Family Living, Investment, and Luxury, each built around a different buyer intent rather than just price or location.\"},{\"question\":\"What should I look for in the best communities in Dubai for families?\",\"answer\":\"Beyond school proximity, look for genuine green space, community design that supports daily life, and long-term livability, the same factors our Family Living category is built around.\",\"title\":\"What should I look for in the best communities in Dubai for families?\",\"label\":\"What should I look for in the best communities in Dubai for families?\",\"text\":\"Beyond school proximity, look for genuine green space, community design that supports daily life, and long-term livability, the same factors our Family Living category is built around.\",\"value\":\"Beyond school proximity, look for genuine green space, community design that supports daily life, and long-term livability, the same factors our Family Living category is built around.\"},{\"question\":\"Where can I see the full range of investment properties Dubai has to offer through FS Real Estate & Advisory?\",\"answer\":\"Our dedicated platform at properties.fsadvisory.ae hosts the complete, continuously updated range of opportunities we currently recommend.\",\"title\":\"Where can I see the full range of investment properties Dubai has to offer through FS Real Estate & Advisory?\",\"label\":\"Where can I see the full range of investment properties Dubai has to offer through FS Real Estate & Advisory?\",\"text\":\"Our dedicated platform at properties.fsadvisory.ae hosts the complete, continuously updated range of opportunities we currently recommend.\",\"value\":\"Our dedicated platform at properties.fsadvisory.ae hosts the complete, continuously updated range of opportunities we currently recommend.\"},{\"question\":\"How is a property evaluated before it appears as a Dubai investment property here?\",\"answer\":\"Each opportunity undergoes expert analysis covering location fundamentals, developer reliability, community trajectory, and realistic yield expectations before it\'s ever presented to a client.\",\"title\":\"How is a property evaluated before it appears as a Dubai investment property here?\",\"label\":\"How is a property evaluated before it appears as a Dubai investment property here?\",\"text\":\"Each opportunity undergoes expert analysis covering location fundamentals, developer reliability, community trajectory, and realistic yield expectations before it\'s ever presented to a client.\",\"value\":\"Each opportunity undergoes expert analysis covering location fundamentals, developer reliability, community trajectory, and realistic yield expectations before it\'s ever presented to a client.\"},{\"question\":\"Is property investment Dubai wide still a strong option for international buyers?\",\"answer\":\"Yes. International buyers can purchase freehold property in designated zones across Dubai, and curated, well-researched opportunities continue to show strong rental and capital growth potential.\",\"title\":\"Is property investment Dubai wide still a strong option for international buyers?\",\"label\":\"Is property investment Dubai wide still a strong option for international buyers?\",\"text\":\"Yes. International buyers can purchase freehold property in designated zones across Dubai, and curated, well-researched opportunities continue to show strong rental and capital growth potential.\",\"value\":\"Yes. International buyers can purchase freehold property in designated zones across Dubai, and curated, well-researched opportunities continue to show strong rental and capital growth potential.\"},{\"question\":\"Why does transparency matter when evaluating Dubai property investment options?\",\"answer\":\"Clear information on pricing, payment structures, and developer details lets buyers make informed decisions rather than relying on vague marketing language that can obscure real risk.\",\"title\":\"Why does transparency matter when evaluating Dubai property investment options?\",\"label\":\"Why does transparency matter when evaluating Dubai property investment options?\",\"text\":\"Clear information on pricing, payment structures, and developer details lets buyers make informed decisions rather than relying on vague marketing language that can obscure real risk.\",\"value\":\"Clear information on pricing, payment structures, and developer details lets buyers make informed decisions rather than relying on vague marketing language that can obscure real risk.\"}],\"title\":\"Frequently Asked Questions\",\"page_name\":\"Frequently Asked Questions\"}', '2026-11-17 00:49:32', '2026-11-18 10:59:32'),
('block-opportunities-fullcontent', 'core-opportunities', 'FullContentSection', 'FullContentSection', 1, 5, '{\"sectionName\":\"Full In-Depth Content\",\"heading\":\"Opportunities\",\"title\":\"Opportunities\",\"subtitle\":\"IN-DEPTH OVERVIEW & INSIGHTS\",\"body\":\"<p>Not every property deserves to be called an opportunity,some are simply inventory. That\'s why every listing here has passed our proprietary framework, evaluated for lifestyle fit and long-term value before it ever reaches this page. When you\'re comparing Dubai investment properties with us, you\'re weighing options that have already cleared a genuine filter, not marketing copy against marketing copy.<\\/p><p>We organise investment properties Dubai buyers explore into three categories built around real intent.&nbsp;<\\/p><ul><li>Family Living covers communities designed for long-term happiness, filtering for the best communities in Dubai to raise children or settle long-term.<\\/li><li>Investment targets capital growth and rental returns, assessed against yield potential and developer track record, which is the criteria separating genuine Dubai property investment from a speculative bet.&nbsp;<\\/li><li>Luxury serves buyers optimising for architectural distinction and brand prestige over yield alone.<\\/li><\\/ul><p>The full, continuously updated inventory lives on our dedicated platform. Every opportunity carries expert analysis on location fundamentals, developer reliability, community trajectory, and realistic yield expectations, presented with the same transparent pricing and payment details we\'d want if we were buying ourselves.<\\/p><p>This is why property investment Dubai wide works better as an advised process than a self-directed scroll through undifferentiated listings. The market has plenty of properties; what it lacks is honest filtering.&nbsp;<\\/p><p>Whether you want a family home, a performing portfolio addition, or something simply exceptional to live in, our framework matches opportunity to intent.<\\/p><p><b>Explore the categories above, visit our platform, or start with a conversation about your goals.<\\/b><\\/p>\",\"page_name\":\"Opportunities\",\"buttonText\":\"\",\"buttonUrl\":\"\"}', '2026-11-17 00:49:32', '2026-11-18 10:59:32'),
('block-privacy-policy-faqs', 'legal-privacy-policy', 'FaqSection', 'FaqSection', 1, 4, '{\"sectionName\":\"FAQs\",\"heading\":\"Frequently Asked Questions\",\"subtitle\":\"ANSWERS & COMMON INQUIRIES\",\"items\":[{\"question\":\"What personal information does FS Advisory collect?\",\"answer\":\"FS Advisory may collect your name, email address, phone number, country of residence, property preferences, investment budget, communication records, and website usage data.\",\"title\":\"What personal information does FS Advisory collect?\",\"label\":\"What personal information does FS Advisory collect?\",\"text\":\"FS Advisory may collect your name, email address, phone number, country of residence, property preferences, investment budget, communication records, and website usage data.\",\"value\":\"FS Advisory may collect your name, email address, phone number, country of residence, property preferences, investment budget, communication records, and website usage data.\"},{\"question\":\"How does FS Advisory use my personal information?\",\"answer\":\"Your information is used to respond to inquiries, provide real estate advisory services, recommend properties, share market updates, improve website performance, and meet legal and regulatory requirements.\",\"title\":\"How does FS Advisory use my personal information?\",\"label\":\"How does FS Advisory use my personal information?\",\"text\":\"Your information is used to respond to inquiries, provide real estate advisory services, recommend properties, share market updates, improve website performance, and meet legal and regulatory requirements.\",\"value\":\"Your information is used to respond to inquiries, provide real estate advisory services, recommend properties, share market updates, improve website performance, and meet legal and regulatory requirements.\"},{\"question\":\"Does FS Advisory share my personal information with third parties?\",\"answer\":\"Your information may be shared with developers, mortgage consultants, legal advisors, service providers, advertising platforms, or relevant authorities when necessary to provide services or comply with legal obligations.\",\"title\":\"Does FS Advisory share my personal information with third parties?\",\"label\":\"Does FS Advisory share my personal information with third parties?\",\"text\":\"Your information may be shared with developers, mortgage consultants, legal advisors, service providers, advertising platforms, or relevant authorities when necessary to provide services or comply with legal obligations.\",\"value\":\"Your information may be shared with developers, mortgage consultants, legal advisors, service providers, advertising platforms, or relevant authorities when necessary to provide services or comply with legal obligations.\"},{\"question\":\"Does FS Advisory sell my personal data?\",\"answer\":\"No. FS Advisory does not sell your personal data. Information is shared only where necessary for business operations, requested services, advertising and analytics, or legal compliance.\",\"title\":\"Does FS Advisory sell my personal data?\",\"label\":\"Does FS Advisory sell my personal data?\",\"text\":\"No. FS Advisory does not sell your personal data. Information is shared only where necessary for business operations, requested services, advertising and analytics, or legal compliance.\",\"value\":\"No. FS Advisory does not sell your personal data. Information is shared only where necessary for business operations, requested services, advertising and analytics, or legal compliance.\"},{\"question\":\"Can I opt out of marketing emails and WhatsApp messages?\",\"answer\":\"Yes. You can unsubscribe from marketing emails using the unsubscribe link or request to stop receiving WhatsApp updates at any time.\",\"title\":\"Can I opt out of marketing emails and WhatsApp messages?\",\"label\":\"Can I opt out of marketing emails and WhatsApp messages?\",\"text\":\"Yes. You can unsubscribe from marketing emails using the unsubscribe link or request to stop receiving WhatsApp updates at any time.\",\"value\":\"Yes. You can unsubscribe from marketing emails using the unsubscribe link or request to stop receiving WhatsApp updates at any time.\"},{\"question\":\"How long does FS Advisory retain my personal information?\",\"answer\":\"Your information is retained for as long as necessary to provide services, maintain business records, manage property transactions, and comply with applicable legal requirements. Inactive inquiry records may be archived or deleted periodically.\",\"title\":\"How long does FS Advisory retain my personal information?\",\"label\":\"How long does FS Advisory retain my personal information?\",\"text\":\"Your information is retained for as long as necessary to provide services, maintain business records, manage property transactions, and comply with applicable legal requirements. Inactive inquiry records may be archived or deleted periodically.\",\"value\":\"Your information is retained for as long as necessary to provide services, maintain business records, manage property transactions, and comply with applicable legal requirements. Inactive inquiry records may be archived or deleted periodically.\"},{\"question\":\"How does FS Advisory protect my personal information?\",\"answer\":\"FS Advisory uses reasonable technical and organizational security measures to protect personal information against unauthorized access, misuse, or disclosure. However, no online transmission or storage method is completely secure.\",\"title\":\"How does FS Advisory protect my personal information?\",\"label\":\"How does FS Advisory protect my personal information?\",\"text\":\"FS Advisory uses reasonable technical and organizational security measures to protect personal information against unauthorized access, misuse, or disclosure. However, no online transmission or storage method is completely secure.\",\"value\":\"FS Advisory uses reasonable technical and organizational security measures to protect personal information against unauthorized access, misuse, or disclosure. However, no online transmission or storage method is completely secure.\"},{\"question\":\"Can I request access to, correction, or deletion of my data?\",\"answer\":\"Yes. Depending on applicable privacy laws, you may request access to your personal information, correction of inaccuracies, deletion, restriction of processing, or object to certain data uses.\",\"title\":\"Can I request access to, correction, or deletion of my data?\",\"label\":\"Can I request access to, correction, or deletion of my data?\",\"text\":\"Yes. Depending on applicable privacy laws, you may request access to your personal information, correction of inaccuracies, deletion, restriction of processing, or object to certain data uses.\",\"value\":\"Yes. Depending on applicable privacy laws, you may request access to your personal information, correction of inaccuracies, deletion, restriction of processing, or object to certain data uses.\"},{\"question\":\"Does FS Advisory transfer personal information outside the UAE?\",\"answer\":\"Yes, where necessary. Your information may be processed in the UAE or other countries where service providers operate. Appropriate safeguards may be applied where required by applicable privacy laws.\",\"title\":\"Does FS Advisory transfer personal information outside the UAE?\",\"label\":\"Does FS Advisory transfer personal information outside the UAE?\",\"text\":\"Yes, where necessary. Your information may be processed in the UAE or other countries where service providers operate. Appropriate safeguards may be applied where required by applicable privacy laws.\",\"value\":\"Yes, where necessary. Your information may be processed in the UAE or other countries where service providers operate. Appropriate safeguards may be applied where required by applicable privacy laws.\"},{\"question\":\"How can I contact FS Advisory regarding privacy concerns?\",\"answer\":\"You can contact FS Advisory regarding privacy questions, data access, correction, or deletion requests using the following details\",\"title\":\"How can I contact FS Advisory regarding privacy concerns?\",\"label\":\"How can I contact FS Advisory regarding privacy concerns?\",\"text\":\"You can contact FS Advisory regarding privacy questions, data access, correction, or deletion requests using the following details\",\"value\":\"You can contact FS Advisory regarding privacy questions, data access, correction, or deletion requests using the following details\"}],\"title\":\"Frequently Asked Questions\",\"page_name\":\"Frequently Asked Questions\"}', '2026-11-17 00:49:32', '2026-11-18 07:20:54'),
('block-privacy-policy-fullcontent', 'legal-privacy-policy', 'FullContentSection', 'FullContentSection', 1, 3, '{\"sectionName\":\"Full In-Depth Content\",\"heading\":\"Privacy Policy\",\"title\":\"Privacy Policy\",\"subtitle\":\"IN-DEPTH OVERVIEW & INSIGHTS\",\"body\":\"<h2>1. Who We Are<\\/h2>\\r\\n<p>FS Real Estate Advisory is the trading name of FS Advisory for Real Estate L.L.C. (\\\"we\\\", \\\"us\\\", \\\"our\\\"), a company registered in Dubai, United Arab Emirates (DED License No: 1589638). This Privacy Policy explains how we handle personal data collected through our website (fsadvisory.ae), direct inquiries via email, phone, or messaging platforms, and through our interactions with clients, prospective investors, and visitors to our platform.<\\/p>\\r\\n<p>Contact for privacy questions: <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a> | <a href=\\\"tel:+971524474422\\\">+971 52 447 4422<\\/a><\\/p>\\r\\n\\r\\n<h2>2. Personal Data We Collect<\\/h2>\\r\\n<p>We collect personal data that you provide directly, and data about how you interact with our website, including:<\\/p>\\r\\n<ul>\\r\\n  <li><strong>Contact details<\\/strong> \\u2014 such as full name, email address, phone number, country of residence.<\\/li>\\r\\n  <li><strong>Property preferences<\\/strong> \\u2014 details on your investment requirements (e.g. buying criteria, property types, budgets, timelines, preferred developers or communities).<\\/li>\\r\\n  <li><strong>Communications<\\/strong> \\u2014 records of calls, WhatsApp messages, emails, and notes from advisory consultations.<\\/li>\\r\\n  <li><strong>Technical &amp; usage data<\\/strong> \\u2014 IP address, browser type, device type, pages viewed, time spent on site, referral source, geolocation data at city\\/country level, and cookie identifiers.<\\/li>\\r\\n  <li><strong>Advertising data<\\/strong> \\u2014 information collected via advertising platforms (e.g. Google Ads, Meta\\/Facebook, LinkedIn) when you interact with our ads on outside websites, search engines, and social platforms.<\\/li>\\r\\n  <li><strong>Data from third parties<\\/strong> \\u2014 where developers, mortgage providers, or partners share information relevant to an instruction you have asked us to assist with.<\\/li>\\r\\n<\\/ul>\\r\\n\\r\\n<h2>3. How We Use Your Data<\\/h2>\\r\\n<ul>\\r\\n  <li>To respond to your inquiries and deliver the real estate advisory services you request.<\\/li>\\r\\n  <li>To send property recommendations, market updates, and relevant opportunities in Dubai\'s real estate market (including off-plan releases and developer presentations you opt into).<\\/li>\\r\\n  <li>To connect you with accredited developers (Emaar, Nakheel, Sobha, etc.) or partner platforms if you are pursuing a specific property purchase.<\\/li>\\r\\n  <li>To improve our website performance, content, and user experience.<\\/li>\\r\\n  <li>To comply with legal, regulatory, and licensing obligations (including RERA\\/Dubai Land Department requirements where applicable).<\\/li>\\r\\n  <li>To detect and prevent fraud or misuse of our services.<\\/li>\\r\\n<\\/ul>\\r\\n\\r\\n<h2>4. Legal Basis for Processing (EU\\/EEA &amp; UK Visitors)<\\/h2>\\r\\n<p>Where GDPR applies, we rely on your consent (e.g. for marketing communications and non-essential cookies), our legitimate interests (e.g. responding to inquiries, improving our platform, fraud prevention), or performance of a contract (e.g. once you formally engage us for a mandate). You may withdraw consent at any time without affecting the lawfulness of processing before withdrawal.<\\/p>\\r\\n\\r\\n<h2>5. Who We Share Data With<\\/h2>\\r\\n<ul>\\r\\n  <li><strong>Developers (e.g. Emaar and other Dubai developers)<\\/strong> \\u2014 where necessary to progress a property enquiry, booking, or transaction on your behalf.<\\/li>\\r\\n  <li><strong>Service providers<\\/strong> \\u2014 mortgage consultants, legal advisors, conveyance agents, and property management companies we refer you to, with your prior knowledge and permission.<\\/li>\\r\\n  <li><strong>Advertising &amp; analytics platforms<\\/strong> \\u2014 Google, Meta, and similar platforms, which process data under their own privacy policies to help us deliver relevant advertising and measure performance.<\\/li>\\r\\n  <li><strong>Internal providers<\\/strong> \\u2014 hosting, CRM, and cloud communication tools we use to operate our business.<\\/li>\\r\\n  <li><strong>Authorities<\\/strong> \\u2014 where required by law, regulation, court order, or legal request (e.g. RERA, Dubai Land Department, courts).<\\/li>\\r\\n<\\/ul>\\r\\n<p>We do not sell your personal data. Where US State laws define a \\\"sale\\\" or \\\"share\\\" for cross-context behavioral advertising, refer to section 8 on your rights.<\\/p>\\r\\n\\r\\n<h2>6. Email &amp; WhatsApp Marketing<\\/h2>\\r\\n<p>We send market updates and recommendations only to people who have expressly requested or opted in to receive marketing communications from us. We do not distribute spam or mass unverified lists.<\\/p>\\r\\n<p>We never purchase, rent, lease or exchange email lists, and we do not scrape or harvest addresses from property portals, public registries or social media.<\\/p>\\r\\n<p>Every marketing email contains an unsubscribe link, honored within 48 hours. You can also ask us to stop WhatsApp updates at any time with a simple reply.<\\/p>\\r\\n\\r\\n<h2>7. International Data Transfers<\\/h2>\\r\\n<p>We are based in the UAE. If you are located in the EU\\/EEA, UK, or elsewhere, your data may be transferred to and processed in the UAE and other countries where our service providers operate. Where required, we rely on appropriate safeguards such as Standard Contractual Clauses or equivalent mechanisms for transfers.<\\/p>\\r\\n\\r\\n<h2>8. Your Rights<\\/h2>\\r\\n<p>If you are in the EU\\/EEA or UK (GDPR): you have the right to access, correct, delete, restrict, or object to processing of your data, request data portability, withdraw consent, and lodge a complaint with your local data protection authority.<\\/p>\\r\\n<p>If you are resident in the UAE: the UAE PDPL and equivalent laws grant you similar rights to access, correct, erase, and object to processing of your personal data, and to request restriction of processing.<\\/p>\\r\\n<p>If you are in California or another US state with a comprehensive privacy law (CCPA\\/CPRA and similar): you have a right to know what personal data we collect, access it, delete it, correct inaccuracies, opt out of the \\\"sale\\\" or \\\"sharing\\\" of personal data for cross-context behavioral advertising, and not be discriminated against for exercising these rights.<\\/p>\\r\\n<p>To exercise any of these rights, contact us at <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a>. We may need to verify your identity before handling a request.<\\/p>\\r\\n\\r\\n<h2>9. Data Retention<\\/h2>\\r\\n<p>We retain personal data for as long as needed to provide our services, maintain business records, execute instructions (including UAE real estate documentation), and to comply with applicable records retention rules. Inactive inquiry data is archived and periodically deleted unless ongoing communications or transaction requirements require retention.<\\/p>\\r\\n\\r\\n<h2>10. Security<\\/h2>\\r\\n<p>We use reasonable technical and organizational measures to protect your personal data, but no method of transmission or electronic storage is 100% secure. Use caution when sharing sensitive information online.<\\/p>\\r\\n\\r\\n<h2>11. Children\'s Privacy<\\/h2>\\r\\n<p>Our services are directed at adults seeking property advisory services. We do not knowingly collect personal data from children.<\\/p>\\r\\n\\r\\n<h2>12. Changes to this Policy<\\/h2>\\r\\n<p>We may update this Privacy Policy from time to time. The \\\"Last updated\\\" date at the top reflects the most recent revision. All updates will be published on this page.<\\/p>\\r\\n\\r\\n<h2>13. Contact Us<\\/h2>\\r\\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br>Website: <a href=\\\"https:\\/\\/fsadvisory.ae\\\">fsadvisory.ae<\\/a><br>Email: <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a><br>Phone \\/ WhatsApp: <a href=\\\"tel:+971524474422\\\">+971 52 447 4422<\\/a><\\/p>\",\"page_name\":\"Privacy Policy\",\"buttonText\":\"\",\"buttonUrl\":\"\"}', '2026-11-17 00:49:32', '2026-11-18 07:20:54'),
('block-services-faqs', 'core-services', 'FaqSection', 'FaqSection', 1, 4, '{\"sectionName\":\"FAQs\",\"heading\":\"Frequently Asked Questions\",\"subtitle\":\"ANSWERS & COMMON INQUIRIES\",\"items\":[{\"question\":\"What are Real estate services Dubai and what do they include?\",\"answer\":\"Real estate services Dubai typically span six connected disciplines, including  property advisory, property management, Golden Visa assistance, investor visa assistance, power of attorney, and estate and succession planning, which are all coordinated through a single point of contact.\",\"title\":\"What are Real estate services Dubai and what do they include?\",\"label\":\"What are Real estate services Dubai and what do they include?\",\"text\":\"Real estate services Dubai typically span six connected disciplines, including  property advisory, property management, Golden Visa assistance, investor visa assistance, power of attorney, and estate and succession planning, which are all coordinated through a single point of contact.\",\"value\":\"Real estate services Dubai typically span six connected disciplines, including  property advisory, property management, Golden Visa assistance, investor visa assistance, power of attorney, and estate and succession planning, which are all coordinated through a single point of contact.\"},{\"question\":\"What is a real estate services company?\",\"answer\":\"A real estate services company goes beyond simply buying and selling property. It provides advisory, management, legal, and immigration support connected to property ownership, helping clients navigate the full lifecycle of an investment rather than just the transaction itself.\",\"title\":\"What is a real estate services company?\",\"label\":\"What is a real estate services company?\",\"text\":\"A real estate services company goes beyond simply buying and selling property. It provides advisory, management, legal, and immigration support connected to property ownership, helping clients navigate the full lifecycle of an investment rather than just the transaction itself.\",\"value\":\"A real estate services company goes beyond simply buying and selling property. It provides advisory, management, legal, and immigration support connected to property ownership, helping clients navigate the full lifecycle of an investment rather than just the transaction itself.\"},{\"question\":\"Why search for a professional real estate company instead of handling things independently?\",\"answer\":\"A professional real estate company coordinates disciplines that are otherwise handled by disconnected providers like advisory, legal, visa, and management, reducing the risk of details falling through the cracks and ensuring decisions in one area account for consequences in another.\",\"title\":\"Why search for a professional real estate company instead of handling things independently?\",\"label\":\"Why search for a professional real estate company instead of handling things independently?\",\"text\":\"A professional real estate company coordinates disciplines that are otherwise handled by disconnected providers like advisory, legal, visa, and management, reducing the risk of details falling through the cracks and ensuring decisions in one area account for consequences in another.\",\"value\":\"A professional real estate company coordinates disciplines that are otherwise handled by disconnected providers like advisory, legal, visa, and management, reducing the risk of details falling through the cracks and ensuring decisions in one area account for consequences in another.\"},{\"question\":\"What does property management Dubai actually cover?\",\"answer\":\"Property management Dubai covers tenants, maintenance, compliance, and the day-to-day details of running a residential or investment property, allowing owners who don\'t live in the UAE year-round to hold a genuinely passive investment.\",\"title\":\"What does property management Dubai actually cover?\",\"label\":\"What does property management Dubai actually cover?\",\"text\":\"Property management Dubai covers tenants, maintenance, compliance, and the day-to-day details of running a residential or investment property, allowing owners who don\'t live in the UAE year-round to hold a genuinely passive investment.\",\"value\":\"Property management Dubai covers tenants, maintenance, compliance, and the day-to-day details of running a residential or investment property, allowing owners who don\'t live in the UAE year-round to hold a genuinely passive investment.\"},{\"question\":\"How does a Dubai golden visa work through property investment?\",\"answer\":\"A Dubai golden visa can be secured through qualifying property investment, provided the purchase meets minimum value thresholds; Real estate services Dubai providers typically guide clients through eligibility, documentation, and the full application process\",\"title\":\"How does a Dubai golden visa work through property investment?\",\"label\":\"How does a Dubai golden visa work through property investment?\",\"text\":\"A Dubai golden visa can be secured through qualifying property investment, provided the purchase meets minimum value thresholds; Real estate services Dubai providers typically guide clients through eligibility, documentation, and the full application process\",\"value\":\"A Dubai golden visa can be secured through qualifying property investment, provided the purchase meets minimum value thresholds; Real estate services Dubai providers typically guide clients through eligibility, documentation, and the full application process\"},{\"question\":\"What is the difference between Golden visa UAE and Dubai investor visa pathways?\",\"answer\":\"Golden visa UAE is tied specifically to qualifying investment thresholds, including property, and offers long-term renewable residency, while a Dubai investor visa can be linked to broader business or investment routes beyond property alone.\",\"title\":\"What is the difference between Golden visa UAE and Dubai investor visa pathways?\",\"label\":\"What is the difference between Golden visa UAE and Dubai investor visa pathways?\",\"text\":\"Golden visa UAE is tied specifically to qualifying investment thresholds, including property, and offers long-term renewable residency, while a Dubai investor visa can be linked to broader business or investment routes beyond property alone.\",\"value\":\"Golden visa UAE is tied specifically to qualifying investment thresholds, including property, and offers long-term renewable residency, while a Dubai investor visa can be linked to broader business or investment routes beyond property alone.\"},{\"question\":\"Do I need power of attorney UAE services if I can\'t be present for my purchase?\",\"answer\":\"Yes. Power of attorney Dubai and power of attorney UAE services allow a trusted representative to act on your behalf for signing documents and completing transactions, which is especially useful for international buyers who cannot travel for every step.\",\"title\":\"Do I need power of attorney UAE services if I can\'t be present for my purchase?\",\"label\":\"Do I need power of attorney UAE services if I can\'t be present for my purchase?\",\"text\":\"Yes. Power of attorney Dubai and power of attorney UAE services allow a trusted representative to act on your behalf for signing documents and completing transactions, which is especially useful for international buyers who cannot travel for every step.\",\"value\":\"Yes. Power of attorney Dubai and power of attorney UAE services allow a trusted representative to act on your behalf for signing documents and completing transactions, which is especially useful for international buyers who cannot travel for every step.\"},{\"question\":\"What\'s included in golden visa services beyond the initial application?\",\"answer\":\"Golden visa services typically include eligibility assessment, documentation support, structuring a property investment to meet thresholds, and coordinating renewal requirements as the visa approaches expiry.\",\"title\":\"What\'s included in golden visa services beyond the initial application?\",\"label\":\"What\'s included in golden visa services beyond the initial application?\",\"text\":\"Golden visa services typically include eligibility assessment, documentation support, structuring a property investment to meet thresholds, and coordinating renewal requirements as the visa approaches expiry.\",\"value\":\"Golden visa services typically include eligibility assessment, documentation support, structuring a property investment to meet thresholds, and coordinating renewal requirements as the visa approaches expiry.\"},{\"question\":\"Why should property management services be coordinated with visa and tax planning?\",\"answer\":\"Because property management, golden visa services, and succession planning are interconnected. A management plan that ignores visa or tax implications can create complications down the line that a coordinated advisory relationship would have caught early.\",\"title\":\"Why should property management services be coordinated with visa and tax planning?\",\"label\":\"Why should property management services be coordinated with visa and tax planning?\",\"text\":\"Because property management, golden visa services, and succession planning are interconnected. A management plan that ignores visa or tax implications can create complications down the line that a coordinated advisory relationship would have caught early.\",\"value\":\"Because property management, golden visa services, and succession planning are interconnected. A management plan that ignores visa or tax implications can create complications down the line that a coordinated advisory relationship would have caught early.\"},{\"question\":\"Can UAE investor visa and Dubai investor visa applications be combined with a single property purchase?\",\"answer\":\"In some cases, yes, depending on the property value and investment structure. A coordinated Real estate services Dubai provider like us can assess whether a single purchase supports both visa eligibility and your broader investment goals.\",\"title\":\"Can UAE investor visa and Dubai investor visa applications be combined with a single property purchase?\",\"label\":\"Can UAE investor visa and Dubai investor visa applications be combined with a single property purchase?\",\"text\":\"In some cases, yes, depending on the property value and investment structure. A coordinated Real estate services Dubai provider like us can assess whether a single purchase supports both visa eligibility and your broader investment goals.\",\"value\":\"In some cases, yes, depending on the property value and investment structure. A coordinated Real estate services Dubai provider like us can assess whether a single purchase supports both visa eligibility and your broader investment goals.\"}],\"title\":\"Frequently Asked Questions\",\"page_name\":\"Frequently Asked Questions\"}', '2026-11-17 00:49:32', '2026-11-18 11:57:41'),
('block-services-fullcontent', 'core-services', 'FullContentSection', 'FullContentSection', 1, 3, '{\"sectionName\":\"Full In-Depth Content\",\"heading\":\"Services\",\"title\":\"Services\",\"subtitle\":\"IN-DEPTH OVERVIEW & INSIGHTS\",\"body\":\"<p>A property purchase in the UAE rarely stays a property purchase for long. It touches financing, visas, legal structuring, and eventually succession planning. Most buyers piece that journey together through disconnected providers. Our Real estate services Dubai exist to close that gap. From advisory and management to legal and immigration support, everything is designed to protect your interests and simplify your journey through one point of contact.<\\/p><h2 class=\\\"\\\">One Advisory, Six Disciplines<\\/h2><p>Every service your Dubai property investment needs sits under one roof. When your property advisor, visa consultant, and estate planner are separate people, details fall through the cracks. Our model is built around six connected disciplines, coordinated through one advisory relationship. For any Real estate services Dubai client, that means nothing gets missed as circumstances evolve.<\\/p><h3 class=\\\"\\\">Property Advisory<\\/h3><p>This is where every relationship starts. Independent advisory for buying, investing, and building a resilient portfolio means evaluating opportunities against your actual goals, not presenting whatever inventory is easiest to sell. Whether it is your first Dubai property investment or an expanding portfolio, this advisory layer keeps decisions grounded in strategy. It is the foundation of our Real estate services Dubai approach.<\\/p><h3 class=\\\"\\\">Managing Your Assets<\\/h3><p>Buying well is only half the job. Property management is what determines whether an asset performs as intended. Our property management services cover tenants, maintenance, compliance, and the smaller details for residential and investment properties. For investors who do not live in the UAE year-round, property management Dubai support often separates a genuinely passive investment from one that demands constant attention. Our property management Dubai team treats a family home or rental portfolio with the same care.<\\/p><h3 class=\\\"\\\">Golden Visa Assistance<\\/h3><p>Residency often matters as much as the property itself. We help clients secure Golden visa UAE through qualifying property investment, guiding eligibility thresholds, documentation, and application. Because this sits inside the same advisory relationship, we structure the investment with visa eligibility in mind from day one. Our golden visa services cover Dubai golden visa pathways, so purchase and residency align. For many, this is the most valuable part of Real estate services Dubai.<\\/p><h3 class=\\\"\\\">Investor Visa Assistance<\\/h3><p>Not every long-term residency pathway runs through property alone. Our UAE investor visa guidance covers broader routes to long-term UAE residency, helping clients understand which option genuinely fits. We map Dubai investor visa options honestly, whether tied to property, business, or another qualifying pathway. This includes investor visa Dubai support for clients comparing routes.<\\/p><h3 class=\\\"\\\">Power of Attorney<\\/h3><p>International buyers often cannot be physically present for every step. Our power of attorney Dubai services are prepared within the power of attorney UAE legal framework, giving confidence that someone trusted can act without cutting corners. A properly executed power of attorney UAE arrangement protects everyone involved. We also coordinate power of attorney Dubai documentation with your wider advisory.<\\/p><h3 class=\\\"\\\">Estate &amp; Succession Planning<\\/h3><p>A property is an asset, but it is also part of a bigger picture. Our estate and succession planning covers wills, asset protection, and succession structuring. For families making a significant Dubai property investment, this is often overlooked longest and matters most when needed. Through Real estate services Dubai, we connect this to purchase and residency.<\\/p><h2 class=\\\"\\\">Why One Point of Contact Changes Everything<\\/h2><p>The value is not just that six disciplines exist; it is that they are connected. A property advisory decision that ignores visa eligibility can cost residency. A Golden visa UAE application that ignores succession can leave a structure incomplete. A Dubai golden visa process should account for ownership. A Dubai investor visa pathway should align with tax and family goals. An investor visa Dubai decision should not be isolated. Golden visa services should sit inside the same advisory relationship as the purchase. A power of attorney Dubai document prepared without succession context can create delays. A UAE investor visa route chosen poorly can misalign. A property management services plan should reflect visa and tax. A property management Dubai provider should coordinate with your advisor. For most owners, property management is not an afterthought. This is why we are advisory first, not an agency with add-ons. A genuine Real estate services Dubai consultant needs visibility across all areas, because a Dubai real estate investment decision today has consequences across financing, residency, and succession for years.<\\/p><h2 class=\\\"\\\">A Service Built Around Where You\\u2019re Starting From<\\/h2><p>Not every client needs all six services. Some arrive already holding property and needing only asset management or succession planning. Others are starting from scratch, weighing their first Dubai property investment against a residency pathway they have not fully mapped out. Either way, the starting point is the same conversation: tell us where you are starting from, and we will map the advisory, legal, and visa steps that actually apply. Whether you need a single service or all six working together, the goal stays the same: protecting your interests and simplifying a journey that is genuinely more complex than a single property purchase suggests.<\\/p>\",\"page_name\":\"Services\",\"buttonText\":\"\",\"buttonUrl\":\"\"}', '2026-11-17 00:49:32', '2026-11-18 11:57:41'),
('block-terms-conditions-faqs', 'legal-terms-conditions', 'FaqSection', 'FaqSection', 1, 4, '{\"sectionName\":\"FAQs\",\"heading\":\"Frequently Asked Questions\",\"subtitle\":\"ANSWERS & COMMON INQUIRIES\",\"items\":[{\"question\":\"What advisory services are provided for Terms & Conditions?\",\"answer\":\"FS Advisory provides end-to-end bespoke guidance, regulatory compliance, portfolio structuring, and dedicated acquisition advisory tailored specifically to your objectives.\"},{\"question\":\"How can I schedule a consultation with an FS Advisory partner?\",\"answer\":\"You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.\"}]}', '2026-11-17 00:49:32', '2026-11-17 00:49:32'),
('block-terms-conditions-fullcontent', 'legal-terms-conditions', 'FullContentSection', 'FullContentSection', 1, 3, '{\"sectionName\":\"Full In-Depth Content\",\"heading\":\"Terms & Conditions\",\"title\":\"Terms & Conditions\",\"subtitle\":\"IN-DEPTH OVERVIEW & INSIGHTS\",\"body\":\"\"}', '2026-11-17 00:49:32', '2026-11-17 00:49:32'),
('cnt-form', 'core-contact', 'button', 'BookingFormSection', 1, 3, '{\"sectionName\":\"3. Booking Modal & WhatsApp Trigger\",\"isVisible\":true,\"buttonText\":\"Book Strategy Session On WhatsApp\",\"buttonUrl\":\"https:\\/\\/wa.me\\/971524474422\",\"alignment\":\"center\",\"bgColor\":\"accent-light\",\"images\":[],\"body\":\"<p>dwddddd<\\/p>\",\"heading\":\"\",\"title\":\"\",\"page_name\":\"\",\"subtitle\":\"\"}', '2026-10-19 03:40:25', '2026-11-18 09:57:23'),
('cnt-hero', 'core-contact', 'text', 'ContactHeroSection', 1, 1, '{\"sectionName\":\"1. Contact & Strategy Overview\",\"isVisible\":true,\"title\":\"Let\'s Build Your Property Strategy\",\"subtitle\":\"Confident step toward smarter property decisions in Dubai.\",\"body\":\"<p>This isn\'t a form that locks you into anything. It\'s simply how we make sure the right property consultant is prepared for your specific situation before you even walk in the door.<\\/p>\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"cnt-office\",\"url\":\"https:\\/\\/images.unsplash.com\\/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80\",\"alt\":\"Business Bay Office Dubai\",\"caption\":\"Business Bay Advisory Office\"}],\"page_name\":\"Let\'s Build Your Property Strategy\",\"heading\":\"Let\'s Build Your Property Strategy\",\"image\":\"https:\\/\\/images.unsplash.com\\/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80\",\"buttonText\":\"BOOK STRATEGY SESSION\",\"buttonUrl\":\"#booking-modal\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\"}', '2026-10-19 03:40:25', '2026-11-18 09:57:23'),
('cnt-info', 'core-contact', 'section', 'ContactDetailsSection', 1, 2, '{\"sectionName\":\"2. Office & Contact Details\",\"isVisible\":true,\"title\":\"Office & Advisory Communications\",\"body\":\"Phone: +971 52 447 44d \\u2022 Email: faraz@fsadvisory.ae \\u2022 Office: 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates \\u2022 Hourds: Monday\\u2013Friday 9AM\\u20136PM.&nbsp;\",\"bgColor\":\"accent-light\",\"images\":[],\"address\":\"3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates\",\"office\":\"3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates\",\"phone\":\"+971 52 447 4422\",\"email\":\"faraz@fsadvisory.ae\",\"page_name\":\"Office & Advisory Communications\",\"heading\":\"Office & Advisory Communications\",\"subtitle\":\"\",\"buttonText\":\"\",\"buttonUrl\":\"\"}', '2026-10-19 03:40:25', '2026-11-18 09:57:23');
INSERT INTO `page_blocks` (`id`, `page_id`, `type`, `section_key`, `is_visible`, `order`, `content`, `created_at`, `updated_at`) VALUES
('home-hero', 'core-home', 'text', 'HeroSection', 1, 1, '{\"sectionName\":\"1. Hero Section\",\"isVisible\":true,\"subtitle\":\"ADVISORY FIRST. ALWAYS.\",\"title\":\"BETTER ADVICE. STRONGER DECISIONS. LASTING VALUE.\",\"body\":\"Independent real estate advisory and curated opportunities for families and investors across the UAE and beyond.\",\"buttonText\":\"BOOK CONSULTATION\",\"buttonUrl\":\"\\/contact\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"h-img-1\",\"url\":\"\\/home_hero.png\",\"alt\":\"Luxury Villa Showcase\",\"caption\":\"Primary Hero Background (\\/home_hero.png)\"}],\"page_name\":\"BETTER ADVICE. STRONGER DECISIONS. LASTING VALUE.\",\"heading\":\"BETTER ADVICE. STRONGER DECISIONS. LASTING VALUE.\",\"image\":\"\\/home_hero.png\"}', '2026-10-19 03:40:25', '2026-11-18 06:44:18'),
('home-offplan', 'core-home', 'section', 'OffPlanPropertiesSection', 1, 5, '{\"sectionName\":\"5. Off-Plan Properties in Dubai\",\"isVisible\":true,\"subtitle\":\"OFF-PLAN GUIDE & PROJECTS\",\"title\":\"Off-Plan Properties in Dubai\",\"body\":\"<p>Every strong Dubai property investment decision starts the same way: with advice that isn\'t trying to sell you something. That\'s the principle FS Real Estate &amp; Advisory was built on. We\'re not measured by how many properties we move. We\'re measured by how well our clients\' decisions hold up years down the line. Better advice, stronger decisions, lasting value is the whole approach, and it\'s why we\'ve guided more than 500 families through real estate decisions across the UAE and beyond, overseeing over AED 1.2 billion in transaction value along the way.<\\/p><h2>Why Independent Advisory Matters for Dubai Real Estate Investment<\\/h2><p>A typical real estate agent Dubai buyers encounter has an obvious incentive: close the sale in front of them. That\'s not necessarily bad, but it\'s not advisory either. Real estate advisory means something different. It comes with understanding your goals first, analysing the market honestly, and only then pointing toward the properties that actually fit. It\'s a 100% client-first approach, and it\'s the only model we operate under.<\\/p><p>That independence matters most when the advice you need is \\\"not this one.\\\" A decade of experience in this market has taught us that the properties worth avoiding are just as important to flag as the ones worth pursuing, and clients only get that kind of guidance from a real estate consultant Dubai trusts to prioritise their interests over any single transaction.<\\/p><h2>Who We Are: Goal-Focused, Data-Driven, Independent<\\/h2><p>Our role isn\'t to hand you a listing. It\'s to understand what you\'re actually trying to achieve, then guide you there with the right combination of market insight and honest counsel. Three things define how we work:<\\/p><h3>Goal-Focused<\\/h3><p>Every recommendation is built around your specific vision, not a generic buyer profile.<\\/p><h3>Market Insights<\\/h3><p>Data-driven analysis that replaces guesswork with confidence.<\\/p><h3>Independent Advice<\\/h3><p>Unbiased guidance that protects your interests, not a developer\'s sales targets.<\\/p><p>This is what separates a real property consultant Dubai relationship from a transactional one. A consultant who only succeeds when you buy has a built-in conflict of interest. Ours is built around long-term trust instead, which is exactly why the same families and investors keep returning for their next move.<\\/p><h2>Featured Opportunities: Curated for Real Goals, Not Just Listings<\\/h2><p>Every opportunity we feature has been filtered through our advisory standards. You\'re not browsing an endless marketplace; you\'re choosing from a shortlist vetted, questioned, and stress-tested before it reaches you.<\\/p><p>We don\'t start with what\'s loudest. We start with what matters:<\\/p><ul><li>Location fundamentals<\\/li><li>Demand drivers<\\/li><li>Supply pipeline<\\/li><li>Developer credibility<\\/li><li>Rental performance<\\/li><li>Exit liquidity<\\/li><li>Community experience<\\/li><\\/ul><p>None of the communities make the list because they\'re trending. They made it because they held up against the same scrutiny we apply to every investment properties Dubai opportunity we put in front of a client.<\\/p><p>That\'s why none of the communities are featured because they\'re trending. Trends are signals, not investment theses. A community earns its place through resilience, practicality, and alignment with real outcomes like capital growth, rental income, lifestyle, or portfolio balance.<\\/p><h2>Market Insights: Intelligence That Drives Better Decisions<\\/h2><p>Good real estate investment advice isn\'t a single conversation. It\'s an ongoing relationship with the market itself. Our Market Insights hub is where that intelligence lives, covering the questions clients actually ask us most often:<\\/p><h3>Market Outlook<\\/h3><p>Our Dubai Real Estate Market Outlook breaks down where pricing, demand, and supply are actually heading, not just where headlines say they\'re heading.<\\/p><h3>Investment Guide<\\/h3><p>Our in-depth guide walks you through the real trade-offs between the two separate communities, based on lifestyle goals and investment horizon rather than a generic checklist.<\\/p><h3>Buyer Guide<\\/h3><p>Understanding Payment Plans in Dubai demystifies the staged structures behind off-plan purchases, so buyers know exactly what they\'re committing to before they sign anything.<\\/p><h3>Community Spotlight<\\/h3><p>We put a spotlight on communities and tell you exactly why they are in demand. We look at the shift toward space, schools, and greenery that\'s reshaping which parts of Dubai are seeing the strongest sustained interest.<\\/p><p>This is the kind of insight a genuine real estate broker in Dubai should be offering as a matter of course, not something reserved for clients who ask the right questions. Every guide exists to make the next conversation you have with our team a more informed one.<\\/p><h2>We Don\'t Just Sell Properties. We Build Strategies.<\\/h2><p>It\'s worth repeating, because it\'s the actual operating principle behind everything above: we don\'t just sell properties, we build strategies. A Dubai real estate investment decision made in isolation without understanding financing, exit timelines, or how a specific community fits your broader plan, is a transaction. The same decision made with a clear strategy behind it is an investment.<\\/p><p>Whether you\'re taking your first step into Dubai property investment or refining a portfolio you\'ve built over years, the process starts the same way here: a conversation about your goals, not a pitch for a specific unit.<\\/p><p>Book a consultation, explore our current opportunities, or start with our market insights. However you begin, you\'ll be working with a team that measures success by your outcome, not our commission.<\\/p>\",\"buttonText\":\"EXPLORE OFF-PLAN PROJECTS\",\"buttonUrl\":\"\\/opportunities\",\"items\":[{\"label\":\"Lower Entry Price\",\"value\":\"Off-plan units are typically priced below comparable ready properties.\"},{\"label\":\"Staged Payments\",\"value\":\"Instalments spread across the construction period.\"},{\"label\":\"Capital Appreciation\",\"value\":\"Strong potential for capital growth upon project handover.\"}],\"page_name\":\"Off-Plan Properties in Dubai\",\"heading\":\"Off-Plan Properties in Dubai\"}', '2026-10-19 03:40:25', '2026-11-18 06:44:18'),
('home-opportunities', 'core-home', 'section', 'FeaturedOpportunitiesSection', 1, 4, '{\"sectionName\":\"4. Featured Opportunities Section\",\"isVisible\":true,\"subtitle\":\"FEATURED OPPORTUNITIES\",\"title\":\"Curated opportunities for your goals.\",\"buttonText\":\"View Opportunity\",\"buttonUrl\":\"\\/opportunities\",\"bgColor\":\"white\",\"items\":[{\"title\":\"The Valley\",\"figure\":\"The Valley\",\"label\":\"The Valley\",\"text\":\"A master-planned community designed for modern families.\",\"value\":\"A master-planned community designed for modern families.\",\"description\":\"A master-planned community designed for modern families.\",\"subtitle\":\"By Emaar\",\"developer\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"category\":\"FAMILY LIVING\",\"score\":\"92\",\"image\":\"\\/the vally.png\",\"link\":\"\\/opportunities\",\"icon\":\"\\/the vally.png\"},{\"title\":\"Grand Polo Club & Resort\",\"figure\":\"Grand Polo Club & Resort\",\"label\":\"Grand Polo Club & Resort\",\"text\":\"Inspired by equestrian living and crafted for exceptional lifestyles.\",\"value\":\"Inspired by equestrian living and crafted for exceptional lifestyles.\",\"description\":\"Inspired by equestrian living and crafted for exceptional lifestyles.\",\"subtitle\":\"By Emaar\",\"developer\":\"By Emaar\",\"badge\":\"LIFESTYLE\",\"category\":\"LIFESTYLE\",\"score\":\"89\",\"image\":\"\\/grndpolo.png\",\"link\":\"\\/opportunities\",\"icon\":\"\\/grndpolo.png\"},{\"title\":\"Dubai Hills Estate\",\"figure\":\"Dubai Hills Estate\",\"label\":\"Dubai Hills Estate\",\"text\":\"Green spaces, great schools and connected living.\",\"value\":\"Green spaces, great schools and connected living.\",\"description\":\"Green spaces, great schools and connected living.\",\"subtitle\":\"By Emaar\",\"developer\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"category\":\"FAMILY LIVING\",\"score\":\"87\",\"image\":\"\\/dubaihill.png\",\"link\":\"\\/opportunities\",\"icon\":\"\\/dubaihill.png\"}],\"images\":[{\"id\":\"opp-img-1\",\"url\":\"\\/the vally.png\",\"alt\":\"The Valley by Emaar\",\"caption\":\"The Valley (Score: 92 | Family Living)\"},{\"id\":\"opp-img-2\",\"url\":\"\\/grndpolo.png\",\"alt\":\"Grand Polo Club & Resort by Emaar\",\"caption\":\"Grand Polo Club & Resort (Score: 89 | Lifestyle)\"},{\"id\":\"opp-img-3\",\"url\":\"\\/dubaihill.png\",\"alt\":\"Dubai Hills Estate by Emaar\",\"caption\":\"Dubai Hills Estate (Score: 87 | Family Living)\"}],\"page_name\":\"Curated opportunities for your goals.\",\"heading\":\"Curated opportunities for your goals.\",\"image\":\"\\/the vally.png\",\"body\":\"\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\"}', '2026-10-19 03:40:25', '2026-11-18 06:44:18'),
('home-stats', 'core-home', 'section', 'HomeStatsSection', 1, 2, '{\"sectionName\":\"2. Home Key Statistics Bar\",\"isVisible\":true,\"title\":\"Advisory Performance Metrics\",\"body\":\"500+ Families Advised \\u2022 AED1.2B+ Transaction Value \\u2022 100% Client First Approach \\u2022 10+ Years of Experience\",\"bgColor\":\"accent-light\",\"items\":[{\"title\":\"500+\",\"figure\":\"500+\",\"label\":\"500+\",\"text\":\"Families Advised\",\"value\":\"Families Advised\",\"description\":\"Families Advised\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"},{\"title\":\"AED1.2B+\",\"figure\":\"AED1.2B+\",\"label\":\"AED1.2B+\",\"text\":\"Transaction Value\",\"value\":\"Transaction Value\",\"description\":\"Transaction Value\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"},{\"title\":\"100%\",\"figure\":\"100%\",\"label\":\"100%\",\"text\":\"Client First Approach\",\"value\":\"Client First Approach\",\"description\":\"Client First Approach\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"},{\"title\":\"10+\",\"figure\":\"10+\",\"label\":\"10+\",\"text\":\"Years of Experience\",\"value\":\"Years of Experience\",\"description\":\"Years of Experience\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\",\"link\":\"\",\"icon\":\"\"}],\"page_name\":\"Advisory Performance Metrics\",\"heading\":\"Advisory Performance Metrics\"}', '2026-10-19 03:40:25', '2026-11-18 06:44:18'),
('home-whoweare', 'core-home', 'text', 'WhoWeAreHomeSection', 1, 3, '{\"sectionName\":\"3. Who We Are Section\",\"isVisible\":true,\"subtitle\":\"WHO WE ARE\",\"title\":\"We don\'t sell properties. We build strategies.\",\"body\":\"Our role is to understand your goals, analyse the market and guide you with independent advice that puts your interests first.\",\"buttonText\":\"LEARN MORE ABOUT US\",\"buttonUrl\":\"\\/about\",\"alignment\":\"left\",\"bgColor\":\"white\",\"items\":[{\"title\":\"Goal-Focused\",\"figure\":\"Goal-Focused\",\"label\":\"Goal-Focused\",\"text\":\"Solutions aligned with your vision\",\"value\":\"Solutions aligned with your vision\",\"description\":\"Solutions aligned with your vision\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"g.png\",\"link\":\"\",\"icon\":\"g.png\"},{\"title\":\"Market Insight\",\"figure\":\"Market Insight\",\"label\":\"Market Insight\",\"text\":\"Data-driven analysis to help you make confident decisions\",\"value\":\"Data-driven analysis to help you make confident decisions\",\"description\":\"Data-driven analysis to help you make confident decisions\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"mar.png\",\"link\":\"\",\"icon\":\"mar.png\"},{\"title\":\"Independent advice\",\"figure\":\"Independent advice\",\"label\":\"Independent advice\",\"text\":\"Unbiased guidance that protects your Interests.\",\"value\":\"Unbiased guidance that protects your Interests.\",\"description\":\"Unbiased guidance that protects your Interests.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"ind.png\",\"link\":\"\",\"icon\":\"ind.png\"}],\"images\":[{\"id\":\"whoweare-img-1\",\"url\":\"\\/whoweare.png\",\"alt\":\"Who We Are Villa Showcase\",\"caption\":\"Right Side Villa & Pool Showcase (\\/whoweare.png)\"}],\"page_name\":\"We don\'t sell properties. We build strategies.\",\"heading\":\"We don\'t sell properties. We build strategies.\",\"image\":\"\\/whoweare.png\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\"}', '2026-10-19 03:40:25', '2026-11-18 06:44:18'),
('ins-cards', 'core-insights', 'section', 'InsightsCardsSection', 1, 2, '{\"sectionName\":\"2. Insights Cards Grid\",\"isVisible\":true,\"subtitle\":\"MARKET INSIGHTS\",\"title\":\"Intelligence that drives better decisions.\",\"buttonText\":\"Explore All Insights\",\"buttonUrl\":\"\\/market-insights\",\"bgColor\":\"white\",\"items\":[{\"label\":\"Market Outlook\",\"value\":\"dubai real estate market outlook 2024\",\"image\":\"\\/outlook.png\",\"link\":\"\\/market-insights\"},{\"label\":\"Investment Guide\",\"value\":\"villa vs apartment: which is right for you?\",\"image\":\"\\/invest.png\",\"link\":\"\\/market-insights\"},{\"label\":\"Buyer Guide\",\"value\":\"understanding payment plans in dubai\",\"image\":\"\\/buyer.png\",\"link\":\"\\/market-insights\"},{\"label\":\"Community Spotlight\",\"value\":\"why family living communities are in demand\",\"image\":\"\\/spotlight.png\",\"link\":\"\\/market-insights\"}],\"page_name\":\"Intelligence that drives better decisions.\",\"heading\":\"Intelligence that drives better decisions.\"}', '2026-10-19 03:40:25', '2026-10-26 03:02:21'),
('ins-hero', 'core-insights', 'text', 'InsightsHeroSection', 1, 1, '{\"sectionName\":\"1. Insights Hero Section\",\"isVisible\":true,\"subtitle\":\"MARKET INSIGHTS\",\"title\":\"INTELLIGENCE THAT DRIVES BETTER DECISIONS.\",\"body\":\"Stay informed with the latest market trends, expert analysis and investment guides from across the UAE.\",\"buttonText\":\"EXPLORE ALL INSIGHTS\",\"buttonUrl\":\"\\/market-insights\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"ins-hero-img\",\"url\":\"\\/insight_hero.png\",\"alt\":\"Insights Hero Banner\",\"caption\":\"Dubai Skyline Insights (\\/insight_hero.png)\"}],\"page_name\":\"INTELLIGENCE THAT DRIVES BETTER DECISIONS.\",\"heading\":\"INTELLIGENCE THAT DRIVES BETTER DECISIONS.\"}', '2026-10-19 03:40:25', '2026-10-26 03:02:21'),
('legal-cookie-content', 'legal-cookie-policy', 'text', 'LegalContentSection', 1, 2, '{\"sectionName\":\"Cookie Policy Document Body\",\"title\":\"Cookie Policy Details\",\"lastUpdated\":\"21 August 2026\",\"notice\":\"Note: This policy describes cookies this website may use once analytics and advertising tags are installed (e.g. Google Ads, Meta Pixel, LinkedIn Insight Tag). Before turning on any such tag for visitors in the EU\\/EEA or UK, GDPR\\/ePrivacy rules generally require a consent banner that blocks non-essential cookies until the visitor opts in \\u2014 this page alone does not satisfy that requirement. Update the list below to match the exact tools actually installed, and add a consent banner before running EU-facing ads or analytics.\",\"body\":\"<h2>1. What Are Cookies?<\\/h2>\\n<p>Cookies are small text files placed on your device when you visit a website. They help the site function, remember your preferences, and &mdash; where used for marketing &mdash; understand how visitors interact with ads and content. \\\"Similar technologies\\\" includes things like pixels, tags and local storage that work in a comparable way.<\\/p>\\n\\n<h2>2. Types of Cookies We Use<\\/h2>\\n<ul>\\n  <li><strong>Strictly Necessary<\\/strong><br\\/>Required for the website to function &mdash; for example, remembering that you\'ve opened the mobile menu or an enquiry form. These cannot be switched off without affecting core site functionality.<\\/li>\\n  <li><strong>Analytics &amp; Performance<\\/strong><br\\/>Help us understand how visitors use the site (pages viewed, time on page, general location at a city\\/country level) so we can improve it. These may be set by tools such as Google Analytics.<\\/li>\\n  <li><strong>Advertising &amp; Marketing<\\/strong><br\\/>Used to measure the performance of our paid advertising (Google Ads, Meta\\/Facebook and Instagram ads, LinkedIn ads) and to show you relevant remarketing ads if you\'ve previously visited our site. These are typically set by the advertising platform itself.<\\/li>\\n  <li><strong>Functional<\\/strong><br\\/>Remember choices you\'ve made (such as a form you\'ve partially filled in) to improve your experience on return visits.<\\/li>\\n<\\/ul>\\n\\n<h2>3. Third-Party Cookies<\\/h2>\\n<p>Some cookies on this Site may be set by third parties we work with, including advertising and analytics platforms (e.g. Google, Meta, LinkedIn) and embedded media (e.g. our lifestyle video player). These third parties are responsible for their own cookies and privacy practices; we recommend reviewing their respective privacy and cookie policies.<\\/p>\\n\\n<h2>4. Cookies and Your Region<\\/h2>\\n<ul>\\n  <li><strong>EU\\/EEA and UK visitors:<\\/strong> non-essential cookies (analytics, advertising, functional) should only be set with your prior consent, and you should be able to withdraw consent at any time.<\\/li>\\n  <li><strong>US visitors:<\\/strong> depending on your state, you may have the right to opt out of the \\\"sale\\\" or \\\"sharing\\\" of your data via cookies for cross-context behavioral advertising &mdash; see our Privacy Policy for how to exercise this.<\\/li>\\n  <li><strong>UAE\\/GCC visitors:<\\/strong> we aim to only use cookies as reasonably necessary and disclosed in this policy, consistent with the UAE Personal Data Protection Law.<\\/li>\\n<\\/ul>\\n\\n<h2>5. How to Control Cookies<\\/h2>\\n<ul>\\n  <li>Most browsers let you block or delete cookies via their settings menu &mdash; check your browser\'s help section for instructions.<\\/li>\\n  <li>You can opt out of Google\'s advertising cookies via <strong>Google Ads Settings<\\/strong>.<\\/li>\\n  <li>You can manage Meta\\/Facebook ad preferences via your <strong>Facebook Ad Preferences<\\/strong>.<\\/li>\\n  <li>You can opt out of many advertising networks at once via the <strong>Your Online Choices (EU)<\\/strong> or <strong>Digital Advertising Alliance (US)<\\/strong> opt-out pages.<\\/li>\\n  <li>Blocking essential cookies may prevent parts of this Site &mdash; such as our enquiry forms &mdash; from working correctly.<\\/li>\\n<\\/ul>\\n\\n<h2>6. Changes to This Policy<\\/h2>\\n<p>We may update this Cookie Policy as we add or change the tools this Site uses. The \\\"Last updated\\\" date above reflects the most recent revision.<\\/p>\\n\\n<h2>7. Contact Us<\\/h2>\\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br\\/>Email: <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a><br\\/>Phone \\/ WhatsApp: <a href=\\\"tel:+971524474422\\\">+971 52 447 4422<\\/a><\\/p>\",\"page_name\":\"Cookie Policy Details\",\"heading\":\"Cookie Policy Details\"}', '2026-10-20 07:24:09', '2026-10-26 03:02:21'),
('legal-cookie-hero', 'legal-cookie-policy', 'text', 'LegalHeaderSection', 1, 1, '{\"sectionName\":\"Legal Page Header\",\"category\":\"LEGAL\",\"title\":\"Cookie Policy\",\"subtitle\":\"How we use cookies and similar technologies on this website, and how you can control them.\",\"page_name\":\"Cookie Policy\",\"heading\":\"Cookie Policy\"}', '2026-10-20 07:24:09', '2026-10-26 03:02:21'),
('legal-disclaimer-content', 'legal-disclaimer', 'text', 'LegalContentSection', 1, 2, '{\"sectionName\":\"Disclaimer Document Body\",\"title\":\"Disclaimer Details\",\"lastUpdated\":\"21 August 2026\",\"notice\":\"This is a general disclaimer template. It is a starting point, not legal advice \\u2014 have it reviewed by a qualified lawyer before publishing, particularly given real estate advertising rules differ across the UAE\\/GCC, EU\\/EEA and USA.\",\"body\":\"<h2>1. General Information Only<\\/h2>\\n<p>The content on this website &mdash; including community descriptions, pricing, payment plans, rental yield ranges, and market commentary &mdash; is provided for general informational purposes only. It does not constitute an offer, solicitation, or recommendation to buy, sell, or invest in any property.<\\/p>\\n\\n<h2>2. No Guarantee of Returns, Yield or Appreciation<\\/h2>\\n<p>Any rental yield percentage, return on investment (ROI), or capital appreciation figure referenced on this Site is an <strong>indicative estimate<\\/strong> based on general market information at the time of publication. It is not a forecast, promise, or guarantee of future performance. Actual returns depend on factors outside our control, including market conditions, tenancy, service charges, and the specific unit purchased. Past performance of any community or developer is not a reliable indicator of future results.<\\/p>\\n\\n<h2>3. Not Financial, Legal, Tax or Immigration Advice<\\/h2>\\n<p>Nothing on this website constitutes financial, legal, tax, or immigration advice, including in relation to Golden Visa eligibility, mortgage suitability, or investment structuring. You should obtain independent professional advice specific to your circumstances before making any decision.<\\/p>\\n\\n<h2>4. Developer &amp; Property Information<\\/h2>\\n<p>Prices, availability, floor plans, payment plans, and handover dates referenced on this Site are supplied or derived from developer marketing materials (including, where applicable, Emaar Properties) and are subject to change by the developer without notice. We recommend confirming current figures directly with us before making any commitment.<\\/p>\\n\\n<h2>5. Regulatory Status<\\/h2>\\n<p>FS Real Estate Advisory is a real estate advisory firm operating under DED License No: 1589638. We are licensed to operate in Dubai\'s real estate market; we are not RERA, the Dubai Land Department, or any other government authority, and nothing on this Site should be read as an official government communication.<\\/p>\\n\\n<h2>6. Testimonials<\\/h2>\\n<p>Client testimonials published on this Site reflect the genuine, individual experience of that client at the time it was given. Testimonials are not necessarily representative of the experience of every client, and past client outcomes do not guarantee similar results for you.<\\/p>\\n\\n<h2>7. Third-Party Links<\\/h2>\\n<p>This Site may link to third-party websites for your convenience. We do not endorse and are not responsible for the content, accuracy, or practices of any third-party site.<\\/p>\\n\\n<h2>8. Accuracy of Information<\\/h2>\\n<p>While we take reasonable care to keep information on this Site accurate and up to date, we make no warranty as to its completeness or accuracy, and we accept no liability for any error or omission. See also our Terms &amp; Conditions for our limitation of liability.<\\/p>\\n\\n<h2>9. Contact Us<\\/h2>\\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br\\/>Email: <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a><br\\/>Phone \\/ WhatsApp: <a href=\\\"tel:+971524474422\\\">+971 52 447 4422<\\/a><\\/p>\",\"page_name\":\"Disclaimer Details\",\"heading\":\"Disclaimer Details\"}', '2026-10-20 07:24:09', '2026-10-26 03:02:21'),
('legal-disclaimer-hero', 'legal-disclaimer', 'text', 'LegalHeaderSection', 1, 1, '{\"sectionName\":\"Legal Page Header\",\"category\":\"LEGAL\",\"title\":\"Disclaimer\",\"subtitle\":\"Important information about how to interpret the content on this website.\",\"page_name\":\"Disclaimer\",\"heading\":\"Disclaimer\"}', '2026-10-20 07:24:09', '2026-10-26 03:02:21'),
('legal-privacy-hero', 'legal-privacy-policy', 'text', 'LegalHeaderSection', 1, 1, '{\"sectionName\":\"Legal Page Header\",\"category\":\"LEGAL\",\"title\":\"Privacy Policy\",\"subtitle\":\"How we collect, use and protect your personal data.\",\"page_name\":\"Privacy Policy\",\"heading\":\"Privacy Policy\",\"body\":\"<p>Strategic, independent property advisory and market intelligence across Dubai and the UAE.<\\/p>\",\"image\":\"\\/servicehero.png\",\"images\":[{\"id\":\"legal-privacy-hero-img\",\"url\":\"\\/servicehero.png\",\"alt\":\"Privacy Policy\",\"caption\":\"Hero Banner\"}],\"buttonText\":\"BOOK STRATEGY SESSION\",\"buttonUrl\":\"#booking-modal\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\"}', '2026-10-20 07:24:09', '2026-11-18 07:20:54'),
('legal-terms-content', 'legal-terms-conditions', 'text', 'LegalContentSection', 1, 2, '{\"sectionName\":\"Terms & Conditions Document Body\",\"title\":\"Terms & Conditions Details\",\"lastUpdated\":\"21 August 2026\",\"notice\":\"This is a general terms-of-use template for a Dubai-based real estate advisory business providing marketing and advisory for off-plan property. Adapt and have this reviewed by a qualified lawyer before publishing to ensure it accurately reflects your client agreement terms and broker\\/agency relationship.\",\"body\":\"<h2>1. Acceptance of These Terms<\\/h2>\\r\\n<p>By access or use of the FS Real Estate Advisory website or the services we offer (from here \\\"Site\\\"), or by engaging us for advisory services, you agree to be bound by these Terms &amp; Conditions. If you do not agree, please do not use the Site or our services.<\\/p>\\r\\n\\r\\n<h2>2. Who We Are<\\/h2>\\r\\n<p>FS Real Estate Advisory is the trading name of FS Advisory for Real Estate L.L.C., a licensed real estate company registered in Dubai, United Arab Emirates (DED License No: 1589638). We provide independent advisory and curation for Dubai\'s leading developers &mdash; we are an advisory intermediary, not the developer, seller, or principal counter-party in any transaction we assist with.<\\/p>\\r\\n\\r\\n<h2>3. Our Role &amp; Fees<\\/h2>\\r\\n<p>Our advisory services are generally free to buyers and investors &mdash; commission or referral remuneration is typically paid by the relevant developer or seller entity upon successful completion of your transaction. If any bespoke advisory service (such as detailed legal structuring, independent snagging, or property management) carries a separate fee, this will always be discussed and agreed with you before we engage together.<\\/p>\\r\\n\\r\\n<h2>4. No Professional, Legal, Financial or Investment Advice<\\/h2>\\r\\n<p>Nothing on this website or in our communications constitutes binding legal, tax, financial, or investment advice. FS Real Estate Advisory is purely a property advisory and marketing consultant, operating under general market information and data sourced from developers and official government sources. You should always consult independent licensed professionals (lawyer, tax advisor, certified accountant) before committing to any property purchase, investment, or contract.<\\/p>\\r\\n\\r\\n<h2>5. Acceptable Use of This Site<\\/h2>\\r\\n<p>You agree not to:<\\/p>\\r\\n<ul>\\r\\n  <li>Use this Site for any unlawful purpose or in violation of applicable laws.<\\/li>\\r\\n  <li>Attempt to gain unauthorized access to our hosting, servers, networks, or databases.<\\/li>\\r\\n  <li>Scrape, copy, or reproduce Site content for commercial purposes without our written permission.<\\/li>\\r\\n  <li>Submit false, misleading, or fraudulent information through our forms or contact channels.<\\/li>\\r\\n  <li>Use the Site to transmit malware or engage in any activity that damages the Site\'s operation.<\\/li>\\r\\n<\\/ul>\\r\\n\\r\\n<h2>6. Intellectual Property<\\/h2>\\r\\n<p>All text, graphics, logos, and other content on this Site (other than third-party developer imagery and content used with permission or under fair use) is owned by or licensed to FS Real Estate Advisory and may not be reproduced without our written consent.<\\/p>\\r\\n\\r\\n<h2>7. Third-Party Content &amp; Links<\\/h2>\\r\\n<p>This Site may reference or display content from third-party developers (including Emaar Properties) and links to third-party websites. We do not control and are not responsible for the accuracy, reliability, or content of third-party material. Any property information sourced from a developer is subject to change by the developer without notice.<\\/p>\\r\\n\\r\\n<h2>8. Submissions Through Our Forms<\\/h2>\\r\\n<p>When you submit an enquiry, you confirm the information you provide is accurate and that you consent to being contacted by phone, email, or WhatsApp regarding your enquiry, in line with our Privacy Policy.<\\/p>\\r\\n\\r\\n<h2>9. Limitation of Liability<\\/h2>\\r\\n<p>To the fullest extent permitted by law, FS Real Estate Advisory is not liable for any indirect, incidental, or consequential loss arising from your use of this Site or reliance on any information published on it, including indicative pricing, yield estimates, or appreciation projections that do not materialize as expected. Nothing in these Terms excludes liability that cannot be excluded under applicable law.<\\/p>\\r\\n\\r\\n<h2>10. Indemnification<\\/h2>\\r\\n<p>You agree to indemnify and hold FS Real Estate Advisory harmless from any claims or demands arising from your misuse of the Site or breach of these Terms.<\\/p>\\r\\n\\r\\n<h2>11. Governing Law &amp; Jurisdiction<\\/h2>\\r\\n<p>These Terms are governed by the laws of the United Arab Emirates and, where applicable, the Emirate of Dubai. Any disputes arising from these Terms or your use of the Site shall be subject to the exclusive jurisdiction of the courts of Dubai, UAE, without prejudice to any mandatory consumer protection rights you may have under the law of your own country of residence.<\\/p>\\r\\n\\r\\n<h2>12. Changes to These Terms<\\/h2>\\r\\n<p>We may update these Terms from time to time. Continued use of the Site after changes are posted constitutes acceptance of the updated Terms.<\\/p>\\r\\n\\r\\n<h2>13. Contact Us<\\/h2>\\r\\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br\\/>Website: <a href=\\\"https:\\/\\/fsadvisory.ae\\\">fsadvisory.ae<\\/a><br\\/>Email: <a href=\\\"mailto:faraz@fsadvisory.ae\\\">faraz@fsadvisory.ae<\\/a><br\\/>Phone \\/ WhatsApp: <a href=\\\"tel:+971524474422\\\">+971 52 447 4422<\\/a><\\/p>\",\"page_name\":\"Terms & Conditions Details\",\"heading\":\"Terms & Conditions Details\"}', '2026-10-20 07:24:09', '2026-11-04 10:34:07'),
('legal-terms-hero', 'legal-terms-conditions', 'text', 'LegalHeaderSection', 1, 1, '{\"sectionName\":\"Legal Page Header\",\"category\":\"LEGAL\",\"title\":\"Terms & Conditions\",\"subtitle\":\"The terms that apply when you use our website or engage our advisory services.\",\"page_name\":\"Terms & Conditions\",\"heading\":\"Terms & Conditions\",\"body\":\"<p>Strategic, independent property advisory and market intelligence across Dubai and the UAE.<\\/p>\",\"image\":\"\\/servicehero.png\",\"images\":[{\"id\":\"legal-terms-hero-img\",\"url\":\"\\/servicehero.png\",\"alt\":\"Terms & Conditions\",\"caption\":\"Hero Banner\"}]}', '2026-10-20 07:24:09', '2026-11-04 10:34:07'),
('opp-categories', 'core-opportunities', 'section', 'OpportunitiesSection', 1, 2, '{\"sectionName\":\"2. Explore Opportunities By\",\"isVisible\":true,\"title\":\"EXPLORE OPPORTUNITIES\",\"subtitle\":\"OPPORTUNITIES\",\"body\":\"Discover properties and communities that match your lifestyle, your goals, and your vision for the future.\",\"buttonText\":\"visit properties.fsadvisory.ae\",\"buttonUrl\":\"https:\\/\\/properties.fsadvisory.ae\",\"bgColor\":\"white\",\"items\":[{\"title\":\"Family Living\",\"figure\":\"Family Living\",\"label\":\"Family Living\",\"text\":\"Communities designed for families and long-term happiness.\",\"value\":\"Communities designed for families and long-term happiness.\",\"description\":\"Communities designed for families and long-term happiness.\",\"subtitle\":\"By Emaar\",\"developer\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"category\":\"FAMILY LIVING\",\"score\":\"90\",\"image\":\"\\/fam_livin.png\",\"link\":\"\\/opportunities\",\"icon\":\"\\/Layer_1.png\"},{\"title\":\"Investment\",\"figure\":\"Investment\",\"label\":\"Investment\",\"text\":\"High-potential opportunities focused on capital growth and rental returns.\",\"value\":\"High-potential opportunities focused on capital growth and rental returns.\",\"description\":\"High-potential opportunities focused on capital growth and rental returns.\",\"subtitle\":\"By Emaar\",\"developer\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"category\":\"FAMILY LIVING\",\"score\":\"90\",\"image\":\"\\/investment.png\",\"link\":\"\\/opportunities\",\"icon\":\"\\/Layer_1 (1).png\"},{\"title\":\"Luxury\",\"figure\":\"Luxury\",\"label\":\"Luxury\",\"text\":\"Exceptional properties for those who seek the finest in lifestyle and design.\",\"value\":\"Exceptional properties for those who seek the finest in lifestyle and design.\",\"description\":\"Exceptional properties for those who seek the finest in lifestyle and design.\",\"subtitle\":\"By Emaar\",\"developer\":\"By Emaar\",\"badge\":\"FAMILY LIVING\",\"category\":\"FAMILY LIVING\",\"score\":\"90\",\"image\":\"\\/luxury.png\",\"link\":\"\\/opportunities\",\"icon\":\"\\/Layer_1 (2).png\"}],\"images\":[{\"id\":\"opp-laptop-ss\",\"url\":\"\\/laptop_Ss.png\",\"alt\":\"FS Advisory Platform Screenshot\",\"caption\":\"Platform Screenshot (\\/laptop_Ss.png)\"},{\"id\":\"opp-laptop-frame\",\"url\":\"\\/laptopimg.png\",\"alt\":\"Laptop Frame Overlay\",\"caption\":\"Laptop Bezel Frame (\\/laptopimg.png)\"}],\"page_name\":\"EXPLORE OPPORTUNITIES\",\"heading\":\"EXPLORE OPPORTUNITIES\",\"image\":\"\\/laptop_Ss.png\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\"}', '2026-10-19 03:40:25', '2026-11-18 10:59:32'),
('opp-hero', 'core-opportunities', 'text', 'OpportunitiesHeroSection', 1, 1, '{\"sectionName\":\"1. Opportunities Hero Section\",\"isVisible\":true,\"title\":\"CURATED REAL ESTATE\",\"subtitle\":\"OPPORTUNITIES\",\"body\":\"Every opportunity is evaluated through our proprietary framework to ensure it aligns with your goals for lifestyle and value\",\"buttonText\":\"EXPLORE OPPORTUNITIES\",\"buttonUrl\":\"\\/opportunities\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"opp-hero-img\",\"url\":\"\\/opportunityhero.png\",\"alt\":\"Curated Opportunities\",\"caption\":\"Opportunity Hero (\\/opportunityhero.png)\"}],\"page_name\":\"CURATED REAL ESTATE\",\"heading\":\"CURATED REAL ESTATE\",\"image\":\"\\/opportunityhero.png\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\"}', '2026-10-19 03:40:25', '2026-11-18 10:59:32'),
('opp-pillars', 'core-opportunities', 'section', 'OpportunitiesPillarsSection', 1, 4, '{\"sectionName\":\"4. Key Feature Pillars\",\"isVisible\":true,\"heading\":\"Key Feature Pillars\",\"title\":\"Key Feature Pillars\",\"subtitle\":\"OPPORTUNITIES\",\"items\":[{\"title\":\"Expert Analysis\",\"figure\":\"Expert Analysis\",\"label\":\"Expert Analysis\",\"text\":\"For Every Opportunity\",\"value\":\"For Every Opportunity\",\"description\":\"For Every Opportunity\",\"subtitle\":\"Data-Driven Insight\",\"developer\":\"Data-Driven Insight\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/expert_analysis.png\",\"link\":\"\",\"icon\":\"\\/expert_analysis.png\"},{\"title\":\"Transparent Process\",\"figure\":\"Transparent Process\",\"label\":\"Transparent Process\",\"text\":\"Complete Transparency.\",\"value\":\"Complete Transparency.\",\"description\":\"Complete Transparency.\",\"subtitle\":\"Clear Information And\",\"developer\":\"Clear Information And\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/transparent.png\",\"link\":\"\",\"icon\":\"\\/transparent.png\"},{\"title\":\"Better Decisions\",\"figure\":\"Better Decisions\",\"label\":\"Better Decisions\",\"text\":\"Invest With Confidence\",\"value\":\"Invest With Confidence\",\"description\":\"Invest With Confidence\",\"subtitle\":\"Guidance That Helps You\",\"developer\":\"Guidance That Helps You\",\"badge\":\"\",\"category\":\"\",\"score\":\"\",\"image\":\"\\/better_dec.png\",\"link\":\"\",\"icon\":\"\\/better_dec.png\"}],\"page_name\":\"Key Feature Pillars\"}', '2026-11-17 01:11:33', '2026-11-18 10:59:32'),
('opp-platform', 'core-opportunities', 'section', 'OpportunitiesPlatformSection', 1, 3, '{\"sectionName\":\"3. Platform Showcase\",\"isVisible\":true,\"subtitle\":\"OPPORTUNITIES\",\"title\":\"EXPLORE ALL OPPORTUNITIES\",\"body\":\"ON OUR DEDICATED PLATFORM.\",\"buttonText\":\"visit properties.fsadvisory.ae\",\"buttonUrl\":\"https:\\/\\/properties.fsadvisory.ae\",\"bgColor\":\"white\",\"items\":[{\"label\":\"Expert Analysis\",\"subtitle\":\"Data-Driven Insight\",\"value\":\"For Every Opportunity\",\"icon\":\"\\/expert_analysis.png\"},{\"label\":\"Transparent Process\",\"subtitle\":\"Clear Information And\",\"value\":\"Complete Transparency.\",\"icon\":\"\\/transparent.png\"},{\"label\":\"Better Decisions\",\"subtitle\":\"Guidance That Helps You\",\"value\":\"Invest With Confidence\",\"icon\":\"\\/better_dec.png\"}],\"images\":[{\"id\":\"plat-laptop-ss\",\"url\":\"\\/laptop_Ss.png\",\"alt\":\"FS Advisory Platform Screenshot\",\"caption\":\"Platform Screenshot (\\/laptop_Ss.png)\"},{\"id\":\"plat-laptop-frame\",\"url\":\"\\/laptopimg.png\",\"alt\":\"Laptop Frame Overlay\",\"caption\":\"Laptop Bezel Frame (\\/laptopimg.png)\"}],\"page_name\":\"EXPLORE ALL OPPORTUNITIES\",\"heading\":\"EXPLORE ALL OPPORTUNITIES\",\"image\":\"\\/laptop_Ss.png\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\"}', '2026-10-19 03:40:25', '2026-11-18 10:59:32'),
('serv-disciplines', 'core-services', 'section', 'ServicesDisciplinesSection', 1, 2, '{\"sectionName\":\"2. Six Core Advisory Disciplines & Banner\",\"isVisible\":true,\"title\":\"Every service your investment in the UAE will ever need, under one advisory\",\"subtitle\":\"Six disciplines, one point of contact nothing gets missed.\",\"buttonText\":\"View All Services\",\"buttonUrl\":\"\\/services\",\"bannerTitle\":\"Need A Service Tailored To Your Needs?\",\"bannerBody\":\"Tell us where you\'re starting from we\'ll map the advisory, legal and visa steps that apply to you.\",\"bannerButtonText\":\"Book Strategy Session\",\"bannerButtonUrl\":\"\\/contact\",\"bgColor\":\"white\",\"items\":[{\"title\":\"Property Advisory\",\"figure\":\"Property Advisory\",\"label\":\"Property Advisory\",\"text\":\"Independent advisory for buying, investing and building a resilient property portfolio.\",\"value\":\"Independent advisory for buying, investing and building a resilient property portfolio.\",\"description\":\"Independent advisory for buying, investing and building a resilient property portfolio.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"01\",\"category\":\"01\",\"score\":\"\",\"image\":\"\",\"link\":\"\\/services\",\"icon\":\"\"},{\"title\":\"Property Management\",\"figure\":\"Property Management\",\"label\":\"Property Management\",\"text\":\"End-to-end management for residential and investment properties, handled with care.\",\"value\":\"End-to-end management for residential and investment properties, handled with care.\",\"description\":\"End-to-end management for residential and investment properties, handled with care.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"02\",\"category\":\"02\",\"score\":\"\",\"image\":\"\",\"link\":\"\\/services\",\"icon\":\"\"},{\"title\":\"Golden Visa Assistance\",\"figure\":\"Golden Visa Assistance\",\"label\":\"Golden Visa Assistance\",\"text\":\"We help you secure your UAE Golden Visa through qualifying property investment.\",\"value\":\"We help you secure your UAE Golden Visa through qualifying property investment.\",\"description\":\"We help you secure your UAE Golden Visa through qualifying property investment.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"03\",\"category\":\"03\",\"score\":\"\",\"image\":\"\",\"link\":\"\\/services\",\"icon\":\"\"},{\"title\":\"Investor Visa Assistance\",\"figure\":\"Investor Visa Assistance\",\"label\":\"Investor Visa Assistance\",\"text\":\"Guidance and support for investor visa pathways and long-term residency in the UAE.\",\"value\":\"Guidance and support for investor visa pathways and long-term residency in the UAE.\",\"description\":\"Guidance and support for investor visa pathways and long-term residency in the UAE.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"04\",\"category\":\"04\",\"score\":\"\",\"image\":\"\",\"link\":\"\\/services\",\"icon\":\"\"},{\"title\":\"Power of Attorney\",\"figure\":\"Power of Attorney\",\"label\":\"Power of Attorney\",\"text\":\"Secure and reliable Power of Attorney services, prepared and executed in the UAE.\",\"value\":\"Secure and reliable Power of Attorney services, prepared and executed in the UAE.\",\"description\":\"Secure and reliable Power of Attorney services, prepared and executed in the UAE.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"05\",\"category\":\"05\",\"score\":\"\",\"image\":\"\",\"link\":\"\\/services\",\"icon\":\"\"},{\"title\":\"Estate & Succession Planning\",\"figure\":\"Estate & Succession Planning\",\"label\":\"Estate & Succession Planning\",\"text\":\"Wills, asset protection and succession planning built around peace of mind.\",\"value\":\"Wills, asset protection and succession planning built around peace of mind.\",\"description\":\"Wills, asset protection and succession planning built around peace of mind.\",\"subtitle\":\"\",\"developer\":\"\",\"badge\":\"06\",\"category\":\"06\",\"score\":\"\",\"image\":\"\",\"link\":\"\\/services\",\"icon\":\"\"}],\"images\":[{\"id\":\"serv-monogram\",\"url\":\"\\/fs.png\",\"alt\":\"FS Monogram Watermark\",\"caption\":\"FS Watermark & Monogram Asset (\\/fs.png)\"}],\"page_name\":\"Every service your investment in the UAE will ever need, under one advisory\",\"heading\":\"Every service your investment in the UAE will ever need, under one advisory\",\"secondaryButtonText\":\"EXPLORE OPPORTUNITIES\",\"secondaryButtonUrl\":\"\\/opportunities\",\"image\":\"\\/fs.png\"}', '2026-10-19 03:40:25', '2026-11-18 11:57:41'),
('serv-hero', 'core-services', 'text', 'ServicesHeroSection', 1, 1, '{\"sectionName\":\"1. Services Hero Section\",\"isVisible\":true,\"title\":\"COMPREHENSIVE SERVICES, BEYOND REAL ESTATE\",\"subtitle\":\"COMPREHENSIVE SERVICES\",\"body\":\"From advisory and management to legal and immigration support, our services are designed to protect your interests and simplify your journey across the UAE.\",\"buttonText\":\"BOOK STRATEGY SESSION\",\"buttonUrl\":\"\\/contact\",\"secondaryButtonText\":\"VIEW OUR SERVICES\",\"secondaryButtonUrl\":\"#services-list\",\"alignment\":\"left\",\"bgColor\":\"white\",\"images\":[{\"id\":\"serv-hero-img\",\"url\":\"\\/servicehero.png\",\"alt\":\"Luxury Architecture & Interior\",\"caption\":\"Services Hero Background (\\/servicehero.png)\"}],\"page_name\":\"COMPREHENSIVE SERVICES, BEYOND REAL ESTATE\",\"heading\":\"COMPREHENSIVE SERVICES, BEYOND REAL ESTATE\",\"image\":\"\\/servicehero.png\"}', '2026-10-19 03:40:25', '2026-11-18 11:57:41'),
('svc-golden-visa-content', 'service-golden-visa-1795069883', 'ServiceContentSection', 'serv-content', 1, 2, '{\"heading\":\"Overview & Strategic Methodology\",\"title\":\"Overview & Strategic Methodology\",\"subtitle\":\"IN-DEPTH ADVISORY SCOPE\",\"body\":\"\"}', '2026-11-19 06:31:23', '2026-11-19 06:31:23'),
('svc-golden-visa-faqs', 'service-golden-visa-1795069883', 'FaqSection', 'FaqSection', 1, 3, '{\"sectionName\":\"FAQs\",\"heading\":\"Frequently Asked Questions\",\"subtitle\":\"SERVICE INQUIRIES & DETAILS\",\"items\":[{\"question\":\"What does this advisory service encompass?\",\"answer\":\"Our service encompasses tailored strategic advisory, end-to-end documentation assistance, and direct representation with key authorities across Dubai and the UAE.\",\"title\":\"What does this advisory service encompass?\",\"text\":\"Our service encompasses tailored strategic advisory, end-to-end documentation assistance, and direct representation with key authorities across Dubai and the UAE.\"},{\"question\":\"How can I schedule a consultation with an FS Advisory partner?\",\"answer\":\"You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.\",\"title\":\"How can I schedule a consultation with an FS Advisory partner?\",\"text\":\"You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.\"}]}', '2026-11-19 06:31:23', '2026-11-19 06:31:23'),
('svc-golden-visa-hero', 'service-golden-visa-1795069883', 'ServiceHeroSection', 'serv-hero', 1, 1, '{\"heading\":\"Golden Visa\",\"title\":\"Golden Visa\",\"subtitle\":\"PREMIER ADVISORY DISCIPLINE\",\"body\":\"\",\"image\":\"\\/servicehero.png\",\"images\":[{\"url\":\"\\/servicehero.png\",\"alt\":\"Golden Visa\"}],\"buttonText\":\"BOOK STRATEGY SESSION\",\"buttonUrl\":\"#booking-modal\",\"secondaryButtonText\":\"EXPLORE SERVICES\",\"secondaryButtonUrl\":\"\\/services\"}', '2026-11-19 06:31:23', '2026-11-19 06:31:23');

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
('3n9Vs3sgUm2mmazLKR1WvT4pp0zfk2jtCNP19NSZ', NULL, '173.252.83.113', 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTXowZXhNcWUzY0hEUEhjSVlwNmNkYk04d3B3d0ozYWplM2lTTHpvZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZnNhZHZpc29yeS5hZS9yb2JvdHMudHh0IjtzOjU6InJvdXRlIjtzOjY6InJvYm90cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795405993),
('4iRRrnBl94AGu7gvYYt3hK00L30Qhou4kHb8I0E6', NULL, '57.141.20.29', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNUIxYmNGMzMySEJLdW5HRFlwYkdrMTVsSGp5U0VYcTNFQ0FJaGNUTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vZnNhZHZpc29yeS5hZS9pbnNpZ2h0cy91bmRlcnN0YW5kaW5nLXBheW1lbnQtcGxhbnMtaW4tZHViYWkiO3M6NToicm91dGUiO3M6MTM6Imluc2lnaHRzLnNob3ciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795407592),
('7XMQOdHG59GTa6FHRH0ono2dmsKFbdr2H6aaW5vz', NULL, '93.123.109.166', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRmxZS3Iyb0pFT2NqdkZHV01hWnVWcTEyc1BJaWdERWNNMTlHb1hUNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHBzOi8vZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795405704),
('7Z0SP6EeIv3tfDMiszLCCrHay39XWiFsHPq2Ejge', NULL, '173.252.82.32', 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR2tPTHhGZ0lzT2ZWUXh3Wm5lVXQ4NEhaNmdXRW1uelROSGV4OThiQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZnNhZHZpc29yeS5hZS9yb2JvdHMudHh0IjtzOjU6InJvdXRlIjtzOjY6InJvYm90cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795405993),
('8i4LweWsh5TDIYbHHp4DXVcGWZYLwCPc2xW1wqHs', NULL, '43.165.167.69', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidDJBZ1RaaFdEYVBKV2M1M2F3UldEVXYwaFU3NlNoQTE4VlpnOVVhWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHBzOi8vZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795404342),
('9FrXXKhRwPjKxWIZcChTrYSlTK1Aj2PEfsRSP6UV', NULL, '51.91.210.157', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU2pIVFAwNWx1TGJKYXBzN1BMa0k0RWdxUzJvVUo4Nk81MGhjcFl6UiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly93d3cuZnNhZHZpc29yeS5hZS5pcm1nLmFlIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795407844),
('ACM41SLHmBQvzpVrcksi7JVlIoiTqPlKEtHh5cca', NULL, '157.55.39.225', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiampTZVdBaTZmNjRralFQSnU0WGFLNmhOTXN1elJxU0xoR0RwTlp4WCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZnNhZHZpc29yeS5hZS9yb2JvdHMudHh0IjtzOjU6InJvdXRlIjtzOjY6InJvYm90cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795402278),
('AJtlZEMmYoHEM1HpIjvLEkSAydmsXB72hG1KoLAu', NULL, '57.141.20.43', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMkI5a1Mwbkl3NXh5cE1oOVNEYXgxNDNWaGM4Wm9aZXVSb2pFNDVrTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzQ6Imh0dHBzOi8vZnNhZHZpc29yeS5hZS9pbnNpZ2h0cy93aHktZmFtaWx5LWxpdmluZy1jb21tdW5pdGllcy1hcmUtaW4tZGVtYW5kIjtzOjU6InJvdXRlIjtzOjEzOiJpbnNpZ2h0cy5zaG93Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795407594),
('BQMhTG7NhrimUS0eeoILHcsK9ioZLpobw0uCaIAT', NULL, '45.138.12.16', 'Mozilla/5.0 (Kubuntu; Linux i686) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMUFWS1NNeGYyRlFMRmFBZXZIZG5JeEZMdGpCa3ZYOWNuRUdTUmhYbiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHBzOi8vZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795405142),
('Cb36I8NA8tCLqWkORocHpYxlHETzKTF7ej2IzHWp', NULL, '57.130.84.146', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid0xzazNNUnVmN1NDdnJ5bXRhdlRPdHpyQjR5NjNaTFJpOE1lQ1dReCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vcGFuZWwuZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795410425),
('CkL06Zj2upCN6L85kO9qVLycJOPYKICrwI3jH4ky', NULL, '57.141.20.81', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUllpcFBzMllQSXVyYVh2ejEyTUFjT1dpU3pYa1dScnlGbWdQTXhPciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njg6Imh0dHBzOi8vZnNhZHZpc29yeS5hZS9pbnNpZ2h0cy9kdWJhaS1yZWFsLWVzdGF0ZS1tYXJrZXQtb3V0bG9vay0yMDI0IjtzOjU6InJvdXRlIjtzOjEzOiJpbnNpZ2h0cy5zaG93Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795407589),
('FxeYhHJIJBYoGqWvFmUcuafKOttS8wgNLMpSREGL', NULL, '45.138.12.16', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZVd1bG05U0tpVDEzSmRvS213VWtoeHh5Tm14enlacUVsRk5RWUl1VSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHBzOi8vZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795405908),
('g0WL3moGEcn2FsZI4OaW0WoXAnjtuDuZzo6iuBnk', NULL, '93.123.109.166', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV1Z0ZnZCS0h6R1VQdmw3aXJ2d1p0U3ZLS0JGNndMdVZlMVFrM1BMViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vZnNhZHZpc29yeS5hZS93cC1qc29uIjtzOjU6InJvdXRlIjtzOjEyOiJwYWdlLmR5bmFtaWMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795405704),
('gpfyQ9NUOFAXstJOmAIzYjQBtA1C1tYtc7k4FTSp', NULL, '57.141.20.63', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ0k0ZldvUGRlNU85YTc2aTlXZndGeGI3NmxkQlJ6bnZxd0EzakZaRiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzI6Imh0dHBzOi8vZnNhZHZpc29yeS5hZS9pbnNpZ2h0cy92aWxsYS12cy1hcGFydG1lbnQtd2hpY2gtaXMtcmlnaHQtZm9yLXlvdSI7czo1OiJyb3V0ZSI7czoxMzoiaW5zaWdodHMuc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795407590),
('HGq6zANGIhPxsl20Y35bZ0jzJIAaxgyCraF9e8VR', NULL, '57.130.84.146', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVzh1V2p3NHBuWDNRVE16Y1VyMjFiVjNmalE5Q2taOGxXWndwUEphMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly9wYW5lbC5mc2Fkdmlzb3J5LmFlIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795410425),
('htJhmBie0D4KsJnSJhh8olS05HsGUTE4fjWQPuQa', NULL, '65.21.113.242', 'Mozilla/5.0 (compatible; AwarioBot/1.0; +https://awario.com/bots.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaUhUVm9TcVl2NHo2b0cyNmpCbjJDR3NjUDdjMGRzNUtmOEVaZmxIMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZnNhZHZpc29yeS5hZS9yb2JvdHMudHh0IjtzOjU6InJvdXRlIjtzOjY6InJvYm90cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795396603),
('I1IiAxccPpa66m9qAo8SKlX59DsN5kKzZRDSsror', NULL, '45.138.12.47', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Gecko/20100101 Firefox/121.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYmpyWHlhNW1TZms1QlhtbjJlR1h3RllvdE1xclViYzFIejR6cUlEVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHBzOi8vZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795411448),
('ikDmcv1G6aLvX5ai7dAvFppX9KHsL04LHDYI7M1r', NULL, '129.211.172.249', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY2lBTWQyZ2E1c0FCMk1MWjFTVWhJQ1l3YkJONVk2TFlEVUU1QnJFRCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHBzOi8vZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795398592),
('iQ6bctiRPahmztADJiyxb0ALWZ7CCUvX3a5GRLS1', NULL, '43.157.67.70', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQWNtd2FSMjlFM0NRQmhSMDhINHFhOFBTbzY5emZmUWM0aHJoT1VLbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHBzOi8vZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795411177),
('j7sWUPuP8AZHRQiazxL7MQUMT8bGIUPAiezG1a1x', NULL, '3.236.131.70', 'Mozilla/5.0 (Windows; U; Windows NT 6.1; en-US) AppleWebKit/533.20.25 (KHTML, like Gecko) Version/5.0.4 Safari/533.20.27', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidUViM3kxOW8wSDd5eUZvZFdzV2NpZEVFWkxvM1B4TEF0OEFCWUdzSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHBzOi8vZnNhZHZpc29yeS5hZS9reWMtZm9ybSI7czo1OiJyb3V0ZSI7czo4OiJreWMtZm9ybSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795405834),
('NqAU5UEsk0EYxMCSb9StvfYLmODoLDKGCZnIfEdj', NULL, '157.55.39.225', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNWJTeDFrZE15aTZjRkJUMjc0a0NpeDJmeDRNa0hiTEZKMUJhUXRNUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZnNhZHZpc29yeS5hZS9yb2JvdHMudHh0IjtzOjU6InJvdXRlIjtzOjY6InJvYm90cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795404087),
('Nx0xuy3qS3fyd7I92vBQqRmfglTQ68b92Vzn3tJJ', NULL, '43.159.143.190', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNVZTVXFlZVVoMFc5ZHJXYkJEYk02SFdxMHU3YXpVdVdZUXFtT1RKayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHBzOi8vZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795397042),
('NXeeXS403yFsb8fjASbQF3L23L2UI1vOOxYSxLaI', NULL, '49.51.72.76', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMnJRb0pIZTYwb2hKd21VTDJ3NkNKUzNvbDl5cU9MaW0xbVRCNWp2NSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHBzOi8vZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795403791),
('oMfILSthrJzynGJFIrJIpoDngIQl0greVtuqLwhp', NULL, '173.252.83.25', 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRHpWMDBabFJabTJKTHozMXBqNVRsbVJmSEd5RGpvRks5ajFmaVBrMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZnNhZHZpc29yeS5hZS9yb2JvdHMudHh0IjtzOjU6InJvdXRlIjtzOjY6InJvYm90cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795405992),
('PQJr8VRiGip03UNAMy9Hjfu7UYyUEpABM6bXSdx5', NULL, '104.168.71.107', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/144.0.7559.95 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUmxGS0hUWmpMSVgwTjg3N0tqU3VZVnlQcFc2dmExZjVHdjU2ZHpBRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vZnNhZHZpc29yeS5hZS5pcm1nLmFlIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795397927),
('Q8r3jou3APmqcxh8mcIhvFq8OoGt8XqXr2Zv4zUP', NULL, '43.157.22.109', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT2VCc2ZxdERxZGZHVmg0VnNpZENveXg5eHdiWGFJWXlIRll3b2ZkTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHBzOi8vZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795407661),
('r9GSbP5Gnnjcm3l8KkQtyCIH8lNwGdLI021leAMx', NULL, '197.188.42.92', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Safari/605.1.15', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidEU2WmFQUVhwcXhPMGFWeExmbWdRd1lYRXJPd041bnRkS0Q4RVBRQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHBzOi8vZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795407297),
('rmbEBq2IhdJoPL1MDlnCCyUy5VKyvglM3vaRzfOW', NULL, '51.91.210.157', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMGJtdUhoemF0eTBkaXF2TjQweXB0S01MRTFOa0pFbEp4Rmd3YURVSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vd3d3LmZzYWR2aXNvcnkuYWUuaXJtZy5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795407844),
('sHq3daNiqTTobOjWoRPQokDx944kkyzVwz0w14np', NULL, '43.135.182.43', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibXY5RmpBdFVwQmx6WWh0S1Iza3RMZmxJOWRzYUQweGU5RnREa0pTaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHBzOi8vZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795410622),
('VYPa6FSV0omGkseovvdRuHsy2dXypozbHrGVaJZh', NULL, '43.157.188.74', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMzMyZnZXcEJYaldJQ3Z5aGxGTHVnVklHWWplVVVCbldwQ3Zrd2lldiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHBzOi8vZnNhZHZpc29yeS5hZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795403220),
('w2vYLR1fpFTprMMVQ4ZunCR1hLw3GBxJ2bW1curE', NULL, '57.141.20.30', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia29ybFBGQVlaQk1kS2p1czBSS2pXdGxyVjRJamkzelYxS1JYdE5kMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vZnNhZHZpc29yeS5hZS9udWxsIjtzOjU6InJvdXRlIjtzOjEyOiJwYWdlLmR5bmFtaWMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795407521),
('XGvZmCIXfvsjGnq7Hfxca5DYKJAaeJplFs0R2LAg', NULL, '51.91.210.157', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaDFuandOcTA0NTRsUEJ1a1Y5Zk93d1p3NjhSTENPRzJmMER4b2FwMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDQ6Imh0dHBzOi8vd3d3LmZzYWR2aXNvcnkuYWUuaXJtZy5hZS9yb2JvdHMudHh0IjtzOjU6InJvdXRlIjtzOjY6InJvYm90cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795407844);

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
(1, 'search_engine_indexing', '\"0\"', '2026-10-20 00:31:31', '2026-11-04 00:13:30'),
(2, 'social_linkedin', '\"https:\\/\\/www.linkedin.com\\/company\\/fsrealestateadvisory\\/\"', '2026-11-04 07:15:59', '2026-11-04 07:15:59'),
(3, 'social_instagram', '\"https:\\/\\/www.instagram.com\\/fsrealestateadvisoryuae\\/\"', '2026-11-04 07:15:59', '2026-11-04 07:15:59'),
(4, 'social_facebook', '\"https:\\/\\/www.facebook.com\\/fsrealestateadvisory\"', '2026-11-04 07:15:59', '2026-11-04 07:15:59'),
(5, 'social_tiktok', '\"https:\\/\\/www.tiktok.com\\/@fsrealestateadvisory\"', '2026-11-04 07:15:59', '2026-11-04 07:15:59');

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
(1, 'Admin', 'admin@fsadvisory.ae', NULL, '$2y$12$Bq5WB33hAvaJXgbDfyZ5MOukc/a6MQSBfU849t587cskXweJz9pNe', '0UkIhsDc7v2AMnfJ0FRozuE8rzexQfsLwS2uuGa2m6LIhrnbgA6dNkRSURw2', '2026-10-19 03:40:25', '2026-10-25 06:04:42');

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
