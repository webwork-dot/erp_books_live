<?php if (!empty($import_preview)): ?>
	<?php
	$preview_type = isset($import_preview['type']) ? $import_preview['type'] : 'textbook';
	$is_website_preview = (!isset($import_preview['import_target']) || $import_preview['import_target'] !== 'system');
	$lookup_options = isset($import_preview['lookup_options']) && is_array($import_preview['lookup_options']) ? $import_preview['lookup_options'] : array();
	$new_masters = isset($import_preview['new_masters']) && is_array($import_preview['new_masters']) ? $import_preview['new_masters'] : array();

	$render_master_select = function($name_attr, $current_val, $options, $is_new) {
		$current_val = trim((string) $current_val);
		$current_low = strtolower($current_val);
		$matched_option = NULL;
		foreach ($options as $opt) {
			if (strtolower(trim((string) $opt)) === $current_low) {
				$matched_option = $opt;
				break;
			}
		}
		$html = '<select name="' . htmlspecialchars($name_attr, ENT_QUOTES, 'UTF-8') . '" class="form-select form-select-sm preview-master-select no-select2">';
		$html .= '<option value="">-- Select --</option>';
		if ($current_val !== '' && $matched_option === NULL) {
			$html .= '<option value="' . htmlspecialchars($current_val, ENT_QUOTES, 'UTF-8') . '" data-is-new="1" selected>+ Add New: ' . htmlspecialchars($current_val, ENT_QUOTES, 'UTF-8') . '</option>';
		}
		foreach ($options as $opt) {
			$sel = ($matched_option !== NULL && $matched_option === $opt) ? ' selected' : '';
			$html .= '<option value="' . htmlspecialchars($opt, ENT_QUOTES, 'UTF-8') . '"' . $sel . '>' . htmlspecialchars($opt, ENT_QUOTES, 'UTF-8') . '</option>';
		}
		$html .= '</select>';
		$badge_style = ($current_val !== '' && $matched_option === NULL) ? '' : ' style="display:none;"';
		$html .= '<span class="badge bg-warning text-dark mt-1 preview-new-badge"' . $badge_style . '>Will Add New</span>';
		return $html;
	};
	?>
	<style>
		.import-preview-wrap .import-preview-scroll {
			max-height: 560px;
			overflow: auto;
			border: 1px solid #e5e7eb;
			border-radius: 8px;
		}
		.import-preview-wrap .import-preview-table {
			width: max-content;
			min-width: 100%;
			margin-bottom: 0;
			border-collapse: separate;
			border-spacing: 0;
		}
		.import-preview-wrap .import-preview-table thead th {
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
		.import-preview-wrap .import-preview-table tbody td {
			padding: 8px 10px;
			vertical-align: top;
			white-space: nowrap;
			border-bottom: 1px solid #eef2f7;
			border-right: 1px solid #f1f5f9;
			background: #fff;
		}
		.import-preview-wrap .import-preview-table tbody tr.table-info td {
			background: #eff6ff;
		}
		.import-preview-wrap .import-preview-table tbody tr.table-danger td {
			background: #fef2f2;
		}
		.import-preview-wrap .import-preview-table .form-control,
		.import-preview-wrap .import-preview-table .form-select {
			height: 34px;
			min-height: 34px;
			font-size: 13px;
			padding: 4px 8px;
			border-color: #d1d5db;
			border-radius: 6px;
			width: 100%;
		}
		.import-preview-wrap .import-preview-table .form-control:focus,
		.import-preview-wrap .import-preview-table .form-select:focus {
			border-color: #6366f1;
			box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.14);
		}
		.import-preview-wrap .import-preview-table .select2-container {
			width: 100% !important;
			min-width: 190px;
		}
		.import-preview-wrap .import-preview-table .select2-container .select2-selection--single {
			height: 34px !important;
			border-color: #d1d5db !important;
			border-radius: 6px !important;
		}
		.import-preview-wrap .import-preview-table .select2-container--default .select2-selection--single .select2-selection__rendered {
			line-height: 32px !important;
			font-size: 13px !important;
		}
		.import-preview-wrap .import-preview-table .select2-container--default .select2-selection--single .select2-selection__arrow {
			height: 32px !important;
		}
		.import-preview-wrap .preview-new-badge {
			display: inline-block;
			font-size: 10px;
			font-weight: 600;
			padding: 3px 6px;
		}
		.import-preview-wrap .preview-err-text {
			white-space: normal;
			max-width: 180px;
			line-height: 1.3;
		}
	</style>

	<div class="card mb-3 border-primary import-preview-wrap">
		<div class="card-body">
			<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom pb-3 mb-3">
				<div>
					<h2 class="mb-1">Import Preview &amp; Inline Edit</h2>
					<small class="text-muted">Review matched products from your database. Edit any field inline, switch master dropdowns, or uncheck rows to skip before confirming.</small>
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

			<?php if (!empty($new_masters)): ?>
				<div class="alert alert-warning py-2 px-3 mb-3 small">
					<strong>New master records will be auto-created on confirm</strong> (or switch them to an existing item in the dropdowns below):
					<ul class="mb-0 mt-1 ps-3">
						<?php foreach ($new_masters as $m_label => $m_items): ?>
							<li><strong><?php echo htmlspecialchars($m_label); ?> (<?php echo count($m_items); ?>):</strong> <?php echo htmlspecialchars(implode(', ', array_values($m_items))); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<?php echo form_open($preview_submit_url); ?>
				<input type="hidden" name="import_action" value="confirm">
				<input type="hidden" name="import_target" value="<?php echo htmlspecialchars($import_preview['import_target']); ?>">

				<?php if ($is_website_preview && $preview_type === 'textbook'): ?>
					<datalist id="previewGradesList">
						<?php foreach ((isset($lookup_options['grades']) ? $lookup_options['grades'] : array()) as $opt): ?>
							<option value="<?php echo htmlspecialchars($opt); ?>">
						<?php endforeach; ?>
					</datalist>
					<datalist id="previewSubjectsList">
						<?php foreach ((isset($lookup_options['subjects']) ? $lookup_options['subjects'] : array()) as $opt): ?>
							<option value="<?php echo htmlspecialchars($opt); ?>">
						<?php endforeach; ?>
					</datalist>
				<?php endif; ?>

				<div class="import-preview-scroll">
					<table class="table import-preview-table align-middle">
						<thead>
							<tr>
								<th style="min-width:44px;" class="text-center">
									<input type="checkbox" id="previewCheckAll" class="form-check-input" checked title="Select/Deselect all">
								</th>
								<th style="min-width:52px;">Row</th>
								<th style="min-width:130px;">Action</th>
								<th style="min-width:220px;">Product Name</th>
								<th style="min-width:150px;">ISBN</th>
								<th style="min-width:120px;">SKU</th>
								<?php if ($preview_type === 'textbook'): ?>
									<th style="min-width:205px;">Publisher</th>
									<?php if ($is_website_preview): ?>
										<th style="min-width:155px;">Board</th>
										<th style="min-width:170px;">Grades</th>
										<th style="min-width:170px;">Subjects</th>
									<?php endif; ?>
								<?php elseif ($is_website_preview && $preview_type === 'notebook'): ?>
									<th style="min-width:205px;">Brand</th>
								<?php elseif ($is_website_preview && $preview_type === 'stationery'): ?>
									<th style="min-width:185px;">Category</th>
									<th style="min-width:185px;">Brand</th>
									<th style="min-width:155px;">Colour</th>
								<?php endif; ?>
								<th style="min-width:100px;">MRP</th>
								<th style="min-width:115px;">Selling Price</th>
								<th style="min-width:88px;">GST %</th>
								<th style="min-width:110px;">HSN</th>
								<th style="min-width:115px;">Status</th>
								<?php if (!empty($has_pos_books)): ?>
									<th style="min-width:130px;">Website</th>
								<?php endif; ?>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($import_preview['rows'] as $idx => $pr): ?>
								<?php
								$is_err = ($pr['action'] === 'error');
								$is_upd = ($pr['action'] === 'update');
								$row_cls = $is_err ? 'table-danger' : ($is_upd ? 'table-info' : '');
								$nf = isset($pr['new_flags']) && is_array($pr['new_flags']) ? $pr['new_flags'] : array();
								?>
								<tr class="<?php echo $row_cls; ?>">
									<td class="text-center pt-2">
										<input type="checkbox" name="rows[<?php echo $idx; ?>][include]" value="1" class="form-check-input preview-row-chk" <?php echo !$is_err ? 'checked' : ''; ?>>
										<input type="hidden" name="rows[<?php echo $idx; ?>][line]" value="<?php echo (int) $pr['line']; ?>">
										<input type="hidden" name="rows[<?php echo $idx; ?>][raw_json]" value="<?php echo htmlspecialchars(json_encode($pr['raw']), ENT_QUOTES, 'UTF-8'); ?>">
									</td>
									<td class="pt-2 fw-semibold text-muted"><?php echo (int) $pr['line']; ?></td>
									<td class="pt-2">
										<?php if ($is_err): ?>
											<span class="badge bg-danger">Error</span>
											<div class="small text-danger mt-1 preview-err-text"><?php echo htmlspecialchars($pr['error']); ?></div>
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
									<?php if ($preview_type === 'textbook'): ?>
										<td>
											<?php echo $render_master_select('rows[' . $idx . '][publisher]', isset($pr['publisher']) ? $pr['publisher'] : '', isset($lookup_options['publishers']) ? $lookup_options['publishers'] : array(), !empty($nf['publisher'])); ?>
										</td>
										<?php if ($is_website_preview): ?>
											<td>
												<?php echo $render_master_select('rows[' . $idx . '][board]', isset($pr['board']) ? $pr['board'] : '', isset($lookup_options['boards']) ? $lookup_options['boards'] : array(), !empty($nf['board'])); ?>
											</td>
											<td>
												<input type="text" list="previewGradesList" name="rows[<?php echo $idx; ?>][grades]" value="<?php echo htmlspecialchars(isset($pr['grades']) ? $pr['grades'] : ''); ?>" class="form-control form-control-sm" placeholder="Comma-separated">
												<?php if (!empty($nf['grades'])): ?>
													<span class="badge bg-warning text-dark mt-1 preview-new-badge">New: <?php echo htmlspecialchars(implode(', ', $nf['grades'])); ?></span>
												<?php endif; ?>
											</td>
											<td>
												<input type="text" list="previewSubjectsList" name="rows[<?php echo $idx; ?>][subjects]" value="<?php echo htmlspecialchars(isset($pr['subjects']) ? $pr['subjects'] : ''); ?>" class="form-control form-control-sm" placeholder="Comma-separated">
												<?php if (!empty($nf['subjects'])): ?>
													<span class="badge bg-warning text-dark mt-1 preview-new-badge">New: <?php echo htmlspecialchars(implode(', ', $nf['subjects'])); ?></span>
												<?php endif; ?>
											</td>
										<?php endif; ?>
									<?php elseif ($is_website_preview && $preview_type === 'notebook'): ?>
										<td>
											<?php echo $render_master_select('rows[' . $idx . '][brand]', isset($pr['brand']) ? $pr['brand'] : '', isset($lookup_options['brands']) ? $lookup_options['brands'] : array(), !empty($nf['brand'])); ?>
										</td>
									<?php elseif ($is_website_preview && $preview_type === 'stationery'): ?>
										<td>
											<?php echo $render_master_select('rows[' . $idx . '][category]', isset($pr['category']) ? $pr['category'] : '', isset($lookup_options['categories']) ? $lookup_options['categories'] : array(), !empty($nf['category'])); ?>
										</td>
										<td>
											<?php echo $render_master_select('rows[' . $idx . '][brand]', isset($pr['brand']) ? $pr['brand'] : '', isset($lookup_options['brands']) ? $lookup_options['brands'] : array(), !empty($nf['brand'])); ?>
										</td>
										<td>
											<?php echo $render_master_select('rows[' . $idx . '][colour]', isset($pr['colour']) ? $pr['colour'] : '', isset($lookup_options['colours']) ? $lookup_options['colours'] : array(), !empty($nf['colour'])); ?>
										</td>
									<?php endif; ?>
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
										<select name="rows[<?php echo $idx; ?>][status]" class="form-select form-select-sm no-select2">
											<option value="active" <?php echo ($pr['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
											<option value="inactive" <?php echo ($pr['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
										</select>
									</td>
									<?php if (!empty($has_pos_books)): ?>
										<td>
											<select name="rows[<?php echo $idx; ?>][show_on_website]" class="form-select form-select-sm no-select2">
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
					<small class="text-muted">Tip: Scroll horizontally to review all columns. Fix invalid rows inline, switch dropdowns to existing master items, and check their box to include them.</small>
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
		if (all) {
			all.addEventListener('change', function() {
				document.querySelectorAll('.preview-row-chk').forEach(function(cb) {
					cb.checked = all.checked;
				});
			});
		}
		document.querySelectorAll('.preview-master-select').forEach(function(sel) {
			sel.addEventListener('change', function() {
				var opt = sel.options[sel.selectedIndex];
				var badge = sel.parentNode ? sel.parentNode.querySelector('.preview-new-badge') : null;
				if (badge) {
					badge.style.display = (opt && opt.getAttribute('data-is-new') === '1') ? '' : 'none';
				}
			});
		});
	})();
	</script>
<?php endif; ?>
