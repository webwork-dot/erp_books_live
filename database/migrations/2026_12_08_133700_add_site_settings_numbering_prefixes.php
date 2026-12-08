<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Site settings numbering prefixes + locked series counters.
 */
class Migration_2026_12_08_133700_add_site_settings_numbering_prefixes
{
	public $name = '2026_12_08_133700_add_site_settings_numbering_prefixes';

	/**
	 * @param mysqli $mysqli
	 * @param Schema_migrator $migrator
	 * @return array
	 */
	public function up($mysqli, $migrator)
	{
		$messages = array();

		if ($migrator->table_exists($mysqli, 'vendor_site_settings')) {
			$cols = array(
				'invoice_prefix' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `invoice_prefix` VARCHAR(20) DEFAULT 'INV' AFTER `order_prefix`",
				'pos_order_prefix' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `pos_order_prefix` VARCHAR(20) DEFAULT NULL AFTER `invoice_prefix`",
				'pos_invoice_prefix' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `pos_invoice_prefix` VARCHAR(20) DEFAULT NULL AFTER `pos_order_prefix`",
				'receipt_print_json' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `receipt_print_json` TEXT DEFAULT NULL",
			);
			foreach ($cols as $col => $sql) {
				if ($migrator->column_exists($mysqli, 'vendor_site_settings', $col)) {
					$messages[] = "Column {$col} already exists";
					continue;
				}
				if (!$mysqli->query($sql)) {
					throw new RuntimeException("ADD {$col} failed: " . $mysqli->error);
				}
				$messages[] = "Added column {$col}";
			}
		} else {
			$messages[] = 'Table vendor_site_settings not present';
		}

		if ($migrator->table_exists($mysqli, 'vendor_number_series')) {
			$messages[] = 'Table vendor_number_series already exists';
		} else {
			$sql = "CREATE TABLE `vendor_number_series` (
				`series_key` varchar(80) NOT NULL,
				`last_seq` int(10) unsigned NOT NULL DEFAULT 0,
				`updated_at` datetime DEFAULT NULL,
				PRIMARY KEY (`series_key`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
			if (!$mysqli->query($sql)) {
				throw new RuntimeException('CREATE vendor_number_series failed: ' . $mysqli->error);
			}
			$messages[] = 'Created table vendor_number_series';
		}

		return array(
			'status' => 'done',
			'message' => implode('; ', $messages),
		);
	}
}
