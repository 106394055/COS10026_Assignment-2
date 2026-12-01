-- =====================================================================
-- member.sql  -  COS10026 Applied Web Project Part 2  (Team HCPS)
-- Table `about`: team members and what each one built in Part 1 and Part 2.
-- Read by about.php (SELECT ... FROM about ORDER BY display_order).
--
-- Self-contained and re-runnable: import it alone in phpMyAdmin (Import tab),
-- or copy everything from "CREATE TABLE about" down into the team database.sql.
-- Database name and charset follow the team contract (vinfast_db, utf8mb4).
-- =====================================================================

SET NAMES utf8mb4;   -- makes Vietnamese text import correctly from any client

CREATE DATABASE IF NOT EXISTS vinfast_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vinfast_db;

DROP TABLE IF EXISTS about;

-- ---------------------------------------------------------------------
-- about : one row per team member. display_order controls the card order.
-- ---------------------------------------------------------------------
CREATE TABLE about (
    member_id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_id         CHAR(9)      NOT NULL,
    full_name          VARCHAR(60)  NOT NULL,
    initials           VARCHAR(4)   NOT NULL,
    photo_path         VARCHAR(100) DEFAULT NULL,
    photo_alt          VARCHAR(200) DEFAULT NULL,
    role_title         VARCHAR(120) NOT NULL,
    contribution_part1 TEXT         NOT NULL,
    contribution_part2 TEXT         NOT NULL,
    quote_vi           VARCHAR(300) NOT NULL,
    quote_en           VARCHAR(300) NOT NULL,
    display_order      TINYINT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (member_id),
    UNIQUE KEY uq_about_student_id (student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO about
(student_id, full_name, initials, photo_path, photo_alt, role_title,
 contribution_part1, contribution_part2, quote_vi, quote_en, display_order) VALUES
('105029408', 'Đỗ Vũ Khánh Quỳnh', 'KQ', 'images/About/quynh.jpg', 'Portrait of Do Vu Khanh Quynh smelling yellow daisies', 'Front-end Developer | Application Page (apply.php)', 'Served as Team Leader and Lead Front-end Developer. Managed team operations by setting up and delegating tasks on Jira, establishing communication channels, scheduling meetings, taking meeting notes, and structuring shared Google Workspace documentation. Authored, structured, and fully developed all core project report content within the shared workspace environment, while providing continuous peer guidance and thoroughly reviewing all group deliverables prior to submission. Technically, designed and developed the responsive job application page (apply.html) featuring hand-coded HTML5 form validation, file upload controls, and an interactive process timeline without external frameworks or JavaScript.', '[TO UPDATE: Part 2 work of Quynh]', 'Dù cuộc sống có vất vả hay hoài nghi, tớ nhất định không bao giờ bỏ cuộc.', 'No matter how tough or uncertain life gets, I will never give up.', 1),
('105965418', 'Dương Nguyên Khôi', 'NK', 'images/About/khoi.jpg', 'Portrait of Duong Nguyen Khoi posing next to an astronaut standee', 'Front-end Developer | Jobs Page (jobs.php)', 'Designed and structured the detailed job description pages for the VinFast recruitment website using HTML and external CSS. Translated design mockups into responsive web layouts for specific roles (VF001 to VF004), ensured consistent formatting across all job listings, contributed code to the shared GitHub repository, and actively provided support and shared perspectives within the group.', '[TO UPDATE: Part 2 work of Khoi]', 'Trễ còn hơn không', 'Better late than never', 2),
('106394055', 'Nguyễn Nhật Thanh', 'NT', 'images/About/thanh.png', 'Portrait of Nguyen Nhat Thanh', 'Front-end Developer | Home Page (index.php)', 'Designed and structured a homepage (index.html) for VinFast''s recruitment webpage using HTML structure and external CSS, set up a shared Google Docs and GitHub repository. Found images, backgrounds, and logos and actively provide support and share perspectives within the group.', '[TO UPDATE: Part 2 work of Thanh]', 'Làm những điều mình yêu và yêu những gì mình làm.', 'Doing what we love and loving what we do.', 3),
('106391315', 'Trần Quang Đại', 'QĐ', 'images/About/dai.jpg', 'Portrait of Tran Quang Dai sitting at a cafe with a camera', 'Web Designer & Front-end Developer | About Page (about.php)', 'Designed page mockups in Canva, developed the responsive About page using semantic HTML5 and CSS3, engineered responsive layouts, and ensured strict WCAG accessibility compliance across the interface.', 'Converted the About page to PHP using the shared header, navigation and footer includes. Designed the about table in MySQL (member.sql) and wrote the SQL query that loads each member''s Part 1 and Part 2 contributions from the database, so the About page renders them dynamically. Supported Quynh in building the shared database connection (db_connect.php) and settings.php used by every page.', 'Thể thao và code đều cần sự kiên trì; trên sân bóng hay trước màn hình, tôi luôn dồn 100% sức lực.', 'Sports and coding both require perseverance; on the court or in front of the screen, I always give 100%.', 4);

