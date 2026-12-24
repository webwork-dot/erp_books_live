<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Vendor Products Controller
 *
 * Handles product feature pages based on enabled features
 *
 * @package		ERP
 * @subpackage	Controllers
 * @category	Controllers
 * @author		ERP Team
 */

// Load base controller
require_once(APPPATH . 'controllers/Vendor/Vendor_base.php');

class Products extends Vendor_base
{
	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Erp_client_model');
		$this->load->model('Erp_feature_model');
		$this->load->model('Product_model');

		$uri = uri_string();
		$is_stock_route = (strpos($uri, 'stock_management') !== false)
			|| (strpos($uri, 'stock-management') !== false)
			|| (strpos($uri, 'stock_transfer') !== false);
		if ($is_stock_route) {
			$this->requireStaffModule('stock_management');
		} else {
			$this->requireStaffModule('products');
		}

		// One-time-per-session: ensure unified columns/maps and backfill from legacy.
		$session_key = 'erp_products_maps_backfilled_v' . (int) $this->current_vendor['id'];
		if (!$this->session->userdata($session_key)) {
			try {
				$this->Product_model->ensure_unified_product_columns();
				$this->Product_model->ensure_product_mapping_tables();
				$this->Product_model->backfill_product_maps_for_vendor((int) $this->current_vendor['id']);
				$this->Product_model->backfill_product_images_from_legacy((int) $this->current_vendor['id']);
			} catch (Exception $e) {
				log_message('error', 'erp_products backfill: ' . $e->getMessage());
			}
			$this->session->set_userdata($session_key, 1);
		}
	}
	
	/**
	 * Index - Display feature page based on slug
	 *
	 * @param	string	$feature_slug	Feature slug
	 * @return	void
	 */
	public function index($feature_slug = NULL)
	{
		if (empty($feature_slug))
		{
			show_404();
		}
		
		// Get feature by slug
		$feature = $this->Erp_feature_model->getFeatureBySlug($feature_slug);
		
		if (!$feature)
		{
			show_404();
		}
		
		// Check if feature is enabled for this vendor
		$vendor_features = $this->Erp_client_model->getClientFeatures($this->current_vendor['id']);
		$is_enabled = FALSE;
		
		foreach ($vendor_features as $vendor_feature) {
			if ($vendor_feature['id'] == $feature['id'] && $vendor_feature['is_enabled'] == 1) {
				$is_enabled = TRUE;
				break;
			}
		}
		
		if (!$is_enabled)
		{
			$this->session->set_flashdata('error', 'This feature is not enabled for your account.');
			// Redirect to dashboard (no vendor domain in URL)
			redirect('dashboard');
		}
		
		// Prepare data
		$data['title'] = $feature['name'] . ' - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['feature'] = $feature;
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => $feature['name'], 'active' => true)
		);
		
		// Load content view
		$data['content'] = $this->load->view('vendor/products/index', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Whether a stock catalog row matches active filters.
	 * Pass $except to skip one dimension while building cascading dropdowns.
	 *
	 * @param	array	$row
	 * @param	array	$filters
	 * @param	string	$except
	 * @return	bool
	 */
	protected function stockRowMatchesActiveFilters(array $row, array $filters, $except = '')
	{
		$except = (string)$except;
		$row_ptype = strtolower((string)(isset($row['product_type']) ? $row['product_type'] : ''));

		if ($except !== 'product_type' && !empty($filters['product_type']) && $row_ptype !== strtolower((string)$filters['product_type'])) {
			return false;
		}
		if ($except !== 'school_id' && !empty($filters['school_id']) && (int)$row['school_id'] !== (int)$filters['school_id']) {
			return false;
		}
		if ($except !== 'board_id' && !empty($filters['board_id']) && (int)$row['board_id'] !== (int)$filters['board_id']) {
			return false;
		}
		if ($except !== 'publisher_id' && !empty($filters['publisher_id']) && (int)(isset($row['publisher_id']) ? $row['publisher_id'] : 0) !== (int)$filters['publisher_id']) {
			return false;
		}
		if ($except !== 'uniform_type_id' && !empty($filters['uniform_type_id']) && (int)(isset($row['uniform_type_id']) ? $row['uniform_type_id'] : 0) !== (int)$filters['uniform_type_id']) {
			return false;
		}
		if ($except !== 'gender' && !empty($filters['gender'])) {
			$graw = strtolower((string)(isset($row['gender_raw']) ? $row['gender_raw'] : (isset($row['gender']) ? $row['gender'] : '')));
			$gparts = array_filter(array_map('trim', explode(',', $graw)));
			if (!in_array(strtolower((string)$filters['gender']), $gparts, TRUE)) {
				return false;
			}
		}
		if ($except !== 'size' && isset($filters['size']) && (string)$filters['size'] !== '') {
			$vkey = trim((string)(isset($row['variation_key']) ? $row['variation_key'] : ''));
			if (strcasecmp($vkey, (string)$filters['size']) !== 0) {
				return false;
			}
		}
		if ($except !== 'house_id' && !empty($filters['house_id'])) {
			$hids = isset($row['house_ids']) && is_array($row['house_ids']) ? $row['house_ids'] : array();
			if (!in_array((int)$filters['house_id'], $hids, TRUE)) {
				return false;
			}
		}
		if ($except !== 'uniform_tag' && !empty($filters['uniform_tag'])) {
			$tags = isset($row['uniform_tags']) && is_array($row['uniform_tags']) ? $row['uniform_tags'] : array();
			if (!in_array((string)$filters['uniform_tag'], $tags, TRUE)) {
				return false;
			}
		}
		if ($except !== 'category_id' && !empty($filters['category_id']) && (int)(isset($row['category_id']) ? $row['category_id'] : 0) !== (int)$filters['category_id']) {
			return false;
		}
		if ($except !== 'brand_id' && !empty($filters['brand_id']) && (int)(isset($row['brand_id']) ? $row['brand_id'] : 0) !== (int)$filters['brand_id']) {
			return false;
		}
		if ($except !== 'colour_id' && !empty($filters['colour_id']) && (int)(isset($row['colour_id']) ? $row['colour_id'] : 0) !== (int)$filters['colour_id']) {
			return false;
		}
		return true;
	}

	/**
	 * Build interconnected stock filter dropdowns from catalog rows.
	 * Each dropdown only lists values present on rows matching the other selected filters.
	 *
	 * @param	array	$rows	scope-filtered catalog rows
	 * @param	array	$filters
	 * @return	array
	 */
	protected function buildStockCascadingFilterOptions(array $rows, array $filters)
	{
		$house_map = array();
		if ($this->db->table_exists('erp_houses')) {
			$hq = $this->db->select('id,name')->from('erp_houses');
			if ($this->db->field_exists('status', 'erp_houses')) {
				$hq->where('status', 'active');
			}
			foreach ($hq->get()->result_array() as $h) {
				$house_map[(int)$h['id']] = (string)$h['name'];
			}
		}

		$collect = function ($except) use ($rows, $filters) {
			$out = array();
			foreach ($rows as $row) {
				if ($this->stockRowMatchesActiveFilters($row, $filters, $except)) {
					$out[] = $row;
				}
			}
			return $out;
		};

		$schools = array();
		foreach ($collect('school_id') as $row) {
			$sid = (int)$row['school_id'];
			if ($sid <= 0) {
				continue;
			}
			$name = trim((string)(isset($row['school_name']) ? $row['school_name'] : ''));
			if ($name === '' || $name === '-') {
				$name = 'School #' . $sid;
			}
			$schools[$sid] = array('id' => $sid, 'school_name' => $name);
		}
		ksort($schools);

		$boards = array();
		foreach ($collect('board_id') as $row) {
			$bid = (int)$row['board_id'];
			if ($bid <= 0) {
				continue;
			}
			$name = trim((string)(isset($row['board_name']) ? $row['board_name'] : ''));
			if ($name === '' || $name === '-') {
				$name = 'Board #' . $bid;
			}
			$boards[$bid] = array('id' => $bid, 'board_name' => $name);
		}
		uasort($boards, function ($a, $b) {
			return strcasecmp($a['board_name'], $b['board_name']);
		});

		$publishers = array();
		foreach ($collect('publisher_id') as $row) {
			$pid = (int)(isset($row['publisher_id']) ? $row['publisher_id'] : 0);
			if ($pid <= 0) {
				continue;
			}
			$name = trim((string)(isset($row['publisher_name']) ? $row['publisher_name'] : ''));
			if ($name === '') {
				$name = 'Publisher #' . $pid;
			}
			$publishers[$pid] = array('id' => $pid, 'name' => $name);
		}
		uasort($publishers, function ($a, $b) {
			return strcasecmp($a['name'], $b['name']);
		});

		$types = array();
		foreach ($collect('uniform_type_id') as $row) {
			$tid = (int)(isset($row['uniform_type_id']) ? $row['uniform_type_id'] : 0);
			if ($tid <= 0) {
				continue;
			}
			$name = trim((string)(isset($row['uniform_type_name']) ? $row['uniform_type_name'] : ''));
			if ($name === '' || $name === '-') {
				$name = 'Type #' . $tid;
			}
			$types[$tid] = array('id' => $tid, 'name' => $name);
		}
		uasort($types, function ($a, $b) {
			return strcasecmp($a['name'], $b['name']);
		});

		$sizes = array();
		foreach ($collect('size') as $row) {
			$sz = trim((string)(isset($row['variation_key']) ? $row['variation_key'] : ''));
			if ($sz === '' || strtolower($sz) === 'default') {
				continue;
			}
			$sizes[strtolower($sz)] = array('id' => 0, 'name' => $sz);
		}
		uasort($sizes, function ($a, $b) {
			return strcasecmp($a['name'], $b['name']);
		});

		$genders = array();
		foreach ($collect('gender') as $row) {
			$graw = strtolower((string)(isset($row['gender_raw']) ? $row['gender_raw'] : (isset($row['gender']) ? $row['gender'] : '')));
			foreach (array_filter(array_map('trim', explode(',', $graw))) as $g) {
				if (in_array($g, array('male', 'female', 'unisex'), TRUE)) {
					$genders[$g] = $g;
				}
			}
		}

		$houses = array();
		foreach ($collect('house_id') as $row) {
			$hids = isset($row['house_ids']) && is_array($row['house_ids']) ? $row['house_ids'] : array();
			foreach ($hids as $hid) {
				$hid = (int)$hid;
				if ($hid <= 0) {
					continue;
				}
				$name = isset($house_map[$hid]) ? $house_map[$hid] : ('House #' . $hid);
				$houses[$hid] = array('id' => $hid, 'name' => $name);
			}
		}
		uasort($houses, function ($a, $b) {
			return strcasecmp($a['name'], $b['name']);
		});

		$tags = array();
		foreach ($collect('uniform_tag') as $row) {
			$tlist = isset($row['uniform_tags']) && is_array($row['uniform_tags']) ? $row['uniform_tags'] : array();
			foreach ($tlist as $t) {
				$t = trim((string)$t);
				if ($t !== '') {
					$tags[$t] = $t;
				}
			}
		}

		$categories = array();
		foreach ($collect('category_id') as $row) {
			$cid = (int)(isset($row['category_id']) ? $row['category_id'] : 0);
			if ($cid <= 0) {
				continue;
			}
			$name = trim((string)(isset($row['category_name']) ? $row['category_name'] : ''));
			if ($name === '') {
				$name = 'Category #' . $cid;
			}
			$categories[$cid] = array('id' => $cid, 'name' => $name);
		}
		uasort($categories, function ($a, $b) {
			return strcasecmp($a['name'], $b['name']);
		});

		$brands = array();
		foreach ($collect('brand_id') as $row) {
			$bid = (int)(isset($row['brand_id']) ? $row['brand_id'] : 0);
			if ($bid <= 0) {
				continue;
			}
			$name = trim((string)(isset($row['brand_name']) ? $row['brand_name'] : ''));
			if ($name === '') {
				$name = 'Brand #' . $bid;
			}
			$brands[$bid] = array('id' => $bid, 'name' => $name);
		}
		uasort($brands, function ($a, $b) {
			return strcasecmp($a['name'], $b['name']);
		});

		$colours = array();
		foreach ($collect('colour_id') as $row) {
			$cid = (int)(isset($row['colour_id']) ? $row['colour_id'] : 0);
			if ($cid <= 0) {
				continue;
			}
			$name = trim((string)(isset($row['colour_name']) ? $row['colour_name'] : ''));
			if ($name === '') {
				$name = 'Colour #' . $cid;
			}
			$colours[$cid] = array('id' => $cid, 'name' => $name);
		}
		uasort($colours, function ($a, $b) {
			return strcasecmp($a['name'], $b['name']);
		});

		$product_types = array();
		foreach ($collect('product_type') as $row) {
			$pt = strtolower((string)(isset($row['product_type']) ? $row['product_type'] : ''));
			if ($pt !== '') {
				$product_types[$pt] = $pt;
			}
		}

		return array(
			'schools' => array_values($schools),
			'boards' => array_values($boards),
			'publishers' => array_values($publishers),
			'uniform_types' => array_values($types),
			'sizes' => array_values($sizes),
			'genders' => array_values($genders),
			'houses' => array_values($houses),
			'uniform_tags' => array_values($tags),
			'categories' => array_values($categories),
			'brands' => array_values($brands),
			'colours' => array_values($colours),
			'product_types' => array_values($product_types)
		);
	}

	/**
	 * AJAX: cascading filter options for stock list / manual adjust.
	 *
	 * @return void
	 */
	public function stock_management_filter_options()
	{
		header('Content-Type: application/json');
		if (!$this->checkFeatureAccess('stock_management')) {
			echo json_encode(array('status' => 'error', 'message' => 'Forbidden'));
			return;
		}
		$scope = strtolower(trim((string)$this->input->get('scope', TRUE)));
		if (!in_array($scope, array('bookset', 'uniform'), TRUE)) {
			$scope = 'bookset';
		}
		$filters = array(
			'school_id' => (int)$this->input->get('school_id', TRUE),
			'board_id' => (int)$this->input->get('board_id', TRUE),
			'publisher_id' => (int)$this->input->get('publisher_id', TRUE),
			'uniform_type_id' => (int)$this->input->get('uniform_type_id', TRUE),
			'gender' => strtolower(trim((string)$this->input->get('gender', TRUE))),
			'size' => trim((string)$this->input->get('size', TRUE)),
			'house_id' => (int)$this->input->get('house_id', TRUE),
			'uniform_tag' => trim((string)$this->input->get('uniform_tag', TRUE)),
			'product_type' => strtolower(trim((string)$this->input->get('product_type', TRUE))),
			'category_id' => (int)$this->input->get('category_id', TRUE),
			'brand_id' => (int)$this->input->get('brand_id', TRUE),
			'colour_id' => (int)$this->input->get('colour_id', TRUE)
		);
		if (!in_array($filters['gender'], array('male', 'female', 'unisex'), TRUE)) {
			$filters['gender'] = '';
		}
		if (!in_array($filters['uniform_tag'], array('regular', 'PT'), TRUE)) {
			$filters['uniform_tag'] = '';
		}

		$bookset_types = array('textbook', 'notebook', 'stationery', 'individual');
		$uniform_types = array('uniform', 'shoe');
		$show_uniform = (bool)($this->checkFeatureAccess('uniforms') || $this->checkFeatureAccess('uniform'));
		$show_shoe = (bool)$this->checkFeatureAccess('shoes');

		$location_id = $this->getMainAdminStockLocationId();
		$all_rows = $this->applyWarehouseStockQtyToCatalogRows($this->buildStockCatalogRows($location_id));
		$scope_rows = array();
		foreach ($all_rows as $row) {
			$pt = strtolower((string)(isset($row['product_type']) ? $row['product_type'] : ''));
			if ($scope === 'uniform') {
				if (!in_array($pt, $uniform_types, TRUE)) {
					continue;
				}
				if ($pt === 'uniform' && !$show_uniform) {
					continue;
				}
				if ($pt === 'shoe' && !$show_shoe) {
					continue;
				}
			} else {
				if (!in_array($pt, $bookset_types, TRUE)) {
					continue;
				}
			}
			$scope_rows[] = $row;
		}

		$opts = $this->buildStockCascadingFilterOptions($scope_rows, $filters);
		echo json_encode(array('status' => 'success', 'options' => $opts));
	}

	/**
	 * Stock Management Dashboard
	 *
	 * @return void
	 */
	public function stock_management()
	{
		if (!$this->checkFeatureAccess('stock_management'))
		{
			$this->session->set_flashdata('error', 'Stock Management feature is not enabled for this vendor.');
			redirect('dashboard');
			return;
		}

		$has_snapshot = $this->db->table_exists('inventory_stock_snapshot');
		$has_movements = $this->db->table_exists('inventory_stock_movements');
		$has_locations = $this->db->table_exists('inventory_locations');
		$low_stock_threshold = (int)$this->input->get('low_stock');
		if ($low_stock_threshold < 0) {
			$low_stock_threshold = 5;
		}

		$data['title'] = 'Stock Management - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['tables_ready'] = ($has_snapshot && $has_movements && $has_locations);
		$data['low_stock_threshold'] = $low_stock_threshold;
		$data['snapshot_rows'] = array();
		$data['movement_rows'] = array();
		$data['totals_by_type'] = array();
		$data['total_qty'] = 0;
		$data['total_skus'] = 0;
		$data['stock_rows'] = array();
		$data['search_q'] = trim((string)$this->input->get('q', TRUE));
		$data['filter_school_id'] = (int)$this->input->get('school_id', TRUE);
		$data['filter_board_id'] = (int)$this->input->get('board_id', TRUE);
		$data['filter_publisher_id'] = (int)$this->input->get('publisher_id', TRUE);
		$data['filter_uniform_type_id'] = (int)$this->input->get('uniform_type_id', TRUE);
		$data['filter_gender'] = strtolower(trim((string)$this->input->get('gender', TRUE)));
		$data['filter_size'] = trim((string)$this->input->get('size', TRUE));
		$data['filter_house_id'] = (int)$this->input->get('house_id', TRUE);
		$data['filter_uniform_tag'] = trim((string)$this->input->get('uniform_tag', TRUE));
		if (!in_array($data['filter_gender'], array('male', 'female', 'unisex'), TRUE)) {
			$data['filter_gender'] = '';
		}
		if (!in_array($data['filter_uniform_tag'], array('regular', 'PT'), TRUE)) {
			$data['filter_uniform_tag'] = '';
		}
		$data['filter_warehouse_id'] = (int)$this->input->get('warehouse_id', TRUE);
		$data['filter_product_type'] = strtolower(trim((string)$this->input->get('product_type', TRUE)));
		$data['stock_filter'] = strtoupper(trim((string)$this->input->get('stock_filter', TRUE))); // ALL / IN / OUT
		if (!in_array($data['stock_filter'], array('IN', 'OUT'), TRUE)) {
			$data['stock_filter'] = 'ALL';
		}
		$allowed_per_page = array(10, 20, 25, 50, 100);
		$data['per_page'] = (int)$this->input->get('per_page', TRUE);
		if (!in_array($data['per_page'], $allowed_per_page, TRUE)) {
			$data['per_page'] = 20;
		}
		$data['current_page'] = (int)$this->input->get('page');
		if ($data['current_page'] < 1) {
			$data['current_page'] = 1;
		}
		$data['total_rows'] = 0;
		$data['total_pages'] = 0;
		$data['schools'] = array();
		if ($this->db->table_exists('erp_schools')) {
			$sq = $this->db->select('id,school_name')->from('erp_schools')
				->where('vendor_id', (int)$this->current_vendor['id']);
			if ($this->db->field_exists('status', 'erp_schools')) {
				$sq->where('status', 'active');
			}
			$data['schools'] = $sq->order_by('school_name', 'ASC')->get()->result_array();
		}
		$data['boards'] = $this->db->table_exists('erp_school_boards') ? $this->db->select('id,board_name')->from('erp_school_boards')->where('vendor_id', (int)$this->current_vendor['id'])->order_by('board_name','ASC')->get()->result_array() : array();
		$data['grades'] = $this->db->table_exists('erp_classes') ? $this->db->select('id,class_name')->from('erp_classes')->where('vendor_id', (int)$this->current_vendor['id'])->order_by('class_name','ASC')->get()->result_array() : array();
		$data['warehouses'] = $this->getActiveWarehousesForVendor();
		$data['prediction_warehouses'] = $data['warehouses'];
		$data['staff_stock_scoped'] = !$this->isVendorOwner();
		$data['staff_warehouse_count'] = count($data['warehouses']);
		if ($data['filter_warehouse_id'] > 0) {
			$wh_ok = false;
			foreach ($data['warehouses'] as $w) {
				if ((int)$w['id'] === (int)$data['filter_warehouse_id']) {
					$wh_ok = true;
					break;
				}
			}
			if (!$wh_ok) {
				$data['filter_warehouse_id'] = 0;
			}
		}
		$data['prediction_grades'] = array();
		if ($this->db->table_exists('erp_textbook_grades')) {
			$gq = $this->db->select('id,name')->from('erp_textbook_grades');
			if ($this->db->field_exists('vendor_id', 'erp_textbook_grades')) {
				$gq->where('vendor_id', (int)$this->current_vendor['id']);
			}
			$data['prediction_grades'] = $gq->order_by('name', 'ASC')->get()->result_array();
		}
		$data['show_bookset_predictions'] = (
			$this->db->table_exists('erp_booksets')
			|| $this->db->table_exists('erp_bookset_packages')
		);

		$data['has_textbook_feature'] = (bool)$this->checkFeatureAccess('textbook');
		$data['has_notebook_feature'] = (bool)$this->checkFeatureAccess('notebooks');
		$data['has_stationery_feature'] = (bool)$this->checkFeatureAccess('stationery');
		$data['has_uniform_feature'] = (bool)(
			$this->checkFeatureAccess('uniforms')
			|| $this->checkFeatureAccess('uniform')
			|| $this->checkFeatureAccess('cloths')
			|| $this->checkFeatureAccess('shoes')
		);
		$data['has_shoe_feature'] = (bool)$this->checkFeatureAccess('shoes');
		$data['show_book_stock_filters'] = ($data['has_textbook_feature'] || $data['has_notebook_feature']);
		$data['show_stationery_stock_filters'] = $data['has_stationery_feature'];
		$data['show_uniform_stock_filters'] = (bool)(
			$this->checkFeatureAccess('uniforms') || $this->checkFeatureAccess('uniform')
		);
		$data['show_shoe_stock_filters'] = $data['has_shoe_feature'];
		$data['show_stock_bookset_tab'] = (
			$data['show_book_stock_filters']
			|| $data['show_stationery_stock_filters']
			|| $this->checkFeatureAccess('bookset')
			|| $this->checkFeatureAccess('booksets')
			|| $this->checkFeatureAccess('individual')
			|| $this->checkFeatureAccess('individual-product')
			|| $this->checkFeatureAccess('individual_product')
			|| $this->checkFeatureAccess('individual-products')
			|| $this->checkFeatureAccess('pos-books')
			|| $this->checkFeatureAccess('pos_books')
		);
		$data['show_stock_uniform_tab'] = ($data['show_uniform_stock_filters'] || $data['show_shoe_stock_filters']);
		// If neither catalog tab matches features, still show Bookset so stock list is usable
		if (empty($data['show_stock_bookset_tab']) && empty($data['show_stock_uniform_tab'])) {
			$data['show_stock_bookset_tab'] = TRUE;
		}

		$stock_scope = strtolower(trim((string)$this->input->get('scope', TRUE)));
		if (!in_array($stock_scope, array('bookset', 'uniform'), TRUE)) {
			$stock_scope = '';
		}
		if ($stock_scope === 'bookset' && empty($data['show_stock_bookset_tab'])) {
			$stock_scope = '';
		}
		if ($stock_scope === 'uniform' && empty($data['show_stock_uniform_tab'])) {
			$stock_scope = '';
		}
		if ($stock_scope === '') {
			if (!empty($data['show_stock_bookset_tab'])) {
				$stock_scope = 'bookset';
			} elseif (!empty($data['show_stock_uniform_tab'])) {
				$stock_scope = 'uniform';
			} else {
				$stock_scope = 'bookset';
			}
		}
		$data['stock_scope'] = $stock_scope;

		$bookset_types = array('textbook', 'notebook', 'stationery', 'individual');
		$uniform_types = array('uniform', 'shoe');
		$allowed_product_types = ($stock_scope === 'uniform') ? $uniform_types : $bookset_types;
		if (!in_array($data['filter_product_type'], $allowed_product_types, TRUE)) {
			$data['filter_product_type'] = '';
		}
		// Scope-irrelevant filters must not leak across tabs
		if ($stock_scope === 'uniform') {
			$data['filter_publisher_id'] = 0;
		} else {
			$data['filter_school_id'] = 0;
			$data['filter_uniform_type_id'] = 0;
			$data['filter_gender'] = '';
			$data['filter_size'] = '';
			$data['filter_house_id'] = 0;
			$data['filter_uniform_tag'] = '';
		}

		$data['textbook_publishers'] = array();
		$data['textbook_grades'] = array();
		$data['textbook_ages'] = array();
		$data['stationery_categories'] = array();
		$data['stationery_brands'] = array();
		$data['stationery_colours'] = array();
		$data['stock_uniform_types'] = array();
		$data['stock_sizes'] = array();
		$data['stock_houses'] = array();
		$data['stock_genders'] = array('male', 'female', 'unisex');
		$data['stock_uniform_tags'] = array('regular', 'PT');
		$data['textbook_publishers'] = array();
		$data['textbook_grades'] = array();
		$data['textbook_ages'] = array();
		$data['stationery_categories'] = array();
		$data['stationery_brands'] = array();
		$data['stationery_colours'] = array();

		if ($data['show_book_stock_filters'] && $this->db->table_exists('erp_textbook_grades')) {
			$data['textbook_grades'] = $this->db->select('id,name')->from('erp_textbook_grades')->where('vendor_id', (int)$this->current_vendor['id'])->where('status', 'active')->order_by('name', 'ASC')->get()->result_array();
		}
		if ($data['show_book_stock_filters'] && $this->db->table_exists('erp_textbook_ages')) {
			$data['textbook_ages'] = $this->db->select('id,name')->from('erp_textbook_ages')->where('vendor_id', (int)$this->current_vendor['id'])->where('status', 'active')->order_by('name', 'ASC')->get()->result_array();
		}

		if ($data['tables_ready'])
		{
			// Always all-warehouse totals + per-warehouse breakdown (no list warehouse filter).
			// Staff sessions are already limited to assigned warehouses/stalls.
			$data['filter_warehouse_id'] = 0;
			$filtered_rows = array();
			if (!empty($data['staff_stock_scoped']) && empty($data['warehouses'])) {
				$data['stock_rows'] = array();
				$data['total_rows'] = 0;
				$data['total_pages'] = 0;
			} else {
			$location_id = $this->getMainAdminStockLocationId();
			$all_stock_rows = $this->applyWarehouseStockQtyToCatalogRows($this->buildStockCatalogRows($location_id));
			$scope_rows = array();
			foreach ($all_stock_rows as $row) {
				$row_ptype = strtolower((string)(isset($row['product_type']) ? $row['product_type'] : ''));
				if ($stock_scope === 'uniform') {
					if (!in_array($row_ptype, $uniform_types, TRUE)) {
						continue;
					}
					if ($row_ptype === 'uniform' && empty($data['show_uniform_stock_filters'])) {
						continue;
					}
					if ($row_ptype === 'shoe' && empty($data['show_shoe_stock_filters'])) {
						continue;
					}
				} else {
					if (!in_array($row_ptype, $bookset_types, TRUE)) {
						continue;
					}
				}
				$scope_rows[] = $row;
			}

			$active_filters = array(
				'school_id' => (int)$data['filter_school_id'],
				'board_id' => (int)$data['filter_board_id'],
				'publisher_id' => (int)$data['filter_publisher_id'],
				'uniform_type_id' => (int)$data['filter_uniform_type_id'],
				'gender' => (string)$data['filter_gender'],
				'size' => (string)$data['filter_size'],
				'house_id' => (int)$data['filter_house_id'],
				'uniform_tag' => (string)$data['filter_uniform_tag'],
				'product_type' => (string)$data['filter_product_type']
			);
			$cascade = $this->buildStockCascadingFilterOptions($scope_rows, $active_filters);
			if ($stock_scope === 'uniform') {
				$data['schools'] = $cascade['schools'];
				$data['boards'] = $cascade['boards'];
				$data['stock_uniform_types'] = $cascade['uniform_types'];
				$data['stock_sizes'] = $cascade['sizes'];
				$data['stock_houses'] = $cascade['houses'];
				$data['stock_genders'] = !empty($cascade['genders']) ? $cascade['genders'] : array('male', 'female', 'unisex');
				$data['stock_uniform_tags'] = !empty($cascade['uniform_tags']) ? $cascade['uniform_tags'] : array('regular', 'PT');
			} else {
				$data['boards'] = $cascade['boards'];
				$data['textbook_publishers'] = $cascade['publishers'];
				$data['stationery_categories'] = $cascade['categories'];
				$data['stationery_brands'] = $cascade['brands'];
				$data['stationery_colours'] = $cascade['colours'];
			}

			foreach ($scope_rows as $row)
			{
				$row_ptype = strtolower((string)(isset($row['product_type']) ? $row['product_type'] : ''));
				if (!$this->stockRowMatchesActiveFilters($row, $active_filters)) {
					continue;
				}
				if ($data['stock_filter'] === 'IN' && (float)$row['qty_available'] <= 0) {
					continue;
				}
				if ($data['stock_filter'] === 'OUT' && (float)$row['qty_available'] > 0) {
					continue;
				}
				if ($data['search_q'] !== '') {
					$haystack = strtolower(
						(string)$row['product_name'] . ' ' .
						(string)$row['uniform_type_name'] . ' ' .
						(string)$row['variation_key'] . ' ' .
						(string)$row['gender'] . ' ' .
						(string)$row['school_name'] . ' ' .
						(string)$row['branch_name'] . ' ' .
						(string)$row['board_name'] . ' ' .
						(string)$row['grade_name'] . ' ' .
						(string)(isset($row['publisher_name']) ? $row['publisher_name'] : '') . ' ' .
						(string)(isset($row['category_name']) ? $row['category_name'] : '') . ' ' .
						(string)(isset($row['brand_name']) ? $row['brand_name'] : '') . ' ' .
						(string)(isset($row['colour_name']) ? $row['colour_name'] : '') . ' ' .
						(string)(isset($row['sku']) ? $row['sku'] : '') . ' ' .
						(string)(isset($row['isbn']) ? $row['isbn'] : '') . ' ' .
						(string)$row['item_ref_id'] . ' ' .
						(string)$row['item_type'] . ' ' .
						(string)(isset($row['product_type']) ? $row['product_type'] : '')
					);
					$terms = array_filter(explode(' ', strtolower($data['search_q'])));
					$matches_all = true;
					foreach ($terms as $term) {
						if (strpos($haystack, $term) === FALSE) {
							$matches_all = false;
							break;
						}
					}
					if (!$matches_all) {
						continue;
					}
				}
				$filtered_rows[] = $row;
			}
			$data['total_rows'] = count($filtered_rows);
			$data['total_pages'] = (int)ceil($data['total_rows'] / $data['per_page']);
			$offset = ($data['current_page'] - 1) * $data['per_page'];
			$data['stock_rows'] = array_slice($filtered_rows, $offset, $data['per_page']);
			}

			$data['snapshot_rows'] = $this->db
				->select('s.id, s.location_id, s.item_type, s.item_ref_id, s.variation_key, s.school_id, s.branch_id, s.qty_available, s.updated_at, l.name AS location_name')
				->from('inventory_stock_snapshot s')
				->join('inventory_locations l', 'l.id = s.location_id', 'left')
				->order_by('s.updated_at', 'DESC')
				->limit(200)
				->get()
				->result_array();

			$data['movement_rows'] = $this->db
				->select('id, movement_type, external_ref, order_id, order_item_id, location_id, item_type, item_ref_id, variation_key, qty_delta, qty_before, qty_after, actor_type, actor_id, remarks, created_at')
				->from('inventory_stock_movements')
				->order_by('id', 'DESC')
				->limit(300)
				->get()
				->result_array();

			$data['totals_by_type'] = $this->db
				->select('item_type, SUM(qty_available) AS total_qty, COUNT(*) AS total_rows')
				->from('inventory_stock_snapshot')
				->group_by('item_type')
				->order_by('item_type', 'ASC')
				->get()
				->result_array();

			foreach ($data['snapshot_rows'] as $row)
			{
				$data['total_qty'] += (float)$row['qty_available'];
			}
			$data['total_skus'] = count($data['snapshot_rows']);
		}

		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => 'Stock Management', 'active' => true)
		);

		$data['content'] = $this->load->view('vendor/products/stock_management', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	public function stock_management_update()
	{
		if (!$this->checkFeatureAccess('stock_management'))
		{
			redirect('dashboard');
			return;
		}

		$data['title'] = 'Manual Stock Adjust - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['schools'] = $this->db->table_exists('erp_schools') ? $this->db->select('id,school_name')->from('erp_schools')->where('vendor_id', (int)$this->current_vendor['id'])->order_by('school_name','ASC')->get()->result_array() : array();
		$data['boards'] = $this->db->table_exists('erp_school_boards') ? $this->db->select('id,board_name')->from('erp_school_boards')->where('vendor_id', (int)$this->current_vendor['id'])->order_by('board_name','ASC')->get()->result_array() : array();
		$data['warehouses'] = $this->getActiveWarehousesForVendor();
		$data['staff_stock_scoped'] = !$this->isVendorOwner();
		$data['selected_warehouse_id'] = (int)$this->input->get('warehouse_id', TRUE);
		if ($data['selected_warehouse_id'] > 0) {
			$wh_ok = false;
			foreach ($data['warehouses'] as $w) {
				if ((int)$w['id'] === (int)$data['selected_warehouse_id']) {
					$wh_ok = true;
					break;
				}
			}
			if (!$wh_ok) {
				$data['selected_warehouse_id'] = 0;
			}
		}
		if ($data['selected_warehouse_id'] <= 0 && count($data['warehouses']) === 1) {
			$data['selected_warehouse_id'] = (int)$data['warehouses'][0]['id'];
		}

		$data['has_textbook_feature'] = (bool)$this->checkFeatureAccess('textbook');
		$data['has_notebook_feature'] = (bool)$this->checkFeatureAccess('notebooks');
		$data['has_stationery_feature'] = (bool)$this->checkFeatureAccess('stationery');
		$data['has_uniform_feature'] = (bool)(
			$this->checkFeatureAccess('uniforms')
			|| $this->checkFeatureAccess('uniform')
			|| $this->checkFeatureAccess('cloths')
			|| $this->checkFeatureAccess('shoes')
		);
		$data['has_shoe_feature'] = (bool)$this->checkFeatureAccess('shoes');
		$data['show_book_stock_filters'] = ($data['has_textbook_feature'] || $data['has_notebook_feature']);
		$data['show_stationery_stock_filters'] = $data['has_stationery_feature'];
		$data['show_uniform_stock_filters'] = (bool)(
			$this->checkFeatureAccess('uniforms') || $this->checkFeatureAccess('uniform')
		);
		$data['show_shoe_stock_filters'] = $data['has_shoe_feature'];
		$data['show_stock_bookset_tab'] = (
			$data['show_book_stock_filters']
			|| $data['show_stationery_stock_filters']
			|| $this->checkFeatureAccess('bookset')
			|| $this->checkFeatureAccess('booksets')
			|| $this->checkFeatureAccess('individual')
			|| $this->checkFeatureAccess('individual-product')
			|| $this->checkFeatureAccess('individual_product')
			|| $this->checkFeatureAccess('individual-products')
			|| $this->checkFeatureAccess('pos-books')
			|| $this->checkFeatureAccess('pos_books')
		);
		$data['show_stock_uniform_tab'] = ($data['show_uniform_stock_filters'] || $data['show_shoe_stock_filters']);
		if (empty($data['show_stock_bookset_tab']) && empty($data['show_stock_uniform_tab'])) {
			$data['show_stock_bookset_tab'] = TRUE;
		}

		$stock_scope = strtolower(trim((string)$this->input->get('scope', TRUE)));
		if (!in_array($stock_scope, array('bookset', 'uniform'), TRUE)) {
			$stock_scope = '';
		}
		if ($stock_scope === 'bookset' && empty($data['show_stock_bookset_tab'])) {
			$stock_scope = '';
		}
		if ($stock_scope === 'uniform' && empty($data['show_stock_uniform_tab'])) {
			$stock_scope = '';
		}
		if ($stock_scope === '') {
			if (!empty($data['show_stock_bookset_tab'])) {
				$stock_scope = 'bookset';
			} elseif (!empty($data['show_stock_uniform_tab'])) {
				$stock_scope = 'uniform';
			} else {
				$stock_scope = 'bookset';
			}
		}
		$data['stock_scope'] = $stock_scope;
		$data['has_uniform_feature'] = ($stock_scope === 'uniform');

		$data['textbook_publishers'] = array();
		$data['textbook_grades'] = array();
		$data['textbook_ages'] = array();
		$data['stationery_categories'] = array();
		$data['stationery_brands'] = array();
		$data['stationery_colours'] = array();
		$data['stock_uniform_types'] = array();
		$data['stock_sizes'] = array();
		$data['stock_houses'] = array();
		$data['stock_genders'] = array('male', 'female', 'unisex');
		$data['stock_uniform_tags'] = array('regular', 'PT');

		if ($data['show_book_stock_filters'] && $this->db->table_exists('erp_textbook_grades')) {
			$data['textbook_grades'] = $this->db->select('id,name')->from('erp_textbook_grades')->where('vendor_id', (int)$this->current_vendor['id'])->where('status', 'active')->order_by('name', 'ASC')->get()->result_array();
		}
		if ($data['show_book_stock_filters'] && $this->db->table_exists('erp_textbook_ages')) {
			$data['textbook_ages'] = $this->db->select('id,name')->from('erp_textbook_ages')->where('vendor_id', (int)$this->current_vendor['id'])->where('status', 'active')->order_by('name', 'ASC')->get()->result_array();
		}

		// Cascading dropdowns from catalog (same rules as stock list)
		$bookset_types = array('textbook', 'notebook', 'stationery', 'individual');
		$uniform_types_list = array('uniform', 'shoe');
		$location_id = $this->getMainAdminStockLocationId();
		$all_stock_rows = $this->applyWarehouseStockQtyToCatalogRows($this->buildStockCatalogRows($location_id));
		$scope_rows = array();
		foreach ($all_stock_rows as $row) {
			$pt = strtolower((string)(isset($row['product_type']) ? $row['product_type'] : ''));
			if ($stock_scope === 'uniform') {
				if (!in_array($pt, $uniform_types_list, TRUE)) {
					continue;
				}
				if ($pt === 'uniform' && empty($data['show_uniform_stock_filters'])) {
					continue;
				}
				if ($pt === 'shoe' && empty($data['show_shoe_stock_filters'])) {
					continue;
				}
			} else {
				if (!in_array($pt, $bookset_types, TRUE)) {
					continue;
				}
			}
			$scope_rows[] = $row;
		}
		$cascade = $this->buildStockCascadingFilterOptions($scope_rows, array());
		if ($stock_scope === 'uniform') {
			$data['schools'] = $cascade['schools'];
			$data['boards'] = $cascade['boards'];
			$data['stock_uniform_types'] = $cascade['uniform_types'];
			$data['stock_sizes'] = $cascade['sizes'];
			$data['stock_houses'] = $cascade['houses'];
			$data['stock_genders'] = !empty($cascade['genders']) ? $cascade['genders'] : array('male', 'female', 'unisex');
			$data['stock_uniform_tags'] = !empty($cascade['uniform_tags']) ? $cascade['uniform_tags'] : array('regular', 'PT');
		} else {
			$data['boards'] = $cascade['boards'];
			$data['textbook_publishers'] = $cascade['publishers'];
			$data['stationery_categories'] = $cascade['categories'];
			$data['stationery_brands'] = $cascade['brands'];
			$data['stationery_colours'] = $cascade['colours'];
		}

		$prefill_item = null;
		$item_type = trim((string)$this->input->get('item_type', TRUE));
		$item_ref_id = (int)$this->input->get('item_ref_id', TRUE);
		if ($item_type !== '' && $item_ref_id > 0) {
			$prefill_item = array(
				'item_type' => $item_type,
				'item_ref_id' => $item_ref_id,
				'variation_key' => trim((string)$this->input->get('variation_key', TRUE)) ?: 'default',
				'school_id' => (int)$this->input->get('school_id', TRUE),
				'branch_id' => (int)$this->input->get('branch_id', TRUE),
				'product_name' => trim((string)$this->input->get('product_name', TRUE)),
				'uniform_type_name' => trim((string)$this->input->get('uniform_type', TRUE)),
				'school_name' => trim((string)$this->input->get('school', TRUE)),
				'branch_name' => trim((string)$this->input->get('branch', TRUE)),
				'board_name' => trim((string)$this->input->get('board', TRUE)),
				'grade_name' => trim((string)$this->input->get('grade', TRUE)),
				'qty_available' => (float)$this->input->get('current_qty', TRUE),
				'operation' => 'add',
				'qty' => '',
				'remarks' => ''
			);
		}
		$data['prefill_item'] = $prefill_item;

		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => 'Stock Management', 'url' => base_url('products/stock_management')),
			array('label' => 'Manual Stock Adjust', 'active' => true)
		);

		$data['content'] = $this->load->view('vendor/products/stock_management_update', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}


	public function stock_management_export()
	{
		if (!$this->checkFeatureAccess('stock_management')) {
			show_error('Forbidden', 403);
			return;
		}
		if (!$this->db->table_exists('inventory_stock_snapshot') || !$this->db->table_exists('inventory_stock_movements') || !$this->db->table_exists('inventory_locations')) {
			show_error('Stock tables are not ready.', 500);
			return;
		}

		$scope = strtolower(trim((string)$this->input->get('scope', TRUE)));
		if (!in_array($scope, array('bookset', 'uniform'), TRUE)) {
			// Infer from features when old links omit scope.
			$has_bookset = $this->db->table_exists('erp_booksets')
				|| $this->checkFeatureAccess('textbook')
				|| $this->checkFeatureAccess('notebooks')
				|| $this->checkFeatureAccess('stationery');
			$has_uniform = $this->checkFeatureAccess('uniforms')
				|| $this->checkFeatureAccess('uniform')
				|| $this->checkFeatureAccess('shoes');
			if ($has_uniform && !$has_bookset) {
				$scope = 'uniform';
			} else {
				$scope = 'bookset';
			}
		}

		$search_q = trim((string)$this->input->get('q', TRUE));
		$filter_school_id = (int)$this->input->get('school_id', TRUE);
		$filter_board_id = (int)$this->input->get('board_id', TRUE);
		$filter_publisher_id = (int)$this->input->get('publisher_id', TRUE);
		$filter_uniform_type_id = (int)$this->input->get('uniform_type_id', TRUE);
		$filter_gender = strtolower(trim((string)$this->input->get('gender', TRUE)));
		$filter_size = trim((string)$this->input->get('size', TRUE));
		$filter_house_id = (int)$this->input->get('house_id', TRUE);
		$filter_uniform_tag = trim((string)$this->input->get('uniform_tag', TRUE));
		if (!in_array($filter_gender, array('male', 'female', 'unisex'), TRUE)) {
			$filter_gender = '';
		}
		if (!in_array($filter_uniform_tag, array('regular', 'PT'), TRUE)) {
			$filter_uniform_tag = '';
		}
		$filter_product_type = strtolower(trim((string)$this->input->get('product_type', TRUE)));
		$stock_filter = strtoupper(trim((string)$this->input->get('stock_filter', TRUE)));
		if (!in_array($stock_filter, array('IN', 'OUT'), TRUE)) {
			$stock_filter = 'ALL';
		}
		$show_uniform = (bool)($this->checkFeatureAccess('uniforms') || $this->checkFeatureAccess('uniform'));
		$show_shoe = (bool)$this->checkFeatureAccess('shoes');
		$book_types = array('textbook', 'notebook', 'stationery', 'individual');
		$uniform_types = array('uniform', 'shoe');

		// Always export all-warehouse totals + per-warehouse breakdown (same as list UI).
		$rows = $this->applyWarehouseStockQtyToCatalogRows($this->buildStockCatalogRows($this->getMainAdminStockLocationId()));
		$warehouses = $this->getActiveWarehousesForVendor();
		$warehouse_cols = array();
		foreach ($warehouses as $w) {
			$wid = (int)$w['id'];
			if ($wid <= 0) {
				continue;
			}
			$wname = trim((string)$w['name']);
			if ($wname === '') {
				$wname = 'Warehouse #' . $wid;
			}
			$warehouse_cols[$wid] = $wname;
		}

		$filtered = array();
		foreach ($rows as $row) {
			$row_ptype = strtolower((string)(isset($row['product_type']) ? $row['product_type'] : ''));
			if ($scope === 'bookset') {
				if (!in_array($row_ptype, $book_types, TRUE)) {
					continue;
				}
			} else {
				if (!in_array($row_ptype, $uniform_types, TRUE)) {
					continue;
				}
				if ($row_ptype === 'uniform' && !$show_uniform) {
					continue;
				}
				if ($row_ptype === 'shoe' && !$show_shoe) {
					continue;
				}
			}
			if ($filter_product_type !== '' && $row_ptype !== $filter_product_type) {
				continue;
			}
			if ($stock_filter === 'IN' && (float)$row['qty_available'] <= 0) {
				continue;
			}
			if ($stock_filter === 'OUT' && (float)$row['qty_available'] > 0) {
				continue;
			}
			if ($filter_school_id > 0 && (int)$row['school_id'] !== $filter_school_id) {
				continue;
			}
			if ($filter_board_id > 0 && (int)$row['board_id'] !== $filter_board_id) {
				continue;
			}
			if ($filter_publisher_id > 0 && (int)(isset($row['publisher_id']) ? $row['publisher_id'] : 0) !== $filter_publisher_id) {
				continue;
			}
			if ($filter_uniform_type_id > 0 && (int)(isset($row['uniform_type_id']) ? $row['uniform_type_id'] : 0) !== $filter_uniform_type_id) {
				continue;
			}
			if ($filter_gender !== '') {
				$graw = strtolower((string)(isset($row['gender_raw']) ? $row['gender_raw'] : (isset($row['gender']) ? $row['gender'] : '')));
				$gparts = array_filter(array_map('trim', explode(',', $graw)));
				if (!in_array($filter_gender, $gparts, TRUE)) {
					continue;
				}
			}
			if ($filter_size !== '') {
				$vkey = trim((string)(isset($row['variation_key']) ? $row['variation_key'] : ''));
				if (strcasecmp($vkey, $filter_size) !== 0) {
					continue;
				}
			}
			if ($filter_house_id > 0) {
				$hids = isset($row['house_ids']) && is_array($row['house_ids']) ? $row['house_ids'] : array();
				if (!in_array($filter_house_id, $hids, TRUE)) {
					continue;
				}
			}
			if ($filter_uniform_tag !== '') {
				$tags = isset($row['uniform_tags']) && is_array($row['uniform_tags']) ? $row['uniform_tags'] : array();
				if (!in_array($filter_uniform_tag, $tags, TRUE)) {
					continue;
				}
			}
			if ($search_q !== '') {
				$haystack = strtolower(
					(string)$row['product_name'] . ' ' .
					(string)$row['uniform_type_name'] . ' ' .
					(string)$row['variation_key'] . ' ' .
					(string)$row['gender'] . ' ' .
					(string)$row['school_name'] . ' ' .
					(string)$row['branch_name'] . ' ' .
					(string)$row['board_name'] . ' ' .
					(string)$row['grade_name'] . ' ' .
					(string)(isset($row['publisher_name']) ? $row['publisher_name'] : '') . ' ' .
					(string)(isset($row['category_name']) ? $row['category_name'] : '') . ' ' .
					(string)(isset($row['brand_name']) ? $row['brand_name'] : '') . ' ' .
					(string)(isset($row['colour_name']) ? $row['colour_name'] : '') . ' ' .
					(string)(isset($row['sku']) ? $row['sku'] : '') . ' ' .
					(string)(isset($row['isbn']) ? $row['isbn'] : '') . ' ' .
					(string)$row['item_ref_id'] . ' ' .
					(string)$row['item_type'] . ' ' .
					$row_ptype
				);
				$terms = array_filter(explode(' ', strtolower($search_q)));
				$matches_all = true;
				foreach ($terms as $term) {
					if (strpos($haystack, $term) === FALSE) {
						$matches_all = false;
						break;
					}
				}
				if (!$matches_all) {
					continue;
				}
			}
			$filtered[] = $row;
		}
		$rows = $filtered;

		$filename = ($scope === 'uniform' ? 'stock_uniform_' : 'stock_bookset_') . date('Ymd_His') . '.csv';
		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename=' . $filename);

		$out = fopen('php://output', 'w');
		if ($scope === 'uniform') {
			$header = array(
				'Product Name',
				'Product Type',
				'Uniform Type',
				'Size',
				'Gender',
				'School',
				'Board',
				'Grade / Class'
			);
		} else {
			$header = array(
				'Product Name',
				'Product Type',
				'Publisher / Brand',
				'Category',
				'Board',
				'Grade',
				'Variant'
			);
		}
		foreach ($warehouse_cols as $wname) {
			$header[] = 'WH: ' . $wname;
		}
		$header[] = 'Total Stock';
		$header[] = 'Last Update';
		$header[] = 'Item Type';
		$header[] = 'Item Ref ID';
		$header[] = 'Variation Key';
		if ($scope === 'uniform') {
			$header[] = 'School ID';
			$header[] = 'Branch ID';
		}
		fputcsv($out, $header);

		foreach ($rows as $row) {
			$school_name = isset($row['school_name']) ? (string)$row['school_name'] : '-';
			$branch_name = isset($row['branch_name']) ? (string)$row['branch_name'] : '';
			$school_with_branch = $school_name;
			if ($branch_name !== '') {
				$school_with_branch .= ' (' . $branch_name . ')';
			}
			$last_update = !empty($row['last_stock_update']) ? date('d-m-Y h:i:s A', strtotime($row['last_stock_update'])) : 'Never';

			$qty_by_wh = array();
			if (!empty($row['warehouse_breakdown']) && is_array($row['warehouse_breakdown'])) {
				foreach ($row['warehouse_breakdown'] as $wh) {
					$wid = isset($wh['warehouse_id']) ? (int)$wh['warehouse_id'] : 0;
					if ($wid > 0) {
						$qty_by_wh[$wid] = (int)round((float)(isset($wh['qty_available']) ? $wh['qty_available'] : 0));
					}
				}
			}

			$publisher_brand = '';
			if (!empty($row['publisher_name'])) {
				$publisher_brand = (string)$row['publisher_name'];
			}
			if (!empty($row['brand_name']) && (string)$row['brand_name'] !== $publisher_brand) {
				$publisher_brand = $publisher_brand !== ''
					? ($publisher_brand . ' / ' . (string)$row['brand_name'])
					: (string)$row['brand_name'];
			}
			if ($publisher_brand === '') {
				$publisher_brand = '-';
			}

			if ($scope === 'uniform') {
				$line = array(
					isset($row['product_name']) ? $row['product_name'] : '',
					isset($row['product_type']) ? $row['product_type'] : (isset($row['item_type']) ? $row['item_type'] : ''),
					isset($row['uniform_type_name']) ? $row['uniform_type_name'] : '-',
					isset($row['variation_key']) ? $row['variation_key'] : '-',
					isset($row['gender']) ? $row['gender'] : '-',
					$school_with_branch,
					isset($row['board_name']) ? $row['board_name'] : '-',
					isset($row['grade_name']) ? $row['grade_name'] : '-'
				);
			} else {
				$line = array(
					isset($row['product_name']) ? $row['product_name'] : '',
					isset($row['product_type']) ? $row['product_type'] : (isset($row['item_type']) ? $row['item_type'] : ''),
					$publisher_brand,
					!empty($row['category_name']) ? (string)$row['category_name'] : '-',
					isset($row['board_name']) ? $row['board_name'] : '-',
					isset($row['grade_name']) ? $row['grade_name'] : '-',
					isset($row['variation_key']) ? $row['variation_key'] : 'default'
				);
			}
			foreach ($warehouse_cols as $wid => $wname) {
				$line[] = isset($qty_by_wh[$wid]) ? $qty_by_wh[$wid] : 0;
			}
			$line[] = (int)round((float)(isset($row['qty_available']) ? $row['qty_available'] : 0));
			$line[] = $last_update;
			$line[] = isset($row['item_type']) ? $row['item_type'] : '';
			$line[] = isset($row['item_ref_id']) ? (int)$row['item_ref_id'] : 0;
			$line[] = isset($row['variation_key']) ? $row['variation_key'] : 'default';
			if ($scope === 'uniform') {
				$line[] = isset($row['school_id']) ? (int)$row['school_id'] : 0;
				$line[] = isset($row['branch_id']) ? (int)$row['branch_id'] : 0;
			}
			fputcsv($out, $line);
		}
		fclose($out);
		exit;
	}

	public function stock_management_import()
	{
		if (!$this->checkFeatureAccess('stock_management')) {
			redirect('dashboard');
			return;
		}

		$data['title'] = 'Stock Import - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['import_preview'] = NULL;
		$data['import_results'] = NULL;
		$data['preview_submit_url'] = base_url('products/stock_management/import');
		$data['tables_ready'] = ($this->db->table_exists('inventory_stock_snapshot') && $this->db->table_exists('inventory_stock_movements') && $this->db->table_exists('inventory_locations'));
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => 'Stock Management', 'url' => base_url('products/stock_management')),
			array('label' => 'Stock Import', 'active' => true)
		);

		$data['has_textbook_feature'] = (bool)$this->checkFeatureAccess('textbook');
		$data['has_notebook_feature'] = (bool)$this->checkFeatureAccess('notebooks');
		$data['has_stationery_feature'] = (bool)$this->checkFeatureAccess('stationery');
		$data['warehouses'] = $this->getActiveWarehousesForVendor();
		$data['staff_stock_scoped'] = !$this->isVendorOwner();
		$data['selected_warehouse_id'] = (int)$this->input->post('warehouse_id', TRUE);
		if ($data['selected_warehouse_id'] <= 0) {
			$data['selected_warehouse_id'] = (int)$this->input->get('warehouse_id', TRUE);
		}
		if ($data['selected_warehouse_id'] > 0) {
			$wh_ok = false;
			foreach ($data['warehouses'] as $w) {
				if ((int)$w['id'] === (int)$data['selected_warehouse_id']) {
					$wh_ok = true;
					break;
				}
			}
			if (!$wh_ok) {
				$data['selected_warehouse_id'] = 0;
			}
		}
		if ($data['selected_warehouse_id'] <= 0 && count($data['warehouses']) === 1) {
			$data['selected_warehouse_id'] = (int)$data['warehouses'][0]['id'];
		}

		if ($data['tables_ready'] && strtoupper((string)$this->input->method()) === 'POST') {
			$wh = $this->resolveVendorWarehouseLocation((int)$this->input->post('warehouse_id', TRUE));
			$data['selected_warehouse_id'] = (int)$wh['warehouse_id'];
			$import_action = strtolower(trim((string)$this->input->post('import_action')));

			if ((int)$wh['location_id'] <= 0) {
				$this->session->set_flashdata('error', 'Please select a warehouse to import stock into.');
			} elseif ($import_action === 'confirm') {
				$submitted_rows = $this->input->post('rows');
				if (!is_array($submitted_rows) || empty($submitted_rows)) {
					$this->session->set_flashdata('error', 'No rows selected for stock import.');
				} else {
					$data['import_results'] = $this->commitStockImportPreviewRows(
						$submitted_rows,
						(int)$wh['location_id'],
						(string)$wh['warehouse_name']
					);
					$summary = $data['import_results'];
					if (!empty($summary['error'])) {
						$this->session->set_flashdata('error', $summary['error']);
					} else {
						$this->session->set_flashdata(
							'success',
							'Stock import finished for ' . $wh['warehouse_name'] . '. Opening: ' . (int)$summary['opening'] .
							', Updated: ' . (int)$summary['updated'] .
							', Skipped: ' . (int)$summary['skipped'] .
							', Failed: ' . (int)$summary['failed']
						);
					}
				}
			} elseif (empty($_FILES['import_file']['name'])) {
				$this->session->set_flashdata('error', 'Please choose an Excel file (.xlsx) to preview.');
			} else {
				$file = $_FILES['import_file'];
				$ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
				if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
					$this->session->set_flashdata('error', 'Invalid upload.');
				} elseif ($ext !== 'xlsx') {
					$this->session->set_flashdata('error', 'Only Excel (.xlsx) files are supported. Download the template.');
				} else {
					try {
						$data['import_preview'] = $this->buildStockImportPreview(
							$file['tmp_name'],
							(int)$wh['location_id'],
							(string)$wh['warehouse_name']
						);
					} catch (Exception $e) {
						$this->session->set_flashdata('error', $e->getMessage());
					}
				}
			}
		}

		$data['content'] = $this->load->view('vendor/products/stock_management_import', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	public function stock_management_import_template()
	{
		if (!$this->checkFeatureAccess('stock_management')) {
			show_error('Forbidden', 403);
			return;
		}
		if (!$this->db->table_exists('inventory_stock_snapshot') || !$this->db->table_exists('inventory_stock_movements') || !$this->db->table_exists('inventory_locations')) {
			show_error('Stock tables are not ready.', 500);
			return;
		}

		$wh = $this->resolveVendorWarehouseLocation((int)$this->input->get('warehouse_id', TRUE));
		if ((int)$wh['location_id'] <= 0) {
			$this->session->set_flashdata('error', 'Select a warehouse before downloading the template.');
			redirect('products/stock_management/import');
			return;
		}

		$this->load->model('Stock_import_model');
		$features = array(
			'has_textbook' => (bool)$this->checkFeatureAccess('textbook'),
			'has_notebook' => (bool)$this->checkFeatureAccess('notebooks'),
			'has_stationery' => (bool)$this->checkFeatureAccess('stationery')
		);
		try {
			// system_count = stock at the selected warehouse only
			$catalog_rows = $this->buildStockCatalogRows((int)$wh['location_id']);
			$spreadsheet = $this->Stock_import_model->buildTemplate((int)$this->current_vendor['id'], $features, $catalog_rows);
			$safe_name = preg_replace('/[^a-zA-Z0-9_-]+/', '_', $wh['warehouse_name']);
			$this->Stock_import_model->streamSpreadsheet($spreadsheet, 'stock_import_' . $safe_name . '.xlsx');
		} catch (Exception $e) {
			$this->session->set_flashdata('error', 'Unable to generate template: ' . $e->getMessage());
			redirect('products/stock_management/import');
		}
	}

	/**
	 * Build dry-run preview for stock Excel upload.
	 */
	private function buildStockImportPreview($tmp_path, $location_id, $warehouse_name = '')
	{
		$this->load->model('Stock_import_model');
		$location_id = (int) $location_id;
		$catalog_rows = $this->buildStockCatalogRows($location_id);
		$resolver = function ($matched) use ($location_id) {
			$item_type = (string) $matched['item_type'];
			$item_ref_id = (int) $matched['item_ref_id'];
			$variation_key = !empty($matched['variation_key']) ? (string) $matched['variation_key'] : 'default';
			$school_id = isset($matched['school_id']) ? (int) $matched['school_id'] : 0;
			$branch_id = isset($matched['branch_id']) ? (int) $matched['branch_id'] : 0;
			return array(
				'before_qty' => $this->getSnapshotQtyAtLocation($location_id, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id),
				'has_history' => $this->stockLocationHasHistory($location_id, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id),
			);
		};
		$resolver = $resolver->bindTo($this, $this);
		return $this->Stock_import_model->previewImport(
			$tmp_path,
			$catalog_rows,
			$resolver,
			(string) $warehouse_name
		);
	}

	/**
	 * Whether movements already exist for this stock key at a warehouse location.
	 */
	private function stockLocationHasHistory($location_id, $item_type, $item_ref_id, $variation_key, $school_id = 0, $branch_id = 0)
	{
		$location_id = (int) $location_id;
		$item_ref_id = (int) $item_ref_id;
		$school_id = (int) $school_id > 0 ? (int) $school_id : 0;
		$branch_id = (int) $branch_id > 0 ? (int) $branch_id : 0;
		if ($variation_key === '') {
			$variation_key = 'default';
		}
		$qb = $this->db
			->from('inventory_stock_movements')
			->where('location_id', $location_id)
			->where('item_type', $item_type)
			->where('item_ref_id', $item_ref_id)
			->where('variation_key', $variation_key);
		if ($school_id > 0) {
			$qb->where('school_id', $school_id);
		} else {
			$qb->group_start()
				->where('school_id', 0)
				->or_where('school_id IS NULL', null, FALSE)
			->group_end();
		}
		if ($branch_id > 0) {
			$qb->where('branch_id', $branch_id);
		} else {
			$qb->group_start()
				->where('branch_id', 0)
				->or_where('branch_id IS NULL', null, FALSE)
			->group_end();
		}
		return $qb->limit(1)->count_all_results() > 0;
	}

	/**
	 * Apply selected preview rows to warehouse stock.
	 */
	private function commitStockImportPreviewRows(array $submitted_rows, $location_id, $warehouse_name = '')
	{
		$result = array(
			'total' => 0,
			'opening' => 0,
			'updated' => 0,
			'skipped' => 0,
			'failed' => 0,
			'rows' => array(),
			'error' => ''
		);

		$location_id = (int) $location_id;
		if ($location_id <= 0) {
			$result['error'] = 'Warehouse location is required for import.';
			return $result;
		}

		$wh_label = trim((string) $warehouse_name);
		if ($wh_label === '') {
			$wh_label = 'warehouse';
		}

		$this->db->trans_begin();

		foreach ($submitted_rows as $row) {
			if (!is_array($row)) {
				continue;
			}
			if (empty($row['include'])) {
				continue;
			}

			$line = isset($row['line']) ? (int) $row['line'] : 0;
			$result['total']++;
			$product_name = trim((string) (isset($row['product_name']) ? $row['product_name'] : ''));
			$qty_raw = isset($row['physical_count']) ? trim((string) $row['physical_count']) : '';
			$item_type = strtolower(trim((string) (isset($row['item_type']) ? $row['item_type'] : '')));
			$item_ref_id = isset($row['item_ref_id']) ? (int) $row['item_ref_id'] : 0;
			$variation_key = trim((string) (isset($row['variation_key']) ? $row['variation_key'] : ''));
			if ($variation_key === '') {
				$variation_key = 'default';
			}
			$school_id = isset($row['school_id']) ? (int) $row['school_id'] : 0;
			$branch_id = isset($row['branch_id']) ? (int) $row['branch_id'] : 0;

			if ($item_type === '' || $item_ref_id <= 0) {
				$result['failed']++;
				$result['rows'][] = array('line' => $line, 'status' => 'failed', 'message' => 'Missing product identity for ' . ($product_name !== '' ? $product_name : 'row'));
				continue;
			}
			if ($qty_raw === '') {
				$result['skipped']++;
				continue;
			}
			if (!is_numeric($qty_raw) || (float) $qty_raw < 0) {
				$result['failed']++;
				$result['rows'][] = array('line' => $line, 'status' => 'failed', 'message' => 'Invalid physical_count for ' . ($product_name !== '' ? $product_name : 'row'));
				continue;
			}

			$apply = $this->applyStockImportQty(
				$location_id,
				$wh_label,
				$line,
				$product_name,
				$item_type,
				$item_ref_id,
				$variation_key,
				$school_id,
				$branch_id,
				(float) $qty_raw
			);
			$result[$apply['bucket']]++;
			$result['rows'][] = array(
				'line' => $line,
				'status' => $apply['status'],
				'message' => $apply['message'],
			);
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$result['error'] = 'Import failed while saving stock rows.';
			$result['opening'] = 0;
			$result['updated'] = 0;
			$result['skipped'] = 0;
			$result['failed'] = $result['total'];
			return $result;
		}
		$this->db->trans_commit();
		return $result;
	}

	/**
	 * Apply one absolute physical count to a warehouse stock key.
	 *
	 * @return	array{bucket:string,status:string,message:string}
	 */
	private function applyStockImportQty($location_id, $wh_label, $line, $product_name, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id, $after_qty)
	{
		// Keep 0 (not NULL) so snapshot lookups match bookset predictions / stock list
		$school_id_db = $school_id > 0 ? (int)$school_id : 0;
		$branch_id_db = $branch_id > 0 ? (int)$branch_id : 0;
		$label = $product_name !== '' ? $product_name : ($item_type . '#' . $item_ref_id);
		$before_qty = $this->getSnapshotQtyAtLocation($location_id, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id);
		$has_history = $this->stockLocationHasHistory($location_id, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id);

		$actor = $this->getStockMovementActorMeta();
		if (!$has_history && $before_qty <= 0) {
			$delta = $after_qty - 0.0;
			$this->setSnapshotQty($location_id, $item_type, $item_ref_id, $variation_key, $school_id_db, $branch_id_db, $after_qty);
			$this->db->insert('inventory_stock_movements', array(
				'movement_type' => 'opening_stock',
				'external_ref' => 'opening_stock:' . $item_type . ':' . $item_ref_id . ':' . $variation_key . ':' . microtime(TRUE) . ':' . $line,
				'location_id' => $location_id,
				'item_type' => $item_type,
				'item_ref_id' => $item_ref_id,
				'variation_key' => $variation_key,
				'school_id' => $school_id_db,
				'branch_id' => $branch_id_db,
				'qty_delta' => $delta,
				'qty_before' => 0.0,
				'qty_after' => $after_qty,
				'actor_type' => $actor['actor_type'],
				'actor_id' => (int)$actor['actor_id'],
				'remarks' => 'Opening stock from physical count import (' . $wh_label . ')',
			));
			return array(
				'bucket' => 'opening',
				'status' => 'opening',
				'message' => $label . ': system ' . (int) round($before_qty) . ' → physical ' . (int) round($after_qty) . ' (opening stock)',
			);
		}

		$delta = $after_qty - $before_qty;
		if (abs($delta) < 0.00001) {
			return array(
				'bucket' => 'skipped',
				'status' => 'skipped',
				'message' => 'No qty change for ' . $label,
			);
		}

		$this->setSnapshotQty($location_id, $item_type, $item_ref_id, $variation_key, $school_id_db, $branch_id_db, $after_qty);
		$this->db->insert('inventory_stock_movements', array(
			'movement_type' => 'import_adjust',
			'external_ref' => 'import_adjust:' . $item_type . ':' . $item_ref_id . ':' . $variation_key . ':' . microtime(TRUE) . ':' . $line,
			'location_id' => $location_id,
			'item_type' => $item_type,
			'item_ref_id' => $item_ref_id,
			'variation_key' => $variation_key,
			'school_id' => $school_id_db,
			'branch_id' => $branch_id_db,
			'qty_delta' => $delta,
			'qty_before' => $before_qty,
			'qty_after' => $after_qty,
			'actor_type' => $actor['actor_type'],
			'actor_id' => (int)$actor['actor_id'],
			'remarks' => 'Physical count import (' . $wh_label . ')',
		));
		return array(
			'bucket' => 'updated',
			'status' => 'updated',
			'message' => $label . ': system ' . (int) round($before_qty) . ' → physical ' . (int) round($after_qty),
		);
	}

	private function processStockImportUpload($file, $location_id, $warehouse_name = '')
	{
		$result = array(
			'total' => 0,
			'opening' => 0,
			'updated' => 0,
			'skipped' => 0,
			'failed' => 0,
			'rows' => array(),
			'error' => ''
		);

		$location_id = (int)$location_id;
		if ($location_id <= 0) {
			$result['error'] = 'Warehouse location is required for import.';
			return $result;
		}

		if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
			$result['error'] = 'Invalid upload.';
			return $result;
		}

		$ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
		if ($ext !== 'xlsx') {
			$result['error'] = 'Only Excel (.xlsx) files are supported. Download the template.';
			return $result;
		}

		$this->load->model('Stock_import_model');
		try {
			$import_rows = $this->Stock_import_model->parseUpload($file['tmp_name']);
		} catch (Exception $e) {
			$result['error'] = $e->getMessage();
			return $result;
		}

		$catalog_rows = $this->buildStockCatalogRows($location_id);
		$wh_label = trim((string)$warehouse_name);
		if ($wh_label === '') {
			$wh_label = 'warehouse';
		}
		$this->db->trans_begin();

		foreach ($import_rows as $import_row) {
			$line = isset($import_row['_line']) ? (int)$import_row['_line'] : 0;
			$result['total']++;
			$product_name = trim((string)(isset($import_row['product_name']) ? $import_row['product_name'] : ''));
			$qty_raw = isset($import_row['physical_count']) ? trim((string)$import_row['physical_count']) : '';
			if ($qty_raw === '' && isset($import_row['qty'])) {
				$qty_raw = trim((string)$import_row['qty']);
			}

			if ($qty_raw === '') {
				$result['skipped']++;
				continue;
			}
			if (!is_numeric($qty_raw) || (float)$qty_raw < 0) {
				$result['failed']++;
				$result['rows'][] = array('line' => $line, 'status' => 'failed', 'message' => 'Invalid physical_count for ' . ($product_name !== '' ? $product_name : 'row'));
				continue;
			}

			$match_error = '';
			$matched = $this->Stock_import_model->matchCatalogRow($import_row, $catalog_rows, $match_error);
			if (!$matched) {
				$result['failed']++;
				$result['rows'][] = array('line' => $line, 'status' => 'failed', 'message' => $match_error);
				continue;
			}

			$item_type = (string)$matched['item_type'];
			$item_ref_id = (int)$matched['item_ref_id'];
			$variation_key = !empty($matched['variation_key']) ? (string)$matched['variation_key'] : 'default';
			$school_id = isset($matched['school_id']) ? (int)$matched['school_id'] : 0;
			$branch_id = isset($matched['branch_id']) ? (int)$matched['branch_id'] : 0;
			$label = $product_name !== '' ? $product_name : (isset($matched['product_name']) ? (string)$matched['product_name'] : ($item_type . '#' . $item_ref_id));

			$apply = $this->applyStockImportQty(
				$location_id,
				$wh_label,
				$line,
				$label,
				$item_type,
				$item_ref_id,
				$variation_key,
				$school_id,
				$branch_id,
				(float)$qty_raw
			);
			$result[$apply['bucket']]++;
			$result['rows'][] = array(
				'line' => $line,
				'status' => $apply['status'],
				'message' => $apply['message'],
			);
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$result['error'] = 'Import failed while saving stock rows.';
			$result['opening'] = 0;
			$result['updated'] = 0;
			$result['skipped'] = 0;
			$result['failed'] = $result['total'];
			return $result;
		}
		$this->db->trans_commit();
		return $result;
	}

	public function stock_management_item_history()
	{
		if (!$this->checkFeatureAccess('stock_management')) {
			echo json_encode(array('status' => 'error', 'message' => 'Forbidden'));
			return;
		}
		$item_type = trim((string)$this->input->get('item_type', TRUE));
		$item_ref_id = (int)$this->input->get('item_ref_id', TRUE);
		$variation_key = trim((string)$this->input->get('variation_key', TRUE));
		$direction = strtoupper(trim((string)$this->input->get('direction', TRUE))); // IN / OUT / ALL
		$page = (int)$this->input->get('page', TRUE);
		if ($page < 1) {
			$page = 1;
		}
		$per_page = 10;
		if ($variation_key === '') {
			$variation_key = 'default';
		}
		if ($item_type === '' || $item_ref_id <= 0) {
			echo json_encode(array('status' => 'error', 'message' => 'Invalid item'));
			return;
		}
		$location_id = $this->getMainAdminStockLocationId();

		if (!in_array($direction, array('IN', 'OUT'), TRUE)) {
			$direction = 'ALL';
		}

		$countQ = $this->db
			->from('inventory_stock_movements')
			->where('location_id', (int)$location_id)
			->where('item_type', $item_type)
			->where('item_ref_id', $item_ref_id)
			->where('variation_key', $variation_key);
		if ($direction === 'IN') {
			$countQ->where('qty_delta >=', 0);
		} elseif ($direction === 'OUT') {
			$countQ->where('qty_delta <', 0);
		}
		$total_rows = (int)$countQ->count_all_results();
		$total_pages = (int)ceil($total_rows / $per_page);
		$offset = ($page - 1) * $per_page;

		$listQ = $this->db
			->select('id,movement_type,qty_delta,qty_before,qty_after,remarks,created_at')
			->from('inventory_stock_movements')
			->where('location_id', (int)$location_id)
			->where('item_type', $item_type)
			->where('item_ref_id', $item_ref_id)
			->where('variation_key', $variation_key);
		if ($direction === 'IN') {
			$listQ->where('qty_delta >=', 0);
		} elseif ($direction === 'OUT') {
			$listQ->where('qty_delta <', 0);
		}
		$rows = $listQ
			->order_by('created_at', 'DESC')
			->order_by('id', 'DESC')
			->limit($per_page, $offset)
			->get()
			->result_array();

		$opening_qty = 0.0;
		$current_qty = 0.0;
		$first_row = $this->db
			->select('movement_type,qty_before,qty_after')
			->from('inventory_stock_movements')
			->where('location_id', (int)$location_id)
			->where('item_type', $item_type)
			->where('item_ref_id', $item_ref_id)
			->where('variation_key', $variation_key)
			->order_by('created_at', 'ASC')
			->order_by('id', 'ASC')
			->limit(1)
			->get()
			->row_array();
		$last_row = $this->db
			->select('qty_after')
			->from('inventory_stock_movements')
			->where('location_id', (int)$location_id)
			->where('item_type', $item_type)
			->where('item_ref_id', $item_ref_id)
			->where('variation_key', $variation_key)
			->order_by('created_at', 'DESC')
			->order_by('id', 'DESC')
			->limit(1)
			->get()
			->row_array();
		if (!empty($first_row)) {
			$first_type = strtolower((string)(isset($first_row['movement_type']) ? $first_row['movement_type'] : ''));
			if ($first_type === 'opening_stock') {
				$opening_qty = isset($first_row['qty_after']) ? (float)$first_row['qty_after'] : 0.0;
			} else {
				$opening_qty = isset($first_row['qty_before']) ? (float)$first_row['qty_before'] : 0.0;
			}
		}
		if (!empty($last_row)) {
			$current_qty = isset($last_row['qty_after']) ? (float)$last_row['qty_after'] : 0.0;
		} elseif (!empty($rows)) {
			$last = end($rows);
			$current_qty = isset($last['qty_after']) ? (float)$last['qty_after'] : 0.0;
			reset($rows);
		} else {
			$snapshot = $this->db
				->select('qty_available')
				->from('inventory_stock_snapshot')
				->where('location_id', (int)$location_id)
				->where('item_type', $item_type)
				->where('item_ref_id', $item_ref_id)
				->where('variation_key', $variation_key)
				->limit(1)
				->get()
				->row_array();
			$current_qty = !empty($snapshot['qty_available']) ? (float)$snapshot['qty_available'] : 0.0;
		}

		$history = array();
		foreach ($rows as $r) {
			$delta = (float)$r['qty_delta'];
			$history[] = array(
				'id' => (int)$r['id'],
				'created_at' => !empty($r['created_at']) ? date('d-m-Y h:i:s A', strtotime($r['created_at'])) : '',
				'direction' => $delta >= 0 ? 'IN' : 'OUT',
				'source' => $this->resolveMovementSource((string)$r['movement_type']),
				'movement_type' => (string)$r['movement_type'],
				'qty_delta' => abs($delta),
				'qty_before' => isset($r['qty_before']) ? (float)$r['qty_before'] : 0.0,
				'qty_after' => isset($r['qty_after']) ? (float)$r['qty_after'] : 0.0,
				'remarks' => (string)$r['remarks']
			);
		}

		echo json_encode(array(
			'status' => 'success',
			'opening_qty' => $opening_qty,
			'current_qty' => $current_qty,
			'direction' => $direction,
			'current_page' => $page,
			'per_page' => $per_page,
			'total_rows' => $total_rows,
			'total_pages' => $total_pages,
			'history' => $history
		));
	}

	/**
	 * Stock History page (ledger + last sale/purchase + performance)
	 */
	public function stock_management_history()
	{
		if (!$this->checkFeatureAccess('stock_management')) {
			$this->session->set_flashdata('error', 'Stock Management feature is not enabled for this vendor.');
			redirect('dashboard');
			return;
		}

		$item_type = trim((string)$this->input->get('item_type', TRUE));
		$item_ref_id = (int)$this->input->get('item_ref_id', TRUE);
		$variation_key = trim((string)$this->input->get('variation_key', TRUE));
		$school_id = (int)$this->input->get('school_id', TRUE);
		$branch_id = (int)$this->input->get('branch_id', TRUE);
		$warehouse_id = (int)$this->input->get('warehouse_id', TRUE);
		$direction = strtoupper(trim((string)$this->input->get('direction', TRUE)));
		$ref_type = strtolower(trim((string)$this->input->get('ref_type', TRUE)));
		$date_from = trim((string)$this->input->get('date_from', TRUE));
		$date_to = trim((string)$this->input->get('date_to', TRUE));
		$page = (int)$this->input->get('page', TRUE);
		if ($page < 1) {
			$page = 1;
		}
		$per_page = 25;
		if ($variation_key === '') {
			$variation_key = 'default';
		}
		if (!in_array($direction, array('IN', 'OUT'), TRUE)) {
			$direction = 'ALL';
		}
		if ($item_type === '' || $item_ref_id <= 0) {
			$this->session->set_flashdata('error', 'Invalid stock item.');
			redirect('products/stock_management');
			return;
		}

		$warehouses = $this->getActiveWarehousesForVendor();
		if ($warehouse_id > 0) {
			$found_wh = FALSE;
			foreach ($warehouses as $w) {
				if ((int)$w['id'] === $warehouse_id) {
					$found_wh = TRUE;
					break;
				}
			}
			if (!$found_wh) {
				$warehouse_id = 0;
			}
		}

		// Import / warehouse stock writes to warehouse locations — not Main Admin only
		$location_ids = $this->resolveLedgerLocationIds($warehouse_id);
		if ($warehouse_id <= 0) {
			$admin_lid = $this->getMainAdminStockLocationId();
			if ($admin_lid > 0 && !in_array($admin_lid, $location_ids, TRUE)) {
				$location_ids[] = $admin_lid;
			}
		}
		if (empty($location_ids)) {
			$location_ids = array($this->getMainAdminStockLocationId());
		}
		$primary_location_id = (int)$location_ids[0];

		$item = $this->resolveStockHistoryItem($item_type, $item_ref_id, $variation_key, $school_id, $branch_id, $primary_location_id);
		if (empty($item)) {
			$this->session->set_flashdata('error', 'Stock item not found.');
			redirect('products/stock_management');
			return;
		}

		// Opening / current across selected warehouse location(s)
		$opening_qty = 0.0;
		$current_qty = 0.0;
		foreach ($location_ids as $lid) {
			$meta = $this->resolveStockHistoryItem($item_type, $item_ref_id, $variation_key, $school_id, $branch_id, (int)$lid);
			if (!empty($meta)) {
				$opening_qty += (float)$meta['opening_qty'];
				$current_qty += (float)$meta['current_qty'];
			}
		}
		$item['opening_qty'] = $opening_qty;
		$item['current_qty'] = $current_qty;

		$location_name_map = array();
		if ($this->db->table_exists('inventory_locations') && !empty($location_ids)) {
			foreach ($this->db->select('id,name')->from('inventory_locations')->where_in('id', $location_ids)->get()->result_array() as $loc) {
				$location_name_map[(int)$loc['id']] = (string)$loc['name'];
			}
		}

		$baseQ = function () use ($location_ids, $item_type, $item_ref_id, $variation_key, $direction, $ref_type, $date_from, $date_to) {
			$q = $this->db
				->from('inventory_stock_movements')
				->where_in('location_id', $location_ids)
				->where('item_type', $item_type)
				->where('item_ref_id', $item_ref_id)
				->where('variation_key', $variation_key);
			if ($direction === 'IN') {
				$q->where('qty_delta >=', 0);
			} elseif ($direction === 'OUT') {
				$q->where('qty_delta <', 0);
			}
			if ($ref_type !== '' && $ref_type !== 'all') {
				$q->like('movement_type', $ref_type);
			}
			if ($date_from !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_from)) {
				$q->where('created_at >=', $date_from . ' 00:00:00');
			}
			if ($date_to !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_to)) {
				$q->where('created_at <=', $date_to . ' 23:59:59');
			}
			return $q;
		};

		$total_rows = (int)$baseQ()->count_all_results();
		$total_pages = max(1, (int)ceil($total_rows / $per_page));
		if ($page > $total_pages) {
			$page = $total_pages;
		}
		$offset = ($page - 1) * $per_page;

		$rows = $baseQ()
			->select('id,location_id,movement_type,external_ref,order_id,qty_delta,qty_before,qty_after,actor_type,actor_id,remarks,created_at')
			->order_by('created_at', 'DESC')
			->order_by('id', 'DESC')
			->limit($per_page, $offset)
			->get()
			->result_array();

		$totals_row = $this->db
			->select('SUM(CASE WHEN qty_delta > 0 THEN qty_delta ELSE 0 END) AS total_in, SUM(CASE WHEN qty_delta < 0 THEN ABS(qty_delta) ELSE 0 END) AS total_out', FALSE)
			->from('inventory_stock_movements')
			->where_in('location_id', $location_ids)
			->where('item_type', $item_type)
			->where('item_ref_id', $item_ref_id)
			->where('variation_key', $variation_key)
			->get()
			->row_array();

		$pr_nos = array();
		$po_nos = array();
		foreach ($rows as $r) {
			$parsed = $this->parseStockMovementReference((string)$r['external_ref'], (string)$r['remarks'], (int)$r['order_id']);
			if (!empty($parsed['pr_no'])) {
				$pr_nos[] = $parsed['pr_no'];
			}
			if (!empty($parsed['po_no'])) {
				$po_nos[] = $parsed['po_no'];
			}
		}
		$pr_id_map = array();
		$po_id_map = array();
		if (!empty($pr_nos) && $this->db->table_exists('erp_purchase_receipts')) {
			$pr_rows = $this->db
				->select('id,pr_no')
				->from('erp_purchase_receipts')
				->where('vendor_id', (int)$this->current_vendor['id'])
				->where_in('pr_no', array_values(array_unique($pr_nos)))
				->get()
				->result_array();
			foreach ($pr_rows as $pr) {
				$pr_id_map[(string)$pr['pr_no']] = (int)$pr['id'];
			}
		}
		if (!empty($po_nos) && $this->db->table_exists('erp_purchase_orders')) {
			$po_rows = $this->db
				->select('id,po_no')
				->from('erp_purchase_orders')
				->where('vendor_id', (int)$this->current_vendor['id'])
				->where_in('po_no', array_values(array_unique($po_nos)))
				->get()
				->result_array();
			foreach ($po_rows as $po) {
				$po_id_map[(string)$po['po_no']] = (int)$po['id'];
			}
		}

		$actor_pairs = array();
		foreach ($rows as $r) {
			$actor_pairs[] = array(
				'actor_type' => isset($r['actor_type']) ? $r['actor_type'] : '',
				'actor_id' => isset($r['actor_id']) ? (int)$r['actor_id'] : 0
			);
		}
		$actor_labels = $this->buildStockActorLabelMap($actor_pairs);

		$history = array();
		$sr = $offset + 1;
		foreach ($rows as $r) {
			$delta = (float)$r['qty_delta'];
			$mtype = (string)$r['movement_type'];
			$lid = isset($r['location_id']) ? (int)$r['location_id'] : 0;
			$ref = $this->parseStockMovementReference((string)$r['external_ref'], (string)$r['remarks'], (int)$r['order_id']);
			$ref_url = '';
			if (!empty($ref['pr_no']) && isset($pr_id_map[$ref['pr_no']])) {
				$ref_url = base_url('purchase-in/receipts/view/' . (int)$pr_id_map[$ref['pr_no']]);
			} elseif (!empty($ref['po_no']) && isset($po_id_map[$ref['po_no']])) {
				$ref_url = base_url('purchase-in/orders/view/' . (int)$po_id_map[$ref['po_no']]);
			} elseif (!empty($ref['order_unique_id'])) {
				$ref_url = base_url('orders/view/' . rawurlencode($ref['order_unique_id']));
			} elseif (!empty($ref['order_id'])) {
				$ref_url = base_url('orders/view/' . (int)$ref['order_id']);
			}
			$actor_type = strtolower(trim((string)$r['actor_type']));
			$actor_id = isset($r['actor_id']) ? (int)$r['actor_id'] : 0;
			$actor_key = $actor_type . '|' . $actor_id;
			$actor_label = isset($actor_labels[$actor_key]) ? $actor_labels[$actor_key] : $this->stockActorTypeFallback($actor_type);
			$history[] = array(
				'sr' => $sr++,
				'created_at' => !empty($r['created_at']) ? date('d M Y, h:i A', strtotime($r['created_at'])) : '-',
				'direction' => $delta >= 0 ? 'IN' : 'OUT',
				'qty' => abs($delta),
				'qty_before' => isset($r['qty_before']) ? (float)$r['qty_before'] : 0.0,
				'qty_after' => isset($r['qty_after']) ? (float)$r['qty_after'] : 0.0,
				'source' => $this->resolveMovementSource($mtype),
				'movement_type' => $mtype,
				'reference' => $ref['label'],
				'reference_url' => $ref_url,
				'remarks' => (string)$r['remarks'],
				'actor' => $actor_label,
				'order_id' => (int)$r['order_id'],
				'warehouse_name' => isset($location_name_map[$lid]) ? $location_name_map[$lid] : '-'
			);
		}

		$metrics = $this->buildStockHistoryMetrics($item_type, $item_ref_id, $item);

		$data['title'] = 'Stock History - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['item'] = $item;
		$data['history'] = $history;
		$data['warehouses'] = $warehouses;
		$data['opening_qty'] = $item['opening_qty'];
		$data['current_qty'] = $item['current_qty'];
		$data['total_in'] = !empty($totals_row['total_in']) ? (float)$totals_row['total_in'] : 0.0;
		$data['total_out'] = !empty($totals_row['total_out']) ? (float)$totals_row['total_out'] : 0.0;
		$data['last_purchase'] = $metrics['last_purchase'];
		$data['last_sale'] = $metrics['last_sale'];
		$data['performance'] = $metrics['performance'];
		$data['filters'] = array(
			'item_type' => $item_type,
			'item_ref_id' => $item_ref_id,
			'variation_key' => $variation_key,
			'school_id' => $school_id,
			'branch_id' => $branch_id,
			'warehouse_id' => $warehouse_id,
			'direction' => $direction,
			'ref_type' => $ref_type !== '' ? $ref_type : 'all',
			'date_from' => $date_from,
			'date_to' => $date_to,
			'page' => $page
		);
		$data['current_page'] = $page;
		$data['total_pages'] = $total_pages;
		$data['total_rows'] = $total_rows;
		$data['has_uniform_feature'] = (bool)(
			$this->checkFeatureAccess('uniforms')
			|| $this->checkFeatureAccess('uniform')
			|| $this->checkFeatureAccess('cloths')
		);
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => 'Stock Management', 'url' => base_url('products/stock_management')),
			array('label' => 'Stock History', 'active' => true)
		);
		$data['content'] = $this->load->view('vendor/products/stock_management_history', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Stock Ledger — accordion product list with opening/closing + period history
	 */
	public function stock_management_ledger()
	{
		if (!$this->checkFeatureAccess('stock_management')) {
			$this->session->set_flashdata('error', 'Stock Management feature is not enabled for this vendor.');
			redirect('dashboard');
			return;
		}
		if (!$this->db->table_exists('inventory_stock_snapshot') || !$this->db->table_exists('inventory_stock_movements')) {
			$this->session->set_flashdata('error', 'Stock tables are not ready.');
			redirect('products/stock_management');
			return;
		}

		$search_q = trim((string)$this->input->get('q', TRUE));
		$warehouse_id = (int)$this->input->get('warehouse_id', TRUE);
		$date_from = trim((string)$this->input->get('date_from', TRUE));
		$date_to = trim((string)$this->input->get('date_to', TRUE));
		if ($date_from !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_from)) {
			$date_from = '';
		}
		if ($date_to !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_to)) {
			$date_to = '';
		}
		// Require both dates before loading any ledger rows
		$dates_applied = ($date_from !== '' && $date_to !== '');
		if ($dates_applied && strcmp($date_from, $date_to) > 0) {
			$tmp = $date_from;
			$date_from = $date_to;
			$date_to = $tmp;
		}
		$page = (int)$this->input->get('page', TRUE);
		if ($page < 1) {
			$page = 1;
		}
		$allowed_per_page = array(10, 20, 25, 40, 50, 100);
		$per_page = (int)$this->input->get('per_page', TRUE);
		if (!in_array($per_page, $allowed_per_page, TRUE)) {
			$per_page = 40;
		}

		$warehouses = $this->getActiveWarehousesForVendor();
		if ($warehouse_id > 0) {
			$wh_ok = false;
			foreach ($warehouses as $w) {
				if ((int)$w['id'] === $warehouse_id) {
					$wh_ok = true;
					break;
				}
			}
			if (!$wh_ok) {
				$warehouse_id = 0;
			}
		}
		$location_ids = $this->resolveLedgerLocationIds($warehouse_id);

		$ledger_items = array();
		$total_rows = 0;
		$total_pages = 1;

		if ($dates_applied && !empty($location_ids)) {
			$primary_lid = (int)$location_ids[0];
			$catalog = $this->buildStockCatalogRows($primary_lid);
			if (count($location_ids) > 1) {
				$catalog = $this->applyWarehouseStockQtyToCatalogRows($catalog);
			}
			$filtered = array();
			foreach ($catalog as $row) {
				if ($search_q !== '') {
					$hay = strtolower(
						(string)$row['product_name'] . ' ' .
						(string)$row['uniform_type_name'] . ' ' .
						(string)$row['variation_key'] . ' ' .
						(string)$row['school_name'] . ' ' .
						(string)$row['board_name'] . ' ' .
						(string)$row['grade_name'] . ' ' .
						(string)$row['item_ref_id']
					);
					$terms = array_filter(explode(' ', strtolower($search_q)));
					$ok = true;
					foreach ($terms as $t) {
						if (strpos($hay, $t) === FALSE) {
							$ok = false;
							break;
						}
					}
					if (!$ok) {
						continue;
					}
				}
				$filtered[] = $row;
			}

			$total_rows = count($filtered);
			$total_pages = max(1, (int)ceil($total_rows / $per_page));
			if ($page > $total_pages) {
				$page = $total_pages;
			}
			$slice = array_slice($filtered, ($page - 1) * $per_page, $per_page);

			foreach ($slice as $row) {
				$bal = $this->computeStockPeriodBalanceMulti(
					$location_ids,
					(string)$row['item_type'],
					(int)$row['item_ref_id'],
					(string)$row['variation_key'],
					isset($row['school_id']) ? (int)$row['school_id'] : 0,
					isset($row['branch_id']) ? (int)$row['branch_id'] : 0,
					$date_from,
					$date_to,
					(float)$row['qty_available']
				);
				$meta = array();
				$type_name = trim((string)$row['uniform_type_name']);
				$board_name = trim((string)$row['board_name']);
				$grade_name = trim((string)$row['grade_name']);
				if ($type_name !== '' && $type_name !== '-') {
					$meta[] = $type_name;
				}
				if ($board_name !== '' && $board_name !== '-') {
					$meta[] = $board_name;
				}
				if ($grade_name !== '' && $grade_name !== '-') {
					$meta[] = $grade_name;
				}
				if (!empty($row['variation_key']) && $row['variation_key'] !== 'default') {
					$meta[] = 'Size ' . $row['variation_key'];
				}
				$ledger_items[] = array(
					'item_type' => (string)$row['item_type'],
					'item_ref_id' => (int)$row['item_ref_id'],
					'variation_key' => (string)$row['variation_key'],
					'school_id' => isset($row['school_id']) ? (int)$row['school_id'] : 0,
					'branch_id' => isset($row['branch_id']) ? (int)$row['branch_id'] : 0,
					'product_name' => (string)$row['product_name'],
					'meta' => implode(' · ', $meta),
					'opening_qty' => $bal['opening_qty'],
					'closing_qty' => $bal['closing_qty'],
					'total_in' => $bal['total_in'],
					'total_out' => $bal['total_out'],
					'movement_count' => $bal['movement_count']
				);
			}
		}

		$data['title'] = 'Stock Ledger - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['warehouses'] = $warehouses;
		$data['filter_warehouse_id'] = $warehouse_id;
		$data['ledger_items'] = $ledger_items;
		$data['search_q'] = $search_q;
		$data['date_from'] = $date_from;
		$data['date_to'] = $date_to;
		$data['dates_applied'] = $dates_applied;
		$data['current_page'] = $page;
		$data['per_page'] = $per_page;
		$data['total_pages'] = $total_pages;
		$data['total_rows'] = $total_rows;
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => 'Stock Management', 'url' => base_url('products/stock_management')),
			array('label' => 'Stock Ledger', 'active' => true)
		);
		$data['content'] = $this->load->view('vendor/products/stock_management_ledger', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * AJAX: period history for one ledger accordion item
	 */
	public function stock_management_ledger_item()
	{
		header('Content-Type: application/json');
		if (!$this->checkFeatureAccess('stock_management')) {
			echo json_encode(array('status' => 'error', 'message' => 'Forbidden'));
			return;
		}
		$item_type = trim((string)$this->input->get('item_type', TRUE));
		$item_ref_id = (int)$this->input->get('item_ref_id', TRUE);
		$variation_key = trim((string)$this->input->get('variation_key', TRUE));
		$school_id = (int)$this->input->get('school_id', TRUE);
		$branch_id = (int)$this->input->get('branch_id', TRUE);
		$warehouse_id = (int)$this->input->get('warehouse_id', TRUE);
		$date_from = trim((string)$this->input->get('date_from', TRUE));
		$date_to = trim((string)$this->input->get('date_to', TRUE));
		if ($variation_key === '') {
			$variation_key = 'default';
		}
		if ($date_from !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_from)) {
			$date_from = '';
		}
		if ($date_to !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_to)) {
			$date_to = '';
		}
		if ($item_type === '' || $item_ref_id <= 0) {
			echo json_encode(array('status' => 'error', 'message' => 'Invalid item'));
			return;
		}

		$location_ids = $this->resolveLedgerLocationIds($warehouse_id);
		if (empty($location_ids)) {
			echo json_encode(array('status' => 'error', 'message' => 'No warehouse locations found'));
			return;
		}
		$bal = $this->computeStockPeriodBalanceMulti(
			$location_ids,
			$item_type,
			$item_ref_id,
			$variation_key,
			$school_id,
			$branch_id,
			$date_from,
			$date_to,
			null
		);

		$q = $this->db
			->select('id,movement_type,external_ref,order_id,qty_delta,qty_before,qty_after,actor_type,remarks,created_at')
			->from('inventory_stock_movements')
			->where_in('location_id', $location_ids)
			->where('item_type', $item_type)
			->where('item_ref_id', $item_ref_id)
			->where('variation_key', $variation_key);
		if ($date_from !== '') {
			$q->where('created_at >=', $date_from . ' 00:00:00');
		}
		if ($date_to !== '') {
			$q->where('created_at <=', $date_to . ' 23:59:59');
		}
		$rows = $q->order_by('created_at', 'DESC')->order_by('id', 'DESC')->limit(500)->get()->result_array();

		$pr_nos = array();
		foreach ($rows as $r) {
			$parsed = $this->parseStockMovementReference((string)$r['external_ref'], (string)$r['remarks'], (int)$r['order_id']);
			if (!empty($parsed['pr_no'])) {
				$pr_nos[] = $parsed['pr_no'];
			}
		}
		$pr_id_map = array();
		if (!empty($pr_nos) && $this->db->table_exists('erp_purchase_receipts')) {
			foreach ($this->db->select('id,pr_no')->from('erp_purchase_receipts')
				->where('vendor_id', (int)$this->current_vendor['id'])
				->where_in('pr_no', array_values(array_unique($pr_nos)))
				->get()->result_array() as $pr) {
				$pr_id_map[(string)$pr['pr_no']] = (int)$pr['id'];
			}
		}

		$history = array();
		$sr = 1;
		foreach ($rows as $r) {
			$delta = (float)$r['qty_delta'];
			$ref = $this->parseStockMovementReference((string)$r['external_ref'], (string)$r['remarks'], (int)$r['order_id']);
			$ref_url = '';
			if (!empty($ref['pr_no']) && isset($pr_id_map[$ref['pr_no']])) {
				$ref_url = base_url('purchase-in/receipts/view/' . (int)$pr_id_map[$ref['pr_no']]);
			} elseif (!empty($ref['order_unique_id'])) {
				$ref_url = base_url('orders/view/' . rawurlencode($ref['order_unique_id']));
			}
			$history[] = array(
				'sr' => $sr++,
				'created_at' => !empty($r['created_at']) ? date('d M Y, h:i A', strtotime($r['created_at'])) : '-',
				'direction' => $delta >= 0 ? 'IN' : 'OUT',
				'qty' => abs($delta),
				'qty_before' => (float)$r['qty_before'],
				'qty_after' => (float)$r['qty_after'],
				'source' => $this->resolveMovementSource((string)$r['movement_type']),
				'reference' => $ref['label'],
				'reference_url' => $ref_url,
				'remarks' => (string)$r['remarks']
			);
		}

		echo json_encode(array(
			'status' => 'success',
			'opening_qty' => $bal['opening_qty'],
			'closing_qty' => $bal['closing_qty'],
			'total_in' => $bal['total_in'],
			'total_out' => $bal['total_out'],
			'history' => $history
		));
	}

	/**
	 * Export all ledger summary rows (respects search + date filters)
	 */
	public function stock_management_ledger_export()
	{
		if (!$this->checkFeatureAccess('stock_management')) {
			show_error('Forbidden', 403);
			return;
		}
		$search_q = trim((string)$this->input->get('q', TRUE));
		$warehouse_id = (int)$this->input->get('warehouse_id', TRUE);
		$date_from = trim((string)$this->input->get('date_from', TRUE));
		$date_to = trim((string)$this->input->get('date_to', TRUE));
		if ($date_from !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_from)) {
			$date_from = '';
		}
		if ($date_to !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_to)) {
			$date_to = '';
		}
		if ($date_from === '' || $date_to === '') {
			$this->session->set_flashdata('error', 'Select From and To dates before exporting the ledger.');
			redirect('products/stock_management/ledger');
			return;
		}
		if (strcmp($date_from, $date_to) > 0) {
			$tmp = $date_from;
			$date_from = $date_to;
			$date_to = $tmp;
		}

		$location_ids = $this->resolveLedgerLocationIds($warehouse_id);
		if (empty($location_ids)) {
			$this->session->set_flashdata('error', 'No warehouse locations found for export.');
			redirect('products/stock_management/ledger');
			return;
		}
		$primary_lid = (int)$location_ids[0];
		$catalog = $this->buildStockCatalogRows($primary_lid);
		if (count($location_ids) > 1) {
			$catalog = $this->applyWarehouseStockQtyToCatalogRows($catalog);
		}
		$filename = 'stock_ledger_' . date('Ymd_His') . '.csv';
		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		$out = fopen('php://output', 'w');
		fputcsv($out, array('Product', 'Type / Meta', 'Size', 'Opening', 'Closing', 'IN', 'OUT', 'From', 'To'));

		foreach ($catalog as $row) {
			if ($search_q !== '') {
				$hay = strtolower(
					(string)$row['product_name'] . ' ' .
					(string)$row['uniform_type_name'] . ' ' .
					(string)$row['variation_key'] . ' ' .
					(string)$row['school_name'] . ' ' .
					(string)$row['board_name'] . ' ' .
					(string)$row['grade_name'] . ' ' .
					(string)$row['item_ref_id']
				);
				$terms = array_filter(explode(' ', strtolower($search_q)));
				$ok = true;
				foreach ($terms as $t) {
					if (strpos($hay, $t) === FALSE) {
						$ok = false;
						break;
					}
				}
				if (!$ok) {
					continue;
				}
			}
			$bal = $this->computeStockPeriodBalanceMulti(
				$location_ids,
				(string)$row['item_type'],
				(int)$row['item_ref_id'],
				(string)$row['variation_key'],
				isset($row['school_id']) ? (int)$row['school_id'] : 0,
				isset($row['branch_id']) ? (int)$row['branch_id'] : 0,
				$date_from,
				$date_to,
				(float)$row['qty_available']
			);
			$meta = array();
			foreach (array('uniform_type_name', 'board_name', 'grade_name') as $mk) {
				$v = trim((string)$row[$mk]);
				if ($v !== '' && $v !== '-') {
					$meta[] = $v;
				}
			}
			fputcsv($out, array(
				(string)$row['product_name'],
				implode(' · ', $meta),
				(string)$row['variation_key'],
				(int)round($bal['opening_qty']),
				(int)round($bal['closing_qty']),
				(int)round($bal['total_in']),
				(int)round($bal['total_out']),
				$date_from !== '' ? $date_from : 'overall',
				$date_to !== '' ? $date_to : 'overall'
			));
		}
		fclose($out);
		exit;
	}

	/**
	 * Export one product's period movements
	 */
	public function stock_management_ledger_export_item()
	{
		if (!$this->checkFeatureAccess('stock_management')) {
			show_error('Forbidden', 403);
			return;
		}
		$item_type = trim((string)$this->input->get('item_type', TRUE));
		$item_ref_id = (int)$this->input->get('item_ref_id', TRUE);
		$variation_key = trim((string)$this->input->get('variation_key', TRUE));
		$warehouse_id = (int)$this->input->get('warehouse_id', TRUE);
		$date_from = trim((string)$this->input->get('date_from', TRUE));
		$date_to = trim((string)$this->input->get('date_to', TRUE));
		$product_name = trim((string)$this->input->get('product_name', TRUE));
		if ($variation_key === '') {
			$variation_key = 'default';
		}
		if ($date_from !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_from)) {
			$date_from = '';
		}
		if ($date_to !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_to)) {
			$date_to = '';
		}
		if ($item_type === '' || $item_ref_id <= 0) {
			show_error('Invalid item', 400);
			return;
		}

		$location_ids = $this->resolveLedgerLocationIds($warehouse_id);
		if (empty($location_ids)) {
			show_error('No warehouse locations found', 400);
			return;
		}
		$bal = $this->computeStockPeriodBalanceMulti(
			$location_ids,
			$item_type,
			$item_ref_id,
			$variation_key,
			(int)$this->input->get('school_id', TRUE),
			(int)$this->input->get('branch_id', TRUE),
			$date_from,
			$date_to,
			null
		);

		$q = $this->db
			->select('movement_type,external_ref,qty_delta,qty_before,qty_after,remarks,created_at')
			->from('inventory_stock_movements')
			->where_in('location_id', $location_ids)
			->where('item_type', $item_type)
			->where('item_ref_id', $item_ref_id)
			->where('variation_key', $variation_key);
		if ($date_from !== '') {
			$q->where('created_at >=', $date_from . ' 00:00:00');
		}
		if ($date_to !== '') {
			$q->where('created_at <=', $date_to . ' 23:59:59');
		}
		$rows = $q->order_by('created_at', 'ASC')->order_by('id', 'ASC')->get()->result_array();

		$safe = preg_replace('/[^a-zA-Z0-9_\-]+/', '_', $product_name !== '' ? $product_name : ('item_' . $item_ref_id));
		$filename = 'stock_ledger_' . $safe . '_' . date('Ymd_His') . '.csv';
		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		$out = fopen('php://output', 'w');
		fputcsv($out, array('Product', $product_name !== '' ? $product_name : ('#' . $item_ref_id)));
		fputcsv($out, array('Opening', (int)round($bal['opening_qty']), 'Closing', (int)round($bal['closing_qty']), 'IN', (int)round($bal['total_in']), 'OUT', (int)round($bal['total_out'])));
		fputcsv($out, array('From', $date_from !== '' ? $date_from : 'overall', 'To', $date_to !== '' ? $date_to : 'overall'));
		fputcsv($out, array());
		fputcsv($out, array('Date', 'Type', 'Qty', 'Before', 'After', 'Reference', 'Source', 'Remarks'));
		foreach ($rows as $r) {
			$delta = (float)$r['qty_delta'];
			$ref = $this->parseStockMovementReference((string)$r['external_ref'], (string)$r['remarks'], 0);
			fputcsv($out, array(
				!empty($r['created_at']) ? date('d-m-Y h:i A', strtotime($r['created_at'])) : '',
				$delta >= 0 ? 'IN' : 'OUT',
				(int)round(abs($delta)),
				(int)round((float)$r['qty_before']),
				(int)round((float)$r['qty_after']),
				$ref['label'],
				$this->resolveMovementSource((string)$r['movement_type']),
				(string)$r['remarks']
			));
		}
		fclose($out);
		exit;
	}

	/**
	 * Resolve inventory location IDs for ledger (one warehouse or all active warehouses).
	 *
	 * @param	int	$warehouse_id
	 * @return	array
	 */
	private function resolveLedgerLocationIds($warehouse_id)
	{
		$warehouse_id = (int)$warehouse_id;
		$ids = array();
		if ($warehouse_id > 0) {
			$wh = $this->resolveVendorWarehouseLocation($warehouse_id);
			if ((int)$wh['location_id'] > 0) {
				$ids[] = (int)$wh['location_id'];
			}
			return $ids;
		}
		foreach ($this->getActiveWarehousesForVendor() as $w) {
			$lid = $this->getOrCreateWarehouseLocationId((int)$w['id'], (string)$w['name']);
			if ($lid > 0) {
				$ids[$lid] = $lid;
			}
		}
		return array_values($ids);
	}

	/**
	 * Sum period balances across one or more warehouse locations.
	 */
	private function computeStockPeriodBalanceMulti($location_ids, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id, $date_from, $date_to, $fallback_current = null)
	{
		$agg = array(
			'opening_qty' => 0.0,
			'closing_qty' => 0.0,
			'total_in' => 0.0,
			'total_out' => 0.0,
			'movement_count' => 0
		);
		$ids = array();
		foreach ((array)$location_ids as $lid) {
			$lid = (int)$lid;
			if ($lid > 0) {
				$ids[$lid] = $lid;
			}
		}
		if (empty($ids)) {
			return $agg;
		}
		$fb = $fallback_current;
		$i = 0;
		foreach ($ids as $lid) {
			$bal = $this->computeStockPeriodBalance(
				$lid,
				$item_type,
				$item_ref_id,
				$variation_key,
				$school_id,
				$branch_id,
				$date_from,
				$date_to,
				($i === 0) ? $fb : null
			);
			$agg['opening_qty'] += (float)$bal['opening_qty'];
			$agg['closing_qty'] += (float)$bal['closing_qty'];
			$agg['total_in'] += (float)$bal['total_in'];
			$agg['total_out'] += (float)$bal['total_out'];
			$agg['movement_count'] += (int)$bal['movement_count'];
			$i++;
		}
		return $agg;
	}

	/**
	 * Opening / closing for a stock SKU, optionally scoped to a date range.
	 * Opening = stock available at start of date_from (carry-forward).
	 * Closing = stock available at end of date_to.
	 * IN/OUT = all movements inside the selected dates.
	 */
	private function computeStockPeriodBalance($location_id, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id, $date_from, $date_to, $fallback_current = null)
	{
		$opening = 0.0;
		$closing = 0.0;
		$total_in = 0.0;
		$total_out = 0.0;
		$movement_count = 0;
		$dates_applied = ($date_from !== '' || $date_to !== '');

		$applyItem = function () use ($location_id, $item_type, $item_ref_id, $variation_key) {
			$this->db
				->where('location_id', (int)$location_id)
				->where('item_type', $item_type)
				->where('item_ref_id', (int)$item_ref_id)
				->where('variation_key', $variation_key);
		};

		// Last qty_after at or before a datetime boundary
		$qtyAsOf = function ($beforeExclusive, $beforeInclusive) use ($applyItem) {
			$applyItem();
			$q = $this->db->select('qty_after')->from('inventory_stock_movements');
			if ($beforeExclusive !== null) {
				$q->where('created_at <', $beforeExclusive);
			}
			if ($beforeInclusive !== null) {
				$q->where('created_at <=', $beforeInclusive);
			}
			$row = $q->order_by('created_at', 'DESC')->order_by('id', 'DESC')->limit(1)->get()->row_array();
			return !empty($row) ? (float)$row['qty_after'] : null;
		};

		if ($dates_applied) {
			// Opening = stock on hand at the start of From date
			if ($date_from !== '') {
				$as_open = $qtyAsOf($date_from . ' 00:00:00', null);
				$opening = ($as_open !== null) ? $as_open : 0.0;
			} else {
				$opening = 0.0;
			}

			// Period IN / OUT
			$applyItem();
			$periodQ = $this->db
				->select('qty_delta')
				->from('inventory_stock_movements');
			if ($date_from !== '') {
				$periodQ->where('created_at >=', $date_from . ' 00:00:00');
			}
			if ($date_to !== '') {
				$periodQ->where('created_at <=', $date_to . ' 23:59:59');
			}
			$period_rows = $periodQ->get()->result_array();
			$movement_count = count($period_rows);
			foreach ($period_rows as $pr) {
				$d = (float)$pr['qty_delta'];
				if ($d >= 0) {
					$total_in += $d;
				} else {
					$total_out += abs($d);
				}
			}

			// Closing = stock on hand at the end of To date (or latest if To is empty)
			if ($date_to !== '') {
				$as_close = $qtyAsOf(null, $date_to . ' 23:59:59');
				$closing = ($as_close !== null) ? $as_close : $opening;
			} else {
				// From set, To empty → closing is current on-hand
				if ($fallback_current !== null) {
					$closing = (float)$fallback_current;
				} else {
					$as_close = $qtyAsOf(null, null);
					$closing = ($as_close !== null) ? $as_close : $opening;
				}
			}
		} else {
			// No date filter: opening = start of history, closing = current stock
			$applyItem();
			$first = $this->db
				->select('qty_before,qty_after,movement_type')
				->from('inventory_stock_movements')
				->order_by('created_at', 'ASC')
				->order_by('id', 'ASC')
				->limit(1)
				->get()
				->row_array();
			$opening_delta = 0.0;
			if (!empty($first)) {
				$ft = strtolower((string)$first['movement_type']);
				if (strpos($ft, 'opening') !== FALSE) {
					$opening = (float)$first['qty_after'];
					$opening_delta = max(0.0, (float)$first['qty_after'] - (float)$first['qty_before']);
				} else {
					$opening = (float)$first['qty_before'];
				}
			}

			$applyItem();
			$agg = $this->db
				->select('SUM(CASE WHEN qty_delta > 0 THEN qty_delta ELSE 0 END) AS total_in, SUM(CASE WHEN qty_delta < 0 THEN ABS(qty_delta) ELSE 0 END) AS total_out, COUNT(*) AS cnt', FALSE)
				->from('inventory_stock_movements')
				->get()
				->row_array();
			$total_in = !empty($agg['total_in']) ? (float)$agg['total_in'] : 0.0;
			$total_out = !empty($agg['total_out']) ? (float)$agg['total_out'] : 0.0;
			$movement_count = !empty($agg['cnt']) ? (int)$agg['cnt'] : 0;
			if ($opening_delta > 0) {
				$total_in = max(0.0, $total_in - $opening_delta);
			}

			if ($fallback_current !== null) {
				$closing = (float)$fallback_current;
			} else {
				$as_close = $qtyAsOf(null, null);
				if ($as_close !== null) {
					$closing = $as_close;
				} else {
					$applyItem();
					$snap = $this->db
						->select('qty_available')
						->from('inventory_stock_snapshot')
						->limit(1)
						->get()
						->row_array();
					$closing = !empty($snap['qty_available']) ? (float)$snap['qty_available'] : 0.0;
				}
			}
		}

		return array(
			'opening_qty' => $opening,
			'closing_qty' => $closing,
			'total_in' => $total_in,
			'total_out' => $total_out,
			'movement_count' => $movement_count
		);
	}

	public function stock_management_search_items()
	{
		header('Content-Type: application/json');
		if (!$this->checkFeatureAccess('stock_management')) {
			echo json_encode(array('status' => 'error', 'message' => 'Forbidden'));
			return;
		}
		$q = trim((string)$this->input->get('q', TRUE));
		$school_id = (int)$this->input->get('school_id', TRUE);
		$publisher_id = (int)$this->input->get('publisher_id', TRUE);
		$board_id = (int)$this->input->get('board_id', TRUE);
		$grade_age_type = trim((string)$this->input->get('grade_age_type', TRUE));
		$grade_id = (int)$this->input->get('grade_id', TRUE);
		$age_id = (int)$this->input->get('age_id', TRUE);
		$category_id = (int)$this->input->get('category_id', TRUE);
		$brand_id = (int)$this->input->get('brand_id', TRUE);
		$colour_id = (int)$this->input->get('colour_id', TRUE);
		$uniform_type_id = (int)$this->input->get('uniform_type_id', TRUE);
		$gender = strtolower(trim((string)$this->input->get('gender', TRUE)));
		$size = trim((string)$this->input->get('size', TRUE));
		$house_id = (int)$this->input->get('house_id', TRUE);
		$uniform_tag = trim((string)$this->input->get('uniform_tag', TRUE));
		if (!in_array($gender, array('male', 'female', 'unisex'), TRUE)) {
			$gender = '';
		}
		if (!in_array($uniform_tag, array('regular', 'PT'), TRUE)) {
			$uniform_tag = '';
		}
		$product_type = strtolower(trim((string)$this->input->get('product_type', TRUE)));
		$warehouse_id = (int)$this->input->get('warehouse_id', TRUE);
		$scope = strtolower(trim((string)$this->input->get('scope', TRUE)));
		$show_uniform = (bool)($this->checkFeatureAccess('uniforms') || $this->checkFeatureAccess('uniform'));
		$show_shoe = (bool)$this->checkFeatureAccess('shoes');
		$bookset_types = array('textbook', 'notebook', 'stationery', 'individual');
		$uniform_types = array('uniform', 'shoe');
		if (!in_array($scope, array('bookset', 'uniform'), TRUE)) {
			$scope = '';
		}

		$wh = $this->resolveVendorWarehouseLocation($warehouse_id);
		if ((int)$wh['location_id'] <= 0) {
			echo json_encode(array('status' => 'error', 'message' => 'Select a warehouse first.', 'items' => array()));
			return;
		}
		$location_id = (int)$wh['location_id'];
		$rows = $this->buildStockCatalogRows($location_id);
		$filtered = array();
		foreach ($rows as $row) {
			$row_ptype = strtolower((string)(isset($row['product_type']) ? $row['product_type'] : ''));
			if ($scope === 'uniform') {
				if (!in_array($row_ptype, $uniform_types, TRUE)) {
					continue;
				}
			} elseif ($scope === 'bookset') {
				if (!in_array($row_ptype, $bookset_types, TRUE)) {
					continue;
				}
			}
			if ($row_ptype === 'uniform' && !$show_uniform) {
				continue;
			}
			if ($row_ptype === 'shoe' && !$show_shoe) {
				continue;
			}
			if ($product_type !== '' && $row_ptype !== $product_type) {
				continue;
			}
			if ($school_id > 0 && (int)$row['school_id'] !== $school_id) {
				continue;
			}
			if ($publisher_id > 0 && (int)(isset($row['publisher_id']) ? $row['publisher_id'] : 0) !== $publisher_id) {
				continue;
			}
			if ($board_id > 0 && (int)(isset($row['board_id']) ? $row['board_id'] : 0) !== $board_id) {
				continue;
			}
			if ($uniform_type_id > 0 && (int)(isset($row['uniform_type_id']) ? $row['uniform_type_id'] : 0) !== $uniform_type_id) {
				continue;
			}
			if ($gender !== '') {
				$graw = strtolower((string)(isset($row['gender_raw']) ? $row['gender_raw'] : (isset($row['gender']) ? $row['gender'] : '')));
				$gparts = array_filter(array_map('trim', explode(',', $graw)));
				if (!in_array($gender, $gparts, TRUE)) {
					continue;
				}
			}
			if ($size !== '') {
				$vkey = trim((string)(isset($row['variation_key']) ? $row['variation_key'] : ''));
				if (strcasecmp($vkey, $size) !== 0) {
					continue;
				}
			}
			if ($house_id > 0) {
				$hids = isset($row['house_ids']) && is_array($row['house_ids']) ? $row['house_ids'] : array();
				if (!in_array($house_id, $hids, TRUE)) {
					continue;
				}
			}
			if ($uniform_tag !== '') {
				$tags = isset($row['uniform_tags']) && is_array($row['uniform_tags']) ? $row['uniform_tags'] : array();
				if (!in_array($uniform_tag, $tags, TRUE)) {
					continue;
				}
			}
			if ($grade_age_type !== '' && strtolower((string)(isset($row['grade_age_type']) ? $row['grade_age_type'] : '')) !== strtolower($grade_age_type)) {
				continue;
			}
			if ($grade_id > 0) {
				$grade_ids = isset($row['textbook_grade_ids']) && is_array($row['textbook_grade_ids']) ? $row['textbook_grade_ids'] : array();
				if (!in_array($grade_id, $grade_ids, TRUE)) {
					continue;
				}
			}
			if ($age_id > 0) {
				$age_ids = isset($row['textbook_age_ids']) && is_array($row['textbook_age_ids']) ? $row['textbook_age_ids'] : array();
				if (!in_array($age_id, $age_ids, TRUE)) {
					continue;
				}
			}
			if ($category_id > 0 && (int)(isset($row['category_id']) ? $row['category_id'] : 0) !== $category_id) {
				continue;
			}
			if ($brand_id > 0 && (int)(isset($row['brand_id']) ? $row['brand_id'] : 0) !== $brand_id) {
				continue;
			}
			if ($colour_id > 0 && (int)(isset($row['colour_id']) ? $row['colour_id'] : 0) !== $colour_id) {
				continue;
			}
			if ($q !== '') {
				$haystack = strtolower(
					(string)$row['product_name'] . ' ' .
					(string)$row['uniform_type_name'] . ' ' .
					(string)$row['variation_key'] . ' ' .
					(string)$row['gender'] . ' ' .
					(string)$row['school_name'] . ' ' .
					(string)$row['branch_name'] . ' ' .
					(string)$row['board_name'] . ' ' .
					(string)$row['grade_name'] . ' ' .
					(string)(isset($row['publisher_name']) ? $row['publisher_name'] : '') . ' ' .
					(string)(isset($row['category_name']) ? $row['category_name'] : '') . ' ' .
					(string)(isset($row['brand_name']) ? $row['brand_name'] : '') . ' ' .
					(string)(isset($row['colour_name']) ? $row['colour_name'] : '') . ' ' .
					(string)(isset($row['sku']) ? $row['sku'] : '') . ' ' .
					(string)(isset($row['isbn']) ? $row['isbn'] : '') . ' ' .
					(string)$row['item_ref_id'] . ' ' .
					(string)$row['item_type'] . ' ' .
					(string)(isset($row['product_type']) ? $row['product_type'] : '')
				);
				$terms = array_filter(explode(' ', strtolower($q)));
				$matches_all = true;
				foreach ($terms as $term) {
					if (strpos($haystack, $term) === FALSE) {
						$matches_all = false;
						break;
					}
				}
				if (!$matches_all) {
					continue;
				}
			}
			$filtered[] = $row;
			if (count($filtered) >= 250) {
				break;
			}
		}
		echo json_encode(array('status' => 'success', 'items' => $filtered));
	}

	public function stock_management_adjust()
	{
		if (!$this->checkFeatureAccess('stock_management')) {
			show_error('Forbidden', 403);
			return;
		}
		$item_type = trim((string)$this->input->post('item_type', TRUE));
		$item_ref_id = (int)$this->input->post('item_ref_id', TRUE);
		$variation_key = trim((string)$this->input->post('variation_key', TRUE));
		$school_id = (int)$this->input->post('school_id', TRUE);
		$branch_id = (int)$this->input->post('branch_id', TRUE);
		$operation = trim((string)$this->input->post('operation', TRUE));
		$qty = (float)$this->input->post('qty', TRUE);
		$remarks = trim((string)$this->input->post('remarks', TRUE));
		$warehouse_id = (int)$this->input->post('warehouse_id', TRUE);
		if ($variation_key === '') {
			$variation_key = 'default';
		}
		$wh = $this->resolveVendorWarehouseLocation($warehouse_id);
		if ((int)$wh['location_id'] <= 0) {
			$this->session->set_flashdata('error', 'Select a warehouse to adjust stock.');
			redirect('products/stock_management/update');
			return;
		}
		if ($item_type === '' || $item_ref_id <= 0 || $qty <= 0 || !in_array($operation, array('add', 'subtract'), TRUE)) {
			$this->session->set_flashdata('error', 'Invalid stock adjust input.');
			redirect('products/stock_management/update?warehouse_id=' . (int)$wh['warehouse_id']);
			return;
		}

		$school_id = $school_id > 0 ? (int)$school_id : 0;
		$branch_id = $branch_id > 0 ? (int)$branch_id : 0;

		$location_id = (int)$wh['location_id'];
		$before_qty = $this->getSnapshotQtyAtLocation($location_id, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id);
		$delta = ($operation === 'add') ? $qty : (-1 * $qty);
		$after_qty = $before_qty + $delta;
		if ($after_qty < 0) {
			$this->session->set_flashdata('error', 'Subtract quantity cannot exceed current stock.');
			redirect('products/stock_management/update?warehouse_id=' . (int)$wh['warehouse_id']);
			return;
		}

		if ($remarks === '') {
			$remarks = ($operation === 'subtract' ? 'Manual subtract' : 'Manual add') . ' (' . $wh['warehouse_name'] . ')';
		}

		$actor = $this->getStockMovementActorMeta();
		$this->db->trans_begin();
		$this->setSnapshotQty($location_id, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id, $after_qty);
		$this->db->insert('inventory_stock_movements', array(
			'movement_type' => $operation === 'add' ? 'manual_add' : 'manual_subtract',
			'external_ref' => 'manual_adjust:' . $operation . ':' . $item_type . ':' . $item_ref_id . ':' . $variation_key . ':' . microtime(TRUE),
			'location_id' => $location_id,
			'item_type' => $item_type,
			'item_ref_id' => $item_ref_id,
			'variation_key' => $variation_key,
			'school_id' => $school_id,
			'branch_id' => $branch_id,
			'qty_delta' => $delta,
			'qty_before' => $before_qty,
			'qty_after' => $after_qty,
			'actor_type' => $actor['actor_type'],
			'actor_id' => (int)$actor['actor_id'],
			'remarks' => $remarks
		));
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Failed to update stock.');
		} else {
			$this->db->trans_commit();
			$this->session->set_flashdata('success', 'Stock updated successfully for ' . $wh['warehouse_name'] . '.');
		}
		redirect('products/stock_management?warehouse_id=' . (int)$wh['warehouse_id']);
	}

	public function stock_management_adjust_bulk()
	{
		if (!$this->checkFeatureAccess('stock_management')) {
			show_error('Forbidden', 403);
			return;
		}

		$warehouse_id = (int)$this->input->post('warehouse_id', TRUE);
		$wh = $this->resolveVendorWarehouseLocation($warehouse_id);
		if ((int)$wh['location_id'] <= 0) {
			$this->session->set_flashdata('error', 'Select a warehouse to adjust stock.');
			redirect('products/stock_management/update');
			return;
		}

		$adjustments = $this->input->post('adjustments');
		if (empty($adjustments) || !is_array($adjustments)) {
			$this->session->set_flashdata('error', 'No selected items for stock update.');
			redirect('products/stock_management/update?warehouse_id=' . (int)$wh['warehouse_id']);
			return;
		}

		$location_id = (int)$wh['location_id'];
		$updated_count = 0;

		$this->db->trans_begin();
		foreach ($adjustments as $adj)
		{
			if (!is_array($adj)) {
				continue;
			}
			$item_type = isset($adj['item_type']) ? trim((string)$adj['item_type']) : '';
			$item_ref_id = isset($adj['item_ref_id']) ? (int)$adj['item_ref_id'] : 0;
			$variation_key = isset($adj['variation_key']) ? trim((string)$adj['variation_key']) : 'default';
			$school_id = isset($adj['school_id']) ? (int)$adj['school_id'] : 0;
			$branch_id = isset($adj['branch_id']) ? (int)$adj['branch_id'] : 0;
			$operation = isset($adj['operation']) ? trim((string)$adj['operation']) : '';
			$qty = isset($adj['qty']) ? (float)$adj['qty'] : 0;
			$remarks = isset($adj['remarks']) ? trim((string)$adj['remarks']) : '';
			if ($variation_key === '') {
				$variation_key = 'default';
			}
			if ($remarks === '') {
				$remarks = ($operation === 'subtract' ? 'Manual subtract' : 'Manual add') . ' (' . $wh['warehouse_name'] . ')';
			}
			$school_id = $school_id > 0 ? (int)$school_id : 0;
			$branch_id = $branch_id > 0 ? (int)$branch_id : 0;
			if ($item_type === '' || $item_ref_id <= 0 || $qty <= 0 || !in_array($operation, array('add', 'subtract'), TRUE)) {
				continue;
			}

			$before_qty = $this->getSnapshotQtyAtLocation($location_id, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id);
			$delta = ($operation === 'add') ? $qty : (-1 * $qty);
			$after_qty = $before_qty + $delta;
			if ($after_qty < 0) {
				continue;
			}

			$actor = $this->getStockMovementActorMeta();
			$this->setSnapshotQty($location_id, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id, $after_qty);
			$this->db->insert('inventory_stock_movements', array(
				'movement_type' => $operation === 'add' ? 'manual_add' : 'manual_subtract',
				'external_ref' => 'manual_adjust_bulk:' . $operation . ':' . $item_type . ':' . $item_ref_id . ':' . $variation_key . ':' . microtime(TRUE),
				'location_id' => $location_id,
				'item_type' => $item_type,
				'item_ref_id' => $item_ref_id,
				'variation_key' => $variation_key,
				'school_id' => $school_id,
				'branch_id' => $branch_id,
				'qty_delta' => $delta,
				'qty_before' => $before_qty,
				'qty_after' => $after_qty,
				'actor_type' => $actor['actor_type'],
				'actor_id' => (int)$actor['actor_id'],
				'remarks' => $remarks
			));
			$updated_count++;
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Failed to update selected stock rows.');
			redirect('products/stock_management/update?warehouse_id=' . (int)$wh['warehouse_id']);
			return;
		}
		$this->db->trans_commit();
		$this->session->set_flashdata('success', 'Updated stock for ' . $updated_count . ' item(s) at ' . $wh['warehouse_name'] . '.');
		redirect('products/stock_management?warehouse_id=' . (int)$wh['warehouse_id']);
	}

	/**
	 * AJAX: how many Bookset-with-Product sets can be made from warehouse stock.
	 */
	public function stock_management_bookset_predictions()
	{
		header('Content-Type: application/json');
		if (!$this->checkFeatureAccess('stock_management')) {
			echo json_encode(array('status' => 'error', 'message' => 'Forbidden'));
			return;
		}

		// Accept multi warehouse: warehouse_ids[] / warehouse_ids / comma list / legacy warehouse_id
		$warehouse_ids = array();
		$raw_ids = $this->input->get('warehouse_ids');
		if ($raw_ids === NULL) {
			$raw_ids = $this->input->get('warehouse_ids[]');
		}
		if (is_array($raw_ids)) {
			foreach ($raw_ids as $rid) {
				$warehouse_ids[] = (int)$rid;
			}
		} elseif (is_string($raw_ids) && trim($raw_ids) !== '') {
			foreach (explode(',', $raw_ids) as $rid) {
				$warehouse_ids[] = (int)trim($rid);
			}
		}
		$legacy_wid = (int)$this->input->get('warehouse_id', TRUE);
		if ($legacy_wid > 0) {
			$warehouse_ids[] = $legacy_wid;
		}
		$warehouse_ids = array_values(array_unique(array_filter($warehouse_ids, function ($id) {
			return (int)$id > 0;
		})));

		$filter_school_id = (int)$this->input->get('school_id', TRUE);
		$filter_board_id = (int)$this->input->get('board_id', TRUE);
		$filter_grade_id = (int)$this->input->get('grade_id', TRUE);

		if (empty($warehouse_ids) || $filter_school_id <= 0) {
			echo json_encode(array(
				'status' => 'error',
				'message' => 'Select Warehouse and School first.',
				'require_filters' => TRUE
			));
			return;
		}

		if (!$this->db->table_exists('erp_purchase_warehouses')) {
			echo json_encode(array('status' => 'error', 'message' => 'Warehouses not available'));
			return;
		}

		$allowed_wh = array();
		foreach ($this->getActiveWarehousesForVendor() as $aw) {
			$allowed_wh[(int)$aw['id']] = (string)$aw['name'];
		}
		$warehouses = array();
		foreach ($warehouse_ids as $wid) {
			$wid = (int)$wid;
			if ($wid <= 0 || !isset($allowed_wh[$wid])) {
				continue;
			}
			$warehouses[] = array(
				'id' => $wid,
				'warehouse_name' => $allowed_wh[$wid],
				'status' => 1
			);
		}
		if (empty($warehouses)) {
			echo json_encode(array('status' => 'error', 'message' => 'Warehouse not found or not assigned to you'));
			return;
		}

		$location_ids = array();
		$warehouse_names = array();
		foreach ($warehouses as $wh) {
			$lid = $this->getOrCreateWarehouseLocationId((int)$wh['id'], (string)$wh['warehouse_name']);
			if ($lid > 0) {
				$location_ids[] = $lid;
			}
			$warehouse_names[] = (string)$wh['warehouse_name'];
		}
		$location_ids = array_values(array_unique($location_ids));
		if (empty($location_ids)) {
			echo json_encode(array('status' => 'error', 'message' => 'Stock location missing'));
			return;
		}

		$warehouse_label = implode(', ', $warehouse_names);
		$warehouse_id = (int)$warehouses[0]['id'];

		$use_booksets = $this->db->table_exists('erp_booksets');
		$booksets = array();
		if ($use_booksets) {
			$bq = $this->db
				->select('bs.id, bs.bookset_name, bs.has_products, s.school_name, b.board_name, tg.name AS grade_name')
				->from('erp_booksets bs')
				->join('erp_schools s', 's.id = bs.school_id', 'left')
				->join('erp_school_boards b', 'b.id = bs.board_id', 'left')
				->join('erp_textbook_grades tg', 'tg.id = bs.grade_id', 'left')
				->where('bs.vendor_id', (int)$this->current_vendor['id'])
				->where('bs.has_products', 1)
				->where('bs.school_id', $filter_school_id);
			if ($filter_board_id > 0) {
				$bq->where('bs.board_id', $filter_board_id);
			}
			if ($filter_grade_id > 0) {
				$bq->where('bs.grade_id', $filter_grade_id);
			}
			$booksets = $bq->order_by('bs.bookset_name', 'ASC')->get()->result_array();
		} elseif ($this->db->table_exists('erp_bookset_packages')) {
			// Legacy: packages marked with_product
			$bq = $this->db
				->select('bp.id, bp.package_name AS bookset_name, 1 AS has_products, s.school_name, b.board_name, tg.name AS grade_name')
				->from('erp_bookset_packages bp')
				->join('erp_schools s', 's.id = bp.school_id', 'left')
				->join('erp_school_boards b', 'b.id = bp.board_id', 'left')
				->join('erp_textbook_grades tg', 'tg.id = bp.grade_id', 'left')
				->where('bp.vendor_id', (int)$this->current_vendor['id'])
				->where('bp.with_product', 1)
				->where('bp.school_id', $filter_school_id);
			if ($filter_board_id > 0) {
				$bq->where('bp.board_id', $filter_board_id);
			}
			if ($filter_grade_id > 0) {
				$bq->where('bp.grade_id', $filter_grade_id);
			}
			$booksets = $bq->order_by('bp.package_name', 'ASC')->get()->result_array();
		}

		// Preload erp_products map: type|legacy_id => erp_products.id
		$legacy_map = array();
		if ($this->db->table_exists('erp_products')) {
			$pq = $this->db->select('id,type,legacy_id,legacy_table,product_name')
				->from('erp_products')
				->where('vendor_id', (int)$this->current_vendor['id']);
			if ($this->db->field_exists('is_deleted', 'erp_products')) {
				$pq->group_start()
					->where('is_deleted', 0)
					->or_where('is_deleted IS NULL', null, FALSE)
					->group_end();
			}
			$rows = $pq->get()->result_array();
			foreach ($rows as $r) {
				$ptype = strtolower((string)$r['type']);
				$lid = (int)$r['legacy_id'];
				if ($lid > 0 && $ptype !== '') {
					$legacy_map[$ptype . '|' . $lid] = array(
						'erp_product_id' => (int)$r['id'],
						'product_name' => (string)$r['product_name']
					);
				}
			}
		}
		$has_is_it = $this->db->table_exists('erp_bookset_package_products')
			&& $this->db->field_exists('is_it', 'erp_bookset_package_products');

		$predictions = array();
		foreach ($booksets as $bs) {
			$bookset_id = (int)$bs['id'];
			$packages = array();
			$components = array();

			$all_products = array();
			if ($use_booksets && $this->db->table_exists('erp_bookset_packages')) {
				$packages = $this->db->select('id,package_name')->from('erp_bookset_packages')
					->where('bookset_id', $bookset_id)->get()->result_array();
				$package_ids = array();
				foreach ($packages as $p) {
					$package_ids[] = (int)$p['id'];
				}
				if (!empty($package_ids) && $this->db->table_exists('erp_bookset_package_products')) {
					$sel = 'package_id,product_type,product_id,display_name,quantity,status';
					if ($has_is_it) {
						$sel .= ',is_it';
					}
					$prods = $this->db->select($sel)
						->from('erp_bookset_package_products')
						->where_in('package_id', $package_ids)
						->where('status', 'active')
						->get()->result_array();
					foreach ($prods as $pr) {
						$all_products[] = $pr;
						$is_it = strtolower(trim((string)(isset($pr['is_it']) ? $pr['is_it'] : 'mandatory')));
						// Optional package lines do not block complete-set can_make
						if ($is_it === 'optional') {
							continue;
						}
						$components[] = $pr;
					}
				}
			} elseif (!$use_booksets && $this->db->table_exists('erp_bookset_package_products')) {
				$packages = array(array('id' => $bookset_id, 'package_name' => (string)$bs['bookset_name']));
				$sel = 'package_id,product_type,product_id,display_name,quantity,status';
				if ($has_is_it) {
					$sel .= ',is_it';
				}
				$prods = $this->db->select($sel)
					->from('erp_bookset_package_products')
					->where('package_id', $bookset_id)
					->where('status', 'active')
					->get()->result_array();
				foreach ($prods as $pr) {
					$all_products[] = $pr;
					$is_it = strtolower(trim((string)(isset($pr['is_it']) ? $pr['is_it'] : 'mandatory')));
					if ($is_it === 'optional') {
						continue;
					}
					$components[] = $pr;
				}
			}

			$can_make = null;
			// Items = all active package product lines (same as bookset list), including optional
			$product_count = count($all_products);

			$resolve_item_name = function($pr) use ($legacy_map) {
				$iname = trim((string)(!empty($pr['display_name']) ? $pr['display_name'] : ''));
				if ($iname !== '') {
					return $iname;
				}
				$ptype = strtolower((string)$pr['product_type']);
				$pid = (int)$pr['product_id'];
				$key = $ptype . '|' . $pid;
				if (isset($legacy_map[$key]['product_name']) && $legacy_map[$key]['product_name'] !== '') {
					return (string)$legacy_map[$key]['product_name'];
				}
				return $ptype !== '' ? ($ptype . ' #' . $pid) : ('Item #' . $pid);
			};

			// Warehouse stock + identity per product key (cached for this bookset)
			$stock_by_key = array();
			$resolve_stock = function($pr) use (&$stock_by_key, $legacy_map, $location_ids, $resolve_item_name) {
				$ptype = strtolower((string)$pr['product_type']);
				$pid = (int)$pr['product_id'];
				$key = $ptype . '|' . $pid;
				if (isset($stock_by_key[$key])) {
					return $stock_by_key[$key];
				}
				$map = isset($legacy_map[$key]) ? $legacy_map[$key] : null;
				$erp_id = $map ? (int)$map['erp_product_id'] : 0;
				$available = 0.0;
				if ($erp_id > 0) {
					$available = $this->getSnapshotQtyAtLocations($location_ids, 'book', $erp_id, 'default', 0, 0);
				}
				$stock_by_key[$key] = array(
					'name' => $resolve_item_name($pr),
					'erp_product_id' => $erp_id,
					'available' => (int)round($available)
				);
				return $stock_by_key[$key];
			};
			$resolve_stock = $resolve_stock->bindTo($this, $this);

			if (empty($components)) {
				$can_make = 0;
			} else {
				// Aggregate same product across packages (sum required qty) for can_make only
				$need = array();
				foreach ($components as $c) {
					$ptype = strtolower((string)$c['product_type']);
					$pid = (int)$c['product_id'];
					$req = max(1, (int)$c['quantity']);
					$key = $ptype . '|' . $pid;
					if (!isset($need[$key])) {
						$need[$key] = array(
							'product_type' => $ptype,
							'product_id' => $pid,
							'required' => 0,
							'row' => $c
						);
					}
					$need[$key]['required'] += $req;
				}

				foreach ($need as $key => $n) {
					$stock = $resolve_stock($n['row']);
					$available = (float)$stock['available'];
					$possible = ($n['required'] > 0) ? (int)floor($available / $n['required']) : 0;
					if ($can_make === null || $possible < $can_make) {
						$can_make = $possible;
					}
				}
				if ($can_make === null) {
					$can_make = 0;
				}
			}

			$items_by_package = array();
			foreach ($all_products as $pr) {
				$pkg_id = (int)$pr['package_id'];
				if (!isset($items_by_package[$pkg_id])) {
					$items_by_package[$pkg_id] = array();
				}
				$req = max(1, (int)(isset($pr['quantity']) ? $pr['quantity'] : 1));
				$is_it = strtolower(trim((string)(isset($pr['is_it']) ? $pr['is_it'] : 'mandatory')));
				$optional = ($is_it === 'optional');
				$stock = $resolve_stock($pr);
				$available = (int)$stock['available'];
				$possible = $req > 0 ? (int)floor($available / $req) : 0;
				$items_by_package[$pkg_id][] = array(
					'name' => $stock['name'],
					'required' => $req,
					'available' => $available,
					'possible' => $possible,
					'optional' => $optional,
					'shortfall' => max(0, $req - $available)
				);
			}

			$packages_detail = array();
			$package_names = array();
			$item_names = array();
			$seen_items = array();
			foreach ($packages as $p) {
				$pkg_id = (int)$p['id'];
				$pname = trim((string)(isset($p['package_name']) ? $p['package_name'] : ''));
				if ($pname === '') {
					$pname = 'Package #' . $pkg_id;
				}
				$pkg_items = isset($items_by_package[$pkg_id]) ? $items_by_package[$pkg_id] : array();

				// Predicted sets for this package: mandatory items limit first;
				// if package is all-optional, still show availability from optional stock.
				$pkg_can_make = null;
				$opt_can_make = null;
				$has_mandatory = FALSE;
				foreach ($pkg_items as $item) {
					$possible = isset($item['possible']) ? (int)$item['possible'] : 0;
					if (!empty($item['optional'])) {
						if ($opt_can_make === null || $possible < $opt_can_make) {
							$opt_can_make = $possible;
						}
						continue;
					}
					$has_mandatory = TRUE;
					if ($pkg_can_make === null || $possible < $pkg_can_make) {
						$pkg_can_make = $possible;
					}
				}
				if ($has_mandatory) {
					$pkg_can_make = ($pkg_can_make === null) ? 0 : (int)$pkg_can_make;
				} else {
					$pkg_can_make = ($opt_can_make === null) ? 0 : (int)$opt_can_make;
				}

				$packages_detail[] = array(
					'package_id' => $pkg_id,
					'package_name' => $pname,
					'items' => $pkg_items,
					'item_count' => count($pkg_items),
					'can_make' => (int)$pkg_can_make,
					'instock' => (int)$pkg_can_make,
					'all_optional' => !$has_mandatory && !empty($pkg_items)
				);
				$package_names[] = $pname;
				foreach ($pkg_items as $item) {
					$iname = is_array($item) ? (string)$item['name'] : (string)$item;
					$ik = strtolower($iname);
					if (isset($seen_items[$ik])) {
						continue;
					}
					$seen_items[$ik] = TRUE;
					$item_names[] = $iname;
				}
			}

			$predictions[] = array(
				'bookset_id' => $bookset_id,
				'bookset_name' => (string)$bs['bookset_name'],
				'school_name' => !empty($bs['school_name']) ? (string)$bs['school_name'] : '-',
				'board_name' => !empty($bs['board_name']) ? (string)$bs['board_name'] : '-',
				'grade_name' => !empty($bs['grade_name']) ? (string)$bs['grade_name'] : '-',
				'package_count' => count($packages),
				'product_count' => $product_count,
				'package_names' => $package_names,
				'item_names' => $item_names,
				'packages_detail' => $packages_detail,
				'can_make' => (int)$can_make,
				'instock' => (int)$can_make
			);
		}

		// Highest makeable first
		usort($predictions, function ($a, $b) {
			if ($a['can_make'] === $b['can_make']) {
				return strcmp($a['bookset_name'], $b['bookset_name']);
			}
			return ($a['can_make'] < $b['can_make']) ? 1 : -1;
		});

		echo json_encode(array(
			'status' => 'success',
			'warehouse_id' => $warehouse_id,
			'warehouse_ids' => $warehouse_ids,
			'warehouse_name' => $warehouse_label,
			'school_id' => $filter_school_id,
			'board_id' => $filter_board_id,
			'grade_id' => $filter_grade_id,
			'predictions' => $predictions,
			'count' => count($predictions)
		));
	}

	/**
	 * Warehouse ↔ warehouse stock transfer list.
	 */
	public function stock_transfer()
	{
		if (!$this->checkFeatureAccess('stock_management')) {
			redirect('dashboard');
			return;
		}
		if (!$this->db->table_exists('inventory_stock_snapshot') || !$this->db->table_exists('inventory_locations')) {
			$this->session->set_flashdata('error', 'Stock tables are not ready.');
			redirect('products/stock_management');
			return;
		}

		$warehouses = $this->getStockTransferWarehouses();
		$recent = $this->getRecentStockTransfers(60);

		$data['title'] = 'Stock Transfer - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['warehouses'] = $warehouses;
		$data['warehouse_count'] = count($warehouses);
		$data['recent_transfers'] = $recent;
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Stock Management', 'url' => base_url('products/stock_management')),
			array('label' => 'Stock Transfer', 'active' => true)
		);
		$data['content'] = $this->load->view('vendor/products/stock_transfer', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	public function stock_transfer_create()
	{
		if (!$this->checkFeatureAccess('stock_management')) {
			redirect('dashboard');
			return;
		}
		if (!$this->db->table_exists('inventory_stock_snapshot') || !$this->db->table_exists('inventory_locations')) {
			$this->session->set_flashdata('error', 'Stock tables are not ready.');
			redirect('products/stock_transfer');
			return;
		}

		$warehouses = $this->getStockTransferWarehouses();
		$data['title'] = 'New Stock Transfer - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['warehouses'] = $warehouses;
		$data['has_uniform_feature'] = (bool)(
			$this->checkFeatureAccess('uniforms')
			|| $this->checkFeatureAccess('uniform')
			|| $this->checkFeatureAccess('cloths')
			|| $this->checkFeatureAccess('shoes')
		);
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Stock Transfer', 'url' => base_url('products/stock_transfer')),
			array('label' => 'New Transfer', 'active' => true)
		);
		$data['content'] = $this->load->view('vendor/products/stock_transfer_form', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Active warehouses available for stock transfer.
	 *
	 * @return array
	 */
	private function getStockTransferWarehouses()
	{
		$warehouses = array();
		foreach ($this->getActiveWarehousesForVendor() as $w) {
			$wid = (int)$w['id'];
			if ($wid <= 0) {
				continue;
			}
			$warehouses[] = array(
				'key' => 'wh:' . $wid,
				'id' => $wid,
				'name' => (string)$w['name'],
				'location_id' => $this->getOrCreateWarehouseLocationId($wid, (string)$w['name'])
			);
		}
		return $warehouses;
	}

	/**
	 * Recent warehouse transfer movement lines for the list page.
	 *
	 * @param	int	$limit
	 * @return	array
	 */
	private function getRecentStockTransfers($limit = 40)
	{
		$recent = array();
		if (!$this->db->table_exists('inventory_stock_movements')) {
			return $recent;
		}
		$limit = max(10, (int)$limit);
		// Fetch movement lines, then group into one row per transfer batch.
		$moves = $this->db
			->select('m.id,m.movement_type,m.external_ref,m.item_type,m.item_ref_id,m.variation_key,m.qty_delta,m.remarks,m.created_at,m.location_id,m.actor_type,m.actor_id,l.name AS location_name')
			->from('inventory_stock_movements m')
			->join('inventory_locations l', 'l.id = m.location_id', 'left')
			->group_start()
				->like('m.movement_type', 'warehouse_transfer', 'after')
				->or_like('m.external_ref', 'WHTR:', 'after')
			->group_end()
			->order_by('m.id', 'DESC')
			->limit(max(80, $limit * 8))
			->get()
			->result_array();

		$book_ids = array();
		$uniform_ids = array();
		foreach ($moves as $mv) {
			$type = strtolower((string)$mv['item_type']);
			$id = (int)$mv['item_ref_id'];
			if ($id <= 0) {
				continue;
			}
			if ($type === 'uniform') {
				$uniform_ids[] = $id;
			} else {
				$book_ids[] = $id;
			}
		}
		$product_names = array();
		$book_ids = array_values(array_unique(array_filter($book_ids)));
		$uniform_ids = array_values(array_unique(array_filter($uniform_ids)));
		if (!empty($book_ids) && $this->db->table_exists('erp_products')) {
			foreach ($this->db->select('id,product_name')->from('erp_products')->where_in('id', $book_ids)->get()->result_array() as $p) {
				$product_names['book|' . (int)$p['id']] = (string)$p['product_name'];
				$product_names[(int)$p['id']] = (string)$p['product_name'];
			}
		}
		if (!empty($uniform_ids) && $this->db->table_exists('erp_uniforms')) {
			foreach ($this->db->select('id,product_name')->from('erp_uniforms')->where_in('id', $uniform_ids)->get()->result_array() as $p) {
				$product_names['uniform|' . (int)$p['id']] = (string)$p['product_name'];
			}
		}

		$actor_pairs = array();
		foreach ($moves as $mv) {
			$actor_pairs[] = array(
				'actor_type' => isset($mv['actor_type']) ? $mv['actor_type'] : '',
				'actor_id' => isset($mv['actor_id']) ? (int)$mv['actor_id'] : 0
			);
		}
		$actor_labels = $this->buildStockActorLabelMap($actor_pairs);

		$groups = array();
		foreach ($moves as $mv) {
			$ref = (string)$mv['external_ref'];
			$batch_key = '';
			if (preg_match('/^(WHTR:\d+:\d+-\d+)/', $ref, $rm)) {
				$batch_key = $rm[1];
			} else {
				// Fallback: same second + actor + product pair when ref is missing.
				$batch_key = 'LEGACY:' . (!empty($mv['created_at']) ? date('YmdHis', strtotime($mv['created_at'])) : '0')
					. ':' . (isset($mv['actor_type']) ? $mv['actor_type'] : '')
					. ':' . (isset($mv['actor_id']) ? (int)$mv['actor_id'] : 0);
			}

			$type = strtolower((string)$mv['item_type']);
			$ref_id = (int)$mv['item_ref_id'];
			$name_key = $type . '|' . $ref_id;
			$pname = isset($product_names[$name_key])
				? $product_names[$name_key]
				: (isset($product_names[$ref_id]) ? $product_names[$ref_id] : ('#' . $ref_id));
			$actor_type = strtolower(trim((string)(isset($mv['actor_type']) ? $mv['actor_type'] : '')));
			$actor_id = isset($mv['actor_id']) ? (int)$mv['actor_id'] : 0;
			$actor_key = $actor_type . '|' . $actor_id;
			$dir = ((float)$mv['qty_delta'] >= 0) ? 'IN' : 'OUT';
			$qty = abs((float)$mv['qty_delta']);
			$loc = !empty($mv['location_name']) ? (string)$mv['location_name'] : '-';
			$remarks_raw = trim((string)$mv['remarks']);
			$note = $remarks_raw;
			$peer = '';
			if (preg_match('/^(.*?)\s*(→|←|->|<-)\s*(.+)$/u', $remarks_raw, $pm)) {
				$note = trim($pm[1]);
				$peer = trim($pm[3]);
			}
			if ($note === '' || strcasecmp($note, 'Warehouse stock transfer') === 0) {
				$note = '';
			}

			if (!isset($groups[$batch_key])) {
				$groups[$batch_key] = array(
					'batch_key' => $batch_key,
					'created_at_raw' => !empty($mv['created_at']) ? (string)$mv['created_at'] : '',
					'created_at' => !empty($mv['created_at']) ? date('d-m-Y h:i A', strtotime($mv['created_at'])) : '-',
					'from_name' => '',
					'to_name' => '',
					'note' => $note,
					'actor' => isset($actor_labels[$actor_key]) ? $actor_labels[$actor_key] : $this->stockActorTypeFallback($actor_type),
					'items' => array(),
					'item_keys' => array(),
					'total_qty' => 0,
					'max_id' => (int)$mv['id']
				);
			}

			if ($dir === 'OUT') {
				if ($groups[$batch_key]['from_name'] === '') {
					$groups[$batch_key]['from_name'] = $loc;
				}
				if ($peer !== '' && $groups[$batch_key]['to_name'] === '') {
					$groups[$batch_key]['to_name'] = $peer;
				}
			} else {
				if ($groups[$batch_key]['to_name'] === '') {
					$groups[$batch_key]['to_name'] = $loc;
				}
				if ($peer !== '' && $groups[$batch_key]['from_name'] === '') {
					$groups[$batch_key]['from_name'] = $peer;
				}
			}

			if ($note !== '' && $groups[$batch_key]['note'] === '') {
				$groups[$batch_key]['note'] = $note;
			}
			if ((int)$mv['id'] > (int)$groups[$batch_key]['max_id']) {
				$groups[$batch_key]['max_id'] = (int)$mv['id'];
				$groups[$batch_key]['created_at_raw'] = !empty($mv['created_at']) ? (string)$mv['created_at'] : $groups[$batch_key]['created_at_raw'];
				$groups[$batch_key]['created_at'] = !empty($mv['created_at']) ? date('d-m-Y h:i A', strtotime($mv['created_at'])) : $groups[$batch_key]['created_at'];
			}

			// One product line per batch (prefer OUT so IN/OUT are not duplicated).
			$item_key = $type . '|' . $ref_id . '|' . (!empty($mv['variation_key']) ? (string)$mv['variation_key'] : 'default');
			$item_row = array(
				'product_name' => $pname,
				'item_type' => $type !== '' ? $type : '-',
				'item_ref_id' => $ref_id,
				'variation_key' => !empty($mv['variation_key']) ? (string)$mv['variation_key'] : 'default',
				'qty' => $qty,
				'remarks' => $note,
				'remarks_full' => $remarks_raw !== '' ? $remarks_raw : '-'
			);
			if (!isset($groups[$batch_key]['item_keys'][$item_key])) {
				$groups[$batch_key]['item_keys'][$item_key] = $dir;
				$groups[$batch_key]['items'][$item_key] = $item_row;
			} elseif ($dir === 'OUT' && $groups[$batch_key]['item_keys'][$item_key] !== 'OUT') {
				$groups[$batch_key]['item_keys'][$item_key] = 'OUT';
				$groups[$batch_key]['items'][$item_key] = $item_row;
			}
		}

		foreach ($groups as $gk => $g) {
			$groups[$gk]['items'] = array_values($g['items']);
		}

		foreach ($groups as $gk => $g) {
			$total = 0;
			foreach ($g['items'] as $it) {
				$total += (float)$it['qty'];
			}
			$groups[$gk]['total_qty'] = $total;
			$groups[$gk]['item_count'] = count($g['items']);
			unset($groups[$gk]['item_keys']);
		}

		$groups = array_values($groups);
		usort($groups, function ($a, $b) {
			$ai = isset($a['max_id']) ? (int)$a['max_id'] : 0;
			$bi = isset($b['max_id']) ? (int)$b['max_id'] : 0;
			if ($ai === $bi) {
				return 0;
			}
			return ($ai < $bi) ? 1 : -1;
		});

		return array_slice($groups, 0, $limit);
	}

	public function stock_transfer_search()
	{
		if (!$this->checkFeatureAccess('stock_management')) {
			echo json_encode(array('status' => 'error', 'message' => 'Forbidden'));
			return;
		}
		$q = trim((string)$this->input->get('q', TRUE));
		$from_key = trim((string)$this->input->get('from_key', TRUE));
		$in_stock_only = ((int)$this->input->get('in_stock_only') === 1);
		$location_id = $this->resolveTransferLocationId($from_key);
		if ($location_id <= 0) {
			echo json_encode(array('status' => 'error', 'message' => 'Select a from warehouse'));
			return;
		}

		$rows = $this->buildStockCatalogRows($location_id);
		$filtered = array();
		foreach ($rows as $row) {
			if ($q !== '') {
				$hay = strtolower(
					(string)$row['product_name'] . ' ' .
					(string)$row['uniform_type_name'] . ' ' .
					(string)$row['variation_key'] . ' ' .
					(string)$row['school_name'] . ' ' .
					(string)$row['item_ref_id'] . ' ' .
					(string)(isset($row['product_type']) ? $row['product_type'] : '') . ' ' .
					(string)(isset($row['item_type']) ? $row['item_type'] : '')
				);
				$ok = true;
				foreach (array_filter(explode(' ', strtolower($q))) as $term) {
					if (strpos($hay, $term) === FALSE) {
						$ok = false;
						break;
					}
				}
				if (!$ok) {
					continue;
				}
			}
			$school_id = isset($row['school_id']) ? (int)$row['school_id'] : 0;
			$branch_id = isset($row['branch_id']) ? (int)$row['branch_id'] : 0;
			$qty = $this->getSnapshotQtyAtLocation(
				$location_id,
				(string)$row['item_type'],
				(int)$row['item_ref_id'],
				(string)$row['variation_key'],
				$school_id,
				$branch_id
			);
			if ($in_stock_only && $qty <= 0) {
				continue;
			}
			$row['qty_available'] = $qty;
			$filtered[] = $row;
		}
		usort($filtered, function ($a, $b) {
			$qa = (float)$a['qty_available'];
			$qb = (float)$b['qty_available'];
			if ($qa === $qb) {
				return strcmp((string)$a['product_name'], (string)$b['product_name']);
			}
			return ($qa < $qb) ? 1 : -1;
		});
		echo json_encode(array('status' => 'success', 'items' => $filtered));
	}

	public function stock_transfer_save()
	{
		if (!$this->checkFeatureAccess('stock_management')) {
			show_error('Forbidden', 403);
			return;
		}
		$from_key = trim((string)$this->input->post('from_key', TRUE));
		$to_key = trim((string)$this->input->post('to_key', TRUE));
		$remarks = trim((string)$this->input->post('remarks', TRUE));
		$items = $this->input->post('items');
		if ($remarks === '') {
			$remarks = 'Warehouse stock transfer';
		}
		if ($from_key === '' || $to_key === '' || $from_key === $to_key) {
			$this->session->set_flashdata('error', 'Select different From and To warehouses.');
			redirect('products/stock_transfer/create');
			return;
		}
		if (empty($items) || !is_array($items)) {
			$this->session->set_flashdata('error', 'Add at least one product to transfer.');
			redirect('products/stock_transfer/create');
			return;
		}

		$from_location_id = $this->resolveTransferLocationId($from_key);
		$to_location_id = $this->resolveTransferLocationId($to_key);
		if ($from_location_id <= 0 || $to_location_id <= 0 || $from_location_id === $to_location_id) {
			$this->session->set_flashdata('error', 'Invalid warehouse selection.');
			redirect('products/stock_transfer/create');
			return;
		}

		$from_name = $this->getLocationNameById($from_location_id);
		$to_name = $this->getLocationNameById($to_location_id);
		$transfer_ref = 'WHTR:' . date('YmdHis') . ':' . $from_location_id . '-' . $to_location_id;
		$moved = 0;

		$this->db->trans_begin();
		foreach ($items as $it) {
			if (!is_array($it)) {
				continue;
			}
			$item_type = isset($it['item_type']) ? trim((string)$it['item_type']) : '';
			$item_ref_id = isset($it['item_ref_id']) ? (int)$it['item_ref_id'] : 0;
			$variation_key = isset($it['variation_key']) ? trim((string)$it['variation_key']) : 'default';
			$school_id = isset($it['school_id']) ? (int)$it['school_id'] : 0;
			$branch_id = isset($it['branch_id']) ? (int)$it['branch_id'] : 0;
			$qty = isset($it['qty']) ? (float)$it['qty'] : 0;
			if ($variation_key === '') {
				$variation_key = 'default';
			}
			if ($item_type === '' || $item_ref_id <= 0 || $qty <= 0) {
				continue;
			}

			$from_qty = $this->getSnapshotQtyAtLocation($from_location_id, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id);
			if ($from_qty < $qty) {
				$this->db->trans_rollback();
				$this->session->set_flashdata('error', 'Insufficient stock for transfer (available ' . (int)$from_qty . ').');
				redirect('products/stock_transfer/create');
				return;
			}
			$to_qty = $this->getSnapshotQtyAtLocation($to_location_id, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id);

			$this->setSnapshotQty($from_location_id, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id, $from_qty - $qty);
			$this->setSnapshotQty($to_location_id, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id, $to_qty + $qty);

			$line_ref = substr($transfer_ref . ':' . $item_type . ':' . $item_ref_id . ':' . microtime(TRUE), 0, 120);
			$out_remark = $remarks . ' → ' . $to_name;
			$in_remark = $remarks . ' ← ' . $from_name;

			$actor = $this->getStockMovementActorMeta();
			$this->db->insert('inventory_stock_movements', array(
				'movement_type' => 'warehouse_transfer_out',
				'external_ref' => $line_ref . ':OUT',
				'location_id' => $from_location_id,
				'item_type' => $item_type,
				'item_ref_id' => $item_ref_id,
				'variation_key' => $variation_key,
				'school_id' => $school_id,
				'branch_id' => $branch_id,
				'qty_delta' => -1 * $qty,
				'qty_before' => $from_qty,
				'qty_after' => $from_qty - $qty,
				'actor_type' => $actor['actor_type'],
				'actor_id' => (int)$actor['actor_id'],
				'remarks' => $out_remark
			));
			$this->db->insert('inventory_stock_movements', array(
				'movement_type' => 'warehouse_transfer_in',
				'external_ref' => $line_ref . ':IN',
				'location_id' => $to_location_id,
				'item_type' => $item_type,
				'item_ref_id' => $item_ref_id,
				'variation_key' => $variation_key,
				'school_id' => $school_id,
				'branch_id' => $branch_id,
				'qty_delta' => $qty,
				'qty_before' => $to_qty,
				'qty_after' => $to_qty + $qty,
				'actor_type' => $actor['actor_type'],
				'actor_id' => (int)$actor['actor_id'],
				'remarks' => $in_remark
			));
			$moved++;
		}

		if ($moved <= 0 || $this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Transfer failed. No valid items.');
			redirect('products/stock_transfer/create');
			return;
		}
		$this->db->trans_commit();
		$this->session->set_flashdata('success', 'Transferred ' . $moved . ' item(s) from ' . $from_name . ' to ' . $to_name . '.');
		redirect('products/stock_transfer');
	}

	private function hasPurchaseInFeature()
	{
		return (
			$this->checkFeatureAccess('purchase-in-category')
			|| $this->checkFeatureAccess('purchase_in')
			|| $this->checkFeatureAccess('purchase-in')
		);
	}

	/**
	 * Active purchase warehouses for the current vendor (id + name).
	 *
	 * @return array
	 */
	private function getActiveWarehousesForVendor()
	{
		$out = array();
		$this->load->model('Purchase_in_model');
		// Always ensure a default editable "Main Warehouse" so stock adjust/import work.
		if ($this->isVendorOwner()) {
			$this->Purchase_in_model->ensure_default_main_warehouse((int)$this->current_vendor['id']);
		}
		if (!$this->db->table_exists('erp_purchase_warehouses')) {
			return $out;
		}
		$staff_scoped = !$this->isVendorOwner();
		$staff_wh_ids = $staff_scoped ? $this->getStaffWarehouseIds() : array();
		if ($staff_scoped) {
			$staff_wh_ids = array_values(array_unique(array_filter(array_map('intval', $staff_wh_ids))));
			if (empty($staff_wh_ids)) {
				return $out;
			}
		}
		foreach ($this->Purchase_in_model->get_warehouses((int)$this->current_vendor['id']) as $w) {
			if ((int)$w['status'] !== 1) {
				continue;
			}
			$wid = (int)$w['id'];
			if ($staff_scoped && !in_array($wid, $staff_wh_ids, TRUE)) {
				continue;
			}
			$out[] = array(
				'id' => $wid,
				'name' => (string)$w['warehouse_name']
			);
		}
		return $out;
	}

	/**
	 * Validate warehouse belongs to current vendor (active) and return inventory location id.
	 *
	 * @param	int	$warehouse_id
	 * @return	array	warehouse_id, warehouse_name, location_id (0 if invalid)
	 */
	private function resolveVendorWarehouseLocation($warehouse_id)
	{
		$warehouse_id = (int)$warehouse_id;
		$result = array(
			'warehouse_id' => 0,
			'warehouse_name' => '',
			'location_id' => 0
		);
		if ($warehouse_id <= 0 || !$this->db->table_exists('erp_purchase_warehouses')) {
			return $result;
		}
		$this->load->model('Purchase_in_model');
		$w = $this->Purchase_in_model->get_warehouse($warehouse_id, (int)$this->current_vendor['id']);
		if (empty($w) || (int)$w['status'] !== 1) {
			return $result;
		}
		if (!$this->isVendorOwner()) {
			$allowed = $this->getStaffWarehouseIds();
			if (!in_array($warehouse_id, array_map('intval', $allowed), TRUE)) {
				return $result;
			}
		}
		$name = (string)$w['warehouse_name'];
		$lid = $this->getOrCreateWarehouseLocationId($warehouse_id, $name);
		if ($lid <= 0) {
			return $result;
		}
		$result['warehouse_id'] = $warehouse_id;
		$result['warehouse_name'] = $name;
		$result['location_id'] = $lid;
		return $result;
	}

	/**
	 * Actor meta for new stock movements (prefer logged-in staff name/id).
	 *
	 * @return	array{actor_type:string,actor_id:int,actor_name:string}
	 */
	private function getStockMovementActorMeta()
	{
		$staff_id = (int)$this->session->userdata('vendor_staff_id');
		$staff_name = trim((string)$this->session->userdata('vendor_staff_name'));
		if ($staff_id > 0) {
			return array(
				'actor_type' => 'vendor_staff',
				'actor_id' => $staff_id,
				'actor_name' => $staff_name !== '' ? $staff_name : 'Staff'
			);
		}
		$vendor_id = !empty($this->current_vendor['id']) ? (int)$this->current_vendor['id'] : 0;
		$vendor_name = !empty($this->current_vendor['name']) ? trim((string)$this->current_vendor['name']) : '';
		if ($vendor_name === '') {
			$vendor_name = trim((string)$this->session->userdata('vendor_name'));
		}
		return array(
			'actor_type' => 'vendor_admin',
			'actor_id' => $vendor_id,
			'actor_name' => $vendor_name !== '' ? $vendor_name : 'Vendor'
		);
	}

	/**
	 * Fallback label from actor_type only.
	 */
	private function stockActorTypeFallback($actor_type)
	{
		$actor_type = strtolower(trim((string)$actor_type));
		$vendor_name = !empty($this->current_vendor['name']) ? trim((string)$this->current_vendor['name']) : '';
		if ($actor_type === 'admin') {
			return 'Admin';
		}
		if ($actor_type === 'vendor_admin' || $actor_type === 'vendor') {
			return $vendor_name !== '' ? $vendor_name : 'Vendor';
		}
		if ($actor_type === 'pos_agent') {
			return 'POS';
		}
		if ($actor_type === 'vendor_staff') {
			return 'Staff';
		}
		if ($actor_type !== '') {
			return ucwords(str_replace('_', ' ', $actor_type));
		}
		return '-';
	}

	/**
	 * Build map of "actor_type|actor_id" => display name for movement actors.
	 *
	 * @param	array	$pairs	list of ['actor_type'=>,'actor_id'=>]
	 * @return	array
	 */
	private function buildStockActorLabelMap(array $pairs)
	{
		$map = array();
		if (empty($pairs)) {
			return $map;
		}

		$staff_ids = array();
		$agent_ids = array();
		$client_ids = array();
		$vendor_id = !empty($this->current_vendor['id']) ? (int)$this->current_vendor['id'] : 0;
		$vendor_name = !empty($this->current_vendor['name']) ? trim((string)$this->current_vendor['name']) : '';

		foreach ($pairs as $p) {
			$type = strtolower(trim((string)(isset($p['actor_type']) ? $p['actor_type'] : '')));
			$id = (int)(isset($p['actor_id']) ? $p['actor_id'] : 0);
			$key = $type . '|' . $id;
			if (isset($map[$key])) {
				continue;
			}
			if ($id <= 0) {
				$map[$key] = $this->stockActorTypeFallback($type);
				continue;
			}
			if ($type === 'vendor_staff') {
				$staff_ids[] = $id;
			} elseif ($type === 'pos_agent') {
				$agent_ids[] = $id;
			} else {
				$client_ids[] = $id;
				$staff_ids[] = $id;
				$agent_ids[] = $id;
			}
		}

		$staff_names = array();
		if (!empty($staff_ids) && $this->db->table_exists('vendor_staff')) {
			$rows = $this->db
				->select('id, name, username')
				->from('vendor_staff')
				->where_in('id', array_values(array_unique($staff_ids)))
				->get()
				->result_array();
			foreach ($rows as $r) {
				$n = trim((string)$r['name']);
				if ($n === '') {
					$n = trim((string)$r['username']);
				}
				if ($n !== '') {
					$staff_names[(int)$r['id']] = $n;
				}
			}
		}

		$agent_names = array();
		if (!empty($agent_ids) && $this->db->table_exists('erp_agent_users')) {
			$rows = $this->db
				->select('id, username, email')
				->from('erp_agent_users')
				->where_in('id', array_values(array_unique($agent_ids)))
				->get()
				->result_array();
			foreach ($rows as $r) {
				$n = trim((string)$r['username']);
				if ($n === '') {
					$n = trim((string)$r['email']);
				}
				if ($n !== '') {
					$agent_names[(int)$r['id']] = $n;
				}
			}
		}

		$client_names = array();
		if ($vendor_id > 0 && $vendor_name !== '') {
			$client_names[$vendor_id] = $vendor_name;
		}
		if (!empty($client_ids)) {
			try {
				$master_db = $this->load->database('master', TRUE);
				if ($master_db && $master_db->table_exists('erp_clients')) {
					$rows = $master_db
						->select('id, name, username')
						->from('erp_clients')
						->where_in('id', array_values(array_unique($client_ids)))
						->get()
						->result_array();
					foreach ($rows as $r) {
						$n = trim((string)$r['name']);
						if ($n === '' || $n === '0') {
							$n = trim((string)$r['username']);
						}
						if ($n !== '' && $n !== '0') {
							$client_names[(int)$r['id']] = $n;
						}
					}
				}
			} catch (Exception $e) {
				// ignore master lookup failures
			}
		}

		foreach ($pairs as $p) {
			$type = strtolower(trim((string)(isset($p['actor_type']) ? $p['actor_type'] : '')));
			$id = (int)(isset($p['actor_id']) ? $p['actor_id'] : 0);
			$key = $type . '|' . $id;
			if (isset($map[$key]) && $map[$key] !== '' && $map[$key] !== '-') {
				continue;
			}
			$label = '';
			if ($type === 'vendor_staff' && isset($staff_names[$id])) {
				$label = $staff_names[$id];
			} elseif ($type === 'pos_agent' && isset($agent_names[$id])) {
				$label = $agent_names[$id];
			} elseif (isset($staff_names[$id])) {
				$label = $staff_names[$id];
			} elseif (isset($client_names[$id])) {
				$label = $client_names[$id];
			} elseif (isset($agent_names[$id])) {
				$label = $agent_names[$id];
			} else {
				$label = $this->stockActorTypeFallback($type);
			}
			$map[$key] = $label !== '' ? $label : '-';
		}

		return $map;
	}

	private function getOrCreateWarehouseLocationId($warehouse_id, $warehouse_name = '')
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

	private function resolveTransferLocationId($key)
	{
		$key = trim((string)$key);
		if ($key === 'admin') {
			return $this->getMainAdminStockLocationId();
		}
		if (preg_match('/^wh:(\d+)$/', $key, $m)) {
			$wid = (int)$m[1];
			$name = '';
			if ($this->db->table_exists('erp_purchase_warehouses')) {
				$w = $this->db->select('warehouse_name')->from('erp_purchase_warehouses')
					->where('id', $wid)
					->where('vendor_id', (int)$this->current_vendor['id'])
					->limit(1)->get()->row_array();
				if (empty($w)) {
					return 0;
				}
				$name = (string)$w['warehouse_name'];
			}
			return $this->getOrCreateWarehouseLocationId($wid, $name);
		}
		return 0;
	}

	private function getLocationNameById($location_id)
	{
		$row = $this->db->select('name')->from('inventory_locations')->where('id', (int)$location_id)->limit(1)->get()->row_array();
		return !empty($row['name']) ? (string)$row['name'] : ('Location #' . (int)$location_id);
	}

	private function getSnapshotQtyAtLocation($location_id, $item_type, $item_ref_id, $variation_key, $school_id = 0, $branch_id = 0)
	{
		return $this->getSnapshotQtyAtLocations(array((int)$location_id), $item_type, $item_ref_id, $variation_key, $school_id, $branch_id);
	}

	private function getSnapshotQtyAtLocations($location_ids, $item_type, $item_ref_id, $variation_key, $school_id = 0, $branch_id = 0)
	{
		$ids = array();
		foreach ((array)$location_ids as $lid) {
			$lid = (int)$lid;
			if ($lid > 0) {
				$ids[$lid] = $lid;
			}
		}
		if (empty($ids)) {
			return 0.0;
		}
		$school_id = ((int)$school_id > 0) ? (int)$school_id : 0;
		$branch_id = ((int)$branch_id > 0) ? (int)$branch_id : 0;
		$qb = $this->db
			->select_sum('qty_available', 'qty_available')
			->from('inventory_stock_snapshot')
			->where_in('location_id', array_values($ids))
			->where('item_type', (string)$item_type)
			->where('item_ref_id', (int)$item_ref_id)
			->where('variation_key', (string)$variation_key);
		// Imports often store NULL; older rows use 0 — treat both as "no school/branch"
		if ($school_id > 0) {
			$qb->where('school_id', $school_id);
		} else {
			$qb->group_start()
				->where('school_id', 0)
				->or_where('school_id IS NULL', null, FALSE)
			->group_end();
		}
		if ($branch_id > 0) {
			$qb->where('branch_id', $branch_id);
		} else {
			$qb->group_start()
				->where('branch_id', 0)
				->or_where('branch_id IS NULL', null, FALSE)
			->group_end();
		}
		$row = $qb->get()->row_array();
		return !empty($row['qty_available']) ? (float)$row['qty_available'] : 0.0;
	}

	private function getMainAdminStockLocationId()
	{
		$row = $this->db
			->select('id')
			->from('inventory_locations')
			->where('location_type', 'admin')
			->where('location_ref_id', 0)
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

	private function setSnapshotQty($location_id, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id, $qty)
	{
		// Normalize empty school/branch to 0 (imports previously wrote NULL)
		$school_id = ($school_id === null || $school_id === '' || (int)$school_id <= 0) ? 0 : (int)$school_id;
		$branch_id = ($branch_id === null || $branch_id === '' || (int)$branch_id <= 0) ? 0 : (int)$branch_id;
		$qb = $this->db
			->where('location_id', (int)$location_id)
			->where('item_type', (string)$item_type)
			->where('item_ref_id', (int)$item_ref_id)
			->where('variation_key', (string)$variation_key);
		if ($school_id > 0) {
			$qb->where('school_id', $school_id);
		} else {
			$qb->group_start()
				->where('school_id', 0)
				->or_where('school_id IS NULL', null, FALSE)
			->group_end();
		}
		if ($branch_id > 0) {
			$qb->where('branch_id', $branch_id);
		} else {
			$qb->group_start()
				->where('branch_id', 0)
				->or_where('branch_id IS NULL', null, FALSE)
			->group_end();
		}
		$existing = $qb->limit(1)->get('inventory_stock_snapshot')->row_array();
		if (!empty($existing['id'])) {
			$this->db->where('id', (int)$existing['id'])->update('inventory_stock_snapshot', array(
				'qty_available' => (float)$qty,
				'school_id' => $school_id,
				'branch_id' => $branch_id
			));
			return;
		}
		$this->db->insert('inventory_stock_snapshot', array(
			'location_id' => (int)$location_id,
			'item_type' => (string)$item_type,
			'item_ref_id' => (int)$item_ref_id,
			'variation_key' => (string)$variation_key,
			'school_id' => $school_id,
			'branch_id' => $branch_id,
			'qty_available' => (float)$qty
		));
	}

	/**
	 * Sum snapshot qty across all locations for each catalog SKU (for system_count).
	 */
	private function applyTotalStockQtyToCatalogRows(array $catalog_rows)
	{
		if (empty($catalog_rows) || !$this->db->table_exists('inventory_stock_snapshot')) {
			return $catalog_rows;
		}
		$totals = array();
		$rows = $this->db
			->select('item_type,item_ref_id,variation_key,school_id,branch_id,SUM(qty_available) AS total_qty')
			->from('inventory_stock_snapshot')
			->group_by(array('item_type', 'item_ref_id', 'variation_key', 'school_id', 'branch_id'))
			->get()
			->result_array();
		foreach ($rows as $r) {
			$key = strtolower((string)$r['item_type']) . '|' . (int)$r['item_ref_id'] . '|'
				. strtolower((string)($r['variation_key'] ?: 'default')) . '|'
				. (int)$r['school_id'] . '|' . (int)$r['branch_id'];
			$totals[$key] = (float)$r['total_qty'];
		}
		foreach ($catalog_rows as &$row) {
			$key = strtolower((string)$row['item_type']) . '|' . (int)$row['item_ref_id'] . '|'
				. strtolower((string)(!empty($row['variation_key']) ? $row['variation_key'] : 'default')) . '|'
				. (int)(isset($row['school_id']) ? $row['school_id'] : 0) . '|'
				. (int)(isset($row['branch_id']) ? $row['branch_id'] : 0);
			$row['qty_available'] = isset($totals[$key]) ? (float)$totals[$key] : 0.0;
		}
		unset($row);
		return $catalog_rows;
	}

	/**
	 * Sum snapshot qty across warehouse locations only (excludes admin) for each catalog SKU.
	 */
	private function applyWarehouseStockQtyToCatalogRows(array $catalog_rows)
	{
		if (empty($catalog_rows) || !$this->db->table_exists('inventory_stock_snapshot') || !$this->db->table_exists('inventory_locations')) {
			return $catalog_rows;
		}

		$warehouses = $this->getActiveWarehousesForVendor();
		$wh_by_location = array();
		foreach ($warehouses as $w) {
			$lid = $this->getOrCreateWarehouseLocationId((int)$w['id'], (string)$w['name']);
			if ($lid > 0) {
				$wh_by_location[$lid] = array(
					'warehouse_id' => (int)$w['id'],
					'warehouse_name' => (string)$w['name'],
					'location_id' => $lid
				);
			}
		}

		$qty_by_key_loc = array();
		$rows = $this->db
			->select('s.item_type,s.item_ref_id,s.variation_key,s.school_id,s.branch_id,s.location_id,s.qty_available')
			->from('inventory_stock_snapshot s')
			->join('inventory_locations l', 'l.id = s.location_id', 'inner')
			->where('l.location_type', 'warehouse')
			->get()
			->result_array();
		foreach ($rows as $r) {
			$lid = (int)$r['location_id'];
			if (!isset($wh_by_location[$lid])) {
				continue;
			}
			$key = strtolower((string)$r['item_type']) . '|' . (int)$r['item_ref_id'] . '|'
				. strtolower((string)($r['variation_key'] ?: 'default')) . '|'
				. (int)$r['school_id'] . '|' . (int)$r['branch_id'];
			if (!isset($qty_by_key_loc[$key])) {
				$qty_by_key_loc[$key] = array();
			}
			if (!isset($qty_by_key_loc[$key][$lid])) {
				$qty_by_key_loc[$key][$lid] = 0.0;
			}
			$qty_by_key_loc[$key][$lid] += (float)$r['qty_available'];
		}

		// Latest movement per stock-key + warehouse location (for last update / by whom)
		$last_by_key_loc = array();
		if ($this->db->table_exists('inventory_stock_movements') && !empty($wh_by_location)) {
			$loc_ids = array_map('intval', array_keys($wh_by_location));
			$loc_in = implode(',', $loc_ids);
			$sql = "SELECT m.item_type, m.item_ref_id, m.variation_key, m.school_id, m.branch_id,
						m.location_id, m.created_at, m.actor_type, m.actor_id
					FROM inventory_stock_movements m
					INNER JOIN (
						SELECT location_id, item_type, item_ref_id, variation_key, school_id, branch_id, MAX(id) AS max_id
						FROM inventory_stock_movements
						WHERE location_id IN (" . $loc_in . ")
						GROUP BY location_id, item_type, item_ref_id, variation_key, school_id, branch_id
					) t ON t.max_id = m.id";
			$moves = $this->db->query($sql)->result_array();
			$actor_pairs = array();
			foreach ($moves as $m) {
				$actor_pairs[] = array(
					'actor_type' => isset($m['actor_type']) ? $m['actor_type'] : '',
					'actor_id' => isset($m['actor_id']) ? (int)$m['actor_id'] : 0
				);
			}
			$actor_labels = $this->buildStockActorLabelMap($actor_pairs);
			foreach ($moves as $m) {
				$lid = (int)$m['location_id'];
				$key = strtolower((string)$m['item_type']) . '|' . (int)$m['item_ref_id'] . '|'
					. strtolower((string)($m['variation_key'] ?: 'default')) . '|'
					. (int)$m['school_id'] . '|' . (int)$m['branch_id'];
				$mk = $key . '|' . $lid;
				$actor_type = strtolower(trim((string)$m['actor_type']));
				$actor_id = isset($m['actor_id']) ? (int)$m['actor_id'] : 0;
				$actor_key = $actor_type . '|' . $actor_id;
				$actor_label = isset($actor_labels[$actor_key]) ? $actor_labels[$actor_key] : $this->stockActorTypeFallback($actor_type);
				$last_by_key_loc[$mk] = array(
					'last_update' => $m['created_at'],
					'last_actor' => $actor_label
				);
			}
		}

		foreach ($catalog_rows as &$row) {
			$key = strtolower((string)$row['item_type']) . '|' . (int)$row['item_ref_id'] . '|'
				. strtolower((string)(!empty($row['variation_key']) ? $row['variation_key'] : 'default')) . '|'
				. (int)(isset($row['school_id']) ? $row['school_id'] : 0) . '|'
				. (int)(isset($row['branch_id']) ? $row['branch_id'] : 0);
			$total = 0.0;
			$latest = NULL;
			$breakdown = array();
			foreach ($wh_by_location as $lid => $wh) {
				$qty = isset($qty_by_key_loc[$key][$lid]) ? (float)$qty_by_key_loc[$key][$lid] : 0.0;
				$total += $qty;
				$mk = $key . '|' . $lid;
				$last = isset($last_by_key_loc[$mk]) ? $last_by_key_loc[$mk] : array('last_update' => NULL, 'last_actor' => '-');
				if (!empty($last['last_update']) && ($latest === NULL || strtotime($last['last_update']) > strtotime($latest))) {
					$latest = $last['last_update'];
				}
				$breakdown[] = array(
					'warehouse_id' => (int)$wh['warehouse_id'],
					'warehouse_name' => (string)$wh['warehouse_name'],
					'location_id' => (int)$lid,
					'qty_available' => $qty,
					'last_stock_update' => $last['last_update'],
					'last_actor' => $last['last_actor']
				);
			}
			$row['qty_available'] = $total;
			$row['last_stock_update'] = $latest;
			$row['warehouse_breakdown'] = $breakdown;
		}
		unset($row);
		return $catalog_rows;
	}

	/**
	 * @return array location_id => qty_available
	 */
	private function getSnapshotQtysByLocation($item_type, $item_ref_id, $variation_key, $school_id = 0, $branch_id = 0)
	{
		$school_id = ((int)$school_id > 0) ? (int)$school_id : 0;
		$branch_id = ((int)$branch_id > 0) ? (int)$branch_id : 0;
		$out = array();
		if (!$this->db->table_exists('inventory_stock_snapshot')) {
			return $out;
		}
		$rows = $this->db
			->select('location_id, qty_available, school_id, branch_id')
			->from('inventory_stock_snapshot')
			->where('item_type', (string)$item_type)
			->where('item_ref_id', (int)$item_ref_id)
			->where('variation_key', (string)$variation_key)
			->get()
			->result_array();
		foreach ($rows as $r) {
			$row_school = (int)$r['school_id'];
			$row_branch = (int)$r['branch_id'];
			if ($row_school !== $school_id || $row_branch !== $branch_id) {
				continue;
			}
			$lid = (int)$r['location_id'];
			if ($lid <= 0) {
				continue;
			}
			if (!isset($out[$lid])) {
				$out[$lid] = 0.0;
			}
			$out[$lid] += (float)$r['qty_available'];
		}
		return $out;
	}

	private function resolveMovementSource($movement_type)
	{
		$t = strtolower((string)$movement_type);
		if (strpos($t, 'opening') !== FALSE) {
			return 'opening';
		}
		if (strpos($t, 'import') !== FALSE) {
			return 'import';
		}
		if (strpos($t, 'purchase') !== FALSE || strpos($t, 'receipt') !== FALSE || strpos($t, 'pr:') !== FALSE) {
			return 'purchase';
		}
		if (strpos($t, 'order') !== FALSE) {
			return 'order';
		}
		if (strpos($t, 'cancel') !== FALSE || strpos($t, 'reversal') !== FALSE) {
			return 'cancel';
		}
		if (strpos($t, 'pos') !== FALSE) {
			return 'pos';
		}
		if (strpos($t, 'warehouse_transfer') !== FALSE || strpos($t, 'whtr') !== FALSE) {
			return 'transfer';
		}
		if (strpos($t, 'manual') !== FALSE || strpos($t, 'adjust') !== FALSE) {
			return 'adjustment';
		}
		return 'other';
	}

	/**
	 * Clean stock movement external_ref into a short label + ids for linking.
	 * e.g. PR:PR-0004/26-27:512:1795613318.2504 -> PR-0004/26-27
	 */
	private function parseStockMovementReference($external_ref, $remarks = '', $order_id = 0)
	{
		$external_ref = trim((string)$external_ref);
		$remarks = trim((string)$remarks);
		$out = array(
			'label' => '-',
			'pr_no' => '',
			'po_no' => '',
			'order_unique_id' => '',
			'order_id' => (int)$order_id
		);

		if ($external_ref !== '') {
			if (preg_match('/^PR:(PR-[^:]+)/i', $external_ref, $m)) {
				$out['pr_no'] = $m[1];
				$out['label'] = $m[1];
				return $out;
			}
			if (preg_match('/\b(PR-\d+\/[\d\-]+)\b/i', $external_ref, $m)) {
				$out['pr_no'] = $m[1];
				$out['label'] = $m[1];
				return $out;
			}
			if (preg_match('/^PO:(PO-[^:]+)/i', $external_ref, $m)) {
				$out['po_no'] = $m[1];
				$out['label'] = $m[1];
				return $out;
			}
			if (preg_match('/\b(PO-\d+\/[\d\-]+)\b/i', $external_ref, $m)) {
				$out['po_no'] = $m[1];
				$out['label'] = $m[1];
				return $out;
			}
			if (preg_match('/^(manual_adjust(?:_bulk)?:)([^:]+)/i', $external_ref, $m)) {
				$out['label'] = 'Manual ' . ucfirst(strtolower($m[2]));
				return $out;
			}
			if (preg_match('/^pos_sale_out:([^:]+)/i', $external_ref, $m)) {
				$out['label'] = $m[1];
				$out['order_unique_id'] = $m[1];
				return $out;
			}
			if (preg_match('/^opening/i', $external_ref)) {
				$out['label'] = 'Opening Stock';
				return $out;
			}
			if (preg_match('/^import/i', $external_ref)) {
				$out['label'] = 'Import';
				return $out;
			}
			// Fallback: first 2 colon segments if looks technical
			$parts = explode(':', $external_ref);
			if (count($parts) >= 2 && strlen($parts[1]) > 0) {
				$out['label'] = $parts[1];
				return $out;
			}
			$out['label'] = $external_ref;
			return $out;
		}

		if ($remarks !== '') {
			if (preg_match('/\b(PR-\d+\/[\d\-]+)\b/i', $remarks, $m)) {
				$out['pr_no'] = $m[1];
				$out['label'] = $m[1];
				return $out;
			}
			if (preg_match('/\b(PO-\d+\/[\d\-]+)\b/i', $remarks, $m)) {
				$out['po_no'] = $m[1];
				$out['label'] = $m[1];
				return $out;
			}
			$out['label'] = $remarks;
			return $out;
		}

		if ($order_id > 0) {
			$out['label'] = 'Order #' . (int)$order_id;
		}
		return $out;
	}

	private function resolveStockHistoryItem($item_type, $item_ref_id, $variation_key, $school_id, $branch_id, $location_id)
	{
		$item_type = strtolower(trim((string)$item_type));
		$item_ref_id = (int)$item_ref_id;
		$variation_key = $variation_key !== '' ? $variation_key : 'default';
		$product_name = '-';
		$type_name = '-';
		$gender = '-';
		$school_name = '-';
		$branch_name = '-';
		$board_name = '-';
		$grade_name = '-';
		$image_path = '';
		$erp_product_id = 0;
		$cost_price = 0.0;
		$selling_price = 0.0;
		$legacy_id = 0;

		if ($item_type === 'uniform' && $this->db->table_exists('erp_uniforms')) {
			$row = $this->db
				->select('u.id,u.product_name,u.gender,ut.name AS type_name,sch.school_name,br.branch_name,bo.board_name,ui.image_path')
				->from('erp_uniforms u')
				->join('erp_uniform_types ut', 'ut.id = u.uniform_type_id', 'left')
				->join('erp_schools sch', 'sch.id = u.school_id', 'left')
				->join('erp_school_branches br', 'br.id = u.branch_id', 'left')
				->join('erp_school_boards bo', 'bo.id = u.board_id', 'left')
				->join('erp_uniform_images ui', 'ui.uniform_id = u.id AND ui.is_main = 1', 'left')
				->where('u.id', $item_ref_id)
				->where('u.vendor_id', (int)$this->current_vendor['id'])
				->limit(1)
				->get()
				->row_array();
			if (empty($row)) {
				return NULL;
			}
			$product_name = (string)$row['product_name'];
			$type_name = !empty($row['type_name']) ? (string)$row['type_name'] : 'Uniform';
			$gender = !empty($row['gender']) ? (string)$row['gender'] : '-';
			$school_name = !empty($row['school_name']) ? (string)$row['school_name'] : '-';
			$branch_name = !empty($row['branch_name']) ? (string)$row['branch_name'] : '-';
			$board_name = !empty($row['board_name']) ? (string)$row['board_name'] : '-';
			$image_path = !empty($row['image_path']) ? (string)$row['image_path'] : '';
			if ($this->db->table_exists('erp_uniform_size_prices') && $variation_key !== 'default') {
				$price_row = $this->db
					->select('usp.selling_price,s.name AS size_name')
					->from('erp_uniform_size_prices usp')
					->join('erp_sizes s', 's.id = usp.size_id', 'left')
					->where('usp.uniform_id', $item_ref_id)
					->where('s.name', $variation_key)
					->limit(1)
					->get()
					->row_array();
				if (!empty($price_row['selling_price'])) {
					$selling_price = (float)$price_row['selling_price'];
				}
			}
		} elseif ($this->db->table_exists('erp_products')) {
			$select = 'id,product_name,type,legacy_id,legacy_table';
			if ($this->db->field_exists('cost_price', 'erp_products')) {
				$select .= ',cost_price';
			}
			if ($this->db->field_exists('selling_price', 'erp_products')) {
				$select .= ',selling_price';
			} elseif ($this->db->field_exists('product_mrp', 'erp_products')) {
				$select .= ',product_mrp';
			}
			$row = $this->db
				->select($select)
				->from('erp_products')
				->where('id', $item_ref_id)
				->where('vendor_id', (int)$this->current_vendor['id'])
				->where('is_deleted', 0)
				->limit(1)
				->get()
				->row_array();
			if (empty($row)) {
				return NULL;
			}
			$erp_product_id = (int)$row['id'];
			$legacy_id = (int)$row['legacy_id'];
			$product_name = (string)$row['product_name'];
			$type_name = !empty($row['type']) ? ucfirst((string)$row['type']) : 'Product';
			$cost_price = isset($row['cost_price']) ? (float)$row['cost_price'] : 0.0;
			if (isset($row['selling_price'])) {
				$selling_price = (float)$row['selling_price'];
			} elseif (isset($row['product_mrp'])) {
				$selling_price = (float)$row['product_mrp'];
			}
			if ($this->db->table_exists('erp_product_images')) {
				$img = $this->db
					->select('image_path')
					->from('erp_product_images')
					->where('product_id', $erp_product_id)
					->where('vendor_id', (int)$this->current_vendor['id'])
					->order_by('is_main', 'DESC')
					->limit(1)
					->get()
					->row_array();
				if (!empty($img['image_path'])) {
					$image_path = (string)$img['image_path'];
				}
			}
		} else {
			return NULL;
		}

		$opening_qty = 0.0;
		$current_qty = 0.0;
		$first_row = $this->db
			->select('movement_type,qty_before,qty_after')
			->from('inventory_stock_movements')
			->where('location_id', (int)$location_id)
			->where('item_type', $item_type)
			->where('item_ref_id', $item_ref_id)
			->where('variation_key', $variation_key)
			->order_by('created_at', 'ASC')
			->order_by('id', 'ASC')
			->limit(1)
			->get()
			->row_array();
		$last_row = $this->db
			->select('qty_after')
			->from('inventory_stock_movements')
			->where('location_id', (int)$location_id)
			->where('item_type', $item_type)
			->where('item_ref_id', $item_ref_id)
			->where('variation_key', $variation_key)
			->order_by('created_at', 'DESC')
			->order_by('id', 'DESC')
			->limit(1)
			->get()
			->row_array();
		if (!empty($first_row)) {
			$first_type = strtolower((string)$first_row['movement_type']);
			$opening_qty = ($first_type === 'opening_stock')
				? (float)$first_row['qty_after']
				: (float)$first_row['qty_before'];
		}
		if (!empty($last_row)) {
			$current_qty = (float)$last_row['qty_after'];
		} else {
			$snap = $this->db
				->select('qty_available')
				->from('inventory_stock_snapshot')
				->where('location_id', (int)$location_id)
				->where('item_type', $item_type)
				->where('item_ref_id', $item_ref_id)
				->where('variation_key', $variation_key)
				->limit(1)
				->get()
				->row_array();
			$current_qty = !empty($snap['qty_available']) ? (float)$snap['qty_available'] : 0.0;
		}

		return array(
			'item_type' => $item_type,
			'item_ref_id' => $item_ref_id,
			'variation_key' => $variation_key,
			'school_id' => (int)$school_id,
			'branch_id' => (int)$branch_id,
			'product_name' => $product_name,
			'type_name' => $type_name,
			'gender' => $gender,
			'school_name' => $school_name,
			'branch_name' => $branch_name,
			'board_name' => $board_name,
			'grade_name' => $grade_name,
			'image_path' => $image_path,
			'erp_product_id' => $erp_product_id,
			'legacy_id' => $legacy_id,
			'cost_price' => $cost_price,
			'selling_price' => $selling_price,
			'opening_qty' => $opening_qty,
			'current_qty' => $current_qty
		);
	}

	private function buildStockHistoryMetrics($item_type, $item_ref_id, $item)
	{
		$last_purchase = array('vendor_name' => '-', 'rate' => null, 'date' => '-', 'po_no' => '');
		$last_sale = array('customer_name' => '-', 'price' => null, 'date' => '-', 'order_no' => '');
		$performance = array(
			'avg_profit' => null,
			'margin_pct' => null,
			'avg_acquisition' => null,
			'avg_selling' => null
		);

		$erp_product_id = !empty($item['erp_product_id']) ? (int)$item['erp_product_id'] : 0;
		$legacy_id = !empty($item['legacy_id']) ? (int)$item['legacy_id'] : 0;
		$avg_buy = !empty($item['cost_price']) ? (float)$item['cost_price'] : 0.0;
		$avg_sell = !empty($item['selling_price']) ? (float)$item['selling_price'] : 0.0;

		if ($erp_product_id > 0 && $this->db->table_exists('erp_purchase_order_items') && $this->db->table_exists('erp_purchase_orders')) {
			$this->load->model('Purchase_in_model');
			$purchases = $this->Purchase_in_model->get_product_purchase_history((int)$this->current_vendor['id'], $erp_product_id, 20);
			if (!empty($purchases)) {
				$lp = $purchases[0];
				$po_id = 0;
				$po_no = !empty($lp['po_no']) ? (string)$lp['po_no'] : '';
				if ($po_no !== '') {
					$po_row = $this->db->select('id')->from('erp_purchase_orders')
						->where('vendor_id', (int)$this->current_vendor['id'])
						->where('po_no', $po_no)
						->limit(1)->get()->row_array();
					if (!empty($po_row['id'])) {
						$po_id = (int)$po_row['id'];
					}
				}
				$last_purchase = array(
					'vendor_name' => !empty($lp['vendor_name']) ? (string)$lp['vendor_name'] : '-',
					'rate' => isset($lp['rate']) ? (float)$lp['rate'] : null,
					'date' => !empty($lp['po_date']) ? date('d M Y', strtotime($lp['po_date'])) : (!empty($lp['created_at']) ? date('d M Y', strtotime($lp['created_at'])) : '-'),
					'po_no' => $po_no,
					'po_id' => $po_id,
					'po_url' => $po_id > 0 ? base_url('purchase-in/orders/view/' . $po_id) : ''
				);
				$sum = 0.0;
				$cnt = 0;
				foreach ($purchases as $p) {
					if ((float)$p['rate'] > 0) {
						$sum += (float)$p['rate'];
						$cnt++;
					}
				}
				if ($cnt > 0) {
					$avg_buy = $sum / $cnt;
				}
			}
		}

		if ($this->db->table_exists('tbl_order_items') && $this->db->table_exists('tbl_order_details')) {
			$ids = array();
			if ($erp_product_id > 0) {
				$ids[] = $erp_product_id;
			}
			if ($legacy_id > 0) {
				$ids[] = $legacy_id;
			}
			if ($item_type === 'uniform') {
				$ids[] = (int)$item_ref_id;
			}
			$ids = array_values(array_unique(array_filter($ids)));
			if (!empty($ids)) {
				$sale = $this->db
					->select('oi.product_price, oi.product_qty, od.user_name, od.order_unique_id, od.order_date')
					->from('tbl_order_items oi')
					->join('tbl_order_details od', 'od.id = oi.order_id', 'inner')
					->where_in('oi.product_id', $ids)
					->order_by('od.order_date', 'DESC')
					->order_by('oi.id', 'DESC')
					->limit(20)
					->get()
					->result_array();
				if (!empty($sale)) {
					$ls = $sale[0];
					$order_no = !empty($ls['order_unique_id']) ? (string)$ls['order_unique_id'] : '';
					$last_sale = array(
						'customer_name' => !empty($ls['user_name']) ? (string)$ls['user_name'] : '-',
						'price' => isset($ls['product_price']) ? (float)$ls['product_price'] : null,
						'date' => !empty($ls['order_date']) ? date('d M Y', strtotime($ls['order_date'])) : '-',
						'order_no' => $order_no,
						'order_url' => $order_no !== '' ? base_url('orders/view/' . rawurlencode($order_no)) : ''
					);
					$sum = 0.0;
					$cnt = 0;
					foreach ($sale as $s) {
						if ((float)$s['product_price'] > 0) {
							$sum += (float)$s['product_price'];
							$cnt++;
						}
					}
					if ($cnt > 0) {
						$avg_sell = $sum / $cnt;
					}
				}
			}
		}

		if ($avg_buy > 0 || $avg_sell > 0) {
			$performance['avg_acquisition'] = $avg_buy > 0 ? $avg_buy : null;
			$performance['avg_selling'] = $avg_sell > 0 ? $avg_sell : null;
			if ($avg_buy > 0 && $avg_sell > 0) {
				$performance['avg_profit'] = $avg_sell - $avg_buy;
				$performance['margin_pct'] = ($avg_sell > 0) ? (($avg_sell - $avg_buy) / $avg_sell) * 100.0 : null;
			}
		}

		return array(
			'last_purchase' => $last_purchase,
			'last_sale' => $last_sale,
			'performance' => $performance
		);
	}

	private function buildStockCatalogRows($location_id)
	{
		$rows = array();
		$snapshot_map = array();
		$movement_map = array();
		$class_name_map = array();
		$product_image_map = array();
		$seen_keys = array();

		if ($this->db->table_exists('erp_classes')) {
			$class_rows = $this->db
				->select('id,class_name')
				->from('erp_classes')
				->where('vendor_id', (int)$this->current_vendor['id'])
				->get()
				->result_array();
			foreach ($class_rows as $crow) {
				$class_name_map[(int)$crow['id']] = (string)$crow['class_name'];
			}
		}

		if ($this->db->table_exists('erp_product_images') && $this->db->field_exists('image_path', 'erp_product_images')) {
			// Prefer is_main=1, else first available image (same as stock history)
			$img_q = $this->db
				->select('product_id,image_path,is_main')
				->from('erp_product_images')
				->where('vendor_id', (int)$this->current_vendor['id']);
			if ($this->db->field_exists('is_main', 'erp_product_images')) {
				$img_q->order_by('is_main', 'DESC');
			}
			$img_q->order_by('id', 'ASC');
			$product_img_rows = $img_q->get()->result_array();
			foreach ($product_img_rows as $img) {
				$pid = (int)$img['product_id'];
				if ($pid <= 0 || isset($product_image_map[$pid])) {
					continue;
				}
				$path = trim((string)$img['image_path']);
				if ($path !== '') {
					$product_image_map[$pid] = $path;
				}
			}
		}

		$snapshot_rows = $this->db
			->select('item_type,item_ref_id,variation_key,school_id,branch_id,qty_available')
			->from('inventory_stock_snapshot')
			->where('location_id', (int)$location_id)
			->get()
			->result_array();
		foreach ($snapshot_rows as $s) {
			$key = strtolower((string)$s['item_type']) . '|' . (int)$s['item_ref_id'] . '|' . strtolower((string)($s['variation_key'] ?: 'default')) . '|' . (int)$s['school_id'] . '|' . (int)$s['branch_id'];
			$snapshot_map[$key] = (float)$s['qty_available'];
		}

		$movement_rows = $this->db
			->select('item_type,item_ref_id,variation_key,school_id,branch_id,MAX(created_at) AS last_update')
			->from('inventory_stock_movements')
			->where('location_id', (int)$location_id)
			->group_by(array('item_type', 'item_ref_id', 'variation_key', 'school_id', 'branch_id'))
			->get()
			->result_array();
		foreach ($movement_rows as $m) {
			$key = strtolower((string)$m['item_type']) . '|' . (int)$m['item_ref_id'] . '|' . strtolower((string)($m['variation_key'] ?: 'default')) . '|' . (int)$m['school_id'] . '|' . (int)$m['branch_id'];
			$movement_map[$key] = $m['last_update'];
		}

		if ($this->db->table_exists('erp_uniforms') && $this->db->table_exists('erp_uniform_size_prices')) {
			$has_pk = $this->db->field_exists('product_kind', 'erp_uniforms');
			$has_u_sku = $this->db->field_exists('sku', 'erp_uniforms');
			$has_u_isbn = $this->db->field_exists('isbn', 'erp_uniforms');
			$has_house_ids = $this->db->field_exists('house_ids', 'erp_uniforms');
			$has_uniform_tag = $this->db->field_exists('uniform_tag', 'erp_uniforms');
			$u_select = 'u.id AS product_id,u.product_name,u.gender,u.class_id,u.school_id,u.branch_id,u.board_id,u.uniform_type_id,ut.name AS uniform_type_name,sch.school_name,br.branch_name,bo.board_name,ui.image_path AS image_path,s.name AS size_name';
			if ($has_pk) {
				$u_select .= ',u.product_kind';
			}
			if ($has_u_sku) {
				$u_select .= ',u.sku';
			}
			if ($has_u_isbn) {
				$u_select .= ',u.isbn';
			}
			if ($has_house_ids) {
				$u_select .= ',u.house_ids';
			}
			if ($has_uniform_tag) {
				$u_select .= ',u.uniform_tag';
			}
			$uniform_rows = $this->db
				->select($u_select)
				->from('erp_uniforms u')
				->join('erp_uniform_size_prices usp', 'usp.uniform_id = u.id', 'left')
				->join('erp_sizes s', 's.id = usp.size_id', 'left')
				->join('erp_uniform_types ut', 'ut.id = u.uniform_type_id', 'left')
				->join('erp_schools sch', 'sch.id = u.school_id', 'left')
				->join('erp_school_branches br', 'br.id = u.branch_id', 'left')
				->join('erp_school_boards bo', 'bo.id = u.board_id', 'left')
				->join('erp_uniform_images ui', 'ui.uniform_id = u.id AND ui.is_main = 1', 'left')
				->where('u.vendor_id', (int)$this->current_vendor['id'])
				->where('u.status', 'active')
				->order_by('u.product_name', 'ASC')
				->order_by('s.display_order', 'ASC')
				->get()
				->result_array();

			foreach ($uniform_rows as $u) {
				$kind = ($has_pk && isset($u['product_kind']) && $u['product_kind'] === 'shoe') ? 'shoe' : 'uniform';
				$variation_key = !empty($u['size_name']) ? (string)$u['size_name'] : 'default';
				$row_school_id = isset($u['school_id']) ? (int)$u['school_id'] : 0;
				$row_branch_id = isset($u['branch_id']) ? (int)$u['branch_id'] : 0;
				$key = 'uniform|' . (int)$u['product_id'] . '|' . strtolower($variation_key) . '|' . $row_school_id . '|' . $row_branch_id;

				if (isset($seen_keys[$key])) {
					continue;
				}
				$seen_keys[$key] = true;

				$grade_name = '-';
				if (!empty($u['class_id'])) {
					$class_ids = array_filter(array_map('intval', explode(',', (string)$u['class_id'])));
					$class_names = array();
					foreach ($class_ids as $cid) {
						if (isset($class_name_map[$cid])) {
							$class_names[] = $class_name_map[$cid];
						}
					}
					if (!empty($class_names)) {
						$grade_name = implode(', ', $class_names);
					}
				}
				$gender_raw = strtolower(trim((string)(isset($u['gender']) ? $u['gender'] : '')));
				$house_ids = array();
				if ($has_house_ids && !empty($u['house_ids'])) {
					$house_ids = array_values(array_unique(array_filter(array_map('intval', explode(',', (string)$u['house_ids'])))));
				}
				$uniform_tags = array();
				if ($has_uniform_tag && isset($u['uniform_tag']) && (string)$u['uniform_tag'] !== '') {
					$uniform_tags = array_values(array_unique(array_filter(array_map('trim', explode(',', (string)$u['uniform_tag'])))));
				}
				$rows[] = array(
					'item_type' => 'uniform',
					'item_ref_id' => (int)$u['product_id'],
					'product_name' => (string)$u['product_name'],
					'image_path' => !empty($u['image_path']) ? (string)$u['image_path'] : '',
					'uniform_type_id' => isset($u['uniform_type_id']) ? (int)$u['uniform_type_id'] : 0,
					'uniform_type_name' => !empty($u['uniform_type_name']) ? (string)$u['uniform_type_name'] : '-',
					'gender_raw' => $gender_raw,
					'gender' => $gender_raw !== '' ? implode(', ', array_map('ucfirst', array_filter(array_map('trim', explode(',', $gender_raw))))) : '-',
					'house_ids' => $house_ids,
					'uniform_tags' => $uniform_tags,
					'school_name' => !empty($u['school_name']) ? (string)$u['school_name'] : '-',
					'branch_name' => !empty($u['branch_name']) ? (string)$u['branch_name'] : '',
					'board_name' => !empty($u['board_name']) ? (string)$u['board_name'] : '-',
					'grade_name' => $grade_name,
					'school_id' => $row_school_id,
					'branch_id' => $row_branch_id,
					'board_id' => isset($u['board_id']) ? (int)$u['board_id'] : 0,
					'grade_ids' => !empty($u['class_id']) ? array_values(array_filter(array_map('intval', explode(',', (string)$u['class_id'])))) : array(),
					'product_type' => $kind,
					'publisher_id' => 0,
					'publisher_name' => '',
					'grade_age_type' => '',
					'textbook_grade_ids' => array(),
					'textbook_age_ids' => array(),
					'category_id' => 0,
					'category_name' => '',
					'brand_id' => 0,
					'brand_name' => '',
					'colour_id' => 0,
					'colour_name' => '',
					'sku' => ($has_u_sku && !empty($u['sku'])) ? (string)$u['sku'] : '',
					'isbn' => ($has_u_isbn && !empty($u['isbn'])) ? (string)$u['isbn'] : '',
					'variation_key' => $variation_key,
					'qty_available' => isset($snapshot_map[$key]) ? (float)$snapshot_map[$key] : 0.0,
					'last_stock_update' => isset($movement_map[$key]) ? $movement_map[$key] : NULL
				);
			}
		}

		if ($this->db->table_exists('erp_products')) {
			$select_cols = 'id,product_name,type,legacy_table,legacy_id,board_id,brand_id,category_id,color_id';
			if ($this->db->field_exists('sku', 'erp_products')) {
				$select_cols .= ',sku';
			}
			if ($this->db->field_exists('isbn', 'erp_products')) {
				$select_cols .= ',isbn';
			}
			if ($this->db->field_exists('grade_age_type', 'erp_products')) {
				$select_cols .= ',grade_age_type';
			}
			$product_rows = $this->db
				->select($select_cols)
				->from('erp_products')
				->where('vendor_id', (int)$this->current_vendor['id'])
				->where('is_deleted', 0)
				->where('status', $this->Product_model->active_product_status())
				->where_not_in('type', array('uniform', 'shoe'))
				->order_by('product_name', 'ASC')
				->get()
				->result_array();

			$textbook_meta = array();
			$notebook_meta = array();
			$stationery_meta = array();
			$publisher_name_map = array();
			$board_name_map = array();
			$category_name_map = array();
			$brand_name_map = array();
			$colour_name_map = array();
			$textbook_grade_map = array();
			$textbook_age_map = array();
			$product_grade_map = array();
			$product_age_map = array();
			$textbook_grade_name_map = array();
			$textbook_age_name_map = array();

			$textbook_legacy_ids = array();
			$notebook_legacy_ids = array();
			$stationery_legacy_ids = array();
			$product_ids_for_maps = array();
			foreach ($product_rows as $p) {
				$product_ids_for_maps[] = (int) $p['id'];
				$ptype = strtolower((string)$p['type']);
				$legacy_table = strtolower((string)$p['legacy_table']);
				$legacy_id = (int)$p['legacy_id'];
				if ($legacy_id <= 0) {
					continue;
				}
				if ($ptype === 'textbook' || $legacy_table === 'erp_textbooks') {
					$textbook_legacy_ids[] = $legacy_id;
				} elseif ($ptype === 'notebook' || $legacy_table === 'erp_notebooks') {
					$notebook_legacy_ids[] = $legacy_id;
				} elseif ($ptype === 'stationery' || $legacy_table === 'erp_stationery') {
					$stationery_legacy_ids[] = $legacy_id;
				}
			}
			$textbook_legacy_ids = array_values(array_unique($textbook_legacy_ids));
			$notebook_legacy_ids = array_values(array_unique($notebook_legacy_ids));
			$stationery_legacy_ids = array_values(array_unique($stationery_legacy_ids));
			$product_ids_for_maps = array_values(array_unique($product_ids_for_maps));

			if (!empty($product_ids_for_maps) && $this->db->table_exists('erp_product_grade_mapping')) {
				$gm_rows = $this->db->select('product_id,grade_id')->from('erp_product_grade_mapping')->where_in('product_id', $product_ids_for_maps)->get()->result_array();
				foreach ($gm_rows as $gm) {
					$pid = (int) $gm['product_id'];
					if (!isset($product_grade_map[$pid])) {
						$product_grade_map[$pid] = array();
					}
					$product_grade_map[$pid][] = (int) $gm['grade_id'];
				}
			}
			if (!empty($product_ids_for_maps) && $this->db->table_exists('erp_product_age_mapping')) {
				$am_rows = $this->db->select('product_id,age_id')->from('erp_product_age_mapping')->where_in('product_id', $product_ids_for_maps)->get()->result_array();
				foreach ($am_rows as $am) {
					$pid = (int) $am['product_id'];
					if (!isset($product_age_map[$pid])) {
						$product_age_map[$pid] = array();
					}
					$product_age_map[$pid][] = (int) $am['age_id'];
				}
			}

			if (!empty($textbook_legacy_ids) && $this->db->table_exists('erp_textbooks')) {
				$tb_select = 'id,publisher_id,board_id,grade_age_type';
				if ($this->db->field_exists('sku', 'erp_textbooks')) {
					$tb_select .= ',sku';
				}
				if ($this->db->field_exists('isbn', 'erp_textbooks')) {
					$tb_select .= ',isbn';
				}
				$tb_rows = $this->db->select($tb_select)->from('erp_textbooks')->where_in('id', $textbook_legacy_ids)->get()->result_array();
				foreach ($tb_rows as $tb) {
					$textbook_meta[(int)$tb['id']] = $tb;
				}
				if ($this->db->table_exists('erp_textbook_grade_mapping')) {
					$gm_rows = $this->db->select('textbook_id,grade_id')->from('erp_textbook_grade_mapping')->where_in('textbook_id', $textbook_legacy_ids)->get()->result_array();
					foreach ($gm_rows as $gm) {
						$tid = (int)$gm['textbook_id'];
						if (!isset($textbook_grade_map[$tid])) {
							$textbook_grade_map[$tid] = array();
						}
						$textbook_grade_map[$tid][] = (int)$gm['grade_id'];
					}
				}
				if ($this->db->table_exists('erp_textbook_age_mapping')) {
					$am_rows = $this->db->select('textbook_id,age_id')->from('erp_textbook_age_mapping')->where_in('textbook_id', $textbook_legacy_ids)->get()->result_array();
					foreach ($am_rows as $am) {
						$tid = (int)$am['textbook_id'];
						if (!isset($textbook_age_map[$tid])) {
							$textbook_age_map[$tid] = array();
						}
						$textbook_age_map[$tid][] = (int)$am['age_id'];
					}
				}
			}

			if (!empty($notebook_legacy_ids) && $this->db->table_exists('erp_notebooks')) {
				$nb_select = 'id,brand_id';
				if ($this->db->field_exists('sku', 'erp_notebooks')) {
					$nb_select .= ',sku';
				}
				if ($this->db->field_exists('isbn', 'erp_notebooks')) {
					$nb_select .= ',isbn';
				}
				$nb_rows = $this->db->select($nb_select)->from('erp_notebooks')->where_in('id', $notebook_legacy_ids)->get()->result_array();
				foreach ($nb_rows as $nb) {
					$notebook_meta[(int)$nb['id']] = $nb;
				}
			}

			if (!empty($stationery_legacy_ids) && $this->db->table_exists('erp_stationery')) {
				$st_select = 'id,category_id,brand_id,colour_id';
				if ($this->db->field_exists('sku', 'erp_stationery')) {
					$st_select .= ',sku';
				}
				if ($this->db->field_exists('isbn', 'erp_stationery')) {
					$st_select .= ',isbn';
				}
				$st_rows = $this->db->select($st_select)->from('erp_stationery')->where_in('id', $stationery_legacy_ids)->get()->result_array();
				foreach ($st_rows as $st) {
					$stationery_meta[(int)$st['id']] = $st;
				}
			}

			if ($this->db->table_exists('erp_textbook_publishers')) {
				foreach ($this->db->select('id,name')->from('erp_textbook_publishers')->where('vendor_id', (int)$this->current_vendor['id'])->get()->result_array() as $r) {
					$publisher_name_map[(int)$r['id']] = (string)$r['name'];
				}
			}
			if ($this->db->table_exists('erp_school_boards')) {
				foreach ($this->db->select('id,board_name')->from('erp_school_boards')->where('vendor_id', (int)$this->current_vendor['id'])->get()->result_array() as $r) {
					$board_name_map[(int)$r['id']] = (string)$r['board_name'];
				}
			}
			if ($this->db->table_exists('erp_textbook_grades')) {
				foreach ($this->db->select('id,name')->from('erp_textbook_grades')->where('vendor_id', (int)$this->current_vendor['id'])->get()->result_array() as $r) {
					$textbook_grade_name_map[(int)$r['id']] = (string)$r['name'];
				}
			}
			if ($this->db->table_exists('erp_textbook_ages')) {
				foreach ($this->db->select('id,name')->from('erp_textbook_ages')->where('vendor_id', (int)$this->current_vendor['id'])->get()->result_array() as $r) {
					$textbook_age_name_map[(int)$r['id']] = (string)$r['name'];
				}
			}
			if ($this->db->table_exists('erp_stationery_categories')) {
				foreach ($this->db->select('id,name')->from('erp_stationery_categories')->where('vendor_id', (int)$this->current_vendor['id'])->get()->result_array() as $r) {
					$category_name_map[(int)$r['id']] = (string)$r['name'];
				}
			}
			if ($this->db->table_exists('erp_stationery_brands')) {
				foreach ($this->db->select('id,name')->from('erp_stationery_brands')->where('vendor_id', (int)$this->current_vendor['id'])->get()->result_array() as $r) {
					$brand_name_map[(int)$r['id']] = (string)$r['name'];
				}
			}
			if ($this->db->table_exists('erp_stationery_colours')) {
				foreach ($this->db->select('id,name')->from('erp_stationery_colours')->where('vendor_id', (int)$this->current_vendor['id'])->get()->result_array() as $r) {
					$colour_name_map[(int)$r['id']] = (string)$r['name'];
				}
			}

			$orphan_product_ids = array();
			foreach ($product_rows as $p) {
				$key = 'book|' . (int)$p['id'] . '|default|0|0';
				$ptype = strtolower((string)$p['type']);
				$legacy_table = strtolower((string)$p['legacy_table']);
				$legacy_id = (int)$p['legacy_id'];

				$publisher_id = 0;
				$board_id = 0;
				$grade_age_type = '';
				$textbook_grade_ids = array();
				$textbook_age_ids = array();
				$category_id = 0;
				$brand_id = 0;
				$colour_id = 0;
				$board_name = '-';
				$grade_name = '-';
				$publisher_name = '';
				$category_name = '';
				$brand_name = '';
				$colour_name = '';
				$sku = isset($p['sku']) ? trim((string)$p['sku']) : '';
				$isbn = isset($p['isbn']) ? trim((string)$p['isbn']) : '';

				$is_textbook = ($ptype === 'textbook' || $legacy_table === 'erp_textbooks');
				$is_notebook = ($ptype === 'notebook' || $legacy_table === 'erp_notebooks');
				$is_stationery = ($ptype === 'stationery' || $legacy_table === 'erp_stationery');

				// Skip (and soft-delete) orphaned erp_products whose legacy textbook/notebook/stationery row was deleted
				if ($legacy_id > 0 && $is_textbook && !isset($textbook_meta[$legacy_id])) {
					$orphan_product_ids[] = (int)$p['id'];
					continue;
				}
				if ($legacy_id > 0 && $is_notebook && !isset($notebook_meta[$legacy_id])) {
					$orphan_product_ids[] = (int)$p['id'];
					continue;
				}
				if ($legacy_id > 0 && $is_stationery && !isset($stationery_meta[$legacy_id])) {
					$orphan_product_ids[] = (int)$p['id'];
					continue;
				}

				// Prefer unified erp_products scalars/maps; fall back to legacy meta when empty.
				$board_id = (int) $p['board_id'];
				$brand_id = (int) $p['brand_id'];
				$category_id = (int) $p['category_id'];
				$colour_id = (int) $p['color_id'];
				$grade_age_type = isset($p['grade_age_type']) ? (string) $p['grade_age_type'] : '';
				$pid = (int) $p['id'];
				$textbook_grade_ids = isset($product_grade_map[$pid]) ? $product_grade_map[$pid] : array();
				$textbook_age_ids = isset($product_age_map[$pid]) ? $product_age_map[$pid] : array();

				if ($is_textbook && $legacy_id > 0 && isset($textbook_meta[$legacy_id])) {
					$tb = $textbook_meta[$legacy_id];
					if ($brand_id <= 0) {
						$brand_id = (int) $tb['publisher_id'];
					}
					if ($board_id <= 0) {
						$board_id = (int) $tb['board_id'];
					}
					if ($grade_age_type === '' && isset($tb['grade_age_type'])) {
						$grade_age_type = (string) $tb['grade_age_type'];
					}
					if ($sku === '' && !empty($tb['sku'])) {
						$sku = trim((string)$tb['sku']);
					}
					if ($isbn === '' && !empty($tb['isbn'])) {
						$isbn = trim((string)$tb['isbn']);
					}
					if (empty($textbook_grade_ids) && isset($textbook_grade_map[$legacy_id])) {
						$textbook_grade_ids = $textbook_grade_map[$legacy_id];
					}
					if (empty($textbook_age_ids) && isset($textbook_age_map[$legacy_id])) {
						$textbook_age_ids = $textbook_age_map[$legacy_id];
					}
				} elseif ($is_notebook && $legacy_id > 0 && isset($notebook_meta[$legacy_id])) {
					$nb = $notebook_meta[$legacy_id];
					if ($brand_id <= 0) {
						$brand_id = (int) $nb['brand_id'];
					}
					if ($sku === '' && !empty($nb['sku'])) {
						$sku = trim((string)$nb['sku']);
					}
					if ($isbn === '' && !empty($nb['isbn'])) {
						$isbn = trim((string)$nb['isbn']);
					}
				} elseif ($is_stationery && $legacy_id > 0 && isset($stationery_meta[$legacy_id])) {
					$st = $stationery_meta[$legacy_id];
					if ($category_id <= 0) {
						$category_id = (int) $st['category_id'];
					}
					if ($brand_id <= 0) {
						$brand_id = (int) $st['brand_id'];
					}
					if ($colour_id <= 0) {
						$colour_id = (int) $st['colour_id'];
					}
					if ($sku === '' && !empty($st['sku'])) {
						$sku = trim((string)$st['sku']);
					}
					if ($isbn === '' && !empty($st['isbn'])) {
						$isbn = trim((string)$st['isbn']);
					}
				}

				$publisher_id = ($is_textbook || $is_notebook) ? $brand_id : 0;
				$publisher_name = isset($publisher_name_map[$publisher_id]) ? $publisher_name_map[$publisher_id] : '';
				$board_name = isset($board_name_map[$board_id]) ? $board_name_map[$board_id] : '-';
				$category_name = isset($category_name_map[$category_id]) ? $category_name_map[$category_id] : '';
				$brand_name = isset($brand_name_map[$brand_id]) ? $brand_name_map[$brand_id] : (isset($publisher_name_map[$brand_id]) ? $publisher_name_map[$brand_id] : '');
				$colour_name = isset($colour_name_map[$colour_id]) ? $colour_name_map[$colour_id] : '';
				if ($is_notebook && $publisher_name === '' && $brand_name !== '') {
					$publisher_name = $brand_name;
				}
				if ($grade_age_type === 'grade' && !empty($textbook_grade_ids)) {
					$names = array();
					foreach ($textbook_grade_ids as $gid) {
						if (isset($textbook_grade_name_map[$gid])) {
							$names[] = $textbook_grade_name_map[$gid];
						}
					}
					$grade_name = !empty($names) ? implode(', ', $names) : '-';
				} elseif ($grade_age_type === 'age' && !empty($textbook_age_ids)) {
					$names = array();
					foreach ($textbook_age_ids as $aid) {
						if (isset($textbook_age_name_map[$aid])) {
							$names[] = $textbook_age_name_map[$aid];
						}
					}
					$grade_name = !empty($names) ? implode(', ', $names) : '-';
				}

				$rows[] = array(
					'item_type' => 'book',
					'item_ref_id' => (int)$p['id'],
					'product_name' => (string)$p['product_name'],
					'image_path' => isset($product_image_map[(int)$p['id']]) ? $product_image_map[(int)$p['id']] : '',
					'uniform_type_name' => !empty($ptype) ? ucfirst($ptype) : '-',
					'gender' => '-',
					'school_name' => '-',
					'branch_name' => '',
					'board_name' => $board_name,
					'grade_name' => $grade_name,
					'school_id' => 0,
					'branch_id' => 0,
					'board_id' => $board_id,
					'grade_ids' => array(),
					'product_type' => $ptype,
					'publisher_id' => $publisher_id,
					'publisher_name' => $publisher_name,
					'grade_age_type' => $grade_age_type,
					'textbook_grade_ids' => $textbook_grade_ids,
					'textbook_age_ids' => $textbook_age_ids,
					'category_id' => $category_id,
					'category_name' => $category_name,
					'brand_id' => $brand_id,
					'brand_name' => $brand_name,
					'colour_id' => $colour_id,
					'colour_name' => $colour_name,
					'sku' => $sku,
					'isbn' => $isbn,
					'variation_key' => 'default',
					'qty_available' => isset($snapshot_map[$key]) ? (float)$snapshot_map[$key] : 0.0,
					'last_stock_update' => isset($movement_map[$key]) ? $movement_map[$key] : NULL
				);
			}

			// Soft-delete orphaned erp_products left behind after textbook/notebook/stationery deletes
			if (!empty($orphan_product_ids)) {
				$orphan_product_ids = array_values(array_unique(array_filter(array_map('intval', $orphan_product_ids))));
				if (!empty($orphan_product_ids)) {
					$this->load->helper('common');
					foreach ($orphan_product_ids as $orphan_product_id) {
						catalog_mark_deleted('erp_products', $orphan_product_id, $this->current_vendor['id']);
					}
				}
			}
		}

		return $rows;
	}
	
	/**
	 * Stationery Index - List all stationery products
	 *
	 * @return	void
	 */
	public function stationery_index()
	{
		// Load models (you'll need to create these models)
		// $this->load->model('Stationery_model');
		// $this->load->model('Category_model');
		
		// Filters
		$filters = array();
		if ($this->input->get('status'))
		{
			$filters['status'] = $this->input->get('status');
		}
		if ($this->input->get('category_id'))
		{
			$filters['category_id'] = $this->input->get('category_id');
		}
		if ($this->input->get('search'))
		{
			$filters['search'] = $this->input->get('search');
		}
		
		// Pagination
		$per_page = 10;
		$page = (int)$this->input->get('page');
		if ($page < 1) $page = 1;
		$offset = ($page - 1) * $per_page;
		
		// Get total count for pagination
		$this->db->select('s.id');
		$this->db->from('erp_stationery s');
		$this->db->join('erp_stationery_categories c', 'c.id = s.category_id', 'left');
		$this->db->where('s.vendor_id', $this->current_vendor['id']);
		catalog_not_deleted('erp_stationery', 's');
		if (!empty($filters['status']))
		{
			$this->db->where('s.status', $filters['status']);
		}
		if (!empty($filters['category_id']))
		{
			$this->db->where('s.category_id', (int) $filters['category_id']);
		}
		if (!empty($filters['search']))
		{
			$this->db->group_start();
			$this->db->like('s.product_name', $filters['search']);
			$this->db->or_like('s.isbn', $filters['search']);
			$this->db->or_like('s.sku', $filters['search']);
			$this->db->group_end();
		}
		$total_stationery = $this->db->count_all_results();
		
		$this->db->select('s.*, c.name AS category_name');
		$this->db->from('erp_stationery s');
		$this->db->join('erp_stationery_categories c', 'c.id = s.category_id', 'left');
		$this->db->where('s.vendor_id', $this->current_vendor['id']);
		catalog_not_deleted('erp_stationery', 's');
		if (!empty($filters['status']))
		{
			$this->db->where('s.status', $filters['status']);
		}
		if (!empty($filters['category_id']))
		{
			$this->db->where('s.category_id', (int) $filters['category_id']);
		}
		if (!empty($filters['search']))
		{
			$this->db->group_start();
			$this->db->like('s.product_name', $filters['search']);
			$this->db->or_like('s.isbn', $filters['search']);
			$this->db->or_like('s.sku', $filters['search']);
			$this->db->group_end();
		}
		$this->db->order_by('s.id', 'DESC');
		$this->db->limit($per_page, $offset);
		$data['stationery_list'] = $this->db->get()->result_array();
		$data['total_stationery'] = $total_stationery;
		$data['per_page'] = $per_page;
		$data['current_page'] = $page;
		$data['total_pages'] = ceil($total_stationery / $per_page);
		
		// Get categories for filter
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['categories'] = $this->db->get('erp_stationery_categories')->result_array();
		
		$data['title'] = 'Manage Stationery';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['filters'] = $filters;
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => 'Stationery', 'active' => true)
		);
		
		// Load content view
		$data['content'] = $this->load->view('vendor/products/stationery/index', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Individual Products Index - List all individual products across different categories
	 *
	 * @return	void
	 */
	public function individual_products()
	{
		$this->load->model('Individual_product_model');
		$this->load->model('Variation_model');
		
		// Filters
		$filters = array();
		if ($this->input->get('status'))
		{
			$filters['status'] = $this->input->get('status');
		}
		if ($this->input->get('product_type'))
		{
			$filters['product_type'] = $this->input->get('product_type');
		}
		if ($this->input->get('search'))
		{
			$filters['search'] = $this->input->get('search');
		}
		if ($this->input->get('category_id'))
		{
			$filters['category_id'] = $this->input->get('category_id');
		}
		
		// Get categories for filter dropdown
		$data['categories'] = $this->Individual_product_model->getCategoriesByVendor($this->current_vendor['id']);
		
		// Pagination
		$per_page = 10;
		$page = (int)$this->input->get('page');
		if ($page < 1) $page = 1;
		$offset = ($page - 1) * $per_page;
		
		$products_list = array();
		
		// Get individual textbooks - simple query
		if (empty($filters['product_type']) || $filters['product_type'] == 'textbook')
		{
			$this->db->select('t.id, t.product_name, t.status, t.sku, t.isbn, t.mrp, t.selling_price');
			$this->db->from('erp_textbooks t');
			$this->db->where('t.vendor_id', $this->current_vendor['id']);
			catalog_not_deleted('erp_textbooks', 't');
			$this->db->where('t.is_individual', 1);
			
			// Apply status filter
			if (isset($filters['status']))
			{
				$this->db->where('t.status', $filters['status']);
			}
			
			// Apply search filter
			if (isset($filters['search']) && !empty($filters['search']))
			{
				$this->db->group_start();
				$this->db->like('t.product_name', $filters['search']);
				$this->db->or_like('t.sku', $filters['search']);
				$this->db->or_like('t.isbn', $filters['search']);
				$this->db->group_end();
			}
			
			$textbooks = $this->db->get()->result_array();
		foreach ($textbooks as $textbook)
		{
			$product = array(
				'id' => $textbook['id'],
				'product_name' => $textbook['product_name'],
				'product_type' => 'textbook',
				'status' => isset($textbook['status']) ? $textbook['status'] : 'inactive',
				'image' => '',
				'sku' => '',
				'isbn' => '',
				'mrp' => 0,
				'selling_price' => 0,
				'additional_info' => ''
			);
			
			// Get main image (is_main = 1), fallback to first image if no main image
			$this->db->select('image_path');
			$this->db->from('erp_textbook_images');
			$this->db->where('textbook_id', $textbook['id']);
			$this->db->where('is_main', 1);
			$this->db->limit(1);
			$img_query = $this->db->get();
			if ($img_query->num_rows() > 0) {
				$image_path = $img_query->row()->image_path;
				// Handle different path formats
				if (strpos($image_path, 'assets/uploads/') === 0) {
					$product['image'] = $image_path;
				} elseif (strpos($image_path, 'uploads/') === 0) {
					$product['image'] = 'assets/' . $image_path;
				} else {
					$product['image'] = 'assets/uploads/' . ltrim($image_path, '/');
				}
				
				$image_order = $this->input->post('image_order');
				$main_image_id = $this->input->post('main_image_id');
				$deleted_image_ids = $this->input->post('deleted_image_ids');
				$this->config->load('upload');
				$uploadCfg = $this->config->item('textbook_upload');
				
				if (!empty($deleted_image_ids))
				{
					$deleted_ids = explode(',', $deleted_image_ids);
					$deleted_ids = array_filter(array_map('trim', $deleted_ids));
					
					if (!empty($deleted_ids))
					{
						$this->db->where('textbook_id', $id);
						$this->db->where_in('id', $deleted_ids);
						$images_to_delete = $this->db->get('erp_textbook_images')->result_array();
						
						foreach ($images_to_delete as $img)
						{
							$image_path = rtrim($uploadCfg['root_path'], '/') . '/' . ltrim($img['image_path'], '/');
							if (file_exists($image_path)) { @unlink($image_path); }
						}
						
						$this->db->where('textbook_id', $id);
						$this->db->where_in('id', $deleted_ids);
						$this->db->delete('erp_textbook_images');
					}
				}
				
				if (!empty($main_image_id) && is_numeric($main_image_id))
				{
					$this->db->where('id', $main_image_id);
					$this->db->where('textbook_id', $id);
					if ($this->db->count_all_results('erp_textbook_images') == 1)
					{
						$this->db->where('textbook_id', $id)->update('erp_textbook_images', array('is_main' => 0));
						$this->db->where('id', $main_image_id)->where('textbook_id', $id)->update('erp_textbook_images', array('is_main' => 1));
					}
				}
				
				if (!empty($image_order))
				{
					$image_ids = explode(',', $image_order);
					$image_ids = array_filter(array_map('trim', $image_ids));
					
					foreach ($image_ids as $order => $image_id)
					{
						$image_id = trim($image_id);
						if (!empty($image_id) && is_numeric($image_id))
						{
							$this->db->where('id', $image_id);
							$this->db->where('textbook_id', $id);
							$image = $this->db->get('erp_textbook_images')->row_array();
							
							if ($image)
							{
								$this->db->where('id', $image_id);
								$this->db->update('erp_textbook_images', array(
									'image_order' => $order
								));
							}
						}
					}
				}
			} else {
				// If no main image found, use first image by order
				$this->db->select('image_path');
				$this->db->from('erp_textbook_images');
				$this->db->where('textbook_id', $textbook['id']);
				$this->db->order_by('image_order', 'ASC');
				$this->db->limit(1);
				$img_query = $this->db->get();
				if ($img_query->num_rows() > 0) {
					$image_path = $img_query->row()->image_path;
					// Handle different path formats
					if (strpos($image_path, 'assets/uploads/') === 0) {
						$product['image'] = $image_path;
					} elseif (strpos($image_path, 'uploads/') === 0) {
						$product['image'] = 'assets/' . $image_path;
					} else {
						$product['image'] = 'assets/uploads/' . ltrim($image_path, '/');
					}
				}
			}
			
			// Use data from query
			$product['sku'] = isset($textbook['sku']) ? $textbook['sku'] : '';
			$product['isbn'] = isset($textbook['isbn']) ? $textbook['isbn'] : '';
			$product['mrp'] = isset($textbook['mrp']) ? $textbook['mrp'] : 0;
			$product['selling_price'] = isset($textbook['selling_price']) ? $textbook['selling_price'] : 0;
			
			$products_list[] = $product;
		}
		}
		
		// Get individual notebooks - simple query
		if (empty($filters['product_type']) || $filters['product_type'] == 'notebook')
		{
			$this->db->select('n.id, n.product_name, n.status, n.sku, n.isbn, n.mrp, n.selling_price');
			$this->db->from('erp_notebooks n');
			$this->db->where('n.vendor_id', $this->current_vendor['id']);
		catalog_not_deleted('erp_notebooks', 'n');
			$this->db->where('n.is_individual', 1);
			
			// Apply status filter
			if (isset($filters['status']))
			{
				$this->db->where('n.status', $filters['status']);
			}
			
			// Apply search filter
			if (isset($filters['search']) && !empty($filters['search']))
			{
				$this->db->group_start();
				$this->db->like('n.product_name', $filters['search']);
				$this->db->or_like('n.sku', $filters['search']);
				$this->db->or_like('n.isbn', $filters['search']);
				$this->db->group_end();
			}
			
			$notebooks = $this->db->get()->result_array();
		foreach ($notebooks as $notebook)
		{
			$product = array(
				'id' => $notebook['id'],
				'product_name' => $notebook['product_name'],
				'product_type' => 'notebook',
				'status' => isset($notebook['status']) ? $notebook['status'] : 'inactive',
				'image' => '',
				'sku' => '',
				'isbn' => '',
				'mrp' => 0,
				'selling_price' => 0,
				'additional_info' => ''
			);
			
			// Get main image (is_main = 1), fallback to first image if no main image
			$this->db->select('image_path');
			$this->db->from('erp_notebook_images');
			$this->db->where('notebook_id', $notebook['id']);
			$this->db->where('is_main', 1);
			$this->db->limit(1);
			$img_query = $this->db->get();
			if ($img_query->num_rows() > 0) {
				$image_path = $img_query->row()->image_path;
				// Handle different path formats
				if (strpos($image_path, 'assets/uploads/') === 0) {
					$product['image'] = $image_path;
				} elseif (strpos($image_path, 'vendors/') === 0) {
					$product['image'] = 'assets/uploads/' . $image_path;
				} else {
					$product['image'] = 'assets/uploads/' . ltrim($image_path, '/');
				}
			} else {
				// If no main image found, use first image by order
				$this->db->select('image_path');
				$this->db->from('erp_notebook_images');
				$this->db->where('notebook_id', $notebook['id']);
				$this->db->order_by('image_order', 'ASC');
				$this->db->limit(1);
				$img_query = $this->db->get();
				if ($img_query->num_rows() > 0) {
					$image_path = $img_query->row()->image_path;
					// Handle different path formats
					if (strpos($image_path, 'assets/uploads/') === 0) {
						$product['image'] = $image_path;
					} elseif (strpos($image_path, 'vendors/') === 0) {
						$product['image'] = 'assets/uploads/' . $image_path;
					} else {
						$product['image'] = 'assets/uploads/' . ltrim($image_path, '/');
					}
				}
			}
			
			// Use data from query
			$product['sku'] = isset($notebook['sku']) ? $notebook['sku'] : '';
			$product['isbn'] = isset($notebook['isbn']) ? $notebook['isbn'] : '';
			$product['mrp'] = isset($notebook['mrp']) ? $notebook['mrp'] : 0;
			$product['selling_price'] = isset($notebook['selling_price']) ? $notebook['selling_price'] : 0;
			
			$products_list[] = $product;
		}
		}
		
		// Get individual stationery - simple query
		if (empty($filters['product_type']) || $filters['product_type'] == 'stationery')
		{
			$this->db->select('s.id, s.product_name, s.status, s.sku, s.mrp, s.selling_price');
			$this->db->from('erp_stationery s');
			$this->db->where('s.vendor_id', $this->current_vendor['id']);
			catalog_not_deleted('erp_stationery', 's');
			$this->db->where('s.is_individual', 1);
			
			// Apply status filter
			if (isset($filters['status']))
			{
				$this->db->where('s.status', $filters['status']);
			}
			
			// Apply search filter
			if (isset($filters['search']) && !empty($filters['search']))
			{
				$this->db->group_start();
				$this->db->like('s.product_name', $filters['search']);
				$this->db->or_like('s.sku', $filters['search']);
				$this->db->group_end();
			}
			
			$stationery = $this->db->get()->result_array();
		foreach ($stationery as $item)
		{
			$product = array(
				'id' => $item['id'],
				'product_name' => $item['product_name'],
				'product_type' => 'stationery',
				'status' => isset($item['status']) ? $item['status'] : 'inactive',
				'image' => '',
				'sku' => '',
				'isbn' => '',
				'mrp' => 0,
				'selling_price' => 0,
				'additional_info' => ''
			);
			
			// Get main image (is_main = 1), fallback to first image if no main image
			$this->db->select('image_path');
			$this->db->from('erp_stationery_images');
			$this->db->where('stationery_id', $item['id']);
			$this->db->where('is_main', 1);
			$this->db->limit(1);
			$img_query = $this->db->get();
			if ($img_query->num_rows() > 0) {
				$image_path = $img_query->row()->image_path;
				// Handle different path formats
				if (strpos($image_path, 'assets/uploads/') === 0) {
					$product['image'] = $image_path;
				} elseif (strpos($image_path, 'vendors/') === 0) {
					$product['image'] = 'assets/uploads/' . $image_path;
				} else {
					$product['image'] = 'assets/uploads/' . ltrim($image_path, '/');
				}
			} else {
				// If no main image found, use first image by order
				$this->db->select('image_path');
				$this->db->from('erp_stationery_images');
				$this->db->where('stationery_id', $item['id']);
				$this->db->order_by('image_order', 'ASC');
				$this->db->limit(1);
				$img_query = $this->db->get();
				if ($img_query->num_rows() > 0) {
					$image_path = $img_query->row()->image_path;
					// Handle different path formats
					if (strpos($image_path, 'assets/uploads/') === 0) {
						$product['image'] = $image_path;
					} elseif (strpos($image_path, 'vendors/') === 0) {
						$product['image'] = 'assets/uploads/' . $image_path;
					} else {
						$product['image'] = 'assets/uploads/' . ltrim($image_path, '/');
					}
				}
			}
			
			// Use data from query
			$product['sku'] = isset($item['sku']) ? $item['sku'] : '';
			$product['mrp'] = isset($item['mrp']) ? $item['mrp'] : 0;
			$product['selling_price'] = isset($item['selling_price']) ? $item['selling_price'] : 0;
			
			$products_list[] = $product;
		}
		}
		
		// Get individual uniforms - simple query (only basic fields)
		if (empty($filters['product_type']) || $filters['product_type'] == 'uniform')
		{
			$this->db->select('u.id, u.product_name, u.status, u.price');
			$this->db->from('erp_uniforms u');
			$this->db->where('u.vendor_id', $this->current_vendor['id']);
			catalog_not_deleted('erp_uniforms', 'u');
			$this->db->where('u.is_individual', 1);
			
			// Apply status filter
			if (isset($filters['status']))
			{
				$this->db->where('u.status', $filters['status']);
			}
			
			// Apply search filter
			if (isset($filters['search']) && !empty($filters['search']))
			{
				$this->db->like('u.product_name', $filters['search']);
			}
			
			$uniforms = $this->db->get()->result_array();
		foreach ($uniforms as $uniform)
		{
			$product = array(
				'id' => $uniform['id'],
				'product_name' => $uniform['product_name'],
				'product_type' => 'uniform',
				'status' => isset($uniform['status']) ? $uniform['status'] : 'inactive',
				'image' => '',
				'sku' => '',
				'isbn' => '',
				'mrp' => 0,
				'selling_price' => 0,
				'additional_info' => ''
			);
			
			// Get main image (is_main = 1), fallback to first image if no main image
			$this->db->select('image_path');
			$this->db->from('erp_uniform_images');
			$this->db->where('uniform_id', $uniform['id']);
			$this->db->where('is_main', 1);
			$this->db->limit(1);
			$img_query = $this->db->get();
			if ($img_query->num_rows() > 0) {
				$image_path = $img_query->row()->image_path;
				// Handle different path formats
				if (strpos($image_path, 'assets/uploads/') === 0) {
					$product['image'] = $image_path;
				} elseif (strpos($image_path, 'vendors/') === 0) {
					$product['image'] = 'assets/uploads/' . $image_path;
				} else {
					$product['image'] = 'assets/uploads/' . ltrim($image_path, '/');
				}
			} else {
				// If no main image found, use first image by order
				$this->db->select('image_path');
				$this->db->from('erp_uniform_images');
				$this->db->where('uniform_id', $uniform['id']);
				$this->db->order_by('image_order', 'ASC');
				$this->db->limit(1);
				$img_query = $this->db->get();
				if ($img_query->num_rows() > 0) {
					$image_path = $img_query->row()->image_path;
					// Handle different path formats
					if (strpos($image_path, 'assets/uploads/') === 0) {
						$product['image'] = $image_path;
					} elseif (strpos($image_path, 'vendors/') === 0) {
						$product['image'] = 'assets/uploads/' . $image_path;
					} else {
						$product['image'] = 'assets/uploads/' . ltrim($image_path, '/');
					}
				}
			}
			
			// Use data from query (uniforms use 'price' not 'mrp' or 'selling_price')
			if (isset($uniform['price'])) {
				$product['selling_price'] = $uniform['price'];
				$product['mrp'] = $uniform['price'];
			}
			
			$products_list[] = $product;
		}
		}
		
		// Get cloths from erp_products
		if ($this->db->table_exists('erp_products') && (empty($filters['product_type']) || $filters['product_type'] == 'cloths'))
		{
			$this->db->select('id, product_name, status, isbn, sku, product_mrp, selling_price');
			$this->db->from('erp_products');
			$this->db->where('vendor_id', $this->current_vendor['id']);
			$this->db->where('type', 'cloths');
			$this->db->where('is_deleted', 0);
			if (isset($filters['status'])) {
				$this->db->where('status', $this->Product_model->normalize_product_status($filters['status']));
			}
			if (!empty($filters['search'])) {
				$this->db->group_start();
				$this->db->like('product_name', $filters['search']);
				$this->db->or_like('sku', $filters['search']);
				$this->db->or_like('isbn', $filters['search']);
				$this->db->group_end();
			}
			$cloth_rows = $this->db->get()->result_array();
			foreach ($cloth_rows as $crow) {
				$product = array(
					'id' => $crow['id'],
					'product_name' => $crow['product_name'],
					'product_type' => 'cloths',
					'status' => ((int) $crow['status'] === 1) ? 'active' : 'inactive',
					'image' => '',
					'sku' => isset($crow['sku']) ? $crow['sku'] : '',
					'isbn' => isset($crow['isbn']) ? $crow['isbn'] : '',
					'mrp' => isset($crow['product_mrp']) ? $crow['product_mrp'] : 0,
					'selling_price' => isset($crow['selling_price']) ? $crow['selling_price'] : 0,
					'additional_info' => '',
				);
				$img = $this->Product_model->get_main_product_image($crow['id'], $this->current_vendor['id']);
				if ($img && !empty($img['image_path'])) {
					$image_path = $img['image_path'];
					if (strpos($image_path, 'assets/uploads/') === 0) {
						$product['image'] = $image_path;
					} elseif (strpos($image_path, 'uploads/') === 0) {
						$product['image'] = 'assets/' . $image_path;
					} else {
						$product['image'] = 'assets/uploads/' . ltrim($image_path, '/');
					}
				}
				$products_list[] = $product;
			}
		}
		
		// Get individual products from erp_individual_products table
		if (empty($filters['product_type']) || $filters['product_type'] == 'individual')
		{
			$individual_filters = array();
			if (isset($filters['status']))
			{
				$individual_filters['status'] = $filters['status'];
			}
			if (isset($filters['search']))
			{
				$individual_filters['search'] = $filters['search'];
			}
			if (isset($filters['category_id']))
			{
				$individual_filters['category_id'] = $filters['category_id'];
			}
			
			$individual_products = $this->Individual_product_model->getProductsByVendor($this->current_vendor['id'], $individual_filters);
			
			foreach ($individual_products as $ind_product)
			{
				$product = array(
					'id' => $ind_product['id'],
					'product_name' => $ind_product['product_name'],
					'product_type' => 'individual',
					'status' => isset($ind_product['status']) ? $ind_product['status'] : 'inactive',
					'image' => '',
					'sku' => isset($ind_product['sku']) ? $ind_product['sku'] : '',
					'isbn' => isset($ind_product['isbn']) ? $ind_product['isbn'] : '',
					'mrp' => isset($ind_product['mrp']) ? $ind_product['mrp'] : 0,
					'selling_price' => isset($ind_product['selling_price']) ? $ind_product['selling_price'] : 0,
					'additional_info' => ''
				);
				
				// Get main image
				$images = $this->Individual_product_model->getProductImages($ind_product['id']);
				if (!empty($images))
				{
					foreach ($images as $img)
					{
						if (isset($img['is_main']) && $img['is_main'] == 1)
						{
							$image_path = $img['image_path'];
							if (strpos($image_path, 'assets/uploads/') === 0) {
								$product['image'] = $image_path;
							} elseif (strpos($image_path, 'uploads/') === 0) {
								$product['image'] = 'assets/' . $image_path;
							} elseif (strpos($image_path, 'vendors/') === 0) {
								$product['image'] = 'assets/uploads/' . $image_path;
							} else {
								$product['image'] = 'assets/uploads/' . ltrim($image_path, '/');
							}
							break;
						}
					}
					// If no main image, use first image
					if (empty($product['image']) && !empty($images[0]))
					{
						$image_path = $images[0]['image_path'];
						if (strpos($image_path, 'assets/uploads/') === 0) {
							$product['image'] = $image_path;
						} elseif (strpos($image_path, 'uploads/') === 0) {
							$product['image'] = 'assets/' . $image_path;
						} elseif (strpos($image_path, 'vendors/') === 0) {
							$product['image'] = 'assets/uploads/' . $image_path;
						} else {
							$product['image'] = 'assets/uploads/' . ltrim($image_path, '/');
						}
					}
				}
				
				// Get categories
				$categories = $this->Individual_product_model->getProductCategories($ind_product['id']);
				if (!empty($categories))
				{
					$category_names = array();
					foreach ($categories as $cat)
					{
						$category_names[] = $cat['name'];
					}
					$product['categories'] = $category_names;
					$product['category_display'] = implode(', ', $category_names);
				}
				else
				{
					$product['categories'] = array();
					$product['category_display'] = '';
				}
				
				// Get variation types and combinations for individual products
				$variation_types = $this->Variation_model->getProductVariationTypes($ind_product['id']);
				if (!empty($variation_types))
				{
					$variation_type_names = array();
					foreach ($variation_types as $vt)
					{
						$variation_type_names[] = $vt['name'];
					}
					$product['variation_types'] = $variation_type_names;
					$product['variation_types_display'] = implode(', ', $variation_type_names);
					
					// Get combinations count
					$combinations = $this->Variation_model->getProductCombinations($ind_product['id']);
					$product['variation_combinations_count'] = count($combinations);
					
					// Calculate price range from combinations
					if (!empty($combinations))
					{
						$mrp_values = array();
						$selling_price_values = array();
						foreach ($combinations as $combo)
						{
							if (isset($combo['mrp']) && $combo['mrp'] > 0) $mrp_values[] = (float)$combo['mrp'];
							if (isset($combo['selling_price']) && $combo['selling_price'] > 0) $selling_price_values[] = (float)$combo['selling_price'];
						}
						if (!empty($mrp_values))
						{
							$product['min_mrp'] = min($mrp_values);
							$product['max_mrp'] = max($mrp_values);
						}
						if (!empty($selling_price_values))
						{
							$product['min_selling_price'] = min($selling_price_values);
							$product['max_selling_price'] = max($selling_price_values);
						}
					}
					$product['has_variations'] = true;
				}
				else
				{
					$product['variation_types'] = array();
					$product['variation_types_display'] = '';
					$product['variation_combinations_count'] = 0;
					$product['has_variations'] = false;
				}
				
				$products_list[] = $product;
			}
		}
		
		// Sort by product name
		usort($products_list, function($a, $b) {
			return strcmp($a['product_name'], $b['product_name']);
		});
		
		// Get total count
		$total_products = count($products_list);
		
		// Apply pagination
		$products_list = array_slice($products_list, $offset, $per_page);
		
		$data['products_list'] = $products_list;
		$data['total_products'] = $total_products;
		$data['per_page'] = $per_page;
		$data['current_page'] = $page;
		$data['total_pages'] = ceil($total_products / $per_page);
		$data['filters'] = $filters;
		
		$data['title'] = 'Manage Individual Products';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => 'Individual Products', 'active' => true)
		);
		
		// Load content view
		$data['content'] = $this->load->view('vendor/products/individual-products/index', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Individual product bulk import — preview and confirm by ISBN.
	 */
	public function individual_products_import()
	{
		$this->load->model('Book_product_import_model');
		$data = array(
			'title' => 'Bulk Import Individual Products - ' . $this->current_vendor['name'],
			'current_vendor' => $this->current_vendor,
			'vendor_domain' => $this->getVendorDomainForUrl(),
			'has_pos_books' => FALSE,
			'import_preview' => NULL,
			'import_results' => NULL,
			'preview_submit_url' => base_url('products/individual-products/import'),
			'breadcrumb' => array(
				array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
				array('label' => 'Products', 'url' => '#'),
				array('label' => 'Individual Products', 'url' => base_url('products/individual-products')),
				array('label' => 'Bulk Import', 'active' => true),
			),
		);

		if ($this->input->method() === 'post')
		{
			$import_action = strtolower(trim((string) $this->input->post('import_action')));
			if ($import_action === 'confirm')
			{
				$submitted_rows = $this->readCatalogImportConfirmRows();
				if (!is_array($submitted_rows) || empty($submitted_rows))
				{
					$this->session->set_flashdata('error', 'No rows selected for import.');
				}
				else
				{
					try
					{
						$data['import_results'] = $this->Book_product_import_model->commitPreviewRows(
							'individual',
							$this->current_vendor['id'],
							$submitted_rows,
							'website'
						);
						$summary = $data['import_results'];
						$this->session->set_flashdata(
							'success',
							'Import finished: ' . (int) $summary['created'] . ' created, '
							. (int) $summary['updated'] . ' updated, '
							. (int) $summary['failed'] . ' failed.'
						);
					}
					catch (Exception $e)
					{
						$this->session->set_flashdata('error', $e->getMessage());
					}
				}
			}
			else
			{
				$upload = $this->processBookImportUpload();
				if ($upload['error'])
				{
					$this->session->set_flashdata('error', $upload['error']);
				}
				else
				{
					try
					{
						$data['import_preview'] = $this->Book_product_import_model->previewImport(
							'individual',
							$upload['path'],
							$this->current_vendor['id'],
							'website'
						);
					}
					catch (Exception $e)
					{
						$this->session->set_flashdata('error', $e->getMessage());
					}
					@unlink($upload['path']);
				}
			}
		}

		$data['content'] = $this->load->view('vendor/products/individual-products/import', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Download individual-product import template (.xlsx).
	 */
	public function individual_products_import_template()
	{
		$this->output->enable_profiler(FALSE);
		$this->load->model('Book_product_import_model');
		try
		{
			$spreadsheet = $this->Book_product_import_model->buildIndividualTemplate($this->current_vendor['id']);
			$this->Book_product_import_model->streamSpreadsheet($spreadsheet, 'individual_products_import_template.xlsx');
		}
		catch (Exception $e)
		{
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url('products/individual-products/import'));
		}
	}

	/**
	 * Download every current individual product in the website import columns.
	 */
	public function individual_products_import_all()
	{
		$this->output->enable_profiler(FALSE);
		$this->load->model('Book_product_import_model');
		try
		{
			$spreadsheet = $this->Book_product_import_model->buildCatalogExport('individual', $this->current_vendor['id']);
			$this->Book_product_import_model->streamSpreadsheet($spreadsheet, 'individual_products_all.xlsx');
		}
		catch (Exception $e)
		{
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url('products/individual-products/import'));
		}
	}
	
	/**
	 * Individual Products Add - Show add form
	 *
	 * @return	void
	 */
	public function individual_products_add()
	{
		$this->load->model('Individual_product_model');
		$this->load->model('Variation_model');
		
		// Get parent categories (categories without parent)
		$data['parent_categories'] = $this->Individual_product_model->getParentCategoriesByVendor($this->current_vendor['id']);
		
		// Get all categories (for subcategory dropdown)
		$data['categories'] = $this->Individual_product_model->getCategoriesByVendor($this->current_vendor['id']);
		
		// Get variation types for the new flexible system
		$data['variation_types'] = $this->Variation_model->getVariationTypesByVendor($this->current_vendor['id']);
		
		$data['title'] = 'Add Individual Product';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => 'Individual Products', 'url' => base_url($this->config->item('base_url') . '/products/individual-products')),
			array('label' => 'Add Product', 'active' => true)
		);
		
		// Load content view
		$data['content'] = $this->load->view('vendor/products/individual-products/add', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Individual Products Save - Save product
	 *
	 * @return	void
	 */
	public function individual_products_save()
	{
		$this->load->library('form_validation');
		$this->load->model('Individual_product_model');
		$this->load->model('Variation_model');
		
		// Validation rules
		$this->form_validation->set_rules('product_name', 'Product Name', 'required|trim');
		$this->form_validation->set_rules('category_id', 'Category', 'required|integer');
		$this->form_validation->set_rules('subcategory_id', 'Subcategory', 'required|integer');
		$this->form_validation->set_rules('min_quantity', 'Min Quantity', 'required|integer|greater_than[0]');
		$this->form_validation->set_rules('product_origin', 'Product Origin', 'required|trim');
		$this->form_validation->set_rules('product_description', 'Product Description', 'required|trim');
		$this->form_validation->set_rules('gst_percentage', 'GST (%)', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
		
		// Check if using variations
		$variation_type_ids = $this->input->post('variation_type_ids');
		$has_variations = !empty($variation_type_ids) && is_array($variation_type_ids) && count($variation_type_ids) > 0;
		
		// Price validation - if no variations, require base price
		if (!$has_variations)
		{
			$this->form_validation->set_rules('mrp', 'MRP', 'required|numeric|greater_than_equal_to[0]');
			$this->form_validation->set_rules('selling_price', 'Selling Price', 'required|numeric|greater_than_equal_to[0]|callback_validate_selling_price_less_than_mrp');
		}
		
		if ($this->form_validation->run() == FALSE)
		{
			// Reload form with errors
			$this->individual_products_add();
			return;
		}
		
		// Manual validation: selling price must be less than or equal to MRP
		$mrp = $this->input->post('mrp');
		$selling_price = $this->input->post('selling_price');
		if (!$has_variations && !empty($mrp) && !empty($selling_price) && $selling_price > $mrp)
		{
			$this->session->set_flashdata('error', 'Selling price must be less than or equal to MRP.');
			$this->load->helper('common');
			$vendor_domain = $this->getVendorDomainForUrl();
			redirect(vendor_url('products/individual-products/add', $vendor_domain));
			return;
		}
		
		// Check SKU uniqueness if provided
		$sku = $this->input->post('sku');
		if (!empty($sku))
		{
			if ($this->Individual_product_model->checkSkuExists($sku, $this->current_vendor['id']))
			{
				$this->session->set_flashdata('error', 'SKU already exists. Please use a different SKU.');
				$this->load->helper('common');
				$vendor_domain = $this->getVendorDomainForUrl();
				redirect(vendor_url('products/individual-products/add', $vendor_domain));
				return;
			}
		}
		
		// Prepare product data
		$product_data = array(
			'vendor_id' => $this->current_vendor['id'],
			'product_name' => $this->input->post('product_name'),
			'display_name' => $this->input->post('display_name'),
			'isbn' => $this->input->post('isbn'),
			'barcode' => $this->input->post('barcode'),
			'sku' => $sku,
			'min_quantity' => $this->input->post('min_quantity'),
			'days_to_exchange' => $this->input->post('days_to_exchange') ? $this->input->post('days_to_exchange') : NULL,
			'product_origin' => $this->input->post('product_origin'),
			'product_description' => $this->input->post('product_description'),
			'packaging_length' => $this->input->post('packaging_length') ? $this->input->post('packaging_length') : NULL,
			'packaging_width' => $this->input->post('packaging_width') ? $this->input->post('packaging_width') : NULL,
			'packaging_height' => $this->input->post('packaging_height') ? $this->input->post('packaging_height') : NULL,
			'packaging_weight' => $this->input->post('packaging_weight') ? $this->input->post('packaging_weight') : NULL,
			'gst_percentage' => $this->input->post('gst_percentage'),
			'hsn' => $this->input->post('hsn'),
			'mrp' => $has_variations ? 0.00 : $this->input->post('mrp'),
			'selling_price' => $has_variations ? 0.00 : $this->input->post('selling_price'),
			'cost_price' => $has_variations ? 0.00 : $this->parseCostPricePost(),
			'meta_title' => $this->input->post('meta_title'),
			'meta_keywords' => $this->input->post('meta_keywords'),
			'meta_description' => $this->input->post('meta_description'),
			'variation_type' => 'custom', // Mark as using custom variation system
			'status' => 'active'
		);
		
		// Create product
		$this->Product_model->ensure_cost_price_columns();
		$product_id = $this->Individual_product_model->createProduct($product_data);
		
		if ($product_id)
		{
			$this->Product_model->upsert_product_by_legacy(
				'erp_individual_products',
				$product_id,
				$this->current_vendor['id'],
				$this->individualUnifiedProductPayload($product_data, $product_id)
			);
			// Add categories - handle both category_id and subcategory_id
			$category_ids = array();
			
			// Add main category if selected
			$category_id = $this->input->post('category_id');
			if (!empty($category_id))
			{
				$category_ids[] = $category_id;
			}
			
			// Add subcategory if selected
			$subcategory_id = $this->input->post('subcategory_id');
			if (!empty($subcategory_id))
			{
				$category_ids[] = $subcategory_id;
			}
			
			if (!empty($category_ids))
			{
				$this->Individual_product_model->addProductCategories($product_id, $category_ids);
			}
			$this->Product_model->sync_product_maps_from_legacy(
				'erp_individual_products',
				$product_id,
				$this->current_vendor['id']
			);
			
			// Handle flexible variation system
			if ($has_variations)
			{
				// Add variation types to product
				$this->Variation_model->addProductVariationTypes($product_id, $variation_type_ids);
				
				// Get and save combinations with pricing
				$combinations_json = $this->input->post('variation_combinations');
				if (!empty($combinations_json))
				{
					$combinations = json_decode($combinations_json, TRUE);
					if (is_array($combinations) && !empty($combinations))
					{
						// Format combinations for saving
						$formatted_combinations = array();
						foreach ($combinations as $combo)
						{
							if (isset($combo['key']) && isset($combo['values']))
							{
								$formatted_combinations[] = array(
									'key' => $combo['key'],
									'values' => $combo['values'],
									'data' => isset($combo['data']) ? $combo['data'] : array(),
									'mrp' => isset($combo['mrp']) ? (float)$combo['mrp'] : 0.00,
									'selling_price' => isset($combo['selling_price']) ? (float)$combo['selling_price'] : 0.00,
									'stock_quantity' => isset($combo['stock_quantity']) ? (int)$combo['stock_quantity'] : NULL,
									'sku' => isset($combo['sku']) ? $combo['sku'] : NULL
								);
							}
						}
						
						if (!empty($formatted_combinations))
						{
							$this->Variation_model->saveProductCombinations($product_id, $formatted_combinations);
							$this->Variation_model->syncUnifiedProductPrices($product_id);
						}
					}
				}
			}
			
			// Handle image uploads
			$this->handleIndividualProductImageUploads($product_id);
			
			$this->session->set_flashdata('success', 'Product added successfully.');
			redirect(base_url('products/individual-products'));
		}
		else
		{
			$this->session->set_flashdata('error', 'Failed to add product. Please try again.');
			redirect(base_url('products/individual-products/add'));
		}
	}
	
	/**
	 * Individual Products Edit - Show edit form
	 *
	 * @param	int	$id	Product ID
	 * @return	void
	 */
	public function individual_products_edit($id = NULL)
	{
		if (empty($id))
		{
			show_404();
		}
		
		$this->load->model('Individual_product_model');
		$this->load->model('Variation_model');
		
		// Get product data - check all tables since products can come from different sources
		$product = NULL;
		$product_type = NULL;
		
		// First check erp_individual_products table
		$product = $this->Individual_product_model->getProductById($id);
		if ($product && $product['vendor_id'] == $this->current_vendor['id'])
		{
			$product_type = 'individual';
		}
		else
		{
			// Check textbooks table
			$this->db->where('id', $id);
			$this->db->where('vendor_id', $this->current_vendor['id']);
			$this->db->where('is_individual', 1);
			$textbook = $this->db->get('erp_textbooks')->row_array();
			if ($textbook && !catalog_row_deleted($textbook))
			{
				$product = $textbook;
				$product_type = 'textbook';
			}
			
			// Check notebooks table
			if (!$product)
			{
				$this->db->where('id', $id);
				$this->db->where('vendor_id', $this->current_vendor['id']);
				$this->db->where('is_individual', 1);
				$notebook = $this->db->get('erp_notebooks')->row_array();
				if ($notebook && !catalog_row_deleted($notebook))
				{
					$product = $notebook;
					$product_type = 'notebook';
				}
			}
			
			// Check stationery table
			if (!$product)
			{
				$this->db->where('id', $id);
				$this->db->where('vendor_id', $this->current_vendor['id']);
				$this->db->where('is_individual', 1);
				$stationery = $this->db->get('erp_stationery')->row_array();
				if ($stationery && !catalog_row_deleted($stationery))
				{
					$product = $stationery;
					$product_type = 'stationery';
				}
			}
			
			// Check uniforms table
			if (!$product)
			{
				$this->db->where('id', $id);
				$this->db->where('vendor_id', $this->current_vendor['id']);
				$this->db->where('is_individual', 1);
				$uniform = $this->db->get('erp_uniforms')->row_array();
				if ($uniform && !catalog_row_deleted($uniform))
				{
					$product = $uniform;
					$product_type = 'uniform';
				}
			}
		}
		
		if (!$product || catalog_row_deleted($product))
		{
			show_404();
		}
		
		// If product is from another table (not erp_individual_products), redirect to appropriate edit page
		if ($product_type && $product_type != 'individual')
		{
			switch ($product_type)
			{
				case 'textbook':
					redirect(base_url('products/textbook/edit/' . $id));
					break;
				case 'notebook':
					redirect($this->config->item('base_url') . '/products/notebook/edit/' . $id);
					break;
				case 'stationery':
					redirect($this->config->item('base_url') . '/products/stationery/edit/' . $id);
					break;
				case 'uniform':
					redirect($this->config->item('base_url') . '/products/uniforms/edit/' . $id);
					break;
				case 'cloths':
					redirect($this->config->item('base_url') . '/products/cloths/edit/' . $id);
					break;
			}
			return;
		}
		
		// Get parent categories
		$data['parent_categories'] = $this->Individual_product_model->getParentCategoriesByVendor($this->current_vendor['id']);
		
		// Get all categories (for subcategory dropdown)
		$data['categories'] = $this->Individual_product_model->getCategoriesByVendor($this->current_vendor['id']);
		
		// Get product categories
		$product_categories = $this->Individual_product_model->getProductCategories($id);
		$data['selected_category_id'] = NULL;
		$data['selected_subcategory_id'] = NULL;
		
		foreach ($product_categories as $cat)
		{
			if (empty($cat['parent_id']))
			{
				$data['selected_category_id'] = $cat['id'];
			}
			else
			{
				$data['selected_subcategory_id'] = $cat['id'];
			}
		}
		
		// Get subcategories for selected category
		$data['subcategories'] = array();
		if ($data['selected_category_id'])
		{
			$data['subcategories'] = $this->Individual_product_model->getSubcategoriesByParent($data['selected_category_id']);
		}
		
		// Get variation types
		$data['variation_types'] = $this->Variation_model->getVariationTypesByVendor($this->current_vendor['id']);
		
		// Get product variation types
		$product_variation_types = $this->Variation_model->getProductVariationTypes($id);
		$data['selected_variation_type_ids'] = array();
		foreach ($product_variation_types as $type)
		{
			$data['selected_variation_type_ids'][] = $type['id'];
		}
		
		// Get product combinations
		$data['product_combinations'] = array();
		if (!empty($data['selected_variation_type_ids']))
		{
			$combinations = $this->Variation_model->getProductCombinations($id);
			
			// Debug: Log raw combinations
			log_message('debug', 'Product ID: ' . $id . ' - Found ' . count($combinations) . ' combinations');
			
			foreach ($combinations as $combo)
			{
				// Format for frontend
				$formatted_combo = array(
					'id' => isset($combo['id']) ? $combo['id'] : NULL,
					'key' => isset($combo['combination_key']) ? $combo['combination_key'] : '',
					'data' => !empty($combo['combination_data']) ? json_decode($combo['combination_data'], TRUE) : array(),
					'values' => array(),
					'mrp' => isset($combo['mrp']) ? (float)$combo['mrp'] : 0.00,
					'selling_price' => isset($combo['selling_price']) ? (float)$combo['selling_price'] : 0.00,
					'stock_quantity' => isset($combo['stock_quantity']) ? (int)$combo['stock_quantity'] : NULL,
					'sku' => isset($combo['sku']) ? $combo['sku'] : NULL
				);
				
				// Get values for this combination
				if (isset($combo['values']) && is_array($combo['values']))
				{
					foreach ($combo['values'] as $value)
					{
						$formatted_combo['values'][] = array(
							'type_id' => isset($value['variation_type_id']) ? $value['variation_type_id'] : 0,
							'type_name' => isset($value['type_name']) ? $value['type_name'] : '',
							'value_id' => isset($value['variation_value_id']) ? $value['variation_value_id'] : 0,
							'value_name' => isset($value['value_name']) ? $value['value_name'] : ''
						);
					}
				}
				
				$data['product_combinations'][] = $formatted_combo;
			}
			
			// Debug: Log formatted combinations
			log_message('debug', 'Formatted combinations: ' . json_encode($data['product_combinations']));
		}
		
		// Get product images
		$data['product_images'] = $this->Individual_product_model->getProductImages($id);
		
		$data['product'] = $product;
		$data['title'] = 'Edit Individual Product';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => 'Individual Products', 'url' => base_url($this->config->item('base_url') . '/products/individual-products')),
			array('label' => 'Edit Product', 'active' => true)
		);
		
		// Load content view
		$data['content'] = $this->load->view('vendor/products/individual-products/edit', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Individual Products Update - Update product
	 *
	 * @param	int	$id	Product ID
	 * @return	void
	 */
	public function individual_products_update($id = NULL)
	{
		if (empty($id))
		{
			show_404();
		}
		
		$this->load->library('form_validation');
		$this->load->model('Individual_product_model');
		$this->load->model('Variation_model');
		
		// Verify product exists and belongs to vendor
		$product = $this->Individual_product_model->getProductById($id);
		if (!$product || $product['vendor_id'] != $this->current_vendor['id'])
		{
			show_404();
		}
		
		// Validation rules
		$this->form_validation->set_rules('product_name', 'Product Name', 'required|trim');
		$this->form_validation->set_rules('category_id', 'Category', 'required|integer');
		$this->form_validation->set_rules('subcategory_id', 'Subcategory', 'required|integer');
		$this->form_validation->set_rules('min_quantity', 'Min Quantity', 'required|integer|greater_than[0]');
		$this->form_validation->set_rules('product_origin', 'Product Origin', 'required|trim');
		$this->form_validation->set_rules('product_description', 'Product Description', 'required|trim');
		$this->form_validation->set_rules('gst_percentage', 'GST (%)', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
		
		// Check if using variations
		$variation_type_ids = $this->input->post('variation_type_ids');
		$has_variations = !empty($variation_type_ids) && is_array($variation_type_ids) && count($variation_type_ids) > 0;
		
		// Price validation - if no variations, require base price
		if (!$has_variations)
		{
			$this->form_validation->set_rules('mrp', 'MRP', 'required|numeric|greater_than_equal_to[0]');
			$this->form_validation->set_rules('selling_price', 'Selling Price', 'required|numeric|greater_than_equal_to[0]|callback_validate_selling_price_less_than_mrp');
			
			// Manual validation: selling price must be less than or equal to MRP (backup check)
			$mrp = $this->input->post('mrp');
			$selling_price = $this->input->post('selling_price');
			if (!empty($mrp) && !empty($selling_price) && $selling_price > $mrp)
			{
				$this->form_validation->set_message('selling_price', 'Selling price must be less than or equal to MRP.');
				$this->form_validation->set_rules('selling_price', 'Selling Price', 'callback_validate_selling_price_less_than_mrp');
			}
		}
		
		if ($this->form_validation->run() == FALSE)
		{
			// Reload form with errors
			$this->individual_products_edit($id);
			return;
		}
		
		// Check SKU uniqueness if provided
		$sku = $this->input->post('sku');
		if (!empty($sku))
		{
			if ($this->Individual_product_model->checkSkuExists($sku, $this->current_vendor['id'], $id))
			{
				$this->session->set_flashdata('error', 'SKU already exists. Please use a different SKU.');
				redirect(base_url('products/individual-products/edit/' . $id));
				return;
			}
		}
		
		// Prepare product data
		$product_data = array(
			'product_name' => $this->input->post('product_name'),
			'display_name' => $this->input->post('display_name'),
			'isbn' => $this->input->post('isbn'),
			'barcode' => $this->input->post('barcode'),
			'sku' => $sku,
			'min_quantity' => $this->input->post('min_quantity'),
			'days_to_exchange' => $this->input->post('days_to_exchange') ? $this->input->post('days_to_exchange') : NULL,
			'product_origin' => $this->input->post('product_origin'),
			'product_description' => $this->input->post('product_description'),
			'packaging_length' => $this->input->post('packaging_length') ? $this->input->post('packaging_length') : NULL,
			'packaging_width' => $this->input->post('packaging_width') ? $this->input->post('packaging_width') : NULL,
			'packaging_height' => $this->input->post('packaging_height') ? $this->input->post('packaging_height') : NULL,
			'packaging_weight' => $this->input->post('packaging_weight') ? $this->input->post('packaging_weight') : NULL,
			'gst_percentage' => $this->input->post('gst_percentage'),
			'hsn' => $this->input->post('hsn'),
			'mrp' => $has_variations ? 0.00 : $this->input->post('mrp'),
			'selling_price' => $has_variations ? 0.00 : $this->input->post('selling_price'),
			'cost_price' => $has_variations ? 0.00 : $this->parseCostPricePost(),
			'meta_title' => $this->input->post('meta_title'),
			'meta_keywords' => $this->input->post('meta_keywords'),
			'meta_description' => $this->input->post('meta_description'),
			'variation_type' => 'custom',
			'updated_at' => date('Y-m-d H:i:s')
		);
		
		// Update product
		$this->Product_model->ensure_cost_price_columns();
		$updated = $this->Individual_product_model->updateProduct($id, $product_data);
		
		if ($updated)
		{
			// Update categories
			$category_ids = array();
			
			$category_id = $this->input->post('category_id');
			if (!empty($category_id))
			{
				$category_ids[] = $category_id;
			}
			
			$subcategory_id = $this->input->post('subcategory_id');
			if (!empty($subcategory_id))
			{
				$category_ids[] = $subcategory_id;
			}
			
			// Delete existing category mappings
			$this->db->where('product_id', $id);
			$this->db->delete('erp_individual_product_category_mapping');
			
			if (!empty($category_ids))
			{
				$this->Individual_product_model->addProductCategories($id, $category_ids);
			}

			$fresh_individual = $this->Individual_product_model->getProductById($id);
			if ($fresh_individual)
			{
				$this->upsertUnifiedLegacyProduct(
					'erp_individual_products',
					$id,
					$this->individualUnifiedProductPayload($fresh_individual, $id)
				);
			}
			
			// Handle flexible variation system
			if ($has_variations)
			{
				// Update variation types to product
				$this->Variation_model->addProductVariationTypes($id, $variation_type_ids);
				
				// Get and save combinations with pricing
				$combinations_json = $this->input->post('variation_combinations');
				if (!empty($combinations_json))
				{
					$combinations = json_decode($combinations_json, TRUE);
					if (is_array($combinations) && !empty($combinations))
					{
						// Format combinations for saving
						$formatted_combinations = array();
						foreach ($combinations as $combo)
						{
							if (isset($combo['key']) && isset($combo['values']))
							{
								$formatted_combinations[] = array(
									'key' => $combo['key'],
									'values' => $combo['values'],
									'data' => isset($combo['data']) ? $combo['data'] : array(),
									'mrp' => isset($combo['mrp']) ? (float)$combo['mrp'] : 0.00,
									'selling_price' => isset($combo['selling_price']) ? (float)$combo['selling_price'] : 0.00,
									'stock_quantity' => isset($combo['stock_quantity']) ? (int)$combo['stock_quantity'] : NULL,
									'sku' => isset($combo['sku']) ? $combo['sku'] : NULL
								);
							}
						}
						
						if (!empty($formatted_combinations))
						{
							$this->Variation_model->saveProductCombinations($id, $formatted_combinations);
							$this->Variation_model->syncUnifiedProductPrices($id);
						}
					}
				}
			}
			else
			{
				// Remove variation types if no variations selected
				$this->db->where('product_id', $id);
				$this->db->delete('erp_product_variation_types');
				
				// Remove combinations
				$this->db->where('product_id', $id);
				$this->db->delete('erp_variation_combinations');
			}
			
			// Handle existing image updates (order, main image, deletions)
			$this->handleIndividualProductImageUpdates($id);
			
			// Handle new image uploads
			$this->handleIndividualProductImageUploads($id);
			
			$this->session->set_flashdata('success', 'Product updated successfully.');
			redirect(base_url('products/individual-products'));
		}
		else
		{
			$this->session->set_flashdata('error', 'Failed to update product. Please try again.');
			redirect(base_url('products/individual-products/edit/' . $id));
		}
	}
	
	/**
	 * Handle individual product image uploads
	 *
	 * @param	int	$product_id	Product ID
	 * @return	void
	 */
	protected function handleIndividualProductImageUploads($product_id)
	{
		if (empty($_FILES['images']['name'][0]))
		{
			return;
		}

		$this->config->load('upload');
		$uploadCfg = $this->config->item('individual_product_upload');
		if (empty($uploadCfg) || empty($uploadCfg['root_path']))
		{
			log_message('error', 'Individual product upload config missing.');
			$this->session->set_flashdata('warning', 'Image upload is not configured.');
			return;
		}

		$this->load->helper('common');
		$vendor_folder = get_vendor_domain_folder();
		$date_folder = date('Y_m_d');
		$relative_dir = trim($uploadCfg['relative_dir'], '/') . '/';
		$upload_path = rtrim($uploadCfg['root_path'], '/')
			. '/'
			. $vendor_folder . '/'
			. $relative_dir
			. $date_folder
			. '/';

		if (!is_dir($upload_path) && !@mkdir($upload_path, 0755, TRUE) && !is_dir($upload_path))
		{
			log_message('error', 'Failed to create individual product upload directory: ' . $upload_path);
			$this->session->set_flashdata('warning', 'Could not create image upload folder. Please contact support.');
			return;
		}

		$files = $_FILES['images'];
		$image_order = json_decode($this->input->post('image_order'), TRUE);
		$main_image_index = (int) $this->input->post('main_image_index');

		if (!is_array($image_order))
		{
			$image_order = array();
			for ($i = 0; $i < count($files['name']); $i++)
			{
				$image_order[] = $i;
			}
		}

		$this->load->library('upload');
		$upload_errors = array();
		$uploaded_count = 0;
		$uploaded_image_ids = array();

		foreach ($image_order as $order => $original_index)
		{
			if (!isset($files['name'][$original_index]) || $files['error'][$original_index] != 0 || empty($files['name'][$original_index]))
			{
				continue;
			}

			$file_ext = strtolower(pathinfo($files['name'][$original_index], PATHINFO_EXTENSION));
			if (!in_array($file_ext, $uploadCfg['allowed_types'], TRUE))
			{
				$upload_errors[] = $files['name'][$original_index] . ': Invalid file type';
				continue;
			}

			$_FILES['image']['name'] = $files['name'][$original_index];
			$_FILES['image']['type'] = $files['type'][$original_index];
			$_FILES['image']['tmp_name'] = $files['tmp_name'][$original_index];
			$_FILES['image']['error'] = $files['error'][$original_index];
			$_FILES['image']['size'] = $files['size'][$original_index];

			$config = array(
				'upload_path' => $upload_path,
				'allowed_types' => implode('|', $uploadCfg['allowed_types']),
				'max_size' => $uploadCfg['max_size'],
				'file_name' => 'individual_product_' . $product_id . '_' . uniqid() . '_' . $original_index . '.' . $file_ext,
				'overwrite' => FALSE,
			);
			$this->upload->initialize($config);

			if (!$this->upload->do_upload('image'))
			{
				$error = $this->upload->display_errors('', '');
				$upload_errors[] = $files['name'][$original_index] . ': ' . $error;
				log_message('error', 'Individual product image upload failed: ' . $error . ' path=' . $upload_path);
				continue;
			}

			$upload_data = $this->upload->data();
			$image_path = $relative_dir . $date_folder . '/' . $upload_data['file_name'];
			$is_main = ($uploaded_count === 0 && $order == $main_image_index) ? 1 : (($order == $main_image_index) ? 1 : 0);

			$this->db->insert('erp_individual_product_images', array(
				'product_id' => $product_id,
				'image_path' => $image_path,
				'image_order' => $order,
				'is_main' => $is_main,
				'created_at' => date('Y-m-d H:i:s'),
			));

			if ($this->db->affected_rows())
			{
				$legacy_image_id = (int) $this->db->insert_id();
				$uploaded_image_ids[$order] = $legacy_image_id;
				$uploaded_count++;
				$this->Product_model->sync_legacy_image(
					$this->current_vendor['id'],
					'erp_individual_products',
					$product_id,
					'erp_individual_product_images',
					$legacy_image_id,
					$image_path,
					$is_main,
					$order
				);
			}
		}

		if ($uploaded_count > 0 && isset($uploaded_image_ids[$main_image_index]))
		{
			$this->db->where('product_id', $product_id)->update('erp_individual_product_images', array('is_main' => 0));
			$this->db->where('id', $uploaded_image_ids[$main_image_index])->update('erp_individual_product_images', array('is_main' => 1));
			$this->Product_model->set_main_image_by_legacy(
				$this->current_vendor['id'],
				'erp_individual_products',
				$product_id,
				'erp_individual_product_images',
				$uploaded_image_ids[$main_image_index]
			);
		}
		elseif ($uploaded_count > 0)
		{
			$this->Product_model->sync_product_images_from_legacy(
				$this->current_vendor['id'],
				'erp_individual_products',
				$product_id,
				'erp_individual_product_images',
				'product_id'
			);
		}

		if (!empty($upload_errors))
		{
			$this->session->set_flashdata('warning', 'Some images failed to upload: ' . implode(', ', $upload_errors));
		}
	}
	
	/**
	 * Handle existing individual product image updates (order, main image, deletions)
	 *
	 * @param	int	$product_id	Product ID
	 * @return	void
	 */
	protected function handleIndividualProductImageUpdates($product_id)
	{
		$image_order = $this->input->post('image_order');
		$main_image_id = $this->input->post('main_image_id');
		$deleted_image_ids = $this->input->post('deleted_image_ids');
		$this->config->load('upload');
		$uploadCfg = $this->config->item('individual_product_upload');
		$this->load->helper('common');
		$vendor_folder = get_vendor_domain_folder();
		
		// Handle deleted images
		if (!empty($deleted_image_ids))
		{
			$deleted_ids = explode(',', $deleted_image_ids);
			$deleted_ids = array_filter(array_map('trim', $deleted_ids));
			
			if (!empty($deleted_ids))
			{
				$this->load->model('Individual_product_model');
				foreach ($deleted_ids as $image_id)
				{
					$image_id = trim($image_id);
					if (!empty($image_id))
					{
						// Get image to delete file
						$images = $this->Individual_product_model->getProductImages($product_id);
						foreach ($images as $img)
						{
							if ($img['id'] == $image_id)
							{
								$image_path = rtrim($uploadCfg['root_path'], '/') . '/' . $vendor_folder . '/' . ltrim($img['image_path'], '/');
								if (file_exists($image_path))
								{
									@unlink($image_path);
								}
								
								// Delete from erp_product_images table (unified table)
								$this->Product_model->delete_image_by_legacy('erp_individual_product_images', $image_id);
								
								break;
							}
						}
						
						// Delete from database
						$this->Individual_product_model->deleteProductImage($image_id);
					}
				}
			}
		}
		
		// Handle image order and main image
		if (!empty($image_order))
		{
			$image_ids = explode(',', $image_order);
			$image_ids = array_filter(array_map('trim', $image_ids));
			
			// Update image order and main image
			foreach ($image_ids as $order => $image_id)
			{
				$image_id = trim($image_id);
				if (!empty($image_id) && is_numeric($image_id))
				{
					// Check if image belongs to this product
					$this->db->where('id', $image_id);
					$this->db->where('product_id', $product_id);
					$image = $this->db->get('erp_individual_product_images')->row_array();
					
					if ($image)
					{
						// Determine if this is the main image
						$is_main = (!empty($main_image_id) && $main_image_id == $image_id) ? 1 : 0;
						
						// Update image order and is_main
						$this->db->where('id', $image_id);
						$this->db->update('erp_individual_product_images', array(
							'image_order' => $order,
							'is_main' => $is_main
						));
						$this->Product_model->update_legacy_image_sync(
							'erp_individual_product_images',
							$image_id,
							NULL,
							$is_main,
							$order
						);
					}
				}
			}
		}
		
		// If main_image_id is set but not in image_order, update legacy row only
		if (!empty($main_image_id) && (empty($image_order) || strpos($image_order, $main_image_id) === false))
		{
			$this->db->where('product_id', $product_id);
			$this->db->update('erp_individual_product_images', array('is_main' => 0));
			
			$this->db->where('id', $main_image_id);
			$this->db->where('product_id', $product_id);
			$this->db->update('erp_individual_product_images', array('is_main' => 1));
		}

		$this->Product_model->sync_main_image_from_legacy(
			$this->current_vendor['id'],
			'erp_individual_products',
			$product_id,
			'erp_individual_product_images',
			'product_id'
		);
	}
	
	/**
	 * Add category (AJAX)
	 *
	 * @return	void
	 */
	public function individual_products_add_category()
	{
		header('Content-Type: application/json');
		
		$name = $this->input->post('name');
		
		if (empty($name))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Category name is required'));
			return;
		}
		
		$this->load->model('Individual_product_model');

		$parent_id = $this->input->post('parent_id') ? $this->input->post('parent_id') : NULL;
		if (empty($parent_id) && $this->Individual_product_model->countParentCategories($this->current_vendor['id']) >= 3)
		{
			echo json_encode(array('status' => 'error', 'message' => 'You can add a maximum of 3 categories.'));
			return;
		}
		
		$data = array(
			'vendor_id' => $this->current_vendor['id'],
			'name' => $name,
			'description' => $this->input->post('description'),
			'parent_id' => $parent_id,
			'status' => 'active'
		);
		
		$category_id = $this->Individual_product_model->createCategory($data);
		
		if ($category_id)
		{
			$is_subcategory = !empty($data['parent_id']);
			echo json_encode(array(
				'status' => 'success',
				'id' => $category_id,
				'name' => $name,
				'parent_id' => $data['parent_id'],
				'is_subcategory' => $is_subcategory
			));
		}
		else
		{
			echo json_encode(array('status' => 'error', 'message' => 'Failed to create category'));
		}
	}
	
	/**
	 * Get category by ID (AJAX)
	 *
	 * @return	void
	 */
	public function individual_products_get_category()
	{
		header('Content-Type: application/json');

		$id = $this->input->get('id');
		if (empty($id))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Category ID is required'));
			return;
		}

		$this->load->model('Individual_product_model');
		$category = $this->Individual_product_model->getCategoryById($id, $this->current_vendor['id']);

		if (!$category)
		{
			echo json_encode(array('status' => 'error', 'message' => 'Category not found'));
			return;
		}

		echo json_encode(array(
			'status' => 'success',
			'category' => array(
				'id' => (int) $category['id'],
				'name' => $category['name'],
				'description' => isset($category['description']) ? $category['description'] : '',
				'parent_id' => !empty($category['parent_id']) ? (int) $category['parent_id'] : NULL,
				'is_subcategory' => !empty($category['parent_id']),
			),
		));
	}

	/**
	 * Update category (AJAX)
	 *
	 * @return	void
	 */
	public function individual_products_update_category()
	{
		header('Content-Type: application/json');

		$id = $this->input->post('id');
		$name = trim((string) $this->input->post('name'));

		if (empty($id) || $name === '')
		{
			echo json_encode(array('status' => 'error', 'message' => 'Category ID and name are required'));
			return;
		}

		$this->load->model('Individual_product_model');
		$category = $this->Individual_product_model->getCategoryById($id, $this->current_vendor['id']);

		if (!$category)
		{
			echo json_encode(array('status' => 'error', 'message' => 'Category not found'));
			return;
		}

		$updated = $this->Individual_product_model->updateCategory($id, $this->current_vendor['id'], array(
			'name' => $name,
			'description' => $this->input->post('description'),
		));

		if (!$updated)
		{
			echo json_encode(array('status' => 'error', 'message' => 'Failed to update category'));
			return;
		}

		$fresh = $this->Individual_product_model->getCategoryById($id, $this->current_vendor['id']);

		echo json_encode(array(
			'status' => 'success',
			'id' => (int) $fresh['id'],
			'name' => $fresh['name'],
			'description' => isset($fresh['description']) ? $fresh['description'] : '',
			'parent_id' => !empty($fresh['parent_id']) ? (int) $fresh['parent_id'] : NULL,
			'is_subcategory' => !empty($fresh['parent_id']),
		));
	}

	/**
	 * Get subcategories by parent (AJAX)
	 *
	 * @return	void
	 */
	public function individual_products_get_subcategories()
	{
		header('Content-Type: application/json');
		
		$parent_id = $this->input->get('parent_id');
		
		if (empty($parent_id))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Parent category ID is required', 'subcategories' => array()));
			return;
		}
		
		$this->load->model('Individual_product_model');
		$subcategories = $this->Individual_product_model->getSubcategoriesByParent($parent_id);
		
		echo json_encode(array(
			'status' => 'success',
			'subcategories' => $subcategories
		));
	}
	
	/**
	 * Add color (AJAX)
	 *
	 * @return	void
	 */
	/**
	 * Delete individual product
	 * Routes to appropriate delete method based on product type
	 *
	 * @param	int	$id	Product ID
	 * @return	void
	 */
	/**
	 * Duplicate individual product (erp_individual_products). Unique slug only.
	 */
	public function individual_products_duplicate()
	{
		$this->load->helper('common');
		$this->load->model('Individual_product_model');
		$this->load->model('Variation_model');

		$source_id = (int) $this->input->post('product_id');
		if ($source_id <= 0)
		{
			$this->session->set_flashdata('error', 'Invalid product selected for duplication.');
			redirect(base_url('products/individual-products'));
			return;
		}

		$source = $this->Individual_product_model->getProductById($source_id);
		if (!$source || (int) $source['vendor_id'] !== (int) $this->current_vendor['id'])
		{
			$this->session->set_flashdata('error', 'Product not found.');
			redirect(base_url('products/individual-products'));
			return;
		}

		$this->config->load('upload');
		$uploadCfg = $this->config->item('individual_product_upload');
		$vendor_folder = get_vendor_domain_folder();

		$this->db->trans_begin();
		$new_data = $source;
		unset($new_data['id'], $new_data['categories'], $new_data['colors'], $new_data['images'], $new_data['category_names']);
		$new_data['product_name'] = trim((string) $source['product_name']) . ' copy';
		if (!empty($new_data['display_name']))
		{
			$new_data['display_name'] = trim((string) $new_data['display_name']) . ' copy';
		}
		$new_data['created_at'] = date('Y-m-d H:i:s');
		$new_data['updated_at'] = date('Y-m-d H:i:s');
		if ($this->db->field_exists('slug', 'erp_individual_products'))
		{
			$new_data['slug'] = slugify($new_data['product_name']) . '-tmp-' . time();
		}

		$this->Product_model->ensure_cost_price_columns();
		$new_id = $this->Individual_product_model->createProduct($new_data);
		if (!$new_id)
		{
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Failed to duplicate product.');
			redirect(base_url('products/individual-products'));
			return;
		}

		if ($this->db->field_exists('slug', 'erp_individual_products'))
		{
			$this->db->where('id', $new_id)->update('erp_individual_products', array('slug' => slugify($new_data['product_name']) . '-' . $new_id));
		}

		$categories = $this->Individual_product_model->getProductCategories($source_id);
		if (!empty($categories))
		{
			$category_ids = array();
			foreach ($categories as $cat)
			{
				$category_ids[] = (int) $cat['id'];
			}
			$this->Individual_product_model->addProductCategories($new_id, $category_ids);
		}

		$this->upsertUnifiedLegacyProduct(
			'erp_individual_products',
			$new_id,
			$this->individualUnifiedProductPayload($new_data, $new_id)
		);

		$colors = $this->Individual_product_model->getProductColors($source_id);
		if (!empty($colors))
		{
			$this->Individual_product_model->addProductColors($new_id, $colors);
		}

		$variation_types = $this->Variation_model->getProductVariationTypes($source_id);
		if (!empty($variation_types))
		{
			$type_ids = array();
			foreach ($variation_types as $type)
			{
				$type_ids[] = (int) $type['id'];
			}
			$this->Variation_model->addProductVariationTypes($new_id, $type_ids);

			$combos = $this->Variation_model->getProductCombinations($source_id);
			$formatted = array();
			foreach ($combos as $combo)
			{
				$values = array();
				if (!empty($combo['values']) && is_array($combo['values']))
				{
					foreach ($combo['values'] as $val)
					{
						$values[] = array(
							'type_id' => isset($val['variation_type_id']) ? (int) $val['variation_type_id'] : 0,
							'value_id' => isset($val['variation_value_id']) ? (int) $val['variation_value_id'] : 0,
						);
					}
				}
				$data = array();
				if (!empty($combo['combination_data']))
				{
					$decoded = json_decode($combo['combination_data'], TRUE);
					if (is_array($decoded))
					{
						$data = $decoded;
					}
				}
				$formatted[] = array(
					'key' => isset($combo['combination_key']) ? $combo['combination_key'] : '',
					'values' => $values,
					'data' => $data,
					'mrp' => isset($combo['mrp']) ? (float) $combo['mrp'] : 0,
					'selling_price' => isset($combo['selling_price']) ? (float) $combo['selling_price'] : 0,
					'stock_quantity' => isset($combo['stock_quantity']) ? $combo['stock_quantity'] : NULL,
					'sku' => isset($combo['sku']) ? $combo['sku'] : NULL,
				);
			}
			if (!empty($formatted))
			{
				$this->Variation_model->saveProductCombinations($new_id, $formatted);
				$this->Variation_model->syncUnifiedProductPrices($new_id);
			}
		}

		$images = $this->Individual_product_model->getProductImages($source_id);
		foreach ($images as $img)
		{
			$cloned = $this->clone_catalog_image_path($img['image_path'], 'individual_' . $new_id, $uploadCfg, $vendor_folder);
			if ($cloned === FALSE)
			{
				$this->db->trans_rollback();
				$this->session->set_flashdata('error', 'Failed to duplicate product image(s).');
				redirect(base_url('products/individual-products'));
				return;
			}
			$this->db->insert('erp_individual_product_images', array(
				'product_id' => $new_id,
				'image_path' => $cloned,
				'image_order' => isset($img['image_order']) ? (int) $img['image_order'] : 0,
				'is_main' => !empty($img['is_main']) ? 1 : 0,
				'created_at' => date('Y-m-d H:i:s'),
			));
			$legacy_image_id = (int) $this->db->insert_id();
			if ($legacy_image_id > 0)
			{
				$this->Product_model->sync_legacy_image(
					$this->current_vendor['id'],
					'erp_individual_products',
					$new_id,
					'erp_individual_product_images',
					$legacy_image_id,
					$cloned,
					!empty($img['is_main']) ? 1 : 0,
					isset($img['image_order']) ? (int) $img['image_order'] : 0
				);
			}
		}

		if ($this->db->trans_status() === FALSE)
		{
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Failed to duplicate product.');
			redirect(base_url('products/individual-products'));
			return;
		}

		$this->db->trans_commit();
		$this->session->set_flashdata('success', 'Product duplicated successfully.');
		redirect(base_url('products/individual-products/edit/' . $new_id));
	}

	public function individual_products_delete($id = NULL)
	{
		if (empty($id))
		{
			show_404();
		}
		
		// Determine product type by checking each table
		$product_type = NULL;
		$product = NULL;
		
		// Check textbooks
		$this->db->where('id', $id);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('is_individual', 1);
		$textbook = $this->db->get('erp_textbooks')->row_array();
		if ($textbook && !catalog_row_deleted($textbook))
		{
			$product_type = 'textbook';
			$product = $textbook;
		}
		
		// Check notebooks
		if (!$product_type)
		{
			$this->db->where('id', $id);
			$this->db->where('vendor_id', $this->current_vendor['id']);
			$this->db->where('is_individual', 1);
			$notebook = $this->db->get('erp_notebooks')->row_array();
			if ($notebook && !catalog_row_deleted($notebook))
			{
				$product_type = 'notebook';
				$product = $notebook;
			}
		}
		
		// Check stationery
		if (!$product_type)
		{
			$this->db->where('id', $id);
			$this->db->where('vendor_id', $this->current_vendor['id']);
			$this->db->where('is_individual', 1);
			$stationery = $this->db->get('erp_stationery')->row_array();
			if ($stationery && !catalog_row_deleted($stationery))
			{
				$product_type = 'stationery';
				$product = $stationery;
			}
		}
		
		// Check uniforms
		if (!$product_type)
		{
			$this->db->where('id', $id);
			$this->db->where('vendor_id', $this->current_vendor['id']);
			$this->db->where('is_individual', 1);
			$uniform = $this->db->get('erp_uniforms')->row_array();
			if ($uniform && !catalog_row_deleted($uniform))
			{
				$product_type = 'uniform';
				$product = $uniform;
			}
		}
		
		// Check individual products table
		if (!$product_type)
		{
			$this->db->where('id', $id);
			$this->db->where('vendor_id', $this->current_vendor['id']);
			$ind_product = $this->db->get('erp_individual_products')->row_array();
			if ($ind_product && !catalog_row_deleted($ind_product))
			{
				$product_type = 'individual';
				$product = $ind_product;
			}
		}
		
		if (!$product_type || !$product)
		{
			$this->session->set_flashdata('error', 'Product not found.');
			redirect(base_url('products/individual-products'));
			return;
		}
		
		// Route to appropriate delete method
		switch ($product_type)
		{
			case 'textbook':
				$this->textbook_delete($id);
				break;
			case 'notebook':
				$this->notebook_delete($id);
				break;
			case 'stationery':
				$this->stationery_delete($id);
				break;
			case 'uniform':
				// Uniform delete method would go here if it exists
				$this->load->model('Uniform_model');
				if (method_exists($this->Uniform_model, 'deleteUniform'))
				{
					$this->Uniform_model->deleteUniform($id);
					$this->session->set_flashdata('success', 'Uniform deleted successfully.');
				}
				else
				{
					$this->session->set_flashdata('error', 'Delete functionality not available for uniforms.');
				}
				redirect(base_url('products/individual-products'));
				break;
			case 'individual':
				$this->load->helper('common');
				catalog_soft_delete_legacy('erp_individual_products', $id, $this->current_vendor['id']);
				$this->session->set_flashdata('success', 'Product deleted successfully.');
				redirect(base_url('products/individual-products'));
				break;
			default:
				$this->session->set_flashdata('error', 'Invalid product type.');
				redirect(base_url('products/individual-products'));
		}
	}
	
	public function individual_products_add_color()
	{
		header('Content-Type: application/json');
		
		$name = $this->input->post('name');
		
		if (empty($name))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Color name is required'));
			return;
		}
		
		$this->load->model('Individual_product_model');
		
		$data = array(
			'vendor_id' => $this->current_vendor['id'],
			'name' => $name,
			'color_code' => $this->input->post('color_code'),
			'description' => $this->input->post('description'),
			'status' => 'active'
		);
		
		$color_id = $this->Individual_product_model->createColor($data);
		
		if ($color_id)
		{
			echo json_encode(array(
				'status' => 'success',
				'id' => $color_id,
				'name' => $name
			));
		}
		else
		{
			echo json_encode(array('status' => 'error', 'message' => 'Failed to create color'));
		}
	}
	
	/**
	 * Get sizes by size chart (AJAX) - DEPRECATED, use variation system
	 *
	 * @return	void
	 */
	public function individual_products_get_sizes()
	{
		header('Content-Type: application/json');
		
		$size_chart_id = $this->input->get('size_chart_id');
		
		if (empty($size_chart_id))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Size chart ID is required', 'sizes' => array()));
			return;
		}
		
		$this->load->model('Uniform_model');
		$sizes = $this->Uniform_model->getSizesBySizeChart($size_chart_id);
		
		echo json_encode(array(
			'status' => 'success',
			'sizes' => $sizes
		));
	}
	
	/**
	 * Variation Management - List variation types
	 *
	 * @return	void
	 */
	public function variations()
	{
		$this->load->model('Variation_model');
		
		$data['variation_types'] = $this->Variation_model->getVariationTypesByVendor($this->current_vendor['id']);
		
		$data['title'] = 'Manage Variations';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => 'Variations', 'active' => true)
		);
		
		// Load content view
		$data['content'] = $this->load->view('vendor/products/variations/index', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Add variation type (AJAX)
	 *
	 * @return	void
	 */
	public function add_variation_type()
	{
		header('Content-Type: application/json');
		
		$name = trim($this->input->post('name'));
		
		if (empty($name))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Variation type name is required'));
			return;
		}
		
		$this->load->model('Variation_model');
		
		// Check for duplicate name
		if ($this->Variation_model->checkVariationTypeNameExists($name, $this->current_vendor['id']))
		{
			echo json_encode(array('status' => 'error', 'message' => 'A variation type with this name already exists'));
			return;
		}
		
		// Handle image upload
		$image_path = NULL;
		if (!empty($_FILES['image']['name']))
		{
			$upload_path = './assets/uploads/vendors/' . $this->current_vendor['id'] . '/variations/';
			if (!is_dir($upload_path))
			{
				mkdir($upload_path, 0755, TRUE);
			}
			
			// Validate file type
			$allowed_mimes = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp');
			$allowed_extensions = array('jpg', 'jpeg', 'png', 'gif', 'webp');
			$file_mime = $_FILES['image']['type'];
			$file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
			
			$mime_valid = in_array($file_mime, $allowed_mimes);
			$ext_valid = in_array($file_ext, $allowed_extensions);
			
			if (!$mime_valid && !$ext_valid)
			{
				echo json_encode(array('status' => 'error', 'message' => 'Invalid file type. Only image files are allowed.'));
				return;
			}
			
			// Check file size (2MB max)
			if ($_FILES['image']['size'] > 2097152)
			{
				echo json_encode(array('status' => 'error', 'message' => 'Image size exceeds 2MB limit.'));
				return;
			}
			
			$config['upload_path'] = $upload_path;
			$config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
			$config['max_size'] = 2048; // 2MB
			$config['file_name'] = 'variation_type_' . time() . '_' . uniqid() . '.' . $file_ext;
			$config['overwrite'] = FALSE;
			
			$this->load->library('upload');
			$this->upload->initialize($config);
			
			if ($this->upload->do_upload('image'))
			{
				$upload_data = $this->upload->data();
				$image_path = 'assets/uploads/vendors/' . $this->current_vendor['id'] . '/variations/' . $upload_data['file_name'];
			}
			else
			{
				$error = $this->upload->display_errors('', '');
				echo json_encode(array('status' => 'error', 'message' => 'Image upload failed: ' . $error));
				return;
			}
		}
		
		$data = array(
			'vendor_id' => $this->current_vendor['id'],
			'name' => $name,
			'description' => $this->input->post('description'),
			'image' => $image_path,
			'status' => 'active'
		);
		
		$type_id = $this->Variation_model->createVariationType($data);
		
		if ($type_id)
		{
			echo json_encode(array(
				'status' => 'success',
				'id' => $type_id,
				'name' => $name
			));
		}
		else
		{
			echo json_encode(array('status' => 'error', 'message' => 'Failed to create variation type'));
		}
	}
	
	/**
	 * Get variation values by type (AJAX)
	 *
	 * @return	void
	 */
	public function get_variation_values()
	{
		header('Content-Type: application/json');
		
		$type_id = $this->input->get('type_id');
		
		if (empty($type_id))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Variation type ID is required', 'values' => array()));
			return;
		}
		
		$this->load->model('Variation_model');
		$values = $this->Variation_model->getValuesByType($type_id);
		
		echo json_encode(array(
			'status' => 'success',
			'values' => $values
		));
	}
	
	/**
	 * Add variation value (AJAX)
	 *
	 * @return	void
	 */
	public function add_variation_value()
	{
		header('Content-Type: application/json');

		$type_id = $this->input->post('type_id');
		$values_json = $this->input->post('values');
		$values = array();

		if (!empty($values_json))
		{
			$decoded = json_decode($values_json, TRUE);
			if (is_array($decoded))
			{
				$values = $decoded;
			}
		}

		if (empty($values))
		{
			$name = trim((string) $this->input->post('name'));
			if ($name !== '')
			{
				$values[] = array(
					'name' => $name,
					'value' => $this->input->post('value')
				);
			}
		}

		if (empty($type_id) || empty($values))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Variation type ID and value name are required'));
			return;
		}

		$this->load->model('Variation_model');
		$type = $this->Variation_model->getVariationTypeById($type_id);
		if (!$type || (int) $type['vendor_id'] !== (int) $this->current_vendor['id'])
		{
			echo json_encode(array('status' => 'error', 'message' => 'Variation type not found'));
			return;
		}

		$added = 0;
		$failed = 0;
		$last_id = 0;
		$last_name = '';
		$errors = array();

		foreach ($values as $item)
		{
			$name = isset($item['name']) ? trim((string) $item['name']) : '';
			if ($name === '')
			{
				$failed++;
				continue;
			}

			if ($this->Variation_model->checkVariationValueNameExists($name, $type_id))
			{
				$failed++;
				$errors[] = $name . ' already exists';
				continue;
			}

			$value_id = $this->Variation_model->createVariationValue(array(
				'variation_type_id' => $type_id,
				'name' => $name,
				'value' => isset($item['value']) ? $item['value'] : '',
				'status' => 'active'
			));

			if ($value_id)
			{
				$added++;
				$last_id = $value_id;
				$last_name = $name;
			}
			else
			{
				$failed++;
			}
		}

		if ($added > 0)
		{
			$message = 'Successfully added ' . $added . ' value(s)!';
			if ($failed > 0)
			{
				$message = 'Added ' . $added . ' value(s) successfully. ' . $failed . ' failed.';
				if (!empty($errors))
				{
					$message .= ' ' . implode('. ', $errors);
				}
			}

			echo json_encode(array(
				'status' => 'success',
				'id' => $last_id,
				'name' => $last_name,
				'added_count' => $added,
				'failed_count' => $failed,
				'message' => $message
			));
			return;
		}

		$message = 'Failed to create variation value';
		if (!empty($errors))
		{
			$message = implode('. ', $errors);
		}

		echo json_encode(array(
			'status' => 'error',
			'message' => $message,
			'added_count' => 0,
			'failed_count' => $failed
		));
	}
	
	/**
	 * Update variation type (AJAX)
	 *
	 * @param	int	$type_id	Variation type ID
	 * @return	void
	 */
	public function update_variation_type($type_id = NULL)
	{
		header('Content-Type: application/json');
		
		if (empty($type_id))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Variation type ID is required'));
			return;
		}
		
		$this->load->model('Variation_model');
		
		// Verify ownership
		$type = $this->Variation_model->getVariationTypeById($type_id);
		if (!$type || $type['vendor_id'] != $this->current_vendor['id'])
		{
			echo json_encode(array('status' => 'error', 'message' => 'Variation type not found'));
			return;
		}
		
		$name = trim($this->input->post('name'));
		
		if (empty($name))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Variation type name is required'));
			return;
		}
		
		// Check for duplicate name (excluding current type)
		if ($this->Variation_model->checkVariationTypeNameExists($name, $this->current_vendor['id'], $type_id))
		{
			echo json_encode(array('status' => 'error', 'message' => 'A variation type with this name already exists'));
			return;
		}
		
		$data = array(
			'name' => $name,
			'description' => $this->input->post('description')
		);
		
		$result = $this->Variation_model->updateVariationType($type_id, $data);
		
		if ($result)
		{
			echo json_encode(array('status' => 'success', 'message' => 'Variation type updated successfully'));
		}
		else
		{
			echo json_encode(array('status' => 'error', 'message' => 'Failed to update variation type'));
		}
	}
	
	/**
	 * Delete variation type (AJAX)
	 *
	 * @param	int	$type_id	Variation type ID
	 * @return	void
	 */
	public function delete_variation_type($type_id = NULL)
	{
		header('Content-Type: application/json');
		
		if (empty($type_id))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Variation type ID is required'));
			return;
		}
		
		$this->load->model('Variation_model');
		
		// Verify ownership
		$type = $this->Variation_model->getVariationTypeById($type_id);
		if (!$type || $type['vendor_id'] != $this->current_vendor['id'])
		{
			echo json_encode(array('status' => 'error', 'message' => 'Variation type not found'));
			return;
		}
		
		$result = $this->Variation_model->deleteVariationType($type_id);
		
		if ($result)
		{
			echo json_encode(array('status' => 'success', 'message' => 'Variation type deleted successfully'));
		}
		else
		{
			echo json_encode(array('status' => 'error', 'message' => 'Failed to delete variation type'));
		}
	}
	
	/**
	 * Delete variation value (AJAX)
	 *
	 * @param	int	$value_id	Variation value ID
	 * @return	void
	 */
	public function delete_variation_value($value_id = NULL)
	{
		header('Content-Type: application/json');
		
		if (empty($value_id))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Variation value ID is required'));
			return;
		}
		
		$this->load->model('Variation_model');
		
		// Verify ownership through type
		$value = $this->Variation_model->getVariationValueById($value_id);
		if (!$value)
		{
			echo json_encode(array('status' => 'error', 'message' => 'Variation value not found'));
			return;
		}
		
		$type = $this->Variation_model->getVariationTypeById($value['variation_type_id']);
		if (!$type || $type['vendor_id'] != $this->current_vendor['id'])
		{
			echo json_encode(array('status' => 'error', 'message' => 'Unauthorized'));
			return;
		}
		
		$result = $this->Variation_model->deleteVariationValue($value_id);
		
		if ($result)
		{
			echo json_encode(array('status' => 'success', 'message' => 'Variation value deleted successfully'));
		}
		else
		{
			echo json_encode(array('status' => 'error', 'message' => 'Failed to delete variation value'));
		}
	}
	
	/**
	 * Generate combinations (AJAX)
	 *
	 * @return	void
	 */
	public function generate_combinations()
	{
		header('Content-Type: application/json');
		
		$type_ids = $this->input->post('type_ids');
		
		if (empty($type_ids) || !is_array($type_ids))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Variation type IDs are required', 'combinations' => array()));
			return;
		}
		
		$this->load->model('Variation_model');
		
		// Get variation types with their values
		$variation_types = array();
		foreach ($type_ids as $type_id)
		{
			$type = $this->Variation_model->getVariationTypeById($type_id);
			if ($type && $type['vendor_id'] == $this->current_vendor['id'])
			{
				$type['values'] = $this->Variation_model->getValuesByType($type_id);
				$variation_types[] = $type;
			}
		}
		
		// Generate combinations
		$combinations = $this->Variation_model->generateCombinations($variation_types);
		
		echo json_encode(array(
			'status' => 'success',
			'combinations' => $combinations
		));
	}
	
	/**
	 * Stationery Add - Add new stationery product
	 *
	 * @return	void
	 */
	public function stationery_add()
	{
		$this->load->library('form_validation');
		$this->load->helper('common');
		$data = $this->loadStationeryFormLookups();
		
		if ($this->input->method() == 'post')
		{
			$this->form_validation->set_rules('category_id', 'Category', 'required|integer');
			$this->form_validation->set_rules('brand_id', 'Brand', 'required|integer');
			$this->form_validation->set_rules('colour_id', 'Colour', 'required|integer');
			$this->form_validation->set_rules('product_name', 'Product Name', 'required');
			$this->form_validation->set_rules('min_quantity', 'Min Quantity', 'required|integer|greater_than[0]');
			$this->form_validation->set_rules('product_description', 'Product Description', 'required');
			$this->form_validation->set_rules('gst_percentage', 'GST (%)', 'required|numeric');
			$this->form_validation->set_rules('mrp', 'MRP', 'required|numeric');
			$this->form_validation->set_rules('selling_price', 'Selling Price', 'required|numeric|callback_validate_stationery_selling_price');
			
			if ($this->form_validation->run() == FALSE)
			{
				// reload form with errors
			}
			elseif (empty($_FILES['images']['name'][0]))
			{
				$this->session->set_flashdata('error', 'At least one product image is required.');
			}
			else
			{
				$stationery_data = $this->stationeryDataFromPost($this->current_vendor['id'], TRUE);
				
				$this->Product_model->ensure_cost_price_columns();
				$this->db->insert('erp_stationery', $stationery_data);
				$stationery_id = (int) $this->db->insert_id();
				
				if ($stationery_id > 0)
				{
					$this->upsertUnifiedLegacyProduct(
						'erp_stationery',
						$stationery_id,
						$this->stationeryUnifiedProductPayload($stationery_data, $stationery_id)
					);
					$this->handleStationeryImageUploads($stationery_id);
					$this->session->set_flashdata('success', 'Stationery product created successfully.');
					redirect(base_url('products/stationery'));
					return;
				}
				
				$this->session->set_flashdata('error', 'Failed to create stationery product.');
			}
		}
		
		$data['title'] = 'Add Stationery - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => 'Stationery', 'url' => base_url($this->config->item('base_url') . '/products/stationery')),
			array('label' => 'Add New', 'active' => true)
		);
		
		$data['purchase_vendors'] = $this->purchaseVendorOptions();
		$data['purchase_vendor_id'] = 0;
		$data['content'] = $this->load->view('vendor/products/stationery/add', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Stationery Edit - Edit stationery product
	 *
	 * @param	int	$id	Stationery ID
	 * @return	void
	 */
	public function stationery_edit($id = NULL)
	{
		if (empty($id))
		{
			show_404();
		}
		
		$this->load->library('form_validation');
		$this->load->helper('common');
		
		$this->db->where('id', $id);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$stationery = $this->db->get('erp_stationery')->row_array();
		
		if (!$stationery || catalog_row_deleted($stationery))
		{
			show_404();
		}
		
		$data = $this->loadStationeryFormLookups();
		$data['stationery'] = $stationery;
		
		$this->db->where('stationery_id', $id);
		$this->db->order_by('image_order', 'ASC');
		$data['stationery_images'] = $this->db->get('erp_stationery_images')->result_array();
		
		if ($this->input->method() == 'post')
		{
			$this->form_validation->set_rules('category_id', 'Category', 'required|integer');
			$this->form_validation->set_rules('brand_id', 'Brand', 'required|integer');
			$this->form_validation->set_rules('colour_id', 'Colour', 'required|integer');
			$this->form_validation->set_rules('product_name', 'Product Name', 'required');
			$this->form_validation->set_rules('min_quantity', 'Min Quantity', 'required|integer|greater_than[0]');
			$this->form_validation->set_rules('product_description', 'Product Description', 'required');
			$this->form_validation->set_rules('gst_percentage', 'GST (%)', 'required|numeric');
			$this->form_validation->set_rules('mrp', 'MRP', 'required|numeric');
			$this->form_validation->set_rules('selling_price', 'Selling Price', 'required|numeric|callback_validate_stationery_selling_price');
			
			if ($this->form_validation->run() == FALSE)
			{
				// reload form with errors
			}
			else
			{
				$stationery_data = $this->stationeryDataFromPost($this->current_vendor['id'], FALSE);
				
				$this->Product_model->ensure_cost_price_columns();
				$this->db->where('id', $id);
				$this->db->where('vendor_id', $this->current_vendor['id']);
				$this->db->update('erp_stationery', $stationery_data);
				
				$this->upsertUnifiedLegacyProduct(
					'erp_stationery',
					$id,
					$this->stationeryUnifiedProductPayload($stationery_data, $id)
				);
				
				$this->handleStationeryImageUploads($id);
				$this->handleStationeryImageUpdates($id);
				
				$this->session->set_flashdata('success', 'Stationery product updated successfully.');
				redirect(base_url('products/stationery'));
				return;
			}
		}
		
		$data['title'] = 'Edit Stationery - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => 'Stationery', 'url' => base_url($this->config->item('base_url') . '/products/stationery')),
			array('label' => 'Edit', 'active' => true)
		);
		
		$data['purchase_vendors'] = $this->purchaseVendorOptions();
		$data['purchase_vendor_id'] = $this->legacyProductPurchaseVendorId('erp_stationery', (int) $id);
		$data['content'] = $this->load->view('vendor/products/stationery/edit', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Stationery Delete - Delete stationery product
	 *
	 * @param	int	$id	Stationery ID
	 * @return	void
	 */
	/**
	 * Duplicate stationery product (unique slug only).
	 */
	public function stationery_duplicate()
	{
		$this->load->helper('common');
		$source_id = (int) $this->input->post('stationery_id');
		if ($source_id <= 0)
		{
			$this->session->set_flashdata('error', 'Invalid stationery selected for duplication.');
			redirect(base_url('products/stationery'));
			return;
		}

		$source = $this->db->where('id', $source_id)->where('vendor_id', $this->current_vendor['id'])->get('erp_stationery')->row_array();
		if (!$source)
		{
			$this->session->set_flashdata('error', 'Stationery not found.');
			redirect(base_url('products/stationery'));
			return;
		}

		$this->config->load('upload');
		$uploadCfg = $this->config->item('stationery_upload');
		$vendor_folder = get_vendor_domain_folder();

		$this->db->trans_begin();
		$new_data = $source;
		unset($new_data['id'], $new_data['category_name'], $new_data['brand_name'], $new_data['colour_name']);
		$new_data['product_name'] = trim((string) $source['product_name']) . ' copy';
		$new_data['created_at'] = date('Y-m-d H:i:s');
		$new_data['updated_at'] = date('Y-m-d H:i:s');
		if ($this->db->field_exists('slug', 'erp_stationery'))
		{
			$new_data['slug'] = slugify($new_data['product_name']) . '-tmp-' . time();
		}

		$this->Product_model->ensure_cost_price_columns();
		$this->db->insert('erp_stationery', $new_data);
		$new_id = (int) $this->db->insert_id();
		if ($new_id <= 0)
		{
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Failed to duplicate stationery.');
			redirect(base_url('products/stationery'));
			return;
		}

		if ($this->db->field_exists('slug', 'erp_stationery'))
		{
			$this->db->where('id', $new_id)->update('erp_stationery', array('slug' => slugify($new_data['product_name']) . '-' . $new_id));
		}

		$this->upsertUnifiedLegacyProduct(
			'erp_stationery',
			$new_id,
			$this->stationeryUnifiedProductPayload($new_data, $new_id)
		);

		$images = $this->db->where('stationery_id', $source_id)->order_by('image_order', 'ASC')->get('erp_stationery_images')->result_array();
		foreach ($images as $img)
		{
			$cloned = $this->clone_catalog_image_path($img['image_path'], 'stationery_' . $new_id, $uploadCfg, $vendor_folder);
			if ($cloned === FALSE)
			{
				$this->db->trans_rollback();
				$this->session->set_flashdata('error', 'Failed to duplicate stationery image(s).');
				redirect(base_url('products/stationery'));
				return;
			}
			$this->db->insert('erp_stationery_images', array(
				'stationery_id' => $new_id,
				'image_path' => $cloned,
				'image_order' => isset($img['image_order']) ? (int) $img['image_order'] : 0,
				'is_main' => !empty($img['is_main']) ? 1 : 0,
				'created_at' => date('Y-m-d H:i:s'),
			));
			$legacy_image_id = (int) $this->db->insert_id();
			if ($legacy_image_id > 0)
			{
				$this->Product_model->sync_legacy_image(
					$this->current_vendor['id'],
					'erp_stationery',
					$new_id,
					'erp_stationery_images',
					$legacy_image_id,
					$cloned,
					!empty($img['is_main']) ? 1 : 0,
					isset($img['image_order']) ? (int) $img['image_order'] : 0
				);
			}
		}

		if ($this->db->trans_status() === FALSE)
		{
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Failed to duplicate stationery.');
			redirect(base_url('products/stationery'));
			return;
		}

		$this->db->trans_commit();
		$this->session->set_flashdata('success', 'Stationery duplicated successfully.');
		redirect(base_url('products/stationery/edit/' . $new_id));
	}

	public function stationery_delete($id = NULL)
	{
		if (empty($id))
		{
			show_404();
		}
		
		$this->load->helper('common');
		
		$this->db->where('id', $id);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$stationery = $this->db->get('erp_stationery')->row_array();
		
		if (!$stationery || catalog_row_deleted($stationery))
		{
			$this->session->set_flashdata('error', 'Stationery not found.');
			redirect(base_url('products/stationery'));
			return;
		}

		$this->db->trans_start();
		catalog_soft_delete_legacy('erp_stationery', $id, $this->current_vendor['id']);
		$this->db->trans_complete();
		
		if ($this->db->trans_status() === FALSE)
		{
			$this->session->set_flashdata('error', 'Failed to delete stationery product.');
		}
		else
		{
			$this->session->set_flashdata('success', 'Stationery product deleted successfully.');
		}
		
		redirect(base_url('products/stationery'));
	}
	
	/**
	 * Add Category via AJAX
	 *
	 * @return	void
	 */
	public function stationery_add_category()
	{
		header('Content-Type: application/json');
		$this->stationeryAjaxInsertLookup('erp_stationery_categories', 'Category');
	}
	
	/**
	 * Add Brand via AJAX
	 *
	 * @return	void
	 */
	public function stationery_add_brand()
	{
		header('Content-Type: application/json');
		$this->stationeryAjaxInsertLookup('erp_stationery_brands', 'Brand');
	}
	
	/**
	 * Add Colour via AJAX
	 *
	 * @return	void
	 */
	public function stationery_add_colour()
	{
		header('Content-Type: application/json');
		$this->stationeryAjaxInsertLookup('erp_stationery_colours', 'Colour');
	}
	
	/**
	 * Delete Image via AJAX
	 *
	 * @param	int	$id	Image ID
	 * @return	void
	 */
	public function stationery_delete_image($id = NULL)
	{
		if (empty($id))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Invalid image ID'));
			return;
		}
		
		// Get image data
		$this->db->where('id', $id);
		$image = $this->db->get('erp_stationery_images')->row_array();
		
		if (!$image)
		{
			echo json_encode(array('status' => 'error', 'message' => 'Image not found'));
			return;
		}
		
		// Verify stationery belongs to this vendor
		$this->db->where('id', $image['stationery_id']);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$stationery = $this->db->get('erp_stationery')->row_array();
		
		if (!$stationery)
		{
			echo json_encode(array('status' => 'error', 'message' => 'Unauthorized access'));
			return;
		}
		
		// Delete physical file
		$this->config->load('upload');
		$uploadCfg = $this->config->item('stationery_upload');
		$image_path = rtrim($uploadCfg['root_path'], '/') . '/' . ltrim($image['image_path'], '/');
		if (file_exists($image_path))
		{
			@unlink($image_path);
		}
		
		// Delete from erp_product_images table (unified table)
		$this->db->where('legacy_table', 'erp_stationery_images');
		$this->db->where('legacy_id', $id);
		$this->db->delete('erp_product_images');
		
		// Delete from database
		$this->db->where('id', $id);
		$this->db->delete('erp_stationery_images');
		
		echo json_encode(array('status' => 'success', 'message' => 'Image deleted successfully'));
	}
	
	/**
	 * Textbook Index - List all textbook products
	 *
	 * @return	void
	 */
	public function textbook_index()
	{
		$this->load->model('School_board_model');
		
		// Filters
		$filters = array();
		if ($this->input->get('status'))
		{
			$filters['status'] = $this->input->get('status');
		}
		if ($this->input->get('publisher_id'))
		{
			$filters['publisher_id'] = $this->input->get('publisher_id');
		}
		if ($this->input->get('board_id'))
		{
			$filters['board_id'] = $this->input->get('board_id');
		}
		if ($this->input->get('type_id'))
		{
			$filters['type_id'] = $this->input->get('type_id');
		}
		if ($this->input->get('grade_id'))
		{
			$filters['grade_id'] = $this->input->get('grade_id');
		}
		if ($this->input->get('age_id'))
		{
			$filters['age_id'] = $this->input->get('age_id');
		}
		if ($this->input->get('search'))
		{
			$filters['search'] = $this->input->get('search');
		}
		
		// Pagination
		$per_page = 10;
		$page = (int)$this->input->get('page');
		if ($page < 1) $page = 1;
		$offset = ($page - 1) * $per_page;
		
		// Build base query for counting
		$this->db->select('COUNT(DISTINCT t.id) as total');
		$this->db->from('erp_textbooks t');
		$this->db->where('t.vendor_id', $this->current_vendor['id']);
		catalog_not_deleted('erp_textbooks', 't');
		
		// Join mapping tables if needed for filtering
		if (!empty($filters['type_id']))
		{
			$this->db->join('erp_textbook_type_mapping ttm', 'ttm.textbook_id = t.id', 'inner');
		}
		if (!empty($filters['grade_id']))
		{
			$this->db->join('erp_textbook_grade_mapping tgm', 'tgm.textbook_id = t.id', 'inner');
		}
		if (!empty($filters['age_id']))
		{
			$this->db->join('erp_textbook_age_mapping tam', 'tam.textbook_id = t.id', 'inner');
		}
		
		// Apply filters for count
		if (!empty($filters['status']))
		{
			$this->db->where('t.status', $filters['status']);
		}
		if (!empty($filters['publisher_id']))
		{
			$this->db->where('t.publisher_id', $filters['publisher_id']);
		}
		if (!empty($filters['board_id']))
		{
			$this->db->where('t.board_id', $filters['board_id']);
		}
		if (!empty($filters['type_id']))
		{
			$this->db->where('ttm.type_id', $filters['type_id']);
		}
		if (!empty($filters['grade_id']))
		{
			$this->db->where('tgm.grade_id', $filters['grade_id']);
		}
		if (!empty($filters['age_id']))
		{
			$this->db->where('tam.age_id', $filters['age_id']);
		}
		if (!empty($filters['search']))
		{
			$this->db->group_start();
			$this->db->like('t.product_name', $filters['search']);
			$this->db->or_like('t.isbn', $filters['search']);
			$this->db->or_like('t.sku', $filters['search']);
			$this->db->group_end();
		}
		
		// Get total count for pagination
		$count_result = $this->db->get()->row_array();
		$total_textbooks = $count_result['total'];
		
		// Build query for data
		$this->db->select('t.*, p.name as publisher_name, b.board_name');
		$this->db->from('erp_textbooks t');
		$this->db->join('erp_textbook_publishers p', 'p.id = t.publisher_id', 'left');
		$this->db->join('erp_school_boards b', 'b.id = t.board_id', 'left');
		$this->db->where('t.vendor_id', $this->current_vendor['id']);
		catalog_not_deleted('erp_textbooks', 't');
		
		// Join mapping tables if needed for filtering
		if (!empty($filters['type_id']))
		{
			$this->db->join('erp_textbook_type_mapping ttm', 'ttm.textbook_id = t.id', 'inner');
		}
		if (!empty($filters['grade_id']))
		{
			$this->db->join('erp_textbook_grade_mapping tgm', 'tgm.textbook_id = t.id', 'inner');
		}
		if (!empty($filters['age_id']))
		{
			$this->db->join('erp_textbook_age_mapping tam', 'tam.textbook_id = t.id', 'inner');
		}
		
		// Apply filters for data
		if (!empty($filters['status']))
		{
			$this->db->where('t.status', $filters['status']);
		}
		if (!empty($filters['publisher_id']))
		{
			$this->db->where('t.publisher_id', $filters['publisher_id']);
		}
		if (!empty($filters['board_id']))
		{
			$this->db->where('t.board_id', $filters['board_id']);
		}
		if (!empty($filters['type_id']))
		{
			$this->db->where('ttm.type_id', $filters['type_id']);
		}
		if (!empty($filters['grade_id']))
		{
			$this->db->where('tgm.grade_id', $filters['grade_id']);
		}
		if (!empty($filters['age_id']))
		{
			$this->db->where('tam.age_id', $filters['age_id']);
		}
		if (!empty($filters['search']))
		{
			$this->db->group_start();
			$this->db->like('t.product_name', $filters['search']);
			$this->db->or_like('t.isbn', $filters['search']);
			$this->db->or_like('t.sku', $filters['search']);
			$this->db->group_end();
		}
		
		// Group by to avoid duplicates from joins
		$this->db->group_by('t.id');
		
		// Apply pagination
		$this->db->limit($per_page, $offset);
		$this->db->order_by('t.created_at', 'DESC');
		
		// Get textbooks with pagination
		$textbook_list = $this->db->get()->result_array();
		
		// Fetch additional data for each textbook (types, grades, ages, subjects)
		foreach ($textbook_list as &$textbook)
		{
			// Get types
			$this->db->select('tt.name');
			$this->db->from('erp_textbook_type_mapping ttm');
			$this->db->join('erp_textbook_types tt', 'tt.id = ttm.type_id', 'left');
			$this->db->where('ttm.textbook_id', $textbook['id']);
			$textbook['types'] = $this->db->get()->result_array();
			
			// Get grades
			$this->db->select('tg.name');
			$this->db->from('erp_textbook_grade_mapping tgm');
			$this->db->join('erp_textbook_grades tg', 'tg.id = tgm.grade_id', 'left');
			$this->db->where('tgm.textbook_id', $textbook['id']);
			$textbook['grades'] = $this->db->get()->result_array();
			
			// Get ages
			$this->db->select('ta.name');
			$this->db->from('erp_textbook_age_mapping tam');
			$this->db->join('erp_textbook_ages ta', 'ta.id = tam.age_id', 'left');
			$this->db->where('tam.textbook_id', $textbook['id']);
			$textbook['ages'] = $this->db->get()->result_array();
			
			// Get subjects
			$this->db->select('ts.name');
			$this->db->from('erp_textbook_subject_mapping tsm');
			$this->db->join('erp_textbook_subjects ts', 'ts.id = tsm.subject_id', 'left');
			$this->db->where('tsm.textbook_id', $textbook['id']);
			$textbook['subjects'] = $this->db->get()->result_array();
			
			// Get main image (is_main = 1) for thumbnail, fallback to first image
			$textbook['thumbnail'] = NULL;
			$this->db->select('image_path');
			$this->db->from('erp_textbook_images');
			$this->db->where('textbook_id', $textbook['id']);
			$this->db->where('is_main', 1);
			$this->db->limit(1);
			$image = $this->db->get()->row_array();
			
			if ($image)
			{
				$textbook['thumbnail'] = $image['image_path'];
			}
			else
			{
				// If no main image found, use first image by order
				$this->db->select('image_path');
				$this->db->from('erp_textbook_images');
				$this->db->where('textbook_id', $textbook['id']);
				$this->db->order_by('image_order', 'ASC');
				$this->db->limit(1);
				$image = $this->db->get()->row_array();
				$textbook['thumbnail'] = $image ? $image['image_path'] : NULL;
			}
		}
		unset($textbook);
		
		$data['textbook_list'] = $textbook_list;
		
		// Get publishers for filter dropdown
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['publishers'] = $this->db->get('erp_textbook_publishers')->result_array();
		
		// Get boards for filter dropdown
		$data['boards'] = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);
		
		// Get types for filter dropdown
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['types'] = $this->db->get('erp_textbook_types')->result_array();
		
		// Get grades for filter dropdown
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['grades'] = $this->db->get('erp_textbook_grades')->result_array();
		
		// Get ages for filter dropdown
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['ages'] = $this->db->get('erp_textbook_ages')->result_array();
		$data['total_textbooks'] = $total_textbooks;
		$data['per_page'] = $per_page;
		$data['current_page'] = $page;
		$data['total_pages'] = ceil($total_textbooks / $per_page);
		
		// Get publishers for filter
		// $data['publishers'] = $this->Textbook_model->getPublishersByVendor($this->current_vendor['id']);
		$data['publishers'] = array(); // Placeholder - replace with actual model call
		
		$data['title'] = 'Manage Textbooks';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['filters'] = $filters;
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => 'Books', 'url' => '#'),
			array('label' => 'Textbooks', 'active' => true)
		);
		
		// Load content view
		$data['content'] = $this->load->view('vendor/products/books/textbook/index', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Textbook Add - Add new textbook product
	 *
	 * @return	void
	 */
	public function textbook_add()
	{
		$this->load->library('form_validation');
		$this->load->model('School_board_model');
		$this->ensurePurchaseSupplierColumns();
		
		// Load models (you'll need to create these models)
		// $this->load->model('Textbook_model');
		
		// Get boards for this vendor
		$data['boards'] = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);
		
		// Load data from database
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['types'] = $this->db->get('erp_textbook_types')->result_array();
		
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['publishers'] = $this->db->get('erp_textbook_publishers')->result_array();
		
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['grades'] = $this->db->get('erp_textbook_grades')->result_array();
		
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['ages'] = $this->db->get('erp_textbook_ages')->result_array();
		
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['subjects'] = $this->db->get('erp_textbook_subjects')->result_array();
		
		if ($this->input->method() == 'post')
		{
			// Form validation rules
			$this->form_validation->set_rules('publisher_id', 'Publisher', 'required');
			$this->form_validation->set_rules('board_id', 'Board', 'required');
			$this->form_validation->set_rules('grade_age_type', 'Grade/Age Type', 'required');
			$this->form_validation->set_rules('product_name', 'Product Name', 'required');
			$this->form_validation->set_rules('isbn', 'ISBN/Bar Code No./SKU', 'required');
			$this->form_validation->set_rules('min_quantity', 'Min Quantity', 'required|numeric');
			$this->form_validation->set_rules('product_description', 'Product Description', 'required');
			$this->form_validation->set_rules('gst_percentage', 'GST (%)', 'required|numeric');
			$this->form_validation->set_rules('mrp', 'MRP', 'required|numeric');
			$this->form_validation->set_rules('selling_price', 'Selling Price', 'required|numeric');
			// Textbook type is now implicit from the URL; no explicit types[] field required
			$this->form_validation->set_rules('subjects[]', 'Subject', 'required');
			
			if ($this->form_validation->run() == FALSE)
			{
				// Validation failed, reload form with errors
			}
			else
			{
				// Get form data
				$textbook_data = array(
					'vendor_id' => $this->current_vendor['id'],
					'publisher_id' => $this->input->post('publisher_id'),
					'board_id' => $this->input->post('board_id'),
					'grade_age_type' => $this->input->post('grade_age_type'),
					'product_name' => $this->input->post('product_name'),
					'isbn' => $this->input->post('isbn'),
					'min_quantity' => $this->input->post('min_quantity') ? $this->input->post('min_quantity') : 1,
					'days_to_exchange' => $this->input->post('days_to_exchange') ? $this->input->post('days_to_exchange') : NULL,
					'pointers' => $this->input->post('pointers') ? $this->input->post('pointers') : NULL,
					'product_description' => $this->input->post('product_description'),
					'packaging_length' => $this->input->post('packaging_length') ? $this->input->post('packaging_length') : NULL,
					'packaging_width' => $this->input->post('packaging_width') ? $this->input->post('packaging_width') : NULL,
					'packaging_height' => $this->input->post('packaging_height') ? $this->input->post('packaging_height') : NULL,
					'packaging_weight' => $this->input->post('packaging_weight') ? $this->input->post('packaging_weight') : NULL,
					'gst_percentage' => $this->input->post('gst_percentage') ? $this->input->post('gst_percentage') : 0,
					'hsn' => $this->input->post('hsn') ? $this->input->post('hsn') : NULL,
					'product_code' => $this->input->post('product_code') ? $this->input->post('product_code') : NULL,
					'sku' => $this->input->post('sku') ? $this->input->post('sku') : NULL,
					'mrp' => $this->input->post('mrp'),
					'selling_price' => $this->input->post('selling_price'),
					'cost_price' => $this->parseCostPricePost(),
					'meta_title' => $this->input->post('meta_title') ? $this->input->post('meta_title') : NULL,
					'meta_keywords' => $this->input->post('meta_keywords') ? $this->input->post('meta_keywords') : NULL,
					'meta_description' => $this->input->post('meta_description') ? $this->input->post('meta_description') : NULL,
					'is_individual' => $this->input->post('is_individual') ? 1 : 0,
					'is_set' => $this->input->post('is_set') ? 1 : 0,
					'status' => 'active',
					'created_at' => date('Y-m-d H:i:s'),
					'updated_at' => date('Y-m-d H:i:s')
				);
				if ($this->db->field_exists('show_on_website', 'erp_textbooks') && $this->input->post('show_on_website') !== NULL)
				{
					$textbook_data['show_on_website'] = ((string) $this->input->post('show_on_website') === '1') ? 1 : 0;
				}
				
				// Insert textbook into legacy table
				$this->Product_model->ensure_cost_price_columns();
				$this->db->insert('erp_textbooks', $textbook_data);
				$textbook_id = $this->db->insert_id();
				
				if ($textbook_id)
				{
					$this->savePublisherPurchaseVendor((int) $textbook_data['publisher_id']);
					$this->upsertUnifiedLegacyProduct(
						'erp_textbooks',
						$textbook_id,
						$this->textbookUnifiedProductPayload($textbook_data, $textbook_id)
					);
					// Handle images upload
					if (!empty($_FILES['images']['name'][0]))
					{
						$this->load->library('upload');
						$this->config->load('upload');
						$uploadCfg = $this->config->item('textbook_upload');
						$this->load->helper('common');
						$vendor_folder = get_vendor_domain_folder();
						$date_folder = date('Y_m_d');
						$upload_path =
							rtrim($uploadCfg['base_root'], '/') . '/'
							. $vendor_folder . '/'
							. trim($uploadCfg['relative_dir'], '/') . '/'
							. $date_folder . '/';
						if (!is_dir($upload_path)) { mkdir($upload_path, 0775, TRUE); }
						
						$files = $_FILES['images'];
						$image_order = 0;
						$upload_errors = array();
						$main_image_index = (int)$this->input->post('main_image_index');
						$uploaded_image_ids = array();
						
						foreach ($files['name'] as $key => $filename)
						{
							if ($files['error'][$key] == 0 && !empty($filename))
							{
								$file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
								if (!in_array($file_ext, $uploadCfg['allowed_types'], true)) {
									$upload_errors[] = $filename . ': Invalid file type';
									continue;
								}
								
								// Reset $_FILES array for this iteration
								$_FILES['image']['name'] = $files['name'][$key];
								$_FILES['image']['type'] = $files['type'][$key];
								$_FILES['image']['tmp_name'] = $files['tmp_name'][$key];
								$_FILES['image']['error'] = $files['error'][$key];
								$_FILES['image']['size'] = $files['size'][$key];
								
								$config['upload_path'] = $upload_path;
								$config['allowed_types'] = implode('|', $uploadCfg['allowed_types']);
								$config['max_size'] = $uploadCfg['max_size'];
								$config['file_name'] = 'textbook_' . $textbook_id . '_' . uniqid() . '_' . $key . '.' . $file_ext;
								$config['overwrite'] = FALSE;
								
								$this->upload->initialize($config);
								
								if ($this->upload->do_upload('image'))
								{
									$upload_data = $this->upload->data();
									$image_data = array(
										'textbook_id' => $textbook_id,
										'image_path' =>
													'uploads/textbooks/images/' .
													$date_folder . '/' .
													$upload_data['file_name'],
										'image_order' => $image_order++,
										'created_at' => date('Y-m-d H:i:s')
									);
									$this->db->insert('erp_textbook_images', $image_data);
									if ($this->db->affected_rows())
									{
										$legacy_image_id = $this->db->insert_id();
										$uploaded_image_ids[$key] = $legacy_image_id;
										$this->Product_model->sync_legacy_image(
											$this->current_vendor['id'],
											'erp_textbooks',
											$textbook_id,
											'erp_textbook_images',
											$legacy_image_id,
											$image_data['image_path'],
											0,
											$image_data['image_order']
										);
									}
								}
								else
								{
									$error = $this->upload->display_errors('', '');
									$upload_errors[] = $filename . ': ' . $error;
									log_message('error', 'Image upload failed: ' . $error);
								}
							}
							elseif ($files['error'][$key] != 0)
							{
								$upload_errors[] = $filename . ': Upload error code ' . $files['error'][$key];
							}
						}
						
						if (isset($uploaded_image_ids[$main_image_index]))
						{
							$this->db->where('textbook_id', $textbook_id);
							$this->db->update('erp_textbook_images', array('is_main' => 0));
							$this->db->where('id', $uploaded_image_ids[$main_image_index]);
							$this->db->update('erp_textbook_images', array('is_main' => 1));
			$this->Product_model->set_main_image_by_legacy(
				$this->current_vendor['id'],
				'erp_textbooks',
				$textbook_id,
				'erp_textbook_images',
				$uploaded_image_ids[$main_image_index]
			);
		}

		$this->Product_model->sync_main_image_from_legacy(
			$this->current_vendor['id'],
			'erp_textbooks',
			$textbook_id,
			'erp_textbook_images',
			'textbook_id'
		);
						if (!empty($upload_errors))
						{
							$this->session->set_flashdata('error', 'Some images failed to upload: ' . implode(', ', $upload_errors));
						}
					}
					
					// Handle grades (many-to-many)
					$grades = $this->input->post('grades');
					if (!empty($grades) && is_array($grades))
					{
						foreach ($grades as $grade_id)
						{
							if (!empty($grade_id))
							{
								$grade_mapping = array(
									'textbook_id' => $textbook_id,
									'grade_id' => $grade_id,
									'created_at' => date('Y-m-d H:i:s')
								);
								$this->db->insert('erp_textbook_grade_mapping', $grade_mapping);
							}
						}
					}
					
					// Handle ages (many-to-many)
					$ages = $this->input->post('ages');
					if (!empty($ages) && is_array($ages))
					{
						foreach ($ages as $age_id)
						{
							if (!empty($age_id))
							{
								$age_mapping = array(
									'textbook_id' => $textbook_id,
									'age_id' => $age_id,
									'created_at' => date('Y-m-d H:i:s')
								);
								$this->db->insert('erp_textbook_age_mapping', $age_mapping);
							}
						}
					}
					
					// Handle subjects (many-to-many)
					$subjects = $this->input->post('subjects');
					if (!empty($subjects) && is_array($subjects))
					{
						foreach ($subjects as $subject_id)
						{
							if (!empty($subject_id))
							{
								$subject_mapping = array(
									'textbook_id' => $textbook_id,
									'subject_id' => $subject_id,
									'created_at' => date('Y-m-d H:i:s')
								);
								$this->db->insert('erp_textbook_subject_mapping', $subject_mapping);
							}
						}
					}

					$this->Product_model->sync_product_maps_from_legacy(
						'erp_textbooks',
						$textbook_id,
						$this->current_vendor['id']
					);
					
					if (empty($upload_errors))
					{
						$this->session->set_flashdata('success', 'Textbook product added successfully');
					}
					redirect(base_url('products/textbook'));
				}
				else
				{
					$this->session->set_flashdata('error', 'Failed to add textbook product');
				}
			}
		}
		
		$data['title'] = 'Add Textbook - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => 'Books', 'url' => '#'),
			array('label' => 'Textbooks', 'url' => base_url($this->config->item('base_url') . '/products/textbook')),
			array('label' => 'Add New', 'active' => true)
		);
		
		$data['purchase_vendors'] = $this->purchaseVendorOptions();
		$data['purchase_vendor_id'] = 0;
		$data['content'] = $this->load->view('vendor/products/books/textbook/add', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Textbook Edit - Edit textbook product
	 *
	 * @param	int	$id	Textbook ID
	 * @return	void
	 */
	public function textbook_edit($id = NULL)
	{
		if (empty($id))
		{
			show_404();
		}
		
		$this->load->library('form_validation');
		$this->load->model('School_board_model');
		$this->ensurePurchaseSupplierColumns();
		
		// Load models (you'll need to create these models)
		// $this->load->model('Textbook_model');
		
		// Get boards for this vendor
		$data['boards'] = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);
		
		// Load data from database
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['types'] = $this->db->get('erp_textbook_types')->result_array();
		
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['publishers'] = $this->db->get('erp_textbook_publishers')->result_array();
		
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['grades'] = $this->db->get('erp_textbook_grades')->result_array();
		
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['ages'] = $this->db->get('erp_textbook_ages')->result_array();
		
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['subjects'] = $this->db->get('erp_textbook_subjects')->result_array();
		
		// Get textbook data
		$this->db->where('id', $id);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$textbook = $this->db->get('erp_textbooks')->row_array();
		
		if (!$textbook || catalog_row_deleted($textbook))
		{
			show_404();
		}
		
		$data['textbook'] = $textbook;
		
		// Get textbook images
		$this->db->where('textbook_id', $id);
		$this->db->order_by('image_order', 'ASC');
		$data['textbook_images'] = $this->db->get('erp_textbook_images')->result_array();
		
		// Get textbook types
		$this->db->select('ttm.type_id');
		$this->db->from('erp_textbook_type_mapping ttm');
		$this->db->where('ttm.textbook_id', $id);
		$data['textbook_types'] = $this->db->get()->result_array();
		
		// Get textbook grades
		$this->db->select('tgm.grade_id');
		$this->db->from('erp_textbook_grade_mapping tgm');
		$this->db->where('tgm.textbook_id', $id);
		$data['textbook_grades'] = $this->db->get()->result_array();
		
		// Get textbook ages
		$this->db->select('tam.age_id');
		$this->db->from('erp_textbook_age_mapping tam');
		$this->db->where('tam.textbook_id', $id);
		$data['textbook_ages'] = $this->db->get()->result_array();
		
		// Get textbook subjects
		$this->db->select('tsm.subject_id');
		$this->db->from('erp_textbook_subject_mapping tsm');
		$this->db->where('tsm.textbook_id', $id);
		$data['textbook_subjects'] = $this->db->get()->result_array();
		
		if ($this->input->method() == 'post')
		{
			// Form validation rules
			$this->form_validation->set_rules('publisher_id', 'Publisher', 'required');
			$this->form_validation->set_rules('board_id', 'Board', 'required');
			$this->form_validation->set_rules('grade_age_type', 'Grade/Age Type', 'required');
			$this->form_validation->set_rules('product_name', 'Product Name', 'required');
			$this->form_validation->set_rules('isbn', 'ISBN/Bar Code No./SKU', 'required');
			$this->form_validation->set_rules('min_quantity', 'Min Quantity', 'required|numeric');
			$this->form_validation->set_rules('product_description', 'Product Description', 'required');
			$this->form_validation->set_rules('gst_percentage', 'GST (%)', 'required|numeric');
			$this->form_validation->set_rules('mrp', 'MRP', 'required|numeric');
			$this->form_validation->set_rules('selling_price', 'Selling Price', 'required|numeric');
			// Textbook type is now implicit from the URL; no explicit types[] field required
			$this->form_validation->set_rules('subjects[]', 'Subject', 'required');
			
			if ($this->form_validation->run() == FALSE)
			{
				// Validation failed, reload form with errors
			}
			else
			{
				// Get form data
				$textbook_data = array(
					'publisher_id' => $this->input->post('publisher_id'),
					'board_id' => $this->input->post('board_id'),
					'grade_age_type' => $this->input->post('grade_age_type'),
					'product_name' => $this->input->post('product_name'),
					'isbn' => $this->input->post('isbn'),
					'min_quantity' => $this->input->post('min_quantity') ? $this->input->post('min_quantity') : 1,
					'days_to_exchange' => $this->input->post('days_to_exchange') ? $this->input->post('days_to_exchange') : NULL,
					'pointers' => $this->input->post('pointers') ? $this->input->post('pointers') : NULL,
					'product_description' => $this->input->post('product_description'),
					'packaging_length' => $this->input->post('packaging_length') ? $this->input->post('packaging_length') : NULL,
					'packaging_width' => $this->input->post('packaging_width') ? $this->input->post('packaging_width') : NULL,
					'packaging_height' => $this->input->post('packaging_height') ? $this->input->post('packaging_height') : NULL,
					'packaging_weight' => $this->input->post('packaging_weight') ? $this->input->post('packaging_weight') : NULL,
					'gst_percentage' => $this->input->post('gst_percentage') ? $this->input->post('gst_percentage') : 0,
					'hsn' => $this->input->post('hsn') ? $this->input->post('hsn') : NULL,
					'product_code' => $this->input->post('product_code') ? $this->input->post('product_code') : NULL,
					'sku' => $this->input->post('sku') ? $this->input->post('sku') : NULL,
					'mrp' => $this->input->post('mrp'),
					'selling_price' => $this->input->post('selling_price'),
					'cost_price' => $this->parseCostPricePost(),
					'meta_title' => $this->input->post('meta_title') ? $this->input->post('meta_title') : NULL,
					'meta_keywords' => $this->input->post('meta_keywords') ? $this->input->post('meta_keywords') : NULL,
					'meta_description' => $this->input->post('meta_description') ? $this->input->post('meta_description') : NULL,
					'is_individual' => $this->input->post('is_individual') ? 1 : 0,
					'is_set' => $this->input->post('is_set') ? 1 : 0,
					'updated_at' => date('Y-m-d H:i:s')
				);
				if ($this->db->field_exists('show_on_website', 'erp_textbooks') && $this->input->post('show_on_website') !== NULL)
				{
					$textbook_data['show_on_website'] = ((string) $this->input->post('show_on_website') === '1') ? 1 : 0;
				}
				
				// Update textbook
				$this->Product_model->ensure_cost_price_columns();
				$this->db->where('id', $id);
				$this->db->where('vendor_id', $this->current_vendor['id']);
				$this->db->update('erp_textbooks', $textbook_data);

				$fresh_textbook = $this->db->where('id', $id)->where('vendor_id', $this->current_vendor['id'])->get('erp_textbooks')->row_array();
				if ($fresh_textbook)
				{
					$this->savePublisherPurchaseVendor((int) $fresh_textbook['publisher_id']);
					$payload = $this->textbookUnifiedProductPayload($fresh_textbook, $id);
					$this->upsertUnifiedLegacyProduct('erp_textbooks', $id, $payload);
				}

				// Handle new images upload
				if (!empty($_FILES['images']['name'][0]))
				{
					$this->load->library('upload');
					$this->config->load('upload');
					$uploadCfg = $this->config->item('textbook_upload');
					$this->load->helper('common');
					$vendor_folder = get_vendor_domain_folder();
					$date_folder = date('Y_m_d');
					$upload_path =
								rtrim($uploadCfg['base_root'], '/') . '/'
								. $vendor_folder . '/'
								. trim($uploadCfg['relative_dir'], '/') . '/'
								. $date_folder . '/';
					if (!is_dir($upload_path)) { mkdir($upload_path, 0755, TRUE); }
					
					// Get current max image order
					$this->db->select_max('image_order');
					$this->db->where('textbook_id', $id);
					$max_order_result = $this->db->get('erp_textbook_images')->row_array();
					$image_order = $max_order_result['image_order'] ? $max_order_result['image_order'] + 1 : 0;
					
					$files = $_FILES['images'];
					$upload_errors = array();
					$uploaded_image_ids = array();
					
					foreach ($files['name'] as $key => $filename)
					{
						if ($files['error'][$key] == 0 && !empty($filename))
						{
							$file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
							if (!in_array($file_ext, $uploadCfg['allowed_types'], true)) {
								$upload_errors[] = $filename . ': Invalid file type';
								continue;
							}
							
							// Reset $_FILES array for this iteration
							$_FILES['image']['name'] = $files['name'][$key];
							$_FILES['image']['type'] = $files['type'][$key];
							$_FILES['image']['tmp_name'] = $files['tmp_name'][$key];
							$_FILES['image']['error'] = $files['error'][$key];
							$_FILES['image']['size'] = $files['size'][$key];
							
							$config['upload_path'] = $upload_path;
							$config['allowed_types'] = implode('|', $uploadCfg['allowed_types']);
							$config['max_size'] = $uploadCfg['max_size'];
							$config['file_name'] = 'textbook_' . $id . '_' . uniqid() . '_' . $key . '.' . $file_ext;
							$config['overwrite'] = FALSE;
							
							$this->upload->initialize($config);
							
							if ($this->upload->do_upload('image'))
							{
								$upload_data = $this->upload->data();
								$image_data = array(
									'textbook_id' => $id,
									'image_path' =>
										'uploads/textbooks/images/' .
										$date_folder . '/' .
										$upload_data['file_name'],
									'image_order' => $image_order++,
									'created_at' => date('Y-m-d H:i:s')
								);
								$this->db->insert('erp_textbook_images', $image_data);
								$insert_id = $this->db->insert_id();
								if ($insert_id)
								{
									$uploaded_image_ids[$key] = $insert_id;
									$this->Product_model->sync_legacy_image(
										$this->current_vendor['id'],
										'erp_textbooks',
										$id,
										'erp_textbook_images',
										$insert_id,
										$image_data['image_path'],
										0,
										$image_data['image_order']
									);
								}
							}
							else
							{
								$error = $this->upload->display_errors('', '');
								$upload_errors[] = $filename . ': ' . $error;
								log_message('error', 'Image upload failed: ' . $error);
							}
						}
						elseif ($files['error'][$key] != 0)
						{
							$upload_errors[] = $filename . ': Upload error code ' . $files['error'][$key];
						}
					}
					
					// Show upload errors if any
					if (!empty($upload_errors))
					{
						$this->session->set_flashdata('error', 'Some images failed to upload: ' . implode(', ', $upload_errors));
					}
				}
				
				// Delete existing mappings and recreate
				$this->db->where('textbook_id', $id);
				$this->db->delete('erp_textbook_type_mapping');
				
				$this->db->where('textbook_id', $id);
				$this->db->delete('erp_textbook_grade_mapping');
				
				$this->db->where('textbook_id', $id);
				$this->db->delete('erp_textbook_age_mapping');
				
				$this->db->where('textbook_id', $id);
				$this->db->delete('erp_textbook_subject_mapping');
				
				// Handle types (many-to-many)
				$types = $this->input->post('types');
				if (!empty($types) && is_array($types))
				{
					foreach ($types as $type_id)
					{
						if (!empty($type_id))
						{
							$type_mapping = array(
								'textbook_id' => $id,
								'type_id' => $type_id,
								'created_at' => date('Y-m-d H:i:s')
							);
							$this->db->insert('erp_textbook_type_mapping', $type_mapping);
						}
					}
				}
				
				// Handle grades (many-to-many)
				$grades = $this->input->post('grades');
				if (!empty($grades) && is_array($grades))
				{
					foreach ($grades as $grade_id)
					{
						if (!empty($grade_id))
						{
							$grade_mapping = array(
								'textbook_id' => $id,
								'grade_id' => $grade_id,
								'created_at' => date('Y-m-d H:i:s')
							);
							$this->db->insert('erp_textbook_grade_mapping', $grade_mapping);
						}
					}
				}
				
				// Handle ages (many-to-many)
				$ages = $this->input->post('ages');
				if (!empty($ages) && is_array($ages))
				{
					foreach ($ages as $age_id)
					{
						if (!empty($age_id))
						{
							$age_mapping = array(
								'textbook_id' => $id,
								'age_id' => $age_id,
								'created_at' => date('Y-m-d H:i:s')
							);
							$this->db->insert('erp_textbook_age_mapping', $age_mapping);
						}
					}
				}
				
				// Handle subjects (many-to-many)
				$subjects = $this->input->post('subjects');
				if (!empty($subjects) && is_array($subjects))
				{
					foreach ($subjects as $subject_id)
					{
						if (!empty($subject_id))
						{
							$subject_mapping = array(
								'textbook_id' => $id,
								'subject_id' => $subject_id,
								'created_at' => date('Y-m-d H:i:s')
							);
							$this->db->insert('erp_textbook_subject_mapping', $subject_mapping);
						}
					}
				}

				$this->Product_model->sync_product_maps_from_legacy(
					'erp_textbooks',
					$id,
					$this->current_vendor['id']
				);

				// Handle image order and main image status updates
				$image_order = $this->input->post('image_order');
				$main_image_id = $this->input->post('main_image_id');
				$deleted_image_ids = $this->input->post('deleted_image_ids');

				// Process deleted images
				if (!empty($deleted_image_ids)) {
					$deleted_ids = explode(',', $deleted_image_ids);
					foreach ($deleted_ids as $deleted_id) {
						if (!empty($deleted_id)) {
							$this->Product_model->delete_image_by_legacy('erp_textbook_images', $deleted_id);
							$this->db->where('id', $deleted_id);
							$this->db->where('textbook_id', $id);
							$this->db->delete('erp_textbook_images');
						}
					}
				}

				// Process image order
				if (!empty($image_order)) {
					$order_array = explode(',', $image_order);
					foreach ($order_array as $index => $image_id) {
						if (!empty($image_id)) {
							$this->db->where('id', $image_id);
							$this->db->where('textbook_id', $id);
							$this->db->update('erp_textbook_images', array(
								'image_order' => $index
							));
							$this->Product_model->update_legacy_image_sync('erp_textbook_images', $image_id, NULL, NULL, $index);
						}
					}
				}

				// Process main image
				if (!empty($main_image_id)) {
					// First, set all images to not main
					$this->db->where('textbook_id', $id);
					$this->db->update('erp_textbook_images', array('is_main' => 0));
					
					// Then set the specified image as main
					$this->db->where('id', $main_image_id);
					$this->db->where('textbook_id', $id);
					$this->db->update('erp_textbook_images', array(
						'is_main' => 1
					));
					$this->Product_model->set_main_image_by_legacy(
						$this->current_vendor['id'],
						'erp_textbooks',
						$id,
						'erp_textbook_images',
						$main_image_id
					);
				}

				$this->Product_model->sync_main_image_from_legacy(
					$this->current_vendor['id'],
					'erp_textbooks',
					$id,
					'erp_textbook_images',
					'textbook_id'
				);

				$this->session->set_flashdata('success', 'Textbook product updated successfully');
				redirect(base_url('products/textbook'));
			}
		}
		
		$data['title'] = 'Edit Textbook - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Products', 'url' => '#'),
			array('label' => 'Books', 'url' => '#'),
			array('label' => 'Textbooks', 'url' => base_url($this->config->item('base_url') . '/products/textbook')),
			array('label' => 'Edit', 'active' => true)
		);
		
		// Load content view
		$data['purchase_vendors'] = $this->purchaseVendorOptions();
		$data['purchase_vendor_id'] = $this->legacyProductPurchaseVendorId('erp_textbooks', (int) $id);
		$data['content'] = $this->load->view('vendor/products/books/textbook/edit', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Textbook Delete - Delete textbook product
	 *
	 * @param	int	$id	Textbook ID
	 * @return	void
	 */
	/**
	 * Duplicate textbook product (unique slug only).
	 */
	public function textbook_duplicate()
	{
		$this->load->helper('common');
		$source_id = (int) $this->input->post('textbook_id');
		if ($source_id <= 0)
		{
			$this->session->set_flashdata('error', 'Invalid textbook selected for duplication.');
			redirect(base_url('products/textbook'));
			return;
		}

		$source = $this->db->where('id', $source_id)->where('vendor_id', $this->current_vendor['id'])->get('erp_textbooks')->row_array();
		if (!$source)
		{
			$this->session->set_flashdata('error', 'Textbook not found.');
			redirect(base_url('products/textbook'));
			return;
		}

		$this->config->load('upload');
		$uploadCfg = $this->config->item('textbook_upload');
		$vendor_folder = get_vendor_domain_folder();

		$this->db->trans_begin();
		$new_data = $source;
		unset($new_data['id']);
		$new_data['product_name'] = trim((string) $source['product_name']) . ' copy';
		$new_data['created_at'] = date('Y-m-d H:i:s');
		$new_data['updated_at'] = date('Y-m-d H:i:s');
		if ($this->db->field_exists('slug', 'erp_textbooks'))
		{
			$new_data['slug'] = slugify($new_data['product_name']) . '-tmp-' . time();
		}

		$this->Product_model->ensure_cost_price_columns();
		$this->db->insert('erp_textbooks', $new_data);
		$new_id = (int) $this->db->insert_id();
		if ($new_id <= 0)
		{
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Failed to duplicate textbook.');
			redirect(base_url('products/textbook'));
			return;
		}

		if ($this->db->field_exists('slug', 'erp_textbooks'))
		{
			$this->db->where('id', $new_id)->update('erp_textbooks', array('slug' => slugify($new_data['product_name']) . '-' . $new_id));
		}

		$map_tables = array(
			'erp_textbook_type_mapping' => 'type_id',
			'erp_textbook_grade_mapping' => 'grade_id',
			'erp_textbook_age_mapping' => 'age_id',
			'erp_textbook_subject_mapping' => 'subject_id',
		);
		foreach ($map_tables as $table => $fk)
		{
			if (!$this->db->table_exists($table))
			{
				continue;
			}
			$rows = $this->db->where('textbook_id', $source_id)->get($table)->result_array();
			foreach ($rows as $row)
			{
				unset($row['id']);
				$row['textbook_id'] = $new_id;
				if (!isset($row['created_at']))
				{
					$row['created_at'] = date('Y-m-d H:i:s');
				}
				$this->db->insert($table, $row);
			}
		}

		$this->upsertUnifiedLegacyProduct(
			'erp_textbooks',
			$new_id,
			$this->textbookUnifiedProductPayload($new_data, $new_id)
		);

		$images = $this->db->where('textbook_id', $source_id)->order_by('image_order', 'ASC')->get('erp_textbook_images')->result_array();
		foreach ($images as $img)
		{
			$cloned = $this->clone_catalog_image_path($img['image_path'], 'textbook_' . $new_id, $uploadCfg, $vendor_folder);
			if ($cloned === FALSE)
			{
				$this->db->trans_rollback();
				$this->session->set_flashdata('error', 'Failed to duplicate textbook image(s).');
				redirect(base_url('products/textbook'));
				return;
			}
			$image_data = array(
				'textbook_id' => $new_id,
				'image_path' => $cloned,
				'image_order' => isset($img['image_order']) ? (int) $img['image_order'] : 0,
				'created_at' => date('Y-m-d H:i:s'),
			);
			if ($this->db->field_exists('is_main', 'erp_textbook_images'))
			{
				$image_data['is_main'] = !empty($img['is_main']) ? 1 : 0;
			}
			$this->db->insert('erp_textbook_images', $image_data);
			$legacy_image_id = (int) $this->db->insert_id();
			if ($legacy_image_id > 0)
			{
				$this->Product_model->sync_legacy_image(
					$this->current_vendor['id'],
					'erp_textbooks',
					$new_id,
					'erp_textbook_images',
					$legacy_image_id,
					$cloned,
					!empty($img['is_main']) ? 1 : 0,
					isset($img['image_order']) ? (int) $img['image_order'] : 0
				);
			}
		}

		if ($this->db->trans_status() === FALSE)
		{
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Failed to duplicate textbook.');
			redirect(base_url('products/textbook'));
			return;
		}

		$this->db->trans_commit();
		$this->session->set_flashdata('success', 'Textbook duplicated successfully.');
		redirect(base_url('products/textbook/edit/' . $new_id));
	}

	public function textbook_delete($id = NULL)
	{
		if (empty($id))
		{
			show_404();
		}
		
		// Get textbook from legacy table
		$this->db->where('id', $id);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$textbook = $this->db->get('erp_textbooks')->row_array();
		
		if (!$textbook || catalog_row_deleted($textbook))
		{
			show_404();
		}

		$this->load->helper('common');
		$this->db->trans_start();
		catalog_soft_delete_legacy('erp_textbooks', $id, $this->current_vendor['id']);
		$this->db->trans_complete();
		
		if ($this->db->trans_status() === FALSE)
		{
			$this->session->set_flashdata('error', 'Failed to delete textbook. Please try again.');
		}
		else
		{
			$this->session->set_flashdata('success', 'Textbook product deleted successfully.');
		}
		
		redirect(base_url('products/textbook'));
	}
	
	
	/**
	 * Textbook Toggle Status - Updates both erp_textbooks and erp_products
	 *
	 * @param	int	$id	Textbook ID
	 * @return	void
	 */
	public function textbook_toggle_status($id)
	{
		header('Content-Type: application/json');
		$id = (int) $id;
		if ($id <= 0) {
			echo json_encode(array('status' => 'error', 'message' => 'Invalid textbook ID'));
			return;
		}
		$textbook = $this->db->where('id', $id)->where('vendor_id', $this->current_vendor['id'])->get('erp_textbooks')->row_array();
		if (!$textbook || catalog_row_deleted($textbook)) {
			echo json_encode(array('status' => 'error', 'message' => 'Textbook not found'));
			return;
		}
		$new_status = ($textbook['status'] === 'active') ? 'inactive' : 'active';
		$this->db->where('id', $id)->where('vendor_id', $this->current_vendor['id']);
		$this->db->update('erp_textbooks', array('status' => $new_status, 'updated_at' => date('Y-m-d H:i:s')));
		$product = $this->Product_model->get_product_by_legacy('erp_textbooks', $id, $this->current_vendor['id']);
		if ($product) {
			$this->Product_model->update_product($product['id'], array(
				'status' => $this->Product_model->normalize_product_status($new_status),
				'updated_at' => date('Y-m-d H:i:s')
			));
		}
		echo json_encode(array('status' => 'success', 'message' => 'Status updated', 'new_status' => $new_status));
	}

	/**
	 * Notebook Toggle Status - Updates both erp_notebooks and erp_products
	 *
	 * @param	int	$id	Notebook ID
	 * @return	void
	 */
	public function notebook_toggle_status($id)
	{
		header('Content-Type: application/json');
		$id = (int) $id;
		if ($id <= 0) {
			echo json_encode(array('status' => 'error', 'message' => 'Invalid notebook ID'));
			return;
		}
		$notebook = $this->db->where('id', $id)->where('vendor_id', $this->current_vendor['id'])->get('erp_notebooks')->row_array();
		if (!$notebook || catalog_row_deleted($notebook)) {
			echo json_encode(array('status' => 'error', 'message' => 'Notebook not found'));
			return;
		}
		$new_status = ($notebook['status'] === 'active') ? 'inactive' : 'active';
		$this->db->where('id', $id)->where('vendor_id', $this->current_vendor['id']);
		$this->db->update('erp_notebooks', array('status' => $new_status, 'updated_at' => date('Y-m-d H:i:s')));
		$product = $this->Product_model->get_product_by_legacy('erp_notebooks', $id, $this->current_vendor['id']);
		if ($product) {
			$this->Product_model->update_product($product['id'], array(
				'status' => $this->Product_model->normalize_product_status($new_status),
				'updated_at' => date('Y-m-d H:i:s')
			));
		}
		echo json_encode(array('status' => 'success', 'message' => 'Status updated', 'new_status' => $new_status));
	}
	
	/**
	 * Add Type via AJAX
	 *
	 * @return	void
	 */
	public function textbook_add_type()
	{
		if ($this->input->method() != 'post')
		{
			show_404();
		}
		
		$name = $this->input->post('name');
		$description = $this->input->post('description');
		
		if (empty($name))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Name is required'));
			return;
		}
		
		// Check if type already exists for this vendor
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('name', $name);
		$existing = $this->db->get('erp_textbook_types')->row_array();
		
		if ($existing)
		{
			echo json_encode(array(
				'status' => 'success',
				'id' => $existing['id'],
				'name' => $existing['name']
			));
			return;
		}
		
		// Insert new type
		$data = array(
			'vendor_id' => $this->current_vendor['id'],
			'name' => $name,
			'description' => $description ? $description : NULL,
			'status' => 'active',
			'created_at' => date('Y-m-d H:i:s'),
			'updated_at' => date('Y-m-d H:i:s')
		);
		
		$this->db->insert('erp_textbook_types', $data);
		$id = $this->db->insert_id();
		
		echo json_encode(array(
			'status' => 'success',
			'id' => $id,
			'name' => $name
		));
	}
	
	/**
	 * Add Publisher via AJAX
	 *
	 * @return	void
	 */
	public function textbook_add_publisher()
	{
		if ($this->input->method() != 'post')
		{
			show_404();
		}
		
		$name = $this->input->post('name');
		$description = $this->input->post('description');
		$purchase_vendor_id = (int) $this->input->post('purchase_vendor_id');
		
		if (empty($name))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Name is required'));
			return;
		}

		$this->ensurePurchaseSupplierColumns();
		$purchase_vendor_value = $purchase_vendor_id > 0 ? $purchase_vendor_id : NULL;
		
		// Check if publisher already exists for this vendor
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('name', $name);
		$existing = $this->db->get('erp_textbook_publishers')->row_array();
		
		if ($existing)
		{
			if ($this->db->field_exists('purchase_vendor_id', 'erp_textbook_publishers') && $this->input->post('purchase_vendor_id') !== NULL) {
				$this->db->where('id', (int) $existing['id']);
				$this->db->where('vendor_id', (int) $this->current_vendor['id']);
				$this->db->update('erp_textbook_publishers', array(
					'purchase_vendor_id' => $purchase_vendor_value,
					'updated_at' => date('Y-m-d H:i:s'),
				));
			}
			echo json_encode(array(
				'status' => 'success',
				'id' => $existing['id'],
				'name' => $existing['name'],
				'purchase_vendor_id' => $purchase_vendor_id
			));
			return;
		}
		
		// Insert new publisher
		$data = array(
			'vendor_id' => $this->current_vendor['id'],
			'name' => $name,
			'description' => $description ? $description : NULL,
			'status' => 'active',
			'created_at' => date('Y-m-d H:i:s'),
			'updated_at' => date('Y-m-d H:i:s')
		);
		if ($this->db->field_exists('purchase_vendor_id', 'erp_textbook_publishers')) {
			$data['purchase_vendor_id'] = $purchase_vendor_value;
		}
		
		$this->db->insert('erp_textbook_publishers', $data);
		$id = $this->db->insert_id();
		
		echo json_encode(array(
			'status' => 'success',
			'id' => $id,
			'name' => $name,
			'purchase_vendor_id' => $purchase_vendor_id
		));
	}
	
	/**
	 * Add Grade via AJAX
	 *
	 * @return	void
	 */
	public function textbook_add_grade()
	{
		if ($this->input->method() != 'post')
		{
			show_404();
		}
		
		$name = $this->input->post('name');
		$description = $this->input->post('description');
		
		if (empty($name))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Name is required'));
			return;
		}
		
		// Check if grade already exists for this vendor
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('name', $name);
		$existing = $this->db->get('erp_textbook_grades')->row_array();
		
		if ($existing)
		{
			echo json_encode(array(
				'status' => 'success',
				'id' => $existing['id'],
				'name' => $existing['name']
			));
			return;
		}
		
		// Insert new grade
		$data = array(
			'vendor_id' => $this->current_vendor['id'],
			'name' => $name,
			'description' => $description ? $description : NULL,
			'status' => 'active',
			'created_at' => date('Y-m-d H:i:s'),
			'updated_at' => date('Y-m-d H:i:s')
		);
		
		$this->db->insert('erp_textbook_grades', $data);
		$id = $this->db->insert_id();
		
		echo json_encode(array(
			'status' => 'success',
			'id' => $id,
			'name' => $name
		));
	}
	
	/**
	 * Add Age via AJAX
	 *
	 * @return	void
	 */
	public function textbook_add_age()
	{
		if ($this->input->method() != 'post')
		{
			show_404();
		}
		
		$name = $this->input->post('name');
		$description = $this->input->post('description');
		
		if (empty($name))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Name is required'));
			return;
		}
		
		// Check if age already exists for this vendor
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('name', $name);
		$existing = $this->db->get('erp_textbook_ages')->row_array();
		
		if ($existing)
		{
			echo json_encode(array(
				'status' => 'success',
				'id' => $existing['id'],
				'name' => $existing['name']
			));
			return;
		}
		
		// Insert new age
		$data = array(
			'vendor_id' => $this->current_vendor['id'],
			'name' => $name,
			'description' => $description ? $description : NULL,
			'status' => 'active',
			'created_at' => date('Y-m-d H:i:s'),
			'updated_at' => date('Y-m-d H:i:s')
		);
		
		$this->db->insert('erp_textbook_ages', $data);
		$id = $this->db->insert_id();
		
		echo json_encode(array(
			'status' => 'success',
			'id' => $id,
			'name' => $name
		));
	}
	
	/**
	 * Add Subject via AJAX
	 *
	 * @return	void
	 */
	public function textbook_add_subject()
	{
		if ($this->input->method() != 'post')
		{
			show_404();
		}
		
		$name = $this->input->post('name');
		$description = $this->input->post('description');
		
		if (empty($name))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Name is required'));
			return;
		}
		
		// Check if subject already exists for this vendor
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('name', $name);
		$existing = $this->db->get('erp_textbook_subjects')->row_array();
		
		if ($existing)
		{
			echo json_encode(array(
				'status' => 'success',
				'id' => $existing['id'],
				'name' => $existing['name']
			));
			return;
		}
		
		// Insert new subject
		$data = array(
			'vendor_id' => $this->current_vendor['id'],
			'name' => $name,
			'description' => $description ? $description : NULL,
			'status' => 'active',
			'created_at' => date('Y-m-d H:i:s'),
			'updated_at' => date('Y-m-d H:i:s')
		);
		
		$this->db->insert('erp_textbook_subjects', $data);
		$id = $this->db->insert_id();
		
		echo json_encode(array(
			'status' => 'success',
			'id' => $id,
			'name' => $name
		));
	}
	
	/**
	 * Delete Image via AJAX
	 *
	 * @param	int	$id	Image ID
	 * @return	void
	 */
	public function textbook_delete_image($id = NULL)
	{
		if (empty($id))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Invalid image ID'));
			return;
		}
		
		// Get image data
		$this->db->where('id', $id);
		$image = $this->db->get('erp_textbook_images')->row_array();
		
		if (!$image)
		{
			echo json_encode(array('status' => 'error', 'message' => 'Image not found'));
			return;
		}
		
		// Verify textbook belongs to this vendor
		$this->db->where('id', $image['textbook_id']);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$textbook = $this->db->get('erp_textbooks')->row_array();
		
		if (!$textbook)
		{
			echo json_encode(array('status' => 'error', 'message' => 'Unauthorized access'));
			return;
		}
		
		// Delete physical file
		$this->config->load('upload');
		$uploadCfg = $this->config->item('textbook_upload');
		$this->load->helper('common');
		$vendor_folder = get_vendor_domain_folder();
		
		$base_root = isset($uploadCfg['base_root']) ? rtrim($uploadCfg['base_root'], '/') : '/www/webwork';
		$path1 = $base_root . '/' . $vendor_folder . '/' . $image['image_path'];
		$path2 = rtrim(FCPATH, '/') . '/' . $vendor_folder . '/' . $image['image_path'];
		$path3 = rtrim(FCPATH, '/') . '/' . $image['image_path'];
		
		if (file_exists($path1))
		{
			@unlink($path1);
		}
		elseif (file_exists($path2))
		{
			@unlink($path2);
		}
		elseif (file_exists($path3))
		{
			@unlink($path3);
		}
		
		// Delete from erp_product_images table (unified table)
		$this->db->where('legacy_table', 'erp_textbook_images');
		$this->db->where('legacy_id', $id);
		$this->db->delete('erp_product_images');
		
		// Delete from database
		$this->db->where('id', $id);
		$this->db->delete('erp_textbook_images');
		
		echo json_encode(array('status' => 'success', 'message' => 'Image deleted successfully'));
	}

	/**
	 * Textbook bulk import — upload Excel and upsert legacy + erp_products rows.
	 */
	public function textbook_import()
	{
		$this->load->model('Book_product_import_model');
		$has_pos_books = ($this->checkFeatureAccess('pos-books') || $this->checkFeatureAccess('pos_books'));
		$data = array(
			'title' => 'Bulk Import Textbooks - ' . $this->current_vendor['name'],
			'current_vendor' => $this->current_vendor,
			'vendor_domain' => $this->getVendorDomainForUrl(),
			'has_pos_books' => $has_pos_books,
			'import_preview' => NULL,
			'import_results' => NULL,
			'preview_submit_url' => base_url('products/textbook/import'),
			'breadcrumb' => array(
				array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
				array('label' => 'Products', 'url' => '#'),
				array('label' => 'Textbooks', 'url' => base_url($this->config->item('base_url') . '/products/textbook')),
				array('label' => 'Bulk Import', 'active' => true),
			),
		);

		if ($this->input->method() === 'post')
		{
			$import_target = $has_pos_books ? strtolower(trim((string) $this->input->post('import_target'))) : 'website';
			if (!in_array($import_target, array('website', 'system'), TRUE))
			{
				$import_target = 'website';
			}
			$import_action = strtolower(trim((string) $this->input->post('import_action')));

			if ($import_action === 'confirm')
			{
				$submitted_rows = $this->readCatalogImportConfirmRows();
				if (!is_array($submitted_rows) || empty($submitted_rows))
				{
					$this->session->set_flashdata('error', 'No rows selected for import.');
				}
				else
				{
					try
					{
						$data['import_results'] = $this->Book_product_import_model->commitPreviewRows(
							'textbook',
							$this->current_vendor['id'],
							$submitted_rows,
							$import_target
						);
						$summary = $data['import_results'];
						$this->session->set_flashdata(
							'success',
							'Import finished: ' . (int) $summary['created'] . ' created, '
							. (int) $summary['updated'] . ' updated, '
							. (int) $summary['failed'] . ' failed.'
						);
					}
					catch (Exception $e)
					{
						$this->session->set_flashdata('error', $e->getMessage());
					}
				}
			}
			else
			{
				$upload = $this->processBookImportUpload();
				if ($upload['error'])
				{
					$this->session->set_flashdata('error', $upload['error']);
				}
				else
				{
					try
					{
						$data['import_preview'] = $this->Book_product_import_model->previewImport(
							'textbook',
							$upload['path'],
							$this->current_vendor['id'],
							$import_target
						);
					}
					catch (Exception $e)
					{
						$this->session->set_flashdata('error', $e->getMessage());
					}
					@unlink($upload['path']);
				}
			}
		}

		$data['content'] = $this->load->view('vendor/products/books/textbook/import', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Download textbook import template (.xlsx).
	 */
	public function textbook_import_template()
	{
		$this->output->enable_profiler(FALSE);
		$this->load->model('Book_product_import_model');
		$has_pos_books = ($this->checkFeatureAccess('pos-books') || $this->checkFeatureAccess('pos_books'));
		$target = $has_pos_books ? strtolower(trim((string) $this->input->get('target'))) : 'website';
		if (!in_array($target, array('website', 'system'), TRUE))
		{
			$target = 'website';
		}
		try
		{
			$spreadsheet = $this->Book_product_import_model->buildTextbookTemplate($this->current_vendor['id'], $target);
			$this->Book_product_import_model->streamSpreadsheet($spreadsheet, 'textbook_import_template_' . $target . '.xlsx');
		}
		catch (Exception $e)
		{
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url('products/textbook/import'));
		}
	}

	/**
	 * Download every current textbook in the website import columns.
	 */
	public function textbook_import_all()
	{
		$this->output->enable_profiler(FALSE);
		$this->load->model('Book_product_import_model');
		try
		{
			$spreadsheet = $this->Book_product_import_model->buildCatalogExport('textbook', $this->current_vendor['id']);
			$this->Book_product_import_model->streamSpreadsheet($spreadsheet, 'textbook_all_products.xlsx');
		}
		catch (Exception $e)
		{
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url('products/textbook/import'));
		}
	}
	
	/**
	 * Notebook Index
	 */
	public function notebook_index()
	{
		// Filters
		$filters = array();
		if ($this->input->get('status'))
		{
			$filters['status'] = $this->input->get('status');
		}
		if ($this->input->get('brand_id'))
		{
			$filters['brand_id'] = $this->input->get('brand_id');
		}
		if ($this->input->get('type_id'))
		{
			$filters['type_id'] = $this->input->get('type_id');
		}
		if ($this->input->get('binding_type'))
		{
			$filters['binding_type'] = $this->input->get('binding_type');
		}
		if ($this->input->get('search'))
		{
			$filters['search'] = $this->input->get('search');
		}
		
		// Pagination
		$per_page = 10;
		$page = (int)$this->input->get('page');
		if ($page < 1) $page = 1;
		$offset = ($page - 1) * $per_page;
		
		// Build query
		$this->db->select('n.*, GROUP_CONCAT(DISTINCT tt.name SEPARATOR ", ") as type_names, tp.name as brand_name');
		$this->db->from('erp_notebooks n');
		$this->db->join('erp_textbook_publishers tp', 'tp.id = n.brand_id', 'left');
		$this->db->join('erp_notebook_type_mapping ntm', 'ntm.notebook_id = n.id', 'left');
		$this->db->join('erp_textbook_types tt', 'tt.id = ntm.type_id', 'left');
		$this->db->where('n.vendor_id', $this->current_vendor['id']);
		catalog_not_deleted('erp_notebooks', 'n');
		
		if (!empty($filters['status']))
		{
			$this->db->where('n.status', $filters['status']);
		}
		if (!empty($filters['brand_id']))
		{
			$this->db->where('n.brand_id', $filters['brand_id']);
		}
		if (!empty($filters['binding_type']))
		{
			$this->db->where('n.binding_type', $filters['binding_type']);
		}
		if (!empty($filters['type_id']))
		{
			$this->db->where('ntm.type_id', $filters['type_id']);
		}
		if (!empty($filters['search']))
		{
			$this->db->group_start();
			$this->db->like('n.product_name', $filters['search']);
			$this->db->or_like('n.isbn', $filters['search']);
			$this->db->or_like('n.sku', $filters['search']);
			$this->db->group_end();
		}
		
		$this->db->group_by('n.id');
		$this->db->order_by('n.id', 'DESC');
		
		// Get total count
		$total_query = clone $this->db;
		$total_notebooks = $total_query->count_all_results('', FALSE);
		
		// Apply pagination
		$this->db->limit($per_page, $offset);
		$notebooks = $this->db->get()->result_array();
		
		// Enhance notebooks data with images
		foreach ($notebooks as &$notebook)
		{
			// Get main image first (is_main = 1), fallback to first image if no main image
			$this->db->select('image_path');
			$this->db->from('erp_notebook_images');
			$this->db->where('notebook_id', $notebook['id']);
			$this->db->where('is_main', 1);
			$this->db->limit(1);
			$image = $this->db->get()->row_array();
			
			// If no main image found, get first image by order
			if (!$image) {
			$this->db->select('image_path');
			$this->db->from('erp_notebook_images');
			$this->db->where('notebook_id', $notebook['id']);
			$this->db->order_by('image_order', 'ASC');
			$this->db->limit(1);
			$image = $this->db->get()->row_array();
			}
			
			$notebook['thumbnail'] = $image ? $image['image_path'] : NULL;
		}
		unset($notebook);
		
		// Get filter dropdown data
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['types'] = $this->db->get('erp_textbook_types')->result_array();
		
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['brands'] = $this->db->get('erp_textbook_publishers')->result_array();
		
		$data['notebook_list'] = $notebooks;
		$data['total_notebooks'] = $total_notebooks;
		$data['per_page'] = $per_page;
		$data['current_page'] = $page;
		$data['total_pages'] = ceil($total_notebooks / $per_page);
		$data['filters'] = $filters;
		$data['title'] = 'Manage Notebooks';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Notebooks', 'active' => true)
		);
		
		// Load content view
		$data['content'] = $this->load->view('vendor/products/books/notebooks/index', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Bookset Index - Show all bookset packages
	 */
	public function bookset_index()
	{
		$this->load->model('School_board_model');
		if ($this->db->table_exists('erp_booksets')) {
			$this->ensure_bookset_show_products_column();
		}
		
		// Check if packages table exists
		if (!$this->db->table_exists('erp_bookset_packages'))
		{
			$data['bookset_list'] = array();
			$data['total_booksets'] = 0;
			$data['per_page'] = 10;
			$data['current_page'] = 1;
			$data['total_pages'] = 0;
			$data['active_tab'] = 'with_product';
			$data['filters'] = array();
			$data['title'] = 'Manage Booksets';
			$data['current_vendor'] = $this->current_vendor;
			$data['vendor_domain'] = $this->getVendorDomainForUrl();
			$data['breadcrumb'] = array(
				array('label' => 'Dashboard', 'url' => base_url('dashboard')),
				array('label' => 'Products', 'url' => 'products/bookset?tab=with_product'),
				array('label' => 'Books', 'url' => 'products/bookset?tab=with_product'),
				array('label' => 'Booksets', 'active' => true)
			);
			$data = array_merge($data, $this->booksetCopyContext());
			$data['content'] = $this->load->view('vendor/products/books/bookset/index', $data, TRUE);
			$this->load->view('vendor/layouts/index_template', $data);
			return;
		}
		
		// Get active tab (with_product or without_product)
		$active_tab = $this->input->get('tab');
		if (!in_array($active_tab, array('with_product', 'without_product'))) {
			$active_tab = 'with_product'; // Default to "with product"
		}
		
		// Filters
		$filters = array();
		if ($this->input->get('status'))
		{
			$filters['status'] = $this->input->get('status');
		}
		if ($this->input->get('type'))
		{
			$filters['type'] = $this->input->get('type');
		}
		if ($this->input->get('school_id'))
		{
			$filters['school_id'] = $this->input->get('school_id');
		}
		if ($this->input->get('board_id'))
		{
			$filters['board_id'] = $this->input->get('board_id');
		}
		if ($this->input->get('grade_id'))
		{
			$filters['grade_id'] = $this->input->get('grade_id');
		}
		if ($this->input->get('search'))
		{
			$filters['search'] = $this->input->get('search');
		}
		
		// Pagination
		$per_page = 10;
		$page = (int)$this->input->get('page');
		if ($page < 1) $page = 1;
		$offset = ($page - 1) * $per_page;
		
		// Check if booksets table exists, if not fall back to packages
		$use_booksets = $this->db->table_exists('erp_booksets');
		
		if ($use_booksets) {
			// Build query for booksets
			$this->db->select('bs.*, s.school_name, b.board_name, tg.name as grade_name');
			$this->db->from('erp_booksets bs');
			$this->db->join('erp_schools s', 's.id = bs.school_id', 'left');
			$this->db->join('erp_school_boards b', 'b.id = bs.board_id', 'left');
			$this->db->join('erp_textbook_grades tg', 'tg.id = bs.grade_id', 'left');
			$this->db->where('bs.vendor_id', $this->current_vendor['id']);
			catalog_not_deleted('erp_booksets', 'bs');
			if ($this->db->field_exists('accounting_period', 'erp_booksets')) {
				$this->db->where('bs.accounting_period', $this->getActivePeriodKey());
			}
		} else {
			// Fallback to packages (old structure)
			$this->db->select('bp.*, s.school_name, b.board_name, tg.name as grade_name, bc.name as category_name');
			$this->db->from('erp_bookset_packages bp');
			$this->db->join('erp_schools s', 's.id = bp.school_id', 'left');
			$this->db->join('erp_school_boards b', 'b.id = bp.board_id', 'left');
			$this->db->join('erp_textbook_grades tg', 'tg.id = bp.grade_id', 'left');
			$this->db->join('erp_bookset_categories bc', 'bc.id = bp.category_id', 'left');
			$this->db->where('bp.vendor_id', $this->current_vendor['id']);
		}
		
		// Apply filters
		if (!empty($filters['status']))
		{
			if ($use_booksets) {
				$this->db->where('bs.status', $filters['status']);
			} else {
				$this->db->where('bp.status', $filters['status']);
			}
		}
		if (!empty($filters['school_id']))
		{
			if ($use_booksets) {
				$this->db->where('bs.school_id', $filters['school_id']);
			} else {
				$this->db->where('bp.school_id', $filters['school_id']);
			}
		}
		if (!empty($filters['board_id']))
		{
			if ($use_booksets) {
				$this->db->where('bs.board_id', $filters['board_id']);
			} else {
				$this->db->where('bp.board_id', $filters['board_id']);
			}
		}
		if (!empty($filters['grade_id']))
		{
			if ($use_booksets) {
				$this->db->where('bs.grade_id', $filters['grade_id']);
			} else {
				$this->db->where('bp.grade_id', $filters['grade_id']);
			}
		}
		if (!empty($filters['search']))
		{
			$this->db->group_start();
			if ($use_booksets) {
				$this->db->like('bs.bookset_name', $filters['search']);
				$this->db->or_like('s.school_name', $filters['search']);
				$this->db->or_like('b.board_name', $filters['search']);
			} else {
				$this->db->like('bp.package_name', $filters['search']);
				$this->db->or_like('s.school_name', $filters['search']);
				$this->db->or_like('b.board_name', $filters['search']);
				$this->db->or_like('bc.name', $filters['search']);
			}
			$this->db->group_end();
		}
		
		// Get ALL booksets/packages (without pagination limit)
		if ($use_booksets) {
			$this->db->order_by('bs.created_at', 'DESC');
		} else {
			$this->db->order_by('bp.created_at', 'DESC');
		}
		$all_items = $this->db->get()->result_array();
		
		// Fetch additional data for each bookset/package
		$filtered_bookset_list = array();
		foreach ($all_items as &$item)
		{
			if ($use_booksets) {
				// For booksets: fetch packages and products
				$item['type'] = 'bookset';
				
				// Get packages for this bookset
				$this->db->select('bp.*');
				$this->db->from('erp_bookset_packages bp');
				$this->db->where('bp.bookset_id', $item['id']);
				// Filter by type if specified
				if (!empty($filters['type'])) {
					$this->db->where('bp.category', $filters['type']);
				}
				$this->db->order_by('bp.created_at', 'ASC');
				$packages = $this->db->get()->result_array();
				
				$item['packages'] = array();
				$total_products = 0;
				$item['thumbnail'] = NULL;
				
				// Get school image instead of product thumbnail
				if (!empty($item['school_id'])) {
					$this->db->select('image_path');
					$this->db->from('erp_school_images');
					$this->db->where('school_id', $item['school_id']);
					$this->db->where('is_primary', 1);
					$this->db->limit(1);
					$school_image = $this->db->get()->row_array();
					if (!$school_image) {
						$this->db->select('image_path');
						$this->db->from('erp_school_images');
						$this->db->where('school_id', $item['school_id']);
						$this->db->order_by('id', 'ASC');
						$this->db->limit(1);
						$school_image = $this->db->get()->row_array();
					}
					$item['thumbnail'] = $school_image ? $school_image['image_path'] : NULL;
				}
				
				foreach ($packages as $package) {
					// Get products for this package
					$this->db->select('bpp.*');
					$this->db->from('erp_bookset_package_products bpp');
					$this->db->where('bpp.package_id', $package['id']);
					$this->db->where('bpp.status', 'active');
					$products = $this->db->get()->result_array();
					
					$package['products'] = $products;
					$package['product_count'] = count($products);
					$total_products += count($products);
					
					$item['packages'][] = $package;
				}
				
				$item['package_count'] = count($packages);
				$item['product_count'] = $total_products;
				
				// If type filter was applied and no packages match, skip this bookset
				if (!empty($filters['type']) && count($packages) == 0) {
					continue;
				}
				
				// Filter based on active tab
				if (($active_tab == 'with_product' && $item['has_products'] == 1) || 
				    ($active_tab == 'without_product' && $item['has_products'] == 0)) {
					$filtered_bookset_list[] = $item;
				}
			} else {
				// Fallback: old package structure
				$item['type'] = 'package';
				$item['package_count'] = 1;
				
				// Get package products count
				$this->db->select('COUNT(*) as product_count');
				$this->db->from('erp_bookset_package_products');
				$this->db->where('package_id', $item['id']);
				$this->db->where('status', 'active');
				$product_count_result = $this->db->get()->row_array();
				$item['product_count'] = $product_count_result['product_count'];
				
				// Get products
				$this->db->select('bpp.*');
				$this->db->from('erp_bookset_package_products bpp');
				$this->db->where('bpp.package_id', $item['id']);
				$this->db->where('bpp.status', 'active');
				$item['packages'] = array(array(
					'id' => $item['id'],
					'package_name' => $item['package_name'],
					'products' => $this->db->get()->result_array()
				));
				
				// Get thumbnail
				$item['thumbnail'] = NULL;
				if ($item['with_product'] == 1 && $item['product_count'] > 0) {
					$first_product = $item['packages'][0]['products'][0] ?? NULL;
					if ($first_product) {
						if ($first_product['product_type'] == 'textbook') {
							$this->db->select('image_path');
							$this->db->from('erp_textbook_images');
							$this->db->where('textbook_id', $first_product['product_id']);
							$this->db->where('is_main', 1);
							$this->db->limit(1);
							$image = $this->db->get()->row_array();
							if (!$image) {
								$this->db->select('image_path');
								$this->db->from('erp_textbook_images');
								$this->db->where('textbook_id', $first_product['product_id']);
								$this->db->order_by('image_order', 'ASC');
								$this->db->limit(1);
								$image = $this->db->get()->row_array();
							}
							$item['thumbnail'] = $image ? $image['image_path'] : NULL;
						} elseif ($first_product['product_type'] == 'notebook') {
							$this->db->select('image_path');
							$this->db->from('erp_notebook_images');
							$this->db->where('notebook_id', $first_product['product_id']);
							$this->db->where('is_main', 1);
							$this->db->limit(1);
							$image = $this->db->get()->row_array();
							if (!$image) {
								$this->db->select('image_path');
								$this->db->from('erp_notebook_images');
								$this->db->where('notebook_id', $first_product['product_id']);
								$this->db->order_by('image_order', 'ASC');
								$this->db->limit(1);
								$image = $this->db->get()->row_array();
							}
							$item['thumbnail'] = $image ? $image['image_path'] : NULL;
						}
					}
				}
				
				// Filter by type if specified
				if (!empty($filters['type'])) {
					if (!isset($item['category']) || $item['category'] != $filters['type']) {
						continue; // Skip this package if it doesn't match the type filter
					}
				}
				
				// Filter based on active tab
				if (($active_tab == 'with_product' && $item['with_product'] == 1) || 
				    ($active_tab == 'without_product' && $item['with_product'] == 0)) {
					$filtered_bookset_list[] = $item;
				}
			}
		}
		unset($item);
		
		// Recalculate pagination for filtered results
		$total_booksets = count($filtered_bookset_list);
		$total_pages = ceil($total_booksets / $per_page);
		
		// Apply pagination to filtered list
		$paginated_bookset_list = array_slice($filtered_bookset_list, $offset, $per_page);
		
		$data['bookset_list'] = $paginated_bookset_list;
		$data['active_tab'] = $active_tab;
		
		// Get schools for filter dropdown
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('school_name', 'ASC');
		$data['schools'] = $this->db->get('erp_schools')->result_array();
		
		// Get boards for filter dropdown
		$data['boards'] = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);
		
		// Get grades for filter dropdown
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['grades'] = $this->db->get('erp_textbook_grades')->result_array();
		
		// Types for filter dropdown (Textbook, Notebook, and Stationery)
		$data['types'] = array(
			array('id' => 'textbook', 'name' => 'Textbook'),
			array('id' => 'notebook', 'name' => 'Notebook'),
			array('id' => 'stationery', 'name' => 'Stationery')
		);
		
		$data['total_booksets'] = $total_booksets;
		$data['per_page'] = $per_page;
		$data['current_page'] = $page;
		$data['total_pages'] = $total_pages;
		$data['filters'] = $filters;
		$data['title'] = 'Manage Booksets';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url('dashboard')),
			array('label' => 'Products', 'url' => 'products/bookset?tab=' . $active_tab),
			array('label' => 'Books', 'url' => 'products/bookset?tab=' . $active_tab),
			array('label' => 'Booksets', 'active' => true)
		);
		
		$data = array_merge($data, $this->booksetCopyContext());
		$data['content'] = $this->load->view('vendor/products/books/bookset/index', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Copy booksets from the year on screen into the following year.
	 * Products stay shared. Set counts are not copied.
	 */
	public function bookset_copy_next_year()
	{
		if (strtoupper((string) $this->input->method()) !== 'POST') {
			redirect('products/bookset');
			return;
		}
		$this->load->model('Vendor_site_settings_model');
		$context = $this->booksetCopyContext();
		if (empty($context['copy_next_period'])) {
			$this->session->set_flashdata('error', 'There is no next year to copy these booksets into.');
			redirect('products/bookset');
			return;
		}
		$target = $context['copy_next_period']['period_key'];
		$source = $this->getActivePeriodKey();
		$vendor_id = (int) $this->current_vendor['id'];
		$mode = (string) $this->input->post('copy_mode');
		$ids = array();
		if ($mode === 'all') {
			$this->db->select('id');
			$this->db->from('erp_booksets');
			$this->db->where('vendor_id', $vendor_id);
			$this->db->where('accounting_period', $source);
			catalog_not_deleted('erp_booksets');
			foreach ($this->db->get()->result_array() as $row) {
				$ids[] = (int) $row['id'];
			}
		} else {
			$posted = $this->input->post('bookset_ids');
			$ids = is_array($posted) ? array_values(array_unique(array_map('intval', $posted))) : array();
		}
		if (empty($ids)) {
			$this->session->set_flashdata('error', 'Select at least one bookset to copy.');
			redirect('products/bookset');
			return;
		}

		$copied = 0;
		$skipped = 0;
		$this->db->trans_start();
		foreach ($ids as $old_id) {
			if ($old_id <= 0) {
				continue;
			}
			if ($this->Vendor_site_settings_model->clone_bookset($old_id, $target, $vendor_id)) {
				$copied++;
			} else {
				$skipped++;
			}
		}
		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
			$this->session->set_flashdata('error', 'Could not copy the booksets. Try again.');
			redirect('products/bookset');
			return;
		}
		$label = isset($context['copy_next_period']['label']) ? $context['copy_next_period']['label'] : $target;
		$this->session->set_flashdata('success', 'Copied ' . $copied . ' bookset' . ($copied === 1 ? '' : 's') . ' into ' . $label . '. ' . $skipped . ' already there or skipped. Products were not duplicated.');
		redirect('products/bookset');
	}

	protected function booksetCopyContext()
	{
		$this->load->model('Vendor_site_settings_model');
		$active = $this->active_period;
		$current = $this->current_period;
		$next = $this->Vendor_site_settings_model->next_period_info($active);
		$allowed = !empty($next['period_key'])
			&& !empty($active['period_key'])
			&& $next['period_key'] !== $active['period_key']
			&& isset($next['start_year'], $current['start_year'])
			&& (int) $next['start_year'] <= (int) $current['start_year'];
		$carried = array();
		if ($allowed && $this->db->table_exists('erp_booksets') && $this->db->field_exists('carried_from_id', 'erp_booksets')) {
			$rows = $this->db->select('carried_from_id')->from('erp_booksets')
				->where('vendor_id', (int) $this->current_vendor['id'])
				->where('accounting_period', $next['period_key'])
				->where('carried_from_id IS NOT NULL', NULL, FALSE)
				->get()->result_array();
			foreach ($rows as $row) {
				$carried[(int) $row['carried_from_id']] = TRUE;
			}
		}
		return array(
			'copy_next_period' => $allowed ? $next : NULL,
			'carried_bookset_ids' => $carried,
		);
	}

	/**
	 * AJAX: Add Bookset Category
	 */
	public function bookset_package_add_category()
	{
		$this->load->library('form_validation');
		
		$this->form_validation->set_rules('name', 'Category Name', 'required|trim');
		
		if ($this->form_validation->run() == FALSE)
		{
			$response = array(
				'success' => false,
				'message' => validation_errors()
			);
		}
		else
		{
			// Check if table exists
			if (!$this->db->table_exists('erp_bookset_categories'))
			{
				$response = array(
					'success' => false,
					'message' => 'Categories table does not exist. Please create the erp_bookset_categories table first.'
				);
			}
			else
			{
				$category_data = array(
					'vendor_id' => $this->current_vendor['id'],
					'name' => $this->input->post('name'),
					'description' => $this->input->post('description') ? $this->input->post('description') : NULL,
					'status' => 'active',
					'created_at' => date('Y-m-d H:i:s'),
					'updated_at' => date('Y-m-d H:i:s')
				);
				
				$this->db->insert('erp_bookset_categories', $category_data);
				$category_id = $this->db->insert_id();
				
				if ($category_id)
				{
					$response = array(
						'success' => true,
						'message' => 'Category added successfully',
						'category' => array(
							'id' => $category_id,
							'name' => $category_data['name']
						)
					);
				}
				else
				{
					$response = array(
						'success' => false,
						'message' => 'Failed to add category'
					);
				}
			}
		}
		
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	
	/**
	 * AJAX: Get Products for Bookset Package (is_set = 1)
	 */
	public function bookset_package_get_products()
	{
		header('Content-Type: application/json');
		
		try {
			$filters = array();
			if ($this->input->get('publisher_id') && $this->input->get('publisher_id') != '')
			{
				$filters['publisher_id'] = $this->input->get('publisher_id');
			}
			if ($this->input->get('board_id') && $this->input->get('board_id') != '')
			{
				$filters['board_id'] = $this->input->get('board_id');
			}
			if ($this->input->get('type_id') && $this->input->get('type_id') != '')
			{
				$filters['type_id'] = $this->input->get('type_id');
			}
			
			// Get textbooks with is_set = 1
			$this->db->select('t.id, t.product_name, t.sku, t.isbn, t.packaging_weight, p.name as publisher_name, b.board_name, ti.image_path as main_image');
			$this->db->from('erp_textbooks t');
			$this->db->join('erp_textbook_publishers p', 'p.id = t.publisher_id', 'left');
			$this->db->join('erp_school_boards b', 'b.id = t.board_id', 'left');
			$this->db->join('erp_textbook_images ti', 'ti.textbook_id = t.id AND ti.is_main = 1', 'left');
			$this->db->where('t.vendor_id', $this->current_vendor['id']);
			catalog_not_deleted('erp_textbooks', 't');
			$this->db->where('t.is_set', 1);
			$this->db->where('t.status', 'active');
			
			if (!empty($filters['publisher_id']))
			{
				$this->db->where('t.publisher_id', $filters['publisher_id']);
			}
			if (!empty($filters['board_id']))
			{
				$this->db->where('t.board_id', $filters['board_id']);
			}
			if (!empty($filters['type_id']))
			{
				$this->db->join('erp_textbook_type_mapping ttm', 'ttm.textbook_id = t.id', 'inner');
				$this->db->where('ttm.type_id', $filters['type_id']);
			}
			
			$this->db->group_by('t.id');
			$this->db->order_by('t.product_name', 'ASC');
			$textbooks = $this->db->get()->result_array();
			
			// Get notebooks with is_set = 1
			$this->db->select('n.id, n.product_name, n.sku, n.isbn, n.packaging_weight, p.name as publisher_name, ni.image_path as main_image');
			$this->db->from('erp_notebooks n');
			$this->db->join('erp_textbook_publishers p', 'p.id = n.brand_id', 'left');
			$this->db->join('erp_notebook_images ni', 'ni.notebook_id = n.id AND ni.is_main = 1', 'left');
			$this->db->where('n.vendor_id', $this->current_vendor['id']);
		catalog_not_deleted('erp_notebooks', 'n');
			$this->db->where('n.is_set', 1);
			$this->db->where('n.status', 'active');
			
			if (!empty($filters['publisher_id']))
			{
				$this->db->where('n.brand_id', $filters['publisher_id']);
			}
			if (!empty($filters['type_id']))
			{
				$this->db->join('erp_notebook_type_mapping ntm', 'ntm.notebook_id = n.id', 'inner');
				$this->db->where('ntm.type_id', $filters['type_id']);
			}
			
			$this->db->group_by('n.id');
			$this->db->order_by('n.product_name', 'ASC');
			$notebooks = $this->db->get()->result_array();
			
			// Combine and format results
			$products = array();
				foreach ($textbooks as $textbook)
				{
					$products[] = array(
						'id' => 'textbook_' . $textbook['id'],
						'product_id' => $textbook['id'],
						'product_type' => 'textbook',
						'product_name' => $textbook['product_name'],
						'sku' => $textbook['sku'],
						'isbn' => $textbook['isbn'],
						'packaging_weight' => isset($textbook['packaging_weight']) ? (float)$textbook['packaging_weight'] : 0,
						'main_image' => isset($textbook['main_image']) ? $textbook['main_image'] : NULL,
						'publisher_name' => $textbook['publisher_name'],
						'board_name' => $textbook['board_name'],
						'selling_price' => isset($textbook['selling_price']) ? (float)$textbook['selling_price'] : 0
					);
				}
				foreach ($notebooks as $notebook)
				{
					$products[] = array(
						'id' => 'notebook_' . $notebook['id'],
						'product_id' => $notebook['id'],
						'product_type' => 'notebook',
						'product_name' => $notebook['product_name'],
						'sku' => $notebook['sku'],
						'isbn' => $notebook['isbn'],
						'packaging_weight' => isset($notebook['packaging_weight']) ? (float)$notebook['packaging_weight'] : 0,
						'main_image' => isset($notebook['main_image']) ? $notebook['main_image'] : NULL,
						'publisher_name' => isset($notebook['publisher_name']) ? $notebook['publisher_name'] : NULL,
						'board_name' => NULL,
						'selling_price' => isset($notebook['selling_price']) ? (float)$notebook['selling_price'] : 0
					);
				}
			
			echo json_encode(array('success' => true, 'products' => $products));
		}
		catch (Exception $e)
		{
			echo json_encode(array('success' => false, 'message' => $e->getMessage(), 'products' => array()));
		}
	}
	
	/**
	 * AJAX: Get Products by Type (for bookset with products form)
	 */
	public function bookset_package_get_products_by_type()
	{
		header('Content-Type: application/json');

		try {
			$category = $this->input->get('category');
			$board_id = $this->input->get('board_id');
			$grade_id = $this->input->get('grade_id');

			if (empty($category) || !in_array($category, array('textbook', 'notebook', 'stationery')))
			{
				echo json_encode(array('success' => false, 'message' => 'Invalid category', 'products' => array()));
				return;
			}
			
			$products = array();
			
			if ($category == 'textbook')
			{
				$has_show_col = $this->db->field_exists('show_on_website', 'erp_textbooks');
				$this->db->select('t.id, t.product_name, t.sku, t.isbn, t.packaging_weight, t.selling_price, t.gst_percentage, p.name as publisher_name, b.board_name, ti.image_path as main_image, GROUP_CONCAT(DISTINCT tt.name ORDER BY tt.name SEPARATOR ", ") as type_names');
				$this->db->from('erp_textbooks t');
				$this->db->join('erp_textbook_publishers p', 'p.id = t.publisher_id', 'left');
				$this->db->join('erp_school_boards b', 'b.id = t.board_id', 'left');
				$this->db->join('erp_textbook_images ti', 'ti.textbook_id = t.id AND ti.is_main = 1', 'left');
				$this->db->join('erp_textbook_type_mapping ttm', 'ttm.textbook_id = t.id', 'left');
				$this->db->join('erp_textbook_types tt', 'tt.id = ttm.type_id', 'left');
				if (!empty($grade_id))
				{
					$this->db->join('erp_textbook_grade_mapping tgm', 'tgm.textbook_id = t.id', $has_show_col ? 'left' : 'inner');
				}
				$this->db->where('t.vendor_id', $this->current_vendor['id']);
				catalog_not_deleted('erp_textbooks', 't');
				$this->db->where('t.status', 'active');

				if ($has_show_col)
				{
					// Include matching website set textbooks OR all system-only textbooks (which have no board/grade)
					$this->db->group_start();
					$this->db->group_start();
					$this->db->where('t.is_set', 1);
					if (!empty($board_id))
					{
						$this->db->where('t.board_id', $board_id);
					}
					if (!empty($grade_id))
					{
						$this->db->where('tgm.grade_id', $grade_id);
					}
					$this->db->group_end();
					$this->db->or_where('t.show_on_website', 0);
					$this->db->group_end();
				}
				else
				{
					$this->db->where('t.is_set', 1);
					if (!empty($board_id))
					{
						$this->db->where('t.board_id', $board_id);
					}
					if (!empty($grade_id))
					{
						$this->db->where('tgm.grade_id', $grade_id);
					}
				}

				$this->db->group_by('t.id');
				$this->db->order_by('t.product_name', 'ASC');
				$textbooks = $this->db->get()->result_array();
				
				foreach ($textbooks as $textbook)
				{
					// If no main image, get first image by order
					if (empty($textbook['main_image']))
					{
						$this->db->select('image_path');
						$this->db->from('erp_textbook_images');
						$this->db->where('textbook_id', $textbook['id']);
						$this->db->order_by('image_order', 'ASC');
						$this->db->limit(1);
						$image = $this->db->get()->row_array();
						$textbook['main_image'] = $image ? $image['image_path'] : NULL;
					}
					
					$products[] = array(
						'id' => 'textbook_' . $textbook['id'],
						'product_id' => $textbook['id'],
						'product_type' => 'textbook',
						'type_names' => $textbook['type_names'] ? $textbook['type_names'] : '',
						'product_name' => $textbook['product_name'],
						'sku' => $textbook['sku'],
						'isbn' => $textbook['isbn'],
						'packaging_weight' => isset($textbook['packaging_weight']) ? $textbook['packaging_weight'] : NULL,
						'main_image' => isset($textbook['main_image']) ? $textbook['main_image'] : NULL,
						'publisher_name' => $textbook['publisher_name'],
						'board_name' => $textbook['board_name'],
						'selling_price' => isset($textbook['selling_price']) ? (float)$textbook['selling_price'] : 0,
						'gst' => isset($textbook['gst_percentage']) ? (float)$textbook['gst_percentage'] : 0
					);
				}
			}
			elseif ($category == 'notebook')
			{
				// Notebooks don't have board/grade relationships, so show all notebooks
				$this->db->select('n.id, n.product_name, n.sku, n.isbn, n.packaging_weight, n.selling_price, n.gst_percentage, p.name as publisher_name, ni.image_path as main_image, GROUP_CONCAT(DISTINCT tt.name ORDER BY tt.name SEPARATOR ", ") as type_names');
				$this->db->from('erp_notebooks n');
				$this->db->join('erp_textbook_publishers p', 'p.id = n.brand_id', 'left');
				$this->db->join('erp_notebook_images ni', 'ni.notebook_id = n.id AND ni.is_main = 1', 'left');
				$this->db->join('erp_notebook_type_mapping ntm', 'ntm.notebook_id = n.id', 'left');
				$this->db->join('erp_textbook_types tt', 'tt.id = ntm.type_id', 'left');
				$this->db->where('n.vendor_id', $this->current_vendor['id']);
				catalog_not_deleted('erp_notebooks', 'n');
				if ($this->db->field_exists('show_on_website', 'erp_notebooks'))
				{
					$this->db->group_start();
					$this->db->where('n.is_set', 1);
					$this->db->or_where('n.show_on_website', 0);
					$this->db->group_end();
				}
				else
				{
					$this->db->where('n.is_set', 1);
				}
				$this->db->where('n.status', 'active');
				$this->db->group_by('n.id');
				$this->db->order_by('n.product_name', 'ASC');
				$notebooks = $this->db->get()->result_array();
				
				foreach ($notebooks as $notebook)
				{
					// If no main image, get first image by order
					if (empty($notebook['main_image']))
					{
						$this->db->select('image_path');
						$this->db->from('erp_notebook_images');
						$this->db->where('notebook_id', $notebook['id']);
						$this->db->order_by('image_order', 'ASC');
						$this->db->limit(1);
						$image = $this->db->get()->row_array();
						$notebook['main_image'] = $image ? $image['image_path'] : NULL;
					}
					
					$products[] = array(
						'id' => 'notebook_' . $notebook['id'],
						'product_id' => $notebook['id'],
						'product_type' => 'notebook',
						'type_names' => $notebook['type_names'] ? $notebook['type_names'] : '',
						'product_name' => $notebook['product_name'],
						'sku' => $notebook['sku'],
						'isbn' => $notebook['isbn'],
						'packaging_weight' => isset($notebook['packaging_weight']) ? $notebook['packaging_weight'] : NULL,
						'main_image' => isset($notebook['main_image']) ? $notebook['main_image'] : NULL,
						'publisher_name' => isset($notebook['publisher_name']) ? $notebook['publisher_name'] : NULL,
						'board_name' => NULL,
						'selling_price' => isset($notebook['selling_price']) ? (float)$notebook['selling_price'] : 0,
						'gst' => isset($notebook['gst_percentage']) ? (float)$notebook['gst_percentage'] : 0
					);
				}
			}
			elseif ($category == 'stationery')
			{
				// Stationery doesn't have board/grade relationships, so show all stationery products
				$this->db->select('s.id, s.product_name, s.sku, s.isbn, s.packaging_weight, s.selling_price, s.gst_percentage, si.image_path as main_image, c.name as category_name');
				$this->db->from('erp_stationery s');
				$this->db->join('erp_stationery_images si', 'si.stationery_id = s.id AND si.is_main = 1', 'left');
				$this->db->join('erp_stationery_categories c', 'c.id = s.category_id', 'left');
				$this->db->where('s.vendor_id', $this->current_vendor['id']);
				catalog_not_deleted('erp_stationery', 's');
				if ($this->db->field_exists('show_on_website', 'erp_stationery'))
				{
					$this->db->group_start();
					$this->db->where('s.is_set', 1);
					$this->db->or_where('s.show_on_website', 0);
					$this->db->group_end();
				}
				else
				{
					$this->db->where('s.is_set', 1);
				}
				$this->db->where('s.status', 'active');
				$this->db->group_by('s.id');
				$this->db->order_by('s.product_name', 'ASC');
				$stationery_products = $this->db->get()->result_array();
				
				foreach ($stationery_products as $stationery)
				{
					// If no main image, get first image by order
					if (empty($stationery['main_image']))
					{
						$this->db->select('image_path');
						$this->db->from('erp_stationery_images');
						$this->db->where('stationery_id', $stationery['id']);
						$this->db->order_by('image_order', 'ASC');
						$this->db->limit(1);
						$image = $this->db->get()->row_array();
						$stationery['main_image'] = $image ? $image['image_path'] : NULL;
					}
					
					$products[] = array(
						'id' => 'stationery_' . $stationery['id'],
						'product_id' => $stationery['id'],
						'product_type' => 'stationery',
						'type_names' => $stationery['category_name'] ? $stationery['category_name'] : '',
						'product_name' => $stationery['product_name'],
						'sku' => $stationery['sku'],
						'isbn' => isset($stationery['isbn']) ? $stationery['isbn'] : '',
						'packaging_weight' => isset($stationery['packaging_weight']) ? (float)$stationery['packaging_weight'] : 0,
						'main_image' => isset($stationery['main_image']) ? $stationery['main_image'] : NULL,
						'publisher_name' => NULL,
						'board_name' => NULL,
						'selling_price' => isset($stationery['selling_price']) ? (float)$stationery['selling_price'] : 0,
						'gst' => isset($stationery['gst_percentage']) ? (float)$stationery['gst_percentage'] : 0
					);
				}
			}
			
			echo json_encode(array('success' => true, 'products' => $products));
		}
		catch (Exception $e)
		{
			echo json_encode(array('success' => false, 'message' => $e->getMessage(), 'products' => array()));
		}
	}
	
	/**
	 * Bookset Package Add With Products (Multi-step form)
	 */
	public function bookset_package_add_with_products()
	{
		$this->load->library('form_validation');
		$this->load->model('School_board_model');
		$this->ensure_bookset_show_products_column();

		// Handle form submission
		if ($this->input->method() == 'post')
		{
			// Get packages data first to check if mandatory_packages is needed
			$packages_data_json = $this->input->post('packages_data');
			$packages_data = json_decode($packages_data_json, TRUE);

			// Check if there are any mandatory+optional packages
			$has_mandatory_optional = FALSE;
			if (!empty($packages_data) && is_array($packages_data))
			{
				foreach ($packages_data as $pkg)
				{
					if (isset($pkg['is_it']) && $pkg['is_it'] == 'mandatory+optional')
					{
						$has_mandatory_optional = TRUE;
						break;
					}
				}
			}

			// Set validation rules
			$this->form_validation->set_rules('school_id', 'School', 'required');
			$this->form_validation->set_rules('board_id', 'Board', 'required');
			$this->form_validation->set_rules('grade_id', 'Grade', 'required');
			$this->form_validation->set_rules('bookset_name', 'Bookset Name', 'required|trim|max_length[255]');

			// Only require mandatory_packages if there are mandatory+optional packages
			if ($has_mandatory_optional)
			{
				$this->form_validation->set_rules('mandatory_packages', 'Mandatory Packages', 'required|numeric|greater_than[0]');
			}
			else
			{
				// If no mandatory+optional packages, set to 0
				$_POST['mandatory_packages'] = 0;
				$this->form_validation->set_rules('mandatory_packages', 'Mandatory Packages', 'numeric');
			}
			
			$this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');
			$this->form_validation->set_rules('packages_data', 'Packages', 'required');
			
			if ($this->form_validation->run() == FALSE)
			{
				$this->session->set_flashdata('error', validation_errors());
			}
			else
			{
				if (empty($packages_data) || !is_array($packages_data))
				{
					$this->session->set_flashdata('error', 'Please add at least one package.');
				}
				else
				{
					// Validate products - check that discounted_mrp is required and > 0
					$validation_errors = array();
					foreach ($packages_data as $pkg_index => $pkg)
					{
						if (isset($pkg['products']) && is_array($pkg['products']) && count($pkg['products']) > 0)
						{
							foreach ($pkg['products'] as $product_index => $product)
							{
								if (!isset($product['discounted_mrp']) || 
									$product['discounted_mrp'] === '' || 
									$product['discounted_mrp'] === null || 
									!is_numeric($product['discounted_mrp']) || 
									floatval($product['discounted_mrp']) <= 0)
								{
									$validation_errors[] = 'Package ' . ($pkg_index + 1) . ', Product ' . ($product_index + 1) . ': Discounted MRP is required and must be greater than 0';
								}
							}
						}
					}
					
					if (!empty($validation_errors))
					{
						$this->session->set_flashdata('error', implode('<br>', $validation_errors));
					}
					elseif ($this->bookset_combination_exists(
						$this->input->post('school_id'),
						$this->input->post('board_id'),
						$this->input->post('grade_id'),
						1
					))
					{
						$data['error_message'] = $this->bookset_combination_error_message(1);
						$this->session->set_flashdata('error', $data['error_message']);
					}
					else
					{
						// Start transaction
						$this->db->trans_start();
						
						// Calculate package counts
						$mandatory_count = 0;
						$optional_count = 0;
						$mandatory_optional_count = 0;
						
						foreach ($packages_data as $pkg)
						{
							if ($pkg['is_it'] == 'mandatory')
							{
								$mandatory_count++;
							}
							elseif ($pkg['is_it'] == 'optional')
							{
								$optional_count++;
							}
							elseif ($pkg['is_it'] == 'mandatory+optional')
							{
								$mandatory_optional_count++;
							}
						}
						
						// Create bookset
						$this->ensure_bookset_note_column();
						$bookset_note = trim((string) $this->input->post('note', FALSE));
						$bookset_data = array(
							'vendor_id' => $this->current_vendor['id'],
							'school_id' => $this->input->post('school_id'),
							'board_id' => $this->input->post('board_id'),
							'grade_id' => $this->input->post('grade_id'),
							'bookset_name' => $this->sanitize_bookset_display_name($this->input->post('bookset_name', TRUE)) ?: NULL,
							'note' => $bookset_note !== '' ? $bookset_note : NULL,
							'has_products' => 1,
							'mandatory_packages' => $this->input->post('mandatory_packages'),
							'total_packages' => count($packages_data),
							'status' => $this->input->post('status'),
							'created_at' => date('Y-m-d H:i:s'),
							'updated_at' => date('Y-m-d H:i:s')
						);
						$show_products_on_website = $this->bookset_show_products_on_website_value();
						if ($show_products_on_website !== null) {
							$bookset_data['show_products_on_website'] = $show_products_on_website;
						}
						
						// Generate slug for the bookset
						$bookset_data['slug'] = $this->generate_bookset_slug($bookset_data);
						if ($this->db->field_exists('accounting_period', 'erp_booksets')) {
							$bookset_data['accounting_period'] = $this->getActivePeriodKey();
						}
						
						$this->db->insert('erp_booksets', $bookset_data);
						$bookset_id = $this->db->insert_id();
						
						if ($bookset_id)
						{
							// Create packages
							foreach ($packages_data as $pkg)
							{
								// Determine package counts
								$pkg_mandatory = 0;
								$pkg_optional = 0;
								$pkg_mandatory_optional = 0;
								
								if ($pkg['is_it'] == 'mandatory')
								{
									$pkg_mandatory = 1;
								}
								elseif ($pkg['is_it'] == 'optional')
								{
									$pkg_optional = 1;
								}
								elseif ($pkg['is_it'] == 'mandatory+optional')
								{
									$pkg_mandatory_optional = 1;
								}
								
								// Create package
								$package_data = array(
									'vendor_id' => $this->current_vendor['id'],
									'bookset_id' => $bookset_id,
									'school_id' => $this->input->post('school_id'),
									'board_id' => $this->input->post('board_id'),
									'grade_id' => $this->input->post('grade_id'),
									'package_name' => $pkg['package_name'],
									'package_weight' => $pkg['weight'],
									'note' => isset($pkg['note']) && !empty($pkg['note']) ? $pkg['note'] : NULL,
									'is_it' => $pkg['is_it'],
									'mandatory_count' => $pkg_mandatory,
									'optional_count' => $pkg_optional,
									'mandatory_optional_count' => $pkg_mandatory_optional,
									'status' => $this->input->post('status'),
									'with_product' => 1,
									'created_at' => date('Y-m-d H:i:s'),
									'updated_at' => date('Y-m-d H:i:s')
								);
								
								// category_id is not used in this flow (packages with products)
								// Set to NULL - the column should be nullable, if not, run:
								// ALTER TABLE `erp_bookset_packages` MODIFY `category_id` INT(11) NULL;
								$package_data['category_id'] = NULL;
								
								// Save category (textbook, notebook, stationery) for filtering
								$package_data['category'] = isset($pkg['category']) && !empty($pkg['category']) ? $pkg['category'] : NULL;
								
								$this->db->insert('erp_bookset_packages', $package_data);
								$package_id = $this->db->insert_id();
								
								if ($package_id && isset($pkg['products']) && is_array($pkg['products']) && count($pkg['products']) > 0)
								{
									// Add multiple products to package
									foreach ($pkg['products'] as $product)
									{
										$ptype = isset($product['product_type']) ? $product['product_type'] : $pkg['category'];
										if (!in_array($ptype, array('textbook', 'notebook', 'stationery'), TRUE))
										{
											$ptype = 'textbook';
										}
										$product_data = array(
											'package_id' => $package_id,
											'product_type' => $ptype,
											'product_id' => isset($product['product_id']) ? $product['product_id'] : 0,
											'display_name' => isset($product['display_name']) && !empty($product['display_name']) ? $product['display_name'] : (isset($product['product_name']) ? $product['product_name'] : $pkg['package_name']),
											'quantity' => isset($product['quantity']) && $product['quantity'] > 0 ? $product['quantity'] : 1,
											'discounted_mrp' => isset($product['discounted_mrp']) ? $product['discounted_mrp'] : 0,
											'is_it' => isset($pkg['is_it']) ? $pkg['is_it'] : 'mandatory',
											'weight' => isset($product['packaging_weight']) ? $product['packaging_weight'] : 0,
											'note' => isset($pkg['note']) && !empty($pkg['note']) ? $pkg['note'] : NULL,
											'status' => 'active',
											'created_at' => date('Y-m-d H:i:s'),
											'updated_at' => date('Y-m-d H:i:s')
										);
										
										$this->db->insert('erp_bookset_package_products', $product_data);
										if ($this->db->affected_rows() < 1)
										{
											$err = $this->db->error();
											log_message('error', 'bookset package product insert failed: ' . json_encode($err) . ' data=' . json_encode($product_data));
											$this->session->set_flashdata('error', 'Failed to add package product: ' . (isset($err['message']) ? $err['message'] : 'DB error'));
											$this->db->trans_rollback();
											redirect(base_url('products/bookset/package/add_with_products'));
											return;
										}
									}
								}
							}
							
							$this->db->trans_complete();
							
							if ($this->db->trans_status() === FALSE)
							{
								$this->session->set_flashdata('error', 'Failed to create bookset. Please try again.');
							}
							else
							{
								$this->session->set_flashdata('success', 'Bookset with products added successfully.');
								redirect(base_url('products/bookset?tab=with_product'));
								return;
							}
						}
						else
						{
							$this->session->set_flashdata('error', 'Failed to create bookset. Please try again.');
						}
					}
				}
			}
		}
		
		// Get schools with state and city for dropdown
		$this->db->select('erp_schools.id, erp_schools.school_name, erp_schools.state_id, erp_schools.city_id, states.name as state_name, cities.name as city_name, "school" as type');
		$this->db->from('erp_schools');
		$this->db->join('states', 'states.id = erp_schools.state_id', 'left');
		$this->db->join('cities', 'cities.id = erp_schools.city_id', 'left');
		$this->db->where('erp_schools.vendor_id', $this->current_vendor['id']);
		$this->db->where('erp_schools.status', 'active');
		$this->db->order_by('erp_schools.school_name', 'ASC');
		$schools = $this->db->get()->result_array();
		
		// Get branches with state and city for dropdown
		$this->load->model('Branch_model');
		$this->db->select('erp_school_branches.id, erp_school_branches.branch_name as school_name, erp_school_branches.state_id, erp_school_branches.city_id, states.name as state_name, cities.name as city_name, "branch" as type, erp_schools.school_name as parent_school_name');
		$this->db->from('erp_school_branches');
		$this->db->join('erp_schools', 'erp_schools.id = erp_school_branches.school_id', 'left');
		$this->db->join('states', 'states.id = erp_school_branches.state_id', 'left');
		$this->db->join('cities', 'cities.id = erp_school_branches.city_id', 'left');
		$this->db->where('erp_school_branches.vendor_id', $this->current_vendor['id']);
		$this->db->where('erp_school_branches.status', 'active');
		$branches = $this->db->get()->result_array();
		
		// Combine schools and branches
		$all_schools = array_merge($schools, $branches);
		
		// Sort alphabetically by school/branch name (A-Z)
		usort($all_schools, function($a, $b) {
			return strcasecmp($a['school_name'], $b['school_name']);
		});
		
		$data['schools'] = $all_schools;
		
		// Get boards for dropdown
		$data['boards'] = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);
		
		// Get grades for dropdown
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['grades'] = $this->db->get('erp_textbook_grades')->result_array();
		
		// Main categories: Textbook, Notebook, and Stationery
		$data['types'] = array(
			array('id' => 'textbook', 'name' => 'Textbook', 'category' => 'textbook'),
			array('id' => 'notebook', 'name' => 'Notebook', 'category' => 'notebook'),
			array('id' => 'stationery', 'name' => 'Stationery', 'category' => 'stationery')
		);
		
		$data['title'] = 'Add Bookset with Products';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url('dashboard')),
			array('label' => 'Products', 'url' => 'products/bookset?tab=with_product'),
			array('label' => 'Books', 'url' => 'products/bookset?tab=with_product'),
			array('label' => 'Booksets', 'url' => base_url('products/bookset?tab=with_product')),
			array('label' => 'Add Bookset with Products', 'active' => true)
		);
		
		// Load content view
		$data['content'] = $this->load->view('vendor/products/books/bookset/package/add_with_products', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Bookset Package Add Without Products
	 */
	public function bookset_package_add_without_products()
	{
		$this->load->library('form_validation');
		$this->load->model('School_board_model');

		// Handle form submission
		if ($this->input->method() == 'post')
		{
			// Get packages data first to check if mandatory_packages is needed
			$packages_data_json = $this->input->post('packages_data');
			$packages_data = json_decode($packages_data_json, TRUE);

			// Check if there are any mandatory+optional packages
			$has_mandatory_optional = FALSE;
			if (!empty($packages_data) && is_array($packages_data))
			{
				foreach ($packages_data as $pkg)
				{
					if (isset($pkg['is_it']) && $pkg['is_it'] == 'mandatory+optional')
					{
						$has_mandatory_optional = TRUE;
						break;
					}
				}
			}

			// Set validation rules
			$this->form_validation->set_rules('school_id', 'School', 'required');
			$this->form_validation->set_rules('board_id', 'Board', 'required');
			$this->form_validation->set_rules('grade_id', 'Grade', 'required');
			$this->form_validation->set_rules('bookset_name', 'Bookset Name', 'required|trim|max_length[255]');

			// Only require mandatory_packages if there are mandatory+optional packages
			if ($has_mandatory_optional)
			{
				$this->form_validation->set_rules('mandatory_packages', 'Mandatory Packages', 'required|numeric|greater_than[0]');
			}
			else
			{
				// If no mandatory+optional packages, set to 0
				$_POST['mandatory_packages'] = 0;
				$this->form_validation->set_rules('mandatory_packages', 'Mandatory Packages', 'numeric');
			}
			
			$this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');
			$this->form_validation->set_rules('packages_data', 'Packages', 'required');
			
			if ($this->form_validation->run() == FALSE)
			{
				$this->session->set_flashdata('error', validation_errors());
			}
			else
			{
				if (empty($packages_data) || !is_array($packages_data))
				{
					$this->session->set_flashdata('error', 'Please add at least one package.');
				}
				elseif ($this->bookset_combination_exists(
					$this->input->post('school_id'),
					$this->input->post('board_id'),
					$this->input->post('grade_id'),
					0
				))
				{
					$data['error_message'] = $this->bookset_combination_error_message(0);
					$this->session->set_flashdata('error', $data['error_message']);
				}
				else
				{
					$this->db->trans_start();
					
					$mandatory_count = 0;
					$optional_count = 0;
					$mandatory_optional_count = 0;
					
					foreach ($packages_data as $pkg)
					{
						if ($pkg['is_it'] == 'mandatory')
						{
							$mandatory_count++;
						}
						elseif ($pkg['is_it'] == 'optional')
						{
							$optional_count++;
						}
						elseif ($pkg['is_it'] == 'mandatory+optional')
						{
							$mandatory_optional_count++;
						}
					}
					
				$this->ensure_bookset_note_column();
				$bookset_note = trim((string) $this->input->post('note', FALSE));
				$bookset_data = array(
					'vendor_id' => $this->current_vendor['id'],
					'school_id' => $this->input->post('school_id'),
					'board_id' => $this->input->post('board_id'),
					'grade_id' => $this->input->post('grade_id'),
					'bookset_name' => $this->sanitize_bookset_display_name($this->input->post('bookset_name', TRUE)) ?: NULL,
					'note' => $bookset_note !== '' ? $bookset_note : NULL,
					'has_products' => 0,
					'mandatory_packages' => $this->input->post('mandatory_packages'),
					'total_packages' => count($packages_data),
					'status' => $this->input->post('status'),
					'created_at' => date('Y-m-d H:i:s'),
					'updated_at' => date('Y-m-d H:i:s')
				);
				
				$bookset_data['slug'] = $this->generate_bookset_slug($bookset_data);
					if ($this->db->field_exists('accounting_period', 'erp_booksets')) {
						$bookset_data['accounting_period'] = $this->getActivePeriodKey();
					}
					
					$this->db->insert('erp_booksets', $bookset_data);
					$bookset_id = $this->db->insert_id();
					
					if ($bookset_id)
					{
						foreach ($packages_data as $pkg)
						{
							$pkg_mandatory = 0;
							$pkg_optional = 0;
							$pkg_mandatory_optional = 0;
							
							if ($pkg['is_it'] == 'mandatory')
							{
								$pkg_mandatory = 1;
							}
							elseif ($pkg['is_it'] == 'optional')
							{
								$pkg_optional = 1;
							}
							elseif ($pkg['is_it'] == 'mandatory+optional')
							{
								$pkg_mandatory_optional = 1;
							}
							
							$package_data = array(
								'vendor_id' => $this->current_vendor['id'],
								'bookset_id' => $bookset_id,
								'school_id' => $this->input->post('school_id'),
								'board_id' => $this->input->post('board_id'),
								'grade_id' => $this->input->post('grade_id'),
								'package_name' => $pkg['package_name'],
								'package_price' => isset($pkg['package_price']) ? $pkg['package_price'] : 0,
								'package_offer_price' => isset($pkg['package_offer_price']) ? $pkg['package_offer_price'] : 0,
								'gst' => isset($pkg['gst']) ? $pkg['gst'] : 0,
								'hsn' => isset($pkg['hsn']) && !empty($pkg['hsn']) ? $pkg['hsn'] : NULL,
								'package_weight' => $pkg['weight'],
								'note' => isset($pkg['note']) && !empty($pkg['note']) ? $pkg['note'] : NULL,
								'is_it' => $pkg['is_it'],
								'mandatory_count' => $pkg_mandatory,
								'optional_count' => $pkg_optional,
								'mandatory_optional_count' => $pkg_mandatory_optional,
								'status' => $this->input->post('status'),
								'with_product' => 0,
								'category_id' => NULL,
								'category' => NULL,
								'created_at' => date('Y-m-d H:i:s'),
								'updated_at' => date('Y-m-d H:i:s')
							);
							
							$this->db->insert('erp_bookset_packages', $package_data);
						}
						
						$this->db->trans_complete();
						
						if ($this->db->trans_status() === FALSE)
						{
							log_message('error', 'Bookset creation failed: DB transaction error. Last query: ' . $this->db->last_query());
							$this->session->set_flashdata('error', 'Failed to create bookset (DB error). Please try again.');
						}
						else
						{
							$this->session->set_flashdata('success', 'Bookset without products added successfully.');
							redirect(base_url('products/bookset?tab=without_product'));
							return;
						}
					}
					else
					{
						log_message('error', 'Bookset insert failed. Last query: ' . $this->db->last_query() . ' | DB Error: ' . json_encode($this->db->error()));
						$this->session->set_flashdata('error', 'Failed to create bookset (insert failed). DB: ' . json_encode($this->db->error()));
					}
				}
			}
		}
		
		// Get schools for dropdown
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('school_name', 'ASC');
		$data['schools'] = $this->db->get('erp_schools')->result_array();
		
		// Get boards for dropdown
		$data['boards'] = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);
		
		// Get grades for dropdown
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['grades'] = $this->db->get('erp_textbook_grades')->result_array();
		
		$data['title'] = 'Add Bookset without Products';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url('dashboard')),
			array('label' => 'Products', 'url' => 'products/bookset?tab=without_product'),
			array('label' => 'Books', 'url' => 'products/bookset?tab=without_product'),
			array('label' => 'Booksets', 'url' => base_url('products/bookset?tab=without_product')),
			array('label' => 'Add Bookset without Products', 'active' => true)
		);
		
		// Load content view
		$data['content'] = $this->load->view('vendor/products/books/bookset/package/add_without_products', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * AJAX: Get Boards by School (for bookset with products form)
	 */
	public function bookset_package_get_boards()
	{
		header('Content-Type: application/json');
		
		$this->load->model('School_model');
		$this->load->model('School_board_model');
		$this->load->model('Branch_model');
		
		$school_id = $this->input->get('school_id');
		
		if (empty($school_id))
		{
			echo json_encode(array('status' => 'error', 'message' => 'School ID required'));
			return;
		}
		
		// Check if it's a school or branch
		$school = $this->School_model->getSchoolById($school_id, $this->current_vendor['id']);
		$branch = null;
		$actual_school_id = $school_id;
		
		if (!$school)
		{
			// Try as branch
			$branch = $this->Branch_model->getBranchById($school_id, $this->current_vendor['id']);
			if ($branch)
			{
				$actual_school_id = $branch['school_id']; // Use parent school ID for boards
			}
			else
			{
				echo json_encode(array('status' => 'error', 'message' => 'School/Branch not found'));
				return;
			}
		}
		
		$all_boards = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);
		
		// Get board IDs from mapping table (use parent school ID if branch)
		$board_ids = $this->School_model->getSchoolBoardIds($actual_school_id);
		
		if (!empty($board_ids))
		{
			// Filter boards to only show those mapped to this school
			$school_boards = array();
			foreach ($board_ids as $board_id)
			{
				foreach ($all_boards as $board)
				{
					if ($board['id'] == $board_id)
					{
						$school_boards[] = $board;
						break;
					}
				}
			}
		}
		else
		{
			// If no boards mapped, show all boards for the vendor
			$school_boards = $all_boards;
		}
		
		echo json_encode(array('status' => 'success', 'boards' => $school_boards));
	}
	
	/**
	 * Bookset Package Delete
	 */
	public function bookset_package_delete($package_id = NULL)
	{
		$this->load->helper('common');
		$vendor_domain = $this->getVendorDomainForUrl();

		if (!$package_id)
		{
			$this->session->set_flashdata('error', 'Invalid package ID.');
			redirect(vendor_base_url('products/bookset?tab=without_product', $vendor_domain));
			return;
		}
		
		// Get package data to check if it exists
		$this->db->where('id', $package_id);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$package = $this->db->get('erp_bookset_packages')->row_array();
		
		if (!$package)
		{
			$this->session->set_flashdata('error', 'Package not found.');
			redirect(vendor_base_url('products/bookset?tab=without_product', $vendor_domain));
			return;
		}
		
		// Start transaction
		$this->db->trans_start();
		
		// Delete package products first
		$this->db->where('package_id', $package_id);
		$this->db->delete('erp_bookset_package_products');
		
		// Delete package
		$this->db->where('id', $package_id);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->delete('erp_bookset_packages');
		
		$this->db->trans_complete();
		
		if ($this->db->trans_status() === FALSE)
		{
			$this->session->set_flashdata('error', 'Failed to delete package. Please try again.');
		}
		else
		{
			$this->session->set_flashdata('success', 'Bookset package deleted successfully.');
		}
		
		$tab = (isset($package['with_product']) && $package['with_product'] == 1) ? 'with_product' : 'without_product';
		redirect(vendor_base_url('products/bookset?tab=' . $tab, $vendor_domain));
	}
	
	/**
	 * Toggle whether a bookset with products lists its books on the storefront.
	 */
	public function bookset_show_on_website($bookset_id = NULL)
	{
		$bookset_id = (int) $bookset_id;
		$fail = function ($message) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(array('status' => 'error', 'message' => $message)));
		};
		if ($bookset_id <= 0 || !$this->db->table_exists('erp_booksets')) {
			$fail('Invalid bookset.');
			return;
		}
		$this->ensure_bookset_show_products_column();
		if (!$this->db->field_exists('show_products_on_website', 'erp_booksets')) {
			$fail('Could not save the website setting.');
			return;
		}
		$bookset = $this->db->select('id, has_products')
			->from('erp_booksets')
			->where('id', $bookset_id)
			->where('vendor_id', $this->current_vendor['id'])
			->limit(1)
			->get()
			->row_array();
		if (!$bookset || (int) $bookset['has_products'] !== 1) {
			$fail('Bookset not found.');
			return;
		}
		$show = $this->input->post('show_products_on_website') ? 1 : 0;
		$this->db->where('id', $bookset_id);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->update('erp_booksets', array(
			'show_products_on_website' => $show,
			'updated_at' => date('Y-m-d H:i:s')
		));
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(array(
				'status' => 'success',
				'show_products_on_website' => $show,
				'message' => $show
					? 'Products will show on the website.'
					: 'Products are hidden on the website.'
			)));
	}

	/**
	 * Bookset Edit
	 */
	public function bookset_edit($bookset_id = NULL)
	{
		if (!$bookset_id)
		{
			$this->session->set_flashdata('error', 'Invalid bookset ID.');
			redirect(base_url('products/bookset?tab=with_product'));
			return;
		}
		
		$this->load->library('form_validation');
		$this->load->model('School_board_model');
		$this->ensure_bookset_show_products_column();
		
		// Get bookset data
		$this->db->where('id', $bookset_id);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$bookset = $this->db->get('erp_booksets')->row_array();
		
		if (!$bookset || catalog_row_deleted($bookset))
		{
			$this->session->set_flashdata('error', 'Bookset not found.');
			redirect(base_url('products/bookset?tab=with_product'));
			return;
		}
		
		// Check if this is a bookset with or without products
		$has_products = isset($bookset['has_products']) && $bookset['has_products'] == 1;
		$redirect_tab = $has_products ? 'with_product' : 'without_product';
		$error_message = '';
		
		// Handle form submission
		if ($this->input->method() == 'post')
		{
			// Get packages data first to check if mandatory_packages is needed
			$packages_data_json = $this->input->post('packages_data');
			$packages_data = json_decode($packages_data_json, TRUE);
			
			// Check if there are any mandatory+optional packages
			$has_mandatory_optional = FALSE;
			if (!empty($packages_data) && is_array($packages_data))
			{
				foreach ($packages_data as $pkg)
				{
					if (isset($pkg['is_it']) && $pkg['is_it'] == 'mandatory+optional')
					{
						$has_mandatory_optional = TRUE;
						break;
					}
				}
			}
			
			// Set validation rules
			$this->form_validation->set_rules('school_id', 'School', 'required');
			$this->form_validation->set_rules('board_id', 'Board', 'required');
			$this->form_validation->set_rules('grade_id', 'Grade', 'required');
			$this->form_validation->set_rules('bookset_name', 'Bookset Name', 'required|trim|max_length[255]');

			// Only require mandatory_packages if there are mandatory+optional packages
			if ($has_mandatory_optional)
			{
				$this->form_validation->set_rules('mandatory_packages', 'Mandatory Packages', 'required|numeric|greater_than[0]');
			}
			else
			{
				// If no mandatory+optional packages, set to 0
				$_POST['mandatory_packages'] = 0;
				$this->form_validation->set_rules('mandatory_packages', 'Mandatory Packages', 'numeric');
			}

			$this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');
			$this->form_validation->set_rules('packages_data', 'Packages', 'required');

			if ($this->form_validation->run() == FALSE)
			{
				$this->session->set_flashdata('error', validation_errors());
			}
			else
			{
				if (empty($packages_data) || !is_array($packages_data))
				{
					$this->session->set_flashdata('error', 'Please add at least one package.');
				}
				else
				{
					// Validate products - check that discounted_mrp is required and > 0
					$validation_errors = array();
					foreach ($packages_data as $pkg_index => $pkg)
					{
						if (isset($pkg['products']) && is_array($pkg['products']) && count($pkg['products']) > 0)
						{
							foreach ($pkg['products'] as $product_index => $product)
							{
								if (!isset($product['discounted_mrp']) || 
									$product['discounted_mrp'] === '' || 
									$product['discounted_mrp'] === null || 
									!is_numeric($product['discounted_mrp']) || 
									floatval($product['discounted_mrp']) <= 0)
								{
									$validation_errors[] = 'Package ' . ($pkg_index + 1) . ', Product ' . ($product_index + 1) . ': Discounted MRP is required and must be greater than 0';
								}
							}
						}
					}
					
					if (!empty($validation_errors))
					{
						$this->session->set_flashdata('error', implode('<br>', $validation_errors));
					}
					elseif ($this->bookset_combination_exists(
						$this->input->post('school_id'),
						$this->input->post('board_id'),
						$this->input->post('grade_id'),
						$has_products ? 1 : 0,
						$bookset_id
					))
					{
						$error_message = $this->bookset_combination_error_message($has_products ? 1 : 0);
						$this->session->set_flashdata('error', $error_message);
					}
					else
					{
						// Start transaction
						$this->db->trans_start();
						
						// Update bookset
					$this->ensure_bookset_note_column();
					$bookset_note = trim((string) $this->input->post('note', FALSE));
					$bookset_data = array(
						'school_id' => $this->input->post('school_id'),
						'board_id' => $this->input->post('board_id'),
						'grade_id' => $this->input->post('grade_id'),
						'bookset_name' => $this->sanitize_bookset_display_name($this->input->post('bookset_name', TRUE)) ?: NULL,
						'note' => $bookset_note !== '' ? $bookset_note : NULL,
						'mandatory_packages' => $this->input->post('mandatory_packages'),
						'total_packages' => count($packages_data),
						'status' => $this->input->post('status'),
						'updated_at' => date('Y-m-d H:i:s')
					);
					if ($has_products) {
						$show_products_on_website = $this->bookset_show_products_on_website_value();
						if ($show_products_on_website !== null) {
							$bookset_data['show_products_on_website'] = $show_products_on_website;
						}
					}
					
					// Generate slug for the bookset (only if name changed)
					$current_bookset = $this->db->get_where('erp_booksets', ['id' => $bookset_id])->row_array();
					if ($current_bookset['bookset_name'] != $bookset_data['bookset_name']) {
						$bookset_data['slug'] = $this->generate_bookset_slug($bookset_data);
					}
						
						$this->db->where('id', $bookset_id);
						$this->db->where('vendor_id', $this->current_vendor['id']);
						$this->db->update('erp_booksets', $bookset_data);
					
					// Delete existing packages and their products
					$this->db->select('id');
					$this->db->from('erp_bookset_packages');
					$this->db->where('bookset_id', $bookset_id);
					$existing_packages = $this->db->get()->result_array();
					
					foreach ($existing_packages as $existing_package)
					{
						// Delete package products
						$this->db->where('package_id', $existing_package['id']);
						$this->db->delete('erp_bookset_package_products');
						
						// Delete package
						$this->db->where('id', $existing_package['id']);
						$this->db->delete('erp_bookset_packages');
					}
					
					// Create new packages
					foreach ($packages_data as $pkg)
					{
						// Determine package counts
						$pkg_mandatory = 0;
						$pkg_optional = 0;
						$pkg_mandatory_optional = 0;
						
						if ($pkg['is_it'] == 'mandatory')
						{
							$pkg_mandatory = 1;
						}
						elseif ($pkg['is_it'] == 'optional')
						{
							$pkg_optional = 1;
						}
						elseif ($pkg['is_it'] == 'mandatory+optional')
						{
							$pkg_mandatory_optional = 1;
						}
						
						// Create package
						$package_data = array(
							'vendor_id' => $this->current_vendor['id'],
							'bookset_id' => $bookset_id,
							'school_id' => $this->input->post('school_id'),
							'board_id' => $this->input->post('board_id'),
							'grade_id' => $this->input->post('grade_id'),
							'package_name' => $pkg['package_name'],
							'package_weight' => $pkg['weight'],
							'note' => isset($pkg['note']) && !empty($pkg['note']) ? $pkg['note'] : NULL,
							'is_it' => $pkg['is_it'],
							'mandatory_count' => $pkg_mandatory,
							'optional_count' => $pkg_optional,
							'mandatory_optional_count' => $pkg_mandatory_optional,
							'status' => $this->input->post('status'),
							'with_product' => $has_products ? 1 : 0,
							'category_id' => NULL,
							'created_at' => date('Y-m-d H:i:s'),
							'updated_at' => date('Y-m-d H:i:s')
						);
						
						// Add price/GST/HSN fields for booksets without products
						if (!$has_products)
						{
							$package_data['package_price'] = isset($pkg['package_price']) ? $pkg['package_price'] : 0;
							$package_data['package_offer_price'] = isset($pkg['package_offer_price']) ? $pkg['package_offer_price'] : 0;
							$package_data['gst'] = isset($pkg['gst']) ? $pkg['gst'] : 0;
							$package_data['hsn'] = isset($pkg['hsn']) && !empty($pkg['hsn']) ? $pkg['hsn'] : NULL;
							$package_data['category'] = NULL; // Packages without products don't have a category
						} else {
							// Save category (textbook, notebook, stationery) for packages with products
							$package_data['category'] = isset($pkg['category']) && !empty($pkg['category']) ? $pkg['category'] : NULL;
						}
						
						$this->db->insert('erp_bookset_packages', $package_data);
						$package_id = $this->db->insert_id();
						
						// Only add products if this is a bookset with products
						if ($has_products && $package_id && isset($pkg['products']) && is_array($pkg['products']) && count($pkg['products']) > 0)
						{
							// Add multiple products to package
							foreach ($pkg['products'] as $product)
							{
								$product_data = array(
									'package_id' => $package_id,
									'product_type' => isset($product['product_type']) ? $product['product_type'] : $pkg['category'],
									'product_id' => isset($product['product_id']) ? $product['product_id'] : 0,
									'display_name' => isset($product['display_name']) && !empty($product['display_name']) ? $product['display_name'] : (isset($product['product_name']) ? $product['product_name'] : $pkg['package_name']),
									'quantity' => isset($product['quantity']) && $product['quantity'] > 0 ? $product['quantity'] : 1,
									'discounted_mrp' => isset($product['discounted_mrp']) ? $product['discounted_mrp'] : 0,
									'weight' => isset($product['packaging_weight']) ? $product['packaging_weight'] : 0,
									'note' => isset($pkg['note']) && !empty($pkg['note']) ? $pkg['note'] : NULL,
									'status' => 'active',
									'created_at' => date('Y-m-d H:i:s'),
									'updated_at' => date('Y-m-d H:i:s')
								);
								
								$this->db->insert('erp_bookset_package_products', $product_data);
							}
						}
					}
					
						$this->db->trans_complete();
						
						if ($this->db->trans_status() === FALSE)
						{
							$this->session->set_flashdata('error', 'Failed to update bookset. Please try again.');
						}
						else
						{
							$this->session->set_flashdata('success', 'Bookset updated successfully.');
						redirect('/products/bookset?tab=' . $redirect_tab);
						return;
						}
					}
				}
			}
		}
		
		// Get existing packages and products for this bookset
		$packages_with_products = $this->format_bookset_packages_for_form($bookset_id, $has_products);
		
		// Get schools with state and city for dropdown
		$this->db->select('erp_schools.id, erp_schools.school_name, erp_schools.state_id, erp_schools.city_id, states.name as state_name, cities.name as city_name, "school" as type');
		$this->db->from('erp_schools');
		$this->db->join('states', 'states.id = erp_schools.state_id', 'left');
		$this->db->join('cities', 'cities.id = erp_schools.city_id', 'left');
		$this->db->where('erp_schools.vendor_id', $this->current_vendor['id']);
		$this->db->where('erp_schools.status', 'active');
		$schools = $this->db->get()->result_array();
		
		// Get branches with state and city for dropdown
		$this->load->model('Branch_model');
		$this->db->select('erp_school_branches.id, erp_school_branches.branch_name as school_name, erp_school_branches.state_id, erp_school_branches.city_id, states.name as state_name, cities.name as city_name, "branch" as type, erp_schools.school_name as parent_school_name');
		$this->db->from('erp_school_branches');
		$this->db->join('erp_schools', 'erp_schools.id = erp_school_branches.school_id', 'left');
		$this->db->join('states', 'states.id = erp_school_branches.state_id', 'left');
		$this->db->join('cities', 'cities.id = erp_school_branches.city_id', 'left');
		$this->db->where('erp_school_branches.vendor_id', $this->current_vendor['id']);
		$this->db->where('erp_school_branches.status', 'active');
		$branches = $this->db->get()->result_array();
		
		// Combine schools and branches
		$all_schools = array_merge($schools, $branches);
		
		// Sort alphabetically by display name (A-Z)
		// For branches, use parent school name; for schools, use school name
		usort($all_schools, function($a, $b) {
			$a_name = (!empty($a['type']) && $a['type'] == 'branch' && !empty($a['parent_school_name'])) 
				? $a['parent_school_name'] 
				: $a['school_name'];
			$b_name = (!empty($b['type']) && $b['type'] == 'branch' && !empty($b['parent_school_name'])) 
				? $b['parent_school_name'] 
				: $b['school_name'];
			return strcasecmp($a_name, $b_name);
		});

		// Keep currently assigned school/branch in the dropdown even if inactive
		$current_school_id = isset($bookset['school_id']) ? (int)$bookset['school_id'] : 0;
		if ($current_school_id > 0) {
			$has_current_school = false;
			foreach ($all_schools as $school_row) {
				if ((int)$school_row['id'] === $current_school_id) {
					$has_current_school = true;
					break;
				}
			}
			if (!$has_current_school) {
				$this->db->select('erp_schools.id, erp_schools.school_name, erp_schools.state_id, erp_schools.city_id, states.name as state_name, cities.name as city_name, "school" as type');
				$this->db->from('erp_schools');
				$this->db->join('states', 'states.id = erp_schools.state_id', 'left');
				$this->db->join('cities', 'cities.id = erp_schools.city_id', 'left');
				$this->db->where('erp_schools.id', $current_school_id);
				$this->db->where('erp_schools.vendor_id', $this->current_vendor['id']);
				$current_school = $this->db->get()->row_array();
				if (empty($current_school)) {
					$this->db->select('erp_school_branches.id, erp_school_branches.branch_name as school_name, erp_school_branches.state_id, erp_school_branches.city_id, states.name as state_name, cities.name as city_name, "branch" as type, erp_schools.school_name as parent_school_name');
					$this->db->from('erp_school_branches');
					$this->db->join('erp_schools', 'erp_schools.id = erp_school_branches.school_id', 'left');
					$this->db->join('states', 'states.id = erp_school_branches.state_id', 'left');
					$this->db->join('cities', 'cities.id = erp_school_branches.city_id', 'left');
					$this->db->where('erp_school_branches.id', $current_school_id);
					$this->db->where('erp_school_branches.vendor_id', $this->current_vendor['id']);
					$current_school = $this->db->get()->row_array();
				}
				if (!empty($current_school)) {
					array_unshift($all_schools, $current_school);
				}
			}
		}
		
		$data['schools'] = $all_schools;
		
		// Get boards for dropdown
		$data['boards'] = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);
		
		// Get grades for dropdown
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['grades'] = $this->db->get('erp_textbook_grades')->result_array();

		// Keep currently assigned grade visible even if inactive
		$current_grade_id = isset($bookset['grade_id']) ? (int)$bookset['grade_id'] : 0;
		if ($current_grade_id > 0) {
			$has_current_grade = false;
			foreach ($data['grades'] as $grade_row) {
				if ((int)$grade_row['id'] === $current_grade_id) {
					$has_current_grade = true;
					break;
				}
			}
			if (!$has_current_grade) {
				$current_grade = $this->db->get_where('erp_textbook_grades', array(
					'id' => $current_grade_id,
					'vendor_id' => $this->current_vendor['id']
				))->row_array();
				if (!empty($current_grade)) {
					array_unshift($data['grades'], $current_grade);
				}
			}
		}
		
		$data['bookset'] = $bookset;
		$data['existing_packages'] = $packages_with_products;
		$data['has_products'] = $has_products;
		$data['error_message'] = $error_message;
		$data['title'] = 'Edit Bookset';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url('dashboard')),
			array('label' => 'Products', 'url' => 'products/bookset?tab=' . $redirect_tab),
			array('label' => 'Books', 'url' => 'products/bookset?tab=' . $redirect_tab),
			array('label' => 'Booksets', 'url' => base_url('products/bookset?tab=' . $redirect_tab)),
			array('label' => 'Edit Bookset', 'active' => true)
		);
		
		// Load appropriate view based on bookset type
		if ($has_products)
		{
			// Main categories: Textbook, Notebook, and Stationery
			$data['types'] = array(
				array('id' => 'textbook', 'name' => 'Textbook', 'category' => 'textbook'),
				array('id' => 'notebook', 'name' => 'Notebook', 'category' => 'notebook'),
				array('id' => 'stationery', 'name' => 'Stationery', 'category' => 'stationery')
			);
			$data['content'] = $this->load->view('vendor/products/books/bookset/edit', $data, TRUE);
		}
		else
		{
			$data['content'] = $this->load->view('vendor/products/books/bookset/edit_without_products', $data, TRUE);
		}
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Duplicate an existing bookset (with or without products).
	 * School + Board + Grade must be unique within the same has_products type.
	 */
	public function bookset_duplicate($bookset_id = NULL)
	{
		if (!$bookset_id)
		{
			$this->session->set_flashdata('error', 'Invalid bookset ID.');
			redirect(base_url('products/bookset?tab=with_product'));
			return;
		}

		$this->load->library('form_validation');
		$this->load->model('School_board_model');
		$this->ensure_bookset_show_products_column();

		$this->db->where('id', $bookset_id);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$source_bookset = $this->db->get('erp_booksets')->row_array();

		if (!$source_bookset)
		{
			$this->session->set_flashdata('error', 'Bookset not found.');
			redirect(base_url('products/bookset?tab=with_product'));
			return;
		}

		$has_products = isset($source_bookset['has_products']) && (int)$source_bookset['has_products'] === 1;
		$redirect_tab = $has_products ? 'with_product' : 'without_product';
		$has_products_flag = $has_products ? 1 : 0;
		$error_message = '';

		if ($this->input->method() == 'post')
		{
			$packages_data_json = $this->input->post('packages_data');
			$packages_data = json_decode($packages_data_json, TRUE);

			$has_mandatory_optional = FALSE;
			if (!empty($packages_data) && is_array($packages_data))
			{
				foreach ($packages_data as $pkg)
				{
					if (isset($pkg['is_it']) && $pkg['is_it'] == 'mandatory+optional')
					{
						$has_mandatory_optional = TRUE;
						break;
					}
				}
			}

			$this->form_validation->set_rules('school_id', 'School', 'required');
			$this->form_validation->set_rules('board_id', 'Board', 'required');
			$this->form_validation->set_rules('grade_id', 'Grade', 'required');
			$this->form_validation->set_rules('bookset_name', 'Bookset Name', 'required|trim|max_length[255]');

			if ($has_mandatory_optional)
			{
				$this->form_validation->set_rules('mandatory_packages', 'Mandatory Packages', 'required|numeric|greater_than[0]');
			}
			else
			{
				$_POST['mandatory_packages'] = 0;
				$this->form_validation->set_rules('mandatory_packages', 'Mandatory Packages', 'numeric');
			}

			$this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');
			$this->form_validation->set_rules('packages_data', 'Packages', 'required');

			if ($this->form_validation->run() == FALSE)
			{
				$error_message = validation_errors();
				$this->session->set_flashdata('error', $error_message);
			}
			elseif (empty($packages_data) || !is_array($packages_data))
			{
				$error_message = 'Please add at least one package.';
				$this->session->set_flashdata('error', $error_message);
			}
			elseif ($this->bookset_combination_exists(
				$this->input->post('school_id'),
				$this->input->post('board_id'),
				$this->input->post('grade_id'),
				$has_products_flag
			))
			{
				$error_message = $this->bookset_combination_error_message($has_products_flag);
				$this->session->set_flashdata('error', $error_message);
			}
			else
			{
				$validation_errors = array();
				if ($has_products)
				{
					foreach ($packages_data as $pkg_index => $pkg)
					{
						if (isset($pkg['products']) && is_array($pkg['products']) && count($pkg['products']) > 0)
						{
							foreach ($pkg['products'] as $product_index => $product)
							{
								if (!isset($product['discounted_mrp']) ||
									$product['discounted_mrp'] === '' ||
									$product['discounted_mrp'] === null ||
									!is_numeric($product['discounted_mrp']) ||
									floatval($product['discounted_mrp']) <= 0)
								{
									$validation_errors[] = 'Package ' . ($pkg_index + 1) . ', Product ' . ($product_index + 1) . ': Discounted MRP is required and must be greater than 0';
								}
							}
						}
					}
				}

				if (!empty($validation_errors))
				{
					$error_message = implode('<br>', $validation_errors);
					$this->session->set_flashdata('error', $error_message);
				}
				else
				{
					$this->db->trans_start();
					$this->ensure_bookset_note_column();

					$bookset_note = trim((string) $this->input->post('note', FALSE));
					$bookset_data = array(
						'vendor_id' => $this->current_vendor['id'],
						'school_id' => $this->input->post('school_id'),
						'board_id' => $this->input->post('board_id'),
						'grade_id' => $this->input->post('grade_id'),
						'bookset_name' => $this->sanitize_bookset_display_name($this->input->post('bookset_name', TRUE)) ?: NULL,
						'note' => $bookset_note !== '' ? $bookset_note : NULL,
						'has_products' => $has_products_flag,
						'mandatory_packages' => $this->input->post('mandatory_packages'),
						'total_packages' => count($packages_data),
						'status' => $this->input->post('status'),
						'created_at' => date('Y-m-d H:i:s'),
						'updated_at' => date('Y-m-d H:i:s')
					);
					if ($has_products) {
						$show_products_on_website = $this->bookset_show_products_on_website_value();
						if ($show_products_on_website !== null) {
							$bookset_data['show_products_on_website'] = $show_products_on_website;
						}
					}
					$bookset_data['slug'] = $this->generate_bookset_slug($bookset_data);
					if ($this->db->field_exists('accounting_period', 'erp_booksets')) {
						$bookset_data['accounting_period'] = $this->getActivePeriodKey();
					}

					$this->db->insert('erp_booksets', $bookset_data);
					$new_bookset_id = $this->db->insert_id();

					if ($new_bookset_id)
					{
						foreach ($packages_data as $pkg)
						{
							$pkg_mandatory = 0;
							$pkg_optional = 0;
							$pkg_mandatory_optional = 0;

							if ($pkg['is_it'] == 'mandatory')
							{
								$pkg_mandatory = 1;
							}
							elseif ($pkg['is_it'] == 'optional')
							{
								$pkg_optional = 1;
							}
							elseif ($pkg['is_it'] == 'mandatory+optional')
							{
								$pkg_mandatory_optional = 1;
							}

							$package_data = array(
								'vendor_id' => $this->current_vendor['id'],
								'bookset_id' => $new_bookset_id,
								'school_id' => $this->input->post('school_id'),
								'board_id' => $this->input->post('board_id'),
								'grade_id' => $this->input->post('grade_id'),
								'package_name' => $pkg['package_name'],
								'package_weight' => isset($pkg['weight']) ? $pkg['weight'] : 0,
								'note' => isset($pkg['note']) && !empty($pkg['note']) ? $pkg['note'] : NULL,
								'is_it' => $pkg['is_it'],
								'mandatory_count' => $pkg_mandatory,
								'optional_count' => $pkg_optional,
								'mandatory_optional_count' => $pkg_mandatory_optional,
								'status' => $this->input->post('status'),
								'with_product' => $has_products_flag,
								'category_id' => NULL,
								'created_at' => date('Y-m-d H:i:s'),
								'updated_at' => date('Y-m-d H:i:s')
							);

							if ($has_products)
							{
								$package_data['category'] = isset($pkg['category']) && !empty($pkg['category']) ? $pkg['category'] : NULL;
							}
							else
							{
								$package_data['package_price'] = isset($pkg['package_price']) ? $pkg['package_price'] : 0;
								$package_data['package_offer_price'] = isset($pkg['package_offer_price']) ? $pkg['package_offer_price'] : 0;
								$package_data['gst'] = isset($pkg['gst']) ? $pkg['gst'] : 0;
								$package_data['hsn'] = isset($pkg['hsn']) && $pkg['hsn'] !== '' ? $pkg['hsn'] : NULL;
								$package_data['category'] = NULL;
							}

							$this->db->insert('erp_bookset_packages', $package_data);
							$package_id = $this->db->insert_id();

							if ($has_products && $package_id && isset($pkg['products']) && is_array($pkg['products']) && count($pkg['products']) > 0)
							{
								foreach ($pkg['products'] as $product)
								{
									$ptype = isset($product['product_type']) ? $product['product_type'] : (isset($pkg['category']) ? $pkg['category'] : 'textbook');
									if (!in_array($ptype, array('textbook', 'notebook', 'stationery'), TRUE))
									{
										$ptype = 'textbook';
									}
									$product_data = array(
										'package_id' => $package_id,
										'product_type' => $ptype,
										'product_id' => isset($product['product_id']) ? $product['product_id'] : 0,
										'display_name' => isset($product['display_name']) && !empty($product['display_name']) ? $product['display_name'] : (isset($product['product_name']) ? $product['product_name'] : $pkg['package_name']),
										'quantity' => isset($product['quantity']) && $product['quantity'] > 0 ? $product['quantity'] : 1,
										'discounted_mrp' => isset($product['discounted_mrp']) ? $product['discounted_mrp'] : 0,
										'is_it' => isset($pkg['is_it']) ? $pkg['is_it'] : 'mandatory',
										'weight' => isset($product['packaging_weight']) ? $product['packaging_weight'] : 0,
										'note' => isset($pkg['note']) && !empty($pkg['note']) ? $pkg['note'] : NULL,
										'status' => 'active',
										'created_at' => date('Y-m-d H:i:s'),
										'updated_at' => date('Y-m-d H:i:s')
									);
									$this->db->insert('erp_bookset_package_products', $product_data);
								}
							}
						}

						$this->db->trans_complete();

						if ($this->db->trans_status() === FALSE)
						{
							$this->session->set_flashdata('error', 'Failed to duplicate bookset. Please try again.');
						}
						else
						{
							$this->session->set_flashdata('success', 'Bookset duplicated successfully.');
							redirect(base_url('products/bookset?tab=' . $redirect_tab));
							return;
						}
					}
					else
					{
						$this->db->trans_complete();
						$this->session->set_flashdata('error', 'Failed to duplicate bookset. Please try again.');
					}
				}
			}

			// Keep submitted values on validation/uniqueness failure
			$source_bookset['school_id'] = $this->input->post('school_id');
			$source_bookset['board_id'] = $this->input->post('board_id');
			$source_bookset['grade_id'] = $this->input->post('grade_id');
			$source_bookset['bookset_name'] = $this->input->post('bookset_name', TRUE);
			$source_bookset['mandatory_packages'] = $this->input->post('mandatory_packages');
			$source_bookset['status'] = $this->input->post('status');
			$source_bookset['note'] = $this->input->post('note', FALSE);
		}

		$packages_with_products = $this->format_bookset_packages_for_form($bookset_id, $has_products);
		if ($this->input->method() == 'post' && !empty($this->input->post('packages_data')))
		{
			$posted_packages = json_decode($this->input->post('packages_data'), TRUE);
			if (is_array($posted_packages) && !empty($posted_packages))
			{
				$packages_with_products = $posted_packages;
			}
		}

		// Schools / branches dropdown
		$this->db->select('erp_schools.id, erp_schools.school_name, erp_schools.state_id, erp_schools.city_id, states.name as state_name, cities.name as city_name, "school" as type');
		$this->db->from('erp_schools');
		$this->db->join('states', 'states.id = erp_schools.state_id', 'left');
		$this->db->join('cities', 'cities.id = erp_schools.city_id', 'left');
		$this->db->where('erp_schools.vendor_id', $this->current_vendor['id']);
		$this->db->where('erp_schools.status', 'active');
		$schools = $this->db->get()->result_array();

		$this->load->model('Branch_model');
		$this->db->select('erp_school_branches.id, erp_school_branches.branch_name as school_name, erp_school_branches.state_id, erp_school_branches.city_id, states.name as state_name, cities.name as city_name, "branch" as type, erp_schools.school_name as parent_school_name');
		$this->db->from('erp_school_branches');
		$this->db->join('erp_schools', 'erp_schools.id = erp_school_branches.school_id', 'left');
		$this->db->join('states', 'states.id = erp_school_branches.state_id', 'left');
		$this->db->join('cities', 'cities.id = erp_school_branches.city_id', 'left');
		$this->db->where('erp_school_branches.vendor_id', $this->current_vendor['id']);
		$this->db->where('erp_school_branches.status', 'active');
		$branches = $this->db->get()->result_array();

		$all_schools = array_merge($schools, $branches);
		usort($all_schools, function($a, $b) {
			$a_name = (!empty($a['type']) && $a['type'] == 'branch' && !empty($a['parent_school_name']))
				? $a['parent_school_name']
				: $a['school_name'];
			$b_name = (!empty($b['type']) && $b['type'] == 'branch' && !empty($b['parent_school_name']))
				? $b['parent_school_name']
				: $b['school_name'];
			return strcasecmp($a_name, $b_name);
		});

		$data['schools'] = $all_schools;
		$data['boards'] = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);

		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['grades'] = $this->db->get('erp_textbook_grades')->result_array();

		$data['bookset'] = $source_bookset;
		$data['existing_packages'] = $packages_with_products;
		$data['has_products'] = $has_products;
		$data['is_duplicate'] = true;
		$data['error_message'] = $error_message;
		$data['title'] = 'Duplicate Bookset';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url('dashboard')),
			array('label' => 'Products', 'url' => 'products/bookset?tab=' . $redirect_tab),
			array('label' => 'Books', 'url' => 'products/bookset?tab=' . $redirect_tab),
			array('label' => 'Booksets', 'url' => base_url('products/bookset?tab=' . $redirect_tab)),
			array('label' => 'Duplicate Bookset', 'active' => true)
		);

		if ($has_products)
		{
			$data['types'] = array(
				array('id' => 'textbook', 'name' => 'Textbook', 'category' => 'textbook'),
				array('id' => 'notebook', 'name' => 'Notebook', 'category' => 'notebook'),
				array('id' => 'stationery', 'name' => 'Stationery', 'category' => 'stationery')
			);
			$data['content'] = $this->load->view('vendor/products/books/bookset/edit', $data, TRUE);
		}
		else
		{
			$data['content'] = $this->load->view('vendor/products/books/bookset/edit_without_products', $data, TRUE);
		}

		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Bookset Delete
	 */
	public function bookset_delete($bookset_id = NULL)
	{
		$this->load->helper('common');
		$vendor_domain = $this->getVendorDomainForUrl();

		if (!$bookset_id)
		{
			$this->session->set_flashdata('error', 'Invalid bookset ID.');
			redirect(vendor_base_url('products/bookset?tab=with_product', $vendor_domain));
			return;
		}
		
		// Get bookset data to check if it exists
		$this->db->where('id', $bookset_id);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$bookset = $this->db->get('erp_booksets')->row_array();
		
		if (!$bookset)
		{
			$this->session->set_flashdata('error', 'Bookset not found.');
			redirect(vendor_base_url('products/bookset?tab=with_product', $vendor_domain));
			return;
		}
		
		if (catalog_row_deleted($bookset))
		{
			$this->session->set_flashdata('error', 'Bookset not found.');
			redirect(vendor_base_url('products/bookset?tab=with_product', $vendor_domain));
			return;
		}

		// Keep packages and products so existing orders can still resolve this bookset.
		$this->db->trans_start();
		catalog_mark_deleted('erp_booksets', $bookset_id, $this->current_vendor['id']);
		$this->db->trans_complete();
		
		if ($this->db->trans_status() === FALSE)
		{
			$this->session->set_flashdata('error', 'Failed to delete bookset. Please try again.');
		}
		else
		{
			$this->session->set_flashdata('success', 'Bookset deleted successfully.');
		}
		
		$tab = (isset($bookset['has_products']) && $bookset['has_products'] == 1) ? 'with_product' : 'without_product';
		redirect(vendor_base_url('products/bookset?tab=' . $tab, $vendor_domain));
	}
	
	/**
	 * Notebook Add
	 */
	public function notebook_add()
	{
		$this->load->library('form_validation');
		
		// Load data from database
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['types'] = $this->db->get('erp_textbook_types')->result_array();
		
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['brands'] = $this->db->get('erp_textbook_publishers')->result_array();
		
		if ($this->input->method() == 'post')
		{
			// Form validation rules
			$this->form_validation->set_rules('brand_id', 'Brand', 'required');
			$this->form_validation->set_rules('product_name', 'Product Name', 'required');
			$this->form_validation->set_rules('min_quantity', 'Min Quantity', 'required|numeric');
			$this->form_validation->set_rules('product_description', 'Product Description', 'required');
			$this->form_validation->set_rules('gst_percentage', 'GST (%)', 'required|numeric');
			$this->form_validation->set_rules('mrp', 'MRP', 'required|numeric');
			$this->form_validation->set_rules('selling_price', 'Selling Price', 'required|numeric');
			// Notebook type is now implicit from the URL; no explicit types[] field required
			
			if ($this->form_validation->run() == FALSE)
			{
				// Validation failed, reload form with errors
			}
			else
			{
				// Get form data
				$notebook_data = array(
					'vendor_id' => $this->current_vendor['id'],
					'brand_id' => $this->input->post('brand_id'),
					'product_name' => $this->input->post('product_name'),
					'isbn' => $this->input->post('isbn') ? $this->input->post('isbn') : NULL,
					'size' => $this->input->post('size') ? $this->input->post('size') : NULL,
					'binding_type' => $this->input->post('binding_type') ? $this->input->post('binding_type') : NULL,
					'no_of_pages' => $this->input->post('no_of_pages') ? $this->input->post('no_of_pages') : NULL,
					'min_quantity' => $this->input->post('min_quantity') ? $this->input->post('min_quantity') : 1,
					'days_to_exchange' => $this->input->post('days_to_exchange') ? $this->input->post('days_to_exchange') : NULL,
					'pointers' => $this->input->post('pointers') ? $this->input->post('pointers') : NULL,
					'product_description' => $this->input->post('product_description'),
					'packaging_length' => $this->input->post('packaging_length') ? $this->input->post('packaging_length') : NULL,
					'packaging_width' => $this->input->post('packaging_width') ? $this->input->post('packaging_width') : NULL,
					'packaging_height' => $this->input->post('packaging_height') ? $this->input->post('packaging_height') : NULL,
					'packaging_weight' => $this->input->post('packaging_weight') ? $this->input->post('packaging_weight') : NULL,
					'gst_percentage' => $this->input->post('gst_percentage') ? $this->input->post('gst_percentage') : 0,
					'hsn' => $this->input->post('hsn') ? $this->input->post('hsn') : NULL,
					'product_code' => $this->input->post('product_code') ? $this->input->post('product_code') : NULL,
					'sku' => $this->input->post('sku') ? $this->input->post('sku') : NULL,
					'mrp' => $this->input->post('mrp'),
					'selling_price' => $this->input->post('selling_price'),
					'cost_price' => $this->parseCostPricePost(),
					'meta_title' => $this->input->post('meta_title') ? $this->input->post('meta_title') : NULL,
					'meta_keywords' => $this->input->post('meta_keywords') ? $this->input->post('meta_keywords') : NULL,
					'meta_description' => $this->input->post('meta_description') ? $this->input->post('meta_description') : NULL,
					'is_individual' => $this->input->post('is_individual') ? 1 : 0,
					'is_set' => $this->input->post('is_set') ? 1 : 0,
					'status' => 'active',
					'created_at' => date('Y-m-d H:i:s'),
					'updated_at' => date('Y-m-d H:i:s')
				);
				if ($this->db->field_exists('show_on_website', 'erp_notebooks') && $this->input->post('show_on_website') !== NULL)
				{
					$notebook_data['show_on_website'] = ((string) $this->input->post('show_on_website') === '1') ? 1 : 0;
				}
				
				// Insert notebook into legacy table
				$this->Product_model->ensure_cost_price_columns();
				$this->db->insert('erp_notebooks', $notebook_data);
				$notebook_id = $this->db->insert_id();
				
				if ($notebook_id)
				{
					$this->upsertUnifiedLegacyProduct(
						'erp_notebooks',
						$notebook_id,
						$this->notebookUnifiedProductPayload($notebook_data, $notebook_id)
					);
					
					// Handle images upload
					$this->handleNotebookImageUploads($notebook_id);
					
					// Handle type mappings
					$types = $this->input->post('types');
					if (!empty($types) && is_array($types))
					{
						foreach ($types as $type_id)
						{
							$this->db->insert('erp_notebook_type_mapping', array(
								'notebook_id' => $notebook_id,
								'type_id' => $type_id
							));
						}
					}

					$this->Product_model->sync_product_maps_from_legacy(
						'erp_notebooks',
						$notebook_id,
						$this->current_vendor['id']
					);
					
					$this->session->set_flashdata('success', 'Notebook created successfully.');
					redirect(base_url('products/notebooks'));
				}
				else
				{
					$this->session->set_flashdata('error', 'Failed to create notebook.');
				}
			}
		}
		
		$data['title'] = 'Add New Notebook';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Notebooks', 'url' => base_url($this->config->item('base_url') . '/products/notebooks')),
			array('label' => 'Add New', 'active' => true)
		);
		
		// Load content view
		$data['purchase_vendors'] = $this->purchaseVendorOptions();
		$data['purchase_vendor_id'] = 0;
		$data['content'] = $this->load->view('vendor/products/books/notebooks/add', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Notebook Edit
	 */
	public function notebook_edit($id = NULL)
	{
		if (empty($id))
		{
			show_404();
		}
		
		$this->load->library('form_validation');
		
		// Get notebook from legacy table
		$this->db->where('id', $id);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$notebook = $this->db->get('erp_notebooks')->row_array();
		
		if (!$notebook || catalog_row_deleted($notebook))
		{
			show_404();
		}
		
		// Load data from database
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['types'] = $this->db->get('erp_textbook_types')->result_array();
		
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['brands'] = $this->db->get('erp_textbook_publishers')->result_array();
		
		// Get notebook images
		$this->db->where('notebook_id', $id);
		$this->db->order_by('image_order', 'ASC');
		$data['notebook_images'] = $this->db->get('erp_notebook_images')->result_array();
		
		// Notebook types (legacy) are no longer edited; keep existing mappings but do not expose UI
		
		if ($this->input->method() == 'post')
		{
			// Form validation rules
			$this->form_validation->set_rules('brand_id', 'Brand', 'required');
			$this->form_validation->set_rules('product_name', 'Product Name', 'required');
			$this->form_validation->set_rules('min_quantity', 'Min Quantity', 'required|numeric');
			$this->form_validation->set_rules('product_description', 'Product Description', 'required');
			$this->form_validation->set_rules('gst_percentage', 'GST (%)', 'required|numeric');
			$this->form_validation->set_rules('mrp', 'MRP', 'required|numeric');
			$this->form_validation->set_rules('selling_price', 'Selling Price', 'required');
			
			if ($this->form_validation->run() == FALSE)
			{
				// Validation failed, reload form with errors
			}
			else
			{
				// Get form data
				$notebook_data = array(
					'brand_id' => $this->input->post('brand_id'),
					'product_name' => $this->input->post('product_name'),
					'isbn' => $this->input->post('isbn') ? $this->input->post('isbn') : NULL,
					'size' => $this->input->post('size') ? $this->input->post('size') : NULL,
					'binding_type' => $this->input->post('binding_type') ? $this->input->post('binding_type') : NULL,
					'no_of_pages' => $this->input->post('no_of_pages') ? $this->input->post('no_of_pages') : NULL,
					'min_quantity' => $this->input->post('min_quantity') ? $this->input->post('min_quantity') : 1,
					'days_to_exchange' => $this->input->post('days_to_exchange') ? $this->input->post('days_to_exchange') : NULL,
					'pointers' => $this->input->post('pointers') ? $this->input->post('pointers') : NULL,
					'product_description' => $this->input->post('product_description'),
					'packaging_length' => $this->input->post('packaging_length') ? $this->input->post('packaging_length') : NULL,
					'packaging_width' => $this->input->post('packaging_width') ? $this->input->post('packaging_width') : NULL,
					'packaging_height' => $this->input->post('packaging_height') ? $this->input->post('packaging_height') : NULL,
					'packaging_weight' => $this->input->post('packaging_weight') ? $this->input->post('packaging_weight') : NULL,
					'gst_percentage' => $this->input->post('gst_percentage') ? $this->input->post('gst_percentage') : 0,
					'hsn' => $this->input->post('hsn') ? $this->input->post('hsn') : NULL,
					'product_code' => $this->input->post('product_code') ? $this->input->post('product_code') : NULL,
					'sku' => $this->input->post('sku') ? $this->input->post('sku') : NULL,
					'mrp' => $this->input->post('mrp'),
					'selling_price' => $this->input->post('selling_price'),
					'cost_price' => $this->parseCostPricePost(),
					'meta_title' => $this->input->post('meta_title') ? $this->input->post('meta_title') : NULL,
					'meta_keywords' => $this->input->post('meta_keywords') ? $this->input->post('meta_keywords') : NULL,
					'meta_description' => $this->input->post('meta_description') ? $this->input->post('meta_description') : NULL,
					'is_individual' => $this->input->post('is_individual') ? 1 : 0,
					'is_set' => $this->input->post('is_set') ? 1 : 0,
					'status' => $this->input->post('status') ? $this->input->post('status') : 'active',
					'updated_at' => date('Y-m-d H:i:s')
				);
				if ($this->db->field_exists('show_on_website', 'erp_notebooks') && $this->input->post('show_on_website') !== NULL)
				{
					$notebook_data['show_on_website'] = ((string) $this->input->post('show_on_website') === '1') ? 1 : 0;
				}
				
				// Update notebook in legacy table
				$this->Product_model->ensure_cost_price_columns();
				$this->db->where('id', $id);
				$this->db->where('vendor_id', $this->current_vendor['id']);
				$this->db->update('erp_notebooks', $notebook_data);

				// Handle type mappings before unified sync
				if ($this->db->table_exists('erp_notebook_type_mapping'))
				{
					$this->db->where('notebook_id', $id)->delete('erp_notebook_type_mapping');
					$types = $this->input->post('types');
					if (!empty($types) && is_array($types))
					{
						foreach ($types as $type_id)
						{
							if (!empty($type_id))
							{
								$this->db->insert('erp_notebook_type_mapping', array(
									'notebook_id' => $id,
									'type_id' => $type_id
								));
							}
						}
					}
				}

				$fresh_notebook = $this->db->where('id', $id)->where('vendor_id', $this->current_vendor['id'])->get('erp_notebooks')->row_array();
				if ($fresh_notebook)
				{
					$this->upsertUnifiedLegacyProduct(
						'erp_notebooks',
						$id,
						$this->notebookUnifiedProductPayload($fresh_notebook, $id)
					);
				}
				
				// Handle images upload
				$this->handleNotebookImageUploads($id);
				
				// Handle existing image updates (order, main image, deletions)
				$this->handleNotebookImageUpdates($id);
				
				$this->session->set_flashdata('success', 'Notebook updated successfully.');
				redirect(base_url('products/notebooks'));
			}
		}
		
		$data['notebook'] = $notebook;
		$data['title'] = 'Edit Notebook';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
			array('label' => 'Notebooks', 'url' => base_url($this->config->item('base_url') . '/products/notebooks')),
			array('label' => 'Edit', 'active' => true)
		);
		
		// Load content view
		$data['purchase_vendors'] = $this->purchaseVendorOptions();
		$data['purchase_vendor_id'] = $this->legacyProductPurchaseVendorId('erp_notebooks', (int) $id);
		$data['content'] = $this->load->view('vendor/products/books/notebooks/edit', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Notebook Delete
	 */
	/**
	 * Duplicate notebook product (unique slug only).
	 */
	public function notebook_duplicate()
	{
		$this->load->helper('common');
		$source_id = (int) $this->input->post('notebook_id');
		if ($source_id <= 0)
		{
			$this->session->set_flashdata('error', 'Invalid notebook selected for duplication.');
			redirect(base_url('products/notebooks'));
			return;
		}

		$source = $this->db->where('id', $source_id)->where('vendor_id', $this->current_vendor['id'])->get('erp_notebooks')->row_array();
		if (!$source)
		{
			$this->session->set_flashdata('error', 'Notebook not found.');
			redirect(base_url('products/notebooks'));
			return;
		}

		$this->config->load('upload');
		$uploadCfg = $this->config->item('notebook_upload');
		$vendor_folder = get_vendor_domain_folder();

		$this->db->trans_begin();
		$new_data = $source;
		unset($new_data['id']);
		$new_data['product_name'] = trim((string) $source['product_name']) . ' copy';
		$new_data['created_at'] = date('Y-m-d H:i:s');
		$new_data['updated_at'] = date('Y-m-d H:i:s');
		if ($this->db->field_exists('slug', 'erp_notebooks'))
		{
			$new_data['slug'] = slugify($new_data['product_name']) . '-tmp-' . time();
		}

		$this->Product_model->ensure_cost_price_columns();
		$this->db->insert('erp_notebooks', $new_data);
		$new_id = (int) $this->db->insert_id();
		if ($new_id <= 0)
		{
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Failed to duplicate notebook.');
			redirect(base_url('products/notebooks'));
			return;
		}

		if ($this->db->field_exists('slug', 'erp_notebooks'))
		{
			$this->db->where('id', $new_id)->update('erp_notebooks', array('slug' => slugify($new_data['product_name']) . '-' . $new_id));
		}

		if ($this->db->table_exists('erp_notebook_type_mapping'))
		{
			$type_rows = $this->db->where('notebook_id', $source_id)->get('erp_notebook_type_mapping')->result_array();
			foreach ($type_rows as $row)
			{
				unset($row['id']);
				$row['notebook_id'] = $new_id;
				$this->db->insert('erp_notebook_type_mapping', $row);
			}
		}

		$this->upsertUnifiedLegacyProduct(
			'erp_notebooks',
			$new_id,
			$this->notebookUnifiedProductPayload($new_data, $new_id)
		);

		$images = $this->db->where('notebook_id', $source_id)->order_by('image_order', 'ASC')->get('erp_notebook_images')->result_array();
		foreach ($images as $img)
		{
			$cloned = $this->clone_catalog_image_path($img['image_path'], 'notebook_' . $new_id, $uploadCfg, $vendor_folder);
			if ($cloned === FALSE)
			{
				$this->db->trans_rollback();
				$this->session->set_flashdata('error', 'Failed to duplicate notebook image(s).');
				redirect(base_url('products/notebooks'));
				return;
			}
			$image_data = array(
				'notebook_id' => $new_id,
				'image_path' => $cloned,
				'image_order' => isset($img['image_order']) ? (int) $img['image_order'] : 0,
				'created_at' => date('Y-m-d H:i:s'),
			);
			if ($this->db->field_exists('is_main', 'erp_notebook_images'))
			{
				$image_data['is_main'] = !empty($img['is_main']) ? 1 : 0;
			}
			$this->db->insert('erp_notebook_images', $image_data);
			$legacy_image_id = (int) $this->db->insert_id();
			if ($legacy_image_id > 0)
			{
				$this->Product_model->sync_legacy_image(
					$this->current_vendor['id'],
					'erp_notebooks',
					$new_id,
					'erp_notebook_images',
					$legacy_image_id,
					$cloned,
					!empty($img['is_main']) ? 1 : 0,
					isset($img['image_order']) ? (int) $img['image_order'] : 0
				);
			}
		}

		if ($this->db->trans_status() === FALSE)
		{
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Failed to duplicate notebook.');
			redirect(base_url('products/notebooks'));
			return;
		}

		$this->db->trans_commit();
		$this->session->set_flashdata('success', 'Notebook duplicated successfully.');
		redirect(base_url('products/notebooks/edit/' . $new_id));
	}

	public function notebook_delete($id = NULL)
	{
		if (empty($id))
		{
			show_404();
		}
		
		// Get notebook from legacy table
		$this->db->where('id', $id);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$notebook = $this->db->get('erp_notebooks')->row_array();
		
		if (!$notebook || catalog_row_deleted($notebook))
		{
			show_404();
		}

		$this->load->helper('common');
		$this->db->trans_start();
		catalog_soft_delete_legacy('erp_notebooks', $id, $this->current_vendor['id']);
		$this->db->trans_complete();
		
		if ($this->db->trans_status() === FALSE)
		{
			$this->session->set_flashdata('error', 'Failed to delete notebook. Please try again.');
		}
		else
		{
			$this->session->set_flashdata('success', 'Notebook deleted successfully.');
		}
		
		redirect(base_url('products/notebooks'));
	}
	
	
	/**
	 * Handle Notebook Image Uploads (EXACT like Uniforms)
	 */
	protected function handleNotebookImageUploads($notebook_id)
	{
		if (!empty($_FILES['images']['name'][0]))
		{
			// Load upload config
			$this->config->load('upload');
			$uploadCfg = $this->config->item('notebook_upload');

			$this->load->helper('common');
			$vendor_folder = get_vendor_domain_folder();
			$date_folder   = date('Y_m_d');

			// Build upload path (same pattern as uniform)
			$upload_path = rtrim($uploadCfg['root_path'], '/')
						. '/'
						. $vendor_folder . '/'
						. $uploadCfg['relative_dir']
						. $date_folder
						. '/';

			if (!is_dir($upload_path)) {
				mkdir($upload_path, 0755, true);
			}

			$files = $_FILES['images'];

			// SAME ordering logic as uniform
			$image_order_json  = $this->input->post('image_order');
			$image_order       = json_decode($image_order_json, TRUE);
			$main_image_index  = (int)$this->input->post('main_image_index');

			$this->db->select_max('image_order');
			$this->db->where('notebook_id', $notebook_id);
			$max_order_result = $this->db->get('erp_notebook_images')->row_array();

			$start_order = $max_order_result['image_order'] !== NULL
							? ($max_order_result['image_order'] + 1)
							: 0;

			if (!is_array($image_order)) {
				$image_order = [];
				for ($i = 0; $i < count($files['name']); $i++) {
					$image_order[] = $i;
				}
			}

			$this->load->library('upload');

			$upload_errors = [];
			$uploaded_count = 0;
			$uploaded_image_ids = [];

			foreach ($image_order as $order => $original_index)
			{
				if (isset($files['name'][$original_index]) && $files['error'][$original_index] == 0)
				{
					$file_ext = strtolower(pathinfo($files['name'][$original_index], PATHINFO_EXTENSION));

					if (!in_array($file_ext, $uploadCfg['allowed_types'], true)) {
						$upload_errors[] = $files['name'][$original_index] . ': Invalid file type';
						continue;
					}

					$_FILES['image']['name']     = $files['name'][$original_index];
					$_FILES['image']['type']     = $files['type'][$original_index];
					$_FILES['image']['tmp_name'] = $files['tmp_name'][$original_index];
					$_FILES['image']['error']    = $files['error'][$original_index];
					$_FILES['image']['size']     = $files['size'][$original_index];

					$config['upload_path']   = $upload_path;
					$config['allowed_types'] = implode('|', $uploadCfg['allowed_types']);
					$config['max_size']      = $uploadCfg['max_size'];
					$config['file_name']     = 'notebook_' . $notebook_id . '_' . uniqid() . '_' . $original_index;
					$config['overwrite']     = FALSE;

					$this->upload->initialize($config);

					if ($this->upload->do_upload('image'))
					{
						$upload_data = $this->upload->data();
						$final_order = $start_order + $uploaded_count;

						$this->db->insert('erp_notebook_images', [
							'notebook_id' => $notebook_id,
							'image_path' => 'uploads/notebooks/images/' . $date_folder . '/' . $upload_data['file_name'],
							'image_order' => $final_order,
							'is_main'     => ($start_order == 0 && $order == $main_image_index) ? 1 : 0,
							'created_at'  => date('Y-m-d H:i:s')
						]);

						if ($this->db->affected_rows()) {
							$legacy_image_id = $this->db->insert_id();
							$uploaded_image_ids[$order] = $legacy_image_id;
							$uploaded_count++;
							$image_path = 'uploads/notebooks/images/' . $date_folder . '/' . $upload_data['file_name'];
							$is_main = ($start_order == 0 && $order == $main_image_index) ? 1 : 0;
							$this->Product_model->sync_legacy_image(
								$this->current_vendor['id'],
								'erp_notebooks',
								$notebook_id,
								'erp_notebook_images',
								$legacy_image_id,
								$image_path,
								$is_main,
								$final_order
							);
						}
					}
					else
					{
						$error = $this->upload->display_errors('', '');
						$upload_errors[] = $files['name'][$original_index] . ': ' . $error;
						log_message('error', 'Notebook image upload failed: ' . $error);
					}
				}
			}

			// Ensure single main image (same as uniform)
			if ($start_order === 0 && isset($uploaded_image_ids[$main_image_index]))
			{
				$this->db->where('notebook_id', $notebook_id)
						->update('erp_notebook_images', ['is_main' => 0]);

				$this->db->where('id', $uploaded_image_ids[$main_image_index])
						->update('erp_notebook_images', ['is_main' => 1]);

			$this->Product_model->set_main_image_by_legacy(
				$this->current_vendor['id'],
				'erp_notebooks',
				$notebook_id,
				'erp_notebook_images',
				$uploaded_image_ids[$main_image_index]
			);
		}

		$this->Product_model->sync_main_image_from_legacy(
			$this->current_vendor['id'],
			'erp_notebooks',
			$notebook_id,
			'erp_notebook_images',
			'notebook_id'
		);

			if (!empty($upload_errors)) {
				$this->session->set_flashdata(
					'error',
					'Some images failed to upload: ' . implode(', ', $upload_errors)
				);
			}
		}
	}

	
	/**
	 * Handle existing notebook image updates (order, main image, deletions)
	 */
	/**
	 * Handle existing notebook image updates (order, main image, deletions)
	 */
	protected function handleNotebookImageUpdates($notebook_id)
	{
		$image_order        = $this->input->post('image_order');
		$main_image_id      = $this->input->post('main_image_id');
		$deleted_image_ids  = $this->input->post('deleted_image_ids');

		$this->config->load('upload');
		$uploadCfg = $this->config->item('notebook_upload');

		$this->load->helper('common');
		$vendor_folder = get_vendor_domain_folder();

		/** ---------------- DELETE IMAGES ---------------- */
		if (!empty($deleted_image_ids))
		{
			$deleted_ids = array_filter(array_map('trim', explode(',', $deleted_image_ids)));

			if (!empty($deleted_ids))
			{
				$this->db->where('notebook_id', $notebook_id);
				$this->db->where_in('id', $deleted_ids);
				$images_to_delete = $this->db->get('erp_notebook_images')->result_array();

				foreach ($images_to_delete as $img)
				{
					$image_path = rtrim($uploadCfg['root_path'], '/') . '/' . ltrim($img['image_path'], '/');
					if (file_exists($image_path)) {
						@unlink($image_path);
					}
					
					// Delete from erp_product_images table (unified table)
					$this->Product_model->delete_image_by_legacy('erp_notebook_images', $img['id']);
				}

				$this->db->where('notebook_id', $notebook_id);
				$this->db->where_in('id', $deleted_ids);
				$this->db->delete('erp_notebook_images');
			}
		}

		/** ---------------- MAIN IMAGE ---------------- */
		if (!empty($main_image_id) && is_numeric($main_image_id))
		{
			$this->db->where('id', $main_image_id);
			$this->db->where('notebook_id', $notebook_id);

			if ($this->db->count_all_results('erp_notebook_images') == 1)
			{
				$this->db->where('notebook_id', $notebook_id)
						->update('erp_notebook_images', ['is_main' => 0]);

				$this->db->where('id', $main_image_id)
						->where('notebook_id', $notebook_id)
						->update('erp_notebook_images', ['is_main' => 1]);

				$this->Product_model->set_main_image_by_legacy(
					$this->current_vendor['id'],
					'erp_notebooks',
					$notebook_id,
					'erp_notebook_images',
					$main_image_id
				);
			}
		}

		/** ---------------- IMAGE ORDER ---------------- */
		if (!empty($image_order))
		{
			$image_ids = array_filter(array_map('trim', explode(',', $image_order)));

			foreach ($image_ids as $order => $image_id)
			{
				if (is_numeric($image_id))
				{
					$this->db->where('id', $image_id);
					$this->db->where('notebook_id', $notebook_id);
					if ($this->db->count_all_results('erp_notebook_images') == 1)
					{
						$this->db->where('id', $image_id)
								->update('erp_notebook_images', [
									'image_order' => $order
								]);
						$this->Product_model->update_legacy_image_sync('erp_notebook_images', $image_id, NULL, NULL, $order);
					}
				}
			}
		}

		$this->Product_model->sync_main_image_from_legacy(
			$this->current_vendor['id'],
			'erp_notebooks',
			$notebook_id,
			'erp_notebook_images',
			'notebook_id'
		);
	}

	protected function loadStationeryFormLookups()
	{
		$data = array();
		$vendor_id = $this->current_vendor['id'];
		
		$this->db->where('vendor_id', $vendor_id);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['categories'] = $this->db->get('erp_stationery_categories')->result_array();
		
		$this->db->where('vendor_id', $vendor_id);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['brands'] = $this->db->get('erp_stationery_brands')->result_array();
		
		$this->db->where('vendor_id', $vendor_id);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$data['colours'] = $this->db->get('erp_stationery_colours')->result_array();
		
		return $data;
	}

	protected function stationeryDataFromPost($vendor_id, $is_create = TRUE)
	{
		$now = date('Y-m-d H:i:s');
		$gst_type = $this->input->post('gst_type');
		$status = $this->input->post('status');
		$data = array(
			'category_id' => (int) $this->input->post('category_id'),
			'brand_id' => (int) $this->input->post('brand_id'),
			'colour_id' => (int) $this->input->post('colour_id'),
			'product_name' => $this->input->post('product_name'),
			'isbn' => $this->input->post('isbn') ? $this->input->post('isbn') : NULL,
			'sku' => $this->input->post('sku') ? $this->input->post('sku') : NULL,
			'product_code' => $this->input->post('product_code') ? $this->input->post('product_code') : NULL,
			'min_quantity' => $this->input->post('min_quantity') ? (int) $this->input->post('min_quantity') : 1,
			'days_to_exchange' => $this->input->post('days_to_exchange') ? (int) $this->input->post('days_to_exchange') : NULL,
			'pointers' => $this->input->post('pointers') ? $this->input->post('pointers') : NULL,
			'product_description' => $this->input->post('product_description'),
			'packaging_length' => $this->input->post('packaging_length') ? $this->input->post('packaging_length') : NULL,
			'packaging_width' => $this->input->post('packaging_width') ? $this->input->post('packaging_width') : NULL,
			'packaging_height' => $this->input->post('packaging_height') ? $this->input->post('packaging_height') : NULL,
			'packaging_weight' => $this->input->post('packaging_weight') ? $this->input->post('packaging_weight') : NULL,
			'gst_percentage' => $this->input->post('gst_percentage') ? $this->input->post('gst_percentage') : 0,
			'gst_type' => $gst_type ? $gst_type : NULL,
			'hsn' => $this->input->post('hsn') ? $this->input->post('hsn') : NULL,
			'mrp' => $this->input->post('mrp'),
			'selling_price' => $this->input->post('selling_price'),
			'cost_price' => $this->parseCostPricePost(),
			'meta_title' => $this->input->post('meta_title') ? $this->input->post('meta_title') : NULL,
			'meta_keywords' => $this->input->post('meta_keywords') ? $this->input->post('meta_keywords') : NULL,
			'meta_description' => $this->input->post('meta_description') ? $this->input->post('meta_description') : NULL,
			'is_individual' => $this->input->post('is_individual') ? 1 : 0,
			'is_set' => $this->input->post('is_set') ? 1 : 0,
			'status' => ($status === 'inactive') ? 'inactive' : 'active',
			'updated_at' => $now,
		);
		if ($this->db->field_exists('show_on_website', 'erp_stationery') && $this->input->post('show_on_website') !== NULL)
		{
			$data['show_on_website'] = ((string) $this->input->post('show_on_website') === '1') ? 1 : 0;
		}
		
		if ($is_create)
		{
			$data['vendor_id'] = (int) $vendor_id;
			$data['created_at'] = $now;
		}
		
		return $data;
	}

	protected function parseCostPricePost()
	{
		$raw = $this->input->post('cost_price');
		if ($raw === NULL || $raw === '') {
			return 0.00;
		}
		return round((float)$raw, 2);
	}

	public function validate_stationery_selling_price($selling_price)
	{
		$mrp = $this->input->post('mrp');

		if ($mrp !== NULL && $mrp !== '' && $selling_price !== NULL && $selling_price !== '' && (float) $selling_price > (float) $mrp)
		{
			$this->form_validation->set_message('validate_stationery_selling_price', 'Selling price must be less than or equal to MRP.');
			return FALSE;
		}

		return TRUE;
	}

	protected function ensurePurchaseSupplierColumns()
	{
		$this->load->model('Purchase_in_model');
		$this->Purchase_in_model->ensureSchoolRequirementSchema();
		$this->load->model('Product_model');
		$this->Product_model->ensure_unified_product_columns();
	}

	protected function purchaseVendorOptions()
	{
		$this->ensurePurchaseSupplierColumns();
		if (!$this->db->table_exists('erp_purchase_vendors')) {
			return array();
		}
		return $this->db->select('id, vendor_name')->from('erp_purchase_vendors')
			->where('vendor_id', (int) $this->current_vendor['id'])
			->where('status', 1)
			->order_by('vendor_name', 'ASC')
			->get()->result_array();
	}

	protected function legacyProductPurchaseVendorId($legacy_table, $legacy_id)
	{
		$legacy_id = (int) $legacy_id;
		if ($legacy_id <= 0 || !$this->db->table_exists('erp_products') || !$this->db->field_exists('purchase_vendor_id', 'erp_products')) {
			return 0;
		}
		$row = $this->db->select('purchase_vendor_id')->from('erp_products')
			->where('vendor_id', (int) $this->current_vendor['id'])
			->where('legacy_table', $legacy_table)
			->where('legacy_id', $legacy_id)
			->limit(1)->get()->row_array();
		return $row ? (int) $row['purchase_vendor_id'] : 0;
	}

	protected function appendPostedPurchaseVendor(array $payload)
	{
		if ($this->input->post('purchase_vendor_id') === NULL) {
			return $payload;
		}
		$id = (int) $this->input->post('purchase_vendor_id');
		$payload['purchase_vendor_id'] = $id > 0 ? $id : NULL;
		return $payload;
	}

	protected function savePublisherPurchaseVendor($publisher_id)
	{
		$publisher_id = (int) $publisher_id;
		if ($publisher_id <= 0 || $this->input->post('publisher_purchase_vendor_id') === NULL) {
			return;
		}
		$this->ensurePurchaseSupplierColumns();
		if (!$this->db->field_exists('purchase_vendor_id', 'erp_textbook_publishers')) {
			return;
		}
		$vendor_id = (int) $this->input->post('publisher_purchase_vendor_id');
		$this->db->where('id', $publisher_id);
		$this->db->where('vendor_id', (int) $this->current_vendor['id']);
		$this->db->update('erp_textbook_publishers', array(
			'purchase_vendor_id' => $vendor_id > 0 ? $vendor_id : NULL,
			'updated_at' => date('Y-m-d H:i:s'),
		));
	}

	protected function stationeryUnifiedProductPayload(array $stationery_data, $stationery_id)
	{
		$show = isset($stationery_data['show_on_website']) ? (int) $stationery_data['show_on_website'] : 1;
		$payload = array(
			'vendor_id' => (int) $this->current_vendor['id'],
			'category_id' => isset($stationery_data['category_id']) ? $stationery_data['category_id'] : NULL,
			'type' => 'stationery',
			'product_name' => $stationery_data['product_name'],
			'description' => $stationery_data['product_description'],
			'status' => $this->Product_model->normalize_product_status(isset($stationery_data['status']) ? $stationery_data['status'] : 'active'),
			'brand_id' => isset($stationery_data['brand_id']) ? $stationery_data['brand_id'] : NULL,
			'color_id' => isset($stationery_data['colour_id']) ? $stationery_data['colour_id'] : (isset($stationery_data['color_id']) ? $stationery_data['color_id'] : NULL),
			'discount' => 0,
			'discount_amount' => 0,
			'selling_price' => $stationery_data['selling_price'],
			'product_mrp' => $stationery_data['mrp'],
			'cost_price' => isset($stationery_data['cost_price']) ? $stationery_data['cost_price'] : 0,
			'gst' => $stationery_data['gst_percentage'],
			'gst_type' => isset($stationery_data['gst_type']) ? $stationery_data['gst_type'] : NULL,
			'isbn' => $stationery_data['isbn'],
			'hsn' => $stationery_data['hsn'],
			'sku' => $stationery_data['sku'],
			'product_code' => $stationery_data['product_code'],
			'pointers' => $stationery_data['pointers'],
			'quantity' => 0,
			'length' => $stationery_data['packaging_length'],
			'width' => $stationery_data['packaging_width'],
			'height' => $stationery_data['packaging_height'],
			'weight' => $stationery_data['packaging_weight'],
			'meta_title' => $stationery_data['meta_title'],
			'meta_keyword' => $stationery_data['meta_keywords'],
			'meta_description' => $stationery_data['meta_description'],
			'min_quantity' => $stationery_data['min_quantity'],
			'days_to_exchange' => isset($stationery_data['days_to_exchange']) ? $stationery_data['days_to_exchange'] : NULL,
			'is_individual' => !empty($stationery_data['is_individual']) ? 1 : 0,
			'is_set' => !empty($stationery_data['is_set']) ? 1 : 0,
			'show_on_website' => $show,
			'legacy_table' => 'erp_stationery',
			'legacy_id' => (int) $stationery_id,
		);
		return $this->appendPostedPurchaseVendor($payload);
	}

	protected function textbookUnifiedProductPayload(array $textbook_data, $textbook_id)
	{
		$show = isset($textbook_data['show_on_website']) ? (int) $textbook_data['show_on_website'] : 1;
		$payload = array(
			'vendor_id' => (int) $this->current_vendor['id'],
			'category_id' => NULL,
			'type' => 'textbook',
			'slug' => NULL,
			'product_name' => $textbook_data['product_name'],
			'description' => isset($textbook_data['product_description']) ? $textbook_data['product_description'] : NULL,
			'status' => $this->Product_model->normalize_product_status(isset($textbook_data['status']) ? $textbook_data['status'] : 'active'),
			'brand_id' => isset($textbook_data['publisher_id']) ? $textbook_data['publisher_id'] : NULL,
			'board_id' => isset($textbook_data['board_id']) ? $textbook_data['board_id'] : NULL,
			'grade_age_type' => isset($textbook_data['grade_age_type']) ? $textbook_data['grade_age_type'] : NULL,
			'grade_id' => NULL,
			'subject_id' => NULL,
			'discount' => 0,
			'discount_amount' => 0,
			'selling_price' => isset($textbook_data['selling_price']) ? $textbook_data['selling_price'] : 0,
			'product_mrp' => isset($textbook_data['mrp']) ? $textbook_data['mrp'] : 0,
			'cost_price' => isset($textbook_data['cost_price']) ? $textbook_data['cost_price'] : 0,
			'gst' => isset($textbook_data['gst_percentage']) ? $textbook_data['gst_percentage'] : 0,
			'isbn' => isset($textbook_data['isbn']) ? $textbook_data['isbn'] : NULL,
			'hsn' => isset($textbook_data['hsn']) ? $textbook_data['hsn'] : NULL,
			'sku' => isset($textbook_data['sku']) ? $textbook_data['sku'] : NULL,
			'product_code' => isset($textbook_data['product_code']) ? $textbook_data['product_code'] : NULL,
			'pointers' => isset($textbook_data['pointers']) ? $textbook_data['pointers'] : NULL,
			'quantity' => 0,
			'length' => isset($textbook_data['packaging_length']) ? $textbook_data['packaging_length'] : NULL,
			'width' => isset($textbook_data['packaging_width']) ? $textbook_data['packaging_width'] : NULL,
			'height' => isset($textbook_data['packaging_height']) ? $textbook_data['packaging_height'] : NULL,
			'weight' => isset($textbook_data['packaging_weight']) ? $textbook_data['packaging_weight'] : NULL,
			'meta_title' => isset($textbook_data['meta_title']) ? $textbook_data['meta_title'] : NULL,
			'meta_keyword' => isset($textbook_data['meta_keywords']) ? $textbook_data['meta_keywords'] : NULL,
			'meta_description' => isset($textbook_data['meta_description']) ? $textbook_data['meta_description'] : NULL,
			'min_quantity' => isset($textbook_data['min_quantity']) ? $textbook_data['min_quantity'] : 1,
			'days_to_exchange' => isset($textbook_data['days_to_exchange']) ? $textbook_data['days_to_exchange'] : NULL,
			'no_of_pages' => NULL,
			'binding_type' => NULL,
			'material_id' => NULL,
			'is_individual' => !empty($textbook_data['is_individual']) ? 1 : 0,
			'is_set' => !empty($textbook_data['is_set']) ? 1 : 0,
			'show_on_website' => $show,
			'legacy_table' => 'erp_textbooks',
			'legacy_id' => (int) $textbook_id,
		);
		return $this->appendPostedPurchaseVendor($payload);
	}

	protected function notebookUnifiedProductPayload(array $notebook_data, $notebook_id)
	{
		$show = isset($notebook_data['show_on_website']) ? (int) $notebook_data['show_on_website'] : 1;
		$payload = array(
			'vendor_id' => (int) $this->current_vendor['id'],
			'category_id' => NULL,
			'type' => 'notebook',
			'slug' => NULL,
			'product_name' => $notebook_data['product_name'],
			'description' => isset($notebook_data['product_description']) ? $notebook_data['product_description'] : NULL,
			'status' => $this->Product_model->normalize_product_status(isset($notebook_data['status']) ? $notebook_data['status'] : 'active'),
			'brand_id' => isset($notebook_data['brand_id']) ? $notebook_data['brand_id'] : NULL,
			'board_id' => NULL,
			'grade_id' => NULL,
			'subject_id' => NULL,
			'discount' => 0,
			'discount_amount' => 0,
			'selling_price' => isset($notebook_data['selling_price']) ? $notebook_data['selling_price'] : 0,
			'product_mrp' => isset($notebook_data['mrp']) ? $notebook_data['mrp'] : 0,
			'cost_price' => isset($notebook_data['cost_price']) ? $notebook_data['cost_price'] : 0,
			'gst' => isset($notebook_data['gst_percentage']) ? $notebook_data['gst_percentage'] : 0,
			'isbn' => isset($notebook_data['isbn']) ? $notebook_data['isbn'] : NULL,
			'hsn' => isset($notebook_data['hsn']) ? $notebook_data['hsn'] : NULL,
			'sku' => isset($notebook_data['sku']) ? $notebook_data['sku'] : NULL,
			'product_code' => isset($notebook_data['product_code']) ? $notebook_data['product_code'] : NULL,
			'pointers' => isset($notebook_data['pointers']) ? $notebook_data['pointers'] : NULL,
			'quantity' => 0,
			'length' => isset($notebook_data['packaging_length']) ? $notebook_data['packaging_length'] : NULL,
			'width' => isset($notebook_data['packaging_width']) ? $notebook_data['packaging_width'] : NULL,
			'height' => isset($notebook_data['packaging_height']) ? $notebook_data['packaging_height'] : NULL,
			'weight' => isset($notebook_data['packaging_weight']) ? $notebook_data['packaging_weight'] : NULL,
			'meta_title' => isset($notebook_data['meta_title']) ? $notebook_data['meta_title'] : NULL,
			'meta_keyword' => isset($notebook_data['meta_keywords']) ? $notebook_data['meta_keywords'] : NULL,
			'meta_description' => isset($notebook_data['meta_description']) ? $notebook_data['meta_description'] : NULL,
			'product_origin' => NULL,
			'gender' => NULL,
			'size_chart_id' => NULL,
			'no_of_pages' => isset($notebook_data['no_of_pages']) ? $notebook_data['no_of_pages'] : NULL,
			'binding_type' => isset($notebook_data['binding_type']) ? $notebook_data['binding_type'] : NULL,
			'size' => isset($notebook_data['size']) ? $notebook_data['size'] : NULL,
			'material_id' => NULL,
			'min_quantity' => isset($notebook_data['min_quantity']) ? $notebook_data['min_quantity'] : 1,
			'days_to_exchange' => isset($notebook_data['days_to_exchange']) ? $notebook_data['days_to_exchange'] : NULL,
			'is_individual' => !empty($notebook_data['is_individual']) ? 1 : 0,
			'is_set' => !empty($notebook_data['is_set']) ? 1 : 0,
			'show_on_website' => $show,
			'legacy_table' => 'erp_notebooks',
			'legacy_id' => (int) $notebook_id,
		);
		return $this->appendPostedPurchaseVendor($payload);
	}

	protected function individualUnifiedProductPayload(array $product_data, $legacy_id)
	{
		return array(
			'vendor_id' => (int) $this->current_vendor['id'],
			'category_id' => NULL,
			'type' => 'individual',
			'product_name' => $product_data['product_name'],
			'description' => isset($product_data['product_description']) ? $product_data['product_description'] : NULL,
			'status' => $this->Product_model->normalize_product_status(isset($product_data['status']) ? $product_data['status'] : 'active'),
			'selling_price' => isset($product_data['selling_price']) ? $product_data['selling_price'] : 0,
			'product_mrp' => isset($product_data['mrp']) ? $product_data['mrp'] : 0,
			'cost_price' => isset($product_data['cost_price']) ? $product_data['cost_price'] : 0,
			'gst' => isset($product_data['gst_percentage']) ? $product_data['gst_percentage'] : NULL,
			'isbn' => isset($product_data['isbn']) ? $product_data['isbn'] : NULL,
			'hsn' => isset($product_data['hsn']) ? $product_data['hsn'] : NULL,
			'sku' => isset($product_data['sku']) ? $product_data['sku'] : NULL,
			'barcode' => isset($product_data['barcode']) ? $product_data['barcode'] : NULL,
			'quantity' => 0,
			'length' => isset($product_data['packaging_length']) ? $product_data['packaging_length'] : NULL,
			'width' => isset($product_data['packaging_width']) ? $product_data['packaging_width'] : NULL,
			'height' => isset($product_data['packaging_height']) ? $product_data['packaging_height'] : NULL,
			'weight' => isset($product_data['packaging_weight']) ? $product_data['packaging_weight'] : NULL,
			'meta_title' => isset($product_data['meta_title']) ? $product_data['meta_title'] : NULL,
			'meta_keyword' => isset($product_data['meta_keywords']) ? $product_data['meta_keywords'] : NULL,
			'meta_description' => isset($product_data['meta_description']) ? $product_data['meta_description'] : NULL,
			'min_quantity' => isset($product_data['min_quantity']) ? $product_data['min_quantity'] : 1,
			'days_to_exchange' => isset($product_data['days_to_exchange']) ? $product_data['days_to_exchange'] : NULL,
			'product_origin' => isset($product_data['product_origin']) ? $product_data['product_origin'] : NULL,
			'is_individual' => 1,
			'is_set' => 0,
			'show_on_website' => isset($product_data['show_on_website']) ? (int) $product_data['show_on_website'] : 1,
			'legacy_table' => 'erp_individual_products',
			'legacy_id' => (int) $legacy_id,
		);
	}

	/**
	 * Upsert erp_products from a legacy save and mirror mappings.
	 */
	protected function upsertUnifiedLegacyProduct($legacy_table, $legacy_id, array $payload)
	{
		$product_id = $this->Product_model->upsert_product_by_legacy(
			$legacy_table,
			(int) $legacy_id,
			(int) $this->current_vendor['id'],
			$payload
		);
		if ($product_id) {
			$this->Product_model->sync_product_maps_from_legacy(
				$legacy_table,
				(int) $legacy_id,
				(int) $this->current_vendor['id']
			);
		}
		return $product_id;
	}

	protected function stationeryAjaxInsertLookup($table, $label)
	{
		if ($this->input->method() != 'post')
		{
			show_404();
		}
		
		$name = trim((string) $this->input->post('name'));
		if ($name === '')
		{
			echo json_encode(array('status' => 'error', 'message' => 'Name is required'));
			return;
		}
		
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('name', $name);
		$existing = $this->db->get($table)->row_array();
		if ($existing)
		{
			echo json_encode(array('status' => 'error', 'message' => $label . ' already exists'));
			return;
		}
		
		$now = date('Y-m-d H:i:s');
		$this->db->insert($table, array(
			'vendor_id' => $this->current_vendor['id'],
			'name' => $name,
			'status' => 'active',
			'created_at' => $now,
			'updated_at' => $now,
		));
		$id = (int) $this->db->insert_id();
		if ($id <= 0)
		{
			echo json_encode(array('status' => 'error', 'message' => 'Failed to add ' . strtolower($label)));
			return;
		}
		
		echo json_encode(array('status' => 'success', 'id' => $id, 'name' => $name));
	}

	protected function handleStationeryImageUploads($stationery_id)
	{
		if (empty($_FILES['images']['name'][0]))
		{
			return;
		}
		
		$this->config->load('upload');
		$uploadCfg = $this->config->item('stationery_upload');
		$this->load->helper('common');
		$vendor_folder = get_vendor_domain_folder();
		$date_folder = date('Y_m_d');
		$upload_path = rtrim($uploadCfg['root_path'], '/')
			. '/'
			. $vendor_folder . '/'
			. $uploadCfg['relative_dir']
			. $date_folder
			. '/';
		
		if (!is_dir($upload_path))
		{
			mkdir($upload_path, 0755, true);
		}
		
		$files = $_FILES['images'];
		$image_order_json = $this->input->post('image_order');
		$image_order = json_decode($image_order_json, TRUE);
		$main_image_index = (int) $this->input->post('main_image_index');
		
		$this->db->select_max('image_order');
		$this->db->where('stationery_id', $stationery_id);
		$max_order_result = $this->db->get('erp_stationery_images')->row_array();
		$start_order = $max_order_result['image_order'] !== NULL
			? ((int) $max_order_result['image_order'] + 1)
			: 0;
		
		if (!is_array($image_order))
		{
			$image_order = array();
			for ($i = 0; $i < count($files['name']); $i++)
			{
				$image_order[] = $i;
			}
		}
		
		$this->load->library('upload');
		$upload_errors = array();
		$uploaded_count = 0;
		$uploaded_image_ids = array();
		
		foreach ($image_order as $order => $original_index)
		{
			if (isset($files['name'][$original_index]) && $files['error'][$original_index] == 0)
			{
				$file_ext = strtolower(pathinfo($files['name'][$original_index], PATHINFO_EXTENSION));
				if (!in_array($file_ext, $uploadCfg['allowed_types'], TRUE))
				{
					$upload_errors[] = $files['name'][$original_index] . ': Invalid file type';
					continue;
				}
				
				$_FILES['image']['name'] = $files['name'][$original_index];
				$_FILES['image']['type'] = $files['type'][$original_index];
				$_FILES['image']['tmp_name'] = $files['tmp_name'][$original_index];
				$_FILES['image']['error'] = $files['error'][$original_index];
				$_FILES['image']['size'] = $files['size'][$original_index];
				
				$config = array(
					'upload_path' => $upload_path,
					'allowed_types' => implode('|', $uploadCfg['allowed_types']),
					'max_size' => $uploadCfg['max_size'],
					'file_name' => 'stationery_' . $stationery_id . '_' . uniqid() . '_' . $original_index,
					'overwrite' => FALSE,
				);
				$this->upload->initialize($config);
				
				if ($this->upload->do_upload('image'))
				{
					$upload_data = $this->upload->data();
					$final_order = $start_order + $uploaded_count;
					$image_path = 'uploads/stationery/images/' . $date_folder . '/' . $upload_data['file_name'];
					$is_main = ($start_order == 0 && $order == $main_image_index) ? 1 : 0;
					
					$this->db->insert('erp_stationery_images', array(
						'stationery_id' => $stationery_id,
						'image_path' => $image_path,
						'image_order' => $final_order,
						'is_main' => $is_main,
						'created_at' => date('Y-m-d H:i:s'),
					));
					
					if ($this->db->affected_rows())
					{
						$legacy_image_id = (int) $this->db->insert_id();
						$uploaded_image_ids[$order] = $legacy_image_id;
						$uploaded_count++;
						$this->Product_model->sync_legacy_image(
							$this->current_vendor['id'],
							'erp_stationery',
							$stationery_id,
							'erp_stationery_images',
							$legacy_image_id,
							$image_path,
							$is_main,
							$final_order
						);
					}
				}
				else
				{
					$error = $this->upload->display_errors('', '');
					$upload_errors[] = $files['name'][$original_index] . ': ' . $error;
					log_message('error', 'Stationery image upload failed: ' . $error);
				}
			}
		}
		
		if ($start_order === 0 && isset($uploaded_image_ids[$main_image_index]))
		{
			$this->db->where('stationery_id', $stationery_id)->update('erp_stationery_images', array('is_main' => 0));
			$this->db->where('id', $uploaded_image_ids[$main_image_index])->update('erp_stationery_images', array('is_main' => 1));
			$this->Product_model->set_main_image_by_legacy(
				$this->current_vendor['id'],
				'erp_stationery',
				$stationery_id,
				'erp_stationery_images',
				$uploaded_image_ids[$main_image_index]
			);
		}
		
		$this->Product_model->sync_main_image_from_legacy(
			$this->current_vendor['id'],
			'erp_stationery',
			$stationery_id,
			'erp_stationery_images',
			'stationery_id'
		);
		
		if (!empty($upload_errors))
		{
			$this->session->set_flashdata('error', 'Some images failed to upload: ' . implode(', ', $upload_errors));
		}
	}

	protected function handleStationeryImageUpdates($stationery_id)
	{
		$image_order = $this->input->post('image_order');
		$main_image_id = $this->input->post('main_image_id');
		$deleted_image_ids = $this->input->post('deleted_image_ids');
		
		$this->config->load('upload');
		$uploadCfg = $this->config->item('stationery_upload');
		
		if (!empty($deleted_image_ids))
		{
			$deleted_ids = array_filter(array_map('trim', explode(',', $deleted_image_ids)));
			if (!empty($deleted_ids))
			{
				$this->db->where('stationery_id', $stationery_id);
				$this->db->where_in('id', $deleted_ids);
				$images_to_delete = $this->db->get('erp_stationery_images')->result_array();
				
				foreach ($images_to_delete as $img)
				{
					$image_path = rtrim($uploadCfg['root_path'], '/') . '/' . ltrim($img['image_path'], '/');
					if (file_exists($image_path))
					{
						@unlink($image_path);
					}
					$this->Product_model->delete_image_by_legacy('erp_stationery_images', $img['id']);
				}
				
				$this->db->where('stationery_id', $stationery_id);
				$this->db->where_in('id', $deleted_ids);
				$this->db->delete('erp_stationery_images');
			}
		}
		
		if (!empty($main_image_id) && is_numeric($main_image_id))
		{
			$this->db->where('id', $main_image_id);
			$this->db->where('stationery_id', $stationery_id);
			if ($this->db->count_all_results('erp_stationery_images') == 1)
			{
				$this->db->where('stationery_id', $stationery_id)->update('erp_stationery_images', array('is_main' => 0));
				$this->db->where('id', $main_image_id)->where('stationery_id', $stationery_id)->update('erp_stationery_images', array('is_main' => 1));
				$this->Product_model->set_main_image_by_legacy(
					$this->current_vendor['id'],
					'erp_stationery',
					$stationery_id,
					'erp_stationery_images',
					$main_image_id
				);
			}
		}
		
		if (!empty($image_order))
		{
			$image_ids = array_filter(array_map('trim', explode(',', $image_order)));
			foreach ($image_ids as $order => $image_id)
			{
				if (is_numeric($image_id))
				{
					$this->db->where('id', $image_id);
					$this->db->where('stationery_id', $stationery_id);
					if ($this->db->count_all_results('erp_stationery_images') == 1)
					{
						$this->db->where('id', $image_id)->update('erp_stationery_images', array('image_order' => $order));
						$this->Product_model->update_legacy_image_sync('erp_stationery_images', $image_id, NULL, NULL, $order);
					}
				}
			}
		}
		
		$this->Product_model->sync_main_image_from_legacy(
			$this->current_vendor['id'],
			'erp_stationery',
			$stationery_id,
			'erp_stationery_images',
			'stationery_id'
		);
	}

	
	/**
	 * Notebook Add Type (AJAX)
	 */
	public function notebook_add_type()
	{
		header('Content-Type: application/json');
		
		$name = $this->input->post('name');
		$description = $this->input->post('description');
		
		if (empty($name))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Name is required'));
			return;
		}
		
		// Check if type already exists for this vendor
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('name', $name);
		$existing = $this->db->get('erp_textbook_types')->row_array();
		
		if ($existing)
		{
			echo json_encode(array('status' => 'error', 'message' => 'Type already exists'));
			return;
		}
		
		// Insert type
		$this->db->insert('erp_textbook_types', array(
			'vendor_id' => $this->current_vendor['id'],
			'name' => $name,
			'description' => $description ? $description : NULL,
			'status' => 'active',
			'created_at' => date('Y-m-d H:i:s'),
			'updated_at' => date('Y-m-d H:i:s')
		));
		
		$type_id = $this->db->insert_id();
		
		if ($type_id)
		{
			echo json_encode(array('status' => 'success', 'id' => $type_id, 'name' => $name));
		}
		else
		{
			echo json_encode(array('status' => 'error', 'message' => 'Failed to add type'));
		}
	}
	
	/**
	 * Notebook Add Brand (AJAX) - Uses textbook_publishers table
	 */
	public function notebook_add_brand()
	{
		header('Content-Type: application/json');
		
		$name = $this->input->post('name');
		$description = $this->input->post('description');
		
		if (empty($name))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Name is required'));
			return;
		}
		
		// Check if publisher/brand already exists for this vendor
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('name', $name);
		$existing = $this->db->get('erp_textbook_publishers')->row_array();
		
		if ($existing)
		{
			echo json_encode(array('status' => 'error', 'message' => 'Brand already exists'));
			return;
		}
		
		// Insert publisher (used as brand)
		$this->db->insert('erp_textbook_publishers', array(
			'vendor_id' => $this->current_vendor['id'],
			'name' => $name,
			'description' => $description ? $description : NULL,
			'status' => 'active',
			'created_at' => date('Y-m-d H:i:s'),
			'updated_at' => date('Y-m-d H:i:s')
		));
		
		$brand_id = $this->db->insert_id();
		
		if ($brand_id)
		{
			echo json_encode(array('status' => 'success', 'id' => $brand_id, 'name' => $name));
		}
		else
		{
			echo json_encode(array('status' => 'error', 'message' => 'Failed to add brand'));
		}
	}
	
	/**
	 * Notebook Delete Image (AJAX)
	 */
	public function notebook_delete_image($id = NULL)
	{
		header('Content-Type: application/json');
		
		if (empty($id))
		{
			echo json_encode(array('status' => 'error', 'message' => 'Image ID required'));
			return;
		}
		
		// Get image
		$this->db->where('id', $id);
		$image = $this->db->get('erp_notebook_images')->row_array();
		
		if (!$image)
		{
			echo json_encode(array('status' => 'error', 'message' => 'Image not found'));
			return;
		}
		
		// Verify notebook belongs to vendor
		$this->db->where('id', $image['notebook_id']);
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$notebook = $this->db->get('erp_notebooks')->row_array();
		
		if (!$notebook)
		{
			echo json_encode(array('status' => 'error', 'message' => 'Unauthorized access'));
			return;
		}
		
		// Delete physical file
		$this->config->load('upload');
		$uploadCfg = $this->config->item('notebook_upload');
		$this->load->helper('common');
		$vendor_folder = get_vendor_domain_folder();
		
		$base_root = isset($uploadCfg['base_root']) ? rtrim($uploadCfg['base_root'], '/') : '/www/webwork';
		$path1 = $base_root . '/' . $vendor_folder . '/' . $image['image_path'];
		$path2 = rtrim(FCPATH, '/') . '/' . $vendor_folder . '/' . $image['image_path'];
		$path3 = rtrim(FCPATH, '/') . '/' . $image['image_path'];
		
		if (file_exists($path1))
		{
			@unlink($path1);
		}
		elseif (file_exists($path2))
		{
			@unlink($path2);
		}
		elseif (file_exists($path3))
		{
			@unlink($path3);
		}
		
		// Delete from erp_product_images table (unified table)
		$this->db->where('legacy_table', 'erp_notebook_images');
		$this->db->where('legacy_id', $id);
		$this->db->delete('erp_product_images');
		
		// Delete from database
		$this->db->where('id', $id);
		$this->db->delete('erp_notebook_images');
		
		echo json_encode(array('status' => 'success', 'message' => 'Image deleted successfully'));
	}

	/**
	 * Stationery bulk import — upload Excel and upsert legacy + erp_products rows.
	 */
	public function stationery_import()
	{
		$this->load->model('Book_product_import_model');
		$has_pos_books = ($this->checkFeatureAccess('pos-books') || $this->checkFeatureAccess('pos_books'));
		$data = array(
			'title' => 'Bulk Import Stationery - ' . $this->current_vendor['name'],
			'current_vendor' => $this->current_vendor,
			'vendor_domain' => $this->getVendorDomainForUrl(),
			'has_pos_books' => $has_pos_books,
			'import_preview' => NULL,
			'import_results' => NULL,
			'preview_submit_url' => base_url('products/stationery/import'),
			'breadcrumb' => array(
				array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
				array('label' => 'Products', 'url' => '#'),
				array('label' => 'Stationery', 'url' => base_url($this->config->item('base_url') . '/products/stationery')),
				array('label' => 'Bulk Import', 'active' => true),
			),
		);

		if ($this->input->method() === 'post')
		{
			$import_target = $has_pos_books ? strtolower(trim((string) $this->input->post('import_target'))) : 'website';
			if (!in_array($import_target, array('website', 'system'), TRUE))
			{
				$import_target = 'website';
			}
			$import_action = strtolower(trim((string) $this->input->post('import_action')));

			if ($import_action === 'confirm')
			{
				$submitted_rows = $this->readCatalogImportConfirmRows();
				if (!is_array($submitted_rows) || empty($submitted_rows))
				{
					$this->session->set_flashdata('error', 'No rows selected for import.');
				}
				else
				{
					try
					{
						$data['import_results'] = $this->Book_product_import_model->commitPreviewRows(
							'stationery',
							$this->current_vendor['id'],
							$submitted_rows,
							$import_target
						);
						$summary = $data['import_results'];
						$this->session->set_flashdata(
							'success',
							'Import finished: ' . (int) $summary['created'] . ' created, '
							. (int) $summary['updated'] . ' updated, '
							. (int) $summary['failed'] . ' failed.'
						);
					}
					catch (Exception $e)
					{
						$this->session->set_flashdata('error', $e->getMessage());
					}
				}
			}
			else
			{
				$upload = $this->processBookImportUpload();
				if ($upload['error'])
				{
					$this->session->set_flashdata('error', $upload['error']);
				}
				else
				{
					try
					{
						$data['import_preview'] = $this->Book_product_import_model->previewImport(
							'stationery',
							$upload['path'],
							$this->current_vendor['id'],
							$import_target
						);
					}
					catch (Exception $e)
					{
						$this->session->set_flashdata('error', $e->getMessage());
					}
					@unlink($upload['path']);
				}
			}
		}

		$data['content'] = $this->load->view('vendor/products/stationery/import', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Download stationery import template (.xlsx).
	 */
	public function stationery_import_template()
	{
		$this->output->enable_profiler(FALSE);
		$this->load->model('Book_product_import_model');
		$has_pos_books = ($this->checkFeatureAccess('pos-books') || $this->checkFeatureAccess('pos_books'));
		$target = $has_pos_books ? strtolower(trim((string) $this->input->get('target'))) : 'website';
		if (!in_array($target, array('website', 'system'), TRUE))
		{
			$target = 'website';
		}
		try
		{
			$spreadsheet = $this->Book_product_import_model->buildStationeryTemplate($this->current_vendor['id'], $target);
			$this->Book_product_import_model->streamSpreadsheet($spreadsheet, 'stationery_import_template_' . $target . '.xlsx');
		}
		catch (Exception $e)
		{
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url('products/stationery/import'));
		}
	}

	/**
	 * Download every current stationery product in the website import columns.
	 */
	public function stationery_import_all()
	{
		$this->output->enable_profiler(FALSE);
		$this->load->model('Book_product_import_model');
		try
		{
			$spreadsheet = $this->Book_product_import_model->buildCatalogExport('stationery', $this->current_vendor['id']);
			$this->Book_product_import_model->streamSpreadsheet($spreadsheet, 'stationery_all_products.xlsx');
		}
		catch (Exception $e)
		{
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url('products/stationery/import'));
		}
	}

	/**
	 * Notebook bulk import — upload Excel and upsert legacy + erp_products rows.
	 */
	public function notebook_import()
	{
		$this->load->model('Book_product_import_model');
		$has_pos_books = ($this->checkFeatureAccess('pos-books') || $this->checkFeatureAccess('pos_books'));
		$data = array(
			'title' => 'Bulk Import Notebooks - ' . $this->current_vendor['name'],
			'current_vendor' => $this->current_vendor,
			'vendor_domain' => $this->getVendorDomainForUrl(),
			'has_pos_books' => $has_pos_books,
			'import_preview' => NULL,
			'import_results' => NULL,
			'preview_submit_url' => base_url('products/notebooks/import'),
			'breadcrumb' => array(
				array('label' => 'Dashboard', 'url' => base_url($this->config->item('base_url') . '/dashboard')),
				array('label' => 'Notebooks', 'url' => base_url($this->config->item('base_url') . '/products/notebooks')),
				array('label' => 'Bulk Import', 'active' => true),
			),
		);

		if ($this->input->method() === 'post')
		{
			$import_target = $has_pos_books ? strtolower(trim((string) $this->input->post('import_target'))) : 'website';
			if (!in_array($import_target, array('website', 'system'), TRUE))
			{
				$import_target = 'website';
			}
			$import_action = strtolower(trim((string) $this->input->post('import_action')));

			if ($import_action === 'confirm')
			{
				$submitted_rows = $this->readCatalogImportConfirmRows();
				if (!is_array($submitted_rows) || empty($submitted_rows))
				{
					$this->session->set_flashdata('error', 'No rows selected for import.');
				}
				else
				{
					try
					{
						$data['import_results'] = $this->Book_product_import_model->commitPreviewRows(
							'notebook',
							$this->current_vendor['id'],
							$submitted_rows,
							$import_target
						);
						$summary = $data['import_results'];
						$this->session->set_flashdata(
							'success',
							'Import finished: ' . (int) $summary['created'] . ' created, '
							. (int) $summary['updated'] . ' updated, '
							. (int) $summary['failed'] . ' failed.'
						);
					}
					catch (Exception $e)
					{
						$this->session->set_flashdata('error', $e->getMessage());
					}
				}
			}
			else
			{
				$upload = $this->processBookImportUpload();
				if ($upload['error'])
				{
					$this->session->set_flashdata('error', $upload['error']);
				}
				else
				{
					try
					{
						$data['import_preview'] = $this->Book_product_import_model->previewImport(
							'notebook',
							$upload['path'],
							$this->current_vendor['id'],
							$import_target
						);
					}
					catch (Exception $e)
					{
						$this->session->set_flashdata('error', $e->getMessage());
					}
					@unlink($upload['path']);
				}
			}
		}

		$data['content'] = $this->load->view('vendor/products/books/notebooks/import', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Download notebook import template (.xlsx).
	 */
	public function notebook_import_template()
	{
		$this->output->enable_profiler(FALSE);
		$this->load->model('Book_product_import_model');
		$has_pos_books = ($this->checkFeatureAccess('pos-books') || $this->checkFeatureAccess('pos_books'));
		$target = $has_pos_books ? strtolower(trim((string) $this->input->get('target'))) : 'website';
		if (!in_array($target, array('website', 'system'), TRUE))
		{
			$target = 'website';
		}
		try
		{
			$spreadsheet = $this->Book_product_import_model->buildNotebookTemplate($this->current_vendor['id'], $target);
			$this->Book_product_import_model->streamSpreadsheet($spreadsheet, 'notebook_import_template_' . $target . '.xlsx');
		}
		catch (Exception $e)
		{
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url('products/notebooks/import'));
		}
	}

	/**
	 * Download every current notebook in the website import columns.
	 */
	public function notebook_import_all()
	{
		$this->output->enable_profiler(FALSE);
		$this->load->model('Book_product_import_model');
		try
		{
			$spreadsheet = $this->Book_product_import_model->buildCatalogExport('notebook', $this->current_vendor['id']);
			$this->Book_product_import_model->streamSpreadsheet($spreadsheet, 'notebook_all_products.xlsx');
		}
		catch (Exception $e)
		{
			$this->session->set_flashdata('error', $e->getMessage());
			redirect(base_url('products/notebooks/import'));
		}
	}

	/**
	 * Validate uploaded .xlsx for book product import.
	 *
	 * @return	array{path: string|null, error: string|null}
	 */
	private function processBookImportUpload()
	{
		if (empty($_FILES['import_file']['name']))
		{
			return array('path' => NULL, 'error' => 'Please choose an Excel file to upload.');
		}

		if ((int) $_FILES['import_file']['error'] !== UPLOAD_ERR_OK)
		{
			return array('path' => NULL, 'error' => 'File upload failed. Please try again.');
		}

		$ext = strtolower(pathinfo($_FILES['import_file']['name'], PATHINFO_EXTENSION));
		if ($ext !== 'xlsx')
		{
			return array('path' => NULL, 'error' => 'Only .xlsx files are supported.');
		}

		$max_size = 15 * 1024 * 1024;
		if ((int) $_FILES['import_file']['size'] > $max_size)
		{
			return array('path' => NULL, 'error' => 'File is too large. Maximum size is 15 MB.');
		}

		$dest = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'book_import_' . uniqid() . '.xlsx';
		if (!move_uploaded_file($_FILES['import_file']['tmp_name'], $dest))
		{
			return array('path' => NULL, 'error' => 'Could not save uploaded file.');
		}

		return array('path' => $dest, 'error' => NULL);
	}

	/**
	 * Rows posted from a catalog import preview. Prefers rows_json so a full
	 * website-column confirm is not cut off by max_input_vars.
	 *
	 * @return	array
	 */
	private function readCatalogImportConfirmRows()
	{
		$json = $this->input->post('rows_json');
		if (is_string($json) && trim($json) !== '')
		{
			$decoded = json_decode($json, TRUE);
			if (is_array($decoded))
			{
				return $decoded;
			}
		}
		$rows = $this->input->post('rows');
		return is_array($rows) ? $rows : array();
	}

	/**
	 * Check if a bookset already exists for school + board + grade within the same type
	 * (with products / without products), scoped to the current vendor.
	 *
	 * @param int      $school_id
	 * @param int      $board_id
	 * @param int      $grade_id
	 * @param int      $has_products 1 = with products, 0 = without products
	 * @param int|null $exclude_id   Bookset ID to ignore (edit flow)
	 * @return bool
	 */
	private function bookset_combination_exists($school_id, $board_id, $grade_id, $has_products, $exclude_id = NULL)
	{
		if (!$this->db->table_exists('erp_booksets'))
		{
			return FALSE;
		}

		$school_id = (int)$school_id;
		$board_id = (int)$board_id;
		$grade_id = (int)$grade_id;
		if ($school_id <= 0 || $board_id <= 0 || $grade_id <= 0)
		{
			return FALSE;
		}

		$this->db->from('erp_booksets');
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->where('school_id', $school_id);
		$this->db->where('board_id', $board_id);
		$this->db->where('grade_id', $grade_id);
		catalog_not_deleted('erp_booksets');
		$this->db->where('has_products', ((int)$has_products) ? 1 : 0);
		if (!empty($exclude_id))
		{
			$this->db->where('id !=', (int)$exclude_id);
		}

		return $this->db->count_all_results() > 0;
	}

	/**
	 * User-facing uniqueness error for school/board/grade bookset combinations.
	 *
	 * @param int $has_products
	 * @return string
	 */
	private function bookset_combination_error_message($has_products)
	{
		$type_label = ((int)$has_products) ? 'with products' : 'without products';
		return 'A bookset ' . $type_label . ' already exists for this School, Board and Grade. Please choose a different combination.';
	}

	/**
	 * Format bookset packages (and products when applicable) for add/edit/duplicate forms.
	 *
	 * @param int  $bookset_id
	 * @param bool $has_products
	 * @return array
	 */
	private function format_bookset_packages_for_form($bookset_id, $has_products)
	{
		$bookset_id = (int)$bookset_id;
		$packages_with_products = array();

		if ($bookset_id <= 0 || !$this->db->table_exists('erp_bookset_packages'))
		{
			return $packages_with_products;
		}

		$this->db->select('bp.*');
		$this->db->from('erp_bookset_packages bp');
		$this->db->where('bp.bookset_id', $bookset_id);
		$this->db->order_by('bp.created_at', 'ASC');
		$existing_packages = $this->db->get()->result_array();

		if ($has_products)
		{
			foreach ($existing_packages as $package)
			{
				$this->db->select('bpp.*');
				$this->db->from('erp_bookset_package_products bpp');
				$this->db->where('bpp.package_id', $package['id']);
				$this->db->where('bpp.status', 'active');
				$products = $this->db->get()->result_array();

				$formatted_products = array();
				foreach ($products as $product)
				{
					$product_name = $product['display_name'];
					$product_gst = 0.0;
					if ($product['product_type'] == 'textbook')
					{
						$gst_col = $this->db->field_exists('gst_percentage', 'erp_textbooks') ? 'gst_percentage' : 'gst';
						$this->db->select('product_name, ' . $gst_col . ' as gst_pct');
						$this->db->from('erp_textbooks');
						$this->db->where('id', $product['product_id']);
						$textbook = $this->db->get()->row_array();
						if ($textbook)
						{
							$product_name = $textbook['product_name'];
							$product_gst = isset($textbook['gst_pct']) ? (float)$textbook['gst_pct'] : 0;
						}
					}
					elseif ($product['product_type'] == 'notebook')
					{
						$gst_col = $this->db->field_exists('gst_percentage', 'erp_notebooks') ? 'gst_percentage' : 'gst';
						$this->db->select('product_name, ' . $gst_col . ' as gst_pct');
						$this->db->from('erp_notebooks');
						$this->db->where('id', $product['product_id']);
						$notebook = $this->db->get()->row_array();
						if ($notebook)
						{
							$product_name = $notebook['product_name'];
							$product_gst = isset($notebook['gst_pct']) ? (float)$notebook['gst_pct'] : 0;
						}
					}
					elseif ($product['product_type'] == 'stationery')
					{
						$gst_col = $this->db->field_exists('gst_percentage', 'erp_stationery') ? 'gst_percentage' : 'gst';
						$this->db->select('product_name, ' . $gst_col . ' as gst_pct');
						$this->db->from('erp_stationery');
						$this->db->where('id', $product['product_id']);
						$stationery = $this->db->get()->row_array();
						if ($stationery)
						{
							$product_name = $stationery['product_name'];
							$product_gst = isset($stationery['gst_pct']) ? (float)$stationery['gst_pct'] : 0;
						}
					}

					$incl = (float)$product['discounted_mrp'] * max(1, (int)$product['quantity']);
					$gst_amt = 0.0;
					if ($product_gst > 0 && $incl > 0)
					{
						$gst_amt = $incl - ($incl * (100 / (100 + $product_gst)));
					}

					$formatted_products[] = array(
						'id' => $product['product_type'] . '_' . $product['product_id'],
						'product_id' => $product['product_id'],
						'product_type' => $product['product_type'],
						'product_name' => $product_name,
						'display_name' => $product['display_name'],
						'quantity' => $product['quantity'],
						'discounted_mrp' => $product['discounted_mrp'],
						'packaging_weight' => $product['weight'],
						'gst' => $product_gst,
						'gst_amount' => round($gst_amt, 2)
					);
				}

				$category = !empty($package['category']) ? strtolower(trim($package['category'])) : '';
				if ($category === '' && !empty($formatted_products[0]['product_type']))
				{
					$category = strtolower(trim($formatted_products[0]['product_type']));
				}
				if (!in_array($category, array('textbook', 'notebook', 'stationery'), true))
				{
					$category = 'textbook';
				}

				$packages_with_products[] = array(
					'category' => $category,
					'package_name' => $package['package_name'],
					'is_it' => $package['is_it'],
					'weight' => $package['package_weight'],
					'note' => $package['note'],
					'products' => $formatted_products
				);
			}
		}
		else
		{
			foreach ($existing_packages as $package)
			{
				$packages_with_products[] = array(
					'package_name' => $package['package_name'],
					'package_price' => isset($package['package_price']) ? $package['package_price'] : 0,
					'package_offer_price' => isset($package['package_offer_price']) ? $package['package_offer_price'] : 0,
					'gst' => isset($package['gst']) ? $package['gst'] : 0,
					'hsn' => isset($package['hsn']) ? $package['hsn'] : '',
					'is_it' => $package['is_it'],
					'weight' => $package['package_weight'],
					'note' => $package['note']
				);
			}
		}

		return $packages_with_products;
	}

	/**
	 * Clone a catalog image file for product duplication.
	 *
	 * @param string     $stored_path
	 * @param string     $file_prefix
	 * @param array|null $uploadCfg
	 * @param string     $vendor_folder
	 * @return string|false Relative path, original path fallback, or FALSE on hard failure
	 */
	private function clone_catalog_image_path($stored_path, $file_prefix, $uploadCfg, $vendor_folder)
	{
		$stored_path = trim((string) $stored_path);
		if ($stored_path === '')
		{
			return $stored_path;
		}
		if (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0)
		{
			return $stored_path;
		}
		if (!is_array($uploadCfg) || empty($uploadCfg['base_root']) || empty($vendor_folder))
		{
			return $stored_path;
		}

		$relative_path = ltrim($stored_path, '/');
		$base_root = rtrim($uploadCfg['base_root'], '/');
		$source_abs = $base_root . '/' . $vendor_folder . '/' . $relative_path;
		if (!is_file($source_abs))
		{
			$alt = rtrim(FCPATH, '/') . '/' . $vendor_folder . '/' . $relative_path;
			if (is_file($alt))
			{
				$source_abs = $alt;
			}
			else
			{
				$alt2 = rtrim(FCPATH, '/') . '/' . $relative_path;
				if (is_file($alt2))
				{
					$source_abs = $alt2;
				}
				else
				{
					return $stored_path;
				}
			}
		}

		$ext = strtolower(pathinfo($relative_path, PATHINFO_EXTENSION));
		$dir = dirname($relative_path);
		if ($dir === '.' || $dir === '')
		{
			$rel_dir = !empty($uploadCfg['relative_dir']) ? trim($uploadCfg['relative_dir'], '/') : 'uploads/products/images';
			$dir = $rel_dir . '/' . date('Y_m_d');
		}

		$new_file_name = $file_prefix . '_clone_' . uniqid();
		if ($ext !== '')
		{
			$new_file_name .= '.' . $ext;
		}
		$new_relative_path = trim($dir, '/') . '/' . $new_file_name;
		$target_abs = $base_root . '/' . $vendor_folder . '/' . $new_relative_path;
		$target_dir = dirname($target_abs);
		if (!is_dir($target_dir))
		{
			if (!@mkdir($target_dir, 0775, TRUE) && !is_dir($target_dir))
			{
				return FALSE;
			}
		}
		if (!@copy($source_abs, $target_abs))
		{
			return FALSE;
		}

		return $new_relative_path;
	}

	/**
	 * Ensure erp_booksets.show_products_on_website exists on older tenant DBs.
	 * 1 = list products and item prices on the storefront. 0 = package only.
	 *
	 * @return void
	 */
	private function ensure_bookset_show_products_column()
	{
		if (!$this->db->table_exists('erp_booksets')) {
			return;
		}
		if ($this->db->field_exists('show_products_on_website', 'erp_booksets')) {
			return;
		}
		$this->db->query("ALTER TABLE `erp_booksets` ADD COLUMN `show_products_on_website` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = show products and item prices on the storefront, 0 = storefront shows the package only' AFTER `has_products`");
		if (isset($this->db->data_cache['field_names']['erp_booksets'])) {
			unset($this->db->data_cache['field_names']['erp_booksets']);
		}
	}

	/**
	 * Posted website visibility for a bookset with products.
	 * Null when the column cannot be added.
	 *
	 * @return int|null
	 */
	private function bookset_show_products_on_website_value()
	{
		$this->ensure_bookset_show_products_column();
		if (!$this->db->field_exists('show_products_on_website', 'erp_booksets')) {
			return null;
		}
		return $this->input->post('show_products_on_website') ? 1 : 0;
	}

	/**
	 * Ensure erp_booksets.note exists on older tenant DBs.
	 *
	 * @return void
	 */
	private function ensure_bookset_note_column()
	{
		if (!$this->db->table_exists('erp_booksets')) {
			return;
		}
		if ($this->db->field_exists('note', 'erp_booksets')) {
			return;
		}
		$this->db->query("ALTER TABLE `erp_booksets` ADD COLUMN `note` TEXT NULL DEFAULT NULL COMMENT 'Optional bookset note (HTML)' AFTER `bookset_name`");
	}

	/**
	 * Remove internal type labels accidentally saved into bookset titles.
	 *
	 * @param	string	$name
	 * @return	string
	 */
	private function sanitize_bookset_display_name($name)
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

	private function generate_bookset_slug($bookset_data)
	{
		$base_slug = '';

		// Prefer explicit bookset name (already school-board-grade style when auto-filled)
		if (!empty($bookset_data['bookset_name'])) {
			$base_slug = strtolower(url_title($bookset_data['bookset_name']));
		} else {
			// Fallback: build from school + board + grade
			if (!empty($bookset_data['school_id'])) {
				$school = $this->db->get_where('erp_schools', ['id' => $bookset_data['school_id']])->row_array();
				if ($school) {
					$base_slug .= strtolower(url_title($school['school_name'] ?? $school['name'] ?? '')) . '-';
				}
			}

			if (!empty($bookset_data['board_id'])) {
				$board = $this->db->get_where('erp_school_boards', ['id' => $bookset_data['board_id']])->row_array();
				if ($board) {
					$base_slug .= strtolower(url_title($board['board_name'] ?? '')) . '-';
				}
			}

			if (!empty($bookset_data['grade_id'])) {
				$grade = $this->db->get_where('erp_textbook_grades', ['id' => $bookset_data['grade_id']])->row_array();
				if ($grade) {
					$base_slug .= strtolower(url_title($grade['name'] ?? '')) . '-';
				}
			}
		}
		
		// Clean up the slug (remove special characters, multiple hyphens, etc.)
		$slug = preg_replace('/[^a-z0-9\-]/', '', $base_slug);
		$slug = preg_replace('/-+/', '-', $slug);
		$slug = trim($slug, '-');
		
		// If slug is empty, use a default
		if (empty($slug)) {
			$slug = 'bookset';
		}
		
		// Make sure slug is unique
		$counter = 1;
		$original_slug = $slug;
		
		while (true) {
			$this->db->where('slug', $slug);
			$this->db->where('vendor_id', $this->current_vendor['id']);
			if (!empty($bookset_data['id'])) {
				$this->db->where('id !=', $bookset_data['id']);
			}
			$existing = $this->db->get('erp_booksets')->row_array();
			
			if (!$existing) {
				break;
			}
			
			$slug = $original_slug . '-' . $counter;
			$counter++;
		}
		
		return $slug;
	}

	/**
	 * Callback function to validate that selling price is less than or equal to MRP
	 *
	 * @param	float	$value	Selling price value
	 * @return	bool
	 */
	public function validate_selling_price_less_than_mrp($value)
	{
		$mrp = $this->input->post('mrp');

		// If MRP is not provided, skip validation (will be caught by required rule)
		if (empty($mrp)) {
			return TRUE;
		}

		// Convert to float for comparison
		$mrp_float = (float) $mrp;
		$value_float = (float) $value;

		// Selling price must be less than or equal to MRP
		if ($value_float > $mrp_float) {
			$this->form_validation->set_message('validate_selling_price_less_than_mrp', 'Selling price must be less than or equal to MRP.');
			return FALSE;
		}

		return TRUE;
	}

	/**
	 * Ensure erp_clients.out_of_stock_msg exists (tenant DBs may lag schema).
	 *
	 * @return bool
	 */
	private function ensure_out_of_stock_msg_column()
	{
		if (!$this->db->table_exists('erp_clients')) {
			return FALSE;
		}
		if ($this->db->field_exists('out_of_stock_msg', 'erp_clients')) {
			return TRUE;
		}
		try {
			$this->db->query("ALTER TABLE `erp_clients` ADD COLUMN `out_of_stock_msg` TEXT NULL DEFAULT NULL");
		} catch (Exception $e) {
			log_message('error', 'ensure_out_of_stock_msg_column: ' . $e->getMessage());
			return FALSE;
		}
		return $this->db->field_exists('out_of_stock_msg', 'erp_clients');
	}

	/**
	 * Get the out of stock message for the current client (vendor)
	 *
	 * @return void
	 */
	public function get_out_of_stock_msg()
	{
		header('Content-Type: application/json');
		if (!$this->checkFeatureAccess('stock_management')) {
			echo json_encode(array('success' => false, 'message' => 'Forbidden'));
			return;
		}

		if (!$this->ensure_out_of_stock_msg_column()) {
			echo json_encode(array('success' => true, 'out_of_stock_msg' => ''));
			return;
		}

		$client = $this->db->select('out_of_stock_msg')->from('erp_clients')->limit(1)->get()->row_array();
		echo json_encode(array(
			'success' => true,
			'out_of_stock_msg' => isset($client['out_of_stock_msg']) ? $client['out_of_stock_msg'] : ''
		));
	}

	/**
	 * Update the out of stock message for the current client (vendor)
	 *
	 * @return void
	 */
	public function update_out_of_stock_msg()
	{
		header('Content-Type: application/json');
		if (!$this->checkFeatureAccess('stock_management')) {
			echo json_encode(array('success' => false, 'message' => 'Forbidden'));
			return;
		}

		if (!$this->ensure_out_of_stock_msg_column()) {
			echo json_encode(array('success' => false, 'message' => 'Out of stock message column is missing.'));
			return;
		}

		$msg = $this->input->post('out_of_stock_msg');
		if ($msg !== NULL) {
			$msg = trim((string)$msg);
			if (mb_strlen($msg) > 2000) {
				$msg = mb_substr($msg, 0, 2000);
			}
		} else {
			$msg = '';
		}

		$first = $this->db->select('id')->from('erp_clients')->limit(1)->get()->row();
		if (!$first) {
			echo json_encode(array('success' => false, 'message' => 'No client found.'));
			return;
		}

		$this->db->where('id', $first->id);
		if ($this->db->update('erp_clients', array('out_of_stock_msg' => $msg))) {
			echo json_encode(array(
				'success' => true,
				'message' => 'Out of stock message updated successfully.',
				'out_of_stock_msg' => $msg
			));
		} else {
			echo json_encode(array('success' => false, 'message' => 'Failed to update message.'));
		}
	}
}
