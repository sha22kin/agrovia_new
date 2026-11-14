-- Agroviea: database changes of the representative dashboard (November 2026), for servers where
-- `php artisan migrate` cannot be run. Import ONCE in phpMyAdmin (select the site's database, then Import).
-- It does the same as these migrations:
--   2026_11_14_000001_add_representative_to_users_table
--   2026_11_14_000002_create_farmers_table
--   2026_11_14_000003_create_farmer_submissions_table
--   2026_11_14_000004_add_representative_approved_at_to_users_table
-- If `php artisan migrate` works on the server, use that instead and do not import this file.
-- Importing it a second time fails with "Duplicate column name": the changes are already there.

-- Representative role (the admin ticks it on the user's edit page)
ALTER TABLE `users` ADD `representative` tinyint(1) NOT NULL DEFAULT '0' AFTER `expert`;
-- People who sign up as representatives work only after the admin approves them
ALTER TABLE `users` ADD `representative_approved_at` timestamp NULL AFTER `representative`;

-- Farmers a representative registers
CREATE TABLE `farmers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `representative_id` bigint NOT NULL COMMENT 'the user who registered the farmer',
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `date_of_birth` date NULL,
  `gender` varchar(10) NULL,
  `district_id` bigint NULL COMMENT 'countries, type 3',
  `upazila_id` bigint NULL COMMENT 'countries, type 4',
  `union_name` varchar(100) NULL,
  `village` varchar(100) NULL,
  `land_holding` decimal(10, 2) NULL COMMENT 'in decimal',
  `farming_type` varchar(40) NULL,
  `status` varchar(10) NOT NULL DEFAULT 'pending' COMMENT 'pending, approved, rejected, changes',
  `review_note` text NULL COMMENT 'the admin\'s reason for a rejection or the changes asked for',
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL
) DEFAULT CHARACTER SET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `farmers` ADD INDEX `farmers_representative_id_index`(`representative_id`);
ALTER TABLE `farmers` ADD UNIQUE `farmers_phone_unique`(`phone`);
ALTER TABLE `farmers` ADD INDEX `farmers_status_index`(`status`);

-- Every profile a representative sends for review
CREATE TABLE `farmer_submissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `farmer_id` bigint NOT NULL,
  `representative_id` bigint NOT NULL,
  `type` varchar(10) NOT NULL DEFAULT 'new' COMMENT 'new, update',
  `data` json NULL COMMENT 'the profile as it was sent',
  `status` varchar(10) NOT NULL DEFAULT 'pending' COMMENT 'pending, approved, rejected, changes',
  `review_note` text NULL,
  `reviewed_by` bigint NULL,
  `reviewed_at` timestamp NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL
) DEFAULT CHARACTER SET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `farmer_submissions` ADD INDEX `farmer_submissions_farmer_id_index`(`farmer_id`);
ALTER TABLE `farmer_submissions` ADD INDEX `farmer_submissions_representative_id_index`(`representative_id`);
ALTER TABLE `farmer_submissions` ADD INDEX `farmer_submissions_status_index`(`status`);

-- Record the four migrations as done, so a later `php artisan migrate` skips them
INSERT INTO `migrations` (`migration`, `batch`)
SELECT m.migration, (SELECT COALESCE(MAX(`batch`), 0) + 1 FROM `migrations`)
FROM (
  SELECT '2026_11_14_000001_add_representative_to_users_table' AS migration
  UNION ALL SELECT '2026_11_14_000002_create_farmers_table'
  UNION ALL SELECT '2026_11_14_000003_create_farmer_submissions_table'
  UNION ALL SELECT '2026_11_14_000004_add_representative_approved_at_to_users_table'
) m
WHERE m.migration NOT IN (SELECT `migration` FROM `migrations`);
