-- Enable Purchase In feature for Kirti Book (kirtibook)
-- Client: id=43, DB=erp_client_kirtibookin
--
-- 1) Ensures feature exists in erp_master.erp_features
-- 2) Assigns feature to Kirti in erp_master.erp_client_features
-- 3) Enables feature in erp_client_kirtibookin.vendor_features
--
-- After running, also run database/purchase_in_tables.sql on erp_client_kirtibookin
-- (or open any Purchase In page / sync features so ensureTables() creates them).

-- ---------------------------------------------------------------------------
-- MASTER: ensure Purchase In feature
-- ---------------------------------------------------------------------------
USE `erp_master`;

INSERT INTO `erp_features`
  (`parent_id`, `name`, `slug`, `description`, `is_school`, `is_active`, `has_variations`, `has_size`, `has_colour`)
SELECT
  NULL,
  'Purchase In',
  'purchase-in',
  'Purchase vendors, companies, warehouses, POs and receipts',
  0,
  1,
  0,
  0,
  0
WHERE NOT EXISTS (
  SELECT 1 FROM `erp_features`
  WHERE `slug` IN ('purchase-in', 'purchase_in', 'purchase-in-category')
);

-- Prefer canonical slug purchase-in if an older alias exists without renaming
UPDATE `erp_features`
SET `is_active` = 1,
    `name` = IF(`name` IS NULL OR `name` = '', 'Purchase In', `name`),
    `updated_at` = CURRENT_TIMESTAMP
WHERE `slug` IN ('purchase-in', 'purchase_in', 'purchase-in-category');

-- Assign to Kirti Book (client_id = 43)
INSERT INTO `erp_client_features` (`client_id`, `feature_id`, `is_enabled`)
SELECT 43, f.`id`, 1
FROM `erp_features` f
WHERE f.`slug` IN ('purchase-in', 'purchase_in', 'purchase-in-category')
ON DUPLICATE KEY UPDATE
  `is_enabled` = 1,
  `updated_at` = CURRENT_TIMESTAMP;

-- ---------------------------------------------------------------------------
-- VENDOR DB: enable in vendor_features (what the app checks at runtime)
-- ---------------------------------------------------------------------------
USE `erp_client_kirtibookin`;

-- Ensure vendor_features table exists (minimal shape used by sync)
CREATE TABLE IF NOT EXISTS `vendor_features` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `feature_id` INT(11) UNSIGNED NOT NULL COMMENT 'Reference to erp_features.id in master',
  `feature_slug` VARCHAR(255) NOT NULL COMMENT 'Feature identifier for quick lookup',
  `feature_name` VARCHAR(255) NOT NULL,
  `image` VARCHAR(255) NULL DEFAULT NULL,
  `is_enabled` TINYINT(1) NOT NULL DEFAULT 0,
  `has_variations` TINYINT(1) NOT NULL DEFAULT 0,
  `has_size` TINYINT(1) NOT NULL DEFAULT 0,
  `has_colour` TINYINT(1) NOT NULL DEFAULT 0,
  `synced_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_feature_slug` (`feature_slug`),
  KEY `idx_feature_id` (`feature_id`),
  KEY `idx_is_enabled` (`is_enabled`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Add option columns if an older vendor_features table is missing them
SET @sql := IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = 'erp_client_kirtibookin' AND TABLE_NAME = 'vendor_features' AND COLUMN_NAME = 'has_variations') = 0,
  'ALTER TABLE `vendor_features` ADD COLUMN `has_variations` TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_enabled`',
  'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = 'erp_client_kirtibookin' AND TABLE_NAME = 'vendor_features' AND COLUMN_NAME = 'has_size') = 0,
  'ALTER TABLE `vendor_features` ADD COLUMN `has_size` TINYINT(1) NOT NULL DEFAULT 0 AFTER `has_variations`',
  'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = 'erp_client_kirtibookin' AND TABLE_NAME = 'vendor_features' AND COLUMN_NAME = 'has_colour') = 0,
  'ALTER TABLE `vendor_features` ADD COLUMN `has_colour` TINYINT(1) NOT NULL DEFAULT 0 AFTER `has_size`',
  'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Insert / enable Purchase In for Kirti vendor DB
INSERT INTO `vendor_features`
  (`feature_id`, `feature_slug`, `feature_name`, `is_enabled`, `has_variations`, `has_size`, `has_colour`, `synced_at`)
SELECT
  f.`id`,
  f.`slug`,
  f.`name`,
  1,
  0,
  0,
  0,
  NOW()
FROM `erp_master`.`erp_features` f
WHERE f.`slug` IN ('purchase-in', 'purchase_in', 'purchase-in-category')
ON DUPLICATE KEY UPDATE
  `feature_id` = VALUES(`feature_id`),
  `feature_name` = VALUES(`feature_name`),
  `is_enabled` = 1,
  `synced_at` = NOW();

-- Quick verify
SELECT 'master_feature' AS src, id, slug, name, is_active
FROM `erp_master`.`erp_features`
WHERE slug IN ('purchase-in', 'purchase_in', 'purchase-in-category');

SELECT 'client_feature' AS src, cf.*
FROM `erp_master`.`erp_client_features` cf
JOIN `erp_master`.`erp_features` f ON f.id = cf.feature_id
WHERE cf.client_id = 43
  AND f.slug IN ('purchase-in', 'purchase_in', 'purchase-in-category');

SELECT 'vendor_feature' AS src, id, feature_id, feature_slug, feature_name, is_enabled
FROM `erp_client_kirtibookin`.`vendor_features`
WHERE feature_slug IN ('purchase-in', 'purchase_in', 'purchase-in-category');
