<?php
	$locations = isset($locations) && is_array($locations) ? $locations : array();
	$schools = isset($schools) && is_array($schools) ? $schools : array();
?>
<div class="posb">
	<div class="posb-topbar">
		<div class="posb-topbar-left">
			<a href="<?php echo base_url('dashboard'); ?>" class="page-back-btn" title="Back" aria-label="Back">
				<i class="isax isax-arrow-left-2"></i>
			</a>
			<div>
				<h6 class="mb-0">POS Counter</h6>
				<small class="text-muted">Books · Notebooks · Stationery · Booksets</small>
			</div>
		</div>
		<div class="posb-topbar-right">
			<div class="posb-loc">
				<span class="posb-loc-label">Warehouse</span>
				<select id="posLocation" class="form-select form-select-sm" title="Filter stock by warehouse">
					<option value="0" selected>All warehouses</option>
					<?php foreach ($locations as $loc): ?>
						<option value="<?php echo (int)$loc['id']; ?>">
							<?php echo htmlspecialchars((string)$loc['name']); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<a href="<?php echo base_url('pos-books/sales'); ?>" class="btn btn-outline-secondary btn-sm">
				<i class="isax isax-receipt-item me-1"></i>Sales
			</a>
		</div>
	</div>

	<div class="posb-grid">
		<section class="posb-catalog card">
			<div class="posb-tabs">
				<button type="button" class="posb-tab active" data-pos-tab="products">
					<i class="isax isax-book"></i><span>Products</span>
				</button>
				<button type="button" class="posb-tab" data-pos-tab="booksets">
					<i class="isax isax-teacher"></i><span>Booksets</span>
				</button>
			</div>

			<div id="posTabProducts" class="posb-pane">
				<div class="posb-search">
					<div class="posb-search-field">
						<i class="isax isax-search-normal-1"></i>
						<input type="text" id="posSearch" placeholder="Search by product name, SKU or ISBN" autocomplete="off" autofocus>
					</div>
					<div class="posb-type-chips" id="posTypeChips">
						<button type="button" class="posb-chip active" data-type="">All</button>
						<button type="button" class="posb-chip" data-type="textbook">Textbook</button>
						<button type="button" class="posb-chip" data-type="notebook">Notebook</button>
						<button type="button" class="posb-chip" data-type="stationery">Stationery</button>
						<button type="button" class="posb-chip" data-type="individual">Individual</button>
					</div>
					<select id="posType" class="d-none" aria-hidden="true">
						<option value="">All types</option>
						<option value="textbook">Textbook</option>
						<option value="notebook">Notebook</option>
						<option value="stationery">Stationery</option>
						<option value="individual">Individual</option>
					</select>
				</div>
				<div id="posSearchResults" class="posb-results">
					<div class="posb-empty compact"><small class="text-muted">Loading products…</small></div>
				</div>
			</div>

			<div id="posTabBooksets" class="posb-pane d-none">
				<div class="posb-bs-filters">
					<select id="posSchool" class="form-select form-select-sm">
						<option value="">All schools</option>
						<?php foreach ($schools as $s): ?>
							<option value="<?php echo (int)$s['id']; ?>"><?php echo htmlspecialchars((string)$s['school_name']); ?></option>
						<?php endforeach; ?>
					</select>
					<select id="posBoard" class="form-select form-select-sm"><option value="">Board</option></select>
					<select id="posGrade" class="form-select form-select-sm"><option value="">Class</option></select>
					<button type="button" class="btn btn-sm btn-primary" id="posBooksetSearchBtn">
						<i class="isax isax-search-normal-1 me-1"></i>Find
					</button>
				</div>
				<div class="posb-bs-split">
					<div id="posBooksetList" class="posb-bs-list">
						<div class="posb-empty compact">
							<small class="text-muted">Choose filters and click Find</small>
						</div>
					</div>
					<div id="posBooksetDetail" class="posb-bs-detail">
						<div class="posb-empty compact">
							<small class="text-muted">Select a bookset to view packages</small>
						</div>
					</div>
				</div>
			</div>
		</section>

		<aside class="posb-cart card">
			<div class="posb-cart-head">
				<div>
					<h6 class="mb-0">Current Sale</h6>
					<small class="text-muted" id="posCartCount">0 items</small>
				</div>
				<button type="button" class="btn btn-link btn-sm text-danger p-0" id="posClearCart" title="Clear cart">Clear</button>
			</div>

			<div id="posCart" class="posb-cart-body">
				<div class="posb-empty compact">
					<div class="posb-empty-icon sm"><i class="isax isax-shopping-cart"></i></div>
					<small class="text-muted">Cart is empty</small>
				</div>
			</div>

			<div class="posb-cart-foot">
				<div class="posb-customer">
					<input type="text" id="posCustomerName" class="form-control form-control-sm" placeholder="Customer name">
					<input type="text" id="posCustomerPhone" class="form-control form-control-sm" placeholder="Phone">
				</div>

				<div class="posb-pay-label">Payment method</div>
				<div class="posb-pay" id="posPayChips">
					<button type="button" class="posb-pay-btn active" data-pay="cash"><i class="isax isax-money"></i>Cash</button>
					<button type="button" class="posb-pay-btn" data-pay="upi"><i class="isax isax-scan-barcode"></i>UPI</button>
					<button type="button" class="posb-pay-btn" data-pay="card"><i class="isax isax-card"></i>Card</button>
					<button type="button" class="posb-pay-btn" data-pay="other"><i class="isax isax-more"></i>Other</button>
				</div>
				<select id="posPayment" class="d-none" aria-hidden="true">
					<option value="cash">Cash</option>
					<option value="upi">UPI</option>
					<option value="card">Card</option>
					<option value="other">Other</option>
				</select>

				<div class="posb-discount">
					<label for="posDiscount">Discount (₹)</label>
					<input type="number" id="posDiscount" class="form-control form-control-sm" min="0" step="0.01" value="0">
				</div>

				<div class="posb-totals">
					<div class="posb-total-row"><span>Subtotal</span><strong id="posSubtotal">₹0.00</strong></div>
					<div class="posb-total-row muted" id="posDiscountRow"><span>Discount</span><strong id="posDiscountVal">−₹0.00</strong></div>
					<div class="posb-total-row payable"><span>Payable</span><strong id="posPayable">₹0.00</strong></div>
				</div>

				<button type="button" id="posCheckoutBtn" class="btn btn-primary posb-checkout-btn">
					<span class="posb-checkout-label"><i class="isax isax-tick-circle me-1"></i>Complete Sale</span>
					<span class="posb-checkout-amt" id="posCheckoutAmt">₹0.00</span>
				</button>
				<div id="posMsg" class="posb-msg"></div>
			</div>
		</aside>
	</div>
</div>

<style>
.posb {
	--posb-accent: var(--vendor-sidebar-bg, var(--vendor-primary, #4f46e5));
	--posb-border: #e2e8f0;
	--posb-soft: #f8fafc;
	--posb-text: #0f172a;
	--posb-muted: #64748b;
	margin: -0.25rem 0 0;
}
.posb-topbar {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.75rem;
	flex-wrap: wrap;
	margin-bottom: 0.85rem;
}
.posb-topbar-left, .posb-topbar-right {
	display: flex;
	align-items: center;
	gap: 0.65rem;
	flex-wrap: wrap;
}
.posb-loc {
	display: flex;
	align-items: center;
	gap: 0.45rem;
	background: #fff;
	border: 1px solid var(--posb-border);
	border-radius: 8px;
	padding: 0.15rem 0.45rem 0.15rem 0.65rem;
	min-width: 240px;
}
.posb-loc-label {
	font-size: 0.68rem;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: .04em;
	color: var(--posb-muted);
	white-space: nowrap;
}
.posb-loc .form-select {
	border: 0;
	box-shadow: none !important;
	background: transparent;
	padding-left: 0;
	min-height: 30px;
	font-size: 0.8rem;
}
.posb-wh-line {
	display: flex;
	flex-wrap: wrap;
	gap: 0.25rem;
	margin-top: 0.3rem;
}
.posb-wh-pill {
	font-size: 0.65rem;
	font-weight: 650;
	padding: 0.12rem 0.4rem;
	border-radius: 999px;
	background: #f1f5f9;
	color: #334155;
	border: 1px solid #e2e8f0;
}
.posb-wh-pill.has { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
.posb-wh-pill.zero { opacity: .55; }

.posb-grid {
	display: grid;
	grid-template-columns: minmax(0, 1.35fr) minmax(320px, 0.9fr);
	gap: 0.85rem;
	align-items: stretch;
	min-height: calc(100vh - 180px);
}
@media (max-width: 991.98px) {
	.posb-grid { grid-template-columns: 1fr; min-height: auto; }
}

.posb .card {
	border: 1px solid var(--posb-border);
	border-radius: 12px;
	box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
	overflow: hidden;
}
.posb-catalog {
	display: flex;
	flex-direction: column;
	min-height: 0;
}
.posb-tabs {
	display: flex;
	gap: 0.35rem;
	padding: 0.65rem 0.75rem 0;
	background: var(--posb-soft);
	border-bottom: 1px solid var(--posb-border);
}
.posb-tab {
	border: 0;
	background: transparent;
	color: var(--posb-muted);
	font-size: 0.82rem;
	font-weight: 600;
	padding: 0.55rem 0.85rem;
	border-radius: 8px 8px 0 0;
	display: inline-flex;
	align-items: center;
	gap: 0.4rem;
	cursor: pointer;
}
.posb-tab.active {
	background: #fff;
	color: var(--posb-text);
	box-shadow: 0 -1px 0 #fff;
	border: 1px solid var(--posb-border);
	border-bottom-color: #fff;
	margin-bottom: -1px;
}
.posb-pane {
	display: flex;
	flex-direction: column;
	flex: 1;
	min-height: 0;
	padding: 0.75rem;
	background: #fff;
}
.posb-search { margin-bottom: 0.65rem; }
.posb-search-field {
	display: flex;
	align-items: center;
	gap: 0.55rem;
	border: 1.5px solid var(--posb-border);
	border-radius: 10px;
	padding: 0.55rem 0.8rem;
	background: #fff;
	transition: border-color .15s, box-shadow .15s;
}
.posb-search-field:focus-within {
	border-color: var(--posb-accent);
	box-shadow: 0 0 0 3px color-mix(in srgb, var(--posb-accent) 18%, transparent);
}
.posb-search-field i { color: var(--posb-muted); font-size: 1.1rem; }
.posb-search-field input {
	border: 0;
	outline: none;
	width: 100%;
	font-size: 0.95rem;
	background: transparent;
}
.posb-type-chips {
	display: flex;
	flex-wrap: wrap;
	gap: 0.35rem;
	margin-top: 0.55rem;
}
.posb-chip {
	border: 1px solid var(--posb-border);
	background: #fff;
	color: #334155;
	border-radius: 999px;
	padding: 0.2rem 0.7rem;
	font-size: 0.72rem;
	font-weight: 600;
	cursor: pointer;
}
.posb-chip.active {
	background: var(--posb-accent);
	border-color: transparent;
	color: #fff;
}

.posb-results,
.posb-bs-list,
.posb-bs-detail,
.posb-cart-body {
	overflow: auto;
	min-height: 0;
}
.posb-results {
	flex: 1;
	border: 1px solid var(--posb-border);
	border-radius: 10px;
	background: var(--posb-soft);
	max-height: calc(100vh - 320px);
}
.posb-empty {
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	gap: 0.25rem;
	text-align: center;
	padding: 2.5rem 1rem;
	color: var(--posb-text);
}
.posb-empty.compact { padding: 1.25rem 0.75rem; }
.posb-empty-icon {
	width: 48px;
	height: 48px;
	border-radius: 12px;
	background: #fff;
	border: 1px solid var(--posb-border);
	display: grid;
	place-items: center;
	color: var(--posb-muted);
	margin-bottom: 0.35rem;
}
.posb-empty-icon.sm { width: 36px; height: 36px; border-radius: 10px; }

.posb-item {
	width: 100%;
	border: 0;
	border-bottom: 1px solid #e8eef5;
	background: #fff;
	padding: 0.7rem 0.85rem;
	text-align: left;
	display: flex;
	justify-content: space-between;
	gap: 0.75rem;
	cursor: pointer;
	transition: background .12s;
}
.posb-item:hover { background: #f1f5ff; }
.posb-item:last-child { border-bottom: 0; }
.posb-item-name { font-weight: 650; font-size: 0.86rem; color: var(--posb-text); line-height: 1.3; }
.posb-item-meta { font-size: 0.72rem; color: var(--posb-muted); margin-top: 0.15rem; text-transform: capitalize; }
.posb-item-right { text-align: right; flex-shrink: 0; }
.posb-item-price { font-weight: 700; font-size: 0.9rem; color: var(--posb-text); }
.posb-stock {
	display: inline-flex;
	align-items: center;
	gap: 0.2rem;
	margin-top: 0.15rem;
	font-size: 0.68rem;
	font-weight: 600;
	padding: 0.08rem 0.4rem;
	border-radius: 999px;
	background: #ecfdf5;
	color: #047857;
}
.posb-stock.low { background: #fff7ed; color: #c2410c; }
.posb-stock.out { background: #fef2f2; color: #b91c1c; }
.posb-badge {
	display: inline-block;
	font-size: 0.62rem;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: .03em;
	padding: 0.1rem 0.35rem;
	border-radius: 4px;
	background: #eef2ff;
	color: #4338ca;
	margin-right: 0.25rem;
}

.posb-bs-filters {
	display: grid;
	grid-template-columns: 1.4fr 1fr 1fr auto;
	gap: 0.45rem;
	margin-bottom: 0.65rem;
}
@media (max-width: 767.98px) {
	.posb-bs-filters { grid-template-columns: 1fr 1fr; }
}
.posb-bs-split {
	display: grid;
	grid-template-columns: 1fr 1.15fr;
	gap: 0.65rem;
	flex: 1;
	min-height: 280px;
}
@media (max-width: 767.98px) {
	.posb-bs-split { grid-template-columns: 1fr; }
}
.posb-bs-list, .posb-bs-detail {
	border: 1px solid var(--posb-border);
	border-radius: 10px;
	background: var(--posb-soft);
	max-height: calc(100vh - 340px);
}
.posb-bs-detail { background: #fff; padding: 0.65rem; }
.posb-pkg {
	border: 1px solid var(--posb-border);
	border-radius: 10px;
	padding: 0.65rem 0.75rem;
	margin-bottom: 0.5rem;
	display: flex;
	justify-content: space-between;
	gap: 0.75rem;
	align-items: center;
	background: var(--posb-soft);
}
.posb-pkg:last-child { margin-bottom: 0; }

.posb-cart {
	display: flex;
	flex-direction: column;
	min-height: 0;
}
.posb-cart-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	padding: 0.85rem 1rem 0.65rem;
	border-bottom: 1px solid var(--posb-border);
	background: var(--posb-soft);
}
.posb-cart-body {
	flex: 1;
	max-height: none;
	min-height: 180px;
	background: #fff;
}
.posb-cart-line {
	display: grid;
	grid-template-columns: 1fr auto;
	gap: 0.35rem 0.65rem;
	padding: 0.7rem 0.9rem;
	border-bottom: 1px solid #eef2f7;
}
.posb-cart-line-top { display: contents; }
.posb-cart-name { font-size: 0.82rem; font-weight: 650; line-height: 1.3; }
.posb-cart-meta { font-size: 0.68rem; color: var(--posb-muted); }
.posb-cart-line-bot {
	grid-column: 1 / -1;
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.5rem;
}
.posb-qty {
	display: inline-flex;
	align-items: center;
	border: 1px solid var(--posb-border);
	border-radius: 8px;
	overflow: hidden;
	background: #fff;
}
.posb-qty button {
	border: 0;
	background: var(--posb-soft);
	width: 28px;
	height: 28px;
	font-weight: 700;
	color: var(--posb-text);
	cursor: pointer;
}
.posb-qty input {
	width: 42px;
	border: 0;
	text-align: center;
	font-size: 0.8rem;
	font-weight: 650;
	height: 28px;
	outline: none;
}
.posb-cart-amt { font-weight: 700; font-size: 0.86rem; }
.posb-cart-remove {
	border: 0;
	background: transparent;
	color: #dc2626;
	font-size: 0.72rem;
	padding: 0;
	cursor: pointer;
}

.posb-cart-foot {
	border-top: 1px solid var(--posb-border);
	padding: 0.75rem 0.9rem 0.9rem;
	background: #fff;
}
.posb-customer {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 0.4rem;
	margin-bottom: 0.65rem;
}
.posb-pay-label {
	font-size: 0.7rem;
	font-weight: 700;
	color: var(--posb-muted);
	text-transform: uppercase;
	letter-spacing: .04em;
	margin-bottom: 0.35rem;
}
.posb-pay {
	display: grid;
	grid-template-columns: repeat(4, 1fr);
	gap: 0.35rem;
	margin-bottom: 0.65rem;
}
.posb-pay-btn {
	border: 1px solid var(--posb-border);
	background: #fff;
	border-radius: 8px;
	padding: 0.4rem 0.2rem;
	font-size: 0.7rem;
	font-weight: 650;
	color: #334155;
	display: flex;
	flex-direction: column;
	align-items: center;
	gap: 0.15rem;
	cursor: pointer;
}
.posb-pay-btn i { font-size: 0.95rem; }
.posb-pay-btn.active {
	background: color-mix(in srgb, var(--posb-accent) 12%, #fff);
	border-color: var(--posb-accent);
	color: var(--posb-accent);
}
.posb-discount {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.75rem;
	margin-bottom: 0.55rem;
}
.posb-discount label {
	font-size: 0.78rem;
	font-weight: 600;
	margin: 0;
	color: var(--posb-muted);
}
.posb-discount input { max-width: 110px; text-align: right; }

.posb-totals {
	background: var(--posb-soft);
	border: 1px solid var(--posb-border);
	border-radius: 10px;
	padding: 0.55rem 0.7rem;
	margin-bottom: 0.65rem;
}
.posb-total-row {
	display: flex;
	justify-content: space-between;
	align-items: center;
	font-size: 0.8rem;
	padding: 0.12rem 0;
}
.posb-total-row.muted { color: var(--posb-muted); }
.posb-total-row.payable {
	margin-top: 0.25rem;
	padding-top: 0.4rem;
	border-top: 1px dashed #cbd5e1;
	font-size: 0.95rem;
}
.posb-total-row.payable strong { font-size: 1.15rem; color: var(--posb-accent); }

.posb-checkout-btn {
	width: 100%;
	display: flex !important;
	align-items: center;
	justify-content: space-between;
	padding: 0.7rem 0.95rem !important;
	border-radius: 10px !important;
	font-weight: 700;
	background: var(--posb-accent) !important;
	border-color: var(--posb-accent) !important;
}
.posb-checkout-btn:disabled { opacity: .65; }
.posb-checkout-amt {
	background: rgba(255,255,255,.18);
	padding: 0.2rem 0.55rem;
	border-radius: 999px;
	font-size: 0.85rem;
}
.posb-msg {
	margin-top: 0.55rem;
	font-size: 0.78rem;
	line-height: 1.35;
	min-height: 1.1em;
}
.posb-msg.ok {
	color: #047857;
	background: #ecfdf5;
	border: 1px solid #a7f3d0;
	border-radius: 8px;
	padding: 0.45rem 0.6rem;
}
.posb-msg.err {
	color: #b91c1c;
	background: #fef2f2;
	border: 1px solid #fecaca;
	border-radius: 8px;
	padding: 0.45rem 0.6rem;
}
.posb-msg a { font-weight: 700; }
.posb-item.flash { animation: posbFlash .45s ease; }
@keyframes posbFlash {
	0% { background: #dbeafe; }
	100% { background: #fff; }
}
</style>

<script>
(function () {
	var urls = {
		search: <?php echo json_encode(base_url('pos-books/search')); ?>,
		booksets: <?php echo json_encode(base_url('pos-books/booksets')); ?>,
		booksetDetail: <?php echo json_encode(base_url('pos-books/bookset-detail/')); ?>,
		boards: <?php echo json_encode(base_url('pos-books/boards')); ?>,
		grades: <?php echo json_encode(base_url('pos-books/grades')); ?>,
		checkout: <?php echo json_encode(base_url('pos-books/checkout')); ?>,
		salesView: <?php echo json_encode(base_url('pos-books/sales/view/')); ?>
	};

	var cart = [];
	var searchTimer = null;
	var saleRef = 'POSB' + Date.now() + Math.floor(Math.random() * 900 + 100);

	function money(n) {
		return '₹' + (Number(n) || 0).toFixed(2);
	}

	function locId() {
		return parseInt(document.getElementById('posLocation').value, 10) || 0;
	}

	function setMsg(html, ok) {
		var el = document.getElementById('posMsg');
		el.className = 'posb-msg ' + (html ? (ok ? 'ok' : 'err') : '');
		el.innerHTML = html || '';
	}

	function cartKey(item) {
		if (item.line_type === 'bookset_package') {
			return 'bs:' + item.bookset_id + ':' + item.package_id;
		}
		return 'p:' + item.product_id;
	}

	function cartCount() {
		var n = 0;
		cart.forEach(function (l) { n += l.qty; });
		return n;
	}

	function addToCart(item) {
		var key = cartKey(item);
		for (var i = 0; i < cart.length; i++) {
			if (cartKey(cart[i]) === key) {
				cart[i].qty += item.qty || 1;
				renderCart();
				return;
			}
		}
		cart.push(item);
		renderCart();
	}

	function stockClass(qty) {
		qty = Number(qty) || 0;
		if (qty <= 0) return 'out';
		if (qty <= 5) return 'low';
		return '';
	}

	function renderCart() {
		var box = document.getElementById('posCart');
		var count = cartCount();
		document.getElementById('posCartCount').textContent = count + (count === 1 ? ' item' : ' items');

		if (!cart.length) {
			box.innerHTML = '<div class="posb-empty compact"><div class="posb-empty-icon sm"><i class="isax isax-shopping-cart"></i></div><small class="text-muted">Cart is empty</small></div>';
		} else {
			var html = '';
			cart.forEach(function (line, idx) {
				var lineTotal = line.unit_price * line.qty - (line.discount || 0);
				html += '<div class="posb-cart-line">' +
					'<div><div class="posb-cart-name">' + escapeHtml(line.name) + '</div>' +
					'<div class="posb-cart-meta">' + escapeHtml(line.meta || line.line_type) + ' · ' + money(line.unit_price) + '</div></div>' +
					'<div class="posb-cart-amt">' + money(lineTotal) + '</div>' +
					'<div class="posb-cart-line-bot">' +
						'<div class="posb-qty">' +
							'<button type="button" data-qty-dec="' + idx + '" aria-label="Decrease">−</button>' +
							'<input type="number" min="1" class="qty-input" data-idx="' + idx + '" value="' + line.qty + '">' +
							'<button type="button" data-qty-inc="' + idx + '" aria-label="Increase">+</button>' +
						'</div>' +
						'<button type="button" class="posb-cart-remove" data-remove="' + idx + '">Remove</button>' +
					'</div></div>';
			});
			box.innerHTML = html;
		}

		var sub = 0;
		cart.forEach(function (l) { sub += (l.unit_price * l.qty) - (l.discount || 0); });
		var disc = parseFloat(document.getElementById('posDiscount').value) || 0;
		var payable = Math.max(0, sub - disc);
		document.getElementById('posSubtotal').textContent = money(sub);
		document.getElementById('posDiscountVal').textContent = '−' + money(disc);
		document.getElementById('posDiscountRow').style.display = disc > 0 ? '' : 'none';
		document.getElementById('posPayable').textContent = money(payable);
		document.getElementById('posCheckoutAmt').textContent = money(payable);
		document.getElementById('posCheckoutBtn').disabled = cart.length === 0;
	}

	function escapeHtml(s) {
		return String(s || '').replace(/[&<>"']/g, function (c) {
			return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]);
		});
	}

	function emptySearchHtml(msg, sub) {
		return '<div class="posb-empty"><div class="posb-empty-icon"><i class="isax isax-search-normal-1"></i></div>' +
			'<div class="fw-semibold">' + escapeHtml(msg) + '</div>' +
			(sub ? '<small class="text-muted">' + escapeHtml(sub) + '</small>' : '') + '</div>';
	}

	function doSearch(exactEnter) {
		var q = document.getElementById('posSearch').value.trim();
		var type = document.getElementById('posType').value;
		var box = document.getElementById('posSearchResults');
		if (!q) {
			box.innerHTML = emptySearchHtml('Search to add products', 'Press Enter on an exact SKU/ISBN to add instantly');
			return;
		}
		box.innerHTML = '<div class="posb-empty compact"><small class="text-muted">Searching…</small></div>';
		fetch(urls.search + '?q=' + encodeURIComponent(q) + '&type=' + encodeURIComponent(type) + '&location_id=' + locId())
			.then(function (r) { return r.json(); })
			.then(function (res) {
				var items = (res && res.items) ? res.items : [];
				if (exactEnter && items.length) {
					var exact = null;
					for (var i = 0; i < items.length; i++) {
						if (items[i].exact_match) { exact = items[i]; break; }
					}
					if (exact) {
						pushProduct(exact);
						document.getElementById('posSearch').value = '';
						box.innerHTML = emptySearchHtml('Added to cart', exact.product_name);
						setTimeout(function () {
							if (!document.getElementById('posSearch').value.trim()) {
								box.innerHTML = emptySearchHtml('Search to add products', 'Press Enter on an exact SKU/ISBN to add instantly');
							}
						}, 900);
						return;
					}
				}
				if (!items.length) {
					box.innerHTML = emptySearchHtml('No products found', 'Try another SKU, ISBN or name');
					return;
				}
				var html = '';
				items.forEach(function (it) {
					var sc = stockClass(it.qty_available);
					html += '<button type="button" class="posb-item" data-pid="' + it.id + '">' +
						'<div><div class="posb-item-name">' + escapeHtml(it.product_name) + '</div>' +
						'<div class="posb-item-meta"><span class="posb-badge">' + escapeHtml(it.type) + '</span>' +
							(it.sku ? 'SKU ' + escapeHtml(it.sku) : '') +
							(it.isbn ? (it.sku ? ' · ' : '') + 'ISBN ' + escapeHtml(it.isbn) : '') +
						'</div></div>' +
						'<div class="posb-item-right"><div class="posb-item-price">' + money(it.selling_price) + '</div>' +
						'<span class="posb-stock ' + sc + '">Stock ' + it.qty_available + '</span></div></button>';
				});
				box.innerHTML = html;
				box._items = items;
			})
			.catch(function () {
				box.innerHTML = emptySearchHtml('Search failed', 'Please try again');
			});
	}

	function pushProduct(it) {
		addToCart({
			line_type: 'product',
			product_id: it.id,
			name: it.product_name,
			meta: (it.type || '') + (it.sku ? ' · ' + it.sku : ''),
			qty: 1,
			unit_price: Number(it.selling_price) || 0,
			discount: 0
		});
	}

	function loadBoards() {
		var sid = document.getElementById('posSchool').value;
		var board = document.getElementById('posBoard');
		board.innerHTML = '<option value="">Board</option>';
		document.getElementById('posGrade').innerHTML = '<option value="">Class</option>';
		if (!sid) return;
		fetch(urls.boards + '?school_id=' + encodeURIComponent(sid))
			.then(function (r) { return r.json(); })
			.then(function (res) {
				(res.boards || []).forEach(function (b) {
					board.innerHTML += '<option value="' + b.id + '">' + escapeHtml(b.board_name) + '</option>';
				});
			});
	}

	function loadGrades() {
		var sid = document.getElementById('posSchool').value;
		var bid = document.getElementById('posBoard').value;
		var grade = document.getElementById('posGrade');
		grade.innerHTML = '<option value="">Class</option>';
		fetch(urls.grades + '?school_id=' + encodeURIComponent(sid) + '&board_id=' + encodeURIComponent(bid))
			.then(function (r) { return r.json(); })
			.then(function (res) {
				(res.grades || []).forEach(function (g) {
					grade.innerHTML += '<option value="' + g.id + '">' + escapeHtml(g.grade_name) + '</option>';
				});
			});
	}

	function loadBooksets() {
		var box = document.getElementById('posBooksetList');
		box.innerHTML = '<div class="posb-empty compact"><small class="text-muted">Loading…</small></div>';
		var qs = '?school_id=' + encodeURIComponent(document.getElementById('posSchool').value) +
			'&board_id=' + encodeURIComponent(document.getElementById('posBoard').value) +
			'&grade_id=' + encodeURIComponent(document.getElementById('posGrade').value);
		fetch(urls.booksets + qs)
			.then(function (r) { return r.json(); })
			.then(function (res) {
				var items = res.items || [];
				if (!items.length) {
					box.innerHTML = '<div class="posb-empty compact"><small class="text-muted">No booksets found</small></div>';
					return;
				}
				var html = '';
				items.forEach(function (it) {
					html += '<button type="button" class="posb-item" data-bsid="' + it.id + '">' +
						'<div><div class="posb-item-name">' + escapeHtml(it.bookset_name) + '</div>' +
						'<div class="posb-item-meta">' + escapeHtml(it.school_name || '') +
							(it.board_name ? ' · ' + escapeHtml(it.board_name) : '') +
							(it.grade_name ? ' · ' + escapeHtml(it.grade_name) : '') +
						'</div></div></button>';
				});
				box.innerHTML = html;
			});
	}

	function loadBooksetDetail(id) {
		var box = document.getElementById('posBooksetDetail');
		box.innerHTML = '<div class="posb-empty compact"><small class="text-muted">Loading packages…</small></div>';
		fetch(urls.booksetDetail + id + '?location_id=' + locId())
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (!res || res.status !== 'success') {
					box.innerHTML = '<div class="posb-empty compact"><small class="text-danger">Failed to load bookset</small></div>';
					return;
				}
				var it = res.item;
				var html = '<div class="fw-semibold mb-2" style="font-size:.9rem;">' + escapeHtml(it.bookset_name) + '</div>';
				if (!it.packages || !it.packages.length) {
					html += '<div class="posb-empty compact"><small class="text-muted">No packages</small></div>';
					box.innerHTML = html;
					return;
				}
				it.packages.forEach(function (pkg) {
					html += '<div class="posb-pkg">' +
						'<div><div class="fw-semibold" style="font-size:.82rem;">' + escapeHtml(pkg.package_name) + '</div>' +
						'<div class="text-muted" style="font-size:11px;">' + (pkg.components ? pkg.components.length : 0) + ' items · ' + escapeHtml(pkg.is_it || '') + '</div></div>' +
						'<div class="text-end"><div class="fw-bold">' + money(pkg.selling_price) + '</div>' +
						'<button type="button" class="btn btn-sm btn-primary mt-1" data-add-pkg="' + pkg.id + '" data-bs="' + it.id + '">Add</button></div></div>';
				});
				box.innerHTML = html;
				box._detail = it;
			});
	}

	function checkout() {
		if (!cart.length) {
			setMsg('Cart is empty.', false);
			return;
		}
		var btn = document.getElementById('posCheckoutBtn');
		btn.disabled = true;
		setMsg('Processing sale…', true);
		var payload = {
			sale_ref: saleRef,
			location_id: locId(),
			customer_name: document.getElementById('posCustomerName').value.trim() || 'Walk-in Customer',
			customer_phone: document.getElementById('posCustomerPhone').value.trim(),
			payment_method: document.getElementById('posPayment').value,
			discount_amt: parseFloat(document.getElementById('posDiscount').value) || 0,
			items: cart.map(function (l) {
				var row = {
					line_type: l.line_type,
					qty: l.qty,
					unit_price: l.unit_price,
					discount: l.discount || 0,
					name: l.name
				};
				if (l.line_type === 'product') {
					row.product_id = l.product_id;
				} else {
					row.bookset_id = l.bookset_id;
					row.package_id = l.package_id;
				}
				return row;
			})
		};
		fetch(urls.checkout, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify(payload)
		})
			.then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
			.then(function (res) {
				btn.disabled = false;
				if (!res.body || res.body.status !== 'success') {
					setMsg((res.body && res.body.message) ? res.body.message : 'Checkout failed', false);
					renderCart();
					return;
				}
				var oid = res.body.order_id;
				var ouid = res.body.order_unique_id;
				var inv = res.body.invoice_url || '';
				setMsg('Sale completed: <strong>' + escapeHtml(ouid) + '</strong>' +
					' · <a href="' + urls.salesView + oid + '">View</a>' +
					(inv ? ' · <a href="' + inv + '" target="_blank">Invoice</a>' : ''), true);
				cart = [];
				saleRef = 'POSB' + Date.now() + Math.floor(Math.random() * 900 + 100);
				document.getElementById('posDiscount').value = '0';
				document.getElementById('posCustomerName').value = '';
				document.getElementById('posCustomerPhone').value = '';
				renderCart();
				document.getElementById('posSearch').focus();
			})
			.catch(function () {
				btn.disabled = false;
				setMsg('Network error during checkout', false);
				renderCart();
			});
	}

	document.querySelectorAll('[data-pos-tab]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			document.querySelectorAll('[data-pos-tab]').forEach(function (b) { b.classList.remove('active'); });
			btn.classList.add('active');
			var tab = btn.getAttribute('data-pos-tab');
			document.getElementById('posTabProducts').classList.toggle('d-none', tab !== 'products');
			document.getElementById('posTabBooksets').classList.toggle('d-none', tab !== 'booksets');
			if (tab === 'products') {
				document.getElementById('posSearch').focus();
			}
		});
	});

	document.querySelectorAll('#posTypeChips .posb-chip').forEach(function (chip) {
		chip.addEventListener('click', function () {
			document.querySelectorAll('#posTypeChips .posb-chip').forEach(function (c) { c.classList.remove('active'); });
			chip.classList.add('active');
			document.getElementById('posType').value = chip.getAttribute('data-type') || '';
			if (document.getElementById('posSearch').value.trim()) doSearch(false);
		});
	});

	document.querySelectorAll('#posPayChips .posb-pay-btn').forEach(function (btn) {
		btn.addEventListener('click', function () {
			document.querySelectorAll('#posPayChips .posb-pay-btn').forEach(function (b) { b.classList.remove('active'); });
			btn.classList.add('active');
			document.getElementById('posPayment').value = btn.getAttribute('data-pay') || 'cash';
		});
	});

	document.getElementById('posSearch').addEventListener('input', function () {
		clearTimeout(searchTimer);
		searchTimer = setTimeout(function () { doSearch(false); }, 250);
	});
	document.getElementById('posSearch').addEventListener('keydown', function (e) {
		if (e.key === 'Enter') {
			e.preventDefault();
			doSearch(true);
		}
	});
	document.getElementById('posLocation').addEventListener('change', function () {
		if (document.getElementById('posSearch').value.trim()) doSearch(false);
	});

	document.getElementById('posSearchResults').addEventListener('click', function (e) {
		var btn = e.target.closest('[data-pid]');
		if (!btn) return;
		var id = parseInt(btn.getAttribute('data-pid'), 10);
		var items = document.getElementById('posSearchResults')._items || [];
		for (var i = 0; i < items.length; i++) {
			if (items[i].id === id) {
				pushProduct(items[i]);
				btn.classList.add('flash');
				break;
			}
		}
	});

	document.getElementById('posSchool').addEventListener('change', loadBoards);
	document.getElementById('posBoard').addEventListener('change', loadGrades);
	document.getElementById('posBooksetSearchBtn').addEventListener('click', loadBooksets);

	document.getElementById('posBooksetList').addEventListener('click', function (e) {
		var btn = e.target.closest('[data-bsid]');
		if (!btn) return;
		document.querySelectorAll('#posBooksetList .posb-item').forEach(function (el) { el.style.background = ''; });
		btn.style.background = '#eef2ff';
		loadBooksetDetail(parseInt(btn.getAttribute('data-bsid'), 10));
	});

	document.getElementById('posBooksetDetail').addEventListener('click', function (e) {
		var btn = e.target.closest('[data-add-pkg]');
		if (!btn) return;
		var detail = document.getElementById('posBooksetDetail')._detail;
		if (!detail) return;
		var pkgId = parseInt(btn.getAttribute('data-add-pkg'), 10);
		var pkg = null;
		(detail.packages || []).forEach(function (p) { if (p.id === pkgId) pkg = p; });
		if (!pkg) return;
		addToCart({
			line_type: 'bookset_package',
			bookset_id: detail.id,
			package_id: pkg.id,
			name: detail.bookset_name + ' — ' + pkg.package_name,
			meta: 'bookset',
			qty: 1,
			unit_price: Number(pkg.selling_price) || 0,
			discount: 0
		});
	});

	document.getElementById('posCart').addEventListener('input', function (e) {
		if (!e.target.matches('.qty-input')) return;
		var idx = parseInt(e.target.getAttribute('data-idx'), 10);
		var v = parseInt(e.target.value, 10);
		if (!cart[idx]) return;
		cart[idx].qty = isNaN(v) || v < 1 ? 1 : v;
		renderCart();
	});
	document.getElementById('posCart').addEventListener('click', function (e) {
		var rem = e.target.closest('[data-remove]');
		if (rem) {
			cart.splice(parseInt(rem.getAttribute('data-remove'), 10), 1);
			renderCart();
			return;
		}
		var inc = e.target.closest('[data-qty-inc]');
		if (inc) {
			var i = parseInt(inc.getAttribute('data-qty-inc'), 10);
			if (cart[i]) { cart[i].qty += 1; renderCart(); }
			return;
		}
		var dec = e.target.closest('[data-qty-dec]');
		if (dec) {
			var d = parseInt(dec.getAttribute('data-qty-dec'), 10);
			if (cart[d]) {
				cart[d].qty = Math.max(1, cart[d].qty - 1);
				renderCart();
			}
		}
	});
	document.getElementById('posClearCart').addEventListener('click', function () {
		if (!cart.length) return;
		if (confirm('Clear the current cart?')) {
			cart = [];
			renderCart();
			setMsg('', true);
		}
	});
	document.getElementById('posDiscount').addEventListener('input', renderCart);
	document.getElementById('posCheckoutBtn').addEventListener('click', checkout);

	renderCart();
})();
</script>
