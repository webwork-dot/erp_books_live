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
	$prefill_item = isset($prefill_item) && is_array($prefill_item) ? $prefill_item : null;
	$adjust_colspan = $has_uniform_feature ? 9 : 7;
?>
<div class="d-flex align-items-center gap-2 mb-2">
	<a href="<?php echo base_url('products/stock_management'); ?>" class="stock-back-btn" title="Back" aria-label="Back">
		<i class="isax isax-arrow-left-2"></i>
	</a>
	<div>
		<h6 class="mb-0">Adjust Stock</h6>
		<small class="text-muted">Search products, set quantity, then save</small>
	</div>
</div>

<style>
.stock-back-btn {
	width: 32px;
	height: 32px;
	border-radius: 50%;
	border: 1px solid #cbd5e1;
	background: #fff;
	color: #334155;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	text-decoration: none;
	flex-shrink: 0;
	line-height: 1;
	font-size: 0.95rem;
}
.stock-back-btn:hover {
	background: #f8fafc;
	color: #0f172a;
	border-color: #94a3b8;
}
.stock-update-page .sa-panel {
	background: #fff;
	border: 1px solid #d8e0ea;
	border-radius: 6px;
	padding: 0.4rem 0.55rem;
	margin-bottom: 0.5rem;
}
.stock-update-page .sa-panel-title {
	font-size: 0.65rem;
	font-weight: 650;
	letter-spacing: 0.04em;
	text-transform: uppercase;
	color: #64748b;
	margin-bottom: 0.25rem;
}
.stock-update-page .sa-label {
	display: block;
	font-size: 0.68rem;
	font-weight: 600;
	color: #475569;
	margin-bottom: 0.05rem;
	line-height: 1.15;
}
.stock-update-page .sa-panel .form-control,
.stock-update-page .sa-panel .form-select {
	border-color: #d8e0ea;
	height: 30px;
	min-height: 30px;
	padding: 0.15rem 0.45rem;
	font-size: 0.78rem;
	line-height: 1.2;
}
.stock-update-page .sa-panel .form-control:focus,
.stock-update-page .sa-panel .form-select:focus {
	border-color: #94a3b8;
	box-shadow: 0 0 0 0.12rem rgba(100, 116, 139, 0.12);
}
.stock-update-page .sa-search-row {
	display: flex;
	flex-wrap: wrap;
	align-items: flex-end;
	gap: 0.35rem 0.45rem;
}
.stock-update-page .sa-search-field {
	flex: 1 1 220px;
	min-width: 0;
	position: relative;
}
.stock-update-page #adjustSearchBtn {
	height: 30px;
	min-height: 30px;
	padding: 0 0.75rem;
	font-size: 0.75rem;
	font-weight: 600;
	line-height: 1;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	box-sizing: border-box;
}
.stock-update-page .sa-filters-accordion {
	margin-top: 0.35rem;
	border: 1px solid #e2e8f0;
	border-radius: 6px;
	overflow: hidden;
}
.stock-update-page .sa-filters-accordion .accordion-item {
	border: 0;
	background: transparent;
}
.stock-update-page .sa-filters-accordion .accordion-button {
	padding: 0.35rem 0.55rem;
	font-size: 0.75rem;
	font-weight: 650;
	color: #334155;
	background: #f8fafc;
	box-shadow: none;
}
.stock-update-page .sa-filters-accordion .accordion-button:not(.collapsed) {
	background: #f1f5f9;
	color: #0f172a;
	box-shadow: none;
}
.stock-update-page .sa-filters-accordion .accordion-button:focus {
	box-shadow: none;
	border-color: transparent;
}
.stock-update-page .sa-filters-accordion .accordion-button::after {
	width: 0.75rem;
	height: 0.75rem;
	background-size: 0.75rem;
}
.stock-update-page .sa-filters-accordion .accordion-body {
	padding: 0.4rem 0.5rem 0.45rem;
	background: #fff;
	border-top: 1px solid #eef2f7;
}
.stock-update-page .sa-filters-row {
	display: flex;
	flex-wrap: nowrap;
	align-items: flex-end;
	gap: 0.3rem 0.35rem;
	overflow-x: auto;
	padding-bottom: 0.1rem;
}
.stock-update-page .sa-filters-row .sf-field {
	display: flex;
	flex-direction: column;
	min-width: 0;
	flex: 1 1 0;
}
.stock-update-page .sa-filters-row .sf-field select {
	min-width: 90px;
}
.stock-update-page .sa-filters-row .sf-school { min-width: 110px; }
.stock-update-page .sa-filters-row .sf-pub { min-width: 110px; }
.stock-update-page .sa-filters-row .sf-board { min-width: 90px; }
.stock-update-page .sa-filters-row .sf-gat { min-width: 95px; }
.stock-update-page .sa-filters-row .sf-grade,
.stock-update-page .sa-filters-row .sf-age { min-width: 95px; }
.stock-update-page .sa-filters-row .sf-cat,
.stock-update-page .sa-filters-row .sf-brand,
.stock-update-page .sa-filters-row .sf-colour { min-width: 100px; }
.stock-update-page #adjustSuggestions {
	border-radius: 6px;
	overflow: hidden;
	border: 1px solid #d8e0ea;
	margin-top: 2px;
}
.stock-update-page #adjustSuggestions .list-group-item {
	border: 0;
	border-bottom: 1px solid #eef2f7;
	padding: 0.3rem 0.5rem;
	font-size: 0.75rem;
}
.stock-update-page #adjustSuggestions .list-group-item:last-child {
	border-bottom: 0;
}
.stock-update-page .sa-selected-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.5rem;
	margin-bottom: 0.3rem;
}
.stock-update-page .sa-selected-head h6 {
	margin: 0;
	font-size: 0.8rem;
	font-weight: 650;
	color: #0f172a;
}
.stock-update-page .sa-count {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	min-width: 1.2rem;
	height: 1.2rem;
	padding: 0 0.3rem;
	border-radius: 999px;
	background: #e8eef8;
	color: #1e3a8a;
	font-size: 0.65rem;
	font-weight: 700;
}
.stock-update-page .sa-table-wrap {
	border: 1px solid #d8e0ea;
	border-radius: 6px;
	overflow: auto;
	background: #fff;
	max-height: min(58vh, 480px);
}
.stock-update-page .sa-table-wrap .table {
	min-width: <?php echo $has_uniform_feature ? '780' : '640'; ?>px;
	margin-bottom: 0;
	border-collapse: collapse;
}
.stock-update-page .sa-table-wrap thead th {
	position: sticky;
	top: 0;
	z-index: 1;
	background: var(--vendor-sidebar-bg, var(--vendor-primary, #1e293b)) !important;
	color: #fff !important;
	font-size: 0.65rem;
	font-weight: 650;
	text-transform: uppercase;
	letter-spacing: 0.03em;
	border-color: #c5d0de !important;
	white-space: nowrap;
	padding: 0.28rem 0.4rem !important;
}
.stock-update-page .sa-table-wrap td {
	vertical-align: middle;
	font-size: 0.75rem;
	padding: 0.25rem 0.4rem !important;
	border-color: #c5d0de !important;
	white-space: nowrap;
}
.stock-update-page .sa-product-cell {
	white-space: normal !important;
	min-width: 140px;
	max-width: 220px;
	line-height: 1.2;
}
.stock-update-page .sa-product-meta {
	display: block;
	font-size: 0.65rem;
	color: #64748b;
	line-height: 1.25;
	margin-top: 0.1rem;
}
.stock-update-page .sa-empty {
	padding: 0.9rem 0.6rem;
	text-align: center;
	color: #94a3b8;
	font-size: 0.78rem;
}
.stock-update-page .sa-empty strong {
	display: block;
	color: #64748b;
	margin-bottom: 0.1rem;
}
.stock-update-page .qty-col {
	min-width: 64px;
	width: 64px;
}
.stock-update-page .qty-input {
	min-width: 56px;
	width: 56px;
}
.stock-update-page .sa-actions {
	display: flex;
	justify-content: flex-end;
	gap: 0.35rem;
	flex-wrap: wrap;
	margin-top: 0.45rem;
}
.stock-update-page .sa-actions .btn {
	min-width: 90px;
	font-weight: 600;
	padding: 0.2rem 0.65rem;
	font-size: 0.75rem;
}
.stock-update-page .alert {
	padding: 0.35rem 0.6rem;
	margin-bottom: 0.5rem;
	font-size: 0.8rem;
}
</style>

<div class="stock-update-page">
	<form id="stockAdjustForm" method="post" action="<?php echo base_url('products/stock_management/adjust_bulk'); ?>">
		<div id="adjustHiddenInputs"></div>

		<div class="sa-panel">
			<div class="sa-panel-title">Find products</div>
			<div class="sa-search-row">
				<div class="sa-search-field">
					<label class="sa-label" for="adjustSearchQ">Search</label>
					<input type="text" class="form-control form-control-sm" id="adjustSearchQ" placeholder="Product name, size, school..." autocomplete="off">
					<div id="adjustSuggestions" class="list-group position-absolute w-100 shadow-sm" style="z-index:1056; display:none; max-height:200px; overflow:auto;"></div>
				</div>
				<button type="button" class="btn btn-primary btn-sm" id="adjustSearchBtn">Search</button>
			</div>

			<div class="accordion sa-filters-accordion" id="adjustFilterAccordion">
				<div class="accordion-item">
					<h2 class="accordion-header" id="adjustHeadingFilters">
						<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#adjustCollapseFilters" aria-expanded="false" aria-controls="adjustCollapseFilters">
							<i class="isax isax-filter me-1"></i> Additional Filters
						</button>
					</h2>
					<div id="adjustCollapseFilters" class="accordion-collapse collapse" aria-labelledby="adjustHeadingFilters" data-bs-parent="#adjustFilterAccordion">
						<div class="accordion-body">
							<div class="sa-filters-row">
								<div class="sf-field sf-school">
									<label class="sa-label" for="adjustSearchType">Type</label>
									<select id="adjustSearchType" class="form-select form-select-sm">
										<option value="">All Types</option>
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
										<?php if ($show_uniform_stock_filters): ?>
											<option value="uniform">Uniform</option>
										<?php endif; ?>
										<?php if ($show_shoe_stock_filters): ?>
											<option value="shoe">Shoe</option>
										<?php endif; ?>
									</select>
								</div>
								<div class="sf-field sf-school">
									<label class="sa-label" for="adjustSearchSchool">School</label>
									<select id="adjustSearchSchool" class="form-select form-select-sm">
										<option value="">All Schools</option>
										<?php foreach ($schools as $s): ?>
											<option value="<?php echo (int)$s['id']; ?>"><?php echo htmlspecialchars((string)$s['school_name']); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<?php if ($show_book_stock_filters): ?>
									<div class="sf-field sf-pub">
										<label class="sa-label" for="adjustSearchPublisher">Publisher</label>
										<select id="adjustSearchPublisher" class="form-select form-select-sm">
											<option value="">All Publishers</option>
											<?php foreach ($textbook_publishers as $pub): ?>
												<option value="<?php echo (int)$pub['id']; ?>"><?php echo htmlspecialchars((string)$pub['name']); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
									<div class="sf-field sf-board">
										<label class="sa-label" for="adjustSearchBoard">Board</label>
										<select id="adjustSearchBoard" class="form-select form-select-sm">
											<option value="">All Boards</option>
											<?php foreach ($boards as $b): ?>
												<option value="<?php echo (int)$b['id']; ?>"><?php echo htmlspecialchars((string)$b['board_name']); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
									<div class="sf-field sf-gat">
										<label class="sa-label" for="adjustSearchGradeAgeType">Grade / Age</label>
										<select id="adjustSearchGradeAgeType" class="form-select form-select-sm">
											<option value="">Select type</option>
											<option value="grade">Grade</option>
											<option value="age">Age</option>
										</select>
									</div>
									<div class="sf-field sf-grade" id="adjustGradeWrap">
										<label class="sa-label" for="adjustSearchGrade">Grade</label>
										<select id="adjustSearchGrade" class="form-select form-select-sm">
											<option value="">All Grades</option>
											<?php foreach ($textbook_grades as $g): ?>
												<option value="<?php echo (int)$g['id']; ?>"><?php echo htmlspecialchars((string)$g['name']); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
									<div class="sf-field sf-age" id="adjustAgeWrap" style="display:none;">
										<label class="sa-label" for="adjustSearchAge">Age</label>
										<select id="adjustSearchAge" class="form-select form-select-sm">
											<option value="">All Ages</option>
											<?php foreach ($textbook_ages as $a): ?>
												<option value="<?php echo (int)$a['id']; ?>"><?php echo htmlspecialchars((string)$a['name']); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
								<?php endif; ?>
								<?php if ($show_stationery_stock_filters): ?>
									<div class="sf-field sf-cat">
										<label class="sa-label" for="adjustSearchCategory">Category</label>
										<select id="adjustSearchCategory" class="form-select form-select-sm">
											<option value="">All Categories</option>
											<?php foreach ($stationery_categories as $cat): ?>
												<option value="<?php echo (int)$cat['id']; ?>"><?php echo htmlspecialchars((string)$cat['name']); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
									<div class="sf-field sf-brand">
										<label class="sa-label" for="adjustSearchBrand">Brand</label>
										<select id="adjustSearchBrand" class="form-select form-select-sm">
											<option value="">All Brands</option>
											<?php foreach ($stationery_brands as $br): ?>
												<option value="<?php echo (int)$br['id']; ?>"><?php echo htmlspecialchars((string)$br['name']); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
									<div class="sf-field sf-colour">
										<label class="sa-label" for="adjustSearchColour">Colour</label>
										<select id="adjustSearchColour" class="form-select form-select-sm">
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
		</div>

		<div class="sa-panel mb-0">
			<div class="sa-selected-head">
				<h6>Selected products</h6>
				<span class="sa-count" id="adjustSelectedCount">0</span>
			</div>
			<div class="sa-table-wrap">
				<table class="table table-sm table-bordered align-middle mb-0">
					<thead>
						<tr>
							<th>Product</th>
							<?php if ($has_uniform_feature): ?>
								<th>Size</th>
								<th>School</th>
							<?php endif; ?>
							<th>Current</th>
							<th>Action</th>
							<th class="qty-col">Qty</th>
							<th>Remark</th>
							<th></th>
						</tr>
					</thead>
					<tbody id="adjustSelectedBody">
						<tr>
							<td colspan="<?php echo (int)$adjust_colspan; ?>">
								<div class="sa-empty">
									<strong>No products selected</strong>
									<span>Use search or filters above to add items</span>
								</div>
							</td>
						</tr>
					</tbody>
				</table>
			</div>

			<div class="sa-actions">
				<a href="<?php echo base_url('products/stock_management'); ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
				<button type="submit" class="btn btn-primary btn-sm" id="adjustSubmitBtn">Adjust Stock</button>
			</div>
		</div>
	</form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var selectedAdjustItems = [];
	var prefillItem = <?php echo json_encode($prefill_item); ?>;
	var hasUniformFeature = <?php echo $has_uniform_feature ? 'true' : 'false'; ?>;
	var adjustColspan = <?php echo (int)$adjust_colspan; ?>;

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
			body.innerHTML = '<tr><td colspan="' + adjustColspan + '"><div class="sa-empty"><strong>No products selected</strong><span>Use search or filters above to add items</span></div></td></tr>';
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
				'<td class="qty-col"><input type="number" min="1" step="1" class="form-control form-control-sm adj-qty qty-input" data-idx="' + idx + '" value="' + (item.qty || 1) + '"></td>' +
				'<td><input type="text" class="form-control form-control-sm adj-remark" data-idx="' + idx + '" value="' + (item.remarks || '') + '" placeholder="Optional"></td>' +
				'<td><button type="button" class="btn btn-sm btn-outline-danger adj-remove py-0 px-1" data-idx="' + idx + '" title="Remove">&times;</button></td>' +
				'</tr>';
			hidden += '<input type="hidden" name="adjustments[' + idx + '][item_type]" value="' + (item.item_type || '') + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][item_ref_id]" value="' + (item.item_ref_id || '') + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][variation_key]" value="' + (item.variation_key || 'default') + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][school_id]" value="' + (item.school_id || 0) + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][branch_id]" value="' + (item.branch_id || 0) + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][operation]" value="' + (item.operation || 'add') + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][qty]" value="' + (item.qty || 1) + '">' +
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
					item.qty = 1;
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

		var hasFilters = s !== '' || productType !== '' || publisherId !== '' || boardId !== '' || gradeAgeType !== '' ||
			gradeId !== '' || ageId !== '' || categoryId !== '' || brandId !== '' || colourId !== '';

		if (q.length < 2 && !hasFilters) {
			renderSuggestions([]);
			return;
		}

		var url = '<?php echo base_url('products/stock_management/search_items'); ?>' +
			'?q=' + encodeURIComponent(q) +
			'&school_id=' + encodeURIComponent(s) +
			'&product_type=' + encodeURIComponent(productType) +
			'&publisher_id=' + encodeURIComponent(publisherId) +
			'&board_id=' + encodeURIComponent(boardId) +
			'&grade_age_type=' + encodeURIComponent(gradeAgeType) +
			'&grade_id=' + encodeURIComponent(gradeId) +
			'&age_id=' + encodeURIComponent(ageId) +
			'&category_id=' + encodeURIComponent(categoryId) +
			'&brand_id=' + encodeURIComponent(brandId) +
			'&colour_id=' + encodeURIComponent(colourId);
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

	document.getElementById('adjustSearchBtn').addEventListener('click', function() {
		searchAdjustItems();
	});

	document.getElementById('stockAdjustForm').addEventListener('submit', function(e) {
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
				'<input type="hidden" name="adjustments[' + idx + '][qty]" value="' + (item.qty || 1) + '">' +
				'<input type="hidden" name="adjustments[' + idx + '][remarks]" value="' + (item.remarks || '') + '">';
		});
		hiddenWrap.innerHTML = hidden;
	});

	document.getElementById('adjustSearchQ').addEventListener('input', function() {
		searchAdjustItems();
	});
	document.getElementById('adjustSearchSchool').addEventListener('change', function() {
		searchAdjustItems();
	});
	['adjustSearchPublisher', 'adjustSearchBoard', 'adjustSearchGrade', 'adjustSearchAge',
		'adjustSearchCategory', 'adjustSearchBrand', 'adjustSearchColour'].forEach(function(id) {
		var el = document.getElementById(id);
		if (el) el.addEventListener('change', function() { searchAdjustItems(); });
	});
	var gradeAgeTypeEl = document.getElementById('adjustSearchGradeAgeType');
	if (gradeAgeTypeEl) {
		gradeAgeTypeEl.addEventListener('change', function() {
			syncAdjustGradeAgeVisibility();
			searchAdjustItems();
		});
		syncAdjustGradeAgeVisibility();
	}

	if (prefillItem && prefillItem.item_type && prefillItem.item_ref_id) {
		prefillItem.operation = prefillItem.operation || 'add';
		prefillItem.qty = prefillItem.qty || 1;
		prefillItem.remarks = prefillItem.remarks || '';
		selectedAdjustItems.push(prefillItem);
	}
	renderSelectedAdjustItems();
});
</script>
