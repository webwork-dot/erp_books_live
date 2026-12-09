<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Add configurable invoice series reset month to vendor_site_settings.
 * 4 = Financial Year (April - March, default), 1 = January, ..., 12 = December.
 */
class Migration_2026_12_09_124500_add_invoice_reset_month_to_site_settings
{
	public $name = '2026_12_09_124500_add_invoice_reset_month_to_site_settings';

	/**
	 * @param mysqli $mysqli
	 * @param Schema_migrator $migrator
	 * @return array
	 */
	public function up($mysqli, $migrator)
	{
		if (!$migrator->table_exists($mysqli, 'vendor_site_settings')) {
			return array(
				'status' => 'done',
				'message' => 'Table vendor_site_settings not present',
			);
		}

		if ($migrator->column_exists($mysqli, 'vendor_site_settings', 'invoice_reset_month')) {
			return array(
				'status' => 'done',
				'message' => 'Column invoice_reset_month already exists',
			);
		}

		$after = $migrator->column_exists($mysqli, 'vendor_site_settings', 'invoice_prefix')
			? ' AFTER `invoice_prefix`'
			: '';
		$sql = "ALTER TABLE `vendor_site_settings` ADD COLUMN `invoice_reset_month` TINYINT(2) UNSIGNED NOT NULL DEFAULT 4" . $after;
		if (!$mysqli->query($sql)) {
			throw new RuntimeException('ADD invoice_reset_month failed: ' . $mysqli->error);
		}

		return array(
			'status' => 'done',
			'message' => 'Added column invoice_reset_month to vendor_site_settings',
		);
	}
}
