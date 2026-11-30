<?php
	$order = isset($sale['order']) ? $sale['order'] : array();
	$items = isset($sale['items']) ? $sale['items'] : array();
	$bookset_products = isset($sale['bookset_products']) ? $sale['bookset_products'] : array();
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
	<div class="d-flex align-items-center gap-2">
		<a href="<?php echo base_url('pos-books/sales'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6 class="mb-0"><?php echo htmlspecialchars((string)($order['order_unique_id'] ?? 'Sale')); ?></h6>
			<small class="text-muted">POS for Books sale detail</small>
		</div>
	</div>
	<div class="d-flex gap-2">
		<a href="<?php echo base_url('orders/download_invoice/' . rawurlencode((string)($order['order_unique_id'] ?? ''))); ?>" class="btn btn-outline-secondary btn-sm" target="_blank">
			<i class="isax isax-document-download me-1"></i>Invoice
		</a>
		<a href="<?php echo base_url('pos-books'); ?>" class="btn btn-primary btn-sm">
			<i class="isax isax-shop me-1"></i>New Sale
		</a>
	</div>
</div>

<div class="row g-3">
	<div class="col-md-4">
		<div class="card">
			<div class="card-body">
				<div class="mb-2"><span class="text-muted small">Customer</span><div class="fw-semibold"><?php echo htmlspecialchars((string)($order['user_name'] ?? '-')); ?></div></div>
				<div class="mb-2"><span class="text-muted small">Phone</span><div><?php echo htmlspecialchars((string)($order['user_phone'] ?? '-')); ?></div></div>
				<div class="mb-2"><span class="text-muted small">Payment</span><div class="text-capitalize"><?php echo htmlspecialchars((string)($order['payment_method'] ?? '-')); ?> · <?php echo htmlspecialchars((string)($order['payment_status'] ?? '-')); ?></div></div>
				<div class="mb-2"><span class="text-muted small">Date</span><div><?php echo !empty($order['order_date']) ? date('d-m-Y H:i', strtotime($order['order_date'])) : '-'; ?></div></div>
				<div><span class="text-muted small">Payable</span><div class="fs-5 fw-semibold">₹<?php echo number_format((float)($order['payable_amt'] ?? 0), 2); ?></div></div>
			</div>
		</div>
	</div>
	<div class="col-md-8">
		<div class="card">
			<div class="card-body">
				<h6 class="mb-3">Items</h6>
				<div class="table-responsive">
					<table class="table table-sm align-middle mb-0">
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
										<td class="text-capitalize"><?php echo htmlspecialchars((string)($it['order_type'] ?? '-')); ?></td>
										<td class="text-end"><?php echo (int)$it['product_qty']; ?></td>
										<td class="text-end">₹<?php echo number_format((float)$it['product_price'], 2); ?></td>
										<td class="text-end">₹<?php echo number_format((float)$it['total_price'], 2); ?></td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr><td colspan="5" class="text-center text-muted">No items</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>

				<?php if (!empty($bookset_products)): ?>
					<hr>
					<h6 class="mb-2">Bookset components</h6>
					<div class="table-responsive">
						<table class="table table-sm align-middle mb-0">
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
										<td class="text-end">₹<?php echo number_format((float)$bp['unit_price'], 2); ?></td>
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
