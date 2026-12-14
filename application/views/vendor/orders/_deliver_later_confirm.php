<?php
/**
 * Shared Deliver Later confirm modal + AJAX helpers.
 * Expects rows/buttons with:
 *   .btn-dl-mark-delivered / .btn-dl-unmark-delivered
 *   data-order-id, data-item-key on the button or a parent [data-order-id]
 * Optional: data-product-name on button
 */
?>
<div class="modal fade" id="dlConfirmModal" tabindex="-1" aria-labelledby="dlConfirmModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="dlConfirmModalLabel">Confirm</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<p class="mb-0" id="dlConfirmModalBody">Are you sure?</p>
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

	var pending = null;
	var modalEl = document.getElementById('dlConfirmModal');
	var titleEl = document.getElementById('dlConfirmModalLabel');
	var bodyEl = document.getElementById('dlConfirmModalBody');
	var okBtn = document.getElementById('dlConfirmModalOk');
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

	function postAction(url, orderId, itemKey, onOk, onFail) {
		var body = new FormData();
		body.append('order_id', orderId);
		body.append('item_key', itemKey);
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
		var m = getModal();
		if (m) m.show();
		else if (window.confirm(opts.message || 'Are you sure?')) runPending();
	}

	function runPending() {
		if (!pending) return;
		var opts = pending;
		pending = null;
		var m = getModal();
		if (m) m.hide();
		if (okBtn) {
			okBtn.disabled = true;
			okBtn.textContent = 'Saving…';
		}
		postAction(opts.url, opts.orderId, opts.itemKey, function (res) {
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

		if (markBtn) {
			openConfirm({
				title: 'Mark Delivered',
				message: 'Mark "' + productName + '" as delivered / handed over?',
				okText: 'Mark Delivered',
				okClass: 'btn-primary',
				url: markUrl,
				orderId: orderId,
				itemKey: itemKey,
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
