<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Vendor staff users, module permissions, and warehouse assignments.
 */
class Vendor_staff_model extends CI_Model
{
	/** @var array */
	public static $module_definitions = array(
		'dashboard' => 'Dashboard',
		'orders' => 'Orders (All)',
		'orders_store' => 'Orders — At Store',
		'orders_home' => 'Orders — At Home',
		'orders_stall' => 'Orders — At Stall',
		'orders_school' => 'Orders — At School',
		'products' => 'Products / Catalog',
		'stock_management' => 'Stock Management',
		'warehouses' => 'Warehouses',
		'schools' => 'Schools',
		'pos' => 'POS / Sell',
		'purchase_in' => 'Purchase In',
		'customers' => 'Customers',
		'reports' => 'Reports',
		'settings' => 'Settings',
		'staff' => 'Staff Management',
	);

	public function __construct()
	{
		parent::__construct();
		$this->ensure_tables();
	}

	/**
	 * Create staff tables if missing (existing tenants before migration runs).
	 *
	 * @return void
	 */
	public function ensure_tables()
	{
		if (!$this->db->table_exists('vendor_staff')) {
			$this->db->query("CREATE TABLE IF NOT EXISTS `vendor_staff` (
				`id` int(11) unsigned NOT NULL AUTO_INCREMENT,
				`name` varchar(150) NOT NULL,
				`username` varchar(100) NOT NULL,
				`email` varchar(255) DEFAULT NULL,
				`password` varchar(255) NOT NULL,
				`status` tinyint(1) NOT NULL DEFAULT 1,
				`is_owner` tinyint(1) NOT NULL DEFAULT 0,
				`last_login` timestamp NULL DEFAULT NULL,
				`created_at` timestamp NOT NULL DEFAULT current_timestamp(),
				`updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`id`),
				UNIQUE KEY `uq_vendor_staff_username` (`username`),
				KEY `idx_vendor_staff_email` (`email`),
				KEY `idx_vendor_staff_status` (`status`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
		}

		if (!$this->db->table_exists('vendor_staff_permissions')) {
			$this->db->query("CREATE TABLE IF NOT EXISTS `vendor_staff_permissions` (
				`id` int(11) unsigned NOT NULL AUTO_INCREMENT,
				`staff_id` int(11) unsigned NOT NULL,
				`module_key` varchar(64) NOT NULL,
				`created_at` timestamp NOT NULL DEFAULT current_timestamp(),
				PRIMARY KEY (`id`),
				UNIQUE KEY `uq_staff_module` (`staff_id`,`module_key`),
				KEY `idx_staff_id` (`staff_id`),
				KEY `idx_module_key` (`module_key`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
		}

		if (!$this->db->table_exists('vendor_staff_warehouses')) {
			$this->db->query("CREATE TABLE IF NOT EXISTS `vendor_staff_warehouses` (
				`id` int(11) unsigned NOT NULL AUTO_INCREMENT,
				`staff_id` int(11) unsigned NOT NULL,
				`warehouse_id` int(10) unsigned NOT NULL,
				`created_at` timestamp NOT NULL DEFAULT current_timestamp(),
				PRIMARY KEY (`id`),
				UNIQUE KEY `uq_staff_warehouse` (`staff_id`,`warehouse_id`),
				KEY `idx_staff_id` (`staff_id`),
				KEY `idx_warehouse_id` (`warehouse_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
		}

		// App-only staff: POS app login allowed, web ERP login blocked
		if ($this->db->table_exists('vendor_staff') && !$this->db->field_exists('app_only', 'vendor_staff')) {
			$this->db->query("ALTER TABLE `vendor_staff` ADD COLUMN `app_only` tinyint(1) NOT NULL DEFAULT 0 AFTER `status`");
		}
		if ($this->db->table_exists('vendor_staff') && !$this->db->field_exists('app_counter_type', 'vendor_staff')) {
			$this->db->query("ALTER TABLE `vendor_staff` ADD COLUMN `app_counter_type` varchar(16) NULL DEFAULT NULL COMMENT 'store|stall|school' AFTER `app_only`");
		}
		if ($this->db->table_exists('vendor_staff') && !$this->db->field_exists('app_school_id', 'vendor_staff')) {
			$this->db->query("ALTER TABLE `vendor_staff` ADD COLUMN `app_school_id` int(11) unsigned NULL DEFAULT NULL AFTER `app_counter_type`");
		}
	}

	/**
	 * @return array
	 */
	public function get_module_definitions()
	{
		return self::$module_definitions;
	}

	/**
	 * @param array $filters
	 * @param int $limit
	 * @param int $offset
	 * @return array
	 */
	public function get_all($filters = array(), $limit = 0, $offset = 0)
	{
		$this->apply_filters($filters);
		$this->db->from('vendor_staff');
		$this->db->order_by('id', 'DESC');
		if ((int) $limit > 0) {
			$this->db->limit((int) $limit, (int) $offset);
		}
		return $this->db->get()->result_array();
	}

	/**
	 * @param array $filters
	 * @return int
	 */
	public function count_all($filters = array())
	{
		$this->apply_filters($filters);
		$this->db->from('vendor_staff');
		return (int) $this->db->count_all_results();
	}

	/**
	 * @param array $filters
	 * @return void
	 */
	protected function apply_filters($filters)
	{
		if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null) {
			$this->db->where('status', (int) $filters['status']);
		}
		if (!empty($filters['search'])) {
			$q = trim((string) $filters['search']);
			$this->db->group_start();
			$this->db->like('name', $q);
			$this->db->or_like('username', $q);
			$this->db->or_like('email', $q);
			$this->db->group_end();
		}
	}

	/**
	 * @param int $id
	 * @return array|null
	 */
	public function get_by_id($id)
	{
		$row = $this->db->get_where('vendor_staff', array('id' => (int) $id), 1)->row_array();
		return $row ? $row : null;
	}

	/**
	 * @param string $username
	 * @return array|null
	 */
	public function get_by_username($username)
	{
		$this->ensure_tables();
		$row = $this->db->get_where('vendor_staff', array(
			'username' => trim((string) $username),
			'status' => 1,
		), 1)->row_array();
		return $row ? $row : null;
	}

	/**
	 * @param string $username
	 * @param int|null $exclude_id
	 * @return bool
	 */
	public function username_exists($username, $exclude_id = null)
	{
		$this->db->where('username', trim((string) $username));
		if ($exclude_id) {
			$this->db->where('id !=', (int) $exclude_id);
		}
		return $this->db->count_all_results('vendor_staff') > 0;
	}

	/**
	 * @param string $email
	 * @param int|null $exclude_id
	 * @return bool
	 */
	public function email_exists($email, $exclude_id = null)
	{
		$email = trim((string) $email);
		if ($email === '') {
			return false;
		}
		$this->db->where('email', $email);
		if ($exclude_id) {
			$this->db->where('id !=', (int) $exclude_id);
		}
		return $this->db->count_all_results('vendor_staff') > 0;
	}

	/**
	 * @param string $password_plain
	 * @param string $hash
	 * @return bool
	 */
	public function verify_password($password_plain, $hash)
	{
		return sha1((string) $password_plain) === (string) $hash;
	}

	/**
	 * @param int $staff_id
	 * @return array list of module_key
	 */
	public function get_permission_keys($staff_id)
	{
		$rows = $this->db->select('module_key')
			->from('vendor_staff_permissions')
			->where('staff_id', (int) $staff_id)
			->get()
			->result_array();
		$keys = array();
		foreach ($rows as $row) {
			$keys[] = $row['module_key'];
		}
		return $keys;
	}

	/**
	 * @param int $staff_id
	 * @return array list of warehouse_id ints
	 */
	public function get_warehouse_ids($staff_id)
	{
		$rows = $this->db->select('warehouse_id')
			->from('vendor_staff_warehouses')
			->where('staff_id', (int) $staff_id)
			->get()
			->result_array();
		$ids = array();
		foreach ($rows as $row) {
			$ids[] = (int) $row['warehouse_id'];
		}
		return $ids;
	}

	/**
	 * @param array $data
	 * @param array $module_keys
	 * @param array $warehouse_ids
	 * @return int|false
	 */
	public function create_staff($data, $module_keys = array(), $warehouse_ids = array())
	{
		$this->db->trans_start();
		$this->db->insert('vendor_staff', $data);
		$staff_id = (int) $this->db->insert_id();
		if ($staff_id > 0) {
			$this->replace_permissions($staff_id, $module_keys);
			$this->replace_warehouses($staff_id, $warehouse_ids);
		}
		$this->db->trans_complete();
		if ($this->db->trans_status() === false || $staff_id <= 0) {
			return false;
		}
		return $staff_id;
	}

	/**
	 * @param int $staff_id
	 * @param array $data
	 * @param array $module_keys
	 * @param array $warehouse_ids
	 * @return bool
	 */
	public function update_staff($staff_id, $data, $module_keys = array(), $warehouse_ids = array())
	{
		$staff_id = (int) $staff_id;
		$this->db->trans_start();
		if (!empty($data)) {
			$this->db->where('id', $staff_id)->update('vendor_staff', $data);
		}
		$this->replace_permissions($staff_id, $module_keys);
		$this->replace_warehouses($staff_id, $warehouse_ids);
		$this->db->trans_complete();
		return $this->db->trans_status() !== false;
	}

	/**
	 * @param int $staff_id
	 * @param array $module_keys
	 * @return void
	 */
	public function replace_permissions($staff_id, $module_keys)
	{
		$staff_id = (int) $staff_id;
		$this->db->where('staff_id', $staff_id)->delete('vendor_staff_permissions');
		$allowed = array_keys(self::$module_definitions);
		$seen = array();
		foreach ((array) $module_keys as $key) {
			$key = trim((string) $key);
			if ($key === '' || !in_array($key, $allowed, true) || isset($seen[$key])) {
				continue;
			}
			$seen[$key] = true;
			$this->db->insert('vendor_staff_permissions', array(
				'staff_id' => $staff_id,
				'module_key' => $key,
			));
		}
	}

	/**
	 * @param int $staff_id
	 * @param array $warehouse_ids
	 * @return void
	 */
	public function replace_warehouses($staff_id, $warehouse_ids)
	{
		$staff_id = (int) $staff_id;
		$this->db->where('staff_id', $staff_id)->delete('vendor_staff_warehouses');
		$seen = array();
		foreach ((array) $warehouse_ids as $wid) {
			$wid = (int) $wid;
			if ($wid <= 0 || isset($seen[$wid])) {
				continue;
			}
			$seen[$wid] = true;
			$this->db->insert('vendor_staff_warehouses', array(
				'staff_id' => $staff_id,
				'warehouse_id' => $wid,
			));
		}
	}

	/**
	 * @param int $staff_id
	 * @return bool
	 */
	public function delete_staff($staff_id)
	{
		$staff_id = (int) $staff_id;
		$this->db->where('staff_id', $staff_id)->delete('vendor_staff_permissions');
		$this->db->where('staff_id', $staff_id)->delete('vendor_staff_warehouses');
		$this->db->where('id', $staff_id)->delete('vendor_staff');
		return $this->db->affected_rows() >= 0;
	}

	/**
	 * @param int $staff_id
	 * @param int $status
	 * @return bool
	 */
	public function set_status($staff_id, $status)
	{
		$this->db->where('id', (int) $staff_id)->update('vendor_staff', array(
			'status' => (int) $status ? 1 : 0,
		));
		return $this->db->affected_rows() >= 0;
	}

	/**
	 * @param int $staff_id
	 * @return void
	 */
	public function touch_last_login($staff_id)
	{
		$this->db->where('id', (int) $staff_id)->update('vendor_staff', array(
			'last_login' => date('Y-m-d H:i:s'),
		));
	}
}
