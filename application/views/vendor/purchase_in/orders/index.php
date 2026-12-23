<?php
	$status_badge = function($status) {
		$s = strtolower((string)$status);
		if ($s === 'received') return 'erp-badge erp-badge-green';
		if ($s === 'partial') return 'erp-badge erp-badge-amber';
		if ($s === 'pending') return 'erp-badge erp-badge-blue';
		if ($s === 'merged') return 'erp-badge erp-badge-gray';
		return 'erp-badge erp-badge-gray';
	};
ob_start();
?>
<a href="<?php echo base_url('purchase-in/orders/add'); ?>" class="btn btn-primary btn-sm">
	<i class="isax isax-add me-1"></i>New Purchase Order
</a>
<?php
$po_actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Purchase Orders',
	'subtitle' => 'Home · Purchase In · Orders',
	'back_url' => base_url('dashboard'),
	'actions_html' => $po_actions
));
$filters = isset($filters) && is_array($filters) ? $filters : array();
$total_items = isset($total_items) ? (int)$total_items : (!empty($items) ? count($items) : 0);
$current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
$per_page = isset($per_page) ? max(1, (int)$per_page) : 20;
$total_pages = isset($total_pages) ? (int)$total_pages : 1;
$po_extra = 0;
foreach (array('company_id', 'warehouse_id', 'purchase_vendor_id', 'date_from', 'date_to') as $ek) {
	if (!empty($filters[$ek])) $po_extra++;
}
$reset_url = base_url('purchase-in/orders');
?>

<form method="get" action="<?php echo base_url('purchase-in/orders'); ?>" class="erp-filter-bar <?php echo $po_extra > 0 ? 'is-expanded' : ''; ?>">
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>" placeholder="PO no, company, warehouse, vendor...">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Status</label>
			<select name="status" class="form-select select">
				<option value="">All Status</option>
				<option value="draft" <?php echo (isset($filters['status']) && $filters['status'] === 'draft') ? 'selected' : ''; ?>>Draft</option>
				<option value="pending" <?php echo (isset($filters['status']) && $filters['status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
				<option value="partial" <?php echo (isset($filters['status']) && $filters['status'] === 'partial') ? 'selected' : ''; ?>>Partial</option>
				<option value="received" <?php echo (isset($filters['status']) && $filters['status'] === 'received') ? 'selected' : ''; ?>>Received</option>
			</select>
		</div>
		<div class="erp-filter-actions">
			<button type="button" class="erp-filter-more">
				<i class="isax isax-filter"></i>
				<span class="erp-filter-more-label"><?php echo $po_extra > 0 ? 'Fewer filters' : 'More filters'; ?></span>
				<span class="erp-filter-badge <?php echo $po_extra ? '' : 'is-zero'; ?>"><?php echo $po_extra ?: ''; ?></span>
				<i class="isax isax-arrow-down-1 erp-filter-chevron"></i>
			</button>
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo htmlspecialchars($reset_url); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
	<div class="erp-filter-extra">
		<div class="erp-filter-field">
			<label class="erp-filter-label">Company</label>
			<select name="company_id" class="form-select select">
				<option value="">All Companies</option>
				<?php if (!empty($companies)): foreach ($companies as $co): ?>
					<option value="<?php echo (int)$co['id']; ?>" <?php echo (isset($filters['company_id']) && (int)$filters['company_id'] === (int)$co['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$co['company_name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Warehouse</label>
			<select name="warehouse_id" class="form-select select">
				<option value="">All Warehouses</option>
				<?php if (!empty($warehouses)): foreach ($warehouses as $wh): ?>
					<option value="<?php echo (int)$wh['id']; ?>" <?php echo (isset($filters['warehouse_id']) && (int)$filters['warehouse_id'] === (int)$wh['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$wh['warehouse_name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Vendor</label>
			<select name="purchase_vendor_id" class="form-select select">
				<option value="">All Vendors</option>
				<?php if (!empty($suppliers)): foreach ($suppliers as $sup): ?>
					<option value="<?php echo (int)$sup['id']; ?>" <?php echo (isset($filters['purchase_vendor_id']) && (int)$filters['purchase_vendor_id'] === (int)$sup['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$sup['vendor_name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Date from</label>
			<input type="date" name="date_from" class="form-control" value="<?php echo isset($filters['date_from']) ? htmlspecialchars($filters['date_from']) : ''; ?>">
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Date to</label>
			<input type="date" name="date_to" class="form-control" value="<?php echo isset($filters['date_to']) ? htmlspecialchars($filters['date_to']) : ''; ?>">
		</div>
	</div>
</form>

<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Purchase Orders</h6>
		<div class="erp-table-meta"><?php echo $total_items; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>#</th>
						<th>PO No</th>
						<th>Date</th>
						<th>Company</th>
						<th>Warehouse</th>
						<th>Vendor</th>
						<th class="text-end">Grand Total</th>
						<th>Status</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($items)): ?>
						<?php $sr = (($current_page - 1) * $per_page) + 1; foreach ($items as $row): ?>
							<?php $st = strtolower((string)$row['status']); ?>
							<tr>
								<td class="text-nowrap"><?php echo $sr++; ?></td>
								<td class="text-nowrap"><span class="fw-semibold"><?php echo htmlspecialchars((string)$row['po_no']); ?></span></td>
								<td class="text-nowrap"><?php echo !empty($row['po_date']) ? date('d M Y', strtotime($row['po_date'])) : '-'; ?></td>
								<td class="text-nowrap"><?php echo htmlspecialchars((string)($row['company_name'] ?: '-')); ?></td>
								<td class="text-nowrap"><?php echo htmlspecialchars((string)($row['warehouse_name'] ?: '-')); ?></td>
								<td class="text-nowrap"><?php echo htmlspecialchars((string)($row['supplier_name'] ?: '-')); ?></td>
								<td class="text-end text-nowrap">₹<?php echo number_format((float)$row['grand_total'], 2); ?></td>
								<td class="text-nowrap"><span class="<?php echo $status_badge($st); ?> text-capitalize"><?php echo htmlspecialchars((string)$row['status']); ?></span></td>
								<td class="text-end text-nowrap">
									<div class="dropdown erp-row-actions d-inline-block">
										<button type="button" class="btn btn-sm erp-kebab-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Actions">
											<span class="erp-kebab-dots" aria-hidden="true"></span>
										</button>
										<?php
											$invoice_rel = !empty($row['invoice_pdf_path']) ? ltrim((string)$row['invoice_pdf_path'], '/') : '';
											$has_invoice = ($invoice_rel !== '' && is_file(FCPATH . $invoice_rel));
										?>
										<ul class="dropdown-menu dropdown-menu-end shadow-sm">
											<li>
												<a class="dropdown-item" href="<?php echo base_url('purchase-in/orders/view/' . (int)$row['id']); ?>">
													<i class="isax isax-eye me-2"></i>View
												</a>
											</li>
											<li>
												<a class="dropdown-item" href="<?php echo base_url('purchase-in/orders/edit/' . (int)$row['id']); ?>">
													<i class="isax isax-edit-2 me-2"></i>Edit
												</a>
											</li>
											<li>
												<form method="post" action="<?php echo base_url('purchase-in/orders/delete/' . (int)$row['id']); ?>" onsubmit="return confirm('Delete this purchase order? The action is logged with who deleted it and when.');">
													<button type="submit" class="dropdown-item text-danger">
														<i class="isax isax-trash me-2"></i>Delete
													</button>
												</form>
											</li>
											<?php if ($has_invoice): ?>
												<li>
													<a class="dropdown-item" href="<?php echo base_url('purchase-in/orders/pdf/' . (int)$row['id']); ?>" target="_blank" rel="noopener">
														<i class="isax isax-document-download me-2"></i>View Invoice
													</a>
												</li>
											<?php else: ?>
												<li>
													<a class="dropdown-item" href="<?php echo base_url('purchase-in/orders/pdf/' . (int)$row['id']); ?>" target="_blank" rel="noopener">
														<i class="isax isax-document-text me-2"></i>Generate Invoice
													</a>
												</li>
											<?php endif; ?>
											<?php if ($st !== 'received'): ?>
												<li>
													<button type="button" class="dropdown-item btn-receive" data-po-id="<?php echo (int)$row['id']; ?>">
														<i class="isax isax-box-tick me-2"></i>Receive Delivery
													</button>
												</li>
											<?php endif; ?>
										</ul>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else:
						ob_start();
						?>
						<a href="<?php echo base_url('purchase-in/orders/add'); ?>">Create your first PO</a>
						<?php
						$empty_action = ob_get_clean();
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 9,
							'icon' => 'receipt-item',
							'message' => 'No purchase orders found.',
							'action_html' => $empty_action,
						));
					endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<div class="erp-pager">
		<div class="erp-pager-meta">
			<?php
			if (!empty($items) && $total_items > 0) {
				$from = (($current_page - 1) * $per_page) + 1;
				$to = min($current_page * $per_page, $total_items);
				echo 'Showing ' . $from . '–' . $to . ' of ' . $total_items;
			} else {
				echo '0 records';
			}
			?>
		</div>
		<?php if ($total_pages > 1): ?>
			<nav aria-label="Page navigation">
				<ul class="pagination mb-0">
					<?php if ($current_page > 1): ?>
						<li class="page-item">
							<a class="page-link" href="<?php echo base_url('purchase-in/orders?' . http_build_query(array_merge($filters, array('page' => $current_page - 1, 'per_page' => $per_page)))); ?>">&lsaquo;</a>
						</li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
					<?php endif; ?>
					<?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
						<li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
							<?php if ($i == $current_page): ?>
								<span class="page-link"><?php echo $i; ?></span>
							<?php else: ?>
								<a class="page-link" href="<?php echo base_url('purchase-in/orders?' . http_build_query(array_merge($filters, array('page' => $i, 'per_page' => $per_page)))); ?>"><?php echo $i; ?></a>
							<?php endif; ?>
						</li>
					<?php endfor; ?>
					<?php if ($current_page < $total_pages): ?>
						<li class="page-item">
							<a class="page-link" href="<?php echo base_url('purchase-in/orders?' . http_build_query(array_merge($filters, array('page' => $current_page + 1, 'per_page' => $per_page)))); ?>">&rsaquo;</a>
						</li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&rsaquo;</span></li>
					<?php endif; ?>
				</ul>
			</nav>
		<?php else: ?>
			<div></div>
		<?php endif; ?>
	</div>
</div>

<style>
#receiveDeliveryModal .recv-modal-header {
	background: var(--vendor-sidebar-bg, var(--vendor-primary, #7539ff)) !important;
	color: #fff !important;
}
#receiveDeliveryModal .recv-modal-header .modal-title,
#receiveDeliveryModal .recv-modal-header h6 {
	color: #fff !important;
}
#receiveDeliveryModal .recv-lines thead th {
	background: var(--vendor-sidebar-bg, var(--vendor-primary, #7539ff)) !important;
	color: #fff !important;
	border-color: transparent !important;
	font-size: 0.75rem;
	text-transform: uppercase;
	letter-spacing: .03em;
	white-space: nowrap;
}
#receiveDeliveryModal .recv-lines thead th.recv-qty-col {
	min-width: 110px;
}
#receiveDeliveryModal .modal-dialog {
	max-width: min(1180px, 96vw);
	max-height: calc(100vh - 1.5rem);
	margin: 0.75rem auto;
}
#receiveDeliveryModal .modal-content {
	max-height: calc(100vh - 1.5rem);
	overflow: hidden;
}
#receiveDeliveryModal .modal-body {
	overflow-y: auto;
	min-height: 0;
}
#receiveDeliveryModal .recv-lines input.form-control-sm {
	min-width: 72px;
}
#receiveDeliveryModal .recv-lines .recv-taxable,
#receiveDeliveryModal .recv-lines .recv-gst-amt,
#receiveDeliveryModal .recv-lines .recv-line-total {
	white-space: nowrap;
	font-variant-numeric: tabular-nums;
}
#receiveDeliveryModal .recv-lines tr.recv-school-group td {
	background: #e8eef1 !important;
	color: #25404C !important;
	border-color: #d5dee3 !important;
	font-weight: 700;
	padding: 0.45rem 0.65rem;
}
#receiveDeliveryModal .recv-lines tr.recv-school-group .recv-school-kicker {
	font-size: 0.68rem;
	letter-spacing: 0.06em;
	text-transform: uppercase;
	color: #5c7380;
	margin-right: 0.45rem;
}
</style>
<div class="modal fade" id="receiveDeliveryModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xl modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header recv-modal-header">
				<h6 class="modal-title mb-0 text-white">Receive Delivery</h6>
				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<div id="recvError" class="alert alert-danger py-2 d-none"></div>
				<div id="recvMultiWhNote" class="alert alert-warning py-2 d-none">This PO delivers to more than one warehouse. Saving creates a separate purchase receipt for each warehouse, and stock goes into that warehouse. Transport charges are split across the receipts by item value.</div>
				<div class="row g-2 mb-3">
					<div class="col-md-4">
						<label class="form-label small fw-semibold mb-1">Company</label>
						<input type="text" class="form-control form-control-sm" id="recvCompany" readonly>
					</div>
					<div class="col-md-4">
						<label class="form-label small fw-semibold mb-1">Warehouse</label>
						<input type="text" class="form-control form-control-sm" id="recvWarehouse" readonly>
					</div>
					<div class="col-md-4">
						<label class="form-label small fw-semibold mb-1">Vendor</label>
						<input type="text" class="form-control form-control-sm" id="recvVendor" readonly>
					</div>
					<div class="col-md-4">
						<label class="form-label small fw-semibold mb-1" id="recvPrNoLabel">Suggested PR No</label>
						<input type="text" class="form-control form-control-sm" id="recvPrNo" readonly>
					</div>
					<div class="col-md-4">
						<label class="form-label small fw-semibold mb-1">Invoice No <span class="text-danger">*</span></label>
						<input type="text" class="form-control form-control-sm" id="recvInvoiceNo" placeholder="Invoice Number">
					</div>
					<div class="col-md-4">
						<label class="form-label small fw-semibold mb-1">Received Date</label>
						<input type="date" class="form-control form-control-sm" id="recvDate" value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>">
					</div>
				</div>
				<div class="table-responsive">
					<table class="table table-sm align-middle mb-0 recv-lines">
						<thead>
							<tr>
								<th>#</th>
								<th>Product</th>
								<th class="text-end">Ordered</th>
								<th class="text-end">Received</th>
								<th class="text-end">Pending</th>
								<th>Base Rate</th>
								<th title="Discount % before GST">Disc %</th>
								<th class="text-end">Taxable</th>
								<th class="text-end">GST %</th>
								<th class="text-end">GST Amt</th>
								<th class="recv-qty-col">Receive Qty</th>
								<th class="text-end">Line Total</th>
							</tr>
						</thead>
						<tbody id="recvLinesBody"></tbody>
					</table>
				</div>
				<div class="mt-3">
					<label class="form-label small fw-semibold mb-2">Transport Charges And GST</label>
					<div class="d-flex flex-wrap align-items-end gap-2">
						<div style="width:130px">
							<label class="form-label small text-muted mb-1">Amount</label>
							<input type="number" step="0.01" min="0" class="form-control form-control-sm" id="recvTransportAmount" value="0" placeholder="Amount">
						</div>
						<div style="width:110px">
							<label class="form-label small text-muted mb-1">GST %</label>
							<input type="number" step="0.01" min="0" class="form-control form-control-sm" id="recvTransportPercent" value="0" placeholder="GST %">
						</div>
						<div style="width:130px">
							<label class="form-label small text-muted mb-1">Effect</label>
							<input type="text" class="form-control form-control-sm bg-light" id="recvTransportEffect" value="0.00" readonly>
						</div>
						<div class="ms-auto text-end">
							<div class="small text-muted">Items Total: <strong id="recvItemsTotal">₹0.00</strong></div>
							<div class="fw-bold">Receipt Total: <span id="recvGrandTotal">₹0.00</span></div>
						</div>
					</div>
				</div>
				<input type="hidden" id="recvPoId" value="">
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary btn-sm" id="btnSaveReceive"><i class="isax isax-tick-circle me-1"></i>Save Receipt</button>
			</div>
		</div>
	</div>
</div>

<script>
(function(){
	function whenBootstrapReady(cb){
		if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
			cb();
			return;
		}
		window.addEventListener('load', function(){ cb(); });
		var tries = 0;
		var t = setInterval(function(){
			tries++;
			if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
				clearInterval(t);
				cb();
			} else if (tries > 40) {
				clearInterval(t);
			}
		}, 50);
	}

	whenBootstrapReady(function(){
		var urls = {
			data: <?php echo json_encode(base_url('purchase-in/orders/receive-data/')); ?>,
			save: <?php echo json_encode(base_url('purchase-in/orders/receive-save')); ?>
		};
		var modalEl = document.getElementById('receiveDeliveryModal');
		if (!modalEl || typeof bootstrap === 'undefined') return;
		var modal = bootstrap.Modal.getOrCreateInstance(modalEl);

		function showErr(msg){
			var el = document.getElementById('recvError');
			el.textContent = msg || '';
			el.classList.toggle('d-none', !msg);
		}
		function esc(s){ var d=document.createElement('div'); d.textContent=s==null?'':String(s); return d.innerHTML; }
		function fmtQty(n){ var x=Number(n)||0; return (Math.round(x*1000)/1000).toString(); }
		function money(n){ return '₹' + (Number(n)||0).toFixed(2); }
		function num(v){ var n = Number(v); return isFinite(n) ? n : 0; }
		function clampPct(p){ if (p < 0) return 0; if (p > 100) return 100; return p; }
		var recvPricing = { discount_percent: 0, discount_amount: 0, without_gst: 0, lines: {} };
		function roundMoney(n){ return Math.round((Number(n) || 0) * 100) / 100; }
		function priceReceiveLines(){
			var priced = [];
			document.querySelectorAll('#recvLinesBody tr[data-po-item-id]').forEach(function(tr){
				var id = tr.getAttribute('data-po-item-id');
				var src = recvPricing.lines[id] || {};
				var ordered = num(src.ordered_qty);
				var rateInput = tr.querySelector('.recv-rate');
				var discInput = tr.querySelector('.recv-disc-pct');
				var qtyInput = tr.querySelector('.recv-qty');
				var rate = rateInput && !rateInput.disabled ? num(rateInput.value) : num(src.rate);
				var discPct = discInput && !discInput.disabled ? clampPct(num(discInput.value)) : clampPct(num(src.discount_percent));
				var recvQty = qtyInput && !qtyInput.disabled ? num(qtyInput.value) : 0;
				var gross = roundMoney(ordered * rate);
				var origGross = roundMoney(num(src.ordered_qty) * num(src.rate));
				var origPct = origGross > 0 ? roundMoney((num(src.discount) / origGross) * 100) : 0;
				var unchanged = Math.abs(rate - num(src.rate)) < 0.0001 && Math.abs(discPct - origPct) < 0.001;
				var discAmt = unchanged ? num(src.discount) : roundMoney(gross * discPct / 100);
				if (discAmt < 0) discAmt = 0;
				if (discAmt > gross) discAmt = gross;
				var basic = Math.max(0, roundMoney(gross - discAmt));
				var gstPct = recvPricing.without_gst ? 0 : num(src.gst_percent);
				priced.push({
					tr: tr,
					id: id,
					ordered: ordered,
					recvQty: recvQty,
					rate: rate,
					discPct: discPct,
					discAmt: discAmt,
					basic: basic,
					gstPct: gstPct,
					taxable: basic,
					gstAmt: 0,
					lineTotal: basic
				});
			});
			var orderBasic = 0;
			priced.forEach(function(l){ orderBasic += l.basic; });
			orderBasic = roundMoney(orderBasic);
			var dAmt = roundMoney(recvPricing.discount_amount);
			if (num(recvPricing.discount_percent) > 0) {
				dAmt = roundMoney(orderBasic * num(recvPricing.discount_percent) / 100);
			}
			if (dAmt < 0) dAmt = 0;
			if (dAmt > orderBasic) dAmt = orderBasic;
			var allocated = 0;
			priced.forEach(function(l, i){
				var share = 0;
				if (i === priced.length - 1) share = roundMoney(dAmt - allocated);
				else {
					share = orderBasic > 0 ? roundMoney(dAmt * l.basic / orderBasic) : 0;
					allocated = roundMoney(allocated + share);
				}
				if (share > l.basic) share = l.basic;
				l.taxable = Math.max(0, roundMoney(l.basic - share));
				l.gstAmt = roundMoney(l.taxable * l.gstPct / 100);
				l.lineTotal = roundMoney(l.taxable + l.gstAmt);
			});
			return priced;
		}
		function lineCalc(tr){
			var priced = priceReceiveLines();
			var match = null;
			priced.forEach(function(l){ if (l.tr === tr) match = l; });
			if (!match) {
				return { qty: 0, rate: 0, discPct: 0, discAmt: 0, taxable: 0, gstPct: 0, gstAmt: 0, total: 0 };
			}
			var full = match.ordered > 0 && match.recvQty + 0.0001 >= match.ordered;
			var ratio = match.ordered > 0 ? (match.recvQty / match.ordered) : 0;
			var taxable = full ? match.taxable : roundMoney(match.taxable * ratio);
			var gstAmt = full ? match.gstAmt : roundMoney(match.gstAmt * ratio);
			var total = roundMoney(taxable + gstAmt);
			return { qty: match.recvQty, rate: match.rate, discPct: match.discPct, discAmt: match.discAmt, taxable: taxable, gstPct: match.gstPct, gstAmt: gstAmt, total: total };
		}
		function updateRecvLineDisplay(tr){
			var c = lineCalc(tr);
			var taxEl = tr.querySelector('.recv-taxable');
			var gstEl = tr.querySelector('.recv-gst-amt');
			var totEl = tr.querySelector('.recv-line-total');
			if (taxEl) taxEl.textContent = money(c.taxable);
			if (gstEl) gstEl.textContent = money(c.gstAmt);
			if (totEl) totEl.textContent = money(c.total);
			return c;
		}
		function recalcRecvTotal(){
			var itemsTotal = 0;
			document.querySelectorAll('#recvLinesBody tr[data-po-item-id]').forEach(function(tr){
				var c = updateRecvLineDisplay(tr);
				itemsTotal += c.total;
			});
			var tPct = num(document.getElementById('recvTransportPercent').value);
			var tAmt = num(document.getElementById('recvTransportAmount').value);
			var tEffect = tAmt + (tAmt * tPct / 100);
			document.getElementById('recvTransportEffect').value = tEffect.toFixed(2);
			document.getElementById('recvItemsTotal').textContent = money(itemsTotal);
			document.getElementById('recvGrandTotal').textContent = money(itemsTotal + tEffect);
		}

		function openReceive(poId){
			showErr('');
			document.getElementById('recvPoId').value = poId;
			document.getElementById('recvCompany').value = '';
			document.getElementById('recvWarehouse').value = '';
			document.getElementById('recvVendor').value = '';
			document.getElementById('recvPrNo').value = '';
			document.getElementById('recvInvoiceNo').value = '';
			document.getElementById('recvDate').value = '<?php echo date('Y-m-d'); ?>';
			document.getElementById('recvDate').min = '<?php echo date('Y-m-d'); ?>';
			document.getElementById('recvTransportPercent').value = '0';
			document.getElementById('recvTransportAmount').value = '0';
			document.getElementById('recvTransportEffect').value = '0.00';
			document.getElementById('recvLinesBody').innerHTML = '<tr><td colspan="12" class="text-center text-muted">Loading...</td></tr>';
			recalcRecvTotal();
			modal.show();

			fetch(urls.data + poId, { credentials: 'same-origin' })
				.then(function(r){ return r.text().then(function(t){ try { return JSON.parse(t); } catch(e){ throw new Error('Invalid response'); } }); })
				.then(function(res){
					if (res.status !== 'success') {
						showErr(res.message || 'Failed to load PO');
						return;
					}
					document.getElementById('recvPoId').value = res.po.id;
					document.getElementById('recvCompany').value = res.po.company || '';
					document.getElementById('recvWarehouse').value = res.po.warehouse || '';
					document.getElementById('recvVendor').value = res.po.vendor || '';
					document.getElementById('recvPrNo').value = (res.suggested_pr && res.suggested_pr.pr_no) ? res.suggested_pr.pr_no : '';
					recvPricing = {
						discount_percent: num(res.po.discount_percent),
						discount_amount: num(res.po.discount_amount),
						without_gst: num(res.po.without_gst),
						lines: {}
					};
					var lines = res.lines || [];
					lines.forEach(function(l){ recvPricing.lines[String(l.po_item_id)] = l; });
					var multiWh = num(res.po.multi_warehouse) === 1;
					var multiNote = document.getElementById('recvMultiWhNote');
					multiNote.classList.toggle('d-none', !multiWh);
					document.getElementById('recvPrNoLabel').textContent = multiWh ? 'Suggested PR No (first receipt)' : 'Suggested PR No';
					var hasSchool = lines.some(function(l){ return Number(l.school_id) > 0 || String(l.school_name || '').trim() !== ''; });
					var showHeads = hasSchool || multiWh;
					var groups = [];
					var groupIndex = {};
					lines.forEach(function(l){
						var key = 'none';
						if (Number(l.school_id) > 0) key = 'id:' + l.school_id;
						else if (String(l.school_name || '').trim() !== '') key = 'name:' + String(l.school_name).trim().toLowerCase();
						if (multiWh) key += '|wh:' + String(l.warehouse_id || '');
						if (groupIndex[key] === undefined) {
							groupIndex[key] = groups.length;
							groups.push({ name: String(l.school_name || '').trim() || 'No school', warehouse: String(l.warehouse_name || ''), lines: [] });
						}
						groups[groupIndex[key]].lines.push(l);
					});
					var renderGroups = showHeads ? groups : [{ name: '', lines: lines }];
					var rowNo = 0;
					document.getElementById('recvLinesBody').innerHTML = renderGroups.map(function(group){
						var html = '';
						if (showHeads) {
							html += '<tr class="recv-school-group"><td colspan="12">'+
								(hasSchool ? '<span class="recv-school-kicker">School</span>'+esc(group.name) : '')+
								(multiWh ? '<span class="recv-school-kicker ms-3">Deliver to</span>'+esc(group.warehouse) : '')+
							'</td></tr>';
						}
						html += group.lines.map(function(l){
							rowNo++;
							var pending = Number(l.qty_pending) || 0;
							var done = pending <= 0;
							var rate = Number(l.rate) || 0;
							var discPct = Number(l.discount_percent) || 0;
							var gstPct = Number(l.gst_percent) || 0;
							var dis = done ? ' disabled' : '';
							var qtyInput = done
								? '<input type="number" class="form-control form-control-sm recv-qty" value="0" disabled title="Already fully received">'
								: '<input type="number" min="0" step="1" max="'+Math.floor(pending)+'" inputmode="numeric" class="form-control form-control-sm recv-qty" value="'+Math.floor(pending)+'">';
							var rateInput = '<input type="number" min="0" step="0.01" class="form-control form-control-sm recv-rate" value="'+rate+'"'+dis+'>';
							var discInput = '<input type="number" min="0" max="100" step="0.01" class="form-control form-control-sm recv-disc-pct" value="'+(discPct || '')+'" placeholder="0"'+dis+'>';
							return '<tr data-po-item-id="'+l.po_item_id+'" data-gst-percent="'+gstPct+'"'+(done ? ' class="table-light text-muted"' : '')+'>'+
								'<td>'+rowNo+'</td>'+
								'<td>'+esc(l.product_name)+(done ? ' <span class="badge bg-success-subtle text-success">Received</span>' : '')+
									(!showHeads && l.school_name ? '<div class="small text-muted">School: '+esc(l.school_name)+'</div>' : '')+
									(l.hsn ? '<div class="small text-muted">HSN '+esc(l.hsn)+'</div>' : '')+
								'</td>'+
								'<td class="text-end">'+fmtQty(l.ordered_qty)+'</td>'+
								'<td class="text-end text-success fw-semibold">'+fmtQty(l.qty_received)+'</td>'+
								'<td class="text-end '+(pending > 0 ? 'text-warning fw-semibold' : '')+'">'+fmtQty(l.qty_pending)+'</td>'+
								'<td>'+rateInput+'</td>'+
								'<td>'+discInput+'</td>'+
								'<td class="text-end recv-taxable">'+money(0)+'</td>'+
								'<td class="text-end">'+gstPct+'</td>'+
								'<td class="text-end recv-gst-amt">'+money(0)+'</td>'+
								'<td>'+qtyInput+'</td>'+
								'<td class="text-end fw-semibold recv-line-total">'+money(0)+'</td>'+
							'</tr>';
						}).join('');
						return html;
					}).join('');
					document.querySelectorAll('#recvLinesBody .recv-qty:not([disabled]), #recvLinesBody .recv-rate:not([disabled]), #recvLinesBody .recv-disc-pct:not([disabled])').forEach(function(inp){
						inp.addEventListener('input', function(){
							if (inp.classList.contains('recv-qty')) {
								var raw = String(inp.value || '');
								if (raw.indexOf('.') !== -1 || raw.indexOf(',') !== -1 || raw.indexOf('e') !== -1 || raw.indexOf('E') !== -1) {
									inp.value = raw.split(/[.,eE]/)[0].replace(/[^\d]/g, '');
								}
							}
							recalcRecvTotal();
						});
						if (inp.classList.contains('recv-qty')) {
							inp.addEventListener('keydown', function(e){
								if (e.key === '.' || e.key === ',' || e.key === 'e' || e.key === 'E' || e.key === '+' || e.key === '-') e.preventDefault();
							});
						}
					});
					recalcRecvTotal();
				})
				.catch(function(err){ showErr(err.message || 'Failed to load PO'); });
		}

		['recvTransportPercent','recvTransportAmount'].forEach(function(id){
			document.getElementById(id).addEventListener('input', recalcRecvTotal);
		});

		document.addEventListener('click', function(e){
			var btn = e.target.closest('.btn-receive');
			if (!btn) return;
			e.preventDefault();
			openReceive(btn.getAttribute('data-po-id'));
		});

		document.getElementById('btnSaveReceive').addEventListener('click', function(){
			var btn = this;
			var items = [];
			document.querySelectorAll('#recvLinesBody tr').forEach(function(tr){
				var id = tr.getAttribute('data-po-item-id');
				if (!id) return;
				var c = lineCalc(tr);
				if (c.qty > 0) {
					items.push({
						po_item_id: id,
						receive_qty: c.qty,
						rate: c.rate,
						discount_percent: c.discPct
					});
				}
			});
			var invoice = document.getElementById('recvInvoiceNo').value.trim();
			if (!invoice) { showErr('Invoice No is required.'); return; }
			if (!items.length) { showErr('Enter receive qty for at least one line.'); return; }
			var fractionalRecv = items.some(function(item){ return Math.abs(Number(item.receive_qty) - Math.round(Number(item.receive_qty))) > 0.0001; });
			if (fractionalRecv) { showErr('Receive quantity must be a whole number.'); return; }
			showErr('');
			var fd = new FormData();
			var recvDate = document.getElementById('recvDate').value;
			var today = '<?php echo date('Y-m-d'); ?>';
			if (recvDate && recvDate < today) {
				showErr('Past received dates are not allowed.');
				return;
			}
			fd.append('po_id', document.getElementById('recvPoId').value);
			fd.append('invoice_no', invoice);
			fd.append('received_date', recvDate);
			fd.append('transport_percent', document.getElementById('recvTransportPercent').value || 0);
			fd.append('transport_amount', document.getElementById('recvTransportAmount').value || 0);
			fd.append('items', JSON.stringify(items));
			btn.disabled = true;
			fetch(urls.save, { method: 'POST', body: fd, credentials: 'same-origin' })
				.then(function(r){ return r.json(); })
				.then(function(res){
					btn.disabled = false;
					if (res.status === 'success') {
						window.location.href = res.redirect || <?php echo json_encode(base_url('purchase-in/receipts')); ?>;
					} else {
						showErr(res.message || 'Failed to save');
					}
				})
				.catch(function(){ btn.disabled = false; showErr('Failed to save'); });
		});

		var params = new URLSearchParams(window.location.search);
		var autoId = params.get('receive');
		if (autoId) openReceive(autoId);
	});
})();
</script>
