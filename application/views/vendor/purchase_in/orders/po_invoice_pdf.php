<?php
	$po = isset($po) && is_array($po) ? $po : array();
	$company = isset($company) && is_array($company) ? $company : array();
	$warehouse = isset($warehouse) && is_array($warehouse) ? $warehouse : array();
	$supplier = isset($supplier) && is_array($supplier) ? $supplier : array();
	$items = isset($items) && is_array($items) ? $items : array();
	$site = isset($site) && is_array($site) ? $site : array();
	$profile = isset($profile) && is_array($profile) ? $profile : array();
	$gst_split = isset($gst_split) && is_array($gst_split) ? $gst_split : array();
	// One copy per delivery warehouse; a single-warehouse PO prints as before.
	$copies = (isset($copies) && is_array($copies) && count($copies) > 1)
		? $copies
		: array(array('warehouse' => $warehouse, 'items' => $items, 'gst_split' => $gst_split));
	$multi_copy = count($copies) > 1;
	$fmt = function($n) { return number_format((float)$n, 2); };
	$fmtQty = function($n) {
		return rtrim(rtrim(number_format((float)$n, 3, '.', ''), '0'), '.');
	};
	$addr = function($row) {
		$parts = array();
		foreach (array('address_1','address_2','address_3') as $k) {
			if (!empty($row[$k])) $parts[] = $row[$k];
		}
		if (!empty($row['city_name'])) $parts[] = $row['city_name'];
		if (!empty($row['state_name'])) $parts[] = $row['state_name'];
		if (!empty($row['pincode'])) $parts[] = $row['pincode'];
		return $parts ? implode(', ', $parts) : '-';
	};
	$company_name = !empty($company['company_name']) ? $company['company_name'] : 'Company';
	$company_gstin = !empty($company['gst_no']) ? $company['gst_no'] : '-';
	$fssai = !empty($company['fssai_no']) ? $company['fssai_no'] : '';
	$profile_name = !empty($profile['name']) ? $profile['name'] : 'Company';
	$profile_gstin = !empty($profile['gstin']) ? $profile['gstin'] : '-';
	$profile_pan = !empty($profile['pan']) ? $profile['pan'] : '';
	$profile_addr_parts = array();
	if (!empty($profile['address'])) {
		$profile_addr_parts[] = $profile['address'];
	}
	if (!empty($profile['pincode'])) {
		$profile_addr_parts[] = $profile['pincode'];
	}
	$profile_addr = $profile_addr_parts ? implode(', ', $profile_addr_parts) : '-';
	$po_no = !empty($po['po_no']) ? $po['po_no'] : '-';
	$po_date = !empty($po['po_date']) ? date('d-m-Y', strtotime($po['po_date'])) : '-';
	$grand = (float)(isset($po['grand_total']) ? $po['grand_total'] : 0);
	$narration = !empty($po['notes']) ? (string)$po['notes'] : '';
	$terms = !empty($site['po_terms']) ? (string)$site['po_terms'] : '';
	$declaration = !empty($site['po_declaration']) ? (string)$site['po_declaration'] : '';
	if (trim($narration) === '') {
		$narration = 'Goods / materials as per the line items above are ordered for business use. Please supply as per the specifications and delivery schedule mentioned in this Purchase Order.';
	}
	if (trim($declaration) === '') {
		$declaration = "We declare that this Purchase Order shows the actual quantity, rate and value of goods ordered and that all particulars are true and correct to the best of our knowledge.\nSubject to applicable GST rules.";
	}
	if (trim($terms) === '') {
		$terms = "1. Please quote this PO number on all invoices, delivery challans and correspondence.\n"
			. "2. Delivery must be made as per the agreed schedule at the warehouse mentioned herein.\n"
			. "3. Goods are subject to inspection; rejected items must be replaced at supplier's cost.\n"
			. "4. Payment will be processed as per the agreed credit terms after receipt of proper tax invoice.\n"
			. "5. Any dispute arising out of this order shall be subject to the jurisdiction of the buyer's location.";
	}
	$sign_src = !empty($signature_src) ? $signature_src : '';
	$rich = function($html) {
		$html = trim((string)$html);
		if ($html === '') {
			return '-';
		}
		$allowed = '<p><br><br/><strong><b><em><i><u><ul><ol><li><span>';
		if (strip_tags($html) === $html) {
			return nl2br(htmlspecialchars($html));
		}
		return strip_tags($html, $allowed);
	};
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
@page { margin: 12px 14px; }
body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111; }
table { border-collapse: collapse; width: 100%; }
.border { border: 1.5px solid #111; }
.border td, .border th { border: 1px solid #111; }
.no-border td { border: none; }
.hdr { text-align: center; vertical-align: middle; padding: 8px; }
.hdr .title { font-size: 14px; font-weight: bold; letter-spacing: 1px; }
.hdr .company { font-size: 16px; font-weight: bold; margin-top: 4px; }
.hdr .meta { font-size: 9px; margin-top: 2px; }
.hdr-side { width: 33.33%; vertical-align: middle; padding: 8px 10px; }
.topbar { padding: 0; }
.topbar-inner td { border: none; vertical-align: middle; padding: 7px 8px; }
.doc-title { font-size: 13px; font-weight: bold; letter-spacing: 1.2px; }
.doc-copy { text-align: right; font-size: 9px; font-weight: bold; }
.doc-meta table { width: 100%; }
.doc-meta td { padding: 2px 0; font-size: 9px; line-height: 1.45; vertical-align: middle; border: none; }
.doc-meta .k { width: 44px; text-align: left; padding-right: 6px; white-space: nowrap; color: #333; }
.doc-meta .v { text-align: left; font-weight: bold; white-space: nowrap; }
.party td { vertical-align: top; padding: 6px; width: 33.33%; }
.party h4 { margin: 0 0 4px; font-size: 10px; text-transform: uppercase; }
.party .val { font-size: 9px; line-height: 1.35; }
.items th { background: #d9d9d9; font-size: 9px; padding: 4px; text-align: center; }
.items td { padding: 3px 4px; font-size: 9px; vertical-align: top; }
.items tr.school-head td { background: #e8eef1; color: #25404C; font-weight: bold; font-size: 9px; padding: 4px 6px; }
.right { text-align: right; }
.center { text-align: center; }
.totals td { padding: 3px 6px; }
.totals .label { font-weight: bold; }
.section-title { background: #d9d9d9; font-weight: bold; padding: 3px 6px; font-size: 9px; }
.small { font-size: 8px; line-height: 1.3; }
.footer-box td { vertical-align: top; padding: 6px; }
.sign { text-align: center; height: 70px; }
.sign img { max-height: 55px; max-width: 140px; }
.copy-break { page-break-before: always; }
</style>
</head>
<body>
<?php foreach ($copies as $copy_index => $copy):
	$copy_warehouse = isset($copy['warehouse']) && is_array($copy['warehouse']) ? $copy['warehouse'] : array();
	$copy_items = isset($copy['items']) && is_array($copy['items']) ? $copy['items'] : array();
	$copy_gst = isset($copy['gst_split']) && is_array($copy['gst_split']) ? $copy['gst_split'] : array();
	$school_pack = purchase_school_line_groups($copy_items);
	$school_grouped = !empty($school_pack['grouped']);

	if ($multi_copy) {
		$basic = 0.0;
		$taxable = 0.0;
		$line_gst = 0.0;
		foreach ($copy_items as $line) {
			$basic += (float)(isset($line['basic_amount']) ? $line['basic_amount'] : 0);
			$taxable += (float)(isset($line['taxable_amount']) ? $line['taxable_amount'] : 0);
			$line_gst += (float)(isset($line['gst_amount']) ? $line['gst_amount'] : 0);
		}
		$cgst = (float)(isset($copy_gst['cgst']) ? $copy_gst['cgst'] : 0);
		$sgst = (float)(isset($copy_gst['sgst']) ? $copy_gst['sgst'] : 0);
		$igst = (float)(isset($copy_gst['igst']) ? $copy_gst['igst'] : 0);
		$gst_total = (float)(isset($copy_gst['gst_total']) ? $copy_gst['gst_total'] : $line_gst);
		$copy_total = round($taxable + $gst_total, 2);
		$words_amount = $copy_total;
	} else {
		$basic = (float)(isset($po['basic_amount']) ? $po['basic_amount'] : 0);
		$taxable = (float)(isset($po['taxable_amount']) ? $po['taxable_amount'] : 0);
		$cgst = (float)(isset($copy_gst['cgst']) ? $copy_gst['cgst'] : (isset($po['cgst_amount']) ? $po['cgst_amount'] : 0));
		$sgst = (float)(isset($copy_gst['sgst']) ? $copy_gst['sgst'] : (isset($po['sgst_amount']) ? $po['sgst_amount'] : 0));
		$igst = (float)(isset($copy_gst['igst']) ? $copy_gst['igst'] : (isset($po['igst_amount']) ? $po['igst_amount'] : 0));
		$gst_total = (float)(isset($copy_gst['gst_total']) ? $copy_gst['gst_total'] : ($cgst + $sgst + $igst));
		$copy_total = $grand;
		$words_amount = $grand;
	}
	$words = function_exists('rupees_word') ? rupees_word($words_amount) : ('Rs. ' . $fmt($words_amount) . ' Only');

	$tax_groups = array();
	foreach ($copy_items as $line) {
		$rate = round((float)$line['gst_percent'], 2);
		$key = number_format($rate, 2, '.', '');
		if (!isset($tax_groups[$key])) {
			$tax_groups[$key] = array('rate' => $rate, 'taxable' => 0, 'gst' => 0);
		}
		$tax_groups[$key]['taxable'] += (float)$line['taxable_amount'];
		$tax_groups[$key]['gst'] += (float)$line['gst_amount'];
	}
	ksort($tax_groups);
?>
<?php if ($copy_index > 0): ?><div class="copy-break"></div><?php endif; ?>
<table class="border" width="100%">
	<tr>
		<td colspan="3" class="topbar">
			<table width="100%" class="no-border topbar-inner">
				<tr>
					<td class="doc-title">PURCHASE ORDER</td>
					<td class="doc-copy">
						<?php if ($multi_copy): ?>
							Copy <?php echo (int)$copy_index + 1; ?> of <?php echo count($copies); ?>
						<?php else: ?>
							Original Copy
						<?php endif; ?>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="2" class="hdr">
			<div class="company"><?php echo htmlspecialchars(strtoupper($profile_name)); ?></div>
			<div class="meta"><?php echo htmlspecialchars($profile_addr); ?></div>
			<div class="meta">GSTIN: <?php echo htmlspecialchars($profile_gstin); ?></div>
			<?php if ($profile_pan !== ''): ?>
				<div class="meta">PAN: <?php echo htmlspecialchars($profile_pan); ?></div>
			<?php endif; ?>
		</td>
		<td class="hdr-side doc-meta">
			<table class="no-border">
				<tr>
					<td class="k">PO No.</td>
					<td class="v"><?php echo htmlspecialchars($po_no); ?></td>
				</tr>
				<tr>
					<td class="k">Date</td>
					<td class="v"><?php echo htmlspecialchars($po_date); ?></td>
				</tr>
			</table>
		</td>
	</tr>
	<tr class="party">
		<td>
			<h4>Vendor</h4>
			<div class="val">
				<strong><?php echo htmlspecialchars((string)($supplier['vendor_name'] ?? '-')); ?></strong><br>
				<?php echo htmlspecialchars($addr($supplier)); ?><br>
				GSTIN: <?php echo htmlspecialchars((string)($supplier['gst_no'] ?? '-')); ?><br>
				<?php if (!empty($supplier['contact_person_name'])): ?>
					Contact: <?php echo htmlspecialchars((string)$supplier['contact_person_name']); ?>
					<?php if (!empty($supplier['contact_person_number'])): ?>
						(<?php echo htmlspecialchars((string)$supplier['contact_person_number']); ?>)
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</td>
		<td>
			<h4>Bill To</h4>
			<div class="val">
				<strong><?php echo htmlspecialchars($company_name); ?></strong><br>
				<?php echo htmlspecialchars($addr($company)); ?><br>
				GSTIN: <?php echo htmlspecialchars($company_gstin); ?>
				<?php if ($fssai !== ''): ?>
					<br>FSSAI: <?php echo htmlspecialchars($fssai); ?>
				<?php endif; ?>
				<?php if (!empty($company['contact_person_name'])): ?>
					<br>Contact: <?php echo htmlspecialchars((string)$company['contact_person_name']); ?>
					<?php if (!empty($company['contact_person_number'])): ?>
						(<?php echo htmlspecialchars((string)$company['contact_person_number']); ?>)
					<?php endif; ?>
				<?php elseif (!empty($company['contact_person_number'])): ?>
					<br>Mobile: <?php echo htmlspecialchars((string)$company['contact_person_number']); ?>
				<?php endif; ?>
			</div>
		</td>
		<td>
			<h4>Ship To</h4>
			<div class="val">
				<strong><?php echo htmlspecialchars((string)($copy_warehouse['warehouse_name'] ?? '-')); ?></strong><br>
				<?php echo htmlspecialchars($addr($copy_warehouse)); ?>
			</div>
		</td>
	</tr>
</table>

<table class="border items" width="100%" style="margin-top:-1px;">
	<thead>
		<tr>
			<th style="width:28px;">S.N.</th>
			<th style="width:70px;">HSN</th>
			<th>Particulars</th>
			<th style="width:45px;">GST%</th>
			<th style="width:50px;">Qty</th>
			<th style="width:40px;">Unit</th>
			<th style="width:60px;">Rate</th>
			<th style="width:70px;">Amount</th>
		</tr>
	</thead>
	<tbody>
		<?php
			$sr = 1;
			$render_groups = $school_grouped ? $school_pack['groups'] : array(array('school_name' => '', 'lines' => $copy_items));
			foreach ($render_groups as $group):
				if ($school_grouped):
		?>
		<tr class="school-head">
			<td colspan="8">School: <?php echo htmlspecialchars((string) $group['school_name']); ?></td>
		</tr>
		<?php
				endif;
				foreach ($group['lines'] as $line):
		?>
		<tr>
			<td class="center"><?php echo $sr++; ?></td>
			<td class="center"><?php echo htmlspecialchars((string)($line['hsn'] ?: '-')); ?></td>
			<td><?php echo htmlspecialchars((string)$line['product_name']); ?></td>
			<td class="center"><?php echo $fmt($line['gst_percent']); ?></td>
			<td class="right"><?php echo $fmtQty($line['qty']); ?></td>
			<td class="center">Nos</td>
			<td class="right"><?php echo $fmt($line['rate']); ?></td>
			<td class="right"><?php echo $fmt($line['taxable_amount']); ?></td>
		</tr>
		<?php endforeach; endforeach; ?>
		<?php for ($i = count($copy_items); $i < 8; $i++): ?>
		<tr>
			<td style="height:14px;">&nbsp;</td>
			<td></td><td></td><td></td><td></td><td></td><td></td><td></td>
		</tr>
		<?php endfor; ?>
	</tbody>
</table>

<table class="border" width="100%" style="margin-top:-1px;">
	<tr>
		<td width="58%" style="padding:6px; vertical-align:top;">
			<strong>Amount in Words<?php echo $multi_copy ? ' (this delivery)' : ''; ?>:</strong><br>
			Rs : <?php echo htmlspecialchars($words); ?>
		</td>
		<td width="42%" style="padding:0;">
			<table class="totals" width="100%">
				<tr><td class="label">Total Basic</td><td class="right"><?php echo $fmt($basic); ?></td></tr>
				<tr><td class="label">Taxable</td><td class="right"><?php echo $fmt($taxable); ?></td></tr>
				<tr><td class="label">Total GST</td><td class="right"><?php echo $fmt($gst_total); ?></td></tr>
				<?php if ($multi_copy): ?>
					<tr><td class="label">This Delivery Total</td><td class="right"><strong><?php echo $fmt($copy_total); ?></strong></td></tr>
					<tr><td class="label">PO Grand Total (all <?php echo count($copies); ?> warehouses)</td><td class="right"><?php echo $fmt($grand); ?></td></tr>
				<?php else: ?>
					<tr><td class="label">Grand Total</td><td class="right"><strong><?php echo $fmt($grand); ?></strong></td></tr>
				<?php endif; ?>
			</table>
		</td>
	</tr>
</table>

<table class="border items" width="100%" style="margin-top:-1px;">
	<thead>
		<tr>
			<th>Tax Rate</th>
			<th>Taxable Amt.</th>
			<th>CGST Amt.</th>
			<th>SGST Amt.</th>
			<th>IGST Amt.</th>
			<th>Total Tax</th>
		</tr>
	</thead>
	<tbody>
		<?php if (empty($tax_groups)): ?>
			<tr><td colspan="6" class="center">-</td></tr>
		<?php else: foreach ($tax_groups as $g):
			if ($igst > 0 && $cgst == 0 && $sgst == 0) {
				$share_cgst = 0; $share_sgst = 0; $share_igst = $g['gst'];
			} else {
				$share_cgst = $g['gst'] / 2;
				$share_sgst = $g['gst'] - $share_cgst;
				$share_igst = 0;
			}
		?>
		<tr>
			<td class="center"><?php echo $fmt($g['rate']); ?>%</td>
			<td class="right"><?php echo $fmt($g['taxable']); ?></td>
			<td class="right"><?php echo $fmt($share_cgst); ?></td>
			<td class="right"><?php echo $fmt($share_sgst); ?></td>
			<td class="right"><?php echo $fmt($share_igst); ?></td>
			<td class="right"><?php echo $fmt($g['gst']); ?></td>
		</tr>
		<?php endforeach; endif; ?>
	</tbody>
</table>

<table class="border" width="100%" style="margin-top:-1px;">
	<tr>
		<td width="50%" style="padding:6px; vertical-align:top;">
			<div class="section-title">Narration</div>
			<div class="small" style="min-height:40px; padding:4px;"><?php echo $narration !== '' ? nl2br(htmlspecialchars($narration)) : '-'; ?></div>
		</td>
		<td width="50%" style="padding:6px; vertical-align:top;">
			<div class="section-title">Declaration</div>
			<div class="small" style="min-height:40px; padding:4px;"><?php echo $rich($declaration); ?></div>
		</td>
	</tr>
</table>

<table class="border footer-box" width="100%" style="margin-top:-1px;">
	<tr>
		<td>
			<div class="section-title">Terms &amp; Conditions</div>
			<div class="small" style="min-height:55px; padding-top:4px;"><?php echo $rich($terms); ?></div>
		</td>
	</tr>
</table>
<?php endforeach; ?>
</body>
</html>
