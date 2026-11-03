-- ============================================================
-- Database Schema: COVID-19 Information Portal (covid_portal)
-- Course: LP-IV Software Testing and Quality Assurance (STQA)
-- Target Platform: XAMPP (Apache + MySQL / MariaDB)
-- PHP PDO Prepared Statements & BCrypt Password Hashing
-- ============================================================

CREATE DATABASE IF NOT EXISTS `covid_portal`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `covid_portal`;

-- Drop existing tables in reverse foreign-key dependency order
DROP TABLE IF EXISTS `comments`;
DROP TABLE IF EXISTS `registrations`;
DROP TABLE IF EXISTS `contact_messages`;
DROP TABLE IF EXISTS `users`;

-- ------------------------------------------------------------
-- Table 1: users
-- Stores registered citizens, health workers, and administrators.
-- Strictly complies with Section 5 (id, full_name, email, mobile, password, created_at)
-- ------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `mobile` VARCHAR(20) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) NULL,
  `password_hash` VARCHAR(255) NULL,
  `gender` ENUM('male', 'female', 'other', 'prefer_not_to_say') NOT NULL DEFAULT 'prefer_not_to_say',
  `role` ENUM('user', 'admin') NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_users_email` (`email`),
  INDEX `idx_users_mobile` (`mobile`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table 2: comments
-- Stores citizen experience reports, recovery advice, and inquiries.
-- ------------------------------------------------------------
CREATE TABLE `comments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `comment_text` TEXT NOT NULL,
  `status` ENUM('active', 'hidden') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_comments_user` (`user_id`),
  INDEX `idx_comments_created` (`created_at`),
  CONSTRAINT `fk_comments_user`
    FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table 3: contact_messages
-- Stores citizen inquiries submitted via the Contact Us form.
-- ------------------------------------------------------------
CREATE TABLE `contact_messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_contact_email` (`email`),
  INDEX `idx_contact_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table 4: registrations
-- Stores vaccination dose bookings and RT-PCR diagnostic test appointments.
-- ------------------------------------------------------------
CREATE TABLE `registrations` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `registration_type` ENUM('vaccination_dose_1', 'vaccination_dose_2', 'booster_precaution', 'rtpcr_test', 'portal_membership') NOT NULL DEFAULT 'vaccination_dose_1',
  `dose_number` TINYINT NOT NULL DEFAULT 1,
  `preferred_date` DATE NOT NULL,
  `center_name` VARCHAR(150) NOT NULL,
  `id_proof_type` ENUM('aadhaar', 'pan', 'voter_id', 'passport') NOT NULL DEFAULT 'aadhaar',
  `id_proof_number` VARCHAR(50) NOT NULL,
  `status` ENUM('pending', 'confirmed', 'completed', 'cancelled') NOT NULL DEFAULT 'confirmed',
  `remarks` TEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_registrations_user` (`user_id`),
  INDEX `idx_registrations_date` (`preferred_date`),
  CONSTRAINT `fk_registrations_user`
    FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Pre-Seeded Sample Data for Testing & Evaluation
-- ------------------------------------------------------------

-- 1. Pre-seeded Users
-- Passwords:
-- admin@covidportal.gov.in -> Admin@1234
-- rahul.sharma@example.com  -> User@1234
-- priya.patil@example.com   -> Priya@2026
INSERT INTO `users` (`id`, `full_name`, `email`, `mobile`, `password`, `phone`, `password_hash`, `gender`, `role`, `created_at`) VALUES
(1, 'Portal Administrator', 'admin@covidportal.gov.in', '9876543210', '$2y$10$1Wta3578DpRtDFecOZR0mOFORGTUvLvJ9RW/5c/WkYZIrGJHHqanO', '9876543210', '$2y$10$1Wta3578DpRtDFecOZR0mOFORGTUvLvJ9RW/5c/WkYZIrGJHHqanO', 'other', 'admin', '2026-01-15 09:30:00'),
(2, 'Rahul Sharma', 'rahul.sharma@example.com', '9823012345', '$2y$10$LNhetYvjlzcFtFA.EyS/5eAT4nBgrpTuKv6xgHEMdyWVJICMem6EO', '9823012345', '$2y$10$LNhetYvjlzcFtFA.EyS/5eAT4nBgrpTuKv6xgHEMdyWVJICMem6EO', 'male', 'user', '2026-02-10 11:15:00'),
(3, 'Dr. Priya Patil', 'priya.patil@example.com', '9123456780', '$2y$10$ODWS31FTbD5yn0c152d6fOYDtfQMPnDV6513.VSpLcVFcrQImJC1C', '9123456780', '$2y$10$ODWS31FTbD5yn0c152d6fOYDtfQMPnDV6513.VSpLcVFcrQImJC1C', 'female', 'user', '2026-02-14 14:20:00');

-- 2. Pre-seeded Comments
INSERT INTO `comments` (`id`, `user_id`, `comment_text`, `status`, `created_at`) VALUES
(1, 3, 'Remember to monitor your oxygen saturation levels (SpO2) twice daily if feeling feverish. Early detection and hydration make a world of difference.', 'active', '2026-02-15 10:15:20'),
(2, 2, 'The vaccination drive at District Hospital was very smooth! Got my first dose certificate downloaded immediately. Kudos to the healthcare staff.', 'active', '2026-02-16 14:05:45'),
(3, 1, 'Please note: Precautionary doses are open for all citizens above 18 years who completed 6 months since Dose 2. Check the Prevention page for guidelines.', 'active', '2026-02-18 09:00:10');

-- 3. Pre-seeded Contact Inquiries
INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'Anil Verma', 'anil.verma@example.com', 'Vaccination Certificate Correction', 'Need assistance with correcting the spelling of my middle name on the first dose certificate.', '2026-02-20 10:30:00'),
(2, 'Sunita Deshmukh', 'sunita.d@example.com', 'Precautionary Dose Schedule', 'Can senior citizens with diabetes take Covaxin precaution dose without doctor consultation note?', '2026-02-21 15:45:00');

-- 4. Pre-seeded Appointments
INSERT INTO `registrations` (`id`, `user_id`, `registration_type`, `dose_number`, `preferred_date`, `center_name`, `id_proof_type`, `id_proof_number`, `status`, `remarks`, `created_at`) VALUES
(1, 2, 'vaccination_dose_1', 1, '2026-03-01', 'District Civil Hospital, Pune', 'aadhaar', '9876-5432-1098', 'completed', 'First dose administered successfully without adverse effects.', '2026-02-12 10:00:00'),
(2, 2, 'vaccination_dose_2', 2, '2026-04-15', 'Urban Primary Health Centre, Kothrud', 'aadhaar', '9876-5432-1098', 'confirmed', 'Scheduled for morning slot 10:00 AM - 12:00 PM.', '2026-03-10 16:45:00'),
(3, 3, 'booster_precaution', 3, '2026-03-20', 'Sassoon General Hospital, Pune', 'pan', 'ABCDE1234F', 'completed', 'Healthcare worker booster precaution dose.', '2026-03-15 08:30:00');
