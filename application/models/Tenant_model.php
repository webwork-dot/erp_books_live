<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Tenant Model
 *
 * Handles database operations for tenant management
 *
 * @package		ERP
 * @subpackage	Models
 * @category	Models
 * @author		ERP Team
 */
class Tenant_model extends CI_Model
{
	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		parent::__construct();
		// Use master database for tenant operations
		$this->load->database('default', TRUE);
	}
	
	/**
	 * Get client by domain
	 *
	 * @param	string	$domain	Domain name
	 * @return	array|NULL	Client data or NULL if not found
	 */
	public function getClientByDomain($domain)
	{
		$this->db->where('domain', $domain);
		$this->db->where('status', 'active');
		$query = $this->db->get('erp_clients');
		
		if ($query->num_rows() > 0)
		{
			return $query->row_array();
		}
		
		return NULL;
	}
	
	/**
	 * Get client by ID
	 *
	 * @param	int	$client_id	Client ID
	 * @return	array|NULL	Client data or NULL if not found
	 */
	public function getClientById($client_id)
	{
		$this->db->where('id', $client_id);
		$this->db->where('status', 'active');
		$query = $this->db->get('erp_clients');
		
		if ($query->num_rows() > 0)
		{
			return $query->row_array();
		}
		
		return NULL;
	}
	
	/**
	 * Get client database name
	 *
	 * @param	int	$client_id	Client ID
	 * @return	string|NULL	Database name or NULL if not found
	 */
	public function getClientDatabase($client_id)
	{
		$this->db->select('database_name');
		$this->db->where('id', $client_id);
		$query = $this->db->get('erp_clients');
		
		if ($query->num_rows() > 0)
		{
			$row = $query->row();
			return $row->database_name;
		}
		
		return NULL;
	}
	
	/**
	 * Get client settings
	 *
	 * @param	int	$client_id	Client ID
	 * @return	array|NULL	Client settings or NULL if not found
	 */
	public function getClientSettings($client_id)
	{
		$this->db->where('client_id', $client_id);
		$query = $this->db->get('erp_client_settings');
		
		if ($query->num_rows() > 0)
		{
			$settings = $query->row_array();
			
			// Decode JSON fields
			if (!empty($settings['sms_credentials']))
			{
				$settings['sms_credentials'] = json_decode($settings['sms_credentials'], TRUE);
			}
			if (!empty($settings['email_smtp_config']))
			{
				$settings['email_smtp_config'] = json_decode($settings['email_smtp_config'], TRUE);
			}
			if (!empty($settings['whatsapp_config']))
			{
				$settings['whatsapp_config'] = json_decode($settings['whatsapp_config'], TRUE);
			}
			if (!empty($settings['firebase_config']))
			{
				$settings['firebase_config'] = json_decode($settings['firebase_config'], TRUE);
			}
			
			return $settings;
		}
		
		return NULL;
	}
	
	/**
	 * Check if feature is enabled for client
	 *
	 * @param	int	$client_id	Client ID
	 * @param	string	$feature_slug	Feature slug
	 * @return	bool	TRUE if enabled, FALSE otherwise
	 */
	public function isFeatureEnabled($client_id, $feature_slug)
	{
		$this->db->select('erp_client_features.is_enabled');
		$this->db->from('erp_client_features');
		$this->db->join('erp_features', 'erp_features.id = erp_client_features.feature_id', 'inner');
		$this->db->where('erp_client_features.client_id', $client_id);
		$this->db->where('erp_features.slug', $feature_slug);
		$this->db->where('erp_features.is_active', 1);
		$query = $this->db->get();
		
		if ($query->num_rows() > 0)
		{
			$row = $query->row();
			return (bool)$row->is_enabled;
		}
		
		return FALSE;
	}
	
	/**
	 * Create client database
	 *
	 * @param	string	$database_name	Database name
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function createClientDatabase($database_name)
	{
		// Get database configuration
		$config = $this->db->dbdriver;
		$hostname = $this->db->hostname;
		$username = $this->db->username;
		$password = $this->db->password;
		
		// Create database connection without selecting a database
		$connection = new mysqli($hostname, $username, $password);
		
		if ($connection->connect_error)
		{
			log_message('error', 'Failed to connect to MySQL: ' . $connection->connect_error);
			return FALSE;
		}
		
		// Create database
		$sql = "CREATE DATABASE IF NOT EXISTS `" . $connection->real_escape_string($database_name) . "` CHARACTER SET utf8 COLLATE utf8_general_ci";
		
		if ($connection->query($sql))
		{
			$connection->close();
			log_message('info', 'Created database: ' . $database_name);
			return TRUE;
		}
		else
		{
			log_message('error', 'Failed to create database: ' . $connection->error);
			$connection->close();
			return FALSE;
		}
	}
	
	/**
	 * Initialize client database with template
	 *
	 * @param	string	$database_name	Database name
	 * @param	string	$template_path	Path to SQL template file
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function initializeClientDatabase($database_name, $template_path = NULL)
	{
		$this->load->config('tenant');
		
		if (!$template_path)
		{
			$template_path = $this->config->item('database_template_path', 'tenant');
		}

		$template_path = $this->resolveDatabaseTemplatePath($template_path);
		
		if (!$template_path || !file_exists($template_path))
		{
			log_message('error', 'Database template file not found. Place vendor_schema.sql in database/bootstrap/ or erp_master.sql in the app root.');
			return FALSE;
		}

		log_message('info', 'Initializing vendor database ' . $database_name . ' from template: ' . $template_path);
		
		// Read SQL template
		$sql = file_get_contents($template_path);
		
		if (empty($sql))
		{
			log_message('error', 'Database template file is empty: ' . $template_path);
			return FALSE;
		}
		
		// Get database configuration
		$hostname = $this->db->hostname;
		$username = $this->db->username;
		$password = $this->db->password;
		
		// Create database connection
		$connection = new mysqli($hostname, $username, $password, $database_name);
		
		if ($connection->connect_error)
		{
			log_message('error', 'Failed to connect to database: ' . $connection->connect_error);
			return FALSE;
		}
		
		// Replace database name in SQL if needed (for erp_master template)
		// Remove CREATE DATABASE statements (database already exists)
		$sql = preg_replace('/CREATE DATABASE\s+IF\s+NOT\s+EXISTS\s+`[^`]+`[^;]*;/i', '', $sql);
		$sql = preg_replace('/CREATE DATABASE\s+`[^`]+`[^;]*;/i', '', $sql);
		// Replace USE statements
		$sql = preg_replace('/USE\s+`[^`]+`[^;]*;/i', 'USE `' . $database_name . '`;', $sql);
		// Replace database references in comments
		$sql = str_replace('-- Database: `erp_master`', '-- Database: `' . $database_name . '`', $sql);
		
		// Remove INSERT statements, but keep certain essential ones
		// Also remove triggers as they may reference master database tables
		// Location data (countries, states, cities) will be copied from master database separately
		// This ensures vendor databases start with essential data but are otherwise empty
		$lines = explode("\n", $sql);
		$filtered_lines = array();
		$in_insert = FALSE;
		$in_trigger = FALSE;
		$current_table = '';

		foreach ($lines as $line)
		{
			$trimmed_line = trim($line);

			// Skip DELIMITER statements - they cause issues with mysqli multi_query
			if (preg_match('/^DELIMITER\s+/i', $trimmed_line))
			{
				continue;
			}

			// Check if this is the start of a CREATE TRIGGER / FUNCTION / PROCEDURE / EVENT statement
			if (preg_match('/^\s*(?:\/\*!\d+\s+)?CREATE\s+(?:DEFINER\s*=\s*[^\s]+\s+)?(TRIGGER|FUNCTION|PROCEDURE|EVENT)\s+/i', $trimmed_line))
			{
				$in_trigger = TRUE;
				continue; // Skip routine/trigger definition lines (handled separately; DELIMITER ;; breaks multi_query)
			}

			// If we're inside a routine/trigger definition, skip until END statement
			if ($in_trigger)
			{
				if (preg_match('/^\s*END\s*(?:;;|;|\$\$|\*\/)/i', $trimmed_line))
				{
					$in_trigger = FALSE;
				}
				continue; // Skip all routine/trigger lines
			}

			// Check if this is the start of an INSERT statement
			if (preg_match('/^\s*INSERT\s+INTO\s+`?([^`\s]+)/i', $line, $matches))
			{
				$table_name = $matches[1];
				// Don't skip INSERT statements for essential tables like erp_user_roles
				// These tables need default values for the system to function
				if ($table_name === 'erp_user_roles') {
					$filtered_lines[] = $line; // Keep this INSERT
					continue;
				}
				$in_insert = TRUE;
				// Skip this line
				continue;
			}

			// If we're inside an INSERT statement that's not essential, skip until we hit a semicolon
			if ($in_insert)
			{
				// Check if this is the end of the INSERT statement (ends with ;)
				if (preg_match('/;\s*$/', trim($line)))
				{
					$in_insert = FALSE;
				}
				// Skip this line
				continue;
			}

			// Keep all other lines (CREATE TABLE, ALTER TABLE, etc.)
			$filtered_lines[] = $line;
		}

		$sql = implode("\n", $filtered_lines);
		
		// Execute SQL template
		$connection->multi_query($sql);
		
		// Clear any remaining results
		while ($connection->next_result())
		{
			if ($result = $connection->store_result())
			{
				$result->free();
			}
		}
		
		if ($connection->error)
		{
			log_message('error', 'Failed to initialize database: ' . $connection->error);
			$connection->close();
			return FALSE;
		}
		
		// Create feature tables
		if (!$this->createFeatureTables($connection))
		{
			log_message('error', 'Failed to create feature tables in database: ' . $database_name);
			$connection->close();
			return FALSE;
		}
		
		// Create feature enforcement (stored procedures, functions)
		if (!$this->createFeatureEnforcement($connection))
		{
			log_message('warning', 'Failed to create feature enforcement in database: ' . $database_name);
			// Don't fail initialization if enforcement fails
		}

		// Ensure vendor DB contains all required application tables from master schema.
		if (!$this->ensureRequiredSchemaFromMaster($connection, $database_name))
		{
			log_message('warning', 'Failed to fully sync required schema from master database for: ' . $database_name);
		}
		
		// Copy location data from master database (countries, states, cities)
		// This ensures all vendors have the same location reference data
		$this->copyLocationData($connection, $database_name);
		
		// Remove foreign key constraints that reference erp_clients (which doesn't exist in vendor databases)
		$this->removeVendorForeignKeyConstraints($connection);
		
		// Ensure essential tables have default data
		$this->ensureEssentialTableDefaults($connection);
		
		$connection->close();
		log_message('info', 'Initialized database: ' . $database_name);
		return TRUE;
	}

	/**
	 * Resolve the SQL dump used as the new-vendor schema starter.
	 *
	 * @param	string|null	$configured_path
	 * @return	string|null
	 */
	public function resolveDatabaseTemplatePath($configured_path = NULL)
	{
		$candidates = array();
		if (!empty($configured_path))
		{
			$candidates[] = $configured_path;
		}

		$candidates[] = APPPATH . '../database/bootstrap/vendor_schema.sql';
		$candidates[] = FCPATH . 'erp_master.sql';
		$candidates[] = APPPATH . '../erp_master.sql';
		$candidates[] = FCPATH . '../erp_master.sql';

		foreach ($candidates as $path)
		{
			if (!empty($path) && file_exists($path) && is_readable($path) && filesize($path) > 0)
			{
				return $path;
			}
		}

		return NULL;
	}

	/**
	 * Public entry: sync missing tables/columns from master into an existing vendor DB.
	 * Does not drop anything or overwrite data.
	 *
	 * @param	string	$database_name
	 * @return	bool
	 */
	public function syncVendorSchemaFromMaster($database_name)
	{
		$database_name = trim((string) $database_name);
		if ($database_name === '')
		{
			return FALSE;
		}

		$hostname = $this->db->hostname;
		$username = $this->db->username;
		$password = $this->db->password;

		$connection = @new mysqli($hostname, $username, $password, $database_name);
		if ($connection->connect_error)
		{
			log_message('error', 'syncVendorSchemaFromMaster: connect failed for ' . $database_name . ': ' . $connection->connect_error);
			return FALSE;
		}

		$ok = $this->ensureRequiredSchemaFromMaster($connection, $database_name);
		$connection->close();
		return $ok;
	}

	/**
	 * Bring live erp_master up to date from database/bootstrap/vendor_schema.sql (ADD-only).
	 * Loads the dump into a disposable temp DB, then copies missing tables/columns into erp_master.
	 * Never drops master tables or overwrites row data.
	 *
	 * @param	string|null	$template_path
	 * @return	bool
	 */
	public function syncMasterFromVendorSchema($template_path = NULL)
	{
		$this->load->config('tenant');
		if (!$template_path)
		{
			$template_path = $this->config->item('database_template_path', 'tenant');
		}
		$template_path = $this->resolveDatabaseTemplatePath($template_path);
		if (!$template_path)
		{
			log_message('error', 'syncMasterFromVendorSchema: vendor_schema.sql / erp_master.sql template not found.');
			return FALSE;
		}

		$sql = file_get_contents($template_path);
		if ($sql === FALSE || trim($sql) === '')
		{
			log_message('error', 'syncMasterFromVendorSchema: template is empty: ' . $template_path);
			return FALSE;
		}

		$hostname = $this->db->hostname;
		$username = $this->db->username;
		$password = $this->db->password;
		$master_db = $this->db->database ?: 'erp_master';
		$tmp_db = 'erp_tmp_vendor_schema';

		$server = @new mysqli($hostname, $username, $password);
		if ($server->connect_error)
		{
			log_message('error', 'syncMasterFromVendorSchema: server connect failed: ' . $server->connect_error);
			return FALSE;
		}

		$server->query('DROP DATABASE IF EXISTS `' . $server->real_escape_string($tmp_db) . '`');
		if (!$server->query(
			'CREATE DATABASE `' . $server->real_escape_string($tmp_db) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
		))
		{
			log_message('error', 'syncMasterFromVendorSchema: failed to create temp DB: ' . $server->error);
			$server->close();
			return FALSE;
		}
		$server->close();

		$tmp_conn = @new mysqli($hostname, $username, $password, $tmp_db);
		if ($tmp_conn->connect_error)
		{
			log_message('error', 'syncMasterFromVendorSchema: temp DB connect failed: ' . $tmp_conn->connect_error);
			return FALSE;
		}

		if (!$this->importStructureSqlDump($tmp_conn, $tmp_db, $sql))
		{
			$tmp_conn->close();
			$this->dropTemporarySchemaDatabase($hostname, $username, $password, $tmp_db);
			return FALSE;
		}

		$master_conn = @new mysqli($hostname, $username, $password, $master_db);
		if ($master_conn->connect_error)
		{
			log_message('error', 'syncMasterFromVendorSchema: master connect failed: ' . $master_conn->connect_error);
			$tmp_conn->close();
			$this->dropTemporarySchemaDatabase($hostname, $username, $password, $tmp_db);
			return FALSE;
		}

		// No exclusions: vendor_schema is the structure source of truth for shared app tables.
		$ok = $this->ensureRequiredSchemaFromSource($tmp_conn, $master_conn, $master_db, array());

		$master_conn->close();
		$tmp_conn->close();
		$this->dropTemporarySchemaDatabase($hostname, $username, $password, $tmp_db);

		if ($ok)
		{
			log_message('info', 'syncMasterFromVendorSchema: erp_master updated from ' . $template_path);
		}
		return $ok;
	}

	/**
	 * Import structure-only SQL into an existing database (CREATE/ALTER kept; INSERT/trigger stripped).
	 *
	 * @param	mysqli	$connection
	 * @param	string	$database_name
	 * @param	string	$sql
	 * @return	bool
	 */
	private function importStructureSqlDump($connection, $database_name, $sql)
	{
		$sql = preg_replace('/CREATE DATABASE\s+IF\s+NOT\s+EXISTS\s+`[^`]+`[^;]*;/i', '', $sql);
		$sql = preg_replace('/CREATE DATABASE\s+`[^`]+`[^;]*;/i', '', $sql);
		$sql = preg_replace('/USE\s+`[^`]+`[^;]*;/i', 'USE `' . $database_name . '`;', $sql);

		$lines = explode("\n", $sql);
		$filtered_lines = array();
		$in_insert = FALSE;
		$in_trigger = FALSE;

		foreach ($lines as $line)
		{
			$trimmed_line = trim($line);

			if (preg_match('/^DELIMITER\s+/i', $trimmed_line))
			{
				continue;
			}

			if (preg_match('/^\s*(?:\/\*!\d+\s+)?CREATE\s+(?:DEFINER\s*=\s*[^\s]+\s+)?(TRIGGER|FUNCTION|PROCEDURE|EVENT)\s+/i', $trimmed_line))
			{
				$in_trigger = TRUE;
				continue;
			}

			if ($in_trigger)
			{
				if (preg_match('/^\s*END\s*(?:;;|;|\$\$|\*\/)/i', $trimmed_line))
				{
					$in_trigger = FALSE;
				}
				continue;
			}

			if (preg_match('/^\s*INSERT\s+INTO\s+`?([^`\s]+)/i', $line, $matches))
			{
				// Structure sync never needs seed rows.
				$in_insert = TRUE;
				continue;
			}

			if ($in_insert)
			{
				if (preg_match('/;\s*$/', trim($line)))
				{
					$in_insert = FALSE;
				}
				continue;
			}

			$filtered_lines[] = $line;
		}

		$sql = implode("\n", $filtered_lines);
		$connection->multi_query($sql);
		while ($connection->next_result())
		{
			if ($result = $connection->store_result())
			{
				$result->free();
			}
		}

		if ($connection->error)
		{
			log_message('error', 'importStructureSqlDump failed for ' . $database_name . ': ' . $connection->error);
			return FALSE;
		}

		return TRUE;
	}

	/**
	 * Drop disposable schema temp database.
	 *
	 * @param	string	$hostname
	 * @param	string	$username
	 * @param	string	$password
	 * @param	string	$tmp_db
	 * @return	void
	 */
	private function dropTemporarySchemaDatabase($hostname, $username, $password, $tmp_db)
	{
		$server = @new mysqli($hostname, $username, $password);
		if (!$server->connect_error)
		{
			$server->query('DROP DATABASE IF EXISTS `' . $server->real_escape_string($tmp_db) . '`');
			$server->close();
		}
	}

	/**
	 * Ensure vendor DB has all required base tables (and missing columns) from master schema.
	 *
	 * @param mysqli $connection
	 * @param string $database_name
	 * @return bool
	 */
	private function ensureRequiredSchemaFromMaster($connection, $database_name)
	{
		$master_connection = $this->getMasterMysqliConnection();
		if (!$master_connection)
		{
			return FALSE;
		}

		$excluded_tables = array(
			'erp_clients',
			'erp_client_settings',
			'erp_client_features',
			'erp_client_feature_subcategories'
		);

		$ok = $this->ensureRequiredSchemaFromSource(
			$master_connection,
			$connection,
			$database_name,
			$excluded_tables
		);

		$master_connection->close();
		if ($ok)
		{
			$this->ensureCatalogDeletedAtColumns($connection);
			log_message('info', 'Completed required schema sync for vendor database ' . $database_name . '.');
		}
		return $ok;
	}

	/**
	 * ADD-only structure sync: missing tables/columns/enums from source DB into target DB.
	 *
	 * @param	mysqli	$source_connection
	 * @param	mysqli	$target_connection
	 * @param	string	$target_database_name
	 * @param	array	$excluded_tables
	 * @return	bool
	 */
	private function ensureRequiredSchemaFromSource($source_connection, $target_connection, $target_database_name, $excluded_tables = array())
	{
		$table_result = $source_connection->query('SHOW TABLES');
		if (!$table_result)
		{
			log_message('error', 'Failed to read source table list: ' . $source_connection->error);
			return FALSE;
		}

		while ($row = $table_result->fetch_array(MYSQLI_NUM))
		{
			if (!isset($row[0]))
			{
				continue;
			}

			$table = (string) $row[0];
			if (in_array($table, $excluded_tables, TRUE))
			{
				continue;
			}

			$this->ensureTableExistsFromMaster($source_connection, $target_connection, $table, $target_database_name, $excluded_tables);
			$this->ensureMissingColumnsFromMaster($source_connection, $target_connection, $table);
			$this->ensureEnumColumnsMatchMaster($source_connection, $target_connection, $table);
		}

		return TRUE;
	}

	/**
	 * Add columns that exist on master table but are missing on the vendor table.
	 *
	 * @param mysqli $master_connection
	 * @param mysqli $vendor_connection
	 * @param string $table
	 * @return void
	 */
	private function ensureMissingColumnsFromMaster($master_connection, $vendor_connection, $table)
	{
		$safe_table = $vendor_connection->real_escape_string($table);
		$vendor_check = $vendor_connection->query("SHOW TABLES LIKE '{$safe_table}'");
		if (!$vendor_check || $vendor_check->num_rows === 0)
		{
			return;
		}

		$master_cols = $master_connection->query("SHOW COLUMNS FROM `{$safe_table}`");
		if (!$master_cols)
		{
			return;
		}

		$vendor_cols = $vendor_connection->query("SHOW COLUMNS FROM `{$safe_table}`");
		if (!$vendor_cols)
		{
			return;
		}

		$existing = array();
		while ($col = $vendor_cols->fetch_assoc())
		{
			$existing[strtolower($col['Field'])] = TRUE;
		}

		while ($col = $master_cols->fetch_assoc())
		{
			$field = $col['Field'];
			if (isset($existing[strtolower($field)]))
			{
				continue;
			}

			$null_sql = (strtoupper($col['Null']) === 'YES') ? 'NULL' : 'NOT NULL';
			$default_sql = $this->buildColumnDefaultSql($col);
			$extra = trim((string) $col['Extra']);
			// Avoid re-applying AUTO_INCREMENT on ADD COLUMN for safety.
			if (stripos($extra, 'auto_increment') !== FALSE)
			{
				continue;
			}
			$extra_sql = $extra !== '' ? ' ' . $extra : '';

			$sql = "ALTER TABLE `{$safe_table}` ADD COLUMN `{$field}` {$col['Type']} {$null_sql}{$default_sql}{$extra_sql}";
			if (!$vendor_connection->query($sql))
			{
				log_message('warning', 'Failed to add missing column ' . $table . '.' . $field . ': ' . $vendor_connection->error);
			}
			else
			{
				log_message('info', 'Added missing column ' . $table . '.' . $field . ' from master schema.');
			}
		}
	}

	/**
	 * Expand ENUM columns on vendor to match master when master has more values.
	 *
	 * @param mysqli $master_connection
	 * @param mysqli $vendor_connection
	 * @param string $table
	 * @return void
	 */
	private function ensureEnumColumnsMatchMaster($master_connection, $vendor_connection, $table)
	{
		$safe_table = $vendor_connection->real_escape_string($table);
		$vendor_check = $vendor_connection->query("SHOW TABLES LIKE '{$safe_table}'");
		if (!$vendor_check || $vendor_check->num_rows === 0)
		{
			return;
		}

		$master_cols = $master_connection->query("SHOW COLUMNS FROM `{$safe_table}`");
		$vendor_cols = $vendor_connection->query("SHOW COLUMNS FROM `{$safe_table}`");
		if (!$master_cols || !$vendor_cols)
		{
			return;
		}

		$vendor_by_field = array();
		while ($col = $vendor_cols->fetch_assoc())
		{
			$vendor_by_field[strtolower($col['Field'])] = $col;
		}

		while ($master_col = $master_cols->fetch_assoc())
		{
			$field_key = strtolower($master_col['Field']);
			if (!isset($vendor_by_field[$field_key]))
			{
				continue;
			}

			$master_type = (string) $master_col['Type'];
			$vendor_type = (string) $vendor_by_field[$field_key]['Type'];
			if (stripos($master_type, 'enum(') !== 0 || strcasecmp($master_type, $vendor_type) === 0)
			{
				continue;
			}

			// Only widen when master enum contains every existing vendor value.
			if (!$this->enumTypeIsSuperset($master_type, $vendor_type))
			{
				continue;
			}

			$null_sql = (strtoupper($master_col['Null']) === 'YES') ? 'NULL' : 'NOT NULL';
			$default_sql = $this->buildColumnDefaultSql($master_col);
			$field = $master_col['Field'];
			$sql = "ALTER TABLE `{$safe_table}` MODIFY COLUMN `{$field}` {$master_type} {$null_sql}{$default_sql}";
			if (!$vendor_connection->query($sql))
			{
				log_message('warning', 'Failed to widen enum ' . $table . '.' . $field . ': ' . $vendor_connection->error);
			}
			else
			{
				log_message('info', 'Widened enum ' . $table . '.' . $field . ' to match master.');
			}
		}
	}

	/**
	 * @param string $master_type
	 * @param string $vendor_type
	 * @return bool
	 */
	private function enumTypeIsSuperset($master_type, $vendor_type)
	{
		$master_vals = $this->parseEnumValues($master_type);
		$vendor_vals = $this->parseEnumValues($vendor_type);
		if (empty($master_vals) || empty($vendor_vals))
		{
			return FALSE;
		}

		foreach ($vendor_vals as $val)
		{
			if (!in_array($val, $master_vals, TRUE))
			{
				return FALSE;
			}
		}

		return count($master_vals) > count($vendor_vals);
	}

	/**
	 * @param string $type
	 * @return array
	 */
	private function parseEnumValues($type)
	{
		if (!preg_match('/^enum\((.*)\)$/i', trim($type), $m))
		{
			return array();
		}

		preg_match_all("/'((?:\\\\'|[^'])*)'/", $m[1], $matches);
		return isset($matches[1]) ? $matches[1] : array();
	}

	/**
	 * Build DEFAULT clause for ADD/MODIFY COLUMN from SHOW COLUMNS row.
	 *
	 * @param array $col
	 * @return string
	 */
	private function buildColumnDefaultSql($col)
	{
		if ($col['Default'] === NULL)
		{
			return (strtoupper($col['Null']) === 'YES') ? ' DEFAULT NULL' : '';
		}

		$default = (string) $col['Default'];
		$upper = strtoupper($default);
		if ($upper === 'NULL' || $upper === 'CURRENT_TIMESTAMP' || $upper === 'CURRENT_TIMESTAMP()')
		{
			return ' DEFAULT ' . $default;
		}

		$type = isset($col['Type']) ? strtolower((string) $col['Type']) : '';
		if (preg_match('/^(tinyint|smallint|mediumint|int|bigint|decimal|float|double|bit|year)/', $type))
		{
			return ' DEFAULT ' . $default;
		}

		return " DEFAULT '" . addslashes($default) . "'";
	}
	
	/**
	 * Remove foreign key constraints that reference erp_clients table
	 * These constraints cause errors because erp_clients only exists in master database
	 *
	 * @param	mysqli	$connection	Database connection
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function removeVendorForeignKeyConstraints($connection)
	{
		// List of foreign key constraints to remove (constraint_name => table_name)
		$foreign_keys_to_remove = array(
			'fk_bookset_packages_vendor' => 'erp_bookset_packages',
			'fk_notebooks_vendor' => 'erp_notebooks',
			'fk_schools_vendor' => 'erp_schools',
			'fk_boards_vendor' => 'erp_school_boards',
			'fk_school_branches_vendor' => 'erp_school_branches',
			'fk_size_charts_vendor' => 'erp_size_charts',
			'fk_master_size_charts_vendor' => 'erp_master_size_charts',
			'fk_stationery_vendor' => 'erp_stationery',
			'fk_stationery_brands_vendor' => 'erp_stationery_brands',
			'fk_stationery_categories_vendor' => 'erp_stationery_categories',
			'fk_stationery_colours_vendor' => 'erp_stationery_colours',
			'fk_textbooks_vendor' => 'erp_textbooks',
			'fk_textbook_ages_vendor' => 'erp_textbook_ages',
			'fk_textbook_grades_vendor' => 'erp_textbook_grades',
			'fk_textbook_publishers_vendor' => 'erp_textbook_publishers',
			'fk_textbook_subjects_vendor' => 'erp_textbook_subjects',
			'fk_textbook_types_vendor' => 'erp_textbook_types',
			'fk_uniforms_vendor' => 'erp_uniforms'
		);
		
		$success = TRUE;
		
		foreach ($foreign_keys_to_remove as $constraint_name => $table_name)
		{
			// Check if table exists
			$table_check = $connection->query("SHOW TABLES LIKE '" . $connection->real_escape_string($table_name) . "'");
			if (!$table_check || $table_check->num_rows == 0)
			{
				continue; // Table doesn't exist, skip
			}
			
			// Check if constraint exists
			$constraint_check = $connection->query("
				SELECT CONSTRAINT_NAME 
				FROM information_schema.KEY_COLUMN_USAGE 
				WHERE TABLE_SCHEMA = DATABASE() 
				AND TABLE_NAME = '" . $connection->real_escape_string($table_name) . "' 
				AND CONSTRAINT_NAME = '" . $connection->real_escape_string($constraint_name) . "'
			");
			
			if ($constraint_check && $constraint_check->num_rows > 0)
			{
				// Remove the foreign key constraint
				$sql = "ALTER TABLE `" . $connection->real_escape_string($table_name) . "` 
						DROP FOREIGN KEY `" . $connection->real_escape_string($constraint_name) . "`";
				
				if (!$connection->query($sql))
				{
					log_message('warning', 'Failed to remove foreign key constraint ' . $constraint_name . ' from ' . $table_name . ': ' . $connection->error);
					$success = FALSE;
				}
				else
				{
					log_message('debug', 'Removed foreign key constraint ' . $constraint_name . ' from ' . $table_name);
				}
			}
		}
		
		return $success;
	}
	
	/**
	 * Fix foreign key constraints for existing vendor database
	 * Removes foreign keys that reference erp_clients (which doesn't exist in vendor databases)
	 *
	 * @param	string	$database_name	Vendor database name
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function fixVendorDatabaseConstraints($database_name)
	{
		$hostname = $this->db->hostname;
		$username = $this->db->username;
		$password = $this->db->password;
		
		$connection = new mysqli($hostname, $username, $password, $database_name);
		
		if ($connection->connect_error)
		{
			log_message('error', 'Failed to connect to vendor database: ' . $connection->connect_error);
			return FALSE;
		}
		
		$result = $this->removeVendorForeignKeyConstraints($connection);
		$connection->close();
		
		return $result;
	}
	
	/**
	 * Create feature tables in vendor database
	 *
	 * @param	mysqli	$connection	Database connection
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function createFeatureTables($connection)
	{
		$this->load->config('tenant');
		$feature_tables_path = $this->config->item('feature_tables_path', 'tenant');
		
		// If path is empty, use default
		if (empty($feature_tables_path))
		{
			$feature_tables_path = APPPATH . '../database/bootstrap/feature_tables.sql';
			log_message('info', 'Feature tables path was empty, using default: ' . $feature_tables_path);
		}
		
		if (!file_exists($feature_tables_path))
		{
			log_message('error', 'Feature tables SQL file not found: ' . $feature_tables_path);
			return FALSE;
		}
		
		$sql = file_get_contents($feature_tables_path);
		
		if (empty($sql))
		{
			log_message('error', 'Feature tables SQL file is empty: ' . $feature_tables_path);
			return FALSE;
		}
		
		// Execute feature tables SQL
		$connection->multi_query($sql);
		
		// Clear any remaining results
		while ($connection->next_result())
		{
			if ($result = $connection->store_result())
			{
				$result->free();
			}
		}
		
		if ($connection->error)
		{
			log_message('error', 'Failed to create feature tables: ' . $connection->error);
			return FALSE;
		}
		
		log_message('info', 'Created feature tables in vendor database');
		
		// Ensure new columns exist (for existing databases)
		$this->ensureVendorFeaturesColumns($connection);
		
		return TRUE;
	}
	
	/**
 	 * Ensure vendor_features table has required columns (image, updated_at, has_variations, has_size, has_colour)
	 * This handles existing databases that were created before these columns were added
	 *
	 * @param	mysqli	$connection	Database connection
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function ensureVendorFeaturesColumns($connection)
	{
		// Check if image column exists
		$check_image = $connection->query("SHOW COLUMNS FROM vendor_features LIKE 'image'");
		if (!$check_image || $check_image->num_rows == 0)
		{
			$connection->query("ALTER TABLE vendor_features ADD COLUMN `image` VARCHAR(255) NULL DEFAULT NULL AFTER `feature_name`");
			log_message('info', 'Added image column to vendor_features table');
		}
		
		// Check if updated_at column exists
		$check_updated = $connection->query("SHOW COLUMNS FROM vendor_features LIKE 'updated_at'");
		if (!$check_updated || $check_updated->num_rows == 0)
		{
			$connection->query("ALTER TABLE vendor_features ADD COLUMN `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER `synced_at`");
			log_message('info', 'Added updated_at column to vendor_features table');
		}
		
		// Check if has_variations column exists
		$check_variations = $connection->query("SHOW COLUMNS FROM vendor_features LIKE 'has_variations'");
		if (!$check_variations || $check_variations->num_rows == 0)
		{
			$connection->query("ALTER TABLE vendor_features ADD COLUMN `has_variations` TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_enabled`");
			log_message('info', 'Added has_variations column to vendor_features table');
		}
		
		// Check if has_size column exists
		$check_size = $connection->query("SHOW COLUMNS FROM vendor_features LIKE 'has_size'");
		if (!$check_size || $check_size->num_rows == 0)
		{
			$connection->query("ALTER TABLE vendor_features ADD COLUMN `has_size` TINYINT(1) NOT NULL DEFAULT 0 AFTER `has_variations`");
			log_message('info', 'Added has_size column to vendor_features table');
		}
		
		// Check if has_colour column exists
		$check_colour = $connection->query("SHOW COLUMNS FROM vendor_features LIKE 'has_colour'");
		if (!$check_colour || $check_colour->num_rows == 0)
		{
			$connection->query("ALTER TABLE vendor_features ADD COLUMN `has_colour` TINYINT(1) NOT NULL DEFAULT 0 AFTER `has_size`");
			log_message('info', 'Added has_colour column to vendor_features table');
		}
		
		// Check if idx_image index exists
		$check_index = $connection->query("SHOW INDEX FROM vendor_features WHERE Key_name = 'idx_image'");
		if (!$check_index || $check_index->num_rows == 0)
		{
			$connection->query("ALTER TABLE vendor_features ADD INDEX `idx_image` (`image`)");
			log_message('info', 'Added idx_image index to vendor_features table');
		}
		
		if ($connection->error)
		{
			log_message('error', 'Failed to ensure vendor_features columns: ' . $connection->error);
			return FALSE;
		}
		
		return TRUE;
	}
	
	/**
	 * Create feature enforcement (stored procedures, functions)
	 *
	 * @param	mysqli	$connection	Database connection
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function createFeatureEnforcement($connection)
	{
		$this->load->config('tenant');
		$feature_enforcement_path = $this->config->item('feature_enforcement_path', 'tenant');
		
		// If path is empty, use default
		if (empty($feature_enforcement_path))
		{
			$feature_enforcement_path = APPPATH . '../database/bootstrap/feature_enforcement.sql';
			log_message('info', 'Feature enforcement path was empty, using default: ' . $feature_enforcement_path);
		}
		
		if (!file_exists($feature_enforcement_path))
		{
			log_message('warning', 'Feature enforcement SQL file not found: ' . $feature_enforcement_path);
			return FALSE;
		}
		
		$sql = file_get_contents($feature_enforcement_path);
		
		if (empty($sql))
		{
			log_message('warning', 'Feature enforcement SQL file is empty: ' . $feature_enforcement_path);
			return FALSE;
		}
		
		// Remove DELIMITER statements (not supported by mysqli)
		// DELIMITER is a MySQL client command, not a SQL statement
		$sql = preg_replace('/DELIMITER\s+\$\$[\r\n]+/i', '', $sql);
		$sql = preg_replace('/DELIMITER\s+;[\r\n]+/i', '', $sql);
		
		// Split SQL by $$ delimiter (stored procedures use $$ as delimiter)
		// Execute each statement separately
		$statements = preg_split('/\$\$/s', $sql);
		
		foreach ($statements as $statement)
		{
			$statement = trim($statement);
			if (empty($statement))
			{
				continue;
			}
			
			// Add semicolon if not present
			if (substr(rtrim($statement), -1) !== ';')
			{
				$statement .= ';';
			}
			
			// Execute each statement
			if (!$connection->query($statement))
			{
				log_message('warning', 'Failed to execute feature enforcement statement: ' . $connection->error . ' | Statement: ' . substr($statement, 0, 100));
				// Continue with next statement even if one fails
			}
		}
		
		// Clear any remaining results
		while ($connection->next_result())
		{
			if ($result = $connection->store_result())
			{
				$result->free();
			}
		}
		
		if ($connection->error)
		{
			log_message('warning', 'Failed to create feature enforcement: ' . $connection->error);
			return FALSE;
		}
		
		log_message('info', 'Created feature enforcement in vendor database');
		return TRUE;
	}
	
	/**
	 * Copy location data (countries, states, cities) from master database
	 *
	 * @param	mysqli	$connection		Database connection to vendor database
	 * @param	string	$database_name	Vendor database name
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	private function copyLocationData($connection, $database_name)
	{
		// Get master database name from database config
		// Tenant_model uses master database connection, so get it from config directly
		$this->load->database('default', TRUE);
		$master_db = $this->db->database;
		
		// Default to 'erp_master' if still empty
		if (empty($master_db))
		{
			$master_db = 'erp_master';
			log_message('info', 'Master database name was empty, using default: ' . $master_db);
		}
		
		log_message('info', 'Copying location data from master database: ' . $master_db . ' to vendor database: ' . $database_name);
		
		// Get database connection details from the default database config
		$hostname = $this->db->hostname;
		$username = $this->db->username;
		$password = $this->db->password;
		
		// Connect to master database
		$master_connection = @new mysqli($hostname, $username, $password, $master_db);
		
		if ($master_connection->connect_error)
		{
			log_message('error', 'Failed to connect to master database for copying location data. Master DB: ' . $master_db . ', Error: ' . $master_connection->connect_error);
			return FALSE;
		}
		
		log_message('info', 'Successfully connected to master database: ' . $master_db);
		
		// Copy tables in order to respect foreign key constraints
		// countries -> states -> cities (cities references states, states references countries)
		$location_tables = array('countries', 'states', 'cities');
		$success_count = 0;
		
		// Disable foreign key checks for the entire copy operation
		// This allows us to delete/truncate tables with foreign key constraints
		$connection->query("SET FOREIGN_KEY_CHECKS = 0");
		
		foreach ($location_tables as $table)
		{
			// Check if table exists in master database
			$check_result = $master_connection->query("SHOW TABLES LIKE '" . $master_connection->real_escape_string($table) . "'");
			if (!$check_result || $check_result->num_rows == 0)
			{
				log_message('warning', 'Table ' . $table . ' does not exist in master database (' . $master_db . '), skipping.');
				continue;
			}
			
			log_message('info', 'Found table ' . $table . ' in master database, copying data...');

			// Ensure required tables exist in vendor DB using master schema.
			if (!$this->ensureTableExistsFromMaster($master_connection, $connection, $table, $database_name))
			{
				log_message('warning', 'Unable to ensure table ' . $table . ' exists in vendor database (' . $database_name . '), skipping location data copy for this table.');
				continue;
			}
			
			// Get all data from master database
			$result = $master_connection->query("SELECT * FROM `" . $master_connection->real_escape_string($table) . "`");
			
			if ($master_connection->error)
			{
				log_message('error', 'Error querying master database table ' . $table . ': ' . $master_connection->error);
				continue;
			}
			
			if ($result && $result->num_rows > 0)
			{
				// Clear existing data in vendor database (in case it was partially inserted)
				// Use DELETE instead of TRUNCATE because TRUNCATE doesn't work with foreign key constraints
				// Foreign key checks are already disabled at the start of the loop
				try
				{
					$connection->query("DELETE FROM `" . $connection->real_escape_string($table) . "`");
				}
				catch (Exception $e)
				{
					log_message('warning', 'Failed to clear table ' . $table . ' in vendor database (' . $database_name . '): ' . $e->getMessage());
					continue;
				}
				
				// Get column names
				$columns = array();
				$fields = $result->fetch_fields();
				foreach ($fields as $field)
				{
					$columns[] = "`" . $field->name . "`";
				}
				$column_list = implode(', ', $columns);
				
				// Reset result pointer
				$result->data_seek(0);
				
				// Insert data in batches
				$batch_size = 1000;
				$batch = array();
				$inserted = 0;
				
				while ($row = $result->fetch_assoc())
				{
					$values = array();
					foreach ($row as $value)
					{
						if ($value === NULL)
						{
							$values[] = 'NULL';
						}
						else
						{
							$values[] = "'" . $connection->real_escape_string($value) . "'";
						}
					}
					$batch[] = '(' . implode(', ', $values) . ')';
					
					if (count($batch) >= $batch_size)
					{
						$sql = "INSERT INTO `" . $connection->real_escape_string($table) . "` (" . $column_list . ") VALUES " . implode(', ', $batch);
						if ($connection->query($sql))
						{
							$inserted += count($batch);
						}
						else
						{
							log_message('warning', 'Failed to insert batch into ' . $table . ': ' . $connection->error);
						}
						$batch = array();
					}
				}
				
				// Insert remaining rows
				if (!empty($batch))
				{
					$sql = "INSERT INTO `" . $connection->real_escape_string($table) . "` (" . $column_list . ") VALUES " . implode(', ', $batch);
					if ($connection->query($sql))
					{
						$inserted += count($batch);
					}
					else
					{
						log_message('warning', 'Failed to insert final batch into ' . $table . ': ' . $connection->error);
					}
				}
				
				if ($inserted > 0)
				{
					log_message('info', 'Copied ' . $inserted . ' rows from ' . $table . ' to vendor database (' . $database_name . ')');
					$success_count++;
				}
				else
				{
					log_message('warning', 'No rows were inserted into ' . $table . ' table in vendor database (' . $database_name . ')');
				}
			}
			else
			{
				$row_count = $result ? $result->num_rows : 0;
				log_message('warning', 'No data found in master database table: ' . $table . ' (master DB: ' . $master_db . ', rows: ' . $row_count . ')');
			}
		}
		
		// Re-enable foreign key checks after all operations
		$connection->query("SET FOREIGN_KEY_CHECKS = 1");
		
		$master_connection->close();
		
		if ($success_count > 0)
		{
			log_message('info', 'Successfully copied location data from master database (' . $success_count . ' tables)');
			return TRUE;
		}
		else
		{
			log_message('warning', 'No location data was copied from master database');
			return FALSE;
		}
	}

	/**
	 * Ensure a vendor table exists by cloning schema from master DB if needed.
	 *
	 * @param mysqli $master_connection
	 * @param mysqli $vendor_connection
	 * @param string $table
	 * @param string $database_name
	 * @return bool
	 */
	private function ensureTableExistsFromMaster($master_connection, $vendor_connection, $table, $database_name, $excluded_reference_tables = array())
	{
		$vendor_table_check = $vendor_connection->query("SHOW TABLES LIKE '" . $vendor_connection->real_escape_string($table) . "'");
		if ($vendor_table_check && $vendor_table_check->num_rows > 0)
		{
			return TRUE;
		}

		$create_result = $master_connection->query("SHOW CREATE TABLE `" . $master_connection->real_escape_string($table) . "`");
		if (!$create_result || $create_result->num_rows == 0)
		{
			log_message('error', 'Failed to read schema for table ' . $table . ' from master database.');
			return FALSE;
		}

		$row = $create_result->fetch_assoc();
		$create_sql = isset($row['Create Table']) ? $row['Create Table'] : '';
		if ($create_sql === '')
		{
			log_message('error', 'Empty CREATE TABLE SQL for master table ' . $table . '.');
			return FALSE;
		}

		$create_sql = $this->stripExcludedForeignKeysFromCreateSql($create_sql, $excluded_reference_tables);

		if (!$vendor_connection->query($create_sql))
		{
			log_message('error', 'Failed to create missing table ' . $table . ' in vendor database (' . $database_name . '): ' . $vendor_connection->error);
			return FALSE;
		}

		log_message('info', 'Created missing table ' . $table . ' in vendor database (' . $database_name . ') from master schema.');
		return TRUE;
	}

	/**
	 * Remove FK constraints that reference excluded/master-only tables.
	 *
	 * @param string $create_sql
	 * @param array $excluded_reference_tables
	 * @return string
	 */
	private function stripExcludedForeignKeysFromCreateSql($create_sql, $excluded_reference_tables)
	{
		if (empty($excluded_reference_tables))
		{
			return $create_sql;
		}

		$lines = explode("\n", $create_sql);
		$filtered = array();

		foreach ($lines as $line)
		{
			$should_skip = FALSE;
			foreach ($excluded_reference_tables as $excluded_table)
			{
				$pattern = '/REFERENCES\s+`?' . preg_quote($excluded_table, '/') . '`?\s*\(/i';
				if (preg_match($pattern, $line))
				{
					$should_skip = TRUE;
					break;
				}
			}

			if (!$should_skip)
			{
				$filtered[] = $line;
			}
		}

		$sanitized_sql = implode("\n", $filtered);
		$sanitized_sql = preg_replace("/,\s*\n\)/", "\n)", $sanitized_sql);
		$sanitized_sql = preg_replace("/,\s*\)/", ")", $sanitized_sql);

		return $sanitized_sql;
	}

	/**
	 * Open a mysqli connection to the master database.
	 *
	 * @return mysqli|false
	 */
	private function getMasterMysqliConnection()
	{
		$this->load->database('default', TRUE);
		$master_db = $this->db->database;
		$hostname = $this->db->hostname;
		$username = $this->db->username;
		$password = $this->db->password;

		if (empty($master_db))
		{
			$master_db = 'erp_master';
		}

		$master_connection = @new mysqli($hostname, $username, $password, $master_db);
		if ($master_connection->connect_error)
		{
			log_message('error', 'Failed to connect to master database for schema sync. Master DB: ' . $master_db . ', Error: ' . $master_connection->connect_error);
			return FALSE;
		}

		return $master_connection;
	}
	
	/**
	 * Ensure essential tables have default data
	 *
	 * @param	mysqli	$connection	Database connection
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function ensureEssentialTableDefaults($connection)
	{
		// Check if erp_user_roles table exists
		$table_check = $connection->query("SHOW TABLES LIKE 'erp_user_roles'");
		if (!$table_check || $table_check->num_rows == 0) {
			// Create the erp_user_roles table if it doesn't exist
			$create_table_sql = "
			CREATE TABLE `erp_user_roles` (
			  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
			  `name` varchar(100) NOT NULL COMMENT 'Role name',
			  `description` text DEFAULT NULL COMMENT 'Role description',
			  `permissions` text DEFAULT NULL COMMENT 'Permissions (JSON)',
			  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
			  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			  PRIMARY KEY (`id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Vendor role definitions';";

			if (!$connection->query($create_table_sql)) {
				log_message('error', 'Failed to create erp_user_roles table: ' . $connection->error);
				return FALSE;
			}
			log_message('info', 'Created erp_user_roles table');
		}

		// Check if the table has any data
		$count_result = $connection->query("SELECT COUNT(*) as count FROM erp_user_roles");
		if ($count_result) {
			$row = $count_result->fetch_assoc();
			if ($row['count'] == 0) {
				// Insert default vendor role
				$default_role_sql = "INSERT INTO `erp_user_roles` (`name`, `description`, `permissions`, `created_at`, `updated_at`) 
								VALUES ('Vendor Admin', 'Default vendor administrator role', '{}', NOW(), NOW());";
				
				if (!$connection->query($default_role_sql)) {
					log_message('error', 'Failed to insert default role into erp_user_roles: ' . $connection->error);
					return FALSE;
				}
				log_message('info', 'Inserted default role into erp_user_roles table');
			}
		}

		// Create banners table if it doesn't exist
		if (!$this->createBannersTable($connection)) {
			log_message('error', 'Failed to create banners table');
			return FALSE;
		}

		return TRUE;
	}
	
	/**
	 * Create banners table if it doesn't exist
	 *
	 * @param	mysqli	$connection	Database connection
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function createBannersTable($connection)
	{
		// Check if banners table exists
		$table_check = $connection->query("SHOW TABLES LIKE 'banners'");
		if (!$table_check || $table_check->num_rows == 0) {
			// Create the banners table if it doesn't exist
			$create_table_sql = "
			CREATE TABLE `banners` (
			  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
			  `vendor_id` INT(11) UNSIGNED NOT NULL,
			  `banner_image` VARCHAR(500) NOT NULL,
			  `alt_text` VARCHAR(255) DEFAULT NULL,
			  `caption` VARCHAR(500) DEFAULT NULL,
			  `is_active` TINYINT(1) DEFAULT 1,
			  `sort_order` INT(11) DEFAULT 0,
			  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
			  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			  PRIMARY KEY (`id`),
			  INDEX `idx_vendor_id` (`vendor_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
			
			if (!$connection->query($create_table_sql)) {
				log_message('error', 'Failed to create banners table: ' . $connection->error);
				return FALSE;
			}
			log_message('info', 'Created banners table');
		}
		
		return TRUE;
	}

	/**
	 * Ensure stock management tables exist in a vendor database.
	 *
	 * @param	string	$database_name	Vendor database name
	 * @return	bool
	 */
	public function ensureStockManagementTablesForDatabase($database_name, $vendor_id = 0)
	{
		$hostname = $this->db->hostname;
		$username = $this->db->username;
		$password = $this->db->password;

		$connection = new mysqli($hostname, $username, $password, $database_name);
		if ($connection->connect_error)
		{
			log_message('error', 'Failed to connect vendor DB for stock tables: ' . $connection->connect_error);
			return FALSE;
		}

		$result = $this->ensureStockManagementTables($connection, (int)$vendor_id);
		$connection->close();
		return $result;
	}

	/**
	 * Create stock management tables inside an open vendor DB connection.
	 *
	 * @param	mysqli	$connection
	 * @return	bool
	 */
	public function ensureStockManagementTables($connection, $vendor_id = 0)
	{
		$queries = array(
			"CREATE TABLE IF NOT EXISTS `inventory_locations` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`location_type` VARCHAR(40) NOT NULL,
				`location_ref_id` INT UNSIGNED DEFAULT NULL,
				`school_id` INT UNSIGNED DEFAULT NULL,
				`branch_id` INT UNSIGNED DEFAULT NULL,
				`name` VARCHAR(160) NOT NULL,
				`is_active` TINYINT(1) NOT NULL DEFAULT 1,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_location` (`location_type`,`location_ref_id`,`school_id`,`branch_id`),
				KEY `idx_location_type` (`location_type`),
				KEY `idx_school_branch` (`school_id`,`branch_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `inventory_stock_snapshot` (
				`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				`location_id` INT UNSIGNED NOT NULL,
				`item_type` VARCHAR(40) NOT NULL,
				`item_ref_id` INT UNSIGNED NOT NULL,
				`variation_key` VARCHAR(80) DEFAULT NULL,
				`school_id` INT UNSIGNED DEFAULT NULL,
				`branch_id` INT UNSIGNED DEFAULT NULL,
				`qty_available` DECIMAL(12,2) NOT NULL DEFAULT 0,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_snapshot` (`location_id`,`item_type`,`item_ref_id`,`variation_key`,`school_id`,`branch_id`),
				KEY `idx_item` (`item_type`,`item_ref_id`),
				KEY `idx_location` (`location_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `inventory_stock_movements` (
				`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				`movement_type` VARCHAR(60) NOT NULL,
				`external_ref` VARCHAR(120) DEFAULT NULL,
				`order_id` INT UNSIGNED DEFAULT NULL,
				`order_item_id` INT UNSIGNED DEFAULT NULL,
				`location_id` INT UNSIGNED NOT NULL,
				`item_type` VARCHAR(40) NOT NULL,
				`item_ref_id` INT UNSIGNED NOT NULL,
				`variation_key` VARCHAR(80) DEFAULT NULL,
				`school_id` INT UNSIGNED DEFAULT NULL,
				`branch_id` INT UNSIGNED DEFAULT NULL,
				`qty_delta` DECIMAL(12,2) NOT NULL,
				`qty_before` DECIMAL(12,2) DEFAULT NULL,
				`qty_after` DECIMAL(12,2) DEFAULT NULL,
				`actor_type` VARCHAR(40) DEFAULT NULL,
				`actor_id` INT UNSIGNED DEFAULT NULL,
				`remarks` VARCHAR(255) DEFAULT NULL,
				`meta_json` JSON DEFAULT NULL,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_external_ref` (`external_ref`),
				KEY `idx_order` (`order_id`,`order_item_id`),
				KEY `idx_item` (`item_type`,`item_ref_id`),
				KEY `idx_location` (`location_id`),
				KEY `idx_created_at` (`created_at`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
		);

		foreach ($queries as $sql)
		{
			if (!$connection->query($sql))
			{
				log_message('error', 'Failed stock table SQL: ' . $connection->error);
				return FALSE;
			}
		}

		// Ensure one default admin location exists.
		$defaultLocationSql = "INSERT INTO inventory_locations
			(location_type, location_ref_id, school_id, branch_id, name, is_active)
			VALUES ('admin', 0, NULL, NULL, 'Main Admin Stock', 1)
			ON DUPLICATE KEY UPDATE name = VALUES(name), is_active = 1";
		if (!$connection->query($defaultLocationSql))
		{
			log_message('error', 'Failed to seed default inventory location: ' . $connection->error);
			return FALSE;
		}

		// Stock UI is warehouse-compulsory: seed editable "Main Warehouse" when vendor_id known.
		if ((int)$vendor_id > 0) {
			$this->seedDefaultMainWarehouse($connection, (int)$vendor_id);
		}

		log_message('info', 'Ensured stock management tables in vendor database.');
		return TRUE;
	}

	/**
	 * Seed default "Main Warehouse" + inventory_locations link if vendor has none.
	 * Name is editable later under Purchase In → Warehouses.
	 *
	 * @param	mysqli	$connection
	 * @param	int		$vendor_id
	 * @return	int		warehouse id (0 on skip/failure)
	 */
	public function seedDefaultMainWarehouse($connection, $vendor_id)
	{
		$vendor_id = (int)$vendor_id;
		if ($vendor_id <= 0 || !$connection || !($connection instanceof mysqli)) {
			return 0;
		}

		$wh_table = @$connection->query("SHOW TABLES LIKE 'erp_purchase_warehouses'");
		if (!$wh_table || $wh_table->num_rows === 0) {
			// Create minimal warehouses table if stock provisioned without Purchase In yet.
			$create_wh = "CREATE TABLE IF NOT EXISTS `erp_purchase_warehouses` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`warehouse_name` VARCHAR(200) NOT NULL,
				`is_stall` TINYINT(1) NOT NULL DEFAULT 0,
				`school_id` INT UNSIGNED DEFAULT NULL,
				`address_1` TEXT DEFAULT NULL,
				`address_2` TEXT DEFAULT NULL,
				`address_3` TEXT DEFAULT NULL,
				`state_id` INT UNSIGNED DEFAULT NULL,
				`city_id` INT UNSIGNED DEFAULT NULL,
				`pincode` VARCHAR(20) DEFAULT NULL,
				`status` TINYINT(1) NOT NULL DEFAULT 1,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_vendor_id` (`vendor_id`),
				KEY `idx_status` (`status`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
			if (!$connection->query($create_wh)) {
				log_message('error', 'Failed creating erp_purchase_warehouses for default seed: ' . $connection->error);
				return 0;
			}
		}

		$vid = (int)$vendor_id;
		$existing = $connection->query(
			"SELECT id, warehouse_name FROM erp_purchase_warehouses
			 WHERE vendor_id = {$vid} AND status = 1
			 ORDER BY id ASC LIMIT 1"
		);
		$warehouse_id = 0;
		$warehouse_name = 'Main Warehouse';
		if ($existing && $existing->num_rows > 0) {
			$row = $existing->fetch_assoc();
			$warehouse_id = (int)$row['id'];
			if (!empty($row['warehouse_name'])) {
				$warehouse_name = (string)$row['warehouse_name'];
			}
		} else {
			// Only one default: prefer explicit id=1 when free.
			$id1 = $connection->query("SELECT id FROM erp_purchase_warehouses WHERE id = 1 LIMIT 1");
			$use_id1 = !($id1 && $id1->num_rows > 0);
			$name_esc = $connection->real_escape_string($warehouse_name);
			$ok = FALSE;
			if ($use_id1) {
				$ok = $connection->query(
					"INSERT INTO erp_purchase_warehouses (id, vendor_id, warehouse_name, status, is_stall, created_at, updated_at)
					 VALUES (1, {$vid}, '{$name_esc}', 1, 0, NOW(), NOW())"
				);
				if (!$ok) {
					$ok = $connection->query(
						"INSERT INTO erp_purchase_warehouses (id, vendor_id, warehouse_name, status, created_at, updated_at)
						 VALUES (1, {$vid}, '{$name_esc}', 1, NOW(), NOW())"
					);
				}
				if ($ok) {
					$warehouse_id = 1;
					@$connection->query('ALTER TABLE `erp_purchase_warehouses` AUTO_INCREMENT = 2');
				}
			}
			if (!$ok) {
				$ok = $connection->query(
					"INSERT INTO erp_purchase_warehouses (vendor_id, warehouse_name, status, is_stall, created_at, updated_at)
					 VALUES ({$vid}, '{$name_esc}', 1, 0, NOW(), NOW())"
				);
				if (!$ok) {
					$ok = $connection->query(
						"INSERT INTO erp_purchase_warehouses (vendor_id, warehouse_name, status, created_at, updated_at)
						 VALUES ({$vid}, '{$name_esc}', 1, NOW(), NOW())"
					);
				}
				if ($ok) {
					$warehouse_id = (int)$connection->insert_id;
				}
			}
			if (!$ok || $warehouse_id <= 0) {
				log_message('error', 'Failed seeding Main Warehouse: ' . $connection->error);
				return 0;
			}
		}
		if ($warehouse_id <= 0) {
			return 0;
		}

		$wh_location_id = 0;
		$loc_table = @$connection->query("SHOW TABLES LIKE 'inventory_locations'");
		if ($loc_table && $loc_table->num_rows > 0) {
			$check_loc = $connection->query(
				"SELECT id FROM inventory_locations
				 WHERE location_type = 'warehouse' AND location_ref_id = {$warehouse_id}
				 ORDER BY id ASC LIMIT 1"
			);
			if ($check_loc && $check_loc->num_rows > 0) {
				$loc_row = $check_loc->fetch_assoc();
				$wh_location_id = (int)$loc_row['id'];
			} else {
				$name_esc = $connection->real_escape_string($warehouse_name);
				if ($connection->query(
					"INSERT INTO inventory_locations (location_type, location_ref_id, school_id, branch_id, name, is_active)
					 VALUES ('warehouse', {$warehouse_id}, NULL, NULL, '{$name_esc}', 1)"
				)) {
					$wh_location_id = (int)$connection->insert_id;
				}
			}
		}

		if ($wh_location_id > 0) {
			$this->reassignAdminStockToWarehouseLocation($connection, $wh_location_id);
		}

		return $warehouse_id;
	}

	/**
	 * Move leftover admin-location stock onto a warehouse location (mysqli connection).
	 *
	 * @param	mysqli	$connection
	 * @param	int		$warehouse_location_id
	 * @return	void
	 */
	protected function reassignAdminStockToWarehouseLocation($connection, $warehouse_location_id)
	{
		$warehouse_location_id = (int)$warehouse_location_id;
		if ($warehouse_location_id <= 0 || !$connection || !($connection instanceof mysqli)) {
			return;
		}
		$snap = @$connection->query("SHOW TABLES LIKE 'inventory_stock_snapshot'");
		$loc = @$connection->query("SHOW TABLES LIKE 'inventory_locations'");
		if (!$snap || $snap->num_rows === 0 || !$loc || $loc->num_rows === 0) {
			return;
		}

		$admin_res = $connection->query(
			"SELECT id FROM inventory_locations WHERE location_type = 'admin'"
		);
		$admin_ids = array();
		if ($admin_res) {
			while ($r = $admin_res->fetch_assoc()) {
				$aid = (int)$r['id'];
				if ($aid > 0 && $aid !== $warehouse_location_id) {
					$admin_ids[] = $aid;
				}
			}
		}
		if (empty($admin_ids)) {
			return;
		}
		$in = implode(',', $admin_ids);

		$count_res = $connection->query(
			"SELECT COUNT(*) AS c FROM inventory_stock_snapshot WHERE location_id IN ({$in})"
		);
		$count_row = $count_res ? $count_res->fetch_assoc() : null;
		if (empty($count_row['c'])) {
			$mov = @$connection->query("SHOW TABLES LIKE 'inventory_stock_movements'");
			if ($mov && $mov->num_rows > 0) {
				$connection->query(
					"UPDATE inventory_stock_movements SET location_id = {$warehouse_location_id}
					 WHERE location_id IN ({$in})"
				);
			}
			return;
		}

		// Merge admin qty into warehouse rows, then delete admin snapshots.
		$connection->query(
			"UPDATE inventory_stock_snapshot wh
			 INNER JOIN (
				SELECT item_type, item_ref_id,
					COALESCE(NULLIF(TRIM(variation_key), ''), 'default') AS variation_key,
					COALESCE(school_id, 0) AS school_id,
					COALESCE(branch_id, 0) AS branch_id,
					SUM(qty_available) AS qty_available
				FROM inventory_stock_snapshot
				WHERE location_id IN ({$in})
				GROUP BY item_type, item_ref_id,
					COALESCE(NULLIF(TRIM(variation_key), ''), 'default'),
					COALESCE(school_id, 0), COALESCE(branch_id, 0)
			 ) a ON wh.location_id = {$warehouse_location_id}
				AND wh.item_type = a.item_type
				AND wh.item_ref_id = a.item_ref_id
				AND COALESCE(NULLIF(TRIM(wh.variation_key), ''), 'default') = a.variation_key
				AND COALESCE(wh.school_id, 0) = a.school_id
				AND COALESCE(wh.branch_id, 0) = a.branch_id
			 SET wh.qty_available = wh.qty_available + a.qty_available,
				 wh.updated_at = NOW()"
		);

		$connection->query(
			"INSERT INTO inventory_stock_snapshot
				(location_id, item_type, item_ref_id, variation_key, school_id, branch_id, qty_available, created_at, updated_at)
			 SELECT {$warehouse_location_id}, a.item_type, a.item_ref_id, a.variation_key, a.school_id, a.branch_id, a.qty_available, NOW(), NOW()
			 FROM (
				SELECT item_type, item_ref_id,
					COALESCE(NULLIF(TRIM(variation_key), ''), 'default') AS variation_key,
					COALESCE(school_id, 0) AS school_id,
					COALESCE(branch_id, 0) AS branch_id,
					SUM(qty_available) AS qty_available
				FROM inventory_stock_snapshot
				WHERE location_id IN ({$in})
				GROUP BY item_type, item_ref_id,
					COALESCE(NULLIF(TRIM(variation_key), ''), 'default'),
					COALESCE(school_id, 0), COALESCE(branch_id, 0)
			 ) a
			 WHERE NOT EXISTS (
				SELECT 1 FROM inventory_stock_snapshot wh
				WHERE wh.location_id = {$warehouse_location_id}
				  AND wh.item_type = a.item_type
				  AND wh.item_ref_id = a.item_ref_id
				  AND COALESCE(NULLIF(TRIM(wh.variation_key), ''), 'default') = a.variation_key
				  AND COALESCE(wh.school_id, 0) = a.school_id
				  AND COALESCE(wh.branch_id, 0) = a.branch_id
			 )"
		);

		$connection->query("DELETE FROM inventory_stock_snapshot WHERE location_id IN ({$in})");

		$mov = @$connection->query("SHOW TABLES LIKE 'inventory_stock_movements'");
		if ($mov && $mov->num_rows > 0) {
			$connection->query(
				"UPDATE inventory_stock_movements SET location_id = {$warehouse_location_id}
				 WHERE location_id IN ({$in})"
			);
		}
	}

	/**
	 * Ensure Purchase In tables exist in a vendor database by name.
	 *
	 * @param	string	$database_name
	 * @return	bool
	 */
	public function ensurePurchaseInTablesForDatabase($database_name, $vendor_id = 0)
	{
		$hostname = $this->db->hostname;
		$username = $this->db->username;
		$password = $this->db->password;

		$connection = new mysqli($hostname, $username, $password, $database_name);
		if ($connection->connect_error)
		{
			log_message('error', 'Failed to connect vendor DB for purchase-in tables: ' . $connection->connect_error);
			return FALSE;
		}

		$result = $this->ensurePurchaseInTables($connection, (int)$vendor_id);
		$connection->close();
		return $result;
	}

	/**
	 * Create Purchase In tables inside an open vendor DB connection (mysqli).
	 *
	 * @param	mysqli	$connection
	 * @param	int		$vendor_id	Optional; seeds default Main Warehouse when > 0
	 * @return	bool
	 */
	public function ensurePurchaseInTables($connection, $vendor_id = 0)
	{
		$queries = array(
			"CREATE TABLE IF NOT EXISTS `erp_purchase_vendors` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`vendor_name` VARCHAR(200) NOT NULL,
				`contact_person_name` VARCHAR(150) DEFAULT NULL,
				`contact_person_number` VARCHAR(30) DEFAULT NULL,
				`email` VARCHAR(150) DEFAULT NULL,
				`gst_name` VARCHAR(200) DEFAULT NULL,
				`gst_no` VARCHAR(50) DEFAULT NULL,
				`fssai_no` VARCHAR(50) DEFAULT NULL,
				`address_1` TEXT DEFAULT NULL,
				`address_2` TEXT DEFAULT NULL,
				`state_id` INT UNSIGNED DEFAULT NULL,
				`city_id` INT UNSIGNED DEFAULT NULL,
				`pincode` VARCHAR(20) DEFAULT NULL,
				`state_code` VARCHAR(20) DEFAULT NULL,
				`status` TINYINT(1) NOT NULL DEFAULT 1,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_vendor_id` (`vendor_id`),
				KEY `idx_status` (`status`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_companies` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`company_name` VARCHAR(200) NOT NULL,
				`contact_person_name` VARCHAR(150) DEFAULT NULL,
				`contact_person_number` VARCHAR(30) DEFAULT NULL,
				`email` VARCHAR(150) DEFAULT NULL,
				`gst_name` VARCHAR(200) DEFAULT NULL,
				`gst_no` VARCHAR(50) DEFAULT NULL,
				`fssai_no` VARCHAR(50) DEFAULT NULL,
				`address_1` TEXT DEFAULT NULL,
				`address_2` TEXT DEFAULT NULL,
				`address_3` TEXT DEFAULT NULL,
				`state_id` INT UNSIGNED DEFAULT NULL,
				`city_id` INT UNSIGNED DEFAULT NULL,
				`pincode` VARCHAR(20) DEFAULT NULL,
				`state_code` VARCHAR(20) DEFAULT NULL,
				`status` TINYINT(1) NOT NULL DEFAULT 1,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_vendor_id` (`vendor_id`),
				KEY `idx_status` (`status`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_warehouses` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`warehouse_name` VARCHAR(200) NOT NULL,
				`address_1` TEXT DEFAULT NULL,
				`address_2` TEXT DEFAULT NULL,
				`address_3` TEXT DEFAULT NULL,
				`state_id` INT UNSIGNED DEFAULT NULL,
				`city_id` INT UNSIGNED DEFAULT NULL,
				`pincode` VARCHAR(20) DEFAULT NULL,
				`is_stall` TINYINT(1) NOT NULL DEFAULT 0,
				`school_id` INT UNSIGNED DEFAULT NULL,
				`status` TINYINT(1) NOT NULL DEFAULT 1,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_vendor_id` (`vendor_id`),
				KEY `idx_status` (`status`),
				KEY `idx_is_stall` (`is_stall`),
				KEY `idx_school_id` (`school_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_stall_schools` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`stall_id` INT UNSIGNED NOT NULL,
				`school_id` INT UNSIGNED NOT NULL,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_stall_school` (`stall_id`, `school_id`),
				KEY `idx_school_id` (`school_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_warehouse_companies` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`warehouse_id` INT UNSIGNED NOT NULL,
				`company_id` INT UNSIGNED NOT NULL,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_warehouse_company` (`warehouse_id`,`company_id`),
				KEY `idx_company_id` (`company_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_orders` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`po_no` VARCHAR(50) NOT NULL,
				`fy_label` VARCHAR(10) NOT NULL,
				`po_seq` INT UNSIGNED NOT NULL DEFAULT 1,
				`company_id` INT UNSIGNED NOT NULL,
				`warehouse_id` INT UNSIGNED NOT NULL,
				`purchase_vendor_id` INT UNSIGNED NOT NULL,
				`po_date` DATE NOT NULL,
				`expected_date` DATE DEFAULT NULL,
				`without_gst` TINYINT(1) NOT NULL DEFAULT 0,
				`direct_purchase` TINYINT(1) NOT NULL DEFAULT 0,
				`notes` TEXT DEFAULT NULL,
				`discount_percent` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
				`discount_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`transport_percent` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
				`transport_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`other_charges_desc` VARCHAR(255) DEFAULT NULL,
				`other_charges_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`round_off` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`apply_round_off` TINYINT(1) NOT NULL DEFAULT 0,
				`basic_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`taxable_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`cgst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`sgst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`igst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`grand_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`status` VARCHAR(30) NOT NULL DEFAULT 'draft',
				`deleted_at` DATETIME NULL DEFAULT NULL,
				`merged_into_po_id` INT UNSIGNED NULL DEFAULT NULL,
				`merge_note` TEXT NULL DEFAULT NULL,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_po_no_vendor` (`vendor_id`,`po_no`),
				KEY `idx_vendor_id` (`vendor_id`),
				KEY `idx_company_id` (`company_id`),
				KEY `idx_warehouse_id` (`warehouse_id`),
				KEY `idx_purchase_vendor_id` (`purchase_vendor_id`),
				KEY `idx_fy_label` (`fy_label`),
				KEY `idx_deleted_at` (`deleted_at`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_order_items` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`po_id` INT UNSIGNED NOT NULL,
				`line_no` INT UNSIGNED NOT NULL DEFAULT 1,
				`product_id` INT UNSIGNED DEFAULT NULL,
				`product_type` VARCHAR(50) DEFAULT NULL,
				`product_name` VARCHAR(500) NOT NULL,
				`hsn` VARCHAR(50) DEFAULT NULL,
				`school_id` INT UNSIGNED DEFAULT NULL,
				`school_name` VARCHAR(255) DEFAULT NULL,
				`warehouse_id` INT UNSIGNED DEFAULT NULL,
				`gst_percent` DECIMAL(8,2) NOT NULL DEFAULT 0.00,
				`qty` DECIMAL(14,3) NOT NULL DEFAULT 1.000,
				`rate` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`discount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`basic_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`taxable_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`gst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`line_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_po_id` (`po_id`),
				KEY `idx_product_id` (`product_id`),
				KEY `idx_school_id` (`school_id`),
				KEY `idx_warehouse_id` (`warehouse_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_activity_log` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`entity_type` VARCHAR(40) NOT NULL,
				`entity_id` INT UNSIGNED DEFAULT NULL,
				`entity_label` VARCHAR(255) DEFAULT NULL,
				`action` VARCHAR(40) NOT NULL,
				`action_label` VARCHAR(255) DEFAULT NULL,
				`actor_id` INT UNSIGNED DEFAULT NULL,
				`actor_name` VARCHAR(150) DEFAULT NULL,
				`meta_json` TEXT DEFAULT NULL,
				`ip_address` VARCHAR(45) DEFAULT NULL,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_vendor_id` (`vendor_id`),
				KEY `idx_entity` (`entity_type`,`entity_id`),
				KEY `idx_created_at` (`created_at`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_receipts` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`vendor_id` INT UNSIGNED NOT NULL,
				`po_id` INT UNSIGNED NOT NULL,
				`pr_no` VARCHAR(50) NOT NULL,
				`fy_label` VARCHAR(10) NOT NULL,
				`pr_seq` INT UNSIGNED NOT NULL DEFAULT 1,
				`company_id` INT UNSIGNED NOT NULL,
				`warehouse_id` INT UNSIGNED NOT NULL,
				`purchase_vendor_id` INT UNSIGNED NOT NULL,
				`invoice_no` VARCHAR(100) DEFAULT NULL,
				`received_date` DATE NOT NULL,
				`transport_percent` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
				`transport_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`items_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`grand_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`notes` TEXT DEFAULT NULL,
				`status` VARCHAR(30) NOT NULL DEFAULT 'posted',
				`deleted_at` DATETIME NULL DEFAULT NULL,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_pr_no_vendor` (`vendor_id`,`pr_no`),
				KEY `idx_vendor_id` (`vendor_id`),
				KEY `idx_po_id` (`po_id`),
				KEY `idx_fy_label` (`fy_label`),
				KEY `idx_deleted_at` (`deleted_at`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

			"CREATE TABLE IF NOT EXISTS `erp_purchase_receipt_items` (
				`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
				`receipt_id` INT UNSIGNED NOT NULL,
				`po_item_id` INT UNSIGNED NOT NULL,
				`product_id` INT UNSIGNED DEFAULT NULL,
				`product_type` VARCHAR(50) DEFAULT NULL,
				`product_name` VARCHAR(500) NOT NULL,
				`ordered_qty` DECIMAL(14,3) NOT NULL DEFAULT 0.000,
				`receive_qty` DECIMAL(14,3) NOT NULL DEFAULT 0.000,
				`rate` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
				`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				KEY `idx_receipt_id` (`receipt_id`),
				KEY `idx_po_item_id` (`po_item_id`),
				KEY `idx_product_id` (`product_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
		);

		foreach ($queries as $sql)
		{
			if (!$connection->query($sql))
			{
				log_message('error', 'Failed purchase-in table SQL: ' . $connection->error);
				return FALSE;
			}
		}

		// Extra columns used by PO invoice / site settings (safe if already present).
		$this->ensurePurchaseInExtraColumns($connection);

		if ((int)$vendor_id > 0) {
			$this->seedDefaultMainWarehouse($connection, (int)$vendor_id);
		}

		log_message('info', 'Ensured Purchase In tables in vendor database.');
		return TRUE;
	}

	/**
	 * Bank fields, invoice PDF path, PO terms/declaration/signature on site settings,
	 * and purchase settings table — created when Purchase In feature is assigned.
	 *
	 * @param mysqli $connection Raw mysqli connection (NOT CI db — no table_exists/field_exists).
	 */
	protected function ensurePurchaseInExtraColumns($connection)
	{
		if (!$connection || !is_object($connection) || !($connection instanceof mysqli)) {
			return;
		}

		$settings_sql = "CREATE TABLE IF NOT EXISTS `erp_purchase_settings` (
			`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
			`vendor_id` INT UNSIGNED NOT NULL,
			`stock_deduct_mode` VARCHAR(20) NOT NULL DEFAULT 'automatic',
			`auto_deduct_strategy` VARCHAR(40) NOT NULL DEFAULT 'highest_stock',
			`stock_maintain` TINYINT(1) NOT NULL DEFAULT 0,
			`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
			`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (`id`),
			UNIQUE KEY `uniq_vendor_settings` (`vendor_id`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
		if (!$connection->query($settings_sql)) {
			log_message('error', 'Failed erp_purchase_settings SQL: ' . $connection->error);
		}

		$mysqli_table_exists = function ($table) use ($connection) {
			$table = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $table);
			if ($table === '') {
				return false;
			}
			$res = @$connection->query("SHOW TABLES LIKE '" . $connection->real_escape_string($table) . "'");
			return ($res && $res->num_rows > 0);
		};

		$mysqli_column_exists = function ($table, $column) use ($connection) {
			$table = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $table);
			$column = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $column);
			if ($table === '' || $column === '') {
				return false;
			}
			$res = @$connection->query(
				"SHOW COLUMNS FROM `" . $table . "` LIKE '" . $connection->real_escape_string($column) . "'"
			);
			return ($res && $res->num_rows > 0);
		};

		$alters = array();

		if ($mysqli_table_exists('erp_purchase_settings')) {
			$alters['erp_purchase_settings'] = array(
				'stock_maintain' => "ALTER TABLE `erp_purchase_settings` ADD COLUMN `stock_maintain` TINYINT(1) NOT NULL DEFAULT 0"
			);
		}

		if ($mysqli_table_exists('erp_purchase_warehouses')) {
			$alters['erp_purchase_warehouses'] = array(
				'is_stall' => "ALTER TABLE `erp_purchase_warehouses` ADD COLUMN `is_stall` TINYINT(1) NOT NULL DEFAULT 0",
				'school_id' => "ALTER TABLE `erp_purchase_warehouses` ADD COLUMN `school_id` INT UNSIGNED DEFAULT NULL"
			);
		}

		if ($mysqli_table_exists('erp_schools')) {
			$alters['erp_schools'] = array(
				'default_stall_id' => "ALTER TABLE `erp_schools` ADD COLUMN `default_stall_id` INT UNSIGNED DEFAULT NULL"
			);
		}

		if ($mysqli_table_exists('tbl_order_details')) {
			$alters['tbl_order_details'] = array(
				'pos_location_id' => "ALTER TABLE `tbl_order_details` ADD COLUMN `pos_location_id` INT UNSIGNED DEFAULT NULL",
				'stall_name' => "ALTER TABLE `tbl_order_details` ADD COLUMN `stall_name` VARCHAR(200) DEFAULT NULL"
			);
		}

		if ($mysqli_table_exists('erp_purchase_vendors')) {
			$alters['erp_purchase_vendors'] = array(
				'bank_name' => "ALTER TABLE `erp_purchase_vendors` ADD COLUMN `bank_name` VARCHAR(150) DEFAULT NULL AFTER `state_code`",
				'bank_ifsc' => "ALTER TABLE `erp_purchase_vendors` ADD COLUMN `bank_ifsc` VARCHAR(30) DEFAULT NULL AFTER `bank_name`",
				'bank_account_no' => "ALTER TABLE `erp_purchase_vendors` ADD COLUMN `bank_account_no` VARCHAR(50) DEFAULT NULL AFTER `bank_ifsc`",
				'bank_branch' => "ALTER TABLE `erp_purchase_vendors` ADD COLUMN `bank_branch` VARCHAR(150) DEFAULT NULL AFTER `bank_account_no`"
			);
		}

		if ($mysqli_table_exists('erp_purchase_activity_log')) {
			$alters['erp_purchase_activity_log'] = array(
				'entity_label' => "ALTER TABLE `erp_purchase_activity_log` ADD COLUMN `entity_label` VARCHAR(255) DEFAULT NULL",
				'action_label' => "ALTER TABLE `erp_purchase_activity_log` ADD COLUMN `action_label` VARCHAR(255) DEFAULT NULL",
				'actor_id' => "ALTER TABLE `erp_purchase_activity_log` ADD COLUMN `actor_id` INT UNSIGNED DEFAULT NULL",
				'actor_name' => "ALTER TABLE `erp_purchase_activity_log` ADD COLUMN `actor_name` VARCHAR(150) DEFAULT NULL",
				'meta_json' => "ALTER TABLE `erp_purchase_activity_log` ADD COLUMN `meta_json` TEXT DEFAULT NULL",
				'ip_address' => "ALTER TABLE `erp_purchase_activity_log` ADD COLUMN `ip_address` VARCHAR(45) DEFAULT NULL"
			);
		}

		if ($mysqli_table_exists('erp_purchase_orders')) {
			$alters['erp_purchase_orders'] = array(
				'vendor_id' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `vendor_id` INT UNSIGNED NOT NULL DEFAULT 0",
				'po_no' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `po_no` VARCHAR(50) NOT NULL DEFAULT ''",
				'fy_label' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `fy_label` VARCHAR(10) NOT NULL DEFAULT ''",
				'po_seq' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `po_seq` INT UNSIGNED NOT NULL DEFAULT 1",
				'company_id' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `company_id` INT UNSIGNED NOT NULL DEFAULT 0",
				'warehouse_id' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `warehouse_id` INT UNSIGNED NOT NULL DEFAULT 0",
				'purchase_vendor_id' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `purchase_vendor_id` INT UNSIGNED NOT NULL DEFAULT 0",
				'po_date' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `po_date` DATE NULL DEFAULT NULL",
				'expected_date' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `expected_date` DATE NULL DEFAULT NULL",
				'without_gst' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `without_gst` TINYINT(1) NOT NULL DEFAULT 0",
				'direct_purchase' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `direct_purchase` TINYINT(1) NOT NULL DEFAULT 0",
				'notes' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `notes` TEXT DEFAULT NULL",
				'discount_percent' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `discount_percent` DECIMAL(10,2) NOT NULL DEFAULT 0.00",
				'discount_amount' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `discount_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'transport_percent' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `transport_percent` DECIMAL(10,2) NOT NULL DEFAULT 0.00",
				'transport_amount' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `transport_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'other_charges_desc' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `other_charges_desc` VARCHAR(255) DEFAULT NULL",
				'other_charges_amount' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `other_charges_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'round_off' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `round_off` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'apply_round_off' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `apply_round_off` TINYINT(1) NOT NULL DEFAULT 0",
				'basic_amount' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `basic_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'taxable_amount' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `taxable_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'cgst_amount' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `cgst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'sgst_amount' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `sgst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'igst_amount' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `igst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'grand_total' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `grand_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'status' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'draft'",
				'invoice_pdf_path' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `invoice_pdf_path` VARCHAR(500) DEFAULT NULL",
				'deleted_at' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `deleted_at` DATETIME NULL DEFAULT NULL",
				'merged_into_po_id' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `merged_into_po_id` INT UNSIGNED NULL DEFAULT NULL",
				'merge_note' => "ALTER TABLE `erp_purchase_orders` ADD COLUMN `merge_note` TEXT NULL DEFAULT NULL"
			);
		}

		if ($mysqli_table_exists('erp_purchase_order_items')) {
			$alters['erp_purchase_order_items'] = array(
				'line_no' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `line_no` INT UNSIGNED NOT NULL DEFAULT 1",
				'product_id' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `product_id` INT UNSIGNED DEFAULT NULL",
				'product_type' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `product_type` VARCHAR(50) DEFAULT NULL",
				'product_name' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `product_name` VARCHAR(500) NOT NULL DEFAULT ''",
				'hsn' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `hsn` VARCHAR(50) DEFAULT NULL",
				'school_id' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `school_id` INT UNSIGNED DEFAULT NULL",
				'school_name' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `school_name` VARCHAR(255) DEFAULT NULL",
				'warehouse_id' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `warehouse_id` INT UNSIGNED DEFAULT NULL",
				'gst_percent' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `gst_percent` DECIMAL(8,2) NOT NULL DEFAULT 0.00",
				'qty' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `qty` DECIMAL(14,3) NOT NULL DEFAULT 1.000",
				'rate' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `rate` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'discount' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `discount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'basic_amount' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `basic_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'taxable_amount' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `taxable_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'gst_amount' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `gst_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'line_total' => "ALTER TABLE `erp_purchase_order_items` ADD COLUMN `line_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00"
			);
		}

		if ($mysqli_table_exists('erp_purchase_receipts')) {
			// Upgrade legacy receipt_number/receipt_date schema → current PR schema.
			// No AFTER clauses that depend on columns which may be missing.
			$alters['erp_purchase_receipts'] = array(
				'vendor_id' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `vendor_id` INT UNSIGNED NOT NULL DEFAULT 0",
				'po_id' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `po_id` INT UNSIGNED NOT NULL DEFAULT 0",
				'pr_no' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `pr_no` VARCHAR(50) NOT NULL DEFAULT ''",
				'fy_label' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `fy_label` VARCHAR(10) NOT NULL DEFAULT ''",
				'pr_seq' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `pr_seq` INT UNSIGNED NOT NULL DEFAULT 1",
				'company_id' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `company_id` INT UNSIGNED NOT NULL DEFAULT 0",
				'warehouse_id' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `warehouse_id` INT UNSIGNED NOT NULL DEFAULT 0",
				'purchase_vendor_id' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `purchase_vendor_id` INT UNSIGNED NOT NULL DEFAULT 0",
				'invoice_no' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `invoice_no` VARCHAR(100) DEFAULT NULL",
				'received_date' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `received_date` DATE NULL DEFAULT NULL",
				'transport_percent' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `transport_percent` DECIMAL(10,2) NOT NULL DEFAULT 0.00",
				'transport_amount' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `transport_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'items_total' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `items_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'grand_total' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `grand_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00",
				'notes' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `notes` TEXT DEFAULT NULL",
				'status' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'posted'",
				'invoice_pdf_path' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `invoice_pdf_path` VARCHAR(500) DEFAULT NULL",
				'deleted_at' => "ALTER TABLE `erp_purchase_receipts` ADD COLUMN `deleted_at` DATETIME NULL DEFAULT NULL"
			);
		}

		if ($mysqli_table_exists('erp_purchase_receipt_items')) {
			$alters['erp_purchase_receipt_items'] = array(
				'po_item_id' => "ALTER TABLE `erp_purchase_receipt_items` ADD COLUMN `po_item_id` INT UNSIGNED NOT NULL DEFAULT 0",
				'product_id' => "ALTER TABLE `erp_purchase_receipt_items` ADD COLUMN `product_id` INT UNSIGNED DEFAULT NULL",
				'product_type' => "ALTER TABLE `erp_purchase_receipt_items` ADD COLUMN `product_type` VARCHAR(50) DEFAULT NULL",
				'product_name' => "ALTER TABLE `erp_purchase_receipt_items` ADD COLUMN `product_name` VARCHAR(500) NOT NULL DEFAULT ''",
				'ordered_qty' => "ALTER TABLE `erp_purchase_receipt_items` ADD COLUMN `ordered_qty` DECIMAL(14,3) NOT NULL DEFAULT 0.000",
				'receive_qty' => "ALTER TABLE `erp_purchase_receipt_items` ADD COLUMN `receive_qty` DECIMAL(14,3) NOT NULL DEFAULT 0.000",
				'rate' => "ALTER TABLE `erp_purchase_receipt_items` ADD COLUMN `rate` DECIMAL(14,2) NOT NULL DEFAULT 0.00"
			);
		}

		if ($mysqli_table_exists('vendor_site_settings')) {
			$alters['vendor_site_settings'] = array(
				'po_terms' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `po_terms` TEXT DEFAULT NULL",
				'po_declaration' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `po_declaration` TEXT DEFAULT NULL",
				'po_signature_path' => "ALTER TABLE `vendor_site_settings` ADD COLUMN `po_signature_path` VARCHAR(500) DEFAULT NULL"
			);
		}

		foreach ($alters as $table => $cols) {
			foreach ($cols as $col => $sql) {
				try {
					if (!$mysqli_column_exists($table, $col)) {
						if (!$connection->query($sql)) {
							log_message('error', 'ensurePurchaseInExtraColumns ' . $table . '.' . $col . ': ' . $connection->error);
						}
					}
				} catch (Exception $e) {
					log_message('error', 'ensurePurchaseInExtraColumns ' . $table . '.' . $col . ': ' . $e->getMessage());
				}
			}
		}

		// Backfill legacy → current column names (safe no-ops when legacy cols absent).
		$backfills = array();
		if ($mysqli_table_exists('erp_purchase_orders')) {
			if ($mysqli_column_exists('erp_purchase_orders', 'po_number') && $mysqli_column_exists('erp_purchase_orders', 'po_no')) {
				$backfills[] = "UPDATE `erp_purchase_orders` SET `po_no` = `po_number` WHERE (`po_no` IS NULL OR `po_no` = '') AND `po_number` IS NOT NULL AND `po_number` <> ''";
			}
			if ($mysqli_column_exists('erp_purchase_orders', 'remarks') && $mysqli_column_exists('erp_purchase_orders', 'notes')) {
				$backfills[] = "UPDATE `erp_purchase_orders` SET `notes` = `remarks` WHERE (`notes` IS NULL OR `notes` = '') AND `remarks` IS NOT NULL AND `remarks` <> ''";
			}
			if ($mysqli_column_exists('erp_purchase_orders', 'po_date')) {
				$backfills[] = "UPDATE `erp_purchase_orders` SET `po_date` = CURDATE() WHERE `po_date` IS NULL";
			}
		}
		if ($mysqli_table_exists('erp_purchase_order_items')) {
			if ($mysqli_column_exists('erp_purchase_order_items', 'item_ref_id') && $mysqli_column_exists('erp_purchase_order_items', 'product_id')) {
				$backfills[] = "UPDATE `erp_purchase_order_items` SET `product_id` = `item_ref_id` WHERE `product_id` IS NULL AND `item_ref_id` IS NOT NULL";
			}
			if ($mysqli_column_exists('erp_purchase_order_items', 'item_type') && $mysqli_column_exists('erp_purchase_order_items', 'product_type')) {
				$backfills[] = "UPDATE `erp_purchase_order_items` SET `product_type` = `item_type` WHERE (`product_type` IS NULL OR `product_type` = '') AND `item_type` IS NOT NULL AND `item_type` <> ''";
			}
			if ($mysqli_column_exists('erp_purchase_order_items', 'item_name') && $mysqli_column_exists('erp_purchase_order_items', 'product_name')) {
				$backfills[] = "UPDATE `erp_purchase_order_items` SET `product_name` = `item_name` WHERE (`product_name` IS NULL OR `product_name` = '') AND `item_name` IS NOT NULL AND `item_name` <> ''";
			}
			if ($mysqli_column_exists('erp_purchase_order_items', 'unit_price') && $mysqli_column_exists('erp_purchase_order_items', 'rate')) {
				$backfills[] = "UPDATE `erp_purchase_order_items` SET `rate` = `unit_price` WHERE (`rate` IS NULL OR `rate` = 0) AND `unit_price` IS NOT NULL AND `unit_price` <> 0";
			}
			if ($mysqli_column_exists('erp_purchase_order_items', 'gst_pct') && $mysqli_column_exists('erp_purchase_order_items', 'gst_percent')) {
				$backfills[] = "UPDATE `erp_purchase_order_items` SET `gst_percent` = `gst_pct` WHERE (`gst_percent` IS NULL OR `gst_percent` = 0) AND `gst_pct` IS NOT NULL AND `gst_pct` <> 0";
			}
		}
		if ($mysqli_table_exists('erp_purchase_receipts')) {
			if ($mysqli_column_exists('erp_purchase_receipts', 'receipt_date') && $mysqli_column_exists('erp_purchase_receipts', 'received_date')) {
				$backfills[] = "UPDATE `erp_purchase_receipts` SET `received_date` = `receipt_date` WHERE `received_date` IS NULL AND `receipt_date` IS NOT NULL";
			}
			if ($mysqli_column_exists('erp_purchase_receipts', 'received_date')) {
				$backfills[] = "UPDATE `erp_purchase_receipts` SET `received_date` = CURDATE() WHERE `received_date` IS NULL";
			}
			if ($mysqli_column_exists('erp_purchase_receipts', 'receipt_number') && $mysqli_column_exists('erp_purchase_receipts', 'pr_no')) {
				$backfills[] = "UPDATE `erp_purchase_receipts` SET `pr_no` = `receipt_number` WHERE (`pr_no` IS NULL OR `pr_no` = '') AND `receipt_number` IS NOT NULL AND `receipt_number` <> ''";
			}
			if ($mysqli_column_exists('erp_purchase_receipts', 'remarks') && $mysqli_column_exists('erp_purchase_receipts', 'notes')) {
				$backfills[] = "UPDATE `erp_purchase_receipts` SET `notes` = `remarks` WHERE (`notes` IS NULL OR `notes` = '') AND `remarks` IS NOT NULL AND `remarks` <> ''";
			}
		}
		if ($mysqli_table_exists('erp_purchase_receipt_items')) {
			if ($mysqli_column_exists('erp_purchase_receipt_items', 'item_ref_id') && $mysqli_column_exists('erp_purchase_receipt_items', 'product_id')) {
				$backfills[] = "UPDATE `erp_purchase_receipt_items` SET `product_id` = `item_ref_id` WHERE `product_id` IS NULL AND `item_ref_id` IS NOT NULL";
			}
			if ($mysqli_column_exists('erp_purchase_receipt_items', 'item_type') && $mysqli_column_exists('erp_purchase_receipt_items', 'product_type')) {
				$backfills[] = "UPDATE `erp_purchase_receipt_items` SET `product_type` = `item_type` WHERE (`product_type` IS NULL OR `product_type` = '') AND `item_type` IS NOT NULL AND `item_type` <> ''";
			}
			if ($mysqli_column_exists('erp_purchase_receipt_items', 'item_name') && $mysqli_column_exists('erp_purchase_receipt_items', 'product_name')) {
				$backfills[] = "UPDATE `erp_purchase_receipt_items` SET `product_name` = `item_name` WHERE (`product_name` IS NULL OR `product_name` = '') AND `item_name` IS NOT NULL AND `item_name` <> ''";
			}
			if ($mysqli_column_exists('erp_purchase_receipt_items', 'qty_received') && $mysqli_column_exists('erp_purchase_receipt_items', 'receive_qty')) {
				$backfills[] = "UPDATE `erp_purchase_receipt_items` SET `receive_qty` = `qty_received` WHERE (`receive_qty` IS NULL OR `receive_qty` = 0) AND `qty_received` IS NOT NULL AND `qty_received` <> 0";
			}
			if ($mysqli_column_exists('erp_purchase_receipt_items', 'unit_price') && $mysqli_column_exists('erp_purchase_receipt_items', 'rate')) {
				$backfills[] = "UPDATE `erp_purchase_receipt_items` SET `rate` = `unit_price` WHERE (`rate` IS NULL OR `rate` = 0) AND `unit_price` IS NOT NULL AND `unit_price` <> 0";
			}
		}
		foreach ($backfills as $sql) {
			if (!$connection->query($sql)) {
				log_message('error', 'ensurePurchaseInExtraColumns backfill: ' . $connection->error);
			}
		}
	}

	/**
	 * Soft-delete column for catalog tables on existing vendor databases.
	 *
	 * @param	mysqli	$connection
	 * @return	void
	 */
	protected function ensureCatalogDeletedAtColumns($connection)
	{
		if (!$connection || !($connection instanceof mysqli)) {
			return;
		}
		$tables = array(
			'erp_booksets',
			'erp_products',
			'erp_textbooks',
			'erp_notebooks',
			'erp_stationery',
			'erp_uniforms',
			'erp_individual_products',
		);
		foreach ($tables as $table) {
			$exists = @$connection->query("SHOW TABLES LIKE '" . $connection->real_escape_string($table) . "'");
			if (!$exists || $exists->num_rows < 1) {
				continue;
			}
			$alters = array(
				'is_deleted' => "ALTER TABLE `" . $table . "` ADD COLUMN `is_deleted` TINYINT(1) NOT NULL DEFAULT 0, ADD KEY `idx_is_deleted` (`is_deleted`)",
				'deleted_at' => "ALTER TABLE `" . $table . "` ADD COLUMN `deleted_at` DATETIME NULL DEFAULT NULL, ADD KEY `idx_deleted_at` (`deleted_at`)",
				'deleted_by' => "ALTER TABLE `" . $table . "` ADD COLUMN `deleted_by` VARCHAR(150) NULL DEFAULT NULL",
			);
			foreach ($alters as $column => $sql) {
				$col = @$connection->query("SHOW COLUMNS FROM `" . $table . "` LIKE '" . $connection->real_escape_string($column) . "'");
				if ($col && $col->num_rows > 0) {
					continue;
				}
				if (!$connection->query($sql)) {
					log_message('error', 'ensureCatalogDeletedAtColumns ' . $table . '.' . $column . ': ' . $connection->error);
				}
			}
		}
	}
}

