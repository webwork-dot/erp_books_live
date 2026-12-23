<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Purchase In Model
 * Vendors, Companies, Warehouses for purchase-in-category feature.
 */
class Purchase_in_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	public function ensureTables()
	{
		static $done_for_db = array();
		$db_key = !empty($this->db->database) ? (string) $this->db->database : 'default';
		if (!empty($done_for_db[$db_key])) {
			return TRUE;
		}

		$schema_sess_key = 'purchase_in_schema_checked_' . $db_key;
		if (isset($this->session) && $this->session->userdata($schema_sess_key)) {
			$done_for_db[$db_key] = TRUE;
			return TRUE;
		}

		$queries = array(
			"CREATE TABLE IF NOT EXISTS `erp_purchase_vendors` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`vendor_name` VARCHAR(200) NOT NULL,
				`contact_person_name` VARCHAR(150) DEFAULT NULL,
				`contact_person_number` VARCHAR(30) DEFAULT NULL,
				`email` VARCHAR(150) DEFAULT NULL,
				`gst_name` VARCHAR(200) DEFAULT NULL,
				`gst_no` VARCHAR(50) DEFAULT NULL,
				`fssai_no` VARCHAR(50) DEFAULT NULL,
				`address_1` TEXT DEFAULT NULL,
				`address_2` TEXT DEFAULT NULL,
				`state_id` INT UNSIGNED DEFAULT NULL,
				`city_id` INT UNSIGNED DEFAULT NULL,
				`pincode` VARCHAR(20) DEFAULT NULL,
				`state_code` VARCHAR(20) DEFAULT NULL,
				`status` TINYINT(1) NOT NULL DEFAULT 1,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_vendor_id` (`vendor_id`),
				KEY `idx_status` (`status`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_companies` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`company_name` VARCHAR(200) NOT NULL,
				`contact_person_name` VARCHAR(150) DEFAULT NULL,
				`contact_person_number` VARCHAR(30) DEFAULT NULL,
				`email` VARCHAR(150) DEFAULT NULL,
				`gst_name` VARCHAR(200) DEFAULT NULL,
				`gst_no` VARCHAR(50) DEFAULT NULL,
				`fssai_no` VARCHAR(50) DEFAULT NULL,
				`address_1` TEXT DEFAULT NULL,
				`address_2` TEXT DEFAULT NULL,
				`address_3` TEXT DEFAULT NULL,
				`state_id` INT UNSIGNED DEFAULT NULL,
				`city_id` INT UNSIGNED DEFAULT NULL,
				`pincode` VARCHAR(20) DEFAULT NULL,
				`state_code` VARCHAR(20) DEFAULT NULL,
				`status` TINYINT(1) NOT NULL DEFAULT 1,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_vendor_id` (`vendor_id`),
				KEY `idx_status` (`status`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_warehouses` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`warehouse_name` VARCHAR(200) NOT NULL,
				`is_stall` TINYINT(1) NOT NULL DEFAULT 0,
				`school_id` INT UNSIGNED DEFAULT NULL,
				`address_1` TEXT DEFAULT NULL,
				`address_2` TEXT DEFAULT NULL,
				`address_3` TEXT DEFAULT NULL,
				`state_id` INT UNSIGNED DEFAULT NULL,
				`city_id` INT UNSIGNED DEFAULT NULL,
				`pincode` VARCHAR(20) DEFAULT NULL,
				`status` TINYINT(1) NOT NULL DEFAULT 1,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_vendor_id` (`vendor_id`),
				KEY `idx_status` (`status`),
				KEY `idx_is_stall` (`is_stall`),
				KEY `idx_school_id` (`school_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_warehouse_companies` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`warehouse_id` INT UNSIGNED NOT NULL,
				`company_id` INT UNSIGNED NOT NULL,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_warehouse_company` (`warehouse_id`,`company_id`),
				KEY `idx_company_id` (`company_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_orders` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`po_no` VARCHAR(50) NOT NULL,
				`fy_label` VARCHAR(10) NOT NULL,
				`po_seq` INT UNSIGNED NOT NULL DEFAULT 1,
				`company_id` INT UNSIGNED NOT NULL,
				`warehouse_id` INT UNSIGNED NOT NULL,
				`purchase_vendor_id` INT UNSIGNED NOT NULL,
				`po_date` DATE NOT NULL,
				`expected_date` DATE DEFAULT NULL,
				`without_gst` TINYINT(1) NOT NULL DEFAULT 0,
				`direct_purchase` TINYINT(1) NOT NULL DEFAULT 0,
				`notes` TEXT DEFAULT NULL,
				`discount_percent` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
				`discount_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`transport_percent` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
				`transport_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`other_charges_desc` VARCHAR(255) DEFAULT NULL,
				`other_charges_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`round_off` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`apply_round_off` TINYINT(1) NOT NULL DEFAULT 0,
				`basic_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`taxable_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`cgst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`sgst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`igst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`grand_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`status` VARCHAR(30) NOT NULL DEFAULT 'draft',
				`deleted_at` DATETIME NULL DEFAULT NULL,
				`merged_into_po_id` INT UNSIGNED NULL DEFAULT NULL,
				`merge_note` TEXT NULL DEFAULT NULL,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_po_no_vendor` (`vendor_id`,`po_no`),
				KEY `idx_vendor_id` (`vendor_id`),
				KEY `idx_company_id` (`company_id`),
				KEY `idx_warehouse_id` (`warehouse_id`),
				KEY `idx_purchase_vendor_id` (`purchase_vendor_id`),
				KEY `idx_fy_label` (`fy_label`),
				KEY `idx_deleted_at` (`deleted_at`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_order_items` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`po_id` INT UNSIGNED NOT NULL,
				`line_no` INT UNSIGNED NOT NULL DEFAULT 1,
				`product_id` INT UNSIGNED DEFAULT NULL,
				`product_type` VARCHAR(50) DEFAULT NULL,
				`product_name` VARCHAR(500) NOT NULL,
				`hsn` VARCHAR(50) DEFAULT NULL,
				`school_id` INT UNSIGNED DEFAULT NULL,
				`school_name` VARCHAR(255) DEFAULT NULL,
				`gst_percent` DECIMAL(8,2) NOT NULL DEFAULT 0.00,
				`qty` DECIMAL(14,3) NOT NULL DEFAULT 1.000,
				`rate` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`discount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`basic_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`taxable_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`gst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`line_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_po_id` (`po_id`),
				KEY `idx_product_id` (`product_id`),
				KEY `idx_school_id` (`school_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_activity_log` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`entity_type` VARCHAR(40) NOT NULL,
				`entity_id` INT UNSIGNED DEFAULT NULL,
				`entity_label` VARCHAR(255) DEFAULT NULL,
				`action` VARCHAR(40) NOT NULL,
				`action_label` VARCHAR(255) DEFAULT NULL,
				`actor_id` INT UNSIGNED DEFAULT NULL,
				`actor_name` VARCHAR(150) DEFAULT NULL,
				`meta_json` TEXT DEFAULT NULL,
				`ip_address` VARCHAR(45) DEFAULT NULL,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_vendor_id` (`vendor_id`),
				KEY `idx_entity` (`entity_type`,`entity_id`),
				KEY `idx_created_at` (`created_at`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_receipts` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`po_id` INT UNSIGNED NOT NULL,
				`pr_no` VARCHAR(50) NOT NULL,
				`fy_label` VARCHAR(10) NOT NULL,
				`pr_seq` INT UNSIGNED NOT NULL DEFAULT 1,
				`company_id` INT UNSIGNED NOT NULL,
				`warehouse_id` INT UNSIGNED NOT NULL,
				`purchase_vendor_id` INT UNSIGNED NOT NULL,
				`invoice_no` VARCHAR(100) DEFAULT NULL,
				`received_date` DATE NOT NULL,
				`transport_percent` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
				`transport_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`items_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`grand_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`notes` TEXT DEFAULT NULL,
				`status` VARCHAR(30) NOT NULL DEFAULT 'posted',
				`deleted_at` DATETIME NULL DEFAULT NULL,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_pr_no_vendor` (`vendor_id`,`pr_no`),
				KEY `idx_vendor_id` (`vendor_id`),
				KEY `idx_po_id` (`po_id`),
				KEY `idx_fy_label` (`fy_label`),
				KEY `idx_deleted_at` (`deleted_at`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_receipt_items` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`receipt_id` INT UNSIGNED NOT NULL,
				`po_item_id` INT UNSIGNED NOT NULL,
				`product_id` INT UNSIGNED DEFAULT NULL,
				`product_type` VARCHAR(50) DEFAULT NULL,
				`product_name` VARCHAR(500) NOT NULL,
				`ordered_qty` DECIMAL(14,3) NOT NULL DEFAULT 0.000,
				`receive_qty` DECIMAL(14,3) NOT NULL DEFAULT 0.000,
				`rate` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_receipt_id` (`receipt_id`),
				KEY `idx_po_item_id` (`po_item_id`),
				KEY `idx_product_id` (`product_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_settings` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`stock_deduct_mode` VARCHAR(20) NOT NULL DEFAULT 'automatic',
				`auto_deduct_strategy` VARCHAR(40) NOT NULL DEFAULT 'highest_stock',
				`stock_maintain` TINYINT(1) NOT NULL DEFAULT 0,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_vendor_settings` (`vendor_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
		);

		foreach ($queries as $sql) {
			$this->db->query($sql);
		}

		$this->ensureWarehouseStallColumns();
		$this->ensureActivityLogExtraColumns();
		$this->ensurePurchaseOrderExtraColumns();
		$this->ensurePurchaseOrderItemExtraColumns();
		$this->ensureReceiptExtraColumns();
		$this->ensureReceiptItemExtraColumns();
		$this->ensurePurchaseVendorBankColumns();
		$this->ensurePurchaseOrderInvoiceColumns();
		$this->ensureSiteSettingsPoColumns();
		$this->ensurePurchaseSettingsColumns();
		$this->ensureProductCostPriceColumns();
		$this->ensureSchoolRequirementSchema();
		// Older PRs posted stock to Main Admin; move those qty onto the PR warehouse.
		// NOTE: reassignPurchaseReceiptStockToWarehouses() was removed from ensureTables()
		// because running it on live page loads scans & locks inventory_stock_movements.
		$done_for_db[$db_key] = TRUE;
		if (isset($this->session)) {
			$this->session->set_userdata($schema_sess_key, TRUE);
		}
		return TRUE;
	}

	/**
	 * Ensure the vendor has exactly one usable warehouse for stock.
	 * - If none active: create a single "Main Warehouse" (prefer id=1 when free).
	 * - Never creates a second default when any active warehouse already exists.
	 * - Moves leftover Main Admin stock onto that warehouse once.
	 * Name remains editable under Purchase In → Warehouses.
	 *
	 * @param	int	$owner_vendor_id	erp_clients.id / warehouse.vendor_id
	 * @return	int	warehouse id (0 on failure)
	 */
	public function ensure_default_main_warehouse($owner_vendor_id)
	{
		$owner_vendor_id = (int)$owner_vendor_id;
		if ($owner_vendor_id <= 0) {
			return 0;
		}
		$this->ensureTables();
		if (!$this->db->table_exists('erp_purchase_warehouses')) {
			return 0;
		}

		$existing = $this->db
			->select('id, warehouse_name')
			->from('erp_purchase_warehouses')
			->where('vendor_id', $owner_vendor_id)
			->where('status', 1)
			->order_by('id', 'ASC')
			->limit(1)
			->get()
			->row_array();

		if (!empty($existing['id'])) {
			$wid = (int)$existing['id'];
			$name = trim((string)$existing['warehouse_name']);
			if ($name === '') {
				$name = 'Main Warehouse';
			}
		} else {
			// Prefer id=1 only when that primary key is free (first warehouse ever).
			$id1_taken = $this->db->select('id')->from('erp_purchase_warehouses')->where('id', 1)->limit(1)->get()->row_array();
			$data = array(
				'vendor_id' => $owner_vendor_id,
				'warehouse_name' => 'Main Warehouse',
				'status' => 1,
			);
			if (empty($id1_taken)) {
				$data['id'] = 1;
			}
			if ($this->db->field_exists('is_stall', 'erp_purchase_warehouses')) {
				$data['is_stall'] = 0;
			}
			$this->db->insert('erp_purchase_warehouses', $data);
			$wid = (int)$this->db->insert_id();
			if ($wid <= 0 && !empty($data['id'])) {
				$wid = (int)$data['id'];
			}
			if ($wid <= 0) {
				return 0;
			}
			$name = 'Main Warehouse';
			// Reset AUTO_INCREMENT so next manual warehouse continues from 2+
			if ($wid === 1) {
				@$this->db->query('ALTER TABLE `erp_purchase_warehouses` AUTO_INCREMENT = 2');
			}
		}

		$location_id = $this->ensure_warehouse_inventory_location($wid, $name);
		// Assign legacy admin stock to this warehouse (idempotent; no-op if none left).
		if ($location_id > 0) {
			$this->reassign_admin_stock_to_warehouse_location($location_id);
		}
		return $wid;
	}

	/**
	 * Ensure inventory_locations row for a purchase warehouse.
	 *
	 * @param	int		$warehouse_id
	 * @param	string	$warehouse_name
	 * @return	int		location id
	 */
	public function ensure_warehouse_inventory_location($warehouse_id, $warehouse_name = '')
	{
		$warehouse_id = (int)$warehouse_id;
		if ($warehouse_id <= 0 || !$this->db->table_exists('inventory_locations')) {
			return 0;
		}
		$row = $this->db
			->select('id')
			->from('inventory_locations')
			->where('location_type', 'warehouse')
			->where('location_ref_id', $warehouse_id)
			->order_by('id', 'ASC')
			->limit(1)
			->get()
			->row_array();
		if (!empty($row['id'])) {
			return (int)$row['id'];
		}
		$name = trim((string)$warehouse_name);
		if ($name === '') {
			$name = 'Main Warehouse';
		}
		$this->db->insert('inventory_locations', array(
			'location_type' => 'warehouse',
			'location_ref_id' => $warehouse_id,
			'name' => $name,
			'is_active' => 1,
		));
		return (int)$this->db->insert_id();
	}

	/**
	 * Move all inventory_stock_snapshot (+ movements) from admin locations onto one warehouse location.
	 * Safe to call repeatedly: skips when no admin stock remains.
	 *
	 * @param	int	$warehouse_location_id	inventory_locations.id (location_type=warehouse)
	 * @return	bool
	 */
	public function reassign_admin_stock_to_warehouse_location($warehouse_location_id)
	{
		$warehouse_location_id = (int)$warehouse_location_id;
		if ($warehouse_location_id <= 0
			|| !$this->db->table_exists('inventory_stock_snapshot')
			|| !$this->db->table_exists('inventory_locations')) {
			return FALSE;
		}

		$admin_ids = array();
		foreach ($this->db->select('id')->from('inventory_locations')->where('location_type', 'admin')->get()->result_array() as $r) {
			$aid = (int)$r['id'];
			if ($aid > 0 && $aid !== $warehouse_location_id) {
				$admin_ids[] = $aid;
			}
		}
		if (empty($admin_ids)) {
			return TRUE;
		}

		$has_admin_stock = (int)$this->db
			->where_in('location_id', $admin_ids)
			->count_all_results('inventory_stock_snapshot');
		if ($has_admin_stock <= 0) {
			// Still retarget any admin movements that linger with no snapshot.
			if ($this->db->table_exists('inventory_stock_movements')) {
				$this->db->where_in('location_id', $admin_ids)
					->update('inventory_stock_movements', array('location_id' => $warehouse_location_id));
			}
			return TRUE;
		}

		// Aggregate admin qty by stock key
		$rows = $this->db
			->select('item_type, item_ref_id, variation_key, school_id, branch_id, SUM(qty_available) AS qty_available', FALSE)
			->from('inventory_stock_snapshot')
			->where_in('location_id', $admin_ids)
			->group_by(array('item_type', 'item_ref_id', 'variation_key', 'school_id', 'branch_id'))
			->get()
			->result_array();

		foreach ($rows as $row) {
			$item_type = (string)$row['item_type'];
			$item_ref_id = (int)$row['item_ref_id'];
			$variation_key = trim((string)$row['variation_key']);
			if ($variation_key === '') {
				$variation_key = 'default';
			}
			$school_id = ($row['school_id'] === null || $row['school_id'] === '') ? 0 : (int)$row['school_id'];
			$branch_id = ($row['branch_id'] === null || $row['branch_id'] === '') ? 0 : (int)$row['branch_id'];
			$qty = (float)$row['qty_available'];

			$qb = $this->db
				->select('id, qty_available')
				->from('inventory_stock_snapshot')
				->where('location_id', $warehouse_location_id)
				->where('item_type', $item_type)
				->where('item_ref_id', $item_ref_id)
				->where('variation_key', $variation_key);
			if ($school_id > 0) {
				$qb->where('school_id', $school_id);
			} else {
				$qb->group_start()->where('school_id', 0)->or_where('school_id IS NULL', null, FALSE)->group_end();
			}
			if ($branch_id > 0) {
				$qb->where('branch_id', $branch_id);
			} else {
				$qb->group_start()->where('branch_id', 0)->or_where('branch_id IS NULL', null, FALSE)->group_end();
			}
			$wh_row = $qb->limit(1)->get()->row_array();

			if (!empty($wh_row['id'])) {
				$this->db->where('id', (int)$wh_row['id'])->update('inventory_stock_snapshot', array(
					'qty_available' => (float)$wh_row['qty_available'] + $qty,
					'school_id' => $school_id,
					'branch_id' => $branch_id,
					'variation_key' => $variation_key,
				));
			} else {
				$this->db->insert('inventory_stock_snapshot', array(
					'location_id' => $warehouse_location_id,
					'item_type' => $item_type,
					'item_ref_id' => $item_ref_id,
					'variation_key' => $variation_key,
					'school_id' => $school_id,
					'branch_id' => $branch_id,
					'qty_available' => $qty,
				));
			}
		}

		$this->db->where_in('location_id', $admin_ids)->delete('inventory_stock_snapshot');

		if ($this->db->table_exists('inventory_stock_movements')) {
			$this->db->where_in('location_id', $admin_ids)
				->update('inventory_stock_movements', array('location_id' => $warehouse_location_id));
		}

		return TRUE;
	}

	/**
	 * Stall metadata on warehouses (does not change stock/warehouse behaviour).
	 *
	 * @return void
	 */
	protected function ensureWarehouseStallColumns()
	{
		$this->ensureMissingColumns('erp_purchase_warehouses', array(
			'is_stall' => "ALTER TABLE `erp_purchase_warehouses` ADD COLUMN `is_stall` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1=stall UI; still a normal warehouse'",
			'school_id' => "ALTER TABLE `erp_purchase_warehouses` ADD COLUMN `school_id` INT UNSIGNED NULL DEFAULT NULL COMMENT 'Optional school when is_stall=1'",
		));
	}

	/**
	 * Add missing columns on an existing table (no AFTER — safe on legacy schemas).
	 * Clears CI field-name cache around checks/ALTERs so a later ADD in the same
	 * request does not hit Error 1060 (Duplicate column name).
	 *
	 * @param string $table
	 * @param array  $cols map of column => ALTER TABLE ... ADD COLUMN ...
	 */
	protected function ensureMissingColumns($table, array $cols)
	{
		if ($table === '' || empty($cols) || !$this->db->table_exists($table)) {
			return;
		}
		$existing = array();
		foreach ($this->db->list_fields($table) as $field) {
			$existing[strtolower((string) $field)] = TRUE;
		}
		foreach ($cols as $col => $sql) {
			try {
				if (isset($existing[strtolower((string) $col)])) {
					continue;
				}
				$db_debug = $this->db->db_debug;
				$this->db->db_debug = FALSE;
				$ok = $this->db->query($sql);
				$err = $this->db->error();
				$this->db->db_debug = $db_debug;
				if (isset($this->db->data_cache['field_names'][$table])) {
					unset($this->db->data_cache['field_names'][$table]);
				}
				// 1060 = Duplicate column name — treat as already applied
				if ($ok || (!empty($err['code']) && (int) $err['code'] === 1060)) {
					$existing[strtolower((string) $col)] = TRUE;
				} elseif (!$ok) {
					log_message('error', 'ensureMissingColumns ' . $table . '.' . $col . ': ' . (isset($err['message']) ? $err['message'] : 'query failed'));
				}
			} catch (Exception $e) {
				log_message('error', 'ensureMissingColumns ' . $table . '.' . $col . ': ' . $e->getMessage());
			}
		}
	}

	/**
	 * PO invoice fields on vendor_site_settings (terms / declaration / signature).
	 */
	protected function ensureSiteSettingsPoColumns()
	{
		if (!$this->db->table_exists('vendor_site_settings')) {
			return;
		}
		$cols = array(
			'po_terms' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `po_terms` TEXT DEFAULT NULL",
			'po_declaration' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `po_declaration` TEXT DEFAULT NULL",
			'po_signature_path' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `po_signature_path` VARCHAR(500) DEFAULT NULL"
		);
		foreach ($cols as $col => $sql) {
			if (!$this->db->field_exists($col, 'vendor_site_settings')) {
				$this->db->query($sql);
			}
		}
	}

	/**
	 * Publisher-to-supplier link, preferred supplier, and school requirement tables.
	 */
	public function ensureSchoolRequirementSchema()
	{
		if ($this->db->table_exists('erp_textbook_publishers') && !$this->db->field_exists('purchase_vendor_id', 'erp_textbook_publishers')) {
			$this->db->query("ALTER TABLE `erp_textbook_publishers` ADD COLUMN `purchase_vendor_id` INT UNSIGNED DEFAULT NULL");
			if (isset($this->db->data_cache['field_names']['erp_textbook_publishers'])) {
				unset($this->db->data_cache['field_names']['erp_textbook_publishers']);
			}
		}
		if ($this->db->table_exists('erp_products') && !$this->db->field_exists('purchase_vendor_id', 'erp_products')) {
			$this->db->query("ALTER TABLE `erp_products` ADD COLUMN `purchase_vendor_id` INT UNSIGNED DEFAULT NULL");
			if (isset($this->db->data_cache['field_names']['erp_products'])) {
				unset($this->db->data_cache['field_names']['erp_products']);
			}
		}
		if (!$this->db->table_exists('erp_bookset_requirements')) {
			$this->db->query("CREATE TABLE IF NOT EXISTS `erp_bookset_requirements` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`bookset_id` INT UNSIGNED NOT NULL,
				`sets_required` INT UNSIGNED NOT NULL DEFAULT 0,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_bookset_requirement` (`bookset_id`),
				KEY `idx_vendor_id` (`vendor_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
		}
		if ($this->db->table_exists('erp_bookset_requirements') && !$this->db->field_exists('included', 'erp_bookset_requirements')) {
			$this->db->query("ALTER TABLE `erp_bookset_requirements` ADD COLUMN `included` TINYINT(1) NOT NULL DEFAULT 1");
			if (isset($this->db->data_cache['field_names']['erp_bookset_requirements'])) {
				unset($this->db->data_cache['field_names']['erp_bookset_requirements']);
			}
		}
		if (!$this->db->table_exists('erp_bookset_requirement_extras')) {
			$this->db->query("CREATE TABLE IF NOT EXISTS `erp_bookset_requirement_extras` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`requirement_id` INT UNSIGNED NOT NULL,
				`package_product_id` INT UNSIGNED NOT NULL,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_requirement_line` (`requirement_id`,`package_product_id`),
				KEY `idx_requirement_id` (`requirement_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
		}
		return TRUE;
	}

	protected function ensurePurchaseVendorBankColumns()
	{
		$this->ensureMissingColumns('erp_purchase_vendors', array(
			'bank_name' => "ALTER TABLE `erp_purchase_vendors` ADD COLUMN `bank_name` VARCHAR(150) DEFAULT NULL",
			'bank_ifsc' => "ALTER TABLE `erp_purchase_vendors` ADD COLUMN `bank_ifsc` VARCHAR(30) DEFAULT NULL",
			'bank_account_no' => "ALTER TABLE `erp_purchase_vendors` ADD COLUMN `bank_account_no` VARCHAR(50) DEFAULT NULL",
			'bank_branch' => "ALTER TABLE `erp_purchase_vendors` ADD COLUMN `bank_branch` VARCHAR(150) DEFAULT NULL"
		));
	}

	protected function ensureActivityLogExtraColumns()
	{
		$this->ensureMissingColumns('erp_purchase_activity_log', array(
			'entity_label' => "ALTER TABLE `erp_purchase_activity_log` ADD COLUMN `entity_label` VARCHAR(255) DEFAULT NULL",
			'action_label' => "ALTER TABLE `erp_purchase_activity_log` ADD COLUMN `action_label` VARCHAR(255) DEFAULT NULL",
			'actor_id' => "ALTER TABLE `erp_purchase_activity_log` ADD COLUMN `actor_id` INT UNSIGNED DEFAULT NULL",
			'actor_name' => "ALTER TABLE `erp_purchase_activity_log` ADD COLUMN `actor_name` VARCHAR(150) DEFAULT NULL",
			'meta_json' => "ALTER TABLE `erp_purchase_activity_log` ADD COLUMN `meta_json` TEXT DEFAULT NULL",
			'ip_address' => "ALTER TABLE `erp_purchase_activity_log` ADD COLUMN `ip_address` VARCHAR(45) DEFAULT NULL"
		));
	}

	protected function ensurePurchaseOrderExtraColumns()
	{
		$table = 'erp_purchase_orders';
		$this->ensureMissingColumns($table, array(
			'vendor_id' => "ALTER TABLE `{$table}` ADD COLUMN `vendor_id` INT UNSIGNED NOT NULL DEFAULT 0",
			'po_no' => "ALTER TABLE `{$table}` ADD COLUMN `po_no` VARCHAR(50) NOT NULL DEFAULT ''",
			'fy_label' => "ALTER TABLE `{$table}` ADD COLUMN `fy_label` VARCHAR(10) NOT NULL DEFAULT ''",
			'po_seq' => "ALTER TABLE `{$table}` ADD COLUMN `po_seq` INT UNSIGNED NOT NULL DEFAULT 1",
			'company_id' => "ALTER TABLE `{$table}` ADD COLUMN `company_id` INT UNSIGNED NOT NULL DEFAULT 0",
			'warehouse_id' => "ALTER TABLE `{$table}` ADD COLUMN `warehouse_id` INT UNSIGNED NOT NULL DEFAULT 0",
			'purchase_vendor_id' => "ALTER TABLE `{$table}` ADD COLUMN `purchase_vendor_id` INT UNSIGNED NOT NULL DEFAULT 0",
			'po_date' => "ALTER TABLE `{$table}` ADD COLUMN `po_date` DATE NULL DEFAULT NULL",
			'expected_date' => "ALTER TABLE `{$table}` ADD COLUMN `expected_date` DATE NULL DEFAULT NULL",
			'without_gst' => "ALTER TABLE `{$table}` ADD COLUMN `without_gst` TINYINT(1) NOT NULL DEFAULT 0",
			'direct_purchase' => "ALTER TABLE `{$table}` ADD COLUMN `direct_purchase` TINYINT(1) NOT NULL DEFAULT 0",
			'notes' => "ALTER TABLE `{$table}` ADD COLUMN `notes` TEXT DEFAULT NULL",
			'discount_percent' => "ALTER TABLE `{$table}` ADD COLUMN `discount_percent` DECIMAL(10,2) NOT NULL DEFAULT 0.00",
			'discount_amount' => "ALTER TABLE `{$table}` ADD COLUMN `discount_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'transport_percent' => "ALTER TABLE `{$table}` ADD COLUMN `transport_percent` DECIMAL(10,2) NOT NULL DEFAULT 0.00",
			'transport_amount' => "ALTER TABLE `{$table}` ADD COLUMN `transport_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'other_charges_desc' => "ALTER TABLE `{$table}` ADD COLUMN `other_charges_desc` VARCHAR(255) DEFAULT NULL",
			'other_charges_amount' => "ALTER TABLE `{$table}` ADD COLUMN `other_charges_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'round_off' => "ALTER TABLE `{$table}` ADD COLUMN `round_off` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'apply_round_off' => "ALTER TABLE `{$table}` ADD COLUMN `apply_round_off` TINYINT(1) NOT NULL DEFAULT 0",
			'basic_amount' => "ALTER TABLE `{$table}` ADD COLUMN `basic_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'taxable_amount' => "ALTER TABLE `{$table}` ADD COLUMN `taxable_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'cgst_amount' => "ALTER TABLE `{$table}` ADD COLUMN `cgst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'sgst_amount' => "ALTER TABLE `{$table}` ADD COLUMN `sgst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'igst_amount' => "ALTER TABLE `{$table}` ADD COLUMN `igst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'grand_total' => "ALTER TABLE `{$table}` ADD COLUMN `grand_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'status' => "ALTER TABLE `{$table}` ADD COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'draft'",
			'invoice_pdf_path' => "ALTER TABLE `{$table}` ADD COLUMN `invoice_pdf_path` VARCHAR(500) DEFAULT NULL",
			'deleted_at' => "ALTER TABLE `{$table}` ADD COLUMN `deleted_at` DATETIME NULL DEFAULT NULL",
			'merged_into_po_id' => "ALTER TABLE `{$table}` ADD COLUMN `merged_into_po_id` INT UNSIGNED NULL DEFAULT NULL",
			'merge_note' => "ALTER TABLE `{$table}` ADD COLUMN `merge_note` TEXT NULL DEFAULT NULL"
		));

		if (!$this->db->table_exists($table)) {
			return;
		}
		if ($this->db->field_exists('po_number', $table) && $this->db->field_exists('po_no', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `po_no` = `po_number`
				 WHERE (`po_no` IS NULL OR `po_no` = '') AND `po_number` IS NOT NULL AND `po_number` <> ''"
			);
		}
		if ($this->db->field_exists('remarks', $table) && $this->db->field_exists('notes', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `notes` = `remarks`
				 WHERE (`notes` IS NULL OR `notes` = '') AND `remarks` IS NOT NULL AND `remarks` <> ''"
			);
		}
		if ($this->db->field_exists('po_date', $table)) {
			$this->db->query("UPDATE `{$table}` SET `po_date` = CURDATE() WHERE `po_date` IS NULL");
		}
	}

	protected function ensurePurchaseOrderItemExtraColumns()
	{
		$table = 'erp_purchase_order_items';
		$this->ensureMissingColumns($table, array(
			'line_no' => "ALTER TABLE `{$table}` ADD COLUMN `line_no` INT UNSIGNED NOT NULL DEFAULT 1",
			'product_id' => "ALTER TABLE `{$table}` ADD COLUMN `product_id` INT UNSIGNED DEFAULT NULL",
			'product_type' => "ALTER TABLE `{$table}` ADD COLUMN `product_type` VARCHAR(50) DEFAULT NULL",
			'product_name' => "ALTER TABLE `{$table}` ADD COLUMN `product_name` VARCHAR(500) NOT NULL DEFAULT ''",
			'hsn' => "ALTER TABLE `{$table}` ADD COLUMN `hsn` VARCHAR(50) DEFAULT NULL",
			'school_id' => "ALTER TABLE `{$table}` ADD COLUMN `school_id` INT UNSIGNED DEFAULT NULL",
			'school_name' => "ALTER TABLE `{$table}` ADD COLUMN `school_name` VARCHAR(255) DEFAULT NULL",
			'gst_percent' => "ALTER TABLE `{$table}` ADD COLUMN `gst_percent` DECIMAL(8,2) NOT NULL DEFAULT 0.00",
			'qty' => "ALTER TABLE `{$table}` ADD COLUMN `qty` DECIMAL(14,3) NOT NULL DEFAULT 1.000",
			'rate' => "ALTER TABLE `{$table}` ADD COLUMN `rate` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'discount' => "ALTER TABLE `{$table}` ADD COLUMN `discount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'basic_amount' => "ALTER TABLE `{$table}` ADD COLUMN `basic_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'taxable_amount' => "ALTER TABLE `{$table}` ADD COLUMN `taxable_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'gst_amount' => "ALTER TABLE `{$table}` ADD COLUMN `gst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'line_total' => "ALTER TABLE `{$table}` ADD COLUMN `line_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00"
		));
		if ($this->db->table_exists($table) && $this->db->field_exists('school_id', $table)) {
			try {
				$idx = $this->db->query("SHOW INDEX FROM `{$table}` WHERE Key_name = 'idx_school_id'")->result_array();
				if (empty($idx)) {
					$this->db->query("ALTER TABLE `{$table}` ADD KEY `idx_school_id` (`school_id`)");
				}
			} catch (Exception $e) {
				// no-op
			}
		}

		if (!$this->db->table_exists($table)) {
			return;
		}
		if ($this->db->field_exists('item_ref_id', $table) && $this->db->field_exists('product_id', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `product_id` = `item_ref_id`
				 WHERE `product_id` IS NULL AND `item_ref_id` IS NOT NULL"
			);
		}
		if ($this->db->field_exists('item_type', $table) && $this->db->field_exists('product_type', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `product_type` = `item_type`
				 WHERE (`product_type` IS NULL OR `product_type` = '') AND `item_type` IS NOT NULL AND `item_type` <> ''"
			);
		}
		if ($this->db->field_exists('item_name', $table) && $this->db->field_exists('product_name', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `product_name` = `item_name`
				 WHERE (`product_name` IS NULL OR `product_name` = '') AND `item_name` IS NOT NULL AND `item_name` <> ''"
			);
		}
		if ($this->db->field_exists('unit_price', $table) && $this->db->field_exists('rate', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `rate` = `unit_price`
				 WHERE (`rate` IS NULL OR `rate` = 0) AND `unit_price` IS NOT NULL AND `unit_price` <> 0"
			);
		}
		if ($this->db->field_exists('gst_pct', $table) && $this->db->field_exists('gst_percent', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `gst_percent` = `gst_pct`
				 WHERE (`gst_percent` IS NULL OR `gst_percent` = 0) AND `gst_pct` IS NOT NULL AND `gst_pct` <> 0"
			);
		}
	}

	protected function ensurePurchaseOrderInvoiceColumns()
	{
		// invoice_pdf_path is also listed in ensurePurchaseOrderExtraColumns();
		// keep a single idempotent path so CI field-cache cannot double-ADD.
		$this->ensureMissingColumns('erp_purchase_orders', array(
			'invoice_pdf_path' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `invoice_pdf_path` VARCHAR(500) DEFAULT NULL"
		));
		// Receipt invoice_pdf_path is handled in ensureReceiptExtraColumns()
	}

	/**
	 * Super-admin flag: when off, storefront/cart do not enforce qty and orders do not deduct.
	 * Stock Management feature still controls menu/access to stock screens.
	 */
	protected function ensurePurchaseSettingsColumns()
	{
		$this->ensureMissingColumns('erp_purchase_settings', array(
			'stock_maintain' => "ALTER TABLE `erp_purchase_settings` ADD COLUMN `stock_maintain` TINYINT(1) NOT NULL DEFAULT 0"
		));
	}

	/**
	 * Stock deduction settings for website orders.
	 * automatic + highest_stock = deduct from location with most stock on order place.
	 * manual = vendor picks warehouse when moving order to processing.
	 * stock_maintain = super-admin only; vendor Purchase In UI does not expose it.
	 */
	public function get_settings($owner_vendor_id)
	{
		$owner_vendor_id = (int)$owner_vendor_id;
		$defaults = array(
			'vendor_id' => $owner_vendor_id,
			'stock_deduct_mode' => 'automatic',
			'auto_deduct_strategy' => 'highest_stock',
			'stock_maintain' => 0
		);
		if ($owner_vendor_id <= 0 || !$this->db->table_exists('erp_purchase_settings')) {
			return $defaults;
		}
		$this->ensurePurchaseSettingsColumns();
		$row = $this->db->from('erp_purchase_settings')
			->where('vendor_id', $owner_vendor_id)
			->limit(1)
			->get()
			->row_array();
		if (empty($row)) {
			return $defaults;
		}
		$mode = strtolower(trim((string)$row['stock_deduct_mode']));
		if ($mode !== 'manual' && $mode !== 'automatic') {
			$mode = 'automatic';
		}
		$strategy = strtolower(trim((string)$row['auto_deduct_strategy']));
		if ($strategy === '') {
			$strategy = 'highest_stock';
		}
		return array(
			'vendor_id' => $owner_vendor_id,
			'stock_deduct_mode' => $mode,
			'auto_deduct_strategy' => $strategy,
			'stock_maintain' => !empty($row['stock_maintain']) ? 1 : 0
		);
	}

	public function save_settings($owner_vendor_id, $data)
	{
		$owner_vendor_id = (int)$owner_vendor_id;
		if ($owner_vendor_id <= 0 || !$this->db->table_exists('erp_purchase_settings')) {
			return FALSE;
		}
		$this->ensurePurchaseSettingsColumns();
		$mode = strtolower(trim((string)(isset($data['stock_deduct_mode']) ? $data['stock_deduct_mode'] : 'automatic')));
		if ($mode !== 'manual') {
			$mode = 'automatic';
		}
		$strategy = strtolower(trim((string)(isset($data['auto_deduct_strategy']) ? $data['auto_deduct_strategy'] : 'highest_stock')));
		if ($strategy === '') {
			$strategy = 'highest_stock';
		}
		$payload = array(
			'stock_deduct_mode' => $mode,
			'auto_deduct_strategy' => $strategy
		);
		// Only update stock_maintain when explicitly passed (super-admin); vendor UI never sends it.
		if (array_key_exists('stock_maintain', $data)) {
			$payload['stock_maintain'] = !empty($data['stock_maintain']) ? 1 : 0;
		}
		$existing = $this->db->select('id')->from('erp_purchase_settings')
			->where('vendor_id', $owner_vendor_id)->limit(1)->get()->row_array();
		if (!empty($existing['id'])) {
			$this->db->where('id', (int)$existing['id'])->update('erp_purchase_settings', $payload);
			return TRUE;
		}
		$payload['vendor_id'] = $owner_vendor_id;
		if (!isset($payload['stock_maintain'])) {
			$payload['stock_maintain'] = 0;
		}
		$this->db->insert('erp_purchase_settings', $payload);
		return (int)$this->db->insert_id() > 0;
	}

	protected function ensureProductCostPriceColumns()
	{
		try {
			$this->load->model('Product_model');
			$this->Product_model->ensure_cost_price_columns();
		} catch (Exception $e) {
			// Tenant DB user may lack ALTER on erp_products — do not block Purchase In.
			log_message('error', 'ensureProductCostPriceColumns: ' . $e->getMessage());
		}
	}

	/**
	 * Upgrade legacy erp_purchase_receipts (receipt_number / receipt_date schema)
	 * to the current PR schema used by Purchase In.
	 * Avoid AFTER clauses that reference columns which may not exist yet.
	 */
	protected function ensureReceiptExtraColumns()
	{
		$table = 'erp_purchase_receipts';
		$this->ensureMissingColumns($table, array(
			'vendor_id' => "ALTER TABLE `{$table}` ADD COLUMN `vendor_id` INT UNSIGNED NOT NULL DEFAULT 0",
			'po_id' => "ALTER TABLE `{$table}` ADD COLUMN `po_id` INT UNSIGNED NOT NULL DEFAULT 0",
			'pr_no' => "ALTER TABLE `{$table}` ADD COLUMN `pr_no` VARCHAR(50) NOT NULL DEFAULT ''",
			'fy_label' => "ALTER TABLE `{$table}` ADD COLUMN `fy_label` VARCHAR(10) NOT NULL DEFAULT ''",
			'pr_seq' => "ALTER TABLE `{$table}` ADD COLUMN `pr_seq` INT UNSIGNED NOT NULL DEFAULT 1",
			'company_id' => "ALTER TABLE `{$table}` ADD COLUMN `company_id` INT UNSIGNED NOT NULL DEFAULT 0",
			'warehouse_id' => "ALTER TABLE `{$table}` ADD COLUMN `warehouse_id` INT UNSIGNED NOT NULL DEFAULT 0",
			'purchase_vendor_id' => "ALTER TABLE `{$table}` ADD COLUMN `purchase_vendor_id` INT UNSIGNED NOT NULL DEFAULT 0",
			'invoice_no' => "ALTER TABLE `{$table}` ADD COLUMN `invoice_no` VARCHAR(100) DEFAULT NULL",
			'received_date' => "ALTER TABLE `{$table}` ADD COLUMN `received_date` DATE NULL DEFAULT NULL",
			'transport_percent' => "ALTER TABLE `{$table}` ADD COLUMN `transport_percent` DECIMAL(10,2) NOT NULL DEFAULT 0.00",
			'transport_amount' => "ALTER TABLE `{$table}` ADD COLUMN `transport_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'items_total' => "ALTER TABLE `{$table}` ADD COLUMN `items_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'grand_total' => "ALTER TABLE `{$table}` ADD COLUMN `grand_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
			'notes' => "ALTER TABLE `{$table}` ADD COLUMN `notes` TEXT DEFAULT NULL",
			'status' => "ALTER TABLE `{$table}` ADD COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'posted'",
			'invoice_pdf_path' => "ALTER TABLE `{$table}` ADD COLUMN `invoice_pdf_path` VARCHAR(500) DEFAULT NULL",
			'deleted_at' => "ALTER TABLE `{$table}` ADD COLUMN `deleted_at` DATETIME NULL DEFAULT NULL"
		));

		if (!$this->db->table_exists($table)) {
			return;
		}

		// Backfill from legacy column names when present.
		if ($this->db->field_exists('receipt_date', $table) && $this->db->field_exists('received_date', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `received_date` = `receipt_date`
				 WHERE `received_date` IS NULL AND `receipt_date` IS NOT NULL"
			);
		}
		if ($this->db->field_exists('received_date', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `received_date` = CURDATE() WHERE `received_date` IS NULL"
			);
		}
		if ($this->db->field_exists('receipt_number', $table) && $this->db->field_exists('pr_no', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `pr_no` = `receipt_number`
				 WHERE (`pr_no` IS NULL OR `pr_no` = '') AND `receipt_number` IS NOT NULL AND `receipt_number` <> ''"
			);
			// Keep legacy receipt_number in sync so uniq_receipt_number does not collide on ''.
			$this->db->query(
				"UPDATE `{$table}` SET `receipt_number` = `pr_no`
				 WHERE (`receipt_number` IS NULL OR `receipt_number` = '') AND `pr_no` IS NOT NULL AND `pr_no` <> ''"
			);
		}
		if ($this->db->field_exists('remarks', $table) && $this->db->field_exists('notes', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `notes` = `remarks`
				 WHERE (`notes` IS NULL OR `notes` = '') AND `remarks` IS NOT NULL AND `remarks` <> ''"
			);
		}

		// Legacy unique (vendor_id, receipt_number) breaks inserts when receipt_number defaults to ''.
		try {
			$idx = $this->db->query("SHOW INDEX FROM `{$table}` WHERE Key_name = 'uniq_receipt_number'");
			if ($idx && $idx->num_rows() > 0) {
				$this->db->query("ALTER TABLE `{$table}` DROP INDEX `uniq_receipt_number`");
			}
		} catch (Exception $e) {
			log_message('error', 'ensureReceiptExtraColumns drop uniq_receipt_number: ' . $e->getMessage());
		}

		// Prefer current unique key on pr_no.
		try {
			$idx = $this->db->query("SHOW INDEX FROM `{$table}` WHERE Key_name = 'uniq_pr_no_vendor'");
			if ((!$idx || $idx->num_rows() === 0) && $this->db->field_exists('pr_no', $table) && $this->db->field_exists('vendor_id', $table)) {
				$this->db->query("ALTER TABLE `{$table}` ADD UNIQUE KEY `uniq_pr_no_vendor` (`vendor_id`, `pr_no`)");
			}
		} catch (Exception $e) {
			log_message('error', 'ensureReceiptExtraColumns add uniq_pr_no_vendor: ' . $e->getMessage());
		}
	}

	/**
	 * Upgrade legacy erp_purchase_receipt_items to current PR item schema.
	 */
	protected function ensureReceiptItemExtraColumns()
	{
		$table = 'erp_purchase_receipt_items';
		$this->ensureMissingColumns($table, array(
			'po_item_id' => "ALTER TABLE `{$table}` ADD COLUMN `po_item_id` INT UNSIGNED NOT NULL DEFAULT 0",
			'product_id' => "ALTER TABLE `{$table}` ADD COLUMN `product_id` INT UNSIGNED DEFAULT NULL",
			'product_type' => "ALTER TABLE `{$table}` ADD COLUMN `product_type` VARCHAR(50) DEFAULT NULL",
			'product_name' => "ALTER TABLE `{$table}` ADD COLUMN `product_name` VARCHAR(500) NOT NULL DEFAULT ''",
			'ordered_qty' => "ALTER TABLE `{$table}` ADD COLUMN `ordered_qty` DECIMAL(14,3) NOT NULL DEFAULT 0.000",
			'receive_qty' => "ALTER TABLE `{$table}` ADD COLUMN `receive_qty` DECIMAL(14,3) NOT NULL DEFAULT 0.000",
			'rate' => "ALTER TABLE `{$table}` ADD COLUMN `rate` DECIMAL(14,2) NOT NULL DEFAULT 0.00"
		));

		if (!$this->db->table_exists($table)) {
			return;
		}

		if ($this->db->field_exists('item_ref_id', $table) && $this->db->field_exists('product_id', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `product_id` = `item_ref_id`
				 WHERE `product_id` IS NULL AND `item_ref_id` IS NOT NULL"
			);
		}
		if ($this->db->field_exists('item_type', $table) && $this->db->field_exists('product_type', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `product_type` = `item_type`
				 WHERE (`product_type` IS NULL OR `product_type` = '') AND `item_type` IS NOT NULL AND `item_type` <> ''"
			);
		}
		if ($this->db->field_exists('item_name', $table) && $this->db->field_exists('product_name', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `product_name` = `item_name`
				 WHERE (`product_name` IS NULL OR `product_name` = '') AND `item_name` IS NOT NULL AND `item_name` <> ''"
			);
		}
		if ($this->db->field_exists('qty_received', $table) && $this->db->field_exists('receive_qty', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `receive_qty` = `qty_received`
				 WHERE (`receive_qty` IS NULL OR `receive_qty` = 0) AND `qty_received` IS NOT NULL AND `qty_received` <> 0"
			);
		}
		if ($this->db->field_exists('unit_price', $table) && $this->db->field_exists('rate', $table)) {
			$this->db->query(
				"UPDATE `{$table}` SET `rate` = `unit_price`
				 WHERE (`rate` IS NULL OR `rate` = 0) AND `unit_price` IS NOT NULL AND `unit_price` <> 0"
			);
		}
	}

	/* ---------- Fiscal year / PO number ---------- */

	public function get_fy_label($date = NULL)
	{
		$ts = $date ? strtotime($date) : time();
		if ($ts === FALSE) {
			$ts = time();
		}
		$y = (int)date('Y', $ts);
		$m = (int)date('n', $ts);
		if ($m >= 4) {
			$start = $y;
			$end = $y + 1;
		} else {
			$start = $y - 1;
			$end = $y;
		}
		return substr((string)$start, -2) . '-' . substr((string)$end, -2);
	}

	public function suggest_po_no($owner_vendor_id, $date = NULL)
	{
		$fy = $this->get_fy_label($date);
		$this->db->select_max('po_seq', 'max_seq');
		$this->db->from('erp_purchase_orders');
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		$this->db->where('fy_label', $fy);
		$row = $this->db->get()->row_array();
		$next = (isset($row['max_seq']) && (int)$row['max_seq'] > 0) ? ((int)$row['max_seq'] + 1) : 1;
		$po_no = 'PO-' . str_pad((string)$next, 4, '0', STR_PAD_LEFT) . '/' . $fy;
		return array(
			'po_no' => $po_no,
			'fy_label' => $fy,
			'po_seq' => $next
		);
	}

	public function suggest_pr_no($owner_vendor_id, $date = NULL)
	{
		$fy = $this->get_fy_label($date);
		$this->db->select_max('pr_seq', 'max_seq');
		$this->db->from('erp_purchase_receipts');
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		$this->db->where('fy_label', $fy);
		$row = $this->db->get()->row_array();
		$next = (isset($row['max_seq']) && (int)$row['max_seq'] > 0) ? ((int)$row['max_seq'] + 1) : 1;
		$pr_no = 'PR-' . str_pad((string)$next, 4, '0', STR_PAD_LEFT) . '/' . $fy;
		return array(
			'pr_no' => $pr_no,
			'fy_label' => $fy,
			'pr_seq' => $next
		);
	}

	/* ---------- Activity log ---------- */

	public function log_activity($owner_vendor_id, $data)
	{
		$row = array(
			'vendor_id' => (int)$owner_vendor_id,
			'entity_type' => isset($data['entity_type']) ? (string)$data['entity_type'] : '',
			'entity_id' => isset($data['entity_id']) ? (int)$data['entity_id'] : NULL,
			'entity_label' => isset($data['entity_label']) ? $data['entity_label'] : NULL,
			'action' => isset($data['action']) ? (string)$data['action'] : '',
			'action_label' => isset($data['action_label']) ? $data['action_label'] : NULL,
			'actor_id' => isset($data['actor_id']) ? (int)$data['actor_id'] : NULL,
			'actor_name' => isset($data['actor_name']) ? $data['actor_name'] : NULL,
			'meta_json' => NULL,
			'ip_address' => isset($data['ip_address']) ? $data['ip_address'] : NULL,
			'created_at' => date('Y-m-d H:i:s')
		);
		if (isset($data['meta_json'])) {
			$row['meta_json'] = is_string($data['meta_json']) ? $data['meta_json'] : json_encode($data['meta_json']);
		} elseif (isset($data['meta'])) {
			$row['meta_json'] = is_string($data['meta']) ? $data['meta'] : json_encode($data['meta']);
		}
		if ($row['entity_type'] === '' || $row['action'] === '') {
			return FALSE;
		}
		return (bool)$this->db->insert('erp_purchase_activity_log', $row);
	}

	private function apply_activity_log_filters($owner_vendor_id, $filters = array())
	{
		$this->db->from('erp_purchase_activity_log');
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		if (!empty($filters['search'])) {
			$q = trim((string)$filters['search']);
			$this->db->group_start();
			$this->db->like('entity_label', $q);
			$this->db->or_like('action_label', $q);
			$this->db->or_like('action', $q);
			$this->db->or_like('actor_name', $q);
			$this->db->or_like('entity_type', $q);
			$this->db->or_like('meta_json', $q);
			$this->db->group_end();
		}
		if (!empty($filters['entity_type'])) {
			$this->db->where('entity_type', (string)$filters['entity_type']);
		}
		if (!empty($filters['action'])) {
			$this->db->where('action', (string)$filters['action']);
		}
		if (!empty($filters['date_from'])) {
			$this->db->where('DATE(created_at) >=', (string)$filters['date_from']);
		}
		if (!empty($filters['date_to'])) {
			$this->db->where('DATE(created_at) <=', (string)$filters['date_to']);
		}
	}

	public function count_activity_logs($owner_vendor_id, $filters = array())
	{
		$this->apply_activity_log_filters($owner_vendor_id, $filters);
		return (int)$this->db->count_all_results();
	}

	public function get_activity_log_entity_types($owner_vendor_id)
	{
		$this->db->distinct();
		$this->db->select('entity_type');
		$this->db->from('erp_purchase_activity_log');
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		$this->db->where('entity_type IS NOT NULL', NULL, FALSE);
		$this->db->where('entity_type !=', '');
		$this->db->order_by('entity_type', 'ASC');
		$rows = $this->db->get()->result_array();
		$out = array();
		foreach ($rows as $r) {
			$out[] = (string)$r['entity_type'];
		}
		return $out;
	}

	public function get_entity_activity_logs($owner_vendor_id, $entity_type, $entity_id, $limit = 40)
	{
		$this->db->from('erp_purchase_activity_log');
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		$this->db->where('entity_type', (string)$entity_type);
		$this->db->where('entity_id', (int)$entity_id);
		$this->db->order_by('id', 'DESC');
		$this->db->limit(max(1, (int)$limit));
		return $this->db->get()->result_array();
	}

	public function count_po_receipts($po_id, $owner_vendor_id)
	{
		$this->db->from('erp_purchase_receipts');
		$this->db->where('po_id', (int)$po_id);
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		if ($this->db->field_exists('deleted_at', 'erp_purchase_receipts')) {
			$this->db->where('deleted_at IS NULL', NULL, FALSE);
		}
		return (int)$this->db->count_all_results();
	}

	public function get_activity_logs($owner_vendor_id, $limit = 100, $filters = array(), $offset = 0)
	{
		// Back-compat: second arg was limit only
		if (is_array($limit)) {
			$filters = $limit;
			$limit = 0;
			$offset = 0;
		}
		$this->apply_activity_log_filters($owner_vendor_id, $filters);
		$this->db->order_by('id', 'DESC');
		if ((int)$limit > 0) {
			$this->db->limit((int)$limit, (int)$offset);
		}
		return $this->db->get()->result_array();
	}

	/* ---------- Vendors ---------- */

	private function apply_vendor_filters($owner_vendor_id, $filters = array())
	{
		$this->db->from('erp_purchase_vendors pv');
		$this->db->join('states s', 's.id = pv.state_id', 'left');
		$this->db->join('cities c', 'c.id = pv.city_id', 'left');
		$this->db->where('pv.vendor_id', (int)$owner_vendor_id);
		if (!empty($filters['search'])) {
			$q = trim((string)$filters['search']);
			$this->db->group_start();
			$this->db->like('pv.vendor_name', $q);
			$this->db->or_like('pv.contact_person_name', $q);
			$this->db->or_like('pv.contact_person_number', $q);
			$this->db->or_like('pv.email', $q);
			$this->db->or_like('pv.gst_no', $q);
			$this->db->or_like('c.name', $q);
			$this->db->group_end();
		}
		if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null) {
			$this->db->where('pv.status', (int)$filters['status']);
		}
	}

	public function count_vendors($owner_vendor_id, $filters = array())
	{
		$this->apply_vendor_filters($owner_vendor_id, $filters);
		return (int)$this->db->count_all_results();
	}

	public function get_vendors($owner_vendor_id, $filters = array(), $limit = 0, $offset = 0)
	{
		$this->db->select('pv.*, s.name AS state_name, c.name AS city_name');
		$this->apply_vendor_filters($owner_vendor_id, $filters);
		$this->db->order_by('pv.id', 'DESC');
		if ((int)$limit > 0) {
			$this->db->limit((int)$limit, (int)$offset);
		}
		return $this->db->get()->result_array();
	}

	public function get_vendor($id, $owner_vendor_id)
	{
		$this->db->where('id', (int)$id);
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		$row = $this->db->get('erp_purchase_vendors')->row_array();
		return $row ? $row : NULL;
	}

	public function add_vendor($data)
	{
		$this->db->insert('erp_purchase_vendors', $data);
		return $this->db->insert_id();
	}

	public function update_vendor($id, $data, $owner_vendor_id)
	{
		$this->db->where('id', (int)$id);
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		return $this->db->update('erp_purchase_vendors', $data);
	}

	public function delete_vendor($id, $owner_vendor_id)
	{
		$this->db->where('id', (int)$id);
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		return $this->db->delete('erp_purchase_vendors');
	}

	/* ---------- Companies ---------- */

	private function apply_company_filters($owner_vendor_id, $filters = array(), $active_only = FALSE)
	{
		$this->db->from('erp_purchase_companies pc');
		$this->db->join('states s', 's.id = pc.state_id', 'left');
		$this->db->join('cities c', 'c.id = pc.city_id', 'left');
		$this->db->where('pc.vendor_id', (int)$owner_vendor_id);
		if ($active_only) {
			$this->db->where('pc.status', 1);
		} elseif (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null) {
			$this->db->where('pc.status', (int)$filters['status']);
		}
		if (!empty($filters['search'])) {
			$q = trim((string)$filters['search']);
			$this->db->group_start();
			$this->db->like('pc.company_name', $q);
			$this->db->or_like('pc.contact_person_name', $q);
			$this->db->or_like('pc.contact_person_number', $q);
			$this->db->or_like('pc.email', $q);
			$this->db->or_like('pc.gst_no', $q);
			$this->db->or_like('c.name', $q);
			$this->db->group_end();
		}
	}

	public function count_companies($owner_vendor_id, $filters = array())
	{
		$this->apply_company_filters($owner_vendor_id, $filters, FALSE);
		return (int)$this->db->count_all_results();
	}

	public function get_companies($owner_vendor_id, $active_only = FALSE, $filters = array(), $limit = 0, $offset = 0)
	{
		// Back-compat: second arg was boolean $active_only
		if (is_array($active_only)) {
			$filters = $active_only;
			$active_only = FALSE;
			$limit = isset($filters['_limit']) ? (int)$filters['_limit'] : $limit;
			$offset = isset($filters['_offset']) ? (int)$filters['_offset'] : $offset;
		}
		$this->db->select('pc.*, s.name AS state_name, c.name AS city_name');
		$this->apply_company_filters($owner_vendor_id, $filters, $active_only);
		$this->db->order_by('pc.id', 'DESC');
		if ((int)$limit > 0) {
			$this->db->limit((int)$limit, (int)$offset);
		}
		return $this->db->get()->result_array();
	}

	public function get_company($id, $owner_vendor_id)
	{
		$this->db->where('id', (int)$id);
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		$row = $this->db->get('erp_purchase_companies')->row_array();
		return $row ? $row : NULL;
	}

	public function add_company($data)
	{
		$this->db->insert('erp_purchase_companies', $data);
		return $this->db->insert_id();
	}

	public function update_company($id, $data, $owner_vendor_id)
	{
		$this->db->where('id', (int)$id);
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		return $this->db->update('erp_purchase_companies', $data);
	}

	public function delete_company($id, $owner_vendor_id)
	{
		$this->db->where('company_id', (int)$id)->delete('erp_purchase_warehouse_companies');
		$this->db->where('id', (int)$id);
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		return $this->db->delete('erp_purchase_companies');
	}

	/* ---------- Warehouses ---------- */

	private function apply_warehouse_filters($owner_vendor_id, $filters = array())
	{
		$this->db->from('erp_purchase_warehouses pw');
		$this->db->join('states s', 's.id = pw.state_id', 'left');
		$this->db->join('cities c', 'c.id = pw.city_id', 'left');
		$this->db->where('pw.vendor_id', (int)$owner_vendor_id);
		if (!empty($filters['search'])) {
			$q = trim((string)$filters['search']);
			$this->db->group_start();
			$this->db->like('pw.warehouse_name', $q);
			$this->db->or_like('pw.pincode', $q);
			$this->db->or_like('c.name', $q);
			$this->db->group_end();
		}
		if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null) {
			$this->db->where('pw.status', (int)$filters['status']);
		}
		if (!empty($filters['company_id'])) {
			$this->db->join('erp_purchase_warehouse_companies wcmf', 'wcmf.warehouse_id = pw.id', 'inner');
			$this->db->where('wcmf.company_id', (int)$filters['company_id']);
		}
	}

	public function count_warehouses($owner_vendor_id, $filters = array())
	{
		$this->apply_warehouse_filters($owner_vendor_id, $filters);
		return (int)$this->db->count_all_results();
	}

	public function get_warehouses($owner_vendor_id, $filters = array(), $limit = 0, $offset = 0)
	{
		$this->ensureTables();
		$has_school_col = $this->db->field_exists('school_id', 'erp_purchase_warehouses');
		$this->db->select('pw.*, s.name AS state_name, c.name AS city_name' . ($has_school_col ? ', sch.school_name' : ', NULL AS school_name'), false);
		$this->apply_warehouse_filters($owner_vendor_id, $filters);
		if ($has_school_col) {
			$this->db->join('erp_schools sch', 'sch.id = pw.school_id', 'left');
		}
		$this->db->order_by('pw.id', 'DESC');
		if ((int)$limit > 0) {
			$this->db->limit((int)$limit, (int)$offset);
		}
		$rows = $this->db->get()->result_array();

		foreach ($rows as &$row) {
			$row['company_ids'] = $this->get_warehouse_company_ids((int)$row['id']);
			$row['company_names'] = $this->get_warehouse_company_names((int)$row['id']);
			$row['staff_ids'] = $this->get_warehouse_staff_ids((int)$row['id']);
		}
		unset($row);
		return $rows;
	}

	public function get_warehouse($id, $owner_vendor_id)
	{
		$this->ensureTables();
		$has_school_col = $this->db->field_exists('school_id', 'erp_purchase_warehouses');
		$this->db->select('pw.*' . ($has_school_col ? ', sch.school_name' : ', NULL AS school_name'), false);
		$this->db->from('erp_purchase_warehouses pw');
		if ($has_school_col) {
			$this->db->join('erp_schools sch', 'sch.id = pw.school_id', 'left');
		}
		$this->db->where('pw.id', (int)$id);
		$this->db->where('pw.vendor_id', (int)$owner_vendor_id);
		$row = $this->db->get()->row_array();
		if (!$row) {
			return NULL;
		}
		$row['company_ids'] = $this->get_warehouse_company_ids((int)$row['id']);
		$row['staff_ids'] = $this->get_warehouse_staff_ids((int)$row['id']);
		return $row;
	}

	/**
	 * Staff assigned to a warehouse/stall (via vendor_staff_warehouses).
	 *
	 * @param int $warehouse_id
	 * @return array
	 */
	public function get_warehouse_staff_ids($warehouse_id)
	{
		$warehouse_id = (int) $warehouse_id;
		if ($warehouse_id <= 0 || !$this->db->table_exists('vendor_staff_warehouses')) {
			return array();
		}
		$rows = $this->db->select('staff_id')
			->from('vendor_staff_warehouses')
			->where('warehouse_id', $warehouse_id)
			->get()
			->result_array();
		$ids = array();
		foreach ($rows as $r) {
			$ids[] = (int) $r['staff_id'];
		}
		return $ids;
	}

	/**
	 * Replace staff links for one warehouse (stall assignment). Does not alter other warehouses.
	 *
	 * @param int $warehouse_id
	 * @param array $staff_ids
	 * @return void
	 */
	public function ensure_stall_schools_table()
	{
		if (!$this->db->table_exists('erp_stall_schools')) {
			$this->db->query("CREATE TABLE IF NOT EXISTS `erp_stall_schools` (
				`id` int(11) unsigned NOT NULL AUTO_INCREMENT,
				`stall_id` int(10) unsigned NOT NULL,
				`school_id` int(11) unsigned NOT NULL,
				`created_at` timestamp NOT NULL DEFAULT current_timestamp(),
				PRIMARY KEY (`id`),
				UNIQUE KEY `uq_stall_school` (`stall_id`,`school_id`),
				KEY `idx_stall_id` (`stall_id`),
				KEY `idx_school_id` (`school_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
		}
	}

	public function get_stall_school_ids($warehouse_id)
	{
		$warehouse_id = (int) $warehouse_id;
		if ($warehouse_id <= 0) return array();
		$this->ensure_stall_schools_table();
		$rows = $this->db->select('school_id')
			->from('erp_stall_schools')
			->where('stall_id', $warehouse_id)
			->get()
			->result_array();
		$ids = array();
		foreach ($rows as $r) {
			if (!empty($r['school_id'])) $ids[] = (int)$r['school_id'];
		}
		if (empty($ids) && $this->db->table_exists('erp_purchase_warehouses')) {
			$w = $this->db->select('school_id')->where('id', $warehouse_id)->limit(1)->get('erp_purchase_warehouses')->row_array();
			if (!empty($w['school_id'])) {
				$ids[] = (int)$w['school_id'];
			}
		}
		return array_values(array_unique($ids));
	}

	public function sync_stall_schools($warehouse_id, $school_ids = array())
	{
		$warehouse_id = (int) $warehouse_id;
		if ($warehouse_id <= 0) return;
		$this->ensure_stall_schools_table();
		$this->db->where('stall_id', $warehouse_id)->delete('erp_stall_schools');
		$clean = array();
		if (is_array($school_ids)) {
			foreach ($school_ids as $sid) {
				$sid = (int)$sid;
				if ($sid > 0 && !in_array($sid, $clean, true)) {
					$clean[] = $sid;
					$this->db->insert('erp_stall_schools', array(
						'stall_id' => $warehouse_id,
						'school_id' => $sid,
					));
				}
			}
		}
		if ($this->db->table_exists('erp_purchase_warehouses') && $this->db->field_exists('school_id', 'erp_purchase_warehouses')) {
			$this->db->where('id', $warehouse_id)->update('erp_purchase_warehouses', array(
				'school_id' => !empty($clean) ? $clean[0] : NULL
			));
		}
	}

	public function sync_warehouse_staff($warehouse_id, $staff_ids = array())
	{
		$warehouse_id = (int) $warehouse_id;
		if ($warehouse_id <= 0 || !$this->db->table_exists('vendor_staff_warehouses')) {
			return;
		}

		$this->db->where('warehouse_id', $warehouse_id)->delete('vendor_staff_warehouses');
		if (!is_array($staff_ids)) {
			return;
		}

		$seen = array();
		foreach ($staff_ids as $sid) {
			$sid = (int) $sid;
			if ($sid <= 0 || isset($seen[$sid])) {
				continue;
			}
			$seen[$sid] = TRUE;
			$this->db->insert('vendor_staff_warehouses', array(
				'staff_id' => $sid,
				'warehouse_id' => $warehouse_id,
			));
		}
	}

	public function get_warehouse_company_ids($warehouse_id)
	{
		$rows = $this->db->select('company_id')->from('erp_purchase_warehouse_companies')->where('warehouse_id', (int)$warehouse_id)->get()->result_array();
		$ids = array();
		foreach ($rows as $r) {
			$ids[] = (int)$r['company_id'];
		}
		return $ids;
	}

	public function get_warehouse_company_names($warehouse_id)
	{
		$this->db->select('pc.company_name');
		$this->db->from('erp_purchase_warehouse_companies wcm');
		$this->db->join('erp_purchase_companies pc', 'pc.id = wcm.company_id', 'inner');
		$this->db->where('wcm.warehouse_id', (int)$warehouse_id);
		$this->db->order_by('pc.company_name', 'ASC');
		$rows = $this->db->get()->result_array();
		$names = array();
		foreach ($rows as $r) {
			$names[] = $r['company_name'];
		}
		return $names;
	}

	public function add_warehouse($data, $company_ids = array(), $staff_ids = array())
	{
		$this->db->trans_begin();
		$this->db->insert('erp_purchase_warehouses', $data);
		$warehouse_id = (int)$this->db->insert_id();
		$this->sync_warehouse_companies($warehouse_id, $company_ids);
		if (!empty($data['is_stall'])) {
			$this->sync_warehouse_staff($warehouse_id, $staff_ids);
		} else {
			$this->sync_warehouse_staff($warehouse_id, array());
		}
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return 0;
		}
		$this->db->trans_commit();
		return $warehouse_id;
	}

	public function update_warehouse($id, $data, $owner_vendor_id, $company_ids = array(), $staff_ids = array())
	{
		$this->db->trans_begin();
		$this->db->where('id', (int)$id);
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		$this->db->update('erp_purchase_warehouses', $data);
		$this->sync_warehouse_companies((int)$id, $company_ids);
		if (!empty($data['is_stall'])) {
			$this->sync_warehouse_staff((int)$id, $staff_ids);
		} else {
			$this->sync_warehouse_staff((int)$id, array());
		}
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		}
		$this->db->trans_commit();
		return TRUE;
	}

	public function sync_warehouse_companies($warehouse_id, $company_ids = array())
	{
		$this->db->where('warehouse_id', (int)$warehouse_id)->delete('erp_purchase_warehouse_companies');
		if (!is_array($company_ids)) {
			return;
		}
		$seen = array();
		foreach ($company_ids as $cid) {
			$cid = (int)$cid;
			if ($cid <= 0 || isset($seen[$cid])) {
				continue;
			}
			$seen[$cid] = TRUE;
			$this->db->insert('erp_purchase_warehouse_companies', array(
				'warehouse_id' => (int)$warehouse_id,
				'company_id' => $cid
			));
		}
	}

	public function delete_warehouse($id, $owner_vendor_id)
	{
		$this->db->where('warehouse_id', (int)$id)->delete('erp_purchase_warehouse_companies');
		if ($this->db->table_exists('vendor_staff_warehouses')) {
			$this->db->where('warehouse_id', (int)$id)->delete('vendor_staff_warehouses');
		}
		$this->db->where('id', (int)$id);
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		return $this->db->delete('erp_purchase_warehouses');
	}

	public function get_warehouses_for_company($owner_vendor_id, $company_id)
	{
		$this->db->select('pw.id, pw.warehouse_name');
		$this->db->from('erp_purchase_warehouses pw');
		$this->db->join('erp_purchase_warehouse_companies wcm', 'wcm.warehouse_id = pw.id', 'inner');
		$this->db->where('pw.vendor_id', (int)$owner_vendor_id);
		$this->db->where('pw.status', 1);
		$this->db->where('wcm.company_id', (int)$company_id);
		$this->db->order_by('pw.warehouse_name', 'ASC');
		return $this->db->get()->result_array();
	}

	/* ---------- Purchase Orders ---------- */

	private function apply_purchase_order_filters($owner_vendor_id, $filters = array())
	{
		$this->db->from('erp_purchase_orders po');
		$this->db->join('erp_purchase_companies pc', 'pc.id = po.company_id', 'left');
		$this->db->join('erp_purchase_warehouses pw', 'pw.id = po.warehouse_id', 'left');
		$this->db->join('erp_purchase_vendors pv', 'pv.id = po.purchase_vendor_id', 'left');
		$this->db->where('po.vendor_id', (int)$owner_vendor_id);
		$include_deleted = !empty($filters['include_deleted']);
		if (!$include_deleted && $this->db->field_exists('deleted_at', 'erp_purchase_orders')) {
			$this->db->where('po.deleted_at IS NULL', NULL, FALSE);
		}
		if (!empty($filters['search'])) {
			$q = trim((string)$filters['search']);
			$this->db->group_start();
			$this->db->like('po.po_no', $q);
			$this->db->or_like('pc.company_name', $q);
			$this->db->or_like('pw.warehouse_name', $q);
			$this->db->or_like('pv.vendor_name', $q);
			$this->db->group_end();
		}
		if (!empty($filters['status'])) {
			$this->db->where('po.status', (string)$filters['status']);
		}
		if (!empty($filters['company_id'])) {
			$this->db->where('po.company_id', (int)$filters['company_id']);
		}
		if (!empty($filters['warehouse_id'])) {
			$this->db->where('po.warehouse_id', (int)$filters['warehouse_id']);
		}
		if (!empty($filters['purchase_vendor_id'])) {
			$this->db->where('po.purchase_vendor_id', (int)$filters['purchase_vendor_id']);
		}
		if (!empty($filters['date_from'])) {
			$this->db->where('po.po_date >=', (string)$filters['date_from']);
		}
		if (!empty($filters['date_to'])) {
			$this->db->where('po.po_date <=', (string)$filters['date_to']);
		}
	}

	public function count_purchase_orders($owner_vendor_id, $filters = array())
	{
		$this->apply_purchase_order_filters($owner_vendor_id, $filters);
		return (int)$this->db->count_all_results();
	}

	public function get_purchase_orders($owner_vendor_id, $filters = array(), $limit = 0, $offset = 0)
	{
		$this->db->select('po.*, pc.company_name, pw.warehouse_name, pv.vendor_name AS supplier_name');
		$this->apply_purchase_order_filters($owner_vendor_id, $filters);
		$this->db->order_by('po.id', 'DESC');
		if ((int)$limit > 0) {
			$this->db->limit((int)$limit, (int)$offset);
		}
		return $this->db->get()->result_array();
	}

	public function get_purchase_order($id, $owner_vendor_id)
	{
		$this->db->where('id', (int)$id);
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		$row = $this->db->get('erp_purchase_orders')->row_array();
		if (!$row) {
			return NULL;
		}
		if (!empty($row['deleted_at'])) {
			return NULL;
		}
		$row['items'] = $this->get_purchase_order_items_with_receive((int)$row['id']);
		return $row;
	}

	/**
	 * Pending/draft POs eligible to merge (not soft-deleted, no receipts yet).
	 */
	public function get_mergeable_purchase_orders($owner_vendor_id, $limit = 200)
	{
		$owner_vendor_id = (int)$owner_vendor_id;
		if ($owner_vendor_id <= 0) {
			return array();
		}
		$this->ensureTables();
		$this->db->select('po.id, po.po_no, po.po_date, po.status, po.grand_total, pc.company_name, pw.warehouse_name, pv.vendor_name AS supplier_name');
		$this->db->from('erp_purchase_orders po');
		$this->db->join('erp_purchase_companies pc', 'pc.id = po.company_id', 'left');
		$this->db->join('erp_purchase_warehouses pw', 'pw.id = po.warehouse_id', 'left');
		$this->db->join('erp_purchase_vendors pv', 'pv.id = po.purchase_vendor_id', 'left');
		$this->db->where('po.vendor_id', $owner_vendor_id);
		if ($this->db->field_exists('deleted_at', 'erp_purchase_orders')) {
			$this->db->where('po.deleted_at IS NULL', NULL, FALSE);
		}
		$this->db->where_in('po.status', array('pending', 'draft'));
		$this->db->order_by('po.id', 'DESC');
		$this->db->limit(max(1, min(500, (int)$limit)));
		$rows = $this->db->get()->result_array();
		$out = array();
		foreach ($rows as $row) {
			$recv = $this->get_received_qty_map((int)$row['id']);
			$any = FALSE;
			foreach ($recv as $q) {
				if ((float)$q > 0.0001) {
					$any = TRUE;
					break;
				}
			}
			if ($any) {
				continue;
			}
			$out[] = $row;
		}
		return $out;
	}

	/**
	 * Load + combine line items from multiple POs for the add form.
	 * Same product + same school rows are summed; different schools stay as separate lines.
	 *
	 * @param	int		$owner_vendor_id
	 * @param	array	$po_ids
	 * @return	array{status:string,message?:string,pos?:array,lines?:array,source_labels?:array}
	 */
	public function build_merge_prefill($owner_vendor_id, array $po_ids)
	{
		$owner_vendor_id = (int)$owner_vendor_id;
		$ids = array();
		foreach ($po_ids as $id) {
			$id = (int)$id;
			if ($id > 0) {
				$ids[$id] = $id;
			}
		}
		$ids = array_values($ids);
		if (count($ids) < 2) {
			return array('status' => 'error', 'message' => 'Select at least two purchase orders to merge.');
		}

		$pos = array();
		$combined = array();
		foreach ($ids as $po_id) {
			$po = $this->get_purchase_order($po_id, $owner_vendor_id);
			if (!$po) {
				return array('status' => 'error', 'message' => 'Purchase order #' . $po_id . ' was not found.');
			}
			if (!empty($po['deleted_at'])) {
				return array('status' => 'error', 'message' => $po['po_no'] . ' is already merged/deleted.');
			}
			$st = strtolower(trim((string)$po['status']));
			if (!in_array($st, array('pending', 'draft'), TRUE)) {
				return array('status' => 'error', 'message' => $po['po_no'] . ' cannot be merged (status: ' . $po['status'] . '). Only pending POs without receipts can be merged.');
			}
			foreach ((array)$po['items'] as $item) {
				if ((float)(isset($item['qty_received']) ? $item['qty_received'] : 0) > 0.0001) {
					return array('status' => 'error', 'message' => $po['po_no'] . ' has received quantities and cannot be merged.');
				}
			}
			$pos[] = array(
				'id' => (int)$po['id'],
				'po_no' => (string)$po['po_no'],
				'po_date' => isset($po['po_date']) ? (string)$po['po_date'] : '',
				'status' => (string)$po['status'],
				'grand_total' => (float)$po['grand_total']
			);
			foreach ((array)$po['items'] as $item) {
				$pid = isset($item['product_id']) ? (int)$item['product_id'] : 0;
				$name = isset($item['product_name']) ? trim((string)$item['product_name']) : '';
				if ($name === '') {
					continue;
				}
				$school_id = isset($item['school_id']) ? (int)$item['school_id'] : 0;
				$school_name = isset($item['school_name']) ? trim((string)$item['school_name']) : '';
				$key = ($pid > 0 ? ('p:' . $pid) : ('n:' . strtolower($name) . '|' . strtolower((string)(isset($item['product_type']) ? $item['product_type'] : ''))))
					. '|s:' . $school_id;
				$qty = (float)$item['qty'];
				$rate = (float)$item['rate'];
				$gst = (float)$item['gst_percent'];
				$disc = isset($item['discount']) ? (float)$item['discount'] : 0.0;
				if (!isset($combined[$key])) {
					$combined[$key] = array(
						'id' => $pid > 0 ? $pid : '',
						'product_id' => $pid > 0 ? $pid : NULL,
						'product_name' => $name,
						'product_type' => isset($item['product_type']) ? (string)$item['product_type'] : '',
						'hsn' => isset($item['hsn']) ? (string)$item['hsn'] : '',
						'school_id' => $school_id > 0 ? $school_id : '',
						'school_name' => $school_name,
						'warehouse_id' => $this->po_line_warehouse_id($item, $po),
						'gst_percent' => $gst,
						'stock' => '',
						'qty' => $qty,
						'rate' => $rate > 0 ? $rate : '',
						'discount' => $disc
					);
				} else {
					$combined[$key]['qty'] = round((float)$combined[$key]['qty'] + $qty, 3);
					$combined[$key]['discount'] = round((float)$combined[$key]['discount'] + $disc, 2);
					if ($rate > 0 && (!isset($combined[$key]['rate']) || $combined[$key]['rate'] === '' || (float)$combined[$key]['rate'] <= 0)) {
						$combined[$key]['rate'] = $rate;
					} elseif ($rate > 0 && (float)$combined[$key]['rate'] > 0) {
						// Keep existing rate; quantities already summed.
					}
					if ($gst > 0 && (float)$combined[$key]['gst_percent'] <= 0) {
						$combined[$key]['gst_percent'] = $gst;
					}
					if ($school_name !== '' && empty($combined[$key]['school_name'])) {
						$combined[$key]['school_name'] = $school_name;
					}
				}
			}
		}

		$labels = array();
		foreach ($pos as $p) {
			$labels[] = $p['po_no'];
		}
		return array(
			'status' => 'success',
			'pos' => $pos,
			'lines' => array_values($combined),
			'source_labels' => $labels,
			'merge_po_ids' => $ids
		);
	}

	/**
	 * Soft-delete source POs after a successful merge into $into_po_id.
	 */
	public function soft_delete_merged_pos($owner_vendor_id, array $source_po_ids, $into_po_id, $into_po_no)
	{
		$this->ensureTables();
		$owner_vendor_id = (int)$owner_vendor_id;
		$into_po_id = (int)$into_po_id;
		$into_po_no = trim((string)$into_po_no);
		$now = date('Y-m-d H:i:s');
		$updated = 0;
		foreach ($source_po_ids as $sid) {
			$sid = (int)$sid;
			if ($sid <= 0 || $sid === $into_po_id) {
				continue;
			}
			$po = $this->db->where('id', $sid)->where('vendor_id', $owner_vendor_id)->get('erp_purchase_orders')->row_array();
			if (!$po || !empty($po['deleted_at'])) {
				continue;
			}
			$note = 'Merged into ' . ($into_po_no !== '' ? $into_po_no : ('PO#' . $into_po_id)) . ' on ' . $now;
			$upd = array(
				'status' => 'merged',
				'updated_at' => $now
			);
			if ($this->db->field_exists('deleted_at', 'erp_purchase_orders')) {
				$upd['deleted_at'] = $now;
			}
			if ($this->db->field_exists('merged_into_po_id', 'erp_purchase_orders')) {
				$upd['merged_into_po_id'] = $into_po_id;
			}
			if ($this->db->field_exists('merge_note', 'erp_purchase_orders')) {
				$upd['merge_note'] = $note;
			}
			$upd = $this->filter_row_to_table($upd, 'erp_purchase_orders');
			$this->db->where('id', $sid)->where('vendor_id', $owner_vendor_id)->update('erp_purchase_orders', $upd);
			$updated++;
		}
		return $updated;
	}

	/**
	 * Per-line delivery warehouse (NULL = the PO's main warehouse).
	 * Checked on use, not only in ensureTables(), because that check is cached per login session.
	 */
	public function ensure_po_item_warehouse_column()
	{
		static $done = FALSE;
		if ($done) {
			return;
		}
		$done = TRUE;
		$table = 'erp_purchase_order_items';
		if (!$this->db->table_exists($table) || $this->db->field_exists('warehouse_id', $table)) {
			return;
		}
		$this->db->query("ALTER TABLE `{$table}` ADD COLUMN `warehouse_id` INT UNSIGNED DEFAULT NULL AFTER `school_name`");
		$this->db->query("ALTER TABLE `{$table}` ADD KEY `idx_warehouse_id` (`warehouse_id`)");
		// list_fields() caches per request; without this the new column is filtered out of inserts.
		unset($this->db->data_cache['field_names'][$table]);
	}

	/**
	 * Warehouse a PO line is delivered to.
	 */
	public function po_line_warehouse_id($line, $po)
	{
		$wid = isset($line['warehouse_id']) ? (int)$line['warehouse_id'] : 0;
		return $wid > 0 ? $wid : (int)(isset($po['warehouse_id']) ? $po['warehouse_id'] : 0);
	}

	/**
	 * PO lines grouped by delivery warehouse, main warehouse first.
	 *
	 * @return array warehouse_id => list of lines
	 */
	public function group_po_lines_by_warehouse($po, $items)
	{
		$main = (int)(isset($po['warehouse_id']) ? $po['warehouse_id'] : 0);
		$groups = array();
		if ($main > 0) {
			$groups[$main] = array();
		}
		foreach ((array)$items as $line) {
			$groups[$this->po_line_warehouse_id($line, $po)][] = $line;
		}
		return array_filter($groups, function ($lines) {
			return !empty($lines);
		});
	}

	public function get_purchase_order_items($po_id)
	{
		$this->ensure_po_item_warehouse_column();
		$this->db->from('erp_purchase_order_items');
		$this->db->where('po_id', (int)$po_id);
		$this->db->order_by('line_no', 'ASC');
		$this->db->order_by('id', 'ASC');
		return $this->attach_item_school_names($this->db->get()->result_array());
	}

	/**
	 * Fill school_name from erp_schools when a line has school_id.
	 */
	public function attach_item_school_names($items)
	{
		if (!is_array($items) || empty($items)) {
			return is_array($items) ? $items : array();
		}
		$need = array();
		foreach ($items as $item) {
			$sid = isset($item['school_id']) ? (int)$item['school_id'] : 0;
			$name = isset($item['school_name']) ? trim((string)$item['school_name']) : '';
			if ($sid > 0 && $name === '') {
				$need[$sid] = $sid;
			}
		}
		$map = array();
		if (!empty($need) && $this->db->table_exists('erp_schools')) {
			$rows = $this->db->select('id, school_name')
				->from('erp_schools')
				->where_in('id', array_values($need))
				->get()
				->result_array();
			foreach ($rows as $row) {
				$map[(int)$row['id']] = trim((string)$row['school_name']);
			}
		}
		foreach ($items as &$item) {
			$sid = isset($item['school_id']) ? (int)$item['school_id'] : 0;
			$name = isset($item['school_name']) ? trim((string)$item['school_name']) : '';
			if ($name === '' && $sid > 0 && !empty($map[$sid])) {
				$name = $map[$sid];
			}
			$item['school_id'] = $sid > 0 ? $sid : NULL;
			$item['school_name'] = $name !== '' ? $name : NULL;
		}
		unset($item);
		return $items;
	}

	public function get_received_qty_map($po_id)
	{
		$map = array();
		if (!$this->db->table_exists('erp_purchase_receipt_items')) {
			return $map;
		}
		$this->db->select('pri.po_item_id, SUM(pri.receive_qty) AS qty_received');
		$this->db->from('erp_purchase_receipt_items pri');
		$this->db->join('erp_purchase_receipts pr', 'pr.id = pri.receipt_id', 'inner');
		$this->db->where('pr.po_id', (int)$po_id);
		if ($this->db->field_exists('deleted_at', 'erp_purchase_receipts')) {
			$this->db->where('pr.deleted_at IS NULL', NULL, FALSE);
		}
		$this->db->group_by('pri.po_item_id');
		foreach ($this->db->get()->result_array() as $r) {
			$map[(int)$r['po_item_id']] = (float)$r['qty_received'];
		}
		return $map;
	}

	public function get_purchase_order_items_with_receive($po_id)
	{
		$items = $this->get_purchase_order_items($po_id);
		$received = $this->get_received_qty_map($po_id);
		foreach ($items as &$item) {
			$ordered = (float)$item['qty'];
			$recv = isset($received[(int)$item['id']]) ? (float)$received[(int)$item['id']] : 0.0;
			$item['qty_received'] = $recv;
			$item['qty_pending'] = max(0, round($ordered - $recv, 3));
		}
		unset($item);
		return $items;
	}

	public function refresh_po_receive_status($po_id, $owner_vendor_id)
	{
		$items = $this->get_purchase_order_items_with_receive((int)$po_id);
		if (empty($items)) {
			return FALSE;
		}
		$any_received = FALSE;
		$all_done = TRUE;
		foreach ($items as $item) {
			if ((float)$item['qty_received'] > 0) {
				$any_received = TRUE;
			}
			if ((float)$item['qty_pending'] > 0.0001) {
				$all_done = FALSE;
			}
		}
		$status = 'pending';
		if ($all_done) {
			$status = 'received';
		} elseif ($any_received) {
			$status = 'partial';
		}
		$this->db->where('id', (int)$po_id);
		$this->db->where('vendor_id', (int)$owner_vendor_id);
		return $this->db->update('erp_purchase_orders', array('status' => $status));
	}

	/**
	 * Item discount reduces line basic. Order discount is applied on order basic,
	 * then each line taxable and GST are recalculated from the remaining taxable.
	 */
	public function price_po_lines(array $lines, $discount_amount)
	{
		$basic_total = 0.0;
		foreach ($lines as &$line) {
			$qty = isset($line['qty']) ? (float)$line['qty'] : 0.0;
			$rate = isset($line['rate']) ? (float)$line['rate'] : 0.0;
			$disc = isset($line['discount']) ? (float)$line['discount'] : 0.0;
			$gross = round($qty * $rate, 2);
			if ($disc < 0) {
				$disc = 0.0;
			}
			if ($disc > $gross) {
				$disc = $gross;
			}
			$net = max(0, round($gross - $disc, 2));
			$line['discount'] = $disc;
			$line['basic_amount'] = $net;
			$basic_total += $net;
		}
		unset($line);

		$basic_total = round($basic_total, 2);
		$discount_amount = round((float)$discount_amount, 2);
		if ($discount_amount < 0) {
			$discount_amount = 0.0;
		}
		if ($discount_amount > $basic_total) {
			$discount_amount = $basic_total;
		}

		$allocated = 0.0;
		$taxable_total = 0.0;
		$gst_total = 0.0;
		$count = count($lines);
		$i = 0;
		foreach ($lines as &$line) {
			$i++;
			$net = (float)$line['basic_amount'];
			if ($i === $count) {
				$share = round($discount_amount - $allocated, 2);
			} else {
				$share = $basic_total > 0 ? round($discount_amount * $net / $basic_total, 2) : 0.0;
				$allocated = round($allocated + $share, 2);
			}
			if ($share > $net) {
				$share = $net;
			}
			$taxable = max(0, round($net - $share, 2));
			$gst_percent = isset($line['gst_percent']) ? (float)$line['gst_percent'] : 0.0;
			$gst = round($taxable * $gst_percent / 100, 2);
			$line['taxable_amount'] = $taxable;
			$line['gst_amount'] = $gst;
			$line['line_total'] = round($taxable + $gst, 2);
			$taxable_total += $taxable;
			$gst_total += $gst;
		}
		unset($line);

		return array(
			'lines' => $lines,
			'basic_total' => $basic_total,
			'taxable_total' => round($taxable_total, 2),
			'gst_total' => round($gst_total, 2),
			'discount_amount' => $discount_amount
		);
	}

	/**
	 * Price a delivery with the same PO rules: item discount, then order discount, then GST.
	 * Receipt amounts are the received share of each priced PO line.
	 *
	 * $overrides keyed by PO item id: rate, discount_percent, receive_qty.
	 */
	public function price_receive_delivery($po, array $overrides = array())
	{
		$items = (!empty($po['items']) && is_array($po['items'])) ? $po['items'] : array();
		$without_gst = !empty($po['without_gst']);
		$lines = array();
		foreach ($items as $item) {
			$id = (int)$item['id'];
			$qty = (float)$item['qty'];
			$rate = (float)$item['rate'];
			$discount = isset($item['discount']) ? (float)$item['discount'] : 0.0;
			$gst_percent = $without_gst ? 0.0 : (isset($item['gst_percent']) ? (float)$item['gst_percent'] : 0.0);
			$receive_qty = 0.0;
			if (isset($overrides[$id]) && is_array($overrides[$id])) {
				$ov = $overrides[$id];
				if (array_key_exists('rate', $ov)) {
					$rate = max(0, (float)$ov['rate']);
				}
				$gross = round($qty * $rate, 2);
				if (array_key_exists('discount_percent', $ov)) {
					$pct = (float)$ov['discount_percent'];
					if ($pct < 0) {
						$pct = 0.0;
					}
					if ($pct > 100) {
						$pct = 100.0;
					}
					$orig_gross = round((float)$item['qty'] * (float)$item['rate'], 2);
					$orig_pct = $orig_gross > 0 ? round(($discount / $orig_gross) * 100, 2) : 0.0;
					$unchanged = abs($rate - (float)$item['rate']) < 0.0001 && abs($pct - $orig_pct) < 0.001;
					if (!$unchanged) {
						$discount = round($gross * $pct / 100, 2);
					}
				}
				if (array_key_exists('receive_qty', $ov)) {
					$receive_qty = max(0, (float)$ov['receive_qty']);
				}
			}
			if ($discount < 0) {
				$discount = 0.0;
			}
			$gross = round($qty * $rate, 2);
			if ($discount > $gross) {
				$discount = $gross;
			}
			$lines[] = array(
				'id' => $id,
				'qty' => $qty,
				'rate' => $rate,
				'discount' => $discount,
				'gst_percent' => $gst_percent,
				'receive_qty' => $receive_qty,
				'ordered_qty' => $qty
			);
		}

		$discount_amount = isset($po['discount_amount']) ? (float)$po['discount_amount'] : 0.0;
		$discount_percent = isset($po['discount_percent']) ? (float)$po['discount_percent'] : 0.0;
		$priced = $this->price_po_lines($lines, 0);
		if ($discount_percent > 0) {
			$discount_amount = round($priced['basic_total'] * $discount_percent / 100, 2);
		}
		$priced = $this->price_po_lines($priced['lines'], $discount_amount);

		$receipt_lines = array();
		$po_updates = array();
		$items_total = 0.0;
		$basic_total = 0.0;
		$taxable_total = 0.0;
		$gst_total = 0.0;
		foreach ($priced['lines'] as $line) {
			$id = (int)$line['id'];
			$ordered = (float)$line['ordered_qty'];
			$recv = (float)$line['receive_qty'];
			$full = ($ordered > 0 && $recv + 0.0001 >= $ordered);
			$ratio = ($ordered > 0) ? ($recv / $ordered) : 0.0;
			$recv_basic = $full ? (float)$line['basic_amount'] : round((float)$line['basic_amount'] * $ratio, 2);
			$recv_taxable = $full ? (float)$line['taxable_amount'] : round((float)$line['taxable_amount'] * $ratio, 2);
			$recv_gst = $full ? (float)$line['gst_amount'] : round((float)$line['gst_amount'] * $ratio, 2);
			$recv_total = round($recv_taxable + $recv_gst, 2);
			$receipt_lines[$id] = array(
				'po_item_id' => $id,
				'receive_qty' => $recv,
				'rate' => (float)$line['rate'],
				'discount' => (float)$line['discount'],
				'gst_percent' => (float)$line['gst_percent'],
				'basic_amount' => $recv_basic,
				'taxable_amount' => $recv_taxable,
				'gst_amount' => $recv_gst,
				'line_total' => $recv_total,
				'po_basic_amount' => (float)$line['basic_amount'],
				'po_taxable_amount' => (float)$line['taxable_amount'],
				'po_gst_amount' => (float)$line['gst_amount'],
				'po_line_total' => (float)$line['line_total']
			);
			$po_updates[$id] = array(
				'rate' => (float)$line['rate'],
				'discount' => (float)$line['discount'],
				'basic_amount' => (float)$line['basic_amount'],
				'taxable_amount' => (float)$line['taxable_amount'],
				'gst_amount' => (float)$line['gst_amount'],
				'line_total' => (float)$line['line_total']
			);
			if ($recv > 0) {
				$items_total += $recv_total;
				$basic_total += $recv_basic;
				$taxable_total += $recv_taxable;
				$gst_total += $recv_gst;
			}
		}

		return array(
			'lines' => $receipt_lines,
			'po_updates' => $po_updates,
			'items_total' => round($items_total, 2),
			'basic_total' => round($basic_total, 2),
			'taxable_total' => round($taxable_total, 2),
			'gst_total' => round($gst_total, 2),
			'discount_amount' => (float)$priced['discount_amount'],
			'po_basic_total' => (float)$priced['basic_total'],
			'po_taxable_total' => (float)$priced['taxable_total'],
			'po_gst_total' => (float)$priced['gst_total']
		);
	}

	/**
	 * Update PO line rate/discount/amounts (e.g. overrides from receive delivery)
	 * and roll header basic/taxable/GST/grand totals from all lines.
	 */
	public function update_purchase_order_item_amounts($po_id, array $updates, $owner_vendor_id)
	{
		$po_id = (int)$po_id;
		$owner_vendor_id = (int)$owner_vendor_id;
		if ($po_id <= 0 || empty($updates)) {
			return FALSE;
		}
		$po = $this->db->from('erp_purchase_orders')
			->where('id', $po_id)
			->where('vendor_id', $owner_vendor_id)
			->limit(1)
			->get()
			->row_array();
		if (!$po) {
			return FALSE;
		}

		foreach ($updates as $item_id => $fields) {
			$item_id = (int)$item_id;
			if ($item_id <= 0 || !is_array($fields) || empty($fields)) {
				continue;
			}
			$row = $this->filter_row_to_table($fields, 'erp_purchase_order_items');
			unset($row['id'], $row['po_id']);
			if (empty($row)) {
				continue;
			}
			$this->db->where('id', $item_id);
			$this->db->where('po_id', $po_id);
			$this->db->update('erp_purchase_order_items', $row);
		}

		$items = $this->get_purchase_order_items($po_id);
		$discount_amount = isset($po['discount_amount']) ? (float)$po['discount_amount'] : 0.0;
		$discount_percent = isset($po['discount_percent']) ? (float)$po['discount_percent'] : 0.0;
		$priced = $this->price_po_lines($items, 0);
		if ($discount_percent > 0) {
			$discount_amount = round($priced['basic_total'] * $discount_percent / 100, 2);
		}
		$priced = $this->price_po_lines($items, $discount_amount);
		foreach ($priced['lines'] as $line) {
			if (empty($line['id'])) {
				continue;
			}
			$this->db->where('id', (int)$line['id']);
			$this->db->where('po_id', $po_id);
			$this->db->update('erp_purchase_order_items', array(
				'discount' => $line['discount'],
				'basic_amount' => $line['basic_amount'],
				'taxable_amount' => $line['taxable_amount'],
				'gst_amount' => $line['gst_amount'],
				'line_total' => $line['line_total']
			));
		}

		$basic_total = $priced['basic_total'];
		$taxable_total = $priced['taxable_total'];
		$gst_total = $priced['gst_total'];

		$was_igst = isset($po['igst_amount']) && (float)$po['igst_amount'] > 0;
		$cgst = 0.0;
		$sgst = 0.0;
		$igst = 0.0;
		if ($was_igst) {
			$igst = round($gst_total, 2);
		} else {
			$cgst = round($gst_total / 2, 2);
			$sgst = round($gst_total - $cgst, 2);
		}

		$transport_amount = isset($po['transport_amount']) ? (float)$po['transport_amount'] : 0.0;
		$other_charges = isset($po['other_charges_amount']) ? (float)$po['other_charges_amount'] : 0.0;
		$sub_grand = $taxable_total + $gst_total + $transport_amount + $other_charges;
		$round_off = 0.0;
		if (!empty($po['apply_round_off'])) {
			$rounded = round($sub_grand);
			$round_off = round($rounded - $sub_grand, 2);
			$sub_grand = $rounded;
		}

		$header = array(
			'basic_amount' => round($basic_total, 2),
			'taxable_amount' => round($taxable_total, 2),
			'cgst_amount' => $cgst,
			'sgst_amount' => $sgst,
			'igst_amount' => $igst,
			'round_off' => $round_off,
			'grand_total' => round($sub_grand, 2)
		);
		$this->db->where('id', $po_id);
		$this->db->where('vendor_id', $owner_vendor_id);
		return $this->db->update('erp_purchase_orders', $header);
	}

	public function create_purchase_order($header, $items)
	{
		$this->ensureTables();
		$this->ensure_po_item_warehouse_column();
		$header = $this->normalize_purchase_order_header($header);
		$this->db->trans_begin();
		$this->db->insert('erp_purchase_orders', $header);
		$po_id = (int)$this->db->insert_id();
		if ($po_id <= 0) {
			$this->db->trans_rollback();
			return 0;
		}
		$line = 1;
		$this->load->model('Product_model');
		foreach ($items as $item) {
			$item = $this->normalize_purchase_order_item($item, $po_id, $line++);
			$this->db->insert('erp_purchase_order_items', $item);
			if (!empty($item['product_id']) && isset($item['rate']) && (float)$item['rate'] > 0) {
				$this->Product_model->fill_cost_price_if_empty((int)$item['product_id'], (float)$item['rate']);
			}
		}
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return 0;
		}
		$this->db->trans_commit();
		return $po_id;
	}

	/**
	 * Update an existing PO header and keep receipt line ids stable.
	 * $items may include id for an existing PO line.
	 */
	public function update_purchase_order($po_id, $owner_vendor_id, $header, $items)
	{
		$this->ensureTables();
		$this->ensure_po_item_warehouse_column();
		$po_id = (int)$po_id;
		$owner_vendor_id = (int)$owner_vendor_id;
		$existing = $this->get_purchase_order($po_id, $owner_vendor_id);
		if (!$existing) {
			return FALSE;
		}
		$header = $this->normalize_purchase_order_header($header);
		unset($header['id'], $header['vendor_id'], $header['po_no'], $header['fy_label'], $header['po_seq'], $header['created_at'], $header['deleted_at']);

		$received = $this->get_received_qty_map($po_id);
		$existing_ids = array();
		foreach ($existing['items'] as $row) {
			$existing_ids[(int)$row['id']] = $row;
		}

		$this->db->trans_begin();
		$this->db->where('id', $po_id)->where('vendor_id', $owner_vendor_id)->update('erp_purchase_orders', $header);

		$keep = array();
		$line = 1;
		$this->load->model('Product_model');
		foreach ($items as $item) {
			$item_id = isset($item['id']) ? (int)$item['id'] : 0;
			unset($item['id']);
			$item = $this->normalize_purchase_order_item($item, $po_id, $line++);
			if ($item_id > 0 && isset($existing_ids[$item_id])) {
				unset($item['po_id']);
				$this->db->where('id', $item_id)->where('po_id', $po_id)->update('erp_purchase_order_items', $item);
				$keep[$item_id] = TRUE;
			} else {
				$this->db->insert('erp_purchase_order_items', $item);
				$new_id = (int)$this->db->insert_id();
				if ($new_id > 0) {
					$keep[$new_id] = TRUE;
				}
			}
			if (!empty($item['product_id']) && isset($item['rate']) && (float)$item['rate'] > 0) {
				$this->Product_model->fill_cost_price_if_empty((int)$item['product_id'], (float)$item['rate']);
			}
		}
		foreach ($existing_ids as $old_id => $old_row) {
			if (isset($keep[$old_id])) {
				continue;
			}
			if (!empty($received[$old_id]) && (float)$received[$old_id] > 0) {
				$this->db->trans_rollback();
				return FALSE;
			}
			$this->db->where('id', (int)$old_id)->where('po_id', $po_id)->delete('erp_purchase_order_items');
		}
		$this->refresh_po_receive_status($po_id, $owner_vendor_id);
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		}
		$this->db->trans_commit();
		return TRUE;
	}

	public function soft_delete_purchase_order($po_id, $owner_vendor_id)
	{
		$this->ensureTables();
		$po_id = (int)$po_id;
		$owner_vendor_id = (int)$owner_vendor_id;
		$po = $this->get_purchase_order($po_id, $owner_vendor_id);
		if (!$po) {
			return array('ok' => FALSE, 'message' => 'Purchase order not found.');
		}
		if ($this->count_po_receipts($po_id, $owner_vendor_id) > 0) {
			return array('ok' => FALSE, 'message' => 'Delete the purchase receipts for this order first so stock can be reversed.');
		}
		$now = date('Y-m-d H:i:s');
		$upd = array('status' => 'deleted', 'updated_at' => $now);
		if ($this->db->field_exists('deleted_at', 'erp_purchase_orders')) {
			$upd['deleted_at'] = $now;
		}
		$upd = $this->filter_row_to_table($upd, 'erp_purchase_orders');
		$this->db->where('id', $po_id)->where('vendor_id', $owner_vendor_id)->update('erp_purchase_orders', $upd);
		return array('ok' => TRUE, 'message' => 'Purchase order deleted.', 'po' => $po);
	}

	/**
	 * Some tenants still have legacy NOT NULL columns (po_number, remarks, created_by)
	 * alongside the current po_no/notes schema. Fill both so strict inserts succeed.
	 */
	protected function normalize_purchase_order_header(array $header)
	{
		if ($this->db->field_exists('po_number', 'erp_purchase_orders')) {
			if (empty($header['po_number']) && !empty($header['po_no'])) {
				$header['po_number'] = $header['po_no'];
			}
			if (empty($header['po_no']) && !empty($header['po_number'])) {
				$header['po_no'] = $header['po_number'];
			}
		}
		if ($this->db->field_exists('remarks', 'erp_purchase_orders')) {
			if ((!isset($header['remarks']) || $header['remarks'] === NULL || $header['remarks'] === '')
				&& isset($header['notes']) && $header['notes'] !== NULL && $header['notes'] !== '') {
				$header['remarks'] = $header['notes'];
			}
		}
		$header = $this->filter_row_to_table($header, 'erp_purchase_orders');
		return $header;
	}

	/**
	 * Legacy item_type / item_ref_id / item_name / unit_price / gst_pct are NOT NULL
	 * on some DBs. Mirror current product_* fields so inserts do not 500.
	 */
	protected function normalize_purchase_order_item(array $item, $po_id, $line_no)
	{
		$this->ensure_po_item_warehouse_column();
		$item['po_id'] = (int)$po_id;
		$item['line_no'] = (int)$line_no;
		$product_id = isset($item['product_id']) ? (int)$item['product_id'] : 0;
		if ($product_id <= 0) {
			$item['product_id'] = NULL;
			$product_id = 0;
		}
		$product_type = isset($item['product_type']) ? trim((string)$item['product_type']) : '';
		$product_name = isset($item['product_name']) ? (string)$item['product_name'] : '';
		$rate = isset($item['rate']) ? (float)$item['rate'] : 0.0;
		$gst_percent = isset($item['gst_percent']) ? (float)$item['gst_percent'] : 0.0;

		if ($this->db->field_exists('item_type', 'erp_purchase_order_items')) {
			if (!isset($item['item_type']) || trim((string)$item['item_type']) === '') {
				$item['item_type'] = $product_type !== '' ? $product_type : 'product';
			}
		}
		if ($this->db->field_exists('item_ref_id', 'erp_purchase_order_items')) {
			if (!isset($item['item_ref_id']) || (int)$item['item_ref_id'] <= 0) {
				$item['item_ref_id'] = $product_id > 0 ? $product_id : 0;
			}
		}
		if ($this->db->field_exists('item_name', 'erp_purchase_order_items')) {
			if (!isset($item['item_name']) || trim((string)$item['item_name']) === '') {
				$item['item_name'] = $product_name !== '' ? substr($product_name, 0, 255) : NULL;
			}
		}
		if ($this->db->field_exists('unit_price', 'erp_purchase_order_items') && !isset($item['unit_price'])) {
			$item['unit_price'] = $rate;
		}
		if ($this->db->field_exists('gst_pct', 'erp_purchase_order_items') && !isset($item['gst_pct'])) {
			$item['gst_pct'] = $gst_percent;
		}
		return $this->filter_row_to_table($item, 'erp_purchase_order_items');
	}

	protected function filter_row_to_table(array $row, $table)
	{
		if (!$this->db->table_exists($table)) {
			return $row;
		}
		$fields = $this->db->list_fields($table);
		if (!is_array($fields) || empty($fields)) {
			return $row;
		}
		$allowed = array_fill_keys($fields, TRUE);
		return array_intersect_key($row, $allowed);
	}

	public function get_product_filter_options($owner_vendor_id)
	{
		$vid = (int)$owner_vendor_id;
		$out = array(
			'publishers' => array(),
			'boards' => array(),
			'grades' => array(),
			'ages' => array(),
			'stationery_categories' => array(),
			'stationery_brands' => array(),
			'stationery_colours' => array(),
			'schools' => array(),
			'uniform_types' => array(),
			'shoe_types' => array()
		);
		if ($this->db->table_exists('erp_textbook_publishers')) {
			$out['publishers'] = $this->db->select('id,name')->from('erp_textbook_publishers')
				->where('vendor_id', $vid)->where('status', 'active')->order_by('name', 'ASC')->get()->result_array();
		}
		if ($this->db->table_exists('erp_school_boards')) {
			$out['boards'] = $this->db->select('id,board_name')->from('erp_school_boards')
				->order_by('board_name', 'ASC')->get()->result_array();
		}
		if ($this->db->table_exists('erp_textbook_grades')) {
			$out['grades'] = $this->db->select('id,name')->from('erp_textbook_grades')
				->where('vendor_id', $vid)->where('status', 'active')->order_by('name', 'ASC')->get()->result_array();
		}
		if ($this->db->table_exists('erp_textbook_ages')) {
			$out['ages'] = $this->db->select('id,name')->from('erp_textbook_ages')
				->where('vendor_id', $vid)->where('status', 'active')->order_by('name', 'ASC')->get()->result_array();
		}
		if ($this->db->table_exists('erp_stationery_categories')) {
			$out['stationery_categories'] = $this->db->select('id,name')->from('erp_stationery_categories')
				->where('vendor_id', $vid)->where('status', 'active')->order_by('name', 'ASC')->get()->result_array();
		}
		if ($this->db->table_exists('erp_stationery_brands')) {
			$out['stationery_brands'] = $this->db->select('id,name')->from('erp_stationery_brands')
				->where('vendor_id', $vid)->where('status', 'active')->order_by('name', 'ASC')->get()->result_array();
		}
		if ($this->db->table_exists('erp_stationery_colours')) {
			$out['stationery_colours'] = $this->db->select('id,name')->from('erp_stationery_colours')
				->where('vendor_id', $vid)->where('status', 'active')->order_by('name', 'ASC')->get()->result_array();
		}
		if ($this->db->table_exists('erp_schools')) {
			$sq = $this->db->select('id,school_name')->from('erp_schools')->where('vendor_id', $vid);
			if ($this->db->field_exists('status', 'erp_schools')) {
				$sq->where('status', 'active');
			}
			$out['schools'] = $sq->order_by('school_name', 'ASC')->get()->result_array();
		}
		if ($this->db->table_exists('erp_uniform_types')) {
			$has_kind = $this->db->field_exists('product_kind', 'erp_uniform_types');
			$tq = $this->db->select('id,name')->from('erp_uniform_types')->where('status', 'active');
			if ($has_kind) {
				$tq->where('product_kind', 'uniform');
			}
			$out['uniform_types'] = $tq->order_by('name', 'ASC')->get()->result_array();
			if ($has_kind) {
				$out['shoe_types'] = $this->db->select('id,name')->from('erp_uniform_types')
					->where('status', 'active')->where('product_kind', 'shoe')
					->order_by('name', 'ASC')->get()->result_array();
			}
		}
		return $out;
	}

	public function search_products($owner_vendor_id, $q, $limit = 25, $type = '', $filters = array())
	{
		$this->ensureProductCostPriceColumns();
		$q = trim((string)$q);
		$type = strtolower(trim((string)$type));
		if (!is_array($filters)) {
			$filters = array();
		}
		$publisher_id = isset($filters['publisher_id']) ? (int)$filters['publisher_id'] : 0;
		$board_id = isset($filters['board_id']) ? (int)$filters['board_id'] : 0;
		$grade_age_type = isset($filters['grade_age_type']) ? trim((string)$filters['grade_age_type']) : '';
		$grade_id = isset($filters['grade_id']) ? (int)$filters['grade_id'] : 0;
		$age_id = isset($filters['age_id']) ? (int)$filters['age_id'] : 0;
		$category_id = isset($filters['category_id']) ? (int)$filters['category_id'] : 0;
		$brand_id = isset($filters['brand_id']) ? (int)$filters['brand_id'] : 0;
		$colour_id = isset($filters['colour_id']) ? (int)$filters['colour_id'] : 0;
		$notebook_brand_id = isset($filters['notebook_brand_id']) ? (int)$filters['notebook_brand_id'] : 0;
		$school_id = isset($filters['school_id']) ? (int)$filters['school_id'] : 0;
		$uniform_type_id = isset($filters['uniform_type_id']) ? (int)$filters['uniform_type_id'] : 0;

		$limit = max(1, min(100, (int)$limit));
		$results = array();

		if (!$this->db->table_exists('erp_products')) {
			return $results;
		}

		$has_cp = $this->db->field_exists('cost_price', 'erp_products');
		$has_code = $this->db->field_exists('product_code', 'erp_products');
		$has_isbn = $this->db->field_exists('isbn', 'erp_products');
		$has_show = $this->db->field_exists('show_on_website', 'erp_products');
		$has_legacy = $this->db->field_exists('legacy_id', 'erp_products') && $this->db->field_exists('legacy_table', 'erp_products');
		$select = 'p.id, p.product_name, p.type, p.hsn, p.gst, p.selling_price, p.product_mrp, p.sku';
		if ($has_cp) {
			$select .= ', p.cost_price';
		}
		if ($has_code) {
			$select .= ', p.product_code';
		}
		if ($has_isbn) {
			$select .= ', p.isbn';
		}
		if ($has_show) {
			$select .= ', p.show_on_website';
		}
		if ($has_legacy) {
			$select .= ', p.legacy_id, p.legacy_table';
		}

		$tokens = array();
		if ($q !== '') {
			$parts = preg_split('/\s+/', $q);
			foreach ($parts as $part) {
				$part = trim($part);
				if ($part !== '') {
					$tokens[] = $part;
				}
			}
			$tokens = array_slice($tokens, 0, 6);
		}

		// Uniforms/shoes live in erp_uniforms; may not yet exist in erp_products.
		if ($type === 'uniform' || $type === 'shoe') {
			return $this->search_apparel_as_products($owner_vendor_id, $q, $limit, $type, $filters);
		}

		$has_pg_map = $this->db->table_exists('erp_product_grade_mapping');
		$has_pa_map = $this->db->table_exists('erp_product_age_mapping');
		$has_grade_age_col = $this->db->field_exists('grade_age_type', 'erp_products');

		$this->db->select($select, FALSE);
		$this->db->from('erp_products p');
		$this->db->where('p.vendor_id', (int)$owner_vendor_id);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('p.status', 1);
		if ($type !== '' && $type !== 'all') {
			$this->db->where('p.type', $type);
		} else {
			// Apparel is merged from erp_uniforms below
			$this->db->where_not_in('p.type', array('uniform', 'shoe'));
		}

		// Unified-first filters on erp_products (+ product maps); legacy only as fallback.
		// System/POS products (show_on_website=0) stay visible even when board/grade/age filters are set.
		if ($publisher_id > 0) {
			$this->db->where('p.brand_id', $publisher_id);
		}
		if ($board_id > 0) {
			if ($has_show) {
				$this->db->group_start();
				$this->db->where('p.board_id', $board_id);
				$this->db->or_where('p.show_on_website', 0);
				$this->db->group_end();
			} else {
				$this->db->where('p.board_id', $board_id);
			}
		}
		if (($grade_age_type === 'grade' || $grade_age_type === 'age') && $has_grade_age_col) {
			if ($has_show) {
				$this->db->group_start();
				$this->db->where('p.grade_age_type', $grade_age_type);
				$this->db->or_where('p.show_on_website', 0);
				$this->db->group_end();
			} else {
				$this->db->where('p.grade_age_type', $grade_age_type);
			}
		} elseif (($grade_age_type === 'grade' || $grade_age_type === 'age') && $this->db->table_exists('erp_textbooks')) {
			$this->db->join(
				'erp_textbooks tb_gat',
				"tb_gat.id = p.legacy_id AND p.legacy_table = 'erp_textbooks' AND p.type = 'textbook'",
				$has_show ? 'left' : 'inner'
			);
			if ($has_show) {
				$this->db->group_start();
				$this->db->where('tb_gat.grade_age_type', $grade_age_type);
				$this->db->or_where('p.show_on_website', 0);
				$this->db->group_end();
			} else {
				$this->db->where('tb_gat.grade_age_type', $grade_age_type);
			}
		}
		if ($notebook_brand_id > 0) {
			$this->db->where('p.brand_id', $notebook_brand_id);
		}
		if ($category_id > 0) {
			$this->db->where('p.category_id', $category_id);
		}
		if ($brand_id > 0) {
			$this->db->where('p.brand_id', $brand_id);
		}
		if ($colour_id > 0) {
			$this->db->where('p.color_id', $colour_id);
		}

		if ($grade_id > 0 && $has_pg_map) {
			$this->db->join(
				'erp_product_grade_mapping pgm',
				'pgm.product_id = p.id AND pgm.grade_id = ' . (int) $grade_id,
				$has_show ? 'left' : 'inner'
			);
			if ($has_show) {
				$this->db->group_start();
				$this->db->where('pgm.product_id IS NOT NULL', null, FALSE);
				$this->db->or_where('p.show_on_website', 0);
				$this->db->group_end();
			}
		} elseif ($grade_id > 0 && $this->db->table_exists('erp_textbook_grade_mapping') && $this->db->table_exists('erp_textbooks')) {
			$this->db->join(
				'erp_textbooks tb',
				"tb.id = p.legacy_id AND p.legacy_table = 'erp_textbooks' AND p.type = 'textbook'",
				$has_show ? 'left' : 'inner'
			);
			$this->db->join(
				'erp_textbook_grade_mapping tgm',
				'tgm.textbook_id = tb.id AND tgm.grade_id = ' . (int) $grade_id,
				$has_show ? 'left' : 'inner'
			);
			if ($has_show) {
				$this->db->group_start();
				$this->db->where('tgm.textbook_id IS NOT NULL', null, FALSE);
				$this->db->or_where('p.show_on_website', 0);
				$this->db->group_end();
			}
		}

		if ($age_id > 0 && $has_pa_map) {
			$this->db->join(
				'erp_product_age_mapping pam',
				'pam.product_id = p.id AND pam.age_id = ' . (int) $age_id,
				$has_show ? 'left' : 'inner'
			);
			if ($has_show) {
				$this->db->group_start();
				$this->db->where('pam.product_id IS NOT NULL', null, FALSE);
				$this->db->or_where('p.show_on_website', 0);
				$this->db->group_end();
			}
		} elseif ($age_id > 0 && $this->db->table_exists('erp_textbook_age_mapping') && $this->db->table_exists('erp_textbooks')) {
			if ($grade_id <= 0 || $has_pg_map) {
				$this->db->join(
					'erp_textbooks tb',
					"tb.id = p.legacy_id AND p.legacy_table = 'erp_textbooks' AND p.type = 'textbook'",
					$has_show ? 'left' : 'inner'
				);
			}
			$this->db->join(
				'erp_textbook_age_mapping tam',
				'tam.textbook_id = tb.id AND tam.age_id = ' . (int) $age_id,
				$has_show ? 'left' : 'inner'
			);
			if ($has_show) {
				$this->db->group_start();
				$this->db->where('tam.textbook_id IS NOT NULL', null, FALSE);
				$this->db->or_where('p.show_on_website', 0);
				$this->db->group_end();
			}
		}

		foreach ($tokens as $token) {
			$this->db->group_start();
			$this->db->like('p.product_name', $token);
			$this->db->or_like('p.sku', $token);
			$this->db->or_like('p.type', $token);
			if ($has_code) {
				$this->db->or_like('p.product_code', $token);
			}
			if ($has_isbn) {
				$this->db->or_like('p.isbn', $token);
			}
			if (is_numeric($token)) {
				$this->db->or_where('p.hsn', (int)$token);
			} else {
				$this->db->or_like('p.hsn', $token);
			}
			$this->db->group_end();
		}

		if ($q !== '') {
			$esc = $this->db->escape_like_str($q);
			$this->db->order_by("CASE
				WHEN p.product_name = ".$this->db->escape($q)." THEN 0
				WHEN p.product_name LIKE ".$this->db->escape($esc.'%')." THEN 1
				WHEN p.sku = ".$this->db->escape($q)." THEN 2
				WHEN p.sku LIKE ".$this->db->escape($esc.'%')." THEN 3
				ELSE 4 END", '', FALSE);
		}
		$this->db->group_by('p.id');
		$this->db->order_by('p.product_name', 'ASC');
		$this->db->limit($limit);
		$rows = $this->db->get()->result_array();

		$stock_map_book = array();
		$stock_map_uniform = array();
		if ($this->db->table_exists('inventory_stock_snapshot') && !empty($rows)) {
			$book_ids = array();
			$uniform_ids = array();
			foreach ($rows as $r) {
				$ptype = strtolower((string)$r['type']);
				if (($ptype === 'uniform' || $ptype === 'shoe') && !empty($r['legacy_id'])) {
					$uniform_ids[] = (int)$r['legacy_id'];
				} else {
					$book_ids[] = (int)$r['id'];
				}
			}
			if (!empty($book_ids)) {
				$this->db->select('item_ref_id, SUM(qty_available) AS qty');
				$this->db->from('inventory_stock_snapshot');
				$this->db->where('item_type', 'book');
				$this->db->where_in('item_ref_id', array_values(array_unique($book_ids)));
				$this->db->group_by('item_ref_id');
				foreach ($this->db->get()->result_array() as $s) {
					$stock_map_book[(int)$s['item_ref_id']] = (float)$s['qty'];
				}
			}
			if (!empty($uniform_ids)) {
				$this->db->select('item_ref_id, SUM(qty_available) AS qty');
				$this->db->from('inventory_stock_snapshot');
				$this->db->where('item_type', 'uniform');
				$this->db->where_in('item_ref_id', array_values(array_unique($uniform_ids)));
				$this->db->group_by('item_ref_id');
				foreach ($this->db->get()->result_array() as $s) {
					$stock_map_uniform[(int)$s['item_ref_id']] = (float)$s['qty'];
				}
			}
		}

		foreach ($rows as $r) {
			$pid = (int)$r['id'];
			$ptype = strtolower((string)$r['type']);
			$legacy_id = isset($r['legacy_id']) ? (int)$r['legacy_id'] : 0;
			$cost = ($has_cp && isset($r['cost_price'])) ? (float)$r['cost_price'] : 0;
			$stock = 0;
			if (($ptype === 'uniform' || $ptype === 'shoe') && $legacy_id > 0) {
				$stock = isset($stock_map_uniform[$legacy_id]) ? $stock_map_uniform[$legacy_id] : 0;
			} else {
				$stock = isset($stock_map_book[$pid]) ? $stock_map_book[$pid] : 0;
			}
			$show_web = ($has_show && isset($r['show_on_website'])) ? (int)$r['show_on_website'] : 1;
			$results[] = array(
				'id' => $pid,
				'product_name' => (string)$r['product_name'],
				'product_type' => (string)$r['type'],
				'hsn' => isset($r['hsn']) ? (string)$r['hsn'] : '',
				'gst_percent' => isset($r['gst']) ? (float)$r['gst'] : 0,
				'rate' => 0,
				'cost_price' => $cost,
				'sku' => isset($r['sku']) ? (string)$r['sku'] : '',
				'isbn' => ($has_isbn && isset($r['isbn'])) ? (string)$r['isbn'] : '',
				'product_code' => isset($r['product_code']) ? (string)$r['product_code'] : '',
				'stock' => $stock,
				'category' => ucfirst((string)$r['type']),
				'legacy_id' => $legacy_id,
				'item_type' => (($ptype === 'uniform' || $ptype === 'shoe') ? 'uniform' : 'book'),
				'show_on_website' => $show_web,
				'is_system' => ($show_web === 0) ? 1 : 0
			);
		}

		// Merge uniforms/shoes from erp_uniforms into "All" results
		if ($type === '' || $type === 'all') {
			$remain = max(0, $limit - count($results));
			if ($remain > 0) {
				$apparel = $this->search_apparel_as_products($owner_vendor_id, $q, $remain, 'all', $filters);
				$seen = array();
				foreach ($results as $r) {
					$seen[(int)$r['id']] = TRUE;
				}
				foreach ($apparel as $a) {
					$aid = (int)$a['id'];
					if (isset($seen[$aid])) {
						continue;
					}
					$results[] = $a;
					$seen[$aid] = TRUE;
					if (count($results) >= $limit) {
						break;
					}
				}
			}
		}

		return $results;
	}

	/**
	 * Search uniforms/shoes from erp_uniforms and ensure matching erp_products rows exist for PO lines.
	 *
	 * @param int $owner_vendor_id
	 * @param string $q
	 * @param int $limit
	 * @param string $type uniform|shoe|all
	 * @param array $filters
	 * @return array
	 */
	protected function search_apparel_as_products($owner_vendor_id, $q, $limit = 25, $type = 'all', $filters = array())
	{
		$results = array();
		if (!$this->db->table_exists('erp_uniforms')) {
			return $results;
		}

		$owner_vendor_id = (int)$owner_vendor_id;
		$limit = max(1, min(100, (int)$limit));
		$type = strtolower(trim((string)$type));
		if (!is_array($filters)) {
			$filters = array();
		}
		$school_id = isset($filters['school_id']) ? (int)$filters['school_id'] : 0;
		$uniform_type_id = isset($filters['uniform_type_id']) ? (int)$filters['uniform_type_id'] : 0;
		$has_kind = $this->db->field_exists('product_kind', 'erp_uniforms');

		$select = 'u.id, u.product_name, u.isbn, u.hsn, u.gst_percentage, u.school_id, u.branch_id, u.status, u.uniform_type_id';
		if ($has_kind) {
			$select .= ', u.product_kind';
		}
		if ($this->db->field_exists('price', 'erp_uniforms')) {
			$select .= ', u.price';
		}

		$this->db->select($select, FALSE);
		$this->db->from('erp_uniforms u');
		$this->db->where('u.vendor_id', $owner_vendor_id);
		$this->db->where('u.status', 'active');
		if ($type === 'shoe' && $has_kind) {
			$this->db->where('u.product_kind', 'shoe');
		} elseif ($type === 'uniform' && $has_kind) {
			$this->db->where('u.product_kind', 'uniform');
		} elseif ($type === 'all' && $has_kind) {
			$this->db->where_in('u.product_kind', array('uniform', 'shoe'));
		}
		if ($school_id > 0) {
			$this->db->where('u.school_id', $school_id);
		}
		if ($uniform_type_id > 0) {
			$this->db->where('u.uniform_type_id', $uniform_type_id);
		}

		$q = trim((string)$q);
		if ($q !== '') {
			$parts = preg_split('/\s+/', $q);
			$parts = array_slice(array_filter(array_map('trim', $parts)), 0, 6);
			foreach ($parts as $token) {
				$this->db->group_start();
				$this->db->like('u.product_name', $token);
				$this->db->or_like('u.isbn', $token);
				if (is_numeric($token)) {
					$this->db->or_where('u.hsn', (int)$token);
					$this->db->or_where('u.id', (int)$token);
				} else {
					$this->db->or_like('u.hsn', $token);
				}
				$this->db->group_end();
			}
		}

		$this->db->order_by('u.product_name', 'ASC');
		$this->db->limit($limit);
		$rows = $this->db->get()->result_array();
		if (empty($rows)) {
			return $results;
		}

		$this->load->model('Product_model');

		$uniform_ids = array();
		foreach ($rows as $r) {
			$uniform_ids[] = (int)$r['id'];
		}
		$stock_map = array();
		if ($this->db->table_exists('inventory_stock_snapshot') && !empty($uniform_ids)) {
			$this->db->select('item_ref_id, SUM(qty_available) AS qty');
			$this->db->from('inventory_stock_snapshot');
			$this->db->where('item_type', 'uniform');
			$this->db->where_in('item_ref_id', $uniform_ids);
			$this->db->group_by('item_ref_id');
			foreach ($this->db->get()->result_array() as $s) {
				$stock_map[(int)$s['item_ref_id']] = (float)$s['qty'];
			}
		}

		foreach ($rows as $r) {
			$uid = (int)$r['id'];
			$kind = ($has_kind && isset($r['product_kind']) && $r['product_kind'] === 'shoe') ? 'shoe' : 'uniform';
			$unified = $this->Product_model->get_product_by_legacy('erp_uniforms', $uid, $owner_vendor_id);
			if (!$unified) {
				$payload = array(
					'vendor_id' => $owner_vendor_id,
					'type' => $kind,
					'product_name' => (string)$r['product_name'],
					'status' => 1,
					'is_deleted' => 0,
					'legacy_table' => 'erp_uniforms',
					'legacy_id' => $uid,
					'isbn' => isset($r['isbn']) ? $r['isbn'] : NULL,
					'hsn' => isset($r['hsn']) ? $r['hsn'] : NULL,
					'gst' => isset($r['gst_percentage']) ? $r['gst_percentage'] : NULL,
					'selling_price' => isset($r['price']) ? (float)$r['price'] : 0,
					'product_mrp' => isset($r['price']) ? (float)$r['price'] : 0,
					'sku' => isset($r['isbn']) ? $r['isbn'] : NULL
				);
				$pid = $this->Product_model->create_product($payload);
				if (!$pid) {
					continue;
				}
				$cost = 0;
			} else {
				$pid = (int)$unified['id'];
				// Keep type aligned with product_kind
				if (strtolower((string)$unified['type']) !== $kind) {
					$this->Product_model->update_product($pid, array('type' => $kind, 'status' => 1));
				} elseif ((int)$unified['status'] !== 1) {
					$this->Product_model->update_product($pid, array('status' => 1));
				}
				$cost = isset($unified['cost_price']) ? (float)$unified['cost_price'] : 0;
			}

			$results[] = array(
				'id' => (int)$pid,
				'product_name' => (string)$r['product_name'],
				'product_type' => $kind,
				'hsn' => isset($r['hsn']) ? (string)$r['hsn'] : '',
				'gst_percent' => isset($r['gst_percentage']) ? (float)$r['gst_percentage'] : 0,
				'rate' => 0,
				'cost_price' => $cost,
				'sku' => isset($r['isbn']) ? (string)$r['isbn'] : '',
				'isbn' => isset($r['isbn']) ? (string)$r['isbn'] : '',
				'product_code' => '',
				'stock' => isset($stock_map[$uid]) ? $stock_map[$uid] : 0,
				'category' => ucfirst($kind),
				'legacy_id' => $uid,
				'item_type' => 'uniform'
			);
		}

		return $results;
	}

	public function get_product_purchase_history($owner_vendor_id, $product_id, $limit = 20)
	{
		$this->db->select('poi.qty, poi.rate, poi.created_at, po.po_no, po.po_date, pv.vendor_name');
		$this->db->from('erp_purchase_order_items poi');
		$this->db->join('erp_purchase_orders po', 'po.id = poi.po_id', 'inner');
		$this->db->join('erp_purchase_vendors pv', 'pv.id = po.purchase_vendor_id', 'left');
		$this->db->where('po.vendor_id', (int)$owner_vendor_id);
		$this->db->where('poi.product_id', (int)$product_id);
		$this->db->order_by('po.po_date', 'DESC');
		$this->db->order_by('poi.id', 'DESC');
		$this->db->limit((int)$limit);
		return $this->db->get()->result_array();
	}

	/* ---------- Purchase Receipts ---------- */

	private function apply_purchase_receipt_filters($owner_vendor_id, $filters = array())
	{
		$this->db->from('erp_purchase_receipts pr');
		$this->db->join('erp_purchase_orders po', 'po.id = pr.po_id', 'left');
		$this->db->join('erp_purchase_companies pc', 'pc.id = pr.company_id', 'left');
		$this->db->join('erp_purchase_warehouses pw', 'pw.id = pr.warehouse_id', 'left');
		$this->db->join('erp_purchase_vendors pv', 'pv.id = pr.purchase_vendor_id', 'left');
		$this->db->where('pr.vendor_id', (int)$owner_vendor_id);
		if ($this->db->field_exists('deleted_at', 'erp_purchase_receipts')) {
			$this->db->where('pr.deleted_at IS NULL', NULL, FALSE);
		}
		if (!empty($filters['search'])) {
			$q = trim((string)$filters['search']);
			$this->db->group_start();
			$this->db->like('pr.pr_no', $q);
			$this->db->or_like('pr.invoice_no', $q);
			$this->db->or_like('po.po_no', $q);
			$this->db->or_like('pc.company_name', $q);
			$this->db->or_like('pw.warehouse_name', $q);
			$this->db->or_like('pv.vendor_name', $q);
			$this->db->group_end();
		}
		if (!empty($filters['company_id'])) {
			$this->db->where('pr.company_id', (int)$filters['company_id']);
		}
		if (!empty($filters['warehouse_id'])) {
			$this->db->where('pr.warehouse_id', (int)$filters['warehouse_id']);
		}
		if (!empty($filters['purchase_vendor_id'])) {
			$this->db->where('pr.purchase_vendor_id', (int)$filters['purchase_vendor_id']);
		}
		if (!empty($filters['date_from'])) {
			$this->db->where('pr.received_date >=', (string)$filters['date_from']);
		}
		if (!empty($filters['date_to'])) {
			$this->db->where('pr.received_date <=', (string)$filters['date_to']);
		}
	}

	public function count_purchase_receipts($owner_vendor_id, $filters = array())
	{
		$this->apply_purchase_receipt_filters($owner_vendor_id, $filters);
		return (int)$this->db->count_all_results();
	}

	public function get_purchase_receipts($owner_vendor_id, $filters = array(), $limit = 0, $offset = 0)
	{
		$this->db->select('pr.*, po.po_no, pc.company_name, pw.warehouse_name, pv.vendor_name AS supplier_name');
		$this->apply_purchase_receipt_filters($owner_vendor_id, $filters);
		$this->db->order_by('pr.id', 'DESC');
		if ((int)$limit > 0) {
			$this->db->limit((int)$limit, (int)$offset);
		}
		$rows = $this->db->get()->result_array();
		foreach ($rows as &$row) {
			$row = $this->normalize_receipt_totals($row);
		}
		unset($row);
		return $rows;
	}

	public function get_purchase_receipt($id, $owner_vendor_id)
	{
		$this->db->select('pr.*, po.po_no');
		$this->db->from('erp_purchase_receipts pr');
		$this->db->join('erp_purchase_orders po', 'po.id = pr.po_id', 'left');
		$this->db->where('pr.id', (int)$id);
		$this->db->where('pr.vendor_id', (int)$owner_vendor_id);
		$row = $this->db->get()->row_array();
		if (!$row) {
			return NULL;
		}
		if (!empty($row['deleted_at'])) {
			return NULL;
		}
		$this->db->select('ri.*, poi.hsn, poi.gst_percent, poi.discount, poi.qty AS po_qty, poi.taxable_amount AS po_taxable_amount, poi.gst_amount AS po_gst_amount, poi.basic_amount AS po_basic_amount, poi.school_id, poi.school_name');
		$this->db->from('erp_purchase_receipt_items ri');
		$this->db->join('erp_purchase_order_items poi', 'poi.id = ri.po_item_id', 'left');
		$this->db->where('ri.receipt_id', (int)$row['id']);
		$this->db->order_by('ri.id', 'ASC');
		$row['items'] = $this->attach_item_school_names($this->db->get()->result_array());
		$row = $this->normalize_receipt_totals($row, TRUE);
		return $row;
	}

	/**
	 * Ensure items_total / grand_total are populated (backfill from lines if missing).
	 */
	public function normalize_receipt_totals($row, $persist = FALSE)
	{
		if (!is_array($row) || empty($row['id'])) {
			return $row;
		}
		$items_total = isset($row['items_total']) ? (float)$row['items_total'] : 0.0;
		$grand_total = isset($row['grand_total']) ? (float)$row['grand_total'] : 0.0;
		$t_pct = isset($row['transport_percent']) ? (float)$row['transport_percent'] : 0.0;
		$t_amt = isset($row['transport_amount']) ? (float)$row['transport_amount'] : 0.0;
		$t_effect = round($t_amt + ($t_amt * $t_pct / 100), 2);

		if ($items_total <= 0) {
			$calc = 0.0;
			if (!empty($row['items']) && is_array($row['items'])) {
				foreach ($row['items'] as $it) {
					$calc += ((float)$it['receive_qty']) * ((float)$it['rate']);
				}
			} else {
				$sum = $this->db
					->select('SUM(receive_qty * rate) AS items_total', FALSE)
					->from('erp_purchase_receipt_items')
					->where('receipt_id', (int)$row['id'])
					->get()
					->row_array();
				$calc = isset($sum['items_total']) ? (float)$sum['items_total'] : 0.0;
			}
			$items_total = round($calc, 2);
		}

		if ($grand_total <= 0) {
			$grand_total = round($items_total + $t_effect, 2);
		}

		$row['items_total'] = $items_total;
		$row['grand_total'] = $grand_total;
		$row['transport_effect'] = $t_effect;

		if ($persist && $items_total > 0) {
			$this->db->where('id', (int)$row['id'])->update('erp_purchase_receipts', array(
				'items_total' => $items_total,
				'grand_total' => $grand_total
			));
		}

		return $row;
	}

	public function create_purchase_receipt($header, $items, $owner_vendor_id, $post_stock = TRUE)
	{
		$this->db->trans_begin();
		// Legacy column still present on older DBs; keep it unique-safe and populated.
		if ($this->db->field_exists('receipt_number', 'erp_purchase_receipts')
			&& empty($header['receipt_number'])
			&& !empty($header['pr_no'])) {
			$header['receipt_number'] = $header['pr_no'];
		}
		if ($this->db->field_exists('receipt_date', 'erp_purchase_receipts')
			&& empty($header['receipt_date'])
			&& !empty($header['received_date'])) {
			$header['receipt_date'] = $header['received_date'];
		}
		try {
			$this->db->insert('erp_purchase_receipts', $header);
		} catch (Exception $e) {
			log_message('error', 'create_purchase_receipt insert: ' . $e->getMessage());
			$this->db->trans_rollback();
			return 0;
		}
		$receipt_id = (int)$this->db->insert_id();
		if ($receipt_id <= 0) {
			$this->db->trans_rollback();
			return 0;
		}

		$stock_location_id = 0;
		if ($post_stock) {
			$stock_location_id = $this->resolve_receipt_stock_location_id($header, (int)$owner_vendor_id);
		}

		foreach ($items as $item) {
			$item['receipt_id'] = $receipt_id;
			$this->db->insert('erp_purchase_receipt_items', $item);
			if ($post_stock && !empty($item['product_id']) && (float)$item['receive_qty'] > 0) {
				$ext = 'PR:' . $header['pr_no'] . ':' . $item['product_id'] . ':' . str_replace('.', '', uniqid('', TRUE));
				try {
					$this->add_stock_qty(
						(int)$item['product_id'],
						(float)$item['receive_qty'],
						(int)$owner_vendor_id,
						'purchase_receipt',
						$ext,
						'Purchase receipt ' . $header['pr_no'],
						$stock_location_id
					);
				} catch (Exception $e) {
					log_message('error', 'create_purchase_receipt stock: ' . $e->getMessage());
					$this->db->trans_rollback();
					return 0;
				}
			}
		}
		$this->refresh_po_receive_status((int)$header['po_id'], (int)$owner_vendor_id);
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return 0;
		}
		$this->db->trans_commit();
		return $receipt_id;
	}

	/**
	 * Map Purchase In warehouse_id → inventory_locations row (warehouse type).
	 * Falls back to Main Admin Stock only if warehouse cannot be resolved.
	 */
	public function resolve_receipt_stock_location_id($header, $owner_vendor_id = 0)
	{
		$warehouse_id = 0;
		if (is_array($header) && !empty($header['warehouse_id'])) {
			$warehouse_id = (int)$header['warehouse_id'];
		}
		if ($warehouse_id <= 0) {
			return $this->get_main_admin_stock_location_id();
		}

		$warehouse_name = '';
		if ($owner_vendor_id > 0) {
			$wh = $this->get_warehouse($warehouse_id, (int)$owner_vendor_id);
			if (!empty($wh['warehouse_name'])) {
				$warehouse_name = (string)$wh['warehouse_name'];
			}
		}
		if ($warehouse_name === '' && $this->db->table_exists('erp_purchase_warehouses')) {
			$row = $this->db->select('warehouse_name')->from('erp_purchase_warehouses')
				->where('id', $warehouse_id)->limit(1)->get()->row_array();
			if (!empty($row['warehouse_name'])) {
				$warehouse_name = (string)$row['warehouse_name'];
			}
		}

		$this->load->model('Pos_books_model');
		$location_id = (int)$this->Pos_books_model->get_or_create_warehouse_location_id($warehouse_id, $warehouse_name);
		if ($location_id > 0) {
			return $location_id;
		}
		return $this->get_main_admin_stock_location_id();
	}

	public function get_main_admin_stock_location_id()
	{
		if (!$this->db->table_exists('inventory_locations')) {
			return 0;
		}
		$row = $this->db
			->select('id')
			->from('inventory_locations')
			->where('location_type', 'admin')
			->group_start()
				->where('location_ref_id', 0)
				->or_where('location_ref_id IS NULL', NULL, FALSE)
			->group_end()
			->order_by('id', 'ASC')
			->limit(1)
			->get()
			->row_array();
		if (!empty($row['id'])) {
			return (int)$row['id'];
		}
		$this->db->insert('inventory_locations', array(
			'location_type' => 'admin',
			'location_ref_id' => 0,
			'name' => 'Main Admin Stock',
			'is_active' => 1
		));
		return (int)$this->db->insert_id();
	}

	/**
	 * All Main Admin location ids (handles accidental duplicates).
	 * @return int[]
	 */
	protected function get_all_admin_stock_location_ids()
	{
		$ids = array();
		if (!$this->db->table_exists('inventory_locations')) {
			return $ids;
		}
		$rows = $this->db
			->select('id')
			->from('inventory_locations')
			->where('location_type', 'admin')
			->group_start()
				->where('location_ref_id', 0)
				->or_where('location_ref_id IS NULL', NULL, FALSE)
			->group_end()
			->order_by('id', 'ASC')
			->get()
			->result_array();
		foreach ($rows as $r) {
			$ids[] = (int)$r['id'];
		}
		if (empty($ids)) {
			$one = $this->get_main_admin_stock_location_id();
			if ($one > 0) {
				$ids[] = $one;
			}
		}
		return $ids;
	}

	/**
	 * Move older PR stock that was incorrectly posted to Main Admin onto the PR warehouse.
	 * Uses receipt line totals (reliable) and also rewrites leftover purchase_receipt movements.
	 */
	public function reassignPurchaseReceiptStockToWarehouses()
	{
		if (!$this->db->table_exists('inventory_stock_snapshot')
			|| !$this->db->table_exists('erp_purchase_receipts')
			|| !$this->db->table_exists('erp_purchase_receipt_items')
			|| !$this->db->table_exists('inventory_locations')) {
			return;
		}

		$admin_ids = $this->get_all_admin_stock_location_ids();
		if (empty($admin_ids)) {
			return;
		}

		$this->load->model('Pos_books_model');

		// Sum received qty per warehouse + product from posted PRs.
		$rows = $this->db
			->select('pr.warehouse_id, pr.vendor_id, pri.product_id, SUM(pri.receive_qty) AS qty', FALSE)
			->from('erp_purchase_receipt_items pri')
			->join('erp_purchase_receipts pr', 'pr.id = pri.receipt_id', 'inner')
			->where('pri.product_id >', 0)
			->where('pri.receive_qty >', 0)
			->where('pr.warehouse_id >', 0)
			->group_by(array('pr.warehouse_id', 'pr.vendor_id', 'pri.product_id'))
			->get()
			->result_array();

		$loc_cache = array();
		foreach ($rows as $r) {
			$warehouse_id = (int)$r['warehouse_id'];
			$product_id = (int)$r['product_id'];
			$needed = (float)$r['qty'];
			$owner_vendor_id = (int)$r['vendor_id'];
			if ($warehouse_id <= 0 || $product_id <= 0 || $needed <= 0) {
				continue;
			}
			if (!isset($loc_cache[$warehouse_id])) {
				$loc_cache[$warehouse_id] = $this->resolve_receipt_stock_location_id(
					array('warehouse_id' => $warehouse_id),
					$owner_vendor_id
				);
			}
			$warehouse_location_id = (int)$loc_cache[$warehouse_id];
			if ($warehouse_location_id <= 0 || in_array($warehouse_location_id, $admin_ids, TRUE)) {
				continue;
			}

			$already = $this->snapshot_qty_at_location($product_id, $warehouse_location_id);
			$still_need = $needed - $already;
			if ($still_need <= 0) {
				continue;
			}

			foreach ($admin_ids as $admin_id) {
				if ($still_need <= 0) {
					break;
				}
				$moved = $this->transfer_stock_qty(
					$product_id,
					$still_need,
					(int)$admin_id,
					$warehouse_location_id,
					$owner_vendor_id,
					'WH' . $warehouse_id
				);
				$still_need -= $moved;
			}
		}

		// Rewrite leftover purchase_receipt movements still pointing at admin.
		if ($this->db->table_exists('inventory_stock_movements')) {
			$movements = $this->db
				->select('id, external_ref, remarks')
				->from('inventory_stock_movements')
				->where('movement_type', 'purchase_receipt')
				->where_in('location_id', $admin_ids)
				->where('qty_delta >', 0)
				->limit(2000)
				->get()
				->result_array();
			foreach ($movements as $mv) {
				$parts = explode(':', (string)$mv['external_ref']);
				if (count($parts) < 3 || strtoupper($parts[0]) !== 'PR') {
					continue;
				}
				$pr_no = trim((string)$parts[1]);
				$pr = $this->db->select('warehouse_id, vendor_id')->from('erp_purchase_receipts')
					->where('pr_no', $pr_no)->limit(1)->get()->row_array();
				if (empty($pr['warehouse_id'])) {
					continue;
				}
				$wid = (int)$pr['warehouse_id'];
				if (!isset($loc_cache[$wid])) {
					$loc_cache[$wid] = $this->resolve_receipt_stock_location_id(
						array('warehouse_id' => $wid),
						isset($pr['vendor_id']) ? (int)$pr['vendor_id'] : 0
					);
				}
				$wlid = (int)$loc_cache[$wid];
				if ($wlid <= 0 || in_array($wlid, $admin_ids, TRUE)) {
					continue;
				}
				$this->db->where('id', (int)$mv['id'])->update('inventory_stock_movements', array(
					'location_id' => $wlid,
					'remarks' => trim((string)$mv['remarks'] . ' [reassigned to warehouse]')
				));
			}
		}
	}

	/**
	 * Snapshot qty for a product at a location (book / default-ish variation rows).
	 */
	protected function snapshot_qty_at_location($product_id, $location_id)
	{
		$product_id = (int)$product_id;
		$location_id = (int)$location_id;
		if ($product_id <= 0 || $location_id <= 0 || !$this->db->table_exists('inventory_stock_snapshot')) {
			return 0.0;
		}
		$row = $this->db
			->select('SUM(qty_available) AS qty', FALSE)
			->from('inventory_stock_snapshot')
			->where('location_id', $location_id)
			->where('item_type', 'book')
			->where('item_ref_id', $product_id)
			->group_start()
				->where('variation_key', 'default')
				->or_where('variation_key IS NULL', NULL, FALSE)
				->or_where('variation_key', '')
			->group_end()
			->get()
			->row_array();
		return $row && $row['qty'] !== NULL ? (float)$row['qty'] : 0.0;
	}

	/**
	 * Transfer qty between two inventory locations for a book product.
	 * Pulls from any matching snapshot rows at the source location.
	 * @return float qty actually moved
	 */
	protected function transfer_stock_qty($product_id, $qty, $from_location_id, $to_location_id, $owner_vendor_id, $pr_no = '')
	{
		$product_id = (int)$product_id;
		$qty = (float)$qty;
		$from_location_id = (int)$from_location_id;
		$to_location_id = (int)$to_location_id;
		if ($product_id <= 0 || $qty <= 0 || $from_location_id <= 0 || $to_location_id <= 0 || $from_location_id === $to_location_id) {
			return 0.0;
		}

		$item_type = 'book';
		$variation_key = 'default';
		$school_id = 0;
		$branch_id = 0;

		$from_rows = $this->db
			->select('id, qty_available, variation_key, school_id, branch_id')
			->from('inventory_stock_snapshot')
			->where('location_id', $from_location_id)
			->where('item_type', $item_type)
			->where('item_ref_id', $product_id)
			->group_start()
				->where('variation_key', 'default')
				->or_where('variation_key IS NULL', NULL, FALSE)
				->or_where('variation_key', '')
			->group_end()
			->order_by('id', 'ASC')
			->get()
			->result_array();

		$remaining = $qty;
		$moved_total = 0.0;
		$from_before_total = 0.0;
		foreach ($from_rows as $fr) {
			$from_before_total += (float)$fr['qty_available'];
		}

		foreach ($from_rows as $fr) {
			if ($remaining <= 0) {
				break;
			}
			$have = (float)$fr['qty_available'];
			if ($have <= 0) {
				continue;
			}
			$take = min($remaining, $have);
			$this->db->where('id', (int)$fr['id'])->update('inventory_stock_snapshot', array(
				'qty_available' => $have - $take
			));
			$remaining -= $take;
			$moved_total += $take;
		}

		if ($moved_total <= 0) {
			return 0.0;
		}

		$to = $this->db
			->where('location_id', $to_location_id)
			->where('item_type', $item_type)
			->where('item_ref_id', $product_id)
			->where('variation_key', $variation_key)
			->where('school_id', $school_id)
			->where('branch_id', $branch_id)
			->limit(1)
			->get('inventory_stock_snapshot')
			->row_array();
		$to_before = $to ? (float)$to['qty_available'] : 0.0;
		$to_after = $to_before + $moved_total;
		if (!empty($to['id'])) {
			$this->db->where('id', (int)$to['id'])->update('inventory_stock_snapshot', array('qty_available' => $to_after));
		} else {
			$this->db->insert('inventory_stock_snapshot', array(
				'location_id' => $to_location_id,
				'item_type' => $item_type,
				'item_ref_id' => $product_id,
				'variation_key' => $variation_key,
				'school_id' => $school_id,
				'branch_id' => $branch_id,
				'qty_available' => $to_after
			));
		}

		if ($this->db->table_exists('inventory_stock_movements')) {
			// uniq_external_ref requires a distinct value per movement row.
			$stamp = str_replace('.', '', uniqid('', TRUE));
			$base = 'PR-REASSIGN:' . $pr_no . ':' . $product_id . ':' . $stamp;
			$ref_out = substr($base . ':OUT', 0, 120);
			$ref_in = substr($base . ':IN', 0, 120);
			try {
				$this->db->insert('inventory_stock_movements', array(
					'movement_type' => 'transfer_out',
					'external_ref' => $ref_out,
					'location_id' => $from_location_id,
					'item_type' => $item_type,
					'item_ref_id' => $product_id,
					'variation_key' => $variation_key,
					'school_id' => $school_id,
					'branch_id' => $branch_id,
					'qty_delta' => -$moved_total,
					'qty_before' => $from_before_total,
					'qty_after' => $from_before_total - $moved_total,
					'actor_type' => 'system',
					'actor_id' => (int)$owner_vendor_id,
					'remarks' => 'Reassign PR stock from Main Admin to warehouse'
				));
				$this->db->insert('inventory_stock_movements', array(
					'movement_type' => 'transfer_in',
					'external_ref' => $ref_in,
					'location_id' => $to_location_id,
					'item_type' => $item_type,
					'item_ref_id' => $product_id,
					'variation_key' => $variation_key,
					'school_id' => $school_id,
					'branch_id' => $branch_id,
					'qty_delta' => $moved_total,
					'qty_before' => $to_before,
					'qty_after' => $to_after,
					'actor_type' => 'system',
					'actor_id' => (int)$owner_vendor_id,
					'remarks' => 'Reassign PR stock from Main Admin to warehouse'
				));
			} catch (Exception $e) {
				// Snapshot already updated; don't block page load on ledger uniqueness issues.
				log_message('error', 'transfer_stock_qty movement insert: ' . $e->getMessage());
			}
		}

		return $moved_total;
	}

	protected function stock_identity_for_product($product_id)
	{
		$item_type = 'book';
		$item_ref_id = (int)$product_id;
		$variation_key = 'default';
		$school_id = 0;
		$branch_id = 0;
		if ($this->db->table_exists('erp_products')) {
			$prod = $this->db->select('id,type,legacy_id,legacy_table')
				->from('erp_products')
				->where('id', (int)$product_id)
				->limit(1)
				->get()
				->row_array();
			if (!empty($prod)) {
				$ptype = strtolower((string)$prod['type']);
				$legacy_id = (int)$prod['legacy_id'];
				$legacy_table = strtolower((string)$prod['legacy_table']);
				if (($ptype === 'uniform' || $ptype === 'shoe' || $legacy_table === 'erp_uniforms') && $legacy_id > 0) {
					$item_type = 'uniform';
					$item_ref_id = $legacy_id;
					if ($this->db->table_exists('erp_uniforms')) {
						$u = $this->db->select('school_id,branch_id')->from('erp_uniforms')->where('id', $legacy_id)->limit(1)->get()->row_array();
						if ($u) {
							$school_id = isset($u['school_id']) ? (int)$u['school_id'] : 0;
							$branch_id = isset($u['branch_id']) ? (int)$u['branch_id'] : 0;
						}
					}
				}
			}
		}
		return array(
			'item_type' => $item_type,
			'item_ref_id' => $item_ref_id,
			'variation_key' => $variation_key,
			'school_id' => $school_id,
			'branch_id' => $branch_id
		);
	}

	public function stock_qty_at_receipt_location($product_id, $receipt, $owner_vendor_id)
	{
		$location_id = $this->resolve_receipt_stock_location_id($receipt, (int)$owner_vendor_id);
		if ($location_id <= 0 || (int)$product_id <= 0 || !$this->db->table_exists('inventory_stock_snapshot')) {
			return 0.0;
		}
		$id = $this->stock_identity_for_product((int)$product_id);
		$row = $this->db
			->select('qty_available')
			->where('location_id', $location_id)
			->where('item_type', $id['item_type'])
			->where('item_ref_id', $id['item_ref_id'])
			->where('variation_key', $id['variation_key'])
			->where('school_id', $id['school_id'])
			->where('branch_id', $id['branch_id'])
			->limit(1)
			->get('inventory_stock_snapshot')
			->row_array();
		return $row ? (float)$row['qty_available'] : 0.0;
	}

	/**
	 * Add or remove stock. Negative qty fails when the location does not hold enough.
	 */
	public function adjust_stock_qty($product_id, $qty, $owner_vendor_id, $movement_type, $external_ref, $remarks, $location_id = 0)
	{
		if (!$this->db->table_exists('inventory_stock_snapshot') || !$this->db->table_exists('inventory_stock_movements')) {
			return array('ok' => FALSE, 'message' => 'Stock tables are missing.');
		}
		$location_id = (int)$location_id;
		if ($location_id <= 0) {
			$location_id = $this->get_main_admin_stock_location_id();
		}
		$qty = (float)$qty;
		if ($location_id <= 0 || (int)$product_id <= 0 || abs($qty) < 0.0001) {
			return array('ok' => FALSE, 'message' => 'Invalid stock adjustment.');
		}
		$id = $this->stock_identity_for_product((int)$product_id);
		$existing = $this->db
			->where('location_id', $location_id)
			->where('item_type', $id['item_type'])
			->where('item_ref_id', $id['item_ref_id'])
			->where('variation_key', $id['variation_key'])
			->where('school_id', $id['school_id'])
			->where('branch_id', $id['branch_id'])
			->limit(1)
			->get('inventory_stock_snapshot')
			->row_array();
		$before = $existing ? (float)$existing['qty_available'] : 0.0;
		$after = $before + $qty;
		if ($after < -0.0001) {
			return array('ok' => FALSE, 'message' => 'Stock is lower than the quantity to reverse.', 'available' => $before);
		}
		if ($after < 0) {
			$after = 0.0;
		}
		if (!empty($existing['id'])) {
			$this->db->where('id', (int)$existing['id'])->update('inventory_stock_snapshot', array('qty_available' => $after));
		} else {
			$this->db->insert('inventory_stock_snapshot', array(
				'location_id' => $location_id,
				'item_type' => $id['item_type'],
				'item_ref_id' => $id['item_ref_id'],
				'variation_key' => $id['variation_key'],
				'school_id' => $id['school_id'],
				'branch_id' => $id['branch_id'],
				'qty_available' => $after
			));
		}
		$this->db->insert('inventory_stock_movements', array(
			'movement_type' => $movement_type,
			'external_ref' => substr((string)$external_ref, 0, 120),
			'location_id' => $location_id,
			'item_type' => $id['item_type'],
			'item_ref_id' => $id['item_ref_id'],
			'variation_key' => $id['variation_key'],
			'school_id' => $id['school_id'],
			'branch_id' => $id['branch_id'],
			'qty_delta' => $qty,
			'qty_before' => $before,
			'qty_after' => $after,
			'actor_type' => 'vendor_admin',
			'actor_id' => (int)$owner_vendor_id,
			'remarks' => $remarks
		));
		return array('ok' => TRUE, 'before' => $before, 'after' => $after, 'location_id' => $location_id);
	}

	public function add_stock_qty($product_id, $qty, $owner_vendor_id, $movement_type, $external_ref, $remarks, $location_id = 0)
	{
		if (!$this->db->table_exists('inventory_stock_snapshot') || !$this->db->table_exists('inventory_stock_movements')) {
			return FALSE;
		}
		$location_id = (int)$location_id;
		if ($location_id <= 0) {
			$location_id = $this->get_main_admin_stock_location_id();
		}
		if ($location_id <= 0 || $product_id <= 0 || $qty <= 0) {
			return FALSE;
		}
		$ident = $this->stock_identity_for_product((int)$product_id);
		$item_type = $ident['item_type'];
		$item_ref_id = $ident['item_ref_id'];
		$variation_key = $ident['variation_key'];
		$school_id = $ident['school_id'];
		$branch_id = $ident['branch_id'];

		$existing = $this->db
			->where('location_id', $location_id)
			->where('item_type', $item_type)
			->where('item_ref_id', $item_ref_id)
			->where('variation_key', $variation_key)
			->where('school_id', $school_id)
			->where('branch_id', $branch_id)
			->limit(1)
			->get('inventory_stock_snapshot')
			->row_array();
		$before = $existing ? (float)$existing['qty_available'] : 0.0;
		$after = $before + (float)$qty;

		if (!empty($existing['id'])) {
			$this->db->where('id', (int)$existing['id'])->update('inventory_stock_snapshot', array('qty_available' => $after));
		} else {
			$this->db->insert('inventory_stock_snapshot', array(
				'location_id' => $location_id,
				'item_type' => $item_type,
				'item_ref_id' => $item_ref_id,
				'variation_key' => $variation_key,
				'school_id' => $school_id,
				'branch_id' => $branch_id,
				'qty_available' => $after
			));
		}

		$this->db->insert('inventory_stock_movements', array(
			'movement_type' => $movement_type,
			'external_ref' => substr((string)$external_ref, 0, 120),
			'location_id' => $location_id,
			'item_type' => $item_type,
			'item_ref_id' => $item_ref_id,
			'variation_key' => $variation_key,
			'school_id' => $school_id,
			'branch_id' => $branch_id,
			'qty_delta' => (float)$qty,
			'qty_before' => $before,
			'qty_after' => $after,
			'actor_type' => 'vendor_admin',
			'actor_id' => (int)$owner_vendor_id,
			'remarks' => $remarks
		));
		return TRUE;
	}

	public function replace_purchase_receipt_items($receipt_id, $items)
	{
		$receipt_id = (int)$receipt_id;
		if ($receipt_id <= 0) {
			return FALSE;
		}
		$this->db->where('receipt_id', $receipt_id)->delete('erp_purchase_receipt_items');
		foreach ($items as $item) {
			$item['receipt_id'] = $receipt_id;
			$item = $this->filter_row_to_table($item, 'erp_purchase_receipt_items');
			$this->db->insert('erp_purchase_receipt_items', $item);
		}
		return TRUE;
	}

	public function soft_delete_purchase_receipt($receipt_id, $owner_vendor_id)
	{
		$this->ensureTables();
		$receipt = $this->get_purchase_receipt((int)$receipt_id, (int)$owner_vendor_id);
		if (!$receipt) {
			return array('ok' => FALSE, 'message' => 'Purchase receipt not found.');
		}
		$location_id = $this->resolve_receipt_stock_location_id($receipt, (int)$owner_vendor_id);
		$stock_log = array();
		$this->db->trans_begin();
		foreach ($receipt['items'] as $line) {
			$product_id = !empty($line['product_id']) ? (int)$line['product_id'] : 0;
			$qty = (float)$line['receive_qty'];
			if ($product_id <= 0 || $qty <= 0) {
				continue;
			}
			$ext = 'PRDEL:' . $receipt['pr_no'] . ':' . $product_id . ':' . str_replace('.', '', uniqid('', TRUE));
			$moved = $this->adjust_stock_qty(
				$product_id,
				-$qty,
				(int)$owner_vendor_id,
				'purchase_receipt_reverse',
				$ext,
				'Purchase receipt deleted ' . $receipt['pr_no'],
				$location_id
			);
			if (empty($moved['ok'])) {
				$this->db->trans_rollback();
				$avail = isset($moved['available']) ? $moved['available'] : 0;
				return array(
					'ok' => FALSE,
					'message' => 'Cannot delete ' . $receipt['pr_no'] . '. Stock for ' . $line['product_name'] . ' is ' . $avail . ', less than received qty ' . $qty . '.'
				);
			}
			$stock_label = $line['product_name'];
			if (!empty($line['school_name'])) {
				$stock_label .= ' (' . $line['school_name'] . ')';
			}
			$stock_log[] = array(
				'product' => $stock_label,
				'qty' => $qty,
				'stock_before' => $moved['before'],
				'stock_after' => $moved['after']
			);
		}
		$now = date('Y-m-d H:i:s');
		$upd = array('status' => 'deleted', 'updated_at' => $now);
		if ($this->db->field_exists('deleted_at', 'erp_purchase_receipts')) {
			$upd['deleted_at'] = $now;
		}
		$upd = $this->filter_row_to_table($upd, 'erp_purchase_receipts');
		$this->db->where('id', (int)$receipt['id'])->where('vendor_id', (int)$owner_vendor_id)->update('erp_purchase_receipts', $upd);
		$this->refresh_po_receive_status((int)$receipt['po_id'], (int)$owner_vendor_id);
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return array('ok' => FALSE, 'message' => 'Failed to delete purchase receipt.');
		}
		$this->db->trans_commit();
		return array('ok' => TRUE, 'receipt' => $receipt, 'stock' => $stock_log);
	}
}
