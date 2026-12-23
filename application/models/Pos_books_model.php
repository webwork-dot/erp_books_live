<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * POS for Books — vendor web counter model.
 * Products: textbook, notebook, stationery, individual + booksets.
 */
class Pos_books_model extends CI_Model
{
	/**
	 * Strip internal labels like "(with products)" from bookset titles.
	 *
	 * @param	string	$name
	 * @return	string
	 */
	public function sanitize_bookset_display_name($name)
	{
		$name = trim((string) $name);
		if ($name === '') {
			return '';
		}
		$name = preg_replace('/\s*\((with|without)\s+products\)\s*/iu', ' ', $name);
		$name = preg_replace('/\s+/u', ' ', $name);
		$name = trim($name);
		if ($name === '') {
			return '';
		}
		// Title-case words and segments split by hyphen/underscore/slash.
		$name = mb_strtolower($name, 'UTF-8');
		$name = preg_replace_callback('/(^|[\s\-_\/])(\p{L})/u', function ($m) {
			return $m[1] . mb_strtoupper($m[2], 'UTF-8');
		}, $name);
		return $name;
	}

	/**
	 * Per-request cache of table column names (flipped map) to avoid repeated
	 * field_exists() / SHOW COLUMNS calls inside checkout/update loops.
	 *
	 * @param	string	$table
	 * @return	array	column_name => true
	 */
	private function get_field_map($table)
	{
		static $cache = array();
		$db_name = (isset($this->db->database) && $this->db->database !== '') ? (string)$this->db->database : 'default';
		$key = $db_name . '.' . $table;
		if (!isset($cache[$key])) {
			$fields = $this->db->list_fields($table);
			$cache[$key] = is_array($fields) ? array_fill_keys($fields, TRUE) : array();
		}
		return $cache[$key];
	}

	public function ensureSchema()
	{
		$this->load->model('Tenant_model');
		// Prefer CI DB connection wrapper for stock tables when available.
		if (method_exists($this->Tenant_model, 'ensureStockManagementTablesForDatabase')
			&& !empty($this->db->database)) {
			$this->Tenant_model->ensureStockManagementTablesForDatabase($this->db->database);
		}

		if ($this->db->table_exists('tbl_order_details')) {
			if (!$this->db->field_exists('pos_location_id', 'tbl_order_details')) {
				$this->db->query("ALTER TABLE `tbl_order_details` ADD COLUMN `pos_location_id` INT(11) NULL DEFAULT NULL");
			}
			if (!$this->db->field_exists('stall_name', 'tbl_order_details')) {
				$this->db->query("ALTER TABLE `tbl_order_details` ADD COLUMN `stall_name` VARCHAR(160) NULL DEFAULT NULL");
			}
			if (!$this->db->field_exists('stall_id', 'tbl_order_details')) {
				$after_stall = $this->db->field_exists('stall_name', 'tbl_order_details') ? ' AFTER `stall_name`' : '';
				$this->db->query("ALTER TABLE `tbl_order_details` ADD COLUMN `stall_id` INT(11) NULL DEFAULT NULL COMMENT 'Warehouse/stall id when delivery_mode=stall'" . $after_stall);
			}
			if (!$this->db->field_exists('pos_sale_ref', 'tbl_order_details')) {
				$this->db->query("ALTER TABLE `tbl_order_details` ADD COLUMN `pos_sale_ref` VARCHAR(80) NULL DEFAULT NULL AFTER `order_unique_id`");
				// Unique only for non-null values in MySQL/MariaDB (multiple NULLs allowed).
				$idx = $this->db->query("SHOW INDEX FROM `tbl_order_details` WHERE Key_name = 'uniq_pos_sale_ref'");
				if (!$idx || $idx->num_rows() === 0) {
					$this->db->query("ALTER TABLE `tbl_order_details` ADD UNIQUE KEY `uniq_pos_sale_ref` (`pos_sale_ref`)");
				}
			}
			// Order channel: web (website) | pos (POS for Books / counter) | app
			if (!$this->db->field_exists('source', 'tbl_order_details')) {
				$after = $this->db->field_exists('order_type', 'tbl_order_details') ? ' AFTER `order_type`' : '';
				$this->db->query("ALTER TABLE `tbl_order_details` ADD COLUMN `source` VARCHAR(20) NOT NULL DEFAULT 'web' COMMENT 'web=website, pos=POS counter, app=mobile'" . $after);
			}
			// Who marked delivery (POS Delivery + pay now / counter handoff)
			if (!$this->db->field_exists('delivered_by_user_id', 'tbl_order_details')) {
				$after = $this->db->field_exists('delivery_date', 'tbl_order_details') ? ' AFTER `delivery_date`' : '';
				$this->db->query("ALTER TABLE `tbl_order_details` ADD COLUMN `delivered_by_user_id` INT UNSIGNED NULL DEFAULT NULL COMMENT 'Staff user id who marked delivered'" . $after);
			}
			if (!$this->db->field_exists('delivered_by_name', 'tbl_order_details')) {
				$after = $this->db->field_exists('delivered_by_user_id', 'tbl_order_details') ? ' AFTER `delivered_by_user_id`' : '';
				$this->db->query("ALTER TABLE `tbl_order_details` ADD COLUMN `delivered_by_name` VARCHAR(150) NULL DEFAULT NULL COMMENT 'Staff name who marked delivered'" . $after);
			}
		}

		if (!$this->db->table_exists('erp_pos_activity_log')) {
			$this->db->query("CREATE TABLE IF NOT EXISTS `erp_pos_activity_log` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`entity_type` VARCHAR(40) NOT NULL,
				`entity_id` INT UNSIGNED DEFAULT NULL,
				`entity_label` VARCHAR(255) DEFAULT NULL,
				`action` VARCHAR(40) NOT NULL,
				`action_label` VARCHAR(255) DEFAULT NULL,
				`sale_mode` VARCHAR(40) DEFAULT NULL,
				`actor_id` INT UNSIGNED DEFAULT NULL,
				`actor_name` VARCHAR(150) DEFAULT NULL,
				`meta_json` TEXT DEFAULT NULL,
				`ip_address` VARCHAR(45) DEFAULT NULL,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_vendor_id` (`vendor_id`),
				KEY `idx_entity` (`entity_type`,`entity_id`),
				KEY `idx_sale_mode` (`sale_mode`),
				KEY `idx_created_at` (`created_at`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
		}

		// Ordered bookset component products (used by order view + print receipt)
		if (!$this->db->table_exists('tbl_order_bookset_products')) {
			$this->db->query("CREATE TABLE IF NOT EXISTS `tbl_order_bookset_products` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`order_id` INT(11) NOT NULL COMMENT 'Order ID from tbl_order_details',
				`order_item_id` INT(11) NOT NULL COMMENT 'Order item ID from tbl_order_items',
				`package_id` INT(11) NOT NULL COMMENT 'Package ID from erp_bookset_packages',
				`package_name` VARCHAR(255) NOT NULL COMMENT 'Package name at time of order',
				`package_price` DECIMAL(10,2) DEFAULT 0.00 COMMENT 'Package price at time of order',
				`product_type` VARCHAR(50) NOT NULL COMMENT 'Type: textbook, notebook, stationery',
				`product_id` INT(11) NOT NULL COMMENT 'Product ID (textbook_id, notebook_id, or stationery_id)',
				`product_name` VARCHAR(500) NOT NULL COMMENT 'Product name at time of order',
				`product_sku` VARCHAR(255) DEFAULT NULL COMMENT 'Product SKU',
				`product_isbn` VARCHAR(255) DEFAULT NULL COMMENT 'Product ISBN',
				`quantity` INT(11) DEFAULT 1 COMMENT 'Quantity of this product',
				`unit_price` DECIMAL(10,2) DEFAULT 0.00 COMMENT 'Unit price at time of order',
				`total_price` DECIMAL(10,2) DEFAULT 0.00 COMMENT 'Total price (unit_price * quantity)',
				`weight` DECIMAL(10,2) DEFAULT 0.00 COMMENT 'Product weight',
				`created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_order_id` (`order_id`),
				KEY `idx_order_item_id` (`order_item_id`),
				KEY `idx_package_id` (`package_id`),
				KEY `idx_product_type_id` (`product_type`, `product_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Individual products from bookset packages in orders'");
		}
	}

	/**
	 * Write a POS activity log row (and mirror to sys_activity_log when available).
	 * $meta may include actor_name to avoid cross-DB user lookups.
	 */
	public function log_activity($owner_vendor_id, $actor_id, $action, $action_label, $meta = array(), $entity = array())
	{
		$owner_vendor_id = (int)$owner_vendor_id;
		$actor_id = (int)$actor_id;
		$action = trim((string)$action);
		$action_label = trim((string)$action_label);
		if ($owner_vendor_id <= 0 || $action === '') {
			return FALSE;
		}

		$actor_name = '';
		if (!empty($meta['actor_name'])) {
			$actor_name = trim((string)$meta['actor_name']);
		}
		if ($actor_name === '' && $this->db->table_exists('erp_vendors')) {
			$v = $this->db->select('name')->where('id', $owner_vendor_id)->get('erp_vendors')->row_array();
			if (!empty($v['name'])) {
				$actor_name = (string)$v['name'];
			}
		}

		$sale_mode = isset($meta['sale_mode']) ? (string)$meta['sale_mode'] : NULL;
		$entity_type = isset($entity['type']) ? (string)$entity['type'] : 'pos_sale';
		$entity_id = isset($entity['id']) ? (int)$entity['id'] : NULL;
		$entity_label = isset($entity['label']) ? (string)$entity['label'] : NULL;
		$ip = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : NULL;

		$ok = FALSE;
		if ($this->db->table_exists('erp_pos_activity_log')) {
			$ok = (bool)$this->db->insert('erp_pos_activity_log', array(
				'vendor_id' => $owner_vendor_id,
				'entity_type' => $entity_type,
				'entity_id' => $entity_id > 0 ? $entity_id : NULL,
				'entity_label' => $entity_label,
				'action' => $action,
				'action_label' => $action_label !== '' ? $action_label : $action,
				'sale_mode' => $sale_mode,
				'actor_id' => $actor_id > 0 ? $actor_id : NULL,
				'actor_name' => $actor_name !== '' ? $actor_name : NULL,
				'meta_json' => !empty($meta) ? json_encode($meta) : NULL,
				'ip_address' => $ip,
				'created_at' => date('Y-m-d H:i:s')
			));
		}

		$this->load->model('Activity_log_model');
		$this->Activity_log_model->log(array(
			'module' => 'pos_books',
			'action' => $action,
			'action_label' => $action_label !== '' ? $action_label : $action,
			'actor_id' => $actor_id > 0 ? $actor_id : $owner_vendor_id,
			'actor_name' => $actor_name,
			'actor_role' => 'vendor',
			'reference_type' => $entity_type,
			'reference_id' => $entity_id > 0 ? $entity_id : NULL,
			'reference_label' => $entity_label,
			'meta' => $meta,
			'ip_address' => $ip
		));

		return $ok;
	}

	public function get_locations()
	{
		$out = array();
		if (!$this->db->table_exists('inventory_locations')) {
			return $out;
		}

		// Warehouses first (Purchase In)
		if ($this->db->table_exists('erp_purchase_warehouses')) {
			$this->db->reset_query();
			$rows = $this->db
				->select('erp_purchase_warehouses.id, erp_purchase_warehouses.warehouse_name')
				->from('erp_purchase_warehouses')
				->where('erp_purchase_warehouses.status', 1)
				->order_by('erp_purchase_warehouses.warehouse_name', 'ASC')
				->get()
				->result_array();
			foreach ($rows as $w) {
				$lid = $this->get_or_create_warehouse_location_id((int)$w['id'], (string)$w['warehouse_name']);
				if ($lid > 0) {
					$out[] = array(
						'id' => $lid,
						'name' => (string)$w['warehouse_name'],
						'location_type' => 'warehouse',
						'location_ref_id' => (int)$w['id']
					);
				}
			}
		}

		// Stock is warehouse-only (no Main Admin Stock in POS pickers)
		return $out;
	}

	public function get_or_create_admin_location_id()
	{
		if (!$this->db->table_exists('inventory_locations')) {
			return 0;
		}
		// Prefer a single canonical admin row (lowest id) to avoid duplicates.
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
			'school_id' => 0,
			'branch_id' => 0,
			'name' => 'Main Admin Stock',
			'is_active' => 1
		));
		return (int)$this->db->insert_id();
	}

	public function get_or_create_warehouse_location_id($warehouse_id, $warehouse_name = '')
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
			->limit(1)
			->get()
			->row_array();
		if (!empty($row['id'])) {
			return (int)$row['id'];
		}
		$name = trim((string)$warehouse_name);
		if ($name === '') {
			$name = 'Warehouse #' . $warehouse_id;
		}
		$this->db->insert('inventory_locations', array(
			'location_type' => 'warehouse',
			'location_ref_id' => $warehouse_id,
			'name' => $name,
			'is_active' => 1
		));
		return (int)$this->db->insert_id();
	}

	public function get_stock_qty($location_id, $product_id)
	{
		$location_id = (int)$location_id;
		$product_id = (int)$product_id;
		if ($product_id <= 0 || !$this->db->table_exists('inventory_stock_snapshot')) {
			return 0.0;
		}

		$this->db->select('SUM(qty_available) AS qty', FALSE);
		$this->db->from('inventory_stock_snapshot');
		$this->db->where('item_type', 'book');
		$this->db->where('item_ref_id', $product_id);
		$this->db->group_start();
			$this->db->where('variation_key', 'default');
			$this->db->or_where('variation_key IS NULL', NULL, FALSE);
			$this->db->or_where('variation_key', '');
		$this->db->group_end();
		if ($location_id > 0) {
			$this->db->where('location_id', $location_id);
		}
		$row = $this->db->get()->row_array();
		return $row && $row['qty'] !== NULL ? (float)$row['qty'] : 0.0;
	}

	/**
	 * Stock breakdown by warehouse/location for a product.
	 * @return array [ ['location_id'=>, 'name'=>, 'location_type'=>, 'qty'=>], ... ]
	 */
	public function get_stock_by_location($product_id, $locations = NULL)
	{
		$product_id = (int)$product_id;
		if ($product_id <= 0 || !$this->db->table_exists('inventory_stock_snapshot')) {
			return array();
		}
		if ($locations === NULL) {
			$locations = $this->get_locations();
		}
		if (empty($locations)) {
			return array();
		}

		$loc_ids = array();
		$loc_map = array();
		foreach ($locations as $loc) {
			$lid = (int)$loc['id'];
			if ($lid <= 0) {
				continue;
			}
			$loc_ids[] = $lid;
			$loc_map[$lid] = $loc;
		}
		if (empty($loc_ids)) {
			return array();
		}

		$rows = $this->db
			->select('location_id, SUM(qty_available) AS qty', FALSE)
			->from('inventory_stock_snapshot')
			->where('item_type', 'book')
			->where('item_ref_id', $product_id)
			->where_in('location_id', $loc_ids)
			->group_by('location_id')
			->get()
			->result_array();

		$qty_map = array();
		foreach ($rows as $r) {
			$qty_map[(int)$r['location_id']] = (float)$r['qty'];
		}

		$out = array();
		foreach ($loc_ids as $lid) {
			$qty = isset($qty_map[$lid]) ? (float)$qty_map[$lid] : 0.0;
			$out[] = array(
				'location_id' => $lid,
				'name' => isset($loc_map[$lid]['name']) ? (string)$loc_map[$lid]['name'] : ('Location #' . $lid),
				'location_type' => isset($loc_map[$lid]['location_type']) ? (string)$loc_map[$lid]['location_type'] : '',
				'qty' => $qty
			);
		}
		return $out;
	}

	/**
	 * Batch stock breakdown for many products.
	 * @return array product_id => [ ['location_id'=>, 'name'=>, 'location_type'=>, 'qty'=>], ... ]
	 */
	public function get_stock_map_for_products($product_ids, $locations = NULL)
	{
		$map = array();
		$product_ids = array_values(array_unique(array_filter(array_map('intval', (array)$product_ids))));
		if (empty($product_ids) || !$this->db->table_exists('inventory_stock_snapshot')) {
			return $map;
		}
		if ($locations === NULL) {
			$locations = $this->get_locations();
		}
		$loc_ids = array();
		$loc_map = array();
		foreach ((array)$locations as $loc) {
			$lid = (int)$loc['id'];
			if ($lid <= 0) {
				continue;
			}
			$loc_ids[] = $lid;
			$loc_map[$lid] = $loc;
		}
		if (empty($loc_ids)) {
			return $map;
		}

		$rows = $this->db
			->select('item_ref_id, location_id, SUM(qty_available) AS qty', FALSE)
			->from('inventory_stock_snapshot')
			->where('item_type', 'book')
			->where_in('item_ref_id', $product_ids)
			->where_in('location_id', $loc_ids)
			->group_by(array('item_ref_id', 'location_id'))
			->get()
			->result_array();

		$qty_lookup = array();
		foreach ($rows as $r) {
			$qty_lookup[(int)$r['item_ref_id']][(int)$r['location_id']] = (float)$r['qty'];
		}

		foreach ($product_ids as $pid) {
			$stock_by = array();
			foreach ($loc_ids as $lid) {
				$stock_by[] = array(
					'location_id' => $lid,
					'name' => isset($loc_map[$lid]['name']) ? (string)$loc_map[$lid]['name'] : ('Location #' . $lid),
					'location_type' => isset($loc_map[$lid]['location_type']) ? (string)$loc_map[$lid]['location_type'] : '',
					'qty' => isset($qty_lookup[$pid][$lid]) ? (float)$qty_lookup[$pid][$lid] : 0.0
				);
			}
			$map[$pid] = $stock_by;
		}
		return $map;
	}

	public function get_default_product_image_url()
	{
		if (function_exists('get_vendor_favicon_url')) {
			return get_vendor_favicon_url();
		}
		return base_url('assets/template/img/favicon.png');
	}

	public function search_products($q, $location_id = 0, $limit = 500, $type = '', $filters = array())
	{
		$q = trim((string)$q);
		$location_id = (int)$location_id;
		// Browse returns full catalog; typed search can still be large.
		$limit = $q === '' ? max(1, min(2000, (int)$limit)) : max(1, min(500, (int)$limit));
		$type = strtolower(trim((string)$type));
		$allowed = array('textbook', 'notebook', 'stationery', 'individual');
		if ($type !== '' && !in_array($type, $allowed, TRUE)) {
			$type = '';
		}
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
		$in_stock_only = !empty($filters['in_stock_only']);

		if (!$this->db->table_exists('erp_products')) {
			return array();
		}

		$locations = $this->get_locations();
		$has_isbn = $this->db->field_exists('isbn', 'erp_products');
		$has_code = $this->db->field_exists('product_code', 'erp_products');
		$default_image = $this->get_default_product_image_url();

		$select = 'p.id, p.product_name, p.type, p.sku, p.selling_price, p.product_mrp, p.gst, p.hsn';
		if ($has_isbn) {
			$select .= ', p.isbn';
		}
		if ($has_code) {
			$select .= ', p.product_code';
		}

		$has_pg_map = $this->db->table_exists('erp_product_grade_mapping');
		$has_pa_map = $this->db->table_exists('erp_product_age_mapping');
		$has_grade_age_col = $this->db->field_exists('grade_age_type', 'erp_products');
		$need_legacy_textbook = ($grade_id > 0 && !$has_pg_map)
			|| ($age_id > 0 && !$has_pa_map)
			|| (($grade_age_type === 'grade' || $grade_age_type === 'age') && !$has_grade_age_col);
		$force_joins = $publisher_id || $board_id || $grade_id || $age_id
			|| $notebook_brand_id || $category_id || $brand_id || $colour_id
			|| $grade_age_type === 'grade' || $grade_age_type === 'age';

		$this->db->select($select, FALSE);
		$this->db->from('erp_products p');
		$this->db->where('p.is_deleted', 0);
		$this->db->where('p.status', 1);
		$this->db->where_in('p.type', $allowed);
		if ($type !== '') {
			$this->db->where('p.type', $type);
		}

		// Unified-first filters (publisher/board/brand/category/colour live on erp_products).
		if ($publisher_id > 0) {
			$this->db->where('p.brand_id', $publisher_id);
		}
		if ($board_id > 0) {
			$this->db->where('p.board_id', $board_id);
		}
		if (($grade_age_type === 'grade' || $grade_age_type === 'age') && $has_grade_age_col) {
			$this->db->where('p.grade_age_type', $grade_age_type);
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
				'inner'
			);
		} elseif ($grade_id > 0 && $this->db->table_exists('erp_textbook_grade_mapping') && $this->db->table_exists('erp_textbooks')) {
			$this->db->join(
				'erp_textbooks tb',
				"tb.id = p.legacy_id AND p.legacy_table = 'erp_textbooks' AND p.type = 'textbook'",
				'inner'
			);
			$this->db->join('erp_textbook_grade_mapping tgm', 'tgm.textbook_id = tb.id AND tgm.grade_id = ' . (int) $grade_id, 'inner');
		}

		if ($age_id > 0 && $has_pa_map) {
			$this->db->join(
				'erp_product_age_mapping pam',
				'pam.product_id = p.id AND pam.age_id = ' . (int) $age_id,
				'inner'
			);
		} elseif ($age_id > 0 && $this->db->table_exists('erp_textbook_age_mapping') && $this->db->table_exists('erp_textbooks')) {
			if ($grade_id <= 0 || $has_pg_map) {
				$this->db->join(
					'erp_textbooks tb',
					"tb.id = p.legacy_id AND p.legacy_table = 'erp_textbooks' AND p.type = 'textbook'",
					'inner'
				);
			}
			$this->db->join('erp_textbook_age_mapping tam', 'tam.textbook_id = tb.id AND tam.age_id = ' . (int) $age_id, 'inner');
		}

		if ($need_legacy_textbook && ($grade_age_type === 'grade' || $grade_age_type === 'age')
			&& $this->db->table_exists('erp_textbooks')) {
			$this->db->join(
				'erp_textbooks tb_gat',
				"tb_gat.id = p.legacy_id AND p.legacy_table = 'erp_textbooks' AND p.type = 'textbook'",
				'inner'
			);
			$this->db->where('tb_gat.grade_age_type', $grade_age_type);
		}

		if ($q !== '') {
			$this->db->group_start();
			$this->db->like('p.product_name', $q);
			$this->db->or_like('p.sku', $q);
			if ($has_isbn) {
				$this->db->or_like('p.isbn', $q);
			}
			if ($has_code) {
				$this->db->or_like('p.product_code', $q);
			}
			$this->db->group_end();
		}

		if ($force_joins) {
			$this->db->group_by('p.id');
		}
		$this->db->order_by('p.product_name', 'ASC');
		$this->db->limit($limit);
		$rows = $this->db->get()->result_array();

		$product_ids = array();
		foreach ($rows as $r) {
			$product_ids[] = (int)$r['id'];
		}
		$image_map = $this->get_main_image_map($product_ids);
		$stock_map = $this->get_stock_map_for_products($product_ids, $locations);

		$out = array();
		$q_lower = strtolower($q);
		foreach ($rows as $r) {
			$price = (float)$r['selling_price'];
			if ($price <= 0) {
				$price = (float)$r['product_mrp'];
			}
			$sku = isset($r['sku']) ? (string)$r['sku'] : '';
			$isbn = isset($r['isbn']) ? (string)$r['isbn'] : '';
			$code = isset($r['product_code']) ? (string)$r['product_code'] : '';
			$exact = ($q !== '' && (
				strtolower($sku) === $q_lower ||
				strtolower($isbn) === $q_lower ||
				strtolower($code) === $q_lower
			));
			$pid = (int)$r['id'];
			$stock_by = isset($stock_map[$pid]) ? $stock_map[$pid] : array();
			$qty = 0.0;
			if ($location_id > 0) {
				foreach ($stock_by as $sb) {
					if ((int)$sb['location_id'] === $location_id) {
						$qty = (float)$sb['qty'];
						break;
					}
				}
			} else {
				foreach ($stock_by as $sb) {
					$qty += (float)$sb['qty'];
				}
			}
			if ($in_stock_only && $qty <= 0) {
				continue;
			}
			$image_url = isset($image_map[$pid]) ? $image_map[$pid] : '';
			if ($image_url === '') {
				$image_url = $default_image;
			}
			$out[] = array(
				'id' => $pid,
				'line_type' => 'product',
				'product_name' => (string)$r['product_name'],
				'type' => (string)$r['type'],
				'sku' => $sku,
				'isbn' => $isbn,
				'product_code' => $code,
				'selling_price' => $price,
				'product_mrp' => (float)$r['product_mrp'],
				'gst' => isset($r['gst']) ? (float)$r['gst'] : 0,
				'hsn' => isset($r['hsn']) ? (string)$r['hsn'] : '',
				'qty_available' => $qty,
				'stock_by_location' => $stock_by,
				'image_url' => $image_url,
				'exact_match' => $exact ? 1 : 0
			);
		}

		usort($out, function ($a, $b) {
			if ($a['exact_match'] !== $b['exact_match']) {
				return $b['exact_match'] - $a['exact_match'];
			}
			return strcasecmp($a['product_name'], $b['product_name']);
		});

		return $out;
	}

	/**
	 * Map product_id => absolute image URL (main image preferred).
	 */
	public function get_main_image_map($product_ids)
	{
		$map = array();
		$product_ids = array_values(array_unique(array_filter(array_map('intval', (array)$product_ids))));
		if (empty($product_ids) || !$this->db->table_exists('erp_product_images')) {
			return $map;
		}

		$rows = $this->db
			->select('product_id, image_path, is_main')
			->from('erp_product_images')
			->where_in('product_id', $product_ids)
			->order_by('is_main', 'DESC')
			->order_by('image_order', 'ASC')
			->order_by('id', 'ASC')
			->get()
			->result_array();

		foreach ($rows as $r) {
			$pid = (int)$r['product_id'];
			if (isset($map[$pid])) {
				continue; // already have preferred (main) image
			}
			$url = $this->resolve_product_image_url(isset($r['image_path']) ? (string)$r['image_path'] : '');
			if ($url !== '') {
				$map[$pid] = $url;
			}
		}
		return $map;
	}

	public function resolve_product_image_url($image_path)
	{
		$image_path = trim((string)$image_path);
		if ($image_path === '') {
			return '';
		}
		if (strpos($image_path, 'http://') === 0 || strpos($image_path, 'https://') === 0) {
			return $image_path;
		}

		// Same resolution as product edit screens: vendor domain + stored path
		if (function_exists('get_vendor_domain_url')) {
			$base = rtrim((string)get_vendor_domain_url(), '/');
			if ($base !== '') {
				return $base . '/' . ltrim($image_path, '/');
			}
		}

		if (strpos($image_path, 'assets/') === 0) {
			return base_url($image_path);
		}
		if (strpos($image_path, 'uploads/') === 0) {
			return base_url('assets/' . $image_path);
		}
		return base_url('assets/uploads/' . ltrim($image_path, '/'));
	}

	public function get_schools()
	{
		if (!$this->db->table_exists('erp_schools')) {
			return array();
		}
		$pay_col = $this->db->field_exists('is_payment_required', 'erp_schools')
			? ', s.is_payment_required'
			: '';
		// Only schools that have at least one active bookset in the CURRENT accounting period (keeps school search useful at POS).
		if ($this->db->table_exists('erp_booksets')) {
			$cur_period = $this->get_current_accounting_period_key();
			$join_cond = "bs.school_id = s.id AND bs.status = 'active'";
			if ($this->db->field_exists('is_deleted', 'erp_booksets')) {
				$join_cond .= " AND bs.is_deleted = 0";
			} elseif ($this->db->field_exists('deleted_at', 'erp_booksets')) {
				$join_cond .= " AND bs.deleted_at IS NULL";
			}
			if ($cur_period !== '' && $this->db->field_exists('accounting_period', 'erp_booksets')) {
				$join_cond .= " AND bs.accounting_period = " . $this->db->escape($cur_period);
			}
			return $this->db
				->select('s.id, s.school_name' . $pay_col)
				->from('erp_schools s')
				->join('erp_booksets bs', $join_cond, 'inner')
				->group_by('s.id')
				->order_by('s.school_name', 'ASC')
				->get()
				->result_array();
		}
		$pay_col_plain = $this->db->field_exists('is_payment_required', 'erp_schools')
			? ', is_payment_required'
			: '';
		return $this->db
			->select('id, school_name' . $pay_col_plain)
			->from('erp_schools')
			->order_by('school_name', 'ASC')
			->get()
			->result_array();
	}

	public function get_boards($school_id = 0)
	{
		$school_id = (int)$school_id;
		if ($school_id <= 0 || !$this->db->table_exists('erp_booksets')) {
			return array();
		}

		// Boards that actually have booksets for this school (erp_school_boards in this ERP).
		$table = '';
		if ($this->db->table_exists('erp_school_boards')) {
			$table = 'erp_school_boards';
		} elseif ($this->db->table_exists('erp_boards')) {
			$table = 'erp_boards';
		}
		if ($table === '') {
			return array();
		}

		$name_col = $this->db->field_exists('board_name', $table) ? 'board_name' : 'name';
		$cur_period = $this->get_current_accounting_period_key();
		$has_period = ($cur_period !== '' && $this->db->field_exists('accounting_period', 'erp_booksets'));
		$this->db->reset_query();
		$this->db
			->select('b.id, b.' . $name_col . ' AS board_name', FALSE)
			->from('erp_booksets bs')
			->join($table . ' b', 'b.id = bs.board_id', 'inner')
			->where('bs.school_id', $school_id)
			->where('bs.status', 'active');
		catalog_not_deleted('erp_booksets', 'bs');
		if ($has_period) {
			$this->db->where('bs.accounting_period', $cur_period);
		}
		return $this->db
			->group_by('b.id')
			->order_by('board_name', 'ASC')
			->get()
			->result_array();
	}

	/**
	 * Always returns today's live accounting period key so POS only shows
	 * booksets belonging to the current active year.
	 *
	 * @return	string
	 */
	public function get_current_accounting_period_key()
	{
		static $cached = null;
		if ($cached !== null) {
			return $cached;
		}
		$reset_month = 4;
		try {
			if ($this->db->table_exists('vendor_site_settings') && $this->db->field_exists('invoice_reset_month', 'vendor_site_settings')) {
				$q = $this->db->query('SELECT invoice_reset_month FROM vendor_site_settings ORDER BY id ASC LIMIT 1');
				$row = $q ? $q->row_array() : array();
				if (!empty($row['invoice_reset_month'])) {
					$m = (int)$row['invoice_reset_month'];
					if ($m >= 1 && $m <= 12) {
						$reset_month = $m;
					}
				}
			}
			$this->load->model('Vendor_site_settings_model');
			$cached = $this->Vendor_site_settings_model->financial_year_code(null, $reset_month);
		} catch (Exception $e) {
			$cached = '';
		}
		return $cached;
	}

	public function get_grades($school_id = 0, $board_id = 0)
	{
		$school_id = (int)$school_id;
		$board_id = (int)$board_id;
		if ($school_id <= 0 || !$this->db->table_exists('erp_booksets')) {
			return array();
		}

		$grade_table = $this->resolve_grade_table();
		if ($grade_table === '') {
			return array();
		}
		$name_col = $this->resolve_grade_name_col($grade_table);
		$cur_period = $this->get_current_accounting_period_key();
		$has_period = ($cur_period !== '' && $this->db->field_exists('accounting_period', 'erp_booksets'));

		$this->db->reset_query();
		$this->db->select('g.id, g.' . $name_col . ' AS grade_name', FALSE);
		$this->db->from('erp_booksets bs');
		$this->db->join($grade_table . ' g', 'g.id = bs.grade_id', 'inner');
		$this->db->where('bs.status', 'active');
		catalog_not_deleted('erp_booksets', 'bs');
		$this->db->where('bs.school_id', $school_id);
		if ($has_period) {
			$this->db->where('bs.accounting_period', $cur_period);
		}
		if ($board_id > 0) {
			$this->db->where('bs.board_id', $board_id);
		}
		$this->db->group_by('g.id');
		$this->db->order_by('grade_name', 'ASC');
		return $this->db->get()->result_array();
	}

	private function resolve_grade_table()
	{
		// Booksets in this ERP store grade_id against erp_textbook_grades.
		if ($this->db->table_exists('erp_textbook_grades')) {
			return 'erp_textbook_grades';
		}
		if ($this->db->table_exists('erp_grades')) {
			return 'erp_grades';
		}
		if ($this->db->table_exists('erp_classes')) {
			return 'erp_classes';
		}
		if ($this->db->table_exists('classes')) {
			return 'classes';
		}
		return '';
	}

	private function resolve_grade_name_col($grade_table)
	{
		if ($this->db->field_exists('name', $grade_table)) {
			return 'name';
		}
		if ($this->db->field_exists('grade_name', $grade_table)) {
			return 'grade_name';
		}
		if ($this->db->field_exists('class_name', $grade_table)) {
			return 'class_name';
		}
		return 'id';
	}

	/**
	 * Tentative makeable qty from package components at a warehouse.
	 * Returns how many full packages can be assembled.
	 * If any component cannot cover 1 package, returns a negative shortfall
	 * (worst missing units for one kit) so UI can show OOS as negative.
	 *
	 * @param array $components each with quantity + qty_available
	 * @return int|null null when no stockable components
	 */
	public function compute_makeable_qty($components)
	{
		if (!is_array($components) || empty($components)) {
			return null;
		}
		$min_units = null;
		$worst_shortfall = 0;
		$has_stockable = false;
		foreach ($components as $c) {
			if (!is_array($c)) {
				continue;
			}
			$needed = isset($c['quantity']) ? (int)$c['quantity'] : 1;
			if ($needed <= 0) {
				$needed = 1;
			}
			if (!array_key_exists('qty_available', $c) || $c['qty_available'] === null || $c['qty_available'] === '') {
				continue;
			}
			$has_stockable = true;
			$stock = (float)$c['qty_available'];
			$units = (int)floor($stock / $needed);
			if ($min_units === null || $units < $min_units) {
				$min_units = $units;
			}
			if ($stock < $needed) {
				$short = (int)ceil($needed - $stock);
				if ($short > $worst_shortfall) {
					$worst_shortfall = $short;
				}
			}
		}
		if (!$has_stockable || $min_units === null) {
			return null;
		}
		if ($min_units <= 0 && $worst_shortfall > 0) {
			return -1 * $worst_shortfall;
		}
		return (int)$min_units;
	}

	public function search_booksets($school_id = 0, $board_id = 0, $grade_id = 0, $q = '', $has_products = null, $location_id = 0)
	{
		if (!$this->db->table_exists('erp_booksets')) {
			return array();
		}
		$school_id = (int)$school_id;
		$board_id = (int)$board_id;
		$grade_id = (int)$grade_id;
		$location_id = (int)$location_id;
		$q = trim((string)$q);
		// School is required before listing booksets.
		if ($school_id <= 0) {
			return array();
		}

		$grade_table = $this->resolve_grade_table();
		$board_table = $this->db->table_exists('erp_school_boards')
			? 'erp_school_boards'
			: ($this->db->table_exists('erp_boards') ? 'erp_boards' : '');

		$cur_period = $this->get_current_accounting_period_key();
		$has_period = ($cur_period !== '' && $this->db->field_exists('accounting_period', 'erp_booksets'));
		$bname = ($board_table !== '') ? ($this->db->field_exists('board_name', $board_table) ? 'board_name' : 'name') : '';
		$gname = ($grade_table !== '') ? $this->resolve_grade_name_col($grade_table) : '';

		$this->db->reset_query();
		$this->db->select('bs.id, bs.bookset_name, bs.school_id, bs.board_id, bs.grade_id, bs.has_products, s.school_name');
		$this->db->from('erp_booksets bs');
		$this->db->join('erp_schools s', 's.id = bs.school_id', 'left');
		if ($board_table !== '') {
			$this->db->select('b.' . $bname . ' AS board_name', FALSE);
			$this->db->join($board_table . ' b', 'b.id = bs.board_id', 'left');
		}
		if ($grade_table !== '') {
			$this->db->select('g.' . $gname . ' AS grade_name', FALSE);
			$this->db->join($grade_table . ' g', 'g.id = bs.grade_id', 'left');
		}
		$this->db->where('bs.status', 'active');
		catalog_not_deleted('erp_booksets', 'bs');
		$this->db->where('bs.school_id', $school_id);
		if ($has_period) {
			$this->db->where('bs.accounting_period', $cur_period);
		}
		if ($board_id > 0) {
			$this->db->where('bs.board_id', $board_id);
		}
		if ($grade_id > 0) {
			$this->db->where('bs.grade_id', $grade_id);
		}
		if ($has_products === 0 || $has_products === 1 || $has_products === '0' || $has_products === '1') {
			$this->db->where('bs.has_products', (int)$has_products);
		}
		if ($q !== '') {
			$this->db->like('bs.bookset_name', $q);
		}
		$this->db->order_by('bs.bookset_name', 'ASC');
		$this->db->order_by('bs.id', 'ASC');
		$this->db->limit(200);
		$rows = $this->db->get()->result_array();

		$out = array();
		$bookset_ids = array();
		foreach ($rows as $r) {
			$bookset_ids[] = (int)$r['id'];
		}
		$makeable_map = $this->get_booksets_makeable_map($bookset_ids, $location_id);

		foreach ($rows as $r) {
			$label = $this->sanitize_bookset_display_name(isset($r['bookset_name']) ? $r['bookset_name'] : '');
			if ($label === '') {
				$parts = array_filter(array(
					isset($r['school_name']) ? $r['school_name'] : '',
					isset($r['board_name']) ? $r['board_name'] : '',
					isset($r['grade_name']) ? $r['grade_name'] : ''
				));
				$label = implode(' / ', $parts);
				if ($label === '') {
					$label = 'Bookset #' . (int)$r['id'];
				}
			}
			$bid = (int)$r['id'];
			$out[] = array(
				'id' => $bid,
				'bookset_name' => $label,
				'school_id' => (int)$r['school_id'],
				'school_name' => isset($r['school_name']) ? (string)$r['school_name'] : '',
				'board_id' => (int)$r['board_id'],
				'board_name' => isset($r['board_name']) ? (string)$r['board_name'] : '',
				'grade_id' => (int)$r['grade_id'],
				'grade_name' => isset($r['grade_name']) ? (string)$r['grade_name'] : '',
				'has_products' => (int)$r['has_products'],
				'makeable_qty' => array_key_exists($bid, $makeable_map) ? $makeable_map[$bid] : null
			);
		}
		return $out;
	}

	/**
	 * Batch tentative makeable qty for booksets (based on included/mandatory packages).
	 * @return array [bookset_id => int|null]
	 */
	public function get_booksets_makeable_map($bookset_ids, $location_id = 0)
	{
		$map = array();
		$bookset_ids = array_values(array_unique(array_filter(array_map('intval', (array)$bookset_ids))));
		$location_id = (int)$location_id;
		if (empty($bookset_ids) || !$this->db->table_exists('erp_bookset_packages') || !$this->db->table_exists('erp_bookset_package_products')) {
			return $map;
		}

		$pkgs = $this->db
			->select('id, bookset_id, is_it')
			->from('erp_bookset_packages')
			->where_in('bookset_id', $bookset_ids)
			->where('status', 'active')
			->get()
			->result_array();
		if (empty($pkgs)) {
			return $map;
		}

		$pkg_ids = array();
		$pkgs_by_bs = array();
		foreach ($pkgs as $pkg) {
			$pid = (int)$pkg['id'];
			$bid = (int)$pkg['bookset_id'];
			$pkg_ids[] = $pid;
			if (!isset($pkgs_by_bs[$bid])) {
				$pkgs_by_bs[$bid] = array();
			}
			$pkgs_by_bs[$bid][] = array(
				'id' => $pid,
				'is_it' => (string)$pkg['is_it']
			);
		}

		$comps = $this->db
			->from('erp_bookset_package_products')
			->where_in('package_id', $pkg_ids)
			->where('status', 'active')
			->get()
			->result_array();

		$erp_ids = array();
		$comps_by_pkg = array();
		foreach ($comps as $c) {
			$pkg_id = (int)$c['package_id'];
			$legacy_pid = (int)$c['product_id'];
			$erp_id = $this->resolve_erp_product_id((string)$c['product_type'], $legacy_pid);
			if ($erp_id <= 0 && $legacy_pid > 0 && $this->db->table_exists('erp_products')) {
				$direct = $this->db->select('id')->from('erp_products')->where('id', $legacy_pid)->where('is_deleted', 0)->limit(1)->get()->row_array();
				if (!empty($direct['id'])) {
					$erp_id = (int)$direct['id'];
				}
			}
			if ($erp_id > 0) {
				$erp_ids[] = $erp_id;
			}
			if (!isset($comps_by_pkg[$pkg_id])) {
				$comps_by_pkg[$pkg_id] = array();
			}
			$comps_by_pkg[$pkg_id][] = array(
				'erp_product_id' => $erp_id,
				'quantity' => (int)$c['quantity'],
				'qty_available' => null
			);
		}

		$stock_map = array();
		$erp_ids = array_values(array_unique(array_filter($erp_ids)));
		if (!empty($erp_ids)) {
			$by_loc = $this->get_stock_map_for_products($erp_ids);
			foreach ($erp_ids as $eid) {
				$qty = 0.0;
				if (!empty($by_loc[$eid])) {
					foreach ($by_loc[$eid] as $sb) {
						if ($location_id > 0) {
							if ((int)$sb['location_id'] === $location_id) {
								$qty = (float)$sb['qty'];
								break;
							}
						} else {
							$qty += (float)$sb['qty'];
						}
					}
				}
				$stock_map[$eid] = $qty;
			}
		}

		foreach ($comps_by_pkg as $pkg_id => &$clist) {
			foreach ($clist as &$comp) {
				$eid = (int)$comp['erp_product_id'];
				$comp['qty_available'] = $eid > 0 && array_key_exists($eid, $stock_map) ? $stock_map[$eid] : ($eid > 0 ? 0.0 : null);
			}
			unset($comp);
		}
		unset($clist);

		foreach ($bookset_ids as $bid) {
			$bs_pkgs = isset($pkgs_by_bs[$bid]) ? $pkgs_by_bs[$bid] : array();
			$included = array();
			foreach ($bs_pkgs as $p) {
				$is_it = $p['is_it'];
				if ($is_it === 'optional' || $is_it === 'mandatory+optional') {
					continue;
				}
				$included[] = $p['id'];
			}
			// Fallback: if no plain mandatory packages, use all packages
			if (empty($included)) {
				foreach ($bs_pkgs as $p) {
					$included[] = $p['id'];
				}
			}
			$bs_makeable = null;
			foreach ($included as $pkg_id) {
				$clist = isset($comps_by_pkg[$pkg_id]) ? $comps_by_pkg[$pkg_id] : array();
				$mq = $this->compute_makeable_qty($clist);
				if ($mq === null) {
					continue;
				}
				if ($bs_makeable === null || $mq < $bs_makeable) {
					$bs_makeable = $mq;
				}
			}
			$map[$bid] = $bs_makeable;
		}
		return $map;
	}

	public function get_bookset_detail($bookset_id, $location_id = 0)
	{
		$bookset_id = (int)$bookset_id;
		$location_id = (int)$location_id;
		if ($bookset_id <= 0 || !$this->db->table_exists('erp_booksets')) {
			return NULL;
		}
		$this->db->reset_query();

		$bs = $this->db->where('id', $bookset_id)->where('status', 'active')->get('erp_booksets')->row_array();
		if (empty($bs) && $this->db->table_exists('erp_bookset_packages')) {
			$pkg_lookup = $this->db->select('bookset_id')->where('id', $bookset_id)->get('erp_bookset_packages')->row_array();
			if (!empty($pkg_lookup['bookset_id'])) {
				$bookset_id = (int)$pkg_lookup['bookset_id'];
				$bs = $this->db->where('id', $bookset_id)->where('status', 'active')->get('erp_booksets')->row_array();
			}
		}
		if (empty($bs)) {
			$bs = $this->db->where('id', $bookset_id)->get('erp_booksets')->row_array();
		}
		if (empty($bs) || catalog_row_deleted($bs)) {
			return NULL;
		}

		$school_name = '';
		if ($this->db->table_exists('erp_schools')) {
			$s = $this->db->select('school_name')->where('id', (int)$bs['school_id'])->get('erp_schools')->row_array();
			$school_name = $s ? (string)$s['school_name'] : '';
		}

		$packages = array();
		if ($this->db->table_exists('erp_bookset_packages')) {
			$pkgs = $this->db
				->from('erp_bookset_packages')
				->where('bookset_id', $bookset_id)
				->where('status', 'active')
				->order_by('id', 'ASC')
				->get()
				->result_array();
			foreach ($pkgs as $pkg) {
				$price = (float)$pkg['package_offer_price'];
				if ($price <= 0) {
					$price = (float)$pkg['package_price'];
				}
				$components = array();
				if ($this->db->table_exists('erp_bookset_package_products')) {
					$comps = $this->db
						->from('erp_bookset_package_products')
						->where('package_id', (int)$pkg['id'])
						->where('status', 'active')
						->order_by('id', 'ASC')
						->get()
						->result_array();
					/* Legacy rows may omit status=active — still sellable package lines. */
					if (empty($comps)) {
						$comps = $this->db
							->from('erp_bookset_package_products')
							->where('package_id', (int)$pkg['id'])
							->where("(status IS NULL OR status = '' OR LOWER(status) NOT IN ('inactive','deleted','0'))", null, false)
							->order_by('id', 'ASC')
							->get()
							->result_array();
					}
					foreach ($comps as $c) {
						$legacy_pid = (int)$c['product_id'];
						$erp_id = $this->resolve_erp_product_id((string)$c['product_type'], $legacy_pid);
						if ($erp_id <= 0 && $legacy_pid > 0 && $this->db->table_exists('erp_products')) {
							$direct = $this->db->select('id')
								->from('erp_products')
								->where('id', $legacy_pid)
								->where('is_deleted', 0)
								->limit(1)
								->get()
								->row_array();
							if (!empty($direct['id'])) {
								$erp_id = (int)$direct['id'];
							}
						}
						$components[] = array(
							'id' => (int)$c['id'],
							'product_type' => (string)$c['product_type'],
							'legacy_product_id' => $legacy_pid,
							'erp_product_id' => $erp_id,
							'display_name' => (string)$c['display_name'],
							'quantity' => (int)$c['quantity'],
							'unit_price' => (float)$c['discounted_mrp'],
							'is_it' => (string)$c['is_it'],
							'qty_available' => $erp_id > 0 ? $this->get_stock_qty((int)$location_id, $erp_id) : NULL
						);
					}
				}
				$packages[] = array(
					'id' => (int)$pkg['id'],
					'package_name' => (string)$pkg['package_name'],
					'package_price' => (float)$pkg['package_price'],
					'package_offer_price' => (float)$pkg['package_offer_price'],
					'selling_price' => $price,
					'gst' => isset($pkg['gst']) ? (float)$pkg['gst'] : 0,
					'hsn' => isset($pkg['hsn']) ? (string)$pkg['hsn'] : '',
					'is_it' => (string)$pkg['is_it'],
					'with_product' => (int)$pkg['with_product'],
					'components' => $components,
					'makeable_qty' => $this->compute_makeable_qty($components)
				);
			}
		}

		$label = $this->sanitize_bookset_display_name(isset($bs['bookset_name']) ? $bs['bookset_name'] : '');
		if ($label === '') {
			$label = $school_name !== '' ? $school_name . ' Bookset' : ('Bookset #' . $bookset_id);
		}

		$mandatory_packages = isset($bs['mandatory_packages']) ? (int)$bs['mandatory_packages'] : 0;
		$mo_count = 0;
		foreach ($packages as $p) {
			if (isset($p['is_it']) && $p['is_it'] === 'mandatory+optional') {
				$mo_count++;
			}
		}
		if ($mo_count <= 0) {
			$mandatory_packages = 0;
		} elseif ($mandatory_packages > $mo_count) {
			$mandatory_packages = $mo_count;
		}

		$bookset_makeable = null;
		$included_pkgs = array();
		foreach ($packages as $p) {
			$is_it = isset($p['is_it']) ? $p['is_it'] : 'mandatory';
			if ($is_it === 'optional' || $is_it === 'mandatory+optional') {
				continue;
			}
			$included_pkgs[] = $p;
		}
		if (empty($included_pkgs)) {
			$included_pkgs = $packages;
		}
		foreach ($included_pkgs as $p) {
			$mq = array_key_exists('makeable_qty', $p) ? $p['makeable_qty'] : $this->compute_makeable_qty(isset($p['components']) ? $p['components'] : array());
			if ($mq === null) {
				continue;
			}
			if ($bookset_makeable === null || $mq < $bookset_makeable) {
				$bookset_makeable = $mq;
			}
		}

		return array(
			'id' => $bookset_id,
			'bookset_name' => $label,
			'school_id' => (int)$bs['school_id'],
			'school_name' => $school_name,
			'board_id' => (int)$bs['board_id'],
			'grade_id' => (int)$bs['grade_id'],
			'mandatory_packages' => $mandatory_packages,
			'makeable_qty' => $bookset_makeable,
			'packages' => $packages
		);
	}

	public function resolve_erp_product_id($product_type, $legacy_id)
	{
		$legacy_id = (int)$legacy_id;
		$product_type = strtolower(trim((string)$product_type));
		if ($legacy_id <= 0 || !$this->db->table_exists('erp_products')) {
			return 0;
		}
		$map = array(
			'textbook' => 'erp_textbooks',
			'notebook' => 'erp_notebooks',
			'stationery' => 'erp_stationery',
			'individual' => 'erp_individual_products'
		);
		$legacy_table = isset($map[$product_type]) ? $map[$product_type] : '';
		if ($legacy_table === '') {
			return 0;
		}
		$row = $this->db
			->select('id')
			->from('erp_products')
			->where('legacy_table', $legacy_table)
			->where('legacy_id', $legacy_id)
			->where('is_deleted', 0)
			->limit(1)
			->get()
			->row_array();
		return $row ? (int)$row['id'] : 0;
	}

	/**
	 * Apply shared POS sales list filters to the active query builder.
	 */
	protected function apply_sales_filters($filters = array())
	{
		$filters = is_array($filters) ? $filters : array();
		$search = isset($filters['search']) ? trim((string)$filters['search']) : '';
		$sale_type = isset($filters['sale_type']) ? strtolower(trim((string)$filters['sale_type'])) : '';
		$payment_status = isset($filters['payment_status']) ? strtolower(trim((string)$filters['payment_status'])) : '';
		$payment_method = isset($filters['payment_method']) ? strtolower(trim((string)$filters['payment_method'])) : '';
		$delivery_status = isset($filters['delivery_status']) ? strtolower(trim((string)$filters['delivery_status'])) : '';
		$delivery_where = isset($filters['delivery_where']) ? strtolower(trim((string)$filters['delivery_where'])) : '';
		$date_from = isset($filters['date_from']) ? trim((string)$filters['date_from']) : '';
		$date_to = isset($filters['date_to']) ? trim((string)$filters['date_to']) : '';

		if ($search !== '') {
			$this->db->group_start();
			$this->db->like('order_unique_id', $search);
			$this->db->or_like('user_name', $search);
			$this->db->or_like('user_phone', $search);
			if ($this->db->field_exists('pos_sale_ref', 'tbl_order_details')) {
				$this->db->or_like('pos_sale_ref', $search);
			}
			$this->db->group_end();
		}

		if ($sale_type === 'order_only') {
			$this->db->like('remark', 'order only');
		} elseif ($sale_type === 'order_pay') {
			$this->db->like('remark', 'deliver later');
		} elseif ($sale_type === 'order_deliver_pay') {
			$this->db->like('remark', 'order + deliver');
		} elseif ($sale_type === 'counter') {
			$this->db->where(
				"(remark IS NULL OR remark = '' OR (remark NOT LIKE '%order only%' AND remark NOT LIKE '%deliver later%' AND remark NOT LIKE '%order + deliver%'))",
				NULL,
				FALSE
			);
		}

		if ($payment_status !== '') {
			$this->db->where('LOWER(IFNULL(payment_status, \'\')) = ' . $this->db->escape($payment_status), NULL, FALSE);
		}
		if ($payment_method !== '') {
			$this->db->where('LOWER(IFNULL(payment_method, \'\')) = ' . $this->db->escape($payment_method), NULL, FALSE);
		}

		// order_status: 1 pending, 2 processing, 3 out for delivery, 4 delivered, 5 cancelled, 6 ready
		$status_map = array(
			'pending' => array(1),
			'processing' => array(2),
			'ready' => array(6),
			'out_for_delivery' => array(3),
			'delivered' => array(4),
			'cancelled' => array(5)
		);
		if ($delivery_status !== '' && isset($status_map[$delivery_status])) {
			$this->db->where_in('order_status', $status_map[$delivery_status]);
		}

		if ($delivery_where !== '') {
			$parts = array();
			if ($delivery_where === 'school') {
				if ($this->db->field_exists('delivery_type', 'tbl_order_details')) {
					$parts[] = "delivery_type = 'school'";
				}
				if ($this->db->field_exists('is_deliver_at_school', 'tbl_order_details')) {
					$parts[] = 'is_deliver_at_school = 1';
				}
				$parts[] = "remark LIKE '%delivery=school%'";
			} elseif ($delivery_where === 'store') {
				if ($this->db->field_exists('delivery_type', 'tbl_order_details')) {
					$parts[] = "delivery_type = 'pickup'";
				}
				$parts[] = "remark LIKE '%delivery=store%'";
			} elseif ($delivery_where === 'stall') {
				if ($this->db->field_exists('delivery_type', 'tbl_order_details')) {
					$parts[] = "delivery_type IN ('stall','at_stall','at-stall')";
				}
				if ($this->db->field_exists('delivery_mode', 'tbl_order_details')) {
					$parts[] = "delivery_mode IN ('stall','at_stall','at-stall')";
				}
				$parts[] = "remark LIKE '%delivery=stall%'";
			} elseif ($delivery_where === 'home') {
				if ($this->db->field_exists('delivery_type', 'tbl_order_details')) {
					$parts[] = "delivery_type = 'delivery'";
				}
				$parts[] = "remark LIKE '%delivery=home%'";
			}
			if (!empty($parts)) {
				$this->db->where('(' . implode(' OR ', $parts) . ')', NULL, FALSE);
			}
		}

		if ($date_from !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_from)) {
			$this->db->where('DATE(order_date) >=', $date_from);
		}
		if ($date_to !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_to)) {
			$this->db->where('DATE(order_date) <=', $date_to);
		}
	}

	protected function sales_base_query()
	{
		$this->db->from('tbl_order_details');
		$this->db->where('source', 'pos');
		$this->db->where("(type_order IS NULL OR type_order <> 'uniform')", NULL, FALSE);
		if ($this->db->field_exists('pos_sale_ref', 'tbl_order_details')) {
			$this->db->group_start();
			$this->db->where('pos_sale_ref IS NOT NULL', NULL, FALSE);
			$this->db->or_where_in('type_order', array('pos_books', 'bookset', 'individual', 'textbook', 'notebook', 'stationery'));
			$this->db->group_end();
		}
	}

	public function count_sales($filters = array())
	{
		if (!$this->db->table_exists('tbl_order_details')) {
			return 0;
		}
		$this->sales_base_query();
		$this->apply_sales_filters($filters);
		return (int)$this->db->count_all_results();
	}

	public function list_sales($limit = 100, $offset = 0, $filters = array())
	{
		if (!$this->db->table_exists('tbl_order_details')) {
			return array();
		}
		$this->sales_base_query();
		$this->apply_sales_filters($filters);
		$this->db->order_by('id', 'DESC');
		$this->db->limit((int)$limit, (int)$offset);
		return $this->db->get()->result_array();
	}

	public function get_sale($order_id)
	{
		$order_id = (int)$order_id;
		if ($order_id <= 0 || !$this->db->table_exists('tbl_order_details')) {
			return NULL;
		}
		$order = $this->db->where('id', $order_id)->where('source', 'pos')->get('tbl_order_details')->row_array();
		if (empty($order)) {
			return NULL;
		}
		$items = array();
		if ($this->db->table_exists('tbl_order_items')) {
			$items = $this->db->where('order_id', $order_id)->get('tbl_order_items')->result_array();
		}
		$bookset_products = array();
		if ($this->db->table_exists('tbl_order_bookset_products')) {
			$bookset_products = $this->db->where('order_id', $order_id)->get('tbl_order_bookset_products')->result_array();
		}
		$address = NULL;
		if ($this->db->table_exists('tbl_order_address') && !empty($order['order_address'])) {
			$address = $this->db->where('id', (int)$order['order_address'])->get('tbl_order_address')->row_array();
		}
		return array(
			'order' => $order,
			'items' => $items,
			'bookset_products' => $bookset_products,
			'address' => $address
		);
	}

	/**
	 * Order unique id prefix for POS (site settings pos_order_prefix / order_prefix, else vendor initials).
	 */
	public function get_order_unique_prefix($vendor = null)
	{
		$vendor_id = 0;
		if (is_array($vendor) && !empty($vendor['id'])) {
			$vendor_id = (int) $vendor['id'];
		}
		try {
			$this->load->model('Vendor_site_settings_model');
			$prefixes = $this->Vendor_site_settings_model->get_numbering_prefixes($vendor_id, is_array($vendor) ? $vendor : null);
			if (!empty($prefixes['pos_order_prefix'])) {
				return $prefixes['pos_order_prefix'];
			}
		} catch (Exception $e) {
			// fall through
		}
		$name = '';
		if (is_array($vendor) && !empty($vendor['name'])) {
			$name = (string)$vendor['name'];
		} elseif (is_string($vendor)) {
			$name = $vendor;
		}
		$letters = preg_replace('/[^A-Za-z]/', '', $name);
		$prefix = strtoupper(substr((string)$letters, 0, 3));
		return $prefix !== '' ? $prefix : 'POS';
	}

	/**
	 * Normalize phone to last 10 digits.
	 */
	public function normalize_phone($phone)
	{
		$digits = preg_replace('/\D+/', '', (string)$phone);
		if ($digits === null || $digits === '') {
			return '';
		}
		if (strlen($digits) > 10) {
			$digits = substr($digits, -10);
		}
		return $digits;
	}

	/**
	 * Saved shipping addresses for a customer (users.id).
	 */
	public function get_customer_addresses($user_id, $limit = 20)
	{
		$user_id = (int)$user_id;
		$limit = max(1, min(50, (int)$limit));
		if ($user_id <= 0 || !$this->db->table_exists('address')) {
			return array();
		}
		$this->db->from('address');
		$this->db->where('user_id', $user_id);
		if ($this->db->field_exists('is_deleted', 'address')) {
			$this->db->where('is_deleted', 0);
		}
		if ($this->db->field_exists('created_at', 'address')) {
			$this->db->order_by('created_at', 'DESC');
		} else {
			$this->db->order_by('id', 'DESC');
		}
		$this->db->limit($limit);
		$rows = $this->db->get()->result_array();
		$state_cache = array();
		$out = array();
		foreach ($rows as $row) {
			$state_val = isset($row['state']) ? (string)$row['state'] : '';
			if ($state_val !== '' && ctype_digit($state_val) && $this->db->table_exists('states')) {
				$sid = (int)$state_val;
				if (!isset($state_cache[$sid])) {
					$st = $this->db->select('name')->where('id', $sid)->get('states')->row_array();
					$state_cache[$sid] = $st && !empty($st['name']) ? (string)$st['name'] : $state_val;
				}
				$state_val = $state_cache[$sid];
			}
			$out[] = array(
				'id' => (int)$row['id'],
				'name' => isset($row['name']) ? (string)$row['name'] : '',
				'phone' => isset($row['phone']) ? (string)$row['phone'] : '',
				'alternate_phone' => isset($row['alternate_phone']) ? (string)$row['alternate_phone'] : '',
				'address' => isset($row['address']) ? (string)$row['address'] : '',
				'landmark' => isset($row['landmark']) ? (string)$row['landmark'] : '',
				'pincode' => isset($row['pincode']) ? (string)$row['pincode'] : '',
				'city' => isset($row['city']) ? (string)$row['city'] : '',
				'state' => $state_val,
				'type' => isset($row['type']) ? (string)$row['type'] : ''
			);
		}
		return $out;
	}

	/**
	 * Lookup customers by phone digits (partial or full).
	 * Returns list of {id, name, phone, email}.
	 */
	public function search_customers_by_phone($q, $limit = 12)
	{
		$digits = $this->normalize_phone($q);
		if ($digits === '' || strlen($digits) < 3) {
			// Allow partial search before full 10 digits
			$digits = preg_replace('/\D+/', '', (string)$q);
		}
		if ($digits === '' || strlen($digits) < 3) {
			return array();
		}
		if (!$this->db->table_exists('users') || !$this->db->field_exists('phone_number', 'users')) {
			return array();
		}

		$limit = max(1, min(30, (int)$limit));
		$esc = $this->db->escape_like_str($digits);
		$sql = "SELECT id, username, phone_number, email
			FROM users
			WHERE (
				phone_number LIKE '%" . $esc . "%'
				OR RIGHT(REPLACE(REPLACE(REPLACE(REPLACE(IFNULL(phone_number,''), ' ', ''), '-', ''), '+', ''), '.', ''), 10) LIKE '%" . $esc . "%'
			)
			ORDER BY
				CASE
					WHEN RIGHT(REPLACE(REPLACE(REPLACE(REPLACE(IFNULL(phone_number,''), ' ', ''), '-', ''), '+', ''), '.', ''), 10) = " . $this->db->escape($digits) . " THEN 0
					WHEN phone_number = " . $this->db->escape($digits) . " THEN 1
					ELSE 2
				END,
				id ASC
			LIMIT " . (int)$limit;
		$rows = $this->db->query($sql)->result_array();
		$out = array();
		foreach ($rows as $row) {
			$phone = $this->normalize_phone(isset($row['phone_number']) ? $row['phone_number'] : '');
			if ($phone === '') {
				$phone = preg_replace('/\D+/', '', (string)$row['phone_number']);
			}
			$name = trim((string)(isset($row['username']) ? $row['username'] : ''));
			if ($name === '') {
				$name = 'Customer ' . $phone;
			}
			$out[] = array(
				'id' => (int)$row['id'],
				'name' => $name,
				'phone' => $phone !== '' ? $phone : (string)$row['phone_number'],
				'email' => isset($row['email']) ? (string)$row['email'] : ''
			);
		}
		return $out;
	}

	/**
	 * Find existing customer by phone or create one in users table.
	 * Returns array: user_id, username, phone, created (0|1)
	 */
	public function find_or_create_customer($name, $phone)
	{
		$phone = $this->normalize_phone($phone);
		$name = trim((string)$name);
		if ($phone === '' || strlen($phone) < 10) {
			return array('user_id' => 0, 'username' => $name, 'phone' => $phone, 'created' => 0);
		}
		if (!$this->db->table_exists('users') || !$this->db->field_exists('phone_number', 'users')) {
			return array('user_id' => 0, 'username' => $name, 'phone' => $phone, 'created' => 0);
		}

		$row = $this->db->select('id, username, phone_number, email')
			->from('users')
			->group_start()
				->where('phone_number', $phone)
				->or_where('phone_number', '91' . $phone)
				->or_where('phone_number', '+91' . $phone)
				->or_where('phone_number', '+91 ' . $phone)
			->group_end()
			->order_by('id', 'ASC')
			->limit(1)
			->get()
			->row_array();

		// Fallback: match by last 10 digits when stored with formatting
		if (empty($row)) {
			$esc = $this->db->escape_str($phone);
			$row = $this->db->query(
				"SELECT id, username, phone_number, email FROM users
				 WHERE RIGHT(REPLACE(REPLACE(REPLACE(REPLACE(IFNULL(phone_number,''), ' ', ''), '-', ''), '+', ''), '.', ''), 10) = ?
				 ORDER BY id ASC LIMIT 1",
				array($phone)
			)->row_array();
			unset($esc);
		}

		if (!empty($row['id'])) {
			$user_id = (int)$row['id'];
			$username = trim((string)$row['username']);
			// Refresh display name when blank on account
			if ($name !== '' && ($username === '' || strcasecmp($username, 'Walk-in Customer') === 0)) {
				$upd = array('username' => $name);
				$this->db->where('id', $user_id)->update('users', $upd);
				$username = $name;
			}
			return array(
				'user_id' => $user_id,
				'username' => $username !== '' ? $username : $name,
				'phone' => $phone,
				'email' => isset($row['email']) ? (string)$row['email'] : '',
				'created' => 0
			);
		}

		if ($name === '') {
			$name = 'Customer ' . $phone;
		}
		$data = array(
			'username' => $name,
			'phone_number' => $phone,
			'status' => 1,
			'created_at' => date('Y-m-d H:i:s')
		);
		if ($this->db->field_exists('email', 'users')) {
			$data['email'] = '';
		}
		if ($this->db->field_exists('dial_code', 'users')) {
			$data['dial_code'] = '+91';
		}
		if ($this->db->field_exists('user_type', 'users')) {
			$data['user_type'] = 'registered';
		}
		if ($this->db->field_exists('role', 'users')) {
			$data['role'] = 'user';
		}
		if ($this->db->field_exists('banned', 'users')) {
			$data['banned'] = 0;
		}
		foreach (array_keys($data) as $col) {
			if (!$this->db->field_exists($col, 'users')) {
				unset($data[$col]);
			}
		}
		$this->db->insert('users', $data);
		$user_id = (int)$this->db->insert_id();
		return array(
			'user_id' => $user_id,
			'username' => $name,
			'phone' => $phone,
			'email' => '',
			'created' => $user_id > 0 ? 1 : 0
		);
	}

	/**
	 * Checkout cart.
	 * $payload: sale_ref, location_id, customer_name, customer_phone, sale_mode, payment_method, discount_amt, items[]
	 * + order_only: student{f_name,m_name,s_name,roll_no}, delivery_mode school|store|home, shipping{}
	 * sale_mode: order_deliver_pay | order_only | order_pay
	 * item: line_type=product|bookset_package, product_id?, bookset_id?, package_id?, qty, unit_price, discount, name
	 */
	public function checkout($owner_vendor_id, $actor_id, $payload)
	{
		$owner_vendor_id = (int)$owner_vendor_id;
		$actor_id = (int)$actor_id;
		$sale_ref = isset($payload['sale_ref']) ? trim((string)$payload['sale_ref']) : '';
		$location_id = isset($payload['location_id']) ? (int)$payload['location_id'] : 0;
		$customer_name = isset($payload['customer_name']) ? trim((string)$payload['customer_name']) : 'Walk-in Customer';
		$customer_phone = isset($payload['customer_phone']) ? trim((string)$payload['customer_phone']) : '';
		$actor_name = isset($payload['actor_name']) ? trim((string)$payload['actor_name']) : '';
		$order_prefix = isset($payload['order_prefix']) ? strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)$payload['order_prefix'])) : '';
		if ($order_prefix === '') {
			$order_prefix = $this->get_order_unique_prefix(array('id' => $owner_vendor_id));
		}
		if ($order_prefix === '') {
			$order_prefix = 'POS';
		}
		$sale_mode = isset($payload['sale_mode']) ? strtolower(trim((string)$payload['sale_mode'])) : '';
		$allowed_modes = array('order_deliver_pay', 'order_only', 'order_pay');
		if (!in_array($sale_mode, $allowed_modes, TRUE)) {
			$this->log_activity($owner_vendor_id, $actor_id, 'checkout_blocked', 'POS checkout blocked — checkout type missing', array(
				'sale_mode' => $sale_mode,
				'sale_ref' => isset($payload['sale_ref']) ? (string)$payload['sale_ref'] : '',
				'reason' => 'sale_mode_required',
				'actor_name' => $actor_name
			), array('type' => 'pos_sale', 'label' => isset($payload['sale_ref']) ? (string)$payload['sale_ref'] : null));
			return array('status' => 'error', 'message' => 'Select a checkout type first.');
		}
		$payment_method = isset($payload['payment_method']) ? strtolower(trim((string)$payload['payment_method'])) : 'cash';
		$allowed_pay = array('cash', 'upi', 'card', 'other', 'pending');
		if (!in_array($payment_method, $allowed_pay, TRUE)) {
			$payment_method = 'cash';
		}
		$payment_channel = isset($payload['payment_channel']) ? strtolower(trim((string)$payload['payment_channel'])) : '';
		$payment_info = (isset($payload['payment_info']) && is_array($payload['payment_info'])) ? $payload['payment_info'] : array();
		$online_gateway = '';
		if ($sale_mode !== 'order_only' && $payment_channel === 'online') {
			$pay_cfg = function_exists('get_vendor_payment_config')
				? get_vendor_payment_config()
				: array('configured' => FALSE);
			if (empty($pay_cfg['configured']) || empty($pay_cfg['checkout_method'])) {
				return array('status' => 'error', 'message' => 'Online payment gateway is not configured. Set it in Admin → Vendor → Payment Gateway.');
			}
			$online_gateway = strtolower(trim((string)$pay_cfg['checkout_method']));
			$payment_method = $online_gateway;
		} elseif ($sale_mode !== 'order_only' && $payment_channel !== 'mark') {
			// Default older clients to mark-payment when tender is present
			$payment_channel = 'mark';
		}

		$student = (isset($payload['student']) && is_array($payload['student'])) ? $payload['student'] : array();
		$shipping = (isset($payload['shipping']) && is_array($payload['shipping'])) ? $payload['shipping'] : array();
		$delivery_mode = isset($payload['delivery_mode']) ? strtolower(trim((string)$payload['delivery_mode'])) : '';
		$stu_first = isset($student['f_name']) ? trim((string)$student['f_name']) : '';
		$stu_last = isset($student['s_name']) ? trim((string)$student['s_name']) : '';
		$stu_mid = isset($student['m_name']) ? trim((string)$student['m_name']) : '';
		$stu_roll = isset($student['roll_no']) ? trim((string)$student['roll_no']) : '';

		$customer_phone = $this->normalize_phone($customer_phone);

		// order_pay = pay now, deliver later — still must choose store/school/stall/home
		$needs_student_delivery = ($sale_mode === 'order_only' || $sale_mode === 'order_deliver_pay' || $sale_mode === 'order_pay');
		$cart_has_bookset = false;
		$payload_items = isset($payload['items']) && is_array($payload['items']) ? $payload['items'] : array();
		foreach ($payload_items as $pi) {
			if (!is_array($pi)) continue;
			$lt = isset($pi['line_type']) ? strtolower(trim((string)$pi['line_type'])) : '';
			if ($lt === 'bookset_package' || $lt === 'bookset') {
				$cart_has_bookset = true;
				break;
			}
		}
		if ($sale_mode === 'order_only') {
			$payment_method = 'pending';
		}
		if ($needs_student_delivery) {
			if ($customer_name === '' || strcasecmp($customer_name, 'Walk-in Customer') === 0) {
				return array('status' => 'error', 'message' => 'Customer name is required.');
			}
			if (strlen($customer_phone) < 10) {
				return array('status' => 'error', 'message' => 'Valid customer phone is required.');
			}
			if ($cart_has_bookset && ($stu_first === '' || $stu_last === '')) {
				return array('status' => 'error', 'message' => 'Student first name and last name are required for bookset orders.');
			}
			if (!in_array($delivery_mode, array('school', 'store', 'stall', 'home'), TRUE)) {
				return array('status' => 'error', 'message' => 'Select where the order is from: store, school, stall, or home.');
			}
			if ($delivery_mode === 'home') {
				$need = array('name', 'mobile_no', 'pincode', 'state', 'city', 'address');
				foreach ($need as $k) {
					if (!isset($shipping[$k]) || trim((string)$shipping[$k]) === '') {
						return array('status' => 'error', 'message' => 'Complete the shipping address for home delivery.');
					}
				}
				if (empty($shipping['name'])) {
					$shipping['name'] = $customer_name;
				}
				if (empty($shipping['mobile_no'])) {
					$shipping['mobile_no'] = $customer_phone;
				}
			}
		}

		// Attach to existing customer account by phone, or create new customer
		$customer_account = array('user_id' => 0, 'created' => 0, 'username' => $customer_name, 'phone' => $customer_phone, 'email' => '');
		if (strlen($customer_phone) >= 10 && $customer_name !== '' && strcasecmp($customer_name, 'Walk-in Customer') !== 0) {
			$customer_account = $this->find_or_create_customer($customer_name, $customer_phone);
			if (!empty($customer_account['username'])) {
				$customer_name = (string)$customer_account['username'];
			}
			if (!empty($customer_account['phone'])) {
				$customer_phone = (string)$customer_account['phone'];
			}
		}
		$order_user_id = !empty($customer_account['user_id']) ? (int)$customer_account['user_id'] : 0;
		$customer_email = !empty($customer_account['email']) ? (string)$customer_account['email'] : '';

		$discount_type = isset($payload['discount_type']) ? strtolower(trim((string)$payload['discount_type'])) : 'amount';
		$discount_value = isset($payload['discount_value']) ? max(0, (float)$payload['discount_value']) : 0;
		$cart_discount = isset($payload['discount_amt']) ? max(0, (float)$payload['discount_amt']) : 0;
		$items = isset($payload['items']) && is_array($payload['items']) ? $payload['items'] : array();
		// Deduct inventory whenever payment is collected (allow negative stock).
		$deduct_stock_now = ($sale_mode === 'order_deliver_pay' || $sale_mode === 'order_pay');
		$mark_paid = ($sale_mode !== 'order_only');
		// Deliver now (order_deliver_pay): mark delivered with actor + timestamp for any origin.
		$mark_delivered = ($sale_mode === 'order_deliver_pay');
		// Online gateway: create unpaid order first; finalize after payment verify.
		if ($payment_channel === 'online') {
			$mark_paid = FALSE;
			$deduct_stock_now = FALSE;
			$mark_delivered = FALSE;
			$payment_method = $online_gateway !== '' ? $online_gateway : $payment_method;
		}
		$is_deliver_at_school = ($needs_student_delivery && $delivery_mode === 'school') ? 1 : 0;

		if ($sale_ref === '') {
			$sale_ref = 'POSB' . date('ymdHis') . mt_rand(100, 999);
		}
		if ($location_id <= 0) {
			return array('status' => 'error', 'message' => 'Select a warehouse first.');
		}
		$sell_from_all = FALSE;
		if ($customer_name === '') {
			$customer_name = 'Walk-in Customer';
		}
		if (empty($items)) {
			return array('status' => 'error', 'message' => 'Cart is empty.');
		}

		// Idempotency
		if ($this->db->field_exists('pos_sale_ref', 'tbl_order_details')) {
			$existing = $this->db->where('pos_sale_ref', $sale_ref)->get('tbl_order_details')->row_array();
			if (!empty($existing['id'])) {
				return array(
					'status' => 'success',
					'message' => 'Sale already recorded.',
					'order_id' => (int)$existing['id'],
					'order_unique_id' => (string)$existing['order_unique_id'],
					'duplicate' => 1
				);
			}
		}

		// Normalize / validate lines and compute totals + stock needs
		$normalized = array();
		$stock_needs = array(); // erp_product_id => qty
		$subtotal = 0.0;
		$has_bookset = false;
		$has_product = false;

		foreach ($items as $idx => $raw) {
			if (!is_array($raw)) {
				continue;
			}
			$line_type = strtolower(trim((string)(isset($raw['line_type']) ? $raw['line_type'] : 'product')));
			$qty = max(1, (int)(isset($raw['qty']) ? $raw['qty'] : 1));
			$unit_price = max(0, (float)(isset($raw['unit_price']) ? $raw['unit_price'] : 0));
			$line_discount = max(0, (float)(isset($raw['discount']) ? $raw['discount'] : 0));
			$name = isset($raw['name']) ? trim((string)$raw['name']) : '';

			if ($line_type === 'product') {
				$product_id = (int)(isset($raw['product_id']) ? $raw['product_id'] : 0);
				$prod = $this->db->where('id', $product_id)->where('is_deleted', 0)->get('erp_products')->row_array();
				if (empty($prod) || !in_array($prod['type'], array('textbook', 'notebook', 'stationery', 'individual'), TRUE)) {
					return array('status' => 'error', 'message' => 'Invalid product on line ' . ($idx + 1));
				}
				if ($unit_price <= 0) {
					$unit_price = (float)$prod['selling_price'] > 0 ? (float)$prod['selling_price'] : (float)$prod['product_mrp'];
				}
				if ($name === '') {
					$name = (string)$prod['product_name'];
				}
				$line_total = max(0, ($unit_price * $qty) - $line_discount);
				$subtotal += $line_total;
				$has_product = true;
				if (!isset($stock_needs[$product_id])) {
					$stock_needs[$product_id] = 0;
				}
				$stock_needs[$product_id] += $qty;
				$gst_rate = isset($prod['gst']) ? (float)$prod['gst'] : 0;
				$incl_total = max(0, $unit_price * $qty);
				$excl_unit = $gst_rate > 0 ? ($unit_price / (1 + ($gst_rate / 100))) : $unit_price;
				$excl_total = $gst_rate > 0 ? ($incl_total / (1 + ($gst_rate / 100))) : $incl_total;
				$discounted_excl = max(0, $excl_total - $line_discount);
				$gst_amt = $discounted_excl * ($gst_rate / 100);
				$normalized[] = array(
					'line_type' => 'product',
					'product_id' => $product_id,
					'product_type' => (string)$prod['type'],
					'name' => $name,
					'qty' => $qty,
					'unit_price' => $unit_price,
					'mrp' => (float)$prod['product_mrp'],
					'discount' => $line_discount,
					'line_total' => $line_total,
					'gst' => $gst_rate,
					'gst_amt' => $gst_amt,
					'excl_price' => $excl_unit,
					'excl_price_total' => $excl_total,
					'discounted_price_total' => $discounted_excl,
					'hsn' => isset($prod['hsn']) ? (string)$prod['hsn'] : '',
					'sku' => isset($prod['sku']) ? (string)$prod['sku'] : '',
					'isbn' => isset($prod['isbn']) ? (string)$prod['isbn'] : '',
					'weight' => isset($prod['weight']) ? (float)$prod['weight'] : 0,
					'school_id' => 0
				);
			} elseif ($line_type === 'bookset_package') {
				$bookset_id = (int)(isset($raw['bookset_id']) ? $raw['bookset_id'] : 0);
				$package_id = (int)(isset($raw['package_id']) ? $raw['package_id'] : 0);
				$detail = $this->get_bookset_detail($bookset_id, $location_id);
				if (empty($detail)) {
					return array('status' => 'error', 'message' => 'Invalid bookset on line ' . ($idx + 1));
				}
				$pkg = NULL;
				foreach ($detail['packages'] as $p) {
					if ((int)$p['id'] === $package_id) {
						$pkg = $p;
						break;
					}
				}
				if (!$pkg) {
					return array('status' => 'error', 'message' => 'Invalid package on line ' . ($idx + 1));
				}
				if ($unit_price <= 0) {
					$unit_price = (float)$pkg['selling_price'];
				}
				if ($name === '') {
					$name = $this->sanitize_bookset_display_name($detail['bookset_name']) . ' — ' . $pkg['package_name'];
				} else {
					$name = $this->sanitize_bookset_display_name($name);
				}
				$line_total = max(0, ($unit_price * $qty) - $line_discount);
				$subtotal += $line_total;
				$has_bookset = true;

				$selected_ids_map = NULL;
				if (isset($raw['selected_component_ids']) && is_array($raw['selected_component_ids'])) {
					$selected_ids_map = array();
					foreach ($raw['selected_component_ids'] as $sid) {
						$sid_str = trim((string)$sid);
						if ($sid_str !== '') $selected_ids_map[$sid_str] = TRUE;
					}
				}
				$deliver_later_ids_map = array();
				if (isset($raw['deliver_later_component_ids']) && is_array($raw['deliver_later_component_ids'])) {
					foreach ($raw['deliver_later_component_ids'] as $dlid) {
						$dlid_str = trim((string)$dlid);
						if ($dlid_str !== '') $deliver_later_ids_map[$dlid_str] = TRUE;
					}
				}
				$deliver_later_notes_map = array();
				if (isset($raw['deliver_later_notes']) && is_array($raw['deliver_later_notes'])) {
					foreach ($raw['deliver_later_notes'] as $dn_key => $dn_val) {
						$dn_key_str = trim((string)$dn_key);
						$dn_note = trim((string)$dn_val);
						if ($dn_key_str !== '' && $dn_note !== '') {
							$deliver_later_notes_map[$dn_key_str] = $dn_note;
						}
					}
				}
				$pkg_is_it = isset($pkg['is_it']) ? strtolower(trim((string)$pkg['is_it'])) : 'mandatory';
				$comp_rows = array();
				$comp_products_json = array();
				$removed_products_json = array();
				$deliver_later_products_json = array();
				foreach ($pkg['components'] as $c) {
					$cid = isset($c['id']) ? (int)$c['id'] : 0;
					$lpid = isset($c['legacy_product_id']) ? (int)$c['legacy_product_id'] : 0;
					$erp_id = (int)$c['erp_product_id'];
					if ($selected_ids_map !== NULL) {
						$is_sel = ($cid > 0 && isset($selected_ids_map[(string)$cid]))
							|| ($lpid > 0 && isset($selected_ids_map['lp:' . $lpid]))
							|| ($erp_id > 0 && isset($selected_ids_map['ep:' . $erp_id]));
						if (!$is_sel) {
							if ($pkg_is_it !== 'optional') {
								$removed_products_json[] = array(
									'product_type' => $c['product_type'],
									'product_id' => $lpid,
									'erp_product_id' => $erp_id,
									'product_name' => $c['display_name'],
									'display_name' => $c['display_name'],
									'quantity' => (int)$c['quantity'] * $qty,
									'unit_price' => (float)$c['unit_price']
								);
							}
							continue;
						}
					}
					if (!empty($deliver_later_ids_map)) {
						$is_dl = ($cid > 0 && isset($deliver_later_ids_map[(string)$cid]))
							|| ($lpid > 0 && isset($deliver_later_ids_map['lp:' . $lpid]))
							|| ($erp_id > 0 && isset($deliver_later_ids_map['ep:' . $erp_id]));
						if ($is_dl) {
							$dl_note = '';
							if ($cid > 0 && isset($deliver_later_notes_map[(string)$cid])) {
								$dl_note = $deliver_later_notes_map[(string)$cid];
							} elseif ($lpid > 0 && isset($deliver_later_notes_map['lp:' . $lpid])) {
								$dl_note = $deliver_later_notes_map['lp:' . $lpid];
							} elseif ($erp_id > 0 && isset($deliver_later_notes_map['ep:' . $erp_id])) {
								$dl_note = $deliver_later_notes_map['ep:' . $erp_id];
							}
							$dl_row = array(
								'product_type' => $c['product_type'],
								'product_id' => $lpid,
								'erp_product_id' => $erp_id,
								'product_name' => $c['display_name'],
								'display_name' => $c['display_name'],
								'quantity' => (int)$c['quantity'] * $qty,
								'unit_price' => (float)$c['unit_price']
							);
							if ($dl_note !== '') {
								$dl_row['note'] = $dl_note;
							}
							$deliver_later_products_json[] = $dl_row;
						}
					}
					$need_qty = (int)$c['quantity'] * $qty;
					if ($erp_id <= 0) {
						return array('status' => 'error', 'message' => 'Unmapped component: ' . $c['display_name']);
					}
					if (!isset($stock_needs[$erp_id])) {
						$stock_needs[$erp_id] = 0;
					}
					$stock_needs[$erp_id] += $need_qty;
					$comp_sku = '';
					$comp_isbn = '';
					$comp_weight = 0.0;
					if ($erp_id > 0 && $this->db->table_exists('erp_products')) {
						$comp_prod = $this->db->select('sku, isbn, weight')->where('id', $erp_id)->get('erp_products')->row_array();
						if ($comp_prod) {
							$comp_sku = isset($comp_prod['sku']) ? (string)$comp_prod['sku'] : '';
							$comp_isbn = isset($comp_prod['isbn']) ? (string)$comp_prod['isbn'] : '';
							$comp_weight = isset($comp_prod['weight']) ? (float)$comp_prod['weight'] : 0;
						}
					}
					$comp_rows[] = array(
						'product_type' => $c['product_type'],
						'legacy_product_id' => $c['legacy_product_id'],
						'erp_product_id' => $erp_id,
						'display_name' => $c['display_name'],
						'quantity' => $need_qty,
						'unit_price' => (float)$c['unit_price'],
						'total_price' => (float)$c['unit_price'] * $need_qty,
						'sku' => $comp_sku,
						'isbn' => $comp_isbn,
						'weight' => $comp_weight
					);
					$comp_products_json[] = array(
						'id' => $cid,
						'product_type' => $c['product_type'],
						'product_id' => (int)$c['legacy_product_id'],
						'erp_product_id' => $erp_id,
						'product_name' => $c['display_name'],
						'display_name' => $c['display_name'],
						'quantity' => $need_qty,
						'unit_price' => (float)$c['unit_price'],
						'total_price' => (float)$c['unit_price'] * $need_qty,
						'product_sku' => $comp_sku,
						'product_isbn' => $comp_isbn,
						'weight' => $comp_weight
					);
				}

				/* Unit packages (no components): whole package can be marked deliver-later. */
				if (empty($pkg['components']) && !empty($raw['deliver_later_package'])) {
					$pkg_dl_row = array(
						'product_type' => 'package',
						'product_id' => $package_id,
						'erp_product_id' => 0,
						'product_name' => $pkg['package_name'],
						'display_name' => $pkg['package_name'],
						'quantity' => $qty,
						'unit_price' => $unit_price
					);
					$pkg_dl_note = isset($raw['deliver_later_package_note']) ? trim((string)$raw['deliver_later_package_note']) : '';
					if ($pkg_dl_note !== '') {
						$pkg_dl_row['note'] = $pkg_dl_note;
					}
					$deliver_later_products_json[] = $pkg_dl_row;
				}

				$gst_rate = isset($pkg['gst']) ? (float)$pkg['gst'] : 0;
				$offer_price = 0;
				if (empty($removed_products_json) && isset($pkg['package_offer_price']) && (float)$pkg['package_offer_price'] > 0 && $selected_ids_map === NULL) {
					$offer_price = (float)$pkg['package_offer_price'];
				} else {
					$offer_price = (float)$unit_price;
				}

				$bookset_packages_json = json_encode(array(
					'bookset_id' => $bookset_id,
					'bookset_name' => $detail['bookset_name'],
					'packages' => array(array(
						'package_id' => $package_id,
						'package_name' => $pkg['package_name'],
						'is_it' => $pkg_is_it,
						'package_price' => $unit_price,
						'package_offer_price' => $offer_price,
						'gst' => $gst_rate,
						'hsn' => isset($pkg['hsn']) ? $pkg['hsn'] : '',
						'products' => $comp_products_json,
						'removed_products' => $removed_products_json,
						'deliver_later_products' => $deliver_later_products_json
					))
				));
				$incl_total = max(0, $unit_price * $qty);
				$excl_unit = $gst_rate > 0 ? ($unit_price / (1 + ($gst_rate / 100))) : $unit_price;
				$excl_total = $gst_rate > 0 ? ($incl_total / (1 + ($gst_rate / 100))) : $incl_total;
				$discounted_excl = max(0, $excl_total - $line_discount);
				$gst_amt = $discounted_excl * ($gst_rate / 100);

				$normalized[] = array(
					'line_type' => 'bookset_package',
					'bookset_id' => $bookset_id,
					'package_id' => $package_id,
					'package_name' => $pkg['package_name'],
					'name' => $name,
					'qty' => $qty,
					'unit_price' => $unit_price,
					'mrp' => (float)$pkg['package_price'],
					'discount' => $line_discount,
					'line_total' => $line_total,
					'gst' => $gst_rate,
					'gst_amt' => $gst_amt,
					'excl_price' => $excl_unit,
					'excl_price_total' => $excl_total,
					'discounted_price_total' => $discounted_excl,
					'hsn' => (string)$pkg['hsn'],
					'sku' => 'BOOKSET-' . $bookset_id,
					'school_id' => (int)$detail['school_id'],
					'grade_id' => (int)$detail['grade_id'],
					'board_id' => (int)$detail['board_id'],
					'bookset_packages_json' => $bookset_packages_json,
					'components' => $comp_rows
				);
			} else {
				return array('status' => 'error', 'message' => 'Unknown line type on line ' . ($idx + 1));
			}
		}

		if (empty($normalized)) {
			return array('status' => 'error', 'message' => 'Cart is empty.');
		}

		// Paid sales deduct stock even when it goes negative (no hard stock block).
		$check_location_id = $sell_from_all ? 0 : $location_id;

		$delivery_charge = 0.0;
		if ($needs_student_delivery && $delivery_mode === 'home') {
			$delivery_charge = isset($payload['delivery_charge']) ? max(0, (float)$payload['delivery_charge']) : 0.0;
			if ($delivery_charge <= 0) {
				try {
					$this->load->model('Vendor_site_settings_model');
					$site = $this->Vendor_site_settings_model->get_settings($owner_vendor_id);
					if (is_array($site) && isset($site['shipping_charge'])) {
						$delivery_charge = max(0, (float)$site['shipping_charge']);
					}
				} catch (Exception $e) {
					$delivery_charge = 0.0;
				}
			}
		}
		if ($discount_type === 'percent') {
			$pct = min(100, $discount_value > 0 ? $discount_value : 0);
			$cart_discount = round($subtotal * ($pct / 100), 2);
		} elseif ($discount_value > 0 && $cart_discount <= 0) {
			$cart_discount = $discount_value;
		}
		$cart_discount = min($subtotal, max(0, $cart_discount));
		$payable = max(0, $subtotal - $cart_discount + $delivery_charge);
		$type_order = ($has_bookset && $has_product) ? 'pos_books' : ($has_bookset ? 'bookset' : 'pos_books');
		$gst_total = 0.0;
		$total_weight_gm = 0.0;
		foreach ($normalized as $nline) {
			$gst_total += isset($nline['gst_amt']) ? (float)$nline['gst_amt'] : 0;
			if ($nline['line_type'] === 'product') {
				$total_weight_gm += (isset($nline['weight']) ? (float)$nline['weight'] : 0) * (int)$nline['qty'];
			} elseif (!empty($nline['components'])) {
				foreach ($nline['components'] as $cc) {
					$total_weight_gm += (isset($cc['weight']) ? (float)$cc['weight'] : 0) * (int)$cc['quantity'];
				}
			}
		}
		// Temp unique id; replaced with PREFIX + padded order id after insert (same as storefront KIR####)
		$order_unique_id = 'TMP' . date('ymdHis') . mt_rand(100, 999);
		$order_status = $mark_delivered ? 4 : 1; // 4 delivered, 1 pending
		$payment_status = $mark_paid ? 'success' : 'pending';
		$payment_amount = $mark_paid ? $payable : 0;
		if ($payment_channel === 'online') {
			$payment_amount = $payable;
		}
		$remark_map = array(
			'order_deliver_pay' => 'POS for Books: order + deliver + payment · delivery=' . ($delivery_mode !== '' ? $delivery_mode : 'store'),
			'order_only' => 'POS for Books: order only · delivery=' . $delivery_mode . ' · payment pending',
			'order_pay' => 'POS for Books: order + payment (deliver later) · delivery=' . ($delivery_mode !== '' ? $delivery_mode : 'pending')
		);
		$status_title_map = array(
			'order_deliver_pay' => $mark_delivered ? 'Delivered' : 'Pending',
			'order_only' => 'Pending',
			'order_pay' => 'Pending'
		);

		$pay_ref = isset($payment_info['reference']) ? trim((string)$payment_info['reference']) : '';
		$pay_notes = isset($payment_info['notes']) ? trim((string)$payment_info['notes']) : '';
		if ($pay_notes === '' && isset($payload['notes'])) {
			$pay_notes = trim((string)$payload['notes']);
		}
		$pay_amt_received = isset($payment_info['amount_received']) ? (float)$payment_info['amount_received'] : 0;
		$remark_base = isset($remark_map[$sale_mode]) ? $remark_map[$sale_mode] : 'POS for Books sale';
		if ($mark_paid && $payment_channel === 'mark') {
			$remark_base .= ' · marked ' . $payment_method;
			if ($pay_ref !== '') {
				$remark_base .= ' · ref=' . $pay_ref;
			}
		}
		if ($pay_notes !== '') {
			$remark_base .= ' · ' . $pay_notes;
		}
		$delivered_at = $mark_delivered ? date('Y-m-d H:i:s') : '';
		$delivered_by_name = $actor_name !== '' ? $actor_name : 'Vendor';
		$delivered_by_user_id = $actor_id > 0 ? $actor_id : $owner_vendor_id;
		if ($mark_delivered) {
			$remark_base .= ' · delivered by ' . $delivered_by_name . ' (user #' . $delivered_by_user_id . ') at ' . $delivered_at;
		}
		$payment_response_json = '';
		if ($mark_paid && $payment_channel === 'mark') {
			$payment_response_json = json_encode(array(
				'channel' => 'mark',
				'tender' => $payment_method,
				'amount_received' => $pay_amt_received > 0 ? $pay_amt_received : $payable,
				'reference' => $pay_ref,
				'notes' => $pay_notes,
				'recorded_at' => date('Y-m-d H:i:s')
			));
		} elseif ($payment_channel === 'online') {
			$remark_base .= ' · online ' . $payment_method . ' awaiting payment';
			$payment_response_json = json_encode(array(
				'channel' => 'online',
				'gateway' => $payment_method,
				'sale_mode' => $sale_mode,
				'delivery_mode' => $delivery_mode !== '' ? $delivery_mode : 'store',
				'awaiting_payment' => TRUE,
				'recorded_at' => date('Y-m-d H:i:s')
			));
		}

		$this->db->trans_begin();

		$order_row = array(
			'order_unique_id' => $order_unique_id,
			'user_id' => $order_user_id,
			'user_name' => $customer_name,
			'user_phone' => $customer_phone,
			'user_email' => $customer_email,
			'order_status' => $order_status,
			'payment_status' => $payment_status,
			'payment_method' => $payment_method,
			'order_type' => 'online', // enum-safe; POS marked via source
			'type_order' => $type_order,
			'order_date' => date('Y-m-d H:i:s'),
			'delivery_date' => $mark_delivered ? $delivered_at : NULL,
			'delivered_by_user_id' => $mark_delivered ? $delivered_by_user_id : NULL,
			'delivered_by_name' => $mark_delivered ? $delivered_by_name : NULL,
			'source' => 'pos',
			'checkout_type' => 'guest_checkout',
			'total_amt' => $subtotal,
			'discount_amt' => $cart_discount,
			'payment_amount' => $payment_amount,
			'payable_amt' => $payable,
			'new_payable_amt' => $payable,
			'gst_total' => round($gst_total, 2),
			'total_weight_gm' => $total_weight_gm > 0 ? round($total_weight_gm, 2) : NULL,
			'round_off' => 0,
			'order_address' => 0,
			'currency_code' => 'INR',
			'currency' => '₹',
			'remark' => $remark_base,
			'coupon_id' => 0,
			'delivery_charge' => (string)$delivery_charge,
			'freight_charges_excl' => $delivery_charge > 0 ? $delivery_charge : 0,
			'freight_gst' => 0,
			'wallet_amount' => 0,
			'refund_amt' => 0,
			'refund_per' => 0,
			'is_seen' => 0,
			'is_refund' => 0,
			'is_wallet' => 0,
			'is_cron' => 0,
			'is_mail_sent' => 0,
			'is_wati' => 0,
			'is_track_sent' => 0,
			'is_cancel_invoice' => 0,
			'is_payment_required' => $mark_paid ? 0 : 1,
			'is_deliver_at_school' => $is_deliver_at_school,
			'ready_to_ship' => 0,
			'is_reselling' => 0,
			'margin' => 0
		);
		if ($this->db->field_exists('delivery_type', 'tbl_order_details') && $needs_student_delivery) {
			if ($delivery_mode === 'store') {
				$order_row['delivery_type'] = 'pickup';
			} elseif ($delivery_mode === 'home') {
				$order_row['delivery_type'] = 'delivery';
			} elseif ($delivery_mode === 'school') {
				$order_row['delivery_type'] = 'school';
			} elseif ($delivery_mode === 'stall') {
				$order_row['delivery_type'] = 'stall';
			}
		}
		if ($this->db->field_exists('delivery_mode', 'tbl_order_details') && $needs_student_delivery && $delivery_mode !== '') {
			$order_row['delivery_mode'] = $delivery_mode;
		}
		if ($this->db->field_exists('pos_sale_ref', 'tbl_order_details')) {
			$order_row['pos_sale_ref'] = $sale_ref;
		}
		if ($location_id > 0 && $this->db->field_exists('pos_location_id', 'tbl_order_details')) {
			$order_row['pos_location_id'] = $location_id;
		}
		$stall_id = isset($payload['stall_id']) ? (int)$payload['stall_id'] : 0;
		if ($stall_id <= 0 && $delivery_mode === 'stall' && $location_id > 0 && $this->db->table_exists('inventory_locations')) {
			$loc_ref = $this->db->select('location_ref_id')->where('id', $location_id)->limit(1)->get('inventory_locations')->row_array();
			if (!empty($loc_ref['location_ref_id'])) {
				$stall_id = (int)$loc_ref['location_ref_id'];
			}
		}
		if ($delivery_mode === 'stall' && $stall_id > 0 && $this->db->field_exists('stall_id', 'tbl_order_details')) {
			$order_row['stall_id'] = $stall_id;
		}
		if ($location_id > 0 && $this->db->field_exists('stall_name', 'tbl_order_details') && $this->db->table_exists('inventory_locations')) {
			$loc_row = $this->db->select('name')->where('id', $location_id)->limit(1)->get('inventory_locations')->row_array();
			if (!empty($loc_row['name'])) {
				$order_row['stall_name'] = trim((string)$loc_row['name']);
			}
		}
		if ($payment_response_json !== '' && $this->db->field_exists('payment_response', 'tbl_order_details')) {
			$order_row['payment_response'] = $payment_response_json;
		}
		if ($pay_ref !== '' && $this->db->field_exists('payment_id', 'tbl_order_details')) {
			$order_row['payment_id'] = substr($pay_ref, 0, 30);
		}
		if (!$mark_delivered) {
			unset($order_row['delivery_date'], $order_row['delivered_by_user_id'], $order_row['delivered_by_name']);
		}
		// Drop keys that do not exist on this tenant schema
		foreach (array_keys($order_row) as $col) {
			if (!$this->db->field_exists($col, 'tbl_order_details')) {
				unset($order_row[$col]);
			}
		}

		$this->db->insert('tbl_order_details', $order_row);
		$order_id = (int)$this->db->insert_id();
		if ($order_id <= 0) {
			$this->db->trans_rollback();
			return array('status' => 'error', 'message' => 'Failed to create order.');
		}

		// Storefront-compatible unique id: KIR1639 style
		try {
			$this->load->model('Vendor_site_settings_model');
			$order_unique_id = $this->Vendor_site_settings_model->next_order_unique_id($this->db, $order_prefix, 4);
		} catch (Exception $e) {
			$order_unique_id = $order_prefix . '-' . str_pad((string)$order_id, 4, '0', STR_PAD_LEFT);
		}
		// Ensure uniqueness if a rare collision occurs
		$tries = 0;
		while ($tries < 5) {
			$exists = $this->db->select('id')->from('tbl_order_details')
				->where('order_unique_id', $order_unique_id)
				->where('id !=', $order_id)
				->limit(1)->get()->row_array();
			if (empty($exists)) {
				break;
			}
			$tries++;
			try {
				$order_unique_id = $this->Vendor_site_settings_model->next_order_unique_id($this->db, $order_prefix, 4);
			} catch (Exception $e) {
				$order_unique_id = $order_prefix . '-' . str_pad((string)($order_id + $tries), 4, '0', STR_PAD_LEFT);
			}
		}
		$this->db->where('id', $order_id)->update('tbl_order_details', array('order_unique_id' => $order_unique_id));

		$address_id = 0;
		if ($this->db->table_exists('tbl_order_address')) {
			$addr_line = 'Counter Sale';
			$addr_city = '';
			$addr_state = '';
			$addr_pin = '';
			$addr_landmark = '';
			$addr_alt = '';
			$addr_name = $customer_name;
			$addr_mobile = $customer_phone !== '' ? $customer_phone : NULL;
			$addr_type = 'billing';

			if ($needs_student_delivery) {
				if ($delivery_mode === 'home') {
					$addr_name = trim((string)$shipping['name']);
					$addr_mobile = trim((string)$shipping['mobile_no']);
					$addr_line = trim((string)$shipping['address']);
					$addr_city = trim((string)$shipping['city']);
					$addr_state = trim((string)$shipping['state']);
					$addr_pin = trim((string)$shipping['pincode']);
					$addr_landmark = isset($shipping['landmark']) ? trim((string)$shipping['landmark']) : '';
					$addr_alt = isset($shipping['alter_mobile_no']) ? trim((string)$shipping['alter_mobile_no']) : '';
					$addr_type = 'shipping';
				} elseif ($delivery_mode === 'school') {
					$addr_line = '';
					$addr_type = 'school';
				} elseif ($delivery_mode === 'store') {
					// Keep address empty for store pickup — list UI shows "-" (not "Store Pickup").
					$addr_line = '';
					$addr_type = 'pickup';
				} elseif ($delivery_mode === 'stall') {
					// Keep address empty for stall pickup — list UI shows "-".
					$addr_line = '';
					$addr_type = 'stall';
				}
			}

			$cust_address_id = 0;
			if ($needs_student_delivery && $delivery_mode === 'home' && !empty($shipping['address_id'])) {
				$cust_address_id = (int)$shipping['address_id'];
				if ($cust_address_id > 0 && $this->db->table_exists('address') && $order_user_id > 0) {
					$owned = $this->db->where('id', $cust_address_id)->where('user_id', $order_user_id)->get('address')->row_array();
					if (!$owned) {
						$cust_address_id = 0;
					}
				}
			}

			$addr = array(
				'order_id' => $order_id,
				'order_unique_id' => $order_unique_id,
				'address_id' => $cust_address_id > 0 ? $cust_address_id : NULL,
				'user_id' => $order_user_id > 0 ? $order_user_id : NULL,
				'name' => $addr_name,
				'mobile_no' => $addr_mobile,
				'address' => $addr_line,
				'city' => $addr_city,
				'district' => '',
				'state' => $addr_state,
				'pincode' => $addr_pin,
				'landmark' => $addr_landmark,
				'alter_mobile_no' => $addr_alt !== '' ? $addr_alt : NULL,
				'country' => 'India',
				'address_type' => $addr_type,
				'created_at' => date('Y-m-d H:i:s')
			);
			if (!$this->db->field_exists('district', 'tbl_order_address')) {
				unset($addr['district']);
			}
			if (!$this->db->field_exists('landmark', 'tbl_order_address')) {
				unset($addr['landmark']);
			}
			if (!$this->db->field_exists('alter_mobile_no', 'tbl_order_address')) {
				unset($addr['alter_mobile_no']);
			}
			if (!$this->db->field_exists('created_at', 'tbl_order_address')) {
				unset($addr['created_at']);
			}
			if (!$this->db->field_exists('address_id', 'tbl_order_address') || empty($addr['address_id'])) {
				unset($addr['address_id']);
			}
			if (!$this->db->field_exists('user_id', 'tbl_order_address') || empty($addr['user_id'])) {
				unset($addr['user_id']);
			}
			$this->db->insert('tbl_order_address', $addr);
			$address_id = (int)$this->db->insert_id();
			if ($address_id > 0) {
				$this->db->where('id', $order_id)->update('tbl_order_details', array('order_address' => $address_id));
			}
		}

		$order_item_fields = $this->get_field_map('tbl_order_items');
		$has_bp_table = $this->db->table_exists('tbl_order_bookset_products');
		$bp_fields = $has_bp_table ? $this->get_field_map('tbl_order_bookset_products') : array();
		$now_ts = date('Y-m-d H:i:s');

		$line_no = 0;
		foreach ($normalized as $line) {
			$line_no++;
			$is_bookset = ($line['line_type'] === 'bookset_package');
			$excl_price = isset($line['excl_price']) ? (float)$line['excl_price'] : (float)$line['unit_price'];
			$excl_price_total = isset($line['excl_price_total']) ? (float)$line['excl_price_total'] : (float)$line['line_total'];
			$discounted_price_total = isset($line['discounted_price_total']) ? (float)$line['discounted_price_total'] : (float)$line['line_total'];
			$gst_amt = isset($line['gst_amt']) ? (float)$line['gst_amt'] : 0;
			$item_row = array(
				'order_id' => $order_id,
				'user_id' => $order_user_id,
				'product_id' => $is_bookset ? (int)$line['bookset_id'] : (int)$line['product_id'],
				'product_title' => substr((string)$line['name'], 0, 100),
				'product_qty' => (int)$line['qty'],
				'product_price' => (float)$line['unit_price'],
				'product_mrp' => (float)$line['mrp'],
				'total_price' => (float)$line['line_total'],
				'excl_price' => $excl_price,
				'excl_price_total' => $excl_price_total,
				'discounted_price_total' => $discounted_price_total,
				'discount_amt' => (float)$line['discount'],
				'product_gst' => isset($line['gst']) ? (float)$line['gst'] : 0,
				'total_gst_amt' => $gst_amt,
				'hsn' => isset($line['hsn']) ? (string)$line['hsn'] : '',
				'product_sku' => isset($line['sku']) ? (string)$line['sku'] : '',
				'weight' => isset($line['weight']) ? (float)$line['weight'] : 0,
				'refund_amt' => 0,
				'pro_order_status' => $order_status,
				'is_variation' => 0,
				'is_embroidery' => 0,
				'emb_rate' => 0,
				'emb_qty' => 0,
				'emb_price' => 0,
				'del_price' => 0,
				'order_type' => $is_bookset ? 'bookset' : (string)$line['product_type'],
				'school_id' => !empty($line['school_id']) ? (int)$line['school_id'] : NULL
			);
			if ($is_bookset) {
				$item_row['category'] = 'Bookset';
				$item_row['category_id'] = 0;
				if (isset($order_item_fields['package_id'])) {
					$item_row['package_id'] = (string)$line['package_id'];
				}
				if (isset($order_item_fields['grade_id']) && !empty($line['grade_id'])) {
					$item_row['grade_id'] = (int)$line['grade_id'];
				}
				if (isset($order_item_fields['board_id']) && !empty($line['board_id'])) {
					$item_row['board_id'] = (int)$line['board_id'];
				}
				if (isset($order_item_fields['bookset_packages_json']) && !empty($line['bookset_packages_json'])) {
					$item_row['bookset_packages_json'] = $line['bookset_packages_json'];
				}
				if (empty($item_row['product_sku'])) {
					$item_row['product_sku'] = 'BOOKSET-' . (int)$line['bookset_id'];
				}
			} else {
				$item_row['category'] = ucfirst((string)$line['product_type']);
			}
			if ($needs_student_delivery) {
				if (isset($order_item_fields['f_name'])) {
					$item_row['f_name'] = $stu_first;
				}
				if (isset($order_item_fields['s_name'])) {
					$item_row['s_name'] = $stu_last;
				}
				if (isset($order_item_fields['m_name'])) {
					$item_row['m_name'] = $stu_mid;
				}
				if (isset($order_item_fields['roll_number'])) {
					$item_row['roll_number'] = $stu_roll;
				} elseif (isset($order_item_fields['roll_no'])) {
					$item_row['roll_no'] = $stu_roll;
				}
			}
			$item_row = array_intersect_key($item_row, $order_item_fields);
			$this->db->insert('tbl_order_items', $item_row);
			$order_item_id = (int)$this->db->insert_id();

			if ($is_bookset && $has_bp_table && !empty($line['components'])) {
				$bp_batch = array();
				foreach ($line['components'] as $c) {
					$bp_row = array(
						'order_id' => $order_id,
						'order_item_id' => $order_item_id,
						'package_id' => (int)$line['package_id'],
						'package_name' => (string)$line['package_name'],
						'package_price' => (float)$line['unit_price'],
						'product_type' => (string)$c['product_type'],
						'product_id' => (int)$c['legacy_product_id'],
						'product_name' => (string)$c['display_name'],
						'quantity' => (int)$c['quantity'],
						'unit_price' => (float)$c['unit_price'],
						'total_price' => (float)$c['total_price'],
						'product_sku' => isset($c['sku']) ? (string)$c['sku'] : NULL,
						'product_isbn' => isset($c['isbn']) ? (string)$c['isbn'] : NULL,
						'weight' => isset($c['weight']) ? (float)$c['weight'] : 0,
						'created_at' => $now_ts
					);
					$bp_batch[] = array_intersect_key($bp_row, $bp_fields);
				}
				if (!empty($bp_batch)) {
					$this->db->insert_batch('tbl_order_bookset_products', $bp_batch);
				}
			}

			// Deduct stock for paid sales (may go negative / oversell)
			if ($deduct_stock_now) {
				if ($line['line_type'] === 'product') {
					$ok = $this->deduct_stock($check_location_id, (int)$line['product_id'], (float)$line['qty'], $order_id, $order_item_id, $sale_ref, $actor_id, $owner_vendor_id);
					if (!$ok) {
						$this->db->trans_rollback();
						return array('status' => 'error', 'message' => 'Stock deduction failed for ' . $line['name']);
					}
				} else {
					foreach ($line['components'] as $ci => $c) {
						$comp_qty = max(1, (float)$c['quantity']) * max(1, (float)$line['qty']);
						$ok = $this->deduct_stock(
							$check_location_id,
							(int)$c['erp_product_id'],
							$comp_qty,
							$order_id,
							$order_item_id,
							$sale_ref . ':c' . $ci,
							$actor_id,
							$owner_vendor_id
						);
						if (!$ok) {
							$this->db->trans_rollback();
							return array('status' => 'error', 'message' => 'Stock deduction failed for ' . $c['display_name']);
						}
					}
				}
			}
		}

		if ($this->db->table_exists('tbl_order_status')) {
			$status_title = isset($status_title_map[$sale_mode]) ? $status_title_map[$sale_mode] : 'Pending';
			$checkout_when = date('Y-m-d H:i:s');
			$checkout_ip = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : '';
			$deliver_human = ($delivery_mode === 'school') ? 'At school' : (($delivery_mode === 'home') ? 'At home' : (($delivery_mode === 'stall') ? 'At stall' : (($delivery_mode === 'store') ? 'At store' : '—')));
			$status_desc = (isset($remark_map[$sale_mode]) ? $remark_map[$sale_mode] : 'POS for Books sale')
				. ' · Who: ' . ($actor_name !== '' ? $actor_name : ('user#' . $actor_id))
				. ' · When: ' . $checkout_when
				. ' · From: POS Counter' . ($checkout_ip !== '' ? (' (' . $checkout_ip . ')') : '')
				. ($needs_student_delivery ? (' · Delivery: ' . $deliver_human) : '')
				. ($delivery_charge > 0 ? (' · Shipping: ₹' . number_format($delivery_charge, 2)) : '')
				. ($mark_paid ? (' · Payment: ' . strtoupper((string)$payment_method) . ' · Amount: ₹' . number_format($payable, 2)) : ' · Payment: Pending');
			if ($mark_delivered) {
				$status_title = '4';
				$status_desc = 'Order delivered'
					. ' · Who: ' . $delivered_by_name . ' (user #' . $delivered_by_user_id . ')'
					. ' · When: ' . $delivered_at
					. ' · From: POS Counter' . ($checkout_ip !== '' ? (' (' . $checkout_ip . ')') : '')
					. ' · Delivery: ' . $deliver_human
					. ($delivery_mode === 'stall' && $stall_id > 0 ? (' · Stall #' . $stall_id) : '')
					. ' · Payment: ' . strtoupper((string)$payment_method)
					. ' · Amount: ₹' . number_format($payable, 2);
			}
			$status_row = array(
				'order_id' => $order_id,
				'user_id' => $order_user_id,
				'product_id' => 0,
				'status_title' => $status_title,
				'status_desc' => $status_desc,
				'created_at' => $mark_delivered ? $delivered_at : $checkout_when
			);
			if (!$this->db->field_exists('status_title', 'tbl_order_status')) {
				unset($status_row['status_title'], $status_row['status_desc'], $status_row['product_id']);
				$status_row['order_status'] = $order_status;
				$status_row['payment_status'] = $payment_status;
			}
			$this->db->insert('tbl_order_status', $status_row);
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->log_activity($owner_vendor_id, $actor_id, 'checkout_failed', 'POS checkout failed', array(
				'sale_mode' => $sale_mode,
				'sale_ref' => $sale_ref,
				'reason' => 'transaction_failed',
				'item_count' => count($normalized),
				'subtotal' => $subtotal,
				'payable' => $payable,
				'actor_name' => $actor_name
			), array('type' => 'pos_sale', 'label' => $sale_ref));
			return array('status' => 'error', 'message' => 'Checkout failed.');
		}
		$this->db->trans_commit();

		$done_msg = 'Sale completed.';
		$action = 'checkout_order_deliver_pay';
		if ($payment_channel === 'online') {
			$done_msg = 'Order created. Complete online payment.';
			$action = 'checkout_online_pending';
		} elseif ($sale_mode === 'order_only') {
			$done_msg = 'Order placed.';
			$action = 'checkout_order_only';
		} elseif ($sale_mode === 'order_pay') {
			$done_msg = 'Order created and payment recorded.';
			$action = 'checkout_order_pay';
		}

		$line_summary = array();
		foreach ($normalized as $ln) {
			$line_summary[] = array(
				'line_type' => $ln['line_type'],
				'name' => $ln['name'],
				'qty' => $ln['qty'],
				'unit_price' => $ln['unit_price'],
				'line_total' => $ln['line_total']
			);
		}
		$this->log_activity($owner_vendor_id, $actor_id, $action, $done_msg . ' #' . $order_unique_id, array(
			'sale_mode' => $sale_mode,
			'sale_ref' => $sale_ref,
			'order_id' => $order_id,
			'order_unique_id' => $order_unique_id,
			'payment_method' => $payment_method,
			'payment_status' => $payment_status,
			'order_status' => $order_status,
			'delivery_mode' => $delivery_mode,
			'is_deliver_at_school' => $is_deliver_at_school,
			'delivered' => $mark_delivered ? 1 : 0,
			'delivered_at' => $mark_delivered ? $delivered_at : null,
			'delivered_by_user_id' => $mark_delivered ? $delivered_by_user_id : null,
			'delivered_by_name' => $mark_delivered ? $delivered_by_name : null,
			'customer_user_id' => $order_user_id,
			'customer_created' => !empty($customer_account['created']) ? 1 : 0,
			'student' => array(
				'f_name' => $stu_first,
				's_name' => $stu_last,
				'm_name' => $stu_mid,
				'roll_no' => $stu_roll
			),
			'shipping' => $shipping,
			'location_id' => $location_id,
			'customer_name' => $customer_name,
			'customer_phone' => $customer_phone,
			'subtotal' => $subtotal,
			'discount_amt' => $cart_discount,
			'payable_amt' => $payable,
			'payment_amount' => $payment_amount,
			'deduct_stock' => $deduct_stock_now ? 1 : 0,
			'item_count' => count($normalized),
			'items' => $line_summary,
			'actor_name' => $actor_name
		), array(
			'type' => 'order',
			'id' => $order_id,
			'label' => $order_unique_id
		));

		return array(
			'status' => 'success',
			'message' => $done_msg,
			'sale_mode' => $sale_mode,
			'order_id' => $order_id,
			'order_unique_id' => $order_unique_id,
			'payable_amt' => $payable,
			'invoice_url' => $mark_paid ? site_url('orders/download_invoice/' . $order_unique_id . '?print=1') : '',
			'customer_user_id' => $order_user_id,
			'customer_created' => !empty($customer_account['created']) ? 1 : 0,
			'awaiting_online_payment' => ($payment_channel === 'online') ? 1 : 0,
			'payment_channel' => $payment_channel,
			'payment_method' => $payment_method,
			'delivery_mode' => $delivery_mode
		);
	}

	/**
	 * After gateway success: mark paid, deduct stock / deliver per original sale_mode.
	 */
	public function finalize_online_payment($owner_vendor_id, $actor_id, $order_id, $gateway, $payment_id, $raw = array(), $actor_name = '')
	{
		$owner_vendor_id = (int)$owner_vendor_id;
		$actor_id = (int)$actor_id;
		$order_id = (int)$order_id;
		$gateway = strtolower(trim((string)$gateway));
		$payment_id = trim((string)$payment_id);
		$actor_name = trim((string)$actor_name);
		if ($actor_name === '') {
			$actor_name = 'Vendor';
		}
		if ($order_id <= 0) {
			return array('status' => 'error', 'message' => 'Invalid order.');
		}

		$order = $this->db->where('id', $order_id)->get('tbl_order_details')->row_array();
		if (empty($order)) {
			return array('status' => 'error', 'message' => 'Order not found.');
		}
		$order_unique_id = (string)$order['order_unique_id'];
		if (strtolower((string)$order['payment_status']) === 'success') {
			return array(
				'status' => 'success',
				'message' => 'Payment already recorded.',
				'order_id' => $order_id,
				'order_unique_id' => $order_unique_id,
				'already_paid' => 1,
				'invoice_url' => site_url('orders/download_invoice/' . $order_unique_id . '?print=1')
			);
		}

		$sale_mode = 'order_pay';
		$delivery_mode = 'store';
		$meta = array();
		if (!empty($order['payment_response'])) {
			$decoded = json_decode((string)$order['payment_response'], TRUE);
			if (is_array($decoded)) {
				$meta = $decoded;
				if (!empty($decoded['sale_mode'])) {
					$sale_mode = strtolower(trim((string)$decoded['sale_mode']));
				}
				if (!empty($decoded['delivery_mode'])) {
					$delivery_mode = strtolower(trim((string)$decoded['delivery_mode']));
				}
			}
		}
		if (!in_array($sale_mode, array('order_pay', 'order_deliver_pay', 'order_only'), TRUE)) {
			$sale_mode = 'order_pay';
		}
		if (!in_array($delivery_mode, array('school', 'store', 'stall', 'home'), TRUE)) {
			$delivery_mode = 'store';
		}

		$deduct_stock_now = ($sale_mode === 'order_deliver_pay' || $sale_mode === 'order_pay');
		$mark_delivered = ($sale_mode === 'order_deliver_pay');
		$location_id = isset($order['pos_location_id']) ? (int)$order['pos_location_id'] : 0;
		$payable = isset($order['payable_amt']) ? (float)$order['payable_amt'] : 0;
		$when = date('Y-m-d H:i:s');
		$ip = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : '';

		$payment_response = array(
			'channel' => 'online',
			'gateway' => $gateway,
			'sale_mode' => $sale_mode,
			'delivery_mode' => $delivery_mode,
			'payment_id' => $payment_id,
			'verified_at' => $when,
			'raw' => $raw
		);

		$update = array(
			'payment_status' => 'success',
			'payment_method' => $gateway,
			'payment_amount' => $payable,
			'is_payment_required' => 0,
			'payment_response' => json_encode($payment_response)
		);
		if ($payment_id !== '' && $this->db->field_exists('payment_id', 'tbl_order_details')) {
			$update['payment_id'] = substr($payment_id, 0, 80);
		}
		if ($mark_delivered) {
			$update['order_status'] = 4;
			$update['delivery_date'] = $when;
			if ($this->db->field_exists('delivered_by_user_id', 'tbl_order_details')) {
				$update['delivered_by_user_id'] = $actor_id > 0 ? $actor_id : $owner_vendor_id;
			}
			if ($this->db->field_exists('delivered_by_name', 'tbl_order_details')) {
				$update['delivered_by_name'] = $actor_name;
			}
		}
		$remark = isset($order['remark']) ? (string)$order['remark'] : '';
		$remark = preg_replace('/\s*·\s*online [a-z0-9_]+ awaiting payment/i', '', $remark);
		$remark .= ' · online ' . $gateway . ' paid · ' . $payment_id . ' at ' . $when;
		$update['remark'] = $remark;

		foreach (array_keys($update) as $col) {
			if (!$this->db->field_exists($col, 'tbl_order_details')) {
				unset($update[$col]);
			}
		}

		$this->db->trans_begin();
		$this->db->where('id', $order_id)->update('tbl_order_details', $update);

		if ($deduct_stock_now && $location_id > 0) {
			$items = $this->db->where('order_id', $order_id)->get('tbl_order_items')->result_array();
			$sale_ref = !empty($order['pos_sale_ref']) ? (string)$order['pos_sale_ref'] : $order_unique_id;
			foreach ($items as $it) {
				$order_item_id = (int)$it['id'];
				$product_id = isset($it['product_id']) ? (int)$it['product_id'] : 0;
				$qty = isset($it['product_qty']) ? (float)$it['product_qty'] : (isset($it['qty']) ? (float)$it['qty'] : 0);
				$is_bookset = !empty($it['bookset_id']) || (isset($it['product_type']) && stripos((string)$it['product_type'], 'bookset') !== FALSE);
				if ($is_bookset && $this->db->table_exists('tbl_order_bookset_products')) {
					$comps = $this->db->where('order_item_id', $order_item_id)->get('tbl_order_bookset_products')->result_array();
					foreach ($comps as $ci => $c) {
						$erp_pid = 0;
						// Resolve ERP product id from component
						if (!empty($c['product_id']) && $this->db->table_exists('product')) {
							// product_id here is often legacy storefront id; try erp via sku/name fallbacks in deduct
						}
						$erp_pid = $this->resolve_erp_product_id_for_bookset_component($c);
						if ($erp_pid <= 0) {
							continue;
						}
						$comp_qty = max(1, (float)$c['quantity']) * max(1, $qty);
						$this->deduct_stock($location_id, $erp_pid, $comp_qty, $order_id, $order_item_id, $sale_ref . ':c' . $ci, $actor_id, $owner_vendor_id);
					}
				} elseif ($product_id > 0 && $qty > 0) {
					$this->deduct_stock($location_id, $product_id, $qty, $order_id, $order_item_id, $sale_ref, $actor_id, $owner_vendor_id);
				}
			}
		}

		if ($this->db->table_exists('tbl_order_status')) {
			$this->db->insert('tbl_order_status', array(
				'order_id' => $order_id,
				'user_id' => isset($order['user_id']) ? (int)$order['user_id'] : 0,
				'product_id' => 0,
				'status_title' => 'Online Payment',
				'status_desc' => 'Who: ' . $actor_name
					. ' · When: ' . $when
					. ' · From: POS Online (' . strtoupper($gateway) . ')'
					. ($ip !== '' ? (' · IP: ' . $ip) : '')
					. ' · Payment ID: ' . $payment_id
					. ' · Amount: ₹' . number_format($payable, 2)
					. ($mark_delivered ? ' · Delivered at store' : ''),
				'created_at' => $when
			));
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return array('status' => 'error', 'message' => 'Failed to finalize payment.');
		}
		$this->db->trans_commit();

		$this->log_activity($owner_vendor_id, $actor_id, 'online_payment_success', 'Online payment success #' . $order_unique_id, array(
			'sale_mode' => $sale_mode,
			'gateway' => $gateway,
			'payment_id' => $payment_id,
			'order_id' => $order_id,
			'order_unique_id' => $order_unique_id,
			'deduct_stock' => $deduct_stock_now ? 1 : 0,
			'delivered' => $mark_delivered ? 1 : 0,
			'actor_name' => $actor_name
		), array('type' => 'order', 'id' => $order_id, 'label' => $order_unique_id));

		return array(
			'status' => 'success',
			'message' => 'Payment successful.',
			'order_id' => $order_id,
			'order_unique_id' => $order_unique_id,
			'invoice_url' => site_url('orders/download_invoice/' . $order_unique_id . '?print=1'),
			'sale_mode' => $sale_mode
		);
	}

	/**
	 * Best-effort map bookset component row → ERP product id.
	 */
	private function resolve_erp_product_id_for_bookset_component($c)
	{
		if (!is_array($c)) {
			return 0;
		}
		if (!empty($c['erp_product_id'])) {
			return (int)$c['erp_product_id'];
		}
		$ptype = isset($c['product_type']) ? (string)$c['product_type'] : '';
		$legacy = isset($c['product_id']) ? (int)$c['product_id'] : 0;
		if ($legacy > 0) {
			$eid = (int)$this->resolve_erp_product_id($ptype, $legacy);
			if ($eid > 0) {
				return $eid;
			}
		}
		$sku = isset($c['product_sku']) ? trim((string)$c['product_sku']) : '';
		if ($sku !== '' && $this->db->table_exists('erp_products') && $this->db->field_exists('sku', 'erp_products')) {
			$row = $this->db->select('id')->where('sku', $sku)->limit(1)->get('erp_products')->row_array();
			if (!empty($row['id'])) {
				return (int)$row['id'];
			}
		}
		return 0;
	}

	private function deduct_stock($location_id, $product_id, $qty, $order_id, $order_item_id, $sale_ref, $actor_id, $owner_vendor_id)
	{
		$location_id = (int)$location_id;
		$product_id = (int)$product_id;
		$qty = (float)$qty;
		if ($product_id <= 0 || $qty <= 0) {
			return FALSE;
		}
		if (!$this->db->table_exists('inventory_stock_snapshot') || !$this->db->table_exists('inventory_stock_movements')) {
			return FALSE;
		}

		// Allocate across warehouses when location_id = 0 (All)
		if ($location_id <= 0) {
			$remaining = $qty;
			$stock_by = $this->get_stock_by_location($product_id);
			// Prefer warehouses with stock first, then admin
			usort($stock_by, function ($a, $b) {
				$aw = ($a['location_type'] === 'warehouse') ? 0 : 1;
				$bw = ($b['location_type'] === 'warehouse') ? 0 : 1;
				if ($aw !== $bw) {
					return $aw - $bw;
				}
				return ((float)$b['qty'] <=> (float)$a['qty']);
			});
			$part = 0;
			foreach ($stock_by as $sb) {
				if ($remaining <= 0) {
					break;
				}
				$take = min($remaining, (float)$sb['qty']);
				if ($take <= 0) {
					continue;
				}
				$ok = $this->deduct_stock_from_location(
					(int)$sb['location_id'],
					$product_id,
					$take,
					$order_id,
					$order_item_id,
					$sale_ref . ':L' . (int)$sb['location_id'] . 'p' . $part,
					$actor_id,
					$owner_vendor_id
				);
				if (!$ok) {
					return FALSE;
				}
				$remaining -= $take;
				$part++;
			}
			return $remaining <= 0.00001;
		}

		return $this->deduct_stock_from_location($location_id, $product_id, $qty, $order_id, $order_item_id, $sale_ref, $actor_id, $owner_vendor_id);
	}

	private function deduct_stock_from_location($location_id, $product_id, $qty, $order_id, $order_item_id, $sale_ref, $actor_id, $owner_vendor_id)
	{
		$location_id = (int)$location_id;
		$product_id = (int)$product_id;
		$qty = (float)$qty;
		if ($location_id <= 0 || $product_id <= 0 || $qty <= 0) {
			return FALSE;
		}

		$external_ref = substr('pos_sale_out:' . $sale_ref . ':' . $product_id . ':' . $order_item_id, 0, 120);
		$exists = $this->db->select('id')->from('inventory_stock_movements')->where('external_ref', $external_ref)->limit(1)->get()->row_array();
		if (!empty($exists['id'])) {
			return TRUE;
		}

		$row = $this->db
			->where('location_id', $location_id)
			->where('item_type', 'book')
			->where('item_ref_id', $product_id)
			->group_start()
				->where('variation_key', 'default')
				->or_where('variation_key IS NULL', NULL, FALSE)
				->or_where('variation_key', '')
			->group_end()
			->order_by('id', 'ASC')
			->limit(1)
			->get('inventory_stock_snapshot')
			->row_array();

		$before = $row ? (float)$row['qty_available'] : 0.0;
		// Allow negative stock for paid POS sales (over-sell).
		$after = $before - $qty;

		if (!empty($row['id'])) {
			$this->db->where('id', (int)$row['id'])->update('inventory_stock_snapshot', array('qty_available' => $after));
		} else {
			$snap = array(
				'location_id' => $location_id,
				'item_type' => 'book',
				'item_ref_id' => $product_id,
				'variation_key' => 'default',
				'qty_available' => $after,
				'school_id' => 0,
				'branch_id' => 0
			);
			foreach (array_keys($snap) as $col) {
				if (!$this->db->field_exists($col, 'inventory_stock_snapshot')) {
					unset($snap[$col]);
				}
			}
			$this->db->insert('inventory_stock_snapshot', $snap);
			if ((int)$this->db->insert_id() <= 0) {
				return FALSE;
			}
		}

		$movement = array(
			'movement_type' => 'pos_sale_out',
			'external_ref' => $external_ref,
			'order_id' => (int)$order_id,
			'order_item_id' => (int)$order_item_id,
			'location_id' => $location_id,
			'item_type' => 'book',
			'item_ref_id' => $product_id,
			'variation_key' => 'default',
			'school_id' => 0,
			'branch_id' => 0,
			'qty_delta' => -1 * abs($qty),
			'qty_before' => $before,
			'qty_after' => $after,
			'actor_type' => 'vendor_admin',
			'actor_id' => $actor_id > 0 ? $actor_id : $owner_vendor_id,
			'remarks' => $after < 0 ? 'POS for Books sale (oversell / negative stock)' : 'POS for Books sale',
			'meta_json' => json_encode(array(
				'sale_ref' => $sale_ref,
				'order_id' => $order_id,
				'negative_stock' => $after < 0 ? 1 : 0
			))
		);
		foreach (array_keys($movement) as $col) {
			if (!$this->db->field_exists($col, 'inventory_stock_movements')) {
				unset($movement[$col]);
			}
		}
		$this->db->insert('inventory_stock_movements', $movement);
		return TRUE;
	}

	/**
	 * Load an unpaid/pending order for POS collect-payment UI.
	 * $ref can be numeric order id or order_unique_id.
	 */
	protected function resolve_any_erp_product_id($product_id, $product_type = '', $product_name = '')
	{
		$pid = (int)$product_id;
		$ptype = strtolower(trim((string)$product_type));
		if (!$this->db->table_exists('erp_products')) {
			return 0;
		}
		if ($ptype !== '' && $pid > 0) {
			$eid = $this->resolve_erp_product_id($ptype, $pid);
			if ($eid > 0) return $eid;
		}
		if ($pid > 0) {
			$direct = $this->db->select('id')
				->from('erp_products')
				->where('id', $pid)
				->where('is_deleted', 0)
				->limit(1)
				->get()
				->row_array();
			if (!empty($direct['id'])) {
				return (int)$direct['id'];
			}
			$legacy = $this->db->select('id')
				->from('erp_products')
				->where('legacy_id', $pid)
				->where('is_deleted', 0)
				->limit(1)
				->get()
				->row_array();
			if (!empty($legacy['id'])) {
				return (int)$legacy['id'];
			}
		}
		$pname = trim((string)$product_name);
		if ($pname !== '' && $this->db->field_exists('title', 'erp_products')) {
			$by_name = $this->db->select('id')
				->from('erp_products')
				->where('title', $pname)
				->where('is_deleted', 0)
				->limit(1)
				->get()
				->row_array();
			if (!empty($by_name['id'])) {
				return (int)$by_name['id'];
			}
		}
		return 0;
	}

	protected function attach_warehouse_stock_to_order_detail(&$detail, $location_id = 0)
	{
		$location_id = (int)$location_id;
		if ($location_id <= 0) {
			$locs = $this->get_locations();
			if (!empty($locs[0]['id'])) {
				$location_id = (int)$locs[0]['id'];
			}
		}
		if ($location_id <= 0) {
			return;
		}

		$locs_all = $this->get_locations();
		if (!empty($detail['bookset_products']) && is_array($detail['bookset_products'])) {
			foreach ($detail['bookset_products'] as &$bp) {
				$pid = isset($bp['erp_product_id']) && (int)$bp['erp_product_id'] > 0
					? (int)$bp['erp_product_id']
					: (isset($bp['product_id']) ? (int)$bp['product_id'] : 0);
				$ptype = isset($bp['product_type']) ? (string)$bp['product_type'] : '';
				$pname = isset($bp['product_name']) ? (string)$bp['product_name'] : (isset($bp['display_name']) ? (string)$bp['display_name'] : '');
				$eid = $this->resolve_any_erp_product_id($pid, $ptype, $pname);
				$bp['erp_product_id'] = $eid;
				$bp['qty_available'] = $eid > 0 ? $this->get_stock_qty($location_id, $eid) : NULL;
			}
			unset($bp);
		}

		if (!empty($detail['items']) && is_array($detail['items'])) {
			foreach ($detail['items'] as &$it) {
				if (!empty($it['bookset_packages_json'])) {
					$parsed = is_string($it['bookset_packages_json'])
						? json_decode($it['bookset_packages_json'], TRUE)
						: $it['bookset_packages_json'];
					if (is_array($parsed) && !empty($parsed['packages']) && is_array($parsed['packages'])) {
						foreach ($parsed['packages'] as &$pkg) {
							if (!empty($pkg['products']) && is_array($pkg['products'])) {
								foreach ($pkg['products'] as &$p) {
									$pid = isset($p['erp_product_id']) && (int)$p['erp_product_id'] > 0
										? (int)$p['erp_product_id']
										: (isset($p['product_id']) ? (int)$p['product_id'] : 0);
									$ptype = isset($p['product_type']) ? (string)$p['product_type'] : '';
									$pname = isset($p['product_name']) ? (string)$p['product_name'] : (isset($p['display_name']) ? (string)$p['display_name'] : '');
									$eid = $this->resolve_any_erp_product_id($pid, $ptype, $pname);
									$p['erp_product_id'] = $eid;
									$p['qty_available'] = $eid > 0 ? $this->get_stock_qty($location_id, $eid) : NULL;
								}
								unset($p);
							}
						}
						unset($pkg);
						$it['bookset_packages_json'] = json_encode($parsed);
					}
				} elseif (!empty($it['product_id']) && empty($it['package_id']) && empty($it['bookset_id'])) {
					$eid = $this->resolve_any_erp_product_id((int)$it['product_id'], isset($it['order_type']) ? (string)$it['order_type'] : '', isset($it['product_name']) ? (string)$it['product_name'] : '');
					if ($eid > 0) {
						$it['erp_product_id'] = $eid;
						$it['qty_available'] = $this->get_stock_qty($location_id, $eid);
						$it['stock_by_location'] = $this->get_stock_by_location($eid, $locs_all);
					}
				}
			}
			unset($it);
		}
	}

	public function get_pending_for_payment($ref, $location_id = 0)
	{
		$ref = trim((string)$ref);
		if ($ref === '' || !$this->db->table_exists('tbl_order_details')) {
			return NULL;
		}
		$this->db->reset_query();
		$this->db->from('tbl_order_details');
		if (ctype_digit($ref)) {
			$this->db->where('id', (int)$ref);
		} else {
			$this->db->where('order_unique_id', $ref);
		}
		$order = $this->db->limit(1)->get()->row_array();
		if (empty($order)) {
			return NULL;
		}
		$ps = strtolower(trim((string)(isset($order['payment_status']) ? $order['payment_status'] : '')));
		$pm = strtolower(trim((string)(isset($order['payment_method']) ? $order['payment_method'] : '')));
		if ($ps === 'success' || $ps === 'paid' || $ps === 'captured') {
			return array('status' => 'error', 'message' => 'This order is already paid.', 'order' => $order);
		}
		$awaiting_statuses = array('pending', 'failed', 'unpaid', 'cod', 'payment_at_school', 'payment_at_scho', 'pay_later', '');
		$awaiting_methods = array('pending', 'cod', 'payment_at_school', 'payment_at_scho', 'pay_later');
		if (!in_array($ps, $awaiting_statuses, TRUE) && !in_array($pm, $awaiting_methods, TRUE)) {
			return array('status' => 'error', 'message' => 'This order is not awaiting payment.', 'order' => $order);
		}

		$detail = NULL;
		if (isset($order['source']) && strtolower((string)$order['source']) === 'pos') {
			$detail = $this->get_sale((int)$order['id']);
		}
		if (empty($detail)) {
			$items = array();
			if ($this->db->table_exists('tbl_order_items')) {
				$items = $this->db->where('order_id', (int)$order['id'])->get('tbl_order_items')->result_array();
			}
			$bookset_products = array();
			if ($this->db->table_exists('tbl_order_bookset_products')) {
				$bookset_products = $this->db->where('order_id', (int)$order['id'])->get('tbl_order_bookset_products')->result_array();
			}
			$address = NULL;
			if ($this->db->table_exists('tbl_order_address') && !empty($order['order_address'])) {
				$address = $this->db->where('id', (int)$order['order_address'])->get('tbl_order_address')->row_array();
			}
			$detail = array(
				'order' => $order,
				'items' => $items,
				'bookset_products' => $bookset_products,
				'address' => $address
			);
		}

		$delivery_mode = '';
		if (!empty($order['delivery_mode'])) {
			$dm_raw = strtolower(trim((string)$order['delivery_mode']));
			if (in_array($dm_raw, array('store', 'school', 'home', 'stall'), TRUE)) {
				$delivery_mode = $dm_raw;
			} elseif ($dm_raw === 'at_stall' || $dm_raw === 'at-stall') {
				$delivery_mode = 'stall';
			}
		}
		if ($delivery_mode === '' && $this->db->field_exists('delivery_type', 'tbl_order_details')) {
			$dt = strtolower(trim((string)(isset($order['delivery_type']) ? $order['delivery_type'] : '')));
			if ($dt === 'pickup' || $dt === 'store') $delivery_mode = 'store';
			elseif ($dt === 'school') $delivery_mode = 'school';
			elseif ($dt === 'stall' || $dt === 'at_stall' || $dt === 'at-stall') $delivery_mode = 'stall';
			elseif ($dt === 'delivery' || $dt === 'home') $delivery_mode = 'home';
		}
		if ($delivery_mode === '' && !empty($order['is_deliver_at_school'])) {
			$delivery_mode = 'school';
		}
		if ($delivery_mode === '' && !empty($order['remark']) && preg_match('/delivery=(school|store|stall|home)/i', (string)$order['remark'], $m)) {
			$delivery_mode = strtolower($m[1]);
		}
		if ($delivery_mode === '') {
			$delivery_mode = 'store';
		}

		$student = array('f_name' => '', 'm_name' => '', 's_name' => '', 'roll_no' => '');
		if (!empty($detail['items'])) {
			$first = $detail['items'][0];
			$student['f_name'] = isset($first['f_name']) ? (string)$first['f_name'] : '';
			$student['s_name'] = isset($first['s_name']) ? (string)$first['s_name'] : '';
			$student['m_name'] = isset($first['m_name']) ? (string)$first['m_name'] : '';
			$student['roll_no'] = isset($first['roll_number']) ? (string)$first['roll_number'] : (isset($first['roll_no']) ? (string)$first['roll_no'] : '');
		}

		$this->attach_warehouse_stock_to_order_detail($detail, $location_id);

		return array(
			'status' => 'success',
			'order' => $detail['order'],
			'items' => $detail['items'],
			'bookset_products' => isset($detail['bookset_products']) ? $detail['bookset_products'] : array(),
			'address' => $detail['address'],
			'delivery_mode' => $delivery_mode,
			'student' => $student
		);
	}

	/**
	 * Mark pending payment as collected (cash/card/upi/other) and optionally change delivery.
	 */
	public function mark_payment($owner_vendor_id, $actor_id, $payload)
	{
		$owner_vendor_id = (int)$owner_vendor_id;
		$actor_id = (int)$actor_id;
		$actor_name = isset($payload['actor_name']) ? trim((string)$payload['actor_name']) : '';
		$ref = '';
		if (!empty($payload['order_unique_id'])) {
			$ref = trim((string)$payload['order_unique_id']);
		} elseif (!empty($payload['order_id'])) {
			$ref = (string)(int)$payload['order_id'];
		}
		$pending = $this->get_pending_for_payment($ref);
		if (empty($pending) || (isset($pending['status']) && $pending['status'] === 'error')) {
			return array(
				'status' => 'error',
				'message' => !empty($pending['message']) ? $pending['message'] : 'Order not found or not awaiting payment.'
			);
		}
		$order = $pending['order'];
		$order_id = (int)$order['id'];
		$order_unique_id = (string)$order['order_unique_id'];
		$old_delivery = isset($pending['delivery_mode']) ? $pending['delivery_mode'] : '';

		$payment_method = isset($payload['payment_method']) ? strtolower(trim((string)$payload['payment_method'])) : 'cash';
		$allowed_pay = array('cash', 'upi', 'card', 'other');
		if (!in_array($payment_method, $allowed_pay, TRUE)) {
			$payment_method = 'cash';
		}
		$payment_info = (isset($payload['payment_info']) && is_array($payload['payment_info'])) ? $payload['payment_info'] : array();
		$pay_ref = isset($payment_info['reference']) ? trim((string)$payment_info['reference']) : '';
		$pay_notes = isset($payment_info['notes']) ? trim((string)$payment_info['notes']) : '';
		$pay_amt_received = isset($payment_info['amount_received']) ? (float)$payment_info['amount_received'] : 0;

		// Delivery mode is immutable during mark payment — only address may be updated for home delivery.
		$delivery_mode = $old_delivery !== '' ? $old_delivery : 'store';
		if (!in_array($delivery_mode, array('school', 'store', 'stall', 'home'), TRUE)) {
			$delivery_mode = 'store';
		}
		$shipping = (isset($payload['shipping']) && is_array($payload['shipping'])) ? $payload['shipping'] : array();

		$payable = isset($order['payable_amt']) ? (float)$order['payable_amt'] : 0;
		$old_delivery_charge = isset($order['delivery_charge']) ? (float)$order['delivery_charge'] : 0;
		$delivery_charge = $old_delivery_charge;
		if ($delivery_mode === 'home') {
			$delivery_charge = isset($payload['delivery_charge']) ? max(0, (float)$payload['delivery_charge']) : 0;
			if ($delivery_charge <= 0) {
				try {
					$this->load->model('Vendor_site_settings_model');
					$site = $this->Vendor_site_settings_model->get_settings($owner_vendor_id);
					if (is_array($site) && isset($site['shipping_charge'])) {
						$delivery_charge = max(0, (float)$site['shipping_charge']);
					}
				} catch (Exception $e) {
					$delivery_charge = 0;
				}
			}
			$need = array('name', 'mobile_no', 'pincode', 'state', 'city', 'address');
			foreach ($need as $k) {
				if (!isset($shipping[$k]) || trim((string)$shipping[$k]) === '') {
					// Allow existing address if already on file
					$existing = isset($pending['address']) && is_array($pending['address']) ? $pending['address'] : array();
					$map = array(
						'name' => 'name', 'mobile_no' => 'mobile_no', 'pincode' => 'pincode',
						'state' => 'state', 'city' => 'city', 'address' => 'address'
					);
					$ek = $map[$k];
					if (empty($existing[$ek])) {
						return array('status' => 'error', 'message' => 'Complete the shipping address for home delivery.');
					}
					$shipping[$k] = $existing[$ek];
				}
			}
		} else {
			$delivery_charge = 0;
		}

		// Recalculate payable when delivery charge changes
		$base_payable = $payable - $old_delivery_charge;
		if ($base_payable < 0) {
			$base_payable = isset($order['total_amt']) ? max(0, (float)$order['total_amt'] - (float)(isset($order['discount_amt']) ? $order['discount_amt'] : 0)) : $payable;
		}
		$new_payable = max(0, $base_payable + $delivery_charge);
		if ($pay_amt_received <= 0) {
			$pay_amt_received = $new_payable;
		}

		$payment_response_json = json_encode(array(
			'channel' => 'mark',
			'tender' => $payment_method,
			'amount_received' => $pay_amt_received,
			'reference' => $pay_ref,
			'notes' => $pay_notes,
			'delivery_mode' => $delivery_mode,
			'delivery_mode_before' => $old_delivery,
			'marked_by' => $actor_name,
			'marked_by_id' => $actor_id,
			'recorded_at' => date('Y-m-d H:i:s')
		));

		$update = array(
			'payment_status' => 'success',
			'payment_method' => $payment_method,
			'payment_amount' => $pay_amt_received,
			'payable_amt' => $new_payable,
			'new_payable_amt' => $new_payable,
			'delivery_charge' => (string)$delivery_charge,
			'is_payment_required' => 0,
			'is_deliver_at_school' => ($delivery_mode === 'school') ? 1 : 0
		);
		if ($this->db->field_exists('freight_charges_excl', 'tbl_order_details')) {
			$update['freight_charges_excl'] = $delivery_charge > 0 ? $delivery_charge : 0;
		}
		if ($this->db->field_exists('delivery_type', 'tbl_order_details')) {
			if ($delivery_mode === 'store') $update['delivery_type'] = 'pickup';
			elseif ($delivery_mode === 'home') $update['delivery_type'] = 'delivery';
			elseif ($delivery_mode === 'school') $update['delivery_type'] = 'school';
			elseif ($delivery_mode === 'stall') $update['delivery_type'] = 'stall';
		}
		if ($this->db->field_exists('delivery_mode', 'tbl_order_details')) {
			$update['delivery_mode'] = $delivery_mode;
		}
		if ($this->db->field_exists('payment_response', 'tbl_order_details')) {
			$update['payment_response'] = $payment_response_json;
		}
		if ($pay_ref !== '' && $this->db->field_exists('payment_id', 'tbl_order_details')) {
			$update['payment_id'] = substr($pay_ref, 0, 30);
		}
		$remark = isset($order['remark']) ? (string)$order['remark'] : '';
		// Keep a single current delivery= token in remark for UI fallbacks
		if (preg_match('/delivery=(school|store|stall|home)/i', $remark)) {
			$remark = preg_replace('/delivery=(school|store|stall|home)/i', 'delivery=' . $delivery_mode, $remark, 1);
		} else {
			$remark .= ' · delivery=' . $delivery_mode;
		}
		$remark .= ' · payment marked by ' . ($actor_name !== '' ? $actor_name : ('user#' . $actor_id)) . ' at ' . date('Y-m-d H:i:s');
		if ($old_delivery !== '' && $old_delivery !== $delivery_mode) {
			$remark .= ' · delivery changed ' . $old_delivery . '→' . $delivery_mode;
		}
		$update['remark'] = $remark;

		foreach (array_keys($update) as $col) {
			if (!$this->db->field_exists($col, 'tbl_order_details')) {
				unset($update[$col]);
			}
		}

		$this->db->trans_begin();
		$this->db->where('id', $order_id)->update('tbl_order_details', $update);

		if ($delivery_mode === 'home' && $this->db->table_exists('tbl_order_address')) {
			$addr_row = array(
				'order_id' => $order_id,
				'order_unique_id' => $order_unique_id,
				'name' => trim((string)$shipping['name']),
				'mobile_no' => trim((string)$shipping['mobile_no']),
				'address' => trim((string)$shipping['address']),
				'city' => trim((string)$shipping['city']),
				'state' => trim((string)$shipping['state']),
				'pincode' => trim((string)$shipping['pincode']),
				'landmark' => isset($shipping['landmark']) ? trim((string)$shipping['landmark']) : '',
				'alter_mobile_no' => isset($shipping['alter_mobile_no']) ? trim((string)$shipping['alter_mobile_no']) : '',
				'country' => 'India',
				'address_type' => 'shipping'
			);
			foreach (array_keys($addr_row) as $col) {
				if ($col !== 'order_id' && !$this->db->field_exists($col, 'tbl_order_address')) {
					unset($addr_row[$col]);
				}
			}
			$existing_addr_id = !empty($order['order_address']) ? (int)$order['order_address'] : 0;
			if ($existing_addr_id > 0) {
				$this->db->where('id', $existing_addr_id)->update('tbl_order_address', $addr_row);
			} else {
				if ($this->db->field_exists('created_at', 'tbl_order_address')) {
					$addr_row['created_at'] = date('Y-m-d H:i:s');
				}
				$this->db->insert('tbl_order_address', $addr_row);
				$new_addr_id = (int)$this->db->insert_id();
				if ($new_addr_id > 0) {
					$this->db->where('id', $order_id)->update('tbl_order_details', array('order_address' => $new_addr_id));
				}
			}
		}

		$mark_when = date('Y-m-d H:i:s');
		$mark_ip = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : '';
		$mark_who = $actor_name !== '' ? $actor_name : ('user#' . $actor_id);
		$deliver_label = function ($mode) {
			$mode = strtolower(trim((string)$mode));
			if ($mode === 'school') return 'At school';
			if ($mode === 'home') return 'At home';
			if ($mode === 'stall') return 'At stall';
			if ($mode === 'store') return 'At store';
			return $mode !== '' ? $mode : '—';
		};
		$old_deliver_label = $deliver_label($old_delivery);
		$new_deliver_label = $deliver_label($delivery_mode);
		$delivery_changed = ($old_delivery !== '' && $old_delivery !== $delivery_mode);

		if ($this->db->table_exists('tbl_order_status')) {
			$pay_desc = 'Who: ' . $mark_who
				. ' · When: ' . $mark_when
				. ' · From: POS Counter' . ($mark_ip !== '' ? (' (' . $mark_ip . ')') : '')
				. ' · Payment: ' . strtoupper($payment_method)
				. ' · Amount: ₹' . number_format($pay_amt_received, 2)
				. ($pay_ref !== '' ? (' · Ref: ' . $pay_ref) : '')
				. ' · Delivery: ' . ($delivery_changed ? ($old_deliver_label . ' → ' . $new_deliver_label) : $new_deliver_label)
				. ($delivery_charge > 0 ? (' · Shipping: ₹' . number_format($delivery_charge, 2)) : '')
				. ' · Payable: ₹' . number_format($new_payable, 2)
				. ($pay_notes !== '' ? (' · Notes: ' . $pay_notes) : '');
			$this->db->insert('tbl_order_status', array(
				'order_id' => $order_id,
				'user_id' => isset($order['user_id']) ? (int)$order['user_id'] : 0,
				'product_id' => 0,
				'status_title' => 'Payment Marked',
				'status_desc' => $pay_desc,
				'created_at' => $mark_when
			));

			if ($delivery_changed) {
				$this->db->insert('tbl_order_status', array(
					'order_id' => $order_id,
					'user_id' => isset($order['user_id']) ? (int)$order['user_id'] : 0,
					'product_id' => 0,
					'status_title' => 'Delivery Updated',
					'status_desc' => 'Who: ' . $mark_who
						. ' · When: ' . $mark_when
						. ' · From: POS Counter' . ($mark_ip !== '' ? (' (' . $mark_ip . ')') : '')
						. ' · Changed: ' . $old_deliver_label . ' → ' . $new_deliver_label
						. ($delivery_mode === 'home'
							? (' · Home delivery shipping ₹' . number_format($delivery_charge, 2) . ' applied')
							: ' · Shipping charge removed'),
					'created_at' => $mark_when
				));
			}
		}

		// Keep IP + delivery change in activity meta for timeline
		$payload_meta_extra = array(
			'ip_address' => $mark_ip,
			'from' => 'POS Counter',
			'when' => $mark_when,
			'delivery_changed' => $delivery_changed ? 1 : 0,
			'delivery_label' => $new_deliver_label,
			'delivery_label_before' => $old_deliver_label
		);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return array('status' => 'error', 'message' => 'Failed to mark payment.');
		}
		$this->db->trans_commit();

		$this->log_activity($owner_vendor_id, $actor_id, 'mark_payment', 'Marked payment for #' . $order_unique_id, array_merge(array(
			'actor_name' => $actor_name,
			'payment_method' => $payment_method,
			'amount_received' => $pay_amt_received,
			'reference' => $pay_ref,
			'notes' => $pay_notes,
			'delivery_mode' => $delivery_mode,
			'delivery_mode_before' => $old_delivery,
			'delivery_charge' => $delivery_charge,
			'payable' => $new_payable,
			'order_id' => $order_id,
			'order_unique_id' => $order_unique_id
		), isset($payload_meta_extra) && is_array($payload_meta_extra) ? $payload_meta_extra : array()), array('type' => 'pos_sale', 'id' => $order_id, 'label' => $order_unique_id));

		return array(
			'status' => 'success',
			'message' => 'Payment marked successfully.',
			'order_id' => $order_id,
			'order_unique_id' => $order_unique_id,
			'payment_method' => $payment_method,
			'delivery_mode' => $delivery_mode,
			'payable_amt' => $new_payable,
			'marked_by' => $actor_name,
			'marked_at' => $mark_when,
			'invoice_url' => site_url('orders/download_invoice/' . $order_unique_id . '?print=1'),
		);
	}

	/**
	 * Load New Order (status=1) for POS edit — paid or pending.
	 */
	/**
	 * Check whether an order is eligible for editing in POS:
	 * - Cancelled (5), Refunded (7 / is_refund / payment_status=refunded), Delivered (4) cannot be edited.
	 * - Home delivery orders that are Out for Delivery (3) cannot be edited.
	 */
	private function is_order_editable(array $order)
	{
		$os = (int)(isset($order['order_status']) ? $order['order_status'] : 0);
		$pay_status = strtolower(trim((string)(isset($order['payment_status']) ? $order['payment_status'] : '')));
		$is_refund = !empty($order['is_refund']) || $pay_status === 'refunded' || $os === 7;
		if (in_array($os, array(4, 5, 7), TRUE) || $is_refund) {
			return FALSE;
		}
		$dm = strtolower(trim((string)(isset($order['delivery_mode']) ? $order['delivery_mode'] : '')));
		if ($dm === '' && isset($order['is_deliver_at_school'])) {
			$dm = !empty($order['is_deliver_at_school']) ? 'school' : 'home';
		} elseif ($dm === '' && isset($order['deliver_at_school'])) {
			$dm = !empty($order['deliver_at_school']) ? 'school' : 'home';
		}
		$is_home = ($dm === '' || $dm === 'home' || $dm === 'delivery');
		if ($is_home && $os === 3) {
			return FALSE;
		}
		return TRUE;
	}

	public function get_order_for_edit($ref, $location_id = 0)
	{
		$ref = trim((string)$ref);
		if ($ref === '' || !$this->db->table_exists('tbl_order_details')) {
			return NULL;
		}
		$this->db->reset_query();
		$this->db->from('tbl_order_details');
		if (ctype_digit($ref)) {
			$this->db->where('id', (int)$ref);
		} else {
			$this->db->where('order_unique_id', $ref);
		}
		$order = $this->db->limit(1)->get()->row_array();
		if (empty($order)) {
			return NULL;
		}
		if (!$this->is_order_editable($order)) {
			return array(
				'status' => 'error',
				'message' => 'This order cannot be edited (delivered, cancelled, refunded, or home delivery out for delivery).',
				'order' => $order
			);
		}

		$detail = NULL;
		if (isset($order['source']) && strtolower((string)$order['source']) === 'pos') {
			$detail = $this->get_sale((int)$order['id']);
		}
		if (empty($detail)) {
			$items = array();
			if ($this->db->table_exists('tbl_order_items')) {
				$items = $this->db->where('order_id', (int)$order['id'])->get('tbl_order_items')->result_array();
			}
			$bookset_products = array();
			if ($this->db->table_exists('tbl_order_bookset_products')) {
				$bookset_products = $this->db->where('order_id', (int)$order['id'])->get('tbl_order_bookset_products')->result_array();
			}
			$address = NULL;
			if ($this->db->table_exists('tbl_order_address') && !empty($order['order_address'])) {
				$address = $this->db->where('id', (int)$order['order_address'])->get('tbl_order_address')->row_array();
			}
			$detail = array(
				'order' => $order,
				'items' => $items,
				'bookset_products' => $bookset_products,
				'address' => $address
			);
		}

		$delivery_mode = '';
		if (!empty($order['delivery_mode'])) {
			$dm_raw = strtolower(trim((string)$order['delivery_mode']));
			if (in_array($dm_raw, array('store', 'school', 'home', 'stall'), TRUE)) {
				$delivery_mode = $dm_raw;
			} elseif ($dm_raw === 'at_stall' || $dm_raw === 'at-stall') {
				$delivery_mode = 'stall';
			}
		}
		if ($delivery_mode === '' && $this->db->field_exists('delivery_type', 'tbl_order_details')) {
			$dt = strtolower(trim((string)(isset($order['delivery_type']) ? $order['delivery_type'] : '')));
			if ($dt === 'pickup' || $dt === 'store') $delivery_mode = 'store';
			elseif ($dt === 'school') $delivery_mode = 'school';
			elseif ($dt === 'stall' || $dt === 'at_stall' || $dt === 'at-stall') $delivery_mode = 'stall';
			elseif ($dt === 'delivery' || $dt === 'home') $delivery_mode = 'home';
		}
		if ($delivery_mode === '' && !empty($order['is_deliver_at_school'])) {
			$delivery_mode = 'school';
		}
		if ($delivery_mode === '' && !empty($order['remark']) && preg_match('/delivery=(school|store|stall|home)/i', (string)$order['remark'], $m)) {
			$delivery_mode = strtolower($m[1]);
		}
		if ($delivery_mode === '') {
			$delivery_mode = 'store';
		}

		$student = array('f_name' => '', 'm_name' => '', 's_name' => '', 'roll_no' => '');
		if (!empty($detail['items'])) {
			$first = $detail['items'][0];
			$student['f_name'] = isset($first['f_name']) ? (string)$first['f_name'] : '';
			$student['s_name'] = isset($first['s_name']) ? (string)$first['s_name'] : '';
			$student['m_name'] = isset($first['m_name']) ? (string)$first['m_name'] : '';
			$student['roll_no'] = isset($first['roll_number']) ? (string)$first['roll_number'] : (isset($first['roll_no']) ? (string)$first['roll_no'] : '');
		}

		$ps = strtolower(trim((string)(isset($order['payment_status']) ? $order['payment_status'] : '')));
		$already_paid = 0.0;
		if (in_array($ps, array('success', 'cod', 'payment_at_school', 'payment_at_scho', 'paid'), TRUE)) {
			$already_paid = isset($order['payment_amount']) ? (float)$order['payment_amount'] : 0.0;
			if ($already_paid <= 0 && isset($order['payable_amt'])) {
				$already_paid = (float)$order['payable_amt'];
			}
		}

		$this->attach_warehouse_stock_to_order_detail($detail, $location_id);

		return array(
			'status' => 'success',
			'edit_mode' => 1,
			'order' => $detail['order'],
			'items' => $detail['items'],
			'bookset_products' => isset($detail['bookset_products']) ? $detail['bookset_products'] : array(),
			'address' => $detail['address'],
			'delivery_mode' => $delivery_mode,
			'student' => $student,
			'already_paid' => round($already_paid, 2),
			'payable_amt' => isset($order['payable_amt']) ? (float)$order['payable_amt'] : 0,
			'payment_status' => $ps,
			'refund_amt' => isset($order['refund_amt']) ? (float)$order['refund_amt'] : 0,
			'is_refund' => !empty($order['is_refund']) ? 1 : 0
		);
	}

	/**
	 * Update an existing New Order from POS edit (same order_unique_id, no stock).
	 */
	public function update_order($owner_vendor_id, $actor_id, $payload)
	{
		$owner_vendor_id = (int)$owner_vendor_id;
		$actor_id = (int)$actor_id;
		$actor_name = isset($payload['actor_name']) ? trim((string)$payload['actor_name']) : '';
		$ref = '';
		if (!empty($payload['order_unique_id'])) {
			$ref = trim((string)$payload['order_unique_id']);
		} elseif (!empty($payload['order_id'])) {
			$ref = (string)(int)$payload['order_id'];
		}
		$loaded = $this->get_order_for_edit($ref);
		if (empty($loaded)) {
			return array('status' => 'error', 'message' => 'Order not found.');
		}
		if (isset($loaded['status']) && $loaded['status'] === 'error') {
			return array('status' => 'error', 'message' => isset($loaded['message']) ? $loaded['message'] : 'Order cannot be edited.');
		}

		$order = $loaded['order'];
		$order_id = (int)$order['id'];
		$order_unique_id = (string)$order['order_unique_id'];
		$already_paid = isset($loaded['already_paid']) ? (float)$loaded['already_paid'] : 0.0;

		$location_id = isset($payload['location_id']) ? (int)$payload['location_id'] : 0;
		// Customer identity is immutable during POS edit — keep the order's existing customer.
		$customer_name = isset($order['user_name']) ? trim((string)$order['user_name']) : '';
		$customer_phone = $this->normalize_phone(isset($order['user_phone']) ? (string)$order['user_phone'] : '');
		$student = (isset($payload['student']) && is_array($payload['student'])) ? $payload['student'] : array();
		$shipping = (isset($payload['shipping']) && is_array($payload['shipping'])) ? $payload['shipping'] : array();
		/* Delivery origin may change on edit; customer stays locked. */
		$delivery_mode = isset($payload['delivery_mode']) ? strtolower(trim((string)$payload['delivery_mode'])) : '';
		if (!in_array($delivery_mode, array('school', 'store', 'stall', 'home'), TRUE)) {
			$delivery_mode = isset($loaded['delivery_mode']) ? strtolower(trim((string)$loaded['delivery_mode'])) : 'store';
		}
		if (!in_array($delivery_mode, array('school', 'store', 'stall', 'home'), TRUE)) {
			$delivery_mode = 'store';
		}
		$stu_first = isset($student['f_name']) ? trim((string)$student['f_name']) : '';
		$stu_last = isset($student['s_name']) ? trim((string)$student['s_name']) : '';
		$stu_mid = isset($student['m_name']) ? trim((string)$student['m_name']) : '';
		$stu_roll = isset($student['roll_no']) ? trim((string)$student['roll_no']) : '';
		$items = isset($payload['items']) && is_array($payload['items']) ? $payload['items'] : array();
		if (empty($items)) {
			return array('status' => 'error', 'message' => 'Cart is empty.');
		}
		if ($location_id <= 0) {
			return array('status' => 'error', 'message' => 'Select a warehouse first.');
		}

		$norm = $this->normalize_pos_cart_items($items, $location_id);
		if (isset($norm['status']) && $norm['status'] === 'error') {
			return $norm;
		}
		$normalized = $norm['normalized'];
		$subtotal = $norm['subtotal'];
		$has_bookset = $norm['has_bookset'];
		$has_product = $norm['has_product'];

		$discount_type = isset($payload['discount_type']) ? strtolower(trim((string)$payload['discount_type'])) : 'amount';
		$discount_value = isset($payload['discount_value']) ? max(0, (float)$payload['discount_value']) : 0;
		$cart_discount = isset($payload['discount_amt']) ? max(0, (float)$payload['discount_amt']) : 0;
		if ($discount_type === 'percent') {
			$pct = min(100, $discount_value > 0 ? $discount_value : 0);
			$cart_discount = round($subtotal * ($pct / 100), 2);
		} elseif ($discount_value > 0 && $cart_discount <= 0) {
			$cart_discount = $discount_value;
		}
		$cart_discount = min($subtotal, max(0, $cart_discount));

		$delivery_charge = 0.0;
		if ($delivery_mode === 'home') {
			$delivery_charge = isset($payload['delivery_charge']) ? max(0, (float)$payload['delivery_charge']) : 0.0;
			if ($delivery_charge <= 0) {
				try {
					$this->load->model('Vendor_site_settings_model');
					$site = $this->Vendor_site_settings_model->get_settings($owner_vendor_id);
					if (is_array($site) && isset($site['shipping_charge'])) {
						$delivery_charge = max(0, (float)$site['shipping_charge']);
					}
				} catch (Exception $e) {
					$delivery_charge = 0.0;
				}
			}
		}
		$payable = max(0, $subtotal - $cart_discount + $delivery_charge);
		$type_order = ($has_bookset && $has_product) ? 'pos_books' : ($has_bookset ? 'bookset' : 'pos_books');
		$gst_total = 0.0;
		$total_weight_gm = 0.0;
		foreach ($normalized as $nline) {
			$gst_total += isset($nline['gst_amt']) ? (float)$nline['gst_amt'] : 0;
			if ($nline['line_type'] === 'product') {
				$total_weight_gm += (isset($nline['weight']) ? (float)$nline['weight'] : 0) * (int)$nline['qty'];
			} elseif (!empty($nline['components'])) {
				foreach ($nline['components'] as $cc) {
					$total_weight_gm += (isset($cc['weight']) ? (float)$cc['weight'] : 0) * (int)$cc['quantity'];
				}
			}
		}

		$delta = round($payable - $already_paid, 2);
		$mark_refunded = !empty($payload['mark_refunded']);
		$payment_method = isset($payload['payment_method']) ? strtolower(trim((string)$payload['payment_method'])) : '';
		$payment_info = (isset($payload['payment_info']) && is_array($payload['payment_info'])) ? $payload['payment_info'] : array();
		$pay_ref = isset($payment_info['reference']) ? trim((string)$payment_info['reference']) : '';
		$pay_notes = isset($payment_info['notes']) ? trim((string)$payment_info['notes']) : '';
		$collect_amt = isset($payment_info['amount_received']) ? max(0, (float)$payment_info['amount_received']) : 0;
		$collect_remaining = !empty($payload['collect_remaining']);

		$payment_amount = $already_paid;
		$payment_status = strtolower(trim((string)(isset($order['payment_status']) ? $order['payment_status'] : 'pending')));
		$refund_amt = 0.0;
		$is_refund = 0;
		$is_payment_required = 1;
		$payment_response_json = '';

		if ($delta > 0.009) {
			if ($collect_remaining) {
				if ($payment_method === '' || !in_array($payment_method, array('cash', 'upi', 'card', 'other'), TRUE)) {
					$payment_method = 'cash';
				}
				if ($collect_amt <= 0) {
					$collect_amt = $delta;
				}
				$payment_amount = round($already_paid + min($collect_amt, $delta), 2);
				if ($payment_amount + 0.009 >= $payable) {
					$payment_amount = $payable;
					$payment_status = 'success';
					$is_payment_required = 0;
				} else {
					$payment_status = 'pending';
					$is_payment_required = 1;
				}
				$payment_response_json = json_encode(array(
					'channel' => 'edit',
					'tender' => $payment_method,
					'amount_received' => $collect_amt,
					'already_paid_before' => $already_paid,
					'new_payable' => $payable,
					'reference' => $pay_ref,
					'notes' => $pay_notes,
					'recorded_at' => date('Y-m-d H:i:s')
				));
			} else {
				if ($already_paid <= 0) {
					$payment_status = 'pending';
					$payment_amount = 0;
					$payment_method = 'pending';
					$is_payment_required = 1;
				} else {
					$payment_status = 'pending';
					$is_payment_required = 1;
					if ($payment_method === '') {
						$payment_method = isset($order['payment_method']) ? (string)$order['payment_method'] : 'pending';
					}
				}
			}
		} elseif ($delta < -0.009) {
			$refund_amt = abs($delta);
			$payment_status = 'success';
			$is_payment_required = 0;
			if ($payment_method === '') {
				$payment_method = isset($order['payment_method']) ? (string)$order['payment_method'] : 'cash';
			}
			if ($mark_refunded) {
				$is_refund = 1;
				$payment_amount = $payable;
			} else {
				$is_refund = 0;
				$payment_amount = $already_paid;
			}
			$payment_response_json = json_encode(array(
				'channel' => 'edit',
				'refund_due' => $refund_amt,
				'mark_refunded' => $is_refund ? 1 : 0,
				'refunded_by' => $is_refund ? ($actor_name !== '' ? $actor_name : 'Staff') : '',
				'already_paid_before' => $already_paid,
				'new_payable' => $payable,
				'notes' => $pay_notes,
				'recorded_at' => date('Y-m-d H:i:s')
			));
		} else {
			// Equal
			if ($already_paid > 0 || $payment_status === 'success') {
				$payment_status = 'success';
				$payment_amount = $payable;
				$is_payment_required = 0;
				if ($payment_method === '') {
					$payment_method = isset($order['payment_method']) ? (string)$order['payment_method'] : 'cash';
				}
			} else {
				$payment_status = 'pending';
				$payment_amount = 0;
				$payment_method = 'pending';
				$is_payment_required = 1;
			}
			$refund_amt = 0;
			$is_refund = 0;
		}

		$order_user_id = isset($order['user_id']) ? (int)$order['user_id'] : 0;
		$customer_email = isset($order['user_email']) ? (string)$order['user_email'] : '';
		// Do not re-resolve / recreate customer accounts on edit.

		$is_deliver_at_school = ($delivery_mode === 'school') ? 1 : 0;
		$edit_when = date('Y-m-d H:i:s');
		$remark_extra = ' · edited in POS by ' . ($actor_name !== '' ? $actor_name : ('user#' . $actor_id)) . ' at ' . $edit_when;
		$old_remark = isset($order['remark']) ? (string)$order['remark'] : '';
		if (strpos($old_remark, 'edited in POS') === false) {
			$old_remark .= $remark_extra;
		}

		$this->db->trans_begin();

		$update = array(
			'user_id' => $order_user_id,
			'user_name' => $customer_name,
			'user_phone' => $customer_phone,
			'user_email' => $customer_email,
			'payment_status' => $payment_status,
			'payment_method' => $payment_method !== '' ? $payment_method : (isset($order['payment_method']) ? $order['payment_method'] : 'pending'),
			'type_order' => $type_order,
			'total_amt' => $subtotal,
			'discount_amt' => $cart_discount,
			'payment_amount' => $payment_amount,
			'payable_amt' => $payable,
			'new_payable_amt' => $payable,
			'gst_total' => round($gst_total, 2),
			'total_weight_gm' => $total_weight_gm > 0 ? round($total_weight_gm, 2) : NULL,
			'delivery_charge' => (string)$delivery_charge,
			'freight_charges_excl' => $delivery_charge > 0 ? $delivery_charge : 0,
			'refund_amt' => $refund_amt,
			'is_refund' => $is_refund,
			'is_payment_required' => $is_payment_required,
			'is_deliver_at_school' => $is_deliver_at_school,
			'remark' => $old_remark
		);
		if ($this->db->field_exists('delivery_type', 'tbl_order_details')) {
			if ($delivery_mode === 'store') $update['delivery_type'] = 'pickup';
			elseif ($delivery_mode === 'home') $update['delivery_type'] = 'delivery';
			elseif ($delivery_mode === 'school') $update['delivery_type'] = 'school';
			elseif ($delivery_mode === 'stall') $update['delivery_type'] = 'stall';
		}
		if ($this->db->field_exists('delivery_mode', 'tbl_order_details')) {
			$update['delivery_mode'] = $delivery_mode;
		}
		if ($location_id > 0 && $this->db->field_exists('pos_location_id', 'tbl_order_details')) {
			$update['pos_location_id'] = $location_id;
		}
		$stall_id = isset($payload['stall_id']) ? (int)$payload['stall_id'] : 0;
		if ($stall_id <= 0 && $delivery_mode === 'stall' && $location_id > 0 && $this->db->table_exists('inventory_locations')) {
			$loc_ref = $this->db->select('location_ref_id')->from('inventory_locations')->where('id', $location_id)->limit(1)->get()->row_array();
			if (!empty($loc_ref['location_ref_id'])) {
				$stall_id = (int)$loc_ref['location_ref_id'];
			}
		}
		if ($this->db->field_exists('stall_id', 'tbl_order_details')) {
			$update['stall_id'] = ($delivery_mode === 'stall' && $stall_id > 0) ? $stall_id : null;
		}
		if ($pay_notes !== '' && $this->db->field_exists('remark', 'tbl_order_details')) {
			$cur_rem = isset($update['remark']) ? trim((string)$update['remark']) : trim((string)(isset($order['remark']) ? $order['remark'] : ''));
			$cur_rem = trim(preg_replace('/\s*·\s*Unselected note:\s*[^|·\n]+/i', '', $cur_rem));
			$update['remark'] = ($cur_rem !== '' ? ($cur_rem . ' · ') : '') . $pay_notes;
		}
		if ($payment_response_json !== '' && $this->db->field_exists('payment_response', 'tbl_order_details')) {
			$update['payment_response'] = $payment_response_json;
		}
		foreach (array_keys($update) as $col) {
			if (!$this->db->field_exists($col, 'tbl_order_details')) {
				unset($update[$col]);
			}
		}
		if (!$this->is_order_editable($order)) {
			$this->db->trans_rollback();
			return array('status' => 'error', 'message' => 'Order is no longer editable.');
		}
		$this->db->where('id', $order_id)->update('tbl_order_details', $update);
		if ($this->db->affected_rows() < 0) {
			$this->db->trans_rollback();
			return array('status' => 'error', 'message' => 'Failed to update order.');
		}
		$check_cols = array('order_status', 'order_unique_id', 'payment_status');
		if ($this->db->field_exists('delivery_mode', 'tbl_order_details')) {
			$check_cols[] = 'delivery_mode';
		}
		if ($this->db->field_exists('is_deliver_at_school', 'tbl_order_details')) {
			$check_cols[] = 'is_deliver_at_school';
		}
		$check = $this->db->select(implode(', ', $check_cols))->where('id', $order_id)->get('tbl_order_details')->row_array();
		if (empty($check) || !$this->is_order_editable($check)) {
			$this->db->trans_rollback();
			return array('status' => 'error', 'message' => 'Order is no longer editable.');
		}

		// Address refresh (only for home delivery; delivery mode is immutable on edit)
		if ($delivery_mode === 'home' && $this->db->table_exists('tbl_order_address')) {
			$addr_id = isset($order['order_address']) ? (int)$order['order_address'] : 0;
			$addr_name = !empty($shipping['name']) ? trim((string)$shipping['name']) : $customer_name;
			$addr_mobile = !empty($shipping['mobile_no']) ? trim((string)$shipping['mobile_no']) : $customer_phone;
			$addr_line = isset($shipping['address']) ? trim((string)$shipping['address']) : '';
			$addr_city = isset($shipping['city']) ? trim((string)$shipping['city']) : '';
			$addr_state = isset($shipping['state']) ? trim((string)$shipping['state']) : '';
			$addr_pin = isset($shipping['pincode']) ? trim((string)$shipping['pincode']) : '';
			$addr_landmark = isset($shipping['landmark']) ? trim((string)$shipping['landmark']) : '';
			$addr_type = 'shipping';
			$addr = array(
				'name' => $addr_name,
				'mobile_no' => $addr_mobile,
				'address' => $addr_line,
				'city' => $addr_city,
				'state' => $addr_state,
				'pincode' => $addr_pin,
				'landmark' => $addr_landmark,
				'country' => 'India',
				'address_type' => $addr_type
			);
			foreach (array_keys($addr) as $col) {
				if (!$this->db->field_exists($col, 'tbl_order_address')) {
					unset($addr[$col]);
				}
			}
			if ($addr_id > 0) {
				$this->db->where('id', $addr_id)->update('tbl_order_address', $addr);
			} else {
				$addr['order_id'] = $order_id;
				$addr['order_unique_id'] = $order_unique_id;
				if ($this->db->field_exists('created_at', 'tbl_order_address')) {
					$addr['created_at'] = date('Y-m-d H:i:s');
				}
				$this->db->insert('tbl_order_address', $addr);
				$addr_id = (int)$this->db->insert_id();
				if ($addr_id > 0 && $this->db->field_exists('order_address', 'tbl_order_details')) {
					$this->db->where('id', $order_id)->update('tbl_order_details', array('order_address' => $addr_id));
				}
			}
		}

		$has_bp_table = $this->db->table_exists('tbl_order_bookset_products');
		if ($has_bp_table) {
			$this->db->where('order_id', $order_id)->delete('tbl_order_bookset_products');
		}
		if ($this->db->table_exists('tbl_order_items')) {
			$this->db->where('order_id', $order_id)->delete('tbl_order_items');
		}

		$order_item_fields = $this->get_field_map('tbl_order_items');
		$bp_fields = $has_bp_table ? $this->get_field_map('tbl_order_bookset_products') : array();
		$now_ts = date('Y-m-d H:i:s');

		foreach ($normalized as $line) {
			$is_bookset = ($line['line_type'] === 'bookset_package');
			$excl_price = isset($line['excl_price']) ? (float)$line['excl_price'] : (float)$line['unit_price'];
			$excl_price_total = isset($line['excl_price_total']) ? (float)$line['excl_price_total'] : (float)$line['line_total'];
			$discounted_price_total = isset($line['discounted_price_total']) ? (float)$line['discounted_price_total'] : (float)$line['line_total'];
			$gst_amt = isset($line['gst_amt']) ? (float)$line['gst_amt'] : 0;
			$item_row = array(
				'order_id' => $order_id,
				'user_id' => $order_user_id,
				'product_id' => $is_bookset ? (int)$line['bookset_id'] : (int)$line['product_id'],
				'product_title' => substr((string)$line['name'], 0, 100),
				'product_qty' => (int)$line['qty'],
				'product_price' => (float)$line['unit_price'],
				'product_mrp' => (float)$line['mrp'],
				'total_price' => (float)$line['line_total'],
				'excl_price' => $excl_price,
				'excl_price_total' => $excl_price_total,
				'discounted_price_total' => $discounted_price_total,
				'discount_amt' => (float)$line['discount'],
				'product_gst' => isset($line['gst']) ? (float)$line['gst'] : 0,
				'total_gst_amt' => $gst_amt,
				'hsn' => isset($line['hsn']) ? (string)$line['hsn'] : '',
				'product_sku' => isset($line['sku']) ? (string)$line['sku'] : '',
				'weight' => isset($line['weight']) ? (float)$line['weight'] : 0,
				'refund_amt' => 0,
				'pro_order_status' => 1,
				'is_variation' => 0,
				'is_embroidery' => 0,
				'emb_rate' => 0,
				'emb_qty' => 0,
				'emb_price' => 0,
				'del_price' => 0,
				'order_type' => $is_bookset ? 'bookset' : (string)$line['product_type'],
				'school_id' => !empty($line['school_id']) ? (int)$line['school_id'] : NULL
			);
			if ($is_bookset) {
				$item_row['category'] = 'Bookset';
				$item_row['category_id'] = 0;
				if (isset($order_item_fields['package_id'])) {
					$item_row['package_id'] = (string)$line['package_id'];
				}
				if (isset($order_item_fields['grade_id']) && !empty($line['grade_id'])) {
					$item_row['grade_id'] = (int)$line['grade_id'];
				}
				if (isset($order_item_fields['board_id']) && !empty($line['board_id'])) {
					$item_row['board_id'] = (int)$line['board_id'];
				}
				if (isset($order_item_fields['bookset_packages_json']) && !empty($line['bookset_packages_json'])) {
					$item_row['bookset_packages_json'] = $line['bookset_packages_json'];
				}
				if (empty($item_row['product_sku'])) {
					$item_row['product_sku'] = 'BOOKSET-' . (int)$line['bookset_id'];
				}
			} else {
				$item_row['category'] = ucfirst((string)$line['product_type']);
			}
			if (isset($order_item_fields['f_name'])) {
				$item_row['f_name'] = $stu_first;
			}
			if (isset($order_item_fields['s_name'])) {
				$item_row['s_name'] = $stu_last;
			}
			if (isset($order_item_fields['m_name'])) {
				$item_row['m_name'] = $stu_mid;
			}
			if (isset($order_item_fields['roll_number'])) {
				$item_row['roll_number'] = $stu_roll;
			} elseif (isset($order_item_fields['roll_no'])) {
				$item_row['roll_no'] = $stu_roll;
			}
			$item_row = array_intersect_key($item_row, $order_item_fields);
			$this->db->insert('tbl_order_items', $item_row);
			$order_item_id = (int)$this->db->insert_id();

			if ($is_bookset && $has_bp_table && !empty($line['components'])) {
				$bp_batch = array();
				foreach ($line['components'] as $c) {
					$bp_row = array(
						'order_id' => $order_id,
						'order_item_id' => $order_item_id,
						'package_id' => (int)$line['package_id'],
						'package_name' => (string)$line['package_name'],
						'package_price' => (float)$line['unit_price'],
						'product_type' => (string)$c['product_type'],
						'product_id' => (int)$c['legacy_product_id'],
						'product_name' => (string)$c['display_name'],
						'quantity' => (int)$c['quantity'],
						'unit_price' => (float)$c['unit_price'],
						'total_price' => (float)$c['total_price'],
						'product_sku' => isset($c['sku']) ? (string)$c['sku'] : NULL,
						'product_isbn' => isset($c['isbn']) ? (string)$c['isbn'] : NULL,
						'weight' => isset($c['weight']) ? (float)$c['weight'] : 0,
						'created_at' => $now_ts
					);
					$bp_batch[] = array_intersect_key($bp_row, $bp_fields);
				}
				if (!empty($bp_batch)) {
					$this->db->insert_batch('tbl_order_bookset_products', $bp_batch);
				}
			}
		}

		if ($this->db->table_exists('tbl_order_status')) {
			$status_desc = 'Order edited in POS'
				. ' · Who: ' . ($actor_name !== '' ? $actor_name : ('user#' . $actor_id))
				. ' · When: ' . $edit_when
				. ' · Payable: ₹' . number_format($payable, 2)
				. ' · Already paid: ₹' . number_format($already_paid, 2);
			if ($delta > 0.009) {
				$status_desc .= ' · Due: ₹' . number_format($delta, 2);
			} elseif ($delta < -0.009) {
				$status_desc .= ' · Refund: ₹' . number_format(abs($delta), 2) . ($is_refund ? ' (marked refunded)' : ' (pending refund)');
			}
			$status_row = array(
				'order_id' => $order_id,
				'user_id' => $order_user_id,
				'product_id' => 0,
				'status_title' => 'Edited',
				'status_desc' => $status_desc,
				'created_at' => $edit_when
			);
			if (!$this->db->field_exists('status_title', 'tbl_order_status')) {
				unset($status_row['status_title'], $status_row['status_desc'], $status_row['product_id']);
				$status_row['order_status'] = 1;
				$status_row['payment_status'] = $payment_status;
			}
			$this->db->insert('tbl_order_status', $status_row);
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return array('status' => 'error', 'message' => 'Failed to update order.');
		}
		$this->db->trans_commit();

		$this->log_activity($owner_vendor_id, $actor_id, 'update_order', 'Edited order #' . $order_unique_id, array(
			'actor_name' => $actor_name,
			'order_id' => $order_id,
			'order_unique_id' => $order_unique_id,
			'payable' => $payable,
			'already_paid' => $already_paid,
			'delta' => $delta,
			'amount_received' => ($delta > 0.009 && $collect_remaining) ? $collect_amt : 0,
			'payment_method' => $payment_method,
			'refund_amt' => $refund_amt,
			'is_refund' => $is_refund,
			'payment_status' => $payment_status,
			'payment_amount' => $payment_amount,
			'notes' => $pay_notes
		), array('type' => 'pos_sale', 'id' => $order_id, 'label' => $order_unique_id));

		return array(
			'status' => 'success',
			'message' => 'Order updated successfully.',
			'order_id' => $order_id,
			'order_unique_id' => $order_unique_id,
			'payable_amt' => $payable,
			'already_paid' => $already_paid,
			'payment_amount' => $payment_amount,
			'payment_status' => $payment_status,
			'refund_amt' => $refund_amt,
			'is_refund' => $is_refund,
			'delta' => $delta,
			'invoice_url' => ($payment_status === 'success') ? site_url('orders/download_invoice/' . $order_unique_id . '?print=1') : '',
		);
	}

	/**
	 * Shared cart line normalization for checkout / update_order (no stock writes).
	 */
	protected function normalize_pos_cart_items($items, $location_id)
	{
		$normalized = array();
		$subtotal = 0.0;
		$has_bookset = false;
		$has_product = false;
		$location_id = (int)$location_id;

		foreach ($items as $idx => $raw) {
			if (!is_array($raw)) {
				continue;
			}
			$line_type = strtolower(trim((string)(isset($raw['line_type']) ? $raw['line_type'] : 'product')));
			$qty = max(1, (int)(isset($raw['qty']) ? $raw['qty'] : 1));
			$unit_price = max(0, (float)(isset($raw['unit_price']) ? $raw['unit_price'] : 0));
			$line_discount = max(0, (float)(isset($raw['discount']) ? $raw['discount'] : 0));
			$name = isset($raw['name']) ? trim((string)$raw['name']) : '';

			if ($line_type === 'product') {
				$product_id = (int)(isset($raw['product_id']) ? $raw['product_id'] : 0);
				$prod = $this->db->where('id', $product_id)->where('is_deleted', 0)->get('erp_products')->row_array();
				if (empty($prod) || !in_array($prod['type'], array('textbook', 'notebook', 'stationery', 'individual'), TRUE)) {
					return array('status' => 'error', 'message' => 'Invalid product on line ' . ($idx + 1));
				}
				if ($unit_price <= 0) {
					$unit_price = (float)$prod['selling_price'] > 0 ? (float)$prod['selling_price'] : (float)$prod['product_mrp'];
				}
				if ($name === '') {
					$name = (string)$prod['product_name'];
				}
				$line_total = max(0, ($unit_price * $qty) - $line_discount);
				$subtotal += $line_total;
				$has_product = true;
				$gst_rate = isset($prod['gst']) ? (float)$prod['gst'] : 0;
				$incl_total = max(0, $unit_price * $qty);
				$excl_unit = $gst_rate > 0 ? ($unit_price / (1 + ($gst_rate / 100))) : $unit_price;
				$excl_total = $gst_rate > 0 ? ($incl_total / (1 + ($gst_rate / 100))) : $incl_total;
				$discounted_excl = max(0, $excl_total - $line_discount);
				$gst_amt = $discounted_excl * ($gst_rate / 100);
				$normalized[] = array(
					'line_type' => 'product',
					'product_id' => $product_id,
					'product_type' => (string)$prod['type'],
					'name' => $name,
					'qty' => $qty,
					'unit_price' => $unit_price,
					'mrp' => (float)$prod['product_mrp'],
					'discount' => $line_discount,
					'line_total' => $line_total,
					'gst' => $gst_rate,
					'gst_amt' => $gst_amt,
					'excl_price' => $excl_unit,
					'excl_price_total' => $excl_total,
					'discounted_price_total' => $discounted_excl,
					'hsn' => isset($prod['hsn']) ? (string)$prod['hsn'] : '',
					'sku' => isset($prod['sku']) ? (string)$prod['sku'] : '',
					'isbn' => isset($prod['isbn']) ? (string)$prod['isbn'] : '',
					'weight' => isset($prod['weight']) ? (float)$prod['weight'] : 0,
					'school_id' => 0
				);
			} elseif ($line_type === 'bookset_package') {
				$bookset_id = (int)(isset($raw['bookset_id']) ? $raw['bookset_id'] : 0);
				$package_id = (int)(isset($raw['package_id']) ? $raw['package_id'] : 0);
				$detail = $this->get_bookset_detail($bookset_id, $location_id);
				if (empty($detail)) {
					return array('status' => 'error', 'message' => 'Invalid bookset on line ' . ($idx + 1));
				}
				$pkg = NULL;
				foreach ($detail['packages'] as $p) {
					if ((int)$p['id'] === $package_id) {
						$pkg = $p;
						break;
					}
				}
				if (!$pkg) {
					return array('status' => 'error', 'message' => 'Invalid package on line ' . ($idx + 1));
				}
				if ($unit_price <= 0) {
					$unit_price = (float)$pkg['selling_price'];
				}
				if ($name === '') {
					$name = $this->sanitize_bookset_display_name($detail['bookset_name']) . ' — ' . $pkg['package_name'];
				} else {
					$name = $this->sanitize_bookset_display_name($name);
				}
				$line_total = max(0, ($unit_price * $qty) - $line_discount);
				$subtotal += $line_total;
				$has_bookset = true;

				$selected_ids_map = NULL;
				if (isset($raw['selected_component_ids']) && is_array($raw['selected_component_ids'])) {
					$selected_ids_map = array();
					foreach ($raw['selected_component_ids'] as $sid) {
						$sid_str = trim((string)$sid);
						if ($sid_str !== '') $selected_ids_map[$sid_str] = TRUE;
					}
				}
				$deliver_later_ids_map = array();
				if (isset($raw['deliver_later_component_ids']) && is_array($raw['deliver_later_component_ids'])) {
					foreach ($raw['deliver_later_component_ids'] as $dlid) {
						$dlid_str = trim((string)$dlid);
						if ($dlid_str !== '') $deliver_later_ids_map[$dlid_str] = TRUE;
					}
				}
				$deliver_later_notes_map = array();
				if (isset($raw['deliver_later_notes']) && is_array($raw['deliver_later_notes'])) {
					foreach ($raw['deliver_later_notes'] as $dn_key => $dn_val) {
						$dn_key_str = trim((string)$dn_key);
						$dn_note = trim((string)$dn_val);
						if ($dn_key_str !== '' && $dn_note !== '') {
							$deliver_later_notes_map[$dn_key_str] = $dn_note;
						}
					}
				}
				$pkg_is_it = isset($pkg['is_it']) ? strtolower(trim((string)$pkg['is_it'])) : 'mandatory';
				$comp_rows = array();
				$comp_products_json = array();
				$removed_products_json = array();
				$deliver_later_products_json = array();
				foreach ($pkg['components'] as $c) {
					$cid = isset($c['id']) ? (int)$c['id'] : 0;
					$lpid = isset($c['legacy_product_id']) ? (int)$c['legacy_product_id'] : 0;
					$erp_id = (int)$c['erp_product_id'];
					if ($selected_ids_map !== NULL) {
						$is_sel = ($cid > 0 && isset($selected_ids_map[(string)$cid]))
							|| ($lpid > 0 && isset($selected_ids_map['lp:' . $lpid]))
							|| ($erp_id > 0 && isset($selected_ids_map['ep:' . $erp_id]));
						if (!$is_sel) {
							if ($pkg_is_it !== 'optional') {
								$removed_products_json[] = array(
									'product_type' => $c['product_type'],
									'product_id' => $lpid,
									'erp_product_id' => $erp_id,
									'product_name' => $c['display_name'],
									'display_name' => $c['display_name'],
									'quantity' => (int)$c['quantity'] * $qty,
									'unit_price' => (float)$c['unit_price']
								);
							}
							continue;
						}
					}
					if (!empty($deliver_later_ids_map)) {
						$is_dl = ($cid > 0 && isset($deliver_later_ids_map[(string)$cid]))
							|| ($lpid > 0 && isset($deliver_later_ids_map['lp:' . $lpid]))
							|| ($erp_id > 0 && isset($deliver_later_ids_map['ep:' . $erp_id]));
						if ($is_dl) {
							$dl_note = '';
							if ($cid > 0 && isset($deliver_later_notes_map[(string)$cid])) {
								$dl_note = $deliver_later_notes_map[(string)$cid];
							} elseif ($lpid > 0 && isset($deliver_later_notes_map['lp:' . $lpid])) {
								$dl_note = $deliver_later_notes_map['lp:' . $lpid];
							} elseif ($erp_id > 0 && isset($deliver_later_notes_map['ep:' . $erp_id])) {
								$dl_note = $deliver_later_notes_map['ep:' . $erp_id];
							}
							$dl_row = array(
								'product_type' => $c['product_type'],
								'product_id' => $lpid,
								'erp_product_id' => $erp_id,
								'product_name' => $c['display_name'],
								'display_name' => $c['display_name'],
								'quantity' => (int)$c['quantity'] * $qty,
								'unit_price' => (float)$c['unit_price']
							);
							if ($dl_note !== '') {
								$dl_row['note'] = $dl_note;
							}
							$deliver_later_products_json[] = $dl_row;
						}
					}
					$need_qty = (int)$c['quantity'] * $qty;
					if ($erp_id <= 0) {
						return array('status' => 'error', 'message' => 'Unmapped component: ' . $c['display_name']);
					}
					$comp_sku = '';
					$comp_isbn = '';
					$comp_weight = 0.0;
					if ($erp_id > 0 && $this->db->table_exists('erp_products')) {
						$comp_prod = $this->db->select('sku, isbn, weight')->where('id', $erp_id)->get('erp_products')->row_array();
						if ($comp_prod) {
							$comp_sku = isset($comp_prod['sku']) ? (string)$comp_prod['sku'] : '';
							$comp_isbn = isset($comp_prod['isbn']) ? (string)$comp_prod['isbn'] : '';
							$comp_weight = isset($comp_prod['weight']) ? (float)$comp_prod['weight'] : 0;
						}
					}
					$comp_rows[] = array(
						'product_type' => $c['product_type'],
						'legacy_product_id' => $c['legacy_product_id'],
						'erp_product_id' => $erp_id,
						'display_name' => $c['display_name'],
						'quantity' => $need_qty,
						'unit_price' => (float)$c['unit_price'],
						'total_price' => (float)$c['unit_price'] * $need_qty,
						'sku' => $comp_sku,
						'isbn' => $comp_isbn,
						'weight' => $comp_weight
					);
					$comp_products_json[] = array(
						'id' => $cid,
						'product_type' => $c['product_type'],
						'product_id' => (int)$c['legacy_product_id'],
						'erp_product_id' => $erp_id,
						'product_name' => $c['display_name'],
						'display_name' => $c['display_name'],
						'quantity' => $need_qty,
						'unit_price' => (float)$c['unit_price'],
						'total_price' => (float)$c['unit_price'] * $need_qty,
						'product_sku' => $comp_sku,
						'product_isbn' => $comp_isbn,
						'weight' => $comp_weight
					);
				}

				/* Unit packages (no components): whole package can be marked deliver-later. */
				if (empty($pkg['components']) && !empty($raw['deliver_later_package'])) {
					$pkg_dl_row = array(
						'product_type' => 'package',
						'product_id' => $package_id,
						'erp_product_id' => 0,
						'product_name' => $pkg['package_name'],
						'display_name' => $pkg['package_name'],
						'quantity' => $qty,
						'unit_price' => $unit_price
					);
					$pkg_dl_note = isset($raw['deliver_later_package_note']) ? trim((string)$raw['deliver_later_package_note']) : '';
					if ($pkg_dl_note !== '') {
						$pkg_dl_row['note'] = $pkg_dl_note;
					}
					$deliver_later_products_json[] = $pkg_dl_row;
				}

				$gst_rate = isset($pkg['gst']) ? (float)$pkg['gst'] : 0;
				$offer_price = 0;
				if (empty($removed_products_json) && isset($pkg['package_offer_price']) && (float)$pkg['package_offer_price'] > 0 && $selected_ids_map === NULL) {
					$offer_price = (float)$pkg['package_offer_price'];
				} else {
					$offer_price = (float)$unit_price;
				}
				$bookset_packages_json = json_encode(array(
					'bookset_id' => $bookset_id,
					'bookset_name' => $detail['bookset_name'],
					'packages' => array(array(
						'package_id' => $package_id,
						'package_name' => $pkg['package_name'],
						'is_it' => $pkg_is_it,
						'package_price' => $unit_price,
						'package_offer_price' => $offer_price,
						'gst' => $gst_rate,
						'hsn' => isset($pkg['hsn']) ? $pkg['hsn'] : '',
						'products' => $comp_products_json,
						'removed_products' => $removed_products_json,
						'deliver_later_products' => $deliver_later_products_json
					))
				));
				$incl_total = max(0, $unit_price * $qty);
				$excl_unit = $gst_rate > 0 ? ($unit_price / (1 + ($gst_rate / 100))) : $unit_price;
				$excl_total = $gst_rate > 0 ? ($incl_total / (1 + ($gst_rate / 100))) : $incl_total;
				$discounted_excl = max(0, $excl_total - $line_discount);
				$gst_amt = $discounted_excl * ($gst_rate / 100);

				$normalized[] = array(
					'line_type' => 'bookset_package',
					'bookset_id' => $bookset_id,
					'package_id' => $package_id,
					'package_name' => $pkg['package_name'],
					'name' => $name,
					'qty' => $qty,
					'unit_price' => $unit_price,
					'mrp' => (float)$pkg['package_price'],
					'discount' => $line_discount,
					'line_total' => $line_total,
					'gst' => $gst_rate,
					'gst_amt' => $gst_amt,
					'excl_price' => $excl_unit,
					'excl_price_total' => $excl_total,
					'discounted_price_total' => $discounted_excl,
					'hsn' => (string)$pkg['hsn'],
					'sku' => 'BOOKSET-' . $bookset_id,
					'school_id' => (int)$detail['school_id'],
					'grade_id' => (int)$detail['grade_id'],
					'board_id' => (int)$detail['board_id'],
					'bookset_packages_json' => $bookset_packages_json,
					'components' => $comp_rows
				);
			} else {
				return array('status' => 'error', 'message' => 'Unknown line type on line ' . ($idx + 1));
			}
		}

		if (empty($normalized)) {
			return array('status' => 'error', 'message' => 'Cart is empty.');
		}

		return array(
			'status' => 'ok',
			'normalized' => $normalized,
			'subtotal' => $subtotal,
			'has_bookset' => $has_bookset,
			'has_product' => $has_product
		);
	}
}
