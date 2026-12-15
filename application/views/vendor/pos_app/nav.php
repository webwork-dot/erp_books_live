<?php
/**
 * Shared POS bottom dock — used by Home / Orders / Sell / etc.
 *
 * Expects (optional):
 *   $nav_active     home|sell|orders|order|more
 *   $waiting_badge  int
 */
$nav_active = isset($nav_active) ? (string)$nav_active : 'home';
$waiting_badge = isset($waiting_badge) ? (int)$waiting_badge : 0;
$is_sell = ($nav_active === 'sell');
$is_orders = ($nav_active === 'orders' || $nav_active === 'order');
$home_url = base_url('pos-app');
$sell_url = base_url('pos-app/sell');
$orders_url = base_url('pos-app/orders');
$scan_href = '#';
$more_href = '#';
?>
<nav class="pos-dock" id="posDock" aria-label="Main">
	<a href="<?php echo $home_url; ?>" class="pos-dock-item<?php echo $nav_active === 'home' ? ' is-on' : ''; ?>"<?php echo $nav_active === 'home' ? ' aria-current="page"' : ''; ?>>
		<span class="pos-dock-ico" aria-hidden="true"><svg class="i"><use href="#pos-i-home"/></svg></span>
		<span class="pos-dock-lbl">Home</span>
	</a>
	<a href="<?php echo $sell_url; ?>" class="pos-dock-item<?php echo $is_sell ? ' is-on' : ''; ?>"<?php echo $is_sell ? ' aria-current="page"' : ''; ?>>
		<span class="pos-dock-ico" aria-hidden="true"><svg class="i"><use href="#pos-i-bag"/></svg></span>
		<span class="pos-dock-lbl">Sell</span>
	</a>
	<a href="<?php echo htmlspecialchars($scan_href); ?>" class="pos-dock-item pos-dock-scan" id="posNavScan" role="button" aria-label="Scan order">
		<span class="pos-dock-fab" aria-hidden="true"><svg class="i"><use href="#pos-i-qr"/></svg></span>
		<span class="pos-dock-lbl">Scan</span>
	</a>
	<a href="<?php echo $orders_url; ?>" class="pos-dock-item<?php echo $is_orders ? ' is-on' : ''; ?>"<?php echo $is_orders ? ' aria-current="page"' : ''; ?>>
		<span class="pos-dock-ico" aria-hidden="true"><svg class="i"><use href="#pos-i-list"/></svg></span>
		<span class="pos-dock-lbl">Orders</span>
		<?php if ($waiting_badge > 0 && !$is_orders): ?>
			<span class="pos-dock-badge" aria-label="<?php echo $waiting_badge; ?> waiting"><?php echo $waiting_badge > 99 ? '99+' : $waiting_badge; ?></span>
		<?php endif; ?>
	</a>
	<a href="<?php echo htmlspecialchars($more_href); ?>" class="pos-dock-item" id="posNavMore" role="button">
		<span class="pos-dock-ico" aria-hidden="true"><svg class="i"><use href="#pos-i-user"/></svg></span>
		<span class="pos-dock-lbl">More</span>
	</a>
</nav>
