<?php
ob_start();
?>
<a href="<?php echo base_url('branches/add'); ?>" class="btn btn-primary btn-sm">
	<i class="isax isax-add me-1"></i>Add Branch
</a>
<?php
$branches_actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Manage School Branches',
	'subtitle' => 'Home · Branches',
	'back_url' => base_url('dashboard'),
	'actions_html' => $branches_actions
));
$filters = isset($filters) && is_array($filters) ? $filters : array();
$total_branches = isset($total_branches) ? (int)$total_branches : 0;
$current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
$per_page = isset($per_page) ? max(1, (int)$per_page) : 10;
$total_pages = isset($total_pages) ? (int)$total_pages : 0;
?>

<?php echo form_open(base_url('branches'), array('method' => 'get', 'class' => 'erp-filter-bar')); ?>
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>" placeholder="Branch name, address...">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">School</label>
			<select name="school_id" class="form-select">
				<option value="">All Schools</option>
				<?php if (!empty($schools)): ?>
					<?php foreach ($schools as $school): ?>
						<option value="<?php echo $school['id']; ?>" <?php echo (isset($filters['school_id']) && $filters['school_id'] == $school['id']) ? 'selected' : ''; ?>>
							<?php echo htmlspecialchars($school['school_name']); ?>
						</option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Status</label>
			<select name="status" class="form-select">
				<option value="">All Status</option>
				<option value="active" <?php echo (isset($filters['status']) && $filters['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
				<option value="inactive" <?php echo (isset($filters['status']) && $filters['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
			</select>
		</div>
		<div class="erp-filter-actions">
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo base_url('branches'); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
<?php echo form_close(); ?>

<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Branches</h6>
		<div class="erp-table-meta"><?php echo $total_branches; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>#</th>
						<th>School</th>
						<th>Branch</th>
						<th>Address</th>
						<th>Location</th>
						<th>Payment Required?</th>
						<th>Deliver at School?</th>
						<th>Status</th>
						<th>Created</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($branches)): ?>
						<?php $sr_no = (($current_page - 1) * $per_page) + 1; foreach ($branches as $branch): ?>
							<?php
								$address_text = isset($branch['address']) ? trim(preg_replace('/\s+/', ' ', (string)$branch['address'])) : '';
							?>
							<tr>
								<td class="text-nowrap"><?php echo $sr_no++; ?></td>
								<td class="text-nowrap"><span class="fw-semibold"><?php echo htmlspecialchars($branch['school_name']); ?></span></td>
								<td class="text-nowrap"><span class="fw-semibold"><?php echo htmlspecialchars($branch['branch_name']); ?></span></td>
								<td><span class="erp-cell-clamp" title="<?php echo htmlspecialchars($address_text !== '' ? $address_text : '-'); ?>"><?php echo $address_text !== '' ? htmlspecialchars($address_text) : '-'; ?></span></td>
								<td class="text-nowrap">
									<?php echo htmlspecialchars($branch['city_name']); ?>, <?php echo htmlspecialchars($branch['state_name']); ?><?php if (!empty($branch['pincode'])): ?><span class="text-muted"> · <?php echo htmlspecialchars($branch['pincode']); ?></span><?php endif; ?>
								</td>
								<td>
									<div class="form-check form-switch mb-0">
										<input class="form-check-input payment-required-toggle border-primary" type="checkbox"
											data-branch-id="<?php echo $branch['id']; ?>"
											<?php echo (isset($branch['is_payment_required']) && $branch['is_payment_required'] == 1) ? 'checked' : ''; ?>>
									</div>
								</td>
								<td>
									<div class="form-check form-switch mb-0">
										<input class="form-check-input deliver-at-school-toggle border-primary" type="checkbox"
											data-branch-id="<?php echo $branch['id']; ?>"
											<?php echo (!isset($branch['deliver_at_school']) || $branch['deliver_at_school'] == 1) ? 'checked' : ''; ?>>
									</div>
								</td>
								<td class="text-nowrap">
									<?php if ($branch['status'] == 'active'): ?>
										<span class="erp-badge erp-badge-green">Active</span>
									<?php else: ?>
										<span class="erp-badge erp-badge-red">Inactive</span>
									<?php endif; ?>
								</td>
								<td class="text-nowrap"><?php echo date('d M Y', strtotime($branch['created_at'])); ?></td>
								<td class="text-end text-nowrap">
									<div class="dropdown erp-row-actions d-inline-block">
										<button type="button" class="btn btn-sm erp-kebab-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Actions">
											<span class="erp-kebab-dots" aria-hidden="true"></span>
										</button>
										<ul class="dropdown-menu dropdown-menu-end shadow-sm">
											<li>
												<button type="button" class="dropdown-item qr-branch-btn" data-branch-id="<?php echo (int)$branch['id']; ?>">
													<i class="isax isax-scan-barcode me-2"></i>Download QR
												</button>
											</li>
											<li>
												<a class="dropdown-item" href="<?php echo base_url('branches/edit/' . $branch['id']); ?>">
													<i class="isax isax-edit me-2"></i>Edit
												</a>
											</li>
											<li>
												<a class="dropdown-item text-danger" href="<?php echo base_url('branches/delete/' . $branch['id']); ?>" onclick="return confirm('Are you sure you want to delete this branch?');">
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
						<a href="<?php echo base_url('branches/add'); ?>">Add your first branch</a>
						<?php
						$empty_action = ob_get_clean();
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 10,
							'icon' => 'building',
							'message' => 'No branches found.',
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
			if (!empty($branches) && $total_branches > 0) {
				$from = (($current_page - 1) * $per_page) + 1;
				$to = min($current_page * $per_page, $total_branches);
				echo 'Showing ' . $from . '–' . $to . ' of ' . $total_branches;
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
							<a class="page-link" href="<?php echo base_url('branches?' . http_build_query(array_merge($filters, array('page' => $current_page - 1)))); ?>">&lsaquo;</a>
						</li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
					<?php endif; ?>
					<?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
						<li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
							<?php if ($i == $current_page): ?>
								<span class="page-link"><?php echo $i; ?></span>
							<?php else: ?>
								<a class="page-link" href="<?php echo base_url('branches?' . http_build_query(array_merge($filters, array('page' => $i)))); ?>"><?php echo $i; ?></a>
							<?php endif; ?>
						</li>
					<?php endfor; ?>
					<?php if ($current_page < $total_pages): ?>
						<li class="page-item">
							<a class="page-link" href="<?php echo base_url('branches?' . http_build_query(array_merge($filters, array('page' => $current_page + 1)))); ?>">&rsaquo;</a>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
	document.querySelectorAll('.payment-required-toggle').forEach(function(toggle) {
		toggle.addEventListener('change', function() {
			const branchId = this.getAttribute('data-branch-id');
			const isRequired = this.checked ? 1 : 0;

			fetch('<?php echo base_url('branches/toggle_payment_required'); ?>', {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: 'branch_id=' + branchId + '&status=' + isRequired
			})
			.then(function(response) { return response.json(); })
			.then(function(data) {
				if (data.status !== 'success') {
					toggle.checked = !toggle.checked;
					alert(data.message || 'Failed to update payment required status');
				}
			})
			.catch(function() {
				toggle.checked = !toggle.checked;
				alert('An error occurred. Please try again.');
			});
		});
	});

	document.querySelectorAll('.deliver-at-school-toggle').forEach(function(toggle) {
		toggle.addEventListener('change', function() {
			const branchId = this.getAttribute('data-branch-id');
			const isEnabled = this.checked ? 1 : 0;

			fetch('<?php echo base_url('branches/toggle_deliver_at_school'); ?>', {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: 'branch_id=' + branchId + '&status=' + isEnabled
			})
			.then(function(response) { return response.json(); })
			.then(function(data) {
				if (data.status !== 'success') {
					toggle.checked = !toggle.checked;
					alert(data.message || 'Failed to update deliver at school status');
				}
			})
			.catch(function() {
				toggle.checked = !toggle.checked;
				alert('An error occurred. Please try again.');
			});
		});
	});
});
</script>

<!-- Branch QR Code Modal -->
<div class="modal fade" id="qrCodeModal" tabindex="-1" aria-labelledby="qrCodeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-md modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="qrCodeModalLabel">Download QR Codes</h6>
				<button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body py-3" id="qrCodeContent" style="max-height: 70vh; overflow-y: auto;"></div>
			<div class="modal-footer py-2">
				<button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<style>
.qr-grid {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
	gap: 1.5rem;
	justify-items: center;
	margin-top: 1rem;
}
.qr-card {
	background: #fff;
	border: 1px solid #e2e8f0;
	border-radius: 12px;
	padding: 1rem;
	text-align: center;
	box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.02);
	transition: all 0.2s ease-in-out;
	width: 100%;
	max-width: 240px;
}
.qr-card:hover {
	transform: translateY(-4px);
	box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
	border-color: #cbd5e1;
}
.qr-placeholder {
	width: 100%;
	height: 140px;
	margin-bottom: 0.75rem;
	border-radius: 8px;
	border: 1px solid #e2e8f0;
	background: #f8fafc;
	display: flex;
	align-items: center;
	justify-content: center;
}
.qr-placeholder i { font-size: 2.8rem; color: #64748b; }
.qr-card-title { font-size: 0.9rem; font-weight: 600; color: #1e293b; margin-bottom: 0.25rem; line-height: 1.25; }
.qr-card-subtitle { font-size: 0.75rem; color: #64748b; margin-bottom: 0.75rem; }
.qr-card .btn-download { width: 100%; font-weight: 500; font-size: 0.8rem; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
	const qrCodeModal = new bootstrap.Modal(document.getElementById('qrCodeModal'));

	document.querySelectorAll('.qr-branch-btn').forEach(function(btn) {
		btn.addEventListener('click', function() {
			loadBranchQrCodes(this.getAttribute('data-branch-id'));
		});
	});

	function loadBranchQrCodes(branchId) {
		fetch('<?php echo base_url('branches/get_branch_details/'); ?>' + branchId)
			.then(function(response) { return response.json(); })
			.then(function(data) {
				if (!data.success) {
					alert(data.message || 'Failed to load branch details');
					return;
				}
				const branch = data.branch;
				const boards = branch.boards || [];
				if (boards.length <= 1) {
					const boardId = boards.length === 1 ? boards[0].id : '';
					window.location.href = '<?php echo base_url('schools/download_branch_qr/'); ?>' + branch.id + (boardId ? '/' + boardId : '');
				} else {
					document.getElementById('qrCodeContent').innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2 text-muted">Loading options...</p></div>';
					qrCodeModal.show();
					displayBranchQrCodes(branch);
				}
			})
			.catch(function() {
				alert('An error occurred while loading. Please try again.');
			});
	}

	function displayBranchQrCodes(branch) {
		const modalContent = document.getElementById('qrCodeContent');
		document.getElementById('qrCodeModalLabel').textContent = 'Download QR Codes - ' + (branch.branch_name || 'Branch');
		let html = '<h6 class="text-primary border-bottom pb-2 mb-3"><i class="isax isax-building-3 me-2"></i>Branch QR Codes</h6><div class="qr-grid">';
		if (branch.boards && branch.boards.length > 0) {
			branch.boards.forEach(function(board) {
				const downloadUrl = '<?php echo base_url('schools/download_branch_qr/'); ?>' + branch.id + '/' + board.id;
				html += '<div class="qr-card"><div class="qr-placeholder"><i class="isax isax-scan-barcode"></i></div>';
				html += '<div class="qr-card-title text-truncate">' + branch.branch_name + '</div>';
				html += '<div class="qr-card-subtitle">' + board.board_name + '</div>';
				html += '<a href="' + downloadUrl + '" class="btn btn-sm btn-primary btn-download"><i class="isax isax-import me-1"></i>Download QR</a></div>';
			});
		} else {
			const downloadUrl = '<?php echo base_url('schools/download_branch_qr/'); ?>' + branch.id;
			html += '<div class="qr-card"><div class="qr-placeholder"><i class="isax isax-scan-barcode"></i></div>';
			html += '<div class="qr-card-title text-truncate">' + branch.branch_name + '</div>';
			html += '<div class="qr-card-subtitle">Storefront</div>';
			html += '<a href="' + downloadUrl + '" class="btn btn-sm btn-primary btn-download"><i class="isax isax-import me-1"></i>Download QR</a></div>';
		}
		html += '</div>';
		modalContent.innerHTML = html;
	}
});
</script>
