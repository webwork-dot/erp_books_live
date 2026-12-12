<?php
	$warehouses = isset($warehouses) && is_array($warehouses) ? $warehouses : array();
	$has_uniform_feature = !empty($has_uniform_feature);
	$colspan = $has_uniform_feature ? 7 : 5;
	$can_transfer = count($warehouses) >= 2;

	ob_start();
?>
	<a href="<?php echo base_url('products/stock_transfer'); ?>" class="btn btn-outline-secondary btn-sm"><i class="isax isax-arrow-left-2 me-1"></i>Transfer List</a>
	<a href="<?php echo base_url('warehouses'); ?>" class="btn btn-outline-secondary btn-sm"><i class="isax isax-building-4 me-1"></i>Warehouses</a>
<?php
	$st_actions = ob_get_clean();
	$this->load->view('vendor/layouts/partials/page_topbar', array(
		'title' => 'New Stock Transfer',
		'subtitle' => 'Home · Products · Stock Transfer · New',
		'back_url' => base_url('products/stock_transfer'),
		'actions_html' => $st_actions
	));
?>
<style>
.st-form-page .st-panel {
	background: #fff;
	border: 1px solid #e8eef5;
	border-radius: 10px;
	padding: 0.85rem 0.95rem;
	margin-bottom: 0.75rem;
	box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
}
.st-form-page .st-title {
	font-size: 0.72rem;
	font-weight: 700;
	letter-spacing: .04em;
	text-transform: uppercase;
	color: #64748b;
	margin-bottom: 0.55rem;
}
.st-form-page .form-label {
	font-size: 0.72rem;
	font-weight: 600;
	color: #475569;
	margin-bottom: 0.2rem;
}
.st-form-page .st-row {
	display: flex;
	flex-wrap: wrap;
	gap: 0.55rem 0.65rem;
	align-items: flex-end;
}
.st-form-page .st-field {
	display: flex;
	flex-direction: column;
	min-width: 0;
	flex: 1 1 180px;
}
.st-form-page .st-search { flex: 1.6 1 220px; position: relative; }
.st-form-page .st-actions {
	display: flex;
	gap: 0.35rem;
	align-items: center;
	flex: 0 0 auto;
	height: 34px;
}
.st-form-page .st-actions .btn {
	height: 34px;
	display: inline-flex;
	align-items: center;
}
.st-form-page .st-suggest {
	position: absolute;
	z-index: 30;
	left: 0;
	right: 0;
	max-height: 260px;
	overflow: auto;
	display: none;
	border-radius: 8px;
	border: 1px solid #d8e0ea;
	margin-top: 2px;
}
.st-form-page .st-suggest .list-group-item {
	border: 0;
	border-bottom: 1px solid #eef2f7;
	padding: 0.4rem 0.6rem;
	font-size: 0.78rem;
}
.st-form-page .st-suggest .list-group-item:last-child { border-bottom: 0; }
.st-form-page .table th,
.st-form-page .table td {
	padding: 0.35rem 0.5rem !important;
	font-size: 0.78rem;
	vertical-align: middle;
}
.st-form-page .table thead th {
	background: var(--vendor-sidebar-bg, #1e293b) !important;
	color: #fff !important;
	font-size: 0.68rem;
	text-transform: uppercase;
	letter-spacing: .03em;
}
.st-form-page .qty-input {
	width: 72px;
	min-width: 72px;
}
.st-form-page .st-empty {
	text-align: center;
	color: #94a3b8;
	padding: 1.15rem 0.5rem;
}
.st-form-page .st-product-meta {
	display: block;
	font-size: 0.68rem;
	color: #64748b;
	margin-top: 0.1rem;
}
.st-form-page .st-count {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	min-width: 1.4rem;
	height: 1.4rem;
	padding: 0 0.35rem;
	border-radius: 999px;
	background: #e8eef8;
	color: #1e3a8a;
	font-size: 0.72rem;
	font-weight: 700;
}
.st-form-page .st-footer {
	display: flex;
	justify-content: flex-end;
	gap: 0.45rem;
	flex-wrap: wrap;
	margin-top: 0.75rem;
}
.st-form-page .st-wh-arrow {
	display: none;
	align-self: center;
	color: #94a3b8;
	font-size: 1rem;
	flex: 0 0 auto;
	margin-bottom: 0.15rem;
}
@media (min-width: 768px) {
	.st-form-page .st-wh-arrow { display: inline-flex; }
}
</style>

<div class="st-form-page">
	<?php if (!$can_transfer): ?>
		<div class="alert alert-warning py-2 mb-3">
			Add at least two active warehouses to transfer stock.
			<a href="<?php echo base_url('warehouses/add'); ?>" class="alert-link">Add warehouse</a>
		</div>
	<?php endif; ?>

	<form id="stockTransferForm" method="post" action="<?php echo base_url('products/stock_transfer/save'); ?>">
		<div class="st-panel">
			<div class="st-title">Transfer setup</div>
			<div class="st-row">
				<div class="st-field">
					<label class="form-label" for="stFrom">From warehouse</label>
					<select name="from_key" id="stFrom" class="form-select form-select-sm no-select2" required <?php echo $can_transfer ? '' : 'disabled'; ?>>
						<option value="">Select from</option>
						<?php foreach ($warehouses as $w): ?>
							<option value="<?php echo htmlspecialchars((string)$w['key']); ?>"><?php echo htmlspecialchars((string)$w['name']); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<span class="st-wh-arrow" aria-hidden="true"><i class="isax isax-arrow-right-3"></i></span>
				<div class="st-field">
					<label class="form-label" for="stTo">To warehouse</label>
					<select name="to_key" id="stTo" class="form-select form-select-sm no-select2" required <?php echo $can_transfer ? '' : 'disabled'; ?>>
						<option value="">Select to</option>
						<?php foreach ($warehouses as $w): ?>
							<option value="<?php echo htmlspecialchars((string)$w['key']); ?>"><?php echo htmlspecialchars((string)$w['name']); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="st-field" style="flex:1.4 1 220px;">
					<label class="form-label" for="stRemarks">Remarks</label>
					<input type="text" name="remarks" id="stRemarks" class="form-control form-control-sm" placeholder="Optional note" maxlength="255" <?php echo $can_transfer ? '' : 'disabled'; ?>>
				</div>
			</div>
		</div>

		<div class="st-panel">
			<div class="st-title">Add products</div>
			<div class="st-row">
				<div class="st-field st-search">
					<label class="form-label" for="stSearchQ">Search product</label>
					<input type="text" id="stSearchQ" class="form-control form-control-sm" placeholder="Name / type / id" autocomplete="off" <?php echo $can_transfer ? '' : 'disabled'; ?>>
					<div id="stSuggestions" class="list-group st-suggest shadow-sm"></div>
				</div>
				<div class="st-actions">
					<button type="button" class="btn btn-primary btn-sm" id="stSearchBtn" <?php echo $can_transfer ? '' : 'disabled'; ?>>
						<i class="isax isax-search-normal-1 me-1"></i>Search
					</button>
				</div>
			</div>
		</div>

		<div class="st-panel mb-2">
			<div class="d-flex align-items-center justify-content-between mb-2">
				<div class="st-title mb-0">Items to transfer</div>
				<span class="st-count" id="stCount">0</span>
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
							<th class="text-end">Transfer Qty</th>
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
			<div class="st-footer">
				<a href="<?php echo base_url('products/stock_transfer'); ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
				<button type="submit" class="btn btn-primary btn-sm" id="stSubmitBtn" disabled>
					<i class="isax isax-layer me-1"></i>Transfer Stock
				</button>
			</div>
		</div>
	</form>
</div>

<script>
(function(){
	var searchUrl = <?php echo json_encode(base_url('products/stock_transfer/search')); ?>;
	var hasUniform = <?php echo $has_uniform_feature ? 'true' : 'false'; ?>;
	var colspan = <?php echo (int)$colspan; ?>;
	var canTransfer = <?php echo $can_transfer ? 'true' : 'false'; ?>;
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
		if (btn) btn.disabled = !canTransfer || n === 0;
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
			html += '<td><span class="fw-semibold">'+esc(it.product_name)+'</span>';
			if (it.uniform_type_name && it.uniform_type_name !== '-') {
				html += '<span class="st-product-meta">'+esc(it.uniform_type_name)+'</span>';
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
			html += '<td class="text-end"><input type="number" min="1" max="'+esc(Math.floor(Number(it.qty_available)||0))+'" step="1" class="form-control form-control-sm qty-input ms-auto" name="items['+idx+'][qty]" value="" required></td>';
			html += '<td class="text-end"><button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 st-remove" title="Remove"><i class="isax isax-trash"></i></button></td>';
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
		if (!canTransfer) return;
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
					if (it.school_name && it.school_name !== '-') meta.push(it.school_name);
					html += '<button type="button" class="list-group-item list-group-item-action st-pick" data-idx="'+idx+'">';
					html += '<div class="d-flex justify-content-between gap-2 align-items-start">';
					html += '<div><div class="fw-semibold">'+esc(it.product_name)+'</div>';
					if (meta.length) html += '<div class="text-muted" style="font-size:0.68rem;">'+esc(meta.join(' · '))+'</div>';
					html += '</div><div class="text-success fw-bold">'+esc(Math.round(Number(it.qty_available)||0))+'</div></div>';
					html += '</button>';
				});
				box.innerHTML = html;
			})
			.catch(function(){
				searchHits = [];
				box.innerHTML = '<div class="list-group-item small text-danger">Search failed</div>';
			});
	}

	var searchBtn = document.getElementById('stSearchBtn');
	var searchQ = document.getElementById('stSearchQ');
	var suggestions = document.getElementById('stSuggestions');
	var bodyEl = document.getElementById('stBody');
	var fromEl = document.getElementById('stFrom');
	var toEl = document.getElementById('stTo');
	var formEl = document.getElementById('stockTransferForm');

	if (searchBtn) searchBtn.addEventListener('click', search);
	if (searchQ) {
		searchQ.addEventListener('keydown', function(e){
			if (e.key === 'Enter') { e.preventDefault(); search(); }
		});
		searchQ.addEventListener('input', function(){
			clearTimeout(timer);
			timer = setTimeout(search, 350);
		});
	}
	if (suggestions) {
		suggestions.addEventListener('click', function(e){
			var btn = e.target.closest('.st-pick');
			if (!btn) return;
			var idx = parseInt(btn.getAttribute('data-idx'), 10);
			if (isNaN(idx) || !searchHits[idx]) return;
			addItem(searchHits[idx]);
			hideSuggest();
			if (searchQ) searchQ.value = '';
		});
	}
	if (bodyEl) {
		bodyEl.addEventListener('click', function(e){
			var btn = e.target.closest('.st-remove');
			if (!btn) return;
			var tr = btn.closest('tr');
			if (!tr) return;
			delete selected[tr.getAttribute('data-key')];
			renderSelected();
		});
	}
	function syncWarehouseOptions(){
		if (!fromEl || !toEl) return;
		var fromVal = fromEl.value || '';
		var toVal = toEl.value || '';
		Array.prototype.forEach.call(toEl.options, function(opt){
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
			toEl.value = '';
		}
	}
	if (fromEl) {
		fromEl.addEventListener('change', function(){
			selected = {};
			renderSelected();
			hideSuggest();
			syncWarehouseOptions();
		});
	}
	if (toEl) toEl.addEventListener('change', syncWarehouseOptions);
	if (formEl) {
		formEl.addEventListener('submit', function(e){
			var from = fromEl ? fromEl.value : '';
			var to = toEl ? toEl.value : '';
			if (!from || !to) { e.preventDefault(); alert('Select From and To warehouses'); return; }
			if (from === to) { e.preventDefault(); alert('From and To must be different'); return; }
			if (!Object.keys(selected).length) { e.preventDefault(); alert('Add at least one product'); return; }
			var qtyInputs = formEl.querySelectorAll('input[name*="[qty]"]');
			for (var i = 0; i < qtyInputs.length; i++) {
				var v = parseFloat(qtyInputs[i].value || '0');
				if (!(v > 0)) {
					e.preventDefault();
					alert('Enter transfer quantity for all items');
					qtyInputs[i].focus();
					return;
				}
			}
		});
	}
	document.addEventListener('click', function(e){
		if (!e.target.closest('.st-search')) hideSuggest();
	});
	syncWarehouseOptions();
	updateCount();
})();
</script>
