<?php
	$show_book_stock_filters = !empty($show_book_stock_filters);
	$show_stationery_stock_filters = !empty($show_stationery_stock_filters);
	$show_uniform_stock_filters = !empty($show_uniform_stock_filters);
	$show_shoe_stock_filters = !empty($show_shoe_stock_filters);
	$has_textbook_feature = !empty($has_textbook_feature);
	$has_notebook_feature = !empty($has_notebook_feature);
	$has_uniform_feature = !empty($has_uniform_feature);
	$textbook_publishers = isset($textbook_publishers) ? $textbook_publishers : array();
	$textbook_grades = isset($textbook_grades) ? $textbook_grades : array();
	$textbook_ages = isset($textbook_ages) ? $textbook_ages : array();
	$stationery_categories = isset($stationery_categories) ? $stationery_categories : array();
	$stationery_brands = isset($stationery_brands) ? $stationery_brands : array();
	$stationery_colours = isset($stationery_colours) ? $stationery_colours : array();
	$schools = isset($schools) ? $schools : array();
	$boards = isset($boards) ? $boards : array();
	$stock_uniform_types = isset($stock_uniform_types) && is_array($stock_uniform_types) ? $stock_uniform_types : array();
	$stock_sizes = isset($stock_sizes) && is_array($stock_sizes) ? $stock_sizes : array();
	$stock_houses = isset($stock_houses) && is_array($stock_houses) ? $stock_houses : array();
	$stock_genders = isset($stock_genders) && is_array($stock_genders) ? $stock_genders : array('male', 'female', 'unisex');
	$stock_uniform_tags = isset($stock_uniform_tags) && is_array($stock_uniform_tags) ? $stock_uniform_tags : array('regular', 'PT');
	$warehouses = isset($warehouses) && is_array($warehouses) ? $warehouses : array();
	$selected_warehouse_id = isset($selected_warehouse_id) ? (int)$selected_warehouse_id : 0;
	$warehouse_locked = ($selected_warehouse_id > 0);
	$selected_warehouse_name = '';
	foreach ($warehouses as $w) {
		if ((int)$w['id'] === $selected_warehouse_id) {
			$selected_warehouse_name = (string)$w['name'];
			break;
		}
	}
	$prefill_item = isset($prefill_item) && is_array($prefill_item) ? $prefill_item : null;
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
	$show_stock_scope_tabs = ($show_stock_bookset_tab || $show_stock_uniform_tab);
	$adjust_colspan = $has_uniform_feature ? 9 : 7;
	$back_qs = '?scope=' . urlencode($stock_scope);
	$scope_wh_qs = $back_qs . ($selected_warehouse_id > 0 ? ('&warehouse_id=' . (int)$selected_warehouse_id) : '');

	ob_start();
?>
	<a href="<?php echo base_url('products/stock_management' . $back_qs); ?>" class="btn btn-outline-secondary btn-sm"><i class="isax isax-arrow-left-2 me-1"></i>Stock List</a>
	<a href="<?php echo base_url('products/stock_management/import' . $scope_wh_qs); ?>" class="btn btn-outline-primary btn-sm"><i class="isax isax-import me-1"></i>Import</a>
<?php
	$adjust_actions = ob_get_clean();
	$this->load->view('vendor/layouts/partials/page_topbar', array(
		'title' => 'Manual Stock Adjust',
		'subtitle' => 'Home · Products · Stock Management · Manual Stock Adjust',
		'back_url' => base_url('products/stock_management' . $back_qs),
		'actions_html' => $adjust_actions
	));
?>
<?php if ($show_stock_scope_tabs): ?>
<div class="erp-tabs" role="tablist">
	<?php if ($show_stock_bookset_tab): ?>
	<a class="erp-tab <?php echo !$is_uniform_scope ? 'active' : ''; ?>" href="<?php echo base_url('products/stock_management/update?scope=bookset' . ($selected_warehouse_id > 0 ? '&warehouse_id=' . (int)$selected_warehouse_id : '')); ?>">
		<i class="isax isax-book"></i> Bookset
	</a>
	<?php endif; ?>
	<?php if ($show_stock_uniform_tab): ?>
	<a class="erp-tab <?php echo $is_uniform_scope ? 'active' : ''; ?>" href="<?php echo base_url('products/stock_management/update?scope=uniform' . ($selected_warehouse_id > 0 ? '&warehouse_id=' . (int)$selected_warehouse_id : '')); ?>">
		<i class="isax isax-shopping-bag"></i> Uniform
	</a>
	<?php endif; ?>
</div>
<?php endif; ?>

<style>
.stock-update-page .erp-filter-field.is-wh { flex: 1.1 1 0; min-width: 150px; }
.stock-update-page .erp-filter-field.is-wh select:disabled,
.stock-update-page .erp-filter-field.is-wh .form-select:disabled {
	background-color: #e9ecef !important;
	color: #6c757d !important;
	border-color: #ced4da !important;
	cursor: not-allowed !important;
	opacity: 1 !important;
	pointer-events: none;
}
.stock-update-page .erp-filter-field.is-wh .select2-container--disabled .select2-selection--single {
	background-color: #e9ecef !important;
	border-color: #ced4da !important;
	cursor: not-allowed !important;
	opacity: 1 !important;
}
.stock-update-page .erp-filter-field.is-wh .select2-container--disabled .select2-selection__rendered {
	color: #6c757d !important;
}
.stock-update-page .erp-filter-field.is-wh .select2-container--disabled .select2-selection__arrow {
	display: none;
}
.stock-update-page .erp-filter-field.is-type { flex: 0.9 1 0; min-width: 130px; }
.stock-update-page .erp-filter-field.is-school { flex: 1 1 0; min-width: 140px; }
.stock-update-page .erp-filter-field.is-search { flex: 1.5 1 0; min-width: 180px; }
.stock-update-page .erp-filter-field.is-search { position: relative; }
.stock-update-page #adjustSuggestions {
	border-radius: 6px;
	overflow: hidden;
	border: 1px solid #d8e0ea;
	margin-top: 2px;
	left: 0;
	right: 0;
}
.stock-update-page #adjustSuggestions .list-group-item {
	border: 0;
	border-bottom: 1px solid #eef2f7;
	padding: 0.35rem 0.55rem;
	font-size: 0.78rem;
}
.stock-update-page #adjustSuggestions .list-group-item:last-child { border-bottom: 0; }
.stock-update-page .sa-more-filters {
	margin-top: 0.45rem;
	border: 1px solid #e2e8f0;
	border-radius: 6px;
	overflow: hidden;
	background: #fff;
}
.stock-update-page .sa-more-filters .accordion-item {
	border: 0;
	background: transparent;
}
.stock-update-page .sa-more-filters .accordion-button {
	padding: 0.4rem 0.65rem;
	font-size: 0.78rem;
	font-weight: 650;
	color: #334155;
	background: #f8fafc;
	box-shadow: none;
}
.stock-update-page .sa-more-filters .accordion-button:not(.collapsed) {
	background: #f1f5f9;
	color: #0f172a;
	box-shadow: none;
}
.stock-update-page .sa-more-filters .accordion-button:focus {
	box-shadow: none;
	border-color: transparent;
}
.stock-update-page .sa-more-filters .accordion-button::after {
	width: 0.75rem;
	height: 0.75rem;
	background-size: 0.75rem;
}
.stock-update-page .sa-more-filters .accordion-body {
	padding: 0.55rem 0.65rem 0.6rem;
	background: #fff;
	border-top: 1px solid #eef2f7;
}
.stock-update-page .sa-filters-row {
	display: flex;
	flex-wrap: wrap;
	align-items: flex-end;
	gap: 0.4rem 0.5rem;
}
.stock-update-page .sa-filters-row .sf-field {
	display: flex;
	flex-direction: column;
	min-width: 120px;
	flex: 1 1 120px;
	max-width: 180px;
}
.stock-update-page .sa-filters-row .sa-label {
	display: block;
	font-size: 0.68rem;
	font-weight: 600;
	color: #475569;
	margin-bottom: 0.15rem;
	line-height: 1.15;
}
.stock-update-page .sa-filters-row .form-select {
	height: 34px;
	min-height: 34px;
	font-size: 0.8rem;
}
.stock-update-page .sa-count {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	min-width: 1.35rem;
	height: 1.35rem;
	padding: 0 0.35rem;
	border-radius: 999px;
	background: #e8eef8;
	color: #1e3a8a;
	font-size: 0.7rem;
	font-weight: 700;
	margin-left: 0.35rem;
}
.stock-update-page .sa-product-cell {
	white-space: normal !important;
	min-width: 140px;
	max-width: 260px;
	line-height: 1.25;
}
.stock-update-page .sa-product-meta {
	display: block;
	font-size: 0.68rem;
	color: #64748b;
	line-height: 1.25;
	margin-top: 0.1rem;
}
.stock-update-page .sa-empty {
	padding: 1.25rem 0.75rem;
	text-align: center;
	color: #94a3b8;
	font-size: 0.85rem;
}
.stock-update-page .sa-empty strong {
	display: block;
	color: #64748b;
	margin-bottom: 0.15rem;
}
.stock-update-page .qty-col {
	min-width: 72px;
	width: 72px;
}
.stock-update-page .qty-input {
	min-width: 64px;
	width: 64px;
}
.stock-update-page .sa-remove-btn {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 30px;
	height: 30px;
	border-radius: 6px;
	border: 1px solid #e2e8f0;
	background: #fff;
	color: #b91c1c;
	line-height: 1;
	padding: 0;
}
.stock-update-page .sa-remove-btn:hover {
	background: #b91c1c;
	border-color: #b91c1c;
	color: #fff;
}
.stock-update-page .erp-table-card .table td,
.stock-update-page .erp-table-card .table th {
	vertical-align: middle;
}
.stock-update-page .erp-table-card .table .form-control,
.stock-update-page .erp-table-card .table .form-select {
	font-size: 0.8rem;
	min-height: 32px;
	height: 32px;
	padding: 0.2rem 0.45rem;
}
.stock-update-page .sa-footer-actions {
	display: flex;
	justify-content: flex-end;
	gap: 0.4rem;
	flex-wrap: wrap;
	padding: 0.65rem 0.85rem;
	border-top: 1px solid #eef2f7;
	background: #fff;
}
</style>

<div class="stock-update-page">
<?php if (empty($warehouses)): ?>
	<div class="alert alert-warning py-2 mb-3">No active warehouses found. Create a warehouse under Purchase In before adjusting stock.</div>
<?php else: ?>
	<form id="stockAdjustForm" method="post" action="<?php echo base_url('products/stock_management/adjust_bulk'); ?>">
		<input type="hidden" name="warehouse_id" id="adjustWarehouseHidden" value="<?php echo (int)$selected_warehouse_id; ?>">
		<input type="hidden" id="adjustStockScope" value="<?php echo htmlspecialchars($stock_scope); ?>">
		<div id="adjustHiddenInputs"></div>

		<div class="erp-filter-bar is-flat" id="stockAdjustFilterBar" autocomplete="off">
			<div class="erp-filter-row">
				<div class="erp-filter-field is-wh">
					<label class="erp-filter-label" for="adjustWarehouseId">Warehouse <span class="text-danger">*</span></label>
					<?php if ($warehouse_locked): ?>
						<input type="hidden" id="adjustWarehouseId" value="<?php echo (int)$selected_warehouse_id; ?>">
						<select class="form-select no-select2" disabled aria-disabled="true" tabindex="-1" style="background-color:#e9ecef;color:#6c757d;cursor:not-allowed;opacity:1;">
							<option value="<?php echo (int)$selected_warehouse_id; ?>" selected>
								<?php echo htmlspecialchars($selected_warehouse_name !== '' ? $selected_warehouse_name : ('Warehouse #' . $selected_warehouse_id)); ?>
							</option>
						</select>
					<?php else: ?>
						<select id="adjustWarehouseId" class="form-select" required>
							<option value="">Select warehouse</option>
							<?php foreach ($warehouses as $w): ?>
								<option value="<?php echo (int)$w['id']; ?>" <?php echo ($selected_warehouse_id === (int)$w['id']) ? 'selected' : ''; ?>>
									<?php echo htmlspecialchars((string)$w['name']); ?>
								</option>
							<?php endforeach; ?>
						</select>
					<?php endif; ?>
				</div>
				<div class="erp-filter-field is-type">
					<label class="erp-filter-label" for="adjustSearchType">Type</label>
					<select id="adjustSearchType" class="form-select">
						<option value="">All Types</option>
						<?php if ($is_uniform_scope): ?>
							<?php if ($show_uniform_stock_filters): ?>
								<option value="uniform">Uniform</option>
							<?php endif; ?>
							<?php if ($show_shoe_stock_filters): ?>
								<option value="shoe">Shoe</option>
							<?php endif; ?>
						<?php else: ?>
							<?php if ($has_textbook_feature): ?>
								<option value="textbook">Textbook</option>
							<?php endif; ?>
							<?php if ($has_notebook_feature): ?>
								<option value="notebook">Notebook</option>
							<?php endif; ?>
							<?php if ($show_stationery_stock_filters): ?>
								<option value="stationery">Stationery</option>
							<?php endif; ?>
							<option value="individual">Individual</option>
						<?php endif; ?>
					</select>
				</div>
				<?php if ($is_uniform_scope): ?>
				<div class="erp-filter-field is-school">
					<label class="erp-filter-label" for="adjustSearchSchool">School</label>
					<select id="adjustSearchSchool" class="form-select">
						<option value="">All Schools</option>
						<?php foreach ($schools as $s): ?>
							<option value="<?php echo (int)$s['id']; ?>"><?php echo htmlspecialchars((string)$s['school_name']); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="erp-filter-field is-type">
					<label class="erp-filter-label" for="adjustSearchUniformType">Uniform Type</label>
					<select id="adjustSearchUniformType" class="form-select">
						<option value="">All Types</option>
						<?php foreach ($stock_uniform_types as $ut): ?>
							<option value="<?php echo (int)$ut['id']; ?>"><?php echo htmlspecialchars((string)$ut['name']); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<?php endif; ?>
				<div class="erp-filter-field is-search">
					<label class="erp-filter-label" for="adjustSearchQ">Search</label>
					<div class="erp-filter-search">
						<i class="isax isax-search-normal-1"></i>
						<input type="text" class="form-control" id="adjustSearchQ" placeholder="<?php echo $is_uniform_scope ? 'Product name, size, school…' : 'Name, SKU, ISBN, publisher…'; ?>" autocomplete="off">
					</div>
					<div id="adjustSuggestions" class="list-group position-absolute w-100 shadow-sm" style="z-index:1056; display:none; max-height:220px; overflow:auto;"></div>
				</div>
				<div class="erp-filter-actions">
					<button type="button" class="btn btn-primary btn-sm" id="adjustSearchBtn">Search</button>
					<button type="button" class="erp-filter-reset" id="adjustResetFiltersBtn" title="Reset filters">
						<i class="isax isax-refresh"></i> Reset
					</button>
				</div>
			</div>

			<?php if ($is_uniform_scope): ?>
			<div class="accordion sa-more-filters" id="adjustFilterAccordionUniform">
				<div class="accordion-item">
					<h2 class="accordion-header" id="adjustHeadingFiltersUniform">
						<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#adjustCollapseFiltersUniform" aria-expanded="false" aria-controls="adjustCollapseFiltersUniform">
							<i class="isax isax-filter me-1"></i> Additional Filters
						</button>
					</h2>
					<div id="adjustCollapseFiltersUniform" class="accordion-collapse collapse" aria-labelledby="adjustHeadingFiltersUniform" data-bs-parent="#adjustFilterAccordionUniform">
						<div class="accordion-body">
							<div class="sa-filters-row">
								<div class="sf-field">
									<label class="sa-label" for="adjustSearchSize">Size</label>
									<select id="adjustSearchSize" class="form-select">
										<option value="">All Sizes</option>
										<?php foreach ($stock_sizes as $sz): ?>
											<option value="<?php echo htmlspecialchars((string)$sz['name']); ?>"><?php echo htmlspecialchars((string)$sz['name']); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="sf-field">
									<label class="sa-label" for="adjustSearchGender">Gender</label>
									<select id="adjustSearchGender" class="form-select">
										<option value="">All Genders</option>
										<?php foreach ($stock_genders as $g): ?>
											<option value="<?php echo htmlspecialchars((string)$g); ?>"><?php echo htmlspecialchars(ucfirst((string)$g)); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="sf-field">
									<label class="sa-label" for="adjustSearchBoard">Board</label>
									<select id="adjustSearchBoard" class="form-select">
										<option value="">All Boards</option>
										<?php foreach ($boards as $b): ?>
											<option value="<?php echo (int)$b['id']; ?>"><?php echo htmlspecialchars((string)$b['board_name']); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="sf-field">
									<label class="sa-label" for="adjustSearchHouse">House</label>
									<select id="adjustSearchHouse" class="form-select">
										<option value="">All Houses</option>
										<?php foreach ($stock_houses as $h): ?>
											<option value="<?php echo (int)$h['id']; ?>"><?php echo htmlspecialchars((string)$h['name']); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="sf-field">
									<label class="sa-label" for="adjustSearchUniformTag">Uniform Tag</label>
									<select id="adjustSearchUniformTag" class="form-select">
										<option value="">All Tags</option>
										<?php foreach ($stock_uniform_tags as $tg): ?>
											<option value="<?php echo htmlspecialchars((string)$tg); ?>"><?php echo htmlspecialchars((string)$tg === 'PT' ? 'PT Uniform' : ucfirst((string)$tg)); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php endif; ?>

			<?php if (!$is_uniform_scope && ($show_book_stock_filters || $show_stationery_stock_filters)): ?>
			<div class="accordion sa-more-filters" id="adjustFilterAccordion">
				<div class="accordion-item">
					<h2 class="accordion-header" id="adjustHeadingFilters">
						<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#adjustCollapseFilters" aria-expanded="false" aria-controls="adjustCollapseFilters">
							<i class="isax isax-filter me-1"></i> Additional Filters
						</button>
					</h2>
					<div id="adjustCollapseFilters" class="accordion-collapse collapse" aria-labelledby="adjustHeadingFilters" data-bs-parent="#adjustFilterAccordion">
						<div class="accordion-body">
							<div class="sa-filters-row">
								<?php if ($show_book_stock_filters): ?>
									<div class="sf-field">
										<label class="sa-label" for="adjustSearchPublisher">Publisher</label>
										<select id="adjustSearchPublisher" class="form-select">
											<option value="">All Publishers</option>
											<?php foreach ($textbook_publishers as $pub): ?>
												<option value="<?php echo (int)$pub['id']; ?>"><?php echo htmlspecialchars((string)$pub['name']); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
									<div class="sf-field">
										<label class="sa-label" for="adjustSearchBoard">Board</label>
										<select id="adjustSearchBoard" class="form-select">
											<option value="">All Boards</option>
											<?php foreach ($boards as $b): ?>
												<option value="<?php echo (int)$b['id']; ?>"><?php echo htmlspecialchars((string)$b['board_name']); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
									<div class="sf-field">
										<label class="sa-label" for="adjustSearchGradeAgeType">Grade / Age</label>
										<select id="adjustSearchGradeAgeType" class="form-select">
											<option value="">Select type</option>
											<option value="grade">Grade</option>
											<option value="age">Age</option>
										</select>
									</div>
									<div class="sf-field" id="adjustGradeWrap">
										<label class="sa-label" for="adjustSearchGrade">Grade</label>
										<select id="adjustSearchGrade" class="form-select">
											<option value="">All Grades</option>
											<?php foreach ($textbook_grades as $g): ?>
												<option value="<?php echo (int)$g['id']; ?>"><?php echo htmlspecialchars((string)$g['name']); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
									<div class="sf-field" id="adjustAgeWrap" style="display:none;">
										<label class="sa-label" for="adjustSearchAge">Age</label>
										<select id="adjustSearchAge" class="form-select">
											<option value="">All Ages</option>
											<?php foreach ($textbook_ages as $a): ?>
												<option value="<?php echo (int)$a['id']; ?>"><?php echo htmlspecialchars((string)$a['name']); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
								<?php endif; ?>
								<?php if ($show_stationery_stock_filters): ?>
									<div class="sf-field">
										<label class="sa-label" for="adjustSearchCategory">Category</label>
										<select id="adjustSearchCategory" class="form-select">
											<option value="">All Categories</option>
											<?php foreach ($stationery_categories as $cat): ?>
												<option value="<?php echo (int)$cat['id']; ?>"><?php echo htmlspecialchars((string)$cat['name']); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
									<div class="sf-field">
										<label class="sa-label" for="adjustSearchBrand">Brand</label>
										<select id="adjustSearchBrand" class="form-select">
											<option value="">All Brands</option>
											<?php foreach ($stationery_brands as $br): ?>
												<option value="<?php echo (int)$br['id']; ?>"><?php echo htmlspecialchars((string)$br['name']); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
									<div class="sf-field">
										<label class="sa-label" for="adjustSearchColour">Colour</label>
										<select id="adjustSearchColour" class="form-select">
											<option value="">All Colours</option>
											<?php foreach ($stationery_colours as $cl): ?>
												<option value="<?php echo (int)$cl['id']; ?>"><?php echo htmlspecialchars((string)$cl['name']); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php endif; ?>
		</div>

		<div class="erp-table-card card mrg_bottom">
			<div class="erp-table-card-head">
				<div class="erp-table-card-title">
					<h6 class="mb-0">Selected Products <span class="sa-count" id="adjustSelectedCount">0</span></h6>
					<div class="erp-table-meta">Set qty and action, then save adjustments for the selected warehouse</div>
				</div>
			</div>
			<div class="table-responsive">
				<table class="table table-bordered table-hover align-middle erp-table mb-0">
					<thead>
						<tr>
							<th>Product</th>
							<?php if ($has_uniform_feature): ?>
								<th>Size</th>
								<th>School</th>
							<?php endif; ?>
							<th style="width:90px;">Current</th>
							<th style="width:110px;">Action</th>
							<th class="qty-col">Qty</th>
							<th>Remark</th>
							<th class="text-center" style="width:56px;"></th>
						</tr>
					</thead>
					<tbody id="adjustSelectedBody">
						<tr>
							<td colspan="<?php echo (int)$adjust_colspan; ?>">
								<div class="sa-empty">
									<strong>No products selected</strong>
									<span><?php echo $warehouse_locked ? 'Search to add items for this warehouse' : 'Select a warehouse, then search to add items'; ?></span>
								</div>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
			<div class="sa-footer-actions">
				<a href="<?php echo base_url('products/stock_management' . $back_qs); ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
				<button type="submit" class="btn btn-primary btn-sm" id="adjustSubmitBtn"><i class="isax isax-edit me-1"></i>Manual Stock Adjust</button>
			</div>
		</div>
	</form>
<?php endif; ?>
</div>

<?php if (!empty($warehouses)): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
	var selectedAdjustItems = [];
	var prefillItem = <?php echo json_encode($prefill_item); ?>;
	var hasUniformFeature = <?php echo $has_uniform_feature ? 'true' : 'false'; ?>;
	var adjustColspan = <?php echo (int)$adjust_colspan; ?>;
	var warehouseEl = document.getElementById('adjustWarehouseId');
	var warehouseHidden = document.getElementById('adjustWarehouseHidden');

	function currentWarehouseId() {
		return warehouseEl ? (parseInt(warehouseEl.value, 10) || 0) : 0;
	}

	function syncWarehouseHidden() {
		if (warehouseHidden) {
			warehouseHidden.value = String(currentWarehouseId() || '');
		}
	}

	function itemKey(item) {
		return (item.item_type || '') + '|' + (item.item_ref_id || '') + '|' + (item.variation_key || 'default');
	}

	function productMetaHtml(item) {
		var parts = [];
		var typeName = String(item.uniform_type_name || '').trim();
		var boardName = String(item.board_name || '').trim();
		var gradeName = String(item.grade_name || '').trim();
		if (typeName && typeName !== '-') parts.push(typeName);
		if (boardName && boardName !== '-') parts.push(boardName);
		if (gradeName && gradeName !== '-') parts.push(gradeName);
		if (!parts.length) return '';
		return '<span class="sa-product-meta">' + parts.join(' · ') + '</span>';
	}

	function renderSelectedAdjustItems() {
		var body = document.getElementById('adjustSelectedBody');
		var hiddenWrap = document.getElementById('adjustHiddenInputs');
		var countEl = document.getElementById('adjustSelectedCount');
		if (countEl) countEl.textContent = String(selectedAdjustItems.length);
		if (!selectedAdjustItems.length) {
			body.innerHTML = '<tr><td colspan="' + adjustColspan + '"><div class="sa-empty"><strong>No products selected</strong><span>Select a warehouse, then search to add items</span></div></td></tr>';
			hiddenWrap.innerHTML = '';
			return;
		}
		var html = '';
		var hidden = '';
		selectedAdjustItems.forEach(function(item, idx) {
			var schoolText = item.school_name || '-';
			if (item.branch_name) schoolText += ' (' + item.branch_name + ')';
			html += '<tr>' +
				'<td class="sa-product-cell">' + (item.product_name || '-') + productMetaHtml(item) + '</td>';
			if (hasUniformFeature) {
				html += '<td>' + (item.variation_key || '-') + '</td>' +
					'<td>' + schoolText + '</td>';
			}
			html += '<td>' + Math.round(Number(item.qty_available || 0)) + '</td>' +
				'<td><select class="form-select form-select-sm adj-op" data-idx="' + idx + '"><option value="add"' + (item.operation === 'add' ? ' selected' : '') + '>Add</option><option value="subtract"' + (item.operation === 'subtract' ? ' selected' : '') + '>Subtract</option></select></td>' +
				'<td class="qty-col"><input type="number" min="1" step="1" class="form-control form-control-sm adj-qty qty-input" data-idx="' + idx + '" value="' + ((item.qty !== undefined && item.qty !== null && item.qty !== '' && Number(item.qty) > 0) ? Number(item.qty) : '') + '" placeholder="Qty"></td>' +
				'<td><input type="text" class="form-control form-control-sm adj-remark" data-idx="' + idx + '" value="' + (item.remarks || '') + '" placeholder="Optional"></td>' +
				'<td class="text-center"><button type="button" class="sa-remove-btn adj-remove" data-idx="' + idx + '" title="Remove" aria-label="Remove"><i class="isax isax-trash"></i></button></td>' +
				'</tr>';
			hidden += '<input type="hidden" name="adjustments[' + idx + '][item_type]" value="' + (item.item_type || '') + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][item_ref_id]" value="' + (item.item_ref_id || '') + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][variation_key]" value="' + (item.variation_key || 'default') + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][school_id]" value="' + (item.school_id || 0) + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][branch_id]" value="' + (item.branch_id || 0) + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][operation]" value="' + (item.operation || 'add') + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][qty]" value="' + ((item.qty !== undefined && item.qty !== null && item.qty !== '' && Number(item.qty) > 0) ? Number(item.qty) : '') + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][remarks]" value="' + (item.remarks || '') + '">';
		});
		body.innerHTML = html;
		hiddenWrap.innerHTML = hidden;

		document.querySelectorAll('.adj-remove').forEach(function(btn) {
			btn.addEventListener('click', function() {
				var idx = Number(btn.getAttribute('data-idx'));
				selectedAdjustItems.splice(idx, 1);
				renderSelectedAdjustItems();
			});
		});
		document.querySelectorAll('.adj-op').forEach(function(el) {
			el.addEventListener('change', function() {
				var idx = Number(el.getAttribute('data-idx'));
				selectedAdjustItems[idx].operation = el.value;
				renderSelectedAdjustItems();
			});
		});
		document.querySelectorAll('.adj-qty').forEach(function(el) {
			el.addEventListener('input', function() {
				var idx = Number(el.getAttribute('data-idx'));
				selectedAdjustItems[idx].qty = Number(el.value || 0);
			});
		});
		document.querySelectorAll('.adj-remark').forEach(function(el) {
			el.addEventListener('input', function() {
				var idx = Number(el.getAttribute('data-idx'));
				selectedAdjustItems[idx].remarks = el.value || '';
			});
		});
	}

	function renderSuggestions(items) {
		var wrap = document.getElementById('adjustSuggestions');
		if (!items || !items.length) {
			wrap.style.display = 'none';
			wrap.innerHTML = '';
			return;
		}
		var html = '';
		items.forEach(function(item) {
			var key = itemKey(item);
			var duplicate = selectedAdjustItems.some(function(s) { return itemKey(s) === key; });
			if (duplicate) return;
			var schoolText = item.school_name || '-';
			if (item.branch_name) schoolText += ' (' + item.branch_name + ')';
			var boardText = item.board_name || '-';
			var metaBits = [];
			if (item.publisher_name) metaBits.push(item.publisher_name);
			if (item.brand_name && item.brand_name !== item.publisher_name) metaBits.push(item.brand_name);
			if (item.category_name) metaBits.push(item.category_name);
			if (item.colour_name) metaBits.push(item.colour_name);
			metaBits.push(schoolText);
			metaBits.push(boardText);
			html += '<button type="button" class="list-group-item list-group-item-action suggestion-item" ' +
				'data-item=\'' + JSON.stringify(item).replace(/'/g, '&#39;') + '\'>' +
				'<strong>' + (item.product_name || '-') + '</strong> | ' + (item.variation_key || '-') +
				' <span class="text-muted">| ' + metaBits.join(' | ') + '</span></button>';
		});
		if (!html) {
			wrap.style.display = 'none';
			wrap.innerHTML = '';
			return;
		}
		wrap.innerHTML = html;
		wrap.style.display = 'block';
		document.querySelectorAll('.suggestion-item').forEach(function(btn) {
			btn.addEventListener('click', function() {
				try {
					var item = JSON.parse((btn.getAttribute('data-item') || '{}').replace(/&#39;/g, "'"));
					if (!item.item_type || !item.item_ref_id) return;
					if (selectedAdjustItems.some(function(s) { return itemKey(s) === itemKey(item); })) return;
					item.operation = 'add';
					item.qty = '';
					item.remarks = '';
					selectedAdjustItems.push(item);
					renderSelectedAdjustItems();
					document.getElementById('adjustSearchQ').value = '';
					document.getElementById('adjustSuggestions').style.display = 'none';
				} catch (e) {}
			});
		});
	}

	function valOrEmpty(id) {
		var el = document.getElementById(id);
		return el ? (el.value || '') : '';
	}

	function syncAdjustGradeAgeVisibility() {
		var typeEl = document.getElementById('adjustSearchGradeAgeType');
		var gradeWrap = document.getElementById('adjustGradeWrap');
		var ageWrap = document.getElementById('adjustAgeWrap');
		if (!typeEl || !gradeWrap || !ageWrap) return;
		var type = typeEl.value || '';
		if (type === 'age') {
			gradeWrap.style.display = 'none';
			ageWrap.style.display = '';
			var gradeEl = document.getElementById('adjustSearchGrade');
			if (gradeEl) gradeEl.value = '';
		} else {
			gradeWrap.style.display = '';
			ageWrap.style.display = 'none';
			var ageEl = document.getElementById('adjustSearchAge');
			if (ageEl) ageEl.value = '';
		}
	}

	function searchAdjustItems() {
		var warehouseId = currentWarehouseId();
		if (warehouseId <= 0) {
			renderSuggestions([]);
			return;
		}
		var q = valOrEmpty('adjustSearchQ');
		var s = valOrEmpty('adjustSearchSchool');
		var productType = valOrEmpty('adjustSearchType');
		var publisherId = valOrEmpty('adjustSearchPublisher');
		var boardId = valOrEmpty('adjustSearchBoard');
		var gradeAgeType = valOrEmpty('adjustSearchGradeAgeType');
		var gradeId = valOrEmpty('adjustSearchGrade');
		var ageId = valOrEmpty('adjustSearchAge');
		var categoryId = valOrEmpty('adjustSearchCategory');
		var brandId = valOrEmpty('adjustSearchBrand');
		var colourId = valOrEmpty('adjustSearchColour');
		var uniformTypeId = valOrEmpty('adjustSearchUniformType');
		var gender = valOrEmpty('adjustSearchGender');
		var size = valOrEmpty('adjustSearchSize');
		var houseId = valOrEmpty('adjustSearchHouse');
		var uniformTag = valOrEmpty('adjustSearchUniformTag');
		var scopeEl = document.getElementById('adjustStockScope');
		var stockScope = scopeEl ? String(scopeEl.value || 'bookset') : 'bookset';

		var hasFilters = s !== '' || productType !== '' || publisherId !== '' || boardId !== '' || gradeAgeType !== '' ||
			gradeId !== '' || ageId !== '' || categoryId !== '' || brandId !== '' || colourId !== '' ||
			uniformTypeId !== '' || gender !== '' || size !== '' || houseId !== '' || uniformTag !== '';

		if (q.length < 2 && !hasFilters) {
			renderSuggestions([]);
			return;
		}

		var url = '<?php echo base_url('products/stock_management/search_items'); ?>' +
			'?q=' + encodeURIComponent(q) +
			'&warehouse_id=' + encodeURIComponent(warehouseId) +
			'&scope=' + encodeURIComponent(stockScope) +
			'&school_id=' + encodeURIComponent(s) +
			'&product_type=' + encodeURIComponent(productType) +
			'&publisher_id=' + encodeURIComponent(publisherId) +
			'&board_id=' + encodeURIComponent(boardId) +
			'&grade_age_type=' + encodeURIComponent(gradeAgeType) +
			'&grade_id=' + encodeURIComponent(gradeId) +
			'&age_id=' + encodeURIComponent(ageId) +
			'&category_id=' + encodeURIComponent(categoryId) +
			'&brand_id=' + encodeURIComponent(brandId) +
			'&colour_id=' + encodeURIComponent(colourId) +
			'&uniform_type_id=' + encodeURIComponent(uniformTypeId) +
			'&gender=' + encodeURIComponent(gender) +
			'&size=' + encodeURIComponent(size) +
			'&house_id=' + encodeURIComponent(houseId) +
			'&uniform_tag=' + encodeURIComponent(uniformTag);
		fetch(url)
			.then(function(r) { return r.json(); })
			.then(function(data) {
				if (!data || data.status !== 'success') {
					renderSuggestions([]);
					return;
				}
				renderSuggestions(data.items || []);
			})
			.catch(function() {
				renderSuggestions([]);
			});
	}

	function resetAdjustFilters() {
		['adjustSearchQ', 'adjustSearchType', 'adjustSearchSchool', 'adjustSearchPublisher', 'adjustSearchBoard',
			'adjustSearchGradeAgeType', 'adjustSearchGrade', 'adjustSearchAge', 'adjustSearchCategory',
			'adjustSearchBrand', 'adjustSearchColour', 'adjustSearchUniformType', 'adjustSearchGender',
			'adjustSearchSize', 'adjustSearchHouse', 'adjustSearchUniformTag'].forEach(function(id) {
			var el = document.getElementById(id);
			if (el) el.value = '';
		});
		syncAdjustGradeAgeVisibility();
		renderSuggestions([]);
	}

	document.getElementById('adjustSearchBtn').addEventListener('click', function() {
		if (currentWarehouseId() <= 0) {
			alert('Select a warehouse first.');
			if (warehouseEl) warehouseEl.focus();
			return;
		}
		searchAdjustItems();
	});

	var resetBtn = document.getElementById('adjustResetFiltersBtn');
	if (resetBtn) {
		resetBtn.addEventListener('click', function() {
			resetAdjustFilters();
		});
	}

	if (warehouseEl) {
		warehouseEl.addEventListener('change', function() {
			syncWarehouseHidden();
			selectedAdjustItems = [];
			renderSelectedAdjustItems();
			renderSuggestions([]);
			searchAdjustItems();
		});
		syncWarehouseHidden();
	}

	document.getElementById('stockAdjustForm').addEventListener('submit', function(e) {
		syncWarehouseHidden();
		if (currentWarehouseId() <= 0) {
			e.preventDefault();
			alert('Select a warehouse first.');
			if (warehouseEl) warehouseEl.focus();
			return;
		}
		if (!selectedAdjustItems.length) {
			e.preventDefault();
			alert('Please select at least one product.');
			return;
		}
		for (var i = 0; i < selectedAdjustItems.length; i++) {
			var item = selectedAdjustItems[i];
			var qty = Number(item.qty || 0);
			var current = Number(item.qty_available || 0);
			if (qty <= 0) {
				e.preventDefault();
				alert('Enter valid qty for all selected rows.');
				return;
			}
			if (item.operation === 'subtract' && qty > current) {
				e.preventDefault();
				alert('Subtract qty cannot exceed current stock for: ' + (item.product_name || 'item'));
				return;
			}
		}

		var hiddenWrap = document.getElementById('adjustHiddenInputs');
		var hidden = '';
		selectedAdjustItems.forEach(function(item, idx) {
			hidden += '<input type="hidden" name="adjustments[' + idx + '][item_type]" value="' + (item.item_type || '') + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][item_ref_id]" value="' + (item.item_ref_id || '') + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][variation_key]" value="' + (item.variation_key || 'default') + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][school_id]" value="' + (item.school_id || 0) + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][branch_id]" value="' + (item.branch_id || 0) + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][operation]" value="' + (item.operation || 'add') + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][qty]" value="' + (item.qty ? item.qty : '') + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][remarks]" value="' + (item.remarks || '') + '">';
		});
		hiddenWrap.innerHTML = hidden;
	});

	function fillSelectOptions(sel, items, valueKey, labelKey, emptyLabel, selectedValue, labelMap) {
		if (!sel) return;
		var prev = selectedValue !== undefined ? String(selectedValue) : String(sel.value || '');
		var html = '<option value="">' + (emptyLabel || 'All') + '</option>';
		(items || []).forEach(function(it) {
			var val = (typeof it === 'string') ? it : String(it[valueKey] || '');
			if (!val) return;
			var label = (typeof it === 'string')
				? (labelMap && labelMap[it] ? labelMap[it] : it)
				: String(it[labelKey] || val);
			html += '<option value="' + val.replace(/"/g, '&quot;') + '"' + (prev === val ? ' selected' : '') + '>' + label + '</option>';
		});
		sel.innerHTML = html;
		if (prev && !Array.prototype.some.call(sel.options, function(o) { return o.value === prev; })) {
			sel.value = '';
		}
	}

	var cascadeBusy = false;
	function refreshAdjustCascadeOptions(thenSearch) {
		var scopeEl = document.getElementById('adjustStockScope');
		var stockScope = scopeEl ? String(scopeEl.value || 'bookset') : 'bookset';
		var url = '<?php echo base_url('products/stock_management/filter_options'); ?>' +
			'?scope=' + encodeURIComponent(stockScope) +
			'&school_id=' + encodeURIComponent(valOrEmpty('adjustSearchSchool')) +
			'&board_id=' + encodeURIComponent(valOrEmpty('adjustSearchBoard')) +
			'&publisher_id=' + encodeURIComponent(valOrEmpty('adjustSearchPublisher')) +
			'&uniform_type_id=' + encodeURIComponent(valOrEmpty('adjustSearchUniformType')) +
			'&gender=' + encodeURIComponent(valOrEmpty('adjustSearchGender')) +
			'&size=' + encodeURIComponent(valOrEmpty('adjustSearchSize')) +
			'&house_id=' + encodeURIComponent(valOrEmpty('adjustSearchHouse')) +
			'&uniform_tag=' + encodeURIComponent(valOrEmpty('adjustSearchUniformTag')) +
			'&product_type=' + encodeURIComponent(valOrEmpty('adjustSearchType')) +
			'&category_id=' + encodeURIComponent(valOrEmpty('adjustSearchCategory')) +
			'&brand_id=' + encodeURIComponent(valOrEmpty('adjustSearchBrand')) +
			'&colour_id=' + encodeURIComponent(valOrEmpty('adjustSearchColour'));
		cascadeBusy = true;
		fetch(url)
			.then(function(r) { return r.json(); })
			.then(function(data) {
				if (!data || data.status !== 'success' || !data.options) return;
				var o = data.options;
				fillSelectOptions(document.getElementById('adjustSearchSchool'), o.schools, 'id', 'school_name', 'All Schools');
				fillSelectOptions(document.getElementById('adjustSearchBoard'), o.boards, 'id', 'board_name', 'All Boards');
				fillSelectOptions(document.getElementById('adjustSearchPublisher'), o.publishers, 'id', 'name', 'All Publishers');
				fillSelectOptions(document.getElementById('adjustSearchUniformType'), o.uniform_types, 'id', 'name', 'All Types');
				fillSelectOptions(document.getElementById('adjustSearchSize'), o.sizes, 'name', 'name', 'All Sizes');
				fillSelectOptions(document.getElementById('adjustSearchHouse'), o.houses, 'id', 'name', 'All Houses');
				fillSelectOptions(document.getElementById('adjustSearchCategory'), o.categories, 'id', 'name', 'All Categories');
				fillSelectOptions(document.getElementById('adjustSearchBrand'), o.brands, 'id', 'name', 'All Brands');
				fillSelectOptions(document.getElementById('adjustSearchColour'), o.colours, 'id', 'name', 'All Colours');
				fillSelectOptions(document.getElementById('adjustSearchGender'), o.genders || [], null, null, 'All Genders', undefined, {
					male: 'Male', female: 'Female', unisex: 'Unisex'
				});
				fillSelectOptions(document.getElementById('adjustSearchUniformTag'), o.uniform_tags || [], null, null, 'All Tags', undefined, {
					regular: 'Regular', PT: 'PT Uniform'
				});
			})
			.catch(function() {})
			.finally(function() {
				cascadeBusy = false;
				if (thenSearch) searchAdjustItems();
			});
	}

	document.getElementById('adjustSearchQ').addEventListener('input', function() {
		searchAdjustItems();
	});
	['adjustSearchSchool', 'adjustSearchType', 'adjustSearchPublisher', 'adjustSearchBoard',
		'adjustSearchGrade', 'adjustSearchAge', 'adjustSearchCategory', 'adjustSearchBrand',
		'adjustSearchColour', 'adjustSearchUniformType', 'adjustSearchGender', 'adjustSearchSize',
		'adjustSearchHouse', 'adjustSearchUniformTag'].forEach(function(id) {
		var el = document.getElementById(id);
		if (el) {
			el.addEventListener('change', function() {
				if (cascadeBusy) return;
				refreshAdjustCascadeOptions(true);
			});
		}
	});
	var gradeAgeTypeEl = document.getElementById('adjustSearchGradeAgeType');
	if (gradeAgeTypeEl) {
		gradeAgeTypeEl.addEventListener('change', function() {
			syncAdjustGradeAgeVisibility();
			searchAdjustItems();
		});
		syncAdjustGradeAgeVisibility();
	}

	document.addEventListener('click', function(e) {
		var wrap = document.getElementById('adjustSuggestions');
		var searchField = document.querySelector('.stock-update-page .erp-filter-field.is-search');
		if (!wrap || !searchField) return;
		if (!searchField.contains(e.target)) {
			wrap.style.display = 'none';
		}
	});

	if (prefillItem && prefillItem.item_type && prefillItem.item_ref_id) {
		prefillItem.operation = prefillItem.operation || 'add';
		prefillItem.qty = '';
		prefillItem.remarks = prefillItem.remarks || '';
		selectedAdjustItems.push(prefillItem);
	}
	renderSelectedAdjustItems();
});
</script>
<?php endif; ?>
