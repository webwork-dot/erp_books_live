<?php
	$has_textbook = !empty($has_textbook_feature);
	$has_notebook = !empty($has_notebook_feature);
	$has_stationery = !empty($has_stationery_feature);
	$type_labels = array();
	if ($has_textbook) $type_labels[] = 'Textbook';
	if ($has_notebook) $type_labels[] = 'Notebook';
	if ($has_stationery) $type_labels[] = 'Stationery';
	$warehouses = isset($warehouses) && is_array($warehouses) ? $warehouses : array();
	$selected_warehouse_id = isset($selected_warehouse_id) ? (int)$selected_warehouse_id : 0;
	$preview_submit_url = isset($preview_submit_url) ? $preview_submit_url : base_url('products/stock_management/import');
?>
<style>
.stock-import-page .stock-back-btn {
	width: 36px;
	height: 36px;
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
	font-size: 1rem;
}
.stock-import-page .stock-back-btn:hover {
	background: #f8fafc;
	color: #0f172a;
	border-color: #94a3b8;
}
.stock-import-page .stock-import-hero {
	border: 1px solid #e2e8f0;
	border-radius: 12px;
	background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
	padding: 1rem 1.15rem;
}
.stock-import-page .stock-import-card {
	border: 1px solid #e2e8f0;
	border-radius: 12px;
	box-shadow: none;
}
.stock-import-page .stock-import-card .card-body {
	padding: 1.25rem;
}
.stock-import-page .stock-step {
	display: flex;
	gap: 0.75rem;
	align-items: flex-start;
	padding: 0.65rem 0;
	border-bottom: 1px solid #f1f5f9;
}
.stock-import-page .stock-step:last-child {
	border-bottom: 0;
	padding-bottom: 0;
}
.stock-import-page .stock-step-num {
	width: 26px;
	height: 26px;
	border-radius: 999px;
	background: #e0e7ff;
	color: #3730a3;
	font-size: 12px;
	font-weight: 700;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
}
</style>

<div class="stock-import-page">
	<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
		<div class="d-flex align-items-center gap-2">
			<a href="<?php echo base_url('products/stock_management' . ($selected_warehouse_id > 0 ? ('?warehouse_id=' . $selected_warehouse_id) : '')); ?>" class="stock-back-btn" title="Back" aria-label="Back">
				<i class="isax isax-arrow-left-2"></i>
			</a>
			<div>
				<h6 class="mb-0">Stock Import</h6>
				<small class="text-muted">Preview physical counts, then confirm into one warehouse</small>
			</div>
		</div>
		<a href="#" id="downloadStockTemplateBtn" class="btn btn-outline-primary btn-sm">
			<i class="isax isax-document-download me-1"></i>Download Excel Template
		</a>
	</div>

	<?php if (empty($tables_ready)): ?>
		<div class="alert alert-warning">Stock tables are not available yet.</div>
	<?php elseif (empty($warehouses)): ?>
		<div class="alert alert-warning">No active warehouses found. Create a warehouse under Purchase In before importing stock.</div>
	<?php else: ?>

	<div class="stock-import-hero mb-3">
		<div class="row g-2 align-items-center">
			<div class="col-lg-8">
				<div class="fw-semibold mb-1">How stock import works</div>
				<div class="small text-muted mb-0">
					Upload an Excel count sheet, review matched products in preview, edit physical counts if needed, then confirm.
					Only the selected warehouse is updated. Empty physical counts are left unchanged.
				</div>
			</div>
			<div class="col-lg-4">
				<div class="small text-muted">
					Product types: <?php echo !empty($type_labels) ? htmlspecialchars(implode(', ', $type_labels)) : 'catalog features'; ?> + Uniforms (if enabled).
				</div>
			</div>
		</div>
	</div>

	<div class="row g-3">
		<div class="col-lg-7">
			<div class="card stock-import-card mb-0">
				<div class="card-body">
					<h2 class="border-bottom pb-3 mb-3">Upload Excel File</h2>
					<?php echo form_open_multipart($preview_submit_url); ?>
						<div class="mb-3">
							<label class="form-label fw-semibold">Warehouse <span class="text-danger">*</span></label>
							<select name="warehouse_id" id="importWarehouseId" class="form-select" required>
								<option value="">Select warehouse</option>
								<?php foreach ($warehouses as $w): ?>
									<option value="<?php echo (int)$w['id']; ?>" <?php echo ($selected_warehouse_id === (int)$w['id']) ? 'selected' : ''; ?>>
										<?php echo htmlspecialchars((string)$w['name']); ?>
									</option>
								<?php endforeach; ?>
							</select>
							<small class="text-muted">Stock will be set only for this warehouse. Other warehouses are not changed.</small>
						</div>
						<div class="mb-3">
							<label class="form-label fw-semibold">Excel file (.xlsx) <span class="text-danger">*</span></label>
							<input type="file" name="import_file" class="form-control" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
							<small class="text-muted">Use the downloaded template. Fill <strong>physical_count</strong> only for counted products.</small>
						</div>
						<button type="submit" class="btn btn-primary">
							<i class="isax isax-eye me-1"></i> Preview Stock Import
						</button>
					<?php echo form_close(); ?>
				</div>
			</div>
		</div>
		<div class="col-lg-5">
			<div class="card stock-import-card mb-0">
				<div class="card-body">
					<h2 class="border-bottom pb-3 mb-3">Instructions</h2>
					<div class="stock-step">
						<span class="stock-step-num">1</span>
						<div class="small">Select the warehouse you are counting, then download its Excel template.</div>
					</div>
					<div class="stock-step">
						<span class="stock-step-num">2</span>
						<div class="small"><strong>system_count</strong> shows that warehouse’s current stock. Do not change ID columns.</div>
					</div>
					<div class="stock-step">
						<span class="stock-step-num">3</span>
						<div class="small">Enter <strong>physical_count</strong> only for products you counted. Leave blank to keep current stock.</div>
					</div>
					<div class="stock-step">
						<span class="stock-step-num">4</span>
						<div class="small">Upload the file to open <strong>preview</strong>. Fix counts, uncheck rows to skip, then confirm.</div>
					</div>
					<div class="stock-step">
						<span class="stock-step-num">5</span>
						<div class="small">No warehouse history → <strong>Opening Stock</strong>. Existing history → physical count adjustment.</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<?php $this->load->view('vendor/products/_stock_import_preview'); ?>

	<?php if (!empty($import_results) && empty($import_results['error'])): ?>
		<div class="card stock-import-card mt-3">
			<div class="card-body">
				<h2 class="border-bottom pb-3 mb-3">Import Results</h2>
				<div class="row g-2 mb-3 small">
					<div class="col-6 col-md-2"><strong>Total:</strong> <?php echo (int)$import_results['total']; ?></div>
					<div class="col-6 col-md-2 text-success"><strong>Opening:</strong> <?php echo (int)$import_results['opening']; ?></div>
					<div class="col-6 col-md-2 text-primary"><strong>Updated:</strong> <?php echo (int)$import_results['updated']; ?></div>
					<div class="col-6 col-md-2 text-muted"><strong>Skipped:</strong> <?php echo (int)$import_results['skipped']; ?></div>
					<div class="col-6 col-md-2 text-danger"><strong>Failed:</strong> <?php echo (int)$import_results['failed']; ?></div>
				</div>
				<?php if (!empty($import_results['rows'])): ?>
					<div class="table-responsive" style="max-height:420px; overflow:auto;">
						<table class="table table-sm table-bordered mb-0">
							<thead>
								<tr>
									<th style="width:70px;">Row</th>
									<th style="width:100px;">Status</th>
									<th>Message</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($import_results['rows'] as $row): ?>
									<?php
										$cls = '';
										if ($row['status'] === 'failed') $cls = 'table-danger';
										elseif ($row['status'] === 'opening') $cls = 'table-success';
										elseif ($row['status'] === 'updated') $cls = 'table-info';
									?>
									<tr class="<?php echo $cls; ?>">
										<td><?php echo (int)$row['line']; ?></td>
										<td><?php echo htmlspecialchars(ucfirst((string)$row['status'])); ?></td>
										<td><?php echo htmlspecialchars((string)$row['message']); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

	<script>
	(function() {
		var tplBase = <?php echo json_encode(base_url('products/stock_management/import/template')); ?>;
		var btn = document.getElementById('downloadStockTemplateBtn');
		var wh = document.getElementById('importWarehouseId');
		if (!btn || !wh) return;
		btn.addEventListener('click', function(e) {
			e.preventDefault();
			var id = parseInt(wh.value, 10) || 0;
			if (id <= 0) {
				alert('Select a warehouse first to download the template.');
				wh.focus();
				return;
			}
			window.location.href = tplBase + '?warehouse_id=' + encodeURIComponent(id);
		});
	})();
	</script>
	<?php endif; ?>
</div>
