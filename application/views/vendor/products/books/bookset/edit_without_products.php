<link rel="stylesheet" href="<?php echo base_url('assets/css/bookset-form.css'); ?>">
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/bookset-form-select2.js'); ?>"></script>
<?php
$is_duplicate = !empty($is_duplicate);
$bookset_form_action = $is_duplicate
	? base_url('products/bookset/duplicate/' . $bookset['id'])
	: base_url('products/bookset/edit/' . $bookset['id']);
$bookset_page_title = $is_duplicate ? 'Duplicate Bookset' : 'Edit Bookset';
$bookset_submit_label = $is_duplicate ? 'Save Duplicate' : 'Update Bookset';
?>
<?php echo form_open($bookset_form_action, array('id' => 'bookset-without-products-form', 'class' => 'bookset-form')); ?>
<?php
$bookset_actions_html = '
	<a href="' . base_url('products/bookset?tab=without_product') . '" class="btn btn-outline-secondary btn-sm">
		<i class="isax isax-close-circle me-1"></i>Cancel
	</a>
	<button type="submit" class="btn btn-primary btn-sm">
		<i class="isax isax-tick-circle me-1"></i>' . htmlspecialchars($bookset_submit_label) . '
	</button>
';
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => $bookset_page_title,
	'subtitle' => 'Home · Products · Bookset',
	'back_url' => base_url('products/bookset?tab=without_product'),
	'actions_html' => $bookset_actions_html
));
?>

<div class="be-panel">
	<div class="be-panel-head">
		<h6>Bookset Information</h6>
	</div>
	<div class="be-panel-body">
		<?php if ($is_duplicate): ?>
			<div class="alert alert-info alert-dismissible fade show" role="alert">
				Packages are copied. Change <strong>School</strong>, <strong>Board</strong> or <strong>Grade</strong> before saving — the same combination cannot be used twice for booksets without products.
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		<?php endif; ?>
		<?php if (!empty($error_message)): ?>
			<div class="alert alert-danger alert-dismissible fade show" role="alert">
				<?php echo $error_message; ?>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		<?php endif; ?>
		<?php if (validation_errors()): ?>
			<div class="alert alert-danger alert-dismissible fade show" role="alert">
				<strong>Please fix the following errors:</strong>
				<ul class="mb-0 mt-2">
					<?php echo validation_errors('<li>', '</li>'); ?>
				</ul>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		<?php endif; ?>

		<div class="row gx-3">
			<div class="col-lg-3 col-md-6">
				<div class="mb-3">
					<label class="form-label">School <span class="text-danger">*</span></label>
					<select name="school_id" id="school_id" class="select" required>
						<option value="">Select School</option>
						<?php if (!empty($schools)): ?>
							<?php foreach ($schools as $school): ?>
								<?php
								if (!empty($school['type']) && $school['type'] == 'branch' && !empty($school['parent_school_name'])) {
									$displayText = $school['parent_school_name'] . ' ' . $school['school_name'];
									$optionLabel = $school['parent_school_name'] . ' - ' . $school['school_name'];
								} else {
									$displayText = $school['school_name'];
									$optionLabel = $school['school_name'];
								}
								$selected = (isset($bookset['school_id']) && $bookset['school_id'] == $school['id']) ? 'selected' : '';
								?>
								<option value="<?php echo $school['id']; ?>"
									data-type="<?php echo isset($school['type']) ? $school['type'] : 'school'; ?>"
									data-label="<?php echo htmlspecialchars($displayText); ?>"
									<?php echo $selected; ?>>
									<?php echo htmlspecialchars($optionLabel); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
					<?php echo form_error('school_id', '<div class="text-danger fs-13 mt-1">', '</div>'); ?>
				</div>
			</div>
			<div class="col-lg-3 col-md-6">
				<div class="mb-3">
					<label class="form-label">Board <span class="text-danger">*</span></label>
					<select name="board_id" id="board_id" class="select" required>
						<option value="">Select School First</option>
					</select>
					<?php echo form_error('board_id', '<div class="text-danger fs-13 mt-1">', '</div>'); ?>
				</div>
			</div>
			<div class="col-lg-3 col-md-6">
				<div class="mb-3">
					<label class="form-label">Grade <span class="text-danger">*</span></label>
					<select name="grade_id" id="grade_id" class="select" required>
						<option value="">Select Grade</option>
						<?php if (!empty($grades)): ?>
							<?php foreach ($grades as $grade): ?>
								<option value="<?php echo $grade['id']; ?>"
									data-label="<?php echo htmlspecialchars($grade['name']); ?>"
									<?php echo (isset($bookset['grade_id']) && $bookset['grade_id'] == $grade['id']) ? 'selected' : ''; ?>>
									<?php echo htmlspecialchars($grade['name']); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
					<?php echo form_error('grade_id', '<div class="text-danger fs-13 mt-1">', '</div>'); ?>
				</div>
			</div>
			<div class="col-lg-3 col-md-6">
				<div class="mb-3">
					<label class="form-label d-flex align-items-center justify-content-between gap-2">
						<span>Bookset Name <span class="text-danger">*</span></span>
						<button type="button" class="btn btn-link btn-sm p-0" id="regenerate_bookset_name" title="Rebuild from school, board and grade">Regenerate</button>
					</label>
					<input type="text" name="bookset_name" id="bookset_name" class="form-control text-capitalize" required
						value="<?php echo htmlspecialchars((string) set_value('bookset_name', isset($bookset['bookset_name']) ? $bookset['bookset_name'] : '')); ?>"
						placeholder="Auto-filled from school, board and grade"
						autocomplete="off"
						style="text-transform: capitalize;">
					<?php echo form_error('bookset_name', '<div class="text-danger fs-13 mt-1">', '</div>'); ?>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="be-panel">
	<div class="be-panel-head">
		<h6>Packages</h6>
		<button type="button" class="btn btn-primary btn-sm" id="add_package_btn">
			<i class="isax isax-add"></i> Add Package
		</button>
	</div>
	<div class="be-panel-body">
		<div id="packages_area" class="packages-container">
			<!-- Packages will be added here dynamically -->
		</div>
	</div>
</div>

<div class="be-panel be-final-panel">
	<div class="be-panel-head">
		<h6>Final Bookset Details</h6>
	</div>
	<div class="be-panel-body">
		<div class="be-final-grid">
			<div class="be-final-main">
				<div class="be-final-field">
					<label class="form-label mb-0">Mandatory packages <span class="text-danger" id="mandatory_packages_required_indicator" style="display: none;">*</span></label>
					<input type="number" name="mandatory_packages" id="mandatory_packages" class="form-control form-control-sm" min="0" value="<?php echo isset($bookset['mandatory_packages']) ? $bookset['mandatory_packages'] : 0; ?>">
					<span class="be-mandatory-meta">required out of <strong id="mandatory_optional_total_text">0</strong> Mandatory + Optional packages</span>
				</div>
				<span class="be-mandatory-help">Customer must pick this many packages from those marked “Mandatory + Optional”.</span>
			</div>
			<div class="be-final-field">
				<label class="form-label mb-0">Status <span class="text-danger">*</span></label>
				<select name="status" id="status" class="select" required>
					<option value="active" <?php echo (isset($bookset['status']) && $bookset['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
					<option value="inactive" <?php echo (isset($bookset['status']) && $bookset['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
				</select>
			</div>
		</div>
		<div class="mt-3">
			<label class="form-label">Note <span class="text-muted">(optional)</span></label>
			<textarea name="note" id="bookset_note" class="form-control" rows="3" placeholder="Optional bookset note"><?php echo set_value('note', isset($bookset['note']) ? $bookset['note'] : ''); ?></textarea>
		</div>
		<input type="hidden" name="packages_data" id="packages_data" value="">
	</div>
</div>

<?php echo form_close(); ?>

<script>
(function() {
	function initScript() {
		if (typeof window.jQuery === 'undefined') {
			setTimeout(initScript, 100);
			return;
		}
		// Select2 loads in footer - must wait for it or .select2() will throw and break package loading
		if (typeof window.jQuery.fn.select2 === 'undefined') {
			setTimeout(initScript, 100);
			return;
		}
		
		var $ = window.jQuery;
		var S2 = window.BooksetSelect2 && window.BooksetSelect2.withJQuery($);
		if (!S2) {
			setTimeout(initScript, 100);
			return;
		}
		
		// Declare variables first
		var packages = <?php echo json_encode($existing_packages ?? []); ?>;
		var packageCounter = 0;
		var lastAutoBooksetName = '';
		var booksetNameManual = $.trim($('#bookset_name').val()) !== '';

		function slugifyText(text) {
			return String(text || '')
				.toLowerCase()
				.replace(/&/g, ' and ')
				.replace(/[^a-z0-9]+/g, '-')
				.replace(/-+/g, '-')
				.replace(/^-+|-+$/g, '');
		}

		function selectedLabel($select) {
			var $opt = $select.find('option:selected');
			if (!$opt.length || !$opt.val()) return '';
			return $.trim($opt.attr('data-label') || $opt.text() || '');
		}

		function capitalizeBooksetName(text) {
			return String(text || '')
				.toLowerCase()
				.replace(/(^|[\s\-_\/])([a-z])/g, function(_, sep, ch) {
					return sep + ch.toUpperCase();
				});
		}

		function buildBooksetName() {
			var parts = [
				selectedLabel($('#school_id')),
				selectedLabel($('#board_id')),
				selectedLabel($('#grade_id'))
			].filter(Boolean).map(slugifyText).filter(Boolean);
			return capitalizeBooksetName(parts.join('-'));
		}

		function autofillBooksetName(force) {
			var autoName = buildBooksetName();
			if (!autoName) return;
			var $input = $('#bookset_name');
			var current = $.trim($input.val());
			if (!force && booksetNameManual && current !== '' && current !== lastAutoBooksetName) {
				return;
			}
			lastAutoBooksetName = autoName;
			booksetNameManual = false;
			$input.val(autoName);
		}

		$('#bookset_name').on('input', function() {
			booksetNameManual = true;
		}).on('blur', function() {
			var v = $.trim($(this).val());
			if (v) $(this).val(capitalizeBooksetName(v));
		});

		function initPackageNoteEditor(packageId, initialHtml) {
			var editorId = 'package_note_' + packageId;
			var $textarea = $('#' + editorId);
			if (!$textarea.length) return;
			if (typeof initialHtml === 'string') {
				$textarea.val(initialHtml);
			}
			function replaceEditor() {
				if (typeof CKEDITOR === 'undefined') {
					setTimeout(replaceEditor, 100);
					return;
				}
				if (CKEDITOR.instances[editorId]) {
					try { CKEDITOR.instances[editorId].destroy(true); } catch (e) {}
				}
				CKEDITOR.replace(editorId, {
					height: 140,
					removePlugins: 'elementspath',
					resize_enabled: true,
					toolbar: [
						{ name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
						{ name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent'] },
						{ name: 'links', items: ['Link', 'Unlink'] },
						{ name: 'clipboard', items: ['Undo', 'Redo'] }
					]
				});
				CKEDITOR.instances[editorId].on('change', function() {
					var packageObj = packages.find(function(p) { return p.id === packageId; });
					if (packageObj) {
						packageObj.note = CKEDITOR.instances[editorId].getData();
					}
				});
			}
			replaceEditor();
		}

		function getPackageNoteValue(packageId) {
			var editorId = 'package_note_' + packageId;
			if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances[editorId]) {
				return CKEDITOR.instances[editorId].getData();
			}
			return $('.package-note-input[data-package-id="' + packageId + '"]').val() || '';
		}

		function destroyPackageNoteEditor(packageId) {
			var editorId = 'package_note_' + packageId;
			if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances[editorId]) {
				try { CKEDITOR.instances[editorId].destroy(true); } catch (e) {}
			}
		}

		(function initBooksetNoteEditor() {
			if (typeof CKEDITOR === 'undefined') {
				setTimeout(initBooksetNoteEditor, 100);
				return;
			}
			if (!document.getElementById('bookset_note') || CKEDITOR.instances['bookset_note']) return;
			CKEDITOR.replace('bookset_note', {
				height: 140,
				removePlugins: 'elementspath',
				resize_enabled: true,
				toolbar: [
					{ name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
					{ name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent'] },
					{ name: 'links', items: ['Link', 'Unlink'] },
					{ name: 'clipboard', items: ['Undo', 'Redo'] }
				]
			});
		})();
		
		// Debug: Log packages
		console.log('Existing packages loaded:', packages);
		console.log('Total packages:', packages.length);
		
		var presetSchoolId = '<?php echo isset($bookset['school_id']) ? (int)$bookset['school_id'] : 0; ?>';
		var presetBoardId = <?php echo isset($bookset['board_id']) ? (int)$bookset['board_id'] : 0; ?>;

		// Footer may already init .select — only fill gaps (prevents double dropdowns)
		S2.ensure($('.bookset-form select.select'));

		// Force school preselect (covers inactive schools re-injected into options)
		if (presetSchoolId && $('#school_id option[value="' + presetSchoolId + '"]').length) {
			$('#school_id').val(presetSchoolId).trigger('change');
		}
		
		// Pre-load boards when school is selected (use val() after Select2 init for correct value)
		var schoolId = $('#school_id').val() || presetSchoolId;
		if (schoolId) {
			loadBoards(schoolId, presetBoardId);
		}
		
		// Load boards when school is selected
		function loadBoards(schoolId, preferredBoardId) {
			var $boardSelect = $('#board_id');
			preferredBoardId = preferredBoardId || 0;
			
			if (!schoolId) {
				S2.destroy($boardSelect);
				$boardSelect.empty().append('<option value="">Select School First</option>');
				S2.init($boardSelect, { allowClear: true, placeholder: 'Select School First' });
				autofillBooksetName(false);
				return;
			}
			
			$.ajax({
				url: '<?php echo base_url("products/bookset/package/get_boards"); ?>',
				type: 'GET',
				data: {
					school_id: schoolId
				},
				dataType: 'json',
				success: function(response) {
					S2.destroy($boardSelect);
					
					if (response.status === 'success' && response.boards && response.boards.length > 0) {
						$boardSelect.empty().append('<option value="">Select Board</option>');
						var boardFound = false;
						response.boards.forEach(function(board) {
							var label = board.board_name || '';
							var $opt = $('<option></option>')
								.attr('value', board.id)
								.attr('data-label', label)
								.text(label);
							if (preferredBoardId && String(board.id) === String(preferredBoardId)) {
								$opt.prop('selected', true);
								boardFound = true;
							}
							$boardSelect.append($opt);
						});
						if (preferredBoardId && !boardFound) {
							$boardSelect.append(
								$('<option></option>')
									.attr('value', preferredBoardId)
									.attr('data-label', 'Board #' + preferredBoardId)
									.prop('selected', true)
									.text('Board #' + preferredBoardId)
							);
						}
					} else {
						$boardSelect.empty().append('<option value="">No boards available</option>');
						if (preferredBoardId) {
							$boardSelect.append(
								$('<option></option>')
									.attr('value', preferredBoardId)
									.attr('data-label', 'Board #' + preferredBoardId)
									.prop('selected', true)
									.text('Board #' + preferredBoardId)
							);
						}
					}
					
					S2.init($boardSelect, { allowClear: true, placeholder: 'Select Board' });
					if (preferredBoardId) {
						$boardSelect.val(String(preferredBoardId)).trigger('change');
					} else {
						$boardSelect.trigger('change');
					}
					autofillBooksetName(false);
				},
				error: function() {
					S2.destroy($boardSelect);
					$boardSelect.empty().append('<option value="">Error loading boards</option>');
					S2.init($boardSelect, { allowClear: true, placeholder: 'Error loading boards' });
				}
			});
		}
		
		// Bind school change event
		$('#school_id').off('change.booksetForm').on('change.booksetForm', function() {
			var schoolId = $(this).val();
			if (schoolId) {
				loadBoards(schoolId);
			} else {
				S2.destroy($('#board_id'));
				$('#board_id').empty().append('<option value="">Select School First</option>');
				S2.init($('#board_id'), { allowClear: true, placeholder: 'Select School First' });
			}
			autofillBooksetName(false);
		});

		$('#board_id').off('change.booksetName').on('change.booksetName', function() {
			autofillBooksetName(false);
		});

		$('#grade_id').off('change.booksetName').on('change.booksetName', function() {
			autofillBooksetName(false);
		});

		$('#regenerate_bookset_name').on('click', function() {
			autofillBooksetName(true);
		});
		
		
		// Add new package (with optional existing data)
		window.addPackage = function(existingPackage) {
			console.log('addPackage called with:', existingPackage);
			packageCounter++;
			var packageIndex = packages.length;
			console.log('packageCounter:', packageCounter, 'packageIndex:', packageIndex);
			
			var packageHtml = `
				<div class="package-card mb-3 border border-danger rounded" id="package_${packageCounter}" data-package-status="incomplete">
					<div class="card-header bg-danger bg-opacity-10 border-bottom border-danger d-flex justify-content-between align-items-center py-2">
						<div class="d-flex align-items-center gap-2">
							<span class="badge bg-danger rounded-pill">Package ${packageIndex + 1}</span>
							<span class="package-status-badge badge bg-secondary" data-package-id="${packageCounter}">Incomplete</span>
						</div>
						<button type="button" class="btn btn-sm btn-outline-danger" onclick="removePackage(${packageCounter})" title="Remove Package">
							<i class="isax isax-trash me-1"></i> Delete
						</button>
					</div>
					<div class="card-body p-3">
						<div class="row g-2 mb-3">
							<div class="col-md-3 col-sm-6">
								<label class="form-label small fw-semibold mb-1">Package Name <span class="text-danger">*</span></label>
								<input type="text" class="form-control form-control-sm package-name-input" data-package-id="${packageCounter}" placeholder="Enter package name" required value="${existingPackage ? (existingPackage.package_name || '') : ''}">
							</div>
							<div class="col-md-2 col-sm-6">
								<label class="form-label small fw-semibold mb-1">Package Price (₹) <span class="text-danger">*</span></label>
								<input type="number" class="form-control form-control-sm package-price-input" data-package-id="${packageCounter}" step="0.01" min="0" placeholder="0.00" required value="${existingPackage ? (existingPackage.package_price || '') : ''}">
							</div>
							<div class="col-md-2 col-sm-6">
								<label class="form-label small fw-semibold mb-1">Offer Price (₹) <span class="text-danger">*</span></label>
								<input type="number" class="form-control form-control-sm package-offer-price-input" data-package-id="${packageCounter}" step="0.01" min="0" placeholder="0.00" required value="${existingPackage ? (existingPackage.package_offer_price || '') : ''}">
							</div>
							<div class="col-md-2 col-sm-6">
								<label class="form-label small fw-semibold mb-1">GST (%) <span class="text-danger">*</span></label>
								<input type="number" class="form-control form-control-sm package-gst-input" data-package-id="${packageCounter}" step="0.01" min="0" max="100" placeholder="0.00" required value="${existingPackage ? (existingPackage.gst || '') : ''}">
							</div>
							<div class="col-md-3 col-sm-6">
								<label class="form-label small fw-semibold mb-1">HSN</label>
								<input type="text" class="form-control form-control-sm package-hsn-input" data-package-id="${packageCounter}" placeholder="HSN code" value="${existingPackage ? (existingPackage.hsn || '') : ''}">
							</div>
						</div>
						<div class="row g-2 mb-3">
							<div class="col-md-6 col-sm-6">
								<label class="form-label small fw-semibold mb-1">Is It? <span class="text-danger">*</span></label>
								<select class="form-select form-select-sm package-isit-select" data-package-id="${packageCounter}" required>
									<option value="mandatory" ${existingPackage && existingPackage.is_it == 'mandatory' ? 'selected' : ''}>Mandatory</option>
									<option value="optional" ${existingPackage && existingPackage.is_it == 'optional' ? 'selected' : ''}>Optional</option>
									<option value="mandatory+optional" ${existingPackage && existingPackage.is_it == 'mandatory+optional' ? 'selected' : ''}>Mandatory + Optional</option>
								</select>
							</div>
							<div class="col-md-6 col-sm-6">
								<label class="form-label small fw-semibold mb-1">Weight (gm) <span class="text-danger">*</span></label>
								<input type="number" class="form-control form-control-sm package-weight-input" data-package-id="${packageCounter}" step="0.01" min="0" placeholder="0.00" required value="${existingPackage ? (existingPackage.weight || '') : ''}">
							</div>
						</div>
						<div class="row g-2 mb-3">
							<div class="col-12">
								<label class="form-label small fw-semibold mb-1">Note</label>
								<textarea id="package_note_${packageCounter}" class="form-control form-control-sm package-note-input" data-package-id="${packageCounter}" rows="3" placeholder="Optional note"></textarea>
							</div>
						</div>
					</div>
				</div>
			`;
			
			$('#packages_area').append(packageHtml);
			
			// Initialize Select2 for the new package dropdowns
			S2.init($('.package-isit-select[data-package-id="' + packageCounter + '"]'), {
				minimumResultsForSearch: Infinity
			});
			
			// Initialize package object
			var packageObj = {
				id: packageCounter,
				package_name: existingPackage ? (existingPackage.package_name || '') : '',
				package_price: existingPackage ? (existingPackage.package_price || '') : '',
				package_offer_price: existingPackage ? (existingPackage.package_offer_price || '') : '',
				gst: existingPackage ? (existingPackage.gst || '') : '',
				hsn: existingPackage ? (existingPackage.hsn || '') : '',
				is_it: existingPackage ? (existingPackage.is_it || 'mandatory') : 'mandatory',
				weight: existingPackage ? (existingPackage.weight || '') : '',
				note: existingPackage ? (existingPackage.note || '') : ''
			};
			
			// If this is an existing package, update the packages array
			if (existingPackage) {
				var existingIndex = packages.findIndex(function(p) { return p === existingPackage; });
				if (existingIndex >= 0) {
					packages[existingIndex] = packageObj;
				} else {
					packages.push(packageObj);
				}
			} else {
				packages.push(packageObj);
			}
			
			// Bind events
			bindPackageEvents(packageCounter);
			initPackageNoteEditor(packageCounter, packageObj.note || '');
			
			// Update package status initially
			updatePackageStatus(packageCounter);
			
			// Update summary
			updatePackageSummary();
		};
		
		// Remove package
		window.removePackage = function(packageId) {
			if (packages.length <= 1) {
				toastr.warning('At least one package is required.', 'Validation');
				return;
			}
			
			if (confirm('Are you sure you want to remove this package?')) {
				destroyPackageNoteEditor(packageId);
				$('#package_' + packageId).fadeOut(300, function() {
					$(this).remove();
					packages = packages.filter(function(pkg) {
						return pkg.id !== packageId;
					});
					
					// Renumber packages
					renumberPackages();
					updatePackageSummary();
				});
			}
		};
		
		// Renumber packages
		function renumberPackages() {
			$('.package-card').each(function(index) {
				var $badge = $(this).find('.badge:first');
				$badge.text('Package ' + (index + 1));
			});
		}
		
		// Update package status badge
		function updatePackageStatus(packageId) {
			var packageObj = packages.find(function(p) { return p.id === packageId; });
			var $badge = $('.package-status-badge[data-package-id="' + packageId + '"]');
			
			if (!packageObj) {
				$badge.removeClass('bg-success bg-warning').addClass('bg-secondary').text('Incomplete');
				// Update card color to red
				var $card = $('#package_' + packageId);
				$card.removeClass('border-success border-warning').addClass('border-danger');
				$card.attr('data-package-status', 'incomplete');
				$card.find('.card-header').removeClass('bg-success bg-opacity-10 bg-warning bg-opacity-10 border-success border-warning').addClass('bg-danger bg-opacity-10 border-danger');
				$card.find('.badge:first').removeClass('bg-success bg-warning').addClass('bg-danger');
				return;
			}
			
			var packageNameCheck = !!packageObj.package_name && packageObj.package_name.trim() !== '';
			var packagePriceCheck = !!packageObj.package_price && packageObj.package_price !== '' && parseFloat(packageObj.package_price) >= 0;
			var offerPriceCheck = !!packageObj.package_offer_price && packageObj.package_offer_price !== '' && parseFloat(packageObj.package_offer_price) >= 0;
			var gstCheck = !!packageObj.gst && packageObj.gst !== '' && parseFloat(packageObj.gst) >= 0 && parseFloat(packageObj.gst) <= 100;
			var isItCheck = !!packageObj.is_it;
			var weightParsed = parseFloat(packageObj.weight);
			var weightCheck = !!packageObj.weight && packageObj.weight !== '' && weightParsed > 0 && !isNaN(weightParsed);
			
			var isValid = packageNameCheck && packagePriceCheck && offerPriceCheck && gstCheck && isItCheck && weightCheck;
			
			if (isValid) {
				$badge.removeClass('bg-secondary bg-warning').addClass('bg-success').text('Complete');
				// Update card color to green
				var $card = $('#package_' + packageId);
				$card.removeClass('border-danger border-warning').addClass('border-success');
				$card.attr('data-package-status', 'complete');
				$card.find('.card-header').removeClass('bg-danger bg-opacity-10 bg-warning bg-opacity-10 border-danger border-warning').addClass('bg-success bg-opacity-10 border-success');
				$card.find('.badge:first').removeClass('bg-danger bg-warning').addClass('bg-success');
			} else {
				$badge.removeClass('bg-success bg-warning').addClass('bg-secondary').text('Incomplete');
				// Update card color to red
				var $card = $('#package_' + packageId);
				$card.removeClass('border-success border-warning').addClass('border-danger');
				$card.attr('data-package-status', 'incomplete');
				$card.find('.card-header').removeClass('bg-success bg-opacity-10 bg-warning bg-opacity-10 border-success border-warning').addClass('bg-danger bg-opacity-10 border-danger');
				$card.find('.badge:first').removeClass('bg-success bg-warning').addClass('bg-danger');
			}
		}
		
		// Clear validation errors for a field
		function clearFieldError($field) {
			$field.removeClass('is-invalid');
			$field.next('.invalid-feedback').remove();
			$field.closest('.mb-3').find('.invalid-feedback').remove();
			if ($field.hasClass('select2-hidden-accessible')) {
				$field.next('.select2-container').find('.select2-selection').removeClass('is-invalid');
			}
			$field.parent().find('.invalid-feedback').remove();
		}
		
		// Bind package events
		function bindPackageEvents(packageId) {
			// Package name
			$('.package-name-input[data-package-id="' + packageId + '"]').on('input', function() {
				clearFieldError($(this));
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				if (packageObj) {
					packageObj.package_name = $(this).val();
					updatePackageStatus(packageId);
				}
			});
			
			// Package price
			$('.package-price-input[data-package-id="' + packageId + '"]').on('input', function() {
				clearFieldError($(this));
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				if (packageObj) {
					packageObj.package_price = $(this).val();
					updatePackageStatus(packageId);
				}
			});
			
			// Package offer price
			$('.package-offer-price-input[data-package-id="' + packageId + '"]').on('input', function() {
				clearFieldError($(this));
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				if (packageObj) {
					packageObj.package_offer_price = $(this).val();
					updatePackageStatus(packageId);
				}
			});
			
			// GST
			$('.package-gst-input[data-package-id="' + packageId + '"]').on('input', function() {
				clearFieldError($(this));
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				if (packageObj) {
					packageObj.gst = $(this).val();
					updatePackageStatus(packageId);
				}
			});
			
			// HSN
			$('.package-hsn-input[data-package-id="' + packageId + '"]').on('input', function() {
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				if (packageObj) {
					packageObj.hsn = $(this).val();
				}
			});
			
			// Is It
			$('.package-isit-select[data-package-id="' + packageId + '"]').on('change', function() {
				clearFieldError($(this));
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				if (packageObj) {
					packageObj.is_it = $(this).val();
					updatePackageStatus(packageId);
					updatePackageSummary();
				}
			});
			
			// Weight
			$('.package-weight-input[data-package-id="' + packageId + '"]').on('input', function() {
				clearFieldError($(this));
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				if (packageObj) {
					packageObj.weight = $(this).val();
					updatePackageStatus(packageId);
				}
			});
			
			// Note is handled by CKEditor change listener in initPackageNoteEditor
		}
		
		// Update package summary
		function updatePackageSummary() {
			var total = packages.length;
			var mandatory = packages.filter(function(p) { return p.is_it === 'mandatory'; }).length;
			var optional = packages.filter(function(p) { return p.is_it === 'optional'; }).length;
			var mandatoryOptional = packages.filter(function(p) { return p.is_it === 'mandatory+optional'; }).length;
			
			var mandatoryOptionalTotal = mandatoryOptional;
			
			$('#mandatory_optional_total_text').text(mandatoryOptionalTotal);
			$('#mandatory_packages').attr('max', mandatoryOptionalTotal);
			
			// Make mandatory_packages required only if there are mandatory+optional packages
			var $mandatoryPackagesInput = $('#mandatory_packages');
			var $requiredIndicator = $('#mandatory_packages_required_indicator');
			
			if (mandatoryOptionalTotal > 0) {
				$mandatoryPackagesInput.attr('required', 'required');
				$mandatoryPackagesInput.attr('min', 1);
				$requiredIndicator.show();
				// Ensure value is at least 1 when there are mandatory+optional packages
				if (parseInt($mandatoryPackagesInput.val()) < 1) {
					$mandatoryPackagesInput.val(1);
				}
			} else {
				$mandatoryPackagesInput.removeAttr('required');
				$mandatoryPackagesInput.attr('min', 0);
				$requiredIndicator.hide();
				if (!$mandatoryPackagesInput.val() || $mandatoryPackagesInput.val() == '') {
					$mandatoryPackagesInput.val(0);
				}
			}
		}
		
		// Form submission
		$('#bookset-without-products-form').on('submit', function(e) {
			if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['bookset_note']) {
				CKEDITOR.instances['bookset_note'].updateElement();
			}
			if (!$('#school_id').val() || !$('#board_id').val() || !$('#grade_id').val() || !$.trim($('#bookset_name').val())) {
				e.preventDefault();
				toastr.error('Please fill all required fields in Bookset Information section (Bookset Name, School, Board, Grade).', 'Validation Error');
				$('html, body').animate({
					scrollTop: $('#bookset_name').closest('.be-panel').offset().top - 100
				}, 500);
				return false;
			}
			
			// Collect all package data
			packages.forEach(function(pkg) {
				pkg.package_name = $('.package-name-input[data-package-id="' + pkg.id + '"]').val();
				pkg.package_price = $('.package-price-input[data-package-id="' + pkg.id + '"]').val();
				pkg.package_offer_price = $('.package-offer-price-input[data-package-id="' + pkg.id + '"]').val();
				pkg.gst = $('.package-gst-input[data-package-id="' + pkg.id + '"]').val();
				pkg.hsn = $('.package-hsn-input[data-package-id="' + pkg.id + '"]').val();
				
				var $isItSelect = $('.package-isit-select[data-package-id="' + pkg.id + '"]');
				var isItValue = $isItSelect.val();
				if ($isItSelect.hasClass('select2-hidden-accessible')) {
					isItValue = $isItSelect.select2('val');
				}
				pkg.is_it = isItValue;
				
				var weightValue = $('.package-weight-input[data-package-id="' + pkg.id + '"]').val();
				pkg.weight = weightValue;
				pkg.note = getPackageNoteValue(pkg.id);
			});
			
			if (packages.length === 0) {
				e.preventDefault();
				toastr.error('Please add at least one package.', 'Validation Error');
				return false;
			}
			
			$('.is-invalid').removeClass('is-invalid');
			$('.invalid-feedback').remove();
			
			var isValid = true;
			var firstErrorElement = null;
			var errorMessages = [];
			
			for (var i = 0; i < packages.length; i++) {
				var pkg = packages[i];
				var index = i;
				var packageErrors = [];
				
				// Check package name
				var $packageNameInput = $('.package-name-input[data-package-id="' + pkg.id + '"]');
				var packageNameValue = $packageNameInput.val();
				pkg.package_name = packageNameValue;
				var packageNameCheck = !packageNameValue || packageNameValue.trim() === '';
				
				if (packageNameCheck) {
					$packageNameInput.addClass('is-invalid');
					$packageNameInput.after('<div class="invalid-feedback">Please enter package name</div>');
					packageErrors.push('Package Name');
					if (!firstErrorElement) firstErrorElement = $packageNameInput;
				}
				
				// Check package price
				var $packagePriceInput = $('.package-price-input[data-package-id="' + pkg.id + '"]');
				var packagePriceValue = $packagePriceInput.val();
				pkg.package_price = packagePriceValue;
				var packagePriceParsed = parseFloat(packagePriceValue);
				var packagePriceCheck = !packagePriceValue || packagePriceValue === '' || packagePriceParsed < 0 || isNaN(packagePriceParsed);
				
				if (packagePriceCheck) {
					$packagePriceInput.addClass('is-invalid');
					$packagePriceInput.after('<div class="invalid-feedback">Please enter a valid package price</div>');
					packageErrors.push('Package Price');
					if (!firstErrorElement) firstErrorElement = $packagePriceInput;
				}
				
				// Check offer price
				var $offerPriceInput = $('.package-offer-price-input[data-package-id="' + pkg.id + '"]');
				var offerPriceValue = $offerPriceInput.val();
				pkg.package_offer_price = offerPriceValue;
				var offerPriceParsed = parseFloat(offerPriceValue);
				var offerPriceCheck = !offerPriceValue || offerPriceValue === '' || offerPriceParsed < 0 || isNaN(offerPriceParsed);
				
				if (offerPriceCheck) {
					$offerPriceInput.addClass('is-invalid');
					$offerPriceInput.after('<div class="invalid-feedback">Please enter a valid offer price</div>');
					packageErrors.push('Offer Price');
					if (!firstErrorElement) firstErrorElement = $offerPriceInput;
				}
				
				// Check GST
				var $gstInput = $('.package-gst-input[data-package-id="' + pkg.id + '"]');
				var gstValue = $gstInput.val();
				pkg.gst = gstValue;
				var gstParsed = parseFloat(gstValue);
				var gstCheck = !gstValue || gstValue === '' || gstParsed < 0 || gstParsed > 100 || isNaN(gstParsed);
				
				if (gstCheck) {
					$gstInput.addClass('is-invalid');
					$gstInput.after('<div class="invalid-feedback">Please enter a valid GST (0-100)</div>');
					packageErrors.push('GST');
					if (!firstErrorElement) firstErrorElement = $gstInput;
				}
				
				// Check is_it
				var $isItSelect = $('.package-isit-select[data-package-id="' + pkg.id + '"]');
				var isItValue = $isItSelect.val();
				if ($isItSelect.hasClass('select2-hidden-accessible')) {
					isItValue = $isItSelect.select2('val');
				}
				pkg.is_it = isItValue;
				
				if (!isItValue || isItValue === '' || isItValue === null || isItValue === undefined) {
					$isItSelect.addClass('is-invalid');
					if ($isItSelect.hasClass('select2-hidden-accessible')) {
						$isItSelect.next('.select2-container').find('.select2-selection').addClass('is-invalid');
					}
					$isItSelect.closest('.mb-3').find('label').after('<div class="invalid-feedback">Please select "Is It?"</div>');
					packageErrors.push('Is It?');
					if (!firstErrorElement) firstErrorElement = $isItSelect;
				}
				
				// Check weight
				var $weightInput = $('.package-weight-input[data-package-id="' + pkg.id + '"]');
				var weightValue = $weightInput.val();
				pkg.weight = weightValue;
				var weightParsed = parseFloat(weightValue);
				var weightCheck = !weightValue || weightValue === '' || weightParsed <= 0 || isNaN(weightParsed);
				
				if (weightCheck) {
					$weightInput.addClass('is-invalid');
					$weightInput.after('<div class="invalid-feedback">Please enter a valid weight</div>');
					packageErrors.push('Weight');
					if (!firstErrorElement) firstErrorElement = $weightInput;
				}
				
				if (packageErrors.length > 0) {
					isValid = false;
					errorMessages.push('Package ' + (index + 1) + ': ' + packageErrors.join(', '));
				}
			}
			
			if (!isValid) {
				if (firstErrorElement) {
					$('html, body').animate({
						scrollTop: firstErrorElement.offset().top - 100
					}, 500);
					firstErrorElement.focus();
				}
				
				var errorCount = errorMessages.length;
				toastr.error('Please fix ' + errorCount + ' required field(s). Check highlighted fields above.', 'Validation Error');
			}
			
			if (!isValid) {
				e.preventDefault();
				return false;
			}
			
			// Set hidden input
			$('#packages_data').val(JSON.stringify(packages));
		});
		
		// Bind add package button
		$('#add_package_btn').on('click', function(e) {
			e.preventDefault();
			window.addPackage();
		});
		
		// Load existing packages (Select2 already initialized above)
		console.log('About to load packages, count:', packages.length);
		if (packages.length > 0) {
			console.log('Loading existing packages...');
			packages.forEach(function(pkg, index) {
				console.log('Loading package', index + 1, ':', pkg);
				window.addPackage(pkg);
			});
			console.log('Finished loading packages');
		} else {
			console.log('No existing packages, adding empty package');
			// Initialize first package if none exist
			window.addPackage();
		}
	}
	
	// Start checking for jQuery
	initScript();
})();
</script>
