-- ============================================================================
-- File: database/database.sql
-- Project: COS10026 Web Technology Project (Part 2) - VinFast Careers
-- Consolidated & Maintained by: Do Vu Khanh Quynh
--
-- Module Ownership Breakdown:
--   1. Authentication (`users` table)    : Duong Nguyen Khoi (users.sql) & Nguyen Nhat Thanh (manage.sql)
--   2. Job Listings (`jobs` table)       : Duong Nguyen Khoi (jobs.sql)
--   3. EOI Applications (`eoi` table)    : Do Vu Khanh Quynh (process_eoi.sql) & Nguyen Nhat Thanh (manage.sql)
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- ----------------------------------------------------------------------------
-- Database Initialization
-- Consolidated by: Do Vu Khanh Quynh
-- ----------------------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `vinfast_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `vinfast_db`;


-- ============================================================================
-- SECTION 1: USER AUTHENTICATION & HR MANAGEMENT (`users` table)
-- Schema & Seed Data Author : Duong Nguyen Khoi (users.sql)
-- HR Admin Integration      : Nguyen Nhat Thanh (manage.sql)
-- ============================================================================

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `user_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(254) NOT NULL,
  `country_code` char(2) DEFAULT NULL,
  `phone_e164` varchar(16) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('candidate','jobs_admin','application_admin','about_admin','super_admin') NOT NULL DEFAULT 'candidate',
  `account_status` enum('active','disabled') NOT NULL DEFAULT 'active',
  `candidate_id` int(11) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`,`phone_e164`,`candidate_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Default marker account: username = "admin", password = "admin"
INSERT INTO `users` (`user_id`, `username`, `full_name`, `email`, `country_code`, `phone_e164`, `password_hash`, `role`, `account_status`, `candidate_id`, `created_at`) VALUES
(1, 'admin', 'Assessment Administrator', 'admin@gmail.com', NULL, NULL, '$2y$12$oX825GLNK6TsXkYdjwJXRudm8zTJxqzJsHZYWXztJ9t1xRgonRC.i', 'super_admin', 'active', NULL, '2026-11-26 08:36:46'),
(2, 'QuynhMina', 'Mina', 'mina@vinfast.test', NULL, NULL, '$2y$12$3ohcXmOHWikJgnOrOB16Y.JMb/O4ZWIxCu1njUArgme3KFHX.1qoG', 'super_admin', 'active', NULL, '2026-11-28 02:21:02'),
(3, 'EthanD', 'Duong Nguyen Khoi', 'ethan@vinfast.test', NULL, NULL, '$2y$12$8wRZ7UquDUQHkcKZalJkXuNix9/tBkDtZmqGB2ox8vfWagKUImcTm', 'jobs_admin', 'active', NULL, '2026-11-28 02:23:19'),
(4, 'thanh', 'Nguyen Nhat Thanh', 'thanh@vinfast.test', NULL, NULL, '$2y$12$v/xc7ibqAo2/OaLe2p.Jx.kA7PPEgeC6eQblXSqy9jJI61h8u3vfC', 'application_admin', 'active', NULL, '2026-11-28 02:25:12'),
(5, 'dai', 'Dai', 'dai@vinfast.test', NULL, NULL, '$2y$12$8Mc8xE0LX58inis03Z23sONedI2P1lsbdx2gJ7VxOx09hLD8oCTF2', 'about_admin', 'active', NULL, '2026-11-28 02:32:43');


-- ============================================================================
-- SECTION 2: JOB POSITIONS CATALOGUE (`jobs` table)
-- Author: Duong Nguyen Khoi (jobs.sql)
-- Used by: jobs.php, search.php, apply.php
-- ============================================================================

DROP TABLE IF EXISTS `jobs`;

CREATE TABLE `jobs` (
  `job_ref` char(5) NOT NULL,
  `category` varchar(100) NOT NULL,
  `job_title` varchar(150) NOT NULL,
  `team` varchar(150) NOT NULL,
  `reports_to` varchar(150) NOT NULL,
  `work_mode` varchar(150) NOT NULL,
  `type_and_hours` varchar(200) NOT NULL,
  `salary` varchar(200) NOT NULL,
  `about_role` text NOT NULL,
  `key_responsibilities` text NOT NULL,
  `essential_requirements` text NOT NULL,
  `preferable_criteria` text NOT NULL,
  `performance_goals` text NOT NULL,
  `benefits` text NOT NULL,
  `equal_opportunity` text NOT NULL,
  `closing_date` date NOT NULL,
  PRIMARY KEY (`job_ref`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `jobs` (`job_ref`, `category`, `job_title`, `team`, `reports_to`, `work_mode`, `type_and_hours`, `salary`, `about_role`, `key_responsibilities`, `essential_requirements`, `preferable_criteria`, `performance_goals`, `benefits`, `equal_opportunity`, `closing_date`) VALUES
('VF001', 'Software & Web Development', 'E-Commerce UX/UI Front-End Developer', 'Digital Retail UI Team', 'Lead Digital Retail Architect', 'Hybrid (Ho Chi Minh City / Remote)', 'Full-Time, flexible hours (core hours 10:00 AM - 4:00 PM ICT)', '30,000,000 - 45,000,000 VND per month (gross, negotiable based on experience)', 'Design and develop responsive web interfaces for the digital retail platform. Combine visual prototyping with front-end engineering to optimise the vehicle purchasing journey.', 'Create wireframes and interactive prototypes in Figma for vehicle configurations.\r\nBuild responsive web interfaces for vehicle configuration and online ordering.\r\nMaintain web accessibility standards (WCAG) across all customer-facing retail pages.\r\nImplement loading states and performance budgets to optimise page speed.\r\nIntegrate interfaces with order, payment and inventory APIs, minimising third-party dependencies.', 'Bachelor\'s degree in Computer Science, Software Engineering, Design, Human-Computer Interaction, or a related field.\r\nMinimum 3 years of commercial experience in front-end development or UX/UI design.\r\nExpert-level proficiency in Figma.\r\nStrong proficiency in semantic HTML5, CSS3, and core JavaScript.\r\nPractical knowledge of web accessibility standards and ARIA practices.', 'Professional working proficiency in English (IELTS 6.0 equivalent or higher).\r\nExperience with modern front-end frameworks (such as React or Vue.js).\r\nFamiliarity with secure data handling practices for online checkout systems.\r\nPrevious experience in e-commerce or automotive digital retail platforms.', '60-day goal: Deliver reusable checkout and configurator components with zero critical errors in an accessibility audit.\r\n90-day goal: Raise vehicle-configurator completion rate by 15%.', 'Comprehensive health insurance, flexible working hours, and employee discounts on eligible company products.', 'VinFast Digital Retail is an equal opportunity employer, considering candidates regardless of gender, age, ethnicity, religion, or disability.', '2026-10-09'),
('VF002', 'Product & Retail Merchandising', 'Digital Merchandising & Catalogue Specialist', 'E-Commerce Operations Team', 'Head of Digital Merchandising', 'Hybrid (Ho Chi Minh City / Remote)', 'Full-Time, flexible hours (core hours 10:00 AM - 4:00 PM ICT)', '15,000,000 - 25,000,000 VND per month (gross)', 'Manage digital product displays and catalogue data across VinFast\'s online retail platform. Ensure vehicle listings and accessories for models like the VF 2 are accurate and positioned to maximise online sales.', 'Maintain accurate pricing, specifications, and imagery for digital vehicle and accessory listings.\r\nStructure catalogue data in the CMS and keep product tags and compatibility attributes correct.\r\nConduct weekly audits of product detail pages to correct data discrepancies.\r\nCoordinate storefront layouts and promotional campaigns for accessories and upcoming launches.\r\nRun A/B tests on product detail pages to identify effective merchandising layouts.', 'Bachelor\'s degree in Business, Marketing, E-Commerce, or a related field.\r\nMinimum 2 years of experience in e-commerce catalogue management or digital merchandising.\r\nProficiency in Content Management Systems and Product Information Management tools.\r\nAbility to interpret sales and engagement data.\r\nWorking knowledge of A/B testing methodologies.', 'Professional working proficiency in English (IELTS 6.0 equivalent or higher).\r\nExperience managing complex automotive product variants.\r\nUnderstanding of SEO best practices for product pages.', '30-day goal: Achieve at least 98% data accuracy in a catalogue audit of the VF MPV 7.\r\n90-day goal: Raise accessory conversion rate by 12% through layout adjustments.', 'Comprehensive health insurance, flexible working hours, and employee discounts on eligible company products.', 'VinFast Digital Retail is an equal opportunity employer, considering candidates regardless of gender, age, ethnicity, religion, or disability.', '2026-10-09'),
('VF003', 'Data & Analytics', 'E-Commerce Data Analyst', 'Digital Retail Analytics Team', 'Head of Data Analytics', 'Hybrid (Ho Chi Minh City / Remote)', 'Full-Time, flexible hours (core hours 10:00 AM - 4:00 PM ICT)', '20,000,000 - 35,000,000 VND per month (gross)', 'Analyse digital retail data to optimise the customer journey for VinFast\'s online retail platform. Provide actionable insights to improve sales performance for recent launches.', 'Track and report on e-commerce metrics including conversion rates and customer drop-offs.\r\nAnalyse user behaviour during digital pre-ordering workflows for upcoming launches.\r\nBuild dashboards in Power BI or Tableau to visualise daily online retail performance.\r\nIdentify traffic bottlenecks to help front-end teams optimise page load speed.\r\nProvide data-driven recommendations to improve the digital checkout experience.', 'Bachelor\'s degree in Data Science, Statistics, Computer Science, or a related field.\r\nMinimum 2 years of experience in e-commerce data analysis.\r\nProficiency in SQL and data visualisation tools.\r\nStrong analytical skills to interpret complex web traffic data.', 'Professional working proficiency in English (IELTS 6.0 equivalent or higher).\r\nExperience with Python or R for advanced data modelling.\r\nBackground in automotive retail analytics.', '30-day goal: Build one tracking dashboard for the VF MPV 7 digital sales funnel.\r\n90-day goal: Deliver evidence-backed recommendations for two major checkout drop-off points, adopted by the product teams within 90 days.', 'Comprehensive health insurance, flexible working hours, and employee discounts on eligible company products.', 'VinFast Digital Retail is an equal opportunity employer, considering candidates regardless of gender, age, ethnicity, religion, or disability.', '2026-10-09'),
('VF004', 'Customer Service & Operations', 'Customer Experience CRM Manager', 'Customer Experience Team', 'Director of E-Commerce', 'Hybrid (Ho Chi Minh City / Remote)', 'Full-Time, flexible hours (core hours 10:00 AM - 4:00 PM ICT)', '40,000,000 - 65,000,000 VND per month (gross)', 'Lead customer relationship management initiatives to enhance the digital purchasing journey for VinFast\'s online customers. Design and execute automated communication strategies to support the online retail platform.', 'Manage the CRM platform to track customer interactions across the digital retail ecosystem.\r\nDevelop automated email and SMS workflows to nurture leads for upcoming launches.\r\nSegment customer data to deliver personalised post-purchase communications.\r\nMonitor customer satisfaction metrics to identify friction points in the e-commerce journey.\r\nCollaborate with the Data Analytics team to measure the ROI of retention campaigns.', 'Bachelor\'s degree in Marketing, Business, Communications, or a related field.\r\nMinimum 4 years of experience managing enterprise CRM systems (such as Salesforce or HubSpot).\r\nProven track record in designing customer journey maps and automated marketing workflows.\r\nStrong analytical skills to interpret engagement data and customer feedback.', 'Professional working proficiency in English (IELTS 6.0 equivalent or higher).\r\nExperience in the automotive sector or high-value e-commerce retail.\r\nFamiliarity with data privacy regulations regarding customer communications.', '60-day goal: Deploy an automated post-purchase email sequence for the VF MPV 7 with an open rate of at least 40%.\r\n90-day goal: Raise repeat-purchase rate by 8% through targeted re-engagement campaigns.', 'Comprehensive health insurance, flexible working hours, and employee discounts on eligible company products.', 'VinFast Digital Retail is an equal opportunity employer, considering candidates regardless of gender, age, ethnicity, religion, or disability.', '2026-10-09');


-- ============================================================================
-- SECTION 3: EXPRESSION OF INTEREST APPLICATIONS (`eoi` table)
-- Schema & Submission Author : Do Vu Khanh Quynh (process_eoi.sql -> process_eoi.php)
-- HR Query & Status Control  : Nguyen Nhat Thanh (manage.sql -> manage.php)
-- ============================================================================

DROP TABLE IF EXISTS `eoi`;

CREATE TABLE `eoi` (
  `EOInumber` int(11) NOT NULL AUTO_INCREMENT,
  `job_ref` varchar(10) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `dob` varchar(15) NOT NULL,
  `gender` varchar(25) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `state` varchar(10) NOT NULL,
  `postcode` varchar(4) NOT NULL,
  `street_address` varchar(40) NOT NULL,
  `suburb` varchar(40) NOT NULL,
  `skills` varchar(255) NOT NULL,
  `other_skills` text DEFAULT NULL,
  `documents` varchar(255) DEFAULT NULL,
  `status` enum('New','Current','Final') NOT NULL DEFAULT 'New',
  PRIMARY KEY (`EOInumber`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `eoi` (
  `job_ref`, `first_name`, `last_name`, `dob`, `gender`, `email`, `phone`,
  `state`, `postcode`, `street_address`, `suburb`, `skills`,
  `other_skills`, `documents`, `status`
) VALUES
('VF001', 'Minh', 'Nguyen', '15/05/2003', 'male', 'minh.nguyen@example.com', '0412345678',
 'VIC', '3000', '120 Spencer Street', 'Melbourne',
 'HTML/CSS, UI/UX Design', 'None', 'None', 'New'),
('VF003', 'Lan', 'Tran', '22/08/2002', 'female', 'lan.tran@example.com', '0498765432',
 'NSW', '2000', '45 George Street', 'Sydney',
 'Data Analysis, Project Management', 'Python, SQL', 'None', 'Current');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;