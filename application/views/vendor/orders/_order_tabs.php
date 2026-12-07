<?php
$oc = isset($order_counts) && is_array($order_counts) ? $order_counts : array();
$os = isset($order_status) ? $order_status : '';
$orders_base = !empty($orders_base_path) ? rtrim($orders_base_path, '/') : 'orders';
?>
<div class="erp-tabs" role="tablist">
	<a class="erp-tab <?php echo ($os == 'pending') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/pending'); ?>">
		New Order <?php if (!empty($oc['pending'])): ?><span class="badge"><?php echo (int)$oc['pending']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'processing') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/processing'); ?>">
		Processing <?php if (!empty($oc['processing'])): ?><span class="badge"><?php echo (int)$oc['processing']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'ready_for_shipment') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/ready_for_shipment'); ?>">
		Ready for Shipment <?php if (!empty($oc['ready_for_shipment'])): ?><span class="badge"><?php echo (int)$oc['ready_for_shipment']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'out_for_delivery') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/out_for_delivery'); ?>">
		Out for Delivery <?php if (!empty($oc['out_for_delivery'])): ?><span class="badge"><?php echo (int)$oc['out_for_delivery']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'delivered') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/delivered'); ?>">Delivered</a>
	<a class="erp-tab <?php echo ($os == 'return') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/return'); ?>">Return</a>
	<a class="erp-tab <?php echo ($os == 'cancelled') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/cancelled-orders'); ?>">
		Cancelled <?php if (!empty($oc['cancelled'])): ?><span class="badge"><?php echo (int)$oc['cancelled']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'failed_payment') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/failed-payment'); ?>">
		Failed Payment <?php if (!empty($oc['failed_payment'])): ?><span class="badge"><?php echo (int)$oc['failed_payment']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'all' || $os == '') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base); ?>">All Orders</a>
</div>
