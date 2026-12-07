<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Master size chart (image gallery) model
 */
class Master_size_chart_model extends CI_Model
{
	/** @var bool Avoid repeat ALTERs within the same request (CI field cache goes stale). */
	private $product_kind_ready = false;

	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * @param	mixed	$kind
	 * @return	string	uniform|shoe
	 */
	public function normalizeProductKind($kind)
	{
		$kind = strtolower(trim((string) $kind));
		return ($kind === 'shoe' || $kind === 'shoes') ? 'shoe' : 'uniform';
	}

	/**
	 * True if column exists — bypasses CI list_fields cache.
	 *
	 * @param	string	$table
	 * @param	string	$column
	 * @return	bool
	 */
	private function columnExistsRaw($table, $column)
	{
		$table = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $table);
		$column = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $column);
		if ($table === '' || $column === '') {
			return false;
		}
		$q = $this->db->query("SHOW COLUMNS FROM `{$table}` LIKE " . $this->db->escape($column));
		return ($q && $q->num_rows() > 0);
	}

	/**
	 * Ensure erp_master_size_charts.product_kind exists.
	 *
	 * @return	void
	 */
	public function ensureProductKindColumn()
	{
		if ($this->product_kind_ready) {
			return;
		}
		if (!$this->db->table_exists('erp_master_size_charts')) {
			$this->product_kind_ready = true;
			return;
		}
		if (!$this->columnExistsRaw('erp_master_size_charts', 'product_kind')) {
			$this->db->query("ALTER TABLE `erp_master_size_charts` ADD COLUMN `product_kind` ENUM('uniform','shoe') NOT NULL DEFAULT 'uniform' COMMENT 'uniform|shoe — shared table, filtered by catalog context' AFTER `name`");
		}
		$idx = $this->db->query("SHOW INDEX FROM `erp_master_size_charts` WHERE Key_name = 'idx_product_kind'");
		if (!$idx || $idx->num_rows() === 0) {
			$this->db->query("ALTER TABLE `erp_master_size_charts` ADD KEY `idx_product_kind` (`product_kind`)");
		}
		if (isset($this->db->data_cache['field_names']['erp_master_size_charts'])) {
			unset($this->db->data_cache['field_names']['erp_master_size_charts']);
		}
		$this->product_kind_ready = true;
	}

	public function getChartsByVendor($vendor_id, $filters = array(), $limit = NULL, $offset = 0)
	{
		$this->ensureProductKindColumn();
		$this->db->from('erp_master_size_charts');
		$this->db->where('vendor_id', $vendor_id);
		if ($this->db->field_exists('product_kind', 'erp_master_size_charts')) {
			$kind = isset($filters['product_kind']) ? $this->normalizeProductKind($filters['product_kind']) : 'uniform';
			$this->db->where('product_kind', $kind);
		}
		if (isset($filters['status']) && $filters['status'] !== '') {
			$this->db->where('status', $filters['status']);
		}
		if (!empty($filters['search'])) {
			$this->db->like('name', $filters['search']);
		}
		$this->db->order_by('created_at', 'DESC');
		if ($limit !== NULL) {
			$this->db->limit($limit, $offset);
		}
		return $this->db->get()->result_array();
	}

	public function countChartsByVendor($vendor_id, $filters = array())
	{
		$this->ensureProductKindColumn();
		$this->db->from('erp_master_size_charts');
		$this->db->where('vendor_id', $vendor_id);
		if ($this->db->field_exists('product_kind', 'erp_master_size_charts')) {
			$kind = isset($filters['product_kind']) ? $this->normalizeProductKind($filters['product_kind']) : 'uniform';
			$this->db->where('product_kind', $kind);
		}
		if (isset($filters['status']) && $filters['status'] !== '') {
			$this->db->where('status', $filters['status']);
		}
		if (!empty($filters['search'])) {
			$this->db->like('name', $filters['search']);
		}
		return (int) $this->db->count_all_results();
	}

	public function getChartById($id, $vendor_id = NULL)
	{
		$this->db->where('id', (int) $id);
		if ($vendor_id !== NULL) {
			$this->db->where('vendor_id', (int) $vendor_id);
		}
		return $this->db->get('erp_master_size_charts')->row_array();
	}

	public function createChart($data)
	{
		$this->ensureProductKindColumn();
		$now = date('Y-m-d H:i:s');
		if (!isset($data['created_at'])) {
			$data['created_at'] = $now;
		}
		$data['updated_at'] = $now;
		if ($this->db->field_exists('product_kind', 'erp_master_size_charts')) {
			$data['product_kind'] = $this->normalizeProductKind(isset($data['product_kind']) ? $data['product_kind'] : 'uniform');
		}
		$this->db->insert('erp_master_size_charts', $data);
		return (int) $this->db->insert_id();
	}

	public function updateChart($id, $vendor_id, $data)
	{
		$data['updated_at'] = date('Y-m-d H:i:s');
		$this->db->where('id', (int) $id)->where('vendor_id', (int) $vendor_id);
		return $this->db->update('erp_master_size_charts', $data);
	}

	/**
	 * Soft delete (inactive), same pattern as size charts.
	 */
	public function softDeleteChart($id, $vendor_id)
	{
		return $this->updateChart($id, $vendor_id, array('status' => 'inactive'));
	}

	public function getImagesByChartId($master_size_chart_id)
	{
		$this->db->where('master_size_chart_id', (int) $master_size_chart_id);
		$this->db->order_by('sort_order', 'ASC');
		$this->db->order_by('id', 'ASC');
		return $this->db->get('erp_master_size_chart_images')->result_array();
	}

	public function getMaxSortOrder($master_size_chart_id)
	{
		$row = $this->db->select_max('sort_order')
			->where('master_size_chart_id', (int) $master_size_chart_id)
			->get('erp_master_size_chart_images')
			->row_array();
		return isset($row['sort_order']) && $row['sort_order'] !== null ? (int) $row['sort_order'] : -1;
	}

	public function addImage($master_size_chart_id, $image_path, $sort_order = 0)
	{
		$this->db->insert('erp_master_size_chart_images', array(
			'master_size_chart_id' => (int) $master_size_chart_id,
			'image_path' => $image_path,
			'sort_order' => (int) $sort_order,
			'created_at' => date('Y-m-d H:i:s'),
		));
		return (int) $this->db->insert_id();
	}

	/**
	 * Image row by id with vendor check via chart.
	 */
	public function getImageWithVendor($image_id, $vendor_id)
	{
		$this->db->select('erp_master_size_chart_images.*');
		$this->db->from('erp_master_size_chart_images');
		$this->db->join('erp_master_size_charts', 'erp_master_size_charts.id = erp_master_size_chart_images.master_size_chart_id');
		$this->db->where('erp_master_size_chart_images.id', (int) $image_id);
		$this->db->where('erp_master_size_charts.vendor_id', (int) $vendor_id);
		return $this->db->get()->row_array();
	}

	public function deleteImageRow($image_id, $vendor_id)
	{
		$row = $this->getImageWithVendor($image_id, $vendor_id);
		if (empty($row)) {
			return FALSE;
		}
		$this->db->where('id', (int) $image_id)->delete('erp_master_size_chart_images');
		return $this->db->affected_rows() > 0 ? $row : FALSE;
	}

	public function countImages($master_size_chart_id)
	{
		return (int) $this->db
			->where('master_size_chart_id', (int) $master_size_chart_id)
			->count_all_results('erp_master_size_chart_images');
	}

	public function getAllSizesGroupedByChart($vendor_id, $product_kind = 'uniform')
	{
		$this->ensureProductKindColumn();
		$this->db->select('sc.id as chart_id, sc.name as chart_name, s.name as size_name, s.id as size_id');
		$this->db->from('erp_sizes s');
		$this->db->join('erp_size_charts sc', 'sc.id = s.size_chart_id');
		$this->db->where('sc.vendor_id', (int) $vendor_id);
		$this->db->where('sc.status', 'active');
		$this->db->where('s.status', 'active');
		if ($this->db->field_exists('product_kind', 'erp_size_charts')) {
			$this->db->where('sc.product_kind', $this->normalizeProductKind($product_kind));
		}
		$this->db->order_by('sc.name', 'ASC');
		$this->db->order_by('s.display_order', 'ASC');
		$this->db->order_by('s.name', 'ASC');
		return $this->db->get()->result_array();
	}

	public function getUniqueSizeNames($vendor_id, $product_kind = 'uniform')
	{
		$this->ensureProductKindColumn();
		$this->db->select('DISTINCT(s.name) as size_name');
		$this->db->from('erp_sizes s');
		$this->db->join('erp_size_charts sc', 'sc.id = s.size_chart_id');
		$this->db->where('sc.vendor_id', (int) $vendor_id);
		$this->db->where('sc.status', 'active');
		$this->db->where('s.status', 'active');
		if ($this->db->field_exists('product_kind', 'erp_size_charts')) {
			$this->db->where('sc.product_kind', $this->normalizeProductKind($product_kind));
		}
		$this->db->order_by('s.name', 'ASC');
		return $this->db->get()->result_array();
	}
}
