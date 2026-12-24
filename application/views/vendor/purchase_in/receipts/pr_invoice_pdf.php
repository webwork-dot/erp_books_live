<?php
	$pr = isset($pr) && is_array($pr) ? $pr : array();
	$company = isset($company) && is_array($company) ? $company : array();
	$warehouse = isset($warehouse) && is_array($warehouse) ? $warehouse : array();
	$supplier = isset($supplier) && is_array($supplier) ? $supplier : array();
	$items = isset($items) && is_array($items) ? $items : array();
	$site = isset($site) && is_array($site) ? $site : array();
	$profile = isset($profile) && is_array($profile) ? $profile : array();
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
	$pr_no = !empty($pr['pr_no']) ? $pr['pr_no'] : '-';
	$po_no = !empty($pr['po_no']) ? $pr['po_no'] : '-';
	$invoice_no = !empty($pr['invoice_no']) ? $pr['invoice_no'] : '-';
	$pr_date = !empty($pr['received_date']) ? date('d-m-Y', strtotime($pr['received_date'])) : '-';
	$narration = !empty($pr['notes']) ? (string)$pr['notes'] : '';
	$terms = !empty($site['po_terms']) ? (string)$site['po_terms'] : '';
	$declaration = !empty($site['po_declaration']) ? (string)$site['po_declaration'] : '';
	if (trim($narration) === '') {
		$narration = 'Goods received against the linked Purchase Order as per the quantities shown above. Stock has been recorded at the receiving warehouse.';
	}
	if (trim($declaration) === '') {
		$declaration = "We declare that this Purchase Receipt shows the actual quantity and value of goods received and that all particulars are true and correct to the best of our knowledge.\nSubject to applicable GST rules.";
	}
	if (trim($terms) === '') {
		$terms = "1. Please quote this PR / PO number on all invoices and correspondence.\n"
			. "2. Received quantities are as inspected at the time of delivery.\n"
			. "3. Any shortage, damage or discrepancy must be reported promptly.\n"
			. "4. Payment will be processed as per agreed credit terms after receipt of proper tax invoice.\n"
			. "5. Any dispute arising out of this receipt shall be subject to the jurisdiction of the buyer's location.";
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

	$basic = 0.0;
	$taxable = 0.0;
	$gst_total = 0.0;
	$tax_groups = array();
	$enriched = array();
	foreach ($items as $line) {
		$qty = (float)$line['receive_qty'];
		$ordered = isset($line['ordered_qty']) ? (float)$line['ordered_qty'] : 0.0;
		$gst_pct = isset($line['gst_percent']) ? (float)$line['gst_percent'] : 0.0;
		$po_basic = isset($line['po_basic_amount']) ? (float)$line['po_basic_amount'] : 0.0;
		$po_taxable = isset($line['po_taxable_amount']) ? (float)$line['po_taxable_amount'] : 0.0;
		$po_gst = isset($line['po_gst_amount']) ? (float)$line['po_gst_amount'] : 0.0;
		$full = ($ordered > 0 && $qty + 0.0001 >= $ordered);
		$ratio = ($ordered > 0) ? ($qty / $ordered) : 0.0;
		$line_basic = $full ? $po_basic : round($po_basic * $ratio, 2);
		$line_taxable = $full ? $po_taxable : round($po_taxable * $ratio, 2);
		$line_gst = $full ? $po_gst : round($po_gst * $ratio, 2);
		if ($po_taxable <= 0 && $po_basic <= 0) {
			$rate = (float)$line['rate'];
			$gross = round($qty * $rate, 2);
			$disc = isset($line['discount']) ? (float)$line['discount'] : 0.0;
			if ($ordered > 0 && $qty + 0.0001 < $ordered) {
				$disc = round($disc * ($qty / $ordered), 2);
			}
			$line_basic = max(0, round($gross - $disc, 2));
			$line_taxable = $line_basic;
			$line_gst = round($line_taxable * $gst_pct / 100, 2);
		}
		$basic += $line_basic;
		$taxable += $line_taxable;
		$gst_total += $line_gst;
		$key = number_format($gst_pct, 2, '.', '');
		if (!isset($tax_groups[$key])) {
			$tax_groups[$key] = array('rate' => $gst_pct, 'taxable' => 0, 'gst' => 0);
		}
		$tax_groups[$key]['taxable'] += $line_taxable;
		$tax_groups[$key]['gst'] += $line_gst;
		$line['_basic'] = $line_taxable;
		$line['_gst'] = $line_gst;
		$line['_gst_percent'] = $gst_pct;
		$enriched[] = $line;
	}
	ksort($tax_groups);
	$t_pct = (float)(isset($pr['transport_percent']) ? $pr['transport_percent'] : 0);
	$t_amt = (float)(isset($pr['transport_amount']) ? $pr['transport_amount'] : 0);
	$t_effect = round($t_amt + ($t_amt * $t_pct / 100), 2);
	$gst_split = isset($gst_split) && is_array($gst_split) ? $gst_split : array();
	$cgst = isset($gst_split['cgst']) ? (float)$gst_split['cgst'] : round($gst_total / 2, 2);
	$sgst = isset($gst_split['sgst']) ? (float)$gst_split['sgst'] : round($gst_total - $cgst, 2);
	$igst = isset($gst_split['igst']) ? (float)$gst_split['igst'] : 0.0;
	$same_state = !isset($gst_split['same_state']) || !empty($gst_split['same_state']);
	$grand = (float)(isset($pr['grand_total']) ? $pr['grand_total'] : 0);
	if ($grand <= 0) {
		$grand = round($taxable + $gst_total + $t_effect, 2);
	}
	$words = function_exists('rupees_word') ? rupees_word($grand) : ('Rs. ' . $fmt($grand) . ' Only');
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
.hdr .company { font-size: 16px; font-weight: bold; margin-top: 4px; }
.hdr .meta { font-size: 9px; margin-top: 2px; }
.hdr-wrap { padding: 0; }
.hdr-split td { border: none; }
.hdr-split .hdr { border-right: 1px solid #111; width: 58%; }
.hdr-side { width: 42%; vertical-align: middle; padding: 8px 10px; }
.topbar { padding: 0; }
.topbar-inner td { border: none; vertical-align: middle; padding: 7px 8px; }
.doc-title { font-size: 13px; font-weight: bold; letter-spacing: 1.2px; }
.doc-copy { text-align: right; font-size: 9px; font-weight: bold; }
.doc-meta table.meta-grid { width: 100%; }
.doc-meta .pair { width: 50%; vertical-align: middle; padding: 0; }
.doc-meta .pair table { width: 100%; }
.doc-meta td { padding: 2px 0; font-size: 9px; line-height: 1.45; vertical-align: middle; border: none; }
.doc-meta .k { text-align: left; padding-right: 6px; white-space: nowrap; color: #333; }
.doc-meta .v { text-align: left; font-weight: bold; white-space: nowrap; }
.doc-meta .pair-left { padding-right: 8px; }
.doc-meta .pair-left .k { width: 44px; }
.doc-meta .pair-right .k { width: 56px; }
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
</style>
</head>
<body>
<table class="border" width="100%">
	<tr>
		<td colspan="3" class="topbar">
			<table width="100%" class="no-border topbar-inner">
				<tr>
					<td class="doc-title">PURCHASE RECEIPT</td>
					<td class="doc-copy">Original Copy</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="3" class="hdr-wrap">
			<table width="100%" class="no-border hdr-split">
				<tr>
					<td class="hdr">
						<div class="company"><?php echo htmlspecialchars(strtoupper($profile_name)); ?></div>
						<div class="meta"><?php echo htmlspecialchars($profile_addr); ?></div>
						<div class="meta">GSTIN: <?php echo htmlspecialchars($profile_gstin); ?></div>
						<?php if ($profile_pan !== ''): ?>
							<div class="meta">PAN: <?php echo htmlspecialchars($profile_pan); ?></div>
						<?php endif; ?>
					</td>
					<td class="hdr-side doc-meta">
						<table class="no-border meta-grid">
							<tr>
								<td class="pair pair-left">
									<table class="no-border">
										<tr>
											<td class="k">PR No.</td>
											<td class="v"><?php echo htmlspecialchars($pr_no); ?></td>
										</tr>
										<tr>
											<td class="k">PO No.</td>
											<td class="v"><?php echo htmlspecialchars($po_no); ?></td>
										</tr>
									</table>
								</td>
								<td class="pair pair-right">
									<table class="no-border">
										<tr>
											<td class="k">Invoice</td>
											<td class="v"><?php echo htmlspecialchars($invoice_no); ?></td>
										</tr>
										<tr>
											<td class="k">Received</td>
											<td class="v"><?php echo htmlspecialchars($pr_date); ?></td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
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
				<strong><?php echo htmlspecialchars((string)($warehouse['warehouse_name'] ?? '-')); ?></strong><br>
				<?php echo htmlspecialchars($addr($warehouse)); ?>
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
			$school_pack = purchase_school_line_groups($enriched);
			$school_grouped = !empty($school_pack['grouped']);
			$sr = 1;
			$render_groups = $school_grouped ? $school_pack['groups'] : array(array('school_name' => '', 'lines' => $enriched));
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
			<td class="center"><?php echo htmlspecialchars((string)(!empty($line['hsn']) ? $line['hsn'] : '-')); ?></td>
			<td><?php echo htmlspecialchars((string)$line['product_name']); ?></td>
			<td class="center"><?php echo $fmt($line['_gst_percent']); ?></td>
			<td class="right"><?php echo $fmtQty($line['receive_qty']); ?></td>
			<td class="center">Nos</td>
			<td class="right"><?php echo $fmt($line['rate']); ?></td>
			<td class="right"><?php echo $fmt($line['_basic']); ?></td>
		</tr>
		<?php endforeach; endforeach; ?>
		<?php for ($i = count($enriched); $i < 8; $i++): ?>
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
			<strong>Amount in Words:</strong><br>
			Rs : <?php echo htmlspecialchars($words); ?>
		</td>
		<td width="42%" style="padding:0;">
			<table class="totals" width="100%">
				<tr><td class="label">Total Basic</td><td class="right"><?php echo $fmt($basic); ?></td></tr>
				<tr><td class="label">Taxable</td><td class="right"><?php echo $fmt($taxable); ?></td></tr>
				<tr><td class="label">Total GST</td><td class="right"><?php echo $fmt($gst_total); ?></td></tr>
				<?php if ($t_effect > 0): ?>
				<tr><td class="label">Transport</td><td class="right"><?php echo $fmt($t_effect); ?></td></tr>
				<?php endif; ?>
				<tr><td class="label">Grand Total</td><td class="right"><strong><?php echo $fmt($grand); ?></strong></td></tr>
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
			$share_cgst = $same_state ? ($g['gst'] / 2) : 0;
			$share_sgst = $same_state ? ($g['gst'] - $share_cgst) : 0;
			$share_igst = $same_state ? 0 : $g['gst'];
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
</body>
</html>
