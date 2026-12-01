<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Customer Model
 *
 * Handles database operations for customers
 *
 * @package		ERP
 * @subpackage	Models
 * @category	Models
 * @author		ERP Team
 */
class Customer_model extends CI_Model
{
	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		parent::__construct();
		// Use the current database connection (already switched to vendor database by Vendor_base)
		// Don't load default database here as it would override the vendor database connection
	}
	
	/**
	 * Get customers by vendor with filters and pagination
	 * Note: Since each vendor has their own database, all users in the database belong to that vendor
	 *
	 * @param	int	$vendor_id	Vendor ID (not used, kept for compatibility)
	 * @param	array	$filters	Optional filters
	 * @param	int	$limit	Number of records to return
	 * @param	int	$offset	Offset for pagination
	 * @return	array	Array of customers
	 */
	public function getCustomersByVendor($vendor_id, $filters = array(), $limit = 20, $offset = 0)
	{
		$this->db->select('users.*');
		$this->db->from('users');
		
		// Apply filters
		if (isset($filters['search']) && !empty($filters['search']))
		{
			$this->db->group_start();
			$this->db->like('users.username', $filters['search']);
			$this->db->or_like('users.firm_name', $filters['search']);
			$this->db->or_like('users.email', $filters['search']);
			$this->db->or_like('users.phone_number', $filters['search']);
			$this->db->group_end();
		}
		
		if (isset($filters['status']) && $filters['status'] !== '')
		{
			$this->db->where('users.status', $filters['status']);
		}
		
		// Order by created date
		$this->db->order_by('users.created_at', 'DESC');
		
		// Apply pagination
		if ($limit > 0)
		{
			$this->db->limit($limit, $offset);
		}
		
		$query = $this->db->get();
		return $query->result_array();
	}
	
	/**
	 * Get total customers count by vendor with filters
	 * Note: Since each vendor has their own database, all users in the database belong to that vendor
	 *
	 * @param	int	$vendor_id	Vendor ID (not used, kept for compatibility)
	 * @param	array	$filters	Optional filters
	 * @return	int	Total number of customers
	 */
	public function getTotalCustomersByVendor($vendor_id, $filters = array())
	{
		$this->db->from('users');
		
		// Apply filters
		if (isset($filters['search']) && !empty($filters['search']))
		{
			$this->db->group_start();
			$this->db->like('users.username', $filters['search']);
			$this->db->or_like('users.firm_name', $filters['search']);
			$this->db->or_like('users.email', $filters['search']);
			$this->db->or_like('users.phone_number', $filters['search']);
			$this->db->group_end();
		}
		
		if (isset($filters['status']) && $filters['status'] !== '')
		{
			$this->db->where('users.status', $filters['status']);
		}
		
		return $this->db->count_all_results();
	}
	
	/**
	 * Get customer details by user ID
	 * Includes addresses, orders, and summary stats
	 *
	 * @param	int	$user_id	User ID
	 * @return	array|false	Customer data with addresses and orders or false if not found
	 */
	public function getCustomerDetails($user_id)
	{
		$user_id = (int)$user_id;
		if ($user_id <= 0)
		{
			return false;
		}

		$user_cols = array('id', 'username', 'email', 'dial_code', 'phone_number', 'status', 'created_at');
		foreach (array('firm_name', 'email_status', 'banned', 'updated_at') as $optional_col)
		{
			if ($this->db->field_exists($optional_col, 'users'))
			{
				$user_cols[] = $optional_col;
			}
		}
		$this->db->select(implode(', ', $user_cols));
		$this->db->from('users');
		$this->db->where('id', $user_id);
		$customer = $this->db->get()->row_array();

		if (!$customer)
		{
			return false;
		}

		// Saved addresses
		$addr_cols = array('id', 'name', 'phone', 'dial_code', 'address', 'city', 'state', 'pincode', 'landmark', 'type');
		foreach (array('alternate_phone', 'alternate_dial_code', 'email', 'building_name', 'flat_house_no', 'area', 'country_name', 'created_at') as $optional_col)
		{
			if ($this->db->field_exists($optional_col, 'address'))
			{
				$addr_cols[] = $optional_col;
			}
		}
		$this->db->select(implode(', ', $addr_cols));
		$this->db->from('address');
		$this->db->where('user_id', $user_id);
		if ($this->db->field_exists('is_deleted', 'address'))
		{
			$this->db->where('is_deleted', 0);
		}
		$this->db->order_by('id', 'DESC');
		$customer['addresses'] = $this->db->get()->result_array();

		$phone = isset($customer['phone_number']) ? trim((string)$customer['phone_number']) : '';
		$email = isset($customer['email']) ? trim((string)$customer['email']) : '';

		// Web/POS orders: match by user_id, and also phone/email when guest/POS linked loosely
		$order_cols = array(
			'id', 'order_unique_id', 'order_date', 'user_name', 'user_email', 'user_phone',
			'payment_method', 'payment_status', 'order_status', 'payable_amt', 'discount_amt',
			'delivery_date', 'invoice_no'
		);
		foreach (array('dial_code', 'delivery_charge', 'gst_total', 'new_payable_amt', 'total_amt', 'processing_date', 'delivery_type', 'is_deliver_at_school', 'order_source') as $optional_col)
		{
			if ($this->db->field_exists($optional_col, 'tbl_order_details'))
			{
				$order_cols[] = $optional_col;
			}
		}
		$this->db->select(implode(', ', $order_cols));
		$this->db->from('tbl_order_details');
		$this->db->group_start();
		$this->db->where('user_id', $user_id);
		if ($phone !== '')
		{
			$this->db->or_where('user_phone', $phone);
			$this->db->or_like('user_phone', $phone, 'both');
		}
		if ($email !== '')
		{
			$this->db->or_where('user_email', $email);
		}
		$this->db->group_end();
		$this->db->order_by('order_date', 'DESC');
		$this->db->limit(50);
		$customer['orders'] = $this->db->get()->result_array();

		// Legacy erp_orders (email / delivery phone)
		$customer['erp_orders'] = array();
		if ($this->db->table_exists('erp_orders') && ($email !== '' || $phone !== ''))
		{
			$erp_cols = array(
				'erp_orders.id', 'erp_orders.order_number', 'erp_orders.order_date',
				'erp_orders.customer_name', 'erp_orders.customer_email',
				'erp_orders.payment_method', 'erp_orders.payment_status', 'erp_orders.order_status',
				'erp_orders.subtotal', 'erp_orders.total_amount', 'erp_orders.delivery_date'
			);
			foreach (array('tax_amount', 'discount_amount', 'delivery_phone') as $optional_col)
			{
				if ($this->db->field_exists($optional_col, 'erp_orders'))
				{
					$erp_cols[] = 'erp_orders.' . $optional_col;
				}
			}
			if ($this->db->table_exists('erp_schools'))
			{
				$erp_cols[] = 'erp_schools.school_name';
			}
			$this->db->select(implode(', ', $erp_cols));
			$this->db->from('erp_orders');
			if ($this->db->table_exists('erp_schools'))
			{
				$this->db->join('erp_schools', 'erp_schools.id = erp_orders.school_id', 'left');
			}
			$this->db->group_start();
			if ($email !== '')
			{
				$this->db->where('erp_orders.customer_email', $email);
			}
			if ($phone !== '' && $this->db->field_exists('delivery_phone', 'erp_orders'))
			{
				if ($email !== '')
				{
					$this->db->or_where('erp_orders.delivery_phone', $phone);
				}
				else
				{
					$this->db->where('erp_orders.delivery_phone', $phone);
				}
			}
			$this->db->group_end();
			$this->db->order_by('erp_orders.order_date', 'DESC');
			$this->db->limit(50);
			$erp_orders = $this->db->get()->result_array();

			foreach ($erp_orders as &$order)
			{
				$order['items'] = array();
				if ($this->db->table_exists('erp_order_items'))
				{
					$item_cols = array('product_name', 'quantity');
					foreach (array('unit_price', 'total_price') as $optional_col)
					{
						if ($this->db->field_exists($optional_col, 'erp_order_items'))
						{
							$item_cols[] = $optional_col;
						}
					}
					$this->db->select(implode(', ', $item_cols));
					$this->db->from('erp_order_items');
					$this->db->where('order_id', (int)$order['id']);
					$order['items'] = $this->db->get()->result_array();
				}
			}
			unset($order);
			$customer['erp_orders'] = $erp_orders;
		}

		$total_spent = 0.0;
		$paid_count = 0;
		$pending_pay_count = 0;
		foreach ($customer['orders'] as $o)
		{
			$amt = (float)(isset($o['payable_amt']) ? $o['payable_amt'] : 0);
			$total_spent += $amt;
			$ps = strtolower(trim((string)(isset($o['payment_status']) ? $o['payment_status'] : '')));
			if ($ps === 'success' || $ps === 'cod' || $ps === 'payment_at_school')
			{
				$paid_count++;
			}
			elseif ($ps === 'pending' || $ps === 'failed' || $ps === 'unpaid')
			{
				$pending_pay_count++;
			}
		}
		foreach ($customer['erp_orders'] as $o)
		{
			$total_spent += (float)(isset($o['total_amount']) ? $o['total_amount'] : 0);
			$ps = strtolower(trim((string)(isset($o['payment_status']) ? $o['payment_status'] : '')));
			if ($ps === 'success')
			{
				$paid_count++;
			}
			elseif ($ps === 'pending' || $ps === 'failed')
			{
				$pending_pay_count++;
			}
		}

		$customer['summary'] = array(
			'address_count' => count($customer['addresses']),
			'order_count' => count($customer['orders']) + count($customer['erp_orders']),
			'total_spent' => round($total_spent, 2),
			'paid_orders' => $paid_count,
			'pending_payment_orders' => $pending_pay_count
		);

		return $customer;
	}
}

