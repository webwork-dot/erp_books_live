<?php
$oc = isset($order_counts) && is_array($order_counts) ? $order_counts : array();
$os = isset($order_status) ? $order_status : '';
$orders_base = !empty($orders_base_path) ? rtrim($orders_base_path, '/') : 'orders';
$active_delivery_type = '';
if (isset($filter_data['delivery_type']) && trim((string) $filter_data['delivery_type']) !== '') {
	$active_delivery_type = trim((string) $filter_data['delivery_type']);
} elseif (isset($_GET['delivery_type']) && trim((string) $_GET['delivery_type']) !== '') {
	$active_delivery_type = trim((string) $_GET['delivery_type']);
}
$dt_qs = $active_delivery_type !== '' ? ('?delivery_type=' . urlencode($active_delivery_type)) : '';
$is_pickup_flow = in_array(strtolower($active_delivery_type), array('store', 'stall', 'school'), true);
$pc = isset($pickup_counts) && is_array($pickup_counts) ? $pickup_counts : array();
?>
<div class="erp-tabs" role="tablist">
<?php if ($is_pickup_flow): ?>
	<a class="erp-tab <?php echo ($os == 'payment_pending') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/payment_pending') . $dt_qs; ?>">
		Payment Pending <?php if (!empty($pc['payment_pending'])): ?><span class="badge"><?php echo (int)$pc['payment_pending']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'paid_pending_delivery') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/paid_pending_delivery') . $dt_qs; ?>">
		Paid &amp; Pending Delivery <?php if (!empty($pc['paid_pending_delivery'])): ?><span class="badge"><?php echo (int)$pc['paid_pending_delivery']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'delivered') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/delivered') . $dt_qs; ?>">
		Delivered <?php if (!empty($pc['delivered'])): ?><span class="badge"><?php echo (int)$pc['delivered']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'cancelled_refunded' || $os == 'cancelled') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/cancelled_refunded') . $dt_qs; ?>">
		Cancelled &amp; Refunded <?php if (!empty($pc['cancelled_refunded'])): ?><span class="badge"><?php echo (int)$pc['cancelled_refunded']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'all' || $os == '') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base) . $dt_qs; ?>">
		All Orders <?php if (!empty($pc['total'])): ?><span class="badge"><?php echo (int)$pc['total']; ?></span><?php endif; ?>
	</a>
<?php else: ?>
	<a class="erp-tab <?php echo ($os == 'pending') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/pending') . $dt_qs; ?>">
		New Order <?php if (!empty($oc['pending'])): ?><span class="badge"><?php echo (int)$oc['pending']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'processing') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/processing') . $dt_qs; ?>">
		Processing <?php if (!empty($oc['processing'])): ?><span class="badge"><?php echo (int)$oc['processing']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'ready_for_shipment') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/ready_for_shipment') . $dt_qs; ?>">
		Ready for Shipment <?php if (!empty($oc['ready_for_shipment'])): ?><span class="badge"><?php echo (int)$oc['ready_for_shipment']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'out_for_delivery') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/out_for_delivery') . $dt_qs; ?>">
		Out for Delivery <?php if (!empty($oc['out_for_delivery'])): ?><span class="badge"><?php echo (int)$oc['out_for_delivery']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'delivered') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/delivered') . $dt_qs; ?>">Delivered</a>
	<a class="erp-tab <?php echo ($os == 'return') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/return') . $dt_qs; ?>">Return</a>
	<a class="erp-tab <?php echo ($os == 'cancelled') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/cancelled-orders') . $dt_qs; ?>">
		Cancelled <?php if (!empty($oc['cancelled'])): ?><span class="badge"><?php echo (int)$oc['cancelled']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'failed_payment') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base . '/failed-payment') . $dt_qs; ?>">
		Failed Payment <?php if (!empty($oc['failed_payment'])): ?><span class="badge"><?php echo (int)$oc['failed_payment']; ?></span><?php endif; ?>
	</a>
	<a class="erp-tab <?php echo ($os == 'all' || $os == '') ? 'active' : ''; ?>" href="<?php echo base_url($orders_base) . $dt_qs; ?>">All Orders</a>
<?php endif; ?>
</div>
