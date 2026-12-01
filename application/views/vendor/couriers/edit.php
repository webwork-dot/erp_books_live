<style>
.courier-form .courier-section-title { color: var(--vendor-primary, #6f42c1); font-size: 0.88rem; font-weight: 650; margin: 0; }
.courier-form .form-label { font-size: 0.75rem; font-weight: 600; margin-bottom: 0.15rem; }
.courier-form .card { border: 1px solid #e6ebf2; border-radius: 10px; }
.courier-form .card-body { padding: 0.8rem 0.95rem !important; }
.courier-form .select2-container { width: 100% !important; }
.courier-form .cr-head {
	display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
	margin-bottom: 0.55rem; padding-bottom: 0.45rem; border-bottom: 1px solid #eef2f7;
}
.courier-form .cr-field { margin-bottom: 0.5rem; }
.courier-form .cr-field:last-child { margin-bottom: 0; }
.courier-form .courier-page-head {
	display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;
	margin-bottom: 0.65rem;
}
.courier-form .courier-page-head-left { display: flex; align-items: center; gap: 0.5rem; min-width: 0; }
.courier-form .courier-page-actions { display: flex; align-items: center; gap: 0.5rem; }
</style>

<?php echo form_open(base_url('couriers/edit/' . $courier['id']), array('id' => 'courierForm', 'class' => 'courier-form', 'autocomplete' => 'off')); ?>

<div class="courier-page-head">
	<div class="courier-page-head-left">
		<a href="<?php echo base_url('couriers'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6 class="mb-0">Edit Courier</h6>
			<small class="text-muted"><?php echo htmlspecialchars($courier['courier_name']); ?></small>
		</div>
	</div>
	<div class="courier-page-actions">
		<a href="<?php echo base_url('couriers'); ?>" class="btn btn-outline-secondary btn-sm">
			<i class="isax isax-close-circle me-1"></i>Cancel
		</a>
		<button type="submit" class="btn btn-primary btn-sm">
			<i class="isax isax-tick-circle me-1"></i>Update Courier
		</button>
	</div>
</div>

<div class="card">
	<div class="card-body">
		<div class="cr-head">
			<div class="courier-section-title"><i class="isax isax-truck me-1"></i>Courier Information</div>
		</div>

		<div class="row g-2">
			<div class="col-md-6">
				<div class="cr-field">
					<label class="form-label">Courier Name <span class="text-danger">*</span></label>
					<input type="text" name="courier_name" class="form-control form-control-sm" value="<?php echo set_value('courier_name', $courier['courier_name']); ?>" required maxlength="150" placeholder="e.g. Blue Dart, DTDC">
					<?php echo form_error('courier_name', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>
			</div>
			<div class="col-md-6">
				<div class="cr-field">
					<label class="form-label">Tracking Link</label>
					<input type="url" name="tracking_link" class="form-control form-control-sm" value="<?php echo set_value('tracking_link', $courier['tracking_link']); ?>" maxlength="255" placeholder="https://tracking.example.com/">
					<?php echo form_error('tracking_link', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>
			</div>
			<div class="col-md-6">
				<div class="cr-field mb-0">
					<label class="form-label">Status <span class="text-danger">*</span></label>
					<select name="status" id="status" class="form-select form-select-sm no-select2" required data-placeholder="Select Status">
						<option value="1" <?php echo set_select('status', '1', $courier['status'] == 1); ?>>Active</option>
						<option value="0" <?php echo set_select('status', '0', $courier['status'] == 0); ?>>Inactive</option>
					</select>
					<?php echo form_error('status', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
				</div>
			</div>
		</div>
	</div>
</div>

<?php echo form_close(); ?>

<script>
(function ($) {
	$(function () {
		if (!$.fn.select2) return;
		var $status = $('#status');
		if ($status.length && !$status.data('select2')) {
			$status.select2({
				theme: 'bootstrap-5',
				width: '100%',
				minimumResultsForSearch: Infinity,
				allowClear: false
			});
		}
	});
})(jQuery);
</script>