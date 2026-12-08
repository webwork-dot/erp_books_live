<div class="vendor-dashboard">

<style>
/* —— Section panels —— */
.vendor-dashboard .vd-panel {
	background: #fff;
	border: 1px solid #e8edf3;
	border-radius: 14px;
	box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
	padding: 0.85rem 1rem 1rem;
	margin-bottom: 0.9rem;
}
.vendor-dashboard .vd-panel-head {
	display: flex;
	align-items: center;
	gap: 0.7rem;
	margin-bottom: 0.85rem;
	padding-bottom: 0.7rem;
	border-bottom: 1px solid #eef2f6;
}
.vendor-dashboard .vd-panel-head--sub {
	margin-top: 1rem;
	padding-top: 0.85rem;
	border-top: 1px dashed #e5ebf2;
	border-bottom: none;
	padding-bottom: 0;
	margin-bottom: 0.75rem;
}
.vendor-dashboard .vd-panel-icon {
	width: 34px;
	height: 34px;
	border-radius: 10px;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
	background: #f1f5f9;
	color: #334155 !important;
	font-size: 16px !important;
}
.vendor-dashboard .vd-panel-icon .isax {
	font-size: 16px !important;
	color: #334155 !important;
	line-height: 1 !important;
}
.vendor-dashboard .vd-panel-icon.is-delivery {
	background: #eff6ff;
	color: #1d4ed8 !important;
}
.vendor-dashboard .vd-panel-icon.is-delivery .isax { color: #1d4ed8 !important; }
.vendor-dashboard .vd-panel-copy { min-width: 0; }
.vendor-dashboard .vd-panel-title {
	margin: 0 !important;
	font-size: 0.95rem !important;
	font-weight: 700 !important;
	color: #0f172a !important;
	line-height: 1.25 !important;
	letter-spacing: -0.01em;
}
.vendor-dashboard .vd-panel-sub {
	margin: 0.12rem 0 0 !important;
	font-size: 0.72rem !important;
	font-weight: 500 !important;
	color: #64748b !important;
	line-height: 1.3 !important;
}
.vendor-dashboard .vd-panel-body {
	padding: 0 !important;
}
.vendor-dashboard .vd-panel .row.g-2 {
	--bs-gutter-x: 0.65rem;
	--bs-gutter-y: 0.65rem;
}

/* —— KPI cards —— */
.vendor-dashboard .order-counter-card.kpi-card {
	height: auto;
	padding: 0 !important;
	border: 1px solid #e6ebf2 !important;
	border-left-width: 3px !important;
	border-radius: 8px !important;
	overflow: hidden;
	background: #fff;
	box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
	transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
}
.vendor-dashboard a:hover .order-counter-card.kpi-card,
.vendor-dashboard .order-counter-card.kpi-card:hover {
	transform: translateY(-1px);
	box-shadow: 0 6px 14px rgba(15, 23, 42, 0.07);
}
.vendor-dashboard .kpi-card .card-body {
	padding: 0.2rem 0.4rem !important;
}
.vendor-dashboard .kpi-card .kpi-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.35rem;
}
.vendor-dashboard .kpi-card .kpi-title,
.vendor-dashboard .kpi-card p.kpi-title {
	margin: 0 0 0.05rem !important;
	font-size: 0.58rem !important;
	font-weight: 700 !important;
	letter-spacing: 0.04em;
	text-transform: uppercase;
	color: #64748b !important;
	line-height: 1.1 !important;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.vendor-dashboard .kpi-card .kpi-value,
.vendor-dashboard .kpi-card p.kpi-value {
	margin: 0 !important;
	font-size: 1.5rem !important;
	font-weight: 750 !important;
	line-height: 1.05 !important;
	color: #0f172a !important;
	letter-spacing: -0.03em;
	font-variant-numeric: tabular-nums;
}
.vendor-dashboard .kpi-card .kpi-value .unit {
	font-size: 0.62rem !important;
	font-weight: 600 !important;
	color: #64748b !important;
	margin-left: 0.15rem;
	letter-spacing: 0;
}
.vendor-dashboard .kpi-card .kpi-icon {
	width: 1.4rem;
	height: 1.4rem;
	border-radius: 6px;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
	font-size: 0.75rem;
	color: #fff !important;
	box-shadow: 0 1px 4px rgba(15, 23, 42, 0.1);
}
.vendor-dashboard .kpi-card .kpi-icon .isax {
	color: #fff !important;
	font-size: 0.75rem !important;
	line-height: 1 !important;
}

/* Theme tints */
.vendor-dashboard .kpi-card.theme-primary {
	border-color: #dde3fb !important;
	border-left-color: #4f46e5 !important;
	background: linear-gradient(180deg, #f8f9ff 0%, #f3f5ff 100%);
}
.vendor-dashboard .kpi-card.theme-primary .kpi-value { color: #3730a3 !important; }
.vendor-dashboard .kpi-card.theme-primary .kpi-icon { background: #4f46e5; }

.vendor-dashboard .kpi-card.theme-info {
	border-color: #d5ebf5 !important;
	border-left-color: #0284c7 !important;
	background: linear-gradient(180deg, #f5fbff 0%, #eef8fd 100%);
}
.vendor-dashboard .kpi-card.theme-info .kpi-value { color: #0369a1 !important; }
.vendor-dashboard .kpi-card.theme-info .kpi-icon { background: #0284c7; }

.vendor-dashboard .kpi-card.theme-warning {
	border-color: #f3e2b8 !important;
	border-left-color: #d97706 !important;
	background: linear-gradient(180deg, #fffcf5 0%, #fff8eb 100%);
}
.vendor-dashboard .kpi-card.theme-warning .kpi-value { color: #b45309 !important; }
.vendor-dashboard .kpi-card.theme-warning .kpi-icon { background: #d97706; }

.vendor-dashboard .kpi-card.theme-secondary {
	border-color: #e2e8f0 !important;
	border-left-color: #64748b !important;
	background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
}
.vendor-dashboard .kpi-card.theme-secondary .kpi-value { color: #334155 !important; }
.vendor-dashboard .kpi-card.theme-secondary .kpi-icon { background: #64748b; }

.vendor-dashboard .kpi-card.theme-success {
	border-color: #c7e6d1 !important;
	border-left-color: #16a34a !important;
	background: linear-gradient(180deg, #f7fdf9 0%, #effaf3 100%);
}
.vendor-dashboard .kpi-card.theme-success .kpi-value { color: #15803d !important; }
.vendor-dashboard .kpi-card.theme-success .kpi-icon { background: #16a34a; }

.vendor-dashboard .kpi-card.theme-danger {
	border-color: #f1c7cb !important;
	border-left-color: #ef4444 !important;
	background: linear-gradient(180deg, #fff8f8 0%, #fef2f2 100%);
}
.vendor-dashboard .kpi-card.theme-danger .kpi-value { color: #b91c1c !important; }
.vendor-dashboard .kpi-card.theme-danger .kpi-icon { background: #ef4444; }

.vendor-dashboard .kpi-card.theme-store {
	border-color: #dde3fb !important;
	border-left-color: #4f46e5 !important;
	background: linear-gradient(180deg, #f8f9ff 0%, #f3f5ff 100%);
}
.vendor-dashboard .kpi-card.theme-store .kpi-value { color: #3730a3 !important; }
.vendor-dashboard .kpi-card.theme-store .kpi-icon { background: #4f46e5; }

.vendor-dashboard .kpi-card.theme-school {
	border-color: #d5ebf5 !important;
	border-left-color: #0284c7 !important;
	background: linear-gradient(180deg, #f5fbff 0%, #eef8fd 100%);
}
.vendor-dashboard .kpi-card.theme-school .kpi-value { color: #0369a1 !important; }
.vendor-dashboard .kpi-card.theme-school .kpi-icon { background: #0284c7; }

.vendor-dashboard .kpi-card.theme-home {
	border-color: #f3e2b8 !important;
	border-left-color: #d97706 !important;
	background: linear-gradient(180deg, #fffcf5 0%, #fff8eb 100%);
}
.vendor-dashboard .kpi-card.theme-home .kpi-value { color: #b45309 !important; }
.vendor-dashboard .kpi-card.theme-home .kpi-icon { background: #d97706; }

.vendor-dashboard .kpi-card.theme-stall {
	border-color: #e4d7fb !important;
	border-left-color: #7c3aed !important;
	background: linear-gradient(180deg, #fbfaff 0%, #f6f2ff 100%);
}
.vendor-dashboard .kpi-card.theme-stall .kpi-value { color: #6d28d9 !important; }
.vendor-dashboard .kpi-card.theme-stall .kpi-icon { background: #7c3aed; }

/* —— Delivery nested boxes (compact) —— */
.vendor-dashboard .delivery-stat-card .card-body {
	padding: 0.4rem 0.5rem !important;
}
.vendor-dashboard .delivery-stat-card .kpi-head { margin-bottom: 0.3rem; }
.vendor-dashboard .delivery-stat-card .kpi-value,
.vendor-dashboard .delivery-stat-card p.kpi-value {
	font-size: 1.35rem !important;
}
.vendor-dashboard .delivery-stat-card .delivery-stat-grid {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 0.35rem;
}
.vendor-dashboard .delivery-stat-card .delivery-stat-box {
	border-radius: 7px;
	padding: 0.32rem 0.4rem;
	min-width: 0;
	border: 1px solid transparent;
	background: rgba(255, 255, 255, 0.7);
}
.vendor-dashboard .delivery-stat-card .delivery-stat-box.is-pending {
	background: #fff8e8;
	border-color: #f0dfb0;
}
.vendor-dashboard .delivery-stat-card .delivery-stat-box.is-paid {
	background: #eef8f1;
	border-color: #c7e6d1;
}
.vendor-dashboard .delivery-stat-card .delivery-stat-box .lbl {
	display: block;
	font-size: 0.58rem;
	font-weight: 700;
	letter-spacing: 0.02em;
	text-transform: none;
	color: #64748b;
	margin-bottom: 0.12rem;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.vendor-dashboard .delivery-stat-card .delivery-stat-box .amt {
	display: block;
	font-size: 0.82rem;
	font-weight: 700;
	line-height: 1.15;
	letter-spacing: -0.01em;
	color: #0f172a;
	font-variant-numeric: tabular-nums;
}
.vendor-dashboard .delivery-stat-card .delivery-stat-box .cnt {
	display: inline-block;
	margin-top: 0.15rem;
	font-size: 0.62rem;
	font-weight: 650;
	line-height: 1;
	padding: 0.14rem 0.32rem;
	border-radius: 999px;
}
.vendor-dashboard .delivery-stat-card .delivery-stat-box.is-pending .cnt {
	color: #9a6b00;
	background: rgba(217, 119, 6, 0.14);
}
.vendor-dashboard .delivery-stat-card .delivery-stat-box.is-paid .cnt {
	color: #146c43;
	background: rgba(22, 163, 74, 0.14);
}

/* Column widths — beat theme.css 20% rule */
.vendor-dashboard .row.g-2 > .kpi-col-5 {
	flex: 0 0 calc(20% - 0.52rem) !important;
	max-width: calc(20% - 0.52rem) !important;
	width: calc(20% - 0.52rem) !important;
}
.vendor-dashboard .row.g-2 > .kpi-col-4,
.vendor-dashboard .row.g-2 > .delivery-stat-col {
	flex: 0 0 calc(25% - 0.49rem) !important;
	max-width: calc(25% - 0.49rem) !important;
	width: calc(25% - 0.49rem) !important;
}
.vendor-dashboard .row.g-2 > .kpi-col-3 {
	flex: 0 0 calc(33.333% - 0.44rem) !important;
	max-width: calc(33.333% - 0.44rem) !important;
	width: calc(33.333% - 0.44rem) !important;
}
@media (max-width: 1199.98px) {
	.vendor-dashboard .row.g-2 > .kpi-col-5,
	.vendor-dashboard .row.g-2 > .kpi-col-4,
	.vendor-dashboard .row.g-2 > .kpi-col-3,
	.vendor-dashboard .row.g-2 > .delivery-stat-col {
		flex: 0 0 100% !important;
		max-width: 100% !important;
		width: 100% !important;
	}
}
</style>

<?php
if (!function_exists('dashboard_inr')) {
	function dashboard_inr($amount) {
		$n = (float) $amount;
		if (abs($n - round($n)) < 0.005) {
			return '₹' . number_format($n, 0);
		}
		return '₹' . number_format($n, 2);
	}
}

$order_type_sections = isset($order_type_sections) && is_array($order_type_sections) ? $order_type_sections : array();
$status_card_defs = array(
	array('key' => 'pending', 'label' => 'New Order', 'theme' => 'theme-primary', 'icon' => 'isax-add-circle', 'slug' => 'pending'),
	array('key' => 'processing', 'label' => 'Processing', 'theme' => 'theme-info', 'icon' => 'isax-refresh', 'slug' => 'processing'),
	array('key' => 'ready_for_shipment', 'label' => 'Ready For Shipment', 'theme' => 'theme-warning', 'icon' => 'isax-box-tick', 'slug' => 'ready_for_shipment'),
	array('key' => 'out_for_delivery', 'label' => 'Out For Delivery', 'theme' => 'theme-secondary', 'icon' => 'isax-truck-fast', 'slug' => 'out_for_delivery'),
	array('key' => 'delivered', 'label' => 'Delivered', 'theme' => 'theme-success', 'icon' => 'isax-tick-circle', 'slug' => 'delivered'),
);

$delivery_empty = array(
	'total' => 0, 'pending' => 0, 'paid' => 0,
	'total_amt' => 0, 'pending_amt' => 0, 'paid_amt' => 0
);
$delivery_card_defs = array(
	array('key' => 'store', 'label' => 'At Store', 'theme' => 'theme-store', 'icon' => 'isax-shop'),
	array('key' => 'school', 'label' => 'At School', 'theme' => 'theme-school', 'icon' => 'isax-building'),
	array('key' => 'home', 'label' => 'At Home', 'theme' => 'theme-home', 'icon' => 'isax-home-2'),
	array('key' => 'stall', 'label' => 'At Stall', 'theme' => 'theme-stall', 'icon' => 'isax-courthouse'),
);

// Fallback: single combined Orders row if type sections are unavailable
if (empty($order_type_sections)) {
	$order_kpis = isset($order_kpis) && is_array($order_kpis) ? $order_kpis : array();
	$order_type_sections = array(
		array(
			'scope' => '',
			'label' => 'Orders',
			'icon' => 'isax-shopping-bag',
			'kpis' => $order_kpis,
			'show_delivery' => FALSE,
			'delivery_pending' => array(),
		),
	);
}
?>
<!-- Orders type breakdown (Bookset / Uniform / Shoe / Individual last) -->
<?php foreach ($order_type_sections as $section):
	$scope = isset($section['scope']) ? (string) $section['scope'] : '';
	$section_kpis = isset($section['kpis']) && is_array($section['kpis']) ? $section['kpis'] : array();
	$section_icon = !empty($section['icon']) ? $section['icon'] : 'isax-shopping-bag';
	$section_label = !empty($section['label']) ? $section['label'] : 'Orders';
	$show_delivery = !empty($section['show_delivery']);
	$section_delivery = isset($section['delivery_pending']) && is_array($section['delivery_pending'])
		? $section['delivery_pending']
		: array();
	foreach (array('store', 'school', 'home', 'stall') as $_dt) {
		if (!isset($section_delivery[$_dt]) || !is_array($section_delivery[$_dt])) {
			$flat = isset($section_delivery[$_dt]) ? (int) $section_delivery[$_dt] : 0;
			$section_delivery[$_dt] = array_merge($delivery_empty, array('total' => $flat, 'paid' => $flat));
		} else {
			$section_delivery[$_dt] = array_merge($delivery_empty, $section_delivery[$_dt]);
		}
	}
	unset($_dt);
?>
<section class="vd-panel">
	<div class="vd-panel-head">
		<span class="vd-panel-icon"><i class="isax <?php echo htmlspecialchars($section_icon); ?>"></i></span>
		<div class="vd-panel-copy">
			<h6 class="vd-panel-title"><?php echo htmlspecialchars($section_label); ?></h6>
			<p class="vd-panel-sub">Status overview</p>
		</div>
	</div>
	<div class="vd-panel-body">
		<div class="row g-2">
			<?php foreach ($status_card_defs as $def):
				$kpi = isset($section_kpis[$def['key']]) && is_array($section_kpis[$def['key']]) ? $section_kpis[$def['key']] : array('count' => 0, 'amount' => 0);
				$count = isset($kpi['count']) ? (int) $kpi['count'] : 0;
				$url = $scope !== ''
					? base_url('orders/' . $scope . '/' . $def['slug'])
					: base_url('orders/' . $def['slug']);
			?>
			<div class="col-xl kpi-col-5">
				<a href="<?php echo $url; ?>" class="text-decoration-none text-reset d-block">
					<div class="card order-counter-card kpi-card <?php echo $def['theme']; ?>">
						<div class="card-body">
							<div class="kpi-head">
								<div class="min-w-0">
									<p class="kpi-title"><?php echo htmlspecialchars($def['label']); ?></p>
									<p class="kpi-value"><?php echo number_format($count); ?></p>
								</div>
								<span class="kpi-icon"><i class="isax <?php echo $def['icon']; ?>"></i></span>
							</div>
						</div>
					</div>
				</a>
			</div>
			<?php endforeach; ?>
		</div>
	</div>

	<?php if ($show_delivery): ?>
	<div class="vd-panel-head vd-panel-head--sub">
		<span class="vd-panel-icon is-delivery"><i class="isax isax-truck"></i></span>
		<div class="vd-panel-copy">
			<h6 class="vd-panel-title">Delivery</h6>
			<p class="vd-panel-sub">Undelivered · <?php echo htmlspecialchars($section_label); ?></p>
		</div>
	</div>
	<div class="vd-panel-body">
		<div class="row g-2">
			<?php foreach ($delivery_card_defs as $card):
				$stats = $section_delivery[$card['key']];
				$orders_label = ((int) $stats['total'] === 1) ? 'order' : 'orders';
				$pending_label = ((int) $stats['pending'] === 1) ? 'order' : 'orders';
				$paid_label = ((int) $stats['paid'] === 1) ? 'order' : 'orders';
				$delivery_url = $scope !== ''
					? base_url('orders/' . $scope . '/undelivered?delivery_type=' . $card['key'])
					: base_url('orders/undelivered?delivery_type=' . $card['key']);
			?>
			<div class="col-xl delivery-stat-col kpi-col-4">
				<a href="<?php echo $delivery_url; ?>" class="text-decoration-none text-reset d-block h-100">
					<div class="card order-counter-card kpi-card delivery-stat-card <?php echo $card['theme']; ?>">
						<div class="card-body">
							<div class="kpi-head">
								<div class="min-w-0">
									<p class="kpi-title"><?php echo htmlspecialchars($card['label']); ?></p>
									<p class="kpi-value"><?php echo number_format((int) $stats['total']); ?> <span class="unit"><?php echo $orders_label; ?></span></p>
								</div>
								<span class="kpi-icon"><i class="isax <?php echo $card['icon']; ?>"></i></span>
							</div>
							<div class="delivery-stat-grid">
								<div class="delivery-stat-box is-pending">
									<span class="lbl">Pending Payment</span>
									<span class="amt"><?php echo dashboard_inr($stats['pending_amt']); ?></span>
									<span class="cnt"><?php echo number_format((int) $stats['pending']); ?> <?php echo $pending_label; ?></span>
								</div>
								<div class="delivery-stat-box is-paid">
									<span class="lbl">Paid Payment</span>
									<span class="amt"><?php echo dashboard_inr($stats['paid_amt']); ?></span>
									<span class="cnt"><?php echo number_format((int) $stats['paid']); ?> <?php echo $paid_label; ?></span>
								</div>
							</div>
						</div>
					</div>
				</a>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php endif; ?>
</section>
<?php endforeach; ?>

<?php
$product_kpi_cards = array(
	array(
		'label' => 'Active Products',
		'theme' => 'theme-success',
		'icon' => 'isax-tick-circle',
		'count' => isset($product_totals['active']) ? (int) $product_totals['active'] : 0,
	),
	array(
		'label' => 'Inactive Products',
		'theme' => 'theme-danger',
		'icon' => 'isax-close-circle',
		'count' => isset($product_totals['inactive']) ? (int) $product_totals['inactive'] : 0,
	),
	array(
		'label' => 'Out Of Stock',
		'theme' => 'theme-warning',
		'icon' => 'isax-box-remove',
		'count' => isset($product_totals['out_of_stock']) ? (int) $product_totals['out_of_stock'] : 0,
	),
);
$school_kpi_cards = array(
	array(
		'label' => 'Active Schools',
		'theme' => 'theme-success',
		'icon' => 'isax-building',
		'count' => isset($schools['active']) ? (int) $schools['active'] : 0,
	),
	array(
		'label' => 'Inactive Schools',
		'theme' => 'theme-danger',
		'icon' => 'isax-close-circle',
		'count' => isset($schools['inactive']) ? (int) $schools['inactive'] : 0,
	),
	array(
		'label' => 'Active Bookset',
		'theme' => 'theme-info',
		'icon' => 'isax-book5',
		'count' => isset($booksets['active']) ? (int) $booksets['active'] : 0,
	),
	array(
		'label' => 'Inactive Bookset',
		'theme' => 'theme-secondary',
		'icon' => 'isax-book5',
		'count' => isset($booksets['inactive']) ? (int) $booksets['inactive'] : 0,
	),
);
?>
<!-- Products Section (aggregated across all product types) -->
<section class="vd-panel">
	<div class="vd-panel-head">
		<span class="vd-panel-icon"><i class="isax isax-bag-2"></i></span>
		<div class="vd-panel-copy">
			<h6 class="vd-panel-title">Products</h6>
			<p class="vd-panel-sub">Catalog health</p>
		</div>
	</div>
	<div class="vd-panel-body">
		<div class="row g-2">
			<?php foreach ($product_kpi_cards as $card): ?>
			<div class="col-xl kpi-col-3">
				<div class="card order-counter-card kpi-card <?php echo $card['theme']; ?>">
					<div class="card-body">
						<div class="kpi-head">
							<div class="min-w-0">
								<p class="kpi-title"><?php echo htmlspecialchars($card['label']); ?></p>
								<p class="kpi-value"><?php echo number_format((int) $card['count']); ?></p>
							</div>
							<span class="kpi-icon"><i class="isax <?php echo $card['icon']; ?>"></i></span>
						</div>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- School / Bookset Section -->
<section class="vd-panel">
	<div class="vd-panel-head">
		<span class="vd-panel-icon"><i class="isax isax-building"></i></span>
		<div class="vd-panel-copy">
			<h6 class="vd-panel-title">School / Bookset</h6>
			<p class="vd-panel-sub">Active catalog coverage</p>
		</div>
	</div>
	<div class="vd-panel-body">
		<div class="row g-2">
			<?php foreach ($school_kpi_cards as $card): ?>
			<div class="col-xl kpi-col-4">
				<div class="card order-counter-card kpi-card <?php echo $card['theme']; ?>">
					<div class="card-body">
						<div class="kpi-head">
							<div class="min-w-0">
								<p class="kpi-title"><?php echo htmlspecialchars($card['label']); ?></p>
								<p class="kpi-value"><?php echo number_format((int) $card['count']); ?></p>
							</div>
							<span class="kpi-icon"><i class="isax <?php echo $card['icon']; ?>"></i></span>
						</div>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
</div>
<!-- End vendor-dashboard wrapper -->
