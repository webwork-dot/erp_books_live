<?php
	$item = (isset($item) && is_array($item)) ? $item : array();
	$is_edit = !empty($item['id']);
	$action = $is_edit ? base_url('purchase-in/companies/edit/' . (int)$item['id']) : base_url('purchase-in/companies/add');
	$v = function($key, $default = '') use ($item, $is_edit) {
		if ($is_edit && array_key_exists($key, $item) && $item[$key] !== null && $item[$key] !== '') {
			return set_value($key, $item[$key]);
		}
		return set_value($key, $default);
	};
	$status_val = $is_edit ? (string)(int)(isset($item['status']) ? $item['status'] : 1) : '1';
	if ($this->input->post('status') !== NULL) {
		$status_val = (string)$this->input->post('status');
	}
	$states = isset($states) && is_array($states) ? $states : array();
	$cities = isset($cities) && is_array($cities) ? $cities : array();
?>
<style>
.pi-company-form .pi-section-title {
	color: var(--vendor-primary, #6f42c1);
	font-size: 0.88rem;
	font-weight: 650;
	margin: 0;
}
.pi-company-form .form-label {
	font-size: 0.75rem;
	font-weight: 600;
	margin-bottom: 0.15rem;
}
.pi-company-form .card {
	border: 1px solid #e6ebf2;
	border-radius: 10px;
}
.pi-company-form .card-body {
	padding: 0.8rem 0.95rem !important;
}
.pi-company-form textarea.form-control {
	min-height: 52px;
}
.pi-company-form .select2-container {
	width: 100% !important;
}
.pi-company-form .pi-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.5rem;
	margin-bottom: 0.55rem;
	padding-bottom: 0.45rem;
	border-bottom: 1px solid #eef2f7;
}
.pi-company-form .pi-field {
	margin-bottom: 0.5rem;
}
.pi-company-form .pi-field:last-child {
	margin-bottom: 0;
}
.pi-company-form .pi-page-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	flex-wrap: wrap;
	gap: 0.5rem;
	margin-bottom: 0.65rem;
}
.pi-company-form .pi-page-head-left {
	display: flex;
	align-items: center;
	gap: 0.5rem;
	min-width: 0;
}
.pi-company-form .pi-page-actions {
	display: flex;
	align-items: center;
	gap: 0.5rem;
}
.pi-company-form .pi-cols {
	align-items: stretch;
}
.pi-company-form .pi-cols > [class*="col-"] {
	display: flex;
}
.pi-company-form .pi-cols .card {
	width: 100%;
}
.pi-company-form .hint-text {
	font-size: 0.72rem;
	color: #6b7280;
	margin: 0 0 0.55rem;
}
</style>

<?php echo form_open($action, array('id' => 'companyForm', 'class' => 'pi-company-form pi-form', 'autocomplete' => 'off')); ?>

<div class="pi-page-head">
	<div class="pi-page-head-left">
		<a href="<?php echo base_url('purchase-in/companies'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6 class="mb-0"><?php echo $is_edit ? 'Edit Company' : 'Add Company'; ?></h6>
			<small class="text-muted"><?php echo $is_edit ? htmlspecialchars((string)$v('company_name')) : 'Purchase In company profile'; ?></small>
		</div>
	</div>
	<div class="pi-page-actions">
		<a href="<?php echo base_url('purchase-in/companies'); ?>" class="btn btn-outline-secondary btn-sm">
			<i class="isax isax-close-circle me-1"></i>Cancel
		</a>
		<button type="submit" class="btn btn-primary btn-sm">
			<i class="isax isax-tick-circle me-1"></i><?php echo $is_edit ? 'Save Changes' : 'Create Company'; ?>
		</button>
	</div>
</div>

<div class="row g-2 pi-cols">
	<div class="col-lg-6">
		<div class="card h-100">
			<div class="card-body">
				<div class="pi-head">
					<div class="pi-section-title"><i class="isax isax-building me-1"></i>Company Details</div>
				</div>
				<p class="hint-text">Basic company and contact information used on purchase documents.</p>

				<div class="pi-field">
					<label class="form-label">Company Name <span class="text-danger">*</span></label>
					<input type="text" name="company_name" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$v('company_name')); ?>" required maxlength="200" placeholder="Registered company name">
					<?php echo form_error('company_name', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>

				<div class="row g-2">
					<div class="col-md-6">
						<div class="pi-field">
							<label class="form-label">Contact Person</label>
							<input type="text" name="contact_person_name" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$v('contact_person_name')); ?>" maxlength="150" placeholder="Full name">
						</div>
					</div>
					<div class="col-md-6">
						<div class="pi-field">
							<label class="form-label">Contact Number</label>
							<input type="text" name="contact_person_number" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$v('contact_person_number')); ?>" maxlength="30" placeholder="Phone number">
						</div>
					</div>
				</div>

				<div class="pi-field">
					<label class="form-label">Email</label>
					<input type="email" name="email" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$v('email')); ?>" maxlength="150" placeholder="company@email.com">
					<?php echo form_error('email', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>

				<div class="pi-head mt-3">
					<div class="pi-section-title"><i class="isax isax-receipt-2 me-1"></i>Tax &amp; Compliance</div>
				</div>

				<div class="pi-field">
					<label class="form-label">GST Name</label>
					<input type="text" name="gst_name" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$v('gst_name')); ?>" maxlength="200" placeholder="Name as on GST certificate">
				</div>

				<div class="row g-2">
					<div class="col-md-6">
						<div class="pi-field">
							<label class="form-label">GST No.</label>
							<input type="text" name="gst_no" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$v('gst_no')); ?>" maxlength="50" placeholder="GSTIN">
						</div>
					</div>
					<div class="col-md-6">
						<div class="pi-field">
							<label class="form-label">FSSAI No.</label>
							<input type="text" name="fssai_no" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$v('fssai_no')); ?>" maxlength="50" placeholder="Optional">
						</div>
					</div>
				</div>

				<div class="pi-field mb-0">
					<label class="form-label">Status <span class="text-danger">*</span></label>
					<select name="status" id="company_status" class="form-select form-select-sm no-select2" required>
						<option value="1" <?php echo ($status_val === '1') ? 'selected' : ''; ?>>Active</option>
						<option value="0" <?php echo ($status_val === '0') ? 'selected' : ''; ?>>Inactive</option>
					</select>
				</div>
			</div>
		</div>
	</div>

	<div class="col-lg-6">
		<div class="card h-100">
			<div class="card-body">
				<div class="pi-head">
					<div class="pi-section-title"><i class="isax isax-location me-1"></i>Address</div>
				</div>
				<p class="hint-text">Used on purchase orders and receipts.</p>

				<div class="pi-field">
					<label class="form-label">Address Line 1</label>
					<textarea name="address_1" class="form-control form-control-sm" rows="2" placeholder="Street / building"><?php echo htmlspecialchars((string)$v('address_1')); ?></textarea>
				</div>

				<div class="pi-field">
					<label class="form-label">Address Line 2</label>
					<textarea name="address_2" class="form-control form-control-sm" rows="2" placeholder="Area / landmark"><?php echo htmlspecialchars((string)$v('address_2')); ?></textarea>
				</div>

				<div class="pi-field">
					<label class="form-label">Address Line 3</label>
					<textarea name="address_3" class="form-control form-control-sm" rows="2" placeholder="Optional"><?php echo htmlspecialchars((string)$v('address_3')); ?></textarea>
				</div>

				<div class="row g-2">
					<div class="col-md-6">
						<div class="pi-field">
							<label class="form-label">State</label>
							<select name="state_id" id="state_id" class="form-select form-select-sm no-select2" data-placeholder="Select State">
								<option value=""></option>
								<?php foreach ($states as $state): ?>
									<option value="<?php echo (int)$state['id']; ?>" <?php echo ((string)$v('state_id') === (string)$state['id']) ? 'selected' : ''; ?>>
										<?php echo htmlspecialchars((string)$state['name']); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<div class="pi-field">
							<label class="form-label">City</label>
							<select name="city_id" id="city_id" class="form-select form-select-sm no-select2" data-placeholder="Select City">
								<option value=""></option>
								<?php foreach ($cities as $city): ?>
									<option value="<?php echo (int)$city['id']; ?>" <?php echo ((string)$v('city_id') === (string)$city['id']) ? 'selected' : ''; ?>>
										<?php echo htmlspecialchars((string)$city['name']); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>

				<div class="row g-2">
					<div class="col-md-6">
						<div class="pi-field mb-0">
							<label class="form-label">Pincode</label>
							<input type="text" name="pincode" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$v('pincode')); ?>" maxlength="10" placeholder="6-digit pincode">
						</div>
					</div>
					<div class="col-md-6">
						<div class="pi-field mb-0">
							<label class="form-label">State Code</label>
							<input type="text" name="state_code" id="state_code" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$v('state_code')); ?>" maxlength="20" placeholder="Auto from state">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php echo form_close(); ?>

<?php $this->load->view('vendor/purchase_in/_location_script'); ?>
<script>
(function ($) {
	function initSelect2($el, opts) {
		if (!$el.length || !$.fn.select2) return;
		if ($el.data('select2')) {
			$el.select2('destroy');
		}
		$el.select2($.extend({
			theme: 'bootstrap-5',
			width: '100%',
			allowClear: true
		}, opts || {}));
	}

	function refreshCitySelect2() {
		initSelect2($('#city_id'), { placeholder: 'Select City' });
	}

	$(function () {
		initSelect2($('#company_status'), {
			minimumResultsForSearch: Infinity,
			allowClear: false,
			placeholder: 'Select Status'
		});
		initSelect2($('#state_id'), { placeholder: 'Select State' });
		refreshCitySelect2();

		if (typeof window.loadPurchaseCities === 'function') {
			var originalLoadCities = window.loadPurchaseCities;
			window.loadPurchaseCities = function (stateId, selectedCityId) {
				originalLoadCities(stateId, selectedCityId);
				var tries = 0;
				var timer = setInterval(function () {
					tries += 1;
					var $city = $('#city_id');
					var html = $city.html() || '';
					if (html.indexOf('Loading...') === -1 || tries > 40) {
						clearInterval(timer);
						refreshCitySelect2();
					}
				}, 50);
			};
		}

		$('#state_id').on('change', function () {
			var stateId = $(this).val() || '';
			if (typeof window.loadPurchaseCities === 'function') {
				window.loadPurchaseCities(stateId, '');
			}
		});
	});
})(jQuery);
</script>
