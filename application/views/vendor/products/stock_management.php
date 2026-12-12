<?php
	$page_warehouse_id = isset($filter_warehouse_id) ? (int)$filter_warehouse_id : 0;
	$wh_qs = $page_warehouse_id > 0 ? ('?warehouse_id=' . $page_warehouse_id) : '';
	$has_uniform_feature = !empty($has_uniform_feature);
	$show_book_stock_filters = !empty($show_book_stock_filters);
	$show_stationery_stock_filters = !empty($show_stationery_stock_filters);
	$show_uniform_stock_filters = !empty($show_uniform_stock_filters);
	$show_shoe_stock_filters = !empty($show_shoe_stock_filters);
	$has_textbook_feature = !empty($has_textbook_feature);
	$has_notebook_feature = !empty($has_notebook_feature);
	$filter_product_type = isset($filter_product_type) ? (string)$filter_product_type : '';
	$filter_warehouse_id = isset($filter_warehouse_id) ? (int)$filter_warehouse_id : 0;
	$warehouses = isset($warehouses) && is_array($warehouses) ? $warehouses : array();
	$stock_colspan = $has_uniform_feature ? 9 : 6;
	$sr_start = ((isset($current_page) ? (int)$current_page : 1) - 1) * (isset($per_page) ? (int)$per_page : 20);
	$total_rows_n = isset($total_rows) ? (int)$total_rows : 0;
	$export_params = array_filter(array(
		'q' => isset($search_q) ? $search_q : '',
		'product_type' => $filter_product_type,
		'school_id' => isset($filter_school_id) ? (int)$filter_school_id : 0,
		'board_id' => isset($filter_board_id) ? (int)$filter_board_id : 0,
		'warehouse_id' => $filter_warehouse_id,
		'stock_filter' => isset($stock_filter) ? $stock_filter : 'ALL',
		'low_stock' => isset($low_stock_threshold) ? (int)$low_stock_threshold : 5
	), function ($v) {
		return $v !== '' && $v !== null && $v !== 0 && $v !== 'ALL';
	});
	// Keep stock_filter even when ALL so export can mirror list if needed
	$export_params['stock_filter'] = isset($stock_filter) ? $stock_filter : 'ALL';
	$export_url = base_url('products/stock_management/export?' . http_build_query($export_params));

	ob_start();
?>
	<button type="button" class="btn btn-outline-info btn-sm" id="openOutOfStockMsgBtn"><i class="isax isax-message-text me-1"></i>Out of Stock Msg</button>
	<a href="<?php echo base_url('products/stock_management/ledger'); ?>" class="btn btn-outline-secondary btn-sm"><i class="isax isax-document-text me-1"></i>Stock Ledger</a>
	<a href="<?php echo base_url('products/stock_management/update' . $wh_qs); ?>" class="btn btn-primary btn-sm"><i class="isax isax-edit me-1"></i>Manual Stock Adjust</a>
	<a href="<?php echo base_url('products/stock_management/import' . $wh_qs); ?>" class="btn btn-outline-primary btn-sm"><i class="isax isax-import me-1"></i>Stock Import</a>
<?php
	$stock_actions = ob_get_clean();
	$this->load->view('vendor/layouts/partials/page_topbar', array(
		'title' => 'Stock Management',
		'subtitle' => 'Home · Products · Stock Management',
		'back_url' => base_url('dashboard'),
		'actions_html' => $stock_actions
	));
?>
<style>
.stock-page .stock-product-meta {
	display: block;
	font-size: 0.72rem;
	color: #64748b;
	line-height: 1.3;
	margin-top: 0.15rem;
	white-space: normal;
}
.stock-page .stock-thumb {
	width: 44px;
	height: 44px;
	object-fit: contain;
	border-radius: 4px;
	border: 1px solid #e2e8f0;
	background: #fff;
	display: block;
	padding: 5px;
	box-sizing: border-box;
}
.stock-page .stock-thumb.is-logo-fallback {
	filter: grayscale(1) contrast(0.95);
	opacity: 0.72;
}
.stock-page .stock-oos-badge {
	display: inline-block;
	font-size: 0.7rem;
	font-weight: 650;
	padding: 0.2rem 0.45rem;
	border-radius: 4px;
	background: #fee2e2;
	color: #b91c1c;
	white-space: nowrap;
}
.stock-page .stock-low-badge {
	display: inline-block;
	font-size: 0.65rem;
	font-weight: 650;
	padding: 0.15rem 0.35rem;
	border-radius: 4px;
	background: #fef3c7;
	color: #92400e;
	margin-left: 0.25rem;
}
.stock-page .erp-filter-field.is-wh { flex: 1.1 1 0; min-width: 150px; }
.stock-page .erp-filter-field.is-type { flex: 0.9 1 0; min-width: 130px; }
.stock-page .erp-filter-field.is-stock { flex: 0.85 1 0; min-width: 120px; }
.stock-page .erp-filter-field.is-board { flex: 0.8 1 0; min-width: 110px; }
.stock-page .stock-row-actions {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: 0.35rem;
	flex-wrap: nowrap;
}
.stock-page .stock-row-actions .stock-icon-btn {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 30px;
	height: 30px;
	border-radius: 6px;
	border: 1px solid #e2e8f0;
	background: #fff;
	color: #334155;
	text-decoration: none;
	line-height: 1;
	transition: background .12s, border-color .12s, color .12s;
}
.stock-page .stock-row-actions .stock-icon-btn i {
	font-size: 0.95rem;
}
.stock-page .stock-row-actions .stock-icon-btn.is-adjust:hover {
	background: var(--vendor-primary, #116B31);
	border-color: var(--vendor-primary, #116B31);
	color: #fff;
}
.stock-page .stock-row-actions .stock-icon-btn.is-history:hover {
	background: #334155;
	border-color: #334155;
	color: #fff;
}
</style>

<div class="stock-page">
<?php if (empty($tables_ready)): ?>
	<div class="alert alert-warning py-2 mb-3">
		Stock tables are not available yet. Enable <code>stock_management</code> and sync vendor features first.
	</div>
<?php else: ?>

<form method="get" action="<?php echo base_url('products/stock_management'); ?>" class="erp-filter-bar erp-filter-live is-flat" id="stockFilterForm" autocomplete="off">
	<input type="hidden" name="per_page" value="<?php echo isset($per_page) ? (int)$per_page : 20; ?>">
	<div class="erp-filter-row">
		<div class="erp-filter-field is-wh">
			<label class="erp-filter-label">Warehouse</label>
			<select name="warehouse_id" id="stockFilterWarehouse" class="form-select">
				<option value="0" <?php echo ($filter_warehouse_id <= 0) ? 'selected' : ''; ?>>All Warehouses</option>
				<?php foreach ($warehouses as $w): ?>
					<option value="<?php echo (int)$w['id']; ?>" <?php echo ($filter_warehouse_id === (int)$w['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$w['name']); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="erp-filter-field is-type">
			<label class="erp-filter-label">Type</label>
			<select name="product_type" id="stockFilterProductType" class="form-select">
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
		<div class="erp-filter-field is-stock">
			<label class="erp-filter-label">Stock</label>
			<select name="stock_filter" id="stockFilterStock" class="form-select">
				<option value="ALL" <?php echo ((string)$stock_filter === 'ALL') ? 'selected' : ''; ?>>All</option>
				<option value="IN" <?php echo ((string)$stock_filter === 'IN') ? 'selected' : ''; ?>>In Stock</option>
				<option value="OUT" <?php echo ((string)$stock_filter === 'OUT') ? 'selected' : ''; ?>>Out of Stock</option>
			</select>
		</div>
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="q" id="stockFilterSearch" class="form-control" value="<?php echo htmlspecialchars((string)$search_q); ?>" placeholder="Product, size, type, id" autocomplete="off">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">School</label>
			<select name="school_id" id="stockFilterSchool" class="form-select">
				<option value="">All Schools</option>
				<?php foreach ($schools as $s): ?>
					<option value="<?php echo (int)$s['id']; ?>" <?php echo ((int)$filter_school_id === (int)$s['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$s['school_name']); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="erp-filter-field is-board">
			<label class="erp-filter-label">Board</label>
			<select name="board_id" id="stockFilterBoard" class="form-select">
				<option value="">All</option>
				<?php foreach ($boards as $b): ?>
					<option value="<?php echo (int)$b['id']; ?>" <?php echo ((int)$filter_board_id === (int)$b['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$b['board_name']); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="erp-filter-actions">
			<a href="<?php echo base_url('products/stock_management'); ?>" class="erp-filter-reset" title="Reset filters">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
</form>

<div class="erp-table-card card mrg_bottom">
	<div class="erp-table-card-head">
		<div class="erp-table-card-title">
			<h6 class="mb-0">Stock List</h6>
			<div class="erp-table-meta">Items (<?php echo number_format($total_rows_n); ?>)</div>
		</div>
		<div class="erp-table-actions">
			<a href="<?php echo htmlspecialchars($export_url); ?>" class="erp-action-btn is-export" title="Export current list to CSV">
				<i class="fa fa-file-excel-o"></i>
				<span>Export</span>
			</a>
			<?php if (!empty($show_bookset_predictions)): ?>
				<button type="button" class="erp-action-btn is-primary" id="openBooksetPredictBtn" title="Bookset Predictions">
					<i class="isax isax-chart-2"></i>
					<span>Bookset Predictions</span>
				</button>
			<?php endif; ?>
		</div>
	</div>
	<div class="table-responsive">
		<table class="table table-bordered table-hover align-middle erp-table mb-0">
			<thead>
				<tr>
					<th style="width:52px;">Sr</th>
					<th style="width:56px;">Img</th>
					<th>Product</th>
					<?php if ($has_uniform_feature): ?>
						<th>Size</th>
						<th>Gender</th>
						<th>School</th>
					<?php endif; ?>
					<th>Total Qty</th>
					<th>Last Update</th>
					<th class="text-center" style="width:100px;">Action</th>
				</tr>
			</thead>
			<tbody>
				<?php if (!empty($stock_rows)): ?>
					<?php
						$placeholder_img = function_exists('vendor_product_fallback_image_url')
							? vendor_product_fallback_image_url()
							: base_url('assets/template/img/favicon.png');
						$vendor_logo_img = $placeholder_img;
					?>
					<?php foreach ($stock_rows as $i => $row): ?>
						<?php
							$qty_val = (float)$row['qty_available'];
							$is_out = ($qty_val <= 0);
							$is_low = (!$is_out && $qty_val <= (float)$low_stock_threshold);
							$img_url = $vendor_logo_img;
							$is_logo_fallback = TRUE;
							if (!empty($row['image_path'])) {
								$img_path = trim((string)$row['image_path']);
								$img_url = (strpos($img_path, 'http://') === 0 || strpos($img_path, 'https://') === 0)
									? $img_path
									: (rtrim(get_vendor_domain_url(), '/') . '/' . ltrim($img_path, '/'));
								$is_logo_fallback = FALSE;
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
								'current_qty' => (int)round((float)$row['qty_available']),
								'warehouse_id' => (int)$filter_warehouse_id
							));
							$stock_history_qs = http_build_query(array(
								'item_type' => (string)$row['item_type'],
								'item_ref_id' => (int)$row['item_ref_id'],
								'variation_key' => (string)$row['variation_key'],
								'school_id' => isset($row['school_id']) ? (int)$row['school_id'] : 0,
								'branch_id' => isset($row['branch_id']) ? (int)$row['branch_id'] : 0
							));
						?>
						<tr>
							<td><?php echo (int)($sr_start + $i + 1); ?></td>
							<td>
								<img
									src="<?php echo htmlspecialchars($img_url); ?>"
									alt="<?php echo htmlspecialchars((string)$row['product_name']); ?>"
									class="stock-thumb<?php echo !empty($is_logo_fallback) ? ' is-favicon-fallback' : ''; ?>"
									data-vendor-logo="<?php echo htmlspecialchars($vendor_logo_img); ?>"
									onerror="<?php echo vendor_product_img_fallback_onerror(); ?>">
							</td>
							<td>
								<?php echo htmlspecialchars((string)$row['product_name']); ?>
								<?php if (!empty($meta_parts)): ?>
									<span class="stock-product-meta"><?php echo htmlspecialchars(implode(' · ', $meta_parts)); ?></span>
								<?php endif; ?>
							</td>
							<?php if ($has_uniform_feature): ?>
								<td><?php echo htmlspecialchars((string)$row['variation_key']); ?></td>
								<td><?php echo htmlspecialchars((string)$row['gender']); ?></td>
								<td>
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
							<td class="text-center">
								<div class="stock-row-actions">
									<a href="<?php echo base_url('products/stock_management/update?' . $stock_update_qs); ?>" class="stock-icon-btn is-adjust" title="Manual Stock Adjust" aria-label="Manual Stock Adjust">
										<i class="fa fa-pencil"></i>
									</a>
									<a href="<?php echo base_url('products/stock_management/history?' . $stock_history_qs); ?>" class="stock-icon-btn is-history" title="History" aria-label="History">
										<i class="fa fa-history"></i>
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

	<?php
		$per_page_val = isset($per_page) ? (int)$per_page : 20;
		if ($per_page_val < 1) { $per_page_val = 20; }
		$allowed_per_page = array(10, 20, 25, 50, 100);
		$list_count = !empty($stock_rows) ? count($stock_rows) : 0;
		$showing_from = $list_count > 0 ? ((max(1, (int)$current_page) - 1) * $per_page_val) + 1 : 0;
		$showing_to = $list_count > 0 ? min($total_rows_n, $showing_from + $list_count - 1) : 0;
		$base_params = array(
			'q' => $search_q,
			'product_type' => $filter_product_type,
			'school_id' => $filter_school_id,
			'board_id' => $filter_board_id,
			'warehouse_id' => $filter_warehouse_id,
			'low_stock' => $low_stock_threshold,
			'stock_filter' => $stock_filter,
			'per_page' => $per_page_val
		);
		$pg_params_for_perpage = $base_params;
		unset($pg_params_for_perpage['per_page']);
		$pg_params_str = http_build_query(array_filter($pg_params_for_perpage, function ($v) {
			return $v !== '' && $v !== null;
		}));
	?>
	<div class="erp-pager pagination_item_block">
		<div class="d-flex align-items-center gap-2 flex-wrap">
			<span class="erp-pager-meta mb-0">
				<?php echo $list_count > 0 ? ('Showing ' . $showing_from . '–' . $showing_to . ' of ' . $total_rows_n) : '0 records'; ?>
			</span>
			<span class="erp-pager-rows">
				<span>Rows</span>
				<select class="form-select form-select-sm no-select2" id="stockPerPageSelect" style="width:auto;min-width:72px;" data-base="<?php echo htmlspecialchars(base_url('products/stock_management'), ENT_QUOTES); ?>" data-params="<?php echo htmlspecialchars($pg_params_str, ENT_QUOTES); ?>">
					<?php foreach ($allowed_per_page as $opt): ?>
						<option value="<?php echo (int)$opt; ?>" <?php echo ($per_page_val === (int)$opt) ? 'selected' : ''; ?>><?php echo (int)$opt; ?></option>
					<?php endforeach; ?>
				</select>
			</span>
		</div>
		<?php if (!empty($total_pages) && $total_pages > 1): ?>
		<nav>
			<ul class="pagination pagination-sm mb-0">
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
		<?php endif; ?>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var perPageSel = document.getElementById('stockPerPageSelect');
	if (!perPageSel) return;
	perPageSel.addEventListener('change', function() {
		var base = perPageSel.getAttribute('data-base') || '';
		var params = perPageSel.getAttribute('data-params') || '';
		var perPage = perPageSel.value;
		var sep = base.indexOf('?') >= 0 ? '&' : '?';
		var q = params ? (params + '&') : '';
		q += 'per_page=' + encodeURIComponent(perPage) + '&page=1';
		window.location.href = base + sep + q;
	});
});
</script>

<?php endif; ?>
</div>
<?php if (!empty($show_bookset_predictions)): ?>
<!-- Bookset Predictions Modal -->
<style>
#booksetPredictModal .modal-dialog { max-width: 1180px; width: calc(100% - 1.5rem); }
#booksetPredictModal .modal-content {
	border: 0;
	border-radius: 12px;
	overflow: hidden;
	box-shadow: 0 18px 48px rgba(15, 23, 42, 0.18);
}
#booksetPredictModal .modal-header {
	padding: 0.85rem 1.1rem;
	border-bottom: 1px solid #e8eef5;
	background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
}
#booksetPredictModal .modal-title {
	font-size: 1.05rem;
	font-weight: 700;
	color: #0f172a;
}
#booksetPredictModal .modal-title small {
	display: block;
	font-size: 0.72rem;
	font-weight: 500;
	color: #64748b;
	margin-top: 0.1rem;
}
#booksetPredictModal .modal-body { padding: 0.9rem 1.1rem 1rem; }
#booksetPredictModal .modal-footer {
	padding: 0.65rem 1.1rem;
	border-top: 1px solid #e8eef5;
	background: #fafbfc;
}
#booksetPredictModal .bp-filters {
	display: grid;
	grid-template-columns: minmax(160px, 1.1fr) minmax(220px, 1.6fr) minmax(120px, 0.9fr) minmax(120px, 0.9fr) auto;
	gap: 0.65rem 0.75rem;
	align-items: end;
	padding: 0.75rem;
	margin-bottom: 0.75rem;
	border: 1px solid #e2e8f0;
	border-radius: 10px;
	background: #f8fafc;
}
#booksetPredictModal .bp-field { min-width: 0; }
#booksetPredictModal .bp-field label {
	display: block;
	font-size: 0.72rem;
	font-weight: 700;
	margin-bottom: 0.28rem;
	line-height: 1.2;
	color: #475569;
	letter-spacing: 0.01em;
}
#booksetPredictModal .bp-field .form-select,
#booksetPredictModal .bp-field .select2-container .select2-selection--single,
#booksetPredictModal .bp-field .select2-container .select2-selection--multiple {
	min-height: 36px !important;
	padding: 0.35rem 0.65rem;
	font-size: 0.84rem;
	border-radius: 8px;
	border-color: #cbd5e1;
	background: #fff;
}
#booksetPredictModal .bp-field .select2-container .select2-selection--single {
	height: 36px !important;
}
#booksetPredictModal .bp-field .select2-container { width: 100% !important; }
#booksetPredictModal .bp-field .select2-container .select2-selection--single .select2-selection__rendered {
	line-height: 34px !important;
	padding-left: 0;
	padding-right: 1.5rem;
	font-size: 0.84rem;
	color: #0f172a;
}
#booksetPredictModal .bp-field .select2-container .select2-selection--single .select2-selection__arrow {
	height: 34px !important;
}
#booksetPredictModal .bp-field .select2-container .select2-selection--multiple {
	height: auto !important;
	padding: 2px 6px !important;
}
#booksetPredictModal .bp-field .select2-container .select2-selection--multiple .select2-selection__choice {
	background: #eef2ff;
	border: 1px solid #c7d2fe;
	color: #3730a3;
	border-radius: 6px;
	font-size: 0.72rem;
	padding: 0.1rem 0.4rem;
	margin: 2px;
}
#booksetPredictModal .bp-field .select2-container .select2-selection--multiple .select2-selection__choice__remove {
	color: #6366f1;
	margin-right: 0.25rem;
}
/* Kill Select2 Bootstrap-5 bright blue hover/selected (#0d6efd) inside this modal */
#booksetPredictModal .select2-results__option--highlighted,
#booksetPredictModal .select2-results__option--highlighted[aria-selected],
#booksetPredictModal .select2-results__option--highlighted[aria-selected=true],
#booksetPredictModal .select2-container--bootstrap-5 .select2-results__option--highlighted {
	background-color: #eef2ff !important;
	color: #312e81 !important;
}
#booksetPredictModal .select2-results__option[aria-selected=true] {
	background-color: #e0e7ff !important;
	color: #312e81 !important;
}
#booksetPredictModal .bp-th-info {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: 0.3rem;
}
#booksetPredictModal .bp-th-info .bp-info-icon {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 15px;
	height: 15px;
	border-radius: 50%;
	border: 1px solid #94a3b8;
	color: #64748b;
	font-size: 0.62rem;
	font-weight: 700;
	font-style: normal;
	line-height: 1;
	cursor: help;
	background: #fff;
}
#booksetPredictModal .bp-pkg-sets {
	display: inline-flex;
	align-items: center;
	gap: 0.3rem;
	font-size: 0.68rem;
	font-weight: 700;
	color: #334155;
	white-space: nowrap;
}
#booksetPredictModal .bp-pkg-sets .badge {
	min-width: 1.5rem;
	font-size: 0.68rem;
	padding: 0.2em 0.45em;
}
#booksetPredictModal .bp-actions { padding-bottom: 0; }
#booksetPredictModal .bp-actions .btn {
	height: 36px;
	padding: 0 1rem;
	font-size: 0.84rem;
	font-weight: 600;
	border-radius: 8px;
	white-space: nowrap;
}
#booksetPredictModal #booksetPredictStatus {
	display: flex;
	align-items: center;
	gap: 0.45rem;
	font-size: 0.78rem;
	margin-bottom: 0.65rem;
	line-height: 1.35;
	padding: 0.45rem 0.7rem;
	border-radius: 8px;
	background: #eff6ff;
	border: 1px solid #dbeafe;
	color: #1e40af;
}
#booksetPredictModal #booksetPredictStatus.is-muted {
	background: #f8fafc;
	border-color: #e2e8f0;
	color: #64748b;
}
#booksetPredictModal #booksetPredictStatus.is-error {
	background: #fef2f2;
	border-color: #fecaca;
	color: #b91c1c;
}
#booksetPredictModal .bp-table-wrap {
	border: 1px solid #e2e8f0;
	border-radius: 10px;
	overflow: auto;
	max-height: min(58vh, 520px);
}
#booksetPredictModal .table { font-size: 0.82rem; margin-bottom: 0; }
#booksetPredictModal .table thead th {
	position: sticky;
	top: 0;
	z-index: 1;
	background: #f1f5f9 !important;
	color: #334155;
	font-size: 0.7rem;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.03em;
	white-space: nowrap;
	border-bottom-width: 1px;
	padding: 0.55rem 0.65rem;
}
#booksetPredictModal .table td {
	padding: 0.55rem 0.65rem;
	vertical-align: top;
	border-color: #e8eef5;
}
#booksetPredictModal .badge {
	font-size: 0.78rem;
	font-weight: 700;
	min-width: 2rem;
	padding: 0.35em 0.55em;
	border-radius: 999px;
}
#booksetPredictModal .bp-bookset-cell {
	min-width: 180px;
	max-width: 240px;
}
#booksetPredictModal .bp-bookset-name {
	display: block;
	font-weight: 700;
	color: #0f172a;
	line-height: 1.3;
	margin-bottom: 0.35rem;
}
#booksetPredictModal .bp-chip-row {
	display: flex;
	flex-wrap: wrap;
	gap: 0.25rem;
}
#booksetPredictModal .bp-chip {
	display: inline-flex;
	align-items: center;
	padding: 0.12rem 0.45rem;
	border-radius: 999px;
	font-size: 0.68rem;
	font-weight: 600;
	background: #f1f5f9;
	color: #475569;
	border: 1px solid #e2e8f0;
	max-width: 100%;
	overflow: hidden;
	text-overflow: ellipsis;
	white-space: nowrap;
}
#booksetPredictModal .bp-merged-cell {
	min-width: 420px;
	max-width: 640px;
	white-space: normal;
	vertical-align: top !important;
	padding: 0.4rem !important;
}
#booksetPredictModal .bp-pkg-block {
	border: 1px solid #e2e8f0;
	border-radius: 8px;
	overflow: hidden;
	background: #fff;
	margin-bottom: 0.45rem;
}
#booksetPredictModal .bp-pkg-block:last-child { margin-bottom: 0; }
#booksetPredictModal .bp-pkg-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.5rem;
	padding: 0.35rem 0.55rem;
	background: #f8fafc;
	border-bottom: 1px solid #e2e8f0;
	font-size: 0.76rem;
	font-weight: 700;
	color: #0f172a;
}
#booksetPredictModal .bp-pkg-count {
	font-size: 0.66rem;
	font-weight: 600;
	color: #64748b;
	white-space: nowrap;
}
#booksetPredictModal .bp-item-table {
	width: 100%;
	margin: 0;
	border-collapse: collapse;
}
#booksetPredictModal .bp-item-table th,
#booksetPredictModal .bp-item-table td {
	border: 0 !important;
	border-bottom: 1px solid #f1f5f9 !important;
	padding: 0.32rem 0.5rem !important;
	vertical-align: middle;
	font-size: 0.76rem;
	line-height: 1.3;
	white-space: normal;
	text-transform: none;
	letter-spacing: normal;
	background: #fff !important;
	color: #1e293b !important;
}
#booksetPredictModal .bp-item-table tr:last-child td { border-bottom: 0 !important; }
#booksetPredictModal .bp-item-table thead th {
	position: static;
	background: #fff !important;
	color: #94a3b8 !important;
	font-size: 0.62rem !important;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.04em;
	padding-top: 0.28rem !important;
	padding-bottom: 0.2rem !important;
}
#booksetPredictModal .bp-item-name {
	font-weight: 500;
	color: #0f172a;
}
#booksetPredictModal .bp-item-name .bp-opt {
	display: inline-block;
	margin-left: 0.3rem;
	font-size: 0.62rem;
	font-weight: 700;
	color: #0369a1;
	background: #e0f2fe;
	border-radius: 4px;
	padding: 0.05rem 0.3rem;
	vertical-align: middle;
}
#booksetPredictModal .bp-num {
	width: 58px;
	text-align: center;
	font-variant-numeric: tabular-nums;
	font-weight: 700;
	white-space: nowrap;
}
#booksetPredictModal .bp-stock-ok { color: #15803d; }
#booksetPredictModal .bp-stock-low { color: #b45309; }
#booksetPredictModal .bp-stock-out { color: #b91c1c; }
#booksetPredictModal .bp-empty {
	color: #94a3b8;
	font-style: italic;
	padding: 0.45rem 0.55rem;
	font-size: 0.76rem;
}
#booksetPredictModal .bp-instock-cell {
	text-align: center;
	vertical-align: middle !important;
	min-width: 88px;
}
#booksetPredictModal .bp-instock-wrap {
	display: inline-flex;
	flex-direction: column;
	align-items: center;
	gap: 0.2rem;
}
#booksetPredictModal .bp-instock-wrap .bp-instock-label {
	font-size: 0.62rem;
	font-weight: 600;
	color: #64748b;
	text-transform: uppercase;
	letter-spacing: 0.03em;
}
@media (max-width: 992px) {
	#booksetPredictModal .bp-filters {
		grid-template-columns: 1fr 1fr;
	}
	#booksetPredictModal .bp-actions { grid-column: 1 / -1; }
	#booksetPredictModal .bp-actions .btn { width: 100%; }
}
@media (max-width: 576px) {
	#booksetPredictModal .bp-filters {
		grid-template-columns: 1fr;
	}
}
</style>
<div class="modal fade" id="booksetPredictModal" tabindex="-1" aria-labelledby="booksetPredictModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<div>
					<h5 class="modal-title mb-0" id="booksetPredictModalLabel">
						Bookset Predictions
						<small>Predicted sets from selected warehouse stock (tentative)</small>
					</h5>
				</div>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="bp-filters">
					<div class="bp-field">
						<label for="booksetPredictWarehouse">Warehouse *</label>
						<select id="booksetPredictWarehouse" class="form-select form-select-sm no-select2 bp-select" multiple data-placeholder="Select warehouse(s)">
							<?php foreach ((!empty($prediction_warehouses) ? $prediction_warehouses : array()) as $pw): ?>
								<option value="<?php echo (int)$pw['id']; ?>"><?php echo htmlspecialchars((string)$pw['name']); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="bp-field">
						<label for="booksetPredictSchool">School *</label>
						<select id="booksetPredictSchool" class="form-select form-select-sm no-select2 bp-select">
							<option value="0">Select School</option>
							<?php foreach ((!empty($schools) ? $schools : array()) as $s): ?>
								<option value="<?php echo (int)$s['id']; ?>"><?php echo htmlspecialchars((string)$s['school_name']); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="bp-field">
						<label for="booksetPredictBoard">Board</label>
						<select id="booksetPredictBoard" class="form-select form-select-sm no-select2 bp-select">
							<option value="0">All Boards</option>
							<?php foreach ((!empty($boards) ? $boards : array()) as $b): ?>
								<option value="<?php echo (int)$b['id']; ?>"><?php echo htmlspecialchars((string)$b['board_name']); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="bp-field">
						<label for="booksetPredictGrade">Grade</label>
						<select id="booksetPredictGrade" class="form-select form-select-sm no-select2 bp-select">
							<option value="0">All Grades</option>
							<?php foreach ((!empty($prediction_grades) ? $prediction_grades : array()) as $g): ?>
								<option value="<?php echo (int)$g['id']; ?>"><?php echo htmlspecialchars((string)$g['name']); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="bp-actions">
						<button type="button" class="btn btn-primary" id="booksetPredictRefreshBtn">
							<i class="isax isax-search-normal-1 me-1"></i>Predict
						</button>
					</div>
				</div>
				<div id="booksetPredictStatus" class="is-muted">Select Warehouse(s) and School, then click Predict.</div>
				<div class="bp-table-wrap table-responsive">
					<table class="table table-sm table-hover mb-0" id="booksetPredictTable">
						<thead>
							<tr>
								<th style="width:22%;">Bookset</th>
								<th>Packages / Items</th>
								<th class="text-center" style="width:120px;">
									<span class="bp-th-info">
										Predicted sets
										<i class="bp-info-icon" title="Tentative sets only — stock can vary with sales, transfers, and pending orders." aria-label="Info">i</i>
									</span>
								</th>
							</tr>
						</thead>
						<tbody id="booksetPredictBody">
							<tr>
								<td colspan="3" class="text-center text-muted py-4">Select Warehouse(s) and School to view predictions.</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Close</button>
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

	function setPredictStatus(msg, kind) {
		if (!predictStatus) return;
		predictStatus.textContent = msg || '';
		predictStatus.classList.remove('is-muted', 'is-error');
		if (kind === 'error') predictStatus.classList.add('is-error');
		else if (kind === 'muted') predictStatus.classList.add('is-muted');
	}

	function clearPredictTable(msg) {
		if (predictBody) {
			predictBody.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-4">' + escapeHtml(msg || 'Select Warehouse(s) and School to view predictions.') + '</td></tr>';
		}
	}

	function getSelectedWarehouseIds() {
		if (!predictWarehouse) return [];
		if (window.jQuery && jQuery(predictWarehouse).data('select2')) {
			var vals = jQuery(predictWarehouse).val();
			if (!vals) return [];
			if (!Array.isArray(vals)) vals = [vals];
			return vals.map(function(v) { return parseInt(v, 10) || 0; }).filter(function(v) { return v > 0; });
		}
		return Array.prototype.slice.call(predictWarehouse.selectedOptions || [])
			.map(function(o) { return parseInt(o.value, 10) || 0; })
			.filter(function(v) { return v > 0; });
	}

	function initBooksetPredictSelect2() {
		if (!window.jQuery || !jQuery.fn.select2 || !predictModalEl) return;
		jQuery(predictModalEl).find('select.bp-select').each(function () {
			var $el = jQuery(this);
			if ($el.data('select2')) {
				$el.select2('destroy');
			}
			var isMulti = !!$el.prop('multiple');
			$el.select2({
				theme: 'bootstrap-5',
				width: '100%',
				dropdownParent: jQuery(predictModalEl),
				minimumResultsForSearch: isMulti ? 0 : 8,
				placeholder: $el.data('placeholder') || (isMulti ? 'Select warehouse(s)' : 'Select'),
				closeOnSelect: !isMulti,
				allowClear: isMulti
			});
		});
	}

	function packagesForRow(r) {
		if (Array.isArray(r.packages_detail) && r.packages_detail.length) {
			return r.packages_detail;
		}
		var pkgs = Array.isArray(r.package_names) ? r.package_names : [];
		var items = Array.isArray(r.item_names) ? r.item_names : [];
		if (!pkgs.length) {
			return [{ package_name: '-', items: items.map(function(n) { return { name: n, required: 1, available: 0 }; }) }];
		}
		return pkgs.map(function(name, idx) {
			return {
				package_name: name,
				items: idx === 0 ? items.map(function(n) { return { name: n, required: 1, available: 0 }; }) : []
			};
		});
	}

	function stockClass(available, required) {
		var a = parseInt(available, 10) || 0;
		var need = parseInt(required, 10) || 1;
		if (a <= 0) return 'bp-stock-out';
		if (a < need) return 'bp-stock-out';
		if (a < need * 5) return 'bp-stock-low';
		return 'bp-stock-ok';
	}

	function normalizeItem(item) {
		if (item && typeof item === 'object') {
			return {
				name: item.name || '-',
				required: parseInt(item.required, 10) || 1,
				available: parseInt(item.available, 10) || 0,
				optional: !!item.optional
			};
		}
		return { name: String(item || '-'), required: 1, available: 0, optional: false };
	}

	function formatPkgItemsBoxes(r) {
		var pkgs = packagesForRow(r);
		if (!pkgs.length) {
			return '<span class="text-muted">-</span>';
		}
		return pkgs.map(function(pkg) {
			var items = Array.isArray(pkg.items) ? pkg.items.map(normalizeItem) : [];
			var pkgSets = parseInt(pkg.instock != null ? pkg.instock : pkg.can_make, 10);
			if (isNaN(pkgSets)) {
				// Fallback: limiting mandatory item possible
				pkgSets = null;
				items.forEach(function(it) {
					if (it.optional) return;
					var possible = it.required > 0 ? Math.floor((parseInt(it.available, 10) || 0) / it.required) : 0;
					if (pkgSets === null || possible < pkgSets) pkgSets = possible;
				});
				if (pkgSets === null) pkgSets = 0;
			}
			var body;
			if (!items.length) {
				body = '<div class="bp-empty">No items</div>';
			} else {
				body = '<table class="bp-item-table">'
					+ '<thead><tr>'
					+ '<th>Item</th>'
					+ '<th class="text-center">Need</th>'
					+ '<th class="text-center">Stock</th>'
					+ '</tr></thead><tbody>'
					+ items.map(function(it) {
						var sc = stockClass(it.available, it.required);
						return '<tr>'
							+ '<td class="bp-item-name">' + escapeHtml(it.name)
							+ (it.optional ? '<span class="bp-opt">Optional</span>' : '')
							+ '</td>'
							+ '<td class="bp-num">' + it.required + '</td>'
							+ '<td class="bp-num ' + sc + '">' + it.available + '</td>'
							+ '</tr>';
					}).join('')
					+ '</tbody></table>';
			}
			return '<div class="bp-pkg-block">'
				+ '<div class="bp-pkg-head">'
				+ '<span>' + escapeHtml(pkg.package_name || '-') + '</span>'
				+ '<span class="bp-pkg-sets" title="Predicted sets for this package">'
				+ instockBadge(pkgSets)
				+ '<span class="bp-pkg-count">' + items.length + ' item' + (items.length === 1 ? '' : 's') + '</span>'
				+ '</span>'
				+ '</div>'
				+ body
				+ '</div>';
		}).join('');
	}

	function renderPredictions(rows, warehouseName) {
		if (!predictBody) return;
		if (!rows || !rows.length) {
			clearPredictTable('No matching Bookset-with-Product sets.');
			setPredictStatus('No results for ' + (warehouseName || 'selected filters') + '.', 'muted');
			return;
		}
		var html = '';
		rows.forEach(function(r) {
			var stock = parseInt(r.instock != null ? r.instock : r.can_make, 10) || 0;
			html += '<tr>'
				+ '<td class="bp-bookset-cell">'
				+ '<span class="bp-bookset-name">' + escapeHtml(r.bookset_name) + '</span>'
				+ '<div class="bp-chip-row">'
				+ '<span class="bp-chip">' + escapeHtml(r.school_name || '-') + '</span>'
				+ '<span class="bp-chip">' + escapeHtml(r.board_name || '-') + '</span>'
				+ '<span class="bp-chip">' + escapeHtml(r.grade_name || '-') + '</span>'
				+ '</div>'
				+ '</td>'
				+ '<td class="bp-merged-cell">' + formatPkgItemsBoxes(r) + '</td>'
				+ '<td class="bp-instock-cell">'
				+ '<div class="bp-instock-wrap">'
				+ instockBadge(stock)
				+ '<span class="bp-instock-label">sets</span>'
				+ '</div>'
				+ '</td>'
				+ '</tr>';
		});
		predictBody.innerHTML = html;
		setPredictStatus(
			rows.length + ' bookset(s) · ' + (warehouseName || 'Warehouse')
				+ ' · Need = qty per set · Stock = warehouse qty · Predicted sets = limiting mandatory item (tentative).',
			null
		);
	}

	function hasRequiredPredictFilters() {
		var wids = getSelectedWarehouseIds();
		var sid = predictSchool ? (parseInt(predictSchool.value, 10) || 0) : 0;
		return wids.length > 0 && sid > 0;
	}

	function loadBooksetPredictions() {
		if (!predictRefreshBtn) return;
		if (!hasRequiredPredictFilters()) {
			setPredictStatus('Select Warehouse(s) and School, then click Predict.', 'muted');
			clearPredictTable('Select Warehouse(s) and School to view predictions.');
			return;
		}
		var wids = getSelectedWarehouseIds();
		var sid = predictSchool ? (parseInt(predictSchool.value, 10) || 0) : 0;
		var bid = predictBoard ? (parseInt(predictBoard.value, 10) || 0) : 0;
		var gid = predictGrade ? (parseInt(predictGrade.value, 10) || 0) : 0;

		var original = predictRefreshBtn.innerHTML;
		predictRefreshBtn.disabled = true;
		predictRefreshBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
		setPredictStatus('Calculating predicted sets from warehouse stock…', 'muted');

		var qs = wids.map(function(id) { return 'warehouse_ids[]=' + encodeURIComponent(id); }).join('&')
			+ '&school_id=' + encodeURIComponent(sid)
			+ '&board_id=' + encodeURIComponent(bid)
			+ '&grade_id=' + encodeURIComponent(gid);

		fetch(predictUrl + '?' + qs)
			.then(function(r) { return r.json(); })
			.then(function(data) {
				if (!data || data.status !== 'success') {
					setPredictStatus((data && data.message) ? data.message : 'Failed to load predictions.', 'error');
					clearPredictTable((data && data.message) ? data.message : 'Failed to load.');
					return;
				}
				renderPredictions(data.predictions || [], data.warehouse_name || '');
			})
			.catch(function(e) {
				console.error('Bookset predictions error:', e);
				setPredictStatus('Failed to fetch predictions.', 'error');
				clearPredictTable('Request failed.');
			})
			.finally(function() {
				predictRefreshBtn.disabled = false;
				predictRefreshBtn.innerHTML = original;
			});
	}

	if (predictOpenBtn && predictModal) {
		predictOpenBtn.addEventListener('click', function() {
			var pageWh = document.getElementById('stockFilterWarehouse');
			var pageSchool = document.getElementById('stockFilterSchool');
			var pageBoard = document.getElementById('stockFilterBoard');
			if (predictWarehouse && pageWh && pageWh.value) {
				var pageWid = parseInt(pageWh.value, 10) || 0;
				Array.prototype.forEach.call(predictWarehouse.options, function(opt) {
					opt.selected = pageWid > 0 && (parseInt(opt.value, 10) === pageWid);
				});
			}
			if (predictSchool && pageSchool && pageSchool.value) {
				predictSchool.value = pageSchool.value;
			}
			if (predictBoard && pageBoard && pageBoard.value) {
				predictBoard.value = pageBoard.value;
			}
			predictModal.show();
			setTimeout(function() {
				initBooksetPredictSelect2();
				if (hasRequiredPredictFilters()) {
					loadBooksetPredictions();
				} else {
					setPredictStatus('Select Warehouse(s) and School, then click Predict.', 'muted');
					clearPredictTable('Select Warehouse(s) and School to view predictions.');
				}
			}, 50);
		});
	}
	if (predictRefreshBtn) {
		predictRefreshBtn.addEventListener('click', loadBooksetPredictions);
	}
	[predictWarehouse, predictSchool, predictBoard, predictGrade].forEach(function(el) {
		if (!el) return;
		el.addEventListener('change', function() {
			if (!hasRequiredPredictFilters()) {
				setPredictStatus('Select Warehouse(s) and School, then click Predict.', 'muted');
				clearPredictTable('Select Warehouse(s) and School to view predictions.');
				return;
			}
			loadBooksetPredictions();
		});
	});
});
</script>
