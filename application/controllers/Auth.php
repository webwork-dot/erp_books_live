<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Unified Authentication Controller
 *
 * Handles login for all user types (Admin, Vendor, etc.)
 * Automatically detects user type and redirects to appropriate dashboard
 *
 * @package		ERP
 * @subpackage	Controllers
 * @category	Controllers
 * @author		ERP Team
 */
class Auth extends CI_Controller
{
	/** @var string Set when staff credentials match but login is blocked (e.g. app_only). */
	private $staff_login_block_reason = '';

	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Erp_user_model');
		$this->load->model('Erp_client_model');
		$this->load->library('form_validation');
		$this->load->helper('url');
	}
	
	/**
	 * Unified login page
	 *
	 * @return	void
	 */
	public function login()
	{
		// Check if already logged in and redirect based on user type
		if ($this->session->userdata('erp_logged_in'))
		{
			$this->redirectBasedOnUserType();
			return;
		}
		
		if ($this->session->userdata('vendor_logged_in'))
		{
			redirect($this->safe_post_login_redirect('dashboard'), 'refresh');
			return;
		}

		$resolved = $this->resolve_vendor_from_request();
		
		// Set validation rules
		$this->form_validation->set_rules('username', 'Username', 'required|trim');
		$this->form_validation->set_rules('password', 'Password', 'required');
		
		if ($this->form_validation->run() == FALSE)
		{
			$view = $this->prepare_login_view_data($resolved);
			$view['login_redirect'] = $this->read_login_redirect_param();
			$this->load->view('auth/login', $view);
			return;
		}

		// Process login
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		// When host resolves to a vendor (e.g. master.kirtibook.in), only that
		// vendor (or their staff) may sign in — never another tenant.
		$domain_vendor = (!empty($resolved['vendor']) && is_array($resolved['vendor'])) ? $resolved['vendor'] : null;
		$domain_bound = ($domain_vendor && isset($domain_vendor['status']) && $domain_vendor['status'] === 'active');
		
		// First, check in erp_users table
		$user = $this->Erp_user_model->getUserByUsername($username);
		
		if ($user && $this->Erp_user_model->verifyPassword($password, $user['password']))
		{
			$role_name = isset($user['role_name']) ? strtolower($user['role_name']) : '';
			
			if ($role_name === 'vendor')
			{
				$vendor = $this->Erp_client_model->getClientByUsername($username);
				
				if ($vendor && $vendor['status'] === 'active')
				{
					if ($domain_bound && (int) $vendor['id'] !== (int) $domain_vendor['id'])
					{
						$data = $this->prepare_login_view_data($resolved);
						$data['error'] = 'Invalid username or password.';
						$this->load->view('auth/login', $data);
						return;
					}
					$this->set_vendor_session($vendor, $user);
					$this->Erp_user_model->updateLastLogin($user['id']);
					redirect($this->safe_post_login_redirect('dashboard'), 'refresh');
					return;
				}

				$data = $this->prepare_login_view_data($resolved);
				$data['error'] = 'Your vendor account is not active. Please contact administrator.';
				$this->load->view('auth/login', $data);
				return;
			}

			// Super admin / ERP roles: allow on unbound/master hosts only.
			// On a vendor storefront domain, do not open erp-admin via vendor URL.
			if ($domain_bound)
			{
				$data = $this->prepare_login_view_data($resolved);
				$data['error'] = 'Admin accounts cannot sign in on a vendor store domain. Use the ERP admin URL.';
				$this->load->view('auth/login', $data);
				return;
			}

			$session_data = array(
				'erp_user_id' => $user['id'],
				'erp_username' => $user['username'],
				'erp_email' => $user['email'],
				'erp_role_id' => $user['role_id'],
				'erp_role_name' => isset($user['role_name']) ? $user['role_name'] : '',
				'erp_permissions' => isset($user['permissions']) ? $user['permissions'] : array(),
				'erp_logged_in' => TRUE,
				'user_type' => 'admin'
			);
			
			$this->session->set_userdata($session_data);
			$this->Erp_user_model->updateLastLogin($user['id']);
			redirect('erp-admin/dashboard', 'refresh');
			return;
		}

		// Legacy vendor login via erp_clients
		$vendor = $this->Erp_client_model->getClientByUsername($username);
		
		if ($vendor && $vendor['status'] === 'active' && $this->Erp_client_model->verifyPassword($password, $vendor['password']))
		{
			if ($domain_bound && (int) $vendor['id'] !== (int) $domain_vendor['id'])
			{
				$data = $this->prepare_login_view_data($resolved);
				$data['error'] = 'Invalid username or password.';
				$this->load->view('auth/login', $data);
				return;
			}
			$this->set_vendor_session($vendor);
			redirect($this->safe_post_login_redirect('dashboard'), 'refresh');
			return;
		}

		// Vendor staff login:
		// - On vendor domain / ?domain=: check that tenant only
		// - On master (no vendor resolved): scan active vendor tenants
		$staff_ok = FALSE;
		if ($domain_bound) {
			$staff_ok = $this->try_vendor_staff_login($domain_vendor, $username, $password);
		} else {
			$staff_ok = $this->try_vendor_staff_login_across_tenants($username, $password);
		}
		if ($staff_ok) {
			$home = $this->resolve_staff_home_path();
			if ((int) $this->session->userdata('vendor_staff_app_only') === 1) {
				$home = 'pos-app';
			}
			redirect($this->safe_post_login_redirect($home), 'refresh');
			return;
		}

		$data = $this->prepare_login_view_data($resolved);
		$data['login_redirect'] = $this->read_login_redirect_param();
		if ($this->staff_login_block_reason === 'app_only') {
			$data['error'] = 'This staff account is App-only. Sign in using the POS app link — web ERP login is not allowed.';
		} else {
			$data['error'] = 'Invalid username or password.';
		}
		$this->load->view('auth/login', $data);
	}
	
	/**
	 * Logout
	 *
	 * @return	void
	 */
	public function logout()
	{
		$next = $this->read_login_redirect_param();
		if ($next === '') {
			$ref = isset($_SERVER['HTTP_REFERER']) ? (string)$_SERVER['HTTP_REFERER'] : '';
			$path = (string)parse_url($ref, PHP_URL_PATH);
			if ($path !== '' && preg_match('#/pos-app(/|$)#', $path)) {
				$next = 'pos-app';
			}
		}
		$this->session->sess_destroy();
		$this->session->set_flashdata('success', 'You have been logged out successfully.');
		if ($next !== '') {
			redirect('auth/login?redirect=' . rawurlencode($next), 'refresh');
		}
		redirect('auth/login', 'refresh');
	}
	
	/**
	 * Redirect based on user type
	 *
	 * @return	void
	 */
	private function redirectBasedOnUserType()
	{
		$user_type = $this->session->userdata('user_type');
		
		if ($user_type === 'vendor')
		{
			redirect('dashboard', 'refresh');
		}
		else
		{
			redirect('erp-admin/dashboard', 'refresh');
		}
	}

	/**
	 * Resolve vendor from HTTP host, URI, or ?domain= query (local testing).
	 *
	 * @return	array{vendor:?array,domain:?string}
	 */
	private function resolve_vendor_from_request()
	{
		$result = array('vendor' => null, 'domain' => null);

		$http_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
		if (strpos($http_host, ':') !== false) {
			$http_host = substr($http_host, 0, strpos($http_host, ':'));
		}

		$reserved_routes = array('erp-admin', 'api', 'frontend', 'vendor', 'Vendor', 'auth', 'client-admin', 'school-admin', 'login', 'logout', 'dashboard');
		$vendor = null;
		$vendor_base_domain = null;

		// 1) Production / vhost: match host (skip pure localhost / 127.0.0.1)
		$is_local_host = ($http_host === 'localhost' || $http_host === '127.0.0.1' || strpos($http_host, 'localhost') === 0);
		if (!$is_local_host && !empty($http_host) && strpos($http_host, 'erp-admin') === false) {
			$vendor = $this->Erp_client_model->getClientByDomain($http_host);
			if ($vendor) {
				$vendor_base_domain = $this->Erp_client_model->extractBaseDomain($vendor['domain']);
				if (empty($vendor_base_domain)) {
					$vendor_base_domain = $vendor['domain'];
				}
			}
		}

		// 2) Path-based: /{vendor-domain}/login
		if (!$vendor) {
			$segment = $this->uri->segment(1);
			if (!empty($segment) && !in_array($segment, $reserved_routes, true)) {
				$vendor = $this->Erp_client_model->getClientByDomain($segment);
				if ($vendor) {
					$vendor_base_domain = $this->Erp_client_model->extractBaseDomain($vendor['domain']);
					if (empty($vendor_base_domain)) {
						$vendor_base_domain = $vendor['domain'];
					}
				}
			}
		}

		// 3) Explicit ?domain=kirtibook.in (useful on localhost)
		if (!$vendor) {
			$q_domain = trim((string) $this->input->get('domain'));
			if ($q_domain !== '') {
				$vendor = $this->Erp_client_model->getClientByDomain($q_domain);
				if ($vendor) {
					$vendor_base_domain = $this->Erp_client_model->extractBaseDomain($vendor['domain']);
					if (empty($vendor_base_domain)) {
						$vendor_base_domain = $vendor['domain'];
					}
				}
			}
		}

		if ($vendor) {
			$result['vendor'] = $vendor;
			$result['domain'] = $vendor_base_domain;
		}

		return $result;
	}

	/**
	 * Build view data for login (vendor branding or admin fallback).
	 *
	 * @param	array	$resolved
	 * @return	array
	 */
	private function prepare_login_view_data($resolved)
	{
		$data = array(
			'title' => 'Login',
			'vendor' => null,
			'vendor_domain' => null,
			'branding' => $this->get_admin_branding()
		);

		if (!empty($resolved['vendor'])) {
			$data['vendor'] = $resolved['vendor'];
			$data['vendor_domain'] = $resolved['domain'];
			$data['branding'] = $this->get_vendor_branding($resolved['vendor']);
			$data['title'] = htmlspecialchars($resolved['vendor']['name']) . ' Login';
		}

		if ($this->session->flashdata('success')) {
			$data['success'] = $this->session->flashdata('success');
		}
		if ($this->session->flashdata('error')) {
			$data['error'] = $this->session->flashdata('error');
		}

		return $data;
	}

	/**
	 * Admin / platform branding for generic login.
	 *
	 * @return	array
	 */
	private function get_admin_branding()
	{
		$logo = base_url('assets/images/logo.png');
		return array(
			'mode' => 'admin',
			'name' => 'Web Work',
			'tagline' => 'School ecommerce ERP for books, uniforms & more',
			'logo' => $logo,
			'logo_fallback' => base_url('assets/template/img/logo.svg'),
			'primary' => '#0B1F3A',
			'accent' => '#C8102E',
			'panel_text' => '#F7F4EF',
			'form_action' => 'auth/login'
		);
	}

	/**
	 * Map vendor sidebar theme key / hex → palette used on login.
	 * Matches assets/css/vendor-sidebar-colors.css + custom hex from erp_clients.sidebar_color.
	 *
	 * @param	string	$sidebar_color	sidebarbg1..6 or #RRGGBB
	 * @return	array{primary:string,accent:string}
	 */
	private function resolve_sidebar_palette($sidebar_color)
	{
		$themes = array(
			'sidebarbg1' => array('primary' => '#7539ff', 'accent' => '#5B2ECC'),
			'sidebarbg2' => array('primary' => '#3550DC', 'accent' => '#2E42B8'),
			'sidebarbg3' => array('primary' => '#22C55E', 'accent' => '#16A34A'),
			'sidebarbg4' => array('primary' => '#F59E0B', 'accent' => '#D97706'),
			'sidebarbg5' => array('primary' => '#DC2626', 'accent' => '#B91C1C'),
			'sidebarbg6' => array('primary' => '#1F2937', 'accent' => '#111827'),
		);

		$key = trim((string) $sidebar_color);
		if ($key === '') {
			$key = 'sidebarbg1';
		}

		if (isset($themes[$key])) {
			return $themes[$key];
		}

		if (preg_match('/^#[0-9A-Fa-f]{6}$/', $key)) {
			$hex = substr($key, 1);
			$r = hexdec(substr($hex, 0, 2));
			$g = hexdec(substr($hex, 2, 2));
			$b = hexdec(substr($hex, 4, 2));
			$dark = sprintf(
				'#%02x%02x%02x',
				max(0, (int) floor($r * 0.8)),
				max(0, (int) floor($g * 0.8)),
				max(0, (int) floor($b * 0.8))
			);
			return array('primary' => strtoupper($key), 'accent' => strtoupper($dark));
		}

		return $themes['sidebarbg1'];
	}

	/**
	 * Vendor branding from client record + site settings.
	 * Left panel + Sign In button use the same color as the vendor sidebar.
	 *
	 * @param	array	$vendor
	 * @return	array
	 */
	private function get_vendor_branding($vendor)
	{
		$sidebar_color = !empty($vendor['sidebar_color']) ? $vendor['sidebar_color'] : 'sidebarbg1';
		$palette = $this->resolve_sidebar_palette($sidebar_color);
		$primary = $palette['primary'];
		$accent = $palette['accent'];
		$tagline = 'Sign in to manage orders, inventory & storefront';

		$logo = '';
		if (!empty($vendor['logo'])) {
			$logo_path = ltrim((string) $vendor['logo'], '/');
			if (file_exists(FCPATH . $logo_path)) {
				$logo = base_url($logo_path);
			}
		}
		if ($logo === '') {
			$logo = base_url('assets/images/logo.png');
		}

		try {
			$this->load->model('Vendor_site_settings_model');
			$settings = $this->Vendor_site_settings_model->get_settings((int) $vendor['id']);
			if (is_array($settings)) {
				if (!empty($settings['site_description'])) {
					$tagline = $settings['site_description'];
				} elseif (!empty($settings['site_title'])) {
					$tagline = $settings['site_title'];
				}
				if (!empty($settings['logo_path'])) {
					$lp = ltrim((string) $settings['logo_path'], '/');
					if (file_exists(FCPATH . $lp)) {
						$logo = base_url($lp);
					}
				}
			}
		} catch (Exception $e) {
			log_message('error', 'Login branding settings: ' . $e->getMessage());
		}

		return array(
			'mode' => 'vendor',
			'name' => isset($vendor['name']) ? $vendor['name'] : 'Vendor',
			'tagline' => $tagline,
			'logo' => $logo,
			'logo_fallback' => base_url('assets/template/img/logo.svg'),
			'primary' => $primary,
			'accent' => $accent,
			'sidebar_color' => $sidebar_color,
			'panel_text' => '#ffffff',
			'form_action' => 'auth/login'
		);
	}

	/**
	 * Persist vendor session after successful login.
	 *
	 * @param	array		$vendor
	 * @param	array|null	$user
	 * @param	array|null	$staff	vendor_staff row when logging in as staff
	 * @return	void
	 */
	private function set_vendor_session($vendor, $user = null, $staff = null)
	{
		// Always bind session domain to the authenticated vendor's own domain —
		// never overwrite from HTTP_HOST (that leaked other tenants onto this host).
		$base_domain = $vendor['domain'];
		$extracted = $this->Erp_client_model->extractBaseDomain($vendor['domain']);
		if (!empty($extracted)) {
			$base_domain = $extracted;
		}

		$session_data = array(
			'vendor_id' => $vendor['id'],
			'vendor_name' => $vendor['name'],
			'vendor_domain' => $base_domain,
			'domain_url' => $vendor['domain'],
			'vendor_username' => $vendor['username'],
			'vendor_logged_in' => TRUE,
			'user_type' => 'vendor',
			'vendor_is_owner' => empty($staff),
			'vendor_staff_id' => null,
			'vendor_staff_name' => null,
			'vendor_staff_modules' => array(),
			'vendor_staff_warehouse_ids' => array(),
			'vendor_staff_app_only' => 0,
			'vendor_staff_app_counter_type' => null,
			'vendor_staff_app_school_id' => 0,
		);

		if ($user) {
			$session_data['erp_user_id'] = $user['id'];
			$session_data['erp_role_name'] = 'vendor';
		}

		if (!empty($staff) && is_array($staff)) {
			$session_data['vendor_is_owner'] = FALSE;
			$session_data['vendor_staff_id'] = (int) $staff['id'];
			$session_data['vendor_staff_name'] = isset($staff['name']) ? $staff['name'] : $staff['username'];
			$session_data['vendor_username'] = $staff['username'];
			$session_data['vendor_staff_modules'] = isset($staff['_modules']) && is_array($staff['_modules'])
				? $staff['_modules']
				: array();
			$session_data['vendor_staff_warehouse_ids'] = isset($staff['_warehouse_ids']) && is_array($staff['_warehouse_ids'])
				? $staff['_warehouse_ids']
				: array();
			$session_data['vendor_staff_app_only'] = !empty($staff['app_only']) ? (int) $staff['app_only'] : 0;
			$session_data['vendor_staff_app_counter_type'] = !empty($staff['app_counter_type']) ? (string) $staff['app_counter_type'] : null;
			$session_data['vendor_staff_app_school_id'] = !empty($staff['app_school_id']) ? (int) $staff['app_school_id'] : 0;
		}

		$this->session->set_userdata($session_data);
	}

	/**
	 * Attempt vendor_staff login against the tenant database.
	 *
	 * @param	array	$vendor
	 * @param	string	$username
	 * @param	string	$password
	 * @return	bool
	 */
	private function try_vendor_staff_login($vendor, $username, $password)
	{
		if (empty($vendor['database_name'])) {
			return FALSE;
		}

		$owner_username = isset($vendor['username']) ? trim((string) $vendor['username']) : '';
		if ($owner_username !== '' && strcasecmp($owner_username, trim((string) $username)) === 0) {
			return FALSE;
		}

		$this->load->library('Tenant');
		if (!$this->tenant->switchDatabase($vendor)) {
			log_message('error', 'Staff login: failed to switch to vendor DB ' . $vendor['database_name']);
			return FALSE;
		}

		$this->load->model('Vendor_staff_model');
		$staff = $this->Vendor_staff_model->get_by_username($username);
		if (!$staff || !$this->Vendor_staff_model->verify_password($password, $staff['password'])) {
			return FALSE;
		}

		$app_only = !empty($staff['app_only']) && (int) $staff['app_only'] === 1;
		$redir = $this->read_login_redirect_param();
		$is_pos_login = ($redir !== '' && preg_match('#^pos-app(/|$)#', $redir));
		if ($app_only && !$is_pos_login) {
			$this->staff_login_block_reason = 'app_only';
			return FALSE;
		}

		$staff['_modules'] = $this->Vendor_staff_model->get_permission_keys((int) $staff['id']);
		$staff['_warehouse_ids'] = $this->Vendor_staff_model->get_warehouse_ids((int) $staff['id']);
		$this->Vendor_staff_model->touch_last_login((int) $staff['id']);
		$this->set_vendor_session($vendor, null, $staff);
		// POS app already shows staff in the shell — skip ERP-style login toast there.
		if (!$is_pos_login) {
			$staff_label = !empty($staff['name']) ? trim((string) $staff['name']) : trim((string) $staff['username']);
			$this->session->set_flashdata(
				'success',
				'Staff login' . ($staff_label !== '' ? (': ' . $staff_label) : '') . '.'
			);
		}
		return TRUE;
	}

	/**
	 * Master-domain staff login: find matching staff across active vendor DBs.
	 *
	 * @param	string	$username
	 * @param	string	$password
	 * @return	bool
	 */
	private function try_vendor_staff_login_across_tenants($username, $password)
	{
		$username = trim((string) $username);
		if ($username === '' || $password === '') {
			return FALSE;
		}

		$master_db = isset($this->db->database) ? (string) $this->db->database : '';
		$vendors = $this->Erp_client_model->getAllClients(array('status' => 'active'));
		if (empty($vendors) || !is_array($vendors)) {
			return FALSE;
		}

		foreach ($vendors as $vendor) {
			if (empty($vendor['database_name'])) {
				continue;
			}

			// Local/master scan: ignore remote dedicated DB users (they fail on localhost)
			$scan_vendor = $vendor;
			$scan_vendor['db_username'] = '';
			$scan_vendor['db_password'] = '';

			if ($this->try_vendor_staff_login($scan_vendor, $username, $password)) {
				return TRUE;
			}
		}

		// Leave connection back on master DB after failed scan
		if ($master_db !== '' && isset($this->db->conn_id) && is_object($this->db->conn_id)
			&& method_exists($this->db->conn_id, 'select_db')) {
			@$this->db->conn_id->select_db($master_db);
			$this->db->database = $master_db;
		}

		return FALSE;
	}

	/**
	 * Allow only safe internal redirects after login (e.g. pos-app).
	 *
	 * @param	string	$default
	 * @return	string
	 */
	private function read_login_redirect_param()
	{
		$raw = $this->input->post('redirect');
		if ($raw === null || $raw === '') {
			$raw = $this->input->get('redirect');
		}
		$raw = trim((string) $raw);
		if ($raw === '') {
			return '';
		}
		$raw = ltrim($raw, '/');
		if (preg_match('#^(https?:)?//#i', $raw) || strpos($raw, '..') !== false) {
			return '';
		}
		if (!preg_match('#^(pos-app)(/.*)?(\?.*)?$#', $raw)) {
			return '';
		}
		return $raw;
	}

	/**
	 * @param	string	$default
	 * @return	string
	 */
	private function safe_post_login_redirect($default)
	{
		$r = $this->read_login_redirect_param();
		return $r !== '' ? $r : $default;
	}

	/**
	 * Home path after staff login based on assigned modules.
	 *
	 * @return	string
	 */
	private function resolve_staff_home_path()
	{
		$map = array(
			'dashboard' => 'dashboard',
			'orders' => 'orders/bookset/pending',
			'products' => 'dashboard',
			'stock_management' => 'products/stock_management',
			'schools' => 'schools',
			'pos' => 'pos-app',
			'purchase_in' => 'purchase-in/orders',
			'customers' => 'customers',
			'reports' => 'reports',
			'settings' => 'site-settings',
			'staff' => 'staff',
		);

		$modules = $this->session->userdata('vendor_staff_modules');
		if (!is_array($modules)) {
			$modules = array();
		}

		foreach ($map as $key => $path) {
			if (in_array($key, $modules, TRUE)) {
				return $path;
			}
		}

		return 'dashboard';
	}
}
