<?php
$settings = isset($settings) && is_array($settings) ? $settings : array();
$mode = isset($settings['stock_deduct_mode']) ? (string)$settings['stock_deduct_mode'] : 'automatic';
if ($mode !== 'manual') {
	$mode = 'automatic';
}
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
	<div class="d-flex align-items-center gap-2">
		<a href="<?php echo base_url('dashboard'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6 class="mb-0">Purchase In Settings</h6>
			<small class="text-muted">Website order stock deduction</small>
		</div>
	</div>
</div>

<?php if ($this->session->flashdata('success')): ?>
	<div class="alert alert-success py-2"><?php echo htmlspecialchars((string)$this->session->flashdata('success')); ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
	<div class="alert alert-danger py-2"><?php echo htmlspecialchars((string)$this->session->flashdata('error')); ?></div>
<?php endif; ?>

<div class="card">
	<div class="card-body">
		<form method="post" action="<?php echo base_url('purchase-in/settings'); ?>">
			<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

			<div class="mb-3">
				<label class="form-label fw-semibold">Stock deduction mode</label>
				<div class="form-check mb-2">
					<input class="form-check-input" type="radio" name="stock_deduct_mode" id="mode_automatic" value="automatic" <?php echo $mode === 'automatic' ? 'checked' : ''; ?>>
					<label class="form-check-label" for="mode_automatic">
						<strong>Automatic</strong> — deduct from the location with the <em>highest stock</em> when the customer places the order.
					</label>
				</div>
				<div class="form-check">
					<input class="form-check-input" type="radio" name="stock_deduct_mode" id="mode_manual" value="manual" <?php echo $mode === 'manual' ? 'checked' : ''; ?>>
					<label class="form-check-label" for="mode_manual">
						<strong>Manual</strong> — pick a warehouse when moving the order to processing.
					</label>
				</div>
			</div>

			<div class="alert alert-light border small mb-3">
				Availability on the website always uses <strong>overall stock</strong> (sum across all warehouses / locations).
				Automatic mode currently uses strategy: <code>highest_stock</code>.
			</div>

			<button type="submit" class="btn btn-primary btn-sm">
				<i class="isax isax-tick-circle me-1"></i>Save settings
			</button>
		</form>
	</div>
</div>
