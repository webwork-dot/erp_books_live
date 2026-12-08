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
			'delivery_state_name' => 'Maharashtra',
			'delivery_city_name' => 'Pune',
			'delivery_pincode' => '',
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
			'delivery_state_name' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `delivery_state_name` VARCHAR(100) DEFAULT NULL",
			'delivery_city_name' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `delivery_city_name` VARCHAR(100) DEFAULT NULL",
			'delivery_pincode' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `delivery_pincode` VARCHAR(100) DEFAULT NULL",
			'receipt_print_json' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `receipt_print_json` TEXT DEFAULT NULL"
		);
		foreach ($targets as $conn) {
			try {
				if (!$conn->table_exists('vendor_site_settings')) {
					continue;
				}
				foreach ($cols as $col => $sql) {
					if (!$conn->field_exists($col, 'vendor_site_settings')) {
						$conn->query($sql);
					}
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
	 * Built-in receipt preset seed.
	 */
	public function default_receipt_config()
	{
		$fields = $this->default_receipt_fields();
		$presets = array(
			array(
				'id' => 'classic',
				'name' => 'Classic',
				'preset_key' => 'classic',
				'page_size' => 'a4',
				'fields' => $fields,
				'is_preset' => true,
				'is_default' => true,
			),
			array(
				'id' => 'compact',
				'name' => 'Compact',
				'preset_key' => 'compact',
				'page_size' => '80mm',
				'fields' => array_merge($fields, array('item_hsn' => false, 'pan' => false, 'school' => false)),
				'is_preset' => true,
				'is_default' => false,
			),
			array(
				'id' => 'modern',
				'name' => 'Modern',
				'preset_key' => 'modern',
				'page_size' => 'a5',
				'fields' => $fields,
				'is_preset' => true,
				'is_default' => false,
			),
			array(
				'id' => 'education',
				'name' => 'Education / Academic',
				'preset_key' => 'education',
				'page_size' => 'a4',
				'fields' => array_merge($fields, array('school' => true, 'student' => true)),
				'is_preset' => true,
				'is_default' => false,
			),
		);
		return array(
			'default_id' => 'classic',
			'templates' => $presets,
		);
	}

	/**
	 * Get receipt print config (always returns valid structure).
	 */
	public function get_receipt_config($vendor_id)
	{
		$this->ensure_po_invoice_columns();
		$settings = $this->get_settings($vendor_id);
		$raw = (!empty($settings['receipt_print_json'])) ? $settings['receipt_print_json'] : '';
		$decoded = is_string($raw) ? json_decode($raw, true) : null;
		if (!is_array($decoded) || empty($decoded['templates']) || !is_array($decoded['templates'])) {
			$config = $this->default_receipt_config();
			$this->save_receipt_config($vendor_id, $config);
			return $config;
		}
		if (empty($decoded['default_id'])) {
			$decoded['default_id'] = $decoded['templates'][0]['id'];
		}
		foreach ($decoded['templates'] as &$tpl) {
			$tpl['is_default'] = (!empty($decoded['default_id']) && $tpl['id'] === $decoded['default_id']);
			if (empty($tpl['fields']) || !is_array($tpl['fields'])) {
				$tpl['fields'] = $this->default_receipt_fields();
			} else {
				$tpl['fields'] = array_merge($this->default_receipt_fields(), $tpl['fields']);
			}
			if (empty($tpl['page_size'])) {
				$tpl['page_size'] = 'a4';
			}
			if (empty($tpl['preset_key'])) {
				$tpl['preset_key'] = 'classic';
			}
		}
		unset($tpl);
		return $decoded;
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
				$allowed_presets = array('classic', 'compact', 'modern', 'education');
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
}
