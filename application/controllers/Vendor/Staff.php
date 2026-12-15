<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once(APPPATH . 'controllers/Vendor/Vendor_base.php');

/**
 * Vendor staff management (module access + warehouse assignment data).
 */
class Staff extends Vendor_base
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Vendor_staff_model');
		$this->load->model('Purchase_in_model');
		$this->load->library('form_validation');
		$this->requireStaffModule('staff');
	}

	public function index()
	{
		$filters = array(
			'status' => $this->input->get('status', TRUE),
			'search' => trim((string) $this->input->get('search', TRUE)),
		);

		$per_page = 10;
		$page = (int) $this->input->get('page');
		if ($page < 1) {
			$page = 1;
		}
		$offset = ($page - 1) * $per_page;

		$total = $this->Vendor_staff_model->count_all($filters);
		$staff_list = $this->Vendor_staff_model->get_all($filters, $per_page, $offset);

		foreach ($staff_list as &$row) {
			$row['module_keys'] = $this->Vendor_staff_model->get_permission_keys((int) $row['id']);
			$row['warehouse_ids'] = $this->Vendor_staff_model->get_warehouse_ids((int) $row['id']);
		}
		unset($row);

		$data['staff_list'] = $staff_list;
		$data['total_staff'] = $total;
		$data['per_page'] = $per_page;
		$data['current_page'] = $page;
		$data['total_pages'] = (int) ceil($total / $per_page);
		$data['filters'] = $filters;
		$data['module_definitions'] = $this->Vendor_staff_model->get_module_definitions();
		$data['title'] = 'Staff';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['content'] = $this->load->view('vendor/staff/index', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	public function add()
	{
		$this->form_validation->set_rules('name', 'Name', 'required|trim');
		$this->form_validation->set_rules('username', 'Username', 'required|trim');
		$this->form_validation->set_rules('email', 'Email', 'trim|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]');

		$warehouses = $this->get_warehouse_options();
		$stock_enabled = $this->has_stock_feature();
		$schools = $this->get_school_options();

		if ($this->form_validation->run() == FALSE) {
			$data['warehouses'] = $warehouses;
			$data['schools'] = $schools;
			$data['stock_enabled'] = $stock_enabled;
			$module_defs = $this->Vendor_staff_model->get_module_definitions();
			if (!$this->checkFeatureAccess('pos-books') && !$this->checkFeatureAccess('pos_books')) {
				unset($module_defs['orders_store'], $module_defs['orders_stall']);
			}
			$data['module_definitions'] = $module_defs;
			$data['selected_modules'] = (array) $this->input->post('modules');
			$data['selected_warehouses'] = array_map('intval', (array) $this->input->post('warehouse_ids'));
			$data['title'] = 'Add Staff';
			$data['current_vendor'] = $this->current_vendor;
			$data['vendor_domain'] = $this->getVendorDomainForUrl();
			$data['content'] = $this->load->view('vendor/staff/add', $data, TRUE);
			$this->load->view('vendor/layouts/index_template', $data);
			return;
		}

		$username = trim((string) $this->input->post('username', TRUE));
		$email = trim((string) $this->input->post('email', TRUE));

		if ($this->is_owner_username($username)) {
			$this->session->set_flashdata('error', 'Username is reserved for the vendor owner account.');
			redirect('staff/add');
			return;
		}

		if ($this->Vendor_staff_model->username_exists($username)) {
			$this->session->set_flashdata('error', 'Username is already in use.');
			redirect('staff/add');
			return;
		}

		if ($email !== '' && $this->Vendor_staff_model->email_exists($email)) {
			$this->session->set_flashdata('error', 'Email is already in use.');
			redirect('staff/add');
			return;
		}

		$plain_password = trim((string) $this->input->post('password', TRUE));
		$module_keys = $this->sanitize_modules((array) $this->input->post('modules'));
		$warehouse_ids = $stock_enabled
			? $this->sanitize_warehouse_ids((array) $this->input->post('warehouse_ids'), $warehouses)
			: array();

		$app_assign = $this->resolve_app_stock_assignment($warehouses);
		if (!empty($app_assign['error'])) {
			$this->session->set_flashdata('error', $app_assign['error']);
			redirect('staff/add');
			return;
		}
		if (!empty($app_assign['app_only'])) {
			$warehouse_ids = $app_assign['warehouse_ids'];
			if (!in_array('pos', $module_keys, true)) {
				$module_keys[] = 'pos';
			}
		}

		$staff_data = array(
			'name' => trim((string) $this->input->post('name', TRUE)),
			'username' => $username,
			'email' => $email !== '' ? $email : null,
			'password' => sha1($plain_password),
			'status' => $this->input->post('status') ? 1 : 0,
			'app_only' => !empty($app_assign['app_only']) ? 1 : 0,
			'app_counter_type' => !empty($app_assign['app_only']) ? $app_assign['app_counter_type'] : null,
			'app_school_id' => !empty($app_assign['app_only']) ? $app_assign['app_school_id'] : null,
			'is_owner' => 0,
		);

		$staff_id = $this->Vendor_staff_model->create_staff($staff_data, $module_keys, $warehouse_ids);
		if ($staff_id) {
			$this->session->set_flashdata('success', 'Staff created. Username: ' . $username . ' | Password: ' . $plain_password);
			redirect('staff');
			return;
		}

		$this->session->set_flashdata('error', 'Failed to create staff member.');
		redirect('staff/add');
	}

	public function edit($staff_id)
	{
		$staff_id = (int) $staff_id;
		$staff = $this->Vendor_staff_model->get_by_id($staff_id);
		if (!$staff) {
			show_404();
		}

		$this->form_validation->set_rules('name', 'Name', 'required|trim');
		$this->form_validation->set_rules('username', 'Username', 'required|trim');
		$this->form_validation->set_rules('email', 'Email', 'trim|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'trim|min_length[6]');

		$warehouses = $this->get_warehouse_options();
		$stock_enabled = $this->has_stock_feature();
		$schools = $this->get_school_options();

		if ($this->form_validation->run() == FALSE) {
			$data['staff'] = $staff;
			$data['warehouses'] = $warehouses;
			$data['schools'] = $schools;
			$data['stock_enabled'] = $stock_enabled;
			$module_defs = $this->Vendor_staff_model->get_module_definitions();
			if (!$this->checkFeatureAccess('pos-books') && !$this->checkFeatureAccess('pos_books')) {
				unset($module_defs['orders_store'], $module_defs['orders_stall']);
			}
			$data['module_definitions'] = $module_defs;
			$data['selected_modules'] = $this->input->post('modules') !== null
				? (array) $this->input->post('modules')
				: $this->Vendor_staff_model->get_permission_keys($staff_id);
			$data['selected_warehouses'] = $this->input->post('warehouse_ids') !== null
				? array_map('intval', (array) $this->input->post('warehouse_ids'))
				: $this->Vendor_staff_model->get_warehouse_ids($staff_id);
			$data['title'] = 'Edit Staff';
			$data['current_vendor'] = $this->current_vendor;
			$data['vendor_domain'] = $this->getVendorDomainForUrl();
			$data['content'] = $this->load->view('vendor/staff/edit', $data, TRUE);
			$this->load->view('vendor/layouts/index_template', $data);
			return;
		}

		$username = trim((string) $this->input->post('username', TRUE));
		$email = trim((string) $this->input->post('email', TRUE));

		if ($this->is_owner_username($username) && strcasecmp($username, $staff['username']) !== 0) {
			$this->session->set_flashdata('error', 'Username is reserved for the vendor owner account.');
			redirect('staff/edit/' . $staff_id);
			return;
		}

		if ($this->Vendor_staff_model->username_exists($username, $staff_id)) {
			$this->session->set_flashdata('error', 'Username is already in use.');
			redirect('staff/edit/' . $staff_id);
			return;
		}

		if ($email !== '' && $this->Vendor_staff_model->email_exists($email, $staff_id)) {
			$this->session->set_flashdata('error', 'Email is already in use.');
			redirect('staff/edit/' . $staff_id);
			return;
		}

		$session_staff_id = (int) $this->session->userdata('vendor_staff_id');
		$new_status = $this->input->post('status') ? 1 : 0;
		if ($session_staff_id === $staff_id && $new_status === 0) {
			$this->session->set_flashdata('error', 'You cannot deactivate your own account.');
			redirect('staff/edit/' . $staff_id);
			return;
		}

		$app_assign = $this->resolve_app_stock_assignment($warehouses);
		if (!empty($app_assign['error'])) {
			$this->session->set_flashdata('error', $app_assign['error']);
			redirect('staff/edit/' . $staff_id);
			return;
		}
		$app_only = !empty($app_assign['app_only']) ? 1 : 0;

		$update = array(
			'name' => trim((string) $this->input->post('name', TRUE)),
			'username' => $username,
			'email' => $email !== '' ? $email : null,
			'status' => $new_status,
			'app_only' => $app_only,
			'app_counter_type' => $app_only ? $app_assign['app_counter_type'] : null,
			'app_school_id' => $app_only ? $app_assign['app_school_id'] : null,
		);

		$password = trim((string) $this->input->post('password', TRUE));
		if ($password !== '') {
			$update['password'] = sha1($password);
		}

		$module_keys = $this->sanitize_modules((array) $this->input->post('modules'));
		if ($app_only && !in_array('pos', $module_keys, true)) {
			$module_keys[] = 'pos';
		}
		if ($session_staff_id === $staff_id && !in_array('staff', $module_keys, true)) {
			$module_keys[] = 'staff';
		}

		$warehouse_ids = $stock_enabled
			? $this->sanitize_warehouse_ids((array) $this->input->post('warehouse_ids'), $warehouses)
			: $this->Vendor_staff_model->get_warehouse_ids($staff_id);
		if ($app_only) {
			$warehouse_ids = $app_assign['warehouse_ids'];
		}

		if ($this->Vendor_staff_model->update_staff($staff_id, $update, $module_keys, $warehouse_ids)) {
			if ($session_staff_id === $staff_id) {
				$this->session->set_userdata('vendor_staff_modules', $module_keys);
				$this->session->set_userdata('vendor_staff_warehouse_ids', $warehouse_ids);
				$this->session->set_userdata('vendor_staff_app_only', $app_only);
				$this->session->set_userdata('vendor_staff_app_counter_type', $update['app_counter_type']);
				$this->session->set_userdata('vendor_staff_app_school_id', (int) $update['app_school_id']);
				$this->session->set_userdata('vendor_staff_name', $update['name']);
			}
			$this->session->set_flashdata('success', 'Staff updated successfully. If they are already logged in, ask them to refresh the page (or wait a few seconds) to see new modules like POS.');
			redirect('staff');
			return;
		}

		$this->session->set_flashdata('error', 'Failed to update staff member.');
		redirect('staff/edit/' . $staff_id);
	}

	public function delete($staff_id)
	{
		$staff_id = (int) $staff_id;
		$staff = $this->Vendor_staff_model->get_by_id($staff_id);
		if (!$staff) {
			show_404();
		}

		$session_staff_id = (int) $this->session->userdata('vendor_staff_id');
		if ($session_staff_id === $staff_id) {
			$this->session->set_flashdata('error', 'You cannot delete your own account.');
			redirect('staff');
			return;
		}

		$this->Vendor_staff_model->delete_staff($staff_id);
		$this->session->set_flashdata('success', 'Staff deleted successfully.');
		redirect('staff');
	}

	public function toggle_status()
	{
		$staff_id = (int) $this->input->post('staff_id');
		$status = (int) $this->input->post('status') ? 1 : 0;
		$staff = $this->Vendor_staff_model->get_by_id($staff_id);
		if (!$staff) {
			$this->output->set_content_type('application/json')->set_output(json_encode(array(
				'success' => false,
				'message' => 'Staff not found.',
			)));
			return;
		}

		$session_staff_id = (int) $this->session->userdata('vendor_staff_id');
		if ($session_staff_id === $staff_id && $status === 0) {
			$this->output->set_content_type('application/json')->set_output(json_encode(array(
				'success' => false,
				'message' => 'You cannot deactivate your own account.',
			)));
			return;
		}

		$this->Vendor_staff_model->set_status($staff_id, $status);
		$this->output->set_content_type('application/json')->set_output(json_encode(array(
			'success' => true,
			'message' => 'Status updated.',
		)));
	}

	/**
	 * @return bool
	 */
	protected function has_stock_feature()
	{
		return $this->checkFeatureAccess('stock_management') || $this->checkFeatureAccess('stock-management');
	}

	/**
	 * @return array
	 */
	protected function get_warehouse_options()
	{
		if (!$this->has_stock_feature()) {
			return array();
		}
		$vendor_id = (int) $this->current_vendor['id'];
		return $this->Purchase_in_model->get_warehouses($vendor_id, array('status' => 1));
	}

	/**
	 * @return array
	 */
	protected function get_school_options()
	{
		if (!$this->db->table_exists('erp_schools')) {
			return array();
		}
		$rows = $this->db->select('id, school_name')
			->from('erp_schools')
			->order_by('school_name', 'ASC')
			->get()
			->result_array();
		return is_array($rows) ? $rows : array();
	}

	/**
	 * Resolve App-only counter type → warehouse stock source.
	 *
	 * @param	array	$warehouses
	 * @return	array{app_only:int,app_counter_type:?string,app_school_id:?int,warehouse_ids:array,error:?string}
	 */
	protected function resolve_app_stock_assignment($warehouses)
	{
		$out = array(
			'app_only' => 0,
			'app_counter_type' => null,
			'app_school_id' => null,
			'warehouse_ids' => array(),
			'error' => null,
		);

		if (!$this->input->post('app_only')) {
			return $out;
		}

		$out['app_only'] = 1;
		$type = strtolower(trim((string) $this->input->post('app_counter_type', TRUE)));
		if (!in_array($type, array('store', 'stall', 'school'), true)) {
			$out['error'] = 'Choose a counter type for App staff: Store, Stall, or School.';
			return $out;
		}
		$out['app_counter_type'] = $type;

		$by_id = array();
		foreach ($warehouses as $wh) {
			$by_id[(int) $wh['id']] = $wh;
		}

		if ($type === 'store' || $type === 'stall') {
			$wid = (int) $this->input->post('app_warehouse_id');
			if ($wid <= 0 || !isset($by_id[$wid])) {
				$out['error'] = $type === 'store'
					? 'Select the main stock warehouse for Store counter.'
					: 'Select a stall warehouse for Stall counter.';
				return $out;
			}
			$is_stall = !empty($by_id[$wid]['is_stall']) && (int) $by_id[$wid]['is_stall'] === 1;
			if ($type === 'store' && $is_stall) {
				$out['error'] = 'Store counter must use a main (non-stall) warehouse.';
				return $out;
			}
			if ($type === 'stall' && !$is_stall) {
				$out['error'] = 'Stall counter must use a stall warehouse.';
				return $out;
			}
			$out['warehouse_ids'] = array($wid);
			return $out;
		}

		// school
		$school_id = (int) $this->input->post('app_school_id');
		if ($school_id <= 0) {
			$out['error'] = 'Select a school for School counter.';
			return $out;
		}
		$out['app_school_id'] = $school_id;
		$wid = $this->resolve_warehouse_for_school($school_id, $warehouses);
		if ($wid <= 0) {
			$out['error'] = 'No warehouse/stall is linked to that school. Link a warehouse to the school first.';
			return $out;
		}
		$out['warehouse_ids'] = array($wid);
		return $out;
	}

	/**
	 * @param	int		$school_id
	 * @param	array	$warehouses
	 * @return	int
	 */
	protected function resolve_warehouse_for_school($school_id, $warehouses)
	{
		$school_id = (int) $school_id;
		if ($school_id <= 0) {
			return 0;
		}

		foreach ($warehouses as $wh) {
			if (!empty($wh['school_id']) && (int) $wh['school_id'] === $school_id) {
				return (int) $wh['id'];
			}
		}

		if ($this->db->table_exists('erp_stall_schools')) {
			$row = $this->db->select('stall_id')
				->from('erp_stall_schools')
				->where('school_id', $school_id)
				->order_by('id', 'ASC')
				->limit(1)
				->get()
				->row_array();
			if (!empty($row['stall_id'])) {
				$sid = (int) $row['stall_id'];
				foreach ($warehouses as $wh) {
					if ((int) $wh['id'] === $sid) {
						return $sid;
					}
				}
			}
		}

		return 0;
	}

	/**
	 * @param string $username
	 * @return bool
	 */
	protected function is_owner_username($username)
	{
		$owner = isset($this->current_vendor['username']) ? trim((string) $this->current_vendor['username']) : '';
		return $owner !== '' && strcasecmp($owner, trim((string) $username)) === 0;
	}

	/**
	 * @param array $modules
	 * @return array
	 */
	protected function sanitize_modules($modules)
	{
		$allowed = array_keys($this->Vendor_staff_model->get_module_definitions());
		$out = array();
		foreach ($modules as $key) {
			$key = trim((string) $key);
			if (in_array($key, $allowed, true) && !in_array($key, $out, true)) {
				$out[] = $key;
			}
		}
		return $out;
	}

	/**
	 * @param array $ids
	 * @param array $warehouses
	 * @return array
	 */
	protected function sanitize_warehouse_ids($ids, $warehouses)
	{
		$valid = array();
		foreach ($warehouses as $wh) {
			$valid[(int) $wh['id']] = true;
		}
		$out = array();
		foreach ($ids as $id) {
			$id = (int) $id;
			if ($id > 0 && isset($valid[$id]) && !in_array($id, $out, true)) {
				$out[] = $id;
			}
		}
		return $out;
	}
}
