<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Year-wise panel split:
 * - vendor_site_settings: invoice_reset_month_locked, accounting_start_period
 * - erp_booksets & erp_uniforms: accounting_period, carried_from_id + index
 * - vendor_year_rollovers table
 * - inventory_stock_movements: idx_item_created index for month-wise stock ledger
 */
class Migration_2026_12_09_133000_add_year_wise_panel_and_rollovers
{
	public $name = '2026_12_09_133000_add_year_wise_panel_and_rollovers';

	/**
	 * Compute current period code for a given reset month (1..12).
	 */
	private function compute_current_period($reset_month)
	{
		$m = (int)$reset_month;
		if ($m < 1 || $m > 12) {
			$m = 4;
		}
		$year = (int)date('Y');
		$month = (int)date('n');
		if ($m === 1) {
			return (string)$year;
		}
		if ($month >= $m) {
			$start = $year % 100;
			$end = ($year + 1) % 100;
		} else {
			$start = ($year - 1) % 100;
			$end = $year % 100;
		}
		return str_pad((string)$start, 2, '0', STR_PAD_LEFT) . '-' . str_pad((string)$end, 2, '0', STR_PAD_LEFT);
	}

	/**
	 * @param mysqli $mysqli
	 * @param Schema_migrator $migrator
	 * @return array
	 */
	public function up($mysqli, $migrator)
	{
		$messages = array();
		$reset_month = 4;

		if ($migrator->table_exists($mysqli, 'vendor_site_settings')) {
			$vss_cols = array(
				'invoice_reset_month' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `invoice_reset_month` TINYINT(2) UNSIGNED NOT NULL DEFAULT 4",
				'invoice_reset_month_locked' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `invoice_reset_month_locked` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0",
				'accounting_start_period' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `accounting_start_period` VARCHAR(16) DEFAULT NULL",
			);
			foreach ($vss_cols as $col => $sql) {
				if (!$migrator->column_exists($mysqli, 'vendor_site_settings', $col)) {
					if (!$mysqli->query($sql)) {
						throw new RuntimeException("ADD vendor_site_settings.{$col} failed: " . $mysqli->error);
					}
					$messages[] = "Added vendor_site_settings.{$col}";
				}
			}

			$res = $mysqli->query("SELECT invoice_reset_month FROM `vendor_site_settings` ORDER BY id ASC LIMIT 1");
			if ($res && ($row = $res->fetch_assoc()) && !empty($row['invoice_reset_month'])) {
				$reset_month = (int)$row['invoice_reset_month'];
			}
			$current_period = $this->compute_current_period($reset_month);
			$esc_period = $mysqli->real_escape_string($current_period);
			$mysqli->query("UPDATE `vendor_site_settings` SET `accounting_start_period` = '{$esc_period}' WHERE `accounting_start_period` IS NULL OR `accounting_start_period` = ''");
		} else {
			$current_period = $this->compute_current_period($reset_month);
			$esc_period = $mysqli->real_escape_string($current_period);
		}

		// Catalog tables: erp_booksets and erp_uniforms (covers uniforms + shoes)
		foreach (array('erp_booksets', 'erp_uniforms') as $tbl) {
			if (!$migrator->table_exists($mysqli, $tbl)) {
				continue;
			}
			if (!$migrator->column_exists($mysqli, $tbl, 'accounting_period')) {
				if (!$mysqli->query("ALTER TABLE `{$tbl}` ADD COLUMN `accounting_period` VARCHAR(16) DEFAULT NULL")) {
					throw new RuntimeException("ADD {$tbl}.accounting_period failed: " . $mysqli->error);
				}
				$messages[] = "Added {$tbl}.accounting_period";
			}
			if (!$migrator->column_exists($mysqli, $tbl, 'carried_from_id')) {
				if (!$mysqli->query("ALTER TABLE `{$tbl}` ADD COLUMN `carried_from_id` INT(11) UNSIGNED DEFAULT NULL")) {
					throw new RuntimeException("ADD {$tbl}.carried_from_id failed: " . $mysqli->error);
				}
				$messages[] = "Added {$tbl}.carried_from_id";
			}
			// Add index if missing
			$idx_res = $mysqli->query("SHOW INDEX FROM `{$tbl}` WHERE Key_name = 'idx_accounting_period'");
			if ($idx_res && $idx_res->num_rows === 0) {
				$mysqli->query("ALTER TABLE `{$tbl}` ADD INDEX `idx_accounting_period` (`accounting_period`)");
			}
			// Dynamic backfill for existing NULL rows (no hardcoded year)
			$mysqli->query("UPDATE `{$tbl}` SET `accounting_period` = '{$esc_period}' WHERE `accounting_period` IS NULL OR `accounting_period` = ''");
		}

		// Carry-forward state table
		if (!$migrator->table_exists($mysqli, 'vendor_year_rollovers')) {
			$sql = "CREATE TABLE `vendor_year_rollovers` (
				`period_key` varchar(16) NOT NULL,
				`source_period_key` varchar(16) DEFAULT NULL,
				`status` enum('pending','completed','skipped') NOT NULL DEFAULT 'pending',
				`summary_json` text DEFAULT NULL,
				`completed_by` int(10) unsigned DEFAULT NULL,
				`completed_at` datetime DEFAULT NULL,
				PRIMARY KEY (`period_key`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
			if (!$mysqli->query($sql)) {
				throw new RuntimeException('CREATE vendor_year_rollovers failed: ' . $mysqli->error);
			}
			$messages[] = 'Created vendor_year_rollovers';
		}

		// Stock movement index for fast month-wise opening/closing ledger
		if ($migrator->table_exists($mysqli, 'inventory_stock_movements')) {
			$idx_res = $mysqli->query("SHOW INDEX FROM `inventory_stock_movements` WHERE Key_name = 'idx_item_created'");
			if ($idx_res && $idx_res->num_rows === 0) {
				$mysqli->query("ALTER TABLE `inventory_stock_movements` ADD INDEX `idx_item_created` (`item_type`, `item_ref_id`, `created_at`)");
				$messages[] = 'Added idx_item_created on inventory_stock_movements';
			}
		}

		return array(
			'status' => 'done',
			'message' => !empty($messages) ? implode('; ', $messages) : 'Year-wise schema already up to date',
		);
	}
}
