<?php
$o = $order;
$just_placed = !empty($just_placed);
$dm = isset($o->delivery_mode) ? strtolower(trim((string)$o->delivery_mode)) : '';
$dt = isset($o->delivery_type) ? strtolower(trim((string)$o->delivery_type)) : '';
$stall_name = isset($o->stall_name) ? trim((string)$o->stall_name) : '';
$pay_method = isset($o->payment_method) ? strtolower(trim((string)$o->payment_method)) : '';

$origin_key = $dm !== '' ? $dm : $dt;
if ($origin_key === 'pickup') $origin_key = 'store';
if ($origin_key === 'delivery' || $origin_key === 'address') $origin_key = 'home';
$origin_labels = array(
	'store' => 'Store',
	'stall' => 'Stall',
	'school' => 'School',
	'home' => 'Home',
);
$origin_label = isset($origin_labels[$origin_key]) ? $origin_labels[$origin_key] : 'Counter';
$origin_icons = array(
	'store' => 'pos-i-store',
	'stall' => 'pos-i-stall',
	'school' => 'pos-i-school',
	'home' => 'pos-i-truck',
);
$origin_icon = isset($origin_icons[$origin_key]) ? $origin_icons[$origin_key] : 'pos-i-store';
if ($origin_key === 'stall' && $stall_name !== '') {
	$origin_detail = $stall_name;
} elseif ($origin_key === 'home') {
	$origin_detail = 'Home delivery';
} elseif ($origin_key === 'school') {
	$origin_detail = 'At school';
} elseif ($origin_key === 'store') {
	$origin_detail = 'At store';
} elseif ($origin_key === 'stall') {
	$origin_detail = 'At stall';
} else {
	$origin_detail = $origin_label;
}

$pay_labels = array(
	'cash' => 'Cash',
	'upi' => 'UPI',
	'card' => 'Card',
	'pending' => 'Pay later',
	'ccavenue' => 'Online',
	'razorpay' => 'Online',
);
$pay_label = isset($pay_labels[$pay_method]) ? $pay_labels[$pay_method] : ($pay_method !== '' ? ucfirst($pay_method) : '—');

$payable = isset($o->payable_amt) ? (float)$o->payable_amt : 0;
$delivery_charge = isset($o->delivery_charge) ? (float)$o->delivery_charge : 0;
$show_delivery_line = ($origin_key === 'home' && $delivery_charge > 0.009);
$cust = trim((string)(isset($o->user_name) ? $o->user_name : ''));
if ($cust === '') $cust = 'Customer';
$phone = isset($o->user_phone) ? trim((string)$o->user_phone) : '';
$sell_url = isset($sell_url) ? $sell_url : base_url('pos-app/sell');
$can_print = !empty($can_print_invoice);
$invoice_no = isset($o->invoice_no) ? trim((string)$o->invoice_no) : '';
$show_invoice = !empty($is_paid) && $invoice_no !== '';
$stu = (isset($student) && is_array($student)) ? $student : array();
$stu_name = isset($stu['name']) ? trim((string)$stu['name']) : '';
$stu_roll = isset($stu['roll']) ? trim((string)$stu['roll']) : '';
$stu_dob = isset($stu['dob']) ? trim((string)$stu['dob']) : '';
$stu_school = isset($stu['school']) ? trim((string)$stu['school']) : '';
$stu_grade = isset($stu['grade']) ? trim((string)$stu['grade']) : '';
$stu_dob_fmt = '';
if ($stu_dob !== '') {
	$ts = strtotime($stu_dob);
	$stu_dob_fmt = $ts ? date('d M Y', $ts) : $stu_dob;
}
$has_student = ($stu_name !== '' || $stu_roll !== '' || $stu_dob_fmt !== '' || $stu_grade !== '');

$ship = (isset($ship_address) && is_object($ship_address)) ? $ship_address : null;
$home_addr_lines = array();
$home_addr_name = '';
$home_addr_phone = '';
if ($origin_key === 'home' && $ship) {
	$home_addr_name = isset($ship->name) ? trim((string)$ship->name) : '';
	$home_addr_phone = isset($ship->mobile_no) ? trim((string)$ship->mobile_no) : '';
	$line1 = isset($ship->address) ? trim((string)$ship->address) : '';
	$landmark = isset($ship->landmark) ? trim((string)$ship->landmark) : '';
	$city_bits = array_filter(array(
		isset($ship->city) ? trim((string)$ship->city) : '',
		isset($ship->state) ? trim((string)$ship->state) : '',
		isset($ship->pincode) ? trim((string)$ship->pincode) : '',
	));
	if ($line1 !== '') $home_addr_lines[] = $line1;
	if ($landmark !== '') $home_addr_lines[] = $landmark;
	if (!empty($city_bits)) $home_addr_lines[] = implode(', ', $city_bits);
}
$has_home_addr = ($origin_key === 'home' && (!empty($home_addr_lines) || $home_addr_name !== '' || $home_addr_phone !== ''));

if (!function_exists('pos_order_display_title')) {
	function pos_order_display_title($s) {
		$s = trim((string)$s);
		if ($s === '') return '';
		/* Slug-like names: c-m-international-school-cbse-class-1 */
		if (strpos($s, '-') !== false && strpos($s, ' ') === false) {
			$s = str_replace('-', ' ', $s);
		}
		$s = trim(preg_replace('/\s+/', ' ', $s));
		$keep = array('CBSE' => 1, 'ICSE' => 1, 'IGCSE' => 1, 'SSC' => 1, 'HSC' => 1, 'JEE' => 1, 'NEET' => 1, 'IIT' => 1, 'AND' => 1, 'OF' => 1);
		return preg_replace_callback('/[A-Za-z0-9][A-Za-z0-9\'’.]*/', function ($m) use ($keep) {
			$w = $m[0];
			$up = strtoupper($w);
			if (isset($keep[$up])) return $up;
			if (strlen($w) <= 3 && $w === $up) return $w;
			if (preg_match('/^[0-9]+$/', $w)) return $w;
			return strtoupper($w[0]) . strtolower(substr($w, 1));
		}, $s);
	}
}
if (!function_exists('pos_order_clean_bookset')) {
	function pos_order_clean_bookset($s) {
		$s = trim(preg_replace('/\s+/', ' ', (string)$s));
		$s = preg_replace('/\s*book\s*set\s*$/i', '', $s);
		$s = preg_replace('/^[-–—:,\s]+|[-–—:,\s]+$/u', '', $s);
		return $s !== '' ? $s : 'Bookset';
	}
}
if (!function_exists('pos_order_parse_pkg')) {
	function pos_order_parse_pkg($it) {
		$raw = isset($it->bookset_packages_json) ? $it->bookset_packages_json : '';
		if (is_string($raw) && $raw !== '') {
			$j = json_decode($raw, true);
			if (is_array($j)) return $j;
		}
		return null;
	}
}
if (!function_exists('pos_order_line_parts')) {
	function pos_order_line_parts($title) {
		$title = trim((string)$title);
		if ($title === '') return array('Item', '');
		if (preg_match('/^(.+?)\s+[—–-]\s+(.+)$/u', $title, $m)) {
			return array(trim($m[1]), trim($m[2]));
		}
		return array($title, '');
	}
}
if (!function_exists('pos_order_pkg_type')) {
	function pos_order_pkg_type($is_it) {
		$t = strtolower(trim((string)$is_it));
		if ($t === 'optional') {
			return array('Optional', 'is-opt');
		}
		if ($t === 'mandatory+optional' || $t === 'mandatory_optional' || $t === 'choice') {
			return array('Choice', 'is-mo');
		}
		return array('Mandatory', 'is-mand');
	}
}
if (!function_exists('pos_order_prod_card')) {
	function pos_order_prod_card($pr, $state = 'on') {
		$name = isset($pr['display_name']) ? (string)$pr['display_name'] : (isset($pr['product_name']) ? (string)$pr['product_name'] : 'Item');
		$qty = isset($pr['quantity']) ? (int)$pr['quantity'] : 1;
		$amt = isset($pr['total_price']) ? (float)$pr['total_price'] : ((isset($pr['unit_price']) ? (float)$pr['unit_price'] : 0) * max(1, $qty));
		$note = isset($pr['note']) ? trim((string)$pr['note']) : '';
		$state = in_array($state, array('on', 'off', 'later'), true) ? $state : 'on';
		$html = '<article class="pos-sum-pcard is-' . $state . '">';
		$html .= '<span class="pos-sum-pcard-ico" aria-hidden="true"><svg class="i"><use href="#pos-i-book"/></svg></span>';
		$html .= '<div class="pos-sum-pcard-main">';
		$html .= '<div class="pos-sum-pcard-row">';
		$html .= '<b class="pos-sum-pcard-n">' . htmlspecialchars(pos_order_display_title($name)) . '</b>';
		if ($state === 'on' && abs($amt) > 0.009) {
			$html .= '<span class="num pos-sum-pcard-amt">₹' . number_format($amt, 0) . '</span>';
		}
		$html .= '</div>';
		$meta = array();
		if ($qty > 1) $meta[] = '×' . $qty;
		if ($state === 'on' && abs($amt) > 0.009 && $qty > 1) {
			$meta[] = '₹' . number_format(isset($pr['unit_price']) ? (float)$pr['unit_price'] : ($amt / max(1, $qty)), 0) . ' each';
		}
		if (!empty($meta)) {
			$html .= '<span class="pos-sum-pcard-m">' . htmlspecialchars(implode(' · ', $meta)) . '</span>';
		}
		if ($note !== '') {
			$html .= '<em class="pos-sum-pcard-note">' . htmlspecialchars($note) . '</em>';
		}
		$html .= '</div></article>';
		return $html;
	}
}

/* Each selected package is stored as its own order row; group same bookset into one card. */
$display_lines = array();
$bookset_group_ix = array();
if (!empty($items)) {
	foreach ($items as $it) {
		$qty = (int)($it->product_qty ?? 1);
		$amt = (float)($it->total_price ?? $it->product_price ?? 0);
		$order_type = strtolower(trim((string)($it->order_type ?? '')));
		$pkg = pos_order_parse_pkg($it);
		$is_bookset = ($order_type === 'bookset') || !empty($pkg);
		if ($is_bookset) {
			$bookset_id = !empty($pkg['bookset_id']) ? (int)$pkg['bookset_id'] : 0;
			$bookset_name = !empty($pkg['bookset_name']) ? (string)$pkg['bookset_name'] : '';
			$packages = (!empty($pkg['packages']) && is_array($pkg['packages'])) ? $pkg['packages'] : array();
			if ($bookset_name === '') {
				$parts = pos_order_line_parts($it->product_title ?? 'Bookset');
				$bookset_name = $parts[0];
				if (empty($packages) && $parts[1] !== '') {
					$packages = array(array(
						'package_name' => $parts[1],
						'package_price' => $amt,
						'products' => array(),
					));
				}
			}
			$bookset_clean = pos_order_clean_bookset($bookset_name);
			$gid = $bookset_id > 0
				? ('id:' . $bookset_id)
				: ('nm:' . strtolower($bookset_clean));
			if (isset($bookset_group_ix[$gid])) {
				$ix = $bookset_group_ix[$gid];
				$display_lines[$ix]['amt'] += $amt;
				$display_lines[$ix]['qty'] = max((int)$display_lines[$ix]['qty'], $qty);
				foreach ($packages as $pk) {
					$display_lines[$ix]['packages'][] = $pk;
				}
			} else {
				$bookset_group_ix[$gid] = count($display_lines);
				$display_lines[] = array(
					'kind' => 'bookset',
					'bookset_name' => $bookset_clean,
					'amt' => $amt,
					'qty' => $qty,
					'packages' => $packages,
				);
			}
		} else {
			$display_lines[] = array(
				'kind' => 'prod',
				'title' => pos_order_display_title($it->product_title ?? 'Product'),
				'amt' => $amt,
				'qty' => $qty,
				'unit' => (float)($it->product_price ?? 0),
			);
		}
	}
}
$item_count = count($display_lines);

$delivery_status = $is_delivered ? 'Delivered' : ($is_cancelled ? 'Cancelled' : 'Pending');
$delivery_status_class = $is_delivered ? 'is-ok' : ($is_paid && !$is_cancelled ? 'is-warn' : '');
?>
<div class="pos-scroll">
	<header class="pos-top">
		<div class="pos-hr">
			<?php if ($just_placed): ?>
				<a href="<?php echo htmlspecialchars($sell_url); ?>" class="pos-back" aria-label="Back to sell">
					<svg class="i"><use href="#pos-i-back"/></svg> Sell
				</a>
			<?php else: ?>
				<a href="<?php echo base_url('pos-app/orders'); ?>" class="pos-back" aria-label="Back to orders">
					<svg class="i"><use href="#pos-i-back"/></svg> Orders
				</a>
			<?php endif; ?>
		</div>
	</header>

	<div class="pos-order-pad<?php echo ($just_placed || !empty($just_delivered) || !empty($is_delivered)) ? ' is-summary' : ''; ?>">
		<?php if ($just_placed || !empty($just_delivered)): ?>
			<section class="pos-sum-hero" role="status">
				<div class="pos-sum-hero-top">
					<span class="pos-sum-hero-ico" aria-hidden="true"><svg class="i"><use href="#pos-i-check"/></svg></span>
					<div class="pos-sum-hero-copy">
						<strong><?php echo !empty($just_delivered) ? 'Delivered' : 'Order placed'; ?></strong>
						<span>#<?php echo htmlspecialchars((string)$o->order_unique_id); ?><?php if ($show_invoice): ?> · <?php echo htmlspecialchars($invoice_no); ?><?php endif; ?></span>
					</div>
					<div class="pos-sum-hero-amt num">₹<?php echo number_format($payable, 0); ?></div>
				</div>
			</section>
		<?php endif; ?>

		<header class="pos-order-cust">
			<span class="pos-order-cust-ico" aria-hidden="true"><svg class="i"><use href="#pos-i-user"/></svg></span>
			<div class="pos-order-cust-body">
				<h1><?php echo htmlspecialchars($cust); ?></h1>
				<p class="pos-order-meta">
					<span>#<?php echo htmlspecialchars((string)$o->order_unique_id); ?></span><?php if ($show_invoice): ?><span class="pos-order-meta-sep" aria-hidden="true">·</span><span><?php echo htmlspecialchars($invoice_no); ?></span><?php endif; ?><?php if ($phone !== ''): ?><span class="pos-order-meta-sep" aria-hidden="true">·</span><span><?php echo htmlspecialchars($phone); ?></span><?php endif; ?>
				</p>
				<?php if (!empty($o->order_date)): ?>
					<p class="pos-order-when">
						<svg class="i" aria-hidden="true"><use href="#pos-i-cal"/></svg>
						<span><?php echo htmlspecialchars(date('d M Y, H:i', strtotime((string)$o->order_date))); ?></span>
					</p>
				<?php endif; ?>
			</div>
		</header>

		<section class="pos-sum-status" aria-label="Order status">
			<span class="pos-sum-tag <?php echo $is_paid ? 'is-ok' : 'is-warn'; ?>">
				<svg class="i"><use href="#pos-i-cash"/></svg>
				<?php echo $is_paid ? 'Paid' : 'Due'; ?><?php if ($is_paid && $pay_label !== '—'): ?> · <?php echo htmlspecialchars($pay_label); ?><?php elseif (!$is_paid): ?> · ₹<?php echo number_format($payable, 0); ?><?php endif; ?>
			</span>
			<span class="pos-sum-tag <?php echo htmlspecialchars($delivery_status_class); ?>">
				<svg class="i"><use href="#pos-i-hand"/></svg>
				<?php echo htmlspecialchars($delivery_status); ?><?php
					$del_extra = $is_delivered ? 'Handed over' : ($is_paid ? 'Ready to give' : 'After payment');
					if ($del_extra !== '' && strcasecmp($del_extra, $delivery_status) !== 0) {
						echo ' · ' . htmlspecialchars($del_extra);
					}
				?>
			</span>
			<span class="pos-sum-tag is-origin">
				<svg class="i"><use href="#<?php echo htmlspecialchars($origin_icon); ?>"/></svg>
				<?php echo htmlspecialchars($origin_label); ?><?php if ($origin_detail !== '' && strcasecmp($origin_detail, $origin_label) !== 0): ?> · <?php echo htmlspecialchars($origin_detail); ?><?php endif; ?>
			</span>
		</section>

		<?php if ($has_home_addr): ?>
			<section class="pos-order-ship" aria-label="Delivery address">
				<span class="pos-order-ship-ico" aria-hidden="true"><svg class="i"><use href="#pos-i-pin"/></svg></span>
				<div class="pos-order-ship-body">
					<em>Delivery address</em>
					<?php if ($home_addr_name !== '' || $home_addr_phone !== ''): ?>
						<strong class="pos-order-ship-who">
							<?php echo htmlspecialchars($home_addr_name !== '' ? $home_addr_name : 'Recipient'); ?>
							<?php if ($home_addr_phone !== ''): ?>
								<span>· <?php echo htmlspecialchars($home_addr_phone); ?></span>
							<?php endif; ?>
						</strong>
					<?php endif; ?>
					<?php if (!empty($home_addr_lines)): ?>
						<p class="pos-order-ship-lines"><?php echo nl2br(htmlspecialchars(implode("\n", $home_addr_lines))); ?></p>
					<?php else: ?>
						<p class="pos-order-ship-lines is-mute">Address not recorded</p>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ($has_student): ?>
			<section class="pos-order-student" aria-label="Student details">
				<div class="pos-order-student-hd">
					<svg class="i" aria-hidden="true"><use href="#pos-i-grad"/></svg>
					<span>Student Details</span>
				</div>
				<div class="pos-order-student-grid">
					<?php if ($stu_name !== ''): ?>
						<div class="pos-order-student-field">
							<span class="pos-order-student-fico" aria-hidden="true"><svg class="i"><use href="#pos-i-user"/></svg></span>
							<div>
								<em>Student Name</em>
								<strong><?php echo htmlspecialchars($stu_name); ?></strong>
							</div>
						</div>
					<?php endif; ?>
					<?php if ($stu_grade !== ''): ?>
						<div class="pos-order-student-field">
							<span class="pos-order-student-fico" aria-hidden="true"><svg class="i"><use href="#pos-i-layers"/></svg></span>
							<div>
								<em>Class</em>
								<strong><?php echo htmlspecialchars($stu_grade); ?></strong>
							</div>
						</div>
					<?php endif; ?>
					<?php if ($stu_roll !== ''): ?>
						<div class="pos-order-student-field">
							<span class="pos-order-student-fico" aria-hidden="true"><svg class="i"><use href="#pos-i-hash"/></svg></span>
							<div>
								<em>Roll Number</em>
								<strong><?php echo htmlspecialchars($stu_roll); ?></strong>
							</div>
						</div>
					<?php endif; ?>
					<?php if ($stu_dob_fmt !== ''): ?>
						<div class="pos-order-student-field">
							<span class="pos-order-student-fico" aria-hidden="true"><svg class="i"><use href="#pos-i-cal"/></svg></span>
							<div>
								<em>Date of Birth</em>
								<strong><?php echo htmlspecialchars($stu_dob_fmt); ?></strong>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<section class="pos-sum-items">
			<div class="pos-sum-items-hd">
				<div class="pos-sum-items-title">
					<svg class="i" aria-hidden="true"><use href="#pos-i-box"/></svg>
					<span>Order Items</span>
				</div>
				<span class="pos-sum-items-count"><?php echo (int)$item_count; ?> Item<?php echo ((int)$item_count === 1) ? '' : 's'; ?></span>
			</div>
			<div class="pos-sum-lines">
				<?php if (empty($display_lines)): ?>
					<div class="pos-sell-empty"><b>No line items</b></div>
				<?php else: ?>
					<?php foreach ($display_lines as $line):
						if ($line['kind'] === 'bookset'):
							$amt = (float)$line['amt'];
							$packages = is_array($line['packages']) ? $line['packages'] : array();
							$bookset_clean = (string)$line['bookset_name'];
					?>
						<article class="pos-co-li is-set">
							<div class="pos-co-li-hd">
								<div class="pos-co-li-top">
									<div class="pos-co-li-name">
										<span class="pos-co-kind is-bookset">Bookset</span>
										<b class="pos-co-li-title"><?php echo htmlspecialchars(pos_order_display_title($bookset_clean)); ?></b>
									</div>
									<span class="num pos-co-li-amt">₹<?php echo number_format($amt, 0); ?></span>
								</div>
							</div>
							<?php if (!empty($packages)): ?>
								<div class="pos-sum-pkgs">
									<?php
									$all_removed = array();
									$all_later = array();
									foreach ($packages as $pk):
										$pk_name = isset($pk['package_name']) ? (string)$pk['package_name'] : 'Package';
										$pk_price = isset($pk['package_offer_price']) ? (float)$pk['package_offer_price'] : (isset($pk['package_price']) ? (float)$pk['package_price'] : 0);
										$products = (!empty($pk['products']) && is_array($pk['products'])) ? $pk['products'] : array();
										$removed = (!empty($pk['removed_products']) && is_array($pk['removed_products'])) ? $pk['removed_products'] : array();
										$later_prods = (!empty($pk['deliver_later_products']) && is_array($pk['deliver_later_products'])) ? $pk['deliver_later_products'] : array();
										if (!empty($removed)) $all_removed = array_merge($all_removed, $removed);
										$later_ids = array();
										foreach ($later_prods as $lp) {
											$key = isset($lp['erp_product_id']) && (int)$lp['erp_product_id'] > 0
												? ('e' . (int)$lp['erp_product_id'])
												: ('p' . (int)(isset($lp['product_id']) ? $lp['product_id'] : 0));
											$later_ids[$key] = true;
										}
										$has_comps = !empty($products) || !empty($removed);
										$unit_later = !$has_comps && !empty($later_prods);
										if (!empty($later_prods) && !$unit_later) {
											$all_later = array_merge($all_later, $later_prods);
										}
										$included = array();
										if ($has_comps) {
											foreach ($products as $pr) {
												$lk = isset($pr['erp_product_id']) && (int)$pr['erp_product_id'] > 0
													? ('e' . (int)$pr['erp_product_id'])
													: ('p' . (int)(isset($pr['product_id']) ? $pr['product_id'] : 0));
												if (empty($later_ids[$lk])) $included[] = $pr;
											}
										}
										if (empty($included) && !$unit_later) continue;
										$pk_type = pos_order_pkg_type(isset($pk['is_it']) ? $pk['is_it'] : 'mandatory');
									?>
										<section class="pos-sum-pkg<?php echo $unit_later ? ' is-later' : ''; ?>">
											<button type="button" class="pos-sum-pkg-hd" aria-expanded="false">
												<div class="pos-sum-pkg-hd-t">
													<span class="pos-sum-pkg-ico" aria-hidden="true"><svg class="i"><use href="#pos-i-layers"/></svg></span>
													<span class="pos-sum-pkg-copy">
														<span class="pos-sum-pkg-lab">Package: <b><?php echo htmlspecialchars(pos_order_display_title($pk_name)); ?></b></span>
														<span class="pos-sum-pkg-meta">
															<span class="pos-co-pill <?php echo $pk_type[1]; ?>"><?php echo htmlspecialchars($pk_type[0]); ?></span>
															<?php if ($unit_later): ?><span class="pos-co-pill is-later">Deliver later</span><?php endif; ?>
														</span>
													</span>
												</div>
												<span class="pos-sum-pkg-hd-r">
													<span class="num pos-sum-pkg-amt">₹<?php echo number_format($pk_price, 0); ?></span>
													<svg class="pos-sum-chev i" aria-hidden="true"><use href="#pos-i-down"/></svg>
												</span>
											</button>
											<div class="pos-sum-pkg-body" hidden>
												<?php if (!empty($included)): ?>
													<div class="pos-sum-pcards">
														<?php foreach ($included as $pr) echo pos_order_prod_card($pr, 'on'); ?>
													</div>
												<?php endif; ?>
											</div>
										</section>
									<?php endforeach; ?>

									<?php if (!empty($all_removed)): ?>
										<section class="pos-sum-pkg is-off">
											<button type="button" class="pos-sum-pkg-hd" aria-expanded="false">
												<div class="pos-sum-pkg-hd-t">
													<span class="pos-sum-pkg-ico" aria-hidden="true"><svg class="i"><use href="#pos-i-book"/></svg></span>
													<span class="pos-sum-pkg-copy">
														<span class="pos-sum-pkg-lab">Unselected <b>(<?php echo count($all_removed); ?>)</b></span>
													</span>
												</div>
												<span class="pos-sum-pkg-hd-r">
													<svg class="pos-sum-chev i" aria-hidden="true"><use href="#pos-i-down"/></svg>
												</span>
											</button>
											<div class="pos-sum-pkg-body" hidden>
												<div class="pos-sum-pcards">
													<?php foreach ($all_removed as $pr) echo pos_order_prod_card($pr, 'off'); ?>
												</div>
											</div>
										</section>
									<?php endif; ?>

									<?php
									$later_items = array();
									foreach ($all_later as $lp) {
										$ptype = isset($lp['product_type']) ? strtolower((string)$lp['product_type']) : '';
										if ($ptype === 'package') continue;
										$has_name = !empty($lp['display_name']) || !empty($lp['product_name']) || !empty($lp['name']) || !empty($lp['title']);
										if ($has_name) $later_items[] = $lp;
									}
									?>
									<?php if (!empty($later_items)): ?>
										<section class="pos-sum-pkg is-later">
											<button type="button" class="pos-sum-pkg-hd" aria-expanded="false">
												<div class="pos-sum-pkg-hd-t">
													<span class="pos-sum-pkg-ico" aria-hidden="true"><svg class="i"><use href="#pos-i-clock"/></svg></span>
													<span class="pos-sum-pkg-copy">
														<span class="pos-sum-pkg-lab">Deliver later <b>(<?php echo count($later_items); ?>)</b></span>
													</span>
												</div>
												<span class="pos-sum-pkg-hd-r">
													<svg class="pos-sum-chev i" aria-hidden="true"><use href="#pos-i-down"/></svg>
												</span>
											</button>
											<div class="pos-sum-pkg-body" hidden>
												<div class="pos-sum-pcards">
													<?php foreach ($later_items as $pr) echo pos_order_prod_card($pr, 'later'); ?>
												</div>
											</div>
										</section>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</article>
					<?php else:
						$qty = (int)$line['qty'];
						$amt = (float)$line['amt'];
						$title = (string)$line['title'];
						$unit = (float)$line['unit'];
					?>
						<article class="pos-co-li is-prod">
							<div class="t">
								<div class="pos-co-li-kicker">
									<span class="pos-co-kind is-product"><svg class="i" aria-hidden="true"><use href="#pos-i-book"/></svg> Product</span>
									<span class="num pos-co-li-amt">₹<?php echo number_format($amt, 0); ?></span>
								</div>
								<div class="a"><span><?php echo htmlspecialchars($title); ?></span></div>
								<div class="b"><div>×<?php echo $qty; ?><?php if ($qty > 1): ?> · ₹<?php echo number_format($unit, 0); ?> each<?php endif; ?></div></div>
							</div>
						</article>
					<?php endif; endforeach; ?>
				<?php endif; ?>
			</div>
			<?php if ($show_delivery_line): ?>
				<div class="pos-order-shipfee">
					<span class="pos-order-shipfee-l">
						<svg class="i" aria-hidden="true"><use href="#pos-i-truck"/></svg>
						Delivery
					</span>
					<strong class="num">₹<?php echo number_format($delivery_charge, 2); ?></strong>
				</div>
			<?php endif; ?>
			<div class="pos-order-total">
				<span>Total</span>
				<strong class="num">₹<?php echo number_format($payable, 2); ?></strong>
			</div>
		</section>

		<?php if (!$just_placed): ?>
		<section class="pos-timeline-card" id="posTimelineCard">
			<button type="button" class="pos-timeline-toggle" id="posTimelineToggle" aria-expanded="false" aria-controls="posAppTimeline">
				<span class="pos-timeline-toggle-l">
					<span class="pos-timeline-toggle-ico" aria-hidden="true"><svg class="i"><use href="#pos-i-clock"/></svg></span>
					<span class="pos-timeline-toggle-copy">
						<strong>Timeline</strong>
						<em>Order activity</em>
					</span>
				</span>
				<svg class="pos-timeline-chev i" aria-hidden="true"><use href="#pos-i-down"/></svg>
			</button>
			<div class="pos-timeline" id="posAppTimeline" hidden></div>
		</section>
		<?php endif; ?>

		<aside class="pos-order-actions is-focus" id="posOrderActions">
			<?php if ($is_cancelled): ?>
				<p class="pos-order-actions-note">This order is cancelled.</p>
				<a class="pos-btn" href="<?php echo htmlspecialchars($sell_url); ?>">
					<svg class="i"><use href="#pos-i-plus"/></svg>
					Start new order
				</a>
			<?php else: ?>
				<?php if (!empty($can_mark_payment) || !empty($can_mark_delivered)): ?>
					<div class="pos-order-actions-primary">
						<?php if (!empty($can_mark_payment)): ?>
							<a class="pos-btn" href="<?php echo htmlspecialchars($collect_url); ?>">
								<svg class="i"><use href="#pos-i-cash"/></svg>
								Mark payment · ₹<?php echo number_format($payable, 0); ?>
							</a>
						<?php endif; ?>
						<?php if (!empty($can_mark_delivered)): ?>
							<button type="button" class="pos-btn ok" id="posAppMarkDelivered">
								<svg class="i"><use href="#pos-i-hand"/></svg>
								Mark delivery
							</button>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ($can_print || !empty($can_edit) || !empty($can_reverse_delivery) || !empty($can_reverse_payment)): ?>
					<div class="pos-order-actions-sec">
						<?php if ($can_print): ?>
							<button type="button" class="pos-order-act" id="posAppPrintBtn">
								<svg class="i"><use href="#pos-i-print"/></svg>
								<span>Print</span>
							</button>
						<?php endif; ?>
						<?php if (!empty($can_edit)): ?>
							<a class="pos-order-act" href="<?php echo htmlspecialchars($edit_url); ?>">
								<svg class="i"><use href="#pos-i-edit"/></svg>
								<span>Edit</span>
							</a>
						<?php endif; ?>
						<?php if (!empty($can_reverse_delivery)): ?>
							<button type="button" class="pos-order-act is-rev" id="posAppReverseDelivery">
								<svg class="i"><use href="#pos-i-back"/></svg>
								<span>Undo delivery</span>
							</button>
						<?php endif; ?>
						<?php if (!empty($can_reverse_payment)): ?>
							<button type="button" class="pos-order-act is-rev" id="posAppReversePayment">
								<svg class="i"><use href="#pos-i-cash"/></svg>
								<span>Undo payment</span>
							</button>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		</aside>
	</div>
</div>

<!-- Deliver confirm sheet -->
<div class="pos-sheet-veil" id="posDeliverVeil"></div>
<div class="pos-sheet pos-order-sheet" id="posDeliverSheet" role="dialog" aria-modal="true" aria-labelledby="posDeliverTitle">
	<h2 id="posDeliverTitle">Deliver this order?</h2>
	<p class="pos-order-sheet-copy">Order <strong>#<?php echo htmlspecialchars((string)$o->order_unique_id); ?></strong>
		<?php if ($stall_name !== '' || $origin_detail !== ''): ?>
			· <?php echo htmlspecialchars($stall_name !== '' ? $stall_name : $origin_detail); ?>
		<?php endif; ?>
	</p>
	<p class="pos-order-sheet-hint">Logs who delivered and when. Stock is taken from the stall or warehouse when required.</p>
	<div class="pos-order-sheet-acts">
		<button type="button" class="pos-btn ok" id="posDeliverAndPrint">
			<svg class="i"><use href="#pos-i-print"/></svg>
			Deliver &amp; print
		</button>
		<button type="button" class="pos-btn" id="posDeliverOnly">
			<svg class="i"><use href="#pos-i-hand"/></svg>
			Just deliver
		</button>
		<button type="button" class="pos-btn lite" id="posDeliverCancel">Cancel</button>
	</div>
</div>

<!-- Reverse delivery sheet -->
<div class="pos-sheet-veil" id="posRevDelVeil"></div>
<div class="pos-sheet pos-order-sheet" id="posRevDelSheet" role="dialog" aria-modal="true" aria-labelledby="posRevDelTitle">
	<h2 id="posRevDelTitle">Undo delivery?</h2>
	<p class="pos-order-sheet-copy">Order <strong>#<?php echo htmlspecialchars((string)$o->order_unique_id); ?></strong></p>
	<p class="pos-order-sheet-hint">Order stays paid and goes back to pending delivery. This is logged on the timeline.</p>
	<div class="pos-order-sheet-acts">
		<button type="button" class="pos-btn" id="posRevDelConfirm">
			<svg class="i"><use href="#pos-i-back"/></svg>
			Undo delivery
		</button>
		<button type="button" class="pos-btn lite" id="posRevDelCancel">Cancel</button>
	</div>
</div>

<!-- Reverse payment sheet -->
<div class="pos-sheet-veil" id="posRevPayVeil"></div>
<div class="pos-sheet pos-order-sheet" id="posRevPaySheet" role="dialog" aria-modal="true" aria-labelledby="posRevPayTitle">
	<h2 id="posRevPayTitle">Undo payment?</h2>
	<p class="pos-order-sheet-copy">Order <strong>#<?php echo htmlspecialchars((string)$o->order_unique_id); ?></strong> · ₹<?php echo number_format($payable, 0); ?></p>
	<p class="pos-order-sheet-hint">Order becomes unpaid again. Delivery must already be undone. This is logged on the timeline.</p>
	<div class="pos-order-sheet-acts">
		<button type="button" class="pos-btn" id="posRevPayConfirm">
			<svg class="i"><use href="#pos-i-cash"/></svg>
			Undo payment
		</button>
		<button type="button" class="pos-btn lite" id="posRevPayCancel">Cancel</button>
	</div>
</div>

<!-- In-app print sheet -->
<div class="pos-sheet-veil" id="posPrintVeil"></div>
<div class="pos-sheet pos-print-sheet" id="posPrintSheet" role="dialog" aria-modal="true" aria-labelledby="posPrintTitle">
	<div class="pos-print-sheet-hd">
		<h2 id="posPrintTitle">Invoice</h2>
		<button type="button" class="pos-ib" id="posPrintClose" aria-label="Close">
			<svg class="i"><use href="#pos-i-x"/></svg>
		</button>
	</div>
	<div class="pos-print-frame-wrap">
		<iframe id="posPrintFrame" title="Invoice" src="about:blank"></iframe>
	</div>
	<div class="pos-print-sheet-ft">
		<button type="button" class="pos-btn" id="posPrintDo">
			<svg class="i"><use href="#pos-i-print"/></svg>
			Print
		</button>
		<button type="button" class="pos-btn lite" id="posPrintDone">Done</button>
		<button type="button" class="pos-btn lite" id="posPrintChange" style="display:none; grid-column:1 / -1;">Change printer</button>
	</div>
</div>

<script>
(function () {
	var timelineUrl = <?php echo json_encode($timeline_url); ?>;
	var deliverUrl = <?php echo json_encode($deliver_url); ?>;
	var revertDeliveryUrl = <?php echo json_encode(isset($revert_delivery_url) ? $revert_delivery_url : ''); ?>;
	var revertPaymentUrl = <?php echo json_encode(isset($revert_payment_url) ? $revert_payment_url : ''); ?>;
	var invoiceUrl = <?php echo json_encode(isset($invoice_url) ? $invoice_url : ''); ?>;
	var orderId = <?php echo json_encode((string)$o->order_unique_id); ?>;
	var warehouseId = <?php echo (int)(isset($deliver_warehouse_id) ? $deliver_warehouse_id : 0); ?>;
	var justDelivered = <?php echo !empty($just_delivered) ? 'true' : 'false'; ?>;

	var el = document.getElementById('posAppTimeline');
	var toggle = document.getElementById('posTimelineToggle');
	var timelineLoaded = false;
	function loadTimeline() {
		if (!el || timelineLoaded) return;
		timelineLoaded = true;
		el.innerHTML = '<p class="pos-timeline-empty">Loading…</p>';
		fetch(timelineUrl, { credentials: 'same-origin' })
			.then(function (r) { return r.text(); })
			.then(function (html) { el.innerHTML = html || '<p class="pos-timeline-empty">No timeline yet.</p>'; })
			.catch(function () { el.innerHTML = '<p class="pos-timeline-empty">Could not load timeline.</p>'; });
	}
	if (toggle && el) {
		toggle.addEventListener('click', function () {
			var open = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
			el.hidden = open;
			var card = document.getElementById('posTimelineCard');
			if (card) card.classList.toggle('is-open', !open);
			if (!open) loadTimeline();
		});
	}

	document.addEventListener('click', function (e) {
		var pkgBtn = e.target && e.target.closest ? e.target.closest('.pos-sum-pkg-hd') : null;
		if (pkgBtn) {
			var pkg = pkgBtn.closest('.pos-sum-pkg');
			var body = pkg ? pkg.querySelector('.pos-sum-pkg-body') : null;
			if (!pkg || !body) return;
			var open = pkgBtn.getAttribute('aria-expanded') === 'true';
			pkgBtn.setAttribute('aria-expanded', open ? 'false' : 'true');
			pkg.classList.toggle('is-open', !open);
			body.hidden = open;
			return;
		}
		var blockBtn = e.target && e.target.closest ? e.target.closest('.pos-sum-pblock-h') : null;
		if (blockBtn) {
			var block = blockBtn.closest('.pos-sum-pblock');
			var cards = block ? block.querySelector('.pos-sum-pcards') : null;
			if (!block || !cards) return;
			var openBlock = blockBtn.getAttribute('aria-expanded') === 'true';
			blockBtn.setAttribute('aria-expanded', openBlock ? 'false' : 'true');
			block.classList.toggle('is-open', !openBlock);
			cards.hidden = openBlock;
		}
	});

	function openSheet(veilId, sheetId) {
		var v = document.getElementById(veilId);
		var s = document.getElementById(sheetId);
		if (v) v.classList.add('open');
		if (s) s.classList.add('open');
	}
	function closeSheet(veilId, sheetId) {
		var v = document.getElementById(veilId);
		var s = document.getElementById(sheetId);
		if (v) v.classList.remove('open');
		if (s) s.classList.remove('open');
	}

	var appUa = navigator.userAgent || '';
	var inAndroidApp = /WebworkPOS\//.test(appUa) || /;\s*wv\)/i.test(appUa);
	var nativePrint = (window.WebworkPrint && typeof window.WebworkPrint.print === 'function') ? window.WebworkPrint : null;

	/* Android app prints on a 3-inch (80mm) thermal roll, so it always uses the 80mm template. */
	function printableInvoiceUrl() {
		if (!invoiceUrl || !inAndroidApp) return invoiceUrl;
		var abs = new URL(invoiceUrl, window.location.href);
		abs.searchParams.set('template', 'tax_invoice_80mm');
		abs.searchParams.set('mono', '1');
		return abs.toString();
	}

	function openPrint() {
		var frame = document.getElementById('posPrintFrame');
		if (frame && invoiceUrl) frame.src = printableInvoiceUrl();
		openSheet('posPrintVeil', 'posPrintSheet');
	}
	function closePrint() {
		closeSheet('posPrintVeil', 'posPrintSheet');
		var frame = document.getElementById('posPrintFrame');
		if (frame) frame.src = 'about:blank';
	}
	function doBrowserPrint() {
		if (nativePrint) {
			nativePrint.print(printableInvoiceUrl(), 'Invoice ' + orderId);
			return;
		}
		if (inAndroidApp) {
			alert('Printing needs the latest Web Work POS app. Please update the app, then try again.');
			return;
		}
		var frame = document.getElementById('posPrintFrame');
		try {
			if (frame && frame.contentWindow) frame.contentWindow.focus();
			if (frame && frame.contentWindow) frame.contentWindow.print();
		} catch (e) {
			window.open(invoiceUrl, '_blank');
		}
	}

	var printBtn = document.getElementById('posAppPrintBtn');
	if (printBtn) printBtn.addEventListener('click', openPrint);
	var printClose = document.getElementById('posPrintClose');
	var printDone = document.getElementById('posPrintDone');
	var printDo = document.getElementById('posPrintDo');
	var printVeil = document.getElementById('posPrintVeil');
	var printChange = document.getElementById('posPrintChange');
	if (printChange && nativePrint && typeof nativePrint.choosePrinter === 'function') {
		printChange.style.display = '';
		printChange.addEventListener('click', function () { nativePrint.choosePrinter(); });
	}
	if (printClose) printClose.addEventListener('click', closePrint);
	if (printDone) printDone.addEventListener('click', closePrint);
	if (printDo) printDo.addEventListener('click', doBrowserPrint);
	if (printVeil) printVeil.addEventListener('click', closePrint);

	if (justDelivered && invoiceUrl) {
		/* After deliver & print path, ?delivered=1&print=1 opens print sheet */
		try {
			var q = new URLSearchParams(window.location.search || '');
			if (q.get('print') === '1') {
				openPrint();
				q.delete('print');
				var clean = window.location.pathname + (q.toString() ? ('?' + q.toString()) : '');
				if (window.history && window.history.replaceState) {
					window.history.replaceState({}, '', clean);
				}
			}
		} catch (e) {}
	}

	function markDelivered(thenPrint) {
		var body = 'order_unique_id=' + encodeURIComponent(orderId)
			+ '&via_scan=1&source=pos_app'
			+ '&warehouse_id=' + encodeURIComponent(String(warehouseId || 0));
		return fetch(deliverUrl, {
			method: 'POST',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
			body: body,
			credentials: 'same-origin'
		}).then(function (r) { return r.json(); }).then(function (res) {
			if (res && String(res.status) === '200') {
				var u = new URL(window.location.href);
				u.searchParams.delete('placed');
				u.searchParams.set('delivered', '1');
				if (thenPrint) u.searchParams.set('print', '1');
				else u.searchParams.delete('print');
				window.location.href = u.toString();
				return true;
			}
			alert((res && res.message) ? res.message : 'Could not mark delivered.');
			return false;
		}).catch(function () {
			alert('Network error.');
			return false;
		});
	}

	var deliverBtn = document.getElementById('posAppMarkDelivered');
	var deliverVeil = document.getElementById('posDeliverVeil');
	var deliverCancel = document.getElementById('posDeliverCancel');
	var deliverOnly = document.getElementById('posDeliverOnly');
	var deliverAndPrint = document.getElementById('posDeliverAndPrint');
	function closeDeliver() { closeSheet('posDeliverVeil', 'posDeliverSheet'); }
	if (deliverBtn) {
		deliverBtn.addEventListener('click', function () {
			openSheet('posDeliverVeil', 'posDeliverSheet');
		});
	}
	if (deliverVeil) deliverVeil.addEventListener('click', closeDeliver);
	if (deliverCancel) deliverCancel.addEventListener('click', closeDeliver);
	if (deliverOnly) {
		deliverOnly.addEventListener('click', function () {
			deliverOnly.disabled = true;
			deliverAndPrint.disabled = true;
			deliverOnly.textContent = 'Delivering…';
			markDelivered(false);
		});
	}
	if (deliverAndPrint) {
		deliverAndPrint.addEventListener('click', function () {
			deliverOnly.disabled = true;
			deliverAndPrint.disabled = true;
			deliverAndPrint.textContent = 'Delivering…';
			markDelivered(true);
		});
	}

	function postRevert(url, okMsg) {
		if (!url) {
			alert('Reverse action is not configured.');
			return Promise.resolve(false);
		}
		return fetch(url, {
			method: 'POST',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
			body: 'order_unique_id=' + encodeURIComponent(orderId),
			credentials: 'same-origin',
			redirect: 'follow'
		}).then(function (r) {
			return r.text().then(function (txt) {
				var res = null;
				try { res = JSON.parse(txt); } catch (e) { res = null; }
				if (!res) {
					alert((r.status === 403 || /permission|access denied/i.test(txt))
						? 'No permission to reverse this order.'
						: ('Could not reverse (HTTP ' + r.status + ').'));
					return false;
				}
				if (String(res.status) === '200') {
					var u = new URL(window.location.href);
					u.searchParams.delete('placed');
					u.searchParams.delete('delivered');
					u.searchParams.delete('print');
					window.location.href = u.pathname + (u.search || '');
					return true;
				}
				alert(res.message || okMsg || 'Could not reverse.');
				return false;
			});
		}).catch(function () {
			alert('Network error. Check your connection and try again.');
			return false;
		});
	}

	var revDel = document.getElementById('posAppReverseDelivery');
	var revDelVeil = document.getElementById('posRevDelVeil');
	var revDelCancel = document.getElementById('posRevDelCancel');
	var revDelConfirm = document.getElementById('posRevDelConfirm');
	function closeRevDel() { closeSheet('posRevDelVeil', 'posRevDelSheet'); }
	if (revDel) revDel.addEventListener('click', function () { openSheet('posRevDelVeil', 'posRevDelSheet'); });
	if (revDelVeil) revDelVeil.addEventListener('click', closeRevDel);
	if (revDelCancel) revDelCancel.addEventListener('click', closeRevDel);
	if (revDelConfirm) {
		revDelConfirm.addEventListener('click', function () {
			revDelConfirm.disabled = true;
			revDelConfirm.textContent = 'Undoing…';
			postRevert(revertDeliveryUrl).then(function (ok) {
				if (!ok) {
					revDelConfirm.disabled = false;
					revDelConfirm.innerHTML = '<svg class="i"><use href="#pos-i-back"/></svg> Undo delivery';
				}
			});
		});
	}

	var revPay = document.getElementById('posAppReversePayment');
	var revPayVeil = document.getElementById('posRevPayVeil');
	var revPayCancel = document.getElementById('posRevPayCancel');
	var revPayConfirm = document.getElementById('posRevPayConfirm');
	function closeRevPay() { closeSheet('posRevPayVeil', 'posRevPaySheet'); }
	if (revPay) revPay.addEventListener('click', function () { openSheet('posRevPayVeil', 'posRevPaySheet'); });
	if (revPayVeil) revPayVeil.addEventListener('click', closeRevPay);
	if (revPayCancel) revPayCancel.addEventListener('click', closeRevPay);
	if (revPayConfirm) {
		revPayConfirm.addEventListener('click', function () {
			revPayConfirm.disabled = true;
			revPayConfirm.textContent = 'Undoing…';
			postRevert(revertPaymentUrl).then(function (ok) {
				if (!ok) {
					revPayConfirm.disabled = false;
					revPayConfirm.innerHTML = '<svg class="i"><use href="#pos-i-cash"/></svg> Undo payment';
				}
			});
		});
	}
})();
</script>
