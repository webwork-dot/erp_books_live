<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Vendor Base Controller
 *
 * Base controller for all vendor controllers
 * Handles authentication and common functionality
 *
 * @package		ERP
 * @subpackage	Controllers
 * @category	Controllers
 * @author		ERP Team
 */
class Vendor_base extends CI_Controller
{
	/**
	 * Current vendor data
	 *
	 * @var	array
	 */
	protected $current_vendor;

	/**
	 * Selected accounting period for the vendor panel (session-backed).
	 *
	 * @var	array
	 */
	public $active_period = array();

	/**
	 * Today's live accounting period (used by POS & carry-forward trigger).
	 *
	 * @var	array
	 */
	public $current_period = array();

	/**
	 * Available accounting periods for the header dropdown.
	 *
	 * @var	array
	 */
	public $available_periods = array();

	/**
	 * Pending year-end carry-forward prompt metadata (null if not due).
	 *
	 * @var	array|null
	 */
	public $rollover_prompt = null;
	
	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->model('Erp_client_model');

		// Set timezone to IST for all vendor operations
		date_default_timezone_set('Asia/Kolkata');

		// Public POS shell files must load even when the staff session is gone.
		$public_uri = trim((string) uri_string(), '/');
		if (preg_match('#(^|/)pos-app/(sw\.js|offline)$#', $public_uri)) {
			return;
		}

		// Check authentication
		$this->checkAuth();

		// Load current vendor
		$this->loadCurrentVendor();

		// Keep staff module/warehouse grants in sync when admin edits them.
		$this->refreshStaffSessionPermissions();

		// App-only staff may use POS shell (+ related APIs), not full web ERP
		$this->enforceAppOnlyStaff();

		// Initialize accounting period & year-rollover state
		$this->initAccountingPeriod();
	}

	/**
	 * Reload staff module + warehouse assignments from DB (short session cache).
	 * Owners are skipped. Ensures sidebar/POS update without forcing re-login.
	 *
	 * @return	void
	 */
	protected function refreshStaffSessionPermissions()
	{
		$staff_id = (int) $this->session->userdata('vendor_staff_id');
		if ($staff_id <= 0) {
			return;
		}

		$db_key = !empty($this->db->database) ? (string) $this->db->database : 'default';
		$cache_key = 'vendor_staff_perm_sync_' . $staff_id . '_' . $db_key;
		$cached = $this->session->userdata($cache_key);
		if (is_array($cached) && !empty($cached['ts']) && (time() - (int) $cached['ts']) < 5) {
			return;
		}

		try {
			$this->load->model('Vendor_staff_model');
			$modules = $this->Vendor_staff_model->get_permission_keys($staff_id);
			$warehouses = $this->Vendor_staff_model->get_warehouse_ids($staff_id);
			if (!is_array($modules)) {
				$modules = array();
			}
			if (!is_array($warehouses)) {
				$warehouses = array();
			}
			$this->session->set_userdata('vendor_staff_modules', array_values($modules));
			$this->session->set_userdata('vendor_staff_warehouse_ids', array_values(array_filter(array_map('intval', $warehouses))));
			$staff_row = $this->Vendor_staff_model->get_by_id($staff_id);
			if (is_array($staff_row)) {
				$this->session->set_userdata('vendor_staff_app_only', !empty($staff_row['app_only']) ? 1 : 0);
				$this->session->set_userdata('vendor_staff_app_counter_type', !empty($staff_row['app_counter_type']) ? (string) $staff_row['app_counter_type'] : null);
				$this->session->set_userdata('vendor_staff_app_school_id', !empty($staff_row['app_school_id']) ? (int) $staff_row['app_school_id'] : 0);
			}
			$this->session->set_userdata($cache_key, array('ts' => time()));
		} catch (Exception $e) {
			log_message('error', 'Failed to refresh staff permissions: ' . $e->getMessage());
		}
	}

	/**
	 * Keep App-only staff inside POS app / counter / related order APIs.
	 *
	 * @return	void
	 */
	protected function enforceAppOnlyStaff()
	{
		if ((int) $this->session->userdata('vendor_staff_app_only') !== 1) {
			return;
		}

		/*
		 * Prefer router class: pretty URLs / subdirs / Vendor/… rewrites can make
		 * uri_string() miss "pos-app" / "pos-books" while the controller is correct.
		 */
		$class = strtolower((string) $this->router->fetch_class());
		$method = strtolower((string) $this->router->fetch_method());
		if ($class === 'pos_app' || $class === 'pos_books'
			|| strpos($class, 'pos_app') !== false
			|| strpos($class, 'pos_books') !== false) {
			$this->clearAppOnlyFlash();
			return;
		}
		if ($class === 'auth' && ($method === 'logout' || $method === 'login')) {
			return;
		}

		$uri = trim((string) uri_string(), '/');
		if (stripos($uri, 'index.php/') === 0) {
			$uri = substr($uri, 10);
		}
		$request_path = '';
		if (!empty($_SERVER['REQUEST_URI'])) {
			$request_path = (string) parse_url((string) $_SERVER['REQUEST_URI'], PHP_URL_PATH);
		}
		$haystack = strtolower($uri . ' ' . str_replace('\\', '/', $request_path) . ' ' . $class . '/' . $method);

		$allowed_needles = array(
			'pos-app',
			'pos_app',
			'pos-books',
			'pos_books',
			'auth/logout',
			'orders/scan_lookup',
			'orders/move_to_delivered_single',
			'orders/revert_delivered_single',
			'orders/revert_payment_single',
			'orders/get_order_timeline',
			'orders/download_invoice',
			'reverse-delivery',
			'reverse-payment',
			'reverse_delivery',
			'reverse_payment',
		);

		foreach ($allowed_needles as $needle) {
			if ($needle !== '' && strpos($haystack, strtolower($needle)) !== false) {
				$this->clearAppOnlyFlash();
				return;
			}
		}

		if ($class === 'orders' && in_array($method, array(
			'scan_lookup',
			'move_to_delivered_single',
			'revert_delivered_single',
			'revert_payment_single',
			'get_order_timeline',
			'download_invoice',
		), true)) {
			$this->clearAppOnlyFlash();
			return;
		}

		$wants_json = $this->input->is_ajax_request()
			|| strtoupper((string)$this->input->method(TRUE)) === 'POST'
			|| (isset($_SERVER['HTTP_ACCEPT']) && stripos((string)$_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

		if ($wants_json) {
			header('Content-Type: application/json; charset=utf-8');
			http_response_code(403);
			echo json_encode(array(
				'status' => '403',
				'message' => 'This account is App-only. Use the POS app.',
			));
			exit;
		}

		/* No flashdata — CI flash + parallel POS AJAX races stick the toast on every page. */
		$this->clearAppOnlyFlash();
		redirect('pos-app', 'refresh');
	}

	/**
	 * Drop sticky App-only error flash left by older redirects / AJAX races.
	 *
	 * @return	void
	 */
	protected function clearAppOnlyFlash()
	{
		$needle = 'This account is App-only';
		/* Consume flash if present */
		$flash = $this->session->flashdata('error');
		if (!(is_string($flash) && strpos($flash, $needle) !== false)) {
			/* still scrub userdata leftovers below */
		}
		$err = $this->session->userdata('error');
		if (is_string($err) && strpos($err, $needle) !== false) {
			$this->session->unset_userdata('error');
		}
	}

	/**
	 * POS shell AJAX endpoints under Orders that App-only staff may call.
	 *
	 * @return	bool
	 */
	protected function isAppOnlyPosOrdersAjax()
	{
		if ((int) $this->session->userdata('vendor_staff_app_only') !== 1) {
			return FALSE;
		}
		$class = strtolower((string) $this->router->fetch_class());
		$method = strtolower((string) $this->router->fetch_method());
		if ($class === 'orders' && in_array($method, array(
			'scan_lookup',
			'move_to_delivered_single',
			'revert_delivered_single',
			'revert_payment_single',
			'get_order_timeline',
			'download_invoice',
		), true)) {
			return TRUE;
		}
		$uri = strtolower(trim((string) uri_string(), '/'));
		if (stripos($uri, 'index.php/') === 0) {
			$uri = substr($uri, 10);
		}
		$path = '';
		if (!empty($_SERVER['REQUEST_URI'])) {
			$path = strtolower((string) parse_url((string) $_SERVER['REQUEST_URI'], PHP_URL_PATH));
		}
		$haystack = $uri . ' ' . $path;
		$needles = array(
			'orders/scan_lookup',
			'orders/move_to_delivered_single',
			'orders/revert_delivered_single',
			'orders/revert_payment_single',
			'orders/get_order_timeline',
			'orders/download_invoice',
		);
		foreach ($needles as $needle) {
			if (strpos($haystack, $needle) !== false) {
				return TRUE;
			}
		}
		return FALSE;
	}

	/**
	 * Resolve vendor's accounting period (from invoice_reset_month + session)
	 * and share with all vendor views.
	 *
	 * @return	void
	 */
	protected function initAccountingPeriod()
	{
		if (empty($this->current_vendor['id'])) {
			return;
		}
		try {
			$this->load->model('Vendor_site_settings_model');
			$vendor_id = (int) $this->current_vendor['id'];
			$settings = $this->Vendor_site_settings_model->get_settings($vendor_id);
			$reset_month = isset($settings['invoice_reset_month'])
				? $this->Vendor_site_settings_model->normalize_reset_month($settings['invoice_reset_month'])
				: 4;
			$start_period_key = !empty($settings['accounting_start_period']) ? $settings['accounting_start_period'] : null;

			$this->current_period = $this->Vendor_site_settings_model->build_period_info($reset_month);
			$this->current_period['is_current'] = true;

			$db_key = !empty($this->db->database) ? (string)$this->db->database : 'default';
			$schema_sess_key = 'year_rollover_schema_checked_' . $db_key;
			if (!$this->input->is_ajax_request() && !$this->session->userdata($schema_sess_key)) {
				$this->Vendor_site_settings_model->ensure_year_rollover_schema($this->db, $this->current_period['period_key']);
				$this->session->set_userdata($schema_sess_key, TRUE);
			}

			// Cache available_periods & rollover_prompt in session (10 min TTL) to avoid full-table scans on every request/AJAX call
			$period_cache_key = 'vendor_period_meta_' . $vendor_id . '_' . $db_key . '_' . $reset_month . '_' . (string)$start_period_key;
			$cached_meta = $this->session->userdata($period_cache_key);
			if (is_array($cached_meta) && !empty($cached_meta['ts']) && (time() - (int)$cached_meta['ts']) < 600 && isset($cached_meta['available_periods'])) {
				$this->available_periods = $cached_meta['available_periods'];
				$this->rollover_prompt = isset($cached_meta['rollover_prompt']) ? $cached_meta['rollover_prompt'] : null;
			} else {
				$this->available_periods = $this->Vendor_site_settings_model->get_available_periods(
					$this->db,
					$reset_month,
					$start_period_key
				);
				$this->rollover_prompt = $this->input->is_ajax_request() ? null : $this->checkRolloverPrompt();
				$this->session->set_userdata($period_cache_key, array(
					'ts' => time(),
					'available_periods' => $this->available_periods,
					'rollover_prompt' => $this->rollover_prompt,
				));
			}

			$session_key = 'vendor_active_period_' . $vendor_id;
			$selected_key = $this->session->userdata($session_key);
			$matched = null;
			if (!empty($selected_key)) {
				foreach ($this->available_periods as $p) {
					if ($p['period_key'] === $selected_key) {
						$matched = $p;
						break;
					}
				}
			}
			$this->active_period = $matched ? $matched : $this->current_period;

			$this->load->vars(array(
				'active_period' => $this->active_period,
				'current_period' => $this->current_period,
				'available_periods' => $this->available_periods,
				'rollover_prompt' => $this->rollover_prompt,
			));
		} catch (Exception $e) {
			log_message('error', 'initAccountingPeriod failed: ' . $e->getMessage());
		}
	}

	/**
	 * Determine if the vendor has entered a new accounting period with un-rolled
	 * catalog items (Booksets, Uniforms, Shoes) from the previous period.
	 *
	 * @return	array|null
	 */
	protected function checkRolloverPrompt()
	{
		if (empty($this->current_period['period_key']) || !$this->db || !$this->db->table_exists('vendor_year_rollovers')) {
			return null;
		}
		$cur_key = $this->current_period['period_key'];
		$existing = $this->db->where('period_key', $cur_key)->get('vendor_year_rollovers')->row_array();
		if (!empty($existing) && in_array($existing['status'], array('completed', 'skipped'), true)) {
			return null;
		}

		$prev = $this->Vendor_site_settings_model->previous_period_info($this->current_period);
		$prev_key = $prev['period_key'];
		$bookset_cnt = 0;
		$uniform_cnt = 0;
		$shoe_cnt = 0;

		if ($this->db->table_exists('erp_booksets') && $this->db->field_exists('accounting_period', 'erp_booksets')) {
			$this->db->where('accounting_period', $prev_key);
			catalog_not_deleted('erp_booksets');
			$bookset_cnt = (int) $this->db->count_all_results('erp_booksets');
		}
		if ($this->db->table_exists('erp_uniforms') && $this->db->field_exists('accounting_period', 'erp_uniforms')) {
			$this->db->where('accounting_period', $prev_key)->where('product_kind', 'uniform');
			catalog_not_deleted('erp_uniforms');
			$uniform_cnt = (int) $this->db->count_all_results('erp_uniforms');
			$this->db->where('accounting_period', $prev_key)->where('product_kind', 'shoe');
			catalog_not_deleted('erp_uniforms');
			$shoe_cnt = (int) $this->db->count_all_results('erp_uniforms');
		}

		if (($bookset_cnt + $uniform_cnt + $shoe_cnt) === 0) {
			return null;
		}

		return array(
			'source_period' => $prev,
			'target_period' => $this->current_period,
			'booksets_count' => $bookset_cnt,
			'uniforms_count' => $uniform_cnt,
			'shoes_count' => $shoe_cnt,
		);
	}

	/**
	 * Convenience getter for active accounting period key.
	 *
	 * @return	string
	 */
	protected function getActivePeriodKey()
	{
		return !empty($this->active_period['period_key'])
			? $this->active_period['period_key']
			: (!empty($this->current_period['period_key']) ? $this->current_period['period_key'] : date('Y'));
	}
	
	/**
	 * Check if vendor is authenticated
	 *
	 * @return	void
	 */
	protected function checkAuth()
	{
		// Check for vendor session (either from unified login or legacy)
		$vendor_logged_in = $this->session->userdata('vendor_logged_in');
		$user_type = $this->session->userdata('user_type');
		
		// Allow access if vendor_logged_in is true OR user_type is vendor
		if (!$vendor_logged_in && $user_type !== 'vendor')
		{
			// Get vendor domain from HTTP_HOST first (subdomain-based routing)
			$http_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
			if (strpos($http_host, ':') !== false) {
				$http_host = substr($http_host, 0, strpos($http_host, ':'));
			}
			
			// Check if HTTP_HOST is a vendor domain
			$vendor = null;
			if (!empty($http_host) && strpos($http_host, 'localhost') === false && strpos($http_host, '127.0.0.1') === false) {
				$vendor = $this->Erp_client_model->getClientByDomain($http_host);
			}
			
			// Fallback to URI segment (path-based routing) - for backward compatibility
			if (!$vendor) {
				$vendor_domain_segment = $this->uri->segment(1);
				$reserved_routes = array('erp-admin', 'api', 'frontend', 'vendor', 'Vendor', 'auth');
				if ($vendor_domain_segment && !in_array($vendor_domain_segment, $reserved_routes)) {
					$vendor = $this->Erp_client_model->getClientByDomain($vendor_domain_segment);
				}
			}
			
			// Redirect to login; preserve safe return path (e.g. pos-app)
			$return = trim((string) uri_string(), '/');
			$qs = $this->input->server('QUERY_STRING');
			if ($qs) {
				$return .= '?' . $qs;
			}
			if ($return !== '' && preg_match('#^pos-app(/|$)#', $return)) {
				redirect('auth/login?redirect=' . rawurlencode($return), 'refresh');
			}
			redirect('auth/login', 'refresh');
		}
	}
	
	/**
	 * Load current vendor data
	 *
	 * @return	void
	 */
	protected function loadCurrentVendor()
	{
		$vendor_id = NULL;
		$vendor = NULL;
		
		// Always check HTTP_HOST first (for subdomain-based routing)
		// This ensures we use the correct vendor for the current domain
		$http_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
		if (strpos($http_host, ':') !== false) {
			$http_host = substr($http_host, 0, strpos($http_host, ':'));
		}
		
		if (!empty($http_host) && strpos($http_host, 'localhost') === false && strpos($http_host, '127.0.0.1') === false) {
			// getClientByDomain handles subdomain matching automatically
			$vendor = $this->Erp_client_model->getClientByDomain($http_host);
			if ($vendor) {
				$vendor_id = $vendor['id'];
			}
		}
		
		// Fallback to session vendor_id if HTTP_HOST didn't match a vendor
		// This handles cases where HTTP_HOST might not be a vendor domain
		if (!$vendor_id) {
			$session_vendor_id = $this->session->userdata('vendor_id');
			if ($session_vendor_id) {
				$vendor_id = $session_vendor_id;
			}
		}
		
		// If we found a vendor (from HTTP_HOST or session), load it
		if ($vendor_id)
		{
			// If we already have vendor data from HTTP_HOST detection, use it
			// Otherwise, load from database
			if (!$vendor) {
				$this->current_vendor = $this->Erp_client_model->getClientById($vendor_id);
			} else {
				$this->current_vendor = $vendor;
			}
			
			if (!$this->current_vendor || $this->current_vendor['status'] !== 'active')
			{
				$this->session->set_flashdata('error', 'Your vendor account is not active.');
				$this->session->unset_userdata('vendor_logged_in');
				$this->session->unset_userdata('vendor_id');
				// Redirect to login page (no vendor domain in URL)
				redirect('auth/login', 'refresh');
			}
			
			// Update session with current vendor info (in case it changed or was detected from HTTP_HOST)
			$base_domain = $this->Erp_client_model->extractBaseDomain($this->current_vendor['domain']);
			if (empty($base_domain)) {
				$base_domain = $this->current_vendor['domain'];
			}
			$this->session->set_userdata('vendor_id', $vendor_id);
			$this->session->set_userdata('vendor_logged_in', true);
			$this->session->set_userdata('user_type', 'vendor');
			$this->session->set_userdata('vendor_domain', $base_domain);
			// Store domain in session as domain_url for easy access
			if (isset($this->current_vendor['domain'])) {
				$this->session->set_userdata('domain_url', $this->current_vendor['domain']);
			}
			
			// Switch to vendor's database if database_name is set
			if (!empty($this->current_vendor['database_name']))
			{
				$this->load->library('Tenant');
				if (!$this->tenant->switchDatabase($this->current_vendor))
				{
					log_message('error', 'Failed to switch to vendor database: ' . $this->current_vendor['database_name'] . ' for vendor ID: ' . $vendor_id);
					show_error('Unable to connect to vendor database. Please contact support.', 500, 'Database Connection Error');
				}
				else
				{
					log_message('debug', 'Switched to vendor database: ' . $this->current_vendor['database_name'] . ' for vendor ID: ' . $vendor_id);
					
					// Verify database switch was successful by checking current database
					$current_db = isset($this->db->database) ? $this->db->database : '';
					if (!empty($current_db) && $current_db !== $this->current_vendor['database_name']) {
						log_message('error', 'Database switch verification failed. Expected: ' . $this->current_vendor['database_name'] . ', Got: ' . $current_db);
						// Try to switch again
						$this->tenant->switchDatabase($this->current_vendor);
					}
					
					$catalog_schema_key = 'catalog_soft_delete_cols_checked_' . $this->current_vendor['database_name'];
					if (!$this->session->userdata($catalog_schema_key)) {
						$this->load->helper('common');
						ensure_catalog_deleted_at_columns($this->db);
						$this->session->set_userdata($catalog_schema_key, TRUE);
					}

					// Check and fix foreign key constraints on first access (one-time fix)
					$constraint_fixed_key = 'fk_constraints_fixed_' . $this->current_vendor['database_name'];
					if (!$this->session->userdata($constraint_fixed_key))
					{
						$this->load->model('Tenant_model');
						$hostname = $this->db->hostname;
						$username = $this->db->username;
						$password = $this->db->password;
						
						$connection = @new mysqli($hostname, $username, $password, $this->current_vendor['database_name']);
						if (!$connection->connect_error)
						{
							if ($this->Tenant_model->removeVendorForeignKeyConstraints($connection))
							{
								log_message('info', 'Fixed foreign key constraints for vendor database: ' . $this->current_vendor['database_name']);
								$this->session->set_userdata($constraint_fixed_key, TRUE);
							}
							$connection->close();
						}
					}
				}
			}
			else
			{
				log_message('warning', 'Vendor database_name is empty for vendor ID: ' . $vendor_id . '. Using master database.');
			}
		}
		else
		{
			// No vendor found - this should not happen if checkAuth passed
			log_message('error', 'No vendor found in loadCurrentVendor() - HTTP_HOST: ' . $http_host);
		}
	}
	
	/**
	 * Get vendor domain
	 * Checks session first (domain_url), then falls back to database (erp_clients.domain)
	 *
	 * @return	string	Vendor domain
	 */
	protected function getVendorDomain()
	{
		// Check session first
		$domain_url = $this->session->userdata('domain_url');
		if (!empty($domain_url)) {
			return $domain_url;
		}
		
		// Fallback to database if not in session
		if (isset($this->current_vendor['domain'])) {
			// Store in session for future use
			$this->session->set_userdata('domain_url', $this->current_vendor['domain']);
			return $this->current_vendor['domain'];
		}
		
		// If still not found, try to get from database using vendor_id
		$vendor_id = $this->session->userdata('vendor_id');
		if ($vendor_id) {
			$vendor = $this->Erp_client_model->getClientById($vendor_id);
			if ($vendor && isset($vendor['domain'])) {
				// Store in session for future use
				$this->session->set_userdata('domain_url', $vendor['domain']);
				return $vendor['domain'];
			}
		}
		
		return '';
	}
	
	/**
	 * Get vendor domain for URL generation
	 * Returns empty string for subdomain routing, domain for path-based routing
	 *
	 * @return	string	Vendor domain for URLs (empty if subdomain routing)
	 */
	protected function getVendorDomainForUrl()
	{
		// Check if we're using subdomain routing
		$http_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
		if (strpos($http_host, ':') !== false) {
			$http_host = substr($http_host, 0, strpos($http_host, ':'));
		}
		
		// Path-based URLs (…/webwork.co.in/products/…) are only for local/admin hosts.
		// On live/demo hosts (e.g. masterdemo.webwork.co.in), never inject the vendor
		// domain into the path — that produces broken URLs like:
		//   https://masterdemo.webwork.co.in/webwork.co.in/products/notebooks
		if (!empty($http_host) &&
			strpos($http_host, 'localhost') === false &&
			strpos($http_host, '127.0.0.1') === false &&
			strpos($http_host, 'erp-admin') === false) {
			return '';
		}
		
		// Using path-based routing - return base domain for URLs
		if (isset($this->current_vendor['domain'])) {
			$base_domain = $this->Erp_client_model->extractBaseDomain($this->current_vendor['domain']);
			return empty($base_domain) ? $this->current_vendor['domain'] : $base_domain;
		}
		
		return '';
	}
	
	/**
	 * Get enabled features for current vendor
	 *
	 * @return	array	Array of enabled features
	 */
	protected function getEnabledFeatures()
	{
		if (!isset($this->current_vendor['id']))
		{
			return array();
		}
		
		// Try to get from vendor database first (preferred method)
		if (!empty($this->current_vendor['database_name']))
		{
			try {
				$this->load->library('Feature_access');

				$feature_access_lib = NULL;
				if (isset($this->feature_access) && is_object($this->feature_access))
				{
					$feature_access_lib = $this->feature_access;
				}
				elseif (isset($this->Feature_access) && is_object($this->Feature_access))
				{
					$feature_access_lib = $this->Feature_access;
				}

				// Check if library loaded successfully
				if (!$feature_access_lib)
				{
					log_message('error', 'Feature_access library failed to load');
					// Fall through to master database check
				}
				else
				{
					$feature_access_lib->setVendorDatabase($this->current_vendor['database_name']);
					$vendor_db_features = $feature_access_lib->getEnabledFeatures();
					
					if (!empty($vendor_db_features))
					{
						return $vendor_db_features;
					}
				}
			} catch (Exception $e) {
				log_message('error', 'Error loading Feature_access library: ' . $e->getMessage());
				// Fall through to master database check
			}
		}
		
		// Do not fallback to master DB for vendor runtime.
		// Vendor panel must run on vendor database data only.
		return array();
	}
	
	/**
	 * Check if feature is enabled for current vendor
	 *
	 * @param	string	$feature_slug	Feature slug
	 * @return	bool	TRUE if enabled, FALSE otherwise
	 */
	protected function checkFeatureAccess($feature_slug)
	{
		if (!isset($this->current_vendor['id']))
		{
			return FALSE;
		}
		
		// Try to check vendor database first (preferred method)
		if (!empty($this->current_vendor['database_name']))
		{
			try {
				$this->load->library('Feature_access');

				$feature_access_lib = NULL;
				if (isset($this->feature_access) && is_object($this->feature_access))
				{
					$feature_access_lib = $this->feature_access;
				}
				elseif (isset($this->Feature_access) && is_object($this->Feature_access))
				{
					$feature_access_lib = $this->Feature_access;
				}

				if ($feature_access_lib) {
					$feature_access_lib->setVendorDatabase($this->current_vendor['database_name']);
					return $feature_access_lib->isEnabled($feature_slug);
				}

				log_message('error', 'Feature_access library failed to load in checkFeatureAccess()');
			} catch (Exception $e) {
				log_message('error', 'Error in checkFeatureAccess() while loading Feature_access: ' . $e->getMessage());
			}
		}
		
		// Do not fallback to master DB for vendor runtime.
		return FALSE;
	}

	/**
	 * Whether the current session is the vendor owner (not a staff user).
	 *
	 * @return	bool
	 */
	protected function isVendorOwner()
	{
		$staff_id = (int) $this->session->userdata('vendor_staff_id');
		if ($staff_id > 0) {
			return FALSE;
		}

		$flag = $this->session->userdata('vendor_is_owner');
		if ($flag === FALSE || $flag === 0 || $flag === '0') {
			return FALSE;
		}

		// Legacy sessions without the flag are treated as owner.
		return TRUE;
	}

	/**
	 * Check staff module permission. Owners always pass.
	 * Matches vendor_has_module(): Orders (All) or any Orders — At * grants "orders".
	 *
	 * @param	string	$module_key
	 * @return	bool
	 */
	protected function hasStaffModule($module_key)
	{
		$module_key = trim((string) $module_key);
		if ($module_key === '') {
			return FALSE;
		}

		if ($this->isVendorOwner()) {
			return TRUE;
		}

		$modules = $this->session->userdata('vendor_staff_modules');
		if (!is_array($modules)) {
			return FALSE;
		}

		$order_delivery_keys = array('orders_store', 'orders_home', 'orders_stall', 'orders_school');

		if ($module_key === 'orders') {
			if (in_array('orders', $modules, TRUE)) {
				return TRUE;
			}
			foreach ($order_delivery_keys as $ok) {
				if (in_array($ok, $modules, TRUE)) {
					return TRUE;
				}
			}
			return FALSE;
		}

		if (in_array($module_key, $order_delivery_keys, TRUE)) {
			return in_array($module_key, $modules, TRUE) || in_array('orders', $modules, TRUE);
		}

		return in_array($module_key, $modules, TRUE);
	}

	/**
	 * Block request when staff lacks module access.
	 *
	 * @param	string	$module_key
	 * @return	void
	 */
	protected function requireStaffModule($module_key)
	{
		if ($this->hasStaffModule($module_key)) {
			return;
		}

		$this->session->set_flashdata('error', 'You do not have permission to access this section.');

		$fallback = $this->getStaffHomePath();
		$current = trim((string) uri_string(), '/');
		if ($fallback !== '' && $fallback !== $current && strpos($current, $fallback) !== 0) {
			redirect($fallback, 'refresh');
		}

		show_error('You do not have permission to access this section.', 403, 'Access Denied');
	}

	/**
	 * First path a staff user may open (owner → dashboard).
	 *
	 * @return	string
	 */
	protected function getStaffHomePath()
	{
		if ($this->isVendorOwner()) {
			return 'dashboard';
		}

		$map = array(
			'dashboard' => 'dashboard',
			'orders' => 'orders/bookset/pending',
			'orders_stall' => 'orders/bookset/payment_pending?delivery_type=stall',
			'orders_store' => 'orders/bookset/payment_pending?delivery_type=store',
			'orders_home' => 'orders/bookset/pending?delivery_type=address',
			'orders_school' => 'orders/bookset/payment_pending?delivery_type=school',
			'products' => 'dashboard',
			'stock_management' => 'products/stock_management',
			'warehouses' => 'warehouses',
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

		return '';
	}

	/**
	 * Assigned warehouse / stall IDs for current staff (empty for owner).
	 * Used to hard-restrict stock, POS locations, and order stall filters.
	 *
	 * @return	array
	 */
	protected function getStaffWarehouseIds()
	{
		if ($this->isVendorOwner()) {
			return array();
		}

		$ids = $this->session->userdata('vendor_staff_warehouse_ids');
		if (!is_array($ids)) {
			return array();
		}

		return array_values(array_filter(array_map('intval', $ids)));
	}
}

