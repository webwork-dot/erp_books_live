<?php
	$item = isset($item) && is_array($item) ? $item : array();
	$gst_split = isset($gst_split) && is_array($gst_split) ? $gst_split : array();
	$company = isset($company) && is_array($company) ? $company : array();
	$warehouse = isset($warehouse) && is_array($warehouse) ? $warehouse : array();
	$supplier = isset($supplier) && is_array($supplier) ? $supplier : array();
	$items = !empty($item['items']) ? $item['items'] : array();
	$line_taxable = 0.0;
	$line_gst = 0.0;
	foreach ($items as &$line) {
		$ordered = isset($line['po_qty']) ? (float)$line['po_qty'] : (float)$line['ordered_qty'];
		$recv = (float)$line['receive_qty'];
		$full = ($ordered > 0 && $recv + 0.0001 >= $ordered);
		$ratio = ($ordered > 0) ? ($recv / $ordered) : 0.0;
		$po_taxable = isset($line['po_taxable_amount']) ? (float)$line['po_taxable_amount'] : 0.0;
		$po_gst = isset($line['po_gst_amount']) ? (float)$line['po_gst_amount'] : 0.0;
		$taxable = $full ? $po_taxable : round($po_taxable * $ratio, 2);
		$gst = $full ? $po_gst : round($po_gst * $ratio, 2);
		if ($po_taxable <= 0 && $po_gst <= 0) {
			$taxable = round($recv * (float)$line['rate'], 2);
			$gst = round($taxable * (float)(isset($line['gst_percent']) ? $line['gst_percent'] : 0) / 100, 2);
		}
		$line['_taxable'] = $taxable;
		$line['_gst'] = $gst;
		$line['_total'] = round($taxable + $gst, 2);
		$line_taxable += $taxable;
		$line_gst += $gst;
	}
	unset($line);
	$school_pack = purchase_school_line_groups($items);
	$school_grouped = !empty($school_pack['grouped']);
	$fmt = function($n) { return '₹' . number_format((float)$n, 2); };
	$fmtQty = function($n) {
		return rtrim(rtrim(number_format((float)$n, 3, '.', ''), '0'), '.');
	};
	$fmtGstPct = function($n) {
		$v = (float)$n;
		return $v > 0 ? number_format($v, 2) : '-';
	};
	$addr = function($row) {
		$parts = array();
		foreach (array('address_1','address_2','address_3') as $k) {
			if (!empty($row[$k])) $parts[] = $row[$k];
		}
		if (!empty($row['pincode'])) $parts[] = $row['pincode'];
		return $parts ? implode(', ', $parts) : '-';
	};
	$view_cgst = isset($gst_split['cgst']) ? $gst_split['cgst'] : round($line_gst / 2, 2);
	$view_sgst = isset($gst_split['sgst']) ? $gst_split['sgst'] : round($line_gst - (float)$view_cgst, 2);
	$view_igst = isset($gst_split['igst']) ? $gst_split['igst'] : 0;
	$t_pct = (float)(isset($item['transport_percent']) ? $item['transport_percent'] : 0);
	$t_amt = (float)(isset($item['transport_amount']) ? $item['transport_amount'] : 0);
	$t_effect = round($t_amt + ($t_amt * $t_pct / 100), 2);
	$this->load->view('vendor/purchase_in/_doc_view_styles');
?>
<div class="po-doc">
<div class="po-page-head">
	<div class="po-page-head-main">
		<a href="<?php echo base_url('purchase-in/receipts'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6>Purchase Receipt</h6>
			<div class="small text-muted">PO <?php echo htmlspecialchars((string)($item['po_no'] ?: '-')); ?> · Invoice <?php echo htmlspecialchars((string)($item['invoice_no'] ?: '-')); ?></div>
		</div>
	</div>
	<div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
		<div class="po-page-meta">
			<div class="po-page-meta-item">
				<span>Received</span>
				<strong><?php echo !empty($item['received_date']) ? date('d-m-Y', strtotime($item['received_date'])) : '-'; ?></strong>
			</div>
			<div class="po-page-meta-item">
				<span>PR No · FY <?php echo htmlspecialchars((string)($item['fy_label'] ?? '')); ?></span>
				<strong><?php echo htmlspecialchars((string)$item['pr_no']); ?></strong>
			</div>
			<div class="po-page-meta-item">
				<span>Status</span>
				<strong><span class="po-status-chip"><?php echo htmlspecialchars((string)($item['status'] ?: 'posted')); ?></span></strong>
			</div>
		</div>
		<div class="po-page-head-actions">
			<a href="<?php echo base_url('purchase-in/receipts/edit/' . (int)$item['id']); ?>" class="btn btn-outline-primary btn-sm"><i class="isax isax-edit-2 me-1"></i>Edit</a>
			<form method="post" action="<?php echo base_url('purchase-in/receipts/delete/' . (int)$item['id']); ?>" class="d-inline" onsubmit="return confirm('Delete this purchase receipt and reverse its stock? The action is logged with who deleted it and when.');">
				<button type="submit" class="btn btn-outline-danger btn-sm"><i class="isax isax-trash me-1"></i>Delete</button>
			</form>
			<a href="<?php echo base_url('purchase-in/receipts/pdf/' . (int)$item['id']); ?>" class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener">
				<i class="isax isax-document-download me-1"></i>PR Invoice PDF
			</a>
		</div>
	</div>
</div>

<div class="card po-head-card mb-2">
	<div class="card-body">
		<div class="po-party-grid">
			<div class="po-party-col">
				<div class="form-label">Company</div>
				<div class="po-party-name"><?php echo htmlspecialchars((string)($company['company_name'] ?? '-')); ?></div>
				<div class="po-party-detail">
					<div class="po-party-meta"><span>GST <?php echo htmlspecialchars((string)($company['gst_no'] ?: '-')); ?></span></div>
					<div class="po-party-address"><?php echo htmlspecialchars($addr($company)); ?></div>
				</div>
			</div>
			<div class="po-party-col">
				<div class="form-label">Warehouse</div>
				<div class="po-party-name"><?php echo htmlspecialchars((string)($warehouse['warehouse_name'] ?? '-')); ?></div>
				<div class="po-party-detail"><div class="po-party-address"><?php echo htmlspecialchars($addr($warehouse)); ?></div></div>
			</div>
			<div class="po-party-col">
				<div class="form-label">Vendor</div>
				<div class="po-party-name"><?php echo htmlspecialchars((string)($supplier['vendor_name'] ?? '-')); ?></div>
				<div class="po-party-detail">
					<div class="po-party-meta"><span>GST <?php echo htmlspecialchars((string)($supplier['gst_no'] ?: '-')); ?></span></div>
					<div class="po-party-address"><?php echo htmlspecialchars($addr($supplier)); ?></div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="card mb-2">
	<div class="card-body">
		<?php
			$render_groups = $school_grouped ? $school_pack['groups'] : array(array('school_name' => '', 'lines' => $items));
			$sr = 1;
			if (empty($items)):
		?>
			<div class="text-center text-muted py-3">No lines</div>
		<?php else: foreach ($render_groups as $group): ?>
			<div class="po-line-group <?php echo $school_grouped ? 'has-school' : ''; ?>">
				<?php if ($school_grouped): ?>
					<div class="po-group-head">
						<span class="po-group-kicker">School</span>
						<span class="po-group-name"><?php echo htmlspecialchars((string)$group['school_name']); ?></span>
					</div>
				<?php endif; ?>
				<div class="table-responsive">
					<table class="table table-sm align-middle mb-0 po-lines">
						<thead>
							<tr>
								<th>#</th>
								<th>Product</th>
								<?php if (!$school_grouped): ?><th>School</th><?php endif; ?>
								<th>HSN</th>
								<th class="text-end">Ordered</th>
								<th class="text-end">Received</th>
								<th class="text-end">Rate</th>
								<th class="text-end">Taxable</th>
								<th class="text-end">GST %</th>
								<th class="text-end">GST Amt</th>
								<th class="text-end">Total</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($group['lines'] as $line): ?>
							<tr>
								<td><?php echo $sr++; ?></td>
								<td><?php echo htmlspecialchars((string)$line['product_name']); ?></td>
								<?php if (!$school_grouped): ?>
									<td><?php echo htmlspecialchars((string)(!empty($line['school_name']) ? $line['school_name'] : '-')); ?></td>
								<?php endif; ?>
								<td><?php echo htmlspecialchars((string)($line['hsn'] ?: '-')); ?></td>
								<td class="text-end"><?php echo $fmtQty($line['ordered_qty']); ?></td>
								<td class="text-end text-success fw-semibold"><?php echo $fmtQty($line['receive_qty']); ?></td>
								<td class="text-end"><?php echo $fmt($line['rate']); ?></td>
								<td class="text-end"><?php echo $fmt($line['_taxable']); ?></td>
								<td class="text-end"><?php echo $fmtGstPct(isset($line['gst_percent']) ? $line['gst_percent'] : 0); ?></td>
								<td class="text-end"><?php echo ((float)$line['_gst'] > 0) ? $fmt($line['_gst']) : '₹0.00'; ?></td>
								<td class="text-end fw-semibold"><?php echo $fmt($line['_total']); ?></td>
							</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		<?php endforeach; endif; ?>

		<div class="po-close-split">
			<div class="po-notes">
				<div class="form-label">Narration (PR)</div>
				<div class="po-notes-box"><?php echo !empty($item['notes']) ? htmlspecialchars((string)$item['notes']) : '—'; ?></div>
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
							<td class="po-item">Taxable</td>
							<td class="po-detail"></td>
							<td class="po-amt"><?php echo $fmt($line_taxable); ?></td>
						</tr>
						<tr>
							<td class="po-item">GST</td>
							<td class="po-detail">
								<?php if ((float)$view_igst > 0): ?>
									IGST <?php echo $fmt($view_igst); ?>
								<?php else: ?>
									CGST <?php echo $fmt($view_cgst); ?> · SGST <?php echo $fmt($view_sgst); ?>
								<?php endif; ?>
							</td>
							<td class="po-amt"><?php echo $fmt($line_gst); ?></td>
						</tr>
						<tr>
							<td class="po-item">Items</td>
							<td class="po-detail"></td>
							<td class="po-amt"><?php echo $fmt($item['items_total']); ?></td>
						</tr>
						<tr>
							<td class="po-item">Transport</td>
							<td class="po-detail"><?php echo number_format($t_pct, 2); ?>% · Amt <?php echo $fmt($t_amt); ?></td>
							<td class="po-amt"><?php echo $fmt($t_effect); ?></td>
						</tr>
					</tbody>
					<tfoot>
						<tr>
							<td colspan="2">Grand Total</td>
							<td class="po-amt"><span class="po-grand"><?php echo $fmt($item['grand_total']); ?></span></td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view('vendor/purchase_in/_activity_panel', array('activity_logs' => isset($activity_logs) ? $activity_logs : array(), 'activity_title' => 'Purchase receipt log')); ?>
</div>
