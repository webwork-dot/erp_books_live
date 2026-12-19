<?php
	$suggested = isset($suggested_po) && is_array($suggested_po) ? $suggested_po : array('po_no' => 'PO-0001/26-27', 'fy_label' => '26-27');
	$companies = isset($companies) ? $companies : array();
	$warehouses = isset($warehouses) ? $warehouses : array();
	$suppliers = isset($suppliers) ? $suppliers : array();
	$pf = isset($product_filters) && is_array($product_filters) ? $product_filters : array();
	$pf_publishers = isset($pf['publishers']) ? $pf['publishers'] : array();
	$pf_boards = isset($pf['boards']) ? $pf['boards'] : array();
	$pf_grades = isset($pf['grades']) ? $pf['grades'] : array();
	$pf_ages = isset($pf['ages']) ? $pf['ages'] : array();
	$pf_st_cats = isset($pf['stationery_categories']) ? $pf['stationery_categories'] : array();
	$pf_st_brands = isset($pf['stationery_brands']) ? $pf['stationery_brands'] : array();
	$pf_st_colours = isset($pf['stationery_colours']) ? $pf['stationery_colours'] : array();
	$pf_schools = isset($pf['schools']) ? $pf['schools'] : array();
	$pf_uniform_types = isset($pf['uniform_types']) ? $pf['uniform_types'] : array();
	$pf_shoe_types = isset($pf['shoe_types']) ? $pf['shoe_types'] : array();
	$has_textbook_feature = !empty($has_textbook_feature);
	$has_notebook_feature = !empty($has_notebook_feature);
	$has_stationery_feature = !empty($has_stationery_feature);
	$has_uniform_feature = !empty($has_uniform_feature);
	$has_shoe_feature = !empty($has_shoe_feature);
	$active_suppliers = array();
	foreach ($suppliers as $s) {
		if (!isset($s['status']) || (int)$s['status'] === 1) {
			$active_suppliers[] = $s;
		}
	}
?>
<style>
.po-form .form-label { font-size: 0.72rem; font-weight: 600; margin-bottom: 0.1rem; }
.po-form .card { border: 1px solid #d8e0ea; border-radius: 8px; }
.po-form .card-body { padding: 0.55rem 0.7rem; }
.po-form .form-control-sm, .po-form .form-select-sm { min-height: 30px; padding-top: 0.2rem; padding-bottom: 0.2rem; font-size: 0.78rem; }
.po-party-box { background: #f8fafc; border: 1px solid #d8e0ea; border-radius: 6px; padding: 0.45rem 0.55rem; min-height: 88px; }
.po-party-box h6 { font-size: 0.72rem; font-weight: 700; margin-bottom: 0.25rem; }
.po-party-box .muted { color: #6c757d; font-size: 0.7rem; line-height: 1.25; }
.po-lines-card { overflow: visible; }
.po-lines-card .card-body { overflow: visible; }
.po-lines-wrap { overflow: visible !important; }
.po-lines,
.po-charges {
	border: 1px solid #c5d0de;
	border-collapse: collapse;
}
.po-lines th, .po-lines td,
.po-charges th, .po-charges td {
	border: 1px solid #c5d0de !important;
	padding: 0.28rem 0.4rem !important;
}
.po-lines thead th,
.po-charges thead th {
	background: var(--vendor-sidebar-bg, var(--vendor-primary, #7539ff)) !important;
	color: #fff !important;
	font-size: 0.68rem;
	text-transform: uppercase;
	letter-spacing: .03em;
	white-space: nowrap;
}
.po-lines tbody td { vertical-align: middle; background: #fffdf8; }
.po-lines tbody td.po-prod-cell { overflow: visible; position: relative; }
.po-lines tfoot td { background: #f1f5f9; font-size: 0.75rem; }
.po-charges tbody td { background: #fff; font-size: 0.75rem; vertical-align: middle; }
.po-charges tfoot td { background: #f1f5f9; }
.po-lines .form-control, .po-lines .form-select,
.po-charges .form-control { font-size: 0.78rem; min-height: 28px; padding: 0.15rem 0.35rem; }
.po-summary { border: 1px solid #c5d0de; border-radius: 6px; padding: 0.5rem 0.6rem; background: #fff; }
.po-summary .row-line { display: flex; justify-content: space-between; font-size: 0.72rem; padding: 0.12rem 0; }
.po-summary .row-line.total { font-weight: 700; border-top: 1px solid #d8e0ea; margin-top: 0.25rem; padding-top: 0.3rem; }
.po-product-dd {
	position: fixed;
	z-index: 1080;
	background: #fff;
	border: 1px solid #c5d0de;
	border-radius: 8px;
	max-height: 420px;
	overflow: auto;
	box-shadow: 0 14px 36px rgba(15,23,42,.18);
	display: none;
	min-width: 520px;
}
.po-product-dd .dd-head {
	position: sticky;
	top: 0;
	z-index: 2;
	background: #f8fafc;
	border-bottom: 1px solid #e2e8f0;
	padding: 0.4rem 0.55rem;
	display: flex;
	gap: 0.35rem;
	flex-wrap: wrap;
	align-items: center;
}
.po-product-dd .dd-chip {
	border: 1px solid #cbd5e1;
	background: #fff;
	border-radius: 999px;
	padding: 0.1rem 0.55rem;
	font-size: 0.68rem;
	cursor: pointer;
	color: #334155;
}
.po-product-dd .dd-chip.active {
	background: var(--vendor-sidebar-bg, #1e293b);
	border-color: transparent;
	color: #fff;
}
.po-product-dd .dd-hint { margin-left: auto; font-size: 0.65rem; color: #94a3b8; }
.po-product-dd .item { padding: 0.45rem 0.65rem; cursor: pointer; border-bottom: 1px solid #eef2f7; display: grid; grid-template-columns: 1fr auto; gap: 0.35rem 0.75rem; align-items: center; }
.po-product-dd .item:hover,
.po-product-dd .item.active { background: #fff7ed; }
.po-product-dd .item .name { font-weight: 600; font-size: 0.8rem; line-height: 1.25; }
.po-product-dd .item .meta { font-size: 0.68rem; color: #64748b; }
.po-product-dd .item .stock { font-size: 0.72rem; font-weight: 650; white-space: nowrap; }
.po-sys-badge {
	display: inline-block;
	font-size: 0.62rem;
	font-weight: 700;
	letter-spacing: 0.02em;
	color: #0369a1;
	background: #e0f2fe;
	border-radius: 3px;
	padding: 0.05rem 0.35rem;
	margin-left: 0.35rem;
	vertical-align: middle;
	white-space: nowrap;
}
.po-product-dd .item .stock.in { color: #15803d; }
.po-product-dd .item .stock.out { color: #b91c1c; }
.po-prod-wrap .btn-browse-prod {
	position: absolute;
	right: 24px;
	top: 50%;
	transform: translateY(-50%);
	width: 20px;
	height: 20px;
	border: 0;
	background: transparent;
	color: #64748b;
	padding: 0;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	border-radius: 50%;
	cursor: pointer;
}
.po-prod-wrap .btn-browse-prod:hover { color: var(--vendor-primary, #7539ff); background: #eef2ff; }
.po-prod-wrap .prod-search { padding-right: 2.6rem; }
.po-prod-wrap.has-value .prod-search { padding-right: 2.6rem; }
.po-prod-wrap.has-value .btn-browse-prod { right: 24px; }
#poProductModal .modal-dialog { max-width: 980px; }
#poProductModal .po-pick-chips .btn { font-size: 0.72rem; padding: 0.2rem 0.55rem; }
#poProductModal .table thead th { font-size: 0.7rem; white-space: nowrap; }
#poProductModal .table td { font-size: 0.78rem; vertical-align: middle; }
#poProductModal .po-pick-row { cursor: pointer; }
#poProductModal .po-pick-row:hover,
#poProductModal .po-pick-row.active { background: #fff7ed; }
#poProductModal .po-subfilters { border: 1px solid #e2e8f0; border-radius: 6px; padding: 0.55rem 0.65rem; background: #f8fafc; margin-bottom: 0.55rem; display: none; }
#poProductModal .po-subfilters.show { display: block; }
#poProductModal .po-subfilters .sa-title { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #64748b; margin-bottom: 0.35rem; }
#poProductModal .po-subfilters .form-label { font-size: 0.68rem; margin-bottom: 0.1rem; font-weight: 600; }
#poProductModal .po-subfilters .form-select-sm { min-height: 28px; font-size: 0.75rem; padding-top: 0.15rem; padding-bottom: 0.15rem; }
.po-tax-bar { background: #eef1f5; border: 1px solid #c5d0de; border-radius: 6px; padding: 0.35rem 0.55rem; font-size: 0.72rem; }
.po-tax-bar span { margin-right: 0.85rem; }
.po-tax-bar .tax { color: #2563eb; font-weight: 600; }
.po-grand { background: var(--vendor-sidebar-bg, var(--vendor-primary, #7539ff)); color: #fff; border-radius: 4px; padding: 0.35rem 0.75rem; font-weight: 800; font-size: 1.15rem; letter-spacing: 0.01em; display: inline-block; min-width: 7.5rem; text-align: right; }
.po-active-row { box-shadow: inset 3px 0 0 #f97316; }
.po-actions { display: inline-flex; flex-direction: row; align-items: center; gap: 0.25rem; white-space: nowrap; }
.po-actions .btn { flex: 0 0 auto; padding: 0.15rem 0.35rem; }
.po-line-meta { display: inline-flex; flex-direction: row; align-items: center; gap: 0.3rem; white-space: nowrap; }
.po-line-meta .line-no { min-width: 1rem; font-weight: 600; font-size: 0.75rem; }
.po-line-meta .btn-hist { color: var(--vendor-primary, #7539ff); line-height: 1; padding: 0; border: 0; background: transparent; display: inline-flex; align-items: center; }
.po-line-meta .btn-hist i { font-size: 0.95rem; }
.po-shortcuts { font-size: 0.68rem; color: #64748b; }
.po-shortcuts kbd {
	display: inline-block;
	padding: 0.05rem 0.28rem;
	font-size: 0.65rem;
	border: 1px solid #cbd5e1;
	border-radius: 3px;
	background: #f8fafc;
	color: #334155;
}
.po-disabled-field { background: #f1f5f9 !important; }
.po-form .select2-container { width: 100% !important; }
.po-form .select2-container--default .select2-selection--single {
	min-height: 30px;
	height: 30px;
	border: 1px solid #ced4da;
	border-radius: 0.25rem;
	padding: 0;
	position: relative;
}
.po-form .select2-container--default .select2-selection--single .select2-selection__rendered {
	line-height: 28px;
	padding-left: 0.5rem;
	padding-right: 2.4rem;
	font-size: 0.78rem;
	color: #212529;
}
.po-form .select2-container--default .select2-selection--single .select2-selection__arrow {
	height: 28px;
	right: 4px;
	top: 1px;
}
.po-form .select2-container--default .select2-selection--single .select2-selection__clear {
	position: absolute;
	right: 22px;
	top: 0;
	height: 28px;
	line-height: 28px;
	margin: 0;
	padding: 0 4px;
	font-size: 1rem;
	color: #64748b;
	float: none !important;
}
.po-form .select2-container--default .select2-selection--single .select2-selection__clear:hover {
	color: #dc2626;
}
.po-form .select2-dropdown { font-size: 0.78rem; border-color: #ced4da; }
.po-form .select2-results__option { padding: 0.3rem 0.55rem; }
.po-prod-wrap { position: relative; display: block; }
.po-prod-wrap .prod-search { padding-right: 1.7rem; }
.po-prod-wrap .btn-clear-prod {
	position: absolute;
	right: 4px;
	top: 50%;
	transform: translateY(-50%);
	width: 20px;
	height: 20px;
	border: 0;
	background: transparent;
	color: #64748b;
	padding: 0;
	line-height: 1;
	display: none;
	align-items: center;
	justify-content: center;
	border-radius: 50%;
	cursor: pointer;
}
.po-prod-wrap .btn-clear-prod i { font-size: 0.85rem; }
.po-prod-wrap .btn-clear-prod:hover { color: #dc2626; background: #fee2e2; }
.po-prod-wrap.has-value .btn-clear-prod { display: inline-flex; }
</style>

<?php
	$merge_po_ids = isset($merge_po_ids) && is_array($merge_po_ids) ? array_values($merge_po_ids) : array();
	$merge_source_labels = isset($merge_source_labels) && is_array($merge_source_labels) ? array_values($merge_source_labels) : array();
	$is_merge_mode = count($merge_po_ids) >= 2;
?>
<div class="d-flex align-items-center gap-2 mb-2">
	<a href="<?php echo base_url('purchase-in/orders'); ?>" class="page-back-btn" title="Back" aria-label="Back">
		<i class="isax isax-arrow-left-2"></i>
	</a>
	<div>
		<h6 class="mb-0"><?php echo $is_merge_mode ? 'Merge Purchase Orders' : 'New Purchase Order'; ?></h6>
		<div class="po-shortcuts mt-1">
			<kbd>Enter</kbd> next · <kbd>↑</kbd><kbd>↓</kbd> products · <kbd>F2</kbd> browse · <kbd>Ctrl</kbd>+<kbd>S</kbd> save · <kbd>Ctrl</kbd>+<kbd>I</kbd> add · <kbd>Ctrl</kbd>+<kbd>D</kbd> delete · <kbd>Ctrl</kbd>+<kbd>H</kbd> history
		</div>
	</div>
</div>

<?php if ($is_merge_mode): ?>
	<div class="alert alert-warning py-2 px-3 mb-2">
		<strong>Merging:</strong> <?php echo htmlspecialchars(implode(', ', $merge_source_labels)); ?>.
		Choose company, warehouse and vendor below, review lines, then save.
		Source POs will be soft-deleted with a merge note.
	</div>
<?php endif; ?>

<div class="po-form" id="poForm">
	<input type="hidden" id="merge_po_ids" value="<?php echo htmlspecialchars(implode(',', $merge_po_ids)); ?>">
	<div class="card mb-2">
		<div class="card-body">
			<div class="row g-2 align-items-end">
				<div class="col-md-2">
					<label class="form-label">PO Date</label>
					<input type="date" id="po_date" class="form-control form-control-sm po-disabled-field" value="<?php echo date('Y-m-d'); ?>" disabled>
				</div>
				<div class="col-md-2">
					<label class="form-label">Suggested PO No</label>
					<input type="text" id="po_no" class="form-control form-control-sm po-disabled-field" value="<?php echo htmlspecialchars((string)$suggested['po_no']); ?>" readonly>
				</div>
				<div class="col-md-2">
					<label class="form-label">Company <span class="text-danger">*</span></label>
					<select id="company_id" class="form-select form-select-sm po-select2">
						<option value="">Choose...</option>
						<?php foreach ($companies as $c): ?>
							<option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars((string)$c['company_name']); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-3">
					<label class="form-label">Warehouse <span class="text-danger">*</span></label>
					<select id="warehouse_id" class="form-select form-select-sm po-select2">
						<option value="">Choose...</option>
						<?php foreach ($warehouses as $w): if ((int)$w['status'] !== 1) continue; ?>
							<option value="<?php echo (int)$w['id']; ?>"><?php echo htmlspecialchars((string)$w['warehouse_name']); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-3">
					<label class="form-label">Vendor <span class="text-danger">*</span></label>
					<select id="purchase_vendor_id" class="form-select form-select-sm po-select2">
						<option value="">Choose...</option>
						<?php foreach ($active_suppliers as $s): ?>
							<option value="<?php echo (int)$s['id']; ?>"><?php echo htmlspecialchars((string)$s['vendor_name']); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>
			<small class="text-muted d-block mt-1">PO No auto-generated for FY <?php echo htmlspecialchars((string)$suggested['fy_label']); ?> (Apr–Mar)</small>

			<div class="row g-2 mt-1">
				<div class="col-md-4">
					<div class="po-party-box" id="boxCompany">
						<h6>Company / Billing</h6>
						<div class="muted" data-field="body">-</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="po-party-box" id="boxWarehouse">
						<h6>Warehouse / Shipping</h6>
						<div class="muted" data-field="body">-</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="po-party-box" id="boxVendor">
						<h6>Vendor Details</h6>
						<div class="muted" data-field="body">-</div>
					</div>
				</div>
			</div>
			<div class="mt-2">
				<label class="form-label small fw-semibold mb-1">Narration (PO)</label>
				<textarea id="po_notes" class="form-control form-control-sm" rows="2" placeholder="Narration for PO invoice"></textarea>
			</div>
		</div>
	</div>

	<div class="row g-2">
		<div class="col-lg-10">
			<div class="card po-lines-card mb-2">
				<div class="card-body">
					<div class="po-lines-wrap">
						<table class="table table-sm po-lines mb-0" id="poLines">
							<thead>
								<tr>
									<th style="width:48px">#</th>
									<th>Product</th>
									<th style="width:140px" title="School this line is ordered for">School</th>
									<th style="width:70px">Qty</th>
									<th style="width:95px">Base Rate</th>
									<th style="width:80px" title="Item discount % applied before GST">Disc %</th>
									<th style="width:100px">Taxable</th>
									<th style="width:70px">GST %</th>
									<th style="width:90px">GST Amt</th>
									<th style="width:90px">Actions</th>
								</tr>
							</thead>
							<tbody></tbody>
							<tfoot>
								<tr>
									<td></td>
									<td class="text-end fw-semibold">Totals</td>
									<td></td>
									<td class="fw-semibold" id="footQty"></td>
									<td class="fw-semibold" id="footRate"></td>
									<td></td>
									<td class="fw-semibold" id="footTaxable"></td>
									<td></td>
									<td class="fw-semibold" id="footGstAmt"></td>
									<td></td>
								</tr>
							</tfoot>
						</table>
					</div>
					<div class="po-tax-bar mt-2" id="taxBar">
						<span>Items - Basic: <strong id="sumBasic">₹0.00</strong></span>
						<span>Taxable: <strong id="sumTaxable">₹0.00</strong></span>
						<span class="tax">CGST: <strong id="sumCgst">₹0.00</strong></span>
						<span class="tax">SGST: <strong id="sumSgst">₹0.00</strong></span>
						<span class="tax">IGST: <strong id="sumIgst">₹0.00</strong></span>
					</div>
				</div>
			</div>

			<div class="card mb-2">
				<div class="card-body">
					<table class="table table-sm align-middle mb-0 po-charges">
						<thead>
							<tr>
								<th>Type</th>
								<th>Description</th>
								<th style="width:80px">%</th>
								<th style="width:110px">Amount</th>
								<th style="width:100px">Effect</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>Order Discount</td>
								<td></td>
								<td><input type="number" step="0.01" min="0" class="form-control form-control-sm" id="discount_percent" value="" placeholder=""></td>
								<td><input type="number" step="0.01" min="0" class="form-control form-control-sm" id="discount_amount" value="" placeholder=""></td>
								<td id="effDiscount"></td>
							</tr>
							<tr>
								<td>Other Charges</td>
								<td><input type="text" class="form-control form-control-sm" id="other_charges_desc" placeholder="Description"></td>
								<td></td>
								<td><input type="number" step="0.01" min="0" class="form-control form-control-sm" id="other_charges_amount" value="" placeholder=""></td>
								<td id="effOther"></td>
							</tr>
							<tr>
								<td>
									<div class="form-check mb-0">
										<input class="form-check-input" type="checkbox" id="apply_round_off">
										<label class="form-check-label" for="apply_round_off">Round Off</label>
									</div>
								</td>
								<td></td>
								<td></td>
								<td id="roundOffAmt"></td>
								<td id="effRound"></td>
							</tr>
						</tbody>
						<tfoot>
							<tr>
								<td colspan="4" class="text-end fw-semibold fs-5">Grand Total</td>
								<td><span class="po-grand" id="grandTotal">₹0.00</span></td>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
		</div>

		<div class="col-lg-2">
			<div class="po-summary sticky-top" style="top:70px">
				<div class="fw-semibold mb-1 small text-uppercase text-muted">Line Preview</div>
				<div class="row-line"><span>HSN</span><span id="pvHsn">-</span></div>
				<div class="row-line"><span>School</span><span id="pvSchool">-</span></div>
				<div class="row-line"><span>GST %</span><span id="pvGst"></span></div>
				<div class="row-line"><span>Base Rate</span><span id="pvRate"></span></div>
				<div class="row-line"><span>Qty</span><span id="pvQty"></span></div>
				<div class="row-line"><span>Basic</span><span id="pvBasic"></span></div>
				<div class="row-line"><span>Disc %</span><span id="pvDiscPct"></span></div>
				<div class="row-line"><span>Discount</span><span id="pvDisc"></span></div>
				<div class="row-line"><span>Taxable</span><span id="pvTaxable"></span></div>
				<div class="row-line"><span>GST Amt</span><span id="pvGstAmt"></span></div>
				<div class="row-line total"><span>Total</span><span id="pvTotal"></span></div>
			</div>
		</div>
	</div>

	<div class="d-flex justify-content-end gap-2 mt-2 mb-3">
		<a href="<?php echo base_url('purchase-in/orders'); ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
		<button type="button" class="btn btn-primary btn-sm" id="btnSavePo"><i class="isax isax-tick-circle me-1"></i>Save Purchase Order</button>
	</div>
</div>

<!-- Smart product picker modal -->
<div class="modal fade" id="poProductModal" tabindex="-1">
	<div class="modal-dialog modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header py-2" style="background:var(--vendor-sidebar-bg,#1e293b);color:#fff;">
				<h6 class="modal-title mb-0">Find Product</h6>
				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<div class="row g-2 align-items-end mb-2">
					<div class="col-md-8">
						<label class="form-label mb-1" style="font-size:0.72rem;">Search (name / SKU / code / HSN — multi word)</label>
						<input type="text" id="poPickSearch" class="form-control form-control-sm" placeholder="e.g. a4 long 164  or  arihant chemistry" autocomplete="off">
					</div>
					<div class="col-md-4">
						<label class="form-label mb-1" style="font-size:0.72rem;">In stock only</label>
						<div class="form-check form-switch mt-1">
							<input class="form-check-input" type="checkbox" id="poPickInStock">
							<label class="form-check-label" for="poPickInStock" style="font-size:0.75rem;">Show stocked first</label>
						</div>
					</div>
				</div>
				<div class="po-pick-chips d-flex flex-wrap gap-1 mb-2" id="poPickTypes">
					<button type="button" class="btn btn-sm btn-dark" data-type="all">All</button>
					<?php if ($has_textbook_feature): ?>
						<button type="button" class="btn btn-sm btn-outline-secondary" data-type="textbook">Textbook</button>
					<?php endif; ?>
					<?php if ($has_notebook_feature): ?>
						<button type="button" class="btn btn-sm btn-outline-secondary" data-type="notebook">Notebook</button>
					<?php endif; ?>
					<?php if ($has_stationery_feature): ?>
						<button type="button" class="btn btn-sm btn-outline-secondary" data-type="stationery">Stationery</button>
					<?php endif; ?>
					<button type="button" class="btn btn-sm btn-outline-secondary" data-type="individual">Individual</button>
					<?php if ($has_uniform_feature): ?>
						<button type="button" class="btn btn-sm btn-outline-secondary" data-type="uniform">Uniform</button>
					<?php endif; ?>
					<?php if ($has_shoe_feature): ?>
						<button type="button" class="btn btn-sm btn-outline-secondary" data-type="shoe">Shoe</button>
					<?php endif; ?>
				</div>

				<div class="po-subfilters" id="poSubTextbook">
					<div class="sa-title">Textbook filters</div>
					<div class="row g-2">
						<div class="col-md-3">
							<label class="form-label">Publisher</label>
							<select id="poFltPublisher" class="form-select form-select-sm">
								<option value="">All Publishers</option>
								<?php foreach ($pf_publishers as $pub): ?>
									<option value="<?php echo (int)$pub['id']; ?>"><?php echo htmlspecialchars((string)$pub['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-3">
							<label class="form-label">Board</label>
							<select id="poFltBoard" class="form-select form-select-sm">
								<option value="">All Boards</option>
								<?php foreach ($pf_boards as $b): ?>
									<option value="<?php echo (int)$b['id']; ?>"><?php echo htmlspecialchars((string)$b['board_name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-2">
							<label class="form-label">Grade / Age</label>
							<select id="poFltGradeAgeType" class="form-select form-select-sm">
								<option value="">Select type</option>
								<option value="grade">Grade</option>
								<option value="age">Age</option>
							</select>
						</div>
						<div class="col-md-2" id="poFltGradeWrap">
							<label class="form-label">Grade</label>
							<select id="poFltGrade" class="form-select form-select-sm">
								<option value="">All Grades</option>
								<?php foreach ($pf_grades as $g): ?>
									<option value="<?php echo (int)$g['id']; ?>"><?php echo htmlspecialchars((string)$g['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-2" id="poFltAgeWrap" style="display:none;">
							<label class="form-label">Age</label>
							<select id="poFltAge" class="form-select form-select-sm">
								<option value="">All Ages</option>
								<?php foreach ($pf_ages as $a): ?>
									<option value="<?php echo (int)$a['id']; ?>"><?php echo htmlspecialchars((string)$a['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>

				<div class="po-subfilters" id="poSubNotebook">
					<div class="sa-title">Notebook filters</div>
					<div class="row g-2">
						<div class="col-md-4">
							<label class="form-label">Brand / Publisher</label>
							<select id="poFltNotebookBrand" class="form-select form-select-sm">
								<option value="">All Brands</option>
								<?php foreach ($pf_publishers as $pub): ?>
									<option value="<?php echo (int)$pub['id']; ?>"><?php echo htmlspecialchars((string)$pub['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>

				<div class="po-subfilters" id="poSubUniform">
					<div class="sa-title">Uniform filters</div>
					<div class="row g-2">
						<div class="col-md-4">
							<label class="form-label">School</label>
							<select id="poFltUniformSchool" class="form-select form-select-sm">
								<option value="">All Schools</option>
								<?php foreach ($pf_schools as $sch): ?>
									<option value="<?php echo (int)$sch['id']; ?>"><?php echo htmlspecialchars((string)$sch['school_name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-4">
							<label class="form-label">Uniform Type</label>
							<select id="poFltUniformType" class="form-select form-select-sm">
								<option value="">All Types</option>
								<?php foreach ($pf_uniform_types as $ut): ?>
									<option value="<?php echo (int)$ut['id']; ?>"><?php echo htmlspecialchars((string)$ut['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>

				<div class="po-subfilters" id="poSubShoe">
					<div class="sa-title">Shoe filters</div>
					<div class="row g-2">
						<div class="col-md-4">
							<label class="form-label">School</label>
							<select id="poFltShoeSchool" class="form-select form-select-sm">
								<option value="">All Schools</option>
								<?php foreach ($pf_schools as $sch): ?>
									<option value="<?php echo (int)$sch['id']; ?>"><?php echo htmlspecialchars((string)$sch['school_name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-4">
							<label class="form-label">Shoe Type</label>
							<select id="poFltShoeType" class="form-select form-select-sm">
								<option value="">All Types</option>
								<?php foreach ($pf_shoe_types as $ut): ?>
									<option value="<?php echo (int)$ut['id']; ?>"><?php echo htmlspecialchars((string)$ut['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>

				<div class="po-subfilters" id="poSubStationery">
					<div class="sa-title">Stationery filters</div>
					<div class="row g-2">
						<div class="col-md-4">
							<label class="form-label">Category</label>
							<select id="poFltCategory" class="form-select form-select-sm">
								<option value="">All Categories</option>
								<?php foreach ($pf_st_cats as $cat): ?>
									<option value="<?php echo (int)$cat['id']; ?>"><?php echo htmlspecialchars((string)$cat['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-4">
							<label class="form-label">Brand</label>
							<select id="poFltBrand" class="form-select form-select-sm">
								<option value="">All Brands</option>
								<?php foreach ($pf_st_brands as $br): ?>
									<option value="<?php echo (int)$br['id']; ?>"><?php echo htmlspecialchars((string)$br['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-4">
							<label class="form-label">Colour</label>
							<select id="poFltColour" class="form-select form-select-sm">
								<option value="">All Colours</option>
								<?php foreach ($pf_st_colours as $cl): ?>
									<option value="<?php echo (int)$cl['id']; ?>"><?php echo htmlspecialchars((string)$cl['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>

				<div class="d-flex justify-content-between align-items-center mb-1">
					<small class="text-muted" id="poPickCount">Type to search · check multiple · Add Selected</small>
					<small class="text-muted">Space toggle · Enter add selected</small>
				</div>
				<div class="table-responsive border rounded" style="max-height:420px;">
					<table class="table table-sm table-hover mb-0">
						<thead class="table-light sticky-top">
							<tr>
								<th style="width:36px" class="text-center">
									<input type="checkbox" class="form-check-input m-0" id="poPickSelectAll" title="Select all">
								</th>
								<th style="width:36px">#</th>
								<th>Product</th>
								<th style="width:95px">Type</th>
								<th style="width:110px">SKU / Code</th>
								<th style="width:70px" class="text-end">Stock</th>
								<th style="width:80px" class="text-end">CP</th>
								<th style="width:70px"></th>
							</tr>
						</thead>
						<tbody id="poPickBody">
							<tr><td colspan="8" class="text-center text-muted py-4">Start typing to find products</td></tr>
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer py-2">
				<small class="text-muted me-auto" id="poPickSelectedCount">0 selected</small>
				<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary btn-sm" id="poPickAddSelected" disabled>
					<i class="isax isax-add me-1"></i>Add Selected
				</button>
			</div>
		</div>
	</div>
</div>

<!-- Product history modal -->
<div class="modal fade" id="poHistoryModal" tabindex="-1">
	<div class="modal-dialog modal-lg modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header" style="background:#f97316;color:#fff;">
				<h6 class="modal-title mb-0" id="poHistoryTitle">Product</h6>
				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<div class="row g-2 mb-3">
					<div class="col-md-4"><div class="border rounded p-2 bg-white"><div class="small text-muted">Last Purchase</div><div class="fw-bold text-primary" id="histLastPurchase">₹0.00</div></div></div>
					<div class="col-md-4"><div class="border rounded p-2 bg-white"><div class="small text-muted">Current Stock</div><div class="fw-bold text-success" id="histStock">0</div></div></div>
				</div>
				<div class="table-responsive">
					<table class="table table-sm">
						<thead><tr><th>#</th><th>Date</th><th>Vendor</th><th>PO No</th><th>Qty</th><th>Rate</th><th></th></tr></thead>
						<tbody id="histBody"></tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer"><small class="text-muted me-auto">Press Esc to close</small></div>
		</div>
	</div>
</div>

<script>
(function(){
	var urls = {
		party: <?php echo json_encode(base_url('purchase-in/party-details')); ?>,
		warehouses: <?php echo json_encode(base_url('purchase-in/warehouses-by-company')); ?>,
		search: <?php echo json_encode(base_url('purchase-in/product-search')); ?>,
		history: <?php echo json_encode(base_url('purchase-in/product-history')); ?>,
		save: <?php echo json_encode(base_url('purchase-in/orders/save')); ?>
	};
	var companyStateId = 0, vendorStateId = 0, activeRow = null, openDd = null, openInput = null, ddIndex = -1;
	var pickType = 'all', pickIndex = -1, pickRows = [], pickTimer = null, pickForRow = null, ddType = 'all', searchSeq = 0;

	function currentProdFilters(){
		var schoolId = '';
		var uniformTypeId = '';
		if (pickType === 'uniform') {
			schoolId = (document.getElementById('poFltUniformSchool') || {}).value || '';
			uniformTypeId = (document.getElementById('poFltUniformType') || {}).value || '';
		} else if (pickType === 'shoe') {
			schoolId = (document.getElementById('poFltShoeSchool') || {}).value || '';
			uniformTypeId = (document.getElementById('poFltShoeType') || {}).value || '';
		}
		return {
			publisher_id: (document.getElementById('poFltPublisher') || {}).value || '',
			board_id: (document.getElementById('poFltBoard') || {}).value || '',
			grade_age_type: (document.getElementById('poFltGradeAgeType') || {}).value || '',
			grade_id: (document.getElementById('poFltGrade') || {}).value || '',
			age_id: (document.getElementById('poFltAge') || {}).value || '',
			category_id: (document.getElementById('poFltCategory') || {}).value || '',
			brand_id: (document.getElementById('poFltBrand') || {}).value || '',
			colour_id: (document.getElementById('poFltColour') || {}).value || '',
			notebook_brand_id: (document.getElementById('poFltNotebookBrand') || {}).value || '',
			school_id: schoolId,
			uniform_type_id: uniformTypeId
		};
	}
	function syncSubFilterPanels(type){
		var tb = document.getElementById('poSubTextbook');
		var nb = document.getElementById('poSubNotebook');
		var st = document.getElementById('poSubStationery');
		var uni = document.getElementById('poSubUniform');
		var shoe = document.getElementById('poSubShoe');
		if (tb) tb.classList.toggle('show', type === 'textbook');
		if (nb) nb.classList.toggle('show', type === 'notebook');
		if (st) st.classList.toggle('show', type === 'stationery');
		if (uni) uni.classList.toggle('show', type === 'uniform');
		if (shoe) shoe.classList.toggle('show', type === 'shoe');
		syncGradeAgeWrap();
	}
	function syncGradeAgeWrap(){
		var t = (document.getElementById('poFltGradeAgeType') || {}).value || '';
		var gw = document.getElementById('poFltGradeWrap');
		var aw = document.getElementById('poFltAgeWrap');
		if (gw) gw.style.display = (t === 'age') ? 'none' : '';
		if (aw) aw.style.display = (t === 'age') ? '' : 'none';
		if (t !== 'grade' && document.getElementById('poFltGrade')) document.getElementById('poFltGrade').value = '';
		if (t !== 'age' && document.getElementById('poFltAge')) document.getElementById('poFltAge').value = '';
	}
	function clearTypeSubFilters(type){
		if (type !== 'textbook') {
			['poFltPublisher','poFltBoard','poFltGradeAgeType','poFltGrade','poFltAge'].forEach(function(id){
				var el = document.getElementById(id); if (el) el.value = '';
			});
		}
		if (type !== 'notebook') {
			var nb = document.getElementById('poFltNotebookBrand'); if (nb) nb.value = '';
		}
		if (type !== 'stationery') {
			['poFltCategory','poFltBrand','poFltColour'].forEach(function(id){
				var el = document.getElementById(id); if (el) el.value = '';
			});
		}
		if (type !== 'uniform') {
			['poFltUniformSchool','poFltUniformType'].forEach(function(id){
				var el = document.getElementById(id); if (el) el.value = '';
			});
		}
		if (type !== 'shoe') {
			['poFltShoeSchool','poFltShoeType'].forEach(function(id){
				var el = document.getElementById(id); if (el) el.value = '';
			});
		}
		syncGradeAgeWrap();
	}

	function money(n){ return '₹' + (Number(n)||0).toFixed(2); }
	function num(n){ return (Number(n)||0).toFixed(2); }
	function blankIfZero(n){
		var v = Number(n)||0;
		return v ? num(v) : '';
	}
	function blankMoneyIfZero(n){
		var v = Number(n)||0;
		return v ? money(v) : '';
	}
	function fieldNum(el){
		if (!el) return 0;
		var raw = (el.value === undefined || el.value === null) ? '' : String(el.value).trim();
		if (raw === '') return 0;
		return Number(raw)||0;
	}
	function focusField(el){ if (!el) return; el.focus(); if (el.select) try { el.select(); } catch(e){} }
	function ddItems(){ return openDd ? openDd.querySelectorAll('.item[data-selectable="1"]') : []; }
	function highlightDd(idx){
		var items = ddItems();
		Array.prototype.forEach.call(items, function(it){ it.classList.remove('active'); });
		if (!items.length) { ddIndex = -1; return; }
		if (idx < 0) idx = items.length - 1;
		if (idx >= items.length) idx = 0;
		ddIndex = idx;
		items[ddIndex].classList.add('active');
		if (items[ddIndex].scrollIntoView) items[ddIndex].scrollIntoView({ block: 'nearest' });
	}
	function pickDdItem(){
		var items = ddItems();
		if (!items.length || ddIndex < 0 || !items[ddIndex]) return false;
		items[ddIndex].click();
		return true;
	}
	function deleteActiveRow(){
		if (!activeRow) return;
		var btn = activeRow.querySelector('.btn-del');
		if (btn) btn.click();
	}
	function savePo(){
		var btn = document.getElementById('btnSavePo');
		if (btn && !btn.disabled) btn.click();
	}

	function renderParty(boxId, data){
		var el = document.querySelector('#'+boxId+' [data-field="body"]');
		if (!el) return;
		if (!data) { el.innerHTML = '-'; return; }
		var html = '<div class="fw-semibold text-dark mb-1">'+esc(data.name||'-')+'</div>';
		html += '<div>GST: '+esc(data.gst||'-')+'</div>';
		if (data.fssai) html += '<div>FSSAI: '+esc(data.fssai)+'</div>';
		if (data.contact) html += '<div>Contact: '+esc(data.contact)+'</div>';
		if (data.phone) html += '<div>Phone: '+esc(data.phone)+'</div>';
		html += '<div class="mt-1">'+esc(data.address||'-')+'</div>';
		el.innerHTML = html;
	}
	function esc(s){ var d=document.createElement('div'); d.textContent=s==null?'':String(s); return d.innerHTML; }
	var poSchools = <?php
		$__po_schools = array();
		if (!empty($schools) && is_array($schools)) {
			foreach ($schools as $__sch) {
				$__po_schools[] = array(
					'id' => (int)$__sch['id'],
					'name' => isset($__sch['school_name']) ? (string)$__sch['school_name'] : ''
				);
			}
		}
		echo json_encode($__po_schools, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	?>;
	function schoolSelectHtml(selectedId){
		var sel = String(selectedId || '');
		var html = '<select class="form-select form-select-sm line-school" title="School for this line">';
		html += '<option value="">—</option>';
		poSchools.forEach(function(s){
			html += '<option value="'+esc(String(s.id))+'"'+(sel === String(s.id) ? ' selected' : '')+'>'+esc(s.name)+'</option>';
		});
		html += '</select>';
		return html;
	}
	function lineSchoolMeta(tr){
		var sel = tr ? tr.querySelector('.line-school') : null;
		if (!sel) return { school_id: '', school_name: '' };
		var id = sel.value || '';
		var name = '';
		if (id && sel.selectedIndex >= 0 && sel.options[sel.selectedIndex]) {
			name = sel.options[sel.selectedIndex].textContent || '';
		}
		return { school_id: id, school_name: name };
	}
	function setLineSchool(tr, schoolId, schoolName){
		if (!tr) return;
		var sel = tr.querySelector('.line-school');
		if (!sel) return;
		var id = schoolId ? String(schoolId) : '';
		if (id && !Array.prototype.some.call(sel.options, function(o){ return o.value === id; }) && schoolName) {
			var opt = document.createElement('option');
			opt.value = id;
			opt.textContent = schoolName;
			sel.appendChild(opt);
		}
		sel.value = id;
	}
	/** Same product may appear on multiple lines only when school differs. */
	function findSameProductSchoolLine(productId, schoolId, excludeTr){
		if (!productId) return null;
		var sid = String(schoolId || '');
		var found = null;
		Array.prototype.forEach.call(document.querySelectorAll('#poLines tbody tr'), function(tr){
			if (found || tr === excludeTr) return;
			var pid = tr.querySelector('.prod-id').value;
			if (!pid || String(pid) !== String(productId)) return;
			var other = lineSchoolMeta(tr).school_id || '';
			if (String(other) === sid) found = tr;
		});
		return found;
	}
	function isSystemProduct(p){
		if (!p) return false;
		if (p.is_system === 1 || p.is_system === true || p.is_system === '1') return true;
		if (p.show_on_website === 0 || p.show_on_website === '0') return true;
		return false;
	}

	function loadParty(type, id, boxId, stateCb){
		if (!id) { renderParty(boxId, null); if (stateCb) stateCb(0); return; }
		fetch(urls.party+'?type='+encodeURIComponent(type)+'&id='+id)
			.then(function(r){ return r.json(); })
			.then(function(res){
				if (res.status === 'success') {
					renderParty(boxId, res.data);
					if (stateCb) stateCb(res.data.state_id||0);
					recalc();
				}
			});
	}

	function select2Ready(){
		return (typeof window.jQuery !== 'undefined' && window.jQuery.fn && window.jQuery.fn.select2);
	}
	function optionCount(sel){
		var n = 0;
		Array.prototype.forEach.call(sel.options, function(o){ if (o.value) n++; });
		return n;
	}
	function autoSelectIfOne(sel){
		if (!sel.value && optionCount(sel) === 1) {
			for (var i = 0; i < sel.options.length; i++) {
				if (sel.options[i].value) {
					sel.value = sel.options[i].value;
					break;
				}
			}
			return !!sel.value;
		}
		return false;
	}
	function refreshSelect2($el){
		if (!select2Ready()) return;
		var $ = window.jQuery;
		if ($el.hasClass('select2-hidden-accessible')) {
			$el.trigger('change.select2');
		}
	}
	function initPoSelect2(){
		if (!select2Ready()) return;
		var $ = window.jQuery;
		$('.po-select2').each(function(){
			var $el = $(this);
			if ($el.hasClass('select2-hidden-accessible')) {
				$el.select2('destroy');
			}
			$el.select2({
				width: '100%',
				placeholder: $el.find('option[value=""]').text() || 'Choose...',
				allowClear: true
			});
		});
		$('#company_id').off('change.poSel').on('change.poSel', function(){
			loadParty('company', this.value, 'boxCompany', function(sid){ companyStateId = sid; });
			filterWarehouses(this.value);
		});
		$('#warehouse_id').off('change.poSel').on('change.poSel', function(){
			loadParty('warehouse', this.value, 'boxWarehouse');
		});
		$('#purchase_vendor_id').off('change.poSel').on('change.poSel', function(){
			loadParty('vendor', this.value, 'boxVendor', function(sid){ vendorStateId = sid; });
		});
	}
	function applyDefaultSelections(){
		var company = document.getElementById('company_id');
		var vendor = document.getElementById('purchase_vendor_id');
		var warehouse = document.getElementById('warehouse_id');
		var companyChanged = autoSelectIfOne(company);
		var vendorChanged = autoSelectIfOne(vendor);
		if (select2Ready()) {
			var $ = window.jQuery;
			if (companyChanged) $('#company_id').trigger('change');
			else if (company.value) {
				loadParty('company', company.value, 'boxCompany', function(sid){ companyStateId = sid; });
				filterWarehouses(company.value);
			}
			if (vendorChanged) $('#purchase_vendor_id').trigger('change');
			else if (vendor.value) loadParty('vendor', vendor.value, 'boxVendor', function(sid){ vendorStateId = sid; });
			if (!companyChanged && autoSelectIfOne(warehouse)) {
				$('#warehouse_id').trigger('change');
			} else if (warehouse.value) {
				loadParty('warehouse', warehouse.value, 'boxWarehouse');
			}
			refreshSelect2($('#company_id'));
			refreshSelect2($('#purchase_vendor_id'));
			refreshSelect2($('#warehouse_id'));
		} else {
			if (companyChanged || company.value) {
				loadParty('company', company.value, 'boxCompany', function(sid){ companyStateId = sid; });
				filterWarehouses(company.value);
			}
			if (vendorChanged || vendor.value) {
				loadParty('vendor', vendor.value, 'boxVendor', function(sid){ vendorStateId = sid; });
			}
			if (autoSelectIfOne(warehouse) || warehouse.value) {
				loadParty('warehouse', warehouse.value, 'boxWarehouse');
			}
		}
	}

	function filterWarehouses(companyId){
		var sel = document.getElementById('warehouse_id');
		var current = sel.value;
		fetch(urls.warehouses+'?company_id='+companyId)
			.then(function(r){ return r.json(); })
			.then(function(res){
				sel.innerHTML = '<option value="">Choose...</option>';
				(res.warehouses||[]).forEach(function(w){
					var o = document.createElement('option');
					o.value = w.id; o.textContent = w.warehouse_name;
					sel.appendChild(o);
				});
				if (current && Array.prototype.some.call(sel.options, function(o){ return o.value === String(current); })) {
					sel.value = current;
				} else {
					sel.value = '';
					autoSelectIfOne(sel);
				}
				if (select2Ready()) {
					var $ = window.jQuery;
					var $wh = $('#warehouse_id');
					if ($wh.hasClass('select2-hidden-accessible')) {
						$wh.select2('destroy');
					}
					$wh.select2({
						width: '100%',
						placeholder: 'Choose...',
						allowClear: true
					});
					$wh.off('change.poSel').on('change.poSel', function(){
						loadParty('warehouse', this.value, 'boxWarehouse');
					});
					$wh.trigger('change');
				} else {
					loadParty('warehouse', sel.value, 'boxWarehouse');
				}
			});
	}

	document.getElementById('company_id').addEventListener('change', function(){
		if (select2Ready()) return;
		loadParty('company', this.value, 'boxCompany', function(sid){ companyStateId = sid; });
		filterWarehouses(this.value);
	});
	document.getElementById('warehouse_id').addEventListener('change', function(){
		if (select2Ready()) return;
		loadParty('warehouse', this.value, 'boxWarehouse');
	});
	document.getElementById('purchase_vendor_id').addEventListener('change', function(){
		if (select2Ready()) return;
		loadParty('vendor', this.value, 'boxVendor', function(sid){ vendorStateId = sid; });
	});
	['discount_percent','discount_amount','other_charges_amount','apply_round_off'].forEach(function(id){
		document.getElementById(id).addEventListener('input', recalc);
		document.getElementById(id).addEventListener('change', recalc);
	});

	function addRow(prefill){
		var tbody = document.querySelector('#poLines tbody');
		var tr = document.createElement('tr');
		tr.className = 'po-line';
		tr.innerHTML =
			'<td><div class="po-line-meta"><span class="line-no">1</span><button type="button" class="btn-hist" title="Purchase history"><i class="isax isax-eye"></i></button></div></td>'+
			'<td class="po-prod-cell" style="min-width:220px">'+
				'<div class="po-prod-wrap">'+
					'<input type="text" class="form-control form-control-sm prod-search" placeholder="Type few words… F2 browse" autocomplete="off">'+
					'<button type="button" class="btn-browse-prod" title="Browse products (F2)" tabindex="-1"><i class="isax isax-search-normal-1"></i></button>'+
					'<button type="button" class="btn-clear-prod" title="Clear product" tabindex="-1"><i class="isax isax-close-circle"></i></button>'+
				'</div>'+
				'<input type="hidden" class="prod-id"><input type="hidden" class="prod-type"><input type="hidden" class="prod-hsn"><input type="hidden" class="prod-gst" value=""><input type="hidden" class="prod-name"><input type="hidden" class="prod-stock" value=""><input type="hidden" class="prod-disc" value=""><input type="hidden" class="line-gst-amount" value="">'+
			'</td>'+
			'<td class="po-school-cell">'+schoolSelectHtml(prefill && (prefill.school_id || prefill.schoolId) ? (prefill.school_id || prefill.schoolId) : '')+'</td>'+
			'<td><input type="number" min="0" step="0.001" class="form-control form-control-sm qty" value="1"></td>'+
			'<td><input type="number" min="0" step="0.01" class="form-control form-control-sm rate" value="" placeholder=""></td>'+
			'<td><input type="number" min="0" max="100" step="0.01" class="form-control form-control-sm disc-pct" value="" placeholder="0" title="Discount % before GST"></td>'+
			'<td><span class="taxable-lbl"></span></td>'+
			'<td><input type="text" class="form-control form-control-sm gst-pct-lbl po-disabled-field" value="" placeholder="" disabled readonly tabindex="-1"></td>'+
			'<td><input type="text" class="form-control form-control-sm gst-amt-lbl po-disabled-field" value="" placeholder="" disabled readonly tabindex="-1"></td>'+
			'<td><div class="po-actions">'+
				'<button type="button" class="btn btn-success btn-sm btn-add" title="Add row"><i class="isax isax-add"></i></button>'+
				'<button type="button" class="btn btn-danger btn-sm btn-del" title="Remove row"><i class="isax isax-trash"></i></button>'+
			'</div></td>';
		tbody.appendChild(tr);
		var dd = document.createElement('div');
		dd.className = 'po-product-dd';
		document.body.appendChild(dd);
		tr._productDd = dd;
		bindRow(tr);
		if (prefill) applyProduct(tr, prefill);
		if (prefill) {
			setLineSchool(tr, prefill.school_id || prefill.schoolId || '', prefill.school_name || prefill.schoolName || '');
			var discPctEl = tr.querySelector('.disc-pct');
			if (discPctEl && prefill.discount_percent !== undefined && prefill.discount_percent !== null && prefill.discount_percent !== '') {
				discPctEl.value = prefill.discount_percent;
			} else if (discPctEl && Number(prefill.discount) > 0 && Number(prefill.qty) > 0 && Number(prefill.rate) > 0) {
				var basicPref = Number(prefill.qty) * Number(prefill.rate);
				if (basicPref > 0) discPctEl.value = ((Number(prefill.discount) / basicPref) * 100).toFixed(2);
			}
			syncLineDiscount(tr);
		}
		renumber();
		setActive(tr);
		recalc();
		if (prefill && tr.querySelector('.prod-id').value) {
			hideProductDd();
			focusField(tr.querySelector('.qty'));
		} else {
			var searchInput = tr.querySelector('.prod-search');
			focusField(searchInput);
			setTimeout(function () {
				if (document.activeElement !== searchInput) return;
				if ((tr.querySelector('.prod-id').value || '') !== '') return;
				searchProducts(tr, searchInput.value, ddType);
			}, 0);
		}
		return tr;
	}

	function hideProductDd(){
		searchSeq++;
		if (openDd) {
			openDd.style.display = 'none';
			openDd = null;
			openInput = null;
			ddIndex = -1;
		}
	}

	function placeProductDd(input, dd){
		var rect = input.getBoundingClientRect();
		var width = Math.min(Math.max(rect.width, 560), window.innerWidth - 16);
		var left = rect.left;
		if (left + width > window.innerWidth - 8) {
			left = Math.max(8, window.innerWidth - width - 8);
		}
		var top = rect.bottom + 4;
		var maxH = Math.min(420, Math.max(220, window.innerHeight - top - 12));
		dd.style.left = left + 'px';
		dd.style.top = top + 'px';
		dd.style.width = width + 'px';
		dd.style.maxHeight = maxH + 'px';
		dd.style.display = 'block';
		openDd = dd;
		openInput = input;
	}

	function bindRow(tr){
		tr.querySelector('.btn-add').addEventListener('click', function(){ addRow(); });
		tr.querySelector('.btn-del').addEventListener('click', function(){
			var rows = document.querySelectorAll('#poLines tbody tr');
			if (rows.length <= 1) {
				clearProduct(tr);
				focusField(tr.querySelector('.prod-search'));
				return;
			}
			if (tr._productDd && tr._productDd.parentNode) {
				tr._productDd.parentNode.removeChild(tr._productDd);
			}
			if (openDd === tr._productDd) hideProductDd();
			var prev = tr.previousElementSibling;
			var next = tr.nextElementSibling;
			tr.remove();
			renumber();
			recalc();
			var focusTr = next || prev || document.querySelector('#poLines tbody tr');
			if (focusTr) {
				setActive(focusTr);
				focusField(focusTr.querySelector('.prod-search'));
			}
		});
		tr.querySelector('.btn-hist').addEventListener('click', function(){ openHistory(tr); });
		['qty','rate','disc-pct'].forEach(function(cls){
			var el = tr.querySelector('.'+cls);
			if (!el) return;
			el.addEventListener('input', function(){
				if (cls === 'qty' || cls === 'rate' || cls === 'disc-pct') syncLineDiscount(tr);
				setActive(tr);
				recalc();
			});
			el.addEventListener('focus', function(){ setActive(tr); hideProductDd(); });
		});
		var schoolSel = tr.querySelector('.line-school');
		if (schoolSel) {
			schoolSel.addEventListener('change', function(){
				var prev = schoolSel.getAttribute('data-prev') || '';
				var pid = tr.querySelector('.prod-id').value;
				if (pid && findSameProductSchoolLine(pid, schoolSel.value || '', tr)) {
					alert('This product is already on another line for the same school. Pick a different school, or keep it on one line.');
					schoolSel.value = prev;
					setActive(tr);
					updatePreview(tr);
					return;
				}
				schoolSel.setAttribute('data-prev', schoolSel.value || '');
				setActive(tr);
				updatePreview(tr);
			});
			schoolSel.addEventListener('focus', function(){
				schoolSel.setAttribute('data-prev', schoolSel.value || '');
				setActive(tr);
				hideProductDd();
			});
		}
		tr.addEventListener('click', function(){ setActive(tr); });

		var input = tr.querySelector('.prod-search');
		var qty = tr.querySelector('.qty');
		var rate = tr.querySelector('.rate');
		var clearBtn = tr.querySelector('.btn-clear-prod');
		var browseBtn = tr.querySelector('.btn-browse-prod');
		var timer = null;
		function syncClearBtn(){
			var wrap = tr.querySelector('.po-prod-wrap');
			if (!wrap) return;
			if ((input.value || '').trim() !== '' || tr.querySelector('.prod-id').value) wrap.classList.add('has-value');
			else wrap.classList.remove('has-value');
		}
		tr._syncClearBtn = syncClearBtn;
		if (clearBtn) {
			clearBtn.addEventListener('click', function(e){
				e.preventDefault();
				e.stopPropagation();
				clearProduct(tr);
				focusField(input);
			});
		}
		if (browseBtn) {
			browseBtn.addEventListener('click', function(e){
				e.preventDefault();
				e.stopPropagation();
				openProductPicker(tr, input.value);
			});
		}
		input.addEventListener('focus', function(){
			setActive(tr);
			if ((input.value || '').trim().length >= 1) searchProducts(tr, input.value, ddType);
		});
		input.addEventListener('input', function(){
			if (!input.value.trim()) {
				tr.querySelector('.prod-id').value = '';
				tr.querySelector('.prod-name').value = '';
			}
			syncClearBtn();
			clearTimeout(timer);
			timer = setTimeout(function(){ searchProducts(tr, input.value, ddType); }, 160);
		});
		syncClearBtn();
		input.addEventListener('keydown', function(e){
			if (e.key === 'F2') {
				e.preventDefault();
				openProductPicker(tr, input.value);
				return;
			}
			if (e.key === 'ArrowDown') {
				e.preventDefault();
				if (!openDd || openDd.style.display === 'none') searchProducts(tr, input.value, ddType);
				else highlightDd(ddIndex < 0 ? 0 : ddIndex + 1);
			} else if (e.key === 'ArrowUp') {
				e.preventDefault();
				if (openDd && openDd.style.display !== 'none') highlightDd(ddIndex < 0 ? 0 : ddIndex - 1);
			} else if (e.key === 'Enter') {
				e.preventDefault();
				if (openDd && openDd.style.display !== 'none' && ddItems().length) {
					if (ddIndex < 0) highlightDd(0);
					pickDdItem();
				} else if (tr.querySelector('.prod-id').value) {
					focusField(qty);
				} else if ((input.value || '').trim().length >= 1) {
					openProductPicker(tr, input.value);
				} else {
					searchProducts(tr, input.value, ddType);
				}
			} else if (e.key === 'Escape') {
				hideProductDd();
			} else if (e.key === 'Tab' && !e.shiftKey) {
				hideProductDd();
			}
		});
		qty.addEventListener('keydown', function(e){
			if (e.key === 'Enter') {
				e.preventDefault();
				focusField(rate);
			}
		});
		rate.addEventListener('keydown', function(e){
			if (e.key === 'Enter') {
				e.preventDefault();
				recalc();
				var next = tr.nextElementSibling;
				if (next) {
					setActive(next);
					focusField(next.querySelector('.prod-search'));
				} else {
					addRow();
				}
			}
		});
	}

	document.addEventListener('click', function(e){
		if (!openDd) return;
		if (openInput && (openInput === e.target || (openInput.closest && openInput.closest('.po-prod-wrap') && openInput.closest('.po-prod-wrap').contains(e.target)))) return;
		if (openDd.contains(e.target)) return;
		hideProductDd();
	});
	window.addEventListener('scroll', function(){
		if (openDd && openInput) placeProductDd(openInput, openDd);
	}, true);
	window.addEventListener('resize', function(){
		if (openDd && openInput) placeProductDd(openInput, openDd);
	});

	function fetchProducts(q, type, limit){
		var f = currentProdFilters();
		var url = urls.search
			+ '?q=' + encodeURIComponent(q || '')
			+ '&type=' + encodeURIComponent(type || 'all')
			+ '&limit=' + (limit || 60)
			+ '&publisher_id=' + encodeURIComponent(f.publisher_id)
			+ '&board_id=' + encodeURIComponent(f.board_id)
			+ '&grade_age_type=' + encodeURIComponent(f.grade_age_type)
			+ '&grade_id=' + encodeURIComponent(f.grade_id)
			+ '&age_id=' + encodeURIComponent(f.age_id)
			+ '&category_id=' + encodeURIComponent(f.category_id)
			+ '&brand_id=' + encodeURIComponent(f.brand_id)
			+ '&colour_id=' + encodeURIComponent(f.colour_id)
			+ '&notebook_brand_id=' + encodeURIComponent(f.notebook_brand_id)
			+ '&school_id=' + encodeURIComponent(f.school_id || '')
			+ '&uniform_type_id=' + encodeURIComponent(f.uniform_type_id || '');
		return fetch(url).then(function(r){ return r.json(); });
	}

	function renderDdHead(dd, tr, q){
		var head = document.createElement('div');
		head.className = 'dd-head';
		var ddTypes = ['all'];
		<?php if ($has_textbook_feature): ?>ddTypes.push('textbook');<?php endif; ?>
		<?php if ($has_notebook_feature): ?>ddTypes.push('notebook');<?php endif; ?>
		<?php if ($has_stationery_feature): ?>ddTypes.push('stationery');<?php endif; ?>
		ddTypes.push('individual');
		<?php if ($has_uniform_feature): ?>ddTypes.push('uniform');<?php endif; ?>
		<?php if ($has_shoe_feature): ?>ddTypes.push('shoe');<?php endif; ?>
		ddTypes.forEach(function(t){
			var chip = document.createElement('button');
			chip.type = 'button';
			chip.className = 'dd-chip' + (ddType === t ? ' active' : '');
			chip.textContent = t === 'all' ? 'All' : (t.charAt(0).toUpperCase() + t.slice(1));
			chip.addEventListener('mousedown', function(ev){ ev.preventDefault(); });
			chip.addEventListener('click', function(){
				ddType = t;
				pickType = t;
				clearTypeSubFilters(t);
				searchProducts(tr, q, ddType);
			});
			head.appendChild(chip);
		});
		var hint = document.createElement('span');
		hint.className = 'dd-hint';
		hint.textContent = 'F2 full search';
		head.appendChild(hint);
		dd.appendChild(head);
	}

	function searchProducts(tr, q, type){
		var dd = tr._productDd;
		var input = tr.querySelector('.prod-search');
		var mySeq = ++searchSeq;
		type = type || ddType || 'all';
		dd.innerHTML = '<div class="item text-muted">Searching…</div>';
		placeProductDd(input, dd);
		fetchProducts(q, type, 50)
			.then(function(res){
				if (mySeq !== searchSeq) return;
				var items = res.products || [];
				dd.innerHTML = '';
				renderDdHead(dd, tr, q);
				if (!items.length) {
					var empty = document.createElement('div');
					empty.className = 'item text-muted';
					empty.textContent = (q ? 'No match for “'+q+'”' : 'Type a few letters, or press F2 to browse');
					dd.appendChild(empty);
					placeProductDd(input, dd);
					ddIndex = -1;
					return;
				}
				items.forEach(function(p){
					var el = document.createElement('div');
					el.className = 'item';
					el.setAttribute('data-selectable', '1');
					var stock = Number(p.stock)||0;
					var cat = String(p.category || '');
					var isbnVal = String(p.isbn || '');
					if (!isbnVal && cat.toLowerCase() === 'textbook' && p.sku) {
						isbnVal = String(p.sku);
					}
					var metaParts = [];
					if (cat) metaParts.push(esc(cat));
					if (isSystemProduct(p)) metaParts.push('System');
					if (isbnVal) metaParts.push('ISBN ' + esc(isbnVal));
					else if (p.sku) metaParts.push(esc(p.sku));
					if (p.product_code && p.product_code !== isbnVal && p.product_code !== p.sku) {
						metaParts.push(esc(p.product_code));
					}
					if (p.hsn) metaParts.push('HSN ' + esc(p.hsn));
					if (p.cost_price) metaParts.push('CP ₹' + num(p.cost_price));
					el.innerHTML =
						'<div><div class="name">'+esc(p.product_name)+(isSystemProduct(p)?' <span class="po-sys-badge">System</span>':'')+'</div>'+
						'<div class="meta">'+metaParts.join(' · ')+'</div></div>'+
						'<div class="stock '+(stock>0?'in':'out')+'">'+(stock>0?('Instock '+stock):'Out of stock')+'</div>';
					el.addEventListener('mousedown', function(ev){ ev.preventDefault(); });
					el.addEventListener('click', function(){
						if (!applyProduct(tr, p, false)) return;
						hideProductDd();
						recalc();
						focusField(tr.querySelector('.qty'));
					});
					dd.appendChild(el);
				});
				placeProductDd(input, dd);
				ddIndex = -1;
				highlightDd(0);
			})
			.catch(function(){
				if (mySeq !== searchSeq) return;
				dd.innerHTML = '<div class="item text-danger">Search failed</div>';
				placeProductDd(input, dd);
			});
	}

	function openProductPicker(tr, q){
		pickForRow = tr;
		setActive(tr);
		hideProductDd();
		var modalEl = document.getElementById('poProductModal');
		var searchEl = document.getElementById('poPickSearch');
		searchEl.value = q || '';
		pickType = ddType || 'all';
		Array.prototype.forEach.call(document.querySelectorAll('#poPickTypes [data-type]'), function(btn){
			var on = btn.getAttribute('data-type') === pickType;
			btn.classList.toggle('btn-dark', on);
			btn.classList.toggle('btn-outline-secondary', !on);
		});
		syncSubFilterPanels(pickType);
		var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
		modal.show();
		setTimeout(function(){
			focusField(searchEl);
			runProductPickerSearch();
		}, 180);
	}

	function highlightPick(idx){
		var rows = document.querySelectorAll('#poPickBody .po-pick-row');
		Array.prototype.forEach.call(rows, function(r){ r.classList.remove('active'); });
		if (!rows.length) { pickIndex = -1; return; }
		if (idx < 0) idx = rows.length - 1;
		if (idx >= rows.length) idx = 0;
		pickIndex = idx;
		rows[pickIndex].classList.add('active');
		rows[pickIndex].scrollIntoView({ block: 'nearest' });
	}

	function updatePickSelectedUi(){
		var boxes = document.querySelectorAll('#poPickBody .po-pick-check:checked');
		var n = boxes.length;
		var countEl = document.getElementById('poPickSelectedCount');
		var btn = document.getElementById('poPickAddSelected');
		if (countEl) countEl.textContent = n + ' selected';
		if (btn) {
			btn.disabled = n === 0;
			btn.innerHTML = '<i class="isax isax-add me-1"></i>Add Selected' + (n ? ' ('+n+')' : '');
		}
		var all = document.getElementById('poPickSelectAll');
		var allBoxes = document.querySelectorAll('#poPickBody .po-pick-check');
		if (all) {
			all.checked = allBoxes.length > 0 && n === allBoxes.length;
			all.indeterminate = n > 0 && n < allBoxes.length;
		}
	}

	function getCheckedPickProducts(){
		var selected = [];
		Array.prototype.forEach.call(document.querySelectorAll('#poPickBody .po-pick-check:checked'), function(cb){
			var idx = parseInt(cb.getAttribute('data-idx'), 10);
			if (pickRows[idx]) selected.push(pickRows[idx]);
		});
		return selected;
	}

	function rowIsEmpty(tr){
		if (!tr) return true;
		var id = tr.querySelector('.prod-id');
		var name = tr.querySelector('.prod-name');
		var search = tr.querySelector('.prod-search');
		return !(id && id.value) && !(name && name.value) && !(search && (search.value||'').trim());
	}

	function applyProductsToPo(products){
		if (!products || !products.length || !pickForRow) return;
		var target = pickForRow;
		var firstTr = null;
		var skipped = 0;
		var applied = 0;
		products.forEach(function(p, i){
			var tr;
			if (applied === 0 && rowIsEmpty(target)) {
				tr = target;
			} else {
				tr = addRow();
			}
			if (!applyProduct(tr, p, false)) {
				skipped++;
				if (tr !== target && rowIsEmpty(tr)) {
					tr.querySelector('.btn-del').click();
				}
				return;
			}
			applied++;
			if (!firstTr) firstTr = tr;
		});
		if (skipped && !applied) {
			alert('That product is already on a line for the same school. Choose a different school to add it again.');
			return;
		}
		if (skipped) {
			alert(skipped + ' item(s) skipped — same product already listed for that school.');
		}
		recalc();
		bootstrap.Modal.getInstance(document.getElementById('poProductModal')).hide();
		setTimeout(function(){
			if (firstTr) focusField(firstTr.querySelector('.qty'));
		}, 150);
	}

	function selectPickRow(){
		var checked = getCheckedPickProducts();
		if (checked.length) {
			applyProductsToPo(checked);
			return;
		}
		if (pickIndex < 0 || !pickRows[pickIndex] || !pickForRow) return;
		applyProductsToPo([pickRows[pickIndex]]);
	}

	function togglePickCheckbox(idx){
		var cb = document.querySelector('#poPickBody .po-pick-check[data-idx="'+idx+'"]');
		if (!cb) return;
		cb.checked = !cb.checked;
		updatePickSelectedUi();
	}

	function runProductPickerSearch(){
		var q = document.getElementById('poPickSearch').value || '';
		var inStock = document.getElementById('poPickInStock').checked;
		document.getElementById('poPickBody').innerHTML = '<tr><td colspan="8" class="text-center text-muted py-3">Searching…</td></tr>';
		var all = document.getElementById('poPickSelectAll');
		if (all) { all.checked = false; all.indeterminate = false; }
		updatePickSelectedUi();
		fetchProducts(q, pickType, 80).then(function(res){
			var items = res.products || [];
			if (inStock) {
				items = items.slice().sort(function(a,b){
					var as = Number(a.stock)||0, bs = Number(b.stock)||0;
					if (as > 0 && bs <= 0) return -1;
					if (bs > 0 && as <= 0) return 1;
					return 0;
				});
			}
			pickRows = items;
			pickIndex = -1;
			document.getElementById('poPickCount').textContent = items.length
				? (items.length + ' product' + (items.length === 1 ? '' : 's') + (q ? ' for “'+q+'”' : '') + ' · tick to multi-select')
				: 'No products found';
			var body = document.getElementById('poPickBody');
			if (!items.length) {
				body.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">No products found. Try fewer / different words.</td></tr>';
				updatePickSelectedUi();
				return;
			}
			body.innerHTML = items.map(function(p, i){
				var stock = Number(p.stock)||0;
				var sysBadge = isSystemProduct(p) ? ' <span class="po-sys-badge">System</span>' : '';
				var typeCell = esc(p.category||p.product_type||'-') + (isSystemProduct(p) ? ' · System' : '');
				return '<tr class="po-pick-row" data-idx="'+i+'">'+
					'<td class="text-center"><input type="checkbox" class="form-check-input m-0 po-pick-check" data-idx="'+i+'"></td>'+
					'<td>'+(i+1)+'</td>'+
					'<td><div class="fw-semibold">'+esc(p.product_name)+sysBadge+'</div>'+(p.hsn ? '<small class="text-muted">HSN '+esc(p.hsn)+'</small>' : '')+'</td>'+
					'<td>'+typeCell+'</td>'+
					'<td><small>'+esc(p.sku||'-')+(p.product_code ? '<br>'+esc(p.product_code) : '')+'</small></td>'+
					'<td class="text-end '+(stock>0?'text-success fw-semibold':'text-danger')+'">'+stock+'</td>'+
					'<td class="text-end">'+(p.cost_price ? num(p.cost_price) : '-')+'</td>'+
					'<td><button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 use-prod">Use</button></td>'+
				'</tr>';
			}).join('');
			Array.prototype.forEach.call(body.querySelectorAll('.po-pick-row'), function(row){
				row.addEventListener('click', function(e){
					var idx = parseInt(row.getAttribute('data-idx'), 10);
					pickIndex = idx;
					highlightPick(idx);
					if (e.target && e.target.classList.contains('use-prod')) {
						e.preventDefault();
						applyProductsToPo([pickRows[idx]]);
						return;
					}
					if (e.target && (e.target.classList.contains('po-pick-check') || e.target.type === 'checkbox')) {
						updatePickSelectedUi();
						return;
					}
					togglePickCheckbox(idx);
				});
				row.addEventListener('dblclick', function(e){
					if (e.target && e.target.type === 'checkbox') return;
					pickIndex = parseInt(row.getAttribute('data-idx'), 10);
					applyProductsToPo([pickRows[pickIndex]]);
				});
			});
			Array.prototype.forEach.call(body.querySelectorAll('.po-pick-check'), function(cb){
				cb.addEventListener('click', function(e){ e.stopPropagation(); });
				cb.addEventListener('change', updatePickSelectedUi);
			});
			highlightPick(0);
			updatePickSelectedUi();
		});
	}

	document.getElementById('poPickSearch').addEventListener('input', function(){
		clearTimeout(pickTimer);
		pickTimer = setTimeout(runProductPickerSearch, 140);
	});
	document.getElementById('poPickInStock').addEventListener('change', runProductPickerSearch);
	Array.prototype.forEach.call(document.querySelectorAll('#poPickTypes [data-type]'), function(btn){
		btn.addEventListener('click', function(){
			pickType = btn.getAttribute('data-type') || 'all';
			ddType = pickType;
			Array.prototype.forEach.call(document.querySelectorAll('#poPickTypes [data-type]'), function(b){
				var on = b.getAttribute('data-type') === pickType;
				b.classList.toggle('btn-dark', on);
				b.classList.toggle('btn-outline-secondary', !on);
			});
			clearTypeSubFilters(pickType);
			syncSubFilterPanels(pickType);
			runProductPickerSearch();
			focusField(document.getElementById('poPickSearch'));
		});
	});
	['poFltPublisher','poFltBoard','poFltGradeAgeType','poFltGrade','poFltAge','poFltNotebookBrand','poFltCategory','poFltBrand','poFltColour','poFltUniformSchool','poFltUniformType','poFltShoeSchool','poFltShoeType'].forEach(function(id){
		var el = document.getElementById(id);
		if (!el) return;
		el.addEventListener('change', function(){
			if (id === 'poFltGradeAgeType') syncGradeAgeWrap();
			runProductPickerSearch();
		});
	});
	document.getElementById('poPickSearch').addEventListener('keydown', function(e){
		if (e.key === 'ArrowDown') { e.preventDefault(); highlightPick(pickIndex < 0 ? 0 : pickIndex + 1); }
		else if (e.key === 'ArrowUp') { e.preventDefault(); highlightPick(pickIndex < 0 ? 0 : pickIndex - 1); }
		else if (e.key === ' ') {
			if (pickIndex >= 0) { e.preventDefault(); togglePickCheckbox(pickIndex); }
		}
		else if (e.key === 'Enter') { e.preventDefault(); selectPickRow(); }
	});
	document.getElementById('poPickSelectAll').addEventListener('change', function(){
		var on = this.checked;
		Array.prototype.forEach.call(document.querySelectorAll('#poPickBody .po-pick-check'), function(cb){ cb.checked = on; });
		updatePickSelectedUi();
	});
	document.getElementById('poPickAddSelected').addEventListener('click', function(){
		var selected = getCheckedPickProducts();
		if (!selected.length) return;
		applyProductsToPo(selected);
	});

	function syncLineGstDisplay(tr, gstPct, gstAmt){
		var gstPctEl = tr.querySelector('.gst-pct-lbl');
		var gstAmtEl = tr.querySelector('.gst-amt-lbl');
		var gstHidden = tr.querySelector('.line-gst-amount');
		if (gstPctEl) gstPctEl.value = blankIfZero(gstPct);
		if (gstAmtEl) gstAmtEl.value = blankIfZero(gstAmt);
		if (gstHidden) gstHidden.value = gstAmt ? num(gstAmt) : '';
	}

	function clearProduct(tr){
		tr.querySelector('.prod-search').value = '';
		tr.querySelector('.prod-id').value = '';
		tr.querySelector('.prod-type').value = '';
		tr.querySelector('.prod-hsn').value = '';
		tr.querySelector('.prod-gst').value = '';
		tr.querySelector('.prod-name').value = '';
		tr.querySelector('.prod-stock').value = '';
		tr.querySelector('.prod-disc').value = '';
		tr.querySelector('.rate').value = '';
		tr.querySelector('.qty').value = 1;
		tr.querySelector('.taxable-lbl').textContent = '';
		syncLineGstDisplay(tr, 0, 0);
		hideProductDd();
		if (tr._syncClearBtn) tr._syncClearBtn();
		setActive(tr);
		recalc();
	}

	function applyProduct(tr, p, openModal){
		var pid = p.id || p.product_id || '';
		var schoolId = lineSchoolMeta(tr).school_id || '';
		if (pid && findSameProductSchoolLine(pid, schoolId, tr)) {
			alert('This product is already on another line for the same school. Choose a different school to add it again.');
			return false;
		}
		tr.querySelector('.prod-search').value = p.product_name || '';
		tr.querySelector('.prod-id').value = pid;
		tr.querySelector('.prod-type').value = p.product_type || '';
		tr.querySelector('.prod-hsn').value = p.hsn || '';
		var gstPct = Number(p.gst_percent)||0;
		tr.querySelector('.prod-gst').value = gstPct ? String(gstPct) : '';
		tr.querySelector('.prod-name').value = p.product_name || '';
		tr.querySelector('.prod-stock').value = p.stock || '';
		tr.querySelector('.rate').value = '';
		syncLineGstDisplay(tr, gstPct, 0);
		if (tr._syncClearBtn) tr._syncClearBtn();
		setActive(tr);
		recalc();
		if (openModal) {
			setTimeout(function(){ openHistory(tr); }, 50);
		}
		return true;
	}

	function renumber(){
		Array.prototype.forEach.call(document.querySelectorAll('#poLines tbody tr'), function(tr, i){
			tr.querySelector('.line-no').textContent = String(i+1);
		});
	}

	function setActive(tr){
		Array.prototype.forEach.call(document.querySelectorAll('#poLines tbody tr'), function(r){ r.classList.remove('po-active-row'); });
		tr.classList.add('po-active-row');
		activeRow = tr;
		updatePreview(tr);
	}

	function syncLineDiscount(tr){
		if (!tr) return;
		var qty = fieldNum(tr.querySelector('.qty'));
		var rate = fieldNum(tr.querySelector('.rate'));
		var pct = fieldNum(tr.querySelector('.disc-pct'));
		if (pct < 0) pct = 0;
		if (pct > 100) pct = 100;
		var basic = qty * rate;
		var discAmt = Math.round((basic * pct / 100) * 100) / 100;
		tr.querySelector('.prod-disc').value = discAmt ? String(discAmt) : '';
		return discAmt;
	}

	function updatePreview(tr){
		if (!tr) return;
		syncLineDiscount(tr);
		var qty = fieldNum(tr.querySelector('.qty'));
		var rate = fieldNum(tr.querySelector('.rate'));
		var gst = fieldNum(tr.querySelector('.prod-gst'));
		var discPct = fieldNum(tr.querySelector('.disc-pct'));
		var disc = fieldNum(tr.querySelector('.prod-disc'));
		var basic = qty * rate;
		var taxable = Math.max(0, basic - disc);
		var gstAmt = taxable * gst / 100;
		tr.querySelector('.taxable-lbl').textContent = blankMoneyIfZero(taxable);
		syncLineGstDisplay(tr, gst, gstAmt);
		document.getElementById('pvHsn').textContent = tr.querySelector('.prod-hsn').value || '-';
		var schMeta = lineSchoolMeta(tr);
		var pvSchool = document.getElementById('pvSchool');
		if (pvSchool) pvSchool.textContent = schMeta.school_name || '-';
		document.getElementById('pvGst').textContent = blankIfZero(gst);
		document.getElementById('pvRate').textContent = blankIfZero(rate);
		document.getElementById('pvQty').textContent = qty ? String(qty) : '';
		document.getElementById('pvBasic').textContent = blankIfZero(basic);
		var pvPct = document.getElementById('pvDiscPct');
		if (pvPct) pvPct.textContent = blankIfZero(discPct);
		document.getElementById('pvDisc').textContent = blankIfZero(disc);
		document.getElementById('pvTaxable').textContent = blankIfZero(taxable);
		document.getElementById('pvGstAmt').textContent = blankIfZero(gstAmt);
		document.getElementById('pvTotal').textContent = blankIfZero(taxable + gstAmt);
	}

	function collectLines(){
		var lines = [];
		Array.prototype.forEach.call(document.querySelectorAll('#poLines tbody tr'), function(tr){
			var name = tr.querySelector('.prod-name').value || tr.querySelector('.prod-search').value;
			if (!name) return;
			syncLineDiscount(tr);
			var qty = fieldNum(tr.querySelector('.qty'));
			var rate = fieldNum(tr.querySelector('.rate'));
			var gst = fieldNum(tr.querySelector('.prod-gst'));
			var discPct = fieldNum(tr.querySelector('.disc-pct'));
			var disc = fieldNum(tr.querySelector('.prod-disc'));
			var basic = qty * rate;
			var taxable = Math.max(0, basic - disc);
			var gstAmt = Math.round((taxable * gst / 100) * 100) / 100;
			tr.querySelector('.taxable-lbl').textContent = blankMoneyIfZero(taxable);
			syncLineGstDisplay(tr, gst, gstAmt);
			var sch = lineSchoolMeta(tr);
			lines.push({
				tr: tr,
				product_id: tr.querySelector('.prod-id').value || null,
				product_type: tr.querySelector('.prod-type').value || '',
				product_name: name,
				hsn: tr.querySelector('.prod-hsn').value || '',
				school_id: sch.school_id || null,
				school_name: sch.school_name || '',
				gst_percent: gst,
				qty: qty,
				rate: rate,
				discount_percent: discPct,
				discount: disc,
				basic: basic,
				taxable: taxable,
				gst_amount: gstAmt
			});
		});
		return lines;
	}

	function recalc(){
		var lines = collectLines();
		var qty=0, rateSum=0, basic=0, taxable=0, gstTotal=0;
		lines.forEach(function(l){
			qty += l.qty; rateSum += l.rate; basic += l.basic; taxable += l.taxable; gstTotal += l.gst_amount;
		});
		document.getElementById('footQty').textContent = qty ? String(qty) : '';
		document.getElementById('footRate').textContent = blankIfZero(rateSum);
		document.getElementById('footTaxable').textContent = blankMoneyIfZero(taxable);
		var footGst = document.getElementById('footGstAmt');
		if (footGst) footGst.textContent = blankMoneyIfZero(gstTotal);
		document.getElementById('sumBasic').textContent = blankMoneyIfZero(basic) || money(0);
		document.getElementById('sumTaxable').textContent = blankMoneyIfZero(taxable) || money(0);

		var sameState = !companyStateId || !vendorStateId || companyStateId === vendorStateId;
		var cgst=0, sgst=0, igst=0;
		if (sameState) { cgst = gstTotal/2; sgst = gstTotal - cgst; }
		else { igst = gstTotal; }
		document.getElementById('sumCgst').textContent = blankMoneyIfZero(cgst) || money(0);
		document.getElementById('sumSgst').textContent = blankMoneyIfZero(sgst) || money(0);
		document.getElementById('sumIgst').textContent = blankMoneyIfZero(igst) || money(0);

		var dPct = fieldNum(document.getElementById('discount_percent'));
		var dAmt = fieldNum(document.getElementById('discount_amount'));
		if (dPct > 0 && document.activeElement !== document.getElementById('discount_amount')) {
			dAmt = taxable * dPct / 100;
			document.getElementById('discount_amount').value = blankIfZero(dAmt);
		}
		var after = Math.max(0, taxable - dAmt);
		var other = fieldNum(document.getElementById('other_charges_amount'));
		var sub = after + gstTotal + other;
		var roundOff = 0;
		if (document.getElementById('apply_round_off').checked) {
			var rounded = Math.round(sub);
			roundOff = rounded - sub;
			sub = rounded;
		}
		document.getElementById('effDiscount').textContent = blankIfZero(dAmt);
		document.getElementById('effOther').textContent = blankIfZero(other);
		document.getElementById('roundOffAmt').textContent = blankIfZero(roundOff);
		document.getElementById('effRound').textContent = blankIfZero(roundOff);
		document.getElementById('grandTotal').textContent = money(sub);
		if (activeRow) updatePreview(activeRow);
	}

	function openHistory(tr){
		var pid = tr.querySelector('.prod-id').value;
		var name = tr.querySelector('.prod-name').value || tr.querySelector('.prod-search').value || 'Product';
		document.getElementById('poHistoryTitle').textContent = name;
		document.getElementById('histStock').textContent = tr.querySelector('.prod-stock').value || '0';
		document.getElementById('histBody').innerHTML = '<tr><td colspan="7" class="text-muted text-center">Loading...</td></tr>';
		var modal = new bootstrap.Modal(document.getElementById('poHistoryModal'));
		modal.show();
		if (!pid) {
			document.getElementById('histLastPurchase').textContent = '₹0.00';
			document.getElementById('histBody').innerHTML = '<tr><td colspan="7" class="text-muted text-center">Select a product first</td></tr>';
			return;
		}
		fetch(urls.history+'?product_id='+pid)
			.then(function(r){ return r.json(); })
			.then(function(res){
				document.getElementById('histLastPurchase').textContent = money(res.last_purchase||0);
				var rows = res.history || [];
				if (!rows.length) {
					document.getElementById('histBody').innerHTML = '<tr><td colspan="7" class="text-muted text-center">No purchase history</td></tr>';
					return;
				}
				document.getElementById('histBody').innerHTML = rows.map(function(h,i){
					var d = h.po_date ? new Date(h.po_date) : null;
					var ds = d ? d.toLocaleDateString('en-GB', {day:'2-digit', month:'short', year:'numeric'}) : '-';
					return '<tr>'+
						'<td>'+(i+1)+'</td><td>'+esc(ds)+'</td><td>'+esc(h.vendor_name||'-')+'</td>'+
						'<td>'+esc(h.po_no||'-')+'</td><td>'+esc(h.qty)+'</td><td>₹'+num(h.rate)+'</td>'+
						'<td><button type="button" class="btn btn-sm btn-primary use-rate" data-rate="'+esc(h.rate)+'">USE</button></td></tr>';
				}).join('');
				Array.prototype.forEach.call(document.querySelectorAll('#histBody .use-rate'), function(btn){
					btn.addEventListener('click', function(){
						tr.querySelector('.rate').value = btn.getAttribute('data-rate');
						recalc();
						bootstrap.Modal.getInstance(document.getElementById('poHistoryModal')).hide();
						setTimeout(function(){ focusField(tr.querySelector('.rate')); }, 200);
					});
				});
			});
	}

	document.getElementById('btnSavePo').addEventListener('click', function(){
		var btn = this;
		var lines = collectLines().map(function(l){
			return {
				product_id: l.product_id,
				product_type: l.product_type,
				product_name: l.product_name,
				hsn: l.hsn,
				school_id: l.school_id,
				school_name: l.school_name,
				gst_percent: l.gst_percent,
				qty: l.qty,
				rate: l.rate,
				discount_percent: l.discount_percent,
				discount: l.discount
			};
		});
		if (!document.getElementById('company_id').value || !document.getElementById('warehouse_id').value || !document.getElementById('purchase_vendor_id').value) {
			alert('Company, Warehouse and Vendor are required.');
			return;
		}
		if (!lines.length) { alert('Add at least one product line.'); return; }
		var incomplete = lines.filter(function(l){ return !(Number(l.qty) > 0); });
		if (incomplete.length) {
			alert('Each line needs quantity greater than 0.');
			return;
		}
		var seenPair = {};
		for (var di = 0; di < lines.length; di++) {
			var lid = String(lines[di].product_id || '');
			if (!lid) continue;
			var lkey = lid + '|' + String(lines[di].school_id || '');
			if (seenPair[lkey]) {
				alert('Same product appears twice for the same school. Keep one line, or set a different school on the duplicate.');
				return;
			}
			seenPair[lkey] = true;
		}
		var fd = new FormData();
		fd.append('company_id', document.getElementById('company_id').value);
		fd.append('warehouse_id', document.getElementById('warehouse_id').value);
		fd.append('purchase_vendor_id', document.getElementById('purchase_vendor_id').value);
		fd.append('po_date', document.getElementById('po_date').value);
		fd.append('without_gst', 0);
		fd.append('direct_purchase', 0);
		fd.append('discount_percent', document.getElementById('discount_percent').value||0);
		fd.append('discount_amount', document.getElementById('discount_amount').value||0);
		fd.append('transport_percent', 0);
		fd.append('transport_amount', 0);
		fd.append('other_charges_desc', document.getElementById('other_charges_desc').value||'');
		fd.append('other_charges_amount', document.getElementById('other_charges_amount').value||0);
		fd.append('apply_round_off', document.getElementById('apply_round_off').checked ? 1 : 0);
		fd.append('notes', (document.getElementById('po_notes') && document.getElementById('po_notes').value) ? document.getElementById('po_notes').value : '');
		fd.append('items', JSON.stringify(lines));
		var mergeIdsEl = document.getElementById('merge_po_ids');
		if (mergeIdsEl && mergeIdsEl.value) {
			fd.append('merge_po_ids', mergeIdsEl.value);
		}
		btn.disabled = true;
		fetch(urls.save, { method:'POST', body: fd, credentials:'same-origin' })
			.then(function(r){ return r.json(); })
			.then(function(res){
				btn.disabled = false;
				if (res.status === 'success') {
					try {
						localStorage.setItem('erp_req_po_saved', String(Date.now()));
						if (window.opener && !window.opener.closed && typeof window.opener.reqPurchaseRefreshCoverage === 'function') {
							window.opener.reqPurchaseRefreshCoverage();
						}
					} catch (e) {}
					window.location.href = res.redirect || <?php echo json_encode(base_url('purchase-in/orders')); ?>;
				} else {
					alert(res.message || 'Failed to save');
				}
			})
			.catch(function(){ btn.disabled = false; alert('Failed to save'); });
	});

	document.addEventListener('keydown', function(e){
		var tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : '';
		var inModal = !!(e.target && e.target.closest && e.target.closest('.modal.show'));
		if (e.key === 'Escape') {
			if (openDd && openDd.style.display !== 'none') {
				hideProductDd();
				e.preventDefault();
				return;
			}
		}
		if (!(e.ctrlKey || e.metaKey)) return;
		var key = (e.key || '').toLowerCase();
		if (key === 's') {
			e.preventDefault();
			savePo();
			return;
		}
		if (inModal) return;
		if (key === 'i') {
			e.preventDefault();
			addRow();
			return;
		}
		if (key === 'd') {
			if (tag === 'input' || tag === 'textarea' || tag === 'select') return;
			e.preventDefault();
			deleteActiveRow();
			return;
		}
		if (key === 'h') {
			e.preventDefault();
			if (activeRow) openHistory(activeRow);
		}
	});

	var seedLines = <?php echo json_encode(isset($prefill_lines) && is_array($prefill_lines) ? array_values($prefill_lines) : array(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
	if (seedLines.length) {
		var firstSeed = null;
		seedLines.forEach(function (p) {
			var tr = addRow(p);
			var qty = tr.querySelector('.qty');
			if (qty && p.qty !== '' && p.qty !== null && !isNaN(Number(p.qty))) qty.value = p.qty;
			var rate = tr.querySelector('.rate');
			if (rate && Number(p.rate) > 0) rate.value = p.rate;
			var discPct = tr.querySelector('.disc-pct');
			if (discPct) {
				if (p.discount_percent !== undefined && p.discount_percent !== null && p.discount_percent !== '' && !isNaN(Number(p.discount_percent))) {
					discPct.value = p.discount_percent;
				} else if (Number(p.discount) > 0 && Number(qty && qty.value) > 0 && Number(rate && rate.value) > 0) {
					var b = Number(qty.value) * Number(rate.value);
					if (b > 0) discPct.value = ((Number(p.discount) / b) * 100).toFixed(2);
				}
				syncLineDiscount(tr);
			}
			setLineSchool(tr, p.school_id || '', p.school_name || '');
			if (!firstSeed) firstSeed = tr;
		});
		recalc();
		if (firstSeed) {
			setActive(firstSeed);
			focusField(firstSeed.querySelector('.qty'));
		}
	} else {
		addRow();
	}
	function bootSelects(){
		initPoSelect2();
		applyDefaultSelections();
	}
	if (select2Ready()) {
		bootSelects();
	} else {
		var tries = 0;
		var t = setInterval(function(){
			tries++;
			if (select2Ready() || tries > 40) {
				clearInterval(t);
				bootSelects();
			}
		}, 50);
	}
})();
</script>
