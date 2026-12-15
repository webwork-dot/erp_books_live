<?php
$vendor_name = !empty($current_vendor['name']) ? (string)$current_vendor['name'] : 'POS';
$vendor_logo = isset($vendor_logo) ? (string)$vendor_logo : '';
$location_label = isset($location_label) ? (string)$location_label : 'Counter';
$location_type = isset($location_type) ? (string)$location_type : 'store';
$location_type_label = isset($location_type_label) ? (string)$location_type_label : 'At Store';
$location_place_name = isset($location_place_name) ? (string)$location_place_name : '';
$stats = isset($delivery_stats) && is_array($delivery_stats) ? $delivery_stats : array();
$total_n = isset($stats['total']) ? (int)$stats['total'] : 0;
$pending_amt = isset($stats['pending_amt']) ? (float)$stats['pending_amt'] : 0;
$paid_amt = isset($stats['paid_amt']) ? (float)$stats['paid_amt'] : 0;
$waiting_orders = isset($waiting_orders) && is_array($waiting_orders) ? $waiting_orders : array();
$orders_word = ($total_n === 1) ? 'order' : 'orders';
$orders_href = base_url('pos-app/orders?filter=all');

if (!function_exists('pos_app_order_pill')) {
	function pos_app_order_pill($o) {
		$pay = strtolower(trim((string)(isset($o->payment_status) ? $o->payment_status : '')));
		$paid = in_array($pay, array('success', 'paid', 'captured'), true);
		$status = (string)(isset($o->order_status) ? $o->order_status : '');
		if (!$paid) {
			return '<span class="pos-pill">Payment due</span>';
		}
		if ($status === '4') {
			return '<span class="pos-pill g">Paid and given</span>';
		}
		return '<span class="pos-pill w">Ready to give</span>';
	}
}
?>
<div class="pos-scroll">
	<header class="pos-top hero">
		<div class="pos-hr">
			<?php
				$wm_parts = preg_split('/\s+/', trim($vendor_name), 2);
				$wm_a = isset($wm_parts[0]) && $wm_parts[0] !== '' ? $wm_parts[0] : 'POS';
				$wm_b = isset($wm_parts[1]) && $wm_parts[1] !== '' ? $wm_parts[1] : '';
				$type_short = array('store' => 'Store', 'stall' => 'Stall', 'school' => 'School');
				$type_word = isset($type_short[$location_type]) ? $type_short[$location_type] : 'Counter';
				$place = $location_place_name !== '' ? $location_place_name : $location_label;
			?>
			<a href="<?php echo base_url('pos-app'); ?>" class="pos-wm" aria-label="<?php echo htmlspecialchars($vendor_name); ?> POS">
				<?php if ($vendor_logo !== ''): ?>
					<img src="<?php echo htmlspecialchars($vendor_logo); ?>" alt="">
				<?php else: ?>
					<i><?php echo htmlspecialchars(strtolower($wm_a)); ?></i><?php if ($wm_b !== ''): ?><i><?php echo htmlspecialchars(strtolower($wm_b)); ?></i><?php endif; ?>
				<?php endif; ?>
			</a>
			<button type="button" class="pos-sel" id="posHomeAccount" title="<?php echo htmlspecialchars($type_word . ': ' . $place); ?>">
				<span><?php echo htmlspecialchars($type_word); ?> · <?php echo htmlspecialchars($place); ?></span>
				<svg class="i"><use href="#pos-i-down"/></svg>
			</button>
		</div>
	</header>

	<a href="<?php echo htmlspecialchars($orders_href); ?>" class="pos-card pos-day">
		<p>Pending delivery</p>
		<strong class="num"><?php echo number_format($total_n); ?> <span><?php echo $orders_word; ?></span></strong>
		<div>
			<span>Payment paid<b class="num">₹<?php echo number_format($paid_amt, 0); ?></b></span>
			<span>Payment pending<b class="num">₹<?php echo number_format($pending_amt, 0); ?></b></span>
		</div>
	</a>

	<div class="pos-big">
		<a href="<?php echo base_url('pos-app/sell'); ?>">
			<svg class="i"><use href="#pos-i-bag"/></svg>
			<span>New sale<small>Booksets and products</small></span>
		</a>
		<button type="button" data-pos-open-scan>
			<svg class="i"><use href="#pos-i-qr"/></svg>
			<span>Scan order<small>Take payment or give books</small></span>
		</button>
	</div>

	<div class="pos-hd">
		<h2>Waiting orders</h2>
		<a class="pos-link" href="<?php echo base_url('pos-app/orders'); ?>">See all</a>
	</div>

	<div class="pos-ol">
		<?php if (empty($waiting_orders)): ?>
			<div class="pos-card pos-empty">
				<svg class="i"><use href="#pos-i-check"/></svg>
				<b>All clear</b>
				No payment or handover is waiting.
			</div>
		<?php else: ?>
			<?php foreach ($waiting_orders as $o): ?>
				<?php
					$name = trim((string)(isset($o->user_name) ? $o->user_name : ''));
					if ($name === '') {
						$name = 'Customer';
					}
					$oid = (string)$o->order_unique_id;
					$amt = isset($o->payable_amt) ? (float)$o->payable_amt : 0;
					$ini = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 1));
					if ($ini === '') {
						$ini = '#';
					}
					$cov_class = 'c' . (abs(crc32($oid)) % 7);
				?>
				<a class="pos-card pos-oc" href="<?php echo base_url('pos-app/order/' . rawurlencode($oid)); ?>">
					<span class="pos-cov <?php echo $cov_class; ?>" aria-hidden="true"><?php echo htmlspecialchars($ini); ?></span>
					<div class="t">
						<b><?php echo htmlspecialchars($name); ?></b>
						<span>#<?php echo htmlspecialchars($oid); ?> · ₹<?php echo number_format($amt, 0); ?></span>
						<?php echo pos_app_order_pill($o); ?>
					</div>
					<svg class="i" style="color:var(--pos-mute);"><use href="#pos-i-right"/></svg>
				</a>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
</div>
