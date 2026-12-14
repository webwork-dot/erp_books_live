<?php
/**
 * Shared Deliver Later confirm modal + AJAX helpers.
 * Expects rows/buttons with:
 *   .btn-dl-mark-delivered / .btn-dl-unmark-delivered
 *   data-order-id, data-item-key on the button or a parent [data-order-id]
 * Optional: data-product-name, data-need, data-stock-key on host
 *
 * Optional page globals for warehouse stock preview:
 *   window.ovStockWarehouses = [{id,name}, ...]
 *   window.ovStockByWhKey = { whId: { "type:legacyId": qty } }
 *   window.ovSelectedStockWhId = number
 */
$__dl_wh = (isset($ov_stock_warehouses) && is_array($ov_stock_warehouses)) ? $ov_stock_warehouses : array();
$__dl_wh_sel = isset($ov_selected_stock_wh_id) ? (int) $ov_selected_stock_wh_id : 0;
$__dl_stock_map = (isset($ov_stock_by_wh_key) && is_array($ov_stock_by_wh_key)) ? $ov_stock_by_wh_key : array();
?>
<div class="modal fade" id="dlConfirmModal" tabindex="-1" aria-labelledby="dlConfirmModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="dlConfirmModalLabel">Confirm</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<p class="mb-2" id="dlConfirmModalBody">Are you sure?</p>
				<div id="dlWhPanel" class="d-none">
					<label class="form-label mb-1 fw-semibold" for="dlWhSelect">
						<i class="fa fa-warehouse me-1"></i> Deduct stock from warehouse
					</label>
					<select id="dlWhSelect" class="form-select form-select-sm mb-2"></select>
					<div class="table-responsive border rounded">
						<table class="table table-sm mb-0 align-middle" style="font-size:0.8rem;">
							<thead class="table-light">
								<tr>
									<th>Product</th>
									<th class="text-center">Need</th>
									<th class="text-center">In stock</th>
								</tr>
							</thead>
							<tbody id="dlWhStockBody"></tbody>
						</table>
					</div>
					<p class="small text-muted mb-0 mt-2" id="dlWhHint">Stock will be deducted from the selected warehouse when you confirm.</p>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" id="dlConfirmModalOk">Confirm</button>
			</div>
		</div>
	</div>
</div>
<script>
(function () {
	if (window.__erpDlConfirmBound) return;
	window.__erpDlConfirmBound = true;

	var csrfName = <?php echo json_encode($this->security->get_csrf_token_name()); ?>;
	var csrfHash = <?php echo json_encode($this->security->get_csrf_hash()); ?>;
	var markUrl = <?php echo json_encode(base_url('orders/mark_deliver_later_item')); ?>;
	var unmarkUrl = <?php echo json_encode(base_url('orders/unmark_deliver_later_item')); ?>;

	if (!window.ovStockWarehouses) {
		window.ovStockWarehouses = <?php echo json_encode(array_map(function ($w) {
			return array('id' => (int) $w['id'], 'name' => (string) $w['name']);
		}, $__dl_wh)); ?>;
	}
	if (!window.ovStockByWhKey) {
		window.ovStockByWhKey = <?php echo json_encode($__dl_stock_map); ?>;
	}
	if (typeof window.ovSelectedStockWhId === 'undefined') {
		window.ovSelectedStockWhId = <?php echo (int) $__dl_wh_sel; ?>;
	}

	var pending = null;
	var modalEl = document.getElementById('dlConfirmModal');
	var titleEl = document.getElementById('dlConfirmModalLabel');
	var bodyEl = document.getElementById('dlConfirmModalBody');
	var okBtn = document.getElementById('dlConfirmModalOk');
	var whPanel = document.getElementById('dlWhPanel');
	var whSelect = document.getElementById('dlWhSelect');
	var whBody = document.getElementById('dlWhStockBody');
	var bsModal = null;

	function getModal() {
		if (!modalEl) return null;
		if (window.bootstrap && bootstrap.Modal) {
			bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
			return bsModal;
		}
		return null;
	}

	function fmtWhen(raw) {
		if (!raw) return '—';
		var d = new Date(String(raw).replace(/-/g, '/'));
		return isNaN(d.getTime()) ? String(raw) : d.toLocaleString();
	}

	function stockFor(whId, key) {
		var map = window.ovStockByWhKey || {};
		var wh = map[whId] || map[String(whId)] || {};
		return parseFloat(wh[key] || 0) || 0;
	}

	function fillWarehouseOptions(selectedId) {
		if (!whSelect) return;
		var list = window.ovStockWarehouses || [];
		whSelect.innerHTML = '';
		if (!list.length) return;
		list.forEach(function (w) {
			var opt = document.createElement('option');
			opt.value = String(w.id);
			opt.textContent = w.name || ('Warehouse #' + w.id);
			if (Number(w.id) === Number(selectedId)) opt.selected = true;
			whSelect.appendChild(opt);
		});
		if (!whSelect.value && list[0]) whSelect.value = String(list[0].id);
	}

	function renderDlStockRow(productName, need, stockKey) {
		if (!whBody || !whSelect) return;
		var whId = whSelect.value;
		var have = stockKey ? stockFor(whId, stockKey) : 0;
		var ok = have >= need;
		var warn = have > 0 && !ok;
		var color = ok ? '#047857' : (warn ? '#b45309' : '#b91c1c');
		var bg = ok ? '#ecfdf5' : (warn ? '#fffbeb' : '#fef2f2');
		whBody.innerHTML =
			'<tr>' +
				'<td>' + escapeHtml(productName || 'Product') + '</td>' +
				'<td class="text-center fw-semibold">×' + need + '</td>' +
				'<td class="text-center"><span style="display:inline-block;padding:2px 8px;border-radius:999px;font-weight:600;background:' + bg + ';color:' + color + ';">' +
					(Math.round(have * 100) / 100) +
				'</span></td>' +
			'</tr>';
	}

	function escapeHtml(s) {
		return String(s == null ? '' : s)
			.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
	}

	function applyRowState(row, item, delivered) {
		if (!row) return;
		if (item && item.item_key) {
			row.setAttribute('data-item-key', item.item_key);
		}
		row.classList.toggle('table-success', !!delivered);
		var st = row.querySelector('.dl-status');
		if (st) {
			st.innerHTML = delivered
				? '<span class="badge bg-success">Delivered</span>'
				: '<span class="badge bg-warning text-dark">Pending</span>';
		}
		var by = row.querySelector('.dl-by');
		if (by) by.textContent = delivered && item && item.delivered_by ? item.delivered_by : '—';
		var at = row.querySelector('.dl-at');
		if (at) at.textContent = delivered && item && item.delivered_at ? fmtWhen(item.delivered_at) : '—';
		var action = row.querySelector('.dl-action');
		if (action) {
			if (delivered) {
				action.innerHTML = '<button type="button" class="btn btn-sm btn-outline-secondary btn-dl-unmark-delivered">Undo</button>';
			} else {
				action.innerHTML = '<button type="button" class="btn btn-sm btn-primary btn-dl-mark-delivered">Mark Delivered</button>';
			}
		}
	}

	function applyViewState(host, item, delivered) {
		if (!host) return;
		if (item && item.item_key) host.setAttribute('data-item-key', item.item_key);
		var st = host.querySelector('.dl-status');
		if (st) {
			st.innerHTML = delivered
				? '<span class="badge bg-success">Delivered</span>'
				: '<span class="badge bg-warning text-dark">Pending</span>';
		}
		var meta = host.querySelector('.dl-meta');
		if (meta) {
			if (delivered && item) {
				meta.textContent = (item.delivered_by || '—') + ' · ' + fmtWhen(item.delivered_at);
			} else {
				meta.textContent = 'Pending handover';
			}
		}
		var action = host.querySelector('.dl-action');
		if (action) {
			if (delivered) {
				action.innerHTML = '<button type="button" class="btn btn-sm btn-outline-secondary btn-dl-unmark-delivered">Undo</button>';
			} else {
				action.innerHTML = '<button type="button" class="btn btn-sm btn-primary btn-dl-mark-delivered">Mark Delivered</button>';
			}
		}
	}

	function postAction(url, orderId, itemKey, warehouseId, onOk, onFail) {
		var body = new FormData();
		body.append('order_id', orderId);
		body.append('item_key', itemKey);
		if (warehouseId) body.append('warehouse_id', warehouseId);
		body.append(csrfName, csrfHash);
		fetch(url, { method: 'POST', body: body, credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (res && res.csrf && res.csrf.hash) csrfHash = res.csrf.hash;
				if (!res || String(res.status) !== '200') {
					onFail((res && res.message) ? res.message : 'Request failed.');
					return;
				}
				onOk(res);
			})
			.catch(function () { onFail('Network error. Please try again.'); });
	}

	function openConfirm(opts) {
		pending = opts;
		if (titleEl) titleEl.textContent = opts.title || 'Confirm';
		if (bodyEl) bodyEl.textContent = opts.message || 'Are you sure?';
		if (okBtn) {
			okBtn.className = 'btn ' + (opts.okClass || 'btn-primary');
			okBtn.textContent = opts.okText || 'Confirm';
			okBtn.disabled = false;
		}

		var showWh = !!(opts.showWarehouse && (window.ovStockWarehouses || []).length);
		if (whPanel) whPanel.classList.toggle('d-none', !showWh);
		if (showWh) {
			var pageWh = document.getElementById('ovStockWarehouseSelect');
			var pref = window.ovSelectedStockWhId
				|| (pageWh ? pageWh.value : 0)
				|| 0;
			fillWarehouseOptions(pref);
			renderDlStockRow(opts.productName, opts.need || 1, opts.stockKey || '');
			if (whSelect && !whSelect._dlBound) {
				whSelect._dlBound = true;
				whSelect.addEventListener('change', function () {
					if (!pending || !pending.showWarehouse) return;
					renderDlStockRow(pending.productName, pending.need || 1, pending.stockKey || '');
				});
			}
		}

		var m = getModal();
		if (m) m.show();
		else if (window.confirm(opts.message || 'Are you sure?')) runPending();
	}

	function runPending() {
		if (!pending) return;
		var opts = pending;
		var whId = 0;
		if (opts.showWarehouse && whSelect && !whPanel.classList.contains('d-none')) {
			whId = parseInt(whSelect.value || '0', 10) || 0;
			if (!whId && (window.ovStockWarehouses || []).length) {
				alert('Select a warehouse to deduct stock from.');
				return;
			}
		}
		pending = null;
		var m = getModal();
		if (m) m.hide();
		if (okBtn) {
			okBtn.disabled = true;
			okBtn.textContent = 'Saving…';
		}
		postAction(opts.url, opts.orderId, opts.itemKey, whId, function (res) {
			if (typeof opts.onSuccess === 'function') opts.onSuccess(res);
		}, function (msg) {
			alert(msg);
			if (okBtn) {
				okBtn.disabled = false;
				okBtn.textContent = opts.okText || 'Confirm';
			}
		});
	}

	if (okBtn) {
		okBtn.addEventListener('click', function () { runPending(); });
	}

	document.addEventListener('click', function (e) {
		var markBtn = e.target.closest('.btn-dl-mark-delivered');
		var unmarkBtn = e.target.closest('.btn-dl-unmark-delivered');
		var btn = markBtn || unmarkBtn;
		if (!btn) return;
		e.preventDefault();

		var host = btn.closest('[data-order-id][data-item-key]') || btn.closest('tr') || btn.closest('.dl-item-row');
		if (!host) return;
		var orderId = host.getAttribute('data-order-id') || btn.getAttribute('data-order-id');
		var itemKey = host.getAttribute('data-item-key') || btn.getAttribute('data-item-key');
		if (!orderId || !itemKey) return;
		var productName = btn.getAttribute('data-product-name')
			|| host.getAttribute('data-product-name')
			|| (host.querySelector('.dl-product-name') ? host.querySelector('.dl-product-name').textContent.trim() : 'this product');
		var need = parseInt(host.getAttribute('data-need') || btn.getAttribute('data-need') || '1', 10) || 1;
		var stockKey = host.getAttribute('data-stock-key') || btn.getAttribute('data-stock-key') || '';

		if (markBtn) {
			openConfirm({
				title: 'Mark Delivered',
				message: 'Mark "' + productName + '" as delivered / handed over?',
				okText: 'Mark Delivered',
				okClass: 'btn-success',
				url: markUrl,
				orderId: orderId,
				itemKey: itemKey,
				productName: productName,
				need: need,
				stockKey: stockKey,
				showWarehouse: true,
				onSuccess: function (res) {
					var item = (res && res.item) ? res.item : {};
					if (host.tagName === 'TR') applyRowState(host, item, true);
					else applyViewState(host, item, true);
				}
			});
		} else {
			openConfirm({
				title: 'Undo Delivery',
				message: 'Move "' + productName + '" back to pending Deliver Later?',
				okText: 'Undo',
				okClass: 'btn-outline-secondary',
				url: unmarkUrl,
				orderId: orderId,
				itemKey: itemKey,
				showWarehouse: false,
				onSuccess: function (res) {
					var item = (res && res.item) ? res.item : {};
					if (host.tagName === 'TR') applyRowState(host, item, false);
					else applyViewState(host, item, false);
				}
			});
		}
	});
})();
</script>
