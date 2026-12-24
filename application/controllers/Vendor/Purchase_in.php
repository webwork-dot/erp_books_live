<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Purchase In Controller
 * Vendors, Companies, Warehouses
 */

require_once(APPPATH . 'controllers/Vendor/Vendor_base.php');

class Purchase_in extends Vendor_base
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Purchase_in_model');
		$this->load->model('Location_model');
		$this->load->library('form_validation');
		$this->requireStaffModule('purchase_in');

		if (!$this->checkFeatureAccess('purchase-in-category') && !$this->checkFeatureAccess('purchase-in') && !$this->checkFeatureAccess('purchase_in')) {
			redirect('dashboard');
			return;
		}

		// Run schema check at most once per session per DB, and only on non-AJAX GET requests
		$db_key = !empty($this->db->database) ? (string)$this->db->database : 'default';
		$schema_sess_key = 'purchase_in_schema_checked_' . $db_key;
		if (!$this->input->is_ajax_request() && strtoupper((string)$this->input->method()) === 'GET' && !$this->session->userdata($schema_sess_key)) {
			$this->Purchase_in_model->ensureTables();
			$this->session->set_userdata($schema_sess_key, TRUE);
		}
	}

	private function ownerId()
	{
		return (int)$this->current_vendor['id'];
	}

	private function render($view, $data)
	{
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['content'] = $this->load->view($view, $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Shared list paging + filter bag for purchase-in index pages.
	 */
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

	/* ===================== Vendors ===================== */

	public function vendors()
	{
		$filters = array(
			'search' => trim((string)$this->input->get('search', TRUE)),
			'status' => $this->input->get('status')
		);
		if ($filters['status'] === NULL || $filters['status'] === false) {
			$filters['status'] = '';
		}
		$paging = $this->listPaging(20);
		$total = $this->Purchase_in_model->count_vendors($this->ownerId(), $filters);
		$total_pages = $paging['per_page'] > 0 ? (int)ceil($total / $paging['per_page']) : 1;
		if ($paging['current_page'] > $total_pages && $total_pages > 0) {
			$paging['current_page'] = $total_pages;
			$paging['offset'] = ($paging['current_page'] - 1) * $paging['per_page'];
		}

		$data['title'] = 'Purchase Vendors - ' . $this->current_vendor['name'];
		$data['items'] = $this->Purchase_in_model->get_vendors($this->ownerId(), $filters, $paging['per_page'], $paging['offset']);
		$data['filters'] = $filters;
		$data['total_items'] = $total;
		$data['current_page'] = $paging['current_page'];
		$data['per_page'] = $paging['per_page'];
		$data['total_pages'] = max(1, $total_pages);
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Vendors', 'active' => TRUE)
		);
		$this->render('vendor/purchase_in/vendors/index', $data);
	}

	public function vendors_add()
	{
		$data['title'] = 'Add Vendor - ' . $this->current_vendor['name'];
		$data['states'] = $this->Location_model->getAllStates();
		$data['cities'] = array();
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Vendors', 'url' => base_url('purchase-in/vendors')),
			array('label' => 'Add', 'active' => TRUE)
		);

		$this->form_validation->set_rules('vendor_name', 'Vendor Name', 'required|trim|max_length[200]');
		$this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[150]');

		if ($this->form_validation->run() === FALSE) {
			$state_id = (int)$this->input->post('state_id');
			if ($state_id > 0) {
				$data['cities'] = $this->Location_model->getCitiesByState($state_id);
			}
			$this->render('vendor/purchase_in/vendors/form', $data);
			return;
		}

		$payload = $this->vendorPayload();
		$payload['vendor_id'] = $this->ownerId();
		$id = $this->Purchase_in_model->add_vendor($payload);
		if ($id) {
			$this->piLog('vendor', (int)$id, $payload['vendor_name'], 'create', 'Vendor created');
		}
		$this->session->set_flashdata($id ? 'success' : 'error', $id ? 'Vendor saved successfully.' : 'Failed to save vendor.');
		redirect('purchase-in/vendors');
	}

	public function vendors_edit($id)
	{
		$item = $this->Purchase_in_model->get_vendor($id, $this->ownerId());
		if (!$item) {
			$this->session->set_flashdata('error', 'Vendor not found.');
			redirect('purchase-in/vendors');
			return;
		}

		$data['title'] = 'Edit Vendor - ' . $this->current_vendor['name'];
		$data['item'] = $item;
		$data['states'] = $this->Location_model->getAllStates();
		$data['cities'] = !empty($item['state_id']) ? $this->Location_model->getCitiesByState((int)$item['state_id']) : array();
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Vendors', 'url' => base_url('purchase-in/vendors')),
			array('label' => 'Edit', 'active' => TRUE)
		);

		$this->form_validation->set_rules('vendor_name', 'Vendor Name', 'required|trim|max_length[200]');
		$this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[150]');

		if ($this->form_validation->run() === FALSE) {
			$state_id = (int)$this->input->post('state_id');
			if ($state_id > 0) {
				$data['cities'] = $this->Location_model->getCitiesByState($state_id);
			}
			$this->render('vendor/purchase_in/vendors/form', $data);
			return;
		}

		$payload = $this->vendorPayload();
		$ok = $this->Purchase_in_model->update_vendor((int)$id, $payload, $this->ownerId());
		if ($ok) {
			$this->piLog('vendor', (int)$id, $payload['vendor_name'], 'update', 'Vendor updated');
		}
		$this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Vendor updated successfully.' : 'Failed to update vendor.');
		redirect('purchase-in/vendors');
	}

	public function vendors_delete($id)
	{
		$existing = $this->Purchase_in_model->get_vendor((int)$id, $this->ownerId());
		$ok = $this->Purchase_in_model->delete_vendor((int)$id, $this->ownerId());
		if ($ok) {
			$this->piLog('vendor', (int)$id, $existing ? $existing['vendor_name'] : ('#' . $id), 'delete', 'Vendor deleted');
		}
		$this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Vendor deleted.' : 'Failed to delete vendor.');
		redirect('purchase-in/vendors');
	}

	private function vendorPayload()
	{
		return array(
			'vendor_name' => trim((string)$this->input->post('vendor_name', TRUE)),
			'contact_person_name' => trim((string)$this->input->post('contact_person_name', TRUE)) ?: NULL,
			'contact_person_number' => trim((string)$this->input->post('contact_person_number', TRUE)) ?: NULL,
			'email' => trim((string)$this->input->post('email', TRUE)) ?: NULL,
			'gst_name' => trim((string)$this->input->post('gst_name', TRUE)) ?: NULL,
			'gst_no' => trim((string)$this->input->post('gst_no', TRUE)) ?: NULL,
			'fssai_no' => trim((string)$this->input->post('fssai_no', TRUE)) ?: NULL,
			'address_1' => trim((string)$this->input->post('address_1', TRUE)) ?: NULL,
			'address_2' => trim((string)$this->input->post('address_2', TRUE)) ?: NULL,
			'state_id' => (int)$this->input->post('state_id') ?: NULL,
			'city_id' => (int)$this->input->post('city_id') ?: NULL,
			'pincode' => trim((string)$this->input->post('pincode', TRUE)) ?: NULL,
			'state_code' => trim((string)$this->input->post('state_code', TRUE)) ?: NULL,
			'bank_name' => trim((string)$this->input->post('bank_name', TRUE)) ?: NULL,
			'bank_ifsc' => trim((string)$this->input->post('bank_ifsc', TRUE)) ?: NULL,
			'bank_account_no' => trim((string)$this->input->post('bank_account_no', TRUE)) ?: NULL,
			'bank_branch' => trim((string)$this->input->post('bank_branch', TRUE)) ?: NULL,
			'status' => 1
		);
	}

	/* ===================== Companies ===================== */

	public function companies()
	{
		$filters = array(
			'search' => trim((string)$this->input->get('search', TRUE)),
			'status' => $this->input->get('status')
		);
		if ($filters['status'] === NULL || $filters['status'] === false) {
			$filters['status'] = '';
		}
		$paging = $this->listPaging(20);
		$total = $this->Purchase_in_model->count_companies($this->ownerId(), $filters);
		$total_pages = $paging['per_page'] > 0 ? (int)ceil($total / $paging['per_page']) : 1;
		if ($paging['current_page'] > $total_pages && $total_pages > 0) {
			$paging['current_page'] = $total_pages;
			$paging['offset'] = ($paging['current_page'] - 1) * $paging['per_page'];
		}

		$data['title'] = 'Companies - ' . $this->current_vendor['name'];
		$data['items'] = $this->Purchase_in_model->get_companies($this->ownerId(), FALSE, $filters, $paging['per_page'], $paging['offset']);
		$data['filters'] = $filters;
		$data['total_items'] = $total;
		$data['current_page'] = $paging['current_page'];
		$data['per_page'] = $paging['per_page'];
		$data['total_pages'] = max(1, $total_pages);
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Companies', 'active' => TRUE)
		);
		$this->render('vendor/purchase_in/companies/index', $data);
	}

	public function companies_add()
	{
		$data['title'] = 'Add Company - ' . $this->current_vendor['name'];
		$data['states'] = $this->Location_model->getAllStates();
		$data['cities'] = array();
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Companies', 'url' => base_url('purchase-in/companies')),
			array('label' => 'Add', 'active' => TRUE)
		);

		$this->form_validation->set_rules('company_name', 'Company Name', 'required|trim|max_length[200]');
		$this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[150]');

		if ($this->form_validation->run() === FALSE) {
			$state_id = (int)$this->input->post('state_id');
			if ($state_id > 0) {
				$data['cities'] = $this->Location_model->getCitiesByState($state_id);
			}
			$this->render('vendor/purchase_in/companies/form', $data);
			return;
		}

		$payload = $this->companyPayload();
		$payload['vendor_id'] = $this->ownerId();
		$id = $this->Purchase_in_model->add_company($payload);
		if ($id) {
			$this->piLog('company', (int)$id, $payload['company_name'], 'create', 'Company created');
		}
		$this->session->set_flashdata($id ? 'success' : 'error', $id ? 'Company saved successfully.' : 'Failed to save company.');
		redirect('purchase-in/companies');
	}

	public function companies_edit($id)
	{
		$item = $this->Purchase_in_model->get_company($id, $this->ownerId());
		if (!$item) {
			$this->session->set_flashdata('error', 'Company not found.');
			redirect('purchase-in/companies');
			return;
		}

		$data['title'] = 'Edit Company - ' . $this->current_vendor['name'];
		$data['item'] = $item;
		$data['states'] = $this->Location_model->getAllStates();
		$data['cities'] = !empty($item['state_id']) ? $this->Location_model->getCitiesByState((int)$item['state_id']) : array();
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Companies', 'url' => base_url('purchase-in/companies')),
			array('label' => 'Edit', 'active' => TRUE)
		);

		$this->form_validation->set_rules('company_name', 'Company Name', 'required|trim|max_length[200]');
		$this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[150]');

		if ($this->form_validation->run() === FALSE) {
			$state_id = (int)$this->input->post('state_id');
			if ($state_id > 0) {
				$data['cities'] = $this->Location_model->getCitiesByState($state_id);
			}
			$this->render('vendor/purchase_in/companies/form', $data);
			return;
		}

		$payload = $this->companyPayload();
		$ok = $this->Purchase_in_model->update_company((int)$id, $payload, $this->ownerId());
		if ($ok) {
			$this->piLog('company', (int)$id, $payload['company_name'], 'update', 'Company updated');
		}
		$this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Company updated successfully.' : 'Failed to update company.');
		redirect('purchase-in/companies');
	}

	public function companies_delete($id)
	{
		$existing = $this->Purchase_in_model->get_company((int)$id, $this->ownerId());
		$ok = $this->Purchase_in_model->delete_company((int)$id, $this->ownerId());
		if ($ok) {
			$this->piLog('company', (int)$id, $existing ? $existing['company_name'] : ('#' . $id), 'delete', 'Company deleted');
		}
		$this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Company deleted.' : 'Failed to delete company.');
		redirect('purchase-in/companies');
	}

	private function companyPayload()
	{
		$status = $this->input->post('status');
		return array(
			'company_name' => trim((string)$this->input->post('company_name', TRUE)),
			'contact_person_name' => trim((string)$this->input->post('contact_person_name', TRUE)) ?: NULL,
			'contact_person_number' => trim((string)$this->input->post('contact_person_number', TRUE)) ?: NULL,
			'email' => trim((string)$this->input->post('email', TRUE)) ?: NULL,
			'gst_name' => trim((string)$this->input->post('gst_name', TRUE)) ?: NULL,
			'gst_no' => trim((string)$this->input->post('gst_no', TRUE)) ?: NULL,
			'fssai_no' => trim((string)$this->input->post('fssai_no', TRUE)) ?: NULL,
			'address_1' => trim((string)$this->input->post('address_1', TRUE)) ?: NULL,
			'address_2' => trim((string)$this->input->post('address_2', TRUE)) ?: NULL,
			'address_3' => trim((string)$this->input->post('address_3', TRUE)) ?: NULL,
			'state_id' => (int)$this->input->post('state_id') ?: NULL,
			'city_id' => (int)$this->input->post('city_id') ?: NULL,
			'pincode' => trim((string)$this->input->post('pincode', TRUE)) ?: NULL,
			'state_code' => trim((string)$this->input->post('state_code', TRUE)) ?: NULL,
			'status' => ($status === NULL || $status === '' || (string)$status === '1') ? 1 : 0
		);
	}

	/* ===================== Warehouses ===================== */

	public function warehouses()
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
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Warehouse', 'active' => TRUE)
		);
		$this->render('vendor/purchase_in/warehouses/index', $data);
	}

	public function warehouses_add()
	{
		$data = $this->warehouseFormBaseData();
		$data['title'] = 'Add Warehouse - ' . $this->current_vendor['name'];
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Warehouse', 'url' => base_url('purchase-in/warehouses')),
			array('label' => 'Add', 'active' => TRUE)
		);

		$this->form_validation->set_rules('warehouse_name', 'Name', 'required|trim|max_length[200]');
		if ($this->input->post('is_stall')) {
			$this->form_validation->set_rules('staff_ids[]', 'Staff', 'required');
		} else {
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
			$this->piLog('warehouse', (int)$id, $payload['warehouse_name'], 'create', !empty($payload['is_stall']) ? 'Stall created' : 'Warehouse created', array(
				'company_ids' => $company_ids,
				'is_stall' => !empty($payload['is_stall']) ? 1 : 0,
				'staff_ids' => $staff_ids,
			));
		}
		$this->session->set_flashdata($id ? 'success' : 'error', $id ? 'Saved successfully.' : 'Failed to save.');
		redirect('purchase-in/warehouses');
	}

	public function warehouses_edit($id)
	{
		$item = $this->Purchase_in_model->get_warehouse($id, $this->ownerId());
		if (!$item) {
			$this->session->set_flashdata('error', 'Warehouse not found.');
			redirect('purchase-in/warehouses');
			return;
		}

		$data = $this->warehouseFormBaseData();
		$data['title'] = 'Edit Warehouse - ' . $this->current_vendor['name'];
		$data['item'] = $item;
		$data['selected_schools'] = $this->Purchase_in_model->get_stall_school_ids((int)$id);
		$data['cities'] = !empty($item['state_id']) ? $this->Location_model->getCitiesByState((int)$item['state_id']) : array();
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Warehouse', 'url' => base_url('purchase-in/warehouses')),
			array('label' => 'Edit', 'active' => TRUE)
		);

		$this->form_validation->set_rules('warehouse_name', 'Name', 'required|trim|max_length[200]');
		if ($this->input->post('is_stall')) {
			$this->form_validation->set_rules('staff_ids[]', 'Staff', 'required');
		} else {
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
			$this->piLog('warehouse', (int)$id, $payload['warehouse_name'], 'update', !empty($payload['is_stall']) ? 'Stall updated' : 'Warehouse updated', array(
				'company_ids' => $company_ids,
				'is_stall' => !empty($payload['is_stall']) ? 1 : 0,
				'staff_ids' => $staff_ids,
			));
		}
		$this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Updated successfully.' : 'Failed to update.');
		redirect('purchase-in/warehouses');
	}

	public function warehouses_delete($id)
	{
		$existing = $this->Purchase_in_model->get_warehouse((int)$id, $this->ownerId());
		$ok = $this->Purchase_in_model->delete_warehouse((int)$id, $this->ownerId());
		if ($ok) {
			$this->piLog('warehouse', (int)$id, $existing ? $existing['warehouse_name'] : ('#' . $id), 'delete', 'Warehouse deleted');
		}
		$this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Warehouse deleted.' : 'Failed to delete warehouse.');
		redirect('purchase-in/warehouses');
	}

	/**
	 * Shared dropdown data for warehouse/stall form.
	 *
	 * @return array
	 */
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

	/**
	 * @param mixed $raw
	 * @return array
	 */
	private function sanitizeWarehouseStaffIds($raw)
	{
		$this->load->model('Vendor_staff_model');
		$allowed = array();
		foreach ($this->Vendor_staff_model->get_all(array('status' => 1)) as $staff) {
			$allowed[(int) $staff['id']] = TRUE;
		}

		$out = array();
		foreach ((array) $raw as $id) {
			$id = (int) $id;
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
		$school_id = (int) $this->input->post('school_id');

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
					$resolved_school_id = (int) $school['id'];
					$address_1 = trim((string) (isset($school['address']) ? $school['address'] : '')) ?: NULL;
					$state_id = !empty($school['state_id']) ? (int) $school['state_id'] : NULL;
					$city_id = !empty($school['city_id']) ? (int) $school['city_id'] : NULL;
					$pincode = trim((string) (isset($school['pincode']) ? $school['pincode'] : '')) ?: NULL;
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

	/* ===================== Purchase Orders ===================== */

	public function purchase_orders()
	{
		$filters = array(
			'search' => trim((string)$this->input->get('search', TRUE)),
			'status' => trim((string)$this->input->get('status', TRUE)),
			'company_id' => (int)$this->input->get('company_id'),
			'warehouse_id' => (int)$this->input->get('warehouse_id'),
			'purchase_vendor_id' => (int)$this->input->get('purchase_vendor_id'),
			'date_from' => trim((string)$this->input->get('date_from', TRUE)),
			'date_to' => trim((string)$this->input->get('date_to', TRUE))
		);
		foreach (array('company_id', 'warehouse_id', 'purchase_vendor_id') as $k) {
			if ($filters[$k] <= 0) {
				$filters[$k] = '';
			}
		}
		$paging = $this->listPaging(20);
		$total = $this->Purchase_in_model->count_purchase_orders($this->ownerId(), $filters);
		$total_pages = $paging['per_page'] > 0 ? (int)ceil($total / $paging['per_page']) : 1;
		if ($paging['current_page'] > $total_pages && $total_pages > 0) {
			$paging['current_page'] = $total_pages;
			$paging['offset'] = ($paging['current_page'] - 1) * $paging['per_page'];
		}

		$data['title'] = 'Purchase Orders - ' . $this->current_vendor['name'];
		$data['items'] = $this->Purchase_in_model->get_purchase_orders($this->ownerId(), $filters, $paging['per_page'], $paging['offset']);
		$data['companies'] = $this->Purchase_in_model->get_companies($this->ownerId(), TRUE);
		$data['warehouses'] = $this->Purchase_in_model->get_warehouses($this->ownerId());
		$data['suppliers'] = $this->Purchase_in_model->get_vendors($this->ownerId());
		$data['filters'] = $filters;
		$data['total_items'] = $total;
		$data['current_page'] = $paging['current_page'];
		$data['per_page'] = $paging['per_page'];
		$data['total_pages'] = max(1, $total_pages);
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Purchase Order', 'active' => TRUE)
		);
		$this->render('vendor/purchase_in/orders/index', $data);
	}

	public function purchase_orders_add()
	{
		$data['title'] = 'New Purchase Order - ' . $this->current_vendor['name'];
		$data['companies'] = $this->Purchase_in_model->get_companies($this->ownerId(), TRUE);
		$data['warehouses'] = $this->Purchase_in_model->get_warehouses($this->ownerId());
		$data['suppliers'] = $this->Purchase_in_model->get_vendors($this->ownerId());
		$this->load->model('School_model');
		$data['schools'] = $this->School_model->getSchoolsByVendor($this->ownerId(), array('status' => 'active'));
		$suggested = $this->Purchase_in_model->suggest_po_no($this->ownerId());
		$data['suggested_po'] = $suggested;
		$data['product_filters'] = $this->Purchase_in_model->get_product_filter_options($this->ownerId());
		$data['has_textbook_feature'] = (bool)$this->checkFeatureAccess('textbook');
		$data['has_notebook_feature'] = (bool)$this->checkFeatureAccess('notebooks');
		$data['has_stationery_feature'] = (bool)$this->checkFeatureAccess('stationery');
		$data['has_uniform_feature'] = (bool)(
			$this->checkFeatureAccess('uniforms') || $this->checkFeatureAccess('uniform')
		);
		$data['has_shoe_feature'] = (bool)$this->checkFeatureAccess('shoes');
		$prefill = $this->session->userdata('requirement_po_lines');
		$this->session->unset_userdata('requirement_po_lines');
		$data['prefill_lines'] = is_array($prefill) ? array_values($prefill) : array();
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Purchase Order', 'url' => base_url('purchase-in/orders')),
			array('label' => 'Add', 'active' => TRUE)
		);
		$this->render('vendor/purchase_in/orders/form', $data);
	}

	public function purchase_orders_view($id)
	{
		$item = $this->Purchase_in_model->get_purchase_order((int)$id, $this->ownerId());
		if (!$item) {
			$this->session->set_flashdata('error', 'Purchase order not found.');
			redirect('purchase-in/orders');
			return;
		}
		$data['title'] = 'PO ' . $item['po_no'] . ' - ' . $this->current_vendor['name'];
		$data['item'] = $item;
		$data['company'] = $this->Purchase_in_model->get_company((int)$item['company_id'], $this->ownerId());
		$data['warehouse'] = $this->Purchase_in_model->get_warehouse((int)$item['warehouse_id'], $this->ownerId());
		$data['supplier'] = $this->Purchase_in_model->get_vendor((int)$item['purchase_vendor_id'], $this->ownerId());
		$data['gst_split'] = $this->purchaseGstSplit($item, $data['warehouse'], $data['supplier'], !empty($item['items']) ? $item['items'] : array());
		$data['warehouse_sections'] = $this->poWarehouseSections($item, !empty($item['items']) ? $item['items'] : array());
		$data['activity_logs'] = $this->Purchase_in_model->get_entity_activity_logs($this->ownerId(), 'purchase_order', (int)$item['id']);
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Purchase Order', 'url' => base_url('purchase-in/orders')),
			array('label' => $item['po_no'], 'active' => TRUE)
		);
		$this->render('vendor/purchase_in/orders/view', $data);
	}

	public function purchase_orders_edit($id)
	{
		$po = $this->Purchase_in_model->get_purchase_order((int)$id, $this->ownerId());
		if (!$po) {
			$this->session->set_flashdata('error', 'Purchase order not found.');
			redirect('purchase-in/orders');
			return;
		}
		$data['title'] = 'Edit ' . $po['po_no'] . ' - ' . $this->current_vendor['name'];
		$data['companies'] = $this->Purchase_in_model->get_companies($this->ownerId(), TRUE);
		$data['warehouses'] = $this->Purchase_in_model->get_warehouses($this->ownerId());
		$data['suppliers'] = $this->Purchase_in_model->get_vendors($this->ownerId());
		$this->load->model('School_model');
		$data['schools'] = $this->School_model->getSchoolsByVendor($this->ownerId(), array('status' => 'active'));
		$data['suggested_po'] = array(
			'po_no' => $po['po_no'],
			'fy_label' => $po['fy_label'],
			'po_seq' => $po['po_seq']
		);
		$data['product_filters'] = $this->Purchase_in_model->get_product_filter_options($this->ownerId());
		$data['has_textbook_feature'] = (bool)$this->checkFeatureAccess('textbook');
		$data['has_notebook_feature'] = (bool)$this->checkFeatureAccess('notebooks');
		$data['has_stationery_feature'] = (bool)$this->checkFeatureAccess('stationery');
		$data['has_uniform_feature'] = (bool)(
			$this->checkFeatureAccess('uniforms') || $this->checkFeatureAccess('uniform')
		);
		$data['has_shoe_feature'] = (bool)$this->checkFeatureAccess('shoes');
		$prefill = array();
		foreach ($po['items'] as $line) {
			$qty = (float)$line['qty'];
			$rate = (float)$line['rate'];
			$discount = isset($line['discount']) ? (float)$line['discount'] : 0.0;
			$gross = round($qty * $rate, 2);
			$prefill[] = array(
				'id' => (int)$line['id'],
				'product_id' => !empty($line['product_id']) ? (int)$line['product_id'] : '',
				'product_type' => isset($line['product_type']) ? $line['product_type'] : '',
				'product_name' => $line['product_name'],
				'name' => $line['product_name'],
				'hsn' => isset($line['hsn']) ? $line['hsn'] : '',
				'school_id' => !empty($line['school_id']) ? (int)$line['school_id'] : '',
				'school_name' => !empty($line['school_name']) ? $line['school_name'] : '',
				'warehouse_id' => !empty($line['warehouse_id']) ? (int)$line['warehouse_id'] : '',
				'gst_percent' => isset($line['gst_percent']) ? $line['gst_percent'] : 0,
				'qty' => $qty,
				'rate' => $rate,
				'discount' => $discount,
				'discount_percent' => ($gross > 0 && $discount > 0) ? round(($discount / $gross) * 100, 2) : '',
				'qty_received' => isset($line['qty_received']) ? (float)$line['qty_received'] : 0
			);
		}
		$data['prefill_lines'] = $prefill;
		$data['edit_po'] = $po;
		$data['po_has_receipts'] = $this->Purchase_in_model->count_po_receipts((int)$po['id'], $this->ownerId()) > 0;
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Purchase Order', 'url' => base_url('purchase-in/orders')),
			array('label' => 'Edit ' . $po['po_no'], 'active' => TRUE)
		);
		$this->render('vendor/purchase_in/orders/form', $data);
	}

	public function purchase_orders_delete($id)
	{
		$result = $this->Purchase_in_model->soft_delete_purchase_order((int)$id, $this->ownerId());
		if (empty($result['ok'])) {
			$this->session->set_flashdata('error', isset($result['message']) ? $result['message'] : 'Unable to delete purchase order.');
			redirect(!empty($id) ? 'purchase-in/orders/view/' . (int)$id : 'purchase-in/orders');
			return;
		}
		$po = $result['po'];
		$this->piLog('purchase_order', (int)$po['id'], $po['po_no'], 'delete', 'Purchase order deleted', array(
			'deleted_at' => date('Y-m-d H:i:s'),
			'grand_total' => isset($po['grand_total']) ? $po['grand_total'] : NULL,
			'status_before' => isset($po['status']) ? $po['status'] : NULL,
			'lines' => !empty($po['items']) ? count($po['items']) : 0
		));
		$this->session->set_flashdata('success', 'Purchase order ' . $po['po_no'] . ' deleted.');
		redirect('purchase-in/orders');
	}

	public function purchase_orders_save()
	{
		header('Content-Type: application/json');
		try {
			$this->purchase_orders_save_inner();
		} catch (Throwable $e) {
			log_message('error', 'purchase_orders_save: ' . $e->getMessage());
			echo json_encode(array(
				'status' => 'error',
				'message' => 'Failed to save purchase order. ' . $e->getMessage()
			));
		}
	}

	private function purchase_orders_save_inner()
	{
		$company_id = (int)$this->input->post('company_id');
		$warehouse_id = (int)$this->input->post('warehouse_id');
		$purchase_vendor_id = (int)$this->input->post('purchase_vendor_id');
		$po_date = trim((string)$this->input->post('po_date'));
		$items_raw = $this->input->post('items');
		$edit_po_id = (int)$this->input->post('po_id');
		$edit_po = NULL;
		if ($edit_po_id > 0) {
			$edit_po = $this->Purchase_in_model->get_purchase_order($edit_po_id, $this->ownerId());
			if (!$edit_po) {
				echo json_encode(array('status' => 'error', 'message' => 'Purchase order not found.'));
				return;
			}
		}

		if ($company_id <= 0 || $warehouse_id <= 0 || $purchase_vendor_id <= 0) {
			echo json_encode(array('status' => 'error', 'message' => 'Company, Warehouse and Vendor are required.'));
			return;
		}
		if ($po_date === '') {
			$po_date = date('Y-m-d');
		}

		$company = $this->Purchase_in_model->get_company($company_id, $this->ownerId());
		$warehouse = $this->Purchase_in_model->get_warehouse($warehouse_id, $this->ownerId());
		$supplier = $this->Purchase_in_model->get_vendor($purchase_vendor_id, $this->ownerId());
		if (!$company || !$warehouse || !$supplier) {
			echo json_encode(array('status' => 'error', 'message' => 'Invalid company, warehouse or vendor.'));
			return;
		}

		if (is_string($items_raw)) {
			$decoded = json_decode($items_raw, TRUE);
			$items_raw = is_array($decoded) ? $decoded : array();
		}
		if (!is_array($items_raw) || empty($items_raw)) {
			echo json_encode(array('status' => 'error', 'message' => 'Add at least one product line.'));
			return;
		}

		$without_gst = 0;
		$direct_purchase = 0;
		$same_state = TRUE;
		$warehouse_state = $this->purchasePartyStateId($warehouse);
		$vendor_state = $this->purchasePartyStateId($supplier);
		if ($warehouse_state > 0 && $vendor_state > 0) {
			$same_state = ($warehouse_state === $vendor_state);
		}

		$line_items = array();
		$basic_total = 0.0;
		$taxable_total = 0.0;
		$gst_total = 0.0;

		$company_warehouses = array();
		foreach ($this->Purchase_in_model->get_warehouses_for_company($this->ownerId(), $company_id) as $cw) {
			$company_warehouses[(int)$cw['id']] = (string)$cw['warehouse_name'];
		}

		foreach ($items_raw as $row) {
			$name = isset($row['product_name']) ? trim((string)$row['product_name']) : '';
			if ($name === '') {
				continue;
			}
			$qty = isset($row['qty']) ? (float)$row['qty'] : 0;
			if ($qty > 0 && abs($qty - round($qty)) > 0.0001) {
				echo json_encode(array('status' => 'error', 'message' => 'Quantity must be a whole number.'));
				return;
			}
			$qty = round($qty);
			$rate = isset($row['rate']) ? (float)$row['rate'] : 0;
			$discount = isset($row['discount']) ? (float)$row['discount'] : 0;
			$line_disc_pct = isset($row['discount_percent']) ? (float)$row['discount_percent'] : 0;
			$gst_percent = $without_gst ? 0 : (isset($row['gst_percent']) ? (float)$row['gst_percent'] : 0);
			if ($qty <= 0) {
				continue;
			}
			$gross = round($qty * $rate, 2);
			if ($discount <= 0 && $line_disc_pct > 0) {
				if ($line_disc_pct > 100) {
					$line_disc_pct = 100;
				}
				$discount = round($gross * $line_disc_pct / 100, 2);
			}
			if ($discount > $gross) {
				$discount = $gross;
			}
			$basic = max(0, round($gross - $discount, 2));
			$taxable = $basic;
			$gst_amt = 0.0;
			$line_total = $basic;
			$school_id = isset($row['school_id']) ? (int)$row['school_id'] : 0;
			$school_name = isset($row['school_name']) ? trim((string)$row['school_name']) : '';
			if ($school_id > 0 && $school_name === '') {
				$this->load->model('School_model');
				$sch = $this->School_model->getSchoolById($school_id, $this->ownerId());
				if ($sch && !empty($sch['school_name'])) {
					$school_name = (string)$sch['school_name'];
				}
			}
			if ($school_id <= 0) {
				$school_id = NULL;
				$school_name = $school_name !== '' ? substr($school_name, 0, 255) : NULL;
			} else {
				$school_name = $school_name !== '' ? substr($school_name, 0, 255) : NULL;
			}
			$line_warehouse_id = isset($row['warehouse_id']) ? (int)$row['warehouse_id'] : 0;
			if ($line_warehouse_id === $warehouse_id) {
				$line_warehouse_id = 0;
			}
			if ($line_warehouse_id > 0 && !isset($company_warehouses[$line_warehouse_id])) {
				echo json_encode(array('status' => 'error', 'message' => 'The delivery warehouse for ' . $name . ' is not active or not linked to this company.'));
				return;
			}
			$line_items[] = array(
				'id' => isset($row['po_item_id']) ? (int)$row['po_item_id'] : (isset($row['id']) ? (int)$row['id'] : 0),
				'product_id' => isset($row['product_id']) ? (int)$row['product_id'] : NULL,
				'product_type' => isset($row['product_type']) ? substr((string)$row['product_type'], 0, 50) : NULL,
				'product_name' => substr($name, 0, 500),
				'hsn' => isset($row['hsn']) ? substr((string)$row['hsn'], 0, 50) : NULL,
				'school_id' => $school_id,
				'school_name' => $school_name,
				'warehouse_id' => $line_warehouse_id > 0 ? $line_warehouse_id : NULL,
				'gst_percent' => $gst_percent,
				'qty' => $qty,
				'rate' => $rate,
				'discount' => $discount,
				'basic_amount' => $basic,
				'taxable_amount' => $taxable,
				'gst_amount' => $gst_amt,
				'line_total' => $line_total
			);
		}

		if (empty($line_items)) {
			echo json_encode(array('status' => 'error', 'message' => 'Add at least one valid product line.'));
			return;
		}

		// Same product may repeat only when school differs.
		$seen_product_school = array();
		foreach ($line_items as $li) {
			$pid = !empty($li['product_id']) ? (int)$li['product_id'] : 0;
			if ($pid <= 0) {
				continue;
			}
			$sid = !empty($li['school_id']) ? (int)$li['school_id'] : 0;
			$key = $pid . ':' . $sid;
			if (isset($seen_product_school[$key])) {
				echo json_encode(array(
					'status' => 'error',
					'message' => 'Same product cannot appear twice for the same school. Use a different school on the duplicate line.'
				));
				return;
			}
			$seen_product_school[$key] = TRUE;
		}

		$discount_percent = (float)$this->input->post('discount_percent');
		$discount_amount = (float)$this->input->post('discount_amount');
		$transport_percent = 0;
		$transport_amount = 0;
		$other_charges_amount = (float)$this->input->post('other_charges_amount');
		$other_charges_desc = trim((string)$this->input->post('other_charges_desc', TRUE)) ?: NULL;
		$apply_round_off = (int)$this->input->post('apply_round_off') ? 1 : 0;

		$priced = $this->Purchase_in_model->price_po_lines($line_items, 0);
		$basic_total = $priced['basic_total'];
		if ($discount_percent > 0 && $discount_amount <= 0) {
			$discount_amount = round($basic_total * $discount_percent / 100, 2);
		}
		$priced = $this->Purchase_in_model->price_po_lines($line_items, $discount_amount);
		$line_items = $priced['lines'];
		$basic_total = $priced['basic_total'];
		$taxable_total = $priced['taxable_total'];
		$gst_total = $without_gst ? 0.0 : $priced['gst_total'];
		$discount_amount = $priced['discount_amount'];
		if ($without_gst) {
			foreach ($line_items as &$priced_line) {
				$priced_line['gst_amount'] = 0.0;
				$priced_line['line_total'] = $priced_line['taxable_amount'];
			}
			unset($priced_line);
		}

		$cgst = 0.0;
		$sgst = 0.0;
		$igst = 0.0;
		if (!$without_gst) {
			if ($same_state) {
				$cgst = round($gst_total / 2, 2);
				$sgst = round($gst_total - $cgst, 2);
			} else {
				$igst = round($gst_total, 2);
			}
		}

		$sub_grand = $taxable_total + $gst_total + $transport_amount + $other_charges_amount;
		$round_off = 0.0;
		if ($apply_round_off) {
			$rounded = round($sub_grand);
			$round_off = round($rounded - $sub_grand, 2);
			$sub_grand = $rounded;
		}
		$grand_total = round($sub_grand, 2);

		$suggested = $edit_po
			? array('po_no' => $edit_po['po_no'], 'fy_label' => $edit_po['fy_label'], 'po_seq' => $edit_po['po_seq'])
			: $this->Purchase_in_model->suggest_po_no($this->ownerId(), $po_date);
		$expected_date = trim((string)$this->input->post('expected_date'));
		$notes = trim((string)$this->input->post('notes', TRUE));
		$header = array(
			'vendor_id' => $this->ownerId(),
			'po_no' => $suggested['po_no'],
			'fy_label' => $suggested['fy_label'],
			'po_seq' => $suggested['po_seq'],
			'company_id' => $company_id,
			'warehouse_id' => $warehouse_id,
			'purchase_vendor_id' => $purchase_vendor_id,
			'po_date' => $po_date,
			'expected_date' => $expected_date !== '' ? $expected_date : NULL,
			'without_gst' => $without_gst,
			'direct_purchase' => $direct_purchase,
			'notes' => $notes !== '' ? $notes : NULL,
			'discount_percent' => $discount_percent,
			'discount_amount' => $discount_amount,
			'transport_percent' => $transport_percent,
			'transport_amount' => $transport_amount,
			'other_charges_desc' => $other_charges_desc,
			'other_charges_amount' => $other_charges_amount,
			'round_off' => $round_off,
			'apply_round_off' => $apply_round_off,
			'basic_amount' => round($basic_total, 2),
			'taxable_amount' => round($taxable_total, 2),
			'cgst_amount' => $cgst,
			'sgst_amount' => $sgst,
			'igst_amount' => $igst,
			'grand_total' => $grand_total,
			'status' => 'pending'
		);

		if ($edit_po) {
			$receipt_count = $this->Purchase_in_model->count_po_receipts($edit_po_id, $this->ownerId());
			if ($receipt_count > 0 && (
				(int)$edit_po['company_id'] !== $company_id
				|| (int)$edit_po['warehouse_id'] !== $warehouse_id
				|| (int)$edit_po['purchase_vendor_id'] !== $purchase_vendor_id
			)) {
				echo json_encode(array('status' => 'error', 'message' => 'Company, warehouse and vendor stay locked after a delivery is received.'));
				return;
			}
			$received_map = array();
			$existing_by_id = array();
			foreach ($edit_po['items'] as $old_line) {
				$existing_by_id[(int)$old_line['id']] = $old_line;
				$received_map[(int)$old_line['id']] = isset($old_line['qty_received']) ? (float)$old_line['qty_received'] : 0.0;
			}
			$posted_ids = array();
			foreach ($line_items as $li) {
				$lid = !empty($li['id']) ? (int)$li['id'] : 0;
				if ($lid > 0) {
					$posted_ids[$lid] = TRUE;
					$recv = isset($received_map[$lid]) ? (float)$received_map[$lid] : 0.0;
					if ((float)$li['qty'] + 0.0001 < $recv) {
						echo json_encode(array('status' => 'error', 'message' => 'Quantity cannot be below received qty for ' . $li['product_name'] . '.'));
						return;
					}
					if ($recv > 0 && isset($existing_by_id[$lid])
						&& $this->Purchase_in_model->po_line_warehouse_id($existing_by_id[$lid], $edit_po) !== $this->Purchase_in_model->po_line_warehouse_id($li, $header)) {
						echo json_encode(array('status' => 'error', 'message' => 'Delivery warehouse cannot change for ' . $li['product_name'] . ' because stock was already received there.'));
						return;
					}
				}
			}
			foreach ($received_map as $lid => $recv) {
				if ($recv > 0 && empty($posted_ids[$lid])) {
					$name = isset($existing_by_id[$lid]['product_name']) ? $existing_by_id[$lid]['product_name'] : 'a received line';
					echo json_encode(array('status' => 'error', 'message' => 'Cannot remove ' . $name . ' because quantity has already been received.'));
					return;
				}
			}
			unset($header['status']);
			$header['updated_at'] = date('Y-m-d H:i:s');
			$header['notes'] = $notes !== '' ? $notes : '';
			$header['remarks'] = $header['notes'];
			$header['merge_note'] = !empty($edit_po['merge_note']) ? $edit_po['merge_note'] : '';
			$saved = $this->Purchase_in_model->update_purchase_order($edit_po_id, $this->ownerId(), $header, $line_items);
			if (!$saved) {
				echo json_encode(array('status' => 'error', 'message' => 'Failed to update purchase order.'));
				return;
			}
			$po_id = $edit_po_id;
			$header['po_no'] = $edit_po['po_no'];
		} else {
		$po_id = $this->Purchase_in_model->create_purchase_order($header, $line_items);
		if (!$po_id) {
			$db_err = method_exists($this->db, 'error') ? $this->db->error() : array();
			$hint = (!empty($db_err['message'])) ? (' ' . $db_err['message']) : '';
			echo json_encode(array('status' => 'error', 'message' => 'Failed to save purchase order.' . $hint));
			return;
		}
		}

		$pdf_path = FALSE;
		try {
			$pdf_path = $this->generate_po_invoice_pdf((int)$po_id, $edit_po ? TRUE : FALSE);
			if ($pdf_path) {
				$this->db->where('id', (int)$po_id)->update('erp_purchase_orders', array('invoice_pdf_path' => $pdf_path));
			}
		} catch (Throwable $e) {
			log_message('error', 'PO PDF after save #' . $po_id . ': ' . $e->getMessage());
			$pdf_path = FALSE;
		}

		if ($edit_po) {
			$po_after = $this->Purchase_in_model->get_purchase_order((int)$po_id, $this->ownerId());
			$this->piLog('purchase_order', (int)$po_id, $header['po_no'], 'update', 'Purchase order edited', $this->purchaseOrderChangeLog($edit_po, $po_after ? $po_after : $header, $company, $warehouse, $supplier));
		} else {
		$this->piLog('purchase_order', (int)$po_id, $header['po_no'], 'create', 'Purchase order created', array(
			'company' => $company['company_name'],
			'warehouse' => $warehouse['warehouse_name'],
			'vendor' => $supplier['vendor_name'],
			'grand_total' => $grand_total,
			'lines' => count($line_items),
			'invoice_pdf' => $pdf_path ? $pdf_path : NULL
		));
		}

		echo json_encode(array(
			'status' => 'success',
			'message' => $edit_po ? 'Purchase order updated.' : 'Purchase order saved.',
			'po_id' => $po_id,
			'po_no' => $header['po_no'],
			'invoice_pdf' => $pdf_path ? base_url($pdf_path) : NULL,
			'redirect' => base_url('purchase-in/orders/view/' . $po_id)
		));
	}

	/**
	 * Download / regenerate Purchase Order invoice PDF.
	 */
	public function purchase_orders_pdf($po_id = 0)
	{
		$po_id = (int)$po_id;
		$path = $this->generate_po_invoice_pdf($po_id, TRUE);
		if (!$path) {
			show_error('Unable to generate purchase order invoice.', 500);
			return;
		}
		$abs = FCPATH . ltrim($path, '/');
		if (!is_file($abs)) {
			show_error('Invoice file missing.', 404);
			return;
		}
		$po = $this->Purchase_in_model->get_purchase_order($po_id, $this->ownerId());
		$filename = 'PO_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', (string)($po['po_no'] ?? $po_id)) . '.pdf';
		header('Content-Type: application/pdf');
		header('Content-Disposition: inline; filename="' . $filename . '"');
		header('Content-Length: ' . filesize($abs));
		readfile($abs);
		exit;
	}

	/**
	 * Build Dompdf PO invoice and optionally stream-ready file on disk.
	 *
	 * @param int  $po_id
	 * @param bool $force_regen
	 * @return string|false Relative path under FCPATH
	 */
	private function generate_po_invoice_pdf($po_id, $force_regen = FALSE)
	{
		$po_id = (int)$po_id;
		if ($po_id <= 0) {
			return FALSE;
		}
		$po = $this->Purchase_in_model->get_purchase_order($po_id, $this->ownerId());
		if (!$po) {
			return FALSE;
		}

		$dir = FCPATH . 'uploads/purchase_orders/';
		if (!is_dir($dir)) {
			@mkdir($dir, 0755, TRUE);
		}
		$safe_no = preg_replace('/[^A-Za-z0-9_\-]/', '_', (string)$po['po_no']);
		$rel = 'uploads/purchase_orders/' . $safe_no . '.pdf';
		$abs = FCPATH . $rel;

		if (!$force_regen && is_file($abs) && !empty($po['invoice_pdf_path'])) {
			return $po['invoice_pdf_path'];
		}

		$company = $this->Purchase_in_model->get_company((int)$po['company_id'], $this->ownerId());
		$warehouse = $this->Purchase_in_model->get_warehouse((int)$po['warehouse_id'], $this->ownerId());
		$supplier = $this->Purchase_in_model->get_vendor((int)$po['purchase_vendor_id'], $this->ownerId());
		$items = !empty($po['items']) ? $po['items'] : $this->Purchase_in_model->get_purchase_order_items($po_id);

		$company = $this->enrichPartyLocationNames($company);
		$warehouse = $this->enrichPartyLocationNames($warehouse);
		$supplier = $this->enrichPartyLocationNames($supplier);
		$gst_split = $this->purchaseGstSplit($po, $warehouse, $supplier, $items ? $items : array());

		$copies = array();
		$sections = $this->poWarehouseSections($po, $items ? $items : array());
		if (count($sections) > 1) {
			foreach ($sections as $section) {
				$section['gst_split'] = $this->purchaseGstSplit($po, $section['warehouse'], $supplier, $section['items']);
				$copies[] = $section;
			}
		}

		$this->load->model('Vendor_site_settings_model');
		$site = $this->Vendor_site_settings_model->get_settings($this->ownerId());
		if (!$site) {
			$site = array();
		}

		$signature_src = '';
		if (!empty($site['po_signature_path'])) {
			$sig_rel = ltrim((string)$site['po_signature_path'], '/');
			$sig_abs = FCPATH . $sig_rel;
			if (is_file($sig_abs)) {
				$bin = @file_get_contents($sig_abs);
				$info = @getimagesize($sig_abs);
				$mime = ($info && !empty($info['mime'])) ? $info['mime'] : 'image/png';
				if ($bin !== false) {
					$signature_src = 'data:' . $mime . ';base64,' . base64_encode($bin);
				}
			}
		}

		$this->load->helper('common');
		$html = $this->load->view('vendor/purchase_in/orders/po_invoice_pdf', array(
			'po' => $po,
			'company' => $company ? $company : array(),
			'warehouse' => $warehouse ? $warehouse : array(),
			'supplier' => $supplier ? $supplier : array(),
			'items' => $items ? $items : array(),
			'site' => $site,
			'signature_src' => $signature_src,
			'gst_split' => $gst_split,
			'copies' => $copies,
			'profile' => $this->purchaseProfileHeader()
		), TRUE);

		try {
			$this->load->library('pdf');
			// Dompdf renders only once per instance; a receive split writes several PDFs in one request.
			$pdf = new Pdf();
			$pdf->set_paper('A4', 'portrait');
			if (method_exists($pdf, 'set_option')) {
				$pdf->set_option('isHtml5ParserEnabled', TRUE);
				$pdf->set_option('isRemoteEnabled', TRUE);
			}
			$pdf->load_html($html);
			$pdf->render();
			$output = $pdf->output();
			if ($output === '' || $output === NULL) {
				return FALSE;
			}
			if (@file_put_contents($abs, $output) === FALSE) {
				return FALSE;
			}
			$this->db->where('id', $po_id)->update('erp_purchase_orders', array('invoice_pdf_path' => $rel));
			return $rel;
		} catch (Exception $e) {
			log_message('error', 'PO invoice PDF failed: ' . $e->getMessage());
			return FALSE;
		}
	}

	public function party_details()
	{
		header('Content-Type: application/json');
		$type = trim((string)$this->input->get('type'));
		$id = (int)$this->input->get('id');
		$row = NULL;
		if ($type === 'company') {
			$row = $this->Purchase_in_model->get_company($id, $this->ownerId());
		} elseif ($type === 'warehouse') {
			$row = $this->Purchase_in_model->get_warehouse($id, $this->ownerId());
		} elseif ($type === 'vendor') {
			$row = $this->Purchase_in_model->get_vendor($id, $this->ownerId());
		}
		if (!$row) {
			echo json_encode(array('status' => 'error', 'message' => 'Not found'));
			return;
		}

		$state_name = '';
		$city_name = '';
		$state_id = $this->purchasePartyStateId($row);
		if ($state_id > 0) {
			$st = $this->Location_model->getStateById($state_id);
			$state_name = $st && isset($st['name']) ? $st['name'] : '';
		}
		if (!empty($row['city_id']) && method_exists($this->Location_model, 'getCityById')) {
			$ct = $this->Location_model->getCityById((int)$row['city_id']);
			$city_name = $ct && isset($ct['name']) ? $ct['name'] : '';
		}

		$address_parts = array();
		foreach (array('address_1', 'address_2', 'address_3') as $ak) {
			if (!empty($row[$ak])) {
				$address_parts[] = $row[$ak];
			}
		}
		if ($city_name !== '') {
			$address_parts[] = $city_name;
		}
		if ($state_name !== '') {
			$address_parts[] = $state_name;
		}
		if (!empty($row['pincode'])) {
			$address_parts[] = $row['pincode'];
		}

		$name = '';
		if ($type === 'company') {
			$name = $row['company_name'];
		} elseif ($type === 'warehouse') {
			$name = $row['warehouse_name'];
		} else {
			$name = $row['vendor_name'];
		}

		echo json_encode(array(
			'status' => 'success',
			'data' => array(
				'name' => $name,
				'gst' => isset($row['gst_no']) ? $row['gst_no'] : '',
				'fssai' => isset($row['fssai_no']) ? $row['fssai_no'] : '',
				'contact' => isset($row['contact_person_name']) ? $row['contact_person_name'] : '',
				'phone' => isset($row['contact_person_number']) ? $row['contact_person_number'] : '',
				'address' => implode(', ', $address_parts),
				'state_id' => $state_id
			)
		));
	}

	public function warehouses_by_company()
	{
		header('Content-Type: application/json');
		$company_id = (int)$this->input->get('company_id');
		$rows = $company_id > 0
			? $this->Purchase_in_model->get_warehouses_for_company($this->ownerId(), $company_id)
			: array();
		echo json_encode(array('status' => 'success', 'warehouses' => $rows));
	}

	public function product_search()
	{
		header('Content-Type: application/json');
		$q = trim((string)$this->input->get('q'));
		$type = trim((string)$this->input->get('type'));
		$limit = (int)$this->input->get('limit');
		if ($limit <= 0) {
			$limit = 60;
		}
		$filters = array(
			'publisher_id' => (int)$this->input->get('publisher_id'),
			'board_id' => (int)$this->input->get('board_id'),
			'grade_age_type' => trim((string)$this->input->get('grade_age_type')),
			'grade_id' => (int)$this->input->get('grade_id'),
			'age_id' => (int)$this->input->get('age_id'),
			'category_id' => (int)$this->input->get('category_id'),
			'brand_id' => (int)$this->input->get('brand_id'),
			'colour_id' => (int)$this->input->get('colour_id'),
			'notebook_brand_id' => (int)$this->input->get('notebook_brand_id'),
			'school_id' => (int)$this->input->get('school_id'),
			'uniform_type_id' => (int)$this->input->get('uniform_type_id')
		);
		$rows = $this->Purchase_in_model->search_products($this->ownerId(), $q, $limit, $type, $filters);
		echo json_encode(array(
			'status' => 'success',
			'products' => $rows,
			'count' => count($rows),
			'q' => $q,
			'type' => $type
		));
	}

	public function product_history()
	{
		header('Content-Type: application/json');
		$product_id = (int)$this->input->get('product_id');
		$rows = $product_id > 0
			? $this->Purchase_in_model->get_product_purchase_history($this->ownerId(), $product_id, 30)
			: array();
		$last_rate = !empty($rows) ? (float)$rows[0]['rate'] : 0;
		echo json_encode(array(
			'status' => 'success',
			'last_purchase' => $last_rate,
			'history' => $rows
		));
	}

	public function activity_logs()
	{
		$filters = array(
			'search' => trim((string)$this->input->get('search', TRUE)),
			'entity_type' => trim((string)$this->input->get('entity_type', TRUE)),
			'action' => trim((string)$this->input->get('action', TRUE)),
			'date_from' => trim((string)$this->input->get('date_from', TRUE)),
			'date_to' => trim((string)$this->input->get('date_to', TRUE))
		);
		$paging = $this->listPaging(20);
		$total = $this->Purchase_in_model->count_activity_logs($this->ownerId(), $filters);
		$total_pages = $paging['per_page'] > 0 ? (int)ceil($total / $paging['per_page']) : 1;
		if ($paging['current_page'] > $total_pages && $total_pages > 0) {
			$paging['current_page'] = $total_pages;
			$paging['offset'] = ($paging['current_page'] - 1) * $paging['per_page'];
		}

		$data['title'] = 'Purchase In Logs - ' . $this->current_vendor['name'];
		$data['items'] = $this->Purchase_in_model->get_activity_logs($this->ownerId(), $paging['per_page'], $filters, $paging['offset']);
		$data['entity_types'] = $this->Purchase_in_model->get_activity_log_entity_types($this->ownerId());
		$data['filters'] = $filters;
		$data['total_items'] = $total;
		$data['current_page'] = $paging['current_page'];
		$data['per_page'] = $paging['per_page'];
		$data['total_pages'] = max(1, $total_pages);
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Activity Logs', 'active' => TRUE)
		);
		$this->render('vendor/purchase_in/logs/index', $data);
	}

	/* ===================== Purchase Receipts ===================== */

	public function purchase_receipts()
	{
		$filters = array(
			'search' => trim((string)$this->input->get('search', TRUE)),
			'company_id' => (int)$this->input->get('company_id'),
			'warehouse_id' => (int)$this->input->get('warehouse_id'),
			'purchase_vendor_id' => (int)$this->input->get('purchase_vendor_id'),
			'date_from' => trim((string)$this->input->get('date_from', TRUE)),
			'date_to' => trim((string)$this->input->get('date_to', TRUE))
		);
		foreach (array('company_id', 'warehouse_id', 'purchase_vendor_id') as $k) {
			if ($filters[$k] <= 0) {
				$filters[$k] = '';
			}
		}
		$paging = $this->listPaging(20);
		$total = $this->Purchase_in_model->count_purchase_receipts($this->ownerId(), $filters);
		$total_pages = $paging['per_page'] > 0 ? (int)ceil($total / $paging['per_page']) : 1;
		if ($paging['current_page'] > $total_pages && $total_pages > 0) {
			$paging['current_page'] = $total_pages;
			$paging['offset'] = ($paging['current_page'] - 1) * $paging['per_page'];
		}

		$data['title'] = 'Purchase Receipts - ' . $this->current_vendor['name'];
		$data['items'] = $this->Purchase_in_model->get_purchase_receipts($this->ownerId(), $filters, $paging['per_page'], $paging['offset']);
		$data['companies'] = $this->Purchase_in_model->get_companies($this->ownerId(), TRUE);
		$data['warehouses'] = $this->Purchase_in_model->get_warehouses($this->ownerId());
		$data['suppliers'] = $this->Purchase_in_model->get_vendors($this->ownerId());
		$data['filters'] = $filters;
		$data['total_items'] = $total;
		$data['current_page'] = $paging['current_page'];
		$data['per_page'] = $paging['per_page'];
		$data['total_pages'] = max(1, $total_pages);
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Purchase Receipt', 'active' => TRUE)
		);
		$this->render('vendor/purchase_in/receipts/index', $data);
	}

	public function purchase_receipts_view($id)
	{
		$item = $this->Purchase_in_model->get_purchase_receipt((int)$id, $this->ownerId());
		if (!$item) {
			$this->session->set_flashdata('error', 'Purchase receipt not found.');
			redirect('purchase-in/receipts');
			return;
		}
		$data['title'] = 'PR ' . $item['pr_no'] . ' - ' . $this->current_vendor['name'];
		$data['item'] = $item;
		$data['company'] = $this->Purchase_in_model->get_company((int)$item['company_id'], $this->ownerId());
		$data['warehouse'] = $this->Purchase_in_model->get_warehouse((int)$item['warehouse_id'], $this->ownerId());
		$data['supplier'] = $this->Purchase_in_model->get_vendor((int)$item['purchase_vendor_id'], $this->ownerId());
		$gst_items = array();
		foreach (!empty($item['items']) ? $item['items'] : array() as $line) {
			$ordered = isset($line['po_qty']) ? (float)$line['po_qty'] : (float)$line['ordered_qty'];
			$recv = (float)$line['receive_qty'];
			$ratio = ($ordered > 0) ? ($recv / $ordered) : 0.0;
			$full = ($ordered > 0 && $recv + 0.0001 >= $ordered);
			$po_gst = isset($line['po_gst_amount']) ? (float)$line['po_gst_amount'] : 0.0;
			$gst_items[] = array('gst_amount' => $full ? $po_gst : round($po_gst * $ratio, 2));
		}
		$data['gst_split'] = $this->purchaseGstSplit($item, $data['warehouse'], $data['supplier'], $gst_items);
		$data['activity_logs'] = $this->Purchase_in_model->get_entity_activity_logs($this->ownerId(), 'purchase_receipt', (int)$item['id']);
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Purchase Receipt', 'url' => base_url('purchase-in/receipts')),
			array('label' => $item['pr_no'], 'active' => TRUE)
		);
		$this->render('vendor/purchase_in/receipts/view', $data);
	}

	public function purchase_receipts_edit($id)
	{
		$item = $this->Purchase_in_model->get_purchase_receipt((int)$id, $this->ownerId());
		if (!$item) {
			$this->session->set_flashdata('error', 'Purchase receipt not found.');
			redirect('purchase-in/receipts');
			return;
		}
		$po = $this->Purchase_in_model->get_purchase_order((int)$item['po_id'], $this->ownerId());
		if (!$po) {
			$this->session->set_flashdata('error', 'Linked purchase order not found.');
			redirect('purchase-in/receipts');
			return;
		}
		$po_items = array();
		foreach ($po['items'] as $line) {
			$po_items[(int)$line['id']] = $line;
		}
		$edit_lines = array();
		foreach ($item['items'] as $line) {
			$po_item_id = (int)$line['po_item_id'];
			$po_line = isset($po_items[$po_item_id]) ? $po_items[$po_item_id] : array();
			$ordered = !empty($po_line) ? (float)$po_line['qty'] : (float)$line['ordered_qty'];
			$received_all = !empty($po_line) && isset($po_line['qty_received']) ? (float)$po_line['qty_received'] : (float)$line['receive_qty'];
			$this_qty = (float)$line['receive_qty'];
			$max_qty = max(0, $ordered - ($received_all - $this_qty));
			$rate = (float)$line['rate'];
			$discount = isset($po_line['discount']) ? (float)$po_line['discount'] : 0.0;
			$gross = round($ordered * $rate, 2);
			$edit_lines[] = array(
				'po_item_id' => $po_item_id,
				'product_name' => $line['product_name'],
				'school_name' => !empty($line['school_name']) ? $line['school_name'] : '',
				'ordered_qty' => $ordered,
				'max_qty' => $max_qty,
				'receive_qty' => $this_qty,
				'rate' => $rate,
				'discount_percent' => ($gross > 0 && $discount > 0) ? round(($discount / $gross) * 100, 2) : 0
			);
		}
		$data['title'] = 'Edit ' . $item['pr_no'] . ' - ' . $this->current_vendor['name'];
		$data['item'] = $item;
		$data['po'] = $po;
		$data['edit_lines'] = $edit_lines;
		$data['company'] = $this->Purchase_in_model->get_company((int)$item['company_id'], $this->ownerId());
		$data['warehouse'] = $this->Purchase_in_model->get_warehouse((int)$item['warehouse_id'], $this->ownerId());
		$data['supplier'] = $this->Purchase_in_model->get_vendor((int)$item['purchase_vendor_id'], $this->ownerId());
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Purchase Receipt', 'url' => base_url('purchase-in/receipts')),
			array('label' => 'Edit ' . $item['pr_no'], 'active' => TRUE)
		);
		$this->render('vendor/purchase_in/receipts/form', $data);
	}

	public function purchase_receipts_save()
	{
		header('Content-Type: application/json');
		$receipt_id = (int)$this->input->post('receipt_id');
		$before = $this->Purchase_in_model->get_purchase_receipt($receipt_id, $this->ownerId());
		if (!$before) {
			echo json_encode(array('status' => 'error', 'message' => 'Purchase receipt not found.'));
			return;
		}
		$po = $this->Purchase_in_model->get_purchase_order((int)$before['po_id'], $this->ownerId());
		if (!$po) {
			echo json_encode(array('status' => 'error', 'message' => 'Linked purchase order not found.'));
			return;
		}
		$invoice_no = trim((string)$this->input->post('invoice_no', TRUE));
		$received_date = trim((string)$this->input->post('received_date'));
		if ($invoice_no === '') {
			echo json_encode(array('status' => 'error', 'message' => 'Invoice No is required.'));
			return;
		}
		if ($received_date === '') {
			$received_date = $before['received_date'];
		}
		if ($received_date !== (string)$before['received_date'] && $received_date < date('Y-m-d')) {
			echo json_encode(array('status' => 'error', 'message' => 'Past received dates are not allowed.'));
			return;
		}
		$items_raw = $this->input->post('items');
		if (is_string($items_raw)) {
			$decoded = json_decode($items_raw, TRUE);
			$items_raw = is_array($decoded) ? $decoded : array();
		}
		if (!is_array($items_raw) || empty($items_raw)) {
			echo json_encode(array('status' => 'error', 'message' => 'Enter receive qty for at least one line.'));
			return;
		}

		$po_items = array();
		foreach ($po['items'] as $line) {
			$po_items[(int)$line['id']] = $line;
		}
		$old_by_item = array();
		foreach ($before['items'] as $line) {
			$old_by_item[(int)$line['po_item_id']] = $line;
		}

		$overrides = array();
		foreach ($items_raw as $row) {
			$po_item_id = isset($row['po_item_id']) ? (int)$row['po_item_id'] : 0;
			$recv = isset($row['receive_qty']) ? (float)$row['receive_qty'] : 0;
			if ($po_item_id <= 0 || !isset($po_items[$po_item_id]) || !isset($old_by_item[$po_item_id])) {
				echo json_encode(array('status' => 'error', 'message' => 'Invalid receipt line.'));
				return;
			}
			if (abs($recv - round($recv)) > 0.0001) {
				echo json_encode(array('status' => 'error', 'message' => 'Receive quantity must be a whole number.'));
				return;
			}
			$recv = round($recv);
			$po_line = $po_items[$po_item_id];
			$already = isset($po_line['qty_received']) ? (float)$po_line['qty_received'] : 0.0;
			$old_qty = (float)$old_by_item[$po_item_id]['receive_qty'];
			$max_qty = max(0, (float)$po_line['qty'] - ($already - $old_qty));
			if ($recv > $max_qty + 0.0001) {
				echo json_encode(array('status' => 'error', 'message' => 'Receive qty cannot exceed remaining qty for ' . $po_line['product_name']));
				return;
			}
			if ($recv <= 0) {
				continue;
			}
			$rate = array_key_exists('rate', $row) ? max(0, (float)$row['rate']) : (float)$po_line['rate'];
			$overrides[$po_item_id] = array(
				'rate' => $rate,
				'receive_qty' => $recv,
				'discount_percent' => array_key_exists('discount_percent', $row) ? (float)$row['discount_percent'] : 0
			);
		}
		if (empty($overrides)) {
			echo json_encode(array('status' => 'error', 'message' => 'Keep at least one received line, or delete the receipt.'));
			return;
		}

		$priced = $this->Purchase_in_model->price_receive_delivery($po, $overrides);
		$receipt_items = array();
		$new_stock = array();
		foreach ($overrides as $po_item_id => $override) {
			$line = $po_items[$po_item_id];
			$priced_line = isset($priced['lines'][$po_item_id]) ? $priced['lines'][$po_item_id] : NULL;
			if (!$priced_line) {
				echo json_encode(array('status' => 'error', 'message' => 'Invalid PO line.'));
				return;
			}
			$receipt_items[] = array(
				'po_item_id' => $po_item_id,
				'product_id' => !empty($line['product_id']) ? (int)$line['product_id'] : NULL,
				'product_type' => isset($line['product_type']) ? $line['product_type'] : NULL,
				'product_name' => $line['product_name'],
				'ordered_qty' => (float)$line['qty'],
				'receive_qty' => (float)$override['receive_qty'],
				'rate' => (float)$priced_line['rate']
			);
			$pid = !empty($line['product_id']) ? (int)$line['product_id'] : 0;
			if ($pid > 0) {
				if (!isset($new_stock[$pid])) {
					$new_stock[$pid] = array('qty' => 0.0, 'name' => $line['product_name']);
				}
				$new_stock[$pid]['qty'] += (float)$override['receive_qty'];
			}
		}

		$old_stock = array();
		foreach ($before['items'] as $line) {
			$pid = !empty($line['product_id']) ? (int)$line['product_id'] : 0;
			if ($pid <= 0) {
				continue;
			}
			if (!isset($old_stock[$pid])) {
				$old_stock[$pid] = array('qty' => 0.0, 'name' => $line['product_name']);
			}
			$old_stock[$pid]['qty'] += (float)$line['receive_qty'];
		}
		$product_ids = array_unique(array_merge(array_keys($old_stock), array_keys($new_stock)));
		$stock_plan = array();
		foreach ($product_ids as $pid) {
			$old_qty = isset($old_stock[$pid]) ? (float)$old_stock[$pid]['qty'] : 0.0;
			$new_qty = isset($new_stock[$pid]) ? (float)$new_stock[$pid]['qty'] : 0.0;
			$delta = round($new_qty - $old_qty, 3);
			if (abs($delta) < 0.0001) {
				continue;
			}
			$name = isset($new_stock[$pid]['name']) ? $new_stock[$pid]['name'] : $old_stock[$pid]['name'];
			if ($delta < 0) {
				$available = $this->Purchase_in_model->stock_qty_at_receipt_location($pid, $before, $this->ownerId());
				if ($available + 0.0001 < abs($delta)) {
					echo json_encode(array('status' => 'error', 'message' => 'Stock for ' . $name . ' is ' . $available . ', less than the quantity to reverse.'));
					return;
				}
			}
			$stock_plan[] = array('product_id' => $pid, 'name' => $name, 'delta' => $delta, 'from' => $old_qty, 'to' => $new_qty);
		}

		$transport_percent = (float)$this->input->post('transport_percent');
		$transport_amount = (float)$this->input->post('transport_amount');
		$items_total = (float)$priced['items_total'];
		$transport_effect = round($transport_amount + ($transport_amount * $transport_percent / 100), 2);
		$grand_total = round($items_total + $transport_effect, 2);
		$notes = trim((string)$this->input->post('notes', TRUE));

		$po_before_amounts = $po;
		$location_id = $this->Purchase_in_model->resolve_receipt_stock_location_id($before, $this->ownerId());
		$this->db->trans_begin();
		if (!empty($priced['po_updates'])) {
			$this->Purchase_in_model->update_purchase_order_item_amounts((int)$po['id'], $priced['po_updates'], $this->ownerId());
		}
		$stock_log = array();
		foreach ($stock_plan as $plan) {
			$moved = $this->Purchase_in_model->adjust_stock_qty(
				$plan['product_id'],
				$plan['delta'],
				$this->ownerId(),
				$plan['delta'] < 0 ? 'purchase_receipt_reverse' : 'purchase_receipt',
				'PREDIT:' . $before['pr_no'] . ':' . $plan['product_id'] . ':' . str_replace('.', '', uniqid('', TRUE)),
				'Purchase receipt edited ' . $before['pr_no'],
				$location_id
			);
			if (empty($moved['ok'])) {
				$this->db->trans_rollback();
				echo json_encode(array('status' => 'error', 'message' => isset($moved['message']) ? $moved['message'] : 'Stock update failed.'));
				return;
			}
			$stock_log[] = array(
				'product' => $plan['name'],
				'qty' => $plan['delta'],
				'stock_before' => $moved['before'],
				'stock_after' => $moved['after']
			);
		}
		$header = array(
			'invoice_no' => $invoice_no,
			'received_date' => $received_date,
			'transport_percent' => $transport_percent,
			'transport_amount' => $transport_amount,
			'items_total' => round($items_total, 2),
			'grand_total' => $grand_total,
			'notes' => $notes !== '' ? $notes : NULL,
			'updated_at' => date('Y-m-d H:i:s')
		);
		$this->db->where('id', $receipt_id)->where('vendor_id', $this->ownerId())->update('erp_purchase_receipts', $header);
		$this->Purchase_in_model->replace_purchase_receipt_items($receipt_id, $receipt_items);
		$this->Purchase_in_model->refresh_po_receive_status((int)$po['id'], $this->ownerId());
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			echo json_encode(array('status' => 'error', 'message' => 'Failed to update purchase receipt.'));
			return;
		}
		$this->db->trans_commit();

		$pdf_path = $this->generate_pr_invoice_pdf($receipt_id, TRUE);
		if ($pdf_path) {
			$this->db->where('id', $receipt_id)->update('erp_purchase_receipts', array('invoice_pdf_path' => $pdf_path));
		}

		$after = $this->Purchase_in_model->get_purchase_receipt($receipt_id, $this->ownerId());
		$po_after = $this->Purchase_in_model->get_purchase_order((int)$po['id'], $this->ownerId());
		$this->piLog('purchase_receipt', $receipt_id, $before['pr_no'], 'update', 'Purchase receipt edited', $this->purchaseReceiptChangeLog($before, $after ? $after : $header, $stock_log, $po_before_amounts, $po_after));
		if ($po_after && abs((float)$po_before_amounts['grand_total'] - (float)$po_after['grand_total']) >= 0.005) {
			$this->piLog('purchase_order', (int)$po['id'], $po['po_no'], 'update', 'Purchase order amounts updated from receipt ' . $before['pr_no'], $this->purchaseOrderChangeLog($po_before_amounts, $po_after, array(), array(), array()));
		}

		echo json_encode(array(
			'status' => 'success',
			'message' => 'Purchase receipt updated.',
			'redirect' => base_url('purchase-in/receipts/view/' . $receipt_id)
		));
	}

	public function purchase_receipts_delete($id)
	{
		$result = $this->Purchase_in_model->soft_delete_purchase_receipt((int)$id, $this->ownerId());
		if (empty($result['ok'])) {
			$this->session->set_flashdata('error', isset($result['message']) ? $result['message'] : 'Unable to delete purchase receipt.');
			redirect('purchase-in/receipts/view/' . (int)$id);
			return;
		}
		$receipt = $result['receipt'];
		$this->piLog('purchase_receipt', (int)$receipt['id'], $receipt['pr_no'], 'delete', 'Purchase receipt deleted and stock reversed', array(
			'deleted_at' => date('Y-m-d H:i:s'),
			'po_no' => isset($receipt['po_no']) ? $receipt['po_no'] : NULL,
			'grand_total' => isset($receipt['grand_total']) ? $receipt['grand_total'] : NULL,
			'stock' => isset($result['stock']) ? $result['stock'] : array()
		));
		$this->session->set_flashdata('success', 'Purchase receipt ' . $receipt['pr_no'] . ' deleted and stock reversed.');
		redirect('purchase-in/receipts');
	}

	public function receive_delivery_data($po_id)
	{
		header('Content-Type: application/json');
		$po = $this->Purchase_in_model->get_purchase_order((int)$po_id, $this->ownerId());
		if (!$po) {
			echo json_encode(array('status' => 'error', 'message' => 'Purchase order not found.'));
			return;
		}
		if (strtolower((string)$po['status']) === 'received') {
			echo json_encode(array('status' => 'error', 'message' => 'This PO is already fully received.'));
			return;
		}
		$company = $this->Purchase_in_model->get_company((int)$po['company_id'], $this->ownerId());
		$warehouse = $this->Purchase_in_model->get_warehouse((int)$po['warehouse_id'], $this->ownerId());
		$supplier = $this->Purchase_in_model->get_vendor((int)$po['purchase_vendor_id'], $this->ownerId());
		$suggested = $this->Purchase_in_model->suggest_pr_no($this->ownerId());
		$warehouse_names = $this->poWarehouseNames($po);
		$lines = array();
		$has_pending = FALSE;
		foreach ($po['items'] as $line) {
			$pending = (float)$line['qty_pending'];
			if ($pending > 0) {
				$has_pending = TRUE;
			}
			$line_wh = $this->Purchase_in_model->po_line_warehouse_id($line, $po);
			$qty = (float)$line['qty'];
			$rate = (float)$line['rate'];
			$discount = isset($line['discount']) ? (float)$line['discount'] : 0.0;
			$gross = round($qty * $rate, 2);
			$disc_pct = 0.0;
			if ($gross > 0 && $discount > 0) {
				$disc_pct = round(($discount / $gross) * 100, 2);
			}
			$lines[] = array(
				'po_item_id' => (int)$line['id'],
				'product_id' => isset($line['product_id']) ? (int)$line['product_id'] : 0,
				'product_type' => isset($line['product_type']) ? $line['product_type'] : '',
				'product_name' => $line['product_name'],
				'hsn' => isset($line['hsn']) ? $line['hsn'] : '',
				'school_id' => isset($line['school_id']) ? (int)$line['school_id'] : 0,
				'school_name' => isset($line['school_name']) ? (string)$line['school_name'] : '',
				'warehouse_id' => $line_wh,
				'warehouse_name' => isset($warehouse_names[$line_wh]) ? $warehouse_names[$line_wh] : '',
				'gst_percent' => !empty($po['without_gst']) ? 0.0 : (isset($line['gst_percent']) ? (float)$line['gst_percent'] : 0.0),
				'ordered_qty' => $qty,
				'qty_received' => (float)$line['qty_received'],
				'qty_pending' => $pending,
				'rate' => $rate,
				'discount' => $discount,
				'discount_percent' => $disc_pct,
				'basic_amount' => isset($line['basic_amount']) ? (float)$line['basic_amount'] : 0.0,
				'taxable_amount' => isset($line['taxable_amount']) ? (float)$line['taxable_amount'] : 0.0,
				'gst_amount' => isset($line['gst_amount']) ? (float)$line['gst_amount'] : 0.0,
				'line_total' => isset($line['line_total']) ? (float)$line['line_total'] : 0.0
			);
		}
		if (!$has_pending) {
			echo json_encode(array('status' => 'error', 'message' => 'No pending quantities to receive.'));
			return;
		}
		echo json_encode(array(
			'status' => 'success',
			'po' => array(
				'id' => (int)$po['id'],
				'po_no' => $po['po_no'],
				'company' => $company ? $company['company_name'] : '',
				'warehouse' => count($warehouse_names) > 1
					? implode(', ', $warehouse_names)
					: ($warehouse ? $warehouse['warehouse_name'] : ''),
				'multi_warehouse' => count($warehouse_names) > 1 ? 1 : 0,
				'vendor' => $supplier ? $supplier['vendor_name'] : '',
				'company_id' => (int)$po['company_id'],
				'warehouse_id' => (int)$po['warehouse_id'],
				'purchase_vendor_id' => (int)$po['purchase_vendor_id'],
				'discount_percent' => isset($po['discount_percent']) ? (float)$po['discount_percent'] : 0.0,
				'discount_amount' => isset($po['discount_amount']) ? (float)$po['discount_amount'] : 0.0,
				'without_gst' => !empty($po['without_gst']) ? 1 : 0
			),
			'suggested_pr' => $suggested,
			'lines' => $lines
		));
	}

	public function receive_delivery_save()
	{
		header('Content-Type: application/json');
		$po_id = (int)$this->input->post('po_id');
		$invoice_no = trim((string)$this->input->post('invoice_no', TRUE));
		$received_date = trim((string)$this->input->post('received_date'));
		$items_raw = $this->input->post('items');

		$po = $this->Purchase_in_model->get_purchase_order($po_id, $this->ownerId());
		if (!$po) {
			echo json_encode(array('status' => 'error', 'message' => 'Purchase order not found.'));
			return;
		}
		if (strtolower((string)$po['status']) === 'received') {
			echo json_encode(array('status' => 'error', 'message' => 'This PO is already fully received.'));
			return;
		}
		if ($invoice_no === '') {
			echo json_encode(array('status' => 'error', 'message' => 'Invoice No is required.'));
			return;
		}
		if ($received_date === '') {
			$received_date = date('Y-m-d');
		}
		$today = date('Y-m-d');
		if ($received_date < $today) {
			echo json_encode(array('status' => 'error', 'message' => 'Past received dates are not allowed.'));
			return;
		}
		if (is_string($items_raw)) {
			$decoded = json_decode($items_raw, TRUE);
			$items_raw = is_array($decoded) ? $decoded : array();
		}
		if (!is_array($items_raw) || empty($items_raw)) {
			echo json_encode(array('status' => 'error', 'message' => 'Enter receive qty for at least one line.'));
			return;
		}

		$po_items = array();
		foreach ($po['items'] as $line) {
			$po_items[(int)$line['id']] = $line;
		}

		$overrides = array();
		foreach ($items_raw as $row) {
			$po_item_id = isset($row['po_item_id']) ? (int)$row['po_item_id'] : 0;
			$recv = isset($row['receive_qty']) ? (float)$row['receive_qty'] : 0;
			if ($po_item_id <= 0 || $recv <= 0) {
				continue;
			}
			if (abs($recv - round($recv)) > 0.0001) {
				echo json_encode(array('status' => 'error', 'message' => 'Receive quantity must be a whole number.'));
				return;
			}
			$recv = round($recv);
			if (!isset($po_items[$po_item_id])) {
				echo json_encode(array('status' => 'error', 'message' => 'Invalid PO line.'));
				return;
			}
			$line = $po_items[$po_item_id];
			$pending = (float)$line['qty_pending'];
			if ($recv > $pending + 0.0001) {
				echo json_encode(array('status' => 'error', 'message' => 'Receive qty cannot exceed pending for ' . $line['product_name']));
				return;
			}
			$rate = array_key_exists('rate', $row) ? (float)$row['rate'] : (float)$line['rate'];
			if ($rate < 0) {
				$rate = 0;
			}
			$override = array(
				'rate' => $rate,
				'receive_qty' => $recv
			);
			if (array_key_exists('discount_percent', $row)) {
				$override['discount_percent'] = (float)$row['discount_percent'];
			}
			$overrides[$po_item_id] = $override;
		}
		if (empty($overrides)) {
			echo json_encode(array('status' => 'error', 'message' => 'Enter receive qty for at least one line.'));
			return;
		}

		$priced = $this->Purchase_in_model->price_receive_delivery($po, $overrides);
		$po_line_updates = array();
		// One receipt per delivery warehouse so each receipt posts and reverses stock in a single location.
		$by_warehouse = array();
		foreach ($overrides as $po_item_id => $override) {
			$line = $po_items[$po_item_id];
			$priced_line = isset($priced['lines'][$po_item_id]) ? $priced['lines'][$po_item_id] : NULL;
			if (!$priced_line) {
				echo json_encode(array('status' => 'error', 'message' => 'Invalid PO line.'));
				return;
			}
			$wid = $this->Purchase_in_model->po_line_warehouse_id($line, $po);
			if (!isset($by_warehouse[$wid])) {
				$by_warehouse[$wid] = array('items' => array(), 'items_total' => 0.0);
			}
			$by_warehouse[$wid]['items'][] = array(
				'po_item_id' => $po_item_id,
				'product_id' => !empty($line['product_id']) ? (int)$line['product_id'] : NULL,
				'product_type' => isset($line['product_type']) ? $line['product_type'] : NULL,
				'product_name' => $line['product_name'],
				'ordered_qty' => (float)$line['qty'],
				'receive_qty' => (float)$override['receive_qty'],
				'rate' => (float)$priced_line['rate']
			);
			$by_warehouse[$wid]['items_total'] += (float)$priced_line['line_total'];
			if (isset($priced['po_updates'][$po_item_id])) {
				$po_line_updates[$po_item_id] = $priced['po_updates'][$po_item_id];
			}
		}
		$main_wid = (int)$po['warehouse_id'];
		uksort($by_warehouse, function ($a, $b) use ($main_wid) {
			if ($a === $main_wid) return -1;
			if ($b === $main_wid) return 1;
			return $a - $b;
		});
		$items_total = (float)$priced['items_total'];

		$transport_percent = (float)$this->input->post('transport_percent');
		$transport_amount = (float)$this->input->post('transport_amount');
		$notes = trim((string)$this->input->post('notes', TRUE));

		// Transport is shared across the warehouse receipts in proportion to their item value.
		$transport_left = round($transport_amount, 2);
		$remaining = count($by_warehouse);
		foreach ($by_warehouse as $wid => &$grp) {
			$remaining--;
			if ($remaining === 0) {
				$share = $transport_left;
			} else {
				$share = $items_total > 0 ? round($transport_amount * $grp['items_total'] / $items_total, 2) : 0.0;
				$transport_left = round($transport_left - $share, 2);
			}
			$grp['transport_amount'] = $share;
		}
		unset($grp);

		$this->db->trans_begin();
		if (!empty($po_line_updates)) {
			$this->Purchase_in_model->update_purchase_order_item_amounts($po_id, $po_line_updates, $this->ownerId());
		}
		$created = array();
		foreach ($by_warehouse as $wid => $grp) {
			$effect = round($grp['transport_amount'] + ($grp['transport_amount'] * $transport_percent / 100), 2);
			$suggested = $this->Purchase_in_model->suggest_pr_no($this->ownerId(), $received_date);
			$header = array(
				'vendor_id' => $this->ownerId(),
				'po_id' => $po_id,
				'pr_no' => $suggested['pr_no'],
				'fy_label' => $suggested['fy_label'],
				'pr_seq' => $suggested['pr_seq'],
				'company_id' => (int)$po['company_id'],
				'warehouse_id' => (int)$wid,
				'purchase_vendor_id' => (int)$po['purchase_vendor_id'],
				'invoice_no' => $invoice_no,
				'received_date' => $received_date,
				'transport_percent' => $transport_percent,
				'transport_amount' => $grp['transport_amount'],
				'items_total' => round($grp['items_total'], 2),
				'grand_total' => round($grp['items_total'] + $effect, 2),
				'notes' => $notes !== '' ? $notes : NULL,
				'status' => 'posted'
			);
			$receipt_id = $this->Purchase_in_model->create_purchase_receipt($header, $grp['items'], $this->ownerId(), TRUE);
			if (!$receipt_id) {
				$this->db->trans_rollback();
				echo json_encode(array('status' => 'error', 'message' => 'Failed to save purchase receipt.'));
				return;
			}
			$created[] = array('id' => (int)$receipt_id, 'header' => $header, 'lines' => count($grp['items']));
		}
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			echo json_encode(array('status' => 'error', 'message' => 'Failed to save purchase receipt.'));
			return;
		}
		$this->db->trans_commit();

		$po_after = $this->Purchase_in_model->get_purchase_order($po_id, $this->ownerId());
		$warehouse_names = $this->poWarehouseNames($po);
		$pr_nos = array();
		$first_pdf = NULL;
		foreach ($created as $rc) {
			$pdf_path = $this->generate_pr_invoice_pdf($rc['id'], FALSE);
			if ($pdf_path) {
				$this->db->where('id', $rc['id'])->update('erp_purchase_receipts', array('invoice_pdf_path' => $pdf_path));
				if ($first_pdf === NULL) {
					$first_pdf = $pdf_path;
				}
			}
			$wid = (int)$rc['header']['warehouse_id'];
			$pr_nos[] = $rc['header']['pr_no'];
			$this->piLog('purchase_receipt', $rc['id'], $rc['header']['pr_no'], 'create', 'Purchase receipt created', array(
				'po_no' => $po['po_no'],
				'invoice_no' => $invoice_no,
				'warehouse' => isset($warehouse_names[$wid]) ? $warehouse_names[$wid] : NULL,
				'lines' => $rc['lines'],
				'po_status' => $po_after ? $po_after['status'] : NULL,
				'invoice_pdf' => $pdf_path ? $pdf_path : NULL
			));
		}

		$multi = count($created) > 1;
		if ($multi) {
			$this->session->set_flashdata('success', 'Delivery received into ' . count($created) . ' warehouses: ' . implode(', ', $pr_nos) . '.');
		}
		echo json_encode(array(
			'status' => 'success',
			'message' => $multi
				? 'Delivery received into ' . count($created) . ' warehouses (' . implode(', ', $pr_nos) . '). Stock updated.'
				: 'Delivery received. Stock updated.',
			'receipt_id' => $created[0]['id'],
			'receipt_ids' => array_map(function ($rc) { return $rc['id']; }, $created),
			'pr_no' => implode(', ', $pr_nos),
			'po_status' => $po_after ? $po_after['status'] : 'pending',
			'invoice_pdf' => $first_pdf ? base_url($first_pdf) : NULL,
			'redirect' => $multi
				? base_url('purchase-in/orders/view/' . $po_id)
				: base_url('purchase-in/receipts/view/' . $created[0]['id'])
		));
	}

	/**
	 * PO lines split by delivery warehouse, main warehouse first.
	 *
	 * @return array list of array('warehouse' => row, 'items' => lines)
	 */
	private function poWarehouseSections($po, $items)
	{
		$sections = array();
		foreach ($this->Purchase_in_model->group_po_lines_by_warehouse($po, $items) as $wid => $lines) {
			$wh = $this->Purchase_in_model->get_warehouse((int)$wid, $this->ownerId());
			$sections[] = array(
				'warehouse' => $wh ? $this->enrichPartyLocationNames($wh) : array('id' => (int)$wid, 'warehouse_name' => 'Warehouse #' . (int)$wid),
				'items' => $lines
			);
		}
		return $sections;
	}

	/**
	 * Warehouse id => name for every delivery warehouse on a PO, main warehouse first.
	 */
	private function poWarehouseNames($po)
	{
		$names = array();
		$items = !empty($po['items']) ? $po['items'] : array();
		foreach (array_keys($this->Purchase_in_model->group_po_lines_by_warehouse($po, $items)) as $wid) {
			$wh = $this->Purchase_in_model->get_warehouse((int)$wid, $this->ownerId());
			$names[(int)$wid] = $wh && !empty($wh['warehouse_name']) ? (string)$wh['warehouse_name'] : ('Warehouse #' . (int)$wid);
		}
		return $names;
	}

	/**
	 * Download / regenerate Purchase Receipt invoice PDF.
	 */
	public function purchase_receipts_pdf($receipt_id = 0)
	{
		$receipt_id = (int)$receipt_id;
		$path = $this->generate_pr_invoice_pdf($receipt_id, TRUE);
		if (!$path) {
			show_error('Unable to generate purchase receipt invoice.', 500);
			return;
		}
		$abs = FCPATH . ltrim($path, '/');
		if (!is_file($abs)) {
			show_error('Invoice file missing.', 404);
			return;
		}
		$pr = $this->Purchase_in_model->get_purchase_receipt($receipt_id, $this->ownerId());
		$filename = 'PR_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', (string)($pr['pr_no'] ?? $receipt_id)) . '.pdf';
		header('Content-Type: application/pdf');
		header('Content-Disposition: inline; filename="' . $filename . '"');
		header('Content-Length: ' . filesize($abs));
		readfile($abs);
		exit;
	}

	/**
	 * Build Dompdf Purchase Receipt invoice.
	 *
	 * @param int  $receipt_id
	 * @param bool $force_regen
	 * @return string|false Relative path under FCPATH
	 */
	private function generate_pr_invoice_pdf($receipt_id, $force_regen = FALSE)
	{
		$receipt_id = (int)$receipt_id;
		if ($receipt_id <= 0) {
			return FALSE;
		}
		$pr = $this->Purchase_in_model->get_purchase_receipt($receipt_id, $this->ownerId());
		if (!$pr) {
			return FALSE;
		}

		$dir = FCPATH . 'uploads/purchase_receipts/';
		if (!is_dir($dir)) {
			@mkdir($dir, 0755, TRUE);
		}
		$safe_no = preg_replace('/[^A-Za-z0-9_\-]/', '_', (string)$pr['pr_no']);
		$rel = 'uploads/purchase_receipts/' . $safe_no . '.pdf';
		$abs = FCPATH . $rel;

		if (!$force_regen && is_file($abs) && !empty($pr['invoice_pdf_path'])) {
			return $pr['invoice_pdf_path'];
		}

		$company = $this->Purchase_in_model->get_company((int)$pr['company_id'], $this->ownerId());
		$warehouse = $this->Purchase_in_model->get_warehouse((int)$pr['warehouse_id'], $this->ownerId());
		$supplier = $this->Purchase_in_model->get_vendor((int)$pr['purchase_vendor_id'], $this->ownerId());
		$items = !empty($pr['items']) ? $pr['items'] : array();

		$company = $this->enrichPartyLocationNames($company);
		$warehouse = $this->enrichPartyLocationNames($warehouse);
		$supplier = $this->enrichPartyLocationNames($supplier);

		$this->load->model('Vendor_site_settings_model');
		$site = $this->Vendor_site_settings_model->get_settings($this->ownerId());
		if (!$site) {
			$site = array();
		}

		$signature_src = '';
		if (!empty($site['po_signature_path'])) {
			$sig_rel = ltrim((string)$site['po_signature_path'], '/');
			$sig_abs = FCPATH . $sig_rel;
			if (is_file($sig_abs)) {
				$bin = @file_get_contents($sig_abs);
				$info = @getimagesize($sig_abs);
				$mime = ($info && !empty($info['mime'])) ? $info['mime'] : 'image/png';
				if ($bin !== false) {
					$signature_src = 'data:' . $mime . ';base64,' . base64_encode($bin);
				}
			}
		}

		$gst_items = array();
		foreach ($items as $line) {
			$ordered = isset($line['ordered_qty']) ? (float)$line['ordered_qty'] : 0.0;
			$recv = isset($line['receive_qty']) ? (float)$line['receive_qty'] : 0.0;
			$po_gst = isset($line['po_gst_amount']) ? (float)$line['po_gst_amount'] : 0.0;
			$gst_items[] = array(
				'gst_amount' => ($ordered > 0 && $recv + 0.0001 < $ordered) ? round($po_gst * ($recv / $ordered), 2) : $po_gst
			);
		}
		$gst_split = $this->purchaseGstSplit($pr, $warehouse, $supplier, $gst_items);

		$this->load->helper('common');
		$html = $this->load->view('vendor/purchase_in/receipts/pr_invoice_pdf', array(
			'pr' => $pr,
			'company' => $company ? $company : array(),
			'warehouse' => $warehouse ? $warehouse : array(),
			'supplier' => $supplier ? $supplier : array(),
			'items' => $items ? $items : array(),
			'site' => $site,
			'signature_src' => $signature_src,
			'gst_split' => $gst_split,
			'profile' => $this->purchaseProfileHeader()
		), TRUE);

		try {
			$this->load->library('pdf');
			// Dompdf renders only once per instance; a receive split writes several PDFs in one request.
			$pdf = new Pdf();
			$pdf->set_paper('A4', 'portrait');
			if (method_exists($pdf, 'set_option')) {
				$pdf->set_option('isHtml5ParserEnabled', TRUE);
				$pdf->set_option('isRemoteEnabled', TRUE);
			}
			$pdf->load_html($html);
			$pdf->render();
			$output = $pdf->output();
			if ($output === '' || $output === NULL) {
				return FALSE;
			}
			if (@file_put_contents($abs, $output) === FALSE) {
				return FALSE;
			}
			$this->db->where('id', $receipt_id)->update('erp_purchase_receipts', array('invoice_pdf_path' => $rel));
			return $rel;
		} catch (Exception $e) {
			log_message('error', 'PR invoice PDF failed: ' . $e->getMessage());
			return FALSE;
		}
	}

	/* ===================== Settings ===================== */

	public function settings()
	{
		// Purchase In settings live under Site Settings now
		redirect('site-settings#purchase-in');
	}

	private function purchaseGstSplit($po, $warehouse, $supplier, $items = NULL)
	{
		$gst_total = 0.0;
		if (is_array($items)) {
			foreach ($items as $line) {
				$gst_total += isset($line['gst_amount']) ? (float)$line['gst_amount'] : 0.0;
			}
		} elseif (is_array($po)) {
			$gst_total = (float)(isset($po['cgst_amount']) ? $po['cgst_amount'] : 0)
				+ (float)(isset($po['sgst_amount']) ? $po['sgst_amount'] : 0)
				+ (float)(isset($po['igst_amount']) ? $po['igst_amount'] : 0);
		}
		$gst_total = round($gst_total, 2);
		$warehouse_state = $this->purchasePartyStateId($warehouse);
		$vendor_state = $this->purchasePartyStateId($supplier);
		$same_state = !($warehouse_state > 0 && $vendor_state > 0 && $warehouse_state !== $vendor_state);
		$cgst = 0.0;
		$sgst = 0.0;
		$igst = 0.0;
		if ($same_state) {
			$cgst = round($gst_total / 2, 2);
			$sgst = round($gst_total - $cgst, 2);
		} else {
			$igst = $gst_total;
		}
		return array(
			'gst_total' => $gst_total,
			'cgst' => $cgst,
			'sgst' => $sgst,
			'igst' => $igst,
			'same_state' => $same_state
		);
	}

	private function purchasePartyStateId($row)
	{
		if (!is_array($row)) {
			return 0;
		}
		if (!empty($row['state_id'])) {
			return (int)$row['state_id'];
		}
		$school_id = !empty($row['school_id']) ? (int)$row['school_id'] : 0;
		if ($school_id <= 0) {
			return 0;
		}
		$this->load->model('School_model');
		$school = $this->School_model->getSchoolById($school_id, $this->ownerId());
		return ($school && !empty($school['state_id'])) ? (int)$school['state_id'] : 0;
	}

	/**
	 * Letterhead fields from the vendor profile (tenant erp_clients).
	 *
	 * @return array
	 */
	private function purchaseProfileHeader()
	{
		$cols = array('name', 'address', 'pincode', 'pan', 'gstin');
		if ($this->db->table_exists('erp_clients') && $this->db->field_exists('shop_2_address', 'erp_clients')) {
			$cols[] = 'shop_2_address';
		}
		$row = NULL;
		if ($this->db->table_exists('erp_clients')) {
			$row = $this->db->select(implode(', ', $cols))->from('erp_clients')->limit(1)->get()->row_array();
		}
		if (!$row && is_array($this->current_vendor)) {
			$row = $this->current_vendor;
		}
		return is_array($row) ? $row : array();
	}

	private function enrichPartyLocationNames($row)
	{
		if (!is_array($row)) {
			return array();
		}
		if (!empty($row['state_id'])) {
			$st = $this->Location_model->getStateById((int)$row['state_id']);
			$row['state_name'] = $st && isset($st['name']) ? $st['name'] : '';
		}
		if (!empty($row['city_id']) && method_exists($this->Location_model, 'getCityById')) {
			$ct = $this->Location_model->getCityById((int)$row['city_id']);
			$row['city_name'] = $ct && isset($ct['name']) ? $ct['name'] : '';
		}
		return $row;
	}

	private function piLog($entity_type, $entity_id, $entity_label, $action, $action_label, $meta = NULL)
	{
		$actor = $this->purchaseActor();
		if (!is_array($meta)) {
			$meta = array();
		}
		$meta['actor_role'] = $actor['role'];
		$this->Purchase_in_model->log_activity($this->ownerId(), array(
			'entity_type' => $entity_type,
			'entity_id' => $entity_id,
			'entity_label' => $entity_label,
			'action' => $action,
			'action_label' => $action_label,
			'actor_id' => $actor['id'],
			'actor_name' => $actor['name'],
			'meta' => $meta,
			'ip_address' => $this->input->ip_address()
		));
	}

	private function purchaseActor()
	{
		$staff_id = (int)$this->session->userdata('vendor_staff_id');
		if ($staff_id > 0) {
			$name = trim((string)$this->session->userdata('vendor_staff_name'));
			if ($name === '') {
				$name = 'Staff #' . $staff_id;
			}
			return array('id' => $staff_id, 'name' => $name . ' (staff)', 'role' => 'staff');
		}
		$name = '';
		if (!empty($this->current_vendor['name'])) {
			$name = $this->current_vendor['name'];
		} elseif (!empty($this->current_vendor['business_name'])) {
			$name = $this->current_vendor['business_name'];
		}
		return array('id' => $this->ownerId(), 'name' => $name, 'role' => 'owner');
	}

	private function purchaseMoney($n)
	{
		return number_format((float)$n, 2, '.', '');
	}

	private function purchasePushChange(&$changes, $field, $from, $to)
	{
		$from = is_scalar($from) || $from === NULL ? (string)$from : json_encode($from);
		$to = is_scalar($to) || $to === NULL ? (string)$to : json_encode($to);
		if ($from === $to) {
			return;
		}
		$changes[] = array('field' => $field, 'from' => $from, 'to' => $to);
	}

	private function purchaseAmountChange($from, $to)
	{
		$from = round((float)$from, 2);
		$to = round((float)$to, 2);
		return array('from' => $from, 'to' => $to, 'diff' => round($to - $from, 2));
	}

	private function purchaseOrderChangeLog($before, $after, $company, $warehouse, $supplier)
	{
		$changes = array();
		$this->purchasePushChange($changes, 'PO date', isset($before['po_date']) ? $before['po_date'] : '', isset($after['po_date']) ? $after['po_date'] : '');
		$this->purchasePushChange($changes, 'Company', isset($before['company_id']) ? $before['company_id'] : '', isset($after['company_id']) ? $after['company_id'] : '');
		$this->purchasePushChange($changes, 'Warehouse', isset($before['warehouse_id']) ? $before['warehouse_id'] : '', isset($after['warehouse_id']) ? $after['warehouse_id'] : '');
		$this->purchasePushChange($changes, 'Vendor', isset($before['purchase_vendor_id']) ? $before['purchase_vendor_id'] : '', isset($after['purchase_vendor_id']) ? $after['purchase_vendor_id'] : '');
		if (!empty($changes)) {
			foreach ($changes as &$change) {
				if ($change['field'] === 'Company') {
					$change['from'] = $this->purchasePartyLabel('company', $change['from']);
					$change['to'] = !empty($company['company_name']) ? $company['company_name'] : $change['to'];
				} elseif ($change['field'] === 'Warehouse') {
					$change['from'] = $this->purchasePartyLabel('warehouse', $change['from']);
					$change['to'] = !empty($warehouse['warehouse_name']) ? $warehouse['warehouse_name'] : $change['to'];
				} elseif ($change['field'] === 'Vendor') {
					$change['from'] = $this->purchasePartyLabel('vendor', $change['from']);
					$change['to'] = !empty($supplier['vendor_name']) ? $supplier['vendor_name'] : $change['to'];
				}
			}
			unset($change);
		}
		$this->purchasePushChange($changes, 'Discount %', $this->purchaseMoney(isset($before['discount_percent']) ? $before['discount_percent'] : 0), $this->purchaseMoney(isset($after['discount_percent']) ? $after['discount_percent'] : 0));
		$this->purchasePushChange($changes, 'Discount amount', $this->purchaseMoney(isset($before['discount_amount']) ? $before['discount_amount'] : 0), $this->purchaseMoney(isset($after['discount_amount']) ? $after['discount_amount'] : 0));
		$this->purchasePushChange($changes, 'Other charges', isset($before['other_charges_desc']) ? $before['other_charges_desc'] : '', isset($after['other_charges_desc']) ? $after['other_charges_desc'] : '');
		$this->purchasePushChange($changes, 'Other charges amount', $this->purchaseMoney(isset($before['other_charges_amount']) ? $before['other_charges_amount'] : 0), $this->purchaseMoney(isset($after['other_charges_amount']) ? $after['other_charges_amount'] : 0));
		$this->purchasePushChange($changes, 'Narration', isset($before['notes']) ? $before['notes'] : '', isset($after['notes']) ? $after['notes'] : '');
		$this->purchasePushChange($changes, 'Round off', !empty($before['apply_round_off']) ? 'Yes' : 'No', !empty($after['apply_round_off']) ? 'Yes' : 'No');

		$before_lines = array();
		foreach (!empty($before['items']) ? $before['items'] : array() as $line) {
			$before_lines[(int)$line['id']] = $line;
		}
		$after_lines = array();
		foreach (!empty($after['items']) ? $after['items'] : array() as $line) {
			$after_lines[(int)$line['id']] = $line;
		}
		$line_logs = array();
		foreach ($after_lines as $id => $line) {
			$label = array(
				'product' => $line['product_name'],
				'school' => !empty($line['school_name']) ? $line['school_name'] : ''
			);
			if (!isset($before_lines[$id])) {
				$label['kind'] = 'added';
				$label['summary'] = 'qty ' . $line['qty'] . ', rate ' . $this->purchaseMoney($line['rate']) . ', total ' . $this->purchaseMoney($line['line_total']);
				$line_logs[] = $label;
				continue;
			}
			$old = $before_lines[$id];
			$line_changes = array();
			$this->purchasePushChange($line_changes, 'Product', $old['product_name'], $line['product_name']);
			$this->purchasePushChange($line_changes, 'School', !empty($old['school_name']) ? $old['school_name'] : '', !empty($line['school_name']) ? $line['school_name'] : '');
			$this->purchasePushChange($line_changes, 'Qty', $old['qty'], $line['qty']);
			$this->purchasePushChange($line_changes, 'Rate', $this->purchaseMoney($old['rate']), $this->purchaseMoney($line['rate']));
			$this->purchasePushChange($line_changes, 'Discount', $this->purchaseMoney(isset($old['discount']) ? $old['discount'] : 0), $this->purchaseMoney(isset($line['discount']) ? $line['discount'] : 0));
			$this->purchasePushChange($line_changes, 'Taxable', $this->purchaseMoney($old['taxable_amount']), $this->purchaseMoney($line['taxable_amount']));
			$this->purchasePushChange($line_changes, 'GST', $this->purchaseMoney($old['gst_amount']), $this->purchaseMoney($line['gst_amount']));
			$this->purchasePushChange($line_changes, 'Line total', $this->purchaseMoney($old['line_total']), $this->purchaseMoney($line['line_total']));
			if (!empty($line_changes)) {
				$label['kind'] = 'changed';
				$label['changes'] = $line_changes;
				$line_logs[] = $label;
			}
		}
		foreach ($before_lines as $id => $line) {
			if (isset($after_lines[$id])) {
				continue;
			}
			$line_logs[] = array(
				'kind' => 'removed',
				'product' => $line['product_name'],
				'school' => !empty($line['school_name']) ? $line['school_name'] : '',
				'summary' => 'qty ' . $line['qty'] . ', rate ' . $this->purchaseMoney($line['rate']) . ', total ' . $this->purchaseMoney($line['line_total'])
			);
		}

		$amounts = array();
		foreach (array('basic_amount', 'discount_amount', 'taxable_amount', 'cgst_amount', 'sgst_amount', 'igst_amount', 'grand_total') as $key) {
			$from = isset($before[$key]) ? $before[$key] : 0;
			$to = isset($after[$key]) ? $after[$key] : 0;
			if (abs((float)$from - (float)$to) >= 0.005) {
				$amounts[$key] = $this->purchaseAmountChange($from, $to);
			}
		}

		return array(
			'changes' => $changes,
			'lines' => $line_logs,
			'amounts' => $amounts
		);
	}

	private function purchaseReceiptChangeLog($before, $after, $stock_log, $po_before, $po_after)
	{
		$changes = array();
		$this->purchasePushChange($changes, 'Invoice no', isset($before['invoice_no']) ? $before['invoice_no'] : '', isset($after['invoice_no']) ? $after['invoice_no'] : '');
		$this->purchasePushChange($changes, 'Received date', isset($before['received_date']) ? $before['received_date'] : '', isset($after['received_date']) ? $after['received_date'] : '');
		$this->purchasePushChange($changes, 'Transport %', $this->purchaseMoney(isset($before['transport_percent']) ? $before['transport_percent'] : 0), $this->purchaseMoney(isset($after['transport_percent']) ? $after['transport_percent'] : 0));
		$this->purchasePushChange($changes, 'Transport amount', $this->purchaseMoney(isset($before['transport_amount']) ? $before['transport_amount'] : 0), $this->purchaseMoney(isset($after['transport_amount']) ? $after['transport_amount'] : 0));
		$this->purchasePushChange($changes, 'Narration', isset($before['notes']) ? $before['notes'] : '', isset($after['notes']) ? $after['notes'] : '');

		$before_lines = array();
		foreach (!empty($before['items']) ? $before['items'] : array() as $line) {
			$before_lines[(int)$line['po_item_id']] = $line;
		}
		$after_lines = array();
		foreach (!empty($after['items']) ? $after['items'] : array() as $line) {
			$after_lines[(int)$line['po_item_id']] = $line;
		}
		$line_logs = array();
		foreach ($after_lines as $id => $line) {
			$label = array(
				'product' => $line['product_name'],
				'school' => !empty($line['school_name']) ? $line['school_name'] : ''
			);
			if (!isset($before_lines[$id])) {
				$label['kind'] = 'added';
				$label['summary'] = 'qty ' . $line['receive_qty'] . ', rate ' . $this->purchaseMoney($line['rate']);
				$line_logs[] = $label;
				continue;
			}
			$old = $before_lines[$id];
			$line_changes = array();
			$this->purchasePushChange($line_changes, 'Receive qty', $old['receive_qty'], $line['receive_qty']);
			$this->purchasePushChange($line_changes, 'Rate', $this->purchaseMoney($old['rate']), $this->purchaseMoney($line['rate']));
			$old_amt = round((float)$old['receive_qty'] * (float)$old['rate'], 2);
			$new_amt = round((float)$line['receive_qty'] * (float)$line['rate'], 2);
			$this->purchasePushChange($line_changes, 'Line amount', $this->purchaseMoney($old_amt), $this->purchaseMoney($new_amt));
			if (!empty($line_changes)) {
				$label['kind'] = 'changed';
				$label['changes'] = $line_changes;
				$line_logs[] = $label;
			}
		}
		foreach ($before_lines as $id => $line) {
			if (isset($after_lines[$id])) {
				continue;
			}
			$line_logs[] = array(
				'kind' => 'removed',
				'product' => $line['product_name'],
				'school' => !empty($line['school_name']) ? $line['school_name'] : '',
				'summary' => 'qty ' . $line['receive_qty'] . ', rate ' . $this->purchaseMoney($line['rate'])
			);
		}

		$amounts = array();
		foreach (array('items_total', 'transport_amount', 'grand_total') as $key) {
			$from = isset($before[$key]) ? $before[$key] : 0;
			$to = isset($after[$key]) ? $after[$key] : 0;
			if (abs((float)$from - (float)$to) >= 0.005) {
				$amounts[$key] = $this->purchaseAmountChange($from, $to);
			}
		}
		if (is_array($po_before) && is_array($po_after) && abs((float)$po_before['grand_total'] - (float)$po_after['grand_total']) >= 0.005) {
			$amounts['po_grand_total'] = $this->purchaseAmountChange($po_before['grand_total'], $po_after['grand_total']);
		}

		return array(
			'changes' => $changes,
			'lines' => $line_logs,
			'amounts' => $amounts,
			'stock' => $stock_log
		);
	}

	private function purchasePartyLabel($type, $id)
	{
		$id = (int)$id;
		if ($id <= 0) {
			return '';
		}
		if ($type === 'company') {
			$row = $this->Purchase_in_model->get_company($id, $this->ownerId());
			return $row && !empty($row['company_name']) ? $row['company_name'] : ('#' . $id);
		}
		if ($type === 'warehouse') {
			$row = $this->Purchase_in_model->get_warehouse($id, $this->ownerId());
			return $row && !empty($row['warehouse_name']) ? $row['warehouse_name'] : ('#' . $id);
		}
		$row = $this->Purchase_in_model->get_vendor($id, $this->ownerId());
		return $row && !empty($row['vendor_name']) ? $row['vendor_name'] : ('#' . $id);
	}
}
