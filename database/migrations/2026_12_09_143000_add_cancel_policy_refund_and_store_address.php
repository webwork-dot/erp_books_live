<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Add cancellation/refund policy + editable store pickup address to vendor_site_settings,
 * and refund_note / refunded_at / refunded_by to tbl_order_details (cancelled_by already exists as enum).
 */
class Migration_2026_12_09_143000_add_cancel_policy_refund_and_store_address
{
	public $name = '2026_12_09_143000_add_cancel_policy_refund_and_store_address';

	/**
	 * @param mysqli $mysqli
	 * @param Schema_migrator $migrator
	 * @return array
	 */
	public function up($mysqli, $migrator)
	{
		$messages = array();

		if ($migrator->table_exists($mysqli, 'vendor_site_settings')) {
			$vss_cols = array(
				'allow_order_cancel' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `allow_order_cancel` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0",
				'allow_paid_order_cancel' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `allow_paid_order_cancel` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0",
				'allow_paid_order_refund' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `allow_paid_order_refund` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0",
				'cancel_policy_note' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `cancel_policy_note` VARCHAR(500) DEFAULT NULL",
				'store_pickup_address' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `store_pickup_address` TEXT DEFAULT NULL",
				'store_pickup_pincode' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `store_pickup_pincode` VARCHAR(20) DEFAULT NULL",
			);
			foreach ($vss_cols as $col => $sql) {
				if (!$migrator->column_exists($mysqli, 'vendor_site_settings', $col)) {
					if (!$mysqli->query($sql)) {
						throw new RuntimeException("ADD vendor_site_settings.{$col} failed: " . $mysqli->error);
					}
					$messages[] = "Added vendor_site_settings.{$col}";
				}
			}
		}

		if ($migrator->table_exists($mysqli, 'tbl_order_details')) {
			$od_cols = array(
				'refund_note' => "ALTER TABLE `tbl_order_details` ADD COLUMN `refund_note` TEXT DEFAULT NULL",
				'refunded_at' => "ALTER TABLE `tbl_order_details` ADD COLUMN `refunded_at` DATETIME DEFAULT NULL",
				'refunded_by' => "ALTER TABLE `tbl_order_details` ADD COLUMN `refunded_by` INT(10) UNSIGNED DEFAULT NULL",
			);
			foreach ($od_cols as $col => $sql) {
				if (!$migrator->column_exists($mysqli, 'tbl_order_details', $col)) {
					if (!$mysqli->query($sql)) {
						throw new RuntimeException("ADD tbl_order_details.{$col} failed: " . $mysqli->error);
					}
					$messages[] = "Added tbl_order_details.{$col}";
				}
			}
		}

		return array(
			'status' => 'done',
			'message' => !empty($messages) ? implode('; ', $messages) : 'Cancel/refund & store address columns already exist',
		);
	}
}
