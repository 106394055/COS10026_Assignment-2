-- VINFAST / COS10026 - database/database.sql
-- Step 6.4: Staff-only baseline for NEW local installations.
-- Matched to vinfast_db.sql (structure-only export on Dec 1, 2026).
-- STAFF-ONLY. No public registration or Candidates table.
-- IMPORTANT: This is NOT an application-data synchronization script.
-- Existing database tables are NOT rebuilt: CREATE TABLE IF NOT EXISTS leaves
-- existing schemas unchanged. Review / backup before first import.
-- NO DROP TABLE, TRUNCATE, REPLACE INTO, UPDATE or DELETE statements.
-- Seed rows for jobs and the assessment-only admin use INSERT IGNORE.
-- No real applicant EOIs, local staff passwords, or team contributions are exported.
-- The team will exchange EOI updates as carefully reviewed data-only exports.
-- The public assessment account (admin/admin) must NEVER be deployed to production.

-- Database Initialization
-- Consolidated by: Do Vu Khanh Quynh

CREATE DATABASE IF NOT EXISTS `vinfast_db`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `vinfast_db`;

-- ============================================================================
-- SECTION 1: USER AUTHENTICATION & HR MANAGEMENT (`users` table)
-- Schema & Seed Data Author : Duong Nguyen Khoi (users.sql)
-- HR Admin Integration      : Nguyen Nhat Thanh (manage.sql)
-- ============================================================================

CREATE TABLE IF NOT EXISTS `users` (
  `user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(254) NOT NULL,
  `country_code` CHAR(2) DEFAULT NULL,
  `phone_e164` VARCHAR(16) DEFAULT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('jobs_admin','application_admin','about_admin','super_admin') NOT NULL DEFAULT 'super_admin',
  `account_status` ENUM('active','disabled') NOT NULL DEFAULT 'active',
  `candidate_id` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`),
  UNIQUE KEY `uq_users_phone` (`phone_e164`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Assessment-only marker account: username admin / password admin.
-- Uses a bcrypt password hash, not the plaintext password.
INSERT IGNORE INTO `users`
  (`username`, `full_name`, `email`, `password_hash`, `role`, `account_status`)
VALUES
  ('admin', 'Assessment Administrator', 'admin@example.test', '$2y$12$oX825GLNK6TsXkYdjwJXRudm8zTJxqzJsHZYWXztJ9t1xRgonRC.i', 'super_admin', 'active');

-- ============================================================================
-- SECTION 2: JOB POSITIONS CATALOGUE (`jobs` table)
-- Author: Duong Nguyen Khoi (jobs.sql)
-- Used by: jobs.php, search.php, apply.php
-- ============================================================================

CREATE TABLE IF NOT EXISTS `jobs` (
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

INSERT IGNORE INTO `jobs` (`job_ref`, `category`, `job_title`, `team`, `reports_to`, `work_mode`, `type_and_hours`, `salary`, `about_role`, `key_responsibilities`, `essential_requirements`, `preferable_criteria`, `performance_goals`, `benefits`, `equal_opportunity`, `closing_date`) VALUES
('VF001', 'Software & Web Development', 'E-Commerce UX/UI Front-End Developer', 'Digital Retail UI Team', 'Lead Digital Retail Architect', 'Hybrid (Ho Chi Minh City / Remote)', 'Full-Time, flexible hours (core hours 10:00 AM - 4:00 PM ICT)', '30,000,000 - 45,000,000 VND per month (gross, negotiable based on experience)', 'Design and develop responsive web interfaces for the digital retail platform. Combine visual prototyping with front-end engineering to optimise the vehicle purchasing journey.', 'Create wireframes and interactive prototypes in Figma for vehicle configurations.\r\nBuild responsive web interfaces for vehicle configuration and online ordering.\r\nMaintain web accessibility standards (WCAG) across all customer-facing retail pages.\r\nImplement loading states and performance budgets to optimise page speed.\r\nIntegrate interfaces with order, payment and inventory APIs, minimising third-party dependencies.', 'Bachelor\'s degree in Computer Science, Software Engineering, Design, Human-Computer Interaction, or a related field.\r\nMinimum 3 years of commercial experience in front-end development or UX/UI design.\r\nExpert-level proficiency in Figma.\r\nStrong proficiency in semantic HTML5, CSS3, and core JavaScript.\r\nPractical knowledge of web accessibility standards and ARIA practices.', 'Professional working proficiency in English (IELTS 6.0 equivalent or higher).\r\nExperience with modern front-end frameworks (such as React or Vue.js).\r\nFamiliarity with secure data handling practices for online checkout systems.\r\nPrevious experience in e-commerce or automotive digital retail platforms.', '60-day goal: Deliver reusable checkout and configurator components with zero critical errors in an accessibility audit.\r\n90-day goal: Raise vehicle-configurator completion rate by 15%.', 'Comprehensive health insurance, flexible working hours, and employee discounts on eligible company products.', 'VinFast Digital Retail is an equal opportunity employer, considering candidates regardless of gender, age, ethnicity, religion, or disability.', '2026-10-09'),
('VF002', 'Product & Retail Merchandising', 'Digital Merchandising & Catalogue Specialist', 'E-Commerce Operations Team', 'Head of Digital Merchandising', 'Hybrid (Ho Chi Minh City / Remote)', 'Full-Time, flexible hours (core hours 10:00 AM - 4:00 PM ICT)', '15,000,000 - 25,000,000 VND per month (gross)', 'Manage digital product displays and catalogue data across VinFast\'s online retail platform. Ensure vehicle listings and accessories for models like the VF 2 are accurate and positioned to maximise online sales.', 'Maintain accurate pricing, specifications, and imagery for digital vehicle and accessory listings.\r\nStructure catalogue data in the CMS and keep product tags and compatibility attributes correct.\r\nConduct weekly audits of product detail pages to correct data discrepancies.\r\nCoordinate storefront layouts and promotional campaigns for accessories and upcoming launches.\r\nRun A/B tests on product detail pages to identify effective merchandising layouts.', 'Bachelor\'s degree in Business, Marketing, E-Commerce, or a related field.\r\nMinimum 2 years of experience in e-commerce catalogue management or digital merchandising.\r\nProficiency in Content Management Systems and Product Information Management tools.\r\nAbility to interpret sales and engagement data.\r\nWorking knowledge of A/B testing methodologies.', 'Professional working proficiency in English (IELTS 6.0 equivalent or higher).\r\nExperience managing complex automotive product variants.\r\nUnderstanding of SEO best practices for product pages.', '30-day goal: Achieve at least 98% data accuracy in a catalogue audit of the VF MPV 7.\r\n90-day goal: Raise accessory conversion rate by 12% through layout adjustments.', 'Comprehensive health insurance, flexible working hours, and employee discounts on eligible company products.', 'VinFast Digital Retail is an equal opportunity employer, considering candidates regardless of gender, age, ethnicity, religion, or disability.', '2026-10-09'),
('VF003', 'Data & Analytics', 'E-Commerce Data Analyst', 'Digital Retail Analytics Team', 'Head of Data Analytics', 'Hybrid (Ho Chi Minh City / Remote)', 'Full-Time, flexible hours (core hours 10:00 AM - 4:00 PM ICT)', '20,000,000 - 35,000,000 VND per month (gross)', 'Analyse digital retail data to optimise the customer journey for VinFast\'s online retail platform. Provide actionable insights to improve sales performance for recent launches.', 'Track and report on e-commerce metrics including conversion rates and customer drop-offs.\r\nAnalyse user behaviour during digital pre-ordering workflows for upcoming launches.\r\nBuild dashboards in Power BI or Tableau to visualise daily online retail performance.\r\nIdentify traffic bottlenecks to help front-end teams optimise page load speed.\r\nProvide data-driven recommendations to improve the digital checkout experience.', 'Bachelor\'s degree in Data Science, Statistics, Computer Science, or a related field.\r\nMinimum 2 years of experience in e-commerce data analysis.\r\nProficiency in SQL and data visualisation tools.\r\nStrong analytical skills to interpret complex web traffic data.', 'Professional working proficiency in English (IELTS 6.0 equivalent or higher).\r\nExperience with Python or R for advanced data modelling.\r\nBackground in automotive retail analytics.', '30-day goal: Build one tracking dashboard for the VF MPV 7 digital sales funnel.\r\n90-day goal: Deliver evidence-backed recommendations for two major checkout drop-off points, adopted by the product teams within 90 days.', 'Comprehensive health insurance, flexible working hours, and employee discounts on eligible company products.', 'VinFast Digital Retail is an equal opportunity employer, considering candidates regardless of gender, age, ethnicity, religion, or disability.', '2026-10-09'),
('VF004', 'Customer Service & Operations', 'Customer Experience CRM Manager', 'Customer Experience Team', 'Director of E-Commerce', 'Hybrid (Ho Chi Minh City / Remote)', 'Full-Time, flexible hours (core hours 10:00 AM - 4:00 PM ICT)', '40,000,000 - 65,000,000 VND per month (gross)', 'Lead customer relationship management initiatives to enhance the digital purchasing journey for VinFast\'s online customers. Design and execute automated communication strategies to support the online retail platform.', 'Manage the CRM platform to track customer interactions across the digital retail ecosystem.\r\nDevelop automated email and SMS workflows to nurture leads for upcoming launches.\r\nSegment customer data to deliver personalised post-purchase communications.\r\nMonitor customer satisfaction metrics to identify friction points in the e-commerce journey.\r\nCollaborate with the Data Analytics team to measure the ROI of retention campaigns.', 'Bachelor\'s degree in Marketing, Business, Communications, or a related field.\r\nMinimum 4 years of experience managing enterprise CRM systems (such as Salesforce or HubSpot).\r\nProven track record in designing customer journey maps and automated marketing workflows.\r\nStrong analytical skills to interpret engagement data and customer feedback.', 'Professional working proficiency in English (IELTS 6.0 equivalent or higher).\r\nExperience in the automotive sector or high-value e-commerce retail.\r\nFamiliarity with data privacy regulations regarding customer communications.', '60-day goal: Deploy an automated post-purchase email sequence for the VF MPV 7 with an open rate of at least 40%.\r\n90-day goal: Raise repeat-purchase rate by 8% through targeted re-engagement campaigns.', 'Comprehensive health insurance, flexible working hours, and employee discounts on eligible company products.', 'VinFast Digital Retail is an equal opportunity employer, considering candidates regardless of gender, age, ethnicity, religion, or disability.', '2026-10-09');

-- ============================================================================
-- SECTION 3: EXPRESSION OF INTEREST APPLICATIONS (`eoi` table)
-- Schema & Submission Author : Do Vu Khanh Quynh (process_eoi.sql -> process_eoi.php)
-- HR Query & Status Control  : Nguyen Nhat Thanh (manage.sql -> manage.php)
-- ============================================================================

CREATE TABLE IF NOT EXISTS `eoi` (
  `EOInumber` INT NOT NULL AUTO_INCREMENT,
  `job_ref` VARCHAR(10) NOT NULL,
  `first_name` VARCHAR(20) NOT NULL,
  `last_name` VARCHAR(20) NOT NULL,
  `dob` VARCHAR(15) NOT NULL,
  `gender` VARCHAR(25) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(15) NOT NULL,
  `state` VARCHAR(10) NOT NULL,
  `postcode` VARCHAR(4) NOT NULL,
  `street_address` VARCHAR(40) NOT NULL,
  `suburb` VARCHAR(40) NOT NULL,
  `primary_skill` VARCHAR(50) NOT NULL,
  `additional_skills` VARCHAR(255) DEFAULT NULL,
  `other_skills` TEXT DEFAULT NULL,
  `documents` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('New','Current','Final') NOT NULL DEFAULT 'New',
  PRIMARY KEY (`EOInumber`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. Team contributions. Dai will provide four actual records separately.
CREATE TABLE IF NOT EXISTS `about` (
  `member_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id` VARCHAR(30) NOT NULL,
  `full_name` VARCHAR(150) NOT NULL,
  `initials` VARCHAR(12) NOT NULL,
  `photo_path` VARCHAR(255) NOT NULL,
  `photo_alt` VARCHAR(255) NOT NULL,
  `role_title` VARCHAR(150) NOT NULL,
  `contribution_part1` TEXT NOT NULL,
  `contribution_part2` TEXT NOT NULL,
  `quote_vi` TEXT NOT NULL,
  `quote_en` TEXT NOT NULL,
  `display_order` TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (`member_id`),
  UNIQUE KEY `uq_about_student_id` (`student_id`),
  UNIQUE KEY `uq_about_display_order` (`display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `about` (`member_id`, `student_id`, `full_name`, `initials`, `photo_path`, `photo_alt`, `role_title`, `contribution_part1`, `contribution_part2`, `quote_vi`, `quote_en`, `display_order`) VALUES
(1, '105029408', 'Đỗ Vũ Khánh Quỳnh', 'KQ', 'images/About/quynh.jpg', 'Portrait of Do Vu Khanh Quynh smelling yellow daisies', 'Team Leader, Back-End Developer, System Integration Lead', 'Overview\r\nLed team planning, task allocation, and Jira sprint tracking while auditing page quality across the group. Built the semantic HTML5 application form (apply.html) and standardised the shared stylesheet (style.css) to keep the static site consistent.\r\n\r\nTeam Leadership and Agile Coordination\r\nOrganised regular meetings, set internal milestones, and managed the Jira Scrum board with epics, user stories, and sprint tasks. Distributed front-end tasks across all four members and reviewed tutor and peer feedback to align the prototype with COS10026 requirements.\r\n\r\nJob Application Form and Shared Styling\r\nDesigned the semantic HTML5 job application page (apply.html) using structured fieldsets, accessible labels, and a recruitment timeline sidebar. Consolidated shared CSS rules (styles/style.css) across all pages to remove duplicate styles and harmonise responsive grids, forms, and typography.\r\n\r\nOverall Contribution\r\nEstablished a cohesive static website foundation in Project 1 through structured project management, accessible form design, and a unified visual stylesheet.', 'Overview\r\nBuilt the shared PHP layout templates and centralised MySQL database (database.sql) to connect all team modules. Developed the dynamic application form (apply.php) and server-side EOI processing system (process_eoi.php) with full validation and secure storage.\r\n\r\nShared PHP Infrastructure and Database Integration\r\nConverted static layouts into reusable PHP includes (header.inc, nav.inc, footer.inc) with dynamic metadata, active navigation states, and CSS versioning. Configured the centralised UTF-8mb4 MySQLi connection for vinfast_db (settings.php, db_connect.php) and consolidated all team SQL schemas and seed data (users, jobs, eoi) into database.sql.\r\n\r\nDynamic Application and EOI Processing Module\r\nMigrated apply.html to apply.php using shared includes and disabled browser validation so server-side rules govern submissions, supporting multiple skill selections and multi-file uploads. Built process_eoi.php and process_eoi.sql with POST-only access control, input sanitisation, and validation for job references (VF001 to VF004), name and phone formats, date of birth (age 15 to 80 years), Australian state and postcode matching, character limits, and file uploads (PDF, DOC, DOCX, JPG, PNG up to 5 MB). Automated EOI table creation, inserted records safely via MySQLi prepared statements, and displayed dynamic confirmation pages with the generated EOI number.\r\n\r\nOverall Contribution\r\nDelivered a secure, integrated dynamic web application in Project 2 by unifying modular PHP templates, centralising the MySQL database, and automating end-to-end applicant EOI processing.', 'Dù cuộc sống có vất vả hay hoài nghi, tớ nhất định không bao giờ bỏ cuộc.', 'No matter how tough or uncertain life gets, I will never give up.', 1),
(2, '105965418', 'Dương Nguyên Khôi', 'NK', 'images/About/khoi.jpg', 'Portrait of Duong Nguyen Khoi posing next to an astronaut standee', 'Jobs Page Developer, Database Integration and Authentication Developer', 'Overview\r\nDesigned and built the static VinFast Jobs page (jobs.html) with detailed role descriptions (VF001 to VF004), interactive role panels, and a CSS slideshow. Resolved WAVE accessibility issues and refined colour contrast while supporting team collaboration on GitHub.\r\n\r\nJobs Page Design and Layout\r\nDeveloped the VinFast recruitment Jobs page (jobs.html) using semantic HTML and external CSS for roles VF001 to VF004. Implemented interactive role panels, a CSS-only image slideshow, and responsive layouts across desktop and mobile devices.\r\n\r\nAccessibility Refinement and Team Collaboration\r\nImproved page accessibility by fixing WAVE errors, adjusting colour contrast, and refining semantic structure and navigation. Contributed code to the shared GitHub repository and supported team members with technical feedback.\r\n\r\nOverall Contribution\r\nDelivered an accessible, responsive static Jobs page in Project 1 that clearly presented open engineering roles while meeting web accessibility standards.', 'Overview\r\nConverted the Jobs page to jobs.php backed by a MySQL table with live job-title search functionality. Built the secure login and role-based authentication system (login.php) and co-developed the dynamic About management portal (manage_about.php).\r\n\r\nDynamic Jobs Page and Search\r\nMigrated jobs.html to jobs.php, created the Jobs table in MySQL, and implemented dynamic job descriptions alongside a functional job-title search feature.\r\n\r\nAuthentication and About Management\r\nDeveloped login.php with secure authentication, PHP session management, role-based permissions, and dynamic My Account navigation. Co-designed the About database schema and built manage_about.php so authorised members can manage team profiles dynamically, while assisting with SQL consolidation and end-to-end integration testing.\r\n\r\nOverall Contribution\r\nStrengthened the dynamic application in Project 2 by connecting job search to MySQL, securing user sessions with role-based access control, and enabling live administrative editing for team data.', 'Trễ còn hơn không', 'Better late than never', 2),
(3, '106394055', 'Nguyễn Nhật Thanh', 'NT', 'images/About/thanh.png', 'Portrait of Nguyen Nhat Thanh', 'Front-End Developer, Home Page and HR Manager Portal Developer', 'Overview\r\nSet up the team shared Google Docs, GitHub repositories, and Canva design workspace to support group coordination. Curated visual assets and built the static recruitment homepage (index.html) with company branding, navigation, search bar, and a merged-cell job overview table.\r\n\r\nTeam Workspace Setup and Visual Curation\r\nEstablished the shared Google Docs, GitHub repositories, and Canva workspace for initial layouts and presentation planning while supporting the team with feedback and meeting participation. Sourced and integrated all visual assets, backgrounds, and logos for the Home page.\r\n\r\nHomepage Structure and Styling\r\nStructured and styled the VinFast recruitment homepage (index.html) using semantic HTML and external CSS, covering main company branding, navigation menu, search bar, merged-cell job overview table, and footer links.\r\n\r\nOverall Contribution\r\nEstablished a cohesive visual entry point and collaborative workflow in Project 1 through homepage front-end development, media curation, and shared workspace setup.', 'Overview\r\nUpgraded the homepage to index.php using modular PHP includes and dynamic job search. Created the administrative database script (manage.sql) and developed the secure HR manager portal (manage.php) so managers can view, filter, sort, update, and delete applicant EOIs.\r\n\r\nDynamic Homepage and Search Integration\r\nConverted index.html into index.php using modular PHP includes and implemented dynamic search functionality connecting visitors directly to relevant job listings.\r\n\r\nHR Manager Portal and Database Setup\r\nCreated the database setup script (manage.sql) and developed the secure HR manager portal (manage.php) protected by login authentication and admin marker access, enabling managers to view, filter, sort, update status, and delete applicant expressions of interest.\r\n\r\nOverall Contribution\r\nConnected front-end job discovery with back-end recruitment administration in Project 2 through dynamic homepage search and a secure HR management portal.', 'Làm những điều mình yêu và yêu những gì mình làm.', 'Doing what we love and loving what we do.', 3),
(4, '106391315', 'Trần Quang Đại', 'QĐ', 'images/About/dai.jpg', 'Portrait of Tran Quang Dai sitting at a cafe with a camera', 'Web Designer, Front-End Developer, About Page and Member Data', 'Overview\r\nDesigned the About page mockups in Canva and built the semantic HTML5 page (about.html) showcasing team cards, workflow steps, fun facts, and Acknowledgement of Country. Engineered responsive CSS grid layouts and ensured full accessibility compliance across desktop and mobile devices.\r\n\r\nAbout Page Mockups and Semantic Structure\r\nDesigned About page mockups in Canva to plan layout hierarchy and visual styling before building the semantic HTML5 page (about.html) with member cards, group information, workflow overview, captioned group photo, fun facts table, and Acknowledgement of Country.\r\n\r\nResponsive Layout and Accessibility\r\nEngineered responsive CSS grid layouts across desktop, tablet, and mobile viewports, and ensured accessibility compliance with descriptive alt text, structured table headers, and a logical heading hierarchy.\r\n\r\nOverall Contribution\r\nCreated an accessible, responsive static About page in Project 1 that clearly presented Team HCPS, our workflow, and our project documentation.', 'Overview\r\nConverted the About page into a dynamic PHP module (about.php) backed by MySQL tables (about and about_contribution) with Vietnamese UTF-8mb4 support. Built an interactive, JavaScript-free expandable member card layout and assisted with safe database connection error logging.\r\n\r\nModular PHP Page and Database Schema\r\nConverted about.html into about.php using shared PHP includes and dynamic page metadata. Designed the about and about_contribution tables (member.sql) in vinfast_db with primary and foreign keys, cascading deletes, UTF-8mb4 Vietnamese support, and re-runnable seed data ready for database.sql.\r\n\r\nDynamic Rendering, Interactive UI, and Security\r\nQueried and rendered member profiles and contributions dynamically using PHP loops, XSS output escaping with htmlspecialchars, and try/catch error handling. Built a responsive, keyboard-accessible expandable member interface using native HTML details and summary elements (styles/about_contributions.css) without JavaScript, tested the page locally on XAMPP, and supported refining settings.php and db_connect.php to log connection errors safely.\r\n\r\nOverall Contribution\r\nTransformed the team profile section in Project 2 into a secure, database-driven module with clean visual hierarchy and interactive member cards.', 'Thể thao và code đều cần sự kiên trì; trên sân bóng hay trước màn hình, tôi luôn dồn 100% sức lực.', 'Sports and coding both require perseverance; on the court or in front of the screen, I always give 100%.', 4);