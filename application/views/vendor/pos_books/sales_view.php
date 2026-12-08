<?php
	$order = isset($sale['order']) ? $sale['order'] : array();
	$items = isset($sale['items']) ? $sale['items'] : array();
	$bookset_products = isset($sale['bookset_products']) ? $sale['bookset_products'] : array();
	$order_uid = (string)($order['order_unique_id'] ?? 'Sale');
	$sv_pay_status = strtolower((string)($order['payment_status'] ?? ''));
	$sv_pay_method = strtolower((string)($order['payment_method'] ?? ''));
	$sv_invoice_ok = in_array($sv_pay_status, array('success', 'paid', 'completed', 'cod', 'payment_at_school', 'payment_at_scho'), true)
		|| in_array($sv_pay_method, array('cod', 'payment_at_school', 'payment_at_scho'), true);

	ob_start();
?>
<?php if ($sv_invoice_ok): ?>
<a href="<?php echo base_url('orders/download_invoice/' . rawurlencode($order_uid)); ?>" class="btn btn-outline-secondary btn-sm" target="_blank">
	<i class="isax isax-document-download me-1"></i>Invoice
</a>
<?php endif; ?>
<a href="<?php echo base_url('pos-books'); ?>" class="btn btn-primary btn-sm">
	<i class="isax isax-shop me-1"></i>New Sale
</a>
<?php
	$sale_actions = ob_get_clean();
	$this->load->view('vendor/layouts/partials/page_topbar', array(
		'title' => $order_uid,
		'subtitle' => 'Home · POS for Books · Sales · View',
		'back_url' => base_url('pos-books/sales'),
		'actions_html' => $sale_actions
	));
?>

<div class="row g-3">
	<div class="col-md-4">
		<div class="card">
			<div class="card-body">
				<div class="mb-2"><span class="text-muted small">Customer</span><div class="fw-semibold"><?php echo htmlspecialchars((string)($order['user_name'] ?? '-')); ?></div></div>
				<div class="mb-2"><span class="text-muted small">Phone</span><div><?php echo htmlspecialchars((string)($order['user_phone'] ?? '-')); ?></div></div>
				<div class="mb-2"><span class="text-muted small">Payment</span><div class="text-capitalize"><?php echo htmlspecialchars((string)($order['payment_method'] ?? '-')); ?> · <?php echo htmlspecialchars((string)($order['payment_status'] ?? '-')); ?></div></div>
				<div class="mb-2"><span class="text-muted small">Order date</span><div><?php echo !empty($order['order_date']) ? date('d M Y H:i', strtotime($order['order_date'])) : '-'; ?></div></div>
				<?php if (!empty($order['delivery_date'])): ?>
					<div class="mb-2">
						<span class="text-muted small">Delivered when</span>
						<div><?php echo date('d M Y H:i', strtotime($order['delivery_date'])); ?></div>
					</div>
					<div class="mb-2">
						<span class="text-muted small">Delivered by</span>
						<div>
							<?php
							$by_name = trim((string)($order['delivered_by_name'] ?? ''));
							$by_id = (int)($order['delivered_by_user_id'] ?? 0);
							if ($by_name !== '') {
								echo htmlspecialchars($by_name);
								if ($by_id > 0) echo ' <span class="text-muted">(user #' . $by_id . ')</span>';
							} else {
								echo $by_id > 0 ? 'User #' . $by_id : '—';
							}
							?>
						</div>
					</div>
				<?php endif; ?>
				<div><span class="text-muted small">Payable</span><div class="fs-5 fw-semibold">₹<?php echo number_format((float)($order['payable_amt'] ?? 0), 2); ?></div></div>
			</div>
		</div>
	</div>
	<div class="col-md-8">
		<div class="erp-table-card card">
			<div class="erp-table-card-head">
				<h6>Items</h6>
				<div class="erp-table-meta"><?php echo count($items); ?> line<?php echo count($items) === 1 ? '' : 's'; ?></div>
			</div>
			<div class="card-body pt-0">
				<div class="table-responsive">
					<table class="table table-bordered table-hover align-middle erp-table mb-0">
						<thead>
							<tr>
								<th>Product</th>
								<th>Type</th>
								<th class="text-end">Qty</th>
								<th class="text-end">Price</th>
								<th class="text-end">Total</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($items)): ?>
								<?php foreach ($items as $it): ?>
									<tr>
										<td><?php echo htmlspecialchars((string)$it['product_title']); ?></td>
										<td class="text-capitalize text-nowrap"><?php echo htmlspecialchars((string)($it['order_type'] ?? '-')); ?></td>
										<td class="text-end"><?php echo (int)$it['product_qty']; ?></td>
										<td class="text-end text-nowrap">₹<?php echo number_format((float)$it['product_price'], 2); ?></td>
										<td class="text-end text-nowrap">₹<?php echo number_format((float)$it['total_price'], 2); ?></td>
									</tr>
								<?php endforeach; ?>
							<?php else:
								$this->load->view('vendor/layouts/partials/empty_state', array(
									'colspan' => 5,
									'icon' => 'box',
									'message' => 'No items',
								));
							endif; ?>
						</tbody>
					</table>
				</div>

				<?php if (!empty($bookset_products)): ?>
					<hr class="my-3">
					<h6 class="mb-2">Bookset components</h6>
					<div class="table-responsive">
						<table class="table table-bordered table-hover align-middle erp-table mb-0">
							<thead>
								<tr>
									<th>Package</th>
									<th>Component</th>
									<th class="text-end">Qty</th>
									<th class="text-end">Unit</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($bookset_products as $bp): ?>
									<tr>
										<td><?php echo htmlspecialchars((string)$bp['package_name']); ?></td>
										<td><?php echo htmlspecialchars((string)$bp['product_name']); ?></td>
										<td class="text-end"><?php echo (int)$bp['quantity']; ?></td>
										<td class="text-end text-nowrap">₹<?php echo number_format((float)$bp['unit_price'], 2); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
