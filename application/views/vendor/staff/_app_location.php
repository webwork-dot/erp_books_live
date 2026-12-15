<?php
$app_only_on = !empty($app_only_checked);
$counter_type = isset($app_counter_type) ? (string) $app_counter_type : '';
$app_wh = isset($app_warehouse_id) ? (int) $app_warehouse_id : 0;
$app_school = isset($app_school_id) ? (int) $app_school_id : 0;
$warehouses = isset($warehouses) ? (array) $warehouses : array();
$schools = isset($schools) ? (array) $schools : array();
$store_wh = array();
$stall_wh = array();
foreach ($warehouses as $wh) {
	$is_stall = !empty($wh['is_stall']) && (int) $wh['is_stall'] === 1;
	if ($is_stall) {
		$stall_wh[] = $wh;
	} else {
		$store_wh[] = $wh;
	}
}
?>
<div class="sf-field mb-0">
	<label class="module-item" for="staff_app_only" style="margin-top:0.35rem;">
		<input class="form-check-input" type="checkbox" name="app_only" value="1" id="staff_app_only"
			<?php echo $app_only_on ? 'checked' : ''; ?>>
		<span class="form-check-label">
			<strong>App only</strong>
			<small class="d-block text-muted" style="font-weight:500;">POS app login only — blocked on web ERP</small>
		</span>
	</label>
</div>

<div id="staffAppLocationBox" class="mt-2 p-2 border rounded" style="<?php echo $app_only_on ? '' : 'display:none;'; ?>background:#f8fafc;">
	<div class="staff-section-title mb-2" style="font-size:0.8rem;"><i class="isax isax-shop me-1"></i>App counter stock source</div>
	<p class="hint-text">Stock for this staff will always come from the warehouse you pick here.</p>

	<div class="sf-field">
		<label class="form-label">Counter type <span class="text-danger">*</span></label>
		<select name="app_counter_type" id="app_counter_type" class="form-select form-select-sm no-select2">
			<option value="">Select type</option>
			<option value="store" <?php echo $counter_type === 'store' ? 'selected' : ''; ?>>Store (main stock)</option>
			<option value="stall" <?php echo $counter_type === 'stall' ? 'selected' : ''; ?>>Stall</option>
			<option value="school" <?php echo $counter_type === 'school' ? 'selected' : ''; ?>>School</option>
		</select>
	</div>

	<div class="sf-field" id="appStoreStallWrap" style="<?php echo in_array($counter_type, array('store', 'stall'), true) ? '' : 'display:none;'; ?>">
		<label class="form-label" id="appWhLabel">Warehouse <span class="text-danger">*</span></label>
		<select name="app_warehouse_id" id="app_warehouse_id" class="form-select form-select-sm no-select2">
			<option value="">Select warehouse</option>
			<?php foreach ($store_wh as $wh): ?>
				<option value="<?php echo (int) $wh['id']; ?>" data-kind="store" <?php echo ($app_wh === (int) $wh['id'] && $counter_type === 'store') ? 'selected' : ''; ?>>
					<?php echo htmlspecialchars($wh['warehouse_name']); ?>
				</option>
			<?php endforeach; ?>
			<?php foreach ($stall_wh as $wh): ?>
				<option value="<?php echo (int) $wh['id']; ?>" data-kind="stall" <?php echo ($app_wh === (int) $wh['id'] && $counter_type === 'stall') ? 'selected' : ''; ?>>
					<?php echo htmlspecialchars($wh['warehouse_name']); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</div>

	<div class="sf-field mb-0" id="appSchoolWrap" style="<?php echo $counter_type === 'school' ? '' : 'display:none;'; ?>">
		<label class="form-label">School <span class="text-danger">*</span></label>
		<select name="app_school_id" id="app_school_id" class="form-select form-select-sm no-select2">
			<option value="">Select school</option>
			<?php foreach ($schools as $sc): ?>
				<option value="<?php echo (int) $sc['id']; ?>" <?php echo $app_school === (int) $sc['id'] ? 'selected' : ''; ?>>
					<?php echo htmlspecialchars($sc['school_name']); ?>
				</option>
			<?php endforeach; ?>
		</select>
		<?php if (empty($schools)): ?>
			<div class="text-muted fs-12 mt-1">No schools found.</div>
		<?php endif; ?>
	</div>
</div>

<script>
(function () {
	function syncAppLocation() {
		var on = document.getElementById('staff_app_only');
		var box = document.getElementById('staffAppLocationBox');
		var type = document.getElementById('app_counter_type');
		var whWrap = document.getElementById('appStoreStallWrap');
		var schWrap = document.getElementById('appSchoolWrap');
		var wh = document.getElementById('app_warehouse_id');
		var whLabel = document.getElementById('appWhLabel');
		var multiWh = document.getElementById('staffWarehouseCard');
		if (!on || !box || !type) return;
		var enabled = !!on.checked;
		box.style.display = enabled ? '' : 'none';
		if (multiWh) multiWh.style.display = enabled ? 'none' : '';
		var t = type.value;
		if (whWrap) whWrap.style.display = (enabled && (t === 'store' || t === 'stall')) ? '' : 'none';
		if (schWrap) schWrap.style.display = (enabled && t === 'school') ? '' : 'none';
		if (whLabel) whLabel.textContent = (t === 'stall' ? 'Stall' : 'Main stock warehouse') + ' *';
		if (wh) {
			Array.prototype.forEach.call(wh.options, function (opt) {
				if (!opt.value) return;
				var kind = opt.getAttribute('data-kind');
				opt.hidden = (t === 'store' && kind !== 'store') || (t === 'stall' && kind !== 'stall');
				if (opt.hidden && opt.selected) opt.selected = false;
			});
		}
	}
	document.addEventListener('DOMContentLoaded', function () {
		var on = document.getElementById('staff_app_only');
		var type = document.getElementById('app_counter_type');
		if (on) on.addEventListener('change', syncAppLocation);
		if (type) type.addEventListener('change', syncAppLocation);
		syncAppLocation();
	});
})();
</script>
