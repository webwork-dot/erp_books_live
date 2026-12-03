<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Product Reviews Model (tenant DB)
 * Tables: tbl_rating, tbl_rating_images, tbl_review_settings
 * Common for all vendors — not feature-flagged.
 */
class Product_reviews_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	public function table_exists()
	{
		return $this->db->table_exists('tbl_rating');
	}

	private function apply_filters($filters = array())
	{
		if (!empty($filters['status'])) {
			$this->db->where('r.status', $filters['status']);
		}
		if (!empty($filters['product_type'])) {
			$this->db->where('r.product_type', $filters['product_type']);
		}
		if (isset($filters['product_id']) && $filters['product_id'] !== '' && $filters['product_id'] !== null) {
			$this->db->where('r.product_id', (int) $filters['product_id']);
		}
		if (isset($filters['is_verified']) && $filters['is_verified'] !== '') {
			$this->db->where('r.is_verified', (int) $filters['is_verified']);
		}
		if (isset($filters['is_global']) && $filters['is_global'] !== '') {
			$this->db->where('r.is_global', (int) $filters['is_global']);
		}
		if (!empty($filters['rating'])) {
			$this->db->where('r.rating', (float) $filters['rating']);
		}
		if (!empty($filters['search'])) {
			$s = $this->db->escape_like_str($filters['search']);
			$this->db->group_start();
			$this->db->like('r.cust_name', $s);
			$this->db->or_like('r.cust_email', $s);
			$this->db->or_like('r.cust_city', $s);
			$this->db->or_like('r.rating_title', $s);
			$this->db->or_like('r.rating_desc', $s);
			$this->db->or_like('r.prod_name', $s);
			$this->db->group_end();
		}
	}

	public function get_reviews($filters = array(), $limit = 20, $offset = 0)
	{
		$this->db->select('r.*');
		$this->db->from('tbl_rating r');
		$this->apply_filters($filters);
		$this->db->order_by('r.rating_date', 'DESC');
		$this->db->order_by('r.id', 'DESC');
		$this->db->limit($limit, $offset);
		$rows = $this->db->get()->result_array();
		foreach ($rows as &$row) {
			$row['images'] = $this->get_images((int) $row['id']);
			$row['product_meta'] = $this->resolve_product_meta($row['product_type'], (int) $row['product_id']);
		}
		return $rows;
	}

	public function get_total_reviews($filters = array())
	{
		$this->db->from('tbl_rating r');
		$this->apply_filters($filters);
		return (int) $this->db->count_all_results();
	}

	public function get_review($id)
	{
		$row = $this->db->where('id', (int) $id)->get('tbl_rating')->row_array();
		if (!$row) {
			return null;
		}
		$row['images'] = $this->get_images((int) $id);
		$row['product_meta'] = $this->resolve_product_meta($row['product_type'], (int) $row['product_id']);
		return $row;
	}

	public function get_images($parent_id)
	{
		if (!$this->db->table_exists('tbl_rating_images')) {
			return array();
		}
		return $this->db->where('parent_id', (int) $parent_id)->order_by('id', 'ASC')->get('tbl_rating_images')->result_array();
	}

	public function resolve_product_meta($product_type, $product_id)
	{
		$meta = array(
			'id' => $product_id,
			'name' => '',
			'sku' => '',
			'price' => 0,
			'image' => '',
			'type' => $product_type,
		);
		if ($product_id <= 0) {
			return $meta;
		}

		if ($product_type === 'stationery' && $this->db->table_exists('erp_stationery')) {
			$p = $this->db->select('id, product_name, sku, product_code, selling_price')->where('id', $product_id)->get('erp_stationery')->row_array();
			if ($p) {
				$meta['name'] = $p['product_name'];
				$meta['sku'] = $p['sku'] ?: ($p['product_code'] ?? '');
				$meta['price'] = (float) $p['selling_price'];
				if ($this->db->table_exists('erp_stationery_images')) {
					$img = $this->db->where('stationery_id', $product_id)->order_by('is_main', 'DESC')->limit(1)->get('erp_stationery_images')->row_array();
					if ($img && !empty($img['image_path'])) {
						$meta['image'] = $img['image_path'];
					}
				}
			}
		} elseif ($product_type === 'uniform' && $this->db->table_exists('erp_uniforms')) {
			$p = $this->db->select('id, product_name, isbn, price')->where('id', $product_id)->get('erp_uniforms')->row_array();
			if ($p) {
				$meta['name'] = $p['product_name'];
				$meta['sku'] = $p['isbn'] ?? '';
				$meta['price'] = (float) ($p['price'] ?? 0);
				if ($this->db->table_exists('erp_uniform_images')) {
					$img = $this->db->where('uniform_id', $product_id)->order_by('is_main', 'DESC')->limit(1)->get('erp_uniform_images')->row_array();
					if ($img && !empty($img['image_path'])) {
						$meta['image'] = $img['image_path'];
					}
				}
			}
		} else {
			// product / legacy → erp_products
			if ($this->db->table_exists('erp_products')) {
				$p = $this->db->select('id, product_name, sku, product_code, selling_price')->where('id', $product_id)->get('erp_products')->row_array();
				if ($p) {
					$meta['name'] = $p['product_name'];
					$meta['sku'] = $p['sku'] ?: ($p['product_code'] ?? '');
					$meta['price'] = (float) $p['selling_price'];
					if ($this->db->table_exists('erp_product_images')) {
						$img = $this->db->where('product_id', $product_id)->order_by('is_main', 'DESC')->limit(1)->get('erp_product_images')->row_array();
						if ($img && !empty($img['image_path'])) {
							$meta['image'] = $img['image_path'];
						}
					}
				}
			}
		}
		return $meta;
	}

	/**
	 * Search catalog products across types for admin picker.
	 */
	public function search_products($q, $limit = 20)
	{
		$q = trim((string) $q);
		$limit = max(1, min(50, (int) $limit));
		$results = array();

		if ($this->db->table_exists('erp_products')) {
			$this->db->select("id, product_name AS name, COALESCE(NULLIF(sku,''), product_code) AS sku, selling_price AS price, 'product' AS product_type", false);
			$this->db->from('erp_products');
			$this->db->where('is_deleted', 0);
			$this->db->where('status', 1);
			if ($q !== '') {
				$this->db->group_start();
				$this->db->like('product_name', $q);
				$this->db->or_like('sku', $q);
				$this->db->or_like('product_code', $q);
				$this->db->group_end();
			}
			$this->db->limit($limit);
			foreach ($this->db->get()->result_array() as $row) {
				$results[] = $row;
			}
		}

		if (count($results) < $limit && $this->db->table_exists('erp_stationery')) {
			$remain = $limit - count($results);
			$this->db->select("id, product_name AS name, COALESCE(NULLIF(sku,''), product_code) AS sku, selling_price AS price, 'stationery' AS product_type", false);
			$this->db->from('erp_stationery');
			$this->db->where('status', 'active');
			if ($q !== '') {
				$this->db->group_start();
				$this->db->like('product_name', $q);
				$this->db->or_like('sku', $q);
				$this->db->or_like('product_code', $q);
				$this->db->group_end();
			}
			$this->db->limit($remain);
			foreach ($this->db->get()->result_array() as $row) {
				$results[] = $row;
			}
		}

		if (count($results) < $limit && $this->db->table_exists('erp_uniforms')) {
			$remain = $limit - count($results);
			$this->db->select("id, product_name AS name, isbn AS sku, price, 'uniform' AS product_type", false);
			$this->db->from('erp_uniforms');
			$this->db->where('status', 'active');
			if ($q !== '') {
				$this->db->group_start();
				$this->db->like('product_name', $q);
				$this->db->or_like('isbn', $q);
				$this->db->group_end();
			}
			$this->db->limit($remain);
			foreach ($this->db->get()->result_array() as $row) {
				$results[] = $row;
			}
		}

		return $results;
	}

	public function create_review($data, $images = array())
	{
		$row = $this->normalize_payload($data);
		$row['created_at'] = date('Y-m-d H:i:s');
		$this->db->insert('tbl_rating', $row);
		$id = (int) $this->db->insert_id();
		if ($id > 0 && !empty($images)) {
			$this->save_images($id, $images);
		}
		return $id;
	}

	public function update_review($id, $data, $images = null)
	{
		$row = $this->normalize_payload($data, false);
		$row['updated_at'] = date('Y-m-d H:i:s');
		$this->db->where('id', (int) $id)->update('tbl_rating', $row);
		$ok = $this->db->affected_rows() >= 0;
		if ($ok && is_array($images)) {
			$this->db->where('parent_id', (int) $id)->delete('tbl_rating_images');
			$this->save_images((int) $id, $images);
		}
		return $ok;
	}

	private function normalize_payload($data, $require_desc = true)
	{
		$rating = (float) ($data['rating'] ?? 5);
		if ($rating < 1) $rating = 1;
		if ($rating > 5) $rating = 5;

		$date = !empty($data['rating_date']) ? date('Y-m-d', strtotime($data['rating_date'])) : date('Y-m-d');
		$time_raw = $data['rating_time'] ?? date('H:i:s');
		$time = date('H:i:s', strtotime($date . ' ' . $time_raw));

		$status = $data['status'] ?? 'approved';
		if (!in_array($status, array('approved', 'pending', 'rejected'), true)) {
			$status = 'approved';
		}

		$product_type = $data['product_type'] ?? 'product';
		if (!in_array($product_type, array('product', 'stationery', 'uniform', 'legacy'), true)) {
			$product_type = 'product';
		}

		$desc = trim((string) ($data['rating_desc'] ?? ''));
		if ($require_desc && $desc === '') {
			$desc = '.';
		}

		$prod_name = trim((string) ($data['prod_name'] ?? ''));
		if ($prod_name === '') {
			$meta = $this->resolve_product_meta($product_type, (int) ($data['product_id'] ?? 0));
			$prod_name = $meta['name'];
		}

		return array(
			'product_id' => (int) ($data['product_id'] ?? 0),
			'product_type' => $product_type,
			'prod_name' => $prod_name,
			'cust_name' => trim((string) ($data['cust_name'] ?? 'Customer')),
			'cust_email' => trim((string) ($data['cust_email'] ?? '')),
			'cust_city' => trim((string) ($data['cust_city'] ?? '')),
			'cust_phone' => trim((string) ($data['cust_phone'] ?? '')),
			'user_id' => (int) ($data['user_id'] ?? 0),
			'order_id' => (int) ($data['order_id'] ?? 0),
			'avatar' => $data['avatar'] ?? null,
			'rating' => $rating,
			'rating_title' => trim((string) ($data['rating_title'] ?? '')),
			'rating_desc' => $desc,
			'rating_date' => $date,
			'rating_time' => $time,
			'is_verified' => !empty($data['is_verified']) ? 1 : 0,
			'is_global' => !empty($data['is_global']) ? 1 : 0,
			'status' => $status,
			'display_status' => ($status === 'approved') ? 1 : 0,
		);
	}

	private function save_images($parent_id, $images)
	{
		foreach ($images as $img) {
			$path = is_array($img) ? ($img['image'] ?? '') : (string) $img;
			$path = trim($path);
			if ($path === '') continue;
			$this->db->insert('tbl_rating_images', array(
				'parent_id' => (int) $parent_id,
				'image' => $path,
				'created_at' => date('Y-m-d H:i:s'),
			));
		}
	}

	public function update_status($id, $status)
	{
		if (!in_array($status, array('approved', 'pending', 'rejected'), true)) {
			return false;
		}
		$this->db->where('id', (int) $id)->update('tbl_rating', array(
			'status' => $status,
			'display_status' => ($status === 'approved') ? 1 : 0,
			'updated_at' => date('Y-m-d H:i:s'),
		));
		return true;
	}

	public function delete_review($id)
	{
		$this->db->where('parent_id', (int) $id)->delete('tbl_rating_images');
		$this->db->where('id', (int) $id)->delete('tbl_rating');
		return $this->db->affected_rows() > 0;
	}

	public function get_widget_layout()
	{
		if (!$this->db->table_exists('tbl_review_settings')) {
			return 'carousel';
		}
		// Tenant DB is already per-vendor — use newest settings row.
		$row = $this->db->order_by('updated_at', 'DESC')->order_by('id', 'DESC')->limit(1)->get('tbl_review_settings')->row_array();
		$layout = $row['widget_layout'] ?? 'carousel';
		return in_array($layout, array('carousel', 'grid', 'list'), true) ? $layout : 'carousel';
	}

	public function save_widget_layout($layout, $vendor_id = 0)
	{
		if (!$this->db->table_exists('tbl_review_settings')) {
			return false;
		}
		if (!in_array($layout, array('carousel', 'grid', 'list'), true)) {
			$layout = 'carousel';
		}
		$payload = array(
			'widget_layout' => $layout,
			'updated_at' => date('Y-m-d H:i:s'),
		);

		// Prefer updating the vendor row; otherwise update/create the single tenant setting row.
		$existing = $this->db->where('vendor_id', (int) $vendor_id)->get('tbl_review_settings')->row_array();
		if (!$existing) {
			$existing = $this->db->order_by('id', 'ASC')->limit(1)->get('tbl_review_settings')->row_array();
		}
		if ($existing) {
			$this->db->where('id', (int) $existing['id'])->update('tbl_review_settings', $payload);
			// Keep one source of truth in tenant DB
			$this->db->where('id !=', (int) $existing['id'])->update('tbl_review_settings', $payload);
		} else {
			$payload['vendor_id'] = (int) $vendor_id;
			$this->db->insert('tbl_review_settings', $payload);
		}
		return true;
	}
}
