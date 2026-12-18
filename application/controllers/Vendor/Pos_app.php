<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Staff POS PWA shell — dashboard, scan, order detail, orders list.
 * Reuses Orders + Pos_books APIs; mockup-inspired mobile/tablet UI.
 */

require_once(APPPATH . 'controllers/Vendor/Vendor_base.php');

class Pos_app extends Vendor_base
{
	public function __construct()
	{
		parent::__construct();
		$this->requireStaffModule('pos');

		if (!$this->checkFeatureAccess('pos-books') && !$this->checkFeatureAccess('pos_books')) {
			$msg = 'POS Books is not enabled for this account.';
			if ($this->input->is_ajax_request() || strtoupper((string)$this->input->method(TRUE)) === 'POST') {
				header('Content-Type: application/json; charset=utf-8');
				http_response_code(403);
				echo json_encode(array('status' => '403', 'message' => $msg));
				exit;
			}
			$this->session->set_flashdata('error', $msg);
			/* Never send App-only staff to web ERP dashboard. */
			show_error($msg, 403, 'POS unavailable');
			return;
		}

		$this->load->model('Order_model');
		$this->load->model('Pos_books_model');
		$this->session->set_userdata('pos_app_mode', 1);
	}

	private function staff_display_name()
	{
		$name = trim((string)$this->session->userdata('vendor_staff_name'));
		if ($name === '') {
			$name = trim((string)$this->session->userdata('vendor_name'));
		}
		if ($name === '' && !empty($this->current_vendor['name'])) {
			$name = (string)$this->current_vendor['name'];
		}
		return $name !== '' ? $name : 'Staff';
	}

	private function vendor_logo_url()
	{
		if (empty($this->current_vendor['logo'])) {
			return '';
		}
		$rel = ltrim(str_replace('\\', '/', (string)$this->current_vendor['logo']), '/');
		if ($rel !== '' && is_file(FCPATH . $rel)) {
			return base_url($rel);
		}
		return '';
	}

	/** Home-screen / PWA icon: vendor favicon → logo → default POS icon. */
	private function vendor_app_icon_url()
	{
		if (function_exists('get_vendor_favicon_url')) {
			$fav = (string)get_vendor_favicon_url();
			$fallback = base_url('assets/template/img/favicon.png');
			if ($fav !== '' && $fav !== $fallback) {
				return $fav;
			}
			// Still prefer real vendor favicon file even if helper fell through to default path that exists
			if (!empty($this->current_vendor['favicon'])) {
				$rel = ltrim(str_replace('\\', '/', (string)$this->current_vendor['favicon']), '/');
				if ($rel !== '' && is_file(FCPATH . $rel)) {
					return base_url($rel);
				}
			}
			if ($fav !== '') {
				return $fav;
			}
		}
		$logo = $this->vendor_logo_url();
		if ($logo !== '') {
			return $logo;
		}
		return base_url('assets/img/pos-app-icon-192.png');
	}

	private function icon_mime_from_url($url)
	{
		$path = strtolower(parse_url((string)$url, PHP_URL_PATH));
		if (substr($path, -4) === '.svg') {
			return 'image/svg+xml';
		}
		if (substr($path, -4) === '.jpg' || substr($path, -5) === '.jpeg') {
			return 'image/jpeg';
		}
		if (substr($path, -4) === '.gif') {
			return 'image/gif';
		}
		if (substr($path, -4) === '.webp') {
			return 'image/webp';
		}
		if (substr($path, -4) === '.ico') {
			return 'image/x-icon';
		}
		return 'image/png';
	}

	private function location_place_name()
	{
		$wh_ids = $this->getStaffWarehouseIds();
		$name = '';
		if (!empty($wh_ids) && $this->db->table_exists('erp_purchase_warehouses')) {
			$row = $this->db->select('warehouse_name')
				->from('erp_purchase_warehouses')
				->where('id', (int)$wh_ids[0])
				->limit(1)
				->get()
				->row_array();
			if (!empty($row['warehouse_name'])) {
				$name = (string)$row['warehouse_name'];
			}
		}
		$type = (string)$this->session->userdata('vendor_staff_app_counter_type');
		$school_id = (int)$this->session->userdata('vendor_staff_app_school_id');
		if ($type === 'school' && $school_id > 0 && $this->db->table_exists('erp_schools')) {
			$s = $this->db->select('school_name')
				->from('erp_schools')
				->where('id', $school_id)
				->limit(1)
				->get()
				->row_array();
			if (!empty($s['school_name'])) {
				$name = (string)$s['school_name'];
			}
		}
		if ($name === '' && !empty($this->current_vendor['name'])) {
			$name = (string)$this->current_vendor['name'];
		}
		return $name;
	}

	private function location_type_key()
	{
		$type = strtolower(trim((string)$this->session->userdata('vendor_staff_app_counter_type')));
		if (in_array($type, array('store', 'stall', 'school'), true)) {
			return $type;
		}
		return 'store';
	}

	private function location_type_label()
	{
		$map = array('store' => 'At Store', 'stall' => 'At Stall', 'school' => 'At School');
		$key = $this->location_type_key();
		return isset($map[$key]) ? $map[$key] : 'At Store';
	}

	private function location_label()
	{
		$place = $this->location_place_name();
		$prefix = $this->location_type_label();
		return $place !== '' ? ($prefix . ' · ' . $place) : $prefix;
	}

	private function waiting_badge_count()
	{
		if (!$this->db->table_exists('tbl_order_details')) {
			return 0;
		}
		$row = $this->db->query(
			"SELECT COUNT(*) AS c FROM tbl_order_details
			 WHERE IFNULL(order_status,'') NOT IN ('5')
			   AND (
				 LOWER(IFNULL(payment_status,'')) NOT IN ('success','paid','captured')
				 OR IFNULL(order_status,'') NOT IN ('4')
			   )"
		)->row_array();
		return $row ? (int)$row['c'] : 0;
	}

	private function shell_context($page)
	{
		$primary = !empty($this->current_vendor['sidebar_color']) ? (string)$this->current_vendor['sidebar_color'] : '';
		if ($primary === '' || $primary === 'custom') {
			$primary = '#14548f';
		}
		return array(
			'page' => $page,
			'staff_name' => $this->staff_display_name(),
			'vendor_logo' => $this->vendor_logo_url(),
			'vendor_app_icon' => $this->vendor_app_icon_url(),
			'location_label' => $this->location_label(),
			'location_type' => $this->location_type_key(),
			'location_type_label' => $this->location_type_label(),
			'location_place_name' => $this->location_place_name(),
			'app_counter_type' => (string)$this->session->userdata('vendor_staff_app_counter_type'),
			'app_school_id' => (int)$this->session->userdata('vendor_staff_app_school_id'),
			'theme_primary' => $primary,
			'nav_active' => $page,
			'waiting_count' => $this->waiting_badge_count(),
			'scan_lookup_url' => base_url('orders/scan_lookup'),
		);
	}

	private function render_shell($view, $data = array())
	{
		$page = isset($data['page']) ? (string)$data['page'] : 'dashboard';
		$data = array_merge($this->shell_context($page), $data);
		$data['current_vendor'] = $this->current_vendor;
		$data['is_owner'] = $this->isVendorOwner();
		$data['pos_app_base'] = base_url('pos-app');
		$data['body_html'] = $this->load->view($view, $data, TRUE);
		$this->load->view('vendor/pos_app/layout', $data);
	}

	/**
	 * One pending-delivery card per channel this staff can open.
	 */
	private function home_metrics()
	{
		$empty = array(
			'total' => 0, 'pending' => 0, 'paid' => 0,
			'total_amt' => 0.0, 'pending_amt' => 0.0, 'paid_amt' => 0.0,
		);
		$cards = array();
		foreach ($this->orders_channels_allowed() as $key => $def) {
			$scope = $this->orders_scope_sql_for_type($key, 'd');
			$cards[] = array(
				'key' => $key,
				'label' => $def['label'],
				'href' => base_url('pos-app/orders?type=' . rawurlencode($key)),
				'stats' => $this->home_channel_stats($scope),
			);
		}
		return array(
			'delivery_cards' => $cards,
			'delivery_stats' => isset($cards[0]['stats']) ? $cards[0]['stats'] : $empty,
		);
	}

	/**
	 * Undelivered orders in one channel: count plus ₹ paid vs ₹ still due.
	 *
	 * @param	string	$scope_sql
	 * @return	array
	 */
	private function home_channel_stats($scope_sql)
	{
		$stats = array(
			'total' => 0, 'pending' => 0, 'paid' => 0,
			'total_amt' => 0.0, 'pending_amt' => 0.0, 'paid_amt' => 0.0,
		);
		if (!$this->db->table_exists('tbl_order_details')) {
			return $stats;
		}

		$amt_expr = 'COALESCE(NULLIF(d.payable_amt, 0), NULLIF(d.total_amt, 0), 0)';
		if (!$this->db->field_exists('payable_amt', 'tbl_order_details')) {
			$amt_expr = $this->db->field_exists('total_amt', 'tbl_order_details')
				? 'COALESCE(d.total_amt, 0)'
				: '0';
		} elseif (!$this->db->field_exists('total_amt', 'tbl_order_details')) {
			$amt_expr = 'COALESCE(d.payable_amt, 0)';
		}

		$is_paid = "LOWER(TRIM(IFNULL(d.payment_status,''))) IN ('success','paid','captured')";
		$undelivered = "IFNULL(d.order_status,'') NOT IN ('4','5')";
		$scope_sql = (string)$scope_sql;

		$sql = "SELECT
				COUNT(*) AS total,
				SUM(CASE WHEN x.is_paid = 0 THEN 1 ELSE 0 END) AS pending,
				SUM(CASE WHEN x.is_paid = 1 THEN 1 ELSE 0 END) AS paid,
				COALESCE(SUM(x.amt), 0) AS total_amt,
				COALESCE(SUM(CASE WHEN x.is_paid = 0 THEN x.amt ELSE 0 END), 0) AS pending_amt,
				COALESCE(SUM(CASE WHEN x.is_paid = 1 THEN x.amt ELSE 0 END), 0) AS paid_amt
			FROM (
				SELECT
					d.id,
					CASE WHEN {$is_paid} THEN 1 ELSE 0 END AS is_paid,
					{$amt_expr} AS amt
				FROM tbl_order_details d
				WHERE {$undelivered}
					AND EXISTS (SELECT 1 FROM tbl_order_items oi WHERE oi.order_id = d.id)
					{$scope_sql}
				GROUP BY d.id
			) x";
		$row = $this->db->query($sql)->row_array();
		if ($row) {
			$stats = array(
				'total' => (int)$row['total'],
				'pending' => (int)$row['pending'],
				'paid' => (int)$row['paid'],
				'total_amt' => (float)$row['total_amt'],
				'pending_amt' => (float)$row['pending_amt'],
				'paid_amt' => (float)$row['paid_amt'],
			);
		}
		return $stats;
	}

	public function index()
	{
		$m = $this->home_metrics();
		$data = array_merge($m, array(
			'title' => 'POS',
			'page' => 'home',
			'nav_active' => 'home',
			'scan_lookup_url' => base_url('orders/scan_lookup'),
		));
		$this->render_shell('vendor/pos_app/dashboard', $data);
	}

	/**
	 * Schools linked to stall/warehouse IDs (warehouse.school_id, default_stall_id, erp_stall_schools).
	 *
	 * @param	array	$wh_ids
	 * @return	int[]
	 */
	private function school_ids_for_warehouses($wh_ids)
	{
		$wh_ids = array_values(array_unique(array_filter(array_map('intval', (array)$wh_ids))));
		$ids = array();
		if (empty($wh_ids) || !$this->db->table_exists('erp_purchase_warehouses')) {
			return $ids;
		}
		if ($this->db->field_exists('school_id', 'erp_purchase_warehouses')) {
			$rows = $this->db->select('school_id')
				->from('erp_purchase_warehouses')
				->where_in('id', $wh_ids)
				->where('school_id IS NOT NULL', null, false)
				->where('school_id >', 0)
				->get()
				->result_array();
			foreach ($rows as $row) {
				$ids[] = (int)$row['school_id'];
			}
		}
		if ($this->db->table_exists('erp_schools') && $this->db->field_exists('default_stall_id', 'erp_schools')) {
			$rows = $this->db->select('id')
				->from('erp_schools')
				->where_in('default_stall_id', $wh_ids)
				->get()
				->result_array();
			foreach ($rows as $row) {
				$ids[] = (int)$row['id'];
			}
		}
		if ($this->db->table_exists('erp_stall_schools')) {
			$rows = $this->db->select('school_id')
				->from('erp_stall_schools')
				->where_in('stall_id', $wh_ids)
				->get()
				->result_array();
			foreach ($rows as $row) {
				$ids[] = (int)$row['school_id'];
			}
		}
		return array_values(array_unique(array_filter($ids)));
	}

	/**
	 * Standalone Sell screen (catalog + scroll checkout). Does not use pos-books counter UI.
	 */
	public function sell()
	{
		$app_school = (int)$this->session->userdata('vendor_staff_app_school_id');
		$app_ctype = $this->location_type_key();
		$default_school_id = 0;
		$staff_school_locked = false;
		$allowed_school_ids = null; // null = all schools (unrestricted owner)
		$wh_ids = $this->getStaffWarehouseIds();

		if ($app_ctype === 'school' && $app_school > 0) {
			$default_school_id = $app_school;
			$allowed_school_ids = array($app_school);
			$staff_school_locked = true;
		} elseif (!empty($wh_ids)) {
			/* Stall/store staff: only schools assigned to their warehouse(s) */
			$allowed_school_ids = $this->school_ids_for_warehouses($wh_ids);
			if (!empty($allowed_school_ids)) {
				$default_school_id = (int)$allowed_school_ids[0];
				$staff_school_locked = (count($allowed_school_ids) === 1);
			}
		} elseif ($app_school > 0) {
			$default_school_id = $app_school;
			$allowed_school_ids = array($app_school);
			$staff_school_locked = true;
		}

		$shipping_charge = 60.00;
		$this->load->model('Vendor_site_settings_model');
		$owner_id = !empty($this->current_vendor['id']) ? (int)$this->current_vendor['id'] : 0;
		$site = $this->Vendor_site_settings_model->get_settings($owner_id);
		if (is_array($site) && isset($site['shipping_charge'])) {
			$shipping_charge = (float)$site['shipping_charge'];
		}

		$schools_all = $this->Pos_books_model->get_schools();
		$schools = array();
		if (is_array($schools_all)) {
			foreach ($schools_all as $s) {
				$sid = (int)$s['id'];
				if ($allowed_school_ids !== null && !in_array($sid, $allowed_school_ids, true)) {
					continue;
				}
				$schools[] = array(
					'id' => $sid,
					'school_name' => isset($s['school_name']) ? (string)$s['school_name'] : '',
					/* 0=pay later only, 1=pay online only, 2=both */
					'is_payment_required' => isset($s['is_payment_required']) ? (int)$s['is_payment_required'] : 1,
				);
			}
		}

		// If filter emptied list but we have an allowed id, keep a stub so UI can show it
		if (empty($schools) && $default_school_id > 0) {
			$name = '';
			if (is_array($schools_all)) {
				foreach ($schools_all as $s) {
					if ((int)$s['id'] === $default_school_id) {
						$name = isset($s['school_name']) ? (string)$s['school_name'] : '';
						break;
					}
				}
			}
			$schools[] = array('id' => $default_school_id, 'school_name' => $name !== '' ? $name : ('School #' . $default_school_id));
		}

		$default_school_name = '';
		foreach ($schools as $s) {
			if ((int)$s['id'] === $default_school_id) {
				$default_school_name = (string)$s['school_name'];
				break;
			}
		}
		if ($default_school_id <= 0 && count($schools) === 1) {
			$default_school_id = (int)$schools[0]['id'];
			$default_school_name = (string)$schools[0]['school_name'];
			$staff_school_locked = true;
		}

		$this->load->library('Pos_payment_gateway');
		$payment_config = $this->pos_payment_gateway->public_config();

		$data = array(
			'title' => 'Sell',
			'page' => 'sell',
			'nav_active' => 'sell',
			'pos_vendor_id' => (int)$this->current_vendor['id'],
			'default_school_id' => $default_school_id,
			'default_school_name' => $default_school_name,
			'staff_school_locked' => $staff_school_locked,
			'sell_schools' => $schools,
			'sell_schools_scoped' => ($allowed_school_ids !== null),
			'pos_shipping_charge' => $shipping_charge,
			'placeholder_image' => function_exists('vendor_product_fallback_image_url')
				? vendor_product_fallback_image_url()
				: base_url('assets/template/img/favicon.png'),
			'scan_lookup_url' => base_url('orders/scan_lookup'),
			'payment_config' => is_array($payment_config) ? $payment_config : array('configured' => false),
			'collect_order' => trim((string)$this->input->get('collect')),
			'edit_order' => trim((string)$this->input->get('edit')),
		);
		$this->render_shell('vendor/pos_app/sell', $data);
	}

	/**
	 * Delivery channels this staff may open in POS Orders (mirrors admin sidebar modules).
	 *
	 * @return	array	keyed store|stall|school|home
	 */
	private function orders_channels_allowed()
	{
		$defs = array(
			'store' => array(
				'key' => 'store',
				'label' => 'At Store',
				'module' => 'orders_store',
				'icon' => 'pos-i-store',
				'hint' => 'Collect at store counter',
			),
			'stall' => array(
				'key' => 'stall',
				'label' => 'At Stall',
				'module' => 'orders_stall',
				'icon' => 'pos-i-stall',
				'hint' => 'Collect at assigned stall',
			),
			'school' => array(
				'key' => 'school',
				'label' => 'At School',
				'module' => 'orders_school',
				'icon' => 'pos-i-school',
				'hint' => 'Deliver / collect at school',
			),
			'home' => array(
				'key' => 'home',
				'label' => 'At Home',
				'module' => 'orders_home',
				'icon' => 'pos-i-truck',
				'hint' => 'Home delivery pipeline',
			),
		);
		$out = array();
		foreach ($defs as $key => $def) {
			if ($this->can_access_order_channel($key)) {
				$out[$key] = $def;
			}
		}
		return $out;
	}

	/**
	 * @param	string	$key	store|stall|school|home
	 * @return	bool
	 */
	private function can_access_order_channel($key)
	{
		$key = strtolower(trim((string)$key));
		$map = array(
			'store' => 'orders_store',
			'stall' => 'orders_stall',
			'school' => 'orders_school',
			'home' => 'orders_home',
			'address' => 'orders_home',
		);
		if (!isset($map[$key])) {
			return FALSE;
		}
		if ($this->isVendorOwner()) {
			return TRUE;
		}
		$mod = $map[$key];
		if ($this->hasStaffModule($mod) || $this->hasStaffModule('orders')) {
			return TRUE;
		}
		/* App-only POS staff: counter type unlocks that channel */
		if ($this->hasStaffModule('pos')) {
			$ctype = $this->location_type_key();
			if ($key === 'home' || $key === 'address') {
				return FALSE;
			}
			return ($ctype === $key);
		}
		return FALSE;
	}

	/**
	 * Scope SQL for a chosen delivery channel (admin delivery_type + stall staff warehouses).
	 *
	 * @param	string	$type	store|stall|school|home
	 * @return	string
	 */
	private function orders_scope_sql_for_type($type, $alias = 'd')
	{
		$a = preg_replace('/[^a-zA-Z0-9_]/', '', (string)$alias) ?: 'd';
		$type = strtolower(trim((string)$type));
		if ($type === 'address') {
			$type = 'home';
		}
		if ($type === 'home') {
			return $this->Order_model->build_delivery_type_sql('home', $a);
		}
		$delivery = $this->Order_model->build_delivery_type_sql($type, $a);
		if ($type === 'stall') {
			$wh_ids = $this->getStaffWarehouseIds();
			if (empty($wh_ids) && !$this->isVendorOwner()) {
				return ' AND 1=0';
			}
			if (!empty($wh_ids)) {
				$staff = $this->Order_model->build_staff_stall_filter_sql($wh_ids, $a);
				return $delivery . $staff;
			}
		}
		return $delivery;
	}

	/**
	 * Status WHERE fragments matching admin Orders tabs.
	 *
	 * @param	bool	$pickup
	 * @return	array
	 */
	private function orders_status_filters($pickup)
	{
		$is_paid = "LOWER(TRIM(COALESCE(d.payment_status, ''))) IN ('success', 'paid', 'captured')";
		$is_unpaid = "LOWER(TRIM(COALESCE(d.payment_status, ''))) NOT IN ('success', 'paid', 'captured')";
		$has_refund = $this->db->field_exists('is_refund', 'tbl_order_details');
		$cancelled_refunded = $has_refund ? "(d.order_status='5' OR d.is_refund=1)" : "d.order_status='5'";

		if ($pickup) {
			return array(
				'payment_pending' => array(
					'label' => 'Payment Pending',
					'where' => "d.order_status<>'5' AND {$is_unpaid}",
				),
				'paid_pending_delivery' => array(
					'label' => 'Paid & Pending Delivery',
					'where' => "d.order_status NOT IN ('4','5','7') AND {$is_paid}",
				),
				'delivered' => array(
					'label' => 'Delivered',
					'where' => "d.order_status='4'",
				),
				'cancelled_refunded' => array(
					'label' => 'Cancelled & Refunded',
					'where' => $cancelled_refunded,
				),
				'all' => array(
					'label' => 'All Orders',
					'where' => '1=1',
				),
			);
		}

		$failed = "(LOWER(TRIM(COALESCE(d.payment_status,''))) IN ('pending','failed')
			AND LOWER(TRIM(COALESCE(d.payment_method,''))) NOT IN ('cod','payment_at_school','payment_at_scho')
			AND NOT (IFNULL(d.source,'')='pos' AND (LOWER(TRIM(COALESCE(d.payment_status,'')))='pending' OR LOWER(TRIM(COALESCE(d.payment_method,'')))='pending')))";

		return array(
			'pending' => array('label' => 'New Order', 'where' => "d.order_status='1'"),
			'processing' => array('label' => 'Processing', 'where' => "d.order_status='2'"),
			'ready_for_shipment' => array('label' => 'Ready for Shipment', 'where' => "d.order_status='6'"),
			'out_for_delivery' => array('label' => 'Out for Delivery', 'where' => "d.order_status='3'"),
			'delivered' => array('label' => 'Delivered', 'where' => "d.order_status='4'"),
			'return' => array('label' => 'Return', 'where' => "d.order_status='7'"),
			'cancelled' => array('label' => 'Cancelled', 'where' => "d.order_status='5'"),
			'failed_payment' => array('label' => 'Failed Payment', 'where' => $failed),
			'all' => array('label' => 'All Orders', 'where' => '1=1'),
		);
	}

	/**
	 * OR of every channel this staff may open, so search is not stuck on one tab.
	 *
	 * @param	string	$alias
	 * @return	string
	 */
	private function orders_access_scope_sql($alias = 'd')
	{
		$parts = array();
		$open = false;
		foreach ($this->orders_channels_allowed() as $key => $def) {
			$frag = trim((string)preg_replace('/^\s*AND\s+/i', '', $this->orders_scope_sql_for_type($key, $alias)));
			if ($frag === '' ) {
				$open = true;
				continue;
			}
			if (strcasecmp($frag, '1=0') === 0) {
				continue;
			}
			$parts[] = '(' . $frag . ')';
		}
		if ($open) {
			return '';
		}
		if (empty($parts)) {
			return ' AND 1=0';
		}
		return ' AND (' . implode(' OR ', $parts) . ')';
	}

	public function orders()
	{
		$q = trim((string)$this->input->get('q'));
		$q = ltrim($q, '#');
		$type = strtolower(trim((string)$this->input->get('type')));
		if ($type === 'address') {
			$type = 'home';
		}
		$filter = strtolower(trim((string)$this->input->get('filter')));

		$channels = $this->orders_channels_allowed();
		if ($q !== '' && !empty($channels) && $this->db->table_exists('tbl_order_details')) {
			$esc = $this->db->escape_like_str($q);
			$has_invoice = $this->db->field_exists('invoice_no', 'tbl_order_details');
			$match = "d.order_unique_id LIKE '%{$esc}%'";
			if ($has_invoice) {
				$match .= " OR IFNULL(d.invoice_no,'') LIKE '%{$esc}%'";
			}
			$select_extra = $has_invoice ? ', d.invoice_no' : ", '' AS invoice_no";
			if ($this->db->field_exists('delivery_type', 'tbl_order_details')) {
				$select_extra .= ', d.delivery_type';
			}
			if ($this->db->field_exists('delivery_mode', 'tbl_order_details')) {
				$select_extra .= ', d.delivery_mode';
			}
			$scope_sql = $this->orders_access_scope_sql('d');
			$items = $this->db->query(
				"SELECT d.order_unique_id, d.user_name, d.user_phone, d.payable_amt, d.payment_status, d.order_status, d.order_date, d.id, d.payment_method
					{$select_extra}
				FROM tbl_order_details d
				WHERE EXISTS (SELECT 1 FROM tbl_order_items oi WHERE oi.order_id = d.id)
					{$scope_sql}
					AND ({$match})
				ORDER BY d.id DESC
				LIMIT 40"
			)->result();
			$data = array(
				'title' => 'Orders',
				'page' => 'orders',
				'nav_active' => 'orders',
				'orders_mode' => 'search',
				'channels' => $channels,
				'orders' => $items,
				'q' => $q,
				'scan_lookup_url' => base_url('orders/scan_lookup'),
			);
			$this->render_shell('vendor/pos_app/orders', $data);
			return;
		}

		if (empty($channels)) {
			$data = array(
				'title' => 'Orders',
				'page' => 'orders',
				'nav_active' => 'orders',
				'orders_mode' => 'denied',
				'channels' => array(),
				'orders' => array(),
				'q' => $q,
				'scan_lookup_url' => base_url('orders/scan_lookup'),
			);
			$this->render_shell('vendor/pos_app/orders', $data);
			return;
		}

		/* One channel only → open it; otherwise require type picker */
		if ($type === '' || !isset($channels[$type])) {
			if (count($channels) === 1) {
				$only = array_keys($channels);
				$type = $only[0];
			} else {
				$data = array(
					'title' => 'Orders',
					'page' => 'orders',
					'nav_active' => 'orders',
					'orders_mode' => 'choose',
					'channels' => $channels,
					'orders' => array(),
					'q' => $q,
					'scan_lookup_url' => base_url('orders/scan_lookup'),
				);
				$this->render_shell('vendor/pos_app/orders', $data);
				return;
			}
		}

		$pickup = in_array($type, array('store', 'stall', 'school'), true);
		$status_defs = $this->orders_status_filters($pickup);
		$default_filter = $pickup ? 'payment_pending' : 'pending';
		if (!isset($status_defs[$filter])) {
			$filter = $default_filter;
		}

		$scope_sql = $this->orders_scope_sql_for_type($type, 'd');
		$q_sql = '';
		if ($q !== '') {
			$esc = $this->db->escape_like_str($q);
			$q_sql = " AND (
				d.order_unique_id LIKE '%{$esc}%'
				OR d.user_name LIKE '%{$esc}%'
				OR d.user_phone LIKE '%{$esc}%'
				OR IFNULL(d.user_email,'') LIKE '%{$esc}%'
			)";
		}

		$base_from = "FROM tbl_order_details d
			WHERE EXISTS (SELECT 1 FROM tbl_order_items oi WHERE oi.order_id = d.id)
			{$scope_sql}
			{$q_sql}";

		$counts = array();
		$tabs = array();
		foreach ($status_defs as $key => $def) {
			$row = $this->db->query("SELECT COUNT(*) AS cnt {$base_from} AND ({$def['where']})")->row_array();
			$cnt = $row ? (int)$row['cnt'] : 0;
			$counts[$key] = $cnt;
			$tabs[$key] = array(
				'label' => $def['label'],
				'count' => $cnt,
			);
		}

		$list_where = $status_defs[$filter]['where'];
		$items = $this->db->query(
			"SELECT d.order_unique_id, d.user_name, d.user_phone, d.payable_amt, d.payment_status, d.order_status, d.order_date, d.id, d.payment_method
			{$base_from}
			AND ({$list_where})
			ORDER BY d.id DESC
			LIMIT 80"
		)->result();

		$channel = $channels[$type];
		$data = array(
			'title' => $channel['label'],
			'page' => 'orders',
			'nav_active' => 'orders',
			'orders_mode' => 'list',
			'channels' => $channels,
			'channel_type' => $type,
			'channel_label' => $channel['label'],
			'is_pickup_flow' => $pickup,
			'orders' => $items,
			'q' => $q,
			'filter' => $filter,
			'filter_tabs' => $tabs,
			'filter_counts' => $counts,
			'scan_lookup_url' => base_url('orders/scan_lookup'),
		);
		$this->render_shell('vendor/pos_app/orders', $data);
	}

	public function order($order_no = '')
	{
		$order_no = rawurldecode(trim((string)$order_no));
		if ($order_no === '') {
			redirect('pos-app');
			return;
		}

		$order_data = $this->Order_model->get_order($order_no);
		if (!$order_data || empty($order_data[0])) {
			$this->session->set_flashdata('error', 'Order not found: ' . $order_no);
			redirect('pos-app');
			return;
		}

		$o = $order_data[0];
		$item_cols = 'id, product_title, product_qty, product_price, order_type, variation_name, thumbnail_img, total_price';
		if ($this->db->field_exists('package_id', 'tbl_order_items')) {
			$item_cols .= ', package_id';
		}
		if ($this->db->field_exists('bookset_packages_json', 'tbl_order_items')) {
			$item_cols .= ', bookset_packages_json';
		}
		foreach (array('f_name', 's_name', 'm_name', 'dob', 'roll_no', 'roll_number', 'school_id', 'grade_id') as $stu_col) {
			if ($this->db->field_exists($stu_col, 'tbl_order_items')) {
				$item_cols .= ', ' . $stu_col;
			}
		}
		$items = $this->db->select($item_cols)
			->from('tbl_order_items')
			->where('order_id', (int)$o->id)
			->order_by('id', 'ASC')
			->get()
			->result();

		$student = array(
			'name' => '',
			'roll' => '',
			'dob' => '',
			'school' => '',
			'grade' => '',
		);
		$first_item = !empty($items[0]) ? $items[0] : null;
		if ($first_item) {
			$fn = isset($first_item->f_name) ? trim((string)$first_item->f_name) : '';
			$mn = isset($first_item->m_name) ? trim((string)$first_item->m_name) : '';
			$sn = isset($first_item->s_name) ? trim((string)$first_item->s_name) : '';
			$student['name'] = trim(implode(' ', array_filter(array($fn, $mn, $sn))));
			if (isset($first_item->roll_number) && trim((string)$first_item->roll_number) !== '') {
				$student['roll'] = trim((string)$first_item->roll_number);
			} elseif (isset($first_item->roll_no) && trim((string)$first_item->roll_no) !== '') {
				$student['roll'] = trim((string)$first_item->roll_no);
			}
			if (isset($first_item->dob) && trim((string)$first_item->dob) !== '' && trim((string)$first_item->dob) !== '0000-00-00') {
				$student['dob'] = trim((string)$first_item->dob);
			}
			$school_id = isset($first_item->school_id) ? (int)$first_item->school_id : 0;
			if ($school_id <= 0 && $this->db->field_exists('school_id', 'tbl_order_details') && !empty($o->school_id)) {
				$school_id = (int)$o->school_id;
			}
			if ($school_id > 0 && $this->db->table_exists('erp_schools')) {
				$srow = $this->db->select('school_name')->from('erp_schools')->where('id', $school_id)->limit(1)->get()->row_array();
				if (!empty($srow['school_name'])) {
					$student['school'] = (string)$srow['school_name'];
				}
			}
			$grade_id = isset($first_item->grade_id) ? (int)$first_item->grade_id : 0;
			if ($grade_id > 0) {
				$grade_table = '';
				$grade_col = '';
				if ($this->db->table_exists('erp_textbook_grades')) {
					$grade_table = 'erp_textbook_grades';
				} elseif ($this->db->table_exists('erp_grades')) {
					$grade_table = 'erp_grades';
				}
				if ($grade_table !== '') {
					if ($this->db->field_exists('name', $grade_table)) {
						$grade_col = 'name';
					} elseif ($this->db->field_exists('grade_name', $grade_table)) {
						$grade_col = 'grade_name';
					} elseif ($this->db->field_exists('class_name', $grade_table)) {
						$grade_col = 'class_name';
					}
					if ($grade_col !== '') {
						$grow = $this->db->select($grade_col . ' AS grade_name', false)
							->from($grade_table)
							->where('id', $grade_id)
							->limit(1)
							->get()
							->row_array();
						if (!empty($grow['grade_name'])) {
							$student['grade'] = (string)$grow['grade_name'];
						}
					}
				}
			}
		}

		$pay = strtolower(trim((string)(isset($o->payment_status) ? $o->payment_status : '')));
		$is_paid = in_array($pay, array('success', 'paid', 'captured'), true);
		$status = (string)(isset($o->order_status) ? $o->order_status : '');
		$is_delivered = ($status === '4');
		$is_cancelled = ($status === '5');
		$just_placed = ((string)$this->input->get('placed') === '1');
		$just_delivered = ((string)$this->input->get('delivered') === '1');

		$deliver_warehouse_id = 0;
		if ($this->db->field_exists('stall_id', 'tbl_order_details') && !empty($o->stall_id)) {
			$deliver_warehouse_id = (int)$o->stall_id;
		}
		if ($deliver_warehouse_id <= 0 && !empty($o->pos_location_id) && $this->db->table_exists('inventory_locations')) {
			$loc_ref = $this->db->select('location_ref_id')
				->from('inventory_locations')
				->where('id', (int)$o->pos_location_id)
				->limit(1)
				->get()
				->row_array();
			if (!empty($loc_ref['location_ref_id'])) {
				$deliver_warehouse_id = (int)$loc_ref['location_ref_id'];
			}
		}

		$ship_address = null;
		if ($this->db->table_exists('tbl_order_address')) {
			$addr_row = $this->db->from('tbl_order_address')
				->where('order_id', (int)$o->id)
				->order_by('id', 'ASC')
				->limit(1)
				->get()
				->row();
			if ($addr_row) {
				$ship_address = $addr_row;
			}
		}

		$focus_screen = $just_placed || $just_delivered || $is_delivered;
		$data = array(
			'title' => $just_placed ? 'Order placed' : ($just_delivered ? 'Delivered' : ('Order #' . $o->order_unique_id)),
			'page' => $focus_screen ? 'order-summary' : 'order',
			'nav_active' => $focus_screen ? 'order-summary' : 'order',
			'order' => $o,
			'items' => $items,
			'student' => $student,
			'ship_address' => $ship_address,
			'is_paid' => $is_paid,
			'is_delivered' => $is_delivered,
			'is_cancelled' => $is_cancelled,
			'just_placed' => $just_placed,
			'just_delivered' => $just_delivered,
			'can_mark_payment' => !$is_paid && !$is_cancelled,
			'can_mark_delivered' => $is_paid && !$is_delivered && !$is_cancelled,
			'can_print_invoice' => $is_paid && !$is_cancelled,
			'can_edit' => !$is_cancelled && !$is_delivered && !$just_placed,
			'can_reverse_delivery' => $is_delivered && !$is_cancelled,
			'can_reverse_payment' => $is_paid && !$is_delivered && !$is_cancelled,
			'invoice_url' => base_url('orders/download_invoice/' . rawurlencode((string)$o->order_unique_id) . '?print=1'),
			'collect_url' => base_url('pos-app/sell?collect=' . rawurlencode((string)$o->order_unique_id)),
			'edit_url' => base_url('pos-app/sell?edit=' . rawurlencode((string)$o->order_unique_id)),
			'sell_url' => base_url('pos-app/sell'),
			'timeline_url' => base_url('orders/get_order_timeline/' . rawurlencode((string)$o->order_unique_id) . '?embed=pos'),
			'deliver_url' => base_url('orders/move_to_delivered_single'),
			'revert_delivery_url' => base_url('pos-app/reverse-delivery'),
			'revert_payment_url' => base_url('pos-app/reverse-payment'),
			'deliver_warehouse_id' => $deliver_warehouse_id,
		);

		$this->render_shell('vendor/pos_app/order', $data);
	}

	/**
	 * POS AJAX: reverse delivery (status 4 → 1). Uses pos module access, not orders.
	 */
	public function reverse_delivery()
	{
		header('Content-Type: application/json; charset=utf-8');
		if (strtoupper((string)$this->input->method(TRUE)) !== 'POST') {
			echo json_encode(array('status' => '405', 'message' => 'POST required.'));
			return;
		}
		$order_unique_id = trim((string)$this->input->post('order_unique_id'));
		if ($order_unique_id === '') {
			echo json_encode(array('status' => '400', 'message' => 'Order ID is required.'));
			return;
		}
		$order = $this->Order_model->get_order($order_unique_id);
		if (empty($order) || empty($order[0])) {
			echo json_encode(array('status' => '400', 'message' => 'Order not found.'));
			return;
		}
		$order_data = $order[0];
		$order_id = (int)$order_data->id;
		if ((string)$order_data->order_status !== '4') {
			echo json_encode(array('status' => '400', 'message' => 'Only delivered orders can have delivery reversed.'));
			return;
		}

		$actor_name = $this->staff_display_name();
		$now = date('Y-m-d H:i:s');
		$prev_who = isset($order_data->delivered_by_name) ? trim((string)$order_data->delivered_by_name) : '';
		$prev_when = !empty($order_data->delivery_date) ? (string)$order_data->delivery_date : '';

		$this->db->set('order_status', '1');
		$this->db->set('delivery_date', 'NULL', FALSE);
		if ($this->db->field_exists('delivered_by_user_id', 'tbl_order_details')) {
			$this->db->set('delivered_by_user_id', 'NULL', FALSE);
		}
		if ($this->db->field_exists('delivered_by_name', 'tbl_order_details')) {
			$this->db->set('delivered_by_name', 'NULL', FALSE);
		}
		$this->db->where('id', $order_id)->where('order_status', '4');
		$this->db->update('tbl_order_details');

		$check = $this->db->select('order_status')->from('tbl_order_details')->where('id', $order_id)->limit(1)->get()->row_array();
		if (empty($check) || (string)$check['order_status'] === '4') {
			echo json_encode(array('status' => '400', 'message' => 'Failed to reverse delivery status.'));
			return;
		}

		$this->db->where('order_id', $order_id)->update('tbl_order_items', array('pro_order_status' => '1'));

		if ($this->db->table_exists('tbl_order_status')) {
			$status_desc = 'Delivery reversed'
				. ' · Who: ' . $actor_name
				. ' · When: ' . $now
				. ' · From: POS Counter'
				. ' · Status: Paid · pending delivery';
			if ($prev_who !== '') {
				$status_desc .= ' · Previously delivered by: ' . $prev_who;
			}
			if ($prev_when !== '') {
				$status_desc .= ' · Previously delivered at: ' . $prev_when;
			}
			$row = array(
				'order_id' => $order_id,
				'user_id' => isset($order_data->user_id) ? (int)$order_data->user_id : 0,
				'product_id' => 0,
				'status_title' => 'Delivery Reversed',
				'status_desc' => $status_desc,
				'created_at' => $now
			);
			if (!$this->db->field_exists('status_title', 'tbl_order_status')) {
				unset($row['status_title'], $row['status_desc'], $row['product_id']);
				$row['order_status'] = 1;
				$row['payment_status'] = isset($order_data->payment_status) ? $order_data->payment_status : 'success';
			}
			$this->db->insert('tbl_order_status', $row);
		}

		echo json_encode(array(
			'status' => '200',
			'message' => 'Delivery reversed. Order is paid and pending delivery again.',
		));
	}

	/**
	 * POS AJAX: reverse payment (requires delivery already reversed).
	 */
	public function reverse_payment()
	{
		header('Content-Type: application/json; charset=utf-8');
		if (strtoupper((string)$this->input->method(TRUE)) !== 'POST') {
			echo json_encode(array('status' => '405', 'message' => 'POST required.'));
			return;
		}
		$order_unique_id = trim((string)$this->input->post('order_unique_id'));
		if ($order_unique_id === '') {
			echo json_encode(array('status' => '400', 'message' => 'Order ID is required.'));
			return;
		}
		$order = $this->Order_model->get_order($order_unique_id);
		if (empty($order) || empty($order[0])) {
			echo json_encode(array('status' => '400', 'message' => 'Order not found.'));
			return;
		}
		$order_data = $order[0];
		$order_id = (int)$order_data->id;

		if ((string)$order_data->order_status === '4') {
			echo json_encode(array('status' => '400', 'message' => 'Reverse delivery first before reversing payment.'));
			return;
		}
		if ((string)$order_data->order_status === '5') {
			echo json_encode(array('status' => '400', 'message' => 'Cannot reverse payment for a cancelled order.'));
			return;
		}
		$pay_st = strtolower(trim((string)(isset($order_data->payment_status) ? $order_data->payment_status : '')));
		if (!in_array($pay_st, array('success', 'paid', 'captured'), true)) {
			echo json_encode(array('status' => '400', 'message' => 'Order payment is already pending.'));
			return;
		}

		$actor_name = $this->staff_display_name();
		$now = date('Y-m-d H:i:s');
		$prev_method = isset($order_data->payment_method) ? strtolower(trim((string)$order_data->payment_method)) : '';
		$prev_amt = isset($order_data->payment_amount) ? (float)$order_data->payment_amount : 0;
		if ($prev_amt <= 0 && isset($order_data->payable_amt)) {
			$prev_amt = (float)$order_data->payable_amt;
		}

		$this->db->set('payment_status', 'pending');
		if ($this->db->field_exists('payment_method', 'tbl_order_details')) {
			$this->db->set('payment_method', 'pending');
		}
		if ($this->db->field_exists('payment_amount', 'tbl_order_details')) {
			$this->db->set('payment_amount', 0);
		}
		if ($this->db->field_exists('is_payment_required', 'tbl_order_details')) {
			$this->db->set('is_payment_required', 1);
		}
		$this->db->where('id', $order_id);
		$this->db->update('tbl_order_details');

		$check = $this->db->select('payment_status')->from('tbl_order_details')->where('id', $order_id)->limit(1)->get()->row_array();
		$new_pay = isset($check['payment_status']) ? strtolower(trim((string)$check['payment_status'])) : '';
		if (in_array($new_pay, array('success', 'paid', 'captured'), true)) {
			echo json_encode(array('status' => '400', 'message' => 'Failed to reverse payment status.'));
			return;
		}

		if ($this->db->table_exists('tbl_order_status')) {
			$status_desc = 'Payment reversed'
				. ' · Who: ' . $actor_name
				. ' · When: ' . $now
				. ' · From: POS Counter'
				. ' · Status: Payment pending';
			if ($prev_method !== '' && $prev_method !== 'pending') {
				$status_desc .= ' · Was: ' . ucwords(str_replace('_', ' ', $prev_method));
			}
			if ($prev_amt > 0) {
				$status_desc .= ' · Amount: ₹' . number_format($prev_amt, 2);
			}
			$row = array(
				'order_id' => $order_id,
				'user_id' => isset($order_data->user_id) ? (int)$order_data->user_id : 0,
				'product_id' => 0,
				'status_title' => 'Payment Reversed',
				'status_desc' => $status_desc,
				'created_at' => $now
			);
			if (!$this->db->field_exists('status_title', 'tbl_order_status')) {
				unset($row['status_title'], $row['status_desc'], $row['product_id']);
				$row['order_status'] = isset($order_data->order_status) ? $order_data->order_status : 1;
				$row['payment_status'] = 'pending';
			}
			$this->db->insert('tbl_order_status', $row);
		}

		echo json_encode(array(
			'status' => '200',
			'message' => 'Payment reversed to pending.',
		));
	}

	public function manifest()
	{
		$name = 'Web Work POS';
		$primary = !empty($this->current_vendor['sidebar_color']) ? (string)$this->current_vendor['sidebar_color'] : '#14548f';
		if ($primary === 'custom' || !preg_match('/^#[0-9A-Fa-f]{6}$/', $primary)) {
			$primary = '#14548f';
		}
		$icon = $this->vendor_app_icon_url();
		$icon_type = $this->icon_mime_from_url($icon);
		$short = preg_replace('/\s+/', ' ', trim($name));
		if (function_exists('mb_substr')) {
			$short = mb_substr($short, 0, 12);
		} else {
			$short = substr($short, 0, 12);
		}
		if ($short === '') {
			$short = 'POS';
		}
		$payload = array(
			'name' => $name,
			'short_name' => $short,
			'description' => 'Staff POS — scan, collect payment, sell',
			'start_url' => base_url('pos-app'),
			'scope' => base_url(),
			'display' => 'standalone',
			'orientation' => 'any',
			'background_color' => '#f3f4f6',
			'theme_color' => $primary,
			'icons' => array(
				array(
					'src' => $icon,
					'sizes' => '192x192',
					'type' => $icon_type,
					'purpose' => 'any',
				),
				array(
					'src' => $icon,
					'sizes' => '512x512',
					'type' => $icon_type,
					'purpose' => 'any',
				),
			),
		);
		header('Content-Type: application/manifest+json; charset=utf-8');
		header('Cache-Control: no-cache');
		echo json_encode($payload);
		exit;
	}

	public function service_worker()
	{
		header('Content-Type: application/javascript; charset=utf-8');
		header('Cache-Control: no-cache');
		header('Service-Worker-Allowed: /');
		$path = FCPATH . 'pos-app' . DIRECTORY_SEPARATOR . 'sw.js';
		if (is_file($path)) {
			readfile($path);
			exit;
		}
		$css = base_url('assets/css/pos-app.css?v=134');
		$base = rtrim(base_url('pos-app'), '/');
		echo <<<JS
var CACHE = 'pos-app-shell-v74';
var SHELL = '{$base}';
var ASSETS = [SHELL, SHELL + '/', '{$css}'];
function offlineResponse() {
  return new Response('Offline', { status: 503, statusText: 'Offline', headers: { 'Content-Type': 'text/plain; charset=utf-8' } });
}
self.addEventListener('install', function (e) {
  e.waitUntil(caches.open(CACHE).then(function (c) { return c.addAll(ASSETS).catch(function () {}); }).then(function () { return self.skipWaiting(); }));
});
self.addEventListener('activate', function (e) {
  e.waitUntil(caches.keys().then(function (keys) {
    return Promise.all(keys.filter(function (k) { return k !== CACHE; }).map(function (k) { return caches.delete(k); }));
  }).then(function () { return self.clients.claim(); }));
});
self.addEventListener('fetch', function (e) {
  var req = e.request;
  if (req.method !== 'GET') return;
  var url = new URL(req.url);
  if (url.origin !== self.location.origin) return;
  if (/(orders\/scan_lookup|orders\/move_to_delivered|pos-books\/)/.test(url.pathname)) return;
  e.respondWith(
    fetch(req).then(function (res) { return res; }).catch(function () {
      return caches.match(req).then(function (hit) {
        if (hit) return hit;
        return caches.match(SHELL).then(function (shell) {
          return shell || caches.match(SHELL + '/').then(function (shellSlash) {
            return shellSlash || offlineResponse();
          });
        });
      });
    })
  );
});
JS;
		exit;
	}
}
