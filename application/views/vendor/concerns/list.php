<?php
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'User Concerns',
	'subtitle' => 'Home · Concerns',
	'back_url' => base_url('dashboard')
));
$filters = isset($filters) && is_array($filters) ? $filters : array();
$total = isset($total) ? (int)$total : 0;
$current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
$per_page = isset($per_page) ? max(1, (int)$per_page) : 10;
$total_pages = isset($total_pages) ? (int)$total_pages : 0;
?>

<?php echo form_open(base_url('concerns'), array('method' => 'get', 'class' => 'erp-filter-bar')); ?>
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>" placeholder="Message, order ID, customer...">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Type</label>
			<select name="concern_type" class="form-select">
				<option value="">All Types</option>
				<option value="order_status" <?php echo (isset($filters['concern_type']) && $filters['concern_type'] == 'order_status') ? 'selected' : ''; ?>>Order Status</option>
				<option value="delivery" <?php echo (isset($filters['concern_type']) && $filters['concern_type'] == 'delivery') ? 'selected' : ''; ?>>Delivery</option>
				<option value="product" <?php echo (isset($filters['concern_type']) && $filters['concern_type'] == 'product') ? 'selected' : ''; ?>>Product</option>
				<option value="payment" <?php echo (isset($filters['concern_type']) && $filters['concern_type'] == 'payment') ? 'selected' : ''; ?>>Payment</option>
				<option value="other" <?php echo (isset($filters['concern_type']) && $filters['concern_type'] == 'other') ? 'selected' : ''; ?>>Other</option>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Status</label>
			<select name="status" class="form-select">
				<option value="">All Status</option>
				<option value="pending" <?php echo (isset($filters['status']) && $filters['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
				<option value="in_progress" <?php echo (isset($filters['status']) && $filters['status'] == 'in_progress') ? 'selected' : ''; ?>>In Progress</option>
				<option value="resolved" <?php echo (isset($filters['status']) && $filters['status'] == 'resolved') ? 'selected' : ''; ?>>Resolved</option>
			</select>
		</div>
		<div class="erp-filter-actions">
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo base_url('concerns'); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
<?php echo form_close(); ?>

<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Concerns</h6>
		<div class="erp-table-meta"><?php echo $total; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>#</th>
						<th>Type</th>
						<th>Message</th>
						<th>Customer</th>
						<th>Contact</th>
						<th>Order</th>
						<th>Status</th>
						<th>Date</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($concerns)): ?>
						<?php $sr = (($current_page - 1) * $per_page) + 1; foreach ($concerns as $c): ?>
							<?php
								$type = isset($c['concern_type']) ? ucfirst(str_replace('_', ' ', $c['concern_type'])) : 'Other';
								$msg = isset($c['message']) ? trim(preg_replace('/\s+/', ' ', $c['message'])) : '';
								$customer_name = !empty($c['firm_name']) ? $c['firm_name'] : (isset($c['username']) ? $c['username'] : 'N/A');
								$dial = isset($c['dial_code']) ? trim(preg_replace('/\s+/', '', (string)$c['dial_code'])) : '';
								$phone_num = isset($c['phone_number']) ? trim(preg_replace('/\s+/', '', (string)$c['phone_number'])) : '';
								$phone = $phone_num !== '' ? trim($dial . ' ' . $phone_num) : '-';
								$contact_pref = isset($c['contact_preference']) ? ucfirst(trim((string)$c['contact_preference'])) : '';
								$order_id = !empty($c['order_id']) && $c['order_id'] > 0 ? $c['order_id'] : null;
								$order_unique_id = !empty($c['order_unique_id']) ? $c['order_unique_id'] : null;
								$status_val = isset($c['status']) ? $c['status'] : 'pending';
							?>
							<tr>
								<td class="text-nowrap"><?php echo $sr++; ?></td>
								<td class="text-nowrap"><span class="erp-badge erp-badge-gray"><?php echo htmlspecialchars($type); ?></span></td>
								<td>
									<span class="erp-cell-clamp" title="<?php echo htmlspecialchars($msg); ?>">
										<?php echo htmlspecialchars(strlen($msg) > 70 ? substr($msg, 0, 70) . '…' : $msg); ?>
									</span>
								</td>
								<td class="text-nowrap">
									<span class="fw-semibold"><?php echo htmlspecialchars($customer_name); ?></span>
									<?php if (!empty($c['email'])): ?>
										<span class="text-muted"> · <?php echo htmlspecialchars($c['email']); ?></span>
									<?php endif; ?>
								</td>
								<td class="text-nowrap">
									<?php echo htmlspecialchars($phone); ?>
									<?php if ($contact_pref !== '' && $contact_pref !== '-'): ?>
										<span class="text-muted"> · <?php echo htmlspecialchars($contact_pref); ?></span>
									<?php endif; ?>
								</td>
								<td class="text-nowrap">
									<?php if ($order_unique_id): ?>
										<a href="<?php echo base_url('orders/view/' . $order_unique_id); ?>" target="_blank">#<?php echo htmlspecialchars($order_unique_id); ?></a>
									<?php elseif ($order_id): ?>
										<span class="text-muted">#<?php echo htmlspecialchars($order_id); ?></span>
									<?php else: ?>
										<span class="text-muted">-</span>
									<?php endif; ?>
								</td>
								<td class="text-nowrap">
									<?php
									$badge_class = 'erp-badge-gray';
									if ($status_val == 'pending') $badge_class = 'erp-badge-amber';
									elseif ($status_val == 'in_progress') $badge_class = 'erp-badge-blue';
									elseif ($status_val == 'resolved') $badge_class = 'erp-badge-green';
									?>
									<span class="erp-badge <?php echo $badge_class; ?>"><?php echo ucfirst(str_replace('_', ' ', $status_val)); ?></span>
								</td>
								<td class="text-nowrap"><?php echo isset($c['created_at']) ? date('d M Y, H:i', strtotime($c['created_at'])) : '-'; ?></td>
								<td class="text-end text-nowrap">
									<div class="dropdown erp-row-actions d-inline-block">
										<button type="button" class="btn btn-sm erp-kebab-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Actions">
											<span class="erp-kebab-dots" aria-hidden="true"></span>
										</button>
										<ul class="dropdown-menu dropdown-menu-end shadow-sm">
											<li>
												<button type="button" class="dropdown-item view-concern" data-id="<?php echo (int)$c['id']; ?>">
													<i class="isax isax-eye me-2"></i>View &amp; Handle
												</button>
											</li>
										</ul>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else:
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 9,
							'icon' => 'message-question',
							'message' => 'No concerns found.',
							'submessage' => 'Concerns submitted from the frontend will appear here.',
						));
					endif; ?>
				</tbody>
			</table>
		</div>
	</div>

	<div class="erp-pager">
		<div class="erp-pager-meta">
			<?php
			if (!empty($concerns) && $total > 0) {
				$from = (($current_page - 1) * $per_page) + 1;
				$to = min($current_page * $per_page, $total);
				echo 'Showing ' . $from . '–' . $to . ' of ' . $total;
			} else {
				echo '0 records';
			}
			?>
		</div>
		<?php if ($total_pages > 1): ?>
			<nav aria-label="Page navigation">
				<ul class="pagination mb-0">
					<?php if ($current_page > 1): ?>
						<li class="page-item">
							<a class="page-link" href="<?php echo base_url('concerns?' . http_build_query(array_merge($filters, array('page' => $current_page - 1)))); ?>">&lsaquo;</a>
						</li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
					<?php endif; ?>
					<?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
						<li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
							<?php if ($i == $current_page): ?>
								<span class="page-link"><?php echo $i; ?></span>
							<?php else: ?>
								<a class="page-link" href="<?php echo base_url('concerns?' . http_build_query(array_merge($filters, array('page' => $i)))); ?>"><?php echo $i; ?></a>
							<?php endif; ?>
						</li>
					<?php endfor; ?>
					<?php if ($current_page < $total_pages): ?>
						<li class="page-item">
							<a class="page-link" href="<?php echo base_url('concerns?' . http_build_query(array_merge($filters, array('page' => $current_page + 1)))); ?>">&rsaquo;</a>
						</li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&rsaquo;</span></li>
					<?php endif; ?>
				</ul>
			</nav>
		<?php else: ?>
			<div></div>
		<?php endif; ?>
	</div>
</div>

<!-- View Concern Modal -->
<div class="modal fade" id="concernModal" tabindex="-1" aria-labelledby="concernModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="concernModalLabel">Concern Details</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body" id="concernModalBody">
				<div class="text-center py-4"><i class="isax isax-loading-1 isax-spin"></i> Loading...</div>
			</div>
			<div class="modal-footer">
				<div class="d-flex flex-wrap gap-2 align-items-center w-100">
					<select class="form-select form-select-sm" id="concernStatusSelect" style="width: auto;">
						<option value="pending">Pending</option>
						<option value="in_progress">In Progress</option>
						<option value="resolved">Resolved</option>
					</select>
					<button type="button" class="btn btn-primary btn-sm" id="btnUpdateStatus">Update Status</button>
					<button type="button" class="btn btn-outline-secondary btn-sm" id="btnSaveResponse">Save Response</button>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var currentConcernId = null;
	var concernModal = document.getElementById('concernModal');
	var concernModalBody = document.getElementById('concernModalBody');
	var concernStatusSelect = document.getElementById('concernStatusSelect');
	var btnUpdateStatus = document.getElementById('btnUpdateStatus');
	var btnSaveResponse = document.getElementById('btnSaveResponse');

	document.querySelectorAll('.view-concern').forEach(function(btn) {
		btn.addEventListener('click', function() {
			var id = this.getAttribute('data-id');
			currentConcernId = id;
			concernModalBody.innerHTML = '<div class="text-center py-4"><i class="isax isax-loading-1"></i> Loading...</div>';
			var modal = new bootstrap.Modal(concernModal);
			modal.show();
			fetch('<?php echo base_url("concerns/get_concern/"); ?>' + id)
				.then(function(r) { return r.json(); })
				.then(function(res) {
					if (res.success && res.data) {
						var d = res.data;
						var type = (d.concern_type || 'other').replace(/_/g, ' ');
						type = type.charAt(0).toUpperCase() + type.slice(1);
						var msg = d.message || '';
						var name = d.firm_name || d.username || 'N/A';
						var email = d.email || '-';
						var phone = (d.phone_number ? (d.dial_code || '') + ' ' + d.phone_number : '-');
						var contactPref = d.contact_preference ? d.contact_preference.charAt(0).toUpperCase() + d.contact_preference.slice(1) : '-';
						var orderLink = (d.order_unique_id) ? '<a href="<?php echo base_url("orders/view/"); ?>' + escapeHtml(d.order_unique_id) + '" target="_blank">Order #' + escapeHtml(d.order_unique_id) + '</a>' : ((d.order_id && d.order_id > 0) ? 'Order #' + d.order_id : '-');
						var adminResp = d.admin_response || '';
						concernStatusSelect.value = d.status || 'pending';
						if (typeof document.getElementById('adminResponseText') !== 'undefined' && document.getElementById('adminResponseText')) {
							document.getElementById('adminResponseText').value = adminResp;
						}
						concernModalBody.innerHTML =
							'<div class="mb-3"><strong>Type:</strong> ' + escapeHtml(type) + '</div>' +
							'<div class="mb-3"><strong>Message:</strong><p class="mb-0 mt-1">' + escapeHtml(msg) + '</p></div>' +
							'<div class="mb-3"><strong>Contact preference:</strong> ' + escapeHtml(contactPref) + '</div>' +
							(orderLink !== '-' ? '<div class="mb-3"><strong>Order:</strong> ' + orderLink + '</div>' : '') +
							'<hr><h6 class="mb-2">Customer Information</h6>' +
							'<p class="mb-1"><strong>Name:</strong> ' + escapeHtml(name) + '</p>' +
							'<p class="mb-1"><strong>Email:</strong> ' + escapeHtml(email) + '</p>' +
							'<p class="mb-2"><strong>Phone:</strong> ' + escapeHtml(phone) + '</p>' +
							(d.user_id ? '<p class="mb-3"><a href="<?php echo base_url("customers/list"); ?>?search=' + encodeURIComponent(email !== '-' ? email : name) + '" class="btn btn-sm btn-outline-primary" target="_blank">View Customer</a></p>' : '') +
							'<hr><h6 class="mb-2">Your Response</h6>' +
							'<textarea id="adminResponseText" class="form-control" rows="3" placeholder="Add your response to the customer...">' + escapeHtml(adminResp) + '</textarea>';
					} else {
						concernModalBody.innerHTML = '<p class="text-danger">Could not load concern.</p>';
					}
				})
				.catch(function() {
					concernModalBody.innerHTML = '<p class="text-danger">Error loading concern.</p>';
				});
		});
	});

	btnUpdateStatus.addEventListener('click', function() {
		if (!currentConcernId) return;
		btnUpdateStatus.disabled = true;
		var fd = new FormData();
		fd.append('id', currentConcernId);
		fd.append('status', concernStatusSelect.value);
		fd.append('<?php echo $this->security->get_csrf_token_name(); ?>', '<?php echo htmlspecialchars($this->security->get_csrf_hash()); ?>');
		fetch('<?php echo base_url("concerns/update_status"); ?>', {
			method: 'POST',
			body: fd
		})
		.then(function(r) { return r.json(); })
		.then(function(res) {
			btnUpdateStatus.disabled = false;
			if (res.success) {
				location.reload();
			} else {
				alert(res.message || 'Update failed');
			}
		})
		.catch(function() {
			btnUpdateStatus.disabled = false;
			alert('Request failed');
		});
	});

	document.addEventListener('click', function(e) {
		if (e.target && e.target.id === 'btnSaveResponse') {
			e.preventDefault();
			var ta = document.getElementById('adminResponseText');
			if (!currentConcernId || !ta) return;
			btnSaveResponse.disabled = true;
			var fd = new FormData();
			fd.append('id', currentConcernId);
			fd.append('admin_response', ta.value);
			fd.append('<?php echo $this->security->get_csrf_token_name(); ?>', '<?php echo htmlspecialchars($this->security->get_csrf_hash()); ?>');
			fetch('<?php echo base_url("concerns/update_admin_response"); ?>', {
				method: 'POST',
				body: fd
			})
			.then(function(r) { return r.json(); })
			.then(function(res) {
				btnSaveResponse.disabled = false;
				if (res.success) {
					alert('Response saved');
				} else {
					alert(res.message || 'Save failed');
				}
			})
			.catch(function() {
				btnSaveResponse.disabled = false;
				alert('Request failed');
			});
		}
	}, true);

	function escapeHtml(s) {
		if (!s) return '';
		var div = document.createElement('div');
		div.textContent = s;
		return div.innerHTML;
	}
});
</script>
