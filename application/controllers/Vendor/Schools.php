<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Vendor Schools Controller
 *
 * Handles school management for vendors
 *
 * @package		ERP
 * @subpackage	Controllers
 * @category	Controllers
 * @author		ERP Team
 */

// Load base controller
require_once(APPPATH . 'controllers/Vendor/Vendor_base.php');

class Schools extends Vendor_base
{
	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		parent::__construct();
		$this->load->model('School_model');
		$this->load->model('Location_model');
		$this->load->model('School_board_model');
		$this->load->model('Branch_model');
		$this->load->model('Activity_log_model');
		$this->load->library('form_validation');
		$this->load->helper('file');
		$this->requireStaffModule('schools');
	}

	/**
	 * List all schools
	 *
	 * @return	void
	 */
	public function index()
	{
		// Ensure delivery option columns exist (home / store)
		$this->School_model->ensureDeliveryOptionColumns();

		// Get filters
		$filters = array();
		if ($this->input->get('status')) {
			$filters['status'] = $this->input->get('status');
		}
		if ($this->input->get('search')) {
			$filters['search'] = $this->input->get('search');
		}

		// Pagination
		$per_page = 10;
		$page = (int) $this->input->get('page');
		if ($page < 1)
			$page = 1;
		$offset = ($page - 1) * $per_page;

		// Get total count for pagination
		$total_schools = $this->School_model->getTotalSchoolsByVendor($this->current_vendor['id'], $filters);

		// Get schools with pagination
		$schools = $this->School_model->getSchoolsByVendor($this->current_vendor['id'], $filters, $per_page, $offset);

		// Convert board IDs to board names for display and fetch school images
		foreach ($schools as &$school) {
			if (!empty($school['school_board'])) {
				// school_board contains comma-separated IDs, convert to names
				$school['school_board_names'] = $this->School_model->getBoardNamesFromIds($school['school_board']);
			} else {
				$school['school_board_names'] = '';
			}

			// Get school image (primary first, then first available)
			$school['thumbnail'] = NULL;
			if (!empty($school['id'])) {
				$this->db->select('image_path');
				$this->db->from('erp_school_images');
				$this->db->where('school_id', $school['id']);
				$this->db->where('is_primary', 1);
				$this->db->limit(1);
				$school_image = $this->db->get()->row_array();
				if (!$school_image) {
					$this->db->select('image_path');
					$this->db->from('erp_school_images');
					$this->db->where('school_id', $school['id']);
					$this->db->order_by('id', 'ASC');
					$this->db->limit(1);
					$school_image = $this->db->get()->row_array();
				}
				$school['thumbnail'] = $school_image ? $school_image['image_path'] : NULL;
			}

			// Keep private token available for storefront redirect target
			if (!empty($school['is_private_bookset'])) {
				$token = !empty($school['private_bookset_token']) ? $school['private_bookset_token'] : '';
				if ($token === '') {
					try {
						$token = bin2hex(random_bytes(16));
					} catch (Exception $e) {
						$token = md5(uniqid((string) $school['id'], true));
					}
					$this->School_model->updateSchool($school['id'], array('private_bookset_token' => $token));
					$school['private_bookset_token'] = $token;
				}
			}

			$short_code = NULL;
			if ($this->db->field_exists('short_code', 'erp_schools')) {
				$short_code = $this->School_model->ensureShortCode(
					$school['id'],
					isset($school['short_code']) ? $school['short_code'] : NULL
				);
			}
			$school['short_code'] = $short_code;
			$school['unique_url'] = $short_code
				? $this->get_storefront_base_url() . 's/' . $short_code
				: '';
		}
		unset($school); // Break reference

		$data['schools'] = $schools;
		$data['total_schools'] = $total_schools;
		$data['per_page'] = $per_page;
		$data['current_page'] = $page;
		$data['total_pages'] = ceil($total_schools / $per_page);
		$data['storefront_base_url'] = $this->get_storefront_base_url();

		$data['title'] = 'Manage Schools';
		$data['current_vendor'] = $this->current_vendor;
		$data['filters'] = $filters;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Schools', 'active' => true)
		);

		// Load content view
		$data['content'] = $this->load->view('vendor/schools/index', $data, TRUE);

		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Add new school
	 *
	 * @return	void
	 */
	public function add()
	{
		// Set validation rules
		$this->form_validation->set_rules('school_name', 'School Name', 'required|trim');
		// Use callback to validate school_board array
		$this->form_validation->set_rules('school_board', 'School Board', 'callback_validate_school_boards');
		$this->form_validation->set_rules('total_strength', 'Total School Strength', 'integer');
		$this->form_validation->set_rules('school_description', 'School Description', 'trim');
		$this->form_validation->set_rules('affiliation_no', 'Affiliation No.', 'trim');
		$this->form_validation->set_rules('address', 'Address', 'required|trim');
		$this->form_validation->set_rules('state_id', 'State', 'required|integer');
		$this->form_validation->set_rules('city_id', 'City', 'required|integer');
		$this->form_validation->set_rules('pincode', 'Pincode', 'required|trim|min_length[6]|max_length[10]');
		$this->form_validation->set_rules('admin_name', 'Admin Name', 'trim');
		$this->form_validation->set_rules('admin_phone', 'Admin Phone', 'trim');
		$this->form_validation->set_rules('admin_email', 'Admin Email', 'trim|valid_email');
		$this->form_validation->set_rules('admin_password', 'Admin Password', 'trim|min_length[6]');

		if ($this->form_validation->run() == FALSE) {
			// Get states and boards for dropdown
			$data['states'] = $this->Location_model->getAllStates();
			$data['cities'] = array(); // Will be populated via AJAX
			$data['boards'] = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);

			// Get parent schools for branch selection
			$data['parent_schools'] = $this->School_model->getSchoolsByVendor($this->current_vendor['id'], array('status' => 'active'), NULL, 0);

			$data['title'] = 'Add New School';
			$data['current_vendor'] = $this->current_vendor;
			$data['vendor_domain'] = $this->getVendorDomainForUrl();
			$data['breadcrumb'] = array(
				array('label' => 'Schools', 'url' => $this->current_vendor['domain'] . '/schools'),
				array('label' => 'Add New', 'active' => true)
			);

			// Load content view
			$data['content'] = $this->load->view('vendor/schools/add', $data, TRUE);

			// Load main layout
			$this->load->view('vendor/layouts/index_template', $data);
		} else {
			// Check if this is a branch
			$is_branch = $this->input->post('is_branch') == '1';

			if ($is_branch) {
				// Validate parent school
				$parent_school_id = $this->input->post('parent_school_id');
				if (empty($parent_school_id)) {
					$this->session->set_flashdata('error', 'Please select a parent school for the branch.');
					$this->load->helper('common');
					$vendor_domain = $this->getVendorDomainForUrl();
					redirect(vendor_url('schools/add', $vendor_domain));
				}

				// Create branch
				$branch_data = array(
					'school_id' => (int) $parent_school_id,
					'vendor_id' => $this->current_vendor['id'],
					'branch_name' => $this->input->post('school_name'),
					'address' => $this->input->post('address'),
					'state_id' => $this->input->post('state_id'),
					'city_id' => $this->input->post('city_id'),
					'pincode' => $this->input->post('pincode'),
					'status' => 'active'
				);

				$branch_id = $this->Branch_model->createBranch($branch_data);

				if ($branch_id) {
					$this->session->set_flashdata('success', 'Branch created successfully.');
					$this->load->helper('common');
					$vendor_domain = $this->getVendorDomainForUrl();
					redirect(vendor_url('branches', $vendor_domain));
				} else {
					$this->session->set_flashdata('error', 'Failed to create branch.');
					$this->load->helper('common');
					$vendor_domain = $this->getVendorDomainForUrl();
					redirect(vendor_url('schools/add', $vendor_domain));
				}
			} else {
				// Get selected boards
				$selected_boards = $this->input->post('school_board');
				if (empty($selected_boards) || !is_array($selected_boards)) {
					$this->session->set_flashdata('error', 'Please select at least one board.');
					$this->load->helper('common');
					$vendor_domain = $this->getVendorDomainForUrl();
					redirect(vendor_url('schools/add', $vendor_domain));
				}

				// Filter out empty values and ensure we have valid integers
				$selected_boards = array_filter(array_map('intval', $selected_boards));

				if (empty($selected_boards)) {
					$this->session->set_flashdata('error', 'Please select at least one valid board.');
					$this->load->helper('common');
					$vendor_domain = $this->getVendorDomainForUrl();
					redirect(vendor_url('schools/add', $vendor_domain));
				}

				// Create school (store comma-separated board IDs)
				$school_data = array(
					'vendor_id' => $this->current_vendor['id'],
					'school_name' => $this->input->post('school_name'),
					'school_board' => implode(',', $selected_boards),
					'total_strength' => $this->input->post('total_strength') ? (int) $this->input->post('total_strength') : NULL,
					'school_description' => $this->input->post('school_description'),
					'affiliation_no' => $this->input->post('affiliation_no'),
					'address' => $this->input->post('address'),
					'state_id' => $this->input->post('state_id'),
					'city_id' => $this->input->post('city_id'),
					'pincode' => $this->input->post('pincode'),
					'admin_name' => $this->input->post('admin_name'),
					'admin_phone' => $this->input->post('admin_phone'),
					'admin_email' => $this->input->post('admin_email'),
					'admin_password' => $this->input->post('admin_password'),
					'status' => 'active',
					'is_private_bookset' => $this->input->post('is_private_bookset') ? 1 : 0
				);

				if (!empty($school_data['is_private_bookset'])) {
					try {
						$school_data['private_bookset_token'] = bin2hex(random_bytes(16));
					} catch (Exception $e) {
						$school_data['private_bookset_token'] = md5(uniqid('school', true));
					}
				}

				try {
					if ($this->db->field_exists('short_code', 'erp_schools')) {
						$school_data['short_code'] = $this->School_model->generateUniqueShortCode(8);
					}
				} catch (Exception $e) {
					$this->session->set_flashdata('error', 'Failed to generate short URL for school.');
					$this->load->helper('common');
					redirect(base_url('schools/add'));
					return;
				}

				$school_id = $this->School_model->createSchool($school_data);

				if ($school_id) {
					// Update school slug
					$school_updated_data = array(
						'slug' => slugify($this->input->post('school_name')) . '-' . $school_id,
					);

					$this->School_model->updateSchool($school_id, $school_updated_data);

					// Save multiple boards
					$this->School_model->saveSchoolBoards($school_id, $selected_boards);

					// Handle image uploads
					$this->handleImageUploads($school_id);

					$this->log_school_activity('school.create', 'Created school', $school_id, $this->input->post('school_name'), array(
						'short_code' => isset($school_data['short_code']) ? $school_data['short_code'] : NULL,
						'is_private_bookset' => !empty($school_data['is_private_bookset']) ? 1 : 0,
					));

					$this->session->set_flashdata('success', 'School created successfully.');
					$this->load->helper('common');
					redirect(base_url('schools'));
				} else {
					$this->session->set_flashdata('error', 'Failed to create school.');
					$this->load->helper('common');
					redirect(base_url('schools/add'));
				}
			}
		}
	}

	/**
	 * Edit school
	 *
	 * @param	int	$school_id	School ID
	 * @return	void
	 */
	public function edit($school_id)
	{
		// Get school
		$school = $this->School_model->getSchoolById($school_id, $this->current_vendor['id']);

		if (!$school) {
			show_404();
		}

		// Set validation rules
		$this->form_validation->set_rules('school_name', 'School Name', 'required|trim');
		// Note: school_board[] is an array, validation handled manually below
		$this->form_validation->set_rules('total_strength', 'Total School Strength', 'integer');
		$this->form_validation->set_rules('school_description', 'School Description', 'trim');
		$this->form_validation->set_rules('affiliation_no', 'Affiliation No.', 'trim');
		$this->form_validation->set_rules('address', 'Address', 'required|trim');
		$this->form_validation->set_rules('state_id', 'State', 'required|integer');
		$this->form_validation->set_rules('city_id', 'City', 'required|integer');
		$this->form_validation->set_rules('pincode', 'Pincode', 'required|trim|min_length[6]|max_length[10]');
		$this->form_validation->set_rules('admin_name', 'Admin Name', 'trim');
		$this->form_validation->set_rules('admin_phone', 'Admin Phone', 'trim');
		$this->form_validation->set_rules('admin_email', 'Admin Email', 'trim|valid_email');
		$this->form_validation->set_rules('admin_password', 'Admin Password', 'trim|min_length[6]');
		$this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive,suspended]');
		// Use callback to validate school_board array
		$this->form_validation->set_rules('school_board', 'School Board', 'callback_validate_school_boards');

		if ($this->form_validation->run() == FALSE) {
			// Get states, cities, and boards for dropdown
			$data['states'] = $this->Location_model->getAllStates();
			$data['cities'] = $this->Location_model->getCitiesByState($school['state_id']);
			$data['boards'] = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);

			// Get selected board IDs for this school
			$selected_board_ids = $this->School_model->getSchoolBoardIds($school_id);
			$school['board_ids'] = $selected_board_ids;

			$data['school'] = $school;
			$data['school_images'] = $this->School_model->getSchoolImages($school_id);

			$data['title'] = 'Edit School';
			$data['current_vendor'] = $this->current_vendor;
			$data['vendor_domain'] = $this->getVendorDomainForUrl();
			$data['breadcrumb'] = array(
				array('label' => 'Schools', 'url' => $this->current_vendor['domain'] . '/schools'),
				array('label' => 'Edit', 'active' => true)
			);

			// Load content view
			$data['content'] = $this->load->view('vendor/schools/edit', $data, TRUE);

			// Load main layout
			$this->load->view('vendor/layouts/index_template', $data);
		} else {
			// Get selected boards (already validated above)
			$selected_boards = $this->input->post('school_board');

			// Filter out empty values and ensure we have valid integers
			if (!is_array($selected_boards)) {
				$selected_boards = array();
			}
			$selected_boards = array_filter(array_map('intval', $selected_boards));

			// Ensure we have at least one board (validation should have caught this, but double-check)
			if (empty($selected_boards)) {
				$this->session->set_flashdata('error', 'Please select at least one board.');
				$this->load->helper('common');
				redirect(base_url('schools/edit/' . $school_id));
				return;
			}

			// Update school (store comma-separated board IDs)
			$school_data = array(
				'school_name' => $this->input->post('school_name'),
				'slug' => slugify($this->input->post('school_name')) . '-' . $school_id,
				'school_board' => implode(',', $selected_boards),
				'total_strength' => $this->input->post('total_strength') ? (int) $this->input->post('total_strength') : NULL,
				'school_description' => $this->input->post('school_description'),
				'affiliation_no' => $this->input->post('affiliation_no'),
				'address' => $this->input->post('address'),
				'state_id' => $this->input->post('state_id'),
				'city_id' => $this->input->post('city_id'),
				'pincode' => $this->input->post('pincode'),
				'admin_name' => $this->input->post('admin_name'),
				'admin_phone' => $this->input->post('admin_phone'),
				'admin_email' => $this->input->post('admin_email'),
				'status' => $this->input->post('status'),
				'is_private_bookset' => $this->input->post('is_private_bookset') ? 1 : 0
			);

			if (!empty($school_data['is_private_bookset'])) {
				$existing_token = !empty($school['private_bookset_token']) ? $school['private_bookset_token'] : '';
				if ($existing_token === '') {
					try {
						$school_data['private_bookset_token'] = bin2hex(random_bytes(16));
					} catch (Exception $e) {
						$school_data['private_bookset_token'] = md5(uniqid((string) $school_id, true));
					}
				}
			}

			// Update password only if provided
			if ($this->input->post('admin_password')) {
				$school_data['admin_password'] = $this->input->post('admin_password');
			}

			// Update school
			$update_result = $this->School_model->updateSchool($school_id, $school_data);

			// Update multiple boards (this always succeeds if called)
			$boards_updated = $this->School_model->saveSchoolBoards($school_id, $selected_boards);

			// Handle image uploads (non-critical, continue even if fails)
			$this->handleImageUploads($school_id);

			// Consider update successful if:
			// 1. Main update succeeded, OR
			// 2. Boards were updated successfully
			// The main update might return FALSE if no rows were affected (data unchanged), but that's OK
			if ($update_result || $boards_updated) {
				$this->log_school_activity('school.update', 'Updated school', $school_id, $school_data['school_name'], array(
					'is_private_bookset' => !empty($school_data['is_private_bookset']) ? 1 : 0,
				));
				$this->session->set_flashdata('success', 'School updated successfully.');
				$this->load->helper('common');
				redirect(base_url('schools'));
			} else {
				// Check if there was a database error
				$db_error = $this->db->error();
				if (!empty($db_error['message']) && $db_error['code'] != 0) {
					$this->session->set_flashdata('error', 'Failed to update school: ' . $db_error['message']);
					$this->load->helper('common');
					redirect(base_url('schools/edit/' . $school_id));
				} else {
					// If we get here, it means update returned FALSE but no error
					// This can happen if data hasn't changed, but boards were updated
					// So we should still show success
					$this->log_school_activity('school.update', 'Updated school', $school_id, $school_data['school_name']);
					$this->session->set_flashdata('success', 'School updated successfully.');
					$this->load->helper('common');
					redirect(base_url('schools'));
				}
			}
		}
	}

	/**
	 * View school details
	 *
	 * @param	int	$school_id	School ID
	 * @return	void
	 */
	/**
	 * Get school details for modal (AJAX)
	 *
	 * @param	int	$school_id	School ID
	 * @return	void
	 */
	public function get_school_details($school_id)
	{
		// Get school
		$school = $this->School_model->getSchoolById($school_id, $this->current_vendor['id']);

		if (!$school) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(array(
					'success' => false,
					'message' => 'School not found'
				)));
			return;
		}

		// Get school boards
		$board_ids = $this->School_model->getSchoolBoardIds($school_id);
		$boards = array();
		if (!empty($board_ids)) {
			foreach ($board_ids as $board_id) {
				$board = $this->School_board_model->getBoardById($board_id, $this->current_vendor['id']);
				if ($board) {
					$boards[] = $board;
				}
			}
		}
		$school['boards'] = $boards;

		// Get school images
		$school['images'] = $this->School_model->getSchoolImages($school_id);

		// Get all branches for this school
		$branches = $this->Branch_model->getBranchesBySchool($school_id, $this->current_vendor['id']);

		// Get boards for each branch (branches inherit boards from parent school)
		foreach ($branches as &$branch) {
			$branch['boards'] = $boards; // Branches use the same boards as parent school
		}
		unset($branch);

		// Format response
		$response = array(
			'success' => true,
			'school' => $school,
			'branches' => $branches
		);

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($response));
	}

	public function view($school_id)
	{
		// Get school
		$school = $this->School_model->getSchoolById($school_id, $this->current_vendor['id']);

		if (!$school) {
			show_404();
		}

		// Get school boards
		$board_ids = $this->School_model->getSchoolBoardIds($school_id);
		$boards = array();
		if (!empty($board_ids)) {
			foreach ($board_ids as $board_id) {
				$board = $this->School_board_model->getBoardById($board_id, $this->current_vendor['id']);
				if ($board) {
					$boards[] = $board;
				}
			}
		}
		$school['boards'] = $boards;

		// Get school images
		$school['images'] = $this->School_model->getSchoolImages($school_id);

		// Get all branches for this school
		$branches = $this->Branch_model->getBranchesBySchool($school_id, $this->current_vendor['id']);

		$data['school'] = $school;
		$data['branches'] = $branches;
		$data['title'] = 'School Details - ' . $school['school_name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Schools', 'url' => $this->current_vendor['domain'] . '/schools'),
			array('label' => 'View Details', 'active' => true)
		);

		// Load content view
		$data['content'] = $this->load->view('vendor/schools/view', $data, TRUE);

		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Delete school
	 *
	 * @param	int	$school_id	School ID
	 * @return	void
	 */
	public function delete($school_id)
	{
		// Get school to verify ownership
		$school = $this->School_model->getSchoolById($school_id, $this->current_vendor['id']);

		if (!$school) {
			show_404();
		}

		// Delete school images first
		$images = $this->School_model->getSchoolImages($school_id);
		foreach ($images as $image) {
			$image_path = FCPATH . 'uploads/schools/' . $image['image_path'];
			if (file_exists($image_path)) {
				unlink($image_path);
			}
		}

		if ($this->School_model->deleteSchool($school_id, $this->current_vendor['id'])) {
			$this->log_school_activity('school.delete', 'Deleted school', $school_id, isset($school['school_name']) ? $school['school_name'] : NULL);
			$this->session->set_flashdata('success', 'School deleted successfully.');
		} else {
			$this->session->set_flashdata('error', 'Failed to delete school.');
		}

		$this->load->helper('common');
		redirect(base_url('schools'));
	}

	/**
	 * Delete school image
	 *
	 * @param	int	$image_id	Image ID
	 * @return	void
	 */
	public function delete_image($image_id)
	{
		// Get image info
		$this->db->where('id', $image_id);
		$query = $this->db->get('erp_school_images');

		if ($query->num_rows() > 0) {
			$image = $query->row_array();

			// Verify school belongs to vendor
			$school = $this->School_model->getSchoolById($image['school_id'], $this->current_vendor['id']);

			if ($school) {
				// Delete file
				$image_path = FCPATH . 'uploads/schools/' . $image['image_path'];
				if (file_exists($image_path)) {
					unlink($image_path);
				}

				// Delete from database
				$this->School_model->deleteSchoolImage($image_id, $image['school_id']);

				$this->session->set_flashdata('success', 'Image deleted successfully.');
			}
		}

		$this->load->helper('common');
		redirect(base_url('schools/edit/' . $image['school_id']));
	}

	/**
	 * Get cities by state (AJAX)
	 *
	 * @return	void
	 */
	public function get_cities()
	{
		// Accept both GET and POST to avoid CSRF issues
		$state_id = $this->input->post('state_id') ? $this->input->post('state_id') : $this->input->get('state_id');

		if ($state_id) {
			$cities = $this->Location_model->getCitiesByState($state_id);
			header('Content-Type: application/json');
			echo json_encode($cities);
		} else {
			header('Content-Type: application/json');
			echo json_encode(array());
		}
	}

	/**
	 * Add new board (AJAX)
	 *
	 * @return	void
	 */
	public function add_board()
	{
		// Set validation rules
		$this->form_validation->set_rules('board_name', 'Board Name', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('description', 'Description', 'trim');

		if ($this->form_validation->run() == FALSE) {
			$response = array(
				'status' => 'error',
				'message' => validation_errors()
			);
		} else {
			$board_name = $this->input->post('board_name');

			// Check if board name already exists
			if ($this->School_board_model->boardNameExists($board_name, $this->current_vendor['id'])) {
				$response = array(
					'status' => 'error',
					'message' => 'Board name already exists.'
				);
			} else {
				// Create board
				$board_data = array(
					'vendor_id' => $this->current_vendor['id'],
					'board_name' => $board_name,
					'description' => $this->input->post('description'),
					'status' => 'active'
				);

				$board_id = $this->School_board_model->createBoard($board_data);

				if ($board_id) {
					$response = array(
						'status' => 'success',
						'message' => 'Board added successfully.',
						'board' => array(
							'id' => $board_id,
							'board_name' => $board_name
						)
					);
				} else {
					$response = array(
						'status' => 'error',
						'message' => 'Failed to add board.'
					);
				}
			}
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}

	/**
	 * Get boards (AJAX)
	 *
	 * @return	void
	 */
	public function get_boards()
	{
		$boards = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);
		header('Content-Type: application/json');
		echo json_encode($boards);
	}

	/**
	 * List and manage boards
	 *
	 * @return	void
	 */
	public function boards()
	{
		// Get all boards for this vendor (including system boards)
		$data['boards'] = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);

		// Calculate total boards count
		$data['total_boards'] = count($data['boards']);

		// Get vendor's custom boards only
		$this->db->where('vendor_id', $this->current_vendor['id']);
		$this->db->order_by('board_name', 'ASC');
		$query = $this->db->get('erp_school_boards');
		$data['custom_boards'] = $query->result_array();

		// Prepare view data
		$data['title'] = 'Manage Boards - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Schools', 'url' => base_url((!empty($data['vendor_domain']) ? $data['vendor_domain'] . '/' : '') . 'schools')),
			array('label' => 'Boards', 'active' => true)
		);

		// Load content view
		$data['content'] = $this->load->view('vendor/schools/boards', $data, TRUE);

		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Update board (AJAX)
	 *
	 * @return	void
	 */
	public function update_board()
	{
		// Set validation rules
		$this->form_validation->set_rules('board_id', 'Board ID', 'required|integer');
		$this->form_validation->set_rules('board_name', 'Board Name', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('description', 'Description', 'trim');

		if ($this->form_validation->run() == FALSE) {
			$response = array(
				'status' => 'error',
				'message' => validation_errors()
			);
		} else {
			$board_id = $this->input->post('board_id');
			$board_name = $this->input->post('board_name');

			// Verify board belongs to vendor
			$board = $this->School_board_model->getBoardById($board_id, $this->current_vendor['id']);

			if (!$board || $board['vendor_id'] != $this->current_vendor['id']) {
				$response = array(
					'status' => 'error',
					'message' => 'Board not found or you do not have permission to edit it.'
				);
			} else {
				// Check if board name already exists (excluding current board)
				if ($this->School_board_model->boardNameExists($board_name, $this->current_vendor['id'], $board_id)) {
					$response = array(
						'status' => 'error',
						'message' => 'Board name already exists.'
					);
				} else {
					// Update board
					$board_data = array(
						'board_name' => $board_name,
						'description' => $this->input->post('description')
					);

					if ($this->School_board_model->updateBoard($board_id, $board_data)) {
						$response = array(
							'status' => 'success',
							'message' => 'Board updated successfully.'
						);
					} else {
						$response = array(
							'status' => 'error',
							'message' => 'Failed to update board.'
						);
					}
				}
			}
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}

	/**
	 * Delete board (AJAX)
	 *
	 * @return	void
	 */
	public function delete_board()
	{
		// Set validation rules
		$this->form_validation->set_rules('board_id', 'Board ID', 'required|integer');

		if ($this->form_validation->run() == FALSE) {
			$response = array(
				'status' => 'error',
				'message' => validation_errors()
			);
		} else {
			$board_id = $this->input->post('board_id');

			// Delete board (only vendor's own boards)
			if ($this->School_board_model->deleteBoard($board_id, $this->current_vendor['id'])) {
				$response = array(
					'status' => 'success',
					'message' => 'Board deleted successfully.'
				);
			} else {
				$response = array(
					'status' => 'error',
					'message' => 'Failed to delete board. Board may not exist or you do not have permission to delete it.'
				);
			}
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}

	/**
	 * Grade Master list page
	 *
	 * @return void
	 */
	public function grades()
	{
		$vendor_id = (int) $this->current_vendor['id'];
		$this->db->where('vendor_id', $vendor_id);
		$this->db->order_by('name', 'ASC');
		$data['grades'] = $this->db->get('erp_textbook_grades')->result_array();
		$data['total_grades'] = count($data['grades']);

		$data['title'] = 'Grade Master - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['breadcrumb'] = array(
			array('label' => 'Schools', 'url' => base_url((!empty($data['vendor_domain']) ? $data['vendor_domain'] . '/' : '') . 'schools')),
			array('label' => 'Grades', 'active' => true)
		);

		$data['content'] = $this->load->view('vendor/schools/grades', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Add grade (AJAX)
	 *
	 * @return void
	 */
	public function add_grade()
	{
		$this->form_validation->set_rules('name', 'Grade Name', 'required|trim|max_length[255]');
		$this->form_validation->set_rules('description', 'Description', 'trim');

		if ($this->form_validation->run() == FALSE) {
			$response = array(
				'status' => 'error',
				'message' => trim(strip_tags(validation_errors()))
			);
		} else {
			$vendor_id = (int) $this->current_vendor['id'];
			$name = trim((string) $this->input->post('name'));
			$description = trim((string) $this->input->post('description'));
			$status = strtolower(trim((string) $this->input->post('status')));
			if (!in_array($status, array('active', 'inactive'), TRUE)) {
				$status = 'active';
			}

			$exists = $this->db->where('vendor_id', $vendor_id)
				->where('LOWER(TRIM(name))', strtolower($name))
				->count_all_results('erp_textbook_grades');

			if ($exists > 0) {
				$response = array(
					'status' => 'error',
					'message' => 'A grade with this name already exists.'
				);
			} else {
				$now = date('Y-m-d H:i:s');
				$inserted = $this->db->insert('erp_textbook_grades', array(
					'vendor_id' => $vendor_id,
					'name' => $name,
					'description' => $description !== '' ? $description : NULL,
					'status' => $status,
					'created_at' => $now,
					'updated_at' => $now
				));
				$response = $inserted
					? array('status' => 'success', 'message' => 'Grade added successfully.')
					: array('status' => 'error', 'message' => 'Failed to add grade.');
			}
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}

	/**
	 * Update grade (AJAX)
	 *
	 * @return void
	 */
	public function update_grade()
	{
		$this->form_validation->set_rules('grade_id', 'Grade ID', 'required|integer');
		$this->form_validation->set_rules('name', 'Grade Name', 'required|trim|max_length[255]');
		$this->form_validation->set_rules('description', 'Description', 'trim');

		if ($this->form_validation->run() == FALSE) {
			$response = array(
				'status' => 'error',
				'message' => trim(strip_tags(validation_errors()))
			);
		} else {
			$vendor_id = (int) $this->current_vendor['id'];
			$grade_id = (int) $this->input->post('grade_id');
			$name = trim((string) $this->input->post('name'));
			$description = trim((string) $this->input->post('description'));
			$status = strtolower(trim((string) $this->input->post('status')));
			if (!in_array($status, array('active', 'inactive'), TRUE)) {
				$status = 'active';
			}

			$exists = $this->db->where('vendor_id', $vendor_id)
				->where('id !=', $grade_id)
				->where('LOWER(TRIM(name))', strtolower($name))
				->count_all_results('erp_textbook_grades');

			if ($exists > 0) {
				$response = array(
					'status' => 'error',
					'message' => 'Another grade with this name already exists.'
				);
			} else {
				$this->db->where('id', $grade_id);
				$this->db->where('vendor_id', $vendor_id);
				$updated = $this->db->update('erp_textbook_grades', array(
					'name' => $name,
					'description' => $description !== '' ? $description : NULL,
					'status' => $status,
					'updated_at' => date('Y-m-d H:i:s')
				));
				$response = $updated
					? array('status' => 'success', 'message' => 'Grade updated successfully.')
					: array('status' => 'error', 'message' => 'Failed to update grade.');
			}
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}

	/**
	 * Delete grade (AJAX)
	 *
	 * @return void
	 */
	public function delete_grade()
	{
		$this->form_validation->set_rules('grade_id', 'Grade ID', 'required|integer');

		if ($this->form_validation->run() == FALSE) {
			$response = array(
				'status' => 'error',
				'message' => trim(strip_tags(validation_errors()))
			);
		} else {
			$vendor_id = (int) $this->current_vendor['id'];
			$grade_id = (int) $this->input->post('grade_id');

			$in_use = $this->db->table_exists('erp_textbook_grade_mapping')
				? $this->db->where('grade_id', $grade_id)->count_all_results('erp_textbook_grade_mapping')
				: 0;

			if ($in_use > 0) {
				$response = array(
					'status' => 'error',
					'message' => 'Cannot delete this grade because it is assigned to ' . $in_use . ' textbook(s).'
				);
			} else {
				$this->db->where('id', $grade_id);
				$this->db->where('vendor_id', $vendor_id);
				$this->db->delete('erp_textbook_grades');
				$response = ($this->db->affected_rows() > 0)
					? array('status' => 'success', 'message' => 'Grade deleted successfully.')
					: array('status' => 'error', 'message' => 'Grade not found or could not be deleted.');
			}
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}

	/**
	 * Handle school image upload (single image only)
	 *
	 * @param int $school_id
	 * @return void
	 */
	private function handleImageUploads($school_id)
	{
		if (empty($_FILES['school_image']['name'])) {
			return;
		}

		$this->config->load('upload');
		$uploadCfg = $this->config->item('school_upload');

		if (!$uploadCfg) {
			log_message('error', 'school_upload config missing');
			return;
		}

		$vendor_folder = get_vendor_domain_folder(); // filesystem only
		$date_folder = date('Y_m_d');

		// ✅ REAL upload path (filesystem)
		$upload_path =
			rtrim($uploadCfg['base_root'], '/') . '/'
			. $vendor_folder . '/'
			. trim($uploadCfg['relative_dir'], '/') . '/'
			. $date_folder . '/';

		if (!is_dir($upload_path) && !mkdir($upload_path, 0755, true)) {
			log_message('error', 'Upload directory not writable: ' . $upload_path);
			return;
		}

		/**
		 * 🔥 DELETE OLD IMAGES (FILES + DB)
		 */
		$old_images = $this->School_model->getSchoolImages($school_id);

		foreach ($old_images as $img) {
			if (!empty($img['image_path'])) {
				$old_file =
					rtrim($uploadCfg['base_root'], '/') . '/'
					. $vendor_folder . '/'
					. ltrim($img['image_path'], '/');

				if (file_exists($old_file)) {
					@unlink($old_file);
				}
			}
		}

		$this->School_model->deleteSchoolImagesBySchool($school_id);

		/**
		 * ✅ Upload new image
		 */
		$file_ext = strtolower(pathinfo($_FILES['school_image']['name'], PATHINFO_EXTENSION));

		if (!in_array($file_ext, $uploadCfg['allowed_types'], true)) {
			$this->session->set_flashdata('error', 'Invalid image type');
			return;
		}

		$_FILES['image']['name'] = $_FILES['school_image']['name'];
		$_FILES['image']['type'] = $_FILES['school_image']['type'];
		$_FILES['image']['tmp_name'] = $_FILES['school_image']['tmp_name'];
		$_FILES['image']['error'] = $_FILES['school_image']['error'];
		$_FILES['image']['size'] = $_FILES['school_image']['size'];


		$config = [
			'upload_path' => $upload_path,
			'allowed_types' => implode('|', $uploadCfg['allowed_types']),
			'max_size' => $uploadCfg['max_size'],
			'file_name' => 'school_' . $school_id . '_' . uniqid(),
			'overwrite' => false
		];

		$this->load->library('upload');
		$this->upload->initialize($config);

		if (!$this->upload->do_upload('image')) {
			log_message('error', 'School image upload failed: ' . $this->upload->display_errors('', ''));
			return;
		}

		$upload_data = $this->upload->data();

		/**
		 * ✅ SAVE ONLY RELATIVE PATH (NO DOMAIN, NO VENDOR)
		 */
		$this->School_model->addSchoolImage([
			'school_id' => $school_id,
			'image_path' => 'uploads/schools/images/' . $date_folder . '/' . $upload_data['file_name'],
			'image_name' => $_FILES['school_image']['name'],
			'is_primary' => 1,
			'display_order' => 0
		]);
	}




	/**
	 * Custom validation callback for school_board array
	 *
	 * @param	mixed	$value	The field value (will be empty for arrays)
	 * @return	bool
	 */
	public function validate_school_boards($value)
	{
		$selected_boards = $this->input->post('school_board');

		if (empty($selected_boards) || !is_array($selected_boards) || count(array_filter($selected_boards)) == 0) {
			$this->form_validation->set_message('validate_school_boards', 'The School Board field is required.');
			return FALSE;
		}

		return TRUE;
	}

	/**
	 * Toggle payment block status (AJAX)
	 *
	 * @return	void
	 */
	public function toggle_payment_block()
	{
		$school_id = $this->input->post('school_id');
		$status = $this->input->post('status'); // 1 for blocked, 0 for active

		if (empty($school_id)) {
			$response = array(
				'status' => 'error',
				'message' => 'School ID is required.'
			);
		} else {
			// Verify school belongs to vendor
			$school = $this->School_model->getSchoolById($school_id, $this->current_vendor['id']);

			if (!$school) {
				$response = array(
					'status' => 'error',
					'message' => 'School not found or you do not have permission to edit it.'
				);
			} else {
				// Update payment block status
				$update_data = array(
					'is_block_payment' => (int) $status
				);

				if ($this->School_model->updateSchool($school_id, $update_data)) {
					$message = $status == 1 ? 'Payment is now blocked.' : 'Payment is now active.';
					$response = array(
						'status' => 'success',
						'message' => $message
					);
				} else {
					$response = array(
						'status' => 'error',
						'message' => 'Failed to update payment block status.'
					);
				}
			}
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}

	/**
	 * Toggle national delivery block status (AJAX)
	 *
	 * @return	void
	 */
	public function toggle_national_block()
	{
		$school_id = $this->input->post('school_id');
		$status = $this->input->post('status'); // 1 for blocked, 0 for active

		if (empty($school_id)) {
			$response = array(
				'status' => 'error',
				'message' => 'School ID is required.'
			);
		} else {
			// Verify school belongs to vendor
			$school = $this->School_model->getSchoolById($school_id, $this->current_vendor['id']);

			if (!$school) {
				$response = array(
					'status' => 'error',
					'message' => 'School not found or you do not have permission to edit it.'
				);
			} else {
				// Update national delivery block status
				$update_data = array(
					'is_national_block' => (int) $status
				);

				if ($this->School_model->updateSchool($school_id, $update_data)) {
					$message = $status == 1 ? 'National delivery is now blocked.' : 'National delivery is now active.';
					$response = array(
						'status' => 'success',
						'message' => $message
					);
				} else {
					$response = array(
						'status' => 'error',
						'message' => 'Failed to update national delivery block status.'
					);
				}
			}
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}

	/**
	 * Toggle private bookset status (AJAX)
	 *
	 * @return	void
	 */
	public function toggle_private_bookset()
	{
		$school_id = $this->input->post('school_id');
		$status = $this->input->post('status'); // 1 for private, 0 for public

		if (empty($school_id)) {
			$response = array(
				'status' => 'error',
				'message' => 'School ID is required.'
			);
		} else {
			$school = $this->School_model->getSchoolById($school_id, $this->current_vendor['id']);

			if (!$school) {
				$response = array(
					'status' => 'error',
					'message' => 'School not found or you do not have permission to edit it.'
				);
			} else {
				$update_data = array(
					'is_private_bookset' => (int) $status
				);

				// Ensure a share token exists whenever private is enabled
				if ((int) $status === 1) {
					$token = !empty($school['private_bookset_token']) ? $school['private_bookset_token'] : '';
					if ($token === '') {
						try {
							$token = bin2hex(random_bytes(16));
						} catch (Exception $e) {
							$token = md5(uniqid((string) $school_id, true));
						}
						$update_data['private_bookset_token'] = $token;
					}
				}

				if ($this->School_model->updateSchool($school_id, $update_data)) {
					$message = $status == 1
						? 'School is now a Private Bookset (view-only in listings; share the unique URL).'
						: 'School is now publicly accessible from listings.';
					$this->log_school_activity(
						'school.toggle_private_bookset',
						$status == 1 ? 'Enabled private bookset' : 'Disabled private bookset',
						$school_id,
						isset($school['school_name']) ? $school['school_name'] : NULL,
						array('is_private_bookset' => (int) $status)
					);
					$response = array(
						'status' => 'success',
						'message' => $message
					);
				} else {
					$response = array(
						'status' => 'error',
						'message' => 'Failed to update private bookset status.'
					);
				}
			}
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}

	/**
	 * Regenerate school short share URL (AJAX)
	 *
	 * @return	void
	 */
	public function regenerate_short_code()
	{
		$school_id = (int) $this->input->post('school_id');

		if ($school_id <= 0) {
			$response = array(
				'status' => 'error',
				'message' => 'School ID is required.'
			);
		} else {
			$school = $this->School_model->getSchoolById($school_id, $this->current_vendor['id']);

			if (!$school) {
				$response = array(
					'status' => 'error',
					'message' => 'School not found or you do not have permission to edit it.'
				);
			} else {
				$old_short_code = !empty($school['short_code']) ? $school['short_code'] : NULL;
				$short_code = $this->School_model->regenerateShortCode($school_id, $this->current_vendor['id']);
				if ($short_code) {
					$unique_url = $this->get_storefront_base_url() . 's/' . $short_code;
					$this->log_school_activity(
						'school.short_url_regenerate',
						'Regenerated short URL',
						$school_id,
						isset($school['school_name']) ? $school['school_name'] : NULL,
						array(
							'old_short_code' => $old_short_code,
							'new_short_code' => $short_code,
							'unique_url' => $unique_url,
						)
					);
					$response = array(
						'status' => 'success',
						'message' => 'Short URL regenerated. Previous link no longer works.',
						'data' => array(
							'short_code' => $short_code,
							'unique_url' => $unique_url
						)
					);
				} else {
					$response = array(
						'status' => 'error',
						'message' => 'Failed to regenerate short URL.'
					);
				}
			}
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}

	/**
	 * Toggle school status (AJAX)
	 *
	 * @return	void
	 */
	public function toggle_status()
	{
		$school_id = $this->input->post('school_id');
		$status = $this->input->post('status'); // 'active' or 'inactive'

		if (empty($school_id)) {
			$response = array(
				'status' => 'error',
				'message' => 'School ID is required.'
			);
		} elseif (!in_array($status, array('active', 'inactive', 'suspended'))) {
			$response = array(
				'status' => 'error',
				'message' => 'Invalid status value.'
			);
		} else {
			// Verify school belongs to vendor
			$school = $this->School_model->getSchoolById($school_id, $this->current_vendor['id']);

			if (!$school) {
				$response = array(
					'status' => 'error',
					'message' => 'School not found or you do not have permission to edit it.'
				);
			} else {
				// Update status
				$update_data = array(
					'status' => $status
				);

				if ($this->School_model->updateSchool($school_id, $update_data)) {
					$message = 'Status updated to ' . ucfirst($status) . '.';
					$this->log_school_activity(
						'school.toggle_status',
						'Changed school status to ' . $status,
						$school_id,
						isset($school['school_name']) ? $school['school_name'] : NULL,
						array('status' => $status)
					);
					$response = array(
						'status' => 'success',
						'message' => $message
					);
				} else {
					$response = array(
						'status' => 'error',
						'message' => 'Failed to update status.'
					);
				}
			}
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}

	/**
	 * Toggle payment required status (AJAX)
	 *
	 * @return	void
	 */
	public function toggle_payment_required()
	{
		$school_id = $this->input->post('school_id');
		// 0 = pay later only, 1 = pay online only, 2 = both
		$status = (int)$this->input->post('status');

		if (empty($school_id)) {
			$response = array(
				'status' => 'error',
				'message' => 'School ID is required.'
			);
		} else {
			// Toggle payment required status for school
			$result = $this->School_model->togglePaymentRequired($school_id, $status, $this->current_vendor['id']);

			if ($result['status'] === 'success') {
				// When school payment mode is changed, sync all branches to the same status
				$this->load->model('Branch_model');
				$this->Branch_model->updatePaymentRequiredForSchoolBranches($school_id, $status, $this->current_vendor['id']);
			}

			$response = $result;
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}

	/**
	 * Toggle deliver at school status (AJAX)
	 *
	 * @return	void
	 */
	public function toggle_deliver_at_school()
	{
		$school_id = $this->input->post('school_id');
		$status = $this->input->post('status'); // 1 for deliver at school (address required), 0 for no address required

		if (empty($school_id)) {
			$response = array(
				'status' => 'error',
				'message' => 'School ID is required.'
			);
		} else {
			// Toggle deliver at school status for school
			$result = $this->School_model->toggleDeliverAtSchool($school_id, $status, $this->current_vendor['id']);

			if ($result['status'] === 'success') {
				// When school deliver at school is toggled, sync all branches to the same status
				$this->load->model('Branch_model');
				$this->Branch_model->updateDeliverAtSchoolForSchoolBranches($school_id, $status, $this->current_vendor['id']);
			}

			$response = $result;
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}

	/**
	 * Save delivery options modal (school / home / store) — AJAX
	 *
	 * @return	void
	 */
	public function save_delivery_options()
	{
		$school_id = (int) $this->input->post('school_id');
		$flags = array(
			'deliver_at_school' => (int) $this->input->post('deliver_at_school'),
			'deliver_at_home' => (int) $this->input->post('deliver_at_home'),
			'deliver_at_store' => (int) $this->input->post('deliver_at_store'),
			'deliver_at_stall' => (int) $this->input->post('deliver_at_stall'),
			'stall_note' => $this->input->post('stall_note') !== null ? trim((string) $this->input->post('stall_note', TRUE)) : NULL,
			'default_stall_id' => (int) $this->input->post('default_stall_id')
		);

		// Stall is exclusive — clears school / home / store
		if (!empty($flags['deliver_at_stall'])) {
			$flags['deliver_at_school'] = 0;
			$flags['deliver_at_home'] = 0;
			$flags['deliver_at_store'] = 0;
		} elseif (!empty($flags['deliver_at_school']) && !empty($flags['deliver_at_home'])) {
			// School / Home mutual exclusivity (store may combine with either)
			$flags['deliver_at_home'] = 0;
		}

		if ($school_id <= 0) {
			$response = array(
				'status' => 'error',
				'message' => 'School ID is required.'
			);
		} else {
			try {
				$result = $this->School_model->updateDeliveryOptions($school_id, $flags, $this->current_vendor['id']);
				if ($result['status'] === 'success') {
					$sync_flags = isset($result['data']) && is_array($result['data']) ? $result['data'] : $flags;
					$this->load->model('Branch_model');
					$this->Branch_model->updateDeliveryOptionsForSchoolBranches($school_id, $sync_flags, $this->current_vendor['id']);

					// Save editable Store Pickup Address into vendor_site_settings (never touches Profile / erp_clients)
					if (!empty($sync_flags['deliver_at_store']) && $this->input->post('store_pickup_address') !== null) {
						$this->load->model('Vendor_site_settings_model');
						$store_addr = trim((string) $this->input->post('store_pickup_address', TRUE));
						$store_pin = substr(trim((string) $this->input->post('store_pickup_pincode', TRUE)), 0, 20);
						$this->Vendor_site_settings_model->save_settings((int)$this->current_vendor['id'], array(
							'store_pickup_address' => $store_addr !== '' ? $store_addr : NULL,
							'store_pickup_pincode' => $store_pin !== '' ? $store_pin : NULL,
						));
					}
				}
				$response = $result;
			} catch (Exception $e) {
				$response = array(
					'status' => 'error',
					'message' => 'Save failed: ' . $e->getMessage()
				);
			}
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}

	/**
	 * Return vendor Profile store address for delivery-options modal preview.
	 *
	 * @return	void
	 */
	public function get_store_address_preview()
	{
		$profile_address = '';
		$profile_pincode = '';
		if ($this->db->table_exists('erp_clients')) {
			$row = $this->db->select('address, pincode')->from('erp_clients')->limit(1)->get()->row_array();
			if (!empty($row)) {
				$profile_address = isset($row['address']) ? trim((string) $row['address']) : '';
				$profile_pincode = isset($row['pincode']) ? trim((string) $row['pincode']) : '';
			}
		}

		$address = $profile_address;
		$pincode = $profile_pincode;
		$is_custom = false;

		$this->load->model('Vendor_site_settings_model');
		$vss = $this->Vendor_site_settings_model->get_settings((int)$this->current_vendor['id']);
		if (is_array($vss) && trim((string)($vss['store_pickup_address'] ?? '')) !== '') {
			$address = trim((string)$vss['store_pickup_address']);
			$pincode = trim((string)($vss['store_pickup_pincode'] ?? ''));
			$is_custom = ($address !== $profile_address || $pincode !== $profile_pincode);
		}

		header('Content-Type: application/json');
		echo json_encode(array(
			'status' => 'success',
			'address' => $address,
			'pincode' => $pincode,
			'profile_address' => $profile_address,
			'profile_pincode' => $profile_pincode,
			'is_custom' => $is_custom
		));
	}

	/**
	 * Get storefront base URL dynamically based on environment
	 *
	 * @return	string
	 */
	/**
	 * Write a schools module row to sys_activity_log (no-op if table missing).
	 *
	 * @param string $action
	 * @param string $action_label
	 * @param int|null $reference_id
	 * @param string|null $reference_label
	 * @param array|null $meta
	 * @return void
	 */
	private function log_school_activity($action, $action_label, $reference_id = NULL, $reference_label = NULL, $meta = NULL)
	{
		$actor_name = '';
		if (!empty($this->current_vendor['name'])) {
			$actor_name = $this->current_vendor['name'];
		} elseif ($this->session->userdata('vendor_name')) {
			$actor_name = $this->session->userdata('vendor_name');
		}

		$this->Activity_log_model->log(array(
			'module' => 'schools',
			'action' => $action,
			'action_label' => $action_label,
			'actor_id' => isset($this->current_vendor['id']) ? (int) $this->current_vendor['id'] : NULL,
			'actor_name' => $actor_name,
			'actor_role' => 'vendor',
			'reference_type' => 'school',
			'reference_id' => $reference_id,
			'reference_label' => $reference_label,
			'meta' => $meta,
			'ip_address' => $this->input->ip_address(),
		));
	}

	private function get_storefront_base_url()
	{
		$http_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
		$is_localhost = (strpos($http_host, 'localhost') !== false || strpos($http_host, '127.0.0.1') !== false);

		if ($is_localhost) {
			if (is_dir(FCPATH . 'kirtibook_erp_frontend')) {
				return 'http://localhost/erp_books_live/kirtibook_erp_frontend/';
			}
			return 'http://localhost/erp_books_live/book_erp_frontend/';
		}

		$domain = $this->current_vendor['domain'];
		if (!preg_match('#^https?://#', $domain)) {
			$domain = 'https://' . $domain;
		}
		return rtrim($domain, '/') . '/';
	}

	/**
	 * Resolve vendor logo absolute path (admin, frontend uploads, sibling projects).
	 *
	 * @return	string	Empty string if not found
	 */
	private function resolve_vendor_logo_path()
	{
		$logo_rel = '';
		$vendor_domain = !empty($this->current_vendor['domain']) ? trim($this->current_vendor['domain']) : '';

		if ($this->db->table_exists('erp_clients')) {
			$row = $this->db->select('logo, domain')->from('erp_clients')->limit(1)->get()->row_array();
			if (!empty($row['logo'])) {
				$logo_rel = str_replace('\\', '/', (string) $row['logo']);
			}
			if ($vendor_domain === '' && !empty($row['domain'])) {
				$vendor_domain = trim($row['domain']);
			}
		}
		if ($logo_rel === '' && !empty($this->current_vendor['logo'])) {
			$logo_rel = str_replace('\\', '/', (string) $this->current_vendor['logo']);
		}
		if ($logo_rel === '' && $this->db->table_exists('vendor_site_settings')) {
			$v_row = $this->db->select('logo_path')->from('vendor_site_settings')->limit(1)->get()->row_array();
			if (!empty($v_row['logo_path'])) {
				$logo_rel = str_replace('\\', '/', (string) $v_row['logo_path']);
			}
		}
		if ($logo_rel === '') {
			return '';
		}

		// Absolute URL stored
		if (preg_match('#^https?://#i', $logo_rel)) {
			return $logo_rel;
		}

		$logo_rel = ltrim($logo_rel, '/');
		$parent = rtrim(str_replace('\\', '/', dirname(FCPATH)), '/');
		$fc = rtrim(str_replace('\\', '/', FCPATH), '/');

		$candidates = array(
			$fc . '/' . $logo_rel,
			$fc . '/kirtibook_erp_frontend/' . $logo_rel,
			$fc . '/book_erp_frontend/' . $logo_rel,
			$parent . '/' . $logo_rel,
			$parent . '/kirtibook_erp_frontend/' . $logo_rel,
			$parent . '/book_erp_frontend/' . $logo_rel,
			$parent . '/frontend/' . $logo_rel,
			$parent . '/public_html/' . $logo_rel,
		);

		if ($vendor_domain !== '') {
			$domain_host = preg_replace('#^https?://#i', '', $vendor_domain);
			$domain_host = rtrim($domain_host, '/');
			$candidates[] = $parent . '/' . $domain_host . '/' . $logo_rel;
			$candidates[] = $parent . '/' . $domain_host . '-front/' . $logo_rel;
			// Remote fallback last
			$candidates[] = 'https://' . $domain_host . '/' . $logo_rel;
		}

		foreach ($candidates as $path) {
			if (preg_match('#^https?://#i', $path)) {
				continue; // try local first; remote handled below
			}
			if (!empty($path) && is_file($path) && @filesize($path) > 0) {
				return $path;
			}
		}

		foreach ($candidates as $path) {
			if (preg_match('#^https?://#i', $path)) {
				return $path;
			}
		}

		return '';
	}

	/**
	 * Generate branded QR code image using GD
	 *
	 * @param	string	$url			Storefront URL
	 * @param	string	$school_name	School or branch name
	 * @param	string	$board_name		Optional board name
	 * @return	gd_resource
	 */
	private function generate_branded_qr_image($url, $school_name, $board_name = '')
	{
		// Include phpqrcode library
		include_once APPPATH . 'libraries/phpqrcode/qrlib.php';

		// Create a white canvas (600x800)
		$canvas_w = 600;
		$canvas_h = 800;
		$im = imagecreatetruecolor($canvas_w, $canvas_h);
		$white = imagecolorallocate($im, 255, 255, 255);
		imagefill($im, 0, 0, $white);

		$black = imagecolorallocate($im, 0, 0, 0);
		$gray = imagecolorallocate($im, 128, 128, 128);
		$line_color = imagecolorallocate($im, 230, 230, 230);

		// 1. Draw Vendor Logo at the Top
		$logo_path = $this->resolve_vendor_logo_path();
		$logo_im = null;
		if ($logo_path !== '') {
			if (preg_match('#^https?://#i', $logo_path)) {
				$raw = @file_get_contents($logo_path);
				if ($raw !== false) {
					$logo_im = @imagecreatefromstring($raw);
				}
			} elseif (is_file($logo_path)) {
				$logo_info = @getimagesize($logo_path);
				if ($logo_info) {
					switch ($logo_info[2]) {
						case IMAGETYPE_PNG:
							$logo_im = @imagecreatefrompng($logo_path);
							break;
						case IMAGETYPE_JPEG:
							$logo_im = @imagecreatefromjpeg($logo_path);
							break;
						case IMAGETYPE_GIF:
							$logo_im = @imagecreatefromgif($logo_path);
							break;
						case IMAGETYPE_WEBP:
							if (function_exists('imagecreatefromwebp')) {
								$logo_im = @imagecreatefromwebp($logo_path);
							}
							break;
					}
				}
			}
		}

		if ($logo_im) {
			$logo_w = imagesx($logo_im);
			$logo_h = imagesy($logo_im);
			$target_max_w = 460;
			$target_max_h = 120;
			$target_y_center = 80;
			$ratio = min($target_max_w / $logo_w, $target_max_h / $logo_h);
			$new_w = (int) round($logo_w * $ratio);
			$new_h = (int) round($logo_h * $ratio);
			$new_x = (int) round(($canvas_w - $new_w) / 2);
			$new_y = (int) round($target_y_center - ($new_h / 2));
			imagecopyresampled($im, $logo_im, $new_x, $new_y, 0, 0, $new_w, $new_h, $logo_w, $logo_h);
			imagedestroy($logo_im);
		} else {
			$vendor_name = isset($this->current_vendor['name']) ? $this->current_vendor['name'] : 'VARITTY';
			$font_logo = FCPATH . 'book_erp_frontend/assets/mpdf/fonts/OpenSans-Bold.ttf';
			if (is_file($font_logo)) {
				$bbox = imagettfbbox(28, 0, $font_logo, $vendor_name);
				$tw = $bbox[2] - $bbox[0];
				imagettftext($im, 28, 0, (int) (($canvas_w - $tw) / 2), 95, $black, $font_logo, $vendor_name);
			} else {
				imagestring($im, 5, (int) (($canvas_w - strlen($vendor_name) * 9) / 2), 70, $vendor_name, $black);
			}
		}

		// Draw a divider under the logo
		$divider_y = 160;
		imageline($im, 40, $divider_y, $canvas_w - 40, $divider_y, $line_color);

		// 2. Plain QR code (no center logo)
		$temp_dir = FCPATH . 'uploads/temp/';
		if (!is_dir($temp_dir)) {
			@mkdir($temp_dir, 0777, true);
		}
		$temp_qr_file = $temp_dir . 'qr_' . uniqid('', true) . '.png';
		QRcode::png($url, $temp_qr_file, QR_ECLEVEL_H, 10, 2);

		if (is_file($temp_qr_file)) {
			$qr_im = @imagecreatefrompng($temp_qr_file);
			if ($qr_im) {
				$qr_w = imagesx($qr_im);
				$qr_h = imagesy($qr_im);

				$target_qr_w = 340;
				$target_qr_h = 340;
				$target_qr_x = (int) (($canvas_w - $target_qr_w) / 2);
				$target_qr_y = 190;

				imagecopyresampled($im, $qr_im, $target_qr_x, $target_qr_y, 0, 0, $target_qr_w, $target_qr_h, $qr_w, $qr_h);
				imagedestroy($qr_im);
			}
			@unlink($temp_qr_file);
		}

		// Draw a divider under the QR code
		$divider_y2 = 560;
		imageline($im, 40, $divider_y2, $canvas_w - 40, $divider_y2, $line_color);

		// 3. Draw School Name and Board Name at the Bottom
		$font_path = FCPATH . 'book_erp_frontend/assets/mpdf/fonts/OpenSans-Bold.ttf';
		$display_text = $school_name;
		if (!empty($board_name)) {
			$display_text .= " - " . $board_name;
		}

		if (file_exists($font_path)) {
			$font_size = 18;
			$y_start = 610;
			$max_text_w = $canvas_w - 80;

			// Word wrap
			$words = explode(' ', $display_text);
			$lines = [];
			$current_line = '';
			foreach ($words as $word) {
				$test_line = $current_line === '' ? $word : $current_line . ' ' . $word;
				$bbox = imagettfbbox($font_size, 0, $font_path, $test_line);
				$w = $bbox[2] - $bbox[0];
				if ($w > $max_text_w) {
					$lines[] = $current_line;
					$current_line = $word;
				} else {
					$current_line = $test_line;
				}
			}
			if ($current_line !== '') {
				$lines[] = $current_line;
			}

			foreach ($lines as $i => $line_text) {
				$bbox = imagettfbbox($font_size, 0, $font_path, $line_text);
				$w = $bbox[2] - $bbox[0];
				$x = round(($canvas_w - $w) / 2);
				$y = $y_start + ($i * 35);
				imagettftext($im, $font_size, 0, $x, $y, $black, $font_path, $line_text);
			}
		} else {
			// Fallback imagestring
			imagestring($im, 5, 50, 600, $display_text, $black);
		}

		return $im;
	}

	/**
	 * Download school QR code
	 *
	 * @param	int	$school_id
	 * @param	int	$board_id
	 * @return	void
	 */
	public function download_qr($school_id, $board_id = NULL)
	{
		$school = $this->School_model->getSchoolById($school_id, $this->current_vendor['id']);
		if (!$school) {
			show_404();
		}

		$board_name = '';
		if ($board_id) {
			$board = $this->School_board_model->getBoardById($board_id, $this->current_vendor['id']);
			if ($board) {
				$board_name = $board['board_name'];
			}
		}

		$base_url = $this->get_storefront_base_url();
		
		// Check if the school has branches
		$this->load->model('Branch_model');
		$branches = $this->Branch_model->getBranchesBySchool($school_id, $this->current_vendor['id']);
		
		if (!empty($branches)) {
			// If branches are available, link to the branch selection page
			$url = $base_url . 'school/' . $school['id'];
		} else {
			// If no branches, link directly to products list
			$url = $base_url . 'products/school/' . $school['slug'];
			
			// Only append board ID if there are multiple boards configured for the school
			$school_board_ids = $this->School_model->getSchoolBoardIds($school_id);
			if ($board_id && count($school_board_ids) > 1) {
				$url .= '/' . $board_id;
			}
		}

		$filename = 'qr_' . slugify($school['school_name']);
		if ($board_name) {
			$filename .= '_' . slugify($board_name);
		}
		$filename .= '.pdf';

		$this->generate_branded_qr_pdf($url, $school['school_name'], $board_name, $filename, (int) $school['id']);
	}

	/**
	 * Download school bookset page QR (same branded PDF as books-list QR).
	 *
	 * @param	int	$school_id
	 * @return	void
	 */
	public function download_bookset_qr($school_id)
	{
		$school = $this->School_model->getSchoolById($school_id, $this->current_vendor['id']);
		if (!$school) {
			show_404();
		}

		$base_url = $this->get_storefront_base_url();
		$url = $base_url . 'school-bookset/' . (int) $school['id'];

		$filename = 'qr_bookset_' . slugify($school['school_name']) . '.pdf';
		$this->generate_branded_qr_pdf($url, $school['school_name'], '', $filename, (int) $school['id']);
	}

	/**
	 * Download branch QR code
	 *
	 * @param	int	$branch_id
	 * @param	int	$board_id
	 * @return	void
	 */
	public function download_branch_qr($branch_id, $board_id = NULL)
	{
		$branch = $this->Branch_model->getBranchById($branch_id, $this->current_vendor['id']);
		if (!$branch) {
			show_404();
		}

		$board_name = '';
		if ($board_id) {
			$board = $this->School_board_model->getBoardById($board_id, $this->current_vendor['id']);
			if ($board) {
				$board_name = $board['board_name'];
			}
		}

		$base_url = $this->get_storefront_base_url();
		$url = $base_url . 'products/branch/' . $branch['slug'];
		
		// Only append board ID if there are multiple boards configured for the branch's parent school
		$school_board_ids = $this->School_model->getSchoolBoardIds($branch['school_id']);
		if ($board_id && count($school_board_ids) > 1) {
			$url .= '/' . $board_id;
		}

		$filename = 'qr_branch_' . slugify($branch['branch_name']);
		if ($board_name) {
			$filename .= '_' . slugify($board_name);
		}
		$filename .= '.pdf';

		$school_id_for_logo = !empty($branch['school_id']) ? (int) $branch['school_id'] : 0;
		$this->generate_branded_qr_pdf($url, $branch['branch_name'], $board_name, $filename, $school_id_for_logo);
	}

	/**
	 * Resolve school primary image to local/remote path.
	 *
	 * @param	int	$school_id
	 * @return	string
	 */
	private function resolve_school_logo_path($school_id)
	{
		$school_id = (int) $school_id;
		if ($school_id <= 0) {
			return '';
		}

		$images = $this->School_model->getSchoolImages($school_id);
		if (empty($images)) {
			return '';
		}

		$image_rel = '';
		foreach ($images as $img) {
			if (!empty($img['is_primary']) && !empty($img['image_path'])) {
				$image_rel = str_replace('\\', '/', (string) $img['image_path']);
				break;
			}
		}
		if ($image_rel === '' && !empty($images[0]['image_path'])) {
			$image_rel = str_replace('\\', '/', (string) $images[0]['image_path']);
		}
		if ($image_rel === '') {
			return '';
		}

		if (preg_match('#^https?://#i', $image_rel)) {
			return $image_rel;
		}

		$image_rel = ltrim($image_rel, '/');
		$fc = rtrim(str_replace('\\', '/', FCPATH), '/');
		$parent = rtrim(str_replace('\\', '/', dirname(FCPATH)), '/');

		$candidates = array(
			$fc . '/' . $image_rel,
			$fc . '/uploads/schools/' . basename($image_rel),
			$fc . '/kirtibook_erp_frontend/' . $image_rel,
			$fc . '/book_erp_frontend/' . $image_rel,
			$fc . '/kirtibook_erp_frontend/uploads/schools/' . basename($image_rel),
			$fc . '/book_erp_frontend/uploads/schools/' . basename($image_rel),
			$parent . '/kirtibook_erp_frontend/' . $image_rel,
			$parent . '/book_erp_frontend/' . $image_rel,
			$parent . '/kirtibook_erp_frontend/uploads/schools/' . basename($image_rel),
			$parent . '/book_erp_frontend/uploads/schools/' . basename($image_rel),
			$parent . '/frontend/' . $image_rel,
		);

		foreach ($candidates as $path) {
			if (!empty($path) && is_file($path) && @filesize($path) > 0) {
				return $path;
			}
		}

		return '';
	}

	/**
	 * Load an image path/URL into a resized PNG base64 payload.
	 *
	 * @param	string	$path
	 * @param	int	$max_w
	 * @param	int	$max_h
	 * @return	array{base64:string,mime:string}|null
	 */
	private function image_path_to_base64($path, $max_w = 320, $max_h = 90)
	{
		if ($path === '') {
			return null;
		}

		$logo_im = null;
		$logo_type = IMAGETYPE_PNG;
		$logo_w = 0;
		$logo_h = 0;
		$logo_mime = 'image/png';

		if (preg_match('#^https?://#i', $path)) {
			$raw = @file_get_contents($path);
			if ($raw === false) {
				return null;
			}
			$logo_im = @imagecreatefromstring($raw);
			if (!$logo_im) {
				return null;
			}
			$logo_w = imagesx($logo_im);
			$logo_h = imagesy($logo_im);
		} elseif (is_file($path)) {
			$info = @getimagesize($path);
			if (!$info) {
				return null;
			}
			$logo_mime = !empty($info['mime']) ? $info['mime'] : 'image/png';
			$logo_w = $info[0];
			$logo_h = $info[1];
			$logo_type = $info[2];
			switch ($logo_type) {
				case IMAGETYPE_PNG:
					$logo_im = @imagecreatefrompng($path);
					break;
				case IMAGETYPE_JPEG:
					$logo_im = @imagecreatefromjpeg($path);
					break;
				case IMAGETYPE_GIF:
					$logo_im = @imagecreatefromgif($path);
					break;
				case IMAGETYPE_WEBP:
					if (function_exists('imagecreatefromwebp')) {
						$logo_im = @imagecreatefromwebp($path);
					}
					break;
			}
		}

		if (!$logo_im || $logo_w <= 0 || $logo_h <= 0) {
			return null;
		}

		$scale = min($max_w / $logo_w, $max_h / $logo_h, 1);
		$new_w = max(1, (int) round($logo_w * $scale));
		$new_h = max(1, (int) round($logo_h * $scale));

		$resized = imagecreatetruecolor($new_w, $new_h);
		if ($logo_type == IMAGETYPE_PNG || $logo_type == IMAGETYPE_GIF || $logo_type == IMAGETYPE_WEBP) {
			imagealphablending($resized, false);
			imagesavealpha($resized, true);
			$transparent = imagecolorallocatealpha($resized, 255, 255, 255, 127);
			imagefill($resized, 0, 0, $transparent);
			imagealphablending($resized, true);
		} else {
			$white = imagecolorallocate($resized, 255, 255, 255);
			imagefill($resized, 0, 0, $white);
		}

		imagecopyresampled($resized, $logo_im, 0, 0, 0, 0, $new_w, $new_h, $logo_w, $logo_h);
		ob_start();
		imagepng($resized);
		$data = ob_get_clean();
		imagedestroy($logo_im);
		imagedestroy($resized);

		if ($data === false || $data === '') {
			return null;
		}

		return array(
			'base64' => base64_encode($data),
			'mime' => 'image/png',
		);
	}

	/**
	 * Generate and stream branded QR code PDF
	 *
	 * @param	string	$url			Storefront URL
	 * @param	string	$school_name	School or branch name
	 * @param	string	$board_name		Optional board name
	 * @param	string	$filename		Download filename
	 * @param	int	$school_id		Optional school id for school logo
	 * @return	void
	 */
	private function generate_branded_qr_pdf($url, $school_name, $board_name, $filename, $school_id = 0)
	{
		// Optimize PHP memory limit for Dompdf execution
		@ini_set('memory_limit', '256M');

		// 1. Plain QR (no logo overlay)
		include_once APPPATH . 'libraries/phpqrcode/qrlib.php';
		$temp_dir = FCPATH . 'uploads/temp/';
		if (!is_dir($temp_dir)) {
			@mkdir($temp_dir, 0777, true);
		}
		$temp_qr_file = $temp_dir . 'qr_' . uniqid('', true) . '.png';
		QRcode::png($url, $temp_qr_file, QR_ECLEVEL_H, 8, 2);

		$qr_base64 = '';
		if (is_file($temp_qr_file)) {
			$qr_base64 = base64_encode(file_get_contents($temp_qr_file));
			@unlink($temp_qr_file);
		}

		// 2. Vendor header logo
		$logo_base64 = '';
		$logo_mime = 'image/png';
		$vendor_logo = $this->image_path_to_base64($this->resolve_vendor_logo_path(), 320, 90);
		if ($vendor_logo) {
			$logo_base64 = $vendor_logo['base64'];
			$logo_mime = $vendor_logo['mime'];
		}

		// 3. School logo (beside school name)
		$school_logo_base64 = '';
		$school_logo_mime = 'image/png';
		$school_logo = $this->image_path_to_base64($this->resolve_school_logo_path((int) $school_id), 72, 72);
		if ($school_logo) {
			$school_logo_base64 = $school_logo['base64'];
			$school_logo_mime = $school_logo['mime'];
		}

		$vendor_name = isset($this->current_vendor['name']) ? $this->current_vendor['name'] : 'VARITTY';

		// 4. Construct HTML Template
		$html = '<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    @page {
        margin: 0;
    }
     body {
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
        margin: 0;
        padding: 18px;
        background-color: #ffffff;
        color: #000000;
    }
    .card {
        width: 100%;
        max-width: 400px;
        margin: 0 auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 28px 24px 24px;
        box-sizing: border-box;
        text-align: center;
        background: #ffffff;
    }
    .logo-container {
        min-height: 70px;
        margin-bottom: 8px;
        text-align: center;
        line-height: 70px;
    }
    .logo {
        max-width: 260px;
        max-height: 70px;
        vertical-align: middle;
    }
    .logo-text {
        font-size: 26px;
        font-weight: bold;
        color: #0f172a;
        line-height: 70px;
        margin: 0;
        letter-spacing: -0.3px;
    }
    .divider {
        border-top: 1px solid #eef2f7;
        margin: 12px 0 8px;
    }
    .qr-container {
        margin: 18px 0 14px;
        text-align: center;
    }
    .qr-image {
        width: 240px;
        height: 240px;
    }
    .school-row {
        margin: 10px auto 0;
        border-collapse: collapse;
    }
    .school-row td {
        vertical-align: middle;
        padding: 0;
    }
    .school-logo-cell {
        width: 56px;
        padding-right: 10px !important;
    }
    .school-logo {
        width: 48px;
        height: 48px;
    }
    .school-text-cell {
        text-align: left;
    }
    .school-name {
        font-size: 16px;
        font-weight: bold;
        color: #0f172a;
        margin: 0;
        line-height: 1.3;
        text-transform: uppercase;
    }
    .board-name {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        margin-top: 3px;
    }
</style>
</head>
<body>
    <div class="card">
        <div class="logo-container">';
		if (!empty($logo_base64)) {
			$html .= '<img class="logo" src="data:' . $logo_mime . ';base64,' . $logo_base64 . '" />';
		} else {
			$html .= '<h1 class="logo-text">' . htmlspecialchars($vendor_name) . '</h1>';
		}
		$html .= '</div>
        
        <div class="divider"></div>
        
        <div class="qr-container">';
		if (!empty($qr_base64)) {
			$html .= '<img class="qr-image" src="data:image/png;base64,' . $qr_base64 . '" />';
		}
		$html .= '</div>
        
        <div class="divider"></div>
        
        <table class="school-row"><tr>';
		if (!empty($school_logo_base64)) {
			$html .= '<td class="school-logo-cell"><img class="school-logo" src="data:' . $school_logo_mime . ';base64,' . $school_logo_base64 . '" /></td>';
			$html .= '<td class="school-text-cell">';
		} else {
			$html .= '<td style="text-align:center;">';
		}
		$html .= '<div class="school-name">' . htmlspecialchars($school_name) . '</div>';
		if (!empty($board_name)) {
			$html .= '<div class="board-name">' . htmlspecialchars($board_name) . '</div>';
		}
		$html .= '</td></tr></table>
</div>
</body>
</html>';

		// 5. Generate PDF
		$this->load->library('pdf');
		$pdf = new Pdf();
		$pdf->set_option('isHtml5ParserEnabled', true);
		$pdf->set_option('isRemoteEnabled', true);
		$pdf->load_html($html);
		$pdf->set_paper('A5', 'portrait');
		$pdf->render();
		$pdf->stream($filename, array("Attachment" => 1));
		exit;
	}

	/**
	 * Stream school QR code preview
	 *
	 * @param	int	$school_id
	 * @param	int	$board_id
	 * @return	void
	 */
	public function qr_preview($school_id, $board_id = NULL)
	{
		$school = $this->School_model->getSchoolById($school_id, $this->current_vendor['id']);
		if (!$school) {
			show_404();
		}

		$board_name = '';
		if ($board_id) {
			$board = $this->School_board_model->getBoardById($board_id, $this->current_vendor['id']);
			if ($board) {
				$board_name = $board['board_name'];
			}
		}

		$base_url = $this->get_storefront_base_url();
		$url = $base_url . 'products/school/' . $school['slug'];
		if ($board_id) {
			$url .= '/' . $board_id;
		}

		$im = $this->generate_branded_qr_image($url, $school['school_name'], $board_name);

		header('Content-Type: image/png');
		imagepng($im);
		imagedestroy($im);
		exit;
	}

	/**
	 * Stream branch QR code preview
	 *
	 * @param	int	$branch_id
	 * @param	int	$board_id
	 * @return	void
	 */
	public function branch_qr_preview($branch_id, $board_id = NULL)
	{
		$branch = $this->Branch_model->getBranchById($branch_id, $this->current_vendor['id']);
		if (!$branch) {
			show_404();
		}

		$board_name = '';
		if ($board_id) {
			$board = $this->School_board_model->getBoardById($board_id, $this->current_vendor['id']);
			if ($board) {
				$board_name = $board['board_name'];
			}
		}

		$base_url = $this->get_storefront_base_url();
		$url = $base_url . 'products/branch/' . $branch['slug'];
		if ($board_id) {
			$url .= '/' . $board_id;
		}

		$im = $this->generate_branded_qr_image($url, $branch['branch_name'], $board_name);

		header('Content-Type: image/png');
		imagepng($im);
		imagedestroy($im);
		exit;
	}
}
