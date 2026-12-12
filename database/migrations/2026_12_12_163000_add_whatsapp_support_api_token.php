<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Add WhatsApp Support API token columns on erp_clients + audit log table.
 * Runs on master and vendor DBs (vendor copies are unused for auth; master is source of truth).
 */
class Migration_2026_12_12_163000_add_whatsapp_support_api_token
{
	public $name = '2026_12_12_163000_add_whatsapp_support_api_token';

	/**
	 * @param mysqli $mysqli
	 * @param Schema_migrator $migrator
	 * @return array
	 */
	public function up($mysqli, $migrator)
	{
		$messages = array();

		if ($migrator->table_exists($mysqli, 'erp_clients')) {
			$messages[] = $migrator->add_column_if_missing(
				$mysqli,
				'erp_clients',
				'whatsapp_support_api_token_hash',
				"VARCHAR(64) NULL COMMENT 'SHA-256 of WhatsApp Support API token'"
			);
			$messages[] = $migrator->add_column_if_missing(
				$mysqli,
				'erp_clients',
				'whatsapp_support_api_token_prefix',
				"VARCHAR(16) NULL COMMENT 'Visible token prefix for admin UI'"
			);
			$messages[] = $migrator->add_column_if_missing(
				$mysqli,
				'erp_clients',
				'whatsapp_support_api_token_status',
				"ENUM('active','revoked') NULL DEFAULT NULL COMMENT 'WhatsApp Support API token status'"
			);
			$messages[] = $migrator->add_column_if_missing(
				$mysqli,
				'erp_clients',
				'whatsapp_support_api_token_created_at',
				"DATETIME NULL COMMENT 'When current WhatsApp Support API token was issued'"
			);
			$messages[] = $migrator->add_column_if_missing(
				$mysqli,
				'erp_clients',
				'whatsapp_support_api_token_last_used_at',
				"DATETIME NULL COMMENT 'Last successful authenticated API call'"
			);

			$idx = @$mysqli->query("SHOW INDEX FROM `erp_clients` WHERE Key_name = 'uq_whatsapp_support_api_token_hash'");
			if ($idx && $idx->num_rows === 0) {
				@$mysqli->query("ALTER TABLE `erp_clients` ADD UNIQUE KEY `uq_whatsapp_support_api_token_hash` (`whatsapp_support_api_token_hash`)");
				$messages[] = 'Added unique index uq_whatsapp_support_api_token_hash';
			}
			if ($idx) {
				$idx->free();
			}
		}

		if (!$migrator->table_exists($mysqli, 'whatsapp_support_api_log')) {
			$sql = "CREATE TABLE `whatsapp_support_api_log` (
				`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT(11) UNSIGNED NOT NULL,
				`path` VARCHAR(255) NOT NULL,
				`method` VARCHAR(10) NOT NULL,
				`http_status` SMALLINT NOT NULL DEFAULT 0,
				`error_code` VARCHAR(64) NULL,
				`phone_hash` VARCHAR(64) NULL,
				`ip_address` VARCHAR(45) NULL,
				`latency_ms` INT UNSIGNED NULL,
				`created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_vendor_created` (`vendor_id`, `created_at`),
				KEY `idx_path` (`path`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
			COMMENT='WhatsApp Support API request audit log'";
			if ($mysqli->query($sql)) {
				$messages[] = 'Created whatsapp_support_api_log';
			} else {
				$messages[] = 'Failed creating whatsapp_support_api_log: ' . $mysqli->error;
			}
		}

		return array(
			'status' => 'done',
			'message' => !empty($messages) ? implode('; ', array_filter($messages)) : 'WhatsApp Support API schema already present',
		);
	}
}
