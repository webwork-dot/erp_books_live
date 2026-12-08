<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$template = (isset($template) && is_array($template)) ? $template : array();
$fields = isset($template['fields']) && is_array($template['fields']) ? $template['fields'] : array();
$show = function ($key) use ($fields) {
	return !empty($fields[$key]);
};
$page_size = isset($template['page_size']) ? strtolower($template['page_size']) : 'a4';
$preset = isset($template['preset_key']) ? strtolower($template['preset_key']) : 'classic';
$company = isset($company) && is_array($company) ? $company : array();
$order = isset($order) && is_array($order) ? $order : array();
$items = isset($items) && is_array($items) ? $items : array();
$shipping = isset($shipping) && is_array($shipping) ? $shipping : array();
$is_preview = !empty($is_preview);
$auto_print = !empty($auto_print);
$cc = !empty($order['currency_code']) ? $order['currency_code'] : '₹';
$fmt = function ($n) use ($cc) {
	return $cc . number_format((float) $n, 2);
};
$page_w = array(
	'a4' => '210mm',
	'a5' => '148mm',
	'80mm' => '80mm',
	'58mm' => '58mm',
);
$width = isset($page_w[$page_size]) ? $page_w[$page_size] : '210mm';
$thermal = in_array($page_size, array('80mm', '58mm'), true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $is_preview ? 'Receipt Preview' : 'Print Receipt'; ?> — <?php echo htmlspecialchars(isset($order['order_unique_id']) ? $order['order_unique_id'] : ''); ?></title>
	<style>
		:root {
			--ink: #0f172a;
			--muted: #64748b;
			--line: #e2e8f0;
			--accent: #0f172a;
		}
		* { box-sizing: border-box; }
		body {
			margin: 0;
			padding: <?php echo $is_preview ? '24px' : '0'; ?>;
			background: <?php echo $is_preview ? '#eef2f7' : '#fff'; ?>;
			color: var(--ink);
			font-family: Inter, 'Segoe UI', Roboto, Arial, sans-serif;
			font-size: <?php echo $thermal ? '11px' : '13px'; ?>;
			line-height: 1.35;
		}
		.toolbar {
			max-width: <?php echo $width; ?>;
			margin: 0 auto 12px;
			display: flex;
			gap: 8px;
			justify-content: flex-end;
		}
		.toolbar button {
			border: 1px solid #cbd5e1;
			background: #fff;
			border-radius: 8px;
			padding: 8px 14px;
			font-weight: 600;
			cursor: pointer;
		}
		.toolbar button.primary {
			background: #0f172a;
			color: #fff;
			border-color: #0f172a;
		}
		.sheet {
			width: <?php echo $width; ?>;
			max-width: 100%;
			margin: 0 auto;
			background: #fff;
			padding: <?php echo $thermal ? '8px' : '18px 20px'; ?>;
			<?php if ($is_preview): ?>
			box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
			border-radius: 8px;
			<?php endif; ?>
		}
		.receipt-preset-classic .brand-name { font-size: <?php echo $thermal ? '14px' : '18px'; ?>; font-weight: 800; }
		.receipt-preset-modern .brand-bar {
			background: #4c1d95;
			color: #fff;
			padding: 10px 12px;
			margin: -18px -20px 14px;
			border-radius: 0;
		}
		.receipt-preset-modern .brand-bar .brand-name { color: #fff; }
		.receipt-preset-education .brand-bar {
			border-left: 4px solid #15803d;
			padding-left: 10px;
			margin-bottom: 10px;
		}
		.receipt-preset-education .brand-name { color: #166534; }
		.receipt-preset-compact .brand-name { font-size: 13px; text-align: center; }
		.receipt-preset-compact .meta, .receipt-preset-compact .party { font-size: 10px; }
		.brand-row {
			display: flex;
			gap: 12px;
			align-items: flex-start;
			justify-content: space-between;
			margin-bottom: 12px;
		}
		.brand-logo { max-height: 48px; max-width: 120px; object-fit: contain; }
		.brand-name { margin: 0 0 4px; font-weight: 800; letter-spacing: -0.02em; }
		.muted { color: var(--muted); }
		.small { font-size: 0.9em; }
		.hr {
			border: 0;
			border-top: 1px solid var(--line);
			margin: 10px 0;
		}
		.hr.dashed { border-top-style: dashed; }
		.grid-2 {
			display: grid;
			grid-template-columns: <?php echo $thermal ? '1fr' : '1fr 1fr'; ?>;
			gap: 10px;
		}
		.section-title {
			font-size: 0.72rem;
			font-weight: 700;
			letter-spacing: 0.04em;
			text-transform: uppercase;
			color: var(--muted);
			margin: 0 0 4px;
		}
		table.items {
			width: 100%;
			border-collapse: collapse;
			margin-top: 6px;
		}
		table.items th, table.items td {
			border-bottom: 1px solid var(--line);
			padding: <?php echo $thermal ? '4px 2px' : '7px 6px'; ?>;
			text-align: left;
			vertical-align: top;
		}
		table.items th {
			font-size: 0.72rem;
			text-transform: uppercase;
			letter-spacing: 0.03em;
			color: var(--muted);
		}
		table.items td.num, table.items th.num { text-align: right; white-space: nowrap; }
		.totals {
			margin-top: 10px;
			width: <?php echo $thermal ? '100%' : '260px'; ?>;
			margin-left: auto;
		}
		.totals .row {
			display: flex;
			justify-content: space-between;
			gap: 12px;
			padding: 3px 0;
		}
		.totals .row.grand {
			font-weight: 800;
			font-size: 1.05em;
			border-top: 1px solid var(--ink);
			margin-top: 4px;
			padding-top: 6px;
		}
		.footer-note {
			margin-top: 14px;
			text-align: center;
			color: var(--muted);
			font-size: 0.85em;
		}
		@media print {
			body { background: #fff; padding: 0; }
			.toolbar { display: none !important; }
			.sheet {
				box-shadow: none !important;
				border-radius: 0 !important;
				width: <?php echo $width; ?>;
				max-width: 100%;
				padding: <?php echo $thermal ? '2mm' : '8mm'; ?>;
			}
			.receipt-preset-modern .brand-bar {
				margin: -8mm -8mm 4mm;
				-webkit-print-color-adjust: exact;
				print-color-adjust: exact;
			}
			@page {
				<?php if ($page_size === 'a4'): ?>
				size: A4;
				margin: 8mm;
				<?php elseif ($page_size === 'a5'): ?>
				size: A5;
				margin: 6mm;
				<?php else: ?>
				size: <?php echo $width; ?> auto;
				margin: 2mm;
				<?php endif; ?>
			}
		}
	</style>
</head>
<body>
	<?php if ($is_preview || !$auto_print): ?>
	<div class="toolbar">
		<button type="button" class="primary" onclick="window.print()">Print</button>
		<?php if ($is_preview): ?>
		<button type="button" onclick="window.close()">Close</button>
		<?php endif; ?>
	</div>
	<?php endif; ?>

	<div class="sheet receipt-preset-<?php echo htmlspecialchars($preset); ?>">
		<?php if ($preset === 'modern'): ?>
		<div class="brand-bar">
			<div class="brand-name"><?php echo htmlspecialchars(isset($company['name']) ? $company['name'] : 'Company'); ?></div>
			<?php if ($show('company_address')): ?>
			<div class="small"><?php echo htmlspecialchars(trim((isset($company['address']) ? $company['address'] : '') . (!empty($company['pincode']) ? ', ' . $company['pincode'] : ''))); ?></div>
			<?php endif; ?>
		</div>
		<?php else: ?>
		<div class="brand-row">
			<div>
				<?php if ($preset === 'education'): ?><div class="brand-bar"><?php endif; ?>
				<div class="brand-name"><?php echo htmlspecialchars(isset($company['name']) ? $company['name'] : 'Company'); ?></div>
				<?php if ($show('company_address')): ?>
				<div class="muted small"><?php echo nl2br(htmlspecialchars(trim((isset($company['address']) ? $company['address'] : '') . (!empty($company['pincode']) ? "\n" . $company['pincode'] : '')))); ?></div>
				<?php endif; ?>
				<div class="muted small">
					<?php if ($show('gstin') && !empty($company['gstin'])): ?>GSTIN: <?php echo htmlspecialchars($company['gstin']); ?><?php endif; ?>
					<?php if ($show('pan') && !empty($company['pan'])): ?><?php echo ($show('gstin') && !empty($company['gstin'])) ? ' · ' : ''; ?>PAN: <?php echo htmlspecialchars($company['pan']); ?><?php endif; ?>
				</div>
				<?php if (!empty($company['phone'])): ?><div class="muted small">Ph: <?php echo htmlspecialchars($company['phone']); ?></div><?php endif; ?>
				<?php if ($preset === 'education'): ?></div><?php endif; ?>
			</div>
			<?php if ($show('logo') && !empty($company['logo_src'])): ?>
			<img class="brand-logo" src="<?php echo $company['logo_src']; ?>" alt="Logo">
			<?php endif; ?>
		</div>
		<?php endif; ?>

		<?php if ($preset === 'modern'): ?>
		<div class="muted small" style="margin-bottom:10px;">
			<?php if ($show('gstin') && !empty($company['gstin'])): ?>GSTIN: <?php echo htmlspecialchars($company['gstin']); ?><?php endif; ?>
			<?php if ($show('pan') && !empty($company['pan'])): ?><?php echo ($show('gstin') && !empty($company['gstin'])) ? ' · ' : ''; ?>PAN: <?php echo htmlspecialchars($company['pan']); ?><?php endif; ?>
			<?php if ($show('logo') && !empty($company['logo_src'])): ?>
			<div style="margin-top:8px;"><img class="brand-logo" src="<?php echo $company['logo_src']; ?>" alt="Logo"></div>
			<?php endif; ?>
		</div>
		<?php endif; ?>

		<hr class="hr">

		<?php if ($show('order_meta')): ?>
		<div class="grid-2 meta">
			<div>
				<div class="section-title">Receipt</div>
				<div><strong><?php echo htmlspecialchars(isset($order['order_unique_id']) ? $order['order_unique_id'] : '-'); ?></strong></div>
				<?php if (!empty($order['invoice_no'])): ?><div class="muted small">Invoice: <?php echo htmlspecialchars($order['invoice_no']); ?></div><?php endif; ?>
				<div class="muted small"><?php echo htmlspecialchars(isset($order['order_date']) ? $order['order_date'] : ''); ?></div>
			</div>
			<?php if ($show('payment')): ?>
			<div>
				<div class="section-title">Payment</div>
				<div><?php echo htmlspecialchars(isset($order['payment_method']) ? $order['payment_method'] : '-'); ?></div>
				<div class="muted small"><?php echo htmlspecialchars(isset($order['payment_status']) ? $order['payment_status'] : ''); ?></div>
			</div>
			<?php endif; ?>
		</div>
		<hr class="hr dashed">
		<?php endif; ?>

		<div class="grid-2 party">
			<?php if ($show('customer')): ?>
			<div>
				<div class="section-title">Customer</div>
				<div><strong><?php echo htmlspecialchars(isset($order['user_name']) ? $order['user_name'] : (isset($shipping['name']) ? $shipping['name'] : '-')); ?></strong></div>
				<?php if (!empty($order['user_phone']) || !empty($shipping['mobile_no'])): ?>
				<div class="muted small"><?php echo htmlspecialchars(!empty($order['user_phone']) ? $order['user_phone'] : $shipping['mobile_no']); ?></div>
				<?php endif; ?>
				<?php
				$addr_bits = array_filter(array(
					isset($shipping['address']) ? $shipping['address'] : '',
					isset($shipping['city']) ? $shipping['city'] : '',
					isset($shipping['state']) ? $shipping['state'] : '',
					isset($shipping['pincode']) ? $shipping['pincode'] : '',
				));
				if (!empty($addr_bits)):
				?>
				<div class="muted small"><?php echo htmlspecialchars(implode(', ', $addr_bits)); ?></div>
				<?php endif; ?>
			</div>
			<?php endif; ?>
			<div>
				<?php if ($show('school') && !empty($order['school_name'])): ?>
				<div class="section-title">School</div>
				<div><?php echo htmlspecialchars($order['school_name']); ?></div>
				<?php endif; ?>
				<?php if ($show('student') && (!empty($order['student_name']) || !empty($order['grade_name']))): ?>
				<div class="section-title" style="margin-top:8px;">Student</div>
				<?php if (!empty($order['student_name'])): ?><div><?php echo htmlspecialchars($order['student_name']); ?></div><?php endif; ?>
				<?php if (!empty($order['grade_name'])): ?><div class="muted small"><?php echo htmlspecialchars($order['grade_name']); ?></div><?php endif; ?>
				<?php endif; ?>
			</div>
		</div>

		<hr class="hr">

		<table class="items">
			<thead>
				<tr>
					<th>Item</th>
					<th class="num">Qty</th>
					<?php if ($show('item_hsn')): ?><th>HSN</th><?php endif; ?>
					<th class="num">Price</th>
					<?php if ($show('item_gst')): ?><th class="num">GST</th><?php endif; ?>
					<th class="num">Amount</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($items)): ?>
				<tr><td colspan="6" class="muted">No items</td></tr>
				<?php else: foreach ($items as $it):
					$title = isset($it['product_title']) ? $it['product_title'] : (isset($it['title']) ? $it['title'] : 'Item');
					$qty = isset($it['product_qty']) ? $it['product_qty'] : (isset($it['qty']) ? $it['qty'] : 1);
					$price = isset($it['product_price']) ? $it['product_price'] : (isset($it['price']) ? $it['price'] : 0);
					$total = isset($it['total_price']) ? $it['total_price'] : ((float) $price * (float) $qty);
					$hsn = isset($it['hsn']) ? $it['hsn'] : '';
					$gst = isset($it['total_gst_amt']) ? $it['total_gst_amt'] : 0;
				?>
				<tr>
					<td><?php echo htmlspecialchars($title); ?></td>
					<td class="num"><?php echo htmlspecialchars((string) $qty); ?></td>
					<?php if ($show('item_hsn')): ?><td><?php echo htmlspecialchars($hsn); ?></td><?php endif; ?>
					<td class="num"><?php echo $fmt($price); ?></td>
					<?php if ($show('item_gst')): ?><td class="num"><?php echo $fmt($gst); ?></td><?php endif; ?>
					<td class="num"><?php echo $fmt($total); ?></td>
				</tr>
				<?php endforeach; endif; ?>
			</tbody>
		</table>

		<?php if ($show('totals')): ?>
		<div class="totals">
			<?php if (!empty($order['discount_amt']) && (float) $order['discount_amt'] > 0): ?>
			<div class="row"><span class="muted">Discount</span><span>- <?php echo $fmt($order['discount_amt']); ?></span></div>
			<?php endif; ?>
			<?php if (!empty($order['delivery_charge']) && (float) $order['delivery_charge'] > 0): ?>
			<div class="row"><span class="muted">Delivery</span><span><?php echo $fmt($order['delivery_charge']); ?></span></div>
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
