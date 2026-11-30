<?php
ob_start();
?>
<div class="d-flex gap-2">
	<a href="<?php echo base_url('products/stationery/import'); ?>" class="btn btn-outline-primary">
		<i class="isax isax-import"></i> Bulk Import
	</a>
	<a href="<?php echo base_url('products/stationery/add'); ?>" class="btn btn-primary">
		<i class="isax isax-add"></i> Add New Stationery
	</a>
</div>
<?php
$stationery_actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Manage Stationery',
	'subtitle' => 'Home · Products · Stationery',
	'back_url' => base_url('dashboard'),
	'actions_html' => $stationery_actions
));
?>

<?php
$stationery_extra = 0;
if (!empty($filters['category_id'])) $stationery_extra++;
$stationery_reset = base_url('products/stationery');
?>
<form method="get" action="<?php echo base_url('products/stationery'); ?>" class="erp-filter-bar <?php echo $stationery_extra > 0 ? 'is-expanded' : ''; ?>">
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
				<span class="erp-filter-more-label"><?php echo $stationery_extra > 0 ? 'Fewer filters' : 'More filters'; ?></span>
				<span class="erp-filter-badge <?php echo $stationery_extra ? '' : 'is-zero'; ?>"><?php echo $stationery_extra ?: ''; ?></span>
				<i class="isax isax-arrow-down-1 erp-filter-chevron"></i>
			</button>
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo htmlspecialchars($stationery_reset); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
	<div class="erp-filter-extra">
		<div class="erp-filter-field">
			<label class="erp-filter-label">Category</label>
			<select name="category_id" class="form-select select">
				<option value="">All Categories</option>
				<?php if (!empty($categories)): foreach ($categories as $category): ?>
					<option value="<?php echo $category['id']; ?>" <?php echo (isset($filters['category_id']) && $filters['category_id'] == $category['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($category['name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
	</div>
</form>

<!-- Stationery List -->
<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Stationery</h6>
		<div class="erp-table-meta"><?php echo (int)$total_stationery; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
		<table class="table erp-table">
			<thead>
				<tr>
					<th>SR No.</th>
					<th>Product Name</th>
					<th>Category</th>
					<th>SKU</th>
					<th>MRP</th>
					<th>Selling Price</th>
					<th>Status</th>
					<th class="text-end">Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php if (!empty($stationery_list)): ?>
					<?php $sr_no = (($current_page - 1) * $per_page) + 1; foreach ($stationery_list as $stationery): ?>
						<tr>
							<td><?php echo $sr_no++; ?></td>
							<td><?php echo htmlspecialchars($stationery['product_name']); ?></td>
							<td><?php echo htmlspecialchars($stationery['category_name']); ?></td>
							<td><?php echo htmlspecialchars($stationery['sku'] ? $stationery['sku'] : '-'); ?></td>
							<td><?php echo $stationery['mrp'] ? '₹' . number_format($stationery['mrp'], 2) : '-'; ?></td>
							<td><?php echo $stationery['selling_price'] ? '₹' . number_format($stationery['selling_price'], 2) : '-'; ?></td>
							<td>
								<span class="badge <?php echo $stationery['status'] == 'active' ? 'badge-success' : 'badge-danger'; ?>">
									<?php echo ucfirst($stationery['status']); ?>
								</span>
							</td>
							<td class="text-end">
								<a href="<?php echo base_url('products/stationery/edit/' . $stationery['id']); ?>" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Edit">
									<i class="isax isax-edit"></i>
								</a>
								<a href="<?php echo base_url('products/stationery/delete/' . $stationery['id']); ?>" onclick="return confirm('Are you sure you want to delete this stationery?');" class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Delete">
									<i class="isax isax-trash"></i>
								</a>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php else:
					$this->load->view('vendor/layouts/partials/empty_state', array(
						'colspan' => 8,
						'icon' => 'note',
						'message' => 'No stationery found.',
					));
				endif; ?>
			</tbody>
		</table>
		</div>
		
		<?php if (!empty($stationery_list)): ?>
			<div class="erp-pager">
				<?php if ($total_pages > 1): ?>
					<nav aria-label="Page navigation">
						<ul class="pagination mb-0">
							<?php if ($current_page > 1): ?>
								<li class="page-item">
									<a class="page-link" href="<?php echo base_url('products/stationery?' . http_build_query(array_merge($filters, array('page' => $current_page - 1)))); ?>" aria-label="Previous">&lsaquo;</a>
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
										<a class="page-link" href="<?php echo base_url('products/stationery?' . http_build_query(array_merge($filters, array('page' => $i)))); ?>"><?php echo $i; ?></a>
									</li>
								<?php endif; ?>
							<?php endfor; ?>
							
							<?php if ($current_page < $total_pages): ?>
								<li class="page-item">
									<a class="page-link" href="<?php echo base_url('products/stationery?' . http_build_query(array_merge($filters, array('page' => $current_page + 1)))); ?>" aria-label="Next">&rsaquo;</a>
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

