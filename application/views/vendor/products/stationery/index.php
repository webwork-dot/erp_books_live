<?php
ob_start();
?>
<div class="d-flex gap-2">
	<a href="<?php echo base_url('products/stationery/import'); ?>" class="btn btn-outline-primary btn-sm">
		<i class="isax isax-import me-1"></i> Bulk Import
	</a>
	<a href="<?php echo base_url('products/stationery/add'); ?>" class="btn btn-primary btn-sm">
		<i class="isax isax-add me-1"></i> Add Stationery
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
$filters = isset($filters) && is_array($filters) ? $filters : array();
$total_stationery = isset($total_stationery) ? (int)$total_stationery : 0;
$current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
$per_page = isset($per_page) ? max(1, (int)$per_page) : 10;
$total_pages = isset($total_pages) ? (int)$total_pages : 0;
$stationery_extra = !empty($filters['category_id']) ? 1 : 0;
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

<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Stationery</h6>
		<div class="erp-table-meta"><?php echo $total_stationery; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>#</th>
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
								<td class="text-nowrap"><?php echo $sr_no++; ?></td>
								<td><span class="fw-semibold"><?php echo htmlspecialchars($stationery['product_name']); ?></span></td>
								<td class="text-nowrap"><?php echo htmlspecialchars($stationery['category_name'] ? $stationery['category_name'] : '-'); ?></td>
								<td class="text-nowrap"><?php echo htmlspecialchars($stationery['sku'] ? $stationery['sku'] : '-'); ?></td>
								<td class="text-nowrap"><?php echo $stationery['mrp'] ? '₹' . number_format($stationery['mrp'], 2) : '-'; ?></td>
								<td class="text-nowrap"><?php echo $stationery['selling_price'] ? '₹' . number_format($stationery['selling_price'], 2) : '-'; ?></td>
								<td class="text-nowrap">
									<?php if ($stationery['status'] == 'active'): ?>
										<span class="erp-badge erp-badge-green">Active</span>
									<?php else: ?>
										<span class="erp-badge erp-badge-red">Inactive</span>
									<?php endif; ?>
								</td>
								<td class="text-end text-nowrap">
									<div class="dropdown erp-row-actions d-inline-block">
										<button type="button" class="btn btn-sm erp-kebab-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Actions">
											<span class="erp-kebab-dots" aria-hidden="true"></span>
										</button>
										<ul class="dropdown-menu dropdown-menu-end shadow-sm">
											<li>
												<button type="button" class="dropdown-item" onclick='openDuplicateProductModal(<?php echo (int)$stationery['id']; ?>, <?php echo json_encode($stationery['product_name']); ?>, <?php echo json_encode(base_url('products/stationery/duplicate')); ?>, "stationery_id")'>
													<i class="isax isax-copy me-2"></i>Duplicate
												</button>
											</li>
											<li>
												<a class="dropdown-item" href="<?php echo base_url('products/stationery/edit/' . $stationery['id']); ?>">
													<i class="isax isax-edit me-2"></i>Edit
												</a>
											</li>
											<li>
												<a class="dropdown-item text-danger" href="<?php echo base_url('products/stationery/delete/' . $stationery['id']); ?>" onclick="return confirm('Are you sure you want to delete this stationery?');">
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
							'colspan' => 8,
							'icon' => 'note',
							'message' => 'No stationery found.',
						));
					endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<div class="erp-pager">
		<div class="erp-pager-meta">
			<?php
			if (!empty($stationery_list) && $total_stationery > 0) {
				$from = (($current_page - 1) * $per_page) + 1;
				$to = min($current_page * $per_page, $total_stationery);
				echo 'Showing ' . $from . '–' . $to . ' of ' . $total_stationery;
			} else {
				echo '0 records';
			}
			?>
		</div>
		<?php if ($total_pages > 1): ?>
			<nav aria-label="Page navigation">
				<ul class="pagination mb-0">
					<?php if ($current_page > 1): ?>
						<li class="page-item"><a class="page-link" href="<?php echo base_url('products/stationery?' . http_build_query(array_merge($filters, array('page' => $current_page - 1)))); ?>">&lsaquo;</a></li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
					<?php endif; ?>
					<?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
						<li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
							<?php if ($i == $current_page): ?>
								<span class="page-link"><?php echo $i; ?></span>
							<?php else: ?>
								<a class="page-link" href="<?php echo base_url('products/stationery?' . http_build_query(array_merge($filters, array('page' => $i)))); ?>"><?php echo $i; ?></a>
							<?php endif; ?>
						</li>
					<?php endfor; ?>
					<?php if ($current_page < $total_pages): ?>
						<li class="page-item"><a class="page-link" href="<?php echo base_url('products/stationery?' . http_build_query(array_merge($filters, array('page' => $current_page + 1)))); ?>">&rsaquo;</a></li>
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
