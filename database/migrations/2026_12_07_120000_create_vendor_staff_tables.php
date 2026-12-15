<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Create vendor_staff + permissions + warehouse assignment tables (tenant DBs).
 */
class Migration_2026_12_07_120000_create_vendor_staff_tables
{
	public $name = '2026_12_07_120000_create_vendor_staff_tables';

	/**
	 * @param mysqli $mysqli
	 * @param Schema_migrator $migrator
	 * @return array
	 */
	public function up($mysqli, $migrator)
	{
		$messages = array();

		if ($migrator->table_exists($mysqli, 'vendor_staff')) {
			$messages[] = 'vendor_staff already exists';
		} else {
			$sql = "CREATE TABLE `vendor_staff` (
				`id` int(11) unsigned NOT NULL AUTO_INCREMENT,
				`name` varchar(150) NOT NULL,
				`username` varchar(100) NOT NULL,
				`email` varchar(255) DEFAULT NULL,
				`password` varchar(255) NOT NULL COMMENT 'SHA1 hash (matches vendor auth)',
				`status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=active, 0=inactive',
				`app_only` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1=POS app login only; web ERP blocked',
				`app_counter_type` varchar(16) DEFAULT NULL COMMENT 'store|stall|school — POS stock source type',
				`app_school_id` int(11) unsigned DEFAULT NULL COMMENT 'School id when app_counter_type=school',
				`is_owner` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Reserved; owner uses erp_clients login',
				`last_login` timestamp NULL DEFAULT NULL,
				`created_at` timestamp NOT NULL DEFAULT current_timestamp(),
				`updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`id`),
				UNIQUE KEY `uq_vendor_staff_username` (`username`),
				KEY `idx_vendor_staff_email` (`email`),
				KEY `idx_vendor_staff_status` (`status`),
				KEY `idx_vendor_staff_app_only` (`app_only`),
				KEY `idx_vendor_staff_app_school` (`app_school_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Vendor panel staff users (per-tenant)'";
			if (!$mysqli->query($sql)) {
				throw new RuntimeException('CREATE vendor_staff failed: ' . $mysqli->error);
			}
			$messages[] = 'Created vendor_staff';
		}

		if ($migrator->table_exists($mysqli, 'vendor_staff_permissions')) {
			$messages[] = 'vendor_staff_permissions already exists';
		} else {
			$sql = "CREATE TABLE `vendor_staff_permissions` (
				`id` int(11) unsigned NOT NULL AUTO_INCREMENT,
				`staff_id` int(11) unsigned NOT NULL,
				`module_key` varchar(64) NOT NULL COMMENT 'Module permission key',
				`created_at` timestamp NOT NULL DEFAULT current_timestamp(),
				PRIMARY KEY (`id`),
				UNIQUE KEY `uq_staff_module` (`staff_id`,`module_key`),
				KEY `idx_staff_id` (`staff_id`),
				KEY `idx_module_key` (`module_key`),
				CONSTRAINT `fk_vendor_staff_permissions_staff` FOREIGN KEY (`staff_id`) REFERENCES `vendor_staff` (`id`) ON DELETE CASCADE
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Staff module access'";
			if (!$mysqli->query($sql)) {
				throw new RuntimeException('CREATE vendor_staff_permissions failed: ' . $mysqli->error);
			}
			$messages[] = 'Created vendor_staff_permissions';
		}

		if ($migrator->table_exists($mysqli, 'vendor_staff_warehouses')) {
			$messages[] = 'vendor_staff_warehouses already exists';
		} else {
			$sql = "CREATE TABLE `vendor_staff_warehouses` (
				`id` int(11) unsigned NOT NULL AUTO_INCREMENT,
				`staff_id` int(11) unsigned NOT NULL,
				`warehouse_id` int(10) unsigned NOT NULL COMMENT 'erp_purchase_warehouses.id',
				`created_at` timestamp NOT NULL DEFAULT current_timestamp(),
				PRIMARY KEY (`id`),
				UNIQUE KEY `uq_staff_warehouse` (`staff_id`,`warehouse_id`),
				KEY `idx_staff_id` (`staff_id`),
				KEY `idx_warehouse_id` (`warehouse_id`),
				CONSTRAINT `fk_vendor_staff_warehouses_staff` FOREIGN KEY (`staff_id`) REFERENCES `vendor_staff` (`id`) ON DELETE CASCADE
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Staff warehouse assignments (data only for now)'";
			if (!$mysqli->query($sql)) {
				throw new RuntimeException('CREATE vendor_staff_warehouses failed: ' . $mysqli->error);
			}
			$messages[] = 'Created vendor_staff_warehouses';
		}

		return array(
			'status' => 'done',
			'message' => implode('; ', $messages),
		);
	}
}
