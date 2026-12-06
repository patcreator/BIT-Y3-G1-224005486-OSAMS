-- ============================================================================
-- ONLINE SCHOOL ALUMNI MANAGEMENT SYSTEM
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `online_school_alumni`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `online_school_alumni`;

-- Drop tables in dependency order if re-importing
DROP TABLE IF EXISTS `password_resets`;
DROP TABLE IF EXISTS `user_permissions`;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `login_history`;
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `donations`;
DROP TABLE IF EXISTS `events`;
DROP TABLE IF EXISTS `staff`;
DROP TABLE IF EXISTS `alumni`;
DROP TABLE IF EXISTS `system_settings`;
DROP TABLE IF EXISTS `users`;

-- ----------------------------------------------------------------------------
-- 1. PRINCIPAL ENTITY: users
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(150) NOT NULL,
  `username` VARCHAR(60) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'staff', 'alumni') NOT NULL DEFAULT 'alumni',
  `status` ENUM('active', 'pending', 'suspended', 'rejected') NOT NULL DEFAULT 'active',
  `last_login_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role` (`role`),
  KEY `idx_users_status` (`status`),
  KEY `idx_users_full_name` (`full_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. PRINCIPAL ENTITY: alumni
-- Optional 1-to-1 with users (`user_id` nullable UNIQUE FK).
-- ON DELETE SET NULL on user_id preserves alumni record & donation history.
-- ----------------------------------------------------------------------------
CREATE TABLE `alumni` (
  `alumni_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `full_name` VARCHAR(150) NOT NULL,
  `graduation_year` SMALLINT UNSIGNED NOT NULL,
  `course` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `email` VARCHAR(150) NOT NULL,
  `bio` TEXT DEFAULT NULL,
  `current_organization` VARCHAR(150) DEFAULT NULL,
  `job_title` VARCHAR(120) DEFAULT NULL,
  `is_public` TINYINT(1) NOT NULL DEFAULT 1,
  `record_status` ENUM('active', 'suspended') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`alumni_id`),
  UNIQUE KEY `uq_alumni_user_id` (`user_id`),
  UNIQUE KEY `uq_alumni_email` (`email`),
  KEY `idx_alumni_graduation_year` (`graduation_year`),
  KEY `idx_alumni_course` (`course`),
  KEY `idx_alumni_full_name` (`full_name`),
  KEY `idx_alumni_public_status` (`is_public`, `record_status`),
  CONSTRAINT `fk_alumni_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`user_id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. SUPPORTING ENTITY: staff
-- Optional 1-to-1 with users (`user_id` nullable UNIQUE FK).
-- ----------------------------------------------------------------------------
CREATE TABLE `staff` (
  `staff_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `full_name` VARCHAR(150) NOT NULL,
  `department` VARCHAR(120) NOT NULL,
  `position` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `email` VARCHAR(150) NOT NULL,
  `status` ENUM('pending', 'active', 'suspended', 'rejected') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`staff_id`),
  UNIQUE KEY `uq_staff_user_id` (`user_id`),
  UNIQUE KEY `uq_staff_email` (`email`),
  KEY `idx_staff_department` (`department`),
  KEY `idx_staff_status` (`status`),
  KEY `idx_staff_full_name` (`full_name`),
  CONSTRAINT `fk_staff_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`user_id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. PRINCIPAL ENTITY: events
-- ----------------------------------------------------------------------------
CREATE TABLE `events` (
  `event_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `event_date` DATETIME NOT NULL,
  `venue` VARCHAR(200) NOT NULL,
  `description` TEXT NOT NULL,
  `status` ENUM('draft', 'published', 'completed', 'cancelled') NOT NULL DEFAULT 'published',
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`event_id`),
  KEY `idx_events_date` (`event_date`),
  KEY `idx_events_status` (`status`),
  KEY `idx_events_title` (`title`),
  KEY `fk_events_created_by` (`created_by`),
  CONSTRAINT `fk_events_created_by` FOREIGN KEY (`created_by`)
    REFERENCES `users` (`user_id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. PRINCIPAL ENTITY: donations
-- Financial records: ON DELETE RESTRICT for alumni_id and event_id so
-- historical financial records are never silently cascaded/destroyed.
-- ----------------------------------------------------------------------------
CREATE TABLE `donations` (
  `donation_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `alumni_id` INT UNSIGNED NOT NULL,
  `event_id` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `donated_at` DATE NOT NULL,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `reference_code` VARCHAR(60) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`donation_id`),
  KEY `idx_donations_alumni` (`alumni_id`),
  KEY `idx_donations_event` (`event_id`),
  KEY `idx_donations_date` (`donated_at`),
  KEY `idx_donations_created_by` (`created_by`),
  CONSTRAINT `chk_donations_amount_positive` CHECK (`amount` > 0),
  CONSTRAINT `fk_donations_alumni` FOREIGN KEY (`alumni_id`)
    REFERENCES `alumni` (`alumni_id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  CONSTRAINT `fk_donations_event` FOREIGN KEY (`event_id`)
    REFERENCES `events` (`event_id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  CONSTRAINT `fk_donations_created_by` FOREIGN KEY (`created_by`)
    REFERENCES `users` (`user_id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. SUPPORTING ENTITY: activity_logs (Append-only Audit Log)
-- Never cascade delete audit logs: ON DELETE SET NULL on user_id.
-- ----------------------------------------------------------------------------
CREATE TABLE `activity_logs` (
  `log_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `action` VARCHAR(80) NOT NULL,
  `module` VARCHAR(80) NOT NULL,
  `description` TEXT NOT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`log_id`),
  KEY `idx_logs_user` (`user_id`),
  KEY `idx_logs_module` (`module`),
  KEY `idx_logs_action` (`action`),
  KEY `idx_logs_created_at` (`created_at`),
  CONSTRAINT `fk_activity_logs_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`user_id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. SUPPORTING ENTITY: login_history
-- Preserves login security records even if user account is deleted.
-- ----------------------------------------------------------------------------
CREATE TABLE `login_history` (
  `history_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `identifier_attempted` VARCHAR(150) NOT NULL,
  `status` ENUM('success', 'failed') NOT NULL,
  `failure_reason` VARCHAR(150) DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`history_id`),
  KEY `idx_login_user` (`user_id`),
  KEY `idx_login_status` (`status`),
  KEY `idx_login_ip_time` (`ip_address`, `created_at`),
  KEY `idx_login_created_at` (`created_at`),
  CONSTRAINT `fk_login_history_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`user_id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. SUPPORTING ENTITY: notifications
-- ----------------------------------------------------------------------------
CREATE TABLE `notifications` (
  `notification_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `target_role` ENUM('all', 'alumni', 'staff', 'admin', 'user') NOT NULL DEFAULT 'user',
  `title` VARCHAR(180) NOT NULL,
  `message` TEXT NOT NULL,
  `type` ENUM('info', 'success', 'warning', 'danger', 'announcement') NOT NULL DEFAULT 'info',
  `link` VARCHAR(255) DEFAULT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`),
  KEY `idx_notifications_user_read` (`user_id`, `is_read`),
  KEY `idx_notifications_target_role` (`target_role`),
  KEY `idx_notifications_created_at` (`created_at`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`user_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_notifications_created_by` FOREIGN KEY (`created_by`)
    REFERENCES `users` (`user_id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 9. SUPPORTING ENTITY: user_permissions (Configurable Staff Permissions)
-- Permission keys:
--   manage_alumni, manage_events, manage_donations, view_reports, view_activity_logs
-- ----------------------------------------------------------------------------
CREATE TABLE `user_permissions` (
  `permission_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `permission_key` VARCHAR(80) NOT NULL,
  `granted_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`permission_id`),
  UNIQUE KEY `uq_user_permission` (`user_id`, `permission_key`),
  KEY `idx_permission_key` (`permission_key`),
  CONSTRAINT `fk_user_permissions_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`user_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_user_permissions_granted_by` FOREIGN KEY (`granted_by`)
    REFERENCES `users` (`user_id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 10. SUPPORTING ENTITY: password_resets
-- Stores SHA-256 hash of single-use, time-limited reset tokens.
-- ----------------------------------------------------------------------------
CREATE TABLE `password_resets` (
  `reset_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `token_hash` CHAR(64) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `used_at` DATETIME DEFAULT NULL,
  `initiated_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`reset_id`),
  UNIQUE KEY `uq_password_resets_token` (`token_hash`),
  KEY `idx_password_resets_user` (`user_id`),
  KEY `idx_password_resets_expires` (`expires_at`),
  CONSTRAINT `fk_password_resets_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`user_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_password_resets_initiated_by` FOREIGN KEY (`initiated_by`)
    REFERENCES `users` (`user_id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 11. SUPPORTING ENTITY: system_settings
-- ----------------------------------------------------------------------------
CREATE TABLE `system_settings` (
  `setting_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT DEFAULT NULL,
  `setting_group` VARCHAR(60) NOT NULL DEFAULT 'general',
  `updated_by` INT UNSIGNED DEFAULT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_id`),
  UNIQUE KEY `uq_system_settings_key` (`setting_key`),
  CONSTRAINT `fk_system_settings_updated_by` FOREIGN KEY (`updated_by`)
    REFERENCES `users` (`user_id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
