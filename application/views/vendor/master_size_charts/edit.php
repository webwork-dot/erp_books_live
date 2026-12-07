<?php
$kind_q = !empty($kind_query) ? $kind_query : 'kind=uniform';
$is_shoe = (!empty($product_kind) && $product_kind === 'shoe');
$kind_label = $is_shoe ? 'Shoe' : 'Uniform';
$page_heading = !empty($page_title) ? $page_title : ('Edit ' . $kind_label . ' Size Guide');
$quick_columns = $is_shoe
	? array('Length (cm)', 'Width (cm)', 'Insole (cm)', 'Heel (cm)')
	: array('Chest (in)', 'Waist (in)', 'Length (in)', 'Shoulder (in)', 'Sleeve (in)', 'Hip (in)');
$quick_sizes = $is_shoe
	? array('6', '7', '8', '9', '10', '11')
	: array('XS', 'S', 'M', 'L', 'XL', 'XXL');
?>
<div class="msc-form-page">
	<div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-3">
		<div>
			<a href="<?php echo base_url('master-size-charts?' . $kind_q); ?>" class="text-muted text-decoration-none d-inline-flex align-items-center mb-1 fs-13">
				<i class="isax isax-arrow-left me-1"></i> Back to <?php echo htmlspecialchars($kind_label); ?> Size Guides
			</a>
			<div class="d-flex align-items-center gap-2 flex-wrap">
				<h4 class="mb-0 fw-semibold"><?php echo htmlspecialchars($page_heading); ?></h4>
				<span class="badge rounded-pill msc-kind-badge"><?php echo htmlspecialchars($kind_label); ?></span>
			</div>
			<p class="text-muted mb-0 mt-1 fs-13">Name the guide, add measurement columns, then fill sizes in the table.</p>
		</div>
	</div>

	<form id="master-size-chart-form" method="post" action="<?php echo base_url('master-size-charts/edit/' . (int) $chart['id'] . '?' . $kind_q); ?>">
		<input type="hidden"
			name="<?php echo $this->security->get_csrf_token_name(); ?>"
			value="<?php echo $this->security->get_csrf_hash(); ?>">
		<input type="hidden" name="kind" value="<?php echo htmlspecialchars(!empty($product_kind) ? $product_kind : 'uniform'); ?>">
		<input type="hidden" name="chart_data" id="chart-data-json" value="">

		<div class="card border-0 shadow-sm mb-3">
			<div class="card-header bg-white border-bottom py-3">
				<div class="d-flex align-items-center gap-2">
					<span class="msc-step-num">1</span>
					<div>
						<h6 class="mb-0 fw-semibold">Guide details</h6>
						<small class="text-muted">Shown on product pages when this guide is selected</small>
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="row g-3">
					<div class="col-lg-8">
						<label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
						<input type="text" name="chart_name" class="form-control"
							placeholder="<?php echo $is_shoe ? 'e.g. Boys School Shoe Guide' : 'e.g. Boys Shirt Size Guide'; ?>"
							required value="<?php echo set_value('chart_name', $chart['name'] ?? ''); ?>">
						<?php echo form_error('chart_name', '<small class="text-danger d-block mt-1">', '</small>'); ?>
					</div>
					<div class="col-lg-4">
						<label class="form-label fw-semibold">Status</label>
						<select name="status" class="form-select">
							<option value="active" <?php echo set_select('status', 'active', ($chart['status'] ?? '') === 'active'); ?>>Active</option>
							<option value="inactive" <?php echo set_select('status', 'inactive', ($chart['status'] ?? '') === 'inactive'); ?>>Inactive</option>
						</select>
					</div>
				</div>

				<?php if (!empty($images)): ?>
					<div class="msc-legacy-images mt-4 pt-3 border-top">
						<label class="form-label fw-semibold text-danger d-flex align-items-center mb-2">
							<i class="isax isax-image me-2"></i> Legacy Size Chart Images
						</label>
						<div class="row g-2">
							<?php foreach ($images as $img): ?>
								<div class="col-6 col-md-3">
									<div class="border rounded p-1 bg-white">
										<?php
										$msc_stored = trim($img['image_path']);
										if (strpos($msc_stored, 'http://') === 0 || strpos($msc_stored, 'https://') === 0) {
											$msc_img_url = $msc_stored;
										} else {
											$msc_img_url = get_vendor_domain_url() . '/' . ltrim($msc_stored, '/');
										}
										?>
										<img src="<?php echo htmlspecialchars($msc_img_url, ENT_QUOTES, 'UTF-8'); ?>"
											alt="" class="img-fluid rounded" style="max-height: 120px; width: 100%; object-fit: cover;">
										<div class="form-check mt-1">
											<input class="form-check-input" type="checkbox" name="remove_image_ids[]" value="<?php echo (int) $img['id']; ?>" id="rm_<?php echo (int) $img['id']; ?>">
											<label class="form-check-label small fw-semibold text-muted" for="rm_<?php echo (int) $img['id']; ?>">Remove</label>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
						<small class="text-muted d-block mt-2">
							<i class="isax isax-info-circle me-1"></i> Legacy images. Once a table is saved, the storefront prefers the table. Tick Remove and Save to delete.
						</small>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="card border-0 shadow-sm mb-3">
			<div class="card-header bg-white border-bottom py-3">
				<div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
					<div class="d-flex align-items-center gap-2">
						<span class="msc-step-num">2</span>
						<div>
							<h6 class="mb-0 fw-semibold">Table builder</h6>
							<small class="text-muted">Columns = measurements · Rows = sizes</small>
						</div>
					</div>
					<div class="d-flex align-items-center gap-2">
						<span class="msc-stat" id="msc-col-count"><strong>0</strong> columns</span>
						<span class="msc-stat" id="msc-row-count"><strong>0</strong> sizes</span>
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="row g-3 mb-3">
					<div class="col-lg-6">
						<div class="msc-tool-panel h-100">
							<div class="msc-tool-title">
								<span class="msc-mini-step">A</span>
								Add measurement columns
							</div>
							<div class="input-group mb-2">
								<input type="text" id="new-column-input" class="form-control"
									placeholder="e.g. Chest (in), Length (in)">
								<button class="btn btn-primary" type="button" id="add-column-btn">
									<i class="isax isax-add me-1"></i> Add
								</button>
							</div>
							<div class="msc-chip-row" id="quick-column-chips">
								<?php foreach ($quick_columns as $qc): ?>
									<button type="button" class="msc-chip" data-quick-col="<?php echo htmlspecialchars($qc); ?>">
										+ <?php echo htmlspecialchars($qc); ?>
									</button>
								<?php endforeach; ?>
							</div>
							<small class="text-muted d-block mt-2">Comma-separate multiple columns, or tap a quick add.</small>
						</div>
					</div>
					<div class="col-lg-6">
						<div class="msc-tool-panel h-100">
							<div class="msc-tool-title">
								<span class="msc-mini-step">B</span>
								Add size rows
							</div>
							<div class="row g-2 mb-2">
								<div class="col-8">
									<select id="import-chart-select" class="form-select">
										<option value="">Load sizes from a size chart…</option>
										<?php
										$charts_processed = array();
										if (!empty($all_sizes_grouped)):
											foreach ($all_sizes_grouped as $item):
												if (in_array($item['chart_id'], $charts_processed, true)) continue;
												$charts_processed[] = $item['chart_id'];
												?>
												<option value="<?php echo htmlspecialchars($item['chart_id']); ?>">
													<?php echo htmlspecialchars($item['chart_name']); ?>
												</option>
												<?php
											endforeach;
										endif;
										?>
									</select>
								</div>
								<div class="col-4">
									<button class="btn btn-outline-primary w-100" type="button" id="import-chart-btn">
										<i class="isax isax-import me-1"></i> Load
									</button>
								</div>
							</div>
							<div class="input-group mb-2">
								<input type="text" id="new-row-input" class="form-control"
									placeholder="<?php echo $is_shoe ? 'e.g. 6, 7, 8' : 'e.g. S, M, L, XL'; ?>">
								<button class="btn btn-outline-secondary" type="button" id="add-row-btn">
									<i class="isax isax-add me-1"></i> Add
								</button>
							</div>
							<div class="msc-chip-row" id="quick-size-chips">
								<?php foreach ($quick_sizes as $qs): ?>
									<button type="button" class="msc-chip msc-chip-muted" data-quick-size="<?php echo htmlspecialchars($qs); ?>">
										+ <?php echo htmlspecialchars($qs); ?>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				</div>

				<div class="msc-table-shell">
					<div class="msc-table-toolbar">
						<span class="text-muted fs-13">
							<i class="isax isax-info-circle me-1"></i>
							Drag rows to reorder. Click a cell to enter measurements.
						</span>
					</div>
					<div class="table-responsive">
						<table class="table table-bordered align-middle mb-0" id="size-chart-table">
							<thead>
								<tr id="table-header-row">
									<th style="width: 44px;" class="text-center msc-th-sticky"></th>
									<th style="min-width: 120px;" class="msc-th-sticky">Size</th>
									<th style="width: 72px;" class="text-center msc-th-sticky">Action</th>
								</tr>
							</thead>
							<tbody id="table-body">
								<tr id="no-rows-alert">
									<td colspan="3" class="text-center py-5">
										<div class="msc-empty">
											<div class="msc-empty-icon"><i class="isax isax-grid-3"></i></div>
											<div class="fw-semibold mb-1">Your size table is empty</div>
											<div class="text-muted fs-13">Add columns in step A, then add sizes in step B to start filling values.</div>
										</div>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>

		<div class="msc-form-actions">
			<a href="<?php echo base_url('master-size-charts?' . $kind_q); ?>" class="btn btn-outline-secondary px-4">Cancel</a>
			<button type="submit" class="btn btn-primary px-4">
				<i class="isax isax-tick-circle me-1"></i> Update Size Guide
			</button>
		</div>
	</form>
</div>

<style>
.msc-form-page { max-width: 1100px; }
.msc-kind-badge {
	background: #eef2ff;
	color: #3730a3;
	font-weight: 600;
	font-size: 12px;
	padding: 0.35rem 0.7rem;
}
.msc-step-num {
	width: 28px;
	height: 28px;
	border-radius: 50%;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	background: #0d6efd;
	color: #fff;
	font-size: 13px;
	font-weight: 700;
	flex-shrink: 0;
}
.msc-mini-step {
	width: 22px;
	height: 22px;
	border-radius: 6px;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	background: #e8f1ff;
	color: #0d6efd;
	font-size: 11px;
	font-weight: 700;
	margin-right: 6px;
}
.msc-stat {
	background: #f8fafc;
	border: 1px solid #e2e8f0;
	border-radius: 999px;
	padding: 0.25rem 0.7rem;
	font-size: 12px;
	color: #64748b;
}
.msc-stat strong { color: #0f172a; }
.msc-tool-panel {
	background: #f8fafc;
	border: 1px solid #e2e8f0;
	border-radius: 12px;
	padding: 1rem;
}
.msc-tool-title {
	display: flex;
	align-items: center;
	font-weight: 600;
	margin-bottom: 0.75rem;
	color: #0f172a;
}
.msc-chip-row {
	display: flex;
	flex-wrap: wrap;
	gap: 0.4rem;
}
.msc-chip {
	border: 1px dashed #94a3b8;
	background: #fff;
	color: #334155;
	border-radius: 999px;
	padding: 0.2rem 0.65rem;
	font-size: 12px;
	line-height: 1.4;
	cursor: pointer;
	transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}
.msc-chip:hover {
	background: #eff6ff;
	border-color: #0d6efd;
	color: #0d6efd;
}
.msc-chip.is-used {
	opacity: 0.45;
	pointer-events: none;
	text-decoration: line-through;
}
.msc-chip-muted {
	border-style: solid;
	border-color: #cbd5e1;
}
.msc-table-shell {
	border: 1px solid #e2e8f0;
	border-radius: 12px;
	overflow: hidden;
	background: #fff;
}
.msc-table-toolbar {
	padding: 0.65rem 1rem;
	background: #f8fafc;
	border-bottom: 1px solid #e2e8f0;
}
#size-chart-table {
	margin-bottom: 0;
}
#size-chart-table thead th {
	background: #f1f5f9;
	font-size: 12px;
	text-transform: uppercase;
	letter-spacing: 0.03em;
	color: #475569;
	border-color: #e2e8f0;
	padding: 0.7rem 0.75rem;
	white-space: nowrap;
}
#size-chart-table td {
	padding: 0.45rem 0.6rem;
	border-color: #e2e8f0;
	background: #fff;
}
#size-chart-table .form-control-sm {
	border-color: #e2e8f0;
	min-height: 34px;
}
#size-chart-table .form-control-sm:focus {
	border-color: #0d6efd;
	box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.15);
}
.column-header-container {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 6px;
}
.column-header-container span {
	font-weight: 600;
	text-transform: none;
	letter-spacing: 0;
	font-size: 13px;
	color: #0f172a;
}
.btn-delete-col {
	padding: 2px 5px;
	font-size: 10px;
	border: none;
	background: transparent;
	color: #dc3545;
	border-radius: 4px;
	cursor: pointer;
}
.btn-delete-col:hover {
	background: rgba(220, 53, 69, 0.1);
}
.draggable-row {
	transition: opacity 0.15s ease-in-out, background-color 0.15s ease;
}
.draggable-row.drag-over {
	border-top: 2px solid #0d6efd !important;
	background-color: rgba(13, 110, 253, 0.05) !important;
}
.draggable-row:hover td {
	background: #f8fafc;
}
.drag-handle {
	cursor: grab;
	color: #94a3b8;
}
.drag-handle:active {
	cursor: grabbing;
}
.msc-empty {
	max-width: 360px;
	margin: 0 auto;
}
.msc-empty-icon {
	width: 52px;
	height: 52px;
	border-radius: 14px;
	background: #eef2ff;
	color: #4f46e5;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	font-size: 22px;
	margin-bottom: 0.75rem;
}
.msc-form-actions {
	position: sticky;
	bottom: 0;
	z-index: 5;
	display: flex;
	justify-content: flex-end;
	gap: 0.5rem;
	padding: 0.85rem 0;
	background: linear-gradient(180deg, rgba(248,250,252,0) 0%, #f8fafc 35%);
}
@media (max-width: 767.98px) {
	.msc-form-actions {
		flex-direction: column-reverse;
	}
	.msc-form-actions .btn {
		width: 100%;
	}
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
	const allSizesGrouped = <?php echo json_encode($all_sizes_grouped ?? []); ?>;
	const initialDbData = <?php echo !empty($chart['chart_data']) ? $chart['chart_data'] : 'null'; ?>;

	const tableHeaderRow = document.getElementById('table-header-row');
	const tableBody = document.getElementById('table-body');
	const addColumnBtn = document.getElementById('add-column-btn');
	const newColumnInput = document.getElementById('new-column-input');
	const addRowBtn = document.getElementById('add-row-btn');
	const newRowInput = document.getElementById('new-row-input');
	const importChartSelect = document.getElementById('import-chart-select');
	const importChartBtn = document.getElementById('import-chart-btn');
	const form = document.getElementById('master-size-chart-form');
	const chartDataJsonInput = document.getElementById('chart-data-json');
	const noRowsAlert = document.getElementById('no-rows-alert');
	const colCountEl = document.getElementById('msc-col-count');
	const rowCountEl = document.getElementById('msc-row-count');

	let columns = [];
	let rows = [];

	if (initialDbData && Array.isArray(initialDbData.columns) && Array.isArray(initialDbData.rows)) {
		columns = initialDbData.columns;
		rows = initialDbData.rows;
	}

	function sizeRowExists(name) {
		return rows.some(row => row.size_name.toLowerCase() === name.toLowerCase());
	}

	function columnExists(name) {
		return columns.some(col => col.toLowerCase() === name.toLowerCase());
	}

	function updateStats() {
		if (colCountEl) {
			colCountEl.innerHTML = '<strong>' + columns.length + '</strong> column' + (columns.length === 1 ? '' : 's');
		}
		if (rowCountEl) {
			rowCountEl.innerHTML = '<strong>' + rows.length + '</strong> size' + (rows.length === 1 ? '' : 's');
		}
		document.querySelectorAll('[data-quick-col]').forEach(function(btn) {
			btn.classList.toggle('is-used', columnExists(btn.getAttribute('data-quick-col')));
		});
		document.querySelectorAll('[data-quick-size]').forEach(function(btn) {
			btn.classList.toggle('is-used', sizeRowExists(btn.getAttribute('data-quick-size')));
		});
	}

	function addColumnsFromText(val) {
		val = (val || '').trim();
		if (!val) return;
		val.split(',').map(function(c) { return c.trim(); }).filter(Boolean).forEach(function(col) {
			if (col.toLowerCase() === 'size') {
				alert('Column name "Size" is reserved for the primary row label.');
				return;
			}
			if (columnExists(col)) {
				alert('Column "' + col + '" already exists.');
				return;
			}
			columns.push(col);
			rows.forEach(function(r) {
				if (r.values[col] === undefined) {
					r.values[col] = '';
				}
			});
		});
		renderTable();
	}

	function addSizesFromText(val) {
		val = (val || '').trim();
		if (!val) return;
		val.split(',').map(function(s) { return s.trim(); }).filter(Boolean).forEach(function(size) {
			if (sizeRowExists(size)) {
				alert('Size "' + size + '" is already in the table.');
				return;
			}
			var newRow = { size_name: size, values: {} };
			columns.forEach(function(col) {
				newRow.values[col] = '';
			});
			rows.push(newRow);
		});
		renderTable();
	}

	function renderTable() {
		var thElements = Array.from(tableHeaderRow.querySelectorAll('th'));
		thElements.forEach(function(th, idx) {
			if (idx > 1 && idx < thElements.length - 1) {
				th.remove();
			}
		});

		var actionTh = tableHeaderRow.querySelector('th:last-child');
		columns.forEach(function(colName) {
			var th = document.createElement('th');
			th.className = 'text-nowrap';
			th.innerHTML =
				'<div class="column-header-container">' +
					'<span>' + escapeHtml(colName) + '</span>' +
					'<button type="button" class="btn-delete-col" data-col="' + escapeHtml(colName) + '" title="Delete Column">' +
						'<i class="isax isax-trash fs-12"></i>' +
					'</button>' +
				'</div>';
			tableHeaderRow.insertBefore(th, actionTh);
		});

		tableBody.innerHTML = '';
		if (rows.length === 0) {
			tableBody.appendChild(noRowsAlert);
			noRowsAlert.querySelector('td').colSpan = columns.length + 3;
			updateStats();
			return;
		}

		rows.forEach(function(row, rowIdx) {
			var tr = document.createElement('tr');
			tr.setAttribute('draggable', 'true');
			tr.className = 'draggable-row';
			tr.dataset.rowIdx = rowIdx;

			var tdGrip = document.createElement('td');
			tdGrip.className = 'text-center text-muted drag-handle align-middle';
			tdGrip.innerHTML = '<i class="isax isax-menu fs-16"></i>';
			tr.appendChild(tdGrip);

			var tdSize = document.createElement('td');
			tdSize.innerHTML =
				'<input type="text" class="form-control form-control-sm size-name-input fw-semibold" value="' +
				escapeHtml(row.size_name) + '" data-row-idx="' + rowIdx + '">';
			tr.appendChild(tdSize);

			columns.forEach(function(colName) {
				var tdVal = document.createElement('td');
				var currentVal = row.values[colName] || '';
				tdVal.innerHTML =
					'<input type="text" class="form-control form-control-sm cell-value-input text-center" value="' +
					escapeHtml(currentVal) + '" data-row-idx="' + rowIdx + '" data-col="' + escapeHtml(colName) + '" placeholder="-">';
				tr.appendChild(tdVal);
			});

			var tdAction = document.createElement('td');
			tdAction.className = 'text-center';
			tdAction.innerHTML =
				'<button type="button" class="btn btn-outline-danger btn-sm btn-delete-row" data-row-idx="' +
				rowIdx + '" title="Delete Row"><i class="isax isax-trash fs-14"></i></button>';
			tr.appendChild(tdAction);

			tr.addEventListener('dragstart', handleDragStart);
			tr.addEventListener('dragenter', handleDragEnter);
			tr.addEventListener('dragover', handleDragOver);
			tr.addEventListener('dragleave', handleDragLeave);
			tr.addEventListener('drop', handleDrop);
			tr.addEventListener('dragend', handleDragEnd);

			tr.querySelectorAll('input').forEach(function(input) {
				input.addEventListener('focus', function() { tr.setAttribute('draggable', 'false'); });
				input.addEventListener('blur', function() { tr.setAttribute('draggable', 'true'); });
				input.addEventListener('mouseover', function() { tr.setAttribute('draggable', 'false'); });
				input.addEventListener('mouseout', function() {
					if (document.activeElement !== input) {
						tr.setAttribute('draggable', 'true');
					}
				});
			});

			tableBody.appendChild(tr);
		});

		updateStats();
	}

	function escapeHtml(text) {
		if (text === undefined || text === null) return '';
		return String(text)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;')
			.replace(/'/g, '&#039;');
	}

	addColumnBtn.addEventListener('click', function() {
		addColumnsFromText(newColumnInput.value);
		newColumnInput.value = '';
		newColumnInput.focus();
	});

	newColumnInput.addEventListener('keypress', function(e) {
		if (e.key === 'Enter') {
			e.preventDefault();
			addColumnBtn.click();
		}
	});

	addRowBtn.addEventListener('click', function() {
		addSizesFromText(newRowInput.value);
		newRowInput.value = '';
		newRowInput.focus();
	});

	newRowInput.addEventListener('keypress', function(e) {
		if (e.key === 'Enter') {
			e.preventDefault();
			addRowBtn.click();
		}
	});

	document.getElementById('quick-column-chips').addEventListener('click', function(e) {
		var btn = e.target.closest('[data-quick-col]');
		if (!btn) return;
		addColumnsFromText(btn.getAttribute('data-quick-col'));
	});

	document.getElementById('quick-size-chips').addEventListener('click', function(e) {
		var btn = e.target.closest('[data-quick-size]');
		if (!btn) return;
		addSizesFromText(btn.getAttribute('data-quick-size'));
	});

	importChartBtn.addEventListener('click', function() {
		var chartId = importChartSelect.value;
		if (!chartId) {
			alert('Please select a size chart to load.');
			return;
		}
		var sizesToImport = allSizesGrouped.filter(function(item) {
			return String(item.chart_id) === String(chartId);
		});
		if (sizesToImport.length === 0) {
			alert('No active sizes found for the selected size chart.');
			return;
		}
		var addedCount = 0;
		sizesToImport.forEach(function(item) {
			if (!sizeRowExists(item.size_name)) {
				var newRow = { size_name: item.size_name, values: {} };
				columns.forEach(function(col) {
					newRow.values[col] = '';
				});
				rows.push(newRow);
				addedCount++;
			}
		});
		if (addedCount > 0) {
			renderTable();
		} else {
			alert('All sizes from this chart are already in the table.');
		}
	});

	tableBody.addEventListener('input', function(e) {
		if (e.target.classList.contains('cell-value-input')) {
			var rowIdx = parseInt(e.target.dataset.rowIdx, 10);
			var colName = e.target.dataset.col;
			if (rows[rowIdx]) {
				rows[rowIdx].values[colName] = e.target.value;
			}
		} else if (e.target.classList.contains('size-name-input')) {
			var sizeIdx = parseInt(e.target.dataset.rowIdx, 10);
			if (rows[sizeIdx]) {
				rows[sizeIdx].size_name = e.target.value.trim();
			}
		}
	});

	var dragSrcEl = null;

	function handleDragStart(e) {
		this.style.opacity = '0.4';
		dragSrcEl = this;
		e.dataTransfer.effectAllowed = 'move';
		e.dataTransfer.setData('text/plain', this.dataset.rowIdx);
	}

	function handleDragOver(e) {
		if (e.preventDefault) e.preventDefault();
		e.dataTransfer.dropEffect = 'move';
		return false;
	}

	function handleDragEnter() {
		this.classList.add('drag-over');
	}

	function handleDragLeave() {
		this.classList.remove('drag-over');
	}

	function handleDrop(e) {
		if (e.stopPropagation) e.stopPropagation();
		var fromIdx = parseInt(e.dataTransfer.getData('text/plain'), 10);
		var toIdx = parseInt(this.dataset.rowIdx, 10);
		if (fromIdx !== toIdx && !isNaN(fromIdx) && !isNaN(toIdx)) {
			var movedRow = rows.splice(fromIdx, 1)[0];
			rows.splice(toIdx, 0, movedRow);
			renderTable();
		}
		return false;
	}

	function handleDragEnd() {
		this.style.opacity = '1';
		tableBody.querySelectorAll('tr').forEach(function(tr) {
			tr.classList.remove('drag-over');
		});
	}

	tableBody.addEventListener('click', function(e) {
		var button = e.target.closest('.btn-delete-row');
		if (!button) return;
		var rowIdx = parseInt(button.dataset.rowIdx, 10);
		if (confirm('Remove this size row?')) {
			rows.splice(rowIdx, 1);
			renderTable();
		}
	});

	tableHeaderRow.addEventListener('click', function(e) {
		var button = e.target.closest('.btn-delete-col');
		if (!button) return;
		var colName = button.dataset.col;
		if (confirm('Delete column "' + colName + '"? All values in this column will be discarded.')) {
			columns = columns.filter(function(c) { return c !== colName; });
			rows.forEach(function(r) { delete r.values[colName]; });
			renderTable();
		}
	});

	form.addEventListener('submit', function(e) {
		rows = rows.filter(function(r) { return r.size_name.trim().length > 0; });

		if (columns.length === 0 && rows.length === 0) {
			chartDataJsonInput.value = '';
			return;
		}
		if (columns.length > 0 && rows.length === 0) {
			alert('To save measurement columns, add at least one size row.');
			e.preventDefault();
			return;
		}
		var sizeNames = rows.map(function(r) { return r.size_name.toLowerCase(); });
		var hasDuplicates = sizeNames.some(function(val, i) { return sizeNames.indexOf(val) !== i; });
		if (hasDuplicates) {
			alert('Duplicate size rows detected. Each row must have a unique size name.');
			e.preventDefault();
			return;
		}
		chartDataJsonInput.value = JSON.stringify({ columns: columns, rows: rows });
	});

	if (columns.length || rows.length) {
		renderTable();
	} else {
		updateStats();
	}
});
</script>
