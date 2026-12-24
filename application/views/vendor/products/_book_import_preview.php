<?php if (!empty($import_preview)): ?>
	<?php
	$preview_type = isset($import_preview['type']) ? $import_preview['type'] : 'textbook';
	$is_website_preview = (!isset($import_preview['import_target']) || $import_preview['import_target'] !== 'system');
	$lookup_options = isset($import_preview['lookup_options']) && is_array($import_preview['lookup_options']) ? $import_preview['lookup_options'] : array();
	$new_masters = isset($import_preview['new_masters']) && is_array($import_preview['new_masters']) ? $import_preview['new_masters'] : array();
	$preview_columns = isset($import_preview['columns']) && is_array($import_preview['columns']) ? $import_preview['columns'] : array();

	$column_labels = array(
		'product_name' => 'Product Name',
		'display_name' => 'Display Name',
		'isbn' => 'ISBN',
		'barcode' => 'Barcode',
		'sku' => 'SKU',
		'publisher' => 'Publisher',
		'board' => 'Board',
		'grade_age_type' => 'Grade/Age Type',
		'grades' => 'Grades',
		'ages' => 'Ages',
		'subjects' => 'Subjects',
		'types' => 'Types',
		'brand' => 'Brand',
		'category' => 'Category',
		'subcategory' => 'Subcategory',
		'colour' => 'Colour',
		'min_quantity' => 'Min Quantity',
		'product_origin' => 'Product Origin',
		'product_description' => 'Description',
		'gst_percentage' => 'GST %',
		'gst_type' => 'GST Type',
		'cost_price' => 'Cost Price',
		'mrp' => 'MRP',
		'selling_price' => 'Selling Price',
		'product_code' => 'Product Code',
		'hsn' => 'HSN',
		'days_to_exchange' => 'Days to Exchange',
		'pointers' => 'Pointers',
		'size' => 'Size',
		'binding_type' => 'Binding Type',
		'no_of_pages' => 'Pages',
		'packaging_length' => 'Length',
		'packaging_width' => 'Width',
		'packaging_height' => 'Height',
		'packaging_weight' => 'Weight',
		'meta_title' => 'Meta Title',
		'meta_keywords' => 'Meta Keywords',
		'meta_description' => 'Meta Description',
		'is_individual' => 'Is Individual',
		'is_set' => 'Is Set',
		'status' => 'Status',
	);

	$master_option_keys = array(
		'publisher' => 'publishers',
		'board' => 'boards',
		'brand' => 'brands',
		'category' => 'categories',
		'subcategory' => 'subcategories',
		'colour' => 'colours',
	);
	$list_option_keys = array(
		'grades' => 'grades',
		'ages' => 'ages',
		'subjects' => 'subjects',
		'types' => 'types',
	);
	$select_options = array(
		'status' => array('active', 'inactive'),
		'grade_age_type' => array('grade', 'age'),
		'binding_type' => array('center_binding', 'perfect_binding', 'spiral_binding'),
		'gst_type' => array('igst', 'cgst_sgst'),
		'is_individual' => array('0', '1'),
		'is_set' => array('0', '1'),
	);
	$number_columns = array('min_quantity', 'gst_percentage', 'cost_price', 'mrp', 'selling_price', 'days_to_exchange', 'no_of_pages', 'packaging_length', 'packaging_width', 'packaging_height', 'packaging_weight');
	$textarea_columns = array('product_description', 'pointers', 'meta_keywords', 'meta_description');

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
		$html = '<select name="' . htmlspecialchars($name_attr, ENT_QUOTES, 'UTF-8') . '" class="form-select form-select-sm preview-master-select no-select2" data-preview-field="1">';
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
			min-width: 140px;
		}
		.import-preview-wrap .import-preview-table textarea.form-control {
			height: 68px;
			min-height: 68px;
			min-width: 220px;
			white-space: pre-wrap;
		}
		.import-preview-wrap .import-preview-table .form-control:focus,
		.import-preview-wrap .import-preview-table .form-select:focus {
			border-color: #6366f1;
			box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.14);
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
					<small class="text-muted">Review every website column. Edit any field inline, switch master dropdowns, or uncheck rows to skip before confirming. Matching uses ISBN only.</small>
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

			<?php echo form_open($preview_submit_url, array('id' => 'catalogImportConfirmForm')); ?>
				<input type="hidden" name="import_action" value="confirm">
				<input type="hidden" name="import_target" value="<?php echo htmlspecialchars($import_preview['import_target']); ?>">
				<input type="hidden" name="rows_json" id="catalogImportRowsJson" value="">

				<?php foreach ($list_option_keys as $list_col => $option_key): ?>
					<?php if (!empty($lookup_options[$option_key])): ?>
						<datalist id="previewList_<?php echo htmlspecialchars($list_col); ?>">
							<?php foreach ($lookup_options[$option_key] as $opt): ?>
								<option value="<?php echo htmlspecialchars($opt); ?>">
							<?php endforeach; ?>
						</datalist>
					<?php endif; ?>
				<?php endforeach; ?>

				<div class="import-preview-scroll">
					<table class="table import-preview-table align-middle" id="catalogImportPreviewTable">
						<thead>
							<tr>
								<th style="min-width:44px;" class="text-center">
									<input type="checkbox" id="previewCheckAll" class="form-check-input" checked title="Select/Deselect all">
								</th>
								<th style="min-width:52px;">Row</th>
								<th style="min-width:130px;">Action</th>
								<?php foreach ($preview_columns as $column): ?>
									<th style="min-width:150px;"><?php echo htmlspecialchars(isset($column_labels[$column]) ? $column_labels[$column] : ucwords(str_replace('_', ' ', $column))); ?></th>
								<?php endforeach; ?>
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
								$values = isset($pr['values']) && is_array($pr['values']) ? $pr['values'] : array();
								$nf = isset($pr['new_flags']) && is_array($pr['new_flags']) ? $pr['new_flags'] : array();
								?>
								<tr class="<?php echo $row_cls; ?>" data-preview-row="1">
									<td class="text-center pt-2">
										<input type="checkbox" name="rows[<?php echo $idx; ?>][include]" value="1" class="form-check-input preview-row-chk" data-preview-include="1" <?php echo !$is_err ? 'checked' : ''; ?>>
										<input type="hidden" name="rows[<?php echo $idx; ?>][line]" value="<?php echo (int) $pr['line']; ?>" data-preview-line="1">
										<input type="hidden" name="rows[<?php echo $idx; ?>][raw_json]" value="<?php echo htmlspecialchars(json_encode($pr['raw']), ENT_QUOTES, 'UTF-8'); ?>" data-preview-raw="1">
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
									<?php foreach ($preview_columns as $column): ?>
										<?php
										$current = isset($values[$column]) ? $values[$column] : (isset($pr[$column]) ? $pr[$column] : '');
										$field_name = 'rows[' . $idx . '][' . $column . ']';
										?>
										<td>
											<?php if (isset($master_option_keys[$column]) && isset($lookup_options[$master_option_keys[$column]])): ?>
												<?php echo $render_master_select($field_name, $current, $lookup_options[$master_option_keys[$column]], !empty($nf[$column])); ?>
											<?php elseif (isset($select_options[$column])): ?>
												<select name="<?php echo htmlspecialchars($field_name); ?>" class="form-select form-select-sm no-select2" data-preview-field="1" data-preview-column="<?php echo htmlspecialchars($column); ?>">
													<?php if ($column !== 'status'): ?>
														<option value="">-- Select --</option>
													<?php endif; ?>
													<?php foreach ($select_options[$column] as $opt): ?>
														<option value="<?php echo htmlspecialchars($opt); ?>" <?php echo ((string) $current === (string) $opt) ? 'selected' : ''; ?>><?php echo htmlspecialchars($opt); ?></option>
													<?php endforeach; ?>
												</select>
											<?php elseif (in_array($column, $textarea_columns, TRUE)): ?>
												<textarea name="<?php echo htmlspecialchars($field_name); ?>" class="form-control form-control-sm" data-preview-field="1" data-preview-column="<?php echo htmlspecialchars($column); ?>"><?php echo htmlspecialchars($current); ?></textarea>
											<?php elseif (in_array($column, $number_columns, TRUE)): ?>
												<input type="number" step="<?php echo in_array($column, array('min_quantity', 'days_to_exchange', 'no_of_pages'), TRUE) ? '1' : '0.01'; ?>" name="<?php echo htmlspecialchars($field_name); ?>" value="<?php echo htmlspecialchars($current); ?>" class="form-control form-control-sm" data-preview-field="1" data-preview-column="<?php echo htmlspecialchars($column); ?>">
											<?php else: ?>
												<input type="text" <?php echo isset($list_option_keys[$column]) ? 'list="previewList_' . htmlspecialchars($column) . '"' : ''; ?> name="<?php echo htmlspecialchars($field_name); ?>" value="<?php echo htmlspecialchars($current); ?>" class="form-control form-control-sm" data-preview-field="1" data-preview-column="<?php echo htmlspecialchars($column); ?>" <?php echo isset($list_option_keys[$column]) ? 'placeholder="Comma-separated"' : ''; ?>>
												<?php if (!empty($nf[$column]) && is_array($nf[$column])): ?>
													<span class="badge bg-warning text-dark mt-1 preview-new-badge">New: <?php echo htmlspecialchars(implode(', ', $nf[$column])); ?></span>
												<?php endif; ?>
											<?php endif; ?>
										</td>
									<?php endforeach; ?>
									<?php if (!empty($has_pos_books)): ?>
										<td>
											<select name="rows[<?php echo $idx; ?>][show_on_website]" class="form-select form-select-sm no-select2" data-preview-website="1">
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
					<small class="text-muted">Scroll horizontally to review all website columns. ISBN is required. The same ISBN updates that product; a new ISBN creates one.</small>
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
		var form = document.getElementById('catalogImportConfirmForm');
		if (!form) return;
		form.addEventListener('submit', function() {
			var rows = [];
			document.querySelectorAll('#catalogImportPreviewTable tbody tr[data-preview-row]').forEach(function(tr) {
				var include = tr.querySelector('[data-preview-include]');
				var line = tr.querySelector('[data-preview-line]');
				var raw = tr.querySelector('[data-preview-raw]');
				var row = {
					include: include && include.checked ? 1 : 0,
					line: line ? line.value : '',
					raw_json: raw ? raw.value : ''
				};
				tr.querySelectorAll('[data-preview-field]').forEach(function(field) {
					var column = field.getAttribute('data-preview-column');
					if (!column && field.name) {
						var match = field.name.match(/\[([^\]]+)\]$/);
						column = match ? match[1] : '';
					}
					if (column) {
						row[column] = field.value;
					}
				});
				var website = tr.querySelector('[data-preview-website]');
				if (website) {
					row.show_on_website = website.value;
				}
				rows.push(row);
			});
			var jsonField = document.getElementById('catalogImportRowsJson');
			if (jsonField) {
				jsonField.value = JSON.stringify(rows);
			}
		});
	})();
	</script>
<?php endif; ?>
