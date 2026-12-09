<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Vendor Dashboard Controller
 *
 * @package		ERP
 * @subpackage	Controllers
 * @category	Controllers
 * @author		ERP Team
 */

// Load base controller
require_once(APPPATH . 'controllers/Vendor/Vendor_base.php');

class Dashboard extends Vendor_base
{
	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Erp_client_model');
		$this->load->model('Erp_feature_model');
		$this->load->model('Order_model');
		$this->load->model('Individual_product_model');
		$this->load->model('Uniform_model');
		$this->load->model('School_model');
		// Dashboard is always reachable as a landing page; sidebar Overview still uses vendor_has_module('dashboard').
	}
	
	/**
	 * Dashboard index
	 *
	 * @return	void
	 */
	public function index()
	{
		$vendor_id = $this->current_vendor['id'];
		
		// Load enabled features for dynamic dashboard cards
		// Use the same method as index_template.php to ensure consistency
		$data['enabled_features'] = $this->loadEnabledFeatures();
		
		// Prepare dashboard data
		$data['title'] = 'Dashboard - ' . $this->current_vendor['name'];
		$data['current_vendor'] = $this->current_vendor;
		$data['vendor_domain'] = $this->getVendorDomainForUrl();
		
		// Calculate account age
		if (isset($this->current_vendor['created_at']) && !empty($this->current_vendor['created_at'])) {
			try {
				$created = new DateTime($this->current_vendor['created_at']);
				$now = new DateTime();
				$interval = $created->diff($now);
				$data['account_age_days'] = $interval->days;
				$data['account_age_months'] = $interval->m + ($interval->y * 12);
			} catch (Exception $e) {
				$data['account_age_days'] = 0;
				$data['account_age_months'] = 0;
			}
		} else {
			$data['account_age_days'] = 0;
			$data['account_age_months'] = 0;
		}
		
		// Get order counts using the same method as orders page (tbl_order_details)
		$order_counts = $this->Order_model->get_order_status_counts($vendor_id);
		$order_kpis = $this->Order_model->get_order_status_kpis($vendor_id);
		$data['order_kpis'] = $order_kpis;

		// Orders type breakdown (Bookset / Uniform / Shoe / Individual last) — match sidebar visibility
		$typed_order_defs = array(
			array(
				'scope' => 'bookset',
				'label' => 'Bookset Orders',
				'icon' => 'isax-book',
				'slugs' => array('bookset', 'booksets'),
				'show_delivery' => TRUE,
			),
			array(
				'scope' => 'uniform',
				'label' => 'Uniform Orders',
				'icon' => 'isax-shopping-bag',
				'slugs' => array('uniforms', 'uniform'),
				'show_delivery' => TRUE,
			),
			array(
				'scope' => 'shoe',
				'label' => 'Shoe Orders',
				'icon' => 'isax-shopping-bag',
				'slugs' => array('shoes', 'shoe'),
				'show_delivery' => TRUE,
			),
			array(
				'scope' => 'individual',
				'label' => 'Individual Orders',
				'icon' => 'isax-box-1',
				'slugs' => array('individual', 'individual-product', 'individual_product', 'individual-products'),
				'show_delivery' => FALSE,
			),
		);

		$enabled_feature_slugs = array();
		if (!empty($data['enabled_features']) && is_array($data['enabled_features'])) {
			foreach ($data['enabled_features'] as $ef) {
				if (!empty($ef['slug'])) {
					$enabled_feature_slugs[] = strtolower(trim((string) $ef['slug']));
				} elseif (!empty($ef['feature_slug'])) {
					$enabled_feature_slugs[] = strtolower(trim((string) $ef['feature_slug']));
				}
			}
		}

		$visible_order_types = array();
		foreach ($typed_order_defs as $tom) {
			$matched = empty($enabled_feature_slugs);
			if (!$matched) {
				foreach ($tom['slugs'] as $slug_check) {
					if (in_array(strtolower($slug_check), $enabled_feature_slugs, TRUE)) {
						$matched = TRUE;
						break;
					}
				}
			}
			if ($matched) {
				$visible_order_types[] = $tom;
			}
		}
		if (empty($visible_order_types)) {
			$visible_order_types = $typed_order_defs;
		}

		$scopes = array();
		foreach ($visible_order_types as $vot) {
			$scopes[] = $vot['scope'];
		}
		$order_kpis_by_type = $this->Order_model->get_order_status_kpis_by_type($vendor_id, $scopes);

		$delivery_scopes = array();
		foreach ($visible_order_types as $vot) {
			if (!empty($vot['show_delivery'])) {
				$delivery_scopes[] = $vot['scope'];
			}
		}
		$delivery_by_type = !empty($delivery_scopes)
			? $this->Order_model->get_undelivered_delivery_counts_by_type($vendor_id, $delivery_scopes)
			: array();

		$data['order_type_sections'] = array();
		foreach ($visible_order_types as $vot) {
			$scope = $vot['scope'];
			$show_delivery = !empty($vot['show_delivery']);
			$data['order_type_sections'][] = array(
				'scope' => $scope,
				'label' => $vot['label'],
				'icon' => $vot['icon'],
				'kpis' => isset($order_kpis_by_type[$scope]) ? $order_kpis_by_type[$scope] : array(),
				'show_delivery' => $show_delivery,
				'delivery_pending' => ($show_delivery && isset($delivery_by_type[$scope]))
					? $delivery_by_type[$scope]
					: array(),
			);
		}
		
		// Individual Orders Statistics - using tbl_order_details structure
		$data['individual_orders'] = array(
			'new_order' => isset($order_kpis['pending']['count']) ? $order_kpis['pending']['count'] : (isset($order_counts['pending']) ? $order_counts['pending'] : 0),
			'processing' => isset($order_kpis['processing']['count']) ? $order_kpis['processing']['count'] : (isset($order_counts['processing']) ? $order_counts['processing'] : 0),
			'ready_for_ship' => isset($order_kpis['ready_for_shipment']['count']) ? $order_kpis['ready_for_shipment']['count'] : (isset($order_counts['ready_for_shipment']) ? $order_counts['ready_for_shipment'] : 0),
			'out_for_delivery' => isset($order_kpis['out_for_delivery']['count']) ? $order_kpis['out_for_delivery']['count'] : (isset($order_counts['out_for_delivery']) ? $order_counts['out_for_delivery'] : 0),
			'delivered' => isset($order_kpis['delivered']['count']) ? $order_kpis['delivered']['count'] : 0
		);
		
		// Get return counts (delivered now comes from KPIs)
		$filter_return = array('order_status' => 'return');
		$data['individual_orders']['return'] = $this->Order_model->get_paginated_orders_count($vendor_id, $filter_return);

		// Legacy combined delivery counts (kept for backward compat; UI uses per-type)
		$data['delivery_pending'] = $this->Order_model->get_undelivered_delivery_counts($vendor_id);
		$data['delivery_pending_by_type'] = $delivery_by_type;
		
		// Feature-based statistics (dynamic based on enabled features)
		$data['feature_stats'] = array();
		
		// Map feature slugs to their product types and models
		$feature_config = array(
			'uniforms' => array(
				'product_type' => 'uniform',
				'model' => 'Uniform_model',
				'name' => 'Uniform'
			),
			'stationery' => array(
				'product_type' => 'stationery',
				'model' => null, // Will query directly
				'name' => 'Stationery'
			),
			'textbook' => array(
				'product_type' => 'textbook',
				'model' => null, // Will query directly
				'name' => 'Textbook'
			),
			'notebooks' => array(
				'product_type' => 'notebook',
				'model' => null, // Will query directly
				'name' => 'Notebook'
			)
		);
		
		// Get statistics for each enabled feature
		foreach ($data['enabled_features'] as $feature) {
			$feature_slug = isset($feature['slug']) ? $feature['slug'] : '';
			
			if (isset($feature_config[$feature_slug])) {
				$config = $feature_config[$feature_slug];
				$product_type = $config['product_type'];
				
				// Get order statistics using tbl_order_details (same as orders page)
				// For now, use the same counts for all features since we're using tbl_order_details
				$orders = array(
					'new_order' => isset($order_counts['pending']) ? $order_counts['pending'] : 0,
					'processing' => isset($order_counts['processing']) ? $order_counts['processing'] : 0,
					'ready_for_ship' => 0, // Not used in current system
					'out_for_delivery' => isset($order_counts['out_for_delivery']) ? $order_counts['out_for_delivery'] : 0,
					'delivered' => $this->Order_model->get_paginated_orders_count($vendor_id, array('order_status' => 'delivered'))
				);
				
				// Get product statistics
				$products = $this->getProductStatsByType($vendor_id, $product_type);
				
				$data['feature_stats'][$feature_slug] = array(
					'name' => $config['name'],
					'slug' => $feature_slug,
					'orders' => $orders,
					'products' => $products
				);
			}
		}
		
		// Uniform Orders Statistics (for backward compatibility)
		$data['uniform_orders'] = isset($data['feature_stats']['uniforms']['orders']) 
			? $data['feature_stats']['uniforms']['orders'] 
			: array('new_order' => 0, 'processing' => 0, 'ready_for_ship' => 0, 'out_for_delivery' => 0, 'delivered' => 0);
		
		// Uniform Products Statistics (for backward compatibility)
		$data['uniform_products'] = isset($data['feature_stats']['uniforms']['products']) 
			? $data['feature_stats']['uniforms']['products'] 
			: array('active' => 0, 'inactive' => 0, 'out_of_stock' => 0);
		
		// Aggregate product statistics across all enabled features (for universal Products box)
		$data['product_totals'] = array(
			'active' => 0,
			'inactive' => 0,
			'out_of_stock' => 0
		);
		
		if (!empty($data['feature_stats']) && is_array($data['feature_stats'])) {
			foreach ($data['feature_stats'] as $feature_slug => $stats) {
				if (isset($stats['products']) && is_array($stats['products'])) {
					foreach (array('active', 'inactive', 'out_of_stock') as $key) {
						if (isset($stats['products'][$key])) {
							$data['product_totals'][$key] += (int) $stats['products'][$key];
						}
					}
				}
			}
		}
		
		// School Statistics
		$data['schools'] = array(
			'active' => $this->School_model->getTotalSchoolsByVendor($vendor_id, array('status' => 'active')),
			'inactive' => $this->School_model->getTotalSchoolsByVendor($vendor_id, array('status' => 'inactive'))
		);
		
		// Bookset statistics (active / inactive)
		$data['booksets'] = array(
			'active' => 0,
			'inactive' => 0,
		);
		
		// Only calculate if booksets table exists
		if ($this->db->table_exists('erp_booksets')) {
			$has_ap = $this->db->field_exists('accounting_period', 'erp_booksets');
			$ap_key = $this->getActivePeriodKey();
			$this->db->where('status', 'active');
			if ($has_ap) {
				$this->db->where('accounting_period', $ap_key);
			}
			$data['booksets']['active'] = $this->db->count_all_results('erp_booksets');
			
			$this->db->where('status', 'inactive');
			if ($has_ap) {
				$this->db->where('accounting_period', $ap_key);
			}
			$data['booksets']['inactive'] = $this->db->count_all_results('erp_booksets');
		}
		
		$data['breadcrumb'] = array(
			array('label' => 'Dashboard', 'active' => true)
		);
		
		// Load content view
		$data['content'] = $this->load->view('vendor/dashboard/index', $data, TRUE);
		
		// Load main layout
		$this->load->view('vendor/layouts/index_template', $data);
	}
	
	/**
	 * Get order count by product type and status
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @param	string	$product_type	Product type (uniform, stationery, textbook, notebook)
	 * @param	string	$order_status	Order status
	 * @return	int	Count of orders
	 */
	private function getOrderCountByProductType($vendor_id, $product_type, $order_status)
	{
		$this->db->select('COUNT(DISTINCT erp_orders.id) as count');
		$this->db->from('erp_orders');
		$this->db->join('erp_order_items', 'erp_order_items.order_id = erp_orders.id', 'inner');
		$this->db->where('erp_orders.vendor_id', $vendor_id);
		$this->db->where('erp_orders.order_status', $order_status);
		$this->db->where('erp_order_items.product_type', $product_type);
		
		$query = $this->db->get();
		$result = $query->row_array();
		
		return isset($result['count']) ? (int)$result['count'] : 0;
	}
	
	/**
	 * Get product statistics by type
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @param	string	$product_type	Product type (uniform, stationery, textbook, notebook)
	 * @return	array	Array with active, inactive, and out_of_stock counts
	 */
	private function getProductStatsByType($vendor_id, $product_type)
	{
		$stats = array('active' => 0, 'inactive' => 0, 'out_of_stock' => 0);
		
		switch ($product_type) {
			case 'uniform':
				$stats['active'] = $this->Uniform_model->getUniformCountByStatus($vendor_id, 'active');
				$stats['inactive'] = $this->Uniform_model->getUniformCountByStatus($vendor_id, 'inactive');
				$stats['out_of_stock'] = $this->Uniform_model->getOutOfStockCount($vendor_id);
				break;
				
			case 'stationery':
				// Query erp_stationery table
				$this->db->where('vendor_id', $vendor_id);
				$this->db->where('status', 'active');
				$stats['active'] = $this->db->count_all_results('erp_stationery');
				
				$this->db->where('vendor_id', $vendor_id);
				$this->db->where('status', 'inactive');
				$stats['inactive'] = $this->db->count_all_results('erp_stationery');
				
				// Stock quantity not available yet - set to 0
				$stats['out_of_stock'] = 0;
				break;
				
			case 'textbook':
				// Query erp_textbooks table
				$this->db->where('vendor_id', $vendor_id);
				$this->db->where('status', 'active');
				$stats['active'] = $this->db->count_all_results('erp_textbooks');
				
				$this->db->where('vendor_id', $vendor_id);
				$this->db->where('status', 'inactive');
				$stats['inactive'] = $this->db->count_all_results('erp_textbooks');
				
				// Stock quantity not available yet - set to 0
				$stats['out_of_stock'] = 0;
				break;
				
			case 'notebook':
				// Query erp_notebooks table
				$this->db->where('vendor_id', $vendor_id);
				$this->db->where('status', 'active');
				$stats['active'] = $this->db->count_all_results('erp_notebooks');
				
				$this->db->where('vendor_id', $vendor_id);
				$this->db->where('status', 'inactive');
				$stats['inactive'] = $this->db->count_all_results('erp_notebooks');
				
				// Stock quantity not available yet - set to 0
				$stats['out_of_stock'] = 0;
				break;
		}
		
		return $stats;
	}
	
	/**
	 * Load enabled features (same logic as index_template.php)
	 *
	 * @return	array	Array of enabled features
	 */
	private function loadEnabledFeatures()
	{
		$enabled_features = array();
		
		if (!isset($this->current_vendor['id']))
		{
			return $enabled_features;
		}
		
		// Try to load from vendor database first (preferred method)
		if (!empty($this->current_vendor['database_name'])) {
			try {
				// Check if vendor_features table exists in vendor database
				$table_check = $this->db->query("SHOW TABLES LIKE 'vendor_features'");
				if ($table_check && $table_check->num_rows() > 0) {
					$this->db->select('*');
					$this->db->from('vendor_features');
					$this->db->where('is_enabled', 1);
					$this->db->order_by('feature_id', 'ASC');
					$query = $this->db->get();
					
					if ($query && $query->num_rows() > 0) {
						$all_vendor_features = $query->result_array();
						
						// Get parent_id information from master database to filter main categories
						$feature_parent_map = array();
						$feature_active_map = array();
						$feature_slug_map = array();
						$feature_name_map = array();
						
						try {
							// Temporarily switch to master database
							$this->load->database('default', FALSE, TRUE);
							$master_db = $this->db;
							
							// Get feature IDs to check
							$feature_ids = array();
							foreach ($all_vendor_features as $vf) {
								$feature_ids[] = (int)$vf['feature_id'];
							}
							
							if (!empty($feature_ids)) {
								$master_db->select('id, parent_id, is_active, slug, name');
								$master_db->from('erp_features');
								$master_db->where_in('id', $feature_ids);
								$master_query = $master_db->get();
								
								if ($master_query && $master_query->num_rows() > 0) {
									foreach ($master_query->result_array() as $mf) {
										$feature_parent_map[$mf['id']] = $mf['parent_id'];
										$feature_active_map[$mf['id']] = $mf['is_active'];
										$feature_slug_map[$mf['id']] = $mf['slug'];
										$feature_name_map[$mf['id']] = $mf['name'];
									}
								}
							}
							
							// Switch back to vendor database
							if (!empty($this->current_vendor['database_name'])) {
								$this->load->library('Tenant');
								$this->tenant->switchDatabase($this->current_vendor);
							}
						} catch (Exception $e) {
							log_message('error', 'Error loading feature parent info: ' . $e->getMessage());
							// Switch back to vendor database
							if (!empty($this->current_vendor['database_name'])) {
								$this->load->library('Tenant');
								$this->tenant->switchDatabase($this->current_vendor);
							}
						}
						
						// Build the enabled features list from the vendor's own enabled
						// features (same logic as index_template.php). Master data is only
						// used to filter out subcategories and inactive features. When a
						// feature is missing from the master erp_features table (e.g. a
						// custom/legacy feature such as "cloths"), default to including it
						// as a main category so the sidebar stays consistent with the rest
						// of the pages, which rely on the layout's fallback computation.
						foreach ($all_vendor_features as $vf) {
							$feature_id = (int) $vf['feature_id'];
							$parent_id = isset($feature_parent_map[$feature_id]) ? $feature_parent_map[$feature_id] : NULL;
							$is_active = isset($feature_active_map[$feature_id]) ? $feature_active_map[$feature_id] : 1;
							
							if (empty($feature_parent_map) || (empty($parent_id) && $is_active == 1)) {
								$enabled_features[] = array(
									'id' => $feature_id,
									'slug' => isset($vf['feature_slug']) ? $vf['feature_slug'] : (isset($feature_slug_map[$feature_id]) ? $feature_slug_map[$feature_id] : ''),
									'name' => isset($vf['feature_name']) ? $vf['feature_name'] : (isset($feature_name_map[$feature_id]) ? $feature_name_map[$feature_id] : '')
								);
							}
						}
					}
				}
			} catch (Exception $e) {
				log_message('error', 'Error loading features from vendor database: ' . $e->getMessage());
			}
		}
		
		// Fallback to master database check if no features found
		if (empty($enabled_features)) {
			$vendor_features = $this->Erp_client_model->getClientFeatures($this->current_vendor['id']);
			
			foreach ($vendor_features as $feature) {
				if ($feature['is_enabled'] == 1 && $feature['is_active'] == 1 && empty($feature['parent_id'])) {
					$enabled_features[] = array(
						'id' => $feature['id'],
						'slug' => isset($feature['slug']) ? $feature['slug'] : '',
						'name' => isset($feature['name']) ? $feature['name'] : ''
					);
				}
			}
		}
		
		return $enabled_features;
	}
}

