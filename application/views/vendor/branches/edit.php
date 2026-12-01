<style>
.branch-form .branch-section-title { color: var(--vendor-primary, #6f42c1); font-size: 0.88rem; font-weight: 650; margin: 0; }
.branch-form .form-label { font-size: 0.75rem; font-weight: 600; margin-bottom: 0.15rem; }
.branch-form .card { border: 1px solid #e6ebf2; border-radius: 10px; }
.branch-form .card-body { padding: 0.8rem 0.95rem !important; }
.branch-form textarea.form-control { min-height: 48px; }
.branch-form .select2-container { width: 100% !important; }
.branch-form .br-head {
	display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
	margin-bottom: 0.55rem; padding-bottom: 0.45rem; border-bottom: 1px solid #eef2f7;
}
.branch-form .br-field { margin-bottom: 0.5rem; }
.branch-form .br-field:last-child { margin-bottom: 0; }
.branch-form .branch-cols { align-items: stretch; }
.branch-form .branch-cols > [class*="col-"] { display: flex; }
.branch-form .branch-cols .card { width: 100%; }
.branch-form .branch-page-head {
	display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;
	margin-bottom: 0.65rem;
}
.branch-form .branch-page-head-left { display: flex; align-items: center; gap: 0.5rem; min-width: 0; }
.branch-form .branch-page-actions { display: flex; align-items: center; gap: 0.5rem; }
</style>

<?php echo form_open(base_url('branches/edit/' . $branch['id']), array('id' => 'branchForm', 'class' => 'branch-form', 'autocomplete' => 'off')); ?>

<div class="branch-page-head">
	<div class="branch-page-head-left">
		<a href="<?php echo base_url('branches'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6 class="mb-0">Edit Branch</h6>
			<small class="text-muted"><?php echo htmlspecialchars($branch['branch_name']); ?></small>
		</div>
	</div>
	<div class="branch-page-actions">
		<a href="<?php echo base_url('branches'); ?>" class="btn btn-outline-secondary btn-sm">
			<i class="isax isax-close-circle me-1"></i>Cancel
		</a>
		<button type="submit" class="btn btn-primary btn-sm">
			<i class="isax isax-tick-circle me-1"></i>Update Branch
		</button>
	</div>
</div>

<div class="row g-2 branch-cols">
	<div class="col-lg-6">
		<div class="card h-100">
			<div class="card-body">
				<div class="br-head">
					<div class="branch-section-title"><i class="isax isax-building-3 me-1"></i>Branch Information</div>
				</div>

				<div class="br-field">
					<label class="form-label">Select School <span class="text-danger">*</span></label>
					<select name="school_id" id="school_id" class="form-select form-select-sm no-select2" required data-placeholder="Select School">
						<option value=""></option>
						<?php if (!empty($schools)): ?>
							<?php foreach ($schools as $school): ?>
								<option value="<?php echo $school['id']; ?>" <?php echo set_select('school_id', $school['id'], $branch['school_id'] == $school['id']); ?>>
									<?php echo htmlspecialchars($school['school_name']); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
					<?php echo form_error('school_id', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>

				<div class="br-field">
					<label class="form-label">Branch Name <span class="text-danger">*</span></label>
					<input type="text" name="branch_name" class="form-control form-control-sm" value="<?php echo set_value('branch_name', $branch['branch_name']); ?>" placeholder="Enter branch name" required>
					<?php echo form_error('branch_name', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>

				<div class="br-field mb-0">
					<label class="form-label">Status <span class="text-danger">*</span></label>
					<select name="status" class="form-select form-select-sm" required>
						<option value="active" <?php echo set_select('status', 'active', $branch['status'] == 'active'); ?>>Active</option>
						<option value="inactive" <?php echo set_select('status', 'inactive', $branch['status'] == 'inactive'); ?>>Inactive</option>
					</select>
					<?php echo form_error('status', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>
			</div>
		</div>
	</div>

	<div class="col-lg-6">
		<div class="card h-100">
			<div class="card-body">
				<div class="br-head">
					<div class="branch-section-title"><i class="isax isax-location me-1"></i>Location</div>
				</div>

				<div class="br-field">
					<label class="form-label">Address <span class="text-danger">*</span></label>
					<textarea name="address" class="form-control form-control-sm" rows="2" placeholder="Street address" required><?php echo set_value('address', $branch['address']); ?></textarea>
					<?php echo form_error('address', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>

				<div class="row g-2 br-field">
					<div class="col-md-6">
						<label class="form-label">State <span class="text-danger">*</span></label>
						<select name="state_id" id="state_id" class="form-select form-select-sm no-select2" required data-placeholder="Select State">
							<option value=""></option>
							<?php if (!empty($states)): ?>
								<?php foreach ($states as $state): ?>
									<option value="<?php echo $state['id']; ?>" <?php echo set_select('state_id', $state['id'], $branch['state_id'] == $state['id']); ?>>
										<?php echo htmlspecialchars($state['name']); ?>
									</option>
								<?php endforeach; ?>
							<?php endif; ?>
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

				<div class="br-field mb-0">
					<label class="form-label">Pincode <span class="text-danger">*</span></label>
					<input type="text" name="pincode" class="form-control form-control-sm" value="<?php echo set_value('pincode', $branch['pincode']); ?>" maxlength="10" placeholder="6-digit pincode" required>
					<?php echo form_error('pincode', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>
			</div>
		</div>
	</div>
</div>

<?php echo form_close(); ?>

<script>
(function ($) {
	function initBranchSelect($el, opts) {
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
			initBranchSelect($city, { placeholder: 'Select City' });
			return;
		}

		$city.prop('disabled', true).html('<option value="">Loading...</option>');
		initBranchSelect($city, { placeholder: 'Loading...' });

		$.ajax({
			url: '<?php echo base_url('branches/get_cities?state_id='); ?>' + encodeURIComponent(stateId),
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
			initBranchSelect($city, { placeholder: 'Select City' });
		}).fail(function () {
			$city.html('<option value=""></option>').prop('disabled', false);
			initBranchSelect($city, { placeholder: 'Error loading cities' });
		});
	}

	$(function () {
		initBranchSelect($('#school_id'), { placeholder: 'Select School' });
		initBranchSelect($('#state_id'), { placeholder: 'Select State' });
		initBranchSelect($('#city_id'), { placeholder: 'Select City' });

		$('#state_id').on('change', function () {
			loadCities($(this).val());
		});

		var stateId = '<?php echo set_value('state_id', $branch['state_id']); ?>';
		var cityId = '<?php echo set_value('city_id', $branch['city_id']); ?>';
		if (stateId) {
			loadCities(stateId, cityId);
		}
	});
})(jQuery);
</script>