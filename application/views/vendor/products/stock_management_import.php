<?php
	$has_textbook = !empty($has_textbook_feature);
	$has_notebook = !empty($has_notebook_feature);
	$has_stationery = !empty($has_stationery_feature);
	$type_labels = array();
	if ($has_textbook) $type_labels[] = 'Textbook';
	if ($has_notebook) $type_labels[] = 'Notebook';
	if ($has_stationery) $type_labels[] = 'Stationery';
?>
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
</style>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
	<div class="d-flex align-items-center gap-2">
		<a href="<?php echo base_url('products/stock_management'); ?>" class="stock-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6 class="mb-0">Import Stock</h6>
			<small class="text-muted">Physical count updates system stock; empty physical count is left unchanged</small>
		</div>
	</div>
	<a href="<?php echo base_url('products/stock_management/import/template'); ?>" class="btn btn-outline-primary btn-sm">
		<i class="isax isax-document-download me-1"></i>Download Excel Template
	</a>
</div>

<?php if ($this->session->flashdata('success')): ?>
	<div class="alert alert-success py-2"><?php echo htmlspecialchars((string)$this->session->flashdata('success')); ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
	<div class="alert alert-danger py-2"><?php echo htmlspecialchars((string)$this->session->flashdata('error')); ?></div>
<?php endif; ?>

<?php if (empty($tables_ready)): ?>
	<div class="alert alert-warning">Stock tables are not available yet.</div>
<?php else: ?>
<div class="row g-3">
	<div class="col-lg-7">
		<div class="card">
			<div class="card-body">
				<h6 class="mb-3">Upload Excel</h6>
				<?php echo form_open_multipart(base_url('products/stock_management/import')); ?>
					<div class="mb-3">
						<label class="form-label">Excel file (.xlsx) <span class="text-danger">*</span></label>
						<input type="file" name="import_file" class="form-control form-control-sm" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
						<small class="text-muted">Fill <strong>physical_count</strong> only for counted products. Leave blank to keep current stock.</small>
					</div>
					<button type="submit" class="btn btn-primary btn-sm">
						<i class="isax isax-import me-1"></i>Import Stock
					</button>
				<?php echo form_close(); ?>
			</div>
		</div>
	</div>
	<div class="col-lg-5">
		<div class="card">
			<div class="card-body">
				<h6 class="mb-3">How it works</h6>
				<ul class="mb-2 ps-3 small">
					<li class="mb-1">Template includes <strong>all active products</strong> for this vendor.</li>
					<li class="mb-1"><strong>system_count</strong> = current stock in the system (informational).</li>
					<li class="mb-1"><strong>physical_count</strong> = what you counted; this becomes the new stock.</li>
					<li class="mb-1">Example: system 11 + physical 18 → stock set to <strong>18</strong>.</li>
					<li class="mb-1">Example: physical 7 → stock set to <strong>7</strong>.</li>
					<li class="mb-1">Empty physical_count → <strong>no change</strong> (not treated as 0).</li>
					<li class="mb-1">physical_count <strong>0</strong> is valid and sets stock to 0.</li>
				</ul>
				<ul class="mb-0 ps-3 small">
					<li class="mb-1">Product types: <?php echo !empty($type_labels) ? htmlspecialchars(implode(', ', $type_labels)) : 'catalog features'; ?> + Uniforms (if enabled).</li>
					<li class="mb-1">No stock history → saved as <strong>Opening Stock</strong>.</li>
					<li>Existing history → physical count adjustment.</li>
				</ul>
			</div>
		</div>
	</div>
</div>

<?php if (!empty($import_results) && empty($import_results['error'])): ?>
	<div class="card mt-3">
		<div class="card-body">
			<h6 class="mb-3">Import Results</h6>
			<div class="row g-2 mb-3 small">
				<div class="col-md-2"><strong>Total:</strong> <?php echo (int)$import_results['total']; ?></div>
				<div class="col-md-2 text-success"><strong>Opening:</strong> <?php echo (int)$import_results['opening']; ?></div>
				<div class="col-md-2 text-primary"><strong>Updated:</strong> <?php echo (int)$import_results['updated']; ?></div>
				<div class="col-md-2 text-muted"><strong>Skipped:</strong> <?php echo (int)$import_results['skipped']; ?></div>
				<div class="col-md-2 text-danger"><strong>Failed:</strong> <?php echo (int)$import_results['failed']; ?></div>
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
<?php endif; ?>
