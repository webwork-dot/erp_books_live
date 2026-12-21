<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Vendor Search Controller
 *
 * Handles global search for vendors
 *
 * @package		ERP
 * @subpackage	Controllers
 * @category	Controllers
 * @author		ERP Team
 */

// Load base controller
require_once(APPPATH . 'controllers/Vendor/Vendor_base.php');

class Search extends Vendor_base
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
	}
	
	/**
	 * Global search
	 *
	 * @return	void
	 */
	public function index()
	{
		$query = $this->input->get('q');
		$query = trim($query);

		// Check if filters are provided (for filtered order listing)
		$filters_provided = $this->input->get('date_from') || $this->input->get('date_to') ||
						   $this->input->get('school_id') || $this->input->get('state') ||
						   $this->input->get('city') || $this->input->get('order_type');

		$results = array(
			'products' => array(),
			'orders' => array(),
			'schools' => array(),
			'customers' => array()
		);

		if ($filters_provided) {
			// Handle filtered order listing (from reports)
			$filters = array(
				'date_from' => $this->input->get('date_from'),
				'date_to' => $this->input->get('date_to'),
				'school_id' => $this->input->get('school_id'),
				'state' => $this->input->get('state'),
				'city' => $this->input->get('city'),
				'order_type' => $this->input->get('order_type')
			);
			$results['orders'] = $this->Order_model->get_orders_by_filters($filters);
		} elseif (!empty($query)) {
			$vendor_id = $this->current_vendor['id'];

			// First: search orders by order number, shipping number, AWB, or customer phone (tbl_order_details)
			$order_matches = $this->Order_model->find_order_by_search($query);
			if (!empty($order_matches)) {
				// If exactly one order found, redirect to order details
				if (count($order_matches) === 1) {
					redirect('orders/view/' . $order_matches[0]['order_unique_id']);
					return;
				}
				// Multiple orders: get full order list data (product_name, address, school, courier, etc.)
				$order_ids = array_column($order_matches, 'id');
				$results['orders'] = $this->Order_model->get_orders_for_search_display($order_ids);
			}

			// Search products (textbooks) - remove status column if it doesn't exist
			try {
				$this->db->select('id, product_name, sku, isbn');
				$this->db->from('erp_textbooks');
				$this->db->where('vendor_id', $vendor_id);
				catalog_not_deleted('erp_textbooks');
				$this->db->group_start();
				$this->db->like('product_name', $query);
				$this->db->or_like('sku', $query);
				$this->db->or_like('isbn', $query);
				$this->db->group_end();
				$this->db->limit(10);
				$results['products'] = $this->db->get()->result_array();
			} catch (Exception $e) {
				log_message('error', 'Error searching textbooks: ' . $e->getMessage());
				$results['products'] = array();
			}

			// Search schools (erp_schools has school_board, admin_email - not board_name, email)
			try {
				$this->db->select('erp_schools.id, erp_schools.school_name, erp_schools.school_board as board_name, erp_schools.admin_email as email, erp_schools.status');
				$this->db->from('erp_schools');
				$this->db->where('erp_schools.vendor_id', $vendor_id);
				$this->db->group_start();
				$this->db->like('erp_schools.school_name', $query);
				$this->db->or_like('erp_schools.school_board', $query);
				$this->db->or_like('erp_schools.admin_email', $query);
				$this->db->group_end();
				$this->db->limit(10);
				$school_results = $this->db->get()->result_array();
				$results['schools'] = $school_results;
			} catch (Exception $e) {
				log_message('error', 'Error searching schools: ' . $e->getMessage());
				$results['schools'] = array();
			}

			// Search customers (uses users table like Customer_model - username, firm_name, email, phone_number)
			try {
				$this->db->select('users.id, users.username, users.firm_name, users.email, users.phone_number, users.status');
				$this->db->from('users');
				if ($this->db->field_exists('vendor_id', 'users')) {
					$this->db->where('users.vendor_id', $vendor_id);
				}
				$this->db->group_start();
				$this->db->like('users.username', $query);
				$this->db->or_like('users.firm_name', $query);
				$this->db->or_like('users.email', $query);
				$this->db->or_like('users.phone_number', $query);
				$this->db->group_end();
				$this->db->limit(10);
				$customer_results = $this->db->get()->result_array();
				foreach ($customer_results as &$c) {
					$c['customer_name'] = !empty($c['firm_name']) ? $c['firm_name'] : ($c['username'] ?? '');
					$c['phone'] = $c['phone_number'] ?? '';
					$c['status'] = isset($c['status']) && $c['status'] == 1 ? 'active' : 'inactive';
				}
				$results['customers'] = $customer_results;
			} catch (Exception $e) {
				log_message('error', 'Error searching customers: ' . $e->getMessage());
				$results['customers'] = array();
			}
		}
		
		// Extract base domain for URL generation
		$data['title'] = $filters_provided ? 'Filtered Orders' : 'Search Results';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl(); // Pass vendor domain for URL generation (empty for subdomain routing)
		$data['query'] = $query;
		$data['results'] = $results;
		$data['filters_provided'] = $filters_provided;
		if ($filters_provided) {
			$data['applied_filters'] = array(
				'date_from' => $this->input->get('date_from'),
				'date_to' => $this->input->get('date_to'),
				'school_id' => $this->input->get('school_id'),
				'state' => $this->input->get('state'),
				'city' => $this->input->get('city'),
				'order_type' => $this->input->get('order_type')
			);
		}
		$this->load->helper('common');
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => vendor_url('dashboard', $data['vendor_domain'])),
			array('label' => $filters_provided ? 'Filtered Orders' : 'Search', 'active' => true)
		);
		
		// Load content view
		$data['content'] = $this->load->view('vendor/search/index', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Live header search suggestions (JSON)
	 *
	 * @return	void
	 */
	public function suggest()
	{
		$query = trim((string) $this->input->get('q'));
		$scope = strtolower(trim((string) $this->input->get('scope')));
		$allowed_scopes = array('all', 'orders', 'customers', 'schools', 'products');
		if (!in_array($scope, $allowed_scopes, true)) {
			$scope = 'all';
		}

		$response = array(
			'ok' => true,
			'query' => $query,
			'scope' => $scope,
			'orders' => array(),
			'customers' => array(),
			'schools' => array(),
			'products' => array(),
			'total' => 0
		);

		if (strlen($query) < 2) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode($response));
			return;
		}

		$vendor_id = isset($this->current_vendor['id']) ? (int) $this->current_vendor['id'] : 0;
		$status_labels = array(
			'1' => 'New Order',
			'2' => 'Processing',
			'3' => 'Out for Delivery',
			'4' => 'Delivered',
			'6' => 'Ready for Shipment',
			'7' => 'Return / Refund',
			'8' => 'Cancelled',
			'9' => 'Failed Payment'
		);

		if ($scope === 'all' || $scope === 'orders') {
			try {
				$cols = 'id, order_unique_id, user_name, user_phone, order_status';
				if ($this->db->field_exists('ship_order_id', 'tbl_order_details')) {
					$cols .= ', ship_order_id';
				}
				if ($this->db->field_exists('awb_no', 'tbl_order_details')) {
					$cols .= ', awb_no';
				}
				$this->db->select($cols);
				$this->db->from('tbl_order_details');
				$this->db->where('order_status !=', '5');
				$this->db->group_start();
				$this->db->like('order_unique_id', $query);
				$this->db->or_like('user_phone', $query);
				$this->db->or_like('user_name', $query);
				if ($this->db->field_exists('ship_order_id', 'tbl_order_details')) {
					$this->db->or_like('ship_order_id', $query);
				}
				if ($this->db->field_exists('awb_no', 'tbl_order_details')) {
					$this->db->or_like('awb_no', $query);
				}
				$this->db->group_end();
				$this->db->order_by('id', 'DESC');
				$this->db->limit(6);
				$order_rows = $this->db->get()->result_array();
				foreach ($order_rows as $row) {
					$status_key = (string) ($row['order_status'] ?? '');
					$meta_bits = array();
					if (!empty($row['user_phone'])) {
						$meta_bits[] = $row['user_phone'];
					}
					if (!empty($row['ship_order_id'])) {
						$meta_bits[] = 'Ship #' . $row['ship_order_id'];
					}
					if (!empty($row['awb_no'])) {
						$meta_bits[] = 'AWB ' . $row['awb_no'];
					}
					$response['orders'][] = array(
						'id' => (int) $row['id'],
						'title' => $row['order_unique_id'],
						'subtitle' => !empty($row['user_name']) ? $row['user_name'] : 'Order',
						'meta' => implode(' · ', $meta_bits),
						'status' => isset($status_labels[$status_key]) ? $status_labels[$status_key] : 'Order',
						'url' => base_url('orders/view/' . $row['order_unique_id'])
					);
				}
			} catch (Exception $e) {
				log_message('error', 'Search suggest orders: ' . $e->getMessage());
			}
		}

		if ($scope === 'all' || $scope === 'customers') {
			try {
				$this->db->select('users.id, users.username, users.firm_name, users.email, users.phone_number');
				$this->db->from('users');
				if ($this->db->field_exists('vendor_id', 'users')) {
					$this->db->where('users.vendor_id', $vendor_id);
				}
				$this->db->group_start();
				$this->db->like('users.username', $query);
				$this->db->or_like('users.firm_name', $query);
				$this->db->or_like('users.email', $query);
				$this->db->or_like('users.phone_number', $query);
				$this->db->group_end();
				$this->db->limit(5);
				$customer_rows = $this->db->get()->result_array();
				foreach ($customer_rows as $row) {
					$name = !empty($row['firm_name']) ? $row['firm_name'] : ($row['username'] ?? 'Customer');
					$meta_bits = array();
					if (!empty($row['phone_number'])) {
						$meta_bits[] = $row['phone_number'];
					}
					if (!empty($row['email'])) {
						$meta_bits[] = $row['email'];
					}
					$response['customers'][] = array(
						'id' => (int) $row['id'],
						'title' => $name,
						'subtitle' => 'Customer',
						'meta' => implode(' · ', $meta_bits),
						'url' => base_url('customers')
					);
				}
			} catch (Exception $e) {
				log_message('error', 'Search suggest customers: ' . $e->getMessage());
			}
		}

		if ($scope === 'all' || $scope === 'schools') {
			try {
				$this->db->select('erp_schools.id, erp_schools.school_name, erp_schools.school_board, erp_schools.admin_email');
				$this->db->from('erp_schools');
				$this->db->where('erp_schools.vendor_id', $vendor_id);
				$this->db->group_start();
				$this->db->like('erp_schools.school_name', $query);
				$this->db->or_like('erp_schools.school_board', $query);
				$this->db->or_like('erp_schools.admin_email', $query);
				$this->db->group_end();
				$this->db->limit(5);
				$school_rows = $this->db->get()->result_array();
				foreach ($school_rows as $row) {
					$meta_bits = array();
					if (!empty($row['school_board'])) {
						$meta_bits[] = $row['school_board'];
					}
					if (!empty($row['admin_email'])) {
						$meta_bits[] = $row['admin_email'];
					}
					$response['schools'][] = array(
						'id' => (int) $row['id'],
						'title' => $row['school_name'],
						'subtitle' => 'School',
						'meta' => implode(' · ', $meta_bits),
						'url' => base_url('schools/edit/' . $row['id'])
					);
				}
			} catch (Exception $e) {
				log_message('error', 'Search suggest schools: ' . $e->getMessage());
			}
		}

		if ($scope === 'all' || $scope === 'products') {
			try {
				$this->db->select('id, product_name, sku, isbn');
				$this->db->from('erp_textbooks');
				$this->db->where('vendor_id', $vendor_id);
				catalog_not_deleted('erp_textbooks');
				$this->db->group_start();
				$this->db->like('product_name', $query);
				$this->db->or_like('sku', $query);
				$this->db->or_like('isbn', $query);
				$this->db->group_end();
				$this->db->limit(5);
				$product_rows = $this->db->get()->result_array();
				foreach ($product_rows as $row) {
					$meta_bits = array();
					if (!empty($row['sku'])) {
						$meta_bits[] = 'SKU ' . $row['sku'];
					}
					if (!empty($row['isbn'])) {
						$meta_bits[] = 'ISBN ' . $row['isbn'];
					}
					$response['products'][] = array(
						'id' => (int) $row['id'],
						'title' => $row['product_name'],
						'subtitle' => 'Textbook',
						'meta' => implode(' · ', $meta_bits),
						'url' => base_url('products/textbook/edit/' . $row['id'])
					);
				}
			} catch (Exception $e) {
				log_message('error', 'Search suggest products: ' . $e->getMessage());
			}
		}

		$response['total'] = count($response['orders']) + count($response['customers']) + count($response['schools']) + count($response['products']);

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($response));
	}

	/**
	 * Export filtered orders to CSV
	 */
	public function export()
	{
		// Check if filters are provided
		$filters_provided = $this->input->get('date_from') || $this->input->get('date_to') ||
						   $this->input->get('school_id') || $this->input->get('state') ||
						   $this->input->get('city') || $this->input->get('order_type');

		if (!$filters_provided) {
			show_404();
			return;
		}

		$filters = array(
			'date_from' => $this->input->get('date_from'),
			'date_to' => $this->input->get('date_to'),
			'school_id' => $this->input->get('school_id'),
			'state' => $this->input->get('state'),
			'city' => $this->input->get('city'),
			'order_type' => $this->input->get('order_type')
		);

		// Get filtered orders
		$orders = $this->Order_model->get_orders_by_filters($filters);

		// Create filename with date
		$filename = 'filtered_orders_' . date('Y-m-d_H-i-s') . '.csv';

		// Set headers for CSV download
		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename="' . $filename . '"');

		// Create output stream
		$out = fopen('php://output', 'w');

		// Add header information
		fputcsv($out, array('Filtered Orders Export'));
		fputcsv($out, array('Export Date: ' . date('Y-m-d H:i:s')));

		// Add filter information
		$filter_info = array('Applied Filters:');
		if (!empty($filters['date_from']) && !empty($filters['date_to'])) {
			$filter_info[] = 'Date Range: ' . $filters['date_from'] . ' to ' . $filters['date_to'];
		}
		if (!empty($filters['school_id'])) {
			$filter_info[] = 'School ID: ' . $filters['school_id'];
		}
		if (!empty($filters['state'])) {
			$filter_info[] = 'State: ' . $filters['state'];
		}
		if (!empty($filters['city'])) {
			$filter_info[] = 'City: ' . $filters['city'];
		}
		if (!empty($filters['order_type'])) {
			$filter_info[] = 'Order Type: ' . $filters['order_type'];
		}
		fputcsv($out, $filter_info);
		fputcsv($out, array('Total Orders: ' . count($orders)));
		fputcsv($out, array()); // Empty row

		// Add column headers
		fputcsv($out, array(
			'Order ID',
			'Status',
			'User Name',
			'User Phone',
			'Product Name',
			'Address',
			'School Name',
			'Grade Name',
			'Delivery Type',
			'Date',
			'Payment Method',
			'Invoice No',
			'Courier',
			'Shipping Order ID',
			'AWB No'
		));

		// Add order data
		foreach ($orders as $order) {
			// Format status
			$status_text = '';
			switch ($order['status']) {
				case '1': $status_text = 'New Order'; break;
				case '2': $status_text = 'Processing'; break;
				case '3': $status_text = 'Out for Delivery'; break;
				case '4': $status_text = 'Delivered'; break;
				case '7': $status_text = 'Return'; break;
				default: $status_text = 'Unknown'; break;
			}

			// Format payment method
			$payment_display = $order['payment_method'];
			if ($payment_display == 'payment_at_school' || $payment_display == 'payment_at_scho') {
				$payment_display = 'Pay Later';
			} elseif ($payment_display == 'cod') {
				$payment_display = 'Cash On Delivery';
			} else {
				$payment_display = ucfirst(str_replace('_', ' ', $payment_display));
			}

			// Format delivery type
			$delivery_type = $order['is_deliver_at_school'] ? 'Deliver at School' : 'Deliver at Address';

			// Format courier info
			$courier_display = $order['courier_name'];
			if (!empty($order['ship_order_id']) || !empty($order['awb_no'])) {
				$courier_parts = array();
				if (!empty($order['courier_name']) && $order['courier_name'] != '-') {
					$courier_parts[] = $order['courier_name'];
				}
				if (!empty($order['ship_order_id'])) {
					$courier_parts[] = 'Ship #' . $order['ship_order_id'];
				}
				if (!empty($order['awb_no'])) {
					$courier_parts[] = 'AWB ' . $order['awb_no'];
				}
				$courier_display = !empty($courier_parts) ? implode(' · ', $courier_parts) : '-';
			}

			fputcsv($out, array(
				$order['order_unique_id'],
				$status_text,
				$order['user_name'],
				$order['user_phone'],
				$order['product_name'] ?: '-',
				$order['address'] ?: '-',
				$order['school_name'] ?: '-',
				$order['grade_name'] ?: '-',
				$delivery_type,
				$order['date'],
				$payment_display,
				$order['invoice_no'],
				$courier_display,
				$order['ship_order_id'] ?: '',
				$order['awb_no'] ?: ''
			));
		}

		fclose($out);
		exit;
	}
}

