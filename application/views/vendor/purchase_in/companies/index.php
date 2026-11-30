<?php
ob_start();
?>
<a href="<?php echo base_url('purchase-in/companies/add'); ?>" class="btn btn-primary btn-sm">
	<i class="isax isax-add me-1"></i>Add Company
</a>
<?php
$companies_actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Companies',
	'subtitle' => 'Home · Purchase In · Companies',
	'back_url' => base_url('dashboard'),
	'actions_html' => $companies_actions
));
$filters = isset($filters) && is_array($filters) ? $filters : array();
$total_items = isset($total_items) ? (int)$total_items : (!empty($items) ? count($items) : 0);
$current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
$per_page = isset($per_page) ? max(1, (int)$per_page) : 20;
$total_pages = isset($total_pages) ? (int)$total_pages : 1;
$reset_url = base_url('purchase-in/companies');
?>

<?php if ($this->session->flashdata('success')): ?>
	<div class="alert alert-success py-2"><?php echo htmlspecialchars((string)$this->session->flashdata('success')); ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
	<div class="alert alert-danger py-2"><?php echo htmlspecialchars((string)$this->session->flashdata('error')); ?></div>
<?php endif; ?>

<form method="get" action="<?php echo base_url('purchase-in/companies'); ?>" class="erp-filter-bar">
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>" placeholder="Name, contact, email, GST, city...">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Status</label>
			<select name="status" class="form-select select">
				<option value="">All Status</option>
				<option value="1" <?php echo (isset($filters['status']) && (string)$filters['status'] === '1') ? 'selected' : ''; ?>>Active</option>
				<option value="0" <?php echo (isset($filters['status']) && (string)$filters['status'] === '0') ? 'selected' : ''; ?>>Inactive</option>
			</select>
		</div>
		<div class="erp-filter-actions">
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo htmlspecialchars($reset_url); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
</form>

<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Companies</h6>
		<div class="erp-table-meta"><?php echo $total_items; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>#</th>
						<th>Company</th>
						<th>Contact</th>
						<th>Email</th>
						<th>GST No.</th>
						<th>City</th>
						<th>Status</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($items)): ?>
						<?php $sr = (($current_page - 1) * $per_page) + 1; foreach ($items as $row): ?>
							<?php
								$contact = trim((string)($row['contact_person_name'] ?: ''));
								$phone = trim((string)($row['contact_person_number'] ?: ''));
								$contact_line = $contact !== '' ? $contact : '-';
								if ($phone !== '') {
									$contact_line .= ($contact !== '' ? ' · ' : '') . $phone;
								}
							?>
							<tr>
								<td class="text-nowrap"><?php echo $sr++; ?></td>
								<td class="text-nowrap"><span class="fw-semibold"><?php echo htmlspecialchars((string)$row['company_name']); ?></span></td>
								<td class="text-nowrap"><?php echo htmlspecialchars($contact_line); ?></td>
								<td class="text-nowrap"><?php echo htmlspecialchars((string)($row['email'] ?: '-')); ?></td>
								<td class="text-nowrap"><?php echo htmlspecialchars((string)($row['gst_no'] ?: '-')); ?></td>
								<td class="text-nowrap"><?php echo htmlspecialchars((string)($row['city_name'] ?: '-')); ?></td>
								<td class="text-nowrap">
									<?php if ((int)$row['status'] === 1): ?>
										<span class="erp-badge erp-badge-green">Active</span>
									<?php else: ?>
										<span class="erp-badge erp-badge-gray">Inactive</span>
									<?php endif; ?>
								</td>
								<td class="text-end text-nowrap">
									<div class="dropdown erp-row-actions d-inline-block">
										<button type="button" class="btn btn-sm erp-kebab-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Actions">
											<span class="erp-kebab-dots" aria-hidden="true"></span>
										</button>
										<ul class="dropdown-menu dropdown-menu-end shadow-sm">
											<li>
												<a class="dropdown-item" href="<?php echo base_url('purchase-in/companies/edit/' . (int)$row['id']); ?>">
													<i class="isax isax-edit me-2"></i>Edit
												</a>
											</li>
											<li>
												<a class="dropdown-item text-danger" href="<?php echo base_url('purchase-in/companies/delete/' . (int)$row['id']); ?>" onclick="return confirm('Delete this company?');">
													<i class="isax isax-trash me-2"></i>Delete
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
						<a href="<?php echo base_url('purchase-in/companies/add'); ?>">Add your first company</a>
						<?php
						$empty_action = ob_get_clean();
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 8,
							'icon' => 'buildings',
							'message' => 'No companies found.',
							'action_html' => $empty_action,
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
							<a class="page-link" href="<?php echo base_url('purchase-in/companies?' . http_build_query(array_merge($filters, array('page' => $current_page - 1, 'per_page' => $per_page)))); ?>">&lsaquo;</a>
						</li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
					<?php endif; ?>
					<?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
						<li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
							<?php if ($i == $current_page): ?>
								<span class="page-link"><?php echo $i; ?></span>
							<?php else: ?>
								<a class="page-link" href="<?php echo base_url('purchase-in/companies?' . http_build_query(array_merge($filters, array('page' => $i, 'per_page' => $per_page)))); ?>"><?php echo $i; ?></a>
							<?php endif; ?>
						</li>
					<?php endfor; ?>
					<?php if ($current_page < $total_pages): ?>
						<li class="page-item">
							<a class="page-link" href="<?php echo base_url('purchase-in/companies?' . http_build_query(array_merge($filters, array('page' => $current_page + 1, 'per_page' => $per_page)))); ?>">&rsaquo;</a>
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
