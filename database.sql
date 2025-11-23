-- FILE: /database.sql
-- SplashUTM Database Schema
-- Compatible with MySQL 5.7+ and MariaDB 10.2+

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

--
-- Database: splashutm
--

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--

CREATE TABLE `tenants` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `domain` varchar(255) DEFAULT NULL,
  `status` enum('active','suspended','canceled') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `domain` (`domain`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenant_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('platform_admin','tenant_admin','marketer','read_only') NOT NULL DEFAULT 'marketer',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `tenant_id` (`tenant_id`),
  KEY `role` (`role`),
  KEY `status` (`status`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `billing_cycle` enum('monthly','yearly') NOT NULL DEFAULT 'monthly',
  `max_links` int(11) NOT NULL DEFAULT 100,
  `max_clicks_per_month` int(11) NOT NULL DEFAULT 10000,
  `max_custom_domains` int(11) NOT NULL DEFAULT 0,
  `max_users` int(11) NOT NULL DEFAULT 1,
  `features_json` text,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tenant_subscriptions`
--

CREATE TABLE `tenant_subscriptions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenant_id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `status` enum('trialing','active','past_due','canceled') NOT NULL DEFAULT 'trialing',
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `renewal_date` date DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `tenant_id` (`tenant_id`),
  KEY `plan_id` (`plan_id`),
  KEY `status` (`status`),
  CONSTRAINT `tenant_subscriptions_ibfk_1` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tenant_subscriptions_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tenant_usage`
--

CREATE TABLE `tenant_usage` (
  `tenant_id` int(11) NOT NULL,
  `links_count` int(11) NOT NULL DEFAULT 0,
  `clicks_this_month` int(11) NOT NULL DEFAULT 0,
  `api_calls_this_month` int(11) NOT NULL DEFAULT 0,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`tenant_id`),
  CONSTRAINT `tenant_usage_ibfk_1` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `campaigns`
--

CREATE TABLE `campaigns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenant_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `default_utm_source` varchar(255) DEFAULT NULL,
  `default_utm_medium` varchar(255) DEFAULT NULL,
  `default_utm_campaign` varchar(255) DEFAULT NULL,
  `default_utm_term` varchar(255) DEFAULT NULL,
  `default_utm_content` varchar(255) DEFAULT NULL,
  `created_by_user_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `tenant_id` (`tenant_id`),
  KEY `created_by_user_id` (`created_by_user_id`),
  CONSTRAINT `campaigns_ibfk_1` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `campaigns_ibfk_2` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `short_links`
--

CREATE TABLE `short_links` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenant_id` int(11) NOT NULL,
  `shortcode` varchar(20) NOT NULL,
  `destination_url` text NOT NULL,
  `campaign_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `tags_json` text,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `expires_at` datetime DEFAULT NULL,
  `max_clicks` int(11) DEFAULT NULL,
  `created_by_user_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `shortcode` (`shortcode`),
  KEY `tenant_id` (`tenant_id`),
  KEY `campaign_id` (`campaign_id`),
  KEY `created_by_user_id` (`created_by_user_id`),
  KEY `is_active` (`is_active`),
  KEY `tenant_campaign` (`tenant_id`, `campaign_id`),
  CONSTRAINT `short_links_ibfk_1` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `short_links_ibfk_2` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE SET NULL,
  CONSTRAINT `short_links_ibfk_3` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `custom_domains`
--

CREATE TABLE `custom_domains` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenant_id` int(11) NOT NULL,
  `domain` varchar(255) NOT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `domain` (`domain`),
  KEY `tenant_id` (`tenant_id`),
  CONSTRAINT `custom_domains_ibfk_1` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clicks`
--

CREATE TABLE `clicks` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `tenant_id` int(11) NOT NULL,
  `short_link_id` int(11) NOT NULL,
  `campaign_id` int(11) DEFAULT NULL,
  `clicked_at` datetime NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `referer` text,
  `device_type` enum('desktop','mobile','tablet','other') DEFAULT 'other',
  `os_name` varchar(100) DEFAULT NULL,
  `browser_name` varchar(100) DEFAULT NULL,
  `country_code` varchar(2) DEFAULT NULL,
  `city_name` varchar(255) DEFAULT NULL,
  `utm_source` varchar(255) DEFAULT NULL,
  `utm_medium` varchar(255) DEFAULT NULL,
  `utm_campaign` varchar(255) DEFAULT NULL,
  `utm_term` varchar(255) DEFAULT NULL,
  `utm_content` varchar(255) DEFAULT NULL,
  `is_unique` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `tenant_id` (`tenant_id`),
  KEY `short_link_id` (`short_link_id`),
  KEY `campaign_id` (`campaign_id`),
  KEY `clicked_at` (`clicked_at`),
  KEY `utm_source` (`utm_source`),
  KEY `utm_medium` (`utm_medium`),
  KEY `utm_campaign` (`utm_campaign`),
  KEY `device_type` (`device_type`),
  KEY `country_code` (`country_code`),
  KEY `tenant_campaign` (`tenant_id`, `campaign_id`),
  KEY `tenant_link` (`tenant_id`, `short_link_id`),
  CONSTRAINT `clicks_ibfk_1` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `clicks_ibfk_2` FOREIGN KEY (`short_link_id`) REFERENCES `short_links` (`id`) ON DELETE CASCADE,
  CONSTRAINT `clicks_ibfk_3` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `tenant_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `entity_type` varchar(50) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `description` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `tenant_id` (`tenant_id`),
  KEY `user_id` (`user_id`),
  KEY `entity_type` (`entity_type`, `entity_id`),
  KEY `action` (`action`),
  KEY `created_at` (`created_at`),
  CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `activity_logs_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tenant_api_keys`
--

CREATE TABLE `tenant_api_keys` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenant_id` int(11) NOT NULL,
  `api_key` varchar(255) NOT NULL,
  `label` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_key` (`api_key`),
  KEY `tenant_id` (`tenant_id`),
  KEY `is_active` (`is_active`),
  CONSTRAINT `tenant_api_keys_ibfk_1` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- SEED DATA
-- --------------------------------------------------------

--
-- Insert sample plans
--

INSERT INTO `plans` (`id`, `name`, `price`, `billing_cycle`, `max_links`, `max_clicks_per_month`, `max_custom_domains`, `max_users`, `features_json`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Free', 0.00, 'monthly', 10, 1000, 0, 1, '{"api_access": false, "export_csv": false, "white_label": false}', 1, UTC_TIMESTAMP(), UTC_TIMESTAMP()),
(2, 'Starter', 9.99, 'monthly', 100, 10000, 1, 3, '{"api_access": true, "export_csv": true, "white_label": false}', 1, UTC_TIMESTAMP(), UTC_TIMESTAMP()),
(3, 'Professional', 29.99, 'monthly', 1000, 100000, 5, 10, '{"api_access": true, "export_csv": true, "white_label": true}', 1, UTC_TIMESTAMP(), UTC_TIMESTAMP()),
(4, 'Enterprise', 99.99, 'monthly', 10000, 1000000, 20, 50, '{"api_access": true, "export_csv": true, "white_label": true}', 1, UTC_TIMESTAMP(), UTC_TIMESTAMP());

--
-- Insert demo tenant
--

INSERT INTO `tenants` (`id`, `name`, `domain`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Demo Company', 'demo.splashutm.test', 'active', UTC_TIMESTAMP(), UTC_TIMESTAMP());

--
-- Insert platform admin user
-- Password: admin123
--

INSERT INTO `users` (`id`, `tenant_id`, `name`, `email`, `password_hash`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Platform Admin', 'admin@splashutm.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'platform_admin', 'active', UTC_TIMESTAMP(), UTC_TIMESTAMP());

--
-- Insert demo tenant users
-- Password for all: password123
--

INSERT INTO `users` (`id`, `tenant_id`, `name`, `email`, `password_hash`, `role`, `status`, `created_at`, `updated_at`) VALUES
(2, 1, 'Demo Admin', 'demo-admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'tenant_admin', 'active', UTC_TIMESTAMP(), UTC_TIMESTAMP()),
(3, 1, 'Demo Marketer', 'demo-marketer@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'marketer', 'active', UTC_TIMESTAMP(), UTC_TIMESTAMP()),
(4, 1, 'Demo Viewer', 'demo-viewer@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'read_only', 'active', UTC_TIMESTAMP(), UTC_TIMESTAMP());

--
-- Insert demo subscription
--

INSERT INTO `tenant_subscriptions` (`id`, `tenant_id`, `plan_id`, `status`, `start_date`, `end_date`, `renewal_date`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'active', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 YEAR), DATE_ADD(CURDATE(), INTERVAL 1 MONTH), UTC_TIMESTAMP(), UTC_TIMESTAMP());

--
-- Insert demo usage
--

INSERT INTO `tenant_usage` (`tenant_id`, `links_count`, `clicks_this_month`, `api_calls_this_month`, `updated_at`) VALUES
(1, 0, 0, 0, UTC_TIMESTAMP());

--
-- Insert demo campaigns
--

INSERT INTO `campaigns` (`id`, `tenant_id`, `name`, `description`, `default_utm_source`, `default_utm_medium`, `default_utm_campaign`, `default_utm_term`, `default_utm_content`, `created_by_user_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'Google Ads', 'Google Ads campaigns', 'google', 'cpc', 'summer_sale', NULL, NULL, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP()),
(2, 1, 'Facebook Ads', 'Facebook advertising campaigns', 'facebook', 'cpc', 'summer_sale', NULL, NULL, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP()),
(3, 1, 'Email Newsletter', 'Monthly email newsletter', 'newsletter', 'email', 'monthly_update', NULL, NULL, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP()),
(4, 1, 'Twitter Organic', 'Organic Twitter posts', 'twitter', 'social', 'product_launch', NULL, NULL, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP());

--
-- Insert demo short links
--

INSERT INTO `short_links` (`id`, `tenant_id`, `shortcode`, `destination_url`, `campaign_id`, `title`, `tags_json`, `is_active`, `expires_at`, `max_clicks`, `created_by_user_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'abc123', 'https://example.com/landing?utm_source=google&utm_medium=cpc&utm_campaign=summer_sale', 1, 'Google Summer Sale Landing', '[]', 1, NULL, NULL, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP()),
(2, 1, 'xyz789', 'https://example.com/product?utm_source=facebook&utm_medium=cpc&utm_campaign=summer_sale', 2, 'Facebook Product Page', '[]', 1, NULL, NULL, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP()),
(3, 1, 'qwe456', 'https://example.com/blog?utm_source=newsletter&utm_medium=email&utm_campaign=monthly_update', 3, 'Newsletter Blog Link', '[]', 1, NULL, NULL, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP()),
(4, 1, 'rty678', 'https://example.com/new-feature?utm_source=twitter&utm_medium=social&utm_campaign=product_launch', 4, 'Twitter Product Launch', '[]', 1, NULL, NULL, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP());

--
-- Update tenant usage
--

UPDATE `tenant_usage` SET `links_count` = 4 WHERE `tenant_id` = 1;

--
-- Insert demo clicks
--

INSERT INTO `clicks` (`tenant_id`, `short_link_id`, `campaign_id`, `clicked_at`, `ip_address`, `user_agent`, `referer`, `device_type`, `os_name`, `browser_name`, `country_code`, `city_name`, `utm_source`, `utm_medium`, `utm_campaign`, `utm_term`, `utm_content`, `is_unique`, `created_at`) VALUES
(1, 1, 1, DATE_SUB(UTC_TIMESTAMP(), INTERVAL 5 DAY), '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/91.0', 'https://google.com', 'desktop', 'Windows 10', 'Chrome', 'US', 'New York', 'google', 'cpc', 'summer_sale', NULL, NULL, 1, DATE_SUB(UTC_TIMESTAMP(), INTERVAL 5 DAY)),
(1, 1, 1, DATE_SUB(UTC_TIMESTAMP(), INTERVAL 4 DAY), '10.0.0.50', 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_6 like Mac OS X) Safari', 'https://google.com', 'mobile', 'iOS', 'Safari', 'GB', 'London', 'google', 'cpc', 'summer_sale', NULL, NULL, 1, DATE_SUB(UTC_TIMESTAMP(), INTERVAL 4 DAY)),
(1, 2, 2, DATE_SUB(UTC_TIMESTAMP(), INTERVAL 3 DAY), '172.16.0.10', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Safari', 'https://facebook.com', 'desktop', 'macOS', 'Safari', 'DE', 'Berlin', 'facebook', 'cpc', 'summer_sale', NULL, NULL, 1, DATE_SUB(UTC_TIMESTAMP(), INTERVAL 3 DAY)),
(1, 2, 2, DATE_SUB(UTC_TIMESTAMP(), INTERVAL 2 DAY), '192.168.1.101', 'Mozilla/5.0 (Android 11; Mobile) Chrome/91.0', 'https://facebook.com', 'mobile', 'Android', 'Chrome', 'FR', 'Paris', 'facebook', 'cpc', 'summer_sale', NULL, NULL, 1, DATE_SUB(UTC_TIMESTAMP(), INTERVAL 2 DAY)),
(1, 3, 3, DATE_SUB(UTC_TIMESTAMP(), INTERVAL 1 DAY), '10.0.0.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Firefox/89.0', NULL, 'desktop', 'Windows 10', 'Firefox', 'CA', 'Toronto', 'newsletter', 'email', 'monthly_update', NULL, NULL, 1, DATE_SUB(UTC_TIMESTAMP(), INTERVAL 1 DAY)),
(1, 4, 4, UTC_TIMESTAMP(), '192.168.1.102', 'Mozilla/5.0 (iPad; CPU OS 14_6 like Mac OS X) Safari', 'https://twitter.com', 'tablet', 'iOS', 'Safari', 'US', 'New York', 'twitter', 'social', 'product_launch', NULL, NULL, 1, UTC_TIMESTAMP());

--
-- Update tenant usage with clicks
--

UPDATE `tenant_usage` SET `clicks_this_month` = 6 WHERE `tenant_id` = 1;

--
-- Insert demo API key
--

INSERT INTO `tenant_api_keys` (`tenant_id`, `api_key`, `label`, `is_active`, `created_at`) VALUES
(1, 'sk_demo_1234567890abcdef1234567890abcdef1234567890abcdef1234567890abcdef', 'Demo API Key', 1, UTC_TIMESTAMP());

-- --------------------------------------------------------

COMMIT;
