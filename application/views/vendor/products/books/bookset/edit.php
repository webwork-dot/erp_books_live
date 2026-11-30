<!-- Start Breadcrumb -->
<div class="d-flex d-block align-items-center justify-content-between flex-wrap gap-3 mb-3">
	<div>
		<h6><a href="<?php echo base_url('products/bookset?tab=with_product'); ?>"><i class="isax isax-arrow-left me-2"></i>Edit Bookset</a></h6>
	</div>
</div>
<!-- End Breadcrumb -->

<style>
	.packages-container {
		padding-right: 10px;
		position: relative;
		display: block;
	}
	.package-card {
		transition: all 0.3s ease;
		box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	}
	
	.package-card .card-header {
		font-size: 0.9rem;
		font-weight: 600;
	}
	.package-card .form-label {
		font-size: 0.85rem;
		margin-bottom: 0.25rem;
	}
	.package-card .table {
		font-size: 0.875rem;
	}
	.package-card .table th {
		font-size: 0.8rem;
		font-weight: 600;
		padding: 0.5rem;
	}
	.package-card .table td {
		padding: 0.5rem;
		vertical-align: middle;
	}
	.package-status-badge {
		font-size: 0.75rem;
		padding: 0.25rem 0.5rem;
	}
	.package-products-table .form-control-sm {
		font-size: 0.8rem;
		padding: 0.25rem 0.5rem;
	}
	/* Validation error styling */
	.is-invalid {
		border-color: #dc3545 !important;
	}
	.invalid-feedback {
		display: block;
		width: 100%;
		margin-top: 0.25rem;
		font-size: 0.875rem;
		color: #dc3545;
	}
	.select2-container--default .select2-selection.is-invalid {
		border-color: #dc3545 !important;
	}

	
</style>

<?php echo form_open(base_url('products/bookset/edit/' . $bookset['id']), array('id' => 'bookset-with-products-form')); ?>

<div class="container-fluid px-0">
<!-- Bookset Basic Information -->
<div class="row mb-3">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<h2 class="border-bottom pb-3 mb-3">Bookset Information</h2>
					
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
						<div class="col-lg-4 col-md-6">
							<div class="mb-3">
								<label class="form-label">School <span class="text-danger">*</span></label>
								<select name="school_id" id="school_id" class="select" required>
									<option value="">Select School</option>
									<?php if (!empty($schools)): ?>
										<?php foreach ($schools as $school): ?>
											<?php 
											if (!empty($school['type']) && $school['type'] == 'branch' && !empty($school['parent_school_name'])) {
												// Branch format: Parent School Name - Branch Name
												$displayText = htmlspecialchars($school['parent_school_name']) . ' - ' . htmlspecialchars($school['school_name']);
											} else {
												// School format: just the school name
												$displayText = htmlspecialchars($school['school_name']);
											}
											$selected = (isset($bookset['school_id']) && $bookset['school_id'] == $school['id']) ? 'selected' : '';
											?>
											<option value="<?php echo $school['id']; ?>" data-type="<?php echo isset($school['type']) ? $school['type'] : 'school'; ?>" <?php echo $selected; ?>>
												<?php echo $displayText; ?>
											</option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
								<?php echo form_error('school_id', '<div class="text-danger fs-13 mt-1">', '</div>'); ?>
							</div>
						</div>
						<div class="col-lg-4 col-md-6">
							<div class="mb-3">
								<label class="form-label">Board <span class="text-danger">*</span></label>
								<select name="board_id" id="board_id" class="select" required>
									<option value="">Select School First</option>
								</select>
								<?php echo form_error('board_id', '<div class="text-danger fs-13 mt-1">', '</div>'); ?>
							</div>
						</div>
						<div class="col-lg-4 col-md-6">
							<div class="mb-3">
								<label class="form-label">Grade <span class="text-danger">*</span></label>
								<select name="grade_id" id="grade_id" class="select" required>
									<option value="">Select Grade</option>
									<?php if (!empty($grades)): ?>
										<?php foreach ($grades as $grade): ?>
											<option value="<?php echo $grade['id']; ?>" <?php echo (isset($bookset['grade_id']) && $bookset['grade_id'] == $grade['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($grade['name']); ?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
								<?php echo form_error('grade_id', '<div class="text-danger fs-13 mt-1">', '</div>'); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Add Packages -->
<div class="row mb-3">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<h2 class="mb-4">Edit Packages</h2>

				<div id="packages_area" class="packages-container row g-3">
					<!-- Packages will be added here dynamically -->
				</div>

				<!-- Initial Add Package Button -->
				<div id="initial_add_package" class="mt-3 text-center" style="display: block;">
					<button type="button" class="btn btn-primary btn-lg" id="add_first_package_btn">
						<i class="isax isax-add"></i> Add First Package
					</button>
					<div class="mt-2">
						<small class="text-muted">Click to add your first package. Additional packages can be added from each package's bottom.</small>
					</div>
				</div>

				<!-- Hidden when packages exist -->
				<div id="packages_help_text" class="mt-3 text-center" style="display: none;">
					<small class="text-muted">Packages are displayed one by one. Each package has an "Add Next Package" button at the bottom.</small>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Final Bookset Details -->
<div class="row mb-3">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<h2 class="border-bottom pb-3 mb-3">Final Bookset Details</h2>
					
					<div class="row gx-3">
						<div class="col-lg-6 col-md-6">
							<div class="mb-3">
								<label class="form-label">Mandatory Packages <span class="text-danger" id="mandatory_packages_required_indicator" style="display: none;">*</span></label>
								<div class="input-group">
									<input type="number" name="mandatory_packages" id="mandatory_packages" class="form-control" min="0" style="max-width: 80px;" value="<?php echo isset($bookset['mandatory_packages']) ? $bookset['mandatory_packages'] : 0; ?>">
									<span class="input-group-text bg-transparent border-start-0">is mandatory out of <strong id="mandatory_optional_total_text" class="mx-1">0</strong> mandatory + optional packages</span>
								</div>
								<small class="text-muted">Enter the number of mandatory packages required (only applicable when there are mandatory+optional packages)</small>
							</div>
						</div>
						<div class="col-lg-6 col-md-6">
							<div class="mb-3">
								<label class="form-label">Status <span class="text-danger">*</span></label>
								<select name="status" id="status" class="select" required>
									<option value="active" <?php echo (isset($bookset['status']) && $bookset['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
									<option value="inactive" <?php echo (isset($bookset['status']) && $bookset['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
								</select>
							</div>
						</div>
					</div>
					
					<!-- Hidden inputs for packages data -->
					<input type="hidden" name="packages_data" id="packages_data" value="">
					
				<div class="row mt-4">
					<div class="col-12 text-end">
						<button type="submit" class="btn btn-primary">
							<i class="isax isax-save"></i> Update Bookset
						</button>
					</div>
				</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>

<?php echo form_close(); ?>

<script>
(function() {
	function initScript() {
		if (
			typeof window.jQuery === 'undefined' ||
			typeof jQuery.fn.select2 === 'undefined'
		) {
			setTimeout(initScript, 100);
			return;
		}

		
		var $ = window.jQuery;
		
		// Declare variables first
		var packages = <?php echo json_encode($existing_packages ?? []); ?>;
		var packageCounter = 0;
		
		// Get types for dropdown
		var types = <?php echo json_encode($types ?? []); ?>;
		
		// Pre-load boards when school is selected
		var schoolId = $('#school_id').val();
		if (schoolId) {
			loadBoards(schoolId);
		}
		
		// Populate category dropdown when package is added (only main categories)
		function populateTypeDropdown(packageId) {
			var $select = $('.package-type-select[data-package-id="' + packageId + '"]');
			$select.empty().append('<option value="">Select Category</option>');
			
			// Show main categories: Textbook, Notebook, and Stationery
			$select.append('<option value="textbook" data-category="textbook">Textbook</option>');
			$select.append('<option value="notebook" data-category="notebook">Notebook</option>');
			$select.append('<option value="stationery" data-category="stationery">Stationery</option>');
			
			// Initialize Select2 if needed
			if ($select.hasClass('select')) {
				$select.select2();
			}
		}
		
		// Load boards when school is selected
		function loadBoards(schoolId) {
			var $boardSelect = $('#board_id');
			
			if (!schoolId) {
				if ($boardSelect.length && $boardSelect.hasClass('select2-hidden-accessible')) {
					$boardSelect.select2('destroy');
				}
				$boardSelect.empty().append('<option value="">Select School First</option>');
				if ($boardSelect.hasClass('select')) {
					$boardSelect.select2();
				}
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
					if ($boardSelect.length && $boardSelect.hasClass('select2-hidden-accessible')) {
						$boardSelect.select2('destroy');
					}
					
					if (response.status === 'success' && response.boards && response.boards.length > 0) {
						$boardSelect.empty().append('<option value="">Select Board</option>');
						response.boards.forEach(function(board) {
							var selected = (board.id == <?php echo isset($bookset['board_id']) ? $bookset['board_id'] : 0; ?>) ? 'selected' : '';
							$boardSelect.append('<option value="' + board.id + '" ' + selected + '>' + board.board_name + '</option>');
						});
					} else {
						$boardSelect.empty().append('<option value="">No boards available</option>');
					}
					
					if ($boardSelect.hasClass('select')) {
						$boardSelect.select2();
					}
					
					// Trigger change to update Select2 display
					$boardSelect.trigger('change');
				},
				error: function() {
					if ($boardSelect.length && $boardSelect.hasClass('select2-hidden-accessible')) {
						$boardSelect.select2('destroy');
					}
					$boardSelect.empty().append('<option value="">Error loading boards</option>');
					if ($boardSelect.hasClass('select')) {
						$boardSelect.select2();
					}
				}
			});
		}
		
		// Bind school change event
		$('#school_id').off('change').on('change', function() {
			var schoolId = $(this).val();
			if (schoolId) {
				loadBoards(schoolId);
			} else {
				$('#board_id').empty().append('<option value="">Select School First</option>');
				if ($('#board_id').hasClass('select2-hidden-accessible')) {
					$('#board_id').select2('destroy');
				}
				if ($('#board_id').hasClass('select')) {
					$('#board_id').select2();
				}
				// Clear grade selection and reload products when school is cleared
				$('#grade_id').val('');
				reloadAllPackageProducts();
			}
		});

		// Bind board change event to reload products
		$('#board_id').off('change').on('change', function() {
			reloadAllPackageProducts();
		});

		// Bind grade change event to reload products
		$('#grade_id').off('change').on('change', function() {
			reloadAllPackageProducts();
		});
		
		
		// Add new package (with optional existing data)
		window.addPackage = function(existingPackage) {
			packageCounter++;
			var packageIndex = packages.length;
			
			var packageHtml = `
				<div class="col-12 mb-3">
					<div class="package-card border border-danger rounded" id="package_${packageCounter}" data-package-status="incomplete">
					<div class="card-header bg-danger bg-opacity-10 border-bottom border-danger d-flex justify-content-between align-items-center py-2">
						<div class="d-flex align-items-center gap-2">
							<span class="badge bg-danger rounded-pill">Package ${packageIndex + 1}</span>
							<span class="package-status-badge badge bg-secondary" data-package-id="${packageCounter}">Incomplete</span>
						</div>
						<button type="button" class="btn btn-sm btn-outline-danger" onclick="removePackage(${packageCounter})" title="Remove Package">
							<i class="isax isax-trash me-1"></i> Delete Package
						</button>
					</div>
					<div class="card-body p-3">
						<div class="row g-2 mb-3">
							<div class="col-md-4 col-sm-6">
								<label class="form-label small fw-semibold mb-1">Category <span class="text-danger">*</span></label>
								<select class="form-select form-select-sm package-type-select" data-package-id="${packageCounter}" required>
									<option value="">Select Category</option>
								</select>
							</div>
							<div class="col-md-4 col-sm-6">
								<label class="form-label small fw-semibold mb-1">Package Name <span class="text-danger">*</span></label>
								<input type="text" class="form-control form-control-sm package-name-input" data-package-id="${packageCounter}" placeholder="Enter package name" required value="${existingPackage ? (existingPackage.package_name || '') : ''}">
							</div>
							<div class="col-md-4 col-sm-12">
								<label class="form-label small fw-semibold mb-1">Note</label>
								<input type="text" class="form-control form-control-sm package-note-input" data-package-id="${packageCounter}" placeholder="Optional note" value="${existingPackage ? (existingPackage.note || '') : ''}">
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
								<div class="input-group input-group-sm">
									<input type="number" class="form-control form-control-sm package-weight-input" data-package-id="${packageCounter}" step="0.01" min="0" placeholder="0.00" required value="${existingPackage ? (existingPackage.weight || '') : ''}">
									<span class="input-group-text bg-light">
										<small class="text-muted"><i class="isax isax-calculator me-1"></i>Auto</small>
									</span>
								</div>
							</div>
						</div>
						
						<div class="mb-3">
							<label class="form-label small fw-semibold mb-1">Select Products <span class="text-danger">*</span></label>
							<select class="form-select form-select-sm package-product-select" data-package-id="${packageCounter}" multiple>
								<option value="">Select Category First</option>
							</select>
							<small class="text-muted">Select multiple products</small>
						</div>
						
						<div class="table-responsive">
							<table class="table table-sm table-bordered table-hover mb-0 package-products-table" data-package-id="${packageCounter}">
								<thead class="table-light">
									<tr>
										<th style="width: 22%;">Product Name</th>
										<th style="width: 22%;">Display Name</th>
										<th style="width: 10%;">Qty</th>
										<th style="width: 16%;">Discounted MRP (Incl. GST)</th>
										<th style="width: 12%;">GST %</th>
										<th style="width: 18%;">Action</th>
									</tr>
								</thead>
								<tbody class="package-products-tbody" data-package-id="${packageCounter}">
									<tr class="no-products-row">
										<td colspan="6" class="text-center text-muted py-3">
											<i class="isax isax-box-1"></i> No products selected
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>

					<!-- Add Package Button at bottom of each package -->
					<div class="text-center mt-3 pt-3 border-top">
						<button type="button" class="btn btn-primary btn-sm add-next-package-btn" data-package-id="${packageCounter}">
							<i class="isax isax-add"></i> Add Next Package
						</button>
					</div>
				</div>
				</div>
			`;
			
			$('#packages_area').append(packageHtml);

			// Hide "Add Next Package" button from all packages except the last one
			$('.add-next-package-btn').hide();
			$('.package-card').last().find('.add-next-package-btn').show();

			// Populate type dropdown
			populateTypeDropdown(packageCounter);
			
			// Initialize Select2 for the new package dropdowns
			$('.package-type-select[data-package-id="' + packageCounter + '"]').select2();
			$('.package-product-select[data-package-id="' + packageCounter + '"]').select2({
				placeholder: 'Select Products',
				allowClear: true
			});
			$('.package-isit-select[data-package-id="' + packageCounter + '"]').select2();
			
			// Initialize package object
			var packageObj = {
				id: packageCounter,
				category: existingPackage ? (existingPackage.category || '') : '',
				package_name: existingPackage ? (existingPackage.package_name || '') : '',
				products: existingPackage ? (existingPackage.products || []) : [],
				is_it: existingPackage ? (existingPackage.is_it || 'mandatory') : 'mandatory',
				weight: existingPackage ? (existingPackage.weight || '') : '',
				note: existingPackage ? (existingPackage.note || '') : ''
			};

			// Infer category from saved products when package.category is empty
			if (!packageObj.category && packageObj.products && packageObj.products.length > 0) {
				packageObj.category = packageObj.products[0].product_type || 'textbook';
			}
			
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
			
			// Bind events before setting category (avoid unbound change handlers)
			bindPackageEvents(packageCounter);

			// Show already-saved products immediately (don't wait for AJAX catalog)
			if (packageObj.products && packageObj.products.length > 0) {
				renderPackageProducts(packageCounter);
			}

			// Set category in Select2 UI without firing the wipe-on-change handler
			if (packageObj.category) {
				var $typeSelect = $('.package-type-select[data-package-id="' + packageCounter + '"]');
				$typeSelect.val(packageObj.category);
				// Update Select2 display only (do NOT trigger full 'change' — that clears products)
				if ($typeSelect.hasClass('select2-hidden-accessible')) {
					$typeSelect.trigger('change.select2');
				}
				loadProductsForPackage(packageCounter, packageObj.category, packageObj.products);
			}
			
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
				$('#package_' + packageId).fadeOut(300, function() {
					$(this).remove();
					packages = packages.filter(function(pkg) {
						return pkg.id !== packageId;
					});

					// Renumber packages
					renumberPackages();
					updatePackageSummary();

					// Show initial button if no packages left
					if (packages.length === 0) {
						$('#initial_add_package').show();
						$('#packages_help_text').hide();
					} else {
						// Hide "Add Next Package" button from all packages except the last one
						$('.add-next-package-btn').hide();
						$('.package-card').last().find('.add-next-package-btn').show();
					}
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
			
			var categoryCheck = !!packageObj.category;
			var packageNameCheck = !!packageObj.package_name && packageObj.package_name.trim() !== '';
			var isItCheck = !!packageObj.is_it;
			var weightParsed = parseFloat(packageObj.weight);
			var weightCheck = !!packageObj.weight && packageObj.weight !== '' && weightParsed > 0 && !isNaN(weightParsed);
			var productsCheck = !!packageObj.products && packageObj.products.length > 0;
			
			var isValid = categoryCheck && packageNameCheck && isItCheck && weightCheck && productsCheck;
			
			if (isValid) {
				var allProductsValid = true;
				if (packageObj.products && packageObj.products.length > 0) {
					packageObj.products.forEach(function(product, index) {
						var $displayNameInput = $('.product-display-name[data-package-id="' + packageId + '"][data-product-index="' + index + '"]');
						var $quantityInput = $('.product-quantity[data-package-id="' + packageId + '"][data-product-index="' + index + '"]');
						var $discountedMrpInput = $('.product-discounted-mrp[data-package-id="' + packageId + '"][data-product-index="' + index + '"]');
						
						var displayNameValue = $displayNameInput.length ? $displayNameInput.val() : product.display_name;
						var quantityValue = $quantityInput.length ? $quantityInput.val() : product.quantity;
						var discountedMrpValue = $discountedMrpInput.length ? $discountedMrpInput.val() : product.discounted_mrp;
						
						if (!displayNameValue || displayNameValue.trim() === '' || 
							!quantityValue || parseInt(quantityValue) < 1 || 
							discountedMrpValue === '' || discountedMrpValue === null || discountedMrpValue === undefined || 
							parseFloat(discountedMrpValue) <= 0 || isNaN(parseFloat(discountedMrpValue))) {
							allProductsValid = false;
						}
					});
				}
				
				if (allProductsValid) {
					$badge.removeClass('bg-secondary bg-warning').addClass('bg-success').text('Complete');
					// Update card color to green
					var $card = $('#package_' + packageId);
					$card.removeClass('border-danger border-warning').addClass('border-success');
					$card.attr('data-package-status', 'complete');
					$card.find('.card-header').removeClass('bg-danger bg-opacity-10 bg-warning bg-opacity-10 border-danger border-warning').addClass('bg-success bg-opacity-10 border-success');
					$card.find('.badge:first').removeClass('bg-danger bg-warning').addClass('bg-success');
				} else {
					$badge.removeClass('bg-secondary bg-success').addClass('bg-warning').text('Incomplete');
					// Update card color to red
					var $card = $('#package_' + packageId);
					$card.removeClass('border-success border-warning').addClass('border-danger');
					$card.attr('data-package-status', 'incomplete');
					$card.find('.card-header').removeClass('bg-success bg-opacity-10 bg-warning bg-opacity-10 border-success border-warning').addClass('bg-danger bg-opacity-10 border-danger');
					$card.find('.badge:first').removeClass('bg-success bg-warning').addClass('bg-danger');
				}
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
			$field.closest('td').find('.invalid-feedback').remove();
			if ($field.hasClass('select2-hidden-accessible')) {
				$field.next('.select2-container').find('.select2-selection').removeClass('is-invalid');
			}
			$field.parent().find('.invalid-feedback').remove();
		}
		
		// Bind package events
		function bindPackageEvents(packageId) {
			// Category change - load products
			$('.package-type-select[data-package-id="' + packageId + '"]').on('change', function() {
				clearFieldError($(this));
				var category = $(this).val();
				
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				if (packageObj && category) {
					packageObj.category = category;
					packageObj.products = []; // category change resets product selection
					loadProductsForPackage(packageId, category, []);
					updatePackageStatus(packageId);
				} else {
					var $select = $('.package-product-select[data-package-id="' + packageId + '"]');
					if ($select.hasClass('select2-hidden-accessible')) {
						$select.select2('destroy');
					}
					$select.empty().append('<option value="">Select Category First</option>');
					$select.select2({
						placeholder: 'Select Products',
						allowClear: true
					});
					if (packageObj) {
						packageObj.products = [];
					}
					renderPackageProducts(packageId);
					updatePackageStatus(packageId);
				}
			});
			
			// Package name
			$('.package-name-input[data-package-id="' + packageId + '"]').on('input', function() {
				clearFieldError($(this));
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				if (packageObj) {
					packageObj.package_name = $(this).val();
					updatePackageStatus(packageId);
				}
			});
			
			// Product selection (multiple)
			$('.package-product-select[data-package-id="' + packageId + '"]').on('change', function() {
				clearFieldError($(this));
				var selectedProducts = $(this).val();
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				
				if (!packageObj) return;
				
				var availableProducts = {};
				$(this).find('option').each(function() {
					var productId = $(this).val();
					if (productId && $(this).data('product-data')) {
						availableProducts[productId] = $(this).data('product-data');
					}
				});
				
				// Preserve existing products data before rebuilding
				var existingProductsMap = {};
				if (packageObj.products && packageObj.products.length > 0) {
					packageObj.products.forEach(function(existingProduct) {
						var existingKey = existingProduct.id || (existingProduct.product_type + '_' + existingProduct.product_id);
						existingProductsMap[existingKey] = existingProduct;
					});
				}
				
				packageObj.products = [];
				if (selectedProducts && selectedProducts.length > 0) {
					selectedProducts.forEach(function(productId) {
						if (availableProducts[productId]) {
							var productData = availableProducts[productId];
							var productKey = productData.id || (productData.product_type + '_' + productData.product_id);
							var existingProduct = existingProductsMap[productKey] || existingProductsMap[productId];
							
							// Use existing product data if available, otherwise use defaults
							packageObj.products.push({
								id: productKey,
								product_id: productData.product_id,
								product_type: productData.product_type,
								product_name: productData.product_name,
								type_names: productData.type_names || '',
								display_name: existingProduct ? existingProduct.display_name : productData.product_name,
								quantity: existingProduct ? existingProduct.quantity : 1,
								discounted_mrp: existingProduct && existingProduct.discounted_mrp != null ? existingProduct.discounted_mrp : (productData.selling_price || 0),
								packaging_weight: existingProduct && existingProduct.packaging_weight != null ? existingProduct.packaging_weight : (productData.packaging_weight || 0),
								gst: (productData.gst != null ? productData.gst : (existingProduct && existingProduct.gst != null ? existingProduct.gst : 0))
							});
						} else if (existingProductsMap[productId]) {
							// Keep saved product even if option metadata was lost
							packageObj.products.push(existingProductsMap[productId]);
						}
					});
				}
				
				renderPackageProducts(packageId);
				updatePackageWeight(packageId); // Recalculate weight when products are added
				updatePackageStatus(packageId);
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
			
			// Note
			$('.package-note-input[data-package-id="' + packageId + '"]').on('input', function() {
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				if (packageObj) {
					packageObj.note = $(this).val();
				}
			});
		}
		
		// Load products for package based on category
		function loadProductsForPackage(packageId, category, existingProducts) {
			var $select = $('.package-product-select[data-package-id="' + packageId + '"]');
			var packageObj = packages.find(function(p) { return p.id === packageId; });
			// Only preserve products when an array is explicitly passed (edit load / reload).
			// Category changes pass [] so old products are not reattached.
			if (typeof existingProducts === 'undefined') {
				existingProducts = (packageObj && packageObj.products) ? packageObj.products : [];
			}
			if (!$.isArray(existingProducts)) {
				existingProducts = [];
			}
			
			if ($select.hasClass('select2-hidden-accessible')) {
				$select.select2('destroy');
			}
			
			$select.empty().append('<option value="">Loading...</option>');
			
			$.ajax({
				url: '<?php echo base_url("products/bookset/package/get_products_by_type"); ?>',
				type: 'GET',
				data: {
					category: category,
					board_id: $('#board_id').val(),
					grade_id: $('#grade_id').val()
				},
				dataType: 'json',
				success: function(response) {
					$select.empty();
					var selectedValues = [];
					var matchedKeys = {};
					
					if (response && response.success && response.products) {
						response.products.forEach(function(product) {
							var displayText = product.product_name;
							if (product.type_names) {
								displayText += ' (' + product.type_names + ')';
							}
							if (product.publisher_name) {
								displayText += ' - ' + product.publisher_name;
							}
							
							var $option = $('<option></option>')
								.attr('value', product.id)
								.text(displayText)
								.data('product-data', product);
							
							// Check if this product exists in existing products
							if (existingProducts && existingProducts.length > 0) {
								var existingProduct = existingProducts.find(function(p) {
									var pid = p.id || (p.product_type + '_' + p.product_id);
									return pid == product.id || (String(p.product_id) == String(product.product_id) && p.product_type == product.product_type);
								});
								if (existingProduct) {
									$option.prop('selected', true);
									selectedValues.push(product.id);
									matchedKeys[product.id] = true;
									existingProduct.id = product.id;
									existingProduct.product_name = product.product_name;
									existingProduct.type_names = product.type_names || '';
									if (product.gst != null) {
										existingProduct.gst = product.gst;
									}
									if (existingProduct.packaging_weight == null && product.packaging_weight != null) {
										existingProduct.packaging_weight = product.packaging_weight;
									}
								}
							}
							
							$select.append($option);
						});
					}

					// Keep saved products that are missing from the filtered catalog (still show in table + select)
					if (existingProducts && existingProducts.length > 0) {
						existingProducts.forEach(function(existingProduct) {
							var productKey = existingProduct.id || (existingProduct.product_type + '_' + existingProduct.product_id);
							if (matchedKeys[productKey]) {
								return;
							}
							var fallbackProduct = {
								id: productKey,
								product_id: existingProduct.product_id,
								product_type: existingProduct.product_type,
								product_name: existingProduct.product_name || existingProduct.display_name || productKey,
								type_names: existingProduct.type_names || '',
								packaging_weight: existingProduct.packaging_weight || 0,
								selling_price: existingProduct.discounted_mrp || 0
							};
							var $option = $('<option></option>')
								.attr('value', productKey)
								.text(fallbackProduct.product_name + ' (saved)')
								.prop('selected', true)
								.data('product-data', fallbackProduct);
							$select.append($option);
							selectedValues.push(productKey);
							existingProduct.id = productKey;
						});
					}
					
					$select.select2({
						placeholder: 'Select Products',
						allowClear: true
					});
					
					// Sync select + always render table (even if catalog was empty)
					if (selectedValues.length > 0) {
						$select.val(selectedValues).trigger('change');
					} else if (packageObj) {
						// Preserve existing products and paint the table
						if (existingProducts && existingProducts.length > 0) {
							packageObj.products = existingProducts;
						}
						renderPackageProducts(packageId);
						updatePackageStatus(packageId);
					} else {
						renderPackageProducts(packageId);
					}
				},
				error: function() {
					$select.empty().append('<option value="">Error loading products</option>');
					$select.select2({
						placeholder: 'Select Products',
						allowClear: true
					});
					// Still show saved products if catalog request failed
					if (packageObj && existingProducts && existingProducts.length > 0) {
						packageObj.products = existingProducts;
						renderPackageProducts(packageId);
						updatePackageStatus(packageId);
					}
				}
			});
		}

		// Function to reload products for all packages when board/grade changes
		function reloadAllPackageProducts() {
			packages.forEach(function(package) {
				if (package.category) {
					loadProductsForPackage(package.id, package.category, package.products);
				}
			});
		}

		// Render products table for a package
		function renderPackageProducts(packageId) {
			var packageObj = packages.find(function(p) { return p.id === packageId; });
			if (!packageObj) return;
			
			var $tbody = $('.package-products-tbody[data-package-id="' + packageId + '"]');
			$tbody.empty();
			
			if (!packageObj.products || packageObj.products.length === 0) {
				$tbody.append('<tr class="no-products-row"><td colspan="6" class="text-center text-muted">No products selected</td></tr>');
				return;
			}
			
			packageObj.products.forEach(function(product, index) {
				var gstPct = (product.gst != null && product.gst !== '') ? parseFloat(product.gst) : 0;
				if (isNaN(gstPct)) gstPct = 0;
				var incl = (parseFloat(product.discounted_mrp) || 0) * (parseInt(product.quantity, 10) || 1);
				var gstAmt = (gstPct > 0 && incl > 0) ? (incl - (incl * (100 / (100 + gstPct)))) : 0;
				var rowHtml = `
					<tr data-product-index="${index}">
						<td>${product.product_name}${product.type_names ? ' (' + product.type_names + ')' : ''}</td>
						<td>
							<input type="text" class="form-control form-control-sm product-display-name" 
								data-package-id="${packageId}" 
								data-product-index="${index}" 
								value="${product.display_name || product.product_name}" 
								required>
						</td>
						<td>
							<input type="number" class="form-control form-control-sm product-quantity" 
								data-package-id="${packageId}" 
								data-product-index="${index}" 
								value="${product.quantity || 1}" 
								min="1" 
								required>
						</td>
						<td>
							<input type="number" class="form-control form-control-sm product-discounted-mrp" 
								data-package-id="${packageId}" 
								data-product-index="${index}" 
								value="${product.discounted_mrp != null ? product.discounted_mrp : ''}" 
								step="0.01" 
								min="0.01" 
								required>
						</td>
						<td>
							<span class="badge bg-light text-dark border product-gst-badge" title="GST amount in price: ₹${gstAmt.toFixed(2)}">${gstPct.toFixed(2)}%</span>
							<div class="small text-muted mt-1">₹${gstAmt.toFixed(2)} incl.</div>
						</td>
						<td>
							<button type="button" class="btn btn-sm btn-danger remove-product-btn"
								data-package-id="${packageId}"
								data-product-index="${index}">
								<i class="isax isax-trash me-1"></i> Delete
							</button>
						</td>
					</tr>
				`;
				$tbody.append(rowHtml);
			});
			
			// Bind events for product fields
			bindProductFieldEvents(packageId);
		}
		
		// Bind events for product table fields
		function bindProductFieldEvents(packageId) {
			// Display name
			$('.product-display-name[data-package-id="' + packageId + '"]').off('input').on('input', function() {
				clearFieldError($(this));
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				var index = parseInt($(this).data('product-index'));
				if (packageObj && packageObj.products[index]) {
					packageObj.products[index].display_name = $(this).val();
					updatePackageStatus(packageId);
				}
			});
			
			// Quantity
			$('.product-quantity[data-package-id="' + packageId + '"]').off('input').on('input', function() {
				clearFieldError($(this));
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				var index = parseInt($(this).data('product-index'));
				if (packageObj && packageObj.products[index]) {
					packageObj.products[index].quantity = parseInt($(this).val()) || 1;
					updatePackageWeight(packageId); // Recalculate weight when quantity changes
					updatePackageStatus(packageId);
				}
			});
			
			// Discounted MRP
			$('.product-discounted-mrp[data-package-id="' + packageId + '"]').off('input').on('input', function() {
				clearFieldError($(this));
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				var index = parseInt($(this).data('product-index'));
				if (packageObj && packageObj.products[index]) {
					packageObj.products[index].discounted_mrp = parseFloat($(this).val()) || 0;
					updatePackageStatus(packageId);
				}
			});
			
			// Remove product
			$('.remove-product-btn[data-package-id="' + packageId + '"]').off('click').on('click', function() {
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				var index = parseInt($(this).data('product-index'));
				if (packageObj && packageObj.products && packageObj.products[index]) {
					var productId = packageObj.products[index].product_type + '_' + packageObj.products[index].product_id;
					packageObj.products.splice(index, 1);
					
					var $select = $('.package-product-select[data-package-id="' + packageId + '"]');
					var currentVal = $select.val() || [];
					currentVal = currentVal.filter(function(id) { return id !== productId; });
					$select.val(currentVal).trigger('change');

					renderPackageProducts(packageId);
					updatePackageWeight(packageId); // Recalculate weight when product is removed
					updatePackageStatus(packageId);
				}
			});
		}
		
		// Calculate package weight based on products
		function calculatePackageWeight(packageId) {
			var packageObj = packages.find(function(p) { return p.id === packageId; });
			if (!packageObj || !packageObj.products || packageObj.products.length === 0) {
				return 0;
			}

			var totalWeight = 0;
			packageObj.products.forEach(function(product) {
				var weight = parseFloat(product.packaging_weight) || 0;
				var quantity = parseInt(product.quantity) || 1;
				totalWeight += (weight * quantity);
			});

			return totalWeight;
		}

		// Update package weight input with calculated value
		function updatePackageWeight(packageId) {
			var calculatedWeight = calculatePackageWeight(packageId);
			var $weightInput = $('.package-weight-input[data-package-id="' + packageId + '"]');
			if (calculatedWeight > 0) {
				$weightInput.val(calculatedWeight.toFixed(2));
				// Update the package object
				var packageObj = packages.find(function(p) { return p.id === packageId; });
				if (packageObj) {
					packageObj.weight = calculatedWeight.toFixed(2);
				}
				updatePackageStatus(packageId);
			}
		}

		// Update package summary
		function updatePackageSummary() {
			var total = packages.length;
			var mandatory = packages.filter(function(p) { return p.is_it === 'mandatory'; }).length;
			var optional = packages.filter(function(p) { return p.is_it === 'optional'; }).length;
			var mandatoryOptional = packages.filter(function(p) { return p.is_it === 'mandatory+optional'; }).length;

			// Show/hide initial add package button based on package count
			if (total === 0) {
				$('#initial_add_package').show();
				$('#packages_help_text').hide();
			} else {
				$('#initial_add_package').hide();
				$('#packages_help_text').show();
			}
			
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
				// Set to 0 if no mandatory+optional packages
				if (!$mandatoryPackagesInput.val() || $mandatoryPackagesInput.val() == '') {
					$mandatoryPackagesInput.val(0);
				}
			}
		}
		
		// Form submission (same validation as add form)
		$('#bookset-with-products-form').on('submit', function(e) {
			if (!$('#school_id').val() || !$('#board_id').val() || !$('#grade_id').val()) {
				e.preventDefault();
				toastr.error('Please fill all required fields in Bookset Information section (School, Board, Grade).', 'Validation Error');
				$('html, body').animate({
					scrollTop: $('#school_id').closest('.card').offset().top - 100
				}, 500);
				return false;
			}
			
			// Collect all package data
			packages.forEach(function(pkg) {
				var $categorySelect = $('.package-type-select[data-package-id="' + pkg.id + '"]');
				var categoryValue = $categorySelect.val();
				if ($categorySelect.hasClass('select2-hidden-accessible')) {
					categoryValue = $categorySelect.select2('val');
				}
				if (categoryValue !== null && categoryValue !== undefined) {
					pkg.category = categoryValue;
				}
				
				pkg.package_name = $('.package-name-input[data-package-id="' + pkg.id + '"]').val();
				
				var $isItSelect = $('.package-isit-select[data-package-id="' + pkg.id + '"]');
				var isItValue = $isItSelect.val();
				if ($isItSelect.hasClass('select2-hidden-accessible')) {
					isItValue = $isItSelect.select2('val');
				}
				pkg.is_it = isItValue;
				
				var weightValue = $('.package-weight-input[data-package-id="' + pkg.id + '"]').val();
				pkg.weight = weightValue;
				pkg.note = $('.package-note-input[data-package-id="' + pkg.id + '"]').val();
				
				if (pkg.products && pkg.products.length > 0) {
					pkg.products.forEach(function(product, index) {
						var displayName = $('.product-display-name[data-package-id="' + pkg.id + '"][data-product-index="' + index + '"]').val();
						var quantity = $('.product-quantity[data-package-id="' + pkg.id + '"][data-product-index="' + index + '"]').val();
						var discountedMrp = $('.product-discounted-mrp[data-package-id="' + pkg.id + '"][data-product-index="' + index + '"]').val();
						
						if (displayName !== undefined) product.display_name = displayName;
						if (quantity !== undefined) product.quantity = parseInt(quantity) || 1;
						if (discountedMrp !== undefined) product.discounted_mrp = parseFloat(discountedMrp) || 0;
					});
				}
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
				
				var $categorySelect = $('.package-type-select[data-package-id="' + pkg.id + '"]');
				var categoryValue = $categorySelect.val();
				if ($categorySelect.hasClass('select2-hidden-accessible')) {
					categoryValue = $categorySelect.select2('val');
				}
				pkg.category = categoryValue;
				
				if (!categoryValue || categoryValue === '' || categoryValue === null || categoryValue === undefined) {
					$categorySelect.addClass('is-invalid');
					if ($categorySelect.hasClass('select2-hidden-accessible')) {
						$categorySelect.next('.select2-container').find('.select2-selection').addClass('is-invalid');
					}
					$categorySelect.closest('.mb-3').find('label').after('<div class="invalid-feedback">Please select a category</div>');
					packageErrors.push('Category');
					if (!firstErrorElement) firstErrorElement = $categorySelect;
				}
				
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
				
				var productsCheck = !pkg.products || pkg.products.length === 0;
				
				if (productsCheck) {
					var $productSelect = $('.package-product-select[data-package-id="' + pkg.id + '"]');
					$productSelect.addClass('is-invalid');
					if ($productSelect.hasClass('select2-hidden-accessible')) {
						$productSelect.next('.select2-container').find('.select2-selection').addClass('is-invalid');
					}
					$productSelect.closest('.mb-3').find('label').after('<div class="invalid-feedback d-block">Please select at least one product</div>');
					packageErrors.push('Products');
					if (!firstErrorElement) firstErrorElement = $productSelect;
				} else {
					for (var j = 0; j < pkg.products.length; j++) {
						var product = pkg.products[j];
						var $displayNameInput = $('.product-display-name[data-package-id="' + pkg.id + '"][data-product-index="' + j + '"]');
						var $quantityInput = $('.product-quantity[data-package-id="' + pkg.id + '"][data-product-index="' + j + '"]');
						var $discountedMrpInput = $('.product-discounted-mrp[data-package-id="' + pkg.id + '"][data-product-index="' + j + '"]');
						
						var displayNameValue = $displayNameInput.val();
						var quantityValue = $quantityInput.val();
						var discountedMrpValue = $discountedMrpInput.val();
						
						if (displayNameValue !== undefined) product.display_name = displayNameValue;
						if (quantityValue !== undefined) product.quantity = parseInt(quantityValue) || 0;
						if (discountedMrpValue !== undefined) product.discounted_mrp = parseFloat(discountedMrpValue) || 0;
						
						var displayNameCheck = !displayNameValue || displayNameValue.trim() === '';
						var quantityCheck = !quantityValue || parseInt(quantityValue) < 1;
						var discountedMrpCheck = discountedMrpValue === '' || discountedMrpValue === null || discountedMrpValue === undefined || parseFloat(discountedMrpValue) <= 0 || isNaN(parseFloat(discountedMrpValue));
						
						if (displayNameCheck) {
							$displayNameInput.addClass('is-invalid');
							$displayNameInput.closest('td').append('<div class="invalid-feedback d-block">Please enter display name</div>');
							packageErrors.push('Product ' + (j + 1) + ' Display Name');
							if (!firstErrorElement) firstErrorElement = $displayNameInput;
						}
						
						if (quantityCheck) {
							$quantityInput.addClass('is-invalid');
							$quantityInput.closest('td').append('<div class="invalid-feedback d-block">Please enter valid quantity (min 1)</div>');
							packageErrors.push('Product ' + (j + 1) + ' Quantity');
							if (!firstErrorElement) firstErrorElement = $quantityInput;
						}
						
						if (discountedMrpCheck) {
							$discountedMrpInput.addClass('is-invalid');
							$discountedMrpInput.closest('td').append('<div class="invalid-feedback d-block">Discounted MRP is required and must be greater than 0</div>');
							packageErrors.push('Product ' + (j + 1) + ' Discounted MRP');
							if (!firstErrorElement) firstErrorElement = $discountedMrpInput;
						}
					}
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
		
		// Bind add package buttons (both old and new style for compatibility)
		$(document).on('click', '#add_package_btn, #add_first_package_btn, .add-next-package-btn', function(e) {
			e.preventDefault();
			window.addPackage();

			// Hide initial button and show help text after adding first package
			if ($(this).attr('id') === 'add_first_package_btn') {
				$('#initial_add_package').hide();
				$('#packages_help_text').show();
			}
		});
		
		// Initialize Select2 for existing selects
		function initSelect2Safe(selector) {
			if (typeof $.fn.select2 === 'function') {
				$(selector).select2();
			} else {
				console.error('Select2 not loaded yet');
			}
		}

		if ($('.select').length > 0) {
			initSelect2Safe('.select');
		}

		
		// Load existing packages
		if (packages.length > 0) {
			packages.forEach(function(pkg, index) {
				// Determine category from products if not set
				if (!pkg.category && pkg.products && pkg.products.length > 0) {
					pkg.category = pkg.products[0].product_type || 'textbook';
				}
				window.addPackage(pkg);
			// Calculate initial weight for existing packages
			setTimeout(function() {
				updatePackageWeight(pkg.id || packageCounter);
			}, 100);
			});

			// After loading all existing packages, hide "Add Next Package" button from all except the last one
			setTimeout(function() {
				$('.add-next-package-btn').hide();
				$('.package-card').last().find('.add-next-package-btn').show();
			}, 200);
		} else {
			// Don't initialize first package automatically - show initial button instead
			updatePackageSummary();
		}
	}
	
	// Start checking for jQuery
	initScript();
})();
</script>