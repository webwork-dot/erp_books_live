<?php
	$item = isset($item) && is_array($item) ? $item : array();
	$gst_split = isset($gst_split) && is_array($gst_split) ? $gst_split : array();
	$view_cgst = isset($gst_split['cgst']) ? $gst_split['cgst'] : (isset($item['cgst_amount']) ? $item['cgst_amount'] : 0);
	$view_sgst = isset($gst_split['sgst']) ? $gst_split['sgst'] : (isset($item['sgst_amount']) ? $item['sgst_amount'] : 0);
	$view_igst = isset($gst_split['igst']) ? $gst_split['igst'] : (isset($item['igst_amount']) ? $item['igst_amount'] : 0);
	$company = isset($company) && is_array($company) ? $company : array();
	$warehouse = isset($warehouse) && is_array($warehouse) ? $warehouse : array();
	$supplier = isset($supplier) && is_array($supplier) ? $supplier : array();
	$items = !empty($item['items']) ? $item['items'] : array();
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
	$po_status = strtolower((string)($item['status'] ?? 'pending'));
	$gst_total = (float)$view_cgst + (float)$view_sgst + (float)$view_igst;
	$this->load->view('vendor/purchase_in/_doc_view_styles');
?>
<style>
.po-wh-section-head {
	display: flex;
	flex-wrap: wrap;
	align-items: baseline;
	gap: 0.35rem 0.6rem;
	margin: 0.25rem 0 0.5rem;
	padding: 0.45rem 0.7rem;
	border-left: 3px solid #f59e0b;
	background: #fffbeb;
	border-radius: 6px;
}
.po-wh-section-head .po-group-kicker { color: #92400e; }
</style>
<div class="po-doc">
<div class="po-page-head">
	<div class="po-page-head-main">
		<a href="<?php echo base_url('purchase-in/orders'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6>Purchase Order</h6>
			<div class="small text-muted">Review parties, school lines and totals</div>
		</div>
	</div>
	<div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
		<div class="po-page-meta">
			<div class="po-page-meta-item">
				<span>PO Date</span>
				<strong><?php echo !empty($item['po_date']) ? date('d-m-Y', strtotime($item['po_date'])) : '-'; ?></strong>
			</div>
			<div class="po-page-meta-item">
				<span>PO No · FY <?php echo htmlspecialchars((string)($item['fy_label'] ?? '')); ?></span>
				<strong><?php echo htmlspecialchars((string)$item['po_no']); ?></strong>
			</div>
			<div class="po-page-meta-item">
				<span>Status</span>
				<strong><span class="po-status-chip"><?php echo htmlspecialchars((string)$item['status']); ?></span></strong>
			</div>
		</div>
		<div class="po-page-head-actions">
			<a href="<?php echo base_url('purchase-in/orders/edit/' . (int)$item['id']); ?>" class="btn btn-outline-primary btn-sm"><i class="isax isax-edit-2 me-1"></i>Edit</a>
			<form method="post" action="<?php echo base_url('purchase-in/orders/delete/' . (int)$item['id']); ?>" class="d-inline" onsubmit="return confirm('Delete this purchase order? The action is logged with who deleted it and when.');">
				<button type="submit" class="btn btn-outline-danger btn-sm"><i class="isax isax-trash me-1"></i>Delete</button>
			</form>
			<a href="<?php echo base_url('purchase-in/orders/pdf/' . (int)$item['id']); ?>" class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener">
				<i class="isax isax-document-download me-1"></i>PO Invoice PDF
			</a>
			<?php if ($po_status !== 'received'): ?>
				<a href="<?php echo base_url('purchase-in/orders?receive=' . (int)$item['id']); ?>" class="btn btn-success btn-sm"><i class="isax isax-box-tick me-1"></i>Receive Delivery</a>
			<?php endif; ?>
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
					<div class="po-party-meta">
						<span>GST <?php echo htmlspecialchars((string)($company['gst_no'] ?: '-')); ?></span>
						<?php if (!empty($company['fssai_no'])): ?><span>FSSAI <?php echo htmlspecialchars((string)$company['fssai_no']); ?></span><?php endif; ?>
					</div>
					<div class="po-party-address"><?php echo htmlspecialchars($addr($company)); ?></div>
				</div>
			</div>
			<div class="po-party-col">
				<div class="form-label">Warehouse<?php echo (isset($warehouse_sections) && count($warehouse_sections) > 1) ? ' (main · ' . count($warehouse_sections) . ' delivery warehouses)' : ''; ?></div>
				<div class="po-party-name"><?php echo htmlspecialchars((string)($warehouse['warehouse_name'] ?? '-')); ?></div>
				<div class="po-party-detail">
					<div class="po-party-address"><?php echo htmlspecialchars($addr($warehouse)); ?></div>
				</div>
			</div>
			<div class="po-party-col">
				<div class="form-label">Vendor</div>
				<div class="po-party-name"><?php echo htmlspecialchars((string)($supplier['vendor_name'] ?? '-')); ?></div>
				<div class="po-party-detail">
					<div class="po-party-meta">
						<span>GST <?php echo htmlspecialchars((string)($supplier['gst_no'] ?: '-')); ?></span>
						<?php if (!empty($supplier['contact_person_name'])): ?><span><?php echo htmlspecialchars((string)$supplier['contact_person_name']); ?></span><?php endif; ?>
						<?php if (!empty($supplier['contact_person_number'])): ?><span><?php echo htmlspecialchars((string)$supplier['contact_person_number']); ?></span><?php endif; ?>
					</div>
					<div class="po-party-address"><?php echo htmlspecialchars($addr($supplier)); ?></div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="card po-lines-card mb-2">
	<div class="card-body">
		<?php
			$sections = (isset($warehouse_sections) && is_array($warehouse_sections) && count($warehouse_sections) > 1)
				? $warehouse_sections
				: array(array('warehouse' => NULL, 'items' => $items));
			$sr = 1;
			if (empty($items)):
		?>
			<div class="text-center text-muted py-3">No lines</div>
		<?php else: foreach ($sections as $section):
			if (!empty($section['warehouse'])):
		?>
			<div class="po-wh-section-head">
				<span class="po-group-kicker">Deliver to</span>
				<strong><?php echo htmlspecialchars((string)$section['warehouse']['warehouse_name']); ?></strong>
				<span class="text-muted small"><?php echo htmlspecialchars($addr($section['warehouse'])); ?></span>
			</div>
		<?php
			endif;
			$school_pack = purchase_school_line_groups($section['items']);
			$school_grouped = !empty($school_pack['grouped']);
			$render_groups = $school_grouped ? $school_pack['groups'] : array(array('school_name' => '', 'lines' => $section['items']));
			foreach ($render_groups as $group):
		?>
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
								<th class="text-end">Pending</th>
								<th class="text-end">Rate</th>
								<th class="text-end">Disc</th>
								<th class="text-end">Taxable</th>
								<th class="text-end">GST %</th>
								<th class="text-end">GST Amt</th>
								<th class="text-end">Total</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($group['lines'] as $line):
								$ordered = (float)$line['qty'];
								$received = isset($line['qty_received']) ? (float)$line['qty_received'] : 0;
								$pending = isset($line['qty_pending']) ? (float)$line['qty_pending'] : max(0, $ordered - $received);
								$gstPct = isset($line['gst_percent']) ? (float)$line['gst_percent'] : 0;
								$gstAmt = isset($line['gst_amount']) ? (float)$line['gst_amount'] : 0;
							?>
							<tr>
								<td><?php echo $sr++; ?></td>
								<td><?php echo htmlspecialchars((string)$line['product_name']); ?></td>
								<?php if (!$school_grouped): ?>
									<td><?php echo htmlspecialchars((string)(!empty($line['school_name']) ? $line['school_name'] : '-')); ?></td>
								<?php endif; ?>
								<td><?php echo htmlspecialchars((string)($line['hsn'] ?: '-')); ?></td>
								<td class="text-end"><?php echo $fmtQty($ordered); ?></td>
								<td class="text-end text-success fw-semibold"><?php echo $fmtQty($received); ?></td>
								<td class="text-end <?php echo $pending > 0 ? 'text-warning fw-semibold' : 'text-muted'; ?>"><?php echo $fmtQty($pending); ?></td>
								<td class="text-end"><?php echo $fmt($line['rate']); ?></td>
								<td class="text-end"><?php echo $fmt(isset($line['discount']) ? $line['discount'] : 0); ?></td>
								<td class="text-end"><?php echo $fmt($line['taxable_amount']); ?></td>
								<td class="text-end"><?php echo $fmtGstPct($gstPct); ?></td>
								<td class="text-end"><?php echo $gstAmt > 0 ? $fmt($gstAmt) : '₹0.00'; ?></td>
								<td class="text-end fw-semibold"><?php echo $fmt($line['line_total']); ?></td>
							</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		<?php endforeach; endforeach; endif; ?>

		<div class="po-close-split">
			<div class="po-notes">
				<div class="form-label">Narration (PO)</div>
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
							<td class="po-item">Basic</td>
							<td class="po-detail"></td>
							<td class="po-amt"><?php echo $fmt($item['basic_amount']); ?></td>
						</tr>
						<tr>
							<td class="po-item">Discount</td>
							<td class="po-detail"><?php echo number_format((float)$item['discount_percent'], 2); ?>%</td>
							<td class="po-amt"><?php echo $fmt($item['discount_amount']); ?></td>
						</tr>
						<tr>
							<td class="po-item">Taxable</td>
							<td class="po-detail"></td>
							<td class="po-amt"><?php echo $fmt($item['taxable_amount']); ?></td>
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
							<td class="po-amt"><?php echo $fmt($gst_total); ?></td>
						</tr>
						<tr>
							<td class="po-item">Other charges</td>
							<td class="po-detail"><?php echo htmlspecialchars((string)($item['other_charges_desc'] ?: '—')); ?></td>
							<td class="po-amt"><?php echo $fmt($item['other_charges_amount']); ?></td>
						</tr>
						<tr>
							<td class="po-item">Round off</td>
							<td class="po-detail"><?php echo !empty($item['apply_round_off']) ? 'Applied' : '—'; ?></td>
							<td class="po-amt"><?php echo $fmt($item['round_off']); ?></td>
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

<?php $this->load->view('vendor/purchase_in/_activity_panel', array('activity_logs' => isset($activity_logs) ? $activity_logs : array(), 'activity_title' => 'Purchase order log')); ?>
</div>
