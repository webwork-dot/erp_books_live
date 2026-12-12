<?php
/**
 * Main Layout Template for Vendor
 * 
 * This file includes header, sidebar, content, and footer
 * All vendor pages should use this layout
 */
// Reconstruct $data array from extracted variables
// CodeIgniter automatically extracts the data array keys as variables
// So we need to reconstruct it for passing to child views
$data = array();
// Get all defined variables
$vars = get_defined_vars();
// Filter out system variables and reconstruct data array
foreach ($vars as $key => $value) {
	// Skip CodeIgniter system variables
	if (!in_array($key, array('CI', 'this', 'data', 'view_data', 'vars'))) {
		$data[$key] = $value;
	}
}

// Load enabled features and subcategories for sidebar FIRST (before loading sidebar)
// Cached in session for 5 minutes to avoid switching DBs (vendor -> master -> vendor) on every page load
if (!isset($data['enabled_features']) && isset($current_vendor['id'])) {
	$CI =& get_instance();
	$feat_cache_key = 'vendor_sidebar_features_' . (int)$current_vendor['id'] . '_' . (isset($current_vendor['database_name']) ? (string)$current_vendor['database_name'] : '');
	$cached_feats = isset($CI->session) ? $CI->session->userdata($feat_cache_key) : NULL;
	if (is_array($cached_feats) && !empty($cached_feats['ts']) && (time() - (int)$cached_feats['ts']) < 300 && isset($cached_feats['enabled_features'])) {
		$data['enabled_features'] = $cached_feats['enabled_features'];
		$data['enabled_subcategories'] = isset($cached_feats['enabled_subcategories']) ? $cached_feats['enabled_subcategories'] : array();
		$enabled_features = $data['enabled_features'];
		$enabled_subcategories = $data['enabled_subcategories'];
	}
}
if (!isset($data['enabled_features']) && isset($current_vendor['id'])) {
	$CI =& get_instance();
	$enabled_features = array();
	$enabled_subcategories = array();

	// Try to load from vendor database first (preferred method)
	if (!empty($current_vendor['database_name'])) {
		try {
			// Since database is already switched, query vendor_features table directly
			// First check if table exists
			$table_check = $CI->db->query("SHOW TABLES LIKE 'vendor_features'");
			if ($table_check && $table_check->num_rows() > 0) {
				$CI->db->select('*');
				$CI->db->from('vendor_features');
				$CI->db->where('is_enabled', 1);
				$CI->db->order_by('feature_id', 'ASC');
				$query = $CI->db->get();

				if ($query && $query->num_rows() > 0) {
					$all_vendor_features = $query->result_array();
					log_message('debug', 'Found ' . count($all_vendor_features) . ' enabled features in vendor database.');

					// Get parent_id information from master database to filter main categories
					$feature_parent_map = array();
					$feature_active_map = array();

					try {
						// Temporarily switch to master database
						$CI->load->database('default', FALSE, TRUE);
						$master_db = $CI->db;

						// Get feature IDs to check
						$feature_ids = array();
						foreach ($all_vendor_features as $vf) {
							$feature_ids[] = (int) $vf['feature_id'];
						}

						if (!empty($feature_ids)) {
							$master_db->select('id, parent_id, is_active');
							$master_db->from('erp_features');
							$master_db->where_in('id', $feature_ids);
							$master_query = $master_db->get();

							if ($master_query && $master_query->num_rows() > 0) {
								foreach ($master_query->result_array() as $mf) {
									$feature_parent_map[$mf['id']] = $mf['parent_id'];
									$feature_active_map[$mf['id']] = $mf['is_active'];
								}
								log_message('debug', 'Loaded parent_id info for ' . count($feature_parent_map) . ' features from master database.');
							} else {
								log_message('warning', 'No features found in master database for IDs: ' . implode(', ', $feature_ids));
							}
						}
					} catch (Exception $e) {
						log_message('error', 'Failed to query master database for feature parent_id: ' . $e->getMessage());
					}

					// Switch back to vendor database
					$CI->load->library('Tenant');
					$CI->tenant->switchDatabase($current_vendor);

					// Filter to only main categories (no parent_id) and active features
					// If we couldn't get parent_id from master, assume all are main categories
					log_message('debug', 'Starting feature filtering. Total features: ' . count($all_vendor_features) . ', Parent map entries: ' . count($feature_parent_map));

					foreach ($all_vendor_features as $vf) {
						$feature_id = (int) $vf['feature_id'];
						$parent_id = isset($feature_parent_map[$feature_id]) ? $feature_parent_map[$feature_id] : NULL;
						$is_active = isset($feature_active_map[$feature_id]) ? $feature_active_map[$feature_id] : 1;

						log_message('debug', 'Feature ID: ' . $feature_id . ', Name: ' . $vf['feature_name'] . ', Parent ID: ' . ($parent_id ? $parent_id : 'NULL') . ', Active: ' . $is_active);

						// Only include main categories (no parent_id) and active features
						// If parent_id map is empty (master DB query failed), include all features
						if (empty($feature_parent_map)) {
							// Master DB query failed or returned no results - include all features
							log_message('debug', 'Including feature (no parent map): ' . $vf['feature_name']);
							$enabled_features[] = array(
								'id' => $feature_id,
								'name' => $vf['feature_name'],
								'slug' => $vf['feature_slug'],
								'is_enabled' => 1,
								'is_active' => 1
							);
						} elseif (empty($parent_id) && $is_active == 1) {
							// Main category (no parent) and active
							log_message('debug', 'Including main category feature: ' . $vf['feature_name']);
							$enabled_features[] = array(
								'id' => $feature_id,
								'name' => $vf['feature_name'],
								'slug' => $vf['feature_slug'],
								'is_enabled' => 1,
								'is_active' => 1
							);
						} else {
							log_message('debug', 'Excluding feature (has parent or inactive): ' . $vf['feature_name'] . ' - Parent: ' . ($parent_id ? $parent_id : 'NULL') . ', Active: ' . $is_active);
						}
					}

					log_message('info', 'After filtering, ' . count($enabled_features) . ' main category features will be shown in sidebar out of ' . count($all_vendor_features) . ' total enabled features.');

					// Get enabled subcategories from vendor database
					$CI->db->select('*');
					$CI->db->from('vendor_feature_subcategories');
					$CI->db->where('is_enabled', 1);
					$subcat_query = $CI->db->get();

					if ($subcat_query && $subcat_query->num_rows() > 0) {
						$subcategories = $subcat_query->result_array();
						foreach ($subcategories as $subcat) {
							$feature_id = (int) $subcat['feature_id'];
							if (!isset($enabled_subcategories[$feature_id])) {
								$enabled_subcategories[$feature_id] = array();
							}
							$enabled_subcategories[$feature_id][] = array(
								'id' => $subcat['subcategory_id'],
								'name' => $subcat['subcategory_name'],
								'slug' => $subcat['subcategory_slug'],
								'is_enabled' => 1,
								'is_active' => 1
							);
						}
					} else {
						log_message('debug', 'No enabled subcategories found in vendor_feature_subcategories table.');
					}
				} else {
					log_message('debug', 'No enabled features found in vendor_features table (query returned 0 rows) for vendor: ' . $current_vendor['database_name']);
				}
			} else {
				log_message('debug', 'vendor_features table does not exist in vendor database: ' . $current_vendor['database_name']);
			}
		} catch (Exception $e) {
			log_message('error', 'Failed to load features from vendor database: ' . $e->getMessage());
			// Ensure we're back on vendor database
			if (!empty($current_vendor['database_name'])) {
				$CI->load->library('Tenant');
				$CI->tenant->switchDatabase($current_vendor);
			}
		}
	}

	// Fallback to master database if vendor database query failed or empty
	if (empty($enabled_features)) {
		$CI->load->model('Erp_client_model');
		$CI->load->model('Erp_feature_model');

		// Temporarily switch back to master database for this query
		$CI->load->database('default', FALSE, TRUE);

		$vendor_features = $CI->Erp_client_model->getClientFeatures($current_vendor['id']);

		// Switch back to vendor database
		if (!empty($current_vendor['database_name'])) {
			$CI->load->library('Tenant');
			$CI->tenant->switchDatabase($current_vendor);
		}

		// Get only main categories (no parent_id)
		foreach ($vendor_features as $feature) {
			if ($feature['is_enabled'] == 1 && $feature['is_active'] == 1 && empty($feature['parent_id'])) {
				$enabled_features[] = $feature;
			}
		}

		// Get enabled subcategories
		$CI->load->database('default', FALSE, TRUE);
		$vendor_subcategories = $CI->Erp_client_model->getClientSubcategories($current_vendor['id']);

		// Switch back to vendor database
		if (!empty($current_vendor['database_name'])) {
			$CI->load->library('Tenant');
			$CI->tenant->switchDatabase($current_vendor);
		}

		foreach ($vendor_subcategories as $subcat) {
			if (isset($subcat['is_enabled']) && $subcat['is_enabled'] == 1) {
				$feature_id = (int) $subcat['feature_id'];
				if (!isset($enabled_subcategories[$feature_id])) {
					$enabled_subcategories[$feature_id] = array();
				}
				// Get full subcategory details
				$CI->load->database('default', FALSE, TRUE);
				$subcat_details = $CI->Erp_feature_model->getFeatureById($subcat['subcategory_id']);

				// Switch back to vendor database
				if (!empty($current_vendor['database_name'])) {
					$CI->load->library('Tenant');
					$CI->tenant->switchDatabase($current_vendor);
				}

				if ($subcat_details && $subcat_details['is_active'] == 1) {
					$enabled_subcategories[$feature_id][] = $subcat_details;
				}
			}
		}
	}

	$data['enabled_features'] = $enabled_features;
	$data['enabled_subcategories'] = $enabled_subcategories;

	if (isset($CI->session) && isset($feat_cache_key)) {
		$CI->session->set_userdata($feat_cache_key, array(
			'ts' => time(),
			'enabled_features' => $enabled_features,
			'enabled_subcategories' => $enabled_subcategories
		));
	}

	// Also set as variables for direct access in views
	$enabled_features = $enabled_features;
	$enabled_subcategories = $enabled_subcategories;

	log_message('debug', 'Final enabled_features count: ' . count($enabled_features) . ' for vendor: ' . (isset($current_vendor['name']) ? $current_vendor['name'] : 'unknown'));
}

// Calculate total product count for vendor only when features are empty (otherwise sidebar already shows Products)
if (!isset($data['total_products_count'])) {
	if (!empty($data['enabled_features'])) {
		$data['total_products_count'] = 1;
	} else {
		$data['total_products_count'] = 0;
	}
}

// Sidebar badges: New Order (pending) counts by product type (cached 45s in session)
if (!isset($data['sidebar_new_order_counts'])) {
	$sidebar_new_order_counts = array(
		'bookset' => 0,
		'uniform' => 0,
		'individual' => 0,
		'shoe' => 0
	);
	try {
		$CI =& get_instance();
		$vendor_id_for_counts = isset($current_vendor['id']) ? (int) $current_vendor['id'] : 0;
		$staff_id_for_counts = isset($CI->session) ? (int) $CI->session->userdata('vendor_staff_id') : 0;
		$staff_wh_for_counts = array();
		$stall_only_badges = false;
		if ($staff_id_for_counts > 0 && isset($CI->session)) {
			$raw_wh = $CI->session->userdata('vendor_staff_warehouse_ids');
			if (is_array($raw_wh)) {
				$staff_wh_for_counts = array_values(array_filter(array_map('intval', $raw_wh)));
			}
			$staff_modules = $CI->session->userdata('vendor_staff_modules');
			if (is_array($staff_modules)) {
				$has_orders_all = in_array('orders', $staff_modules, true);
				$has_stall = in_array('orders_stall', $staff_modules, true);
				$has_other_channels = in_array('orders_store', $staff_modules, true)
					|| in_array('orders_home', $staff_modules, true)
					|| in_array('orders_school', $staff_modules, true);
				// Stall-channel staff: badges only for their assigned stall(s).
				$stall_only_badges = (!$has_orders_all && $has_stall && !$has_other_channels);
			}
			if (!$stall_only_badges) {
				$staff_wh_for_counts = array();
			}
		}
		$wh_cache_part = !empty($staff_wh_for_counts) ? ('wh' . implode('-', $staff_wh_for_counts)) : 'all';
		$badge_cache_key = 'sidebar_new_order_counts_' . $vendor_id_for_counts . '_' . $staff_id_for_counts . '_' . $wh_cache_part . '_' . (isset($current_vendor['database_name']) ? (string)$current_vendor['database_name'] : '');
		$cached_badges = isset($CI->session) ? $CI->session->userdata($badge_cache_key) : NULL;
		if (is_array($cached_badges) && !empty($cached_badges['ts']) && (time() - (int)$cached_badges['ts']) < 45 && isset($cached_badges['counts'])) {
			$sidebar_new_order_counts = $cached_badges['counts'];
		} else {
			$CI->load->model('Order_model');
			$sidebar_new_order_counts = $CI->Order_model->get_sidebar_new_order_counts_by_type(
				$vendor_id_for_counts,
				$staff_wh_for_counts,
				array('stall_only' => $stall_only_badges)
			);
			if (isset($CI->session)) {
				$CI->session->set_userdata($badge_cache_key, array('ts' => time(), 'counts' => $sidebar_new_order_counts));
			}
		}
	} catch (Exception $e) {
		log_message('error', 'Failed to load sidebar new order counts: ' . $e->getMessage());
	}
	$data['sidebar_new_order_counts'] = $sidebar_new_order_counts;
	// Legacy single total (sum) for any old references
	$data['sidebar_new_order_count'] = (int) array_sum($sidebar_new_order_counts);
}
?>
<?php $this->load->view('vendor/layouts/header_template', $data); ?>
<?php $this->load->view('vendor/layouts/sidebar_template', $data); ?>

<div class="page-wrapper">
	<div class="content">
		<?php echo erp_flash_toastr_script(); ?>
		<?php echo isset($content) ? $content : ''; ?>
	</div>
</div>

<!-- Profile Information Modal -->
<div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="profileModalLabel">Profile Information</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="profileForm">
					<div class="mb-3">
						<label for="profile_name" class="form-label">Name <span class="text-danger">*</span></label>
						<input type="text" class="form-control" id="profile_name" name="name" required>
						<div class="invalid-feedback"></div>
					</div>
					<div class="mb-3">
						<label for="profile_address" class="form-label">Address</label>
						<textarea class="form-control" id="profile_address" name="address" rows="3"></textarea>
						<div class="invalid-feedback"></div>
					</div>
					<div class="mb-3">
						<label for="profile_pincode" class="form-label">Pincode</label>
						<input type="text" class="form-control" id="profile_pincode" name="pincode" maxlength="10">
						<div class="invalid-feedback"></div>
					</div>
					<div class="mb-3">
						<label for="profile_pan" class="form-label">PAN</label>
						<input type="text" class="form-control" id="profile_pan" name="pan" maxlength="20"
							placeholder="ABCDE1234F">
						<div class="invalid-feedback"></div>
					</div>
					<div class="mb-3">
						<label for="profile_gstin" class="form-label">GSTIN</label>
						<input type="text" class="form-control" id="profile_gstin" name="gstin" maxlength="20"
							placeholder="29ABCDE1234F1Z5">
						<div class="invalid-feedback"></div>
					</div>
					<div class="mb-3">
						<label for="profile_shop_2_address" class="form-label">Shop No 2 Address <span class="badge bg-light text-secondary ms-1">Optional</span></label>
						<textarea class="form-control" id="profile_shop_2_address" name="shop_2_address" rows="3" placeholder="Enter Shop No 2 address (optional)"></textarea>
						<small class="text-muted d-block mt-1" style="font-size: 12px;">
							<i class="isax isax-info-circle me-1"></i>Appears on invoice below Declaration.
						</small>
						<div class="invalid-feedback"></div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" id="saveProfileBtn">Save Changes</button>
			</div>
		</div>
	</div>
</div>

<script>
	$(document).ready(function () {
		// Load profile data when modal is shown
		$('#profileModal').on('show.bs.modal', function () {
			loadProfileData();
		});

		// Load profile data
		function loadProfileData() {
			$.ajax({
				url: '<?php echo base_url(); ?>profile/get_profile',
				type: 'GET',
				dataType: 'json',
				success: function (response) {
					if (response.success && response.data) {
						$('#profile_name').val(response.data.name || '');
						$('#profile_address').val(response.data.address || '');
						$('#profile_shop_2_address').val(response.data.shop_2_address || '');
						$('#profile_pincode').val(response.data.pincode || '');
						$('#profile_pan').val(response.data.pan || '');
						$('#profile_gstin').val(response.data.gstin || '');

						// Clear any previous validation errors
						$('.form-control').removeClass('is-invalid');
						$('.invalid-feedback').text('');
					} else {
						if (window.ErpToast) { ErpToast.error(response.message || 'Unknown error'); }
						else { alert('Failed to load profile data: ' + (response.message || 'Unknown error')); }
					}
				},
				error: function (xhr, status, error) {
					console.error('Error loading profile:', error);
					if (window.ErpToast) { ErpToast.error('Failed to load profile data. Please try again.'); }
					else { alert('Failed to load profile data. Please try again.'); }
				}
			});
		}

		// Save profile data
		$('#saveProfileBtn').on('click', function () {
			var $btn = $(this);
			var originalText = $btn.html();

			// Disable button and show loading
			$btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Saving...');

			// Clear previous validation errors
			$('.form-control').removeClass('is-invalid');
			$('.invalid-feedback').text('');

			// Get form data
			var formData = {
				name: $('#profile_name').val(),
				address: $('#profile_address').val(),
				shop_2_address: $('#profile_shop_2_address').val(),
				pincode: $('#profile_pincode').val(),
				pan: $('#profile_pan').val(),
				gstin: $('#profile_gstin').val()
			};

			$.ajax({
				url: '<?php echo base_url(); ?>profile/update_profile',
				type: 'POST',
				data: formData,
				dataType: 'json',
				success: function (response) {
					if (response.success) {
						if (window.ErpToast) { ErpToast.success('Profile updated successfully!'); }
						else { alert('Profile updated successfully!'); }

						// Close modal
						$('#profileModal').modal('hide');

						// Optionally reload page to reflect changes in header
						location.reload();
					} else {
						// Show validation errors
						if (response.errors) {
							$.each(response.errors, function (field, error) {
								var $field = $('#profile_' + field);
								$field.addClass('is-invalid');
								$field.siblings('.invalid-feedback').text(error);
							});
						} else {
							if (window.ErpToast) { ErpToast.error(response.message || 'Unknown error'); }
							else { alert('Failed to update profile: ' + (response.message || 'Unknown error')); }
						}
					}
				},
				error: function (xhr, status, error) {
					console.error('Error updating profile:', error);
					if (window.ErpToast) { ErpToast.error('Failed to update profile. Please try again.'); }
					else { alert('Failed to update profile. Please try again.'); }
				},
				complete: function () {
					// Re-enable button
					$btn.prop('disabled', false).html(originalText);
				}
			});
		});
	});
</script>

<?php $this->load->view('vendor/layouts/footer_template', $data); ?>