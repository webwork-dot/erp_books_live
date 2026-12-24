<?php
ob_start();
?>
<a href="<?php echo base_url('products/individual-products/import'); ?>" class="btn btn-outline-primary btn-sm">
	<i class="isax isax-import me-1"></i> Bulk Import
</a>
<a href="<?php echo base_url('products/individual-products/add'); ?>" class="btn btn-primary btn-sm">
	<i class="isax isax-add me-1"></i> Add Product
</a>
<?php
$individual_products_actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Manage Individual Products',
	'subtitle' => 'Home · Products · Individual Products',
	'back_url' => base_url('dashboard'),
	'actions_html' => $individual_products_actions
));
$filters = isset($filters) && is_array($filters) ? $filters : array();
$total_products = isset($total_products) ? (int)$total_products : 0;
$current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
$per_page = isset($per_page) ? max(1, (int)$per_page) : 10;
$total_pages = isset($total_pages) ? (int)$total_pages : 0;
$individual_extra = 0;
if (!empty($filters['product_type'])) $individual_extra++;
if (!empty($filters['category_id'])) $individual_extra++;
$individual_reset = base_url('products/individual-products');
?>
<form method="get" action="<?php echo base_url('products/individual-products'); ?>" class="erp-filter-bar <?php echo $individual_extra > 0 ? 'is-expanded' : ''; ?>">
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
				<span class="erp-filter-more-label"><?php echo $individual_extra > 0 ? 'Fewer filters' : 'More filters'; ?></span>
				<span class="erp-filter-badge <?php echo $individual_extra ? '' : 'is-zero'; ?>"><?php echo $individual_extra ?: ''; ?></span>
				<i class="isax isax-arrow-down-1 erp-filter-chevron"></i>
			</button>
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo htmlspecialchars($individual_reset); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
	<div class="erp-filter-extra">
		<div class="erp-filter-field">
			<label class="erp-filter-label">Product Type</label>
			<select name="product_type" class="form-select select">
				<option value="">All Types</option>
				<option value="textbook" <?php echo (isset($filters['product_type']) && $filters['product_type'] == 'textbook') ? 'selected' : ''; ?>>Textbook</option>
				<option value="notebook" <?php echo (isset($filters['product_type']) && $filters['product_type'] == 'notebook') ? 'selected' : ''; ?>>Notebook</option>
				<option value="stationery" <?php echo (isset($filters['product_type']) && $filters['product_type'] == 'stationery') ? 'selected' : ''; ?>>Stationery</option>
				<option value="uniform" <?php echo (isset($filters['product_type']) && $filters['product_type'] == 'uniform') ? 'selected' : ''; ?>>Uniform</option>
				<option value="individual" <?php echo (isset($filters['product_type']) && $filters['product_type'] == 'individual') ? 'selected' : ''; ?>>Individual Product</option>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Category</label>
			<select name="category_id" class="form-select select">
				<option value="">All Categories</option>
				<?php if (!empty($categories)): foreach ($categories as $cat): ?>
					<option value="<?php echo $cat['id']; ?>" <?php echo (isset($filters['category_id']) && $filters['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($cat['name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
	</div>
</form>

<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Individual Products</h6>
		<div class="erp-table-meta"><?php echo $total_products; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>#</th>
						<th class="erp-thumb-col" aria-label="Image"></th>
						<th>Product Name</th>
						<th>Type</th>
						<th>Category</th>
						<th>Variations</th>
						<th>SKU / ISBN</th>
						<th>MRP</th>
						<th>Selling</th>
						<th>Status</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($products_list)): ?>
						<?php $sr_no = (($current_page - 1) * $per_page) + 1; foreach ($products_list as $product): ?>
							<?php
								$sku_isbn = array();
								if (!empty($product['sku'])) $sku_isbn[] = 'SKU: ' . $product['sku'];
								if (!empty($product['isbn'])) $sku_isbn[] = 'ISBN: ' . $product['isbn'];
								$sku_isbn_text = !empty($sku_isbn) ? implode(' · ', $sku_isbn) : '-';

								$variation_text = '-';
								if (!empty($product['has_variations'])) {
									$parts = array();
									if (!empty($product['variation_types_display'])) $parts[] = $product['variation_types_display'];
									$parts[] = (isset($product['variation_combinations_count']) ? (int)$product['variation_combinations_count'] : 0) . ' combos';
									$variation_text = implode(' · ', $parts);
								}

								if (!empty($product['has_variations']) && isset($product['min_mrp'], $product['max_mrp'])) {
									$mrp_text = ($product['min_mrp'] == $product['max_mrp'])
										? '₹' . number_format($product['min_mrp'], 2)
										: '₹' . number_format($product['min_mrp'], 2) . '–₹' . number_format($product['max_mrp'], 2);
								} elseif (!empty($product['mrp'])) {
									$mrp_text = '₹' . number_format($product['mrp'], 2);
								} else {
									$mrp_text = '-';
								}

								if (!empty($product['has_variations']) && isset($product['min_selling_price'], $product['max_selling_price'])) {
									$sell_text = ($product['min_selling_price'] == $product['max_selling_price'])
										? '₹' . number_format($product['min_selling_price'], 2)
										: '₹' . number_format($product['min_selling_price'], 2) . '–₹' . number_format($product['max_selling_price'], 2);
								} elseif (!empty($product['selling_price'])) {
									$sell_text = '₹' . number_format($product['selling_price'], 2);
								} else {
									$sell_text = '-';
								}

								$edit_url = '';
								$delete_url = '';
								$duplicate_url = '';
								$duplicate_field = '';
								switch ($product['product_type']) {
									case 'textbook':
										$edit_url = base_url('products/textbook/edit/' . $product['id']);
										$delete_url = base_url('products/textbook/delete/' . $product['id']);
										$duplicate_url = base_url('products/textbook/duplicate');
										$duplicate_field = 'textbook_id';
										break;
									case 'notebook':
										$edit_url = base_url('products/notebooks/edit/' . $product['id']);
										$delete_url = base_url('products/notebooks/delete/' . $product['id']);
										$duplicate_url = base_url('products/notebooks/duplicate');
										$duplicate_field = 'notebook_id';
										break;
									case 'stationery':
										$edit_url = base_url('products/stationery/edit/' . $product['id']);
										$delete_url = base_url('products/stationery/delete/' . $product['id']);
										$duplicate_url = base_url('products/stationery/duplicate');
										$duplicate_field = 'stationery_id';
										break;
									case 'uniform':
										$edit_url = base_url('products/uniforms/edit/' . $product['id']);
										$delete_url = base_url('products/uniforms/delete/' . $product['id']);
										$duplicate_url = base_url('products/uniforms/duplicate_uniform');
										$duplicate_field = 'uniform_id';
										break;
									case 'cloths':
										$edit_url = base_url('products/cloths/edit/' . $product['id']);
										$delete_url = base_url('products/cloths/delete/' . $product['id']);
										$duplicate_url = base_url('products/cloths/duplicate_cloth');
										$duplicate_field = 'cloth_id';
										break;
									case 'individual':
										$edit_url = base_url('products/individual-products/edit/' . $product['id']);
										$delete_url = base_url('products/individual-products/delete/' . $product['id']);
										$duplicate_url = base_url('products/individual-products/duplicate');
										$duplicate_field = 'product_id';
										break;
								}
							?>
							<tr>
								<td class="text-nowrap"><?php echo $sr_no++; ?></td>
								<td>
									<?php if (!empty($product['image'])): ?>
										<img class="erp-thumb" src="<?php echo base_url($product['image']); ?>" alt="" onerror="<?php echo vendor_product_img_fallback_onerror(); ?>">
									<?php else: ?>
										<img class="erp-thumb is-favicon-fallback" src="<?php echo htmlspecialchars(vendor_product_fallback_image_url()); ?>" alt="">
									<?php endif; ?>
								</td>
								<td>
									<span class="fw-semibold"><?php echo htmlspecialchars($product['product_name']); ?></span><?php if (!empty($product['display_name']) && $product['display_name'] != $product['product_name']): ?><span class="text-muted"> · <?php echo htmlspecialchars($product['display_name']); ?></span><?php endif; ?>
								</td>
								<td class="text-nowrap"><span class="erp-badge erp-badge-blue"><?php echo ucfirst($product['product_type']); ?></span></td>
								<td><span class="erp-cell-clamp" title="<?php echo htmlspecialchars(!empty($product['category_display']) ? $product['category_display'] : '-'); ?>"><?php echo !empty($product['category_display']) ? htmlspecialchars($product['category_display']) : '-'; ?></span></td>
								<td><span class="erp-cell-clamp" title="<?php echo htmlspecialchars($variation_text); ?>"><?php echo htmlspecialchars($variation_text); ?></span></td>
								<td class="text-nowrap"><?php echo htmlspecialchars($sku_isbn_text); ?></td>
								<td class="text-nowrap"><?php echo $mrp_text; ?></td>
								<td class="text-nowrap"><?php echo $sell_text; ?></td>
								<td class="text-nowrap">
									<?php if (!empty($product['status']) && $product['status'] == 'active'): ?>
										<span class="erp-badge erp-badge-green">Active</span>
									<?php else: ?>
										<span class="erp-badge erp-badge-red">Inactive</span>
									<?php endif; ?>
								</td>
								<td class="text-end text-nowrap">
									<?php if ($edit_url || $delete_url): ?>
										<div class="dropdown erp-row-actions d-inline-block">
											<button type="button" class="btn btn-sm erp-kebab-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Actions">
												<span class="erp-kebab-dots" aria-hidden="true"></span>
											</button>
											<ul class="dropdown-menu dropdown-menu-end shadow-sm">
												<?php if ($duplicate_url): ?>
													<li>
														<button type="button" class="dropdown-item" onclick='openDuplicateProductModal(<?php echo (int)$product['id']; ?>, <?php echo json_encode($product['product_name']); ?>, <?php echo json_encode($duplicate_url); ?>, <?php echo json_encode($duplicate_field); ?>)'>
															<i class="isax isax-copy me-2"></i>Duplicate
														</button>
													</li>
												<?php endif; ?>
												<?php if ($edit_url): ?>
													<li>
														<a class="dropdown-item" href="<?php echo $edit_url; ?>">
															<i class="isax isax-edit me-2"></i>Edit
														</a>
													</li>
												<?php endif; ?>
												<?php if ($delete_url): ?>
													<li>
														<a class="dropdown-item text-danger" href="<?php echo $delete_url; ?>" onclick="event.preventDefault(); confirmDelete('<?php echo $delete_url; ?>', 'Are you sure you want to delete this product?'); return false;">
															<i class="isax isax-trash me-2"></i>Delete
														</a>
													</li>
												<?php endif; ?>
											</ul>
										</div>
									<?php else: ?>
										<span class="text-muted">-</span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else:
                        $this->load->view('vendor/layouts/partials/empty_state', array(
                            'colspan' => 11,
                            'icon' => 'box',
                            'message' => 'No individual products found.',
                        ));
					endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<div class="erp-pager">
		<div class="erp-pager-meta">
			<?php
			if (!empty($products_list) && $total_products > 0) {
				$from = (($current_page - 1) * $per_page) + 1;
				$to = min($current_page * $per_page, $total_products);
				echo 'Showing ' . $from . '–' . $to . ' of ' . $total_products;
			} else {
				echo '0 records';
			}
			?>
		</div>
		<?php if ($total_pages > 1): ?>
			<nav aria-label="Page navigation">
				<ul class="pagination mb-0">
					<?php if ($current_page > 1): ?>
						<li class="page-item"><a class="page-link" href="<?php echo base_url('products/individual-products?' . http_build_query(array_merge($filters, array('page' => $current_page - 1)))); ?>">&lsaquo;</a></li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
					<?php endif; ?>
					<?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
						<li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
							<?php if ($i == $current_page): ?>
								<span class="page-link"><?php echo $i; ?></span>
							<?php else: ?>
								<a class="page-link" href="<?php echo base_url('products/individual-products?' . http_build_query(array_merge($filters, array('page' => $i)))); ?>"><?php echo $i; ?></a>
							<?php endif; ?>
						</li>
					<?php endfor; ?>
					<?php if ($current_page < $total_pages): ?>
						<li class="page-item"><a class="page-link" href="<?php echo base_url('products/individual-products?' . http_build_query(array_merge($filters, array('page' => $current_page + 1)))); ?>">&rsaquo;</a></li>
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
function confirmAction(message, title, confirmText, cancelText) {
	if (typeof Swal !== 'undefined') {
		return Swal.fire({
			title: title || 'Confirm',
			text: message,
			icon: 'warning',
			showCancelButton: true,
			confirmButtonText: confirmText || 'Yes',
			cancelButtonText: cancelText || 'Cancel',
			confirmButtonColor: '#dc3545',
			cancelButtonColor: '#6c757d'
		}).then(function(result) {
			return result.isConfirmed;
		});
	}
	return Promise.resolve(confirm(message));
}

function confirmDelete(url, message) {
	confirmAction(message || 'Are you sure you want to delete this item?', 'Confirm Delete', 'Yes, Delete', 'Cancel').then(function(confirmed) {
		if (confirmed) window.location.href = url;
	});
}
</script>
