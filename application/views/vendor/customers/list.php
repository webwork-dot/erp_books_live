<?php
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Manage Customers',
	'subtitle' => 'Home · Customers',
	'back_url' => base_url('dashboard')
));
$total_customers = isset($total_customers) ? (int)$total_customers : 0;
$current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
$per_page = isset($per_page) ? max(1, (int)$per_page) : 10;
$total_pages = isset($total_pages) ? (int)$total_pages : 0;
$filters = isset($filters) && is_array($filters) ? $filters : array();
?>

<?php echo form_open(base_url('customers/list'), array('method' => 'get', 'class' => 'erp-filter-bar')); ?>
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>" placeholder="Username, firm name, email, phone...">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Status</label>
				<select name="status" class="form-select">
					<option value="">All Status</option>
					<option value="1" <?php echo (isset($filters['status']) && $filters['status'] == '1') ? 'selected' : ''; ?>>Active</option>
					<option value="0" <?php echo (isset($filters['status']) && $filters['status'] == '0') ? 'selected' : ''; ?>>Inactive</option>
				</select>
			</div>
		<div class="erp-filter-actions">
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo base_url('customers/list'); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
				</a>
			</div>
		</div>
		<?php echo form_close(); ?>

<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Customers</h6>
		<div class="erp-table-meta"><?php echo $total_customers; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>SR No.</th>
						<th>Username</th>
						<th>Email</th>
						<th>Phone</th>
						<th>Status</th>
						<th>Created</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($customers)): ?>
						<?php $sr_no = (($current_page - 1) * $per_page) + 1; foreach ($customers as $customer): ?>
							<tr>
								<td><?php echo $sr_no++; ?></td>
								<td>
									<strong><?php echo htmlspecialchars($customer['username'] ? $customer['username'] : 'N/A'); ?></strong>
								</td>
								<td><?php echo htmlspecialchars($customer['email']); ?></td>
								<td>
									<?php if ($customer['phone_number']): ?>
										<?php echo htmlspecialchars($customer['dial_code'] . ' ' . $customer['phone_number']); ?>
									<?php else: ?>
										<span class="text-muted">N/A</span>
									<?php endif; ?>
								</td>
								<td>
									<?php if ($customer['status'] == 1): ?>
										<span class="erp-badge erp-badge-green">Active</span>
									<?php else: ?>
										<span class="erp-badge erp-badge-red">Inactive</span>
									<?php endif; ?>
									<?php if (isset($customer['banned']) && $customer['banned'] == 1): ?>
										<br><small class="text-danger"><i class="isax isax-danger"></i> Banned</small>
									<?php endif; ?>
								</td>
								<td><?php echo date('d M Y', strtotime($customer['created_at'])); ?></td>
								<td class="text-end">
									<div class="dropdown erp-row-actions d-inline-block">
										<button type="button"
											class="btn btn-sm erp-kebab-btn"
											data-bs-toggle="dropdown"
											data-bs-popper-config='{"strategy":"fixed","modifiers":[{"name":"preventOverflow","options":{"boundary":"viewport","padding":8}},{"name":"flip","options":{"fallbackPlacements":["top-end","bottom-start","top-start"]}}]}'
											aria-expanded="false"
											title="Actions">
											<span class="erp-kebab-dots" aria-hidden="true"></span>
										</button>
										<ul class="dropdown-menu dropdown-menu-end shadow-sm">
											<li>
												<button type="button" class="dropdown-item view-customer-details" data-customer-id="<?php echo (int)$customer['id']; ?>">
													<i class="isax isax-eye me-2"></i>View Details
												</button>
											</li>
										</ul>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else:
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 7,
							'icon' => 'profile-2user',
							'message' => 'No customers found.',
							'submessage' => !empty($filters['search']) || (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null)
								? 'Try changing your filters.'
								: ''
						));
					endif; ?>
				</tbody>
			</table>
		</div>
		</div>
		
	<div class="erp-pager">
		<div class="erp-pager-meta">
			<?php
			if (!empty($customers) && $total_customers > 0) {
				$from = (($current_page - 1) * $per_page) + 1;
				$to = min($current_page * $per_page, $total_customers);
				echo 'Showing ' . $from . '–' . $to . ' of ' . $total_customers;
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
							<a class="page-link" href="<?php echo base_url('customers/list?' . http_build_query(array_merge($filters, array('page' => $current_page - 1)))); ?>" aria-label="Previous">&lsaquo;</a>
						</li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
					<?php endif; ?>
					
					<?php
					$start_page = max(1, $current_page - 2);
					$end_page = min($total_pages, $current_page + 2);
					for ($i = $start_page; $i <= $end_page; $i++):
					?>
						<li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
							<?php if ($i == $current_page): ?>
								<span class="page-link"><?php echo $i; ?></span>
							<?php else: ?>
								<a class="page-link" href="<?php echo base_url('customers/list?' . http_build_query(array_merge($filters, array('page' => $i)))); ?>"><?php echo $i; ?></a>
							<?php endif; ?>
						</li>
					<?php endfor; ?>
					
					<?php if ($current_page < $total_pages): ?>
						<li class="page-item">
							<a class="page-link" href="<?php echo base_url('customers/list?' . http_build_query(array_merge($filters, array('page' => $current_page + 1)))); ?>" aria-label="Next">&rsaquo;</a>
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

<style>
#customerDetailsModal .modal-dialog { max-width: 980px; }
#customerDetailsModal .modal-content { border: 0; border-radius: 12px; overflow: hidden; }
#customerDetailsModal .modal-header {
	background: #f7f8fb;
	border-bottom: 1px solid #e8ecf2;
	padding: 0.9rem 1.25rem;
}
#customerDetailsModal .modal-body { padding: 0; background: #f4f6f9; }
#customerDetailsModal .modal-footer { background: #fff; border-top: 1px solid #e8ecf2; }
.cd-wrap { padding: 1.1rem 1.25rem 1.35rem; }
.cd-hero {
	display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;
	background: #fff; border: 1px solid #e8ecf2; border-radius: 12px;
	padding: 1rem 1.15rem; margin-bottom: 0.9rem;
}
.cd-avatar {
	width: 56px; height: 56px; border-radius: 50%;
	background: linear-gradient(145deg, #5b5fc7, #3d42a8);
	color: #fff; font-weight: 700; font-size: 1.15rem;
	display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.cd-hero-main { flex: 1; min-width: 180px; }
.cd-hero-name { margin: 0; font-size: 1.15rem; font-weight: 700; color: #1f2937; line-height: 1.3; }
.cd-hero-meta { margin: 0.2rem 0 0; color: #6b7280; font-size: 0.84rem; }
.cd-badges { display: flex; flex-wrap: wrap; gap: 0.35rem; margin-top: 0.45rem; }
.cd-stats {
	display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 0.65rem;
	margin-bottom: 0.9rem;
}
@media (max-width: 767.98px) {
	.cd-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
.cd-stat {
	background: #fff; border: 1px solid #e8ecf2; border-radius: 10px;
	padding: 0.7rem 0.85rem;
}
.cd-stat-label { display: block; color: #6b7280; font-size: 0.72rem; text-transform: uppercase; letter-spacing: .04em; margin-bottom: 0.2rem; }
.cd-stat-value { display: block; font-size: 1.05rem; font-weight: 700; color: #111827; line-height: 1.2; }
.cd-panel {
	background: #fff; border: 1px solid #e8ecf2; border-radius: 12px;
	margin-bottom: 0.9rem; overflow: hidden;
}
.cd-panel:last-child { margin-bottom: 0; }
.cd-panel-head {
	display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
	padding: 0.75rem 1rem; border-bottom: 1px solid #eef1f5; background: #fafbfc;
}
.cd-panel-head h6 { margin: 0; font-size: 0.92rem; font-weight: 650; color: #1f2937; }
.cd-panel-body { padding: 0.95rem 1rem; }
.cd-info-grid {
	display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.85rem 1.25rem;
}
@media (max-width: 575.98px) {
	.cd-info-grid { grid-template-columns: 1fr; }
}
.cd-info-item label {
	display: block; margin: 0 0 0.15rem; color: #6b7280;
	font-size: 0.72rem; text-transform: uppercase; letter-spacing: .04em; font-weight: 600;
}
.cd-info-item .cd-info-val { color: #111827; font-size: 0.92rem; word-break: break-word; }
.cd-addr-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.75rem; }
@media (max-width: 767.98px) {
	.cd-addr-grid { grid-template-columns: 1fr; }
}
.cd-addr-card {
	border: 1px solid #e8ecf2; border-radius: 10px; padding: 0.85rem 0.95rem;
	background: #fcfcfd; height: 100%;
}
.cd-addr-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.45rem; }
.cd-addr-title { margin: 0; font-size: 0.9rem; font-weight: 650; color: #1f2937; }
.cd-addr-line { margin: 0.2rem 0 0; color: #4b5563; font-size: 0.84rem; line-height: 1.45; }
.cd-empty {
	text-align: center; padding: 1.5rem 1rem; color: #6b7280;
}
.cd-empty .isax { font-size: 1.5rem; display: block; margin-bottom: 0.4rem; color: #9ca3af; }
.cd-empty p { margin: 0; font-size: 0.9rem; }
.cd-empty small { display: block; margin-top: 0.25rem; color: #9ca3af; }
.cd-table { margin: 0; }
.cd-table th {
	font-size: 0.72rem; text-transform: uppercase; letter-spacing: .03em;
	color: #6b7280; white-space: nowrap; background: #f8fafc !important;
}
.cd-table td { font-size: 0.86rem; vertical-align: middle; }
.cd-table a.cd-order-link { font-weight: 650; text-decoration: none; }
.cd-table a.cd-order-link:hover { text-decoration: underline; }
.cd-badge {
	display: inline-flex; align-items: center; padding: 0.18rem 0.5rem;
	border-radius: 999px; font-size: 0.72rem; font-weight: 650; line-height: 1.2;
}
.cd-badge-green { background: #e8f6ee; color: #157347; }
.cd-badge-red { background: #fdebec; color: #b02a37; }
.cd-badge-amber { background: #fff4df; color: #9a6700; }
.cd-badge-blue { background: #e8f1fb; color: #0b5cab; }
.cd-badge-slate { background: #eef2f6; color: #475569; }
.cd-badge-purple { background: #ecebff; color: #4338ca; }
</style>

<!-- Customer Details Modal -->
<div class="modal fade" id="customerDetailsModal" tabindex="-1" aria-labelledby="customerDetailsModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="customerDetailsModalLabel">Customer Details</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body" id="customerDetailsContent">
				<div class="text-center py-5">
					<div class="spinner-border text-primary" role="status">
						<span class="visually-hidden">Loading...</span>
					</div>
					<p class="mt-3 text-muted mb-0">Loading customer details...</p>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var orderViewBase = <?php echo json_encode(base_url('orders/view/')); ?>;
	var detailsUrlBase = <?php echo json_encode(base_url('customers/get_customer_details/')); ?>;

	document.querySelectorAll('.view-customer-details').forEach(function(button) {
		button.addEventListener('click', function(e) {
			e.preventDefault();
			loadCustomerDetails(this.getAttribute('data-customer-id'));
		});
	});
	
	function loadCustomerDetails(customerId) {
		var modalEl = document.getElementById('customerDetailsModal');
		var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
		var contentDiv = document.getElementById('customerDetailsContent');
		
		contentDiv.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-3 text-muted mb-0">Loading customer details...</p></div>';
		modal.show();
		
		fetch(detailsUrlBase + customerId)
			.then(function(response) { return response.json(); })
			.then(function(data) {
				if (data.success && data.customer) {
					displayCustomerDetails(data.customer);
				} else {
					contentDiv.innerHTML = '<div class="cd-wrap"><div class="alert alert-danger mb-0">Failed to load customer details. Please try again.</div></div>';
				}
			})
			.catch(function(error) {
				console.error('Error:', error);
				contentDiv.innerHTML = '<div class="cd-wrap"><div class="alert alert-danger mb-0">An error occurred while loading customer details.</div></div>';
			});
	}
	
	function displayCustomerDetails(customer) {
		var summary = customer.summary || {};
		var addresses = customer.addresses || [];
		var orders = customer.orders || [];
		var erpOrders = customer.erp_orders || [];
		var totalOrders = (summary.order_count != null) ? summary.order_count : (orders.length + erpOrders.length);
		var name = (customer.username || customer.firm_name || 'Customer').trim();
		var phone = ((customer.dial_code || '') + ' ' + (customer.phone_number || '')).trim() || '—';
		var email = customer.email || '—';
		var titleEl = document.getElementById('customerDetailsModalLabel');
		if (titleEl) titleEl.textContent = name;

		var html = '<div class="cd-wrap">';

		html += '<div class="cd-hero">';
		html += '<div class="cd-avatar">' + escapeHtml(getInitials(name)) + '</div>';
		html += '<div class="cd-hero-main">';
		html += '<h4 class="cd-hero-name">' + escapeHtml(name) + '</h4>';
		if (customer.firm_name && customer.firm_name !== customer.username) {
			html += '<p class="cd-hero-meta">' + escapeHtml(customer.firm_name) + '</p>';
		}
		html += '<div class="cd-badges">';
		if (String(customer.status) === '1') {
			html += '<span class="cd-badge cd-badge-green">Active</span>';
		} else {
			html += '<span class="cd-badge cd-badge-red">Inactive</span>';
		}
		if (String(customer.banned) === '1') {
			html += '<span class="cd-badge cd-badge-red">Banned</span>';
		}
		if (String(customer.email_status) === '1') {
			html += '<span class="cd-badge cd-badge-blue">Email verified</span>';
		}
		html += '</div></div></div>';

		html += '<div class="cd-stats">';
		html += statBlock('Orders', String(totalOrders));
		html += statBlock('Addresses', String(summary.address_count != null ? summary.address_count : addresses.length));
		html += statBlock('Total spent', '₹' + formatMoney(summary.total_spent || 0));
		html += statBlock('Payment pending', String(summary.pending_payment_orders || 0));
		html += '</div>';

		html += '<div class="cd-panel"><div class="cd-panel-head"><h6><i class="isax isax-profile-circle me-1"></i> Contact</h6></div><div class="cd-panel-body">';
		html += '<div class="cd-info-grid">';
		html += infoItem('Phone', phone);
		html += infoItem('Email', email);
		html += infoItem('Member since', formatDate(customer.created_at, true));
		html += infoItem('Customer ID', '#' + (customer.id || '—'));
		html += '</div></div></div>';

		html += '<div class="cd-panel"><div class="cd-panel-head"><h6><i class="isax isax-location me-1"></i> Addresses</h6><span class="cd-badge cd-badge-slate">' + addresses.length + '</span></div><div class="cd-panel-body">';
		if (addresses.length) {
			html += '<div class="cd-addr-grid">';
			addresses.forEach(function(address, index) {
				var typeLabel = (address.type || '').trim();
				html += '<div class="cd-addr-card">';
				html += '<div class="cd-addr-top">';
				html += '<h6 class="cd-addr-title">' + escapeHtml(address.name || ('Address ' + (index + 1))) + '</h6>';
				if (typeLabel) {
					html += '<span class="cd-badge cd-badge-purple">' + escapeHtml(typeLabel) + '</span>';
				}
				html += '</div>';
				html += '<p class="cd-addr-line">' + escapeHtml(formatAddressLine(address)) + '</p>';
				html += '<p class="cd-addr-line"><i class="isax isax-call me-1"></i>' + escapeHtml(((address.dial_code || '') + ' ' + (address.phone || '—')).trim()) + '</p>';
				if (address.landmark) {
					html += '<p class="cd-addr-line text-muted">Near ' + escapeHtml(address.landmark) + '</p>';
				}
				html += '</div>';
			});
			html += '</div>';
		} else {
			html += emptyState('location', 'No saved addresses', 'Addresses appear when the customer saves one during checkout or delivery.');
		}
		html += '</div></div>';

		html += '<div class="cd-panel"><div class="cd-panel-head"><h6><i class="isax isax-shopping-cart me-1"></i> Order history</h6><span class="cd-badge cd-badge-slate">' + totalOrders + '</span></div><div class="cd-panel-body p-0">';
		if (totalOrders === 0) {
			html += '<div class="cd-panel-body">' + emptyState('shopping-cart', 'No orders yet', 'Orders linked to this customer by account, phone, or email will show here.') + '</div>';
		} else {
			html += '<div class="table-responsive"><table class="table table-hover align-middle cd-table mb-0"><thead><tr>';
			html += '<th>Order</th><th>Date</th><th>Amount</th><th>Payment</th><th>Status</th><th>Delivery</th>';
			html += '</tr></thead><tbody>';

			orders.forEach(function(order) {
				var oid = order.order_unique_id || order.id;
				html += '<tr>';
				html += '<td><a class="cd-order-link" href="' + escapeHtml(orderViewBase + oid) + '" target="_blank" rel="noopener">' + escapeHtml(String(oid)) + '</a></td>';
				html += '<td>' + formatDate(order.order_date, true) + '</td>';
				html += '<td><strong>₹' + formatMoney(order.payable_amt || 0) + '</strong></td>';
				html += '<td><span class="cd-badge ' + paymentBadgeClass(order.payment_status) + '">' + escapeHtml(paymentLabel(order.payment_status)) + '</span></td>';
				html += '<td><span class="cd-badge ' + orderBadgeClass(order.order_status) + '">' + escapeHtml(orderStatusText(order.order_status)) + '</span></td>';
				html += '<td>' + escapeHtml(deliveryLabel(order)) + '</td>';
				html += '</tr>';
			});

			erpOrders.forEach(function(order) {
				html += '<tr>';
				html += '<td><strong>' + escapeHtml(order.order_number || ('#' + order.id)) + '</strong>';
				if (order.school_name) {
					html += '<br><small class="text-muted">' + escapeHtml(order.school_name) + '</small>';
				}
				html += '</td>';
				html += '<td>' + formatDate(order.order_date, true) + '</td>';
				html += '<td><strong>₹' + formatMoney(order.total_amount || 0) + '</strong></td>';
				html += '<td><span class="cd-badge ' + paymentBadgeClass(order.payment_status) + '">' + escapeHtml(paymentLabel(order.payment_status)) + '</span></td>';
				html += '<td><span class="cd-badge ' + orderBadgeClass(order.order_status) + '">' + escapeHtml(orderStatusText(order.order_status)) + '</span></td>';
				html += '<td>' + (order.delivery_date ? formatDate(order.delivery_date, true) : '—') + '</td>';
				html += '</tr>';
			});

			html += '</tbody></table></div>';
		}
		html += '</div></div></div>';

		document.getElementById('customerDetailsContent').innerHTML = html;
	}

	function statBlock(label, value) {
		return '<div class="cd-stat"><span class="cd-stat-label">' + escapeHtml(label) + '</span><span class="cd-stat-value">' + escapeHtml(value) + '</span></div>';
	}

	function infoItem(label, value) {
		return '<div class="cd-info-item"><label>' + escapeHtml(label) + '</label><div class="cd-info-val">' + escapeHtml(value) + '</div></div>';
	}

	function emptyState(icon, title, subtitle) {
		return '<div class="cd-empty"><i class="isax isax-' + icon + '"></i><p>' + escapeHtml(title) + '</p><small>' + escapeHtml(subtitle) + '</small></div>';
	}

	function getInitials(name) {
		var parts = String(name || '').trim().split(/\s+/).filter(Boolean);
		if (!parts.length) return '?';
		if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
		return (parts[0].charAt(0) + parts[parts.length - 1].charAt(0)).toUpperCase();
	}

	function formatAddressLine(address) {
		var parts = [];
		if (address.flat_house_no) parts.push(address.flat_house_no);
		if (address.building_name) parts.push(address.building_name);
		if (address.address) parts.push(address.address);
		if (address.area) parts.push(address.area);
		var cityLine = [address.city, address.state].filter(Boolean).join(', ');
		if (address.pincode) cityLine = (cityLine ? cityLine + ' - ' : '') + address.pincode;
		if (cityLine) parts.push(cityLine);
		if (address.country_name) parts.push(address.country_name);
		return parts.join(', ') || '—';
	}

	function formatMoney(n) {
		var num = parseFloat(n || 0);
		if (isNaN(num)) num = 0;
		return num.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
	}
	
	function escapeHtml(text) {
		if (text === null || text === undefined) return '';
		return String(text).replace(/[&<>"']/g, function(m) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
		});
	}

	function formatDate(dateString, dateOnly) {
		if (!dateString) return '—';
		var date = new Date(dateString);
		if (isNaN(date.getTime())) return String(dateString);
		var out = date.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
		if (!dateOnly) {
			out += ' ' + date.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });
		}
		return out;
	}

	function paymentLabel(status) {
		var s = String(status || '').toLowerCase();
		if (s === 'success') return 'Paid';
		if (s === 'pending') return 'Pending';
		if (s === 'failed') return 'Failed';
		if (s === 'cod') return 'COD';
		if (s === 'payment_at_school') return 'Pay at school';
		if (s === 'unpaid') return 'Unpaid';
		return status || '—';
	}

	function paymentBadgeClass(status) {
		var s = String(status || '').toLowerCase();
		if (s === 'success' || s === 'cod' || s === 'payment_at_school') return 'cd-badge-green';
		if (s === 'pending' || s === 'unpaid') return 'cd-badge-amber';
		if (s === 'failed') return 'cd-badge-red';
		return 'cd-badge-slate';
	}

	function orderStatusText(status) {
		var map = {
			'-1': 'Cancelled', '0': 'Cancelled', '1': 'New order', '2': 'Processing',
			'3': 'Out for delivery', '4': 'Delivered', '5': 'Cancelled',
			'6': 'Ready for shipment', '7': 'Return'
		};
		var key = String(status);
		if (map[key]) return map[key];
		var s = key.toLowerCase();
		if (s === 'pending') return 'Pending';
		if (s === 'processing') return 'Processing';
		if (s === 'delivered') return 'Delivered';
		if (s === 'cancelled') return 'Cancelled';
		return status || 'Unknown';
	}

	function orderBadgeClass(status) {
		var key = String(status);
		if (key === '4' || key === 'delivered') return 'cd-badge-green';
		if (key === '2' || key === '6' || key === '3' || key === 'processing') return 'cd-badge-blue';
		if (key === '1' || key === 'pending') return 'cd-badge-slate';
		if (key === '7' || key === '-1' || key === '0' || key === '5' || key === 'cancelled') return 'cd-badge-red';
		return 'cd-badge-slate';
	}

	function deliveryLabel(order) {
		if (String(order.is_deliver_at_school) === '1') return 'School';
		var t = String(order.delivery_type || '').toLowerCase();
		if (t === 'store' || t === 'pickup' || t === '1') return 'Store';
		if (t === 'school' || t === '2') return 'School';
		if (t === 'home' || t === '3' || t === 'delivery') return 'Home';
		if (order.delivery_date) return formatDate(order.delivery_date, true);
		return '—';
	}
});
</script>

