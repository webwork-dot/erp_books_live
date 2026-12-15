<style>
.staff-form .staff-section-title { color: var(--vendor-primary, #6f42c1); font-size: 0.88rem; font-weight: 650; margin: 0; }
.staff-form .form-label { font-size: 0.75rem; font-weight: 600; margin-bottom: 0.15rem; }
.staff-form .card { border: 1px solid #e6ebf2; border-radius: 10px; }
.staff-form .card-body { padding: 0.8rem 0.95rem !important; }
.staff-form .select2-container { width: 100% !important; }
.staff-form .sf-head {
	display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
	margin-bottom: 0.55rem; padding-bottom: 0.45rem; border-bottom: 1px solid #eef2f7;
}
.staff-form .sf-field { margin-bottom: 0.5rem; }
.staff-form .sf-field:last-child { margin-bottom: 0; }
.staff-form .staff-page-head {
	display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;
	margin-bottom: 0.65rem;
}
.staff-form .staff-page-head-left { display: flex; align-items: center; gap: 0.5rem; min-width: 0; }
.staff-form .staff-page-actions { display: flex; align-items: center; gap: 0.5rem; }
.staff-form .staff-cols { align-items: stretch; }
.staff-form .staff-cols > [class*="col-"] { display: flex; }
.staff-form .staff-cols .card { width: 100%; }
.staff-form .module-grid {
	display: grid;
	grid-template-columns: repeat(2, minmax(0, 1fr));
	gap: 0.4rem 0.65rem;
}
@media (min-width: 768px) {
	.staff-form .module-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}
.staff-form .module-item {
	display: flex;
	align-items: center;
	gap: 0.45rem;
	padding: 0.4rem 0.55rem;
	border: 1px solid #e6ebf2;
	border-radius: 8px;
	background: #fafbfd;
	margin: 0;
	min-height: 36px;
	cursor: pointer;
	transition: border-color 0.15s ease, background 0.15s ease;
}
.staff-form .module-item:hover {
	border-color: color-mix(in srgb, var(--vendor-primary, #6f42c1) 35%, #e6ebf2);
	background: #fff;
}
.staff-form .module-item .form-check-input {
	margin: 0;
	flex: 0 0 auto;
}
.staff-form .module-item .form-check-label {
	font-size: 0.78rem;
	font-weight: 550;
	margin: 0;
	line-height: 1.2;
	cursor: pointer;
}
.staff-form .module-actions {
	display: flex;
	gap: 0.35rem;
	flex-wrap: wrap;
}
.staff-form .module-actions .btn {
	font-size: 0.72rem;
	padding: 0.15rem 0.45rem;
}
.staff-form .hint-text {
	font-size: 0.72rem;
	color: #6b7280;
	margin: 0 0 0.55rem;
}
</style>

<?php
	$selected_modules = isset($selected_modules) ? (array) $selected_modules : array();
	$selected_warehouses = isset($selected_warehouses) ? array_map('intval', (array) $selected_warehouses) : array();
	echo form_open(base_url('staff/edit/' . (int) $staff['id']), array('id' => 'staffForm', 'class' => 'staff-form', 'autocomplete' => 'off'));
?>

<div class="staff-page-head">
	<div class="staff-page-head-left">
		<a href="<?php echo base_url('staff'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6 class="mb-0">Edit Staff</h6>
			<small class="text-muted"><?php echo htmlspecialchars($staff['name']); ?> · <?php echo htmlspecialchars($staff['username']); ?></small>
		</div>
	</div>
	<div class="staff-page-actions">
		<a href="<?php echo base_url('staff'); ?>" class="btn btn-outline-secondary btn-sm">
			<i class="isax isax-close-circle me-1"></i>Cancel
		</a>
		<button type="submit" class="btn btn-primary btn-sm">
			<i class="isax isax-tick-circle me-1"></i>Save Changes
		</button>
	</div>
</div>

<div class="row g-2 staff-cols">
	<div class="col-lg-5">
		<div class="card h-100">
			<div class="card-body">
				<div class="sf-head">
					<div class="staff-section-title"><i class="isax isax-profile-circle me-1"></i>Account Details</div>
				</div>

				<div class="sf-field">
					<label class="form-label">Name <span class="text-danger">*</span></label>
					<input type="text" name="name" class="form-control form-control-sm" value="<?php echo set_value('name', $staff['name']); ?>" required maxlength="150" placeholder="Full name">
					<?php echo form_error('name', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>

				<div class="sf-field">
					<label class="form-label">Username <span class="text-danger">*</span></label>
					<input type="text" name="username" class="form-control form-control-sm" value="<?php echo set_value('username', $staff['username']); ?>" required maxlength="100" placeholder="Login username">
					<?php echo form_error('username', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>

				<div class="sf-field">
					<label class="form-label">Email</label>
					<input type="email" name="email" class="form-control form-control-sm" value="<?php echo set_value('email', $staff['email']); ?>" maxlength="255" placeholder="Optional email">
					<?php echo form_error('email', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>

				<div class="sf-field">
					<label class="form-label">Password</label>
					<input type="text" name="password" class="form-control form-control-sm" value="" minlength="6" placeholder="Leave blank to keep current">
					<?php echo form_error('password', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>

				<div class="sf-field">
					<label class="form-label">Status <span class="text-danger">*</span></label>
					<select name="status" id="staff_status" class="form-select form-select-sm no-select2" required data-placeholder="Select Status">
						<option value="1" <?php echo set_select('status', '1', (int)$staff['status'] === 1); ?>>Active</option>
						<option value="0" <?php echo set_select('status', '0', (int)$staff['status'] !== 1); ?>>Inactive</option>
					</select>
				</div>

				<?php
					$app_only_checked = (string)$this->input->post('app_only') !== ''
						? (bool)$this->input->post('app_only')
						: (!empty($staff['app_only']) && (int)$staff['app_only'] === 1);
					$app_counter_type = (string)$this->input->post('app_counter_type');
					if ($app_counter_type === '' && !empty($staff['app_counter_type'])) {
						$app_counter_type = (string)$staff['app_counter_type'];
					}
					$app_warehouse_id = (int)$this->input->post('app_warehouse_id');
					if ($app_warehouse_id <= 0 && !empty($selected_warehouses[0])) {
						$app_warehouse_id = (int)$selected_warehouses[0];
					}
					$app_school_id = (int)$this->input->post('app_school_id');
					if ($app_school_id <= 0 && !empty($staff['app_school_id'])) {
						$app_school_id = (int)$staff['app_school_id'];
					}
					$schools = isset($schools) ? $schools : array();
					$this->load->view('vendor/staff/_app_location', compact('app_only_checked', 'app_counter_type', 'app_warehouse_id', 'app_school_id', 'warehouses', 'schools'));
				?>
			</div>
		</div>
	</div>

	<div class="col-lg-7">
		<div class="card h-100">
			<div class="card-body">
				<div class="sf-head">
					<div class="staff-section-title"><i class="isax isax-security-safe me-1"></i>Module Access</div>
					<div class="module-actions">
						<button type="button" class="btn btn-outline-secondary btn-sm" id="staffModulesSelectAll">Select all</button>
						<button type="button" class="btn btn-outline-secondary btn-sm" id="staffModulesClear">Clear</button>
					</div>
				</div>
				<p class="hint-text">Sidebar and pages are limited to the modules you enable here.</p>

				<div class="module-grid">
					<?php foreach ($module_definitions as $key => $label): ?>
						<label class="module-item" for="mod_<?php echo htmlspecialchars($key); ?>">
							<input class="form-check-input staff-module-check" type="checkbox" name="modules[]" value="<?php echo htmlspecialchars($key); ?>" id="mod_<?php echo htmlspecialchars($key); ?>"
								<?php echo in_array($key, $selected_modules, true) ? 'checked' : ''; ?>>
							<span class="form-check-label"><?php echo htmlspecialchars($label); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<?php if (!empty($stock_enabled)): ?>
<div class="card mt-2" id="staffWarehouseCard">
	<div class="card-body">
		<div class="sf-head">
			<div class="staff-section-title"><i class="isax isax-courthouse me-1"></i>Warehouse Assignment</div>
		</div>
		<p class="hint-text">Limits Stock Management, Stock Transfer, and POS to these warehouses / stalls only. Hidden when App only is on.</p>

		<div class="sf-field mb-0">
			<label class="form-label">Warehouses</label>
			<select name="warehouse_ids[]" id="staff_warehouse_ids" class="form-select form-select-sm no-select2" multiple="multiple" data-placeholder="Select warehouses">
				<?php foreach ($warehouses as $wh): ?>
					<?php $wid = (int) $wh['id']; ?>
					<option value="<?php echo $wid; ?>" <?php echo in_array($wid, $selected_warehouses, true) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($wh['warehouse_name']); ?>
					</option>
				<?php endforeach; ?>
			</select>
			<?php if (empty($warehouses)): ?>
				<div class="text-muted fs-12 mt-1">No warehouses found. Add them under Purchase In → Warehouse.</div>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php endif; ?>

<?php echo form_close(); ?>

<script>
(function ($) {
	$(function () {
		$('#staffModulesSelectAll').on('click', function () {
			$('.staff-module-check').prop('checked', true);
		});
		$('#staffModulesClear').on('click', function () {
			$('.staff-module-check').prop('checked', false);
		});

		if (!$.fn.select2) return;

		var $status = $('#staff_status');
		if ($status.length && !$status.data('select2')) {
			$status.select2({
				theme: 'bootstrap-5',
				width: '100%',
				minimumResultsForSearch: Infinity,
				allowClear: false
			});
		}

		var $wh = $('#staff_warehouse_ids');
		if ($wh.length && !$wh.data('select2')) {
			$wh.select2({
				theme: 'bootstrap-5',
				width: '100%',
				placeholder: $wh.data('placeholder') || 'Select warehouses',
				allowClear: true,
				closeOnSelect: false
			});
		}
	});
})(jQuery);
</script>
