<?php if (!empty($import_preview)): ?>
	<?php
	$preview_submit_url = isset($preview_submit_url) ? $preview_submit_url : base_url('products/stock_management/import');
	$selected_warehouse_id = isset($selected_warehouse_id) ? (int) $selected_warehouse_id : 0;
	$warehouse_name = isset($import_preview['warehouse_name']) ? (string) $import_preview['warehouse_name'] : '';
	?>
	<style>
		.stock-import-preview-wrap .import-preview-scroll {
			max-height: 560px;
			overflow: auto;
			border: 1px solid #e5e7eb;
			border-radius: 8px;
		}
		.stock-import-preview-wrap .import-preview-table {
			width: max-content;
			min-width: 100%;
			margin-bottom: 0;
			border-collapse: separate;
			border-spacing: 0;
		}
		.stock-import-preview-wrap .import-preview-table thead th {
			position: sticky;
			top: 0;
			z-index: 3;
			background: #f8fafc;
			color: #334155;
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.03em;
			white-space: nowrap;
			padding: 10px 10px;
			border-bottom: 1px solid #e2e8f0;
			border-right: 1px solid #eef2f7;
		}
		.stock-import-preview-wrap .import-preview-table tbody td {
			padding: 8px 10px;
			vertical-align: middle;
			white-space: nowrap;
			border-bottom: 1px solid #eef2f7;
			border-right: 1px solid #f1f5f9;
			background: #fff;
		}
		.stock-import-preview-wrap .import-preview-table tbody tr.table-info td { background: #eff6ff; }
		.stock-import-preview-wrap .import-preview-table tbody tr.table-success td { background: #ecfdf5; }
		.stock-import-preview-wrap .import-preview-table tbody tr.table-danger td { background: #fef2f2; }
		.stock-import-preview-wrap .import-preview-table tbody tr.table-secondary td { background: #f8fafc; color: #64748b; }
		.stock-import-preview-wrap .import-preview-table .form-control {
			height: 34px;
			min-height: 34px;
			font-size: 13px;
			padding: 4px 8px;
			border-color: #d1d5db;
			border-radius: 6px;
			width: 110px;
		}
		.stock-import-preview-wrap .preview-err-text {
			white-space: normal;
			max-width: 220px;
			line-height: 1.3;
		}
	</style>

	<div class="card mt-3 mb-3 border-primary stock-import-preview-wrap">
		<div class="card-body">
			<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom pb-3 mb-3">
				<div>
					<h2 class="mb-1">Stock Import Preview</h2>
					<small class="text-muted">Review matched products, edit physical counts, uncheck rows to skip, then confirm for the selected warehouse.</small>
				</div>
				<span class="badge bg-primary fs-12 px-3 py-2">
					Warehouse: <?php echo htmlspecialchars($warehouse_name !== '' ? $warehouse_name : 'Selected'); ?>
				</span>
			</div>

			<div class="row g-2 mb-3">
				<div class="col-6 col-md-3 col-xl">
					<div class="border rounded p-2 text-center bg-light">
						<div class="text-muted small">Total Rows</div>
						<div class="fs-5 fw-bold"><?php echo (int) $import_preview['total']; ?></div>
					</div>
				</div>
				<div class="col-6 col-md-3 col-xl">
					<div class="border rounded p-2 text-center bg-success-subtle">
						<div class="text-success small fw-semibold">Opening</div>
						<div class="fs-5 fw-bold text-success"><?php echo (int) $import_preview['to_opening']; ?></div>
					</div>
				</div>
				<div class="col-6 col-md-3 col-xl">
					<div class="border rounded p-2 text-center bg-info-subtle">
						<div class="text-primary small fw-semibold">To Update</div>
						<div class="fs-5 fw-bold text-primary"><?php echo (int) $import_preview['to_update']; ?></div>
					</div>
				</div>
				<div class="col-6 col-md-3 col-xl">
					<div class="border rounded p-2 text-center bg-light">
						<div class="text-muted small fw-semibold">Skipped</div>
						<div class="fs-5 fw-bold text-muted"><?php echo (int) $import_preview['to_skip']; ?></div>
					</div>
				</div>
				<div class="col-6 col-md-3 col-xl">
					<div class="border rounded p-2 text-center bg-danger-subtle">
						<div class="text-danger small fw-semibold">Errors</div>
						<div class="fs-5 fw-bold text-danger"><?php echo (int) $import_preview['errors']; ?></div>
					</div>
				</div>
			</div>

			<?php echo form_open($preview_submit_url); ?>
				<input type="hidden" name="import_action" value="confirm">
				<input type="hidden" name="warehouse_id" value="<?php echo (int) $selected_warehouse_id; ?>">

				<div class="import-preview-scroll">
					<table class="table import-preview-table align-middle">
						<thead>
							<tr>
								<th style="min-width:44px;" class="text-center">
									<input type="checkbox" id="stockPreviewCheckAll" class="form-check-input" checked title="Select/Deselect all">
								</th>
								<th style="min-width:52px;">Row</th>
								<th style="min-width:130px;">Action</th>
								<th style="min-width:240px;">Product Name</th>
								<th style="min-width:110px;">Type</th>
								<th style="min-width:110px;">System Qty</th>
								<th style="min-width:130px;">Physical Count</th>
								<th style="min-width:100px;">Delta</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($import_preview['rows'] as $idx => $pr): ?>
								<?php
								$action = isset($pr['action']) ? $pr['action'] : 'skip';
								$is_err = ($action === 'error');
								$is_open = ($action === 'opening');
								$is_upd = ($action === 'update');
								$is_skip = ($action === 'skip');
								$row_cls = $is_err ? 'table-danger' : ($is_open ? 'table-success' : ($is_upd ? 'table-info' : 'table-secondary'));
								$before = isset($pr['before_qty']) && $pr['before_qty'] !== null ? (float) $pr['before_qty'] : null;
								$after = isset($pr['after_qty']) && $pr['after_qty'] !== null ? (float) $pr['after_qty'] : null;
								$delta = ($before !== null && $after !== null) ? ($after - $before) : null;
								$can_include = !$is_err && !$is_skip;
								?>
								<tr class="<?php echo $row_cls; ?>">
									<td class="text-center">
										<input type="checkbox"
											name="rows[<?php echo $idx; ?>][include]"
											value="1"
											class="form-check-input stock-preview-row-chk"
											<?php echo $can_include ? 'checked' : ''; ?>
											<?php echo $is_err ? 'disabled' : ''; ?>>
										<input type="hidden" name="rows[<?php echo $idx; ?>][line]" value="<?php echo (int) $pr['line']; ?>">
										<input type="hidden" name="rows[<?php echo $idx; ?>][item_type]" value="<?php echo htmlspecialchars((string) $pr['item_type']); ?>">
										<input type="hidden" name="rows[<?php echo $idx; ?>][item_ref_id]" value="<?php echo (int) $pr['item_ref_id']; ?>">
										<input type="hidden" name="rows[<?php echo $idx; ?>][variation_key]" value="<?php echo htmlspecialchars((string) $pr['variation_key']); ?>">
										<input type="hidden" name="rows[<?php echo $idx; ?>][school_id]" value="<?php echo (int) $pr['school_id']; ?>">
										<input type="hidden" name="rows[<?php echo $idx; ?>][branch_id]" value="<?php echo (int) $pr['branch_id']; ?>">
										<input type="hidden" name="rows[<?php echo $idx; ?>][product_name]" value="<?php echo htmlspecialchars((string) $pr['product_name']); ?>">
									</td>
									<td class="fw-semibold text-muted"><?php echo (int) $pr['line']; ?></td>
									<td>
										<?php if ($is_err): ?>
											<span class="badge bg-danger">Error</span>
											<div class="small text-danger mt-1 preview-err-text"><?php echo htmlspecialchars((string) $pr['error']); ?></div>
										<?php elseif ($is_open): ?>
											<span class="badge bg-success">Opening</span>
										<?php elseif ($is_upd): ?>
											<span class="badge bg-primary">Update</span>
										<?php else: ?>
											<span class="badge bg-secondary">Skip</span>
											<?php if (!empty($pr['error'])): ?>
												<div class="small text-muted mt-1 preview-err-text"><?php echo htmlspecialchars((string) $pr['error']); ?></div>
											<?php endif; ?>
										<?php endif; ?>
									</td>
									<td class="fw-semibold"><?php echo htmlspecialchars((string) $pr['product_name']); ?></td>
									<td><?php echo htmlspecialchars((string) $pr['type']); ?></td>
									<td><?php echo $before !== null ? (int) round($before) : htmlspecialchars((string) $pr['system_count']); ?></td>
									<td>
										<?php if ($is_err): ?>
											<span class="text-muted">—</span>
										<?php else: ?>
											<input type="number"
												step="1"
												min="0"
												name="rows[<?php echo $idx; ?>][physical_count]"
												value="<?php echo htmlspecialchars((string) $pr['physical_count']); ?>"
												class="form-control form-control-sm stock-preview-physical"
												data-before="<?php echo $before !== null ? htmlspecialchars((string) $before) : ''; ?>">
										<?php endif; ?>
									</td>
									<td class="stock-preview-delta">
										<?php
										if ($delta === null) {
											echo '—';
										} else {
											$sign = $delta > 0 ? '+' : '';
											$cls = $delta > 0 ? 'text-success' : ($delta < 0 ? 'text-danger' : 'text-muted');
											echo '<span class="' . $cls . ' fw-semibold">' . $sign . (int) round($delta) . '</span>';
										}
										?>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>

				<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
					<small class="text-muted">Empty physical counts stay skipped. Checked opening/update rows will be applied to this warehouse only.</small>
					<div class="d-flex gap-2">
						<a href="<?php echo htmlspecialchars($preview_submit_url . ($selected_warehouse_id > 0 ? ('?warehouse_id=' . $selected_warehouse_id) : '')); ?>" class="btn btn-outline-secondary">Cancel</a>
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
		var all = document.getElementById('stockPreviewCheckAll');
		if (all) {
			all.addEventListener('change', function() {
				document.querySelectorAll('.stock-preview-row-chk:not(:disabled)').forEach(function(cb) {
					cb.checked = all.checked;
				});
			});
		}
		document.querySelectorAll('.stock-preview-physical').forEach(function(inp) {
			inp.addEventListener('input', function() {
				var beforeRaw = inp.getAttribute('data-before');
				var cell = inp.closest('tr') ? inp.closest('tr').querySelector('.stock-preview-delta') : null;
				if (!cell || beforeRaw === '' || beforeRaw === null) return;
				var before = parseFloat(beforeRaw);
				var after = parseFloat(inp.value);
				if (isNaN(before) || isNaN(after)) {
					cell.innerHTML = '—';
					return;
				}
				var delta = after - before;
				var sign = delta > 0 ? '+' : '';
				var cls = delta > 0 ? 'text-success' : (delta < 0 ? 'text-danger' : 'text-muted');
				cell.innerHTML = '<span class="' + cls + ' fw-semibold">' + sign + Math.round(delta) + '</span>';
			});
		});
	})();
	</script>
<?php endif; ?>
