<?php
$items = isset($items) && is_array($items) ? $items : array();
$filters = isset($filters) && is_array($filters) ? $filters : array();
$total_items = isset($total_items) ? (int)$total_items : count($items);

$type_badge = function ($label) {
	$l = strtolower((string)$label);
	if ($l === 'place order only') return 'erp-badge erp-badge-blue';
	if ($l === 'pay now') return 'erp-badge erp-badge-amber';
	if ($l === 'delivery + pay now') return 'erp-badge erp-badge-green';
	return 'erp-badge erp-badge-gray';
};
$pay_badge = function ($status) {
	$s = strtolower((string)$status);
	if ($s === 'paid' || $s === 'success' || $s === 'completed') return 'erp-badge erp-badge-green';
	if ($s === 'pending' || $s === 'unpaid') return 'erp-badge erp-badge-amber';
	if ($s === 'failed' || $s === 'cancelled' || $s === 'canceled') return 'erp-badge erp-badge-red';
	return 'erp-badge erp-badge-gray';
};
$delivery_status_label = function ($status) {
	$map = array(
		1 => 'Pending',
		2 => 'Processing',
		3 => 'Out for delivery',
		4 => 'Delivered',
		5 => 'Cancelled',
		6 => 'Ready to ship'
	);
	$code = (int)$status;
	return isset($map[$code]) ? $map[$code] : '—';
};
$delivery_status_badge = function ($status) {
	$code = (int)$status;
	if ($code === 4) return 'erp-badge erp-badge-green';
	if ($code === 3 || $code === 6) return 'erp-badge erp-badge-blue';
	if ($code === 2) return 'erp-badge erp-badge-amber';
	if ($code === 5) return 'erp-badge erp-badge-red';
	return 'erp-badge erp-badge-gray';
};
$delivery_where_label = function ($row) {
	$type = strtolower((string)(isset($row['delivery_type']) ? $row['delivery_type'] : ''));
	$school = !empty($row['is_deliver_at_school']);
	$remark = strtolower((string)(isset($row['remark']) ? $row['remark'] : ''));
	if ($type === 'school' || $school || strpos($remark, 'delivery=school') !== false) return 'At school';
	if ($type === 'pickup' || strpos($remark, 'delivery=store') !== false) return 'At store';
	if ($type === 'delivery' || strpos($remark, 'delivery=home') !== false) return 'At home';
	return '—';
};

$sales_extra = 0;
foreach (array('payment_method', 'delivery_status', 'delivery_where', 'date_from', 'date_to') as $ek) {
	if (!empty($filters[$ek])) $sales_extra++;
}
$reset_url = base_url('pos-books/sales');

ob_start();
?>
<a href="<?php echo base_url('pos-books'); ?>" class="btn btn-primary btn-sm">
	<i class="isax isax-shop me-1"></i>Open Counter
</a>
<?php
$sales_actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'POS Books Sales',
	'subtitle' => 'Home · POS for Books · Sales',
	'back_url' => base_url('pos-books'),
	'actions_html' => $sales_actions
));
?>

<?php if ($this->session->flashdata('success')): ?>
	<div class="alert alert-success py-2"><?php echo htmlspecialchars((string)$this->session->flashdata('success')); ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
	<div class="alert alert-danger py-2"><?php echo htmlspecialchars((string)$this->session->flashdata('error')); ?></div>
<?php endif; ?>

<form method="get" action="<?php echo base_url('pos-books/sales'); ?>" class="erp-filter-bar <?php echo $sales_extra > 0 ? 'is-expanded' : ''; ?>">
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>" placeholder="Order #, customer, phone...">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Sale type</label>
			<select name="sale_type" class="form-select select">
				<option value="">All types</option>
				<option value="order_only" <?php echo (isset($filters['sale_type']) && $filters['sale_type'] === 'order_only') ? 'selected' : ''; ?>>Place order only</option>
				<option value="order_pay" <?php echo (isset($filters['sale_type']) && $filters['sale_type'] === 'order_pay') ? 'selected' : ''; ?>>Pay now</option>
				<option value="order_deliver_pay" <?php echo (isset($filters['sale_type']) && $filters['sale_type'] === 'order_deliver_pay') ? 'selected' : ''; ?>>Delivery + pay now</option>
				<option value="counter" <?php echo (isset($filters['sale_type']) && $filters['sale_type'] === 'counter') ? 'selected' : ''; ?>>Counter sale</option>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Payment status</label>
			<select name="payment_status" class="form-select">
				<option value="">All statuses</option>
				<option value="pending" <?php echo (isset($filters['payment_status']) && $filters['payment_status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
				<option value="paid" <?php echo (isset($filters['payment_status']) && $filters['payment_status'] === 'paid') ? 'selected' : ''; ?>>Paid</option>
				<option value="unpaid" <?php echo (isset($filters['payment_status']) && $filters['payment_status'] === 'unpaid') ? 'selected' : ''; ?>>Unpaid</option>
				<option value="failed" <?php echo (isset($filters['payment_status']) && $filters['payment_status'] === 'failed') ? 'selected' : ''; ?>>Failed</option>
			</select>
		</div>
		<div class="erp-filter-actions">
			<button type="button" class="erp-filter-more">
				<i class="isax isax-filter"></i>
				<span class="erp-filter-more-label"><?php echo $sales_extra > 0 ? 'Fewer filters' : 'More filters'; ?></span>
				<span class="erp-filter-badge <?php echo $sales_extra ? '' : 'is-zero'; ?>"><?php echo $sales_extra ?: ''; ?></span>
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
			<label class="erp-filter-label">Payment method</label>
			<select name="payment_method" class="form-select select">
				<option value="">All methods</option>
				<option value="cash" <?php echo (isset($filters['payment_method']) && $filters['payment_method'] === 'cash') ? 'selected' : ''; ?>>Cash</option>
				<option value="upi" <?php echo (isset($filters['payment_method']) && $filters['payment_method'] === 'upi') ? 'selected' : ''; ?>>UPI</option>
				<option value="card" <?php echo (isset($filters['payment_method']) && $filters['payment_method'] === 'card') ? 'selected' : ''; ?>>Card</option>
				<option value="other" <?php echo (isset($filters['payment_method']) && $filters['payment_method'] === 'other') ? 'selected' : ''; ?>>Other</option>
				<option value="pending" <?php echo (isset($filters['payment_method']) && $filters['payment_method'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Delivery status</label>
			<select name="delivery_status" class="form-select select">
				<option value="">All delivery statuses</option>
				<option value="pending" <?php echo (isset($filters['delivery_status']) && $filters['delivery_status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
				<option value="processing" <?php echo (isset($filters['delivery_status']) && $filters['delivery_status'] === 'processing') ? 'selected' : ''; ?>>Processing</option>
				<option value="ready" <?php echo (isset($filters['delivery_status']) && $filters['delivery_status'] === 'ready') ? 'selected' : ''; ?>>Ready to ship</option>
				<option value="out_for_delivery" <?php echo (isset($filters['delivery_status']) && $filters['delivery_status'] === 'out_for_delivery') ? 'selected' : ''; ?>>Out for delivery</option>
				<option value="delivered" <?php echo (isset($filters['delivery_status']) && $filters['delivery_status'] === 'delivered') ? 'selected' : ''; ?>>Delivered</option>
				<option value="cancelled" <?php echo (isset($filters['delivery_status']) && $filters['delivery_status'] === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Where delivery</label>
			<select name="delivery_where" class="form-select select">
				<option value="">All locations</option>
				<option value="school" <?php echo (isset($filters['delivery_where']) && $filters['delivery_where'] === 'school') ? 'selected' : ''; ?>>At school</option>
				<option value="store" <?php echo (isset($filters['delivery_where']) && $filters['delivery_where'] === 'store') ? 'selected' : ''; ?>>At store</option>
				<option value="home" <?php echo (isset($filters['delivery_where']) && $filters['delivery_where'] === 'home') ? 'selected' : ''; ?>>At home</option>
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
		<h6>POS Books Sales</h6>
		<div class="erp-table-meta"><?php echo (int)$total_items; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>#</th>
						<th>Order No</th>
						<th>Date</th>
						<th>Customer</th>
						<th>Type</th>
						<th>Where</th>
						<th>Delivery</th>
						<th>Payment</th>
						<th class="text-end">Amount</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($items)): ?>
						<?php $sr = 1; foreach ($items as $row):
							$remark = strtolower((string)(isset($row['remark']) ? $row['remark'] : ''));
							$mode_label = 'Counter sale';
							if (strpos($remark, 'order only') !== false) $mode_label = 'Place order only';
							elseif (strpos($remark, 'deliver later') !== false) $mode_label = 'Pay now';
							elseif (strpos($remark, 'order + deliver') !== false) $mode_label = 'Delivery + pay now';
							$pay_status = strtolower((string)(isset($row['payment_status']) ? $row['payment_status'] : ''));
							$pay_method = (string)(isset($row['payment_method']) ? $row['payment_method'] : '');
							$where_label = $delivery_where_label($row);
							$del_label = $delivery_status_label(isset($row['order_status']) ? $row['order_status'] : 0);
						?>
							<tr>
								<td class="text-nowrap"><?php echo $sr++; ?></td>
								<td class="text-nowrap"><span class="fw-semibold"><?php echo htmlspecialchars((string)$row['order_unique_id']); ?></span></td>
								<td class="text-nowrap"><?php echo !empty($row['order_date']) ? date('d M Y H:i', strtotime($row['order_date'])) : '-'; ?></td>
								<td>
									<?php echo htmlspecialchars((string)($row['user_name'] ?: 'Walk-in')); ?>
									<?php if (!empty($row['user_phone'])): ?>
										<div class="small text-muted"><?php echo htmlspecialchars((string)$row['user_phone']); ?></div>
									<?php endif; ?>
								</td>
								<td class="text-nowrap"><span class="<?php echo $type_badge($mode_label); ?>"><?php echo htmlspecialchars($mode_label); ?></span></td>
								<td class="text-nowrap"><?php echo htmlspecialchars($where_label); ?></td>
								<td class="text-nowrap"><span class="<?php echo $delivery_status_badge(isset($row['order_status']) ? $row['order_status'] : 0); ?>"><?php echo htmlspecialchars($del_label); ?></span></td>
								<td class="text-nowrap">
									<span class="text-capitalize"><?php echo htmlspecialchars($pay_method !== '' ? $pay_method : '-'); ?></span>
									<?php if ($pay_status !== ''): ?>
										<div class="mt-1"><span class="<?php echo $pay_badge($pay_status); ?> text-capitalize"><?php echo htmlspecialchars($pay_status); ?></span></div>
									<?php endif; ?>
								</td>
								<td class="text-end text-nowrap">₹<?php echo number_format((float)$row['payable_amt'], 2); ?></td>
								<td class="text-end text-nowrap">
									<div class="dropdown erp-row-actions d-inline-block">
										<button type="button" class="btn btn-sm erp-kebab-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Actions">
											<span class="erp-kebab-dots" aria-hidden="true"></span>
										</button>
										<ul class="dropdown-menu dropdown-menu-end shadow-sm">
											<li>
												<a class="dropdown-item" href="<?php echo base_url('orders/view/' . rawurlencode((string)$row['order_unique_id'])); ?>">
													<i class="isax isax-eye me-2"></i>View
												</a>
											</li>
											<?php
											$can_mark_pay = ($pay_status === 'pending' || $pay_status === 'failed' || $pay_status === 'unpaid'
												|| strtolower($pay_method) === 'pending');
											if ($can_mark_pay && !in_array($pay_status, array('success', 'paid', 'completed'), true)):
											?>
											<li>
												<a class="dropdown-item text-success" href="<?php echo base_url('pos-books?collect=' . rawurlencode((string)$row['order_unique_id'])); ?>">
													<i class="isax isax-money-recive me-2"></i>Mark Payment
												</a>
											</li>
											<?php endif; ?>
											<li>
												<a class="dropdown-item" href="<?php echo base_url('orders/download_invoice/' . rawurlencode((string)$row['order_unique_id'])); ?>" target="_blank">
													<i class="isax isax-document-download me-2"></i>Invoice
												</a>
											</li>
										</ul>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else:
						ob_start();
						?>
						<a href="<?php echo base_url('pos-books'); ?>">Open the counter</a>
						<?php
						$empty_action = ob_get_clean();
						$has_active_filter = false;
						foreach ($filters as $fv) {
							if ($fv !== '' && $fv !== null) { $has_active_filter = true; break; }
						}
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 10,
							'icon' => 'receipt-item',
							'message' => $has_active_filter ? 'No sales match these filters.' : 'No POS book sales yet.',
							'action_html' => $has_active_filter ? '<a href="' . htmlspecialchars($reset_url) . '">Reset filters</a>' : $empty_action,
						));
					endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
