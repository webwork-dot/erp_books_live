<?php
/**
 * Order QR / barcode scanner (phone camera + USB keyboard-wedge scanners).
 * Include once on orders list (and optionally order view).
 */
$scan_lookup_url = base_url('orders/scan_lookup');
$deliver_url = base_url('orders/move_to_delivered_single');
?>
<style>
.erp-scan-fab {
	position: fixed;
	right: 1.15rem;
	bottom: 1.25rem;
	z-index: 1080;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: 0.45rem;
	min-width: 3.25rem;
	height: 3.25rem;
	padding: 0 1rem;
	border-radius: 999px;
	border: none;
	background: var(--vendor-primary, #25404C);
	color: #fff !important;
	font-size: 0.86rem;
	font-weight: 700;
	text-decoration: none !important;
	box-shadow: 0 8px 24px rgba(15, 23, 42, 0.28), 0 2px 6px rgba(15, 23, 42, 0.12);
	transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
}
.erp-scan-fab:hover,
.erp-scan-fab:focus {
	color: #fff !important;
	background: color-mix(in srgb, var(--vendor-primary, #25404C) 88%, #000);
	transform: translateY(-2px);
	box-shadow: 0 12px 28px rgba(15, 23, 42, 0.32), 0 3px 8px rgba(15, 23, 42, 0.14);
}
.erp-scan-fab i { font-size: 1.15rem; line-height: 1; }
.erp-scan-fab-label { letter-spacing: 0.01em; }
@media (max-width: 576px) {
	.erp-scan-fab {
		right: 0.85rem;
		bottom: 0.95rem;
		min-width: 3.1rem;
		height: 3.1rem;
		padding: 0 0.9rem;
	}
	.erp-scan-fab-label { display: none; }
}
#erpOrderScanModal .modal-dialog { max-width: 440px; }
#erpOrderScanModal .erp-scan-input {
	font-size: 1rem;
	letter-spacing: 0.02em;
	font-weight: 600;
}
#erpOrderScanReader {
	width: 100%;
	min-height: 220px;
	border-radius: 12px;
	overflow: hidden;
	background: #0f172a;
}
#erpOrderScanReader video { border-radius: 12px; }
.erp-scan-hint {
	font-size: 0.75rem;
	color: #64748b;
}
.erp-scan-status {
	min-height: 1.25rem;
	font-size: 0.78rem;
	font-weight: 600;
}
</style>

<a href="#" class="erp-scan-fab" data-erp-order-scan title="Scan order QR / barcode" aria-label="Scan order QR">
	<i class="fa fa-qrcode" aria-hidden="true"></i>
	<span class="erp-scan-fab-label">Scan</span>
</a>

<div class="modal fade" id="erpOrderScanModal" tabindex="-1" aria-labelledby="erpOrderScanModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content border-0 shadow">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="erpOrderScanModalLabel">
					<i class="fa fa-qrcode me-1 text-primary"></i> Scan order QR / barcode
				</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<label class="form-label small fw-semibold mb-1" for="erpOrderScanInput">Scanner / order number</label>
				<input type="text" id="erpOrderScanInput" class="form-control erp-scan-input mb-1"
					placeholder="Scan QR or type order # then Enter"
					autocomplete="off" autocorrect="off" spellcheck="false" inputmode="text">
				<p class="erp-scan-hint mb-3">USB barcode scanners work here (types + Enter). On phone, use the camera below.</p>

				<div class="d-flex gap-2 mb-2">
					<button type="button" class="btn btn-sm btn-primary" id="erpScanStartCam">
						<i class="fa fa-camera me-1"></i> Start camera
					</button>
					<button type="button" class="btn btn-sm btn-outline-secondary" id="erpScanStopCam" disabled>
						Stop camera
					</button>
				</div>
				<div id="erpOrderScanReader" class="mb-2"></div>
				<div class="erp-scan-status text-muted" id="erpOrderScanStatus"></div>
			</div>
		</div>
	</div>
</div>

<!-- Paid order: print invoice + mark delivered -->
<div class="modal fade" id="erpScanPaidModal" tabindex="-1" aria-labelledby="erpScanPaidModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content border-0 shadow">
			<div class="modal-header py-2 border-0">
				<h6 class="modal-title mb-0" id="erpScanPaidModalLabel">
					<i class="fa fa-check-circle text-success me-1"></i> Order is paid
				</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body pt-0">
				<p class="mb-1 fw-semibold" id="erpScanPaidOrderId">—</p>
				<p class="small text-muted mb-3" id="erpScanPaidMeta"></p>
				<p class="mb-0">Do you want to <strong>print the invoice</strong> and <strong>mark this order as delivered</strong>?</p>
				<p class="small text-muted mt-2 mb-0">This will be logged on the order timeline.</p>
			</div>
			<div class="modal-footer border-0 pt-0 flex-wrap gap-2">
				<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Not now</button>
				<a href="#" target="_blank" class="btn btn-outline-primary btn-sm" id="erpScanPaidView">Open order</a>
				<button type="button" class="btn btn-success btn-sm" id="erpScanPaidConfirm">
					<i class="fa fa-print me-1"></i> Print invoice &amp; mark delivered
				</button>
			</div>
		</div>
	</div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
(function () {
	var LOOKUP = <?php echo json_encode($scan_lookup_url); ?>;
	var DELIVER = <?php echo json_encode($deliver_url); ?>;
	var html5Qr = null;
	var busy = false;
	var paidPayload = null;

	function setStatus(msg, isErr) {
		var el = document.getElementById('erpOrderScanStatus');
		if (!el) return;
		el.textContent = msg || '';
		el.className = 'erp-scan-status ' + (isErr ? 'text-danger' : 'text-muted');
	}

	function stopCamera() {
		var stopBtn = document.getElementById('erpScanStopCam');
		var startBtn = document.getElementById('erpScanStartCam');
		if (html5Qr) {
			html5Qr.stop().then(function () {
				html5Qr.clear();
				html5Qr = null;
			}).catch(function () {
				html5Qr = null;
			});
		}
		if (stopBtn) stopBtn.disabled = true;
		if (startBtn) startBtn.disabled = false;
	}

	function handleLookupResult(data) {
		if (!data || !data.success) {
			setStatus((data && data.message) ? data.message : 'Order not found', true);
			busy = false;
			return;
		}
		setStatus('Found ' + data.order_unique_id + ' — opening…', false);

		var scanModalEl = document.getElementById('erpOrderScanModal');
		var scanModal = scanModalEl ? bootstrap.Modal.getInstance(scanModalEl) : null;
		stopCamera();
		if (scanModal) scanModal.hide();
		// Always open order details; paid + undelivered shows print/deliver modal via ?scan=1
		window.location.href = data.view_url;
	}

	function lookupCode(code) {
		code = (code || '').trim();
		if (!code || busy) return;
		busy = true;
		setStatus('Looking up…', false);
		fetch(LOOKUP, {
			method: 'POST',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
			body: 'code=' + encodeURIComponent(code),
			credentials: 'same-origin'
		}).then(function (r) { return r.json(); }).then(handleLookupResult).catch(function () {
			setStatus('Network error. Try again.', true);
			busy = false;
		});
	}

	function startCamera() {
		if (typeof Html5Qrcode === 'undefined') {
			setStatus('Camera scanner library failed to load.', true);
			return;
		}
		var startBtn = document.getElementById('erpScanStartCam');
		var stopBtn = document.getElementById('erpScanStopCam');
		if (html5Qr) return;
		html5Qr = new Html5Qrcode('erpOrderScanReader');
		var config = { fps: 12, qrbox: { width: 240, height: 240 }, aspectRatio: 1.0 };
		html5Qr.start(
			{ facingMode: 'environment' },
			config,
			function (decoded) {
				if (busy) return;
				lookupCode(decoded);
			},
			function () { /* ignore frame miss */ }
		).then(function () {
			if (startBtn) startBtn.disabled = true;
			if (stopBtn) stopBtn.disabled = false;
			setStatus('Camera ready — point at order QR', false);
		}).catch(function (err) {
			html5Qr = null;
			setStatus('Camera error: ' + (err && err.message ? err.message : 'permission denied'), true);
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		var input = document.getElementById('erpOrderScanInput');
		var scanModalEl = document.getElementById('erpOrderScanModal');

		document.querySelectorAll('[data-erp-order-scan]').forEach(function (btn) {
			btn.addEventListener('click', function (e) {
				e.preventDefault();
				var m = new bootstrap.Modal(scanModalEl);
				m.show();
			});
		});

		if (scanModalEl) {
			scanModalEl.addEventListener('shown.bs.modal', function () {
				busy = false;
				setStatus('', false);
				if (input) {
					input.value = '';
					input.focus();
				}
			});
			scanModalEl.addEventListener('hidden.bs.modal', function () {
				stopCamera();
			});
		}

		if (input) {
			input.addEventListener('keydown', function (e) {
				if (e.key === 'Enter') {
					e.preventDefault();
					lookupCode(input.value);
					input.select();
				}
			});
			// Fast wedge scanners: submit shortly after burst of input if ends without Enter (rare)
			var wedgeTimer = null;
			input.addEventListener('input', function () {
				clearTimeout(wedgeTimer);
				var v = input.value;
				if (v.length >= 6) {
					wedgeTimer = setTimeout(function () {
						if (document.activeElement === input && input.value === v && v.indexOf('\n') === -1) {
							/* wait for Enter — do not auto-submit mid-type */
						}
					}, 80);
				}
			});
		}

		var startCam = document.getElementById('erpScanStartCam');
		var stopCam = document.getElementById('erpScanStopCam');
		if (startCam) startCam.addEventListener('click', startCamera);
		if (stopCam) stopCam.addEventListener('click', stopCamera);

		var confirmBtn = document.getElementById('erpScanPaidConfirm');
		if (confirmBtn) {
			confirmBtn.addEventListener('click', function () {
				var payload = paidPayload || window.__erpScanPaidSeed || null;
				if (!payload || !payload.order_unique_id) return;
				var btn = confirmBtn;
				btn.disabled = true;
				btn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Processing…';

				// Open invoice print first
				if (payload.invoice_url) {
					window.open(payload.invoice_url, '_blank');
				}

				var whId = 0;
				var whEl = document.getElementById('ovStockWarehouseSelect') || document.getElementById('ovDeliverWhSelect');
				if (whEl && whEl.value) whId = parseInt(whEl.value, 10) || 0;
				if (!whId && payload.warehouse_id) whId = parseInt(payload.warehouse_id, 10) || 0;
				var body = 'order_unique_id=' + encodeURIComponent(payload.order_unique_id)
					+ '&via_scan=1&source=scan&warehouse_id=' + encodeURIComponent(String(whId));
				fetch(DELIVER, {
					method: 'POST',
					headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
					body: body,
					credentials: 'same-origin'
				}).then(function (r) { return r.json(); }).then(function (res) {
					btn.disabled = false;
					btn.innerHTML = '<i class="fa fa-print me-1"></i> Print invoice &amp; mark delivered';
					var nextUrl = payload.view_url || window.location.href;
					if (res && String(res.status) === '200') {
						var paidEl = document.getElementById('erpScanPaidModal');
						var inst = bootstrap.Modal.getInstance(paidEl);
						if (inst) inst.hide();
						window.location.href = nextUrl;
					} else {
						alert((res && res.message) ? res.message : 'Could not mark delivered. Open the order to finish.');
						window.location.href = nextUrl;
					}
				}).catch(function () {
					btn.disabled = false;
					btn.innerHTML = '<i class="fa fa-print me-1"></i> Print invoice &amp; mark delivered';
					alert('Network error. Opening order…');
					window.location.href = payload.view_url || window.location.href;
				});
			});
		}
	});
})();
</script>
