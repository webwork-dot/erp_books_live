<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * POS for Books — vendor web counter model.
 * Products: textbook, notebook, stationery, individual + booksets.
 */
class Pos_books_model extends CI_Model
{
	public function ensureSchema()
	{
		$this->load->model('Tenant_model');
		// Prefer CI DB connection wrapper for stock tables when available.
		if (method_exists($this->Tenant_model, 'ensureStockManagementTablesForDatabase')
			&& !empty($this->db->database)) {
			$this->Tenant_model->ensureStockManagementTablesForDatabase($this->db->database);
		}

		if ($this->db->table_exists('tbl_order_details') && !$this->db->field_exists('pos_sale_ref', 'tbl_order_details')) {
			$this->db->query("ALTER TABLE `tbl_order_details` ADD COLUMN `pos_sale_ref` VARCHAR(80) NULL DEFAULT NULL AFTER `order_unique_id`");
			// Unique only for non-null values in MySQL/MariaDB (multiple NULLs allowed).
			$idx = $this->db->query("SHOW INDEX FROM `tbl_order_details` WHERE Key_name = 'uniq_pos_sale_ref'");
			if (!$idx || $idx->num_rows() === 0) {
				$this->db->query("ALTER TABLE `tbl_order_details` ADD UNIQUE KEY `uniq_pos_sale_ref` (`pos_sale_ref`)");
			}
		}
	}

	public function get_locations()
	{
		$out = array();
		if (!$this->db->table_exists('inventory_locations')) {
			return $out;
		}

		// Warehouses first (Purchase In)
		if ($this->db->table_exists('erp_purchase_warehouses')) {
			$rows = $this->db
				->select('id, warehouse_name')
				->from('erp_purchase_warehouses')
				->where('status', 1)
				->order_by('warehouse_name', 'ASC')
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

		// Always include main admin stock as a selectable location
		$admin_id = $this->get_or_create_admin_location_id();
		if ($admin_id > 0) {
			$out[] = array(
				'id' => $admin_id,
				'name' => 'Main Admin Stock',
				'location_type' => 'admin',
				'location_ref_id' => 0
			);
		}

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
		return base_url('assets/template/img/pos-product-default.png');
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

		$need_textbook = ($type === 'textbook')
			|| $publisher_id > 0 || $board_id > 0 || $grade_id > 0 || $age_id > 0
			|| $grade_age_type === 'grade' || $grade_age_type === 'age';
		$need_notebook = ($type === 'notebook') || $notebook_brand_id > 0;
		$need_stationery = ($type === 'stationery') || $category_id > 0 || $brand_id > 0 || $colour_id > 0;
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

		if ($need_textbook && $this->db->table_exists('erp_textbooks')) {
			$tb_join = ($type === 'textbook' || $publisher_id || $board_id || $grade_id || $age_id || $grade_age_type !== '')
				? 'inner' : 'left';
			$this->db->join(
				'erp_textbooks tb',
				"tb.id = p.legacy_id AND p.legacy_table = 'erp_textbooks' AND p.type = 'textbook'",
				$tb_join
			);
			if ($publisher_id > 0) {
				$this->db->where('tb.publisher_id', $publisher_id);
			}
			if ($board_id > 0) {
				$this->db->where('tb.board_id', $board_id);
			}
			if ($grade_age_type === 'grade' || $grade_age_type === 'age') {
				$this->db->where('tb.grade_age_type', $grade_age_type);
			}
			if ($grade_id > 0 && $this->db->table_exists('erp_textbook_grade_mapping')) {
				$this->db->join('erp_textbook_grade_mapping tgm', 'tgm.textbook_id = tb.id AND tgm.grade_id = ' . (int)$grade_id, 'inner');
			}
			if ($age_id > 0 && $this->db->table_exists('erp_textbook_age_mapping')) {
				$this->db->join('erp_textbook_age_mapping tam', 'tam.textbook_id = tb.id AND tam.age_id = ' . (int)$age_id, 'inner');
			}
		}

		if ($need_notebook && $this->db->table_exists('erp_notebooks')) {
			$this->db->join(
				'erp_notebooks nb',
				"nb.id = p.legacy_id AND p.legacy_table = 'erp_notebooks' AND p.type = 'notebook'",
				($type === 'notebook' || $notebook_brand_id > 0) ? 'inner' : 'left'
			);
			if ($notebook_brand_id > 0) {
				$this->db->where('nb.brand_id', $notebook_brand_id);
			}
		}

		if ($need_stationery && $this->db->table_exists('erp_stationery')) {
			$this->db->join(
				'erp_stationery st',
				"st.id = p.legacy_id AND p.legacy_table = 'erp_stationery' AND p.type = 'stationery'",
				($type === 'stationery' || $category_id || $brand_id || $colour_id) ? 'inner' : 'left'
			);
			if ($category_id > 0) {
				$this->db->where('st.category_id', $category_id);
			}
			if ($brand_id > 0) {
				$this->db->where('st.brand_id', $brand_id);
			}
			if ($colour_id > 0) {
				$this->db->where('st.colour_id', $colour_id);
			}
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
		// Only schools that have at least one active bookset (keeps school search useful at POS).
		if ($this->db->table_exists('erp_booksets')) {
			return $this->db
				->select('s.id, s.school_name')
				->from('erp_schools s')
				->join('erp_booksets bs', "bs.school_id = s.id AND bs.status = 'active'", 'inner')
				->group_by('s.id')
				->order_by('s.school_name', 'ASC')
				->get()
				->result_array();
		}
		return $this->db
			->select('id, school_name')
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
		return $this->db
			->select('b.id, b.' . $name_col . ' AS board_name', FALSE)
			->from('erp_booksets bs')
			->join($table . ' b', 'b.id = bs.board_id', 'inner')
			->where('bs.school_id', $school_id)
			->where('bs.status', 'active')
			->group_by('b.id')
			->order_by('board_name', 'ASC')
			->get()
			->result_array();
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

		$this->db->select('g.id, g.' . $name_col . ' AS grade_name', FALSE);
		$this->db->from('erp_booksets bs');
		$this->db->join($grade_table . ' g', 'g.id = bs.grade_id', 'inner');
		$this->db->where('bs.status', 'active');
		$this->db->where('bs.school_id', $school_id);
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

	public function search_booksets($school_id = 0, $board_id = 0, $grade_id = 0, $q = '', $has_products = null)
	{
		if (!$this->db->table_exists('erp_booksets')) {
			return array();
		}
		$school_id = (int)$school_id;
		$board_id = (int)$board_id;
		$grade_id = (int)$grade_id;
		$q = trim((string)$q);
		// School is required before listing booksets.
		if ($school_id <= 0) {
			return array();
		}

		$grade_table = $this->resolve_grade_table();
		$board_table = $this->db->table_exists('erp_school_boards')
			? 'erp_school_boards'
			: ($this->db->table_exists('erp_boards') ? 'erp_boards' : '');

		$this->db->select('bs.id, bs.bookset_name, bs.school_id, bs.board_id, bs.grade_id, bs.has_products, s.school_name');
		$this->db->from('erp_booksets bs');
		$this->db->join('erp_schools s', 's.id = bs.school_id', 'left');
		if ($board_table !== '') {
			$bname = $this->db->field_exists('board_name', $board_table) ? 'board_name' : 'name';
			$this->db->select('b.' . $bname . ' AS board_name', FALSE);
			$this->db->join($board_table . ' b', 'b.id = bs.board_id', 'left');
		}
		if ($grade_table !== '') {
			$gname = $this->resolve_grade_name_col($grade_table);
			$this->db->select('g.' . $gname . ' AS grade_name', FALSE);
			$this->db->join($grade_table . ' g', 'g.id = bs.grade_id', 'left');
		}
		$this->db->where('bs.status', 'active');
		$this->db->where('bs.school_id', $school_id);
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
		foreach ($rows as $r) {
			$label = trim((string)$r['bookset_name']);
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
			$out[] = array(
				'id' => (int)$r['id'],
				'bookset_name' => $label,
				'school_id' => (int)$r['school_id'],
				'school_name' => isset($r['school_name']) ? (string)$r['school_name'] : '',
				'board_id' => (int)$r['board_id'],
				'board_name' => isset($r['board_name']) ? (string)$r['board_name'] : '',
				'grade_id' => (int)$r['grade_id'],
				'grade_name' => isset($r['grade_name']) ? (string)$r['grade_name'] : '',
				'has_products' => (int)$r['has_products']
			);
		}
		return $out;
	}

	public function get_bookset_detail($bookset_id, $location_id = 0)
	{
		$bookset_id = (int)$bookset_id;
		$location_id = (int)$location_id;
		if ($bookset_id <= 0 || !$this->db->table_exists('erp_booksets')) {
			return NULL;
		}

		$bs = $this->db->where('id', $bookset_id)->where('status', 'active')->get('erp_booksets')->row_array();
		if (empty($bs)) {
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
					foreach ($comps as $c) {
						$erp_id = $this->resolve_erp_product_id((string)$c['product_type'], (int)$c['product_id']);
						$components[] = array(
							'id' => (int)$c['id'],
							'product_type' => (string)$c['product_type'],
							'legacy_product_id' => (int)$c['product_id'],
							'erp_product_id' => $erp_id,
							'display_name' => (string)$c['display_name'],
							'quantity' => (int)$c['quantity'],
							'unit_price' => (float)$c['discounted_mrp'],
							'is_it' => (string)$c['is_it'],
							'qty_available' => ($erp_id > 0 && $location_id > 0) ? $this->get_stock_qty($location_id, $erp_id) : 0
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
					'components' => $components
				);
			}
		}

		$label = trim((string)$bs['bookset_name']);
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

		return array(
			'id' => $bookset_id,
			'bookset_name' => $label,
			'school_id' => (int)$bs['school_id'],
			'school_name' => $school_name,
			'board_id' => (int)$bs['board_id'],
			'grade_id' => (int)$bs['grade_id'],
			'mandatory_packages' => $mandatory_packages,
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

	public function list_sales($limit = 100, $offset = 0)
	{
		if (!$this->db->table_exists('tbl_order_details')) {
			return array();
		}
		$this->db->from('tbl_order_details');
		$this->db->where('source', 'pos');
		$this->db->where("(type_order IS NULL OR type_order <> 'uniform')", NULL, FALSE);
		if ($this->db->field_exists('pos_sale_ref', 'tbl_order_details')) {
			$this->db->group_start();
			$this->db->where('pos_sale_ref IS NOT NULL', NULL, FALSE);
			$this->db->or_where_in('type_order', array('pos_books', 'bookset', 'individual', 'textbook', 'notebook', 'stationery'));
			$this->db->group_end();
		}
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
	 * Checkout cart.
	 * $payload: sale_ref, location_id, customer_name, customer_phone, payment_method, discount_amt, items[]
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
		$payment_method = isset($payload['payment_method']) ? strtolower(trim((string)$payload['payment_method'])) : 'cash';
		$allowed_pay = array('cash', 'upi', 'card', 'other');
		if (!in_array($payment_method, $allowed_pay, TRUE)) {
			$payment_method = 'cash';
		}
		$cart_discount = isset($payload['discount_amt']) ? max(0, (float)$payload['discount_amt']) : 0;
		$items = isset($payload['items']) && is_array($payload['items']) ? $payload['items'] : array();

		if ($sale_ref === '') {
			$sale_ref = 'POSB' . date('ymdHis') . mt_rand(100, 999);
		}
		// location_id = 0 means "All warehouses" — stock checked/deducted across locations.
		$sell_from_all = ($location_id <= 0);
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
					'gst' => isset($prod['gst']) ? (float)$prod['gst'] : 0,
					'hsn' => isset($prod['hsn']) ? (string)$prod['hsn'] : '',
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
					$name = $detail['bookset_name'] . ' — ' . $pkg['package_name'];
				}
				$line_total = max(0, ($unit_price * $qty) - $line_discount);
				$subtotal += $line_total;
				$has_bookset = true;

				$comp_rows = array();
				foreach ($pkg['components'] as $c) {
					$need_qty = (int)$c['quantity'] * $qty;
					$erp_id = (int)$c['erp_product_id'];
					if ($erp_id <= 0) {
						return array('status' => 'error', 'message' => 'Unmapped component: ' . $c['display_name']);
					}
					if (!isset($stock_needs[$erp_id])) {
						$stock_needs[$erp_id] = 0;
					}
					$stock_needs[$erp_id] += $need_qty;
					$comp_rows[] = array(
						'product_type' => $c['product_type'],
						'legacy_product_id' => $c['legacy_product_id'],
						'erp_product_id' => $erp_id,
						'display_name' => $c['display_name'],
						'quantity' => $need_qty,
						'unit_price' => (float)$c['unit_price'],
						'total_price' => (float)$c['unit_price'] * $need_qty
					);
				}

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
					'gst' => (float)$pkg['gst'],
					'hsn' => (string)$pkg['hsn'],
					'school_id' => (int)$detail['school_id'],
					'components' => $comp_rows
				);
			} else {
				return array('status' => 'error', 'message' => 'Unknown line type on line ' . ($idx + 1));
			}
		}

		if (empty($normalized)) {
			return array('status' => 'error', 'message' => 'Cart is empty.');
		}

		// Stock check (block) — location_id 0 = total across all warehouses
		$check_location_id = $sell_from_all ? 0 : $location_id;
		foreach ($stock_needs as $pid => $need) {
			$avail = $this->get_stock_qty($check_location_id, (int)$pid);
			if ($avail < (float)$need) {
				$pname = '';
				$pr = $this->db->select('product_name')->where('id', (int)$pid)->get('erp_products')->row_array();
				if ($pr) {
					$pname = (string)$pr['product_name'];
				}
				return array(
					'status' => 'error',
					'message' => 'Insufficient stock for ' . ($pname !== '' ? $pname : ('product #' . $pid)) . ' (need ' . $need . ', available ' . $avail . ').'
				);
			}
		}

		$payable = max(0, $subtotal - $cart_discount);
		$type_order = ($has_bookset && $has_product) ? 'pos_books' : ($has_bookset ? 'bookset' : 'pos_books');
		$order_unique_id = 'POSB' . date('ymd') . mt_rand(100, 999);

		$this->db->trans_begin();

		$order_row = array(
			'order_unique_id' => $order_unique_id,
			'user_id' => 0,
			'user_name' => $customer_name,
			'user_phone' => $customer_phone,
			'order_status' => 4, // delivered (counter sale)
			'payment_status' => 'success',
			'payment_method' => $payment_method,
			'order_type' => 'online', // enum-safe; POS marked via source
			'type_order' => $type_order,
			'order_date' => date('Y-m-d H:i:s'),
			'delivery_date' => date('Y-m-d H:i:s'),
			'source' => 'pos',
			'checkout_type' => 'guest_checkout',
			'total_amt' => $subtotal,
			'discount_amt' => $cart_discount,
			'payment_amount' => $payable,
			'payable_amt' => $payable,
			'new_payable_amt' => $payable,
			'gst_total' => 0,
			'round_off' => 0,
			'order_address' => 0,
			'currency_code' => 'INR',
			'currency' => '₹',
			'remark' => 'POS for Books sale',
			'coupon_id' => 0,
			'delivery_charge' => '0',
			'freight_charges_excl' => 0,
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
			'is_payment_required' => 1,
			'is_deliver_at_school' => 0,
			'ready_to_ship' => 0,
			'is_reselling' => 0,
			'margin' => 0
		);
		if ($this->db->field_exists('pos_sale_ref', 'tbl_order_details')) {
			$order_row['pos_sale_ref'] = $sale_ref;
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

		$address_id = 0;
		if ($this->db->table_exists('tbl_order_address')) {
			$addr = array(
				'order_id' => $order_id,
				'order_unique_id' => $order_unique_id,
				'name' => $customer_name,
				'mobile_no' => $customer_phone !== '' ? $customer_phone : NULL,
				'address' => 'Counter Sale',
				'city' => '',
				'district' => '',
				'state' => '',
				'pincode' => '',
				'country' => 'India',
				'address_type' => 'billing',
				'created_at' => date('Y-m-d H:i:s')
			);
			if (!$this->db->field_exists('district', 'tbl_order_address')) {
				unset($addr['district']);
			}
			if (!$this->db->field_exists('created_at', 'tbl_order_address')) {
				unset($addr['created_at']);
			}
			$this->db->insert('tbl_order_address', $addr);
			$address_id = (int)$this->db->insert_id();
			if ($address_id > 0) {
				$this->db->where('id', $order_id)->update('tbl_order_details', array('order_address' => $address_id));
			}
		}

		$line_no = 0;
		foreach ($normalized as $line) {
			$line_no++;
			$item_row = array(
				'order_id' => $order_id,
				'user_id' => 0,
				'product_id' => $line['line_type'] === 'product' ? (int)$line['product_id'] : (int)$line['bookset_id'],
				'product_title' => substr((string)$line['name'], 0, 100),
				'product_qty' => (int)$line['qty'],
				'product_price' => (float)$line['unit_price'],
				'product_mrp' => (float)$line['mrp'],
				'total_price' => (float)$line['line_total'],
				'excl_price' => (float)$line['unit_price'],
				'excl_price_total' => (float)$line['line_total'],
				'discounted_price_total' => (float)$line['line_total'],
				'discount_amt' => (float)$line['discount'],
				'refund_amt' => 0,
				'pro_order_status' => 4,
				'is_variation' => 0,
				'is_embroidery' => 0,
				'emb_rate' => 0,
				'emb_qty' => 0,
				'emb_price' => 0,
				'del_price' => 0,
				'order_type' => $line['line_type'] === 'bookset_package' ? 'bookset' : (string)$line['product_type'],
				'school_id' => !empty($line['school_id']) ? (int)$line['school_id'] : NULL
			);
			if ($line['line_type'] === 'bookset_package' && $this->db->field_exists('package_id', 'tbl_order_items')) {
				$item_row['package_id'] = (string)$line['package_id'];
			}
			foreach (array_keys($item_row) as $col) {
				if (!$this->db->field_exists($col, 'tbl_order_items')) {
					unset($item_row[$col]);
				}
			}
			$this->db->insert('tbl_order_items', $item_row);
			$order_item_id = (int)$this->db->insert_id();

			if ($line['line_type'] === 'bookset_package' && $this->db->table_exists('tbl_order_bookset_products') && !empty($line['components'])) {
				foreach ($line['components'] as $c) {
					$this->db->insert('tbl_order_bookset_products', array(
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
						'total_price' => (float)$c['total_price']
					));
				}
			}

			// Deduct stock (from selected warehouse, or allocate across all when All)
			if ($line['line_type'] === 'product') {
				$ok = $this->deduct_stock($check_location_id, (int)$line['product_id'], (float)$line['qty'], $order_id, $order_item_id, $sale_ref, $actor_id, $owner_vendor_id);
				if (!$ok) {
					$this->db->trans_rollback();
					return array('status' => 'error', 'message' => 'Stock deduction failed for ' . $line['name']);
				}
			} else {
				foreach ($line['components'] as $ci => $c) {
					$ok = $this->deduct_stock(
						$check_location_id,
						(int)$c['erp_product_id'],
						(float)$c['quantity'],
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

		if ($this->db->table_exists('tbl_order_status')) {
			$status_row = array(
				'order_id' => $order_id,
				'user_id' => 0,
				'product_id' => 0,
				'status_title' => 'Delivered',
				'status_desc' => 'POS for Books counter sale',
				'created_at' => date('Y-m-d H:i:s')
			);
			if (!$this->db->field_exists('status_title', 'tbl_order_status')) {
				unset($status_row['status_title'], $status_row['status_desc'], $status_row['product_id']);
				$status_row['order_status'] = 4;
				$status_row['payment_status'] = 'success';
			}
			$this->db->insert('tbl_order_status', $status_row);
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return array('status' => 'error', 'message' => 'Checkout failed.');
		}
		$this->db->trans_commit();

		return array(
			'status' => 'success',
			'message' => 'Sale completed.',
			'order_id' => $order_id,
			'order_unique_id' => $order_unique_id,
			'payable_amt' => $payable,
			'invoice_url' => site_url('orders/download_invoice/' . $order_unique_id)
		);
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
		if ($before < $qty) {
			return FALSE;
		}
		$after = $before - $qty;

		if (!empty($row['id'])) {
			$this->db->where('id', (int)$row['id'])->update('inventory_stock_snapshot', array('qty_available' => $after));
		} else {
			return FALSE;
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
			'remarks' => 'POS for Books sale',
			'meta_json' => json_encode(array('sale_ref' => $sale_ref, 'order_id' => $order_id))
		);
		$this->db->insert('inventory_stock_movements', $movement);
		return TRUE;
	}
}
