<?php
$total_orders = isset($sales_summary['order_count']) ? (int)$sales_summary['order_count'] : 0;
$total_revenue = isset($sales_summary['total_revenue']) ? (float)$sales_summary['total_revenue'] : 0;
$avg_order_value = isset($sales_summary['avg_order_value']) ? (float)$sales_summary['avg_order_value'] : 0;
$await_count = isset($online_awaiting['order_count']) ? (int)$online_awaiting['order_count'] : 0;
$await_amt = isset($online_awaiting['total_amount']) ? (float)$online_awaiting['total_amount'] : 0;

$pos_orders = 0; $pos_rev = 0; $web_orders = 0; $web_rev = 0;
if (!empty($sales_by_source)) {
	foreach ($sales_by_source as $row) {
		$ch = isset($row['channel']) ? $row['channel'] : '';
		if ($ch === 'POS') {
			$pos_orders = (int)$row['order_count'];
			$pos_rev = (float)$row['total_revenue'];
		} elseif ($ch === 'Website') {
			$web_orders = (int)$row['order_count'];
			$web_rev = (float)$row['total_revenue'];
		}
	}
}

$export_params = 'preset=' . urlencode($preset);
if ($preset === 'custom' && !empty($date_from) && !empty($date_to)) {
	$export_params .= '&from=' . urlencode($date_from) . '&to=' . urlencode($date_to);
}
$export_params .= '&school=' . urlencode($filters['school_id'] ?? '')
	. '&state=' . urlencode($filters['state'] ?? '')
	. '&city=' . urlencode($filters['city'] ?? '')
	. '&order_type=' . urlencode($filters['order_type'] ?? '')
	. '&source=' . urlencode($filters['source'] ?? '');

$search_url = base_url('search');
$params = array();
if (!empty($date_from)) $params[] = 'date_from=' . urlencode($date_from);
if (!empty($date_to)) $params[] = 'date_to=' . urlencode($date_to);
if (!empty($filters['school_id'])) $params[] = 'school_id=' . urlencode($filters['school_id']);
if (!empty($filters['state'])) $params[] = 'state=' . urlencode($filters['state']);
if (!empty($filters['city'])) $params[] = 'city=' . urlencode($filters['city']);
if (!empty($filters['order_type'])) $params[] = 'order_type=' . urlencode($filters['order_type']);
if (!empty($params)) $search_url .= '?' . implode('&', $params);

$presets = array(
	'today' => 'Today',
	'yesterday' => 'Yesterday',
	'this_week' => 'This Week',
	'last_week' => 'Last Week',
	'this_month' => 'This Month',
	'last_month' => 'Last Month',
	'this_quarter' => 'This Quarter',
	'this_year' => 'This Year',
	'custom' => 'Custom'
);
$is_custom = ($preset === 'custom');
$money = function ($n) {
	return '₹' . number_format((float)$n, 2);
};
?>
<style>
.report-preset-tab {
	padding: 8px 14px;
	background: transparent;
	border: 0;
	border-bottom: 2px solid transparent;
	color: #64748b;
	font-size: 13px;
	font-weight: 500;
	cursor: pointer;
}
.report-preset-tab:hover { color: #0f172a; }
.report-preset-tab.active {
	color: var(--bs-primary, #0d6efd);
	border-bottom-color: var(--bs-primary, #0d6efd);
}
.report-table th { font-weight: 600; white-space: nowrap; font-size: 12px; }
.report-table td { vertical-align: middle; font-size: 13px; }
.currency { font-variant-numeric: tabular-nums; font-weight: 600; }
.erp-kpi-card .erp-kpi-value.is-money { font-size: 1.05rem; }
.report-section-title {
	font-size: 13px;
	font-weight: 600;
	color: #64748b;
	text-transform: uppercase;
	letter-spacing: .04em;
	margin: 0 0 12px;
}
</style>

<div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-3">
	<div>
		<h6 class="mb-1">Reports</h6>
		<p class="text-muted mb-0 fs-13">Paid sales for <?php echo htmlspecialchars($date_from); ?> → <?php echo htmlspecialchars($date_to); ?></p>
	</div>
	<a href="<?php echo base_url('reports/stock-ledger'); ?>" class="btn btn-outline-primary btn-sm">
		<i class="isax isax-box-1 me-1"></i> Stock ledger
	</a>
</div>

<!-- Period + filters -->
<div class="card mb-3">
	<div class="card-body py-2 px-3">
		<form method="get" action="<?php echo base_url('reports'); ?>" id="reportFiltersForm">
			<input type="hidden" name="preset" id="presetInput" value="<?php echo htmlspecialchars($preset); ?>">
			<div class="d-flex flex-wrap gap-1 align-items-center border-bottom pb-2 mb-2">
				<?php foreach ($presets as $val => $label): ?>
				<button type="button" class="report-preset-tab preset-btn <?php echo ($preset === $val) ? 'active' : ''; ?>" data-preset="<?php echo htmlspecialchars($val); ?>"><?php echo htmlspecialchars($label); ?></button>
				<?php endforeach; ?>
			</div>
			<div id="customDateRange" class="row g-2 mb-2 <?php echo $is_custom ? '' : 'd-none'; ?>">
				<div class="col-auto">
					<label class="form-label fs-12 mb-0">From</label>
					<input type="date" name="from" id="dateFrom" class="form-control form-control-sm" value="<?php echo $is_custom && !empty($date_from) ? htmlspecialchars($date_from) : ''; ?>">
				</div>
				<div class="col-auto">
					<label class="form-label fs-12 mb-0">To</label>
					<input type="date" name="to" id="dateTo" class="form-control form-control-sm" value="<?php echo $is_custom && !empty($date_to) ? htmlspecialchars($date_to) : ''; ?>">
				</div>
			</div>
			<div class="row g-2 align-items-end">
				<div class="col-6 col-md-2">
					<label class="form-label fs-12 mb-0">Channel</label>
					<select name="source" class="form-select form-select-sm">
						<option value="">All (POS + Web)</option>
						<option value="pos" <?php echo (isset($filters['source']) && $filters['source'] === 'pos') ? 'selected' : ''; ?>>POS only</option>
						<option value="web" <?php echo (isset($filters['source']) && $filters['source'] === 'web') ? 'selected' : ''; ?>>Website only</option>
					</select>
				</div>
				<?php if (!empty($schools)): ?>
				<div class="col-6 col-md-2">
					<label class="form-label fs-12 mb-0">School</label>
					<select name="school" class="form-select form-select-sm">
						<option value="">All</option>
						<?php foreach ($schools as $s): ?>
						<option value="<?php echo (int)$s['id']; ?>" <?php echo (isset($filters['school_id']) && $filters['school_id'] == $s['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($s['school_name']); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<?php endif; ?>
				<?php if (!empty($states)): ?>
				<div class="col-6 col-md-2">
					<label class="form-label fs-12 mb-0">State</label>
					<select name="state" class="form-select form-select-sm">
						<option value="">All</option>
						<?php foreach ($states as $st): ?>
						<option value="<?php echo htmlspecialchars($st['name']); ?>" <?php echo (isset($filters['state']) && $filters['state'] == $st['name']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($st['name']); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<?php endif; ?>
				<?php if (!empty($cities)): ?>
				<div class="col-6 col-md-2">
					<label class="form-label fs-12 mb-0">City</label>
					<select name="city" class="form-select form-select-sm">
						<option value="">All</option>
						<?php foreach ($cities as $c): ?>
						<option value="<?php echo htmlspecialchars($c['name']); ?>" <?php echo (isset($filters['city']) && $filters['city'] == $c['name']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['name']); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<?php endif; ?>
				<div class="col-6 col-md-2">
					<label class="form-label fs-12 mb-0">Type</label>
					<select name="order_type" class="form-select form-select-sm">
						<option value="">All</option>
						<option value="bookset" <?php echo (isset($filters['order_type']) && $filters['order_type'] === 'bookset') ? 'selected' : ''; ?>>Bookset</option>
						<option value="individual" <?php echo (isset($filters['order_type']) && $filters['order_type'] === 'individual') ? 'selected' : ''; ?>>Individual</option>
						<option value="uniform" <?php echo (isset($filters['order_type']) && $filters['order_type'] === 'uniform') ? 'selected' : ''; ?>>Uniform</option>
					</select>
				</div>
				<div class="col-auto d-flex gap-2">
					<button type="submit" class="btn btn-primary btn-sm"><i class="isax isax-filter me-1"></i>Apply</button>
					<a href="<?php echo base_url('reports'); ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
				</div>
			</div>
		</form>
	</div>
</div>

<!-- KPI strip -->
<div class="erp-kpi-row mb-3">
	<a href="<?php echo htmlspecialchars($search_url); ?>" class="erp-kpi-card is-blue">
		<div class="erp-kpi-copy">
			<div class="erp-kpi-label">Paid orders</div>
			<div class="erp-kpi-value"><?php echo number_format($total_orders); ?></div>
		</div>
		<span class="erp-kpi-icon" aria-hidden="true"><i class="isax isax-shopping-cart"></i></span>
	</a>
	<div class="erp-kpi-card is-green">
		<div class="erp-kpi-copy">
			<div class="erp-kpi-label">Revenue</div>
			<div class="erp-kpi-value is-money"><?php echo $money($total_revenue); ?></div>
		</div>
		<span class="erp-kpi-icon" aria-hidden="true"><i class="isax isax-dollar-circle"></i></span>
	</div>
	<div class="erp-kpi-card is-purple">
		<div class="erp-kpi-copy">
			<div class="erp-kpi-label">Avg order</div>
			<div class="erp-kpi-value is-money"><?php echo $money($avg_order_value); ?></div>
		</div>
		<span class="erp-kpi-icon" aria-hidden="true"><i class="isax isax-chart-2"></i></span>
	</div>
	<div class="erp-kpi-card is-amber">
		<div class="erp-kpi-copy">
			<div class="erp-kpi-label">Online awaiting</div>
			<div class="erp-kpi-value"><?php echo number_format($await_count); ?></div>
			<div class="fs-12 text-muted"><?php echo $await_count ? $money($await_amt) . ' not in revenue' : 'None'; ?></div>
		</div>
		<span class="erp-kpi-icon" aria-hidden="true"><i class="isax isax-card"></i></span>
	</div>
</div>

<div class="row g-3 mb-3">
	<div class="col-md-6 col-xl-3">
		<div class="card h-100">
			<div class="card-body py-3">
				<div class="fs-12 text-muted mb-1">POS</div>
				<div class="fw-semibold"><?php echo number_format($pos_orders); ?> orders</div>
				<div class="currency text-success"><?php echo $money($pos_rev); ?></div>
			</div>
		</div>
	</div>
	<div class="col-md-6 col-xl-3">
		<div class="card h-100">
			<div class="card-body py-3">
				<div class="fs-12 text-muted mb-1">Website</div>
				<div class="fw-semibold"><?php echo number_format($web_orders); ?> orders</div>
				<div class="currency text-success"><?php echo $money($web_rev); ?></div>
			</div>
		</div>
	</div>
	<div class="col-md-12 col-xl-6">
		<div class="card h-100">
			<div class="card-body py-3 d-flex flex-wrap gap-3 align-items-center">
				<div class="fs-12 text-muted me-1">Quick export</div>
				<a href="<?php echo base_url('reports/export/sales'); ?>?<?php echo $export_params; ?>" class="btn btn-sm btn-outline-primary">By type</a>
				<a href="<?php echo base_url('reports/export/delivery'); ?>?<?php echo $export_params; ?>" class="btn btn-sm btn-outline-primary">Courier</a>
				<a href="<?php echo base_url('reports/export/school'); ?>?<?php echo $export_params; ?>" class="btn btn-sm btn-outline-primary">School</a>
				<a href="<?php echo base_url('reports/export/gst'); ?>?<?php echo $export_params; ?>" class="btn btn-sm btn-outline-primary">GST CSV</a>
			</div>
		</div>
	</div>
</div>

<!-- Chart + type -->
<div class="row g-3 mb-3">
	<div class="col-lg-8">
		<div class="card h-100">
			<div class="card-header py-2 d-flex justify-content-between align-items-center">
				<h6 class="mb-0 fs-14">Revenue trend</h6>
				<span class="fs-12 text-muted">Paid only</span>
			</div>
			<div class="card-body">
				<?php if (!empty($sales_trend)): ?>
				<div id="revenueChart" style="min-height: 260px;"></div>
				<?php else: ?>
				<p class="text-muted text-center py-5 mb-0">No paid sales in this period</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<div class="col-lg-4">
		<div class="card h-100">
			<div class="card-header py-2 d-flex justify-content-between align-items-center">
				<h6 class="mb-0 fs-14">By type</h6>
				<a href="<?php echo base_url('reports/export/sales'); ?>?<?php echo $export_params; ?>" class="btn btn-sm btn-link py-0">Export</a>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover report-table mb-0">
						<thead class="table-light"><tr><th>Type</th><th class="text-end">Orders</th><th class="text-end">Revenue</th></tr></thead>
						<tbody>
						<?php if (!empty($orders_by_type)): foreach ($orders_by_type as $row): ?>
							<tr>
								<td><?php echo htmlspecialchars(ucfirst($row['order_type'])); ?></td>
								<td class="text-end"><?php echo number_format($row['order_count']); ?></td>
								<td class="text-end currency"><?php echo $money($row['total_revenue']); ?></td>
							</tr>
						<?php endforeach; else: ?>
							<tr><td colspan="3" class="text-center text-muted py-4">No data</td></tr>
						<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Breakdowns from recent POS / gateway / delivery work -->
<p class="report-section-title">Channel breakdowns</p>
<div class="row g-3 mb-3">
	<div class="col-lg-4">
		<div class="card h-100">
			<div class="card-header py-2"><h6 class="mb-0 fs-14">Payment method</h6></div>
			<div class="card-body p-0">
				<table class="table table-hover report-table mb-0">
					<thead class="table-light"><tr><th>Method</th><th class="text-end">Orders</th><th class="text-end">Revenue</th></tr></thead>
					<tbody>
					<?php if (!empty($sales_by_payment)): foreach ($sales_by_payment as $row): ?>
						<tr>
							<td><?php echo htmlspecialchars($row['payment_label']); ?></td>
							<td class="text-end"><?php echo number_format($row['order_count']); ?></td>
							<td class="text-end currency"><?php echo $money($row['total_revenue']); ?></td>
						</tr>
					<?php endforeach; else: ?>
						<tr><td colspan="3" class="text-center text-muted py-3">No data</td></tr>
					<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
	<div class="col-lg-4">
		<div class="card h-100">
			<div class="card-header py-2"><h6 class="mb-0 fs-14">Delivery place</h6></div>
			<div class="card-body p-0">
				<table class="table table-hover report-table mb-0">
					<thead class="table-light"><tr><th>Place</th><th class="text-end">Orders</th><th class="text-end">Revenue</th></tr></thead>
					<tbody>
					<?php if (!empty($orders_by_delivery_place)): foreach ($orders_by_delivery_place as $row): ?>
						<tr>
							<td><?php echo htmlspecialchars($row['delivery_place']); ?></td>
							<td class="text-end"><?php echo number_format($row['order_count']); ?></td>
							<td class="text-end currency"><?php echo $money($row['total_revenue']); ?></td>
						</tr>
					<?php endforeach; else: ?>
						<tr><td colspan="3" class="text-center text-muted py-3">No data</td></tr>
					<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
	<div class="col-lg-4">
		<div class="card h-100">
			<div class="card-header py-2 d-flex justify-content-between">
				<h6 class="mb-0 fs-14">Courier</h6>
				<a href="<?php echo base_url('reports/export/delivery'); ?>?<?php echo $export_params; ?>" class="btn btn-sm btn-link py-0">Export</a>
			</div>
			<div class="card-body p-0">
				<table class="table table-hover report-table mb-0">
					<thead class="table-light"><tr><th>Courier</th><th class="text-end">Orders</th><th class="text-end">Delivered</th></tr></thead>
					<tbody>
					<?php if (!empty($delivery_performance)): foreach ($delivery_performance as $row): ?>
						<tr>
							<td><?php echo htmlspecialchars($row['courier_name']); ?></td>
							<td class="text-end"><?php echo number_format($row['order_count']); ?></td>
							<td class="text-end text-success"><?php echo number_format($row['delivered_count']); ?></td>
						</tr>
					<?php endforeach; else: ?>
						<tr><td colspan="3" class="text-center text-muted py-3">No data</td></tr>
					<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<?php if (!empty($has_bookset)): ?>
<div class="card mb-3">
	<div class="card-header py-2 d-flex justify-content-between align-items-center">
		<h6 class="mb-0 fs-14">Orders by school</h6>
		<a href="<?php echo base_url('reports/export/school'); ?>?<?php echo $export_params; ?>" class="btn btn-sm btn-link py-0">Export</a>
	</div>
	<div class="card-body p-0">
		<table class="table table-hover report-table mb-0">
			<thead class="table-light"><tr><th>School</th><th class="text-end">Orders</th><th class="text-end">Revenue</th></tr></thead>
			<tbody>
			<?php if (!empty($orders_by_school)): foreach ($orders_by_school as $row): ?>
				<tr>
					<td><?php echo htmlspecialchars($row['school_name'] ?: 'Unknown'); ?></td>
					<td class="text-end"><?php echo number_format($row['order_count']); ?></td>
					<td class="text-end currency"><?php echo $money($row['total_revenue']); ?></td>
				</tr>
			<?php endforeach; else: ?>
				<tr><td colspan="3" class="text-center text-muted py-4">No school-wise paid orders</td></tr>
			<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>
<?php endif; ?>

<div class="row g-3 mb-3">
	<div class="col-lg-6">
		<div class="card h-100">
			<div class="card-header py-2"><h6 class="mb-0 fs-14">By state</h6></div>
			<div class="card-body p-0">
				<table class="table table-hover report-table mb-0">
					<thead class="table-light"><tr><th>State</th><th class="text-end">Orders</th><th class="text-end">Revenue</th></tr></thead>
					<tbody>
					<?php if (!empty($orders_by_location)): foreach ($orders_by_location as $row): ?>
						<tr>
							<td><?php echo htmlspecialchars($row['location_name']); ?></td>
							<td class="text-end"><?php echo number_format($row['order_count']); ?></td>
							<td class="text-end currency"><?php echo $money($row['total_revenue']); ?></td>
						</tr>
					<?php endforeach; else: ?>
						<tr><td colspan="3" class="text-center text-muted py-3">No data</td></tr>
					<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
	<div class="col-lg-6">
		<div class="card h-100">
			<div class="card-header py-2"><h6 class="mb-0 fs-14">By city</h6></div>
			<div class="card-body p-0">
				<table class="table table-hover report-table mb-0">
					<thead class="table-light"><tr><th>City</th><th class="text-end">Orders</th><th class="text-end">Revenue</th></tr></thead>
					<tbody>
					<?php if (!empty($orders_by_city)): foreach (array_slice($orders_by_city, 0, 15) as $row): ?>
						<tr>
							<td><?php echo htmlspecialchars($row['location_name']); ?></td>
							<td class="text-end"><?php echo number_format($row['order_count']); ?></td>
							<td class="text-end currency"><?php echo $money($row['total_revenue']); ?></td>
						</tr>
					<?php endforeach; else: ?>
						<tr><td colspan="3" class="text-center text-muted py-3">No data</td></tr>
					<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<div class="card mb-3">
	<div class="card-header py-2 d-flex justify-content-between align-items-center">
		<h6 class="mb-0 fs-14">GST</h6>
		<a href="<?php echo base_url('reports/export/gst'); ?>?<?php echo $export_params; ?>" class="btn btn-sm btn-outline-primary">Export CSV</a>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive" style="max-height: 360px;">
			<table class="table table-hover report-table mb-0">
				<thead class="table-light sticky-top">
					<tr>
						<th>Date</th><th>Order</th><th>Customer</th><th>HSN</th>
						<th class="text-center">Rate</th>
						<th class="text-end">Taxable</th>
						<th class="text-end">CGST</th><th class="text-end">SGST</th><th class="text-end">IGST</th>
						<th class="text-end">Tax</th><th class="text-end">Total</th>
					</tr>
				</thead>
				<tbody>
				<?php if (!empty($gst_report)): foreach ($gst_report as $row): ?>
					<tr>
						<td><?php echo date('d-m-Y', strtotime($row['order_date'])); ?></td>
						<td><?php echo htmlspecialchars($row['order_unique_id']); ?></td>
						<td><?php echo htmlspecialchars($row['customer_name']); ?></td>
						<td><?php echo htmlspecialchars($row['hsn'] ?: '-'); ?></td>
						<td class="text-center"><?php echo (float)$row['tax_rate']; ?>%</td>
						<td class="text-end currency"><?php echo $money($row['taxable_value']); ?></td>
						<td class="text-end currency"><?php echo $money($row['cgst_amt']); ?></td>
						<td class="text-end currency"><?php echo $money($row['sgst_amt']); ?></td>
						<td class="text-end currency"><?php echo $money($row['igst_amt']); ?></td>
						<td class="text-end currency"><?php echo $money($row['total_tax']); ?></td>
						<td class="text-end currency"><?php echo $money($row['total_amount']); ?></td>
					</tr>
				<?php endforeach; else: ?>
					<tr><td colspan="11" class="text-center text-muted py-4">No GST rows for this period</td></tr>
				<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var presetBtns = document.querySelectorAll('.preset-btn');
	var presetInput = document.getElementById('presetInput');
	var customDateRange = document.getElementById('customDateRange');
	var dateFrom = document.getElementById('dateFrom');
	var dateTo = document.getElementById('dateTo');
	var form = document.getElementById('reportFiltersForm');

	presetBtns.forEach(function(btn) {
		btn.addEventListener('click', function() {
			var preset = this.getAttribute('data-preset');
			presetInput.value = preset;
			if (preset === 'custom') {
				presetBtns.forEach(function(b) { b.classList.remove('active'); });
				this.classList.add('active');
				customDateRange.classList.remove('d-none');
				dateFrom.removeAttribute('disabled');
				dateTo.removeAttribute('disabled');
				dateFrom.setAttribute('name', 'from');
				dateTo.setAttribute('name', 'to');
				if (!dateFrom.value || !dateTo.value) {
					var today = new Date();
					dateTo.value = today.toISOString().split('T')[0];
					dateFrom.value = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().split('T')[0];
				}
			} else {
				customDateRange.classList.add('d-none');
				dateFrom.setAttribute('disabled', 'disabled');
				dateTo.setAttribute('disabled', 'disabled');
				dateFrom.removeAttribute('name');
				dateTo.removeAttribute('name');
				form.submit();
			}
		});
	});

	if (presetInput.value === 'custom') {
		dateFrom.setAttribute('name', 'from');
		dateTo.setAttribute('name', 'to');
	} else {
		dateFrom.setAttribute('disabled', 'disabled');
		dateTo.setAttribute('disabled', 'disabled');
		dateFrom.removeAttribute('name');
		dateTo.removeAttribute('name');
	}

	form.addEventListener('submit', function(e) {
		if (presetInput.value === 'custom') {
			dateFrom.removeAttribute('disabled');
			dateTo.removeAttribute('disabled');
			if (!dateFrom.value || !dateTo.value) {
				e.preventDefault();
				alert('Please select From and To dates for Custom range.');
			}
		}
	});
});
</script>

<?php if (!empty($sales_trend)): ?>
<script src="<?php echo base_url('assets/template/plugins/apexchart/apexcharts.min.js'); ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
	var trendData = <?php echo json_encode($sales_trend); ?>;
	var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
	var categories = trendData.map(function(d) {
		var p = d.period || '';
		if (p.length === 10) {
			var parts = p.split('-');
			return parts[2] + ' ' + (months[parseInt(parts[1],10)-1] || '');
		}
		if (p.length === 7) {
			var parts = p.split('-');
			return (months[parseInt(parts[1],10)-1] || '') + ' ' + parts[0];
		}
		return p;
	});
	var revenueData = trendData.map(function(d) { return parseFloat(d.total_revenue) || 0; });
	var chartEl = document.getElementById('revenueChart');
	if (chartEl && typeof ApexCharts !== 'undefined') {
		new ApexCharts(chartEl, {
			series: [{ name: 'Revenue (₹)', data: revenueData }],
			chart: { type: 'bar', height: 260, toolbar: { show: false } },
			plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
			colors: ['#16A34A'],
			xaxis: { categories: categories, labels: { rotate: -35, style: { fontSize: '11px' } } },
			yaxis: {
				labels: { formatter: function(v) { return '₹' + (v >= 1000 ? (v/1000).toFixed(1) + 'k' : Math.round(v)); } }
			},
			tooltip: { y: { formatter: function(val) { return '₹' + Number(val).toLocaleString('en-IN', { minimumFractionDigits: 2 }); } } },
			dataLabels: { enabled: false },
			grid: { strokeDashArray: 3 }
		}).render();
	}
});
</script>
<?php endif; ?>
