<?php
ob_start();
?>
<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addBoardModal">
	<i class="isax isax-add me-1"></i>Add Board
</button>
<?php
$boards_actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Manage Boards',
	'subtitle' => 'Home · Schools · Boards',
	'back_url' => base_url('schools'),
	'actions_html' => $boards_actions
));
$total_boards = isset($total_boards) ? (int)$total_boards : (!empty($boards) ? count($boards) : 0);
?>

<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>School Boards</h6>
		<div class="erp-table-meta"><?php echo $total_boards; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>#</th>
						<th>Board Name</th>
						<th>Status</th>
						<th>Created</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($boards)): ?>
						<?php $sr = 1; foreach ($boards as $board): ?>
							<tr>
								<td class="text-nowrap"><?php echo $sr++; ?></td>
								<td class="text-nowrap"><span class="fw-semibold"><?php echo htmlspecialchars($board['board_name']); ?></span></td>
								<td class="text-nowrap">
									<?php if ($board['status'] == 'active'): ?>
										<span class="erp-badge erp-badge-green">Active</span>
									<?php else: ?>
										<span class="erp-badge erp-badge-gray">Inactive</span>
									<?php endif; ?>
								</td>
								<td class="text-nowrap"><?php echo date('d M Y', strtotime($board['created_at'])); ?></td>
								<td class="text-end text-nowrap">
									<?php if ($board['vendor_id'] !== NULL): ?>
										<div class="dropdown erp-row-actions d-inline-block">
											<button type="button" class="btn btn-sm erp-kebab-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Actions">
												<span class="erp-kebab-dots" aria-hidden="true"></span>
											</button>
											<ul class="dropdown-menu dropdown-menu-end shadow-sm">
												<li>
													<button type="button" class="dropdown-item" onclick="editBoard(<?php echo (int)$board['id']; ?>, '<?php echo htmlspecialchars($board['board_name'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($board['description'] ? $board['description'] : '', ENT_QUOTES); ?>')">
														<i class="isax isax-edit me-2"></i>Edit
													</button>
												</li>
												<li>
													<button type="button" class="dropdown-item text-danger" onclick="deleteBoard(<?php echo (int)$board['id']; ?>, '<?php echo htmlspecialchars($board['board_name'], ENT_QUOTES); ?>')">
														<i class="isax isax-trash me-2"></i>Delete
													</button>
												</li>
											</ul>
										</div>
									<?php else: ?>
										<span class="text-muted">System</span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else:
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 5,
							'icon' => 'teacher',
							'message' => 'No boards found.',
							'submessage' => 'Add a board to get started.',
						));
					endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<div class="erp-pager">
		<div class="erp-pager-meta"><?php echo $total_boards; ?> record<?php echo $total_boards === 1 ? '' : 's'; ?></div>
		<div></div>
	</div>
</div>

<!-- Add Board Modal -->
<div class="modal fade" id="addBoardModal" tabindex="-1" aria-labelledby="addBoardModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="addBoardModalLabel">Add New Board</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form id="addBoardForm">
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label">Board Name <span class="text-danger">*</span></label>
						<input type="text" name="board_name" id="board_name" class="form-control" required>
						<div id="board_name_error" class="text-danger fs-13 mt-1" style="display: none;"></div>
					</div>
					<div class="mb-3">
						<label class="form-label">Description</label>
						<textarea name="description" id="board_description" class="form-control" rows="3"></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary">Add Board</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Edit Board Modal -->
<div class="modal fade" id="editBoardModal" tabindex="-1" aria-labelledby="editBoardModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="editBoardModalLabel">Edit Board</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form id="editBoardForm">
				<input type="hidden" id="edit_board_id" name="board_id">
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label">Board Name <span class="text-danger">*</span></label>
						<input type="text" name="board_name" id="edit_board_name" class="form-control" required>
						<div id="edit_board_name_error" class="text-danger fs-13 mt-1" style="display: none;"></div>
					</div>
					<div class="mb-3">
						<label class="form-label">Description</label>
						<textarea name="description" id="edit_board_description" class="form-control" rows="3"></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary">Update Board</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
document.getElementById('addBoardForm').addEventListener('submit', function(e) {
	e.preventDefault();
	saveBoard();
});

document.getElementById('editBoardForm').addEventListener('submit', function(e) {
	e.preventDefault();
	updateBoard();
});

function saveBoard() {
	var boardName = document.getElementById('board_name').value.trim();
	var boardDescription = document.getElementById('board_description').value.trim();
	var errorDiv = document.getElementById('board_name_error');
	errorDiv.style.display = 'none';
	errorDiv.textContent = '';
	if (!boardName) {
		errorDiv.textContent = 'Board name is required.';
		errorDiv.style.display = 'block';
		return;
	}
	fetch('<?php echo base_url('schools/add_board'); ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: 'board_name=' + encodeURIComponent(boardName) + '&description=' + encodeURIComponent(boardDescription) + '&<?php echo $this->security->get_csrf_token_name(); ?>=<?php echo $this->security->get_csrf_hash(); ?>'
	})
	.then(function(response) { return response.json(); })
	.then(function(data) {
		if (data.status === 'success') {
			window.location.reload();
		} else {
			errorDiv.textContent = data.message || 'Failed to add board.';
			errorDiv.style.display = 'block';
		}
	})
	.catch(function() {
		errorDiv.textContent = 'An error occurred. Please try again.';
		errorDiv.style.display = 'block';
	});
}

function editBoard(boardId, boardName, description) {
	document.getElementById('edit_board_id').value = boardId;
	document.getElementById('edit_board_name').value = boardName;
	document.getElementById('edit_board_description').value = description || '';
	new bootstrap.Modal(document.getElementById('editBoardModal')).show();
}

function updateBoard() {
	var boardId = document.getElementById('edit_board_id').value;
	var boardName = document.getElementById('edit_board_name').value.trim();
	var boardDescription = document.getElementById('edit_board_description').value.trim();
	var errorDiv = document.getElementById('edit_board_name_error');
	errorDiv.style.display = 'none';
	errorDiv.textContent = '';
	if (!boardName) {
		errorDiv.textContent = 'Board name is required.';
		errorDiv.style.display = 'block';
		return;
	}
	fetch('<?php echo base_url('schools/update_board'); ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: 'board_id=' + encodeURIComponent(boardId) + '&board_name=' + encodeURIComponent(boardName) + '&description=' + encodeURIComponent(boardDescription) + '&<?php echo $this->security->get_csrf_token_name(); ?>=<?php echo $this->security->get_csrf_hash(); ?>'
	})
	.then(function(response) { return response.json(); })
	.then(function(data) {
		if (data.status === 'success') {
			window.location.reload();
		} else {
			errorDiv.textContent = data.message || 'Failed to update board.';
			errorDiv.style.display = 'block';
		}
	})
	.catch(function() {
		errorDiv.textContent = 'An error occurred. Please try again.';
		errorDiv.style.display = 'block';
	});
}

function deleteBoard(boardId, boardName) {
	Swal.fire({
		title: 'Are you sure?',
		text: 'You want to delete the board "' + boardName + '"? This action cannot be undone.',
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
			text: 'Please wait while we delete the board.',
			allowOutsideClick: false,
			showConfirmButton: false,
			willOpen: function() { Swal.showLoading(); }
		});
		fetch('<?php echo base_url('schools/delete_board'); ?>', {
			method: 'POST',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
			body: 'board_id=' + encodeURIComponent(boardId) + '&<?php echo $this->security->get_csrf_token_name(); ?>=<?php echo $this->security->get_csrf_hash(); ?>'
		})
		.then(function(response) { return response.json(); })
		.then(function(data) {
			if (data.status === 'success') {
				Swal.fire({ title: 'Deleted!', text: 'Board has been deleted successfully.', icon: 'success', timer: 2000, showConfirmButton: false })
					.then(function() { window.location.reload(); });
			} else {
				Swal.fire({ title: 'Error!', text: data.message || 'Failed to delete board.', icon: 'error', confirmButtonText: 'OK' });
			}
		})
		.catch(function() {
			Swal.fire({ title: 'Error!', text: 'An error occurred. Please try again.', icon: 'error', confirmButtonText: 'OK' });
		});
	});
}
</script>
