<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/Vendor/Vendor_base.php';

/**
 * Year Rollover / Carry Forward Controller
 *
 * Allows vendors on a new accounting period to easily select and carry forward
 * Booksets, Uniforms, and Shoes from the previous period while keeping
 * physical product inventory continuous.
 */
class Year_rollover extends Vendor_base
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Vendor_site_settings_model');
	}

	/**
	 * Step-by-step Carry Forward Wizard page
	 */
	public function index()
	{
		$target = $this->current_period;
		$source = $this->Vendor_site_settings_model->previous_period_info($target);
		$src_key = $source['period_key'];
		$tgt_key = $target['period_key'];

		$booksets = array();
		$carried_booksets = array();
		if ($this->db->table_exists('erp_booksets') && $this->db->field_exists('accounting_period', 'erp_booksets')) {
			$carried_rows = $this->db->select('carried_from_id')
				->from('erp_booksets')
				->where('accounting_period', $tgt_key)
				->where('carried_from_id IS NOT NULL', null, false)
				->get()->result_array();
			foreach ($carried_rows as $cr) {
				$carried_booksets[(int)$cr['carried_from_id']] = true;
			}

			$this->db->select('bs.id, bs.bookset_name, bs.status, bs.total_packages, s.school_name, b.board_name, g.name AS grade_name');
			$this->db->from('erp_booksets bs');
			$this->db->join('erp_schools s', 's.id = bs.school_id', 'left');
			$this->db->join('erp_school_boards b', 'b.id = bs.board_id', 'left');
			$this->db->join('erp_textbook_grades g', 'g.id = bs.grade_id', 'left');
			$this->db->where('bs.accounting_period', $src_key);
			$this->db->order_by('s.school_name', 'ASC');
			$this->db->order_by('bs.id', 'ASC');
			$booksets = $this->db->get()->result_array();
		}

		$uniforms = array();
		$shoes = array();
		$carried_uniforms = array();
		if ($this->db->table_exists('erp_uniforms') && $this->db->field_exists('accounting_period', 'erp_uniforms')) {
			$carried_u_rows = $this->db->select('carried_from_id')
				->from('erp_uniforms')
				->where('accounting_period', $tgt_key)
				->where('carried_from_id IS NOT NULL', null, false)
				->get()->result_array();
			foreach ($carried_u_rows as $cr) {
				$carried_uniforms[(int)$cr['carried_from_id']] = true;
			}

			$this->db->select('u.id, u.product_name, u.product_kind, u.gender, u.price, u.status, s.school_name, ut.name AS type_name');
			$this->db->from('erp_uniforms u');
			$this->db->join('erp_schools s', 's.id = u.school_id', 'left');
			$this->db->join('erp_uniform_types ut', 'ut.id = u.uniform_type_id', 'left');
			$this->db->where('u.accounting_period', $src_key);
			$this->db->order_by('s.school_name', 'ASC');
			$this->db->order_by('u.product_name', 'ASC');
			$rows = $this->db->get()->result_array();
			foreach ($rows as $r) {
				if (isset($r['product_kind']) && $r['product_kind'] === 'shoe') {
					$shoes[] = $r;
				} else {
					$uniforms[] = $r;
				}
			}
		}

		$data = array(
			'title' => 'Carry Forward Catalog - ' . $target['label'],
			'current_vendor' => $this->current_vendor,
			'vendor_domain' => $this->getVendorDomainForUrl(),
			'source_period' => $source,
			'target_period' => $target,
			'booksets' => $booksets,
			'uniforms' => $uniforms,
			'shoes' => $shoes,
			'carried_booksets' => $carried_booksets,
			'carried_uniforms' => $carried_uniforms,
			'breadcrumb' => array(
				array('label' => 'Dashboard', 'url' => base_url('dashboard')),
				array('label' => 'Carry Forward (' . $target['label'] . ')', 'active' => true),
			),
		);
		$data['content'] = $this->load->view('vendor/year_rollover/index', $data, TRUE);
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Execute cloning of selected Booksets, Uniforms, and Shoes into the current period.
	 */
	public function execute()
	{
		if ($this->input->method() !== 'post') {
			redirect('year-rollover');
			return;
		}

		$target = $this->current_period;
		$source = $this->Vendor_site_settings_model->previous_period_info($target);
		$src_key = $source['period_key'];
		$tgt_key = $target['period_key'];

		$bookset_ids = $this->input->post('bookset_ids');
		$uniform_ids = $this->input->post('uniform_ids');
		$shoe_ids = $this->input->post('shoe_ids');

		$bookset_ids = is_array($bookset_ids) ? array_values(array_unique(array_map('intval', $bookset_ids))) : array();
		$uniform_ids = is_array($uniform_ids) ? array_values(array_unique(array_map('intval', $uniform_ids))) : array();
		$shoe_ids = is_array($shoe_ids) ? array_values(array_unique(array_map('intval', $shoe_ids))) : array();

		$cloned_booksets = 0;
		$cloned_uniforms = 0;
		$cloned_shoes = 0;

		$this->db->trans_start();

		foreach ($bookset_ids as $old_id) {
			if ($old_id > 0 && $this->_clone_bookset($old_id, $tgt_key)) {
				$cloned_booksets++;
			}
		}

		foreach ($uniform_ids as $old_id) {
			if ($old_id > 0 && $this->_clone_uniform_or_shoe($old_id, $tgt_key)) {
				$cloned_uniforms++;
			}
		}

		foreach ($shoe_ids as $old_id) {
			if ($old_id > 0 && $this->_clone_uniform_or_shoe($old_id, $tgt_key)) {
				$cloned_shoes++;
			}
		}

		$summary = array(
			'booksets' => $cloned_booksets,
			'uniforms' => $cloned_uniforms,
			'shoes' => $cloned_shoes,
		);
		$actor_id = !empty($this->current_vendor['id']) ? (int)$this->current_vendor['id'] : 0;

		$this->db->replace('vendor_year_rollovers', array(
			'period_key' => $tgt_key,
			'source_period_key' => $src_key,
			'status' => 'completed',
			'summary_json' => json_encode($summary),
			'completed_by' => $actor_id,
			'completed_at' => date('Y-m-d H:i:s'),
		));

		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			$this->session->set_flashdata('error', 'Carry forward failed. Please try again.');
			redirect('year-rollover');
			return;
		}

		$this->session->set_flashdata(
			'success',
			"Carried forward {$cloned_booksets} bookset(s), {$cloned_uniforms} uniform(s), and {$cloned_shoes} shoe(s) into {$target['label']}."
		);
		redirect('dashboard');
	}

	/**
	 * Skip carry-forward for the current period (starts fresh; can still be opened later).
	 */
	public function skip()
	{
		$target = $this->current_period;
		$source = $this->Vendor_site_settings_model->previous_period_info($target);
		$actor_id = !empty($this->current_vendor['id']) ? (int)$this->current_vendor['id'] : 0;

		if ($this->db->table_exists('vendor_year_rollovers')) {
			$this->db->replace('vendor_year_rollovers', array(
				'period_key' => $target['period_key'],
				'source_period_key' => $source['period_key'],
				'status' => 'skipped',
				'summary_json' => json_encode(array('booksets' => 0, 'uniforms' => 0, 'shoes' => 0)),
				'completed_by' => $actor_id,
				'completed_at' => date('Y-m-d H:i:s'),
			));
		}

		$this->session->set_flashdata('info', 'Started fresh for ' . $target['label'] . '. You can still carry forward items anytime from the Year menu.');
		redirect('dashboard');
	}

	/**
	 * Deep-clone a bookset + its packages + package products into $target_period.
	 */
	private function _clone_bookset($old_id, $target_period)
	{
		if (!$this->db->table_exists('erp_booksets')) {
			return false;
		}
		// Idempotency guard
		$exists = $this->db->select('id')
			->from('erp_booksets')
			->where('accounting_period', $target_period)
			->where('carried_from_id', $old_id)
			->limit(1)->get()->row_array();
		if (!empty($exists)) {
			return false;
		}

		$row = $this->db->where('id', $old_id)->get('erp_booksets')->row_array();
		if (empty($row)) {
			return false;
		}
		unset($row['id']);
		$row['accounting_period'] = $target_period;
		$row['carried_from_id'] = $old_id;
		$row['created_at'] = date('Y-m-d H:i:s');
		$row['updated_at'] = date('Y-m-d H:i:s');
		if (!empty($row['slug'])) {
			$row['slug'] = $row['slug'] . '-' . strtolower(preg_replace('/[^A-Za-z0-9]/', '', $target_period));
		}

		$this->db->insert('erp_booksets', $row);
		$new_bs_id = (int)$this->db->insert_id();
		if ($new_bs_id <= 0) {
			return false;
		}

		if ($this->db->table_exists('erp_bookset_packages')) {
			$pkgs = $this->db->where('bookset_id', $old_id)->get('erp_bookset_packages')->result_array();
			foreach ($pkgs as $pkg) {
				$old_pkg_id = (int)$pkg['id'];
				unset($pkg['id']);
				$pkg['bookset_id'] = $new_bs_id;
				if (isset($pkg['created_at'])) $pkg['created_at'] = date('Y-m-d H:i:s');
				if (isset($pkg['updated_at'])) $pkg['updated_at'] = date('Y-m-d H:i:s');
				$this->db->insert('erp_bookset_packages', $pkg);
				$new_pkg_id = (int)$this->db->insert_id();

				if ($new_pkg_id > 0 && $this->db->table_exists('erp_bookset_package_products')) {
					$prods = $this->db->where('package_id', $old_pkg_id)->get('erp_bookset_package_products')->result_array();
					foreach ($prods as $p) {
						unset($p['id']);
						$p['package_id'] = $new_pkg_id;
						if (isset($p['created_at'])) $p['created_at'] = date('Y-m-d H:i:s');
						if (isset($p['updated_at'])) $p['updated_at'] = date('Y-m-d H:i:s');
						$this->db->insert('erp_bookset_package_products', $p);
					}
				}
			}
		}

		return true;
	}

	/**
	 * Deep-clone a uniform or shoe + its size prices + images into $target_period.
	 */
	private function _clone_uniform_or_shoe($old_id, $target_period)
	{
		if (!$this->db->table_exists('erp_uniforms')) {
			return false;
		}
		$exists = $this->db->select('id')
			->from('erp_uniforms')
			->where('accounting_period', $target_period)
			->where('carried_from_id', $old_id)
			->limit(1)->get()->row_array();
		if (!empty($exists)) {
			return false;
		}

		$row = $this->db->where('id', $old_id)->get('erp_uniforms')->row_array();
		if (empty($row)) {
			return false;
		}
		unset($row['id']);
		$row['accounting_period'] = $target_period;
		$row['carried_from_id'] = $old_id;
		$row['created_at'] = date('Y-m-d H:i:s');
		$row['updated_at'] = date('Y-m-d H:i:s');
		if (!empty($row['slug'])) {
			$row['slug'] = $row['slug'] . '-' . strtolower(preg_replace('/[^A-Za-z0-9]/', '', $target_period));
		}

		$this->db->insert('erp_uniforms', $row);
		$new_id = (int)$this->db->insert_id();
		if ($new_id <= 0) {
			return false;
		}

		if ($this->db->table_exists('erp_uniform_size_prices')) {
			$prices = $this->db->where('uniform_id', $old_id)->get('erp_uniform_size_prices')->result_array();
			foreach ($prices as $pr) {
				unset($pr['id']);
				$pr['uniform_id'] = $new_id;
				if (isset($pr['created_at'])) $pr['created_at'] = date('Y-m-d H:i:s');
				if (isset($pr['updated_at'])) $pr['updated_at'] = date('Y-m-d H:i:s');
				$this->db->insert('erp_uniform_size_prices', $pr);
			}
		}

		if ($this->db->table_exists('erp_uniform_images')) {
			$imgs = $this->db->where('uniform_id', $old_id)->get('erp_uniform_images')->result_array();
			foreach ($imgs as $im) {
				unset($im['id']);
				$im['uniform_id'] = $new_id;
				if (isset($im['created_at'])) $im['created_at'] = date('Y-m-d H:i:s');
				$this->db->insert('erp_uniform_images', $im);
			}
		}

		return true;
	}
}
