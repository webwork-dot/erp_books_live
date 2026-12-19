<?php
	$activity_logs = isset($activity_logs) && is_array($activity_logs) ? $activity_logs : array();
	$activity_title = isset($activity_title) ? $activity_title : 'Activity log';
?>
<div class="card po-activity">
	<div class="card-body">
		<div class="d-flex justify-content-between align-items-center mb-1">
			<div class="fw-semibold" style="font-size:0.86rem;"><?php echo htmlspecialchars($activity_title); ?></div>
			<a href="<?php echo base_url('purchase-in/logs'); ?>" class="small">All purchase logs</a>
		</div>
		<?php if (empty($activity_logs)): ?>
			<div class="text-muted small">No activity recorded yet.</div>
		<?php else: ?>
			<?php foreach ($activity_logs as $log): ?>
				<?php $detail_lines = purchase_activity_detail_lines(isset($log['meta_json']) ? $log['meta_json'] : ''); ?>
				<div class="po-activity-item">
					<div class="fw-semibold" style="font-size:0.8rem;"><?php echo htmlspecialchars((string)($log['action_label'] ?: $log['action'])); ?></div>
					<div class="po-activity-meta">
						<?php echo !empty($log['created_at']) ? date('d-m-Y H:i', strtotime($log['created_at'])) : '-'; ?>
						· <?php echo htmlspecialchars((string)($log['actor_name'] ?: '-')); ?>
						<?php if (!empty($log['ip_address'])): ?>
							· <?php echo htmlspecialchars((string)$log['ip_address']); ?>
						<?php endif; ?>
					</div>
					<?php if (!empty($detail_lines)): ?>
						<ul class="po-activity-lines">
							<?php foreach ($detail_lines as $detail): ?>
								<li><?php echo htmlspecialchars($detail); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
</div>
