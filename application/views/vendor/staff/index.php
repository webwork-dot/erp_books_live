<div class="d-flex d-block align-items-center justify-content-between flex-wrap gap-3 mb-3">
	<div>
		<h6>Staff</h6>
	</div>
	<div>
		<a href="<?php echo base_url('staff/add'); ?>" class="btn btn-primary">Add Staff</a>
	</div>
</div>

<div class="card mb-3">
	<div class="card-body">
		<?php echo form_open('staff', array('method' => 'get', 'class' => 'row g-3')); ?>
			<div class="col-md-3">
				<input type="text" class="form-control" name="search" placeholder="Search name/username/email" value="<?php echo htmlspecialchars(isset($filters['search']) ? $filters['search'] : ''); ?>">
			</div>
			<div class="col-md-2">
				<select class="form-select" name="status">
					<option value="">All Status</option>
					<option value="1" <?php echo (isset($filters['status']) && (string)$filters['status'] === '1') ? 'selected' : ''; ?>>Active</option>
					<option value="0" <?php echo (isset($filters['status']) && (string)$filters['status'] === '0') ? 'selected' : ''; ?>>Inactive</option>
				</select>
			</div>
			<div class="col-md-3 d-flex align-items-end gap-2">
				<button type="submit" class="btn btn-primary">Filter</button>
				<a href="<?php echo base_url('staff'); ?>" class="btn btn-outline">Reset</a>
			</div>
		<?php echo form_close(); ?>
	</div>
</div>

<div class="card">
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered align-middle">
				<thead>
					<tr>
						<th>Name</th>
						<th>Username</th>
						<th>Email</th>
						<th>Modules</th>
						<th>Warehouses</th>
						<th>Access</th>
						<th>Status</th>
						<th>Last Login</th>
						<th width="140">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($staff_list)): ?>
						<tr>
							<td colspan="9" class="text-center text-muted py-4">No staff members yet.</td>
						</tr>
					<?php else: ?>
						<?php foreach ($staff_list as $row): ?>
							<?php
								$module_labels = array();
								foreach ((array) $row['module_keys'] as $mk) {
									$module_labels[] = isset($module_definitions[$mk]) ? $module_definitions[$mk] : $mk;
								}
								$wh_count = count((array) $row['warehouse_ids']);
								$is_app_only = !empty($row['app_only']) && (int)$row['app_only'] === 1;
								$ctype = !empty($row['app_counter_type']) ? (string)$row['app_counter_type'] : '';
								$ctype_label = $ctype === 'store' ? 'Store' : ($ctype === 'stall' ? 'Stall' : ($ctype === 'school' ? 'School' : ''));
							?>
							<tr>
								<td><?php echo htmlspecialchars($row['name']); ?></td>
								<td><?php echo htmlspecialchars($row['username']); ?></td>
								<td><?php echo htmlspecialchars($row['email'] ? $row['email'] : '—'); ?></td>
								<td>
									<small><?php echo $module_labels ? htmlspecialchars(implode(', ', array_slice($module_labels, 0, 4))) : '—'; ?>
									<?php if (count($module_labels) > 4): ?>
										+<?php echo count($module_labels) - 4; ?> more
									<?php endif; ?></small>
								</td>
								<td><?php echo $wh_count > 0 ? (int) $wh_count . ' assigned' : '—'; ?></td>
								<td>
									<?php if ($is_app_only): ?>
										<span class="badge bg-info text-dark" title="POS app login only">App<?php echo $ctype_label !== '' ? ' · ' . htmlspecialchars($ctype_label) : ''; ?></span>
									<?php else: ?>
										<span class="badge bg-light text-dark border">Web</span>
									<?php endif; ?>
								</td>
								<td>
									<span class="badge <?php echo ((int)$row['status'] === 1) ? 'bg-success' : 'bg-secondary'; ?>">
										<?php echo ((int)$row['status'] === 1) ? 'Active' : 'Inactive'; ?>
									</span>
								</td>
								<td><?php echo !empty($row['last_login']) ? htmlspecialchars($row['last_login']) : '—'; ?></td>
								<td>
									<a href="<?php echo base_url('staff/edit/' . (int)$row['id']); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
									<a href="<?php echo base_url('staff/delete/' . (int)$row['id']); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this staff member?');">Delete</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<?php if (!empty($total_pages) && $total_pages > 1): ?>
			<nav class="mt-3">
				<ul class="pagination mb-0">
					<?php for ($i = 1; $i <= $total_pages; $i++): ?>
						<?php
							$qs = $_GET;
							$qs['page'] = $i;
							$url = base_url('staff?' . http_build_query($qs));
						?>
						<li class="page-item <?php echo ($i === (int)$current_page) ? 'active' : ''; ?>">
							<a class="page-link" href="<?php echo $url; ?>"><?php echo $i; ?></a>
						</li>
					<?php endfor; ?>
				</ul>
			</nav>
		<?php endif; ?>
	</div>
</div>
