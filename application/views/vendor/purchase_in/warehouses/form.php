<?php
	$item = (isset($item) && is_array($item)) ? $item : array();
	$is_edit = !empty($item['id']);
	$action = $is_edit ? base_url('warehouses/edit/' . (int)$item['id']) : base_url('warehouses/add');
	$v = function($key, $default = '') use ($item, $is_edit) {
		if ($is_edit && isset($item[$key]) && $item[$key] !== null && $item[$key] !== '') {
			return set_value($key, $item[$key]);
		}
		return set_value($key, $default);
	};
	$selected_companies = $this->input->post('company_ids');
	if (!is_array($selected_companies)) {
		$selected_companies = ($is_edit && !empty($item['company_ids'])) ? $item['company_ids'] : array();
	}
	$selected_companies = array_map('intval', $selected_companies);

	$selected_staff = $this->input->post('staff_ids');
	if (!is_array($selected_staff)) {
		$selected_staff = ($is_edit && !empty($item['staff_ids'])) ? $item['staff_ids'] : array();
	}
	$selected_staff = array_map('intval', $selected_staff);

	$status_val = $is_edit ? (string)(int)(isset($item['status']) ? $item['status'] : 1) : '1';
	if ($this->input->post('status') !== NULL) {
		$status_val = (string)$this->input->post('status');
	}

	$is_stall_checked = FALSE;
	if ($this->input->post('is_stall') !== NULL) {
		$is_stall_checked = (bool) $this->input->post('is_stall');
	} elseif ($is_edit && !empty($item['is_stall'])) {
		$is_stall_checked = TRUE;
	}

	$schools = isset($schools) && is_array($schools) ? $schools : array();
	$staff_list = isset($staff_list) && is_array($staff_list) ? $staff_list : array();
?>
<style>
.pi-form .pi-section-title { color: var(--vendor-primary, #6f42c1); font-size: 0.95rem; font-weight: 650; margin-bottom: 0.85rem; }
.pi-form .form-label { font-size: 0.8rem; font-weight: 600; margin-bottom: 0.25rem; }
.pi-form .card { border: 1px solid #e6ebf2; border-radius: 10px; }
.pi-form textarea.form-control { min-height: 70px; }
.pi-form .stall-toggle-card {
	border: 1px dashed #d7deea;
	border-radius: 10px;
	background: #fafbfd;
	padding: 0.7rem 0.85rem;
	margin-bottom: 0.85rem;
}
</style>

<?php echo form_open($action, array('class' => 'pi-form', 'id' => 'warehouseForm', 'autocomplete' => 'off')); ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
	<div class="d-flex align-items-center gap-2">
		<a href="<?php echo base_url('warehouses'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6 class="mb-0"><?php echo $is_edit ? 'Edit Warehouse / Stall' : 'Add Warehouse / Stall'; ?></h6>
			<small class="text-muted">Same stock warehouse behaviour either way</small>
		</div>
	</div>
	<div class="d-flex align-items-center gap-2">
		<a href="<?php echo base_url('warehouses'); ?>" class="btn btn-outline-secondary btn-sm"><i class="isax isax-arrow-left me-1"></i>Back</a>
		<button type="submit" class="btn btn-primary btn-sm"><i class="isax isax-save-2 me-1"></i>Save</button>
	</div>
</div>

<div class="stall-toggle-card">
	<div class="form-check form-switch mb-0">
		<input type="hidden" name="is_stall" value="0">
		<input class="form-check-input" type="checkbox" name="is_stall" id="is_stall" value="1" <?php echo $is_stall_checked ? 'checked' : ''; ?>>
		<label class="form-check-label" for="is_stall">
			<strong>This is a Stall</strong>
			<span class="text-muted d-block fs-12">Uses school + staff instead of companies/address. Still works as a normal warehouse for stock &amp; purchases.</span>
		</label>
	</div>
</div>

<div class="row g-3">
	<div class="col-lg-6">
		<div class="card h-100">
			<div class="card-body">
				<div class="pi-section-title"><i class="isax isax-house me-1"></i><span id="infoTitle">Warehouse Information</span></div>
				<?php $companies = isset($companies) && is_array($companies) ? $companies : array(); ?>
				<div class="mb-2" id="companySelectWrap" <?php echo empty($companies) ? 'style="display:none;"' : ''; ?>>
					<label class="form-label">Select Companies <?php echo !empty($companies) ? '<span class="text-danger">*</span>' : ''; ?></label>
					<select name="company_ids[]" id="company_ids" class="form-select form-select-sm" multiple <?php echo (!$is_stall_checked && !empty($companies)) ? 'required' : ''; ?>>
						<?php foreach ($companies as $company): ?>
							<option value="<?php echo (int)$company['id']; ?>" <?php echo in_array((int)$company['id'], $selected_companies, TRUE) ? 'selected' : ''; ?>>
								<?php echo htmlspecialchars((string)$company['company_name']); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<small class="text-muted"><?php echo !empty($companies) ? 'Select one or more companies' : 'No companies configured — optional for stock warehouses'; ?></small>
					<?php echo form_error('company_ids[]', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>
				<div class="mb-2">
					<label class="form-label"><span id="nameLabel">Warehouse Name</span> <span class="text-danger">*</span></label>
					<input type="text" name="warehouse_name" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$v('warehouse_name')); ?>" required>
					<?php echo form_error('warehouse_name', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>

				<div id="warehouseAddressFields">
					<div class="mb-2">
						<label class="form-label">Address 1</label>
						<textarea name="address_1" class="form-control form-control-sm" rows="2"><?php echo htmlspecialchars((string)$v('address_1')); ?></textarea>
					</div>
					<div class="mb-2">
						<label class="form-label">Address 2</label>
						<textarea name="address_2" class="form-control form-control-sm" rows="2"><?php echo htmlspecialchars((string)$v('address_2')); ?></textarea>
					</div>
					<div class="mb-0">
						<label class="form-label">Address 3</label>
						<textarea name="address_3" class="form-control form-control-sm" rows="2"><?php echo htmlspecialchars((string)$v('address_3')); ?></textarea>
					</div>
				</div>

				<div id="stallFields" style="display:none;">
					<?php
						$selected_schools = isset($selected_schools) && is_array($selected_schools) ? array_map('intval', $selected_schools) : array();
						if (empty($selected_schools) && !empty($v('school_id'))) {
							$selected_schools = array((int)$v('school_id'));
						}
					?>
					<div class="mb-2">
						<label class="form-label">Schools <span class="text-muted">(optional)</span></label>
						<select name="school_ids[]" id="school_ids" class="form-select form-select-sm" multiple>
							<?php foreach ($schools as $school): ?>
								<option value="<?php echo (int)$school['id']; ?>" <?php echo in_array((int)$school['id'], $selected_schools, TRUE) ? 'selected' : ''; ?>>
									<?php echo htmlspecialchars((string)$school['school_name']); ?>
								</option>
							<?php endforeach; ?>
						</select>
						<small class="text-muted">Select one or more schools for this stall</small>
					</div>
					<div class="mb-0">
						<label class="form-label">Assign Staff <span class="text-danger">*</span></label>
						<select name="staff_ids[]" id="staff_ids" class="form-select form-select-sm" multiple>
							<?php foreach ($staff_list as $staff): ?>
								<option value="<?php echo (int)$staff['id']; ?>" <?php echo in_array((int)$staff['id'], $selected_staff, TRUE) ? 'selected' : ''; ?>>
									<?php echo htmlspecialchars((string)$staff['name'] . ' (' . $staff['username'] . ')'); ?>
								</option>
							<?php endforeach; ?>
						</select>
						<small class="text-muted">One stall can have multiple staff</small>
						<?php echo form_error('staff_ids[]', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						<?php if (empty($staff_list)): ?>
							<div class="text-muted fs-12 mt-1">No active staff found. Create staff under Settings â†’ Staff first.</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="col-lg-6">
		<div class="card h-100">
			<div class="card-body">
				<div class="pi-section-title"><i class="isax isax-location me-1"></i><span id="rightTitle">Location Information</span></div>

				<div id="warehouseLocationFields">
					<div class="row g-2 mb-2">
						<div class="col-md-6">
							<label class="form-label">State</label>
							<select name="state_id" id="state_id" class="form-select form-select-sm" onchange="loadPurchaseCities(this.value)">
								<option value="">Select State</option>
								<?php foreach ($states as $state): ?>
									<option value="<?php echo (int)$state['id']; ?>" <?php echo ((string)$v('state_id') === (string)$state['id']) ? 'selected' : ''; ?>>
										<?php echo htmlspecialchars((string)$state['name']); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-6">
							<label class="form-label">City</label>
							<select name="city_id" id="city_id" class="form-select form-select-sm">
								<option value="">Select City</option>
								<?php foreach ($cities as $city): ?>
									<option value="<?php echo (int)$city['id']; ?>" <?php echo ((string)$v('city_id') === (string)$city['id']) ? 'selected' : ''; ?>>
										<?php echo htmlspecialchars((string)$city['name']); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="mb-2">
						<label class="form-label">Pincode</label>
						<input type="text" name="pincode" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$v('pincode')); ?>" maxlength="10">
					</div>
				</div>

				<div id="stallLocationNote" class="alert alert-light border mb-2 py-2 px-3" style="display:none;">
					<small class="text-muted mb-0">Address fields are hidden for stalls. If a school is selected, the stall address is copied from that school.</small>
					<div id="stallSchoolAddressPreview" class="mt-2 small" style="display:none;"></div>
				</div>

				<div class="form-check mt-2">
					<input type="hidden" name="status" value="0">
					<input class="form-check-input" type="checkbox" name="status" id="warehouse_status" value="1" <?php echo ($status_val === '1') ? 'checked' : ''; ?>>
					<label class="form-check-label" for="warehouse_status">Active</label>
				</div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close(); ?>

<?php $this->load->view('vendor/purchase_in/_location_script'); ?>
<script>
$(document).ready(function() {
	function toggleStallMode() {
		var isStall = $('#is_stall').is(':checked');
		$('#warehouseAddressFields, #warehouseLocationFields, #companySelectWrap').toggle(!isStall);
		$('#stallFields, #stallLocationNote').toggle(isStall);
		$('#infoTitle').text(isStall ? 'Stall Information' : 'Warehouse Information');
		$('#nameLabel').text(isStall ? 'Stall Name' : 'Warehouse Name');
		$('#rightTitle').text(isStall ? 'Stall Settings' : 'Location Information');
		var hasCompanies = $('#company_ids option').length > 0;
		$('#company_ids').prop('required', !isStall && hasCompanies);
		if (!hasCompanies) {
			$('#companySelectWrap').hide();
		}
		$('#staff_ids').prop('required', isStall);
		if (isStall && $('#company_ids').data('select2')) {
			$('#company_ids').val(null).trigger('change');
		}
	}

	if ($.fn.select2) {
		$('#company_ids').select2({
			theme: 'bootstrap-5',
			width: '100%',
			placeholder: 'Choose Companies...',
			allowClear: true
		});
		$('#school_id').select2({
			theme: 'bootstrap-5',
			width: '100%',
			placeholder: 'Select School (optional)',
			allowClear: true
		});
		$('#staff_ids').select2({
			theme: 'bootstrap-5',
			width: '100%',
			placeholder: 'Select staff...',
			allowClear: true,
			closeOnSelect: false
		});
		$('#school_ids').select2({
			width: '100%',
			placeholder: 'Select schools...',
			allowClear: true,
			closeOnSelect: false
		});
	}

	var schoolAddressMap = <?php
		$map = array();
		foreach ($schools as $school) {
			$parts = array();
			if (!empty($school['address'])) $parts[] = $school['address'];
			if (!empty($school['city_name'])) $parts[] = $school['city_name'];
			if (!empty($school['state_name'])) $parts[] = $school['state_name'];
			if (!empty($school['pincode'])) $parts[] = $school['pincode'];
			$map[(string)(int)$school['id']] = implode(', ', $parts);
		}
		echo json_encode($map);
	?>;

	function updateSchoolAddressPreview() {
		var schoolIds = $('#school_ids').val() || [];
		if (!Array.isArray(schoolIds)) schoolIds = schoolIds ? [schoolIds] : [];
		var $preview = $('#stallSchoolAddressPreview');
		var addrs = [];
		for (var i = 0; i < schoolIds.length; i++) {
			var sid = String(schoolIds[i] || '');
			if (sid && schoolAddressMap[sid]) addrs.push(schoolAddressMap[sid]);
		}
		if (addrs.length) {
			$preview.html('<strong>School address:</strong> ' + $('<div>').text(addrs.join(' | ')).html()).show();
		} else {
			$preview.hide().empty();
		}
	}

	$('#school_ids').on('change', updateSchoolAddressPreview);

	$('#is_stall').on('change', toggleStallMode);
	$('#school_id').on('change', updateSchoolAddressPreview);
	toggleStallMode();
	updateSchoolAddressPreview();
});
</script>
