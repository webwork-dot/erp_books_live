<style>
.school-form .school-section-title { color: var(--vendor-primary, #6f42c1); font-size: 0.88rem; font-weight: 650; margin: 0; }
.school-form .form-label { font-size: 0.75rem; font-weight: 600; margin-bottom: 0.15rem; }
.school-form .card { border: 1px solid #e6ebf2; border-radius: 10px; }
.school-form .card-body { padding: 0.8rem 0.95rem !important; }
.school-form textarea.form-control { min-height: 48px; }
.school-form .select2-container { width: 100% !important; }
.school-form .si-head {
	display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
	margin-bottom: 0.55rem; padding-bottom: 0.45rem; border-bottom: 1px solid #eef2f7;
}
.school-form .si-field { margin-bottom: 0.5rem; }
.school-form .si-field:last-child { margin-bottom: 0; }
.school-form .select2-container--bootstrap-5 .select2-selection--multiple {
	min-height: 31px; padding: 2px 6px; display: flex; align-items: center; flex-wrap: wrap; gap: 3px;
}
.school-form .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered {
	display: flex; flex-wrap: wrap; gap: 3px; padding: 0; margin: 0; max-height: 52px; overflow-y: auto;
}
.school-form .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
	margin: 0; padding: 1px 6px; font-size: 0.7rem; line-height: 1.3; border-radius: 4px;
	background: #f3eefc; border-color: #ddd0f5; color: #5b2d91;
}
.school-form .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove {
	margin-right: 3px; color: #7a5aa8;
}
.school-form .select2-container--bootstrap-5 .select2-selection--multiple .select2-search--inline {
	float: none; margin: 0; flex: 1 1 70px; min-width: 70px;
}
.school-form .select2-container--bootstrap-5 .select2-selection--multiple .select2-search--inline .select2-search__field {
	margin: 0; padding: 0; height: 20px; min-height: 20px; line-height: 20px; font-size: 0.78rem;
}
.school-form .school-cols { align-items: stretch; }
.school-form .school-cols > [class*="col-"] { display: flex; }
.school-form .school-cols .card { width: 100%; }
.school-form .school-page-head {
	display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;
	margin-bottom: 0.65rem;
}
.school-form .school-page-head-left { display: flex; align-items: center; gap: 0.5rem; min-width: 0; }
.school-form .school-page-actions { display: flex; align-items: center; gap: 0.5rem; }
.school-form .si-inline-toggle {
	display: flex; align-items: center; height: 100%; min-height: 31px; padding-top: 1.15rem;
}
.school-form .si-inline-toggle .form-check { margin: 0; min-height: auto; padding-left: 2.1rem; }
.school-form .si-inline-toggle .form-check-label { font-size: 0.75rem; font-weight: 600; }
.school-form .si-image-box {
	display: flex; align-items: center; gap: 0.75rem;
	padding: 0.55rem; border: 1px dashed #d5dbe6; border-radius: 10px; background: #fafbfd;
	transition: border-color .15s ease, background .15s ease;
}
.school-form .si-image-box.is-dragover { border-color: var(--vendor-primary, #6f42c1); background: #f6f1fc; }
.school-form .si-image-box.has-file { border-style: solid; border-color: #e3e8f0; background: #fff; }
.school-form .si-image-preview {
	width: 64px; height: 64px; flex-shrink: 0; border-radius: 8px; overflow: hidden;
	background: #eef1f6; display: flex; align-items: center; justify-content: center;
	color: #9aa3b2; font-size: 1.25rem; position: relative;
}
.school-form .si-image-preview img {
	width: 100%; height: 100%; object-fit: cover; display: none;
}
.school-form .si-image-box.has-file .si-image-preview img { display: block; }
.school-form .si-image-box.has-file .si-image-preview .si-image-placeholder { display: none; }
.school-form .si-image-meta { flex: 1 1 auto; min-width: 0; }
.school-form .si-image-meta .si-image-title { font-size: 0.78rem; font-weight: 650; color: #343a40; margin: 0; }
.school-form .si-image-meta .si-image-hint { font-size: 0.68rem; color: #8a94a6; margin: 0.1rem 0 0; }
.school-form .si-image-meta .si-image-name {
	font-size: 0.72rem; color: #5b2d91; margin: 0.2rem 0 0; white-space: nowrap;
	overflow: hidden; text-overflow: ellipsis; display: none;
}
.school-form .si-image-box.has-file .si-image-name { display: block; }
.school-form .si-image-actions { display: flex; align-items: center; gap: 0.35rem; flex-shrink: 0; }
.school-form .si-image-actions .btn { padding: 0.2rem 0.55rem; font-size: 0.72rem; }
.school-form .si-image-file { position: absolute; width: 1px; height: 1px; opacity: 0; overflow: hidden; }
.school-form .si-existing-images { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.5rem; }
.school-form .si-existing-thumb {
	position: relative; width: 72px; height: 72px; border-radius: 8px; overflow: hidden;
	border: 1px solid #e3e8f0; flex-shrink: 0;
}
.school-form .si-existing-thumb img { width: 100%; height: 100%; object-fit: cover; }
.school-form .si-existing-thumb .btn-delete {
	position: absolute; top: 2px; right: 2px; padding: 0.1rem 0.25rem; font-size: 0.65rem; line-height: 1;
}
.school-form .si-existing-thumb .badge-primary-img {
	position: absolute; bottom: 2px; left: 2px; font-size: 0.6rem; padding: 0.1rem 0.3rem;
}
</style>

<?php
$selected_board_ids = array();
if (isset($school['board_ids'])) {
	$selected_board_ids = is_array($school['board_ids']) ? $school['board_ids'] : explode(',', $school['board_ids']);
}
?>

<?php echo form_open_multipart(base_url('schools/edit/' . $school['id']), array('id' => 'schoolForm', 'class' => 'school-form', 'autocomplete' => 'off')); ?>

<div class="school-page-head">
	<div class="school-page-head-left">
		<a href="<?php echo base_url('schools'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6 class="mb-0">Edit School</h6>
			<small class="text-muted"><?php echo htmlspecialchars($school['school_name']); ?></small>
		</div>
	</div>
	<div class="school-page-actions">
		<a href="<?php echo base_url('schools'); ?>" class="btn btn-outline-secondary btn-sm">
			<i class="isax isax-close-circle me-1"></i>Cancel
		</a>
		<button type="submit" class="btn btn-primary btn-sm">
			<i class="isax isax-tick-circle me-1"></i>Update School
		</button>
	</div>
</div>

<div class="row g-2 school-cols">
	<div class="col-lg-6">
		<div class="card h-100">
			<div class="card-body">
				<div class="si-head">
					<div class="school-section-title"><i class="isax isax-teacher me-1"></i>School Information</div>
				</div>

				<div class="si-field">
					<label class="form-label">School Name <span class="text-danger">*</span></label>
					<input type="text" name="school_name" class="form-control form-control-sm" value="<?php echo set_value('school_name', $school['school_name']); ?>" placeholder="Enter school name" required>
					<?php echo form_error('school_name', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>

				<div class="si-field">
					<div class="d-flex align-items-center justify-content-between mb-1">
						<label class="form-label mb-0">School Board <span class="text-danger">*</span></label>
						<button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fs-12" data-bs-toggle="modal" data-bs-target="#addBoardModal">
							<i class="isax isax-add-circle me-1"></i>Add board
						</button>
					</div>
					<select name="school_board[]" id="school_board" class="form-select form-select-sm no-select2" multiple data-placeholder="Select one or more boards" required>
						<?php if (!empty($boards)): ?>
							<?php foreach ($boards as $board): ?>
								<option value="<?php echo $board['id']; ?>" <?php echo in_array($board['id'], $selected_board_ids) ? 'selected' : ''; ?>>
									<?php echo htmlspecialchars($board['board_name']); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
					<?php echo form_error('school_board', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>

				<div class="row g-2 si-field">
					<div class="col-4">
						<label class="form-label">Total Strength</label>
						<input type="number" name="total_strength" class="form-control form-control-sm" value="<?php echo set_value('total_strength', $school['total_strength']); ?>" min="0" placeholder="e.g. 1200">
						<?php echo form_error('total_strength', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
					</div>
					<div class="col-4">
						<label class="form-label">Affiliation No.</label>
						<input type="text" name="affiliation_no" class="form-control form-control-sm" value="<?php echo set_value('affiliation_no', $school['affiliation_no']); ?>" placeholder="Optional">
						<?php echo form_error('affiliation_no', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
					</div>
					<div class="col-4">
						<label class="form-label">Status <span class="text-danger">*</span></label>
						<select name="status" class="form-select form-select-sm" required>
							<option value="active" <?php echo set_select('status', 'active', $school['status'] == 'active'); ?>>Active</option>
							<option value="inactive" <?php echo set_select('status', 'inactive', $school['status'] == 'inactive'); ?>>Inactive</option>
							<option value="suspended" <?php echo set_select('status', 'suspended', $school['status'] == 'suspended'); ?>>Suspended</option>
						</select>
						<?php echo form_error('status', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
					</div>
				</div>

				<div class="row g-2 si-field">
					<div class="col-12">
						<div class="si-inline-toggle" style="padding-top: 0; min-height: auto;">
							<div class="form-check form-switch">
								<input class="form-check-input border-primary" type="checkbox" name="is_private_bookset" id="is_private_bookset" value="1" <?php echo set_checkbox('is_private_bookset', '1', !empty($school['is_private_bookset'])); ?>>
								<label class="form-check-label" for="is_private_bookset" title="Hidden from public list; direct URL still works">Private Bookset</label>
							</div>
						</div>
					</div>
				</div>

				<div class="si-field">
					<label class="form-label">School Description</label>
					<textarea name="school_description" class="form-control form-control-sm" rows="2" placeholder="Short description (optional)"><?php echo set_value('school_description', $school['school_description']); ?></textarea>
					<?php echo form_error('school_description', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>

				<div class="si-field mb-0">
					<label class="form-label">School Images</label>
					<?php if (!empty($school_images)): ?>
						<div class="si-existing-images">
							<?php foreach ($school_images as $image): ?>
								<div class="si-existing-thumb">
									<img src="<?php echo get_vendor_domain_url() . '/' . $image['image_path']; ?>" alt="">
									<?php if ($image['is_primary']): ?>
										<span class="badge bg-success badge-primary-img">Primary</span>
									<?php endif; ?>
									<a href="<?php echo base_url('schools/delete_image/' . $image['id']); ?>" class="btn btn-danger btn-delete" onclick="return confirm('Are you sure you want to delete this image?');" title="Delete">
										<i class="isax isax-trash"></i>
									</a>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<div class="si-image-box" id="schoolImageBox">
						<div class="si-image-preview" id="schoolImagePreview">
							<i class="isax isax-gallery si-image-placeholder"></i>
							<img src="" alt="Preview" id="schoolImageThumb">
						</div>
						<div class="si-image-meta">
							<p class="si-image-title">Upload more images</p>
							<p class="si-image-hint">JPG, PNG, GIF, WEBP · Max 5MB</p>
							<p class="si-image-name" id="schoolImageName"></p>
						</div>
						<div class="si-image-actions">
							<label for="school_image" class="btn btn-outline-primary btn-sm mb-0">Choose</label>
							<button type="button" class="btn btn-outline-secondary btn-sm" id="schoolImageClear" style="display:none;" title="Remove">
								<i class="isax isax-trash"></i>
							</button>
						</div>
						<input type="file" name="school_image" id="school_image" class="si-image-file" accept="image/*">
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="col-lg-6">
		<div class="d-flex flex-column gap-2 w-100 h-100">
			<div class="card">
				<div class="card-body">
					<div class="si-head">
						<div class="school-section-title"><i class="isax isax-profile-2user me-1"></i>Admin Login Details</div>
					</div>
					<div class="row g-2">
						<div class="col-sm-6">
							<label class="form-label">Admin Name</label>
							<input type="text" name="admin_name" class="form-control form-control-sm" value="<?php echo set_value('admin_name', $school['admin_name']); ?>" placeholder="Full name">
							<?php echo form_error('admin_name', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
						<div class="col-sm-6">
							<label class="form-label">Admin Phone</label>
							<input type="text" name="admin_phone" class="form-control form-control-sm" value="<?php echo set_value('admin_phone', $school['admin_phone']); ?>" placeholder="Phone number">
							<?php echo form_error('admin_phone', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
						<div class="col-sm-6">
							<label class="form-label">Admin Email</label>
							<input type="email" name="admin_email" class="form-control form-control-sm" value="<?php echo set_value('admin_email', $school['admin_email']); ?>" placeholder="email@example.com">
							<?php echo form_error('admin_email', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
						<div class="col-sm-6">
							<label class="form-label">Admin Password</label>
							<div class="position-relative">
								<input type="password" name="admin_password" id="admin_password" class="form-control form-control-sm" minlength="6" placeholder="Leave blank to keep current">
								<span class="position-absolute end-0 top-50 translate-middle-y pe-2" style="cursor: pointer;" onclick="togglePassword('admin_password')">
									<i class="isax isax-eye fs-14" id="admin_password-eye"></i>
								</span>
							</div>
							<small class="text-muted" style="font-size: 0.68rem;">Leave blank to keep current</small>
							<?php echo form_error('admin_password', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
				</div>
			</div>

			<div class="card flex-grow-1">
				<div class="card-body">
					<div class="si-head">
						<div class="school-section-title"><i class="isax isax-location me-1"></i>Address Information</div>
					</div>

					<div class="si-field">
						<label class="form-label">Address <span class="text-danger">*</span></label>
						<textarea name="address" class="form-control form-control-sm" rows="2" required><?php echo set_value('address', $school['address']); ?></textarea>
						<?php echo form_error('address', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
					</div>

					<div class="row g-2 si-field">
						<div class="col-md-6">
							<label class="form-label">State <span class="text-danger">*</span></label>
							<select name="state_id" id="state_id" class="form-select form-select-sm no-select2" required data-placeholder="Select State">
								<option value=""></option>
								<?php foreach ($states as $state): ?>
									<option value="<?php echo $state['id']; ?>" <?php echo set_select('state_id', $state['id'], $school['state_id'] == $state['id']); ?>>
										<?php echo htmlspecialchars($state['name']); ?>
									</option>
								<?php endforeach; ?>
							</select>
							<?php echo form_error('state_id', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
						<div class="col-md-6">
							<label class="form-label">City <span class="text-danger">*</span></label>
							<select name="city_id" id="city_id" class="form-select form-select-sm no-select2" required data-placeholder="Select City">
								<option value=""></option>
							</select>
							<?php echo form_error('city_id', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>

					<div class="si-field mb-0">
						<label class="form-label">Pincode <span class="text-danger">*</span></label>
						<input type="text" name="pincode" class="form-control form-control-sm" value="<?php echo set_value('pincode', $school['pincode']); ?>" pattern="[0-9]{6}" maxlength="10" required>
						<?php echo form_error('pincode', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php echo form_close(); ?>

<!-- Add Board Modal -->
<div class="modal fade" id="addBoardModal" tabindex="-1" aria-labelledby="addBoardModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="addBoardModalLabel">Add New Board</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="addBoardForm">
					<div class="mb-2">
						<label class="form-label">Board Name <span class="text-danger">*</span></label>
						<input type="text" name="board_name" id="board_name" class="form-control form-control-sm" required>
						<div id="board_name_error" class="text-danger fs-12 mt-1" style="display: none;"></div>
					</div>
					<div class="mb-0">
						<label class="form-label">Description</label>
						<textarea name="description" id="board_description" class="form-control form-control-sm" rows="2"></textarea>
					</div>
				</form>
			</div>
			<div class="modal-footer py-2">
				<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary btn-sm" onclick="saveBoard()">Add Board</button>
			</div>
		</div>
	</div>
</div>

<script>
(function ($) {
	function initSchoolSelect($el, opts) {
		if (!$.fn.select2 || !$el.length) return;
		if ($el.data('select2')) {
			$el.select2('destroy');
		}
		$el.select2($.extend({
			theme: 'bootstrap-5',
			width: '100%',
			placeholder: $el.data('placeholder') || 'Select',
			allowClear: true,
			minimumResultsForSearch: 8
		}, opts || {}));
	}

	function loadCities(stateId, selectedCityId) {
		var $city = $('#city_id');
		if (!stateId) {
			$city.prop('disabled', true).html('<option value=""></option>');
			initSchoolSelect($city, { placeholder: 'Select City' });
			return;
		}

		$city.prop('disabled', true).html('<option value="">Loading...</option>');
		initSchoolSelect($city, { placeholder: 'Loading...' });

		$.ajax({
			url: '<?php echo base_url('schools/get_cities?state_id='); ?>' + encodeURIComponent(stateId),
			method: 'GET',
			dataType: 'json'
		}).done(function (data) {
			var html = '<option value=""></option>';
			if (data && data.length) {
				$.each(data, function (_, city) {
					var sel = (String(selectedCityId || '') === String(city.id)) ? ' selected' : '';
					html += '<option value="' + city.id + '"' + sel + '>' + $('<div>').text(city.name).html() + '</option>';
				});
			}
			$city.html(html).prop('disabled', false);
			initSchoolSelect($city, { placeholder: 'Select City' });
		}).fail(function () {
			$city.html('<option value=""></option>').prop('disabled', false);
			initSchoolSelect($city, { placeholder: 'Error loading cities' });
		});
	}

	function clearSchoolImage() {
		var input = document.getElementById('school_image');
		var box = document.getElementById('schoolImageBox');
		var thumb = document.getElementById('schoolImageThumb');
		var nameEl = document.getElementById('schoolImageName');
		var clearBtn = document.getElementById('schoolImageClear');
		if (input) input.value = '';
		if (thumb) {
			thumb.src = '';
			thumb.removeAttribute('src');
		}
		if (nameEl) nameEl.textContent = '';
		if (box) box.classList.remove('has-file', 'is-dragover');
		if (clearBtn) clearBtn.style.display = 'none';
	}

	function previewSchoolImage(file) {
		var box = document.getElementById('schoolImageBox');
		var thumb = document.getElementById('schoolImageThumb');
		var nameEl = document.getElementById('schoolImageName');
		var clearBtn = document.getElementById('schoolImageClear');
		if (!file) {
			clearSchoolImage();
			return;
		}
		if (file.size > 5 * 1024 * 1024) {
			alert('Image must be 5MB or smaller.');
			clearSchoolImage();
			return;
		}
		var reader = new FileReader();
		reader.onload = function (e) {
			thumb.src = e.target.result;
			nameEl.textContent = file.name;
			box.classList.add('has-file');
			clearBtn.style.display = '';
		};
		reader.readAsDataURL(file);
	}

	$(function () {
		initSchoolSelect($('#school_board'), {
			placeholder: 'Select one or more boards',
			closeOnSelect: false,
			allowClear: true
		});
		initSchoolSelect($('#state_id'), { placeholder: 'Select State' });
		initSchoolSelect($('#city_id'), { placeholder: 'Select City' });

		$('#state_id').on('change', function () {
			loadCities($(this).val());
		});

		var stateId = '<?php echo set_value('state_id', $school['state_id']); ?>';
		var cityId = '<?php echo set_value('city_id', $school['city_id']); ?>';
		if (stateId) {
			loadCities(stateId, cityId);
		}

		var $box = $('#schoolImageBox');
		var $input = $('#school_image');
		$input.on('change', function () {
			previewSchoolImage(this.files && this.files[0] ? this.files[0] : null);
		});
		$('#schoolImageClear').on('click', function (e) {
			e.preventDefault();
			clearSchoolImage();
		});
		$box.on('dragenter dragover', function (e) {
			e.preventDefault();
			e.stopPropagation();
			$box.addClass('is-dragover');
		}).on('dragleave drop', function (e) {
			e.preventDefault();
			e.stopPropagation();
			$box.removeClass('is-dragover');
			if (e.type === 'drop' && e.originalEvent.dataTransfer && e.originalEvent.dataTransfer.files.length) {
				var file = e.originalEvent.dataTransfer.files[0];
				if (!file.type || file.type.indexOf('image/') !== 0) {
					alert('Please drop an image file.');
					return;
				}
				var dt = new DataTransfer();
				dt.items.add(file);
				$input[0].files = dt.files;
				previewSchoolImage(file);
			}
		});
	});

	window.togglePassword = function (inputId) {
		var input = document.getElementById(inputId);
		var eyeIcon = document.getElementById(inputId + '-eye');
		if (!input || !eyeIcon) return;
		if (input.type === 'password') {
			input.type = 'text';
			eyeIcon.classList.remove('isax-eye');
			eyeIcon.classList.add('isax-eye-slash');
		} else {
			input.type = 'password';
			eyeIcon.classList.remove('isax-eye-slash');
			eyeIcon.classList.add('isax-eye');
		}
	};

	window.saveBoard = function () {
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
			body: 'board_name=' + encodeURIComponent(boardName)
				+ '&description=' + encodeURIComponent(boardDescription)
				+ '&<?php echo $this->security->get_csrf_token_name(); ?>=<?php echo $this->security->get_csrf_hash(); ?>'
		})
		.then(function (response) { return response.json(); })
		.then(function (data) {
			if (data.status === 'success') {
				var $board = $('#school_board');
				var option = new Option(data.board.board_name, data.board.id, true, true);
				$board.append(option).trigger('change');

				var modal = bootstrap.Modal.getInstance(document.getElementById('addBoardModal'));
				if (modal) modal.hide();
				document.getElementById('addBoardForm').reset();

				if (typeof Swal !== 'undefined') {
					Swal.fire({
						title: 'Success!',
						text: 'Board added successfully!',
						icon: 'success',
						confirmButtonColor: '#7539ff',
						timer: 2000,
						timerProgressBar: true
					});
				}
			} else {
				errorDiv.textContent = data.message || 'Failed to add board.';
				errorDiv.style.display = 'block';
			}
		})
		.catch(function () {
			errorDiv.textContent = 'An error occurred. Please try again.';
			errorDiv.style.display = 'block';
		});
	};
})(jQuery);
</script>