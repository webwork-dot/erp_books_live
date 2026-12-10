<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * School Model
 *
 * Handles database operations for school management
 *
 * @package		ERP
 * @subpackage	Models
 * @category	Models
 * @author		ERP Team
 */
class School_model extends CI_Model
{
	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		parent::__construct();
		// Use default database connection (will be switched to vendor database by Vendor_base)
		// Do not load separate connection - use $this->db which is switched to vendor database
	}
	
	/**
	 * Get all schools by vendor
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @param	array	$filters	Optional filters
	 * @param	int	$limit		Limit (for pagination)
	 * @param	int	$offset		Offset (for pagination)
	 * @return	array	Array of schools
	 */
	public function getSchoolsByVendor($vendor_id, $filters = array(), $limit = NULL, $offset = 0)
	{
		$this->db->select('erp_schools.*, states.name as state_name, cities.name as city_name');
		$this->db->from('erp_schools');
		$this->db->join('states', 'states.id = erp_schools.state_id', 'left');
		$this->db->join('cities', 'cities.id = erp_schools.city_id', 'left');
		$this->db->where('erp_schools.vendor_id', $vendor_id);
		
		if (isset($filters['status']))
		{
			$this->db->where('erp_schools.status', $filters['status']);
		}
		
		if (isset($filters['search']))
		{
			$this->db->group_start();
			$this->db->like('erp_schools.school_name', $filters['search']);
			$this->db->or_like('erp_schools.school_board', $filters['search']);
			$this->db->or_like('erp_schools.admin_email', $filters['search']);
			$this->db->group_end();
		}
		
		$this->db->order_by('erp_schools.created_at', 'DESC');
		
		if ($limit !== NULL)
		{
			$this->db->limit($limit, $offset);
		}
		
		$query = $this->db->get();
		
		return $query->result_array();
	}
	
	/**
	 * Get school by ID
	 *
	 * @param	int	$school_id	School ID
	 * @param	int	$vendor_id	Vendor ID (for security)
	 * @return	array|NULL	School data or NULL if not found
	 */
	public function getSchoolById($school_id, $vendor_id = NULL)
	{
		$this->db->select('erp_schools.*, states.name as state_name, cities.name as city_name');
		$this->db->from('erp_schools');
		$this->db->join('states', 'states.id = erp_schools.state_id', 'left');
		$this->db->join('cities', 'cities.id = erp_schools.city_id', 'left');
		$this->db->where('erp_schools.id', $school_id);
		
		if ($vendor_id !== NULL)
		{
			$this->db->where('erp_schools.vendor_id', $vendor_id);
		}
		
		$query = $this->db->get();
		
		if ($query->num_rows() > 0)
		{
			return $query->row_array();
		}
		
		return NULL;
	}
	
	/**
	 * Create school
	 *
	 * @param	array	$data	School data
	 * @return	int|FALSE	School ID on success, FALSE on failure
	 */
	public function createSchool($data)
	{
		// Hash admin password if provided
		if (isset($data['admin_password']) && !empty($data['admin_password']))
		{
			$data['admin_password'] = sha1($data['admin_password']);
		}
		
		$this->db->insert('erp_schools', $data);
		
		if ($this->db->affected_rows() > 0)
		{
			return $this->db->insert_id();
		}
		
		return FALSE;
	}
	
	/**
	 * Update school
	 *
	 * @param	int	$school_id	School ID
	 * @param	array	$data		School data
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function updateSchool($school_id, $data)
	{
		// Hash admin password if provided
		if (isset($data['admin_password']) && !empty($data['admin_password']))
		{
			$data['admin_password'] = sha1($data['admin_password']);
		}
		else
		{
			// Don't update password if not provided
			unset($data['admin_password']);
		}
		
		// Don't update if data array is empty
		if (empty($data))
		{
			return TRUE; // Nothing to update, consider it successful
		}
		
		$this->db->where('id', $school_id);
		$this->db->update('erp_schools', $data);
		
		$error = $this->db->error();
		
		// Check for database errors
		// Return TRUE if query executed successfully (even if no rows were affected)
		// This handles the case where data hasn't changed but query executed successfully
		// MySQL returns 0 affected rows when UPDATE doesn't change any values, but query still succeeds
		// CodeIgniter's error() returns array with 'code' and 'message' keys
		// If code is 0 or empty, and message is empty, there's no error
		if (isset($error['code']) && $error['code'] != 0)
		{
			// There's a database error
			log_message('error', 'School update failed: ' . json_encode($error));
			return FALSE;
		}
		
		// No error - query executed successfully (even if 0 rows affected)
		return TRUE;
	}
	
	/**
	 * Delete school
	 *
	 * @param	int	$school_id	School ID
	 * @param	int	$vendor_id	Vendor ID (for security)
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function deleteSchool($school_id, $vendor_id = NULL)
	{
		$this->db->where('id', $school_id);
		
		if ($vendor_id !== NULL)
		{
			$this->db->where('vendor_id', $vendor_id);
		}
		
		$this->db->delete('erp_schools');
		
		return $this->db->affected_rows() > 0;
	}
	
	/**
	 * Get school images
	 *
	 * @param	int	$school_id	School ID
	 * @return	array	Array of images
	 */
	public function getSchoolImages($school_id)
	{
		$this->db->where('school_id', $school_id);
		$this->db->order_by('is_primary', 'DESC');
		$this->db->order_by('display_order', 'ASC');
		$query = $this->db->get('erp_school_images');
		
		return $query->result_array();
	}
	
	/**
	 * Add school image
	 *
	 * @param	array	$data	Image data
	 * @return	int|FALSE	Image ID on success, FALSE on failure
	 */
	public function addSchoolImage($data)
	{
		$this->db->insert('erp_school_images', $data);
		
		if ($this->db->affected_rows() > 0)
		{
			return $this->db->insert_id();
		}
		
		return FALSE;
	}
	
	/**
	 * Delete school image
	 *
	 * @param	int	$image_id	Image ID
	 * @param	int	$school_id	School ID (for security)
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function deleteSchoolImage($image_id, $school_id = NULL)
	{
		$this->db->where('id', $image_id);
		
		if ($school_id !== NULL)
		{
			$this->db->where('school_id', $school_id);
		}
		
		$this->db->delete('erp_school_images');
		
		return $this->db->affected_rows() > 0;
	}
	/**
	 * Delete all images for a school
	 *
	 * @param int $school_id
	 * @return bool
	 */
	public function deleteSchoolImagesBySchool($school_id)
	{
		$this->db->where('school_id', $school_id)
				->delete('erp_school_images');

		return $this->db->affected_rows() > 0;
	}
	
	/**
	 * Set primary image
	 *
	 * @param	int	$image_id	Image ID
	 * @param	int	$school_id	School ID
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function setPrimaryImage($image_id, $school_id)
	{
		// First, unset all primary images for this school
		$this->db->where('school_id', $school_id);
		$this->db->update('erp_school_images', array('is_primary' => 0));
		
		// Then set the selected image as primary
		$this->db->where('id', $image_id);
		$this->db->where('school_id', $school_id);
		$this->db->update('erp_school_images', array('is_primary' => 1));
		
		return $this->db->affected_rows() > 0;
	}
	
	/**
	 * Get total schools by vendor
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @param	array	$filters	Optional filters
	 * @return	int	Total number of schools
	 */
	public function getTotalSchoolsByVendor($vendor_id, $filters = array())
	{
		$this->db->where('erp_schools.vendor_id', $vendor_id);
		
		if (isset($filters['status']))
		{
			$this->db->where('erp_schools.status', $filters['status']);
		}
		
		if (isset($filters['search']))
		{
			$this->db->group_start();
			$this->db->like('erp_schools.school_name', $filters['search']);
			$this->db->or_like('erp_schools.school_board', $filters['search']);
			$this->db->or_like('erp_schools.admin_email', $filters['search']);
			$this->db->group_end();
		}
		
		return $this->db->count_all_results('erp_schools');
	}
	
	/**
	 * Save school boards (many-to-many)
	 *
	 * @param	int	$school_id	School ID
	 * @param	array	$board_ids	Array of board IDs
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function saveSchoolBoards($school_id, $board_ids)
	{
		// Delete existing mappings
		$this->db->where('school_id', $school_id);
		$this->db->delete('erp_school_boards_mapping');
		
		// Insert new mappings
		if (!empty($board_ids) && is_array($board_ids))
		{
			foreach ($board_ids as $board_id)
			{
				$mapping_data = array(
					'school_id' => $school_id,
					'board_id' => (int)$board_id
				);
				$this->db->insert('erp_school_boards_mapping', $mapping_data);
				
				// Check for errors
				$error = $this->db->error();
				if (isset($error['code']) && $error['code'] != 0)
				{
					log_message('error', 'Failed to save school board mapping: ' . json_encode($error));
					return FALSE;
				}
			}
		}
		
		return TRUE;
	}
	
	/**
	 * Get school board IDs
	 *
	 * @param	int	$school_id	School ID
	 * @return	array	Array of board IDs
	 */
	public function getSchoolBoardIds($school_id)
	{
		$this->db->select('board_id');
		$this->db->from('erp_school_boards_mapping');
		$this->db->where('school_id', $school_id);
		$query = $this->db->get();
		
		$board_ids = array();
		if ($query->num_rows() > 0)
		{
			foreach ($query->result_array() as $row)
			{
				$board_ids[] = $row['board_id'];
			}
		}
		
		return $board_ids;
	}
	
	/**
	 * Get school board names (comma-separated)
	 *
	 * @param	int	$school_id	School ID
	 * @return	string	Comma-separated board names
	 */
	public function getSchoolBoardNames($school_id)
	{
		$this->db->select('erp_school_boards.board_name');
		$this->db->from('erp_school_boards_mapping');
		$this->db->join('erp_school_boards', 'erp_school_boards.id = erp_school_boards_mapping.board_id', 'inner');
		$this->db->where('erp_school_boards_mapping.school_id', $school_id);
		$this->db->order_by('erp_school_boards.board_name', 'ASC');
		$query = $this->db->get();
		
		$board_names = array();
		if ($query->num_rows() > 0)
		{
			foreach ($query->result_array() as $row)
			{
				$board_names[] = $row['board_name'];
			}
		}
		
		return implode(', ', $board_names);
	}
	
	/**
	 * Get board names from comma-separated IDs
	 *
	 * @param	string	$board_ids	Comma-separated board IDs (e.g., "10,7,8")
	 * @return	string	Comma-separated board names
	 */
	public function getBoardNamesFromIds($board_ids)
	{
		if (empty($board_ids))
		{
			return '';
		}
		
		$ids = explode(',', $board_ids);
		$ids = array_filter(array_map('trim', $ids));
		
		if (empty($ids))
		{
			return '';
		}
		
		$this->db->select('board_name');
		$this->db->from('erp_school_boards');
		$this->db->where_in('id', $ids);
		$this->db->order_by('board_name', 'ASC');
		$query = $this->db->get();
		
		$board_names = array();
		if ($query->num_rows() > 0)
		{
			foreach ($query->result_array() as $row)
			{
				$board_names[] = $row['board_name'];
			}
		}
		
		return implode(', ', $board_names);
	}

	/**
	 * Toggle payment required status for school
	 *
	 * @param	int		$school_id	School ID
	 * @param	int		$status		0 = pay later only, 1 = pay online only, 2 = both
	 * @param	int		$vendor_id	Vendor ID (for security)
	 * @return	array	Result array with status and message
	 */
	public function togglePaymentRequired($school_id, $status, $vendor_id = NULL)
	{
		$status = (int)$status;
		// Validate status
		if (!in_array($status, array(0, 1, 2), TRUE))
		{
			return array(
				'status' => 'error',
				'message' => 'Invalid status value. Must be 0 (pay later), 1 (pay online), or 2 (both).'
			);
		}

		// Verify school exists and belongs to vendor
		$school = $this->getSchoolById($school_id, $vendor_id);
		if (!$school)
		{
			return array(
				'status' => 'error',
				'message' => 'School not found or you do not have permission to edit it.'
			);
		}

		// Update payment required status
		$update_data = array(
			'is_payment_required' => $status
		);

		$this->db->where('id', $school_id);
		if ($this->db->update('erp_schools', $update_data))
		{
			if ($status === 1) {
				$message = 'Pay online only.';
			} elseif ($status === 2) {
				$message = 'Customers can pay online or pay later.';
			} else {
				$message = 'Pay later only.';
			}
			return array(
				'status' => 'success',
				'message' => $message,
				'data' => array('is_payment_required' => $status)
			);
		}
		else
		{
			return array(
				'status' => 'error',
				'message' => 'Failed to update payment required status.'
			);
		}
	}

	/**
	 * Toggle deliver at school status for school
	 *
	 * @param	int		$school_id	School ID
	 * @param	int		$status		New status (1 = deliver at school/address required, 0 = no address required)
	 * @param	int		$vendor_id	Vendor ID (for security)
	 * @return	array	Result array with status and message
	 */
	public function toggleDeliverAtSchool($school_id, $status, $vendor_id = NULL)
	{
		// Validate status
		if (!in_array($status, [0, 1]))
		{
			return array(
				'status' => 'error',
				'message' => 'Invalid status value. Must be 0 or 1.'
			);
		}

		// Verify school exists and belongs to vendor
		$school = $this->getSchoolById($school_id, $vendor_id);
		if (!$school)
		{
			return array(
				'status' => 'error',
				'message' => 'School not found or you do not have permission to edit it.'
			);
		}

		// Update deliver at school status
		$update_data = array(
			'deliver_at_school' => (int)$status
		);

		$this->db->where('id', $school_id);
		if ($this->db->update('erp_schools', $update_data))
		{
			$message = $status == 1 ? 'Delivery at school is now enabled (address required).' : 'Delivery at school is now disabled (no address required).';
			return array(
				'status' => 'success',
				'message' => $message,
				'data' => array('deliver_at_school' => (int)$status)
			);
		}
		else
		{
			return array(
				'status' => 'error',
				'message' => 'Failed to update deliver at school status.'
			);
		}
	}

	/**
	 * Ensure delivery option columns exist on schools/branches (safe to call repeatedly).
	 *
	 * @return	void
	 */
	public function ensureDeliveryOptionColumns()
	{
		if ($this->db->table_exists('erp_schools'))
		{
			if (!$this->db->field_exists('deliver_at_home', 'erp_schools'))
			{
				$this->db->query("ALTER TABLE `erp_schools` ADD COLUMN `deliver_at_home` TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'Allow home delivery (1=Yes)' AFTER `deliver_at_school`");
			}
			if (!$this->db->field_exists('deliver_at_store', 'erp_schools'))
			{
				$this->db->query("ALTER TABLE `erp_schools` ADD COLUMN `deliver_at_store` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Allow store pickup (1=Yes)' AFTER `deliver_at_home`");
			}
			if (!$this->db->field_exists('deliver_at_stall', 'erp_schools'))
			{
				$this->db->query("ALTER TABLE `erp_schools` ADD COLUMN `deliver_at_stall` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Collect from stall exclusive (1=Yes)' AFTER `deliver_at_store`");
			}
			if (!$this->db->field_exists('stall_note', 'erp_schools'))
			{
				$this->db->query("ALTER TABLE `erp_schools` ADD COLUMN `stall_note` TEXT NULL COMMENT 'Note shown at storefront checkout when Collect from stall is enabled' AFTER `deliver_at_stall`");
			}
			if (!$this->db->field_exists('default_stall_id', 'erp_schools'))
			{
				$this->db->query("ALTER TABLE `erp_schools` ADD COLUMN `default_stall_id` INT(10) UNSIGNED NULL DEFAULT NULL COMMENT 'Selected stall warehouse for website stall orders' AFTER `stall_note`");
			}
		}
		if ($this->db->table_exists('erp_school_branches'))
		{
			if (!$this->db->field_exists('deliver_at_home', 'erp_school_branches'))
			{
				$this->db->query("ALTER TABLE `erp_school_branches` ADD COLUMN `deliver_at_home` TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'Allow home delivery (1=Yes)' AFTER `deliver_at_school`");
			}
			if (!$this->db->field_exists('deliver_at_store', 'erp_school_branches'))
			{
				$this->db->query("ALTER TABLE `erp_school_branches` ADD COLUMN `deliver_at_store` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Allow store pickup (1=Yes)' AFTER `deliver_at_home`");
			}
			if (!$this->db->field_exists('deliver_at_stall', 'erp_school_branches'))
			{
				$this->db->query("ALTER TABLE `erp_school_branches` ADD COLUMN `deliver_at_stall` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Collect from stall exclusive (1=Yes)' AFTER `deliver_at_store`");
			}
		}
		if ($this->db->table_exists('tbl_order_details'))
		{
			if (!$this->db->field_exists('delivery_mode', 'tbl_order_details'))
			{
				$this->db->query("ALTER TABLE `tbl_order_details` ADD COLUMN `delivery_mode` VARCHAR(20) NOT NULL DEFAULT 'home' COMMENT 'home|school|store|stall' AFTER `is_deliver_at_school`");
			}
			if (!$this->db->field_exists('store_address', 'tbl_order_details'))
			{
				$this->db->query("ALTER TABLE `tbl_order_details` ADD COLUMN `store_address` TEXT NULL COMMENT 'Snapshot of vendor store address when delivery_mode=store' AFTER `delivery_mode`");
			}
			if (!$this->db->field_exists('store_pincode', 'tbl_order_details'))
			{
				$this->db->query("ALTER TABLE `tbl_order_details` ADD COLUMN `store_pincode` VARCHAR(20) NULL COMMENT 'Snapshot of vendor store pincode when delivery_mode=store' AFTER `store_address`");
			}
		}

		// Clear CI field-name cache so later field_exists() sees new columns
		if (isset($this->db->data_cache['field_names']))
		{
			unset($this->db->data_cache['field_names']['erp_schools']);
			unset($this->db->data_cache['field_names']['erp_school_branches']);
			unset($this->db->data_cache['field_names']['tbl_order_details']);
		}
	}

	/**
	 * Save school delivery options (school / home / store / stall). At least one must be ON.
	 * Stall is exclusive and clears the other three.
	 *
	 * @param	int		$school_id
	 * @param	array	$flags	keys: deliver_at_school, deliver_at_home, deliver_at_store, deliver_at_stall
	 * @param	int|null	$vendor_id
	 * @return	array
	 */
	public function updateDeliveryOptions($school_id, $flags, $vendor_id = NULL)
	{
		$this->ensureDeliveryOptionColumns();

		$school = $this->getSchoolById($school_id, $vendor_id);
		if (!$school)
		{
			return array(
				'status' => 'error',
				'message' => 'School not found or you do not have permission to edit it.'
			);
		}

		$deliver_at_stall = !empty($flags['deliver_at_stall']) ? 1 : 0;
		$deliver_at_school = !empty($flags['deliver_at_school']) ? 1 : 0;
		$deliver_at_home = !empty($flags['deliver_at_home']) ? 1 : 0;
		$deliver_at_store = !empty($flags['deliver_at_store']) ? 1 : 0;

		if ($deliver_at_stall === 1)
		{
			$deliver_at_school = 0;
			$deliver_at_home = 0;
			$deliver_at_store = 0;
		}
		elseif ($deliver_at_school === 1 && $deliver_at_home === 1)
		{
			// School and Home are mutually exclusive; Store may combine with either
			$deliver_at_home = 0;
		}

		if (($deliver_at_school + $deliver_at_home + $deliver_at_store + $deliver_at_stall) < 1)
		{
			return array(
				'status' => 'error',
				'message' => 'At least one delivery option must be enabled.'
			);
		}

		$stall_note = array_key_exists('stall_note', $flags) ? trim((string) $flags['stall_note']) : NULL;
		$default_stall_id = array_key_exists('default_stall_id', $flags) ? (int) $flags['default_stall_id'] : NULL;
		$update_data = array(
			'deliver_at_school' => $deliver_at_school,
			'deliver_at_home' => $deliver_at_home,
			'deliver_at_store' => $deliver_at_store,
			'deliver_at_stall' => $deliver_at_stall
		);
		if ($stall_note !== NULL && $this->db->field_exists('stall_note', 'erp_schools'))
		{
			$update_data['stall_note'] = $stall_note !== '' ? $stall_note : NULL;
		}
		if ($default_stall_id !== NULL && $this->db->field_exists('default_stall_id', 'erp_schools'))
		{
			$update_data['default_stall_id'] = ($deliver_at_stall && $default_stall_id > 0) ? $default_stall_id : NULL;
		}

		$this->db->where('id', (int) $school_id);
		$ok = $this->db->update('erp_schools', $update_data);
		$db_error = $this->db->error();

		if ($ok)
		{
			return array(
				'status' => 'success',
				'message' => 'Delivery options updated.',
				'data' => array(
					'deliver_at_school' => $deliver_at_school,
					'deliver_at_home' => $deliver_at_home,
					'deliver_at_store' => $deliver_at_store,
					'deliver_at_stall' => $deliver_at_stall,
					'stall_note' => $stall_note !== NULL ? $stall_note : ''
				)
			);
		}

		$err_msg = 'Failed to update delivery options.';
		if (!empty($db_error['message']))
		{
			$err_msg .= ' ' . $db_error['message'];
		}

		return array(
			'status' => 'error',
			'message' => $err_msg
		);
	}

	/**
	 * Generate a unique short_code for school share URLs.
	 *
	 * @param	int	$length	Code length (default 8)
	 * @return	string
	 */
	public function generateUniqueShortCode($length = 8)
	{
		if (!$this->db->field_exists('short_code', 'erp_schools'))
		{
			throw new RuntimeException('Column short_code does not exist on erp_schools. Run schema migrations.');
		}

		$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
		$alphabet_len = strlen($alphabet);
		$max_attempts = 40;

		for ($attempt = 0; $attempt < $max_attempts; $attempt++)
		{
			$code = '';
			try
			{
				$bytes = random_bytes($length);
				for ($i = 0; $i < $length; $i++)
				{
					$code .= $alphabet[ord($bytes[$i]) % $alphabet_len];
				}
			}
			catch (Exception $e)
			{
				for ($i = 0; $i < $length; $i++)
				{
					$code .= $alphabet[mt_rand(0, $alphabet_len - 1)];
				}
			}

			$this->db->where('short_code', $code);
			$exists = $this->db->count_all_results('erp_schools') > 0;
			if (!$exists)
			{
				return $code;
			}
		}

		throw new RuntimeException('Unable to generate a unique school short_code');
	}

	/**
	 * Ensure school has a short_code; create and persist if missing.
	 *
	 * @param	int		$school_id		School ID
	 * @param	string|null	$existing_code	Existing code if already loaded
	 * @return	string|null	Short code or NULL on failure
	 */
	public function ensureShortCode($school_id, $existing_code = NULL)
	{
		$school_id = (int) $school_id;
		if ($school_id <= 0)
		{
			return NULL;
		}

		if (!$this->db->field_exists('short_code', 'erp_schools'))
		{
			return NULL;
		}

		if ($existing_code !== NULL && $existing_code !== '')
		{
			return (string) $existing_code;
		}

		$row = $this->db->select('short_code')->where('id', $school_id)->get('erp_schools')->row_array();
		if (!empty($row['short_code']))
		{
			return (string) $row['short_code'];
		}

		try
		{
			$code = $this->generateUniqueShortCode(8);
		}
		catch (Exception $e)
		{
			log_message('error', 'ensureShortCode generate failed: ' . $e->getMessage());
			return NULL;
		}

		if (!$this->updateSchool($school_id, array('short_code' => $code)))
		{
			return NULL;
		}

		return $code;
	}

	/**
	 * Force a new unique short_code for a school (revokes previous share link).
	 *
	 * @param	int	$school_id
	 * @param	int|null	$vendor_id
	 * @return	string|null	New short code or NULL on failure
	 */
	public function regenerateShortCode($school_id, $vendor_id = NULL)
	{
		if (!$this->db->field_exists('short_code', 'erp_schools'))
		{
			return NULL;
		}

		$school = $this->getSchoolById($school_id, $vendor_id);
		if (!$school)
		{
			return NULL;
		}

		try
		{
			$code = $this->generateUniqueShortCode(8);
		}
		catch (Exception $e)
		{
			log_message('error', 'regenerateShortCode generate failed: ' . $e->getMessage());
			return NULL;
		}

		if (!$this->updateSchool($school_id, array('short_code' => $code)))
		{
			return NULL;
		}

		return $code;
	}

	/**
	 * Get school by short share code
	 *
	 * @param	string	$short_code
	 * @return	array|NULL
	 */
	public function getSchoolByShortCode($short_code)
	{
		if (!$this->db->field_exists('short_code', 'erp_schools'))
		{
			return NULL;
		}

		$short_code = trim((string) $short_code);
		if ($short_code === '')
		{
			return NULL;
		}

		$this->db->from('erp_schools');
		$this->db->where('short_code', $short_code);
		$this->db->limit(1);
		$query = $this->db->get();

		if ($query->num_rows() > 0)
		{
			return $query->row_array();
		}

		return NULL;
	}
}

