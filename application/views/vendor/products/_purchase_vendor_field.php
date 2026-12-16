<?php
$field_name = isset($field_name) ? $field_name : 'purchase_vendor_id';
$field_id = isset($field_id) ? $field_id : $field_name;
$field_label = isset($field_label) ? $field_label : 'Preferred supplier';
$field_hint = isset($field_hint) ? $field_hint : '';
$field_selected = isset($field_selected) ? (int) $field_selected : 0;
$field_wrap = isset($field_wrap) ? $field_wrap : 'tbx-field';
$field_col = isset($field_col) ? $field_col : 'col-md-6';
$vendors = isset($purchase_vendors) && is_array($purchase_vendors) ? $purchase_vendors : array();
?>
<div class="<?php echo htmlspecialchars($field_col); ?>">
	<div class="<?php echo htmlspecialchars($field_wrap); ?>">
		<label class="form-label" for="<?php echo htmlspecialchars($field_id); ?>"><?php echo htmlspecialchars($field_label); ?></label>
		<select name="<?php echo htmlspecialchars($field_name); ?>" id="<?php echo htmlspecialchars($field_id); ?>" class="form-select form-select-sm no-select2" data-placeholder="Select supplier">
			<option value=""></option>
			<?php foreach ($vendors as $vendor): ?>
				<option value="<?php echo (int) $vendor['id']; ?>" <?php echo $field_selected === (int) $vendor['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($vendor['vendor_name']); ?></option>
			<?php endforeach; ?>
		</select>
		<?php if ($field_hint !== ''): ?>
			<div class="text-muted fs-12 mt-1"><?php echo htmlspecialchars($field_hint); ?></div>
		<?php endif; ?>
	</div>
</div>
