<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Site Settings Controller for Vendors
 *
 * Allows vendors to customize their live site appearance including logos and colors
 *
 * @package		ERP
 * @subpackage	Controllers
 * @category	Vendor
 * @author		ERP Team
 */

// Load base controller
require_once(APPPATH . 'controllers/Vendor/Vendor_base.php');

class SiteSettings extends Vendor_base
{
	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Vendor_site_settings_model');
		$this->load->helper('form');
		$this->load->library('form_validation');
		$this->load->library('upload');
		$this->requireStaffModule('settings');
	}

	/**
	 * Index - Display site settings form
	 *
	 * @return	void
	 */
	public function index()
	{
		$data['page_title'] = 'Settings';
		$data['page_heading'] = 'Settings';
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();

		// Get current settings for this vendor
		$vendor_id = $this->current_vendor['id'];
		$this->Vendor_site_settings_model->ensure_po_invoice_columns();
		$settings = $this->Vendor_site_settings_model->get_settings($vendor_id);

		// If no settings exist, create default ones
		if (!$settings) {
			$this->Vendor_site_settings_model->create_default_settings($vendor_id);
			$settings = $this->Vendor_site_settings_model->get_settings($vendor_id);
		}

		$data['settings'] = $settings;
		$data['receipt_config'] = $this->Vendor_site_settings_model->get_receipt_config($vendor_id);

		// Load banners for this vendor
		$this->load->model('Banners_model');
		$banners = $this->Banners_model->get_banners_by_vendor($vendor_id);
		
		// Ensure all banner images are available in frontend directory
		foreach ($banners as $banner) {
			$this->_sync_banner_to_frontend($banner['banner_image']);
		}
		
		$data['banners'] = $banners;
		
		// Load vendor features for image management
		$data['vendor_features'] = $this->_get_vendor_features();

		$data['purchase_in_enabled'] = (
			$this->checkFeatureAccess('purchase-in-category')
			|| $this->checkFeatureAccess('purchase-in')
			|| $this->checkFeatureAccess('purchase_in')
		);
		$data['purchase_in_settings'] = array();
		if (!empty($data['purchase_in_enabled'])) {
			$this->load->model('Purchase_in_model');
			$data['purchase_in_settings'] = $this->Purchase_in_model->get_settings($vendor_id);
		}

		// Load content view and set as content variable
		$data['content'] = $this->load->view('vendor/site-settings/index', $data, TRUE);

		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}

	/**
	 * Save site settings
	 *
	 * @return	void
	 */
	public function save()
	{
		log_message('debug', 'Save method called. POST data: ' . json_encode($this->input->post()));
		log_message('debug', 'FILES data: ' . json_encode($_FILES));

		// Validate form data
		$this->form_validation->set_rules('site_title', 'Site Title', 'trim|max_length[255]');
		$this->form_validation->set_rules('site_description', 'Site Description', 'trim');
		$this->form_validation->set_rules('meta_title', 'Meta Title', 'trim|max_length[255]');
		$this->form_validation->set_rules('meta_keywords', 'Meta Keywords', 'trim');
		$this->form_validation->set_rules('meta_description', 'Meta Description', 'trim|max_length[500]');
		$this->form_validation->set_rules('since_text', 'Since Text', 'trim|max_length[255]');
		$this->form_validation->set_rules('shipping_charge', 'Shipping Charge', 'trim|numeric|greater_than_equal_to[0]');
		$this->form_validation->set_rules('order_prefix', 'Order Prefix', 'trim|max_length[10]');
		$this->form_validation->set_rules('invoice_prefix', 'Invoice Prefix', 'trim|max_length[10]');
		$this->form_validation->set_rules('invoice_reset_month', 'Invoice Series Reset Month', 'trim|integer|greater_than_equal_to[1]|less_than_equal_to[12]');
		$this->form_validation->set_rules('pos_order_prefix', 'POS Order Prefix', 'trim|max_length[10]');
		$this->form_validation->set_rules('pos_invoice_prefix', 'POS Invoice Prefix', 'trim|max_length[10]');
		$this->form_validation->set_rules('delivery_state_name', 'Delivery State', 'trim|max_length[100]');
		$this->form_validation->set_rules('delivery_city_name', 'Delivery City', 'trim|max_length[100]');
		$this->form_validation->set_rules('delivery_pincode', 'Delivery Pincode', 'trim|max_length[100]');

		if ($this->form_validation->run() === FALSE) {
			// Validation failed, reload form with errors
			log_message('error', 'Form validation failed. Errors: ' . json_encode($this->form_validation->error_array()));
			$this->index();
			return;
		}

		$vendor_id = $this->current_vendor['id'];

		// Prepare settings data
		$settings_data = array(
			'site_title' => $this->input->post('site_title'),
			'site_description' => $this->input->post('site_description'),
			'meta_title' => $this->input->post('meta_title'),
			'meta_keywords' => $this->input->post('meta_keywords'),
			'meta_description' => $this->input->post('meta_description'),
			'since_text' => $this->input->post('since_text'),
			'custom_css' => $this->input->post('custom_css')
		);

		if ($this->input->post('shipping_charge') !== null) {
			$settings_data['shipping_charge'] = (float) $this->input->post('shipping_charge');
		}

		$order_prefix = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)$this->input->post('order_prefix', TRUE)));
		$settings_data['order_prefix'] = substr($order_prefix, 0, 10);
		$invoice_prefix = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)$this->input->post('invoice_prefix', TRUE)));
		$settings_data['invoice_prefix'] = $invoice_prefix !== '' ? substr($invoice_prefix, 0, 10) : 'INV';

		// Lock invoice_reset_month once set by vendor; only Super Admin can change it afterwards.
		$existing_settings = $this->Vendor_site_settings_model->get_settings($vendor_id);
		$is_reset_month_locked = !empty($existing_settings['invoice_reset_month_locked']);
		if (!$is_reset_month_locked && $this->input->post('invoice_reset_month') !== null && $this->input->post('invoice_reset_month') !== '') {
			$invoice_reset_month = (int)$this->input->post('invoice_reset_month', TRUE);
			$invoice_reset_month = ($invoice_reset_month >= 1 && $invoice_reset_month <= 12) ? $invoice_reset_month : 4;
			$settings_data['invoice_reset_month'] = $invoice_reset_month;
			$settings_data['invoice_reset_month_locked'] = 1;
			if (empty($existing_settings['accounting_start_period'])) {
				$settings_data['accounting_start_period'] = $this->Vendor_site_settings_model->financial_year_code(null, $invoice_reset_month);
			}
		}
		$pos_order_prefix = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)$this->input->post('pos_order_prefix', TRUE)));
		$settings_data['pos_order_prefix'] = substr($pos_order_prefix, 0, 10);
		$pos_invoice_prefix = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)$this->input->post('pos_invoice_prefix', TRUE)));
		$settings_data['pos_invoice_prefix'] = substr($pos_invoice_prefix, 0, 10);
		$settings_data['delivery_state_name'] = trim((string)$this->input->post('delivery_state_name', TRUE));
		$settings_data['delivery_city_name'] = trim((string)$this->input->post('delivery_city_name', TRUE));
		$settings_data['delivery_pincode'] = trim((string)$this->input->post('delivery_pincode', TRUE));

		// Storefront Cancellation & Refund Policy
		$allow_cancel = $this->input->post('allow_order_cancel') ? 1 : 0;
		$allow_paid_cancel = ($allow_cancel && $this->input->post('allow_paid_order_cancel')) ? 1 : 0;
		$allow_paid_refund = ($allow_paid_cancel && $this->input->post('allow_paid_order_refund')) ? 1 : 0;
		$settings_data['allow_order_cancel'] = $allow_cancel;
		$settings_data['allow_paid_order_cancel'] = $allow_paid_cancel;
		$settings_data['allow_paid_order_refund'] = $allow_paid_refund;
		$settings_data['cancel_policy_note'] = substr(trim((string)$this->input->post('cancel_policy_note', TRUE)), 0, 500);

		// Handle logo upload
		log_message('debug', 'Starting logo upload process');
		$logo_uploaded = $this->_handle_logo_upload();
		if ($logo_uploaded) {
			$settings_data['logo_path'] = $logo_uploaded;
			log_message('debug', 'Logo uploaded successfully: ' . $logo_uploaded);
		} else {
			log_message('debug', 'Logo upload failed or no file provided');
		}

		// Handle favicon upload
		log_message('debug', 'Starting favicon upload process');
		$favicon_uploaded = $this->_handle_favicon_upload();
		if ($favicon_uploaded) {
			$settings_data['favicon_path'] = $favicon_uploaded;
			log_message('debug', 'Favicon uploaded successfully: ' . $favicon_uploaded);
		} else {
			log_message('debug', 'Favicon upload failed or no file provided');
		}

		// Handle single banner upload (for backward compatibility)
		// Note: For multiple banners, we now use a separate form/process
		// Only process if banner_image field exists in the main settings form
		if (isset($_FILES['banner_image']) && !empty($_FILES['banner_image']['name'])) {
			log_message('debug', 'Starting single banner upload process');
			$banner_uploaded = $this->_handle_single_banner_upload();
			if ($banner_uploaded) {
				$settings_data['banner_image'] = $banner_uploaded;
				log_message('debug', 'Single banner uploaded successfully: ' . $banner_uploaded);
			} else {
				log_message('debug', 'Single banner upload failed');
			}
		}

		$purchase_in_ok = TRUE;
		$has_purchase_in = (
			$this->checkFeatureAccess('purchase-in-category')
			|| $this->checkFeatureAccess('purchase-in')
			|| $this->checkFeatureAccess('purchase_in')
		);
		if ($has_purchase_in) {
			$this->load->model('Purchase_in_model');
			if ($this->input->post('stock_deduct_mode') !== NULL) {
				$payload = array(
					'stock_deduct_mode' => trim((string)$this->input->post('stock_deduct_mode', TRUE)),
					'auto_deduct_strategy' => 'highest_stock'
				);
				$purchase_in_ok = (bool)$this->Purchase_in_model->save_settings($vendor_id, $payload);
			}
			// Keep rich-text HTML from CKEditor (same pattern as product descriptions)
			$settings_data['po_terms'] = trim((string)$this->input->post('po_terms'));
			$settings_data['po_declaration'] = trim((string)$this->input->post('po_declaration'));
			$sig_uploaded = $this->_handle_po_signature_upload();
			if ($sig_uploaded) {
				$settings_data['po_signature_path'] = $sig_uploaded;
			}
		}

		// Save settings
		$result = $this->Vendor_site_settings_model->save_settings($vendor_id, $settings_data);

		if ($result && $purchase_in_ok) {
			$this->session->set_flashdata('success', 'Site settings saved successfully!');
		} else {
			$this->session->set_flashdata('error', 'Failed to save site settings. Please try again.');
		}

		$redirect_hash = '';
		$active_tab = trim((string)$this->input->post('active_tab', TRUE));
		$allowed_tabs = array('general', 'branding', 'seo', 'advanced', 'banner', 'purchase-in', 'invoice-template');
		if ($active_tab === 'print-receipt') {
			$active_tab = 'invoice-template';
		}
		if ($active_tab !== '' && in_array($active_tab, $allowed_tabs, true)) {
			$redirect_hash = '#' . $active_tab;
		}
		redirect('site-settings' . $redirect_hash);
	}

	/**
	 * Delete logo
	 *
	 * @return	void
	 */
	public function delete_logo()
	{
		$vendor_id = $this->current_vendor['id'];

		// Get current settings
		$settings = $this->Vendor_site_settings_model->get_settings($vendor_id);

		if ($settings && !empty($settings['logo_path'])) {
			// Delete file from backend uploads
			$file_path = FCPATH . $settings['logo_path'];
			if (file_exists($file_path)) {
				unlink($file_path);
			}

			// Delete file from frontend uploads
			$frontend_path = dirname(FCPATH) . '/frontend/' . $settings['logo_path'];
			if (file_exists($frontend_path)) {
				unlink($frontend_path);
			}

			// Also check old paths for backward compatibility
			$old_path1 = str_replace('uploads/vendors_logos/', 'uploads/vendors/', $file_path);
			$old_path2 = str_replace('uploads/', 'assets/', $file_path);
			$old_frontend_path1 = str_replace('uploads/vendors_logos/', 'uploads/vendors/', $frontend_path);
			$old_frontend_path2 = str_replace('uploads/', 'assets/', $frontend_path);

			if (file_exists($old_path1)) {
				unlink($old_path1);
			}
			if (file_exists($old_path2)) {
				unlink($old_path2);
			}
			if (file_exists($old_frontend_path1)) {
				unlink($old_frontend_path1);
			}
			if (file_exists($old_frontend_path2)) {
				unlink($old_frontend_path2);
			}

			// Remove from database
			$this->Vendor_site_settings_model->update_settings($vendor_id, array('logo_path' => NULL));
		}

		$this->session->set_flashdata('success', 'Logo deleted successfully!');
		redirect('site-settings');
	}

	/**
	 * Delete favicon
	 *
	 * @return	void
	 */
	public function delete_favicon()
	{
		$vendor_id = $this->current_vendor['id'];

		// Get current settings
		$settings = $this->Vendor_site_settings_model->get_settings($vendor_id);

		if ($settings && !empty($settings['favicon_path'])) {
			// Delete file from backend uploads
			$file_path = FCPATH . $settings['favicon_path'];
			if (file_exists($file_path)) {
				unlink($file_path);
			}

			// Delete file from frontend uploads
			$frontend_path = dirname(FCPATH) . '/frontend/' . $settings['favicon_path'];
			if (file_exists($frontend_path)) {
				unlink($frontend_path);
			}

			// Also check old paths for backward compatibility
			$old_path1 = str_replace('uploads/vendors_logos/', 'uploads/vendors/', $file_path);
			$old_path2 = str_replace('uploads/', 'assets/', $file_path);
			$old_frontend_path1 = str_replace('uploads/vendors_logos/', 'uploads/vendors/', $frontend_path);
			$old_frontend_path2 = str_replace('uploads/', 'assets/', $frontend_path);

			if (file_exists($old_path1)) {
				unlink($old_path1);
			}
			if (file_exists($old_path2)) {
				unlink($old_path2);
			}
			if (file_exists($old_frontend_path1)) {
				unlink($old_frontend_path1);
			}
			if (file_exists($old_frontend_path2)) {
				unlink($old_frontend_path2);
			}

			// Remove from database
			$this->Vendor_site_settings_model->update_settings($vendor_id, array('favicon_path' => NULL));
		}

		$this->session->set_flashdata('success', 'Favicon deleted successfully!');
		redirect('site-settings');
	}

	/**
	 * Delete banner
	 *
	 * @return	void
	 */
	public function delete_banner()
	{
		$vendor_id = $this->current_vendor['id'];

		// Get current settings
		$settings = $this->Vendor_site_settings_model->get_settings($vendor_id);

		if ($settings && !empty($settings['banner_image'])) {
			// Delete file from backend uploads
			$file_path = FCPATH . $settings['banner_image'];
			if (file_exists($file_path)) {
				unlink($file_path);
			}

			// Delete file from frontend uploads
			$frontend_path = dirname(FCPATH) . '/frontend/' . $settings['banner_image'];
			if (file_exists($frontend_path)) {
				unlink($frontend_path);
			}

			// Also check old paths for backward compatibility
			$old_path1 = str_replace('uploads/vendors_logos/', 'uploads/vendors/', $file_path);
			$old_path2 = str_replace('uploads/', 'assets/', $file_path);
			$old_frontend_path1 = str_replace('uploads/vendors_logos/', 'uploads/vendors/', $frontend_path);
			$old_frontend_path2 = str_replace('uploads/', 'assets/', $frontend_path);

			if (file_exists($old_path1)) {
				unlink($old_path1);
			}
			if (file_exists($old_path2)) {
				unlink($old_path2);
			}
			if (file_exists($old_frontend_path1)) {
				unlink($old_frontend_path1);
			}
			if (file_exists($old_frontend_path2)) {
				unlink($old_frontend_path2);
			}

			// Remove from database
			$this->Vendor_site_settings_model->update_settings($vendor_id, array('banner_image' => NULL));
		}

		$this->session->set_flashdata('success', 'Legacy banner deleted successfully!');
		redirect('site-settings');
	}

	/**
	 * Handle logo upload
	 *
	 * @return	string|boolean
	 */
	private function _handle_logo_upload()
	{
		log_message('debug', 'Logo upload: Checking $_FILES - ' . (isset($_FILES['logo']) ? 'logo field exists' : 'logo field missing'));
		if (isset($_FILES['logo'])) {
			log_message('debug', 'Logo upload: $_FILES[logo] = ' . json_encode($_FILES['logo']));
		}

		if (!isset($_FILES['logo']) || empty($_FILES['logo']['name'])) {
			log_message('error', 'Logo upload: No file uploaded or file field empty');
			return FALSE;
		}

		// Use shared upload path accessible by both frontend and backend
		$upload_path = FCPATH . 'uploads/vendors_logos/logos/';

		$config['upload_path'] = $upload_path;
		$config['allowed_types'] = 'gif|jpg|jpeg|png|svg';
		$config['max_size'] = 2048; // 2MB
		// Remov dimension restrictions fn CSSedor logos - they can be scaled i
		$config['file_name'] = 'vendor_' . $this->current_vendor['id'] . '_' . time();

		log_message('debug', 'Logo upload config: ' . json_encode($config));

		log_message('debug', 'Logo upload path: ' . $upload_path);

		// Create directory if it doesn't exist
		if (!is_dir($upload_path)) {
			if (!mkdir($upload_path, 0755, TRUE)) {
				log_message('error', 'Logo upload: Failed to create directory: ' . $upload_path);
				$this->session->set_flashdata('logo_error', 'Failed to create upload directory');
				return FALSE;
			}
		}

		$this->upload->initialize($config);

		if ($this->upload->do_upload('logo')) {
			$upload_data = $this->upload->data();
			$source_path = $upload_path . $upload_data['file_name'];

			// Copy to frontend uploads for direct access
			$frontend_upload_path = dirname(FCPATH) . '/frontend/uploads/vendors_logos/logos/';
			if (!is_dir($frontend_upload_path)) {
				if (!mkdir($frontend_upload_path, 0755, TRUE)) {
					log_message('error', 'Logo upload: Failed to create frontend directory: ' . $frontend_upload_path);
				}
			}

			$frontend_dest = $frontend_upload_path . $upload_data['file_name'];
			if (copy($source_path, $frontend_dest)) {
				log_message('debug', 'Logo successfully copied to frontend: ' . $frontend_dest);
			} else {
				log_message('error', 'Logo upload: Failed to copy to frontend: ' . $source_path . ' -> ' . $frontend_dest);
			}

			// Return path accessible from both frontend and backend
			$file_path = 'uploads/vendors_logos/logos/' . $upload_data['file_name'];
			log_message('debug', 'Logo uploaded successfully: ' . $file_path);
			return $file_path;
		} else {
			$error = $this->upload->display_errors();
			log_message('error', 'Logo upload failed: ' . $error);
			$this->session->set_flashdata('logo_error', $error);
			return FALSE;
		}
	}

	/**
	 * Handle PO invoice signature upload
	 *
	 * @return	string|boolean
	 */
	private function _handle_po_signature_upload()
	{
		if (!isset($_FILES['po_signature']) || empty($_FILES['po_signature']['name'])) {
			return FALSE;
		}

		$upload_path = FCPATH . 'uploads/vendors_logos/signatures/';
		if (!is_dir($upload_path)) {
			@mkdir($upload_path, 0755, TRUE);
		}

		$config = array(
			'upload_path' => $upload_path,
			'allowed_types' => 'gif|jpg|jpeg|png',
			'max_size' => 2048,
			'file_name' => 'po_sign_' . $this->current_vendor['id'] . '_' . time()
		);
		$this->upload->initialize($config);
		if (!$this->upload->do_upload('po_signature')) {
			log_message('error', 'PO signature upload failed: ' . $this->upload->display_errors('', ''));
			return FALSE;
		}
		$upload_data = $this->upload->data();
		return 'uploads/vendors_logos/signatures/' . $upload_data['file_name'];
	}

	/**
	 * Handle favicon upload
	 *
	 * @return	string|boolean
	 */
	private function _handle_favicon_upload()
	{
		if (!isset($_FILES['favicon']) || empty($_FILES['favicon']['name'])) {
			log_message('error', 'Favicon upload: No file uploaded or file field empty');
			return FALSE;
		}

		// Use absolute path for better reliability
		$upload_path = FCPATH . 'uploads/vendors_logos/favicons/';

		$config['upload_path'] = $upload_path;
		$config['allowed_types'] = 'ico|png|gif|jpg|jpeg';
		$config['max_size'] = 512; // 512KB
		// Removed dimension restrictions for favicons - they can be scaled in browsers
		$config['file_name'] = 'vendor_' . $this->current_vendor['id'] . '_favicon_' . time();

		log_message('debug', 'Favicon upload path: ' . $upload_path);

		// Create directory if it doesn't exist
		if (!is_dir($upload_path)) {
			if (!mkdir($upload_path, 0755, TRUE)) {
				log_message('error', 'Favicon upload: Failed to create directory: ' . $upload_path);
				$this->session->set_flashdata('favicon_error', 'Failed to create upload directory');
				return FALSE;
			}
		}

		$this->upload->initialize($config);

		if ($this->upload->do_upload('favicon')) {
			$upload_data = $this->upload->data();
			$source_path = $upload_path . $upload_data['file_name'];

			// Copy to frontend uploads for direct access
			$frontend_upload_path = dirname(FCPATH) . '/frontend/uploads/vendors_logos/favicons/';
			if (!is_dir($frontend_upload_path)) {
				if (!mkdir($frontend_upload_path, 0755, TRUE)) {
					log_message('error', 'Favicon upload: Failed to create frontend directory: ' . $frontend_upload_path);
				}
			}

			$frontend_dest = $frontend_upload_path . $upload_data['file_name'];
			if (copy($source_path, $frontend_dest)) {
				log_message('debug', 'Favicon successfully copied to frontend: ' . $frontend_dest);
			} else {
				log_message('error', 'Favicon upload: Failed to copy to frontend: ' . $source_path . ' -> ' . $frontend_dest);
			}

			// Return path accessible from both frontend and backend
			$file_path = 'uploads/vendors_logos/favicons/' . $upload_data['file_name'];
			log_message('debug', 'Favicon uploaded successfully: ' . $file_path);
			return $file_path;
		} else {
			$error = $this->upload->display_errors();
			log_message('error', 'Favicon upload failed: ' . $error);
			$this->session->set_flashdata('favicon_error', $error);
			return FALSE;
		}
	}

	/**
	 * Add new banner via AJAX
	 *
	 * @return	void
	 */
	public function add_banner_ajax()
	{
		// Check if it's an AJAX request
		if (!$this->input->is_ajax_request()) {
			show_error('Direct access not allowed.', 403);
		}
		
		$vendor_id = $this->current_vendor['id'];
		
		// Handle banner upload - check if multiple files are being uploaded
		if (isset($_FILES['banner_images']) && isset($_FILES['banner_images']['name']) && !empty($_FILES['banner_images']['name'][0])) {
			// Multiple banner upload
			$banner_paths = $this->_handle_multiple_banner_uploads();
			if (!$banner_paths || !is_array($banner_paths) || empty($banner_paths)) {
				header('Content-Type: application/json');
				echo json_encode(array(
					'status' => 'error',
					'message' => $this->session->flashdata('banner_error') ?: 'Banner upload failed'
				));
				return;
			}
			
			// Process each uploaded banner
			$results = array();
			$successful_uploads = 0;
			foreach ($banner_paths as $banner_path) {
				// Prepare banner data
				$banner_data = array(
					'vendor_id' => $vendor_id,
					'banner_image' => $banner_path,
					'alt_text' => $this->input->post('alt_text'),
					'caption' => $this->input->post('caption'),
					'is_active' => $this->input->post('is_active') ? 1 : 0,
					'sort_order' => (int)$this->input->post('sort_order')
				);
				
				// Load banners model and save
				$this->load->model('Banners_model');
				$result = $this->Banners_model->add_banner($banner_data);
				if ($result) {
					$successful_uploads++;
				}
				$results[] = $result;
			}
			
			// Check if any banners were saved successfully
			if ($successful_uploads > 0) {
				header('Content-Type: application/json');
				echo json_encode(array(
					'status' => 'success',
					'message' => $successful_uploads . ' banner(s) added successfully',
					'count' => $successful_uploads
				));
			} else {
				header('Content-Type: application/json');
				echo json_encode(array(
					'status' => 'error',
					'message' => 'Failed to save banner(s) to database'
				));
			}
			return;
		} else {
			// Single banner upload
			$banner_path = $this->_handle_single_banner_upload();
			
			if (!$banner_path) {
				header('Content-Type: application/json');
				echo json_encode(array(
					'status' => 'error',
					'message' => $this->session->flashdata('banner_error') ?: 'Banner upload failed'
				));
				return;
			}
			
			// Prepare banner data
			$banner_data = array(
				'vendor_id' => $vendor_id,
				'banner_image' => $banner_path,
				'alt_text' => $this->input->post('alt_text'),
				'caption' => $this->input->post('caption'),
				'is_active' => $this->input->post('is_active') ? 1 : 0,
				'sort_order' => (int)$this->input->post('sort_order')
			);
			
			// Load banners model and save
			$this->load->model('Banners_model');
			$result = $this->Banners_model->add_banner($banner_data);
			
			if ($result) {
				header('Content-Type: application/json');
				echo json_encode(array(
					'status' => 'success',
					'message' => 'Banner added successfully',
					'banner_id' => $result
				));
			} else {
				header('Content-Type: application/json');
				echo json_encode(array(
					'status' => 'error',
					'message' => 'Failed to save banner to database'
				));
			}
		}
	}

	/**
	 * Delete banner via AJAX
	 *
	 * @param	int	$banner_id
	 * @return	void
	 */
	public function delete_banner_ajax($banner_id = null)
	{
		// Check if it's an AJAX request
		if (!$this->input->is_ajax_request()) {
			show_error('Direct access not allowed.', 403);
		}
		
		if (!$banner_id) {
			header('Content-Type: application/json');
			echo json_encode(array(
				'status' => 'error',
				'message' => 'Banner ID is required'
			));
			return;
		}
		
		$vendor_id = $this->current_vendor['id'];
		
		// Load banners model and get banner
		$this->load->model('Banners_model');
		$banner = $this->Banners_model->get_banner_by_id($banner_id);
		
		// Verify that the banner belongs to the current vendor
		if (!$banner || $banner['vendor_id'] != $vendor_id) {
			header('Content-Type: application/json');
			echo json_encode(array(
				'status' => 'error',
				'message' => 'Banner not found or does not belong to this vendor'
			));
			return;
		}
		
		// Delete the banner record
		$result = $this->Banners_model->delete_banner($banner_id);
		
		if ($result) {
			// Also delete the physical file
			if (!empty($banner['banner_image'])) {
				$file_path = FCPATH . $banner['banner_image'];
				if (file_exists($file_path)) {
					unlink($file_path);
				}
				// Also delete from frontend
				$frontend_path = dirname(FCPATH) . '/frontend/' . $banner['banner_image'];
				if (file_exists($frontend_path)) {
					unlink($frontend_path);
				}
			}
			
			header('Content-Type: application/json');
			echo json_encode(array(
				'status' => 'success',
				'message' => 'Banner deleted successfully'
			));
		} else {
			header('Content-Type: application/json');
			echo json_encode(array(
				'status' => 'error',
				'message' => 'Failed to delete banner from database'
			));
		}
	}

	/**
	 * Handle banner upload (single file)
	 *
	 * @return	string|boolean
	 */
	private function _handle_single_banner_upload()
	{
		log_message('debug', 'Banner upload: Checking $_FILES - ' . (isset($_FILES['banner_image']) ? 'banner_image field exists' : 'banner_image field missing'));
		if (isset($_FILES['banner_image'])) {
			log_message('debug', 'Banner upload: $_FILES[banner_image] = ' . json_encode($_FILES['banner_image']));
		}

		if (!isset($_FILES['banner_image']) || empty($_FILES['banner_image']['name'])) {
			log_message('error', 'Banner upload: No file uploaded or file field empty');
			return FALSE;
		}

		// Use shared upload path accessible by both frontend and backend
		$upload_path = FCPATH . 'uploads/vendors_logos/banners/';

		$config['upload_path'] = $upload_path;
		$config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
		$config['max_size'] = 5120; // 5MB
		$config['file_name'] = 'vendor_' . $this->current_vendor['id'] . '_banner_' . time();

		log_message('debug', 'Banner upload config: ' . json_encode($config));

		log_message('debug', 'Banner upload path: ' . $upload_path);

		// Create directory if it doesn't exist
		if (!is_dir($upload_path)) {
			if (!mkdir($upload_path, 0755, TRUE)) {
				log_message('error', 'Banner upload: Failed to create directory: ' . $upload_path);
				$this->session->set_flashdata('banner_error', 'Failed to create upload directory');
				return FALSE;
			}
		}

		$this->upload->initialize($config);

		if ($this->upload->do_upload('banner_image')) {
			$upload_data = $this->upload->data();
			$source_path = $upload_path . $upload_data['file_name'];

			// Copy to frontend uploads for direct access
			$frontend_upload_path = dirname(FCPATH) . '/frontend/uploads/vendors_logos/banners/';
			if (!is_dir($frontend_upload_path)) {
				if (!mkdir($frontend_upload_path, 0755, TRUE)) {
					log_message('error', 'Banner upload: Failed to create frontend directory: ' . $frontend_upload_path);
				}
			}

			$frontend_dest = $frontend_upload_path . $upload_data['file_name'];
			if (copy($source_path, $frontend_dest)) {
				log_message('debug', 'Banner successfully copied to frontend: ' . $frontend_dest);
			} else {
				log_message('error', 'Banner upload: Failed to copy to frontend: ' . $source_path . ' -> ' . $frontend_dest);
			}

			// Return path accessible from both frontend and backend
			$file_path = 'uploads/vendors_logos/banners/' . $upload_data['file_name'];
			log_message('debug', 'Banner uploaded successfully: ' . $file_path);
			return $file_path;
		} else {
			$error = $this->upload->display_errors();
			log_message('error', 'Banner upload failed: ' . $error);
			$this->session->set_flashdata('banner_error', $error);
			return FALSE;
		}
	}
	
	/**
	 * Handle multiple banner uploads
	 *
	 * @return	array|boolean Array of file paths on success, FALSE on failure
	 */
	private function _handle_multiple_banner_uploads()
	{
		// Check if multiple files are being uploaded
		if (!isset($_FILES['banner_images']) || !isset($_FILES['banner_images']['name']) || empty($_FILES['banner_images']['name'][0])) {
			log_message('error', 'Multiple banner upload: No files uploaded');
			return FALSE;
		}

		$uploaded_files = array();
		$upload_path = FCPATH . 'uploads/vendors_logos/banners/';

		// Create directory if it doesn't exist
		if (!is_dir($upload_path)) {
			if (!mkdir($upload_path, 0755, TRUE)) {
				log_message('error', 'Multiple banner upload: Failed to create directory: ' . $upload_path);
				$this->session->set_flashdata('banner_error', 'Failed to create upload directory');
				return FALSE;
			}
		}

		// Process each file
		$file_count = count($_FILES['banner_images']['name']);
		for ($i = 0; $i < $file_count; $i++) {
			// Set temporary array for single file processing
			$_FILES['temp_banner'] = array(
				'name' => $_FILES['banner_images']['name'][$i],
				'type' => $_FILES['banner_images']['type'][$i],
				'tmp_name' => $_FILES['banner_images']['tmp_name'][$i],
				'error' => $_FILES['banner_images']['error'][$i],
				'size' => $_FILES['banner_images']['size'][$i]
			);

			$config['upload_path'] = $upload_path;
			$config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
			$config['max_size'] = 5120; // 5MB
			$config['file_name'] = 'vendor_' . $this->current_vendor['id'] . '_banner_' . time() . '_' . $i;

			$this->upload->initialize($config);

			if ($this->upload->do_upload('temp_banner')) {
				$upload_data = $this->upload->data();
				$source_path = $upload_path . $upload_data['file_name'];

				// Copy to frontend uploads for direct access
				$frontend_upload_path = dirname(FCPATH) . '/frontend/uploads/vendors_logos/banners/';
				if (!is_dir($frontend_upload_path)) {
					if (!mkdir($frontend_upload_path, 0755, TRUE)) {
						log_message('error', 'Multiple banner upload: Failed to create frontend directory: ' . $frontend_upload_path);
					}
				}

				$frontend_dest = $frontend_upload_path . $upload_data['file_name'];
				if (copy($source_path, $frontend_dest)) {
					log_message('debug', 'Banner successfully copied to frontend: ' . $frontend_dest);
				} else {
					log_message('error', 'Multiple banner upload: Failed to copy to frontend: ' . $source_path . ' -> ' . $frontend_dest);
				}

				// Add path to results array
				$file_path = 'uploads/vendors_logos/banners/' . $upload_data['file_name'];
				$uploaded_files[] = $file_path;
				log_message('debug', 'Multiple banner uploaded successfully: ' . $file_path);
			} else {
				$error = $this->upload->display_errors();
				log_message('error', 'Multiple banner upload failed for file ' . $i . ': ' . $error);
				// Rollback previously uploaded files
				foreach ($uploaded_files as $file_path) {
					$file_to_delete = FCPATH . $file_path;
					if (file_exists($file_to_delete)) {
						unlink($file_to_delete);
					}
					
					// Also delete from frontend
					$frontend_file = dirname(FCPATH) . '/frontend/' . $file_path;
					if (file_exists($frontend_file)) {
						unlink($frontend_file);
					}
				}
				return FALSE;
			}
		}

		return $uploaded_files;
	}
	
	/**
	 * Update banner via AJAX
	 *
	 * @return	void
	 */
	public function update_banner_ajax()
	{
		// Check if it's an AJAX request
		if (!$this->input->is_ajax_request()) {
			show_error('Direct access not allowed.', 403);
		}
		
		$vendor_id = $this->current_vendor['id'];
		$banner_id = $this->input->post('banner_id');
		
		if (!$banner_id) {
			header('Content-Type: application/json');
			echo json_encode(array(
				'status' => 'error',
				'message' => 'Banner ID is required'
			));
			return;
		}
		
		// Load the banner to verify ownership
		$this->load->model('Banners_model');
		$existing_banner = $this->Banners_model->get_banner_by_id($banner_id);
		
		if (!$existing_banner || $existing_banner['vendor_id'] != $vendor_id) {
			header('Content-Type: application/json');
			echo json_encode(array(
				'status' => 'error',
				'message' => 'Banner not found or does not belong to this vendor'
			));
			return;
		}
		
		// Prepare banner data
		$banner_data = array(
			'alt_text' => $this->input->post('alt_text'),
			'caption' => $this->input->post('caption'),
			'is_active' => $this->input->post('is_active') ? 1 : 0,
			'sort_order' => (int)$this->input->post('sort_order')
		);
		
		// Handle file upload if provided
		if (isset($_FILES['banner_images']) && isset($_FILES['banner_images']['name']) && !empty($_FILES['banner_images']['name'][0])) {
			// Multiple banner upload - get the first file
			$banner_paths = $this->_handle_multiple_banner_uploads();
			if ($banner_paths && is_array($banner_paths) && !empty($banner_paths)) {
				$banner_data['banner_image'] = $banner_paths[0]; // Use first image
				
				// Sync new banner image to frontend directory
				$this->_sync_banner_to_frontend($banner_data['banner_image']);
				
				// Delete old image file
				if (!empty($existing_banner['banner_image'])) {
					$old_file_path = FCPATH . $existing_banner['banner_image'];
					if (file_exists($old_file_path)) {
						unlink($old_file_path);
					}
					
					// Also delete from frontend
					$frontend_path = dirname(FCPATH) . '/frontend/' . $existing_banner['banner_image'];
					if (file_exists($frontend_path)) {
						unlink($frontend_path);
					}
				}
			} else {
				header('Content-Type: application/json');
				echo json_encode(array(
					'status' => 'error',
					'message' => $this->session->flashdata('banner_error') ?: 'Banner update failed'
				));
				return;
			}
		} else {
			// If no new image is provided, preserve the existing image
			$banner_data['banner_image'] = $existing_banner['banner_image'];
		}
		
		// Update the banner record
		$result = $this->Banners_model->update_banner($banner_id, $banner_data);
		
		if ($result) {
			// If banner image was updated, ensure it's also in frontend directory
			if (isset($banner_data['banner_image']) && !empty($banner_data['banner_image'])) {
				$this->_sync_banner_to_frontend($banner_data['banner_image']);
			}
			
			// If only metadata was updated, ensure existing banner image is in frontend directory
			if (!isset($banner_data['banner_image']) || empty($banner_data['banner_image'])) {
				$this->_sync_banner_to_frontend($existing_banner['banner_image']);
			}
			
			header('Content-Type: application/json');
			echo json_encode(array(
				'status' => 'success',
				'message' => 'Banner updated successfully'
			));
		} else {
			header('Content-Type: application/json');
			echo json_encode(array(
				'status' => 'error',
				'message' => 'Failed to update banner in database'
			));
		}
	}
	
	/**
	 * Get banner data via AJAX
	 *
	 * @param	int	$banner_id
	 * @return	void
	 */
	public function get_banner_data($banner_id = null)
	{
		// Check if it's an AJAX request
		if (!$this->input->is_ajax_request()) {
			show_error('Direct access not allowed.', 403);
		}
		
		if (!$banner_id) {
			header('Content-Type: application/json');
			echo json_encode(array(
				'status' => 'error',
				'message' => 'Banner ID is required'
			));
			return;
		}
		
		$vendor_id = $this->current_vendor['id'];
		
		// Load banners model and get banner
		$this->load->model('Banners_model');
		$banner = $this->Banners_model->get_banner_by_id($banner_id);
		
		// Verify that the banner belongs to the current vendor
		if (!$banner || $banner['vendor_id'] != $vendor_id) {
			header('Content-Type: application/json');
			echo json_encode(array(
				'status' => 'error',
				'message' => 'Banner not found or does not belong to this vendor'
			));
			return;
		}
		
		header('Content-Type: application/json');
		echo json_encode(array(
			'status' => 'success',
			'data' => array(
				'banner_image' => $banner['banner_image'],
				'alt_text' => $banner['alt_text'],
				'caption' => $banner['caption'],
				'sort_order' => $banner['sort_order'],
				'is_active' => $banner['is_active']
			)
		));
	}
	
	/**
	 * Preview site settings (AJAX)
	 *
	 * @return	void
	 */
	public function preview()
	{
		$vendor_id = $this->current_vendor['id'];
		$settings = $this->Vendor_site_settings_model->get_settings($vendor_id);
		
		header('Content-Type: application/json');
		echo json_encode($settings);
	}
	
	/**
	 * Utility function to sync banner images to frontend directory
	 *
	 * @param string $banner_path Path to the banner image
	 * @return bool True if successful, false otherwise
	 */
	private function _sync_banner_to_frontend($banner_path)
	{
		if (empty($banner_path)) {
			return FALSE;
		}
		
		// Source path in main uploads
		$source_path = FCPATH . $banner_path;
		
		// Destination path in frontend uploads
		$frontend_path = dirname(FCPATH) . '/frontend/' . $banner_path;
		
		// Ensure frontend directory exists
		$frontend_dir = dirname($frontend_path);
		if (!is_dir($frontend_dir)) {
			if (!mkdir($frontend_dir, 0755, TRUE)) {
				log_message('error', 'Failed to create frontend directory: ' . $frontend_dir);
				return FALSE;
			}
		}
		
		// Copy file to frontend if it doesn't exist or is newer
		if (file_exists($source_path)) {
			if (!file_exists($frontend_path) || filemtime($source_path) > filemtime($frontend_path)) {
				if (copy($source_path, $frontend_path)) {
					log_message('debug', 'Banner copied to frontend: ' . $banner_path);
					return TRUE;
				} else {
					log_message('error', 'Failed to copy banner to frontend: ' . $source_path . ' -> ' . $frontend_path);
					return FALSE;
				}
			}
		}
		
		return FALSE;
	}
	
	/**
	 * Utility function to sync all vendor banners to frontend directory
	 *
	 * @param int $vendor_id ID of the vendor
	 * @return int Number of banners synced
	 */
	private function _sync_all_vendor_banners_to_frontend($vendor_id)
	{
		$this->load->model('Banners_model');
		$banners = $this->Banners_model->get_banners_by_vendor($vendor_id);
		
		$synced_count = 0;
		foreach ($banners as $banner) {
			if ($this->_sync_banner_to_frontend($banner['banner_image'])) {
				$synced_count++;
			}
		}
		
		return $synced_count;
	}
	
	/**
	 * Manual sync endpoint to sync all banners to frontend directory
	 *
	 * @return void
	 */
	public function sync_banners_to_frontend()
	{
		$vendor_id = $this->current_vendor['id'];
		$synced_count = $this->_sync_all_vendor_banners_to_frontend($vendor_id);
		
		$this->session->set_flashdata('success', $synced_count . ' banner(s) synced to frontend directory successfully!');
		redirect('site-settings');
	}

	/**
	 * Get vendor features for image management
	 *
	 * @return array Array of vendor features
	 */
	private function _get_vendor_features()
	{
		// Ensure image column exists
		$this->_ensure_vendor_features_image_column();
		
		$this->db->select('id, feature_id, feature_slug, feature_name, image, is_enabled');
		$this->db->from('vendor_features');
		$this->db->where('is_enabled', 1);
		$this->db->order_by('feature_name', 'ASC');
		$query = $this->db->get();
		
		return $query->result_array();
	}

	/**
	 * Ensure vendor_features table has image column
	 *
	 * @return void
	 */
	private function _ensure_vendor_features_image_column()
	{
		try {
			$check_image = $this->db->query("SHOW COLUMNS FROM vendor_features LIKE 'image'");
			if (!$check_image || $check_image->num_rows() == 0)
			{
				$this->db->query("ALTER TABLE vendor_features ADD COLUMN `image` VARCHAR(255) NULL DEFAULT NULL AFTER `feature_name`");
			}
		} catch (Exception $e) {
			log_message('debug', 'Could not ensure vendor_features image column: ' . $e->getMessage());
		}
	}

	/**
	 * Upload feature image
	 *
	 * @return void
	 */
	public function upload_feature_image()
	{
		$feature_id = $this->input->post('feature_id');
		
		if (empty($feature_id)) {
			$response = array('success' => false, 'message' => 'Feature ID is required');
			echo json_encode($response);
			return;
		}

		// Ensure image column exists
		$this->_ensure_vendor_features_image_column();

		// Get feature info
		$this->db->where('id', $feature_id);
		$feature = $this->db->get('vendor_features')->row_array();

		if (!$feature) {
			$response = array('success' => false, 'message' => 'Feature not found');
			echo json_encode($response);
			return;
		}

		// Upload configuration
		$upload_path = './uploads/features/';
		if (!is_dir($upload_path)) {
			mkdir($upload_path, 0755, true);
		}

		$config['upload_path'] = $upload_path;
		$config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
		$config['max_size'] = 2048; // 2MB
		$config['file_name'] = 'feature_' . $feature_id . '_' . time();
		$config['overwrite'] = false;

		$this->upload->initialize($config);

		if ($this->upload->do_upload('feature_image')) {
			$upload_data = $this->upload->data();
			$image_path = 'features/' . $upload_data['file_name'];

			// Delete old image if exists
			if (!empty($feature['image'])) {
				$old_image_path = './uploads/' . $feature['image'];
				if (file_exists($old_image_path)) {
					unlink($old_image_path);
				}
			}

			// Update database
			$this->db->where('id', $feature_id);
			$this->db->update('vendor_features', array('image' => $image_path, 'updated_at' => date('Y-m-d H:i:s')));

			// Sync to frontend
			$this->_sync_feature_image_to_frontend($image_path);

			$response = array(
				'success' => true,
				'message' => 'Image uploaded successfully',
				'image_url' => base_url('uploads/' . $image_path)
			);
		} else {
			$response = array(
				'success' => false,
				'message' => $this->upload->display_errors('', '')
			);
		}

		echo json_encode($response);
	}

	/**
	 * Delete feature image
	 *
	 * @return void
	 */
	public function delete_feature_image()
	{
		$feature_id = $this->input->post('feature_id');
		
		if (empty($feature_id)) {
			$response = array('success' => false, 'message' => 'Feature ID is required');
			echo json_encode($response);
			return;
		}

		// Get feature info
		$this->db->where('id', $feature_id);
		$feature = $this->db->get('vendor_features')->row_array();

		if (!$feature) {
			$response = array('success' => false, 'message' => 'Feature not found');
			echo json_encode($response);
			return;
		}

		// Delete image file if exists
		if (!empty($feature['image'])) {
			$image_path = './uploads/' . $feature['image'];
			if (file_exists($image_path)) {
				unlink($image_path);
			}

			// Delete from frontend too
			$frontend_path = './frontend/uploads/' . $feature['image'];
			if (file_exists($frontend_path)) {
				unlink($frontend_path);
			}
		}

		// Update database
		$this->db->where('id', $feature_id);
		$this->db->update('vendor_features', array('image' => null, 'updated_at' => date('Y-m-d H:i:s')));

		$response = array('success' => true, 'message' => 'Image deleted successfully');
		echo json_encode($response);
	}

	/**
	 * Sync feature image to frontend directory
	 *
	 * @param string $image_path Image path relative to uploads folder
	 * @return bool TRUE on success, FALSE on failure
	 */
	private function _sync_feature_image_to_frontend($image_path)
	{
		$source_path = './uploads/' . $image_path;
		$target_path = './frontend/uploads/' . $image_path;

		if (!file_exists($source_path)) {
			return false;
		}

		// Create directory if it doesn't exist
		$target_dir = dirname($target_path);
		if (!is_dir($target_dir)) {
			mkdir($target_dir, 0755, true);
		}

		// Copy file
		return copy($source_path, $target_path);
	}

	/**
	 * JSON list of receipt templates.
	 */
	public function receipt_templates()
	{
		$vendor_id = $this->current_vendor['id'];
		$config = $this->Vendor_site_settings_model->get_receipt_config($vendor_id);
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(array('success' => true, 'data' => $config)));
	}

	/**
	 * Set default receipt template.
	 */
	public function receipt_template_set_default()
	{
		$vendor_id = $this->current_vendor['id'];
		$template_id = $this->input->post('template_id');
		if ($template_id === null || $template_id === '') {
			$this->output->set_content_type('application/json')->set_output(json_encode(array('success' => false, 'message' => 'Missing template_id')));
			return;
		}
		$ok = $this->Vendor_site_settings_model->set_default_receipt_template($vendor_id, $template_id);
		$config = $this->Vendor_site_settings_model->get_receipt_config($vendor_id);
		$this->output->set_content_type('application/json')->set_output(json_encode(array(
			'success' => (bool) $ok,
			'message' => $ok ? 'Default template updated' : 'Template not found',
			'data' => $config,
		)));
	}

	/**
	 * Save customize options for a template.
	 */
	public function receipt_template_save()
	{
		$vendor_id = $this->current_vendor['id'];
		$template_id = $this->input->post('template_id');
		if ($template_id === null || $template_id === '') {
			$this->output->set_content_type('application/json')->set_output(json_encode(array('success' => false, 'message' => 'Missing template_id')));
			return;
		}
		$fields_raw = $this->input->post('fields');
		$fields = array();
		if (is_string($fields_raw) && $fields_raw !== '') {
			$decoded = json_decode($fields_raw, true);
			if (is_array($decoded)) {
				$fields = $decoded;
			}
		} elseif (is_array($fields_raw)) {
			$fields = $fields_raw;
		}
		$patch = array(
			'name' => $this->input->post('name'),
			'page_size' => $this->input->post('page_size'),
			'preset_key' => $this->input->post('preset_key'),
			'fields' => $fields,
		);
		$ok = $this->Vendor_site_settings_model->update_receipt_template($vendor_id, $template_id, $patch);
		$config = $this->Vendor_site_settings_model->get_receipt_config($vendor_id);
		$this->output->set_content_type('application/json')->set_output(json_encode(array(
			'success' => (bool) $ok,
			'message' => $ok ? 'Template saved' : 'Template not found',
			'data' => $config,
		)));
	}

	/**
	 * Duplicate a receipt template.
	 */
	public function receipt_template_duplicate()
	{
		$vendor_id = $this->current_vendor['id'];
		$template_id = $this->input->post('template_id');
		if ($template_id === null || $template_id === '') {
			$this->output->set_content_type('application/json')->set_output(json_encode(array('success' => false, 'message' => 'Missing template_id')));
			return;
		}
		$clone = $this->Vendor_site_settings_model->duplicate_receipt_template($vendor_id, $template_id);
		$config = $this->Vendor_site_settings_model->get_receipt_config($vendor_id);
		$this->output->set_content_type('application/json')->set_output(json_encode(array(
			'success' => (bool) $clone,
			'message' => $clone ? 'Template duplicated' : 'Template not found',
			'clone' => $clone,
			'data' => $config,
		)));
	}

	/**
	 * Enabled feature slugs for current vendor (lowercase).
	 */
	private function _receipt_feature_slugs()
	{
		$slugs = array();
		$features = $this->getEnabledFeatures();
		if (!is_array($features)) {
			return $slugs;
		}
		foreach ($features as $f) {
			if (!empty($f['slug'])) {
				$slugs[] = strtolower(trim((string) $f['slug']));
			} elseif (!empty($f['feature_slug'])) {
				$slugs[] = strtolower(trim((string) $f['feature_slug']));
			}
		}
		return array_values(array_unique($slugs));
	}

	/**
	 * Whether any of the given slugs are enabled (true if feature list empty = show all).
	 */
	private function _receipt_has_feature(array $needles, array $slugs)
	{
		if (empty($slugs)) {
			return true;
		}
		foreach ($needles as $n) {
			if (in_array(strtolower($n), $slugs, true)) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Sample receipt payload based on vendor features.
	 */
	private function _receipt_sample_payload(array $company)
	{
		$slugs = $this->_receipt_feature_slugs();
		$has_bookset = $this->_receipt_has_feature(array('bookset', 'booksets', 'book-set'), $slugs);
		$has_uniform = $this->_receipt_has_feature(array('uniforms', 'uniform'), $slugs);
		$has_shoes = $this->_receipt_has_feature(array('shoes', 'shoe'), $slugs);
		$has_individual = $this->_receipt_has_feature(array('individual', 'individual-product', 'individual_product', 'individual-products', 'stationery', 'textbook', 'notebooks'), $slugs);
		$has_school_ctx = $has_bookset || $has_uniform || $has_shoes || $this->_receipt_has_feature(array('schools', 'school'), $slugs);

		$items = array();
		$total = 0.0;
		if ($has_bookset) {
			$bs_json = json_encode(array(
				'bookset_id' => 1,
				'bookset_name' => 'Class 5 Bookset',
				'packages' => array(
					array(
						'package_id' => 11,
						'package_name' => 'Core Textbooks',
						'package_offer_price' => 1299,
						'package_price' => 1299,
						'gst' => 0,
						'hsn' => '4901',
						'products' => array(
							array('display_name' => 'English Reader', 'quantity' => 1, 'unit_price' => 450, 'total_price' => 450, 'gst' => 0, 'hsn' => '4901'),
							array('display_name' => 'Mathematics', 'quantity' => 1, 'unit_price' => 499, 'total_price' => 499, 'gst' => 0, 'hsn' => '4901'),
							array('display_name' => 'Science', 'quantity' => 1, 'unit_price' => 350, 'total_price' => 350, 'gst' => 0, 'hsn' => '4901'),
						),
					),
					array(
						'package_id' => 12,
						'package_name' => 'Notebooks Pack',
						'package_offer_price' => 700,
						'package_price' => 700,
						'gst' => 12,
						'hsn' => '4820',
						'products' => array(
							array('display_name' => 'Ruled Notebook (200pg)', 'quantity' => 4, 'unit_price' => 100, 'total_price' => 400, 'gst' => 12, 'hsn' => '4820'),
							array('display_name' => 'Drawing Book', 'quantity' => 2, 'unit_price' => 150, 'total_price' => 300, 'gst' => 12, 'hsn' => '4820'),
						),
					),
				),
			));
			$items[] = array(
				'product_title' => 'Class 5 Bookset',
				'product_qty' => 1,
				'product_price' => 1999,
				'total_price' => 1999,
				'hsn' => '4901',
				'product_gst' => 0,
				'total_gst_amt' => 0,
				'is_bookset' => 1,
				'has_products' => 1,
				'package_id' => '11,12',
				'bookset_packages_json' => $bs_json,
			);
			$total += 1999;
		}
		if ($has_uniform) {
			$items[] = array('product_title' => 'School Uniform Shirt', 'product_qty' => 1, 'product_price' => 650, 'total_price' => 650, 'hsn' => '6205', 'product_gst' => 5, 'total_gst_amt' => 30.95);
			$total += 650;
		}
		if ($has_shoes) {
			$items[] = array('product_title' => 'School Shoes', 'product_qty' => 1, 'product_price' => 899, 'total_price' => 899, 'hsn' => '6403', 'product_gst' => 12, 'total_gst_amt' => 96.32);
			$total += 899;
		}
		if ($has_individual || empty($items)) {
			$items[] = array('product_title' => 'Notebook Pack', 'product_qty' => 2, 'product_price' => 220, 'total_price' => 440, 'hsn' => '4820', 'product_gst' => 12, 'total_gst_amt' => 47.14);
			$total += 440;
		}

		$discount = 100.00;
		$delivery = 60.00;
		$payable = max(0, $total - $discount + $delivery);

		$order = array(
			'order_unique_id' => 'ORD-1001',
			'order_date' => date('d M Y · h:i A'),
			'invoice_no' => 'INV/' . ((int)date('n') >= 4 ? date('y') . '-' . date('y', strtotime('+1 year')) : date('y', strtotime('-1 year')) . '-' . date('y')) . '/001',
			'user_name' => 'Sample Customer',
			'user_phone' => '9876543210',
			'user_email' => 'customer@example.com',
			'payment_method' => 'Online',
			'payment_status' => 'success',
			'school_name' => '',
			'student_name' => '',
			'grade_name' => '',
			'payable_amt' => $payable,
			'discount_amt' => $discount,
			'delivery_charge' => $delivery,
			'currency_code' => '₹',
		);
		if ($has_school_ctx) {
			$order['school_name'] = 'Sample Public School';
			$order['student_name'] = 'Aarav Sharma';
			$order['grade_name'] = 'Class 5';
		}

		return array(
			'feature_ctx' => array(
				'school' => $has_school_ctx,
				'student' => $has_school_ctx,
			),
			'company' => array(
				'name' => !empty($company['name']) ? $company['name'] : (!empty($this->current_vendor['name']) ? $this->current_vendor['name'] : 'Your Company'),
				'address' => !empty($company['address']) ? $company['address'] : '',
				'pincode' => !empty($company['pincode']) ? $company['pincode'] : '',
				'gstin' => !empty($company['gstin']) ? $company['gstin'] : '',
				'pan' => !empty($company['pan']) ? $company['pan'] : '',
				'phone' => isset($company['contact_number']) ? $company['contact_number'] : '',
				'logo_src' => '',
			),
			'order' => $order,
			'items' => $items,
			'shipping' => array(
				'name' => 'Sample Customer',
				'address' => '12 Sample Street',
				'city' => 'Pune',
				'state' => 'Maharashtra',
				'pincode' => '411001',
				'mobile_no' => '9876543210',
			),
			'footer_note' => 'Thank you for your order.',
		);
	}

	/**
	 * Resolve vendor logo for invoice preview (base64 data URI), or empty string.
	 *
	 * @param	int	$vendor_id
	 * @return	string
	 */
	private function _preview_invoice_logo_src($vendor_id)
	{
		$logo_rel = '';
		$settings = $this->Vendor_site_settings_model->get_settings($vendor_id);
		if (!empty($settings['logo_path'])) {
			$logo_rel = ltrim((string) $settings['logo_path'], '/');
		}
		if ($logo_rel === '' && $this->db->table_exists('erp_clients')) {
			$row = $this->db->select('logo')->from('erp_clients')->limit(1)->get()->row_array();
			if (!empty($row['logo'])) {
				$logo_rel = ltrim((string) $row['logo'], '/');
			}
		}
		if ($logo_rel === '') {
			return '';
		}

		$candidates = array(
			FCPATH . $logo_rel,
			dirname(FCPATH) . '/' . $logo_rel,
			dirname(FCPATH) . '/frontend/' . $logo_rel,
		);
		foreach ($candidates as $path) {
			if (!is_file($path)) {
				continue;
			}
			$data = @file_get_contents($path);
			if ($data === false || strlen($data) < 1) {
				continue;
			}
			$info = @getimagesize($path);
			$mime = ($info && !empty($info['mime'])) ? $info['mime'] : 'image/png';
			return 'data:' . $mime . ';base64,' . base64_encode($data);
		}
		return '';
	}

	/**
	 * HTML preview of Tax Invoice template (same UI as Download Invoice / invoice_bill).
	 */
	public function receipt_template_preview($template_id = null)
	{
		$vendor_id = $this->current_vendor['id'];
		if ($template_id === null || $template_id === '') {
			$template_id = $this->input->get('template_id');
		}
		$template = $this->Vendor_site_settings_model->get_receipt_template($vendor_id, $template_id);
		if (!$template) {
			show_error('Template not found', 404);
			return;
		}

		$company = array();
		if ($this->db->table_exists('erp_clients')) {
			$cols = array('name', 'address', 'pincode', 'pan', 'gstin');
			if ($this->db->field_exists('contact_number', 'erp_clients')) {
				$cols[] = 'contact_number';
			}
			$row = $this->db->select(implode(', ', $cols))->from('erp_clients')->limit(1)->get()->row_array();
			if (is_array($row)) {
				$company = $row;
			}
		}

		$this->load->helper('common');

		$sample = $this->_receipt_sample_payload($company);
		$page_size = !empty($template['page_size']) ? $template['page_size'] : 'a4';
		$fy = ((int) date('n') >= 4)
			? (date('y') . '-' . date('y', strtotime('+1 year')))
			: (date('y', strtotime('-1 year')) . '-' . date('y'));
		$invoice_no = 'INV/' . $fy . '/001';
		$order_uid = 'ORD-1001';

		$items = array();
		$products = array();
		$order_type_label = 'Individual';
		$sample_school = isset($sample['order']['school_name']) ? $sample['order']['school_name'] : '';
		$sample_grade = isset($sample['order']['grade_name']) ? $sample['order']['grade_name'] : '';

		foreach ($sample['items'] as $it) {
			$is_bookset_sample = !empty($it['is_bookset']);
			if ($is_bookset_sample) {
				$order_type_label = 'Bookset';
			}
			$row = array(
				'product_id' => 0,
				'product_title' => isset($it['product_title']) ? $it['product_title'] : 'Item',
				'product_qty' => isset($it['product_qty']) ? $it['product_qty'] : 1,
				'product_price' => isset($it['product_price']) ? $it['product_price'] : 0,
				'total_price' => isset($it['total_price']) ? $it['total_price'] : 0,
				'hsn' => isset($it['hsn']) ? $it['hsn'] : '4901',
				'product_gst' => isset($it['product_gst']) ? $it['product_gst'] : 0,
				'total_gst_amt' => isset($it['total_gst_amt']) ? $it['total_gst_amt'] : 0,
				'excl_price_total' => 0,
				'order_type' => $is_bookset_sample ? 'bookset' : 'individual',
				'variation_name' => '',
				'school_name' => $sample_school,
				'grade_name' => $sample_grade,
				'class_name' => $sample_grade,
				'has_products' => !empty($it['has_products']) ? 1 : 0,
				'package_id' => isset($it['package_id']) ? $it['package_id'] : '',
				'bookset_packages_json' => isset($it['bookset_packages_json']) ? $it['bookset_packages_json'] : '',
			);
			$gst = (float) $row['total_gst_amt'];
			$tp = (float) $row['total_price'];
			$row['excl_price_total'] = max(0, $tp - $gst);
			$products[] = $row;
			$items[] = (object) $row;
		}

		$company_address = $sample['company']['address'];
		if (!empty($sample['company']['pincode'])) {
			$company_address = trim($company_address . ', ' . $sample['company']['pincode']);
		}

		$logo_src = $this->_preview_invoice_logo_src($vendor_id);
		$tpl_preset = !empty($template['preset_key']) ? strtolower((string) $template['preset_key']) : (!empty($template['id']) ? strtolower((string) $template['id']) : 'tax_invoice');
		$show_delivery_slip = (
			$tpl_preset === 'classic_delivery_note'
			|| $tpl_preset === 'classic_delivery_note_80mm'
			|| $tpl_preset === 'delivery_note'
			|| (!empty($template['id']) && in_array($template['id'], array('classic_delivery_note', 'classic_delivery_note_80mm'), true))
		);
		// Same Tax Invoice header; delivery slip is a cuttable strip at the bottom
		$order_details = array(
			'id' => 0,
			'order_unique_id' => $order_uid,
			'company_name' => $sample['company']['name'],
			'company_address' => $company_address,
			'company_gstin' => !empty($sample['company']['gstin']) ? $sample['company']['gstin'] : '22AAAAA0000A1Z5',
			'company_pan' => !empty($sample['company']['pan']) ? $sample['company']['pan'] : 'AAAAA0000A',
			'company_phone' => $sample['company']['phone'],
			'logo_src' => $logo_src,
			'logo_placeholder' => ($logo_src === ''),
			'user_name' => $sample['order']['user_name'],
			'user_phone' => $sample['order']['user_phone'],
			'user_email' => $sample['order']['user_email'],
			'payable_amt' => $sample['order']['payable_amt'],
			'discount_amt' => $sample['order']['discount_amt'],
			'delivery_charge' => $sample['order']['delivery_charge'],
			'currency_code' => '₹',
			'currency' => 'INR',
			'payment_method' => 'cash',
			'order_date' => date('d M Y') . ' | ' . date('h:i A'),
			'invoice_no' => $invoice_no,
			'invoice_date' => date('d M Y'),
			'shipping' => $sample['shipping'],
			'document_title' => 'Tax Invoice',
			'document_kind' => 'tax_invoice',
			'page_size' => $page_size,
			'show_delivery_slip' => $show_delivery_slip ? 1 : 0,
			'html_preview' => 1,
			'order_type_label' => $order_type_label,
			'items_arr' => $items,
			'products' => $products,
			'cloth_product_ids' => array(),
			'bookset_products' => array(),
			'gst_total' => 0,
			'total_product_discount' => 0,
			'freight_charges' => 0,
			'freight_gst' => 0,
			'freight_charges_excl' => 0,
			'freight_gst_per' => 0,
			'source' => 'pos',
			'student_details' => array(
				array(
					'f_name' => 'Aarav',
					'l_name' => 'Sharma',
					'roll_number' => '12',
				),
			),
			'order_obj' => (object) array(
				'order_unique_id' => $order_uid,
				'invoice_no' => $invoice_no,
				'payment_method' => 'cash',
				'payment_id' => 'PAY-SAMPLE-001',
				'txn_id' => '',
				'source' => 'pos',
				'school_name' => $sample_school,
				'grade_name' => $sample_grade,
			),
		);

		$page_w = array('a4' => '210mm', 'a5' => '148mm', '80mm' => '80mm', '58mm' => '58mm');
		$width = isset($page_w[$page_size]) ? $page_w[$page_size] : '210mm';
		$is_thermal_preview = in_array($page_size, array('80mm', '58mm'), true);
		$page_css = ($page_size === 'a4')
			? 'size: A4; margin: 8mm;'
			: (($page_size === 'a5') ? 'size: A5; margin: 6mm;' : ('size: ' . $width . ' auto; margin: 2mm;'));
		$sheet_pad = $is_thermal_preview ? '6px' : '14px';
		$toolbar_max = $is_thermal_preview ? 'max-width: 420px;' : ('max-width: calc(' . $width . ' + 48px);');
		$stage_max = $is_thermal_preview ? 'max-width: 420px;' : ('max-width: calc(' . $width . ' + 48px);');
		$preview_label = 'Tax Invoice';
		if ($show_delivery_slip) {
			$preview_label = 'Classic + Delivery Note';
		}
		if ($is_thermal_preview) {
			$preview_label .= ' · ' . strtoupper($page_size) . ' thermal';
		} else {
			$preview_label .= ' preview · ' . strtoupper($page_size);
		}

		$extra_css = '
			html, body.invoice { background: #e8edf3 !important; margin: 0 !important; }
			body.invoice { padding: 0 !important; }
			.inv-preview-chrome { min-height: 100vh; padding: 18px 16px 28px; box-sizing: border-box; }
			.inv-preview-toolbar {
				position: sticky; top: 0; z-index: 20;
				display: flex; flex-wrap: wrap; gap: 8px; align-items: center;
				background: rgba(255,255,255,.96); border: 1px solid #dbe3ee; border-radius: 12px;
				padding: 10px 14px; margin: 0 auto 16px; ' . $toolbar_max . '
				box-shadow: 0 6px 18px rgba(15,23,42,.06); backdrop-filter: blur(6px);
			}
			.inv-preview-toolbar button {
				border: 1px solid #cbd5e1; background: #0f172a; color: #fff;
				border-radius: 999px; padding: 7px 14px; font-weight: 700; cursor: pointer; font-size: 13px;
			}
			.inv-preview-toolbar button.secondary { background: #fff; color: #0f172a; }
			.inv-preview-toolbar .meta { color: #64748b; font-size: 13px; margin-left: auto; }
			.inv-preview-stage {
				' . $stage_max . ' margin: 0 auto;
			}
			.inv-preview-sheet {
				width: ' . $width . '; max-width: 100%; margin: 0 auto;
				background: #fff; border: 1px solid #d1d9e6; border-radius: ' . ($is_thermal_preview ? '4px' : '10px') . ';
				box-shadow: 0 18px 40px rgba(15,23,42,.12);
				overflow: hidden; box-sizing: border-box;
			}
			.inv-preview-sheet .panel-body,
			.inv-preview-sheet #page-wrap {
				padding: ' . $sheet_pad . ' !important;
				max-width: none !important;
				width: 100% !important;
				margin: 0 !important;
				border: none !important;
				box-shadow: none !important;
				box-sizing: border-box;
				background: #fff !important;
			}
			body.invoice.invoice-thermal { padding: 0 !important; background: #e8edf3 !important; }
			@media print {
				html, body.invoice { background: #fff !important; }
				.inv-preview-chrome { padding: 0; min-height: 0; }
				.inv-preview-toolbar { display: none !important; }
				.inv-preview-stage, .inv-preview-sheet {
					max-width: 100%; width: 100%; margin: 0; border: 0; border-radius: 0; box-shadow: none;
				}
				.inv-preview-sheet .panel-body,
				.inv-preview-sheet #page-wrap { padding: 0 !important; }
			}
			@page { ' . $page_css . ' }
		';

		$toolbar = '<div class="inv-preview-chrome">'
			. '<div class="inv-preview-toolbar">'
			. '<button type="button" onclick="window.print()">Print</button>'
			. '<button type="button" class="secondary" onclick="window.close()">Close</button>'
			. '<span class="meta">' . htmlspecialchars($preview_label) . '</span>'
			. '</div>'
			. '<div class="inv-preview-stage"><div class="inv-preview-sheet">';
		$close_wrap = '</div></div></div>';

		$html = $this->load->view('invoice/invoice_bill', array('data' => $order_details), TRUE);
		if (stripos($html, '</head>') !== false) {
			$html = preg_replace('/<\/head>/i', '<style>' . $extra_css . '</style></head>', $html, 1);
		}
		if (preg_match('/<body([^>]*)>/i', $html)) {
			$html = preg_replace('/<body([^>]*)>/i', '<body$1>' . $toolbar, $html, 1);
			if (stripos($html, '</body>') !== false) {
				$html = preg_replace('/<\/body>/i', $close_wrap . '</body>', $html, 1);
			} else {
				$html .= $close_wrap;
			}
		} else {
			$html = $toolbar . $html . $close_wrap;
		}
		echo $html;
	}

	/**
	 * Switch the active accounting year in the vendor panel session.
	 *
	 * @return	void
	 */
	public function switch_year()
	{
		$vendor_id = !empty($this->current_vendor['id']) ? (int) $this->current_vendor['id'] : 0;
		$period_key = trim((string) $this->input->post('period_key', TRUE));
		if ($period_key === '') {
			$period_key = trim((string) $this->input->get('period_key', TRUE));
		}

		if ($vendor_id > 0 && $period_key !== '' && !empty($this->available_periods)) {
			foreach ($this->available_periods as $p) {
				if ($p['period_key'] === $period_key) {
					$this->session->set_userdata('vendor_active_period_' . $vendor_id, $period_key);
					break;
				}
			}
		}

		$redirect_url = trim((string) $this->input->post('redirect_url', TRUE));
		if ($redirect_url !== '' && strpos($redirect_url, base_url()) === 0) {
			redirect($redirect_url);
			return;
		}
		$ref = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
		if ($ref !== '' && strpos($ref, base_url()) === 0) {
			redirect($ref);
			return;
		}
		redirect('dashboard');
	}
}

