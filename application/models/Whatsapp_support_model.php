<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * WhatsApp Support API — Super Admin token management only.
 * Runtime API lives on the storefront (static tenant DB per host).
 */
class Whatsapp_support_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->helper('whatsapp_support');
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
		$payload = array(
			'whatsapp_support_api_token_hash' => wa_support_hash_token($plain),
			'whatsapp_support_api_token_prefix' => $prefix,
			'whatsapp_support_api_token_status' => 'active',
			'whatsapp_support_api_token_created_at' => date('Y-m-d H:i:s'),
			'whatsapp_support_api_token_last_used_at' => NULL,
		);
		$master = $this->load->database('default', TRUE);
		$master->where('id', (int) $vendor_id)->update('erp_clients', $payload);
		$this->sync_token_to_vendor_db((int) $vendor_id, $payload);
		return array('plain_token' => $plain, 'prefix' => $prefix);
	}

	/**
	 * @param int $vendor_id
	 * @return bool
	 */
	public function revoke_vendor_token($vendor_id)
	{
		$this->ensure_token_schema();
		$payload = array(
			'whatsapp_support_api_token_hash' => NULL,
			'whatsapp_support_api_token_prefix' => NULL,
			'whatsapp_support_api_token_status' => 'revoked',
			'whatsapp_support_api_token_created_at' => NULL,
			'whatsapp_support_api_token_last_used_at' => NULL,
		);
		$master = $this->load->database('default', TRUE);
		$master->where('id', (int) $vendor_id)->update('erp_clients', $payload);
		$this->sync_token_to_vendor_db((int) $vendor_id, $payload);
		return TRUE;
	}

	/**
	 * Push token fields into vendor tenant erp_clients (storefront reads this DB).
	 *
	 * @param int $vendor_id
	 * @param array $payload
	 * @return void
	 */
	protected function sync_token_to_vendor_db($vendor_id, $payload)
	{
		$master = $this->load->database('default', TRUE);
		$vendor = $master->where('id', (int) $vendor_id)->get('erp_clients')->row_array();
		if (!$vendor || empty($vendor['database_name'])) {
			log_message('error', 'whatsapp_support: cannot sync token — vendor DB missing for id ' . $vendor_id);
			return;
		}

		$hostname = $master->hostname;
		$username = !empty($vendor['db_username']) ? $vendor['db_username'] : $master->username;
		$password = array_key_exists('db_password', $vendor) && $vendor['db_password'] !== NULL && $vendor['db_password'] !== ''
			? $vendor['db_password']
			: $master->password;
		$db_name = $vendor['database_name'];

		$mysqli = @new mysqli($hostname, $username, $password, $db_name);
		if ($mysqli->connect_errno) {
			$mysqli = @new mysqli($hostname, $master->username, $master->password, $db_name);
		}
		if ($mysqli->connect_errno) {
			log_message('error', 'whatsapp_support token sync connect failed: ' . $mysqli->connect_error);
			return;
		}

		$defs = array(
			'whatsapp_support_api_token_hash' => "VARCHAR(64) NULL",
			'whatsapp_support_api_token_prefix' => "VARCHAR(16) NULL",
			'whatsapp_support_api_token_status' => "ENUM('active','revoked') NULL DEFAULT NULL",
			'whatsapp_support_api_token_created_at' => "DATETIME NULL",
			'whatsapp_support_api_token_last_used_at' => "DATETIME NULL",
		);
		foreach ($defs as $col => $def) {
			$check = $mysqli->query("SHOW COLUMNS FROM `erp_clients` LIKE '" . $mysqli->real_escape_string($col) . "'");
			if ($check && $check->num_rows === 0) {
				$mysqli->query("ALTER TABLE `erp_clients` ADD COLUMN `{$col}` {$def}");
			}
			if ($check) {
				$check->free();
			}
		}

		$set = array();
		foreach ($payload as $col => $val) {
			if ($val === NULL) {
				$set[] = "`{$col}` = NULL";
			} else {
				$set[] = "`{$col}` = '" . $mysqli->real_escape_string((string) $val) . "'";
			}
		}
		$sql = 'UPDATE `erp_clients` SET ' . implode(', ', $set) . ' WHERE `id` = ' . (int) $vendor_id;
		if (!$mysqli->query($sql) || $mysqli->affected_rows === 0) {
			$mysqli->query('UPDATE `erp_clients` SET ' . implode(', ', $set) . ' ORDER BY `id` ASC LIMIT 1');
		}
		$mysqli->close();
	}
}
