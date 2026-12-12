<?php
ob_start();
?>
<div class="d-flex gap-2">
	<a href="<?php echo base_url('products/textbook/import'); ?>" class="btn btn-outline-primary btn-sm">
		<i class="isax isax-import me-1"></i> Bulk Import
	</a>
	<a href="<?php echo base_url('products/textbook/add'); ?>" class="btn btn-primary btn-sm">
		<i class="isax isax-add me-1"></i> Add Textbook
	</a>
</div>
<?php
$textbook_actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Manage Textbooks',
	'subtitle' => 'Home · Products · Textbooks',
	'back_url' => base_url('dashboard'),
	'actions_html' => $textbook_actions
));
$filters = isset($filters) && is_array($filters) ? $filters : array();
$total_textbooks = isset($total_textbooks) ? (int)$total_textbooks : 0;
$current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
$per_page = isset($per_page) ? max(1, (int)$per_page) : 10;
$total_pages = isset($total_pages) ? (int)$total_pages : 0;
$textbook_extra = 0;
if (!empty($filters['publisher_id'])) $textbook_extra++;
if (!empty($filters['board_id'])) $textbook_extra++;
if (!empty($filters['type_id'])) $textbook_extra++;
if (!empty($filters['grade_id'])) $textbook_extra++;
if (!empty($filters['age_id'])) $textbook_extra++;
$textbook_reset = base_url('products/textbook');
?>
<form method="get" action="<?php echo base_url('products/textbook'); ?>" class="erp-filter-bar <?php echo $textbook_extra > 0 ? 'is-expanded' : ''; ?>">
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>" placeholder="Product Name, ISBN, SKU...">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Status</label>
			<select name="status" class="form-select select">
				<option value="">All Status</option>
				<option value="active" <?php echo (isset($filters['status']) && $filters['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
				<option value="inactive" <?php echo (isset($filters['status']) && $filters['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
			</select>
		</div>
		<div class="erp-filter-actions">
			<button type="button" class="erp-filter-more">
				<i class="isax isax-filter"></i>
				<span class="erp-filter-more-label"><?php echo $textbook_extra > 0 ? 'Fewer filters' : 'More filters'; ?></span>
				<span class="erp-filter-badge <?php echo $textbook_extra ? '' : 'is-zero'; ?>"><?php echo $textbook_extra ?: ''; ?></span>
				<i class="isax isax-arrow-down-1 erp-filter-chevron"></i>
			</button>
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo htmlspecialchars($textbook_reset); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
	<div class="erp-filter-extra">
		<div class="erp-filter-field">
			<label class="erp-filter-label">Publisher</label>
			<select name="publisher_id" class="form-select select">
				<option value="">All Publishers</option>
				<?php if (!empty($publishers)): foreach ($publishers as $publisher): ?>
					<option value="<?php echo $publisher['id']; ?>" <?php echo (isset($filters['publisher_id']) && $filters['publisher_id'] == $publisher['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($publisher['name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Board</label>
			<select name="board_id" class="form-select select">
				<option value="">All Boards</option>
				<?php if (!empty($boards)): foreach ($boards as $board): ?>
					<option value="<?php echo $board['id']; ?>" <?php echo (isset($filters['board_id']) && $filters['board_id'] == $board['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($board['board_name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Type</label>
			<select name="type_id" class="form-select select">
				<option value="">All Types</option>
				<?php if (!empty($types)): foreach ($types as $type): ?>
					<option value="<?php echo $type['id']; ?>" <?php echo (isset($filters['type_id']) && $filters['type_id'] == $type['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($type['name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Grade</label>
			<select name="grade_id" class="form-select select">
				<option value="">All Grades</option>
				<?php if (!empty($grades)): foreach ($grades as $grade): ?>
					<option value="<?php echo $grade['id']; ?>" <?php echo (isset($filters['grade_id']) && $filters['grade_id'] == $grade['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($grade['name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Age</label>
			<select name="age_id" class="form-select select">
				<option value="">All Ages</option>
				<?php if (!empty($ages)): foreach ($ages as $age): ?>
					<option value="<?php echo $age['id']; ?>" <?php echo (isset($filters['age_id']) && $filters['age_id'] == $age['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($age['name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
	</div>
</form>

<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Textbooks</h6>
		<div class="erp-table-meta"><?php echo $total_textbooks; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>#</th>
						<th class="erp-thumb-col" aria-label="Image"></th>
						<th>Product Name</th>
						<th>Publisher</th>
						<th>Board</th>
						<th>Grade/Age</th>
						<th>Subject</th>
						<th>ISBN</th>
						<th>MRP</th>
						<th>Selling</th>
						<th>GST</th>
						<th>Status</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($textbook_list)): ?>
						<?php $sr_no = (($current_page - 1) * $per_page) + 1; foreach ($textbook_list as $textbook): ?>
							<?php
								$grade_age = '-';
								if ($textbook['grade_age_type'] == 'grade' && !empty($textbook['grades'])) {
									$names = array();
									foreach ($textbook['grades'] as $grade) { $names[] = $grade['name']; }
									$grade_age = 'Grade: ' . implode(', ', $names);
								} elseif ($textbook['grade_age_type'] == 'age' && !empty($textbook['ages'])) {
									$names = array();
									foreach ($textbook['ages'] as $age) { $names[] = $age['name']; }
									$grade_age = 'Age: ' . implode(', ', $names);
								}
								$subjects = '-';
								if (!empty($textbook['subjects'])) {
									$names = array();
									foreach ($textbook['subjects'] as $subject) { $names[] = $subject['name']; }
									$subjects = implode(', ', $names);
								}
							?>
							<tr>
								<td class="text-nowrap"><?php echo $sr_no++; ?></td>
								<td>
									<?php if (!empty($textbook['thumbnail'])): ?>
										<?php
										$stored_path = trim($textbook['thumbnail']);
										$image_url = (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0)
											? $stored_path
											: get_vendor_domain_url() . '/' . ltrim($stored_path, '/');
										?>
										<img class="erp-thumb" src="<?php echo $image_url; ?>" alt="" onerror="<?php echo vendor_product_img_fallback_onerror(); ?>">
									<?php else: ?>
										<img class="erp-thumb is-favicon-fallback" src="<?php echo htmlspecialchars(vendor_product_fallback_image_url()); ?>" alt="">
									<?php endif; ?>
								</td>
								<td>
									<span class="fw-semibold"><?php echo htmlspecialchars($textbook['product_name']); ?></span><?php if (!empty($textbook['sku'])): ?><span class="text-muted"> · SKU: <?php echo htmlspecialchars($textbook['sku']); ?></span><?php endif; ?>
								</td>
								<td class="text-nowrap"><?php echo htmlspecialchars($textbook['publisher_name'] ? $textbook['publisher_name'] : '-'); ?></td>
								<td class="text-nowrap"><?php echo htmlspecialchars($textbook['board_name'] ? $textbook['board_name'] : '-'); ?></td>
								<td><span class="erp-cell-clamp" title="<?php echo htmlspecialchars($grade_age); ?>"><?php echo htmlspecialchars($grade_age); ?></span></td>
								<td><span class="erp-cell-clamp" title="<?php echo htmlspecialchars($subjects); ?>"><?php echo htmlspecialchars($subjects); ?></span></td>
								<td class="text-nowrap"><?php echo !empty($textbook['isbn']) ? htmlspecialchars($textbook['isbn']) : '-'; ?></td>
								<td class="text-nowrap"><?php echo $textbook['mrp'] ? '₹' . number_format($textbook['mrp'], 2) : '-'; ?></td>
								<td class="text-nowrap"><?php echo $textbook['selling_price'] ? '₹' . number_format($textbook['selling_price'], 2) : '-'; ?></td>
								<td class="text-nowrap"><?php echo $textbook['gst_percentage'] ? number_format($textbook['gst_percentage'], 2) . '%' : '-'; ?></td>
								<td class="text-nowrap">
									<div class="form-check form-switch mb-0">
										<input class="form-check-input" type="checkbox" id="status-switch-tb-<?php echo $textbook['id']; ?>"
											<?php echo $textbook['status'] == 'active' ? 'checked' : ''; ?>
											onchange="toggleTextbookStatus(<?php echo $textbook['id']; ?>, '<?php echo $textbook['status']; ?>')">
									</div>
								</td>
								<td class="text-end text-nowrap">
									<div class="dropdown erp-row-actions d-inline-block">
										<button type="button" class="btn btn-sm erp-kebab-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Actions">
											<span class="erp-kebab-dots" aria-hidden="true"></span>
										</button>
										<ul class="dropdown-menu dropdown-menu-end shadow-sm">
											<li>
												<button type="button" class="dropdown-item" onclick='openDuplicateProductModal(<?php echo (int)$textbook['id']; ?>, <?php echo json_encode($textbook['product_name']); ?>, <?php echo json_encode(base_url('products/textbook/duplicate')); ?>, "textbook_id")'>
													<i class="isax isax-copy me-2"></i>Duplicate
												</button>
											</li>
											<li>
												<a class="dropdown-item" href="<?php echo base_url('products/textbook/edit/' . $textbook['id']); ?>">
													<i class="isax isax-edit me-2"></i>Edit
												</a>
											</li>
											<li>
												<a class="dropdown-item text-danger" href="<?php echo base_url('products/textbook/delete/' . $textbook['id']); ?>" onclick="return confirm('Are you sure you want to delete this textbook?');">
													<i class="isax isax-trash me-2"></i>Delete
												</a>
											</li>
										</ul>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else:
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 13,
							'icon' => 'box',
							'message' => 'No textbooks found.',
						));
					endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<div class="erp-pager">
		<div class="erp-pager-meta">
			<?php
			if (!empty($textbook_list) && $total_textbooks > 0) {
				$from = (($current_page - 1) * $per_page) + 1;
				$to = min($current_page * $per_page, $total_textbooks);
				echo 'Showing ' . $from . '–' . $to . ' of ' . $total_textbooks;
			} else {
				echo '0 records';
			}
			?>
		</div>
		<?php if ($total_pages > 1): ?>
			<nav aria-label="Page navigation">
				<ul class="pagination mb-0">
					<?php if ($current_page > 1): ?>
						<li class="page-item"><a class="page-link" href="<?php echo base_url('products/textbook?' . http_build_query(array_merge($filters, array('page' => $current_page - 1)))); ?>">&lsaquo;</a></li>
					<?php else: ?>
						<li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
					<?php endif; ?>
					<?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
						<li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
							<?php if ($i == $current_page): ?>
								<span class="page-link"><?php echo $i; ?></span>
							<?php else: ?>
								<a class="page-link" href="<?php echo base_url('products/textbook?' . http_build_query(array_merge($filters, array('page' => $i)))); ?>"><?php echo $i; ?></a>
							<?php endif; ?>
						</li>
					<?php endfor; ?>
					<?php if ($current_page < $total_pages): ?>
						<li class="page-item"><a class="page-link" href="<?php echo base_url('products/textbook?' . http_build_query(array_merge($filters, array('page' => $current_page + 1)))); ?>">&rsaquo;</a></li>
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
<?php $this->load->view('vendor/layouts/partials/duplicate_product_modal'); ?>
<script>
function toggleTextbookStatus(textbookId, currentStatus) {
	var newStatus = (currentStatus === 'active') ? 'inactive' : 'active';
	$.ajax({
		url: "<?php echo base_url('products/textbook/toggle_status'); ?>/" + textbookId,
		type: "POST",
		dataType: "json",
		data: {
			<?php echo $this->security->get_csrf_token_name(); ?>: "<?php echo $this->security->get_csrf_hash(); ?>"
		},
		success: function(r) {
			if (r.status !== 'success') {
				alert(r.message || 'Failed to update status');
				$('#status-switch-tb-' + textbookId).prop('checked', currentStatus === 'active');
			}
		},
		error: function() {
			alert('Something went wrong');
			$('#status-switch-tb-' + textbookId).prop('checked', currentStatus === 'active');
		}
	});
}
</script>
