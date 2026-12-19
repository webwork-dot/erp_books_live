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
		$data['merge_po_ids'] = array();
		$data['merge_source_labels'] = array();

		$merge_raw = trim((string)$this->input->get('merge'));
		if ($merge_raw === '') {
			$merge_raw = trim((string)$this->input->get('merge_po_ids'));
		}
		if ($merge_raw !== '') {
			$merge_ids = preg_split('/[,\s]+/', $merge_raw);
			$built = $this->Purchase_in_model->build_merge_prefill($this->ownerId(), is_array($merge_ids) ? $merge_ids : array());
			if (isset($built['status']) && $built['status'] === 'success') {
				$data['prefill_lines'] = $built['lines'];
				$data['merge_po_ids'] = $built['merge_po_ids'];
				$data['merge_source_labels'] = $built['source_labels'];
				$data['title'] = 'Merge Purchase Orders - ' . $this->current_vendor['name'];
			} else {
				$this->session->set_flashdata('error', isset($built['message']) ? $built['message'] : 'Unable to prepare merge.');
			}
		}

		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Purchase Order', 'url' => base_url('purchase-in/orders')),
			array('label' => !empty($data['merge_po_ids']) ? 'Merge' : 'Add', 'active' => TRUE)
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
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Purchase Order', 'url' => base_url('purchase-in/orders')),
			array('label' => $item['po_no'], 'active' => TRUE)
		);
		$this->render('vendor/purchase_in/orders/view', $data);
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
		if (!empty($company['state_id']) && !empty($supplier['state_id'])) {
			$same_state = ((int)$company['state_id'] === (int)$supplier['state_id']);
		}

		$line_items = array();
		$basic_total = 0.0;
		$taxable_total = 0.0;
		$gst_total = 0.0;

		foreach ($items_raw as $row) {
			$name = isset($row['product_name']) ? trim((string)$row['product_name']) : '';
			if ($name === '') {
				continue;
			}
			$qty = isset($row['qty']) ? (float)$row['qty'] : 0;
			$rate = isset($row['rate']) ? (float)$row['rate'] : 0;
			$discount = isset($row['discount']) ? (float)$row['discount'] : 0;
			$line_disc_pct = isset($row['discount_percent']) ? (float)$row['discount_percent'] : 0;
			$gst_percent = $without_gst ? 0 : (isset($row['gst_percent']) ? (float)$row['gst_percent'] : 0);
			if ($qty <= 0) {
				continue;
			}
			$basic = round($qty * $rate, 2);
			if ($discount <= 0 && $line_disc_pct > 0) {
				if ($line_disc_pct > 100) {
					$line_disc_pct = 100;
				}
				$discount = round($basic * $line_disc_pct / 100, 2);
			}
			$taxable = max(0, round($basic - $discount, 2));
			$gst_amt = round($taxable * $gst_percent / 100, 2);
			$line_total = round($taxable + $gst_amt, 2);
			$basic_total += $basic;
			$taxable_total += $taxable;
			$gst_total += $gst_amt;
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
			$line_items[] = array(
				'product_id' => isset($row['product_id']) ? (int)$row['product_id'] : NULL,
				'product_type' => isset($row['product_type']) ? substr((string)$row['product_type'], 0, 50) : NULL,
				'product_name' => substr($name, 0, 500),
				'hsn' => isset($row['hsn']) ? substr((string)$row['hsn'], 0, 50) : NULL,
				'school_id' => $school_id,
				'school_name' => $school_name,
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

		if ($discount_percent > 0 && $discount_amount <= 0) {
			$discount_amount = round($taxable_total * $discount_percent / 100, 2);
		}
		$after_discount = max(0, $taxable_total - $discount_amount);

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

		$sub_grand = $after_discount + $gst_total + $transport_amount + $other_charges_amount;
		$round_off = 0.0;
		if ($apply_round_off) {
			$rounded = round($sub_grand);
			$round_off = round($rounded - $sub_grand, 2);
			$sub_grand = $rounded;
		}
		$grand_total = round($sub_grand, 2);

		$merge_po_ids = array();
		$merge_raw = $this->input->post('merge_po_ids');
		if (is_string($merge_raw) && trim($merge_raw) !== '') {
			$decoded_merge = json_decode($merge_raw, TRUE);
			if (is_array($decoded_merge)) {
				$merge_raw = $decoded_merge;
			} else {
				$merge_raw = preg_split('/[,\s]+/', $merge_raw);
			}
		}
		if (is_array($merge_raw)) {
			foreach ($merge_raw as $mid) {
				$mid = (int)$mid;
				if ($mid > 0) {
					$merge_po_ids[$mid] = $mid;
				}
			}
			$merge_po_ids = array_values($merge_po_ids);
		}
		$merge_labels = array();
		if (count($merge_po_ids) >= 2) {
			$built = $this->Purchase_in_model->build_merge_prefill($this->ownerId(), $merge_po_ids);
			if (!isset($built['status']) || $built['status'] !== 'success') {
				echo json_encode(array(
					'status' => 'error',
					'message' => isset($built['message']) ? $built['message'] : 'Selected purchase orders cannot be merged.'
				));
				return;
			}
			$merge_po_ids = $built['merge_po_ids'];
			$merge_labels = $built['source_labels'];
		} else {
			$merge_po_ids = array();
		}

		$suggested = $this->Purchase_in_model->suggest_po_no($this->ownerId(), $po_date);
		$expected_date = trim((string)$this->input->post('expected_date'));
		$notes = trim((string)$this->input->post('notes', TRUE));
		// Keep merge history off narration / notes — store only on merge_note.
		$merge_note_line = '';
		if (!empty($merge_labels)) {
			$merge_note_line = 'Created by merging: ' . implode(', ', $merge_labels);
		}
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
			'merge_note' => $merge_note_line !== '' ? $merge_note_line : NULL,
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

		$po_id = $this->Purchase_in_model->create_purchase_order($header, $line_items);
		if (!$po_id) {
			$db_err = method_exists($this->db, 'error') ? $this->db->error() : array();
			$hint = (!empty($db_err['message'])) ? (' ' . $db_err['message']) : '';
			echo json_encode(array('status' => 'error', 'message' => 'Failed to save purchase order.' . $hint));
			return;
		}

		$merged_count = 0;
		if (!empty($merge_po_ids)) {
			$merged_count = (int)$this->Purchase_in_model->soft_delete_merged_pos(
				$this->ownerId(),
				$merge_po_ids,
				(int)$po_id,
				$header['po_no']
			);
			foreach ($merge_po_ids as $src_id) {
				$this->piLog('purchase_order', (int)$src_id, isset($merge_labels[array_search($src_id, $merge_po_ids, TRUE)]) ? $merge_labels[array_search($src_id, $merge_po_ids, TRUE)] : ('#' . $src_id), 'merge', 'Purchase order merged into ' . $header['po_no'], array(
					'merged_into_po_id' => (int)$po_id,
					'merged_into_po_no' => $header['po_no']
				));
			}
		}

		$pdf_path = FALSE;
		try {
			$pdf_path = $this->generate_po_invoice_pdf((int)$po_id, FALSE);
			if ($pdf_path) {
				$this->db->where('id', (int)$po_id)->update('erp_purchase_orders', array('invoice_pdf_path' => $pdf_path));
			}
		} catch (Throwable $e) {
			log_message('error', 'PO PDF after save #' . $po_id . ': ' . $e->getMessage());
			$pdf_path = FALSE;
		}

		$this->piLog('purchase_order', (int)$po_id, $header['po_no'], !empty($merge_po_ids) ? 'merge_create' : 'create', !empty($merge_po_ids) ? 'Purchase order created by merge' : 'Purchase order created', array(
			'company' => $company['company_name'],
			'warehouse' => $warehouse['warehouse_name'],
			'vendor' => $supplier['vendor_name'],
			'grand_total' => $grand_total,
			'lines' => count($line_items),
			'invoice_pdf' => $pdf_path ? $pdf_path : NULL,
			'merged_from' => $merge_labels,
			'merged_count' => $merged_count
		));

		$msg = 'Purchase order saved.';
		if ($merged_count > 0) {
			$msg = 'Merged ' . $merged_count . ' purchase order' . ($merged_count === 1 ? '' : 's') . ' into ' . $header['po_no'] . '.';
		}
		echo json_encode(array(
			'status' => 'success',
			'message' => $msg,
			'po_id' => $po_id,
			'po_no' => $header['po_no'],
			'merged_count' => $merged_count,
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
			'signature_src' => $signature_src
		), TRUE);

		try {
			$this->load->library('pdf');
			$this->pdf->set_paper('A4', 'portrait');
			if (method_exists($this->pdf, 'set_option')) {
				$this->pdf->set_option('isHtml5ParserEnabled', TRUE);
				$this->pdf->set_option('isRemoteEnabled', TRUE);
			}
			$this->pdf->load_html($html);
			$this->pdf->render();
			$output = $this->pdf->output();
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
		if (!empty($row['state_id'])) {
			$st = $this->Location_model->getStateById((int)$row['state_id']);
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
				'state_id' => isset($row['state_id']) ? (int)$row['state_id'] : 0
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
		$data['breadcrumb'] = array(
			array('label' => 'Purchase In', 'url' => '#'),
			array('label' => 'Purchase Receipt', 'url' => base_url('purchase-in/receipts')),
			array('label' => $item['pr_no'], 'active' => TRUE)
		);
		$this->render('vendor/purchase_in/receipts/view', $data);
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
		$lines = array();
		$has_pending = FALSE;
		foreach ($po['items'] as $line) {
			$pending = (float)$line['qty_pending'];
			if ($pending > 0) {
				$has_pending = TRUE;
			}
			$qty = (float)$line['qty'];
			$rate = (float)$line['rate'];
			$discount = isset($line['discount']) ? (float)$line['discount'] : 0.0;
			$basic = round($qty * $rate, 2);
			$disc_pct = 0.0;
			if ($basic > 0 && $discount > 0) {
				$disc_pct = round(($discount / $basic) * 100, 2);
			}
			$lines[] = array(
				'po_item_id' => (int)$line['id'],
				'product_id' => isset($line['product_id']) ? (int)$line['product_id'] : 0,
				'product_type' => isset($line['product_type']) ? $line['product_type'] : '',
				'product_name' => $line['product_name'],
				'hsn' => isset($line['hsn']) ? $line['hsn'] : '',
				'school_id' => isset($line['school_id']) ? (int)$line['school_id'] : 0,
				'school_name' => isset($line['school_name']) ? (string)$line['school_name'] : '',
				'gst_percent' => isset($line['gst_percent']) ? (float)$line['gst_percent'] : 0.0,
				'ordered_qty' => $qty,
				'qty_received' => (float)$line['qty_received'],
				'qty_pending' => $pending,
				'rate' => $rate,
				'discount' => $discount,
				'discount_percent' => $disc_pct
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
				'warehouse' => $warehouse ? $warehouse['warehouse_name'] : '',
				'vendor' => $supplier ? $supplier['vendor_name'] : '',
				'company_id' => (int)$po['company_id'],
				'warehouse_id' => (int)$po['warehouse_id'],
				'purchase_vendor_id' => (int)$po['purchase_vendor_id']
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

		$receipt_items = array();
		$po_line_updates = array();
		$items_total = 0.0;
		foreach ($items_raw as $row) {
			$po_item_id = isset($row['po_item_id']) ? (int)$row['po_item_id'] : 0;
			$recv = isset($row['receive_qty']) ? (float)$row['receive_qty'] : 0;
			if ($po_item_id <= 0 || $recv <= 0) {
				continue;
			}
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
			$disc_pct = array_key_exists('discount_percent', $row)
				? (float)$row['discount_percent']
				: 0.0;
			if ($disc_pct < 0) {
				$disc_pct = 0;
			}
			if ($disc_pct > 100) {
				$disc_pct = 100;
			}
			// If client omitted discount_percent, derive from existing PO line discount.
			if (!array_key_exists('discount_percent', $row)) {
				$ord_basic = round((float)$line['qty'] * (float)$line['rate'], 2);
				$ord_disc = isset($line['discount']) ? (float)$line['discount'] : 0.0;
				if ($ord_basic > 0 && $ord_disc > 0) {
					$disc_pct = round(($ord_disc / $ord_basic) * 100, 2);
				}
			}
			$gst_percent = isset($line['gst_percent']) ? (float)$line['gst_percent'] : 0.0;
			$recv_basic = round($recv * $rate, 2);
			$recv_disc = round($recv_basic * $disc_pct / 100, 2);
			$recv_taxable = max(0, round($recv_basic - $recv_disc, 2));
			$recv_gst = round($recv_taxable * $gst_percent / 100, 2);
			$recv_total = round($recv_taxable + $recv_gst, 2);
			$items_total += $recv_total;

			$receipt_items[] = array(
				'po_item_id' => $po_item_id,
				'product_id' => !empty($line['product_id']) ? (int)$line['product_id'] : NULL,
				'product_type' => isset($line['product_type']) ? $line['product_type'] : NULL,
				'product_name' => $line['product_name'],
				'ordered_qty' => (float)$line['qty'],
				'receive_qty' => $recv,
				'rate' => $rate
			);

			// Persist rate/discount changes onto the PO line (full ordered qty).
			$ord_qty = (float)$line['qty'];
			$ord_basic = round($ord_qty * $rate, 2);
			$ord_disc = round($ord_basic * $disc_pct / 100, 2);
			$ord_taxable = max(0, round($ord_basic - $ord_disc, 2));
			$ord_gst = round($ord_taxable * $gst_percent / 100, 2);
			$po_line_updates[$po_item_id] = array(
				'rate' => $rate,
				'discount' => $ord_disc,
				'basic_amount' => $ord_basic,
				'taxable_amount' => $ord_taxable,
				'gst_amount' => $ord_gst,
				'line_total' => round($ord_taxable + $ord_gst, 2)
			);
		}
		if (empty($receipt_items)) {
			echo json_encode(array('status' => 'error', 'message' => 'Enter receive qty for at least one line.'));
			return;
		}

		$transport_percent = (float)$this->input->post('transport_percent');
		$transport_amount = (float)$this->input->post('transport_amount');
		$transport_effect = round($transport_amount + ($transport_amount * $transport_percent / 100), 2);
		$grand_total = round($items_total + $transport_effect, 2);

		$suggested = $this->Purchase_in_model->suggest_pr_no($this->ownerId(), $received_date);
		$header = array(
			'vendor_id' => $this->ownerId(),
			'po_id' => $po_id,
			'pr_no' => $suggested['pr_no'],
			'fy_label' => $suggested['fy_label'],
			'pr_seq' => $suggested['pr_seq'],
			'company_id' => (int)$po['company_id'],
			'warehouse_id' => (int)$po['warehouse_id'],
			'purchase_vendor_id' => (int)$po['purchase_vendor_id'],
			'invoice_no' => $invoice_no,
			'received_date' => $received_date,
			'transport_percent' => $transport_percent,
			'transport_amount' => $transport_amount,
			'items_total' => round($items_total, 2),
			'grand_total' => $grand_total,
			'notes' => trim((string)$this->input->post('notes', TRUE)) ?: NULL,
			'status' => 'posted'
		);

		if (!empty($po_line_updates)) {
			$this->Purchase_in_model->update_purchase_order_item_amounts($po_id, $po_line_updates, $this->ownerId());
		}

		$receipt_id = $this->Purchase_in_model->create_purchase_receipt($header, $receipt_items, $this->ownerId(), TRUE);
		if (!$receipt_id) {
			echo json_encode(array('status' => 'error', 'message' => 'Failed to save purchase receipt.'));
			return;
		}

		$pdf_path = $this->generate_pr_invoice_pdf((int)$receipt_id, FALSE);
		if ($pdf_path) {
			$this->db->where('id', (int)$receipt_id)->update('erp_purchase_receipts', array('invoice_pdf_path' => $pdf_path));
		}

		$po_after = $this->Purchase_in_model->get_purchase_order($po_id, $this->ownerId());
		$this->piLog('purchase_receipt', (int)$receipt_id, $header['pr_no'], 'create', 'Purchase receipt created', array(
			'po_no' => $po['po_no'],
			'invoice_no' => $invoice_no,
			'lines' => count($receipt_items),
			'po_status' => $po_after ? $po_after['status'] : NULL,
			'invoice_pdf' => $pdf_path ? $pdf_path : NULL
		));

		echo json_encode(array(
			'status' => 'success',
			'message' => 'Delivery received. Stock updated.',
			'receipt_id' => $receipt_id,
			'pr_no' => $header['pr_no'],
			'po_status' => $po_after ? $po_after['status'] : 'pending',
			'invoice_pdf' => $pdf_path ? base_url($pdf_path) : NULL,
			'redirect' => base_url('purchase-in/receipts/view/' . $receipt_id)
		));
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

		$this->load->helper('common');
		$html = $this->load->view('vendor/purchase_in/receipts/pr_invoice_pdf', array(
			'pr' => $pr,
			'company' => $company ? $company : array(),
			'warehouse' => $warehouse ? $warehouse : array(),
			'supplier' => $supplier ? $supplier : array(),
			'items' => $items ? $items : array(),
			'site' => $site,
			'signature_src' => $signature_src
		), TRUE);

		try {
			$this->load->library('pdf');
			$this->pdf->set_paper('A4', 'portrait');
			if (method_exists($this->pdf, 'set_option')) {
				$this->pdf->set_option('isHtml5ParserEnabled', TRUE);
				$this->pdf->set_option('isRemoteEnabled', TRUE);
			}
			$this->pdf->load_html($html);
			$this->pdf->render();
			$output = $this->pdf->output();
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
		$actor_name = '';
		if (!empty($this->current_vendor['name'])) {
			$actor_name = $this->current_vendor['name'];
		} elseif (!empty($this->current_vendor['business_name'])) {
			$actor_name = $this->current_vendor['business_name'];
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
