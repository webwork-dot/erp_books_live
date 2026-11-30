<?php
ob_start();
?>
<div class="d-flex gap-2">
	<a href="<?php echo base_url('products/textbook/import'); ?>" class="btn btn-outline-primary">
		<i class="isax isax-import"></i> Bulk Import
	</a>
	<a href="<?php echo base_url('products/textbook/add'); ?>" class="btn btn-primary">
		<i class="isax isax-add"></i> Add New Textbook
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
?>

<?php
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

<!-- Textbook List -->
<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Textbooks</h6>
		<div class="erp-table-meta"><?php echo (int)$total_textbooks; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table erp-table">
				<thead>
					<tr>
						<th>Image</th>
						<th>Product Name</th>
						<th>Publisher</th>
						<th>Board</th>
						<th>Grade/Age</th>
						<th>Subject</th>
						<th>ISBN/SKU</th>
						<th>MRP</th>
						<th>Selling Price</th>
						<th>GST %</th>
						<th>Status</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($textbook_list)): ?>
						<?php foreach ($textbook_list as $textbook): ?>
							<tr>
								<td>
									<?php if (!empty($textbook['thumbnail'])): ?>
										<?php
										$stored_path = trim($textbook['thumbnail']);
										if (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0) {
											$image_url = $stored_path;
										} else {
											$image_url = get_vendor_domain_url() . '/' . ltrim($stored_path, '/');
										}
										?>
										<img src="<?php echo $image_url; ?>" alt="Textbook" style="width: 50px; height: 60px; object-fit: cover; border-radius: 4px;" onerror="this.onerror=null; this.src='<?php echo base_url('assets/template/img/placeholder-image.png'); ?>';">
									<?php else: ?>
										<div style="width: 50px; height: 60px; background: #f0f0f0; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
											<i class="isax isax-image" style="font-size: 20px; color: #999;"></i>
										</div>
									<?php endif; ?>
								</td>
								<td>
									<strong><?php echo htmlspecialchars($textbook['product_name']); ?></strong><?php if (!empty($textbook['sku'])): ?><span class="text-muted"> · SKU: <?php echo htmlspecialchars($textbook['sku']); ?></span><?php endif; ?>
								</td>
								<td><?php echo htmlspecialchars($textbook['publisher_name'] ? $textbook['publisher_name'] : '-'); ?></td>
								<td><?php echo htmlspecialchars($textbook['board_name'] ? $textbook['board_name'] : '-'); ?></td>
								<td>
									<?php if ($textbook['grade_age_type'] == 'grade' && !empty($textbook['grades'])): ?>
										<span class="badge badge-info">Grade: </span>
										<?php 
										$grade_names = array();
										foreach ($textbook['grades'] as $grade) {
											$grade_names[] = htmlspecialchars($grade['name']);
										}
										echo implode(', ', $grade_names);
										?>
									<?php elseif ($textbook['grade_age_type'] == 'age' && !empty($textbook['ages'])): ?>
										<span class="badge badge-info">Age: </span>
										<?php 
										$age_names = array();
										foreach ($textbook['ages'] as $age) {
											$age_names[] = htmlspecialchars($age['name']);
										}
										echo implode(', ', $age_names);
										?>
									<?php else: ?>
										<span class="text-muted">-</span>
									<?php endif; ?>
								</td>
								<td>
									<?php if (!empty($textbook['subjects'])): ?>
										<?php 
										$subject_names = array();
										foreach ($textbook['subjects'] as $subject) {
											$subject_names[] = htmlspecialchars($subject['name']);
										}
										echo implode(', ', $subject_names);
										?>
									<?php else: ?>
										<span class="text-muted">-</span>
									<?php endif; ?>
								</td>
								<td>
									<?php if (!empty($textbook['isbn'])): ?>
										<small><?php echo htmlspecialchars($textbook['isbn']); ?></small>
									<?php else: ?>
										<span class="text-muted">-</span>
									<?php endif; ?>
								</td>
								<td><?php echo $textbook['mrp'] ? '₹' . number_format($textbook['mrp'], 2) : '-'; ?></td>
								<td><strong><?php echo $textbook['selling_price'] ? '₹' . number_format($textbook['selling_price'], 2) : '-'; ?></strong></td>
								<td><?php echo $textbook['gst_percentage'] ? number_format($textbook['gst_percentage'], 2) . '%' : '-'; ?></td>
								<td>
									<div class="form-check form-switch mb-0">
										<input class="form-check-input" type="checkbox" id="status-switch-tb-<?php echo $textbook['id']; ?>"
											<?php echo $textbook['status'] == 'active' ? 'checked' : ''; ?>
											onchange="toggleTextbookStatus(<?php echo $textbook['id']; ?>, '<?php echo $textbook['status']; ?>')">
										<label class="form-check-label small" for="status-switch-tb-<?php echo $textbook['id']; ?>">
											<?php echo $textbook['status'] == 'active' ? 'Active' : 'Inactive'; ?>
										</label>
									</div>
								</td>
								<td class="text-end">
									<a href="<?php echo base_url('products/textbook/edit/' . $textbook['id']); ?>" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Edit">
										<i class="isax isax-edit"></i>
									</a>
									<a href="<?php echo base_url('products/textbook/delete/' . $textbook['id']); ?>" onclick="return confirm('Are you sure you want to delete this textbook?');" class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Delete">
										<i class="isax isax-trash"></i>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else:
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 12,
							'icon' => 'box',
							'message' => 'No textbooks found.',
						));
					endif; ?>
				</tbody>
			</table>
		</div>
		
		<?php if (!empty($textbook_list)): ?>
			<div class="erp-pager">
				<?php if ($total_pages > 1): ?>
					<nav aria-label="Page navigation">
						<ul class="pagination mb-0">
							<?php if ($current_page > 1): ?>
								<li class="page-item">
									<a class="page-link" href="<?php echo base_url('products/textbook?' . http_build_query(array_merge($filters, array('page' => $current_page - 1)))); ?>" aria-label="Previous">&lsaquo;</a>
								</li>
							<?php else: ?>
								<li class="page-item disabled">
									<span class="page-link">&lsaquo;</span>
								</li>
							<?php endif; ?>
							
							<?php for ($i = 1; $i <= $total_pages; $i++): ?>
								<?php if ($i == $current_page): ?>
									<li class="page-item active">
										<span class="page-link"><?php echo $i; ?></span>
									</li>
								<?php else: ?>
									<li class="page-item">
										<a class="page-link" href="<?php echo base_url('products/textbook?' . http_build_query(array_merge($filters, array('page' => $i)))); ?>"><?php echo $i; ?></a>
									</li>
								<?php endif; ?>
							<?php endfor; ?>
							
							<?php if ($current_page < $total_pages): ?>
								<li class="page-item">
									<a class="page-link" href="<?php echo base_url('products/textbook?' . http_build_query(array_merge($filters, array('page' => $current_page + 1)))); ?>" aria-label="Next">&rsaquo;</a>
								</li>
							<?php else: ?>
								<li class="page-item disabled">
									<span class="page-link">&rsaquo;</span>
								</li>
							<?php endif; ?>
						</ul>
					</nav>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</div>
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
			} else {
				$('#status-switch-tb-' + textbookId).siblings('.form-check-label').text(newStatus.charAt(0).toUpperCase() + newStatus.slice(1));
			}
		},
		error: function() {
			alert('Something went wrong');
			$('#status-switch-tb-' + textbookId).prop('checked', currentStatus === 'active');
		}
	});
}
</script>