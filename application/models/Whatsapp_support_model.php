<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * WhatsApp Support API model — catalogue, orders, concerns for Convexa.
 */
class Whatsapp_support_model extends CI_Model
{
	/** @var array|null */
	protected $vendor = NULL;

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('whatsapp_support');
	}

	/**
	 * @param array $vendor
	 * @return void
	 */
	public function set_vendor($vendor)
	{
		$this->vendor = $vendor;
	}

	/**
	 * Ensure master token columns exist (idempotent).
	 *
	 * @return void
	 */
	public function ensure_token_schema()
	{
		$master = $this->load->database('default', TRUE);
		if (!$master->table_exists('erp_clients')) {
			return;
		}
		$cols = array(
			'whatsapp_support_api_token_hash' => "VARCHAR(64) NULL",
			'whatsapp_support_api_token_prefix' => "VARCHAR(16) NULL",
			'whatsapp_support_api_token_status' => "ENUM('active','revoked') NULL DEFAULT NULL",
			'whatsapp_support_api_token_created_at' => "DATETIME NULL",
			'whatsapp_support_api_token_last_used_at' => "DATETIME NULL",
		);
		foreach ($cols as $name => $def) {
			$q = $master->query("SHOW COLUMNS FROM `erp_clients` LIKE " . $master->escape($name));
			if ($q && $q->num_rows() === 0) {
				$master->query("ALTER TABLE `erp_clients` ADD COLUMN `{$name}` {$def}");
			}
		}
		if (!$master->table_exists('whatsapp_support_api_log')) {
			$master->query("CREATE TABLE IF NOT EXISTS `whatsapp_support_api_log` (
				`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT(11) UNSIGNED NOT NULL,
				`path` VARCHAR(255) NOT NULL,
				`method` VARCHAR(10) NOT NULL,
				`http_status` SMALLINT NOT NULL DEFAULT 0,
				`error_code` VARCHAR(64) NULL,
				`phone_hash` VARCHAR(64) NULL,
				`ip_address` VARCHAR(45) NULL,
				`latency_ms` INT UNSIGNED NULL,
				`created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_vendor_created` (`vendor_id`, `created_at`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
		}
	}

	/**
	 * @param string $token
	 * @return array|null
	 */
	public function find_vendor_by_token($token)
	{
		$token = trim((string) $token);
		if ($token === '') {
			return NULL;
		}
		$this->ensure_token_schema();
		$hash = wa_support_hash_token($token);
		$master = $this->load->database('default', TRUE);
		$row = $master->where('whatsapp_support_api_token_hash', $hash)
			->where('whatsapp_support_api_token_status', 'active')
			->where('status', 'active')
			->get('erp_clients')
			->row_array();
		return $row ? $row : NULL;
	}

	/**
	 * @param int $vendor_id
	 * @return array|null
	 */
	public function get_vendor_token_meta($vendor_id)
	{
		$this->ensure_token_schema();
		$master = $this->load->database('default', TRUE);
		return $master->select('id, name, domain, whatsapp_support_api_token_prefix, whatsapp_support_api_token_status, whatsapp_support_api_token_created_at, whatsapp_support_api_token_last_used_at')
			->where('id', (int) $vendor_id)
			->get('erp_clients')
			->row_array();
	}

	/**
	 * @param int $vendor_id
	 * @return array {plain_token, prefix}
	 */
	public function issue_vendor_token($vendor_id)
	{
		$this->ensure_token_schema();
		$plain = wa_support_generate_token();
		$prefix = substr($plain, 0, 12);
		$master = $this->load->database('default', TRUE);
		$master->where('id', (int) $vendor_id)->update('erp_clients', array(
			'whatsapp_support_api_token_hash' => wa_support_hash_token($plain),
			'whatsapp_support_api_token_prefix' => $prefix,
			'whatsapp_support_api_token_status' => 'active',
			'whatsapp_support_api_token_created_at' => date('Y-m-d H:i:s'),
			'whatsapp_support_api_token_last_used_at' => NULL,
		));
		return array('plain_token' => $plain, 'prefix' => $prefix);
	}

	/**
	 * @param int $vendor_id
	 * @return bool
	 */
	public function revoke_vendor_token($vendor_id)
	{
		$this->ensure_token_schema();
		$master = $this->load->database('default', TRUE);
		$master->where('id', (int) $vendor_id)->update('erp_clients', array(
			'whatsapp_support_api_token_hash' => NULL,
			'whatsapp_support_api_token_prefix' => NULL,
			'whatsapp_support_api_token_status' => 'revoked',
			'whatsapp_support_api_token_created_at' => NULL,
			'whatsapp_support_api_token_last_used_at' => NULL,
		));
		return TRUE;
	}

	/**
	 * @param int $vendor_id
	 * @return void
	 */
	public function touch_token_last_used($vendor_id)
	{
		$master = $this->load->database('default', TRUE);
		$master->where('id', (int) $vendor_id)->update('erp_clients', array(
			'whatsapp_support_api_token_last_used_at' => date('Y-m-d H:i:s'),
		));
	}

	/**
	 * @param array $row
	 * @return void
	 */
	public function write_audit_log($row)
	{
		try {
			$master = $this->load->database('default', TRUE);
			if (!$master->table_exists('whatsapp_support_api_log')) {
				return;
			}
			$master->insert('whatsapp_support_api_log', array(
				'vendor_id' => (int) (isset($row['vendor_id']) ? $row['vendor_id'] : 0),
				'path' => substr((string) (isset($row['path']) ? $row['path'] : ''), 0, 255),
				'method' => substr((string) (isset($row['method']) ? $row['method'] : 'GET'), 0, 10),
				'http_status' => (int) (isset($row['http_status']) ? $row['http_status'] : 0),
				'error_code' => isset($row['error_code']) ? substr((string) $row['error_code'], 0, 64) : NULL,
				'phone_hash' => isset($row['phone_hash']) ? $row['phone_hash'] : NULL,
				'ip_address' => isset($row['ip_address']) ? substr((string) $row['ip_address'], 0, 45) : NULL,
				'latency_ms' => isset($row['latency_ms']) ? (int) $row['latency_ms'] : NULL,
				'created_at' => date('Y-m-d H:i:s'),
			));
		} catch (Exception $e) {
			log_message('error', 'whatsapp_support audit log failed: ' . $e->getMessage());
		}
	}

	/**
	 * @return array
	 */
	public function vendor_profile()
	{
		$v = $this->vendor;
		$modules = array();
		if ($this->db->table_exists('erp_features') && $this->db->table_exists('erp_client_features')) {
			$rows = $this->db->select('f.slug, f.name')
				->from('erp_client_features cf')
				->join('erp_features f', 'f.id = cf.feature_id', 'inner')
				->where('cf.client_id', (int) $v['id'])
				->where('cf.is_enabled', 1)
				->where('f.is_active', 1)
				->get()
				->result_array();
			foreach ($rows as $r) {
				$modules[] = array('slug' => $r['slug'], 'name' => $r['name']);
			}
		}
		return array(
			'vendor_id' => (int) $v['id'],
			'brand_name' => isset($v['name']) ? $v['name'] : '',
			'site_title' => isset($v['site_title']) ? $v['site_title'] : '',
			'domain' => isset($v['domain']) ? $v['domain'] : '',
			'storefront_base_url' => wa_support_storefront_base_url($v),
			'api_base_url' => wa_support_api_base_url($v),
			'modules' => $modules,
			'support' => array(
				'email' => NULL,
				'phone' => NULL,
			),
		);
	}

	/**
	 * @param string $q
	 * @param string $city
	 * @param int $limit
	 * @return array
	 */
	public function search_schools($q = '', $city = '', $limit = 20)
	{
		$limit = max(1, min(50, (int) $limit));
		$this->db->select('s.id, s.school_name, s.slug, s.short_code, s.is_private_bookset, s.status, c.name as city_name, st.name as state_name');
		$this->db->from('erp_schools s');
		$this->db->join('cities c', 'c.id = s.city_id', 'left');
		$this->db->join('states st', 'st.id = s.state_id', 'left');
		$this->db->where('s.vendor_id', (int) $this->vendor['id']);
		$this->db->where('s.status', 'active');
		$this->db->where('s.is_private_bookset', 0);
		if ($q !== '') {
			$this->db->group_start();
			$this->db->like('s.school_name', $q);
			$this->db->or_like('s.slug', $q);
			$this->db->group_end();
		}
		if ($city !== '') {
			$this->db->like('c.name', $city);
		}
		$this->db->order_by('s.school_name', 'ASC');
		$this->db->limit($limit);
		$rows = $this->db->get()->result_array();
		$out = array();
		$sf = wa_support_storefront_base_url($this->vendor);
		foreach ($rows as $r) {
			$out[] = $this->format_school_row($r, $sf);
		}
		return $out;
	}

	/**
	 * @param int $school_id
	 * @return array|null
	 */
	public function get_school($school_id)
	{
		$this->db->select('s.id, s.school_name, s.slug, s.short_code, s.is_private_bookset, s.status, s.address, s.pincode, c.name as city_name, st.name as state_name');
		$this->db->from('erp_schools s');
		$this->db->join('cities c', 'c.id = s.city_id', 'left');
		$this->db->join('states st', 'st.id = s.state_id', 'left');
		$this->db->where('s.id', (int) $school_id);
		$this->db->where('s.vendor_id', (int) $this->vendor['id']);
		$r = $this->db->get()->row_array();
		if (!$r) {
			return NULL;
		}
		return $this->format_school_row($r, wa_support_storefront_base_url($this->vendor), TRUE);
	}

	/**
	 * @param array $r
	 * @param string $sf
	 * @param bool $detail
	 * @return array
	 */
	protected function format_school_row($r, $sf, $detail = FALSE)
	{
		$url = $sf;
		if (!empty($r['short_code'])) {
			$url = $sf . 's/' . $r['short_code'];
		} elseif (!empty($r['slug'])) {
			$url = $sf . 'school/' . $r['slug'];
		}
		$row = array(
			'school_id' => (int) $r['id'],
			'name' => $r['school_name'],
			'city' => isset($r['city_name']) ? $r['city_name'] : '',
			'state' => isset($r['state_name']) ? $r['state_name'] : '',
			'storefront_url' => $url,
		);
		if ($detail) {
			$row['slug'] = isset($r['slug']) ? $r['slug'] : '';
			$row['address'] = isset($r['address']) ? $r['address'] : '';
			$row['pincode'] = isset($r['pincode']) ? $r['pincode'] : '';
		}
		return $row;
	}

	/**
	 * Grades that have active booksets for a school.
	 *
	 * @param int $school_id
	 * @param int|null $board_id
	 * @return array
	 */
	public function school_grades($school_id, $board_id = NULL)
	{
		if (!$this->db->table_exists('erp_booksets')) {
			return array();
		}
		$this->db->select('b.grade_id, b.board_id, COUNT(b.id) as bookset_count');
		$this->db->from('erp_booksets b');
		$this->db->where('b.school_id', (int) $school_id);
		$this->db->where('b.vendor_id', (int) $this->vendor['id']);
		$this->db->where('b.status', 'active');
		if ($board_id !== NULL && (int) $board_id > 0) {
			$this->db->where('b.board_id', (int) $board_id);
		}
		$this->db->group_by(array('b.grade_id', 'b.board_id'));
		$rows = $this->db->get()->result_array();

		$grade_names = array();
		if ($this->db->table_exists('erp_textbook_grades')) {
			$grows = $this->db->select('id, name')->get('erp_textbook_grades')->result_array();
			foreach ($grows as $g) {
				$grade_names[(int) $g['id']] = $g['name'];
			}
		}
		$board_names = array();
		if ($this->db->table_exists('erp_school_boards')) {
			$brows = $this->db->select('id, board_name')->get('erp_school_boards')->result_array();
			foreach ($brows as $b) {
				$board_names[(int) $b['id']] = $b['board_name'];
			}
		}

		$out = array();
		foreach ($rows as $r) {
			$gid = (int) $r['grade_id'];
			$bid = (int) $r['board_id'];
			$out[] = array(
				'grade_id' => $gid,
				'grade' => isset($grade_names[$gid]) ? $grade_names[$gid] : (string) $gid,
				'board_id' => $bid,
				'board' => isset($board_names[$bid]) ? $board_names[$bid] : '',
				'bookset_count' => (int) $r['bookset_count'],
			);
		}
		return $out;
	}

	/**
	 * Core resolve: school + grade (+ board) → availability + storefront URL.
	 *
	 * @param int $school_id
	 * @param string $grade grade id or name
	 * @param string $board board id or name
	 * @return array
	 */
	public function resolve_bookset($school_id, $grade = '', $board = '')
	{
		$school = $this->get_school($school_id);
		$sf = wa_support_storefront_base_url($this->vendor);
		$fallback_url = $school ? $school['storefront_url'] : $sf;

		if (!$school) {
			return array(
				'found' => FALSE,
				'message' => 'School not found. Please check the school name or browse the website.',
				'storefront_url' => $sf,
				'booksets' => array(),
			);
		}

		$grade_id = $this->resolve_grade_id($grade);
		$board_id = $this->resolve_board_id($board);

		$this->db->from('erp_booksets');
		$this->db->where('school_id', (int) $school_id);
		$this->db->where('vendor_id', (int) $this->vendor['id']);
		$this->db->where('status', 'active');
		if ($grade_id > 0) {
			$this->db->where('grade_id', $grade_id);
		}
		if ($board_id > 0) {
			$this->db->where('board_id', $board_id);
		}
		$booksets = $this->db->order_by('id', 'ASC')->get()->result_array();

		if (empty($booksets)) {
			return array(
				'found' => FALSE,
				'message' => 'No bookset found for this school/class. You can still browse or order on the website.',
				'storefront_url' => $fallback_url,
				'school' => $school,
				'booksets' => array(),
			);
		}

		$list = array();
		foreach ($booksets as $bs) {
			$price = $this->bookset_price_summary((int) $bs['id']);
			$list[] = array(
				'bookset_id' => (int) $bs['id'],
				'name' => !empty($bs['bookset_name']) ? $bs['bookset_name'] : ('Bookset #' . $bs['id']),
				'has_products' => (int) $bs['has_products'] === 1,
				'price_from' => $price['price_from'],
				'price_to' => $price['price_to'],
				'currency' => 'INR',
				'storefront_url' => $this->bookset_storefront_url($school, $bs),
			);
		}

		$primary = $list[0];
		return array(
			'found' => TRUE,
			'message' => 'Yes, a bookset is available. Order on the website using the link below.',
			'storefront_url' => $primary['storefront_url'],
			'school' => $school,
			'booksets' => $list,
			'price_from' => $primary['price_from'],
			'currency' => 'INR',
		);
	}

	/**
	 * @param int $bookset_id
	 * @return array|null
	 */
	public function get_bookset_summary($bookset_id)
	{
		$bs = $this->db->where('id', (int) $bookset_id)
			->where('vendor_id', (int) $this->vendor['id'])
			->where('status', 'active')
			->get('erp_booksets')
			->row_array();
		if (!$bs) {
			return NULL;
		}
		$school = $this->get_school((int) $bs['school_id']);
		$price = $this->bookset_price_summary((int) $bs['id']);
		return array(
			'bookset_id' => (int) $bs['id'],
			'name' => !empty($bs['bookset_name']) ? $bs['bookset_name'] : ('Bookset #' . $bs['id']),
			'school_id' => (int) $bs['school_id'],
			'school_name' => $school ? $school['name'] : '',
			'has_products' => (int) $bs['has_products'] === 1,
			'package_count' => (int) $bs['total_packages'],
			'price_from' => $price['price_from'],
			'price_to' => $price['price_to'],
			'currency' => 'INR',
			'storefront_url' => $this->bookset_storefront_url($school, $bs),
			'message' => 'Open the storefront link to view full package details and place an order.',
		);
	}

	/**
	 * @param array|null $school
	 * @param array $bs
	 * @return string
	 */
	protected function bookset_storefront_url($school, $bs)
	{
		$sf = wa_support_storefront_base_url($this->vendor);
		if ($school && !empty($school['storefront_url'])) {
			return $school['storefront_url'];
		}
		if (!empty($bs['slug'])) {
			return $sf . 'bookset/' . $bs['slug'];
		}
		return $sf;
	}

	/**
	 * @param int $bookset_id
	 * @return array
	 */
	protected function bookset_price_summary($bookset_id)
	{
		$from = NULL;
		$to = NULL;
		if ($this->db->table_exists('erp_bookset_packages')) {
			$pkgs = $this->db->where('bookset_id', $bookset_id)
				->where('status', 'active')
				->get('erp_bookset_packages')
				->result_array();
			foreach ($pkgs as $p) {
				$price = (float) $p['package_offer_price'];
				if ($price <= 0) {
					$price = (float) $p['package_price'];
				}
				if ($price <= 0) {
					continue;
				}
				$from = ($from === NULL) ? $price : min($from, $price);
				$to = ($to === NULL) ? $price : max($to, $price);
			}
		}
		return array('price_from' => $from, 'price_to' => $to);
	}

	/**
	 * @param string $grade
	 * @return int
	 */
	protected function resolve_grade_id($grade)
	{
		$grade = trim((string) $grade);
		if ($grade === '') {
			return 0;
		}
		if (ctype_digit($grade)) {
			return (int) $grade;
		}
		if (!$this->db->table_exists('erp_textbook_grades')) {
			return 0;
		}
		$row = $this->db->select('id')
			->from('erp_textbook_grades')
			->where('vendor_id', (int) $this->vendor['id'])
			->group_start()
			->where('name', $grade)
			->or_like('name', $grade)
			->group_end()
			->limit(1)
			->get()
			->row_array();
		return $row ? (int) $row['id'] : 0;
	}

	/**
	 * @param string $board
	 * @return int
	 */
	protected function resolve_board_id($board)
	{
		$board = trim((string) $board);
		if ($board === '') {
			return 0;
		}
		if (ctype_digit($board)) {
			return (int) $board;
		}
		if (!$this->db->table_exists('erp_school_boards')) {
			return 0;
		}
		$row = $this->db->select('id')
			->from('erp_school_boards')
			->where('vendor_id', (int) $this->vendor['id'])
			->group_start()
			->where('board_name', $board)
			->or_like('board_name', $board)
			->group_end()
			->limit(1)
			->get()
			->row_array();
		return $row ? (int) $row['id'] : 0;
	}

	/**
	 * @param string $type home|school|bookset|product
	 * @param array $params
	 * @return array
	 */
	public function build_storefront_link($type, $params = array())
	{
		$sf = wa_support_storefront_base_url($this->vendor);
		$type = strtolower(trim((string) $type));
		$url = $sf;
		switch ($type) {
			case 'school':
				$sid = isset($params['school_id']) ? (int) $params['school_id'] : 0;
				$school = $sid > 0 ? $this->get_school($sid) : NULL;
				$url = $school ? $school['storefront_url'] : $sf;
				break;
			case 'bookset':
				$bid = isset($params['bookset_id']) ? (int) $params['bookset_id'] : 0;
				$sum = $bid > 0 ? $this->get_bookset_summary($bid) : NULL;
				$url = $sum ? $sum['storefront_url'] : $sf;
				break;
			case 'product':
				$pid = isset($params['product_id']) ? (int) $params['product_id'] : 0;
				$url = $pid > 0 ? ($sf . 'product/' . $pid) : $sf;
				break;
			case 'home':
			default:
				$url = $sf;
				$type = 'home';
				break;
		}
		return array(
			'type' => $type,
			'storefront_url' => $url,
			'message' => 'Please complete your order on the website.',
		);
	}

	/**
	 * @param string $phone
	 * @return array|null
	 */
	public function customer_by_phone($phone)
	{
		$n = wa_support_normalize_phone($phone);
		if ($n === '' || !$this->db->table_exists('users')) {
			return NULL;
		}
		$user = $this->db->group_start()
			->where('phone_number', $n)
			->or_where('phone_number', '91' . $n)
			->or_where('phone_number', '+91' . $n)
			->or_like('phone_number', $n, 'before')
			->group_end()
			->order_by('id', 'DESC')
			->limit(1)
			->get('users')
			->row_array();
		if (!$user) {
			return NULL;
		}
		return array(
			'customer_id' => (int) $user['id'],
			'name' => !empty($user['username']) ? $user['username'] : (!empty($user['firm_name']) ? $user['firm_name'] : ''),
			'phone_masked' => wa_support_mask_phone($user['phone_number']),
			'email_masked' => wa_support_mask_email(isset($user['email']) ? $user['email'] : ''),
			'found' => TRUE,
		);
	}

	/**
	 * Find or create lightweight customer by phone (for concerns).
	 *
	 * @param string $phone
	 * @param string $name
	 * @return int user_id
	 */
	public function ensure_customer_by_phone($phone, $name = '')
	{
		$n = wa_support_normalize_phone($phone);
		if ($n === '') {
			return 0;
		}
		$existing = $this->customer_by_phone($n);
		if ($existing) {
			return (int) $existing['customer_id'];
		}
		$data = array(
			'username' => $name !== '' ? $name : ('WhatsApp ' . $n),
			'phone_number' => $n,
			'dial_code' => '+91',
			'country_code' => 'IN',
			'email' => $n . '@whatsapp.local',
			'status' => 1,
			'role' => 'member',
			'vendor_id' => (int) $this->vendor['id'],
			'created_at' => date('Y-m-d H:i:s'),
		);
		$this->db->insert('users', $data);
		return (int) $this->db->insert_id();
	}

	/**
	 * @param string $order_ref order_unique_id or numeric id
	 * @param string $phone
	 * @return array|null
	 */
	public function order_lookup($order_ref, $phone)
	{
		$order = $this->find_order($order_ref);
		if (!$order) {
			return NULL;
		}
		if (!$this->order_owned_by_phone($order, $phone)) {
			return NULL;
		}
		return $this->format_order($order);
	}

	/**
	 * @param string $phone
	 * @param int $limit
	 * @return array
	 */
	public function orders_by_phone($phone, $limit = 10)
	{
		$n = wa_support_normalize_phone($phone);
		$limit = max(1, min(50, (int) $limit));
		if ($n === '' || !$this->db->table_exists('tbl_order_details')) {
			return array();
		}
		$this->db->from('tbl_order_details');
		$this->db->group_start();
		$this->db->like('user_phone', $n);
		$this->db->or_where('user_phone', $n);
		$this->db->or_where('user_phone', '91' . $n);
		$this->db->group_end();
		$this->db->order_by('id', 'DESC');
		$this->db->limit($limit);
		$rows = $this->db->get()->result_array();
		$out = array();
		foreach ($rows as $r) {
			$out[] = $this->format_order($r);
		}
		return $out;
	}

	/**
	 * @param string $order_ref
	 * @param string $phone
	 * @return array|null
	 */
	public function order_payment($order_ref, $phone)
	{
		$order = $this->find_order($order_ref);
		if (!$order || !$this->order_owned_by_phone($order, $phone)) {
			return NULL;
		}
		$ps = strtolower(trim((string) (isset($order['payment_status']) ? $order['payment_status'] : '')));
		$paid = in_array($ps, array('success', 'paid', 'captured', '1', 'complete', 'completed'), true);
		$failed = in_array($ps, array('failed', 'failure', 'fail'), true);
		return array(
			'order_id' => $order['order_unique_id'],
			'payment_status' => isset($order['payment_status']) ? $order['payment_status'] : '',
			'payment_method' => isset($order['payment_method']) ? $order['payment_method'] : '',
			'amount' => isset($order['payable_amt']) ? (float) $order['payable_amt'] : 0,
			'currency' => isset($order['currency_code']) ? $order['currency_code'] : 'INR',
			'is_paid' => $paid,
			'is_failed' => $failed,
			'payment_id' => isset($order['payment_id']) ? $order['payment_id'] : NULL,
			'message' => $paid
				? 'Payment received for this order.'
				: ($failed ? 'Payment appears failed. Please raise a concern or retry on the website.' : 'Payment status is pending or incomplete.'),
		);
	}

	/**
	 * @param string $order_ref
	 * @param string $phone
	 * @return array|null
	 */
	public function order_tracking($order_ref, $phone)
	{
		$order = $this->find_order($order_ref);
		if (!$order || !$this->order_owned_by_phone($order, $phone)) {
			return NULL;
		}
		return array(
			'order_id' => $order['order_unique_id'],
			'status' => wa_support_map_order_status(
				isset($order['order_status']) ? $order['order_status'] : '',
				isset($order['payment_status']) ? $order['payment_status'] : '',
				isset($order['delivery_mode']) ? $order['delivery_mode'] : ''
			),
			'courier' => !empty($order['courier_name']) ? $order['courier_name'] : (isset($order['courier']) ? $order['courier'] : ''),
			'awb_no' => isset($order['awb_no']) ? $order['awb_no'] : '',
			'tracking_id' => isset($order['tracking_id']) ? $order['tracking_id'] : '',
			'track_url' => isset($order['track_url']) ? $order['track_url'] : '',
			'delivery_mode' => isset($order['delivery_mode']) ? $order['delivery_mode'] : '',
			'message' => !empty($order['track_url'])
				? 'Track your shipment using the tracking link.'
				: 'Tracking details are not available yet.',
		);
	}

	/**
	 * @param string $order_ref
	 * @return array|null
	 */
	protected function find_order($order_ref)
	{
		$order_ref = trim((string) $order_ref);
		if ($order_ref === '' || !$this->db->table_exists('tbl_order_details')) {
			return NULL;
		}
		$this->db->from('tbl_order_details');
		if (ctype_digit($order_ref)) {
			$this->db->group_start();
			$this->db->where('id', (int) $order_ref);
			$this->db->or_where('order_unique_id', $order_ref);
			$this->db->group_end();
		} else {
			$this->db->where('order_unique_id', $order_ref);
		}
		return $this->db->limit(1)->get()->row_array();
	}

	/**
	 * @param array $order
	 * @param string $phone
	 * @return bool
	 */
	protected function order_owned_by_phone($order, $phone)
	{
		$n = wa_support_normalize_phone($phone);
		if ($n === '') {
			return FALSE;
		}
		$candidates = array(
			isset($order['user_phone']) ? $order['user_phone'] : '',
		);
		if (!empty($order['user_id']) && $this->db->table_exists('users')) {
			$u = $this->db->select('phone_number')->where('id', (int) $order['user_id'])->get('users')->row_array();
			if ($u) {
				$candidates[] = $u['phone_number'];
			}
		}
		if ($this->db->table_exists('tbl_order_address') && !empty($order['order_address'])) {
			$a = $this->db->where('id', (int) $order['order_address'])->get('tbl_order_address')->row_array();
			if ($a) {
				if (!empty($a['mobile_no'])) {
					$candidates[] = $a['mobile_no'];
				}
				if (!empty($a['billing_mobile_no'])) {
					$candidates[] = $a['billing_mobile_no'];
				}
				if (!empty($a['alter_mobile_no'])) {
					$candidates[] = $a['alter_mobile_no'];
				}
			}
		}
		foreach ($candidates as $c) {
			if (wa_support_normalize_phone($c) === $n) {
				return TRUE;
			}
		}
		return FALSE;
	}

	/**
	 * @param array $order
	 * @return array
	 */
	protected function format_order($order)
	{
		return array(
			'order_id' => $order['order_unique_id'],
			'internal_id' => (int) $order['id'],
			'status' => wa_support_map_order_status(
				isset($order['order_status']) ? $order['order_status'] : '',
				isset($order['payment_status']) ? $order['payment_status'] : '',
				isset($order['delivery_mode']) ? $order['delivery_mode'] : ''
			),
			'order_status_code' => isset($order['order_status']) ? (int) $order['order_status'] : NULL,
			'payment_status' => isset($order['payment_status']) ? $order['payment_status'] : '',
			'order_date' => isset($order['order_date']) ? $order['order_date'] : '',
			'payable_amt' => isset($order['payable_amt']) ? (float) $order['payable_amt'] : 0,
			'currency' => isset($order['currency_code']) ? $order['currency_code'] : 'INR',
			'type_order' => isset($order['type_order']) ? $order['type_order'] : '',
			'awb_no' => isset($order['awb_no']) ? $order['awb_no'] : '',
			'track_url' => isset($order['track_url']) ? $order['track_url'] : '',
		);
	}

	/**
	 * @return array
	 */
	public function concern_categories()
	{
		return array(
			array('code' => 'order_status', 'label' => 'Order status'),
			array('code' => 'delivery', 'label' => 'Delivery'),
			array('code' => 'product', 'label' => 'Product'),
			array('code' => 'payment', 'label' => 'Payment'),
			array('code' => 'other', 'label' => 'Other'),
		);
	}

	/**
	 * @param array $payload
	 * @return array|null
	 */
	public function create_concern($payload)
	{
		if (!$this->db->table_exists('tbl_user_concerns')) {
			return NULL;
		}
		$phone = isset($payload['phone']) ? $payload['phone'] : '';
		$user_id = $this->ensure_customer_by_phone($phone, isset($payload['name']) ? $payload['name'] : '');
		if ($user_id <= 0) {
			return NULL;
		}
		$type = isset($payload['concern_type']) ? $payload['concern_type'] : 'other';
		$allowed = array('order_status', 'delivery', 'product', 'payment', 'other');
		if (!in_array($type, $allowed, TRUE)) {
			$type = 'other';
		}
		$order_id = 0;
		if (!empty($payload['order_id'])) {
			$ord = $this->find_order($payload['order_id']);
			if ($ord && $this->order_owned_by_phone($ord, $phone)) {
				$order_id = (int) $ord['id'];
			}
		}
		$row = array(
			'user_id' => $user_id,
			'order_id' => $order_id > 0 ? $order_id : NULL,
			'concern_type' => $type,
			'message' => isset($payload['message']) ? trim((string) $payload['message']) : '',
			'contact_preference' => 'whatsapp',
			'status' => 'pending',
			'created_at' => date('Y-m-d H:i:s'),
			'updated_at' => date('Y-m-d H:i:s'),
		);
		if ($row['message'] === '') {
			return NULL;
		}
		$this->db->insert('tbl_user_concerns', $row);
		$id = (int) $this->db->insert_id();
		return array(
			'concern_id' => $id,
			'status' => 'pending',
			'message' => 'Your concern has been registered. Our team will respond soon.',
		);
	}

	/**
	 * @param int $concern_id
	 * @param string $phone
	 * @return array|null
	 */
	public function get_concern($concern_id, $phone)
	{
		if (!$this->db->table_exists('tbl_user_concerns')) {
			return NULL;
		}
		$c = $this->db->where('id', (int) $concern_id)->get('tbl_user_concerns')->row_array();
		if (!$c) {
			return NULL;
		}
		$user = $this->db->select('phone_number')->where('id', (int) $c['user_id'])->get('users')->row_array();
		if (!$user || wa_support_normalize_phone($user['phone_number']) !== wa_support_normalize_phone($phone)) {
			return NULL;
		}
		return $this->format_concern($c);
	}

	/**
	 * @param string $phone
	 * @param int $limit
	 * @return array
	 */
	public function concerns_by_phone($phone, $limit = 10)
	{
		$n = wa_support_normalize_phone($phone);
		$limit = max(1, min(50, (int) $limit));
		if ($n === '' || !$this->db->table_exists('tbl_user_concerns')) {
			return array();
		}
		$this->db->select('c.*');
		$this->db->from('tbl_user_concerns c');
		$this->db->join('users u', 'u.id = c.user_id', 'inner');
		$this->db->group_start();
		$this->db->where('u.phone_number', $n);
		$this->db->or_like('u.phone_number', $n, 'before');
		$this->db->group_end();
		$this->db->order_by('c.id', 'DESC');
		$this->db->limit($limit);
		$rows = $this->db->get()->result_array();
		$out = array();
		foreach ($rows as $r) {
			$out[] = $this->format_concern($r);
		}
		return $out;
	}

	/**
	 * @param array $c
	 * @return array
	 */
	protected function format_concern($c)
	{
		return array(
			'concern_id' => (int) $c['id'],
			'concern_type' => $c['concern_type'],
			'status' => $c['status'],
			'message' => $c['message'],
			'admin_response' => isset($c['admin_response']) ? $c['admin_response'] : NULL,
			'created_at' => isset($c['created_at']) ? $c['created_at'] : NULL,
			'updated_at' => isset($c['updated_at']) ? $c['updated_at'] : NULL,
		);
	}

	/**
	 * @param string $q
	 * @param string $type
	 * @param int $limit
	 * @return array
	 */
	public function search_products($q, $type = '', $limit = 10)
	{
		$q = trim((string) $q);
		$limit = max(1, min(30, (int) $limit));
		if ($q === '' || !$this->db->table_exists('erp_products')) {
			return array();
		}
		$this->db->select('id, product_name, type, sku, selling_price, product_mrp');
		$this->db->from('erp_products');
		$this->db->where('is_deleted', 0);
		if ($this->db->field_exists('show_on_website', 'erp_products')) {
			$this->db->where('show_on_website', 1);
		}
		if ($type !== '') {
			$this->db->where('type', $type);
		}
		$this->db->group_start();
		$this->db->like('product_name', $q);
		$this->db->or_like('sku', $q);
		$this->db->group_end();
		$this->db->limit($limit);
		$rows = $this->db->get()->result_array();
		$sf = wa_support_storefront_base_url($this->vendor);
		$out = array();
		foreach ($rows as $r) {
			$price = (float) $r['selling_price'];
			if ($price <= 0) {
				$price = (float) $r['product_mrp'];
			}
			$out[] = array(
				'product_id' => (int) $r['id'],
				'name' => $r['product_name'],
				'type' => $r['type'],
				'sku' => $r['sku'],
				'price' => $price,
				'currency' => 'INR',
				'storefront_url' => $sf . 'product/' . $r['id'],
			);
		}
		return $out;
	}

	/**
	 * @param string $type
	 * @return array
	 */
	public function get_policies($type = '')
	{
		$all = array(
			'shipping' => 'Shipping timelines depend on your delivery mode (home / school / store). Track status from your order page.',
			'return' => 'Return and refund policies vary by product type. Contact support with your order ID for assistance.',
			'payment' => 'Payments are completed on the secure storefront checkout. Never share OTP, UPI PIN, or card details on WhatsApp.',
		);
		$type = strtolower(trim((string) $type));
		if ($type !== '' && isset($all[$type])) {
			return array('type' => $type, 'text' => $all[$type]);
		}
		$items = array();
		foreach ($all as $k => $text) {
			$items[] = array('type' => $k, 'text' => $text);
		}
		return array('policies' => $items);
	}
}
