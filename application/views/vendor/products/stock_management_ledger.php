<?php
	$ledger_items = isset($ledger_items) && is_array($ledger_items) ? $ledger_items : array();
	$search_q = isset($search_q) ? (string)$search_q : '';
	$date_from = isset($date_from) ? (string)$date_from : '';
	$date_to = isset($date_to) ? (string)$date_to : '';
	$dates_applied = !empty($dates_applied);
	$current_page = isset($current_page) ? (int)$current_page : 1;
	$total_pages = isset($total_pages) ? (int)$total_pages : 1;
	$total_rows = isset($total_rows) ? (int)$total_rows : 0;
?>
<div class="stock-ledger-page">
	<div class="d-flex align-items-center gap-2 mb-2">
		<a href="<?php echo base_url('products/stock_management'); ?>" class="stock-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6 class="mb-0">Stock Ledger</h6>
			<small class="text-muted">
				<?php if ($dates_applied): ?>
					Period balances from <?php echo htmlspecialchars(date('d M Y', strtotime($date_from))); ?>
					to <?php echo htmlspecialchars(date('d M Y', strtotime($date_to))); ?>
				<?php else: ?>
					Select From &amp; To dates, then Apply to load the ledger
				<?php endif; ?>
			</small>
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
	.stock-ledger-page .sl-card {
		background: #fff;
		border: 1px solid #d8e0ea;
		border-radius: 6px;
		padding: 0.4rem 0.55rem;
		margin-bottom: 0.5rem;
	}
	.stock-ledger-page .sl-filters {
		display: flex;
		flex-wrap: wrap;
		align-items: flex-end;
		gap: 0.35rem 0.5rem;
		width: 100%;
	}
	.stock-ledger-page .sl-filters .sf {
		display: flex;
		flex-direction: column;
		min-width: 0;
		flex: 1 1 0;
	}
	.stock-ledger-page .sl-filters .sf-search { flex: 2 1 180px; }
	.stock-ledger-page .sl-filters label {
		font-size: 0.65rem;
		font-weight: 600;
		margin-bottom: 0.05rem;
		color: #475569;
	}
	.stock-ledger-page .sl-filters .form-control-sm,
	.stock-ledger-page .sl-filters .form-select-sm {
		height: 30px;
		min-height: 30px;
		padding: 0.15rem 0.4rem;
		font-size: 0.75rem;
		width: 100%;
	}
	.stock-ledger-page .sl-filters .sf-actions {
		display: flex;
		align-items: center;
		gap: 0.3rem;
		height: 30px;
		flex: 0 0 auto;
	}
	.stock-ledger-page .sl-filters .sf-actions .btn {
		height: 30px;
		min-height: 30px;
		padding: 0 0.65rem;
		font-size: 0.72rem;
		line-height: 1;
		display: inline-flex;
		align-items: center;
	}
	.stock-ledger-page .sl-btn-back,
	.stock-ledger-page .sl-btn-reset,
	.stock-ledger-page .sl-btn-export {
		border: 1px solid #cbd5e1 !important;
		color: #334155 !important;
		background: #fff !important;
	}
	.stock-ledger-page .sl-btn-back:hover,
	.stock-ledger-page .sl-btn-reset:hover,
	.stock-ledger-page .sl-btn-export:hover {
		background: #f1f5f9 !important;
		border-color: #94a3b8 !important;
		color: #0f172a !important;
	}
	.stock-ledger-page .sl-count {
		font-size: 0.7rem;
		color: #64748b;
		margin-bottom: 0.35rem;
	}
	.stock-ledger-page .sl-acc {
		border: 1px solid #d8e0ea;
		border-radius: 6px;
		overflow: hidden;
		background: #fff;
	}
	.stock-ledger-page .sl-acc .accordion-item {
		border: 0;
		border-bottom: 1px solid #e2e8f0;
	}
	.stock-ledger-page .sl-acc .accordion-item:last-child {
		border-bottom: 0;
	}
	.stock-ledger-page .sl-row {
		display: flex;
		align-items: stretch;
		width: 100%;
		background: #fff;
	}
	.stock-ledger-page .sl-acc .accordion-button {
		padding: 0.4rem 0.55rem;
		font-size: 0.8rem;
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
	.stock-ledger-page .sl-head-left {
		min-width: 0;
	}
	.stock-ledger-page .sl-name {
		font-weight: 650;
		font-size: 0.8rem;
		color: #0f172a;
		line-height: 1.25;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}
	.stock-ledger-page .sl-meta {
		font-size: 0.65rem;
		color: #64748b;
		line-height: 1.2;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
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
		padding: 0.12rem 0.4rem;
		border-radius: 4px;
		line-height: 1.2;
	}
	.stock-ledger-page .sl-tag .k {
		font-size: 0.6rem;
		text-transform: uppercase;
		letter-spacing: .03em;
		opacity: 0.85;
	}
	.stock-ledger-page .sl-tag .v {
		font-weight: 750;
	}
	.stock-ledger-page .sl-tag-open {
		background: #dcfce7;
		color: #166534;
	}
	.stock-ledger-page .sl-tag-close {
		background: #fee2e2;
		color: #b91c1c;
	}
	.stock-ledger-page .sl-export-btn {
		font-size: 0.65rem;
		padding: 0 0.45rem;
		line-height: 1.2;
		white-space: nowrap;
		align-self: center;
		margin-right: 0.45rem;
		flex: 0 0 auto;
		height: 26px;
		display: inline-flex;
		align-items: center;
	}
	.stock-ledger-page .sl-count-row {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 0.5rem;
		flex-wrap: wrap;
		margin-bottom: 0.35rem;
	}
	.stock-ledger-page .accordion-body {
		padding: 0.45rem 0.55rem 0.55rem;
		background: #fafbfc;
		border-top: 1px solid #eef2f7;
	}
	.stock-ledger-page .sl-period-bar {
		display: flex;
		flex-wrap: wrap;
		gap: 0.75rem 1.25rem;
		font-size: 0.72rem;
		margin-bottom: 0.4rem;
		padding: 0.3rem 0.4rem;
		background: #fff;
		border: 1px solid #e2e8f0;
		border-radius: 4px;
	}
	.stock-ledger-page .sl-period-bar strong { font-weight: 700; }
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
		padding: 0.25rem 0.35rem !important;
		font-size: 0.72rem;
		vertical-align: middle;
		border-color: #c5d0de !important;
		white-space: nowrap;
	}
	.stock-ledger-page .sl-table-wrap thead th {
		background: var(--vendor-sidebar-bg, var(--vendor-primary, #1e293b)) !important;
		color: #fff !important;
		font-size: 0.62rem;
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
		color: var(--vendor-primary, #7539ff);
		font-weight: 650;
		text-decoration: none;
	}
	.stock-ledger-page .ref-link:hover { text-decoration: underline; }
	.stock-ledger-page .sl-empty {
		text-align: center;
		padding: 1.25rem 0.75rem;
		color: #94a3b8;
		font-size: 0.8rem;
	}
	.stock-ledger-page .sl-loading {
		text-align: center;
		padding: 0.75rem;
		color: #64748b;
		font-size: 0.75rem;
	}
	</style>

	<div class="sl-card">
		<form method="get" action="<?php echo base_url('products/stock_management/ledger'); ?>" class="sl-filters" id="stockLedgerFilterForm">
			<div class="sf">
				<label>From <span class="text-danger">*</span></label>
				<input type="date" name="date_from" id="ledgerDateFrom" class="form-control form-control-sm" value="<?php echo htmlspecialchars($date_from); ?>" required>
			</div>
			<div class="sf">
				<label>To <span class="text-danger">*</span></label>
				<input type="date" name="date_to" id="ledgerDateTo" class="form-control form-control-sm" value="<?php echo htmlspecialchars($date_to); ?>" required>
			</div>
			<div class="sf sf-search">
				<label>Search</label>
				<input type="text" name="q" class="form-control form-control-sm" value="<?php echo htmlspecialchars($search_q); ?>" placeholder="Product, type, size, id..." <?php echo $dates_applied ? '' : 'disabled'; ?>>
			</div>
			<div class="sf-actions">
				<button type="submit" class="btn btn-sm btn-primary">Apply</button>
				<a href="<?php echo base_url('products/stock_management/ledger'); ?>" class="btn btn-sm sl-btn-reset">Reset</a>
			</div>
		</form>
	</div>

	<?php if (!$dates_applied): ?>
		<div class="sl-card">
			<div class="sl-empty">
				Select <strong>From</strong> and <strong>To</strong> dates above, then click <strong>Apply</strong> to load stock ledger.
			</div>
		</div>
	<?php else: ?>
	<div class="sl-count-row">
		<div class="sl-count mb-0">
			<?php echo (int)$total_rows; ?> product<?php echo $total_rows === 1 ? '' : 's'; ?> · period balances
		</div>
		<a href="<?php echo base_url('products/stock_management/ledger/export?' . http_build_query(array(
			'q' => $search_q,
			'date_from' => $date_from,
			'date_to' => $date_to
		))); ?>" class="btn btn-sm py-0 px-2 sl-btn-export">Export All</a>
	</div>

	<?php if (empty($ledger_items)): ?>
		<div class="sl-card">
			<div class="sl-empty">No products found. Try another search.</div>
		</div>
	<?php else: ?>
		<div class="accordion sl-acc" id="stockLedgerAcc">
			<?php foreach ($ledger_items as $i => $it): ?>
				<?php
					$acc_id = 'slItem' . $i;
					$key = (string)$it['item_type'] . '|' . (int)$it['item_ref_id'] . '|' . (string)$it['variation_key'];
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
										<div class="sl-name"><?php echo htmlspecialchars((string)$it['product_name']); ?></div>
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
							<a class="btn btn-sm sl-btn-export sl-export-btn"
								href="<?php echo base_url('products/stock_management/ledger/export_item?' . http_build_query(array(
									'item_type' => $it['item_type'],
									'item_ref_id' => $it['item_ref_id'],
									'variation_key' => $it['variation_key'],
									'school_id' => $it['school_id'],
									'branch_id' => $it['branch_id'],
									'date_from' => $date_from,
									'date_to' => $date_to,
									'product_name' => $it['product_name']
								))); ?>">Export</a>
						</div>
					</h2>
					<div id="<?php echo $acc_id; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $acc_id; ?>" data-bs-parent="#stockLedgerAcc">
						<div class="accordion-body">
							<div class="sl-period-bar">
								<span class="sl-tag sl-tag-open"><span class="k">Opening</span><span class="v"><?php echo number_format((float)$it['opening_qty'], 0); ?></span></span>
								<span class="sl-in">&darr; IN: <strong><?php echo number_format((float)$it['total_in'], 0); ?></strong></span>
								<span class="sl-out">&uarr; OUT: <strong><?php echo number_format((float)$it['total_out'], 0); ?></strong></span>
								<span class="sl-tag sl-tag-close"><span class="k">Closing</span><span class="v"><?php echo number_format((float)$it['closing_qty'], 0); ?></span></span>
								<a class="ms-auto" style="font-size:0.7rem;" href="<?php echo base_url('products/stock_management/history?' . http_build_query(array(
									'item_type' => $it['item_type'],
									'item_ref_id' => $it['item_ref_id'],
									'variation_key' => $it['variation_key'],
									'school_id' => $it['school_id'],
									'branch_id' => $it['branch_id'],
									'date_from' => $date_from,
									'date_to' => $date_to
								))); ?>">Full history</a>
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

	<?php if ($total_pages > 1): ?>
	<div class="d-flex justify-content-end mt-2 mb-1">
		<nav>
			<ul class="pagination pagination-sm mb-0">
				<?php
					$page_params = array(
						'q' => $search_q,
						'date_from' => $date_from,
						'date_to' => $date_to
					);
				?>
				<?php if ($current_page > 1): ?>
					<li class="page-item"><a class="page-link" href="<?php echo base_url('products/stock_management/ledger?' . http_build_query(array_merge($page_params, array('page' => $current_page - 1)))); ?>">Prev</a></li>
				<?php endif; ?>
				<?php for ($p = max(1, $current_page - 2); $p <= min($total_pages, $current_page + 2); $p++): ?>
					<li class="page-item <?php echo ($p === $current_page) ? 'active' : ''; ?>">
						<a class="page-link" href="<?php echo base_url('products/stock_management/ledger?' . http_build_query(array_merge($page_params, array('page' => $p)))); ?>"><?php echo $p; ?></a>
					</li>
				<?php endfor; ?>
				<?php if ($current_page < $total_pages): ?>
					<li class="page-item"><a class="page-link" href="<?php echo base_url('products/stock_management/ledger?' . http_build_query(array_merge($page_params, array('page' => $current_page + 1)))); ?>">Next</a></li>
				<?php endif; ?>
			</ul>
		</nav>
	</div>
	<?php endif; ?>
	<?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var dateFrom = <?php echo json_encode($date_from); ?>;
	var dateTo = <?php echo json_encode($date_to); ?>;
	var datesApplied = <?php echo $dates_applied ? 'true' : 'false'; ?>;
	var itemUrl = <?php echo json_encode(base_url('products/stock_management/ledger_item')); ?>;
	var form = document.getElementById('stockLedgerFilterForm');
	var fromInput = document.getElementById('ledgerDateFrom');
	var toInput = document.getElementById('ledgerDateTo');

	if (form && fromInput && toInput) {
		form.addEventListener('submit', function(e) {
			if (!fromInput.value || !toInput.value) {
				e.preventDefault();
				alert('Please select both From and To dates.');
				return false;
			}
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
