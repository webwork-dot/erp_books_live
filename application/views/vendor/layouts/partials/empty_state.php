<?php
/**
 * Table / list empty state (RAPL-style).
 *
 * Vars:
 * - $message (string) required e.g. "No orders found."
 * - $submessage (string) optional
 * - $icon (string) optional iconsax class without prefix, default document
 * - $colspan (int) optional — if set, wraps in <tr><td colspan>
 * - $action_html (string) optional link/button under message
 */
$message = isset($message) ? $message : 'No records found.';
$submessage = isset($submessage) ? $submessage : '';
$icon = isset($icon) ? $icon : 'document-text';
$colspan = isset($colspan) ? (int)$colspan : 0;
$action_html = isset($action_html) ? $action_html : '';
$row_id = isset($row_id) ? $row_id : '';
$hidden = !empty($hidden);

ob_start();
?>
<div class="erp-empty-state">
	<div class="erp-empty-state-icon">
		<i class="isax isax-<?php echo htmlspecialchars($icon); ?>"></i>
	</div>
	<p class="erp-empty-state-title"><?php echo htmlspecialchars($message); ?></p>
	<?php if ($submessage !== ''): ?>
		<p class="erp-empty-state-sub"><?php echo htmlspecialchars($submessage); ?></p>
	<?php endif; ?>
	<?php if ($action_html !== ''): ?>
		<div class="erp-empty-state-action"><?php echo $action_html; ?></div>
	<?php endif; ?>
</div>
<?php
$inner = ob_get_clean();
if ($colspan > 0): ?>
<tr class="erp-empty-state-row"<?php echo $row_id !== '' ? ' id="' . htmlspecialchars($row_id) . '"' : ''; ?><?php echo $hidden ? ' style="display:none;"' : ''; ?>>
	<td colspan="<?php echo $colspan; ?>" class="erp-empty-state-cell">
		<?php echo $inner; ?>
	</td>
</tr>
<?php else:
	echo $inner;
endif;
