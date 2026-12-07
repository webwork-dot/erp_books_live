<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Vendor Sync Model
 *
 * Handles syncing vendor data from master database to vendor databases
 *
 * @package		ERP
 * @subpackage	Models
 * @category	Models
 * @author		ERP Team
 */
class Vendor_sync_model extends CI_Model
{
	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		parent::__construct();
		// Use master database for operations
		$this->load->database('default', TRUE);
	}
	
	/**
	 * Sync vendor data from master to vendor database
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function syncVendorData($vendor_id)
	{
		// Get vendor information from master database
		$this->load->model('Erp_client_model');
		$vendor = $this->Erp_client_model->getClientById($vendor_id);
		
		if (!$vendor || empty($vendor['database_name']))
		{
			log_message('error', 'Vendor not found or database name missing for vendor ID: ' . $vendor_id);
			return FALSE;
		}
		
		log_message('info', 'Starting vendor data sync for vendor ID: ' . $vendor_id . ' to database: ' . $vendor['database_name']);
		
		// Connect to vendor database
		$vendor_db = $this->connectToVendorDatabase($vendor, FALSE);
		if (!$vendor_db)
		{
			log_message('error', 'Failed to connect to vendor database: ' . $vendor['database_name']);
			return FALSE;
		}
		
		// Ensure core vendor tables exist in vendor database
		if (!$this->ensureVendorCoreTables($vendor_db))
		{
			log_message('error', 'Required vendor tables are missing and could not be created for: ' . $vendor['database_name']);
			$vendor_db->close();
			return FALSE;
		}
		
		// Prepare vendor data for sync (only sync relevant fields)
		$vendor_data = array(
			'id' => $vendor['id'],
			'name' => isset($vendor['name']) ? $vendor['name'] : '',
			'domain' => isset($vendor['domain']) ? $vendor['domain'] : '',
			'username' => isset($vendor['username']) ? $vendor['username'] : '',
			'password' => isset($vendor['password']) ? $vendor['password'] : '',
			'database_name' => isset($vendor['database_name']) ? $vendor['database_name'] : '',
			'db_username' => isset($vendor['db_username']) ? $vendor['db_username'] : NULL,
			'db_password' => isset($vendor['db_password']) ? $vendor['db_password'] : NULL,
			'status' => isset($vendor['status']) ? $vendor['status'] : 'active',
			'shop_2_address' => isset($vendor['shop_2_address']) ? $vendor['shop_2_address'] : NULL,
			'logo' => isset($vendor['logo']) ? $vendor['logo'] : NULL,
			'favicon' => isset($vendor['favicon']) ? $vendor['favicon'] : NULL,
			'site_title' => isset($vendor['site_title']) ? $vendor['site_title'] : NULL,
			'meta_description' => isset($vendor['meta_description']) ? $vendor['meta_description'] : NULL,
			'meta_keywords' => isset($vendor['meta_keywords']) ? $vendor['meta_keywords'] : NULL,
			'sidebar_color' => isset($vendor['sidebar_color']) ? $vendor['sidebar_color'] : NULL,
			'payment_gateway' => isset($vendor['payment_gateway']) ? $vendor['payment_gateway'] : NULL,
			'razorpay_key_id' => isset($vendor['razorpay_key_id']) ? $vendor['razorpay_key_id'] : NULL,
			'razorpay_key_secret' => isset($vendor['razorpay_key_secret']) ? $vendor['razorpay_key_secret'] : NULL,
			'ccavenue_merchant_id' => isset($vendor['ccavenue_merchant_id']) ? $vendor['ccavenue_merchant_id'] : NULL,
			'ccavenue_access_code' => isset($vendor['ccavenue_access_code']) ? $vendor['ccavenue_access_code'] : NULL,
			'ccavenue_working_key' => isset($vendor['ccavenue_working_key']) ? $vendor['ccavenue_working_key'] : NULL,
			'zepto_mail_api_key' => isset($vendor['zepto_mail_api_key']) ? $vendor['zepto_mail_api_key'] : NULL,
			'zepto_mail_from_email' => isset($vendor['zepto_mail_from_email']) ? $vendor['zepto_mail_from_email'] : NULL,
			'zepto_mail_from_name' => isset($vendor['zepto_mail_from_name']) ? $vendor['zepto_mail_from_name'] : NULL,
			'firebase_api_key' => isset($vendor['firebase_api_key']) ? $vendor['firebase_api_key'] : NULL,
			'firebase_auth_domain' => isset($vendor['firebase_auth_domain']) ? $vendor['firebase_auth_domain'] : NULL,
			'firebase_project_id' => isset($vendor['firebase_project_id']) ? $vendor['firebase_project_id'] : NULL,
			'firebase_storage_bucket' => isset($vendor['firebase_storage_bucket']) ? $vendor['firebase_storage_bucket'] : NULL,
			'firebase_messaging_sender_id' => isset($vendor['firebase_messaging_sender_id']) ? $vendor['firebase_messaging_sender_id'] : NULL,
			'firebase_app_id' => isset($vendor['firebase_app_id']) ? $vendor['firebase_app_id'] : NULL,
			'updated_at' => date('Y-m-d H:i:s')
		);
		
		// Ensure columns exist in erp_clients table
		$this->ensureErpClientsColumns($vendor_db);
		
		// Sync vendor data to vendor database
		$success = $this->syncVendorToDatabase($vendor_db, $vendor_data);
		
		$vendor_db->close();
		
		if ($success)
		{
			log_message('info', 'Successfully synced vendor data for vendor ID: ' . $vendor_id);
		}
		else
		{
			log_message('error', 'Failed to sync vendor data for vendor ID: ' . $vendor_id);
		}
		
		return $success;
	}

	/**
	 * Get quick sync health for a vendor database.
	 *
	 * @param array $vendor
	 * @return array
	 */
	public function getVendorSyncHealth($vendor)
	{
		$status = array(
			'state' => 'error',
			'label' => 'DB Error',
			'details' => 'Unable to connect'
		);

		if (empty($vendor['database_name']))
		{
			$status['label'] = 'No DB';
			$status['details'] = 'database_name missing';
			return $status;
		}

		$vendor_db = $this->connectToVendorDatabase($vendor, TRUE);
		if (!$vendor_db)
		{
			return $status;
		}

		$required_tables = array(
			'erp_clients',
			'erp_users',
			'erp_user_roles',
			'vendor_features'
		);

		$missing_tables = array();
		foreach ($required_tables as $table)
		{
			$table_check = $vendor_db->query("SHOW TABLES LIKE '" . $vendor_db->real_escape_string($table) . "'");
			if (!$table_check || $table_check->num_rows == 0)
			{
				$missing_tables[] = $table;
			}
		}

		if (!empty($missing_tables))
		{
			$status['state'] = 'warning';
			$status['label'] = 'Needs Repair';
			$status['details'] = 'Missing: ' . implode(', ', $missing_tables);
			$vendor_db->close();
			return $status;
		}

		$client_row = $vendor_db->query("SELECT id FROM erp_clients WHERE id = " . (int)$vendor['id'] . " LIMIT 1");
		if (!$client_row || $client_row->num_rows == 0)
		{
			$status['state'] = 'warning';
			$status['label'] = 'Needs Sync';
			$status['details'] = 'erp_clients row missing';
			$vendor_db->close();
			return $status;
		}

		$status['state'] = 'ok';
		$status['label'] = 'Healthy';
		$status['details'] = 'Vendor DB ready';
		$vendor_db->close();
		return $status;
	}
	
	/**
	 * Connect to vendor database
	 *
	 * @param	array	$vendor	Vendor details from erp_clients
	 * @param	bool	$use_vendor_credentials	TRUE to validate runtime vendor credentials
	 * @return	mysqli|FALSE	Database connection or FALSE on failure
	 */
	private function connectToVendorDatabase($vendor, $use_vendor_credentials = FALSE)
	{
		$hostname = $this->db->hostname;
		$default_username = $this->db->username;
		$default_password = $this->db->password;
		$database_name = isset($vendor['database_name']) ? $vendor['database_name'] : '';

		if ($database_name === '')
		{
			return FALSE;
		}

		$attempts = array();

		// Prefer per-vendor MySQL users on live; fall back to app DB creds (local/dev).
		if ($use_vendor_credentials && !empty($vendor['db_username']))
		{
			$attempts[] = array(
				'username' => $vendor['db_username'],
				'password' => (array_key_exists('db_password', $vendor) && $vendor['db_password'] !== NULL)
					? $vendor['db_password']
					: ''
			);
		}

		$attempts[] = array(
			'username' => $default_username,
			'password' => $default_password
		);

		$last_error = '';
		foreach ($attempts as $attempt)
		{
			$connection = @new mysqli($hostname, $attempt['username'], $attempt['password'], $database_name);
			if ($connection instanceof mysqli && !$connection->connect_error)
			{
				return $connection;
			}

			if ($connection instanceof mysqli)
			{
				$last_error = $connection->connect_error;
			}
			// Do not close() a failed mysqli — PHP already marks it closed.
			unset($connection);
		}

		log_message('error', 'Failed to connect to vendor database ' . $database_name . ': ' . $last_error);
		return FALSE;
	}

	/**
	 * Ensure core vendor tables exist. Creates them from master schema if missing.
	 *
	 * @param mysqli $vendor_db
	 * @return bool
	 */
	private function ensureVendorCoreTables($vendor_db)
	{
		$required_tables = array(
			'erp_clients',
			'erp_client_settings',
			'erp_client_features',
			'erp_client_feature_subcategories'
		);

		$master_connection = $this->getMasterConnection();
		if (!$master_connection)
		{
			return FALSE;
		}

		$ok = TRUE;
		foreach ($required_tables as $table)
		{
			$table_check = $vendor_db->query("SHOW TABLES LIKE '" . $vendor_db->real_escape_string($table) . "'");
			if ($table_check && $table_check->num_rows > 0)
			{
				continue;
			}

			$create_result = $master_connection->query("SHOW CREATE TABLE `" . $master_connection->real_escape_string($table) . "`");
			if (!$create_result || $create_result->num_rows == 0)
			{
				log_message('error', 'Failed to read schema for required table: ' . $table);
				$ok = FALSE;
				continue;
			}

			$row = $create_result->fetch_assoc();
			$create_sql = isset($row['Create Table']) ? $row['Create Table'] : '';
			if ($create_sql === '' || !$vendor_db->query($create_sql))
			{
				log_message('error', 'Failed to create required table ' . $table . ' in vendor DB: ' . $vendor_db->error);
				$ok = FALSE;
			}
		}

		$master_connection->close();
		return $ok;
	}

	/**
	 * Open mysqli connection to master database.
	 *
	 * @return mysqli|FALSE
	 */
	private function getMasterConnection()
	{
		$connection = @new mysqli($this->db->hostname, $this->db->username, $this->db->password, $this->db->database);
		if ($connection->connect_error)
		{
			log_message('error', 'Failed to connect to master database for vendor sync: ' . $connection->connect_error);
			return FALSE;
		}
		return $connection;
	}
	
	/**
	 * Ensure erp_clients table has required columns
	 *
	 * @param	mysqli	$vendor_db	Vendor database connection
	 * @return	void
	 */
	private function ensureErpClientsColumns($vendor_db)
	{
		// List of columns that should exist in erp_clients table
		$columns = array(
			'shop_2_address' => "ALTER TABLE erp_clients ADD COLUMN shop_2_address TEXT NULL AFTER address",
			'logo' => "ALTER TABLE erp_clients ADD COLUMN logo VARCHAR(255) NULL AFTER status",
			'sidebar_color' => "ALTER TABLE erp_clients ADD COLUMN sidebar_color VARCHAR(50) NULL AFTER logo",
			'payment_gateway' => "ALTER TABLE erp_clients ADD COLUMN payment_gateway VARCHAR(50) NULL AFTER sidebar_color",
			'razorpay_key_id' => "ALTER TABLE erp_clients ADD COLUMN razorpay_key_id VARCHAR(255) NULL AFTER payment_gateway",
			'razorpay_key_secret' => "ALTER TABLE erp_clients ADD COLUMN razorpay_key_secret VARCHAR(255) NULL AFTER razorpay_key_id",
			'ccavenue_merchant_id' => "ALTER TABLE erp_clients ADD COLUMN ccavenue_merchant_id VARCHAR(255) NULL AFTER razorpay_key_secret",
			'ccavenue_access_code' => "ALTER TABLE erp_clients ADD COLUMN ccavenue_access_code VARCHAR(255) NULL AFTER ccavenue_merchant_id",
			'ccavenue_working_key' => "ALTER TABLE erp_clients ADD COLUMN ccavenue_working_key VARCHAR(255) NULL AFTER ccavenue_access_code",
			'zepto_mail_api_key' => "ALTER TABLE erp_clients ADD COLUMN zepto_mail_api_key TEXT NULL AFTER ccavenue_working_key",
			'zepto_mail_from_email' => "ALTER TABLE erp_clients ADD COLUMN zepto_mail_from_email VARCHAR(255) NULL AFTER zepto_mail_api_key",
			'zepto_mail_from_name' => "ALTER TABLE erp_clients ADD COLUMN zepto_mail_from_name VARCHAR(255) NULL AFTER zepto_mail_from_email",
			'firebase_api_key' => "ALTER TABLE erp_clients ADD COLUMN firebase_api_key TEXT NULL AFTER zepto_mail_from_name",
			'firebase_auth_domain' => "ALTER TABLE erp_clients ADD COLUMN firebase_auth_domain VARCHAR(255) NULL AFTER firebase_api_key",
			'firebase_project_id' => "ALTER TABLE erp_clients ADD COLUMN firebase_project_id VARCHAR(255) NULL AFTER firebase_auth_domain",
			'firebase_storage_bucket' => "ALTER TABLE erp_clients ADD COLUMN firebase_storage_bucket VARCHAR(255) NULL AFTER firebase_project_id",
			'firebase_messaging_sender_id' => "ALTER TABLE erp_clients ADD COLUMN firebase_messaging_sender_id VARCHAR(255) NULL AFTER firebase_storage_bucket",
			'firebase_app_id' => "ALTER TABLE erp_clients ADD COLUMN firebase_app_id VARCHAR(255) NULL AFTER firebase_messaging_sender_id"
		);
		
		foreach ($columns as $column_name => $sql)
		{
			$check = $vendor_db->query("SHOW COLUMNS FROM erp_clients LIKE '$column_name'");
			if ($check->num_rows == 0)
			{
				if ($vendor_db->query($sql))
				{
					log_message('info', "Added column '$column_name' to erp_clients table in vendor database");
				}
				else
				{
					log_message('error', "Failed to add column '$column_name' to erp_clients in vendor database: " . $vendor_db->error);
				}
			}
		}
	}
	
	/**
	 * Sync vendor data to vendor database
	 *
	 * @param	mysqli	$vendor_db	Vendor database connection
	 * @param	array	$vendor_data	Vendor data
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	private function syncVendorToDatabase($vendor_db, $vendor_data)
	{
		$vendor_id = isset($vendor_data['id']) ? (int)$vendor_data['id'] : 0;
		
		if (empty($vendor_id))
		{
			log_message('error', 'Invalid vendor data for sync. Vendor ID is missing.');
			return FALSE;
		}
		
		// Build SQL for INSERT ... ON DUPLICATE KEY UPDATE
		$sql = "INSERT INTO erp_clients (
			id, name, domain, username, password, database_name, db_username, db_password, status, logo, favicon, site_title, meta_description, meta_keywords, sidebar_color, 
			payment_gateway, razorpay_key_id, razorpay_key_secret,
			ccavenue_merchant_id, ccavenue_access_code, ccavenue_working_key,
			zepto_mail_api_key, zepto_mail_from_email, zepto_mail_from_name,
			firebase_api_key, firebase_auth_domain, firebase_project_id,
			firebase_storage_bucket, firebase_messaging_sender_id, firebase_app_id,
			updated_at
		) VALUES (
			?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
			?, ?, ?,
			?, ?, ?,
			?, ?, ?,
			?, ?, ?,
			?, ?, ?,
			?
		) ON DUPLICATE KEY UPDATE 
			name = VALUES(name),
			domain = VALUES(domain),
			username = VALUES(username),
			password = VALUES(password),
			database_name = VALUES(database_name),
			db_username = VALUES(db_username),
			db_password = VALUES(db_password),
			status = VALUES(status),
			logo = VALUES(logo),
			favicon = VALUES(favicon),
			site_title = VALUES(site_title),
			meta_description = VALUES(meta_description),
			meta_keywords = VALUES(meta_keywords),
			sidebar_color = VALUES(sidebar_color),
			payment_gateway = VALUES(payment_gateway),
			razorpay_key_id = VALUES(razorpay_key_id),
			razorpay_key_secret = VALUES(razorpay_key_secret),
			ccavenue_merchant_id = VALUES(ccavenue_merchant_id),
			ccavenue_access_code = VALUES(ccavenue_access_code),
			ccavenue_working_key = VALUES(ccavenue_working_key),
			zepto_mail_api_key = VALUES(zepto_mail_api_key),
			zepto_mail_from_email = VALUES(zepto_mail_from_email),
			zepto_mail_from_name = VALUES(zepto_mail_from_name),
			firebase_api_key = VALUES(firebase_api_key),
			firebase_auth_domain = VALUES(firebase_auth_domain),
			firebase_project_id = VALUES(firebase_project_id),
			firebase_storage_bucket = VALUES(firebase_storage_bucket),
			firebase_messaging_sender_id = VALUES(firebase_messaging_sender_id),
			firebase_app_id = VALUES(firebase_app_id),
			updated_at = VALUES(updated_at)";
		
		$stmt = $vendor_db->prepare($sql);
		if (!$stmt)
		{
			log_message('error', 'Failed to prepare statement for vendor sync: ' . $vendor_db->error . '. SQL: ' . $sql);
			return FALSE;
		}
		
		// Bind parameters
		// SQL inserts 31 columns: 1 integer (id) + 30 strings
		// IMPORTANT: name is a string; do not bind as int (prevents "Varitty" -> 0 coercion)
		// 31 placeholders total: 1 integer + 30 strings
		$bind_types = 'i' . str_repeat('s', 30);
		$stmt->bind_param($bind_types,
			$vendor_data['id'],
			$vendor_data['name'],
			$vendor_data['domain'],
			$vendor_data['username'],
			$vendor_data['password'],
			$vendor_data['database_name'],
			$vendor_data['db_username'],
			$vendor_data['db_password'],
			$vendor_data['status'],
			$vendor_data['logo'],
			$vendor_data['favicon'],
			$vendor_data['site_title'],
			$vendor_data['meta_description'],
			$vendor_data['meta_keywords'],
			$vendor_data['sidebar_color'],
			$vendor_data['payment_gateway'],
			$vendor_data['razorpay_key_id'],
			$vendor_data['razorpay_key_secret'],
			$vendor_data['ccavenue_merchant_id'],
			$vendor_data['ccavenue_access_code'],
			$vendor_data['ccavenue_working_key'],
			$vendor_data['zepto_mail_api_key'],
			$vendor_data['zepto_mail_from_email'],
			$vendor_data['zepto_mail_from_name'],
			$vendor_data['firebase_api_key'],
			$vendor_data['firebase_auth_domain'],
			$vendor_data['firebase_project_id'],
			$vendor_data['firebase_storage_bucket'],
			$vendor_data['firebase_messaging_sender_id'],
			$vendor_data['firebase_app_id'],
			$vendor_data['updated_at']
		);
		
		
		$result = $stmt->execute();
	
		 
		if (!$result)
		{
			log_message('error', 'Failed to execute vendor sync statement: ' . $stmt->error . '. Vendor ID: ' . $vendor_id);
			$stmt->close();
			return FALSE;
		}
		
		$stmt->close();
		return TRUE;
	}
	
 
	
	public function getVendorDbConnection($database_name){
		if (empty($database_name)) {
			log_message('error', 'Vendor DB name is empty.');
			return FALSE;
		}

		// Prevent invalid DB names
		if (!preg_match('/^[a-zA-Z0-9_]+$/', $database_name)) {
			log_message('error', 'Invalid database name: ' . $database_name);
			return FALSE;
		}

		$db_config = [
			'dsn'      => '',
			'hostname' => $this->db->hostname,
			'username' => $this->db->username,
			'password' => $this->db->password,
			'database' => $database_name,
			'dbdriver' => 'mysqli',
			'dbprefix' => '',
			'pconnect' => FALSE,   // Important: prevent persistent conflicts
			'db_debug' => FALSE,   // Prevent system crash
			'cache_on' => FALSE,
			'char_set' => 'utf8mb4',
			'dbcollat' => 'utf8mb4_general_ci',
			'swap_pre' => '',
			'encrypt'  => FALSE,
			'compress' => FALSE,
			'stricton' => FALSE,
			'failover' => [],
			'save_queries' => TRUE
		];

		$client_db = $this->load->database($db_config, TRUE);

		if (!$client_db) {
			log_message('error', 'Failed to connect to vendor database: ' . $database_name);
			return FALSE;
		}

		return $client_db;
	}
	
	public function syncShippingProviders($vendor_id){	
		$this->load->model('Erp_client_model');
		$vendor = $this->Erp_client_model->getClientById($vendor_id);
	 

		if (!$vendor) {
			log_message('error', 'Vendor not found for shipping sync.');
			return false;
		}
		
		
	 
		/* ==========================================================
		 * CONNECT USING CI MULTI DATABASE
		 * ========================================================== */
		$client_db = $this->getVendorDbConnection($vendor['database_name']);

		if (!$client_db) {
			log_message('error', 'Client DB connection failed.');
			return false;
		}

		if (!$client_db->field_exists('shipping_providers', 'erp_clients')) {
			$client_db->query("
				ALTER TABLE `erp_clients`
				ADD `shipping_providers` VARCHAR(255) NULL AFTER `payment_gateway`
			");
		}

		$client_db->where('id', $vendor_id)
				  ->update('erp_clients', [
					  'shipping_providers' => $vendor['shipping_providers']
				  ]);

		/* ==========================================================
		 * 5️⃣ CREATE erp_shipping_providers TABLE IF NOT EXISTS
		 * ========================================================== */
		$client_db->query("
		CREATE TABLE IF NOT EXISTS `erp_shipping_providers` (
			`id` INT(11) NOT NULL AUTO_INCREMENT,
			`client_id` INT(11) NOT NULL,
			`provider` VARCHAR(50) NULL,
			`name` VARCHAR(255) NULL,
			`email` VARCHAR(255) NULL,
			`password` TEXT NULL,
			`company_id` VARCHAR(255) NULL COMMENT 'bigship_access_key velocity_accno',
			`channel_id` VARCHAR(100) NULL COMMENT 'velocity_secret_code',

			/* ================= PICKUP DETAILS ================= */
			`pickup_city` VARCHAR(100) NULL DEFAULT NULL,
			`pickup_state` VARCHAR(100) NULL DEFAULT NULL,
			`pickup_address` TEXT NULL DEFAULT NULL,
			`pickup_landmark` VARCHAR(500) NULL DEFAULT NULL,
			`pickup_pincode` VARCHAR(10) NULL DEFAULT NULL,
			`pickup_phoneno` VARCHAR(20) NULL DEFAULT NULL,
			`pickup_alt_phoneno` VARCHAR(20) NULL DEFAULT NULL,
			`pickup_name` VARCHAR(150) NULL DEFAULT NULL,
			`pickup_emailid` VARCHAR(150) NULL DEFAULT NULL,

			/* ================= TOKEN ================= */
			`token` TEXT NULL,
			`token_expiry` DATETIME NULL,

			`status` TINYINT(1) NOT NULL DEFAULT 0,
			`created_at` DATETIME NULL,
			`last_updated` DATETIME NULL,

			PRIMARY KEY (`id`),
			UNIQUE KEY `unique_provider` (`client_id`,`provider`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
	");
		

		/* ==========================================================
		 * 6️⃣ ENSURE REQUIRED COLUMNS EXIST (AUTO ALTER)
		 * ========================================================== */ 
		$required_columns = [
			'email' => "VARCHAR(255) NULL",
			'company_id' => "VARCHAR(255) NULL",
			'channel_id' => "VARCHAR(100) NULL",

			'pickup_city' => "VARCHAR(100) NULL",
			'pickup_state' => "VARCHAR(100) NULL",
			'pickup_address' => "TEXT NULL",
			'pickup_landmark' => "VARCHAR(500) NULL",
			'pickup_pincode' => "VARCHAR(10) NULL",
			'pickup_phoneno' => "VARCHAR(20) NULL",
			'pickup_alt_phoneno' => "VARCHAR(20) NULL",
			'pickup_name' => "VARCHAR(150) NULL",
			'pickup_emailid' => "VARCHAR(150) NULL",

			'token' => "TEXT NULL",
			'token_expiry' => "DATETIME NULL",
			'status' => "TINYINT(1) NOT NULL DEFAULT 0"
		];

		foreach ($required_columns as $column => $type) {
			if (!$client_db->field_exists($column, 'erp_shipping_providers')) {
				$client_db->query("ALTER TABLE `erp_shipping_providers` ADD `$column` $type");
			}
		}

		/* ==========================================================
		 * 7️⃣ FETCH MAIN DB SHIPPING RECORDS
		 * ========================================================== */

		$main_records = $this->db
			->where('client_id', $vendor_id)
			->get('erp_shipping_providers')
			->result_array();

		if (empty($main_records)) {
			return true;
		}

		foreach ($main_records as $record){
			$provider = $record['provider'];
			
			if (strtolower($provider) === 'velocity') { 
				if (!$client_db->table_exists('velocity_pincode')) {
					// Create table
					$client_db->query("
						CREATE TABLE `velocity_pincode` (
						  `id` int(11) NOT NULL AUTO_INCREMENT,
						  `pincode` varchar(10) DEFAULT NULL,
						  `area` varchar(60) DEFAULT NULL,
						  `state` varchar(60) DEFAULT NULL,
						  `parcel` varchar(10) DEFAULT NULL,
						  `ecommerce` varchar(10) DEFAULT NULL,
						  `cod` varchar(10) DEFAULT NULL,
						  `pickup` varchar(10) DEFAULT NULL,
						  `oda` varchar(10) DEFAULT NULL,
						  `air_ndd` varchar(30) DEFAULT NULL,
						  `surface_ndd` varchar(30) DEFAULT NULL,
						  `tat_hub` varchar(30) DEFAULT NULL,
						  PRIMARY KEY (`id`)
						) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
					");
					$pincode_data = $this->db->get('velocity_pincode')->result_array();
					if (!empty($pincode_data)) {
						foreach ($pincode_data as &$row) {
							unset($row['id']);
						}
						$chunks = array_chunk($pincode_data, 1000);
						foreach ($chunks as $chunk) {
							$client_db->insert_batch('velocity_pincode', $chunk);
						}
					}
				}
			} 

			$existing = $client_db
				->where('client_id', $vendor_id)
				->where('provider', $provider)
				->get('erp_shipping_providers')
				->row_array();

			unset($record['id']);

			if ($existing) {
				$client_db->where('id', $existing['id'])->update('erp_shipping_providers', $record);
			} else {
				$client_db->insert('erp_shipping_providers', $record);
			}
		}
		return true;
	}
	
	
}

