<?php
ob_start();
?>
<a href="<?php echo base_url('products/cloths/add'); ?>" class="btn btn-primary btn-sm">
	<i class="isax isax-add me-1"></i> Add Cloth
</a>
<?php
$cloths_actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Manage Cloths',
	'subtitle' => 'Home · Products · Cloths',
	'back_url' => base_url('dashboard'),
	'actions_html' => $cloths_actions
));
$filters = isset($filters) && is_array($filters) ? $filters : array();
$total_cloths = isset($total_cloths) ? (int)$total_cloths : 0;
$current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
$per_page = isset($per_page) ? max(1, (int)$per_page) : 10;
$total_pages = isset($total_pages) ? (int)$total_pages : 0;
$cloth_extra = 0;
foreach (array('cloth_type_id', 'material_id', 'gender') as $fk) {
	if (!empty($filters[$fk])) $cloth_extra++;
}
$cloth_reset = base_url('products/cloths');
?>

<form method="get" action="<?php echo base_url('products/cloths'); ?>" class="erp-filter-bar <?php echo $cloth_extra > 0 ? 'is-expanded' : ''; ?>">
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>" placeholder="Product Name, ISBN, SKU...">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Status</label>
			<select name="status" class="form-select select">
				<option value="">All Status</option>
				<option value="active" <?php echo (isset($filters['status']) && $filters['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
				<option value="inactive" <?php echo (isset($filters['status']) && $filters['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
			</select>
		</div>
		<div class="erp-filter-actions">
			<button type="button" class="erp-filter-more">
				<i class="isax isax-filter"></i>
				<span class="erp-filter-more-label"><?php echo $cloth_extra > 0 ? 'Fewer filters' : 'More filters'; ?></span>
				<span class="erp-filter-badge <?php echo $cloth_extra ? '' : 'is-zero'; ?>"><?php echo $cloth_extra ?: ''; ?></span>
				<i class="isax isax-arrow-down-1 erp-filter-chevron"></i>
			</button>
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo htmlspecialchars($cloth_reset); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
	<div class="erp-filter-extra">
		<div class="erp-filter-field">
			<label class="erp-filter-label">Cloth Type</label>
			<select name="cloth_type_id" class="form-select select">
				<option value="">All Types</option>
				<?php if (!empty($cloth_types)): foreach ($cloth_types as $type): ?>
					<option value="<?php echo $type['id']; ?>" <?php echo (isset($filters['cloth_type_id']) && $filters['cloth_type_id'] == $type['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($type['name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Material</label>
			<select name="material_id" class="form-select select">
				<option value="">All Materials</option>
				<?php if (!empty($materials)): foreach ($materials as $material): ?>
					<option value="<?php echo $material['id']; ?>" <?php echo (isset($filters['material_id']) && $filters['material_id'] == $material['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($material['name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Gender</label>
			<select name="gender" class="form-select select">
				<option value="">All Genders</option>
				<option value="male" <?php echo (isset($filters['gender']) && $filters['gender'] == 'male') ? 'selected' : ''; ?>>Male</option>
				<option value="female" <?php echo (isset($filters['gender']) && $filters['gender'] == 'female') ? 'selected' : ''; ?>>Female</option>
				<option value="unisex" <?php echo (isset($filters['gender']) && $filters['gender'] == 'unisex') ? 'selected' : ''; ?>>Unisex</option>
			</select>
		</div>
	</div>
</form>

<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Cloths</h6>
		<div class="erp-table-meta"><?php echo $total_cloths; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th></th>
						<th>Product Name</th>
						<th>Type</th>
						<th>Material</th>
						<th>Size Chart</th>
						<th>Gender</th>
						<th>MRP</th>
						<th>Selling</th>
						<th>GST</th>
						<th>Qty</th>
						<th>Status</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($cloths)): ?>
						<?php foreach ($cloths as $cloth): ?>
							<?php
								$genders = !empty($cloth['gender']) ? array_map('ucfirst', explode(',', $cloth['gender'])) : array();
								$gender_text = !empty($genders) ? implode(', ', $genders) : '-';
								if (!empty($cloth['size_prices'])) {
									$mrp_text = ($cloth['min_mrp'] == $cloth['max_mrp'])
										? '₹' . number_format($cloth['min_mrp'], 2)
										: '₹' . number_format($cloth['min_mrp'], 2) . '–₹' . number_format($cloth['max_mrp'], 2);
									$sell_text = ($cloth['min_selling_price'] == $cloth['max_selling_price'])
										? '₹' . number_format($cloth['min_selling_price'], 2)
										: '₹' . number_format($cloth['min_selling_price'], 2) . '–₹' . number_format($cloth['max_selling_price'], 2);
								} elseif (!empty($cloth['price'])) {
									$mrp_text = '₹' . number_format($cloth['price'], 2);
									$sell_text = '-';
								} else {
									$mrp_text = '-';
									$sell_text = '-';
								}
								$stock_qty = isset($cloth['current_stock_qty']) ? (float)$cloth['current_stock_qty'] : 0.0;
							?>
							<tr>
								<td>
									<?php if (!empty($cloth['thumbnail'])): ?>
										<?php
										$stored_path = trim($cloth['thumbnail']);
										$image_url = (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0)
											? $stored_path
											: get_vendor_domain_url() . '/' . ltrim($stored_path, '/');
										?>
										<img class="erp-thumb" src="<?php echo $image_url; ?>" alt="" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
										<span class="erp-thumb-placeholder" style="display:none;"><i class="isax isax-image"></i></span>
									<?php else: ?>
										<span class="erp-thumb-placeholder"><i class="isax isax-image"></i></span>
									<?php endif; ?>
								</td>
								<td>
									<span class="fw-semibold"><?php echo htmlspecialchars($cloth['product_name']); ?></span><?php if (!empty($cloth['isbn'])): ?><span class="text-muted"> · SKU: <?php echo htmlspecialchars($cloth['isbn']); ?></span><?php endif; ?>
								</td>
								<td class="text-nowrap"><?php echo htmlspecialchars($cloth['cloth_type_name'] ? $cloth['cloth_type_name'] : '-'); ?></td>
								<td class="text-nowrap"><?php echo htmlspecialchars($cloth['material_name'] ? $cloth['material_name'] : '-'); ?></td>
								<td class="text-nowrap"><?php echo !empty($cloth['master_size_chart_name']) ? htmlspecialchars($cloth['master_size_chart_name']) : '—'; ?></td>
								<td class="text-nowrap"><span class="erp-badge erp-badge-blue"><?php echo htmlspecialchars($gender_text); ?></span></td>
								<td class="text-nowrap"><?php echo $mrp_text; ?></td>
								<td class="text-nowrap"><?php echo $sell_text; ?></td>
								<td class="text-nowrap"><?php echo !empty($cloth['gst']) ? number_format((float)$cloth['gst'], 2) . '%' : '-'; ?></td>
								<td class="text-nowrap">
									<span class="erp-badge <?php echo $stock_qty <= 5 ? 'erp-badge-red' : 'erp-badge-green'; ?>"><?php echo number_format($stock_qty, 2); ?></span>
								</td>
								<td class="text-nowrap">
									<div class="form-check form-switch mb-0">
										<input class="form-check-input" type="checkbox" id="status-switch-<?php echo $cloth['id']; ?>"
											<?php echo ($cloth['status_label'] === 'active') ? 'checked' : ''; ?>
											onchange="toggleClothStatus(<?php echo (int)$cloth['id']; ?>, this.checked ? 'inactive' : 'active')">
									</div>
								</td>
								<td class="text-end text-nowrap">
									<div class="dropdown erp-row-actions d-inline-block">
										<button type="button" class="btn btn-sm erp-kebab-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Actions">
											<span class="erp-kebab-dots" aria-hidden="true"></span>
										</button>
										<ul class="dropdown-menu dropdown-menu-end shadow-sm">
											<li>
												<button type="button" class="dropdown-item" onclick='openDuplicateClothModal(<?php echo (int)$cloth['id']; ?>, <?php echo json_encode($cloth['product_name']); ?>)'>
													<i class="isax isax-copy me-2"></i>Duplicate
												</button>
											</li>
											<li>
												<a class="dropdown-item" href="<?php echo base_url('products/cloths/edit/' . $cloth['id']); ?>">
													<i class="isax isax-edit me-2"></i>Edit
												</a>
											</li>
										</ul>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else:
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 12,
							'icon' => 'layer',
							'message' => 'No cloths found.',
						));
					endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<div class="erp-pager">
		<div class="erp-pager-meta">
			<?php
			if (!empty($cloths) && $total_cloths > 0) {
				$from = (($current_page - 1) * $per_page) + 1;
				$to = min($current_page * $per_page, $total_cloths);
				echo 'Showing ' . $from . '–' . $to . ' of ' . $total_cloths;
			} else {
				echo '0 records';
			}
			?>
		</div>
		<?php if ($total_pages > 1): ?>
			<nav aria-label="Page navigation">
				<ul class="pagination mb-0">
					<?php if ($current_page > 1): ?>
						<li class="page-item"><a class="page-link" href="<?php echo base_url('products/cloths?' . http_build_query(array_merge($filters, array('page' => $current_page - 1)))); ?>">&lsaquo;</a></li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
					<?php endif; ?>
					<?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
						<li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
							<?php if ($i == $current_page): ?>
								<span class="page-link"><?php echo $i; ?></span>
							<?php else: ?>
								<a class="page-link" href="<?php echo base_url('products/cloths?' . http_build_query(array_merge($filters, array('page' => $i)))); ?>"><?php echo $i; ?></a>
							<?php endif; ?>
						</li>
					<?php endfor; ?>
					<?php if ($current_page < $total_pages): ?>
						<li class="page-item"><a class="page-link" href="<?php echo base_url('products/cloths?' . http_build_query(array_merge($filters, array('page' => $current_page + 1)))); ?>">&rsaquo;</a></li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&rsaquo;</span></li>
					<?php endif; ?>
				</ul>
			</nav>
		<?php else: ?>
			<div></div>
		<?php endif; ?>
	</div>
</div>

<div class="modal fade" id="duplicateClothModal" tabindex="-1" aria-labelledby="duplicateClothModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="duplicateClothModalLabel">Duplicate Cloth</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<?php echo form_open(base_url('products/cloths/duplicate_cloth'), array('id' => 'duplicateClothForm')); ?>
			<div class="modal-body">
				<input type="hidden" name="cloth_id" id="duplicate_cloth_id" value="">
				<p class="mb-2">Are you sure you want to duplicate this cloth?</p>
				<p class="mb-0 text-muted">New cloth name will be: <strong id="duplicate_cloth_new_name"></strong></p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
				<button type="submit" class="btn btn-primary">Duplicate</button>
			</div>
			<?php echo form_close(); ?>
		</div>
	</div>
</div>

<script>
function openDuplicateClothModal(clothId, clothName) {
	$('#duplicate_cloth_id').val(clothId);
	$('#duplicate_cloth_new_name').text((clothName || 'Cloth') + ' copy');
	var modalEl = document.getElementById('duplicateClothModal');
	if (modalEl && window.bootstrap && typeof bootstrap.Modal !== 'undefined') {
		bootstrap.Modal.getOrCreateInstance(modalEl).show();
	}
}

function toggleClothStatus(clothId, currentStatus) {
	var newStatus = (currentStatus === 'active') ? 'inactive' : 'active';
	$.ajax({
		url: "<?php echo base_url('products/cloths/toggle_status'); ?>/" + clothId,
		type: "POST",
		dataType: "json",
		data: {
			status: newStatus,
			<?php echo $this->security->get_csrf_token_name(); ?>: "<?php echo $this->security->get_csrf_hash(); ?>"
		},
		success: function(response) {
			if (response.status !== 'success') {
				alert(response.message);
				$('#status-switch-' + clothId).prop('checked', currentStatus === 'active');
			}
		},
		error: function() {
			alert('Something went wrong');
			$('#status-switch-' + clothId).prop('checked', currentStatus === 'active');
		}
	});
}
</script>
