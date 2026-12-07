<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Vendor Product Reviews — common for all vendors (not feature-flagged).
 */
require_once(APPPATH . 'controllers/Vendor/Vendor_base.php');
class Reviews extends Vendor_base
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Product_reviews_model');
		$this->requireStaffModule('customers');
	}

	public function index()
	{
		if (!$this->Product_reviews_model->table_exists()) {
			show_error('Reviews table (tbl_rating) is not available. Run docs/_migrate_product_reviews.sql on this tenant DB.', 404);
		}

		$filters = array();
		foreach (array('status', 'product_type', 'search', 'rating') as $key) {
			$val = $this->input->get($key);
			if ($val !== null && $val !== '') {
				$filters[$key] = trim((string) $val);
			}
		}

		$per_page = 20;
		$page = max(1, (int) $this->input->get('page'));
		$offset = ($page - 1) * $per_page;

		$reviews = $this->Product_reviews_model->get_reviews($filters, $per_page, $offset);
		$total = $this->Product_reviews_model->get_total_reviews($filters);

		$data['title'] = 'Product Reviews - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['reviews'] = $reviews;
		$data['filters'] = $filters;
		$data['total'] = $total;
		$data['per_page'] = $per_page;
		$data['current_page'] = $page;
		$data['total_pages'] = (int) ceil($total / $per_page);
		$data['widget_layout'] = $this->Product_reviews_model->get_widget_layout();
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url('dashboard')),
			array('label' => 'Product Reviews', 'active' => true)
		);
		$data['content'] = $this->load->view('vendor/reviews/list', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	public function get_review($id)
	{
		$review = $this->Product_reviews_model->get_review($id);
		if (!$review) {
			$this->json_out(array('success' => false, 'message' => 'Not found'));
			return;
		}
		$this->json_out(array('success' => true, 'data' => $review));
	}

	public function search_products()
	{
		$q = $this->input->get('q');
		$rows = $this->Product_reviews_model->search_products($q, 25);
		$this->json_out(array('success' => true, 'data' => $rows));
	}

	public function save()
	{
		$id = (int) $this->input->post('id');
		$payload = array(
			'product_id' => (int) $this->input->post('product_id'),
			'product_type' => $this->input->post('product_type'),
			'prod_name' => $this->input->post('prod_name'),
			'cust_name' => $this->input->post('cust_name'),
			'cust_email' => $this->input->post('cust_email'),
			'cust_city' => $this->input->post('cust_city'),
			'rating' => $this->input->post('rating'),
			'rating_title' => $this->input->post('rating_title'),
			'rating_desc' => $this->input->post('rating_desc'),
			'rating_date' => $this->input->post('rating_date'),
			'rating_time' => $this->input->post('rating_time'),
			'is_verified' => $this->input->post('is_verified') ? 1 : 0,
			'is_global' => $this->input->post('is_global') ? 1 : 0,
			'status' => $this->input->post('status') ?: 'approved',
		);

		if ($payload['product_id'] <= 0 || trim($payload['cust_name']) === '' || trim($payload['rating_desc']) === '') {
			$this->json_out(array('success' => false, 'message' => 'Product, customer name and review text are required.'));
			return;
		}

		$images = array();
		if (!empty($_FILES['photos']['name']) && is_array($_FILES['photos']['name'])) {
			$images = $this->upload_review_photos();
		}

		if ($id > 0) {
			$ok = $this->Product_reviews_model->update_review($id, $payload, !empty($images) ? $images : null);
			$this->json_out(array('success' => $ok, 'message' => $ok ? 'Review updated' : 'Update failed', 'id' => $id));
			return;
		}

		$new_id = $this->Product_reviews_model->create_review($payload, $images);
		$this->json_out(array(
			'success' => $new_id > 0,
			'message' => $new_id > 0 ? 'Review added' : 'Create failed',
			'id' => $new_id
		));
	}

	public function update_status()
	{
		$id = (int) $this->input->post('id');
		$status = $this->input->post('status');
		$ok = $id > 0 ? $this->Product_reviews_model->update_status($id, $status) : false;
		$this->json_out(array('success' => $ok, 'message' => $ok ? 'Status updated' : 'Update failed'));
	}

	public function delete_review()
	{
		$id = (int) $this->input->post('id');
		$ok = $id > 0 ? $this->Product_reviews_model->delete_review($id) : false;
		$this->json_out(array('success' => $ok, 'message' => $ok ? 'Deleted' : 'Delete failed'));
	}

	public function save_settings()
	{
		$layout = $this->input->post('widget_layout');
		$vendor_id = isset($this->current_vendor['id']) ? (int) $this->current_vendor['id'] : 0;
		$ok = $this->Product_reviews_model->save_widget_layout($layout, $vendor_id);
		$this->json_out(array('success' => $ok, 'message' => $ok ? 'Settings saved' : 'Save failed'));
	}

	private function upload_review_photos()
	{
		$paths = array();
		$upload_path = FCPATH . 'uploads/reviews/';
		if (!is_dir($upload_path)) {
			@mkdir($upload_path, 0755, true);
		}

		$count = count($_FILES['photos']['name']);
		for ($i = 0; $i < $count; $i++) {
			if (empty($_FILES['photos']['name'][$i]) || (int) $_FILES['photos']['error'][$i] !== UPLOAD_ERR_OK) {
				continue;
			}
			$_FILES['photo_one'] = array(
				'name' => $_FILES['photos']['name'][$i],
				'type' => $_FILES['photos']['type'][$i],
				'tmp_name' => $_FILES['photos']['tmp_name'][$i],
				'error' => $_FILES['photos']['error'][$i],
				'size' => $_FILES['photos']['size'][$i],
			);
			$config = array(
				'upload_path' => $upload_path,
				'allowed_types' => 'jpg|jpeg|png|webp|gif',
				'max_size' => 4096,
				'encrypt_name' => true,
			);
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			if ($this->upload->do_upload('photo_one')) {
				$info = $this->upload->data();
				$paths[] = 'uploads/reviews/' . $info['file_name'];
			}
		}
		return $paths;
	}

	private function json_out($payload)
	{
		$this->output->set_content_type('application/json')->set_output(json_encode($payload));
	}
}
