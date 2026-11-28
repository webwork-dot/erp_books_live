<div class="stock-page">
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
	<div>
		<h6 class="mb-0">Stock Management</h6>
		<small class="text-muted">Uniforms / books stock by size</small>
	</div>
	<div class="d-flex gap-1 flex-wrap">
		<button type="button" class="btn btn-outline-info btn-sm py-0 px-2" id="openOutOfStockMsgBtn">Out of Stock Msg</button>
		<a href="<?php echo base_url('products/stock_management/ledger'); ?>" class="btn btn-outline-secondary btn-sm py-0 px-2">Stock Ledger</a>
		<a href="<?php echo base_url('products/stock_management/update'); ?>" class="btn btn-primary btn-sm py-0 px-2">Adjust Stock</a>
		<a href="<?php echo base_url('products/stock_management/import'); ?>" class="btn btn-outline-primary btn-sm py-0 px-2">Import</a>
		<a href="<?php echo base_url('products/stock_management/export'); ?>" class="btn btn-outline-success btn-sm py-0 px-2">Export CSV</a>
	</div>
</div>
<style>
.stock-page .form-label {
	font-size: 0.68rem;
	font-weight: 600;
	margin-bottom: 0.05rem;
	line-height: 1.15;
}
.stock-page .card {
	border: 1px solid #d8e0ea;
	border-radius: 6px;
}
.stock-page .card-body {
	padding: 0.55rem 0.7rem;
}
.stock-page .stock-filter-card {
	border-radius: 6px;
}
.stock-page .stock-filter-card .card-body {
	padding: 0.3rem 0.45rem;
}
.stock-page .form-control-sm,
.stock-page .form-select-sm {
	height: 30px;
	min-height: 30px;
	padding: 0.15rem 0.45rem;
	font-size: 0.78rem;
	line-height: 1.2;
}
.stock-page .card-header {
	padding: 0.4rem 0.7rem;
	font-size: 0.8rem;
	background: #f8fafc;
	border-bottom: 1px solid #e2e8f0;
}
.stock-table-wrap {
	overflow-x: auto;
	-webkit-overflow-scrolling: touch;
}
.stock-table-wrap .table {
	min-width: 780px;
	margin-bottom: 0;
	border-collapse: collapse;
}
.stock-col-product .stock-product-meta {
	display: block;
	font-size: 0.65rem;
	color: #64748b;
	line-height: 1.25;
	margin-top: 0.1rem;
	white-space: normal;
}
.stock-table-wrap .table th,
.stock-table-wrap .table td {
	vertical-align: middle;
	white-space: nowrap;
	padding: 0.28rem 0.4rem !important;
	font-size: 0.75rem;
	border-color: #c5d0de !important;
}
.stock-table-wrap .table thead th {
	background: var(--vendor-sidebar-bg, var(--vendor-primary, #1e293b)) !important;
	color: #fff !important;
	font-size: 0.68rem;
	text-transform: uppercase;
	letter-spacing: .03em;
	font-weight: 650;
}
.stock-col-product {
	min-width: 160px;
	max-width: 240px;
	white-space: normal !important;
	line-height: 1.2;
}
.stock-col-school {
	min-width: 120px;
	max-width: 170px;
	white-space: normal !important;
	line-height: 1.2;
}
.stock-col-action {
	min-width: 150px;
}
.stock-col-action .d-flex {
	flex-wrap: nowrap;
	gap: 0.3rem;
}
.stock-col-action .btn {
	padding: 0.15rem 0.5rem;
	font-size: 0.7rem;
	line-height: 1.25;
	border-radius: 4px;
	white-space: nowrap;
}
.stock-thumb {
	width: 32px;
	height: 32px;
	object-fit: cover;
	border-radius: 3px;
	border: 1px solid #e2e8f0;
	background: #f8fafc;
	display: block;
}
.stock-oos-badge {
	display: inline-block;
	font-size: 0.65rem;
	font-weight: 650;
	padding: 0.12rem 0.35rem;
	border-radius: 3px;
	background: #fee2e2;
	color: #b91c1c;
	white-space: nowrap;
}
.stock-low-badge {
	display: inline-block;
	font-size: 0.62rem;
	font-weight: 650;
	padding: 0.1rem 0.3rem;
	border-radius: 3px;
	background: #fef3c7;
	color: #92400e;
	margin-left: 0.2rem;
}
.stock-page .stock-hint {
	font-size: 0.68rem;
	color: #64748b;
	line-height: 1.2;
	white-space: nowrap;
}
.stock-page .stock-filters {
	display: flex;
	flex-wrap: wrap;
	align-items: flex-end;
	gap: 0.25rem 0.4rem;
}
.stock-page .stock-filters .sf-field {
	display: flex;
	flex-direction: column;
	min-width: 0;
}
.stock-page .stock-filters .sf-search { flex: 1 1 160px; max-width: 240px; }
.stock-page .stock-filters .sf-school { flex: 1 1 130px; max-width: 180px; }
.stock-page .stock-filters .sf-board { flex: 0 1 90px; max-width: 110px; }
.stock-page .stock-filters .sf-low { flex: 0 0 68px; }
.stock-page .stock-filters .sf-stock { flex: 0 1 100px; max-width: 120px; }
.stock-page .stock-filters .sf-actions {
	display: flex;
	flex-direction: row;
	align-items: center;
	gap: 0.3rem;
	flex: 0 0 auto;
	height: 30px;
}
.stock-page .stock-filters .sf-actions .btn {
	height: 30px;
	min-height: 30px;
	padding: 0 0.6rem;
	font-size: 0.75rem;
	line-height: 1;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	box-sizing: border-box;
}
</style>

<?php
	$has_uniform_feature = !empty($has_uniform_feature);
	$stock_colspan = $has_uniform_feature ? 8 : 5;
?>
<?php if (!$tables_ready): ?>
	<div class="alert alert-warning py-2">
		Stock tables are not available yet. Enable <code>stock_management</code> and sync vendor features first.
	</div>
<?php else: ?>
	<div class="card mb-2 stock-filter-card">
		<div class="card-body">
			<form method="get" action="<?php echo base_url('products/stock_management'); ?>">
			<div class="stock-filters">
				<div class="sf-field sf-search">
					<label class="form-label">Search</label>
					<input type="text" name="q" value="<?php echo htmlspecialchars((string)$search_q); ?>" class="form-control form-control-sm" placeholder="Product, size, type, id">
				</div>
				<div class="sf-field sf-school">
					<label class="form-label">School</label>
					<select name="school_id" class="form-select form-select-sm">
						<option value="">All Schools</option>
						<?php foreach ($schools as $s): ?>
							<option value="<?php echo (int)$s['id']; ?>" <?php echo ((int)$filter_school_id === (int)$s['id']) ? 'selected' : ''; ?>>
								<?php echo htmlspecialchars((string)$s['school_name']); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="sf-field sf-board">
					<label class="form-label">Board</label>
					<select name="board_id" class="form-select form-select-sm">
						<option value="">All</option>
						<?php foreach ($boards as $b): ?>
							<option value="<?php echo (int)$b['id']; ?>" <?php echo ((int)$filter_board_id === (int)$b['id']) ? 'selected' : ''; ?>>
								<?php echo htmlspecialchars((string)$b['board_name']); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="sf-field sf-stock">
					<label class="form-label">Stock Filter</label>
					<select name="stock_filter" class="form-select form-select-sm">
						<option value="ALL" <?php echo ((string)$stock_filter === 'ALL') ? 'selected' : ''; ?>>All</option>
						<option value="IN" <?php echo ((string)$stock_filter === 'IN') ? 'selected' : ''; ?>>In Stock</option>
						<option value="OUT" <?php echo ((string)$stock_filter === 'OUT') ? 'selected' : ''; ?>>Out of Stock</option>
					</select>
				</div>
				<div class="sf-actions">
					<button type="submit" class="btn btn-sm btn-primary">Apply</button>
					<a href="<?php echo base_url('products/stock_management'); ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
				</div>
			</div>
			</form>
		</div>
	</div>

		<div class="card mb-2">
			<div class="card-body p-0">
				<div class="stock-table-wrap">
					<table class="table table-sm table-bordered mb-0">
						<thead>
							<tr>
								<th style="min-width: 48px;">Img</th>
								<th class="stock-col-product">Product</th>
								<?php if ($has_uniform_feature): ?>
									<th style="min-width: 70px;">Size</th>
									<th style="min-width: 70px;">Gender</th>
									<th class="stock-col-school">School</th>
								<?php endif; ?>
								<th style="min-width: 110px;">Total Qty</th>
								<th style="min-width: 130px;">Last Update</th>
								<th style="min-width: 140px;">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($stock_rows)): ?>
								<?php
									$placeholder_img = base_url('assets/template/img/placeholder-image.png');
								?>
								<?php foreach ($stock_rows as $i => $row): ?>
									<?php
										$qty_val = (float)$row['qty_available'];
										$is_out = ($qty_val <= 0);
										$is_low = (!$is_out && $qty_val <= (float)$low_stock_threshold);
										$img_url = $placeholder_img;
										if (!empty($row['image_path'])) {
											$img_path = trim((string)$row['image_path']);
											$img_url = (strpos($img_path, 'http://') === 0 || strpos($img_path, 'https://') === 0)
												? $img_path
												: (rtrim(get_vendor_domain_url(), '/') . '/' . ltrim($img_path, '/'));
										}
										$meta_parts = array();
										$type_name = trim((string)$row['uniform_type_name']);
										$board_name = trim((string)$row['board_name']);
										$grade_name = trim((string)$row['grade_name']);
										if ($type_name !== '' && $type_name !== '-') { $meta_parts[] = $type_name; }
										if ($board_name !== '' && $board_name !== '-') { $meta_parts[] = $board_name; }
										if ($grade_name !== '' && $grade_name !== '-') { $meta_parts[] = $grade_name; }
									?>
									<tr>
										<td>
											<img
												src="<?php echo htmlspecialchars($img_url); ?>"
												alt="<?php echo htmlspecialchars((string)$row['product_name']); ?>"
												class="stock-thumb"
												onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($placeholder_img); ?>';">
										</td>
										<td class="stock-col-product">
											<?php echo htmlspecialchars((string)$row['product_name']); ?>
											<?php if (!empty($meta_parts)): ?>
												<span class="stock-product-meta"><?php echo htmlspecialchars(implode(' · ', $meta_parts)); ?></span>
											<?php endif; ?>
										</td>
										<?php if ($has_uniform_feature): ?>
											<td><?php echo htmlspecialchars((string)$row['variation_key']); ?></td>
											<td><?php echo htmlspecialchars((string)$row['gender']); ?></td>
											<td class="stock-col-school">
												<?php echo htmlspecialchars((string)$row['school_name']); ?>
												<?php if (!empty($row['branch_name'])): ?>
													<div><small class="text-muted"><?php echo htmlspecialchars((string)$row['branch_name']); ?></small></div>
												<?php endif; ?>
											</td>
										<?php endif; ?>
										<td>
											<?php if ($is_out): ?>
												<span class="stock-oos-badge">Out of Stock</span>
											<?php else: ?>
												<strong><?php echo (int)round($qty_val); ?></strong>
												<?php if ($is_low): ?>
													<span class="stock-low-badge">Low</span>
												<?php endif; ?>
											<?php endif; ?>
										</td>
										<td>
											<?php if (!empty($row['last_stock_update'])): ?>
												<?php echo date('d-m-Y h:i A', strtotime($row['last_stock_update'])); ?>
											<?php else: ?>
												<span class="text-muted">-</span>
											<?php endif; ?>
										</td>
										<td>
											<div class="d-flex gap-1">
												<?php
													$stock_update_qs = http_build_query(array(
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
														'current_qty' => (int)round((float)$row['qty_available'])
													));
												?>
												<a href="<?php echo base_url('products/stock_management/update?' . $stock_update_qs); ?>" class="btn btn-sm btn-primary">
													Adjust Stock
												</a>
												<?php
													$stock_history_qs = http_build_query(array(
														'item_type' => (string)$row['item_type'],
														'item_ref_id' => (int)$row['item_ref_id'],
														'variation_key' => (string)$row['variation_key'],
														'school_id' => isset($row['school_id']) ? (int)$row['school_id'] : 0,
														'branch_id' => isset($row['branch_id']) ? (int)$row['branch_id'] : 0
													));
												?>
												<a href="<?php echo base_url('products/stock_management/history?' . $stock_history_qs); ?>" class="btn btn-sm btn-outline-secondary">
													History
												</a>
											</div>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr>
									<td colspan="<?php echo (int)$stock_colspan; ?>" class="text-center text-muted py-3">No product rows found for stock management.</td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>

	<?php if (!empty($total_pages) && $total_pages > 1): ?>
	<div class="d-flex justify-content-end mt-2 mb-1">
		<nav>
			<ul class="pagination pagination-sm mb-0">
				<?php
				$base_params = array(
					'q' => $search_q,
					'school_id' => $filter_school_id,
					'board_id' => $filter_board_id,
					'low_stock' => $low_stock_threshold,
					'stock_filter' => $stock_filter
				);
				?>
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
	</div>
	<?php endif; ?>

<?php endif; ?>
</div>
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
});
</script>
