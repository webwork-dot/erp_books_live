<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Warehouse / Stall management (available to all vendors, not purchase-only).
 */

require_once(APPPATH . 'controllers/Vendor/Vendor_base.php');

class Warehouses extends Vendor_base
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Purchase_in_model');
		$this->load->model('Location_model');
		$this->load->library('form_validation');

		// Staff need the dedicated Warehouses module (Stock Management alone is not enough).
		$staff_id = (int)$this->session->userdata('vendor_staff_id');
		if ($staff_id > 0) {
			$ok = $this->staffHasAnyModule(array('warehouses'));
			if (!$ok) {
				show_error('You do not have permission to manage warehouses.', 403);
				return;
			}
		}

		$db_key = !empty($this->db->database) ? (string)$this->db->database : 'default';
		$schema_sess_key = 'purchase_in_schema_checked_' . $db_key;
		if (!$this->input->is_ajax_request() && strtoupper((string)$this->input->method()) === 'GET' && !$this->session->userdata($schema_sess_key)) {
			$this->Purchase_in_model->ensureTables();
			$this->session->set_userdata($schema_sess_key, TRUE);
		}
	}

	private function staffHasAnyModule(array $keys)
	{
		$modules = $this->session->userdata('vendor_staff_modules');
		if (!is_array($modules)) {
			return FALSE;
		}
		foreach ($keys as $key) {
			if (in_array($key, $modules, TRUE)) {
				return TRUE;
			}
		}
		return FALSE;
	}

	private function ownerId()
	{
		return (int)$this->current_vendor['id'];
	}

	private function render($view, $data)
	{
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['wh_base'] = 'warehouses';
		$data['content'] = $this->load->view($view, $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	private function listPaging($default_per_page = 20)
	{
		$per_page = (int)$this->input->get('per_page');
		if ($per_page <= 0) {
			$per_page = (int)$default_per_page;
		}
		if ($per_page < 1) {
			$per_page = 20;
		}
		if ($per_page > 100) {
			$per_page = 100;
		}
		$page = max(1, (int)$this->input->get('page'));
		return array(
			'per_page' => $per_page,
			'current_page' => $page,
			'offset' => ($page - 1) * $per_page
		);
	}

	public function index()
	{
		$filters = array(
			'search' => trim((string)$this->input->get('search', TRUE)),
			'status' => $this->input->get('status'),
			'company_id' => (int)$this->input->get('company_id')
		);
		if ($filters['status'] === NULL || $filters['status'] === false) {
			$filters['status'] = '';
		}
		if ($filters['company_id'] <= 0) {
			$filters['company_id'] = '';
		}
		$paging = $this->listPaging(20);
		$total = $this->Purchase_in_model->count_warehouses($this->ownerId(), $filters);
		$total_pages = $paging['per_page'] > 0 ? (int)ceil($total / $paging['per_page']) : 1;
		if ($paging['current_page'] > $total_pages && $total_pages > 0) {
			$paging['current_page'] = $total_pages;
			$paging['offset'] = ($paging['current_page'] - 1) * $paging['per_page'];
		}

		$data['title'] = 'Warehouses - ' . $this->current_vendor['name'];
		$data['items'] = $this->Purchase_in_model->get_warehouses($this->ownerId(), $filters, $paging['per_page'], $paging['offset']);
		$data['companies'] = $this->Purchase_in_model->get_companies($this->ownerId(), TRUE);
		$data['filters'] = $filters;
		$data['total_items'] = $total;
		$data['current_page'] = $paging['current_page'];
		$data['per_page'] = $paging['per_page'];
		$data['total_pages'] = max(1, $total_pages);
		$data['breadcrumb'] = array(
			array('label' => 'Warehouses', 'active' => TRUE)
		);
		$this->render('vendor/purchase_in/warehouses/index', $data);
	}

	public function add()
	{
		$data = $this->warehouseFormBaseData();
		$data['title'] = 'Add Warehouse - ' . $this->current_vendor['name'];
		$data['breadcrumb'] = array(
			array('label' => 'Warehouses', 'url' => base_url('warehouses')),
			array('label' => 'Add', 'active' => TRUE)
		);

		$this->form_validation->set_rules('warehouse_name', 'Name', 'required|trim|max_length[200]');
		if ($this->input->post('is_stall')) {
			$this->form_validation->set_rules('staff_ids[]', 'Staff', 'required');
		} elseif (!empty($data['companies'])) {
			$this->form_validation->set_rules('company_ids[]', 'Companies', 'required');
		}

		if ($this->form_validation->run() === FALSE) {
			$state_id = (int)$this->input->post('state_id');
			if ($state_id > 0) {
				$data['cities'] = $this->Location_model->getCitiesByState($state_id);
			}
			$this->render('vendor/purchase_in/warehouses/form', $data);
			return;
		}

		$payload = $this->warehousePayload();
		$payload['vendor_id'] = $this->ownerId();
		$company_ids = !empty($payload['is_stall']) ? array() : $this->input->post('company_ids');
		$staff_ids = $this->sanitizeWarehouseStaffIds($this->input->post('staff_ids'));
		if (!empty($payload['is_stall']) && empty($staff_ids)) {
			$this->session->set_flashdata('error', 'Please assign at least one staff member to this stall.');
			$this->render('vendor/purchase_in/warehouses/form', $data);
			return;
		}

		$id = $this->Purchase_in_model->add_warehouse(
			$payload,
			is_array($company_ids) ? $company_ids : array(),
			$staff_ids
		);
		if ($id) {
			$school_ids_post = !empty($payload['is_stall']) ? $this->input->post('school_ids') : array();
			$this->Purchase_in_model->sync_stall_schools((int)$id, is_array($school_ids_post) ? $school_ids_post : array());
			$this->whLog('warehouse', (int)$id, $payload['warehouse_name'], 'create', !empty($payload['is_stall']) ? 'Stall created' : 'Warehouse created', array(
				'company_ids' => $company_ids,
				'is_stall' => !empty($payload['is_stall']) ? 1 : 0,
				'staff_ids' => $staff_ids,
			));
		}
		$this->session->set_flashdata($id ? 'success' : 'error', $id ? 'Saved successfully.' : 'Failed to save.');
		redirect('warehouses');
	}

	public function edit($id)
	{
		$item = $this->Purchase_in_model->get_warehouse($id, $this->ownerId());
		if (!$item) {
			$this->session->set_flashdata('error', 'Warehouse not found.');
			redirect('warehouses');
			return;
		}

		$data = $this->warehouseFormBaseData();
		$data['title'] = 'Edit Warehouse - ' . $this->current_vendor['name'];
		$data['item'] = $item;
		$data['selected_schools'] = $this->Purchase_in_model->get_stall_school_ids((int)$id);
		$data['cities'] = !empty($item['state_id']) ? $this->Location_model->getCitiesByState((int)$item['state_id']) : array();
		$data['breadcrumb'] = array(
			array('label' => 'Warehouses', 'url' => base_url('warehouses')),
			array('label' => 'Edit', 'active' => TRUE)
		);

		$this->form_validation->set_rules('warehouse_name', 'Name', 'required|trim|max_length[200]');
		if ($this->input->post('is_stall')) {
			$this->form_validation->set_rules('staff_ids[]', 'Staff', 'required');
		} elseif (!empty($data['companies'])) {
			$this->form_validation->set_rules('company_ids[]', 'Companies', 'required');
		}

		if ($this->form_validation->run() === FALSE) {
			$state_id = (int)$this->input->post('state_id');
			if ($state_id > 0) {
				$data['cities'] = $this->Location_model->getCitiesByState($state_id);
			}
			$this->render('vendor/purchase_in/warehouses/form', $data);
			return;
		}

		$payload = $this->warehousePayload();
		$company_ids = !empty($payload['is_stall']) ? array() : $this->input->post('company_ids');
		$staff_ids = $this->sanitizeWarehouseStaffIds($this->input->post('staff_ids'));
		if (!empty($payload['is_stall']) && empty($staff_ids)) {
			$this->session->set_flashdata('error', 'Please assign at least one staff member to this stall.');
			$this->render('vendor/purchase_in/warehouses/form', $data);
			return;
		}

		$ok = $this->Purchase_in_model->update_warehouse(
			(int)$id,
			$payload,
			$this->ownerId(),
			is_array($company_ids) ? $company_ids : array(),
			$staff_ids
		);
		if ($ok) {
			$school_ids_post = !empty($payload['is_stall']) ? $this->input->post('school_ids') : array();
			$this->Purchase_in_model->sync_stall_schools((int)$id, is_array($school_ids_post) ? $school_ids_post : array());
			$this->whLog('warehouse', (int)$id, $payload['warehouse_name'], 'update', !empty($payload['is_stall']) ? 'Stall updated' : 'Warehouse updated', array(
				'company_ids' => $company_ids,
				'is_stall' => !empty($payload['is_stall']) ? 1 : 0,
				'staff_ids' => $staff_ids,
			));
		}
		$this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Updated successfully.' : 'Failed to update.');
		redirect('warehouses');
	}

	public function delete($id)
	{
		$existing = $this->Purchase_in_model->get_warehouse((int)$id, $this->ownerId());
		$ok = $this->Purchase_in_model->delete_warehouse((int)$id, $this->ownerId());
		if ($ok) {
			$this->whLog('warehouse', (int)$id, $existing ? $existing['warehouse_name'] : ('#' . $id), 'delete', 'Warehouse deleted');
		}
		$this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Warehouse deleted.' : 'Failed to delete warehouse.');
		redirect('warehouses');
	}

	public function get_cities()
	{
		header('Content-Type: application/json');
		$state_id = (int)$this->input->get('state_id');
		$cities = $state_id > 0 ? $this->Location_model->getCitiesByState($state_id) : array();
		$state = $state_id > 0 ? $this->Location_model->getStateById($state_id) : NULL;
		echo json_encode(array(
			'status' => 'success',
			'cities' => $cities,
			'state_code' => $state && isset($state['code']) ? (string)$state['code'] : ''
		));
	}

	private function warehouseFormBaseData()
	{
		$this->load->model('School_model');
		$this->load->model('Vendor_staff_model');

		return array(
			'states' => $this->Location_model->getAllStates(),
			'cities' => array(),
			'companies' => $this->Purchase_in_model->get_companies($this->ownerId(), TRUE),
			'schools' => $this->School_model->getSchoolsByVendor($this->ownerId(), array('status' => 'active')),
			'staff_list' => $this->Vendor_staff_model->get_all(array('status' => 1)),
		);
	}

	private function sanitizeWarehouseStaffIds($raw)
	{
		$this->load->model('Vendor_staff_model');
		$allowed = array();
		foreach ($this->Vendor_staff_model->get_all(array('status' => 1)) as $staff) {
			$allowed[(int)$staff['id']] = TRUE;
		}

		$out = array();
		foreach ((array)$raw as $id) {
			$id = (int)$id;
			if ($id > 0 && isset($allowed[$id]) && !in_array($id, $out, TRUE)) {
				$out[] = $id;
			}
		}
		return $out;
	}

	private function warehousePayload()
	{
		$status = $this->input->post('status');
		$is_stall = $this->input->post('is_stall') ? 1 : 0;
		$school_id = (int)$this->input->post('school_id');

		if ($is_stall) {
			$address_1 = NULL;
			$state_id = NULL;
			$city_id = NULL;
			$pincode = NULL;
			$resolved_school_id = NULL;

			if ($school_id > 0) {
				$this->load->model('School_model');
				$school = $this->School_model->getSchoolById($school_id, $this->ownerId());
				if ($school) {
					$resolved_school_id = (int)$school['id'];
					$address_1 = trim((string)(isset($school['address']) ? $school['address'] : '')) ?: NULL;
					$state_id = !empty($school['state_id']) ? (int)$school['state_id'] : NULL;
					$city_id = !empty($school['city_id']) ? (int)$school['city_id'] : NULL;
					$pincode = trim((string)(isset($school['pincode']) ? $school['pincode'] : '')) ?: NULL;
				}
			}

			return array(
				'warehouse_name' => trim((string)$this->input->post('warehouse_name', TRUE)),
				'is_stall' => 1,
				'school_id' => $resolved_school_id,
				'address_1' => $address_1,
				'address_2' => NULL,
				'address_3' => NULL,
				'state_id' => $state_id,
				'city_id' => $city_id,
				'pincode' => $pincode,
				'status' => ($status === NULL || $status === '' || (string)$status === '1') ? 1 : 0,
			);
		}

		return array(
			'warehouse_name' => trim((string)$this->input->post('warehouse_name', TRUE)),
			'is_stall' => 0,
			'school_id' => NULL,
			'address_1' => trim((string)$this->input->post('address_1', TRUE)) ?: NULL,
			'address_2' => trim((string)$this->input->post('address_2', TRUE)) ?: NULL,
			'address_3' => trim((string)$this->input->post('address_3', TRUE)) ?: NULL,
			'state_id' => (int)$this->input->post('state_id') ?: NULL,
			'city_id' => (int)$this->input->post('city_id') ?: NULL,
			'pincode' => trim((string)$this->input->post('pincode', TRUE)) ?: NULL,
			'status' => ($status === NULL || $status === '' || (string)$status === '1') ? 1 : 0,
		);
	}

	private function whLog($entity_type, $entity_id, $entity_label, $action, $action_label, $meta = NULL)
	{
		$actor_name = '';
		if (!empty($this->current_vendor['name'])) {
			$actor_name = $this->current_vendor['name'];
		} elseif (!empty($this->current_vendor['business_name'])) {
			$actor_name = $this->current_vendor['business_name'];
		}
		$staff_name = trim((string)$this->session->userdata('vendor_staff_name'));
		if ($staff_name !== '') {
			$actor_name = $staff_name;
		}
		$this->Purchase_in_model->log_activity($this->ownerId(), array(
			'entity_type' => $entity_type,
			'entity_id' => $entity_id,
			'entity_label' => $entity_label,
			'action' => $action,
			'action_label' => $action_label,
			'actor_id' => $this->ownerId(),
			'actor_name' => $actor_name,
			'meta' => $meta,
			'ip_address' => $this->input->ip_address()
		));
	}
}
