<?php
ob_start();
?>
<div class="d-flex gap-2">
	<a href="<?php echo base_url('products/notebooks/import'); ?>" class="btn btn-outline-primary">
		<i class="isax isax-import"></i> Bulk Import
	</a>
	<a href="<?php echo base_url('products/notebooks/add'); ?>" class="btn btn-primary">
		<i class="isax isax-add"></i> Add New Notebook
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
?>

<?php
$notebook_extra = 0;
if (!empty($filters['brand_id'])) $notebook_extra++;
if (!empty($filters['type_id'])) $notebook_extra++;
if (!empty($filters['binding_type'])) $notebook_extra++;
$notebook_reset = base_url('products/notebooks');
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

<!-- Notebook List -->
<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Notebooks</h6>
		<div class="erp-table-meta"><?php echo (int)$total_notebooks; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table erp-table">
				<thead>
					<tr>
						<th>Image</th>
						<th>Product Name</th>
						<th>Brand</th>
						<th>Type</th>
						<th>Size</th>
						<th>Binding Type</th>
						<th>No. Of Pages</th>
						<th>ISBN/SKU</th>
						<th>MRP</th>
						<th>Selling Price</th>
						<th>GST %</th>
						<th>Status</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($notebook_list)): ?>
						<?php $sr_no = (($current_page - 1) * $per_page) + 1; foreach ($notebook_list as $notebook): ?>
							<tr>
								<td>
									<?php if (!empty($notebook['thumbnail'])): ?>
										<?php
										$stored_path = trim($notebook['thumbnail']);
										if (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0) {
											$image_url = $stored_path;
										} else {
											$image_url = get_vendor_domain_url() . '/' . ltrim($stored_path, '/');
										}
										?>
										<img src="<?php echo $image_url; ?>" alt="Notebook" style="width: 50px; height: 60px; object-fit: cover; border-radius: 4px;" onerror="this.onerror=null; this.src='<?php echo base_url('assets/template/img/placeholder-image.png'); ?>';">
									<?php else: ?>
										<div style="width: 50px; height: 60px; background: #f0f0f0; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
											<i class="isax isax-image" style="font-size: 20px; color: #999;"></i>
										</div>
									<?php endif; ?>
								</td>
								<td>
									<strong><?php echo htmlspecialchars($notebook['product_name']); ?></strong><?php if (!empty($notebook['sku'])): ?><span class="text-muted"> · SKU: <?php echo htmlspecialchars($notebook['sku']); ?></span><?php endif; ?>
								</td>
								<td><?php echo htmlspecialchars($notebook['brand_name'] ? $notebook['brand_name'] : '-'); ?></td>
								<td>
									<?php if (!empty($notebook['type_names'])): ?>
										<?php echo htmlspecialchars($notebook['type_names']); ?>
									<?php else: ?>
										<span class="text-muted">-</span>
									<?php endif; ?>
								</td>
								<td><?php echo htmlspecialchars($notebook['size'] ? $notebook['size'] : '-'); ?></td>
								<td>
									<?php if (!empty($notebook['binding_type'])): ?>
										<?php 
										$binding_types = array(
											'center_binding' => 'Center Binding',
											'perfect_binding' => 'Perfect Binding',
											'spiral_binding' => 'Spiral Binding'
										);
										echo isset($binding_types[$notebook['binding_type']]) ? $binding_types[$notebook['binding_type']] : ucfirst(str_replace('_', ' ', $notebook['binding_type']));
										?>
									<?php else: ?>
										<span class="text-muted">-</span>
									<?php endif; ?>
								</td>
								<td><?php echo $notebook['no_of_pages'] ? $notebook['no_of_pages'] : '-'; ?></td>
								<td>
									<?php if (!empty($notebook['isbn'])): ?>
										<small><?php echo htmlspecialchars($notebook['isbn']); ?></small>
									<?php else: ?>
										<span class="text-muted">-</span>
									<?php endif; ?>
								</td>
								<td><?php echo $notebook['mrp'] ? '₹' . number_format($notebook['mrp'], 2) : '-'; ?></td>
								<td><strong><?php echo $notebook['selling_price'] ? '₹' . number_format($notebook['selling_price'], 2) : '-'; ?></strong></td>
								<td><?php echo $notebook['gst_percentage'] ? number_format($notebook['gst_percentage'], 2) . '%' : '-'; ?></td>
								<td>
									<div class="form-check form-switch mb-0">
										<input class="form-check-input" type="checkbox" id="status-switch-nb-<?php echo $notebook['id']; ?>"
											<?php echo $notebook['status'] == 'active' ? 'checked' : ''; ?>
											onchange="toggleNotebookStatus(<?php echo $notebook['id']; ?>, '<?php echo $notebook['status']; ?>')">
										<label class="form-check-label small" for="status-switch-nb-<?php echo $notebook['id']; ?>">
											<?php echo $notebook['status'] == 'active' ? 'Active' : 'Inactive'; ?>
										</label>
									</div>
								</td>
								<td class="text-end">
									<a href="<?php echo base_url('products/notebooks/edit/' . $notebook['id']); ?>" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Edit">
										<i class="isax isax-edit"></i>
									</a>
									<a href="<?php echo base_url('products/notebooks/delete/' . $notebook['id']); ?>" onclick="return confirm('Are you sure you want to delete this notebook?');" class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Delete">
										<i class="isax isax-trash"></i>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else:
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 13,
							'icon' => 'book',
							'message' => 'No notebooks found.',
						));
					endif; ?>
				</tbody>
			</table>
		</div>
		
		<?php if (!empty($notebook_list)): ?>
			<div class="erp-pager">
				<?php if ($total_pages > 1): ?>
					<nav aria-label="Page navigation">
						<ul class="pagination mb-0">
							<?php if ($current_page > 1): ?>
								<li class="page-item">
									<a class="page-link" href="<?php echo base_url('products/notebooks?' . http_build_query(array_merge($filters, array('page' => $current_page - 1)))); ?>" aria-label="Previous">&lsaquo;</a>
								</li>
							<?php else: ?>
								<li class="page-item disabled">
									<span class="page-link">&lsaquo;</span>
								</li>
							<?php endif; ?>
							
							<?php for ($i = 1; $i <= $total_pages; $i++): ?>
								<?php if ($i == $current_page): ?>
									<li class="page-item active">
										<span class="page-link"><?php echo $i; ?></span>
									</li>
								<?php else: ?>
									<li class="page-item">
										<a class="page-link" href="<?php echo base_url('products/notebooks?' . http_build_query(array_merge($filters, array('page' => $i)))); ?>"><?php echo $i; ?></a>
									</li>
								<?php endif; ?>
							<?php endfor; ?>
							
							<?php if ($current_page < $total_pages): ?>
								<li class="page-item">
									<a class="page-link" href="<?php echo base_url('products/notebooks?' . http_build_query(array_merge($filters, array('page' => $current_page + 1)))); ?>" aria-label="Next">&rsaquo;</a>
								</li>
							<?php else: ?>
								<li class="page-item disabled">
									<span class="page-link">&rsaquo;</span>
								</li>
							<?php endif; ?>
						</ul>
					</nav>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</div>

<script>
function toggleNotebookStatus(notebookId, currentStatus) {
	var newStatus = (currentStatus === 'active') ? 'inactive' : 'active';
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
			} else {
				$('#status-switch-nb-' + notebookId).siblings('.form-check-label').text(newStatus.charAt(0).toUpperCase() + newStatus.slice(1));
			}
		},
		error: function() {
			alert('Something went wrong');
			$('#status-switch-nb-' + notebookId).prop('checked', currentStatus === 'active');
		}
	});
}
</script>