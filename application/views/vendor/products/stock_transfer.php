<?php
	$warehouses = isset($warehouses) && is_array($warehouses) ? $warehouses : array();
	$recent_transfers = isset($recent_transfers) && is_array($recent_transfers) ? $recent_transfers : array();
	$warehouse_count = isset($warehouse_count) ? (int)$warehouse_count : count($warehouses);
	$total_items = count($recent_transfers);
	$can_transfer = ($warehouse_count >= 2);

	ob_start();
?>
	<a href="<?php echo base_url('products/stock_management'); ?>" class="btn btn-outline-secondary btn-sm"><i class="isax isax-box me-1"></i>Stock List</a>
	<a href="<?php echo base_url('warehouses'); ?>" class="btn btn-outline-secondary btn-sm"><i class="isax isax-building-4 me-1"></i>Warehouses</a>
	<?php if ($can_transfer): ?>
		<a href="<?php echo base_url('products/stock_transfer/create'); ?>" class="btn btn-primary btn-sm"><i class="isax isax-add me-1"></i>New Transfer</a>
	<?php else: ?>
		<button type="button" class="btn btn-primary btn-sm" disabled title="Add at least two warehouses"><i class="isax isax-add me-1"></i>New Transfer</button>
	<?php endif; ?>
<?php
	$st_actions = ob_get_clean();
	$this->load->view('vendor/layouts/partials/page_topbar', array(
		'title' => 'Stock Transfer',
		'subtitle' => 'Home · Products · Stock Transfer',
		'back_url' => base_url('products/stock_management'),
		'actions_html' => $st_actions
	));
?>
<style>
.st-list-page .erp-kpi-row { margin-bottom: 0.85rem; }
.st-list-page .badge-in {
	background: #dcfce7;
	color: #166534;
	font-weight: 650;
	font-size: 0.68rem;
}
.st-list-page .badge-out {
	background: #fee2e2;
	color: #b91c1c;
	font-weight: 650;
	font-size: 0.68rem;
}
.st-list-page .st-product-cell {
	min-width: 140px;
	max-width: 260px;
	white-space: normal;
	line-height: 1.25;
}
.st-list-page .st-product-meta {
	display: block;
	font-size: 0.68rem;
	color: #64748b;
	margin-top: 0.1rem;
}
.st-list-page .st-empty {
	padding: 1.5rem 0.75rem;
	text-align: center;
	color: #94a3b8;
}
.st-list-page .st-empty strong {
	display: block;
	color: #64748b;
	margin-bottom: 0.2rem;
}
</style>

<?php
	$kpi_cards = array(
		array(
			'label' => 'Warehouses',
			'value' => $warehouse_count,
			'theme' => 'is-blue',
			'icon' => 'isax-building-4',
			'url' => base_url('warehouses'),
		),
		array(
			'label' => 'Recent Lines',
			'value' => $total_items,
			'theme' => 'is-teal',
			'icon' => 'isax-document-text',
			'url' => '#stListTable',
		),
		array(
			'label' => $can_transfer ? 'Ready to Transfer' : 'Warehouses Needed',
			'value' => $can_transfer ? $warehouse_count : max(0, 2 - $warehouse_count),
			'theme' => $can_transfer ? 'is-green' : 'is-amber',
			'icon' => $can_transfer ? 'isax-layer' : 'isax-info-circle',
			'url' => $can_transfer ? base_url('products/stock_transfer/create') : base_url('warehouses/add'),
		),
	);
?>

<div class="st-list-page">
	<?php if (!$can_transfer): ?>
		<div class="alert alert-warning py-2 mb-3">
			Add at least two active warehouses before transferring stock.
			<a href="<?php echo base_url('warehouses/add'); ?>" class="alert-link">Add warehouse</a>
		</div>
	<?php endif; ?>

	<div class="erp-kpi-row">
		<?php foreach ($kpi_cards as $card): ?>
			<a href="<?php echo htmlspecialchars($card['url']); ?>" class="erp-kpi-card <?php echo htmlspecialchars($card['theme']); ?>">
				<div class="erp-kpi-copy">
					<div class="erp-kpi-label"><?php echo htmlspecialchars($card['label']); ?></div>
					<div class="erp-kpi-value"><?php echo number_format((int)$card['value']); ?></div>
				</div>
				<span class="erp-kpi-icon" aria-hidden="true"><i class="isax <?php echo htmlspecialchars($card['icon']); ?>"></i></span>
			</a>
		<?php endforeach; ?>
	</div>

	<form class="erp-filter-bar" onsubmit="return false;">
		<div class="erp-filter-row">
			<div class="erp-filter-field is-search">
				<label class="erp-filter-label">Search</label>
				<div class="erp-filter-search">
					<i class="isax isax-search-normal-1"></i>
					<input type="text" id="stListSearch" class="form-control" placeholder="Product, warehouse, remarks, by…">
				</div>
			</div>
			<div class="erp-filter-field">
				<label class="erp-filter-label">Direction</label>
				<select id="stListDir" class="form-select">
					<option value="">All</option>
					<option value="OUT">OUT</option>
					<option value="IN">IN</option>
				</select>
			</div>
			<div class="erp-filter-actions">
				<button type="button" class="btn btn-outline-secondary btn-sm" id="stListReset">Reset</button>
			</div>
		</div>
	</form>

	<div class="erp-table-card card">
		<div class="erp-table-card-head">
			<h6>Recent Transfers</h6>
			<div class="erp-table-meta"><span id="stListVisible"><?php echo (int)$total_items; ?></span> shown</div>
		</div>
		<div class="card-body pt-0">
			<div class="table-responsive">
				<table class="table table-bordered table-hover align-middle erp-table mb-0" id="stListTable">
					<thead>
						<tr>
							<th>Date</th>
							<th>Product</th>
							<th>Direction</th>
							<th class="text-end">Qty</th>
							<th>Warehouse</th>
							<th>By</th>
							<th>Remarks</th>
						</tr>
					</thead>
					<tbody>
						<?php if (!empty($recent_transfers)): ?>
							<?php foreach ($recent_transfers as $r): ?>
								<?php
									$dir = isset($r['direction']) ? (string)$r['direction'] : '';
									$type = isset($r['item_type']) ? (string)$r['item_type'] : '';
									$var = isset($r['variation_key']) ? (string)$r['variation_key'] : '';
									$search_blob = strtolower(trim(
										(string)$r['product_name'] . ' ' .
										(string)$r['location_name'] . ' ' .
										(string)$r['remarks'] . ' ' .
										(isset($r['actor']) ? (string)$r['actor'] : '') . ' ' .
										$type . ' ' . $var . ' ' . $dir
									));
								?>
								<tr data-dir="<?php echo htmlspecialchars($dir); ?>" data-search="<?php echo htmlspecialchars($search_blob); ?>">
									<td class="text-nowrap"><?php echo htmlspecialchars((string)$r['created_at']); ?></td>
									<td class="st-product-cell">
										<span class="fw-semibold"><?php echo htmlspecialchars((string)$r['product_name']); ?></span>
										<?php if ($type !== '' && $type !== '-'): ?>
											<span class="st-product-meta"><?php echo htmlspecialchars(ucfirst($type)); ?><?php echo ($var !== '' && $var !== 'default') ? (' · ' . htmlspecialchars($var)) : ''; ?></span>
										<?php endif; ?>
									</td>
									<td class="text-nowrap">
										<span class="badge <?php echo ($dir === 'IN') ? 'badge-in' : 'badge-out'; ?>"><?php echo htmlspecialchars($dir); ?></span>
									</td>
									<td class="text-end text-nowrap fw-semibold"><?php echo (int)$r['qty']; ?></td>
									<td class="text-nowrap"><?php echo htmlspecialchars((string)$r['location_name']); ?></td>
									<td class="text-nowrap"><?php echo htmlspecialchars(isset($r['actor']) ? (string)$r['actor'] : '-'); ?></td>
									<td><span class="erp-cell-clamp" title="<?php echo htmlspecialchars((string)$r['remarks']); ?>"><?php echo htmlspecialchars((string)$r['remarks']); ?></span></td>
								</tr>
							<?php endforeach; ?>
						<?php else: ?>
							<tr class="st-empty-placeholder">
								<td colspan="7">
									<div class="st-empty">
										<strong>No warehouse transfers yet</strong>
										<?php if ($can_transfer): ?>
											<a href="<?php echo base_url('products/stock_transfer/create'); ?>">Create your first transfer</a>
										<?php else: ?>
											Add warehouses, then transfer stock between them.
										<?php endif; ?>
									</div>
								</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<script>
(function(){
	var qEl = document.getElementById('stListSearch');
	var dirEl = document.getElementById('stListDir');
	var resetBtn = document.getElementById('stListReset');
	var visibleEl = document.getElementById('stListVisible');
	var rows = Array.prototype.slice.call(document.querySelectorAll('#stListTable tbody tr[data-search]'));
	function applyFilter(){
		var q = (qEl && qEl.value ? qEl.value : '').toLowerCase().trim();
		var dir = dirEl ? (dirEl.value || '') : '';
		var shown = 0;
		rows.forEach(function(tr){
			var hay = tr.getAttribute('data-search') || '';
			var rowDir = tr.getAttribute('data-dir') || '';
			var ok = true;
			if (dir && rowDir !== dir) ok = false;
			if (ok && q) {
				var terms = q.split(/\s+/).filter(Boolean);
				for (var i = 0; i < terms.length; i++) {
					if (hay.indexOf(terms[i]) === -1) { ok = false; break; }
				}
			}
			tr.style.display = ok ? '' : 'none';
			if (ok) shown++;
		});
		if (visibleEl) visibleEl.textContent = String(shown);
	}
	if (qEl) qEl.addEventListener('input', applyFilter);
	if (dirEl) dirEl.addEventListener('change', applyFilter);
	if (resetBtn) resetBtn.addEventListener('click', function(){
		if (qEl) qEl.value = '';
		if (dirEl) dirEl.value = '';
		applyFilter();
	});
})();
</script>
