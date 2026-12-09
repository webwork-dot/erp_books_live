<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Uniforms Controller
 *
 * Handles uniform management for vendors
 *
 * @package		ERP
 * @subpackage	Controllers
 * @category	Controllers
 * @author		ERP Team
 */

// Load base controller
require_once(APPPATH . 'controllers/Vendor/Vendor_base.php');

class Uniforms extends Vendor_base
{
	/** @var string Catalog discriminator stored on erp_uniforms.product_kind */
	protected $product_kind = 'uniform';
	/** @var string URL prefix without trailing slash */
	protected $route_base = 'products/uniforms';
	protected $entity_singular = 'Uniform';
	protected $entity_plural = 'Uniforms';
	protected $feature_slug = 'uniforms';
	protected $unified_type = 'uniform';

	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Uniform_model');
		$this->load->model('Product_model');
		$this->load->model('School_model');
		$this->load->model('Branch_model');
		$this->load->model('School_board_model');
		$this->load->model('Location_model');
		$this->load->model('House_model');
		$this->load->library('form_validation');
		$this->load->library('upload');
		$this->requireStaffModule('products');
	}

	protected function catalog_url($suffix = '')
	{
		$suffix = ltrim((string) $suffix, '/');
		return base_url($suffix === '' ? $this->route_base : $this->route_base . '/' . $suffix);
	}

	protected function catalog_domain_url($suffix = '')
	{
		$suffix = ltrim((string) $suffix, '/');
		$path = $suffix === '' ? $this->route_base : $this->route_base . '/' . $suffix;
		$domain = isset($this->current_vendor['domain']) ? (string) $this->current_vendor['domain'] : '';
		if ($domain === '') {
			return base_url($path);
		}
		return base_url(rtrim($domain, '/') . '/' . $path);
	}

	protected function with_catalog_view_data(array $data)
	{
		$data['catalog_base'] = $this->route_base;
		$data['product_kind'] = $this->product_kind;
		$data['entity_singular'] = $this->entity_singular;
		$data['entity_plural'] = $this->entity_plural;
		$data['type_label'] = $this->entity_singular . ' Type';
		return $data;
	}

	protected function assert_catalog_item($row)
	{
		if (empty($row)) {
			return FALSE;
		}
		if (!$this->db->field_exists('product_kind', 'erp_uniforms')) {
			return TRUE;
		}
		$kind = isset($row['product_kind']) ? (string) $row['product_kind'] : 'uniform';
		return $kind === $this->product_kind;
	}

	/**
	 * List all uniforms
	 *
	 * @return	void
	 */
	public function index()
	{
		// Filters
		$filters = array();
		if ($this->input->get('status')) {
			$filters['status'] = $this->input->get('status');
		}
		if ($this->input->get('school_id')) {
			$filters['school_id'] = $this->input->get('school_id');
		}
		if ($this->input->get('search')) {
			$filters['search'] = $this->input->get('search');
		}
		if ($this->input->get('uniform_type_id')) {
			$filters['uniform_type_id'] = $this->input->get('uniform_type_id');
		}
		if ($this->input->get('board_id')) {
			$filters['board_id'] = $this->input->get('board_id');
		}
		if ($this->input->get('material_id')) {
			$filters['material_id'] = $this->input->get('material_id');
		}
		if ($this->input->get('gender')) {
			$filters['gender'] = $this->input->get('gender');
		}
		if ($this->input->get('branch_id')) {
			$filters['branch_id'] = $this->input->get('branch_id');
		}
		if ($this->input->get('house_id')) {
			$filters['house_id'] = $this->input->get('house_id');
		}
		$filters['product_kind'] = $this->product_kind;

		// Pagination
		$per_page = 10;
		$page = (int) $this->input->get('page');
		if ($page < 1)
			$page = 1;
		$offset = ($page - 1) * $per_page;

		// Scope to active accounting period
		$filters['accounting_period'] = $this->getActivePeriodKey();

		// Get total count for pagination
		$total_uniforms = $this->Uniform_model->getTotalUniformsByVendor($this->current_vendor['id'], $filters);

		// Get uniforms with pagination
		$uniforms = $this->Uniform_model->getUniformsByVendor($this->current_vendor['id'], $filters, $per_page, $offset);

		$uniform_stock_map = array();
		if ($this->db->table_exists('inventory_stock_snapshot') && $this->db->table_exists('inventory_locations')) {
			$location_row = $this->db->select('id')->from('inventory_locations')->where('location_type', 'admin')->where('location_ref_id', 0)->limit(1)->get()->row_array();
			if (!empty($location_row['id']) && !empty($uniforms)) {
				$uniform_ids = array();
				foreach ($uniforms as $urow) {
					$uniform_ids[] = (int)$urow['id'];
				}
				$uniform_ids = array_values(array_unique($uniform_ids));
				if (!empty($uniform_ids)) {
					$stock_rows = $this->db
						->select('item_ref_id, SUM(qty_available) AS total_qty')
						->from('inventory_stock_snapshot')
						->where('location_id', (int)$location_row['id'])
						->where('item_type', 'uniform')
						->where_in('item_ref_id', $uniform_ids)
						->group_by('item_ref_id')
						->get()
						->result_array();
					foreach ($stock_rows as $srow) {
						$uniform_stock_map[(int)$srow['item_ref_id']] = (float)$srow['total_qty'];
					}
				}
			}
		}

		// Enhance uniforms data with images and size prices
		foreach ($uniforms as &$uniform) {
			$uniform['current_stock_qty'] = isset($uniform_stock_map[(int)$uniform['id']]) ? (float)$uniform_stock_map[(int)$uniform['id']] : 0.0;
			// Get main image (is_main = 1), fallback to first image if no main image is set
			$this->db->select('image_path');
			$this->db->from('erp_uniform_images');
			$this->db->where('uniform_id', $uniform['id']);
			$this->db->where('is_main', 1);
			$this->db->limit(1);
			$img_query = $this->db->get();

			if ($img_query->num_rows() > 0) {
				$uniform['thumbnail'] = $img_query->row()->image_path;
			} else {
				// If no main image found, use first image by order
				$this->db->select('image_path');
				$this->db->from('erp_uniform_images');
				$this->db->where('uniform_id', $uniform['id']);
				$this->db->order_by('image_order', 'ASC');
				$this->db->limit(1);
				$img_query = $this->db->get();
				$uniform['thumbnail'] = ($img_query->num_rows() > 0) ? $img_query->row()->image_path : NULL;
			}

			// Get size prices
			$size_prices = $this->Uniform_model->getUniformSizePrices($uniform['id']);
			$uniform['size_prices'] = $size_prices;

			// Calculate price range if size prices exist
			if (!empty($size_prices)) {
				$mrp_values = array();
				$selling_price_values = array();
				foreach ($size_prices as $sp) {
					if (!empty($sp['mrp']))
						$mrp_values[] = (float) $sp['mrp'];
					if (!empty($sp['selling_price']))
						$selling_price_values[] = (float) $sp['selling_price'];
				}
				$uniform['min_mrp'] = !empty($mrp_values) ? min($mrp_values) : NULL;
				$uniform['max_mrp'] = !empty($mrp_values) ? max($mrp_values) : NULL;
				$uniform['min_selling_price'] = !empty($selling_price_values) ? min($selling_price_values) : NULL;
				$uniform['max_selling_price'] = !empty($selling_price_values) ? max($selling_price_values) : NULL;
			}
		}
		unset($uniform); // Break reference

		$data['uniforms'] = $uniforms;
		$data['total_uniforms'] = $total_uniforms;
		$data['per_page'] = $per_page;
		$data['current_page'] = $page;
		$data['total_pages'] = ceil($total_uniforms / $per_page);

		// Get filter dropdown data
		$data['schools'] = $this->School_model->getSchoolsByVendor($this->current_vendor['id']);
		$data['uniform_types'] = $this->Uniform_model->getAllUniformTypes($this->product_kind);
		$data['materials'] = $this->Uniform_model->getAllMaterials();
		$data['boards'] = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);

		// Get branches for filter (all branches for the vendor)
		$this->load->model('Branch_model');
		$data['branches'] = $this->Branch_model->getBranchesByVendor($this->current_vendor['id']);
		$data['houses']   = $this->House_model->getAllHouses();

		$data['title'] = 'Manage ' . $this->entity_plural;
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		$data['filters'] = $filters;
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'url' => base_url($this->current_vendor['domain'] . '/dashboard')),
			array('label' => $this->entity_plural, 'active' => true)
		);

		// Load content view
		$data = $this->with_catalog_view_data($data);
		$data['content'] = $this->load->view('vendor/uniforms/index', $data, TRUE);

		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Add new uniform
	 *
	 * @return	void
	 */
	public function add()
	{
		// Set validation rules
		$this->form_validation->set_rules('uniform_type_id', 'Uniform Type', 'required|integer');
		$this->form_validation->set_rules('school_id', 'School', 'required|integer');
		$this->form_validation->set_rules('board_id', 'Board', 'required|integer');
		$this->form_validation->set_rules('product_name', 'Product Name', 'required|trim');
		$this->form_validation->set_rules('min_quantity', 'Min Quantity', 'required|integer|greater_than[0]');
		$this->form_validation->set_rules('material_id', 'Material', 'integer');
		$this->form_validation->set_rules('product_description', 'Product Description', 'trim');
		$this->form_validation->set_rules('gst_percentage', 'GST (%)', 'required|numeric');

		if ($this->form_validation->run() == FALSE) {
			// Get dropdown data
			$data['uniform_types'] = $this->Uniform_model->getAllUniformTypes($this->product_kind);
			$data['materials'] = $this->Uniform_model->getAllMaterials();
			$data['schools'] = $this->School_model->getSchoolsByVendor($this->current_vendor['id']);
			$data['boards'] = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);
			$data['size_charts'] = $this->Uniform_model->getSizeChartsByVendor($this->current_vendor['id'], $this->product_kind);
			$data['master_size_charts'] = $this->Uniform_model->getMasterSizeChartsByVendor($this->current_vendor['id'], NULL, $this->product_kind);
			$data['classes'] = $this->Uniform_model->getAllClasses();
			$data['houses'] = $this->House_model->getAllHouses();

			$data['title'] = 'Add New ' . $this->entity_singular;
			$data['current_vendor'] = $this->current_vendor;
			$data['vendor_domain'] = $this->getVendorDomainForUrl();
			$data['breadcrumb'] = array(
				array('label' => $this->entity_plural, 'url' => $this->catalog_domain_url()),
				array('label' => 'Add', 'active' => true)
			);

			// Load content view
			$data = $this->with_catalog_view_data($data);
			$data['content'] = $this->load->view('vendor/uniforms/add', $data, TRUE);

			// Load main layout
			$this->load->view('vendor/layouts/index_template', $data);
		} else {

			$commission_type = $this->input->post('school_commission_type');
			$commission_value = $this->input->post('school_commission_value');

			if (!in_array($commission_type, ['fixed', 'percentage'])) {
				$commission_type = NULL;
				$commission_value = NULL;
			}
			// Process form
			$raw_house_ids = $this->input->post('house_ids');
			$house_ids_str = NULL;
			if (!empty($raw_house_ids) && is_array($raw_house_ids)) {
				$house_ids_str = implode(',', array_filter(array_map('intval', $raw_house_ids)));
			}

			$uniform_data = array(
				'vendor_id' => $this->current_vendor['id'],
				'uniform_type_id' => $this->input->post('uniform_type_id'),
				'school_id' => $this->input->post('school_id'),
				'branch_id' => $this->input->post('branch_id') ? (int) $this->input->post('branch_id') : NULL,
				'board_id' => $this->input->post('board_id'),
				'gender' => $this->input->post('gender') ? implode(',', array_intersect($this->input->post('gender'), ['male', 'female', 'unisex'])) : NULL,
				'color' => $this->input->post('color'),
				'house_ids' => $house_ids_str,
				'product_name' => $this->input->post('product_name'),
				'isbn' => $this->input->post('isbn'),
				'min_quantity' => $this->input->post('min_quantity'),
				'days_to_exchange' => $this->input->post('days_to_exchange') ? (int) $this->input->post('days_to_exchange') : NULL,
				'material_id' => $this->input->post('material_id') ? (int) $this->input->post('material_id') : NULL,
				'product_origin' => $this->input->post('product_origin'),
				'uniform_tag' => $this->input->post('uniform_tag') ? implode(',', array_intersect($this->input->post('uniform_tag'), ['regular', 'PT'])) : 'regular',
				'product_description' => $this->input->post('product_description'),
				'manufacturer_details' => $this->input->post('manufacturer_details'),
				'packer_details' => $this->input->post('packer_details'),
				'customer_details' => $this->input->post('customer_details'),
				'price' => $this->input->post('price') ? (float) $this->input->post('price') : NULL,
				'size_chart_id' => $this->input->post('size_chart_id') ? (int) $this->input->post('size_chart_id') : NULL,
				'size_id' => $this->input->post('size_id') ? (int) $this->input->post('size_id') : NULL,
				'packaging_length' => $this->input->post('packaging_length') ? (float) $this->input->post('packaging_length') : NULL,
				'packaging_width' => $this->input->post('packaging_width') ? (float) $this->input->post('packaging_width') : NULL,
				'packaging_height' => $this->input->post('packaging_height') ? (float) $this->input->post('packaging_height') : NULL,
				'packaging_weight' => $this->input->post('packaging_weight') ? (float) $this->input->post('packaging_weight') : NULL,
				'tax' => $this->input->post('tax') ? (float) $this->input->post('tax') : NULL,
				'gst_percentage' => $this->input->post('gst_percentage'),
				'hsn' => $this->input->post('hsn'),
				'meta_title' => $this->input->post('meta_title'),
				'meta_keywords' => $this->input->post('meta_keywords'),
				'meta_description' => $this->input->post('meta_description'),
				'school_commission_type' => $commission_type,
				'school_commission_value' => $commission_value,
				'class_id' => $this->input->post('class_ids') ? implode(',', $this->input->post('class_ids')) : NULL,
				'status' => $this->input->post('status') ? $this->input->post('status') : 'active',
				'is_individual' => $this->input->post('is_individual') ? 1 : 0,
				'is_set' => $this->input->post('is_set') ? 1 : 0
			);

			if ($this->db->field_exists('master_size_chart_id', 'erp_uniforms')) {
				$uniform_data['master_size_chart_id'] = $this->validatedMasterSizeChartId($this->input->post('master_size_chart_id'));
			}
			if ($this->db->field_exists('product_kind', 'erp_uniforms')) {
				$uniform_data['product_kind'] = $this->product_kind;
			}
			if ($this->db->field_exists('accounting_period', 'erp_uniforms')) {
				$uniform_data['accounting_period'] = $this->getActivePeriodKey();
			}

			$uniform_id = $this->Uniform_model->createUniform($uniform_data);

			if ($uniform_id) {
				$this->Product_model->create_product($this->buildUnifiedUniformPayload($uniform_data, $uniform_id));

				// Handle image uploads
				$this->handleImageUploads($uniform_id);

				// Slug
				$slug = slugify($uniform_data['product_name']) . '-' . $uniform_id;
				$this->Uniform_model->updateUniform($uniform_id, array('slug' => $slug));

				// Save size prices if provided
				$size_prices_json = $this->input->post('size_prices_json');
				if (!empty($size_prices_json)) {
					$size_prices = json_decode($size_prices_json, TRUE);
				} else {
					$size_prices = $this->input->post('size_prices');
				}
				if (!is_array($size_prices)) {
					$size_prices = array();
				}

				// Filter posted size_prices to only sizes belonging to selected size chart
				$selected_chart_id = $uniform_data['size_chart_id'];
				if (!empty($selected_chart_id)) {
					$allowed_sizes = $this->Uniform_model->getSizesBySizeChart($selected_chart_id);
					$allowed_size_ids = array();
					foreach ($allowed_sizes as $s) {
						if (isset($s['id'])) {
							$allowed_size_ids[(int) $s['id']] = true;
						}
					}

					$filtered = array();
					foreach ($size_prices as $class_id => $sizes_arr) {
						if (!is_array($sizes_arr)) {
							continue;
						}
						foreach ($sizes_arr as $size_id => $row) {
							if (!is_array($row)) {
								continue;
							}
							$size_id = isset($row['size_id']) ? (int) $row['size_id'] : (int) $size_id;
							$class_id_val = isset($row['class_id']) ? (int) $row['class_id'] : (int) $class_id;
							if ($size_id > 0 && isset($allowed_size_ids[$size_id])) {
								$filtered[$class_id_val][$size_id] = $row;
							}
						}
					}
					$size_prices = $filtered;
				} else {
					// No chart selected: do not persist size-wise prices
					$size_prices = array();
				}

				$this->Uniform_model->saveUniformSizePrices($uniform_id, $size_prices);

				$this->session->set_flashdata('success', $this->entity_singular . ' created successfully.');
				$this->load->helper('common');
				redirect($this->catalog_url());
			} else {
				$this->session->set_flashdata('error', 'Failed to create ' . strtolower($this->entity_singular) . '.');
				$this->load->helper('common');
				redirect($this->catalog_url('add'));
			}
		}
	}

	/**
	 * Edit uniform
	 *
	 * @param	int	$uniform_id	Uniform ID
	 * @return	void
	 */
	public function edit($uniform_id)
	{
		// Get uniform
		$uniform = $this->Uniform_model->getUniformById($uniform_id);

		if (!$uniform || $uniform['vendor_id'] != $this->current_vendor['id'] || !$this->assert_catalog_item($uniform)) {
			show_404();
		}

		// Set validation rules
		$this->form_validation->set_rules('uniform_type_id', $this->entity_singular . ' Type', 'required|integer');
		$this->form_validation->set_rules('school_id', 'School', 'required|integer');
		$this->form_validation->set_rules('board_id', 'Board', 'required|integer');
		$this->form_validation->set_rules('product_name', 'Product Name', 'required|trim');
		$this->form_validation->set_rules('min_quantity', 'Min Quantity', 'required|integer|greater_than[0]');
		$this->form_validation->set_rules('material_id', 'Material', 'integer');
		$this->form_validation->set_rules('product_description', 'Product Description', 'trim');
		$this->form_validation->set_rules('gst_percentage', 'GST (%)', 'required|numeric');

		if ($this->form_validation->run() == FALSE) {
			// Get dropdown data
			$data['uniform_types'] = $this->Uniform_model->getAllUniformTypes($this->product_kind);
			$data['materials'] = $this->Uniform_model->getAllMaterials();
			$data['schools'] = $this->School_model->getSchoolsByVendor($this->current_vendor['id']);
			$data['boards'] = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);
			$include_sc = isset($uniform['size_chart_id']) ? (int) $uniform['size_chart_id'] : NULL;
			$data['size_charts'] = $this->Uniform_model->getSizeChartsByVendor($this->current_vendor['id'], $this->product_kind, $include_sc ?: NULL);
			$include_msc = isset($uniform['master_size_chart_id']) ? (int) $uniform['master_size_chart_id'] : NULL;
			$data['master_size_charts'] = $this->Uniform_model->getMasterSizeChartsByVendor($this->current_vendor['id'], $include_msc ?: NULL, $this->product_kind);
			$data['classes'] = $this->Uniform_model->getAllClasses();
			$data['selected_classes'] = !empty($uniform['class_id']) ? explode(',', $uniform['class_id']) : array();
			$data['houses'] = $this->House_model->getAllHouses();
			$data['selected_houses'] = !empty($uniform['house_ids']) ? explode(',', $uniform['house_ids']) : array();

			// Get branches for selected school
			if ($uniform['school_id']) {
				$data['branches'] = $this->Branch_model->getBranchesByVendor($this->current_vendor['id'], array('school_id' => $uniform['school_id']));
			} else {
				$data['branches'] = array();
			}

			// Get boards for selected school
			if ($uniform['school_id']) {
				$school = $this->School_model->getSchoolById($uniform['school_id'], $this->current_vendor['id']);
				if ($school && !empty($school['school_board'])) {
					$board_ids = $this->School_model->getSchoolBoardIds($uniform['school_id']);
					$data['school_boards'] = array();
					foreach ($board_ids as $board_id) {
						foreach ($data['boards'] as $board) {
							if ($board['id'] == $board_id) {
								$data['school_boards'][] = $board;
								break;
							}
						}
					}
				} else {
					$data['school_boards'] = $data['boards'];
				}
			} else {
				$data['school_boards'] = $data['boards'];
			}

			// Get images
			$data['uniform_images'] = $this->Uniform_model->getUniformImages($uniform_id);

			// Get size prices
			$data['size_prices'] = $this->Uniform_model->getUniformSizePrices($uniform_id);

			$data['uniform'] = $uniform;
			$data['title'] = 'Edit ' . $this->entity_singular;
			$data['current_vendor'] = $this->current_vendor;
			$data['vendor_domain'] = $this->getVendorDomainForUrl();
			$data['breadcrumb'] = array(
				array('label' => $this->entity_plural, 'url' => $this->catalog_domain_url()),
				array('label' => 'Edit', 'active' => true)
			);

			// Load content view
			$data = $this->with_catalog_view_data($data);
			$data['content'] = $this->load->view('vendor/uniforms/edit', $data, TRUE);

			// Load main layout
			$this->load->view('vendor/layouts/index_template', $data);
		} else {
			$commission_type = $this->input->post('school_commission_type');
			$commission_value = $this->input->post('school_commission_value');

			if (!in_array($commission_type, ['fixed', 'percentage'])) {
				$commission_type = NULL;
				$commission_value = NULL;
			}
			// Process form
			$raw_house_ids_edit = $this->input->post('house_ids');
			$house_ids_str_edit = NULL;
			if (!empty($raw_house_ids_edit) && is_array($raw_house_ids_edit)) {
				$house_ids_str_edit = implode(',', array_filter(array_map('intval', $raw_house_ids_edit)));
			}

			// Decode posted size prices before building $uniform_data so missing size_chart dropdown options cannot wipe existing sizes
			$size_prices_json = $this->input->post('size_prices_json');
			if (!empty($size_prices_json)) {
				$size_prices = json_decode($size_prices_json, TRUE);
			} else {
				$size_prices = $this->input->post('size_prices');
			}
			if (!is_array($size_prices)) {
				$size_prices = array();
			}

			$posted_size_chart_id = $this->input->post('size_chart_id') ? (int) $this->input->post('size_chart_id') : NULL;
			if ($posted_size_chart_id === NULL && !empty($size_prices) && !empty($uniform['size_chart_id'])) {
				$posted_size_chart_id = (int) $uniform['size_chart_id'];
			}

			$preserved_slug = !empty($uniform['slug'])
				? $uniform['slug']
				: (slugify($this->input->post('product_name')) . '-' . $uniform_id);

			$uniform_data = array(
				'uniform_type_id' => $this->input->post('uniform_type_id'),
				'school_id' => $this->input->post('school_id'),
				'branch_id' => $this->input->post('branch_id') ? (int) $this->input->post('branch_id') : NULL,
				'board_id' => $this->input->post('board_id'),
				'gender' => $this->input->post('gender') ? implode(',', array_intersect($this->input->post('gender'), ['male', 'female', 'unisex'])) : NULL,
				'color' => $this->input->post('color'),
				'house_ids' => $house_ids_str_edit,
				'product_name' => $this->input->post('product_name'),
				'slug' => $preserved_slug,
				'isbn' => $this->input->post('isbn'),
				'min_quantity' => $this->input->post('min_quantity'),
				'days_to_exchange' => $this->input->post('days_to_exchange') ? (int) $this->input->post('days_to_exchange') : NULL,
				'material_id' => $this->input->post('material_id') ? (int) $this->input->post('material_id') : NULL,
				'product_origin' => $this->input->post('product_origin'),
				'uniform_tag' => $this->input->post('uniform_tag') ? implode(',', array_intersect($this->input->post('uniform_tag'), ['regular', 'PT'])) : 'regular',
				'product_description' => $this->input->post('product_description'),
				'manufacturer_details' => $this->input->post('manufacturer_details'),
				'packer_details' => $this->input->post('packer_details'),
				'customer_details' => $this->input->post('customer_details'),
				'price' => $this->input->post('price') ? (float) $this->input->post('price') : NULL,
				'size_chart_id' => $posted_size_chart_id,
				'size_id' => $this->input->post('size_id') ? (int) $this->input->post('size_id') : NULL,
				'packaging_length' => $this->input->post('packaging_length') ? (float) $this->input->post('packaging_length') : NULL,
				'packaging_width' => $this->input->post('packaging_width') ? (float) $this->input->post('packaging_width') : NULL,
				'packaging_height' => $this->input->post('packaging_height') ? (float) $this->input->post('packaging_height') : NULL,
				'packaging_weight' => $this->input->post('packaging_weight') ? (float) $this->input->post('packaging_weight') : NULL,
				'tax' => $this->input->post('tax') ? (float) $this->input->post('tax') : NULL,
				'gst_percentage' => $this->input->post('gst_percentage'),
				'hsn' => $this->input->post('hsn'),
				'meta_title' => $this->input->post('meta_title'),
				'meta_keywords' => $this->input->post('meta_keywords'),
				'meta_description' => $this->input->post('meta_description'),
				'school_commission_type' => $commission_type,
				'school_commission_value' => $commission_value,
				'class_id' => $this->input->post('class_ids') ? implode(',', $this->input->post('class_ids')) : NULL,
				'status' => $this->input->post('status') ? $this->input->post('status') : 'active',
				'is_individual' => $this->input->post('is_individual') ? 1 : 0,
				'is_set' => $this->input->post('is_set') ? 1 : 0
			);

			if ($this->db->field_exists('master_size_chart_id', 'erp_uniforms')) {
				$uniform_data['master_size_chart_id'] = $this->validatedMasterSizeChartId($this->input->post('master_size_chart_id'));
			}
			if ($this->db->field_exists('product_kind', 'erp_uniforms')) {
				$uniform_data['product_kind'] = $this->product_kind;
			}

			// Try to update uniform data (may return FALSE if no changes, which is OK)
			$update_result = $this->Uniform_model->updateUniform($uniform_id, $uniform_data);

			$unified = $this->Product_model->get_product_by_legacy('erp_uniforms', $uniform_id, $this->current_vendor['id']);
			if ($unified)
			{
				$this->Product_model->update_product($unified['id'], $this->buildUnifiedUniformPayload($uniform_data, $uniform_id, FALSE));
			}
			else
			{
				$this->Product_model->create_product($this->buildUnifiedUniformPayload($uniform_data, $uniform_id));
			}

			// Check if there are image updates to process
			$main_image_id = $this->input->post('main_image_id');
			$image_order = $this->input->post('image_order');
			$deleted_image_ids = $this->input->post('deleted_image_ids');
			$has_new_images = !empty($_FILES['images']['name'][0]);
			$has_image_updates = !empty($main_image_id) || !empty($image_order) || !empty($deleted_image_ids);

			// Process image updates (even if uniform data update returned FALSE - could be no data changes)
			$this->handleUniformImageUpdates($uniform_id);
			$this->handleImageUploads($uniform_id);

			// Filter posted size_prices to only sizes belonging to selected size chart
			$selected_chart_id = $uniform_data['size_chart_id'];
			if (!empty($selected_chart_id)) {
				$allowed_sizes = $this->Uniform_model->getSizesBySizeChart($selected_chart_id);
				$allowed_size_ids = array();
				foreach ($allowed_sizes as $s) {
					if (isset($s['id'])) {
						$allowed_size_ids[(int) $s['id']] = true;
					}
				}

				$filtered = array();
				foreach ($size_prices as $class_id => $sizes_arr) {
					if (!is_array($sizes_arr)) {
						continue;
					}
					foreach ($sizes_arr as $size_id => $row) {
						if (!is_array($row)) {
							continue;
						}
						$size_id = isset($row['size_id']) ? (int) $row['size_id'] : (int) $size_id;
						$class_id_val = isset($row['class_id']) ? (int) $row['class_id'] : (int) $class_id;
						if ($size_id > 0 && isset($allowed_size_ids[$size_id])) {
							$filtered[$class_id_val][$size_id] = $row;
						}
					}
				}
				$size_prices = $filtered;
			} else {
				// No chart selected: do not persist size-wise prices
				$size_prices = array();
			}

			$this->Uniform_model->saveUniformSizePrices($uniform_id, $size_prices);

			// Show success if uniform data was updated OR if image updates were processed
			if ($update_result || $has_image_updates || $has_new_images) {
				$this->session->set_flashdata('success', $this->entity_singular . ' updated successfully.');
				$this->load->helper('common');
				redirect($this->catalog_url());
			} else {
				// Only show error if no updates of any kind were detected
				$this->session->set_flashdata('error', 'No changes detected.');
				$this->load->helper('common');
				redirect($this->catalog_url('edit/' . $uniform_id));
			}
		}
	}

	/**
	 * Delete uniform
	 *
	 * @param	int	$uniform_id	Uniform ID
	 * @return	void
	 */
	public function delete($uniform_id)
	{
		$uniform = $this->Uniform_model->getUniformById($uniform_id);

		if (!$uniform || $uniform['vendor_id'] != $this->current_vendor['id'] || !$this->assert_catalog_item($uniform)) {
			show_404();
		}

		$unified = $this->Product_model->get_product_by_legacy('erp_uniforms', $uniform_id, $this->current_vendor['id']);
		if ($unified)
		{
			$this->Product_model->delete_product_images($unified['id'], $this->current_vendor['id']);
			$this->Product_model->delete_product($unified['id']);
		}

		if ($this->Uniform_model->deleteUniform($uniform_id)) {
			$this->session->set_flashdata('success', $this->entity_singular . ' deleted successfully.');
		} else {
			$this->session->set_flashdata('error', 'Failed to delete uniform.');
		}

		redirect($this->catalog_url());
	}

	/**
	 * Duplicate uniform with all related data
	 *
	 * Copies uniform, images, and size prices.
	 *
	 * @return	void
	 */
	public function duplicate_uniform()
	{
		$source_uniform_id = (int) $this->input->post('uniform_id');

		if ($source_uniform_id <= 0) {
			$this->session->set_flashdata('error', 'Invalid uniform selected for duplication.');
			redirect($this->catalog_url());
			return;
		}

		$source_uniform = $this->db
			->where('id', $source_uniform_id)
			->where('vendor_id', $this->current_vendor['id'])
			->get('erp_uniforms')
			->row_array();

		if (empty($source_uniform)) {
			$this->session->set_flashdata('error', $this->entity_singular . ' not found or unauthorized access.');
			redirect($this->catalog_url());
			return;
		}

		$this->config->load('upload');
		$uploadCfg = $this->config->item('uniform_upload');
		$vendor_folder = get_vendor_domain_folder();

		if (!is_array($uploadCfg) || empty($vendor_folder) || empty($uploadCfg['base_root'])) {
			$this->session->set_flashdata('error', 'Unable to prepare duplicate operation for this vendor.');
			redirect($this->catalog_url());
			return;
		}

		$this->db->trans_begin();

		$base_name = trim((string) $source_uniform['product_name']);
		if ($base_name === '') {
			$base_name = 'Uniform';
		}

		$new_uniform_data = $source_uniform;
		unset($new_uniform_data['id']);
		if (!$this->db->field_exists('master_size_chart_id', 'erp_uniforms')) {
			unset($new_uniform_data['master_size_chart_id']);
		}

		if (isset($new_uniform_data['created_at'])) {
			unset($new_uniform_data['created_at']);
		}
		if (isset($new_uniform_data['updated_at'])) {
			unset($new_uniform_data['updated_at']);
		}

		$new_uniform_data['product_name'] = $base_name . ' copy';
		$new_uniform_data['slug'] = slugify($new_uniform_data['product_name']) . '-tmp-' . time();

		$this->db->insert('erp_uniforms', $new_uniform_data);
		$new_uniform_id = (int) $this->db->insert_id();

		if ($new_uniform_id <= 0) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Failed to duplicate uniform.');
			redirect($this->catalog_url());
			return;
		}

		$this->db
			->where('id', $new_uniform_id)
			->update('erp_uniforms', array('slug' => slugify($new_uniform_data['product_name']) . '-' . $new_uniform_id));

		$source_size_prices = $this->db
			->where('uniform_id', $source_uniform_id)
			->get('erp_uniform_size_prices')
			->result_array();

		if (!empty($source_size_prices)) {
			$size_batch = array();
			foreach ($source_size_prices as $row) {
				unset($row['id']);
				$row['uniform_id'] = $new_uniform_id;
				$size_batch[] = $row;
			}

			if (!empty($size_batch)) {
				$this->db->insert_batch('erp_uniform_size_prices', $size_batch);
			}
		}

		$source_images = $this->db
			->where('uniform_id', $source_uniform_id)
			->order_by('image_order', 'ASC')
			->get('erp_uniform_images')
			->result_array();

		foreach ($source_images as $img) {
			$cloned_path = $this->cloneUniformImagePath($img['image_path'], $new_uniform_id, $uploadCfg, $vendor_folder);

			if ($cloned_path === false) {
				$this->db->trans_rollback();
				$this->session->set_flashdata('error', 'Failed to duplicate uniform image(s).');
				redirect($this->catalog_url());
				return;
			}

			$this->db->insert('erp_uniform_images', array(
				'uniform_id' => $new_uniform_id,
				'image_path' => $cloned_path,
				'image_order' => isset($img['image_order']) ? (int) $img['image_order'] : 0,
				'is_main' => !empty($img['is_main']) ? 1 : 0
			));
		}

		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Failed to duplicate uniform.');
			redirect($this->catalog_url());
			return;
		}

		$this->db->trans_commit();
		$this->session->set_flashdata('success', $this->entity_singular . ' duplicated successfully.');
		redirect($this->catalog_url('edit/' . $new_uniform_id));
	}

	/**
	 * Clone uniform image file and return new stored relative path.
	 *
	 * @param	string	$stored_path	Stored image path
	 * @param	int	$new_uniform_id	New uniform ID
	 * @param	array	$uploadCfg	Upload config
	 * @param	string	$vendor_folder	Vendor folder
	 * @return	string|false
	 */
	private function cloneUniformImagePath($stored_path, $new_uniform_id, $uploadCfg, $vendor_folder)
	{
		$stored_path = trim((string) $stored_path);

		if ($stored_path === '') {
			return $stored_path;
		}

		if (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0) {
			return $stored_path;
		}

		$relative_path = ltrim($stored_path, '/');
		$source_abs = rtrim($uploadCfg['base_root'], '/') . '/' . $vendor_folder . '/' . $relative_path;

		if (!is_file($source_abs)) {
			// Fall back to original path if source file is unavailable.
			return $stored_path;
		}

		$ext = strtolower(pathinfo($relative_path, PATHINFO_EXTENSION));
		$dir = dirname($relative_path);

		if ($dir === '.' || $dir === '') {
			$dir = 'uploads/uniforms/images/' . date('Y_m_d');
		}

		$new_file_name = 'uniform_' . $new_uniform_id . '_clone_' . uniqid();
		if ($ext !== '') {
			$new_file_name .= '.' . $ext;
		}

		$new_relative_path = trim($dir, '/') . '/' . $new_file_name;
		$target_abs = rtrim($uploadCfg['base_root'], '/') . '/' . $vendor_folder . '/' . $new_relative_path;

		$target_dir = dirname($target_abs);
		if (!is_dir($target_dir)) {
			if (!mkdir($target_dir, 0775, true) && !is_dir($target_dir)) {
				return false;
			}
		}

		if (!@copy($source_abs, $target_abs)) {
			return false;
		}

		return $new_relative_path;
	}

	/**
	 * Get branches by school (AJAX)
	 *
	 * @return	void
	 */
	public function get_branches()
	{
		header('Content-Type: application/json');

		$school_id = $this->input->get('school_id');

		if (empty($school_id)) {
			echo json_encode(array('status' => 'error', 'message' => 'School ID required'));
			return;
		}

		$branches = $this->Branch_model->getBranchesByVendor($this->current_vendor['id'], array('school_id' => $school_id));

		echo json_encode(array('status' => 'success', 'branches' => $branches));
	}

	/**
	 * Get boards by school (AJAX)
	 *
	 * @return	void
	 */
	public function get_boards()
	{
		header('Content-Type: application/json');

		$school_id = $this->input->get('school_id');

		if (empty($school_id)) {
			echo json_encode(array('status' => 'error', 'message' => 'School ID required'));
			return;
		}

		$school = $this->School_model->getSchoolById($school_id, $this->current_vendor['id']);

		if (!$school) {
			echo json_encode(array('status' => 'error', 'message' => 'School not found'));
			return;
		}

		$all_boards = $this->School_board_model->getBoardsByVendor($this->current_vendor['id']);

		// Get board IDs from mapping table
		$board_ids = $this->School_model->getSchoolBoardIds($school_id);

		if (!empty($board_ids)) {
			// Filter boards to only show those mapped to this school
			$school_boards = array();
			foreach ($board_ids as $board_id) {
				foreach ($all_boards as $board) {
					if ($board['id'] == $board_id) {
						$school_boards[] = $board;
						break;
					}
				}
			}
		} else {
			// If no boards mapped, show all boards for the vendor
			$school_boards = $all_boards;
		}

		echo json_encode(array('status' => 'success', 'boards' => $school_boards));
	}

	/**
	 * Add house (AJAX)
	 */
	public function add_house()
	{
		header('Content-Type: application/json');

		$name       = trim((string) $this->input->post('name'));
		$color_code = trim((string) $this->input->post('color_code'));

		if (empty($name)) {
			echo json_encode(array('status' => 'error', 'message' => 'House name is required'));
			return;
		}

		$data = array(
			'name'       => $name,
			'color_code' => $color_code ?: NULL,
			'status'     => 'active',
		);

		$house_id = $this->House_model->createHouse($data);

		if ($house_id) {
			echo json_encode(array('status' => 'success', 'id' => $house_id, 'name' => $name, 'color_code' => $color_code));
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Failed to create house'));
		}
	}

	/**
	 * Edit house (AJAX)
	 */
	public function edit_house()
	{
		header('Content-Type: application/json');

		$id         = (int) $this->input->post('id');
		$name       = trim((string) $this->input->post('name'));
		$color_code = trim((string) $this->input->post('color_code'));

		if ($id <= 0 || empty($name)) {
			echo json_encode(array('status' => 'error', 'message' => 'House ID and name are required'));
			return;
		}

		$data = array(
			'name'       => $name,
			'color_code' => $color_code ?: NULL,
		);

		if ($this->House_model->updateHouse($id, $data)) {
			echo json_encode(array('status' => 'success', 'id' => $id, 'name' => $name, 'color_code' => $color_code));
		} else {
			// May return false if nothing changed — still treat as success
			echo json_encode(array('status' => 'success', 'id' => $id, 'name' => $name, 'color_code' => $color_code));
		}
	}

	/**
	 * Get all houses (AJAX — for dropdown refresh)
	 */
	public function get_houses()
	{
		header('Content-Type: application/json');
		$houses = $this->House_model->getAllHouses();
		echo json_encode(array('status' => 'success', 'houses' => $houses));
	}

	public function add_class()
	{
		$this->load->model('Class_model');
		header('Content-Type: application/json');

		$name = $this->input->post('name');

		if (empty($name)) {
			echo json_encode(array('status' => 'error', 'message' => 'Class Name is required'));
			return;
		}

		$data = array(
			'class_name' => $name
		);

		$class_id = $this->Class_model->createClass($data);

		if ($class_id) {
			echo json_encode(array('status' => 'success', 'id' => $class_id, 'name' => $name));
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Failed to create class'));
		}
	}

	public function edit_class()
	{
		$this->load->model('Class_model');
		header('Content-Type: application/json');

		$id = $this->input->post('id');
		$name = $this->input->post('name');

		if (empty($id) || empty($name)) {
			echo json_encode(array('status' => 'error', 'message' => 'Class ID and Name are required'));
			return;
		}

		$data = array(
			'class_name' => $name
		);

		if ($this->Class_model->updateClass($id, $data)) {
			echo json_encode(array('status' => 'success', 'id' => $id, 'name' => $name));
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Failed to update class'));
		}
	}

	/**
	 * Add uniform type (AJAX)
	 *
	 * @return	void
	 */
	public function add_uniform_type()
	{
		header('Content-Type: application/json');

		$name = $this->input->post('name');

		if (empty($name)) {
			echo json_encode(array('status' => 'error', 'message' => 'Name is required'));
			return;
		}

		$this->Uniform_model->ensureUniformTypeProductKind();

		$kind = ($this->product_kind === 'shoe' || $this->product_kind === 'shoes') ? 'shoe' : 'uniform';
		$data = array(
			'name' => $name,
			'description' => $this->input->post('description'),
			'status' => 'active'
		);
		if ($this->db->field_exists('product_kind', 'erp_uniform_types')) {
			$data['product_kind'] = $kind;
		}

		$type_id = $this->Uniform_model->createUniformType($data);

		if ($type_id) {
			echo json_encode(array('status' => 'success', 'id' => $type_id, 'name' => $name));
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Failed to create ' . strtolower($this->entity_singular) . ' type'));
		}
	}

	/**
	 * Add material (AJAX)
	 *
	 * @return	void
	 */
	public function add_material()
	{
		header('Content-Type: application/json');

		$name = $this->input->post('name');

		if (empty($name)) {
			echo json_encode(array('status' => 'error', 'message' => 'Name is required'));
			return;
		}

		$data = array(
			'name' => $name,
			'description' => $this->input->post('description'),
			'status' => 'active'
		);

		$material_id = $this->Uniform_model->createMaterial($data);

		if ($material_id) {
			echo json_encode(array('status' => 'success', 'id' => $material_id, 'name' => $name));
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Failed to create material'));
		}
	}

	/**
	 * Add size chart (AJAX)
	 *
	 * @return	void
	 */
	public function add_size_chart()
	{
		header('Content-Type: application/json');

		$name = $this->input->post('name');
		$sizes = $this->input->post('sizes'); // Array of size names

		if (empty($name)) {
			echo json_encode(array('status' => 'error', 'message' => 'Size Chart Name is required'));
			return;
		}

		if (empty($sizes) || !is_array($sizes) || count($sizes) == 0) {
			echo json_encode(array('status' => 'error', 'message' => 'At least one size is required'));
			return;
		}

		$data = array(
			'vendor_id' => $this->current_vendor['id'],
			'name' => $name,
			'description' => $this->input->post('description'),
			'status' => 'active',
			'product_kind' => ($this->product_kind === 'shoe' || $this->product_kind === 'shoes') ? 'shoe' : 'uniform',
		);

		$size_chart_id = $this->Uniform_model->createSizeChart($data);

		if ($size_chart_id) {
			// Add sizes
			$sizes_added = $this->Uniform_model->addMultipleSizes($size_chart_id, $sizes);

			if ($sizes_added) {
				// Get all sizes for this chart
				$chart_sizes = $this->Uniform_model->getSizesBySizeChart($size_chart_id);

				echo json_encode(array(
					'status' => 'success',
					'id' => $size_chart_id,
					'name' => $name,
					'sizes' => $chart_sizes
				));
			} else {
				echo json_encode(array('status' => 'error', 'message' => 'Size chart created but failed to add sizes'));
			}
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Failed to create size chart'));
		}
	}

	/**
	 * Get sizes by size chart (AJAX)
	 *
	 * @return	void
	 */
	public function get_sizes()
	{
		header('Content-Type: application/json');

		// Accept both GET and POST requests to avoid CSRF issues for read-only operations
		$size_chart_id = $this->input->post('size_chart_id') ? $this->input->post('size_chart_id') : $this->input->get('size_chart_id');

		if (empty($size_chart_id)) {
			echo json_encode(array('status' => 'error', 'message' => 'Size Chart ID is required'));
			return;
		}

		// Verify the size chart belongs to this vendor + catalog kind
		$size_charts = $this->Uniform_model->getSizeChartsByVendor($this->current_vendor['id'], $this->product_kind, (int) $size_chart_id);
		$valid_chart = false;
		foreach ($size_charts as $chart) {
			if ($chart['id'] == $size_chart_id) {
				$valid_chart = true;
				break;
			}
		}

		if (!$valid_chart) {
			echo json_encode(array('status' => 'error', 'message' => 'Invalid size chart'));
			return;
		}

		$sizes = $this->Uniform_model->getSizesBySizeChart($size_chart_id);

		echo json_encode(array('status' => 'success', 'sizes' => $sizes));
	}

	/**
	 * Delete uniform image (AJAX)
	 *
	 * @param	int	$image_id	Image ID
	 * @return	void
	 */
	public function delete_image($image_id)
	{
		header('Content-Type: application/json');

		$image = $this->db->where('id', $image_id)->get('erp_uniform_images')->row_array();

		if (!$image) {
			echo json_encode(array('status' => 'error', 'message' => 'Image not found'));
			return;
		}

		$uniform = $this->Uniform_model->getUniformById($image['uniform_id']);

		if (!$uniform || $uniform['vendor_id'] != $this->current_vendor['id'] || !$this->assert_catalog_item($uniform)) {
			echo json_encode(array('status' => 'error', 'message' => 'Permission denied'));
			return;
		}

		// Delete file
		if (file_exists($image['image_path'])) {
			unlink($image['image_path']);
		}

		if ($this->Uniform_model->deleteUniformImage($image_id)) {
			echo json_encode(array('status' => 'success', 'message' => 'Image deleted successfully'));
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Failed to delete image'));
		}
	}

	/**
	 * Resolve master size chart FK: must belong to current vendor.
	 *
	 * @param	mixed	$raw	POST value
	 * @return	int|null
	 */
	private function validatedMasterSizeChartId($raw)
	{
		if (!$this->db->table_exists('erp_master_size_charts') || !$this->db->field_exists('master_size_chart_id', 'erp_uniforms')) {
			return NULL;
		}
		if ($raw === NULL || $raw === '') {
			return NULL;
		}
		$id = (int) $raw;
		if ($id <= 0) {
			return NULL;
		}
		$this->load->model('Master_size_chart_model');
		$this->Master_size_chart_model->ensureProductKindColumn();
		$kind = ($this->product_kind === 'shoe' || $this->product_kind === 'shoes') ? 'shoe' : 'uniform';

		$this->db->select('id');
		$this->db->from('erp_master_size_charts');
		$this->db->where('id', $id);
		$this->db->where('vendor_id', (int) $this->current_vendor['id']);
		if ($this->db->field_exists('product_kind', 'erp_master_size_charts')) {
			$this->db->where('product_kind', $kind);
		}
		$row = $this->db->get()->row_array();
		return $row ? $id : NULL;
	}

	/**
	 * Handle image uploads
	 *
	 * @param	int	$uniform_id	Uniform ID
	 * @return	void
	 */


	private function handleImageUploads($uniform_id)
	{
		if (empty($_FILES['images']['name'][0])) {
			return;
		}

		$this->config->load('upload');
		$uploadCfg = $this->config->item('uniform_upload');

		$vendor_folder = get_vendor_domain_folder();
		if (empty($vendor_folder)) {
			log_message('error', 'Vendor folder not found');
			return;
		}

		$date_folder = date('Y_m_d');

		$upload_path =
			rtrim($uploadCfg['base_root'], '/') . '/'
			. $vendor_folder . '/'
			. trim($uploadCfg['relative_dir'], '/') . '/'
			. $date_folder . '/';

		if (!is_dir($upload_path)) {
			mkdir($upload_path, 0775, true);
		}

		$files = $_FILES['images'];
		$image_order = json_decode($this->input->post('image_order'), true);
		$main_image_index = (int) $this->input->post('main_image_index');

		if (!is_array($image_order)) {
			$image_order = range(0, count($files['name']) - 1);
		}

		$this->db->select_max('image_order');
		$this->db->where('uniform_id', $uniform_id);
		$max = $this->db->get('erp_uniform_images')->row_array();
		$start_order = $max['image_order'] !== null ? $max['image_order'] + 1 : 0;

		$uploaded_ids = [];
		$uploaded_count = 0;
		$upload_errors = [];

		foreach ($image_order as $order => $index) {
			if ($files['error'][$index] !== 0)
				continue;

			$ext = strtolower(pathinfo($files['name'][$index], PATHINFO_EXTENSION));
			if (!in_array($ext, $uploadCfg['allowed_types'], true)) {
				$upload_errors[] = $files['name'][$index] . ': Invalid file type';
				continue;
			}

			$_FILES['image'] = [
				'name' => $files['name'][$index],
				'type' => $files['type'][$index],
				'tmp_name' => $files['tmp_name'][$index],
				'error' => $files['error'][$index],
				'size' => $files['size'][$index],
			];

			$config = [
				'upload_path' => $upload_path,
				'allowed_types' => implode('|', $uploadCfg['allowed_types']),
				'max_size' => $uploadCfg['max_size'],
				'file_name' => 'uniform_' . $uniform_id . '_' . uniqid() . '_' . $index . '.' . $ext,
				'overwrite' => false
			];

			$this->upload->initialize($config);

			if ($this->upload->do_upload('image')) {
				$data = $this->upload->data();

				$image_path = 'uploads/uniforms/images/' . $date_folder . '/' . $data['file_name'];
				$image_id = $this->Uniform_model->addUniformImage([
					'uniform_id' => $uniform_id,
					'image_path' => $image_path,
					'image_order' => $start_order + $uploaded_count,
					'is_main' => 0
				]);

				if ($image_id) {
					$uploaded_ids[$order] = $image_id;
					$uploaded_count++;
					$this->Product_model->sync_legacy_image(
						$this->current_vendor['id'],
						'erp_uniforms',
						$uniform_id,
						'erp_uniform_images',
						$image_id,
						$image_path,
						0,
						$start_order + $uploaded_count - 1
					);
				}
			} else {
				$upload_errors[] = $files['name'][$index] . ': ' . $this->upload->display_errors('', '');
			}
		}

		// Set main image
		if (isset($uploaded_ids[$main_image_index])) {
			$this->db->where('uniform_id', $uniform_id)
				->update('erp_uniform_images', ['is_main' => 0]);

			$this->db->where('id', $uploaded_ids[$main_image_index])
				->update('erp_uniform_images', ['is_main' => 1]);

			$this->Product_model->set_main_image_by_legacy(
				$this->current_vendor['id'],
				'erp_uniforms',
				$uniform_id,
				'erp_uniform_images',
				$uploaded_ids[$main_image_index]
			);
		}

		$this->Product_model->sync_main_image_from_legacy(
			$this->current_vendor['id'],
			'erp_uniforms',
			$uniform_id,
			'erp_uniform_images',
			'uniform_id'
		);

		if ($upload_errors) {
			$this->session->set_flashdata(
				'error',
				'Some images failed to upload: ' . implode(', ', $upload_errors)
			);
		}
	}

	/**
	 * Handle existing uniform image updates (order, main image, deletions)
	 *
	 * @param	int	$uniform_id	Uniform ID
	 * @return	void
	 */
	private function handleUniformImageUpdates($uniform_id)
	{
		$has_new_uploads = !empty($_FILES['images']['name'][0]);
		$image_order = $this->input->post('image_order');
		$main_image_id = $this->input->post('main_image_id');
		$deleted_image_ids = $this->input->post('deleted_image_ids');

		// Load upload config
		$this->config->load('upload');
		$uploadCfg = $this->config->item('uniform_upload');

		$vendor_folder = get_vendor_domain_folder();
		if (empty($vendor_folder)) {
			log_message('error', 'Vendor folder not found in handleUniformImageUpdates');
			return;
		}

		/* ------------------------------
		 * DELETE IMAGES
		 * ------------------------------ */
		if (!empty($deleted_image_ids)) {
			$deleted_ids = array_filter(array_map('trim', explode(',', $deleted_image_ids)));

			if (!empty($deleted_ids)) {
				// Fetch images to delete
				$this->db->where('uniform_id', $uniform_id);
				$this->db->where_in('id', $deleted_ids);
				$images_to_delete = $this->db->get('erp_uniform_images')->result_array();

				foreach ($images_to_delete as $img) {
					$file_path =
						rtrim($uploadCfg['base_root'], '/') . '/'
						. $vendor_folder . '/'
						. ltrim($img['image_path'], '/');

					if (is_file($file_path)) {
						@unlink($file_path);
					}

					$this->Product_model->delete_image_by_legacy('erp_uniform_images', $img['id']);
				}

				// Delete from DB
				$this->db->where('uniform_id', $uniform_id);
				$this->db->where_in('id', $deleted_ids);
				$this->db->delete('erp_uniform_images');
			}
		}

		/* ------------------------------
		 * UPDATE MAIN IMAGE
		 * ------------------------------ */
		if (!empty($main_image_id) && is_numeric($main_image_id)) {
			// Ensure image belongs to this uniform
			$this->db->where('id', $main_image_id);
			$this->db->where('uniform_id', $uniform_id);

			if ($this->db->count_all_results('erp_uniform_images') == 1) {
				$this->db->where('uniform_id', $uniform_id)
					->update('erp_uniform_images', ['is_main' => 0]);

				$this->db->where('id', $main_image_id)
					->where('uniform_id', $uniform_id)
					->update('erp_uniform_images', ['is_main' => 1]);

				$this->Product_model->set_main_image_by_legacy(
					$this->current_vendor['id'],
					'erp_uniforms',
					$uniform_id,
					'erp_uniform_images',
					$main_image_id
				);
			}
		}

		/* ------------------------------
		 * UPDATE IMAGE ORDER
		 * ------------------------------ */
		if (!empty($image_order) && !$has_new_uploads) {
			$image_ids = array_filter(array_map('trim', explode(',', $image_order)));

			foreach ($image_ids as $order => $image_id) {
				if (!empty($image_id) && is_numeric($image_id)) {
					// Ensure image belongs to this uniform
					$this->db->where('id', $image_id);
					$this->db->where('uniform_id', $uniform_id);
					$image = $this->db->get('erp_uniform_images')->row_array();

					if ($image) {
						$this->db->where('id', $image_id);
						$this->db->update('erp_uniform_images', [
							'image_order' => $order
						]);
						$this->Product_model->update_legacy_image_sync('erp_uniform_images', $image_id, NULL, NULL, $order);
					}
				}
			}
		}

		$this->Product_model->sync_main_image_from_legacy(
			$this->current_vendor['id'],
			'erp_uniforms',
			$uniform_id,
			'erp_uniform_images',
			'uniform_id'
		);
	}




	/**
	 * Build unified erp_products payload from uniform data.
	 *
	 * @param array $uniform_data
	 * @param int $uniform_id
	 * @param bool $include_legacy Include legacy_table/legacy_id keys
	 * @return array
	 */
	private function buildUnifiedUniformPayload(array $uniform_data, $uniform_id, $include_legacy = TRUE)
	{
		$payload = array(
			'vendor_id'        => (int) $this->current_vendor['id'],
			'category_id'      => NULL,
			'type'             => $this->unified_type,
			'product_name'     => $uniform_data['product_name'],
			'description'      => isset($uniform_data['product_description']) ? $uniform_data['product_description'] : NULL,
			'status'           => $this->Product_model->normalize_product_status(isset($uniform_data['status']) ? $uniform_data['status'] : 'active'),
			'board_id'         => isset($uniform_data['board_id']) ? (int) $uniform_data['board_id'] : NULL,
			'discount'         => 0,
			'discount_amount'  => 0,
			'selling_price'    => isset($uniform_data['price']) ? (float) $uniform_data['price'] : 0,
			'product_mrp'      => isset($uniform_data['price']) ? (float) $uniform_data['price'] : 0,
			'gst'              => isset($uniform_data['gst_percentage']) ? $uniform_data['gst_percentage'] : NULL,
			'isbn'             => isset($uniform_data['isbn']) ? $uniform_data['isbn'] : NULL,
			'hsn'              => isset($uniform_data['hsn']) ? $uniform_data['hsn'] : NULL,
			'length'           => isset($uniform_data['packaging_length']) ? $uniform_data['packaging_length'] : NULL,
			'width'            => isset($uniform_data['packaging_width']) ? $uniform_data['packaging_width'] : NULL,
			'height'           => isset($uniform_data['packaging_height']) ? $uniform_data['packaging_height'] : NULL,
			'weight'           => isset($uniform_data['packaging_weight']) ? $uniform_data['packaging_weight'] : NULL,
			'meta_title'       => isset($uniform_data['meta_title']) ? $uniform_data['meta_title'] : NULL,
			'meta_keyword'     => isset($uniform_data['meta_keywords']) ? $uniform_data['meta_keywords'] : NULL,
			'meta_description' => isset($uniform_data['meta_description']) ? $uniform_data['meta_description'] : NULL,
			'material_id'      => isset($uniform_data['material_id']) ? (int) $uniform_data['material_id'] : NULL,
			'min_quantity'     => isset($uniform_data['min_quantity']) ? (int) $uniform_data['min_quantity'] : 0,
		);

		if ($include_legacy)
		{
			$payload['legacy_table'] = 'erp_uniforms';
			$payload['legacy_id'] = (int) $uniform_id;
		}

		return $payload;
	}


	/**
	 * Toggle uniform status (AJAX)
	 *
	 * @param	int	$uniform_id	Uniform ID
	 * @return	void
	 */
	public function toggle_status($uniform_id)
	{
		header('Content-Type: application/json');

		// Get the uniform
		$uniform = $this->Uniform_model->getUniformById($uniform_id);

		if (!$uniform || $uniform['vendor_id'] != $this->current_vendor['id'] || !$this->assert_catalog_item($uniform)) {
			echo json_encode(array('status' => 'error', 'message' => $this->entity_singular . ' not found or unauthorized access'));
			return;
		}

		// Get the new status from POST data
		$new_status = $this->input->post('status');

		// Validate the new status
		if (!in_array($new_status, array('active', 'inactive'))) {
			echo json_encode(array('status' => 'error', 'message' => 'Invalid status value'));
			return;
		}

		// Update the uniform status
		$update_data = array('status' => $new_status);
		$result = $this->Uniform_model->updateUniform($uniform_id, $update_data);

		$unified = $this->Product_model->get_product_by_legacy('erp_uniforms', $uniform_id, $this->current_vendor['id']);
		if ($unified)
		{
			$this->Product_model->update_product($unified['id'], array(
				'status' => $this->Product_model->normalize_product_status($new_status),
			));
		}

		if ($result) {
			echo json_encode(array(
				'status' => 'success',
				'message' => 'Status updated successfully',
				'new_status' => $new_status
			));
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Failed to update status'));
		}
	}
}
