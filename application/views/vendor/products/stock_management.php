<?php
	$page_warehouse_id = isset($filter_warehouse_id) ? (int)$filter_warehouse_id : 0;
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
	$stock_colspan = $has_uniform_feature ? 7 : 4;
	$sr_start = ((isset($current_page) ? (int)$current_page : 1) - 1) * (isset($per_page) ? (int)$per_page : 20);
	$total_rows_n = isset($total_rows) ? (int)$total_rows : 0;
	$filter_publisher_id = isset($filter_publisher_id) ? (int)$filter_publisher_id : 0;
	$filter_uniform_type_id = isset($filter_uniform_type_id) ? (int)$filter_uniform_type_id : 0;
	$filter_gender = isset($filter_gender) ? (string)$filter_gender : '';
	$filter_size = isset($filter_size) ? (string)$filter_size : '';
	$filter_house_id = isset($filter_house_id) ? (int)$filter_house_id : 0;
	$filter_uniform_tag = isset($filter_uniform_tag) ? (string)$filter_uniform_tag : '';
	$textbook_publishers = isset($textbook_publishers) && is_array($textbook_publishers) ? $textbook_publishers : array();
	$stock_uniform_types = isset($stock_uniform_types) && is_array($stock_uniform_types) ? $stock_uniform_types : array();
	$stock_sizes = isset($stock_sizes) && is_array($stock_sizes) ? $stock_sizes : array();
	$stock_houses = isset($stock_houses) && is_array($stock_houses) ? $stock_houses : array();
	$stock_genders = isset($stock_genders) && is_array($stock_genders) ? $stock_genders : array('male', 'female', 'unisex');
	$stock_uniform_tags = isset($stock_uniform_tags) && is_array($stock_uniform_tags) ? $stock_uniform_tags : array('regular', 'PT');
	$show_stock_bookset_tab = !empty($show_stock_bookset_tab);
	$show_stock_uniform_tab = !empty($show_stock_uniform_tab);
	$stock_scope = isset($stock_scope) ? (string)$stock_scope : 'bookset';
	if ($stock_scope !== 'uniform') {
		$stock_scope = 'bookset';
	}
	if ($stock_scope === 'bookset' && !$show_stock_bookset_tab && $show_stock_uniform_tab) {
		$stock_scope = 'uniform';
	}
	if ($stock_scope === 'uniform' && !$show_stock_uniform_tab && $show_stock_bookset_tab) {
		$stock_scope = 'bookset';
	}
	$is_uniform_scope = ($stock_scope === 'uniform');
	$has_uniform_feature = $is_uniform_scope;
	$scope_qs = 'scope=' . urlencode($stock_scope);
	$wh_qs = $page_warehouse_id > 0
		? ('?' . $scope_qs . '&warehouse_id=' . $page_warehouse_id)
		: ('?' . $scope_qs);
	$export_params = array_filter(array(
		'q' => isset($search_q) ? $search_q : '',
		'product_type' => $filter_product_type,
		'school_id' => isset($filter_school_id) ? (int)$filter_school_id : 0,
		'board_id' => isset($filter_board_id) ? (int)$filter_board_id : 0,
		'publisher_id' => $filter_publisher_id,
		'uniform_type_id' => $filter_uniform_type_id,
		'gender' => $filter_gender,
		'size' => $filter_size,
		'house_id' => $filter_house_id,
		'uniform_tag' => $filter_uniform_tag,
		'stock_filter' => isset($stock_filter) ? $stock_filter : 'ALL',
		'low_stock' => isset($low_stock_threshold) ? (int)$low_stock_threshold : 5,
		'scope' => $stock_scope
	), function ($v) {
		return $v !== '' && $v !== null && $v !== 0 && $v !== 'ALL';
	});
	// Keep stock_filter even when ALL so export can mirror list if needed
	$export_params['stock_filter'] = isset($stock_filter) ? $stock_filter : 'ALL';
	$export_params['scope'] = $stock_scope;
	$show_bookset_export = $show_stock_bookset_tab;
	$show_uniform_export = $show_stock_uniform_tab;
	$export_bookset_url = base_url('products/stock_management/export?' . http_build_query(array_merge($export_params, array('scope' => 'bookset'))));
	$export_uniform_url = base_url('products/stock_management/export?' . http_build_query(array_merge($export_params, array('scope' => 'uniform'))));

	ob_start();
?>
	<button type="button" class="btn btn-outline-info btn-sm" id="openOutOfStockMsgBtn"><i class="isax isax-message-text me-1"></i>Out of Stock Msg</button>
	<a href="<?php echo base_url('products/stock_management/ledger'); ?>" class="btn btn-outline-secondary btn-sm"><i class="isax isax-document-text me-1"></i>Stock Ledger</a>
	<a href="<?php echo base_url('products/stock_management/update' . $wh_qs); ?>" class="btn btn-primary btn-sm"><i class="isax isax-edit me-1"></i>Manual Stock Adjust</a>
	<a href="<?php echo base_url('products/stock_management/import' . $wh_qs); ?>" class="btn btn-outline-primary btn-sm"><i class="isax isax-import me-1"></i>Stock Import</a>
<?php
	$stock_actions = ob_get_clean();
	$staff_stock_scoped = !empty($staff_stock_scoped);
	$staff_warehouse_count = isset($staff_warehouse_count) ? (int)$staff_warehouse_count : count($warehouses);
	$stock_subtitle = $staff_stock_scoped
		? ('Home · Products · Stock Management · Your warehouse' . ($staff_warehouse_count === 1 ? '' : 's') . ' only')
		: 'Home · Products · Stock Management';
	$this->load->view('vendor/layouts/partials/page_topbar', array(
		'title' => 'Stock Management',
		'subtitle' => $stock_subtitle,
		'back_url' => base_url('dashboard'),
		'actions_html' => $stock_actions
	));
?>
<?php
	$stock_extra = 0;
	if ($filter_product_type !== '') $stock_extra++;
	if ($is_uniform_scope && !empty($filter_school_id)) $stock_extra++;
	if ($is_uniform_scope && !empty($filter_uniform_type_id)) $stock_extra++;
	if ($is_uniform_scope && $filter_gender !== '') $stock_extra++;
	if ($is_uniform_scope && $filter_size !== '') $stock_extra++;
	if ($is_uniform_scope && !empty($filter_house_id)) $stock_extra++;
	if ($is_uniform_scope && $filter_uniform_tag !== '') $stock_extra++;
	if (!empty($filter_board_id)) $stock_extra++;
	if (!$is_uniform_scope && !empty($filter_publisher_id)) $stock_extra++;
	if (isset($stock_filter) && (string)$stock_filter !== 'ALL') $stock_extra++;
	$show_stock_scope_tabs = ($show_stock_bookset_tab && $show_stock_uniform_tab);
?>
<?php if (!empty($tables_ready) && $show_stock_scope_tabs): ?>
<div class="erp-tabs" role="tablist">
	<?php if ($show_stock_bookset_tab): ?>
	<a class="erp-tab <?php echo !$is_uniform_scope ? 'active' : ''; ?>" href="<?php echo base_url('products/stock_management?scope=bookset'); ?>">
		<i class="isax isax-book"></i> Bookset
	</a>
	<?php endif; ?>
	<?php if ($show_stock_uniform_tab): ?>
	<a class="erp-tab <?php echo $is_uniform_scope ? 'active' : ''; ?>" href="<?php echo base_url('products/stock_management?scope=uniform'); ?>">
		<i class="isax isax-shopping-bag"></i> Uniform
	</a>
	<?php endif; ?>
</div>
<?php endif; ?>
<style>
.stock-page .erp-tabs { margin-bottom: 0.75rem; }
.stock-page .stock-list {
	width: 100%;
	min-width: 760px;
	table-layout: fixed;
	margin-bottom: 0;
}
.stock-page .stock-list col.st-col-wh { width: 150px; }
.stock-page .stock-list col.st-col-school { width: 18%; }
.stock-page .stock-list col.st-col-variant { width: 160px; }
.stock-page .stock-list col.st-col-stock { width: 180px; }
.stock-page .stock-list col.st-col-actions { width: 88px; }
.page-wrapper .content .erp-table-card table.stock-list > tbody > tr.stock-row {
	cursor: pointer;
}
.page-wrapper .content .erp-table-card table.stock-list > tbody > tr.stock-row > td {
	background-color: #fff;
	vertical-align: middle;
}
.page-wrapper .content .erp-table-card table.stock-list > tbody > tr.stock-row.is-alt > td {
	background-color: #EEF2F6;
}
.page-wrapper .content .erp-table-card table.stock-list > tbody > tr.stock-row:hover > td,
.page-wrapper .content .erp-table-card table.stock-list > tbody.is-open > tr.stock-row > td {
	background-color: #E8F5EE;
}
.page-wrapper .content .erp-table-card table.stock-list > tbody > tr.stock-detail > td,
.page-wrapper .content .erp-table-card table.stock-list > tbody > tr.stock-detail:hover > td {
	padding: 0 !important;
	border: 0 !important;
	background: transparent !important;
	line-height: 0;
}
.page-wrapper .content .erp-table-card table.stock-list > tbody.is-open > tr.stock-detail > td,
.page-wrapper .content .erp-table-card table.stock-list > tbody.is-open > tr.stock-detail:hover > td {
	border-bottom: 1px solid #E6E8EC !important;
	background: #f8fafc !important;
	line-height: normal;
}
.stock-page .stock-card-product {
	display: flex;
	align-items: center;
	gap: 0.5rem;
	min-width: 0;
	overflow: hidden;
}
.stock-page .stock-card-product > .min-w-0 {
	min-width: 0;
	flex: 1 1 auto;
	overflow: hidden;
}
.stock-page .stock-thumb {
	width: 36px;
	height: 36px;
	border-radius: 8px;
	flex: 0 0 36px;
	object-fit: contain;
	border: 1px solid #e8eef5;
	background: #fff;
	padding: 3px;
	box-sizing: border-box;
}
.stock-page .stock-thumb.is-favicon-fallback,
.stock-page .stock-thumb.is-logo-fallback {
	filter: grayscale(1) contrast(0.95);
	opacity: 0.72;
}
.stock-page .stock-meta-label {
	display: block;
	font-size: 0.62rem;
	font-weight: 700;
	letter-spacing: .03em;
	text-transform: uppercase;
	color: #94a3b8;
	margin-bottom: 0;
	line-height: 1.2;
}
.stock-page .stock-card-head > div {
	min-width: 0;
}
.stock-page .stock-meta-value {
	display: block;
	font-size: 0.82rem;
	font-weight: 700;
	color: #0f172a;
	line-height: 1.25;
	overflow: hidden;
	text-overflow: ellipsis;
	white-space: nowrap;
}
.stock-page .stock-product-meta {
	display: block;
	font-size: 0.68rem;
	color: #64748b;
	line-height: 1.2;
	margin-top: 0.05rem;
	overflow: hidden;
	text-overflow: ellipsis;
	white-space: nowrap;
	font-weight: 500;
}
.stock-page .stock-chips {
	display: flex;
	flex-wrap: nowrap;
	gap: 0.25rem;
}
.stock-page .stock-chip {
	display: inline-flex;
	align-items: center;
	gap: 0.2rem;
	padding: 0.12rem 0.4rem;
	border-radius: 999px;
	font-size: 0.68rem;
	font-weight: 700;
	background: #f1f5f9;
	color: #334155;
	border: 1px solid #e2e8f0;
	line-height: 1.2;
}
.stock-page .stock-chip.is-oos {
	background: #fee2e2;
	color: #b91c1c;
	border-color: #fecaca;
}
.stock-page .stock-chip.is-low {
	background: #fef3c7;
	color: #92400e;
	border-color: #fde68a;
}
.stock-page .stock-chip.is-ok {
	background: color-mix(in srgb, var(--vendor-primary, #0f766e) 12%, #fff);
	color: var(--vendor-primary, #0f766e);
	border-color: color-mix(in srgb, var(--vendor-primary, #0f766e) 22%, #fff);
}
.stock-page .stock-toggle {
	width: 26px;
	height: 26px;
	border-radius: 6px;
	border: 1px solid #e2e8f0;
	background: #fff;
	color: #475569;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	font-size: 0.75rem;
	transition: transform .15s ease, background .15s ease;
}
.stock-page .stock-card.is-open .stock-toggle {
	background: #f8fafc;
	transform: rotate(180deg);
}
.stock-page .stock-body {
	padding: 0.55rem 0.75rem 0.7rem;
	background: #f8fafc;
}
.stock-page .stock-body .table-responsive {
	background: #fff;
	border: 1px solid #e8eef5;
	border-radius: 8px;
	overflow: hidden;
}
.stock-page .stock-body .erp-table th,
.stock-page .stock-body .erp-table td {
	padding: 0.35rem 0.55rem;
	font-size: 0.8rem;
}
.stock-page .stock-wh-name {
	font-weight: 600;
	color: #0f172a;
}
.stock-page .stock-warehouses {
	width: 100%;
	min-width: 640px;
	table-layout: fixed;
	margin-bottom: 0;
}
.stock-page .stock-warehouses col.st-col-qty { width: 90px; }
.stock-page .stock-warehouses col.st-col-updated { width: 170px; }
.stock-page .stock-warehouses col.st-col-by { width: 120px; }
.stock-page .stock-warehouses col.st-col-action { width: 110px; }
.stock-page .stock-warehouses th.st-qty,
.stock-page .stock-warehouses td.st-qty,
.stock-page .stock-warehouses th.st-act,
.stock-page .stock-warehouses td.st-act {
	text-align: center !important;
}
.stock-page .stock-actions {
	display: inline-flex;
	align-items: center;
	gap: 0.35rem;
	justify-content: flex-end;
}
.stock-page .stock-row-actions {
	display: inline-flex;
	align-items: center;
	gap: 0.35rem;
}
.stock-page .stock-action-btn {
	width: 32px;
	height: 32px;
	padding: 0 !important;
	display: inline-flex !important;
	align-items: center;
	justify-content: center;
	border-radius: 8px !important;
}
.stock-page .stock-oos-badge {
	display: inline-block;
	font-size: 0.7rem;
	font-weight: 650;
	padding: 0.2rem 0.45rem;
	border-radius: 4px;
	background: #fee2e2;
	color: #b91c1c;
}
.stock-page .stock-empty-wh {
	margin: 0;
	color: #94a3b8;
	font-size: 0.8rem;
}
</style>

<div class="stock-page">
<?php if (!empty($staff_stock_scoped) && empty($warehouses)): ?>
	<div class="alert alert-warning py-2 mb-3">
		No warehouse or stall is assigned to your staff account. Ask the vendor admin to assign one before you can view or adjust stock.
	</div>
<?php elseif (!empty($staff_stock_scoped)): ?>
	<div class="alert alert-info py-2 mb-3">
		Showing stock only for your assigned warehouse<?php echo ($staff_warehouse_count === 1) ? '' : 's'; ?> / stall<?php echo ($staff_warehouse_count === 1) ? '' : 's'; ?>.
	</div>
<?php endif; ?>
<?php if (empty($tables_ready)): ?>
	<div class="alert alert-warning py-2 mb-3">
		Stock tables are not available yet. Enable <code>stock_management</code> and sync vendor features first.
	</div>
<?php else: ?>

<form method="get" action="<?php echo base_url('products/stock_management'); ?>" class="erp-filter-bar <?php echo $stock_extra > 0 ? 'is-expanded' : ''; ?>" id="stockFilterForm" autocomplete="off">
	<input type="hidden" name="per_page" value="<?php echo isset($per_page) ? (int)$per_page : 20; ?>">
	<input type="hidden" name="scope" value="<?php echo htmlspecialchars($stock_scope); ?>">
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="q" id="stockFilterSearch" class="form-control" value="<?php echo htmlspecialchars((string)$search_q); ?>" placeholder="<?php echo $is_uniform_scope ? 'Name, size, school…' : 'Name, SKU, ISBN, publisher…'; ?>" autocomplete="off">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Stock</label>
			<select name="stock_filter" id="stockFilterStock" class="form-select">
				<option value="ALL" <?php echo ((string)$stock_filter === 'ALL') ? 'selected' : ''; ?>>All</option>
				<option value="IN" <?php echo ((string)$stock_filter === 'IN') ? 'selected' : ''; ?>>In Stock</option>
				<option value="OUT" <?php echo ((string)$stock_filter === 'OUT') ? 'selected' : ''; ?>>Out of Stock</option>
			</select>
		</div>
		<?php if (!$is_uniform_scope && !empty($show_book_stock_filters) && !empty($textbook_publishers)): ?>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Publisher</label>
			<select name="publisher_id" id="stockFilterPublisher" class="form-select">
				<option value="">All Publishers</option>
				<?php foreach ($textbook_publishers as $pub): ?>
					<option value="<?php echo (int)$pub['id']; ?>" <?php echo ((int)$filter_publisher_id === (int)$pub['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$pub['name']); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<?php endif; ?>
		<?php if ($is_uniform_scope): ?>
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
		<div class="erp-filter-field">
			<label class="erp-filter-label">Uniform Type</label>
			<select name="uniform_type_id" id="stockFilterUniformType" class="form-select">
				<option value="">All Types</option>
				<?php foreach ($stock_uniform_types as $ut): ?>
					<option value="<?php echo (int)$ut['id']; ?>" <?php echo ((int)$filter_uniform_type_id === (int)$ut['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$ut['name']); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<?php endif; ?>
		<div class="erp-filter-actions">
			<button type="button" class="erp-filter-more">
				<i class="isax isax-filter"></i>
				<span class="erp-filter-more-label"><?php echo $stock_extra > 0 ? 'Fewer filters' : 'More filters'; ?></span>
				<span class="erp-filter-badge <?php echo $stock_extra ? '' : 'is-zero'; ?>"><?php echo $stock_extra ?: ''; ?></span>
				<i class="isax isax-arrow-down-1 erp-filter-chevron"></i>
			</button>
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo base_url('products/stock_management?scope=' . urlencode($stock_scope)); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
	<div class="erp-filter-extra">
		<div class="erp-filter-field">
			<label class="erp-filter-label"><?php echo $is_uniform_scope ? 'Catalog' : 'Type'; ?></label>
			<select name="product_type" id="stockFilterProductType" class="form-select">
				<option value="">All Types</option>
				<?php if ($is_uniform_scope): ?>
					<?php if ($show_uniform_stock_filters): ?>
						<option value="uniform" <?php echo ($filter_product_type === 'uniform') ? 'selected' : ''; ?>>Uniform</option>
					<?php endif; ?>
					<?php if ($show_shoe_stock_filters): ?>
						<option value="shoe" <?php echo ($filter_product_type === 'shoe') ? 'selected' : ''; ?>>Shoe</option>
					<?php endif; ?>
				<?php else: ?>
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
				<?php endif; ?>
			</select>
		</div>
		<?php if ($is_uniform_scope): ?>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Size</label>
			<select name="size" id="stockFilterSize" class="form-select">
				<option value="">All Sizes</option>
				<?php foreach ($stock_sizes as $sz): ?>
					<option value="<?php echo htmlspecialchars((string)$sz['name']); ?>" <?php echo (strcasecmp($filter_size, (string)$sz['name']) === 0) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$sz['name']); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Gender</label>
			<select name="gender" id="stockFilterGender" class="form-select">
				<option value="">All Genders</option>
				<?php foreach ($stock_genders as $g): ?>
					<option value="<?php echo htmlspecialchars((string)$g); ?>" <?php echo ($filter_gender === (string)$g) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars(ucfirst((string)$g)); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">House</label>
			<select name="house_id" id="stockFilterHouse" class="form-select">
				<option value="">All Houses</option>
				<?php foreach ($stock_houses as $h): ?>
					<option value="<?php echo (int)$h['id']; ?>" <?php echo ((int)$filter_house_id === (int)$h['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$h['name']); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Uniform Tag</label>
			<select name="uniform_tag" id="stockFilterUniformTag" class="form-select">
				<option value="">All Tags</option>
				<?php foreach ($stock_uniform_tags as $tg): ?>
					<option value="<?php echo htmlspecialchars((string)$tg); ?>" <?php echo ($filter_uniform_tag === (string)$tg) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$tg === 'PT' ? 'PT Uniform' : ucfirst((string)$tg)); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<?php endif; ?>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Board</label>
			<select name="board_id" id="stockFilterBoard" class="form-select">
				<option value="">All Boards</option>
				<?php foreach ($boards as $b): ?>
					<option value="<?php echo (int)$b['id']; ?>" <?php echo ((int)$filter_board_id === (int)$b['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$b['board_name']); ?>
					</option>
				<?php endforeach; ?>
			</select>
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
			<?php if ($is_uniform_scope && !empty($show_uniform_export)): ?>
				<a href="<?php echo htmlspecialchars($export_uniform_url); ?>" class="erp-action-btn is-export" title="Export uniform / shoe stock to CSV">
					<i class="fa fa-file-excel-o"></i>
					<span>Export Uniform</span>
				</a>
			<?php elseif (!$is_uniform_scope && !empty($show_bookset_export)): ?>
				<a href="<?php echo htmlspecialchars($export_bookset_url); ?>" class="erp-action-btn is-export" title="Export bookset / book stock to CSV">
					<i class="fa fa-file-excel-o"></i>
					<span>Export Bookset</span>
				</a>
			<?php else: ?>
				<a href="<?php echo htmlspecialchars($is_uniform_scope ? $export_uniform_url : $export_bookset_url); ?>" class="erp-action-btn is-export" title="Export current list to CSV">
					<i class="fa fa-file-excel-o"></i>
					<span>Export</span>
				</a>
			<?php endif; ?>
			<?php if (!$is_uniform_scope && !empty($show_bookset_predictions)): ?>
				<button type="button" class="erp-action-btn is-primary" id="openBooksetPredictBtn" title="Bookset Predictions">
					<i class="isax isax-chart-2"></i>
					<span>Bookset Predictions</span>
				</button>
			<?php endif; ?>
		</div>
	</div>
	<div class="card-body pt-0">
		<?php if (!empty($stock_rows)): ?>
			<?php
				$placeholder_img = function_exists('vendor_product_fallback_image_url')
					? vendor_product_fallback_image_url()
					: base_url('assets/template/img/favicon.png');
				$vendor_logo_img = $placeholder_img;
				$stock_uniform_cols = !empty($has_uniform_feature);
				$stock_colspan = $stock_uniform_cols ? 5 : 4;
			?>
			<div class="table-responsive">
			<table class="table table-hover align-middle erp-table stock-list<?php echo $stock_uniform_cols ? ' is-uniform' : ''; ?>">
				<colgroup>
					<col class="st-col-product">
					<?php if ($stock_uniform_cols): ?>
						<col class="st-col-school">
						<col class="st-col-variant">
					<?php else: ?>
						<col class="st-col-wh">
					<?php endif; ?>
					<col class="st-col-stock">
					<col class="st-col-actions">
				</colgroup>
				<thead>
					<tr>
						<th>Product</th>
						<?php if ($stock_uniform_cols): ?>
							<th>School</th>
							<th>Size / Gender</th>
						<?php else: ?>
							<th>Warehouses</th>
						<?php endif; ?>
						<th>Stock</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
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
						$candidates[] = isset($row['board_name']) ? $row['board_name'] : '';
						$candidates[] = isset($row['grade_name']) ? $row['grade_name'] : '';
					} elseif ($product_type === 'notebook') {
						// Publisher/brand shown in code line (SKU / ISBN / Publisher)
					} elseif ($product_type === 'stationery') {
						$candidates[] = isset($row['category_name']) ? $row['category_name'] : '';
						$candidates[] = isset($row['brand_name']) ? $row['brand_name'] : '';
						$candidates[] = isset($row['colour_name']) ? $row['colour_name'] : '';
					} else {
						$candidates[] = isset($row['uniform_type_name']) ? $row['uniform_type_name'] : '';
						$candidates[] = isset($row['board_name']) ? $row['board_name'] : '';
						$candidates[] = isset($row['grade_name']) ? $row['grade_name'] : '';
						$candidates[] = isset($row['category_name']) ? $row['category_name'] : '';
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
					$acc_id = 'stockAcc_' . (int)$row['item_ref_id'] . '_' . preg_replace('/[^a-zA-Z0-9_]/', '_', (string)$row['variation_key']) . '_' . (int)$i;
					$wh_rows = isset($row['warehouse_breakdown']) && is_array($row['warehouse_breakdown']) ? $row['warehouse_breakdown'] : array();
					$wh_count = count($wh_rows);
					$school_label = trim((string)(isset($row['school_name']) ? $row['school_name'] : ''));
					if ($school_label === '') { $school_label = '-'; }
					$variant_label = trim((string)(isset($row['variation_key']) ? $row['variation_key'] : ''));
					if ($variant_label === '' || $variant_label === '-') { $variant_label = '-'; }
					$gender_label = trim((string)(isset($row['gender']) ? $row['gender'] : ''));
					$row_sku = trim((string)(isset($row['sku']) ? $row['sku'] : ''));
					$row_isbn = trim((string)(isset($row['isbn']) ? $row['isbn'] : ''));
					$row_publisher = trim((string)(isset($row['publisher_name']) ? $row['publisher_name'] : ''));
					if ($row_publisher === '' && !empty($row['brand_name'])) {
						$row_publisher = trim((string)$row['brand_name']);
					}
					$code_parts = array();
					if ($row_sku !== '') { $code_parts[] = 'SKU ' . $row_sku; }
					if ($row_isbn !== '') { $code_parts[] = 'ISBN ' . $row_isbn; }
					if ($row_publisher !== '' && $row_publisher !== '-') { $code_parts[] = $row_publisher; }
				?>
				<tbody class="stock-card" data-stock-card>
					<tr class="stock-row stock-card-head<?php echo ($i % 2) ? ' is-alt' : ''; ?>" data-bs-toggle="collapse" data-bs-target="#<?php echo htmlspecialchars($acc_id); ?>" aria-expanded="false" aria-controls="<?php echo htmlspecialchars($acc_id); ?>">
						<td>
						<div class="stock-card-product">
							<img
								src="<?php echo htmlspecialchars($img_url); ?>"
								alt="<?php echo htmlspecialchars((string)$row['product_name']); ?>"
								class="stock-thumb<?php echo !empty($is_logo_fallback) ? ' is-favicon-fallback' : ''; ?>"
								data-vendor-logo="<?php echo htmlspecialchars($vendor_logo_img); ?>"
								onerror="<?php echo vendor_product_img_fallback_onerror(); ?>">
							<div class="min-w-0">
								<span class="stock-meta-value" title="<?php echo htmlspecialchars((string)$row['product_name']); ?>"><?php echo htmlspecialchars((string)$row['product_name']); ?></span>
								<?php if (!empty($code_parts)): ?>
									<span class="stock-product-meta" title="<?php echo htmlspecialchars(implode(' · ', $code_parts)); ?>"><?php echo htmlspecialchars(implode(' · ', $code_parts)); ?></span>
								<?php endif; ?>
								<?php if (!empty($meta_parts)): ?>
									<span class="stock-product-meta"><?php echo htmlspecialchars(implode(' · ', $meta_parts)); ?></span>
								<?php endif; ?>
							</div>
						</div>
						</td>
						<?php if ($stock_uniform_cols): ?>
							<td>
								<span class="stock-meta-value" title="<?php echo htmlspecialchars($school_label); ?>"><?php echo htmlspecialchars($school_label); ?></span>
								<?php if (!empty($row['branch_name'])): ?>
									<span class="stock-product-meta"><?php echo htmlspecialchars((string)$row['branch_name']); ?></span>
								<?php endif; ?>
							</td>
							<td>
								<span class="stock-meta-value"><?php echo htmlspecialchars($variant_label); ?><?php echo $gender_label !== '' ? ' · ' . htmlspecialchars($gender_label) : ''; ?></span>
							</td>
						<?php else: ?>
							<td>
								<span class="stock-meta-value"><?php echo (int)$wh_count; ?> location<?php echo $wh_count === 1 ? '' : 's'; ?></span>
							</td>
						<?php endif; ?>
						<td>
							<div class="stock-chips">
								<?php if ($is_out): ?>
									<span class="stock-chip is-oos">Out of Stock</span>
								<?php else: ?>
									<span class="stock-chip is-ok"><i class="isax isax-box-1"></i><?php echo (int)round($qty_val); ?> total</span>
									<?php if ($is_low): ?>
										<span class="stock-chip is-low">Low</span>
									<?php endif; ?>
								<?php endif; ?>
							</div>
						</td>
						<td>
							<div class="stock-actions">
								<span class="stock-toggle"><i class="isax isax-arrow-down-1"></i></span>
							</div>
						</td>
					</tr>
					<tr class="stock-detail">
						<td colspan="<?php echo (int)$stock_colspan; ?>">
					<div id="<?php echo htmlspecialchars($acc_id); ?>" class="collapse">
						<div class="stock-body">
							<?php if (!empty($wh_rows)): ?>
								<div class="table-responsive">
									<table class="table table-bordered table-hover align-middle erp-table stock-warehouses mb-0">
										<colgroup>
											<col>
											<col class="st-col-qty">
											<col class="st-col-updated">
											<col class="st-col-by">
											<col class="st-col-action">
										</colgroup>
										<thead>
											<tr>
												<th>Warehouse</th>
												<th class="st-qty">Qty</th>
												<th>Last Update</th>
												<th>By</th>
												<th class="st-act">Action</th>
											</tr>
										</thead>
										<tbody>
											<?php foreach ($wh_rows as $wh): ?>
												<?php
													$wh_qty = (float)$wh['qty_available'];
													$wh_update_qs = http_build_query(array(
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
														'current_qty' => (int)round($wh_qty),
														'warehouse_id' => (int)$wh['warehouse_id']
													));
													$wh_history_qs = http_build_query(array(
														'item_type' => (string)$row['item_type'],
														'item_ref_id' => (int)$row['item_ref_id'],
														'variation_key' => (string)$row['variation_key'],
														'school_id' => isset($row['school_id']) ? (int)$row['school_id'] : 0,
														'branch_id' => isset($row['branch_id']) ? (int)$row['branch_id'] : 0,
														'warehouse_id' => (int)$wh['warehouse_id']
													));
												?>
												<tr>
													<td class="stock-wh-name"><?php echo htmlspecialchars((string)$wh['warehouse_name']); ?></td>
													<td class="st-qty text-nowrap fw-semibold">
														<?php if ($wh_qty <= 0): ?>
															<span class="stock-oos-badge">0</span>
														<?php else: ?>
															<?php echo (int)round($wh_qty); ?>
														<?php endif; ?>
													</td>
													<td class="text-nowrap">
														<?php if (!empty($wh['last_stock_update'])): ?>
															<?php echo date('d-m-Y h:i A', strtotime($wh['last_stock_update'])); ?>
														<?php else: ?>
															<span class="text-muted">-</span>
														<?php endif; ?>
													</td>
													<td><?php echo htmlspecialchars((string)(!empty($wh['last_actor']) ? $wh['last_actor'] : '-')); ?></td>
													<td class="st-act">
														<div class="stock-row-actions justify-content-center">
															<a href="<?php echo base_url('products/stock_management/update?' . $wh_update_qs); ?>" class="btn btn-sm btn-outline-primary stock-action-btn" title="Adjust for this warehouse" aria-label="Adjust" onclick="event.stopPropagation();">
																<i class="isax isax-edit"></i>
															</a>
															<a href="<?php echo base_url('products/stock_management/history?' . $wh_history_qs); ?>" class="btn btn-sm btn-outline-secondary stock-action-btn" title="History for this warehouse" aria-label="History" onclick="event.stopPropagation();">
																<i class="fa fa-history"></i>
															</a>
														</div>
													</td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								</div>
							<?php else: ?>
								<p class="stock-empty-wh"><?php echo !empty($staff_stock_scoped) ? 'No assigned warehouse/stall for this product.' : 'No warehouses found'; ?></p>
							<?php endif; ?>
						</div>
					</div>
						</td>
					</tr>
				</tbody>
			<?php endforeach; ?>
			</table>
			</div>
		<?php else:
			$this->load->view('vendor/layouts/partials/empty_state', array(
				'icon' => 'box',
				'message' => 'No product rows found for stock management.',
			));
		endif; ?>
	</div>

	<?php
		$per_page_val = isset($per_page) ? (int)$per_page : 20;
		if ($per_page_val < 1) { $per_page_val = 20; }
		$allowed_per_page = array(10, 20, 25, 50, 100);
		$list_count = !empty($stock_rows) ? count($stock_rows) : 0;
		$showing_from = $list_count > 0 ? ((max(1, (int)$current_page) - 1) * $per_page_val) + 1 : 0;
		$showing_to = $list_count > 0 ? min($total_rows_n, $showing_from + $list_count - 1) : 0;
		$base_params = array(
			'scope' => $stock_scope,
			'q' => $search_q,
			'product_type' => $filter_product_type,
			'school_id' => $filter_school_id,
			'board_id' => $filter_board_id,
			'publisher_id' => $filter_publisher_id,
			'uniform_type_id' => $filter_uniform_type_id,
			'gender' => $filter_gender,
			'size' => $filter_size,
			'house_id' => $filter_house_id,
			'uniform_tag' => $filter_uniform_tag,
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
	if (perPageSel) {
		perPageSel.addEventListener('change', function() {
			var base = perPageSel.getAttribute('data-base') || '';
			var params = perPageSel.getAttribute('data-params') || '';
			var perPage = perPageSel.value;
			var sep = base.indexOf('?') >= 0 ? '&' : '?';
			var q = params ? (params + '&') : '';
			q += 'per_page=' + encodeURIComponent(perPage) + '&page=1';
			window.location.href = base + sep + q;
		});
	}

	document.querySelectorAll('[data-stock-card]').forEach(function(card) {
		var trigger = card.querySelector('.stock-card-head');
		var targetSel = trigger ? trigger.getAttribute('data-bs-target') : '';
		var panel = targetSel ? document.querySelector(targetSel) : null;
		if (!panel) return;
		panel.addEventListener('show.bs.collapse', function() { card.classList.add('is-open'); });
		panel.addEventListener('hidden.bs.collapse', function() { card.classList.remove('is-open'); });
	});

	// Interconnected filters: changing any select reloads options + results for current scope
	var stockForm = document.getElementById('stockFilterForm');
	if (stockForm) {
		stockForm.querySelectorAll('select').forEach(function(sel) {
			sel.addEventListener('change', function() {
				var pageInput = stockForm.querySelector('input[name="page"]');
				if (pageInput) pageInput.value = '1';
				stockForm.submit();
			});
		});
	}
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
	min-height: 36px !important;
	height: auto !important;
	padding: 3px 8px !important;
	display: flex;
	align-items: center;
}
#booksetPredictModal .bp-field .select2-container .select2-selection--multiple .select2-selection__rendered {
	display: flex;
	flex-wrap: wrap;
	align-items: center;
	gap: 4px;
	padding: 0 !important;
	margin: 0 !important;
}
#booksetPredictModal .bp-field .select2-container .select2-selection--multiple .select2-selection__choice {
	background: #f1f5f9 !important;
	border: 1px solid #cbd5e1 !important;
	color: #0f172a !important;
	border-radius: 6px !important;
	font-size: 0.78rem !important;
	font-weight: 600;
	line-height: 1.2;
	padding: 3px 8px 3px 6px !important;
	margin: 0 !important;
	display: inline-flex;
	align-items: center;
	gap: 4px;
}
#booksetPredictModal .bp-field .select2-container .select2-selection--multiple .select2-selection__choice__remove {
	color: #64748b !important;
	border: 0 !important;
	border-right: 0 !important;
	margin: 0 2px 0 0 !important;
	padding: 0 2px !important;
	font-size: 0.95rem;
	line-height: 1;
}
#booksetPredictModal .bp-field .select2-container .select2-selection--multiple .select2-selection__choice__remove:hover {
	color: #0f172a !important;
	background: transparent !important;
}
#booksetPredictModal .bp-field .select2-container .select2-selection--multiple .select2-search--inline .select2-search__field {
	margin: 0 !important;
	height: 24px !important;
	min-height: 24px !important;
	font-size: 0.84rem;
}
#booksetPredictModal .bp-field-wh label .bp-hint {
	font-weight: 500;
	color: #94a3b8;
	text-transform: none;
	letter-spacing: 0;
	margin-left: 0.15rem;
}
/* Kill Select2 Bootstrap-5 bright blue (#0d6efd) — dropdownCssClass scoped */
.bp-select2-dropdown.select2-dropdown,
.bp-select2-dropdown .select2-results__options {
	border-color: #cbd5e1 !important;
	border-radius: 8px !important;
}
.bp-select2-dropdown .select2-results__option,
.bp-select2-dropdown .select2-results__option--selectable,
#booksetPredictModal .select2-results__option {
	background-color: #fff !important;
	color: #0f172a !important;
}
.bp-select2-dropdown .select2-results__option--highlighted,
.bp-select2-dropdown .select2-results__option--highlighted[aria-selected],
.bp-select2-dropdown .select2-results__option--highlighted[aria-selected=true],
.bp-select2-dropdown .select2-results__option--highlighted.select2-results__option--selectable,
.select2-container--bootstrap-5 .bp-select2-dropdown .select2-results__option--highlighted,
.select2-container--bootstrap-5 .bp-select2-dropdown .select2-results__option--highlighted[aria-selected],
#booksetPredictModal .select2-results__option--highlighted,
#booksetPredictModal .select2-results__option--highlighted[aria-selected],
#booksetPredictModal .select2-results__option--highlighted[aria-selected=true] {
	background-color: #e2e8f0 !important;
	background-image: none !important;
	color: #0f172a !important;
}
.bp-select2-dropdown .select2-results__option[aria-selected=true],
.bp-select2-dropdown .select2-results__option--selected,
.select2-container--bootstrap-5 .bp-select2-dropdown .select2-results__option[aria-selected=true],
.select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option.select2-results__option--selected,
.select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option[aria-selected=true]:not(.select2-results__option--highlighted),
#booksetPredictModal .select2-results__option[aria-selected=true] {
	background-color: #f1f5f9 !important;
	background-image: none !important;
	color: #0f172a !important;
	font-weight: 600 !important;
}
#booksetPredictModal .bp-th-info {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: 0.35rem;
	position: relative;
}
#booksetPredictModal .bp-th-info .bp-info-btn {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 16px;
	height: 16px;
	padding: 0;
	border-radius: 50%;
	border: 1px solid #94a3b8;
	color: #64748b;
	background: #fff;
	font-size: 0;
	line-height: 1;
	cursor: pointer;
	flex-shrink: 0;
	position: relative;
}
#booksetPredictModal .bp-th-info .bp-info-btn i {
	font-size: 0.7rem;
	line-height: 1;
	color: inherit;
}
#booksetPredictModal .bp-th-info .bp-info-btn:hover,
#booksetPredictModal .bp-th-info .bp-info-btn:focus {
	border-color: #475569;
	color: #0f172a;
	background: #f8fafc;
	outline: none;
}
#booksetPredictModal .bp-th-info .bp-info-tip {
	display: none;
	position: absolute;
	top: calc(100% + 8px);
	right: 0;
	z-index: 20;
	width: 220px;
	padding: 0.55rem 0.65rem;
	border-radius: 8px;
	background: #0f172a;
	color: #f8fafc;
	font-size: 0.68rem;
	font-weight: 500;
	text-transform: none;
	letter-spacing: normal;
	line-height: 1.4;
	text-align: left;
	box-shadow: 0 8px 20px rgba(15, 23, 42, 0.22);
	white-space: normal;
}
#booksetPredictModal .bp-th-info .bp-info-tip::before {
	content: '';
	position: absolute;
	top: -5px;
	right: 10px;
	width: 10px;
	height: 10px;
	background: #0f172a;
	transform: rotate(45deg);
}
#booksetPredictModal .bp-th-info .bp-info-btn:hover .bp-info-tip,
#booksetPredictModal .bp-th-info .bp-info-btn:focus .bp-info-tip,
#booksetPredictModal .bp-th-info .bp-info-btn.is-open .bp-info-tip {
	display: block;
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
	padding: 0.25em 0.55em;
	white-space: nowrap;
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
					<div class="bp-field bp-field-wh">
						<label for="booksetPredictWarehouse">Warehouse * <span class="bp-hint">(multi)</span></label>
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
										<button type="button" class="bp-info-btn" id="bpPredictedSetsInfo" aria-label="About predicted sets">
											<i class="isax isax-info-circle"></i>
											<span class="bp-info-tip">Tentative sets only — stock can vary with sales, transfers, and pending orders.</span>
										</button>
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
		var num = parseInt(n, 10);
		if (isNaN(num) && typeof n === 'string') {
			num = parseInt(String(n).replace(/[^\d-]/g, ''), 10) || 0;
		}
		if (isNaN(num)) num = 0;
		var cls = 'badge bg-danger';
		if (num > 10) cls = 'badge bg-success';
		else if (num > 0) cls = 'badge bg-warning text-dark';
		return '<span class="' + cls + '">' + (n == null ? num : n) + '</span>';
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
				dropdownCssClass: 'bp-select2-dropdown',
				selectionCssClass: isMulti ? 'bp-select2-multi' : 'bp-select2-single',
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
				// Prefer mandatory limiting qty; if all optional, use optional stock
				var mand = null, opt = null;
				items.forEach(function(it) {
					var possible = it.required > 0 ? Math.floor((parseInt(it.available, 10) || 0) / it.required) : 0;
					if (it.optional) {
						if (opt === null || possible < opt) opt = possible;
					} else if (mand === null || possible < mand) {
						mand = possible;
					}
				});
				pkgSets = (mand !== null) ? mand : (opt !== null ? opt : 0);
			}
			var pkgTitle = pkg.all_optional
				? 'All items optional — predicted from optional stock'
				: 'Predicted sets for this package';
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
			var pkgSetsLabel = pkgSets + ' package' + (pkgSets === 1 ? '' : 's');
			return '<div class="bp-pkg-block">'
				+ '<div class="bp-pkg-head">'
				+ '<span>' + escapeHtml(pkg.package_name || '-') + '</span>'
				+ '<span class="bp-pkg-sets" title="' + escapeHtml(pkgTitle) + '">'
				+ instockBadge(pkgSetsLabel)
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
			var pageSchool = document.getElementById('stockFilterSchool');
			var pageBoard = document.getElementById('stockFilterBoard');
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
	var bpInfoBtn = document.getElementById('bpPredictedSetsInfo');
	if (bpInfoBtn) {
		bpInfoBtn.addEventListener('click', function(e) {
			e.preventDefault();
			e.stopPropagation();
			bpInfoBtn.classList.toggle('is-open');
		});
		document.addEventListener('click', function(e) {
			if (!bpInfoBtn.contains(e.target)) {
				bpInfoBtn.classList.remove('is-open');
			}
		});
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
