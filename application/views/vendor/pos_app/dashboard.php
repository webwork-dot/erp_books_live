<?php
$vendor_name = !empty($current_vendor['name']) ? (string)$current_vendor['name'] : 'POS';
$vendor_logo = isset($vendor_logo) ? (string)$vendor_logo : '';
$location_label = isset($location_label) ? (string)$location_label : 'Counter';
$location_type = isset($location_type) ? (string)$location_type : 'store';
$location_type_label = isset($location_type_label) ? (string)$location_type_label : 'At Store';
$location_place_name = isset($location_place_name) ? (string)$location_place_name : '';
$delivery_cards = isset($delivery_cards) && is_array($delivery_cards) ? $delivery_cards : array();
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

	<div class="pos-day-stack">
		<?php if (empty($delivery_cards)): ?>
			<div class="pos-card pos-day">
				<p>Pending delivery</p>
				<strong class="num">0 <span>orders</span></strong>
			</div>
		<?php else: ?>
			<?php foreach ($delivery_cards as $card): ?>
				<?php
					$stats = isset($card['stats']) && is_array($card['stats']) ? $card['stats'] : array();
					$total_n = isset($stats['total']) ? (int)$stats['total'] : 0;
					$pending_amt = isset($stats['pending_amt']) ? (float)$stats['pending_amt'] : 0;
					$paid_amt = isset($stats['paid_amt']) ? (float)$stats['paid_amt'] : 0;
					$orders_word = ($total_n === 1) ? 'order' : 'orders';
					$place = isset($card['label']) ? (string)$card['label'] : 'Orders';
					$href = isset($card['href']) ? (string)$card['href'] : base_url('pos-app/orders');
					$key = isset($card['key']) ? preg_replace('/[^a-z]/', '', strtolower((string)$card['key'])) : '';
					$day_class = 'pos-card pos-day' . ($key !== '' ? ' pos-day--' . $key : '');
				?>
				<a href="<?php echo htmlspecialchars($href); ?>" class="<?php echo $day_class; ?>">
					<p><span><?php echo htmlspecialchars($place); ?></span><em>Pending delivery</em></p>
					<strong class="num"><?php echo number_format($total_n); ?> <span><?php echo $orders_word; ?></span></strong>
					<div>
						<span>Payment paid<b class="num">₹<?php echo number_format($paid_amt, 0); ?></b></span>
						<span>Payment pending<b class="num">₹<?php echo number_format($pending_amt, 0); ?></b></span>
					</div>
				</a>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>

</div>
