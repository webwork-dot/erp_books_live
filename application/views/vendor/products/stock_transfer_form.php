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
.st-form-page .st-search { flex: 1 1 100%; position: relative; }
.st-form-page .st-product-hint {
	font-size: 0.68rem;
	color: #94a3b8;
	margin-top: 0.25rem;
}
.st-form-page .st-product-pick + .select2-container {
	width: 100% !important;
}
.st-form-page .st-product-pick + .select2-container .select2-selection--multiple {
	min-height: 38px;
	border-color: #d8e0ea;
	border-radius: 8px;
	padding: 2px 6px;
}
.st-form-page .st-product-pick + .select2-container .select2-selection__choice {
	background: #eef2ff;
	border-color: #c7d2fe;
	color: #312e81;
	font-size: 0.75rem;
}
.select2-st-product-dropdown .select2-results__option {
	font-size: 0.78rem;
	padding: 0.4rem 0.65rem;
}
.select2-st-product-dropdown .st-opt-row {
	display: flex;
	justify-content: space-between;
	gap: 0.75rem;
	align-items: flex-start;
}
.select2-st-product-dropdown .st-opt-meta {
	display: block;
	font-size: 0.68rem;
	color: #64748b;
}
.select2-st-product-dropdown .st-opt-qty {
	font-weight: 700;
	color: #15803d;
	white-space: nowrap;
}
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
.st-form-page .st-qty-cell {
	display: flex;
	align-items: center;
	justify-content: flex-end;
	gap: 0.3rem;
}
.st-form-page .st-qty-all-one {
	font-size: 0.65rem;
	padding: 0.1rem 0.35rem;
	line-height: 1.2;
	white-space: nowrap;
}
.st-form-page .st-items-actions {
	display: flex;
	align-items: center;
	gap: 0.4rem;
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
			<div class="st-field st-search">
				<label class="form-label" for="stProductPick">Products</label>
				<select id="stProductPick" class="form-select form-select-sm st-product-pick no-select2" multiple data-placeholder="Select from warehouse first…" <?php echo $can_transfer ? '' : 'disabled'; ?>></select>
				<div class="st-product-hint">Shows products with stock in the From warehouse. Type to search, select one or many.</div>
			</div>
		</div>

		<div class="st-panel mb-2">
			<div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
				<div class="st-title mb-0">Items to transfer</div>
				<div class="st-items-actions">
					<button type="button" class="btn btn-outline-primary btn-sm" id="stMoveAllBtn" disabled title="Set transfer qty to full available stock for every selected item">
						<i class="isax isax-arrow-swap-horizontal me-1"></i>Move all stock
					</button>
					<span class="st-count" id="stCount">0</span>
				</div>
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
								<div class="st-empty">Select From warehouse, then pick products above</div>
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
	var catalogByKey = {};
	var loadSeq = 0;

	function esc(s){ var d=document.createElement('div'); d.textContent=s==null?'':String(s); return d.innerHTML; }
	function rowKey(it){
		return [it.item_type, it.item_ref_id, it.variation_key||'default', it.school_id||0, it.branch_id||0].join('|');
	}
	function optionLabel(it){
		var meta = [];
		if (it.item_type) meta.push(String(it.item_type).replace(/_/g, ' '));
		if (it.uniform_type_name && it.uniform_type_name !== '-') meta.push(it.uniform_type_name);
		if (it.variation_key && it.variation_key !== 'default') meta.push(it.variation_key);
		if (it.school_name && it.school_name !== '-') meta.push(it.school_name);
		var qty = Math.round(Number(it.qty_available) || 0);
		return String(it.product_name || 'Product') + (meta.length ? ' · ' + meta.join(' · ') : '') + ' (' + qty + ')';
	}
	function availableQty(it){
		return Math.max(0, Math.floor(Number(it && it.qty_available) || 0));
	}
	function clampQtyInput(input){
		if (!input) return 0;
		var tr = input.closest('tr');
		var key = tr ? tr.getAttribute('data-key') : '';
		var max = key && selected[key] ? availableQty(selected[key]) : parseInt(input.getAttribute('max'), 10);
		if (!(max > 0)) max = 0;
		input.setAttribute('max', String(max));
		var raw = String(input.value || '').trim();
		if (raw === '') return 0;
		var v = parseInt(raw, 10);
		if (isNaN(v) || v < 0) v = 0;
		if (v > max) v = max;
		if (v < 1 && raw !== '') v = Math.min(1, max);
		if (v > 0) input.value = String(v);
		else input.value = '';
		input.classList.toggle('is-invalid', max > 0 && parseInt(input.value || '0', 10) > max);
		return v;
	}
	function fillAllQtys(){
		var body = document.getElementById('stBody');
		if (!body) return;
		body.querySelectorAll('tr[data-key]').forEach(function(tr){
			var key = tr.getAttribute('data-key');
			var it = selected[key];
			var input = tr.querySelector('.qty-input');
			if (!it || !input) return;
			var max = availableQty(it);
			input.value = max > 0 ? String(max) : '';
			clampQtyInput(input);
		});
	}
	function updateCount(){
		var n = Object.keys(selected).length;
		var c = document.getElementById('stCount');
		if (c) c.textContent = String(n);
		var btn = document.getElementById('stSubmitBtn');
		if (btn) btn.disabled = !canTransfer || n === 0;
		var moveAll = document.getElementById('stMoveAllBtn');
		if (moveAll) moveAll.disabled = !canTransfer || n === 0;
	}
	function renderSelected(){
		var body = document.getElementById('stBody');
		if (!body) return;
		var keys = Object.keys(selected);
		if (!keys.length) {
			body.innerHTML = '<tr class="st-empty-row"><td colspan="'+colspan+'"><div class="st-empty">Select From warehouse, then pick products above</div></td></tr>';
			updateCount();
			return;
		}
		var html = '';
		keys.forEach(function(k, idx){
			var it = selected[k];
			var max = availableQty(it);
			var prev = '';
			var existing = body.querySelector('tr[data-key="'+k.replace(/"/g, '')+'"] .qty-input');
			if (existing && existing.value) {
				var keep = parseInt(existing.value, 10);
				if (!isNaN(keep) && keep > 0) prev = String(Math.min(keep, max));
			}
			html += '<tr data-key="'+esc(k)+'">';
			html += '<td><span class="fw-semibold">'+esc(it.product_name)+'</span>';
			if (it.item_type) {
				html += '<span class="st-product-meta">'+esc(String(it.item_type).replace(/_/g, ' '))+'</span>';
			} else if (it.uniform_type_name && it.uniform_type_name !== '-') {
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
			html += '<td><strong>'+esc(max)+'</strong></td>';
			html += '<td><div class="st-qty-cell">';
			html += '<input type="number" min="1" max="'+esc(max)+'" step="1" class="form-control form-control-sm qty-input" name="items['+idx+'][qty]" value="'+esc(prev)+'" required>';
			html += '<button type="button" class="btn btn-outline-secondary st-qty-all-one" data-max="'+esc(max)+'" title="Use full available stock">All</button>';
			html += '</div></td>';
			html += '<td class="text-end"><button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 st-remove" title="Remove"><i class="isax isax-trash"></i></button></td>';
			html += '</tr>';
		});
		body.innerHTML = html;
		updateCount();
	}
	function syncSelectedFromPicker(){
		var $ = window.jQuery;
		var $pick = $('#stProductPick');
		if (!$pick.length) return;
		var vals = $pick.val() || [];
		if (!Array.isArray(vals)) vals = vals ? [vals] : [];
		var next = {};
		vals.forEach(function(k){
			if (catalogByKey[k]) next[k] = catalogByKey[k];
			else if (selected[k]) next[k] = selected[k];
		});
		selected = next;
		renderSelected();
	}
	function formatProductOption(opt){
		if (!opt || !opt.id) return opt && opt.text ? opt.text : '';
		var it = catalogByKey[opt.id];
		if (!it) return opt.text;
		var meta = [];
		if (it.item_type) meta.push(String(it.item_type).replace(/_/g, ' '));
		if (it.uniform_type_name && it.uniform_type_name !== '-') meta.push(it.uniform_type_name);
		if (it.variation_key && it.variation_key !== 'default') meta.push(it.variation_key);
		if (it.school_name && it.school_name !== '-') meta.push(it.school_name);
		var qty = Math.round(Number(it.qty_available) || 0);
		var $ = window.jQuery;
		return $(
			'<div class="st-opt-row">' +
				'<div><div>' + esc(it.product_name) + '</div>' +
				(meta.length ? '<span class="st-opt-meta">' + esc(meta.join(' · ')) + '</span>' : '') +
				'</div>' +
				'<span class="st-opt-qty">' + esc(qty) + '</span>' +
			'</div>'
		);
	}
	function initProductSelect(){
		var $ = window.jQuery;
		if (!$ || !$.fn || !$.fn.select2) return;
		var $pick = $('#stProductPick');
		if (!$pick.length) return;
		if ($pick.data('select2')) {
			try { $pick.select2('destroy'); } catch (e) {}
		}
		$pick.select2({
			theme: 'bootstrap-5',
			width: '100%',
			placeholder: $pick.data('placeholder') || 'Select products…',
			allowClear: true,
			closeOnSelect: false,
			minimumResultsForSearch: 0,
			dropdownCssClass: 'select2-st-product-dropdown',
			templateResult: formatProductOption,
			templateSelection: function(opt){
				if (!opt || !opt.id) return opt && opt.text ? opt.text : '';
				var it = catalogByKey[opt.id];
				if (!it) return opt.text;
				return it.product_name + ' (' + Math.round(Number(it.qty_available) || 0) + ')';
			}
		});
		$pick.off('change.stPick').on('change.stPick', syncSelectedFromPicker);
	}
	function clearProductPicker(msg){
		var pick = document.getElementById('stProductPick');
		if (!pick) return;
		catalogByKey = {};
		pick.innerHTML = '';
		pick.setAttribute('data-placeholder', msg || 'Select from warehouse first…');
		selected = {};
		renderSelected();
		initProductSelect();
		var $ = window.jQuery;
		if ($ && $(pick).data('select2')) $(pick).val(null).trigger('change');
	}
	function loadWarehouseProducts(){
		if (!canTransfer) return;
		var from = (document.getElementById('stFrom') || {}).value || '';
		var pick = document.getElementById('stProductPick');
		if (!pick) return;
		if (!from) {
			clearProductPicker('Select from warehouse first…');
			return;
		}
		var seq = ++loadSeq;
		pick.innerHTML = '';
		pick.setAttribute('data-placeholder', 'Loading stock…');
		initProductSelect();
		fetch(searchUrl + '?from_key=' + encodeURIComponent(from) + '&in_stock_only=1&q=')
			.then(function(r){ return r.json(); })
			.then(function(res){
				if (seq !== loadSeq) return;
				catalogByKey = {};
				pick.innerHTML = '';
				var items = (res && res.status === 'success' && Array.isArray(res.items)) ? res.items : [];
				items.forEach(function(it){
					var k = rowKey(it);
					catalogByKey[k] = it;
					var opt = document.createElement('option');
					opt.value = k;
					opt.textContent = optionLabel(it);
					pick.appendChild(opt);
				});
				selected = {};
				renderSelected();
				pick.setAttribute(
					'data-placeholder',
					items.length ? 'Type to search & select products…' : 'No stock in this warehouse'
				);
				initProductSelect();
				var $ = window.jQuery;
				if ($ && $(pick).data('select2')) $(pick).val(null).trigger('change');
			})
			.catch(function(){
				if (seq !== loadSeq) return;
				clearProductPicker('Failed to load products');
			});
	}

	var bodyEl = document.getElementById('stBody');
	var fromEl = document.getElementById('stFrom');
	var toEl = document.getElementById('stTo');
	var formEl = document.getElementById('stockTransferForm');

	if (bodyEl) {
		bodyEl.addEventListener('click', function(e){
			var allBtn = e.target.closest('.st-qty-all-one');
			if (allBtn) {
				var trAll = allBtn.closest('tr');
				var inputAll = trAll ? trAll.querySelector('.qty-input') : null;
				var keyAll = trAll ? trAll.getAttribute('data-key') : '';
				var maxAll = keyAll && selected[keyAll] ? availableQty(selected[keyAll]) : parseInt(allBtn.getAttribute('data-max'), 10);
				if (inputAll && maxAll > 0) {
					inputAll.value = String(maxAll);
					clampQtyInput(inputAll);
				}
				return;
			}
			var btn = e.target.closest('.st-remove');
			if (!btn) return;
			var tr = btn.closest('tr');
			if (!tr) return;
			var key = tr.getAttribute('data-key');
			delete selected[key];
			renderSelected();
			var $ = window.jQuery;
			var $pick = $('#stProductPick');
			if ($ && $pick.length) {
				var vals = ($pick.val() || []).filter(function(v){ return v !== key; });
				$pick.val(vals).trigger('change');
			}
		});
		bodyEl.addEventListener('input', function(e){
			if (!e.target.classList.contains('qty-input')) return;
			clampQtyInput(e.target);
		});
		bodyEl.addEventListener('change', function(e){
			if (!e.target.classList.contains('qty-input')) return;
			clampQtyInput(e.target);
		});
		bodyEl.addEventListener('blur', function(e){
			if (!e.target.classList.contains('qty-input')) return;
			clampQtyInput(e.target);
		}, true);
	}
	var moveAllBtn = document.getElementById('stMoveAllBtn');
	if (moveAllBtn) {
		moveAllBtn.addEventListener('click', function(){
			if (!Object.keys(selected).length) return;
			fillAllQtys();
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
			syncWarehouseOptions();
			loadWarehouseProducts();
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
			var qtyInputs = formEl.querySelectorAll('.qty-input');
			for (var i = 0; i < qtyInputs.length; i++) {
				var input = qtyInputs[i];
				var v = clampQtyInput(input);
				var tr = input.closest('tr');
				var key = tr ? tr.getAttribute('data-key') : '';
				var max = key && selected[key] ? availableQty(selected[key]) : 0;
				var name = key && selected[key] ? selected[key].product_name : 'item';
				if (!(v > 0)) {
					e.preventDefault();
					alert('Enter transfer quantity for all items');
					input.focus();
					return;
				}
				if (v > max) {
					e.preventDefault();
					alert('Transfer qty for "' + name + '" cannot exceed available (' + max + ').');
					input.focus();
					return;
				}
			}
		});
	}

	function bootSelect2(tries){
		tries = tries || 0;
		if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
			initProductSelect();
			syncWarehouseOptions();
			updateCount();
			if (fromEl && fromEl.value) loadWarehouseProducts();
			return;
		}
		if (tries < 80) setTimeout(function(){ bootSelect2(tries + 1); }, 50);
		else {
			syncWarehouseOptions();
			updateCount();
		}
	}
	bootSelect2(0);
})();
</script>
