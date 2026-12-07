<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Tenant Library
 *
 * Handles tenant resolution and database switching for multi-tenant architecture
 *
 * @package		ERP
 * @subpackage	Libraries
 * @category	Libraries
 * @author		ERP Team
 */
class Tenant
{
	/**
	 * Current tenant data
	 *
	 * @var	array
	 */
	private $current_tenant = NULL;
	
	/**
	 * CodeIgniter instance
	 *
	 * @var	object
	 */
	private $CI;
	
	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		$this->CI =& get_instance();
		$this->CI->load->config('tenant');
		$this->CI->load->model('Tenant_model');
	}
	
	/**
	 * Resolve tenant by domain
	 *
	 * @param	string	$domain	Domain name
	 * @return	array|NULL	Tenant data or NULL if not found
	 */
	public function resolveByDomain($domain)
	{
		$tenant = $this->CI->Tenant_model->getClientByDomain($domain);
		if ($tenant)
		{
			$this->current_tenant = $tenant;
		}
		return $tenant;
	}
	
	/**
	 * Resolve tenant by subdomain
	 *
	 * @param	string	$subdomain	Subdomain name
	 * @return	array|NULL	Tenant data or NULL if not found
	 */
	public function resolveBySubdomain($subdomain)
	{
		// Convert subdomain to domain format
		$domain = $subdomain . '.' . $this->CI->config->item('base_domain', 'tenant');
		return $this->resolveByDomain($domain);
	}
	
	/**
	 * Resolve tenant by ID
	 *
	 * @param	int	$tenant_id	Tenant ID
	 * @return	array|NULL	Tenant data or NULL if not found
	 */
	public function resolveById($tenant_id)
	{
		$tenant = $this->CI->Tenant_model->getClientById($tenant_id);
		if ($tenant)
		{
			$this->current_tenant = $tenant;
		}
		return $tenant;
	}
	
	/**
	 * Get current tenant
	 *
	 * @return	array|NULL	Current tenant data
	 */
	public function getClient()
	{
		return $this->current_tenant;
	}
	
	/**
	 * Switch database connection to tenant database
	 *
	 * @param	array	$tenant	Tenant data
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function switchDatabase($tenant)
	{
		if (!isset($tenant['database_name']) || empty($tenant['database_name']))
		{
			log_message('error', 'Tenant database name not found for tenant: ' . $tenant['id']);
			return FALSE;
		}

		$tenant_db_username = isset($tenant['db_username']) ? trim((string)$tenant['db_username']) : '';
		$tenant_db_password = isset($tenant['db_password']) ? (string)$tenant['db_password'] : '';
		$has_dedicated_credentials = ($tenant_db_username !== '');

		// Prefer select_db on the current connection first (works on local XAMPP / shared root access)
		// even when dedicated credentials exist — those often fail on localhost.
		if ($this->trySelectDb($tenant))
		{
			return TRUE;
		}

		// Fallback: reconnect. Keep a copy of current/default config so we can restore on failure.
		$default_config = $this->getDefaultDbConfig();
		if (empty($default_config) || !is_array($default_config))
		{
			log_message('error', 'Failed to load database configuration');
			return FALSE;
		}

		$attempts = array();
		if ($has_dedicated_credentials)
		{
			$dedicated = $default_config;
			$dedicated['database'] = $tenant['database_name'];
			$dedicated['username'] = $tenant_db_username;
			$dedicated['password'] = $tenant_db_password;
			$attempts[] = $dedicated;
		}

		// Always also try default/local credentials against the tenant DB name
		$local = $default_config;
		$local['database'] = $tenant['database_name'];
		$attempts[] = $local;

		foreach ($attempts as $db_config)
		{
			if (empty($db_config['dbdriver']))
			{
				$db_config['dbdriver'] = 'mysqli';
			}
			// Avoid fatal "Unable to connect" page while probing credentials
			$db_config['db_debug'] = FALSE;

			if (isset($this->CI->db) && is_object($this->CI->db) && method_exists($this->CI->db, 'close'))
			{
				$this->CI->db->close();
			}
			unset($this->CI->db);

			try
			{
				$this->CI->load->database($db_config, FALSE, FALSE);
			}
			catch (Exception $e)
			{
				log_message('error', 'Tenant DB connection failed for "' . $tenant['database_name'] . '": ' . $e->getMessage());
				continue;
			}

			if ($this->isDbConnected())
			{
				$this->current_tenant = $tenant;
				$this->applyFeatureAccessDb($tenant['database_name']);
				log_message('debug', 'Switched to tenant database: ' . $tenant['database_name']);
				return TRUE;
			}
		}

		// Restore original/default connection so the request can continue
		$restore = $default_config;
		$restore['db_debug'] = isset($default_config['db_debug']) ? $default_config['db_debug'] : FALSE;
		if (isset($this->CI->db) && is_object($this->CI->db) && method_exists($this->CI->db, 'close'))
		{
			$this->CI->db->close();
		}
		unset($this->CI->db);
		try
		{
			$this->CI->load->database($restore, FALSE, FALSE);
		}
		catch (Exception $e)
		{
			log_message('error', 'Failed to restore default DB after tenant switch failure: ' . $e->getMessage());
		}

		log_message('error', 'Unable to switch to tenant database: ' . $tenant['database_name']);
		return FALSE;
	}

	/**
	 * Try mysqli select_db on the active connection.
	 *
	 * @param	array	$tenant
	 * @return	bool
	 */
	private function trySelectDb($tenant)
	{
		if (!isset($this->CI->db) || !is_object($this->CI->db))
		{
			return FALSE;
		}
		if (empty($this->CI->db->conn_id) || !is_object($this->CI->db->conn_id))
		{
			return FALSE;
		}
		if (get_class($this->CI->db->conn_id) !== 'mysqli')
		{
			return FALSE;
		}

		try
		{
			// Suppress warning when DB does not exist on this host (common in local scans)
			if (@$this->CI->db->conn_id->select_db($tenant['database_name']))
			{
				$this->CI->db->database = $tenant['database_name'];
				$this->current_tenant = $tenant;
				$this->applyFeatureAccessDb($tenant['database_name']);
				log_message('debug', 'Switched to tenant database: ' . $tenant['database_name']);
				return TRUE;
			}
		}
		catch (Exception $e)
		{
			log_message('error', 'Direct tenant DB switch failed for "' . $tenant['database_name'] . '": ' . $e->getMessage());
		}

		return FALSE;
	}

	/**
	 * @return	bool
	 */
	private function isDbConnected()
	{
		return isset($this->CI->db)
			&& is_object($this->CI->db)
			&& !empty($this->CI->db->conn_id);
	}

	/**
	 * @param	string	$database_name
	 * @return	void
	 */
	private function applyFeatureAccessDb($database_name)
	{
		if (!class_exists('Feature_access'))
		{
			return;
		}

		$this->CI->load->library('Feature_access');
		$feature_access_lib = NULL;
		if (isset($this->CI->feature_access) && is_object($this->CI->feature_access))
		{
			$feature_access_lib = $this->CI->feature_access;
		}
		elseif (isset($this->CI->Feature_access) && is_object($this->CI->Feature_access))
		{
			$feature_access_lib = $this->CI->Feature_access;
		}

		if ($feature_access_lib)
		{
			$feature_access_lib->setVendorDatabase($database_name);
		}
	}

	/**
	 * Get default DB config safely for runtime switching
	 *
	 * @return array
	 */
	private function getDefaultDbConfig()
	{
		$db_config = array();

		// Preferred source: current active db object (already validated by CI)
		if (isset($this->CI->db) && is_object($this->CI->db))
		{
			$keys = array(
				'hostname', 'username', 'password', 'database', 'dbdriver',
				'dbprefix', 'pconnect', 'db_debug', 'cache_on', 'cachedir',
				'char_set', 'dbcollat', 'swap_pre', 'encrypt', 'compress',
				'stricton', 'failover', 'save_queries', 'port'
			);

			foreach ($keys as $key)
			{
				if (property_exists($this->CI->db, $key))
				{
					$db_config[$key] = $this->CI->db->{$key};
				}
			}
		}

		if (!empty($db_config))
		{
			return $db_config;
		}

		// Fallback source: include CI database config file directly
		$db = array();
		$active_group = 'default';
		$query_builder = TRUE;

		$db_file = APPPATH . 'config/database.php';
		if (file_exists($db_file))
		{
			include $db_file;
		}

		if (isset($db[$active_group]) && is_array($db[$active_group]))
		{
			return $db[$active_group];
		}

		return array();
	}
	
	/**
	 * Get tenant settings
	 *
	 * @return	array|NULL	Tenant settings
	 */
	public function getSettings()
	{
		if (!$this->current_tenant)
		{
			return NULL;
		}
		
		// Load settings from database
		$settings = $this->CI->Tenant_model->getClientSettings($this->current_tenant['id']);
		
		return $settings;
	}
	
	/**
	 * Check if feature is enabled for current tenant
	 *
	 * @param	string	$feature_slug	Feature slug
	 * @return	bool	TRUE if enabled, FALSE otherwise
	 */
	public function isFeatureEnabled($feature_slug)
	{
		if (!$this->current_tenant)
		{
			return FALSE;
		}
		
		return $this->CI->Tenant_model->isFeatureEnabled($this->current_tenant['id'], $feature_slug);
	}
	
	/**
	 * Create client database
	 *
	 * @param	string	$database_name	Database name
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function createClientDatabase($database_name)
	{
		return $this->CI->Tenant_model->createClientDatabase($database_name);
	}
}

