<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Add stall metadata to erp_purchase_warehouses (still behaves as a warehouse).
 */
class Migration_2026_12_07_180000_add_stall_fields_to_purchase_warehouses
{
	public $name = '2026_12_07_180000_add_stall_fields_to_purchase_warehouses';

	/**
	 * @param mysqli $mysqli
	 * @param Schema_migrator $migrator
	 * @return array
	 */
	public function up($mysqli, $migrator)
	{
		if (!$migrator->table_exists($mysqli, 'erp_purchase_warehouses')) {
			return array(
				'status' => 'skipped',
				'message' => 'Table erp_purchase_warehouses not present',
			);
		}

		$messages = array();

		if ($migrator->column_exists($mysqli, 'erp_purchase_warehouses', 'is_stall')) {
			$messages[] = 'Column is_stall already exists';
		} else {
			$sql = "ALTER TABLE erp_purchase_warehouses
				ADD COLUMN `is_stall` TINYINT(1) NOT NULL DEFAULT 0
				COMMENT '1=stall (school/staff UI); still a normal warehouse for stock'
				AFTER `warehouse_name`";
			if (!$mysqli->query($sql)) {
				throw new RuntimeException('ADD is_stall failed: ' . $mysqli->error);
			}
			$messages[] = 'Added column is_stall';
		}

		if ($migrator->column_exists($mysqli, 'erp_purchase_warehouses', 'school_id')) {
			$messages[] = 'Column school_id already exists';
		} else {
			$after = $migrator->column_exists($mysqli, 'erp_purchase_warehouses', 'is_stall')
				? ' AFTER `is_stall`'
				: ' AFTER `warehouse_name`';
			$sql = "ALTER TABLE erp_purchase_warehouses
				ADD COLUMN `school_id` INT(11) UNSIGNED NULL DEFAULT NULL
				COMMENT 'Optional school when is_stall=1'{$after}";
			if (!$mysqli->query($sql)) {
				throw new RuntimeException('ADD school_id failed: ' . $mysqli->error);
			}
			$messages[] = 'Added column school_id';
		}

		if ($migrator->index_exists($mysqli, 'erp_purchase_warehouses', 'idx_is_stall')) {
			$messages[] = 'Index idx_is_stall already exists';
		} else {
			if (!$mysqli->query("ALTER TABLE erp_purchase_warehouses ADD KEY `idx_is_stall` (`is_stall`)")) {
				throw new RuntimeException('ADD idx_is_stall failed: ' . $mysqli->error);
			}
			$messages[] = 'Added index idx_is_stall';
		}

		if ($migrator->index_exists($mysqli, 'erp_purchase_warehouses', 'idx_school_id')) {
			$messages[] = 'Index idx_school_id already exists';
		} else {
			if (!$mysqli->query("ALTER TABLE erp_purchase_warehouses ADD KEY `idx_school_id` (`school_id`)")) {
				throw new RuntimeException('ADD idx_school_id failed: ' . $mysqli->error);
			}
			$messages[] = 'Added index idx_school_id';
		}

		return array(
			'status' => 'done',
			'message' => implode('; ', $messages),
		);
	}
}
