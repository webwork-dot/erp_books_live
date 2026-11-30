<?php
ob_start();
?>
<a href="<?php echo base_url('classes/add'); ?>" class="btn btn-primary btn-sm">
	<i class="isax isax-add me-1"></i>Add Class
</a>
<?php
$classes_actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Manage Classes',
	'subtitle' => 'Home · Classes',
	'back_url' => base_url('dashboard'),
	'actions_html' => $classes_actions
));
$filters = isset($filters) && is_array($filters) ? $filters : array();
$total_classes = isset($total_classes) ? (int)$total_classes : 0;
$current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
$per_page = isset($per_page) ? max(1, (int)$per_page) : 10;
$total_pages = isset($total_pages) ? (int)$total_pages : 0;
?>

<?php echo form_open(base_url('classes'), array('method' => 'get', 'class' => 'erp-filter-bar')); ?>
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>" placeholder="Class name...">
			</div>
		</div>
		<div class="erp-filter-actions">
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo base_url('classes'); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
<?php echo form_close(); ?>

<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Classes</h6>
		<div class="erp-table-meta"><?php echo $total_classes; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>#</th>
						<th>Class Name</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($classes)): ?>
						<?php $sr_no = (($current_page - 1) * $per_page) + 1; foreach ($classes as $class): ?>
							<tr>
								<td class="text-nowrap"><?php echo $sr_no++; ?></td>
								<td class="text-nowrap"><span class="fw-semibold"><?php echo htmlspecialchars($class['class_name']); ?></span></td>
								<td class="text-end text-nowrap">
									<div class="dropdown erp-row-actions d-inline-block">
										<button type="button" class="btn btn-sm erp-kebab-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Actions">
											<span class="erp-kebab-dots" aria-hidden="true"></span>
										</button>
										<ul class="dropdown-menu dropdown-menu-end shadow-sm">
											<li>
												<a class="dropdown-item" href="<?php echo base_url('classes/edit/' . $class['id']); ?>">
													<i class="isax isax-edit me-2"></i>Edit
												</a>
											</li>
											<li>
												<a class="dropdown-item text-danger" href="<?php echo base_url('classes/delete/' . $class['id']); ?>" onclick="return confirm('Are you sure you want to delete this class?');">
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
						<a href="<?php echo base_url('classes/add'); ?>">Add your first class</a>
						<?php
						$empty_action = ob_get_clean();
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 3,
							'icon' => 'teacher',
							'message' => 'No classes found.',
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
			if (!empty($classes) && $total_classes > 0) {
				$from = (($current_page - 1) * $per_page) + 1;
				$to = min($current_page * $per_page, $total_classes);
				echo 'Showing ' . $from . '–' . $to . ' of ' . $total_classes;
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
							<a class="page-link" href="<?php echo base_url('classes?' . http_build_query(array_merge($filters, array('page' => $current_page - 1)))); ?>">&lsaquo;</a>
						</li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
					<?php endif; ?>
					<?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
						<li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
							<?php if ($i == $current_page): ?>
								<span class="page-link"><?php echo $i; ?></span>
							<?php else: ?>
								<a class="page-link" href="<?php echo base_url('classes?' . http_build_query(array_merge($filters, array('page' => $i)))); ?>"><?php echo $i; ?></a>
							<?php endif; ?>
						</li>
					<?php endfor; ?>
					<?php if ($current_page < $total_pages): ?>
						<li class="page-item">
							<a class="page-link" href="<?php echo base_url('classes?' . http_build_query(array_merge($filters, array('page' => $current_page + 1)))); ?>">&rsaquo;</a>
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
