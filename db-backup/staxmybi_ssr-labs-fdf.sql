-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 28, 2026 at 12:22 AM
-- Server version: 8.0.46
-- PHP Version: 8.4.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `staxmybi_ssr-labs-fdf`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `central_languages`
--

CREATE TABLE `central_languages` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `locale` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `flag` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `is_rtl` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `central_languages`
--

INSERT INTO `central_languages` (`id`, `name`, `locale`, `flag`, `is_active`, `is_default`, `is_rtl`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'English', 'en', 'gb.svg', 1, 1, 0, 1, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(2, 'French', 'fr', 'fr.svg', 1, 0, 0, 2, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(3, 'Arabic', 'ar', 'sa.svg', 1, 0, 1, 3, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(4, 'Spanish', 'es', 'es.svg', 1, 0, 0, 4, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(5, 'Hindi', 'hi', 'in.svg', 1, 0, 0, 5, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(6, 'Bengali', 'bn', 'bd.svg', 1, 0, 0, 6, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(7, 'Turkish', 'tr', 'tr.svg', 1, 0, 0, 7, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(8, 'German', 'de', 'de.svg', 1, 0, 0, 8, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(9, 'Portuguese', 'pt', 'pt.svg', 1, 0, 0, 9, '2026-04-26 02:26:36', '2026-04-26 02:26:36');

-- --------------------------------------------------------

--
-- Table structure for table `central_password_resets`
--

CREATE TABLE `central_password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `central_users`
--

CREATE TABLE `central_users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'super_admin',
  `permissions` json DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `central_users`
--

INSERT INTO `central_users` (`id`, `name`, `email`, `avatar`, `role`, `permissions`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'SSR Labs', 'shubhamrathour@zohomail.in', 'images/super/avatars/avatar_1_1777190452.png', 'super_admin', NULL, '$2y$10$yAmlA3NXaVyVIZDYqZvJb.9Ei5SQp2LUbHPUTi.KwMXPXc47VKAdS', 'WYCXoCGYZCATqSCtyyIKAsJLlpMs3wmNEcwfhEoHcpNORUvMYmOfE5crzLyc', '2026-04-26 02:26:36', '2026-04-26 02:30:52');

-- --------------------------------------------------------

--
-- Table structure for table `custom_domains`
--

CREATE TABLE `custom_domains` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `domain` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `verification_token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `verified_at` timestamp NULL DEFAULT NULL,
  `last_check_at` timestamp NULL DEFAULT NULL,
  `last_check_error` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ssl_status` enum('pending','active','failed','unknown') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `domains`
--

CREATE TABLE `domains` (
  `id` int UNSIGNED NOT NULL,
  `domain` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tenant_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_templates`
--

CREATE TABLE `email_templates` (
  `id` bigint UNSIGNED NOT NULL,
  `trigger_key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body_html` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_templates`
--

INSERT INTO `email_templates` (`id`, `trigger_key`, `name`, `subject`, `body_html`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'subscription_expired', 'Subscription Expired', 'Your {{plan_name}} subscription has expired', '<!DOCTYPE html>\r\n<html lang=\"en\">\r\n<head>\r\n<meta charset=\"UTF-8\">\r\n<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n<title>Email</title>\r\n</head>\r\n<body style=\"margin:0; padding:0; background-color:#f4f6f9; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif;\">\r\n<table role=\"presentation\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"background-color:#f4f6f9;\">\r\n<tr><td align=\"center\" style=\"padding:40px 20px;\">\r\n<table role=\"presentation\" width=\"600\" cellpadding=\"0\" cellspacing=\"0\" style=\"background:#ffffff; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,0.08); overflow:hidden;\">\r\n\r\n<!-- Header -->\r\n<tr>\r\n<td style=\"background:#ef4444; padding:32px 40px; text-align:center;\">\r\n<h1 style=\"margin:0; color:#ffffff; font-size:22px; font-weight:700;\">{{app_name}}</h1>\r\n</td>\r\n</tr>\r\n\r\n<!-- Body -->\r\n<tr>\r\n<td style=\"padding:40px;\">\r\n<h2 style=\"margin:0 0 16px; font-size:20px; color:#1e293b;\">Subscription Expired</h2>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nHi <strong>{{user_name}}</strong>,\r\n</p>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nYour <strong>{{plan_name}}</strong> subscription expired on <strong>{{expiry_date}}</strong>. Some features may be restricted until you renew your plan.\r\n</p>\r\n<p style=\"margin:0 0 24px; font-size:15px; color:#475569; line-height:1.6;\">\r\nTo continue enjoying full access, please renew your subscription as soon as possible.\r\n</p>\r\n<table role=\"presentation\" cellpadding=\"0\" cellspacing=\"0\">\r\n<tr>\r\n<td style=\"border-radius:8px; background:#6366f1;\">\r\n<a href=\"{{app_url}}/app/billing/change-plan\" style=\"display:inline-block; padding:14px 32px; color:#ffffff; text-decoration:none; font-weight:600; font-size:15px;\">Renew Subscription</a>\r\n</td>\r\n</tr>\r\n</table>\r\n</td>\r\n</tr>\r\n\r\n<!-- Footer -->\r\n<tr>\r\n<td style=\"padding:24px 40px; background:#f8fafc; border-top:1px solid #e2e8f0; text-align:center;\">\r\n<p style=\"margin:0; font-size:13px; color:#94a3b8;\">This email was sent by <a href=\"{{app_url}}\" style=\"color:#ef4444; text-decoration:none;\">{{app_name}}</a></p>\r\n</td>\r\n</tr>\r\n\r\n</table>\r\n</td></tr>\r\n</table>\r\n</body>\r\n</html>', 1, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(2, 'expiring_soon', 'Subscription Expiring Soon', 'Your {{plan_name}} subscription expires on {{expiry_date}}', '<!DOCTYPE html>\r\n<html lang=\"en\">\r\n<head>\r\n<meta charset=\"UTF-8\">\r\n<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n<title>Email</title>\r\n</head>\r\n<body style=\"margin:0; padding:0; background-color:#f4f6f9; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif;\">\r\n<table role=\"presentation\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"background-color:#f4f6f9;\">\r\n<tr><td align=\"center\" style=\"padding:40px 20px;\">\r\n<table role=\"presentation\" width=\"600\" cellpadding=\"0\" cellspacing=\"0\" style=\"background:#ffffff; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,0.08); overflow:hidden;\">\r\n\r\n<!-- Header -->\r\n<tr>\r\n<td style=\"background:#f59e0b; padding:32px 40px; text-align:center;\">\r\n<h1 style=\"margin:0; color:#ffffff; font-size:22px; font-weight:700;\">{{app_name}}</h1>\r\n</td>\r\n</tr>\r\n\r\n<!-- Body -->\r\n<tr>\r\n<td style=\"padding:40px;\">\r\n<h2 style=\"margin:0 0 16px; font-size:20px; color:#1e293b;\">Subscription Expiring Soon</h2>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nHi <strong>{{user_name}}</strong>,\r\n</p>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nYour <strong>{{plan_name}}</strong> subscription will expire on <strong>{{expiry_date}}</strong>. Please renew before that date to avoid any interruption in service.\r\n</p>\r\n<p style=\"margin:0 0 24px; font-size:15px; color:#475569; line-height:1.6;\">\r\nRenewing is quick and easy — just click the button below.\r\n</p>\r\n<table role=\"presentation\" cellpadding=\"0\" cellspacing=\"0\">\r\n<tr>\r\n<td style=\"border-radius:8px; background:#6366f1;\">\r\n<a href=\"{{app_url}}/app/billing/change-plan\" style=\"display:inline-block; padding:14px 32px; color:#ffffff; text-decoration:none; font-weight:600; font-size:15px;\">Renew Now</a>\r\n</td>\r\n</tr>\r\n</table>\r\n</td>\r\n</tr>\r\n\r\n<!-- Footer -->\r\n<tr>\r\n<td style=\"padding:24px 40px; background:#f8fafc; border-top:1px solid #e2e8f0; text-align:center;\">\r\n<p style=\"margin:0; font-size:13px; color:#94a3b8;\">This email was sent by <a href=\"{{app_url}}\" style=\"color:#f59e0b; text-decoration:none;\">{{app_name}}</a></p>\r\n</td>\r\n</tr>\r\n\r\n</table>\r\n</td></tr>\r\n</table>\r\n</body>\r\n</html>', 1, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(3, 'payment_success', 'Payment Successful', 'Payment of {{amount}} received — {{plan_name}} plan', '<!DOCTYPE html>\r\n<html lang=\"en\">\r\n<head>\r\n<meta charset=\"UTF-8\">\r\n<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n<title>Email</title>\r\n</head>\r\n<body style=\"margin:0; padding:0; background-color:#f4f6f9; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif;\">\r\n<table role=\"presentation\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"background-color:#f4f6f9;\">\r\n<tr><td align=\"center\" style=\"padding:40px 20px;\">\r\n<table role=\"presentation\" width=\"600\" cellpadding=\"0\" cellspacing=\"0\" style=\"background:#ffffff; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,0.08); overflow:hidden;\">\r\n\r\n<!-- Header -->\r\n<tr>\r\n<td style=\"background:#10b981; padding:32px 40px; text-align:center;\">\r\n<h1 style=\"margin:0; color:#ffffff; font-size:22px; font-weight:700;\">{{app_name}}</h1>\r\n</td>\r\n</tr>\r\n\r\n<!-- Body -->\r\n<tr>\r\n<td style=\"padding:40px;\">\r\n<h2 style=\"margin:0 0 16px; font-size:20px; color:#1e293b;\">Payment Received</h2>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nHi <strong>{{user_name}}</strong>,\r\n</p>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nWe\'ve received your payment of <strong>{{amount}}</strong> for the <strong>{{plan_name}}</strong> plan. Your subscription is active until <strong>{{expiry_date}}</strong>.\r\n</p>\r\n<p style=\"margin:0 0 24px; font-size:15px; color:#475569; line-height:1.6;\">\r\nThank you for your continued support!\r\n</p>\r\n<table role=\"presentation\" cellpadding=\"0\" cellspacing=\"0\">\r\n<tr>\r\n<td style=\"border-radius:8px; background:#10b981;\">\r\n<a href=\"{{app_url}}/app/billing/current-plan\" style=\"display:inline-block; padding:14px 32px; color:#ffffff; text-decoration:none; font-weight:600; font-size:15px;\">View Subscription</a>\r\n</td>\r\n</tr>\r\n</table>\r\n</td>\r\n</tr>\r\n\r\n<!-- Footer -->\r\n<tr>\r\n<td style=\"padding:24px 40px; background:#f8fafc; border-top:1px solid #e2e8f0; text-align:center;\">\r\n<p style=\"margin:0; font-size:13px; color:#94a3b8;\">This email was sent by <a href=\"{{app_url}}\" style=\"color:#10b981; text-decoration:none;\">{{app_name}}</a></p>\r\n</td>\r\n</tr>\r\n\r\n</table>\r\n</td></tr>\r\n</table>\r\n</body>\r\n</html>', 1, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(4, 'payment_failed', 'Payment Failed', 'Payment failed for your {{plan_name}} subscription', '<!DOCTYPE html>\r\n<html lang=\"en\">\r\n<head>\r\n<meta charset=\"UTF-8\">\r\n<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n<title>Email</title>\r\n</head>\r\n<body style=\"margin:0; padding:0; background-color:#f4f6f9; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif;\">\r\n<table role=\"presentation\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"background-color:#f4f6f9;\">\r\n<tr><td align=\"center\" style=\"padding:40px 20px;\">\r\n<table role=\"presentation\" width=\"600\" cellpadding=\"0\" cellspacing=\"0\" style=\"background:#ffffff; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,0.08); overflow:hidden;\">\r\n\r\n<!-- Header -->\r\n<tr>\r\n<td style=\"background:#ef4444; padding:32px 40px; text-align:center;\">\r\n<h1 style=\"margin:0; color:#ffffff; font-size:22px; font-weight:700;\">{{app_name}}</h1>\r\n</td>\r\n</tr>\r\n\r\n<!-- Body -->\r\n<tr>\r\n<td style=\"padding:40px;\">\r\n<h2 style=\"margin:0 0 16px; font-size:20px; color:#1e293b;\">Payment Failed</h2>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nHi <strong>{{user_name}}</strong>,\r\n</p>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nWe were unable to process your payment of <strong>{{amount}}</strong> for the <strong>{{plan_name}}</strong> plan. Your subscription may be affected if payment is not completed.\r\n</p>\r\n<p style=\"margin:0 0 24px; font-size:15px; color:#475569; line-height:1.6;\">\r\nPlease check your payment method and try again. If the issue persists, contact our support team.\r\n</p>\r\n<table role=\"presentation\" cellpadding=\"0\" cellspacing=\"0\">\r\n<tr>\r\n<td style=\"border-radius:8px; background:#ef4444;\">\r\n<a href=\"{{app_url}}/app/billing/history\" style=\"display:inline-block; padding:14px 32px; color:#ffffff; text-decoration:none; font-weight:600; font-size:15px;\">Retry Payment</a>\r\n</td>\r\n</tr>\r\n</table>\r\n</td>\r\n</tr>\r\n\r\n<!-- Footer -->\r\n<tr>\r\n<td style=\"padding:24px 40px; background:#f8fafc; border-top:1px solid #e2e8f0; text-align:center;\">\r\n<p style=\"margin:0; font-size:13px; color:#94a3b8;\">This email was sent by <a href=\"{{app_url}}\" style=\"color:#ef4444; text-decoration:none;\">{{app_name}}</a></p>\r\n</td>\r\n</tr>\r\n\r\n</table>\r\n</td></tr>\r\n</table>\r\n</body>\r\n</html>', 1, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(5, 'plan_ended', 'Plan Has Ended', 'Your {{plan_name}} plan has ended — resubscribe to continue', '<!DOCTYPE html>\r\n<html lang=\"en\">\r\n<head>\r\n<meta charset=\"UTF-8\">\r\n<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n<title>Email</title>\r\n</head>\r\n<body style=\"margin:0; padding:0; background-color:#f4f6f9; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif;\">\r\n<table role=\"presentation\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"background-color:#f4f6f9;\">\r\n<tr><td align=\"center\" style=\"padding:40px 20px;\">\r\n<table role=\"presentation\" width=\"600\" cellpadding=\"0\" cellspacing=\"0\" style=\"background:#ffffff; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,0.08); overflow:hidden;\">\r\n\r\n<!-- Header -->\r\n<tr>\r\n<td style=\"background:#6366f1; padding:32px 40px; text-align:center;\">\r\n<h1 style=\"margin:0; color:#ffffff; font-size:22px; font-weight:700;\">{{app_name}}</h1>\r\n</td>\r\n</tr>\r\n\r\n<!-- Body -->\r\n<tr>\r\n<td style=\"padding:40px;\">\r\n<h2 style=\"margin:0 0 16px; font-size:20px; color:#1e293b;\">Your Plan Has Ended</h2>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nHi <strong>{{user_name}}</strong>,\r\n</p>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nYour <strong>{{plan_name}}</strong> subscription ended on <strong>{{expiry_date}}</strong> following your cancellation. Your access to premium features has now been revoked.\r\n</p>\r\n<p style=\"margin:0 0 24px; font-size:15px; color:#475569; line-height:1.6;\">\r\nWe\'d love to have you back! Resubscribe anytime to regain full access to all features and continue managing your business seamlessly.\r\n</p>\r\n<table role=\"presentation\" cellpadding=\"0\" cellspacing=\"0\">\r\n<tr>\r\n<td style=\"border-radius:8px; background:#6366f1;\">\r\n<a href=\"{{resubscribe_url}}\" style=\"display:inline-block; padding:14px 32px; color:#ffffff; text-decoration:none; font-weight:600; font-size:15px;\">Resubscribe Now</a>\r\n</td>\r\n</tr>\r\n</table>\r\n</td>\r\n</tr>\r\n\r\n<!-- Footer -->\r\n<tr>\r\n<td style=\"padding:24px 40px; background:#f8fafc; border-top:1px solid #e2e8f0; text-align:center;\">\r\n<p style=\"margin:0; font-size:13px; color:#94a3b8;\">This email was sent by <a href=\"{{app_url}}\" style=\"color:#6366f1; text-decoration:none;\">{{app_name}}</a></p>\r\n</td>\r\n</tr>\r\n\r\n</table>\r\n</td></tr>\r\n</table>\r\n</body>\r\n</html>', 1, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(6, 'tenant_pending', 'Tenant Pending Approval', 'New Tenant Pending Approval: {{user_name}}', '<!DOCTYPE html>\r\n<html lang=\"en\">\r\n<head>\r\n<meta charset=\"UTF-8\">\r\n<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n<title>Email</title>\r\n</head>\r\n<body style=\"margin:0; padding:0; background-color:#f4f6f9; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif;\">\r\n<table role=\"presentation\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"background-color:#f4f6f9;\">\r\n<tr><td align=\"center\" style=\"padding:40px 20px;\">\r\n<table role=\"presentation\" width=\"600\" cellpadding=\"0\" cellspacing=\"0\" style=\"background:#ffffff; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,0.08); overflow:hidden;\">\r\n\r\n<!-- Header -->\r\n<tr>\r\n<td style=\"background:#6366f1; padding:32px 40px; text-align:center;\">\r\n<h1 style=\"margin:0; color:#ffffff; font-size:22px; font-weight:700;\">{{app_name}}</h1>\r\n</td>\r\n</tr>\r\n\r\n<!-- Body -->\r\n<tr>\r\n<td style=\"padding:40px;\">\r\n<h2 style=\"margin:0 0 16px; font-size:20px; color:#1e293b;\">New Tenant Pending Approval</h2>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nA new tenant has registered and is waiting for your approval.\r\n</p>\r\n<table role=\"presentation\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" style=\"margin-bottom:24px;\">\r\n<tr>\r\n<td style=\"padding:12px 16px; background:#f8fafc; border-radius:8px; border:1px solid #e2e8f0;\">\r\n<table role=\"presentation\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n<tr><td style=\"padding:4px 0; font-size:14px; color:#64748b; width:120px;\">Company:</td><td style=\"padding:4px 0; font-size:14px; color:#1e293b; font-weight:600;\">{{user_name}}</td></tr>\r\n<tr><td style=\"padding:4px 0; font-size:14px; color:#64748b;\">Subdomain:</td><td style=\"padding:4px 0; font-size:14px; color:#1e293b; font-weight:600;\">{{subdomain}}</td></tr>\r\n<tr><td style=\"padding:4px 0; font-size:14px; color:#64748b;\">Email:</td><td style=\"padding:4px 0; font-size:14px; color:#1e293b; font-weight:600;\">{{user_email}}</td></tr>\r\n<tr><td style=\"padding:4px 0; font-size:14px; color:#64748b;\">Registered:</td><td style=\"padding:4px 0; font-size:14px; color:#1e293b; font-weight:600;\">{{registered_at}}</td></tr>\r\n</table>\r\n</td>\r\n</tr>\r\n</table>\r\n<p style=\"margin:0 0 24px; font-size:15px; color:#475569; line-height:1.6;\">\r\nPlease review this registration and approve or reject it from the admin dashboard.\r\n</p>\r\n<table role=\"presentation\" cellpadding=\"0\" cellspacing=\"0\">\r\n<tr>\r\n<td style=\"border-radius:8px; background:#6366f1;\">\r\n<a href=\"{{app_url}}/super/dashboard\" style=\"display:inline-block; padding:14px 32px; color:#ffffff; text-decoration:none; font-weight:600; font-size:15px;\">Go to Dashboard</a>\r\n</td>\r\n</tr>\r\n</table>\r\n</td>\r\n</tr>\r\n\r\n<!-- Footer -->\r\n<tr>\r\n<td style=\"padding:24px 40px; background:#f8fafc; border-top:1px solid #e2e8f0; text-align:center;\">\r\n<p style=\"margin:0; font-size:13px; color:#94a3b8;\">This email was sent by <a href=\"{{app_url}}\" style=\"color:#6366f1; text-decoration:none;\">{{app_name}}</a></p>\r\n</td>\r\n</tr>\r\n\r\n</table>\r\n</td></tr>\r\n</table>\r\n</body>\r\n</html>', 1, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(7, 'tenant_under_review', 'Account Under Review', 'Your account is under review — {{app_name}}', '<!DOCTYPE html>\r\n<html lang=\"en\">\r\n<head>\r\n<meta charset=\"UTF-8\">\r\n<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n<title>Email</title>\r\n</head>\r\n<body style=\"margin:0; padding:0; background-color:#f4f6f9; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif;\">\r\n<table role=\"presentation\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"background-color:#f4f6f9;\">\r\n<tr><td align=\"center\" style=\"padding:40px 20px;\">\r\n<table role=\"presentation\" width=\"600\" cellpadding=\"0\" cellspacing=\"0\" style=\"background:#ffffff; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,0.08); overflow:hidden;\">\r\n\r\n<!-- Header -->\r\n<tr>\r\n<td style=\"background:#f59e0b; padding:32px 40px; text-align:center;\">\r\n<h1 style=\"margin:0; color:#ffffff; font-size:22px; font-weight:700;\">{{app_name}}</h1>\r\n</td>\r\n</tr>\r\n\r\n<!-- Body -->\r\n<tr>\r\n<td style=\"padding:40px;\">\r\n<h2 style=\"margin:0 0 16px; font-size:20px; color:#1e293b;\">Account Under Review</h2>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nHi <strong>{{user_name}}</strong>,\r\n</p>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nThank you for registering with <strong>{{app_name}}</strong>! Your account is currently being reviewed by our team.\r\n</p>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nThis process usually takes a short time. You will receive another email once your account has been approved and your workspace is ready.\r\n</p>\r\n<p style=\"margin:0 0 24px; font-size:15px; color:#475569; line-height:1.6;\">\r\nIf you have any questions, feel free to contact us.\r\n</p>\r\n<table role=\"presentation\" cellpadding=\"0\" cellspacing=\"0\">\r\n<tr>\r\n<td style=\"border-radius:8px; background:#f59e0b;\">\r\n<a href=\"{{app_url}}\" style=\"display:inline-block; padding:14px 32px; color:#ffffff; text-decoration:none; font-weight:600; font-size:15px;\">Visit {{app_name}}</a>\r\n</td>\r\n</tr>\r\n</table>\r\n</td>\r\n</tr>\r\n\r\n<!-- Footer -->\r\n<tr>\r\n<td style=\"padding:24px 40px; background:#f8fafc; border-top:1px solid #e2e8f0; text-align:center;\">\r\n<p style=\"margin:0; font-size:13px; color:#94a3b8;\">This email was sent by <a href=\"{{app_url}}\" style=\"color:#f59e0b; text-decoration:none;\">{{app_name}}</a></p>\r\n</td>\r\n</tr>\r\n\r\n</table>\r\n</td></tr>\r\n</table>\r\n</body>\r\n</html>', 1, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(8, 'tenant_approved', 'Tenant Approved', 'Your workspace is ready — {{app_name}}', '<!DOCTYPE html>\r\n<html lang=\"en\">\r\n<head>\r\n<meta charset=\"UTF-8\">\r\n<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n<title>Email</title>\r\n</head>\r\n<body style=\"margin:0; padding:0; background-color:#f4f6f9; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif;\">\r\n<table role=\"presentation\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"background-color:#f4f6f9;\">\r\n<tr><td align=\"center\" style=\"padding:40px 20px;\">\r\n<table role=\"presentation\" width=\"600\" cellpadding=\"0\" cellspacing=\"0\" style=\"background:#ffffff; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,0.08); overflow:hidden;\">\r\n\r\n<!-- Header -->\r\n<tr>\r\n<td style=\"background:#10b981; padding:32px 40px; text-align:center;\">\r\n<h1 style=\"margin:0; color:#ffffff; font-size:22px; font-weight:700;\">{{app_name}}</h1>\r\n</td>\r\n</tr>\r\n\r\n<!-- Body -->\r\n<tr>\r\n<td style=\"padding:40px;\">\r\n<h2 style=\"margin:0 0 16px; font-size:20px; color:#1e293b;\">Your Workspace is Ready!</h2>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nHi <strong>{{user_name}}</strong>,\r\n</p>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nGreat news! Your account has been approved and your workspace is now ready to use.\r\n</p>\r\n<table role=\"presentation\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" style=\"margin-bottom:24px;\">\r\n<tr>\r\n<td style=\"padding:12px 16px; background:#f0fdf4; border-radius:8px; border:1px solid #bbf7d0;\">\r\n<table role=\"presentation\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n<tr><td style=\"padding:4px 0; font-size:14px; color:#64748b; width:120px;\">Workspace:</td><td style=\"padding:4px 0; font-size:14px; color:#1e293b; font-weight:600;\"><a href=\"{{tenant_url}}\" style=\"color:#10b981; text-decoration:none;\">{{tenant_url}}</a></td></tr>\r\n<tr><td style=\"padding:4px 0; font-size:14px; color:#64748b;\">Login URL:</td><td style=\"padding:4px 0; font-size:14px; color:#1e293b; font-weight:600;\"><a href=\"{{login_url}}\" style=\"color:#10b981; text-decoration:none;\">{{login_url}}</a></td></tr>\r\n</table>\r\n</td>\r\n</tr>\r\n</table>\r\n<p style=\"margin:0 0 24px; font-size:15px; color:#475569; line-height:1.6;\">\r\nClick the button below to log in and start using your workspace.\r\n</p>\r\n<table role=\"presentation\" cellpadding=\"0\" cellspacing=\"0\">\r\n<tr>\r\n<td style=\"border-radius:8px; background:#10b981;\">\r\n<a href=\"{{login_url}}\" style=\"display:inline-block; padding:14px 32px; color:#ffffff; text-decoration:none; font-weight:600; font-size:15px;\">Go to Workspace</a>\r\n</td>\r\n</tr>\r\n</table>\r\n</td>\r\n</tr>\r\n\r\n<!-- Footer -->\r\n<tr>\r\n<td style=\"padding:24px 40px; background:#f8fafc; border-top:1px solid #e2e8f0; text-align:center;\">\r\n<p style=\"margin:0; font-size:13px; color:#94a3b8;\">This email was sent by <a href=\"{{app_url}}\" style=\"color:#10b981; text-decoration:none;\">{{app_name}}</a></p>\r\n</td>\r\n</tr>\r\n\r\n</table>\r\n</td></tr>\r\n</table>\r\n</body>\r\n</html>', 1, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(9, 'tenant_rejected', 'Tenant Rejected', 'Registration update — {{app_name}}', '<!DOCTYPE html>\r\n<html lang=\"en\">\r\n<head>\r\n<meta charset=\"UTF-8\">\r\n<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n<title>Email</title>\r\n</head>\r\n<body style=\"margin:0; padding:0; background-color:#f4f6f9; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif;\">\r\n<table role=\"presentation\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"background-color:#f4f6f9;\">\r\n<tr><td align=\"center\" style=\"padding:40px 20px;\">\r\n<table role=\"presentation\" width=\"600\" cellpadding=\"0\" cellspacing=\"0\" style=\"background:#ffffff; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,0.08); overflow:hidden;\">\r\n\r\n<!-- Header -->\r\n<tr>\r\n<td style=\"background:#ef4444; padding:32px 40px; text-align:center;\">\r\n<h1 style=\"margin:0; color:#ffffff; font-size:22px; font-weight:700;\">{{app_name}}</h1>\r\n</td>\r\n</tr>\r\n\r\n<!-- Body -->\r\n<tr>\r\n<td style=\"padding:40px;\">\r\n<h2 style=\"margin:0 0 16px; font-size:20px; color:#1e293b;\">Registration Update</h2>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nHi <strong>{{user_name}}</strong>,\r\n</p>\r\n<p style=\"margin:0 0 16px; font-size:15px; color:#475569; line-height:1.6;\">\r\nWe\'ve reviewed your registration with <strong>{{app_name}}</strong> and unfortunately we are unable to approve your account at this time.\r\n</p>\r\n<div style=\"margin:0 0 24px; padding:16px; background:#fef2f2; border-radius:8px; border-left:4px solid #ef4444;\">\r\n<p style=\"margin:0 0 4px; font-size:13px; color:#64748b; font-weight:600;\">Reason:</p>\r\n<p style=\"margin:0; font-size:15px; color:#991b1b; line-height:1.6;\">{{rejection_reason}}</p>\r\n</div>\r\n<p style=\"margin:0 0 24px; font-size:15px; color:#475569; line-height:1.6;\">\r\nIf you believe this was a mistake or would like more information, please contact us.\r\n</p>\r\n<table role=\"presentation\" cellpadding=\"0\" cellspacing=\"0\">\r\n<tr>\r\n<td style=\"border-radius:8px; background:#6366f1;\">\r\n<a href=\"{{app_url}}\" style=\"display:inline-block; padding:14px 32px; color:#ffffff; text-decoration:none; font-weight:600; font-size:15px;\">Contact Us</a>\r\n</td>\r\n</tr>\r\n</table>\r\n</td>\r\n</tr>\r\n\r\n<!-- Footer -->\r\n<tr>\r\n<td style=\"padding:24px 40px; background:#f8fafc; border-top:1px solid #e2e8f0; text-align:center;\">\r\n<p style=\"margin:0; font-size:13px; color:#94a3b8;\">This email was sent by <a href=\"{{app_url}}\" style=\"color:#ef4444; text-decoration:none;\">{{app_name}}</a></p>\r\n</td>\r\n</tr>\r\n\r\n</table>\r\n</td></tr>\r\n</table>\r\n</body>\r\n</html>', 1, '2026-04-26 02:26:36', '2026-04-26 02:26:36');

-- --------------------------------------------------------

--
-- Table structure for table `email_template_translations`
--

CREATE TABLE `email_template_translations` (
  `id` bigint UNSIGNED NOT NULL,
  `email_template_id` bigint UNSIGNED NOT NULL,
  `locale` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body_html` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `general_settings`
--

CREATE TABLE `general_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `app_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Stocky',
  `currency_code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
  `currency_symbol` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '$',
  `company_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_path` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `favicon_path` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hosting_mode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'shared',
  `bank_details` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `landing_template` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'landing-two',
  `show_customizer_button` tinyint(1) NOT NULL DEFAULT '1',
  `show_site_name` tinyint(1) NOT NULL DEFAULT '1',
  `dashboard_footer_text` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT '© 2026 Stocky Inc. — All rights reserved.'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `general_settings`
--

INSERT INTO `general_settings` (`id`, `app_name`, `currency_code`, `currency_symbol`, `company_name`, `phone`, `email`, `address`, `website`, `logo_path`, `favicon_path`, `hosting_mode`, `bank_details`, `created_at`, `updated_at`, `landing_template`, `show_customizer_button`, `show_site_name`, `dashboard_footer_text`) VALUES
(1, 'StaxMyBill', 'INR', '₹', 'StaxMyBill', '(+91) 99053-55042', 'query@staxmybill.com', 'Godda, Jharkhand, India', 'https://staxmybill.com', 'images/super/settings/logo_1777191179.png', 'images/super/settings/favicon_1777191179.png', 'shared', '{\"iban\": null, \"swift\": \"HDFCINBBXXX\", \"branch\": \"Godda\", \"bank_name\": \"HDFC Bank\", \"instructions\": \"If you need GST Bill, please provide your GSTIN, I\'ll send you separately.\", \"account_holder\": \"Shubham Kumar Singh\", \"account_number\": \"50100439130941\"}', '2026-04-26 02:26:36', '2026-04-27 13:05:02', 'landing-two', 0, 1, '© 2026 StaxMyBill - A Unit of SSR Labs - All rights reserved.');

-- --------------------------------------------------------

--
-- Table structure for table `kb_articles`
--

CREATE TABLE `kb_articles` (
  `id` bigint UNSIGNED NOT NULL,
  `kb_category_id` bigint UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kb_categories`
--

CREATE TABLE `kb_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `landing_cta`
--

CREATE TABLE `landing_cta` (
  `id` bigint UNSIGNED NOT NULL,
  `translations` json DEFAULT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtitle` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_text` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `background_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_cta`
--

INSERT INTO `landing_cta` (`id`, `translations`, `title`, `subtitle`, `button_text`, `button_url`, `background_image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\": {\"title\": \"هل أنت مستعد للتحكم في مخزونك؟\", \"subtitle\": \"انضم إلى آلاف الشركات التي تستخدم Stocky بالفعل. ابدأ تجربتك المجانية اليوم.\", \"button_text\": \"ابدأ مجانًا\"}, \"bn\": {\"title\": \"আপনার ইনভেন্টরির নিয়ন্ত্রণ নিতে প্রস্তুত?\", \"subtitle\": \"হাজার হাজার ব্যবসায় যোগ দিন যারা ইতিমধ্যে Stocky ব্যবহার করছে। আজই আপনার বিনামূল্যে ট্রায়াল শুরু করুন।\", \"button_text\": \"বিনামূল্যে শুরু করুন\"}, \"de\": {\"title\": \"Bereit, die Kontrolle über Ihr Inventar zu übernehmen?\", \"subtitle\": \"Schließen Sie sich Tausenden von Unternehmen an, die Stocky bereits nutzen. Starten Sie noch heute Ihre kostenlose Testversion.\", \"button_text\": \"Kostenlos starten\"}, \"es\": {\"title\": \"¿Listo para tomar el control de tu inventario?\", \"subtitle\": \"Únete a miles de empresas que ya usan Stocky. Comienza tu prueba gratuita hoy.\", \"button_text\": \"Comenzar gratis\"}, \"fr\": {\"title\": \"Prêt à prendre le contrôle de votre inventaire ?\", \"subtitle\": \"Rejoignez des milliers d\'entreprises qui utilisent déjà Stocky. Commencez votre essai gratuit aujourd\'hui.\", \"button_text\": \"Commencer gratuitement\"}, \"hi\": {\"title\": \"अपनी इन्वेंट्री पर नियंत्रण के लिए तैयार हैं?\", \"subtitle\": \"हजारों व्यवसायों में शामिल हों जो पहले से Stocky का उपयोग कर रहे हैं। आज ही अपना मुफ्त परीक्षण शुरू करें।\", \"button_text\": \"मुफ्त में शुरू करें\"}, \"pt\": {\"title\": \"Pronto para assumir o controle do seu inventário?\", \"subtitle\": \"Junte-se a milhares de empresas que já usam o Stocky. Comece seu teste gratuito hoje.\", \"button_text\": \"Comece gratuitamente\"}, \"tr\": {\"title\": \"Envanterinizin kontrolünü almaya hazır mısınız?\", \"subtitle\": \"Stocky\'yi zaten kullanan binlerce işletmeye katılın. Ücretsiz denemenizi bugün başlatın.\", \"button_text\": \"Ücretsiz başlayın\"}}', 'Ready to Take Control of Your Business Inventory?', 'Join thousands of businesses already using StaxMyBill. Start your free trial today. We are here to help you 24x7.', 'Get Started Free', '/register', NULL, 1, '2026-04-26 02:26:36', '2026-04-27 12:30:04');

-- --------------------------------------------------------

--
-- Table structure for table `landing_faqs`
--

CREATE TABLE `landing_faqs` (
  `id` bigint UNSIGNED NOT NULL,
  `translations` json DEFAULT NULL,
  `question` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_faqs`
--

INSERT INTO `landing_faqs` (`id`, `translations`, `question`, `answer`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\": {\"answer\": \"يحصل كل مساحة عمل جديدة على فترة تجريبية مجانية لمدة 14 يومًا على الخطة الاحترافية. لا حاجة لبطاقة ائتمان.\", \"question\": \"ما مدة الفترة التجريبية المجانية؟\"}, \"bn\": {\"answer\": \"প্রতিটি নতুন ওয়ার্কস্পেস প্রফেশনাল প্ল্যানে 14 দিনের বিনামূল্যে ট্রায়াল পায়। ক্রেডিট কার্ডের প্রয়োজন নেই।\", \"question\": \"বিনামূল্যে ট্রায়াল কতদিনের?\"}, \"de\": {\"answer\": \"Jeder neue Arbeitsbereich erhält eine 14-tägige kostenlose Testversion im Professional-Plan. Keine Kreditkarte erforderlich.\", \"question\": \"Wie lange dauert die kostenlose Testversion?\"}, \"es\": {\"answer\": \"Cada nuevo espacio de trabajo incluye una prueba gratuita de 14 días en el plan Profesional. Sin tarjeta de crédito.\", \"question\": \"¿Cuánto dura la prueba gratuita?\"}, \"fr\": {\"answer\": \"Chaque nouvel espace de travail bénéficie d\'un essai gratuit de 14 jours sur le plan Professionnel. Aucune carte de crédit requise.\", \"question\": \"Quelle est la durée de l\'essai gratuit ?\"}, \"hi\": {\"answer\": \"हर नए कार्यक्षेत्र में प्रोफेशनल प्लान पर 14 दिन का मुफ्त परीक्षण मिलता है। क्रेडिट कार्ड की आवश्यकता नहीं।\", \"question\": \"मुफ्त परीक्षण कितने दिनों का है?\"}, \"pt\": {\"answer\": \"Cada novo espaço de trabalho recebe um teste gratuito de 14 dias no plano Profissional. Sem necessidade de cartão de crédito.\", \"question\": \"Quanto tempo dura o teste gratuito?\"}, \"tr\": {\"answer\": \"Her yeni çalışma alanı, Professional planda 14 günlük ücretsiz deneme süresine sahiptir. Kredi kartı gerekmez.\", \"question\": \"Ücretsiz deneme süresi ne kadar?\"}}', 'How long is the free trial? Do we need to provide Credit Card Details?', 'You can get 30-days free trial on the Starter Trail plan. No credit card required.', 1, 1, '2026-04-26 02:26:36', '2026-04-27 12:26:02'),
(2, '{\"ar\": {\"answer\": \"نعم. تدعم جميع الخطط المدفوعة مستودعات غير محدودة مع نقل المخزون والتعديلات والتقارير حسب الموقع.\", \"question\": \"هل يمكنني إدارة مستودعات متعددة؟\"}, \"bn\": {\"answer\": \"হ্যাঁ। সমস্ত পেইড প্ল্যান স্টক ট্রান্সফার, অ্যাডজাস্টমেন্ট এবং প্রতি-লোকেশন রিপোর্টিং সহ সীমাহীন গুদাম সমর্থন করে।\", \"question\": \"আমি কি একাধিক গুদাম পরিচালনা করতে পারি?\"}, \"de\": {\"answer\": \"Ja. Alle kostenpflichtigen Pläne unterstützen unbegrenzte Lager mit Bestandstransfers, Anpassungen und standortbezogenen Berichten.\", \"question\": \"Kann ich mehrere Lager verwalten?\"}, \"es\": {\"answer\": \"Sí. Todos los planes de pago admiten almacenes ilimitados con transferencias de stock, ajustes e informes por ubicación.\", \"question\": \"¿Puedo gestionar múltiples almacenes?\"}, \"fr\": {\"answer\": \"Oui. Tous les plans payants prennent en charge un nombre illimité d\'entrepôts avec transferts de stock, ajustements et rapports par emplacement.\", \"question\": \"Puis-je gérer plusieurs entrepôts ?\"}, \"hi\": {\"answer\": \"हां। सभी पेड प्लान स्टॉक ट्रांसफर, एडजस्टमेंट और प्रति-लोकेशन रिपोर्टिंग के साथ असीमित गोदामों का समर्थन करते हैं।\", \"question\": \"क्या मैं कई गोदामों को प्रबंधित कर सकता हूं?\"}, \"pt\": {\"answer\": \"Sim. Todos os planos pagos suportam armazéns ilimitados com transferências de estoque, ajustes e relatórios por localização.\", \"question\": \"Posso gerenciar vários armazéns?\"}, \"tr\": {\"answer\": \"Evet. Tüm ücretli planlar stok transferleri, ayarlamalar ve lokasyon bazlı raporlama ile sınırsız depo destekler.\", \"question\": \"Birden fazla depo yönetebilir miyim?\"}}', 'How do upgrades and prorated billing work?', 'If you upgrade your plan mid-month to access features like POS or advanced reporting, you are only charged the difference for the remaining days in your current billing cycle. Downgrades will automatically take effect at the beginning of your next billing cycle.', 2, 1, '2026-04-26 02:26:36', '2026-04-27 12:26:41'),
(3, '{\"ar\": {\"answer\": \"بالتأكيد. كل مساحة عمل لديها قاعدة بيانات معزولة خاصة بها، واتصالات مشفرة، ونسخ احتياطية يومية تلقائية.\", \"question\": \"هل بياناتي آمنة؟\"}, \"bn\": {\"answer\": \"অবশ্যই। প্রতিটি ওয়ার্কস্পেসের নিজস্ব বিচ্ছিন্ন ডেটাবেস, এনক্রিপ্টেড কানেকশন এবং স্বয়ংক্রিয় দৈনিক ব্যাকআপ আছে।\", \"question\": \"আমার ডেটা কি নিরাপদ?\"}, \"de\": {\"answer\": \"Absolut. Jeder Arbeitsbereich hat seine eigene isolierte Datenbank, verschlüsselte Verbindungen und automatische tägliche Backups.\", \"question\": \"Sind meine Daten sicher?\"}, \"es\": {\"answer\": \"Absolutamente. Cada espacio de trabajo tiene su propia base de datos aislada, conexiones cifradas y copias de seguridad diarias automáticas.\", \"question\": \"¿Están seguros mis datos?\"}, \"fr\": {\"answer\": \"Absolument. Chaque espace de travail dispose de sa propre base de données isolée, de connexions chiffrées et de sauvegardes quotidiennes automatiques.\", \"question\": \"Mes données sont-elles sécurisées ?\"}, \"hi\": {\"answer\": \"बिल्कुल। हर कार्यक्षेत्र की अपनी अलग डेटाबेस, एन्क्रिप्टेड कनेक्शन और स्वचालित दैनिक बैकअप होते हैं।\", \"question\": \"क्या मेरा डेटा सुरक्षित है?\"}, \"pt\": {\"answer\": \"Com certeza. Cada espaço de trabalho tem seu próprio banco de dados isolado, conexões criptografadas e backups diários automáticos.\", \"question\": \"Meus dados estão seguros?\"}, \"tr\": {\"answer\": \"Kesinlikle. Her çalışma alanının kendi izole veritabanı, şifreli bağlantıları ve otomatik günlük yedeklemeleri vardır.\", \"question\": \"Verilerim güvende mi?\"}}', 'Is my data isolated and secure?', 'Yes. Security is our top priority. All database records are heavily encrypted at rest (AES-256) and in transit (TLS 1.2+). Your financial and customer data is strictly isolated on our cloud infrastructure, and our payment integrations are fully PCI-DSS compliant.', 3, 1, '2026-04-26 02:26:36', '2026-04-27 12:27:12'),
(4, '{\"ar\": {\"answer\": \"نعم. يمكنك استيراد المنتجات والعملاء والموردين بشكل مجمع عبر CSV. كما نوفر مزامنة ووكومرس للمتاجر الإلكترونية.\", \"question\": \"هل يمكنني استيراد منتجاتي الحالية؟\"}, \"bn\": {\"answer\": \"হ্যাঁ। আপনি CSV-এর মাধ্যমে পণ্য, ক্লায়েন্ট এবং সরবরাহকারী বাল্ক-ইমপোর্ট করতে পারেন। আমরা অনলাইন স্টোরের জন্য WooCommerce সিঙ্কও অফার করি।\", \"question\": \"আমি কি আমার বিদ্যমান পণ্য আমদানি করতে পারি?\"}, \"de\": {\"answer\": \"Ja. Sie können Produkte, Kunden und Lieferanten per CSV-Massenimport hochladen. Wir bieten auch WooCommerce-Synchronisation für Online-Shops.\", \"question\": \"Kann ich meine bestehenden Produkte importieren?\"}, \"es\": {\"answer\": \"Sí. Puedes importar productos, clientes y proveedores masivamente por CSV. También ofrecemos sincronización con WooCommerce para tiendas en línea.\", \"question\": \"¿Puedo importar mis productos existentes?\"}, \"fr\": {\"answer\": \"Oui. Vous pouvez importer en masse des produits, clients et fournisseurs via CSV. Nous offrons aussi la synchronisation WooCommerce pour les boutiques en ligne.\", \"question\": \"Puis-je importer mes produits existants ?\"}, \"hi\": {\"answer\": \"हां। आप CSV के माध्यम से उत्पाद, ग्राहक और आपूर्तिकर्ता बल्क-इम्पोर्ट कर सकते हैं। हम ऑनलाइन स्टोर के लिए WooCommerce सिंक भी प्रदान करते हैं।\", \"question\": \"क्या मैं अपने मौजूदा उत्पाद आयात कर सकता हूं?\"}, \"pt\": {\"answer\": \"Sim. Você pode importar produtos, clientes e fornecedores em massa via CSV. Também oferecemos sincronização com WooCommerce para lojas online.\", \"question\": \"Posso importar meus produtos existentes?\"}, \"tr\": {\"answer\": \"Evet. CSV ile ürünleri, müşterileri ve tedarikçileri toplu olarak içe aktarabilirsiniz. Çevrimiçi mağazalar için WooCommerce senkronizasyonu da sunuyoruz.\", \"question\": \"Mevcut ürünlerimi içe aktarabilir miyim?\"}}', 'Can I import my existing products?', 'Yes. You can bulk-import products, clients, and suppliers via CSV. We also offer WooCommerce sync for online stores.', 4, 1, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(5, '{\"ar\": {\"answer\": \"نقبل جميع بطاقات الائتمان الرئيسية عبر Stripe، بالإضافة إلى PayPal وPaystack وFlutterwave حسب منطقتك.\", \"question\": \"ما طرق الدفع المقبولة لديكم؟\"}, \"bn\": {\"answer\": \"আমরা Stripe-এর মাধ্যমে সমস্ত প্রধান ক্রেডিট কার্ড গ্রহণ করি, সেইসাথে আপনার অঞ্চল অনুযায়ী PayPal, Paystack এবং Flutterwave।\", \"question\": \"আপনারা কোন পেমেন্ট পদ্ধতি গ্রহণ করেন?\"}, \"de\": {\"answer\": \"Wir akzeptieren alle gängigen Kreditkarten über Stripe sowie PayPal, Paystack und Flutterwave je nach Region.\", \"question\": \"Welche Zahlungsmethoden akzeptieren Sie?\"}, \"es\": {\"answer\": \"Aceptamos todas las tarjetas de crédito principales a través de Stripe, así como PayPal, Paystack y Flutterwave según tu región.\", \"question\": \"¿Qué métodos de pago aceptan?\"}, \"fr\": {\"answer\": \"Nous acceptons toutes les cartes de crédit principales via Stripe, ainsi que PayPal, Paystack et Flutterwave selon votre région.\", \"question\": \"Quels moyens de paiement acceptez-vous ?\"}, \"hi\": {\"answer\": \"हम Stripe के माध्यम से सभी प्रमुख क्रेडिट कार्ड स्वीकार करते हैं, साथ ही आपके क्षेत्र के अनुसार PayPal, Paystack और Flutterwave भी।\", \"question\": \"आप कौन से भुगतान तरीके स्वीकार करते हैं?\"}, \"pt\": {\"answer\": \"Aceitamos todos os principais cartões de crédito via Stripe, além de PayPal, Paystack e Flutterwave dependendo da sua região.\", \"question\": \"Quais métodos de pagamento vocês aceitam?\"}, \"tr\": {\"answer\": \"Stripe üzerinden tüm büyük kredi kartlarını, ayrıca bölgenize göre PayPal, Paystack ve Flutterwave\'i kabul ediyoruz.\", \"question\": \"Hangi ödeme yöntemlerini kabul ediyorsunuz?\"}}', 'What payment gateways are supported in the Client Portal?', 'We natively integrate with major gateways including Offline Payments, Stripe, PayPal, Square, and Razorpay. This allows your customers to pay invoices via Credit/Debit Cards, ACH transfers, Apple Pay, and Google Pay securely within their portal.', 5, 1, '2026-04-26 02:26:36', '2026-04-27 12:31:47'),
(6, NULL, 'Do I need my own website to use the Online Store feature?', 'Not at all! StaxMyBill provides a fully hosted, mobile-friendly storefront out of the box. You can upload your products, apply your brand colors, and start selling directly through the custom URL we provide, without needing any web hosting.', 6, 1, '2026-04-27 12:27:42', '2026-04-27 12:27:42'),
(7, NULL, 'Can I restrict staff access to sensitive financial data?', 'Absolutely. StaxMyBill features comprehensive Role-Based Access Control (RBAC). You can assign custom roles so a cashier can process sales on the POS without ever seeing your master profit margins, purchase orders, or bank sync data.', 7, 1, '2026-04-27 12:28:32', '2026-04-27 12:28:32');

-- --------------------------------------------------------

--
-- Table structure for table `landing_features`
--

CREATE TABLE `landing_features` (
  `id` bigint UNSIGNED NOT NULL,
  `translations` json DEFAULT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_features`
--

INSERT INTO `landing_features` (`id`, `translations`, `title`, `description`, `icon`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\": {\"title\": \"مستودعات متعددة\", \"description\": \"أدر المخزون عبر مستودعات غير محدودة وانقل بين المواقع ببضع نقرات.\"}, \"bn\": {\"title\": \"মাল্টি-গুদাম\", \"description\": \"সীমাহীন গুদামে স্টক পরিচালনা করুন এবং কয়েকটি ক্লিকে লোকেশনের মধ্যে ট্রান্সফার করুন।\"}, \"de\": {\"title\": \"Multi-Lager\", \"description\": \"Verwalten Sie Bestände in unbegrenzten Lagern und transferieren Sie mit wenigen Klicks zwischen Standorten.\"}, \"es\": {\"title\": \"Multi-almacén\", \"description\": \"Gestiona el stock en almacenes ilimitados y transfiere entre ubicaciones con pocos clics.\"}, \"fr\": {\"title\": \"Multi-entrepôt\", \"description\": \"Gérez le stock dans un nombre illimité d\'entrepôts et transférez entre les sites en quelques clics.\"}, \"hi\": {\"title\": \"मल्टी-वेयरहाउस\", \"description\": \"असीमित गोदामों में स्टॉक प्रबंधित करें और कुछ ही क्लिक में स्थानों के बीच ट्रांसफर करें।\"}, \"pt\": {\"title\": \"Multi-armazém\", \"description\": \"Gerencie estoque em armazéns ilimitados e transfira entre locais com poucos cliques.\"}, \"tr\": {\"title\": \"Çoklu Depo\", \"description\": \"Sınırsız depoda stok yönetin ve birkaç tıklamayla lokasyonlar arası transfer yapın.\"}}', 'Multi-Warehouse', 'Seamlessly manage inventory across multiple locations. Track stock levels, transfer items between facilities, and fulfill orders from the most optimal warehouse in real-time.', 'bi bi-building', NULL, 1, 1, '2026-04-26 02:26:36', '2026-04-27 11:58:29'),
(2, '{\"ar\": {\"title\": \"نقطة البيع\", \"description\": \"نظام نقاط بيع مدمج مع مسح الباركود والإيصالات وطرق دفع متعددة.\"}, \"bn\": {\"title\": \"পয়েন্ট অফ সেল\", \"description\": \"বারকোড স্ক্যানিং, রসিদ এবং একাধিক পেমেন্ট পদ্ধতি সহ বিল্ট-ইন POS সিস্টেম।\"}, \"de\": {\"title\": \"Kassensystem\", \"description\": \"Integriertes POS-System mit Barcode-Scanning, Quittungen und mehreren Zahlungsmethoden.\"}, \"es\": {\"title\": \"Punto de venta\", \"description\": \"Sistema POS integrado con escaneo de códigos de barras, recibos y múltiples métodos de pago.\"}, \"fr\": {\"title\": \"Point de vente\", \"description\": \"Système de point de vente intégré avec lecture de codes-barres, reçus et multiples méthodes de paiement.\"}, \"hi\": {\"title\": \"पॉइंट ऑफ सेल\", \"description\": \"बारकोड स्कैनिंग, रसीदें और कई भुगतान विधियों के साथ बिल्ट-इन POS सिस्टम।\"}, \"pt\": {\"title\": \"Ponto de venda\", \"description\": \"Sistema PDV integrado com leitura de código de barras, recibos e múltiplos métodos de pagamento.\"}, \"tr\": {\"title\": \"Satış Noktası\", \"description\": \"Barkod okuma, fiş ve çoklu ödeme yöntemi ile entegre POS sistemi.\"}}', 'Point of Sale (POS)', 'Transform any device into a powerful POS terminal. Process in-person transactions quickly, automatically sync physical sales with your master inventory, and keep your checkout lines moving.', 'bi bi-shop-window', NULL, 2, 1, '2026-04-26 02:26:36', '2026-04-27 11:59:04'),
(3, '{\"ar\": {\"title\": \"المشتريات والمبيعات\", \"description\": \"تعامل مع المشتريات والمبيعات والمرتجعات وعروض الأسعار مع تتبع كامل لدورة حياة المستندات.\"}, \"bn\": {\"title\": \"ক্রয় ও বিক্রয়\", \"description\": \"সম্পূর্ণ ডকুমেন্ট লাইফসাইকেল ট্র্যাকিং সহ ক্রয়, বিক্রয়, রিটার্ন এবং কোটেশন পরিচালনা করুন।\"}, \"de\": {\"title\": \"Einkauf & Verkauf\", \"description\": \"Verwalten Sie Einkäufe, Verkäufe, Retouren und Angebote mit vollständiger Dokumenten-Lebenszyklus-Verfolgung.\"}, \"es\": {\"title\": \"Compras y ventas\", \"description\": \"Gestiona compras, ventas, devoluciones y cotizaciones con seguimiento completo del ciclo de vida de documentos.\"}, \"fr\": {\"title\": \"Achats et ventes\", \"description\": \"Gérez les achats, ventes, retours et devis avec un suivi complet du cycle de vie des documents.\"}, \"hi\": {\"title\": \"खरीद और बिक्री\", \"description\": \"पूर्ण दस्तावेज़ जीवनचक्र ट्रैकिंग के साथ खरीद, बिक्री, रिटर्न और कोटेशन संभालें।\"}, \"pt\": {\"title\": \"Compras e vendas\", \"description\": \"Gerencie compras, vendas, devoluções e cotações com rastreamento completo do ciclo de vida dos documentos.\"}, \"tr\": {\"title\": \"Alım ve Satış\", \"description\": \"Tam belge yaşam döngüsü takibi ile satın alma, satış, iade ve teklifleri yönetin.\"}}', 'Purchase & Sales Orders', 'Automate your entire supply chain. Generate purchase orders for your vendors and create sales invoices for your customers from a single, unified workflow.', 'bi bi-arrow-left-right', NULL, 3, 1, '2026-04-26 02:26:36', '2026-04-27 11:59:21'),
(4, '{\"ar\": {\"title\": \"تقارير فورية\", \"description\": \"لوحات تحكم وتقارير مفصلة لمستويات المخزون والأرباح والمنتجات الأكثر مبيعاً والمزيد.\"}, \"bn\": {\"title\": \"রিয়েল-টাইম রিপোর্ট\", \"description\": \"স্টক লেভেল, লাভ, শীর্ষ পণ্য এবং আরও অনেক কিছুর জন্য ড্যাশবোর্ড এবং বিস্তারিত রিপোর্ট।\"}, \"de\": {\"title\": \"Echtzeit-Berichte\", \"description\": \"Dashboards und detaillierte Berichte für Lagerbestände, Gewinn, Top-Produkte und mehr.\"}, \"es\": {\"title\": \"Informes en tiempo real\", \"description\": \"Paneles e informes detallados sobre niveles de stock, beneficios, productos principales y más.\"}, \"fr\": {\"title\": \"Rapports en temps réel\", \"description\": \"Tableaux de bord et rapports détaillés pour les niveaux de stock, les bénéfices, les meilleurs produits et plus encore.\"}, \"hi\": {\"title\": \"रीयल-टाइम रिपोर्ट\", \"description\": \"स्टॉक स्तर, लाभ, शीर्ष उत्पादों और अधिक के लिए डैशबोर्ड और विस्तृत रिपोर्ट।\"}, \"pt\": {\"title\": \"Relatórios em tempo real\", \"description\": \"Painéis e relatórios detalhados para níveis de estoque, lucro, produtos mais vendidos e muito mais.\"}, \"tr\": {\"title\": \"Gerçek zamanlı raporlar\", \"description\": \"Stok seviyeleri, kâr, en çok satan ürünler ve daha fazlası için panolar ve ayrıntılı raporlar.\"}}', 'Real-Time Reports', 'Make smarter, data-driven decisions. Get instant access to visual, interactive reports on cash flow, profit margins, inventory valuation, and overall business performance.', 'bi bi-graph-up-arrow', NULL, 4, 1, '2026-04-26 02:26:36', '2026-04-27 11:59:41'),
(5, '{\"ar\": {\"title\": \"الفريق والصلاحيات\", \"description\": \"ادعُ فريقك وتحكم في الوصول بصلاحيات دقيقة مبنية على الأدوار.\"}, \"bn\": {\"title\": \"টিম ও অনুমতি\", \"description\": \"আপনার টিমকে আমন্ত্রণ জানান এবং বিস্তারিত ভূমিকা-ভিত্তিক অনুমতি দিয়ে অ্যাক্সেস নিয়ন্ত্রণ করুন।\"}, \"de\": {\"title\": \"Team & Berechtigungen\", \"description\": \"Laden Sie Ihr Team ein und steuern Sie den Zugriff mit granularen rollenbasierten Berechtigungen.\"}, \"es\": {\"title\": \"Equipo y permisos\", \"description\": \"Invita a tu equipo y controla el acceso con permisos granulares basados en roles.\"}, \"fr\": {\"title\": \"Équipe et permissions\", \"description\": \"Invitez votre équipe et contrôlez l\'accès avec des permissions granulaires basées sur les rôles.\"}, \"hi\": {\"title\": \"टीम और अनुमतियाँ\", \"description\": \"अपनी टीम को आमंत्रित करें और विस्तृत भूमिका-आधारित अनुमतियों से एक्सेस नियंत्रित करें।\"}, \"pt\": {\"title\": \"Equipe e permissões\", \"description\": \"Convide sua equipe e controle o acesso com permissões granulares baseadas em funções.\"}, \"tr\": {\"title\": \"Ekip ve İzinler\", \"description\": \"Ekibinizi davet edin ve ayrıntılı rol tabanlı izinlerle erişimi kontrol edin.\"}}', 'Team & Role Permissions', 'Collaborate securely as you grow. Add staff members, assign custom roles, and strictly control access levels to ensure your sensitive business data remains protected.', 'bi bi-people-fill', NULL, 5, 1, '2026-04-26 02:26:36', '2026-04-27 11:59:54'),
(6, '{\"ar\": {\"title\": \"ووكومرس\", \"description\": \"زامن منتجاتك وطلباتك ومستويات المخزون مع ووكومرس للبيع عبر الإنترنت بسلاسة.\"}, \"bn\": {\"title\": \"উকমার্স\", \"description\": \"নির্বিঘ্ন অনলাইন বিক্রির জন্য আপনার পণ্য, অর্ডার এবং স্টক লেভেল WooCommerce-এর সাথে সিঙ্ক করুন।\"}, \"de\": {\"title\": \"WooCommerce\", \"description\": \"Synchronisieren Sie Ihre Produkte, Bestellungen und Lagerbestände mit WooCommerce für nahtlosen Online-Verkauf.\"}, \"es\": {\"title\": \"WooCommerce\", \"description\": \"Sincroniza tus productos, pedidos y niveles de stock con WooCommerce para ventas en línea sin problemas.\"}, \"fr\": {\"title\": \"WooCommerce\", \"description\": \"Synchronisez vos produits, commandes et niveaux de stock avec WooCommerce pour une vente en ligne fluide.\"}, \"hi\": {\"title\": \"वूकॉमर्स\", \"description\": \"निर्बाध ऑनलाइन बिक्री के लिए अपने उत्पाद, ऑर्डर और स्टॉक स्तर WooCommerce के साथ सिंक करें।\"}, \"pt\": {\"title\": \"WooCommerce\", \"description\": \"Sincronize seus produtos, pedidos e níveis de estoque com o WooCommerce para vendas online perfeitas.\"}, \"tr\": {\"title\": \"WooCommerce\", \"description\": \"Sorunsuz çevrimiçi satış için ürünlerinizi, siparişlerinizi ve stok seviyelerinizi WooCommerce ile senkronize edin.\"}}', 'WooCommerce Integration', 'Connect your existing WooCommerce store in seconds. Automatically sync your online orders, customer data, and stock levels directly with your StaxMyBill dashboard.', 'bi bi-cart4', NULL, 6, 1, '2026-04-26 02:26:36', '2026-04-27 12:00:15'),
(7, '{\"ar\": {\"title\": \"متجر إلكتروني\", \"description\": \"أطلق متجرك الإلكتروني المخصص ودع العملاء يتصفحون ويطلبون مباشرة.\"}, \"bn\": {\"title\": \"অনলাইন স্টোর\", \"description\": \"আপনার নিজস্ব ব্র্যান্ডেড অনলাইন স্টোর চালু করুন এবং গ্রাহকদের সরাসরি ব্রাউজ ও অর্ডার করতে দিন।\"}, \"de\": {\"title\": \"Online-Shop\", \"description\": \"Starten Sie Ihren eigenen gebrandeten Online-Shop und lassen Sie Kunden direkt stöbern und bestellen.\"}, \"es\": {\"title\": \"Tienda en línea\", \"description\": \"Lanza tu propia tienda en línea personalizada y permite que los clientes naveguen y hagan pedidos directamente.\"}, \"fr\": {\"title\": \"Boutique en ligne\", \"description\": \"Lancez votre propre boutique en ligne personnalisée et laissez vos clients parcourir et commander directement.\"}, \"hi\": {\"title\": \"ऑनलाइन स्टोर\", \"description\": \"अपना खुद का ब्रांडेड ऑनलाइन स्टोर लॉन्च करें और ग्राहकों को सीधे ब्राउज़ और ऑर्डर करने दें।\"}, \"pt\": {\"title\": \"Loja online\", \"description\": \"Lance sua própria loja online personalizada e permita que os clientes naveguem e façam pedidos diretamente.\"}, \"tr\": {\"title\": \"Çevrimiçi Mağaza\", \"description\": \"Kendi markalı çevrimiçi mağazanızı açın ve müşterilerin doğrudan göz atıp sipariş vermesini sağlayın.\"}}', 'Built-in Online Store', 'No website? No problem. Launch a beautifully branded, mobile-friendly e-commerce storefront directly from our platform and start selling your products online immediately.', 'bi bi-globe', NULL, 7, 1, '2026-04-26 02:26:36', '2026-04-27 12:00:41'),
(8, '{\"ar\": {\"title\": \"بوابة العملاء\", \"description\": \"امنح عملاءك بوابة خدمة ذاتية لعرض الفواتير وتتبع الطلبات وإدارة حساباتهم.\"}, \"bn\": {\"title\": \"ক্লায়েন্ট পোর্টাল\", \"description\": \"আপনার ক্লায়েন্টদের ইনভয়েস দেখতে, অর্ডার ট্র্যাক করতে এবং তাদের অ্যাকাউন্ট পরিচালনা করতে সেলফ-সার্ভিস পোর্টাল দিন।\"}, \"de\": {\"title\": \"Kundenportal\", \"description\": \"Bieten Sie Ihren Kunden ein Self-Service-Portal zum Anzeigen von Rechnungen, Verfolgen von Bestellungen und Verwalten ihres Kontos.\"}, \"es\": {\"title\": \"Portal de clientes\", \"description\": \"Ofrece a tus clientes un portal de autoservicio para ver facturas, rastrear pedidos y gestionar su cuenta.\"}, \"fr\": {\"title\": \"Portail client\", \"description\": \"Offrez à vos clients un portail en libre-service pour consulter les factures, suivre les commandes et gérer leur compte.\"}, \"hi\": {\"title\": \"क्लाइंट पोर्टल\", \"description\": \"अपने ग्राहकों को चालान देखने, ऑर्डर ट्रैक करने और अपना खाता प्रबंधित करने के लिए सेल्फ-सर्विस पोर्टल दें।\"}, \"pt\": {\"title\": \"Portal do cliente\", \"description\": \"Ofereça aos seus clientes um portal de autoatendimento para visualizar faturas, rastrear pedidos e gerenciar suas contas.\"}, \"tr\": {\"title\": \"Müşteri Portalı\", \"description\": \"Müşterilerinize faturaları görüntülemek, siparişleri takip etmek ve hesaplarını yönetmek için self-servis portal sunun.\"}}', 'Secure Client Portal', 'Empower your customers with self-service. Provide a dedicated, branded login portal where clients can view past invoices, track current orders, and make secure payments 24/7.', 'bi bi-person-badge', NULL, 8, 1, '2026-04-26 02:26:36', '2026-04-27 12:01:06'),
(10, NULL, 'Automated Invoicing & Seamless Payments', 'Set up recurring invoices and automatic payment reminders so you never have to chase a client again. \r\n\r\nAccept credit cards, ACH, and global payments instantly with our secure gateway integrations (Stripe, PayPal, and more).', 'bi bi-cash-coin', NULL, 9, 1, '2026-04-27 12:03:28', '2026-04-27 12:03:44'),
(11, NULL, 'Real-Time Analytics', 'Visualize your cash flow, track outstanding balances, and forecast your monthly revenue with our intuitive dashboard.', 'bi bi-bar-chart', NULL, 10, 1, '2026-04-27 12:04:37', '2026-04-27 12:04:50');

-- --------------------------------------------------------

--
-- Table structure for table `landing_features_section`
--

CREATE TABLE `landing_features_section` (
  `id` bigint UNSIGNED NOT NULL,
  `translations` json DEFAULT NULL,
  `section_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_subtitle` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_features_section`
--

INSERT INTO `landing_features_section` (`id`, `translations`, `section_title`, `section_subtitle`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\": {\"section_title\": \"كل ما تحتاجه\", \"section_subtitle\": \"ميزات قوية لإدارة جميع عمليات المخزون من مكان واحد.\"}, \"bn\": {\"section_title\": \"আপনার যা কিছু প্রয়োজন\", \"section_subtitle\": \"একটি জায়গা থেকে আপনার সম্পূর্ণ ইনভেন্টরি অপারেশন চালানোর জন্য শক্তিশালী বৈশিষ্ট্য।\"}, \"de\": {\"section_title\": \"Alles, was Sie brauchen\", \"section_subtitle\": \"Leistungsstarke Funktionen zur Verwaltung Ihres gesamten Inventarbetriebs von einem Ort aus.\"}, \"es\": {\"section_title\": \"Todo lo que necesitas\", \"section_subtitle\": \"Funciones potentes para gestionar todas tus operaciones de inventario desde un solo lugar.\"}, \"fr\": {\"section_title\": \"Tout ce dont vous avez besoin\", \"section_subtitle\": \"Des fonctionnalités puissantes pour gérer l\'ensemble de vos opérations d\'inventaire depuis un seul endroit.\"}, \"hi\": {\"section_title\": \"आपको जो कुछ भी चाहिए\", \"section_subtitle\": \"एक ही स्थान से अपने पूरे इन्वेंट्री संचालन को चलाने के लिए शक्तिशाली सुविधाएं।\"}, \"pt\": {\"section_title\": \"Tudo o que você precisa\", \"section_subtitle\": \"Recursos poderosos para gerenciar toda a sua operação de inventário em um só lugar.\"}, \"tr\": {\"section_title\": \"İhtiyacınız olan her şey\", \"section_subtitle\": \"Tüm envanter operasyonlarınızı tek bir yerden yönetmek için güçlü özellikler.\"}}', 'Everything You Need', 'From tracking inventory across multiple locations to processing in-store and online sales, StaxMyBill gives you complete control over your operations.', 1, '2026-04-26 02:26:36', '2026-04-27 11:58:46');

-- --------------------------------------------------------

--
-- Table structure for table `landing_footer`
--

CREATE TABLE `landing_footer` (
  `id` bigint UNSIGNED NOT NULL,
  `translations` json DEFAULT NULL,
  `footer_about` text COLLATE utf8mb4_unicode_ci,
  `copyright_text` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `facebook` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `show_admin_login` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_footer`
--

INSERT INTO `landing_footer` (`id`, `translations`, `footer_about`, `copyright_text`, `contact_email`, `contact_phone`, `address`, `facebook`, `twitter`, `linkedin`, `instagram`, `youtube`, `show_admin_login`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\": {\"footer_about\": \"Stocky هي منصة حديثة لإدارة المخزون مصممة للشركات بجميع أحجامها.\", \"copyright_text\": \"© 2026 StaxMyBill. جميع الحقوق محفوظة.\"}, \"bn\": {\"footer_about\": \"Stocky সকল আকারের ব্যবসার জন্য নির্মিত একটি আধুনিক ইনভেন্টরি ও স্টক ম্যানেজমেন্ট প্ল্যাটফর্ম।\", \"copyright_text\": \"© 2026 StaxMyBill। সর্বস্বত্ব সংরক্ষিত।\"}, \"de\": {\"footer_about\": \"Stocky ist eine moderne Inventar- und Bestandsverwaltungsplattform für Unternehmen jeder Größe.\", \"copyright_text\": \"© 2026 StaxMyBill. Alle Rechte vorbehalten.\"}, \"es\": {\"footer_about\": \"Stocky es una plataforma moderna de gestión de inventario y stock diseñada para empresas de todos los tamaños.\", \"copyright_text\": \"© 2026 StaxMyBill. Todos los derechos reservados.\"}, \"fr\": {\"footer_about\": \"Stocky est une plateforme moderne de gestion d\'inventaire et de stock conçue pour les entreprises de toutes tailles.\", \"copyright_text\": \"© 2026 StaxMyBill. Tous droits réservés.\"}, \"hi\": {\"footer_about\": \"Stocky हर आकार के व्यवसायों के लिए बनाया गया एक आधुनिक इन्वेंट्री और स्टॉक प्रबंधन प्लेटफ़ॉर्म है।\", \"copyright_text\": \"© 2026 StaxMyBill। सर्वाधिकार सुरक्षित।\"}, \"pt\": {\"footer_about\": \"Stocky é uma plataforma moderna de gestão de inventário e estoque projetada para empresas de todos os tamanhos.\", \"copyright_text\": \"© 2026 StaxMyBill. Todos os direitos reservados.\"}, \"tr\": {\"footer_about\": \"Stocky, her büyüklükteki işletme için tasarlanmış modern bir envanter ve stok yönetim platformudur.\", \"copyright_text\": \"© 2026 StaxMyBill. Tüm hakları saklıdır.\"}}', 'StaxMyBill is a modern complete inventory and stock management platform built for businesses of every size.', '© 2026 StaxMyBill - A Unit of SSR Labs - All rights reserved.', 'query@staxmybill.com', '(+91) 9905355042', 'Godda, Jharkhand, India - 814133', NULL, NULL, NULL, NULL, NULL, 0, '2026-04-26 02:26:36', '2026-04-27 13:05:02');

-- --------------------------------------------------------

--
-- Table structure for table `landing_hero`
--

CREATE TABLE `landing_hero` (
  `id` bigint UNSIGNED NOT NULL,
  `translations` json DEFAULT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtitle` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `primary_button_text` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_button_url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_button_text` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_button_url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `background_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_hero`
--

INSERT INTO `landing_hero` (`id`, `translations`, `title`, `subtitle`, `description`, `primary_button_text`, `primary_button_url`, `secondary_button_text`, `secondary_button_url`, `hero_image`, `background_image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\": {\"title\": \"أدر مخزونك بذكاء أكبر\", \"subtitle\": \"منصة متكاملة لإدارة المخزون\", \"description\": \"قم بتبسيط عمليات المستودع، وتتبع المخزون في الوقت الفعلي، ونمِّ أعمالك باستخدام نقاط بيع قوية والفوترة ودعم المواقع المتعددة.\", \"primary_button_text\": \"ابدأ مجانًا\", \"secondary_button_text\": \"اعرف المزيد\"}, \"bn\": {\"title\": \"আপনার ইনভেন্টরি আরও স্মার্টভাবে পরিচালনা করুন\", \"subtitle\": \"অল-ইন-ওয়ান স্টক ম্যানেজমেন্ট প্ল্যাটফর্ম\", \"description\": \"আপনার গুদাম পরিচালনা সহজ করুন, রিয়েল টাইমে স্টক ট্র্যাক করুন এবং শক্তিশালী POS, ইনভয়েসিং এবং মাল্টি-লোকেশন সাপোর্ট দিয়ে আপনার ব্যবসা বাড়ান।\", \"primary_button_text\": \"বিনামূল্যে শুরু করুন\", \"secondary_button_text\": \"আরও জানুন\"}, \"de\": {\"title\": \"Verwalten Sie Ihr Inventar intelligenter\", \"subtitle\": \"All-in-One Bestandsverwaltungsplattform\", \"description\": \"Optimieren Sie Ihre Lagerabläufe, verfolgen Sie Bestände in Echtzeit und wachsen Sie mit leistungsstarkem POS, Rechnungsstellung und Multi-Standort-Unterstützung.\", \"primary_button_text\": \"Kostenlos starten\", \"secondary_button_text\": \"Mehr erfahren\"}, \"es\": {\"title\": \"Gestiona tu inventario de forma más inteligente\", \"subtitle\": \"Plataforma integral de gestión de stock\", \"description\": \"Optimiza las operaciones de tu almacén, rastrea el stock en tiempo real y haz crecer tu negocio con un potente POS, facturación y soporte multi-ubicación.\", \"primary_button_text\": \"Comenzar gratis\", \"secondary_button_text\": \"Más información\"}, \"fr\": {\"title\": \"Gérez votre inventaire plus intelligemment\", \"subtitle\": \"Plateforme de gestion de stock tout-en-un\", \"description\": \"Rationalisez vos opérations d\'entrepôt, suivez les stocks en temps réel et développez votre entreprise grâce à un POS puissant, la facturation et la gestion multi-sites.\", \"primary_button_text\": \"Commencer gratuitement\", \"secondary_button_text\": \"En savoir plus\"}, \"hi\": {\"title\": \"अपनी इन्वेंट्री को स्मार्ट तरीके से प्रबंधित करें\", \"subtitle\": \"ऑल-इन-वन स्टॉक प्रबंधन प्लेटफ़ॉर्म\", \"description\": \"अपने गोदाम संचालन को सुव्यवस्थित करें, रीयल टाइम में स्टॉक ट्रैक करें, और शक्तिशाली POS, इनवॉइसिंग और मल्टी-लोकेशन सपोर्ट के साथ अपना व्यवसाय बढ़ाएं।\", \"primary_button_text\": \"मुफ्त में शुरू करें\", \"secondary_button_text\": \"और जानें\"}, \"pt\": {\"title\": \"Gerencie seu inventário de forma mais inteligente\", \"subtitle\": \"Plataforma completa de gestão de estoque\", \"description\": \"Simplifique as operações do seu armazém, rastreie o estoque em tempo real e expanda seus negócios com POS poderoso, faturamento e suporte multi-localização.\", \"primary_button_text\": \"Comece gratuitamente\", \"secondary_button_text\": \"Saiba mais\"}, \"tr\": {\"title\": \"Envanterinizi daha akıllı yönetin\", \"subtitle\": \"Hepsi bir arada stok yönetim platformu\", \"description\": \"Depo operasyonlarınızı kolaylaştırın, stoku gerçek zamanlı takip edin ve güçlü POS, faturalama ve çoklu lokasyon desteğiyle işinizi büyütün.\", \"primary_button_text\": \"Ücretsiz başlayın\", \"secondary_button_text\": \"Daha fazla bilgi\"}}', 'Simplify Your Billing. Maximize Your Revenue.', 'All-in-One Merchant SaaS', 'StaxMyBill is the all-in-one invoicing and payment tracking platform that helps you get paid faster. Automate your billing, track expenses, and focus on what you do best.', 'Register for Free', '/register', 'Pricing', '#pricing', NULL, NULL, 0, '2026-04-26 02:26:36', '2026-04-27 11:55:16');

-- --------------------------------------------------------

--
-- Table structure for table `landing_how_it_works_section`
--

CREATE TABLE `landing_how_it_works_section` (
  `id` bigint UNSIGNED NOT NULL,
  `section_label` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_subtitle` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_how_it_works_section`
--

INSERT INTO `landing_how_it_works_section` (`id`, `section_label`, `section_title`, `section_subtitle`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'How It Works', 'A platform designed around transparency and trust.', 'We believe your billing and management software should adapt to your business, not the other way around. Here is how we ensure a fair, secure, and hassle-free experience.', 1, '2026-04-26 02:26:36', '2026-04-27 12:13:29');

-- --------------------------------------------------------

--
-- Table structure for table `landing_how_it_works_steps`
--

CREATE TABLE `landing_how_it_works_steps` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon_color` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT 'green',
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_how_it_works_steps`
--

INSERT INTO `landing_how_it_works_steps` (`id`, `title`, `description`, `icon`, `icon_color`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Plan updates apply instantly', 'When your business grows, your software shouldn\'t hold you back. Upgrade your plan and gain access to advanced features like POS and Multi-Warehouse immediately - no waiting for the next billing cycle', 'bi bi-arrow-repeat', 'purple', 1, 1, '2026-04-26 02:26:36', '2026-04-27 12:12:55'),
(2, 'Price changes are fair', 'We automatically prorate your billing. Whether you are adding a new team member mid-month or upgrading your tier, you only pay for exactly what you use, when you use it.', 'bi bi-credit-card', 'blue', 2, 1, '2026-04-26 02:26:36', '2026-04-27 12:14:00'),
(3, 'Plans cannot disappear on you', 'We respect our early adopters. If we ever update our pricing models or introduce new tiers, you are grandfathered in. The plan you sign up for is yours to keep.', 'bi bi-shield-check', 'blue', 3, 1, '2026-04-26 02:26:36', '2026-04-27 12:14:19'),
(4, 'Your data is encrypted & secure', 'Security is our top priority. Your financial data, inventory logs, and customer details are heavily encrypted, securely backed up, and strictly isolated from other users.', 'bi bi-database-lock', 'purple', 4, 1, '2026-04-26 02:26:36', '2026-04-27 12:14:44'),
(5, 'Try before you buy', 'Never pay for software you haven\'t tested. Enjoy a fully-featured free trial to connect your WooCommerce store, test our POS, and explore our real-time reports completely risk-free.', 'bi bi-clock-history', 'teal', 5, 1, '2026-04-26 02:26:36', '2026-04-27 12:15:00'),
(6, 'Upgrade or downgrade your plan anytime', 'No long-term contracts or hidden lock-ins. Scale up during your busy season and scale down when things slow down. You are always in control of your subscription.', 'bi bi-arrow-up-circle', 'blue', 6, 1, '2026-04-26 02:26:36', '2026-04-27 12:15:22');

-- --------------------------------------------------------

--
-- Table structure for table `landing_pricing`
--

CREATE TABLE `landing_pricing` (
  `id` bigint UNSIGNED NOT NULL,
  `translations` json DEFAULT NULL,
  `section_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_subtitle` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `show_monthly_pricing` tinyint(1) NOT NULL DEFAULT '1',
  `show_yearly_pricing` tinyint(1) NOT NULL DEFAULT '1',
  `load_plans_from_database` tinyint(1) NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_pricing`
--

INSERT INTO `landing_pricing` (`id`, `translations`, `section_title`, `section_subtitle`, `show_monthly_pricing`, `show_yearly_pricing`, `load_plans_from_database`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\": {\"section_title\": \"أسعار بسيطة وشفافة\", \"section_subtitle\": \"اختر الخطة التي تناسب عملك. قم بالترقية أو التخفيض في أي وقت.\"}, \"bn\": {\"section_title\": \"সহজ, স্বচ্ছ মূল্য নির্ধারণ\", \"section_subtitle\": \"আপনার ব্যবসার জন্য উপযুক্ত প্ল্যান বেছে নিন। যেকোনো সময় আপগ্রেড বা ডাউনগ্রেড করুন।\"}, \"de\": {\"section_title\": \"Einfache, transparente Preisgestaltung\", \"section_subtitle\": \"Wählen Sie den Plan, der zu Ihrem Unternehmen passt. Jederzeit upgraden oder downgraden.\"}, \"es\": {\"section_title\": \"Precios simples y transparentes\", \"section_subtitle\": \"Elige el plan que se adapte a tu negocio. Sube o baja de nivel en cualquier momento.\"}, \"fr\": {\"section_title\": \"Tarification simple et transparente\", \"section_subtitle\": \"Choisissez le plan adapté à votre entreprise. Mettez à niveau ou rétrogradez à tout moment.\"}, \"hi\": {\"section_title\": \"सरल, पारदर्शी मूल्य निर्धारण\", \"section_subtitle\": \"अपने व्यवसाय के लिए उपयुक्त प्लान चुनें। कभी भी अपग्रेड या डाउनग्रेड करें।\"}, \"pt\": {\"section_title\": \"Preços simples e transparentes\", \"section_subtitle\": \"Escolha o plano que se adapta ao seu negócio. Faça upgrade ou downgrade a qualquer momento.\"}, \"tr\": {\"section_title\": \"Basit, şeffaf fiyatlandırma\", \"section_subtitle\": \"İşletmenize uygun planı seçin. İstediğiniz zaman yükseltin veya düşürün.\"}}', 'Simple, transparent pricing for businesses of all sizes', 'Choose the plan that fits your business. Upgrade or downgrade anytime, no questions asked. No Hidden charges.', 1, 1, 1, 1, '2026-04-26 02:26:36', '2026-04-27 12:06:34');

-- --------------------------------------------------------

--
-- Table structure for table `landing_privacy_policy`
--

CREATE TABLE `landing_privacy_policy` (
  `id` bigint UNSIGNED NOT NULL,
  `translations` json DEFAULT NULL,
  `introduction` text COLLATE utf8mb4_unicode_ci,
  `data_collection` text COLLATE utf8mb4_unicode_ci,
  `data_usage` text COLLATE utf8mb4_unicode_ci,
  `cookies_usage` text COLLATE utf8mb4_unicode_ci,
  `third_party` text COLLATE utf8mb4_unicode_ci,
  `data_protection` text COLLATE utf8mb4_unicode_ci,
  `user_rights` text COLLATE utf8mb4_unicode_ci,
  `contact_info` text COLLATE utf8mb4_unicode_ci,
  `last_updated` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_privacy_policy`
--

INSERT INTO `landing_privacy_policy` (`id`, `translations`, `introduction`, `data_collection`, `data_usage`, `cookies_usage`, `third_party`, `data_protection`, `user_rights`, `contact_info`, `last_updated`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\": {\"data_usage\": \"نستخدم المعلومات التي نجمعها لتقديم خدماتنا وصيانتها، ومعالجة المعاملات، وإرسال إشعارات مهمة، وتحسين منصتنا، والامتثال للالتزامات القانونية.\", \"third_party\": \"قد نشارك بياناتك مع مزودي خدمات طرف ثالث موثوقين يساعدوننا في تشغيل منصتنا ومعالجة المدفوعات وتحليل الاستخدام. هؤلاء المزودون ملزمون تعاقديًا بحماية بياناتك.\", \"user_rights\": \"لديك الحق في الوصول إلى بياناتك الشخصية أو تصحيحها أو حذفها. يمكنك أيضًا الاعتراض على المعالجة أو طلب نقل البيانات أو سحب الموافقة في أي وقت عن طريق الاتصال بنا.\", \"contact_info\": \"إذا كانت لديك أي أسئلة حول سياسة الخصوصية هذه، يرجى الاتصال بنا على:\", \"introduction\": \"نحن ملتزمون بحماية خصوصيتك. توضح سياسة الخصوصية هذه كيفية جمع معلوماتك واستخدامها والإفصاح عنها وحمايتها عند استخدام منصتنا.\", \"cookies_usage\": \"نستخدم ملفات تعريف الارتباط وتقنيات التتبع المماثلة لتحسين تجربة التصفح، وتحليل حركة المرور على الموقع، وتخصيص المحتوى. يمكنك التحكم في تفضيلات ملفات تعريف الارتباط من خلال إعدادات المتصفح أو أداة الموافقة الخاصة بنا.\", \"data_collection\": \"نجمع المعلومات التي تقدمها مباشرة، مثل اسمك وعنوان بريدك الإلكتروني واسم الشركة وتفاصيل الدفع عند التسجيل أو الاشتراك. كما نجمع تلقائيًا بيانات الاستخدام ومعلومات الجهاز وملفات تعريف الارتباط.\", \"data_protection\": \"نطبق إجراءات أمان متوافقة مع معايير الصناعة بما في ذلك التشفير والخوادم الآمنة وضوابط الوصول لحماية بياناتك الشخصية. يحتوي كل مساحة عمل على قاعدة بيانات معزولة خاصة بها لتحقيق أقصى فصل للبيانات.\"}, \"bn\": {\"data_usage\": \"আমরা সংগৃহীত তথ্য আমাদের সেবা প্রদান ও রক্ষণাবেক্ষণ, লেনদেন প্রক্রিয়াকরণ, গুরুত্বপূর্ণ বিজ্ঞপ্তি পাঠানো, আমাদের প্ল্যাটফর্ম উন্নত করা এবং আইনি বাধ্যবাধকতা মেনে চলার জন্য ব্যবহার করি।\", \"third_party\": \"আমরা বিশ্বস্ত তৃতীয় পক্ষের সেবা প্রদানকারীদের সাথে আপনার ডেটা ভাগ করতে পারি যারা আমাদের প্ল্যাটফর্ম পরিচালনা, পেমেন্ট প্রক্রিয়াকরণ এবং ব্যবহার বিশ্লেষণে সহায়তা করে। এই প্রদানকারীরা আপনার ডেটা সুরক্ষিত রাখতে চুক্তিবদ্ধ।\", \"user_rights\": \"আপনার ব্যক্তিগত ডেটা অ্যাক্সেস, সংশোধন বা মুছে ফেলার অধিকার আছে। আপনি প্রক্রিয়াকরণে আপত্তি জানাতে, ডেটা পোর্টেবিলিটির অনুরোধ করতে বা আমাদের সাথে যোগাযোগ করে যেকোনো সময় সম্মতি প্রত্যাহার করতে পারেন।\", \"contact_info\": \"এই গোপনীয়তা নীতি সম্পর্কে আপনার কোনো প্রশ্ন থাকলে, অনুগ্রহ করে আমাদের সাথে যোগাযোগ করুন:\", \"introduction\": \"আমরা আপনার গোপনীয়তা রক্ষায় প্রতিশ্রুতিবদ্ধ। এই গোপনীয়তা নীতি ব্যাখ্যা করে যে আপনি আমাদের প্ল্যাটফর্ম ব্যবহার করার সময় আমরা কীভাবে আপনার তথ্য সংগ্রহ, ব্যবহার, প্রকাশ এবং সুরক্ষিত করি।\", \"cookies_usage\": \"আমরা আপনার ব্রাউজিং অভিজ্ঞতা উন্নত করতে, সাইট ট্রাফিক বিশ্লেষণ করতে এবং বিষয়বস্তু ব্যক্তিগতকৃত করতে কুকিজ এবং অনুরূপ ট্র্যাকিং প্রযুক্তি ব্যবহার করি। আপনি আপনার ব্রাউজার সেটিংস বা আমাদের কুকি সম্মতি টুলের মাধ্যমে কুকি পছন্দগুলি নিয়ন্ত্রণ করতে পারেন।\", \"data_collection\": \"আমরা আপনার সরাসরি প্রদান করা তথ্য সংগ্রহ করি, যেমন আপনার নাম, ইমেল ঠিকানা, কোম্পানির নাম এবং নিবন্ধন বা সাবস্ক্রিপশনের সময় পেমেন্ট বিবরণ। আমরা স্বয়ংক্রিয়ভাবে ব্যবহারের ডেটা, ডিভাইস তথ্য এবং কুকিজও সংগ্রহ করি।\", \"data_protection\": \"আমরা আপনার ব্যক্তিগত ডেটা সুরক্ষিত করতে এনক্রিপশন, সুরক্ষিত সার্ভার এবং অ্যাক্সেস নিয়ন্ত্রণ সহ শিল্প-মানের নিরাপত্তা ব্যবস্থা প্রয়োগ করি। প্রতিটি টেন্যান্ট ওয়ার্কস্পেসে সর্বাধিক ডেটা পৃথকীকরণের জন্য নিজস্ব বিচ্ছিন্ন ডেটাবেস রয়েছে।\"}, \"de\": {\"data_usage\": \"Wir verwenden die gesammelten Informationen, um unsere Dienste bereitzustellen und zu pflegen, Transaktionen abzuwickeln, wichtige Benachrichtigungen zu senden, unsere Plattform zu verbessern und gesetzliche Verpflichtungen zu erfüllen.\", \"third_party\": \"Wir können Ihre Daten mit vertrauenswürdigen Drittanbietern teilen, die uns beim Betrieb unserer Plattform, der Zahlungsabwicklung und der Nutzungsanalyse unterstützen. Diese Anbieter sind vertraglich verpflichtet, Ihre Daten zu schützen.\", \"user_rights\": \"Sie haben das Recht, auf Ihre persönlichen Daten zuzugreifen, diese zu korrigieren oder zu löschen. Sie können auch der Verarbeitung widersprechen, Datenportabilität anfordern oder Ihre Einwilligung jederzeit widerrufen, indem Sie uns kontaktieren.\", \"contact_info\": \"Wenn Sie Fragen zu dieser Datenschutzrichtlinie haben, kontaktieren Sie uns bitte unter:\", \"introduction\": \"Wir verpflichten uns, Ihre Privatsphäre zu schützen. Diese Datenschutzrichtlinie erläutert, wie wir Ihre Informationen erfassen, verwenden, offenlegen und schützen, wenn Sie unsere Plattform nutzen.\", \"cookies_usage\": \"Wir verwenden Cookies und ähnliche Tracking-Technologien, um Ihr Browsing-Erlebnis zu verbessern, den Website-Verkehr zu analysieren und Inhalte zu personalisieren. Sie können die Cookie-Einstellungen über Ihre Browsereinstellungen oder unser Cookie-Consent-Tool steuern.\", \"data_collection\": \"Wir erfassen Informationen, die Sie direkt angeben, wie Ihren Namen, Ihre E-Mail-Adresse, Ihren Firmennamen und Zahlungsdetails bei der Registrierung oder dem Abonnement. Wir erfassen außerdem automatisch Nutzungsdaten, Geräteinformationen und Cookies.\", \"data_protection\": \"Wir implementieren branchenübliche Sicherheitsmaßnahmen einschließlich Verschlüsselung, sichere Server und Zugriffskontrollen zum Schutz Ihrer persönlichen Daten. Jeder Mandanten-Arbeitsbereich verfügt über eine eigene isolierte Datenbank für maximale Datentrennung.\"}, \"es\": {\"data_usage\": \"Utilizamos la información recopilada para proporcionar y mantener nuestros servicios, procesar transacciones, enviar notificaciones importantes, mejorar nuestra plataforma y cumplir con obligaciones legales.\", \"third_party\": \"Podemos compartir sus datos con proveedores de servicios de terceros de confianza que nos ayudan a operar nuestra plataforma, procesar pagos y analizar el uso. Estos proveedores están obligados contractualmente a proteger sus datos.\", \"user_rights\": \"Tiene derecho a acceder, corregir o eliminar sus datos personales. También puede oponerse al procesamiento, solicitar la portabilidad de datos o retirar su consentimiento en cualquier momento contactándonos.\", \"contact_info\": \"Si tiene alguna pregunta sobre esta Política de Privacidad, contáctenos en:\", \"introduction\": \"Nos comprometemos a proteger su privacidad. Esta Política de Privacidad explica cómo recopilamos, usamos, divulgamos y protegemos su información cuando utiliza nuestra plataforma.\", \"cookies_usage\": \"Utilizamos cookies y tecnologías de seguimiento similares para mejorar su experiencia de navegación, analizar el tráfico del sitio y personalizar el contenido. Puede controlar las preferencias de cookies a través de la configuración de su navegador o nuestra herramienta de consentimiento.\", \"data_collection\": \"Recopilamos la información que proporciona directamente, como su nombre, dirección de correo electrónico, nombre de la empresa y detalles de pago al registrarse o suscribirse. También recopilamos automáticamente datos de uso, información del dispositivo y cookies.\", \"data_protection\": \"Implementamos medidas de seguridad estándar de la industria, incluyendo cifrado, servidores seguros y controles de acceso para proteger sus datos personales. Cada espacio de trabajo tiene su propia base de datos aislada para máxima separación de datos.\"}, \"fr\": {\"data_usage\": \"Nous utilisons les informations collectées pour fournir et maintenir nos services, traiter les transactions, envoyer des notifications importantes, améliorer notre plateforme et respecter nos obligations légales.\", \"third_party\": \"Nous pouvons partager vos données avec des prestataires de services tiers de confiance qui nous aident à exploiter notre plateforme, traiter les paiements et analyser l\'utilisation. Ces prestataires sont contractuellement tenus de protéger vos données.\", \"user_rights\": \"Vous avez le droit d\'accéder, de corriger ou de supprimer vos données personnelles. Vous pouvez également vous opposer au traitement, demander la portabilité des données ou retirer votre consentement à tout moment en nous contactant.\", \"contact_info\": \"Si vous avez des questions concernant cette politique de confidentialité, veuillez nous contacter à :\", \"introduction\": \"Nous nous engageons à protéger votre vie privée. Cette politique de confidentialité explique comment nous collectons, utilisons, divulguons et protégeons vos informations lorsque vous utilisez notre plateforme.\", \"cookies_usage\": \"Nous utilisons des cookies et des technologies de suivi similaires pour améliorer votre expérience de navigation, analyser le trafic du site et personnaliser le contenu. Vous pouvez contrôler les préférences de cookies via les paramètres de votre navigateur ou notre outil de consentement.\", \"data_collection\": \"Nous collectons les informations que vous fournissez directement, telles que votre nom, adresse e-mail, nom de l\'entreprise et détails de paiement lors de votre inscription ou abonnement. Nous collectons également automatiquement des données d\'utilisation, des informations sur l\'appareil et des cookies.\", \"data_protection\": \"Nous mettons en œuvre des mesures de sécurité conformes aux normes de l\'industrie, notamment le chiffrement, des serveurs sécurisés et des contrôles d\'accès pour protéger vos données personnelles. Chaque espace de travail dispose de sa propre base de données isolée pour une séparation maximale des données.\"}, \"hi\": {\"data_usage\": \"हम एकत्रित जानकारी का उपयोग अपनी सेवाएँ प्रदान करने और बनाए रखने, लेनदेन संसाधित करने, महत्वपूर्ण सूचनाएँ भेजने, अपने प्लेटफ़ॉर्म को बेहतर बनाने और कानूनी दायित्वों का पालन करने के लिए करते हैं।\", \"third_party\": \"हम आपके डेटा को विश्वसनीय तृतीय-पक्ष सेवा प्रदाताओं के साथ साझा कर सकते हैं जो हमारे प्लेटफ़ॉर्म को संचालित करने, भुगतान संसाधित करने और उपयोग का विश्लेषण करने में हमारी सहायता करते हैं। ये प्रदाता आपके डेटा की सुरक्षा के लिए अनुबंधित रूप से बाध्य हैं।\", \"user_rights\": \"आपको अपने व्यक्तिगत डेटा तक पहुँचने, उसे सही करने या हटाने का अधिकार है। आप प्रसंस्करण पर आपत्ति भी कर सकते हैं, डेटा पोर्टेबिलिटी का अनुरोध कर सकते हैं, या हमसे संपर्क करके किसी भी समय सहमति वापस ले सकते हैं।\", \"contact_info\": \"यदि इस गोपनीयता नीति के बारे में आपके कोई प्रश्न हैं, तो कृपया हमसे संपर्क करें:\", \"introduction\": \"हम आपकी गोपनीयता की रक्षा के लिए प्रतिबद्ध हैं। यह गोपनीयता नीति बताती है कि जब आप हमारे प्लेटफ़ॉर्म का उपयोग करते हैं तो हम आपकी जानकारी कैसे एकत्र, उपयोग, प्रकट और सुरक्षित करते हैं।\", \"cookies_usage\": \"हम आपके ब्राउज़िंग अनुभव को बेहतर बनाने, साइट ट्रैफ़िक का विश्लेषण करने और सामग्री को वैयक्तिकृत करने के लिए कुकीज़ और समान ट्रैकिंग तकनीकों का उपयोग करते हैं। आप अपनी ब्राउज़र सेटिंग्स या हमारे कुकी सहमति टूल के माध्यम से कुकी प्राथमिकताओं को नियंत्रित कर सकते हैं।\", \"data_collection\": \"हम वह जानकारी एकत्र करते हैं जो आप सीधे प्रदान करते हैं, जैसे आपका नाम, ईमेल पता, कंपनी का नाम और पंजीकरण या सदस्यता के समय भुगतान विवरण। हम स्वचालित रूप से उपयोग डेटा, डिवाइस जानकारी और कुकीज़ भी एकत्र करते हैं।\", \"data_protection\": \"हम आपके व्यक्तिगत डेटा की सुरक्षा के लिए एन्क्रिप्शन, सुरक्षित सर्वर और एक्सेस नियंत्रण सहित उद्योग-मानक सुरक्षा उपाय लागू करते हैं। प्रत्येक टेनेंट कार्यक्षेत्र में अधिकतम डेटा पृथक्करण के लिए अपना स्वयं का पृथक डेटाबेस होता है।\"}, \"pt\": {\"data_usage\": \"Utilizamos as informações coletadas para fornecer e manter nossos serviços, processar transações, enviar notificações importantes, melhorar nossa plataforma e cumprir obrigações legais.\", \"third_party\": \"Podemos compartilhar seus dados com provedores de serviços terceirizados confiáveis que nos ajudam a operar nossa plataforma, processar pagamentos e analisar o uso. Esses provedores são contratualmente obrigados a proteger seus dados.\", \"user_rights\": \"Você tem o direito de acessar, corrigir ou excluir seus dados pessoais. Também pode se opor ao processamento, solicitar a portabilidade dos dados ou retirar seu consentimento a qualquer momento entrando em contato conosco.\", \"contact_info\": \"Se você tiver alguma dúvida sobre esta Política de Privacidade, entre em contato conosco:\", \"introduction\": \"Estamos comprometidos em proteger sua privacidade. Esta Política de Privacidade explica como coletamos, usamos, divulgamos e protegemos suas informações quando você utiliza nossa plataforma.\", \"cookies_usage\": \"Utilizamos cookies e tecnologias de rastreamento semelhantes para melhorar sua experiência de navegação, analisar o tráfego do site e personalizar o conteúdo. Você pode controlar as preferências de cookies através das configurações do seu navegador ou nossa ferramenta de consentimento.\", \"data_collection\": \"Coletamos as informações que você fornece diretamente, como seu nome, endereço de e-mail, nome da empresa e detalhes de pagamento ao se registrar ou assinar. Também coletamos automaticamente dados de uso, informações do dispositivo e cookies.\", \"data_protection\": \"Implementamos medidas de segurança padrão da indústria, incluindo criptografia, servidores seguros e controles de acesso para proteger seus dados pessoais. Cada espaço de trabalho possui seu próprio banco de dados isolado para máxima separação de dados.\"}, \"tr\": {\"data_usage\": \"Toplanan bilgileri hizmetlerimizi sağlamak ve sürdürmek, işlemleri gerçekleştirmek, önemli bildirimler göndermek, platformumuzu iyileştirmek ve yasal yükümlülüklerimizi yerine getirmek için kullanırız.\", \"third_party\": \"Platformumuzu işletmemize, ödemeleri işlememize ve kullanımı analiz etmemize yardımcı olan güvenilir üçüncü taraf hizmet sağlayıcılarıyla verilerinizi paylaşabiliriz. Bu sağlayıcılar verilerinizi korumakla sözleşmesel olarak yükümlüdür.\", \"user_rights\": \"Kişisel verilerinize erişme, düzeltme veya silme hakkına sahipsiniz. Ayrıca işlemeye itiraz edebilir, veri taşınabilirliği talep edebilir veya bizimle iletişime geçerek istediğiniz zaman onayınızı geri çekebilirsiniz.\", \"contact_info\": \"Bu Gizlilik Politikası hakkında herhangi bir sorunuz varsa, lütfen bizimle iletişime geçin:\", \"introduction\": \"Gizliliğinizi korumaya kararlıyız. Bu Gizlilik Politikası, platformumuzu kullandığınızda bilgilerinizi nasıl topladığımızı, kullandığımızı, ifşa ettiğimizi ve koruduğumuzu açıklar.\", \"cookies_usage\": \"Tarama deneyiminizi geliştirmek, site trafiğini analiz etmek ve içeriği kişiselleştirmek için çerezler ve benzer izleme teknolojileri kullanırız. Çerez tercihlerinizi tarayıcı ayarlarınız veya çerez onay aracımız aracılığıyla kontrol edebilirsiniz.\", \"data_collection\": \"Kayıt olurken veya abone olurken adınız, e-posta adresiniz, şirket adınız ve ödeme bilgileriniz gibi doğrudan sağladığınız bilgileri toplarız. Ayrıca kullanım verilerini, cihaz bilgilerini ve çerezleri otomatik olarak toplarız.\", \"data_protection\": \"Kişisel verilerinizi korumak için şifreleme, güvenli sunucular ve erişim kontrolleri dahil endüstri standardı güvenlik önlemleri uyguluyoruz. Her kiracı çalışma alanı, maksimum veri ayrımı için kendi izole veritabanına sahiptir.\"}}', 'We are committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our platform.', 'We collect information you provide directly, such as your name, email address, company name, and payment details when you register or subscribe. We also collect usage data, device information, and cookies automatically.', 'We use the information we collect to provide and maintain our services, process transactions, send important notifications, improve our platform, and comply with legal obligations.', 'We use cookies and similar tracking technologies to enhance your browsing experience, analyze site traffic, and personalize content. You can control cookie preferences through your browser settings or our cookie consent tool.', 'We may share your data with trusted third-party service providers who assist us in operating our platform, processing payments, and analyzing usage. These providers are contractually obligated to protect your data.', 'We implement industry-standard security measures including encryption, secure servers, and access controls to protect your personal data. Each tenant workspace has its own isolated database for maximum data separation.', 'You have the right to access, correct, or delete your personal data. You can also object to processing, request data portability, or withdraw consent at any time by contacting us.', 'If you have any questions about this Privacy Policy, please contact us at:', '2026-04-26', 1, '2026-04-26 02:26:36', '2026-04-26 02:26:36');

-- --------------------------------------------------------

--
-- Table structure for table `landing_seo`
--

CREATE TABLE `landing_seo` (
  `id` bigint UNSIGNED NOT NULL,
  `translations` json DEFAULT NULL,
  `meta_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text COLLATE utf8mb4_unicode_ci,
  `og_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `favicon` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_seo`
--

INSERT INTO `landing_seo` (`id`, `translations`, `meta_title`, `meta_description`, `meta_keywords`, `og_image`, `favicon`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\": {\"meta_title\": \"StaxMyBill — منصة إدارة المخزون والمستودعات\", \"meta_keywords\": \"إدارة المخزون, إدارة المستودعات, نقاط البيع, مستودع, متعدد المواقع, SaaS\", \"meta_description\": \"أدر المخزون والمستودعات ونقاط البيع والمشتريات والمبيعات من منصة واحدة قوية. ابدأ تجربتك المجانية اليوم.\"}, \"bn\": {\"meta_title\": \"StaxMyBill — ইনভেন্টরি ও স্টক ম্যানেজমেন্ট প্ল্যাটফর্ম\", \"meta_keywords\": \"ইনভেন্টরি ম্যানেজমেন্ট, স্টক ম্যানেজমেন্ট, POS, গুদাম, মাল্টি-লোকেশন, SaaS\", \"meta_description\": \"একটি শক্তিশালী প্ল্যাটফর্ম থেকে ইনভেন্টরি, গুদাম, POS, ক্রয় এবং বিক্রয় পরিচালনা করুন। আজই আপনার বিনামূল্যে ট্রায়াল শুরু করুন।\"}, \"de\": {\"meta_title\": \"StaxMyBill — Inventar- und Bestandsverwaltungsplattform\", \"meta_keywords\": \"Inventarverwaltung, Bestandsverwaltung, POS, Lager, Multi-Standort, SaaS\", \"meta_description\": \"Verwalten Sie Inventar, Lager, POS, Einkäufe und Verkäufe über eine einzige leistungsstarke Plattform. Starten Sie noch heute Ihre kostenlose Testversion.\"}, \"es\": {\"meta_title\": \"StaxMyBill — Plataforma de gestión de inventario y stock\", \"meta_keywords\": \"gestión de inventario, gestión de stock, POS, almacén, multi-ubicación, SaaS\", \"meta_description\": \"Gestiona inventario, almacenes, POS, compras y ventas desde una sola plataforma potente. Comienza tu prueba gratuita hoy.\"}, \"fr\": {\"meta_title\": \"StaxMyBill — Plateforme de gestion d\'inventaire et de stock\", \"meta_keywords\": \"gestion d\'inventaire, gestion de stock, POS, entrepôt, multi-sites, SaaS\", \"meta_description\": \"Gérez l\'inventaire, les entrepôts, le POS, les achats et les ventes depuis une seule plateforme puissante. Commencez votre essai gratuit aujourd\'hui.\"}, \"hi\": {\"meta_title\": \"StaxMyBill — इन्वेंट्री और स्टॉक प्रबंधन प्लेटफ़ॉर्म\", \"meta_keywords\": \"इन्वेंट्री प्रबंधन, स्टॉक प्रबंधन, POS, गोदाम, मल्टी-लोकेशन, SaaS\", \"meta_description\": \"एक शक्तिशाली प्लेटफ़ॉर्म से इन्वेंट्री, गोदाम, POS, खरीद और बिक्री प्रबंधित करें। आज ही अपना मुफ्त परीक्षण शुरू करें।\"}, \"pt\": {\"meta_title\": \"StaxMyBill — Plataforma de gestão de inventário e estoque\", \"meta_keywords\": \"gestão de inventário, gestão de estoque, PDV, armazém, multi-localização, SaaS\", \"meta_description\": \"Gerencie inventário, armazéns, PDV, compras e vendas em uma única plataforma poderosa. Comece seu teste gratuito hoje.\"}, \"tr\": {\"meta_title\": \"StaxMyBill — Envanter ve Stok Yönetim Platformu\", \"meta_keywords\": \"envanter yönetimi, stok yönetimi, POS, depo, çoklu lokasyon, SaaS\", \"meta_description\": \"Tek bir güçlü platformdan envanter, depo, POS, satın alma ve satışları yönetin. Ücretsiz denemenizi bugün başlatın.\"}}', 'StaxMyBill - SaaS to provide complete management & sales', 'Manage inventory, warehouses, POS, purchases, invoice, staff management and sales, everything at one place. Start your free trial today...', 'billing, inventory management, stock management, POS, warehouse, multi-location, saas', 'images/super/69edcdd603472_Untitled__48_x_48_px_.png', 'images/super/69edcdd60363e_Untitled__48_x_48_px_.png', '2026-04-26 02:26:36', '2026-04-26 03:04:22');

-- --------------------------------------------------------

--
-- Table structure for table `landing_stats`
--

CREATE TABLE `landing_stats` (
  `id` bigint UNSIGNED NOT NULL,
  `translations` json DEFAULT NULL,
  `value` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_stats`
--

INSERT INTO `landing_stats` (`id`, `translations`, `value`, `label`, `icon`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\": {\"label\": \"شركة\"}, \"bn\": {\"label\": \"ব্যবসা\"}, \"de\": {\"label\": \"Unternehmen\"}, \"es\": {\"label\": \"Empresas\"}, \"fr\": {\"label\": \"Entreprises\"}, \"hi\": {\"label\": \"व्यवसाय\"}, \"pt\": {\"label\": \"Empresas\"}, \"tr\": {\"label\": \"İşletme\"}}', '3100+', 'Businesses', 'bi bi-building', 1, 1, '2026-04-26 02:26:36', '2026-04-27 12:07:56'),
(2, '{\"ar\": {\"label\": \"منتج مُدار\"}, \"bn\": {\"label\": \"পরিচালিত আইটেম\"}, \"de\": {\"label\": \"Verwaltete Artikel\"}, \"es\": {\"label\": \"Artículos gestionados\"}, \"fr\": {\"label\": \"Articles gérés\"}, \"hi\": {\"label\": \"प्रबंधित आइटम\"}, \"pt\": {\"label\": \"Itens gerenciados\"}, \"tr\": {\"label\": \"Yönetilen ürün\"}}', '800K+', 'Stocks Managed', 'bi bi-box-seam', 2, 1, '2026-04-26 02:26:36', '2026-04-27 12:08:20'),
(3, '{\"ar\": {\"label\": \"وقت التشغيل\"}, \"bn\": {\"label\": \"আপটাইম\"}, \"de\": {\"label\": \"Verfügbarkeit\"}, \"es\": {\"label\": \"Tiempo activo\"}, \"fr\": {\"label\": \"Disponibilité\"}, \"hi\": {\"label\": \"अपटाइम\"}, \"pt\": {\"label\": \"Disponibilidade\"}, \"tr\": {\"label\": \"Çalışma süresi\"}}', '99.9%', 'Uptime', 'bi bi-shield-check', 3, 1, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(4, '{\"ar\": {\"label\": \"تقييم المستخدمين\"}, \"bn\": {\"label\": \"ব্যবহারকারী রেটিং\"}, \"de\": {\"label\": \"Nutzerbewertung\"}, \"es\": {\"label\": \"Valoración de usuarios\"}, \"fr\": {\"label\": \"Note utilisateurs\"}, \"hi\": {\"label\": \"उपयोगकर्ता रेटिंग\"}, \"pt\": {\"label\": \"Avaliação dos usuários\"}, \"tr\": {\"label\": \"Kullanıcı puanı\"}}', '4.8/5', 'Customer Rating', 'bi bi-star-fill', 4, 1, '2026-04-26 02:26:36', '2026-04-27 12:08:42');

-- --------------------------------------------------------

--
-- Table structure for table `landing_testimonials`
--

CREATE TABLE `landing_testimonials` (
  `id` bigint UNSIGNED NOT NULL,
  `translations` json DEFAULT NULL,
  `client_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `review` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint UNSIGNED NOT NULL DEFAULT '5',
  `avatar` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landing_testimonials`
--

INSERT INTO `landing_testimonials` (`id`, `translations`, `client_name`, `company_name`, `review`, `rating`, `avatar`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '{\"ar\": {\"review\": \"غيّر Stocky طريقة إدارتنا للمخزون عبر متاجرنا الثلاثة. تحديثات المخزون الفورية أنقذتنا من نفاد المخزون المستمر.\", \"client_name\": \"سارة جونسون\", \"company_name\": \"أوربان ريتيل\"}, \"bn\": {\"review\": \"Stocky আমাদের তিনটি দোকানে ইনভেন্টরি পরিচালনার ধরন পরিবর্তন করেছে। রিয়েল-টাইম স্টক আপডেট আমাদের ক্রমাগত স্টক-আউট থেকে বাঁচিয়েছে।\", \"client_name\": \"সারা জনসন\", \"company_name\": \"আর্বান রিটেইল কো.\"}, \"de\": {\"review\": \"Stocky hat die Art und Weise verändert, wie wir das Inventar in unseren drei Geschäften verwalten. Echtzeit-Bestandsaktualisierungen haben uns vor ständigen Engpässen bewahrt.\", \"client_name\": \"Sarah Johnson\", \"company_name\": \"Urban Retail Co.\"}, \"es\": {\"review\": \"Stocky transformó la forma en que gestionamos el inventario en nuestras tres tiendas. Las actualizaciones de stock en tiempo real nos salvaron de los desabastecimientos constantes.\", \"client_name\": \"Sarah Johnson\", \"company_name\": \"Urban Retail Co.\"}, \"fr\": {\"review\": \"Stocky a transformé notre façon de gérer l\'inventaire dans nos trois magasins. Les mises à jour de stock en temps réel nous ont sauvés des ruptures constantes.\", \"client_name\": \"Sarah Johnson\", \"company_name\": \"Urban Retail Co.\"}, \"hi\": {\"review\": \"Stocky ने हमारे तीन स्टोर में इन्वेंट्री प्रबंधन को बदल दिया। रीयल-टाइम स्टॉक अपडेट ने हमें लगातार स्टॉक-आउट से बचाया।\", \"client_name\": \"सारा जॉनसन\", \"company_name\": \"अर्बन रिटेल कंपनी\"}, \"pt\": {\"review\": \"O Stocky transformou a forma como gerenciamos o inventário em nossas três lojas. Atualizações de estoque em tempo real nos salvaram de rupturas constantes.\", \"client_name\": \"Sarah Johnson\", \"company_name\": \"Urban Retail Co.\"}, \"tr\": {\"review\": \"Stocky, üç mağazamızdaki envanter yönetim şeklimizi dönüştürdü. Gerçek zamanlı stok güncellemeleri bizi sürekli stok tükenmesinden kurtardı.\", \"client_name\": \"Sarah Johnson\", \"company_name\": \"Urban Retail Co.\"}}', 'Amit Verma', 'Commodities Wholesaler', 'इनका POS सिस्टम बहुत ही फ़ास्ट है और ऑनलाइन स्टोर सेटअप करना बहुत ही सरल था। मल्टी-वेयरहाउस फीचर ने हमारे स्टॉक को मैनेज करना बहुत आसान कर दिया है। मैं इसे हर व्यापारी को रिकमेंड करूँगा', 5, NULL, 1, 1, '2026-04-26 02:26:36', '2026-04-27 12:18:16'),
(2, '{\"ar\": {\"review\": \"ميزة المستودعات المتعددة غيّرت قواعد اللعبة. قللنا أخطاء النقل بنسبة 80% في الشهر الأول.\", \"client_name\": \"أحمد بن علي\", \"company_name\": \"ميدسبلاي دايركت\"}, \"bn\": {\"review\": \"মাল্টি-গুদাম ফিচারটি গেম-চেঞ্জার। আমরা প্রথম মাসেই ট্রান্সফার ত্রুটি 80% কমিয়ে এনেছি।\", \"client_name\": \"আহমেদ বেনালি\", \"company_name\": \"মেডসাপ্লাই ডিরেক্ট\"}, \"de\": {\"review\": \"Die Multi-Lager-Funktion ist bahnbrechend. Wir haben Transferfehler im ersten Monat um 80% reduziert.\", \"client_name\": \"Ahmed Benali\", \"company_name\": \"MedSupply Direct\"}, \"es\": {\"review\": \"La función multi-almacén es un cambio radical. Redujimos los errores de transferencia en un 80% en el primer mes.\", \"client_name\": \"Ahmed Benali\", \"company_name\": \"MedSupply Direct\"}, \"fr\": {\"review\": \"La fonctionnalité multi-entrepôt est révolutionnaire. Nous avons réduit les erreurs de transfert de 80% dès le premier mois.\", \"client_name\": \"Ahmed Benali\", \"company_name\": \"MedSupply Direct\"}, \"hi\": {\"review\": \"मल्टी-वेयरहाउस फीचर ने सब कुछ बदल दिया। हमने पहले महीने में ट्रांसफर त्रुटियों को 80% कम कर दिया।\", \"client_name\": \"अहमद बेनाली\", \"company_name\": \"मेडसप्लाई डायरेक्ट\"}, \"pt\": {\"review\": \"O recurso multi-armazém é revolucionário. Reduzimos erros de transferência em 80% no primeiro mês.\", \"client_name\": \"Ahmed Benali\", \"company_name\": \"MedSupply Direct\"}, \"tr\": {\"review\": \"Çoklu depo özelliği oyunun kurallarını değiştirdi. İlk ayda transfer hatalarını %80 azalttık.\", \"client_name\": \"Ahmed Benali\", \"company_name\": \"MedSupply Direct\"}}', 'Nikhil Swamy', 'Spice Store Owner', 'StaxMyBill completely transformed how we handle our physical retail stores. The multi-warehouse sync and the Point of Sale (POS) system are flawless and keep our lines moving fast.', 5, NULL, 2, 1, '2026-04-26 02:26:36', '2026-04-27 12:20:21'),
(4, NULL, 'Manoj Sharma', 'Bhagyashree Family Store', 'StaxMyBill ने हमारे बिज़नेस को बहुत आसान बना दिया है। बिलिंग और इन्वेंटरी मैनेजमेंट अब चुटकियों का काम है। इसका इंटरफ़ेस इतना सरल है कि मेरा पूरा स्टाफ इसे आसानी से इस्तेमाल कर लेता है', 5, NULL, 4, 1, '2026-04-27 12:22:16', '2026-04-27 12:22:16');

-- --------------------------------------------------------

--
-- Table structure for table `mail_settings`
--

CREATE TABLE `mail_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `mail_mailer` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'smtp',
  `mail_host` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_port` smallint UNSIGNED NOT NULL DEFAULT '587',
  `mail_username` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_password` text COLLATE utf8mb4_unicode_ci,
  `mail_encryption` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT 'tls',
  `mail_from_address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_from_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mail_settings`
--

INSERT INTO `mail_settings` (`id`, `mail_mailer`, `mail_host`, `mail_port`, `mail_username`, `mail_password`, `mail_encryption`, `mail_from_address`, `mail_from_name`, `created_at`, `updated_at`) VALUES
(1, 'smtp', 'mail.staxmybill.com', 465, 'query@staxmybill.com', 'eyJpdiI6IjFVRDlTKzdnTGVneW5rZFpoRkNGc1E9PSIsInZhbHVlIjoiKzdsdThVSlV2MFMzV0VWaXROUTBqbHpuOU1LYlc5K0ZoVkNJenFKMXREcz0iLCJtYWMiOiJkZmI4OTk1ZmQ3YzIxMzllNjg3NTZiN2IwZGRjOTVhNjhmYzIzZjM3YjJkNWQ2YzUwZDc4MjRkNjA3OGU1YWViIiwidGFnIjoiIn0=', 'ssl', 'query@staxmybill.com', 'StaxMyBill', '2026-04-26 03:14:46', '2026-04-27 13:01:17');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2016_06_01_000001_create_oauth_auth_codes_table', 1),
(2, '2016_06_01_000002_create_oauth_access_tokens_table', 1),
(3, '2016_06_01_000003_create_oauth_refresh_tokens_table', 1),
(4, '2016_06_01_000004_create_oauth_clients_table', 1),
(5, '2016_06_01_000005_create_oauth_personal_access_clients_table', 1),
(6, '2021_03_08_020247_create_password_resets_table', 1),
(7, '2021_03_08_020247_create_users_table', 1),
(8, '2026_03_06_100000_create_tenants_table', 1),
(9, '2026_03_06_100001_create_domains_table', 1),
(10, '2026_03_06_100002_create_plans_table', 1),
(11, '2026_03_06_100003_create_tenant_subscriptions_table', 1),
(12, '2026_03_06_100004_create_tenant_billing_payments_table', 1),
(13, '2026_03_06_100005_add_status_to_tenants_table', 1),
(14, '2026_03_06_200000_create_central_users_table', 1),
(15, '2026_03_07_100001_create_landing_hero_table', 1),
(16, '2026_03_07_100002_create_landing_features_table', 1),
(17, '2026_03_07_100003_create_landing_pricing_table', 1),
(18, '2026_03_07_100004_create_landing_testimonials_table', 1),
(19, '2026_03_07_100005_create_landing_faqs_table', 1),
(20, '2026_03_07_100006_create_landing_cta_table', 1),
(21, '2026_03_07_100007_create_landing_footer_table', 1),
(22, '2026_03_07_100008_create_landing_seo_table', 1),
(23, '2026_03_08_100001_extend_tenant_billing_payments_table', 1),
(24, '2026_03_08_100002_create_payment_gateway_settings_table', 1),
(25, '2026_03_08_100004_add_subscription_billing_fields', 1),
(26, '2026_03_11_100000_create_pending_registrations_table', 1),
(27, '2026_03_11_200000_add_trial_fields_to_plans_table', 1),
(28, '2026_03_15_000001_add_cancelled_at_to_tenant_subscriptions', 1),
(29, '2026_03_18_100000_create_email_templates_table', 1),
(30, '2026_03_18_100001_create_mail_settings_table', 1),
(31, '2026_03_18_200000_seed_plan_ended_email_template', 1),
(32, '2026_03_18_300000_create_central_password_resets_table', 1),
(33, '2026_03_18_400000_create_general_settings_table', 1),
(34, '2026_03_19_100000_add_currency_code_to_general_settings_table', 1),
(35, '2026_03_19_100001_add_currency_symbol_to_general_settings_table', 1),
(36, '2026_03_19_200000_add_multi_currency_support', 1),
(37, '2026_03_20_100000_add_hosting_mode_to_general_settings_table', 1),
(38, '2026_03_20_200000_seed_tenant_email_templates', 1),
(39, '2026_03_23_022316_add_avatar_to_central_users_table', 1),
(40, '2026_03_27_011156_add_role_and_permissions_to_central_users_table', 1),
(41, '2026_03_27_012845_create_central_kb_tables', 1),
(42, '2026_03_27_100000_create_central_languages_table', 1),
(43, '2026_03_27_100001_add_translations_to_landing_tables', 1),
(44, '2026_03_27_144001_add_is_private_to_plans_table', 1),
(45, '2026_03_27_152052_create_email_template_translations_table', 1),
(46, '2026_03_28_100001_create_landing_stats_table', 1),
(47, '2026_03_29_100001_add_last_activity_at_to_tenants_table', 1),
(48, '2026_03_29_100002_add_show_admin_login_to_landing_footer_table', 1),
(49, '2026_04_04_100001_create_landing_privacy_policy_table', 1),
(50, '2026_04_05_100001_create_landing_how_it_works_table', 1),
(51, '2026_04_05_200000_add_offline_payment_support', 1),
(52, '2026_04_06_100000_add_landing_template_to_general_settings_table', 1),
(53, '2026_04_07_040229_create_cache_table', 1),
(54, '2026_04_07_145424_add_superseded_status_and_subscription_index_to_tenant_billing_payments', 1),
(55, '2026_04_08_100000_add_show_customizer_button_to_general_settings_table', 1),
(56, '2026_04_18_100000_create_custom_domains_table', 1),
(57, '2026_04_18_200000_add_show_site_name_to_general_settings_table', 1),
(58, '2026_04_18_210000_add_dashboard_footer_text_to_general_settings_table', 1),
(59, '2026_04_18_220000_create_system_logs_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `oauth_access_tokens`
--

CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `client_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_auth_codes`
--

CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `client_id` bigint UNSIGNED NOT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_clients`
--

CREATE TABLE `oauth_clients` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `secret` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oauth_clients`
--

INSERT INTO `oauth_clients` (`id`, `user_id`, `name`, `secret`, `provider`, `redirect`, `personal_access_client`, `password_client`, `revoked`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Laravel Personal Access Client', 'GhZE6nTfCwXr1Y0BnrII8nsO6FIumbeADkiNoEj2', NULL, 'https://staxmybill.com', 1, 0, 0, '2026-04-26 02:26:36', '2026-04-26 02:26:36'),
(2, NULL, 'Laravel Password Grant Client', 'nliHr91co3ZmP6RgHXFuvu5gO5fTtv7siimPcAf6', NULL, 'https://staxmybill.com', 0, 1, 0, '2026-04-26 02:26:36', '2026-04-26 02:26:36');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_personal_access_clients`
--

CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint UNSIGNED NOT NULL,
  `client_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oauth_personal_access_clients`
--

INSERT INTO `oauth_personal_access_clients` (`id`, `client_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-04-26 02:26:36', '2026-04-26 02:26:36');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_refresh_tokens`
--

CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_gateway_settings`
--

CREATE TABLE `payment_gateway_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `gateway` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `test_mode` tinyint(1) NOT NULL DEFAULT '1',
  `supported_currencies` json DEFAULT NULL,
  `default_currency` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `credentials` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_gateway_settings`
--

INSERT INTO `payment_gateway_settings` (`id`, `gateway`, `is_active`, `test_mode`, `supported_currencies`, `default_currency`, `credentials`, `created_at`, `updated_at`) VALUES
(1, 'offline', 1, 1, NULL, NULL, '[]', '2026-04-27 12:36:37', '2026-04-27 12:36:37');

-- --------------------------------------------------------

--
-- Table structure for table `pending_registrations`
--

CREATE TABLE `pending_registrations` (
  `id` bigint UNSIGNED NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subdomain` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `admin_email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `admin_password_hash` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plan_id` bigint UNSIGNED NOT NULL,
  `billing_cycle` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'monthly',
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
  `gateway_currency` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gateway_amount` decimal(12,2) DEFAULT NULL,
  `exchange_rate` decimal(16,8) DEFAULT NULL,
  `conversion_applied` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `gateway` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gateway_session_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gateway_payment_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_proof_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `tenant_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `yearly_price` decimal(12,2) DEFAULT NULL,
  `billing_interval` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'monthly',
  `limits` json DEFAULT NULL,
  `features` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_private` tinyint(1) NOT NULL DEFAULT '0',
  `is_trial` tinyint(1) NOT NULL DEFAULT '0',
  `trial_days` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`id`, `name`, `slug`, `price`, `yearly_price`, `billing_interval`, `limits`, `features`, `is_active`, `is_private`, `is_trial`, `trial_days`, `created_at`, `updated_at`) VALUES
(1, 'Starter - Trial', 'starter', 0.00, 0.00, 'monthly', '{\"max_users\": 1, \"max_products\": 100, \"max_customers\": 48, \"max_suppliers\": 10, \"max_warehouses\": 1}', '[\"pos\", \"transfers\"]', 1, 0, 1, 30, '2026-04-26 02:26:36', '2026-04-26 02:50:06'),
(2, 'Professional', 'professional', 999.00, 7999.00, 'monthly', '{\"max_users\": 5, \"max_products\": 500, \"max_customers\": 1500, \"max_suppliers\": 48, \"max_warehouses\": 2}', '[\"pos\", \"hrm\", \"accounting\", \"transfers\"]', 1, 0, 0, 0, '2026-04-26 02:26:36', '2026-04-26 02:51:21'),
(3, 'Enterprise', 'enterprise', 2499.00, 25000.00, 'monthly', '{\"max_suppliers\": 54, \"max_warehouses\": 15}', '[\"pos\", \"online_orders\", \"hrm\", \"accounting\", \"woocommerce\", \"transfers\", \"service_maintenance\", \"ai_reports\"]', 1, 0, 0, 0, '2026-04-26 02:26:36', '2026-04-26 02:52:59');

-- --------------------------------------------------------

--
-- Table structure for table `system_logs`
--

CREATE TABLE `system_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `severity` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'warning',
  `message` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `context` json DEFAULT NULL,
  `suggested_cause` text COLLATE utf8mb4_unicode_ci,
  `source` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unresolved',
  `resolved_by` bigint UNSIGNED DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `resolution_note` text COLLATE utf8mb4_unicode_ci,
  `occurred_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_logs`
--

INSERT INTO `system_logs` (`id`, `tenant_id`, `type`, `severity`, `message`, `context`, `suggested_cause`, `source`, `status`, `resolved_by`, `resolved_at`, `resolution_note`, `occurred_at`, `created_at`, `updated_at`) VALUES
(5, NULL, 'exception', 'critical', 'Call to undefined function exec()', '{\"file\": \"/home/staxmybi/public_html/app/Console/Commands/CentralDatabaseBackup.php\", \"line\": 55, \"trace\": \"#0 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(36): App\\\\Console\\\\Commands\\\\CentralDatabaseBackup->handle()\\n#1 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Container/Util.php(43): Illuminate\\\\Container\\\\BoundMethod::{closure:Illuminate\\\\Container\\\\BoundMethod::call():35}()\\n#2 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(96): Illuminate\\\\Container\\\\Util::unwrapIfClosure()\\n#3 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(35): Illuminate\\\\Container\\\\BoundMethod::callBoundMethod()\\n#4 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Container/Container.php(836): Illuminate\\\\Container\\\\BoundMethod::call()\\n#5 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Console/Command.php(211): Illuminate\\\\Container\\\\Container->call()\\n#6 /home/staxmybi/public_html/vendor/symfony/console/Command/Command.php(318): Illuminate\\\\Console\\\\Command->execute()\\n#7 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Console/Command.php(180): Symfony\\\\Component\\\\Console\\\\Command\\\\Command->run()\\n#8 /home/staxmybi/public_html/vendor/symfony/console/Application.php(1110): Illuminate\\\\Console\\\\Command->run()\\n#9 /home/staxmybi/public_html/vendor/symfony/console/Application.php(359): Symfony\\\\Component\\\\Console\\\\Application->doRunCommand()\\n#10 /home/staxmybi/public_html/vendor/symfony/console/Application.php(194): Symfony\\\\Component\\\\Console\\\\Application->doRun()\\n#11 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Console/Application.php(165): Symfony\\\\Component\\\\Console\\\\Application->run()\\n#12 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Foundation/Console/Kernel.php(426): Illuminate\\\\Console\\\\Application->call()\\n#13 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Support/Facades/Facade.php(363): Illuminate\\\\Foundation\\\\Console\\\\Kernel->call()\\n#14 /home/staxmybi/public_html/app/Http/Controllers/Central/Super/BackupController.php(23): Illuminate\\\\Support\\\\Facades\\\\Facade::__callStatic()\", \"exception\": \"Error\"}', NULL, 'exception_handler', 'resolved', 1, '2026-04-27 13:09:31', NULL, '2026-04-27 13:05:47', '2026-04-27 13:05:47', '2026-04-27 13:09:31'),
(6, NULL, 'exception', 'critical', 'Call to undefined function exec()', '{\"file\": \"/home/staxmybi/public_html/app/Console/Commands/CentralDatabaseBackup.php\", \"line\": 55, \"trace\": \"#0 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(36): App\\\\Console\\\\Commands\\\\CentralDatabaseBackup->handle()\\n#1 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Container/Util.php(43): Illuminate\\\\Container\\\\BoundMethod::{closure:Illuminate\\\\Container\\\\BoundMethod::call():35}()\\n#2 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(96): Illuminate\\\\Container\\\\Util::unwrapIfClosure()\\n#3 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(35): Illuminate\\\\Container\\\\BoundMethod::callBoundMethod()\\n#4 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Container/Container.php(836): Illuminate\\\\Container\\\\BoundMethod::call()\\n#5 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Console/Command.php(211): Illuminate\\\\Container\\\\Container->call()\\n#6 /home/staxmybi/public_html/vendor/symfony/console/Command/Command.php(318): Illuminate\\\\Console\\\\Command->execute()\\n#7 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Console/Command.php(180): Symfony\\\\Component\\\\Console\\\\Command\\\\Command->run()\\n#8 /home/staxmybi/public_html/vendor/symfony/console/Application.php(1110): Illuminate\\\\Console\\\\Command->run()\\n#9 /home/staxmybi/public_html/vendor/symfony/console/Application.php(359): Symfony\\\\Component\\\\Console\\\\Application->doRunCommand()\\n#10 /home/staxmybi/public_html/vendor/symfony/console/Application.php(194): Symfony\\\\Component\\\\Console\\\\Application->doRun()\\n#11 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Console/Application.php(165): Symfony\\\\Component\\\\Console\\\\Application->run()\\n#12 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Foundation/Console/Kernel.php(426): Illuminate\\\\Console\\\\Application->call()\\n#13 /home/staxmybi/public_html/vendor/laravel/framework/src/Illuminate/Support/Facades/Facade.php(363): Illuminate\\\\Foundation\\\\Console\\\\Kernel->call()\\n#14 /home/staxmybi/public_html/app/Http/Controllers/Central/Super/BackupController.php(23): Illuminate\\\\Support\\\\Facades\\\\Facade::__callStatic()\", \"exception\": \"Error\"}', NULL, 'exception_handler', 'unresolved', NULL, NULL, NULL, '2026-04-27 13:10:18', '2026-04-27 13:10:18', '2026-04-27 13:10:18');

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--

CREATE TABLE `tenants` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `last_activity_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `data` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tenant_billing_payments`
--

CREATE TABLE `tenant_billing_payments` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tenant_subscription_id` bigint UNSIGNED DEFAULT NULL,
  `plan_id` bigint UNSIGNED DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `tax` decimal(12,2) NOT NULL DEFAULT '0.00',
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
  `gateway_currency` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gateway_amount` decimal(12,2) DEFAULT NULL,
  `exchange_rate` decimal(16,8) DEFAULT NULL,
  `conversion_applied` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `billing_cycle` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'monthly',
  `invoice_number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gateway` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gateway_payment_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_proof_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tenant_subscriptions`
--

CREATE TABLE `tenant_subscriptions` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plan_id` bigint UNSIGNED NOT NULL,
  `billing_cycle` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'monthly',
  `amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `starts_at` timestamp NULL DEFAULT NULL,
  `trial_ends_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `firstname` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lastname` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(192) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(192) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(192) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` int NOT NULL,
  `statut` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp(6) NULL DEFAULT NULL,
  `updated_at` timestamp(6) NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `central_languages`
--
ALTER TABLE `central_languages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `central_languages_locale_unique` (`locale`);

--
-- Indexes for table `central_password_resets`
--
ALTER TABLE `central_password_resets`
  ADD KEY `central_password_resets_email_index` (`email`);

--
-- Indexes for table `central_users`
--
ALTER TABLE `central_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `central_users_email_unique` (`email`);

--
-- Indexes for table `custom_domains`
--
ALTER TABLE `custom_domains`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `custom_domains_domain_unique` (`domain`),
  ADD KEY `custom_domains_tenant_id_is_verified_index` (`tenant_id`,`is_verified`);

--
-- Indexes for table `domains`
--
ALTER TABLE `domains`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `domains_domain_unique` (`domain`),
  ADD KEY `domains_tenant_id_foreign` (`tenant_id`);

--
-- Indexes for table `email_templates`
--
ALTER TABLE `email_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_templates_trigger_key_unique` (`trigger_key`);

--
-- Indexes for table `email_template_translations`
--
ALTER TABLE `email_template_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_template_translations_email_template_id_locale_unique` (`email_template_id`,`locale`);

--
-- Indexes for table `general_settings`
--
ALTER TABLE `general_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kb_articles`
--
ALTER TABLE `kb_articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kb_articles_kb_category_id_slug_unique` (`kb_category_id`,`slug`);

--
-- Indexes for table `kb_categories`
--
ALTER TABLE `kb_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kb_categories_slug_unique` (`slug`);

--
-- Indexes for table `landing_cta`
--
ALTER TABLE `landing_cta`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `landing_faqs`
--
ALTER TABLE `landing_faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `landing_features`
--
ALTER TABLE `landing_features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `landing_features_section`
--
ALTER TABLE `landing_features_section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `landing_footer`
--
ALTER TABLE `landing_footer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `landing_hero`
--
ALTER TABLE `landing_hero`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `landing_how_it_works_section`
--
ALTER TABLE `landing_how_it_works_section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `landing_how_it_works_steps`
--
ALTER TABLE `landing_how_it_works_steps`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `landing_pricing`
--
ALTER TABLE `landing_pricing`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `landing_privacy_policy`
--
ALTER TABLE `landing_privacy_policy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `landing_seo`
--
ALTER TABLE `landing_seo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `landing_stats`
--
ALTER TABLE `landing_stats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `landing_testimonials`
--
ALTER TABLE `landing_testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mail_settings`
--
ALTER TABLE `mail_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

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
  ADD KEY `oauth_clients_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oauth_refresh_tokens`
--
ALTER TABLE `oauth_refresh_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`),
  ADD KEY `token` (`token`);

--
-- Indexes for table `payment_gateway_settings`
--
ALTER TABLE `payment_gateway_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_gateway_settings_gateway_unique` (`gateway`);

--
-- Indexes for table `pending_registrations`
--
ALTER TABLE `pending_registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pending_registrations_token_unique` (`token`),
  ADD KEY `pending_registrations_plan_id_foreign` (`plan_id`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plans_slug_unique` (`slug`);

--
-- Indexes for table `system_logs`
--
ALTER TABLE `system_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `system_logs_tenant_id_type_index` (`tenant_id`,`type`),
  ADD KEY `system_logs_status_severity_index` (`status`,`severity`),
  ADD KEY `system_logs_tenant_id_index` (`tenant_id`),
  ADD KEY `system_logs_type_index` (`type`),
  ADD KEY `system_logs_severity_index` (`severity`),
  ADD KEY `system_logs_status_index` (`status`),
  ADD KEY `system_logs_occurred_at_index` (`occurred_at`);

--
-- Indexes for table `tenants`
--
ALTER TABLE `tenants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tenant_billing_payments`
--
ALTER TABLE `tenant_billing_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tenant_billing_payments_invoice_number_unique` (`invoice_number`),
  ADD KEY `tenant_billing_payments_tenant_id_foreign` (`tenant_id`),
  ADD KEY `tenant_billing_payments_plan_id_foreign` (`plan_id`),
  ADD KEY `tenant_billing_payments_status_paid_at_index` (`status`,`paid_at`),
  ADD KEY `tenant_billing_payments_invoice_number_index` (`invoice_number`),
  ADD KEY `tbp_sub_status_idx` (`tenant_subscription_id`,`status`);

--
-- Indexes for table `tenant_subscriptions`
--
ALTER TABLE `tenant_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tenant_subscriptions_tenant_id_foreign` (`tenant_id`),
  ADD KEY `tenant_subscriptions_plan_id_foreign` (`plan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `central_languages`
--
ALTER TABLE `central_languages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `central_users`
--
ALTER TABLE `central_users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `custom_domains`
--
ALTER TABLE `custom_domains`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `domains`
--
ALTER TABLE `domains`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_templates`
--
ALTER TABLE `email_templates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `email_template_translations`
--
ALTER TABLE `email_template_translations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `general_settings`
--
ALTER TABLE `general_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kb_articles`
--
ALTER TABLE `kb_articles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kb_categories`
--
ALTER TABLE `kb_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `landing_cta`
--
ALTER TABLE `landing_cta`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `landing_faqs`
--
ALTER TABLE `landing_faqs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `landing_features`
--
ALTER TABLE `landing_features`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `landing_features_section`
--
ALTER TABLE `landing_features_section`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `landing_footer`
--
ALTER TABLE `landing_footer`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `landing_hero`
--
ALTER TABLE `landing_hero`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `landing_how_it_works_section`
--
ALTER TABLE `landing_how_it_works_section`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `landing_how_it_works_steps`
--
ALTER TABLE `landing_how_it_works_steps`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `landing_pricing`
--
ALTER TABLE `landing_pricing`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `landing_privacy_policy`
--
ALTER TABLE `landing_privacy_policy`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `landing_seo`
--
ALTER TABLE `landing_seo`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `landing_stats`
--
ALTER TABLE `landing_stats`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `landing_testimonials`
--
ALTER TABLE `landing_testimonials`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `mail_settings`
--
ALTER TABLE `mail_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_gateway_settings`
--
ALTER TABLE `payment_gateway_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pending_registrations`
--
ALTER TABLE `pending_registrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `system_logs`
--
ALTER TABLE `system_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tenant_billing_payments`
--
ALTER TABLE `tenant_billing_payments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tenant_subscriptions`
--
ALTER TABLE `tenant_subscriptions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `custom_domains`
--
ALTER TABLE `custom_domains`
  ADD CONSTRAINT `custom_domains_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `domains`
--
ALTER TABLE `domains`
  ADD CONSTRAINT `domains_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `email_template_translations`
--
ALTER TABLE `email_template_translations`
  ADD CONSTRAINT `email_template_translations_email_template_id_foreign` FOREIGN KEY (`email_template_id`) REFERENCES `email_templates` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kb_articles`
--
ALTER TABLE `kb_articles`
  ADD CONSTRAINT `kb_articles_kb_category_id_foreign` FOREIGN KEY (`kb_category_id`) REFERENCES `kb_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pending_registrations`
--
ALTER TABLE `pending_registrations`
  ADD CONSTRAINT `pending_registrations_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`);

--
-- Constraints for table `tenant_billing_payments`
--
ALTER TABLE `tenant_billing_payments`
  ADD CONSTRAINT `tenant_billing_payments_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tenant_billing_payments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tenant_billing_payments_tenant_subscription_id_foreign` FOREIGN KEY (`tenant_subscription_id`) REFERENCES `tenant_subscriptions` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tenant_subscriptions`
--
ALTER TABLE `tenant_subscriptions`
  ADD CONSTRAINT `tenant_subscriptions_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `tenant_subscriptions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
