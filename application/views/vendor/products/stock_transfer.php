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
.st-list-page .st-sno {
	width: 44px;
	text-align: center;
	color: #94a3b8;
	font-variant-numeric: tabular-nums;
	font-weight: 600;
	font-size: 0.72rem;
}
.st-list-page .st-date {
	font-size: 0.74rem;
	color: #475569;
	line-height: 1.25;
}
.st-list-page .st-date-time {
	display: block;
	font-size: 0.66rem;
	color: #94a3b8;
}
.st-list-page .st-route {
	min-width: 160px;
	max-width: 240px;
	white-space: normal;
	line-height: 1.35;
}
.st-list-page .st-route-from,
.st-list-page .st-route-to {
	display: block;
	font-weight: 650;
	color: #1e293b;
}
.st-list-page .st-route-arrow {
	display: block;
	font-size: 0.66rem;
	color: #94a3b8;
	margin: 0.05rem 0;
}
.st-list-page .st-items-cell {
	min-width: 160px;
	max-width: 260px;
	white-space: normal;
	line-height: 1.35;
}
.st-list-page .st-items-count {
	display: inline-flex;
	align-items: center;
	gap: 0.25rem;
	font-size: 0.72rem;
	font-weight: 700;
	color: #1e3a8a;
	background: #e8eef8;
	border-radius: 999px;
	padding: 0.1rem 0.45rem;
	margin-bottom: 0.2rem;
}
.st-list-page .st-items-preview {
	display: block;
	font-size: 0.74rem;
	color: #334155;
}
.st-list-page .st-items-more {
	display: block;
	font-size: 0.66rem;
	color: #94a3b8;
	margin-top: 0.1rem;
}
.st-list-page .st-qty {
	font-variant-numeric: tabular-nums;
}
.st-list-page .st-actor {
	font-size: 0.74rem;
	color: #475569;
}
.st-list-page .st-remark-cell {
	min-width: 140px;
	max-width: 220px;
	white-space: normal;
}
.st-list-page .st-remark-text {
	font-size: 0.76rem;
	color: #334155;
	line-height: 1.35;
	display: -webkit-box;
	-webkit-line-clamp: 2;
	-webkit-box-orient: vertical;
	overflow: hidden;
}
.st-list-page .st-remark-text.is-empty {
	color: #94a3b8;
	font-style: italic;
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
.st-remark-modal .st-remark-meta {
	display: grid;
	grid-template-columns: 88px 1fr;
	gap: 0.35rem 0.65rem;
	font-size: 0.78rem;
	margin-bottom: 0.85rem;
	padding-bottom: 0.75rem;
	border-bottom: 1px solid #e2e8f0;
}
.st-remark-modal .st-remark-meta dt {
	margin: 0;
	color: #94a3b8;
	font-weight: 600;
}
.st-remark-modal .st-remark-meta dd {
	margin: 0;
	color: #334155;
}
.st-remark-modal .table {
	font-size: 0.78rem;
	margin-bottom: 0;
}
.st-remark-modal .table th {
	font-size: 0.68rem;
	text-transform: uppercase;
	letter-spacing: .03em;
	color: #64748b;
	background: #f8fafc;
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
			'label' => 'Recent Transfers',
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
							<th class="text-center" style="width:48px;">#</th>
							<th>Date</th>
							<th>Route</th>
							<th>Items</th>
							<th class="text-end">Qty</th>
							<th>By</th>
							<th>Remarks</th>
							<th class="text-end" style="width:72px;"></th>
						</tr>
					</thead>
					<tbody>
						<?php if (!empty($recent_transfers)): ?>
							<?php foreach ($recent_transfers as $r): ?>
								<?php
									$from = isset($r['from_name']) ? (string)$r['from_name'] : '';
									$to = isset($r['to_name']) ? (string)$r['to_name'] : '';
									$note = isset($r['note']) ? trim((string)$r['note']) : '';
									$actor = isset($r['actor']) ? (string)$r['actor'] : '-';
									$created = isset($r['created_at']) ? (string)$r['created_at'] : '-';
									$items = isset($r['items']) && is_array($r['items']) ? $r['items'] : array();
									$item_count = isset($r['item_count']) ? (int)$r['item_count'] : count($items);
									$total_qty = isset($r['total_qty']) ? (float)$r['total_qty'] : 0;
									$date_parts = preg_split('/\s+/', $created, 2);
									$date_day = isset($date_parts[0]) ? $date_parts[0] : $created;
									$date_time = isset($date_parts[1]) ? $date_parts[1] : '';
									$preview_names = array();
									$search_parts = array($from, $to, $note, $actor, $created);
									foreach ($items as $it) {
										$pname = isset($it['product_name']) ? (string)$it['product_name'] : '';
										if ($pname !== '') {
											$preview_names[] = $pname;
											$search_parts[] = $pname;
										}
										if (!empty($it['item_type'])) $search_parts[] = (string)$it['item_type'];
										if (!empty($it['remarks'])) $search_parts[] = (string)$it['remarks'];
									}
									$preview = array_slice($preview_names, 0, 2);
									$more = max(0, $item_count - count($preview));
									$search_blob = strtolower(trim(implode(' ', $search_parts)));
									$payload = array(
										'created_at' => $created,
										'from_name' => $from !== '' ? $from : '-',
										'to_name' => $to !== '' ? $to : '-',
										'note' => $note,
										'actor' => $actor,
										'total_qty' => $total_qty,
										'item_count' => $item_count,
										'items' => $items
									);
								?>
								<tr data-search="<?php echo htmlspecialchars($search_blob); ?>">
									<td class="st-sno st-sno-cell">1</td>
									<td class="text-nowrap">
										<span class="st-date">
											<?php echo htmlspecialchars($date_day); ?>
											<?php if ($date_time !== ''): ?>
												<span class="st-date-time"><?php echo htmlspecialchars($date_time); ?></span>
											<?php endif; ?>
										</span>
									</td>
									<td class="st-route">
										<span class="st-route-from"><?php echo htmlspecialchars($from !== '' ? $from : '-'); ?></span>
										<span class="st-route-arrow"><i class="isax isax-arrow-right-3"></i> transferred to</span>
										<span class="st-route-to"><?php echo htmlspecialchars($to !== '' ? $to : '-'); ?></span>
									</td>
									<td class="st-items-cell">
										<span class="st-items-count"><?php echo (int)$item_count; ?> item<?php echo $item_count === 1 ? '' : 's'; ?></span>
										<?php if (!empty($preview)): ?>
											<span class="st-items-preview"><?php echo htmlspecialchars(implode(', ', $preview)); ?></span>
										<?php endif; ?>
										<?php if ($more > 0): ?>
											<span class="st-items-more">+<?php echo (int)$more; ?> more</span>
										<?php endif; ?>
									</td>
									<td class="text-end text-nowrap fw-semibold st-qty"><?php echo number_format($total_qty); ?></td>
									<td class="text-nowrap"><span class="st-actor"><?php echo htmlspecialchars($actor); ?></span></td>
									<td class="st-remark-cell">
										<span class="st-remark-text<?php echo ($note === '') ? ' is-empty' : ''; ?>">
											<?php echo $note !== '' ? htmlspecialchars($note) : 'No note'; ?>
										</span>
									</td>
									<td class="text-end">
										<button
											type="button"
											class="btn btn-outline-primary btn-sm st-view-btn"
											data-bs-toggle="modal"
											data-bs-target="#stTransferModal"
											data-transfer="<?php echo htmlspecialchars(json_encode($payload, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>"
										>View</button>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php else: ?>
							<tr class="st-empty-placeholder">
								<td colspan="8">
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

<div class="modal fade st-remark-modal" id="stTransferModal" tabindex="-1" aria-labelledby="stTransferModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="stTransferModalLabel">Transfer details</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<dl class="st-remark-meta mb-0">
					<dt>Date</dt><dd id="stModalDate">-</dd>
					<dt>From</dt><dd id="stModalFrom">-</dd>
					<dt>To</dt><dd id="stModalTo">-</dd>
					<dt>By</dt><dd id="stModalBy">-</dd>
					<dt>Items</dt><dd id="stModalCount">-</dd>
					<dt>Total qty</dt><dd id="stModalQty">-</dd>
					<dt>Note</dt><dd id="stModalNote">-</dd>
				</dl>
				<div class="table-responsive">
					<table class="table table-sm table-bordered">
						<thead>
							<tr>
								<th style="width:40px;">#</th>
								<th>Product</th>
								<th>Type</th>
								<th class="text-end">Qty</th>
							</tr>
						</thead>
						<tbody id="stModalItems">
							<tr><td colspan="4" class="text-muted text-center">No items</td></tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
(function(){
	var qEl = document.getElementById('stListSearch');
	var resetBtn = document.getElementById('stListReset');
	var visibleEl = document.getElementById('stListVisible');
	var rows = Array.prototype.slice.call(document.querySelectorAll('#stListTable tbody tr[data-search]'));

	function esc(s){
		var d = document.createElement('div');
		d.textContent = s == null ? '' : String(s);
		return d.innerHTML;
	}

	function renumber(){
		var n = 0;
		rows.forEach(function(tr){
			if (tr.style.display === 'none') return;
			n++;
			var cell = tr.querySelector('.st-sno-cell');
			if (cell) cell.textContent = String(n);
		});
		if (visibleEl) visibleEl.textContent = String(n);
	}

	function applyFilter(){
		var q = (qEl && qEl.value ? qEl.value : '').toLowerCase().trim();
		rows.forEach(function(tr){
			var hay = tr.getAttribute('data-search') || '';
			var ok = true;
			if (q) {
				var terms = q.split(/\s+/).filter(Boolean);
				for (var i = 0; i < terms.length; i++) {
					if (hay.indexOf(terms[i]) === -1) { ok = false; break; }
				}
			}
			tr.style.display = ok ? '' : 'none';
		});
		renumber();
	}

	if (qEl) qEl.addEventListener('input', applyFilter);
	if (resetBtn) resetBtn.addEventListener('click', function(){
		if (qEl) qEl.value = '';
		applyFilter();
	});
	renumber();

	var modalEl = document.getElementById('stTransferModal');
	if (modalEl) {
		modalEl.addEventListener('show.bs.modal', function(ev){
			var btn = ev.relatedTarget;
			if (!btn) return;
			var raw = btn.getAttribute('data-transfer') || '{}';
			var data;
			try { data = JSON.parse(raw); } catch (e) { data = {}; }
			var set = function(id, val){
				var el = document.getElementById(id);
				if (el) el.textContent = val;
			};
			var items = Array.isArray(data.items) ? data.items : [];
			var note = (data.note || '').trim();
			set('stModalDate', data.created_at || '-');
			set('stModalFrom', data.from_name || '-');
			set('stModalTo', data.to_name || '-');
			set('stModalBy', data.actor || '-');
			set('stModalCount', String(data.item_count != null ? data.item_count : items.length));
			set('stModalQty', String(Math.round(Number(data.total_qty) || 0)));
			set('stModalNote', note !== '' ? note : 'No note');

			var body = document.getElementById('stModalItems');
			if (!body) return;
			if (!items.length) {
				body.innerHTML = '<tr><td colspan="4" class="text-muted text-center">No items</td></tr>';
				return;
			}
			var html = '';
			items.forEach(function(it, idx){
				var type = String(it.item_type || '-').replace(/_/g, ' ');
				var varKey = it.variation_key && it.variation_key !== 'default' ? (' · ' + it.variation_key) : '';
				html += '<tr>';
				html += '<td class="text-muted">' + (idx + 1) + '</td>';
				html += '<td><span class="fw-semibold">' + esc(it.product_name || '-') + '</span></td>';
				html += '<td class="text-capitalize">' + esc(type) + esc(varKey) + '</td>';
				html += '<td class="text-end fw-semibold">' + esc(Math.round(Number(it.qty) || 0)) + '</td>';
				html += '</tr>';
			});
			body.innerHTML = html;
		});
	}
})();
</script>
