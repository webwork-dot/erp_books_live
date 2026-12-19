<?php
	$item = isset($item) && is_array($item) ? $item : array();
	$po = isset($po) && is_array($po) ? $po : array();
	$company = isset($company) && is_array($company) ? $company : array();
	$warehouse = isset($warehouse) && is_array($warehouse) ? $warehouse : array();
	$supplier = isset($supplier) && is_array($supplier) ? $supplier : array();
	$edit_lines = isset($edit_lines) && is_array($edit_lines) ? $edit_lines : array();
	$addr = function($row) {
		$parts = array();
		foreach (array('address_1','address_2','address_3') as $k) {
			if (!empty($row[$k])) $parts[] = $row[$k];
		}
		if (!empty($row['pincode'])) $parts[] = $row['pincode'];
		return $parts ? implode(', ', $parts) : '-';
	};
	$this->load->view('vendor/purchase_in/_doc_view_styles');
?>
<style>
.pr-edit .form-control-sm { min-height: 30px; font-size: 0.78rem; }
.pr-edit-lines input { max-width: 110px; margin-left: auto; }
</style>
<div class="po-doc pr-edit">
<div class="po-page-head">
	<div class="po-page-head-main">
		<a href="<?php echo base_url('purchase-in/receipts/view/' . (int)$item['id']); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6>Edit Purchase Receipt</h6>
			<div class="small text-muted">Quantity changes adjust stock. Amount changes are logged.</div>
		</div>
	</div>
	<div class="po-page-meta">
		<label class="po-page-meta-item">
			<span>Received</span>
			<input type="date" id="received_date" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$item['received_date']); ?>">
		</label>
		<div class="po-page-meta-item">
			<span>PR No · FY <?php echo htmlspecialchars((string)($item['fy_label'] ?? '')); ?></span>
			<strong><?php echo htmlspecialchars((string)$item['pr_no']); ?></strong>
		</div>
		<label class="po-page-meta-item">
			<span>Invoice No</span>
			<input type="text" id="invoice_no" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$item['invoice_no']); ?>">
		</label>
	</div>
</div>

<div class="card po-head-card mb-2">
	<div class="card-body">
		<div class="po-party-grid">
			<div class="po-party-col">
				<div class="form-label">Company</div>
				<div class="po-party-name"><?php echo htmlspecialchars((string)($company['company_name'] ?? '-')); ?></div>
				<div class="po-party-detail"><div class="po-party-address"><?php echo htmlspecialchars($addr($company)); ?></div></div>
			</div>
			<div class="po-party-col">
				<div class="form-label">Warehouse</div>
				<div class="po-party-name"><?php echo htmlspecialchars((string)($warehouse['warehouse_name'] ?? '-')); ?></div>
				<div class="po-party-detail"><div class="po-party-address"><?php echo htmlspecialchars($addr($warehouse)); ?></div></div>
			</div>
			<div class="po-party-col">
				<div class="form-label">Vendor</div>
				<div class="po-party-name"><?php echo htmlspecialchars((string)($supplier['vendor_name'] ?? '-')); ?></div>
				<div class="po-party-detail"><div class="po-party-meta"><span>GST <?php echo htmlspecialchars((string)($supplier['gst_no'] ?: '-')); ?></span></div></div>
			</div>
		</div>
	</div>
</div>

<div class="card mb-2">
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-sm align-middle mb-0 po-lines pr-edit-lines" id="prEditLines">
				<thead>
					<tr>
						<th>#</th>
						<th>Product</th>
						<th>School</th>
						<th class="text-end">Ordered</th>
						<th class="text-end">Max</th>
						<th class="text-end">Receive qty</th>
						<th class="text-end">Rate</th>
						<th class="text-end">Disc %</th>
					</tr>
				</thead>
				<tbody>
					<?php $sr = 1; foreach ($edit_lines as $line): ?>
						<tr data-po-item-id="<?php echo (int)$line['po_item_id']; ?>">
							<td><?php echo $sr++; ?></td>
							<td><?php echo htmlspecialchars((string)$line['product_name']); ?></td>
							<td><?php echo htmlspecialchars((string)(!empty($line['school_name']) ? $line['school_name'] : '-')); ?></td>
							<td class="text-end"><?php echo htmlspecialchars((string)$line['ordered_qty']); ?></td>
							<td class="text-end"><?php echo htmlspecialchars((string)$line['max_qty']); ?></td>
							<td class="text-end"><input type="number" min="0" step="1" class="form-control form-control-sm recv-qty" value="<?php echo htmlspecialchars((string)$line['receive_qty']); ?>"></td>
							<td class="text-end"><input type="number" min="0" step="0.01" class="form-control form-control-sm recv-rate" value="<?php echo htmlspecialchars((string)$line['rate']); ?>"></td>
							<td class="text-end"><input type="number" min="0" max="100" step="0.01" class="form-control form-control-sm recv-disc" value="<?php echo htmlspecialchars((string)$line['discount_percent']); ?>"></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<div class="po-close-split">
			<div class="po-notes">
				<label class="form-label" for="pr_notes">Narration (PR)</label>
				<textarea id="pr_notes" class="form-control form-control-sm" rows="3"><?php echo htmlspecialchars((string)($item['notes'] ?? '')); ?></textarea>
			</div>
			<div class="po-totals-panel">
				<table class="po-charges">
					<thead>
						<tr>
							<th>Particulars</th>
							<th>Details</th>
							<th class="po-amt">Amount</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td class="po-item">Transport %</td>
							<td class="po-detail"><input type="number" min="0" step="0.01" class="form-control form-control-sm" id="transport_percent" value="<?php echo htmlspecialchars((string)$item['transport_percent']); ?>"></td>
							<td class="po-amt"></td>
						</tr>
						<tr>
							<td class="po-item">Transport amount</td>
							<td class="po-detail">GST on transport is included in the effect</td>
							<td class="po-amt"><input type="number" min="0" step="0.01" class="form-control form-control-sm" id="transport_amount" value="<?php echo htmlspecialchars((string)$item['transport_amount']); ?>"></td>
						</tr>
						<tr>
							<td class="po-item">Current items</td>
							<td class="po-detail">Saved total before this edit</td>
							<td class="po-amt">₹<?php echo number_format((float)$item['items_total'], 2); ?></td>
						</tr>
					</tbody>
					<tfoot>
						<tr>
							<td colspan="2">Current grand total</td>
							<td class="po-amt"><span class="po-grand">₹<?php echo number_format((float)$item['grand_total'], 2); ?></span></td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>
</div>

<div class="d-flex justify-content-end gap-2 mt-2 mb-3">
	<a href="<?php echo base_url('purchase-in/receipts/view/' . (int)$item['id']); ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
	<button type="button" class="btn btn-primary btn-sm" id="btnSavePr"><i class="isax isax-tick-circle me-1"></i>Update Purchase Receipt</button>
</div>
</div>
<script>
(function(){
	var saveUrl = <?php echo json_encode(base_url('purchase-in/receipts/save')); ?>;
	var receiptId = <?php echo (int)$item['id']; ?>;
	document.getElementById('btnSavePr').addEventListener('click', function(){
		var btn = this;
		var lines = [];
		var bad = '';
		document.querySelectorAll('#prEditLines tbody tr').forEach(function(tr){
			var qty = Number(tr.querySelector('.recv-qty').value || 0);
			var max = Number(tr.children[4].textContent || 0);
			if (Math.abs(qty - Math.round(qty)) > 0.0001) bad = 'Receive quantity must be a whole number.';
			qty = Math.round(qty);
			if (qty < 0) qty = 0;
			if (qty > max) bad = 'Receive qty cannot exceed the remaining ordered quantity.';
			lines.push({
				po_item_id: tr.getAttribute('data-po-item-id'),
				receive_qty: qty,
				rate: tr.querySelector('.recv-rate').value || 0,
				discount_percent: tr.querySelector('.recv-disc').value || 0
			});
		});
		if (bad) { alert(bad); return; }
		var invoice = document.getElementById('invoice_no').value.trim();
		if (!invoice) { alert('Invoice No is required.'); return; }
		var fd = new FormData();
		fd.append('receipt_id', receiptId);
		fd.append('invoice_no', invoice);
		fd.append('received_date', document.getElementById('received_date').value);
		fd.append('transport_percent', document.getElementById('transport_percent').value || 0);
		fd.append('transport_amount', document.getElementById('transport_amount').value || 0);
		fd.append('notes', document.getElementById('pr_notes').value || '');
		fd.append('items', JSON.stringify(lines));
		btn.disabled = true;
		fetch(saveUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
			.then(function(r){ return r.json(); })
			.then(function(res){
				btn.disabled = false;
				if (res.status === 'success') {
					window.location.href = res.redirect;
				} else {
					alert(res.message || 'Failed to update receipt');
				}
			})
			.catch(function(){ btn.disabled = false; alert('Failed to update receipt'); });
	});
})();
</script>
