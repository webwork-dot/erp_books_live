<div class="vendor-dashboard">

<style>
.order-counter-card {
	transition: all 0.25s ease;
}
.order-counter-card:hover {
	transform: translateY(-2px);
	box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
}
.kpi-card {
	height: 100%;
	border-width: 1px;
	border-left-width: 4px !important;
	overflow: hidden;
	background: #fff;
}
.kpi-card .card-body { padding: 0.9rem 0.95rem; }
.kpi-card .kpi-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.75rem;
}
.kpi-card .kpi-title {
	margin: 0 0 0.3rem;
	font-size: 11px;
	font-weight: 600;
	letter-spacing: 0.04em;
	text-transform: uppercase;
	color: #6c757d;
	line-height: 1.2;
}
.vendor-dashboard .kpi-card .kpi-value,
.vendor-dashboard .kpi-card p.kpi-value {
	margin: 0 !important;
	font-size: 30px !important;
	font-weight: 700 !important;
	line-height: 1.1 !important;
	color: #1f2937 !important;
	letter-spacing: -0.03em;
}
.vendor-dashboard .kpi-card .kpi-value .unit {
	font-size: 0.9rem !important;
	font-weight: 500 !important;
	color: #6c757d !important;
	margin-left: 0.3rem;
	letter-spacing: 0;
}
.vendor-dashboard .kpi-card .kpi-sub,
.vendor-dashboard .kpi-card p.kpi-sub {
	margin: 0.35rem 0 0 !important;
	font-size: 13px !important;
	font-weight: 600 !important;
	color: #495057 !important;
}
.kpi-card .kpi-icon {
	width: 42px;
	height: 42px;
	border-radius: 11px;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
	font-size: 20px;
	color: #fff !important;
}
.vendor-dashboard .kpi-card .kpi-icon .isax {
	color: #fff !important;
	font-size: 20px !important;
	line-height: 1 !important;
}
.kpi-card.theme-primary { border-color: #d6d8fc; border-left-color: #5b5fc7 !important; }
.kpi-card.theme-primary .kpi-icon { background: #5b5fc7; }
.kpi-card.theme-info { border-color: #cfe8f3; border-left-color: #0d8abc !important; }
.kpi-card.theme-info .kpi-icon { background: #0d8abc; }
.kpi-card.theme-warning { border-color: #f3e2b8; border-left-color: #d4a017 !important; }
.kpi-card.theme-warning .kpi-icon { background: #d4a017; }
.kpi-card.theme-secondary { border-color: #d7dde5; border-left-color: #64748b !important; }
.kpi-card.theme-secondary .kpi-icon { background: #64748b; }
.kpi-card.theme-success { border-color: #c7e6d1; border-left-color: #198754 !important; }
.kpi-card.theme-success .kpi-icon { background: #198754; }
.kpi-card.theme-danger { border-color: #f1c7cb; border-left-color: #dc3545 !important; }
.kpi-card.theme-danger .kpi-icon { background: #dc3545; }
.kpi-card.theme-store { border-color: #d6d8fc; border-left-color: #5b5fc7 !important; }
.kpi-card.theme-store .kpi-icon { background: #5b5fc7; }
.kpi-card.theme-school { border-color: #cfe8f3; border-left-color: #0d8abc !important; }
.kpi-card.theme-school .kpi-icon { background: #0d8abc; }
.kpi-card.theme-home { border-color: #f3e2b8; border-left-color: #d4a017 !important; }
.kpi-card.theme-home .kpi-icon { background: #d4a017; }

/* Delivery nested payment boxes */
.delivery-stat-card .kpi-head { margin-bottom: 0.75rem; }
.delivery-stat-card .delivery-stat-grid {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 0.5rem;
}
.delivery-stat-card .delivery-stat-box {
	border-radius: 8px;
	padding: 0.55rem 0.6rem;
	min-width: 0;
	border: 1px solid transparent;
}
.delivery-stat-card .delivery-stat-box.is-pending {
	background: #fff8e8;
	border-color: #f0dfb0;
}
.delivery-stat-card .delivery-stat-box.is-paid {
	background: #eef8f1;
	border-color: #c7e6d1;
}
.delivery-stat-card .delivery-stat-box .lbl {
	display: block;
	font-size: 10px;
	font-weight: 600;
	letter-spacing: 0.02em;
	text-transform: uppercase;
	color: #6c757d;
	margin-bottom: 0.3rem;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.delivery-stat-card .delivery-stat-box .amt {
	display: block;
	font-size: 15px;
	font-weight: 700;
	line-height: 1.2;
	letter-spacing: -0.01em;
	color: #1f2937;
}
.delivery-stat-card .delivery-stat-box .cnt {
	display: inline-block;
	margin-top: 0.25rem;
	font-size: 11px;
	font-weight: 600;
	line-height: 1;
	padding: 0.2rem 0.4rem;
	border-radius: 999px;
}
.delivery-stat-card .delivery-stat-box.is-pending .cnt {
	color: #9a6b00;
	background: rgba(212, 160, 23, 0.18);
}
.delivery-stat-card .delivery-stat-box.is-paid .cnt {
	color: #146c43;
	background: rgba(25, 135, 84, 0.15);
}
@media (max-width: 1199.98px) {
	.kpi-col-5, .kpi-col-4, .kpi-col-3, .delivery-stat-col {
		flex: 0 0 100% !important;
		max-width: 100% !important;
	}
}
</style>

<!-- Welcome Section -->
<?php
// Set timezone to IST
date_default_timezone_set('Asia/Kolkata');
$ist_date = date('l, d M Y');
$ist_time = date('h:i A');
$vendor_name = isset($current_vendor['name']) ? htmlspecialchars($current_vendor['name']) : 'Vendor';
?>
<div class="card mb-2">
	<div class="card-body">
		<div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
			<div class="d-flex align-items-center flex-wrap gap-3">
				<span class="text-muted">Welcome,</span>
				<span class="fw-semibold"><?php echo $vendor_name; ?></span>
			</div>
			<div class="d-flex align-items-center flex-wrap gap-3">
				<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#profileModal">
					<i class="isax isax-profile-circle me-1"></i>Profile
				</button>
				<span class="d-flex align-items-center text-muted fs-13">
					<i class="isax isax-calendar5 me-1"></i><?php echo $ist_date; ?>
				</span>
				<span class="d-flex align-items-center text-muted fs-13">
					<i class="isax isax-clock5 me-1"></i><?php echo $ist_time; ?> IST
				</span>
			</div>
		</div>
	</div>
</div>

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
$order_kpis = isset($order_kpis) && is_array($order_kpis) ? $order_kpis : array();
$order_kpi_cards = array(
	array(
		'label' => 'New Order',
		'theme' => 'theme-primary',
		'icon' => 'isax-add-circle',
		'url' => base_url('orders/pending'),
		'count' => isset($order_kpis['pending']['count']) ? (int) $order_kpis['pending']['count'] : (isset($individual_orders['new_order']) ? (int) $individual_orders['new_order'] : 0),
		'amount' => isset($order_kpis['pending']['amount']) ? (float) $order_kpis['pending']['amount'] : 0,
	),
	array(
		'label' => 'Processing',
		'theme' => 'theme-info',
		'icon' => 'isax-refresh',
		'url' => base_url('orders/processing'),
		'count' => isset($order_kpis['processing']['count']) ? (int) $order_kpis['processing']['count'] : (isset($individual_orders['processing']) ? (int) $individual_orders['processing'] : 0),
		'amount' => isset($order_kpis['processing']['amount']) ? (float) $order_kpis['processing']['amount'] : 0,
	),
	array(
		'label' => 'Ready For Shipment',
		'theme' => 'theme-warning',
		'icon' => 'isax-box-tick',
		'url' => base_url('orders/ready_for_shipment'),
		'count' => isset($order_kpis['ready_for_shipment']['count']) ? (int) $order_kpis['ready_for_shipment']['count'] : (isset($individual_orders['ready_for_ship']) ? (int) $individual_orders['ready_for_ship'] : 0),
		'amount' => isset($order_kpis['ready_for_shipment']['amount']) ? (float) $order_kpis['ready_for_shipment']['amount'] : 0,
	),
	array(
		'label' => 'Out For Delivery',
		'theme' => 'theme-secondary',
		'icon' => 'isax-truck-fast',
		'url' => base_url('orders/out_for_delivery'),
		'count' => isset($order_kpis['out_for_delivery']['count']) ? (int) $order_kpis['out_for_delivery']['count'] : (isset($individual_orders['out_for_delivery']) ? (int) $individual_orders['out_for_delivery'] : 0),
		'amount' => isset($order_kpis['out_for_delivery']['amount']) ? (float) $order_kpis['out_for_delivery']['amount'] : 0,
	),
	array(
		'label' => 'Delivered',
		'theme' => 'theme-success',
		'icon' => 'isax-tick-circle',
		'url' => base_url('orders/delivered'),
		'count' => isset($order_kpis['delivered']['count']) ? (int) $order_kpis['delivered']['count'] : (isset($individual_orders['delivered']) ? (int) $individual_orders['delivered'] : 0),
		'amount' => isset($order_kpis['delivered']['amount']) ? (float) $order_kpis['delivered']['amount'] : 0,
	),
);
?>
<!-- Orders Section (universal for all product types) -->
<div style="border-bottom: 1px solid #e0e0e0; padding-bottom: 10px;">
	<div class="card-header py-2">
		<h6 class="mb-0 fs-14">
			<i class="isax isax-shopping-bag me-2"></i>Orders
		</h6>
	</div>
	<div class="card-body">
		<div class="row g-2">
			<?php foreach ($order_kpi_cards as $card): ?>
			<div class="col-xl kpi-col-5" style="flex: 0 0 calc(20% - 0.4rem); max-width: calc(20% - 0.4rem);">
				<a href="<?php echo $card['url']; ?>" class="text-decoration-none text-reset d-block h-100">
					<div class="card order-counter-card kpi-card <?php echo $card['theme']; ?>" style="cursor: pointer;">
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
				</a>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<!-- Delivery pending (not delivered yet) — website + POS -->
<?php
$delivery_empty = array(
	'total' => 0, 'pending' => 0, 'paid' => 0,
	'total_amt' => 0, 'pending_amt' => 0, 'paid_amt' => 0
);
$delivery_pending = isset($delivery_pending) && is_array($delivery_pending) ? $delivery_pending : array();
foreach (array('store', 'school', 'home') as $_dt) {
	if (!isset($delivery_pending[$_dt]) || !is_array($delivery_pending[$_dt])) {
		$flat = isset($delivery_pending[$_dt]) ? (int) $delivery_pending[$_dt] : 0;
		$delivery_pending[$_dt] = array_merge($delivery_empty, array('total' => $flat, 'paid' => $flat));
	} else {
		$delivery_pending[$_dt] = array_merge($delivery_empty, $delivery_pending[$_dt]);
	}
}
unset($_dt);
$delivery_cards = array(
	array(
		'key' => 'store',
		'label' => 'At Store',
		'theme' => 'theme-store',
		'icon' => 'isax-shop',
		'url' => base_url('orders/undelivered?delivery_type=store')
	),
	array(
		'key' => 'school',
		'label' => 'At School',
		'theme' => 'theme-school',
		'icon' => 'isax-building',
		'url' => base_url('orders/undelivered?delivery_type=school')
	),
	array(
		'key' => 'home',
		'label' => 'At Home',
		'theme' => 'theme-home',
		'icon' => 'isax-home-2',
		'url' => base_url('orders/undelivered?delivery_type=home')
	),
);
?>
<div style="border-bottom: 1px solid #e0e0e0; padding-bottom: 10px;">
	<div class="card-header py-2">
		<h6 class="mb-0 fs-14">
			<i class="isax isax-truck me-2"></i>Delivery
		</h6>
	</div>
	<div class="card-body">
		<div class="row g-2">
			<?php foreach ($delivery_cards as $card):
				$stats = $delivery_pending[$card['key']];
				$orders_label = ((int) $stats['total'] === 1) ? 'order' : 'orders';
				$pending_label = ((int) $stats['pending'] === 1) ? 'order' : 'orders';
				$paid_label = ((int) $stats['paid'] === 1) ? 'order' : 'orders';
			?>
			<div class="col-xl delivery-stat-col kpi-col-3" style="flex: 0 0 calc(33.33% - 0.4rem); max-width: calc(33.33% - 0.4rem);">
				<a href="<?php echo $card['url']; ?>" class="text-decoration-none text-reset d-block h-100">
					<div class="card order-counter-card kpi-card delivery-stat-card <?php echo $card['theme']; ?>" style="cursor: pointer;">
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
									<span class="lbl">Pending</span>
									<span class="amt"><?php echo dashboard_inr($stats['pending_amt']); ?></span>
									<span class="cnt"><?php echo number_format((int) $stats['pending']); ?> <?php echo $pending_label; ?></span>
								</div>
								<div class="delivery-stat-box is-paid">
									<span class="lbl">Paid</span>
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
</div>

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
<div style="border-bottom: 1px solid #e0e0e0; padding-bottom: 10px;">
	<div class="card-header py-2">
		<h6 class="mb-0 fs-14">
			<i class="isax isax-bag-2 me-2"></i>Products
		</h6>
	</div>
	<div class="card-body">
		<div class="row g-2">
			<?php foreach ($product_kpi_cards as $card): ?>
			<div class="col-xl kpi-col-3" style="flex: 0 0 calc(33.33% - 0.4rem); max-width: calc(33.33% - 0.4rem);">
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
</div>

<!-- School / Bookset Section -->
<div style="border-bottom: 1px solid #e0e0e0;padding-bottom: 10px;">
	<div class="card-header py-2">
		<h6 class="mb-0 fs-14">
			<i class="isax isax-building me-2"></i>School / Bookset
		</h6>
	</div>
	<div class="card-body">
		<div class="row g-2">
			<?php foreach ($school_kpi_cards as $card): ?>
			<div class="col-xl kpi-col-4" style="flex: 0 0 calc(25% - 0.4rem); max-width: calc(25% - 0.4rem);">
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
</div>
</div>
<!-- End vendor-dashboard wrapper -->
