<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$template = (isset($template) && is_array($template)) ? $template : array();
$fields = isset($template['fields']) && is_array($template['fields']) ? $template['fields'] : array();
$feature_ctx = (isset($feature_ctx) && is_array($feature_ctx)) ? $feature_ctx : array('school' => true, 'student' => true);
$show = function ($key) use ($fields, $feature_ctx) {
	if (empty($fields[$key])) {
		return false;
	}
	if ($key === 'school' && empty($feature_ctx['school'])) {
		return false;
	}
	if ($key === 'student' && empty($feature_ctx['student'])) {
		return false;
	}
	return true;
};
$page_size = isset($template['page_size']) ? strtolower($template['page_size']) : 'a4';
$preset = isset($template['preset_key']) ? strtolower($template['preset_key']) : 'classic';
$company = isset($company) && is_array($company) ? $company : array();
$order = isset($order) && is_array($order) ? $order : array();
$items = isset($items) && is_array($items) ? $items : array();
$shipping = isset($shipping) && is_array($shipping) ? $shipping : array();
$is_preview = !empty($is_preview);
$auto_print = !empty($auto_print);
$cc_raw = !empty($order['currency_code']) ? trim((string) $order['currency_code']) : '₹';
$cc = (strtoupper($cc_raw) === 'INR' || $cc_raw === '') ? '₹' : $cc_raw;
$fmt = function ($n) use ($cc) {
	return $cc . number_format((float) $n, 2);
};
$order_no = isset($order['order_unique_id']) ? (string) $order['order_unique_id'] : '-';
$pay_method = isset($order['payment_method']) ? trim((string) $order['payment_method']) : '';
$pay_status = isset($order['payment_status']) ? trim((string) $order['payment_status']) : '';
$pay_method_l = strtolower($pay_method);
$pay_status_l = strtolower($pay_status);
$pay_status_label = $pay_status !== '' ? ucwords(str_replace('_', ' ', $pay_status)) : '';
if ($pay_method_l === 'pending' || $pay_status_l === 'pending') {
	$pay_method = 'Payment Pending';
	$pay_status_label = '';
} elseif ($pay_method !== '') {
	$pay_method = ucwords(str_replace('_', ' ', $pay_method));
}
$clean_item_title = function ($raw) {
	$t = trim((string) $raw);
	$t = preg_replace('/\s*\((with|without)\s+products\)\s*/iu', ' ', $t);
	$t = preg_replace('/\s+/u', ' ', $t);
	return trim($t);
};
$page_w = array('a4' => '210mm', 'a5' => '148mm', '80mm' => '80mm', '58mm' => '58mm');
$width = isset($page_w[$page_size]) ? $page_w[$page_size] : '210mm';
$thermal = in_array($page_size, array('80mm', '58mm'), true);
$company_phone = !empty($company['phone']) ? trim((string) $company['phone']) : '';
$company_email = !empty($company['email']) ? trim((string) $company['email']) : '';
$raw_address = isset($company['address']) ? trim((string) $company['address']) : '';
// Normalize address into tidy lines (keep existing breaks; collapse excess whitespace)
$addr_lines = array();
if ($raw_address !== '') {
	$parts = preg_split('/\r\n|\r|\n+/', $raw_address);
	foreach ($parts as $part) {
		$part = trim(preg_replace('/\s+/', ' ', $part));
		if ($part === '') {
			continue;
		}
		// Pull email out of address block if embedded
		if ($company_email === '' && preg_match('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $part, $em)) {
			$company_email = $em[0];
			$part = trim(str_replace($em[0], '', $part), " \t,-");
		}
		if ($part !== '') {
			$addr_lines[] = $part;
		}
	}
}
$pincode = !empty($company['pincode']) ? trim((string) $company['pincode']) : '';
if ($pincode !== '') {
	$last = !empty($addr_lines) ? $addr_lines[count($addr_lines) - 1] : '';
	if ($last === '' || strpos($last, $pincode) === false) {
		$addr_lines[] = $pincode;
	}
}
$addr_line = implode(', ', $addr_lines);
$customer_name = isset($order['user_name']) && $order['user_name'] !== '' ? $order['user_name'] : (isset($shipping['name']) ? $shipping['name'] : '-');
$customer_phone = !empty($order['user_phone']) ? $order['user_phone'] : (isset($shipping['mobile_no']) ? $shipping['mobile_no'] : '');
$ship_addr = isset($shipping['address']) ? trim((string) $shipping['address']) : '';
$ship_addr_l = strtolower($ship_addr);
if ($ship_addr === '' || in_array($ship_addr_l, array('store pickup', 'counter sale', 'deliver at school', 'pickup', 'collect at store'), true)) {
	$ship_addr = '';
}
$ship_bits = array_filter(array(
	$ship_addr,
	isset($shipping['city']) ? $shipping['city'] : '',
	isset($shipping['state']) ? $shipping['state'] : '',
	isset($shipping['pincode']) ? $shipping['pincode'] : '',
));
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $is_preview ? 'Invoice Preview' : 'Invoice'; ?> — <?php echo htmlspecialchars($order_no); ?></title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
	<style>
		:root {
			--ink: #111827;
			--muted: #6b7280;
			--line: #e5e7eb;
			--line-strong: #d1d5db;
			--soft: #f9fafb;
			--font: 'IBM Plex Sans', 'Segoe UI', sans-serif;
			--fs: <?php echo $thermal ? '11px' : '12.5px'; ?>;
			--fs-sm: <?php echo $thermal ? '10px' : '11px'; ?>;
			--fs-label: <?php echo $thermal ? '9px' : '10px'; ?>;
			--space: <?php echo $thermal ? '10px' : '14px'; ?>;
		}
		* { box-sizing: border-box; }
		body {
			margin: 0;
			padding: <?php echo $is_preview ? '28px 16px' : '0'; ?>;
			background: <?php echo $is_preview ? '#edf0f4' : '#fff'; ?>;
			color: var(--ink);
			font-family: var(--font);
			font-size: var(--fs);
			font-weight: 400;
			line-height: 1.45;
			-webkit-font-smoothing: antialiased;
			font-variant-numeric: tabular-nums;
		}
		.toolbar {
			width: <?php echo $width; ?>;
			max-width: 100%;
			margin: 0 auto 12px;
			display: flex;
			gap: 8px;
			justify-content: flex-end;
		}
		.toolbar button {
			border: 1px solid var(--line-strong);
			background: #fff;
			border-radius: 8px;
			padding: 8px 14px;
			font: 600 13px/1.2 var(--font);
			color: var(--ink);
			cursor: pointer;
		}
		.toolbar button.primary { background: var(--ink); color: #fff; border-color: var(--ink); }
		.sheet {
			width: <?php echo $width; ?>;
			max-width: 100%;
			margin: 0 auto;
			background: #fff;
			padding: <?php echo $thermal ? '10px 8px' : '26px 28px'; ?>;
			<?php if ($is_preview): ?>
			box-shadow: 0 10px 28px rgba(17, 24, 39, 0.08);
			border-radius: 8px;
			<?php endif; ?>
		}

		.label {
			margin: 0 0 3px;
			font-size: var(--fs-label);
			font-weight: 600;
			letter-spacing: 0.06em;
			text-transform: uppercase;
			color: var(--muted);
			line-height: 1.3;
		}
		.muted { color: var(--muted); }
		.small { font-size: var(--fs-sm); line-height: 1.45; }

		.brand-row {
			display: flex;
			gap: 16px 24px;
			align-items: flex-start;
			justify-content: space-between;
		}
		.brand-identity {
			display: flex;
			gap: 12px;
			align-items: flex-start;
			min-width: 0;
			flex: 1 1 auto;
		}
		.brand-copy { min-width: 0; flex: 1 1 auto; }
		.brand-name {
			margin: 0 0 4px;
			font-size: <?php echo $thermal ? '15px' : '19px'; ?>;
			font-weight: 700;
			letter-spacing: -0.015em;
			line-height: 1.2;
			color: var(--ink);
		}
		.brand-meta,
		.brand-address,
		.brand-contact {
			margin: 0;
			color: var(--muted);
			font-size: var(--fs-sm);
			line-height: 1.45;
		}
		.brand-address {
			margin-bottom: 3px;
			max-width: 28em;
		}
		.brand-address span { display: block; }
		.brand-contact {
			display: flex;
			flex-wrap: wrap;
			gap: 2px 8px;
			justify-content: flex-start;
		}
		.brand-ids {
			flex: 0 0 auto;
			padding-left: <?php echo $thermal ? '0' : '16px'; ?>;
			border-left: <?php echo $thermal ? 'none' : '1px solid var(--line)'; ?>;
			text-align: right;
		}
		.brand-ids .id-row {
			display: grid;
			grid-template-columns: auto auto;
			justify-content: end;
			column-gap: 10px;
			align-items: baseline;
			font-size: var(--fs-sm);
			line-height: 1.4;
		}
		.brand-ids .id-row + .id-row { margin-top: 4px; }
		.brand-ids .k {
			color: var(--muted);
			font-weight: 600;
			font-size: var(--fs-label);
			letter-spacing: 0.05em;
			text-transform: uppercase;
		}
		.brand-ids .v { font-weight: 600; color: var(--ink); }
		.brand-tax { display: flex; flex-wrap: wrap; gap: 6px; }
		.brand-tax .chip {
			display: inline-flex;
			align-items: baseline;
			gap: 6px;
			padding: 4px 8px;
			border-radius: 4px;
			background: var(--soft);
			border: 1px solid var(--line);
			font-size: var(--fs-sm);
			line-height: 1.3;
			color: var(--ink);
			white-space: nowrap;
		}
		.brand-tax .chip .k {
			color: var(--muted);
			font-weight: 600;
			font-size: var(--fs-label);
			letter-spacing: 0.04em;
			text-transform: uppercase;
		}
		.brand-tax .chip .v { font-weight: 600; }
		.brand-logo {
			max-height: 48px;
			max-width: 80px;
			object-fit: contain;
			flex-shrink: 0;
		}

		.hr {
			border: 0;
			border-top: 1px solid var(--line);
			margin: var(--space) 0;
		}
		.hr.dashed { border-top-style: dashed; border-top-color: var(--line-strong); }

		.order-hero {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 10px 16px;
			align-items: start;
		}
		.order-hero .order-main { min-width: 0; }
		.order-hero .num {
			font-size: <?php echo $thermal ? '15px' : '20px'; ?>;
			font-weight: 700;
			letter-spacing: -0.02em;
			line-height: 1.15;
			word-break: break-word;
		}
		.order-hero .side {
			min-width: 0;
			text-align: right;
			color: var(--muted);
			font-size: var(--fs-sm);
			line-height: 1.5;
		}
		.order-hero .side .meta-line { display: block; }

		.grid-2 {
			display: grid;
			grid-template-columns: <?php echo $thermal ? '1fr' : '1fr 1fr'; ?>;
			gap: <?php echo $thermal ? '10px' : '18px'; ?>;
		}
		.party strong { font-weight: 600; }
		.party .stack + .stack { margin-top: 10px; }

		table.items {
			width: 100%;
			border-collapse: collapse;
		}
		table.items th,
		table.items td {
			border-bottom: 1px solid var(--line);
			padding: <?php echo $thermal ? '6px 2px' : '9px 6px'; ?>;
			text-align: left;
			vertical-align: top;
		}
		table.items th {
			font-size: var(--fs-label);
			font-weight: 600;
			letter-spacing: 0.05em;
			text-transform: uppercase;
			color: var(--muted);
			border-bottom-color: var(--line-strong);
			padding-top: 2px;
			padding-bottom: 7px;
		}
		table.items td.num,
		table.items th.num { text-align: right; white-space: nowrap; }
		table.items tbody tr:last-child td { border-bottom-color: var(--line-strong); }
		table.items tr.is-package td {
			font-weight: 600;
			background: var(--soft);
			border-bottom-color: var(--line-strong);
			padding-top: 9px;
			padding-bottom: 9px;
		}
		table.items tr.is-product td:first-child {
			padding-left: 18px;
			font-weight: 400;
			color: var(--ink);
		}
		table.items tr.is-product td {
			color: var(--muted);
			font-size: var(--fs-sm);
		}

		.totals {
			margin-top: var(--space);
			width: <?php echo $thermal ? '100%' : '220px'; ?>;
			margin-left: auto;
		}
		.totals .row {
			display: flex;
			justify-content: space-between;
			gap: 16px;
			padding: 3px 0;
			color: var(--muted);
			font-size: var(--fs-sm);
		}
		.totals .row.grand {
			color: var(--ink);
			font-weight: 700;
			font-size: <?php echo $thermal ? '13px' : '14.5px'; ?>;
			border-top: 1.5px solid var(--ink);
			margin-top: 6px;
			padding-top: 8px;
		}
		.footer-note {
			margin-top: <?php echo $thermal ? '14px' : '20px'; ?>;
			text-align: center;
			color: var(--muted);
			font-size: var(--fs-sm);
		}

		/* Presets */
		.receipt-preset-classic .brand-name { color: #0f172a; }
		.receipt-preset-compact .brand-name { text-align: center; font-size: 14px; }
		.receipt-preset-compact .brand-meta,
		.receipt-preset-compact .brand-address,
		.receipt-preset-compact .brand-contact { text-align: center; }
		.receipt-preset-compact .brand-address { max-width: 100%; }
		.receipt-preset-compact .brand-address span { display: inline; }
		.receipt-preset-compact .brand-address span + span::before { content: ', '; }
		.receipt-preset-compact .brand-contact { justify-content: center; }
		.receipt-preset-compact .brand-row {
			flex-direction: column;
			align-items: center;
			text-align: center;
			gap: 8px;
		}
		.receipt-preset-compact .brand-identity { flex-direction: column; align-items: center; }
		.receipt-preset-compact .brand-ids {
			border-left: none;
			padding-left: 0;
			text-align: center;
		}
		.receipt-preset-compact .brand-ids .id-row { justify-content: center; }
		.receipt-preset-compact .order-hero {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 8px 12px;
			align-items: start;
			text-align: left;
		}
		.receipt-preset-compact .order-hero .num {
			font-size: <?php echo $thermal ? '14px' : '16px'; ?>;
		}
		.receipt-preset-compact .order-hero .side {
			text-align: right;
			width: auto;
		}
		.receipt-preset-compact .grid-2.party {
			grid-template-columns: 1fr 1fr;
			gap: 8px 12px;
			align-items: start;
		}
		.receipt-preset-compact .grid-2.party > div {
			min-width: 0;
		}
		.receipt-preset-compact .party .stack + .stack {
			margin-top: 6px;
		}
		.receipt-preset-compact table.items {
			table-layout: fixed;
			font-size: var(--fs-sm);
		}
		.receipt-preset-compact table.items th,
		.receipt-preset-compact table.items td {
			padding: 5px 4px;
			vertical-align: middle;
			word-wrap: break-word;
			overflow-wrap: anywhere;
		}
		.receipt-preset-compact table.items th:first-child,
		.receipt-preset-compact table.items td:first-child {
			width: auto;
			padding-left: 0;
		}
		.receipt-preset-compact table.items th.num,
		.receipt-preset-compact table.items td.num {
			width: 22%;
			padding-right: 0;
			padding-left: 6px;
			font-variant-numeric: tabular-nums;
			letter-spacing: -0.01em;
		}
		.receipt-preset-compact table.items th.col-qty,
		.receipt-preset-compact table.items td.col-qty {
			width: 12%;
			text-align: center;
			padding-left: 4px;
			padding-right: 4px;
		}
		.receipt-preset-compact table.items tr.is-package td {
			padding-top: 7px;
			padding-bottom: 7px;
			font-size: var(--fs);
		}
		.receipt-preset-compact table.items tr.is-product td {
			border-bottom-color: transparent;
			padding-top: 3px;
			padding-bottom: 3px;
			font-size: 9.5px;
			line-height: 1.35;
			color: var(--muted);
		}
		.receipt-preset-compact table.items tr.is-product td:first-child {
			padding-left: 10px;
		}
		.receipt-preset-compact table.items tr.is-product td.num {
			color: transparent;
			font-size: 0;
		}
		.receipt-preset-compact table.items tr.is-product td.col-qty {
			color: var(--muted);
			font-size: 9.5px;
		}
		.receipt-preset-compact table.items tr.is-product + tr.is-package td,
		.receipt-preset-compact table.items tr.is-product:last-child td {
			border-bottom-color: var(--line);
		}
		.receipt-preset-modern .brand-bar {
			display: grid;
			grid-template-columns: <?php echo $thermal ? '1fr' : 'minmax(0, 1fr) auto'; ?>;
			gap: <?php echo $thermal ? '10px' : '16px 24px'; ?>;
			align-items: start;
			background: #0f172a;
			color: #fff;
			padding: <?php echo $thermal ? '12px 10px' : '18px 20px'; ?>;
			margin: <?php echo $thermal ? '-10px -8px 14px' : '-26px -28px 16px'; ?>;
			border-radius: <?php echo $is_preview ? '8px 8px 0 0' : '0'; ?>;
		}
		.receipt-preset-modern .brand-bar-main { min-width: 0; }
		.receipt-preset-modern .brand-bar-logo {
			display: block;
			margin-bottom: 8px;
			max-height: 40px;
			background: #fff;
			border-radius: 4px;
			padding: 4px 6px;
		}
		.receipt-preset-modern .brand-bar .brand-name {
			color: #fff;
			margin-bottom: 6px;
			font-size: <?php echo $thermal ? '15px' : '18px'; ?>;
		}
		.receipt-preset-modern .brand-bar .brand-meta {
			color: rgba(255,255,255,0.72);
			font-size: var(--fs-sm);
			line-height: 1.45;
			max-width: 36em;
		}
		.receipt-preset-modern .brand-bar .brand-meta + .brand-meta { margin-top: 3px; }
		.receipt-preset-modern .brand-bar-ids {
			text-align: <?php echo $thermal ? 'left' : 'right'; ?>;
			padding-top: 2px;
		}
		.receipt-preset-modern .brand-bar-ids .id-row {
			display: grid;
			grid-template-columns: auto auto;
			justify-content: <?php echo $thermal ? 'start' : 'end'; ?>;
			column-gap: 10px;
			align-items: baseline;
			font-size: var(--fs-sm);
			line-height: 1.4;
		}
		.receipt-preset-modern .brand-bar-ids .id-row + .id-row { margin-top: 5px; }
		.receipt-preset-modern .brand-bar-ids .k {
			color: rgba(255,255,255,0.5);
			font-weight: 600;
			font-size: var(--fs-label);
			letter-spacing: 0.05em;
			text-transform: uppercase;
		}
		.receipt-preset-modern .brand-bar-ids .v {
			color: #fff;
			font-weight: 600;
			font-variant-numeric: tabular-nums;
		}
		.receipt-preset-modern .brand-bar + .hr { display: none; }
		.receipt-preset-modern .order-hero {
			background: var(--soft);
			border: 1px solid var(--line);
			border-radius: 6px;
			padding: 12px 14px;
		}
		.receipt-preset-modern .order-hero .num { font-size: <?php echo $thermal ? '15px' : '18px'; ?>; }
		.receipt-preset-modern .hr.dashed {
			border: 0;
			height: 0;
			margin: 12px 0;
		}
		.receipt-preset-modern table.items th {
			background: var(--soft);
			border-bottom-color: var(--line);
			padding-top: 8px;
			padding-bottom: 8px;
		}
		.receipt-preset-modern table.items th:first-child { border-radius: 6px 0 0 0; padding-left: 10px; }
		.receipt-preset-modern table.items th:last-child { border-radius: 0 6px 0 0; padding-right: 10px; }
		.receipt-preset-modern table.items td:first-child { padding-left: 10px; }
		.receipt-preset-modern table.items td:last-child { padding-right: 10px; }
		.receipt-preset-modern .totals {
			background: var(--soft);
			border: 1px solid var(--line);
			border-radius: 6px;
			padding: 10px 12px;
			width: <?php echo $thermal ? '100%' : '240px'; ?>;
		}
		.receipt-preset-modern .totals .row.grand {
			border-top-color: #0f172a;
		}
		.receipt-preset-education .brand-copy.edu-accent {
			border-left: 3px solid #15803d;
			padding-left: 12px;
		}
		.receipt-preset-education .brand-name { color: #166534; }

		@media print {
			body { background: #fff; padding: 0; }
			.toolbar { display: none !important; }
			.sheet {
				box-shadow: none !important;
				border-radius: 0 !important;
				width: <?php echo $width; ?>;
				padding: <?php echo $thermal ? '2mm' : '8mm'; ?>;
			}
			.receipt-preset-modern .brand-bar {
				margin: -8mm -8mm 4mm;
				border-radius: 0;
				-webkit-print-color-adjust: exact;
				print-color-adjust: exact;
			}
			@page {
				<?php if ($page_size === 'a4'): ?>size: A4; margin: 8mm;
				<?php elseif ($page_size === 'a5'): ?>size: A5; margin: 6mm;
				<?php else: ?>size: <?php echo $width; ?> auto; margin: 2mm;
				<?php endif; ?>
			}
		}
	</style>
</head>
<body>
	<?php if ($is_preview || !$auto_print): ?>
	<div class="toolbar">
		<button type="button" class="primary" onclick="window.print()">Print</button>
		<?php if ($is_preview): ?><button type="button" onclick="window.close()">Close</button><?php endif; ?>
	</div>
	<?php endif; ?>

	<div class="sheet receipt-preset-<?php echo htmlspecialchars($preset); ?>">
		<?php
		$brand_contact_bits = array();
		if ($company_phone !== '') $brand_contact_bits[] = $company_phone;
		if ($company_email !== '') $brand_contact_bits[] = $company_email;
		$has_tax = ($show('gstin') && !empty($company['gstin'])) || ($show('pan') && !empty($company['pan']));
		?>

		<?php if ($preset === 'modern'): ?>
		<div class="brand-bar">
			<div class="brand-bar-main">
				<?php if ($show('logo') && !empty($company['logo_src'])): ?>
				<img class="brand-logo brand-bar-logo" src="<?php echo $company['logo_src']; ?>" alt="">
				<?php endif; ?>
				<?php if ($show('company_address') && $addr_line !== ''): ?>
				<div class="brand-meta"><?php echo htmlspecialchars($addr_line); ?></div>
				<?php endif; ?>
				<?php if (!empty($brand_contact_bits)): ?>
				<div class="brand-meta"><?php echo htmlspecialchars(implode(' · ', $brand_contact_bits)); ?></div>
				<?php endif; ?>
			</div>
			<?php if ($has_tax): ?>
			<div class="brand-bar-ids">
				<?php if ($show('gstin') && !empty($company['gstin'])): ?>
				<div class="id-row"><span class="k">GSTIN</span><span class="v"><?php echo htmlspecialchars($company['gstin']); ?></span></div>
				<?php endif; ?>
				<?php if ($show('pan') && !empty($company['pan'])): ?>
				<div class="id-row"><span class="k">PAN</span><span class="v"><?php echo htmlspecialchars($company['pan']); ?></span></div>
				<?php endif; ?>
			</div>
			<?php endif; ?>
		</div>
		<?php else: ?>
		<div class="brand-row">
			<div class="brand-identity">
				<?php if ($show('logo') && !empty($company['logo_src'])): ?>
				<img class="brand-logo" src="<?php echo $company['logo_src']; ?>" alt="">
				<?php endif; ?>
				<?php if (($show('company_address') && !empty($addr_lines)) || !empty($brand_contact_bits)): ?>
				<div class="brand-copy<?php echo $preset === 'education' ? ' edu-accent' : ''; ?>">
					<?php if ($show('company_address') && !empty($addr_lines)): ?>
					<div class="brand-address">
						<?php foreach ($addr_lines as $al): ?>
						<span><?php echo htmlspecialchars($al); ?></span>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
					<?php if (!empty($brand_contact_bits)): ?>
					<div class="brand-contact">
						<?php foreach ($brand_contact_bits as $i => $bit): ?>
							<?php if ($i > 0): ?><span>·</span><?php endif; ?>
							<span><?php echo htmlspecialchars($bit); ?></span>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
				</div>
				<?php endif; ?>
			</div>
			<?php if ($has_tax): ?>
			<div class="brand-ids">
				<?php if ($show('gstin') && !empty($company['gstin'])): ?>
				<div class="id-row"><span class="k">GSTIN</span><span class="v"><?php echo htmlspecialchars($company['gstin']); ?></span></div>
				<?php endif; ?>
				<?php if ($show('pan') && !empty($company['pan'])): ?>
				<div class="id-row"><span class="k">PAN</span><span class="v"><?php echo htmlspecialchars($company['pan']); ?></span></div>
				<?php endif; ?>
			</div>
			<?php endif; ?>
		</div>
		<?php endif; ?>

		<hr class="hr">

		<?php if ($show('order_meta')): ?>
		<div class="order-hero">
			<div class="order-main">
				<div class="label">Order No.</div>
				<div class="num"><?php echo htmlspecialchars($order_no); ?></div>
			</div>
			<div class="side">
				<div class="label">Details</div>
				<?php if (!empty($order['invoice_no'])): ?><span class="meta-line">Invoice <?php echo htmlspecialchars($order['invoice_no']); ?></span><?php endif; ?>
				<?php if (!empty($order['order_date'])): ?><span class="meta-line"><?php echo htmlspecialchars($order['order_date']); ?></span><?php endif; ?>
				<?php if ($show('payment') && $pay_method !== ''): ?>
				<span class="meta-line"><?php echo htmlspecialchars($pay_method); ?><?php echo ($pay_status_label !== '' && strcasecmp($pay_method, $pay_status_label) !== 0) ? ' · ' . htmlspecialchars($pay_status_label) : ''; ?></span>
				<?php endif; ?>
			</div>
		</div>
		<hr class="hr dashed">
		<?php endif; ?>

		<div class="grid-2 party">
			<?php if ($show('customer')): ?>
			<div class="stack">
				<div class="label">Customer</div>
				<div><strong><?php echo htmlspecialchars($customer_name); ?></strong></div>
				<?php if ($customer_phone !== ''): ?><div class="muted small"><?php echo htmlspecialchars($customer_phone); ?></div><?php endif; ?>
				<?php if (!empty($ship_bits)): ?><div class="muted small"><?php echo htmlspecialchars(implode(', ', $ship_bits)); ?></div><?php endif; ?>
			</div>
			<?php endif; ?>
			<?php if (($show('school') && !empty($order['school_name'])) || ($show('student') && (!empty($order['student_name']) || !empty($order['grade_name'])))): ?>
			<div>
				<?php if ($show('school') && !empty($order['school_name'])): ?>
				<div class="stack">
					<div class="label">School</div>
					<div><?php echo htmlspecialchars($order['school_name']); ?></div>
				</div>
				<?php endif; ?>
				<?php if ($show('student') && (!empty($order['student_name']) || !empty($order['grade_name']))): ?>
				<div class="stack">
					<div class="label">Student</div>
					<?php if (!empty($order['student_name'])): ?><div><strong><?php echo htmlspecialchars($order['student_name']); ?></strong></div><?php endif; ?>
					<?php if (!empty($order['grade_name'])): ?><div class="muted small"><?php echo htmlspecialchars($order['grade_name']); ?></div><?php endif; ?>
				</div>
				<?php endif; ?>
			</div>
			<?php endif; ?>
		</div>

		<hr class="hr">

		<?php
		$compact_items = ($preset === 'compact');
		$show_hsn_col = !$compact_items && $show('item_hsn');
		$show_price_col = !$compact_items;
		$show_gst_col = !$compact_items && $show('item_gst');
		$col_count = 3 + ($show_hsn_col ? 1 : 0) + ($show_price_col ? 1 : 0) + ($show_gst_col ? 1 : 0);
		?>
		<table class="items">
			<thead>
				<tr>
					<th>Item</th>
					<th class="num col-qty">Qty</th>
					<?php if ($show_hsn_col): ?><th>HSN</th><?php endif; ?>
					<?php if ($show_price_col): ?><th class="num">Price</th><?php endif; ?>
					<?php if ($show_gst_col): ?><th class="num">GST</th><?php endif; ?>
					<th class="num">Amount</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($items)): ?>
				<tr><td colspan="<?php echo (int) $col_count; ?>" class="muted">No items</td></tr>
				<?php else: foreach ($items as $it):
					if (is_object($it)) {
						$it = (array) $it;
					}
					if (!is_array($it)) {
						$it = array();
					}
					$row_type = isset($it['row_type']) ? $it['row_type'] : 'line';
					$title = isset($it['product_title']) ? $it['product_title'] : (isset($it['title']) ? $it['title'] : 'Item');
					$title = $clean_item_title($title);
					$qty = isset($it['product_qty']) ? $it['product_qty'] : (isset($it['qty']) ? $it['qty'] : 1);
					$price = isset($it['product_price']) ? $it['product_price'] : (isset($it['price']) ? $it['price'] : 0);
					$total = isset($it['total_price']) ? $it['total_price'] : ((float) $price * (float) $qty);
					$hsn = isset($it['hsn']) ? $it['hsn'] : '';
					$gst = isset($it['total_gst_amt']) ? $it['total_gst_amt'] : 0;
					$tr_class = ($row_type === 'package') ? 'is-package' : (($row_type === 'product') ? 'is-product' : '');
					$is_child = ($row_type === 'product');
				?>
				<tr class="<?php echo htmlspecialchars($tr_class); ?>">
					<td><?php echo htmlspecialchars($title !== '' ? $title : 'Item'); ?></td>
					<td class="num col-qty"><?php echo htmlspecialchars((string) $qty); ?></td>
					<?php if ($show_hsn_col): ?><td><?php echo $is_child ? '' : htmlspecialchars($hsn); ?></td><?php endif; ?>
					<?php if ($show_price_col): ?><td class="num"><?php echo $is_child ? '' : $fmt($price); ?></td><?php endif; ?>
					<?php if ($show_gst_col): ?><td class="num"><?php echo $is_child ? '' : $fmt($gst); ?></td><?php endif; ?>
					<td class="num"><?php echo $is_child ? '' : $fmt($total); ?></td>
				</tr>
				<?php endforeach; endif; ?>
			</tbody>
		</table>

		<?php if ($show('totals')): ?>
		<div class="totals">
			<?php if (!empty($order['discount_amt']) && (float) $order['discount_amt'] > 0): ?>
			<div class="row"><span>Discount</span><span>- <?php echo $fmt($order['discount_amt']); ?></span></div>
			<?php endif; ?>
			<?php if (!empty($order['delivery_charge']) && (float) $order['delivery_charge'] > 0): ?>
			<div class="row"><span>Delivery</span><span><?php echo $fmt($order['delivery_charge']); ?></span></div>
			<?php endif; ?>
			<div class="row grand"><span>Total</span><span><?php echo $fmt(isset($order['payable_amt']) ? $order['payable_amt'] : 0); ?></span></div>
		</div>
		<?php endif; ?>

		<?php if ($show('footer_note')): ?>
		<div class="footer-note"><?php echo htmlspecialchars(isset($footer_note) ? $footer_note : 'Thank you for your order.'); ?></div>
		<?php endif; ?>
	</div>

	<?php if ($auto_print): ?>
	<script>window.addEventListener('load', function(){ setTimeout(function(){ window.print(); }, 250); });</script>
	<?php endif; ?>
</body>
</html>
