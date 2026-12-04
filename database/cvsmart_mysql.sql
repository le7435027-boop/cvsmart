-- CVSmart AI database - phiên bản MySQL / MariaDB (phpMyAdmin)
CREATE DATABASE IF NOT EXISTS `cvsmart` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `cvsmart`;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `subscriptions`;
DROP TABLE IF EXISTS `invoices`;
DROP TABLE IF EXISTS `vouchers`;
DROP TABLE IF EXISTS `saved_jobs`;
DROP TABLE IF EXISTS `saved_candidates`;
DROP TABLE IF EXISTS `interviews`;
DROP TABLE IF EXISTS `applications`;
DROP TABLE IF EXISTS `pipeline_stages`;
DROP TABLE IF EXISTS `job_knockout_questions`;
DROP TABLE IF EXISTS `job_skills`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `cover_letters`;
DROP TABLE IF EXISTS `cv_educations`;
DROP TABLE IF EXISTS `cv_skills`;
DROP TABLE IF EXISTS `cv_bullets`;
DROP TABLE IF EXISTS `cv_experiences`;
DROP TABLE IF EXISTS `cvs`;
DROP TABLE IF EXISTS `cv_template_industries`;
DROP TABLE IF EXISTS `cv_templates`;
DROP TABLE IF EXISTS `industries`;
DROP TABLE IF EXISTS `candidate_certifications`;
DROP TABLE IF EXISTS `candidate_skills`;
DROP TABLE IF EXISTS `skills`;
DROP TABLE IF EXISTS `candidate_profiles`;
DROP TABLE IF EXISTS `recruiter_profiles`;
DROP TABLE IF EXISTS `companies`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `subscription_plans`;
DROP TABLE IF EXISTS `roles`;
DROP VIEW IF EXISTS `v_pipeline_board`;
DROP VIEW IF EXISTS `v_revenue_by_plan`;
DROP VIEW IF EXISTS `v_job_progress`;

CREATE TABLE `roles` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(100) NOT NULL UNIQUE CHECK (code IN ('admin','recruiter','candidate')),
  `name` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `subscription_plans` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(100) NOT NULL UNIQUE,
  `name` VARCHAR(255) NOT NULL,
  `audience` VARCHAR(50) NOT NULL CHECK (audience IN ('candidate','recruiter','enterprise')),
  `product_type` VARCHAR(50) NOT NULL CHECK (product_type IN ('subscription','custom')),
  `duration_months` INT,
  `list_price` INT NOT NULL,
  `sale_price` INT NOT NULL,
  `seats` INT,
  `description` TEXT,
  `is_active` INT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_code` VARCHAR(100) NOT NULL UNIQUE,
  `role_id` INT NOT NULL,
  `full_name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(255),
  `password_hash` VARCHAR(255) NOT NULL,
  `avatar_url` VARCHAR(255),
  `plan_id` INT,
  `status` VARCHAR(50) NOT NULL DEFAULT 'active' CHECK (status IN ('active','locked','unverified')),
  `note` VARCHAR(255),
  `marketing_opt_in` INT NOT NULL DEFAULT 1,
  `signup_provider` VARCHAR(50) NOT NULL DEFAULT 'email' CHECK (signup_provider IN ('email','google','linkedin')),
  `created_at` DATETIME NOT NULL,
  `last_login_at` DATETIME,
  FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`),
  FOREIGN KEY (`plan_id`) REFERENCES `subscription_plans`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `companies` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `tax_code` VARCHAR(100) UNIQUE,
  `industry` VARCHAR(255),
  `website` VARCHAR(255),
  `verified` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `recruiter_profiles` (
  `user_id` INT NOT NULL PRIMARY KEY,
  `company_id` INT NOT NULL,
  `job_title` VARCHAR(255),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `candidate_profiles` (
  `user_id` INT NOT NULL PRIMARY KEY,
  `headline` VARCHAR(255),
  `current_company` VARCHAR(255),
  `location` VARCHAR(255),
  `years_experience` DOUBLE,
  `expected_salary_min` INT,
  `expected_salary_max` INT,
  `work_mode_pref` VARCHAR(255),
  `availability` VARCHAR(50) CHECK (availability IN ('open_now','considering','recently_applied','contacted')),
  `education` VARCHAR(255),
  `english_level` VARCHAR(50),
  `linkedin_url` VARCHAR(255),
  `github_url` VARCHAR(255),
  `portfolio_url` VARCHAR(255),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `skills` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `category` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `candidate_skills` (
  `user_id` INT NOT NULL,
  `skill_id` INT NOT NULL,
  PRIMARY KEY (`user_id`, `skill_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`skill_id`) REFERENCES `skills`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `candidate_certifications` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `issuer` VARCHAR(255),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `industries` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cv_templates` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(100) NOT NULL UNIQUE,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `column_layout` VARCHAR(50) NOT NULL CHECK (column_layout IN ('1_column','2_column')),
  `access_tier` VARCHAR(50) NOT NULL CHECK (access_tier IN ('free','pro_vip','enterprise')),
  `ats_score` DOUBLE,
  `usage_count` INT NOT NULL DEFAULT 0,
  `status` VARCHAR(50) NOT NULL DEFAULT 'published' CHECK (status IN ('published','draft')),
  `thumbnail_file` VARCHAR(255),
  `css_layout` TEXT,
  `version` VARCHAR(50) NOT NULL DEFAULT 'v1.0.0',
  `updated_by` INT,
  `updated_at` DATETIME,
  FOREIGN KEY (`updated_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cv_template_industries` (
  `template_id` INT NOT NULL,
  `industry_id` INT NOT NULL,
  PRIMARY KEY (`template_id`, `industry_id`),
  FOREIGN KEY (`template_id`) REFERENCES `cv_templates`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`industry_id`) REFERENCES `industries`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cvs` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `template_id` INT,
  `title` VARCHAR(255) NOT NULL,
  `target_title` VARCHAR(255),
  `full_name` VARCHAR(255),
  `email` VARCHAR(255),
  `phone` VARCHAR(255),
  `summary` TEXT,
  `font` VARCHAR(255) DEFAULT 'Plus Jakarta Sans',
  `line_spacing` DOUBLE DEFAULT 1.15,
  `paper_size` VARCHAR(50) DEFAULT 'A4',
  `ats_score` INT,
  `completeness` INT,
  `is_primary` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`template_id`) REFERENCES `cv_templates`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cv_experiences` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `cv_id` INT NOT NULL,
  `company_name` VARCHAR(255) NOT NULL,
  `position` VARCHAR(255) NOT NULL,
  `location` VARCHAR(255),
  `start_date` DATE NOT NULL,
  `end_date` DATE,
  `sort_order` INT NOT NULL DEFAULT 0,
  FOREIGN KEY (`cv_id`) REFERENCES `cvs`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cv_bullets` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `experience_id` INT NOT NULL,
  `content` TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  FOREIGN KEY (`experience_id`) REFERENCES `cv_experiences`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cv_skills` (
  `cv_id` INT NOT NULL,
  `skill_id` INT NOT NULL,
  PRIMARY KEY (`cv_id`, `skill_id`),
  FOREIGN KEY (`cv_id`) REFERENCES `cvs`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`skill_id`) REFERENCES `skills`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cv_educations` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `cv_id` INT NOT NULL,
  `school` VARCHAR(255) NOT NULL,
  `degree` VARCHAR(255),
  `start_year` INT,
  `end_year` INT,
  FOREIGN KEY (`cv_id`) REFERENCES `cvs`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `job_code` VARCHAR(100) NOT NULL UNIQUE,
  `company_id` INT NOT NULL,
  `recruiter_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `level` VARCHAR(50),
  `department` VARCHAR(255),
  `work_mode` VARCHAR(50) CHECK (work_mode IN ('hybrid','on_site','remote')),
  `location` VARCHAR(255),
  `salary_min` INT,
  `salary_max` INT,
  `salary_negotiable` INT NOT NULL DEFAULT 0,
  `show_salary` INT NOT NULL DEFAULT 1,
  `responsibilities` TEXT,
  `requirements` TEXT,
  `benefits` TEXT,
  `headcount` INT NOT NULL DEFAULT 1,
  `hired_count` INT NOT NULL DEFAULT 0,
  `priority` VARCHAR(50) CHECK (priority IN ('urgent','strategic') OR priority IS NULL),
  `status` VARCHAR(50) NOT NULL DEFAULT 'draft' CHECK (status IN ('draft','open','paused','closed')),
  `deadline` DATE,
  `created_at` DATETIME NOT NULL,
  `paused_at` DATETIME,
  FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`),
  FOREIGN KEY (`recruiter_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_skills` (
  `job_id` INT NOT NULL,
  `skill_id` INT NOT NULL,
  `kind` VARCHAR(50) NOT NULL CHECK (kind IN ('must_have','nice_to_have')),
  PRIMARY KEY (`job_id`, `skill_id`),
  FOREIGN KEY (`job_id`) REFERENCES `jobs`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`skill_id`) REFERENCES `skills`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_knockout_questions` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `job_id` INT NOT NULL,
  `question` VARCHAR(255) NOT NULL,
  `answer_type` VARCHAR(50) NOT NULL CHECK (answer_type IN ('yes_no','multiple_choice')),
  `is_required` INT NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  FOREIGN KEY (`job_id`) REFERENCES `jobs`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pipeline_stages` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(100) NOT NULL UNIQUE,
  `name` VARCHAR(255) NOT NULL,
  `sort_order` INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `applications` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `job_id` INT NOT NULL,
  `candidate_id` INT NOT NULL,
  `cv_id` INT,
  `stage_id` INT NOT NULL,
  `ats_score` INT,
  `rating` DOUBLE,
  `offered_salary` INT,
  `offer_deadline` DATE,
  `onboarding_date` DATE,
  `applied_at` DATETIME NOT NULL,
  UNIQUE (`job_id`, `candidate_id`),
  FOREIGN KEY (`job_id`) REFERENCES `jobs`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`candidate_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`cv_id`) REFERENCES `cvs`(`id`),
  FOREIGN KEY (`stage_id`) REFERENCES `pipeline_stages`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `interviews` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `application_id` INT NOT NULL,
  `round` VARCHAR(255) NOT NULL,
  `interviewer_name` VARCHAR(255),
  `mode` VARCHAR(50) CHECK (mode IN ('online','offline')),
  `scheduled_at` DATETIME NOT NULL,
  `score` DOUBLE,
  `feedback` TEXT,
  `csat` DOUBLE,
  FOREIGN KEY (`application_id`) REFERENCES `applications`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `saved_candidates` (
  `recruiter_id` INT NOT NULL,
  `candidate_id` INT NOT NULL,
  `saved_at` DATETIME NOT NULL,
  `note` VARCHAR(255),
  PRIMARY KEY (`recruiter_id`, `candidate_id`),
  FOREIGN KEY (`recruiter_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`candidate_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `saved_jobs` (
  `user_id` INT NOT NULL,
  `job_id` INT NOT NULL,
  `saved_at` DATETIME NOT NULL,
  PRIMARY KEY (`user_id`, `job_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`job_id`) REFERENCES `jobs`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `vouchers` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(100) NOT NULL UNIQUE,
  `discount_amount` INT NOT NULL,
  `audience_note` VARCHAR(255),
  `expires_at` DATETIME,
  `is_active` INT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `invoices` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `invoice_no` VARCHAR(100) NOT NULL UNIQUE,
  `user_id` INT NOT NULL,
  `company_id` INT,
  `plan_id` INT NOT NULL,
  `voucher_id` INT,
  `list_amount` INT NOT NULL,
  `discount_amount` INT NOT NULL DEFAULT 0,
  `amount` INT NOT NULL,
  `vat_included` INT NOT NULL DEFAULT 1,
  `vat_invoice_requested` INT NOT NULL DEFAULT 0,
  `payment_method` VARCHAR(50) NOT NULL CHECK (payment_method IN ('vietqr','vnpay','momo','visa','stripe','bank_wire')),
  `gateway` VARCHAR(255),
  `gateway_ref` VARCHAR(255),
  `status` VARCHAR(50) NOT NULL CHECK (status IN ('success','processing','refunded','failed')),
  `note` VARCHAR(255),
  `created_at` DATETIME NOT NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`),
  FOREIGN KEY (`plan_id`) REFERENCES `subscription_plans`(`id`),
  FOREIGN KEY (`voucher_id`) REFERENCES `vouchers`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `subscriptions` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `plan_id` INT NOT NULL,
  `invoice_id` INT,
  `started_at` DATETIME NOT NULL,
  `expires_at` DATETIME,
  `auto_renew` INT NOT NULL DEFAULT 0,
  `status` VARCHAR(50) NOT NULL CHECK (status IN ('active','expired','cancelled')),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`plan_id`) REFERENCES `subscription_plans`(`id`),
  FOREIGN KEY (`invoice_id`) REFERENCES `invoices`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notifications` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `body` TEXT,
  `is_read` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_users_role ON users(role_id);
CREATE INDEX idx_users_status ON users(status);
CREATE INDEX idx_cvs_user ON cvs(user_id);
CREATE INDEX idx_jobs_company ON jobs(company_id);
CREATE INDEX idx_jobs_status ON jobs(status);
CREATE INDEX idx_app_job_stage ON applications(job_id, stage_id);
CREATE INDEX idx_invoices_status ON invoices(status);
CREATE INDEX idx_invoices_date ON invoices(created_at);

CREATE TABLE `cover_letters` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `job_id` INT,
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`job_id`) REFERENCES `jobs`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE VIEW v_pipeline_board AS
SELECT j.job_code, j.title AS job_title, s.name AS stage, u.full_name AS candidate,
       cp.headline, cp.current_company, a.ats_score, a.rating
FROM applications a
JOIN jobs j ON j.id = a.job_id
JOIN pipeline_stages s ON s.id = a.stage_id
JOIN users u ON u.id = a.candidate_id
LEFT JOIN candidate_profiles cp ON cp.user_id = u.id;
CREATE VIEW v_revenue_by_plan AS
SELECT p.name AS plan, p.audience, COUNT(*) AS so_giao_dich, SUM(i.amount) AS doanh_thu
FROM invoices i JOIN subscription_plans p ON p.id = i.plan_id
WHERE i.status = 'success'
GROUP BY p.id;
CREATE VIEW v_job_progress AS
SELECT j.job_code, j.title, j.status, j.hired_count, j.headcount,
       ROUND(100.0 * j.hired_count / j.headcount) AS pct_tuyen_xong,
       (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS so_ung_vien
FROM jobs j;

SET FOREIGN_KEY_CHECKS = 1;

-- Dữ liệu bảng roles
INSERT INTO `roles` (`id`, `code`, `name`) VALUES
(1, 'admin', 'Quản trị viên'),
(2, 'recruiter', 'Nhà tuyển dụng'),
(3, 'candidate', 'Ứng viên');

-- Dữ liệu bảng subscription_plans
INSERT INTO `subscription_plans` (`id`, `code`, `name`, `audience`, `product_type`, `duration_months`, `list_price`, `sale_price`, `seats`, `description`, `is_active`) VALUES
(1, 'FREE', 'Free Member', 'candidate', 'subscription', NULL, 0, 0, NULL, '1 bản xuất PDF chuẩn ATS', 1),
(2, 'PRO_CAND_6M', 'Pro Candidate 6 tháng', 'candidate', 'subscription', 6, 599000, 599000, NULL, 'Tạo & sửa CV không giới hạn', 1),
(3, 'PRO_CAND_1Y', 'Pro Candidate 1 năm', 'candidate', 'subscription', 12, 999000, 599000, NULL, '48+ mẫu Harvard, PDF không watermark', 1),
(4, 'PRO_RECRUITER', 'Pro Recruiter', 'recruiter', 'subscription', 12, 12000000, 12000000, 3, 'Gói tuyển dụng cơ bản', 1),
(5, 'ENT_RECRUITER_6M', 'Enterprise Recruiter 6T', 'enterprise', 'subscription', 6, 36000000, 36000000, 10, '10 seat Headhunter', 1),
(6, 'ENT_SUITE_1Y', 'Enterprise Suite 1 năm', 'enterprise', 'subscription', 12, 72000000, 72000000, 25, '25 seat tuyển dụng', 1),
(7, 'ENT_CUSTOM_API', 'Enterprise Custom API', 'enterprise', 'custom', 12, 125000000, 125000000, NULL, 'Hạn ngạch ATS 20.000 hồ sơ', 1);

-- Dữ liệu bảng users
INSERT INTO `users` (`id`, `user_code`, `role_id`, `full_name`, `email`, `phone`, `password_hash`, `avatar_url`, `plan_id`, `status`, `note`, `marketing_opt_in`, `signup_provider`, `created_at`, `last_login_at`) VALUES
(1, 'USR-9901', 1, 'Trần Hoàng Khang', 'khang.tran@cvsmart.ai', '0900000001', 'pbkdf2_sha256$100000$817793364bfdcf8a$81f1cff0b4d8ed741fc9d492414f1d756f5ed567512a9147085be7be5645dc70', NULL, 6, 'active', NULL, 1, 'email', '2023-01-12 08:00:00', '2025-05-19 08:30:00'),
(2, 'USR-8412', 2, 'Lê Thuỳ Dung', 'dung.le@vngcorp.com', '0900000002', 'pbkdf2_sha256$100000$57b0860a180803aa$f5abbff1345f89cf2aefe0a3936ef5acaf6a8a2bcde7b0af7bf5313a0ccf8b03', NULL, 6, 'active', NULL, 1, 'email', '2023-04-05 08:30:00', '2025-05-19 08:30:00'),
(3, 'USR-7105', 3, 'Nguyễn Văn Minh', 'minh.nguyen@gmail.com', '0918345678', 'pbkdf2_sha256$100000$57c356c41d28db71$5b6754b63d35654fc56fff32b8ce2886fb64d6849d43de10fbe22c8dad195e5b', NULL, 3, 'active', NULL, 1, 'google', '2023-10-18 09:00:00', '2025-05-19 08:30:00'),
(4, 'USR-6302', 3, 'Phạm Đăng Khoa', 'khoa.pd@freelance-hub.io', '0900000003', 'pbkdf2_sha256$100000$e140dd1941a9b12e$11ac95fc0f74646ecbeddb3d32684ef41ed9020f3866cd94da39ee44167d8881', NULL, 1, 'locked', 'Bị tố cáo spam CV', 1, 'email', '2024-02-02 10:00:00', '2025-05-01 21:00:00'),
(5, 'USR-5022', 2, 'HR TechSolutions Corp', 'recruitment@techsolutions.vn', '0900000004', 'pbkdf2_sha256$100000$677a25d8110e1d6a$7676bd6bd8aef587ae4208496584d96a82c712dd0d7a19de507febbc7ae1c229', NULL, 4, 'unverified', 'Chờ duyệt GPKD', 1, 'email', '2025-05-19 07:12:00', NULL),
(6, 'USR-5100', 2, 'Trần Hoàng Yến', 'yen.tran@techcorp.vn', '0900000005', 'pbkdf2_sha256$100000$c940ba45ee4b216e$dc4f556e4533b38454de4557e71e1b849f7912278e5238c7e063ea4c615af105', NULL, 6, 'active', NULL, 1, 'email', '2024-06-01 09:00:00', '2025-05-19 08:30:00'),
(7, 'USR-5101', 2, 'Lê Hoàng Minh', 'minh.le@vngcorp.com', '0900000006', 'pbkdf2_sha256$100000$3326aa8c3a1d0a93$a117472934a158c9c0410326451cbc9e94f9b661a2f7487f86bd4bdeb4c37e48', NULL, 6, 'active', NULL, 1, 'email', '2024-03-10 09:00:00', '2025-05-19 08:30:00'),
(8, 'USR-7201', 3, 'Nguyễn Hoàng Minh', 'hoangminh.nguyen@mail.vn', '0900000001', 'pbkdf2_sha256$100000$89dd78b2e3aa1b4f$8f8ea9634b05d9967906b2e747170d0d8c3eaa89d0f2c631729d39f1973bb4db', NULL, 1, 'active', NULL, 1, 'email', '2025-03-01 09:00:00', '2025-05-19 07:00:00'),
(9, 'USR-7202', 3, 'Trần Thảo Linh', 'thaolinh.tran@mail.vn', '0900000002', 'pbkdf2_sha256$100000$3841d9c3f8f16a7a$a923256b620f5abc398be59ae4aadf6a71fb1999440ace73d86129acd318eb64', NULL, 1, 'active', NULL, 1, 'email', '2025-03-01 09:00:00', '2025-05-19 07:00:00'),
(10, 'USR-7203', 3, 'Lê Đăng Khoa', 'khoa.le@mail.vn', '0900000003', 'pbkdf2_sha256$100000$362e69f2c73e8d19$0b20e43f96431d5d779d906e37ce2c4ec65cf9c31f05728903a9ae34a1dea9f8', NULL, 1, 'active', NULL, 1, 'email', '2025-03-01 09:00:00', '2025-05-19 07:00:00'),
(11, 'USR-7204', 3, 'Phạm Quỳnh Anh', 'quynhanh.pham@mail.vn', '0900000004', 'pbkdf2_sha256$100000$6cdb3cffa974ab21$111007e48749e105dd50076e91df20158dea27ed40aeb71ac0113733ef550ed1', NULL, 1, 'active', NULL, 1, 'email', '2025-03-01 09:00:00', '2025-05-19 07:00:00'),
(12, 'USR-7205', 3, 'Lê Hoàng Long', 'long.le@mail.vn', '0900000005', 'pbkdf2_sha256$100000$c20c906630d579a8$e3438fc6971f3b8905189a2ed64d4086a462ef0070925f9f4a8ecb361514a092', NULL, 1, 'active', NULL, 1, 'email', '2025-03-01 09:00:00', '2025-05-19 07:00:00'),
(13, 'USR-7206', 3, 'Đặng Mỹ Linh', 'mylinh.dang@mail.vn', '0900000006', 'pbkdf2_sha256$100000$57cbd4d7eb858fc8$da141bc6d8c0f9bf3fbc6ff167165779569a37a99a736fd21c0e3cdc376409a0', NULL, 1, 'active', NULL, 1, 'email', '2025-03-01 09:00:00', '2025-05-19 07:00:00'),
(14, 'USR-7207', 3, 'Vũ Đức Thắng', 'thang.vu@mail.vn', '0900000007', 'pbkdf2_sha256$100000$dad84dbd3bca6c52$ad1b4df4c2d07fd29229f2abdb81ff2a94951478cad1a5deafe1986ed1a9858b', NULL, 1, 'active', NULL, 1, 'email', '2025-03-01 09:00:00', '2025-05-19 07:00:00'),
(15, 'USR-7208', 3, 'Trần Thị Thu Hà', 'thuha.tran@mail.vn', '0900000008', 'pbkdf2_sha256$100000$5ea3c41e49256b35$3f57aa7a54c2805189ba72a033d2752ec88cfa36f0ccc96a852563348bf72d4e', NULL, 1, 'active', NULL, 1, 'email', '2025-03-01 09:00:00', '2025-05-19 07:00:00'),
(16, 'USR-7209', 3, 'Phạm Quốc Bảo', 'bao.pham@mail.vn', '0900000009', 'pbkdf2_sha256$100000$60dcc5c10980711b$c0a049c0fded67d2dd160f1e45fe6206962c2b683896ed2fb3c15811f8962594', NULL, 1, 'active', NULL, 1, 'email', '2025-03-01 09:00:00', '2025-05-19 07:00:00'),
(17, 'USR-7210', 3, 'Hoàng Đình Trọng', 'trong.hoang@mail.vn', '0900000010', 'pbkdf2_sha256$100000$d570d4630a6efed0$a7a024f9de8fd9a9f653f6be7fc3b2a73ade8e1c4af32986955b8b3b99f3d09a', NULL, 1, 'active', NULL, 1, 'email', '2025-03-01 09:00:00', '2025-05-19 07:00:00'),
(18, 'USR-7211', 3, 'Bùi Ngọc Lan', 'lan.bui@mail.vn', '0900000011', 'pbkdf2_sha256$100000$118003d29c9815ef$2c674b848737a4e294374f0324910031a7831ae516347e6b4654a44ed29ef650', NULL, 1, 'active', NULL, 1, 'email', '2025-03-01 09:00:00', '2025-05-19 07:00:00'),
(19, 'USR-7212', 3, 'Ngô Gia Khiêm', 'khiem.ngo@mail.vn', '0900000012', 'pbkdf2_sha256$100000$fb2f4962938e5c9b$c6b6b79340f567b15df32750262ac25545067b5a67584140a4f24737139e418e', NULL, 1, 'active', NULL, 1, 'email', '2025-03-01 09:00:00', '2025-05-19 07:00:00'),
(20, 'USR-7213', 3, 'Trần Lê Hoàng Lan', 'hoanglan.tran@gmail.com', '0900000013', 'pbkdf2_sha256$100000$2ee3dbd1b5601f14$26d158c10cfa65367e7b0dce345d2d5ea1b81786fa5ed58cf4e34192d6c19001', NULL, 1, 'active', NULL, 1, 'email', '2025-03-01 09:00:00', '2025-05-19 07:00:00'),
(21, 'USR-7214', 3, 'Đặng Đình Toàn', 'toan.dd@techlead.io', '0900000014', 'pbkdf2_sha256$100000$bdf97a5103a9b4b9$d2bbd4bd2a5260ba0f19764d4c85b27e4e284f2948b9a0bf5ba057aa852a30d3', NULL, 1, 'active', NULL, 1, 'email', '2025-03-01 09:00:00', '2025-05-19 07:00:00'),
(22, 'USR-7215', 3, 'Vũ Mai Phương', 'phuong.vu@fpt.edu.vn', '0900000015', 'pbkdf2_sha256$100000$78060e89ca9729ba$e9c508154aa1b41d8e2bf10906bd9ef6e9a6101513330a570fabe5885e92b0c1', NULL, 1, 'active', NULL, 1, 'email', '2025-03-01 09:00:00', '2025-05-19 07:00:00');

-- Dữ liệu bảng companies
INSERT INTO `companies` (`id`, `name`, `tax_code`, `industry`, `website`, `verified`) VALUES
(1, 'VNG Corporation', '0303885505', 'Công nghệ', NULL, 1),
(2, 'TechCorp', '0312345678', 'Công nghệ', NULL, 1),
(3, 'Techcombank', '0100230800', 'Ngân hàng', NULL, 1),
(4, 'Shopee Vietnam', '0313437537', 'Thương mại điện tử', NULL, 1),
(5, 'HR TechSolutions Corp', NULL, 'Nhân sự', NULL, 0),
(6, 'CVSmart Technology JSC', '0109999999', 'Công nghệ', NULL, 1);

-- Dữ liệu bảng recruiter_profiles
INSERT INTO `recruiter_profiles` (`user_id`, `company_id`, `job_title`) VALUES
(2, 1, 'VNG Talent Lead'),
(5, 5, 'HR Manager'),
(6, 2, 'Talent Acquisition'),
(7, 1, 'VNG Talent Recruiter');

-- Dữ liệu bảng candidate_profiles
INSERT INTO `candidate_profiles` (`user_id`, `headline`, `current_company`, `location`, `years_experience`, `expected_salary_min`, `expected_salary_max`, `work_mode_pref`, `availability`, `education`, `english_level`, `linkedin_url`, `github_url`, `portfolio_url`) VALUES
(3, 'Senior Java Backend / Distributed Systems Architect', 'VNG Corporation (ZaloPay)', 'TP. Hồ Chí Minh', 6.0, 50, 70, 'hybrid', 'open_now', 'ĐH Bách Khoa TP.HCM', NULL, 'linkedin.com/in/minh-nguyen-dev', 'github.com/minh-cloud-arch', NULL),
(4, 'Freelance Developer', NULL, 'Đà Nẵng', 3.0, NULL, NULL, NULL, 'considering', NULL, NULL, NULL, NULL, NULL),
(8, 'Principal Frontend Architect & Tech Lead', 'VNG Corporation', 'TP. Hồ Chí Minh', 8.0, 65, 75, 'hybrid', 'open_now', 'ĐH Bách Khoa HCM (Loại Giỏi)', 'IELTS 7.5', NULL, NULL, NULL),
(9, 'Senior Product Designer (UI/UX)', 'Shopee Việt Nam', 'Hà Nội / Remote', 5.0, 45, 55, 'hybrid', 'open_now', 'ĐH Mỹ Thuật Công Nghiệp', '—', NULL, NULL, NULL),
(10, 'Senior Backend Developer (High Throughput)', 'MoMo Fintech', 'TP. Hồ Chí Minh', 6.0, 50, 65, 'hybrid', 'considering', 'ĐH Khoa Học Tự Nhiên', '—', NULL, NULL, NULL),
(11, 'Data Analyst / BI Specialist', 'Techcombank', 'Hà Nội', 4.0, 35, 45, 'hybrid', 'recently_applied', 'ĐH Kinh Tế Quốc Dân', '—', NULL, NULL, NULL),
(12, 'Lead Java Architect', 'FPT Software', 'TP. Hồ Chí Minh', 5.5, 50, 60, 'hybrid', 'open_now', 'ĐH Bách Khoa', '—', NULL, NULL, NULL),
(13, 'Backend & Cloud Dev', 'Momo', 'TP. Hồ Chí Minh', 3.0, 30, 38, 'hybrid', 'open_now', 'ĐH CNTT', '—', NULL, NULL, NULL),
(14, 'Senior Java / Kafka', 'Techcombank', 'Hà Nội', 4.0, 38, 48, 'hybrid', 'open_now', 'ĐH Bách Khoa Hà Nội', '—', NULL, NULL, NULL),
(15, 'Senior Java / Spring Core', 'VNG Corp', 'TP. Hồ Chí Minh', 4.5, 42, 50, 'hybrid', 'open_now', 'ĐH Khoa Học Tự Nhiên', '—', NULL, NULL, NULL),
(16, 'Distributed Systems Dev', 'Shopee VN', 'TP. Hồ Chí Minh', 3.0, 32, 40, 'hybrid', 'open_now', 'ĐH Công Nghệ', '—', NULL, NULL, NULL),
(17, 'Senior Backend Lead', 'Tiki Corp', 'TP. Hồ Chí Minh', 6.0, 50, 55, 'hybrid', 'open_now', 'ĐH Bách Khoa', '—', NULL, NULL, NULL),
(18, 'Senior Java Engineer', 'Ex-Viettel', 'Hà Nội', 4.0, 45, 48, 'hybrid', 'contacted', 'ĐH Bách Khoa Hà Nội', '—', NULL, NULL, NULL),
(19, 'Cloud Backend Dev', 'KMS Tech', 'TP. Hồ Chí Minh', 4.0, 45, 50, 'hybrid', 'contacted', 'ĐH CNTT', '—', NULL, NULL, NULL),
(20, 'Marketing Executive', 'Freelance', 'TP. Hồ Chí Minh', 2.0, 15, 20, 'hybrid', 'open_now', 'ĐH Kinh Tế', '—', NULL, NULL, NULL),
(21, 'Tech Lead', 'TechLead.io', 'Hà Nội', 8.0, 60, 80, 'hybrid', 'considering', 'ĐH Bách Khoa', '—', NULL, NULL, NULL),
(22, 'Sinh viên', 'FPT University', 'Hà Nội', 0.0, 8, 12, 'hybrid', 'open_now', 'ĐH FPT', '—', NULL, NULL, NULL);

-- Dữ liệu bảng skills
INSERT INTO `skills` (`id`, `name`, `category`) VALUES
(1, 'Java 17/21', 'Ngôn ngữ'),
(2, 'Spring Boot 3', 'Framework'),
(3, 'Spring Cloud', 'Framework'),
(4, 'Golang', 'Ngôn ngữ'),
(5, 'Hibernate / JPA', 'Framework'),
(6, 'Apache Kafka', 'Hệ thống phân tán'),
(7, 'Redis', 'Hệ thống phân tán'),
(8, 'PostgreSQL', 'Cơ sở dữ liệu'),
(9, 'Elasticsearch', 'Hệ thống phân tán'),
(10, 'Docker & Kubernetes', 'DevOps'),
(11, 'React.js', 'Frontend'),
(12, 'Node.js / NestJS', 'Backend'),
(13, 'TypeScript', 'Ngôn ngữ'),
(14, 'Microservices', 'Kiến trúc'),
(15, 'RAG Architecture', 'AI'),
(16, 'LangChain / LlamaIndex', 'AI'),
(17, 'AWS', 'Cloud'),
(18, 'Kafka Event Streaming', 'Hệ thống phân tán'),
(19, 'Generative AI', 'AI'),
(20, 'Next.js', 'Frontend'),
(21, 'Figma', 'Design'),
(22, 'SQL', 'Cơ sở dữ liệu'),
(23, 'Python (Pandas)', 'Ngôn ngữ'),
(24, 'Power BI', 'Dữ liệu'),
(25, 'Apache Flink', 'Hệ thống phân tán'),
(26, 'Terraform', 'DevOps'),
(27, 'Growth Marketing', 'Marketing'),
(28, 'Product Management', 'Sản phẩm'),
(29, 'LLM APIs', 'AI'),
(30, 'Micro-frontend', 'Frontend');

-- Dữ liệu bảng candidate_skills
INSERT INTO `candidate_skills` (`user_id`, `skill_id`) VALUES
(3, 1),
(3, 2),
(3, 3),
(3, 4),
(3, 5),
(3, 6),
(3, 7),
(3, 8),
(3, 9),
(3, 10),
(3, 14),
(8, 11),
(8, 13),
(8, 30),
(8, 20),
(9, 21),
(10, 4),
(10, 14),
(10, 10),
(10, 7),
(10, 6),
(11, 22),
(11, 23),
(11, 24),
(12, 1),
(12, 2),
(12, 14),
(13, 1),
(13, 2),
(13, 14),
(14, 1),
(14, 2),
(14, 14),
(15, 1),
(15, 2),
(15, 14),
(16, 1),
(16, 2),
(16, 14),
(17, 1),
(17, 2),
(17, 14),
(18, 1),
(18, 2),
(18, 14),
(19, 1),
(19, 2),
(19, 14),
(14, 6),
(14, 7);

-- Dữ liệu bảng candidate_certifications
INSERT INTO `candidate_certifications` (`id`, `user_id`, `name`, `issuer`) VALUES
(1, 9, 'NN/g UX Certified', 'Nielsen Norman Group'),
(2, 10, 'AWS Certified Solutions Architect - Professional', 'Amazon Web Services'),
(3, 11, 'Microsoft Certified: Data Analyst', 'Microsoft');

-- Dữ liệu bảng industries
INSERT INTO `industries` (`id`, `name`) VALUES
(1, 'IT Software'),
(2, 'DevOps'),
(3, 'AI/ML'),
(4, 'Data Engineer'),
(5, 'Tài chính'),
(6, 'Kiểm toán'),
(7, 'Luật sư'),
(8, 'Product Design'),
(9, 'Marketing'),
(10, 'Quản trị cấp cao'),
(11, 'CEO/COO');

-- Dữ liệu bảng cv_templates
INSERT INTO `cv_templates` (`id`, `code`, `name`, `description`, `column_layout`, `access_tier`, `ats_score`, `usage_count`, `status`, `thumbnail_file`, `css_layout`, `version`, `updated_by`, `updated_at`) VALUES
(1, 'TPL-08', 'Modern Tech Lead', 'Bố cục 1 cột tối ưu quét ATS cho chuyên gia kỹ thuật cao cấp, Tech Lead, Solution Architect.', '1_column', 'pro_vip', 99.5, 28310, 'published', 'tpl_tech_08_cover.png', NULL, 'v2.4.0', 3, '2025-05-18 14:20:00'),
(2, 'TPL-01', 'Harvard Classic Pro', 'Chuẩn form hàm lâm quốc tế, tương thích tuyệt đối 100% với hệ thống Workday, Taleo.', '1_column', 'free', 99.8, 68420, 'published', 'tpl_harvard_01_cover.png', NULL, 'v3.1.0', 1, '2025-05-18 14:20:00'),
(3, 'TPL-14', 'Creative Product Designer', 'Tích hợp khung liên kết Portfolio, Behance và Dribbble, tối ưu hoá cho UI/UX Lead.', '2_column', 'pro_vip', 96.2, 15920, 'published', 'tpl_creative_14_cover.png', NULL, 'v1.4.0', 1, '2025-05-18 14:20:00'),
(4, 'TPL-22', 'C-Suite Executive Officer', 'Dành cho Tổng giám đốc điều hành, Phó chủ tịch & Ban quản trị với các khối KPI.', '1_column', 'enterprise', 98.0, 0, 'draft', 'tpl_csuite_22_cover.png', NULL, 'v0.9.0', 1, '2025-05-18 14:20:00');

-- Dữ liệu bảng cv_template_industries
INSERT INTO `cv_template_industries` (`template_id`, `industry_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(2, 5),
(2, 6),
(2, 7),
(3, 8),
(3, 9),
(4, 10),
(4, 11);

-- Dữ liệu bảng cvs
INSERT INTO `cvs` (`id`, `user_id`, `template_id`, `title`, `target_title`, `full_name`, `email`, `phone`, `summary`, `font`, `line_spacing`, `paper_size`, `ats_score`, `completeness`, `is_primary`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'CV_Senior_Java_NguyenVanMinh', 'Senior Java Backend / Distributed Systems Architect', 'Nguyễn Văn Minh', 'minh.nguyen.backend@gmail.com', '(+84) 918 345 678', 'Kỹ sư Java Backend với 6+ năm kinh nghiệm thiết kế hệ thống phân tán chịu tải cao, xử lý giao dịch tài chính quy mô lớn. Thành thạo Spring Boot, Kafka, Microservices và tối ưu cơ sở dữ liệu. Đã dẫn dắt nâng cấp hệ thống thanh toán đạt 99.99% uptime và giảm 35% độ trễ API.', 'Plus Jakarta Sans', 1.15, 'A4', 94, 100, 1, '2025-02-01 10:00:00', '2025-05-19 14:00:00'),
(2, 3, 2, 'CV_Backend_Bản_Cũ', 'Java Developer', 'Nguyễn Văn Minh', NULL, NULL, NULL, 'Plus Jakarta Sans', 1.15, 'A4', 71, 80, 0, '2024-11-01 10:00:00', '2025-02-01 10:00:00'),
(3, 12, 2, 'CV_long', 'Senior Java Engineer', NULL, NULL, NULL, NULL, 'Plus Jakarta Sans', 1.15, 'A4', 90, 100, 1, '2025-04-01 09:00:00', '2025-05-10 09:00:00'),
(4, 13, 2, 'CV_mylinh', 'Senior Java Engineer', NULL, NULL, NULL, NULL, 'Plus Jakarta Sans', 1.15, 'A4', 90, 100, 1, '2025-04-01 09:00:00', '2025-05-10 09:00:00'),
(5, 14, 2, 'CV_thang', 'Senior Java Engineer', NULL, NULL, NULL, NULL, 'Plus Jakarta Sans', 1.15, 'A4', 90, 100, 1, '2025-04-01 09:00:00', '2025-05-10 09:00:00'),
(6, 15, 2, 'CV_thuha', 'Senior Java Engineer', NULL, NULL, NULL, NULL, 'Plus Jakarta Sans', 1.15, 'A4', 90, 100, 1, '2025-04-01 09:00:00', '2025-05-10 09:00:00'),
(7, 16, 2, 'CV_quocbao', 'Senior Java Engineer', NULL, NULL, NULL, NULL, 'Plus Jakarta Sans', 1.15, 'A4', 90, 100, 1, '2025-04-01 09:00:00', '2025-05-10 09:00:00'),
(8, 17, 2, 'CV_dinhtrong', 'Senior Java Engineer', NULL, NULL, NULL, NULL, 'Plus Jakarta Sans', 1.15, 'A4', 90, 100, 1, '2025-04-01 09:00:00', '2025-05-10 09:00:00'),
(9, 18, 2, 'CV_ngoclan', 'Senior Java Engineer', NULL, NULL, NULL, NULL, 'Plus Jakarta Sans', 1.15, 'A4', 90, 100, 1, '2025-04-01 09:00:00', '2025-05-10 09:00:00'),
(10, 19, 2, 'CV_giakhiem', 'Senior Java Engineer', NULL, NULL, NULL, NULL, 'Plus Jakarta Sans', 1.15, 'A4', 90, 100, 1, '2025-04-01 09:00:00', '2025-05-10 09:00:00');

-- Dữ liệu bảng cv_experiences
INSERT INTO `cv_experiences` (`id`, `cv_id`, `company_name`, `position`, `location`, `start_date`, `end_date`, `sort_order`) VALUES
(1, 1, 'VNG Corporation (ZaloPay)', 'Senior Backend Engineer', 'TP. Hồ Chí Minh', '2021-03-01', NULL, 1),
(2, 1, 'FPT Software Global', 'Software Engineer (Java Core & Microservices)', 'TP. Hồ Chí Minh', '2018-06-01', '2021-02-28', 2);

-- Dữ liệu bảng cv_bullets
INSERT INTO `cv_bullets` (`id`, `experience_id`, `content`, `sort_order`) VALUES
(1, 1, 'Tái cấu trúc kiến trúc thanh toán xử lý hơn 1.2M giao dịch/ngày, giảm 35% latency API và duy trì SLA 99.99%.', 0),
(2, 1, 'Thiết kế & triển khai 12 microservices xử lý 500k req/s, giảm 40% chi phí hạ tầng cloud.', 1),
(3, 1, 'Dẫn dắt nhóm 5 kỹ sư triển khai công nghệ Event-Driven qua Apache Kafka, triệt tiêu nghẽn dữ liệu đỉnh tải.', 2),
(4, 2, 'Phát triển module quản lý tài khoản ngân hàng số cho khách hàng Nhật Bản.', 3),
(5, 2, 'Tối ưu hóa hơn 80 câu lệnh SQL phức tạp trên cơ sở dữ liệu Oracle, tăng tốc độ sinh báo cáo tài chính lên 2.5 lần.', 4);

-- Dữ liệu bảng cv_skills
INSERT INTO `cv_skills` (`cv_id`, `skill_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10);

-- Dữ liệu bảng cv_educations
INSERT INTO `cv_educations` (`id`, `cv_id`, `school`, `degree`, `start_year`, `end_year`) VALUES
(1, 1, 'ĐH Bách Khoa TP.HCM', 'Kỹ sư Khoa học Máy tính', 2014, 2018);

-- Dữ liệu bảng cover_letters
INSERT INTO `cover_letters` (`id`, `user_id`, `job_id`, `title`, `content`, `created_at`) VALUES
(1, 3, 4, 'Thư ứng tuyển - Senior Fullstack Engineer VNG', 'Kính gửi Anh/Chị Bộ phận Tuyển dụng VNG,\n\nVới hơn 6 năm kinh nghiệm xây dựng hệ thống thanh toán chịu tải cao, tôi tin rằng mình phù hợp với vị trí Senior Fullstack Engineer...', '2025-11-22 09:50:00');

-- Dữ liệu bảng jobs
INSERT INTO `jobs` (`id`, `job_code`, `company_id`, `recruiter_id`, `title`, `level`, `department`, `work_mode`, `location`, `salary_min`, `salary_max`, `salary_negotiable`, `show_salary`, `responsibilities`, `requirements`, `benefits`, `headcount`, `hired_count`, `priority`, `status`, `deadline`, `created_at`, `paused_at`) VALUES
(1, 'TC-2025-DEV01', 2, 6, 'Senior Java Backend Engineer', 'Senior', 'TechCore Dept', 'hybrid', 'TP.HCM', 38, 55, 0, 1, NULL, NULL, NULL, 25, 18, 'urgent', 'open', '2025-11-30', '2025-10-01 09:00:00', NULL),
(2, 'TC-2025-PM04', 2, 6, 'Lead AI & LLM Product Manager', 'Lead', 'AI Innovation Lab', 'remote', 'Hà Nội / Remote', 50, 70, 0, 1, NULL, NULL, NULL, 15, 12, 'strategic', 'open', '2025-11-25', '2025-10-01 09:00:00', NULL),
(3, 'TC-2025-MKT02', 2, 6, 'Senior B2B Growth Marketing Specialist', 'Senior', 'Growth & Revenue', 'on_site', 'TP.HCM', 25, 35, 0, 1, NULL, NULL, NULL, 8, 8, NULL, 'paused', NULL, '2025-10-01 09:00:00', '2025-11-10 09:00:00'),
(4, 'VNG-2025-FS01', 1, 7, 'Senior Fullstack Engineer (React / Node.js & GenAI)', 'Senior (4-6 năm)', 'ZaloPay - Cloud Core Platform', 'hybrid', 'VNG Campus, Quận 7, TP. Hồ Chí Minh', 45, 70, 0, 1, '- Tham gia thiết kế kiến trúc và phát triển hệ thống Cloud Gateway, Core API hỗ trợ hơn 25 triệu người dùng hoạt động hàng ngày tại ZaloPay.\n- Trực tiếp xây dựng các tính năng AI Assistant tương tác nội bộ ứng dụng sử dụng LLM APIs, Vector Search (Pinecone/Milvus) và LangChain.\n- Tối ưu hóa hiệu năng front-end React.js (Next.js 14 App Router, Web Vitals).', '- Tối thiểu 4 năm kinh nghiệm làm việc thực tế với JavaScript/TypeScript, React.js và hệ sinh thái Node.js (NestJS hoặc Express).\n- Hiểu biết vững chắc về kiến trúc Distributed Systems, Microservices, Message Brokers (Apache Kafka hoặc RabbitMQ).\n- Kinh nghiệm thực tiễn với cơ sở dữ liệu quy mô lớn: PostgreSQL, Redis.', '- Thu nhập cạnh tranh lên tới 70.000.000 VNĐ/tháng + Lương tháng 13 + Thưởng hiệu suất (Performance Bonus 2 - 3.5 tháng).\n- Gói bảo hiểm sức khỏe quốc tế VNG Care dành cho bản thân và người thân trong gia đình.', 3, 0, NULL, 'open', '2025-12-31', '2025-11-20 14:38:00', NULL);

-- Dữ liệu bảng job_skills
INSERT INTO `job_skills` (`job_id`, `skill_id`, `kind`) VALUES
(1, 1, 'must_have'),
(1, 2, 'must_have'),
(1, 6, 'must_have'),
(1, 7, 'must_have'),
(1, 14, 'must_have'),
(1, 25, 'nice_to_have'),
(1, 10, 'nice_to_have'),
(4, 11, 'must_have'),
(4, 12, 'must_have'),
(4, 13, 'must_have'),
(4, 8, 'must_have'),
(4, 14, 'must_have'),
(4, 15, 'nice_to_have'),
(4, 16, 'nice_to_have'),
(4, 17, 'nice_to_have'),
(4, 18, 'nice_to_have'),
(2, 29, 'must_have'),
(2, 28, 'must_have'),
(2, 19, 'must_have'),
(3, 27, 'must_have');

-- Dữ liệu bảng job_knockout_questions
INSERT INTO `job_knockout_questions` (`id`, `job_id`, `question`, `answer_type`, `is_required`, `sort_order`) VALUES
(1, 4, 'Bạn đã có tối thiểu 4 năm kinh nghiệm thực chiến với React.js và Node.js chưa?', 'yes_no', 1, 1),
(2, 4, 'Bạn có sẵn sàng làm việc tại Campus Quận 7 theo lịch Hybrid (3 ngày office / 2 ngày WFH)?', 'multiple_choice', 1, 2);

-- Dữ liệu bảng pipeline_stages
INSERT INTO `pipeline_stages` (`id`, `code`, `name`, `sort_order`) VALUES
(1, 'new', 'Hồ sơ mới / Đã lưu', 1),
(2, 'screened', 'Đã sàng lọc', 2),
(3, 'tech_interview', 'Tech Interview Round', 3),
(4, 'culture_offer', 'Culture Fit & Offer', 4),
(5, 'hired', 'Tuyển Thành Công', 5);

-- Dữ liệu bảng applications
INSERT INTO `applications` (`id`, `job_id`, `candidate_id`, `cv_id`, `stage_id`, `ats_score`, `rating`, `offered_salary`, `offer_deadline`, `onboarding_date`, `applied_at`) VALUES
(1, 1, 8, NULL, 1, 94, 4.9, NULL, NULL, NULL, '2025-11-12 10:00:00'),
(2, 1, 13, 4, 1, 89, 4.7, NULL, NULL, NULL, '2025-11-12 10:00:00'),
(3, 1, 12, 3, 2, 96, 5.0, NULL, NULL, NULL, '2025-11-12 10:00:00'),
(4, 1, 14, 5, 2, 91, 4.8, NULL, NULL, NULL, '2025-11-12 10:00:00'),
(5, 1, 15, 6, 3, 92, 4.9, NULL, NULL, NULL, '2025-11-12 10:00:00'),
(6, 1, 16, 7, 3, 87, 4.6, NULL, NULL, NULL, '2025-11-12 10:00:00'),
(7, 1, 17, 8, 4, 95, 4.95, 52, '2025-11-22', NULL, '2025-11-12 10:00:00'),
(8, 1, 18, 9, 5, NULL, 5.0, 45, NULL, '2025-11-01', '2025-11-12 10:00:00'),
(9, 1, 19, 10, 5, NULL, 4.8, 48, NULL, NULL, '2025-11-12 10:00:00'),
(10, 4, 8, NULL, 2, 94, NULL, NULL, NULL, NULL, '2025-11-21 09:00:00'),
(11, 4, 3, 1, 1, 94, NULL, NULL, NULL, NULL, '2025-11-22 10:00:00'),
(12, 2, 9, NULL, 1, 90, NULL, NULL, NULL, NULL, '2025-11-15 10:00:00');

-- Dữ liệu bảng interviews
INSERT INTO `interviews` (`id`, `application_id`, `round`, `interviewer_name`, `mode`, `scheduled_at`, `score`, `feedback`, `csat`) VALUES
(1, 5, 'Technical Round 1', 'Hoàng Nam (Tech Lead)', 'online', '2025-11-20 15:30:00', NULL, NULL, NULL),
(2, 8, 'Technical Round 1', 'Hoàng Nam (Tech Lead)', 'online', '2025-11-05 14:00:00', 9.0, 'Kiến thức hệ thống phân tán vững.', 5.0),
(3, 7, 'Culture Fit', 'Trần Hoàng Yến', 'offline', '2025-11-14 10:00:00', 8.8, 'Phù hợp văn hóa, đã gửi Offer Letter.', 4.9);

-- Dữ liệu bảng saved_candidates
INSERT INTO `saved_candidates` (`recruiter_id`, `candidate_id`, `saved_at`, `note`) VALUES
(7, 8, '2025-11-18 09:00:00', NULL),
(7, 9, '2025-11-18 09:00:00', NULL),
(7, 10, '2025-11-18 09:00:00', NULL);

-- Dữ liệu bảng saved_jobs
INSERT INTO `saved_jobs` (`user_id`, `job_id`, `saved_at`) VALUES
(3, 1, '2025-11-19 20:00:00');

-- Dữ liệu bảng vouchers
INSERT INTO `vouchers` (`id`, `code`, `discount_amount`, `audience_note`, `expires_at`, `is_active`) VALUES
(1, 'AI2025', 50000, 'Sinh viên & ứng viên trẻ', '2025-12-31', 1);

-- Dữ liệu bảng invoices
INSERT INTO `invoices` (`id`, `invoice_no`, `user_id`, `company_id`, `plan_id`, `voucher_id`, `list_amount`, `discount_amount`, `amount`, `vat_included`, `vat_invoice_requested`, `payment_method`, `gateway`, `gateway_ref`, `status`, `note`, `created_at`) VALUES
(1, 'INV-2025-8842', 2, 3, 6, NULL, 72000000, 0, 72000000, 1, 1, 'vietqr', 'VNPAY / VietQR', NULL, 'success', '25 Seats Tuyển dụng', '2025-05-19 15:42:00'),
(2, 'INV-2025-8841', 7, 1, 5, NULL, 36000000, 0, 36000000, 1, 1, 'visa', 'Visa / Mastercard', NULL, 'success', '10 Seats Headhunter', '2025-05-19 14:11:00'),
(3, 'INV-2025-8840', 20, NULL, 2, NULL, 599000, 0, 599000, 1, 0, 'vnpay', 'VNPAY / VietQR', NULL, 'success', 'Tạo CV & Chấm điểm ATS', '2025-05-19 11:30:00'),
(4, 'INV-2025-8838', 5, 4, 7, NULL, 125000000, 0, 125000000, 1, 1, 'bank_wire', NULL, NULL, 'processing', 'Chờ đối soát UNC - Hạn ngạch ATS 20.000 hồ sơ', '2025-05-19 08:40:00'),
(5, 'INV-2025-8835', 22, NULL, 3, NULL, 899000, 0, -899000, 1, 0, 'visa', 'Visa / Mastercard', NULL, 'refunded', 'Đăng ký trùng lặp do lag mạng - Mã GD #REF-4421', '2025-05-18 17:10:00'),
(6, 'INV-2025-8830', 3, NULL, 3, 1, 999000, 450000, 549000, 1, 0, 'vietqr', 'VNPAY / VietQR', NULL, 'success', 'CVSMART PRO USR7105', '2025-05-10 20:00:00');

-- Dữ liệu bảng subscriptions
INSERT INTO `subscriptions` (`id`, `user_id`, `plan_id`, `invoice_id`, `started_at`, `expires_at`, `auto_renew`, `status`) VALUES
(1, 3, 3, 6, '2025-05-10 20:02:00', '2026-05-10', 1, 'active'),
(2, 2, 6, 1, '2025-05-19 15:45:00', '2026-05-19', 0, 'active'),
(3, 7, 5, 2, '2025-05-19 14:15:00', '2025-11-19', 0, 'expired');

-- Dữ liệu bảng notifications
INSERT INTO `notifications` (`id`, `user_id`, `title`, `body`, `is_read`, `created_at`) VALUES
(1, 3, 'Nhà tuyển dụng đã xem hồ sơ', 'CV_Senior_Java_NguyenVanMinh vừa được xem.', 0, '2025-05-19 14:33:00'),
(2, 7, '3 ứng viên mới ứng tuyển', 'Có hồ sơ mới cho vị trí Senior Java Backend Engineer.', 0, '2025-11-20 08:00:00');

