<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Vendor Site Settings Model
 *
 * Handles database operations for vendor site customization settings.
 * Synchronizes settings with the tenant/client database as well as the master database.
 *
 * @package		ERP
 * @subpackage	Models
 * @category	Vendor
 * @author		ERP Team
 */
class Vendor_site_settings_model extends CI_Model
{
	/**
	 * Master database connection
	 */
	private $master_db;

	/**
	 * Constructor
	 */
	public function __construct()
	{
		parent::__construct();
		// Load master database connection
		$this->master_db = $this->load->database('master', TRUE);
	}

	/**
	 * Get the client database connection for a vendor
	 *
	 * @param	int	$vendor_id
	 * @return	CI_DB
	 */
	private function get_client_db($vendor_id)
	{
		// 1. If $this->db is already loaded and is a tenant DB (not master DB)
		if (isset($this->db) && is_object($this->db)) {
			if (!empty($this->db->database) && $this->db->database !== 'erp_master') {
				return $this->db;
			}
		}

		// 2. Try looking up client database from master DB
		try {
			$this->master_db->where('id', $vendor_id);
			$client = $this->master_db->get('erp_clients')->row_array();
			if ($client && !empty($client['database_name'])) {
				$db_config = array(
					'dsn'	=> '',
					'hostname' => 'localhost',
					'username' => !empty($client['db_username']) ? $client['db_username'] : 'root',
					'password' => !empty($client['db_password']) ? $client['db_password'] : '',
					'database' => $client['database_name'],
					'dbdriver' => 'mysqli',
					'dbprefix' => '',
					'pconnect' => FALSE,
					'db_debug' => FALSE,
					'cache_on' => FALSE,
					'cachedir' => '',
					'char_set' => 'utf8',
					'dbcollat' => 'utf8_general_ci',
					'swap_pre' => '',
					'encrypt' => FALSE,
					'compress' => FALSE,
					'stricton' => FALSE,
					'failover' => array(),
					'save_queries' => TRUE
				);
				return $this->load->database($db_config, TRUE);
			}
		} catch (Exception $e) {
			log_message('error', 'Error connecting to vendor client database: ' . $e->getMessage());
		}

		return $this->db;
	}

	/**
	 * Get settings for a specific vendor
	 * Priority: Client Database first, then Master Database fallback
	 *
	 * @param	int	$vendor_id
	 * @return	array|null
	 */
	public function get_settings($vendor_id)
	{
		$client_db = $this->get_client_db($vendor_id);
		if ($client_db && is_object($client_db)) {
			try {
				if ($client_db->table_exists('vendor_site_settings')) {
					$client_db->where('vendor_id', $vendor_id);
					$query = $client_db->get('vendor_site_settings');
					if ($query && $query->num_rows() > 0) {
						return $query->row_array();
					}
					// Check any row if vendor_id column didn't match
					$any_query = $client_db->order_by('id', 'DESC')->limit(1)->get('vendor_site_settings');
					if ($any_query && $any_query->num_rows() > 0) {
						return $any_query->row_array();
					}
				}
			} catch (Exception $e) {
				log_message('error', 'Failed to get settings from client DB: ' . $e->getMessage());
			}
		}

		$this->master_db->where('vendor_id', $vendor_id);
		$query = $this->master_db->get('vendor_site_settings');

		if ($query && $query->num_rows() > 0) {
			return $query->row_array();
		}

		return NULL;
	}

	/**
	 * Create default settings for a vendor
	 *
	 * @param	int	$vendor_id
	 * @return	bool
	 */
	public function create_default_settings($vendor_id)
	{
		$default_settings = array(
			'vendor_id' => $vendor_id,
			'site_title' => 'My Online Store',
			'site_description' => 'Welcome to our online store',
			'primary_color' => '#116B31',
			'secondary_color' => '#ffffff',
			'accent_color' => '#28a745',
			'header_bg_color' => '#ffffff',
			'footer_bg_color' => '#f8f9fa',
			'text_primary_color' => '#333333',
			'text_secondary_color' => '#666666',
			'link_color' => '#116B31',
			'link_hover_color' => '#0d5a26',
			'button_primary_bg' => '#116B31',
			'button_primary_text' => '#ffffff',
			'button_secondary_bg' => '#6c757d',
			'button_secondary_text' => '#ffffff',
			'modal_bg_gradient_start' => '#116B31',
			'modal_bg_gradient_end' => '#28a745',
			'modal_button_bg' => '#ffffff',
			'modal_button_text' => '#116B31',
			'since_text' => 'SINCE 1952',
			'shipping_charge' => 60.00,
			'order_prefix' => '',
			'invoice_prefix' => 'INV',
			'invoice_reset_month' => 4,
			'invoice_reset_month_locked' => 0,
			'accounting_start_period' => $this->financial_year_code(null, 4),
			'pos_order_prefix' => '',
			'pos_invoice_prefix' => '',
			'delivery_state_name' => 'Maharashtra',
			'delivery_city_name' => 'Pune',
			'delivery_pincode' => '',
			'allow_order_cancel' => 0,
			'allow_paid_order_cancel' => 0,
			'allow_paid_order_refund' => 0,
			'cancel_policy_note' => NULL,
			'store_pickup_address' => NULL,
			'store_pickup_pincode' => NULL,
			'banner_image' => NULL,
			'is_active' => 1
		);

		// Insert in client DB
		$client_db = $this->get_client_db($vendor_id);
		if ($client_db && is_object($client_db)) {
			try {
				if ($client_db->table_exists('vendor_site_settings')) {
					$client_db->insert('vendor_site_settings', $default_settings);
				}
			} catch (Exception $e) {
				log_message('error', 'Failed to insert default settings in client DB: ' . $e->getMessage());
			}
		}

		return $this->master_db->insert('vendor_site_settings', $default_settings);
	}

	/**
	 * Save/update settings for a vendor
	 * Saves to client DB (so frontend gets live updates) AND syncs to master DB
	 *
	 * @param	int	$vendor_id
	 * @param	array	$settings_data
	 * @return	bool
	 */
	/**
	 * Ensure extra site-settings columns exist so saves never fail on missing fields.
	 */
	public function ensure_po_invoice_columns($db = NULL)
	{
		$targets = array();
		if ($db && is_object($db)) {
			$targets[] = $db;
		}
		if (isset($this->db) && is_object($this->db)) {
			$targets[] = $this->db;
		}
		if ($this->master_db && is_object($this->master_db)) {
			$targets[] = $this->master_db;
		}
		$cols = array(
			'po_terms' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `po_terms` TEXT DEFAULT NULL",
			'po_declaration' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `po_declaration` TEXT DEFAULT NULL",
			'po_signature_path' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `po_signature_path` VARCHAR(500) DEFAULT NULL",
			'order_prefix' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `order_prefix` VARCHAR(20) DEFAULT NULL",
			'invoice_prefix' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `invoice_prefix` VARCHAR(20) DEFAULT 'INV'",
			'invoice_reset_month' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `invoice_reset_month` TINYINT(2) UNSIGNED NOT NULL DEFAULT 4",
			'invoice_reset_month_locked' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `invoice_reset_month_locked` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0",
			'accounting_start_period' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `accounting_start_period` VARCHAR(16) DEFAULT NULL",
			'pos_order_prefix' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `pos_order_prefix` VARCHAR(20) DEFAULT NULL",
			'pos_invoice_prefix' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `pos_invoice_prefix` VARCHAR(20) DEFAULT NULL",
			'delivery_state_name' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `delivery_state_name` VARCHAR(100) DEFAULT NULL",
			'delivery_city_name' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `delivery_city_name` VARCHAR(100) DEFAULT NULL",
			'delivery_pincode' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `delivery_pincode` VARCHAR(100) DEFAULT NULL",
			'receipt_print_json' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `receipt_print_json` TEXT DEFAULT NULL",
			'allow_order_cancel' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `allow_order_cancel` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0",
			'allow_paid_order_cancel' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `allow_paid_order_cancel` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0",
			'allow_paid_order_refund' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `allow_paid_order_refund` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0",
			'cancel_policy_note' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `cancel_policy_note` VARCHAR(500) DEFAULT NULL",
			'store_pickup_address' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `store_pickup_address` TEXT DEFAULT NULL",
			'store_pickup_pincode' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `store_pickup_pincode` VARCHAR(20) DEFAULT NULL"
		);
		$series_sql = "CREATE TABLE IF NOT EXISTS `vendor_number_series` (
			`series_key` varchar(80) NOT NULL,
			`last_seq` int(10) unsigned NOT NULL DEFAULT 0,
			`updated_at` datetime DEFAULT NULL,
			PRIMARY KEY (`series_key`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
		$seen_dbs = array();
		foreach ($targets as $conn) {
			try {
				$db_key = !empty($conn->database) ? (string) $conn->database : spl_object_hash($conn);
				if (isset($seen_dbs[$db_key])) {
					continue;
				}
				$seen_dbs[$db_key] = true;

				if ($conn->table_exists('vendor_site_settings')) {
					$existing_cols = array();
					$col_rows = $conn->query("SHOW COLUMNS FROM `vendor_site_settings`")->result_array();
					foreach ($col_rows as $col_row) {
						if (!empty($col_row['Field'])) {
							$existing_cols[strtolower($col_row['Field'])] = true;
						}
					}
					$added_any = false;
					foreach ($cols as $col => $sql) {
						if (!isset($existing_cols[strtolower($col)])) {
							$conn->query($sql);
							$added_any = true;
						}
					}
					if ($added_any && isset($conn->data_cache['field_names'])) {
						unset($conn->data_cache['field_names']);
					}
				}
				if (!$conn->table_exists('vendor_number_series')) {
					$conn->query($series_sql);
				}
			} catch (Exception $e) {
				log_message('error', 'ensure_po_invoice_columns failed: ' . $e->getMessage());
			}
		}
	}

	/**
	 * Keep only columns that exist on the target connection's vendor_site_settings.
	 */
	private function filter_settings_for_table($db, $settings_data)
	{
		if (!is_array($settings_data) || !$db || !is_object($db) || !$db->table_exists('vendor_site_settings')) {
			return array();
		}
		$filtered = array();
		foreach ($settings_data as $key => $value) {
			if ($db->field_exists($key, 'vendor_site_settings')) {
				$filtered[$key] = $value;
			}
		}
		return $filtered;
	}

	public function save_settings($vendor_id, $settings_data)
	{
		$client_db = $this->get_client_db($vendor_id);
		$this->ensure_po_invoice_columns($client_db);
		$client_saved = false;

		// 1. Update in Client DB (primary source of truth for frontend)
		if ($client_db && is_object($client_db)) {
			try {
				if ($client_db->table_exists('vendor_site_settings')) {
					$client_data = $this->filter_settings_for_table($client_db, $settings_data);
					$client_db->where('vendor_id', $vendor_id);
					$query = $client_db->get('vendor_site_settings');

					if ($query && $query->num_rows() > 0) {
						if (!empty($client_data)) {
							$client_db->where('vendor_id', $vendor_id);
							$client_saved = $client_db->update('vendor_site_settings', $client_data);
						} else {
							$client_saved = TRUE;
						}
					} else {
						// Check if any row exists in vendor_site_settings
						$any_query = $client_db->limit(1)->get('vendor_site_settings');
						if ($any_query && $any_query->num_rows() > 0) {
							$row = $any_query->row_array();
							$client_db->where('id', $row['id']);
							$update_data = $client_data;
							$update_data['vendor_id'] = $vendor_id;
							$client_saved = !empty($client_data) ? $client_db->update('vendor_site_settings', $update_data) : TRUE;
						} else {
							$insert_data = $client_data;
							$insert_data['vendor_id'] = $vendor_id;
							$client_saved = $client_db->insert('vendor_site_settings', $insert_data);
						}
					}
				}

				// Also sync shipping_charge to erp_clients table in client DB if column exists
				if (isset($settings_data['shipping_charge']) && $client_db->table_exists('erp_clients')) {
					if ($client_db->field_exists('shipping_charge', 'erp_clients')) {
						$client_db->update('erp_clients', array('shipping_charge' => $settings_data['shipping_charge']));
					}
				}
			} catch (Exception $e) {
				log_message('error', 'Failed to update client DB vendor_site_settings: ' . $e->getMessage());
			}
		}

		// 2. Also update Master DB for consistency
		$master_saved = false;
		try {
			$this->ensure_po_invoice_columns($this->master_db);
			$master_data = $this->filter_settings_for_table($this->master_db, $settings_data);
			$this->master_db->where('vendor_id', $vendor_id);
			$query = $this->master_db->get('vendor_site_settings');

			if ($query && $query->num_rows() > 0) {
				if (!empty($master_data)) {
					$this->master_db->where('vendor_id', $vendor_id);
					$master_saved = $this->master_db->update('vendor_site_settings', $master_data);
				} else {
					$master_saved = TRUE;
				}
			} else {
				$insert_data = $master_data;
				$insert_data['vendor_id'] = $vendor_id;
				$master_saved = $this->master_db->insert('vendor_site_settings', $insert_data);
			}

			if (isset($settings_data['shipping_charge']) && $this->master_db->table_exists('erp_clients')) {
				if ($this->master_db->field_exists('shipping_charge', 'erp_clients')) {
					$this->master_db->where('id', $vendor_id);
					$this->master_db->update('erp_clients', array('shipping_charge' => $settings_data['shipping_charge']));
				}
			}
		} catch (Exception $e) {
			log_message('error', 'Failed to update master DB vendor_site_settings: ' . $e->getMessage());
		}

		return $client_saved || $master_saved;
	}

	/**
	 * Update specific settings for a vendor
	 *
	 * @param	int	$vendor_id
	 * @param	array	$settings_data
	 * @return	bool
	 */
	public function update_settings($vendor_id, $settings_data)
	{
		$client_db = $this->get_client_db($vendor_id);
		if ($client_db && is_object($client_db)) {
			try {
				if ($client_db->table_exists('vendor_site_settings')) {
					$client_db->where('vendor_id', $vendor_id);
					$client_db->update('vendor_site_settings', $settings_data);
				}
			} catch (Exception $e) {
				log_message('error', 'Failed to update settings in client DB: ' . $e->getMessage());
			}
		}

		$this->master_db->where('vendor_id', $vendor_id);
		return $this->master_db->update('vendor_site_settings', $settings_data);
	}

	/**
	 * Get all active vendor settings
	 *
	 * @return	array
	 */
	public function get_all_active_settings()
	{
		$this->master_db->where('is_active', 1);
		$query = $this->master_db->get('vendor_site_settings');
		return $query->result_array();
	}

	/**
	 * Get settings by vendor ID (for single vendor database)
	 *
	 * @param	int	$vendor_id
	 * @return	array|null
	 */
	public function get_settings_by_vendor_id($vendor_id)
	{
		return $this->get_settings($vendor_id);
	}

	/**
	 * Delete settings for a vendor
	 *
	 * @param	int	$vendor_id
	 * @return	bool
	 */
	public function delete_settings($vendor_id)
	{
		$client_db = $this->get_client_db($vendor_id);
		if ($client_db && is_object($client_db)) {
			try {
				if ($client_db->table_exists('vendor_site_settings')) {
					$client_db->where('vendor_id', $vendor_id);
					$client_db->delete('vendor_site_settings');
				}
			} catch (Exception $e) {
				log_message('error', 'Failed to delete settings in client DB: ' . $e->getMessage());
			}
		}

		$this->master_db->where('vendor_id', $vendor_id);
		return $this->master_db->delete('vendor_site_settings');
	}

	/**
	 * Toggle settings active status
	 *
	 * @param	int	$vendor_id
	 * @param	int	$status
	 * @return	bool
	 */
	public function toggle_active_status($vendor_id, $status)
	{
		$client_db = $this->get_client_db($vendor_id);
		if ($client_db && is_object($client_db)) {
			try {
				if ($client_db->table_exists('vendor_site_settings')) {
					$client_db->where('vendor_id', $vendor_id);
					$client_db->update('vendor_site_settings', array('is_active' => $status));
				}
			} catch (Exception $e) {
				log_message('error', 'Failed to toggle status in client DB: ' . $e->getMessage());
			}
		}

		$this->master_db->where('vendor_id', $vendor_id);
		return $this->master_db->update('vendor_site_settings', array('is_active' => $status));
	}

	/**
	 * Default field toggles for receipt templates.
	 */
	public function default_receipt_fields()
	{
		return array(
			'logo' => true,
			'company_address' => true,
			'gstin' => true,
			'pan' => true,
			'order_meta' => true,
			'customer' => true,
			'school' => true,
			'student' => true,
			'payment' => true,
			'item_hsn' => false,
			'item_gst' => true,
			'totals' => true,
			'footer_note' => true,
		);
	}

	/**
	 * Built-in invoice template presets (same invoice_bill layout).
	 */
	public function default_receipt_config()
	{
		$fields = $this->default_receipt_fields();
		return array(
			'default_id' => 'tax_invoice',
			'templates' => array(
				array(
					'id' => 'tax_invoice',
					'name' => 'Tax Invoice',
					'preset_key' => 'tax_invoice',
					'page_size' => 'a4',
					'fields' => $fields,
					'is_preset' => true,
					'is_default' => true,
					'size_customized' => false,
				),
				array(
					'id' => 'classic_delivery_note',
					'name' => 'Classic with Delivery Note',
					'preset_key' => 'classic_delivery_note',
					'page_size' => 'a4',
					'fields' => $fields,
					'is_preset' => true,
					'is_default' => false,
					'size_customized' => false,
				),
				array(
					'id' => 'tax_invoice_80mm',
					'name' => 'Tax Invoice 80mm Thermal',
					'preset_key' => 'tax_invoice_80mm',
					'page_size' => '80mm',
					'fields' => $fields,
					'is_preset' => true,
					'is_default' => false,
					'size_customized' => true,
				),
				array(
					'id' => 'classic_delivery_note_80mm',
					'name' => 'Classic Delivery Note 80mm',
					'preset_key' => 'classic_delivery_note_80mm',
					'page_size' => '80mm',
					'fields' => $fields,
					'is_preset' => true,
					'is_default' => false,
					'size_customized' => true,
				),
			),
		);
	}

	/**
	 * Normalize page size (A4 default; keep customized thermal sizes).
	 */
	private function _normalize_invoice_page_size($page_size, $size_customized = false)
	{
		$allowed = array('a4', 'a5', '80mm', '58mm');
		$ps = strtolower(trim((string) $page_size));
		if (!in_array($ps, $allowed, true)) {
			return 'a4';
		}
		if (!$size_customized && ($ps === '80mm' || $ps === '58mm')) {
			return 'a4';
		}
		return $ps;
	}

	/**
	 * Get invoice template config (Tax Invoice, Delivery Note, 80mm Thermal).
	 */
	public function get_receipt_config($vendor_id)
	{
		$this->ensure_po_invoice_columns();
		$settings = $this->get_settings($vendor_id);
		$raw = (!empty($settings['receipt_print_json'])) ? $settings['receipt_print_json'] : '';
		$decoded = is_string($raw) ? json_decode($raw, true) : null;

		$defaults = $this->default_receipt_config();
		$by_id = array();
		foreach ($defaults['templates'] as $tpl) {
			$by_id[$tpl['id']] = $tpl;
		}

		$customs = array();
		$default_id = 'tax_invoice';

		if (is_array($decoded) && !empty($decoded['templates']) && is_array($decoded['templates'])) {
			foreach ($decoded['templates'] as $tpl) {
				if (!is_array($tpl) || empty($tpl['id'])) {
					continue;
				}
				$id = (string) $tpl['id'];
				$size_customized = !empty($tpl['size_customized']);
				$page_size = $this->_normalize_invoice_page_size(
					isset($tpl['page_size']) ? $tpl['page_size'] : 'a4',
					$size_customized
				);

				if (isset($by_id[$id])) {
					$merged = $by_id[$id];
					// Built-in thermal presets stay 80mm unless explicitly customized away
					if (in_array($id, array('tax_invoice_80mm', 'classic_delivery_note_80mm'), true) && !$size_customized) {
						$page_size = '80mm';
						$size_customized = true;
					}
					$merged['page_size'] = $page_size;
					$merged['size_customized'] = $size_customized;
					if (!empty($tpl['name']) && trim((string) $tpl['name']) !== '') {
						$merged['name'] = trim((string) $tpl['name']);
					}
					if (!empty($tpl['fields']) && is_array($tpl['fields'])) {
						$merged['fields'] = array_merge($merged['fields'], $tpl['fields']);
					}
					if (!empty($tpl['preset_key'])) {
						$merged['preset_key'] = $tpl['preset_key'];
					}
					$by_id[$id] = $merged;
					continue;
				}

				// Keep user-duplicated custom templates
				$custom = $tpl;
				$custom['page_size'] = $page_size;
				$custom['size_customized'] = $size_customized;
				$custom['is_preset'] = false;
				$custom['is_default'] = false;
				if (empty($custom['fields']) || !is_array($custom['fields'])) {
					$custom['fields'] = $this->default_receipt_fields();
				}
				$customs[] = $custom;
			}

			if (!empty($decoded['default_id'])) {
				$cand = (string) $decoded['default_id'];
				$known = array_merge(array_keys($by_id), array_map(function ($t) {
					return $t['id'];
				}, $customs));
				if (in_array($cand, $known, true)) {
					$default_id = $cand;
				}
			}
		}

		$templates = array_values($by_id);
		foreach ($customs as $c) {
			$templates[] = $c;
		}
		foreach ($templates as &$tpl) {
			$tpl['is_default'] = (isset($tpl['id']) && $tpl['id'] === $default_id);
		}
		unset($tpl);

		$config = array(
			'default_id' => $default_id,
			'templates' => $templates,
		);

		// Persist when built-in presets are missing from stored JSON
		$has_classic = false;
		$has_tax = false;
		$has_80mm = false;
		$has_dn_80mm = false;
		if (is_array($decoded) && !empty($decoded['templates'])) {
			foreach ($decoded['templates'] as $t) {
				if (!empty($t['id']) && $t['id'] === 'tax_invoice') {
					$has_tax = true;
				}
				if (!empty($t['id']) && $t['id'] === 'classic_delivery_note') {
					$has_classic = true;
				}
				if (!empty($t['id']) && $t['id'] === 'tax_invoice_80mm') {
					$has_80mm = true;
				}
				if (!empty($t['id']) && $t['id'] === 'classic_delivery_note_80mm') {
					$has_dn_80mm = true;
				}
			}
		}
		if (!is_array($decoded) || !$has_tax || !$has_classic || !$has_80mm || !$has_dn_80mm || empty($decoded['default_id'])) {
			$this->save_receipt_config($vendor_id, $config);
		}

		return $config;
	}

	/**
	 * Persist receipt config JSON.
	 */
	public function save_receipt_config($vendor_id, array $config)
	{
		$json = json_encode($config);
		return $this->save_settings($vendor_id, array(
			'receipt_print_json' => $json,
			'updated_at' => date('Y-m-d H:i:s'),
		));
	}

	/**
	 * Find one template by id.
	 */
	public function get_receipt_template($vendor_id, $template_id = null)
	{
		$config = $this->get_receipt_config($vendor_id);
		$id = $template_id !== null && $template_id !== '' ? $template_id : (isset($config['default_id']) ? $config['default_id'] : '');
		foreach ($config['templates'] as $tpl) {
			if (isset($tpl['id']) && $tpl['id'] === $id) {
				return $tpl;
			}
		}
		return !empty($config['templates'][0]) ? $config['templates'][0] : null;
	}

	/**
	 * Set default receipt template.
	 */
	public function set_default_receipt_template($vendor_id, $template_id)
	{
		$config = $this->get_receipt_config($vendor_id);
		$found = false;
		foreach ($config['templates'] as &$tpl) {
			$is = ($tpl['id'] === $template_id);
			$tpl['is_default'] = $is;
			if ($is) {
				$found = true;
			}
		}
		unset($tpl);
		if (!$found) {
			return false;
		}
		$config['default_id'] = $template_id;
		return $this->save_receipt_config($vendor_id, $config);
	}

	/**
	 * Update one template (customize).
	 */
	public function update_receipt_template($vendor_id, $template_id, array $patch)
	{
		$config = $this->get_receipt_config($vendor_id);
		$updated = false;
		foreach ($config['templates'] as &$tpl) {
			if ($tpl['id'] !== $template_id) {
				continue;
			}
			if (isset($patch['name']) && trim((string) $patch['name']) !== '') {
				$tpl['name'] = trim((string) $patch['name']);
			}
			if (isset($patch['page_size'])) {
				$allowed = array('a4', 'a5', '80mm', '58mm');
				$ps = strtolower(trim((string) $patch['page_size']));
				if (in_array($ps, $allowed, true)) {
					$tpl['page_size'] = $ps;
					$tpl['size_customized'] = true;
				}
			}
			if (isset($patch['fields']) && is_array($patch['fields'])) {
				$merged = array_merge($this->default_receipt_fields(), is_array($tpl['fields']) ? $tpl['fields'] : array());
				foreach ($merged as $key => $_) {
					if (array_key_exists($key, $patch['fields'])) {
						$val = $patch['fields'][$key];
						$merged[$key] = ($val === true || $val === 1 || $val === '1' || $val === 'true');
					}
				}
				$tpl['fields'] = $merged;
			}
			if (isset($patch['preset_key'])) {
				$allowed_presets = array('tax_invoice', 'classic_delivery_note', 'tax_invoice_80mm', 'classic_delivery_note_80mm', 'classic', 'compact', 'modern', 'education');
				$pk = strtolower(trim((string) $patch['preset_key']));
				if (in_array($pk, $allowed_presets, true)) {
					$tpl['preset_key'] = $pk;
				}
			}
			$updated = true;
			break;
		}
		unset($tpl);
		if (!$updated) {
			return false;
		}
		return $this->save_receipt_config($vendor_id, $config);
	}

	/**
	 * Duplicate a template.
	 */
	public function duplicate_receipt_template($vendor_id, $template_id)
	{
		$config = $this->get_receipt_config($vendor_id);
		$source = null;
		foreach ($config['templates'] as $tpl) {
			if ($tpl['id'] === $template_id) {
				$source = $tpl;
				break;
			}
		}
		if (!$source) {
			return false;
		}
		$clone = $source;
		$clone['id'] = 'custom_' . substr(md5(uniqid((string) mt_rand(), true)), 0, 10);
		$clone['name'] = rtrim($source['name']) . ' Copy';
		$clone['is_preset'] = false;
		$clone['is_default'] = false;
		$config['templates'][] = $clone;
		if (!$this->save_receipt_config($vendor_id, $config)) {
			return false;
		}
		return $clone;
	}

	/**
	 * Indian financial year code (Apr–Mar), e.g. 26-27.
	 *
	 * @param	string|null	$date
	 * @return	string
	 */
	/**
	 * Normalize invoice series reset month (1=Jan .. 12=Dec, default 4=Financial Year Apr-Mar).
	 *
	 * @param	mixed	$month
	 * @return	int
	 */
	public function normalize_reset_month($month)
	{
		$m = (int) $month;
		return ($m >= 1 && $m <= 12) ? $m : 4;
	}

	/**
	 * Compute period code for invoice series based on reset month.
	 * - Reset month 1 (January / Calendar Year): YYYY (e.g. 2026)
	 * - Reset month 4 (Financial Year Apr-Mar) or any other month 2..12: YY-YY (e.g. 26-27)
	 *
	 * @param	string|null	$date
	 * @param	int	$reset_month	1..12 (default 4 = Financial Year Apr-Mar)
	 * @return	string
	 */
	public function financial_year_code($date = null, $reset_month = 4)
	{
		$ts = !empty($date) ? strtotime($date) : time();
		if ($ts === false) {
			$ts = time();
		}
		$reset_month = $this->normalize_reset_month($reset_month);
		$year = (int) date('Y', $ts);
		$month = (int) date('n', $ts);
		if ($reset_month === 1) {
			return (string) $year;
		}
		if ($month >= $reset_month) {
			$start = $year % 100;
			$end = ($year + 1) % 100;
		} else {
			$start = ($year - 1) % 100;
			$end = $year % 100;
		}
		return str_pad((string) $start, 2, '0', STR_PAD_LEFT) . '-' . str_pad((string) $end, 2, '0', STR_PAD_LEFT);
	}

	/**
	 * Build full accounting period metadata for a given reset month and reference date.
	 *
	 * @param	int	$reset_month	1..12 (4 = Financial Year Apr-Mar)
	 * @param	string|null	$reference_date
	 * @return	array
	 */
	public function build_period_info($reset_month = 4, $reference_date = null)
	{
		$reset_month = $this->normalize_reset_month($reset_month);
		$ts = !empty($reference_date) ? strtotime($reference_date) : time();
		if ($ts === false) {
			$ts = time();
		}
		$year = (int) date('Y', $ts);
		$month = (int) date('n', $ts);

		if ($reset_month === 1) {
			$start_year = $year;
			$end_year = $year;
			$period_key = (string) $start_year;
			$start_date_only = sprintf('%04d-01-01', $start_year);
			$end_date_only = sprintf('%04d-12-31', $end_year);
			$label = (string) $start_year;
		} else {
			$start_year = ($month >= $reset_month) ? $year : ($year - 1);
			$end_year = $start_year + 1;
			$s2 = str_pad((string) ($start_year % 100), 2, '0', STR_PAD_LEFT);
			$e2 = str_pad((string) ($end_year % 100), 2, '0', STR_PAD_LEFT);
			$period_key = $s2 . '-' . $e2;
			$start_date_only = sprintf('%04d-%02d-01', $start_year, $reset_month);
			$end_month = $reset_month - 1;
			$end_day = (int) date('t', mktime(0, 0, 0, $end_month, 1, $end_year));
			$end_date_only = sprintf('%04d-%02d-%02d', $end_year, $end_month, $end_day);
			if ($reset_month === 4) {
				$label = 'FY ' . $start_year . '–' . $e2;
			} else {
				$m_short = date('M', mktime(0, 0, 0, $reset_month, 1, 2000));
				$em_short = date('M', mktime(0, 0, 0, $end_month, 1, 2000));
				$label = $start_year . '–' . $e2 . ' (' . $m_short . '–' . $em_short . ')';
			}
		}

		return array(
			'period_key' => $period_key,
			'label' => $label,
			'start_year' => $start_year,
			'end_year' => $end_year,
			'reset_month' => $reset_month,
			'start_date_only' => $start_date_only,
			'end_date_only' => $end_date_only,
			'start_date' => $start_date_only . ' 00:00:00',
			'end_date' => $end_date_only . ' 23:59:59',
		);
	}

	/**
	 * Reconstruct period metadata from a period_key ('26-27' or '2026').
	 *
	 * @param	string	$period_key
	 * @param	int	$reset_month
	 * @return	array|null
	 */
	public function build_period_from_key($period_key, $reset_month = 4)
	{
		$reset_month = $this->normalize_reset_month($reset_month);
		$key = trim((string) $period_key);
		if ($key === '') {
			return null;
		}
		if ($reset_month === 1 && preg_match('/^(\d{4})$/', $key, $m)) {
			$start_year = (int) $m[1];
			return $this->build_period_info(1, sprintf('%04d-06-15', $start_year));
		}
		if ($reset_month !== 1 && preg_match('/^(\d{2})-(\d{2})$/', $key, $m)) {
			$start_year = 2000 + (int) $m[1];
			return $this->build_period_info($reset_month, sprintf('%04d-%02d-15', $start_year, $reset_month));
		}
		if (preg_match('/^(\d{4})$/', $key, $m)) {
			$start_year = (int) $m[1];
			return $this->build_period_info($reset_month, sprintf('%04d-%02d-15', $start_year, $reset_month));
		}
		return null;
	}

	/**
	 * Return the immediately preceding period info.
	 *
	 * @param	array	$period_info
	 * @return	array
	 */
	public function previous_period_info($period_info)
	{
		$reset_month = isset($period_info['reset_month']) ? (int) $period_info['reset_month'] : 4;
		$prev_start_year = (isset($period_info['start_year']) ? (int) $period_info['start_year'] : (int) date('Y')) - 1;
		return $this->build_period_info($reset_month, sprintf('%04d-%02d-15', $prev_start_year, $reset_month));
	}

	/**
	 * Return the immediately following period info.
	 *
	 * @param	array	$period_info
	 * @return	array
	 */
	public function next_period_info($period_info)
	{
		$reset_month = isset($period_info['reset_month']) ? (int) $period_info['reset_month'] : 4;
		$next_start_year = (isset($period_info['start_year']) ? (int) $period_info['start_year'] : (int) date('Y')) + 1;
		return $this->build_period_info($reset_month, sprintf('%04d-%02d-15', $next_start_year, $reset_month));
	}

	/**
	 * Copy a bookset shell, its packages, and its package products into another year.
	 * Product rows are reused. Set counts are not copied.
	 *
	 * @param	int	$old_id
	 * @param	string	$target_period
	 * @param	int	$vendor_id
	 * @return	bool
	 */
	public function clone_bookset($old_id, $target_period, $vendor_id = 0)
	{
		$old_id = (int) $old_id;
		$vendor_id = (int) $vendor_id;
		$target_period = trim((string) $target_period);
		if ($old_id <= 0 || $target_period === '' || !$this->db->table_exists('erp_booksets')) {
			return FALSE;
		}

		$exists = $this->db->select('id')
			->from('erp_booksets')
			->where('accounting_period', $target_period)
			->where('carried_from_id', $old_id)
			->limit(1)->get()->row_array();
		if (!empty($exists)) {
			return FALSE;
		}

		$this->db->where('id', $old_id);
		if ($vendor_id > 0) {
			$this->db->where('vendor_id', $vendor_id);
		}
		$row = $this->db->get('erp_booksets')->row_array();
		if (empty($row)) {
			return FALSE;
		}

		unset($row['id']);
		$row['accounting_period'] = $target_period;
		$row['carried_from_id'] = $old_id;
		$row['created_at'] = date('Y-m-d H:i:s');
		$row['updated_at'] = date('Y-m-d H:i:s');
		if (!empty($row['slug'])) {
			$row['slug'] = $row['slug'] . '-' . strtolower(preg_replace('/[^A-Za-z0-9]/', '', $target_period));
		}

		$this->db->insert('erp_booksets', $row);
		$new_bs_id = (int) $this->db->insert_id();
		if ($new_bs_id <= 0) {
			return FALSE;
		}

		if ($this->db->table_exists('erp_bookset_packages')) {
			$pkgs = $this->db->where('bookset_id', $old_id)->get('erp_bookset_packages')->result_array();
			foreach ($pkgs as $pkg) {
				$old_pkg_id = (int) $pkg['id'];
				unset($pkg['id']);
				$pkg['bookset_id'] = $new_bs_id;
				if (isset($pkg['created_at'])) {
					$pkg['created_at'] = date('Y-m-d H:i:s');
				}
				if (isset($pkg['updated_at'])) {
					$pkg['updated_at'] = date('Y-m-d H:i:s');
				}
				$this->db->insert('erp_bookset_packages', $pkg);
				$new_pkg_id = (int) $this->db->insert_id();

				if ($new_pkg_id > 0 && $this->db->table_exists('erp_bookset_package_products')) {
					$prods = $this->db->where('package_id', $old_pkg_id)->get('erp_bookset_package_products')->result_array();
					foreach ($prods as $p) {
						unset($p['id']);
						$p['package_id'] = $new_pkg_id;
						if (isset($p['created_at'])) {
							$p['created_at'] = date('Y-m-d H:i:s');
						}
						if (isset($p['updated_at'])) {
							$p['updated_at'] = date('Y-m-d H:i:s');
						}
						$this->db->insert('erp_bookset_package_products', $p);
					}
				}
			}
		}

		return TRUE;
	}

	/**
	 * List available accounting periods for a vendor, dynamically anchored to
	 * the vendor's start period / earliest data up to today's active period.
	 * Never hardcodes 2026 for future vendors.
	 *
	 * @param	object|null	$db
	 * @param	int	$reset_month
	 * @param	string|null	$start_period_key
	 * @return	array
	 */
	public function get_available_periods($db = null, $reset_month = 4, $start_period_key = null)
	{
		$reset_month = $this->normalize_reset_month($reset_month);
		$current = $this->build_period_info($reset_month);
		$min_start_year = $current['start_year'];

		if (!empty($start_period_key)) {
			$parsed = $this->build_period_from_key($start_period_key, $reset_month);
			if ($parsed && $parsed['start_year'] < $min_start_year) {
				$min_start_year = $parsed['start_year'];
			}
		}

		$conn = ($db && is_object($db)) ? $db : (isset($this->db) ? $this->db : null);
		if ($conn && method_exists($conn, 'table_exists')) {
			try {
				if ($conn->table_exists('tbl_order_details')) {
					$row = $conn->query("SELECT MIN(order_date) AS min_dt FROM tbl_order_details WHERE order_date IS NOT NULL AND order_date > '2000-01-01'")->row_array();
					if (!empty($row['min_dt'])) {
						$earliest = $this->build_period_info($reset_month, $row['min_dt']);
						if ($earliest['start_year'] < $min_start_year) {
							$min_start_year = $earliest['start_year'];
						}
					}
				}
			} catch (Exception $e) {
				// ignore
			}
		}

		$periods = array();
		for ($y = $current['start_year']; $y >= $min_start_year; $y--) {
			$p = $this->build_period_info($reset_month, sprintf('%04d-%02d-15', $y, $reset_month));
			$p['is_current'] = ($p['period_key'] === $current['period_key']);
			$periods[] = $p;
		}
		return $periods;
	}

	/**
	 * Lightweight idempotent schema guard for year-wise catalog & rollover tables.
	 *
	 * @param	object|null	$conn
	 * @param	string	$current_period_key
	 * @return	void
	 */
	public function ensure_year_rollover_schema($conn = null, $current_period_key = '')
	{
		static $checked_dbs = array();
		$conn = ($conn && is_object($conn)) ? $conn : (isset($this->db) ? $this->db : null);
		if (!$conn || !method_exists($conn, 'table_exists')) {
			return;
		}
		$db_key = !empty($conn->database) ? (string) $conn->database : spl_object_hash($conn);
		if (isset($checked_dbs[$db_key])) {
			return;
		}
		$checked_dbs[$db_key] = true;

		try {
			foreach (array('erp_booksets', 'erp_uniforms') as $tbl) {
				if (!$conn->table_exists($tbl)) {
					continue;
				}
				$cols = array();
				foreach ($conn->query("SHOW COLUMNS FROM `{$tbl}`")->result_array() as $r) {
					if (!empty($r['Field'])) {
						$cols[strtolower($r['Field'])] = true;
					}
				}
				$added = false;
				if (!isset($cols['accounting_period'])) {
					$conn->query("ALTER TABLE `{$tbl}` ADD COLUMN `accounting_period` VARCHAR(16) DEFAULT NULL");
					$added = true;
				}
				if (!isset($cols['carried_from_id'])) {
					$conn->query("ALTER TABLE `{$tbl}` ADD COLUMN `carried_from_id` INT(11) UNSIGNED DEFAULT NULL");
					$added = true;
				}
				if ($added && $current_period_key !== '') {
					$conn->query("UPDATE `{$tbl}` SET `accounting_period` = " . $conn->escape($current_period_key) . " WHERE `accounting_period` IS NULL OR `accounting_period` = ''");
					if (isset($conn->data_cache['field_names'])) {
						unset($conn->data_cache['field_names']);
					}
				}
			}
			if (!$conn->table_exists('vendor_year_rollovers')) {
				$conn->query("CREATE TABLE IF NOT EXISTS `vendor_year_rollovers` (
					`period_key` varchar(16) NOT NULL,
					`source_period_key` varchar(16) DEFAULT NULL,
					`status` enum('pending','completed','skipped') NOT NULL DEFAULT 'pending',
					`summary_json` text DEFAULT NULL,
					`completed_by` int(10) unsigned DEFAULT NULL,
					`completed_at` datetime DEFAULT NULL,
					PRIMARY KEY (`period_key`)
				) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
			}
		} catch (Exception $e) {
			log_message('error', 'ensure_year_rollover_schema failed: ' . $e->getMessage());
		}
	}

	/**
	 * Sanitize a short alphanumeric prefix.
	 *
	 * @param	mixed	$value
	 * @param	string	$fallback
	 * @param	int	$max
	 * @return	string
	 */
	public function sanitize_prefix($value, $fallback = '', $max = 10)
	{
		$clean = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $value));
		$clean = substr((string) $clean, 0, max(1, (int) $max));
		if ($clean === '' || $clean === false) {
			$clean = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $fallback));
			$clean = substr((string) $clean, 0, max(1, (int) $max));
		}
		return $clean !== '' && $clean !== false ? $clean : 'INV';
	}

	/**
	 * Resolve website + POS order/invoice prefixes from site settings.
	 *
	 * @param	int	$vendor_id
	 * @param	array|null	$vendor	optional vendor row for fallback initials
	 * @return	array
	 */
	public function get_numbering_prefixes($vendor_id = 0, $vendor = null)
	{
		$vendor_id = (int) $vendor_id;
		$settings = $this->get_settings($vendor_id);
		if (!is_array($settings)) {
			$settings = array();
		}

		$vendor_initials = 'ORD';
		$name = '';
		if (is_array($vendor) && !empty($vendor['name'])) {
			$name = (string) $vendor['name'];
		}
		$letters = preg_replace('/[^A-Za-z]/', '', $name);
		if ($letters !== '') {
			$vendor_initials = strtoupper(substr($letters, 0, 3));
		}

		$order_prefix = $this->sanitize_prefix(isset($settings['order_prefix']) ? $settings['order_prefix'] : '', $vendor_initials, 10);
		$invoice_prefix = $this->sanitize_prefix(isset($settings['invoice_prefix']) ? $settings['invoice_prefix'] : '', 'INV', 10);
		$pos_order_raw = isset($settings['pos_order_prefix']) ? trim((string) $settings['pos_order_prefix']) : '';
		$pos_invoice_raw = isset($settings['pos_invoice_prefix']) ? trim((string) $settings['pos_invoice_prefix']) : '';
		$pos_order_prefix = $pos_order_raw !== ''
			? $this->sanitize_prefix($pos_order_raw, $order_prefix, 10)
			: $order_prefix;
		$pos_invoice_prefix = $pos_invoice_raw !== ''
			? $this->sanitize_prefix($pos_invoice_raw, $invoice_prefix, 10)
			: $invoice_prefix;

		$invoice_reset_month = $this->normalize_reset_month(
			isset($settings['invoice_reset_month']) ? $settings['invoice_reset_month'] : 4
		);

		return array(
			'order_prefix' => $order_prefix,
			'invoice_prefix' => $invoice_prefix,
			'invoice_reset_month' => $invoice_reset_month,
			'pos_order_prefix' => $pos_order_prefix,
			'pos_invoice_prefix' => $pos_invoice_prefix,
		);
	}

	/**
	 * Ensure locked counter table exists on a connection.
	 *
	 * @param	object	$conn
	 * @return	void
	 */
	public function ensure_number_series_table($conn = null)
	{
		$conn = ($conn && is_object($conn)) ? $conn : (isset($this->db) ? $this->db : null);
		if (!$conn || !method_exists($conn, 'table_exists')) {
			return;
		}
		if ($conn->table_exists('vendor_number_series')) {
			return;
		}
		$conn->query("CREATE TABLE IF NOT EXISTS `vendor_number_series` (
			`series_key` varchar(80) NOT NULL,
			`last_seq` int(10) unsigned NOT NULL DEFAULT 0,
			`updated_at` datetime DEFAULT NULL,
			PRIMARY KEY (`series_key`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
	}

	/**
	 * Allocate next integer in a named series (GET_LOCK + row update).
	 * Same prefix key => shared series; different key => own series.
	 * Safe for concurrent POS staff.
	 *
	 * @param	object|null	$db
	 * @param	string	$series_key
	 * @param	callable|null	$seed_callback	returns current max known seq
	 * @return	int
	 */
	public function allocate_series_number($db = null, $series_key = '', $seed_callback = null)
	{
		$conn = ($db && is_object($db)) ? $db : (isset($this->db) ? $this->db : null);
		$series_key = substr(trim((string) $series_key), 0, 80);
		if (!$conn || $series_key === '') {
			return 1;
		}

		$this->ensure_number_series_table($conn);
		$lock_name = 'vns_' . substr(md5($series_key), 0, 24);
		$got_lock = false;
		try {
			$lock_row = $conn->query('SELECT GET_LOCK(' . $conn->escape($lock_name) . ', 15) AS got_lock')->row_array();
			$got_lock = !empty($lock_row['got_lock']);

			$row = $conn->query(
				'SELECT last_seq FROM vendor_number_series WHERE series_key = ' . $conn->escape($series_key) . ' LIMIT 1'
			)->row_array();

			if (empty($row)) {
				$seed = 0;
				if (is_callable($seed_callback)) {
					try {
						$seed = max(0, (int) call_user_func($seed_callback));
					} catch (Exception $e) {
						$seed = 0;
					}
				}
				$next = $seed + 1;
				$conn->query(
					'INSERT INTO vendor_number_series (series_key, last_seq, updated_at) VALUES ('
					. $conn->escape($series_key) . ', ' . (int) $next . ', NOW())'
				);
				return max(1, $next);
			}

			$next = ((int) $row['last_seq']) + 1;
			$conn->query(
				'UPDATE vendor_number_series SET last_seq = ' . (int) $next . ', updated_at = NOW() WHERE series_key = '
				. $conn->escape($series_key)
			);
			return max(1, $next);
		} catch (Exception $e) {
			log_message('error', 'allocate_series_number failed: ' . $e->getMessage());
			if (is_callable($seed_callback)) {
				try {
					return max(1, (int) call_user_func($seed_callback) + 1);
				} catch (Exception $e2) {
					return 1;
				}
			}
			return 1;
		} finally {
			if ($got_lock) {
				try {
					$conn->query('SELECT RELEASE_LOCK(' . $conn->escape($lock_name) . ')');
				} catch (Exception $e) {
					// ignore
				}
			}
		}
	}

	/**
	 * Max existing invoice sequence for PREFIX/FY/
	 *
	 * @param	object	$conn
	 * @param	string	$prefix
	 * @return	int
	 */
	public function max_invoice_seq($conn, $prefix)
	{
		$max_seq = 0;
		if (!$conn || !method_exists($conn, 'table_exists') || !$conn->table_exists('tbl_order_details')) {
			return 0;
		}
		$conn->select('invoice_no');
		$conn->from('tbl_order_details');
		$conn->like('invoice_no', $prefix, 'after');
		$rows = $conn->get()->result();
		$prefix_len = strlen($prefix);
		foreach ($rows as $row) {
			if (empty($row->invoice_no)) {
				continue;
			}
			$suffix = substr($row->invoice_no, $prefix_len);
			$num = (int) preg_replace('/[^0-9]/', '', $suffix);
			if ($num > $max_seq) {
				$max_seq = $num;
			}
		}
		return $max_seq;
	}

	/**
	 * Max existing order sequence for a prefix (PREFIX-NNN and legacy PREFIXNNN).
	 *
	 * @param	object	$conn
	 * @param	string	$code
	 * @return	int
	 */
	public function max_order_seq($conn, $code)
	{
		$max_seq = 0;
		if (!$conn || !method_exists($conn, 'table_exists') || !$conn->table_exists('tbl_order_details')) {
			return 0;
		}
		$code = $this->sanitize_prefix($code, 'ORD', 10);
		$conn->select('order_unique_id');
		$conn->from('tbl_order_details');
		$conn->group_start();
		$conn->like('order_unique_id', $code . '-', 'after');
		$conn->or_like('order_unique_id', $code, 'after');
		$conn->group_end();
		$rows = $conn->get()->result();
		foreach ($rows as $row) {
			if (empty($row->order_unique_id)) {
				continue;
			}
			$uid = (string) $row->order_unique_id;
			if (stripos($uid, $code . '-') === 0) {
				$num = (int) preg_replace('/[^0-9]/', '', substr($uid, strlen($code) + 1));
			} elseif (stripos($uid, $code) === 0) {
				$num = (int) preg_replace('/[^0-9]/', '', substr($uid, strlen($code)));
			} else {
				continue;
			}
			if ($num > $max_seq) {
				$max_seq = $num;
			}
		}
		return $max_seq;
	}

	/**
	 * Next invoice number: PREFIX/PERIOD/NNN (resets on the configured reset month; default April / Financial Year).
	 * Locked series; blank POS prefix shares this series.
	 *
	 * @param	object|null	$db
	 * @param	string	$invoice_prefix
	 * @param	string|null	$order_date
	 * @param	int	$reset_month	1..12 (default 4 = Financial Year Apr-Mar)
	 * @return	string
	 */
	public function next_invoice_number($db = null, $invoice_prefix = 'INV', $order_date = null, $reset_month = 4)
	{
		$conn = ($db && is_object($db)) ? $db : (isset($this->db) ? $this->db : null);
		$code = $this->sanitize_prefix($invoice_prefix, 'INV', 10);
		$reset_month = $this->normalize_reset_month($reset_month);
		$fy = $this->financial_year_code($order_date, $reset_month);
		$prefix = $code . '/' . $fy . '/';
		$series_key = 'inv:' . $code . ':' . $fy;
		$self = $this;
		$next_seq = $this->allocate_series_number($conn, $series_key, function () use ($self, $conn, $prefix) {
			return $self->max_invoice_seq($conn, $prefix);
		});
		$digits = $next_seq >= 1000 ? strlen((string) $next_seq) : 3;
		return $prefix . str_pad((string) $next_seq, $digits, '0', STR_PAD_LEFT);
	}

	/**
	 * Next order unique id like KIR-0001 from a locked per-prefix series.
	 * Same prefix (website + blank POS) shares one series; different POS prefix is separate.
	 *
	 * @param	object|null	$db
	 * @param	string	$prefix
	 * @param	int	$pad
	 * @return	string
	 */
	public function next_order_unique_id($db = null, $prefix = 'ORD', $pad = 4)
	{
		$conn = ($db && is_object($db)) ? $db : (isset($this->db) ? $this->db : null);
		$code = $this->sanitize_prefix($prefix, 'ORD', 10);
		$pad = max(3, (int) $pad);
		$series_key = 'ord:' . $code;
		$self = $this;
		$next_seq = $this->allocate_series_number($conn, $series_key, function () use ($self, $conn, $code) {
			return $self->max_order_seq($conn, $code);
		});
		$digits = $next_seq >= pow(10, $pad) ? strlen((string) $next_seq) : $pad;
		return $code . '-' . str_pad((string) $next_seq, $digits, '0', STR_PAD_LEFT);
	}

	/**
	 * Build order unique id like KIR-0001 (legacy helper; prefer next_order_unique_id).
	 *
	 * @param	string	$prefix
	 * @param	int	$order_id
	 * @param	int	$pad
	 * @return	string
	 */
	public function format_order_unique_id($prefix, $order_id, $pad = 4)
	{
		$code = $this->sanitize_prefix($prefix, 'ORD', 10);
		$pad = max(3, (int) $pad);
		return $code . '-' . str_pad((string) ((int) $order_id), $pad, '0', STR_PAD_LEFT);
	}
}
