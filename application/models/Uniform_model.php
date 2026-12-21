<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Uniform Model
 *
 * Handles database operations for uniform management
 *
 * @package		ERP
 * @subpackage	Models
 * @category	Models
 * @author		ERP Team
 */
class Uniform_model extends CI_Model
{
	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		parent::__construct();
		// Use default database connection (will be switched to vendor database by Vendor_base)
		// Do not load separate connection - use $this->db which is switched to vendor database
	}
	
	/**
	 * Get all uniforms by vendor
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @param	array	$filters	Optional filters
	 * @param	int	$limit		Limit (for pagination)
	 * @param	int	$offset		Offset (for pagination)
	 * @return	array	Array of uniforms
	 */
	public function getUniformsByVendor($vendor_id, $filters = array(), $limit = NULL, $offset = 0)
	{
		$select = 'erp_uniforms.*, erp_uniform_types.name as uniform_type_name, erp_schools.school_name, erp_school_branches.branch_name, erp_school_boards.board_name, erp_materials.name as material_name';
		if ($this->db->table_exists('erp_master_size_charts') && $this->db->field_exists('master_size_chart_id', 'erp_uniforms')) {
			$select .= ', erp_master_size_charts.name as master_size_chart_name';
		}
		$this->db->select($select);
		$this->db->from('erp_uniforms');
		$this->db->join('erp_uniform_types', 'erp_uniform_types.id = erp_uniforms.uniform_type_id', 'left');
		$this->db->join('erp_schools', 'erp_schools.id = erp_uniforms.school_id', 'left');
		$this->db->join('erp_school_branches', 'erp_school_branches.id = erp_uniforms.branch_id', 'left');
		$this->db->join('erp_school_boards', 'erp_school_boards.id = erp_uniforms.board_id', 'left');
		$this->db->join('erp_materials', 'erp_materials.id = erp_uniforms.material_id', 'left');
		if ($this->db->table_exists('erp_master_size_charts') && $this->db->field_exists('master_size_chart_id', 'erp_uniforms')) {
			$this->db->join('erp_master_size_charts', 'erp_master_size_charts.id = erp_uniforms.master_size_chart_id', 'left');
		}
		$this->db->where('erp_uniforms.vendor_id', $vendor_id);
		if (function_exists('catalog_not_deleted')) {
			catalog_not_deleted('erp_uniforms', 'erp_uniforms');
		}
		if (!empty($filters['accounting_period']) && $this->db->field_exists('accounting_period', 'erp_uniforms'))
		{
			$this->db->where('erp_uniforms.accounting_period', $filters['accounting_period']);
		}
		
		if (isset($filters['status']))
		{
			$this->db->where('erp_uniforms.status', $filters['status']);
		}
		
		if (isset($filters['school_id']))
		{
			$this->db->where('erp_uniforms.school_id', $filters['school_id']);
		}
		
		if (isset($filters['search']))
		{
			$this->db->group_start();
			$this->db->like('erp_uniforms.product_name', $filters['search']);
			$this->db->or_like('erp_uniforms.isbn', $filters['search']);
			$this->db->group_end();
		}
		
		if (isset($filters['uniform_type_id']))
		{
			$this->db->where('erp_uniforms.uniform_type_id', $filters['uniform_type_id']);
		}
		
		if (isset($filters['board_id']))
		{
			$this->db->where('erp_uniforms.board_id', $filters['board_id']);
		}
		
		if (isset($filters['material_id']))
		{
			$this->db->where('erp_uniforms.material_id', $filters['material_id']);
		}
		
		if (isset($filters['gender']) && !empty($filters['gender']))
		{
			$this->db->group_start();
			$this->db->where("FIND_IN_SET('".$this->db->escape_str($filters['gender'])."', erp_uniforms.gender) >", 0);
			$this->db->group_end();
		}
		
		if (isset($filters['branch_id']))
		{
			$this->db->where('erp_uniforms.branch_id', $filters['branch_id']);
		}
		
		if (isset($filters['house_id']) && !empty($filters['house_id']))
		{
			$this->db->group_start();
			$this->db->where("FIND_IN_SET('".$this->db->escape_str($filters['house_id'])."', erp_uniforms.house_ids) >", 0);
			$this->db->group_end();
		}

		if (isset($filters['product_kind']) && $this->db->field_exists('product_kind', 'erp_uniforms'))
		{
			$this->db->where('erp_uniforms.product_kind', $filters['product_kind']);
		}
		
		$this->db->order_by('erp_uniforms.id', 'DESC');
		
		if ($limit !== NULL)
		{
			$this->db->limit($limit, $offset);
		}
		
		$query = $this->db->get();
		
		return $query->result_array();
	}
	
	/**
	 * Get total uniforms count
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @param	array	$filters	Optional filters
	 * @return	int	Total number of uniforms
	 */
	public function getTotalUniformsByVendor($vendor_id, $filters = array())
	{
		$this->db->from('erp_uniforms');
		$this->db->where('vendor_id', $vendor_id);
		if (function_exists('catalog_not_deleted')) {
			catalog_not_deleted('erp_uniforms');
		}
		if (!empty($filters['accounting_period']) && $this->db->field_exists('accounting_period', 'erp_uniforms'))
		{
			$this->db->where('accounting_period', $filters['accounting_period']);
		}
		
		if (isset($filters['status']))
		{
			$this->db->where('status', $filters['status']);
		}
		
		if (isset($filters['school_id']))
		{
			$this->db->where('school_id', $filters['school_id']);
		}
		
		if (isset($filters['search']))
		{
			$this->db->group_start();
			$this->db->like('product_name', $filters['search']);
			$this->db->or_like('isbn', $filters['search']);
			$this->db->group_end();
		}
		
		if (isset($filters['uniform_type_id']))
		{
			$this->db->where('uniform_type_id', $filters['uniform_type_id']);
		}
		
		if (isset($filters['board_id']))
		{
			$this->db->where('board_id', $filters['board_id']);
		}
		
		if (isset($filters['material_id']))
		{
			$this->db->where('material_id', $filters['material_id']);
		}
		
		if (isset($filters['gender']) && !empty($filters['gender']))
		{
			$this->db->group_start();
			$this->db->where("FIND_IN_SET('".$this->db->escape_str($filters['gender'])."', gender) >", 0);
			$this->db->group_end();
		}
		
		if (isset($filters['branch_id']))
		{
			$this->db->where('branch_id', $filters['branch_id']);
		}
		
		if (isset($filters['house_id']) && !empty($filters['house_id']))
		{
			$this->db->group_start();
			$this->db->where("FIND_IN_SET('".$this->db->escape_str($filters['house_id'])."', house_ids) >", 0);
			$this->db->group_end();
		}

		if (isset($filters['product_kind']) && $this->db->field_exists('product_kind', 'erp_uniforms'))
		{
			$this->db->where('product_kind', $filters['product_kind']);
		}
		
		return $this->db->count_all_results();
	}
	
	/**
	 * Get uniform by ID
	 *
	 * @param	int	$uniform_id	Uniform ID
	 * @return	array|NULL	Uniform data or NULL if not found
	 */
	public function getUniformById($uniform_id)
	{
		$this->db->select('erp_uniforms.*, erp_uniform_types.name as uniform_type_name, erp_schools.school_name, erp_school_branches.branch_name, erp_school_boards.board_name, erp_materials.name as material_name');
		$this->db->from('erp_uniforms');
		$this->db->join('erp_uniform_types', 'erp_uniform_types.id = erp_uniforms.uniform_type_id', 'left');
		$this->db->join('erp_schools', 'erp_schools.id = erp_uniforms.school_id', 'left');
		$this->db->join('erp_school_branches', 'erp_school_branches.id = erp_uniforms.branch_id', 'left');
		$this->db->join('erp_school_boards', 'erp_school_boards.id = erp_uniforms.board_id', 'left');
		$this->db->join('erp_materials', 'erp_materials.id = erp_uniforms.material_id', 'left');
		$this->db->where('erp_uniforms.id', $uniform_id);
		$query = $this->db->get();
		
		if ($query->num_rows() > 0)
		{
			return $query->row_array();
		}
		
		return NULL;
	}
	
	/**
	 * Create uniform
	 *
	 * @param	array	$data	Uniform data
	 * @return	int|FALSE	Uniform ID on success, FALSE on failure
	 */
	public function createUniform($data)
	{
		$this->db->insert('erp_uniforms', $data);
		
		if ($this->db->affected_rows() > 0)
		{
			return $this->db->insert_id();
		}
		
		return FALSE;
	}
	
	/**
	 * Update uniform
	 *
	 * @param	int	$uniform_id	Uniform ID
	 * @param	array	$data		Uniform data
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function updateUniform($uniform_id, $data)
	{
		$this->db->where('id', $uniform_id);
		$this->db->update('erp_uniforms', $data);
		
		return $this->db->affected_rows() > 0;
	}
	
	/**
	 * Delete uniform
	 *
	 * @param	int	$uniform_id	Uniform ID
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function deleteUniform($uniform_id)
	{
		$CI =& get_instance();
		$CI->load->helper('common');
		return catalog_soft_delete_legacy('erp_uniforms', $uniform_id);
	}
	
	/**
	 * Get uniform images
	 *
	 * @param	int	$uniform_id	Uniform ID
	 * @return	array	Array of images
	 */
	public function getUniformImages($uniform_id)
	{
		$this->db->where('uniform_id', $uniform_id);
		$this->db->order_by('image_order', 'ASC');
		$query = $this->db->get('erp_uniform_images');
		
		return $query->result_array();
	}
	
	/**
	 * Add uniform image
	 *
	 * @param	array	$data	Image data
	 * @return	int|FALSE	Image ID on success, FALSE on failure
	 */
	public function addUniformImage($data)
	{
		$this->db->insert('erp_uniform_images', $data);
		
		if ($this->db->affected_rows() > 0)
		{
			return $this->db->insert_id();
		}
		
		return FALSE;
	}
	
	/**
	 * Delete uniform image
	 *
	 * @param	int	$image_id	Image ID
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function deleteUniformImage($image_id)
	{
		$this->db->where('id', $image_id);
		$this->db->delete('erp_uniform_images');
		
		return $this->db->affected_rows() > 0;
	}
	
	/**
	 * Delete all uniform images
	 *
	 * @param	int	$uniform_id	Uniform ID
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function deleteAllUniformImages($uniform_id)
	{
		$this->db->where('uniform_id', $uniform_id);
		$this->db->delete('erp_uniform_images');
		
		return $this->db->affected_rows() >= 0;
	}
	
	/**
	 * Ensure erp_uniform_types.product_kind exists and is backfilled.
	 *
	 * @return	bool
	 */
	public function ensureUniformTypeProductKind()
	{
		if (!$this->db->table_exists('erp_uniform_types')) {
			return FALSE;
		}

		$added = FALSE;
		if (!$this->db->field_exists('product_kind', 'erp_uniform_types')) {
			$this->db->query("ALTER TABLE `erp_uniform_types` ADD COLUMN `product_kind` ENUM('uniform','shoe') NOT NULL DEFAULT 'uniform' AFTER `name`");
			$this->db->query("ALTER TABLE `erp_uniform_types` ADD KEY `idx_product_kind` (`product_kind`)");
			$added = TRUE;
		}

		if ($added) {
			// One-time backfill for shoe types by name and by products already tagged as shoes
			$this->db->query("UPDATE `erp_uniform_types` SET `product_kind` = 'shoe' WHERE `product_kind` = 'uniform' AND (LOWER(`name`) LIKE '%shoe%' OR LOWER(`name`) LIKE '%footwear%')");
			if ($this->db->table_exists('erp_uniforms') && $this->db->field_exists('product_kind', 'erp_uniforms')) {
				$this->db->query("UPDATE `erp_uniform_types` ut
					INNER JOIN (
						SELECT DISTINCT uniform_type_id
						FROM erp_uniforms
						WHERE product_kind = 'shoe' AND uniform_type_id IS NOT NULL
					) shoe_types ON shoe_types.uniform_type_id = ut.id
					SET ut.product_kind = 'shoe'
					WHERE ut.product_kind <> 'shoe'");
			}
		}

		return TRUE;
	}

	/**
	 * Get all uniform types
	 *
	 * @param	string|null	$product_kind	Optional: uniform|shoe
	 * @return	array	Array of uniform types
	 */
	public function getAllUniformTypes($product_kind = NULL)
	{
		$this->ensureUniformTypeProductKind();

		$this->db->where('status', 'active');
		if ($product_kind !== NULL && $product_kind !== '' && $this->db->field_exists('product_kind', 'erp_uniform_types')) {
			$kind = ($product_kind === 'shoe' || $product_kind === 'shoes') ? 'shoe' : 'uniform';
			$this->db->where('product_kind', $kind);
		}
		$this->db->order_by('name', 'ASC');
		$query = $this->db->get('erp_uniform_types');

		return $query->result_array();
	}
	
	/**
	 * Create uniform type
	 *
	 * @param	array	$data	Uniform type data
	 * @return	int|FALSE	Type ID on success, FALSE on failure
	 */
	public function createUniformType($data)
	{
		$this->db->insert('erp_uniform_types', $data);
		
		if ($this->db->affected_rows() > 0)
		{
			return $this->db->insert_id();
		}
		
		return FALSE;
	}
	
	/**
	 * Get all materials
	 *
	 * @return	array	Array of materials
	 */
	public function getAllMaterials()
	{
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$query = $this->db->get('erp_materials');
		
		return $query->result_array();
	}
	
	/**
	 * Create material
	 *
	 * @param	array	$data	Material data
	 * @return	int|FALSE	Material ID on success, FALSE on failure
	 */
	public function createMaterial($data)
	{
		$this->db->insert('erp_materials', $data);
		
		if ($this->db->affected_rows() > 0)
		{
			return $this->db->insert_id();
		}
		
		return FALSE;
	}
	
	/**
	 * Get active size charts by vendor, filtered by product_kind (shoe charts stay out of uniforms).
	 *
	 * @param	int		$vendor_id
	 * @param	string	$product_kind	uniform|shoe
	 * @param	int|null	$include_chart_id	Always include this id (edit form)
	 * @return	array
	 */
	public function getSizeChartsByVendor($vendor_id, $product_kind = 'uniform', $include_chart_id = NULL)
	{
		$this->load->model('Size_chart_model');
		$this->Size_chart_model->ensureProductKindColumn();

		$kind = $this->Size_chart_model->normalizeProductKind($product_kind);

		$this->db->from('erp_size_charts');
		$this->db->where('vendor_id', (int) $vendor_id);
		$this->db->group_start();
		$this->db->group_start();
		$this->db->where('status', 'active');
		if ($this->db->field_exists('product_kind', 'erp_size_charts')) {
			$this->db->where('product_kind', $kind);
		}
		$this->db->group_end();
		if ($include_chart_id !== NULL && (int) $include_chart_id > 0) {
			$this->db->or_where('id', (int) $include_chart_id);
		}
		$this->db->group_end();
		$this->db->order_by('name', 'ASC');
		return $this->db->get()->result_array();
	}

	/**
	 * Master size chart image galleries for uniform/shoe form dropdown (active + optional current id).
	 *
	 * @param	int		$vendor_id
	 * @param	int|null	$include_chart_id	Always include this id even if inactive (edit form)
	 * @param	string	$product_kind	uniform|shoe
	 * @return	array
	 */
	public function getMasterSizeChartsByVendor($vendor_id, $include_chart_id = NULL, $product_kind = 'uniform')
	{
		if (!$this->db->table_exists('erp_master_size_charts')) {
			return array();
		}
		$this->load->model('Master_size_chart_model');
		$this->Master_size_chart_model->ensureProductKindColumn();
		$kind = $this->Master_size_chart_model->normalizeProductKind($product_kind);

		$this->db->from('erp_master_size_charts');
		$this->db->where('vendor_id', (int) $vendor_id);
		$this->db->group_start();
		$this->db->group_start();
		$this->db->where('status', 'active');
		if ($this->db->field_exists('product_kind', 'erp_master_size_charts')) {
			$this->db->where('product_kind', $kind);
		}
		$this->db->group_end();
		if ($include_chart_id !== NULL && (int) $include_chart_id > 0) {
			$this->db->or_where('id', (int) $include_chart_id);
		}
		$this->db->group_end();
		$this->db->order_by('name', 'ASC');
		return $this->db->get()->result_array();
	}
	
	/**
	 * Create size chart
	 *
	 * @param	array	$data	Size chart data
	 * @return	int|FALSE	Size chart ID on success, FALSE on failure
	 */
	public function createSizeChart($data)
	{
		$this->load->model('Size_chart_model');
		return $this->Size_chart_model->createSizeChart($data);
	}
	
	/**
	 * Get sizes by size chart ID
	 *
	 * @param	int	$size_chart_id	Size chart ID
	 * @return	array	Array of sizes
	 */
	public function getSizesBySizeChart($size_chart_id)
	{
		$this->db->where('size_chart_id', $size_chart_id);
		$this->db->where('status', 'active');
		$this->db->order_by('display_order', 'ASC');
		$this->db->order_by('name', 'ASC');
		$query = $this->db->get('erp_sizes');
		
		return $query->result_array();
	}
	
	/**
	 * Add size to size chart
	 *
	 * @param	array	$data	Size data
	 * @return	int|FALSE	Size ID on success, FALSE on failure
	 */
	public function addSize($data)
	{
		$this->db->insert('erp_sizes', $data);
		
		if ($this->db->affected_rows() > 0)
		{
			return $this->db->insert_id();
		}
		
		return FALSE;
	}
	
	/**
	 * Add multiple sizes to size chart
	 *
	 * @param	int	$size_chart_id	Size chart ID
	 * @param	array	$sizes	Array of size names
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function addMultipleSizes($size_chart_id, $sizes)
	{
		if (empty($sizes) || !is_array($sizes))
		{
			return FALSE;
		}
		
		$data = array();
		$order = 0;
		foreach ($sizes as $size_name)
		{
			$size_name = trim($size_name);
			if (!empty($size_name))
			{
				$data[] = array(
					'size_chart_id' => $size_chart_id,
					'name' => $size_name,
					'display_order' => $order++,
					'status' => 'active'
				);
			}
		}
		
		if (!empty($data))
		{
			$this->db->insert_batch('erp_sizes', $data);
			return $this->db->affected_rows() > 0;
		}
		
		return FALSE;
	}
	
	/**
	 * Get size prices for a uniform
	 *
	 * @param	int	$uniform_id	Uniform ID
	 * @return	array	Array of size prices with size names
	 */
	public function getUniformSizePrices($uniform_id)
	{
		$this->db->select('erp_uniform_size_prices.*, erp_sizes.name as size_name, classes.class_name as class_name');
		$this->db->from('erp_uniform_size_prices');
		$this->db->join('erp_sizes', 'erp_sizes.id = erp_uniform_size_prices.size_id', 'left');
		$this->db->join('classes', 'classes.id = erp_uniform_size_prices.class_id', 'left');
		$this->db->where('erp_uniform_size_prices.uniform_id', $uniform_id);
		$this->db->order_by('classes.id', 'ASC');
		$this->db->order_by('erp_sizes.display_order', 'ASC');
		$this->db->order_by('erp_sizes.name', 'ASC');
		$query = $this->db->get();
		
		return $query->result_array();
	}
	
	/**
	 * Save size prices for a uniform
	 *
	 * @param	int	$uniform_id	Uniform ID
	 * @param	array	$size_prices	Array of size prices
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function saveUniformSizePrices($uniform_id, $size_prices)
	{
		// Normalize
		if (!is_array($size_prices)) {
			$size_prices = array();
		}

		$uniform_id = (int) $uniform_id;

		// Build normalized rows
		$normalized = array();
		foreach ($size_prices as $class_id => $sizes_arr) {
			if (!is_array($sizes_arr)) {
				continue;
			}
			foreach ($sizes_arr as $size_id => $price_data) {
				if (!is_array($price_data)) {
					continue;
				}
				$class_id = (int)$class_id;
				$size_id = (int)$size_id;
				if ($size_id <= 0) {
					continue;
				}

				// Allow empty strings but coerce to numeric
				$mrp = isset($price_data['mrp']) && $price_data['mrp'] !== '' ? (float) $price_data['mrp'] : NULL;
				$selling_price = isset($price_data['selling_price']) && $price_data['selling_price'] !== '' ? (float) $price_data['selling_price'] : NULL;

				// Skip rows without both prices
				if ($mrp === NULL || $selling_price === NULL) {
					continue;
				}

				$key = $class_id . '_' . $size_id;
				$normalized[$key] = array(
					'uniform_id' => $uniform_id,
					'class_id' => $class_id,
					'size_id' => $size_id,
					'mrp' => (float) $mrp,
					'selling_price' => (float) $selling_price
				);
			}
		}

		$this->db->trans_begin();

		// Remove stale rows for this uniform (sizes removed, classes removed, or chart changed)
		if (empty($normalized)) {
			$this->db->where('uniform_id', $uniform_id);
			$this->db->delete('erp_uniform_size_prices');
		} else {
			$this->db->where('uniform_id', $uniform_id);
			$where_parts = array();
			foreach ($normalized as $row) {
				$where_parts[] = '(' . $this->db->escape($row['class_id']) . ',' . $this->db->escape($row['size_id']) . ')';
			}
			if (!empty($where_parts)) {
				$this->db->where('(class_id, size_id) NOT IN (' . implode(',', $where_parts) . ')', NULL, FALSE);
			}
			$this->db->delete('erp_uniform_size_prices');
		}

		if (!empty($normalized)) {
			// Load existing rows for upsert
			$existing_rows = $this->db
				->select('id, class_id, size_id')
				->from('erp_uniform_size_prices')
				->where('uniform_id', $uniform_id)
				->get()
				->result_array();

			$existing_map = array();
			foreach ($existing_rows as $row) {
				$key = (int)$row['class_id'] . '_' . (int)$row['size_id'];
				$existing_map[$key] = (int) $row['id'];
			}

			foreach ($normalized as $key => $row) {
				if (isset($existing_map[$key])) {
					$this->db->where('id', $existing_map[$key]);
					$this->db->update('erp_uniform_size_prices', array(
						'mrp' => $row['mrp'],
						'selling_price' => $row['selling_price']
					));
				} else {
					$this->db->insert('erp_uniform_size_prices', $row);
				}
			}
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}
	
	/**
	 * Get uniform count by status
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @param	string	$status	Uniform status ('active' or 'inactive')
	 * @return	int	Count of uniforms
	 */
	public function getUniformCountByStatus($vendor_id, $status)
	{
		$this->db->where('vendor_id', $vendor_id);
		$this->db->where('status', $status);
		if (function_exists('catalog_not_deleted')) {
			catalog_not_deleted('erp_uniforms');
		}
		return $this->db->count_all_results('erp_uniforms');
	}
	
	/**
	 * Get out of stock uniform count
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @return	int	Count of out of stock uniforms (returns 0 as stock column doesn't exist)
	 */
	public function getOutOfStockCount($vendor_id)
	{
		// Stock column doesn't exist in the database
		return 0;
	}

	/**
	 * Get all classes
	 *
	 * @return	array	Array of classes
	 */
	public function getAllClasses()
	{
		$this->db->order_by('id', 'ASC');
		$query = $this->db->get('classes');
		
		return $query->result_array();
	}
}

