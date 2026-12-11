<?php if (!empty($import_preview)): ?>
	<div class="card mb-3 border-primary">
		<div class="card-body">
			<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom pb-3 mb-3">
				<div>
					<h2 class="mb-1">Import Preview &amp; Inline Edit</h2>
					<small class="text-muted">Review matched products from your database. Edit any field inline or uncheck rows to skip before confirming.</small>
				</div>
				<span class="badge <?php echo ($import_preview['import_target'] === 'system') ? 'bg-dark' : 'bg-primary'; ?> fs-12 px-3 py-2">
					Mode: <?php echo ($import_preview['import_target'] === 'system') ? 'System Only (POS / Internal)' : 'Website (Storefront)'; ?>
				</span>
			</div>

			<div class="row g-2 mb-3">
				<div class="col-6 col-md-3">
					<div class="border rounded p-2 text-center bg-light">
						<div class="text-muted small">Total Rows</div>
						<div class="fs-5 fw-bold"><?php echo (int) $import_preview['total']; ?></div>
					</div>
				</div>
				<div class="col-6 col-md-3">
					<div class="border rounded p-2 text-center bg-success-subtle">
						<div class="text-success small fw-semibold">New (To Add)</div>
						<div class="fs-5 fw-bold text-success"><?php echo (int) $import_preview['to_create']; ?></div>
					</div>
				</div>
				<div class="col-6 col-md-3">
					<div class="border rounded p-2 text-center bg-info-subtle">
						<div class="text-primary small fw-semibold">Existing (To Update)</div>
						<div class="fs-5 fw-bold text-primary"><?php echo (int) $import_preview['to_update']; ?></div>
					</div>
				</div>
				<div class="col-6 col-md-3">
					<div class="border rounded p-2 text-center bg-danger-subtle">
						<div class="text-danger small fw-semibold">Errors</div>
						<div class="fs-5 fw-bold text-danger"><?php echo (int) $import_preview['errors']; ?></div>
					</div>
				</div>
			</div>

			<?php echo form_open($preview_submit_url); ?>
				<input type="hidden" name="import_action" value="confirm">
				<input type="hidden" name="import_target" value="<?php echo htmlspecialchars($import_preview['import_target']); ?>">

				<div class="table-responsive" style="max-height: 520px; overflow-y: auto;">
					<table class="table table-bordered table-sm align-middle mb-0">
						<thead class="table-light sticky-top">
							<tr>
								<th style="width:36px;" class="text-center">
									<input type="checkbox" id="previewCheckAll" class="form-check-input" checked title="Select/Deselect all">
								</th>
								<th style="width:55px;">Row</th>
								<th style="width:140px;">Action</th>
								<th style="min-width:200px;">Product Name</th>
								<th style="min-width:130px;">ISBN</th>
								<th style="min-width:105px;">SKU</th>
								<th style="width:95px;">MRP</th>
								<th style="width:105px;">Selling Price</th>
								<th style="width:80px;">GST %</th>
								<th style="width:110px;">HSN</th>
								<th style="width:105px;">Status</th>
								<?php if (!empty($has_pos_books)): ?>
									<th style="width:115px;">Website</th>
								<?php endif; ?>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($import_preview['rows'] as $idx => $pr): ?>
								<?php
								$is_err = ($pr['action'] === 'error');
								$is_upd = ($pr['action'] === 'update');
								$row_cls = $is_err ? 'table-danger' : ($is_upd ? 'table-info' : '');
								?>
								<tr class="<?php echo $row_cls; ?>">
									<td class="text-center">
										<input type="checkbox" name="rows[<?php echo $idx; ?>][include]" value="1" class="form-check-input preview-row-chk" <?php echo !$is_err ? 'checked' : ''; ?>>
										<input type="hidden" name="rows[<?php echo $idx; ?>][line]" value="<?php echo (int) $pr['line']; ?>">
										<input type="hidden" name="rows[<?php echo $idx; ?>][raw_json]" value="<?php echo htmlspecialchars(json_encode($pr['raw']), ENT_QUOTES, 'UTF-8'); ?>">
									</td>
									<td><?php echo (int) $pr['line']; ?></td>
									<td>
										<?php if ($is_err): ?>
											<span class="badge bg-danger">Error</span>
											<div class="small text-danger mt-1"><?php echo htmlspecialchars($pr['error']); ?></div>
										<?php elseif ($is_upd): ?>
											<span class="badge bg-primary">Update #<?php echo (int) $pr['existing_id']; ?></span>
											<div class="small text-muted mt-1">Matched: <?php echo htmlspecialchars($pr['matched_by']); ?></div>
										<?php else: ?>
											<span class="badge bg-success">Add New</span>
										<?php endif; ?>
									</td>
									<td>
										<input type="text" name="rows[<?php echo $idx; ?>][product_name]" value="<?php echo htmlspecialchars($pr['product_name']); ?>" class="form-control form-control-sm">
									</td>
									<td>
										<input type="text" name="rows[<?php echo $idx; ?>][isbn]" value="<?php echo htmlspecialchars($pr['isbn']); ?>" class="form-control form-control-sm">
									</td>
									<td>
										<input type="text" name="rows[<?php echo $idx; ?>][sku]" value="<?php echo htmlspecialchars($pr['sku']); ?>" class="form-control form-control-sm">
									</td>
									<td>
										<input type="number" step="0.01" name="rows[<?php echo $idx; ?>][mrp]" value="<?php echo htmlspecialchars($pr['mrp']); ?>" class="form-control form-control-sm">
									</td>
									<td>
										<input type="number" step="0.01" name="rows[<?php echo $idx; ?>][selling_price]" value="<?php echo htmlspecialchars($pr['selling_price']); ?>" class="form-control form-control-sm">
									</td>
									<td>
										<input type="number" step="0.01" name="rows[<?php echo $idx; ?>][gst_percentage]" value="<?php echo htmlspecialchars($pr['gst_percentage']); ?>" class="form-control form-control-sm">
									</td>
									<td>
										<input type="text" name="rows[<?php echo $idx; ?>][hsn]" value="<?php echo htmlspecialchars($pr['hsn']); ?>" class="form-control form-control-sm">
									</td>
									<td>
										<select name="rows[<?php echo $idx; ?>][status]" class="form-select form-select-sm">
											<option value="active" <?php echo ($pr['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
											<option value="inactive" <?php echo ($pr['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
										</select>
									</td>
									<?php if (!empty($has_pos_books)): ?>
										<td>
											<select name="rows[<?php echo $idx; ?>][show_on_website]" class="form-select form-select-sm">
												<option value="1" <?php echo ((int) $pr['show_on_website'] === 1) ? 'selected' : ''; ?>>Visible</option>
												<option value="0" <?php echo ((int) $pr['show_on_website'] === 0) ? 'selected' : ''; ?>>System Only</option>
											</select>
										</td>
									<?php endif; ?>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>

				<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
					<small class="text-muted">Tip: You can fix invalid rows inline and check their box to include them in the import.</small>
					<div class="d-flex gap-2">
						<a href="<?php echo htmlspecialchars($preview_submit_url); ?>" class="btn btn-outline-secondary">Cancel</a>
						<button type="submit" class="btn btn-success">
							<i class="isax isax-tick-circle me-1"></i> Confirm &amp; Import Selected Rows
						</button>
					</div>
				</div>
			<?php echo form_close(); ?>
		</div>
	</div>

	<script>
	(function() {
		var all = document.getElementById('previewCheckAll');
		if (!all) return;
		all.addEventListener('change', function() {
			document.querySelectorAll('.preview-row-chk').forEach(function(cb) {
				cb.checked = all.checked;
			});
		});
	})();
	</script>
<?php endif; ?>
