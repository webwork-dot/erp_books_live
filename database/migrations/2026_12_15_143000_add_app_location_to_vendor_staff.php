<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * App-only staff: POS counter type (store|stall|school) + optional school id.
 */
class Migration_2026_12_15_143000_add_app_location_to_vendor_staff
{
	public $name = '2026_12_15_143000_add_app_location_to_vendor_staff';

	/**
	 * @param mysqli $mysqli
	 * @param Schema_migrator $migrator
	 * @return array
	 */
	public function up($mysqli, $migrator)
	{
		if (!$migrator->table_exists($mysqli, 'vendor_staff')) {
			return array(
				'status' => 'skipped',
				'message' => 'Table vendor_staff not present',
			);
		}

		$messages = array();

		if ($migrator->column_exists($mysqli, 'vendor_staff', 'app_only')) {
			$messages[] = 'Column app_only already exists';
		} else {
			$sql = "ALTER TABLE `vendor_staff`
				ADD COLUMN `app_only` TINYINT(1) NOT NULL DEFAULT 0
				COMMENT '1=POS app login only; web ERP blocked'
				AFTER `status`";
			if (!$mysqli->query($sql)) {
				throw new RuntimeException('ADD app_only failed: ' . $mysqli->error);
			}
			$messages[] = 'Added column app_only';
		}

		if ($migrator->column_exists($mysqli, 'vendor_staff', 'app_counter_type')) {
			$messages[] = 'Column app_counter_type already exists';
		} else {
			$after = $migrator->column_exists($mysqli, 'vendor_staff', 'app_only')
				? ' AFTER `app_only`'
				: ' AFTER `status`';
			$sql = "ALTER TABLE `vendor_staff`
				ADD COLUMN `app_counter_type` VARCHAR(16) NULL DEFAULT NULL
				COMMENT 'store|stall|school — POS stock source type'{$after}";
			if (!$mysqli->query($sql)) {
				throw new RuntimeException('ADD app_counter_type failed: ' . $mysqli->error);
			}
			$messages[] = 'Added column app_counter_type';
		}

		if ($migrator->column_exists($mysqli, 'vendor_staff', 'app_school_id')) {
			$messages[] = 'Column app_school_id already exists';
		} else {
			$after = $migrator->column_exists($mysqli, 'vendor_staff', 'app_counter_type')
				? ' AFTER `app_counter_type`'
				: ($migrator->column_exists($mysqli, 'vendor_staff', 'app_only')
					? ' AFTER `app_only`'
					: ' AFTER `status`');
			$sql = "ALTER TABLE `vendor_staff`
				ADD COLUMN `app_school_id` INT(11) UNSIGNED NULL DEFAULT NULL
				COMMENT 'School id when app_counter_type=school'{$after}";
			if (!$mysqli->query($sql)) {
				throw new RuntimeException('ADD app_school_id failed: ' . $mysqli->error);
			}
			$messages[] = 'Added column app_school_id';
		}

		if ($migrator->index_exists($mysqli, 'vendor_staff', 'idx_vendor_staff_app_only')) {
			$messages[] = 'Index idx_vendor_staff_app_only already exists';
		} else {
			if (!$mysqli->query("ALTER TABLE `vendor_staff` ADD KEY `idx_vendor_staff_app_only` (`app_only`)")) {
				throw new RuntimeException('ADD idx_vendor_staff_app_only failed: ' . $mysqli->error);
			}
			$messages[] = 'Added index idx_vendor_staff_app_only';
		}

		if ($migrator->index_exists($mysqli, 'vendor_staff', 'idx_vendor_staff_app_school')) {
			$messages[] = 'Index idx_vendor_staff_app_school already exists';
		} else {
			if (!$mysqli->query("ALTER TABLE `vendor_staff` ADD KEY `idx_vendor_staff_app_school` (`app_school_id`)")) {
				throw new RuntimeException('ADD idx_vendor_staff_app_school failed: ' . $mysqli->error);
			}
			$messages[] = 'Added index idx_vendor_staff_app_school';
		}

		return array(
			'status' => 'done',
			'message' => implode('; ', $messages),
		);
	}
}
