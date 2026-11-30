<?php
	$warehouses = isset($warehouses) ? $warehouses : array();
	$recent_transfers = isset($recent_transfers) ? $recent_transfers : array();
	$has_uniform_feature = !empty($has_uniform_feature);
	$colspan = $has_uniform_feature ? 7 : 5;
?>
<div class="d-flex align-items-center gap-2 mb-2">
	<a href="<?php echo base_url('products/stock_management'); ?>" class="stock-back-btn" title="Back" aria-label="Back">
		<i class="isax isax-arrow-left-2"></i>
	</a>
	<div>
		<h6 class="mb-0">Stock Transfer</h6>
		<small class="text-muted">Move stock warehouse to warehouse</small>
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
.st-page .st-panel {
	background: #fff;
	border: 1px solid #d8e0ea;
	border-radius: 6px;
	padding: 0.45rem 0.6rem;
	margin-bottom: 0.5rem;
}
.st-page .st-title {
	font-size: 0.65rem;
	font-weight: 650;
	letter-spacing: .04em;
	text-transform: uppercase;
	color: #64748b;
	margin-bottom: 0.3rem;
}
.st-page .form-label {
	font-size: 0.68rem;
	font-weight: 600;
	margin-bottom: 0.05rem;
}
.st-page .form-control-sm,
.st-page .form-select-sm {
	height: 30px;
	min-height: 30px;
	padding: 0.15rem 0.45rem;
	font-size: 0.78rem;
}
.st-page .st-row {
	display: flex;
	flex-wrap: nowrap;
	gap: 0.45rem;
	align-items: flex-end;
	width: 100%;
}
.st-page .st-field { display: flex; flex-direction: column; min-width: 0; flex: 1 1 0; }
.st-page .st-from,
.st-page .st-to,
.st-page .st-remarks { max-width: none; }
.st-page .st-search { flex: 1 1 auto; max-width: none; }
.st-page .st-actions { display: flex; gap: 0.3rem; height: 30px; align-items: center; flex: 0 0 auto; }
.st-page .st-actions .btn {
	height: 30px;
	padding: 0 0.65rem;
	font-size: 0.75rem;
	display: inline-flex;
	align-items: center;
}
@media (max-width: 767.98px) {
	.st-page .st-row { flex-wrap: wrap; }
	.st-page .st-field { flex: 1 1 100%; }
}
.st-page .table th,
.st-page .table td {
	padding: 0.28rem 0.4rem !important;
	font-size: 0.75rem;
	vertical-align: middle;
}
.st-page .table thead th {
	background: var(--vendor-sidebar-bg, #1e293b) !important;
	color: #fff !important;
	font-size: 0.68rem;
	text-transform: uppercase;
}
.st-page .qty-input { width: 70px; min-width: 70px; }
.st-page .st-empty {
	text-align: center;
	color: #94a3b8;
	padding: 1rem 0.5rem;
}
.st-page .st-suggest {
	position: absolute;
	z-index: 20;
	left: 0; right: 0;
	max-height: 220px;
	overflow: auto;
	display: none;
}
.st-page .badge-in { background: #dcfce7; color: #166534; }
.st-page .badge-out { background: #fee2e2; color: #b91c1c; }
</style>

<div class="st-page">
	<?php if ($this->session->flashdata('success')): ?>
		<div class="alert alert-success py-2"><?php echo htmlspecialchars((string)$this->session->flashdata('success')); ?></div>
	<?php endif; ?>
	<?php if ($this->session->flashdata('error')): ?>
		<div class="alert alert-danger py-2"><?php echo htmlspecialchars((string)$this->session->flashdata('error')); ?></div>
	<?php endif; ?>

	<?php if (count($warehouses) < 2): ?>
		<div class="alert alert-warning py-2 mb-2">
			Add at least two Purchase In warehouses to transfer stock between them.
		</div>
	<?php endif; ?>

	<form id="stockTransferForm" method="post" action="<?php echo base_url('products/stock_transfer/save'); ?>">
		<div class="st-panel">
			<div class="st-title">Transfer setup</div>
			<div class="st-row">
				<div class="st-field st-from">
					<label class="form-label">From warehouse</label>
					<select name="from_key" id="stFrom" class="form-select form-select-sm" required>
						<option value="">Select from</option>
						<?php foreach ($warehouses as $w): ?>
							<option value="<?php echo htmlspecialchars((string)$w['key']); ?>"><?php echo htmlspecialchars((string)$w['name']); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="st-field st-to">
					<label class="form-label">To warehouse</label>
					<select name="to_key" id="stTo" class="form-select form-select-sm" required>
						<option value="">Select to</option>
						<?php foreach ($warehouses as $w): ?>
							<option value="<?php echo htmlspecialchars((string)$w['key']); ?>"><?php echo htmlspecialchars((string)$w['name']); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="st-field st-remarks">
					<label class="form-label">Remarks</label>
					<input type="text" name="remarks" id="stRemarks" class="form-control form-control-sm" placeholder="Optional note" maxlength="255">
				</div>
			</div>
		</div>

		<div class="st-panel">
			<div class="st-title">Add products</div>
			<div class="st-row">
				<div class="st-field st-search position-relative">
					<label class="form-label">Search product</label>
					<input type="text" id="stSearchQ" class="form-control form-control-sm" placeholder="Name / type / id" autocomplete="off">
					<div id="stSuggestions" class="list-group st-suggest shadow-sm"></div>
				</div>
				<div class="st-actions">
					<button type="button" class="btn btn-primary btn-sm" id="stSearchBtn">Search</button>
				</div>
			</div>
		</div>

		<div class="st-panel mb-2">
			<div class="d-flex align-items-center justify-content-between mb-1">
				<div class="st-title mb-0">Items to transfer</div>
				<span class="badge text-bg-light" id="stCount">0</span>
			</div>
			<div class="table-responsive">
				<table class="table table-sm table-bordered mb-0">
					<thead>
						<tr>
							<th>Product</th>
							<?php if ($has_uniform_feature): ?>
								<th>Size</th>
								<th>School</th>
							<?php endif; ?>
							<th>Available</th>
							<th class="qty-col">Transfer Qty</th>
							<th></th>
						</tr>
					</thead>
					<tbody id="stBody">
						<tr class="st-empty-row">
							<td colspan="<?php echo (int)$colspan; ?>">
								<div class="st-empty">Select warehouses, then search and add products</div>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
			<div class="d-flex justify-content-end gap-2 mt-2">
				<a href="<?php echo base_url('products/stock_management'); ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
				<button type="submit" class="btn btn-primary btn-sm" id="stSubmitBtn" disabled>Transfer Stock</button>
			</div>
		</div>
	</form>

	<div class="st-panel mb-0">
		<div class="st-title">Recent transfers</div>
		<div class="table-responsive">
			<table class="table table-sm table-bordered mb-0">
				<thead>
					<tr>
						<th>Date</th>
						<th>Product</th>
						<th>Type</th>
						<th class="text-end">Qty</th>
						<th>Location</th>
						<th>Remarks</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($recent_transfers)): ?>
						<?php foreach ($recent_transfers as $r): ?>
							<tr>
								<td><?php echo htmlspecialchars((string)$r['created_at']); ?></td>
								<td><?php echo htmlspecialchars((string)$r['product_name']); ?></td>
								<td>
									<span class="badge <?php echo ($r['direction'] === 'IN') ? 'badge-in' : 'badge-out'; ?>">
										<?php echo htmlspecialchars((string)$r['direction']); ?>
									</span>
								</td>
								<td class="text-end"><?php echo (int)$r['qty']; ?></td>
								<td><?php echo htmlspecialchars((string)$r['location_name']); ?></td>
								<td><?php echo htmlspecialchars((string)$r['remarks']); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="6" class="text-center text-muted py-3">No warehouse transfers yet</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<script>
(function(){
	var searchUrl = <?php echo json_encode(base_url('products/stock_transfer/search')); ?>;
	var hasUniform = <?php echo $has_uniform_feature ? 'true' : 'false'; ?>;
	var colspan = <?php echo (int)$colspan; ?>;
	var selected = {};
	var searchHits = [];
	var timer = null;

	function esc(s){ var d=document.createElement('div'); d.textContent=s==null?'':String(s); return d.innerHTML; }
	function rowKey(it){
		return [it.item_type, it.item_ref_id, it.variation_key||'default', it.school_id||0, it.branch_id||0].join('|');
	}
	function updateCount(){
		var n = Object.keys(selected).length;
		var c = document.getElementById('stCount');
		if (c) c.textContent = String(n);
		var btn = document.getElementById('stSubmitBtn');
		if (btn) btn.disabled = n === 0;
	}
	function renderSelected(){
		var body = document.getElementById('stBody');
		if (!body) return;
		var keys = Object.keys(selected);
		if (!keys.length) {
			body.innerHTML = '<tr class="st-empty-row"><td colspan="'+colspan+'"><div class="st-empty">Select warehouses, then search and add products</div></td></tr>';
			updateCount();
			return;
		}
		var html = '';
		keys.forEach(function(k, idx){
			var it = selected[k];
			html += '<tr data-key="'+esc(k)+'">';
			html += '<td>'+esc(it.product_name);
			if (it.uniform_type_name && it.uniform_type_name !== '-') {
				html += '<div class="text-muted" style="font-size:0.65rem;">'+esc(it.uniform_type_name)+'</div>';
			}
			html += '<input type="hidden" name="items['+idx+'][item_type]" value="'+esc(it.item_type)+'">';
			html += '<input type="hidden" name="items['+idx+'][item_ref_id]" value="'+esc(it.item_ref_id)+'">';
			html += '<input type="hidden" name="items['+idx+'][variation_key]" value="'+esc(it.variation_key||'default')+'">';
			html += '<input type="hidden" name="items['+idx+'][school_id]" value="'+esc(it.school_id||0)+'">';
			html += '<input type="hidden" name="items['+idx+'][branch_id]" value="'+esc(it.branch_id||0)+'">';
			html += '</td>';
			if (hasUniform) {
				html += '<td>'+esc(it.variation_key||'-')+'</td>';
				html += '<td>'+esc(it.school_name||'-')+'</td>';
			}
			html += '<td><strong>'+esc(Math.round(Number(it.qty_available)||0))+'</strong></td>';
			html += '<td><input type="number" min="1" max="'+esc(Math.floor(Number(it.qty_available)||0))+'" step="1" class="form-control form-control-sm qty-input" name="items['+idx+'][qty]" value="1" required></td>';
			html += '<td><button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 st-remove">Remove</button></td>';
			html += '</tr>';
		});
		body.innerHTML = html;
		updateCount();
	}
	function addItem(it){
		var k = rowKey(it);
		if (selected[k]) return;
		if ((Number(it.qty_available)||0) <= 0) {
			alert('No stock available at the From warehouse for this product.');
			return;
		}
		selected[k] = it;
		renderSelected();
	}
	function hideSuggest(){
		var box = document.getElementById('stSuggestions');
		if (box) { box.style.display = 'none'; box.innerHTML = ''; }
	}
	function search(){
		var from = (document.getElementById('stFrom')||{}).value || '';
		var q = (document.getElementById('stSearchQ')||{}).value || '';
		var box = document.getElementById('stSuggestions');
		if (!from) { alert('Select From warehouse first'); return; }
		if (!box) return;
		box.innerHTML = '<div class="list-group-item small text-muted">Searching…</div>';
		box.style.display = 'block';
		fetch(searchUrl + '?from_key=' + encodeURIComponent(from) + '&q=' + encodeURIComponent(q))
			.then(function(r){ return r.json(); })
			.then(function(res){
				if (!res || res.status !== 'success' || !res.items || !res.items.length) {
					searchHits = [];
					box.innerHTML = '<div class="list-group-item small text-muted">No products found</div>';
					return;
				}
				searchHits = res.items;
				var html = '';
				searchHits.forEach(function(it, idx){
					var meta = [];
					if (it.uniform_type_name && it.uniform_type_name !== '-') meta.push(it.uniform_type_name);
					if (it.publisher_name) meta.push(it.publisher_name);
					if (it.board_name && it.board_name !== '-') meta.push(it.board_name);
					html += '<button type="button" class="list-group-item list-group-item-action py-1 px-2 st-pick" data-idx="'+idx+'">';
					html += '<div class="d-flex justify-content-between gap-2">';
					html += '<div><div class="fw-semibold" style="font-size:0.78rem;">'+esc(it.product_name)+'</div>';
					if (meta.length) html += '<div class="text-muted" style="font-size:0.65rem;">'+esc(meta.join(' · '))+'</div>';
					html += '</div><div class="text-success fw-bold" style="font-size:0.78rem;">'+esc(Math.round(Number(it.qty_available)||0))+'</div></div>';
					html += '</button>';
				});
				box.innerHTML = html;
			})
			.catch(function(){
				searchHits = [];
				box.innerHTML = '<div class="list-group-item small text-danger">Search failed</div>';
			});
	}

	document.getElementById('stSearchBtn').addEventListener('click', search);
	document.getElementById('stSearchQ').addEventListener('keydown', function(e){
		if (e.key === 'Enter') { e.preventDefault(); search(); }
	});
	document.getElementById('stSearchQ').addEventListener('input', function(){
		clearTimeout(timer);
		timer = setTimeout(search, 350);
	});
	document.getElementById('stSuggestions').addEventListener('click', function(e){
		var btn = e.target.closest('.st-pick');
		if (!btn) return;
		var idx = parseInt(btn.getAttribute('data-idx'), 10);
		if (isNaN(idx) || !searchHits[idx]) return;
		addItem(searchHits[idx]);
		hideSuggest();
		document.getElementById('stSearchQ').value = '';
	});
	document.getElementById('stBody').addEventListener('click', function(e){
		var btn = e.target.closest('.st-remove');
		if (!btn) return;
		var tr = btn.closest('tr');
		if (!tr) return;
		delete selected[tr.getAttribute('data-key')];
		renderSelected();
	});
	function syncWarehouseOptions(){
		var fromSel = document.getElementById('stFrom');
		var toSel = document.getElementById('stTo');
		if (!fromSel || !toSel) return;
		var fromVal = fromSel.value || '';
		var toVal = toSel.value || '';
		Array.prototype.forEach.call(toSel.options, function(opt){
			if (!opt.value) {
				opt.hidden = false;
				opt.disabled = false;
				return;
			}
			var same = (fromVal !== '' && opt.value === fromVal);
			opt.hidden = same;
			opt.disabled = same;
		});
		if (fromVal && toVal && fromVal === toVal) {
			toSel.value = '';
		}
	}
	document.getElementById('stFrom').addEventListener('change', function(){
		selected = {};
		renderSelected();
		hideSuggest();
		syncWarehouseOptions();
	});
	document.getElementById('stTo').addEventListener('change', syncWarehouseOptions);
	document.getElementById('stockTransferForm').addEventListener('submit', function(e){
		var from = document.getElementById('stFrom').value;
		var to = document.getElementById('stTo').value;
		if (!from || !to) { e.preventDefault(); alert('Select From and To warehouses'); return; }
		if (from === to) { e.preventDefault(); alert('From and To must be different'); return; }
		if (!Object.keys(selected).length) { e.preventDefault(); alert('Add at least one product'); return; }
	});
	document.addEventListener('click', function(e){
		if (!e.target.closest('.st-search')) hideSuggest();
	});
	syncWarehouseOptions();
})();
</script>
