<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Vendor Orders Controller
 *
 * Handles order management for vendors
 *
 * @package		ERP
 * @subpackage	Controllers
 * @category	Controllers
 * @author		ERP Team
 */

// Load base controller
require_once(APPPATH . 'controllers/Vendor/Vendor_base.php');

class Orders extends Vendor_base
{
	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Order_model');
		$this->load->model('School_model');
		$this->load->model('Uniform_model');
		$this->load->model('Pdf_model');
		$this->load->model('Courier_model');
		$this->load->model('Purchase_in_model');
		$this->load->model('Inventory_stock_model');
		/* App-only POS may call allowlisted order AJAX without full Orders module. */
		if (!$this->isAppOnlyPosOrdersAjax()) {
			$this->requireStaffModule('orders');
		}
	}

	/**
	 * Whether this vendor should deduct inventory on order processing / 3rd-party booking.
	 * Skip when Stock Management feature is off or inventory tables are missing.
	 *
	 * @return	bool
	 */
	private function shouldDeductOrderStock()
	{
		if (!$this->checkFeatureAccess('stock_management') && !$this->checkFeatureAccess('stock-management')) {
			return FALSE;
		}
		// Stock Maintain (super-admin) must be on — feature access alone does not enforce inventory.
		if (!$this->Inventory_stock_model->isStockEnforced()) {
			return FALSE;
		}
		return TRUE;
	}

	/**
	 * Apply inventory deduction for website orders based on Purchase In settings.
	 * automatic: highest-stock location (also safety-net if not deducted at checkout)
	 * manual: require warehouse_id from order list / order view
	 * Skipped when stock management feature is off or Stock Maintain is off.
	 * @return array {ok:bool, message:string, mode:string}
	 */
	private function applyOrderStockDeduction($order_id, $warehouse_id = 0)
	{
		$order_id = (int)$order_id;
		$settings = $this->Purchase_in_model->get_settings((int)$this->current_vendor['id']);
		$mode = isset($settings['stock_deduct_mode']) ? $settings['stock_deduct_mode'] : 'automatic';

		if (!$this->shouldDeductOrderStock()) {
			return array(
				'ok' => TRUE,
				'message' => 'Stock deduction skipped (stock management or stock maintain off)',
				'mode' => $mode
			);
		}

		$actor = array(
			'actor_type' => 'vendor_admin',
			'actor_id' => (int)$this->current_vendor['id']
		);
		if ($mode === 'manual' || (int)$warehouse_id > 0) {
			$result = $this->Inventory_stock_model->deductOrderItems($order_id, 'manual', (int)$warehouse_id, $actor);
		} else {
			$result = $this->Inventory_stock_model->deductOrderItems($order_id, 'automatic', 0, $actor);
		}
		$result['mode'] = $mode;
		return $result;
	}

	/**
	 * Deduct stock for one Deliver Later product when it is handed over.
	 *
	 * @param	int	$order_id
	 * @param	array	$item	from mark_deliver_later_product
	 * @param	int	$warehouse_id
	 * @param	array	$actor
	 * @return	string	short status for timeline
	 */
	private function _deduct_deliver_later_stock($order_id, $item, $warehouse_id, $actor = array())
	{
		$order_id = (int) $order_id;
		$warehouse_id = (int) $warehouse_id;
		$qty = isset($item['quantity']) ? max(1, (int) $item['quantity']) : 1;
		$erp_id = isset($item['erp_product_id']) ? (int) $item['erp_product_id'] : 0;
		$legacy_id = isset($item['product_id']) ? (int) $item['product_id'] : 0;
		$ptype = isset($item['product_type']) ? strtolower(trim((string) $item['product_type'])) : '';

		if ($erp_id <= 0 && $legacy_id > 0) {
			$erp_id = $this->Inventory_stock_model->resolveLegacyBookProductId(
				($ptype === 'notebook') ? 'notebook' : 'textbook',
				$legacy_id
			);
			if ($erp_id <= 0 && $ptype !== '' && $ptype !== 'textbook' && $ptype !== 'notebook') {
				$erp_id = $this->Inventory_stock_model->resolveLegacyBookProductId('textbook', $legacy_id);
			}
		}
		if ($erp_id <= 0) {
			return 'Stock: skipped (product not in inventory catalog)';
		}

		$settings = $this->Purchase_in_model->get_settings((int) $this->current_vendor['id']);
		$mode = isset($settings['stock_deduct_mode']) ? $settings['stock_deduct_mode'] : 'automatic';
		$meta = array(
			'movement_type' => 'order_sale_out',
			'external_ref' => 'deliver_later:' . $order_id . ':' . $erp_id . ':' . md5(isset($item['item_key']) ? (string) $item['item_key'] : uniqid('', true)),
			'order_id' => $order_id,
			'actor_type' => isset($actor['actor_type']) ? $actor['actor_type'] : 'vendor_admin',
			'actor_id' => isset($actor['actor_id']) ? (int) $actor['actor_id'] : (int) $this->current_vendor['id'],
			'remarks' => 'Deliver Later handover'
		);

		$ok = false;
		if ($mode === 'manual' || $warehouse_id > 0) {
			$loc_id = $this->Inventory_stock_model->getOrCreateWarehouseLocationId($warehouse_id);
			if ($loc_id <= 0) {
				return 'Stock: failed (warehouse location missing)';
			}
			$ok = $this->Inventory_stock_model->deductFromLocation(
				$loc_id, 'book', $erp_id, 'default', 0, 0, $qty, $meta
			);
		} else {
			$ok = $this->Inventory_stock_model->deductAutomaticHighest(
				'book', $erp_id, 'default', 0, 0, $qty, $meta
			);
		}

		return $ok ? ('Stock deducted ×' . $qty) : 'Stock: deduction failed or insufficient';
	}

	private function buildOrderVarsFromRow(array $row, $order_id)
	{
		$vendor_id = (int)($this->current_vendor['id'] ?? 0);
		$vendor_domain = trim((string)($this->current_vendor['domain'] ?? ''), " \t\n\r\0\x0B./");

		$vars = [
			'order_id' => (int)$order_id,
			'order_unique_id' => $row['order_unique_id'] ?? '',
			'order_date' => $row['order_date'] ?? '',
			'payment_status' => $row['payment_status'] ?? '',

			// Common aliases (match template token names)
			'user_name' => $row['user_name'] ?? '',
			'user_email' => $row['user_email'] ?? '',
			'user_phone' => $row['user_phone'] ?? '',

			'customer_name' => $row['user_name'] ?? '',
			'email_to' => $row['user_email'] ?? '',
			'mobile' => $row['user_phone'] ?? '',

			'payment_method' => $row['payment_method'] ?? '',
			'payable_amt' => $row['payable_amt'] ?? ($row['total_amt'] ?? ''),
			'invoice_no' => $row['invoice_no'] ?? '',
			'awb_no' => $row['awb_no'] ?? '',
			'courier' => $row['courier'] ?? '',
		];

		// Shipping (tbl_order_address)
		$ship = $this->db->select('*')->from('tbl_order_address')->where('order_id', (int)$order_id)->order_by('id', 'ASC')->limit(1)->get()->row_array();
		if (!empty($ship)) {
			$vars['shipping_name'] = (string)($ship['name'] ?? '');
			$vars['shipping_phone'] = (string)($ship['mobile_no'] ?? '');
			$vars['shipping_address'] = (string)($ship['address'] ?? '');
			$vars['shipping_city'] = (string)($ship['city'] ?? '');
			$vars['shipping_state'] = (string)($ship['state'] ?? '');
			$vars['shipping_pincode'] = (string)($ship['pincode'] ?? '');
		} else {
			$vars['shipping_name'] = (string)($row['user_name'] ?? '');
			$vars['shipping_phone'] = (string)($row['user_phone'] ?? '');
			$vars['shipping_address'] = '';
			$vars['shipping_city'] = '';
			$vars['shipping_state'] = '';
			$vars['shipping_pincode'] = '';
		}

		// Items (tbl_order_items) + HTML rows for {order_items}
		$itemCols = [
			'product_id',
			'product_title',
			'product_qty',
			'product_price',
			'total_price',
			'variation_name',
			'thumbnail_img',
			'order_type',
			'size_id',
			'f_name',
			'grade',
			'school_id',
			'branch_id',
			'grade_id',
			'board_id',
		];
		$existingItemCols = [];
		foreach ($itemCols as $c) {
			if ($this->db->field_exists($c, 'tbl_order_items')) {
				$existingItemCols[] = $c;
			}
		}
		// Fallback: never generate an empty SELECT list
		if (empty($existingItemCols)) {
			$existingItemCols = ['product_id'];
		}

		$items = $this->db->select(implode(', ', $existingItemCols), false)
			->from('tbl_order_items')
			->where('order_id', (int)$order_id)
			->order_by('id', 'ASC')
			->get()->result_array();

		$total_qty = 0;
		$subtotal = 0;
		$order_items_html = '';

		$this->load->helper('common_helper');

		foreach ($items as $it) {
			$qty = (int)($it['product_qty'] ?? 1);
			if ($qty <= 0) $qty = 1;
			$total_qty += $qty;

			$unit_price = (float)($it['product_price'] ?? 0);
			$row_total = (float)($it['total_price'] ?? 0);
			if ($row_total <= 0 && $unit_price > 0) $row_total = $unit_price * $qty;
			$subtotal += $row_total;

			$name = (string)($it['product_title'] ?? '');
			$size = (string)($it['variation_name'] ?? '');

			// Image: prefer order item thumbnail_img, else lookup product_images/erp_product_images.
			$img_url = '';
			$thumb = (string)($it['thumbnail_img'] ?? '');
			if ($thumb !== '') {
				// Always use vendor storefront domain for email images.
				if (stripos($thumb, 'http://') === 0 || stripos($thumb, 'https://') === 0) {
					$u = @parse_url($thumb);
					$path = isset($u['path']) ? $u['path'] : '';
					$query = isset($u['query']) ? ('?' . $u['query']) : '';
					$img_url = ($vendor_domain !== '' ? ('https://' . $vendor_domain) : '') . $path . $query;
				} else {
					$img_url = ($vendor_domain !== '' ? ('https://' . $vendor_domain . '/') : rtrim(base_url(), '/') . '/') . ltrim($thumb, '/');
				}
			} else {
				$pid = (int)($it['product_id'] ?? 0);
				if ($pid > 0) {
					if ($this->db->table_exists('erp_product_images')) {
						// Some tenants have different column names; pick the first existing.
						$imgCol = null;
						foreach (['image', 'file', 'file_name', 'image_path', 'img'] as $c) {
							if ($this->db->field_exists($c, 'erp_product_images')) {
								$imgCol = $c;
								break;
							}
						}
						if ($imgCol) {
							$img = $this->db->select($imgCol)->from('erp_product_images')->where('product_id', $pid)->where('vendor_id', $vendor_id)->order_by('is_main', 'DESC')->order_by('image_order', 'ASC')->limit(1)->get()->row_array();
							if (!empty($img[$imgCol])) $img_url = ($vendor_domain !== '' ? ('https://' . $vendor_domain . '/') : rtrim(base_url(), '/') . '/') . ltrim($img[$imgCol], '/');
						}
					}
					if ($img_url === '' && $this->db->table_exists('product_images')) {
						$imgCol = null;
						foreach (['image', 'file', 'file_name', 'image_path', 'img'] as $c) {
							if ($this->db->field_exists($c, 'product_images')) {
								$imgCol = $c;
								break;
							}
						}
						if ($imgCol) {
							$img = $this->db->select($imgCol)->from('product_images')->where('product_id', $pid)->order_by('is_main', 'DESC')->order_by('id', 'ASC')->limit(1)->get()->row_array();
							if (!empty($img[$imgCol])) $img_url = ($vendor_domain !== '' ? ('https://' . $vendor_domain . '/') : rtrim(base_url(), '/') . '/') . ltrim($img[$imgCol], '/');
						}
					}
				}
			}
			// Ensure https scheme.
			if (stripos($img_url, 'http://') === 0) $img_url = 'https://' . substr($img_url, 7);

			$img_cell = '';
			if ($img_url !== '') {
				$img_cell = '<img src="' . htmlspecialchars($img_url) . '" width="48" height="48" style="display:block;object-fit:cover;border:1px solid #e5e7eb;" alt="">';
			}

			$order_items_html .= '<tr>'
				. '<td style="padding:8px;border-bottom:1px solid #f1f5f9;">'
				. '<table cellpadding="0" cellspacing="0" border="0"><tr>'
				. '<td style="padding-right:10px;vertical-align:top;">' . $img_cell . '</td>'
				. '<td style="vertical-align:top;"><div style="font-weight:600;">' . htmlspecialchars($name) . '</div></td>'
				. '</tr></table>'
				. '</td>'
				. '<td style="padding:8px;border-bottom:1px solid #f1f5f9;">' . htmlspecialchars($size) . '</td>'
				. '<td align="center" style="padding:8px;border-bottom:1px solid #f1f5f9;">' . (int)$qty . '</td>'
				. '<td align="right" style="padding:8px;border-bottom:1px solid #f1f5f9;">' . htmlspecialchars((string)$row_total) . '</td>'
				. '</tr>';
		}

		$vars['order_items'] = $order_items_html;
		$vars['total_qty'] = $total_qty;
		$vars['subtotal'] = $subtotal;
		$vars['delivery_charge'] = $row['delivery_charge'] ?? '';
		$vars['discount_amt'] = $row['discount_amt'] ?? '';
		$vars['currency_code'] = $row['currency_code'] ?? ($row['currency'] ?? '');
		$vars['vendor_name'] = $this->current_vendor['name'] ?? '';

		// School/Board/Grade/Child: try from children_data JSON first, then from order items (bookset/uniform).
		$vars['school_name'] = '';
		$vars['board_name'] = '';
		$vars['grade_name'] = '';
		$vars['child_name'] = '';
		$vars['child_class'] = '';
		$vars['child_section'] = '';
		$school_id_for_board = 0;

		if (!empty($row['children_data'])) {
			$parsed = json_decode((string)$row['children_data'], true);
			if (is_array($parsed) && !empty($parsed)) {
				$first = $parsed[0];
				if (is_array($first)) {
					$vars['child_name'] = (string)($first['name'] ?? ($first['childName'] ?? ''));
					$vars['child_class'] = (string)($first['grade'] ?? ($first['class'] ?? ''));
					$vars['child_section'] = (string)($first['section'] ?? '');
				}
			}
		}

		// Bookset: fetch school/grade/board names from IDs in first bookset item (if present).
		foreach ($items as $it) {
			$otype = strtolower((string)($it['order_type'] ?? ''));
			if ($otype === 'bookset' || $otype === 'package') {
				$school_id = (int)($it['school_id'] ?? 0);
				$grade_id = (int)($it['grade_id'] ?? 0);
				$board_id = (int)($it['board_id'] ?? 0);
				if ($school_id_for_board <= 0 && $school_id > 0) $school_id_for_board = $school_id;

				if ($vars['school_name'] === '' && $school_id > 0 && $this->db->table_exists('erp_schools')) {
					$s = $this->db->select('school_name')->from('erp_schools')->where('id', $school_id)->limit(1)->get()->row_array();
					if (!empty($s['school_name'])) $vars['school_name'] = (string)$s['school_name'];
				}
				if ($vars['grade_name'] === '' && $grade_id > 0 && $this->db->table_exists('erp_textbook_grades')) {
					$g = $this->db->select('name as grade_name')->from('erp_textbook_grades')->where('id', $grade_id)->limit(1)->get()->row_array();
					if (!empty($g['grade_name'])) $vars['grade_name'] = (string)$g['grade_name'];
				}
				if ($vars['board_name'] === '' && $board_id > 0 && $this->db->table_exists('erp_school_boards')) {
					$b = $this->db->select('board_name')->from('erp_school_boards')->where('id', $board_id)->limit(1)->get()->row_array();
					if (!empty($b['board_name'])) $vars['board_name'] = (string)$b['board_name'];
				}

				// Student name for bookset if stored in order items
				if ($vars['child_name'] === '') {
					$fn = trim((string)($it['f_name'] ?? ''));
					if ($fn !== '') $vars['child_name'] = $fn;
				}
				break;
			}
		}

		// Uniform / school delivery: if school is still missing, try branch_id/school_id from first item.
		if ($vars['school_name'] === '') {
			foreach ($items as $it) {
				$branch_id = (int)($it['branch_id'] ?? 0);
				$school_id = (int)($it['school_id'] ?? 0);
				if ($school_id_for_board <= 0 && $school_id > 0) $school_id_for_board = $school_id;
				if ($branch_id > 0 && $this->db->table_exists('erp_school_branches')) {
					$br = $this->db->select('sb.branch_name, s.school_name')
						->from('erp_school_branches sb')
						->join('erp_schools s', 's.id = sb.school_id', 'left')
						->where('sb.id', $branch_id)->limit(1)->get()->row_array();
					if (!empty($br['school_name'])) $vars['school_name'] = (string)$br['school_name'];
				} elseif ($school_id > 0 && $this->db->table_exists('erp_schools')) {
					$s = $this->db->select('school_name')->from('erp_schools')->where('id', $school_id)->limit(1)->get()->row_array();
					if (!empty($s['school_name'])) $vars['school_name'] = (string)$s['school_name'];
				}
				if ($vars['school_name'] !== '') break;
			}
		}

		// If board_name is still missing but school_id exists, pick first board mapped to school.
		if ($vars['board_name'] === '' && $school_id_for_board > 0 && $this->db->table_exists('erp_school_boards_mapping') && $this->db->table_exists('erp_school_boards')) {
			$b = $this->db->select('sb.board_name')
				->from('erp_school_boards_mapping sbm')
				->join('erp_school_boards sb', 'sb.id = sbm.board_id', 'left')
				->where('sbm.school_id', $school_id_for_board)
				->limit(1)->get()->row_array();
			if (!empty($b['board_name'])) $vars['board_name'] = (string)$b['board_name'];
		}

		// Uniform: student name sometimes in f_name / grade on items
		if ($vars['child_name'] === '') {
			foreach ($items as $it) {
				$fn = trim((string)($it['f_name'] ?? ''));
				if ($fn !== '') {
					$vars['child_name'] = $fn;
					if ($vars['child_class'] === '') {
						$vars['child_class'] = (string)($it['grade'] ?? '');
					}
					break;
				}
			}
		}

		return $vars;
	}

	private function sendOrderEventNotifications($event_key, array $order_ids)
	{
		try {
			$vendor_id = (int)($this->current_vendor['id'] ?? 0);
			if ($vendor_id <= 0) return;

			$event_key = trim((string)$event_key);
			$order_ids = array_values(array_unique(array_map('intval', $order_ids)));
			$order_ids = array_filter($order_ids, function ($v) {
				return $v > 0;
			});
			if (empty($order_ids)) return;

			// Out for Delivery / Delivered: same path as tracking cron (SMS template gate + sendEvent)
			if ($event_key === 'out_for_delivery' || $event_key === 'order_delivered') {
				$this->load->model('cron_model');
				$this->cron_model->notifyTrackingOrders($vendor_id, $order_ids, $event_key, $this->db);
				return;
			}

			$sentCodeByEvent = [
				'order_processed' => 2,
				'order_shipped' => 6,
				'out_for_delivery' => 3,
				'order_delivered' => 4,
			];
			$mailSentCode = isset($sentCodeByEvent[$event_key]) ? (int)$sentCodeByEvent[$event_key] : 0;

			$hasIsMailSent = $this->db->field_exists('is_mail_sent', 'tbl_order_details');
			$hasIsMailDate = $this->db->field_exists('is_mail_date', 'tbl_order_details');
			$hasChildrenData = $this->db->field_exists('children_data', 'tbl_order_details');

			$select = 'id, user_name, user_email, user_phone, order_unique_id, order_date, payment_method, payment_status, payable_amt, total_amt, invoice_no, awb_no, courier, delivery_charge, discount_amt, currency_code, currency';
			if ($hasChildrenData) {
				$select .= ', children_data';
			}
			if ($hasIsMailSent) {
				$select .= ', is_mail_sent';
			}

			$rows = $this->db
				->select($select, false)
				->from('tbl_order_details')
				->where_in('id', $order_ids)
				->get()
				->result_array();

			if (empty($rows)) return;

			$this->load->library('Notification_sender');
			foreach ($rows as $r) {
				$order_id = (int)($r['id'] ?? 0);
				if ($order_id <= 0) continue;

				// If we already sent mail for this status, skip.
				if ($mailSentCode > 0 && $hasIsMailSent && (int)($r['is_mail_sent'] ?? 0) === $mailSentCode) {
					continue;
				}

				$vars = $this->buildOrderVarsFromRow($r, $order_id);
				$res = $this->notification_sender->sendEvent($vendor_id, $event_key, $vars);

				$emailOk = !empty($res['results']['email']['success']);
				$smsOk = !empty($res['results']['sms']['success']);
				$waOk = !empty($res['results']['whatsapp']['success']);
				if (($emailOk || $smsOk || $waOk) && $mailSentCode > 0 && $hasIsMailSent) {
					$update = ['is_mail_sent' => $mailSentCode];
					if ($hasIsMailDate) {
						$update['is_mail_date'] = date('Y-m-d H:i:s');
					}
					$this->db->where('id', $order_id);
					$this->db->update('tbl_order_details', $update);
				}
			}
		} catch (Throwable $e) {
			// Never break bulk order actions (self delivery / ready shipment) with HTML error pages.
			log_message('error', 'sendOrderEventNotifications failed event=' . $event_key . ' err=' . $e->getMessage());
		}
	}

	/**
	 * Get pagination configuration
	 *
	 * @param	string	$base_url	Base URL for pagination links
	 * @param	int	$total_rows	Total number of rows
	 * @param	int	$per_page	Items per page
	 * @return	array	Pagination configuration array
	 */
	private function get_pagination_config($base_url, $total_rows, $per_page)
	{
		$config = array();

		$config['base_url'] = $base_url;
		$config['total_rows'] = $total_rows;
		$config['per_page'] = $per_page;
		$config['page_query_string'] = TRUE;
		$config['query_string_segment'] = 'page';
		$config['use_page_numbers'] = TRUE;
		$config['reuse_query_string'] = TRUE;

		// Show ~10 pages at a time (5 on each side of current page)
		$config['num_links'] = 5;

		$config['full_tag_open'] = '<ul class="pagination mb-0 justify-content-end">';
		$config['full_tag_close'] = '</ul>';
		$config['first_link'] = false;
		$config['last_link'] = false;
		$config['prev_link'] = '&lsaquo;';
		$config['prev_tag_open'] = '<li class="page-item">';
		$config['prev_tag_close'] = '</li>';
		$config['next_link'] = '&rsaquo;';
		$config['next_tag_open'] = '<li class="page-item">';
		$config['next_tag_close'] = '</li>';
		$config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
		$config['cur_tag_close'] = '</span></li>';
		$config['num_tag_open'] = '<li class="page-item">';
		$config['num_tag_close'] = '</li>';
		$config['attributes'] = array('class' => 'page-link');

		return $config;
	}

	/**
	 * Allowed typed order scopes for sidebar/list filtering.
	 *
	 * @return	array
	 */
	private function allowed_order_type_scopes()
	{
		return array('bookset', 'uniform', 'individual', 'shoe');
	}

	/**
	 * Resolve and sanitize order type scope from URI/query.
	 *
	 * @param	string	$candidate
	 * @return	string
	 */
	private function resolve_order_type_scope($candidate = '')
	{
		$scope = strtolower(trim((string) $candidate));
		if ($scope === '' && $this->input->get('type'))
		{
			$scope = strtolower(trim((string) $this->input->get('type')));
		}
		if (!in_array($scope, $this->allowed_order_type_scopes(), TRUE))
		{
			return '';
		}
		return $scope;
	}

	/**
	 * Human label for a typed order scope.
	 *
	 * @param	string	$scope
	 * @return	string
	 */
	private function order_type_scope_label($scope)
	{
		$map = array(
			'bookset' => 'Bookset Orders',
			'uniform' => 'Uniform Orders',
			'individual' => 'Individual Orders',
			'shoe' => 'Shoe Orders'
		);
		$scope = strtolower(trim((string) $scope));
		return isset($map[$scope]) ? $map[$scope] : 'Orders';
	}

	/**
	 * Build list base path for typed or untyped orders.
	 *
	 * @param	string	$scope
	 * @return	string
	 */
	private function orders_list_base_path($scope = '')
	{
		$scope = $this->resolve_order_type_scope($scope);
		return $scope !== '' ? ('orders/' . $scope) : 'orders';
	}

	/**
	 * Canonical order detail URL (typed when scope is known).
	 *
	 * @param	string	$order_no
	 * @param	string	$scope_or_type	bookset|uniform|individual|shoe or raw type_order
	 * @return	string
	 */
	private function orders_view_url($order_no, $scope_or_type = '')
	{
		$order_no = rawurlencode((string) $order_no);
		$scope = $this->normalize_order_type_scope($scope_or_type);
		if ($scope === '') {
			$scope = $this->resolve_order_type_scope($scope_or_type);
		}
		if ($scope !== '') {
			return base_url('orders/' . $scope . '/view/' . $order_no);
		}
		return base_url('orders/view/' . $order_no);
	}

	/**
	 * Map raw order type (item/type_order) to sidebar/list scope.
	 *
	 * @param	string	$order_type
	 * @return	string
	 */
	private function normalize_order_type_scope($order_type = '')
	{
		$t = strtolower(trim((string) $order_type));
		if ($t === 'shoes') {
			$t = 'shoe';
		}
		if ($t === 'cloth' || $t === 'cloths' || $t === 'package') {
			$t = ($t === 'package') ? 'bookset' : 'uniform';
		}
		if (in_array($t, array('textbook', 'notebook', 'stationery'), TRUE)) {
			$t = 'individual';
		}
		return $this->resolve_order_type_scope($t);
	}

	/**
	 * Map numeric order status to list URL slug.
	 *
	 * @param	mixed	$status
	 * @return	string
	 */
	private function order_status_list_slug($status, $delivery_type = '')
	{
		$is_pickup_flow = in_array(strtolower(trim((string) $delivery_type)), array('store', 'stall', 'school'), true);
		$map = array(
			'1' => 'pending',
			'2' => 'processing',
			'6' => 'ready_for_shipment',
			'3' => 'out_for_delivery',
			'4' => 'delivered',
			'7' => 'return',
			'5' => $is_pickup_flow ? 'cancelled_refunded' : 'cancelled-orders',
		);
		$key = (string) $status;
		return isset($map[$key]) ? $map[$key] : '';
	}

	/**
	 * Prefer typed list URL from HTTP referer (orders/{type}/...).
	 *
	 * @param	string	$fallback_status	Status slug when only type can be recovered
	 * @return	string	Relative path under site (e.g. orders/bookset/pending), or ''
	 */
	private function orders_typed_path_from_referer($fallback_status = '')
	{
		$ref = isset($_SERVER['HTTP_REFERER']) ? (string) $_SERVER['HTTP_REFERER'] : '';
		if ($ref === '') {
			return '';
		}
		$path = (string) parse_url($ref, PHP_URL_PATH);
		if (!preg_match('#/orders/(bookset|uniform|individual|shoe)(?:/(pending|processing|ready_for_shipment|out_for_delivery|delivered|return|cancelled-orders|cancelled_refunded|payment_pending|paid_pending_delivery|failed-payment|all))?/?$#i', $path, $m)) {
			return '';
		}
		$scope = strtolower($m[1]);
		$status = isset($m[2]) ? strtolower($m[2]) : '';
		if ($status === '' || $status === 'all') {
			$status = strtolower(trim((string) $fallback_status));
		}
		if ($status === '' || $status === 'all') {
			return 'orders/' . $scope;
		}
		return 'orders/' . $scope . '/' . $status;
	}

	/**
	 * List URL for redirects: typed referer first, else untyped status path.
	 *
	 * @param	string	$status_slug
	 * @return	string
	 */
	private function orders_redirect_url($status_slug = 'pending')
	{
		$status_slug = trim((string) $status_slug, '/');
		$typed = $this->orders_typed_path_from_referer($status_slug);
		if ($typed !== '') {
			return base_url($typed);
		}
		return base_url('orders' . ($status_slug !== '' ? '/' . $status_slug : ''));
	}

	/**
	 * Back URL for order detail: prefer typed list referer, else type + status.
	 *
	 * @param	string	$order_type
	 * @param	mixed	$order_status
	 * @return	string
	 */
	private function orders_back_url_for_order($order_type = '', $order_status = '', $delivery_type = '')
	{
		$slug = $this->order_status_list_slug($order_status, $delivery_type);
		$typed = $this->orders_typed_path_from_referer($slug);
		if ($typed !== '') {
			return base_url($typed);
		}

		$scope = $this->normalize_order_type_scope($order_type);
		$base = $this->orders_list_base_path($scope);
		if ($slug === '') {
			return base_url($base);
		}
		return base_url(rtrim($base, '/') . '/' . $slug);
	}

	/**
	 * Stream one pending-books report as CSV.
	 *
	 * @param	array	$report	Order_model::build_pending_books_report() output
	 * @param	string	$rpt	schools|students|pending|cleared|books
	 * @return	void
	 */
	private function export_pending_books_report_csv(array $report, $rpt)
	{
		$rows = array();
		if ($rpt === 'schools') {
			$rows[] = array('School', 'Students', 'Still pending', 'Collected', 'Pending qty', 'Delivered qty');
			foreach ($report['schools'] as $s) {
				$rows[] = array($s['school_name'], $s['students_total'], $s['students_pending'], $s['students_cleared'], $s['pending_qty'], $s['collected_qty']);
			}
		} elseif ($rpt === 'books') {
			$rows[] = array('Book', 'Type', 'Pending qty', 'Delivered qty', 'Students waiting', 'Schools');
			foreach ($report['books'] as $b) {
				$rows[] = array($b['product_name'], $b['product_type'], $b['pending_qty'], $b['collected_qty'], $b['students_waiting'], implode('; ', $b['schools']));
			}
		} else {
			$rows[] = array('Student', 'Roll no.', 'Grade', 'School', 'Parent', 'Phone', 'Order', 'Order date', 'Pending books', 'Collected books', 'Pending qty', 'Status', 'Last collected');
			foreach ($report['students'] as $st) {
				if (($rpt === 'pending' || $rpt === 'cleared') && $st['status'] !== $rpt) {
					continue;
				}
				$rows[] = array(
					$st['student_name'] !== '' ? $st['student_name'] : $st['parent_name'],
					$st['roll_number'], $st['grade'], $st['school_name'], $st['parent_name'], $st['phone'],
					$st['order_unique_id'],
					$st['order_date'] !== '' ? date('d-m-Y', strtotime($st['order_date'])) : '',
					implode('; ', $st['pending_books']), implode('; ', $st['collected_books']),
					$st['pending_qty'],
					$st['status'] === 'pending' ? 'Pending' : 'Collected',
					$st['last_collected_at'] !== '' ? date('d-m-Y H:i', strtotime($st['last_collected_at'])) : '',
				);
			}
		}

		$names = array('schools' => 'school-wise', 'books' => 'book-wise', 'students' => 'student-wise', 'pending' => 'students-still-pending', 'cleared' => 'students-collected');
		$filename = 'pending-books-' . $names[$rpt] . '-' . date('Y-m-d') . '.csv';
		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		$out = fopen('php://output', 'w');
		fwrite($out, "\xEF\xBB\xBF");
		foreach ($rows as $r) {
			fputcsv($out, $r);
		}
		fclose($out);
		exit;
	}

	/**
	 * Index - List all orders with filters
	 *
	 * @param	string	$param1	Order status (pending, processing, out_for_delivery, delivered, return)
	 * @param	string	$param2	Order type scope (bookset|uniform|individual|shoe)
	 * @return	void
	 */
	public function index($param1 = "", $param2 = "")
	{
		$vendor_id = $this->current_vendor['id'];
		$order_type_scope = $this->resolve_order_type_scope($param2);
		$type_label = $this->order_type_scope_label($order_type_scope);
		$list_base = $this->orders_list_base_path($order_type_scope);

		// Get filter parameters
		$filter_data['date_range'] = $this->input->get('date_range');
		$filter_data['machine'] = $this->input->get('machine');
		$filter_data['keywords'] = $this->input->get('keywords');
		$filter_data['pincode'] = $this->input->get('pincode');
		$filter_data['school'] = $this->input->get('school');
		$filter_data['grade'] = $this->input->get('grade');
		$filter_data['payment_method'] = $this->input->get('payment_method');
		$filter_data['delivery_type'] = $this->input->get('delivery_type');
		$stall_warehouses = array();
		$selected_stall_id = (int)$this->input->get('stall_id');
		if (strtolower(trim((string)$filter_data['delivery_type'])) === 'stall') {
			$staff_wh_ids = $this->getStaffWarehouseIds();
			if ($this->db->table_exists('erp_purchase_warehouses')) {
				$this->db->select('id, warehouse_name')
					->from('erp_purchase_warehouses')
					->where('status', 1)
					->where('is_stall', 1);
				if (!empty($staff_wh_ids)) {
					$this->db->where_in('id', $staff_wh_ids);
				}
				$stall_warehouses = $this->db->order_by('warehouse_name', 'ASC')->get()->result_array();
			}
			if ($selected_stall_id > 0) {
				if (empty($staff_wh_ids) || in_array($selected_stall_id, $staff_wh_ids, true)) {
					$filter_data['staff_warehouse_ids'] = array($selected_stall_id);
				} else {
					$filter_data['staff_warehouse_ids'] = $staff_wh_ids;
					$selected_stall_id = 0;
				}
			} else {
				$filter_data['staff_warehouse_ids'] = $staff_wh_ids;
			}
		}
		$page_data['stall_warehouses'] = $stall_warehouses;
		$page_data['selected_stall_id'] = $selected_stall_id;
		$filter_data['order_status'] = ($param1 != "" ? $param1 : 'all');
		if ($order_type_scope !== '')
		{
			$filter_data['order_type_scope'] = $order_type_scope;
		}
		$page_data['order_status'] = $filter_data['order_status'];
		$page_data['order_type_scope'] = $order_type_scope;
		$page_data['order_type_scope_label'] = $type_label;
		$page_data['orders_base_path'] = $list_base;

		// Per-page: allow 10, 25, 50, 100
		$allowed_per_page = array(10, 25, 50, 100);
		$per_page = (int) $this->input->get('per_page');
		if (!in_array($per_page, $allowed_per_page)) {
			$per_page = 10;
		}
		$filter_data['per_page'] = $per_page;

		// Get total count and orders using new methods
		$total_count = $this->Order_model->get_paginated_orders_count($vendor_id, $filter_data);
		$page_data['total_count'] = $total_count;

		// Get order counts for each status (for tabs)
		$page_data['order_counts'] = $this->Order_model->get_order_status_counts($vendor_id, $order_type_scope);

		$active_dt_norm = strtolower(trim((string)$filter_data['delivery_type']));
		$is_deliver_later_view = ($active_dt_norm === 'deliver_later');
		$is_pickup_flow = in_array($active_dt_norm, array('store', 'stall', 'school'), true);
		$page_data['is_pickup_flow'] = $is_pickup_flow;
		$page_data['is_deliver_later_view'] = $is_deliver_later_view;
		$dl_tab = strtolower(trim((string) $this->input->get('dl_tab')));
		if (!in_array($dl_tab, array('orders', 'products', 'reports'), true)) {
			$dl_tab = $is_deliver_later_view ? 'products' : 'orders';
		}
		$page_data['dl_tab'] = $dl_tab;
		$dl_rpt = strtolower(trim((string) $this->input->get('rpt')));
		if (!in_array($dl_rpt, array('schools', 'students', 'pending', 'cleared', 'books'), true)) {
			$dl_rpt = 'schools';
		}
		$page_data['dl_rpt'] = $dl_rpt;
		$page_data['pending_books_report'] = array();
		$pickup_staff_wh = isset($filter_data['staff_warehouse_ids']) ? $filter_data['staff_warehouse_ids'] : array();
		$page_data['pickup_counts'] = $is_pickup_flow
			? $this->Order_model->get_pickup_flow_status_counts($vendor_id, $order_type_scope, $active_dt_norm, $pickup_staff_wh)
			: array();

		$page_data['deliver_later_products'] = array();
		$page_data['ov_stock_warehouses'] = array();
		$page_data['ov_selected_stock_wh_id'] = 0;
		$page_data['ov_stock_by_wh_key'] = array();
		if ($is_deliver_later_view && $dl_tab === 'reports') {
			$dl_lines = $this->Order_model->get_deliver_later_pending_products($vendor_id, $filter_data, 20000, true);
			$page_data['deliver_later_products'] = $dl_lines;
			$page_data['pending_books_report'] = $this->Order_model->build_pending_books_report($dl_lines);
			if ($this->input->get('export') === 'csv') {
				$this->export_pending_books_report_csv($page_data['pending_books_report'], $dl_rpt);
				return;
			}
		} elseif ($is_deliver_later_view) {
			$page_data['deliver_later_products'] = $this->Order_model->get_deliver_later_pending_products($vendor_id, $filter_data, 500, true);
			// Warehouses + stock map for Deliver Later mark-delivered modal
			if ($this->db->table_exists('erp_purchase_warehouses') && $this->db->table_exists('inventory_locations') && $this->db->table_exists('inventory_stock_snapshot')) {
				$is_staff_user = (function_exists('vendor_is_staff') && vendor_is_staff());
				$staff_wh_ids = $is_staff_user ? $this->getStaffWarehouseIds() : array();
				$this->db->select('w.id, w.warehouse_name, il.id AS location_id')
					->from('erp_purchase_warehouses w')
					->join('inventory_locations il', "il.location_type = 'warehouse' AND il.location_ref_id = w.id", 'left')
					->where('w.status', 1)
					->order_by('w.warehouse_name', 'ASC');
				if ($is_staff_user) {
					if (!empty($staff_wh_ids)) {
						$this->db->where_in('w.id', $staff_wh_ids);
					} else {
						$this->db->where('1 = 0', null, false);
					}
				}
				$wh_rows = $this->db->get()->result_array();
				$loc_to_wh = array();
				foreach ($wh_rows as $wr) {
					$wid = (int) $wr['id'];
					$lid = !empty($wr['location_id']) ? (int) $wr['location_id'] : 0;
					$page_data['ov_stock_warehouses'][] = array(
						'id' => $wid,
						'name' => (string) $wr['warehouse_name'],
						'location_id' => $lid,
					);
					$page_data['ov_stock_by_wh_key'][$wid] = array();
					if ($lid > 0) {
						$loc_to_wh[$lid] = $wid;
					}
				}
				if (!empty($page_data['ov_stock_warehouses'])) {
					$page_data['ov_selected_stock_wh_id'] = (int) $page_data['ov_stock_warehouses'][0]['id'];
					if (!empty($loc_to_wh) && $this->db->table_exists('erp_products')) {
						$snap_rows = $this->db->select('s.location_id, s.qty_available, p.type, p.legacy_id')
							->from('inventory_stock_snapshot s')
							->join('erp_products p', 'p.id = s.item_ref_id', 'inner')
							->where('s.item_type', 'book')
							->where_in('s.location_id', array_keys($loc_to_wh))
							->get()->result_array();
						foreach ($snap_rows as $sr) {
							$lid = (int) $sr['location_id'];
							$wid = isset($loc_to_wh[$lid]) ? $loc_to_wh[$lid] : 0;
							if ($wid <= 0) continue;
							$ptype = strtolower(trim((string) $sr['type']));
							$leg = (int) $sr['legacy_id'];
							if ($leg > 0) {
								$page_data['ov_stock_by_wh_key'][$wid][$ptype . ':' . $leg] = (float) $sr['qty_available'];
							}
						}
					}
				}
			}
		}

		// Pagination setup
		$page = $this->input->get('page') ? (int) $this->input->get('page') : 1;
		if ($page < 1)
			$page = 1;
		$offset = ($page - 1) * $per_page;

		// Get orders
		$page_data['order_list'] = $this->Order_model->get_paginated_orders($vendor_id, $filter_data, $per_page, $offset);

		// Pagination base URL - typed when scoped
		$pagination_base = ($param1 != "" && $param1 != 'all')
			? ($list_base . '/' . $param1)
			: $list_base;

		// Setup pagination
		$this->load->library('pagination');
		$pagination_config = $this->get_pagination_config(
			base_url($pagination_base),
			$total_count,
			$per_page
		);

		$this->pagination->initialize($pagination_config);
		$page_data['pagination'] = $this->pagination->create_links();

		// Pagination data for schools-style markup
		$page_data['total_pages'] = ceil($total_count / $per_page);
		$page_data['current_page'] = $page;
		$page_data['per_page'] = $per_page;
		$page_data['pagination_base'] = $pagination_base;

		// Prepare page data
		$page_data['page_name'] = 'orders';
		$page_data['page_title'] = $type_label;
		$page_data['current_page'] = $type_label;
		$page_data['navigate'] = $type_label;
		$page_data['current_vendor'] = $this->current_vendor;
		$page_data['vendor_domain'] = $this->current_vendor['domain'];
		$page_data['filter_data'] = $filter_data;

		// Get schools and grades for filter dropdowns
		$page_data['schools'] = $this->get_schools_for_filter();
		$page_data['grades'] = $this->get_grades_for_filter();

		$pi_settings = $this->Purchase_in_model->get_settings((int)$this->current_vendor['id']);
		$page_data['stock_deduct_mode'] = isset($pi_settings['stock_deduct_mode']) ? $pi_settings['stock_deduct_mode'] : 'automatic';
		$page_data['stock_warehouses'] = ($page_data['stock_deduct_mode'] === 'manual')
			? $this->Purchase_in_model->get_warehouses((int)$this->current_vendor['id'])
			: array();

		$default_shipping_charge = 60.00;
		$this->load->model('Vendor_site_settings_model');
		$site_settings = $this->Vendor_site_settings_model->get_settings((int)$this->current_vendor['id']);
		if (is_array($site_settings) && isset($site_settings['shipping_charge'])) {
			$default_shipping_charge = (float)$site_settings['shipping_charge'];
		}
		$page_data['default_shipping_charge'] = $default_shipping_charge;

		$this->load->model('Location_model');
		$page_data['cdt_states'] = $this->Location_model->getAllStates();

		// Load content view
		$data['title'] = $type_label . ' - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->current_vendor['domain'];
		$data['content'] = $this->load->view('vendor/orders/index', $page_data, TRUE);

		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * JSON: Cities by state_id for Change Delivery Type modal.
	 */
	public function cdt_cities()
	{
		$state_id = (int)$this->input->get('state_id');
		$items = array();
		if ($state_id > 0) {
			$this->load->model('Location_model');
			$items = $this->Location_model->getCitiesByState($state_id);
		}
		header('Content-Type: application/json');
		echo json_encode(array('status' => 'success', 'items' => $items));
	}

	/**
	 * JSON: Saved addresses for an existing customer (Change Delivery Type modal).
	 */
	public function cdt_customer_addresses()
	{
		$user_id = (int)$this->input->get('user_id');
		$order_unique_id = trim((string)$this->input->get('order_unique_id'));
		$phone = preg_replace('/\D+/', '', (string)$this->input->get('phone'));
		if (strlen($phone) > 10) {
			$phone = substr($phone, -10);
		}

		if ($user_id <= 0 && $order_unique_id !== '' && $this->db->table_exists('tbl_order_details')) {
			$ord = $this->db->select('user_id, user_phone')->where('order_unique_id', $order_unique_id)->limit(1)->get('tbl_order_details')->row_array();
			if (!empty($ord)) {
				if (!empty($ord['user_id'])) {
					$user_id = (int)$ord['user_id'];
				}
				if ($phone === '' && !empty($ord['user_phone'])) {
					$p = preg_replace('/\D+/', '', (string)$ord['user_phone']);
					$phone = strlen($p) > 10 ? substr($p, -10) : $p;
				}
			}
		}

		if ($user_id <= 0 && strlen($phone) === 10 && $this->db->table_exists('users')) {
			$u = $this->db->select('id')->like('phone', $phone, 'before')->limit(1)->get('users')->row_array();
			if (!empty($u['id'])) {
				$user_id = (int)$u['id'];
			}
		}

		$items = array();
		$seen = array();
		if ($user_id > 0) {
			$this->load->model('Pos_books_model');
			$saved = $this->Pos_books_model->get_customer_addresses($user_id, 20);
			foreach ($saved as $a) {
				$k = strtolower(trim((string)(isset($a['address']) ? $a['address'] : '')) . '|' . trim((string)(isset($a['pincode']) ? $a['pincode'] : '')));
				if ($k === '|' || isset($seen[$k])) continue;
				$seen[$k] = true;
				$items[] = $a;
			}
		}

		// Also include past shipping addresses from tbl_order_address for this customer
		if ($this->db->table_exists('tbl_order_address') && $this->db->table_exists('tbl_order_details') && ($user_id > 0 || strlen($phone) === 10)) {
			$this->db->select('oa.name, oa.mobile_no, oa.address, oa.city, oa.state, oa.pincode, oa.landmark')
				->from('tbl_order_address oa')
				->join('tbl_order_details od', 'od.id = oa.order_id', 'inner')
				->where("TRIM(COALESCE(oa.address, '')) !=", '')
				->where('oa.address !=', 'Counter Sale');
			if ($user_id > 0 && strlen($phone) === 10) {
				$this->db->group_start()
					->where('od.user_id', $user_id)
					->or_like('od.user_phone', $phone, 'before')
					->group_end();
			} elseif ($user_id > 0) {
				$this->db->where('od.user_id', $user_id);
			} else {
				$this->db->like('od.user_phone', $phone, 'before');
			}
			$rows = $this->db->order_by('oa.id', 'DESC')->limit(20)->get()->result_array();
			foreach ($rows as $r) {
				$k = strtolower(trim((string)$r['address']) . '|' . trim((string)$r['pincode']));
				if ($k === '|' || isset($seen[$k])) continue;
				$seen[$k] = true;
				$items[] = $r;
			}
		}

		header('Content-Type: application/json');
		echo json_encode(array('status' => 'success', 'items' => $items));
	}

	/**
	 * AJAX: Change delivery type (home, school, store, stall) for an order.
	 */
	public function change_delivery_type()
	{
		header('Content-Type: application/json');

		$order_unique_id = trim((string)$this->input->post('order_unique_id'));
		$delivery_mode = strtolower(trim((string)$this->input->post('delivery_mode')));
		if ($delivery_mode === 'at_stall' || $delivery_mode === 'at-stall') {
			$delivery_mode = 'stall';
		}

		if ($order_unique_id === '' || !in_array($delivery_mode, array('home', 'school', 'store', 'stall'), true)) {
			echo json_encode(array('status' => '400', 'message' => 'Invalid order or delivery type.'));
			return;
		}

		$vendor_id = isset($this->current_vendor['id']) ? (int)$this->current_vendor['id'] : 0;
		$this->db->where('order_unique_id', $order_unique_id);
		if ($vendor_id > 0 && $this->db->field_exists('vendor_id', 'tbl_order_details')) {
			$this->db->where('vendor_id', $vendor_id);
		}
		$order = $this->db->limit(1)->get('tbl_order_details')->row_array();
		if (empty($order)) {
			echo json_encode(array('status' => '404', 'message' => 'Order not found.'));
			return;
		}

		$order_id = (int)$order['id'];
		$cur_status = isset($order['order_status']) ? (string)$order['order_status'] : '';
		if ($cur_status === '4' || $cur_status === '5') {
			echo json_encode(array('status' => '400', 'message' => 'Delivered or cancelled orders cannot have their delivery type changed.'));
			return;
		}

		// Determine previous delivery mode
		$old_mode = '';
		if (!empty($order['delivery_mode'])) {
			$dm = strtolower(trim((string)$order['delivery_mode']));
			if ($dm === 'at_stall' || $dm === 'at-stall') $dm = 'stall';
			if (in_array($dm, array('home', 'school', 'store', 'stall'), true)) {
				$old_mode = $dm;
			}
		}
		if ($old_mode === '' && !empty($order['delivery_type'])) {
			$dt = strtolower(trim((string)$order['delivery_type']));
			if ($dt === 'pickup' || $dt === 'store') $old_mode = 'store';
			elseif ($dt === 'school') $old_mode = 'school';
			elseif ($dt === 'stall' || $dt === 'at_stall' || $dt === 'at-stall') $old_mode = 'stall';
			elseif ($dt === 'delivery' || $dt === 'home') $old_mode = 'home';
		}
		if ($old_mode === '' && !empty($order['is_deliver_at_school'])) {
			$old_mode = 'school';
		}
		if ($old_mode === '') {
			$old_mode = 'home';
		}

		// For Home delivery orders, delivery type can only be changed while in New Order (status = 1)
		if ($old_mode === 'home' && (string)(isset($order['order_status']) ? $order['order_status'] : '') !== '1') {
			echo json_encode(array('status' => '400', 'message' => 'For Home delivery orders, delivery type can only be changed while the order is in New Order status.'));
			return;
		}

		// Validate address when switching to home delivery
		$addr_name = trim((string)$this->input->post('name'));
		$addr_phone = trim((string)$this->input->post('mobile_no'));
		$addr_line = trim((string)$this->input->post('address'));
		$addr_pincode = trim((string)$this->input->post('pincode'));
		$addr_city = trim((string)$this->input->post('city'));
		$addr_state = trim((string)$this->input->post('state'));
		$addr_landmark = trim((string)$this->input->post('landmark'));

		if ($delivery_mode === 'home') {
			if ($addr_line === '' || $addr_city === '' || $addr_state === '' || $addr_pincode === '') {
				echo json_encode(array('status' => '400', 'message' => 'Please enter Address, Pincode, City, and State for Home delivery.'));
				return;
			}
		}

		$old_delivery_charge = isset($order['delivery_charge']) ? (float)$order['delivery_charge'] : 0.0;
		$new_delivery_charge = ($delivery_mode === 'home') ? max(0.0, (float)$this->input->post('delivery_charge')) : 0.0;
		$old_payable = isset($order['payable_amt']) ? (float)$order['payable_amt'] : 0.0;
		$base_payable = max(0.0, $old_payable - $old_delivery_charge);
		$new_payable = max(0.0, $base_payable + $new_delivery_charge);

		$update = array(
			'delivery_charge' => (string)$new_delivery_charge,
			'payable_amt' => $new_payable,
			'is_deliver_at_school' => ($delivery_mode === 'school') ? 1 : 0,
		);
		if ($this->db->field_exists('new_payable_amt', 'tbl_order_details')) {
			$update['new_payable_amt'] = $new_payable;
		}
		if ($this->db->field_exists('freight_charges_excl', 'tbl_order_details')) {
			$update['freight_charges_excl'] = $new_delivery_charge > 0 ? $new_delivery_charge : 0;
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
		if ($this->db->field_exists('remark', 'tbl_order_details')) {
			$remark = isset($order['remark']) ? trim((string)$order['remark']) : '';
			if (preg_match('/delivery=(school|store|stall|home)/i', $remark)) {
				$remark = preg_replace('/delivery=(school|store|stall|home)/i', 'delivery=' . $delivery_mode, $remark, 1);
			} else {
				$remark = ($remark !== '' ? ($remark . ' · ') : '') . 'delivery=' . $delivery_mode;
			}
			$update['remark'] = $remark;
		}

		// Upsert shipping address in tbl_order_address when switching to home delivery
		if ($delivery_mode === 'home' && $this->db->table_exists('tbl_order_address')) {
			$addr_row = array(
				'order_id' => $order_id,
				'name' => $addr_name !== '' ? $addr_name : (isset($order['user_name']) ? (string)$order['user_name'] : ''),
				'mobile_no' => $addr_phone !== '' ? $addr_phone : (isset($order['user_phone']) ? (string)$order['user_phone'] : ''),
				'address' => $addr_line,
				'pincode' => $addr_pincode,
				'city' => $addr_city,
				'state' => $addr_state,
				'landmark' => $addr_landmark,
			);
			foreach (array_keys($addr_row) as $col) {
				if ($col !== 'order_id' && !$this->db->field_exists($col, 'tbl_order_address')) {
					unset($addr_row[$col]);
				}
			}

			$existing_addr_id = !empty($order['order_address']) ? (int)$order['order_address'] : 0;
			if ($existing_addr_id <= 0) {
				$existing_row = $this->db->select('id')->where('order_id', $order_id)->limit(1)->get('tbl_order_address')->row_array();
				if (!empty($existing_row['id'])) {
					$existing_addr_id = (int)$existing_row['id'];
				}
			}

			if ($existing_addr_id > 0) {
				$this->db->where('id', $existing_addr_id)->update('tbl_order_address', $addr_row);
				if ($this->db->field_exists('order_address', 'tbl_order_details')) {
					$update['order_address'] = $existing_addr_id;
				}
			} else {
				if ($this->db->field_exists('created_at', 'tbl_order_address')) {
					$addr_row['created_at'] = date('Y-m-d H:i:s');
				}
				if ($this->db->field_exists('user_id', 'tbl_order_address') && !empty($order['user_id'])) {
					$addr_row['user_id'] = (int)$order['user_id'];
				}
				$this->db->insert('tbl_order_address', $addr_row);
				$new_addr_id = (int)$this->db->insert_id();
				if ($new_addr_id > 0 && $this->db->field_exists('order_address', 'tbl_order_details')) {
					$update['order_address'] = $new_addr_id;
				}
			}
		}

		$this->db->where('id', $order_id)->update('tbl_order_details', $update);

		// Log status entry in tbl_order_status
		if ($this->db->table_exists('tbl_order_status')) {
			$actor_name = trim((string)($this->session->userdata('name') ?: $this->session->userdata('username') ?: $this->session->userdata('email') ?: 'Admin'));
			$old_label = $this->_timeline_delivery_label($old_mode);
			$new_label = $this->_timeline_delivery_label($delivery_mode);
			$parts = array();
			$parts[] = 'Delivery type changed from ' . $old_label . ' to ' . $new_label . ' by ' . $actor_name;
			if ($delivery_mode === 'home' && $new_delivery_charge > 0) {
				$parts[] = 'Shipping: ₹' . number_format($new_delivery_charge, 2);
			}
			if (abs($new_payable - $old_payable) > 0.009) {
				$parts[] = 'Order Total: ₹' . number_format($old_payable, 2) . ' → ₹' . number_format($new_payable, 2);
			}
			if ($delivery_mode === 'home') {
				$addr_bits = array_filter(array($addr_line, $addr_landmark, $addr_city, $addr_state), function($v) { return $v !== ''; });
				$addr_str = implode(', ', $addr_bits) . ($addr_pincode !== '' ? (' - ' . $addr_pincode) : '');
				if ($addr_str !== '') {
					$parts[] = 'Address: ' . $addr_str;
				}
			}
			$this->db->insert('tbl_order_status', array(
				'order_id' => $order_id,
				'user_id' => !empty($order['user_id']) ? (int)$order['user_id'] : 0,
				'product_id' => 0,
				'status_title' => 'Delivery Type Changed',
				'status_desc' => implode(' · ', $parts),
				'created_at' => date('Y-m-d H:i:s'),
			));
		}

		echo json_encode(array(
			'status' => '200',
			'message' => 'Delivery type updated successfully.',
			'delivery_mode' => $delivery_mode,
			'delivery_charge' => $new_delivery_charge,
			'payable_amt' => $new_payable,
		));
	}

	/**
	 * AJAX: Bulk change delivery type for selected orders (school, store, stall only — cannot bulk switch to home).
	 */
	public function bulk_change_delivery_type()
	{
		header('Content-Type: application/json');

		$order_ids = $this->input->post('order_ids');
		$delivery_mode = strtolower(trim((string)$this->input->post('delivery_mode')));
		if ($delivery_mode === 'at_stall' || $delivery_mode === 'at-stall') {
			$delivery_mode = 'stall';
		}

		if ($delivery_mode === 'home') {
			echo json_encode(array('status' => '400', 'message' => 'Bulk switching to Home delivery is not allowed. Please change to Home individually to enter shipping address.'));
			return;
		}
		if (!in_array($delivery_mode, array('school', 'store', 'stall'), true)) {
			echo json_encode(array('status' => '400', 'message' => 'Invalid delivery type. Allowed options: School, Store, or Stall.'));
			return;
		}
		if (!is_array($order_ids) || empty($order_ids)) {
			echo json_encode(array('status' => '400', 'message' => 'Please select at least one order.'));
			return;
		}

		$clean_ids = array();
		foreach ($order_ids as $oid) {
			$id = (int)$oid;
			if ($id > 0) $clean_ids[$id] = $id;
		}
		if (empty($clean_ids)) {
			echo json_encode(array('status' => '400', 'message' => 'No valid orders selected.'));
			return;
		}

		$vendor_id = isset($this->current_vendor['id']) ? (int)$this->current_vendor['id'] : 0;
		$this->db->where_in('id', array_values($clean_ids));
		if ($vendor_id > 0 && $this->db->field_exists('vendor_id', 'tbl_order_details')) {
			$this->db->where('vendor_id', $vendor_id);
		}
		$orders = $this->db->get('tbl_order_details')->result_array();
		if (empty($orders)) {
			echo json_encode(array('status' => '404', 'message' => 'Selected orders not found.'));
			return;
		}

		$has_new_payable = $this->db->field_exists('new_payable_amt', 'tbl_order_details');
		$has_freight = $this->db->field_exists('freight_charges_excl', 'tbl_order_details');
		$has_delivery_type = $this->db->field_exists('delivery_type', 'tbl_order_details');
		$has_delivery_mode = $this->db->field_exists('delivery_mode', 'tbl_order_details');
		$has_remark = $this->db->field_exists('remark', 'tbl_order_details');
		$has_status_tbl = $this->db->table_exists('tbl_order_status');

		$actor_name = trim((string)($this->session->userdata('name') ?: $this->session->userdata('username') ?: $this->session->userdata('email') ?: 'Admin'));
		$new_label = $this->_timeline_delivery_label($delivery_mode);
		$now = date('Y-m-d H:i:s');

		$updated = 0;
		$skipped = 0;

		foreach ($orders as $order) {
			$st = isset($order['order_status']) ? (string)$order['order_status'] : '';
			if ($st === '4' || $st === '5') {
				$skipped++;
				continue;
			}

			$order_id = (int)$order['id'];
			$old_mode = '';
			if (!empty($order['delivery_mode'])) {
				$dm = strtolower(trim((string)$order['delivery_mode']));
				if ($dm === 'at_stall' || $dm === 'at-stall') $dm = 'stall';
				if (in_array($dm, array('home', 'school', 'store', 'stall'), true)) {
					$old_mode = $dm;
				}
			}
			if ($old_mode === '' && !empty($order['delivery_type'])) {
				$dt = strtolower(trim((string)$order['delivery_type']));
				if ($dt === 'pickup' || $dt === 'store') $old_mode = 'store';
				elseif ($dt === 'school') $old_mode = 'school';
				elseif ($dt === 'stall' || $dt === 'at_stall' || $dt === 'at-stall') $old_mode = 'stall';
				elseif ($dt === 'delivery' || $dt === 'home') $old_mode = 'home';
			}
			if ($old_mode === '' && !empty($order['is_deliver_at_school'])) {
				$old_mode = 'school';
			}
			if ($old_mode === '') {
				$old_mode = 'home';
			}

			// For Home delivery orders, only allow changing delivery type while in New Order (status = 1)
			if ($old_mode === 'home' && $st !== '1') {
				$skipped++;
				continue;
			}

			$old_delivery_charge = isset($order['delivery_charge']) ? (float)$order['delivery_charge'] : 0.0;
			$old_payable = isset($order['payable_amt']) ? (float)$order['payable_amt'] : 0.0;
			$new_payable = max(0.0, $old_payable - $old_delivery_charge);

			$update = array(
				'delivery_charge' => '0',
				'payable_amt' => $new_payable,
				'is_deliver_at_school' => ($delivery_mode === 'school') ? 1 : 0,
			);
			if ($has_new_payable) $update['new_payable_amt'] = $new_payable;
			if ($has_freight) $update['freight_charges_excl'] = 0;
			if ($has_delivery_type) {
				$update['delivery_type'] = ($delivery_mode === 'store') ? 'pickup' : $delivery_mode;
			}
			if ($has_delivery_mode) {
				$update['delivery_mode'] = $delivery_mode;
			}
			if ($has_remark) {
				$remark = isset($order['remark']) ? trim((string)$order['remark']) : '';
				if (preg_match('/delivery=(school|store|stall|home)/i', $remark)) {
					$remark = preg_replace('/delivery=(school|store|stall|home)/i', 'delivery=' . $delivery_mode, $remark, 1);
				} else {
					$remark = ($remark !== '' ? ($remark . ' · ') : '') . 'delivery=' . $delivery_mode;
				}
				$update['remark'] = $remark;
			}

			$this->db->where('id', $order_id)->update('tbl_order_details', $update);

			if ($has_status_tbl) {
				$old_label = $this->_timeline_delivery_label($old_mode);
				$parts = array(
					'Delivery type changed from ' . $old_label . ' to ' . $new_label . ' by ' . $actor_name . ' (Bulk)'
				);
				if (abs($new_payable - $old_payable) > 0.009) {
					$parts[] = 'Order Total: ₹' . number_format($old_payable, 2) . ' → ₹' . number_format($new_payable, 2);
				}
				$this->db->insert('tbl_order_status', array(
					'order_id' => $order_id,
					'user_id' => !empty($order['user_id']) ? (int)$order['user_id'] : 0,
					'product_id' => 0,
					'status_title' => 'Delivery Type Changed',
					'status_desc' => implode(' · ', $parts),
					'created_at' => $now,
				));
			}

			$updated++;
		}

		$msg = $updated . ' order' . ($updated === 1 ? '' : 's') . ' updated to ' . $new_label . '.';
		if ($skipped > 0) {
			$msg .= ' (' . $skipped . ' delivered/cancelled order' . ($skipped === 1 ? '' : 's') . ' skipped.)';
		}

		echo json_encode(array(
			'status' => '200',
			'message' => $msg,
			'updated' => $updated,
			'skipped' => $skipped,
		));
	}

	/**
	 * AJAX: Get current shipping address for an order (Edit Address modal).
	 */
	public function get_order_address()
	{
		header('Content-Type: application/json');

		$order_unique_id = trim((string)$this->input->get('order_unique_id'));
		if ($order_unique_id === '') {
			echo json_encode(array('status' => '400', 'message' => 'Missing order ID.'));
			return;
		}

		$vendor_id = isset($this->current_vendor['id']) ? (int)$this->current_vendor['id'] : 0;
		$this->db->where('order_unique_id', $order_unique_id);
		if ($vendor_id > 0 && $this->db->field_exists('vendor_id', 'tbl_order_details')) {
			$this->db->where('vendor_id', $vendor_id);
		}
		$order = $this->db->limit(1)->get('tbl_order_details')->row_array();
		if (empty($order)) {
			echo json_encode(array('status' => '404', 'message' => 'Order not found.'));
			return;
		}

		$addr = array(
			'name' => isset($order['user_name']) ? (string)$order['user_name'] : '',
			'mobile_no' => isset($order['user_phone']) ? (string)$order['user_phone'] : '',
			'address' => '',
			'pincode' => '',
			'city' => '',
			'state' => '',
			'landmark' => '',
		);

		if ($this->db->table_exists('tbl_order_address')) {
			$row = null;
			if (!empty($order['order_address'])) {
				$row = $this->db->where('id', (int)$order['order_address'])->limit(1)->get('tbl_order_address')->row_array();
			}
			if (empty($row)) {
				$row = $this->db->where('order_id', (int)$order['id'])->order_by('id', 'DESC')->limit(1)->get('tbl_order_address')->row_array();
			}
			if (!empty($row)) {
				foreach (array('name', 'mobile_no', 'address', 'pincode', 'city', 'state', 'landmark') as $k) {
					if (isset($row[$k]) && trim((string)$row[$k]) !== '') {
						$addr[$k] = trim((string)$row[$k]);
					}
				}
			}
		}

		echo json_encode(array('status' => '200', 'address' => $addr));
	}

	/**
	 * AJAX: Update shipping address for a home delivery order (including paid orders) and log timeline.
	 */
	public function update_order_address()
	{
		header('Content-Type: application/json');

		$order_unique_id = trim((string)$this->input->post('order_unique_id'));
		$addr_name = trim((string)$this->input->post('name'));
		$addr_phone = trim((string)$this->input->post('mobile_no'));
		$addr_line = trim((string)$this->input->post('address'));
		$addr_pincode = trim((string)$this->input->post('pincode'));
		$addr_city = trim((string)$this->input->post('city'));
		$addr_state = trim((string)$this->input->post('state'));
		$addr_landmark = trim((string)$this->input->post('landmark'));

		if ($order_unique_id === '') {
			echo json_encode(array('status' => '400', 'message' => 'Missing order ID.'));
			return;
		}
		if ($addr_line === '' || $addr_city === '' || $addr_state === '' || $addr_pincode === '') {
			echo json_encode(array('status' => '400', 'message' => 'Please enter Address, Pincode, City, and State.'));
			return;
		}

		$vendor_id = isset($this->current_vendor['id']) ? (int)$this->current_vendor['id'] : 0;
		$this->db->where('order_unique_id', $order_unique_id);
		if ($vendor_id > 0 && $this->db->field_exists('vendor_id', 'tbl_order_details')) {
			$this->db->where('vendor_id', $vendor_id);
		}
		$order = $this->db->limit(1)->get('tbl_order_details')->row_array();
		if (empty($order)) {
			echo json_encode(array('status' => '404', 'message' => 'Order not found.'));
			return;
		}

		$order_id = (int)$order['id'];

		if (!$this->db->table_exists('tbl_order_address')) {
			echo json_encode(array('status' => '500', 'message' => 'Order address table not found.'));
			return;
		}

		// Load existing address for before/after diff
		$existing_addr = null;
		$existing_addr_id = !empty($order['order_address']) ? (int)$order['order_address'] : 0;
		if ($existing_addr_id > 0) {
			$existing_addr = $this->db->where('id', $existing_addr_id)->limit(1)->get('tbl_order_address')->row_array();
		}
		if (empty($existing_addr)) {
			$existing_addr = $this->db->where('order_id', $order_id)->order_by('id', 'DESC')->limit(1)->get('tbl_order_address')->row_array();
			if (!empty($existing_addr['id'])) {
				$existing_addr_id = (int)$existing_addr['id'];
			}
		}

		$new_values = array(
			'name' => $addr_name !== '' ? $addr_name : (isset($order['user_name']) ? (string)$order['user_name'] : ''),
			'mobile_no' => $addr_phone !== '' ? $addr_phone : (isset($order['user_phone']) ? (string)$order['user_phone'] : ''),
			'address' => $addr_line,
			'pincode' => $addr_pincode,
			'city' => $addr_city,
			'state' => $addr_state,
			'landmark' => $addr_landmark,
		);

		$field_labels = array(
			'name' => 'Name',
			'mobile_no' => 'Phone',
			'address' => 'Address',
			'pincode' => 'Pincode',
			'city' => 'City',
			'state' => 'State',
			'landmark' => 'Landmark',
		);

		$changes = array();
		foreach ($field_labels as $col => $label) {
			$old_val = (!empty($existing_addr) && isset($existing_addr[$col])) ? trim((string)$existing_addr[$col]) : '';
			$new_val = trim((string)$new_values[$col]);
			if ($old_val !== $new_val) {
				$changes[] = $label . ': "' . ($old_val !== '' ? $old_val : '—') . '" → "' . ($new_val !== '' ? $new_val : '—') . '"';
			}
		}

		$addr_row = array_merge(array('order_id' => $order_id), $new_values);
		foreach (array_keys($addr_row) as $col) {
			if ($col !== 'order_id' && !$this->db->field_exists($col, 'tbl_order_address')) {
				unset($addr_row[$col]);
			}
		}

		if ($existing_addr_id > 0) {
			$this->db->where('id', $existing_addr_id)->update('tbl_order_address', $addr_row);
			if ($this->db->field_exists('order_address', 'tbl_order_details') && (int)$order['order_address'] !== $existing_addr_id) {
				$this->db->where('id', $order_id)->update('tbl_order_details', array('order_address' => $existing_addr_id));
			}
		} else {
			if ($this->db->field_exists('created_at', 'tbl_order_address')) {
				$addr_row['created_at'] = date('Y-m-d H:i:s');
			}
			if ($this->db->field_exists('user_id', 'tbl_order_address') && !empty($order['user_id'])) {
				$addr_row['user_id'] = (int)$order['user_id'];
			}
			$this->db->insert('tbl_order_address', $addr_row);
			$new_addr_id = (int)$this->db->insert_id();
			if ($new_addr_id > 0 && $this->db->field_exists('order_address', 'tbl_order_details')) {
				$this->db->where('id', $order_id)->update('tbl_order_details', array('order_address' => $new_addr_id));
			}
		}

		// Log who, when, and what in tbl_order_status for Order Timeline
		if ($this->db->table_exists('tbl_order_status')) {
			$actor_name = trim((string)($this->session->userdata('name') ?: $this->session->userdata('username') ?: $this->session->userdata('email') ?: 'Admin'));
			$now = date('Y-m-d H:i:s');
			$what = !empty($changes) ? implode('; ', $changes) : 'Address saved (no field changes)';
			$desc = 'Shipping address updated by ' . $actor_name . ' on ' . $now . ' · ' . $what;
			$this->db->insert('tbl_order_status', array(
				'order_id' => $order_id,
				'user_id' => !empty($order['user_id']) ? (int)$order['user_id'] : 0,
				'product_id' => 0,
				'status_title' => 'Shipping Address Updated',
				'status_desc' => $desc,
				'created_at' => $now,
			));
		}

		echo json_encode(array(
			'status' => '200',
			'message' => 'Shipping address updated successfully.',
		));
	}

	/**
	 * Export orders to Excel (CSV) - exports all orders matching current list filters
	 *
	 * @param	string	$type_scope	Optional bookset|uniform|individual|shoe
	 * @return	void
	 */
	public function export_orders($type_scope = '')
	{
		$vendor_id = $this->current_vendor['id'];
		$order_type_scope = $this->resolve_order_type_scope($type_scope);

		// Same filter parameters as index
		$filter_data['date_range'] = $this->input->get('date_range');
		$filter_data['machine'] = $this->input->get('machine');
		$filter_data['keywords'] = $this->input->get('keywords');
		$filter_data['pincode'] = $this->input->get('pincode');
		$filter_data['school'] = $this->input->get('school');
		$filter_data['grade'] = $this->input->get('grade');
		$filter_data['payment_method'] = $this->input->get('payment_method');
		$filter_data['delivery_type'] = $this->input->get('delivery_type');
		if (strtolower(trim((string)$filter_data['delivery_type'])) === 'stall') {
			$filter_data['staff_warehouse_ids'] = $this->getStaffWarehouseIds();
		}
		$filter_data['order_status'] = $this->input->get('order_status') ?: 'all';
		if ($order_type_scope !== '')
		{
			$filter_data['order_type_scope'] = $order_type_scope;
		}

		// Fetch all matching orders (no pagination)
		$limit = 50000;
		$orders = $this->Order_model->get_paginated_orders($vendor_id, $filter_data, $limit, 0);

		$status_label_map = array(
			'1' => 'New Order',
			'2' => 'Processing',
			'6' => 'Ready for Shipment',
			'3' => 'Out for Delivery',
			'4' => 'Delivered',
			'7' => 'Return',
			'5' => 'Cancelled'
		);

		$status_slug = $filter_data['order_status'] == 'all' ? 'all' : $filter_data['order_status'];
		$type_slug = $order_type_scope !== '' ? ($order_type_scope . '_') : '';
		$filename = 'orders_' . $type_slug . $status_slug . '_' . date('Y-m-d_H-i-s') . '.csv';

		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename="' . $filename . '"');

		$out = fopen('php://output', 'w');
		// BOM for Excel UTF-8
		fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

		fputcsv($out, array('Orders Export - ' . ucfirst(str_replace('_', ' ', $status_slug))));
		fputcsv($out, array('Export Date: ' . date('Y-m-d H:i:s')));
		fputcsv($out, array('Total Orders: ' . count($orders)));
		fputcsv($out, array());

		// Updated CSV header with student details columns
		fputcsv($out, array(
			'Order ID',
			'Status',
			'User Name',
			'User Phone',
			'Product Name',
			'Address',
			'School',
			'Grade',
			'Delivery Type',
			'Date',
			'Payment Method',
			'Shipping Company',
			'AWB Number',
			'Invoice No',
			'Student First Name',
			'Student Middle Name',
			'Student Last Name',
			'Student Roll Number',
			'Student Grade',
			'Student Remarks'
		));

		foreach ($orders as $o) {
			$status_text = isset($status_label_map[$o['status']]) ? $status_label_map[$o['status']] : 'Unknown';
			$payment = $o['payment_method'];
			if ($payment == 'payment_at_school' || $payment == 'payment_at_scho') {
				$payment = 'Pay Later';
			} elseif ($payment == 'cod') {
				$payment = 'Cash On Delivery';
			} else {
				$payment = ucfirst(str_replace('_', ' ', $payment));
			}
			$dm_export = isset($o['delivery_mode']) ? $o['delivery_mode'] : (!empty($o['is_deliver_at_school']) ? 'school' : 'home');
			if ($dm_export === 'at_stall' || $dm_export === 'at-stall') {
				$dm_export = 'stall';
			}
			if ($dm_export === 'store') {
				$delivery = 'Collect at Store';
			} elseif ($dm_export === 'school' || !empty($o['is_deliver_at_school'])) {
				$delivery = 'Deliver at School';
			} elseif ($dm_export === 'stall') {
				$delivery = 'At Stall';
			} else {
				$delivery = 'Deliver at Home';
			}
			$shipping = '-';
			if (!empty($o['third_party_provider'])) {
				$shipping = ucfirst($o['third_party_provider']);
			} elseif (!empty($o['courier_name']) && $o['courier_name'] !== '-') {
				$shipping = $o['courier_name'];
			} elseif (!empty($o['courier'])) {
				$shipping = ucfirst(str_replace('_', ' ', $o['courier']));
			}
			$invoice_raw = strip_tags($o['invoice_no']);

			// Fetch student details for this order from order items
			$student_details = $this->_get_order_student_details($o['id']);

			// If no student details found, export order with empty student fields
			if (empty($student_details)) {
				fputcsv($out, array(
					$o['order_unique_id'],
					$status_text,
					$o['user_name'],
					$o['user_phone'],
					isset($o['product_name']) ? $o['product_name'] : '-',
					isset($o['address']) ? $o['address'] : '-',
					isset($o['school_name']) ? $o['school_name'] : '-',
					isset($o['grade_name']) ? $o['grade_name'] : '-',
					$delivery,
					$o['date'],
					$payment,
					$shipping,
					isset($o['awb_no']) ? $o['awb_no'] : '',
					$invoice_raw,
					'', // Student First Name
					'', // Student Middle Name
					'', // Student Last Name
					'', // Student Roll Number
					'', // Student Grade
					''  // Student Remarks
				));
			} else {
				// Export one row per student
				foreach ($student_details as $student) {
					fputcsv($out, array(
						$o['order_unique_id'],
						$status_text,
						$o['user_name'],
						$o['user_phone'],
						isset($o['product_name']) ? $o['product_name'] : '-',
						isset($o['address']) ? $o['address'] : '-',
						isset($o['school_name']) ? $o['school_name'] : '-',
						isset($o['grade_name']) ? $o['grade_name'] : '-',
						$delivery,
						$o['date'],
						$payment,
						$shipping,
						isset($o['awb_no']) ? $o['awb_no'] : '',
						$invoice_raw,
						$student['f_name'],
						$student['m_name'],
						$student['l_name'],
						$student['roll_number'],
						$student['grade'],
						$student['remarks']
					));
				}
			}
		}

		fclose($out);
		exit;
	}

	/**
	 * Get student details for an order from order items
	 *
	 * @param int $order_id Order ID
	 * @return array Array of student details
	 */
	private function _get_order_student_details($order_id)
	{
		$students = array();
		$seen = array();

		// Get student details from order items
		// Note: s_name = surname/last name, roll_number is the direct column name
		$items = $this->db->select('f_name, m_name, s_name, roll_number, grade, remarks, bookset_packages_json')
			->where('order_id', $order_id)
			->get('tbl_order_items')
			->result();

		foreach ($items as $item) {
			// Extract student info
			$f_name = isset($item->f_name) ? trim($item->f_name) : '';
			$m_name = isset($item->m_name) ? trim($item->m_name) : '';
			$s_name = isset($item->s_name) ? trim($item->s_name) : ''; // s_name = surname/last name
			$grade = isset($item->grade) ? trim($item->grade) : '';
			$remarks = isset($item->remarks) ? trim($item->remarks) : '';

			// Get roll number - check direct field first, then JSON
			$roll_number = '';
			if (isset($item->roll_number) && !empty($item->roll_number)) {
				$roll_number = trim($item->roll_number);
			} elseif (isset($item->bookset_packages_json) && !empty($item->bookset_packages_json)) {
				$json_data = json_decode($item->bookset_packages_json, true);
				if (is_array($json_data)) {
					if (isset($json_data['roll_number'])) {
						$roll_number = $json_data['roll_number'];
					} elseif (isset($json_data['roll_no'])) {
						$roll_number = $json_data['roll_no'];
					}
				} elseif (is_object($json_data)) {
					if (isset($json_data->roll_number)) {
						$roll_number = $json_data->roll_number;
					} elseif (isset($json_data->roll_no)) {
						$roll_number = $json_data->roll_no;
					}
				}
			}

			// Create unique key to avoid duplicates (using s_name as last name)
			$key = $f_name . '|' . $m_name . '|' . $s_name . '|' . $roll_number . '|' . $grade;

			// Only add if has student info and not already seen
			if (!isset($seen[$key]) && ($f_name || $m_name || $s_name || $roll_number || $grade || $remarks)) {
				$seen[$key] = true;
				$students[] = array(
					'f_name' => $f_name,
					'm_name' => $m_name,
					'l_name' => $s_name, // s_name is the surname/last name
					'roll_number' => $roll_number,
					'grade' => $grade,
					'remarks' => $remarks
				);
			}
		}

		return $students;
	}

	/**
	 * Get order details (AJAX)
	 *
	 * @param	int	$order_id	Order ID
	 * @return	void
	 */
	public function get_order_details($order_id)
	{
		$vendor_id = $this->current_vendor['id'];

		// Get order details
		$order = $this->Order_model->getOrderById($order_id, $vendor_id);

		if (!$order) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(array(
					'success' => false,
					'message' => 'Order not found'
				)));
			return;
		}

		// Return JSON response
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(array(
				'success' => true,
				'order' => $order
			)));
	}

	/**
	 * View order details
	 *
	 * @param	string	$order_no	Order unique ID
	 * @param	string	$type_scope	Optional bookset|uniform|individual|shoe from typed URL
	 * @return	void
	 */
	public function view($order_no, $type_scope = '')
	{
		// Get order details using get_order method
		$order_data = $this->Order_model->get_order($order_no);

		if (!$order_data) {
			show_error('Order not found', 404);
			return;
		}

		// Verify order belongs to vendor through order items
		$order_id = $order_data[0]->id;


		// Get order items
		$items_arr = $this->db->select('*')
			->from('tbl_order_items')
			->where('order_id', $order_id)
			->order_by('id', 'ASC')
			->get()
			->result();

		// Add school, branch, and bookset information for each item
		foreach ($items_arr as $item) {
			$item->school_name = '';
			$item->branch_name = '';
			$item->size_name = '';
			$item->grade_name = '';
			$item->order_type = isset($item->order_type) ? $item->order_type : 'individual';
			$item->packages = array();
			$item->books = array();

			// Handle bookset items
			if ($item->order_type === 'bookset') {
				// Get school name
				if (isset($item->school_id) && !empty($item->school_id)) {
					$school_query = $this->db->query("SELECT school_name FROM erp_schools WHERE id = '" . (int) $item->school_id . "' LIMIT 1");
					if ($school_query->num_rows() > 0) {
						$item->school_name = $school_query->row()->school_name;
					}
				}

				// Get grade name from bookset or package
				if (empty($item->grade_name)) {
					$bookset_id = isset($item->product_id) ? $item->product_id : 0;
					if (!empty($bookset_id) && $this->db->table_exists('erp_booksets')) {
						$grade_query = $this->db->query("
							SELECT tg.name as grade_name
							FROM erp_booksets bs
							LEFT JOIN erp_textbook_grades tg ON tg.id = bs.grade_id
							WHERE bs.id = '" . (int) $bookset_id . "'
							LIMIT 1
						");
						if ($grade_query->num_rows() > 0) {
							$item->grade_name = $grade_query->row()->grade_name;
						}
					}

					// If still no grade, try from package
					if (empty($item->grade_name) && isset($item->package_id) && !empty($item->package_id)) {
						$package_ids = explode(',', $item->package_id);
						$first_package_id = trim($package_ids[0]);
						if (!empty($first_package_id) && $this->db->table_exists('erp_bookset_packages')) {
							$grade_query = $this->db->query("
								SELECT tg.name as grade_name
								FROM erp_bookset_packages bp
								LEFT JOIN erp_textbook_grades tg ON tg.id = bp.grade_id
								WHERE bp.id = '" . (int) $first_package_id . "'
								LIMIT 1
							");
							if ($grade_query->num_rows() > 0) {
								$item->grade_name = $grade_query->row()->grade_name;
							}
						}
					}
				}

				// Get packages and books for this bookset
				$order_item_id = isset($item->id) ? $item->id : 0;

				if ($order_item_id > 0) {
					// Check if erp_bookset_order_products exists (the table we're using)
					if ($this->db->table_exists('erp_bookset_order_products')) {
						// Get packages and products from order table (include GST when columns exist)
						$eop_gst_col = $this->db->field_exists('gst', 'erp_bookset_order_products') ? 'eop.gst' : '0';
						$eop_gst_amt_col = $this->db->field_exists('total_gst_amt', 'erp_bookset_order_products')
							? 'eop.total_gst_amt'
							: ($this->db->field_exists('gst_amount', 'erp_bookset_order_products') ? 'eop.gst_amount' : '0');
						$pkg_gst_select = $this->db->table_exists('erp_bookset_packages') && $this->db->field_exists('gst', 'erp_bookset_packages')
							? 'bp.gst as package_gst'
							: '0 as package_gst';
						$pkg_join = $this->db->table_exists('erp_bookset_packages')
							? "LEFT JOIN erp_bookset_packages bp ON bp.id = eop.package_id"
							: '';
						$order_products_query = $this->db->query("
							SELECT
								eop.package_id,
								eop.package_name,
								eop.unit_price as package_price,
								eop.product_type,
								eop.product_id,
								eop.product_name,
								eop.product_sku as sku,
								'' as isbn,
								eop.quantity,
								eop.unit_price,
								eop.total_price,
								0 as weight,
								{$eop_gst_col} as gst,
								{$eop_gst_amt_col} as gst_amount,
								{$pkg_gst_select}
							FROM erp_bookset_order_products eop
							{$pkg_join}
							WHERE eop.order_id = '" . (int) $order_id . "'
							ORDER BY eop.package_id, eop.id ASC
						");

						if ($order_products_query->num_rows() > 0) {
							$order_products = $order_products_query->result_array();
							$packages_map = array();

							// Group products by package
							foreach ($order_products as $prod) {
								$pkg_id = $prod['package_id'];
								if (!isset($packages_map[$pkg_id])) {
									$packages_map[$pkg_id] = array(
										'package_id' => $pkg_id,
										'package_name' => $prod['package_name'],
										'package_price' => isset($prod['package_price']) ? $prod['package_price'] : 0,
										'package_gst' => isset($prod['package_gst']) ? (float) $prod['package_gst'] : 0,
										'category' => '',
										'is_it' => '',
										'books' => array()
									);
								}
								$packages_map[$pkg_id]['books'][] = array(
									'product_type' => $prod['product_type'],
									'product_id' => $prod['product_id'],
									'product_name' => $prod['product_name'],
									'display_name' => $prod['product_name'],
									'sku' => $prod['sku'],
									'product_sku' => $prod['sku'],
									'isbn' => $prod['isbn'],
									'quantity' => $prod['quantity'],
									'unit_price' => $prod['unit_price'],
									'total_price' => $prod['total_price'],
									'weight' => $prod['weight'],
									'gst' => isset($prod['gst']) ? (float) $prod['gst'] : 0,
									'gst_amount' => isset($prod['gst_amount']) ? (float) $prod['gst_amount'] : 0,
								);
							}

							$item->packages = array_values($packages_map);
							foreach ($item->packages as $pkg) {
								foreach ($pkg['books'] as $book) {
									$item->books[] = $book;
								}
							}
						}
					}

					// Also check tbl_order_bookset_products (old table name, if exists)
					if (empty($item->packages) && $this->db->table_exists('tbl_order_bookset_products')) {
						$tb_join = $this->db->table_exists('erp_textbooks') ? "LEFT JOIN erp_textbooks tb ON LOWER(tobp.product_type) IN ('textbook','textbooks') AND tb.id = tobp.product_id" : '';
						$nb_join = $this->db->table_exists('erp_notebooks') ? "LEFT JOIN erp_notebooks nb ON LOWER(tobp.product_type) IN ('notebook','notebooks') AND nb.id = tobp.product_id" : '';
						$st_join = $this->db->table_exists('erp_stationery') ? "LEFT JOIN erp_stationery st ON LOWER(tobp.product_type) = 'stationery' AND st.id = tobp.product_id" : '';
						$pkg_join = $this->db->table_exists('erp_bookset_packages') ? "LEFT JOIN erp_bookset_packages bp ON bp.id = tobp.package_id" : '';
						$gst_expr = "COALESCE(" .
							($this->db->table_exists('erp_textbooks') && $this->db->field_exists('gst_percentage', 'erp_textbooks') ? "NULLIF(tb.gst_percentage, 0)," : "") .
							($this->db->table_exists('erp_notebooks') && $this->db->field_exists('gst_percentage', 'erp_notebooks') ? "NULLIF(nb.gst_percentage, 0)," : "") .
							($this->db->table_exists('erp_stationery') && $this->db->field_exists('gst_percentage', 'erp_stationery') ? "NULLIF(st.gst_percentage, 0)," : "") .
							($this->db->table_exists('erp_bookset_packages') && $this->db->field_exists('gst', 'erp_bookset_packages') ? "NULLIF(bp.gst, 0)," : "") .
							"0)";
						$pkg_gst_expr = ($this->db->table_exists('erp_bookset_packages') && $this->db->field_exists('gst', 'erp_bookset_packages'))
							? 'COALESCE(bp.gst, 0) as package_gst'
							: '0 as package_gst';
						// Get packages and products from order table (with catalog GST%)
						$order_products_query = $this->db->query("
							SELECT
								tobp.package_id,
								tobp.package_name,
								tobp.package_price,
								tobp.product_type,
								tobp.product_id,
								COALESCE(tobp.product_name, bpp.display_name) as product_name,
								NULLIF(tobp.product_sku, '') as sku,
								tobp.product_isbn as isbn,
								tobp.quantity,
								COALESCE(
									bpp.discounted_mrp,
									tobp.unit_price,
									0
								) as unit_price,
								(COALESCE(
									bpp.discounted_mrp,
									tobp.unit_price,
									0
								) * tobp.quantity) as total_price,
								tobp.weight,
								{$gst_expr} as gst,
								{$pkg_gst_expr}
							FROM tbl_order_bookset_products tobp
							LEFT JOIN erp_bookset_package_products bpp ON bpp.package_id = tobp.package_id
								AND bpp.product_type = tobp.product_type
								AND bpp.product_id = tobp.product_id
								AND bpp.status = 'active'
							{$pkg_join}
							{$tb_join}
							{$nb_join}
							{$st_join}
							WHERE tobp.order_item_id = '" . (int) $order_item_id . "'
							ORDER BY tobp.package_id, tobp.id ASC
						");

						if ($order_products_query->num_rows() > 0) {
							$order_products = $order_products_query->result_array();
							$packages_map = array();

							// Group products by package
							foreach ($order_products as $prod) {
								$pkg_id = $prod['package_id'];
								if (!isset($packages_map[$pkg_id])) {
									$packages_map[$pkg_id] = array(
										'package_id' => $pkg_id,
										'package_name' => $prod['package_name'],
										'package_price' => isset($prod['package_price']) ? $prod['package_price'] : 0,
										'package_gst' => isset($prod['package_gst']) ? (float) $prod['package_gst'] : 0,
										'books' => array()
									);
								}
								$packages_map[$pkg_id]['books'][] = array(
									'product_type' => $prod['product_type'],
									'product_id' => $prod['product_id'],
									'product_name' => $prod['product_name'],
									'sku' => $prod['sku'],
									'isbn' => $prod['isbn'],
									'quantity' => $prod['quantity'],
									'unit_price' => $prod['unit_price'],
									'total_price' => $prod['total_price'],
									'weight' => $prod['weight'],
									'gst' => isset($prod['gst']) ? (float) $prod['gst'] : 0,
									'gst_amount' => 0,
								);
							}

							$item->packages = array_values($packages_map);
							foreach ($item->packages as $pkg) {
								foreach ($pkg['books'] as $book) {
									$item->books[] = $book;
								}
							}
						}
					}
				}

				// Prefer ordered snapshot JSON (what customer bought) over live catalog IDs
				if (empty($item->packages) && !empty($item->bookset_packages_json)) {
					$json_data = json_decode($item->bookset_packages_json, true);
					if (is_array($json_data) && !empty($json_data['packages']) && is_array($json_data['packages'])) {
						foreach ($json_data['packages'] as $jp) {
							if (!is_array($jp)) {
								continue;
							}
							$pkg_price = 0.0;
							if (isset($jp['package_offer_price']) && (float) $jp['package_offer_price'] > 0) {
								$pkg_price = (float) $jp['package_offer_price'];
							} elseif (isset($jp['package_price']) && (float) $jp['package_price'] > 0) {
								$pkg_price = (float) $jp['package_price'];
							} elseif (isset($jp['total_with_gst']) && (float) $jp['total_with_gst'] > 0) {
								$pkg_price = (float) $jp['total_with_gst'];
							}
							$books = array();
							if (!empty($jp['products']) && is_array($jp['products'])) {
								foreach ($jp['products'] as $prod) {
									if (!is_array($prod)) {
										continue;
									}
									$pq = isset($prod['quantity']) ? max(1, (int) $prod['quantity']) : 1;
									$pu = isset($prod['unit_price']) ? (float) $prod['unit_price'] : 0;
									$pt = isset($prod['total_price']) ? (float) $prod['total_price'] : ($pu * $pq);
									$pname = !empty($prod['display_name']) ? $prod['display_name'] : (!empty($prod['product_name']) ? $prod['product_name'] : 'Product');
									$books[] = array(
										'product_type' => isset($prod['product_type']) ? $prod['product_type'] : '',
										'product_id' => isset($prod['product_id']) ? $prod['product_id'] : 0,
										'product_name' => $pname,
										'display_name' => $pname,
										'sku' => !empty($prod['product_sku']) ? $prod['product_sku'] : (!empty($prod['sku']) ? $prod['sku'] : ''),
										'product_sku' => !empty($prod['product_sku']) ? $prod['product_sku'] : (!empty($prod['sku']) ? $prod['sku'] : ''),
										'isbn' => !empty($prod['product_isbn']) ? $prod['product_isbn'] : (!empty($prod['isbn']) ? $prod['isbn'] : ''),
										'quantity' => $pq,
										'unit_price' => $pu,
										'total_price' => $pt,
										'weight' => isset($prod['weight']) ? $prod['weight'] : 0,
										'gst' => isset($prod['gst']) ? (float) $prod['gst'] : (isset($jp['gst']) ? (float) $jp['gst'] : 0),
										'gst_amount' => isset($prod['gst_amount']) ? (float) $prod['gst_amount'] : 0,
									);
								}
							}
							$item->packages[] = array(
								'package_id' => isset($jp['package_id']) ? $jp['package_id'] : 0,
								'package_name' => !empty($jp['package_name']) ? $jp['package_name'] : 'Package',
								'package_price' => $pkg_price,
								'package_gst' => isset($jp['gst']) ? (float) $jp['gst'] : 0,
								'category' => isset($jp['category']) ? $jp['category'] : '',
								'is_it' => isset($jp['is_it']) ? $jp['is_it'] : '',
								'note' => isset($jp['note']) ? $jp['note'] : '',
								'books' => $books,
							);
							foreach ($books as $book) {
								$item->books[] = $book;
							}
						}
					}
				}

				// Last resort: live catalog by package_id (may be deleted — prefer JSON above)
				if (empty($item->packages) && isset($item->package_id) && !empty($item->package_id)) {
					$package_ids = explode(',', $item->package_id);
					$package_ids = array_filter(array_map('trim', $package_ids));

					foreach ($package_ids as $package_id) {
						if (empty($package_id))
							continue;

						// Get package details
						$package_query = $this->db->query("SELECT id, package_name, package_price, package_offer_price, category, is_it FROM erp_bookset_packages WHERE id = '" . (int) $package_id . "' LIMIT 1");
						if ($package_query->num_rows() > 0) {
							$package = $package_query->row_array();

							// Use offer price if available, otherwise regular price
							$package_price = ($package['package_offer_price'] > 0) ? $package['package_offer_price'] : $package['package_price'];
							$package['package_price'] = $package_price;

							// Get books/products in this package
							$books_query = $this->db->query("
								SELECT
									bpp.id,
									bpp.product_type,
									bpp.product_id,
									bpp.quantity,
									bpp.display_name,
									bpp.display_name as product_name,
									bpp.discounted_mrp,
									bpp.discounted_mrp as unit_price,
									(bpp.discounted_mrp * bpp.quantity) as total_price,
									bpp.weight,
									'' as sku,
									'' as isbn,
									bpp.weight as product_weight
								FROM erp_bookset_package_products bpp
								WHERE bpp.package_id = '" . (int) $package_id . "'
								AND bpp.status = 'active'
								ORDER BY bpp.id ASC
							");

							$package['books'] = $books_query->result_array();
							$item->packages[] = $package;

							// Also add to flat books array for easy access
							foreach ($package['books'] as $book) {
								$item->books[] = $book;
							}
						}
					}
				}
			} else {
				// Handle regular products and uniforms - use thumbnail_img from tbl_order_items for individual orders
				if (!empty($item->product_id)) {

					// Check if it's a uniform (has erp_uniforms table with school_id and branch_id)
					// IMPORTANT: Prefer order item's school_id/branch_id (from tbl_order_items) over product's - order item reflects the branch the customer selected
					$use_school_id = isset($item->school_id) && !empty($item->school_id) ? (int) $item->school_id : null;
					$use_branch_id = isset($item->branch_id) && !empty($item->branch_id) ? (int) $item->branch_id : null;

					$uniform_query = $this->db->query("SELECT u.school_id, u.branch_id, usp.size_id FROM erp_uniforms u LEFT JOIN erp_uniform_size_prices usp ON u.id = usp.uniform_id WHERE u.id = '" . (int) $item->product_id . "' LIMIT 1");
					if ($uniform_query->num_rows() > 0) {
						$uniform = $uniform_query->row();

						// Fallback to product's school/branch if order item doesn't have them
						if (empty($use_school_id) && !empty($uniform->school_id))
							$use_school_id = (int) $uniform->school_id;
						if (empty($use_branch_id) && !empty($uniform->branch_id))
							$use_branch_id = (int) $uniform->branch_id;

						// Get school name if school_id exists
						if (!empty($use_school_id)) {
							$school_query = $this->db->query("SELECT school_name FROM erp_schools WHERE id = '" . $use_school_id . "' LIMIT 1");
							if ($school_query->num_rows() > 0) {
								$item->school_name = $school_query->row()->school_name;
							}
						}

						// Get branch name if branch_id exists
						if (!empty($use_branch_id)) {
							$branch_query = $this->db->query("SELECT branch_name FROM erp_school_branches WHERE id = '" . $use_branch_id . "' LIMIT 1");
							if ($branch_query->num_rows() > 0) {
								$item->branch_name = $branch_query->row()->branch_name;
							}
						}

						// Get size name if size_id exists
						$size_id = !empty($item->size_id) ? (int)$item->size_id : (!empty($uniform->size_id) ? (int)$uniform->size_id : 0);
						if ($size_id > 0) {
							$size_query = $this->db->query("SELECT name FROM erp_sizes WHERE id = '" . $size_id . "' LIMIT 1");
							if ($size_query->num_rows() > 0) {
								$item->size_name = $size_query->row()->name;
							}
						}

						// Get class name if class_id exists in order item
						$class_id = !empty($item->class_id) ? (int)$item->class_id : 0;
						if ($class_id > 0) {
							$class_query = $this->db->query("SELECT class_name FROM classes WHERE id = '" . $class_id . "' LIMIT 1");
							if ($class_query->num_rows() > 0) {
								$item->class_name = $class_query->row()->class_name;
							}
						}
					} else {
						// Check if it's a regular product (has product_variations table)
						$variation_query = $this->db->query("SELECT pvar.size FROM products p INNER JOIN product_variations pvar ON p.id = pvar.product_id WHERE p.id = '" . (int) $item->product_id . "' LIMIT 1");
						if ($variation_query->num_rows() > 0) {
							$variation = $variation_query->row();
							if (!empty($variation->size)) {
								// Get size name from oc_attribute_values
								$size_query = $this->db->query("SELECT name FROM oc_attribute_values WHERE attribute_id = '" . (int) $variation->size . "' LIMIT 1");
								if ($size_query->num_rows() > 0) {
									$item->size_name = $size_query->row()->name;
								}
							}
						}
					}

					// For individual products, use thumbnail_img from tbl_order_items if available
					// This simplifies the complex image lookup logic
					if ($item->order_type == 'individual' && !empty($item->thumbnail_img)) {
						$item->product_image = $item->thumbnail_img;
					}
				}
			}
		}

		// Get order addresses (billing and shipping) — by order_id, then order_unique_id / FK fallback
		$address_arr = array();
		if ($this->db->table_exists('tbl_order_address')) {
			$address_arr = $this->db->select('*')
				->from('tbl_order_address')
				->where('order_id', $order_id)
				->order_by('id', 'ASC')
				->get()
				->result();
			if (empty($address_arr) && !empty($order_data[0]->order_unique_id) && $this->db->field_exists('order_unique_id', 'tbl_order_address')) {
				$address_arr = $this->db->select('*')
					->from('tbl_order_address')
					->where('order_unique_id', $order_data[0]->order_unique_id)
					->order_by('id', 'ASC')
					->get()
					->result();
			}
			if (empty($address_arr) && !empty($order_data[0]->order_address)) {
				$by_fk = $this->db->select('*')
					->from('tbl_order_address')
					->where('id', (int) $order_data[0]->order_address)
					->limit(1)
					->get()
					->result();
				if (!empty($by_fk)) {
					$address_arr = $by_fk;
				}
			}
		}

		// If no addresses found, create default from order data
		if (empty($address_arr)) {
			$default_address = new stdClass();
			$default_address->name = $order_data[0]->user_name;
			$default_address->mobile_no = $order_data[0]->user_phone;
			$default_address->address = '';
			$default_address->city = '';
			$default_address->state = '';
			$default_address->country = 'India';
			$default_address->pincode = '';
			$default_address->landmark = '';
			$address_arr = array($default_address);
		}

		// When deliver at school/branch: if address is empty, use school/branch from order details/items with full address
		$addr_first = $address_arr[0];
		$addr_empty = empty($addr_first->address) && empty($addr_first->city) && empty($addr_first->state) && empty($addr_first->pincode);
		$address_from_school_branch = false;
		if ($addr_empty) {
			$order_school_id = isset($order_data[0]->school_id) ? (int)$order_data[0]->school_id : 0;
			$effective_school_id = $order_school_id;
			$effective_branch_id = 0;
			
			$first_oi = null;
			if (!empty($items_arr)) {
				foreach ($items_arr as $oi) {
					if (!empty($oi->branch_id)) {
						$effective_branch_id = (int)$oi->branch_id;
						break;
					}
				}
				if ($effective_school_id == 0) {
					foreach ($items_arr as $oi) {
						if (!empty($oi->school_id)) {
							$effective_school_id = (int)$oi->school_id;
							break;
						}
					}
				}
			}

			if ($effective_branch_id > 0) {
				$br = $this->db->select('sb.branch_name, sb.address, sb.pincode, s.school_name, c.name as city_name, st.name as state_name')
					->from('erp_school_branches sb')
					->join('erp_schools s', 's.id = sb.school_id', 'left')
					->join('cities c', 'c.id = sb.city_id', 'left')
					->join('states st', 'st.id = sb.state_id', 'left')
					->where('sb.id', $effective_branch_id)
					->limit(1)->get()->row();
				if ($br) {
					$addr_first->address = $br->branch_name . (!empty($br->school_name) ? ' (' . $br->school_name . ')' : '');
					if (!empty($br->address))
						$addr_first->address .= ', ' . $br->address;
					$addr_first->city = isset($br->city_name) ? $br->city_name : '';
					$addr_first->state = isset($br->state_name) ? $br->state_name : '';
					$addr_first->pincode = isset($br->pincode) ? $br->pincode : '';
					$address_from_school_branch = true;
				}
			} elseif ($effective_school_id > 0) {
				$sch = $this->db->select('s.school_name, s.address, s.pincode, c.name as city_name, st.name as state_name')
					->from('erp_schools s')
					->join('cities c', 'c.id = s.city_id', 'left')
					->join('states st', 'st.id = s.state_id', 'left')
					->where('s.id', $effective_school_id)
					->limit(1)->get()->row();
				if ($sch) {
					$addr_first->address = $sch->school_name;
					if (!empty($sch->address))
						$addr_first->address .= ', ' . $sch->address;
					$addr_first->city = isset($sch->city_name) ? $sch->city_name : '';
					$addr_first->state = isset($sch->state_name) ? $sch->state_name : '';
					$addr_first->pincode = isset($sch->pincode) ? $sch->pincode : '';
					$address_from_school_branch = true;
				}
			}
		}

		// Determine order type - first check type_order field in tbl_order_details
		$order_type = 'individual';
		if (!empty($order_data[0]->type_order)) {
			$order_type = strtolower($order_data[0]->type_order);
		} else {
			// Fallback: determine from order items
			$has_bookset = false;
			$has_uniform = false;

			foreach ($items_arr as $item) {
				if (isset($item->order_type)) {
					if ($item->order_type == 'bookset' || $item->order_type == 'package') {
						$has_bookset = true;
						break;
					} elseif ($item->order_type == 'uniform') {
						$has_uniform = true;
					}
				}
			}

			if ($has_bookset) {
				$order_type = 'bookset';
			} elseif ($has_uniform) {
				$order_type = 'uniform';
			}
		}

		// Canonical typed URL: /orders/{type}/view/{id} (legacy /orders/view/{id} redirects here)
		$resolved_scope = $this->normalize_order_type_scope($order_type);
		$requested_scope = $this->resolve_order_type_scope($type_scope);
		if ($resolved_scope !== '' && $requested_scope !== $resolved_scope) {
			redirect($this->orders_view_url($order_no, $resolved_scope));
			return;
		}

		// Get bookset products and info if order type is bookset
		$bookset_products = array();
		$bookset_info = null;
		if ($order_type == 'bookset') {
			// First, try to get bookset products from tbl_order_bookset_products (the actual ordered products)
			if ($this->db->table_exists('tbl_order_bookset_products')) {
				$bookset_products = $this->db->select('*')
					->from('tbl_order_bookset_products')
					->where('order_id', $order_id)
					->order_by('package_id', 'ASC')
					->order_by('id', 'ASC')
					->get()
					->result();
			}

			// If no products from tbl_order_bookset_products, try erp_bookset_order_products
			if (empty($bookset_products) && $this->db->table_exists('erp_bookset_order_products')) {
				$bookset_products = $this->db->select('*')
					->from('erp_bookset_order_products')
					->where('order_id', $order_id)
					->order_by('id', 'ASC')
					->get()
					->result();
			}

			// If no products from erp_bookset_order_products, try to get from bookset_packages_json in tbl_order_items
			if (empty($bookset_products) && !empty($items_arr)) {
				foreach ($items_arr as $item) {
					if (isset($item->order_type) && $item->order_type == 'bookset') {
						// Try to get bookset_packages_json from order item
						// Note: This field might be stored in a different way, so we'll use the data we have
						$bookset_id = isset($item->product_id) ? $item->product_id : null;
						$package_ids = isset($item->package_id) ? $item->package_id : '';

						// If package_ids exist, fetch products from packages
						if (!empty($package_ids)) {
							$package_id_array = explode(',', $package_ids);
							$package_id_array = array_filter(array_map('trim', $package_id_array));

							if (!empty($package_id_array) && $this->db->table_exists('erp_bookset_package_products')) {
								$package_products = $this->db->select('bpp.*, bp.package_name, bp.package_price')
									->from('erp_bookset_package_products bpp')
									->join('erp_bookset_packages bp', 'bp.id = bpp.package_id', 'left')
									->where_in('bpp.package_id', $package_id_array)
									->where('bpp.status', 'active')
									->order_by('bpp.package_id', 'ASC')
									->order_by('bpp.id', 'ASC')
									->get()
									->result();

								foreach ($package_products as $pkg_prod) {
									$bookset_products[] = (object) array(
										'package_id' => $pkg_prod->package_id,
										'package_name' => $pkg_prod->package_name,
										'package_price' => $pkg_prod->package_price,
										'product_id' => $pkg_prod->product_id,
										'product_type' => $pkg_prod->product_type,
										'product_name' => $pkg_prod->display_name,
										'product_sku' => '',
										'quantity' => $pkg_prod->quantity,
										'unit_price' => $pkg_prod->discounted_mrp,
										'total_price' => $pkg_prod->discounted_mrp * $pkg_prod->quantity,
									);
								}
							}
						}
						break; // Only process first bookset item
					}
				}
			}

			// Get bookset info (school, grade, board, student details) from order items
			if (!empty($items_arr)) {
				foreach ($items_arr as $item) {
					if (isset($item->order_type) && $item->order_type == 'bookset') {
						// Get info directly from order item
						$bookset_info = new stdClass();
						$bookset_info->school_id = isset($item->school_id) ? $item->school_id : null;
						$bookset_info->grade_id = isset($item->grade_id) ? $item->grade_id : null;
						$bookset_info->board_id = isset($item->board_id) ? $item->board_id : null;

						// If IDs are not set in direct fields, try to get them from bookset_packages_json
						if (
							(empty($bookset_info->school_id) || empty($bookset_info->grade_id) || empty($bookset_info->board_id)) &&
							isset($item->bookset_packages_json) && !empty($item->bookset_packages_json)
						) {
							$json_data = json_decode($item->bookset_packages_json, true);

							if (empty($bookset_info->school_id)) {
								if (is_array($json_data) && isset($json_data['school_id'])) {
									$bookset_info->school_id = $json_data['school_id'];
								} elseif (is_object($json_data) && isset($json_data->school_id)) {
									$bookset_info->school_id = $json_data->school_id;
								}
							}

							if (empty($bookset_info->grade_id)) {
								if (is_array($json_data) && isset($json_data['grade_id'])) {
									$bookset_info->grade_id = $json_data['grade_id'];
								} elseif (is_object($json_data) && isset($json_data->grade_id)) {
									$bookset_info->grade_id = $json_data->grade_id;
								}
							}

							if (empty($bookset_info->board_id)) {
								if (is_array($json_data) && isset($json_data['board_id'])) {
									$bookset_info->board_id = $json_data['board_id'];
								} elseif (is_object($json_data) && isset($json_data->board_id)) {
									$bookset_info->board_id = $json_data->board_id;
								}
							}
						}

						// DEBUG: Log what we found
						// error_log("Bookset Info - School: " . $bookset_info->school_id . ", Grade: " . $bookset_info->grade_id . ", Board: " . $bookset_info->board_id);
						$bookset_info->f_name = isset($item->f_name) ? $item->f_name : '';
						$bookset_info->m_name = isset($item->m_name) ? $item->m_name : '';
						$bookset_info->s_name = isset($item->s_name) ? $item->s_name : '';
						$bookset_info->dob = isset($item->dob) ? $item->dob : '';

						// Get roll_number - check direct field first, then JSON
						$roll_number = '';
						if (isset($item->roll_number) && !empty($item->roll_number)) {
							$roll_number = $item->roll_number;
						} elseif (isset($item->roll_no) && !empty($item->roll_no)) {
							$roll_number = $item->roll_no;
						} elseif (isset($item->bookset_packages_json) && !empty($item->bookset_packages_json)) {
							// Try to extract from JSON
							$json_data = json_decode($item->bookset_packages_json, true);
							if (is_array($json_data) && isset($json_data['roll_number'])) {
								$roll_number = $json_data['roll_number'];
							} elseif (is_array($json_data) && isset($json_data['roll_no'])) {
								$roll_number = $json_data['roll_no'];
							} elseif (is_object($json_data) && isset($json_data->roll_number)) {
								$roll_number = $json_data->roll_number;
							} elseif (is_object($json_data) && isset($json_data->roll_no)) {
								$roll_number = $json_data->roll_no;
							}
						}
						$bookset_info->roll_number = $roll_number;

						// Fetch school name if school_id exists
						if (!empty($bookset_info->school_id) && $this->db->table_exists('erp_schools')) {
							$school_row = $this->db->select('school_name')
								->from('erp_schools')
								->where('id', $bookset_info->school_id)
								->limit(1)
								->get()
								->row();
							if (!empty($school_row)) {
								$bookset_info->school_name = $school_row->school_name;
							}
						}

						// Fetch grade name if grade_id exists
						if (!empty($bookset_info->grade_id) && $this->db->table_exists('erp_textbook_grades')) {
							$grade_row = $this->db->select('name as grade_name')
								->from('erp_textbook_grades')
								->where('id', $bookset_info->grade_id)
								->limit(1)
								->get()
								->row();
							if (!empty($grade_row)) {
								$bookset_info->grade_name = $grade_row->grade_name;
							}
						}

						// Fetch board name if board_id exists
						if (!empty($bookset_info->board_id) && $this->db->table_exists('erp_school_boards')) {
							$board_row = $this->db->select('board_name')
								->from('erp_school_boards')
								->where('id', $bookset_info->board_id)
								->limit(1)
								->get()
								->row();
							if (!empty($board_row)) {
								$bookset_info->board_name = $board_row->board_name;
							}
						}

						break; // Only process first bookset item
					}
				}
			}
		}

		// Delivery mode: prefer delivery_type (POS), then flags/remark — never assume home when store/pickup/stall.
		$is_deliver_at_school = (isset($order_data[0]->is_deliver_at_school) && (int) $order_data[0]->is_deliver_at_school === 1);
		$delivery_mode = '';
		if (isset($order_data[0]->delivery_mode) && is_string($order_data[0]->delivery_mode)) {
			$delivery_mode = strtolower(trim((string) $order_data[0]->delivery_mode));
		}
		if ($delivery_mode === 'at_stall' || $delivery_mode === 'at-stall') {
			$delivery_mode = 'stall';
		}
		if ($delivery_mode === '' || !in_array($delivery_mode, array('home', 'school', 'store', 'stall'), true)) {
			$delivery_mode = '';
			if (isset($order_data[0]->delivery_type)) {
				$dt = strtolower(trim((string) $order_data[0]->delivery_type));
				if ($dt === 'pickup' || $dt === 'store') {
					$delivery_mode = 'store';
				} elseif ($dt === 'school') {
					$delivery_mode = 'school';
				} elseif ($dt === 'stall' || $dt === 'at_stall' || $dt === 'at-stall') {
					$delivery_mode = 'stall';
				} elseif ($dt === 'delivery' || $dt === 'home') {
					$delivery_mode = 'home';
				}
			}
		}
		if ($delivery_mode === '' && $is_deliver_at_school) {
			$delivery_mode = 'school';
		}
		if ($delivery_mode === '' && !empty($order_data[0]->remark) && preg_match('/delivery=(school|store|home|stall)/i', (string) $order_data[0]->remark, $dm_m)) {
			$delivery_mode = strtolower($dm_m[1]);
		}
		if ($delivery_mode === '' && !empty($order_data[0]->payment_response)) {
			$pr = json_decode((string) $order_data[0]->payment_response, true);
			if (is_array($pr) && !empty($pr['delivery_mode'])) {
				$pdm = strtolower(trim((string) $pr['delivery_mode']));
				if ($pdm === 'at_stall' || $pdm === 'at-stall') {
					$pdm = 'stall';
				}
				if (in_array($pdm, array('home', 'school', 'store', 'stall'), true)) {
					$delivery_mode = $pdm;
				}
			}
		}
		if ($delivery_mode === '' || $delivery_mode === 'home') {
			$addr_hint_str = (!empty($address_arr[0]->address)) ? strtolower(trim((string) $address_arr[0]->address)) : '';
			if ($addr_hint_str !== '' && (in_array($addr_hint_str, array('store pickup', 'counter sale', 'collect at store', 'pickup'), true) || strpos($addr_hint_str, 'store pickup') !== false || strpos($addr_hint_str, 'counter sale') !== false)) {
				$delivery_mode = 'store';
			} elseif ($addr_hint_str !== '' && (in_array($addr_hint_str, array('deliver at school', 'school delivery'), true) || strpos($addr_hint_str, 'deliver at school') !== false)) {
				$delivery_mode = 'school';
			}
		}
		if ($delivery_mode === '' || $delivery_mode === 'home') {
			$req_dt = strtolower(trim((string) $this->input->get('delivery_type')));
			if ($req_dt === 'pickup' || $req_dt === 'store') {
				$delivery_mode = 'store';
			} elseif ($req_dt === 'stall' || $req_dt === 'at_stall' || $req_dt === 'at-stall') {
				$delivery_mode = 'stall';
			} elseif ($req_dt === 'school') {
				$delivery_mode = 'school';
			}
		}
		if ($delivery_mode === '' || !in_array($delivery_mode, array('home', 'school', 'store', 'stall'), true)) {
			$delivery_mode = 'home';
		}
		if ($delivery_mode === 'school') {
			$is_deliver_at_school = true;
		}
		$store_address = isset($order_data[0]->store_address) ? trim((string) $order_data[0]->store_address) : '';
		$store_pincode = isset($order_data[0]->store_pincode) ? trim((string) $order_data[0]->store_pincode) : '';

		// Build uniform_info when school/branch available in order details/items (all uniform orders, or any order with school/branch)
		$uniform_info = null;
		$uniform_student_details = array();
		if (!empty($items_arr) || (!empty($order_data[0]->school_id))) {
			$first_oi = null;
			if (!empty($items_arr)) {
				foreach ($items_arr as $oi) {
					if (!empty($oi->branch_id) || !empty($oi->school_id)) {
						$first_oi = $oi;
						break;
					}
				}
			}
			
			$order_school_id = isset($order_data[0]->school_id) ? (int)$order_data[0]->school_id : 0;
			$effective_school_id = $order_school_id;
			$effective_branch_id = ($first_oi && !empty($first_oi->branch_id)) ? (int)$first_oi->branch_id : 0;
			if ($effective_school_id == 0 && $first_oi && !empty($first_oi->school_id)) {
				$effective_school_id = (int)$first_oi->school_id;
			}

			if ($effective_school_id > 0 || $effective_branch_id > 0) {
				$uniform_info = new stdClass();
				$uniform_info->school_name = '';
				$uniform_info->branch_name = '';
				$uniform_info->display_name = '';
				$uniform_info->address = '';

				if ($effective_branch_id > 0) {
					$br = $this->db->select('sb.branch_name, sb.address, sb.pincode, s.school_name, c.name as city_name, st.name as state_name')
						->from('erp_school_branches sb')
						->join('erp_schools s', 's.id = sb.school_id', 'left')
						->join('cities c', 'c.id = sb.city_id', 'left')
						->join('states st', 'st.id = sb.state_id', 'left')
						->where('sb.id', $effective_branch_id)
						->limit(1)->get()->row();
					if ($br) {
						$uniform_info->branch_name = $br->branch_name;
						$uniform_info->school_name = isset($br->school_name) ? $br->school_name : '';
						$uniform_info->display_name = $br->branch_name . (!empty($br->school_name) ? ' (' . $br->school_name . ')' : '');
						$addr_parts = array_filter([
							isset($br->address) ? $br->address : '',
							isset($br->city_name) ? $br->city_name : '',
							isset($br->state_name) ? $br->state_name : '',
							isset($br->pincode) ? $br->pincode : ''
						]);
						$uniform_info->address = implode(', ', $addr_parts);
					}
				} elseif ($effective_school_id > 0) {
					$sch = $this->db->select('s.school_name, s.address, s.pincode, c.name as city_name, st.name as state_name')
						->from('erp_schools s')
						->join('cities c', 'c.id = s.city_id', 'left')
						->join('states st', 'st.id = s.state_id', 'left')
						->where('s.id', $effective_school_id)
						->limit(1)->get()->row();
					if ($sch) {
						$uniform_info->school_name = isset($sch->school_name) ? $sch->school_name : '';
						$uniform_info->display_name = isset($sch->school_name) ? $sch->school_name : '';
						$addr_parts = array_filter([
							isset($sch->address) ? $sch->address : '',
							isset($sch->city_name) ? $sch->city_name : '',
							isset($sch->state_name) ? $sch->state_name : '',
							isset($sch->pincode) ? $sch->pincode : ''
						]);
						$uniform_info->address = implode(', ', $addr_parts);
					}
				}

				// Collect student details from order items (f_name, grade, roll_number, remarks)
				$seen_students = array();
				foreach ($items_arr as $oi) {
					$f_name = isset($oi->f_name) ? trim($oi->f_name) : '';
					$grade = isset($oi->grade) ? trim($oi->grade) : '';
					$roll_number = isset($oi->roll_number) ? trim($oi->roll_number) : '';
					$remarks = isset($oi->remarks) ? trim($oi->remarks) : '';
					$key = $f_name . '|' . $grade . '|' . $roll_number;
					if (!isset($seen_students[$key]) && ($f_name || $grade || $roll_number || $remarks)) {
						$seen_students[$key] = true;
						$uniform_student_details[] = (object) array(
							'f_name' => $f_name,
							'grade' => $grade,
							'roll_number' => $roll_number,
							'remarks' => $remarks
						);
					}
				}
			}
		}

		// When is_deliver_at_school and uniform_info not built from items, try address_from_school_branch
		if ($is_deliver_at_school && empty($uniform_info) && $address_from_school_branch && !empty($addr_first)) {
			$uniform_info = new stdClass();
			$uniform_info->display_name = isset($addr_first->address) ? $addr_first->address : '';
			$addr_parts = array_filter([
				isset($addr_first->city) ? $addr_first->city : '',
				isset($addr_first->state) ? $addr_first->state : '',
				isset($addr_first->pincode) ? $addr_first->pincode : ''
			]);
			$uniform_info->address = implode(', ', $addr_parts);
			$uniform_info->school_name = '';
			$uniform_info->branch_name = '';
		}

		// When deliver at school, collect student details from all items if not yet collected
		if ($is_deliver_at_school && empty($uniform_student_details) && !empty($items_arr)) {
			$seen_students = array();
			foreach ($items_arr as $oi) {
				$f_name = isset($oi->f_name) ? trim($oi->f_name) : '';
				$grade = isset($oi->grade) ? trim($oi->grade) : '';
				$roll_number = isset($oi->roll_number) ? trim($oi->roll_number) : '';
				$remarks = isset($oi->remarks) ? trim($oi->remarks) : '';
				$key = $f_name . '|' . $grade . '|' . $roll_number;
				if (!isset($seen_students[$key]) && ($f_name || $grade || $roll_number || $remarks)) {
					$seen_students[$key] = true;
					$uniform_student_details[] = (object) array(
						'f_name' => $f_name,
						'grade' => $grade,
						'roll_number' => $roll_number,
						'remarks' => $remarks
					);
				}
			}
		}

		// Get order status history from erp_order_status_history
		$status_history = array();
		if ($this->db->table_exists('erp_order_status_history')) {
			// Try to get order_id from erp_orders table
			// Note: erp_orders uses 'order_number', not 'order_unique_id'
			$erp_order = $this->db->select('id')
				->from('erp_orders')
				->where('order_number', $order_no)
				->limit(1)
				->get()
				->row();

			$erp_order_id = !empty($erp_order) ? $erp_order->id : null;

			// If order not found in erp_orders, it might be from tbl_order_details
			// In that case, check if there's a relationship via order_id
			// Since erp_order_status_history references erp_orders.id, 
			// we can only get history if order exists in erp_orders
			if (!empty($erp_order_id)) {
				$status_history = $this->db->select('*')
					->from('erp_order_status_history')
					->where('order_id', $erp_order_id)
					->order_by('created_at', 'ASC')
					->get()
					->result();
			}
		}

		// Get ALL status entries from tbl_order_status (order_id = tbl_order_details.id)
		$additional_status = array();
		if (!empty($order_data[0]->id)) {
			$additional_status = $this->db->select('*')
				->from('tbl_order_status')
				->where('order_id', $order_data[0]->id)
				->order_by('created_at', 'ASC')
				->get()
				->result();
		}

		$pos_activity = $this->_get_pos_activity_for_order($order_data[0]);
		$timeline_items = $this->_build_timeline_items($order_data, $additional_status, $status_history, $pos_activity);

		// Payment at School flag (is_deliver_at_school already set from tbl_order_details above)
		$is_payment_at_school = ($order_data[0]->payment_method == 'payment_at_school' || $order_data[0]->payment_method == 'payment_at_scho');

		// Has school/branch in order items (show badge like Bookset Order)
		$has_school_branch = false;
		if (!empty($items_arr)) {
			foreach ($items_arr as $oi) {
				if (!empty($oi->branch_id) || !empty($oi->school_id)) {
					$has_school_branch = true;
					break;
				}
			}
		}

		// Prepare page data
		$data['title'] = 'Order Details - ' . $order_no;
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->current_vendor['domain'];
		$data['order_data'] = $order_data;
		$data['items_arr'] = $items_arr;
		$data['address_arr'] = $address_arr;
		$data['current_page'] = 'Order Details';
		$data['order_type'] = $order_type;
		$data['order_type_scope'] = $this->normalize_order_type_scope($order_type);
		$data['orders_base_path'] = $this->orders_list_base_path($data['order_type_scope']);
		$back_delivery_type = trim((string) $this->input->get('delivery_type'));
		if ($back_delivery_type === '' && !empty($_SERVER['HTTP_REFERER'])) {
			$ref_query = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_QUERY);
			if (!empty($ref_query)) {
				parse_str($ref_query, $ref_params);
				if (!empty($ref_params['delivery_type'])) {
					$back_delivery_type = trim((string) $ref_params['delivery_type']);
				}
			}
		}
		$data['orders_back_url'] = $this->orders_back_url_for_order(
			$order_type,
			isset($order_data[0]->order_status) ? $order_data[0]->order_status : '',
			$back_delivery_type
		);
		if ($back_delivery_type !== '') {
			$sep = (strpos($data['orders_back_url'], '?') !== false) ? '&' : '?';
			$data['orders_back_url'] .= $sep . 'delivery_type=' . urlencode($back_delivery_type);
		}
		$data['bookset_products'] = $bookset_products;
		$data['bookset_info'] = $bookset_info;
		$data['uniform_info'] = $uniform_info;
		$data['uniform_student_details'] = $uniform_student_details;
		$data['is_payment_at_school'] = $is_payment_at_school;
		$data['is_deliver_at_school'] = $is_deliver_at_school;
		$data['delivery_mode'] = $delivery_mode;
		$data['store_address'] = $store_address;
		$data['store_pincode'] = $store_pincode;
		$data['has_school_branch'] = $has_school_branch;
		$data['status_history'] = $status_history;
		$data['additional_status'] = $additional_status;
		$data['pos_activity'] = $pos_activity;
		$data['timeline_items'] = $timeline_items;
		$data['order_id'] = isset($order_data[0]->id) ? $order_data[0]->id : 0;
		$data['deliver_later_products'] = array();
		if (!empty($data['order_id'])) {
			$dl_filters = array(
				'order_id' => (int) $data['order_id'],
				'order_type_scope' => !empty($data['order_type_scope']) ? $data['order_type_scope'] : 'bookset',
			);
			$data['deliver_later_products'] = $this->Order_model->get_deliver_later_pending_products(0, $dl_filters, 100, true);
		}

		// Parse children_data JSON from order
		$children_data = array();
		if (!empty($order_data[0]->children_data)) {
			$parsed = json_decode($order_data[0]->children_data, true);
			if (is_array($parsed) && !empty($parsed)) {
				$children_data = $parsed;
			}
		}
		$data['children_data'] = $children_data;

		// Courier info for self-delivery orders (from erp_master_courier)
		$data['courier_info'] = null;
		$erp_courier_id = isset($order_data[0]->erp_courier_id) ? (int) $order_data[0]->erp_courier_id : 0;
		if ($erp_courier_id > 0) {
			$data['courier_info'] = $this->Courier_model->get_courier_by_id($erp_courier_id, $this->current_vendor['id']);
		}

		// Agent and School info for App orders
		$data['agent_name'] = '';
		$data['app_school_name'] = '';
		if (isset($order_data[0]->source) && $order_data[0]->source == 'app') {
			if (!empty($order_data[0]->agent_id)) {
				// Load master database for agent info
				$master_db = $this->load->database('master', TRUE);
				$agent = $master_db->select('username')->from('erp_agent_users')->where('id', $order_data[0]->agent_id)->get()->row();
				$data['agent_name'] = $agent ? $agent->username : 'Unknown Agent';
			}
			if (!empty($order_data[0]->school_id)) {
				$school = $this->db->select('school_name')->from('erp_schools')->where('id', $order_data[0]->school_id)->get()->row();
				$data['app_school_name'] = $school ? $school->school_name : 'Unknown School';
			}
		}

		// Warehouse stock lookup for Order View (stall staff see only their assigned warehouses)
		$ov_stock_warehouses = array();
		$ov_selected_stock_wh_id = 0;
		$ov_stock_by_wh_key = array(); // [wh_id => ["type:legacy_id" => qty]]
		if ($this->db->table_exists('erp_purchase_warehouses') && $this->db->table_exists('inventory_locations') && $this->db->table_exists('inventory_stock_snapshot')) {
			$is_staff_user = (function_exists('vendor_is_staff') && vendor_is_staff());
			$staff_wh_ids = $is_staff_user ? $this->getStaffWarehouseIds() : array();
			$this->db->select('w.id, w.warehouse_name, w.is_stall, il.id AS location_id')
				->from('erp_purchase_warehouses w')
				->join('inventory_locations il', "il.location_type = 'warehouse' AND il.location_ref_id = w.id", 'left')
				->where('w.status', 1)
				->order_by('w.warehouse_name', 'ASC');
			if ($is_staff_user) {
				if (!empty($staff_wh_ids)) {
					$this->db->where_in('w.id', $staff_wh_ids);
				} else {
					$this->db->where('1 = 0', null, false);
				}
			}
			$wh_rows = $this->db->get()->result_array();
			$loc_to_wh = array();
			foreach ($wh_rows as $wr) {
				$wid = (int) $wr['id'];
				$lid = !empty($wr['location_id']) ? (int) $wr['location_id'] : 0;
				$ov_stock_warehouses[] = array(
					'id' => $wid,
					'name' => (string) $wr['warehouse_name'],
					'is_stall' => !empty($wr['is_stall']) ? 1 : 0,
					'location_id' => $lid,
				);
				if ($lid > 0) {
					$loc_to_wh[$lid] = $wid;
				}
				$ov_stock_by_wh_key[$wid] = array();
			}
			if (!empty($ov_stock_warehouses)) {
				$req_wh = (int) $this->input->get('stock_wh');
				$ord_loc = isset($order_data[0]->pos_location_id) ? (int) $order_data[0]->pos_location_id : 0;
				foreach ($ov_stock_warehouses as $sw) {
					if ($req_wh > 0 && $sw['id'] === $req_wh) {
						$ov_selected_stock_wh_id = $sw['id'];
						break;
					}
				}
				if ($ov_selected_stock_wh_id <= 0 && $ord_loc > 0) {
					foreach ($ov_stock_warehouses as $sw) {
						if ($sw['id'] === $ord_loc || $sw['location_id'] === $ord_loc) {
							$ov_selected_stock_wh_id = $sw['id'];
							break;
						}
					}
				}
				if ($ov_selected_stock_wh_id <= 0) {
					$ov_selected_stock_wh_id = $ov_stock_warehouses[0]['id'];
				}
				if (!empty($loc_to_wh) && $this->db->table_exists('erp_products')) {
					$loc_ids = array_keys($loc_to_wh);
					$snap_rows = $this->db->select('s.location_id, s.qty_available, p.type, p.legacy_id')
						->from('inventory_stock_snapshot s')
						->join('erp_products p', 'p.id = s.item_ref_id', 'inner')
						->where('s.item_type', 'book')
						->where_in('s.location_id', $loc_ids)
						->get()->result_array();
					foreach ($snap_rows as $sr) {
						$lid = (int) $sr['location_id'];
						$wid = isset($loc_to_wh[$lid]) ? $loc_to_wh[$lid] : 0;
						if ($wid <= 0) continue;
						$ptype = strtolower(trim((string) $sr['type']));
						$lid_legacy = (int) $sr['legacy_id'];
						if ($lid_legacy > 0) {
							$k = $ptype . ':' . $lid_legacy;
							$ov_stock_by_wh_key[$wid][$k] = (float) $sr['qty_available'];
						}
					}
				}
			}
		}
		$data['ov_stock_warehouses'] = $ov_stock_warehouses;
		$data['ov_selected_stock_wh_id'] = $ov_selected_stock_wh_id;
		$data['ov_stock_by_wh_key'] = $ov_stock_by_wh_key;
		$data['ov_is_vendor_staff'] = (function_exists('vendor_is_staff') && vendor_is_staff());

		$this->load->helper('qrcode');
		$data['order_qr_payload'] = erp_order_qr_payload($order_data[0]->order_unique_id);
		$data['order_qr_url'] = base_url('orders/order_qr/' . rawurlencode((string)$order_data[0]->order_unique_id));
		$data['order_from_scan'] = ((string)$this->input->get('scan') === '1');

		// Content view is rendered before index_template loads $enabled_features —
		// resolve POS Books here so the Edit button gate works.
		$data['pos_books_feature_enabled'] = false;
		if ($this->db->table_exists('vendor_features')) {
			$pos_feat = $this->db->select('id')
				->from('vendor_features')
				->where('is_enabled', 1)
				->where_in('feature_slug', array('pos-books', 'pos_books'))
				->limit(1)
				->get()
				->row_array();
			$data['pos_books_feature_enabled'] = !empty($pos_feat);
		}

		// Load content view
		$data['content'] = $this->load->view('vendor/orders/view', $data, TRUE);

		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Get order timeline HTML (AJAX) for display in orders list modal
	 *
	 * @param	string	$order_no	Order unique ID
	 * @return	void
	 */
	public function get_order_timeline($order_no)
	{
		$order_data = $this->Order_model->get_order($order_no);
		if (!$order_data || empty($order_data)) {
			header('Content-Type: text/html; charset=utf-8');
			echo '<p class="text-muted">Order not found.</p>';
			return;
		}

		$order_id = $order_data[0]->id;

		// Get status history from erp_order_status_history
		$status_history = array();
		if ($this->db->table_exists('erp_order_status_history')) {
			$erp_order = $this->db->select('id')->from('erp_orders')->where('order_number', $order_no)->limit(1)->get()->row();
			$erp_order_id = !empty($erp_order) ? $erp_order->id : null;
			if (!empty($erp_order_id)) {
				$status_history = $this->db->select('*')->from('erp_order_status_history')
					->where('order_id', $erp_order_id)->order_by('created_at', 'ASC')->get()->result();
			}
		}

		// Get ALL status entries from tbl_order_status (order_id = tbl_order_details.id)
		$additional_status = array();
		if (!empty($order_id)) {
			$additional_status = $this->db->select('*')->from('tbl_order_status')
				->where('order_id', $order_id)
				->order_by('created_at', 'ASC')->get()->result();
		}

		$pos_activity = $this->_get_pos_activity_for_order($order_data[0]);
		$timeline_items = $this->_build_timeline_items($order_data, $additional_status, $status_history, $pos_activity);

		$data['order_data'] = $order_data;
		$data['timeline_items'] = $timeline_items;
		$data['order_no'] = $order_no;
		$data['timeline_embed'] = (strtolower(trim((string)$this->input->get('embed'))) === 'pos');

		$this->load->view('vendor/orders/timeline_partial', $data);
	}

	/**
	 * Resolve a scanned QR / barcode to an order (AJAX JSON).
	 * Accepts ERPORD:{id}, plain order id, or order view URL.
	 */
	public function scan_lookup()
	{
		header('Content-Type: application/json; charset=utf-8');
		$this->load->helper('qrcode');
		$raw = $this->input->post('code');
		if ($raw === null || $raw === '') {
			$raw = $this->input->get('code');
		}
		$order_no = erp_parse_order_scan_code($raw);
		if ($order_no === '') {
			echo json_encode(array(
				'success' => false,
				'message' => 'Invalid scan code. Expected an order QR or order number.',
			));
			return;
		}

		$order_data = $this->Order_model->get_order($order_no);
		if (!$order_data || empty($order_data[0])) {
			echo json_encode(array(
				'success' => false,
				'message' => 'Order not found: ' . $order_no,
			));
			return;
		}

		$o = $order_data[0];
		$type = isset($o->type_order) ? (string)$o->type_order : '';
		$view_url = $this->orders_view_url($o->order_unique_id, $type);

		$pay = strtolower(trim((string)(isset($o->payment_status) ? $o->payment_status : '')));
		$is_paid = in_array($pay, array('success', 'paid', 'captured'), true);
		$status = (string)(isset($o->order_status) ? $o->order_status : '');
		$is_delivered = ($status === '4');
		$is_cancelled = ($status === '5');

		$dm = isset($o->delivery_mode) ? strtolower(trim((string)$o->delivery_mode)) : '';
		$dt = isset($o->delivery_type) ? strtolower(trim((string)$o->delivery_type)) : '';
		$delivery_qs = '';
		if (in_array($dm, array('store', 'stall', 'school'), true) || in_array($dt, array('pickup', 'store', 'stall', 'school'), true)) {
			$map = array('pickup' => 'store', 'store' => 'store', 'stall' => 'stall', 'school' => 'school');
			$key = $dm !== '' ? $dm : $dt;
			if (isset($map[$key])) {
				$delivery_qs = 'delivery_type=' . $map[$key];
			} elseif ($dt === 'pickup') {
				$delivery_qs = 'delivery_type=store';
			}
		} elseif ($dm === 'home' || $dt === 'delivery' || $dt === 'address') {
			$delivery_qs = 'delivery_type=address';
		}
		if ($delivery_qs !== '') {
			$view_url .= (strpos($view_url, '?') !== false ? '&' : '?') . $delivery_qs;
		}
		$view_url .= (strpos($view_url, '?') !== false ? '&' : '?') . 'scan=1';

		$can_mark_delivered = $is_paid && !$is_delivered && !$is_cancelled;

		echo json_encode(array(
			'success' => true,
			'order_unique_id' => (string)$o->order_unique_id,
			'order_id' => (int)$o->id,
			'payment_status' => $pay,
			'order_status' => $status,
			'is_paid' => $is_paid,
			'is_delivered' => $is_delivered,
			'is_cancelled' => $is_cancelled,
			'can_mark_delivered' => $can_mark_delivered,
			'customer_name' => isset($o->user_name) ? (string)$o->user_name : '',
			'customer_phone' => isset($o->user_phone) ? (string)$o->user_phone : '',
			'source' => isset($o->source) ? strtolower(trim((string)$o->source)) : '',
			'view_url' => $view_url,
			'invoice_url' => base_url('orders/download_invoice/' . rawurlencode((string)$o->order_unique_id) . '?print=1'),
			'qr_payload' => erp_order_qr_payload($o->order_unique_id),
		));
	}

	/**
	 * PNG QR for an order (unique ERPORD:{id} payload).
	 * The response must start with the PNG signature. A leading UTF-8 BOM
	 * makes the browser reject the image on the order page.
	 */
	public function order_qr($order_no = '')
	{
		$this->load->helper('qrcode');
		$order_no = rawurldecode(trim((string)$order_no));
		if ($order_no === '') {
			show_404();
			return;
		}
		$order_data = $this->Order_model->get_order($order_no);
		if (!$order_data || empty($order_data[0])) {
			show_404();
			return;
		}
		$payload = erp_order_qr_payload($order_data[0]->order_unique_id);
		$png = $this->build_order_qr_png($payload);
		if ($png === null) {
			show_error('QR generation failed', 500);
			return;
		}
		$this->send_order_qr_png($png);
	}

	/**
	 * Build order QR PNG bytes, regenerating a cached file that is not a clean PNG.
	 *
	 * @param	string	$payload
	 * @return	string|null
	 */
	private function build_order_qr_png($payload)
	{
		$payload = trim((string)$payload);
		if ($payload === '' || !function_exists('imagepng')) {
			return null;
		}

		$folder = FCPATH . 'uploads/vendor_picqer_barcode/';
		if (!is_dir($folder)) {
			@mkdir($folder, 0777, true);
		}
		if (!is_dir($folder) || !is_writable($folder)) {
			$folder = FCPATH . 'uploads/qrtemp/';
			if (!is_dir($folder)) {
				@mkdir($folder, 0777, true);
			}
		}
		if (!is_dir($folder) || !is_writable($folder)) {
			$folder = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR;
		}

		if (!defined('QR_CACHEABLE')) {
			define('QR_CACHEABLE', false);
		}
		if (!defined('QR_FIND_BEST_MASK')) {
			define('QR_FIND_BEST_MASK', false);
		}
		if (!defined('QR_FIND_FROM_RANDOM')) {
			define('QR_FIND_FROM_RANDOM', false);
		}
		if (!defined('QR_DEFAULT_MASK')) {
			define('QR_DEFAULT_MASK', 2);
		}
		if (!defined('QR_LOG_DIR')) {
			define('QR_LOG_DIR', false);
		}
		if (!defined('QR_TEMP_DIR')) {
			$temp_dir = FCPATH . 'uploads/qrtemp/';
			if (!is_dir($temp_dir)) {
				@mkdir($temp_dir, 0777, true);
			}
			if (!is_dir($temp_dir) || !is_writable($temp_dir)) {
				$temp_dir = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR;
			}
			define('QR_TEMP_DIR', $temp_dir);
		}

		$qrlib = APPPATH . 'libraries/phpqrcode/qrlib.php';
		if (!is_file($qrlib)) {
			return null;
		}

		$file = $folder . 'ord_' . md5($payload) . '.png';
		$png = $this->read_clean_png_file($file);
		if ($png !== null) {
			return $png;
		}

		try {
			include_once $qrlib;
			if (!class_exists('QRcode', false)) {
				return null;
			}
			QRcode::png($payload, $file, QR_ECLEVEL_M, 6, 1);
		} catch (Throwable $e) {
			log_message('error', 'Order QR generation failed: ' . $e->getMessage());
			return null;
		}

		return $this->read_clean_png_file($file);
	}

	/**
	 * Read a PNG file and drop any bytes before the PNG signature.
	 *
	 * @param	string	$file
	 * @return	string|null
	 */
	private function read_clean_png_file($file)
	{
		if (!is_file($file) || filesize($file) < 64) {
			return null;
		}
		$data = @file_get_contents($file);
		if (!is_string($data) || $data === '') {
			return null;
		}
		$sig = "\x89PNG\r\n\x1a\n";
		$pos = strpos($data, $sig);
		if ($pos === false) {
			return null;
		}
		if ($pos > 0) {
			$data = substr($data, $pos);
			@file_put_contents($file, $data);
		}
		return $data;
	}

	/**
	 * Send PNG bytes with no leading output (BOM, notices, whitespace).
	 *
	 * @param	string	$png
	 * @return	void
	 */
	private function send_order_qr_png($png)
	{
		while (ob_get_level() > 0) {
			@ob_end_clean();
		}
		header('Content-Type: image/png');
		header('Cache-Control: private, max-age=86400');
		header('Content-Length: ' . strlen($png));
		echo $png;
		exit;
	}

	/**
	 * Load POS activity rows for an order (by entity id / unique id).
	 */
	private function _get_pos_activity_for_order($order)
	{
		if (empty($order) || !$this->db->table_exists('erp_pos_activity_log')) {
			return array();
		}
		$order_id = isset($order->id) ? (int)$order->id : 0;
		$order_uid = isset($order->order_unique_id) ? trim((string)$order->order_unique_id) : '';
		if ($order_id <= 0 && $order_uid === '') {
			return array();
		}
		$this->db->from('erp_pos_activity_log');
		$this->db->group_start();
		if ($order_id > 0) {
			$this->db->where('entity_id', $order_id);
		}
		if ($order_uid !== '') {
			if ($order_id > 0) {
				$this->db->or_where('entity_label', $order_uid);
			} else {
				$this->db->where('entity_label', $order_uid);
			}
		}
		$this->db->group_end();
		$this->db->order_by('created_at', 'ASC');
		return $this->db->get()->result();
	}

	private function _timeline_delivery_label($mode)
	{
		$mode = strtolower(trim((string)$mode));
		if ($mode === 'school' || $mode === 'pickup_school') return 'At school';
		if ($mode === 'home' || $mode === 'delivery') return 'At home';
		if ($mode === 'store' || $mode === 'pickup') return 'At store';
		if ($mode === 'stall' || $mode === 'at_stall' || $mode === 'at-stall') return 'At stall';
		return $mode !== '' ? ucfirst($mode) : '';
	}

	private function _timeline_parse_who_when_from($notes)
	{
		$out = array('who' => '', 'when' => '', 'from' => '', 'details' => array());
		$notes = trim((string)$notes);
		if ($notes === '') {
			return $out;
		}
		$parts = preg_split('/\s*·\s*/u', $notes);
		$leftover = array();
		foreach ($parts as $part) {
			$part = trim($part);
			if ($part === '') continue;
			if (stripos($part, 'Who:') === 0) {
				$who = trim(substr($part, 4));
				$who = preg_replace('/\s*\(user\s*#?\s*\d+\)\s*/i', '', $who);
				$who = preg_replace('/\s*\(user\s*#\s*\d+\)\s*/i', '', $who);
				$out['who'] = trim($who);
			} elseif (stripos($part, 'When:') === 0) {
				$out['when'] = trim(substr($part, 5));
			} elseif (stripos($part, 'From:') === 0) {
				$out['from'] = trim(substr($part, 5));
			} else {
				$leftover[] = $part;
			}
		}
		$out['details'] = $leftover;
		return $out;
	}

	/**
	 * Build timeline items array from order data, status history, and POS activity.
	 */
	private function _build_timeline_items($order_data, $additional_status, $status_history, $pos_activity = array())
	{
		$status_title_map = array(
			'1' => 'New Order / Pending',
			'2' => 'Processing',
			'3' => 'Out for Delivery',
			'4' => 'Delivered',
			'5' => 'Cancelled',
			'6' => 'Ready for Shipment',
			'7' => 'Return',
			'Payment Marked' => 'Payment Marked',
			'Payment Reversed' => 'Payment Reversed',
			'Delivery Updated' => 'Delivery Updated',
			'Delivery Reversed' => 'Delivery Reversed',
			'Deliver Later · Handed Over' => 'Deliver Later · Handed Over',
			'Deliver Later · Reverted' => 'Deliver Later · Reverted',
		);

		$timeline_items = array();
		$od = $order_data[0];

		$placed_bits = array();
		$source = isset($od->source) ? strtolower(trim((string)$od->source)) : '';
		if ($source === 'pos') {
			$placed_bits[] = 'Source: POS Counter';
		} elseif ($source !== '') {
			$placed_bits[] = 'Source: ' . ucfirst($source);
		}
		$pay_status = isset($od->payment_status) ? strtolower(trim((string)$od->payment_status)) : '';
		$pay_method_raw = isset($od->payment_method) ? strtolower(trim((string)$od->payment_method)) : '';
		$is_pay_later = in_array($pay_method_raw, array('payment_at_school', 'payment_at_scho', 'pay_later'), true)
			|| in_array($pay_status, array('payment_at_school', 'payment_at_scho', 'pay_later'), true);
		$pay_method_label = '';
		if ($is_pay_later) {
			$pay_method_label = 'Pay Later';
		} elseif ($pay_method_raw === 'cod') {
			$pay_method_label = 'Cash on Delivery';
		} elseif ($pay_method_raw !== '' && $pay_method_raw !== 'pending') {
			$pay_method_label = ucwords(str_replace('_', ' ', $pay_method_raw));
		}
		$is_paid_status = in_array($pay_status, array('paid', 'captured'), true)
			|| ($pay_status === 'success' && !$is_pay_later && $pay_method_raw !== 'cod');
		if ($is_pay_later && $pay_status === 'success') {
			// Only treat Pay Later as Paid if a Payment Marked event exists in status/POS logs
			$has_payment_marked_log = false;
			if (!empty($additional_status)) {
				foreach ($additional_status as $_st) {
					if (isset($_st->status_title) && stripos((string)$_st->status_title, 'Payment') !== false) {
						$has_payment_marked_log = true;
						break;
					}
				}
			}
			if (!$has_payment_marked_log && !empty($pos_activity)) {
				foreach ($pos_activity as $_pa) {
					if (isset($_pa->action) && $_pa->action === 'mark_payment') {
						$has_payment_marked_log = true;
						break;
					}
				}
			}
			$is_paid_status = $has_payment_marked_log;
		}
		if ($pay_method_label !== '' || $pay_status !== '') {
			$pay_state_label = $is_paid_status ? 'Paid' : ($pay_status === 'failed' ? 'Failed' : 'Pending');
			$placed_bits[] = 'Payment: ' . ($pay_method_label !== '' ? $pay_method_label : ucfirst($pay_status)) . ' (' . $pay_state_label . ')';
		}
		$delivery_mode = '';
		if (isset($od->delivery_type)) {
			$dt = strtolower(trim((string)$od->delivery_type));
			if ($dt === 'pickup' || $dt === 'store') $delivery_mode = 'store';
			elseif ($dt === 'school') $delivery_mode = 'school';
			elseif ($dt === 'stall' || $dt === 'at_stall' || $dt === 'at-stall') $delivery_mode = 'stall';
			elseif ($dt === 'delivery' || $dt === 'home') $delivery_mode = 'home';
		}
		if ($delivery_mode === '' && !empty($od->is_deliver_at_school)) {
			$delivery_mode = 'school';
		}
		if ($delivery_mode === '' && !empty($od->remark) && preg_match('/delivery=(school|store|home|stall)/i', (string)$od->remark, $m)) {
			$delivery_mode = strtolower($m[1]);
		}
		$deliver_label = $this->_timeline_delivery_label($delivery_mode);
		if ($deliver_label !== '') {
			$placed_bits[] = 'Delivery: ' . $deliver_label;
		}
		if (isset($od->delivery_charge) && (float)$od->delivery_charge > 0) {
			$placed_bits[] = 'Shipping: ₹' . number_format((float)$od->delivery_charge, 2);
		}
		if (!empty($od->user_name)) {
			$placed_bits[] = 'Customer: ' . $od->user_name;
		}
		$timeline_items[] = array(
			'status' => 'Order Placed',
			'date' => $od->order_date,
			'completed' => true,
			'notes' => implode(' · ', $placed_bits),
			'who' => '',
			'from' => $source === 'pos' ? 'POS Counter' : ($source === 'web' ? 'Website' : ($source !== '' ? ucfirst($source) : '')),
			'meta' => array()
		);

		if (!empty($additional_status)) {
			foreach ($additional_status as $status) {
				$title_key = isset($status->status_title) ? (string)$status->status_title : '';
				$display_status = isset($status_title_map[$title_key]) ? $status_title_map[$title_key] : $title_key;
				$notes = isset($status->status_desc) ? (string)$status->status_desc : '';
				if ($display_status === 'New Order / Pending' || is_numeric($title_key)) {
					if (stripos($notes, 'Delivery type changed') === 0) {
						$display_status = 'Delivery Type Changed';
					} elseif (stripos($notes, 'Shipping address updated') === 0) {
						$display_status = 'Shipping Address Updated';
					}
				}
				$parsed = $this->_timeline_parse_who_when_from($notes);
				$timeline_items[] = array(
					'status' => $display_status,
					'date' => $status->created_at,
					'completed' => true,
					'notes' => $notes,
					'who' => $parsed['who'],
					'from' => $parsed['from'],
					'meta' => $parsed['details']
				);
			}
		}

		// Fallback: Deliver Later handovers stored only on bookset JSON (before timeline logging).
		$has_dl_timeline = false;
		foreach ($timeline_items as $_ti_dl) {
			if (stripos((string) $_ti_dl['status'], 'Deliver Later') !== false) {
				$has_dl_timeline = true;
				break;
			}
		}
		if (!$has_dl_timeline && !empty($od->id) && $this->db->table_exists('tbl_order_items') && $this->db->field_exists('bookset_packages_json', 'tbl_order_items')) {
			$oi_dl_rows = $this->db->select('bookset_packages_json')
				->from('tbl_order_items')
				->where('order_id', (int) $od->id)
				->get()
				->result_array();
			foreach ($oi_dl_rows as $_oi_dl) {
				$_dec = json_decode((string) $_oi_dl['bookset_packages_json'], true);
				if (!is_array($_dec) || empty($_dec['packages']) || !is_array($_dec['packages'])) {
					continue;
				}
				foreach ($_dec['packages'] as $_pkg) {
					$_pkg_name = !empty($_pkg['package_name']) ? (string) $_pkg['package_name'] : '';
					if (empty($_pkg['deliver_later_delivered']) || !is_array($_pkg['deliver_later_delivered'])) {
						continue;
					}
					foreach ($_pkg['deliver_later_delivered'] as $_dl) {
						$_pn = !empty($_dl['display_name']) ? (string) $_dl['display_name'] : (!empty($_dl['product_name']) ? (string) $_dl['product_name'] : '');
						if ($_pn === '' || empty($_dl['delivered_at'])) {
							continue;
						}
						$_who = !empty($_dl['delivered_by']) ? (string) $_dl['delivered_by'] : '';
						$_bits = array('Deliver Later item handed over: ' . $_pn);
						if ($_pkg_name !== '') {
							$_bits[] = 'Package: ' . $_pkg_name;
						}
						if ($_who !== '') {
							$_bits[] = 'Who: ' . $_who;
						}
						$_bits[] = 'When: ' . $_dl['delivered_at'];
						$timeline_items[] = array(
							'status' => 'Deliver Later · Handed Over',
							'date' => $_dl['delivered_at'],
							'completed' => true,
							'notes' => implode(' · ', $_bits),
							'who' => $_who,
							'from' => '',
							'meta' => array()
						);
					}
				}
			}
		}

		if (!empty($od->track_date) && !empty($od->erp_courier_id)) {
			$has_courier = false;
			foreach ($timeline_items as $item) {
				if (stripos($item['status'], 'Courier') !== false || stripos($item['status'], 'Shipper') !== false) {
					$has_courier = true;
					break;
				}
			}
			if (!$has_courier) {
				$timeline_items[] = array(
					'status' => 'Courier Assigned',
					'date' => $od->track_date,
					'completed' => true,
					'notes' => 'Courier and tracking details added',
					'who' => '',
					'from' => '',
					'meta' => array()
				);
			}
		}
		if (!empty($od->ready_to_ship_time)) {
			$has_ready = false;
			foreach ($timeline_items as $item) {
				if (stripos($item['status'], 'Ready to Ship') !== false) {
					$has_ready = true;
					break;
				}
			}
			if (!$has_ready) {
				$timeline_items[] = array(
					'status' => 'Ready to Ship',
					'date' => $od->ready_to_ship_time,
					'completed' => true,
					'notes' => 'Order marked as ready to ship',
					'who' => '',
					'from' => '',
					'meta' => array()
				);
			}
		}
		if (!empty($od->shipping_label)) {
			$has_label = false;
			foreach ($timeline_items as $item) {
				if (stripos($item['status'], 'Label') !== false || stripos($item['status'], 'label') !== false) {
					$has_label = true;
					break;
				}
			}
			if (!$has_label) {
				$timeline_items[] = array(
					'status' => 'Shipping Label Generated',
					'date' => !empty($od->processing_date) ? $od->processing_date : $od->order_date,
					'completed' => true,
					'notes' => 'Shipping label has been generated',
					'who' => '',
					'from' => '',
					'meta' => array()
				);
			}
		}

		// Delivered fields on order (if status row missing)
		if (!empty($od->delivery_date) && (string)$od->order_status === '4') {
			$has_delivered = false;
			foreach ($timeline_items as $item) {
				if (stripos($item['status'], 'Delivered') !== false) {
					$has_delivered = true;
					break;
				}
			}
			if (!$has_delivered) {
				$del_bits = array();
				if (!empty($od->delivered_by_name)) {
					$del_bits[] = 'Who: ' . $od->delivered_by_name;
				}
				$del_bits[] = 'When: ' . $od->delivery_date;
				if ($deliver_label !== '') {
					$del_bits[] = 'Delivery: ' . $deliver_label;
				}
				$timeline_items[] = array(
					'status' => 'Delivered',
					'date' => $od->delivery_date,
					'completed' => true,
					'notes' => implode(' · ', $del_bits),
					'who' => !empty($od->delivered_by_name) ? $od->delivered_by_name : '',
					'from' => $source === 'pos' ? 'POS Counter' : '',
					'meta' => array()
				);
			}
		}

		if (!empty($status_history)) {
			foreach ($status_history as $history) {
				if (isset($history->status_type) && $history->status_type == 'order_status') {
					$status_label = '';
					switch (isset($history->new_status) ? $history->new_status : '') {
						case '1':
							$status_label = 'Pending';
							break;
						case '2':
							$status_label = 'Processing';
							break;
						case '3':
							$status_label = 'Out for Delivery';
							break;
						case '4':
							$status_label = 'Delivered';
							break;
						case '5':
							$status_label = 'Cancelled';
							break;
						case '6':
							$status_label = 'Ready for Shipment';
							break;
						case 'label_generated':
							$status_label = 'Shipping Label Generated';
							break;
						case 'shipper_selected':
							$status_label = 'Shipper Selected';
							break;
						case '7':
							$status_label = 'Return';
							break;
						default:
							$status_label = ucfirst(isset($history->new_status) ? $history->new_status : '');
					}
					$exists = false;
					foreach ($timeline_items as $item) {
						if (stripos($item['status'], $status_label) !== false || stripos($status_label, $item['status']) !== false) {
							$exists = true;
							break;
						}
					}
					$hist_notes = isset($history->notes) ? (string)$history->notes : '';
					$hist_who = isset($history->changed_by_name) ? (string)$history->changed_by_name : (isset($history->actor_name) ? (string)$history->actor_name : '');
					if (!$exists) {
						$timeline_items[] = array(
							'status' => $status_label,
							'date' => $history->created_at,
							'completed' => true,
							'notes' => $hist_notes,
							'who' => $hist_who,
							'from' => '',
							'meta' => array()
						);
					}
				}
			}
		}

		// POS activity log — fill gaps / add audit detail when status rows lack who/from
		if (!empty($pos_activity)) {
			foreach ($pos_activity as $row) {
				$action = isset($row->action) ? (string)$row->action : '';
				$action_label = isset($row->action_label) ? (string)$row->action_label : $action;
				$meta = array();
				if (!empty($row->meta_json)) {
					$decoded = json_decode($row->meta_json, true);
					if (is_array($decoded)) {
						$meta = $decoded;
					}
				}
				$status = $action_label;
				if ($action === 'mark_payment') {
					$status = 'Payment Marked (POS)';
				} elseif ($action === 'checkout_order_only') {
					$status = 'POS Order Placed (payment pending)';
				} elseif ($action === 'checkout_order_pay') {
					$status = 'POS Order Paid';
				} elseif ($action === 'checkout_order_deliver_pay') {
					$status = 'POS Sale Completed';
				} elseif (strpos($action, 'checkout_') === 0) {
					$status = 'POS Checkout';
				}

				// Skip near-duplicates of status rows (same window + similar title)
				$dup = false;
				$row_ts = !empty($row->created_at) ? strtotime($row->created_at) : 0;
				$is_checkout_act = (strpos($action, 'checkout_') === 0);
				foreach ($timeline_items as $item) {
					$item_ts = !empty($item['date']) ? strtotime($item['date']) : 0;
					$same_window = ($row_ts > 0 && $item_ts > 0 && abs($row_ts - $item_ts) <= 180);
					$st = isset($item['status']) ? (string)$item['status'] : '';
					$similar = (stripos($st, 'Payment Marked') !== false && stripos($status, 'Payment Marked') !== false)
						|| (stripos($st, 'Order Placed') !== false && (stripos($status, 'Order Placed') !== false || $is_checkout_act))
						|| (stripos($st, 'POS Sale') !== false && $is_checkout_act)
						|| (stripos($st, 'Pending') !== false && $is_checkout_act)
						|| (stripos($st, 'Delivered') !== false && ($action === 'checkout_order_deliver_pay' || stripos($status, 'Delivered') !== false));
					if ($same_window && $similar) {
						$dup = true;
						break;
					}
				}
				if ($dup) {
					continue;
				}

				$bits = array();
				$who = !empty($row->actor_name) ? (string)$row->actor_name : (isset($meta['actor_name']) ? (string)$meta['actor_name'] : '');
				$from = !empty($meta['from']) ? (string)$meta['from'] : 'POS Counter';
				$ip = !empty($row->ip_address) ? (string)$row->ip_address : (isset($meta['ip_address']) ? (string)$meta['ip_address'] : '');
				if ($who !== '') $bits[] = 'Who: ' . $who;
				if (!empty($row->created_at)) $bits[] = 'When: ' . $row->created_at;
				if ($from !== '') $bits[] = 'From: ' . $from . ($ip !== '' ? (' (' . $ip . ')') : '');
				if (!empty($meta['payment_method'])) $bits[] = 'Payment: ' . strtoupper((string)$meta['payment_method']);
				if (isset($meta['amount_received']) && (float)$meta['amount_received'] > 0) {
					$bits[] = 'Amount: ₹' . number_format((float)$meta['amount_received'], 2);
				}
				if (!empty($meta['reference'])) $bits[] = 'Ref: ' . $meta['reference'];
				$d_before = isset($meta['delivery_mode_before']) ? $this->_timeline_delivery_label($meta['delivery_mode_before']) : '';
				$d_after = isset($meta['delivery_mode']) ? $this->_timeline_delivery_label($meta['delivery_mode']) : (isset($meta['delivery_label']) ? (string)$meta['delivery_label'] : '');
				if ($d_before !== '' && $d_after !== '' && $d_before !== $d_after) {
					$bits[] = 'Delivery: ' . $d_before . ' → ' . $d_after;
				} elseif ($d_after !== '') {
					$bits[] = 'Delivery: ' . $d_after;
				}
				if (isset($meta['delivery_charge']) && (float)$meta['delivery_charge'] > 0) {
					$bits[] = 'Shipping: ₹' . number_format((float)$meta['delivery_charge'], 2);
				}
				if (isset($meta['payable']) && (float)$meta['payable'] > 0) {
					$bits[] = 'Payable: ₹' . number_format((float)$meta['payable'], 2);
				}
				if (!empty($meta['notes'])) $bits[] = 'Notes: ' . $meta['notes'];
				if (!empty($meta['sale_mode'])) $bits[] = 'Mode: ' . $meta['sale_mode'];

				$timeline_items[] = array(
					'status' => $status,
					'date' => $row->created_at,
					'completed' => true,
					'notes' => implode(' · ', $bits),
					'who' => $who,
					'from' => $from . ($ip !== '' ? (' (' . $ip . ')') : ''),
					'meta' => $bits
				);
			}
		}

		// Enrich items that were marked duplicate-skipped: attach who/from onto matching status rows
		if (!empty($pos_activity)) {
			foreach ($timeline_items as &$item) {
				if (!empty($item['who']) && !empty($item['from'])) {
					continue;
				}
				$item_ts = !empty($item['date']) ? strtotime($item['date']) : 0;
				foreach ($pos_activity as $row) {
					$row_ts = !empty($row->created_at) ? strtotime($row->created_at) : 0;
					if ($item_ts <= 0 || $row_ts <= 0 || abs($item_ts - $row_ts) > 120) {
						continue;
					}
					$action = isset($row->action) ? (string)$row->action : '';
					$matches = false;
					if (stripos($item['status'], 'Payment Marked') !== false && $action === 'mark_payment') $matches = true;
					if (stripos($item['status'], 'Order Placed') !== false && strpos($action, 'checkout_') === 0) $matches = true;
					if (stripos($item['status'], 'Delivered') !== false && strpos($action, 'checkout_') === 0) $matches = true;
					if (stripos($item['status'], 'Pending') !== false && strpos($action, 'checkout_') === 0) $matches = true;
					if (!$matches) continue;
					if (empty($item['who']) && !empty($row->actor_name)) {
						$item['who'] = (string)$row->actor_name;
					}
					$ip = !empty($row->ip_address) ? (string)$row->ip_address : '';
					if (empty($item['from'])) {
						$item['from'] = 'POS Counter' . ($ip !== '' ? (' (' . $ip . ')') : '');
					}
					if (empty($item['notes']) || stripos($item['notes'], 'Who:') === false) {
						$prefix = array();
						if (!empty($item['who'])) $prefix[] = 'Who: ' . $item['who'];
						if (!empty($item['date'])) $prefix[] = 'When: ' . $item['date'];
						if (!empty($item['from'])) $prefix[] = 'From: ' . $item['from'];
						$item['notes'] = trim(implode(' · ', $prefix) . (!empty($item['notes']) ? (' · ' . $item['notes']) : ''));
					}
					break;
				}
			}
			unset($item);
		}

		// Collapse checkout noise: synthetic Order Placed + tbl_order_status Pending/Delivered + POS activity
		$placed_ix = -1;
		$placed_ts = 0;
		foreach ($timeline_items as $_i => $_ti_chk) {
			if (isset($_ti_chk['status']) && stripos((string)$_ti_chk['status'], 'Order Placed') !== false) {
				$placed_ix = (int)$_i;
				$placed_ts = !empty($_ti_chk['date']) ? (int)strtotime((string)$_ti_chk['date']) : 0;
				break;
			}
		}
		if ($placed_ix >= 0) {
			$kept = array();
			foreach ($timeline_items as $ix => $item) {
				if ((int)$ix === $placed_ix) {
					$kept[] = $item;
					continue;
				}
				$st = isset($item['status']) ? trim((string)$item['status']) : '';
				$nt = isset($item['notes']) ? strtolower(trim((string)$item['notes'])) : '';
				$item_ts = !empty($item['date']) ? (int)strtotime((string)$item['date']) : 0;
				$near_placed = ($placed_ts > 0 && $item_ts > 0 && abs($item_ts - $placed_ts) <= 180);

				/* Generic web "order has been placed" pending row */
				if (($st === 'New Order / Pending' || $st === 'Pending') && ($nt === '' || strpos($nt, 'order has been placed') !== false)) {
					continue;
				}

				$is_pos_checkout_row = (strpos($nt, 'pos for books') !== false)
					|| (strpos($nt, 'from: pos counter') !== false)
					|| (stripos($st, 'POS ') === 0);
				/* Keep real Delivered / Payment Marked steps; only drop checkout echo rows */
				$is_checkout_dup_title = (
					$st === 'Pending'
					|| $st === 'New Order / Pending'
					|| stripos($st, 'POS Order') !== false
					|| stripos($st, 'POS Sale') !== false
					|| stripos($st, 'POS Checkout') !== false
				);
				if ($near_placed && $is_pos_checkout_row && $is_checkout_dup_title) {
					$pi = count($kept) - 1;
					while ($pi >= 0 && stripos((string)$kept[$pi]['status'], 'Order Placed') === false) {
						$pi--;
					}
					if ($pi >= 0) {
						if (empty($kept[$pi]['who']) && !empty($item['who'])) {
							$kept[$pi]['who'] = $item['who'];
						}
						if (empty($kept[$pi]['from']) && !empty($item['from'])) {
							$kept[$pi]['from'] = $item['from'];
						}
					}
					continue;
				}
				$kept[] = $item;
			}
			$timeline_items = $kept;
		}

		usort($timeline_items, function ($a, $b) {
			return strtotime($b['date']) - strtotime($a['date']);
		});

		return $timeline_items;
	}

	/**
	 * Move orders to processing status
	 *
	 * @return	void
	 */
	public function move_to_processing()
	{

		$order_ids = $this->input->post('order_id');
		$warehouse_id = (int)$this->input->post('warehouse_id');

		if (empty($order_ids) || !is_array($order_ids)) {
			$this->session->set_flashdata('error', 'No orders selected.');
			redirect($this->orders_redirect_url('pending'));
			return;
		}

		$pi_settings = $this->Purchase_in_model->get_settings((int)$this->current_vendor['id']);
		if ($this->shouldDeductOrderStock() && isset($pi_settings['stock_deduct_mode']) && $pi_settings['stock_deduct_mode'] === 'manual' && $warehouse_id <= 0) {
			echo json_encode([
				'status' => '400',
				'message' => 'Select a warehouse to deduct stock before moving to processing.',
			]);
			return;
		}

		// Update orders status from 1 (pending) to 2 (processing) and set processing_date
		$processing_date = date("Y-m-d H:i:s");
		$updated_count = 0;
		$updated_ids = array();

		foreach ($order_ids as $order_id) {
			// Verify order belongs to vendor (check through order items)
			$order_check = $this->db->query(
				"SELECT od.id, od.invoice_no, od.source, od.order_date FROM tbl_order_details od 
				INNER JOIN tbl_order_items oi ON oi.order_id = od.id 
				WHERE od.id = ? AND od.order_status = '1'",
				array($order_id)
			)->row();

			if ($order_check) {
				$stock = $this->applyOrderStockDeduction((int)$order_id, $warehouse_id);
				if (empty($stock['ok'])) {
					echo json_encode([
						'status' => '400',
						'message' => 'Order #' . (int)$order_id . ': ' . (isset($stock['message']) ? $stock['message'] : 'Stock deduction failed'),
					]);
					return;
				}

				$update_data = array(
					'order_status' => '2',
					'processing_date' => $processing_date
				);
				// Auto-assign invoice number if empty (for all payment types, like COD)
				if (empty($order_check->invoice_no) || trim($order_check->invoice_no) === '') {
					$src = isset($order_check->source) ? $order_check->source : 'web';
					$odate = isset($order_check->order_date) ? $order_check->order_date : null;
					$update_data['invoice_no'] = $this->_generate_invoice_number($odate, $src);
				}
				$this->db->where('id', $order_id);
				$this->db->where('order_status', '1'); // Only update pending orders
				$this->db->update('tbl_order_details', $update_data);

				if ($this->db->affected_rows() > 0) {
					$updated_count++;
					$updated_ids[] = (int)$order_id;
				}
			}
		}

		if ($updated_count > 0) {
			// Send notifications for order_processed (after successful status update)
			$this->sendOrderEventNotifications('order_processed', $updated_ids);

			$this->session->set_flashdata('success', $updated_count . ' order(s) moved to processing successfully.');

			echo json_encode([
				'status' => '200',
				'message' => $updated_count . ' order(s) moved to processing successfully.',
				'url' => $this->orders_redirect_url('pending')
			]);
		} else {
			$this->session->set_flashdata('error', 'No orders were updated. Please ensure orders are in pending status.');

			echo json_encode([
				'status' => '400',
				'message' => 'No orders were updated. Please ensure orders are in pending status.',
			]);
		}
	}

	/**
	 * Move orders to ready for shipment status
	 *
	 * @return	void
	 */
	public function move_to_ready_for_shipment()
	{
		header('Content-Type: application/json');

		$order_ids = $this->input->post('order_id');

		if (empty($order_ids) || !is_array($order_ids)) {
			$this->session->set_flashdata('error', 'No orders selected.');
			echo json_encode([
				'status' => '400',
				'message' => 'No orders selected.',
			]);
			return;
		}

		$orders = $this->db->select('id, order_unique_id, order_status, courier, shipping_label, awb_no, erp_courier_id, user_id')
			->from('tbl_order_details')
			->where_in('id', $order_ids)
			->get()
			->result();

		if (count($orders) !== count($order_ids)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Some selected orders were not found.',
			]);
			return;
		}

		foreach ($orders as $order) {
			if ($order->order_status != '2' && $order->order_status != 2) {
				echo json_encode([
					'status' => '400',
					'message' => "Order No {$order->order_unique_id} is not in processing status.",
				]);
				return;
			}

			if ($order->courier !== 'manual' && empty($order->awb_no)) {
				echo json_encode([
					'status' => '400',
					'message' => "Order No {$order->order_unique_id} must have an AWB number before marking ready to ship.",
				]);
				return;
			}

			if ($order->courier == 'manual' && empty($order->shipping_label)) {
				echo json_encode([
					'status' => '400',
					'message' => "Order No {$order->order_unique_id} must have a shipping label before marking ready to ship.",
				]);
				return;
			}

			if ($order->courier == 'manual') {
				$erp_courier_id = isset($order->erp_courier_id) ? (int) $order->erp_courier_id : 0;
				if ($erp_courier_id <= 0) {
					echo json_encode([
						'status' => '400',
						'message' => "Please select a courier before marking order No {$order->order_unique_id} ready to ship.",
					]);
					return;
				}
			}
		}

		$this->db->trans_begin();
		$ready_time = date("Y-m-d H:i:s");
		$updated_count = 0;
		$updated_ids = [];

		foreach ($orders as $order) {
			$this->db->where('id', $order->id);
			$this->db->where('order_status', '2');
			$this->db->update('tbl_order_details', array(
				'order_status' => '6',
				'ready_to_ship' => 1,
				'ready_to_ship_time' => $ready_time
			));

			if ($this->db->affected_rows() > 0) {
				$this->db->where('order_id', $order->id);
				$this->db->update('tbl_order_items', array('pro_order_status' => '6'));

				$this->db->insert('tbl_order_status', array(
					'order_id' => $order->id,
					'user_id' => $order->user_id,
					'product_id' => 0,
					'status_title' => '6',
					'status_desc' => 'Order marked as ready to ship (Bulk)',
					'created_at' => $ready_time
				));
				$updated_count++;
				$updated_ids[] = (int)$order->id;
			}
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			echo json_encode([
				'status' => '400',
				'message' => 'Failed to update orders.',
			]);
			return;
		}

		$this->db->trans_commit();

		if ($updated_count > 0) {
			// Send notifications for order_shipped (mapped to ready_for_shipment action)
			$this->sendOrderEventNotifications('order_shipped', $updated_ids);

			$this->session->set_flashdata('success', $updated_count . ' order(s) moved to ready for shipment successfully.');
			echo json_encode([
				'status' => '200',
				'message' => $updated_count . ' order(s) moved to ready for shipment successfully.',
			]);
		} else {
			$this->session->set_flashdata('error', 'No orders were updated. Please ensure orders are in processing status.');
			echo json_encode([
				'status' => '400',
				'message' => 'No orders were updated. Please ensure orders are in processing status.',
			]);
		}
	}

	/**
	 * Move orders to out for delivery status
	 *
	 * @return	void
	 */
	public function move_to_out_for_delivery()
	{

		$order_ids = $this->input->post('order_id');

		if (empty($order_ids) || !is_array($order_ids)) {
			$this->session->set_flashdata('error', 'No orders selected.');
			redirect($this->orders_redirect_url('ready_for_shipment'));
			return;
		}

		// Update orders status from 6 (ready for shipment) to 3 (out_for_delivery) and set shipment_date
		$shipment_date = date("Y-m-d H:i:s");
		$updated_count = 0;

		foreach ($order_ids as $order_id) {
			// Verify order belongs to vendor and is in ready for shipment status (6)
			$order_check = $this->db->query(
				"SELECT od.id FROM tbl_order_details od 
				INNER JOIN tbl_order_items oi ON oi.order_id = od.id 
				WHERE od.id = ? AND od.order_status = '6'",
				array($order_id)
			)->row();

			if ($order_check) {
				$this->db->where('id', $order_id);
				$this->db->where('order_status', '6'); // Only update ready for shipment orders
				$this->db->update('tbl_order_details', array(
					'order_status' => '3',
					'shipment_date' => $shipment_date
				));

				if ($this->db->affected_rows() > 0) {
					$wh_for_deduct = (int)$this->input->post('warehouse_id');
					$this->applyOrderStockDeduction((int)$order_id, $wh_for_deduct);
					$updated_count++;
				}
			}
		}

		if ($updated_count > 0) {
			$this->sendOrderEventNotifications('out_for_delivery', $order_ids);

			$this->session->set_flashdata('success', $updated_count . ' order(s) moved to out for delivery successfully.');

			$challan_ids = array_values(array_unique(array_filter(array_map('intval', $order_ids))));
			echo json_encode([
				'status' => '200',
				'message' => $updated_count . ' order(s) moved to out for delivery successfully.',
				'url' => $this->orders_redirect_url('out_for_delivery'),
				'challan_url' => !empty($challan_ids) ? base_url('orders/download_delivery_challan?order_ids=' . implode(',', $challan_ids)) : ''
			]);
		} else {
			$this->session->set_flashdata('error', 'No orders were updated. Please ensure orders are in ready for shipment status.');

			echo json_encode([
				'status' => '400',
				'message' => 'No orders were updated. Please ensure orders are in ready for shipment status.',
			]);
		}
	}

	/**
	 * Move orders to delivered status
	 *
	 * @return	void
	 */
	public function move_to_delivered()
	{

		$order_ids = $this->input->post('order_id');

		if (empty($order_ids) || !is_array($order_ids)) {
			$this->session->set_flashdata('error', 'No orders selected.');
			redirect($this->orders_redirect_url('out_for_delivery'));
			return;
		}

		// Update orders status from 3 (out_for_delivery) to 4 (delivered) and set delivery_date
		$delivery_date = date("Y-m-d H:i:s");
		$updated_count = 0;

		foreach ($order_ids as $order_id) {
			// Verify order belongs to vendor (check through order items)
			$order_check = $this->db->query(
				"SELECT od.* FROM tbl_order_details od 
				INNER JOIN tbl_order_items oi ON oi.order_id = od.id 
				WHERE od.id = ? LIMIT 1",
				array($order_id)
			)->row();

			if ($order_check) {
				$dm = isset($order_check->delivery_mode) ? strtolower(trim((string)$order_check->delivery_mode)) : '';
				$dt = isset($order_check->delivery_type) ? strtolower(trim((string)$order_check->delivery_type)) : '';
				$is_pickup_order = in_array($dm, array('store', 'stall', 'at_stall', 'at-stall', 'school'), true)
					|| in_array($dt, array('pickup', 'store', 'stall', 'at_stall', 'at-stall', 'school'), true)
					|| (isset($order_check->is_deliver_at_school) && (int)$order_check->is_deliver_at_school === 1);
				$pay_st = strtolower(trim((string)($order_check->payment_status ?? '')));
				$can_deliver = $is_pickup_order
					? (in_array($pay_st, array('success', 'paid', 'captured'), true) && !in_array((string)$order_check->order_status, array('4', '5', '7'), true))
					: ((string)$order_check->order_status === '3');

				if ($can_deliver) {
					$this->db->where('id', $order_id);
					$this->db->update('tbl_order_details', array(
						'order_status' => '4',
						'delivery_date' => $delivery_date
					));

					if ($this->db->affected_rows() > 0) {
						$this->db->where('order_id', $order_id);
						$this->db->update('tbl_order_items', array('pro_order_status' => '4'));
						$this->db->insert('tbl_order_status', array(
							'order_id' => $order_id,
							'user_id' => isset($order_check->user_id) ? $order_check->user_id : 0,
							'product_id' => 0,
							'status_title' => '4',
							'status_desc' => 'Order delivered',
							'created_at' => $delivery_date
						));
						if ($is_pickup_order) {
							$wh_for_deduct = (int)$this->input->post('warehouse_id');
							if ($wh_for_deduct <= 0 && !empty($order_check->pos_location_id)) {
								$wh_for_deduct = (int)$order_check->pos_location_id;
							}
							$this->applyOrderStockDeduction((int)$order_id, $wh_for_deduct);
						}
						$updated_count++;
					}
				}
			}
		}

		if ($updated_count > 0) {
			$this->sendOrderEventNotifications('order_delivered', $order_ids);

			$this->session->set_flashdata('success', $updated_count . ' order(s) moved to delivered successfully.');

			echo json_encode([
				'status' => '200',
				'message' => $updated_count . ' order(s) moved to delivered successfully.',
				'url' => $this->orders_redirect_url('out_for_delivery')
			]);
		} else {
			$this->session->set_flashdata('error', 'No orders were updated. Please ensure orders are in out for delivery status.');

			echo json_encode([
				'status' => '400',
				'message' => 'No orders were updated. Please ensure orders are in out for delivery status.',
			]);
		}
	}

	/**
	 * Move single order to processing status
	 *
	 * @return	void
	 */
	public function move_to_processing_single()
	{
		$order_unique_id = $this->input->post('order_unique_id');

		if (empty($order_unique_id)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order ID is required.',
			]);
			return;
		}

		// Get order by unique_id
		$order = $this->Order_model->get_order($order_unique_id);

		if (empty($order)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order not found.',
			]);
			return;
		}

		$order_data = $order[0];
		$order_id = $order_data->id;

		// Verify order is in pending status
		if ($order_data->order_status != '1' && $order_data->order_status != 1) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order must be in pending status to move to processing.',
			]);
			return;
		}

		$warehouse_id = (int)$this->input->post('warehouse_id');
		$pi_settings = $this->Purchase_in_model->get_settings((int)$this->current_vendor['id']);
		if ($this->shouldDeductOrderStock() && isset($pi_settings['stock_deduct_mode']) && $pi_settings['stock_deduct_mode'] === 'manual' && $warehouse_id <= 0) {
			echo json_encode([
				'status' => '400',
				'message' => 'Select a warehouse to deduct stock before moving to processing.',
			]);
			return;
		}

		$stock = $this->applyOrderStockDeduction((int)$order_id, $warehouse_id);
		if (empty($stock['ok'])) {
			echo json_encode([
				'status' => '400',
				'message' => isset($stock['message']) ? $stock['message'] : 'Stock deduction failed',
			]);
			return;
		}

		// Update order status
		$processing_date = date("Y-m-d H:i:s");
		$update_data = array(
			'order_status' => '2',
			'processing_date' => $processing_date
		);
		// Auto-assign invoice number if empty (for all payment types, like COD)
		if (empty($order_data->invoice_no) || trim($order_data->invoice_no) === '') {
			$src = isset($order_data->source) ? $order_data->source : 'web';
			$odate = isset($order_data->order_date) ? $order_data->order_date : null;
			$update_data['invoice_no'] = $this->_generate_invoice_number($odate, $src);
		}
		$this->db->where('id', $order_id);
		$this->db->where('order_status', '1');
		$this->db->update('tbl_order_details', $update_data);

		if ($this->db->affected_rows() > 0) {
			// Update order items status
			$this->db->where('order_id', $order_id);
			$this->db->update('tbl_order_items', array('pro_order_status' => '2'));

			// Add status history
			$this->db->insert('tbl_order_status', array(
				'order_id' => $order_id,
				'user_id' => $order_data->user_id,
				'product_id' => 0,
				'status_title' => '2',
				'status_desc' => 'Order moved to processing',
				'created_at' => $processing_date
			));

			$this->sendOrderEventNotifications('order_processed', [$order_id]);

			echo json_encode([
				'status' => '200',
				'message' => 'Order moved to processing successfully.',
			]);
		} else {
			echo json_encode([
				'status' => '400',
				'message' => 'Failed to update order status.',
			]);
		}
	}

	//Not In Use
	public function set_shipper___()
	{
		// Debug: Log incoming data
		log_message('debug', 'set_shipper called with POST data: ' . print_r($this->input->post(), true));

		$order_unique_id = $this->input->post('order_unique_id');
		$courier = $this->input->post('courier'); // 'manual' or 'shiprocket'

		if (empty($order_unique_id) || empty($courier)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order ID and courier type are required. Received: order_id=' . $order_unique_id . ', courier=' . $courier,
			]);
			return;
		}

		if (!in_array($courier, ['manual', 'shiprocket'])) {
			echo json_encode([
				'status' => '400',
				'message' => 'Invalid courier type. Must be "manual" or "shiprocket". Received: ' . $courier,
			]);
			return;
		}

		// Get order by unique_id
		$order = $this->Order_model->get_order($order_unique_id);

		if (empty($order)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order not found.',
			]);
			return;
		}

		$order_data = $order[0];
		$order_id = $order_data->id;

		// Verify order is in processing status
		if ($order_data->order_status != '1' && $order_data->order_status != 1) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order must be in pending status to set shipper. Current status: ' . $order_data->order_status,
			]);
			return;
		}

		// Update courier - save as 'manual' for self delivery (enum only allows 'shiprocket', 'manual', '')
		// Note: Database enum is ('shiprocket','manual',''), so we use 'manual' instead of 'SELF'
		$courier_value = ($courier == 'manual') ? 'manual' : $courier;

		// Check current courier value first
		$current_courier_row = $this->db->select('courier')
			->from('tbl_order_details')
			->where('id', $order_id)
			->get()
			->row();

		$current_courier = !empty($current_courier_row) ? $current_courier_row->courier : null;

		// If already set to the same value, return success
		if ($current_courier == $courier_value) {
			echo json_encode([
				'status' => '200',
				'message' => 'Shipper is already set to ' . ($courier == 'manual' ? 'Self Delivery' : '3rd Party (Shiprocket)') . '.',
			]);
			return;
		}

		// Debug: Log update attempt
		log_message('debug', 'Updating order_id=' . $order_id . ' with courier=' . $courier_value . ' (current: ' . $current_courier . ')');

		// Update courier
		$processing_date = date("Y-m-d H:i:s");

		$this->db->where('id', $order_id);
		$update_result = $this->db->update('tbl_order_details', array(
			'courier' => $courier_value,
			'order_status' => '2',
			'processing_date' => $processing_date
		));

		// Check for database errors
		$db_error = $this->db->error();
		if (!empty($db_error['message'])) {
			log_message('error', 'Database error: ' . $db_error['message']);
			echo json_encode([
				'status' => '400',
				'message' => 'Database error: ' . $db_error['message'],
			]);
			return;
		}

		$affected_rows = $this->db->affected_rows();
		log_message('debug', 'Update result: ' . ($update_result ? 'true' : 'false') . ', affected_rows=' . $affected_rows . ', SQL: ' . $this->db->last_query());

		// Verify the update
		$updated_courier_row = $this->db->select('courier')
			->from('tbl_order_details')
			->where('id', $order_id)
			->get()
			->row();

		$updated_courier = !empty($updated_courier_row) ? $updated_courier_row->courier : null;

		if ($updated_courier == $courier_value || $affected_rows > 0) {
			// Add timeline entry
			$this->db->insert('tbl_order_status', array(
				'order_id' => $order_id,
				'user_id' => isset($this->current_vendor['id']) ? $this->current_vendor['id'] : 0,
				'product_id' => 0,
				'status_title' => 'Shipper Selected',
				'status_desc' => 'Shipper set to ' . ($courier == 'manual' ? 'Self Delivery' : '3rd Party (Shiprocket)'),
				'created_at' => date('Y-m-d H:i:s')
			));

			echo json_encode([
				'status' => '200',
				'message' => 'Shipper set to ' . ($courier == 'manual' ? 'Self Delivery' : '3rd Party (Shiprocket)') . ' successfully.',
			]);
		} else {
			echo json_encode([
				'status' => '400',
				'message' => 'Failed to update shipper. Current courier: ' . ($current_courier ? $current_courier : 'empty') . ', Attempted: ' . $courier_value . ', After update: ' . ($updated_courier ? $updated_courier : 'empty'),
			]);
		}
	}


	public function bulk_set_shipper()
	{
		header('Content-Type: application/json');

		$order_ids = $this->input->post('order_ids');
		$courier = $this->input->post('courier');
		$warehouse_id = (int)$this->input->post('warehouse_id');

		if (empty($order_ids) || !is_array($order_ids) || empty($courier)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order IDs and courier type are required.',
			]);
			return;
		}

		if (!in_array($courier, ['manual'])) {
			echo json_encode([
				'status' => '400',
				'message' => 'Invalid courier type.',
			]);
			return;
		}

		$pi_settings = $this->Purchase_in_model->get_settings((int)$this->current_vendor['id']);
		if ($this->shouldDeductOrderStock() && isset($pi_settings['stock_deduct_mode']) && $pi_settings['stock_deduct_mode'] === 'manual' && $warehouse_id <= 0) {
			echo json_encode([
				'status' => '400',
				'message' => 'Select a warehouse to deduct stock before processing orders.',
			]);
			return;
		}

		$courier_value = ($courier == 'manual') ? 'manual' : $courier;

		// ==============================
		// ✅ STEP 1: FAST PRE-VALIDATION
		// ==============================

		$orders = $this->db->select('id, order_status, courier,order_unique_id')
			->from('tbl_order_details')
			->where_in('id', $order_ids)
			->get()
			->result();

		if (count($orders) !== count($order_ids)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Some selected orders were not found.',
			]);
			return;
		}

		foreach ($orders as $order) {
			if ($order->order_status != '1') {
				echo json_encode([
					'status' => '400',
					'message' => "Order No {$order->order_unique_id} is not in pending status.",
				]);
				return;
			}
			if ($order->courier == $courier_value) {
				echo json_encode([
					'status' => '400',
					'message' => "Order No {$order->order_unique_id} already has selected shipper.",
				]);
				return;
			}
		}

		// ==============================
		// ✅ STEP 2: ALL VALID → UPDATE
		// ==============================

		$this->db->trans_begin();
		$processing_date = date("Y-m-d H:i:s");

		foreach ($order_ids as $order_id) {
			$stock = $this->applyOrderStockDeduction((int)$order_id, $warehouse_id);
			if (empty($stock['ok'])) {
				$this->db->trans_rollback();
				echo json_encode([
					'status' => '400',
					'message' => 'Order #' . (int)$order_id . ': ' . (isset($stock['message']) ? $stock['message'] : 'Stock deduction failed'),
				]);
				return;
			}

			$this->db->where('id', $order_id);
			$this->db->update('tbl_order_details', [
				'courier' => $courier_value,
				'order_status' => '2',
				'processing_date' => $processing_date
			]);

			$this->db->insert('tbl_order_status', [
				'order_id' => $order_id,
				'user_id' => isset($this->current_vendor['id']) ? $this->current_vendor['id'] : 0,
				'product_id' => 0,
				'status_title' => 'Shipper Selected',
				'status_desc' => 'Shipper set to ' .
					($courier == 'manual' ? 'Self Delivery' : '3rd Party (' . $courier . ')') .
					' (Bulk)',
				'created_at' => date('Y-m-d H:i:s')
			]);
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			echo json_encode([
				'status' => '400',
				'message' => 'Failed to update orders.',
			]);
		} else {
			$this->db->trans_commit();
			// Trigger same notifications as "move to processing"
			$this->sendOrderEventNotifications('order_processed', $order_ids);
			echo json_encode([
				'status' => '200',
				'message' => count($order_ids) . ' order(s) updated successfully.',
			]);
		}
	}

	public function bulk_save_third_party_shipping()
	{
		header('Content-Type: application/json');

		$response = function ($status, $message, $extra = []) {
			echo json_encode([
				'status' => $status,
				'message' => $message,
				'data' => $extra,
				'csrf' => [
					'name' => $this->security->get_csrf_token_name(),
					'hash' => $this->security->get_csrf_hash()
				]
			]);
			exit;
		};

		$order_ids = $this->input->post('order_ids');
		$third_party_provider = trim($this->input->post('third_party_provider', true));
		$length = (float) $this->input->post('length');
		$breadth = (float) $this->input->post('breadth');
		$height = (float) $this->input->post('height');
		$weight = (float) $this->input->post('weight');
		$schedule_date = $this->input->post('schedule_date', true);
		$from_time = $this->input->post('from_Time', true);
		$to_time = $this->input->post('to_Time', true);
		$pickup_address_id = $this->input->post('pickup_address_id', true);
		$warehouse_id = (int)$this->input->post('warehouse_id');

		// ===============================
		// BASIC VALIDATION
		// ===============================

		if (empty($order_ids) || !is_array($order_ids) || empty($third_party_provider)) {
			$response('400', 'Order IDs and provider are required.');
		}

		$pi_settings = $this->Purchase_in_model->get_settings((int)$this->current_vendor['id']);
		if ($this->shouldDeductOrderStock() && isset($pi_settings['stock_deduct_mode']) && $pi_settings['stock_deduct_mode'] === 'manual' && $warehouse_id <= 0) {
			$response('400', 'Select a warehouse to deduct stock before processing orders.');
		}

		if ($length <= 0 || $breadth <= 0 || $height <= 0 || $weight <= 0) {
			$response('400', 'Package dimensions and weight must be greater than 0.');
		}

		// Provider config (source of truth: same as get_active_shipping_providers)
		$provider_config = $this->db->select('*')
			->from('erp_shipping_providers')
			->where('provider', $third_party_provider)
			->where('client_id', $this->current_vendor['id'])
			->where('status', 1)
			->limit(1)
			->get()->row();

		if (!$provider_config) {
			$response('400', 'Invalid provider or shipping provider configuration not found.');
		}

		$this->load->model('Shipping_model');

		// ===============================
		// FETCH ORDERS
		// ===============================

		$orders = $this->db->select('*')
			->from('tbl_order_details')
			->where_in('id', $order_ids)
			->get()
			->result();

		if (empty($orders)) {
			$response('400', 'No valid orders found.');
		}

		// ===============================
		// PRE-VALIDATION OF ALL ORDERS
		// ===============================

		$valid_orders = [];
		$failed_orders = [];

		foreach ($orders as $order_data) {

			$order_id = $order_data->id;
			$order_unique_id = $order_data->order_unique_id;

			if ($order_data->order_status != 1) {
				$failed_orders[$order_unique_id] = 'Not in pending status';
				continue;
			}

			if (!empty($order_data->shipment_id)) {
				$failed_orders[$order_unique_id] = 'Shipment already created';
				continue;
			}

			$items_count = $this->db
				->where('order_id', $order_id)
				->count_all_results('tbl_order_items');

			if ($items_count == 0) {
				$failed_orders[$order_unique_id] = 'No order items found';
				continue;
			}

			// ===============================
			// PROPER ADDRESS VALIDATION
			// ===============================

			$is_deliver_at_school = (
				isset($order_data->is_deliver_at_school) &&
				(int) $order_data->is_deliver_at_school === 1
			);

			$addr_row = null;

			if ($is_deliver_at_school) {

				$order_item = $this->db->select('branch_id, school_id')
					->from('tbl_order_items')
					->where('order_id', $order_id)
					->limit(1)
					->get()
					->row();

				if ($order_item) {

					if (!empty($order_item->branch_id)) {

						$addr_row = $this->db->select('id')
							->from('erp_school_branches')
							->where('id', (int) $order_item->branch_id)
							->limit(1)
							->get()
							->row();
					} elseif (!empty($order_item->school_id)) {

						$addr_row = $this->db->select('id')
							->from('erp_schools')
							->where('id', (int) $order_item->school_id)
							->limit(1)
							->get()
							->row();
					}
				}
			} else {

				$addr_row = $this->db->select('id')
					->from('tbl_order_address')
					->where('order_id', $order_id)
					->limit(1)
					->get()
					->row();
			}

			if (!$addr_row) {
				$failed_orders[$order_unique_id] = 'Delivery address not found';
				continue;
			}

			$valid_orders[] = $order_data;
		}

		if (empty($valid_orders)) {

			$message = "No orders were eligible for third-party booking.\n\n";
			$message .= "Total Selected: " . count($orders) . "\n";
			$message .= "Total Rejected: " . count($failed_orders) . "\n\n";

			if (!empty($failed_orders)) {
				$message .= "Rejected Orders:\n";
				foreach ($failed_orders as $order_no => $reason) {
					$message .= "- Order {$order_no}: {$reason}\n";
				}
			}

			$response('400', $message);
		}

		// ===============================
		// PROCESS VALID ORDERS
		// ===============================

		$success_count = 0;

		foreach ($valid_orders as $order_data) {

			$order_id = $order_data->id;
			$order_unique_id = $order_data->order_unique_id;

			try {

				// ===============================
				// DELIVERY ADDRESS (School or Normal)
				// ===============================
				$is_deliver_at_school = (isset($order_data->is_deliver_at_school)
					&& (int) $order_data->is_deliver_at_school === 1);

				$addr_row = null;

				if ($is_deliver_at_school) {

					// Get first order item with branch or school
					$order_item = $this->db->select('branch_id, school_id')
						->from('tbl_order_items')
						->where('order_id', $order_id)
						->limit(1)
						->get()
						->row();

					if ($order_item) {

						// ===============================
						// BRANCH ADDRESS
						// ===============================
						if (!empty($order_item->branch_id)) {

							$addr_row = $this->db->select('
									sb.branch_name as name,
									sb.address,
									sb.pincode,
									c.name as city,
									st.name as state
								')
								->from('erp_school_branches sb')
								->join('cities c', 'c.id = sb.city_id', 'left')
								->join('states st', 'st.id = sb.state_id', 'left')
								->where('sb.id', (int) $order_item->branch_id)
								->limit(1)
								->get()
								->row();
						}
						// ===============================
						// SCHOOL ADDRESS
						// ===============================
						elseif (!empty($order_item->school_id)) {

							$addr_row = $this->db->select('
									s.school_name as name,
									s.address,
									s.pincode,
									c.name as city,
									st.name as state
								')
								->from('erp_schools s')
								->join('cities c', 'c.id = s.city_id', 'left')
								->join('states st', 'st.id = s.state_id', 'left')
								->where('s.id', (int) $order_item->school_id)
								->limit(1)
								->get()
								->row();
						}
					}
				} else {

					// ===============================
					// NORMAL DELIVERY ADDRESS
					// ===============================
					$addr_row = $this->db->select('*')
						->from('tbl_order_address')
						->where('order_id', $order_id)
						->limit(1)
						->get()
						->row();
				}

				// If still empty → fallback error
				if (!$addr_row) {
					throw new Exception('Delivery address not found.');
				}


				$delivery_address_full = '';

				$parts = array_filter([
					$addr_row->address ?? '',
					$addr_row->city ?? '',
					$addr_row->state ?? '',
					$addr_row->pincode ?? '',
					'India'
				]);

				$delivery_address_full = implode(', ', $parts);



				// PRODUCT DETAILS

				$consignments = array();
				$product_details = array();
				$declared_value = 0;
				$total_weight = 0;
				$total_weight_gm = 0;
				$order_type = strtolower($order_data->type_order);


				if ($order_type === 'bookset') {

					$order_products = $this->db->select('product_id,bookset_packages_json,has_products')
						->from('tbl_order_items')
						->where('order_id', $order_id)
						->get()
						->result();

					if (empty($order_products)) {
						throw new Exception('No bookset items found.');
					}

					// ==============================
					// LOAD ALL BOOKSETS IN ONE QUERY
					// ==============================



					foreach ($order_products as $row) {
						$has_products = $row->has_products;

						if (empty($row->bookset_packages_json)) {
							continue;
						}

						$json = json_decode($row->bookset_packages_json, true);
						if (!isset($json['packages'])) {
							continue;
						}

						foreach ($json['packages'] as $package) {
							// =========================
							// BOOKSET WITHOUT PRODUCTS
							// =========================
							if ($has_products == 0) {
								$product_name = $package['package_name'] ?? 'Book';
								$qty = 1;
								$price_total = (float) ($package['package_offer_price'] ?? 0);

								$weight_gm = (float) ($package['package_weight'] ?? 0);

								$declared_value += $price_total;

								if ($weight_gm <= 0) {
									$weight_gm = 500;
								}

								$total_weight_gm += ($weight_gm * $qty);

								$product_details[] = array(
									"product_category" => "Others",
									"product_sub_category" => sanitize_sub_category($package['package_name']) ?? "",
									"product_name" => sanitize_allowed_chars($product_name),
									"product_quantity" => $qty,
									"each_product_invoice_amount" => $price_total,
									"each_product_collectable_amount" => strtolower($order_data->payment_method) == 'cod' ? (float) $price_total : 0,
									"hsn" => $package['hsn'] ?? ""
								);
							}
							// =========================
							// BOOKSET WITH PRODUCTS
							// =========================
							else {
								if (empty($package['products'])) {
									continue;
								}
								foreach ($package['products'] as $product) {
									$product_name = $product['display_name'] ?? 'Book';
									$qty = (int) ($product['quantity'] ?? 1);
									$price_total = (float) ($product['total_price'] ?? 0);
									$weight_gm = (float) ($product['weight'] ?? 0);

									$declared_value += $price_total;

									if ($weight_gm <= 0) {
										$weight_gm = 500;
									}

									$total_weight_gm += ($weight_gm * $qty);

									$product_details[] = array(
										"product_category" => "Others",
										"product_sub_category" => sanitize_sub_category($package['package_name']) ?? "",
										"product_name" => sanitize_allowed_chars($product_name),
										"product_quantity" => $qty,
										"each_product_invoice_amount" => $price_total,
										"each_product_collectable_amount" => strtolower($order_data->payment_method) == 'cod' ? (float) $price_total : 0,
										"hsn" => $package['hsn'] ?? ""
									);
								}
							}
						}
					}

					// Convert gm to kg
					$total_weight = round($total_weight_gm / 1000, 2);
				} else {

					$order_products = $this->db->select('product_title, product_qty, total_price, weight, hsn')
						->from('tbl_order_items')
						->where('order_id', $order_id)
						->get()
						->result();

					if (empty($order_products)) {
						throw new Exception('No order items found.');
					}

					foreach ($order_products as $item) {

						$product_name = $item->product_title;
						$qty = (int) $item->product_qty;
						$price_total = (float) $item->total_price;
						$weight_gm = (float) $item->weight;

						$declared_value += $price_total;

						if ($weight_gm <= 0) {
							$weight_gm = 500;
						}

						$total_weight_gm += ($weight_gm * $qty);

						$product_details[] = array(
							"product_category" => "Others",
							"product_sub_category" => "",
							"product_name" => sanitize_allowed_chars($product_name),
							"product_quantity" => $qty,
							"each_product_invoice_amount" => $price_total / max($qty, 1),
							"each_product_collectable_amount" => strtolower($order_data->payment_method) == 'cod' ? (float) $price_total / max($qty, 1) : 0,
							"hsn" => $item->hsn ?? ""
						);
					}

					$total_weight = round($total_weight_gm / 1000, 2);
				}


				/*echo json_encode([
						'debug' => $product_details,
						'csrf'  => [
							'name' => $this->security->get_csrf_token_name(),
							'hash' => $this->security->get_csrf_hash()
						]
					]);
					exit;*/

				// CALL PROVIDER API
				$api_res = null;


				// ===============================
				// ADD DELIVERY CHARGES AS PRODUCT
				// ===============================	
				// Add only if delivery exists
				if ($order_data->delivery_charge > 0) {
					$product_details[] = [
						"product_category" => "Others",
						"product_sub_category" => "DELIVERY CHARGES",
						"product_name" => "Delivery Charges",
						"product_quantity" => 1,
						"each_product_invoice_amount" => (float) $order_data->delivery_charge,
						"each_product_collectable_amount" => strtolower($order_data->payment_method) == 'cod'
							? (float) $order_data->delivery_charge
							: 0,
						"hsn" => "0000"
					];
				}

				switch (strtolower($third_party_provider)) {

					case 'velocity':
						$api_res = $this->Shipping_model->create_velocity_booking([
							'provider' => $provider_config,
							'order_data' => $order_data,
							'address_row' => $addr_row,
							'product_details' => $product_details,
							'length' => $length,
							'breadth' => $breadth,
							'height' => $height,
							'weight' => $weight,
							'schedule_date' => $schedule_date,
							'from_time' => $from_time,
							'to_time' => $to_time
						]);
						break;

					case 'bigship':
						$api_res = $this->Shipping_model->create_bigship_booking([
							'provider' => $provider_config,
							'order_data' => $order_data,
							'address_row' => $addr_row,
							'product_details' => $product_details,
							'length' => $length,
							'breadth' => $breadth,
							'height' => $height,
							'weight' => $weight,
							'pickup_address_id' => $pickup_address_id
						]);
						break;

					case 'shiprocket':
						$api_res = $this->Shipping_model->create_shiprocket_booking([
							'provider' => $provider_config,
							'order_data' => $order_data,
							'address_row' => $addr_row,
							'product_details' => $product_details,
							'length' => $length,
							'breadth' => $breadth,
							'height' => $height,
							'weight' => $weight,
							'pickup_address_id' => $pickup_address_id,
						]);
						break;

					default:
						$failed_orders[$order_unique_id] = 'Provider not implemented';
						continue 2;
				}

				if (!isset($api_res['status']) || $api_res['status'] !== 'success') {
					$failed_orders[$order_unique_id] = $api_res['message'] ?? 'API booking failed';
					continue;
				}

				// ===============================
				// DB UPDATE PER ORDER
				// ===============================

				$this->db->trans_begin();

				$awb_no = $api_res['awb_no'] ?? null;
				$system_order_id = $api_res['system_order_id'] ?? null;
				$track_url = $api_res['track_url'] ?? null;
				$provider_request = $api_res['provider_request'] ?? null;
				$provider_response = $api_res['provider_response'] ?? null;


				// ===============================
				// THIRD PARTY TABLE
				// ===============================
				if ($this->db->table_exists('tbl_order_third_party_shipping')) {

					$tp_data = [
						'order_id' => $order_id,
						'order_unique_id' => $order_unique_id,
						'order_number' => $order_data->invoice_no ?? null,
						'delivery_address_full' => $delivery_address_full,
						'length_cm' => $length ?: null,
						'breadth_cm' => $breadth ?: null,
						'height_cm' => $height ?: null,
						'weight_kg' => $weight ?: null,
						'third_party_provider' => $third_party_provider,
						'schedule_date' => $schedule_date ?: null,
						'from_time' => $from_time ?: null,
						'to_time' => $to_time ?: null,

						'provider_request' => $provider_request,
						'provider_response' => $provider_response,
						'system_order_id' => $system_order_id,
						'awb_no' => $awb_no,
						'track_url' => $track_url,
						'booking_time' => date('Y-m-d H:i:s')
					];

					$existing = $this->db->select('id')
						->from('tbl_order_third_party_shipping')
						->where('order_id', $order_id)
						->get()
						->row();

					if ($existing) {
						$this->db->where('id', $existing->id)
							->update('tbl_order_third_party_shipping', $tp_data);
					} else {
						$this->db->insert('tbl_order_third_party_shipping', $tp_data);
					}
				}


				$stock = $this->applyOrderStockDeduction((int)$order_id, $warehouse_id);
				if (empty($stock['ok'])) {
					$this->db->trans_rollback();
					$failed_orders[$order_unique_id] = isset($stock['message']) ? $stock['message'] : 'Stock deduction failed';
					continue;
				}

				$this->db->where('id', $order_id)
					->update('tbl_order_details', [
						'courier' => '3rd_party',
						'third_party_provider' => $third_party_provider,
						'pkg_length_cm' => $length,
						'pkg_breadth_cm' => $breadth,
						'pkg_height_cm' => $height,
						'pkg_weight_kg' => $weight,
						'shipment_id' => $system_order_id,
						'awb_no' => $awb_no,
						'order_status' => 2,
						'processing_date' => date('Y-m-d H:i:s')
					]);

				$this->db->insert('tbl_order_status', [
					'order_id' => $order_id,
					'user_id' => $this->current_vendor['id'] ?? 0,
					'product_id' => 0,
					'status_title' => '3rd Party Selected',
					'status_desc' => ucfirst($third_party_provider) .
						" (L:$length B:$breadth H:$height W:$weight kg) (Bulk)",
					'created_at' => date('Y-m-d H:i:s')
				]);

				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$failed_orders[$order_unique_id] = 'Database update failed';
					continue;
				}

				$this->db->trans_commit();
				$success_count++;

				// Auto-generate shipping label immediately with the newly booked 3rd-party provider & AWB
				try {
					$this->generate_shipping_label($order_unique_id, 'bulk');
				} catch (Exception $label_ex) {
					log_message('error', 'Auto-generate label failed for order ' . $order_unique_id . ': ' . $label_ex->getMessage());
				}
			} catch (Exception $e) {
				$failed_orders[$order_unique_id] = $e->getMessage();
			}
		}

		$response(
			'200',
			"$success_count orders booked successfully, "
				. count($failed_orders) . " failed.",
			$failed_orders
		);
	}


	public function get_order_couriers()
	{
		header('Content-Type: application/json');
		$vendor_id = $this->current_vendor['id'];
		$couriers = $this->Courier_model->get_couriers($vendor_id);
		// Filter only active couriers
		$active_couriers = array_filter($couriers, function ($c) {
			return isset($c['status']) && $c['status'] == 1;
		});
		echo json_encode(array('success' => true, 'couriers' => array_values($active_couriers)));
	}

	/**
	 * Save courier selection and AWB for self-delivery order
	 * Saves erp_courier_id, awb_no, track_url to tbl_order_details
	 *
	 * @return	void
	 */
	public function save_order_courier_awb()
	{
		header('Content-Type: application/json');
		$order_unique_id = $this->input->post('order_unique_id');
		$erp_courier_id = (int) $this->input->post('erp_courier_id');
		$awb_no = trim($this->input->post('awb_no'));

		if (empty($order_unique_id) || empty($erp_courier_id)) {
			echo json_encode(array('status' => '400', 'message' => 'Order ID and courier selection are required.'));
			return;
		}

		$order = $this->Order_model->get_order($order_unique_id);
		if (empty($order)) {
			echo json_encode(array('status' => '400', 'message' => 'Order not found.'));
			return;
		}

		$order_data = $order[0];
		$order_id = $order_data->id;

		if ($order_data->courier != 'manual') {
			echo json_encode(array('status' => '400', 'message' => 'Order must have Self Delivery selected.'));
			return;
		}

		$vendor_id = $this->current_vendor['id'];
		$courier = $this->Courier_model->get_courier_by_id($erp_courier_id, $vendor_id);
		if (empty($courier)) {
			echo json_encode(array('status' => '400', 'message' => 'Invalid courier selected.'));
			return;
		}

		// Save raw tracking_link from courier to track_url (no AWB replacement)
		$track_url = !empty($courier['tracking_link']) ? $courier['tracking_link'] : null;

		$update_data = array(
			'erp_courier_id' => $erp_courier_id,
			'awb_no' => $awb_no ?: null,
			'track_url' => $track_url,
			'track_date' => date('Y-m-d H:i:s')
		);

		// Check if erp_courier_id column exists (for backward compatibility)
		if (!$this->db->field_exists('erp_courier_id', 'tbl_order_details')) {
			unset($update_data['erp_courier_id']);
		}

		$this->db->where('id', $order_id);
		$result = $this->db->update('tbl_order_details', $update_data);

		if ($result) {
			// Add tbl_order_status entry for timeline
			$courier_name = isset($courier['courier_name']) ? $courier['courier_name'] : 'Courier';
			$this->db->insert('tbl_order_status', array(
				'order_id' => $order_id,
				'user_id' => isset($this->current_vendor['id']) ? $this->current_vendor['id'] : 0,
				'product_id' => 0,
				'status_title' => 'Courier Assigned',
				'status_desc' => 'Courier selected: ' . $courier_name . (!empty($awb_no) ? ' (AWB: ' . $awb_no . ')' : ''),
				'created_at' => date('Y-m-d H:i:s')
			));

			// Auto-generate shipping label with the newly selected courier and AWB
			try {
				$this->generate_shipping_label($order_unique_id, 'bulk');
			} catch (Exception $label_ex) {
				log_message('error', 'Auto-generate label failed for order ' . $order_unique_id . ': ' . $label_ex->getMessage());
			}

			echo json_encode(array('status' => '200', 'message' => 'Courier saved successfully.'));
		} else {
			echo json_encode(array('status' => '400', 'message' => 'Failed to save.'));
		}
	}

	/**
	 * Get vendor address from erp_clients (for 3rd party shipping pickup)
	 * Fetches from tenant DB erp_clients (same as Profile - vendor's synced client data)
	 *
	 * @return	void
	 */
	public function get_vendor_address()
	{
		header('Content-Type: application/json');
		// Use tenant DB ($this->db) - erp_clients in tenant has vendor's address (synced from master)
		// Same approach as Profile::get_profile and Pdf_model
		$row = $this->db->select('address, pincode')
			->from('erp_clients')
			->limit(1)
			->get()
			->row_array();
		if (empty($row)) {
			echo json_encode(array('success' => false, 'message' => 'Vendor not found in erp_clients.'));
			return;
		}
		$addr = isset($row['address']) ? trim($row['address']) : '';
		$pincode = isset($row['pincode']) ? trim($row['pincode']) : '';
		$parts = array_filter(array($addr, $pincode));
		$address_full = implode(', ', $parts);
		echo json_encode(array(
			'success' => true,
			'address' => $addr,
			'state' => '',
			'country' => '',
			'pincode' => $pincode,
			'address_full' => $address_full ?: 'Please add address in Profile.'
		));
	}

	/**
	 * Save 3rd party shipping details (Shiprocket, Big Ship)
	 * Saves to tbl_order_details and tbl_order_third_party_shipping
	 *
	 * @return	void
	 */
	/*public function save_third_party_shipping()
	{ 
		header('Content-Type: application/json');
		$order_unique_id = $this->input->post('order_unique_id');
		$third_party_provider = trim($this->input->post('third_party_provider')); // shiprocket, bigship
		$length = (float) $this->input->post('length');
		$breadth = (float) $this->input->post('breadth');
		$height = (float) $this->input->post('height');
		$weight = (float) $this->input->post('weight');

		if (empty($order_unique_id) || empty($third_party_provider)) {
			echo json_encode(array('status' => '400', 'message' => 'Order ID and 3rd party provider are required.',	'csrf' => ['name' => $this->security->get_csrf_token_name(),'hash' => $this->security->get_csrf_hash()
			]));
			return;
		}
		if (!in_array($third_party_provider, array('shiprocket', 'bigship'))) {
			echo json_encode(array('status' => '400', 'message' => 'Invalid provider. Use Shiprocket or Big Ship.',	'csrf' => ['name' => $this->security->get_csrf_token_name(),'hash' => $this->security->get_csrf_hash()));
			return;
		}

		$order = $this->Order_model->get_order($order_unique_id);
		if (empty($order)) {
			echo json_encode(array('status' => '400', 'message' => 'Order not found.',	'csrf' => ['name' => $this->security->get_csrf_token_name(),'hash' => $this->security->get_csrf_hash()));
			return;
		}

		$order_data = $order[0];
		$order_id = $order_data->id;

		if ($order_data->order_status != '2' && $order_data->order_status != 2) {
			echo json_encode(array('status' => '400', 'message' => 'Order must be in processing status.',	'csrf' => ['name' => $this->security->get_csrf_token_name(),'hash' => $this->security->get_csrf_hash()));
			return;
		}

		// Build delivery address from tbl_order_address (same logic as order view)
		$addr_row = $this->db->select('*')->from('tbl_order_address')
			->where('order_id', $order_id)->order_by('id', 'ASC')->limit(1)->get()->row();
		$delivery_address_full = '';
		if ($addr_row) {
			$addr = isset($addr_row->address) ? trim($addr_row->address) : '';
			$city = isset($addr_row->city) ? trim($addr_row->city) : '';
			$state = isset($addr_row->state) ? trim($addr_row->state) : '';
			$pincode = isset($addr_row->pincode) ? trim($addr_row->pincode) : '';
			$country = isset($addr_row->country) ? trim($addr_row->country) : '';
			$parts = array_filter(array($addr, $city, $state, $pincode, $country));
			$delivery_address_full = implode(', ', $parts);
		}
		// Fallback: deliver-at-school - address may come from school/branch in order items
		if (empty($delivery_address_full)) {
			$items = $this->db->select('branch_id, school_id')->from('tbl_order_items')
				->where('order_id', $order_id)->get()->result();
			foreach ($items as $oi) {
				if (!empty($oi->branch_id)) {
					$br = $this->db->select('sb.branch_name, sb.address, sb.pincode, s.school_name, c.name as city_name, st.name as state_name')
						->from('erp_school_branches sb')
						->join('erp_schools s', 's.id = sb.school_id', 'left')
						->join('cities c', 'c.id = sb.city_id', 'left')
						->join('states st', 'st.id = sb.state_id', 'left')
						->where('sb.id', (int)$oi->branch_id)->limit(1)->get()->row();
					if ($br) {
						$p = array_filter(array(
							$br->branch_name . (!empty($br->school_name) ? ' (' . $br->school_name . ')' : ''),
							isset($br->address) ? $br->address : '',
							isset($br->city_name) ? $br->city_name : '',
							isset($br->state_name) ? $br->state_name : '',
							isset($br->pincode) ? $br->pincode : ''
						));
						$delivery_address_full = implode(', ', $p);
						break;
					}
				}
				if (!empty($oi->school_id) && empty($delivery_address_full)) {
					$sch = $this->db->select('s.school_name, s.address, s.pincode, c.name as city_name, st.name as state_name')
						->from('erp_schools s')
						->join('cities c', 'c.id = s.city_id', 'left')
						->join('states st', 'st.id = s.state_id', 'left')
						->where('s.id', (int)$oi->school_id)->limit(1)->get()->row();
					if ($sch) {
						$p = array_filter(array(
							isset($sch->school_name) ? $sch->school_name : '',
							isset($sch->address) ? $sch->address : '',
							isset($sch->city_name) ? $sch->city_name : '',
							isset($sch->state_name) ? $sch->state_name : '',
							isset($sch->pincode) ? $sch->pincode : ''
						));
						$delivery_address_full = implode(', ', $p);
						break;
					}
				}
			}
		}

		// Vendor pickup address from erp_clients (tenant DB - same as get_vendor_address)
		$pickup_row = $this->db->select('address, pincode')->from('erp_clients')->limit(1)->get()->row_array();
		$pickup_address = isset($pickup_row['address']) ? trim($pickup_row['address']) : '';
		$pickup_pincode = isset($pickup_row['pincode']) ? trim($pickup_row['pincode']) : '';
		$pickup_state = '';
		$pickup_country = '';
		$pickup_parts = array_filter(array($pickup_address, $pickup_pincode));
		$pickup_address_full = implode(', ', $pickup_parts);

		// Update tbl_order_details
		$update_data = array(
			'courier' => '3rd_party',
			'third_party_provider' => $third_party_provider,
			'pkg_length_cm' => $length > 0 ? $length : null,
			'pkg_breadth_cm' => $breadth > 0 ? $breadth : null,
			'pkg_height_cm' => $height > 0 ? $height : null,
			'pkg_weight_kg' => $weight > 0 ? $weight : null
		);

		// Check if new columns exist
		if (!$this->db->field_exists('third_party_provider', 'tbl_order_details')) {
			unset($update_data['third_party_provider']);
		}
		if (!$this->db->field_exists('pkg_length_cm', 'tbl_order_details')) {
			unset($update_data['pkg_length_cm'], $update_data['pkg_breadth_cm'], $update_data['pkg_height_cm'], $update_data['pkg_weight_kg']);
		}

		$this->db->where('id', $order_id);
		$result = $this->db->update('tbl_order_details', $update_data);

		if (!$result) {
			echo json_encode(array('status' => '400', 'message' => 'Failed to update order.',	'csrf' => ['name' => $this->security->get_csrf_token_name(),'hash' => $this->security->get_csrf_hash()));
			return;
		}

		// Insert or update tbl_order_third_party_shipping
		if ($this->db->table_exists('tbl_order_third_party_shipping')) {
			$existing = $this->db->select('id')->from('tbl_order_third_party_shipping')
				->where('order_id', $order_id)->limit(1)->get()->row();

			$tp_data = array(
				'order_id' => $order_id,
				'order_unique_id' => $order_unique_id,
				'invoice_number' => isset($order_data->invoice_no) ? $order_data->invoice_no : null,
				'delivery_address_full' => $delivery_address_full,
				'pickup_address_full' => $pickup_address_full,
				'pickup_state' => $pickup_state,
				'pickup_country' => $pickup_country,
				'length_cm' => $length > 0 ? $length : null,
				'breadth_cm' => $breadth > 0 ? $breadth : null,
				'height_cm' => $height > 0 ? $height : null,
				'weight_kg' => $weight > 0 ? $weight : null,
				'third_party_provider' => $third_party_provider
			);

			if ($existing) {
				$this->db->where('id', $existing->id);
				$this->db->update('tbl_order_third_party_shipping', $tp_data);
			} else {
				$this->db->insert('tbl_order_third_party_shipping', $tp_data);
			}
		}

		// Add tbl_order_status entry
		$this->db->insert('tbl_order_status', array(
			'order_id' => $order_id,
			'user_id' => isset($this->current_vendor['id']) ? $this->current_vendor['id'] : 0,
			'product_id' => 0,
			'status_title' => '3rd Party Selected',
			'status_desc' => '3rd party shipping: ' . ucfirst($third_party_provider) . ' (L:' . $length . ' B:' . $breadth . ' H:' . $height . ' W:' . $weight . ' kg)',
			'created_at' => date('Y-m-d H:i:s')
		));

		echo json_encode(array('status' => '200', 'message' => '3rd party shipping saved successfully.'));
	}*/

	/**
	 * Move single order to out for delivery status
	 *
	 * @return	void
	 */
	public function move_to_out_for_delivery_single()
	{
		$order_unique_id = $this->input->post('order_unique_id');

		if (empty($order_unique_id)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order ID is required.',
			]);
			return;
		}

		// Get order by unique_id
		$order = $this->Order_model->get_order($order_unique_id);

		if (empty($order)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order not found.',
			]);
			return;
		}

		$order_data = $order[0];
		$order_id = $order_data->id;

		// Verify order is in ready for shipment status (6)
		if ($order_data->order_status != '6' && $order_data->order_status != 6) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order must be in ready for shipment status to move to out for delivery.',
			]);
			return;
		}

		// For self delivery, verify shipping label exists
		if ($order_data->courier == 'manual' && empty($order_data->shipping_label)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Shipping label must be generated before moving to out for delivery.',
			]);
			return;
		}

		// Update order status from 6 (Ready for Shipment) to 3 (Out for Delivery)
		$shipment_date = date("Y-m-d H:i:s");
		$this->db->where('id', $order_id);
		$this->db->where('order_status', '6');
		$this->db->update('tbl_order_details', array(
			'order_status' => '3',
			'shipment_date' => $shipment_date
		));

		if ($this->db->affected_rows() > 0) {
			// Update order items status
			$this->db->where('order_id', $order_id);
			$this->db->update('tbl_order_items', array('pro_order_status' => '3'));

			// Add status history
			$this->db->insert('tbl_order_status', array(
				'order_id' => $order_id,
				'user_id' => $order_data->user_id,
				'product_id' => 0,
				'status_title' => '3',
				'status_desc' => 'Order moved to out for delivery',
				'created_at' => $shipment_date
			));

			$wh_for_deduct = (int)$this->input->post('warehouse_id');
			if ($wh_for_deduct <= 0 && !empty($order_data->pos_location_id)) {
				$wh_for_deduct = (int)$order_data->pos_location_id;
			}
			$this->applyOrderStockDeduction((int)$order_id, $wh_for_deduct);

			$this->sendOrderEventNotifications('out_for_delivery', [$order_id]);

			echo json_encode([
				'status' => '200',
				'message' => 'Order moved to out for delivery successfully.',
			]);
		} else {
			echo json_encode([
				'status' => '400',
				'message' => 'Failed to update order status.',
			]);
		}
	}

	/**
	 * Mark single order as ready to ship
	 *
	 * @return	void
	 */
	public function mark_ready_to_ship()
	{
		$order_unique_id = $this->input->post('order_unique_id');

		if (empty($order_unique_id)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order ID is required.',
			]);
			return;
		}

		// Get order by unique_id
		$order = $this->Order_model->get_order($order_unique_id);

		if (empty($order)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order not found.',
			]);
			return;
		}

		$order_data = $order[0];
		$order_id = $order_data->id;

		// Verify order is in processing status
		if ($order_data->order_status != '2' && $order_data->order_status != 2) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order must be in processing status to mark as ready to ship.',
			]);
			return;
		}

		if ($order_data->courier !== 'manual' && empty($order_data->awb_no)) {
			echo json_encode([
				'status' => '400',
				'message' => 'AWB number must be generated before marking order ready to ship.',
			]);
			return;
		}

		// For self delivery, verify shipping label exists
		if ($order_data->courier == 'manual' && empty($order_data->shipping_label)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Shipping label must be generated before marking order ready to ship.',
			]);
			return;
		}

		// For self delivery, verify courier is selected
		if ($order_data->courier == 'manual') {
			$erp_courier_id = isset($order_data->erp_courier_id) ? (int) $order_data->erp_courier_id : 0;
			if ($erp_courier_id <= 0) {
				echo json_encode([
					'status' => '400',
					'message' => 'Please select a courier before marking order ready to ship.',
				]);
				return;
			}
		}

		// Update order: set order_status to 6 (Ready for Shipment) and ready_to_ship flag
		$ready_time = date("Y-m-d H:i:s");
		$this->db->where('id', $order_id);
		$this->db->update('tbl_order_details', array(
			'order_status' => '6',
			'ready_to_ship' => 1,
			'ready_to_ship_time' => $ready_time
		));

		if ($this->db->affected_rows() > 0) {
			// Update order items pro_order_status to 6
			$this->db->where('order_id', $order_id);
			$this->db->update('tbl_order_items', array('pro_order_status' => '6'));
			// Add status history
			$this->db->insert('tbl_order_status', array(
				'order_id' => $order_id,
				'user_id' => $order_data->user_id,
				'product_id' => 0,
				'status_title' => '6',
				'status_desc' => 'Order marked as ready to ship',
				'created_at' => $ready_time
			));

			$this->sendOrderEventNotifications('order_shipped', [$order_id]);

			echo json_encode([
				'status' => '200',
				'message' => 'Order marked as ready to ship successfully.',
			]);
		} else {
			echo json_encode([
				'status' => '400',
				'message' => 'Failed to update order status.',
			]);
		}
	}

	/**
	 * Unmark single order as ready to ship
	 *
	 * @return	void
	 */
	public function unmark_ready_to_ship()
	{
		$order_unique_id = $this->input->post('order_unique_id');

		if (empty($order_unique_id)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order ID is required.',
			]);
			return;
		}

		// Get order by unique_id
		$order = $this->Order_model->get_order($order_unique_id);

		if (empty($order)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order not found.',
			]);
			return;
		}

		$order_data = $order[0];
		$order_id = $order_data->id;

		// Verify order is in ready for shipment status (6)
		if ($order_data->order_status != '6' && $order_data->order_status != 6) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order must be in ready for shipment status.',
			]);
			return;
		}

		// Update order: set order_status back to 2 (Processing) and clear ready_to_ship
		$this->db->where('id', $order_id);
		$this->db->update('tbl_order_details', array(
			'order_status' => '2',
			'ready_to_ship' => 0,
			'ready_to_ship_time' => null
		));

		if ($this->db->affected_rows() > 0) {
			// Update order items pro_order_status back to 2
			$this->db->where('order_id', $order_id);
			$this->db->update('tbl_order_items', array('pro_order_status' => '2'));
			// Add status history
			$this->db->insert('tbl_order_status', array(
				'order_id' => $order_id,
				'user_id' => $order_data->user_id,
				'product_id' => 0,
				'status_title' => '2',
				'status_desc' => 'Order unmarked as ready to ship (moved back to processing)',
				'created_at' => date("Y-m-d H:i:s")
			));

			echo json_encode([
				'status' => '200',
				'message' => 'Order unmarked as ready to ship successfully.',
			]);
		} else {
			echo json_encode([
				'status' => '400',
				'message' => 'Failed to update order status.',
			]);
		}
	}

	/**
	 * Resolve actor for deliver-later mark / unmark.
	 *
	 * @return	array{actor_id:int,actor_name:string}
	 */
	private function _deliver_later_actor()
	{
		$staff_id = (int) $this->session->userdata('vendor_staff_id');
		$staff_name = trim((string) $this->session->userdata('vendor_staff_name'));
		if ($staff_id > 0) {
			return array(
				'actor_id' => $staff_id,
				'actor_name' => $staff_name !== '' ? $staff_name : 'Staff',
			);
		}
		$vendor_id = !empty($this->current_vendor['id']) ? (int) $this->current_vendor['id'] : (int) $this->session->userdata('vendor_id');
		$vendor_name = !empty($this->current_vendor['name']) ? trim((string) $this->current_vendor['name']) : '';
		if ($vendor_name === '') {
			$vendor_name = trim((string) ($this->session->userdata('vendor_name') ?: $this->session->userdata('name') ?: $this->session->userdata('username') ?: 'Vendor'));
		}
		return array(
			'actor_id' => $vendor_id,
			'actor_name' => $vendor_name !== '' ? $vendor_name : 'Vendor',
		);
	}

	/**
	 * Append Deliver Later event to order timeline (tbl_order_status).
	 *
	 * @param	int	$order_id
	 * @param	string	$title
	 * @param	string	$desc
	 * @return	void
	 */
	private function _log_deliver_later_timeline($order_id, $title, $desc)
	{
		$order_id = (int) $order_id;
		if ($order_id <= 0 || !$this->db->table_exists('tbl_order_status')) {
			return;
		}
		$user_id = 0;
		$od = $this->db->select('user_id')->from('tbl_order_details')->where('id', $order_id)->limit(1)->get()->row_array();
		if (!empty($od['user_id'])) {
			$user_id = (int) $od['user_id'];
		}
		$this->db->insert('tbl_order_status', array(
			'order_id' => $order_id,
			'user_id' => $user_id,
			'product_id' => 0,
			'status_title' => $title,
			'status_desc' => $desc,
			'created_at' => date('Y-m-d H:i:s'),
		));
	}

	/**
	 * Mark one Deliver Later product as handed over (who + when stored on item snapshot).
	 *
	 * @return	void
	 */
	public function mark_deliver_later_item()
	{
		header('Content-Type: application/json');
		$order_id = (int) $this->input->post('order_id');
		$item_key = trim((string) $this->input->post('item_key'));
		$warehouse_id = (int) $this->input->post('warehouse_id');
		if ($order_id <= 0 || $item_key === '') {
			echo json_encode(array('status' => '400', 'message' => 'Order and item are required.'));
			return;
		}

		$pi_settings = $this->Purchase_in_model->get_settings((int) $this->current_vendor['id']);
		$manual_mode = $this->shouldDeductOrderStock()
			&& isset($pi_settings['stock_deduct_mode'])
			&& $pi_settings['stock_deduct_mode'] === 'manual';
		if ($manual_mode && $warehouse_id <= 0) {
			echo json_encode(array(
				'status' => '400',
				'message' => 'Select a warehouse to deduct stock before marking delivered.',
			));
			return;
		}

		$actor = $this->_deliver_later_actor();
		$result = $this->Order_model->mark_deliver_later_product($order_id, $item_key, $actor, $warehouse_id);
		if (empty($result['ok'])) {
			echo json_encode(array(
				'status' => '400',
				'message' => !empty($result['message']) ? $result['message'] : 'Could not mark delivered.',
			));
			return;
		}

		$item = isset($result['item']) && is_array($result['item']) ? $result['item'] : array();
		$stock_msg = '';
		if ($this->shouldDeductOrderStock() && ($warehouse_id > 0 || !$manual_mode)) {
			$stock_msg = $this->_deduct_deliver_later_stock($order_id, $item, $warehouse_id, $actor);
		}

		$pname = !empty($item['product_name']) ? (string) $item['product_name'] : 'Product';
		$pkg = !empty($item['package_name']) ? (string) $item['package_name'] : '';
		$when = !empty($item['delivered_at']) ? (string) $item['delivered_at'] : date('Y-m-d H:i:s');
		$who = !empty($item['delivered_by']) ? (string) $item['delivered_by'] : $actor['actor_name'];
		$parts = array(
			'Deliver Later item handed over: ' . $pname,
		);
		if ($pkg !== '') {
			$parts[] = 'Package: ' . $pkg;
		}
		if ($warehouse_id > 0) {
			$parts[] = 'Warehouse ID: ' . $warehouse_id;
		}
		if ($stock_msg !== '') {
			$parts[] = $stock_msg;
		}
		$parts[] = 'Who: ' . $who;
		$parts[] = 'When: ' . $when;
		$parts[] = 'From: ' . (!empty($this->session->userdata('vendor_staff_id')) ? 'Staff login' : 'Vendor login');
		$this->_log_deliver_later_timeline($order_id, 'Deliver Later · Handed Over', implode(' · ', $parts));

		echo json_encode(array(
			'status' => '200',
			'message' => $result['message'],
			'item' => $item,
			'csrf' => array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash(),
			),
		));
	}

	/**
	 * Undo Deliver Later handover (move item back to pending) + timeline entry.
	 *
	 * @return	void
	 */
	public function unmark_deliver_later_item()
	{
		header('Content-Type: application/json');
		$order_id = (int) $this->input->post('order_id');
		$item_key = trim((string) $this->input->post('item_key'));
		if ($order_id <= 0 || $item_key === '') {
			echo json_encode(array('status' => '400', 'message' => 'Order and item are required.'));
			return;
		}

		$actor = $this->_deliver_later_actor();
		$result = $this->Order_model->unmark_deliver_later_product($order_id, $item_key, $actor);
		if (empty($result['ok'])) {
			echo json_encode(array(
				'status' => '400',
				'message' => !empty($result['message']) ? $result['message'] : 'Could not undo delivery.',
			));
			return;
		}

		$item = isset($result['item']) && is_array($result['item']) ? $result['item'] : array();
		$pname = !empty($item['product_name']) ? (string) $item['product_name'] : 'Product';
		$pkg = !empty($item['package_name']) ? (string) $item['package_name'] : '';
		$when = !empty($item['undelivered_at']) ? (string) $item['undelivered_at'] : date('Y-m-d H:i:s');
		$who = !empty($item['undelivered_by']) ? (string) $item['undelivered_by'] : $actor['actor_name'];
		$parts = array(
			'Deliver Later handover reversed: ' . $pname,
		);
		if ($pkg !== '') {
			$parts[] = 'Package: ' . $pkg;
		}
		$parts[] = 'Who: ' . $who;
		$parts[] = 'When: ' . $when;
		if (!empty($item['previous_delivered_by'])) {
			$parts[] = 'Previously by: ' . $item['previous_delivered_by'];
		}
		$parts[] = 'From: ' . (!empty($this->session->userdata('vendor_staff_id')) ? 'Staff login' : 'Vendor login');
		$this->_log_deliver_later_timeline($order_id, 'Deliver Later · Reverted', implode(' · ', $parts));

		echo json_encode(array(
			'status' => '200',
			'message' => $result['message'],
			'item' => $item,
			'csrf' => array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash(),
			),
		));
	}

	/**
	 * Move single order to delivered status
	 *
	 * @return	void
	 */
	public function move_to_delivered_single()
	{
		$order_unique_id = $this->input->post('order_unique_id');

		if (empty($order_unique_id)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order ID is required.',
			]);
			return;
		}

		// Get order by unique_id
		$order = $this->Order_model->get_order($order_unique_id);

		if (empty($order)) {
			echo json_encode([
				'status' => '400',
				'message' => 'Order not found.',
			]);
			return;
		}

		$order_data = $order[0];
		$order_id = $order_data->id;

		// Check if this is a pickup/direct-delivery order (store, stall, or school)
		$dm = isset($order_data->delivery_mode) ? strtolower(trim((string)$order_data->delivery_mode)) : '';
		$dt = isset($order_data->delivery_type) ? strtolower(trim((string)$order_data->delivery_type)) : '';
		$is_deliver_school_flag = isset($order_data->is_deliver_at_school) && (int)$order_data->is_deliver_at_school === 1;
		$is_pickup_order = in_array($dm, array('store', 'stall', 'at_stall', 'at-stall', 'school'), true)
			|| in_array($dt, array('pickup', 'store', 'stall', 'at_stall', 'at-stall', 'school'), true)
			|| $is_deliver_school_flag
			|| (!empty($order_data->remark) && preg_match('/delivery=(school|store|stall)/i', (string)$order_data->remark));

		if (!$is_pickup_order && $this->db->table_exists('tbl_order_address')) {
			$addr_row = $this->db->select('address')->from('tbl_order_address')->where('order_id', $order_id)->limit(1)->get()->row();
			$addr_l = ($addr_row && !empty($addr_row->address)) ? strtolower(trim((string)$addr_row->address)) : '';
			if ($addr_l !== '' && (in_array($addr_l, array('store pickup', 'counter sale', 'collect at store', 'pickup', 'deliver at school', 'school delivery'), true) || strpos($addr_l, 'store pickup') !== false || strpos($addr_l, 'counter sale') !== false || strpos($addr_l, 'deliver at school') !== false)) {
				$is_pickup_order = true;
			}
		}

		if ($is_pickup_order) {
			$pay_st = strtolower(trim((string)($order_data->payment_status ?? '')));
			if (!in_array($pay_st, array('success', 'paid', 'captured'), true)) {
				echo json_encode([
					'status' => '400',
					'message' => 'Payment must be completed before marking this order as delivered.',
				]);
				return;
			}
			if ((string)$order_data->order_status === '4') {
				echo json_encode([
					'status' => '400',
					'message' => 'Order is already marked as delivered.',
				]);
				return;
			}
			if ((string)$order_data->order_status === '5') {
				echo json_encode([
					'status' => '400',
					'message' => 'Cancelled order cannot be marked as delivered.',
				]);
				return;
			}
		}

		$via_scan = (string)$this->input->post('via_scan') === '1' || (string)$this->input->post('source') === 'scan';

		if (!$is_pickup_order && !$via_scan) {
			// Verify order is in out for delivery status (home delivery flow)
			if ($order_data->order_status != '3' && $order_data->order_status != 3) {
				echo json_encode([
					'status' => '400',
					'message' => 'Order must be in out for delivery status to mark as delivered.',
				]);
				return;
			}
		}

		if ($via_scan) {
			$pay_st_scan = strtolower(trim((string)($order_data->payment_status ?? '')));
			if (!in_array($pay_st_scan, array('success', 'paid', 'captured'), true)) {
				echo json_encode([
					'status' => '400',
					'message' => 'Payment must be completed before marking this order as delivered via scan.',
				]);
				return;
			}
			if ((string)$order_data->order_status === '4') {
				echo json_encode([
					'status' => '400',
					'message' => 'Order is already marked as delivered.',
				]);
				return;
			}
			if ((string)$order_data->order_status === '5') {
				echo json_encode([
					'status' => '400',
					'message' => 'Cancelled order cannot be marked as delivered.',
				]);
				return;
			}
		}

		// Update order status (+ who delivered)
		$delivery_date = date("Y-m-d H:i:s");
		$actor_id = (int)$this->session->userdata('user_id');
		if ($actor_id <= 0) {
			$actor_id = !empty($this->current_vendor['id']) ? (int)$this->current_vendor['id'] : 0;
		}
		$actor_name = trim((string)$this->session->userdata('vendor_staff_name'));
		if ($actor_name === '') {
			$actor_name = trim((string)$this->session->userdata('vendor_name'));
		}
		if ($actor_name === '' && !empty($this->current_vendor['name'])) {
			$actor_name = (string)$this->current_vendor['name'];
		}
		if ($actor_name === '') {
			$actor_name = 'Staff';
		}
		$deliver_update = array(
			'order_status' => '4',
			'delivery_date' => $delivery_date
		);
		if ($this->db->field_exists('delivered_by_user_id', 'tbl_order_details')) {
			$deliver_update['delivered_by_user_id'] = $actor_id > 0 ? $actor_id : NULL;
		}
		if ($this->db->field_exists('delivered_by_name', 'tbl_order_details')) {
			$deliver_update['delivered_by_name'] = $actor_name;
		}
		$this->db->where('id', $order_id);
		if (!$is_pickup_order && !$via_scan) {
			$this->db->where('order_status', '3');
		}
		$this->db->update('tbl_order_details', $deliver_update);

		if ($this->db->affected_rows() > 0) {
			// Update order items status
			$this->db->where('order_id', $order_id);
			$this->db->update('tbl_order_items', array('pro_order_status' => '4'));

			$ip = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : '';
			$dm_label = $dm !== '' ? $dm : ($dt !== '' ? $dt : 'counter');
			$status_desc = 'Order delivered'
				. ' · Who: ' . $actor_name
				. ' · When: ' . $delivery_date
				. ' · From: POS Counter'
				. ' · Delivery: ' . $dm_label
				. ($via_scan ? ' · via POS mark delivery' : '');
			$this->db->insert('tbl_order_status', array(
				'order_id' => $order_id,
				'user_id' => $order_data->user_id,
				'product_id' => 0,
				'status_title' => '4',
				'status_desc' => $status_desc,
				'created_at' => $delivery_date
			));

			if ($is_pickup_order) {
				// warehouse_id = erp_purchase_warehouses.id (stall). Never pass inventory location id.
				$wh_for_deduct = (int)$this->input->post('warehouse_id');
				if ($wh_for_deduct <= 0 && $this->db->field_exists('stall_id', 'tbl_order_details') && !empty($order_data->stall_id)) {
					$wh_for_deduct = (int)$order_data->stall_id;
				}
				if ($wh_for_deduct <= 0 && !empty($order_data->pos_location_id) && $this->db->table_exists('inventory_locations')) {
					$loc_ref = $this->db->select('location_ref_id')
						->from('inventory_locations')
						->where('id', (int)$order_data->pos_location_id)
						->limit(1)
						->get()
						->row_array();
					if (!empty($loc_ref['location_ref_id'])) {
						$wh_for_deduct = (int)$loc_ref['location_ref_id'];
					}
				}
				$pi_settings = $this->Purchase_in_model->get_settings((int)$this->current_vendor['id']);
				$manual_mode = $this->shouldDeductOrderStock()
					&& isset($pi_settings['stock_deduct_mode'])
					&& $pi_settings['stock_deduct_mode'] === 'manual';
				if ($manual_mode && $wh_for_deduct <= 0) {
					// Roll back delivered status — warehouse was required
					$this->db->where('id', $order_id)->update('tbl_order_details', array(
						'order_status' => $order_data->order_status,
						'delivery_date' => isset($order_data->delivery_date) ? $order_data->delivery_date : NULL,
					));
					echo json_encode([
						'status' => '400',
						'message' => 'Select a warehouse to deduct stock before marking delivered.',
					]);
					return;
				}
				$stock = $this->applyOrderStockDeduction((int)$order_id, $wh_for_deduct);
				if (empty($stock['ok'])) {
					$this->db->where('id', $order_id)->update('tbl_order_details', array(
						'order_status' => $order_data->order_status,
						'delivery_date' => isset($order_data->delivery_date) ? $order_data->delivery_date : NULL,
					));
					$this->db->where('order_id', $order_id)->update('tbl_order_items', array(
						'pro_order_status' => (string)$order_data->order_status,
					));
					echo json_encode([
						'status' => '400',
						'message' => isset($stock['message']) ? $stock['message'] : 'Stock deduction failed. Delivery was not marked.',
					]);
					return;
				}
			}

			$this->sendOrderEventNotifications('order_delivered', [$order_id]);

			echo json_encode([
				'status' => '200',
				'message' => 'Order marked as delivered successfully.',
			]);
		} else {
			echo json_encode([
				'status' => '400',
				'message' => 'Failed to update order status.',
			]);
		}
	}

	/**
	 * Revert single delivered order back to Paid & Pending Delivery (status 1)
	 *
	 * @return	void
	 */
	public function revert_delivered_single()
	{
		$order_unique_id = $this->input->post('order_unique_id');
		if (empty($order_unique_id)) {
			echo json_encode(['status' => '400', 'message' => 'Order ID is required.']);
			return;
		}

		$order = $this->Order_model->get_order($order_unique_id);
		if (empty($order)) {
			echo json_encode(['status' => '400', 'message' => 'Order not found.']);
			return;
		}

		$order_data = $order[0];
		$order_id = $order_data->id;

		if ((string)$order_data->order_status !== '4') {
			echo json_encode(['status' => '400', 'message' => 'Only delivered orders can have delivery reverted.']);
			return;
		}

		$actor_id = (int)$this->session->userdata('user_id');
		if ($actor_id <= 0) {
			$actor_id = !empty($this->current_vendor['id']) ? (int)$this->current_vendor['id'] : 0;
		}
		$actor_name = trim((string)$this->session->userdata('vendor_staff_name'));
		if ($actor_name === '') {
			$actor_name = trim((string)$this->session->userdata('vendor_name'));
		}
		if ($actor_name === '' && !empty($this->current_vendor['name'])) {
			$actor_name = (string)$this->current_vendor['name'];
		}
		if ($actor_name === '') {
			$actor_name = 'Staff';
		}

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
			echo json_encode(array('status' => '400', 'message' => 'Failed to revert delivery status.'));
			return;
		}

		$this->db->where('order_id', $order_id);
		$this->db->update('tbl_order_items', array('pro_order_status' => '1'));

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

		$this->db->insert('tbl_order_status', array(
			'order_id' => $order_id,
			'user_id' => $order_data->user_id,
			'product_id' => 0,
			'status_title' => 'Delivery Reversed',
			'status_desc' => $status_desc,
			'created_at' => $now
		));

		echo json_encode(array(
			'status' => '200',
			'message' => 'Delivery reversed. Order is paid and pending delivery again.',
		));
	}

	/**
	 * Revert single paid order back to Payment Pending
	 *
	 * @return	void
	 */
	public function revert_payment_single()
	{
		$order_unique_id = $this->input->post('order_unique_id');
		if (empty($order_unique_id)) {
			echo json_encode(['status' => '400', 'message' => 'Order ID is required.']);
			return;
		}

		$order = $this->Order_model->get_order($order_unique_id);
		if (empty($order)) {
			echo json_encode(['status' => '400', 'message' => 'Order not found.']);
			return;
		}

		$order_data = $order[0];
		$order_id = $order_data->id;

		if ((string)$order_data->order_status === '4') {
			echo json_encode(['status' => '400', 'message' => 'Reverse delivery first before reversing payment.']);
			return;
		}
		if ((string)$order_data->order_status === '5') {
			echo json_encode(['status' => '400', 'message' => 'Cannot reverse payment for a cancelled order.']);
			return;
		}

		$pay_st = strtolower(trim((string)($order_data->payment_status ?? '')));
		if (!in_array($pay_st, array('success', 'paid', 'captured'), true)) {
			echo json_encode(['status' => '400', 'message' => 'Order payment is already pending.']);
			return;
		}

		$actor_name = trim((string)$this->session->userdata('vendor_staff_name'));
		if ($actor_name === '') {
			$actor_name = trim((string)$this->session->userdata('vendor_name'));
		}
		if ($actor_name === '' && !empty($this->current_vendor['name'])) {
			$actor_name = (string)$this->current_vendor['name'];
		}
		if ($actor_name === '') {
			$actor_name = 'Staff';
		}

		$now = date('Y-m-d H:i:s');
		$prev_method = isset($order_data->payment_method) ? strtolower(trim((string)$order_data->payment_method)) : '';
		$prev_amt = isset($order_data->payment_amount) ? (float)$order_data->payment_amount : 0;
		if ($prev_amt <= 0 && isset($order_data->payable_amt)) {
			$prev_amt = (float)$order_data->payable_amt;
		}
		$pay_update = array(
			'payment_status' => 'pending',
			'payment_method' => 'pending',
			'payment_amount' => 0
		);
		if ($this->db->field_exists('is_payment_required', 'tbl_order_details')) {
			$pay_update['is_payment_required'] = 1;
		}
		foreach (array_keys($pay_update) as $col) {
			if (!$this->db->field_exists($col, 'tbl_order_details')) {
				unset($pay_update[$col]);
			}
		}
		$this->db->where('id', $order_id);
		$this->db->update('tbl_order_details', $pay_update);

		if ($this->db->affected_rows() > 0) {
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

			$this->db->insert('tbl_order_status', array(
				'order_id' => $order_id,
				'user_id' => $order_data->user_id,
				'product_id' => 0,
				'status_title' => 'Payment Reversed',
				'status_desc' => $status_desc,
				'created_at' => $now
			));

			echo json_encode([
				'status' => '200',
				'message' => 'Payment reversed to pending.',
			]);
		} else {
			echo json_encode([
				'status' => '400',
				'message' => 'Failed to reverse payment status.',
			]);
		}
	}

	/**
	 * Move single order back from Out for Delivery to Processing
	 * Resets: shipping_label, courier, awb, track_url, ready_to_ship, etc.
	 *
	 * @return	void
	 */
	public function move_back_to_processing_single()
	{
		$order_unique_id = $this->input->post('order_unique_id');

		if (empty($order_unique_id)) {
			echo json_encode(['status' => '400', 'message' => 'Order ID is required.']);
			return;
		}

		$order = $this->Order_model->get_order($order_unique_id);
		if (empty($order)) {
			echo json_encode(['status' => '400', 'message' => 'Order not found.']);
			return;
		}

		$order_data = $order[0];
		$order_id = $order_data->id;

		if ($order_data->order_status != '3' && $order_data->order_status != 3) {
			echo json_encode(['status' => '400', 'message' => 'Order must be in out for delivery status to move back.']);
			return;
		}

		// Move back to Processing (2) - shipping details are reset so order needs to go through ready-for-shipment again
		$reset_data = array(
			'order_status' => '2',
			'shipment_date' => null,
			'shipping_label' => null,
			'ship_order_id' => null,
			'shipment_id' => null,
			'erp_courier_id' => null,
			'awb_no' => null,
			'track_url' => null,
			'track_date' => null,
			'ready_to_ship' => 0,
			'ready_to_ship_time' => null,
			'courier' => '',
			'third_party_provider' => null,
			'pkg_length_cm' => null,
			'pkg_breadth_cm' => null,
			'pkg_height_cm' => null,
			'pkg_weight_kg' => null
		);

		if (!$this->db->field_exists('erp_courier_id', 'tbl_order_details')) {
			unset($reset_data['erp_courier_id']);
		}
		if (!$this->db->field_exists('ready_to_ship', 'tbl_order_details')) {
			unset($reset_data['ready_to_ship'], $reset_data['ready_to_ship_time']);
		}
		if (!$this->db->field_exists('ship_order_id', 'tbl_order_details')) {
			unset($reset_data['ship_order_id']);
		}
		if (!$this->db->field_exists('shipment_id', 'tbl_order_details')) {
			unset($reset_data['shipment_id']);
		}
		if (!$this->db->field_exists('third_party_provider', 'tbl_order_details')) {
			unset($reset_data['third_party_provider'], $reset_data['pkg_length_cm'], $reset_data['pkg_breadth_cm'], $reset_data['pkg_height_cm'], $reset_data['pkg_weight_kg']);
		}

		// Remove 3rd party shipping entry if exists
		if ($this->db->table_exists('tbl_order_third_party_shipping')) {
			$this->db->where('order_id', $order_id);
			$this->db->delete('tbl_order_third_party_shipping');
		}

		$this->db->where('id', $order_id);
		$this->db->where('order_status', '3');
		$this->db->update('tbl_order_details', $reset_data);

		if ($this->db->affected_rows() > 0) {
			$this->db->where('order_id', $order_id);
			$this->db->update('tbl_order_items', array('pro_order_status' => '2'));
			$this->db->insert('tbl_order_status', array(
				'order_id' => $order_id,
				'user_id' => $order_data->user_id,
				'product_id' => 0,
				'status_title' => 'Moved Back to Processing',
				'status_desc' => 'Order moved back to processing (shipping details reset)',
				'created_at' => date("Y-m-d H:i:s")
			));
			echo json_encode(['status' => '200', 'message' => 'Order moved back to processing successfully.']);
		} else {
			echo json_encode(['status' => '400', 'message' => 'Failed to update order status.']);
		}
	}
	/**
	 * Cancel order (delegates to bulk_cancel_orders)
	 *
	 * @return	void
	 */
	public function cancel_order_single()
	{
		return $this->bulk_cancel_orders();
	}

	/**
	 * Mark a paid cancelled order as refunded (or update its live refund note shown on storefront).
	 *
	 * @return	void
	 */
	public function mark_order_refunded()
	{
		header('Content-Type: application/json');
		$order_unique_id = trim((string)$this->input->post('order_unique_id', TRUE));
		$refund_amt = (float)$this->input->post('refund_amt');
		$refund_type = trim((string)$this->input->post('refund_type', TRUE));
		$refund_txnid = substr(trim((string)$this->input->post('refund_txnid', TRUE)), 0, 50);
		$refund_note = trim((string)$this->input->post('refund_note', TRUE));

		if ($order_unique_id === '') {
			echo json_encode(array('status' => '400', 'message' => 'Order ID is required.'));
			return;
		}
		if (!in_array($refund_type, array('bank_account', 'wallet', ''), true)) {
			$refund_type = 'bank_account';
		}

		// Ensure live refund columns exist on older tenant DBs
		$existing_cols = array();
		foreach ($this->db->query("SHOW COLUMNS FROM `tbl_order_details`")->result_array() as $c) {
			if (!empty($c['Field'])) $existing_cols[strtolower($c['Field'])] = true;
		}
		$alter_map = array(
			'refund_note' => "ALTER TABLE `tbl_order_details` ADD COLUMN `refund_note` TEXT DEFAULT NULL",
			'refunded_at' => "ALTER TABLE `tbl_order_details` ADD COLUMN `refunded_at` DATETIME DEFAULT NULL",
			'refunded_by' => "ALTER TABLE `tbl_order_details` ADD COLUMN `refunded_by` INT(10) UNSIGNED DEFAULT NULL",
		);
		foreach ($alter_map as $col => $sql) {
			if (!isset($existing_cols[$col])) {
				try { $this->db->query($sql); } catch (Exception $e) { /* ignore */ }
			}
		}

		$order = $this->db->where('order_unique_id', $order_unique_id)->limit(1)->get('tbl_order_details')->row_array();
		if (empty($order)) {
			echo json_encode(array('status' => '404', 'message' => 'Order not found.'));
			return;
		}
		if ((string)$order['order_status'] !== '5') {
			echo json_encode(array('status' => '400', 'message' => 'Only cancelled orders can be marked as refunded.'));
			return;
		}
		$is_paid = in_array(strtolower(trim((string)($order['payment_status'] ?? ''))), array('success', 'paid', 'captured'), true);
		if (!$is_paid) {
			echo json_encode(array('status' => '400', 'message' => 'Only paid orders can be marked as refunded.'));
			return;
		}

		if ($refund_amt <= 0) {
			$refund_amt = !empty($order['payable_amt']) ? (float)$order['payable_amt'] : (float)($order['total_amt'] ?? 0);
		}
		$now = date('Y-m-d H:i:s');
		$actor_id = !empty($this->current_vendor['id']) ? (int)$this->current_vendor['id'] : 0;

		$update = array(
			'is_refund' => 1,
			'refund_amt' => round($refund_amt, 2),
			'refund_type' => $refund_type !== '' ? $refund_type : 'bank_account',
			'refund_txnid' => $refund_txnid !== '' ? $refund_txnid : NULL,
			'refund_note' => $refund_note !== '' ? $refund_note : NULL,
			'refunded_at' => !empty($order['refunded_at']) ? $order['refunded_at'] : $now,
			'refunded_by' => $actor_id > 0 ? $actor_id : NULL,
		);

		$this->db->where('id', (int)$order['id'])->update('tbl_order_details', $update);

		// Reverse stock back to original warehouse if stock was previously deducted
		$this->Inventory_stock_model->reverseOrderStock(
			(int)$order['id'],
			'Order #' . $order_unique_id . ' refunded',
			array('actor_type' => 'vendor_admin', 'actor_id' => $actor_id)
		);

		if ($this->db->table_exists('tbl_order_status')) {
			$desc = 'Marked as Refunded — ₹' . number_format($refund_amt, 2);
			if ($refund_txnid !== '') $desc .= ' · Ref: ' . $refund_txnid;
			if ($refund_note !== '') $desc .= ' · Note: ' . $refund_note;
			$this->db->insert('tbl_order_status', array(
				'order_id' => (int)$order['id'],
				'status_title' => '5',
				'status_desc' => $desc,
				'created_at' => $now,
			));
		}

		echo json_encode(array('status' => '200', 'message' => 'Order marked as refunded and refund note is now live on storefront.'));
	}

	/**
	 * Cancel orders (supports both single order from details page and bulk cancellation)
	 *
	 * @return	void
	 */
	public function bulk_cancel_orders()
	{
		header('Content-Type: application/json');

		$order_ids = $this->input->post('order_ids');
		$order_unique_id = trim((string)$this->input->post('order_unique_id'));
		$remark = trim((string)$this->input->post('remark'));

		if (empty($remark)) {
			echo json_encode(['status' => '400', 'message' => 'Cancellation remark is required.']);
			return;
		}

		// Normalize order_ids if provided
		if (!empty($order_ids)) {
			if (!is_array($order_ids)) {
				$order_ids = array($order_ids);
			}
			$order_ids = array_values(array_unique(array_filter(array_map('intval', $order_ids), function($id) {
				return $id > 0;
			})));
		} else {
			$order_ids = array();
		}

		// Fallback: resolve by order_unique_id if order_ids not provided
		if (empty($order_ids) && !empty($order_unique_id)) {
			$single_order = $this->db->select('id')
				->from('tbl_order_details')
				->where('order_unique_id', $order_unique_id)
				->get()
				->row();

			if ($single_order) {
				$order_ids = array((int)$single_order->id);
			}
		}

		if (empty($order_ids)) {
			echo json_encode(['status' => '400', 'message' => 'Please select at least one order to cancel.']);
			return;
		}

		// Fetch orders and verify status
		$orders = $this->db->select('id, order_unique_id, order_status, user_id, user_name, user_email, user_phone, payable_amt, total_amt')
			->from('tbl_order_details')
			->where_in('id', $order_ids)
			->get()
			->result();

		if (empty($orders)) {
			echo json_encode(['status' => '400', 'message' => 'Selected order(s) not found.']);
			return;
		}

		// Enforce cancellation only in before processing status (status 1 = New Order / Pending)
		$status_labels = [
			'2' => 'Processing',
			'6' => 'Ready for Shipment',
			'3' => 'Out for Delivery',
			'4' => 'Delivered',
			'5' => 'Already Cancelled',
			'7' => 'Return'
		];

		foreach ($orders as $order) {
			if ((string)$order->order_status !== '1' && (int)$order->order_status !== 1) {
				$curr_status_key = (string)$order->order_status;
				$curr_label = isset($status_labels[$curr_status_key]) ? $status_labels[$curr_status_key] : ('Status ' . $curr_status_key);
				echo json_encode([
					'status' => '400',
					'message' => "Order #{$order->order_unique_id} cannot be cancelled because it is in {$curr_label} status. Orders can only be cancelled before processing (in New Order status)."
				]);
				return;
			}
		}

		$now = date("Y-m-d H:i:s");

		// Resolve actor details for tracking who cancelled
		$actor_id = $this->session->userdata('vendor_id') 
			?: ($this->session->userdata('user_id') 
			?: ($this->session->userdata('admin_id') 
			?: (isset($this->current_vendor['id']) ? (int)$this->current_vendor['id'] : NULL)));

		$actor_name = $this->session->userdata('vendor_username') 
			?: ($this->session->userdata('vendor_name') 
			?: ($this->session->userdata('username') 
			?: ($this->session->userdata('name') 
			?: (!empty($this->current_vendor['name']) ? $this->current_vendor['name'] : 'Vendor'))));

		$actor_role = $this->session->userdata('user_type') 
			?: ($this->session->userdata('role') 
			?: 'vendor');

		$cancel_data = array(
			'order_status' => '5',
			'cancelled_date' => $now
		);

		if ($this->db->field_exists('remark', 'tbl_order_details')) {
			$cancel_data['remark'] = $remark;
		}
		if ($this->db->field_exists('cancelled_by', 'tbl_order_details')) {
			$cancel_data['cancelled_by'] = ($actor_role === 'user' ? 'user' : 'admin');
		}
		if ($this->db->field_exists('cancelled_by_id', 'tbl_order_details') && $actor_id) {
			$cancel_data['cancelled_by_id'] = (int)$actor_id;
		}

		// Update order details with concurrency guard (only where order_status is '1')
		$this->db->where_in('id', $order_ids);
		$this->db->where('order_status', '1');
		$this->db->update('tbl_order_details', $cancel_data);
		$affected = $this->db->affected_rows();

		if ($affected > 0) {
			// Update items status
			$this->db->where_in('order_id', $order_ids);
			$this->db->update('tbl_order_items', array('pro_order_status' => '5'));

			// Load activity log model
			$this->load->model('Activity_log_model');
			$status_desc = 'Order has been cancelled. Reason: ' . $remark;
			$is_bulk = (count($orders) > 1);

			foreach ($orders as $order) {
				// Reverse stock back to original warehouse if stock was previously deducted
				$this->Inventory_stock_model->reverseOrderStock(
					(int)$order->id,
					'Order #' . $order->order_unique_id . ' cancelled: ' . $remark,
					array('actor_type' => $actor_role, 'actor_id' => $actor_id ? (int)$actor_id : 0)
				);

				// Insert status history
				$this->db->insert('tbl_order_status', array(
					'order_id' => (int)$order->id,
					'user_id' => $order->user_id,
					'product_id' => 0,
					'status_title' => '5',
					'status_desc' => $status_desc,
					'created_at' => $now
				));

				// Log to sys_activity_log
				$action_label = 'Cancelled Order #' . $order->order_unique_id . ($is_bulk ? ' (Bulk)' : '');
				$this->Activity_log_model->log(array(
					'module' => 'orders',
					'action' => 'cancel_order',
					'action_label' => $action_label,
					'actor_id' => $actor_id ? (int)$actor_id : NULL,
					'actor_name' => $actor_name,
					'actor_role' => $actor_role,
					'reference_type' => 'order',
					'reference_id' => (int)$order->id,
					'reference_label' => $order->order_unique_id,
					'meta' => array(
						'remark' => $remark,
						'cancelled_by' => $actor_name,
						'actor_role' => $actor_role,
						'actor_id' => $actor_id,
						'bulk' => $is_bulk,
						'total_cancelled' => count($orders),
						'previous_status' => '1',
						'previous_status_label' => 'New Order (Pending)',
						'order_unique_id' => $order->order_unique_id,
						'customer_name' => $order->user_name ?? '',
						'customer_email' => $order->user_email ?? '',
						'customer_phone' => $order->user_phone ?? '',
						'order_amount' => isset($order->payable_amt) ? $order->payable_amt : ($order->total_amt ?? 0)
					),
					'ip_address' => $this->input->ip_address(),
				));
			}

			$success_message = (count($orders) === 1) 
				? 'Order has been cancelled successfully.' 
				: (count($orders) . ' order(s) cancelled successfully.');

			echo json_encode([
				'status' => '200',
				'message' => $success_message
			]);
		} else {
			echo json_encode([
				'status' => '400',
				'message' => 'No orders were updated. Please ensure orders are in pending status.'
			]);
		}
	}

	/**
	 * Move single order back from Processing to New Order (Pending)
	 *
	 * @return	void
	 */
	public function move_back_to_pending_single()
	{
		$order_unique_id = $this->input->post('order_unique_id');

		if (empty($order_unique_id)) {
			echo json_encode(['status' => '400', 'message' => 'Order ID is required.']);
			return;
		}

		$order = $this->Order_model->get_order($order_unique_id);
		if (empty($order)) {
			echo json_encode(['status' => '400', 'message' => 'Order not found.']);
			return;
		}

		$order_data = $order[0];
		$order_id = $order_data->id;

		if ($order_data->order_status != '2' && $order_data->order_status != 2) {
			echo json_encode(['status' => '400', 'message' => 'Order must be in processing status to move back.']);
			return;
		}

		$reset_data = array(
			'order_status' => '1',
			'processing_date' => null,
			'shipment_date' => null,
			'shipping_label' => null,
			'third_party_provider' => null,
			'pkg_length_cm' => null,
			'pkg_breadth_cm' => null,
			'pkg_height_cm' => null,
			'pkg_weight_kg' => null,
			'ship_order_id' => null,
			'shipment_id' => null,
			'erp_courier_id' => null,
			'awb_no' => null,
			'track_url' => null,
			'track_date' => null,
			'ready_to_ship' => 0,
			'ready_to_ship_time' => null,
			'barcode_path' => null,
			'courier' => ''
		);

		if (!$this->db->field_exists('shipment_id', 'tbl_order_details')) {
			unset($reset_data['shipment_id']);
		}
		if (!$this->db->field_exists('erp_courier_id', 'tbl_order_details')) {
			unset($reset_data['erp_courier_id']);
		}
		if (!$this->db->field_exists('ready_to_ship', 'tbl_order_details')) {
			unset($reset_data['ready_to_ship'], $reset_data['ready_to_ship_time']);
		}
		if (!$this->db->field_exists('ship_order_id', 'tbl_order_details')) {
			unset($reset_data['ship_order_id']);
		}
		if (!$this->db->field_exists('third_party_provider', 'tbl_order_details')) {
			unset($reset_data['third_party_provider'], $reset_data['pkg_length_cm'], $reset_data['pkg_breadth_cm'], $reset_data['pkg_height_cm'], $reset_data['pkg_weight_kg']);
		}

		// Remove 3rd party shipping entry if exists
		if ($this->db->table_exists('tbl_order_third_party_shipping')) {
			$this->db->where('order_id', $order_id);
			$this->db->delete('tbl_order_third_party_shipping');
		}

		$this->db->where('id', $order_id);
		$this->db->where('order_status', '2');
		$this->db->update('tbl_order_details', $reset_data);

		if ($this->db->affected_rows() > 0) {
			$this->db->where('order_id', $order_id);
			$this->db->update('tbl_order_items', array('pro_order_status' => '1'));
			$this->db->insert('tbl_order_status', array(
				'order_id' => $order_id,
				'user_id' => $order_data->user_id,
				'product_id' => 0,
				'status_title' => 'Moved Back to New Order',
				'status_desc' => 'Order moved back to new order (pending)',
				'created_at' => date("Y-m-d H:i:s")
			));
			echo json_encode(['status' => '200', 'message' => 'Order moved back to new order successfully.']);
		} else {
			echo json_encode(['status' => '400', 'message' => 'Failed to update order status.']);
		}
	}

	/**
	 * Pending Orders - List orders with pending/failed payment status
	 *
	 * @param	string	$type_scope	Optional bookset|uniform|individual|shoe
	 * @return	void
	 */
	public function pending_orders($type_scope = '')
	{
		$order_type_scope = $this->resolve_order_type_scope($type_scope);
		$type_label = $this->order_type_scope_label($order_type_scope);
		$list_base = $this->orders_list_base_path($order_type_scope);

		// Get filter parameters
		$filter_data['date_range'] = $this->input->get('date_range');
		$filter_data['machine'] = $this->input->get('machine');
		$filter_data['keywords'] = $this->input->get('keywords');
		$filter_data['pincode'] = $this->input->get('pincode');
		$filter_data['school'] = $this->input->get('school');
		$filter_data['grade'] = $this->input->get('grade');
		if ($order_type_scope !== '')
		{
			$filter_data['order_type_scope'] = $order_type_scope;
		}

		// Get total count and orders using new methods
		$total_count = $this->Order_model->get_paginated_pending_order_count($filter_data);
		$page_data['total_count'] = $total_count;

		// Get order counts for each status (for tabs)
		$vendor_id = $this->current_vendor['id'];
		$page_data['order_counts'] = $this->Order_model->get_order_status_counts($vendor_id, $order_type_scope);
		$page_data['order_status'] = 'failed_payment';
		$page_data['order_type_scope'] = $order_type_scope;
		$page_data['order_type_scope_label'] = $type_label;
		$page_data['orders_base_path'] = $list_base;

		// Pagination setup
		$per_page = 10;
		$page = $this->input->get('page') ? (int) $this->input->get('page') : 1;
		if ($page < 1)
			$page = 1;
		$offset = ($page - 1) * $per_page;

		// Get orders
		$page_data['order_list'] = $this->Order_model->get_paginated_pending_order($filter_data, $per_page, $offset);

		// Setup pagination
		$this->load->library('pagination');
		$pagination_config = $this->get_pagination_config(
			base_url($list_base . '/failed-payment'),
			$total_count,
			$per_page
		);

		$this->pagination->initialize($pagination_config);
		$page_data['pagination'] = $this->pagination->create_links();

		// Prepare page data
		$page_title = ($order_type_scope !== '' ? ($type_label . ' · ') : '') . 'Failed Payment';
		$page_data['page_name'] = 'pending_orders';
		$page_data['page_title'] = $page_title;
		$page_data['current_page'] = $page_title;
		$page_data['navigate'] = $page_title;
		$page_data['current_vendor'] = $this->current_vendor;
		$page_data['vendor_domain'] = $this->current_vendor['domain'];
		$page_data['filter_data'] = $filter_data;

		// Get schools and grades for filter dropdowns
		$page_data['schools'] = $this->get_schools_for_filter();
		$page_data['grades'] = $this->get_grades_for_filter();

		// Load content view
		$data['title'] = $page_title . ' - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->current_vendor['domain'];
		$data['content'] = $this->load->view('vendor/orders/pending_orders', $page_data, TRUE);

		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Mark order payment status as success manually
	 *
	 * @return	void
	 */
	public function mark_as_success()
	{
		header('Content-Type: application/json; charset=UTF-8');
		$order_unique_id = trim((string)$this->input->post('order_unique_id'));

		if ($order_unique_id === '') {
			echo json_encode(array('status' => 400, 'message' => 'Order ID is required.'));
			return;
		}

		$order = $this->Order_model->get_order($order_unique_id);
		if (empty($order)) {
			echo json_encode(array('status' => 400, 'message' => 'Order not found.'));
			return;
		}

		$order_data = $order[0];
		$order_id = (int)$order_data->id;
		$current_status = strtolower(trim((string)$order_data->payment_status));

		if ($current_status === 'success') {
			echo json_encode(array('status' => 200, 'message' => 'Order payment is already marked as success.'));
			return;
		}

		$this->db->where('id', $order_id);
		$this->db->update('tbl_order_details', array('payment_status' => 'success'));

		// Verify write (affected_rows can be 0 on some MySQL configs even when value changed)
		$check = $this->db->select('payment_status')->from('tbl_order_details')->where('id', $order_id)->limit(1)->get()->row();
		$ok = $check && strtolower(trim((string)$check->payment_status)) === 'success';

		if ($ok) {
			$this->db->insert('tbl_order_status', array(
				'order_id' => $order_id,
				'user_id' => (int)$order_data->user_id,
				'product_id' => 0,
				'status_title' => 'Payment Marked Success',
				'status_desc' => 'Payment marked as success manually by vendor.',
				'created_at' => date('Y-m-d H:i:s')
			));

			echo json_encode(array('status' => 200, 'message' => 'Order payment marked as success successfully.'));
		} else {
			echo json_encode(array(
				'status' => 400,
				'message' => 'Failed to update order payment status.',
				'db_error' => $this->db->error()
			));
		}
	}

	/**
	 * Rejected Orders - List cancelled/rejected orders
	 *
	 * @return	void
	 */
	public function cancelled_orders($type_scope = '')
	{
		$order_type_scope = $this->resolve_order_type_scope($type_scope);
		$type_label = $this->order_type_scope_label($order_type_scope);
		$list_base = $this->orders_list_base_path($order_type_scope);

		// Get filter parameters - same as pending_orders
		$filter_data['date_range'] = $this->input->get('date_range');
		$filter_data['machine'] = $this->input->get('machine');
		$filter_data['keywords'] = $this->input->get('keywords');
		$filter_data['pincode'] = $this->input->get('pincode');
		$filter_data['school'] = $this->input->get('school');
		$filter_data['grade'] = $this->input->get('grade');
		// For cancelled orders, we filter by order_status = '5'
		$filter_data['order_status'] = '5';
		if ($order_type_scope !== '')
		{
			$filter_data['order_type_scope'] = $order_type_scope;
		}

		// Get total count and orders using new methods
		$total_count = $this->Order_model->get_paginated_cancelled_order_count($filter_data);
		$page_data['total_count'] = $total_count;

		// Get order counts for each status (for tabs)
		$vendor_id = $this->current_vendor['id'];
		$page_data['order_counts'] = $this->Order_model->get_order_status_counts($vendor_id, $order_type_scope);
		$page_data['order_status'] = 'cancelled';
		$page_data['order_type_scope'] = $order_type_scope;
		$page_data['order_type_scope_label'] = $type_label;
		$page_data['orders_base_path'] = $list_base;

		// Pagination setup
		$per_page = 10;
		$page = $this->input->get('page') ? (int) $this->input->get('page') : 1;
		if ($page < 1)
			$page = 1;
		$offset = ($page - 1) * $per_page;

		// Get orders
		$page_data['order_list'] = $this->Order_model->get_paginated_cancelled_order($filter_data, $per_page, $offset);

		// Setup pagination - fix URL to match the route
		$this->load->library('pagination');
		$pagination_config = $this->get_pagination_config(
			base_url($list_base . '/cancelled-orders'),
			$total_count,
			$per_page
		);

		$this->pagination->initialize($pagination_config);
		$page_data['pagination'] = $this->pagination->create_links();

		// Prepare page data
		$page_title = ($order_type_scope !== '' ? ($type_label . ' · ') : '') . 'Cancelled';
		$page_data['page_name'] = 'rejected_orders';
		$page_data['page_title'] = $page_title;
		$page_data['current_page'] = $page_title;
		$page_data['navigate'] = $page_title;
		$page_data['current_vendor'] = $this->current_vendor;
		$page_data['vendor_domain'] = $this->current_vendor['domain'];
		$page_data['filter_data'] = $filter_data;

		// Get schools and grades for filter dropdowns
		$page_data['schools'] = $this->get_schools_for_filter();
		$page_data['grades'] = $this->get_grades_for_filter();

		// Load content view
		$data['title'] = $page_title . ' - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->current_vendor['domain'];
		$data['content'] = $this->load->view('vendor/orders/rejected_orders', $page_data, TRUE);

		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}


	/**
	 * Offers
	 *
	 * @return	void
	 */
	public function offers()
	{
		// Get filter parameters
		$filter_data['date_range'] = $this->input->get('date_range');
		$filter_data['machine'] = $this->input->get('machine');
		$filter_data['keywords'] = $this->input->get('keywords');

		// Get total count and orders using new methods
		$total_count = $this->Order_model->get_paginated_offers_count($filter_data);
		$page_data['total_count'] = $total_count;

		// Pagination setup
		$per_page = 10;
		$page = $this->input->get('page') ? (int) $this->input->get('page') : 1;
		if ($page < 1)
			$page = 1;
		$offset = ($page - 1) * $per_page;

		// Get orders
		$page_data['order_list'] = $this->Order_model->get_paginated_offers($filter_data, $per_page, $offset);

		// Setup pagination
		$this->load->library('pagination');
		$pagination_config = $this->get_pagination_config(
			base_url('orders/offers'),
			$total_count,
			$per_page
		);

		$this->pagination->initialize($pagination_config);
		$page_data['pagination'] = $this->pagination->create_links();

		// Prepare page data
		$page_data['page_name'] = 'offers';
		$page_data['page_title'] = 'Offers';
		$page_data['current_page'] = 'Offers';
		$page_data['navigate'] = 'Offers';
		$page_data['current_vendor'] = $this->current_vendor;
		$page_data['vendor_domain'] = $this->current_vendor['domain'];
		$page_data['filter_data'] = $filter_data;

		// Load content view
		$data['title'] = 'Offers';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->current_vendor['domain'];
		$data['content'] = $this->load->view('vendor/orders/offers', $page_data, TRUE);

		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Add new offer
	 *
	 * @return	void
	 */
	public function add_offers()
	{
		if ($this->input->server('REQUEST_METHOD') == 'POST') {
			// Handle AJAX form submission
			$resultpost = array(
				"status" => 200,
				"message" => "Offer added successfully",
				"url" => base_url($this->current_vendor['domain'] . '/offers'),
			);

			$discount_code = html_escape($this->input->post('discount_code'));
			$title = html_escape($this->input->post('title'));
			$is_show = !empty($this->input->post('is_show')) ? 1 : 0;
			$is_app = !empty($this->input->post('is_app')) ? 1 : 0;
			$is_new_only = !empty($this->input->post('is_new_only')) ? 1 : 0;

			$offer_type = (!empty($discount_code)) ? 'discount_code' : 'automatic_discount';

			if (!empty($discount_code)) {
				// Check if discount code already exists
				$this->db->where('discount_code', $discount_code);
				$check_code = $this->db->get('offers')->row();
				if ($check_code) {
					header('Content-Type: application/json');
					echo json_encode(array(
						"status" => 400,
						"message" => "Discount code already exists"
					));
					return;
				}
			}

			$item_type = $this->input->post('item_type') ?? 'all';
			$data = array(
				'offer_type' => $offer_type,
				'discount_code' => $discount_code,
				'is_show' => $is_show,
				'is_app' => $is_app,
				'is_new_only' => $is_new_only,
				'title' => $title,
				'min_type' => $this->input->post('min_type') ?? 'quantity',
				'min_value' => $this->input->post('min_value') ?? 0,
				'max_per_user' => $this->input->post('max_per_user'),
				'description' => $this->input->post('description'),
				'no_coupon' => $this->input->post('no_coupon'),
				'item_type' => $item_type,
				'offer_value_type' => $this->input->post('offer_value_type') ?? 'percentage',
				'status' => 1
			);

			if (!empty($this->input->post('item_type_list'))) {
				$item_type_list = $this->input->post('item_type_list');
				if ($item_type == 'products') {
					// For products, store the IDs directly
					$data['item_type_list'] = is_array($item_type_list) ? implode(',', $item_type_list) : $item_type_list;
					$data['variation_ids'] = null;
				} else {
					// For categories (uniform types), store the IDs
					$data['item_type_list'] = is_array($item_type_list) ? implode(',', $item_type_list) : $item_type_list;
					$data['variation_ids'] = null;
				}
			} else {
				$data['item_type_list'] = null;
				$data['variation_ids'] = null;
			}

			$offer_value_type = $data['offer_value_type'];

			if ($offer_value_type == 'percentage') {
				$data['offer_value'] = $this->input->post('offer_value_percentage') ?? 0;
			} elseif ($offer_value_type == 'amount') {
				$data['offer_value'] = $this->input->post('offer_value_amount') ?? 0;
			} elseif ($offer_value_type == 'free') {
				$data['free_quantity'] = $this->input->post('free_quantity') ?? 0;
				$data['item_type_get'] = $this->input->post('item_type_get') ?? 'all';

				if (!empty($this->input->post('item_type_list_get'))) {
					$item_type_list_get = $this->input->post('item_type_list_get');
					if ($data['item_type_get'] == 'products') {
						$data['item_type_list_get'] = is_array($item_type_list_get) ? implode(',', $item_type_list_get) : $item_type_list_get;
						$data['variation_ids_get'] = null;
					} else {
						$data['item_type_list_get'] = is_array($item_type_list_get) ? implode(',', $item_type_list_get) : $item_type_list_get;
						$data['variation_ids_get'] = null;
					}
				} else {
					$data['item_type_list_get'] = null;
					$data['variation_ids_get'] = null;
				}
			}

			if ($this->input->post('is_cashback')) {
				$data['is_cashback'] = 1;
				$data['cashback_type'] = $this->input->post('cashback_type') ?? 'flat';

				if ($data['cashback_type'] === 'flat') {
					$data['cashback_value'] = $this->input->post('cashback_flat_value') ?? 0;
				} elseif ($data['cashback_type'] === 'percentage') {
					$data['cashback_value'] = $this->input->post('cashback_percentage_value') ?? 0;
					$data['is_upto'] = $this->input->post('is_upto') ? 1 : 0;
					if ($data['is_upto']) {
						$data['upto_amount'] = $this->input->post('upto_amount') ?? 0;
					}
				}
			}

			if (!is_numeric($data['min_value'])) {
				header('Content-Type: application/json');
				echo json_encode(array(
					"status" => 400,
					"message" => "Minimum value must be a valid number"
				));
				return;
			}

			if (($offer_value_type == 'percentage' || $offer_value_type == 'amount') && !is_numeric($data['offer_value'])) {
				header('Content-Type: application/json');
				echo json_encode(array(
					"status" => 400,
					"message" => "Offer value must be a valid number"
				));
				return;
			}

			if ($offer_value_type == 'free' && !is_numeric($data['free_quantity'])) {
				header('Content-Type: application/json');
				echo json_encode(array(
					"status" => 400,
					"message" => "Free quantity must be a valid number"
				));
				return;
			}

			if ($this->input->post('is_cashback')) {
				if (!is_numeric($data['cashback_value'])) {
					header('Content-Type: application/json');
					echo json_encode(array(
						"status" => 400,
						"message" => "Cashback value must be a valid number"
					));
					return;
				}
				if (
					$data['cashback_type'] === 'percentage'
					&& !empty($data['is_upto'])
					&& !is_numeric($data['upto_amount'])
				) {
					header('Content-Type: application/json');
					echo json_encode(array(
						"status" => 400,
						"message" => "Upto amount must be a valid number"
					));
					return;
				}
			}

			if (!$this->db->insert('offers', $data)) {
				header('Content-Type: application/json');
				echo json_encode(array(
					"status" => 500,
					"message" => "Database error: Failed to save offer"
				));
				return;
			}

			header('Content-Type: application/json');
			echo json_encode($resultpost);
			return;
		} else {
			// Get dropdown data
			$page_data['uniform_types'] = $this->Uniform_model->getAllUniformTypes();
			$page_data['uniforms'] = $this->Uniform_model->getUniformsByVendor($this->current_vendor['id'], array(), 1000, 0); // Get all uniforms

			$page_data['title'] = 'Add New Offer';
			$page_data['current_vendor'] = $this->current_vendor;
			$page_data['vendor_domain'] = $this->current_vendor['domain'];
			$page_data['current_page'] = 'Add New Offer';
			$page_data['breadcrumb'] = array(
				array('label' => 'Offers', 'url' => base_url($this->current_vendor['domain'] . '/offers')),
				array('label' => 'Add', 'active' => true)
			);

			$data['title'] = 'Add New Offer';
			$data['current_vendor'] = $this->current_vendor;
			$data['vendor_domain'] = $this->current_vendor['domain'];

			// Load content view
			$data['content'] = $this->load->view('vendor/orders/add_offers', $page_data, TRUE);

			// Load main layout
			$this->load->view('vendor/layouts/index_template', $data);
		}
	}

	/**
	 * Get company/seller info from erp_clients (same source as shipping label)
	 *
	 * @return	array	Keys: name, address, pincode, pan, gstin, contact_number
	 */
	private function _get_invoice_company_from_erp_clients()
	{
		if (!$this->db->table_exists('erp_clients')) {
			return array();
		}
		$cols = array('name', 'address', 'pincode', 'pan', 'gstin');
		if ($this->db->field_exists('contact_number', 'erp_clients')) {
			$cols[] = 'contact_number';
		}
		if ($this->db->field_exists('shop_2_address', 'erp_clients')) {
			$cols[] = 'shop_2_address';
		}
		$row = $this->db->select(implode(', ', $cols))
			->from('erp_clients')
			->limit(1)
			->get()
			->row_array();
		return is_array($row) ? $row : array();
	}

	/**
	 * Generate next invoice number in format PREFIX/FY/NNN
	 * Sequence resets each Indian financial year (Apr–Mar).
	 *
	 * @param	string|null	$order_date
	 * @param	bool|string	$for_pos	true for POS series, or pass source string
	 * @return	string	Invoice number e.g. INV/26-27/001
	 */
	private function _generate_invoice_number($order_date = null, $for_pos = false)
	{
		$this->load->model('Vendor_site_settings_model');
		$vendor_id = !empty($this->current_vendor['id']) ? (int) $this->current_vendor['id'] : 0;
		$prefixes = $this->Vendor_site_settings_model->get_numbering_prefixes($vendor_id, $this->current_vendor);
		$is_pos = is_string($for_pos)
			? (strtolower($for_pos) === 'pos')
			: !empty($for_pos);
		$code = $is_pos ? $prefixes['pos_invoice_prefix'] : $prefixes['invoice_prefix'];
		$reset_month = isset($prefixes['invoice_reset_month']) ? (int) $prefixes['invoice_reset_month'] : 4;
		return $this->Vendor_site_settings_model->next_invoice_number($this->db, $code, $order_date, $reset_month);
	}

	/**
	 * Get logo as base64 for invoice (same way as shipping label - from erp_clients)
	 *
	 * @return	string	Base64 data URL or empty string
	 */
	private function _get_invoice_logo_base64()
	{
		$logo_rel = '';
		$vendor_domain = !empty($this->current_vendor['domain']) ? trim($this->current_vendor['domain']) : '';

		if ($this->db->table_exists('erp_clients')) {
			$logo_row = $this->db->select('logo, domain')->from('erp_clients')->limit(1)->get()->row();
			if (!empty($logo_row) && !empty($logo_row->logo)) {
				$logo_rel = ltrim($logo_row->logo, '/');
			}
			if (empty($vendor_domain) && !empty($logo_row) && !empty($logo_row->domain)) {
				$vendor_domain = trim($logo_row->domain);
			}
		}
		if (empty($logo_rel) && !empty($this->current_vendor['logo'])) {
			$logo_rel = ltrim($this->current_vendor['logo'], '/');
		}
		if (empty($logo_rel) && $this->db->table_exists('vendor_site_settings')) {
			$v_row = $this->db->select('logo_path')->from('vendor_site_settings')->limit(1)->get()->row();
			if (!empty($v_row) && !empty($v_row->logo_path)) {
				$logo_rel = ltrim($v_row->logo_path, '/');
			}
		}

		if (empty($logo_rel)) {
			return '';
		}

		// 1. Check local filesystem paths (relative to FCPATH)
		$local_paths = array(
			FCPATH . $logo_rel,
			dirname(FCPATH) . '/' . $logo_rel,
			dirname(FCPATH) . '/frontend/' . $logo_rel,
			dirname(FCPATH) . '/public_html/' . $logo_rel,
		);
		if (!empty($vendor_domain)) {
			$local_paths[] = dirname(FCPATH) . '/' . $vendor_domain . '/' . $logo_rel;
			$local_paths[] = dirname(FCPATH) . '/' . $vendor_domain . '-front/' . $logo_rel;
		}

		foreach ($local_paths as $p) {
			if (!empty($p) && is_file($p)) {
				$file_size = @filesize($p);
				if ($file_size > 0 && $file_size <= 500000) {
					$logo_data = @file_get_contents($p);
					if ($logo_data !== false && strlen($logo_data) > 0) {
						$image_info = @getimagesize($p);
						$mime_type = ($image_info !== false && isset($image_info['mime'])) ? $image_info['mime'] : 'image/png';
						return 'data:' . $mime_type . ';base64,' . base64_encode($logo_data);
					}
				}
			}
		}

		// 2. Fetch from live server HTTPS URL if local file is absent (e.g. separate vhost on live server)
		if (!empty($vendor_domain)) {
			$remote_urls = array(
				'https://' . rtrim($vendor_domain, '/') . '/' . $logo_rel,
			);

			foreach ($remote_urls as $url) {
				$img = false;
				if (function_exists('curl_init')) {
					$ch = curl_init($url);
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
					curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
					curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
					curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
					curl_setopt($ch, CURLOPT_TIMEOUT, 4);
					$res = curl_exec($ch);
					$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
					curl_close($ch);
					if ($code == 200 && $res !== false && strlen($res) > 0) {
						$img = $res;
					}
				}
				if ($img === false && ini_get('allow_url_fopen')) {
					$ctx = stream_context_create(array('ssl' => array('verify_peer' => false, 'verify_peer_name' => false)));
					$img = @file_get_contents($url, false, $ctx);
				}
				if ($img !== false && strlen($img) > 0) {
					// Cache locally on live server
					$target = FCPATH . $logo_rel;
					@mkdir(dirname($target), 0775, true);
					@file_put_contents($target, $img);

					$mime = 'image/png';
					if (substr($img, 0, 3) === "\xFF\xD8\xFF") {
						$mime = 'image/jpeg';
					}
					return 'data:' . $mime . ';base64,' . base64_encode($img);
				}
			}

			return 'https://' . rtrim($vendor_domain, '/') . '/' . $logo_rel;
		}

		return '';
	}

	/**
	 * Get order type label (Bookset, Individual, Uniform)
	 */
	private function _get_order_type_label($order_id, $order_row)
	{
		$type_order = isset($order_row['type_order']) ? strtolower($order_row['type_order']) : '';
		if (!empty($type_order))
			return ucfirst($type_order);
		$items = $this->db->select('order_type')->from('tbl_order_items')->where('order_id', $order_id)->get()->result();
		foreach ($items as $item) {
			if (isset($item->order_type)) {
				if ($item->order_type == 'bookset' || $item->order_type == 'package')
					return 'Bookset';
				if ($item->order_type == 'uniform')
					return 'Uniform';
			}
		}
		return 'Individual';
	}

	/**
	 * Get items array for invoice (as objects)
	 */
	private function _get_invoice_items_arr($order_id)
	{
		$items = $this->db->select('*')->from('tbl_order_items')->where('order_id', $order_id)->order_by('id', 'ASC')->get()->result();
		$cloth_product_ids = $this->_get_cloth_product_id_map($items);
		foreach ($items as $item) {
			$is_cloth_item = $this->_is_cloth_order_item($item, $cloth_product_ids);
			$is_uniform_item = isset($item->order_type) && $item->order_type === 'uniform';
			$is_variation_item = !$is_cloth_item && isset($item->is_variation) && (int) $item->is_variation === 1;

			if ($is_cloth_item) {
				$item->is_cloth = 1;
				$item->school_name = '';
			}

			if ($is_uniform_item || $is_cloth_item || $is_variation_item) {
				// Get size name
				$size_id = !empty($item->size_id) ? (int)$item->size_id : 0;
				if ($size_id > 0) {
					$size_query = $this->db->query("SELECT name FROM erp_sizes WHERE id = '" . $size_id . "' LIMIT 1");
					if ($size_query->num_rows() > 0) {
						$item->size_name = $size_query->row()->name;
					}
				}
			}

			if ($is_uniform_item || $is_variation_item) {
				// Get class name
				$class_id = !empty($item->class_id) ? (int)$item->class_id : 0;
				if ($class_id > 0) {
					$class_query = $this->db->query("SELECT class_name FROM classes WHERE id = '" . $class_id . "' LIMIT 1");
					if ($class_query->num_rows() > 0) {
						$item->class_name = $class_query->row()->class_name;
					}
				}
				// Get school name for uniform from erp_uniforms (never for cloth — shared numeric IDs)
				if ($is_uniform_item && empty($item->school_name) && !empty($item->product_id)) {
					$uni_school_q = $this->db->query("
						SELECT s.school_name 
						FROM erp_uniforms u 
						JOIN erp_schools s ON s.id = u.school_id 
						WHERE u.id = '" . (int)$item->product_id . "' 
						LIMIT 1
					");
					if ($uni_school_q->num_rows() > 0) {
						$item->school_name = $uni_school_q->row()->school_name;
					}
				}
			}
			// Get school name for any item with school_id (skip cloth products)
			if (!$is_cloth_item && empty($item->school_name)) {
				$school_id = !empty($item->school_id) ? (int)$item->school_id : 0;
				if ($school_id > 0) {
					$school_query = $this->db->query("SELECT school_name FROM erp_schools WHERE id = '" . $school_id . "' LIMIT 1");
					if ($school_query->num_rows() > 0) {
						$item->school_name = $school_query->row()->school_name;
					}
				}
			}

			// Bookset: resolve grade / class / board labels for invoice hierarchy
			$is_bookset_item = isset($item->order_type) && in_array(strtolower((string) $item->order_type), array('bookset', 'package'), true);
			if ($is_bookset_item) {
				$bookset_id = !empty($item->bookset_id) ? (int) $item->bookset_id : (!empty($item->product_id) ? (int) $item->product_id : 0);
				$bs_row = null;
				if ($bookset_id > 0 && $this->db->table_exists('erp_booksets')) {
					$bs_row = $this->db->select('grade_id, board_id, school_id')->from('erp_booksets')->where('id', $bookset_id)->limit(1)->get()->row_array();
				}

				if (empty($item->grade_name) && !empty($item->grade) && !is_numeric($item->grade)) {
					$item->grade_name = trim((string) $item->grade);
				}
				if (empty($item->grade_name)) {
					$grade_id = !empty($item->grade_id) ? (int) $item->grade_id : 0;
					if ($grade_id <= 0 && !empty($bs_row['grade_id'])) {
						$grade_id = (int) $bs_row['grade_id'];
					}
					if ($grade_id > 0 && $this->db->table_exists('erp_textbook_grades')) {
						$g = $this->db->select('name')->from('erp_textbook_grades')->where('id', $grade_id)->limit(1)->get()->row_array();
						if (!empty($g['name'])) {
							$item->grade_name = (string) $g['name'];
						}
					}
				}
				if (empty($item->class_name)) {
					if (!empty($item->grade) && !is_numeric($item->grade)) {
						$item->class_name = trim((string) $item->grade);
					} elseif (!empty($item->grade_name)) {
						$item->class_name = (string) $item->grade_name;
					}
				}
				if (empty($item->board_name)) {
					$board_id = !empty($item->board_id) ? (int) $item->board_id : 0;
					if ($board_id <= 0 && !empty($bs_row['board_id'])) {
						$board_id = (int) $bs_row['board_id'];
					}
					if ($board_id > 0 && $this->db->table_exists('erp_school_boards')) {
						$b = $this->db->select('board_name')->from('erp_school_boards')->where('id', $board_id)->limit(1)->get()->row_array();
						if (!empty($b['board_name'])) {
							$item->board_name = (string) $b['board_name'];
						}
					}
				}
			}
		}
		return $items;
	}

	/**
	 * Normalize a bookset snapshot/catalog row for invoice nesting.
	 */
	private function _normalize_invoice_bookset_product_row($row)
	{
		$r = is_object($row) ? $row : (object) $row;
		$pkg_id = isset($r->package_id) ? $r->package_id : 0;
		$name = '';
		if (!empty($r->product_name)) {
			$name = $r->product_name;
		} elseif (!empty($r->display_name)) {
			$name = $r->display_name;
		} elseif (!empty($r->package_name)) {
			$name = $r->package_name;
		}
		$qty = isset($r->quantity) ? (int) $r->quantity : 1;
		if ($qty <= 0) {
			$qty = 1;
		}
		$unit = isset($r->unit_price) ? (float) $r->unit_price : 0;
		$total = isset($r->total_price) ? (float) $r->total_price : 0;
		if ($total <= 0 && isset($r->discounted_mrp)) {
			$total = (float) $r->discounted_mrp * $qty;
		}
		if ($total <= 0 && $unit > 0) {
			$total = $unit * $qty;
		}
		return (object) array(
			'package_id' => $pkg_id,
			'package_name' => isset($r->package_name) ? $r->package_name : '',
			'product_name' => $name !== '' ? $name : 'Product',
			'quantity' => $qty,
			'unit_price' => $unit,
			'total_price' => $total,
			'hsn' => !empty($r->hsn) ? $r->hsn : '4901',
			'gst' => isset($r->gst) ? (float) $r->gst : (isset($r->product_gst) ? (float) $r->product_gst : 0),
		);
	}

	/**
	 * Grade/class labels from invoice items (for order_obj fallback).
	 */
	private function _get_invoice_bookset_meta_from_items($items_arr)
	{
		$meta = array('grade_name' => '', 'class_name' => '', 'school_name' => '');
		if (empty($items_arr)) {
			return $meta;
		}
		foreach ($items_arr as $item) {
			$ot = isset($item->order_type) ? strtolower((string) $item->order_type) : '';
			if (!in_array($ot, array('bookset', 'package', 'bookset_package'), true) && empty($item->bookset_id)) {
				continue;
			}
			if ($meta['school_name'] === '' && !empty($item->school_name)) {
				$meta['school_name'] = trim((string) $item->school_name);
			}
			if ($meta['grade_name'] === '' && !empty($item->grade_name)) {
				$meta['grade_name'] = trim((string) $item->grade_name);
			}
			if ($meta['class_name'] === '' && !empty($item->class_name)) {
				$meta['class_name'] = trim((string) $item->class_name);
			}
			if ($meta['grade_name'] !== '' || $meta['class_name'] !== '') {
				break;
			}
		}
		if ($meta['class_name'] === '' && $meta['grade_name'] !== '') {
			$meta['class_name'] = $meta['grade_name'];
		}
		return $meta;
	}

	/**
	 * Get bookset products for invoice.
	 * Prefer order snapshots, then catalog fallback (same order as order view).
	 */
	private function _get_invoice_unselected_bookset_info($order_id, $order_row, $items_arr)
	{
		$items = array();
		$seen = array();
		$dl_items = array();
		$dl_seen = array();
		if (!empty($items_arr) && is_array($items_arr)) {
			foreach ($items_arr as $it) {
				$raw_json = is_object($it) ? (isset($it->bookset_packages_json) ? $it->bookset_packages_json : '') : (isset($it['bookset_packages_json']) ? $it['bookset_packages_json'] : '');
				if (empty($raw_json)) continue;
				$decoded = is_string($raw_json) ? json_decode($raw_json, true) : (is_array($raw_json) ? $raw_json : null);
				if (!is_array($decoded) || empty($decoded['packages']) || !is_array($decoded['packages'])) continue;
				foreach ($decoded['packages'] as $pkg) {
					$pkg_name = !empty($pkg['package_name']) ? (string) $pkg['package_name'] : '';
					if (!empty($pkg['removed_products']) && is_array($pkg['removed_products'])) {
						foreach ($pkg['removed_products'] as $rm) {
							$rn = !empty($rm['display_name']) ? (string) $rm['display_name'] : (!empty($rm['product_name']) ? (string) $rm['product_name'] : '');
							if ($rn === '') continue;
							$key = strtolower(trim($rn . '|' . $pkg_name));
							if (isset($seen[$key])) continue;
							$seen[$key] = true;
							$items[] = array(
								'name' => $rn,
								'pkg' => $pkg_name,
							);
						}
					}
					if (!empty($pkg['deliver_later_products']) && is_array($pkg['deliver_later_products'])) {
						foreach ($pkg['deliver_later_products'] as $dl) {
							$dn = !empty($dl['display_name']) ? (string) $dl['display_name'] : (!empty($dl['product_name']) ? (string) $dl['product_name'] : '');
							if ($dn === '') continue;
							$dkey = strtolower(trim($dn . '|' . $pkg_name));
							if (isset($dl_seen[$dkey])) continue;
							$dl_seen[$dkey] = true;
							$dl_qty = isset($dl['quantity']) ? max(1, (int) $dl['quantity']) : 1;
							$dl_unit = isset($dl['unit_price']) ? (float) $dl['unit_price'] : 0.0;
							$dl_items[] = array(
								'name' => $dn,
								'pkg' => $pkg_name,
								'qty' => $dl_qty,
								'price' => $dl_unit * $dl_qty,
							);
						}
					}
				}
			}
		}

		$note = '';
		$dl_note = '';
		$note_sources = array();
		if (is_array($order_row)) {
			if (!empty($order_row['remark'])) {
				$note_sources[] = (string) $order_row['remark'];
			}
			if (!empty($order_row['payment_response'])) {
				$pr = json_decode((string) $order_row['payment_response'], true);
				if (is_array($pr) && !empty($pr['notes'])) {
					$note_sources[] = (string) $pr['notes'];
				}
			}
		}
		if ($order_id > 0 && $this->db->table_exists('erp_pos_activity_log')) {
			$this->db->select('meta_json')->from('erp_pos_activity_log')->group_start()->where('entity_id', (int) $order_id);
			if (!empty($order_row['order_unique_id'])) {
				$this->db->or_where('entity_label', (string) $order_row['order_unique_id']);
			}
			$logs = $this->db->group_end()->order_by('id', 'DESC')->limit(10)->get()->result_array();
			foreach ($logs as $lg) {
				if (!empty($lg['meta_json'])) {
					$pm = json_decode((string) $lg['meta_json'], true);
					if (is_array($pm) && !empty($pm['notes'])) {
						$note_sources[] = (string) $pm['notes'];
					}
				}
			}
		}
		foreach ($note_sources as $nsrc) {
			if ($note === '' && preg_match('/Unselected note:\s*([^|·\n]+)/i', $nsrc, $unm)) {
				$note = trim($unm[1]);
			}
			if ($dl_note === '' && preg_match('/Deliver later note:\s*([^|·\n]+)/i', $nsrc, $dlm)) {
				$dl_note = trim($dlm[1]);
			}
		}

		return array('items' => $items, 'note' => $note, 'deliver_later_items' => $dl_items, 'deliver_later_note' => $dl_note);
	}

	private function _get_invoice_bookset_products($order_id, $order_type_label)
	{
		if ($order_type_label != 'Bookset') {
			return array();
		}

		$order_id = (int) $order_id;
		$final_products = array();

		// 1) Ordered snapshot — actual products sold
		$snapshot = array();
		if ($this->db->table_exists('tbl_order_bookset_products')) {
			$snapshot = $this->db->from('tbl_order_bookset_products')
				->where('order_id', $order_id)
				->order_by('package_id', 'ASC')
				->order_by('id', 'ASC')
				->get()
				->result();
		}
		if (empty($snapshot) && $this->db->table_exists('erp_bookset_order_products')) {
			$snapshot = $this->db->from('erp_bookset_order_products')
				->where('order_id', $order_id)
				->order_by('id', 'ASC')
				->get()
				->result();
		}
		if (!empty($snapshot)) {
			foreach ($snapshot as $row) {
				$final_products[] = $this->_normalize_invoice_bookset_product_row($row);
			}
			return $final_products;
		}

		// 2) Catalog fallback from selected package IDs
		$items = $this->_get_invoice_items_arr($order_id);
		foreach ($items as $item) {
			$is_bookset = (isset($item->order_type) && ($item->order_type == 'bookset' || $item->order_type == 'package'));
			$package_ids_str = isset($item->package_id) ? $item->package_id : '';

			if ($is_bookset && !empty($package_ids_str)) {
				$package_ids = array_filter(array_map('trim', explode(',', $package_ids_str)));
				foreach ($package_ids as $pkg_id) {
					$package = $this->db->get_where('erp_bookset_packages', array('id' => $pkg_id))->row();
					if ($package) {
						$pkg_name = $package->package_name;
						$pkg_price = ($package->package_offer_price > 0) ? $package->package_offer_price : $package->package_price;
						$pkg_gst = $package->gst;
						$pkg_hsn = $package->hsn;

						$products = $this->db->get_where('erp_bookset_package_products', array('package_id' => $pkg_id, 'status' => 'active'))->result();
						if (!empty($products)) {
							foreach ($products as $p) {
								$final_products[] = $this->_normalize_invoice_bookset_product_row((object) array(
									'package_id' => $pkg_id,
									'package_name' => $pkg_name,
									'product_name' => $p->display_name,
									'quantity' => $p->quantity,
									'unit_price' => $p->discounted_mrp,
									'total_price' => (float) $p->discounted_mrp * max(1, (int) $p->quantity),
									'hsn' => $pkg_hsn,
									'gst' => $pkg_gst,
								));
							}
						} else {
							$final_products[] = $this->_normalize_invoice_bookset_product_row((object) array(
								'package_id' => $pkg_id,
								'package_name' => $pkg_name,
								'product_name' => $pkg_name,
								'quantity' => 1,
								'total_price' => $pkg_price,
								'hsn' => $pkg_hsn,
								'gst' => $pkg_gst,
							));
						}
					}
				}
			} else {
				$final_products[] = $this->_normalize_invoice_bookset_product_row((object) array(
					'package_id' => 0,
					'package_name' => '',
					'product_name' => isset($item->product_title) ? $item->product_title : '',
					'quantity' => isset($item->product_qty) ? $item->product_qty : 1,
					'total_price' => isset($item->total_price) ? $item->total_price : 0,
					'hsn' => isset($item->hsn) ? $item->hsn : '4901',
					'gst' => isset($item->product_gst) ? $item->product_gst : 0,
				));
			}
		}

		return $final_products;
	}

	/**
	 * Product IDs in erp_products with type=cloths for the given order lines.
	 *
	 * @param	array	$items
	 * @return	array<int,bool>
	 */
	private function _get_cloth_product_id_map($items)
	{
		$map = array();
		if (!$this->db->table_exists('erp_products') || empty($items)) {
			return $map;
		}
		$product_ids = array();
		foreach ($items as $item) {
			$pid = is_array($item)
				? (isset($item['product_id']) ? (int) $item['product_id'] : 0)
				: (isset($item->product_id) ? (int) $item->product_id : 0);
			if ($pid > 0) {
				$product_ids[$pid] = $pid;
			}
		}
		if (empty($product_ids)) {
			return $map;
		}
		$rows = $this->db->select('id')
			->from('erp_products')
			->where_in('id', array_values($product_ids))
			->where('type', 'cloths')
			->get()
			->result_array();
		foreach ($rows as $row) {
			$map[(int) $row['id']] = true;
		}
		return $map;
	}

	/**
	 * Whether an order line is a cloth product (order_type=cloth or erp_products.type=cloths).
	 *
	 * @param	object|array	$item
	 * @param	array<int,bool>	$cloth_product_ids
	 */
	private function _is_cloth_order_item($item, $cloth_product_ids = null)
	{
		$order_type = '';
		$product_id = 0;
		if (is_array($item)) {
			$order_type = isset($item['order_type']) ? strtolower((string) $item['order_type']) : '';
			$product_id = isset($item['product_id']) ? (int) $item['product_id'] : 0;
		} else {
			$order_type = isset($item->order_type) ? strtolower((string) $item->order_type) : '';
			$product_id = isset($item->product_id) ? (int) $item->product_id : 0;
		}
		if ($order_type === 'cloth' || $order_type === 'cloths') {
			return true;
		}
		if ($product_id > 0 && is_array($cloth_product_ids) && !empty($cloth_product_ids[$product_id])) {
			return true;
		}
		if ($product_id > 0 && $this->db->table_exists('erp_products')) {
			$row = $this->db->select('id')->from('erp_products')->where('id', $product_id)->where('type', 'cloths')->limit(1)->get()->row();
			if (!empty($row)) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Get school name for order
	 */
	private function _get_order_school_name($order_id, $order_row, $cloth_product_ids = null)
	{
		$items = $this->db->select('order_type, product_id, school_id')->from('tbl_order_items')->where('order_id', $order_id)->get()->result();
		if (empty($cloth_product_ids) && !empty($items)) {
			$cloth_product_ids = $this->_get_cloth_product_id_map($items);
		}
		if (!empty($items)) {
			$all_cloth = true;
			foreach ($items as $it) {
				if (!$this->_is_cloth_order_item($it, $cloth_product_ids)) {
					$all_cloth = false;
					break;
				}
			}
			if ($all_cloth) {
				return '';
			}
		}

		if (!empty($order_row['school_name']))
			return $order_row['school_name'];
		if (!$this->db->table_exists('erp_schools'))
			return '';
		
		$school_id = isset($order_row['school_id']) ? (int)$order_row['school_id'] : 0;
		if ($school_id > 0) {
			$sch = $this->db->select('school_name')->from('erp_schools')->where('id', $school_id)->limit(1)->get()->row();
			if (!empty($sch) && !empty($sch->school_name)) {
				return $sch->school_name;
			}
		}

		if (!empty($items)) {
			foreach ($items as $it) {
				if ($this->_is_cloth_order_item($it, $cloth_product_ids)) {
					continue;
				}
				$item_school_id = isset($it->school_id) ? (int) $it->school_id : 0;
				if ($item_school_id > 0) {
					$sch = $this->db->select('school_name')->from('erp_schools')->where('id', $item_school_id)->limit(1)->get()->row();
					if (!empty($sch) && !empty($sch->school_name)) {
						return $sch->school_name;
					}
				}
			}
		}

		return '';
	}

	/**
	 * Resolve school/branch delivery address for an order (bookset, uniform, deliver-at-school).
	 * Prefer tbl_order_items.school_id / branch_id; fall back to erp_uniforms via product_id.
	 *
	 * @param	int	$order_id
	 * @return	array	place_name, address, city, state, pincode — empty array if none
	 */
	private function _resolve_order_school_branch_address($order_id)
	{
		$order_id = (int) $order_id;
		if ($order_id <= 0 || !$this->db->table_exists('tbl_order_items')) {
			return array();
		}

		$items = $this->db->select('branch_id, school_id, product_id, order_type')
			->from('tbl_order_items')
			->where('order_id', $order_id)
			->order_by('id', 'ASC')
			->get()
			->result();

		$branch_id = 0;
		$school_id = 0;
		foreach ($items as $oi) {
			if ($branch_id <= 0 && !empty($oi->branch_id)) {
				$branch_id = (int) $oi->branch_id;
			}
			if ($school_id <= 0 && !empty($oi->school_id)) {
				$school_id = (int) $oi->school_id;
			}
			if ($branch_id > 0 && $school_id > 0) {
				break;
			}
		}

		// Uniform orders: school/branch often live on erp_uniforms, not order items
		if ($branch_id <= 0 && $school_id <= 0 && $this->db->table_exists('erp_uniforms')) {
			foreach ($items as $oi) {
				$product_id = isset($oi->product_id) ? (int) $oi->product_id : 0;
				if ($product_id <= 0) {
					continue;
				}
				$u = $this->db->select('school_id, branch_id')
					->from('erp_uniforms')
					->where('id', $product_id)
					->limit(1)
					->get()
					->row();
				if (!$u) {
					continue;
				}
				if ($branch_id <= 0 && !empty($u->branch_id)) {
					$branch_id = (int) $u->branch_id;
				}
				if ($school_id <= 0 && !empty($u->school_id)) {
					$school_id = (int) $u->school_id;
				}
				if ($branch_id > 0 || $school_id > 0) {
					break;
				}
			}
		}

		if ($branch_id > 0 && $this->db->table_exists('erp_school_branches')) {
			$br = $this->db->select('sb.branch_name, sb.address, sb.pincode, s.school_name, c.name as city_name, st.name as state_name')
				->from('erp_school_branches sb')
				->join('erp_schools s', 's.id = sb.school_id', 'left')
				->join('cities c', 'c.id = sb.city_id', 'left')
				->join('states st', 'st.id = sb.state_id', 'left')
				->where('sb.id', $branch_id)
				->limit(1)
				->get()
				->row_array();
			if (!empty($br)) {
				$place = trim((string) ($br['branch_name'] ?? ''));
				if (!empty($br['school_name'])) {
					$place = $place !== '' ? ($place . ' (' . $br['school_name'] . ')') : $br['school_name'];
				}
				return array(
					'place_name' => $place,
					'address' => isset($br['address']) ? trim((string) $br['address']) : '',
					'city' => isset($br['city_name']) ? $br['city_name'] : '',
					'state' => isset($br['state_name']) ? $br['state_name'] : '',
					'pincode' => isset($br['pincode']) ? $br['pincode'] : '',
				);
			}
		}

		if ($school_id > 0 && $this->db->table_exists('erp_schools')) {
			$sch = $this->db->select('s.school_name, s.address, s.pincode, c.name as city_name, st.name as state_name')
				->from('erp_schools s')
				->join('cities c', 'c.id = s.city_id', 'left')
				->join('states st', 'st.id = s.state_id', 'left')
				->where('s.id', $school_id)
				->limit(1)
				->get()
				->row_array();
			if (!empty($sch)) {
				return array(
					'place_name' => isset($sch['school_name']) ? $sch['school_name'] : '',
					'address' => isset($sch['address']) ? trim((string) $sch['address']) : '',
					'city' => isset($sch['city_name']) ? $sch['city_name'] : '',
					'state' => isset($sch['state_name']) ? $sch['state_name'] : '',
					'pincode' => isset($sch['pincode']) ? $sch['pincode'] : '',
				);
			}
		}

		return array();
	}

	/**
	 * Download invoice for an order
	 *
	 * @param	string	$order_no	Order unique ID
	 * @return	void
	 */
	/**
	 * Browser invoice print page (Site Settings invoice template).
	 * Uses vendor default/selected template (preset + page size + field toggles).
	 */
	public function print_receipt($order_no)
	{
		$order_data = $this->Order_model->get_order($order_no);
		if (!$order_data || empty($order_data)) {
			show_error('Order not found', 404);
			return;
		}

		$order = $order_data[0];
		$order_id = $order->id;

		$this->db->select('*');
		$this->db->from('tbl_order_details');
		$this->db->where('id', $order_id);
		$this->db->where('(payment_status="success" OR payment_status="cod" OR payment_status="payment_at_school" OR payment_status="payment_at_scho" OR payment_method="cod" OR payment_method="payment_at_school" OR payment_method="payment_at_scho")');
		$query = $this->db->get();
		if ($query->num_rows() == 0) {
			show_error('Invoice is available only for paid orders', 403);
			return;
		}
		$order_row = $query->row_array();

		$shipping = array();
		$this->db->select('*');
		$this->db->from('tbl_order_address');
		$this->db->where('order_id', $order_id);
		$this->db->limit(1);
		$address_query = $this->db->get();
		if ($address_query->num_rows() > 0) {
			$shipping = $address_query->row_array();
		}

		// Ensure vendor schema has bookset product snapshot table (for POS bookset receipts)
		try {
			$this->load->model('Pos_books_model');
			if (method_exists($this->Pos_books_model, 'ensureSchema')) {
				$this->Pos_books_model->ensureSchema();
			}
		} catch (Exception $e) {
			log_message('error', 'print_receipt ensureSchema: ' . $e->getMessage());
		}

		$items_arr = $this->_get_invoice_items_arr($order_id);
		if (empty($items_arr)) {
			$this->db->select('id,product_id,product_title,product_sku,product_qty,product_mrp,product_price,product_gst,total_gst_amt,total_price,discount_amt,hsn');
			$this->db->from('tbl_order_items');
			$this->db->where('order_id', $order_id);
			$items_arr = $this->db->get()->result_array();
		}

		$receipt_items = $this->_build_receipt_items($order_id, $items_arr);

		$cloth_map = $this->_get_cloth_product_id_map($items_arr);
		$school_name = $this->_get_order_school_name($order_id, $order_row, $cloth_map);

		$student_name = '';
		$grade_name = '';
		if ($this->db->table_exists('tbl_order_items')) {
			$cols = array();
			foreach (array('student_first_name', 'student_last_name', 'student_name', 'f_name', 's_name', 'grade_name', 'class_name', 'grade') as $c) {
				if ($this->db->field_exists($c, 'tbl_order_items')) {
					$cols[] = $c;
				}
			}
			if (!empty($cols)) {
				$si = $this->db->select(implode(',', $cols))
					->from('tbl_order_items')
					->where('order_id', $order_id)
					->limit(1)
					->get()
					->row_array();
				if (is_array($si)) {
					if (!empty($si['student_name'])) {
						$student_name = trim((string) $si['student_name']);
					} else {
						$student_name = trim(
							trim(isset($si['student_first_name']) ? $si['student_first_name'] : (isset($si['f_name']) ? $si['f_name'] : ''))
							. ' '
							. trim(isset($si['student_last_name']) ? $si['student_last_name'] : (isset($si['s_name']) ? $si['s_name'] : ''))
						);
					}
					if (!empty($si['grade_name'])) {
						$grade_name = $si['grade_name'];
					} elseif (!empty($si['class_name'])) {
						$grade_name = $si['class_name'];
					} elseif (!empty($si['grade'])) {
						$grade_name = $si['grade'];
					}
				}
			}
		}

		$company_row = $this->_get_invoice_company_from_erp_clients();
		$company = array(
			'name' => !empty($company_row['name']) ? $company_row['name'] : (!empty($this->current_vendor['name']) ? $this->current_vendor['name'] : '-'),
			'address' => !empty($company_row['address']) ? $company_row['address'] : (!empty($this->current_vendor['address']) ? $this->current_vendor['address'] : ''),
			'pincode' => !empty($company_row['pincode']) ? $company_row['pincode'] : '',
			'gstin' => !empty($company_row['gstin']) ? $company_row['gstin'] : (!empty($this->current_vendor['gstin']) ? $this->current_vendor['gstin'] : ''),
			'pan' => !empty($company_row['pan']) ? $company_row['pan'] : (!empty($this->current_vendor['pan']) ? $this->current_vendor['pan'] : ''),
			'phone' => isset($company_row['contact_number']) ? $company_row['contact_number'] : '',
			'logo_src' => $this->_get_invoice_logo_base64(),
		);

		$this->load->model('Vendor_site_settings_model');
		$vendor_id = !empty($this->current_vendor['id']) ? $this->current_vendor['id'] : 0;
		$template_id = $this->input->get('template_id');
		$template = $this->Vendor_site_settings_model->get_receipt_template($vendor_id, $template_id);

		$feature_slugs = array();
		$enabled = $this->getEnabledFeatures();
		if (is_array($enabled)) {
			foreach ($enabled as $ef) {
				if (!empty($ef['slug'])) {
					$feature_slugs[] = strtolower(trim((string) $ef['slug']));
				} elseif (!empty($ef['feature_slug'])) {
					$feature_slugs[] = strtolower(trim((string) $ef['feature_slug']));
				}
			}
		}
		$school_slugs = array('bookset', 'booksets', 'book-set', 'uniforms', 'uniform', 'shoes', 'shoe', 'schools', 'school');
		$has_school_ctx = empty($feature_slugs);
		if (!$has_school_ctx) {
			foreach ($school_slugs as $ss) {
				if (in_array($ss, $feature_slugs, true)) {
					$has_school_ctx = true;
					break;
				}
			}
		}

		$data = array(
			'template' => $template ? $template : array('page_size' => 'a4', 'preset_key' => 'classic', 'fields' => $this->Vendor_site_settings_model->default_receipt_fields()),
			'is_preview' => false,
			'auto_print' => ($this->input->get('autoprint') === '1'),
			'feature_ctx' => array(
				'school' => $has_school_ctx,
				'student' => $has_school_ctx,
			),
			'company' => $company,
			'order' => array(
				'order_unique_id' => $order->order_unique_id,
				'order_date' => date('d M Y · h:i A', strtotime($order_row['order_date'])),
				'invoice_no' => !empty($order_row['invoice_no']) ? $order_row['invoice_no'] : '',
				'user_name' => isset($order_row['user_name']) ? $order_row['user_name'] : '',
				'user_phone' => isset($order_row['user_phone']) ? $order_row['user_phone'] : '',
				'user_email' => isset($order_row['user_email']) ? $order_row['user_email'] : '',
				'payment_method' => isset($order_row['payment_method']) ? $order_row['payment_method'] : '',
				'payment_status' => isset($order_row['payment_status']) ? $order_row['payment_status'] : '',
				'is_refund' => !empty($order_row['is_refund']) ? 1 : 0,
				'payment_status' => isset($order_row['payment_status']) ? $order_row['payment_status'] : '',
				'school_name' => $school_name,
				'student_name' => $student_name,
				'grade_name' => $grade_name,
				'payable_amt' => isset($order_row['payable_amt']) ? $order_row['payable_amt'] : 0,
				'discount_amt' => isset($order_row['discount_amt']) ? $order_row['discount_amt'] : 0,
				'delivery_charge' => isset($order_row['delivery_charge']) ? $order_row['delivery_charge'] : 0,
				'currency_code' => !empty($order_row['currency_code']) ? $order_row['currency_code'] : '₹',
			),
			'items' => $receipt_items,
			'shipping' => $shipping,
			'footer_note' => 'Thank you for your order.',
		);

		$this->load->view('vendor/orders/print_receipt', $data);
	}

	/**
	 * Build receipt line items. Bookset packages expand into individual products
	 * (same source as order view) with package header rows.
	 *
	 * @param	int	$order_id
	 * @param	array	$items_arr
	 * @return	array
	 */
	private function _build_receipt_items($order_id, $items_arr)
	{
		$order_id = (int) $order_id;
		$lines = array();
		$sanitize = function ($name) {
			$name = trim((string) $name);
			$name = preg_replace('/\s*\((with|without)\s+products\)\s*/iu', ' ', $name);
			$name = preg_replace('/\s+/u', ' ', $name);
			return trim($name);
		};

		// Snapshot products for this order (preferred)
		$by_item = array();
		$by_package = array();
		$product_rows = array();
		if ($this->db->table_exists('tbl_order_bookset_products')) {
			$product_rows = $this->db->from('tbl_order_bookset_products')
				->where('order_id', $order_id)
				->order_by('package_id', 'ASC')
				->order_by('id', 'ASC')
				->get()
				->result_array();
		}
		if (empty($product_rows) && $this->db->table_exists('erp_bookset_order_products')) {
			$product_rows = $this->db->from('erp_bookset_order_products')
				->where('order_id', $order_id)
				->order_by('id', 'ASC')
				->get()
				->result_array();
		}
		foreach ($product_rows as $pr) {
			$oid = isset($pr['order_item_id']) ? (int) $pr['order_item_id'] : 0;
			$pid = isset($pr['package_id']) ? (int) $pr['package_id'] : 0;
			$key = $oid > 0 ? ('item:' . $oid) : ('pkg:' . $pid);
			if (!isset($by_item[$key])) {
				$by_item[$key] = array();
			}
			$by_item[$key][] = $pr;
			if ($pid > 0) {
				if (!isset($by_package[$pid])) {
					$by_package[$pid] = array();
				}
				$by_package[$pid][] = $pr;
			}
		}

		$used_keys = array();
		foreach ($items_arr as $it) {
			if (is_object($it)) {
				$it = (array) $it;
			}
			if (!is_array($it)) {
				continue;
			}
			$order_type = isset($it['order_type']) ? strtolower(trim((string) $it['order_type'])) : '';
			$item_id = isset($it['id']) ? (int) $it['id'] : 0;
			$package_id = 0;
			if (!empty($it['package_id'])) {
				$pkg_raw = (string) $it['package_id'];
				if (strpos($pkg_raw, ',') !== false) {
					$parts = array_filter(array_map('intval', explode(',', $pkg_raw)));
					$package_id = !empty($parts) ? (int) reset($parts) : 0;
				} else {
					$package_id = (int) $pkg_raw;
				}
			}
			$is_bookset = in_array($order_type, array('bookset', 'package', 'bookset_package'), true)
				|| (!empty($it['bookset_id']) && $order_type !== 'product');

			$comps = array();
			$key = $item_id > 0 ? ('item:' . $item_id) : '';
			if ($key !== '' && !empty($by_item[$key])) {
				$comps = $by_item[$key];
				$used_keys[$key] = true;
			} elseif ($package_id > 0 && !empty($by_package[$package_id])) {
				$comps = $by_package[$package_id];
				$used_keys['pkg:' . $package_id] = true;
			}

			// Fallback: bookset_packages_json on the order item
			if (empty($comps) && !empty($it['bookset_packages_json'])) {
				$json = json_decode($it['bookset_packages_json'], true);
				if (is_array($json) && !empty($json['packages']) && is_array($json['packages'])) {
					foreach ($json['packages'] as $pkg) {
						$pname = isset($pkg['package_name']) ? $pkg['package_name'] : '';
						$ppid = isset($pkg['package_id']) ? (int) $pkg['package_id'] : 0;
						$products = !empty($pkg['products']) && is_array($pkg['products']) ? $pkg['products'] : array();
						foreach ($products as $p) {
							$comps[] = array(
								'package_id' => $ppid,
								'package_name' => $pname,
								'product_name' => isset($p['product_name']) ? $p['product_name'] : (isset($p['display_name']) ? $p['display_name'] : 'Product'),
								'quantity' => isset($p['quantity']) ? $p['quantity'] : 1,
								'unit_price' => isset($p['unit_price']) ? $p['unit_price'] : (isset($p['total_price']) ? $p['total_price'] : 0),
								'total_price' => isset($p['total_price']) ? $p['total_price'] : 0,
								'gst' => isset($pkg['gst']) ? $pkg['gst'] : 0,
								'hsn' => isset($pkg['hsn']) ? $pkg['hsn'] : '',
							);
						}
					}
				}
			}

			if ($is_bookset && !empty($comps)) {
				$pkg_name = '';
				foreach ($comps as $c) {
					if (!empty($c['package_name'])) {
						$pkg_name = $c['package_name'];
						break;
					}
				}
				if ($pkg_name === '' && !empty($it['product_title'])) {
					$title = $sanitize($it['product_title']);
					if (strpos($title, '—') !== false) {
						$bits = explode('—', $title, 2);
						$pkg_name = trim($bits[1]);
					} else {
						$pkg_name = $title;
					}
				}
				$pkg_total = isset($it['total_price']) ? (float) $it['total_price'] : 0;
				$pkg_qty = isset($it['product_qty']) ? $it['product_qty'] : 1;
				$pkg_gst = isset($it['total_gst_amt']) ? (float) $it['total_gst_amt'] : 0;
				$pkg_price = isset($it['product_price']) ? (float) $it['product_price'] : 0;
				$lines[] = array(
					'row_type' => 'package',
					'product_title' => $sanitize($pkg_name !== '' ? $pkg_name : 'Package'),
					'product_qty' => $pkg_qty,
					'product_price' => $pkg_price,
					'total_price' => $pkg_total,
					'total_gst_amt' => $pkg_gst,
					'hsn' => isset($it['hsn']) ? $it['hsn'] : '',
				);
				foreach ($comps as $c) {
					$cname = isset($c['product_name']) ? $c['product_name'] : (isset($c['display_name']) ? $c['display_name'] : 'Product');
					$cqty = isset($c['quantity']) ? $c['quantity'] : 1;
					$cunit = isset($c['unit_price']) ? (float) $c['unit_price'] : 0;
					$ctotal = isset($c['total_price']) ? (float) $c['total_price'] : ($cunit * (float) $cqty);
					$lines[] = array(
						'row_type' => 'product',
						'product_title' => $sanitize($cname),
						'product_qty' => $cqty,
						'product_price' => $cunit,
						'total_price' => $ctotal,
						'total_gst_amt' => isset($c['total_gst_amt']) ? $c['total_gst_amt'] : (isset($c['gst_amount']) ? $c['gst_amount'] : 0),
						'hsn' => isset($c['hsn']) ? $c['hsn'] : '',
					);
				}
				continue;
			}

			// Regular / non-expanded line
			$lines[] = array(
				'row_type' => 'line',
				'product_title' => $sanitize(isset($it['product_title']) ? $it['product_title'] : (isset($it['title']) ? $it['title'] : 'Item')),
				'product_qty' => isset($it['product_qty']) ? $it['product_qty'] : (isset($it['qty']) ? $it['qty'] : 1),
				'product_price' => isset($it['product_price']) ? $it['product_price'] : (isset($it['price']) ? $it['price'] : 0),
				'total_price' => isset($it['total_price']) ? $it['total_price'] : 0,
				'total_gst_amt' => isset($it['total_gst_amt']) ? $it['total_gst_amt'] : 0,
				'hsn' => isset($it['hsn']) ? $it['hsn'] : '',
				'order_type' => $order_type,
			);
		}

		// Orphan snapshot products not tied to remaining items
		foreach ($by_item as $key => $comps) {
			if (!empty($used_keys[$key]) || empty($comps)) {
				continue;
			}
			$pkg_name = !empty($comps[0]['package_name']) ? $comps[0]['package_name'] : 'Package';
			$lines[] = array(
				'row_type' => 'package',
				'product_title' => $sanitize($pkg_name),
				'product_qty' => 1,
				'product_price' => isset($comps[0]['package_price']) ? $comps[0]['package_price'] : 0,
				'total_price' => isset($comps[0]['package_price']) ? $comps[0]['package_price'] : 0,
				'total_gst_amt' => 0,
				'hsn' => '',
			);
			foreach ($comps as $c) {
				$cname = isset($c['product_name']) ? $c['product_name'] : 'Product';
				$cqty = isset($c['quantity']) ? $c['quantity'] : 1;
				$cunit = isset($c['unit_price']) ? (float) $c['unit_price'] : 0;
				$ctotal = isset($c['total_price']) ? (float) $c['total_price'] : ($cunit * (float) $cqty);
				$lines[] = array(
					'row_type' => 'product',
					'product_title' => $sanitize($cname),
					'product_qty' => $cqty,
					'product_price' => $cunit,
					'total_price' => $ctotal,
					'total_gst_amt' => 0,
					'hsn' => '',
				);
			}
		}

		return !empty($lines) ? $lines : $items_arr;
	}

	public function download_delivery_challan()
	{
		$raw_ids = trim((string) $this->input->get('order_ids'));
		$ids = array_values(array_unique(array_filter(array_map('intval', explode(',', $raw_ids)))));
		if (empty($ids)) {
			show_error('No orders selected for Delivery Challan.', 400);
			return;
		}

		$this->db->select('d.id, d.order_unique_id, d.user_name, d.user_phone, a.name AS addr_name, a.phone AS addr_phone, a.address, a.address_line_2, a.landmark, a.city, a.state, a.pincode')
			->from('tbl_order_details d')
			->join('tbl_order_address a', 'a.order_id = d.id', 'left')
			->where_in('d.id', $ids)
			->order_by('d.id', 'ASC');
		$rows = $this->db->get()->result_array();

		$orders_out = array();
		$seen = array();
		foreach ($rows as $r) {
			$oid = (int) $r['id'];
			if (isset($seen[$oid])) continue;
			$seen[$oid] = true;
			$addr_parts = array_filter(array(
				trim((string) ($r['address'] ?? '')),
				trim((string) ($r['address_line_2'] ?? '')),
				trim((string) ($r['landmark'] ?? '')),
				trim((string) ($r['city'] ?? '')),
				trim((string) ($r['state'] ?? '')),
			));
			$orders_out[] = array(
				'order_unique_id' => !empty($r['order_unique_id']) ? (string) $r['order_unique_id'] : ('#' . $oid),
				'customer_name' => !empty($r['addr_name']) ? (string) $r['addr_name'] : (!empty($r['user_name']) ? (string) $r['user_name'] : '-'),
				'customer_phone' => !empty($r['addr_phone']) ? (string) $r['addr_phone'] : (!empty($r['user_phone']) ? (string) $r['user_phone'] : '-'),
				'address' => !empty($addr_parts) ? implode(', ', $addr_parts) : '-',
				'pincode' => !empty($r['pincode']) ? trim((string) $r['pincode']) : '-',
			);
		}

		$company = $this->_get_invoice_company_from_erp_clients();
		$company_address = !empty($company['address']) ? $company['address'] : (!empty($this->current_vendor['address']) ? $this->current_vendor['address'] : '');
		if (!empty($company['pincode'])) {
			$company_address = trim($company_address . ', ' . $company['pincode']);
		}

		$view_data = array(
			'logo_src' => $this->_get_invoice_logo_base64(),
			'company_name' => !empty($company['name']) ? $company['name'] : (!empty($this->current_vendor['name']) ? $this->current_vendor['name'] : '-'),
			'company_address' => $company_address,
			'company_phone' => isset($company['contact_number']) ? $company['contact_number'] : '',
			'company_gstin' => !empty($company['gstin']) ? $company['gstin'] : (!empty($this->current_vendor['gstin']) ? $this->current_vendor['gstin'] : '-'),
			'challan_no' => 'DC-' . date('Ymd-His'),
			'challan_date' => date('d M Y, h:i A'),
			'generated_by' => $this->session->userdata('vendor_name') ?: (!empty($this->current_vendor['name']) ? $this->current_vendor['name'] : 'Admin'),
			'orders' => $orders_out,
		);

		@ini_set('memory_limit', '256M');
		$this->load->library('pdf');
		error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

		$html_content = $this->load->view('invoice/delivery_challan', $view_data, TRUE);
		$this->pdf->set_paper('A4', 'portrait');
		$this->pdf->set_option('isHtml5ParserEnabled', TRUE);
		$this->pdf->set_option('isRemoteEnabled', TRUE);
		$this->pdf->load_html($html_content);
		$this->pdf->render();
		$pdfname = 'delivery_challan_' . date('Ymd_His') . '.pdf';
		$this->pdf->stream($pdfname, array('Attachment' => 1));
		exit();
	}

	public function download_invoice($order_no)
	{
		// Get order details
		$order_data = $this->Order_model->get_order($order_no);

		if (!$order_data || empty($order_data)) {
			show_error('Order not found', 404);
			return;
		}

		$order = $order_data[0];
		$order_id = $order->id;

		// Always regenerate so template/logic updates apply (remove stale cached PDF if present)
		if (!empty($order->invoice_url)) {
			$cached_path = $order->invoice_url;
			if (strpos($cached_path, FCPATH) !== 0) {
				$cached_path = FCPATH . ltrim($cached_path, '/');
			}
			if (is_file($cached_path)) {
				@unlink($cached_path);
			}
		}

		// Generate invoice on the fly - get order details from tbl_order_details
		$this->db->select('*');
		$this->db->from('tbl_order_details');
		$this->db->where('id', $order_id);
		$this->db->where('(payment_status="success" OR payment_status="cod" OR payment_status="payment_at_school" OR payment_status="payment_at_scho" OR payment_method="cod" OR payment_method="payment_at_school" OR payment_method="payment_at_scho")');
		$query = $this->db->get();

		if ($query->num_rows() == 0) {
			show_error('Order details not found', 404);
			return;
		}

		$order_row = $query->row_array();

		// Get order address (by order_id - tbl_order_address stores shipping for each order)
		$shipping = array();
		$this->db->select('*');
		$this->db->from('tbl_order_address');
		$this->db->where('order_id', $order_id);
		$this->db->limit(1);
		$address_query = $this->db->get();
		if ($address_query->num_rows() > 0) {
			$shipping = $address_query->row_array();
		}

		// Deliver-at-school / empty address: resolve school or branch from order items
		// (booksets store school_id on tbl_order_items; uniforms may use erp_uniforms)
		$is_deliver_at_school = (
			(isset($order_row['is_deliver_at_school']) && (int) $order_row['is_deliver_at_school'] === 1)
			|| (isset($order->is_deliver_at_school) && (int) $order->is_deliver_at_school === 1)
		);
		$shipping_addr_empty = empty($shipping['address']) && empty($shipping['city']) && empty($shipping['state']) && empty($shipping['pincode']);
		if ($is_deliver_at_school || $shipping_addr_empty) {
			$sch = $this->_resolve_order_school_branch_address($order_id);
			if (!empty($sch)) {
				$place_name = !empty($sch['place_name']) ? $sch['place_name'] : '';
				$shipping['name'] = trim((string) $order->user_name) . (!empty($place_name) ? ' (' . $place_name . ')' : '');
				$shipping['address'] = !empty($sch['address']) ? $sch['address'] : '';
				if (!empty($place_name) && (empty($shipping['address']) || stripos($shipping['address'], $place_name) === false)) {
					$shipping['address'] = trim($place_name . (!empty($shipping['address']) ? ', ' . $shipping['address'] : ''));
				}
				$shipping['city'] = !empty($sch['city']) ? $sch['city'] : '';
				$shipping['state'] = !empty($sch['state']) ? $sch['state'] : '';
				$shipping['pincode'] = !empty($sch['pincode']) ? $sch['pincode'] : '';
				$shipping['country'] = 'India';
				if (empty($shipping['mobile_no']) && !empty($order->user_phone)) {
					$shipping['mobile_no'] = $order->user_phone;
				}
				if (empty($shipping['email']) && !empty($order->user_email)) {
					$shipping['email'] = $order->user_email;
				}
			}
		}

		// Get order items
		$this->db->select('id,product_id,product_title,product_sku,product_qty,variation_name,product_mrp,product_price,product_gst,total_gst_amt,total_price,discount_amt,hsn,excl_price,excl_price_total');
		$this->db->from('tbl_order_items');
		$this->db->where('order_id', $order_id);
		$items_query = $this->db->get();
		$products = $items_query->result_array();

		// Calculate totals
		$gst_total = 0;
		$total_product_discount = 0;
		foreach ($products as $product) {
			$gst_total += isset($product['total_gst_amt']) ? $product['total_gst_amt'] : 0;
			$total_product_discount += isset($product['discount_amt']) ? $product['discount_amt'] : 0;
		}

		// Format order details for invoice view
		$order_details = array(
			'id' => $order_row['id'],
			'order_unique_id' => $order_row['order_unique_id'],
			'user_name' => $order_row['user_name'],
			'user_email' => $order_row['user_email'],
			'user_phone' => $order_row['user_phone'],
			'order_date' => date("d M Y | h:i A", strtotime($order_row['order_date'])),
			'invoice_date' => !empty($order_row['invoice_date']) ? date("d M Y", strtotime($order_row['invoice_date'])) : date("d M Y"),
			'invoice_no' => !empty($order_row['invoice_no']) ? $order_row['invoice_no'] : '',
			'payable_amt' => $order_row['payable_amt'],
			'discount_amt' => $order_row['discount_amt'],
			'delivery_charge' => isset($order_row['delivery_charge']) ? $order_row['delivery_charge'] : 0,
			'payment_method' => $order_row['payment_method'],
			'currency' => isset($order_row['currency']) ? $order_row['currency'] : 'INR',
			'currency_code' => isset($order_row['currency_code']) ? $order_row['currency_code'] : '₹',
			'shipping' => $shipping,
			'products' => $products,
			'gst_total' => $gst_total,
			'total_product_discount' => $total_product_discount,
			'freight_charges' => isset($order_row['freight_charges']) ? $order_row['freight_charges'] : 0,
			'freight_gst' => isset($order_row['freight_gst']) ? $order_row['freight_gst'] : 0,
			'freight_charges_excl' => isset($order_row['freight_charges_excl']) ? $order_row['freight_charges_excl'] : 0,
			'freight_gst_per' => isset($order_row['freight_gst_per']) ? $order_row['freight_gst_per'] : 0,
		);

		// Generate invoice number if not exists (format: INV/26-27/001, FY reset)
		if (empty($order_details['invoice_no'])) {
			$src = isset($order_row['source']) ? $order_row['source'] : 'web';
			$invoice_no = $this->_generate_invoice_number($order_row['order_date'], $src);
			$invoice_date = !empty($order_row['invoice_date']) ? $order_row['invoice_date'] : $order_row['order_date'];
			$this->db->where('id', $order_id);
			$this->db->update('tbl_order_details', array('invoice_no' => $invoice_no, 'invoice_date' => $invoice_date));
			$order_details['invoice_no'] = $invoice_no;
			$order_details['invoice_date'] = date("d M Y", strtotime($invoice_date));
		}

		// Increase memory for PDF generation (dompdf can exhaust default limit with images)
		@ini_set('memory_limit', '256M');

		// Load helpers for invoice (price_format_decimal, rupees_word)
		$this->load->helper('common');

		// Load PDF library
		$this->load->library('pdf');

		// Suppress deprecation warnings from dompdf HTML5 parser
		error_reporting(E_ALL & ~E_DEPRECATED);

		// Vendor/company info from erp_clients (same as shipping label: logo + company details)
		$order_details['logo_src'] = $this->_get_invoice_logo_base64();
		$company = $this->_get_invoice_company_from_erp_clients();
		$order_details['company_name'] = !empty($company['name']) ? $company['name'] : (!empty($this->current_vendor['name']) ? $this->current_vendor['name'] : '-');
		$order_details['company_address'] = !empty($company['address']) ? $company['address'] : (!empty($this->current_vendor['address']) ? $this->current_vendor['address'] : '');
		if (!empty($company['pincode'])) {
			$order_details['company_address'] = trim($order_details['company_address'] . ', ' . $company['pincode']);
		}
		$order_details['company_gstin'] = !empty($company['gstin']) ? $company['gstin'] : (!empty($this->current_vendor['gstin']) ? $this->current_vendor['gstin'] : '-');
		$order_details['company_pan'] = !empty($company['pan']) ? $company['pan'] : (!empty($this->current_vendor['pan']) ? $this->current_vendor['pan'] : '-');
		$order_details['company_phone'] = isset($company['contact_number']) ? $company['contact_number'] : '';
		$order_details['shop_2_address'] = isset($company['shop_2_address']) ? trim($company['shop_2_address']) : '';

		// Fetch order_type, items_arr, bookset_products for product display (like shipping label)
		$order_details['order_type_label'] = $this->_get_order_type_label($order_id, $order_row);
		$order_details['items_arr'] = $this->_get_invoice_items_arr($order_id);
		$order_details['cloth_product_ids'] = $this->_get_cloth_product_id_map($order_details['items_arr']);
		$order_details['bookset_products'] = $this->_get_invoice_bookset_products($order_id, $order_details['order_type_label']);
		$unselected_info = $this->_get_invoice_unselected_bookset_info($order_id, $order_row, $order_details['items_arr']);
		$order_details['unselected_bookset_items'] = $unselected_info['items'];
		$order_details['unselected_bookset_note'] = $unselected_info['note'];
		$order_details['deliver_later_bookset_items'] = $unselected_info['deliver_later_items'];
		$order_details['deliver_later_bookset_note'] = $unselected_info['deliver_later_note'];
		$bs_meta = $this->_get_invoice_bookset_meta_from_items($order_details['items_arr']);
		$order_school = $this->_get_order_school_name($order_id, $order_row, $order_details['cloth_product_ids']);
		if ($order_school === '' && !empty($bs_meta['school_name'])) {
			$order_school = $bs_meta['school_name'];
		}
		$order_details['order_obj'] = (object) array_merge($order_row, array(
			'order_unique_id' => $order->order_unique_id,
			'invoice_no' => $order_details['invoice_no'],
			'school_name' => $order_school,
			'grade_name' => $bs_meta['grade_name'],
			'class_name' => $bs_meta['class_name'],
		));
		$order_details['source'] = isset($order_row['source']) ? $order_row['source'] : (isset($order->source) ? $order->source : '');
		$order_details['student_details'] = $this->_get_order_student_details($order_id);

		// Template flags: delivery slip + paper size (Tax Invoice / Delivery Note / 80mm Thermal)
		$order_details['show_delivery_slip'] = 0;
		$order_details['page_size'] = 'a4';
		try {
			$this->load->model('Vendor_site_settings_model');
			$vendor_id = !empty($this->current_vendor['id']) ? (int) $this->current_vendor['id'] : 0;
			$tpl_id = trim((string) $this->input->get('template'));
			$tpl = $this->Vendor_site_settings_model->get_receipt_template($vendor_id, $tpl_id !== '' ? $tpl_id : null);
			$pk = !empty($tpl['preset_key']) ? strtolower((string) $tpl['preset_key']) : (!empty($tpl['id']) ? strtolower((string) $tpl['id']) : '');
			if (
				$pk === 'classic_delivery_note'
				|| $pk === 'classic_delivery_note_80mm'
				|| $pk === 'delivery_note'
				|| (!empty($tpl['id']) && in_array($tpl['id'], array('classic_delivery_note', 'classic_delivery_note_80mm'), true))
			) {
				$order_details['show_delivery_slip'] = 1;
			}
			if (!empty($tpl['page_size'])) {
				$order_details['page_size'] = strtolower(trim((string) $tpl['page_size']));
			}
		} catch (Exception $e) {
			// keep defaults
		}

		// Prepare data for invoice view
		$page_data['data'] = $order_details;

		// Default: PDF download. Append ?html=1 to preview HTML in browser.
		$force_html = ((string) $this->input->get('html') === '1');
		if ($force_html) {
			$page_data['data']['html_preview'] = 1;
		}

		// Prefer application invoice (- / kirtibook design)
		$invoice_view_path = APPPATH . 'views/invoice/invoice_bill.php';
		if (file_exists($invoice_view_path)) {
			$html_content = $this->load->view('invoice/invoice_bill', $page_data, TRUE);
		} else {
			// Fallback: book_erp_frontend template
			$frontend_view_path = FCPATH . 'book_erp_frontend/application/views/invoice/invoice_bill.php';
			if (file_exists($frontend_view_path)) {
				ob_start();
				extract($page_data);
				include($frontend_view_path);
				$html_content = ob_get_clean();
			} else {
				show_error('Invoice template not found', 500);
				return;
			}
		}

		$is_print_mode = ($this->input->get('print') === '1' || $this->input->get('print') === 'true');
		if ($force_html || $is_print_mode) {
			if ($is_print_mode) {
				$print_script = '<script>window.addEventListener("load", function(){ setTimeout(function(){ window.print(); }, 250); });</script>';
				if (stripos($html_content, '</body>') !== false) {
					$html_content = str_ireplace('</body>', $print_script . '</body>', $html_content);
				} else {
					$html_content .= $print_script;
				}
			}
			$this->output
				->set_content_type('text/html', 'utf-8')
				->set_output($html_content);
			return;
		}

		// Setup target directory and filename for saving generated invoice
		$invoice_dir = FCPATH . 'uploads/app_invoices/';
		if (!is_dir($invoice_dir)) {
			@mkdir($invoice_dir, 0775, TRUE);
		}
		$pdfname = 'invoice_' . $order->order_unique_id . '.pdf';
		$file_path = $invoice_dir . $pdfname;
		$relative_path = 'uploads/app_invoices/' . $pdfname;

		// Paper size from Site Settings → Invoice Template (Tax Invoice)
		$invoice_paper = $this->_invoice_template_paper_size();

		// Generate PDF
		$this->_apply_invoice_pdf_paper($this->pdf, $invoice_paper);

		// Suppress deprecation warnings during PDF generation
		$old_error_reporting = error_reporting();
		error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

		try {
			$this->pdf->set_option('isHtml5ParserEnabled', TRUE);
			$this->pdf->set_option('isRemoteEnabled', TRUE);
			$this->pdf->load_html($html_content);
			$this->pdf->render();
			$pdf_output = $this->pdf->output();

			if (is_dir($invoice_dir)) {
				file_put_contents($file_path, $pdf_output);
				$this->db->where('id', $order_id)->update('tbl_order_details', array('invoice_url' => $relative_path));
			}

			// Stream PDF for download
			$this->pdf->stream($pdfname, array("Attachment" => 1));
			exit();
		} catch (Exception $e) {
			// If HTML5 parser fails, try without it
			error_reporting($old_error_reporting);
			$this->pdf = new Pdf(); // Reinitialize PDF object
			$this->_apply_invoice_pdf_paper($this->pdf, $invoice_paper);
			$this->pdf->set_option('isHtml5ParserEnabled', FALSE);
			$this->pdf->load_html($html_content);
			$this->pdf->render();
			$pdf_output = $this->pdf->output();

			if (is_dir($invoice_dir)) {
				file_put_contents($file_path, $pdf_output);
				$this->db->where('id', $order_id)->update('tbl_order_details', array('invoice_url' => $relative_path));
			}

			// Stream PDF for download
			$this->pdf->stream($pdfname, array("Attachment" => 1));
			exit();
		}

		// Restore original error reporting
		error_reporting($old_error_reporting);
	}

	/**
	 * Page size from Site Settings Invoice Template (Tax Invoice).
	 *
	 * @return	string	a4|a5|80mm|58mm
	 */
	private function _invoice_template_paper_size()
	{
		$allowed = array('a4', 'a5', '80mm', '58mm');
		try {
			$this->load->model('Vendor_site_settings_model');
			$vendor_id = !empty($this->current_vendor['id']) ? (int) $this->current_vendor['id'] : 0;
			if ($vendor_id > 0) {
				$tpl_id = trim((string) $this->input->get('template'));
				$tpl = $this->Vendor_site_settings_model->get_receipt_template($vendor_id, $tpl_id !== '' ? $tpl_id : null);
				if (!empty($tpl['page_size']) && in_array($tpl['page_size'], $allowed, true)) {
					return $tpl['page_size'];
				}
			}
		} catch (Exception $e) {
			log_message('error', '_invoice_template_paper_size: ' . $e->getMessage());
		}
		return 'a4';
	}

	/**
	 * Apply Dompdf paper size for Tax Invoice downloads.
	 *
	 * @param	object	$pdf
	 * @param	string	$page_size
	 * @return	void
	 */
	private function _apply_invoice_pdf_paper($pdf, $page_size)
	{
		$page_size = strtolower(trim((string) $page_size));
		if ($page_size === 'a5') {
			$pdf->set_paper('A5', 'portrait');
			return;
		}
		if ($page_size === '80mm' || $page_size === '58mm') {
			// Dompdf uses points (1 inch = 72pt); gutters come from .th-pdf-frame in the HTML.
			$mm = ($page_size === '58mm') ? 58.0 : 80.0;
			$width_pt = $mm * 72.0 / 25.4;
			$height_pt = 420.0 * 72.0 / 25.4;
			$pdf->set_paper(array(0, 0, $width_pt, $height_pt), 'portrait');
			return;
		}
		$pdf->set_paper('A4', 'portrait');
	}

	/**
	 * Test invoice generation and download (bypasses payment status check)
	 * Use for testing: https://admin.shivambook.com/orders/test_invoice/ORD260218150
	 *
	 * @param	string	$order_no	Order unique ID
	 * @return	void
	 */
	public function test_invoice($order_no)
	{
		$order_data = $this->Order_model->get_order($order_no);
		if (!$order_data || empty($order_data)) {
			show_error('Order not found', 404);
			return;
		}
		$order = $order_data[0];
		$order_id = $order->id;

		// Get order (skip payment status for test)
		$this->db->select('*');
		$this->db->from('tbl_order_details');
		$this->db->where('id', $order_id);
		$query = $this->db->get();
		if ($query->num_rows() == 0) {
			show_error('Order details not found', 404);
			return;
		}
		$order_row = $query->row_array();

		$shipping = array();
		$this->db->select('*');
		$this->db->from('tbl_order_address');
		$this->db->where('order_id', $order_id);
		$this->db->limit(1);
		$address_query = $this->db->get();
		if ($address_query->num_rows() > 0) {
			$shipping = $address_query->row_array();
		}

		$is_deliver_at_school = (isset($order_row['is_deliver_at_school']) && (int) $order_row['is_deliver_at_school'] === 1);
		$shipping_addr_empty = empty($shipping['address']) && empty($shipping['city']) && empty($shipping['state']) && empty($shipping['pincode']);
		if ($is_deliver_at_school || $shipping_addr_empty) {
			$sch = $this->_resolve_order_school_branch_address($order_id);
			if (!empty($sch)) {
				$place_name = !empty($sch['place_name']) ? $sch['place_name'] : '';
				$shipping['name'] = trim((string) $order->user_name) . (!empty($place_name) ? ' (' . $place_name . ')' : '');
				$shipping['address'] = !empty($sch['address']) ? $sch['address'] : '';
				if (!empty($place_name) && (empty($shipping['address']) || stripos($shipping['address'], $place_name) === false)) {
					$shipping['address'] = trim($place_name . (!empty($shipping['address']) ? ', ' . $shipping['address'] : ''));
				}
				$shipping['city'] = !empty($sch['city']) ? $sch['city'] : '';
				$shipping['state'] = !empty($sch['state']) ? $sch['state'] : '';
				$shipping['pincode'] = !empty($sch['pincode']) ? $sch['pincode'] : '';
				$shipping['country'] = 'India';
				if (empty($shipping['mobile_no']) && !empty($order->user_phone)) {
					$shipping['mobile_no'] = $order->user_phone;
				}
				if (empty($shipping['email']) && !empty($order->user_email)) {
					$shipping['email'] = $order->user_email;
				}
			}
		}

		$this->db->select('id,product_id,product_title,product_sku,product_qty,variation_name,product_mrp,product_price,product_gst,total_gst_amt,total_price,discount_amt,hsn,excl_price,excl_price_total');
		$this->db->from('tbl_order_items');
		$this->db->where('order_id', $order_id);
		$products = $this->db->get()->result_array();

		$gst_total = 0;
		$total_product_discount = 0;
		foreach ($products as $product) {
			$gst_total += isset($product['total_gst_amt']) ? $product['total_gst_amt'] : 0;
			$total_product_discount += isset($product['discount_amt']) ? $product['discount_amt'] : 0;
		}

		$order_details = array(
			'id' => $order_row['id'],
			'order_unique_id' => $order_row['order_unique_id'],
			'user_name' => $order_row['user_name'],
			'user_email' => $order_row['user_email'],
			'user_phone' => $order_row['user_phone'],
			'order_date' => date("d M Y | h:i A", strtotime($order_row['order_date'])),
			'invoice_date' => !empty($order_row['invoice_date']) ? date("d M Y", strtotime($order_row['invoice_date'])) : date("d M Y"),
			'invoice_no' => !empty($order_row['invoice_no']) ? $order_row['invoice_no'] : '',
			'payable_amt' => $order_row['payable_amt'],
			'discount_amt' => $order_row['discount_amt'],
			'delivery_charge' => isset($order_row['delivery_charge']) ? $order_row['delivery_charge'] : 0,
			'payment_method' => $order_row['payment_method'],
			'currency' => isset($order_row['currency']) ? $order_row['currency'] : 'INR',
			'currency_code' => isset($order_row['currency_code']) ? $order_row['currency_code'] : '₹',
			'shipping' => $shipping,
			'products' => $products,
			'gst_total' => $gst_total,
			'total_product_discount' => $total_product_discount,
			'freight_charges' => isset($order_row['freight_charges']) ? $order_row['freight_charges'] : 0,
			'freight_gst' => isset($order_row['freight_gst']) ? $order_row['freight_gst'] : 0,
			'freight_charges_excl' => isset($order_row['freight_charges_excl']) ? $order_row['freight_charges_excl'] : 0,
			'freight_gst_per' => isset($order_row['freight_gst_per']) ? $order_row['freight_gst_per'] : 0,
		);

		if (empty($order_details['invoice_no'])) {
			$src = isset($order_row['source']) ? $order_row['source'] : 'web';
			$odate = isset($order_row['order_date']) ? $order_row['order_date'] : null;
			$invoice_no = $this->_generate_invoice_number($odate, $src);
			$this->db->where('id', $order_id);
			$this->db->update('tbl_order_details', array('invoice_no' => $invoice_no));
			$order_details['invoice_no'] = $invoice_no;
		}

		@ini_set('memory_limit', '256M');
		$this->load->helper('common');
		$this->load->library('pdf');
		error_reporting(E_ALL & ~E_DEPRECATED);

		$order_details['logo_src'] = $this->_get_invoice_logo_base64();
		$company = $this->_get_invoice_company_from_erp_clients();
		$order_details['company_name'] = !empty($company['name']) ? $company['name'] : (!empty($this->current_vendor['name']) ? $this->current_vendor['name'] : '-');
		$order_details['company_address'] = !empty($company['address']) ? $company['address'] : (!empty($this->current_vendor['address']) ? $this->current_vendor['address'] : '');
		if (!empty($company['pincode'])) {
			$order_details['company_address'] = trim($order_details['company_address'] . ', ' . $company['pincode']);
		}
		$order_details['company_gstin'] = !empty($company['gstin']) ? $company['gstin'] : (!empty($this->current_vendor['gstin']) ? $this->current_vendor['gstin'] : '-');
		$order_details['company_pan'] = !empty($company['pan']) ? $company['pan'] : (!empty($this->current_vendor['pan']) ? $this->current_vendor['pan'] : '-');
		$order_details['company_phone'] = isset($company['contact_number']) ? $company['contact_number'] : '';
		$order_details['order_type_label'] = $this->_get_order_type_label($order_id, $order_row);
		$order_details['items_arr'] = $this->_get_invoice_items_arr($order_id);
		$order_details['cloth_product_ids'] = $this->_get_cloth_product_id_map($order_details['items_arr']);
		$order_details['bookset_products'] = $this->_get_invoice_bookset_products($order_id, $order_details['order_type_label']);
		$unselected_info = $this->_get_invoice_unselected_bookset_info($order_id, $order_row, $order_details['items_arr']);
		$order_details['unselected_bookset_items'] = $unselected_info['items'];
		$order_details['unselected_bookset_note'] = $unselected_info['note'];
		$order_details['deliver_later_bookset_items'] = $unselected_info['deliver_later_items'];
		$order_details['deliver_later_bookset_note'] = $unselected_info['deliver_later_note'];
		$bs_meta = $this->_get_invoice_bookset_meta_from_items($order_details['items_arr']);
		$order_school = $this->_get_order_school_name($order_id, $order_row, $order_details['cloth_product_ids']);
		if ($order_school === '' && !empty($bs_meta['school_name'])) {
			$order_school = $bs_meta['school_name'];
		}
		$order_details['order_obj'] = (object) array_merge($order_row, array(
			'order_unique_id' => $order->order_unique_id,
			'invoice_no' => $order_details['invoice_no'],
			'school_name' => $order_school,
			'grade_name' => $bs_meta['grade_name'],
			'class_name' => $bs_meta['class_name'],
		));
		$order_details['student_details'] = $this->_get_order_student_details($order_id);

		$page_data['data'] = $order_details;
		$invoice_view_path = APPPATH . 'views/invoice/invoice_bill.php';
		if (file_exists($invoice_view_path)) {
			$html_content = $this->load->view('invoice/invoice_bill', $page_data, TRUE);
		} else {
			show_error('Invoice template not found', 500);
			return;
		}

		$this->pdf->set_paper("A4", "portrait");
		$old_error_reporting = error_reporting();
		error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
		try {
			$this->pdf->set_option('isHtml5ParserEnabled', TRUE);
			$this->pdf->set_option('isRemoteEnabled', TRUE);
			$this->pdf->load_html($html_content);
			$this->pdf->render();
			$pdfname = 'invoice_test_' . $order->order_unique_id . '.pdf';
			$this->pdf->stream($pdfname, array("Attachment" => 1));
			exit();
		} catch (Exception $e) {
			error_reporting($old_error_reporting);
			$this->pdf = new Pdf();
			$this->pdf->set_paper("A4", "portrait");
			$this->pdf->set_option('isHtml5ParserEnabled', FALSE);
			$this->pdf->load_html($html_content);
			$this->pdf->render();
			$pdfname = 'invoice_test_' . $order->order_unique_id . '.pdf';
			$this->pdf->stream($pdfname, array("Attachment" => 1));
			exit();
		}
		error_reporting($old_error_reporting);
	}

	/**
	 * Get schools for filter dropdown
	 *
	 * @return	array	Array of schools
	 */
	private function get_schools_for_filter()
	{
		$vendor_id = $this->current_vendor['id'];

		// Get schools
		$this->db->select('erp_schools.id, erp_schools.school_name, "school" as type');
		$this->db->from('erp_schools');
		$this->db->where('erp_schools.vendor_id', $vendor_id);
		$this->db->where('erp_schools.status', 'active');
		$this->db->order_by('erp_schools.school_name', 'ASC');
		$schools = $this->db->get()->result_array();

		// Get branches
		$this->db->select('erp_school_branches.id, erp_school_branches.branch_name as school_name, "branch" as type, erp_schools.school_name as parent_school_name');
		$this->db->from('erp_school_branches');
		$this->db->join('erp_schools', 'erp_schools.id = erp_school_branches.school_id', 'left');
		$this->db->where('erp_school_branches.vendor_id', $vendor_id);
		$this->db->where('erp_school_branches.status', 'active');
		$branches = $this->db->get()->result_array();

		// Combine and format
		$all_schools = array();
		foreach ($schools as $school) {
			$all_schools[] = array(
				'id' => $school['id'],
				'name' => $school['school_name'],
				'type' => 'school'
			);
		}
		foreach ($branches as $branch) {
			$all_schools[] = array(
				'id' => $branch['id'],
				'name' => $branch['school_name'] . (isset($branch['parent_school_name']) ? ' (' . $branch['parent_school_name'] . ')' : ''),
				'type' => 'branch'
			);
		}

		// Sort alphabetically
		usort($all_schools, function ($a, $b) {
			return strcasecmp($a['name'], $b['name']);
		});

		return $all_schools;
	}

	/**
	 * Get grades for filter dropdown
	 *
	 * @return	array	Array of grades
	 */
	private function get_grades_for_filter()
	{
		$vendor_id = $this->current_vendor['id'];

		$this->db->select('id, name');
		$this->db->from('erp_textbook_grades');
		$this->db->where('vendor_id', $vendor_id);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'ASC');
		$grades = $this->db->get()->result_array();

		return $grades;
	}

	/**
	 * Build print label data for one order. Returns array('order'=>..., 'order_type_label'=>...) or null.
	 *
	 * @param	string	$order_no	Order unique ID
	 * @return	array|null
	 */
	private function _get_print_label_data($order_no)
	{
		$order_data = $this->Order_model->get_order($order_no);
		if (!$order_data) {
			return null;
		}
		$order = $order_data[0];
		$order_id = $order->id;
		$payment_method = $order->payment_method;
		$total_amt = $order->total_amt;

		// Get order items - same as fetch_shipping_label
		$items_arr = $this->_get_invoice_items_arr($order_id);

		// Get order address - same as test_shipping_label (tbl_order_address + school/branch fallback)
		$address_arr = $this->db->select('*')
			->from('tbl_order_address')
			->where('order_id', $order_id)
			->order_by('id', 'ASC')
			->limit(1)
			->get()
			->result();

		$addr_obj = !empty($address_arr) ? $address_arr[0] : null;
		$addr_empty = !$addr_obj || (empty($addr_obj->address) && empty($addr_obj->city) && empty($addr_obj->state) && empty($addr_obj->pincode));
		if ($addr_empty && !empty($items_arr)) {
			foreach ($items_arr as $oi) {
				if (!empty($oi->branch_id)) {
					$br = $this->db->select('sb.branch_name, sb.address, sb.pincode, s.school_name, c.name as city_name, st.name as state_name')
						->from('erp_school_branches sb')
						->join('erp_schools s', 's.id = sb.school_id', 'left')
						->join('cities c', 'c.id = sb.city_id', 'left')
						->join('states st', 'st.id = sb.state_id', 'left')
						->where('sb.id', (int) $oi->branch_id)
						->limit(1)->get()->row();
					if ($br) {
						$addr_obj = $addr_obj ?: new stdClass();
						$addr_obj->name = $order->user_name;
						$addr_obj->mobile_no = $order->user_phone;
						$addr_obj->address = $br->branch_name . (!empty($br->school_name) ? ' (' . $br->school_name . ')' : '') . (!empty($br->address) ? ', ' . $br->address : '');
						$addr_obj->city = !empty($br->city_name) ? $br->city_name : '';
						$addr_obj->state = !empty($br->state_name) ? $br->state_name : '';
						$addr_obj->country = 'India';
						$addr_obj->pincode = !empty($br->pincode) ? $br->pincode : '';
						$address_arr = array($addr_obj);
						break;
					}
				} elseif (!empty($oi->school_id)) {
					$sch = $this->db->select('s.school_name, s.address, s.pincode, c.name as city_name, st.name as state_name')
						->from('erp_schools s')
						->join('cities c', 'c.id = s.city_id', 'left')
						->join('states st', 'st.id = s.state_id', 'left')
						->where('s.id', (int) $oi->school_id)
						->limit(1)->get()->row();
					if ($sch) {
						$addr_obj = $addr_obj ?: new stdClass();
						$addr_obj->name = $order->user_name;
						$addr_obj->mobile_no = $order->user_phone;
						$addr_obj->address = $sch->school_name . (!empty($sch->address) ? ', ' . $sch->address : '');
						$addr_obj->city = !empty($sch->city_name) ? $sch->city_name : '';
						$addr_obj->state = !empty($sch->state_name) ? $sch->state_name : '';
						$addr_obj->country = 'India';
						$addr_obj->pincode = !empty($sch->pincode) ? $sch->pincode : '';
						$address_arr = array($addr_obj);
						break;
					}
				}
			}
		}

		$address_obj = !empty($address_arr) ? $address_arr[0] : null;

		// Determine order type - same as fetch_shipping_label
		$order_type_label = 'Individual';
		$has_bookset = false;
		$has_uniform = false;
		foreach ($items_arr as $item) {
			if (isset($item->order_type)) {
				if ($item->order_type == 'bookset' || $item->order_type == 'package') {
					$has_bookset = true;
					break;
				} elseif ($item->order_type == 'uniform') {
					$has_uniform = true;
				}
			}
		}
		if ($has_bookset) {
			$order_type_label = 'Bookset';
		} elseif ($has_uniform) {
			$order_type_label = 'Uniform';
		}

		// Enrich order with school_name, grade_name, board_name via fetch_shipping_label (modifies $order by reference)
		$shipping_number = $order_no;
		$ship_order_id = isset($order->ship_order_id) && !empty($order->ship_order_id) ? $order->ship_order_id : null;
		$this->load->helper('common');
		$logo_url = get_simple_vendor_logo_url();
		$barcode_url = '';
		if (!empty($order->barcode_path)) {
			$barcode_url = base_url($order->barcode_path);
		} else {
			$shipping_label_row = $this->Pdf_model->get_shipping_label($shipping_number);
			if ($shipping_label_row->num_rows() > 0) {
				$label_row = $shipping_label_row->row();
				if (!empty($label_row->barcode_url)) {
					$barcode_url = base_url($label_row->barcode_url);
				}
			}
		}
		$is_tp_order = (!empty($order->courier) && in_array($order->courier, array('3rd_party', 'velocity', 'bigship', 'shiprocket'))) || !empty($order->third_party_provider) || !empty($order->awb_no);
		$label_type = $is_tp_order ? '3rd_party' : 'self';
		// Call fetch_shipping_label to enrich $order (school_name, grade_name, board_name, etc.)
		$this->Pdf_model->fetch_shipping_label($shipping_number, $order, $items_arr, $address_obj, $order_type_label, $logo_url, $barcode_url, $label_type, $ship_order_id);

		// Extract student name and roll number - same logic as fetch_shipping_label
		$student_name = '';
		$roll_number = '';
		if (!empty($items_arr)) {
			foreach ($items_arr as $item) {
				$is_bookset_item = (isset($item->order_type) && ($item->order_type == 'bookset' || $item->order_type == 'package')) || $order_type_label == 'Bookset';
				$is_deliver_at_school = isset($order->is_deliver_at_school) && (int) $order->is_deliver_at_school === 1;
				if ($is_bookset_item || $is_deliver_at_school) {
					if (empty($student_name)) {
						$f_name = isset($item->f_name) ? trim($item->f_name) : '';
						$m_name = isset($item->m_name) ? trim($item->m_name) : '';
						$s_name = isset($item->s_name) ? trim($item->s_name) : '';
						$roll_number = isset($item->roll_number) ? trim($item->roll_number) : '';
						$name_parts = array_filter(array($f_name, $m_name, $s_name));
						if (!empty($name_parts)) {
							$student_name = trim(implode(' ', $name_parts));
						}
					}
					if (empty($roll_number)) {
						if (isset($item->roll_number) && !empty($item->roll_number)) {
							$roll_number = trim($item->roll_number);
						} elseif (isset($item->roll_no) && !empty($item->roll_no)) {
							$roll_number = trim($item->roll_no);
						} elseif (isset($item->bookset_packages_json) && !empty($item->bookset_packages_json)) {
							$json_data = json_decode($item->bookset_packages_json, true);
							if (is_array($json_data)) {
								$roll_number = isset($json_data['roll_number']) && !empty($json_data['roll_number']) ? trim($json_data['roll_number']) : (isset($json_data['roll_no']) && !empty($json_data['roll_no']) ? trim($json_data['roll_no']) : '');
							} else {
								$json_obj = json_decode($item->bookset_packages_json);
								if (is_object($json_obj)) {
									$roll_number = isset($json_obj->roll_number) && !empty($json_obj->roll_number) ? trim($json_obj->roll_number) : (isset($json_obj->roll_no) && !empty($json_obj->roll_no) ? trim($json_obj->roll_no) : '');
								}
							}
						}
					}
					if (!empty($student_name) || !empty($roll_number)) {
						break;
					}
				}
			}
		}
		if (empty($student_name) && !empty($address_obj) && !empty($address_obj->student_name)) {
			$student_name = trim($address_obj->student_name);
		}

		// Slot no and pincode - same as fetch_shipping_label
		$slot_no = !empty($ship_order_id) ? $ship_order_id : (isset($order->ship_order_id) && !empty($order->ship_order_id) ? $order->ship_order_id : $order_no);
		$pincode = !empty($address_obj) && !empty($address_obj->pincode) ? $address_obj->pincode : '';

		// Shipping name, phone, address - from address_obj with order fallback (same as fetch_shipping_label)
		$raw_shipping_name = !empty($address_obj) && !empty($address_obj->name) ? $address_obj->name : '';
		$shipping_name = clean_recipient_name($raw_shipping_name, !empty($order->user_name) ? $order->user_name : '');
		$phone = !empty($address_obj) && !empty($address_obj->mobile_no) ? $address_obj->mobile_no : (!empty($order->user_phone) ? $order->user_phone : '');
		$address = '';
		$address_line1 = '';
		$address_city = '';
		$address_state = '';
		$address_country = '';
		$landmark = '';
		if (!empty($address_obj)) {
			$address_line1 = isset($address_obj->address) ? $address_obj->address : '';
			$address_city = isset($address_obj->city) ? $address_obj->city : '';
			$address_state = isset($address_obj->state) ? $address_obj->state : '';
			$address_country = isset($address_obj->country) ? $address_obj->country : '';
			$landmark = isset($address_obj->landmark) ? $address_obj->landmark : '';
			$addr_parts = array($address_line1, $address_city, $address_state, isset($address_obj->pincode) ? $address_obj->pincode : '', $address_country);
			$address = trim(implode(', ', array_filter($addr_parts)));
		}

		// Bookset display: "Bookset - {name} {grade} {board}"
		$bookset_display_name = '';
		if ($order_type_label == 'Bookset' && !empty($items_arr)) {
			$bs_name = '';
			$bs_grade = isset($order->grade_name) ? $order->grade_name : '';
			$bs_board = isset($order->board_name) ? $order->board_name : '';
			foreach ($items_arr as $item) {
				if (isset($item->order_type) && ($item->order_type == 'bookset' || $item->order_type == 'package') && !empty($item->product_title)) {
					$bs_name = trim($item->product_title);
					break;
				}
			}
			if (empty($bs_name) && $this->db->table_exists('erp_booksets')) {
				foreach ($items_arr as $item) {
					if (isset($item->order_type) && $item->order_type == 'bookset' && !empty($item->product_id)) {
						$bs_row = $this->db->select('bs.bookset_name, s.school_name, b.board_name, tg.name as grade_name')
							->from('erp_booksets bs')
							->join('erp_schools s', 's.id = bs.school_id', 'left')
							->join('erp_school_boards b', 'b.id = bs.board_id', 'left')
							->join('erp_textbook_grades tg', 'tg.id = bs.grade_id', 'left')
							->where('bs.id', $item->product_id)
							->limit(1)->get()->row();
						if (!empty($bs_row)) {
							$bs_name = !empty($bs_row->bookset_name) ? $bs_row->bookset_name : trim(implode(' - ', array_filter(array($bs_row->school_name, $bs_row->board_name, $bs_row->grade_name))));
							if (empty($bs_grade) && !empty($bs_row->grade_name))
								$bs_grade = $bs_row->grade_name;
							if (empty($bs_board) && !empty($bs_row->board_name))
								$bs_board = $bs_row->board_name;
							break;
						}
					}
				}
			}
			// Avoid duplicating grade/board if already in bs_name (e.g. "School - Grade CLASS 4 CBSE")
			$add_grade = !empty($bs_grade) && (empty($bs_name) || stripos($bs_name, $bs_grade) === false);
			$add_board = !empty($bs_board) && (empty($bs_name) || stripos($bs_name, $bs_board) === false);
			$parts = array_filter(array($bs_name, $add_grade ? $bs_grade : '', $add_board ? $bs_board : ''));
			$bookset_display_name = !empty($parts) ? implode(' - ', $parts) : 'Bookset';
		}
		// Build product list - flat for simple display
		$product_names = array();
		$products_structured = array();
		// Simplified Bookset: only tbl_order_items, only packages, no products inside packages
		if ($order_type_label == 'Bookset' && !empty($items_arr)) {
			foreach ($items_arr as $item) {
				if (empty($item->package_id))
					continue;
				$package_ids = array_filter(array_map('trim', explode(',', $item->package_id)));
				if (empty($package_ids))
					continue;
				$packages = $this->db->select('id, package_name, package_offer_price')
					->from('erp_bookset_packages')
					->where_in('id', $package_ids)
					->order_by('id', 'ASC')
					->get()
					->result();
				foreach ($packages as $pkg) {
					$pkg_price = !empty($pkg->package_offer_price)
						? floatval($pkg->package_offer_price)
						: (!empty($item->product_price) ? floatval($item->product_price) : 0);
					$products_structured[] = array(
						'package_name' => $pkg->package_name,
						'products' => array(),
						'package_price' => $pkg_price
					);
				}
			}
		}
		if (empty($product_names)) {
			foreach ($items_arr as $item) {
				$name = isset($item->product_title) ? $item->product_title : (isset($item->product_name) ? $item->product_name : '');
				if (isset($item->order_type) && $item->order_type == 'uniform' || (isset($item->is_variation) && $item->is_variation == 1)) {
					$extra = array();
					if (!empty($item->class_name)) {
						$extra[] = 'Class: ' . $item->class_name;
					}
					if (!empty($item->size_name)) {
						$extra[] = 'Size: ' . $item->size_name;
					}
					if (empty($extra) && !empty($item->variation_name)) {
						$extra[] = $item->variation_name;
					}
					if (!empty($extra)) {
						$name .= ' (' . implode(' / ', $extra) . ')';
					}
				}
				if (!empty($name)) {
					$product_names[] = array(
						'name' => $name,
						'sku' => isset($item->product_sku) ? $item->product_sku : '',
						'qty' => isset($item->product_qty) ? $item->product_qty : 1,
						'price' => isset($item->total_price) ? floatval($item->total_price) : 0
					);
				}
			}
		}

		// Check 3rd party shipping details and package weight
		$is_tp_order = (!empty($order->courier) && in_array($order->courier, array('3rd_party', 'velocity', 'bigship', 'shiprocket')))
			|| !empty($order->third_party_provider)
			|| !empty($order->awb_no);

		$weight_kg = null;
		if (!empty($order->id) && $this->db->table_exists('tbl_order_third_party_shipping')) {
			$tp = $this->db->select('third_party_provider, awb_no, weight_kg, length_cm, breadth_cm, height_cm')
				->where('order_id', $order->id)
				->limit(1)
				->get('tbl_order_third_party_shipping')
				->row();
			if ($tp) {
				$is_tp_order = true;
				if (empty($order->third_party_provider) && !empty($tp->third_party_provider)) {
					$order->third_party_provider = $tp->third_party_provider;
				}
				if (empty($order->awb_no) && !empty($tp->awb_no)) {
					$order->awb_no = $tp->awb_no;
				}
				if (!empty($tp->weight_kg)) {
					$weight_kg = $tp->weight_kg;
				}
			}
		}

		$courier_name = 'Self Delivery';
		if ($is_tp_order) {
			$courier_name = !empty($order->third_party_provider) ? ucfirst($order->third_party_provider) : '3rd Party';
		} elseif (!empty($order->erp_courier_id) && $this->db->table_exists('erp_master_courier')) {
			$c_row = $this->db->select('courier_name')->where('id', (int)$order->erp_courier_id)->limit(1)->get('erp_master_courier')->row();
			if ($c_row && !empty($c_row->courier_name)) {
				$courier_name = ucfirst($c_row->courier_name);
			}
		}

		// Generate barcode/QR - same as fetch_shipping_label (3rd_party=barcode, manual=QR)
		$shipping_number_for_code = !empty($ship_order_id) ? $ship_order_id : (isset($order->ship_order_id) && !empty($order->ship_order_id) ? $order->ship_order_id : $order_no);
		$shipping_label_row = $this->Pdf_model->get_shipping_label($order_no)->row();
		if ($is_tp_order) {
			$code_no = (!empty($order->awb_no) && $order->awb_no !== '')
				? $order->awb_no
				: ((!empty($shipping_label_row) && !empty($shipping_label_row->awb_number))
					? $shipping_label_row->awb_number
					: $shipping_number_for_code);
		} else {
			$code_no = $shipping_number_for_code;
		}
		$barcode = null;
		$qr_code = null;
		if ($is_tp_order) {
			$barcode = $this->Pdf_model->generate_barcode_base64($code_no);
		} else {
			$qr_code = $this->Pdf_model->generate_qr_base64($code_no);
		}

		// Get logo - base64 for print view
		$logo_src = '';
		$logo_row = $this->db->select('logo')
			->from('erp_clients')
			->limit(1)
			->get()
			->row();
		if (!empty($logo_row) && !empty($logo_row->logo)) {
			$logo_path = FCPATH . ltrim($logo_row->logo, '/');
			if (file_exists($logo_path)) {
				$image_info = @getimagesize($logo_path);
				if ($image_info !== false) {
					$logo_data = file_get_contents($logo_path);
					$mime_type = $image_info['mime'];
					$logo_src = 'data:' . $mime_type . ';base64,' . base64_encode($logo_data);
				}
			}
		}

		// Get seller details from erp_clients - same as fetch_shipping_label (name, address, pincode, pan, gstin)
		$seller_name = 'Kirti Book Agency';
		$seller_address = 'Mumbai';
		$seller_pincode = '';
		$seller_pan = '';
		$seller_gstin = '';
		$seller_row = $this->db->select('name, address, pincode, pan, gstin')
			->from('erp_clients')
			->limit(1)
			->get()
			->row();
		if (!empty($seller_row)) {
			if (!empty($seller_row->name))
				$seller_name = $seller_row->name;
			if (!empty($seller_row->address))
				$seller_address = $seller_row->address;
			if (!empty($seller_row->pincode))
				$seller_pincode = $seller_row->pincode;
			if (!empty($seller_row->pan))
				$seller_pan = $seller_row->pan;
			if (!empty($seller_row->gstin))
				$seller_gstin = $seller_row->gstin;
		}

		// Calculate total quantity ordered
		$total_qty = 0;
		if (!empty($items_arr)) {
			foreach ($items_arr as $item) {
				$total_qty += isset($item->product_qty) ? (int)$item->product_qty : 1;
			}
		}

		// Prepare data for view - all keys with safe defaults to avoid undefined array key errors
		$order_date = isset($order->order_date) ? date('d M Y', strtotime($order->order_date)) : '';
		$data = array(
			'order' => array(
				'date' => $order_date,
				'created_at' => $order_date,
				'slot_no' => $slot_no,
				'total_qty' => $total_qty,
				'pincode' => $pincode,
				'shipping_name' => $shipping_name,
				'phone' => $phone,
				'payment_method' => $payment_method,
				'total_amt' => $total_amt,
				'address' => $address,
				'address_line1' => $address_line1,
				'address_city' => $address_city,
				'address_state' => $address_state,
				'address_country' => $address_country,
				'landmark' => $landmark,
				'student_name' => $student_name,
				'roll_number' => $roll_number,
				'items' => $product_names,
				'products_structured' => $products_structured,
				'barcode' => $barcode,
				'qr_code' => $qr_code,
				'shipping_code' => $code_no,
				'courier_type' => $is_tp_order ? '3rd_party' : (isset($order->courier) ? $order->courier : 'manual'),
				'courier_name' => $courier_name,
				'third_party_provider' => isset($order->third_party_provider) ? $order->third_party_provider : '',
				'awb_no' => isset($order->awb_no) ? $order->awb_no : '',
				'weight_kg' => $weight_kg,
				'logo_src' => $logo_src,
				'seller_name' => $seller_name,
				'seller_address' => $seller_address,
				'seller_pincode' => $seller_pincode,
				'seller_pan' => $seller_pan,
				'seller_gstin' => $seller_gstin,
				'school_name' => isset($order->school_name) ? $order->school_name : '',
				'board_name' => isset($order->board_name) ? $order->board_name : '',
				'grade_name' => isset($order->grade_name) ? $order->grade_name : '',
				'category_name' => isset($order->category_name) ? $order->category_name : '',
				'order_unique_id' => isset($order->order_unique_id) ? $order->order_unique_id : $order_no,
				'invoice_no' => isset($order->invoice_no) ? $order->invoice_no : '',
				'bookset_display_name' => $bookset_display_name
			),
			'order_type_label' => $order_type_label
		);
		return $data;
	}

	/**
	 * Print shipping label for single order (opens print dialog)
	 *
	 * @param	string	$order_no	Order unique ID
	 * @return	void
	 */
	public function print_label($order_no)
	{
		$data = $this->_get_print_label_data($order_no);
		if (!$data) {
			show_error('Order not found', 404);
			return;
		}
		$this->load->view('vendor/orders/print_label', $data);
	}

	/**
	 * Bulk print shipping labels - single page with all labels, each on own print page
	 * Expects POST order_unique_ids[] (array of order unique IDs)
	 *
	 * @return	void
	 */
	public function print_labels_bulk()
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			show_error('Invalid request method.', 405);
			return;
		}
		$order_ids = $this->input->post('order_unique_ids');
		if (empty($order_ids) || !is_array($order_ids)) {
			show_error('No orders selected for bulk print.');
			return;
		}
		$order_ids = array_slice(array_map('trim', (array) $order_ids), 0, 50);
		$label_data_list = array();
		foreach ($order_ids as $oid) {
			if (empty($oid))
				continue;
			$data = $this->_get_print_label_data($oid);
			if ($data) {
				$label_data_list[] = $data;
			}
		}
		if (empty($label_data_list)) {
			show_error('No valid orders found to print.');
			return;
		}
		$this->load->view('vendor/orders/print_labels_bulk', array('label_data_list' => $label_data_list));
	}

	/**
	 * Generate shipping label for an order
	 *
	 * @param	string	$order_no	Order unique ID
	 * @return	void
	 */
	public function generate_shipping_label($order_no, $mode = 'single')
	{
		// Increase memory limit for PDF generation
		ini_set('memory_limit', '256M');

		// Get order details
		$order_data = $this->Order_model->get_order($order_no);

		if (!$order_data) {
			show_error('Order not found', 404);
			return;
		}

		$order = $order_data[0];
		$order_id = $order->id;

		// Verify order is in processing or ready for shipment status
		if (!in_array($order->order_status, ['2', 2, '6', 6])) {
			if ($mode === 'bulk') {
				return false;
			}
			$this->session->set_flashdata('error', 'Shipping label can only be generated for orders in processing or ready for shipment status.');
			redirect($this->orders_view_url($order_no, isset($order->type_order) ? $order->type_order : ''));
			return;
		}

		// Verify courier is selected (either self-delivery 'manual' or 3rd party with AWB)
		$is_manual = (isset($order->courier) && $order->courier === 'manual');
		$is_3rd_party = (isset($order->courier) && in_array($order->courier, ['3rd_party', 'velocity', 'bigship', 'shiprocket']));

		// Fallback check from tbl_order_third_party_shipping if courier not explicitly set or awb missing
		if ((!$is_manual && !$is_3rd_party) || ($is_3rd_party && empty($order->awb_no))) {
			if ($this->db->table_exists('tbl_order_third_party_shipping')) {
				$tp = $this->db->select('third_party_provider, awb_no')
					->where('order_id', $order->id)
					->limit(1)
					->get('tbl_order_third_party_shipping')
					->row();
				if ($tp && !empty($tp->awb_no)) {
					$is_3rd_party = true;
					$order->awb_no = $tp->awb_no;
					if (empty($order->third_party_provider) && !empty($tp->third_party_provider)) {
						$order->third_party_provider = $tp->third_party_provider;
					}
					if (empty($order->courier)) {
						$order->courier = '3rd_party';
					}
				}
			}
		}

		if (!$is_manual && !$is_3rd_party) {
			if ($mode === 'bulk') {
				return false;
			}
			$this->session->set_flashdata('error', 'Please assign a shipping method before generating shipping label.');
			redirect($this->orders_view_url($order_no, isset($order->type_order) ? $order->type_order : ''));
			return;
		}

		if ($is_3rd_party && empty($order->awb_no)) {
			if ($mode === 'bulk') {
				return false;
			}
			$this->session->set_flashdata('error', '3rd party order must have an AWB number before generating shipping label.');
			redirect($this->orders_view_url($order_no, isset($order->type_order) ? $order->type_order : ''));
			return;
		}

		// Generate shipping number (tracking ID) - use order_unique_id as slot_no for compatibility
		$shipping_number = $order_no; // Use order_unique_id as shipping number

		// Preserve existing ship_order_id or generate unique 8-character ID
		if (!empty($order->ship_order_id)) {
			$unique_ship_order_id = $order->ship_order_id;
		} else {
			$prefix = 'SH'; // Constant prefix
			$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
			do {
				$unique_ship_order_id = $prefix; // Start with constant prefix
				for ($i = 0; $i < 6; $i++) {
					$unique_ship_order_id .= $chars[mt_rand(0, strlen($chars) - 1)];
				}
				$check_unique = $this->db->where('ship_order_id', $unique_ship_order_id)
					->get('tbl_order_details')
					->num_rows();
			} while ($check_unique > 0);
		}

		$label_id = null;
		$barcode_url = '';

		if ($is_3rd_party && !empty($order->awb_no)) {
			// Generate Code 128 barcode image for 3rd party AWB
			try {
				if (file_exists(APPPATH . 'vendor/autoload.php')) {
					require_once APPPATH . 'vendor/autoload.php';
				}
				$generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
				$barcode_data = $generator->getBarcode($order->awb_no, $generator::TYPE_CODE_128);

				$date_folder = date('Y_m_d');
				$relative_dir = 'uploads/vendor_picqer_barcode/';
				$upload_path = FCPATH . trim($relative_dir, '/') . '/' . $date_folder . '/';

				if (!is_dir($upload_path)) {
					@mkdir($upload_path, 0775, true);
				}

				$file_name = preg_replace('/[^A-Za-z0-9_\-]/', '_', $order->awb_no) . ".png";
				$pngAbsoluteFilePath = $upload_path . $file_name;
				$relative_path = trim($relative_dir, '/') . '/' . $date_folder . '/' . $file_name;

				@file_put_contents($pngAbsoluteFilePath, $barcode_data);
				$barcode_url = base_url($relative_path);
			} catch (Exception $e) {
				$barcode_url = '';
			}
		} else {
			// Check if shipping label already exists in vendor_shipping_label table
			$shipping_label = $this->Pdf_model->get_shipping_label($shipping_number);

			if ($shipping_label->num_rows() > 0) {
				$label_row = $shipping_label->row();
				$label_id = $label_row->id;
				// Generate barcode using ship_order_id (not shipping_number)
				if (empty($label_row->barcode_url)) {
					$this->Pdf_model->get_picqer_barcode($unique_ship_order_id, $label_id, 'barcode_url');
					// Get updated barcode URL
					$updated_label = $this->Pdf_model->get_shipping_label($shipping_number)->row();
					$barcode_url = !empty($updated_label->barcode_url) ? base_url($updated_label->barcode_url) : '';
				} else {
					$barcode_url = base_url($label_row->barcode_url);
				}
			} else {
				// Create new shipping label entry in vendor_shipping_label table
				// Use current vendor_id from order
				$vendor_id = isset($order->vendor_id) ? $order->vendor_id : (isset($this->current_vendor['id']) ? $this->current_vendor['id'] : null);

				// Check if vendor_shipping_label table exists before inserting
				if ($this->db->table_exists('vendor_shipping_label')) {
					$label_id = $this->Pdf_model->add_shipping_label($shipping_number, $vendor_id, $shipping_number);

					if ($label_id) {
						// Generate barcode using ship_order_id (not shipping_number)
						$this->Pdf_model->get_picqer_barcode($unique_ship_order_id, $label_id, 'barcode_url');
						// Get barcode URL
						$updated_label = $this->Pdf_model->get_shipping_label($shipping_number)->row();
						$barcode_url = !empty($updated_label->barcode_url) ? base_url($updated_label->barcode_url) : '';
					}
				} else {
					// Table doesn't exist, generate QR code and save directly to order
					// Generate QR code using ship_order_id
					try {
						require_once APPPATH . 'vendor/autoload.php';

						$qrCode = \Endroid\QrCode\QrCode::create($unique_ship_order_id)
							->setSize(300)
							->setMargin(10);

						$writer = new \Endroid\QrCode\Writer\PngWriter();
						$result = $writer->write($qrCode);
						$barcode_data = $result->getString();

						// Save to main folder (not vendor-specific): /uploads/vendor_picqer_barcode/{date_folder}/
						$date_folder = date('Y_m_d');
						$relative_dir = 'uploads/vendor_picqer_barcode/';

						$upload_path = FCPATH . trim($relative_dir, '/') . '/'
							. $date_folder . '/';

						// Create directory structure step by step
						if (!is_dir($upload_path)) {
							// Try to create the full path
							if (!@mkdir($upload_path, 0775, true)) {
								// If that fails, try creating directories one by one
								$dirs_to_create = array();
								$current_path = $upload_path;
								while (!is_dir($current_path) && $current_path !== FCPATH && $current_path !== '/') {
									$dirs_to_create[] = $current_path;
									$current_path = dirname($current_path);
								}
								$dirs_to_create = array_reverse($dirs_to_create);

								foreach ($dirs_to_create as $dir) {
									if (!is_dir($dir)) {
										@mkdir($dir, 0775, true);
									}
								}
							}
						}

						$file_name = $unique_ship_order_id . ".png";
						$pngAbsoluteFilePath = $upload_path . $file_name;
						$relative_path = trim($relative_dir, '/') . '/'
							. $date_folder . '/'
							. $file_name;

						@file_put_contents($pngAbsoluteFilePath, $barcode_data);
						$barcode_url = base_url($relative_path);
						$label_id = null;
					} catch (Exception $e) {
						$barcode_url = '';
						$label_id = null;
					}
				}
			}
		}

		// Get order items to determine order type
		$items_arr = $this->db->select('*')
			->from('tbl_order_items')
			->where('order_id', $order_id)
			->order_by('id', 'ASC')
			->get()
			->result();

		// Determine order type (bookset, individual, or uniform)
		$order_type_label = 'Individual';
		$has_bookset = false;
		$has_uniform = false;

		foreach ($items_arr as $item) {
			// Check order_type field in tbl_order_items
			if (isset($item->order_type)) {
				if ($item->order_type == 'bookset' || $item->order_type == 'package') {
					$has_bookset = true;
					break; // Found bookset, no need to check further
				} elseif ($item->order_type == 'uniform') {
					$has_uniform = true;
				}
			}
		}

		if ($has_bookset) {
			$order_type_label = 'Bookset';
		} elseif ($has_uniform) {
			$order_type_label = 'Uniform';
		} else {
			$order_type_label = 'Individual';
		}

		// Get order address
		$address_arr = $this->db->select('*')
			->from('tbl_order_address')
			->where('order_id', $order_id)
			->order_by('id', 'ASC')
			->limit(1)
			->get()
			->result();

		// When deliver at school/branch: if address is empty, build from school/branch in order items
		$addr_obj = !empty($address_arr) ? $address_arr[0] : null;
		$addr_empty = !$addr_obj || (empty($addr_obj->address) && empty($addr_obj->city) && empty($addr_obj->state) && empty($addr_obj->pincode));
		if ($addr_empty && !empty($items_arr)) {
			$school_branch_name = '';
			foreach ($items_arr as $oi) {
				if (!empty($oi->branch_id)) {
					$br = $this->db->select('sb.branch_name, sb.address, sb.pincode, s.school_name, c.name as city_name, st.name as state_name')
						->from('erp_school_branches sb')
						->join('erp_schools s', 's.id = sb.school_id', 'left')
						->join('cities c', 'c.id = sb.city_id', 'left')
						->join('states st', 'st.id = sb.state_id', 'left')
						->where('sb.id', (int) $oi->branch_id)
						->limit(1)->get()->row();
					if ($br) {
						$school_branch_name = $br->branch_name . (!empty($br->school_name) ? ' (' . $br->school_name . ')' : '');
						$addr_obj = $addr_obj ?: new stdClass();
						$addr_obj->name = $order->user_name;
						$addr_obj->mobile_no = $order->user_phone;
						$addr_obj->address = $school_branch_name . (!empty($br->address) ? ', ' . $br->address : '');
						$addr_obj->city = !empty($br->city_name) ? $br->city_name : '';
						$addr_obj->state = !empty($br->state_name) ? $br->state_name : '';
						$addr_obj->country = 'India';
						$addr_obj->pincode = !empty($br->pincode) ? $br->pincode : '';
						$address_arr = array($addr_obj);
						break;
					}
				} elseif (!empty($oi->school_id)) {
					$sch = $this->db->select('s.school_name, s.address, s.pincode, c.name as city_name, st.name as state_name')
						->from('erp_schools s')
						->join('cities c', 'c.id = s.city_id', 'left')
						->join('states st', 'st.id = s.state_id', 'left')
						->where('s.id', (int) $oi->school_id)
						->limit(1)->get()->row();
					if ($sch) {
						$school_branch_name = $sch->school_name;
						$addr_obj = $addr_obj ?: new stdClass();
						$addr_obj->name = $order->user_name;
						$addr_obj->mobile_no = $order->user_phone;
						$addr_obj->address = $sch->school_name . (!empty($sch->address) ? ', ' . $sch->address : '');
						$addr_obj->city = !empty($sch->city_name) ? $sch->city_name : '';
						$addr_obj->state = !empty($sch->state_name) ? $sch->state_name : '';
						$addr_obj->country = 'India';
						$addr_obj->pincode = !empty($sch->pincode) ? $sch->pincode : '';
						$address_arr = array($addr_obj);
						break;
					}
				}
			}
		}

		// Get vendor logo directly from erp_clients table
		$logo_path = null;
		$logo_url = '';
		$logo_base64 = '';

		// Get logo path directly from erp_clients table
		$logo_row = $this->db->select('logo')
			->from('erp_clients')
			->limit(1)
			->get()
			->row();

		if (!empty($logo_row) && !empty($logo_row->logo)) {
			$logo_path = FCPATH . ltrim($logo_row->logo, '/');
			if (file_exists($logo_path)) {
				$logo_url = base_url($logo_row->logo);
			} else {
				$logo_path = null;
			}
		}

		// Function to resize and compress image for PDF
		$resize_image_for_pdf = function ($image_path, $max_width = 200, $max_height = 100, $quality = 85) {
			if (!file_exists($image_path) || !function_exists('imagecreatefromjpeg')) {
				return false;
			}

			$image_info = getimagesize($image_path);
			if ($image_info === false) {
				return false;
			}

			$mime_type = $image_info['mime'];
			$width = $image_info[0];
			$height = $image_info[1];

			// Calculate new dimensions
			$ratio = min($max_width / $width, $max_height / $height);
			$new_width = (int) ($width * $ratio);
			$new_height = (int) ($height * $ratio);

			// Create image resource based on type
			// Suppress PNG iCCP warnings
			$old_error_reporting = error_reporting();
			error_reporting($old_error_reporting & ~E_WARNING);

			switch ($mime_type) {
				case 'image/jpeg':
					$source = @imagecreatefromjpeg($image_path);
					break;
				case 'image/png':
					$source = @imagecreatefrompng($image_path);
					break;
				case 'image/gif':
					$source = @imagecreatefromgif($image_path);
					break;
				default:
					error_reporting($old_error_reporting);
					return false;
			}

			// Restore error reporting
			error_reporting($old_error_reporting);

			if (!$source) {
				return false;
			}

			// Create new image
			$new_image = imagecreatetruecolor($new_width, $new_height);

			// Preserve transparency for PNG
			if ($mime_type == 'image/png') {
				imagealphablending($new_image, false);
				imagesavealpha($new_image, true);
				$transparent = imagecolorallocatealpha($new_image, 255, 255, 255, 127);
				imagefilledrectangle($new_image, 0, 0, $new_width, $new_height, $transparent);
			}

			// Resize
			imagecopyresampled($new_image, $source, 0, 0, 0, 0, $new_width, $new_height, $width, $height);

			// Output to buffer
			ob_start();
			switch ($mime_type) {
				case 'image/jpeg':
					imagejpeg($new_image, null, $quality);
					break;
				case 'image/png':
					imagepng($new_image, null, 9);
					break;
				case 'image/gif':
					imagegif($new_image);
					break;
			}
			$image_data = ob_get_contents();
			ob_end_clean();

			// Clean up
			imagedestroy($source);
			imagedestroy($new_image);

			return array('data' => $image_data, 'mime' => $mime_type);
		};

		// Convert logo to base64 for PDF compatibility (with optimization)
		if (!empty($logo_path) && file_exists($logo_path)) {
			$resized = $resize_image_for_pdf($logo_path, 200, 100, 85);
			if ($resized !== false) {
				$logo_base64 = 'data:' . $resized['mime'] . ';base64,' . base64_encode($resized['data']);
			} else {
				// Fallback: use original image if resize fails
				$image_data = file_get_contents($logo_path);
				$image_info = getimagesize($logo_path);
				if ($image_info !== false) {
					$mime_type = $image_info['mime'];
					// Limit size to 500KB
					if (strlen($image_data) < 500000) {
						$logo_base64 = 'data:' . $mime_type . ';base64,' . base64_encode($image_data);
					}
				}
			}
		}

		// Get barcode and convert to base64 for PDF
		$barcode_base64 = '';
		$barcode_file_path = '';

		// First, try to get barcode path from order table
		if (!empty($order->barcode_path)) {
			$barcode_file_path = FCPATH . ltrim($order->barcode_path, '/');
			if (file_exists($barcode_file_path)) {
				$barcode_url = base_url($order->barcode_path);
			}
		}

		// If not found, try to get from barcode_url
		if (empty($barcode_file_path) && !empty($barcode_url)) {
			// Extract relative path from URL
			$barcode_relative = str_replace(base_url(), '', $barcode_url);
			$barcode_relative = ltrim($barcode_relative, '/');
			$barcode_file_path = FCPATH . $barcode_relative;

			// If file doesn't exist, try to get from database
			if (!file_exists($barcode_file_path)) {
				if ($label_id) {
					$label_row = $this->Pdf_model->get_shipping_label($shipping_number)->row();
					if (!empty($label_row->barcode_url)) {
						$barcode_file_path = FCPATH . ltrim($label_row->barcode_url, '/');
						$barcode_url = base_url($label_row->barcode_url);
					}
				}
			}
		}

		// Convert barcode to base64 for PDF
		if (!empty($barcode_file_path) && file_exists($barcode_file_path)) {
			$barcode_data = file_get_contents($barcode_file_path);
			if ($barcode_data !== false) {
				$barcode_base64 = 'data:image/png;base64,' . base64_encode($barcode_data);
			}
		}

		// Get logo absolute file path (already have logo_path from above)
		$logo_file_path = '';
		if (!empty($logo_path) && file_exists($logo_path)) {
			$logo_file_path = $logo_path;
		}

		// Prepare data for shipping label
		$label_data = array(
			'order' => $order,
			'items' => $items_arr,
			'address' => !empty($address_arr) ? $address_arr[0] : null,
			'order_type_label' => $order_type_label,
			'logo_url' => $logo_url, // Use URL for HTML preview
			'logo_file_path' => $logo_file_path, // Absolute file path for PDF
			'logo_base64' => $logo_base64, // Base64 for PDF
			'shipping_number' => $shipping_number,
			'barcode_url' => $barcode_url, // URL for HTML preview
			'barcode_file_path' => $barcode_file_path, // Absolute file path for PDF
			'barcode_base64' => $barcode_base64 // Base64 for PDF
		);

		// Start output buffering to prevent any output before headers
		ob_start();

		// Generate PDF - use fresh instance in bulk to avoid dompdf state bleeding between renders
		// (reusing the same instance causes corrupted layout in 2nd, 3rd, etc. labels)
		$this->load->library('pdf');
		if ($mode === 'bulk') {
			$this->pdf = new Pdf();
		}
		$this->pdf->set_option('isRemoteEnabled', TRUE);

		// Suppress deprecation warnings from dompdf HTML5 parser
		$old_error_reporting = error_reporting();
		error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

		// Use kirtiBook design - fetch shipping label HTML from model
		$address_obj = !empty($address_arr) ? $address_arr[0] : null;

		// Embed CSS inline for PDF compatibility (PDF libraries don't load external CSS files)
		$html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>';
		// Bootstrap CSS (minified - include key styles for PDF)
		if (file_exists(FCPATH . 'assets/pdf/bootstrap.min.css')) {
			$html .= file_get_contents(FCPATH . 'assets/pdf/bootstrap.min.css');
		}
		// Custom A5 CSS
		if (file_exists(FCPATH . 'assets/pdf/cutsom-a5.css')) {
			$html .= file_get_contents(FCPATH . 'assets/pdf/cutsom-a5.css');
		}
		$html .= '</style></head><body>';

		$label_type = $is_3rd_party ? '3rd_party' : 'self';
		$logo_to_pass = !empty($logo_base64) ? $logo_base64 : (!empty($logo_file_path) ? $logo_file_path : $logo_url);
		$barcode_to_pass = !empty($barcode_base64) ? $barcode_base64 : (!empty($barcode_file_path) ? $barcode_file_path : $barcode_url);
		$html .= $this->Pdf_model->fetch_shipping_label($shipping_number, $order, $items_arr, $address_obj, $order_type_label, $logo_to_pass, $barcode_to_pass, $label_type, $unique_ship_order_id);

		$html .= '</body></html>';

		// Generate PDF
		$this->pdf->set_paper("A4", "portrait");

		// Clear any output that might have been generated
		ob_clean();

		// Use the same upload pattern as images
		$this->load->helper('common');
		$this->config->load('upload');
		$uploadCfg = $this->config->item('shipping_label_upload');
		$vendor_folder = get_vendor_domain_folder();
		$date_folder = date('Y_m_d');

		// Build upload path using the same pattern as textbook images
		$upload_path = rtrim($uploadCfg['base_root'], '/') . '/'
			. $vendor_folder . '/'
			. trim($uploadCfg['relative_dir'], '/') . '/'
			. $date_folder . '/';

		// Create directory if it doesn't exist (with proper permissions)
		if (!is_dir($upload_path)) {
			@mkdir($upload_path, 0775, true);
		}

		// Fallback to FCPATH if upload_path cannot be created
		if (!is_dir($upload_path)) {
			$upload_path = FCPATH . trim($uploadCfg['relative_dir'], '/') . '/' . $date_folder . '/';
			if (!is_dir($upload_path)) {
				@mkdir($upload_path, 0775, true);
			}
		}

		// Delete old shipping labels for this order if they exist
		if (!empty($order->shipping_label)) {
			// Get old file path
			$old_relative_path = $order->shipping_label;
			$old_path_parts = explode('/', str_replace('\\', '/', $old_relative_path));
			$old_date_folder = isset($old_path_parts[2]) ? $old_path_parts[2] : date('Y_m_d');
			$old_filename = end($old_path_parts);

			// Build old file path
			$old_file_path = rtrim($uploadCfg['base_root'], '/') . '/'
				. $vendor_folder . '/'
				. trim($uploadCfg['relative_dir'], '/') . '/'
				. $old_date_folder . '/'
				. $old_filename;

			// Delete old file if it exists
			if (file_exists($old_file_path)) {
				@unlink($old_file_path);
			}

			// Also try to delete any other shipping labels for this order (in case there are multiple)
			$old_pattern = $upload_path . 'shipping_label_' . $order_no . '_*.pdf';
			$old_files = glob($old_pattern);
			if ($old_files) {
				foreach ($old_files as $old_file) {
					if (file_exists($old_file)) {
						@unlink($old_file);
					}
				}
			}
		}

		// Generate PDF filename
		$pdf_filename = 'shipping_label_' . $order_no . '_' . time() . '.pdf';
		$pdf_path = $upload_path . $pdf_filename;

		try {
			$this->pdf->set_option('isHtml5ParserEnabled', TRUE);
			$this->pdf->load_html($html);
			$this->pdf->render();

			// Get PDF output
			$pdf_output = $this->pdf->output();
			file_put_contents($pdf_path, $pdf_output);
		} catch (Exception $e) {
			// If HTML5 parser fails, try without it
			error_reporting($old_error_reporting);
			$this->pdf = new Pdf(); // Reinitialize PDF object
			$this->pdf->set_paper("A4", "portrait");
			$this->pdf->set_option('isHtml5ParserEnabled', FALSE);
			$this->pdf->load_html($html);
			$this->pdf->render();

			// Get PDF output
			$pdf_output = $this->pdf->output();
			file_put_contents($pdf_path, $pdf_output);
		}

		// Restore original error reporting
		error_reporting($old_error_reporting);

		// Store relative path in database (same pattern as images)
		$relative_path = 'uploads/shipping_labels/' . $date_folder . '/' . $pdf_filename;

		// Get relative barcode path for order table (get directly from database)
		// Barcode should be generated against ship_order_id, so check with that
		$barcode_relative_path = '';
		if ($label_id) {
			$label_row = $this->Pdf_model->get_shipping_label($shipping_number)->row();
			if (!empty($label_row->barcode_url)) {
				$barcode_relative_path = $label_row->barcode_url; // Already a relative path
			}
		} elseif (!empty($barcode_url)) {
			$barcode_relative_path = str_replace(base_url(), '', $barcode_url);
			$barcode_relative_path = ltrim($barcode_relative_path, '/');
		}

		// Update order with shipping label, unique shipping ID, and barcode path
		$order_update_data = array(
			'shipping_label' => $relative_path,
			'ship_order_id' => $unique_ship_order_id,
		);

		// Only set courier to manual if not already set (preserve 3rd party!)
		if (empty($order->courier)) {
			$order_update_data['courier'] = 'manual';
		}

		// Add barcode_path if we have it
		if (!empty($barcode_relative_path)) {
			$order_update_data['barcode_path'] = $barcode_relative_path;
		}

		$this->db->where('id', $order_id);
		$this->db->update('tbl_order_details', $order_update_data);

		// Add timeline entry for shipping label generation
		$this->db->insert('tbl_order_status', array(
			'order_id' => $order_id,
			'user_id' => isset($this->current_vendor['id']) ? $this->current_vendor['id'] : 0,
			'product_id' => 0,
			'status_title' => 'Shipping Label Generated',
			'status_desc' => 'Shipping label has been generated and is ready for download',
			'created_at' => date('Y-m-d H:i:s')
		));

		// Update vendor_shipping_label table with label URL if label_id exists and table exists
		if ($label_id && $this->db->table_exists('vendor_shipping_label')) {
			$this->db->where('id', $label_id);
			$this->db->update('vendor_shipping_label', array(
				'label_url' => $relative_path
			));
		}

		// End output buffering
		ob_end_clean();

		// For bulk mode, just return the relative path (no redirect/flash)
		if ($mode === 'bulk') {
			return $relative_path;
		}

		// Set success message and redirect back to order view (page will auto-reload)
		$this->session->set_flashdata('success', 'Shipping label generated successfully.');
		redirect($this->orders_view_url($order_no, isset($order->type_order) ? $order->type_order : ''));
	}

	/**
	 * Download shipping label for an order
	 *
	 * @param	string	$order_no	Order unique ID
	 * @return	void
	 */
	public function download_shipping_label($order_no)
	{
		// Get order details
		$order_data = $this->Order_model->get_order($order_no);

		if (!$order_data) {
			show_error('Order not found', 404);
			return;
		}

		$order = $order_data[0];

		$force_regenerate = $this->input->get('regenerate') || $this->input->get('force');
		$needs_regenerate = $force_regenerate || empty($order->shipping_label);

		$this->load->helper('common');
		$this->config->load('upload');
		$uploadCfg = $this->config->item('shipping_label_upload');
		$vendor_folder = get_vendor_domain_folder();

		// Check if existing label file is missing or stale
		if (!$needs_regenerate && !empty($order->shipping_label)) {
			$relative_path = $order->shipping_label;
			$path_parts = explode('/', str_replace('\\', '/', $relative_path));
			$date_folder = isset($path_parts[2]) ? $path_parts[2] : date('Y_m_d');
			$filename = end($path_parts);

			$check_file = rtrim($uploadCfg['base_root'], '/') . '/'
				. $vendor_folder . '/'
				. trim($uploadCfg['relative_dir'], '/') . '/'
				. $date_folder . '/'
				. $filename;

			if (!file_exists($check_file)) {
				$check_file = FCPATH . ltrim(str_replace('\\', '/', $relative_path), '/');
			}

			if (!file_exists($check_file)) {
				$needs_regenerate = true;
			} else {
				// If existing PDF has corrupted '????', regenerate it to clean name
				$pdf_raw = @file_get_contents($check_file);
				if ($pdf_raw !== false && strpos($pdf_raw, '????') !== false) {
					$needs_regenerate = true;
				} elseif (!empty($order->awb_no)) {
					// If order has an AWB assigned, verify the existing PDF contains this AWB
					if ($pdf_raw !== false) {
						$has_awb = (stripos($pdf_raw, $order->awb_no) !== false);
						if (!$has_awb) {
							if (preg_match_all('/stream[\r\n]+(.*?)[\r\n]+endstream/s', $pdf_raw, $matches)) {
								foreach ($matches[1] as $st) {
									$uncompressed = @gzuncompress($st);
									if ($uncompressed !== false && stripos($uncompressed, $order->awb_no) !== false) {
										$has_awb = true;
										break;
									}
								}
							}
						}
						if (!$has_awb) {
							$needs_regenerate = true;
						}
					}
				}
			}
		}

		// If shipping label not yet generated or is stale, regenerate it on-the-fly
		if ($needs_regenerate) {
			$generated_path = $this->generate_shipping_label($order_no, 'bulk');
			if ($generated_path) {
				$order_data = $this->Order_model->get_order($order_no);
				$order = $order_data[0];
			}
		}

		if (empty($order->shipping_label)) {
			$this->session->set_flashdata('error', 'Shipping label not found. Please generate it first.');
			redirect($this->orders_view_url($order_no, isset($order->type_order) ? $order->type_order : ''));
			return;
		}

		// Extract date folder from relative path (format: uploads/shipping_labels/2026_02_13/filename.pdf)
		$relative_path = $order->shipping_label;
		$path_parts = explode('/', str_replace('\\', '/', $relative_path));
		$date_folder = isset($path_parts[2]) ? $path_parts[2] : date('Y_m_d');
		$filename = end($path_parts);

		// Build full file path using the same pattern as upload
		$file_path = rtrim($uploadCfg['base_root'], '/') . '/'
			. $vendor_folder . '/'
			. trim($uploadCfg['relative_dir'], '/') . '/'
			. $date_folder . '/'
			. $filename;

		// Fallback to FCPATH if the above path doesn't exist (for backward compatibility)
		if (!file_exists($file_path)) {
			$file_path = FCPATH . ltrim(str_replace('\\', '/', $relative_path), '/');
		}

		if (!file_exists($file_path)) {
			$this->session->set_flashdata('error', 'Shipping label file not found at: ' . $file_path);
			redirect($this->orders_view_url($order_no, isset($order->type_order) ? $order->type_order : ''));
			return;
		}

		// Output PDF - inline display allows instant browser viewing and printing
		$disposition = ($this->input->get('download') == '1') ? 'attachment' : 'inline';
		header('Content-Type: application/pdf');
		header('Content-Disposition: ' . $disposition . '; filename="shipping_label_' . $order_no . '.pdf"');
		header('Content-Length: ' . filesize($file_path));
		readfile($file_path);
		exit;
	}

	/**
	 * Bulk download shipping labels for selected orders (ZIP)
	 *
	 * Expects POST with order_ids[] (tbl_order_details.id values)
	 *
	 * @return void
	 */
	public function bulk_download_shipping_labels()
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			$this->output
				->set_status_header(405)
				->set_content_type('application/json', 'utf-8')
				->set_output(json_encode(['status' => 'error', 'message' => 'Invalid request method.']));
			return;
		}

		$order_ids = $this->input->post('order_ids');

		if (empty($order_ids) || !is_array($order_ids)) {
			$this->output
				->set_status_header(400)
				->set_content_type('application/json', 'utf-8')
				->set_output(json_encode(['status' => 'error', 'message' => 'No orders selected for bulk shipping label download.']));
			return;
		}

		// Normalize and limit order IDs to avoid very heavy queries
		$order_ids = array_map('intval', (array) $order_ids);
		$order_ids = array_slice($order_ids, 0, 100);

		// Fetch orders ensuring they belong to current vendor
		$vendor_id = isset($this->current_vendor['id']) ? (int) $this->current_vendor['id'] : 0;

		$orders = $this->db->select('td.id, td.order_unique_id, td.shipping_label, td.order_status, td.courier, td.awb_no, td.third_party_provider, td.ship_order_id')
			->from('tbl_order_details td')
			->where_in('td.id', $order_ids)
			->get()
			->result();

		if (empty($orders)) {
			$this->output
				->set_status_header(404)
				->set_content_type('application/json', 'utf-8')
				->set_output(json_encode(['status' => 'error', 'message' => 'Selected orders not found.']));
			return;
		}


		if (!class_exists('ZipArchive')) {
			$this->output
				->set_status_header(500)
				->set_content_type('application/json', 'utf-8')
				->set_output(json_encode(['status' => 'error', 'message' => 'ZIP extension is not enabled on the server.']));
			return;
		}

		$this->load->helper('common');
		$this->config->load('upload');
		$uploadCfg = $this->config->item('shipping_label_upload');
		$vendor_folder = get_vendor_domain_folder();

		$zip = new ZipArchive();
		$tmp_dir = sys_get_temp_dir();
		$zip_filename = 'shipping_labels_' . date('Ymd_His') . '.zip';
		$zip_path = rtrim($tmp_dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $zip_filename;

		if ($zip->open($zip_path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
			$this->session->set_flashdata('error', 'Unable to create ZIP file.');
			$this->output
				->set_status_header(500)
				->set_content_type('application/json', 'utf-8')
				->set_output(json_encode(['status' => 'error', 'message' => 'Unable to create ZIP file.']));
			return;
		}

		$added_files = 0;

		foreach ($orders as $order) {
			// Allow processing and ready for shipment status orders
			if (!in_array($order->order_status, ['2', 2, '6', 6])) {
				continue;
			}

			$file_path = '';
			$needs_generate = empty($order->shipping_label);

			if (!$needs_generate) {
				// Build full file path exactly like download_shipping_label() - with FCPATH fallback
				$relative_path = $order->shipping_label; // uploads/shipping_labels/2026_02_13/filename.pdf
				$path_parts = explode('/', str_replace('\\', '/', $relative_path));
				$date_folder = isset($path_parts[2]) ? $path_parts[2] : date('Y_m_d');
				$filename = end($path_parts);

				$file_path = rtrim($uploadCfg['base_root'], '/') . '/'
					. $vendor_folder . '/'
					. trim($uploadCfg['relative_dir'], '/') . '/'
					. $date_folder . '/'
					. $filename;

				// Fallback to FCPATH if the above path doesn't exist
				if (!file_exists($file_path)) {
					$file_path = FCPATH . ltrim(str_replace('\\', '/', $relative_path), '/');
				}

				// If file is missing on disk or has '????', regenerate it
				if (!file_exists($file_path)) {
					$needs_generate = true;
				} else {
					$content = @file_get_contents($file_path);
					if ($content !== false && strpos($content, '????') !== false) {
						$needs_generate = true;
					}
				}
			}

			// If file is missing on disk or needs generating/regenerating
			if ($needs_generate) {
				$new_rel = $this->generate_shipping_label($order->order_unique_id, 'bulk');
				if ($new_rel) {
					$order->shipping_label = $new_rel;
					$path_parts = explode('/', str_replace('\\', '/', $new_rel));
					$date_folder = isset($path_parts[2]) ? $path_parts[2] : date('Y_m_d');
					$filename = end($path_parts);

					$file_path = rtrim($uploadCfg['base_root'], '/') . '/'
						. $vendor_folder . '/'
						. trim($uploadCfg['relative_dir'], '/') . '/'
						. $date_folder . '/'
						. $filename;

					if (!file_exists($file_path)) {
						$file_path = FCPATH . ltrim(str_replace('\\', '/', $new_rel), '/');
					}
				} else {
					// Fallback: re-fetch fresh row for this order
					$refetched = $this->Order_model->get_order($order->order_unique_id);
					if ($refetched && !empty($refetched[0]->shipping_label)) {
						$file_path = FCPATH . ltrim(str_replace('\\', '/', $refetched[0]->shipping_label), '/');
					}
				}
			}

			if (!empty($file_path) && file_exists($file_path)) {
				$content = @file_get_contents($file_path);
				if ($content !== false) {
					$zip_name_in_archive = 'shipping_label_' . $order->order_unique_id . '.pdf';
					$zip->addFromString($zip_name_in_archive, $content);
					$added_files++;
				}
			}
		}

		$zip->close();

		if ($added_files === 0 || !file_exists($zip_path)) {
			if (file_exists($zip_path)) {
				@unlink($zip_path);
			}
			$this->output
				->set_status_header(400)
				->set_content_type('application/json', 'utf-8')
				->set_output(json_encode(['status' => 'error', 'message' => 'No shipping labels found for selected orders.']));
			return;
		}

		// Clear any output buffer before sending binary - prevents ZIP corruption
		if (ob_get_level()) {
			ob_end_clean();
		}

		// Output ZIP (same pattern as single download: headers + readfile)
		header('Content-Type: application/zip');
		header('Content-Disposition: attachment; filename="' . $zip_filename . '"');
		header('Content-Length: ' . filesize($zip_path));

		readfile($zip_path);
		@unlink($zip_path);
		exit;
	}

	/**
	 * Test shipping label view for design purposes (HTML preview, not PDF)
	 *
	 * @param	string	$order_no	Order unique ID
	 * @return	void
	 */
	public function test_shipping_label($order_no)
	{
		// Increase memory limit for PDF generation
		ini_set('memory_limit', '256M');

		// Get order details
		$order_data = $this->Order_model->get_order($order_no);

		if (!$order_data) {
			show_error('Order not found', 404);
			return;
		}

		$order = $order_data[0];
		$order_id = $order->id;

		// Get order items
		$items_arr = $this->db->select('*')
			->from('tbl_order_items')
			->where('order_id', $order_id)
			->order_by('id', 'ASC')
			->get()
			->result();

		// Get order address
		$address_arr = $this->db->select('*')
			->from('tbl_order_address')
			->where('order_id', $order_id)
			->order_by('id', 'ASC')
			->limit(1)
			->get()
			->result();

		// When deliver at school/branch: if address is empty, build from school/branch in order items
		$addr_obj = !empty($address_arr) ? $address_arr[0] : null;
		$addr_empty = !$addr_obj || (empty($addr_obj->address) && empty($addr_obj->city) && empty($addr_obj->state) && empty($addr_obj->pincode));
		if ($addr_empty && !empty($items_arr)) {
			foreach ($items_arr as $oi) {
				if (!empty($oi->branch_id)) {
					$br = $this->db->select('sb.branch_name, sb.address, sb.pincode, s.school_name, c.name as city_name, st.name as state_name')
						->from('erp_school_branches sb')
						->join('erp_schools s', 's.id = sb.school_id', 'left')
						->join('cities c', 'c.id = sb.city_id', 'left')
						->join('states st', 'st.id = sb.state_id', 'left')
						->where('sb.id', (int) $oi->branch_id)
						->limit(1)->get()->row();
					if ($br) {
						$addr_obj = $addr_obj ?: new stdClass();
						$addr_obj->name = $order->user_name;
						$addr_obj->mobile_no = $order->user_phone;
						$addr_obj->address = $br->branch_name . (!empty($br->school_name) ? ' (' . $br->school_name . ')' : '') . (!empty($br->address) ? ', ' . $br->address : '');
						$addr_obj->city = !empty($br->city_name) ? $br->city_name : '';
						$addr_obj->state = !empty($br->state_name) ? $br->state_name : '';
						$addr_obj->country = 'India';
						$addr_obj->pincode = !empty($br->pincode) ? $br->pincode : '';
						$address_arr = array($addr_obj);
						break;
					}
				} elseif (!empty($oi->school_id)) {
					$sch = $this->db->select('s.school_name, s.address, s.pincode, c.name as city_name, st.name as state_name')
						->from('erp_schools s')
						->join('cities c', 'c.id = s.city_id', 'left')
						->join('states st', 'st.id = s.state_id', 'left')
						->where('s.id', (int) $oi->school_id)
						->limit(1)->get()->row();
					if ($sch) {
						$addr_obj = $addr_obj ?: new stdClass();
						$addr_obj->name = $order->user_name;
						$addr_obj->mobile_no = $order->user_phone;
						$addr_obj->address = $sch->school_name . (!empty($sch->address) ? ', ' . $sch->address : '');
						$addr_obj->city = !empty($sch->city_name) ? $sch->city_name : '';
						$addr_obj->state = !empty($sch->state_name) ? $sch->state_name : '';
						$addr_obj->country = 'India';
						$addr_obj->pincode = !empty($sch->pincode) ? $sch->pincode : '';
						$address_arr = array($addr_obj);
						break;
					}
				}
			}
		}

		// Get vendor logo - use URL directly for HTML preview (no need for base64)
		$this->load->helper('common');
		$logo_url = get_simple_vendor_logo_url();

		// Determine order type (bookset, individual, or uniform)
		$order_type_label = 'Individual';
		$has_bookset = false;
		$has_uniform = false;

		foreach ($items_arr as $item) {
			// Check order_type field in tbl_order_items
			if (isset($item->order_type)) {
				if ($item->order_type == 'bookset' || $item->order_type == 'package') {
					$has_bookset = true;
					break; // Found bookset, no need to check further
				} elseif ($item->order_type == 'uniform') {
					$has_uniform = true;
				}
			}
		}

		if ($has_bookset) {
			$order_type_label = 'Bookset';
		} elseif ($has_uniform) {
			$order_type_label = 'Uniform';
		} else {
			$order_type_label = 'Individual';
		}

		// Use order_unique_id as shipping number for consistency
		$shipping_number = $order_no;

		// Get barcode URL if it exists in order
		$barcode_url = '';
		if (!empty($order->barcode_path)) {
			$barcode_url = base_url($order->barcode_path);
		} else {
			// Try to get from vendor_shipping_label
			$shipping_label = $this->Pdf_model->get_shipping_label($shipping_number);
			if ($shipping_label->num_rows() > 0) {
				$label_row = $shipping_label->row();
				if (!empty($label_row->barcode_url)) {
					$barcode_url = base_url($label_row->barcode_url);
				}
			}
		}

		// Use kirtiBook design - fetch shipping label HTML from model
		$address_obj = !empty($address_arr) ? $address_arr[0] : null;

		// For HTML preview, use external CSS links
		$html = '<link rel="stylesheet" href="' . base_url() . 'assets/pdf/bootstrap.min.css">';
		$html .= '<link rel="stylesheet" href="' . base_url() . 'assets/pdf/cutsom-a5.css">';
		$is_tp_test = (!empty($order->courier) && in_array($order->courier, array('3rd_party', 'velocity', 'bigship', 'shiprocket'))) || !empty($order->third_party_provider) || !empty($order->awb_no);
		$label_type_test = $is_tp_test ? '3rd_party' : 'self';
		$ship_id_test = !empty($order->ship_order_id) ? $order->ship_order_id : null;
		$html .= $this->Pdf_model->fetch_shipping_label($shipping_number, $order, $items_arr, $address_obj, $order_type_label, $logo_url, $barcode_url, $label_type_test, $ship_id_test);

		echo $html;
	}

	/**
	 * Test barcode generation and shipping label functionality
	 * 
	 * @param	string	$order_no	Order unique ID (optional)
	 * @return	void
	 */
	public function test_barcode($order_no = '')
	{
		// Increase memory limit for PDF generation
		ini_set('memory_limit', '256M');

		echo "<h1>Barcode Generation Test</h1>";
		echo "<hr>";

		// Test 1: Check if Pdf_model is loaded
		echo "<h2>Test 1: Model Loading</h2>";
		if (isset($this->Pdf_model)) {
			echo "✓ Pdf_model is loaded<br>";
		} else {
			echo "✗ Pdf_model is NOT loaded<br>";
			return;
		}

		// Test 2: Check if QR code library is available
		echo "<h2>Test 2: QR Code Library</h2>";
		if (class_exists('Endroid\QrCode\QrCode')) {
			echo "✓ Endroid QR Code class is available<br>";
		} else {
			echo "✗ Endroid QR Code class is NOT available<br>";
			echo "Trying to load autoload...<br>";
			require_once APPPATH . 'vendor/autoload.php';
			if (class_exists('Endroid\QrCode\QrCode')) {
				echo "✓ QR Code library loaded successfully<br>";
			} else {
				echo "✗ Failed to load QR Code library<br>";
				return;
			}
		}

		// Test 3: Generate a test QR code using the actual upload path
		echo "<h2>Test 3: QR Code Generation & Upload</h2>";
		$test_code = 'TEST' . date('YmdHis');
		try {
			require_once APPPATH . 'vendor/autoload.php';

			$qrCode = \Endroid\QrCode\QrCode::create($test_code)
				->setSize(300)
				->setMargin(10);

			$writer = new \Endroid\QrCode\Writer\PngWriter();
			$result = $writer->write($qrCode);
			$barcode = $result->getString();

			if ($barcode) {
				echo "✓ Barcode generated successfully for code: $test_code<br>";
				echo "Barcode size: " . strlen($barcode) . " bytes<br>";

				// Use the same path structure as Pdf_model (main folder, not vendor-specific)
				$date_folder = date('Y_m_d');
				$relative_dir = 'uploads/vendor_picqer_barcode/';

				// Full upload path (absolute) - main folder, not vendor-specific
				$upload_path = FCPATH . trim($relative_dir, '/') . '/'
					. $date_folder . '/';

				echo "<br><strong>Upload Path Details:</strong><br>";
				echo "FCPATH: " . FCPATH . "<br>";
				echo "Relative Dir: $relative_dir<br>";
				echo "Date Folder: $date_folder<br>";
				echo "Full Upload Path: $upload_path<br>";

				// Check if directory exists
				if (!is_dir($upload_path)) {
					echo "⚠ Directory does not exist. Attempting to create...<br>";

					// Try to create directory structure step by step
					$dirs_to_create = array();
					$current_path = $upload_path;
					while (!is_dir($current_path) && $current_path !== FCPATH && $current_path !== '/') {
						$dirs_to_create[] = $current_path;
						$current_path = dirname($current_path);
					}
					$dirs_to_create = array_reverse($dirs_to_create);

					$created = false;
					foreach ($dirs_to_create as $dir) {
						if (!is_dir($dir)) {
							if (@mkdir($dir, 0775, true)) {
								echo "✓ Created directory: $dir<br>";
								$created = true;
							} else {
								$last_error = error_get_last();
								$error_msg = $last_error && isset($last_error['message']) ? $last_error['message'] : 'Unknown error';
								echo "✗ Failed to create directory: $dir<br>";
								echo "Error: $error_msg<br>";
								break;
							}
						}
					}

					if ($created && is_dir($upload_path)) {
						echo "✓ Directory structure created successfully<br>";
					} else {
						echo "<br><strong>Directory Creation Debug:</strong><br>";
						$parent_dir = dirname($upload_path);
						echo "Parent dir: $parent_dir<br>";
						echo "Parent dir exists: " . (is_dir($parent_dir) ? "Yes" : "No") . "<br>";
						if (is_dir($parent_dir)) {
							echo "Parent dir writable: " . (is_writable($parent_dir) ? "Yes" : "No") . "<br>";
							echo "Parent dir permissions: " . substr(sprintf('%o', fileperms($parent_dir)), -4) . "<br>";
						}
					}
				} else {
					echo "✓ Directory exists<br>";
				}

				// Check if directory is writable
				if (is_dir($upload_path)) {
					echo "Directory is writable: " . (is_writable($upload_path) ? "Yes" : "No") . "<br>";
					if (!is_writable($upload_path)) {
						echo "Directory permissions: " . substr(sprintf('%o', fileperms($upload_path)), -4) . "<br>";
						echo "⚠ Warning: Directory exists but is not writable. You may need to set permissions manually.<br>";
					}
				}

				// Use test code as filename (like order number)
				$test_file_name = $test_code . '.png';
				$test_pngAbsoluteFilePath = $upload_path . $test_file_name;
				$test_relative_path = trim($relative_dir, '/') . '/'
					. $date_folder . '/'
					. $test_file_name;

				echo "<br><strong>File Details:</strong><br>";
				echo "Absolute File Path: $test_pngAbsoluteFilePath<br>";
				echo "Relative Path (for DB): $test_relative_path<br>";

				// Try to save the file
				$write_result = @file_put_contents($test_pngAbsoluteFilePath, $barcode);
				if ($write_result !== false) {
					echo "✓ File write returned: $write_result bytes written<br>";
				} else {
					echo "✗ File write failed. Error: " . (error_get_last() ? error_get_last()['message'] : 'Unknown error') . "<br>";
				}

				// Check if file exists
				if (file_exists($test_pngAbsoluteFilePath)) {
					$file_size = filesize($test_pngAbsoluteFilePath);
					echo "✓ Test barcode file exists!<br>";
					echo "File size: $file_size bytes<br>";
					echo "File path: $test_relative_path<br>";
					echo "<br><img src='" . base_url($test_relative_path) . "' alt='Test Barcode' style='max-width:400px; border:1px solid #ccc;'><br>";
					echo "<br><strong>File URL:</strong> <a href='" . base_url($test_relative_path) . "' target='_blank'>" . base_url($test_relative_path) . "</a><br>";
				} else {
					echo "✗ Test barcode file does NOT exist after write attempt<br>";
					echo "Attempted path: $test_pngAbsoluteFilePath<br>";
					echo "<br><strong>⚠ Permission Issue Detected:</strong><br>";
					echo "The uploads directory exists but is not writable. You need to manually create the directory structure with proper permissions.<br>";
					echo "<br><strong>Solution:</strong><br>";
					echo "Please run these commands on your server (via SSH or file manager):<br>";
					echo "<code>mkdir -p " . dirname($upload_path) . "<br>";
					echo "chmod 775 " . dirname($upload_path) . "<br>";
					echo "mkdir -p $upload_path<br>";
					echo "chmod 775 $upload_path</code><br>";
					echo "<br>Or create the directory manually:<br>";
					echo "<code>" . dirname($upload_path) . "</code><br>";
					echo "with permissions 775 or 777<br>";
				}
			} else {
				echo "✗ Barcode generation returned empty<br>";
			}
		} catch (Exception $e) {
			echo "✗ Error generating barcode: " . $e->getMessage() . "<br>";
			echo "Stack trace: " . $e->getTraceAsString() . "<br>";
		}

		// Test 4: Test with actual order if provided
		if (!empty($order_no)) {
			echo "<h2>Test 4: Order Barcode Generation</h2>";
			$order_data = $this->Order_model->get_order($order_no);

			if ($order_data && !empty($order_data[0])) {
				$order = $order_data[0];
				$order_id = $order->id;
				$shipping_number = $order_no;

				echo "Order ID: $order_id<br>";
				echo "Order Number: $order_no<br>";
				echo "Shipping Number: $shipping_number<br>";

				// Check if vendor_shipping_label table exists
				$table_exists = $this->db->table_exists('vendor_shipping_label');
				echo "Vendor Shipping Label Table Exists: " . ($table_exists ? "Yes" : "No") . "<br>";

				// Check if shipping label exists
				$shipping_label = $this->Pdf_model->get_shipping_label($shipping_number);
				$label_id = null;

				if ($table_exists && $shipping_label->num_rows() > 0) {
					$label_row = $shipping_label->row();
					$label_id = $label_row->id;
					echo "✓ Shipping label found in database (ID: $label_id)<br>";

					if (!empty($label_row->barcode_url)) {
						// Check if path is correct (should start with 'uploads/vendor_picqer_barcode/')
						$needs_regeneration = false;
						if (strpos($label_row->barcode_url, 'uploads/vendor_picqer_barcode/') !== 0) {
							echo "⚠ Barcode URL has incorrect path format: " . $label_row->barcode_url . "<br>";
							echo "Regenerating with correct path...<br>";
							$needs_regeneration = true;
						} else {
							echo "✓ Barcode URL exists: " . $label_row->barcode_url . "<br>";
							// Check if file actually exists
							$this->config->load('upload');
							$uploadCfg = $this->config->item('picqer_barcode_upload');
							if (empty($uploadCfg)) {
								$textbookCfg = $this->config->item('textbook_upload');
								$uploadCfg = array(
									'base_root' => $textbookCfg['base_root'],
									'relative_dir' => 'uploads/vendor_picqer_barcode/'
								);
							}
							// Check file existence - barcodes are now in main folder (not vendor-specific)
							$full_path = FCPATH . ltrim($label_row->barcode_url, '/');
							if (!file_exists($full_path)) {
								echo "⚠ Barcode file does not exist at: $full_path<br>";
								echo "Regenerating...<br>";
								$needs_regeneration = true;
							}
						}

						if ($needs_regeneration) {
							$this->Pdf_model->get_picqer_barcode($shipping_number, $label_id, 'barcode_url');
							$updated_label = $this->Pdf_model->get_shipping_label($shipping_number)->row();
							if (!empty($updated_label->barcode_url)) {
								echo "✓ Barcode regenerated and saved: " . $updated_label->barcode_url . "<br>";
								// Update order table
								$this->db->where('id', $order_id);
								$this->db->update('tbl_order_details', array(
									'barcode_path' => $updated_label->barcode_url
								));
								echo "✓ Barcode path updated in order table<br>";
								$label_row->barcode_url = $updated_label->barcode_url;
							}
						}

						if (!empty($label_row->barcode_url)) {
							echo "<img src='" . base_url($label_row->barcode_url) . "' alt='Order Barcode' style='max-width:400px;'><br>";
						}
					} else {
						echo "⚠ Barcode URL is empty, generating new barcode...<br>";
						$this->Pdf_model->get_picqer_barcode($shipping_number, $label_id, 'barcode_url');
						$updated_label = $this->Pdf_model->get_shipping_label($shipping_number)->row();
						if (!empty($updated_label->barcode_url)) {
							echo "✓ Barcode generated and saved: " . $updated_label->barcode_url . "<br>";
							// Update order table
							$this->db->where('id', $order_id);
							$this->db->update('tbl_order_details', array(
								'barcode_path' => $updated_label->barcode_url
							));
							echo "✓ Barcode path saved to order table<br>";
							echo "<img src='" . base_url($updated_label->barcode_url) . "' alt='Order Barcode' style='max-width:400px;'><br>";
						}
					}
				} else {
					if (!$table_exists) {
						echo "⚠ vendor_shipping_label table does not exist. Generating barcode directly...<br>";
					} else {
						echo "⚠ Shipping label not found, creating new entry...<br>";
					}

					$vendor_id = isset($order->vendor_id) ? $order->vendor_id : (isset($this->current_vendor['id']) ? $this->current_vendor['id'] : null);

					if ($table_exists) {
						$label_id = $this->Pdf_model->add_shipping_label($shipping_number, $vendor_id, $shipping_number);

						if ($label_id) {
							echo "✓ Shipping label created (ID: $label_id)<br>";
							$this->Pdf_model->get_picqer_barcode($shipping_number, $label_id, 'barcode_url');
							$updated_label = $this->Pdf_model->get_shipping_label($shipping_number)->row();
							if (!empty($updated_label->barcode_url)) {
								echo "✓ Barcode generated and saved: " . $updated_label->barcode_url . "<br>";
								echo "<img src='" . base_url($updated_label->barcode_url) . "' alt='Order Barcode' style='max-width:400px;'><br>";

								// Update order with barcode path
								$this->db->where('id', $order_id);
								$this->db->update('tbl_order_details', array(
									'barcode_path' => $updated_label->barcode_url
								));
								echo "✓ Barcode path saved to order table<br>";
							}
						}
					} else {
						// Generate QR code directly without vendor_shipping_label table
						try {
							require_once APPPATH . 'vendor/autoload.php';

							$qrCode = \Endroid\QrCode\QrCode::create($shipping_number)
								->setSize(300)
								->setMargin(10);

							$writer = new \Endroid\QrCode\Writer\PngWriter();
							$result = $writer->write($qrCode);
							$barcode_data = $result->getString();

							// Save to main folder (not vendor-specific): /uploads/vendor_picqer_barcode/{date_folder}/
							$date_folder = date('Y_m_d');
							$relative_dir = 'uploads/vendor_picqer_barcode/';

							$upload_path = FCPATH . trim($relative_dir, '/') . '/'
								. $date_folder . '/';

							if (!is_dir($upload_path)) {
								@mkdir($upload_path, 0775, true);
							}

							$file_name = $shipping_number . ".png";
							$pngAbsoluteFilePath = $upload_path . $file_name;
							$relative_path = trim($relative_dir, '/') . '/'
								. $date_folder . '/'
								. $file_name;

							@file_put_contents($pngAbsoluteFilePath, $barcode_data);
							echo "✓ Barcode generated and saved: " . $relative_path . "<br>";
							echo "<img src='" . base_url($relative_path) . "' alt='Order Barcode' style='max-width:400px;'><br>";

							// Update order with barcode path
							$this->db->where('id', $order_id);
							$this->db->update('tbl_order_details', array(
								'barcode_path' => $relative_path
							));
							echo "✓ Barcode path saved to order table<br>";
						} catch (Exception $e) {
							echo "✗ Error generating barcode: " . $e->getMessage() . "<br>";
						}
					}
				}

				// Check order table for barcode_path
				$this->db->select('barcode_path');
				$this->db->where('id', $order_id);
				$order_check = $this->db->get('tbl_order_details')->row();
				if (!empty($order_check->barcode_path)) {
					echo "✓ Order table has barcode_path: " . $order_check->barcode_path . "<br>";
				} else {
					echo "⚠ Order table does not have barcode_path<br>";
				}
			} else {
				echo "✗ Order not found: $order_no<br>";
			}
		} else {
			echo "<h2>Test 4: Skipped (No order number provided)</h2>";
			echo "To test with an order, use: " . base_url('orders/test_barcode/ORDER_NUMBER') . "<br>";
		}

		// Test 5: Upload configuration
		echo "<h2>Test 5: Upload Configuration</h2>";
		$this->config->load('upload');
		$uploadCfg = $this->config->item('picqer_barcode_upload');

		// Check if config file exists
		$config_file = APPPATH . 'config/upload.php';
		if (file_exists($config_file)) {
			echo "✓ Upload config file exists<br>";
		} else {
			echo "✗ Upload config file NOT found at: $config_file<br>";
		}

		// If picqer config not found, use textbook config as reference
		if (empty($uploadCfg) || !is_array($uploadCfg)) {
			echo "⚠ picqer_barcode_upload config not found, using textbook_upload as reference...<br>";
			$textbookCfg = $this->config->item('textbook_upload');
			if (!empty($textbookCfg) && is_array($textbookCfg)) {
				$uploadCfg = array(
					'base_root' => $textbookCfg['base_root'],
					'relative_dir' => 'uploads/vendor_picqer_barcode/'
				);
				echo "✓ Using fallback config from textbook_upload<br>";
			}
		}

		if ($uploadCfg && !empty($uploadCfg) && is_array($uploadCfg)) {
			echo "✓ Picqer barcode upload config found<br>";
			echo "Relative Dir: " . (isset($uploadCfg['relative_dir']) ? $uploadCfg['relative_dir'] : 'NOT SET') . "<br>";
			echo "Note: Barcodes are saved to main folder (not vendor-specific)<br>";
			echo "<br><strong>Path Information:</strong><br>";
			echo "FCPATH: " . FCPATH . "<br>";

			$date_folder = date('Y_m_d');
			$relative_dir = isset($uploadCfg['relative_dir']) ? $uploadCfg['relative_dir'] : 'uploads/vendor_picqer_barcode/';

			// Use FCPATH directly (main folder, not vendor-specific)
			$upload_path = FCPATH . trim($relative_dir, '/') . '/'
				. $date_folder . '/';
			echo "Full Upload Path: $upload_path<br>";

			if (is_dir($upload_path)) {
				echo "✓ Upload directory exists<br>";
				echo "Directory is writable: " . (is_writable($upload_path) ? "Yes" : "No") . "<br>";
			} else {
				echo "⚠ Upload directory does not exist<br>";
				echo "Attempting to create directory...<br>";
				if (@mkdir($upload_path, 0775, true)) {
					echo "✓ Directory created successfully<br>";
					echo "Directory is writable: " . (is_writable($upload_path) ? "Yes" : "No") . "<br>";
				} else {
					$last_error = error_get_last();
					echo "✗ Failed to create directory<br>";
					if ($last_error) {
						echo "Error: " . $last_error['message'] . "<br>";
					}
					echo "<br><strong>Directory Permission Check:</strong><br>";
					$parent_dir = dirname($upload_path);
					echo "Parent dir: $parent_dir<br>";
					echo "Parent dir exists: " . (is_dir($parent_dir) ? "Yes" : "No") . "<br>";
					if (is_dir($parent_dir)) {
						echo "Parent dir writable: " . (is_writable($parent_dir) ? "Yes" : "No") . "<br>";
						echo "Parent dir permissions: " . substr(sprintf('%o', fileperms($parent_dir)), -4) . "<br>";
					}
					// Check FCPATH itself
					echo "<br>FCPATH exists: " . (is_dir(FCPATH) ? "Yes" : "No") . "<br>";
					if (is_dir(FCPATH)) {
						echo "FCPATH writable: " . (is_writable(FCPATH) ? "Yes" : "No") . "<br>";
						echo "FCPATH permissions: " . substr(sprintf('%o', fileperms(FCPATH)), -4) . "<br>";
					}
					// Check uploads directory
					$uploads_dir = FCPATH . 'uploads/';
					echo "<br>Uploads dir: $uploads_dir<br>";
					echo "Uploads dir exists: " . (is_dir($uploads_dir) ? "Yes" : "No") . "<br>";
					if (is_dir($uploads_dir)) {
						echo "Uploads dir writable: " . (is_writable($uploads_dir) ? "Yes" : "No") . "<br>";
						echo "Uploads dir permissions: " . substr(sprintf('%o', fileperms($uploads_dir)), -4) . "<br>";
					}
				}
			}
		} else {
			echo "✗ Picqer barcode upload config NOT found or is empty<br>";
			echo "Using default path structure...<br>";
			$date_folder = date('Y_m_d');
			$relative_dir = 'uploads/vendor_picqer_barcode/';
			$upload_path = FCPATH . trim($relative_dir, '/') . '/' . $date_folder . '/';
			echo "FCPATH: " . FCPATH . "<br>";
			echo "Default Upload Path: $upload_path<br>";
		}

		echo "<hr>";
		echo "<h2>Test Summary</h2>";
		echo "<p>All tests completed. Check the results above.</p>";
		echo "<p><a href='" . base_url('orders') . "'>Back to Orders</a></p>";
	}



	public function get_active_shipping_providers()
	{
		$providers = $this->db
			->select('provider')
			->from('erp_shipping_providers')
			->where('client_id', $this->current_vendor['id'])
			->where('status', 1)
			->get()
			->result_array();

		echo json_encode([
			'success' => true,
			'providers' => $providers
		]);
	}




	public function get_provider_pickup_addresses()
	{
		header('Content-Type: application/json');

		$provider = strtolower(trim($this->input->post('provider')));
		$client_id = $this->current_vendor['id'];

		if (empty($provider)) {
			return jsonResponse(false, 'Provider is required.');
		}

		if ($provider === 'shiprocket') {
			$this->load->model('Shipping_model');
			$response = $this->Shipping_model->get_shiprocket_pickups($client_id);
			if (!$response['status']) {
				return jsonResponse(false, $response['message']);
			}
			return jsonResponse(true, '', $response['data'] ?? []);
		}

		if ($provider === 'velocity') {

			$row = $this->db->select('pickup_name, pickup_phoneno,
									  pickup_address, pickup_landmark,
									  pickup_city, pickup_state, pickup_pincode')
				->from('erp_shipping_providers')
				->where('client_id', $client_id)
				->where('provider', 'velocity')
				->where('status', 1)
				->limit(1)
				->get()
				->row_array();

			if (!$row) {
				return jsonResponse(false, 'Velocity pickup not configured.');
			}

			$city = ucwords(strtolower(trim($row['pickup_city'] ?? '')));
			$state = ucwords(strtolower(trim($row['pickup_state'] ?? '')));
			$address = trim($row['pickup_address'] ?? '');
			$landmark = trim($row['pickup_landmark'] ?? '');
			$pincode = trim($row['pickup_pincode'] ?? '');
			$name = trim($row['pickup_name'] ?? '');
			$phone = trim($row['pickup_phoneno'] ?? '');

			$full_address = implode(', ', array_filter([
				$name,
				$phone,
				$address,
				$landmark,
				$city,
				$state,
				$pincode
			]));

			return jsonResponse(true, '', [
				[
					'value' => 1,
					'name' => $full_address
				]
			]);
		} elseif ($provider === 'bigship') {
			$this->load->model('shipping_model');
			$response = $this->shipping_model->get_bigship_warehouses($client_id);

			if (!$response['status']) {
				return jsonResponse(false, $response['message']);
			}

			$data = [];
			foreach ($response['data'] as $w) {
				$data[] = [
					'value' => $w['warehouse_id'],
					'name' => $w['warehouse_name'] . ', ' .
						$w['address_line1'] . ', ' .
						$w['address_city'] . ', ' .
						$w['address_state'] . ' - ' .
						$w['address_pincode']
				];
			}

			return jsonResponse(true, '', $data);
		}

		return jsonResponse(true, '', []);
	}

	public function save_third_party_shipping()
	{
		header('Content-Type: application/json');

		$response = function ($status, $message) {
			echo json_encode([
				'status' => $status,
				'message' => $message,
				'csrf' => [
					'name' => $this->security->get_csrf_token_name(),
					'hash' => $this->security->get_csrf_hash()
				]
			]);
			exit;
		};

		$order_unique_id = $this->input->post('order_unique_id', true);
		$third_party_provider = trim($this->input->post('third_party_provider', true));
		$length = (float) $this->input->post('length');
		$breadth = (float) $this->input->post('breadth');
		$height = (float) $this->input->post('height');
		$weight = (float) $this->input->post('weight');
		$schedule_date = $this->input->post('schedule_date', true);
		$from_time = $this->input->post('from_Time', true);
		$to_time = $this->input->post('to_Time', true);
		$pickup_address_id = $this->input->post('pickup_address_id', true);

		if (empty($order_unique_id) || empty($third_party_provider)) {
			$response('400', 'Order ID and provider are required.');
		}

		$provider_row = $this->db->select('id')->from('erp_shipping_providers')
			->where('provider', $third_party_provider)
			->where('client_id', $this->current_vendor['id'])
			->where('status', 1)
			->limit(1)->get()->row();
		if (!$provider_row) {
			$response('400', 'Invalid provider or shipping provider configuration not found.');
		}

		$order = $this->Order_model->get_order($order_unique_id);
		if (empty($order)) {
			$response('400', 'Order not found.');
		}

		$order_data = $order[0];
		$order_id = $order_data->id;

		if ($order_data->order_status != 1) {
			$response('400', 'Order must be in pending status.');
		}


		$this->db->trans_begin();

		try {

			// ===============================
			// DELIVERY ADDRESS (School or Normal)
			// ===============================

			$is_deliver_at_school = (isset($order_data->is_deliver_at_school)
				&& (int) $order_data->is_deliver_at_school === 1);

			$addr_row = null;

			if ($is_deliver_at_school) {

				// Get first order item with branch or school
				$order_item = $this->db->select('branch_id, school_id')
					->from('tbl_order_items')
					->where('order_id', $order_id)
					->limit(1)
					->get()
					->row();

				if ($order_item) {

					// ===============================
					// BRANCH ADDRESS
					// ===============================
					if (!empty($order_item->branch_id)) {

						$addr_row = $this->db->select('
								sb.branch_name as name,
								sb.address,
								sb.pincode,
								c.name as city,
								st.name as state
							')
							->from('erp_school_branches sb')
							->join('cities c', 'c.id = sb.city_id', 'left')
							->join('states st', 'st.id = sb.state_id', 'left')
							->where('sb.id', (int) $order_item->branch_id)
							->limit(1)
							->get()
							->row();
					}
					// ===============================
					// SCHOOL ADDRESS
					// ===============================
					elseif (!empty($order_item->school_id)) {

						$addr_row = $this->db->select('
								s.school_name as name,
								s.address,
								s.pincode,
								c.name as city,
								st.name as state
							')
							->from('erp_schools s')
							->join('cities c', 'c.id = s.city_id', 'left')
							->join('states st', 'st.id = s.state_id', 'left')
							->where('s.id', (int) $order_item->school_id)
							->limit(1)
							->get()
							->row();
					}
				}
			} else {

				// ===============================
				// NORMAL DELIVERY ADDRESS
				// ===============================
				$addr_row = $this->db->select('*')
					->from('tbl_order_address')
					->where('order_id', $order_id)
					->limit(1)
					->get()
					->row();
			}

			// If still empty → fallback error
			if (!$addr_row) {
				throw new Exception('Delivery address not found.');
			}


			$delivery_address_full = '';

			$parts = array_filter([
				$addr_row->address ?? '',
				$addr_row->city ?? '',
				$addr_row->state ?? '',
				$addr_row->pincode ?? '',
				'India'
			]);

			$delivery_address_full = implode(', ', $parts);

			// ===============================
			// UPDATE ORDER DETAILS
			// ===============================
			$update_data = [
				'courier' => '3rd_party',
				'third_party_provider' => $third_party_provider,
				'pkg_length_cm' => $length ?: null,
				'pkg_breadth_cm' => $breadth ?: null,
				'pkg_height_cm' => $height ?: null,
				'pkg_weight_kg' => $weight ?: null
			];

			$this->db->where('id', $order_id);
			$this->db->update('tbl_order_details', $update_data);

			// ===============================
			// THIRD PARTY TABLE
			// ===============================
			if ($this->db->table_exists('tbl_order_third_party_shipping')) {

				$tp_data = [
					'order_id' => $order_id,
					'order_unique_id' => $order_unique_id,
					'order_number' => $order_data->invoice_no ?? null,
					'delivery_address_full' => $delivery_address_full,
					'length_cm' => $length ?: null,
					'breadth_cm' => $breadth ?: null,
					'height_cm' => $height ?: null,
					'weight_kg' => $weight ?: null,
					'third_party_provider' => $third_party_provider,
					'schedule_date' => $schedule_date ?: null,
					'from_time' => $from_time ?: null,
					'to_time' => $to_time ?: null
				];

				$existing = $this->db->select('id')
					->from('tbl_order_third_party_shipping')
					->where('order_id', $order_id)
					->get()
					->row();

				if ($existing) {
					$this->db->where('id', $existing->id)
						->update('tbl_order_third_party_shipping', $tp_data);
				} else {
					$this->db->insert('tbl_order_third_party_shipping', $tp_data);
				}
			}

			// ===============================
			// STATUS HISTORY
			// ===============================
			$this->db->insert('tbl_order_status', [
				'order_id' => $order_id,
				'user_id' => $this->current_vendor['id'] ?? 0,
				'product_id' => 0,
				'status_title' => '3rd Party Selected',
				'status_desc' => ucfirst($third_party_provider) .
					" (L:$length B:$breadth H:$height W:$weight kg)",
				'created_at' => date('Y-m-d H:i:s')
			]);


			// ===============================
			// CALL PROVIDER API
			// ===============================


			$provider = $this->db->select('id,name,email,password,company_id,channel_id,token,token_expiry,pickup_city,pickup_state,pickup_address,pickup_landmark,pickup_pincode,pickup_phoneno,pickup_alt_phoneno,pickup_name,pickup_emailid')
				->from('erp_shipping_providers')
				->where('provider', $third_party_provider)
				->where('client_id', $this->current_vendor['id'] ?? 0)
				->limit(1)
				->get()->row();

			$this->load->model('Shipping_model');

			$api_response = [];


			$consignments = array();
			$product_details = array();
			$declared_value = 0;
			$total_weight = 0;
			$total_weight_gm = 0;
			$order_type = $order_data->type_order;


			$order_id = $order_data->id;
			$order_type = strtolower($order_data->type_order);



			if ($order_type === 'bookset') {

				$order_products = $this->db->select('product_id,bookset_packages_json,has_products')
					->from('tbl_order_items')
					->where('order_id', $order_id)
					->get()
					->result();

				if (empty($order_products)) {
					throw new Exception('No bookset items found.');
				}

				// ==============================
				// LOAD ALL BOOKSETS IN ONE QUERY
				// ==============================



				foreach ($order_products as $row) {
					$has_products = $row->has_products;

					if (empty($row->bookset_packages_json)) {
						continue;
					}

					$json = json_decode($row->bookset_packages_json, true);
					if (!isset($json['packages'])) {
						continue;
					}

					foreach ($json['packages'] as $package) {
						// =========================
						// BOOKSET WITHOUT PRODUCTS
						// =========================
						if ($has_products == 0) {
							$product_name = $package['package_name'] ?? 'Book';
							$qty = 1;
							$price_total = (float) ($package['package_offer_price'] ?? 0);
							$weight_gm = (float) ($package['package_weight'] ?? 0);

							$declared_value += $price_total;

							if ($weight_gm <= 0) {
								$weight_gm = 500;
							}

							$total_weight_gm += ($weight_gm * $qty);

							$product_details[] = array(
								"product_category" => "Others",
								"product_sub_category" => sanitize_sub_category($package['package_name']) ?? "",
								"product_name" => sanitize_allowed_chars($product_name),
								"product_quantity" => $qty,
								"each_product_invoice_amount" => $price_total,
								"each_product_collectable_amount" => strtolower($order_data->payment_method) == 'cod' ? (float) $price_total : 0,
								"hsn" => $package['hsn'] ?? ""
							);
						}
						// =========================
						// BOOKSET WITH PRODUCTS
						// =========================
						else {
							if (empty($package['products'])) {
								continue;
							}
							foreach ($package['products'] as $product) {
								$product_name = $product['display_name'] ?? 'Book';
								$qty = (int) ($product['quantity'] ?? 1);
								$price_total = (float) ($product['total_price'] ?? 0);
								$weight_gm = (float) ($product['weight'] ?? 0);

								$declared_value += $price_total;

								if ($weight_gm <= 0) {
									$weight_gm = 500;
								}

								$total_weight_gm += ($weight_gm * $qty);

								$product_details[] = array(
									"product_category" => "Others",
									"product_sub_category" => sanitize_sub_category($package['package_name']) ?? "",
									"product_name" => sanitize_allowed_chars($product_name),
									"product_quantity" => $qty,
									"each_product_invoice_amount" => $price_total,
									"each_product_collectable_amount" => strtolower($order_data->payment_method) == 'cod' ? (float) $price_total : 0,
									"hsn" => $package['hsn'] ?? ""
								);
							}
						}
					}
				}

				// Convert gm to kg
				$total_weight = round($total_weight_gm / 1000, 2);
			} else {

				$order_products = $this->db->select('product_title, product_qty, total_price, weight, hsn')
					->from('tbl_order_items')
					->where('order_id', $order_id)
					->get()
					->result();

				if (empty($order_products)) {
					throw new Exception('No order items found.');
				}

				foreach ($order_products as $item) {

					$product_name = $item->product_title;
					$qty = (int) $item->product_qty;
					$price_total = (float) $item->total_price;
					$weight_gm = (float) $item->weight;

					$declared_value += $price_total;

					if ($weight_gm <= 0) {
						$weight_gm = 500;
					}

					$total_weight_gm += ($weight_gm * $qty);

					$product_details[] = array(
						"product_category" => "Others",
						"product_sub_category" => "",
						"product_name" => sanitize_allowed_chars($product_name),
						"product_quantity" => $qty,
						"each_product_invoice_amount" => $price_total / max($qty, 1),
						"each_product_collectable_amount" => strtolower($order_data->payment_method) == 'cod' ? (float) $price_total / max($qty, 1) : 0,
						"hsn" => $item->hsn ?? ""
					);
				}

				$total_weight = round($total_weight_gm / 1000, 2);
			}
			/*echo json_encode([
			   'debug' => $product_details,
			   'csrf'  => [
				   'name' => $this->security->get_csrf_token_name(),
				   'hash' => $this->security->get_csrf_hash()
			   ]
		   ]); exit();*/

			// ===============================
			// ADD DELIVERY CHARGES AS PRODUCT
			// ===============================	
			// Add only if delivery exists
			if ($order_data->delivery_charge > 0) {
				$product_details[] = [
					"product_category" => "Others",
					"product_sub_category" => "DELIVERY CHARGES",
					"product_name" => "Delivery Charges",
					"product_quantity" => 1,
					"each_product_invoice_amount" => (float) $order_data->delivery_charge,
					"each_product_collectable_amount" => strtolower($order_data->payment_method) == 'cod'
						? (float) $order_data->delivery_charge
						: 0,
					"hsn" => "0000"
				];
			}

			switch (strtolower($third_party_provider)) {
				case 'velocity':

					$api_response = $this->Shipping_model->create_velocity_booking([
						'provider' => $provider,
						'order_data' => $order_data,
						'address_row' => $addr_row,
						'product_details' => $product_details,
						'length' => $length,
						'breadth' => $breadth,
						'height' => $height,
						'weight' => $weight,
						'schedule_date' => $schedule_date ?: null,
						'from_time' => $from_time ?: null,
						'to_time' => $to_time ?: null
					]);

					if ($api_response['status'] != 'success') {
						throw new Exception($api_response['message']);
					}
					break;

				case 'bigship':

					$api_response = $this->Shipping_model->create_bigship_booking([
						'provider' => $provider,
						'order_data' => $order_data,
						'address_row' => $addr_row,
						'product_details' => $product_details,
						'length' => $length,
						'breadth' => $breadth,
						'height' => $height,
						'weight' => $weight,
						'schedule_date' => $schedule_date ?: null,
						'from_time' => $from_time ?: null,
						'to_time' => $to_time ?: null,
						'pickup_address_id' => $pickup_address_id ?: null
					]);

					if ($api_response['status'] != 'success') {
						throw new Exception($api_response['message']);
					}

					break;

				case 'shiprocket':
					$api_response = $this->Shipping_model->create_shiprocket_booking([
						'provider' => $provider,
						'order_data' => $order_data,
						'address_row' => $addr_row,
						'product_details' => $product_details,
						'length' => $length,
						'breadth' => $breadth,
						'height' => $height,
						'weight' => $weight,
						'pickup_address_id' => $pickup_address_id,
					]);
					if ($api_response['status'] != 'success') {
						throw new Exception($api_response['message']);
					}
					break;

				default:
					throw new Exception('Provider API not implemented.');
			}



			if ($this->db->trans_status() === FALSE) {
				throw new Exception('Database error');
			}

			$processing_date = date("Y-m-d H:i:s");
			$this->db->where('id', $order_id);
			$update_result = $this->db->update('tbl_order_details', array(
				'order_status' => '2',
				'processing_date' => $processing_date
			));

			$this->db->trans_commit();

			$response('200', '3rd party shipping saved successfully.');
		} catch (Exception $e) {

			$this->db->trans_rollback();
			$response('400', $e->getMessage());
		}
	}


	public function test()
	{
		echo 'xxx';
		exit();
		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => 'https://velexp.com/corporate-bulk-booking',
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS => '[{ 
		"username": "corporate_user", 
		"password": "test@123", 
		"accno": "12351", 
		"secret_code": "TEST20200720", 
		"CustomerName": "IT-TESTING", 
		"serviceType": "VELOSKY", 
		"Product_Description": "Electronics", 
		"pieces": [ 
		{ "weight": 5.5, "length": 10, "breadth": 12, "height": 8 }, 
		{ "weight": 3.2, "length": 15, "breadth": 10, "height": 6 } 
		], 
		"drop_City": "pune", 
		"drop_State": "maharashtra", 
		"drop_Address": "456 Drop Avenue", 
		"drop_Landmark": "Near Mall", 
		"drop_Pincode": "416012", 
		"drop_Phoneno": "8765432109", 
		"drop_Alt_Phoneno": "9012345678", 
		"drop_Name": "Mike Drop", 
		"drop_Emailid": "mike.drop@example.com", 
		"pickup_City": "Kolhapur", 
		"pickup_State": "Maharashtra", 
		"pickup_Address": "123 Pickup Street", 
		"pickup_Landmark": "Near Park", 
		"pickup_Pincode": "416012", 
		"pickup_Phoneno": "9876543210", 
		"pickup_Alt_Phoneno": "9123456780", 
		"pickup_Name": "Jane Pickup", 
		"pickup_Emailid": "jane.pickup@example.com", 
		"schedule_date": "29-11-2024", 
		"from_Time": "09:00:00", 
		"to_Time": "17:00:00", 
		"Shipment_value": 100.0, 
		"cod_amount": 100.0, 
		"payment_mode": "COD", 
		"send_otp": "False", 
		"RTO_vendorname": "Onkar", 
		"RTO_vendoraddress": "address address address", 
		"RTO_vendorpincode": "416012", 
		"RTO_vendorcontactno": "9876543210" 
		}] 
		',
			CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json'
			),
		));

		$response = curl_exec($curl);

		curl_close($curl);
		echo $response;
	}

	public function shiprocket_verify_login()
	{
		header('Content-Type: application/json');
		$client_id = (int) ($this->input->get('client_id') ?: ($this->current_vendor['id'] ?? 0));
		if ($client_id <= 0) {
			echo json_encode(['status' => 'error', 'message' => 'Vendor login required or provide client_id.']);
			return;
		}
		$row = $this->db->select('email,password')->from('erp_shipping_providers')
			->where('client_id', $client_id)->where('provider', 'shiprocket')->where('status', 1)->limit(1)->get()->row();
		if (!$row || empty($row->email) || empty($row->password)) {
			echo json_encode(['status' => 'error', 'message' => 'Shiprocket not configured for this vendor.']);
			return;
		}
		$this->load->model('Shipping_model');
		$provider = $this->db->select('*')->from('erp_shipping_providers')
			->where('client_id', $client_id)->where('provider', 'shiprocket')->limit(1)->get()->row();
		$token = $this->Shipping_model->get_shiprocket_token($provider);
		if (!$token) {
			echo json_encode(['status' => 'error', 'message' => 'Shiprocket login failed.']);
			return;
		}
		echo json_encode(['status' => 'ok', 'token_received' => true]);
	}

	public function shiprocket_pickups()
	{
		header('Content-Type: application/json');
		$client_id = (int) ($this->input->get('client_id') ?: ($this->current_vendor['id'] ?? 0));
		if ($client_id <= 0) {
			echo json_encode(['status' => 'error', 'message' => 'Vendor login required or provide client_id.']);
			return;
		}
		$this->load->model('Shipping_model');
		$response = $this->Shipping_model->get_shiprocket_pickups($client_id);
		if (!$response['status']) {
			echo json_encode(['status' => 'error', 'message' => $response['message']]);
			return;
		}
		echo json_encode(['status' => 'ok', 'pickup_data' => $response['data']]);
	}


	public function shiprocket_debug_payload()
	{
		header('Content-Type: application/json');
		$order_id = (int) $this->input->get('order_id');
		$client_id = (int) ($this->input->get('client_id') ?: ($this->current_vendor['id'] ?? 0));
		if ($order_id <= 0 || $client_id <= 0) {
			echo json_encode(['status' => 'error', 'message' => 'Requires order_id and vendor session (or client_id).']);
			return;
		}
		$order_data = $this->db->from('tbl_order_details')->where('id', $order_id)->limit(1)->get()->row();
		if (!$order_data) {
			echo json_encode(['status' => 'error', 'message' => 'Order not found.']);
			return;
		}
		$addr_row = $this->db->select('*')->from('tbl_order_address')->where('order_id', $order_id)->limit(1)->get()->row();
		if (!$addr_row) {
			$oi = $this->db->select('branch_id, school_id')->from('tbl_order_items')->where('order_id', $order_id)->limit(1)->get()->row();
			if ($oi && !empty($oi->branch_id)) {
				$addr_row = $this->db->select('sb.branch_name as name, sb.address, sb.pincode, c.name as city, st.name as state')
					->from('erp_school_branches sb')->join('cities c', 'c.id = sb.city_id', 'left')->join('states st', 'st.id = sb.state_id', 'left')
					->where('sb.id', (int) $oi->branch_id)->limit(1)->get()->row();
			} elseif ($oi && !empty($oi->school_id)) {
				$addr_row = $this->db->select('s.school_name as name, s.address, s.pincode, c.name as city, st.name as state')
					->from('erp_schools s')->join('cities c', 'c.id = s.city_id', 'left')->join('states st', 'st.id = s.state_id', 'left')
					->where('s.id', (int) $oi->school_id)->limit(1)->get()->row();
			}
		}
		if (!$addr_row) {
			echo json_encode(['status' => 'error', 'message' => 'Delivery address not found.']);
			return;
		}
		$order_type = strtolower($order_data->type_order ?? '');
		$product_details = [];
		if ($order_type === 'bookset') {
			$rows = $this->db->select('product_id, bookset_packages_json')->from('tbl_order_items')->where('order_id', $order_id)->get()->result();
			foreach ($rows as $r) {
				$json = json_decode($r->bookset_packages_json ?? '{}', true);
				if (empty($json['packages']))
					continue;
				foreach ($json['packages'] as $p) {
					$product_details[] = ['product_name' => $p['package_name'] ?? 'Book', 'product_quantity' => 1, 'each_product_invoice_amount' => $p['package_offer_price'] ?? 0, 'product_sub_category' => ''];
				}
			}
		}
		if (empty($product_details)) {
			$rows = $this->db->select('product_title, product_qty, total_price')->from('tbl_order_items')->where('order_id', $order_id)->get()->result();
			foreach ($rows as $r) {
				$product_details[] = ['product_name' => $r->product_title, 'product_quantity' => (int) $r->product_qty, 'each_product_invoice_amount' => $r->total_price / max(1, (int) $r->product_qty), 'product_sub_category' => ''];
			}
		}
		$provider_config = $this->db->select('*')->from('erp_shipping_providers')
			->where('provider', 'shiprocket')->where('client_id', $client_id)->where('status', 1)->limit(1)->get()->row();
		if (!$provider_config) {
			echo json_encode(['status' => 'error', 'message' => 'Shiprocket not configured.']);
			return;
		}
		$length = (float) ($this->input->get('length') ?: 1);
		$breadth = (float) ($this->input->get('breadth') ?: 1);
		$height = (float) ($this->input->get('height') ?: 1);
		$weight = (float) ($this->input->get('weight') ?: 1);
		$pickup = $this->input->get('pickup_address_id', true);
		$this->load->model('Shipping_model');
		$res = $this->Shipping_model->create_shiprocket_booking([
			'provider' => $provider_config,
			'order_data' => $order_data,
			'address_row' => $addr_row,
			'product_details' => $product_details,
			'length' => $length,
			'breadth' => $breadth,
			'height' => $height,
			'weight' => $weight,
			'pickup_address_id' => $pickup,
			'_debug' => true
		]);
		if (isset($res['status']) && $res['status'] === 'debug') {
			echo json_encode($res);
		} else {
			echo json_encode($res);
		}
	}
}
