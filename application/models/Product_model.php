<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Product Model
 *
 * Unified product access layer for non-bookset products.
 * Uses the `erp_products` table (one row per product) and exposes
 * simple CRUD + query helpers for controllers.
 *
 * Dual-write (Phases 1–4): legacy tables remain the form write source;
 * erp_products (+ erp_product_*_mapping) is kept complete for stock/POS/
 * purchase/storefront. Booksets and uniforms/shoes stay outside.
 *
 * Phase 5 retirement (later, after parity): stop inserting into
 * erp_textbooks / erp_notebooks / erp_stationery / erp_individual_products;
 * optionally repoint erp_bookset_package_products.product_id to erp_products.id;
 * then archive/drop legacy product tables. Do not do this until dual-write
 * maps and storefront/POS reads are verified complete.
 *
 * @package		ERP
 * @subpackage	Models
 * @category	Models
 * @author		ERP Team
 */
class Product_model extends CI_Model
{
	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		parent::__construct();
		// Uses tenant database (switched by Tenant library)
	}

	/**
	 * Ensure cost_price exists on product tables (idempotent).
	 */
	public function ensure_cost_price_columns()
	{
		static $done = FALSE;
		if ($done) {
			return;
		}
		$tables = array(
			'erp_products' => 'product_mrp',
			'erp_textbooks' => 'selling_price',
			'erp_notebooks' => 'selling_price',
			'erp_stationery' => 'selling_price',
			'erp_individual_products' => 'selling_price'
		);
		foreach ($tables as $table => $after_col) {
			if (!$this->db->table_exists($table)) {
				continue;
			}
			if ($this->db->field_exists('cost_price', $table)) {
				continue;
			}
			$after = $this->db->field_exists($after_col, $table) ? " AFTER `{$after_col}`" : '';
			try {
				$this->db->query("ALTER TABLE `{$table}` ADD COLUMN `cost_price` DECIMAL(14,2) NOT NULL DEFAULT 0.00{$after}");
			} catch (Exception $e) {
				log_message('error', 'ensure_cost_price_columns ' . $table . ': ' . $e->getMessage());
			}
		}
		$done = TRUE;
	}

	/**
	 * Ensure extra scalar columns on erp_products for complete dual-write (idempotent).
	 */
	public function ensure_unified_product_columns()
	{
		static $done = FALSE;
		if ($done) {
			return;
		}
		if (!$this->db->table_exists('erp_products')) {
			$done = TRUE;
			return;
		}
		$columns = array(
			'grade_age_type' => "VARCHAR(20) DEFAULT NULL COMMENT 'grade|age' AFTER `board_id`",
			'gst_type' => "VARCHAR(50) DEFAULT NULL AFTER `gst`",
			'size' => "VARCHAR(100) DEFAULT NULL AFTER `binding_type`",
			'barcode' => "VARCHAR(100) DEFAULT NULL AFTER `sku`",
			'show_on_website' => "TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Visible on website, 0=System/POS only' AFTER `is_individual`",
			'purchase_vendor_id' => "INT UNSIGNED DEFAULT NULL",
		);
		foreach ($columns as $col => $definition) {
			if ($this->db->field_exists($col, 'erp_products')) {
				continue;
			}
			try {
				$this->db->query("ALTER TABLE `erp_products` ADD COLUMN `{$col}` {$definition}");
				if (isset($this->db->data_cache['field_names']['erp_products'])) {
					unset($this->db->data_cache['field_names']['erp_products']);
				}
			} catch (Exception $e) {
				log_message('error', 'ensure_unified_product_columns ' . $col . ': ' . $e->getMessage());
			}
		}
		$done = TRUE;
	}

	/**
	 * Ensure unified mapping tables keyed by erp_products.id (idempotent).
	 */
	public function ensure_product_mapping_tables()
	{
		static $done = FALSE;
		if ($done) {
			return;
		}
		$tables = array(
			'erp_product_grade_mapping' => 'grade_id',
			'erp_product_age_mapping' => 'age_id',
			'erp_product_subject_mapping' => 'subject_id',
			'erp_product_type_mapping' => 'type_id',
			'erp_product_category_mapping' => 'category_id',
			'erp_product_brand_mapping' => 'brand_id',
			'erp_product_colour_mapping' => 'colour_id',
		);
		foreach ($tables as $table => $ref_col) {
			if ($this->db->table_exists($table)) {
				continue;
			}
			$sql = "CREATE TABLE IF NOT EXISTS `{$table}` (
				`id` int(11) unsigned NOT NULL AUTO_INCREMENT,
				`product_id` int(11) unsigned NOT NULL,
				`{$ref_col}` int(11) unsigned NOT NULL,
				`created_at` datetime NOT NULL DEFAULT current_timestamp(),
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_product_ref` (`product_id`,`{$ref_col}`),
				KEY `idx_product_id` (`product_id`),
				KEY `idx_ref_id` (`{$ref_col}`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
			try {
				$this->db->query($sql);
			} catch (Exception $e) {
				log_message('error', 'ensure_product_mapping_tables ' . $table . ': ' . $e->getMessage());
			}
		}
		$done = TRUE;
	}

	/**
	 * Drop keys from $data that are not columns on erp_products.
	 *
	 * @param	array	$data
	 * @return	array
	 */
	public function filter_product_row_data(array $data)
	{
		if (!$this->db->table_exists('erp_products')) {
			return $data;
		}
		$fields = $this->db->list_fields('erp_products');
		if (!is_array($fields) || empty($fields)) {
			return $data;
		}
		$allowed = array_flip($fields);
		$out = array();
		foreach ($data as $key => $value) {
			if (isset($allowed[$key])) {
				$out[$key] = $value;
			}
		}
		return $out;
	}

	/**
	 * Create or update erp_products by legacy_table + legacy_id.
	 *
	 * @param	string	$legacy_table
	 * @param	int	$legacy_id
	 * @param	int	$vendor_id
	 * @param	array	$data
	 * @return	int|FALSE	erp_products.id
	 */
	public function upsert_product_by_legacy($legacy_table, $legacy_id, $vendor_id, array $data)
	{
		$this->ensure_cost_price_columns();
		$this->ensure_unified_product_columns();
		$legacy_id = (int) $legacy_id;
		$vendor_id = (int) $vendor_id;
		if ($legacy_id <= 0 || $vendor_id <= 0 || $legacy_table === '') {
			return FALSE;
		}
		$data['legacy_table'] = $legacy_table;
		$data['legacy_id'] = $legacy_id;
		$data['vendor_id'] = $vendor_id;
		$existing = $this->get_product_by_legacy($legacy_table, $legacy_id, $vendor_id);
		if ($existing) {
			$this->update_product((int) $existing['id'], $data);
			return (int) $existing['id'];
		}
		return $this->create_product($data);
	}

	/**
	 * Replace all mapping rows for one product + kind.
	 *
	 * @param	int	$product_id
	 * @param	string	$kind	grade|age|subject|type|category|brand|colour
	 * @param	array	$ref_ids
	 * @return	void
	 */
	public function replace_product_map($product_id, $kind, array $ref_ids)
	{
		$this->ensure_product_mapping_tables();
		$product_id = (int) $product_id;
		$map = array(
			'grade' => array('erp_product_grade_mapping', 'grade_id'),
			'age' => array('erp_product_age_mapping', 'age_id'),
			'subject' => array('erp_product_subject_mapping', 'subject_id'),
			'type' => array('erp_product_type_mapping', 'type_id'),
			'category' => array('erp_product_category_mapping', 'category_id'),
			'brand' => array('erp_product_brand_mapping', 'brand_id'),
			'colour' => array('erp_product_colour_mapping', 'colour_id'),
		);
		if ($product_id <= 0 || !isset($map[$kind])) {
			return;
		}
		$table = $map[$kind][0];
		$col = $map[$kind][1];
		if (!$this->db->table_exists($table)) {
			return;
		}
		$this->db->where('product_id', $product_id)->delete($table);
		$seen = array();
		$now = date('Y-m-d H:i:s');
		foreach ($ref_ids as $ref_id) {
			$ref_id = (int) $ref_id;
			if ($ref_id <= 0 || isset($seen[$ref_id])) {
				continue;
			}
			$seen[$ref_id] = TRUE;
			$this->db->insert($table, array(
				'product_id' => $product_id,
				$col => $ref_id,
				'created_at' => $now,
			));
		}
	}

	/**
	 * Mirror legacy M2M rows onto erp_product_*_mapping for one product.
	 *
	 * @param	string	$legacy_table
	 * @param	int	$legacy_id
	 * @param	int	$vendor_id
	 * @return	int|FALSE	product id
	 */
	public function sync_product_maps_from_legacy($legacy_table, $legacy_id, $vendor_id)
	{
		$this->ensure_product_mapping_tables();
		$product = $this->get_product_by_legacy($legacy_table, $legacy_id, $vendor_id);
		if (!$product) {
			return FALSE;
		}
		$product_id = (int) $product['id'];
		$legacy_id = (int) $legacy_id;

		if ($legacy_table === 'erp_textbooks') {
			$this->replace_product_map($product_id, 'grade', $this->fetch_legacy_map_ids('erp_textbook_grade_mapping', 'textbook_id', $legacy_id, 'grade_id'));
			$this->replace_product_map($product_id, 'age', $this->fetch_legacy_map_ids('erp_textbook_age_mapping', 'textbook_id', $legacy_id, 'age_id'));
			$this->replace_product_map($product_id, 'subject', $this->fetch_legacy_map_ids('erp_textbook_subject_mapping', 'textbook_id', $legacy_id, 'subject_id'));
			$this->replace_product_map($product_id, 'type', $this->fetch_legacy_map_ids('erp_textbook_type_mapping', 'textbook_id', $legacy_id, 'type_id'));
			$grades = $this->fetch_legacy_map_ids('erp_textbook_grade_mapping', 'textbook_id', $legacy_id, 'grade_id');
			$subjects = $this->fetch_legacy_map_ids('erp_textbook_subject_mapping', 'textbook_id', $legacy_id, 'subject_id');
			$patch = array();
			if (!empty($grades)) {
				$patch['grade_id'] = (int) $grades[0];
			}
			if (!empty($subjects)) {
				$patch['subject_id'] = (int) $subjects[0];
			}
			if (!empty($patch)) {
				$this->update_product($product_id, $patch);
			}
		} elseif ($legacy_table === 'erp_notebooks') {
			$this->replace_product_map($product_id, 'type', $this->fetch_legacy_map_ids('erp_notebook_type_mapping', 'notebook_id', $legacy_id, 'type_id'));
		} elseif ($legacy_table === 'erp_stationery') {
			$row = $this->db->select('category_id, brand_id, colour_id')->where('id', $legacy_id)->get('erp_stationery')->row_array();
			$cat_ids = $this->fetch_legacy_map_ids('erp_stationery_category_mapping', 'stationery_id', $legacy_id, 'category_id');
			$brand_ids = $this->fetch_legacy_map_ids('erp_stationery_brand_mapping', 'stationery_id', $legacy_id, 'brand_id');
			$colour_ids = $this->fetch_legacy_map_ids('erp_stationery_colour_mapping', 'stationery_id', $legacy_id, 'colour_id');
			if ($row) {
				if (empty($cat_ids) && !empty($row['category_id'])) {
					$cat_ids = array((int) $row['category_id']);
				}
				if (empty($brand_ids) && !empty($row['brand_id'])) {
					$brand_ids = array((int) $row['brand_id']);
				}
				if (empty($colour_ids) && !empty($row['colour_id'])) {
					$colour_ids = array((int) $row['colour_id']);
				}
			}
			$this->replace_product_map($product_id, 'category', $cat_ids);
			$this->replace_product_map($product_id, 'brand', $brand_ids);
			$this->replace_product_map($product_id, 'colour', $colour_ids);
		} elseif ($legacy_table === 'erp_individual_products') {
			$cat_ids = $this->fetch_legacy_map_ids('erp_individual_product_category_mapping', 'product_id', $legacy_id, 'category_id');
			$this->replace_product_map($product_id, 'category', $cat_ids);
			if (!empty($cat_ids)) {
				$this->update_product($product_id, array('category_id' => (int) $cat_ids[0]));
			}
		}

		return $product_id;
	}

	/**
	 * Backfill unified maps for all dual-written products of a vendor.
	 *
	 * @param	int	$vendor_id
	 * @return	int	number of products synced
	 */
	public function backfill_product_maps_for_vendor($vendor_id)
	{
		$this->ensure_product_mapping_tables();
		$this->ensure_unified_product_columns();
		$vendor_id = (int) $vendor_id;
		$rows = $this->db->select('id, legacy_table, legacy_id')
			->from('erp_products')
			->where('vendor_id', $vendor_id)
			->where('is_deleted', 0)
			->where_in('legacy_table', array('erp_textbooks', 'erp_notebooks', 'erp_stationery', 'erp_individual_products'))
			->get()
			->result_array();
		$count = 0;
		foreach ($rows as $row) {
			$this->backfill_product_scalars_from_legacy($row);
			if ($this->sync_product_maps_from_legacy($row['legacy_table'], (int) $row['legacy_id'], $vendor_id)) {
				$count++;
			}
		}
		return $count;
	}

	/**
	 * Copy standalone/website flags and key scalars from legacy onto erp_products.
	 *
	 * @param	array	$product_row	erp_products row with id/legacy_table/legacy_id
	 * @return	void
	 */
	protected function backfill_product_scalars_from_legacy(array $product_row)
	{
		$product_id = isset($product_row['id']) ? (int) $product_row['id'] : 0;
		$legacy_table = isset($product_row['legacy_table']) ? $product_row['legacy_table'] : '';
		$legacy_id = isset($product_row['legacy_id']) ? (int) $product_row['legacy_id'] : 0;
		if ($product_id <= 0 || $legacy_id <= 0 || !$this->db->table_exists($legacy_table)) {
			return;
		}
		$legacy = $this->db->where('id', $legacy_id)->get($legacy_table)->row_array();
		if (!$legacy) {
			return;
		}
		$patch = array();
		if ($this->db->field_exists('is_individual', 'erp_products') && isset($legacy['is_individual'])) {
			$patch['is_individual'] = (int) $legacy['is_individual'];
		}
		if ($this->db->field_exists('is_set', 'erp_products') && isset($legacy['is_set'])) {
			$patch['is_set'] = (int) $legacy['is_set'];
		}
		if ($this->db->field_exists('show_on_website', 'erp_products') && isset($legacy['show_on_website'])) {
			$patch['show_on_website'] = (int) $legacy['show_on_website'];
		}
		if ($this->db->field_exists('days_to_exchange', 'erp_products') && array_key_exists('days_to_exchange', $legacy)) {
			$patch['days_to_exchange'] = $legacy['days_to_exchange'];
		}
		if ($legacy_table === 'erp_textbooks') {
			if ($this->db->field_exists('grade_age_type', 'erp_products') && isset($legacy['grade_age_type'])) {
				$patch['grade_age_type'] = $legacy['grade_age_type'];
			}
			if (isset($legacy['publisher_id'])) {
				$patch['brand_id'] = $legacy['publisher_id'];
			}
			if (isset($legacy['board_id'])) {
				$patch['board_id'] = $legacy['board_id'];
			}
		} elseif ($legacy_table === 'erp_notebooks') {
			if ($this->db->field_exists('size', 'erp_products') && isset($legacy['size'])) {
				$patch['size'] = $legacy['size'];
			}
			if (isset($legacy['brand_id'])) {
				$patch['brand_id'] = $legacy['brand_id'];
			}
		} elseif ($legacy_table === 'erp_stationery') {
			if (isset($legacy['category_id'])) {
				$patch['category_id'] = $legacy['category_id'];
			}
			if (isset($legacy['brand_id'])) {
				$patch['brand_id'] = $legacy['brand_id'];
			}
			if (isset($legacy['colour_id']) && $this->db->field_exists('color_id', 'erp_products')) {
				$patch['color_id'] = $legacy['colour_id'];
			}
			if ($this->db->field_exists('gst_type', 'erp_products') && isset($legacy['gst_type'])) {
				$patch['gst_type'] = $legacy['gst_type'];
			}
		} elseif ($legacy_table === 'erp_individual_products') {
			if ($this->db->field_exists('barcode', 'erp_products') && isset($legacy['barcode'])) {
				$patch['barcode'] = $legacy['barcode'];
			}
			if (isset($legacy['product_origin'])) {
				$patch['product_origin'] = $legacy['product_origin'];
			}
			$patch['is_individual'] = 1;
		}
		if (isset($legacy['cost_price']) && $this->db->field_exists('cost_price', 'erp_products')) {
			$patch['cost_price'] = $legacy['cost_price'];
		}
		if (!empty($patch)) {
			$this->update_product($product_id, $patch);
		}
	}

	/**
	 * Backfill erp_product_images from legacy image tables for a vendor.
	 *
	 * @param	int	$vendor_id
	 * @return	int	images synced
	 */
	public function backfill_product_images_from_legacy($vendor_id)
	{
		$vendor_id = (int) $vendor_id;
		$pairs = array(
			array('erp_textbooks', 'erp_textbook_images', 'textbook_id'),
			array('erp_notebooks', 'erp_notebook_images', 'notebook_id'),
			array('erp_stationery', 'erp_stationery_images', 'stationery_id'),
			array('erp_individual_products', 'erp_individual_product_images', 'product_id'),
		);
		$synced = 0;
		foreach ($pairs as $pair) {
			list($legacy_table, $image_table, $fk) = $pair;
			if (!$this->db->table_exists($image_table)) {
				continue;
			}
			$products = $this->db->select('id, legacy_id')
				->from('erp_products')
				->where('vendor_id', $vendor_id)
				->where('legacy_table', $legacy_table)
				->where('is_deleted', 0)
				->get()
				->result_array();
			foreach ($products as $p) {
				$images = $this->db->where($fk, (int) $p['legacy_id'])->order_by('image_order', 'ASC')->get($image_table)->result_array();
				foreach ($images as $img) {
					$path = isset($img['image_path']) ? $img['image_path'] : '';
					if ($path === '') {
						continue;
					}
					$is_main = !empty($img['is_main']) ? 1 : 0;
					$order = isset($img['image_order']) ? (int) $img['image_order'] : 0;
					$this->sync_legacy_image(
						$vendor_id,
						$legacy_table,
						(int) $p['legacy_id'],
						$image_table,
						isset($img['id']) ? (int) $img['id'] : 0,
						$path,
						$is_main,
						$order
					);
					$synced++;
				}
			}
		}
		return $synced;
	}

	/**
	 * @param	string	$table
	 * @param	string	$fk_col
	 * @param	int	$fk_id
	 * @param	string	$ref_col
	 * @return	array
	 */
	protected function fetch_legacy_map_ids($table, $fk_col, $fk_id, $ref_col)
	{
		if (!$this->db->table_exists($table)) {
			return array();
		}
		$rows = $this->db->select($ref_col)->where($fk_col, (int) $fk_id)->get($table)->result_array();
		$ids = array();
		foreach ($rows as $row) {
			if (isset($row[$ref_col]) && (int) $row[$ref_col] > 0) {
				$ids[] = (int) $row[$ref_col];
			}
		}
		return $ids;
	}

	/**
	 * If product has no cost price, set it from PO rate. Also mirrors to legacy row.
	 *
	 * @param	int	$product_id	erp_products.id
	 * @param	float	$rate		PO line rate
	 * @return	bool
	 */
	public function fill_cost_price_if_empty($product_id, $rate)
	{
		$this->ensure_cost_price_columns();
		$product_id = (int)$product_id;
		$rate = round((float)$rate, 2);
		if ($product_id <= 0 || $rate <= 0) {
			return FALSE;
		}
		if (!$this->db->table_exists('erp_products') || !$this->db->field_exists('cost_price', 'erp_products')) {
			return FALSE;
		}
		$row = $this->db
			->select('id, cost_price, legacy_table, legacy_id')
			->from('erp_products')
			->where('id', $product_id)
			->where('is_deleted', 0)
			->limit(1)
			->get()
			->row_array();
		if (!$row) {
			return FALSE;
		}
		if ((float)$row['cost_price'] > 0) {
			return FALSE;
		}
		$this->db->where('id', $product_id)->update('erp_products', array(
			'cost_price' => $rate,
			'updated_at' => date('Y-m-d H:i:s')
		));
		$legacy_table = isset($row['legacy_table']) ? (string)$row['legacy_table'] : '';
		$legacy_id = isset($row['legacy_id']) ? (int)$row['legacy_id'] : 0;
		$allowed = array('erp_textbooks', 'erp_notebooks', 'erp_stationery', 'erp_individual_products');
		if ($legacy_id > 0 && in_array($legacy_table, $allowed, TRUE)
			&& $this->db->table_exists($legacy_table)
			&& $this->db->field_exists('cost_price', $legacy_table)) {
			$this->db->where('id', $legacy_id)->update($legacy_table, array('cost_price' => $rate));
		}
		return TRUE;
	}
	
	/**
	 * Create product
	 *
	 * @param	array	$data	Product data
	 * @return	int|FALSE	Product ID on success, FALSE on failure
	 */
	public function create_product(array $data)
	{
		$this->ensure_cost_price_columns();
		$this->ensure_unified_product_columns();
		if (!isset($data['created_at']))
		{
			$data['created_at'] = date('Y-m-d H:i:s');
		}
		
		// Generate slug from product_name if not provided
		if (empty($data['slug']) && !empty($data['product_name']))
		{
			$data['slug'] = $this->generateSlug($data['product_name']);
			$data['slug'] = $this->ensureUniqueSlug($data['slug']);
		}

		$data = $this->filter_product_row_data($data);
		if (empty($data))
		{
			return FALSE;
		}
		
		$this->db->insert('erp_products', $data);
		
		if ($this->db->affected_rows() > 0)
		{
			return $this->db->insert_id();
		}
		
		return FALSE;
	}
	
	/**
	 * Update product
	 *
	 * @param	int	$product_id	Product ID
	 * @param	array	$data		Product data
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function update_product($product_id, array $data)
	{
		$this->ensure_cost_price_columns();
		$this->ensure_unified_product_columns();
		if (!isset($data['updated_at']))
		{
			$data['updated_at'] = date('Y-m-d H:i:s');
		}

		$data = $this->filter_product_row_data($data);
		if (empty($data))
		{
			return FALSE;
		}
		
		$this->db->where('id', (int) $product_id);
		$this->db->update('erp_products', $data);
		
		return $this->db->affected_rows() >= 0;
	}
	
	/**
	 * Soft delete product
	 *
	 * @param	int	$product_id	Product ID
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function delete_product($product_id)
	{
		// Use soft delete by default
		$this->db->where('id', (int) $product_id);
		$this->db->update('erp_products', array('is_deleted' => 1, 'status' => 0));
		
		return $this->db->affected_rows() > 0;
	}
	
	/**
	 * Get product by ID
	 *
	 * @param	int	$product_id	Product ID
	 * @param	int|null $vendor_id	Optional vendor ID for security
	 * @return	array|FALSE
	 */
	public function get_product_by_id($product_id, $vendor_id = NULL)
	{
		$this->db->from('erp_products');
		$this->db->where('id', (int) $product_id);
		if ($vendor_id !== NULL)
		{
			$this->db->where('vendor_id', (int) $vendor_id);
		}
		$this->db->where('is_deleted', 0);
		
		$query = $this->db->get();
		
		if ($query->num_rows() > 0)
		{
			return $query->row_array();
		}
		
		return FALSE;
	}
	
	/**
	 * Get product row by legacy table + legacy ID
	 *
	 * @param	string	$legacy_table
	 * @param	int		$legacy_id
	 * @param	int		$vendor_id
	 * @return	array|FALSE
	 */
	public function get_product_by_legacy($legacy_table, $legacy_id, $vendor_id)
	{
		$this->db->from('erp_products');
		$this->db->where('legacy_table', $legacy_table);
		$this->db->where('legacy_id', (int) $legacy_id);
		$this->db->where('vendor_id', (int) $vendor_id);
		$this->db->where('is_deleted', 0);
		
		$query = $this->db->get();
		
		if ($query->num_rows() > 0)
		{
			return $query->row_array();
		}
		
		return FALSE;
	}
	
	/**
	 * Get total products
	 *
	 * @param	array	$filters	Optional filters
	 * @return	int	Total number of products
	 */
	public function getTotalProducts($filters = array())
	{
		$this->db->from('erp_products');
		$this->apply_filters($filters);
		return $this->db->count_all_results();
	}
	
	/**
	 * Get products list (with basic filtering & pagination)
	 *
	 * @param	array	$filters	Filters (vendor_id, type, status, search, category_id, board_id, grade_id)
	 * @param	int|null $limit		Limit
	 * @param	int	$offset		Offset
	 * @return	array
	 */
	public function getProducts($filters = array(), $limit = NULL, $offset = 0)
	{
		$this->db->from('erp_products');
		$this->apply_filters($filters);
		
		// Ordering
		if (isset($filters['order_by']) && in_array($filters['order_by'], array('created_at', 'product_name', 'product_mrp', 'selling_price')))
		{
			$direction = (isset($filters['order_dir']) && strtolower($filters['order_dir']) === 'asc') ? 'ASC' : 'DESC';
			$this->db->order_by($filters['order_by'], $direction);
		}
		else
		{
			$this->db->order_by('id', 'DESC');
		}
		
		if ($limit !== NULL)
		{
			$this->db->limit($limit, $offset);
		}
		
		$query = $this->db->get();
		return $query->result_array();
	}
	
	/**
	 * Check if SKU exists for vendor
	 *
	 * @param	string	$sku
	 * @param	int	$vendor_id
	 * @param	int|null $exclude_id
	 * @return	bool
	 */
	public function sku_exists($sku, $vendor_id, $exclude_id = NULL)
	{
		$this->db->from('erp_products');
		$this->db->where('sku', $sku);
		$this->db->where('vendor_id', (int) $vendor_id);
		$this->db->where('is_deleted', 0);
		
		if ($exclude_id !== NULL)
		{
			$this->db->where('id !=', (int) $exclude_id);
		}
		
		$query = $this->db->get();
		return $query->num_rows() > 0;
	}
	
	/**
	 * Internal helper: apply common filters to current query
	 *
	 * @param	array	$filters
	 * @return	void
	 */
	protected function apply_filters($filters = array())
	{
		// Vendor
		if (isset($filters['vendor_id']))
		{
			$this->db->where('vendor_id', (int) $filters['vendor_id']);
		}
		
		// Product type (textbook, notebook, stationery, uniform, individual, other)
		if (isset($filters['type']))
		{
			$this->db->where('type', $filters['type']);
		}
		
		// Status (erp_products.status is tinyint: 1 = active, 0 = inactive)
		if (isset($filters['status']))
		{
			$this->db->where('status', $this->normalize_product_status($filters['status']));
		}
		
		// Category
		if (isset($filters['category_id']))
		{
			$this->db->where('category_id', (int) $filters['category_id']);
		}
		
		// Board / grade / subject
		if (isset($filters['board_id']))
		{
			$this->db->where('board_id', (int) $filters['board_id']);
		}
		if (isset($filters['grade_id']))
		{
			$this->db->where('grade_id', (int) $filters['grade_id']);
		}
		if (isset($filters['subject_id']))
		{
			$this->db->where('subject_id', (int) $filters['subject_id']);
		}
		
		// Search (by name, SKU, ISBN)
		if (isset($filters['search']) && $filters['search'] !== '')
		{
			$search = trim($filters['search']);
			$this->db->group_start();
			$this->db->like('product_name', $search);
			$this->db->or_like('sku', $search);
			$this->db->or_like('isbn', $search);
			$this->db->group_end();
		}
		
		// Legacy mapping
		if (isset($filters['legacy_table']))
		{
			$this->db->where('legacy_table', $filters['legacy_table']);
		}
		if (isset($filters['legacy_id']))
		{
			$this->db->where('legacy_id', (int) $filters['legacy_id']);
		}
		
		// Exclude deleted by default
		if (!isset($filters['include_deleted']) || !$filters['include_deleted'])
		{
			$this->db->where('is_deleted', 0);
		}
	}

	/**
	 * Get product images from unified reference table
	 *
	 * @param int $product_id Product ID
	 * @param int|null $vendor_id Optional vendor ID for security
	 * @param bool $main_only Whether to return only main image
	 * @return array Array of image data
	 */
	public function get_product_images($product_id, $vendor_id = NULL, $main_only = FALSE)
	{
		$this->db->from('erp_product_images');
		$this->db->where('product_id', (int) $product_id);
		
		if ($vendor_id !== NULL)
		{
			$this->db->where('vendor_id', (int) $vendor_id);
		}
		
		if ($main_only)
		{
			$this->db->where('is_main', 1);
		}
		
		$this->db->order_by('image_order', 'ASC');
		$this->db->order_by('created_at', 'ASC');
		
		$query = $this->db->get();
		return $query->result_array();
	}

	/**
	 * Get main product image
	 *
	 * @param int $product_id Product ID
	 * @param int|null $vendor_id Optional vendor ID for security
	 * @return array|FALSE Main image data or FALSE if not found
	 */
	public function get_main_product_image($product_id, $vendor_id = NULL)
	{
		$images = $this->get_product_images($product_id, $vendor_id, TRUE);
		return !empty($images) ? $images[0] : FALSE;
	}

	/**
	 * Get product images by legacy reference
	 *
	 * @param string $legacy_table Legacy table name
	 * @param int $legacy_id Legacy ID
	 * @param int $vendor_id Vendor ID
	 * @return array Array of image data
	 */
	public function get_images_by_legacy($legacy_table, $legacy_id, $vendor_id)
	{
		// First get the product ID from the legacy reference
		$product = $this->get_product_by_legacy($legacy_table, $legacy_id, $vendor_id);
		
		if (!$product)
		{
			return array();
		}
		
		return $this->get_product_images($product['id'], $vendor_id);
	}

	/**
	 * Add image reference to unified table
	 *
	 * @param array $image_data Image data
	 * @return int|FALSE Image reference ID on success, FALSE on failure
	 */
	public function add_image_reference(array $image_data)
	{
		if (!isset($image_data['created_at']))
		{
			$image_data['created_at'] = date('Y-m-d H:i:s');
		}
		
		$this->db->insert('erp_product_images', $image_data);
		
		if ($this->db->affected_rows() > 0)
		{
			return $this->db->insert_id();
		}
		
		return FALSE;
	}

	/**
	 * Update main image status
	 *
	 * @param int $product_id Product ID
	 * @param int $image_id Image ID to set as main
	 * @param int $vendor_id Vendor ID
	 * @return bool TRUE on success, FALSE on failure
	 */
	public function set_main_image($product_id, $image_id, $vendor_id)
	{
		// First set all images for this product to not main
		$this->db->where('product_id', (int) $product_id);
		$this->db->where('vendor_id', (int) $vendor_id);
		$this->db->update('erp_product_images', array('is_main' => 0));
		
		// Then set the specified image as main
		$this->db->where('id', (int) $image_id);
		$this->db->where('product_id', (int) $product_id);
		$this->db->where('vendor_id', (int) $vendor_id);
		$this->db->update('erp_product_images', array('is_main' => 1));
		
		return $this->db->affected_rows() > 0;
	}

	/**
	 * Delete image reference
	 *
	 * @param int $image_id Image reference ID
	 * @param int $vendor_id Vendor ID
	 * @return bool TRUE on success, FALSE on failure
	 */
	public function delete_image_reference($image_id, $vendor_id)
	{
		$this->db->where('id', (int) $image_id);
		$this->db->where('vendor_id', (int) $vendor_id);
		$this->db->delete('erp_product_images');
		
		return $this->db->affected_rows() > 0;
	}

	/**
	 * Update image order
	 *
	 * @param int $image_id Image reference ID
	 * @param int $order New order position
	 * @param int $vendor_id Vendor ID
	 * @return bool TRUE on success, FALSE on failure
	 */
	public function update_image_order($image_id, $order, $vendor_id)
	{
		$this->db->where('id', (int) $image_id);
		$this->db->where('vendor_id', (int) $vendor_id);
		$this->db->update('erp_product_images', array('image_order' => (int) $order));
		
		return $this->db->affected_rows() > 0;
	}

	/**
	 * Normalize legacy/unified product status for erp_products storage.
	 * Column is tinyint: 1 = active, 0 = inactive.
	 * Do NOT store strings like 'active' — MySQL casts them to 0.
	 *
	 * @param mixed $status
	 * @return int 1 or 0
	 */
	public function normalize_product_status($status)
	{
		if ($status === 1 || $status === '1' || $status === 'active' || $status === TRUE)
		{
			return 1;
		}

		return 0;
	}

	/**
	 * Status value for active erp_products rows in WHERE clauses.
	 *
	 * @return int
	 */
	public function active_product_status()
	{
		return 1;
	}

	/**
	 * Sync erp_products.status from a legacy product row.
	 *
	 * @param string $legacy_table
	 * @param int $legacy_id
	 * @param int $vendor_id
	 * @param mixed $legacy_status
	 * @return bool
	 */
	public function sync_status_from_legacy($legacy_table, $legacy_id, $vendor_id, $legacy_status)
	{
		$product = $this->get_product_by_legacy($legacy_table, $legacy_id, $vendor_id);
		if ( ! $product)
		{
			return FALSE;
		}

		return $this->update_product($product['id'], array(
			'status' => $this->normalize_product_status($legacy_status),
		));
	}

	/**
	 * Check if unified image reference already exists for a legacy image row.
	 *
	 * @param string $legacy_image_table
	 * @param int $legacy_image_id
	 * @return bool
	 */
	public function unified_image_exists($legacy_image_table, $legacy_image_id)
	{
		if ( ! $this->db->table_exists('erp_product_images'))
		{
			return FALSE;
		}

		$this->db->from('erp_product_images');
		$this->db->where('legacy_table', $legacy_image_table);
		$this->db->where('legacy_id', (int) $legacy_image_id);

		return $this->db->count_all_results() > 0;
	}

	/**
	 * Delete unified image rows by legacy image reference.
	 *
	 * @param string $legacy_image_table
	 * @param int $legacy_image_id
	 * @return bool
	 */
	public function delete_image_by_legacy($legacy_image_table, $legacy_image_id)
	{
		if ( ! $this->db->table_exists('erp_product_images'))
		{
			return FALSE;
		}

		$this->db->where('legacy_table', $legacy_image_table);
		$this->db->where('legacy_id', (int) $legacy_image_id);
		$this->db->delete('erp_product_images');

		return $this->db->affected_rows() > 0;
	}

	/**
	 * Mirror a legacy image row into erp_product_images.
	 *
	 * @param int $vendor_id
	 * @param string $legacy_product_table Parent product table (e.g. erp_textbooks)
	 * @param int $legacy_product_id Parent product ID
	 * @param string $legacy_image_table Legacy image table name
	 * @param int $legacy_image_id Legacy image row ID
	 * @param string $image_path Relative image path
	 * @param int $is_main 0 or 1
	 * @param int $image_order Sort order
	 * @return int|FALSE Unified image ID or FALSE
	 */
	public function sync_legacy_image($vendor_id, $legacy_product_table, $legacy_product_id, $legacy_image_table, $legacy_image_id, $image_path, $is_main = 0, $image_order = 0)
	{
		if ( ! $this->db->table_exists('erp_product_images') || empty($image_path))
		{
			return FALSE;
		}

		if ($this->unified_image_exists($legacy_image_table, $legacy_image_id))
		{
			return $this->update_legacy_image_sync($legacy_image_table, $legacy_image_id, $image_path, $is_main, $image_order);
		}

		$product = $this->get_product_by_legacy($legacy_product_table, $legacy_product_id, $vendor_id);
		if ( ! $product)
		{
			log_message('error', 'sync_legacy_image: no unified product for ' . $legacy_product_table . '#' . $legacy_product_id);
			return FALSE;
		}

		return $this->add_image_reference(array(
			'product_id'   => (int) $product['id'],
			'vendor_id'    => (int) $vendor_id,
			'image_path'   => $image_path,
			'is_main'      => (int) $is_main,
			'image_order'  => (int) $image_order,
			'legacy_table' => $legacy_image_table,
			'legacy_id'    => (int) $legacy_image_id,
		));
	}

	/**
	 * Update unified image row matched by legacy reference.
	 *
	 * @param string $legacy_image_table
	 * @param int $legacy_image_id
	 * @param string|null $image_path
	 * @param int|null $is_main
	 * @param int|null $image_order
	 * @return int|FALSE Unified image ID or FALSE
	 */
	public function update_legacy_image_sync($legacy_image_table, $legacy_image_id, $image_path = NULL, $is_main = NULL, $image_order = NULL)
	{
		if ( ! $this->db->table_exists('erp_product_images'))
		{
			return FALSE;
		}

		$this->db->from('erp_product_images');
		$this->db->where('legacy_table', $legacy_image_table);
		$this->db->where('legacy_id', (int) $legacy_image_id);
		$row = $this->db->get()->row_array();

		if ( ! $row)
		{
			return FALSE;
		}

		$update = array();
		if ($image_path !== NULL)
		{
			$update['image_path'] = $image_path;
		}
		if ($is_main !== NULL)
		{
			$update['is_main'] = (int) $is_main;
		}
		if ($image_order !== NULL)
		{
			$update['image_order'] = (int) $image_order;
		}

		if (empty($update))
		{
			return (int) $row['id'];
		}

		$this->db->where('id', (int) $row['id']);
		$this->db->update('erp_product_images', $update);

		return (int) $row['id'];
	}

	/**
	 * Set main image on unified table by legacy image reference.
	 *
	 * @param int $vendor_id
	 * @param string $legacy_product_table
	 * @param int $legacy_product_id
	 * @param string $legacy_image_table
	 * @param int $legacy_image_id
	 * @return bool
	 */
	public function set_main_image_by_legacy($vendor_id, $legacy_product_table, $legacy_product_id, $legacy_image_table, $legacy_image_id)
	{
		$product = $this->get_product_by_legacy($legacy_product_table, $legacy_product_id, $vendor_id);
		if ( ! $product || ! $this->db->table_exists('erp_product_images'))
		{
			return FALSE;
		}

		$this->db->where('product_id', (int) $product['id']);
		$this->db->where('vendor_id', (int) $vendor_id);
		$this->db->update('erp_product_images', array('is_main' => 0));

		$this->db->where('legacy_table', $legacy_image_table);
		$this->db->where('legacy_id', (int) $legacy_image_id);
		$this->db->where('product_id', (int) $product['id']);
		$this->db->where('vendor_id', (int) $vendor_id);
		$this->db->update('erp_product_images', array('is_main' => 1));

		return $this->db->affected_rows() > 0;
	}

	/**
	 * Resolve which legacy image should be main for a product.
	 *
	 * @param string $legacy_image_table
	 * @param string $parent_fk_column
	 * @param int $legacy_product_id
	 * @return int|null Legacy image row ID
	 */
	public function resolve_legacy_main_image_id($legacy_image_table, $parent_fk_column, $legacy_product_id)
	{
		if ( ! $this->db->table_exists($legacy_image_table))
		{
			return NULL;
		}

		$this->db->where($parent_fk_column, (int) $legacy_product_id);
		$this->db->order_by('image_order', 'ASC');
		$this->db->order_by('id', 'ASC');
		$images = $this->db->get($legacy_image_table)->result_array();

		if (empty($images))
		{
			return NULL;
		}

		$has_is_main = $this->db->field_exists('is_main', $legacy_image_table);
		if ($has_is_main)
		{
			foreach ($images as $img)
			{
				if ( ! empty($img['is_main']))
				{
					return (int) $img['id'];
				}
			}
		}

		return (int) $images[0]['id'];
	}

	/**
	 * Set erp_product_images.is_main from the legacy image table for one product.
	 *
	 * @param int $vendor_id
	 * @param string $legacy_product_table
	 * @param int $legacy_product_id
	 * @param string $legacy_image_table
	 * @param string $parent_fk_column
	 * @return bool
	 */
	public function sync_main_image_from_legacy($vendor_id, $legacy_product_table, $legacy_product_id, $legacy_image_table, $parent_fk_column)
	{
		$main_legacy_id = $this->resolve_legacy_main_image_id($legacy_image_table, $parent_fk_column, $legacy_product_id);
		if ($main_legacy_id === NULL)
		{
			return FALSE;
		}

		if ( ! $this->unified_image_exists($legacy_image_table, $main_legacy_id))
		{
			$this->db->where('id', (int) $main_legacy_id);
			$this->db->where($parent_fk_column, (int) $legacy_product_id);
			$legacy_row = $this->db->get($legacy_image_table)->row_array();
			if ($legacy_row && ! empty($legacy_row['image_path']))
			{
				$has_is_main = $this->db->field_exists('is_main', $legacy_image_table);
				$is_main = ($has_is_main && ! empty($legacy_row['is_main'])) ? 1 : 0;
				$this->sync_legacy_image(
					$vendor_id,
					$legacy_product_table,
					$legacy_product_id,
					$legacy_image_table,
					$main_legacy_id,
					$legacy_row['image_path'],
					$is_main,
					isset($legacy_row['image_order']) ? (int) $legacy_row['image_order'] : 0
				);
			}
		}

		return $this->set_main_image_by_legacy(
			$vendor_id,
			$legacy_product_table,
			$legacy_product_id,
			$legacy_image_table,
			$main_legacy_id
		);
	}

	/**
	 * Sync all image rows + main flag for one legacy product into erp_product_images.
	 *
	 * @param int $vendor_id
	 * @param string $legacy_product_table
	 * @param int $legacy_product_id
	 * @param string $legacy_image_table
	 * @param string $parent_fk_column
	 * @return bool
	 */
	public function sync_product_images_from_legacy($vendor_id, $legacy_product_table, $legacy_product_id, $legacy_image_table, $parent_fk_column)
	{
		if ( ! $this->db->table_exists($legacy_image_table))
		{
			return FALSE;
		}

		$this->db->where($parent_fk_column, (int) $legacy_product_id);
		$this->db->order_by('image_order', 'ASC');
		$this->db->order_by('id', 'ASC');
		$images = $this->db->get($legacy_image_table)->result_array();

		$has_is_main = $this->db->field_exists('is_main', $legacy_image_table);
		foreach ($images as $img)
		{
			if (empty($img['image_path']))
			{
				continue;
			}

			$is_main = ($has_is_main && ! empty($img['is_main'])) ? 1 : 0;
			$this->sync_legacy_image(
				$vendor_id,
				$legacy_product_table,
				$legacy_product_id,
				$legacy_image_table,
				(int) $img['id'],
				$img['image_path'],
				$is_main,
				isset($img['image_order']) ? (int) $img['image_order'] : 0
			);
		}

		return $this->sync_main_image_from_legacy(
			$vendor_id,
			$legacy_product_table,
			$legacy_product_id,
			$legacy_image_table,
			$parent_fk_column
		);
	}

	/**
	 * Delete all unified images for a unified product ID.
	 *
	 * @param int $product_id
	 * @param int|null $vendor_id
	 * @return bool
	 */
	public function delete_product_images($product_id, $vendor_id = NULL)
	{
		if ( ! $this->db->table_exists('erp_product_images'))
		{
			return FALSE;
		}

		$this->db->where('product_id', (int) $product_id);
		if ($vendor_id !== NULL)
		{
			$this->db->where('vendor_id', (int) $vendor_id);
		}
		$this->db->delete('erp_product_images');

		return TRUE;
	}

	/**
	 * Generate slug from text
	 *
	 * @param	string	$text	Text to convert to slug
	 * @return	string	Generated slug
	 */
	private function generateSlug($text)
	{
		$text = strtolower(trim($text));
		$text = preg_replace('/[^\w\s-]/', '', $text); // Remove special characters
		$text = preg_replace('/[\s_-]+/', '-', $text); // Replace spaces and underscores with hyphens
		$text = preg_replace('/^-+|-+$/', '', $text); // Remove leading/trailing hyphens
		
		return $text;
	}

	/**
	 * Ensure slug is unique
	 *
	 * @param	string	$slug	Slug to check
	 * @param	int	$exclude_id	Optional product ID to exclude (for edit)
	 * @return	string	Unique slug
	 */
	private function ensureUniqueSlug($slug, $exclude_id = NULL)
	{
		$base_slug = $slug;
		$counter = 1;
		
		while ($counter < 100) // Safety limit
		{
			$this->db->where('slug', $slug);
			if ($exclude_id !== NULL)
			{
				$this->db->where('id !=', (int)$exclude_id);
			}
			$query = $this->db->get('erp_products');
			
			if ($query->num_rows() == 0)
			{
				return $slug; // Slug is unique
			}
			
			$counter++;
			$slug = $base_slug . '-' . $counter;
		}
		
		// Fallback: add timestamp if we couldn't find a unique slug
		return $base_slug . '-' . time();
	}
}

