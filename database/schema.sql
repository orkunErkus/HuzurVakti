-- ============================================
-- HUZUR VAKTİ v1.0 Veritabanı Şeması
-- MySQL 8+ | UTF8MB4 | InnoDB
-- ============================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- -------------------------------------------
-- USERS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` VARCHAR(36) NOT NULL,
    `full_name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `avatar` VARCHAR(500) DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('user','admin','super_admin') NOT NULL DEFAULT 'user',
    `status` ENUM('active','inactive','banned') NOT NULL DEFAULT 'active',
    `language` VARCHAR(10) NOT NULL DEFAULT 'tr',
    `theme` VARCHAR(20) NOT NULL DEFAULT 'system',
    `notification_enabled` TINYINT(1) NOT NULL DEFAULT 1,
    `email_verified_at` DATETIME DEFAULT NULL,
    `last_login` DATETIME DEFAULT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_users_uuid` (`uuid`),
    UNIQUE KEY `uk_users_email` (`email`),
    INDEX `idx_users_role` (`role`),
    INDEX `idx_users_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- USER_SETTINGS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `user_settings` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `font_size` TINYINT UNSIGNED NOT NULL DEFAULT 16,
    `notification_fajr` TINYINT(1) NOT NULL DEFAULT 1,
    `notification_dhuhr` TINYINT(1) NOT NULL DEFAULT 1,
    `notification_asr` TINYINT(1) NOT NULL DEFAULT 1,
    `notification_maghrib` TINYINT(1) NOT NULL DEFAULT 1,
    `notification_isha` TINYINT(1) NOT NULL DEFAULT 1,
    `notification_friday` TINYINT(1) NOT NULL DEFAULT 1,
    `notification_kandil` TINYINT(1) NOT NULL DEFAULT 1,
    `notification_ramadan` TINYINT(1) NOT NULL DEFAULT 1,
    `notification_daily_verse` TINYINT(1) NOT NULL DEFAULT 1,
    `notification_daily_hadith` TINYINT(1) NOT NULL DEFAULT 1,
    `notification_khatim` TINYINT(1) NOT NULL DEFAULT 1,
    `reminder_minutes` TINYINT UNSIGNED NOT NULL DEFAULT 10,
    `adhan_sound` VARCHAR(50) NOT NULL DEFAULT 'classic',
    `adhan_volume` TINYINT UNSIGNED NOT NULL DEFAULT 80,
    `vibration` TINYINT(1) NOT NULL DEFAULT 1,
    `friday_mute_enabled` TINYINT(1) NOT NULL DEFAULT 0,
    `auto_location` TINYINT(1) NOT NULL DEFAULT 1,
    `calculation_method` VARCHAR(30) NOT NULL DEFAULT 'diyanet',
    `city` VARCHAR(100) DEFAULT NULL,
    `district` VARCHAR(100) DEFAULT NULL,
    `latitude` DECIMAL(10,7) DEFAULT NULL,
    `longitude` DECIMAL(10,7) DEFAULT NULL,
    `dark_mode` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_user_settings_user` (`user_id`),
    CONSTRAINT `fk_user_settings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- LOCATIONS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `locations` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `country` VARCHAR(100) NOT NULL DEFAULT 'Türkiye',
    `city` VARCHAR(100) NOT NULL,
    `district` VARCHAR(100) DEFAULT NULL,
    `latitude` DECIMAL(10,7) NOT NULL,
    `longitude` DECIMAL(10,7) NOT NULL,
    `timezone` VARCHAR(50) NOT NULL DEFAULT 'Europe/Istanbul',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_locations_city` (`city`),
    INDEX `idx_locations_country` (`country`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- PRAYER_TIMES
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `prayer_times` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `location_id` BIGINT UNSIGNED NOT NULL,
    `date` DATE NOT NULL,
    `fajr` TIME NOT NULL,
    `sunrise` TIME NOT NULL,
    `dhuhr` TIME NOT NULL,
    `asr` TIME NOT NULL,
    `maghrib` TIME NOT NULL,
    `isha` TIME NOT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_prayer_times_loc_date` (`location_id`, `date`),
    INDEX `idx_prayer_times_date` (`date`),
    CONSTRAINT `fk_prayer_times_location` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- QURAN_SURAHS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `quran_surahs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `number` SMALLINT UNSIGNED NOT NULL,
    `arabic_name` VARCHAR(50) NOT NULL,
    `latin_name` VARCHAR(100) NOT NULL,
    `turkish_name` VARCHAR(100) NOT NULL,
    `verse_count` SMALLINT UNSIGNED NOT NULL,
    `revelation_type` ENUM('mekki','medeni') NOT NULL DEFAULT 'mekki',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_surah_number` (`number`),
    INDEX `idx_surah_latin` (`latin_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- QURAN_VERSES
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `quran_verses` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `surah_id` BIGINT UNSIGNED NOT NULL,
    `verse_number` SMALLINT UNSIGNED NOT NULL,
    `juz` TINYINT UNSIGNED NOT NULL,
    `page` SMALLINT UNSIGNED NOT NULL,
    `arabic` TEXT NOT NULL,
    `translation` TEXT NOT NULL,
    `tafsir` TEXT DEFAULT NULL,
    `audio_url` VARCHAR(500) DEFAULT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_verse_surah_verse` (`surah_id`, `verse_number`),
    INDEX `idx_verse_juz` (`juz`),
    INDEX `idx_verse_page` (`page`),
    FULLTEXT KEY `ft_verse_translation` (`translation`),
    CONSTRAINT `fk_verse_surah` FOREIGN KEY (`surah_id`) REFERENCES `quran_surahs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- HADITHS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `hadiths` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category` VARCHAR(100) NOT NULL,
    `source` VARCHAR(200) NOT NULL,
    `book` VARCHAR(200) DEFAULT NULL,
    `chapter` VARCHAR(200) DEFAULT NULL,
    `hadith_number` VARCHAR(50) DEFAULT NULL,
    `title` VARCHAR(300) DEFAULT NULL,
    `content_arabic` TEXT DEFAULT NULL,
    `content` TEXT NOT NULL,
    `narrator` VARCHAR(200) DEFAULT NULL,
    `reliability_note` VARCHAR(300) DEFAULT NULL,
    `is_daily` TINYINT(1) NOT NULL DEFAULT 0,
    `status` ENUM('active','passive') NOT NULL DEFAULT 'active',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_hadith_category` (`category`),
    INDEX `idx_hadith_source` (`source`),
    INDEX `idx_hadith_status` (`status`),
    FULLTEXT KEY `ft_hadith_content` (`content`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- DUAS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `duas` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category` VARCHAR(100) NOT NULL,
    `title` VARCHAR(300) NOT NULL,
    `arabic` TEXT NOT NULL,
    `pronunciation` TEXT DEFAULT NULL,
    `translation` TEXT NOT NULL,
    `source` VARCHAR(300) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `audio_url` VARCHAR(500) DEFAULT NULL,
    `is_daily` TINYINT(1) NOT NULL DEFAULT 0,
    `status` ENUM('active','passive') NOT NULL DEFAULT 'active',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_dua_category` (`category`),
    INDEX `idx_dua_status` (`status`),
    FULLTEXT KEY `ft_dua_translation` (`translation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- ESMAUL_HUSNA
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `esmaul_husna` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `number` TINYINT UNSIGNED NOT NULL,
    `arabic` VARCHAR(50) NOT NULL,
    `pronunciation` VARCHAR(100) NOT NULL,
    `turkish_meaning` VARCHAR(200) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `quran_reference` VARCHAR(200) DEFAULT NULL,
    `virtue` TEXT DEFAULT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `esma_number` (`number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TASBIH_SESSIONS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `tasbih_sessions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `dhikr_name` VARCHAR(100) NOT NULL,
    `target_count` INT UNSIGNED NOT NULL DEFAULT 33,
    `current_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `completed` TINYINT(1) NOT NULL DEFAULT 0,
    `date` DATE NOT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_tasbih_user` (`user_id`),
    INDEX `idx_tasbih_date` (`date`),
    CONSTRAINT `fk_tasbih_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- KHATIMS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `khatims` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `title` VARCHAR(200) NOT NULL DEFAULT 'Hatim',
    `start_date` DATE NOT NULL,
    `end_date` DATE DEFAULT NULL,
    `target_juz` TINYINT UNSIGNED NOT NULL DEFAULT 30,
    `completed_juz` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `status` ENUM('active','completed','paused') NOT NULL DEFAULT 'active',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_khatim_user` (`user_id`),
    INDEX `idx_khatim_status` (`status`),
    CONSTRAINT `fk_khatim_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- KHATIM_PROGRESS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `khatim_progress` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `khatim_id` BIGINT UNSIGNED NOT NULL,
    `juz_number` TINYINT UNSIGNED NOT NULL,
    `completed_at` DATETIME NOT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_khatim_juz` (`khatim_id`, `juz_number`),
    CONSTRAINT `fk_khatim_progress_khatim` FOREIGN KEY (`khatim_id`) REFERENCES `khatims` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- QURAN_BOOKMARKS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `quran_bookmarks` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `surah_id` BIGINT UNSIGNED NOT NULL,
    `verse_number` SMALLINT UNSIGNED DEFAULT NULL,
    `page` SMALLINT UNSIGNED DEFAULT NULL,
    `note` VARCHAR(500) DEFAULT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_bookmark_user` (`user_id`),
    CONSTRAINT `fk_bookmark_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bookmark_surah` FOREIGN KEY (`surah_id`) REFERENCES `quran_surahs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- QURAN_READING_HISTORY
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `quran_reading_history` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `surah_id` BIGINT UNSIGNED NOT NULL,
    `verse_number` SMALLINT UNSIGNED NOT NULL,
    `page` SMALLINT UNSIGNED DEFAULT NULL,
    `read_at` DATETIME NOT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_readhist_user` (`user_id`),
    INDEX `idx_readhist_date` (`read_at`),
    CONSTRAINT `fk_readhist_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_readhist_surah` FOREIGN KEY (`surah_id`) REFERENCES `quran_surahs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- FAVORITES
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `favorites` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `item_type` ENUM('verse','dua','hadith','esma') NOT NULL,
    `item_id` BIGINT UNSIGNED NOT NULL,
    `note` VARCHAR(500) DEFAULT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_favorite_user_item` (`user_id`, `item_type`, `item_id`),
    INDEX `idx_favorite_user` (`user_id`),
    INDEX `idx_favorite_type` (`item_type`),
    CONSTRAINT `fk_favorite_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- NOTIFICATIONS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `notifications` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED DEFAULT NULL,
    `type` VARCHAR(50) NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `body` TEXT NOT NULL,
    `data` JSON DEFAULT NULL,
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `sent_at` DATETIME DEFAULT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_notif_user` (`user_id`),
    INDEX `idx_notif_read` (`is_read`),
    INDEX `idx_notif_type` (`type`),
    CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- USER_DEVICES
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `user_devices` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `device_id` VARCHAR(500) NOT NULL,
    `platform` VARCHAR(50) NOT NULL,
    `browser` VARCHAR(100) DEFAULT NULL,
    `fcm_token` VARCHAR(500) DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `last_seen` DATETIME DEFAULT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_device_user` (`user_id`),
    INDEX `idx_device_fcm` (`fcm_token`(100)),
    CONSTRAINT `fk_device_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- ISLAMIC_EVENTS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `islamic_events` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(200) NOT NULL,
    `type` ENUM('kandil','bayram','ramadan','arefe','other') NOT NULL,
    `hijri_date` VARCHAR(50) NOT NULL,
    `miladi_date` DATE NOT NULL,
    `description` TEXT DEFAULT NULL,
    `notification_enabled` TINYINT(1) NOT NULL DEFAULT 1,
    `status` ENUM('active','passive') NOT NULL DEFAULT 'active',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_event_date` (`miladi_date`),
    INDEX `idx_event_type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- DAILY_CONTENT
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `daily_content` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `date` DATE NOT NULL,
    `type` ENUM('verse','hadith','dua') NOT NULL,
    `content_id` BIGINT UNSIGNED NOT NULL,
    `is_auto` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_daily_content_date_type` (`date`, `type`),
    INDEX `idx_daily_date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- AUDIT_LOGS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED DEFAULT NULL,
    `action` VARCHAR(100) NOT NULL,
    `entity_type` VARCHAR(50) DEFAULT NULL,
    `entity_id` BIGINT UNSIGNED DEFAULT NULL,
    `old_values` JSON DEFAULT NULL,
    `new_values` JSON DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `user_agent` VARCHAR(500) DEFAULT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_audit_user` (`user_id`),
    INDEX `idx_audit_action` (`action`),
    INDEX `idx_audit_date` (`created_at`),
    CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- API_TOKENS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `api_tokens` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `token` VARCHAR(500) NOT NULL,
    `refresh_token` VARCHAR(500) NOT NULL,
    `expires_at` DATETIME NOT NULL,
    `refresh_expires_at` DATETIME NOT NULL,
    `is_revoked` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_token_user` (`user_id`),
    INDEX `idx_token_hash` (`token`(100)),
    CONSTRAINT `fk_token_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- RATE_LIMITS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `rate_limits` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `ip_address` VARCHAR(45) NOT NULL,
    `endpoint` VARCHAR(200) NOT NULL,
    `attempts` INT UNSIGNED NOT NULL DEFAULT 1,
    `window_start` DATETIME NOT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_rate_ip` (`ip_address`),
    INDEX `idx_rate_endpoint` (`endpoint`),
    INDEX `idx_rate_window` (`window_start`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- FEEDBACK
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `feedback` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED DEFAULT NULL,
    `category` ENUM('yapi_kur','istek','oneri','sikayet') NOT NULL DEFAULT 'oneri',
    `subject` VARCHAR(200) NOT NULL,
    `description` TEXT NOT NULL,
    `screenshot_url` VARCHAR(500) DEFAULT NULL,
    `device_info` VARCHAR(300) DEFAULT NULL,
    `status` ENUM('new','reviewing','resolved','closed') NOT NULL DEFAULT 'new',
    `admin_note` TEXT DEFAULT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_feedback_user` (`user_id`),
    INDEX `idx_feedback_status` (`status`),
    INDEX `idx_feedback_category` (`category`),
    CONSTRAINT `fk_feedback_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- SYSTEM_SETTINGS
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS `system_settings` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` TEXT DEFAULT NULL,
    `setting_type` VARCHAR(20) NOT NULL DEFAULT 'string',
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- VARSAYILAN VERİLER
-- -------------------------------------------

-- Super Admin kullanıcısı (şifre: Admin@123)
INSERT INTO `users` (`uuid`, `full_name`, `email`, `password`, `role`, `status`, `language`, `theme`, `notification_enabled`, `email_verified_at`, `created_at`, `updated_at`)
VALUES
('a0eebc99-9c0b-4ef8-bb6d-6bb9bd380a11', 'Süper Admin', 'admin@huzurvakti.com', '$argon2id$v=19$m=65536,t=4,p=1$dGVzdHNhbHRoZXNoYXNo$fLz3sJfMMLiPcEjqfGz5N3m1e5g0v8k2Lj4Yb6RtYuI', 'super_admin', 'active', 'tr', 'light', 1, NOW(), NOW(), NOW());

-- Varsayılan sistem ayarları
INSERT INTO `system_settings` (`setting_key`, `setting_value`, `setting_type`, `created_at`, `updated_at`) VALUES
('app_name', 'Huzur Vakti', 'string', NOW(), NOW()),
('app_version', '1.0.0', 'string', NOW(), NOW()),
('maintenance_mode', '0', 'boolean', NOW(), NOW()),
('default_theme', 'light', 'string', NOW(), NOW()),
('default_language', 'tr', 'string', NOW(), NOW()),
('default_calculation_method', 'diyanet', 'string', NOW(), NOW()),
('mail_host', 'smtp.gmail.com', 'string', NOW(), NOW()),
('mail_port', '587', 'string', NOW(), NOW()),
('push_enabled', '1', 'boolean', NOW(), NOW());

SET FOREIGN_KEY_CHECKS = 1;
