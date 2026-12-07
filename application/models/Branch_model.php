<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Branch Model
 *
 * Handles database operations for school branch management
 *
 * @package		ERP
 * @subpackage	Models
 * @category	Models
 * @author		ERP Team
 */
class Branch_model extends CI_Model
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
	 * Get all branches by vendor
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @param	array	$filters	Optional filters
	 * @param	int	$limit		Limit (for pagination)
	 * @param	int	$offset		Offset (for pagination)
	 * @return	array	Array of branches
	 */
	public function getBranchesByVendor($vendor_id, $filters = array(), $limit = NULL, $offset = 0)
	{
		$this->db->select('erp_school_branches.*, erp_schools.school_name, states.name as state_name, cities.name as city_name');
		$this->db->from('erp_school_branches');
		$this->db->join('erp_schools', 'erp_schools.id = erp_school_branches.school_id', 'left');
		$this->db->join('states', 'states.id = erp_school_branches.state_id', 'left');
		$this->db->join('cities', 'cities.id = erp_school_branches.city_id', 'left');
		$this->db->where('erp_school_branches.vendor_id', $vendor_id);
		
		if (isset($filters['school_id']))
		{
			$this->db->where('erp_school_branches.school_id', $filters['school_id']);
		}
		
		if (isset($filters['status']))
		{
			$this->db->where('erp_school_branches.status', $filters['status']);
		}
		
		if (isset($filters['search']))
		{
			$this->db->group_start();
			$this->db->like('erp_school_branches.branch_name', $filters['search']);
			$this->db->or_like('erp_school_branches.address', $filters['search']);
			$this->db->or_like('erp_schools.school_name', $filters['search']);
			$this->db->group_end();
		}
		
		$this->db->order_by('erp_school_branches.created_at', 'DESC');
		
		if ($limit !== NULL)
		{
			$this->db->limit($limit, $offset);
		}
		
		$query = $this->db->get();
		
		return $query->result_array();
	}
	
	/**
	 * Get branch by ID
	 *
	 * @param	int	$branch_id	Branch ID
	 * @param	int	$vendor_id	Vendor ID (for security)
	 * @return	array|NULL	Branch data or NULL if not found
	 */
	public function getBranchById($branch_id, $vendor_id = NULL)
	{
		$this->db->select('erp_school_branches.*, erp_schools.school_name, states.name as state_name, cities.name as city_name');
		$this->db->from('erp_school_branches');
		$this->db->join('erp_schools', 'erp_schools.id = erp_school_branches.school_id', 'left');
		$this->db->join('states', 'states.id = erp_school_branches.state_id', 'left');
		$this->db->join('cities', 'cities.id = erp_school_branches.city_id', 'left');
		$this->db->where('erp_school_branches.id', $branch_id);
		
		if ($vendor_id !== NULL)
		{
			$this->db->where('erp_school_branches.vendor_id', $vendor_id);
		}
		
		$query = $this->db->get();
		
		if ($query->num_rows() > 0)
		{
			return $query->row_array();
		}
		
		return NULL;
	}
	
	/**
	 * Create branch
	 *
	 * @param	array	$data	Branch data
	 * @return	int|FALSE	Branch ID on success, FALSE on failure
	 */
	public function createBranch($data)
	{
		$this->db->insert('erp_school_branches', $data);
		
		if ($this->db->affected_rows() > 0)
		{
			return $this->db->insert_id();
		}
		
		return FALSE;
	}
	
	/**
	 * Update branch
	 *
	 * @param	int	$branch_id	Branch ID
	 * @param	array	$data		Branch data
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function updateBranch($branch_id, $data)
	{
		// Don't update if data array is empty
		if (empty($data))
		{
			return TRUE;
		}
		
		$this->db->where('id', $branch_id);
		$this->db->update('erp_school_branches', $data);
		
		$error = $this->db->error();
		
		if (isset($error['code']) && $error['code'] != 0)
		{
			log_message('error', 'Branch update failed: ' . json_encode($error));
			return FALSE;
		}
		
		return TRUE;
	}
	
	/**
	 * Delete branch
	 *
	 * @param	int	$branch_id	Branch ID
	 * @param	int	$vendor_id	Vendor ID (for security)
	 * @return	bool	TRUE on success, FALSE on failure
	 */
	public function deleteBranch($branch_id, $vendor_id = NULL)
	{
		$this->db->where('id', $branch_id);
		
		if ($vendor_id !== NULL)
		{
			$this->db->where('vendor_id', $vendor_id);
		}
		
		$this->db->delete('erp_school_branches');
		
		return $this->db->affected_rows() > 0;
	}
	
	/**
	 * Get total branches by vendor
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @param	array	$filters	Optional filters
	 * @return	int	Total number of branches
	 */
	public function getTotalBranchesByVendor($vendor_id, $filters = array())
	{
		$this->db->from('erp_school_branches');
		$this->db->where('erp_school_branches.vendor_id', $vendor_id);
		
		if (isset($filters['school_id']))
		{
			$this->db->where('erp_school_branches.school_id', $filters['school_id']);
		}
		
		if (isset($filters['status']))
		{
			$this->db->where('erp_school_branches.status', $filters['status']);
		}
		
		if (isset($filters['search']))
		{
			$this->db->group_start();
			$this->db->like('erp_school_branches.branch_name', $filters['search']);
			$this->db->or_like('erp_school_branches.address', $filters['search']);
			$this->db->group_end();
		}
		
		return $this->db->count_all_results();
	}
	
	/**
	 * Get branches by school
	 *
	 * @param	int	$school_id	School ID
	 * @param	int	$vendor_id	Vendor ID (for security)
	 * @return	array	Array of branches
	 */
	public function getBranchesBySchool($school_id, $vendor_id = NULL)
	{
		$this->db->select('erp_school_branches.*, states.name as state_name, cities.name as city_name');
		$this->db->from('erp_school_branches');
		$this->db->join('states', 'states.id = erp_school_branches.state_id', 'left');
		$this->db->join('cities', 'cities.id = erp_school_branches.city_id', 'left');
		$this->db->where('erp_school_branches.school_id', $school_id);
		
		if ($vendor_id !== NULL)
		{
			$this->db->where('erp_school_branches.vendor_id', $vendor_id);
		}
		
		$this->db->order_by('erp_school_branches.branch_name', 'ASC');
		
		$query = $this->db->get();
		
		return $query->result_array();
	}

	/**
	 * Toggle payment required status for branch
	 *
	 * @param	int		$branch_id	Branch ID
	 * @param	int		$status		New status (1 = payment required, 0 = payment not required)
	 * @param	int		$vendor_id	Vendor ID (for security)
	 * @return	array	Result array with status and message
	 */
	public function togglePaymentRequired($branch_id, $status, $vendor_id = NULL)
	{
		// Validate status
		$status = (int)$status;
		if (!in_array($status, array(0, 1, 2), TRUE))
		{
			return array(
				'status' => 'error',
				'message' => 'Invalid status value. Must be 0 (pay later), 1 (pay online), or 2 (both).'
			);
		}

		// Verify branch exists and belongs to vendor
		$branch = $this->getBranchById($branch_id, $vendor_id);
		if (!$branch)
		{
			return array(
				'status' => 'error',
				'message' => 'Branch not found or you do not have permission to edit it.'
			);
		}

		// Update payment required status
		$update_data = array(
			'is_payment_required' => $status
		);

		$this->db->where('id', $branch_id);
		if ($this->db->update('erp_school_branches', $update_data))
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
	 * Update payment required status for all branches of a school
	 *
	 * @param	int		$school_id	School ID
	 * @param	int		$status		0 = pay later, 1 = pay online, 2 = both
	 * @param	int		$vendor_id	Vendor ID (for security)
	 * @return	array	Result array with status and message
	 */
	public function updatePaymentRequiredForSchoolBranches($school_id, $status, $vendor_id = NULL)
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

		// Update all branches for this school
		$this->db->where('school_id', $school_id);
		if ($vendor_id !== NULL)
		{
			$this->db->where('vendor_id', $vendor_id);
		}

		$update_data = array(
			'is_payment_required' => $status
		);

		if ($this->db->update('erp_school_branches', $update_data))
		{
			if ($status === 1) {
				$message = 'Pay online only for all branches.';
			} elseif ($status === 2) {
				$message = 'Pay online or pay later for all branches.';
			} else {
				$message = 'Pay later only for all branches.';
			}
			return array(
				'status' => 'success',
				'message' => $message,
				'affected_rows' => $this->db->affected_rows()
			);
		}
		else
		{
			return array(
				'status' => 'error',
				'message' => 'Failed to update payment required status for branches.'
			);
		}
	}

	/**
	 * Toggle deliver at school status for branch
	 *
	 * @param	int		$branch_id	Branch ID
	 * @param	int		$status		New status (1 = deliver at school/address required, 0 = no address required)
	 * @param	int		$vendor_id	Vendor ID (for security)
	 * @return	array	Result array with status and message
	 */
	public function toggleDeliverAtSchool($branch_id, $status, $vendor_id = NULL)
	{
		// Validate status
		if (!in_array($status, [0, 1]))
		{
			return array(
				'status' => 'error',
				'message' => 'Invalid status value. Must be 0 or 1.'
			);
		}

		// Verify branch exists and belongs to vendor
		$branch = $this->getBranchById($branch_id, $vendor_id);
		if (!$branch)
		{
			return array(
				'status' => 'error',
				'message' => 'Branch not found or you do not have permission to edit it.'
			);
		}

		// Update deliver at school status
		$update_data = array(
			'deliver_at_school' => (int)$status
		);

		$this->db->where('id', $branch_id);
		if ($this->db->update('erp_school_branches', $update_data))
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
	 * Update deliver at school status for all branches of a school
	 *
	 * @param	int		$school_id	School ID
	 * @param	int		$status		New status (1 = deliver at school, 0 = no address required)
	 * @param	int		$vendor_id	Vendor ID (for security)
	 * @return	array	Result array with status and message
	 */
	public function updateDeliverAtSchoolForSchoolBranches($school_id, $status, $vendor_id = NULL)
	{
		// Validate status
		if (!in_array($status, [0, 1]))
		{
			return array(
				'status' => 'error',
				'message' => 'Invalid status value. Must be 0 or 1.'
			);
		}

		// Update all branches for this school
		$this->db->where('school_id', $school_id);
		if ($vendor_id !== NULL)
		{
			$this->db->where('vendor_id', $vendor_id);
		}

		$update_data = array(
			'deliver_at_school' => (int)$status
		);

		if ($this->db->update('erp_school_branches', $update_data))
		{
			$message = $status == 1 ? 'Delivery at school is now enabled for all branches.' : 'Delivery at school is now disabled for all branches.';
			return array(
				'status' => 'success',
				'message' => $message,
				'affected_rows' => $this->db->affected_rows()
			);
		}
		else
		{
			return array(
				'status' => 'error',
				'message' => 'Failed to update deliver at school status for branches.'
			);
		}
	}

	/**
	 * Sync delivery options to all branches of a school.
	 *
	 * @param	int		$school_id
	 * @param	array	$flags	deliver_at_school, deliver_at_home, deliver_at_store, deliver_at_stall
	 * @param	int|null	$vendor_id
	 * @return	array
	 */
	public function updateDeliveryOptionsForSchoolBranches($school_id, $flags, $vendor_id = NULL)
	{
		if (!$this->db->table_exists('erp_school_branches'))
		{
			return array(
				'status' => 'success',
				'message' => 'No branches table; skipped.',
				'affected_rows' => 0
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
			$deliver_at_home = 0;
		}

		// School_model::ensureDeliveryOptionColumns() runs before this
		$update_data = array(
			'deliver_at_school' => $deliver_at_school,
			'deliver_at_home' => $deliver_at_home,
			'deliver_at_store' => $deliver_at_store,
			'deliver_at_stall' => $deliver_at_stall
		);
		if (!$this->db->field_exists('deliver_at_stall', 'erp_school_branches'))
		{
			unset($update_data['deliver_at_stall']);
		}

		$this->db->where('school_id', (int) $school_id);
		if ($vendor_id !== NULL)
		{
			$this->db->where('vendor_id', $vendor_id);
		}

		// No matching branches is OK — still success for school-level save
		@$this->db->update('erp_school_branches', $update_data);
		return array(
			'status' => 'success',
			'message' => 'Branch delivery options synced.',
			'affected_rows' => $this->db->affected_rows()
		);
	}
}

