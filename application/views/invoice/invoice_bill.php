<?php

/**
 * Tax Invoice / Bill of Supply - -
 * Design based on kirtibook + shipping label
 * Logo from erp_clients (base64), seller GSTIN/PAN/name from erp_clients
 * Products displayed like shipping label: Bookset (with packages), Individual, Uniform
 */
$d = $data;
$shipping = isset($d['shipping']) ? $d['shipping'] : array();
$order_type_label = isset($d['order_type_label']) ? $d['order_type_label'] : 'Individual';
$items_arr = isset($d['items_arr']) ? $d['items_arr'] : array();
$cloth_product_ids = isset($d['cloth_product_ids']) && is_array($d['cloth_product_ids']) ? $d['cloth_product_ids'] : array();
$bookset_products = isset($d['bookset_products']) ? $d['bookset_products'] : array();
$order = isset($d['order_obj']) ? $d['order_obj'] : (object) array();
$products = isset($d['products']) ? $d['products'] : array();

// Customer details: name only (no school/place suffix like "Name (School …)")
$bill_name = isset($d['user_name']) ? trim((string) $d['user_name']) : '';
if ($bill_name === '' && !empty($shipping['name'])) {
  $bill_name = trim((string) $shipping['name']);
}
$bill_name = trim(preg_replace('/\s*\([^)]*\)\s*$/u', '', $bill_name));
$bill_name = trim(preg_replace('/\s*\(\s*\)\s*/', '', $bill_name));
$bill_phone = !empty($shipping['mobile_no']) ? $shipping['mobile_no'] : (isset($d['user_phone']) ? $d['user_phone'] : '');
$bill_email = !empty($shipping['email']) ? $shipping['email'] : (isset($d['user_email']) ? $d['user_email'] : '');
$bill_addr = !empty($shipping['address']) ? trim($shipping['address']) : '';
$bill_city = !empty($shipping['city']) ? $shipping['city'] : '';
$bill_state = !empty($shipping['state']) ? $shipping['state'] : '';
$bill_pincode = !empty($shipping['pincode']) ? $shipping['pincode'] : '';
$bill_country = !empty($shipping['country']) ? $shipping['country'] : 'India';
$bill_landmark = !empty($shipping['landmark']) ? $shipping['landmark'] : '';
$addr_parts = array_filter(array($bill_addr, $bill_city, $bill_state, $bill_pincode));
$full_address = trim(implode(', ', $addr_parts), ', ');
if ($full_address === '' && !empty($bill_country)) {
  $full_address = $bill_country;
} elseif ($full_address !== '' && !empty($bill_country) && stripos($full_address, $bill_country) === false) {
  $full_address .= ', ' . $bill_country;
}
if ($bill_landmark) {
  $full_address .= '. Landmark: ' . $bill_landmark;
}
$student_details = (!empty($d['student_details']) && is_array($d['student_details'])) ? $d['student_details'] : array();
$has_student_details = false;
foreach ($student_details as $_stu) {
  if (!is_array($_stu)) {
    continue;
  }
  $sf = isset($_stu['f_name']) ? trim((string) $_stu['f_name']) : '';
  $sl = isset($_stu['l_name']) ? trim((string) $_stu['l_name']) : '';
  $sr = isset($_stu['roll_number']) ? trim((string) $_stu['roll_number']) : '';
  if ($sf !== '' || $sl !== '' || $sr !== '') {
    $has_student_details = true;
    break;
  }
}
$is_pos_order = (isset($order->source) && strtolower((string) $order->source) === 'pos')
  || (isset($d['source']) && strtolower((string) $d['source']) === 'pos');

$place_of_supply = $bill_state ?: 'Maharashtra';
$is_igst = (stripos($place_of_supply, 'Maharashtra') === false) ? 1 : 0;

$currency = isset($d['currency_code']) ? $d['currency_code'] : '₹';
$logo_src = isset($d['logo_src']) ? $d['logo_src'] : '';
if (!empty($logo_src) && strpos($logo_src, 'data:') !== 0 && strpos($logo_src, 'http') !== 0) {
  $logo_path = $logo_src;
  $rel_path = ltrim(parse_url($logo_path, PHP_URL_PATH) ?: $logo_path, '/');
  $vendor_domain = !empty($d['vendor_domain']) ? $d['vendor_domain'] : '';

  $resolved = false;
  // 1. Check local filesystem relative to FCPATH
  if (defined('FCPATH')) {
    $candidate_files = array(
      FCPATH . $rel_path,
      dirname(FCPATH) . '/' . $rel_path,
      dirname(FCPATH) . '/frontend/' . $rel_path,
      dirname(FCPATH) . '/public_html/' . $rel_path,
    );
    if (!empty($vendor_domain)) {
      $candidate_files[] = dirname(FCPATH) . '/' . $vendor_domain . '/' . $rel_path;
      $candidate_files[] = dirname(FCPATH) . '/' . $vendor_domain . '-front/' . $rel_path;
    }
    foreach ($candidate_files as $f) {
      if (!empty($f) && is_file($f)) {
        $cd = @file_get_contents($f);
        if ($cd !== false && strlen($cd) > 0) {
          $info = @getimagesize($f);
          $mime = ($info && isset($info['mime'])) ? $info['mime'] : 'image/png';
          $logo_src = 'data:' . $mime . ';base64,' . base64_encode($cd);
          $resolved = true;
          break;
        }
      }
    }
  }

  // 2. If not found locally on disk, fetch via HTTPS from vendor domain
  if (!$resolved && !empty($vendor_domain)) {
    $remote_url = 'https://' . rtrim($vendor_domain, '/') . '/' . $rel_path;
    $img = false;
    if (function_exists('curl_init')) {
      $ch = curl_init($remote_url);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
      curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
      curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
      curl_setopt($ch, CURLOPT_TIMEOUT, 4);
      $res = curl_exec($ch);
      $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
      curl_close($ch);
      if ($code == 200 && $res !== false && strlen($res) > 0) {
        $img = $res;
      }
    }
    if ($img === false && ini_get('allow_url_fopen')) {
      $ctx = stream_context_create(array('ssl' => array('verify_peer' => false, 'verify_peer_name' => false)));
      $img = @file_get_contents($remote_url, false, $ctx);
    }
    if ($img !== false && strlen($img) > 0) {
      $mime = 'image/png';
      if (substr($img, 0, 3) === "\xFF\xD8\xFF") {
        $mime = 'image/jpeg';
      }
      $logo_src = 'data:' . $mime . ';base64,' . base64_encode($img);
      if (defined('FCPATH')) {
        $target = FCPATH . $rel_path;
        @mkdir(dirname($target), 0775, true);
        @file_put_contents($target, $img);
      }
      $resolved = true;
    }
    if (!$resolved) {
      $logo_src = $remote_url;
    }
  }
}

$company_name = !empty($d['company_name']) ? $d['company_name'] : '-';
$company_address = isset($d['company_address']) ? $d['company_address'] : '';
$company_gstin = !empty($d['company_gstin']) ? $d['company_gstin'] : '-';
$company_pan = !empty($d['company_pan']) ? $d['company_pan'] : '-';
$company_phone = isset($d['company_phone']) ? $d['company_phone'] : '';
$shop_2_address = isset($d['shop_2_address']) ? trim($d['shop_2_address']) : '';

// Total invoice value for calculations
$total_invoice_value = isset($d['payable_amt']) ? floatval($d['payable_amt']) : 0;
if ($total_invoice_value <= 0 && !empty($products)) {
  foreach ($products as $p)
    $total_invoice_value += isset($p['total_price']) ? floatval($p['total_price']) : 0;
}

// Payment method display logic
$pm = isset($order->payment_method) ? strtolower(trim((string) $order->payment_method)) : (isset($d['payment_method']) ? strtolower(trim((string) $d['payment_method'])) : '');
$payment_method_display = 'Online Payment';
if ($pm === 'cod') {
  $payment_method_display = 'Cash on Delivery';
} elseif ($pm === 'payment_at_school' || $pm === 'payment_at_scho') {
  $payment_method_display = 'Payment at School';
} elseif ($pm === 'cash' || $pm === 'cash_payment') {
  $payment_method_display = 'Cash';
} elseif ($pm === 'upi' || $pm === 'upi_payment') {
  $payment_method_display = $is_pos_order ? 'UPI Scanner' : 'UPI';
} elseif ($pm === 'card' || $pm === 'card_payment') {
  $payment_method_display = $is_pos_order ? 'Card Machine' : 'Card';
} elseif ($pm === 'pending') {
  $payment_method_display = 'Payment Pending';
} elseif ($pm === 'ccavenue' || $pm === 'razorpay' || $pm === 'online') {
  $payment_method_display = 'Online Payment';
} elseif (!empty($pm)) {
  $payment_method_display = ucwords(str_replace('_', ' ', $pm));
} else {
  $payment_method_display = '-';
}

$txn_details = array();
if (!empty($order->txn_id)) {
  $txn_details[] = 'Txn ID: ' . $order->txn_id;
}
if (!empty($order->payment_id)) {
  $txn_details[] = 'Payment ID: ' . $order->payment_id;
}
if (!empty($order->razorpay_order_id)) {
  $txn_details[] = 'Razorpay Order: ' . $order->razorpay_order_id;
}
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <?php $is_html_preview = !empty($d['html_preview']); ?>
  <style>
    @page {
      margin: 12mm 10mm 12mm 10mm;
    }
    html, body {
      margin: 0;
      padding: 0;
    }
    body.invoice {
      font-family: 'IBM Plex Sans', 'DejaVu Sans', 'Segoe UI', sans-serif;
      font-size: 10px;
      color: #1f2937;
      margin: 0;
      padding: 0;
      line-height: 1.35;
      background: #fff;
      box-sizing: border-box;
    }
    <?php if ($is_html_preview): ?>
    body.invoice {
      padding: 24px 16px;
      background: #e5e7eb;
    }
    #page-wrap {
      max-width: 820px;
      margin: 0 auto;
      padding: 20px 18px 22px;
      background: #fff;
      border: 1px solid #94a3b8;
      box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
    }
    <?php else: ?>
    #page-wrap {
      width: 100%;
      margin: 0;
      padding: 0;
      border: none;
      background: #fff;
    }
    <?php endif; ?>
    body.invoice p { margin: 0; padding: 0; }
    .logo { max-height: 56px; max-width: 180px; }
    .logo-placeholder {
      display: inline-block;
      width: 150px;
      height: 48px;
      max-width: 100%;
      box-sizing: border-box;
      border: 1.5px dashed #94a3b8;
      border-radius: 6px;
      background: #f8fafc;
      color: #64748b;
      font-size: 10px;
      font-weight: bold;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      text-align: center;
      line-height: 48px;
    }
    .m-t-10 { margin-top: 8px; }
    .table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
      box-sizing: border-box;
    }
    .table th {
      border: 1px solid #94a3b8;
      padding: 7px 6px;
      background: #f1f5f9;
      color: #0f172a;
      text-align: center;
      font-weight: bold;
      font-size: 9px;
    }
    .table td {
      border: 1px solid #cbd5e1;
      padding: 7px 8px;
      vertical-align: top;
    }
    .text-left { text-align: left; }
    .text-right { text-align: right; }
    .text-center { text-align: center; }
    .bold { font-weight: bold; }
    #page-wrap {
      width: 100%;
      box-sizing: border-box;
    }
    .book-pack { font-size: 9.5px; color: #334155; }
    .inv-title {
      margin: 0;
      font-size: 16px;
      color: #0f172a;
      letter-spacing: 0.6px;
      text-transform: uppercase;
    }
    .inv-sub { font-size: 8.5px; color: #64748b; display: block; margin-top: 3px; }
    .meta-box th {
      background: #e2e8f0;
      font-size: 8.5px;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      padding: 4px 8px;
      text-align: left;
    }
    .meta-box > tbody > tr > td {
      padding: 0;
      vertical-align: top;
    }
    .meta-panel {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }
    .meta-panel td {
      border: none !important;
      padding: 1px 8px;
      vertical-align: top;
      font-size: 9.5px;
      line-height: 1.25;
    }
    .meta-panel tr:first-child td { padding-top: 5px; }
    .meta-panel tr:last-child td { padding-bottom: 5px; }
    .meta-panel .meta-lbl {
      width: 58px;
      color: #64748b;
      font-size: 8px;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 0.02em;
      white-space: nowrap;
      padding-right: 6px;
    }
    .meta-panel .meta-val {
      color: #0f172a;
      font-weight: bold;
      word-wrap: break-word;
      overflow-wrap: break-word;
    }
    .meta-panel .meta-val.meta-val-soft {
      font-weight: normal;
      color: #334155;
    }
    .meta-section {
      margin: 0;
      padding: 3px 8px 2px;
      border-top: 1px solid #e2e8f0;
      color: #64748b;
      font-size: 8px;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }
    .kv { margin: 0 0 5px 0; }
    .kv .lbl {
      display: inline-block;
      min-width: 58px;
      color: #64748b;
      font-size: 8.5px;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 0.03em;
      vertical-align: top;
    }
    .kv .val {
      display: inline;
      color: #0f172a;
      font-weight: bold;
      font-size: 10px;
    }
    .kv-block .val { display: block; margin-top: 2px; font-weight: normal; line-height: 1.4; }
    .kv-block .val b { font-weight: bold; }
    .order-strip td {
      background: #f8fafc;
      border: 1px solid #cbd5e1;
      padding: 8px 10px;
    }
    .order-strip .chip-lbl {
      display: block;
      font-size: 8px;
      color: #64748b;
      font-weight: bold;
      text-transform: uppercase;
      margin-bottom: 2px;
    }
    .order-strip .chip-val {
      display: block;
      font-size: 10px;
      font-weight: bold;
      color: #0f172a;
    }
    .items-table th { font-size: 8.5px; padding: 6px 4px; }
    .items-table td { font-size: 9.5px; padding: 6px 5px; }
    .group-row td {
      background: #e2e8f0 !important;
      font-weight: bold;
      font-size: 9.5px;
      color: #0f172a;
      padding: 7px 8px !important;
    }
    .group-row .group-meta {
      display: inline;
      margin-left: 6px;
      font-weight: normal;
      font-size: 8.5px;
      color: #475569;
    }
    .pkg-row td {
      background: #f8fafc !important;
      font-weight: bold;
      font-size: 9.5px;
    }
    .prod-row td {
      font-size: 9px;
      color: #334155;
    }
    .prod-row .prod-indent {
      display: inline-block;
      padding-left: 12px;
    }
    .total-row td {
      background: #f1f5f9 !important;
      font-weight: bold;
      font-size: 10px;
    }
    .words-row td { background: #fff; font-size: 9.5px; }
    .footer-note { font-size: 8.5px; color: #475569; line-height: 1.45; }
  </style>
</head>

<body class="invoice">
  <div class="panel-body" id="page-wrap">
    <?php
    $order_date_raw = isset($d['order_date']) ? $d['order_date'] : '';
    $date_parts = explode('|', $order_date_raw);
    $date_str = trim($date_parts[0]);
    $time_str = isset($date_parts[1]) ? trim($date_parts[1]) : '';
    ?>
    <table class="invoice-header" style="width: 100%; border-collapse: collapse; margin: 0 0 8px 0;">
      <tr>
        <td style="width: 34%; text-align: left; vertical-align: middle; padding: 0;">
          <?php if (!empty($logo_src)): ?>
            <img src="<?= htmlspecialchars($logo_src) ?>" alt="Logo" class="logo" style="display: block;">
          <?php elseif (!empty($d['logo_placeholder'])): ?>
            <div class="logo-placeholder">Company logo</div>
          <?php else: ?>
            <p style="font-size: 15px; color: #0f172a; margin: 0;"><b><?= htmlspecialchars($company_name) ?></b></p>
          <?php endif; ?>
        </td>
        <td style="width: 32%; text-align: center; vertical-align: middle; padding: 0 6px;">
          <?php
          $doc_title = !empty($d['document_title']) ? trim((string) $d['document_title']) : 'Tax Invoice';
          if ($doc_title === '') {
            $doc_title = 'Tax Invoice';
          }
          $doc_sub = 'Original for Recipient' . ($is_pos_order ? ' · POS Counter' : '');
          ?>
          <h1 class="inv-title"><?= htmlspecialchars($doc_title) ?></h1>
          <span class="inv-sub"><?= htmlspecialchars($doc_sub) ?></span>
        </td>
        <td style="width: 34%; text-align: right; vertical-align: middle; padding: 0; font-size: 10px; line-height: 1.55;">
          <div><span style="color:#64748b;">Invoice No</span><br><b><?= htmlspecialchars(isset($d['invoice_no']) ? $d['invoice_no'] : '-') ?></b></div>
          <div style="margin-top: 6px;"><span style="color:#64748b;">Invoice Date</span><br><b><?= htmlspecialchars(isset($d['invoice_date']) ? $d['invoice_date'] : '-') ?></b></div>
        </td>
      </tr>
    </table>

    <table class="table meta-box" style="margin-bottom: 8px;">
      <thead>
        <tr>
          <th style="width: 50%;">Sold By</th>
          <th style="width: 50%;">Customer details</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="text-left">
            <table class="meta-panel">
              <tr>
                <td class="meta-lbl">Name</td>
                <td class="meta-val"><?= htmlspecialchars($company_name) ?></td>
              </tr>
              <?php if ($company_address): ?>
              <tr>
                <td class="meta-lbl">Address</td>
                <td class="meta-val meta-val-soft"><?= htmlspecialchars($company_address) ?></td>
              </tr>
              <?php endif; ?>
              <?php if ($company_phone): ?>
              <tr>
                <td class="meta-lbl">Contact</td>
                <td class="meta-val"><?= htmlspecialchars($company_phone) ?></td>
              </tr>
              <?php endif; ?>
              <tr>
                <td class="meta-lbl">PAN</td>
                <td class="meta-val"><?= htmlspecialchars($company_pan) ?></td>
              </tr>
              <tr>
                <td class="meta-lbl">GSTIN</td>
                <td class="meta-val"><?= htmlspecialchars($company_gstin) ?></td>
              </tr>
            </table>
          </td>
          <td class="text-left">
            <table class="meta-panel">
              <tr>
                <td class="meta-lbl">Name</td>
                <td class="meta-val"><?= htmlspecialchars($bill_name !== '' ? $bill_name : '-') ?></td>
              </tr>
              <tr>
                <td class="meta-lbl">Phone</td>
                <td class="meta-val"><?= htmlspecialchars($bill_phone !== '' ? $bill_phone : '-') ?></td>
              </tr>
              <tr>
                <td class="meta-lbl">Email</td>
                <td class="meta-val"><?= htmlspecialchars($bill_email !== '' ? $bill_email : '-') ?></td>
              </tr>
            </table>
            <?php if ($has_student_details): ?>
              <div class="meta-section">Student details</div>
              <table class="meta-panel">
                <?php
                $stu_shown = 0;
                $stu_total = 0;
                foreach ($student_details as $_s) {
                  if (!is_array($_s)) {
                    continue;
                  }
                  $_sf = isset($_s['f_name']) ? trim((string) $_s['f_name']) : '';
                  $_sl = isset($_s['l_name']) ? trim((string) $_s['l_name']) : '';
                  $_sr = isset($_s['roll_number']) ? trim((string) $_s['roll_number']) : '';
                  if ($_sf !== '' || $_sl !== '' || $_sr !== '') {
                    $stu_total++;
                  }
                }
                foreach ($student_details as $stu):
                  if (!is_array($stu)) {
                    continue;
                  }
                  $stu_first = isset($stu['f_name']) ? trim((string) $stu['f_name']) : '';
                  $stu_last = isset($stu['l_name']) ? trim((string) $stu['l_name']) : '';
                  $stu_roll = isset($stu['roll_number']) ? trim((string) $stu['roll_number']) : '';
                  if ($stu_first === '' && $stu_last === '' && $stu_roll === '') {
                    continue;
                  }
                  $stu_shown++;
                ?>
                <tr>
                  <td class="meta-lbl">Name</td>
                  <td class="meta-val"><?= htmlspecialchars($stu_first !== '' ? $stu_first : '-') ?></td>
                </tr>
                <tr>
                  <td class="meta-lbl">Last name</td>
                  <td class="meta-val"><?= htmlspecialchars($stu_last !== '' ? $stu_last : '-') ?></td>
                </tr>
                <tr>
                  <td class="meta-lbl">Roll number</td>
                  <td class="meta-val"><?= htmlspecialchars($stu_roll !== '' ? $stu_roll : '-') ?></td>
                </tr>
                <?php if ($stu_shown < $stu_total): ?>
                <tr><td colspan="2" style="height:6px; padding:0; border:none;"></td></tr>
                <?php endif; ?>
                <?php endforeach; ?>
              </table>
            <?php endif; ?>
          </td>
        </tr>
      </tbody>
    </table>

    <table class="order-strip" style="width:100%; border-collapse:collapse; margin-bottom: 10px;">
      <tr>
        <td style="width:20%;">
          <span class="chip-lbl">Order No</span>
          <span class="chip-val"><?= htmlspecialchars(isset($d['order_unique_id']) ? $d['order_unique_id'] : (isset($order->order_unique_id) ? $order->order_unique_id : '-')) ?></span>
        </td>
        <td style="width:22%;">
          <span class="chip-lbl">Order Date</span>
          <span class="chip-val"><?= htmlspecialchars($date_str) ?><?= $time_str !== '' ? ', ' . htmlspecialchars($time_str) : '' ?></span>
        </td>
        <td style="width:20%;">
          <span class="chip-lbl">Payment</span>
          <span class="chip-val"><?= htmlspecialchars($payment_method_display) ?></span>
        </td>
        <td style="width:20%;">
          <span class="chip-lbl">Place of Supply</span>
          <span class="chip-val"><?= htmlspecialchars($place_of_supply) ?></span>
        </td>
        <td style="width:18%;">
          <span class="chip-lbl">Txn / Payment ID</span>
          <span class="chip-val" style="font-size:9px; word-break:break-all;">
            <?php
            $txn_show = '-';
            if (!empty($order->payment_id)) $txn_show = $order->payment_id;
            elseif (!empty($order->txn_id)) $txn_show = $order->txn_id;
            echo htmlspecialchars($txn_show);
            ?>
          </span>
        </td>
      </tr>
    </table>

    <table id="invoice_1" class="table items-table" style="margin-top: 2px;">
      <thead>
        <tr>
          <th rowspan="2" style="width:4%;">#</th>
          <th rowspan="2" class="text-left" style="width:<?= $is_igst ? '34%' : '28%' ?>;">Description</th>
          <th rowspan="2" style="width:9%;">HSN</th>
          <th rowspan="2" class="text-right" style="width:9%;">Rate</th>
          <th rowspan="2" style="width:5%;">Qty</th>
          <th rowspan="2" class="text-right" style="width:10%;">Taxable</th>
          <?php if ($is_igst): ?>
            <th colspan="2" style="width:14%;">IGST</th>
          <?php else: ?>
            <th colspan="2" style="width:12%;">CGST</th>
            <th colspan="2" style="width:12%;">SGST</th>
          <?php endif; ?>
          <th rowspan="2" class="text-right" style="width:<?= $is_igst ? '15%' : '11%' ?>;">Amount</th>
        </tr>
        <tr>
          <?php if ($is_igst): ?>
            <th style="width:5%;">%</th>
            <th class="text-right" style="width:9%;">Amt</th>
          <?php else: ?>
            <th style="width:4%;">%</th>
            <th class="text-right" style="width:8%;">Amt</th>
            <th style="width:4%;">%</th>
            <th class="text-right" style="width:8%;">Amt</th>
          <?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php
        $sr = 1;
        $total_qty = 0;
        $total_taxable = 0;
        $total_gst = 0;
        $total_incl = 0;
        // Must match real column count (IGST=9, CGST/SGST=11) or Dompdf clips the right border
        $colspan_all = $is_igst ? 9 : 11;

        $inv_clean_title = function ($name) {
          $name = trim((string) $name);
          // POS titles: "Bookset — Package"; keep bookset only
          if (strpos($name, '—') !== false) {
            $bits = preg_split('/\s*—\s*/u', $name, 2);
            $name = trim($bits[0]);
          } elseif (strpos($name, ' - ') !== false && preg_match('/\s+-\s+.+/u', $name)) {
            // only split when right side looks like a package label (short)
          }
          $name = preg_replace('/\s*\((with|without)\s+products\)\s*/iu', ' ', $name);
          $name = preg_replace('/\s+/u', ' ', $name);
          return trim($name);
        };

        $inv_gst_split = function ($tp, $gst_pct, $gst_amt_hint = null) {
          $tp = (float) $tp;
          $gst_pct = (float) $gst_pct;
          if ($gst_amt_hint !== null && (float) $gst_amt_hint > 0) {
            $gst_amt = (float) $gst_amt_hint;
          } else {
            $gst_amt = ($gst_pct > 0) ? ($tp * ($gst_pct / 100) / (1 + ($gst_pct / 100))) : 0;
          }
          return array($tp - $gst_amt, $gst_amt);
        };

        $inv_pkg_price = function ($pkg, $line_qty = 1, $item_total = 0) {
          $line_qty = max(1, (int) $line_qty);
          foreach (array('package_offer_price', 'package_price', 'selling_price', 'price', 'total_price') as $k) {
            if (isset($pkg[$k]) && (float) $pkg[$k] > 0) {
              // item/line totals are already for the ordered qty
              if ($k === 'total_price') {
                return (float) $pkg[$k];
              }
              return (float) $pkg[$k] * $line_qty;
            }
          }
          if ((float) $item_total > 0) {
            return (float) $item_total;
          }
          return 0.0;
        };

        $inv_map_products_from_json = function ($products, $pkg, $line_qty) {
          $out = array();
          if (empty($products) || !is_array($products)) {
            return $out;
          }
          $pkg_gst = isset($pkg['gst']) ? (float) $pkg['gst'] : (isset($pkg['product_gst']) ? (float) $pkg['product_gst'] : 0);
          $pkg_hsn = !empty($pkg['hsn']) ? $pkg['hsn'] : '4901';
          foreach ($products as $p) {
            if (!is_array($p)) {
              continue;
            }
            $pq = isset($p['quantity']) ? max(1, (int) $p['quantity']) : max(1, (int) $line_qty);
            $pt = 0.0;
            if (isset($p['total_price']) && (float) $p['total_price'] > 0) {
              $pt = (float) $p['total_price'];
            } elseif (isset($p['unit_price'])) {
              $pt = (float) $p['unit_price'] * $pq;
            }
            $out[] = array(
              'name' => !empty($p['display_name']) ? $p['display_name'] : (!empty($p['product_name']) ? $p['product_name'] : 'Product'),
              'qty' => $pq,
              'total_price' => $pt,
              'gst_pct' => isset($p['gst']) ? (float) $p['gst'] : $pkg_gst,
              'hsn' => !empty($p['hsn']) ? $p['hsn'] : $pkg_hsn,
            );
          }
          return $out;
        };

        $inv_map_products_from_bp = function ($plist, $line_qty = 1, $scale_catalog = false) {
          $out = array();
          $line_qty = max(1, (int) $line_qty);
          foreach ($plist as $bp) {
            $pq = isset($bp->quantity) ? max(1, (int) $bp->quantity) : 1;
            $pt = isset($bp->total_price) ? (float) $bp->total_price : 0;
            if ($pt <= 0 && isset($bp->unit_price)) {
              $pt = (float) $bp->unit_price * $pq;
            }
            if ($scale_catalog) {
              $pq = $pq * $line_qty;
              $pt = $pt * $line_qty;
            }
            $out[] = array(
              'name' => !empty($bp->product_name) ? $bp->product_name : (!empty($bp->display_name) ? $bp->display_name : 'Product'),
              'qty' => $pq,
              'total_price' => $pt,
              'gst_pct' => isset($bp->gst) ? (float) $bp->gst : 0,
              'hsn' => !empty($bp->hsn) ? $bp->hsn : '4901',
            );
          }
          return $out;
        };

        // Index snapshot products by package (ordered products preferred)
        $bp_by_pkg = array();
        if (!empty($bookset_products)) {
          foreach ($bookset_products as $bp) {
            $pid = isset($bp->package_id) ? (int) $bp->package_id : 0;
            if (!isset($bp_by_pkg[$pid])) {
              $bp_by_pkg[$pid] = array();
            }
            $bp_by_pkg[$pid][] = $bp;
          }
        }

        // Build bookset hierarchy — merge POS multi-row packages into one bookset group
        $bookset_groups = array();
        $bookset_group_index = array();
        if ($order_type_label == 'Bookset' && !empty($items_arr)) {
          foreach ($items_arr as $item) {
            $ot = isset($item->order_type) ? strtolower(trim((string) $item->order_type)) : '';
            if (!in_array($ot, array('bookset', 'package', 'bookset_package'), true) && empty($item->bookset_packages_json) && empty($item->bookset_id)) {
              continue;
            }

            $json = array();
            if (!empty($item->bookset_packages_json)) {
              $decoded = json_decode($item->bookset_packages_json, true);
              if (is_array($decoded)) {
                $json = $decoded;
              }
            }

            $bookset_id = !empty($json['bookset_id']) ? (int) $json['bookset_id'] : (!empty($item->bookset_id) ? (int) $item->bookset_id : (!empty($item->product_id) ? (int) $item->product_id : 0));
            $raw_bs_name = '';
            if (!empty($json['bookset_name'])) {
              $raw_bs_name = $json['bookset_name'];
            } elseif (!empty($item->bookset_name)) {
              $raw_bs_name = $item->bookset_name;
            } elseif (!empty($item->product_title)) {
              $raw_bs_name = $item->product_title;
            } else {
              $raw_bs_name = 'Bookset';
            }
            $bs_name = $inv_clean_title($raw_bs_name);

            $school_name = !empty($item->school_name) ? trim((string) $item->school_name) : (!empty($order->school_name) ? trim((string) $order->school_name) : '');
            $grade_name = !empty($item->grade_name) ? trim((string) $item->grade_name) : '';
            if ($grade_name === '' && !empty($item->grade) && !is_numeric($item->grade)) {
              $grade_name = trim((string) $item->grade);
            }
            if ($grade_name === '' && !empty($order->grade_name)) {
              $grade_name = trim((string) $order->grade_name);
            }
            $board_name = !empty($item->board_name) ? trim((string) $item->board_name) : (!empty($order->board_name) ? trim((string) $order->board_name) : '');
            $class_name = !empty($item->class_name) ? trim((string) $item->class_name) : '';
            if ($class_name === '' && $grade_name !== '') {
              $class_name = $grade_name;
            }

            $line_qty = isset($item->product_qty) ? max(1, (int) $item->product_qty) : 1;
            $item_total = isset($item->total_price) ? (float) $item->total_price : 0;
            $item_gst_pct = isset($item->product_gst) ? (float) $item->product_gst : 0;
            $item_hsn = !empty($item->hsn) ? $item->hsn : '4901';

            $selected_ids = array();
            if (!empty($item->package_id)) {
              $selected_ids = array_values(array_filter(array_map('trim', explode(',', (string) $item->package_id))));
            }

            $packages_list = (!empty($json['packages']) && is_array($json['packages'])) ? $json['packages'] : array();
            $packages_out = array();

            if (!empty($packages_list)) {
              foreach ($packages_list as $pkg) {
                if (!is_array($pkg)) {
                  continue;
                }
                $pkg_id = isset($pkg['package_id']) ? (string) $pkg['package_id'] : '';
                if (!empty($selected_ids) && $pkg_id !== '' && !in_array($pkg_id, $selected_ids, true) && !in_array((string) (int) $pkg_id, $selected_ids, true)) {
                  continue;
                }

                // Prefer ordered snapshot products; else JSON products
                $pkg_products = array();
                if (!empty($bp_by_pkg[(int) $pkg_id])) {
                  $pkg_products = $inv_map_products_from_bp($bp_by_pkg[(int) $pkg_id], $line_qty, false);
                } elseif (!empty($pkg['products'])) {
                  $pkg_products = $inv_map_products_from_json($pkg['products'], $pkg, $line_qty);
                }

                $pkg_price = $inv_pkg_price($pkg, $line_qty, $item_total);
                if ($pkg_price <= 0 && !empty($bp_by_pkg[(int) $pkg_id][0]->package_price)) {
                  $pkg_price = (float) $bp_by_pkg[(int) $pkg_id][0]->package_price * $line_qty;
                }
                if ($pkg_price <= 0 && !empty($pkg_products)) {
                  foreach ($pkg_products as $pp) {
                    $pkg_price += (float) $pp['total_price'];
                  }
                }

                $packages_out[] = array(
                  'id' => $pkg_id,
                  'name' => !empty($pkg['package_name']) ? $pkg['package_name'] : 'Package',
                  'qty' => $line_qty,
                  'total_price' => $pkg_price,
                  'gst_pct' => isset($pkg['gst']) ? (float) $pkg['gst'] : $item_gst_pct,
                  'hsn' => !empty($pkg['hsn']) ? $pkg['hsn'] : $item_hsn,
                  'products' => $pkg_products,
                );
              }
            } elseif (!empty($selected_ids)) {
              foreach ($selected_ids as $pkg_id) {
                $pkg_products = array();
                $pkg_name = 'Package';
                $pkg_price = $item_total;
                $pkg_gst = $item_gst_pct;
                $pkg_hsn = $item_hsn;
                if (!empty($bp_by_pkg[(int) $pkg_id])) {
                  $plist = $bp_by_pkg[(int) $pkg_id];
                  $pkg_name = !empty($plist[0]->package_name) ? $plist[0]->package_name : $pkg_name;
                  if (!empty($plist[0]->package_price)) {
                    $pkg_price = (float) $plist[0]->package_price * $line_qty;
                  }
                  $pkg_products = $inv_map_products_from_bp($plist, $line_qty, false);
                  if ($pkg_price <= 0) {
                    foreach ($pkg_products as $pp) {
                      $pkg_price += (float) $pp['total_price'];
                    }
                  }
                  if (isset($plist[0]->gst)) {
                    $pkg_gst = (float) $plist[0]->gst;
                  }
                  if (!empty($plist[0]->hsn)) {
                    $pkg_hsn = $plist[0]->hsn;
                  }
                }
                $packages_out[] = array(
                  'id' => $pkg_id,
                  'name' => $pkg_name,
                  'qty' => $line_qty,
                  'total_price' => $pkg_price,
                  'gst_pct' => $pkg_gst,
                  'hsn' => $pkg_hsn,
                  'products' => $pkg_products,
                );
              }
            }

            if (empty($packages_out)) {
              $packages_out[] = array(
                'id' => !empty($selected_ids) ? $selected_ids[0] : 0,
                'name' => $bs_name,
                'qty' => $line_qty,
                'total_price' => $item_total,
                'gst_pct' => $item_gst_pct,
                'hsn' => $item_hsn,
                'products' => array(),
              );
            }

            // Show nested products whenever they exist (POS often stores has_products=0 incorrectly)
            $any_prod = false;
            foreach ($packages_out as $po) {
              if (!empty($po['products'])) {
                $any_prod = true;
                break;
              }
            }
            $has_products_flag = $any_prod ? 1 : (isset($item->has_products) ? (int) $item->has_products : 0);

            $group_key = $bookset_id > 0 ? ('bs:' . $bookset_id) : ('name:' . strtolower($bs_name));
            if (isset($bookset_group_index[$group_key])) {
              $gi = $bookset_group_index[$group_key];
              foreach ($packages_out as $po) {
                $bookset_groups[$gi]['packages'][] = $po;
              }
              if ($bookset_groups[$gi]['school'] === '' && $school_name !== '') {
                $bookset_groups[$gi]['school'] = $school_name;
              }
              if ($bookset_groups[$gi]['grade'] === '' && $grade_name !== '') {
                $bookset_groups[$gi]['grade'] = $grade_name;
              }
              if ($bookset_groups[$gi]['board'] === '' && $board_name !== '') {
                $bookset_groups[$gi]['board'] = $board_name;
              }
              if ($bookset_groups[$gi]['class'] === '' && $class_name !== '') {
                $bookset_groups[$gi]['class'] = $class_name;
              }
              if ($any_prod) {
                $bookset_groups[$gi]['has_products'] = true;
              }
            } else {
              $bookset_group_index[$group_key] = count($bookset_groups);
              $bookset_groups[] = array(
                'name' => $bs_name,
                'school' => $school_name,
                'grade' => $grade_name,
                'board' => $board_name,
                'class' => $class_name,
                'has_products' => (int) $has_products_flag === 1,
                'packages' => $packages_out,
              );
            }
          }
        }

        if (!empty($bookset_groups)) {
          foreach ($bookset_groups as $group) {
            $header = $group['name'];
            if (!empty($group['school'])) {
              $header .= ' — ' . $group['school'];
            }
            $meta_bits = array();
            if (!empty($group['board'])) {
              $meta_bits[] = 'Board: ' . $group['board'];
            }
            if (!empty($group['grade'])) {
              $meta_bits[] = 'Grade: ' . $group['grade'];
            }
            if (!empty($group['class']) && $group['class'] !== $group['grade']) {
              $meta_bits[] = 'Class: ' . $group['class'];
            } elseif (!empty($group['class']) && empty($group['grade'])) {
              $meta_bits[] = 'Class: ' . $group['class'];
            }
            ?>
            <tr class="group-row">
              <td colspan="<?= $colspan_all ?>" class="text-left">
                <?= htmlspecialchars($header) ?><?php if (!empty($meta_bits)): ?><span class="group-meta">· <?= htmlspecialchars(implode(' · ', $meta_bits)) ?></span><?php endif; ?>
              </td>
            </tr>
            <?php
            foreach ($group['packages'] as $pkg) {
              // Nest products whenever present (DB has_products is often 0 on POS)
              $with_products = !empty($pkg['products']);
              $bill_products = false;
              if ($with_products) {
                $prod_sum = 0.0;
                foreach ($pkg['products'] as $prod) {
                  $prod_sum += (float) $prod['total_price'];
                }
                // Bill product lines when they match / carry the charged package amount
                $bill_products = ((float) $pkg['total_price'] <= 0 && $prod_sum > 0)
                  || (abs($prod_sum - (float) $pkg['total_price']) < 0.05 && $prod_sum > 0);
              }

              if ($bill_products) {
                ?>
                <tr class="pkg-row">
                  <td class="text-left" colspan="<?= $colspan_all ?>">
                    Package: <?= htmlspecialchars($pkg['name']) ?>
                  </td>
                </tr>
                <?php
                foreach ($pkg['products'] as $prod) {
                  $qty = (int) $prod['qty'];
                  $tp = (float) $prod['total_price'];
                  $gst_pct = (float) $prod['gst_pct'];
                  list($taxable, $gst_amt) = $inv_gst_split($tp, $gst_pct);
                  $hsn = $prod['hsn'];
                  $unit_rate = ($qty > 0) ? ($tp / $qty) : 0;
                  $total_qty += $qty;
                  $total_taxable += $taxable;
                  $total_gst += $gst_amt;
                  $total_incl += $tp;
                  ?>
                  <tr class="prod-row">
                    <td style="border: 1px solid #333; padding: 6px;"><?= $sr++ ?></td>
                    <td class="text-left" style="border: 1px solid #333; padding: 6px;">
                      <span class="prod-indent"><?= htmlspecialchars($prod['name']) ?></span>
                    </td>
                    <td style="border: 1px solid #333; padding: 6px;"><?= htmlspecialchars($hsn) ?></td>
                    <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($unit_rate) ?></td>
                    <td style="border: 1px solid #333; padding: 6px;"><?= $qty ?></td>
                    <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($taxable) ?></td>
                    <?php if ($is_igst): ?>
                      <td style="border: 1px solid #333; padding: 6px;"><?= $gst_pct ?></td>
                      <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt) ?></td>
                    <?php else: ?>
                      <td style="border: 1px solid #333; padding: 6px;"><?= ($gst_pct / 2) ?></td>
                      <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt / 2) ?></td>
                      <td style="border: 1px solid #333; padding: 6px;"><?= ($gst_pct / 2) ?></td>
                      <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt / 2) ?></td>
                    <?php endif; ?>
                    <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= $currency ?> <?= price_format_decimal($tp) ?></td>
                  </tr>
                  <?php
                }
              } else {
                // Bill package; nest products as detail when with-products
                $qty = (int) $pkg['qty'];
                $tp = (float) $pkg['total_price'];
                if ($tp <= 0 && $with_products) {
                  foreach ($pkg['products'] as $prod) {
                    $tp += (float) $prod['total_price'];
                  }
                }
                $gst_pct = (float) $pkg['gst_pct'];
                list($taxable, $gst_amt) = $inv_gst_split($tp, $gst_pct);
                $hsn = $pkg['hsn'];
                $unit_rate = ($qty > 0) ? ($tp / $qty) : 0;
                $total_qty += $qty;
                $total_taxable += $taxable;
                $total_gst += $gst_amt;
                $total_incl += $tp;
                ?>
                <tr class="pkg-row">
                  <td style="border: 1px solid #333; padding: 6px;"><?= $sr++ ?></td>
                  <td class="text-left" style="border: 1px solid #333; padding: 6px;"><?= htmlspecialchars($pkg['name']) ?></td>
                  <td style="border: 1px solid #333; padding: 6px;"><?= htmlspecialchars($hsn) ?></td>
                  <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($unit_rate) ?></td>
                  <td style="border: 1px solid #333; padding: 6px;"><?= $qty ?></td>
                  <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($taxable) ?></td>
                  <?php if ($is_igst): ?>
                    <td style="border: 1px solid #333; padding: 6px;"><?= $gst_pct ?></td>
                    <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt) ?></td>
                  <?php else: ?>
                    <td style="border: 1px solid #333; padding: 6px;"><?= ($gst_pct / 2) ?></td>
                    <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt / 2) ?></td>
                    <td style="border: 1px solid #333; padding: 6px;"><?= ($gst_pct / 2) ?></td>
                    <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt / 2) ?></td>
                  <?php endif; ?>
                  <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= $currency ?> <?= price_format_decimal($tp) ?></td>
                </tr>
                <?php
                if ($with_products) {
                  foreach ($pkg['products'] as $prod) {
                    ?>
                    <tr class="prod-row">
                      <td style="border: 1px solid #333; padding: 6px;"></td>
                      <td class="text-left" style="border: 1px solid #333; padding: 6px;">
                        <span class="prod-indent"><?= htmlspecialchars($prod['name']) ?></span>
                      </td>
                      <td style="border: 1px solid #333; padding: 6px;"><?= htmlspecialchars($prod['hsn']) ?></td>
                      <td class="text-right" style="border: 1px solid #333; padding: 6px;">-</td>
                      <td style="border: 1px solid #333; padding: 6px;"><?= (int) $prod['qty'] ?></td>
                      <td class="text-right" style="border: 1px solid #333; padding: 6px;">-</td>
                      <?php if ($is_igst): ?>
                        <td colspan="2" style="border: 1px solid #333; padding: 6px;">-</td>
                      <?php else: ?>
                        <td colspan="4" style="border: 1px solid #333; padding: 6px;">-</td>
                      <?php endif; ?>
                      <td class="text-right" style="border: 1px solid #333; padding: 6px;">-</td>
                    </tr>
                    <?php
                  }
                }
              }
            }
          }
        } else {
          // INDIVIDUAL / UNIFORM / CLOTH: clean product lines
          if (!empty($items_arr)) {
            foreach ($items_arr as $p_obj) {
              $qty = isset($p_obj->product_qty) ? (int) $p_obj->product_qty : 1;
              if ($qty <= 0) {
                $qty = 1;
              }
              $total_price = isset($p_obj->total_price) ? (float) $p_obj->total_price : 0;
              $gst_pct = isset($p_obj->product_gst) ? (float) $p_obj->product_gst : 0;
              $gst_amt_hint = isset($p_obj->total_gst_amt) ? (float) $p_obj->total_gst_amt : null;
              if (isset($p_obj->excl_price_total) && (float) $p_obj->excl_price_total > 0) {
                $taxable = (float) $p_obj->excl_price_total;
                $gst_amt = ($gst_amt_hint !== null && $gst_amt_hint > 0) ? $gst_amt_hint : max(0, $total_price - $taxable);
              } else {
                list($taxable, $gst_amt) = $inv_gst_split($total_price, $gst_pct, $gst_amt_hint);
              }
              $hsn = !empty($p_obj->hsn) ? $p_obj->hsn : '4901';
              $unit_rate = isset($p_obj->product_price) && (float) $p_obj->product_price > 0
                ? (float) $p_obj->product_price
                : (($qty > 0) ? ($total_price / $qty) : 0);

              $total_qty += $qty;
              $total_taxable += $taxable;
              $total_gst += $gst_amt;
              $total_incl += $total_price;

              $line_product_id = isset($p_obj->product_id) ? (int) $p_obj->product_id : 0;
              $is_cloth_item = !empty($p_obj->is_cloth)
                || (isset($p_obj->order_type) && in_array(strtolower((string) $p_obj->order_type), array('cloth', 'cloths'), true))
                || ($line_product_id > 0 && !empty($cloth_product_ids[$line_product_id]));

              $title = $inv_clean_title(isset($p_obj->product_title) ? $p_obj->product_title : (isset($p_obj->product_name) ? $p_obj->product_name : 'Product'));
              $desc = htmlspecialchars($title);

              $meta_lines = array();
              $is_uniform_or_variation = (isset($p_obj->order_type) && strtolower((string) $p_obj->order_type) === 'uniform')
                || (!$is_cloth_item && isset($p_obj->is_variation) && (int) $p_obj->is_variation === 1);

              if (!$is_cloth_item) {
                $item_school = !empty($p_obj->school_name) ? $p_obj->school_name : '';
                if ($item_school !== '') {
                  $meta_lines[] = htmlspecialchars($item_school);
                }
              }
              if ($is_uniform_or_variation) {
                if (!empty($p_obj->class_name)) {
                  $meta_lines[] = 'Class: ' . htmlspecialchars($p_obj->class_name);
                }
                if (!empty($p_obj->size_name)) {
                  $meta_lines[] = 'Size: ' . htmlspecialchars($p_obj->size_name);
                } elseif (empty($p_obj->class_name) && !empty($p_obj->variation_name)) {
                  $meta_lines[] = htmlspecialchars($p_obj->variation_name);
                }
              } elseif ($is_cloth_item) {
                if (!empty($p_obj->size_name)) {
                  $meta_lines[] = 'Size: ' . htmlspecialchars($p_obj->size_name);
                } elseif (!empty($p_obj->variation_name)) {
                  $meta_lines[] = htmlspecialchars($p_obj->variation_name);
                }
              } else {
                if (!empty($p_obj->grade_name)) {
                  $meta_lines[] = 'Grade: ' . htmlspecialchars($p_obj->grade_name);
                }
                if (!empty($p_obj->class_name) && (empty($p_obj->grade_name) || $p_obj->class_name !== $p_obj->grade_name)) {
                  $meta_lines[] = 'Class: ' . htmlspecialchars($p_obj->class_name);
                }
              }

              if (!empty($meta_lines)) {
                $desc .= '<br><small>' . implode(' · ', $meta_lines) . '</small>';
              }
              ?>
              <tr>
                <td style="border: 1px solid #333; padding: 6px;"><?= $sr++ ?></td>
                <td class="text-left" style="border: 1px solid #333; padding: 6px;"><?= $desc ?></td>
                <td style="border: 1px solid #333; padding: 6px;"><?= htmlspecialchars($hsn) ?></td>
                <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($unit_rate) ?></td>
                <td style="border: 1px solid #333; padding: 6px;"><?= $qty ?></td>
                <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($taxable) ?></td>
                <?php if ($is_igst): ?>
                  <td style="border: 1px solid #333; padding: 6px;"><?= $gst_pct ?></td>
                  <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt) ?></td>
                <?php else: ?>
                  <td style="border: 1px solid #333; padding: 6px;"><?= ($gst_pct / 2) ?></td>
                  <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt / 2) ?></td>
                  <td style="border: 1px solid #333; padding: 6px;"><?= ($gst_pct / 2) ?></td>
                  <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt / 2) ?></td>
                <?php endif; ?>
                <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= $currency ?> <?= price_format_decimal($total_price) ?></td>
              </tr>
              <?php
            }
          }
        }
        ?>

        <?php
        $delivery_charge = isset($d['delivery_charge']) ? (float) $d['delivery_charge'] : 0;
        if ($delivery_charge > 0):
          $total_incl += $delivery_charge;
          ?>
          <tr>
            <td style="border: 1px solid #333; padding: 6px;"><?= $sr++ ?></td>
            <td class="text-left" style="border: 1px solid #333; padding: 6px;">Delivery / Freight Charges</td>
            <td style="border: 1px solid #333; padding: 6px;">-</td>
            <td style="border: 1px solid #333; padding: 6px;">-</td>
            <td style="border: 1px solid #333; padding: 6px;">-</td>
            <td class="text-right" style="border: 1px solid #333; padding: 6px;">
              <?= price_format_decimal($delivery_charge) ?></td>
            <?php if ($is_igst): ?>
              <td colspan="2" style="border: 1px solid #333; padding: 6px;">-</td>
            <?php else: ?>
              <td colspan="4" style="border: 1px solid #333; padding: 6px;">-</td>
            <?php endif; ?>
            <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= $currency ?>
              <?= price_format_decimal($delivery_charge) ?></td>
          </tr>
        <?php endif; ?>

        <?php
        $display_total = $total_incl;
        if (isset($d['payable_amt']) && (float) $d['payable_amt'] > 0) {
          $display_total = (float) $d['payable_amt'];
        }
        ?>
        <tr class="total-row">
          <td colspan="4" class="text-left">Total</td>
          <td class="text-center"><?= $total_qty ?></td>
          <td class="text-right"><?= price_format_decimal($total_taxable) ?></td>
          <?php if ($is_igst): ?>
            <td colspan="2" class="text-right"><?= price_format_decimal($total_gst) ?></td>
          <?php else: ?>
            <td colspan="2" class="text-right"><?= price_format_decimal($total_gst / 2) ?></td>
            <td colspan="2" class="text-right"><?= price_format_decimal($total_gst / 2) ?></td>
          <?php endif; ?>
          <td class="text-right"><?= $currency ?> <?= price_format_decimal($display_total) ?></td>
        </tr>
        <tr class="words-row">
          <td colspan="<?= $is_igst ? 9 : 11 ?>" class="text-left">
            <b>Amount in words:</b>
            <?= function_exists('rupees_word') ? rupees_word($display_total) : (function_exists('price_format_decimal') ? price_format_decimal($display_total) : number_format($display_total, 2)) . ' Only' ?>
          </td>
        </tr>
      </tbody>
    </table>

    <table id="invoice" style="width:100%; margin-top: 14px; border-collapse: collapse;">
      <tr>
        <td class="text-left footer-note" style="padding: 6px 4px; width: 65%; vertical-align: top;">
          <p><b style="color:#0f172a;">Declaration:</b> The goods sold are intended for end user consumption and not for resale. This invoice is not a demand for payment.</p>
          <p style="margin-top:4px;">E.&O.E. | Reverse charge: No</p>
          <?php if (!empty($shop_2_address)): ?>
            <p style="margin-top: 6px;"><b style="color:#0f172a;">Shop No 2:</b> <?= nl2br(htmlspecialchars($shop_2_address)) ?></p>
          <?php endif; ?>
        </td>
        <td class="text-right" style="padding: 6px 4px; width: 35%; vertical-align: top;">
          <p style="margin-bottom: 28px;"><b>For <?= htmlspecialchars($company_name) ?></b></p>
          <p><b>Authorized Signatory</b></p>
        </td>
      </tr>
    </table>
  </div>
</body>

</html>