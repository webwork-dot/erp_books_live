<?php
$orders = isset($orders) && is_array($orders) ? $orders : array();
$q = isset($q) ? (string)$q : '';
$mode = isset($orders_mode) ? (string)$orders_mode : 'choose';
$channels = isset($channels) && is_array($channels) ? $channels : array();
$channel_type = isset($channel_type) ? (string)$channel_type : '';
$channel_label = isset($channel_label) ? (string)$channel_label : 'Orders';
$is_pickup = !empty($is_pickup_flow);
$filter = isset($filter) ? (string)$filter : ($is_pickup ? 'payment_pending' : 'pending');
$tabs = isset($filter_tabs) && is_array($filter_tabs) ? $filter_tabs : array();

if (!function_exists('pos_app_orders_pill')) {
	function pos_app_orders_pill($o, $pickup = true) {
		$pay = strtolower(trim((string)(isset($o->payment_status) ? $o->payment_status : '')));
		$paid = in_array($pay, array('success', 'paid', 'captured'), true);
		$status = (string)(isset($o->order_status) ? $o->order_status : '');
		if ($pickup) {
			if ($status === '5') return '<span class="pos-pill">Cancelled</span>';
			if (!$paid) return '<span class="pos-pill">Payment Pending</span>';
			if ($status === '4') return '<span class="pos-pill g">Delivered</span>';
			return '<span class="pos-pill w">Paid & Pending Delivery</span>';
		}
		$map = array(
			'1' => array('New Order', ''),
			'2' => array('Processing', 'w'),
			'3' => array('Out for Delivery', 'w'),
			'4' => array('Delivered', 'g'),
			'5' => array('Cancelled', ''),
			'6' => array('Ready for Shipment', 'w'),
			'7' => array('Return', ''),
		);
		if (isset($map[$status])) {
			$cls = $map[$status][1] !== '' ? (' ' . $map[$status][1]) : '';
			return '<span class="pos-pill' . $cls . '">' . htmlspecialchars($map[$status][0]) . '</span>';
		}
		return '<span class="pos-pill">Order</span>';
	}
}

$list_base = base_url('pos-app/orders');
?>
<div style="display:flex;flex-direction:column;min-height:0;height:100%;">
	<header class="pos-top">
		<div class="pos-hr" style="min-height:46px;">
			<?php if ($mode === 'list' && count($channels) > 1): ?>
				<a href="<?php echo htmlspecialchars($list_base); ?>" class="pos-back" aria-label="Change list" style="margin-right:4px;">
					<svg class="i"><use href="#pos-i-back"/></svg>
				</a>
			<?php endif; ?>
			<h2 style="font-size:1.25rem;font-weight:800;flex:1;margin:0;">
				<?php echo $mode === 'list' ? htmlspecialchars($channel_label) : 'Orders'; ?>
			</h2>
		</div>
		<?php if ($mode !== 'denied'): ?>
			<form method="get" action="<?php echo htmlspecialchars($list_base); ?>" class="pos-hr" style="margin-top:6px;" id="posOrdersSearchForm">
				<label class="pos-sbox" for="posOrdersQ" style="background:rgba(255,255,255,.95);height:48px;">
					<svg class="i"><use href="#pos-i-search"/></svg>
					<input type="search" name="q" id="posOrdersQ" value="<?php echo htmlspecialchars($q); ?>" placeholder="Order number or invoice number" autocomplete="off" enterkeyhint="search">
				</label>
				<button type="button" class="pos-btn lite sm" data-pos-open-scan style="width:46px;min-height:46px;padding:0;border-radius:14px;background:rgba(255,255,255,.14);color:#fff;" aria-label="Scan order">
					<svg class="i"><use href="#pos-i-qr"/></svg>
				</button>
			</form>
		<?php endif; ?>
	</header>

	<?php if ($mode === 'denied'): ?>
		<div class="pos-scroll">
			<div class="pos-card pos-empty" style="margin:16px;">
				<svg class="i" style="width:46px;height:46px;margin:0 auto 10px;color:#9aa5b0;"><use href="#pos-i-list"/></svg>
				<b>No order lists available</b>
				Ask admin to grant Orders — At Store / Stall / School / Home access.
			</div>
		</div>

	<?php elseif ($mode === 'search'): ?>
		<div class="pos-scroll">
			<div class="pos-ol">
				<?php if (empty($orders)): ?>
					<div class="pos-card pos-empty">
						<svg class="i" style="width:46px;height:46px;margin:0 auto 10px;color:#9aa5b0;"><use href="#pos-i-search"/></svg>
						<b>No matching order</b>
						Nothing for “<?php echo htmlspecialchars($q); ?>”. Try the full order number or invoice number.
					</div>
				<?php else: ?>
					<?php foreach ($orders as $o): ?>
						<?php
							$name = trim((string)(isset($o->user_name) ? $o->user_name : ''));
							if ($name === '') {
								$name = 'Customer';
							}
							$oid = (string)$o->order_unique_id;
							$inv = isset($o->invoice_no) ? trim((string)$o->invoice_no) : '';
							$amt = isset($o->payable_amt) ? (float)$o->payable_amt : 0;
							$when = '';
							if (!empty($o->order_date)) {
								$ts = strtotime((string)$o->order_date);
								$when = $ts ? date('d M · H:i', $ts) : '';
							}
							$ini = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 1));
							if ($ini === '') { $ini = '#'; }
							$cov_class = 'c' . (abs(crc32($oid)) % 7);
							$dtype = isset($o->delivery_type) ? strtolower(trim((string)$o->delivery_type)) : '';
							$dmode = isset($o->delivery_mode) ? strtolower(trim((string)$o->delivery_mode)) : '';
							$row_pickup = !in_array($dtype, array('home', 'delivery', 'address'), true)
								&& !in_array($dmode, array('home', 'delivery', 'address'), true);
						?>
						<a class="pos-card pos-oc" href="<?php echo base_url('pos-app/order/' . rawurlencode($oid)); ?>">
							<span class="pos-cov <?php echo $cov_class; ?>" aria-hidden="true"><?php echo htmlspecialchars($ini); ?></span>
							<div class="t">
								<span class="pos-oc-top">
									<b><?php echo htmlspecialchars($name); ?></b>
									<em>₹<?php echo number_format($amt, 0); ?></em>
								</span>
								<span class="pos-oc-meta">#<?php echo htmlspecialchars($oid); ?><?php if ($inv !== ''): ?> · Invoice <?php echo htmlspecialchars($inv); ?><?php endif; ?><?php echo $when !== '' ? ' · ' . htmlspecialchars($when) : ''; ?></span>
								<?php echo pos_app_orders_pill($o, $row_pickup); ?>
							</div>
							<svg class="i" style="color:var(--pos-mute);"><use href="#pos-i-right"/></svg>
						</a>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>

	<?php elseif ($mode === 'choose'): ?>
		<div class="pos-scroll">
			<div class="pos-order-choose">
				<p class="pos-order-choose-lead">Which orders do you want to see?</p>
				<div class="pos-order-channels">
					<?php foreach ($channels as $ch): ?>
						<a class="pos-order-channel" href="<?php echo htmlspecialchars($list_base . '?type=' . rawurlencode($ch['key'])); ?>">
							<span class="pos-order-channel-ico" aria-hidden="true">
								<svg class="i"><use href="#<?php echo htmlspecialchars($ch['icon']); ?>"/></svg>
							</span>
							<span class="pos-order-channel-copy">
								<strong><?php echo htmlspecialchars($ch['label']); ?></strong>
								<em><?php echo htmlspecialchars($ch['hint']); ?></em>
							</span>
							<svg class="i pos-order-channel-chev"><use href="#pos-i-right"/></svg>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

	<?php else: ?>
		<nav class="pos-order-tabs" role="tablist" aria-label="Order status">
			<?php foreach ($tabs as $key => $tab): ?>
				<?php
					$href = $list_base . '?type=' . rawurlencode($channel_type) . '&filter=' . rawurlencode($key);
					if ($q !== '') {
						$href .= '&q=' . rawurlencode($q);
					}
					$on = ($filter === $key);
					$cnt = (int)$tab['count'];
				?>
				<a class="pos-order-tab<?php echo $on ? ' is-active' : ''; ?>"
					href="<?php echo htmlspecialchars($href); ?>"
					role="tab"
					aria-selected="<?php echo $on ? 'true' : 'false'; ?>"
					<?php echo $on ? ' aria-current="true"' : ''; ?>>
					<?php echo htmlspecialchars($tab['label']); ?>
					<?php if ($cnt > 0): ?><span class="pos-order-tab-count"><?php echo number_format($cnt); ?></span><?php endif; ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<div class="pos-scroll">
			<div class="pos-ol">
				<?php if (empty($orders)): ?>
					<div class="pos-card pos-empty">
						<svg class="i" style="width:46px;height:46px;margin:0 auto 10px;color:#9aa5b0;"><use href="#pos-i-list"/></svg>
						<b>No orders here</b>
						<?php echo $q !== '' ? 'Check the number, or scan the order QR.' : 'Nothing in this status for ' . htmlspecialchars($channel_label) . '.'; ?>
					</div>
				<?php else: ?>
					<?php foreach ($orders as $o): ?>
						<?php
							$name = trim((string)(isset($o->user_name) ? $o->user_name : ''));
							if ($name === '') {
								$name = 'Customer';
							}
							$oid = (string)$o->order_unique_id;
							$amt = isset($o->payable_amt) ? (float)$o->payable_amt : 0;
							$when = '';
							if (!empty($o->order_date)) {
								$ts = strtotime((string)$o->order_date);
								$when = $ts ? date('d M · H:i', $ts) : '';
							}
							$ini = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 1));
							if ($ini === '') { $ini = '#'; }
							$cov_class = 'c' . (abs(crc32($oid)) % 7);
						?>
						<a class="pos-card pos-oc" href="<?php echo base_url('pos-app/order/' . rawurlencode($oid)); ?>">
							<span class="pos-cov <?php echo $cov_class; ?>" aria-hidden="true"><?php echo htmlspecialchars($ini); ?></span>
							<div class="t">
								<span class="pos-oc-top">
									<b><?php echo htmlspecialchars($name); ?></b>
									<em>₹<?php echo number_format($amt, 0); ?></em>
								</span>
								<span class="pos-oc-meta">#<?php echo htmlspecialchars($oid); ?><?php echo $when !== '' ? ' · ' . htmlspecialchars($when) : ''; ?></span>
								<?php echo pos_app_orders_pill($o, $is_pickup); ?>
							</div>
							<svg class="i" style="color:var(--pos-mute);"><use href="#pos-i-right"/></svg>
						</a>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>
</div>
<?php if ($mode !== 'denied'): ?>
<script>
(function () {
	var form = document.getElementById('posOrdersSearchForm');
	var input = document.getElementById('posOrdersQ');
	var t = null;
	if (!form || !input) return;
	input.addEventListener('input', function () {
		clearTimeout(t);
		t = setTimeout(function () { form.submit(); }, 450);
	});
})();
</script>
<?php endif; ?>
