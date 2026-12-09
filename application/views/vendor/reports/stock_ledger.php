<div class="content">
	<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
		<div>
			<h4 class="mb-1">Stock &amp; Bookset Movement Ledger</h4>
			<p class="text-muted mb-0" style="font-size: 0.86rem;">
				Showing continuous stock opening, inward, sold, adjustments, and closing balances for
				<strong><?php echo htmlspecialchars($date_from); ?></strong> to <strong><?php echo htmlspecialchars($date_to); ?></strong>
				(<?php echo !empty($active_period['label']) ? htmlspecialchars($active_period['label']) : ''; ?>).
			</p>
		</div>
		<div class="d-flex gap-2">
			<a href="<?php echo base_url('reports'); ?>" class="btn btn-outline-secondary btn-sm">&larr; Back to Reports</a>
			<a href="<?php echo base_url('reports/stock-ledger?month=' . urlencode($selected_month) . '&item_type=' . urlencode($item_type) . '&export=csv'); ?>" class="btn btn-success btn-sm">
				<i class="fas fa-file-csv me-1"></i> Export Stock CSV
			</a>
		</div>
	</div>

	<form method="get" action="<?php echo base_url('reports/stock-ledger'); ?>" class="card mb-3">
		<div class="card-body py-3">
			<div class="row g-2 align-items-end">
				<div class="col-md-4">
					<label class="form-label small fw-semibold">Period / Month</label>
					<select name="month" class="form-select form-select-sm">
						<option value="">Full Accounting Year (<?php echo !empty($active_period['label']) ? htmlspecialchars($active_period['label']) : 'All'; ?>)</option>
						<?php foreach ($months as $ym => $mlabel): ?>
							<option value="<?php echo htmlspecialchars($ym); ?>" <?php echo $selected_month === $ym ? 'selected' : ''; ?>><?php echo htmlspecialchars($mlabel); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-4">
					<label class="form-label small fw-semibold">Item Type</label>
					<select name="item_type" class="form-select form-select-sm">
						<option value="">All Stock Types</option>
						<?php foreach (array('textbook' => 'Textbook', 'notebook' => 'Notebook', 'stationery' => 'Stationery', 'uniform' => 'Uniform', 'shoe' => 'Shoe', 'individual' => 'Individual') as $k => $lbl): ?>
							<option value="<?php echo $k; ?>" <?php echo $item_type === $k ? 'selected' : ''; ?>><?php echo $lbl; ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-4">
					<button type="submit" class="btn btn-primary btn-sm">Apply Filter</button>
				</div>
			</div>
		</div>
	</form>

	<!-- Product Stock Opening / Closing Ledger -->
	<div class="card mb-4">
		<div class="card-header d-flex align-items-center justify-content-between">
			<h5 class="mb-0">Product Stock Ledger (Opening &rarr; Closing)</h5>
			<span class="badge bg-light text-dark"><?php echo count($stock_rows); ?> SKUs</span>
		</div>
		<div class="card-body p-0">
			<div class="table-responsive">
				<table class="table table-sm table-hover align-middle mb-0">
					<thead>
						<tr>
							<th>Item Type</th>
							<th>Item ID</th>
							<th>Variation</th>
							<th class="text-end">Opening</th>
							<th class="text-end text-success">Inward (+)</th>
							<th class="text-end text-danger">Sold (-)</th>
							<th class="text-end">Adjustments</th>
							<th class="text-end fw-bold">Closing</th>
						</tr>
					</thead>
					<tbody>
						<?php if (empty($stock_rows)): ?>
							<tr><td colspan="8" class="text-center text-muted py-4">No stock movement records found for this period.</td></tr>
						<?php else: ?>
							<?php foreach ($stock_rows as $r): ?>
								<tr>
									<td><span class="badge bg-light text-dark"><?php echo htmlspecialchars(ucfirst($r['item_type'])); ?></span></td>
									<td>#<?php echo (int)$r['item_ref_id']; ?></td>
									<td><?php echo $r['variation_key'] !== '' ? htmlspecialchars($r['variation_key']) : '-'; ?></td>
									<td class="text-end"><?php echo number_format((float)$r['opening_qty'], 2); ?></td>
									<td class="text-end text-success"><?php echo number_format((float)$r['inward_qty'], 2); ?></td>
									<td class="text-end text-danger"><?php echo number_format((float)$r['sold_qty'], 2); ?></td>
									<td class="text-end"><?php echo number_format((float)$r['adjust_qty'], 2); ?></td>
									<td class="text-end fw-bold"><?php echo number_format((float)$r['closing_qty'], 2); ?></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<!-- Month-wise Bookset Sales Breakdown -->
	<div class="card">
		<div class="card-header d-flex align-items-center justify-content-between">
			<h5 class="mb-0">Month-wise Bookset Sales Breakdown</h5>
			<span class="badge bg-light text-dark"><?php echo count($bookset_rows); ?> rows</span>
		</div>
		<div class="card-body p-0">
			<div class="table-responsive">
				<table class="table table-sm table-hover align-middle mb-0">
					<thead>
						<tr>
							<th>Month</th>
							<th>School</th>
							<th class="text-end">Orders</th>
							<th class="text-end">Bookset Units Sold</th>
							<th class="text-end">Revenue (₹)</th>
						</tr>
					</thead>
					<tbody>
						<?php if (empty($bookset_rows)): ?>
							<tr><td colspan="5" class="text-center text-muted py-4">No bookset sales found for this period.</td></tr>
						<?php else: ?>
							<?php foreach ($bookset_rows as $br): ?>
								<tr>
									<td><?php echo htmlspecialchars(date('M Y', strtotime($br['ym'] . '-01'))); ?></td>
									<td><?php echo htmlspecialchars($br['school_name']); ?></td>
									<td class="text-end"><?php echo (int)$br['orders_count']; ?></td>
									<td class="text-end fw-semibold"><?php echo (int)$br['units_sold']; ?></td>
									<td class="text-end">₹<?php echo number_format((float)$br['revenue'], 2); ?></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
