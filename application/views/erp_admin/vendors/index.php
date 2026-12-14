<?php
$filters = isset($filters) && is_array($filters) ? $filters : array();
$current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
$per_page = isset($per_page) ? max(1, (int)$per_page) : 10;
$total_vendors = isset($total_vendors) ? (int)$total_vendors : 0;
$total_pages = isset($total_pages) ? (int)$total_pages : 0;
$stats_total = isset($stats_total) ? (int)$stats_total : $total_vendors;
$stats_active = isset($stats_active) ? (int)$stats_active : 0;
$stats_suspended = isset($stats_suspended) ? (int)$stats_suspended : 0;
$filter_status = isset($filters['status']) ? (string)$filters['status'] : '';
$filter_search = isset($filters['search']) ? (string)$filters['search'] : '';

ob_start();
?>
<a href="<?php echo base_url('erp-admin/vendors/sync_structure_all'); ?>"
   onclick="return confirm('1) Update erp_master from vendor_schema.sql\n2) Sync missing tables/columns into ALL vendor databases\n\nADD-only — does not delete data.');"
   class="btn btn-sm btn-outline-warning">
	<i class="isax isax-document-text me-1"></i>Sync All Structures
</a>
<a href="<?php echo base_url('erp-admin/vendors/add'); ?>" class="btn btn-sm btn-primary">
	<i class="isax isax-add me-1"></i>Add Vendor
</a>
<?php
$actions_html = ob_get_clean();
$this->load->view('erp_admin/layouts/partials/page_topbar', array(
	'title' => 'Vendors',
	'subtitle' => 'Manage tenant vendors, sync health & features',
	'back_url' => '',
	'actions_html' => $actions_html
));
?>

<style>
.av-vendor-cell {
	display: flex;
	align-items: center;
	gap: 0.7rem;
	min-width: 0;
}
.av-vendor-avatar {
	width: 36px;
	height: 36px;
	border-radius: 10px;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
	font-size: 0.78rem;
	font-weight: 700;
	letter-spacing: 0.02em;
	color: #6D28D9;
	background: linear-gradient(180deg, #F6F2FF 0%, #EDE4FF 100%);
	border: 1px solid #E9DFFF;
	overflow: hidden;
	padding: 0;
}
.av-vendor-avatar img {
	width: 100%;
	height: 100%;
	object-fit: contain;
	background: #fff;
	display: block;
}
.av-actions {
	display: inline-flex;
	align-items: center;
	justify-content: flex-end;
	gap: 0.3rem;
	flex-wrap: wrap;
}
.av-actions .btn {
	width: 30px;
	height: 30px;
	padding: 0;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	border-radius: 8px;
}
.av-vendor-meta { min-width: 0; }
.av-vendor-name {
	margin: 0;
	font-size: 0.9rem;
	font-weight: 650;
	color: #0f172a;
	line-height: 1.25;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.av-vendor-db {
	margin: 0.1rem 0 0;
	font-size: 0.72rem;
	color: #64748b;
	font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.av-domain {
	font-size: 0.82rem;
	color: #334155;
	word-break: break-all;
}
.av-status-wrap {
	display: inline-flex;
	align-items: center;
	gap: 0.55rem;
}
.av-status-wrap .form-check-input {
	width: 2.1rem;
	height: 1.15rem;
	cursor: pointer;
	margin: 0;
}
.av-status-wrap .form-check {
	margin: 0;
	min-height: 0;
	padding-left: 0;
	display: inline-flex;
	align-items: center;
	gap: 0.45rem;
}
.av-status-wrap .form-check-label {
	margin: 0;
	cursor: pointer;
}
.erp-row-actions .dropdown-item.is-danger {
	color: #b91c1c;
}
.erp-row-actions .dropdown-item.is-danger:hover {
	background: #fef2f2;
	color: #991b1b;
}
.erp-kpi-row.av-kpi-row {
	grid-template-columns: repeat(3, minmax(0, 1fr));
	max-width: 720px;
}
@media (max-width: 767.98px) {
	.erp-kpi-row.av-kpi-row {
		grid-template-columns: 1fr;
		max-width: none;
	}
}
</style>

<div class="erp-kpi-row av-kpi-row">
	<a href="<?php echo base_url('erp-admin/vendors'); ?>" class="erp-kpi-card is-purple text-decoration-none <?php echo $filter_status === '' ? 'is-active' : ''; ?>">
		<div class="erp-kpi-copy">
			<div class="erp-kpi-label">Total Vendors</div>
			<div class="erp-kpi-value"><?php echo $stats_total; ?></div>
		</div>
		<span class="erp-kpi-icon"><i class="isax isax-shapes5"></i></span>
	</a>
	<a href="<?php echo base_url('erp-admin/vendors?status=active'); ?>" class="erp-kpi-card is-green text-decoration-none <?php echo $filter_status === 'active' ? 'is-active' : ''; ?>">
		<div class="erp-kpi-copy">
			<div class="erp-kpi-label">Active</div>
			<div class="erp-kpi-value"><?php echo $stats_active; ?></div>
		</div>
		<span class="erp-kpi-icon"><i class="isax isax-tick-circle"></i></span>
	</a>
	<a href="<?php echo base_url('erp-admin/vendors?status=suspended'); ?>" class="erp-kpi-card is-amber text-decoration-none <?php echo $filter_status === 'suspended' ? 'is-active' : ''; ?>">
		<div class="erp-kpi-copy">
			<div class="erp-kpi-label">Suspended</div>
			<div class="erp-kpi-value"><?php echo $stats_suspended; ?></div>
		</div>
		<span class="erp-kpi-icon"><i class="isax isax-danger"></i></span>
	</a>
</div>

<form method="get" action="<?php echo base_url('erp-admin/vendors'); ?>" class="erp-filter-bar">
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo htmlspecialchars($filter_search); ?>" placeholder="Name, domain, database…">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Status</label>
			<select name="status" class="form-select">
				<option value="">All Status</option>
				<option value="active" <?php echo $filter_status === 'active' ? 'selected' : ''; ?>>Active</option>
				<option value="suspended" <?php echo $filter_status === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
			</select>
		</div>
		<div class="erp-filter-actions">
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo base_url('erp-admin/vendors'); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
</form>

<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>All Vendors</h6>
		<div class="erp-table-meta"><?php echo $total_vendors; ?> shown<?php echo ($filter_search !== '' || $filter_status !== '') ? ' (filtered)' : ''; ?></div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th style="width:56px;">#</th>
						<th>Vendor</th>
						<th>Domain</th>
						<th>Sync</th>
						<th>Status</th>
						<th class="text-end" style="min-width:210px;">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($vendors)): ?>
						<?php $sr_no = (($current_page - 1) * $per_page) + 1; foreach ($vendors as $vendor): ?>
							<?php
								$name = isset($vendor['name']) ? (string)$vendor['name'] : '';
								$initials = '';
								$parts = preg_split('/\s+/', trim($name));
								if (!empty($parts[0])) {
									$initials .= mb_strtoupper(mb_substr($parts[0], 0, 1));
								}
								if (!empty($parts[1])) {
									$initials .= mb_strtoupper(mb_substr($parts[1], 0, 1));
								}
								if ($initials === '') {
									$initials = 'V';
								}
								$logo_path = '';
								if (!empty($vendor['logo']) && file_exists(FCPATH . $vendor['logo'])) {
									$logo_path = base_url($vendor['logo']);
								} elseif (!empty($vendor['favicon']) && file_exists(FCPATH . $vendor['favicon'])) {
									$logo_path = base_url($vendor['favicon']);
								}
								$sync = isset($vendor['sync_health']) ? $vendor['sync_health'] : array('state' => 'warning', 'label' => 'Unknown', 'details' => '');
								$sync_badge = 'erp-badge-amber';
								if (($sync['state'] ?? '') === 'ok') {
									$sync_badge = 'erp-badge-green';
								} elseif (($sync['state'] ?? '') === 'error') {
									$sync_badge = 'erp-badge-red';
								}
								$is_active = (($vendor['status'] ?? '') === 'active');
							?>
							<tr>
								<td class="text-muted"><?php echo $sr_no++; ?></td>
								<td>
									<div class="av-vendor-cell">
										<span class="av-vendor-avatar" aria-hidden="true">
											<?php if ($logo_path !== ''): ?>
												<img src="<?php echo htmlspecialchars($logo_path); ?>" alt="" onerror="this.style.display='none';var f=this.nextElementSibling;if(f){f.style.display='inline';}">
												<span class="av-vendor-avatar-fallback" style="display:none;"><?php echo htmlspecialchars($initials); ?></span>
											<?php else: ?>
												<?php echo htmlspecialchars($initials); ?>
											<?php endif; ?>
										</span>
										<div class="av-vendor-meta">
											<p class="av-vendor-name"><?php echo htmlspecialchars($name); ?></p>
											<p class="av-vendor-db" title="<?php echo htmlspecialchars($vendor['database_name']); ?>"><?php echo htmlspecialchars($vendor['database_name']); ?></p>
										</div>
									</div>
								</td>
								<td>
									<span class="av-domain"><?php echo htmlspecialchars($vendor['domain']); ?></span>
								</td>
								<td>
									<span class="erp-badge <?php echo $sync_badge; ?>" title="<?php echo htmlspecialchars($sync['details']); ?>">
										<?php echo htmlspecialchars($sync['label']); ?>
									</span>
								</td>
								<td>
									<div class="av-status-wrap">
										<div class="form-check form-switch">
											<input class="form-check-input status-toggle" type="checkbox"
												id="status_<?php echo (int)$vendor['id']; ?>"
												data-vendor-id="<?php echo (int)$vendor['id']; ?>"
												<?php echo $is_active ? 'checked' : ''; ?>>
											<label class="form-check-label" for="status_<?php echo (int)$vendor['id']; ?>">
												<span class="erp-badge <?php echo $is_active ? 'erp-badge-green' : 'erp-badge-amber'; ?>">
													<?php echo $is_active ? 'Active' : 'Suspended'; ?>
												</span>
											</label>
										</div>
									</div>
								</td>
								<td class="text-end">
									<div class="av-actions">
										<a href="<?php echo base_url('erp-admin/vendors/edit/' . $vendor['id']); ?>" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Edit">
											<i class="isax isax-edit"></i>
										</a>
										<a href="<?php echo base_url('erp-admin/vendors/sync_structure/' . $vendor['id']); ?>"
											onclick="return confirm('Refresh erp_master from vendor_schema.sql, then sync missing tables/columns into this vendor? ADD-only — does not delete data.');"
											class="btn btn-sm btn-outline-warning" data-bs-toggle="tooltip" title="Sync Structure">
											<i class="isax isax-document-text"></i>
										</a>
										<a href="<?php echo base_url('erp-admin/vendors/repair_sync/' . $vendor['id']); ?>"
											onclick="return confirm('This will re-sync required master data to this vendor database. Continue?');"
											class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" title="Repair Sync (data)">
											<i class="isax isax-refresh"></i>
										</a>
										<button type="button" class="btn btn-sm btn-outline-info"
											data-bs-toggle="modal" data-bs-target="#featuresModal"
											data-vendor-id="<?php echo (int)$vendor['id']; ?>"
											data-vendor-name="<?php echo htmlspecialchars($name); ?>"
											title="Features">
											<i class="isax isax-shapes5"></i>
										</button>
										<button type="button" class="btn btn-sm btn-outline-secondary"
											data-bs-toggle="modal" data-bs-target="#waSupportEndpointsModal"
											data-vendor-id="<?php echo (int)$vendor['id']; ?>"
											data-vendor-name="<?php echo htmlspecialchars($name); ?>"
											title="WhatsApp Support API">
											<i class="isax isax-message-text"></i>
										</button>
										<a href="<?php echo base_url('erp-admin/vendors/delete/' . $vendor['id']); ?>"
											onclick="return confirm('Are you sure you want to delete this vendor?');"
											class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Delete">
											<i class="isax isax-trash"></i>
										</a>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<?php
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 6,
							'icon' => 'shapes5',
							'message' => 'No vendors found.',
							'submessage' => ($filter_search !== '' || $filter_status !== '')
								? 'Try changing your filters.'
								: 'Create your first vendor to get started.',
							'action_html' => ($filter_search === '' && $filter_status === '')
								? '<a href="' . base_url('erp-admin/vendors/add') . '" class="btn btn-sm btn-primary">Add Vendor</a>'
								: ''
						));
						?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<?php if (!empty($vendors) && $total_pages > 1): ?>
			<div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
				<p class="text-muted mb-0 small">Page <?php echo $current_page; ?> of <?php echo $total_pages; ?></p>
				<nav aria-label="Page navigation">
					<ul class="pagination pagination-sm mb-0">
						<?php if ($current_page > 1): ?>
							<li class="page-item">
								<a class="page-link" href="<?php echo base_url('erp-admin/vendors?' . http_build_query(array_merge($filters, array('page' => $current_page - 1)))); ?>">Previous</a>
							</li>
						<?php else: ?>
							<li class="page-item disabled"><span class="page-link">Previous</span></li>
						<?php endif; ?>

						<?php for ($i = 1; $i <= $total_pages; $i++): ?>
							<?php if ($i == $current_page): ?>
								<li class="page-item active"><span class="page-link"><?php echo $i; ?></span></li>
							<?php else: ?>
								<li class="page-item">
									<a class="page-link" href="<?php echo base_url('erp-admin/vendors?' . http_build_query(array_merge($filters, array('page' => $i)))); ?>"><?php echo $i; ?></a>
								</li>
							<?php endif; ?>
						<?php endfor; ?>

						<?php if ($current_page < $total_pages): ?>
							<li class="page-item">
								<a class="page-link" href="<?php echo base_url('erp-admin/vendors?' . http_build_query(array_merge($filters, array('page' => $current_page + 1)))); ?>">Next</a>
							</li>
						<?php else: ?>
							<li class="page-item disabled"><span class="page-link">Next</span></li>
						<?php endif; ?>
					</ul>
				</nav>
			</div>
		<?php endif; ?>
	</div>
</div>

<!-- WhatsApp Support API Endpoints Modal -->
<div class="modal fade" id="waSupportEndpointsModal" tabindex="-1" aria-labelledby="waSupportEndpointsModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-xl modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="waSupportEndpointsModalLabel">WhatsApp Support API</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body" id="waSupportEndpointsBody">
				<div class="text-center py-4">
					<div class="spinner-border text-primary" role="status"></div>
					<p class="mt-2">Loading endpoints…</p>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-outline-primary" id="waCopyAllEndpointsBtn">Copy all URLs</button>
				<a href="#" class="btn btn-primary" id="waOpenVendorEditBtn">Manage token</a>
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<!-- Features Modal -->
<div class="modal fade" id="featuresModal" tabindex="-1" aria-labelledby="featuresModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="featuresModalLabel">Manage Features</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div id="featuresModalContent">
					<div class="text-center py-4">
						<div class="spinner-border text-primary" role="status">
							<span class="visually-hidden">Loading...</span>
						</div>
						<p class="mt-2">Loading features...</p>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" id="saveFeaturesBtn">Save Features</button>
			</div>
		</div>
	</div>
</div>

<script>
let currentVendorId = null;

document.getElementById('featuresModal').addEventListener('show.bs.modal', function (event) {
	var button = event.relatedTarget;
	currentVendorId = button.getAttribute('data-vendor-id');
	var vendorName = button.getAttribute('data-vendor-name');
	document.getElementById('featuresModalLabel').textContent = 'Manage Features - ' + vendorName;
	loadVendorFeatures(currentVendorId);
});

function loadVendorFeatures(vendorId) {
	var content = document.getElementById('featuresModalContent');
	content.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2">Loading features...</p></div>';

	fetch('<?php echo base_url('erp-admin/vendors/get_features/'); ?>' + vendorId + '?t=' + Date.now())
		.then(response => response.json())
		.then(data => {
			if (data.status === 'success') {
				var html = '<div class="row">';

				if (data.features && data.features.length > 0) {
					var enabledFeaturesNums = [];
					if (data.enabled_features && Array.isArray(data.enabled_features)) {
						enabledFeaturesNums = data.enabled_features.map(function(id) {
							var num = typeof id === 'string' ? parseInt(id, 10) : (typeof id === 'number' ? id : parseInt(String(id), 10));
							return isNaN(num) ? 0 : num;
						});
					}

					var enabledSubcategories = {};
					if (data.enabled_subcategories && typeof data.enabled_subcategories === 'object') {
						for (var featureId in data.enabled_subcategories) {
							var featureIdNum = parseInt(featureId, 10);
							if (!isNaN(featureIdNum)) {
								enabledSubcategories[featureIdNum] = data.enabled_subcategories[featureId].map(function(id) {
									return typeof id === 'string' ? parseInt(id, 10) : (typeof id === 'number' ? id : parseInt(String(id), 10));
								});
							}
						}
					}

					var mainFeatures = data.features.filter(function(feature) {
						return !feature.parent_id || feature.parent_id === null || feature.parent_id === '';
					});

					mainFeatures.forEach(function(feature) {
						var featureId = typeof feature.id === 'string' ? parseInt(feature.id, 10) : (typeof feature.id === 'number' ? feature.id : parseInt(String(feature.id), 10));
						if (isNaN(featureId)) featureId = 0;
						var isChecked = enabledFeaturesNums.indexOf(featureId) !== -1 ? 'checked' : '';
						var hasSubcategories = feature.subcategories && feature.subcategories.length > 0;
						var enabledSubcatIds = enabledSubcategories[featureId] || [];

						html += '<div class="col-md-6 mb-3">';
						html += '<div class="form-check">';
						html += '<input type="checkbox" name="features[' + feature.id + ']" value="1" id="modal_feature_' + feature.id + '" class="form-check-input modal-feature-checkbox" data-feature-id="' + feature.id + '" ' + isChecked + '>';
						html += '<label class="form-check-label" for="modal_feature_' + feature.id + '">';
						html += '<strong>' + escapeHtml(feature.name) + '</strong>';
						if (feature.description) {
							html += '<br><small class="text-muted">' + escapeHtml(feature.description) + '</small>';
						}
						html += '</label>';
						html += '</div>';

						if (hasSubcategories) {
							html += '<div class="subcategories-container ms-4 mt-2" id="modal_subcategories_' + feature.id + '" style="display: ' + (isChecked ? 'block' : 'none') + ';">';
							html += '<small class="text-muted d-block mb-2">Sub-categories:</small>';
							feature.subcategories.forEach(function(subcat) {
								var subcatId = typeof subcat.id === 'string' ? parseInt(subcat.id, 10) : (typeof subcat.id === 'number' ? subcat.id : parseInt(String(subcat.id), 10));
								var subcatChecked = enabledSubcatIds.indexOf(subcatId) !== -1 ? 'checked' : '';
								html += '<div class="form-check form-check-sm">';
								html += '<input type="checkbox" name="subcategories[' + feature.id + '][]" value="' + subcat.id + '" id="modal_subcat_' + feature.id + '_' + subcat.id + '" class="form-check-input" ' + subcatChecked + '>';
								html += '<label class="form-check-label" for="modal_subcat_' + feature.id + '_' + subcat.id + '">';
								html += '<small>' + escapeHtml(subcat.name) + '</small>';
								html += '</label>';
								html += '</div>';
							});
							html += '</div>';
						}

						html += '</div>';
					});
				} else {
					html += '<div class="col-12"><p class="text-muted">No features available.</p></div>';
				}

				html += '</div>';
				content.innerHTML = html;

				var featureCheckboxes = content.querySelectorAll('.modal-feature-checkbox');
				featureCheckboxes.forEach(function(checkbox) {
					checkbox.addEventListener('change', function() {
						var featureId = this.getAttribute('data-feature-id');
						var subcategoriesContainer = document.getElementById('modal_subcategories_' + featureId);

						if (subcategoriesContainer) {
							if (this.checked) {
								subcategoriesContainer.style.display = 'block';
							} else {
								subcategoriesContainer.style.display = 'none';
								var subcatCheckboxes = subcategoriesContainer.querySelectorAll('input[type="checkbox"]');
								subcatCheckboxes.forEach(function(subcat) {
									subcat.checked = false;
								});
							}
						}
					});
				});
			} else {
				content.innerHTML = '<div class="alert alert-danger">' + (data.message || 'Failed to load features') + '</div>';
			}
		})
		.catch(error => {
			console.error('Error:', error);
			content.innerHTML = '<div class="alert alert-danger">An error occurred while loading features.</div>';
		});
}

document.getElementById('saveFeaturesBtn').addEventListener('click', function() {
	if (!currentVendorId) return;

	var formData = new FormData();
	var featureCheckboxes = document.querySelectorAll('#featuresModalContent input[name^="features["]');
	featureCheckboxes.forEach(function(checkbox) {
		if (checkbox.checked) {
			formData.append(checkbox.getAttribute('name'), checkbox.value);
		}
	});

	var subcategoryCheckboxes = document.querySelectorAll('#featuresModalContent input[name^="subcategories["]');
	subcategoryCheckboxes.forEach(function(checkbox) {
		if (checkbox.checked) {
			formData.append(checkbox.getAttribute('name'), checkbox.value);
		}
	});

	formData.append('<?php echo $this->security->get_csrf_token_name(); ?>', '<?php echo $this->security->get_csrf_hash(); ?>');

	var btn = this;
	btn.disabled = true;
	btn.textContent = 'Saving...';

	fetch('<?php echo base_url('erp-admin/vendors/update_features/'); ?>' + currentVendorId, {
		method: 'POST',
		body: formData
	})
	.then(response => response.json())
	.then(data => {
		if (data.status === 'success') {
			var alert = '<div class="alert alert-success alert-dismissible fade show" role="alert">' + data.message + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
			document.getElementById('featuresModalContent').insertAdjacentHTML('afterbegin', alert);
			setTimeout(function() {
				var modal = bootstrap.Modal.getInstance(document.getElementById('featuresModal'));
				modal.hide();
				location.reload();
			}, 1000);
		} else {
			var alert = '<div class="alert alert-danger alert-dismissible fade show" role="alert">' + (data.message || 'Failed to update features') + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
			document.getElementById('featuresModalContent').insertAdjacentHTML('afterbegin', alert);
			btn.disabled = false;
			btn.textContent = 'Save Features';
		}
	})
	.catch(error => {
		console.error('Error:', error);
		var alert = '<div class="alert alert-danger alert-dismissible fade show" role="alert">An error occurred while saving features.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
		document.getElementById('featuresModalContent').insertAdjacentHTML('afterbegin', alert);
		btn.disabled = false;
		btn.textContent = 'Save Features';
	});
});

function escapeHtml(text) {
	var map = {
		'&': '&amp;',
		'<': '&lt;',
		'>': '&gt;',
		'"': '&quot;',
		"'": '&#039;'
	};
	return String(text == null ? '' : text).replace(/[&<>"']/g, function(m) { return map[m]; });
}

document.addEventListener('DOMContentLoaded', function() {
	var statusToggles = document.querySelectorAll('.status-toggle');

	statusToggles.forEach(function(toggle) {
		toggle.addEventListener('change', function() {
			var vendorId = this.getAttribute('data-vendor-id');
			var newStatus = this.checked ? 'active' : 'suspended';
			var label = this.nextElementSibling;
			var badge = label.querySelector('.erp-badge, .badge');

			this.disabled = true;

			if (badge) {
				badge.className = 'erp-badge ' + (newStatus === 'active' ? 'erp-badge-green' : 'erp-badge-amber');
				badge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
			}

			fetch('<?php echo base_url('erp-admin/vendors/toggle_status/'); ?>' + vendorId, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/x-www-form-urlencoded',
				},
				body: 'status=' + encodeURIComponent(newStatus)
			})
			.then(response => {
				if (!response.ok) {
					throw new Error('HTTP error! status: ' + response.status);
				}
				return response.json();
			})
			.then(data => {
				this.disabled = false;

				if (data.status === 'success') {
					if (badge) {
						badge.className = 'erp-badge ' + (newStatus === 'active' ? 'erp-badge-green' : 'erp-badge-amber');
						badge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
					}
				} else {
					this.checked = !this.checked;
					var revertedStatus = this.checked ? 'active' : 'suspended';
					if (badge) {
						badge.className = 'erp-badge ' + (revertedStatus === 'active' ? 'erp-badge-green' : 'erp-badge-amber');
						badge.textContent = revertedStatus.charAt(0).toUpperCase() + revertedStatus.slice(1);
					}
					alert(data.message || 'Failed to update status');
				}
			})
			.catch(error => {
				console.error('Error:', error);
				this.disabled = false;
				this.checked = !this.checked;
				var revertedStatus = this.checked ? 'active' : 'suspended';
				if (badge) {
					badge.className = 'erp-badge ' + (revertedStatus === 'active' ? 'erp-badge-green' : 'erp-badge-amber');
					badge.textContent = revertedStatus.charAt(0).toUpperCase() + revertedStatus.slice(1);
				}
				alert('An error occurred while updating status');
			});
		});
	});

	var waModal = document.getElementById('waSupportEndpointsModal');
	var waLastUrls = [];
	if (waModal) {
		waModal.addEventListener('show.bs.modal', function (event) {
			var button = event.relatedTarget;
			var vendorId = button.getAttribute('data-vendor-id');
			var vendorName = button.getAttribute('data-vendor-name') || '';
			document.getElementById('waSupportEndpointsModalLabel').textContent = 'WhatsApp Support API — ' + vendorName;
			document.getElementById('waOpenVendorEditBtn').href = '<?php echo base_url('erp-admin/vendors/edit/'); ?>' + vendorId + '#wa-support';
			var body = document.getElementById('waSupportEndpointsBody');
			body.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div><p class="mt-2">Loading endpoints…</p></div>';
			fetch('<?php echo base_url('erp-admin/vendors/whatsapp_support_endpoints/'); ?>' + vendorId)
				.then(function (r) { return r.json(); })
				.then(function (data) {
					if (data.status !== 'success') {
						body.innerHTML = '<div class="alert alert-danger">' + (data.message || 'Failed to load') + '</div>';
						return;
					}
					waLastUrls = (data.endpoints || []).map(function (e) { return e.url; });
					var html = '';
					html += '<div class="mb-3"><label class="form-label">API base URL</label><div class="input-group"><input class="form-control" id="waModalApiBase" readonly value="' + escapeHtml(data.api_base_url || '') + '"><button type="button" class="btn btn-outline-secondary" id="waCopyBaseBtn">Copy</button></div></div>';
					html += '<p class="small text-muted">Token status: <strong>' + escapeHtml(data.token_status || 'none') + '</strong>';
					if (data.token_prefix) {
						html += ' · prefix <code>' + escapeHtml(data.token_prefix) + '…</code>';
					}
					html += '<br>Auth: <code>' + escapeHtml(data.auth_header || '') + '</code></p>';
					html += '<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Phase</th><th>Method</th><th>URL</th><th></th></tr></thead><tbody>';
					(data.endpoints || []).forEach(function (ep) {
						html += '<tr><td>' + escapeHtml(ep.phase) + '</td><td><code>' + escapeHtml(ep.method) + '</code></td><td><code style="word-break:break-all;">' + escapeHtml(ep.url) + '</code></td>';
						html += '<td class="text-end"><button type="button" class="btn btn-sm btn-outline-secondary wa-copy-one" data-url="' + escapeHtml(ep.url) + '">Copy</button></td></tr>';
					});
					html += '</tbody></table></div>';
					body.innerHTML = html;
					var copyBase = document.getElementById('waCopyBaseBtn');
					if (copyBase) {
						copyBase.addEventListener('click', function () {
							waCopyPlain(document.getElementById('waModalApiBase').value);
						});
					}
					body.querySelectorAll('.wa-copy-one').forEach(function (btn) {
						btn.addEventListener('click', function () {
							waCopyPlain(btn.getAttribute('data-url'));
						});
					});
				})
				.catch(function () {
					body.innerHTML = '<div class="alert alert-danger">Request failed</div>';
				});
		});
		document.getElementById('waCopyAllEndpointsBtn').addEventListener('click', function () {
			waCopyPlain(waLastUrls.join('\n'));
		});
	}

	function waCopyPlain(text) {
		if (!text) return;
		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(text);
			return;
		}
		var ta = document.createElement('textarea');
		ta.value = text;
		document.body.appendChild(ta);
		ta.select();
		document.execCommand('copy');
		document.body.removeChild(ta);
	}
});
</script>
