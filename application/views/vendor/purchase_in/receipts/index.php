<?php
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Purchase Receipts',
	'subtitle' => 'Home · Purchase In · Receipts',
	'back_url' => base_url('dashboard')
));
$filters = isset($filters) && is_array($filters) ? $filters : array();
$total_items = isset($total_items) ? (int)$total_items : (!empty($items) ? count($items) : 0);
$current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
$per_page = isset($per_page) ? max(1, (int)$per_page) : 20;
$total_pages = isset($total_pages) ? (int)$total_pages : 1;
$pr_extra = 0;
foreach (array('company_id', 'warehouse_id', 'purchase_vendor_id', 'date_from', 'date_to') as $ek) {
	if (!empty($filters[$ek])) $pr_extra++;
}
$reset_url = base_url('purchase-in/receipts');
?>

<form method="get" action="<?php echo base_url('purchase-in/receipts'); ?>" class="erp-filter-bar <?php echo $pr_extra > 0 ? 'is-expanded' : ''; ?>">
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>" placeholder="PR no, PO no, invoice, company...">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Company</label>
			<select name="company_id" class="form-select select">
				<option value="">All Companies</option>
				<?php if (!empty($companies)): foreach ($companies as $co): ?>
					<option value="<?php echo (int)$co['id']; ?>" <?php echo (isset($filters['company_id']) && (int)$filters['company_id'] === (int)$co['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$co['company_name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-actions">
			<button type="button" class="erp-filter-more">
				<i class="isax isax-filter"></i>
				<span class="erp-filter-more-label"><?php echo $pr_extra > 0 ? 'Fewer filters' : 'More filters'; ?></span>
				<span class="erp-filter-badge <?php echo $pr_extra ? '' : 'is-zero'; ?>"><?php echo $pr_extra ?: ''; ?></span>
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
			<label class="erp-filter-label">Warehouse</label>
			<select name="warehouse_id" class="form-select select">
				<option value="">All Warehouses</option>
				<?php if (!empty($warehouses)): foreach ($warehouses as $wh): ?>
					<option value="<?php echo (int)$wh['id']; ?>" <?php echo (isset($filters['warehouse_id']) && (int)$filters['warehouse_id'] === (int)$wh['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$wh['warehouse_name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Vendor</label>
			<select name="purchase_vendor_id" class="form-select select">
				<option value="">All Vendors</option>
				<?php if (!empty($suppliers)): foreach ($suppliers as $sup): ?>
					<option value="<?php echo (int)$sup['id']; ?>" <?php echo (isset($filters['purchase_vendor_id']) && (int)$filters['purchase_vendor_id'] === (int)$sup['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars((string)$sup['vendor_name']); ?>
					</option>
				<?php endforeach; endif; ?>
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
		<h6>Purchase Receipts</h6>
		<div class="erp-table-meta"><?php echo $total_items; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>#</th>
						<th>PR No</th>
						<th>PO No</th>
						<th>Invoice No</th>
						<th>Received</th>
						<th>Company</th>
						<th>Warehouse</th>
						<th>Vendor</th>
						<th class="text-end">Total</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($items)): ?>
						<?php $sr = (($current_page - 1) * $per_page) + 1; foreach ($items as $row): ?>
							<tr>
								<td class="text-nowrap"><?php echo $sr++; ?></td>
								<td class="text-nowrap"><span class="fw-semibold"><?php echo htmlspecialchars((string)$row['pr_no']); ?></span></td>
								<td class="text-nowrap">
									<?php if (!empty($row['po_id'])): ?>
										<a href="<?php echo base_url('purchase-in/orders/view/' . (int)$row['po_id']); ?>"><?php echo htmlspecialchars((string)($row['po_no'] ?: '-')); ?></a>
									<?php else: ?>
										-
									<?php endif; ?>
								</td>
								<td class="text-nowrap"><?php echo htmlspecialchars((string)($row['invoice_no'] ?: '-')); ?></td>
								<td class="text-nowrap"><?php echo !empty($row['received_date']) ? date('d M Y', strtotime($row['received_date'])) : '-'; ?></td>
								<td class="text-nowrap"><?php echo htmlspecialchars((string)($row['company_name'] ?: '-')); ?></td>
								<td class="text-nowrap"><?php echo htmlspecialchars((string)($row['warehouse_name'] ?: '-')); ?></td>
								<td class="text-nowrap"><?php echo htmlspecialchars((string)($row['supplier_name'] ?: '-')); ?></td>
								<td class="text-end text-nowrap fw-semibold">₹<?php echo number_format((float)(isset($row['grand_total']) ? $row['grand_total'] : 0), 2); ?></td>
								<td class="text-end text-nowrap">
									<div class="dropdown erp-row-actions d-inline-block">
										<button type="button" class="btn btn-sm erp-kebab-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Actions">
											<span class="erp-kebab-dots" aria-hidden="true"></span>
										</button>
										<?php
											$invoice_rel = !empty($row['invoice_pdf_path']) ? ltrim((string)$row['invoice_pdf_path'], '/') : '';
											$has_invoice = ($invoice_rel !== '' && is_file(FCPATH . $invoice_rel));
										?>
										<ul class="dropdown-menu dropdown-menu-end shadow-sm">
											<li>
												<a class="dropdown-item" href="<?php echo base_url('purchase-in/receipts/view/' . (int)$row['id']); ?>">
													<i class="isax isax-eye me-2"></i>View
												</a>
											</li>
											<li>
												<a class="dropdown-item" href="<?php echo base_url('purchase-in/receipts/edit/' . (int)$row['id']); ?>">
													<i class="isax isax-edit-2 me-2"></i>Edit
												</a>
											</li>
											<li>
												<form method="post" action="<?php echo base_url('purchase-in/receipts/delete/' . (int)$row['id']); ?>" onsubmit="return confirm('Delete this purchase receipt and reverse its stock? The action is logged with who deleted it and when.');">
													<button type="submit" class="dropdown-item text-danger">
														<i class="isax isax-trash me-2"></i>Delete
													</button>
												</form>
											</li>
											<?php if ($has_invoice): ?>
												<li>
													<a class="dropdown-item" href="<?php echo base_url('purchase-in/receipts/pdf/' . (int)$row['id']); ?>" target="_blank" rel="noopener">
														<i class="isax isax-document-download me-2"></i>View Invoice
													</a>
												</li>
											<?php else: ?>
												<li>
													<a class="dropdown-item" href="<?php echo base_url('purchase-in/receipts/pdf/' . (int)$row['id']); ?>" target="_blank" rel="noopener">
														<i class="isax isax-document-text me-2"></i>Generate Invoice
													</a>
												</li>
											<?php endif; ?>
										</ul>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else:
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 10,
							'icon' => 'receipt-item',
							'message' => 'No purchase receipts found.',
							'submessage' => 'Receive delivery from a pending PO.',
						));
					endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<div class="erp-pager">
		<div class="erp-pager-meta">
			<?php
			if (!empty($items) && $total_items > 0) {
				$from = (($current_page - 1) * $per_page) + 1;
				$to = min($current_page * $per_page, $total_items);
				echo 'Showing ' . $from . '–' . $to . ' of ' . $total_items;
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
							<a class="page-link" href="<?php echo base_url('purchase-in/receipts?' . http_build_query(array_merge($filters, array('page' => $current_page - 1, 'per_page' => $per_page)))); ?>">&lsaquo;</a>
						</li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
					<?php endif; ?>
					<?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
						<li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
							<?php if ($i == $current_page): ?>
								<span class="page-link"><?php echo $i; ?></span>
							<?php else: ?>
								<a class="page-link" href="<?php echo base_url('purchase-in/receipts?' . http_build_query(array_merge($filters, array('page' => $i, 'per_page' => $per_page)))); ?>"><?php echo $i; ?></a>
							<?php endif; ?>
						</li>
					<?php endfor; ?>
					<?php if ($current_page < $total_pages): ?>
						<li class="page-item">
							<a class="page-link" href="<?php echo base_url('purchase-in/receipts?' . http_build_query(array_merge($filters, array('page' => $current_page + 1, 'per_page' => $per_page)))); ?>">&rsaquo;</a>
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
