<?php
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Activity Logs',
	'subtitle' => 'Home · Purchase In · Logs',
	'back_url' => base_url('dashboard')
));
$filters = isset($filters) && is_array($filters) ? $filters : array();
$total_items = isset($total_items) ? (int)$total_items : (!empty($items) ? count($items) : 0);
$current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
$per_page = isset($per_page) ? max(1, (int)$per_page) : 20;
$total_pages = isset($total_pages) ? (int)$total_pages : 1;
$log_extra = 0;
foreach (array('action', 'date_from', 'date_to') as $ek) {
	if (!empty($filters[$ek])) $log_extra++;
}
// entity_type sits in the primary row — don't count it toward More filters badge
$reset_url = base_url('purchase-in/logs');
$action_options = array(
	'create' => 'Create',
	'update' => 'Update',
	'delete' => 'Delete',
	'receive' => 'Receive',
);
?>

<form method="get" action="<?php echo base_url('purchase-in/logs'); ?>" class="erp-filter-bar <?php echo $log_extra > 0 ? 'is-expanded' : ''; ?>">
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>" placeholder="Label, action, actor, details...">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Entity</label>
			<select name="entity_type" class="form-select select">
				<option value="">All Entities</option>
				<?php if (!empty($entity_types)): foreach ($entity_types as $etype): ?>
					<option value="<?php echo htmlspecialchars((string)$etype); ?>" <?php echo (isset($filters['entity_type']) && $filters['entity_type'] === $etype) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars(ucwords(str_replace('_', ' ', (string)$etype))); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-actions">
			<button type="button" class="erp-filter-more">
				<i class="isax isax-filter"></i>
				<span class="erp-filter-more-label"><?php echo $log_extra > 0 ? 'Fewer filters' : 'More filters'; ?></span>
				<span class="erp-filter-badge <?php echo $log_extra ? '' : 'is-zero'; ?>"><?php echo $log_extra ?: ''; ?></span>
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
			<label class="erp-filter-label">Action</label>
			<select name="action" class="form-select select">
				<option value="">All Actions</option>
				<?php foreach ($action_options as $aval => $alabel): ?>
					<option value="<?php echo htmlspecialchars($aval); ?>" <?php echo (isset($filters['action']) && $filters['action'] === $aval) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($alabel); ?>
					</option>
				<?php endforeach; ?>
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
		<h6>Activity Logs</h6>
		<div class="erp-table-meta"><?php echo $total_items; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>#</th>
						<th>When</th>
						<th>Entity</th>
						<th>Action</th>
						<th>Label</th>
						<th>By</th>
						<th>Details</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($items)): ?>
						<?php $sr = (($current_page - 1) * $per_page) + 1; foreach ($items as $row): ?>
							<?php
								$detail_lines = purchase_activity_detail_lines(!empty($row['meta_json']) ? $row['meta_json'] : '');
								$meta = !empty($detail_lines) ? implode(' · ', $detail_lines) : '';
								$entity_label = ucwords(str_replace('_', ' ', (string)$row['entity_type']));
							?>
							<tr>
								<td class="text-nowrap"><?php echo $sr++; ?></td>
								<td class="text-nowrap"><?php echo !empty($row['created_at']) ? date('d M Y H:i', strtotime($row['created_at'])) : '-'; ?></td>
								<td class="text-nowrap"><span class="erp-badge erp-badge-gray"><?php echo htmlspecialchars($entity_label); ?></span></td>
								<td class="text-nowrap"><?php echo htmlspecialchars((string)($row['action_label'] ?: $row['action'])); ?></td>
								<td class="text-nowrap"><span class="fw-semibold"><?php echo htmlspecialchars((string)($row['entity_label'] ?: '-')); ?></span></td>
								<td class="text-nowrap"><?php echo htmlspecialchars((string)($row['actor_name'] ?: '-')); ?></td>
								<td>
									<?php if (!empty($detail_lines)): ?>
										<div class="small">
											<?php foreach ($detail_lines as $detail): ?>
												<div><?php echo htmlspecialchars($detail); ?></div>
											<?php endforeach; ?>
										</div>
									<?php else: ?>
										<span class="text-muted">-</span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else:
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 7,
							'icon' => 'document-text',
							'message' => 'No activity found.',
							'submessage' => 'Logs appear when you create or update purchase-in records.',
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
							<a class="page-link" href="<?php echo base_url('purchase-in/logs?' . http_build_query(array_merge($filters, array('page' => $current_page - 1, 'per_page' => $per_page)))); ?>">&lsaquo;</a>
						</li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
					<?php endif; ?>
					<?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
						<li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
							<?php if ($i == $current_page): ?>
								<span class="page-link"><?php echo $i; ?></span>
							<?php else: ?>
								<a class="page-link" href="<?php echo base_url('purchase-in/logs?' . http_build_query(array_merge($filters, array('page' => $i, 'per_page' => $per_page)))); ?>"><?php echo $i; ?></a>
							<?php endif; ?>
						</li>
					<?php endfor; ?>
					<?php if ($current_page < $total_pages): ?>
						<li class="page-item">
							<a class="page-link" href="<?php echo base_url('purchase-in/logs?' . http_build_query(array_merge($filters, array('page' => $current_page + 1, 'per_page' => $per_page)))); ?>">&rsaquo;</a>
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
