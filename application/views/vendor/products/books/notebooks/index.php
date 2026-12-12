<?php
ob_start();
?>
<div class="d-flex gap-2">
	<a href="<?php echo base_url('products/notebooks/import'); ?>" class="btn btn-outline-primary btn-sm">
		<i class="isax isax-import me-1"></i> Bulk Import
	</a>
	<a href="<?php echo base_url('products/notebooks/add'); ?>" class="btn btn-primary btn-sm">
		<i class="isax isax-add me-1"></i> Add Notebook
	</a>
</div>
<?php
$notebooks_actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Manage Notebooks',
	'subtitle' => 'Home · Products · Notebooks',
	'back_url' => base_url('dashboard'),
	'actions_html' => $notebooks_actions
));
$filters = isset($filters) && is_array($filters) ? $filters : array();
$total_notebooks = isset($total_notebooks) ? (int)$total_notebooks : 0;
$current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
$per_page = isset($per_page) ? max(1, (int)$per_page) : 10;
$total_pages = isset($total_pages) ? (int)$total_pages : 0;
$notebook_extra = 0;
if (!empty($filters['brand_id'])) $notebook_extra++;
if (!empty($filters['type_id'])) $notebook_extra++;
if (!empty($filters['binding_type'])) $notebook_extra++;
$notebook_reset = base_url('products/notebooks');
$binding_types = array(
	'center_binding' => 'Center Binding',
	'perfect_binding' => 'Perfect Binding',
	'spiral_binding' => 'Spiral Binding'
);
?>
<form method="get" action="<?php echo base_url('products/notebooks'); ?>" class="erp-filter-bar <?php echo $notebook_extra > 0 ? 'is-expanded' : ''; ?>">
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
				<span class="erp-filter-more-label"><?php echo $notebook_extra > 0 ? 'Fewer filters' : 'More filters'; ?></span>
				<span class="erp-filter-badge <?php echo $notebook_extra ? '' : 'is-zero'; ?>"><?php echo $notebook_extra ?: ''; ?></span>
				<i class="isax isax-arrow-down-1 erp-filter-chevron"></i>
			</button>
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo htmlspecialchars($notebook_reset); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
	<div class="erp-filter-extra">
		<div class="erp-filter-field">
			<label class="erp-filter-label">Brand</label>
			<select name="brand_id" class="form-select select">
				<option value="">All Brands</option>
				<?php if (!empty($brands)): foreach ($brands as $brand): ?>
					<option value="<?php echo $brand['id']; ?>" <?php echo (isset($filters['brand_id']) && $filters['brand_id'] == $brand['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($brand['name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Type</label>
			<select name="type_id" class="form-select select">
				<option value="">All Types</option>
				<?php if (!empty($types)): foreach ($types as $type): ?>
					<option value="<?php echo $type['id']; ?>" <?php echo (isset($filters['type_id']) && $filters['type_id'] == $type['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($type['name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Binding Type</label>
			<select name="binding_type" class="form-select select">
				<option value="">All Binding Types</option>
				<option value="center_binding" <?php echo (isset($filters['binding_type']) && $filters['binding_type'] == 'center_binding') ? 'selected' : ''; ?>>Center Binding</option>
				<option value="perfect_binding" <?php echo (isset($filters['binding_type']) && $filters['binding_type'] == 'perfect_binding') ? 'selected' : ''; ?>>Perfect Binding</option>
				<option value="spiral_binding" <?php echo (isset($filters['binding_type']) && $filters['binding_type'] == 'spiral_binding') ? 'selected' : ''; ?>>Spiral Binding</option>
			</select>
		</div>
	</div>
</form>

<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Notebooks</h6>
		<div class="erp-table-meta"><?php echo $total_notebooks; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>#</th>
						<th class="erp-thumb-col" aria-label="Image"></th>
						<th>Product Name</th>
						<th>Brand</th>
						<th>Type</th>
						<th>Size</th>
						<th>Binding</th>
						<th>Pages</th>
						<th>ISBN</th>
						<th>MRP</th>
						<th>Selling</th>
						<th>GST</th>
						<th>Status</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($notebook_list)): ?>
						<?php $sr_no = (($current_page - 1) * $per_page) + 1; foreach ($notebook_list as $notebook): ?>
							<tr>
								<td class="text-nowrap"><?php echo $sr_no++; ?></td>
								<td>
									<?php if (!empty($notebook['thumbnail'])): ?>
										<?php
										$stored_path = trim($notebook['thumbnail']);
										$image_url = (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0)
											? $stored_path
											: get_vendor_domain_url() . '/' . ltrim($stored_path, '/');
										?>
										<img class="erp-thumb" src="<?php echo $image_url; ?>" alt="" onerror="<?php echo vendor_product_img_fallback_onerror(); ?>">
									<?php else: ?>
										<img class="erp-thumb is-favicon-fallback" src="<?php echo htmlspecialchars(vendor_product_fallback_image_url()); ?>" alt="">
									<?php endif; ?>
								</td>
								<td>
									<span class="fw-semibold"><?php echo htmlspecialchars($notebook['product_name']); ?></span><?php if (!empty($notebook['sku'])): ?><span class="text-muted"> · SKU: <?php echo htmlspecialchars($notebook['sku']); ?></span><?php endif; ?>
								</td>
								<td class="text-nowrap"><?php echo htmlspecialchars($notebook['brand_name'] ? $notebook['brand_name'] : '-'); ?></td>
								<td><span class="erp-cell-clamp" title="<?php echo htmlspecialchars(!empty($notebook['type_names']) ? $notebook['type_names'] : '-'); ?>"><?php echo !empty($notebook['type_names']) ? htmlspecialchars($notebook['type_names']) : '-'; ?></span></td>
								<td class="text-nowrap"><?php echo htmlspecialchars($notebook['size'] ? $notebook['size'] : '-'); ?></td>
								<td class="text-nowrap">
									<?php
									if (!empty($notebook['binding_type'])) {
										echo isset($binding_types[$notebook['binding_type']]) ? $binding_types[$notebook['binding_type']] : ucfirst(str_replace('_', ' ', $notebook['binding_type']));
									} else {
										echo '-';
									}
									?>
								</td>
								<td class="text-nowrap"><?php echo $notebook['no_of_pages'] ? $notebook['no_of_pages'] : '-'; ?></td>
								<td class="text-nowrap"><?php echo !empty($notebook['isbn']) ? htmlspecialchars($notebook['isbn']) : '-'; ?></td>
								<td class="text-nowrap"><?php echo $notebook['mrp'] ? '₹' . number_format($notebook['mrp'], 2) : '-'; ?></td>
								<td class="text-nowrap"><?php echo $notebook['selling_price'] ? '₹' . number_format($notebook['selling_price'], 2) : '-'; ?></td>
								<td class="text-nowrap"><?php echo $notebook['gst_percentage'] ? number_format($notebook['gst_percentage'], 2) . '%' : '-'; ?></td>
								<td class="text-nowrap">
									<div class="form-check form-switch mb-0">
										<input class="form-check-input" type="checkbox" id="status-switch-nb-<?php echo $notebook['id']; ?>"
											<?php echo $notebook['status'] == 'active' ? 'checked' : ''; ?>
											onchange="toggleNotebookStatus(<?php echo $notebook['id']; ?>, '<?php echo $notebook['status']; ?>')">
									</div>
								</td>
								<td class="text-end text-nowrap">
									<div class="dropdown erp-row-actions d-inline-block">
										<button type="button" class="btn btn-sm erp-kebab-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Actions">
											<span class="erp-kebab-dots" aria-hidden="true"></span>
										</button>
										<ul class="dropdown-menu dropdown-menu-end shadow-sm">
											<li>
												<button type="button" class="dropdown-item" onclick='openDuplicateProductModal(<?php echo (int)$notebook['id']; ?>, <?php echo json_encode($notebook['product_name']); ?>, <?php echo json_encode(base_url('products/notebooks/duplicate')); ?>, "notebook_id")'>
													<i class="isax isax-copy me-2"></i>Duplicate
												</button>
											</li>
											<li>
												<a class="dropdown-item" href="<?php echo base_url('products/notebooks/edit/' . $notebook['id']); ?>">
													<i class="isax isax-edit me-2"></i>Edit
												</a>
											</li>
											<li>
												<a class="dropdown-item text-danger" href="<?php echo base_url('products/notebooks/delete/' . $notebook['id']); ?>" onclick="return confirm('Are you sure you want to delete this notebook?');">
													<i class="isax isax-trash me-2"></i>Delete
												</a>
											</li>
										</ul>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else:
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 14,
							'icon' => 'book',
							'message' => 'No notebooks found.',
						));
					endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<div class="erp-pager">
		<div class="erp-pager-meta">
			<?php
			if (!empty($notebook_list) && $total_notebooks > 0) {
				$from = (($current_page - 1) * $per_page) + 1;
				$to = min($current_page * $per_page, $total_notebooks);
				echo 'Showing ' . $from . '–' . $to . ' of ' . $total_notebooks;
			} else {
				echo '0 records';
			}
			?>
		</div>
		<?php if ($total_pages > 1): ?>
			<nav aria-label="Page navigation">
				<ul class="pagination mb-0">
					<?php if ($current_page > 1): ?>
						<li class="page-item"><a class="page-link" href="<?php echo base_url('products/notebooks?' . http_build_query(array_merge($filters, array('page' => $current_page - 1)))); ?>">&lsaquo;</a></li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
					<?php endif; ?>
					<?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
						<li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
							<?php if ($i == $current_page): ?>
								<span class="page-link"><?php echo $i; ?></span>
							<?php else: ?>
								<a class="page-link" href="<?php echo base_url('products/notebooks?' . http_build_query(array_merge($filters, array('page' => $i)))); ?>"><?php echo $i; ?></a>
							<?php endif; ?>
						</li>
					<?php endfor; ?>
					<?php if ($current_page < $total_pages): ?>
						<li class="page-item"><a class="page-link" href="<?php echo base_url('products/notebooks?' . http_build_query(array_merge($filters, array('page' => $current_page + 1)))); ?>">&rsaquo;</a></li>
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
<?php $this->load->view('vendor/layouts/partials/duplicate_product_modal'); ?>
<script>
function toggleNotebookStatus(notebookId, currentStatus) {
	$.ajax({
		url: "<?php echo base_url('products/notebooks/toggle_status'); ?>/" + notebookId,
		type: "POST",
		dataType: "json",
		data: {
			<?php echo $this->security->get_csrf_token_name(); ?>: "<?php echo $this->security->get_csrf_hash(); ?>"
		},
		success: function(r) {
			if (r.status !== 'success') {
				alert(r.message || 'Failed to update status');
				$('#status-switch-nb-' + notebookId).prop('checked', currentStatus === 'active');
			}
		},
		error: function() {
			alert('Something went wrong');
			$('#status-switch-nb-' + notebookId).prop('checked', currentStatus === 'active');
		}
	});
}
</script>
