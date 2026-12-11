<?php
ob_start();
?>
<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addGradeModal">
	<i class="isax isax-add me-1"></i>Add Grade
</button>
<?php
$grades_actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Grade Master',
	'subtitle' => 'Home · Schools · Grades',
	'back_url' => base_url('schools'),
	'actions_html' => $grades_actions
));
$total_grades = isset($total_grades) ? (int)$total_grades : (!empty($grades) ? count($grades) : 0);
?>

<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Grades</h6>
		<div class="erp-table-meta"><?php echo $total_grades; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>#</th>
						<th>Grade Name</th>
						<th>Description</th>
						<th>Status</th>
						<th>Created</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($grades)): ?>
						<?php $sr = 1; foreach ($grades as $grade): ?>
							<tr>
								<td class="text-nowrap"><?php echo $sr++; ?></td>
								<td class="text-nowrap"><span class="fw-semibold"><?php echo htmlspecialchars($grade['name']); ?></span></td>
								<td><?php echo !empty($grade['description']) ? htmlspecialchars($grade['description']) : '<span class="text-muted">—</span>'; ?></td>
								<td class="text-nowrap">
									<?php if ($grade['status'] == 'active'): ?>
										<span class="erp-badge erp-badge-green">Active</span>
									<?php else: ?>
										<span class="erp-badge erp-badge-gray">Inactive</span>
									<?php endif; ?>
								</td>
								<td class="text-nowrap"><?php echo !empty($grade['created_at']) ? date('d M Y', strtotime($grade['created_at'])) : '—'; ?></td>
								<td class="text-end text-nowrap">
									<div class="dropdown erp-row-actions d-inline-block">
										<button type="button" class="btn btn-sm erp-kebab-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Actions">
											<span class="erp-kebab-dots" aria-hidden="true"></span>
										</button>
										<ul class="dropdown-menu dropdown-menu-end shadow-sm">
											<li>
												<button type="button" class="dropdown-item" onclick="editGrade(<?php echo (int)$grade['id']; ?>, '<?php echo htmlspecialchars($grade['name'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars(!empty($grade['description']) ? $grade['description'] : '', ENT_QUOTES); ?>', '<?php echo htmlspecialchars($grade['status'], ENT_QUOTES); ?>')">
													<i class="isax isax-edit me-2"></i>Edit
												</button>
											</li>
											<li>
												<button type="button" class="dropdown-item text-danger" onclick="deleteGrade(<?php echo (int)$grade['id']; ?>, '<?php echo htmlspecialchars($grade['name'], ENT_QUOTES); ?>')">
													<i class="isax isax-trash me-2"></i>Delete
												</button>
											</li>
										</ul>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else:
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 6,
							'icon' => 'teacher',
							'message' => 'No grades found.',
							'submessage' => 'Add a grade to get started.',
						));
					endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<div class="erp-pager">
		<div class="erp-pager-meta"><?php echo $total_grades; ?> record<?php echo $total_grades === 1 ? '' : 's'; ?></div>
		<div></div>
	</div>
</div>

<!-- Add Grade Modal -->
<div class="modal fade" id="addGradeModal" tabindex="-1" aria-labelledby="addGradeModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="addGradeModalLabel">Add New Grade</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form id="addGradeForm">
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label">Grade Name <span class="text-danger">*</span></label>
						<input type="text" name="name" id="grade_name" class="form-control" placeholder="e.g. Class 1, Nursery, Grade 10" required>
						<div id="grade_name_error" class="text-danger fs-13 mt-1" style="display: none;"></div>
					</div>
					<div class="mb-3">
						<label class="form-label">Description</label>
						<textarea name="description" id="grade_description" class="form-control" rows="3"></textarea>
					</div>
					<div class="mb-0">
						<label class="form-label">Status</label>
						<select name="status" id="grade_status" class="form-select">
							<option value="active" selected>Active</option>
							<option value="inactive">Inactive</option>
						</select>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary">Add Grade</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Edit Grade Modal -->
<div class="modal fade" id="editGradeModal" tabindex="-1" aria-labelledby="editGradeModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="editGradeModalLabel">Edit Grade</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form id="editGradeForm">
				<input type="hidden" id="edit_grade_id" name="grade_id">
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label">Grade Name <span class="text-danger">*</span></label>
						<input type="text" name="name" id="edit_grade_name" class="form-control" required>
						<div id="edit_grade_name_error" class="text-danger fs-13 mt-1" style="display: none;"></div>
					</div>
					<div class="mb-3">
						<label class="form-label">Description</label>
						<textarea name="description" id="edit_grade_description" class="form-control" rows="3"></textarea>
					</div>
					<div class="mb-0">
						<label class="form-label">Status</label>
						<select name="status" id="edit_grade_status" class="form-select">
							<option value="active">Active</option>
							<option value="inactive">Inactive</option>
						</select>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary">Update Grade</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
document.getElementById('addGradeForm').addEventListener('submit', function(e) {
	e.preventDefault();
	saveGrade();
});

document.getElementById('editGradeForm').addEventListener('submit', function(e) {
	e.preventDefault();
	updateGrade();
});

function saveGrade() {
	var gradeName = document.getElementById('grade_name').value.trim();
	var gradeDescription = document.getElementById('grade_description').value.trim();
	var gradeStatus = document.getElementById('grade_status').value;
	var errorDiv = document.getElementById('grade_name_error');
	errorDiv.style.display = 'none';
	errorDiv.textContent = '';
	if (!gradeName) {
		errorDiv.textContent = 'Grade name is required.';
		errorDiv.style.display = 'block';
		return;
	}
	fetch('<?php echo base_url('schools/add_grade'); ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: 'name=' + encodeURIComponent(gradeName) + '&description=' + encodeURIComponent(gradeDescription) + '&status=' + encodeURIComponent(gradeStatus) + '&<?php echo $this->security->get_csrf_token_name(); ?>=<?php echo $this->security->get_csrf_hash(); ?>'
	})
	.then(function(response) { return response.json(); })
	.then(function(data) {
		if (data.status === 'success') {
			window.location.reload();
		} else {
			errorDiv.textContent = data.message || 'Failed to add grade.';
			errorDiv.style.display = 'block';
		}
	})
	.catch(function() {
		errorDiv.textContent = 'An error occurred. Please try again.';
		errorDiv.style.display = 'block';
	});
}

function editGrade(gradeId, gradeName, description, status) {
	document.getElementById('edit_grade_id').value = gradeId;
	document.getElementById('edit_grade_name').value = gradeName;
	document.getElementById('edit_grade_description').value = description || '';
	document.getElementById('edit_grade_status').value = (status === 'inactive') ? 'inactive' : 'active';
	var errorDiv = document.getElementById('edit_grade_name_error');
	errorDiv.style.display = 'none';
	errorDiv.textContent = '';
	new bootstrap.Modal(document.getElementById('editGradeModal')).show();
}

function updateGrade() {
	var gradeId = document.getElementById('edit_grade_id').value;
	var gradeName = document.getElementById('edit_grade_name').value.trim();
	var gradeDescription = document.getElementById('edit_grade_description').value.trim();
	var gradeStatus = document.getElementById('edit_grade_status').value;
	var errorDiv = document.getElementById('edit_grade_name_error');
	errorDiv.style.display = 'none';
	errorDiv.textContent = '';
	if (!gradeName) {
		errorDiv.textContent = 'Grade name is required.';
		errorDiv.style.display = 'block';
		return;
	}
	fetch('<?php echo base_url('schools/update_grade'); ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: 'grade_id=' + encodeURIComponent(gradeId) + '&name=' + encodeURIComponent(gradeName) + '&description=' + encodeURIComponent(gradeDescription) + '&status=' + encodeURIComponent(gradeStatus) + '&<?php echo $this->security->get_csrf_token_name(); ?>=<?php echo $this->security->get_csrf_hash(); ?>'
	})
	.then(function(response) { return response.json(); })
	.then(function(data) {
		if (data.status === 'success') {
			window.location.reload();
		} else {
			errorDiv.textContent = data.message || 'Failed to update grade.';
			errorDiv.style.display = 'block';
		}
	})
	.catch(function() {
		errorDiv.textContent = 'An error occurred. Please try again.';
		errorDiv.style.display = 'block';
	});
}

function deleteGrade(gradeId, gradeName) {
	Swal.fire({
		title: 'Are you sure?',
		text: 'You want to delete the grade "' + gradeName + '"? This action cannot be undone.',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#d33',
		cancelButtonColor: '#3085d6',
		confirmButtonText: 'Yes, delete it!',
		cancelButtonText: 'Cancel'
	}).then(function(result) {
		if (!result.isConfirmed) return;
		Swal.fire({
			title: 'Deleting...',
			text: 'Please wait while we delete the grade.',
			allowOutsideClick: false,
			showConfirmButton: false,
			willOpen: function() { Swal.showLoading(); }
		});
		fetch('<?php echo base_url('schools/delete_grade'); ?>', {
			method: 'POST',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
			body: 'grade_id=' + encodeURIComponent(gradeId) + '&<?php echo $this->security->get_csrf_token_name(); ?>=<?php echo $this->security->get_csrf_hash(); ?>'
		})
		.then(function(response) { return response.json(); })
		.then(function(data) {
			if (data.status === 'success') {
				Swal.fire({ title: 'Deleted!', text: 'Grade has been deleted successfully.', icon: 'success', timer: 2000, showConfirmButton: false })
					.then(function() { window.location.reload(); });
			} else {
				Swal.fire({ title: 'Error!', text: data.message || 'Failed to delete grade.', icon: 'error', confirmButtonText: 'OK' });
			}
		})
		.catch(function() {
			Swal.fire({ title: 'Error!', text: 'An error occurred. Please try again.', icon: 'error', confirmButtonText: 'OK' });
		});
	});
}
</script>
