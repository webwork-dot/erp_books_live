<?php defined('BASEPATH') OR exit('No direct script access allowed');

require_once(APPPATH . 'controllers/Vendor/Vendor_base.php');

/**
 * School set counts and the purchase orders built from them.
 */
class School_requirements extends Vendor_base
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Purchase_in_model');
		$this->load->model('School_requirement_model');
		$this->requireStaffModule('purchase_in');

		if (!$this->checkFeatureAccess('purchase-in-category') && !$this->checkFeatureAccess('purchase-in') && !$this->checkFeatureAccess('purchase_in')) {
			redirect('dashboard');
			return;
		}

		$db_key = !empty($this->db->database) ? (string) $this->db->database : 'default';
		$schema_sess_key = 'school_requirement_schema_' . $db_key;
		if (!$this->session->userdata($schema_sess_key)) {
			$this->Purchase_in_model->ensureTables();
			$this->School_requirement_model->ensure_schema();
			$this->session->set_userdata($schema_sess_key, TRUE);
		}
	}

	public function index()
	{
		if (strtoupper((string) $this->input->method()) === 'POST') {
			$this->save_posted(TRUE);
			return;
		}

		$school_ids = $this->School_requirement_model->normalize_school_ids($this->input->get('school_id'));
		$board_id = (int) $this->input->get('board_id');
		$grade_id = (int) $this->input->get('grade_id');
		$filters = array(
			'search' => trim((string) $this->input->get('search', TRUE)),
			'school_id' => $school_ids,
			'school_ids' => $school_ids,
			'board_id' => $board_id > 0 ? $board_id : '',
			'grade_id' => $grade_id > 0 ? $grade_id : '',
		);
		$per_page = 20;
		$page = max(1, (int) $this->input->get('page'));
		$offset = ($page - 1) * $per_page;
		$period = $this->active_period;
		$vendor_id = $this->ownerId();
		$tab = strtolower(trim((string) $this->input->get('tab'))) === 'excluded' ? 'excluded' : 'booksets';
		$filters = $this->reconcile_requirement_filters($vendor_id, $period['period_key'], $filters);
		$school_ids = $this->School_requirement_model->normalize_school_ids(isset($filters['school_ids']) ? $filters['school_ids'] : $filters['school_id']);
		$filter_options = $this->School_requirement_model->linked_filter_options($vendor_id, $period['period_key'], $filters);
		$total = 0;
		$items = array();
		$active_count = 0;
		$excluded_count = 0;
		if (!empty($school_ids)) {
			$active_filters = $filters;
			$active_filters['list'] = 'included';
			$excluded_filters = $filters;
			$excluded_filters['list'] = 'excluded';
			$active_count = $this->School_requirement_model->count_booksets($vendor_id, $period['period_key'], $active_filters);
			$excluded_count = $this->School_requirement_model->count_booksets($vendor_id, $period['period_key'], $excluded_filters);
			$list_filters = $tab === 'excluded' ? $excluded_filters : $active_filters;
			$total = $tab === 'excluded' ? $excluded_count : $active_count;
			$total_pages = $per_page > 0 ? (int) ceil($total / $per_page) : 1;
			if ($page > $total_pages && $total_pages > 0) {
				$page = $total_pages;
				$offset = ($page - 1) * $per_page;
			}
			$items = $this->School_requirement_model->list_booksets($vendor_id, $period['period_key'], $list_filters, $per_page, $offset);
		}
		$purchase_bookset_ids = array();
		$purchase_page_bookset_ids = array();
		$purchase_inputs = array('products' => array(), 'booksets' => array());
		$purchase_filters = $this->purchase_list_filters();
		$purchase_filter_options = array(
			'publishers' => array(),
			'grades' => array(),
			'booksets' => array(),
			'types' => array(),
		);
		$purchase_warehouses = array();
		if (!empty($school_ids)) {
			$purchase_warehouses = $this->Purchase_in_model->get_warehouses($vendor_id);
			if ($tab !== 'excluded') {
				foreach ($items as $item) {
					$purchase_page_bookset_ids[] = (int) $item['id'];
				}
				$purchase_items = $this->School_requirement_model->list_booksets($vendor_id, $period['period_key'], $active_filters, 0, 0);
				if (!empty($purchase_items)) {
					$sheet = $this->School_requirement_model->purchase_inputs($vendor_id, $purchase_items, (int) $purchase_filters['warehouse_id']);
					$purchase_inputs = array(
						'products' => $sheet['products'],
						'booksets' => $sheet['booksets'],
					);
					$purchase_filter_options = $sheet['filter_options'];
					foreach ($purchase_items as $item) {
						$purchase_bookset_ids[] = (int) $item['id'];
					}
				}
			}
		}
		$total_pages = $per_page > 0 ? (int) ceil($total / $per_page) : 1;

		$data['title'] = 'School Requirements - ' . $this->current_vendor['name'];
		$data['period'] = $period;
		$data['items'] = $items;
		$data['filter_options'] = $filter_options;
		$data['schools'] = $filter_options['schools'];
		$data['filters'] = $filters;
		$data['tab'] = $tab;
		$data['active_count'] = $active_count;
		$data['excluded_count'] = $excluded_count;
		$data['total_items'] = $total;
		$data['current_page'] = $page;
		$data['total_pages'] = max(1, $total_pages);
		$data['purchase_inputs'] = $purchase_inputs;
		$data['purchase_bookset_ids'] = $purchase_bookset_ids;
		$data['purchase_page_bookset_ids'] = $purchase_page_bookset_ids;
		$data['purchase_filters'] = $purchase_filters;
		$data['purchase_filter_options'] = $purchase_filter_options;
		$data['purchase_warehouses'] = $purchase_warehouses;
		$this->render('vendor/purchase_in/requirements/index', $data);
	}

	public function purchase_coverage()
	{
		$keys = $this->input->post('line_key');
		if (!is_array($keys)) {
			$keys = array();
		}
		$coverage = $this->School_requirement_model->coverage_for_keys($this->ownerId(), $keys, (int) $this->input->post('warehouse_id'));
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(array(
				'status' => 'success',
				'coverage' => $coverage,
			)));
	}

	public function review()
	{
		$period = $this->active_period;
		$filters = $this->review_filters('get');
		$preview = $this->School_requirement_model->build_preview($this->ownerId(), $period['period_key'], $filters);
		$data['title'] = 'Review Purchase - ' . $this->current_vendor['name'];
		$data['period'] = $period;
		$data['groups'] = $preview['groups'];
		$data['unassigned'] = $preview['unassigned'];
		$data['covered'] = $preview['covered'];
		$data['lines'] = $preview['lines'];
		$data['filter_options'] = $preview['filter_options'];
		$data['filters'] = $filters;
		$data['companies'] = $this->Purchase_in_model->get_companies($this->ownerId(), TRUE);
		$data['warehouses'] = $this->Purchase_in_model->get_warehouses($this->ownerId());
		$this->render('vendor/purchase_in/requirements/review', $data);
	}

	public function start_po()
	{
		if (strtoupper((string) $this->input->method()) !== 'POST') {
			redirect('purchase-in/requirements');
			return;
		}

		$filters = $this->review_filters('post');
		$posted = $this->input->post('line_key');
		if (!is_array($posted)) {
			$posted = array();
		}
		$wanted = array();
		foreach ($posted as $key) {
			$key = trim((string) $key);
			if ($key !== '') {
				$wanted[$key] = TRUE;
			}
		}
		if (empty($wanted)) {
			$this->start_po_fail('Select at least one product.', $filters);
			return;
		}

		$order_lines = $this->School_requirement_model->school_order_lines($this->ownerId(), $this->active_period['period_key'], $filters);
		$posted_schools = $this->School_requirement_model->normalize_school_ids($this->input->post('school_id'));
		$fallback_school_id = count($posted_schools) === 1 ? (int) $posted_schools[0] : 0;
		$fallback_school_name = '';
		if ($fallback_school_id > 0) {
			$this->load->model('School_model');
			$sch = $this->School_model->getSchoolById($fallback_school_id, $this->ownerId());
			if ($sch && !empty($sch['school_name'])) {
				$fallback_school_name = (string) $sch['school_name'];
			}
		}
		$lines = array();
		foreach ($order_lines as $line) {
			$key = isset($line['line_key']) ? (string) $line['line_key'] : '';
			$product_key = isset($line['product_key']) ? (string) $line['product_key'] : '';
			$matched = ($key !== '' && isset($wanted[$key]));
			if (!$matched && $fallback_school_id > 0 && $product_key !== '' && isset($wanted[$product_key]) && (int) $line['school_id'] === $fallback_school_id) {
				$matched = TRUE;
			}
			if (!$matched) {
				continue;
			}
			$qty = isset($line['qty']) ? (float) $line['qty'] : 0;
			$rate = isset($line['rate']) ? (float) $line['rate'] : 0;
			$school_id = isset($line['school_id']) ? (int) $line['school_id'] : 0;
			$school_name = isset($line['school_name']) ? (string) $line['school_name'] : '';
			if ($school_id <= 0 && $fallback_school_id > 0) {
				$school_id = $fallback_school_id;
				$school_name = $fallback_school_name;
			}
			$lines[] = array(
				'id' => (int) $line['product_id'],
				'product_name' => (string) $line['product_name'],
				'product_type' => (string) $line['product_type'],
				'hsn' => isset($line['hsn']) ? (string) $line['hsn'] : '',
				'gst_percent' => isset($line['gst_percent']) ? (float) $line['gst_percent'] : 0,
				'stock' => isset($line['stock']) ? (float) $line['stock'] : 0,
				'qty' => $qty,
				'rate' => $rate > 0 ? $rate : '',
				'school_id' => $school_id > 0 ? $school_id : '',
				'school_name' => $school_name,
			);
		}
		if (empty($lines)) {
			$this->start_po_fail('Those products are not on this requirement.', $filters);
			return;
		}

		$this->session->set_userdata('requirement_po_lines', $lines);
		if ($this->wants_ajax()) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(array(
					'status' => 'success',
					'redirect' => base_url('purchase-in/orders/add'),
				)));
			return;
		}
		redirect('purchase-in/orders/add');
	}

	public function create_orders()
	{
		if (strtoupper((string) $this->input->method()) !== 'POST') {
			redirect('purchase-in/requirements/review');
			return;
		}

		$company_id = (int) $this->input->post('company_id');
		$warehouse_id = (int) $this->input->post('warehouse_id');
		$expected_date = trim((string) $this->input->post('expected_date'));
		$company = $this->Purchase_in_model->get_company($company_id, $this->ownerId());
		$warehouse = $this->Purchase_in_model->get_warehouse($warehouse_id, $this->ownerId());
		if (!$company || !$warehouse) {
			$this->session->set_flashdata('error', 'Company and warehouse are required.');
			redirect('purchase-in/requirements/review');
			return;
		}

		$posted = $this->input->post('items');
		if (!is_array($posted)) {
			$posted = array();
		}
		$overrides = array();
		foreach ($posted as $row) {
			if (!is_array($row)) {
				continue;
			}
			$product_id = isset($row['product_id']) ? (int) $row['product_id'] : 0;
			if ($product_id <= 0) {
				continue;
			}
			$overrides[$product_id] = array(
				'qty' => isset($row['qty']) ? (float) $row['qty'] : 0,
				'rate' => isset($row['rate']) ? (float) $row['rate'] : 0,
			);
		}

		$period = $this->active_period;
		$preview = $this->School_requirement_model->build_preview($this->ownerId(), $period['period_key']);
		$created = array();
		foreach ($preview['groups'] as $group) {
			$supplier = $this->Purchase_in_model->get_vendor((int) $group['supplier_id'], $this->ownerId());
			if (!$supplier) {
				continue;
			}
			$line_items = array();
			foreach ($group['lines'] as $line) {
				$product_id = (int) $line['product_id'];
				if (!isset($overrides[$product_id])) {
					continue;
				}
				$qty = (float) $overrides[$product_id]['qty'];
				$rate = (float) $overrides[$product_id]['rate'];
				if ($qty <= 0) {
					continue;
				}
				$gst_percent = (float) $line['gst_percent'];
				$basic = round($qty * $rate, 2);
				$gst_amt = round($basic * $gst_percent / 100, 2);
				$line_items[] = array(
					'product_id' => $product_id,
					'product_type' => substr((string) $line['product_type'], 0, 50),
					'product_name' => substr((string) $line['product_name'], 0, 500),
					'hsn' => $line['hsn'] !== '' ? substr((string) $line['hsn'], 0, 50) : NULL,
					'gst_percent' => $gst_percent,
					'qty' => $qty,
					'rate' => $rate,
					'discount' => 0,
					'basic_amount' => $basic,
					'taxable_amount' => $basic,
					'gst_amount' => $gst_amt,
					'line_total' => round($basic + $gst_amt, 2),
				);
			}
			if (empty($line_items)) {
				continue;
			}
			$po_id = $this->insert_purchase_order($company, $warehouse, $supplier, $line_items, $expected_date, $period);
			if ($po_id > 0) {
				$created[] = $po_id;
			}
		}

		if (empty($created)) {
			$this->session->set_flashdata('error', 'No purchase order was created. Enter a quantity above zero for at least one supplied product.');
			redirect('purchase-in/requirements/review');
			return;
		}

		$this->session->set_flashdata('success', count($created) . ' purchase order' . (count($created) === 1 ? '' : 's') . ' created from school requirements.');
		if (count($created) === 1) {
			redirect('purchase-in/orders/view/' . (int) $created[0]);
			return;
		}
		redirect('purchase-in/orders');
	}

	private function reconcile_requirement_filters($vendor_id, $period_key, array $filters)
	{
		for ($pass = 0; $pass < 3; $pass++) {
			$options = $this->School_requirement_model->linked_filter_options($vendor_id, $period_key, $filters);
			$changed = FALSE;
			if (!empty($filters['grade_id']) && !$this->filter_option_exists($options['grades'], $filters['grade_id'])) {
				$filters['grade_id'] = '';
				$changed = TRUE;
			}
			if (!empty($filters['board_id']) && !$this->filter_option_exists($options['boards'], $filters['board_id'])) {
				$filters['board_id'] = '';
				$changed = TRUE;
			}
			$school_ids = $this->School_requirement_model->normalize_school_ids(isset($filters['school_ids']) ? $filters['school_ids'] : (isset($filters['school_id']) ? $filters['school_id'] : array()));
			$kept_schools = array();
			foreach ($school_ids as $school_id) {
				if ($this->filter_option_exists($options['schools'], $school_id)) {
					$kept_schools[] = $school_id;
				}
			}
			if ($kept_schools !== $school_ids) {
				$changed = TRUE;
			}
			$filters['school_ids'] = $kept_schools;
			$filters['school_id'] = $kept_schools;
			if (!$changed) {
				break;
			}
		}
		return $filters;
	}

	private function filter_option_exists(array $rows, $id)
	{
		$id = (int) $id;
		foreach ($rows as $row) {
			if ((int) $row['id'] === $id) {
				return TRUE;
			}
		}
		return FALSE;
	}

	private function review_filters($method)
	{
		$raw_type = $method === 'post'
			? $this->input->post('type', TRUE)
			: $this->input->get('type', TRUE);
		$type = strtolower(trim((string) $raw_type));
		if (!in_array($type, array('textbook', 'notebook', 'stationery'), TRUE)) {
			$type = '';
		}
		$read = $method === 'post'
			? function ($key) { return $this->input->post($key); }
			: function ($key) { return $this->input->get($key); };
		$posted_ids = $read('bookset_ids');
		$bookset_ids = array();
		if (is_array($posted_ids)) {
			foreach ($posted_ids as $bookset_id) {
				$bookset_id = (int) $bookset_id;
				if ($bookset_id > 0) {
					$bookset_ids[$bookset_id] = $bookset_id;
				}
			}
		}
		return array(
			'publisher_id' => (int) $read('publisher_id'),
			'warehouse_id' => (int) $read('warehouse_id'),
			'grade_id' => (int) $read('grade_id'),
			'bookset_id' => (int) $read('bookset_id'),
			'bookset_ids' => array_values($bookset_ids),
			'sets' => $this->School_requirement_model->set_overrides_from_post($read('sets')),
			'type' => $type,
			'return_query' => trim((string) $read('return_query')),
		);
	}

	private function purchase_list_filters()
	{
		$type = strtolower(trim((string) $this->input->get('po_type', TRUE)));
		if (!in_array($type, array('textbook', 'notebook', 'stationery'), TRUE)) {
			$type = '';
		}
		return array(
			'publisher_id' => (int) $this->input->get('po_publisher_id'),
			'warehouse_id' => (int) $this->input->get('po_warehouse_id'),
			'grade_id' => (int) $this->input->get('po_grade_id'),
			'bookset_id' => (int) $this->input->get('po_bookset_id'),
			'type' => $type,
		);
	}

	private function wants_ajax()
	{
		return strtolower((string) $this->input->get_request_header('X-Requested-With')) === 'xmlhttprequest';
	}

	private function start_po_fail($message, array $filters)
	{
		if ($this->wants_ajax()) {
			$this->output
				->set_status_header(400)
				->set_content_type('application/json')
				->set_output(json_encode(array(
					'status' => 'error',
					'message' => $message,
				)));
			return;
		}
		$this->session->set_flashdata('error', $message);
		$this->purchase_list_redirect($filters);
	}

	private function purchase_list_redirect(array $filters)
	{
		$back = isset($filters['return_query']) ? trim((string) $filters['return_query']) : '';
		if ($back !== '') {
			redirect('purchase-in/requirements?' . $back);
			return;
		}
		$this->review_redirect($filters);
	}

	private function review_redirect(array $filters)
	{
		$query = array();
		foreach (array('publisher_id', 'warehouse_id', 'grade_id', 'bookset_id') as $key) {
			if (!empty($filters[$key])) {
				$query[$key] = (int) $filters[$key];
			}
		}
		if (!empty($filters['type'])) {
			$query['type'] = $filters['type'];
		}
		redirect('purchase-in/requirements/review' . ($query ? ('?' . http_build_query($query)) : ''));
	}

	private function save_posted($redirect_review_on_request)
	{
		$sets = $this->input->post('sets');
		$extras = $this->input->post('extras');
		if (!is_array($sets)) {
			$sets = array();
		}
		if (!is_array($extras)) {
			$extras = NULL;
		}
		$saved = $this->School_requirement_model->save_sets($this->ownerId(), $this->active_period['period_key'], $sets, $extras);
		$include_id = (int) $this->input->post('include_bookset');
		$exclude_id = (int) $this->input->post('exclude_bookset');
		$wants_json = strtolower((string) $this->input->get_request_header('X-Requested-With')) === 'xmlhttprequest';
		if ($wants_json && $include_id <= 0 && $exclude_id <= 0) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(array(
					'status' => 'success',
					'saved' => (int) $saved,
				)));
			return;
		}
		if ($include_id > 0 || $exclude_id > 0) {
			$bookset_id = $include_id > 0 ? $include_id : $exclude_id;
			$this->School_requirement_model->set_included($this->ownerId(), $this->active_period['period_key'], $bookset_id, $include_id > 0);
			$this->session->set_flashdata('success', $include_id > 0 ? 'Bookset included in the purchase.' : 'Bookset excluded from the purchase.');
			$back = trim((string) $this->input->post('return_query'));
			redirect('purchase-in/requirements' . ($back !== '' ? ('?' . $back) : ''));
			return;
		}
		$action = (string) $this->input->post('action');
		if ($redirect_review_on_request && $action === 'review') {
			$this->session->set_flashdata('success', 'Set counts saved.');
			$back = trim((string) $this->input->post('return_query'));
			redirect('purchase-in/requirements' . ($back !== '' ? ('?' . $back) : ''));
			return;
		}
		$this->session->set_flashdata('success', 'Saved set counts for ' . (int) $saved . ' bookset' . ($saved === 1 ? '' : 's') . '.');
		$back = trim((string) $this->input->post('return_query'));
		redirect('purchase-in/requirements' . ($back !== '' ? ('?' . $back) : ''));
	}

	private function insert_purchase_order($company, $warehouse, $supplier, array $line_items, $expected_date, $period)
	{
		$basic_total = 0.0;
		$gst_total = 0.0;
		foreach ($line_items as $line) {
			$basic_total += (float) $line['basic_amount'];
			$gst_total += (float) $line['gst_amount'];
		}
		$same_state = TRUE;
		$warehouse_state = !empty($warehouse['state_id']) ? (int) $warehouse['state_id'] : 0;
		if ($warehouse_state <= 0 && !empty($warehouse['school_id'])) {
			$this->load->model('School_model');
			$school = $this->School_model->getSchoolById((int) $warehouse['school_id'], $this->ownerId());
			if ($school && !empty($school['state_id'])) {
				$warehouse_state = (int) $school['state_id'];
			}
		}
		$vendor_state = !empty($supplier['state_id']) ? (int) $supplier['state_id'] : 0;
		if ($warehouse_state > 0 && $vendor_state > 0) {
			$same_state = ($warehouse_state === $vendor_state);
		}
		$cgst = 0.0;
		$sgst = 0.0;
		$igst = 0.0;
		if ($same_state) {
			$cgst = round($gst_total / 2, 2);
			$sgst = round($gst_total - $cgst, 2);
		} else {
			$igst = round($gst_total, 2);
		}
		$suggested = $this->Purchase_in_model->suggest_po_no($this->ownerId());
		$header = array(
			'vendor_id' => $this->ownerId(),
			'po_no' => $suggested['po_no'],
			'fy_label' => $suggested['fy_label'],
			'po_seq' => $suggested['po_seq'],
			'company_id' => (int) $company['id'],
			'warehouse_id' => (int) $warehouse['id'],
			'purchase_vendor_id' => (int) $supplier['id'],
			'po_date' => date('Y-m-d'),
			'expected_date' => $expected_date !== '' ? $expected_date : NULL,
			'without_gst' => 0,
			'direct_purchase' => 0,
			'notes' => 'School requirements ' . (isset($period['label']) ? $period['label'] : $period['period_key']),
			'discount_percent' => 0,
			'discount_amount' => 0,
			'transport_percent' => 0,
			'transport_amount' => 0,
			'other_charges_desc' => NULL,
			'other_charges_amount' => 0,
			'round_off' => 0,
			'apply_round_off' => 0,
			'basic_amount' => round($basic_total, 2),
			'taxable_amount' => round($basic_total, 2),
			'cgst_amount' => $cgst,
			'sgst_amount' => $sgst,
			'igst_amount' => $igst,
			'grand_total' => round($basic_total + $gst_total, 2),
			'status' => 'pending',
		);
		$po_id = (int) $this->Purchase_in_model->create_purchase_order($header, $line_items);
		if ($po_id > 0) {
			$this->Purchase_in_model->log_activity($this->ownerId(), array(
				'entity_type' => 'purchase_order',
				'entity_id' => $po_id,
				'entity_label' => $header['po_no'],
				'action' => 'create',
				'action_label' => 'Purchase order created from school requirements',
				'actor_id' => $this->ownerId(),
				'actor_name' => !empty($this->current_vendor['name']) ? $this->current_vendor['name'] : '',
				'meta' => array(
					'vendor' => $supplier['vendor_name'],
					'lines' => count($line_items),
					'grand_total' => $header['grand_total'],
				),
				'ip_address' => $this->input->ip_address(),
			));
		}
		return $po_id;
	}

	private function ownerId()
	{
		return (int) $this->current_vendor['id'];
	}

	private function render($view, $data)
	{
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['content'] = $this->load->view($view, $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}
}
