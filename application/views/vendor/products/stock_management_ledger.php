<?php
	$ledger_items = isset($ledger_items) && is_array($ledger_items) ? $ledger_items : array();
	$search_q = isset($search_q) ? (string)$search_q : '';
	$date_from = isset($date_from) ? (string)$date_from : '';
	$date_to = isset($date_to) ? (string)$date_to : '';
	$dates_applied = !empty($dates_applied);
	$current_page = isset($current_page) ? (int)$current_page : 1;
	$total_pages = isset($total_pages) ? (int)$total_pages : 1;
	$total_rows = isset($total_rows) ? (int)$total_rows : 0;
	$per_page = isset($per_page) ? (int)$per_page : 40;
	$filter_warehouse_id = isset($filter_warehouse_id) ? (int)$filter_warehouse_id : 0;
	$warehouses = isset($warehouses) && is_array($warehouses) ? $warehouses : array();
	$sr_start = ($current_page - 1) * $per_page;
	$list_count = count($ledger_items);
	$showing_from = $list_count > 0 ? $sr_start + 1 : 0;
	$showing_to = $list_count > 0 ? min($total_rows, $sr_start + $list_count) : 0;
	$allowed_per_page = array(10, 20, 25, 40, 50, 100);

	$base_params = array(
		'q' => $search_q,
		'warehouse_id' => $filter_warehouse_id,
		'date_from' => $date_from,
		'date_to' => $date_to,
		'per_page' => $per_page
	);
	$export_params = array(
		'q' => $search_q,
		'warehouse_id' => $filter_warehouse_id,
		'date_from' => $date_from,
		'date_to' => $date_to
	);
	$export_url = base_url('products/stock_management/ledger/export?' . http_build_query($export_params));
	$pg_params_for_perpage = $base_params;
	unset($pg_params_for_perpage['per_page']);
	$pg_params_str = http_build_query(array_filter($pg_params_for_perpage, function ($v) {
		return $v !== '' && $v !== null;
	}));

	ob_start();
?>
	<a href="<?php echo base_url('products/stock_management'); ?>" class="btn btn-outline-secondary btn-sm"><i class="isax isax-arrow-left-2 me-1"></i>Stock List</a>
<?php
	$ledger_actions = ob_get_clean();
	$this->load->view('vendor/layouts/partials/page_topbar', array(
		'title' => 'Stock Ledger',
		'subtitle' => 'Home · Products · Stock Management · Ledger',
		'back_url' => base_url('products/stock_management'),
		'actions_html' => $ledger_actions
	));
?>
<style>
.stock-ledger-page .erp-filter-field.is-wh { flex: 1.1 1 0; min-width: 150px; }
.stock-ledger-page .erp-filter-field.is-date { flex: 0.85 1 0; min-width: 130px; }
.stock-ledger-page .erp-filter-field.is-search { flex: 1.4 1 0; min-width: 160px; }
.stock-ledger-page .sl-acc {
	border: 0;
	border-radius: 0;
	overflow: visible;
	background: transparent;
}
.stock-ledger-page .sl-acc .accordion-item {
	border: 0;
	border-bottom: 1px solid #e2e8f0;
	background: #fff;
}
.stock-ledger-page .sl-acc .accordion-item:last-child { border-bottom: 0; }
.stock-ledger-page .sl-row {
	display: flex;
	align-items: stretch;
	width: 100%;
	background: #fff;
}
.stock-ledger-page .sl-acc .accordion-button {
	padding: 0.55rem 0.75rem;
	font-size: 0.82rem;
	background: #fff !important;
	color: #0f172a !important;
	box-shadow: none !important;
	gap: 0.5rem;
	flex: 1 1 auto;
	min-width: 0;
}
.stock-ledger-page .sl-acc .accordion-button:not(.collapsed) {
	background: #f8fafc !important;
	color: #0f172a !important;
	box-shadow: none !important;
}
.stock-ledger-page .sl-acc .accordion-button:focus {
	box-shadow: none !important;
	border-color: transparent;
}
.stock-ledger-page .sl-acc .accordion-button::after {
	width: 0.75rem;
	height: 0.75rem;
	background-size: 0.75rem;
	margin-left: 0.35rem;
	flex-shrink: 0;
}
.stock-ledger-page .sl-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.55rem;
	width: 100%;
	min-width: 0;
}
.stock-ledger-page .sl-head-left { min-width: 0; }
.stock-ledger-page .sl-sr {
	display: inline-block;
	min-width: 1.5rem;
	color: #64748b;
	font-size: 0.75rem;
	font-weight: 600;
	margin-right: 0.35rem;
}
.stock-ledger-page .sl-name {
	font-weight: 650;
	font-size: 0.82rem;
	color: #0f172a;
	line-height: 1.25;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.stock-ledger-page .sl-meta {
	font-size: 0.68rem;
	color: #64748b;
	line-height: 1.2;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
	margin-top: 0.1rem;
}
.stock-ledger-page .sl-bal {
	display: flex;
	align-items: center;
	gap: 0.35rem;
	flex: 0 0 auto;
	white-space: nowrap;
}
.stock-ledger-page .sl-tag {
	display: inline-flex;
	align-items: center;
	gap: 0.25rem;
	font-size: 0.68rem;
	font-weight: 700;
	padding: 0.15rem 0.45rem;
	border-radius: 4px;
	line-height: 1.2;
}
.stock-ledger-page .sl-tag .k {
	font-size: 0.6rem;
	text-transform: uppercase;
	letter-spacing: .03em;
	opacity: 0.85;
}
.stock-ledger-page .sl-tag .v { font-weight: 750; }
.stock-ledger-page .sl-tag-open { background: #dcfce7; color: #166534; }
.stock-ledger-page .sl-tag-close { background: #fee2e2; color: #b91c1c; }
.stock-ledger-page .sl-export-btn {
	align-self: center;
	margin-right: 0.55rem;
	flex: 0 0 auto;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 30px;
	height: 30px;
	border-radius: 6px;
	border: 1px solid #e2e8f0;
	background: #fff;
	color: #334155;
	text-decoration: none;
	line-height: 1;
}
.stock-ledger-page .sl-export-btn:hover {
	background: #166534;
	border-color: #166534;
	color: #fff;
}
.stock-ledger-page .accordion-body {
	padding: 0.55rem 0.75rem 0.7rem;
	background: #fafbfc;
	border-top: 1px solid #eef2f7;
}
.stock-ledger-page .sl-period-bar {
	display: flex;
	flex-wrap: wrap;
	align-items: center;
	gap: 0.75rem 1.1rem;
	font-size: 0.74rem;
	margin-bottom: 0.45rem;
	padding: 0.35rem 0.5rem;
	background: #fff;
	border: 1px solid #e2e8f0;
	border-radius: 4px;
}
.stock-ledger-page .sl-in { color: #166534; }
.stock-ledger-page .sl-out { color: #b91c1c; }
.stock-ledger-page .sl-table-wrap {
	border: 1px solid #d8e0ea;
	border-radius: 4px;
	overflow: auto;
	background: #fff;
	max-height: 320px;
}
.stock-ledger-page .sl-table-wrap .table {
	margin-bottom: 0;
	min-width: 640px;
}
.stock-ledger-page .sl-table-wrap th,
.stock-ledger-page .sl-table-wrap td {
	padding: 0.28rem 0.4rem !important;
	font-size: 0.74rem;
	vertical-align: middle;
	border-color: #c5d0de !important;
	white-space: nowrap;
}
.stock-ledger-page .sl-table-wrap thead th {
	background: var(--vendor-sidebar-bg, var(--vendor-primary, #1e293b)) !important;
	color: #fff !important;
	font-size: 0.65rem;
	text-transform: uppercase;
	letter-spacing: .03em;
	position: sticky;
	top: 0;
	z-index: 1;
}
.stock-ledger-page .badge-in {
	display: inline-block;
	background: #dcfce7;
	color: #166534;
	font-size: 0.65rem;
	font-weight: 700;
	padding: 0.08rem 0.3rem;
	border-radius: 3px;
}
.stock-ledger-page .badge-out {
	display: inline-block;
	background: #fee2e2;
	color: #b91c1c;
	font-size: 0.65rem;
	font-weight: 700;
	padding: 0.08rem 0.3rem;
	border-radius: 3px;
}
.stock-ledger-page .ref-link {
	color: var(--vendor-primary, #116B31);
	font-weight: 650;
	text-decoration: none;
}
.stock-ledger-page .ref-link:hover { text-decoration: underline; }
.stock-ledger-page .sl-empty {
	text-align: center;
	padding: 1.5rem 0.75rem;
	color: #94a3b8;
	font-size: 0.85rem;
}
.stock-ledger-page .sl-loading {
	text-align: center;
	padding: 0.75rem;
	color: #64748b;
	font-size: 0.75rem;
}
</style>

<div class="stock-ledger-page">
<form method="get" action="<?php echo base_url('products/stock_management/ledger'); ?>" class="erp-filter-bar is-flat" id="stockLedgerFilterForm" autocomplete="off">
	<input type="hidden" name="per_page" value="<?php echo (int)$per_page; ?>">
	<div class="erp-filter-row">
		<div class="erp-filter-field is-wh">
			<label class="erp-filter-label">Warehouse</label>
			<select name="warehouse_id" id="ledgerFilterWarehouse" class="form-select">
				<option value="0" <?php echo ($filter_warehouse_id <= 0) ? 'selected' : ''; ?>>All Warehouses</option>
				<?php foreach ($warehouses as $w): ?>
					<option value="<?php echo (int)$w['id']; ?>" <?php echo ($filter_warehouse_id === (int)$w['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$w['name']); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="erp-filter-field is-date">
			<label class="erp-filter-label">From <span class="text-danger">*</span></label>
			<input type="date" name="date_from" id="ledgerDateFrom" class="form-control" value="<?php echo htmlspecialchars($date_from); ?>" required>
		</div>
		<div class="erp-filter-field is-date">
			<label class="erp-filter-label">To <span class="text-danger">*</span></label>
			<input type="date" name="date_to" id="ledgerDateTo" class="form-control" value="<?php echo htmlspecialchars($date_to); ?>" required>
		</div>
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="q" id="ledgerFilterSearch" class="form-control" value="<?php echo htmlspecialchars($search_q); ?>" placeholder="Product, type, size, id" autocomplete="off" <?php echo $dates_applied ? '' : 'disabled'; ?>>
			</div>
		</div>
		<div class="erp-filter-actions">
			<button type="submit" class="btn btn-primary btn-sm">Apply</button>
			<a href="<?php echo base_url('products/stock_management/ledger'); ?>" class="erp-filter-reset" title="Reset filters">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
</form>

<div class="erp-table-card card mrg_bottom">
	<div class="erp-table-card-head">
		<div class="erp-table-card-title">
			<h6 class="mb-0">Stock Ledger</h6>
			<div class="erp-table-meta">
				<?php if ($dates_applied): ?>
					<?php echo number_format($total_rows); ?> products ·
					<?php echo htmlspecialchars(date('d M Y', strtotime($date_from))); ?>
					– <?php echo htmlspecialchars(date('d M Y', strtotime($date_to))); ?>
				<?php else: ?>
					Select From &amp; To dates, then Apply
				<?php endif; ?>
			</div>
		</div>
		<div class="erp-table-actions">
			<?php if ($dates_applied): ?>
				<a href="<?php echo htmlspecialchars($export_url); ?>" class="erp-action-btn is-export" title="Export current ledger to CSV">
					<i class="fa fa-file-excel-o"></i>
					<span>Export</span>
				</a>
			<?php endif; ?>
		</div>
	</div>

	<?php if (!$dates_applied): ?>
		<div class="sl-empty">
			Select <strong>From</strong> and <strong>To</strong> dates above, then click <strong>Apply</strong> to load stock ledger.
		</div>
	<?php elseif (empty($ledger_items)): ?>
		<div class="sl-empty">No products found. Try another warehouse or search.</div>
	<?php else: ?>
		<div class="accordion sl-acc" id="stockLedgerAcc">
			<?php foreach ($ledger_items as $i => $it): ?>
				<?php
					$acc_id = 'slItem' . $i;
					$key = (string)$it['item_type'] . '|' . (int)$it['item_ref_id'] . '|' . (string)$it['variation_key'];
					$item_export_qs = http_build_query(array(
						'item_type' => $it['item_type'],
						'item_ref_id' => $it['item_ref_id'],
						'variation_key' => $it['variation_key'],
						'school_id' => $it['school_id'],
						'branch_id' => $it['branch_id'],
						'warehouse_id' => $filter_warehouse_id,
						'date_from' => $date_from,
						'date_to' => $date_to,
						'product_name' => $it['product_name']
					));
					$history_qs = http_build_query(array(
						'item_type' => $it['item_type'],
						'item_ref_id' => $it['item_ref_id'],
						'variation_key' => $it['variation_key'],
						'school_id' => $it['school_id'],
						'branch_id' => $it['branch_id'],
						'warehouse_id' => $filter_warehouse_id,
						'date_from' => $date_from,
						'date_to' => $date_to
					));
				?>
				<div class="accordion-item">
					<h2 class="accordion-header" id="heading<?php echo $acc_id; ?>">
						<div class="sl-row">
							<button class="accordion-button collapsed" type="button"
								data-bs-toggle="collapse"
								data-bs-target="#<?php echo $acc_id; ?>"
								aria-expanded="false"
								aria-controls="<?php echo $acc_id; ?>"
								data-item-type="<?php echo htmlspecialchars((string)$it['item_type']); ?>"
								data-item-ref-id="<?php echo (int)$it['item_ref_id']; ?>"
								data-variation-key="<?php echo htmlspecialchars((string)$it['variation_key']); ?>"
								data-school-id="<?php echo (int)$it['school_id']; ?>"
								data-branch-id="<?php echo (int)$it['branch_id']; ?>"
								data-loaded="0">
								<div class="sl-head">
									<div class="sl-head-left">
										<div class="sl-name">
											<span class="sl-sr"><?php echo (int)($sr_start + $i + 1); ?>.</span>
											<?php echo htmlspecialchars((string)$it['product_name']); ?>
										</div>
										<?php if (!empty($it['meta'])): ?>
											<div class="sl-meta"><?php echo htmlspecialchars((string)$it['meta']); ?></div>
										<?php endif; ?>
									</div>
									<div class="sl-bal">
										<span class="sl-tag sl-tag-open"><span class="k">Opening</span><span class="v"><?php echo number_format((float)$it['opening_qty'], 0); ?></span></span>
										<span class="sl-tag sl-tag-close"><span class="k">Closing</span><span class="v"><?php echo number_format((float)$it['closing_qty'], 0); ?></span></span>
									</div>
								</div>
							</button>
							<a class="sl-export-btn"
								href="<?php echo base_url('products/stock_management/ledger/export_item?' . $item_export_qs); ?>"
								title="Export item" aria-label="Export item">
								<i class="fa fa-file-excel-o"></i>
							</a>
						</div>
					</h2>
					<div id="<?php echo $acc_id; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $acc_id; ?>" data-bs-parent="#stockLedgerAcc">
						<div class="accordion-body">
							<div class="sl-period-bar">
								<span class="sl-tag sl-tag-open"><span class="k">Opening</span><span class="v"><?php echo number_format((float)$it['opening_qty'], 0); ?></span></span>
								<span class="sl-in">&darr; IN: <strong><?php echo number_format((float)$it['total_in'], 0); ?></strong></span>
								<span class="sl-out">&uarr; OUT: <strong><?php echo number_format((float)$it['total_out'], 0); ?></strong></span>
								<span class="sl-tag sl-tag-close"><span class="k">Closing</span><span class="v"><?php echo number_format((float)$it['closing_qty'], 0); ?></span></span>
								<a class="ms-auto" style="font-size:0.72rem;" href="<?php echo base_url('products/stock_management/history?' . $history_qs); ?>">Full history</a>
							</div>
							<div class="sl-detail" data-key="<?php echo htmlspecialchars($key); ?>">
								<div class="sl-loading">Open to load movements…</div>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ($dates_applied): ?>
	<div class="erp-pager pagination_item_block">
		<div class="d-flex align-items-center gap-2 flex-wrap">
			<span class="erp-pager-meta mb-0">
				<?php echo $list_count > 0 ? ('Showing ' . $showing_from . '–' . $showing_to . ' of ' . $total_rows) : '0 records'; ?>
			</span>
			<span class="erp-pager-rows">
				<span>Rows</span>
				<select class="form-select form-select-sm no-select2" id="ledgerPerPageSelect" style="width:auto;min-width:72px;" data-base="<?php echo htmlspecialchars(base_url('products/stock_management/ledger'), ENT_QUOTES); ?>" data-params="<?php echo htmlspecialchars($pg_params_str, ENT_QUOTES); ?>">
					<?php foreach ($allowed_per_page as $opt): ?>
						<option value="<?php echo (int)$opt; ?>" <?php echo ($per_page === (int)$opt) ? 'selected' : ''; ?>><?php echo (int)$opt; ?></option>
					<?php endforeach; ?>
				</select>
			</span>
		</div>
		<?php if ($total_pages > 1): ?>
		<nav>
			<ul class="pagination pagination-sm mb-0">
				<?php if ($current_page > 1): ?>
					<li class="page-item">
						<a class="page-link" href="<?php echo base_url('products/stock_management/ledger?' . http_build_query(array_merge($base_params, array('page' => $current_page - 1)))); ?>">Prev</a>
					</li>
				<?php endif; ?>
				<?php
					$start_page = max(1, (int)$current_page - 2);
					$end_page = min((int)$total_pages, (int)$current_page + 2);
					if ($start_page > 1):
				?>
					<li class="page-item">
						<a class="page-link" href="<?php echo base_url('products/stock_management/ledger?' . http_build_query(array_merge($base_params, array('page' => 1)))); ?>">1</a>
					</li>
					<?php if ($start_page > 2): ?>
						<li class="page-item disabled"><span class="page-link">...</span></li>
					<?php endif; ?>
				<?php endif; ?>
				<?php for ($p = $start_page; $p <= $end_page; $p++): ?>
					<li class="page-item <?php echo ($p === (int)$current_page) ? 'active' : ''; ?>">
						<a class="page-link" href="<?php echo base_url('products/stock_management/ledger?' . http_build_query(array_merge($base_params, array('page' => $p)))); ?>"><?php echo $p; ?></a>
					</li>
				<?php endfor; ?>
				<?php if ($end_page < (int)$total_pages): ?>
					<?php if ($end_page < (int)$total_pages - 1): ?>
						<li class="page-item disabled"><span class="page-link">...</span></li>
					<?php endif; ?>
					<li class="page-item">
						<a class="page-link" href="<?php echo base_url('products/stock_management/ledger?' . http_build_query(array_merge($base_params, array('page' => $total_pages)))); ?>"><?php echo (int)$total_pages; ?></a>
					</li>
				<?php endif; ?>
				<?php if ($current_page < $total_pages): ?>
					<li class="page-item">
						<a class="page-link" href="<?php echo base_url('products/stock_management/ledger?' . http_build_query(array_merge($base_params, array('page' => $current_page + 1)))); ?>">Next</a>
					</li>
				<?php endif; ?>
			</ul>
		</nav>
		<?php endif; ?>
	</div>
	<?php endif; ?>
</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var dateFrom = <?php echo json_encode($date_from); ?>;
	var dateTo = <?php echo json_encode($date_to); ?>;
	var warehouseId = <?php echo json_encode((int)$filter_warehouse_id); ?>;
	var datesApplied = <?php echo $dates_applied ? 'true' : 'false'; ?>;
	var itemUrl = <?php echo json_encode(base_url('products/stock_management/ledger_item')); ?>;
	var form = document.getElementById('stockLedgerFilterForm');
	var fromInput = document.getElementById('ledgerDateFrom');
	var toInput = document.getElementById('ledgerDateTo');
	var perPageSel = document.getElementById('ledgerPerPageSelect');

	if (form && fromInput && toInput) {
		form.addEventListener('submit', function(e) {
			if (!fromInput.value || !toInput.value) {
				e.preventDefault();
				alert('Please select both From and To dates.');
				return false;
			}
		});
	}

	if (perPageSel) {
		perPageSel.addEventListener('change', function() {
			var base = perPageSel.getAttribute('data-base') || '';
			var params = perPageSel.getAttribute('data-params') || '';
			var perPage = perPageSel.value;
			var sep = base.indexOf('?') >= 0 ? '&' : '?';
			var q = params ? (params + '&') : '';
			q += 'per_page=' + encodeURIComponent(perPage) + '&page=1';
			window.location.href = base + sep + q;
		});
	}

	function esc(s) {
		var d = document.createElement('div');
		d.textContent = s == null ? '' : String(s);
		return d.innerHTML;
	}

	function renderHistory(wrap, data) {
		if (!data || !data.history || !data.history.length) {
			wrap.innerHTML = '<div class="sl-loading">No movements in this period</div>';
			return;
		}
		var html = '<div class="sl-table-wrap"><table class="table table-sm table-bordered"><thead><tr>' +
			'<th>Sr</th><th>Date &amp; Time</th><th>Type</th><th>Qty</th><th>Balance</th><th>Reference</th><th>Ref Type</th><th>Remarks</th>' +
			'</tr></thead><tbody>';
		data.history.forEach(function(row) {
			var dir = row.direction === 'IN'
				? '<span class="badge-in">&darr; IN</span>'
				: '<span class="badge-out">&uarr; OUT</span>';
			var ref = row.reference_url
				? '<a class="ref-link" href="' + esc(row.reference_url) + '">' + esc(row.reference) + '</a>'
				: esc(row.reference || '-');
			html += '<tr>' +
				'<td>' + esc(row.sr) + '</td>' +
				'<td>' + esc(row.created_at) + '</td>' +
				'<td>' + dir + '</td>' +
				'<td>' + Math.round(Number(row.qty || 0)) + '</td>' +
				'<td>' + Math.round(Number(row.qty_after || 0)) + '</td>' +
				'<td>' + ref + '</td>' +
				'<td>' + esc(row.source || '-') + '</td>' +
				'<td style="white-space:normal;max-width:160px;">' + esc(row.remarks || '-') + '</td>' +
				'</tr>';
		});
		html += '</tbody></table></div>';
		wrap.innerHTML = html;
	}

	if (datesApplied) {
		document.querySelectorAll('#stockLedgerAcc .accordion-collapse').forEach(function(panel) {
			panel.addEventListener('show.bs.collapse', function() {
				var btn = document.querySelector('[data-bs-target="#' + panel.id + '"]');
				if (!btn || btn.getAttribute('data-loaded') === '1') return;
				var detail = panel.querySelector('.sl-detail');
				if (!detail) return;
				detail.innerHTML = '<div class="sl-loading">Loading movements…</div>';
				var url = itemUrl +
					'?item_type=' + encodeURIComponent(btn.getAttribute('data-item-type') || '') +
					'&item_ref_id=' + encodeURIComponent(btn.getAttribute('data-item-ref-id') || '') +
					'&variation_key=' + encodeURIComponent(btn.getAttribute('data-variation-key') || 'default') +
					'&school_id=' + encodeURIComponent(btn.getAttribute('data-school-id') || '0') +
					'&branch_id=' + encodeURIComponent(btn.getAttribute('data-branch-id') || '0') +
					'&warehouse_id=' + encodeURIComponent(warehouseId || '0') +
					'&date_from=' + encodeURIComponent(dateFrom || '') +
					'&date_to=' + encodeURIComponent(dateTo || '');
				fetch(url)
					.then(function(r) { return r.json(); })
					.then(function(data) {
						if (!data || data.status !== 'success') {
							detail.innerHTML = '<div class="sl-loading text-danger">Failed to load</div>';
							return;
						}
						btn.setAttribute('data-loaded', '1');
						renderHistory(detail, data);
					})
					.catch(function() {
						detail.innerHTML = '<div class="sl-loading text-danger">Failed to load</div>';
					});
			});
		});
	}
});
</script>
