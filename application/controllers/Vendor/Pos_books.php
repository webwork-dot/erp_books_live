<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * POS for Books — vendor web counter.
 */

require_once(APPPATH . 'controllers/Vendor/Vendor_base.php');

class Pos_books extends Vendor_base
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Pos_books_model');
		$this->requireStaffModule('pos');

		if (!$this->checkFeatureAccess('pos-books') && !$this->checkFeatureAccess('pos_books')) {
			$msg = 'POS Books is not enabled for this account.';
			$wants_json = $this->input->is_ajax_request()
				|| strtoupper((string)$this->input->method(TRUE)) === 'POST'
				|| (isset($_SERVER['HTTP_ACCEPT']) && stripos((string)$_SERVER['HTTP_ACCEPT'], 'application/json') !== false);
			if ($wants_json) {
				header('Content-Type: application/json; charset=utf-8');
				http_response_code(403);
				echo json_encode(array('status' => '403', 'message' => $msg));
				exit;
			}
			/* App-only staff must never hit web ERP dashboard (triggers App-only loop). */
			if ((int) $this->session->userdata('vendor_staff_app_only') === 1) {
				$this->session->set_flashdata('error', $msg);
				redirect('pos-app', 'refresh');
				return;
			}
			$this->session->set_flashdata('error', $msg);
			redirect('dashboard');
			return;
		}

		// Run schema guard at most once per session per tenant DB, and never on AJAX/POST counter calls
		$db_key = !empty($this->db->database) ? (string)$this->db->database : 'default';
		$schema_flag = 'pos_books_schema_checked_' . $db_key;
		if (!$this->input->is_ajax_request()
			&& strtoupper((string)$this->input->method(TRUE)) === 'GET'
			&& !$this->session->userdata($schema_flag)) {
			$this->Pos_books_model->ensureSchema();
			$this->session->set_userdata($schema_flag, TRUE);
		}
	}

	private function ownerId()
	{
		return (int)$this->current_vendor['id'];
	}

	private function actorId()
	{
		$uid = (int)$this->session->userdata('user_id');
		return $uid > 0 ? $uid : $this->ownerId();
	}

	private function actorName()
	{
		$name = trim((string)$this->session->userdata('vendor_name'));
		if ($name === '' && !empty($this->current_vendor['name'])) {
			$name = (string)$this->current_vendor['name'];
		}
		return $name !== '' ? $name : 'Vendor';
	}

	private function render($view, $data)
	{
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['content'] = $this->load->view($view, $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	private function json_out($payload, $code = 200)
	{
		http_response_code((int)$code);
		header('Content-Type: application/json');
		echo json_encode($payload);
	}

	public function index()
	{
		/* Staff PWA must not skin/override this desktop counter — Sell will be its own screen. */
		$this->session->unset_userdata('pos_app_mode');

		$data['title'] = 'POS for Books - ' . $this->current_vendor['name'];
		$data['locations'] = $this->getPosLocationsForCurrentUser();
		$data['staff_warehouse_locked'] = (!$this->isVendorOwner() && count($data['locations']) === 1);
		$data['schools'] = $this->Pos_books_model->get_schools();
		$data['default_product_image'] = $this->Pos_books_model->get_default_product_image_url();
		$data['pos_app_embed'] = false;
		$app_school = (int)$this->session->userdata('vendor_staff_app_school_id');
		$app_ctype = (string)$this->session->userdata('vendor_staff_app_counter_type');
		$default_school_id = 0;
		$staff_school_locked = false;
		if ($app_ctype === 'school' && $app_school > 0) {
			$default_school_id = $app_school;
			$staff_school_locked = true;
		} else {
			// Stall / store: preselect school linked to the assigned warehouse.
			$wh_ids = array();
			if (!$this->isVendorOwner()) {
				$wh_ids = array_values(array_unique(array_filter(array_map('intval', $this->getStaffWarehouseIds()))));
			}
			if (empty($wh_ids) && !empty($data['locations'][0]['location_ref_id'])) {
				$wh_ids[] = (int)$data['locations'][0]['location_ref_id'];
			}
			$default_school_id = $this->resolve_school_id_for_warehouses($wh_ids);
		}
		$data['default_school_id'] = $default_school_id;
		$data['staff_school_locked'] = $staff_school_locked;

		$this->load->model('Purchase_in_model');
		$filters = $this->Purchase_in_model->get_product_filter_options($this->ownerId());
		$data['pf_publishers'] = isset($filters['publishers']) ? $filters['publishers'] : array();
		$data['pf_boards'] = isset($filters['boards']) ? $filters['boards'] : array();
		$data['pf_grades'] = isset($filters['grades']) ? $filters['grades'] : array();
		$data['pf_ages'] = isset($filters['ages']) ? $filters['ages'] : array();
		$data['pf_st_cats'] = isset($filters['stationery_categories']) ? $filters['stationery_categories'] : array();
		$data['pf_st_brands'] = isset($filters['stationery_brands']) ? $filters['stationery_brands'] : array();
		$data['pf_st_colours'] = isset($filters['stationery_colours']) ? $filters['stationery_colours'] : array();

		$this->load->model('Location_model');
		$data['pos_states'] = $this->Location_model->getAllStates();

		$shipping_charge = 60.00;
		$this->load->model('Vendor_site_settings_model');
		$site = $this->Vendor_site_settings_model->get_settings($this->ownerId());
		if (is_array($site) && isset($site['shipping_charge'])) {
			$shipping_charge = (float)$site['shipping_charge'];
		}
		$data['pos_shipping_charge'] = $shipping_charge;

		$this->load->library('Pos_payment_gateway');
		$data['payment_config'] = $this->pos_payment_gateway->public_config();

		$data['breadcrumb'] = array(
			array('label' => 'POS for Books', 'url' => '#'),
			array('label' => 'Counter', 'active' => TRUE)
		);
		$this->render('vendor/pos_books/counter', $data);
	}

	public function cities()
	{
		$state_id = (int)$this->input->get('state_id');
		$items = array();
		if ($state_id > 0) {
			$this->load->model('Location_model');
			$items = $this->Location_model->getCitiesByState($state_id);
		}
		$this->json_out(array('status' => 'success', 'items' => $items));
	}

	public function customers()
	{
		$q = trim((string)$this->input->get('q'));
		$items = $this->Pos_books_model->search_customers_by_phone($q, 12);
		$this->json_out(array(
			'status' => 'success',
			'items' => $items,
			'count' => count($items)
		));
	}

	public function customer_addresses()
	{
		$user_id = (int)$this->input->get('user_id');
		$items = $user_id > 0 ? $this->Pos_books_model->get_customer_addresses($user_id, 20) : array();
		$this->json_out(array(
			'status' => 'success',
			'items' => $items,
			'count' => count($items)
		));
	}

	public function sales()
	{
		$filters = array(
			'search' => trim((string)$this->input->get('search')),
			'sale_type' => strtolower(trim((string)$this->input->get('sale_type'))),
			'payment_status' => strtolower(trim((string)$this->input->get('payment_status'))),
			'payment_method' => strtolower(trim((string)$this->input->get('payment_method'))),
			'delivery_status' => strtolower(trim((string)$this->input->get('delivery_status'))),
			'delivery_where' => strtolower(trim((string)$this->input->get('delivery_where'))),
			'date_from' => trim((string)$this->input->get('date_from')),
			'date_to' => trim((string)$this->input->get('date_to'))
		);
		$allowed_types = array('order_only', 'order_pay', 'order_deliver_pay', 'counter');
		if (!in_array($filters['sale_type'], $allowed_types, TRUE)) {
			$filters['sale_type'] = '';
		}
		$allowed_pay_status = array('pending', 'paid', 'unpaid', 'failed', 'cancelled', 'canceled', 'success', 'completed');
		if (!in_array($filters['payment_status'], $allowed_pay_status, TRUE)) {
			$filters['payment_status'] = '';
		}
		$allowed_pay_method = array('cash', 'upi', 'card', 'other', 'pending');
		if (!in_array($filters['payment_method'], $allowed_pay_method, TRUE)) {
			$filters['payment_method'] = '';
		}
		$allowed_delivery_status = array('pending', 'processing', 'ready', 'out_for_delivery', 'delivered', 'cancelled');
		if (!in_array($filters['delivery_status'], $allowed_delivery_status, TRUE)) {
			$filters['delivery_status'] = '';
		}
		$allowed_delivery_where = array('school', 'store', 'stall', 'home');
		if (!in_array($filters['delivery_where'], $allowed_delivery_where, TRUE)) {
			$filters['delivery_where'] = '';
		}
		if ($filters['date_from'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $filters['date_from'])) {
			$filters['date_from'] = '';
		}
		if ($filters['date_to'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $filters['date_to'])) {
			$filters['date_to'] = '';
		}

		$this->session->unset_userdata('pos_app_mode');
		$data['pos_app_embed'] = false;

		$data['title'] = 'POS Books Sales - ' . $this->current_vendor['name'];
		$data['filters'] = $filters;
		$data['total_items'] = $this->Pos_books_model->count_sales($filters);
		$data['items'] = $this->Pos_books_model->list_sales(100, 0, $filters);
		$data['breadcrumb'] = array(
			array('label' => 'POS for Books', 'url' => base_url('pos-books')),
			array('label' => 'Sales', 'active' => TRUE)
		);
		$this->render('vendor/pos_books/sales_index', $data);
	}

	public function sales_view($id = 0)
	{
		$sale = $this->Pos_books_model->get_sale((int)$id);
		if (empty($sale)) {
			$this->session->set_flashdata('error', 'Sale not found.');
			redirect('pos-books/sales');
			return;
		}
		$order = isset($sale['order']) ? $sale['order'] : array();
		$ouid = '';
		if (is_array($order) && !empty($order['order_unique_id'])) {
			$ouid = trim((string)$order['order_unique_id']);
		} elseif (is_object($order) && !empty($order->order_unique_id)) {
			$ouid = trim((string)$order->order_unique_id);
		}
		if ($ouid === '') {
			$this->session->set_flashdata('error', 'Order reference missing for this sale.');
			redirect('pos-books/sales');
			return;
		}
		redirect('orders/view/' . rawurlencode($ouid));
	}

	public function search()
	{
		$q = trim((string)$this->input->get('q'));
		$type = trim((string)$this->input->get('type'));
		$location_id = (int)$this->input->get('location_id');
		$limit = $q === '' ? 2000 : 500;
		$filters = array(
			'publisher_id' => (int)$this->input->get('publisher_id'),
			'board_id' => (int)$this->input->get('board_id'),
			'grade_age_type' => trim((string)$this->input->get('grade_age_type')),
			'grade_id' => (int)$this->input->get('grade_id'),
			'age_id' => (int)$this->input->get('age_id'),
			'category_id' => (int)$this->input->get('category_id'),
			'brand_id' => (int)$this->input->get('brand_id'),
			'colour_id' => (int)$this->input->get('colour_id'),
			'notebook_brand_id' => (int)$this->input->get('notebook_brand_id'),
			'in_stock_only' => (int)$this->input->get('in_stock_only') === 1
		);
		$results = $this->Pos_books_model->search_products($q, $location_id, $limit, $type, $filters);
		$this->json_out(array(
			'status' => 'success',
			'items' => $results,
			'count' => count($results)
		));
	}

	public function locations()
	{
		$this->json_out(array(
			'status' => 'success',
			'locations' => $this->getPosLocationsForCurrentUser()
		));
	}

	/**
	 * POS warehouse/stall pickers: owners see all active; staff only assigned ones.
	 *
	 * @return	array
	 */
	/**
	 * Prefer warehouse.school_id, then schools.default_stall_id, then erp_stall_schools.
	 */
	private function resolve_school_id_for_warehouses($wh_ids)
	{
		$wh_ids = array_values(array_unique(array_filter(array_map('intval', (array)$wh_ids))));
		if (empty($wh_ids) || !$this->db->table_exists('erp_purchase_warehouses')) {
			return 0;
		}
		if ($this->db->field_exists('school_id', 'erp_purchase_warehouses')) {
			$row = $this->db->select('school_id')
				->from('erp_purchase_warehouses')
				->where_in('id', $wh_ids)
				->where('school_id IS NOT NULL', null, false)
				->where('school_id >', 0)
				->order_by('id', 'ASC')
				->limit(1)
				->get()
				->row_array();
			if (!empty($row['school_id'])) {
				return (int)$row['school_id'];
			}
		}
		if ($this->db->table_exists('erp_schools') && $this->db->field_exists('default_stall_id', 'erp_schools')) {
			$row = $this->db->select('id')
				->from('erp_schools')
				->where_in('default_stall_id', $wh_ids)
				->order_by('id', 'ASC')
				->limit(1)
				->get()
				->row_array();
			if (!empty($row['id'])) {
				return (int)$row['id'];
			}
		}
		if ($this->db->table_exists('erp_stall_schools')) {
			$row = $this->db->select('school_id')
				->from('erp_stall_schools')
				->where_in('stall_id', $wh_ids)
				->order_by('school_id', 'ASC')
				->limit(1)
				->get()
				->row_array();
			if (!empty($row['school_id'])) {
				return (int)$row['school_id'];
			}
		}
		return 0;
	}

	private function getPosLocationsForCurrentUser()
	{
		$all = $this->Pos_books_model->get_locations();
		if ($this->isVendorOwner()) {
			return $all;
		}

		$staff_wh_ids = array_values(array_unique(array_filter(array_map('intval', $this->getStaffWarehouseIds()))));
		if (empty($staff_wh_ids)) {
			return array();
		}

		$by_ref = array();
		foreach ($all as $loc) {
			$ref = isset($loc['location_ref_id']) ? (int)$loc['location_ref_id'] : 0;
			if ($ref > 0) {
				$by_ref[$ref] = $loc;
			}
		}

		$out = array();
		foreach ($staff_wh_ids as $wid) {
			if (isset($by_ref[$wid])) {
				$out[] = $by_ref[$wid];
				continue;
			}
			// Assigned warehouse missing from catalog — resolve and create inventory location.
			if (!$this->db->table_exists('erp_purchase_warehouses')) {
				continue;
			}
			$w = $this->db
				->select('id, warehouse_name, status')
				->from('erp_purchase_warehouses')
				->where('id', $wid)
				->limit(1)
				->get()
				->row_array();
			// Staff assignment wins over inactive flag so POS is not left blank.
			if (empty($w)) {
				continue;
			}
			$lid = $this->Pos_books_model->get_or_create_warehouse_location_id($wid, (string)$w['warehouse_name']);
			if ($lid <= 0) {
				continue;
			}
			$out[] = array(
				'id' => $lid,
				'name' => (string)$w['warehouse_name'],
				'location_type' => 'warehouse',
				'location_ref_id' => $wid
			);
		}
		return $out;
	}

	public function schools()
	{
		$this->json_out(array(
			'status' => 'success',
			'schools' => $this->Pos_books_model->get_schools()
		));
	}

	public function boards()
	{
		$school_id = (int)$this->input->get('school_id');
		$this->json_out(array(
			'status' => 'success',
			'boards' => $this->Pos_books_model->get_boards($school_id)
		));
	}

	public function grades()
	{
		$school_id = (int)$this->input->get('school_id');
		$board_id = (int)$this->input->get('board_id');
		$this->json_out(array(
			'status' => 'success',
			'grades' => $this->Pos_books_model->get_grades($school_id, $board_id)
		));
	}

	public function booksets()
	{
		$school_id = (int)$this->input->get('school_id');
		$board_id = (int)$this->input->get('board_id');
		$grade_id = (int)$this->input->get('grade_id');
		$location_id = (int)$this->input->get('location_id');
		$q = trim((string)$this->input->get('q'));
		$has_products_raw = $this->input->get('has_products');
		$has_products = null;
		if ($has_products_raw === '0' || $has_products_raw === '1' || $has_products_raw === 0 || $has_products_raw === 1) {
			$has_products = (int)$has_products_raw;
		}
		$this->json_out(array(
			'status' => 'success',
			'items' => $this->Pos_books_model->search_booksets($school_id, $board_id, $grade_id, $q, $has_products, $location_id),
			'school_required' => $school_id <= 0 ? 1 : 0
		));
	}

	public function bookset_detail($id = 0)
	{
		$location_id = (int)$this->input->get('location_id');
		$detail = $this->Pos_books_model->get_bookset_detail((int)$id, $location_id);
		if (empty($detail)) {
			$this->json_out(array('status' => 'error', 'message' => 'Bookset not found.'), 404);
			return;
		}
		$this->json_out(array('status' => 'success', 'item' => $detail));
	}

	public function checkout()
	{
		if (strtoupper((string)$this->input->method(TRUE)) !== 'POST') {
			$this->json_out(array('status' => 'error', 'message' => 'POST required.'), 405);
			return;
		}

		$raw = $this->input->raw_input_stream;
		$payload = json_decode($raw, TRUE);
		if (!is_array($payload)) {
			$payload = $this->input->post(NULL, TRUE);
			if (!is_array($payload)) {
				$payload = array();
			}
			if (isset($payload['items']) && is_string($payload['items'])) {
				$decoded = json_decode($payload['items'], TRUE);
				$payload['items'] = is_array($decoded) ? $decoded : array();
			}
		}

		if (!isset($payload['actor_name']) || trim((string)$payload['actor_name']) === '') {
			$payload['actor_name'] = $this->actorName();
		}
		if (!isset($payload['order_prefix']) || trim((string)$payload['order_prefix']) === '') {
			$this->load->model('Vendor_site_settings_model');
			$prefixes = $this->Vendor_site_settings_model->get_numbering_prefixes($this->ownerId(), $this->current_vendor);
			$payload['order_prefix'] = !empty($prefixes['pos_order_prefix'])
				? $prefixes['pos_order_prefix']
				: $this->Pos_books_model->get_order_unique_prefix($this->current_vendor);
		}
		$result = $this->Pos_books_model->checkout($this->ownerId(), $this->actorId(), $payload);
		if (isset($result['status']) && $result['status'] === 'success'
			&& !empty($result['awaiting_online_payment']) && !empty($result['order_id'])) {
			$this->load->library('Pos_payment_gateway');
			$order = $this->db->where('id', (int)$result['order_id'])->get('tbl_order_details')->row_array();
			if (!empty($order)) {
				$cfg = $this->pos_payment_gateway->config();
				$method = !empty($cfg['checkout_method']) ? $cfg['checkout_method'] : '';
				$init = $this->pos_payment_gateway->initiate($order, array(
					'return_url' => ($method === 'hdfc')
						? site_url('pos-books/hdfc-return')
						: site_url('pos-books/ccavenue-return'),
					'cancel_url' => site_url('pos-books/ccavenue-cancel')
				));
				if (empty($init['success'])) {
					$result['status'] = 'error';
					$result['message'] = !empty($init['message']) ? $init['message'] : 'Could not start online payment.';
					$this->json_out($result, 400);
					return;
				}
				$result['payment'] = isset($init['payment']) ? $init['payment'] : array();
				$result['gateway'] = isset($init['gateway']) ? $init['gateway'] : '';
			}
		}
		$code = (isset($result['status']) && $result['status'] === 'success') ? 200 : 400;
		$this->json_out($result, $code);
	}

	/**
	 * Load unpaid order for collect/mark payment UI.
	 * GET ?order=KIR1641  or  ?order_id=1641
	 */
	public function pending_order()
	{
		$ref = trim((string)$this->input->get('order'));
		if ($ref === '') {
			$ref = trim((string)$this->input->get('order_id'));
		}
		$location_id = (int)$this->input->get('location_id');
		$result = $this->Pos_books_model->get_pending_for_payment($ref, $location_id);
		if (empty($result)) {
			$this->json_out(array('status' => 'error', 'message' => 'Order not found.'), 404);
			return;
		}
		$code = (isset($result['status']) && $result['status'] === 'success') ? 200 : 400;
		$this->json_out($result, $code);
	}

	/**
	 * Mark pending payment as collected (shared by POS counter + orders/view).
	 */
	public function mark_payment()
	{
		if (strtoupper((string)$this->input->method(TRUE)) !== 'POST') {
			$this->json_out(array('status' => 'error', 'message' => 'POST required.'), 405);
			return;
		}
		$raw = $this->input->raw_input_stream;
		$payload = json_decode($raw, TRUE);
		if (!is_array($payload)) {
			$payload = $this->input->post(NULL, TRUE);
			if (!is_array($payload)) {
				$payload = array();
			}
		}
		if (!isset($payload['actor_name']) || trim((string)$payload['actor_name']) === '') {
			$payload['actor_name'] = $this->actorName();
		}
		$result = $this->Pos_books_model->mark_payment($this->ownerId(), $this->actorId(), $payload);
		$code = (isset($result['status']) && $result['status'] === 'success') ? 200 : 400;
		$this->json_out($result, $code);
	}

	/**
	 * Load New Order for POS edit (paid or pending). GET ?order=KIR1642
	 */
	public function edit_order()
	{
		$ref = trim((string)$this->input->get('order'));
		if ($ref === '') {
			$ref = trim((string)$this->input->get('order_id'));
		}
		$location_id = (int)$this->input->get('location_id');
		$result = $this->Pos_books_model->get_order_for_edit($ref, $location_id);
		if (empty($result)) {
			$this->json_out(array('status' => 'error', 'message' => 'Order not found.'), 404);
			return;
		}
		$code = (isset($result['status']) && $result['status'] === 'success') ? 200 : 400;
		$this->json_out($result, $code);
	}

	/**
	 * Save edits to an existing New Order (same order_unique_id, no stock).
	 */
	public function update_order()
	{
		if (strtoupper((string)$this->input->method(TRUE)) !== 'POST') {
			$this->json_out(array('status' => 'error', 'message' => 'POST required.'), 405);
			return;
		}
		$raw = $this->input->raw_input_stream;
		$payload = json_decode($raw, TRUE);
		if (!is_array($payload)) {
			$payload = $this->input->post(NULL, TRUE);
			if (!is_array($payload)) {
				$payload = array();
			}
			if (isset($payload['items']) && is_string($payload['items'])) {
				$decoded = json_decode($payload['items'], TRUE);
				$payload['items'] = is_array($decoded) ? $decoded : array();
			}
		}
		if (!isset($payload['actor_name']) || trim((string)$payload['actor_name']) === '') {
			$payload['actor_name'] = $this->actorName();
		}
		$result = $this->Pos_books_model->update_order($this->ownerId(), $this->actorId(), $payload);
		$code = (isset($result['status']) && $result['status'] === 'success') ? 200 : 400;
		$this->json_out($result, $code);
	}

	/**
	 * Start online payment for an existing unpaid POS order (collect mode).
	 */
	public function initiate_online()
	{
		if (strtoupper((string)$this->input->method(TRUE)) !== 'POST') {
			$this->json_out(array('status' => 'error', 'message' => 'POST required.'), 405);
			return;
		}
		$raw = $this->input->raw_input_stream;
		$payload = json_decode($raw, TRUE);
		if (!is_array($payload)) {
			$payload = $this->input->post(NULL, TRUE);
			if (!is_array($payload)) {
				$payload = array();
			}
		}
		$ref = '';
		if (!empty($payload['order_unique_id'])) {
			$ref = trim((string)$payload['order_unique_id']);
		} elseif (!empty($payload['order_id'])) {
			$ref = (string)(int)$payload['order_id'];
		}
		$pending = $this->Pos_books_model->get_pending_for_payment($ref);
		if (empty($pending) || (isset($pending['status']) && $pending['status'] === 'error') || empty($pending['order'])) {
			$this->json_out(array(
				'status' => 'error',
				'message' => !empty($pending['message']) ? $pending['message'] : 'Order not found or not awaiting payment.'
			), 400);
			return;
		}
		$order = $pending['order'];
		// Preserve sale_mode intent for finalize
		$sale_mode = 'order_pay';
		$delivery_mode = isset($pending['delivery_mode']) ? $pending['delivery_mode'] : 'store';
		$existing = array();
		if (!empty($order['payment_response'])) {
			$decoded = json_decode((string)$order['payment_response'], TRUE);
			if (is_array($decoded)) {
				$existing = $decoded;
				if (!empty($decoded['sale_mode'])) {
					$sale_mode = $decoded['sale_mode'];
				}
			}
		}
		$meta = array_merge($existing, array(
			'channel' => 'online',
			'sale_mode' => $sale_mode,
			'delivery_mode' => $delivery_mode,
			'awaiting_payment' => TRUE
		));
		if ($this->db->field_exists('payment_response', 'tbl_order_details')) {
			$this->db->where('id', (int)$order['id'])->update('tbl_order_details', array(
				'payment_response' => json_encode($meta)
			));
			$order['payment_response'] = json_encode($meta);
		}

		$this->load->library('Pos_payment_gateway');
		$method = '';
		$cfg = $this->pos_payment_gateway->config();
		$method = !empty($cfg['checkout_method']) ? $cfg['checkout_method'] : '';
		$opts = array(
			'return_url' => ($method === 'hdfc')
				? site_url('pos-books/hdfc-return')
				: site_url('pos-books/ccavenue-return'),
			'cancel_url' => site_url('pos-books/ccavenue-cancel')
		);
		$init = $this->pos_payment_gateway->initiate($order, $opts);
		if (empty($init['success'])) {
			$this->json_out(array(
				'status' => 'error',
				'message' => !empty($init['message']) ? $init['message'] : 'Could not start online payment.'
			), 400);
			return;
		}
		$this->json_out(array(
			'status' => 'success',
			'order_id' => (int)$order['id'],
			'order_unique_id' => (string)$order['order_unique_id'],
			'payable_amt' => isset($order['payable_amt']) ? (float)$order['payable_amt'] : 0,
			'gateway' => isset($init['gateway']) ? $init['gateway'] : '',
			'payment' => isset($init['payment']) ? $init['payment'] : array()
		));
	}

	public function verify_razorpay()
	{
		if (strtoupper((string)$this->input->method(TRUE)) !== 'POST') {
			$this->json_out(array('status' => 'error', 'message' => 'POST required.'), 405);
			return;
		}
		$raw = $this->input->raw_input_stream;
		$payload = json_decode($raw, TRUE);
		if (!is_array($payload)) {
			$payload = $this->input->post(NULL, TRUE);
			if (!is_array($payload)) {
				$payload = array();
			}
		}
		$this->load->library('Pos_payment_gateway');
		$verified = $this->pos_payment_gateway->verify_razorpay(
			isset($payload['razorpay_order_id']) ? $payload['razorpay_order_id'] : '',
			isset($payload['razorpay_payment_id']) ? $payload['razorpay_payment_id'] : '',
			isset($payload['razorpay_signature']) ? $payload['razorpay_signature'] : ''
		);
		if (empty($verified['success'])) {
			$this->json_out(array(
				'status' => 'error',
				'message' => !empty($verified['message']) ? $verified['message'] : 'Verification failed.'
			), 400);
			return;
		}
		$result = $this->Pos_books_model->finalize_online_payment(
			$this->ownerId(),
			$this->actorId(),
			(int)$verified['order']['id'],
			'razorpay',
			isset($verified['payment_id']) ? $verified['payment_id'] : '',
			isset($verified['raw']) ? $verified['raw'] : array(),
			$this->actorName()
		);
		$code = (isset($result['status']) && $result['status'] === 'success') ? 200 : 400;
		$this->json_out($result, $code);
	}

	public function ccavenue_pay()
	{
		$this->load->library('Pos_payment_gateway');
		$redir = $this->pos_payment_gateway->redirect_ccavenue_from_post($this->input->post(NULL, TRUE));
		if (empty($redir['success'])) {
			show_error(!empty($redir['message']) ? $redir['message'] : 'CCAvenue error', 500);
			return;
		}
		redirect($redir['url']);
	}

	public function ccavenue_return()
	{
		$this->load->library('Pos_payment_gateway');
		$encResp = $this->input->post('encResp');
		$parsed = $this->pos_payment_gateway->parse_ccavenue_response($encResp);
		if (empty($parsed['success'])) {
			$this->session->set_flashdata('error_message', !empty($parsed['message']) ? $parsed['message'] : 'Payment failed.');
			redirect('pos-books');
			return;
		}
		$result = $this->Pos_books_model->finalize_online_payment(
			$this->ownerId(),
			$this->actorId(),
			(int)$parsed['order']['id'],
			'ccavenue',
			isset($parsed['payment_id']) ? $parsed['payment_id'] : '',
			isset($parsed['raw']) ? $parsed['raw'] : array(),
			$this->actorName()
		);
		if (isset($result['status']) && $result['status'] === 'success') {
			$this->session->set_flashdata('success_message', 'Online payment successful for #' . $result['order_unique_id']);
			redirect('pos-books/sales/view/' . (int)$result['order_id']);
			return;
		}
		$this->session->set_flashdata('error_message', !empty($result['message']) ? $result['message'] : 'Could not finalize payment.');
		redirect('pos-books');
	}

	public function ccavenue_cancel()
	{
		$this->session->set_flashdata('error_message', 'CCAvenue payment was cancelled.');
		redirect('pos-books');
	}

	public function hdfc_return()
	{
		$order_unique_id = $this->input->get('order_id');
		if ($order_unique_id === NULL || $order_unique_id === '') {
			$order_unique_id = $this->input->post('order_id');
		}
		$order_unique_id = trim((string)$order_unique_id);
		if ($order_unique_id === '') {
			$this->session->set_flashdata('error_message', 'Missing HDFC order reference.');
			redirect('pos-books');
			return;
		}
		$order = $this->db->where('order_unique_id', $order_unique_id)->get('tbl_order_details')->row_array();
		$user_id = !empty($order['user_id']) ? (int)$order['user_id'] : 0;
		$this->load->library('Pos_payment_gateway');
		$verified = $this->pos_payment_gateway->verify_hdfc_status($order_unique_id, $user_id);
		if (empty($verified['success'])) {
			$this->session->set_flashdata('error_message', !empty($verified['message']) ? $verified['message'] : 'HDFC payment not completed.');
			redirect('pos-books');
			return;
		}
		$result = $this->Pos_books_model->finalize_online_payment(
			$this->ownerId(),
			$this->actorId(),
			(int)$verified['order']['id'],
			'hdfc',
			isset($verified['payment_id']) ? $verified['payment_id'] : '',
			isset($verified['raw']) ? $verified['raw'] : array(),
			$this->actorName()
		);
		if (isset($result['status']) && $result['status'] === 'success') {
			$this->session->set_flashdata('success_message', 'Online payment successful for #' . $result['order_unique_id']);
			redirect('pos-books/sales/view/' . (int)$result['order_id']);
			return;
		}
		$this->session->set_flashdata('error_message', !empty($result['message']) ? $result['message'] : 'Could not finalize payment.');
		redirect('pos-books');
	}
}
