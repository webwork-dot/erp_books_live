<div class="stock-page">
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
	<div class="d-flex align-items-center gap-2">
		<a href="<?php echo base_url('dashboard'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6 class="mb-0">Stock Management</h6>
			<small class="text-muted">Uniforms / books stock by size</small>
		</div>
	</div>
	<div class="d-flex gap-2 flex-wrap stock-top-actions">
		<button type="button" class="btn btn-outline-info btn-sm" id="openOutOfStockMsgBtn"><i class="isax isax-message-text me-1"></i>Out of Stock Msg</button>
		<a href="<?php echo base_url('products/stock_management/ledger'); ?>" class="btn btn-outline-secondary btn-sm"><i class="isax isax-document-text me-1"></i>Stock Ledger</a>
		<a href="<?php echo base_url('products/stock_management/update'); ?>" class="btn btn-primary btn-sm"><i class="isax isax-edit me-1"></i>Adjust Stock</a>
		<a href="<?php echo base_url('products/stock_management/import'); ?>" class="btn btn-outline-primary btn-sm"><i class="isax isax-import me-1"></i>Import</a>
		<a href="<?php echo base_url('products/stock_management/export'); ?>" class="btn btn-outline-success btn-sm"><i class="isax isax-document-download me-1"></i>Export CSV</a>
	</div>
</div>
<style>
.stock-page .form-label {
	font-size: 0.68rem;
	font-weight: 600;
	margin-bottom: 0.05rem;
	line-height: 1.15;
}
.stock-page .card {
	border: 1px solid #d8e0ea;
	border-radius: 6px;
}
.stock-page .card-body {
	padding: 0.55rem 0.7rem;
}
.stock-page .stock-filter-card {
	border-radius: 6px;
}
.stock-page .stock-filter-card .card-body {
	padding: 0.3rem 0.45rem;
}
.stock-page .form-control-sm,
.stock-page .form-select-sm {
	height: 30px;
	min-height: 30px;
	padding: 0.15rem 0.45rem;
	font-size: 0.78rem;
	line-height: 1.2;
}
.stock-page .card-header {
	padding: 0.4rem 0.7rem;
	font-size: 0.8rem;
	background: #f8fafc;
	border-bottom: 1px solid #e2e8f0;
}
.stock-table-wrap {
	overflow-x: auto;
	-webkit-overflow-scrolling: touch;
}
.stock-table-wrap .table {
	min-width: 780px;
	margin-bottom: 0;
	border-collapse: collapse;
}
.stock-col-product .stock-product-meta {
	display: block;
	font-size: 0.65rem;
	color: #64748b;
	line-height: 1.25;
	margin-top: 0.1rem;
	white-space: normal;
}
.stock-table-wrap .table th,
.stock-table-wrap .table td {
	vertical-align: middle;
	white-space: nowrap;
	padding: 0.28rem 0.4rem !important;
	font-size: 0.75rem;
	border-color: #c5d0de !important;
}
.stock-table-wrap .table thead th {
	background: var(--vendor-sidebar-bg, var(--vendor-primary, #1e293b)) !important;
	color: #fff !important;
	font-size: 0.68rem;
	text-transform: uppercase;
	letter-spacing: .03em;
	font-weight: 650;
}
.stock-col-product {
	min-width: 160px;
	max-width: 240px;
	white-space: normal !important;
	line-height: 1.2;
}
.stock-col-school {
	min-width: 120px;
	max-width: 170px;
	white-space: normal !important;
	line-height: 1.2;
}
.stock-page .stock-top-actions .btn,
.stock-page .stock-filters .sf-actions .btn,
.stock-col-action .btn {
	border-width: 1.5px;
	font-weight: 600;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	line-height: 1;
	box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
}
.stock-page .stock-top-actions .btn {
	height: 32px;
	min-height: 32px;
	padding: 0 0.7rem;
	font-size: 0.78rem;
	border-radius: 6px;
}
.stock-page .stock-top-actions .btn i,
.stock-col-action .btn i {
	font-size: 0.9rem;
}
/* Keep outline hover readable even when vendor --secondary is #fff */
.stock-page .btn-outline-secondary,
.stock-page .btn-outline-primary,
.stock-page .btn-outline-success,
.stock-page .btn-outline-info {
	background: #fff !important;
}
.stock-page .btn-outline-secondary {
	border-color: #64748b !important;
	color: #334155 !important;
}
.stock-page .btn-outline-secondary:hover,
.stock-page .btn-outline-secondary:focus,
.stock-page .btn-outline-secondary:active {
	background: #334155 !important;
	border-color: #334155 !important;
	color: #fff !important;
}
.stock-page .btn-outline-primary:hover,
.stock-page .btn-outline-primary:focus,
.stock-page .btn-outline-primary:active {
	background: var(--vendor-primary, #116B31) !important;
	border-color: var(--vendor-primary, #116B31) !important;
	color: #fff !important;
}
.stock-page .btn-outline-success:hover,
.stock-page .btn-outline-success:focus,
.stock-page .btn-outline-success:active {
	background: #16a34a !important;
	border-color: #16a34a !important;
	color: #fff !important;
}
.stock-page .btn-outline-info:hover,
.stock-page .btn-outline-info:focus,
.stock-page .btn-outline-info:active {
	background: #0ea5e9 !important;
	border-color: #0ea5e9 !important;
	color: #fff !important;
}
.stock-page .btn-primary:hover,
.stock-page .btn-primary:focus,
.stock-page .btn-primary:active {
	color: #fff !important;
}
.stock-col-action {
	min-width: 190px;
}
.stock-col-action .d-flex {
	flex-wrap: nowrap;
	gap: 0.35rem;
}
.stock-col-action .btn {
	height: 28px;
	min-height: 28px;
	padding: 0 0.55rem;
	font-size: 0.72rem;
	border-radius: 5px;
	white-space: nowrap;
}
.stock-col-action .btn i {
	font-size: 0.85rem;
}
.stock-thumb {
	width: 32px;
	height: 32px;
	object-fit: contain;
	border-radius: 3px;
	border: 1px solid #e2e8f0;
	background: #fff;
	display: block;
	padding: 1px;
}
.stock-oos-badge {
	display: inline-block;
	font-size: 0.65rem;
	font-weight: 650;
	padding: 0.12rem 0.35rem;
	border-radius: 3px;
	background: #fee2e2;
	color: #b91c1c;
	white-space: nowrap;
}
.stock-low-badge {
	display: inline-block;
	font-size: 0.62rem;
	font-weight: 650;
	padding: 0.1rem 0.3rem;
	border-radius: 3px;
	background: #fef3c7;
	color: #92400e;
	margin-left: 0.2rem;
}
.stock-page .stock-hint {
	font-size: 0.68rem;
	color: #64748b;
	line-height: 1.2;
	white-space: nowrap;
}
.stock-page .stock-filters {
	display: flex;
	flex-wrap: wrap;
	align-items: flex-end;
	gap: 0.25rem 0.4rem;
}
.stock-page .stock-filters .sf-field {
	display: flex;
	flex-direction: column;
	min-width: 0;
}
.stock-page .stock-filters .sf-search { flex: 1 1 160px; max-width: 240px; }
.stock-page .stock-filters .sf-school { flex: 1 1 130px; max-width: 180px; }
.stock-page .stock-filters .sf-board { flex: 0 1 90px; max-width: 110px; }
.stock-page .stock-filters .sf-stock { flex: 0 1 100px; max-width: 120px; }
.stock-page .stock-filters .sf-actions {
	display: flex;
	flex-direction: row;
	align-items: center;
	gap: 0.3rem;
	flex: 0 0 auto;
	height: 30px;
}
.stock-page .stock-filters .sf-actions .btn {
	height: 30px;
	min-height: 30px;
	padding: 0 0.65rem;
	font-size: 0.75rem;
	border-radius: 5px;
	box-sizing: border-box;
}
</style>

<?php
	$has_uniform_feature = !empty($has_uniform_feature);
	$show_book_stock_filters = !empty($show_book_stock_filters);
	$show_stationery_stock_filters = !empty($show_stationery_stock_filters);
	$show_uniform_stock_filters = !empty($show_uniform_stock_filters);
	$show_shoe_stock_filters = !empty($show_shoe_stock_filters);
	$has_textbook_feature = !empty($has_textbook_feature);
	$has_notebook_feature = !empty($has_notebook_feature);
	$filter_product_type = isset($filter_product_type) ? (string)$filter_product_type : '';
	$stock_colspan = $has_uniform_feature ? 8 : 5;
?>
<?php if (!$tables_ready): ?>
	<div class="alert alert-warning py-2">
		Stock tables are not available yet. Enable <code>stock_management</code> and sync vendor features first.
	</div>
<?php else: ?>
	<div class="card mb-2 stock-filter-card">
		<div class="card-body">
			<form method="get" action="<?php echo base_url('products/stock_management'); ?>">
			<div class="stock-filters">
				<div class="sf-field sf-search">
					<label class="form-label">Search</label>
					<input type="text" name="q" value="<?php echo htmlspecialchars((string)$search_q); ?>" class="form-control form-control-sm" placeholder="Product, size, type, id">
				</div>
				<div class="sf-field sf-stock" style="min-width:120px;max-width:150px;">
					<label class="form-label">Type</label>
					<select name="product_type" class="form-select form-select-sm">
						<option value="">All Types</option>
						<?php if ($has_textbook_feature): ?>
							<option value="textbook" <?php echo ($filter_product_type === 'textbook') ? 'selected' : ''; ?>>Textbook</option>
						<?php endif; ?>
						<?php if ($has_notebook_feature): ?>
							<option value="notebook" <?php echo ($filter_product_type === 'notebook') ? 'selected' : ''; ?>>Notebook</option>
						<?php endif; ?>
						<?php if ($show_stationery_stock_filters): ?>
							<option value="stationery" <?php echo ($filter_product_type === 'stationery') ? 'selected' : ''; ?>>Stationery</option>
						<?php endif; ?>
						<option value="individual" <?php echo ($filter_product_type === 'individual') ? 'selected' : ''; ?>>Individual</option>
						<?php if ($show_uniform_stock_filters): ?>
							<option value="uniform" <?php echo ($filter_product_type === 'uniform') ? 'selected' : ''; ?>>Uniform</option>
						<?php endif; ?>
						<?php if ($show_shoe_stock_filters): ?>
							<option value="shoe" <?php echo ($filter_product_type === 'shoe') ? 'selected' : ''; ?>>Shoe</option>
						<?php endif; ?>
					</select>
				</div>
				<div class="sf-field sf-school">
					<label class="form-label">School</label>
					<select name="school_id" class="form-select form-select-sm">
						<option value="">All Schools</option>
						<?php foreach ($schools as $s): ?>
							<option value="<?php echo (int)$s['id']; ?>" <?php echo ((int)$filter_school_id === (int)$s['id']) ? 'selected' : ''; ?>>
								<?php echo htmlspecialchars((string)$s['school_name']); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="sf-field sf-board">
					<label class="form-label">Board</label>
					<select name="board_id" class="form-select form-select-sm">
						<option value="">All</option>
						<?php foreach ($boards as $b): ?>
							<option value="<?php echo (int)$b['id']; ?>" <?php echo ((int)$filter_board_id === (int)$b['id']) ? 'selected' : ''; ?>>
								<?php echo htmlspecialchars((string)$b['board_name']); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="sf-field sf-stock">
					<label class="form-label">Stock Filter</label>
					<select name="stock_filter" class="form-select form-select-sm">
						<option value="ALL" <?php echo ((string)$stock_filter === 'ALL') ? 'selected' : ''; ?>>All</option>
						<option value="IN" <?php echo ((string)$stock_filter === 'IN') ? 'selected' : ''; ?>>In Stock</option>
						<option value="OUT" <?php echo ((string)$stock_filter === 'OUT') ? 'selected' : ''; ?>>Out of Stock</option>
					</select>
				</div>
				<div class="sf-actions">
					<button type="submit" class="btn btn-sm btn-primary"><i class="isax isax-filter me-1"></i>Apply</button>
					<a href="<?php echo base_url('products/stock_management'); ?>" class="btn btn-sm btn-outline-secondary"><i class="isax isax-refresh me-1"></i>Reset</a>
					<?php if (!empty($show_bookset_predictions)): ?>
						<button type="button" class="btn btn-sm btn-outline-primary" id="openBooksetPredictBtn"><i class="isax isax-chart-2 me-1"></i>Bookset Predictions</button>
					<?php endif; ?>
				</div>
			</div>
			</form>
		</div>
	</div>

		<div class="card mb-2">
			<div class="card-body p-0">
				<div class="stock-table-wrap">
					<table class="table table-sm table-bordered mb-0">
						<thead>
							<tr>
								<th style="min-width: 48px;">Img</th>
								<th class="stock-col-product">Product</th>
								<?php if ($has_uniform_feature): ?>
									<th style="min-width: 70px;">Size</th>
									<th style="min-width: 70px;">Gender</th>
									<th class="stock-col-school">School</th>
								<?php endif; ?>
								<th style="min-width: 110px;">Total Qty</th>
								<th style="min-width: 130px;">Last Update</th>
								<th style="min-width: 140px;">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($stock_rows)): ?>
								<?php
									$placeholder_img = base_url('assets/template/img/placeholder-image.png');
									$vendor_logo_img = $placeholder_img;
									$logo_rel = !empty($current_vendor['logo']) ? ltrim((string)$current_vendor['logo'], '/') : '';
									if ($logo_rel !== '' && file_exists(FCPATH . $logo_rel)) {
										$vendor_logo_img = base_url($logo_rel);
									} elseif ($logo_rel !== '' && !empty($current_vendor['domain'])) {
										$domain = rtrim((string)$current_vendor['domain'], '/');
										if (!preg_match('#^https?://#i', $domain)) {
											$domain = 'https://' . $domain;
										}
										$vendor_logo_img = $domain . '/' . $logo_rel;
									} elseif (function_exists('get_simple_vendor_logo_url')) {
										$candidate = get_simple_vendor_logo_url();
										if (!empty($candidate)) {
											$vendor_logo_img = $candidate;
										}
									}
									if ($vendor_logo_img === $placeholder_img && is_file(FCPATH . 'assets/images/logo.png')) {
										$vendor_logo_img = base_url('assets/images/logo.png');
									}
								?>
								<?php foreach ($stock_rows as $i => $row): ?>
									<?php
										$qty_val = (float)$row['qty_available'];
										$is_out = ($qty_val <= 0);
										$is_low = (!$is_out && $qty_val <= (float)$low_stock_threshold);
										$img_url = $vendor_logo_img;
										if (!empty($row['image_path'])) {
											$img_path = trim((string)$row['image_path']);
											$img_url = (strpos($img_path, 'http://') === 0 || strpos($img_path, 'https://') === 0)
												? $img_path
												: (rtrim(get_vendor_domain_url(), '/') . '/' . ltrim($img_path, '/'));
										}
										$meta_parts = array();
										$product_type = strtolower((string)(isset($row['product_type']) ? $row['product_type'] : ''));
										$candidates = array();
										if ($product_type === 'uniform' || $product_type === 'shoe') {
											$candidates[] = ($product_type === 'shoe') ? 'Shoe' : 'Uniform';
											$candidates[] = isset($row['uniform_type_name']) ? $row['uniform_type_name'] : '';
											$candidates[] = isset($row['board_name']) ? $row['board_name'] : '';
											$candidates[] = isset($row['grade_name']) ? $row['grade_name'] : '';
										} elseif ($product_type === 'textbook') {
											$candidates[] = isset($row['publisher_name']) ? $row['publisher_name'] : '';
											$candidates[] = isset($row['board_name']) ? $row['board_name'] : '';
											$candidates[] = isset($row['grade_name']) ? $row['grade_name'] : '';
										} elseif ($product_type === 'notebook') {
											$nb_brand = isset($row['brand_name']) ? trim((string)$row['brand_name']) : '';
											if ($nb_brand === '' && !empty($row['publisher_name'])) {
												$nb_brand = (string)$row['publisher_name'];
											}
											$candidates[] = $nb_brand;
										} elseif ($product_type === 'stationery') {
											$candidates[] = isset($row['category_name']) ? $row['category_name'] : '';
											$candidates[] = isset($row['brand_name']) ? $row['brand_name'] : '';
											$candidates[] = isset($row['colour_name']) ? $row['colour_name'] : '';
										} else {
											$candidates[] = isset($row['uniform_type_name']) ? $row['uniform_type_name'] : '';
											$candidates[] = isset($row['publisher_name']) ? $row['publisher_name'] : '';
											$candidates[] = isset($row['board_name']) ? $row['board_name'] : '';
											$candidates[] = isset($row['grade_name']) ? $row['grade_name'] : '';
											$candidates[] = isset($row['category_name']) ? $row['category_name'] : '';
											$candidates[] = isset($row['brand_name']) ? $row['brand_name'] : '';
											$candidates[] = isset($row['colour_name']) ? $row['colour_name'] : '';
										}
										foreach ($candidates as $cand) {
											$cand = trim((string)$cand);
											if ($cand === '' || $cand === '-') {
												continue;
											}
											if (!in_array($cand, $meta_parts, TRUE)) {
												$meta_parts[] = $cand;
											}
										}
									?>
									<tr>
										<td>
											<img
												src="<?php echo htmlspecialchars($img_url); ?>"
												alt="<?php echo htmlspecialchars((string)$row['product_name']); ?>"
												class="stock-thumb"
												data-vendor-logo="<?php echo htmlspecialchars($vendor_logo_img); ?>"
												onerror="if(!this.dataset.triedVendor){this.dataset.triedVendor='1';this.src=this.dataset.vendorLogo||'<?php echo htmlspecialchars($vendor_logo_img, ENT_QUOTES); ?>';}else{this.onerror=null;this.src='<?php echo htmlspecialchars($placeholder_img, ENT_QUOTES); ?>';}">
										</td>
										<td class="stock-col-product">
											<?php echo htmlspecialchars((string)$row['product_name']); ?>
											<?php if (!empty($meta_parts)): ?>
												<span class="stock-product-meta"><?php echo htmlspecialchars(implode(' · ', $meta_parts)); ?></span>
											<?php endif; ?>
										</td>
										<?php if ($has_uniform_feature): ?>
											<td><?php echo htmlspecialchars((string)$row['variation_key']); ?></td>
											<td><?php echo htmlspecialchars((string)$row['gender']); ?></td>
											<td class="stock-col-school">
												<?php echo htmlspecialchars((string)$row['school_name']); ?>
												<?php if (!empty($row['branch_name'])): ?>
													<div><small class="text-muted"><?php echo htmlspecialchars((string)$row['branch_name']); ?></small></div>
												<?php endif; ?>
											</td>
										<?php endif; ?>
										<td>
											<?php if ($is_out): ?>
												<span class="stock-oos-badge">Out of Stock</span>
											<?php else: ?>
												<strong><?php echo (int)round($qty_val); ?></strong>
												<?php if ($is_low): ?>
													<span class="stock-low-badge">Low</span>
												<?php endif; ?>
											<?php endif; ?>
										</td>
										<td>
											<?php if (!empty($row['last_stock_update'])): ?>
												<?php echo date('d-m-Y h:i A', strtotime($row['last_stock_update'])); ?>
											<?php else: ?>
												<span class="text-muted">-</span>
											<?php endif; ?>
										</td>
										<td>
											<div class="d-flex gap-1">
												<?php
													$stock_update_qs = http_build_query(array(
														'item_type' => (string)$row['item_type'],
														'item_ref_id' => (int)$row['item_ref_id'],
														'variation_key' => (string)$row['variation_key'],
														'school_id' => isset($row['school_id']) ? (int)$row['school_id'] : 0,
														'branch_id' => isset($row['branch_id']) ? (int)$row['branch_id'] : 0,
														'product_name' => (string)$row['product_name'],
														'uniform_type' => (string)$row['uniform_type_name'],
														'school' => (string)$row['school_name'],
														'branch' => (string)$row['branch_name'],
														'board' => (string)$row['board_name'],
														'grade' => (string)$row['grade_name'],
														'current_qty' => (int)round((float)$row['qty_available'])
													));
												?>
												<a href="<?php echo base_url('products/stock_management/update?' . $stock_update_qs); ?>" class="btn btn-sm btn-primary">
													<i class="isax isax-edit me-1"></i>Adjust Stock
												</a>
												<?php
													$stock_history_qs = http_build_query(array(
														'item_type' => (string)$row['item_type'],
														'item_ref_id' => (int)$row['item_ref_id'],
														'variation_key' => (string)$row['variation_key'],
														'school_id' => isset($row['school_id']) ? (int)$row['school_id'] : 0,
														'branch_id' => isset($row['branch_id']) ? (int)$row['branch_id'] : 0
													));
												?>
												<a href="<?php echo base_url('products/stock_management/history?' . $stock_history_qs); ?>" class="btn btn-sm btn-outline-secondary">
													<i class="isax isax-clock me-1"></i>History
												</a>
											</div>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr>
									<td colspan="<?php echo (int)$stock_colspan; ?>" class="text-center text-muted py-3">No product rows found for stock management.</td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>

	<?php if (!empty($total_pages) && $total_pages > 1): ?>
	<div class="d-flex justify-content-end mt-2 mb-1">
		<nav>
			<ul class="pagination pagination-sm mb-0">
				<?php
				$base_params = array(
					'q' => $search_q,
					'product_type' => $filter_product_type,
					'school_id' => $filter_school_id,
					'board_id' => $filter_board_id,
					'low_stock' => $low_stock_threshold,
					'stock_filter' => $stock_filter
				);
				?>
				<?php if ($current_page > 1): ?>
					<li class="page-item">
						<a class="page-link" href="<?php echo base_url('products/stock_management?' . http_build_query(array_merge($base_params, array('page' => $current_page - 1)))); ?>">Prev</a>
					</li>
				<?php endif; ?>
				<?php
					$start_page = max(1, (int)$current_page - 2);
					$end_page = min((int)$total_pages, (int)$current_page + 2);
					if ($start_page > 1):
				?>
					<li class="page-item">
						<a class="page-link" href="<?php echo base_url('products/stock_management?' . http_build_query(array_merge($base_params, array('page' => 1)))); ?>">1</a>
					</li>
					<?php if ($start_page > 2): ?>
						<li class="page-item disabled"><span class="page-link">...</span></li>
					<?php endif; ?>
				<?php endif; ?>

				<?php for ($p = $start_page; $p <= $end_page; $p++): ?>
					<li class="page-item <?php echo ($p === (int)$current_page) ? 'active' : ''; ?>">
						<a class="page-link" href="<?php echo base_url('products/stock_management?' . http_build_query(array_merge($base_params, array('page' => $p)))); ?>"><?php echo $p; ?></a>
					</li>
				<?php endfor; ?>

				<?php if ($end_page < (int)$total_pages): ?>
					<?php if ($end_page < (int)$total_pages - 1): ?>
						<li class="page-item disabled"><span class="page-link">...</span></li>
					<?php endif; ?>
					<li class="page-item">
						<a class="page-link" href="<?php echo base_url('products/stock_management?' . http_build_query(array_merge($base_params, array('page' => $total_pages)))); ?>"><?php echo (int)$total_pages; ?></a>
					</li>
				<?php endif; ?>
				<?php if ($current_page < $total_pages): ?>
					<li class="page-item">
						<a class="page-link" href="<?php echo base_url('products/stock_management?' . http_build_query(array_merge($base_params, array('page' => $current_page + 1)))); ?>">Next</a>
					</li>
				<?php endif; ?>
			</ul>
		</nav>
	</div>
	<?php endif; ?>

<?php endif; ?>
</div>
<?php if (!empty($show_bookset_predictions)): ?>
<!-- Bookset Predictions Modal -->
<style>
#booksetPredictModal .modal-dialog { max-width: 1080px; }
#booksetPredictModal .modal-header { padding: 0.45rem 0.75rem; }
#booksetPredictModal .modal-title { font-size: 0.95rem; }
#booksetPredictModal .modal-body { padding: 0.55rem 0.75rem; }
#booksetPredictModal .modal-footer { padding: 0.35rem 0.75rem; }
#booksetPredictModal .bp-filters {
	display: flex;
	flex-wrap: wrap;
	align-items: flex-end;
	gap: 0.35rem 0.45rem;
	margin-bottom: 0.45rem;
}
#booksetPredictModal .bp-field { flex: 1 1 120px; min-width: 110px; max-width: 180px; }
#booksetPredictModal .bp-field label {
	display: block;
	font-size: 0.68rem;
	font-weight: 600;
	margin-bottom: 0.05rem;
	line-height: 1.1;
	color: #5b6472;
}
#booksetPredictModal .bp-field .form-select {
	height: 28px;
	min-height: 28px;
	padding: 0.1rem 0.4rem;
	font-size: 0.76rem;
}
#booksetPredictModal .bp-actions { flex: 0 0 auto; padding-bottom: 1px; }
#booksetPredictModal .bp-actions .btn { height: 28px; padding: 0 0.65rem; font-size: 0.76rem; }
#booksetPredictModal #booksetPredictStatus {
	font-size: 0.72rem;
	margin-bottom: 0.35rem;
	line-height: 1.25;
}
#booksetPredictModal .table { font-size: 0.76rem; }
#booksetPredictModal .table th,
#booksetPredictModal .table td {
	padding: 0.28rem 0.4rem;
	vertical-align: top;
}
#booksetPredictModal .table th { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.02em; white-space: nowrap; }
#booksetPredictModal .badge { font-size: 0.7rem; font-weight: 600; }
#booksetPredictModal .bp-merged-cell {
	min-width: 300px;
	max-width: 460px;
	white-space: normal;
	vertical-align: top !important;
	padding: 0.2rem !important;
}
#booksetPredictModal .bp-inner-table {
	width: 100%;
	margin: 0;
	border-collapse: collapse;
	background: #fff;
}
#booksetPredictModal .bp-inner-table th,
#booksetPredictModal .bp-inner-table td {
	border: 1px solid #d7e0ea !important;
	padding: 0.28rem 0.4rem !important;
	vertical-align: top;
	font-size: 0.72rem;
	line-height: 1.3;
	white-space: normal;
	text-transform: none;
	letter-spacing: normal;
	background: #fff !important;
	color: #1e293b !important;
}
#booksetPredictModal .bp-inner-table thead th {
	background: #eef2f7 !important;
	color: #475569 !important;
	font-size: 0.65rem !important;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.03em;
}
#booksetPredictModal .bp-inner-table .bp-pkg-name {
	width: 38%;
	font-weight: 700;
	color: #0f172a;
}
#booksetPredictModal .bp-inner-table .bp-item-list {
	margin: 0;
	padding-left: 1rem;
}
#booksetPredictModal .bp-inner-table .bp-item-list li {
	margin: 0 0 0.1rem;
}
#booksetPredictModal .bp-inner-table .bp-empty {
	color: #94a3b8;
	font-style: italic;
}
</style>
<div class="modal fade" id="booksetPredictModal" tabindex="-1" aria-labelledby="booksetPredictModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title mb-0 font-weight-bold" id="booksetPredictModalLabel">Bookset Predictions</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="bp-filters">
					<div class="bp-field">
						<label for="booksetPredictWarehouse">Warehouse *</label>
						<select id="booksetPredictWarehouse" class="form-select form-select-sm">
							<option value="0">Select Warehouse</option>
							<?php foreach ((!empty($prediction_warehouses) ? $prediction_warehouses : array()) as $pw): ?>
								<option value="<?php echo (int)$pw['id']; ?>"><?php echo htmlspecialchars((string)$pw['name']); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="bp-field">
						<label for="booksetPredictSchool">School *</label>
						<select id="booksetPredictSchool" class="form-select form-select-sm">
							<option value="0">Select School</option>
							<?php foreach ((!empty($schools) ? $schools : array()) as $s): ?>
								<option value="<?php echo (int)$s['id']; ?>"><?php echo htmlspecialchars((string)$s['school_name']); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="bp-field">
						<label for="booksetPredictBoard">Board</label>
						<select id="booksetPredictBoard" class="form-select form-select-sm">
							<option value="0">All Boards</option>
							<?php foreach ((!empty($boards) ? $boards : array()) as $b): ?>
								<option value="<?php echo (int)$b['id']; ?>"><?php echo htmlspecialchars((string)$b['board_name']); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="bp-field">
						<label for="booksetPredictGrade">Grade</label>
						<select id="booksetPredictGrade" class="form-select form-select-sm">
							<option value="0">All Grades</option>
							<?php foreach ((!empty($prediction_grades) ? $prediction_grades : array()) as $g): ?>
								<option value="<?php echo (int)$g['id']; ?>"><?php echo htmlspecialchars((string)$g['name']); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="bp-actions">
						<button type="button" class="btn btn-sm btn-primary" id="booksetPredictRefreshBtn">Predict</button>
					</div>
				</div>
				<div id="booksetPredictStatus" class="text-muted">Select Warehouse and School, then click Predict.</div>
				<div class="table-responsive">
					<table class="table table-sm table-bordered mb-0" id="booksetPredictTable">
						<thead>
							<tr>
								<th>Bookset</th>
								<th>School</th>
								<th>Board</th>
								<th>Grade</th>
								<th>Packages / Items</th>
								<th class="text-center">Instock</th>
							</tr>
						</thead>
						<tbody id="booksetPredictBody">
							<tr>
								<td colspan="6" class="text-center text-muted py-2">Select Warehouse and School to view predictions.</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary btn-sm py-0 px-2" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
<?php endif; ?>

<!-- Out of Stock Message Modal -->
<div class="modal fade" id="outOfStockMsgModal" tabindex="-1" aria-labelledby="outOfStockMsgModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title font-weight-bold" id="outOfStockMsgModalLabel">Configure Out of Stock Message</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="outOfStockMsgForm">
					<div class="mb-3">
						<label for="out_of_stock_msg" class="form-label font-weight-semibold">Message for Out of Stock Items</label>
						<textarea class="form-control" id="out_of_stock_msg" name="out_of_stock_msg" rows="4" maxlength="350" placeholder="Enter message to display when item is out of stock..."></textarea>
						<div class="d-flex justify-content-between mt-1">
							<small class="text-muted">Max 350 characters.</small>
							<small class="text-primary font-weight-bold" id="charCounter">350 characters remaining</small>
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" id="saveOutOfStockMsgBtn">Save Message</button>
			</div>
		</div>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var outOfStockMsgModalEl = document.getElementById('outOfStockMsgModal');
	var outOfStockMsgModal = outOfStockMsgModalEl ? new bootstrap.Modal(outOfStockMsgModalEl) : null;
	var outOfStockTextarea = document.getElementById('out_of_stock_msg');
	var outOfStockCharCounter = document.getElementById('charCounter');

	function initCKEditorInstance() {
		if (typeof CKEDITOR !== 'undefined' && outOfStockTextarea) {
			if (CKEDITOR.instances['out_of_stock_msg']) {
				CKEDITOR.instances['out_of_stock_msg'].destroy();
			}
			CKEDITOR.replace('out_of_stock_msg', {
				toolbar: [
					{ name: 'basicstyles', items: [ 'Bold', 'Italic', 'Underline', 'Strike' ] },
					{ name: 'paragraph', items: [ 'NumberedList', 'BulletedList' ] },
					{ name: 'styles', items: [ 'Format', 'Font', 'FontSize' ] },
					{ name: 'colors', items: [ 'TextColor', 'BGColor' ] },
					{ name: 'tools', items: [ 'Maximize' ] }
				],
				height: 150
			});

			CKEDITOR.instances['out_of_stock_msg'].on('change', function() {
				var text = CKEDITOR.instances['out_of_stock_msg'].getData();
				var tempDiv = document.createElement("div");
				tempDiv.innerHTML = text;
				var plainText = tempDiv.textContent || tempDiv.innerText || "";
				var remaining = 350 - plainText.length;
				if (outOfStockCharCounter) {
					outOfStockCharCounter.textContent = Math.max(0, remaining) + ' characters remaining';
				}
			});
		}
	}

	// Load CKEditor dynamically if not present
	if (typeof CKEDITOR === 'undefined') {
		var ckScript = document.createElement('script');
		ckScript.src = '<?php echo base_url("assets/ckeditor/ckeditor.js"); ?>';
		ckScript.onload = function() {
			initCKEditorInstance();
		};
		document.head.appendChild(ckScript);
	} else {
		initCKEditorInstance();
	}

	// Avoid Bootstrap 5 modal focus conflicts with CKEditor
	document.addEventListener('focusin', function(e) {
		if (e.target.closest(".cke_dialog") || e.target.closest(".cke")) {
			e.stopImmediatePropagation();
		}
	});

	if (outOfStockTextarea && outOfStockCharCounter) {
		outOfStockTextarea.addEventListener('input', function() {
			var remaining = 350 - outOfStockTextarea.value.length;
			outOfStockCharCounter.textContent = remaining + ' characters remaining';
		});
	}

	var openMsgBtn = document.getElementById('openOutOfStockMsgBtn');
	if (openMsgBtn) {
		openMsgBtn.addEventListener('click', function() {
			if (!outOfStockMsgModal) return;
			
			fetch('<?php echo base_url('products/stock_management/get_out_of_stock_msg'); ?>')
				.then(function(r) { return r.json(); })
				.then(function(data) {
					if (data.success) {
						var val = data.out_of_stock_msg || '';
						outOfStockTextarea.value = val;
						if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['out_of_stock_msg']) {
							CKEDITOR.instances['out_of_stock_msg'].setData(val);
						}
						outOfStockTextarea.dispatchEvent(new Event('input'));
					} else {
						alert('Failed to load message: ' + (data.message || 'Unknown error'));
					}
					outOfStockMsgModal.show();
				})
				.catch(function(e) {
					console.error('Error fetching message:', e);
					alert('Failed to fetch message.');
					outOfStockMsgModal.show();
				});
		});
	}

	var saveMsgBtn = document.getElementById('saveOutOfStockMsgBtn');
	if (saveMsgBtn) {
		saveMsgBtn.addEventListener('click', function() {
			if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['out_of_stock_msg']) {
				CKEDITOR.instances['out_of_stock_msg'].updateElement();
			}
			var originalText = saveMsgBtn.innerHTML;
			saveMsgBtn.disabled = true;
			saveMsgBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Saving...';

			var formData = new FormData();
			formData.append('out_of_stock_msg', outOfStockTextarea.value);

			fetch('<?php echo base_url('products/stock_management/update_out_of_stock_msg'); ?>', {
				method: 'POST',
				body: formData
			})
				.then(function(r) { return r.json(); })
				.then(function(data) {
					if (data.success) {
						alert('Out of stock message updated successfully!');
						outOfStockMsgModal.hide();
					} else {
						alert('Failed to update message: ' + (data.message || 'Unknown error'));
					}
				})
				.catch(function(e) {
					console.error('Error saving message:', e);
					alert('Failed to save message.');
				})
				.finally(function() {
					saveMsgBtn.disabled = false;
					saveMsgBtn.innerHTML = originalText;
				});
		});
	}

	// Bookset Predictions
	var predictModalEl = document.getElementById('booksetPredictModal');
	var predictModal = predictModalEl ? new bootstrap.Modal(predictModalEl) : null;
	var predictOpenBtn = document.getElementById('openBooksetPredictBtn');
	var predictWarehouse = document.getElementById('booksetPredictWarehouse');
	var predictSchool = document.getElementById('booksetPredictSchool');
	var predictBoard = document.getElementById('booksetPredictBoard');
	var predictGrade = document.getElementById('booksetPredictGrade');
	var predictRefreshBtn = document.getElementById('booksetPredictRefreshBtn');
	var predictStatus = document.getElementById('booksetPredictStatus');
	var predictBody = document.getElementById('booksetPredictBody');
	var predictUrl = '<?php echo base_url('products/stock_management/bookset_predictions'); ?>';

	function escapeHtml(str) {
		var d = document.createElement('div');
		d.appendChild(document.createTextNode(str == null ? '' : String(str)));
		return d.innerHTML;
	}

	function instockBadge(n) {
		var cls = 'badge bg-danger';
		if (n > 10) cls = 'badge bg-success';
		else if (n > 0) cls = 'badge bg-warning text-dark';
		return '<span class="' + cls + '">' + n + '</span>';
	}

	function clearPredictTable(msg) {
		if (predictBody) {
			predictBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-2">' + escapeHtml(msg || 'Select Warehouse and School to view predictions.') + '</td></tr>';
		}
	}

	function packagesForRow(r) {
		if (Array.isArray(r.packages_detail) && r.packages_detail.length) {
			return r.packages_detail;
		}
		var pkgs = Array.isArray(r.package_names) ? r.package_names : [];
		var items = Array.isArray(r.item_names) ? r.item_names : [];
		if (!pkgs.length) {
			return [{ package_name: '-', items: items }];
		}
		return pkgs.map(function(name, idx) {
			return { package_name: name, items: idx === 0 ? items : [] };
		});
	}

	function formatPkgItemsBoxes(r) {
		var pkgs = packagesForRow(r);
		if (!pkgs.length) {
			return '<span class="text-muted">-</span>';
		}
		var rows = pkgs.map(function(pkg) {
			var items = Array.isArray(pkg.items) ? pkg.items : [];
			var itemsHtml = items.length
				? '<ul class="bp-item-list">' + items.map(function(name) {
					return '<li>' + escapeHtml(name) + '</li>';
				}).join('') + '</ul>'
				: '<span class="bp-empty">No items</span>';
			return '<tr>'
				+ '<td class="bp-pkg-name">' + escapeHtml(pkg.package_name || '-') + '</td>'
				+ '<td>' + itemsHtml + '</td>'
				+ '</tr>';
		}).join('');
		return '<table class="bp-inner-table">'
			+ '<thead><tr><th>Pkg</th><th>Items</th></tr></thead>'
			+ '<tbody>' + rows + '</tbody>'
			+ '</table>';
	}

	function renderPredictions(rows, warehouseName) {
		if (!predictBody) return;
		if (!rows || !rows.length) {
			clearPredictTable('No matching Bookset-with-Product sets.');
			if (predictStatus) {
				predictStatus.textContent = 'No results for ' + (warehouseName || 'selected filters') + '.';
			}
			return;
		}
		var html = '';
		rows.forEach(function(r) {
			var stock = parseInt(r.instock != null ? r.instock : r.can_make, 10) || 0;
			html += '<tr>'
				+ '<td>' + escapeHtml(r.bookset_name) + '</td>'
				+ '<td>' + escapeHtml(r.school_name) + '</td>'
				+ '<td>' + escapeHtml(r.board_name) + '</td>'
				+ '<td>' + escapeHtml(r.grade_name) + '</td>'
				+ '<td class="bp-merged-cell">' + formatPkgItemsBoxes(r) + '</td>'
				+ '<td class="text-center">' + instockBadge(stock) + '</td>'
				+ '</tr>';
		});
		predictBody.innerHTML = html;
		if (predictStatus) {
			predictStatus.textContent = rows.length + ' bookset(s) · ' + (warehouseName || 'Warehouse')
				+ ' · Instock = complete sets from stock.';
		}
	}

	function hasRequiredPredictFilters() {
		var wid = predictWarehouse ? (parseInt(predictWarehouse.value, 10) || 0) : 0;
		var sid = predictSchool ? (parseInt(predictSchool.value, 10) || 0) : 0;
		return wid > 0 && sid > 0;
	}

	function loadBooksetPredictions() {
		if (!predictRefreshBtn) return;
		if (!hasRequiredPredictFilters()) {
			if (predictStatus) predictStatus.textContent = 'Select Warehouse and School, then click Predict.';
			clearPredictTable('Select Warehouse and School to view predictions.');
			return;
		}
		var wid = predictWarehouse ? (parseInt(predictWarehouse.value, 10) || 0) : 0;
		var sid = predictSchool ? (parseInt(predictSchool.value, 10) || 0) : 0;
		var bid = predictBoard ? (parseInt(predictBoard.value, 10) || 0) : 0;
		var gid = predictGrade ? (parseInt(predictGrade.value, 10) || 0) : 0;

		var original = predictRefreshBtn.innerHTML;
		predictRefreshBtn.disabled = true;
		predictRefreshBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
		if (predictStatus) predictStatus.textContent = 'Calculating…';

		var qs = 'warehouse_id=' + encodeURIComponent(wid)
			+ '&school_id=' + encodeURIComponent(sid)
			+ '&board_id=' + encodeURIComponent(bid)
			+ '&grade_id=' + encodeURIComponent(gid);

		fetch(predictUrl + '?' + qs)
			.then(function(r) { return r.json(); })
			.then(function(data) {
				if (!data || data.status !== 'success') {
					if (predictStatus) predictStatus.textContent = (data && data.message) ? data.message : 'Failed to load predictions.';
					clearPredictTable((data && data.message) ? data.message : 'Failed to load.');
					return;
				}
				renderPredictions(data.predictions || [], data.warehouse_name || '');
			})
			.catch(function(e) {
				console.error('Bookset predictions error:', e);
				if (predictStatus) predictStatus.textContent = 'Failed to fetch predictions.';
				clearPredictTable('Request failed.');
			})
			.finally(function() {
				predictRefreshBtn.disabled = false;
				predictRefreshBtn.innerHTML = original;
			});
	}

	if (predictOpenBtn && predictModal) {
		predictOpenBtn.addEventListener('click', function() {
			predictModal.show();
			if (predictStatus) predictStatus.textContent = 'Select Warehouse and School, then click Predict.';
			clearPredictTable('Select Warehouse and School to view predictions.');
		});
	}
	if (predictRefreshBtn) {
		predictRefreshBtn.addEventListener('click', loadBooksetPredictions);
	}
	[predictWarehouse, predictSchool, predictBoard, predictGrade].forEach(function(el) {
		if (!el) return;
		el.addEventListener('change', function() {
			if (!hasRequiredPredictFilters()) {
				if (predictStatus) predictStatus.textContent = 'Select Warehouse and School, then click Predict.';
				clearPredictTable('Select Warehouse and School to view predictions.');
				return;
			}
			loadBooksetPredictions();
		});
	});
});
</script>
