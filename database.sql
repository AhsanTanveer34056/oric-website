-- ============================================================
-- ORIC UAF Database Schema
-- Database: oric_uaf
-- Import this file in phpMyAdmin OR run: php artisan migrate --seed
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `oric_uaf`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `oric_uaf`;

-- Laravel framework tables (required by admin panel)
CREATE TABLE IF NOT EXISTS `migrations` (
    `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `migration` VARCHAR(255) NOT NULL,
    `batch`     INT NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
    `email`      VARCHAR(255) NOT NULL,
    `token`      VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid`       VARCHAR(255) NOT NULL UNIQUE,
    `connection` TEXT NOT NULL,
    `queue`      TEXT NOT NULL,
    `payload`    LONGTEXT NOT NULL,
    `exception`  LONGTEXT NOT NULL,
    `failed_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tokenable_type` VARCHAR(255) NOT NULL,
    `tokenable_id`   BIGINT UNSIGNED NOT NULL,
    `name`           VARCHAR(255) NOT NULL,
    `token`          VARCHAR(64) NOT NULL UNIQUE,
    `abilities`      TEXT NULL,
    `last_used_at`   TIMESTAMP NULL DEFAULT NULL,
    `expires_at`     TIMESTAMP NULL DEFAULT NULL,
    `created_at`     TIMESTAMP NULL DEFAULT NULL,
    `updated_at`     TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `tokenable` (`tokenable_type`, `tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 1. users
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`           VARCHAR(255) NOT NULL,
    `email`          VARCHAR(255) NOT NULL UNIQUE,
    `password`       VARCHAR(255) NOT NULL,
    `role`           ENUM('super_admin','director','content_manager','research_coordinator','finance_officer') NOT NULL DEFAULT 'content_manager',
    `status`         ENUM('active','inactive') NOT NULL DEFAULT 'active',
    `remember_token` VARCHAR(100) DEFAULT NULL,
    `created_at`     TIMESTAMP NULL DEFAULT NULL,
    `updated_at`     TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. publications
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `publications` (
    `id`        BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`     VARCHAR(255) NOT NULL,
    `authors`   TEXT NOT NULL,
    `abstract`  TEXT DEFAULT NULL,
    `journal`   VARCHAR(255) DEFAULT NULL,
    `doi`       VARCHAR(255) DEFAULT NULL,
    `year`      INT NOT NULL,
    `category`  VARCHAR(255) DEFAULT NULL,
    `file_path` VARCHAR(255) DEFAULT NULL,
    `status`    ENUM('published','pending','rejected') NOT NULL DEFAULT 'published',
    `citations` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_status_year` (`status`, `year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. events  (workshops, seminars, conferences)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `events` (
    `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`             VARCHAR(255) NOT NULL,
    `description`       TEXT NOT NULL,
    `type`              ENUM('workshop','seminar','conference','other') NOT NULL DEFAULT 'workshop',
    `event_date`        DATE NOT NULL,
    `start_time`        TIME DEFAULT NULL,
    `end_time`          TIME DEFAULT NULL,
    `venue`             VARCHAR(255) DEFAULT NULL,
    `image`             VARCHAR(255) DEFAULT NULL,
    `registration_link` VARCHAR(255) DEFAULT NULL,
    `seats`             INT DEFAULT NULL,
    `registered`        INT NOT NULL DEFAULT 0,
    `status`            ENUM('Upcoming','Open','Almost Full','Closed') NOT NULL DEFAULT 'Upcoming',
    `created_at`        TIMESTAMP NULL DEFAULT NULL,
    `updated_at`        TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_type_date` (`type`, `event_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4. research_projects
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `research_projects` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`          VARCHAR(255) NOT NULL,
    `pi_name`        VARCHAR(255) NOT NULL,
    `faculty`        VARCHAR(255) NOT NULL,
    `funding_source` VARCHAR(255) NOT NULL,
    `budget`         DECIMAL(15,2) NOT NULL DEFAULT 0,
    `start_date`     DATE NOT NULL,
    `end_date`       DATE NOT NULL,
    `status`         ENUM('active','completed','pending') NOT NULL DEFAULT 'active',
    `description`    TEXT DEFAULT NULL,
    `file_path`      VARCHAR(255) DEFAULT NULL,
    `created_at`     TIMESTAMP NULL DEFAULT NULL,
    `updated_at`     TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 5. success_stories
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `success_stories` (
    `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`           VARCHAR(255) NOT NULL,
    `description`     TEXT NOT NULL,
    `image`           VARCHAR(255) DEFAULT NULL,
    `researcher_name` VARCHAR(255) NOT NULL,
    `faculty`         VARCHAR(255) NOT NULL,
    `patent_status`   VARCHAR(100) DEFAULT NULL,
    `status`          ENUM('published','draft') NOT NULL DEFAULT 'published',
    `created_at`      TIMESTAMP NULL DEFAULT NULL,
    `updated_at`      TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 6. funding_opportunities
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `funding_opportunities` (
    `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`            VARCHAR(255) NOT NULL,
    `organization`     VARCHAR(255) DEFAULT NULL,
    `type`             VARCHAR(100) DEFAULT NULL,
    `deadline`         DATE DEFAULT NULL,
    `deadline_date`    DATE DEFAULT NULL,
    `description`      TEXT DEFAULT NULL,
    `application_link` VARCHAR(255) DEFAULT NULL,
    `budget`           DECIMAL(15,2) DEFAULT NULL,
    `status`           ENUM('active','closed','upcoming') NOT NULL DEFAULT 'active',
    `created_at`       TIMESTAMP NULL DEFAULT NULL,
    `updated_at`       TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_status_deadline` (`status`, `deadline_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 7. news_announcements
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `news_announcements` (
    `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`        VARCHAR(255) NOT NULL,
    `content`      TEXT NOT NULL,
    `type`         VARCHAR(100) NOT NULL DEFAULT 'Announcement',
    `featured`     TINYINT(1) NOT NULL DEFAULT 0,
    `image`        VARCHAR(255) DEFAULT NULL,
    `publish_date` DATE NOT NULL,
    `status`       ENUM('published','draft') NOT NULL DEFAULT 'published',
    `created_at`   TIMESTAMP NULL DEFAULT NULL,
    `updated_at`   TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_status_date` (`status`, `publish_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 8. contact_submissions
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `contact_submissions` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(255) NOT NULL,
    `email`      VARCHAR(255) NOT NULL,
    `phone`      VARCHAR(50) DEFAULT NULL,
    `subject`    VARCHAR(255) NOT NULL,
    `message`    TEXT NOT NULL,
    `status`     ENUM('new','read','replied','archived') NOT NULL DEFAULT 'new',
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 9. activity_logs
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `action`     VARCHAR(255) NOT NULL,
    `user_id`    BIGINT UNSIGNED DEFAULT NULL,
    `details`    TEXT DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 10. newsletter_subscribers
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email`      VARCHAR(255) NOT NULL UNIQUE,
    `status`     ENUM('active','unsubscribed') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 11. patents
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `patents` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`          VARCHAR(255) NOT NULL,
    `inventors`      VARCHAR(500) NOT NULL,
    `patent_no`      VARCHAR(100) DEFAULT NULL,
    `filing_date`    DATE NOT NULL,
    `patent_status`  ENUM('Filed','Under Examination','Published','Granted','Rejected') NOT NULL DEFAULT 'Filed',
    `technology`     VARCHAR(200) DEFAULT NULL,
    `country`        VARCHAR(100) NOT NULL DEFAULT 'Pakistan',
    `created_at`     TIMESTAMP NULL DEFAULT NULL,
    `updated_at`     TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_filing_date` (`filing_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Admin users  (password hash = "Admin@1234" via bcrypt)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
('ORIC Administrator', 'admin@uaf.edu.pk', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', 'active', NOW(), NOW()),
('Content Manager',   'editor@uaf.edu.pk', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'content_manager', 'active', NOW(), NOW());

-- Publications
INSERT INTO `publications` (`title`, `authors`, `journal`, `year`, `doi`, `category`, `citations`, `status`, `created_at`, `updated_at`) VALUES
('Machine Learning Applications in Precision Agriculture', 'Dr. Nadia Hassan, Dr. Imran Qureshi', 'Computers and Electronics in Agriculture', 2024, '10.1016/j.compag.2024.001', 'Journal Article', 47, 'published', NOW(), NOW()),
('Drought Tolerance Mechanisms in Pakistani Wheat Varieties', 'Dr. Aslam Khan, Dr. Kamran Hussain, Dr. Rabia Aslam', 'Field Crops Research', 2024, '10.1016/j.fcr.2024.002', 'Journal Article', 31, 'published', NOW(), NOW()),
('Biopesticide Formulation for Sustainable Crop Protection', 'Dr. Imran Qureshi, Dr. Sarah Ahmad', 'Pest Management Science', 2023, '10.1002/ps.2023.001', 'Journal Article', 58, 'published', NOW(), NOW()),
('Smart Irrigation System Using IoT Sensors', 'Dr. Tariq Mehmood, Dr. Aslam Khan', 'Agricultural Water Management', 2023, '10.1016/j.agwat.2023.003', 'Journal Article', 72, 'published', NOW(), NOW()),
('Economic Impact of Climate Change on Punjab Agriculture', 'Dr. Rabia Aslam, Dr. Saima Akram', 'Journal of Rural Studies', 2024, '10.1016/j.jrurstud.2024.004', 'Journal Article', 19, 'published', NOW(), NOW()),
('CRISPR-Cas9 Gene Editing in Crop Improvement', 'Dr. Fatima Zahra, Dr. Nadia Hassan', 'Plant Biotechnology Journal', 2024, '10.1111/pbi.2024.005', 'Journal Article', 24, 'published', NOW(), NOW()),
('Livestock Vaccine Development Against Foot-and-Mouth Disease', 'Dr. Saima Akram, Dr. Rabia Aslam', 'Vaccine', 2023, '10.1016/j.vaccine.2023.006', 'Journal Article', 41, 'published', NOW(), NOW()),
('Remote Sensing for Soil Health Mapping in Arid Zones', 'Dr. Tariq Mehmood, Dr. Kamran Hussain', 'Remote Sensing of Environment', 2023, '10.1016/j.rse.2023.007', 'Journal Article', 33, 'published', NOW(), NOW());

-- Events — Workshops
INSERT INTO `events` (`title`, `type`, `event_date`, `start_time`, `venue`, `description`, `seats`, `registered`, `status`, `created_at`, `updated_at`) VALUES
('Research Proposal Writing Workshop', 'workshop', '2026-06-15', '09:00:00', 'Senate Hall, UAF', 'Comprehensive workshop on writing winning research proposals for HEC and international grants. Covers literature review, methodology, and budget planning.', 60, 42, 'Open', NOW(), NOW()),
('Grant Management & Compliance Training', 'workshop', '2026-06-28', '10:00:00', 'ORIC Conference Room', 'Training on managing approved research grants, financial compliance, and progress reporting requirements.', 40, 38, 'Almost Full', NOW(), NOW()),
('Intellectual Property Rights Awareness', 'workshop', '2026-07-10', '09:30:00', 'Faculty of Sciences Seminar Hall', 'Understanding patents, copyrights, and trade secrets in academic research contexts.', 50, 15, 'Upcoming', NOW(), NOW()),
('Data Analysis with R & Python', 'workshop', '2026-07-22', '09:00:00', 'IT Lab, Faculty of CS & IT', 'Hands-on training in statistical data analysis tools for researchers.', 35, 0, 'Upcoming', NOW(), NOW()),
('Ethics in Research Workshop', 'workshop', '2025-11-20', '10:00:00', 'ORIC Training Room', 'Covering research ethics principles, plagiarism avoidance, and ethical approval procedures.', 45, 45, 'Closed', NOW(), NOW());

-- Events — Seminars
INSERT INTO `events` (`title`, `type`, `event_date`, `start_time`, `venue`, `description`, `seats`, `registered`, `status`, `created_at`, `updated_at`) VALUES
('International Seminar on Sustainable Agriculture', 'seminar', '2026-06-05', '10:00:00', 'Senate Hall, UAF', 'Distinguished international researchers present cutting-edge findings on climate-smart farming, soil health, and food security in South Asia.', 200, 145, 'Open', NOW(), NOW()),
('AI in Agricultural Sciences: Opportunities & Challenges', 'seminar', '2026-06-20', '14:00:00', 'Faculty of CS & IT Auditorium', 'National seminar bringing together computer scientists and agronomists to explore AI applications in crop monitoring and precision agriculture.', 150, 89, 'Open', NOW(), NOW()),
('One Health Approach to Livestock Management', 'seminar', '2026-07-08', '11:00:00', 'Faculty of Veterinary Sciences Hall', 'Interdisciplinary seminar on integrating human, animal, and environmental health perspectives in livestock disease management.', 100, 22, 'Upcoming', NOW(), NOW()),
('Water Security in Pakistan: Research Perspectives', 'seminar', '2025-10-15', '09:30:00', 'Senate Hall, UAF', 'National seminar examining groundwater depletion, irrigation efficiency, and policy interventions.', 180, 180, 'Closed', NOW(), NOW());

-- Events — Conferences
INSERT INTO `events` (`title`, `type`, `event_date`, `start_time`, `venue`, `description`, `seats`, `registered`, `status`, `created_at`, `updated_at`) VALUES
('International Conference on Agricultural Innovation 2026', 'conference', '2026-09-15', '09:00:00', 'Senate Hall & Faculty Pavilions, UAF', '3-day international conference showcasing the latest research in agricultural sciences, biotechnology, and food systems. Keynote speakers from 12 countries.', 500, 210, 'Open', NOW(), NOW()),
('National Symposium on Biotechnology & Genomics', 'conference', '2026-08-20', '09:00:00', 'Faculty of Sciences, UAF', '2-day symposium featuring presentations on CRISPR, genomics, and bioinformatics applications in agriculture.', 250, 78, 'Upcoming', NOW(), NOW()),
('2nd UAF Research Excellence Conference', 'conference', '2025-12-10', '09:00:00', 'Senate Hall, UAF', 'Annual conference showcasing UAF faculty research achievements across all disciplines.', 400, 400, 'Closed', NOW(), NOW());

-- Research Projects
INSERT INTO `research_projects` (`title`, `pi_name`, `faculty`, `funding_source`, `budget`, `start_date`, `end_date`, `status`, `description`, `created_at`, `updated_at`) VALUES
('Climate-Smart Agriculture for Punjab', 'Dr. Aslam Khan', 'Faculty of Agriculture', 'HEC - NRPU', 25500000, '2023-01-01', '2026-12-31', 'active', 'Developing climate-resilient crop varieties and sustainable farming practices for Punjab region.', NOW(), NOW()),
('AI-Based Crop Disease Detection', 'Dr. Nadia Hassan', 'Faculty of CS & IT', 'PSF', 12800000, '2024-03-01', '2026-08-31', 'active', 'Machine learning algorithms for early detection of crop diseases using image processing and deep neural networks.', NOW(), NOW()),
('Water-Efficient Smart Irrigation Systems', 'Dr. Tariq Mehmood', 'Faculty of Agri. Engineering', 'International - USDA', 45000000, '2023-06-01', '2027-05-31', 'active', 'IoT-enabled smart irrigation systems to reduce water consumption in agriculture by 40%.', NOW(), NOW()),
('Livestock Disease Management Research', 'Dr. Saima Akram', 'Faculty of Veterinary Sciences', 'HEC - TDF', 18200000, '2024-01-01', '2026-06-30', 'active', 'Developing vaccines and treatment protocols for FMD, PPR, and other common livestock diseases in Pakistan.', NOW(), NOW()),
('Sustainable Biological Pest Management', 'Dr. Imran Qureshi', 'Faculty of Sciences', 'Industry - Engro', 8500000, '2024-04-01', '2025-09-30', 'active', 'Biological pest control methods to reduce chemical pesticide usage in cotton and wheat crops.', NOW(), NOW()),
('Rural Socio-Economic Development Studies', 'Dr. Rabia Aslam', 'Faculty of Social Sciences', 'HEC - NRPU', 6000000, '2023-07-01', '2025-06-30', 'active', 'Socio-economic impact assessment of agricultural interventions in rural Punjab districts.', NOW(), NOW()),
('CRISPR Gene Editing for Wheat Improvement', 'Dr. Fatima Zahra', 'Faculty of Agriculture', 'HEC - NRPU', 32000000, '2024-09-01', '2027-08-31', 'pending', 'Applying CRISPR-Cas9 technology to develop wheat varieties with improved disease resistance and yield potential.', NOW(), NOW()),
('Post-Harvest Losses Reduction Technology', 'Dr. Kamran Hussain', 'Faculty of Agri. Engineering', 'PSF', 11000000, '2022-01-01', '2024-12-31', 'completed', 'Development of low-cost cold storage and packaging solutions to reduce post-harvest losses in fruits and vegetables.', NOW(), NOW());

-- Success Stories
INSERT INTO `success_stories` (`title`, `description`, `researcher_name`, `faculty`, `patent_status`, `status`, `created_at`, `updated_at`) VALUES
('Smart Irrigation Controller', 'IoT-based controller reduces water usage by 40% in wheat and sugarcane fields. Successfully licensed to AquaTech Solutions for commercial production and distribution across Punjab. Currently deployed on over 2,000 farms.', 'Dr. Tariq Mehmood', 'Faculty of Agri. Engineering', 'Commercialized', 'published', NOW(), NOW()),
('BioPesticide Formula BPF-7', 'Natural pest control solution developed from indigenous plant extracts now sold under the brand "CropShield" by BioCure Pakistan. Adopted by 500+ farms across Sindh and Punjab, reducing chemical pesticide use by 60%.', 'Dr. Imran Qureshi', 'Faculty of Sciences', 'Patent Filed', 'published', NOW(), NOW()),
('Climate-Resilient Wheat W-2024', 'Disease-resistant high-yield wheat variety increasing crop yield by 25% under water-stress conditions. Adopted by Punjab Seed Corporation for large-scale certified seed production and distribution to 50,000+ farmers.', 'Dr. Aslam Khan', 'Faculty of Agriculture', 'Published', 'published', NOW(), NOW()),
('AI Crop Disease Detector App', 'Mobile app using convolutional neural networks to identify 28 crop diseases from smartphone photos with 94% accuracy. Deployed by 10,000+ farmers across Pakistan with support from PARC and provincial agriculture departments.', 'Dr. Nadia Hassan', 'Faculty of CS & IT', 'Commercialized', 'published', NOW(), NOW());

-- Funding Opportunities
INSERT INTO `funding_opportunities` (`title`, `description`, `organization`, `type`, `budget`, `deadline`, `deadline_date`, `application_link`, `status`, `created_at`, `updated_at`) VALUES
('National Research Program for Universities (NRPU)', 'Supports high-quality research projects across all disciplines at Pakistani universities. Priority areas include agriculture, health, engineering, and social sciences.', 'Higher Education Commission (HEC)', 'National Grant', 10000000, '2026-08-30', '2026-08-30', 'https://hec.gov.pk/nrpu', 'active', NOW(), NOW()),
('Technology Development Fund (TDF)', 'Supports development of innovative technologies with strong commercialization potential. Requires an industry co-funding component of at least 20%.', 'Higher Education Commission (HEC)', 'National Grant', 15000000, '2026-09-15', '2026-09-15', 'https://hec.gov.pk/tdf', 'active', NOW(), NOW()),
('International Research Support Program (IRSP)', 'Supports collaborative research projects with accredited international universities and research institutes. Minimum 2-country partnership required.', 'Higher Education Commission (HEC)', 'International Grant', 20000000, '2026-10-01', '2026-10-01', 'https://hec.gov.pk/irsp', 'active', NOW(), NOW()),
('PSF Core Research Grants', 'Pakistan Science Foundation grants for fundamental and applied research in natural sciences, engineering, and technology.', 'Pakistan Science Foundation (PSF)', 'National Grant', 5000000, '2026-07-31', '2026-07-31', 'https://psf.gov.pk/grants', 'active', NOW(), NOW()),
('USDA PEER Program', 'Partnerships for Enhanced Engagement in Research — supports research collaborations between US and Pakistani scientists on food security topics.', 'USDA / USAID', 'International Grant', 50000000, '2026-06-30', '2026-06-30', 'https://www.usaid.gov/peer', 'active', NOW(), NOW()),
('UAF Internal Research Grant 2026', 'University-funded small grants for early-career faculty members to pilot innovative research ideas. Open to all UAF faculty with less than 5 years of experience.', 'University of Agriculture Faisalabad', 'Internal Grant', 500000, '2026-06-15', '2026-06-15', NULL, 'active', NOW(), NOW()),
('Indigenous PhD Fellowship', 'Monthly stipends and research grants for PhD students conducting research in HEC priority areas at Pakistani universities.', 'Higher Education Commission (HEC)', 'Fellowship', NULL, '2026-12-31', '2026-12-31', 'https://hec.gov.pk/phd-fellowship', 'upcoming', NOW(), NOW());

-- News & Announcements
INSERT INTO `news_announcements` (`title`, `type`, `content`, `publish_date`, `status`, `created_at`, `updated_at`) VALUES
('ORIC Achieves Record Number of Patent Filings in 2025', 'Achievement', 'The Office of Research, Innovation & Commercialization at UAF is proud to announce that 2025 marked a record year with 18 patent applications filed — a 200% increase from the previous year. The patents span agricultural engineering, biotechnology, and computer vision. Director ORIC, Dr. Muhammad Arif, attributed this success to the newly established IP Support Desk which provides free consultation services to all faculty members.', '2026-05-10', 'published', NOW(), NOW()),
('Call for Applications: UAF Internal Research Grants 2026', 'Grant Announcement', 'ORIC invites applications for the UAF Internal Research Grant 2026. A total of PKR 15 million is available for distribution among qualified projects. Priority will be given to proposals with industry collaboration components, interdisciplinary teams, and clear commercialization pathways. Application deadline: June 15, 2026. Maximum award per project: PKR 500,000. Interested faculty members should submit an online application through the ORIC portal or contact us at oric@uaf.edu.pk.', '2026-05-05', 'published', NOW(), NOW()),
('Dr. Aslam Khan Receives HEC Outstanding Researcher Award', 'Achievement', 'Congratulations to Prof. Dr. Aslam Khan from the Faculty of Agriculture who has been selected as the recipient of the HEC Outstanding Researcher Award 2025 in the field of Agricultural Sciences. Dr. Khan leads the Climate-Smart Agriculture project and has published 52 peer-reviewed papers with over 2,400 citations. The award will be presented at the HEC Annual Research Excellence Ceremony in Islamabad next month.', '2026-04-28', 'published', NOW(), NOW()),
('ORIC Signs MOU with Punjab Agriculture Research Board', 'Partnership', 'UAF ORIC has signed a Memorandum of Understanding with the Punjab Agriculture Research Board (PARB) to strengthen research collaboration, data sharing, and joint project development. The MOU was signed by UAF Vice Chancellor Prof. Dr. Iqrar Ahmad Khan and PARB Director General Dr. Abid Mahmood in a ceremony attended by senior researchers from both institutions.', '2026-04-15', 'published', NOW(), NOW()),
('International Conference on Agricultural Innovation 2026 — Registration Open', 'Event', 'Registration is now open for the International Conference on Agricultural Innovation 2026, scheduled for September 15-17 at UAF. The conference will feature keynote speakers from 12 countries and over 200 research presentations across 8 thematic tracks. Early-bird registration deadline: July 31, 2026. Abstract submission deadline: June 30, 2026.', '2026-05-01', 'published', NOW(), NOW()),
('Workshop: Research Proposal Writing — Seats Filling Fast', 'Event', 'The upcoming Research Proposal Writing Workshop on June 15, 2026 is filling up quickly with 42 of 60 seats already taken. The workshop covers all aspects of successful grant proposal development including literature review strategies, hypothesis formulation, methodology design, and budget planning. Register early to secure your place. Contact ORIC at oric@uaf.edu.pk or call 041-9200161.', '2026-05-12', 'published', NOW(), NOW());

-- Patents
INSERT INTO `patents` (`title`, `inventors`, `patent_no`, `filing_date`, `patent_status`, `technology`, `country`, `created_at`, `updated_at`) VALUES
('Smart Irrigation Control System with Soil Moisture Feedback', 'Dr. Tariq Mehmood, Dr. Aslam Khan', 'PK-2024-001234', '2024-01-15', 'Granted', 'Agricultural Engineering', 'Pakistan', NOW(), NOW()),
('AI-Based Plant Disease Detection Method Using Convolutional Neural Networks', 'Dr. Nadia Hassan, Dr. Imran Qureshi', 'PK-2023-000857', '2023-08-20', 'Published', 'Computer Vision & AI', 'Pakistan', NOW(), NOW()),
('Novel Biopesticide Formulation BPF-7 from Neem Extracts', 'Dr. Imran Qureshi, Dr. Sarah Ahmad, Dr. Fatima Zahra', 'PK-2023-000512', '2023-05-10', 'Granted', 'Biotechnology', 'Pakistan', NOW(), NOW()),
('Drought-Resistant Wheat Variety UAF-W-2024', 'Dr. Aslam Khan, Dr. Kamran Hussain', 'PK-2024-000398', '2024-03-05', 'Under Examination', 'Plant Breeding', 'Pakistan', NOW(), NOW()),
('Livestock Feed Supplement for Heat Stress Mitigation', 'Dr. Saima Akram, Dr. Rabia Aslam', 'PK-2023-001105', '2023-11-12', 'Granted', 'Animal Nutrition', 'Pakistan', NOW(), NOW()),
('Low-Cost Cold Storage Unit for Post-Harvest Preservation', 'Dr. Kamran Hussain', 'PK-2022-000741', '2022-09-01', 'Published', 'Agri. Engineering', 'Pakistan', NOW(), NOW()),
('CRISPR-Based Method for Fusarium Resistance in Wheat', 'Dr. Fatima Zahra, Dr. Nadia Hassan', 'PK-2024-000589', '2024-06-20', 'Filed', 'Genomics & Biotechnology', 'Pakistan', NOW(), NOW()),
('Solar-Powered Grain Dryer for Small Farms', 'Dr. Tariq Mehmood, Dr. Kamran Hussain', 'PK-2024-000812', '2024-09-10', 'Filed', 'Agricultural Engineering', 'Pakistan', NOW(), NOW());
