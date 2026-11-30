<?php
/**
 * Shared page topbar (POS-style).
 *
 * Expected vars:
 * - $title (string, required)
 * - $subtitle (string, optional) — breadcrumb-style: "Home · Orders · New"
 * - $back_url (string, optional) — omit to hide back button
 * - $actions_html (string, optional) — raw HTML for right-side actions
 */
$title = isset($title) ? $title : '';
$subtitle = isset($subtitle) ? $subtitle : '';
$back_url = isset($back_url) ? $back_url : '';
$actions_html = isset($actions_html) ? $actions_html : '';
?>
<div class="erp-page-topbar">
	<div class="erp-page-topbar-left">
		<?php if ($back_url !== ''): ?>
			<a href="<?php echo htmlspecialchars($back_url); ?>" class="page-back-btn" title="Back" aria-label="Back">
				<i class="isax isax-arrow-left-2"></i>
			</a>
		<?php endif; ?>
		<div>
			<h6 class="mb-0"><?php echo htmlspecialchars($title); ?></h6>
			<?php if ($subtitle !== ''): ?>
				<small class="text-muted erp-page-crumb"><?php echo htmlspecialchars($subtitle); ?></small>
			<?php endif; ?>
		</div>
	</div>
	<?php if ($actions_html !== ''): ?>
		<div class="erp-page-topbar-right">
			<?php echo $actions_html; ?>
		</div>
	<?php endif; ?>
</div>
