<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
	<div class="d-flex align-items-center gap-2">
		<a href="<?php echo base_url('pos-books'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6 class="mb-0">POS Books Sales</h6>
			<small class="text-muted">Counter sale history</small>
		</div>
	</div>
	<a href="<?php echo base_url('pos-books'); ?>" class="btn btn-primary btn-sm">
		<i class="isax isax-shop me-1"></i>Open Counter
	</a>
</div>

<?php if ($this->session->flashdata('success')): ?>
	<div class="alert alert-success py-2"><?php echo htmlspecialchars((string)$this->session->flashdata('success')); ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
	<div class="alert alert-danger py-2"><?php echo htmlspecialchars((string)$this->session->flashdata('error')); ?></div>
<?php endif; ?>

<div class="card">
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<thead>
					<tr>
						<th>SR</th>
						<th>Order No</th>
						<th>Date</th>
						<th>Customer</th>
						<th>Type</th>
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
							if (strpos($remark, 'order only') !== false) $mode_label = 'Only order';
							elseif (strpos($remark, 'deliver later') !== false) $mode_label = 'Order + pay';
							elseif (strpos($remark, 'order + deliver') !== false) $mode_label = 'Order + deliver + pay';
							$pay_status = strtolower((string)(isset($row['payment_status']) ? $row['payment_status'] : ''));
						?>
							<tr>
								<td><?php echo $sr++; ?></td>
								<td class="fw-semibold"><?php echo htmlspecialchars((string)$row['order_unique_id']); ?></td>
								<td><?php echo !empty($row['order_date']) ? date('d-m-Y H:i', strtotime($row['order_date'])) : '-'; ?></td>
								<td>
									<?php echo htmlspecialchars((string)($row['user_name'] ?: 'Walk-in')); ?>
									<?php if (!empty($row['user_phone'])): ?>
										<div class="small text-muted"><?php echo htmlspecialchars((string)$row['user_phone']); ?></div>
									<?php endif; ?>
								</td>
								<td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($mode_label); ?></span></td>
								<td class="text-capitalize">
									<?php echo htmlspecialchars((string)($row['payment_method'] ?: '-')); ?>
									<?php if ($pay_status !== ''): ?>
										<div class="small text-muted"><?php echo htmlspecialchars($pay_status); ?></div>
									<?php endif; ?>
								</td>
								<td class="text-end">₹<?php echo number_format((float)$row['payable_amt'], 2); ?></td>
								<td class="text-end text-nowrap">
									<a href="<?php echo base_url('pos-books/sales/view/' . (int)$row['id']); ?>" class="btn btn-sm btn-outline-primary" title="View"><i class="isax isax-eye"></i></a>
									<a href="<?php echo base_url('orders/download_invoice/' . rawurlencode((string)$row['order_unique_id'])); ?>" class="btn btn-sm btn-outline-secondary" title="Invoice" target="_blank"><i class="isax isax-document-download"></i></a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="8" class="text-center text-muted py-4">No POS book sales yet. <a href="<?php echo base_url('pos-books'); ?>">Open the counter</a></td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
