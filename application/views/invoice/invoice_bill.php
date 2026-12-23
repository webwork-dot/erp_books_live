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
$inv_unselected_items = isset($d['unselected_bookset_items']) && is_array($d['unselected_bookset_items']) ? $d['unselected_bookset_items'] : array();
$inv_unselected_note = isset($d['unselected_bookset_note']) ? trim((string) $d['unselected_bookset_note']) : '';
$inv_deliver_later_items = isset($d['deliver_later_bookset_items']) && is_array($d['deliver_later_bookset_items']) ? $d['deliver_later_bookset_items'] : array();
$inv_deliver_later_note = isset($d['deliver_later_bookset_note']) ? trim((string) $d['deliver_later_bookset_note']) : '';
$order = isset($d['order_obj']) ? $d['order_obj'] : (object) array();
$products = isset($d['products']) ? $d['products'] : array();
$page_size = !empty($d['page_size']) ? strtolower(trim((string) $d['page_size'])) : 'a4';
$is_thermal = in_array($page_size, array('80mm', '58mm'), true);
// ?mono=1: pure black-on-white for direct thermal printing, where pale greys print as nothing.
$is_mono = $is_thermal && (string) get_instance()->input->get('mono') === '1';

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

$currency = isset($d['currency_code']) ? trim((string) $d['currency_code']) : '₹';
if ($currency === '' || strcasecmp($currency, 'INR') === 0 || strcasecmp($currency, 'RS') === 0 || strcasecmp($currency, 'RS.') === 0) {
  $currency = '₹';
}
// Thermal PDF: keep amounts compact so columns don't overflow the roll width
if (!empty($is_thermal) && (stripos($currency, 'INR') !== false || strlen($currency) > 2)) {
  $currency = '₹';
}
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
  $payment_method_display = 'Pay Later';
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
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
  <?php $is_html_preview = !empty($d['html_preview']); ?>
  <style>
    @page {
      <?php if ($is_thermal): ?>
      size: <?= $page_size === '58mm' ? '58mm' : '80mm' ?> auto;
      /* Margins applied via .th-pdf-frame cell — Dompdf ignores @page on custom paper */
      margin: 0;
      <?php else: ?>
      margin: 12mm 10mm 12mm 10mm;
      <?php endif; ?>
    }
    html, body {
      margin: 0;
      padding: 0;
      width: 100%;
      max-width: 100%;
    }
    body.invoice {
      font-family: 'Source Sans 3', 'DejaVu Sans', 'Segoe UI', sans-serif;
      font-size: <?= $is_thermal ? '9px' : '10px' ?>;
      color: #1f2937;
      margin: 0;
      padding: 0;
      line-height: 1.35;
      background: #fff;
      box-sizing: border-box;
      width: 100%;
      max-width: 100%;
      font-variant-numeric: lining-nums tabular-nums;
      font-feature-settings: "lnum" 1, "tnum" 1;
    }
    .items-table .text-right,
    .total-row td,
    .meta-panel .meta-val,
    .order-strip .chip-val {
      font-variant-numeric: lining-nums tabular-nums;
      font-feature-settings: "lnum" 1, "tnum" 1;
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
      max-width: 100%;
      margin: 0;
      padding: 0;
      border: none;
      background: #fff;
      box-sizing: border-box;
      overflow: hidden;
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
    .dn-cut {
      margin-top: 16px;
      padding-top: 10px;
      border-top: 1.5px dashed #94a3b8;
    }
    .dn-cut-hint {
      text-align: center;
      font-size: 8px;
      font-weight: bold;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: #94a3b8;
      margin: 0 0 8px;
    }
    .dn-slip {
      width: 100%;
      border-collapse: collapse;
      border: 1px solid #94a3b8;
      table-layout: fixed;
    }
    .dn-slip th {
      background: #f1f5f9;
      border: 1px solid #94a3b8;
      padding: 5px 8px;
      font-size: 9px;
      text-align: left;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #0f172a;
    }
    .dn-slip td {
      border: 1px solid #cbd5e1;
      padding: 5px 8px;
      font-size: 9.5px;
      vertical-align: top;
      color: #0f172a;
    }
    .dn-slip .dn-lbl {
      width: 28%;
      color: #64748b;
      font-size: 8px;
      font-weight: bold;
      text-transform: uppercase;
      white-space: nowrap;
    }
    .dn-slip .dn-val {
      font-weight: bold;
    }
    .dn-slip .dn-qr {
      width: 104px;
      text-align: center;
      vertical-align: middle;
      padding: 6px 8px;
    }
    .inv-qr {
      width: 86px;
      height: 86px;
      display: block;
    }
    .inv-qr-cap {
      margin: 2px 0 0;
      font-size: 8px;
      line-height: 1.25;
      color: #64748b;
      font-weight: bold;
    }
    <?php if ($is_thermal): ?>
    body.invoice.invoice-thermal {
      font-size: 9px;
      line-height: 1.32;
      color: #0f172a;
    }
    /* Dompdf gutter: outer frame cellpadding (reliable on custom 80mm paper) */
    body.invoice.invoice-thermal .th-pdf-frame {
      width: 100%;
      border-collapse: collapse;
      border-spacing: 0;
      margin: 0;
      padding: 0;
    }
    body.invoice.invoice-thermal .th-pdf-frame > tr > td,
    body.invoice.invoice-thermal .th-pdf-frame > tbody > tr > td {
      padding: 10pt 9pt !important;
      margin: 0;
      border: none !important;
      vertical-align: top;
    }
    body.invoice.invoice-thermal #page-wrap {
      width: 100%;
      max-width: 100%;
      padding: 0;
      margin: 0;
      box-sizing: border-box;
    }
    body.invoice.invoice-thermal #page-wrap table {
      width: 100% !important;
      max-width: 100% !important;
      table-layout: fixed !important;
      box-sizing: border-box;
    }
    body.invoice.invoice-thermal img {
      max-width: 100% !important;
      height: auto;
    }
    <?php if ($is_html_preview): ?>
    body.invoice.invoice-thermal {
      padding: 12px 8px;
    }
    body.invoice.invoice-thermal #page-wrap {
      max-width: <?= $page_size === '58mm' ? '58mm' : '80mm' ?>;
      width: <?= $page_size === '58mm' ? '58mm' : '80mm' ?>;
      padding: 8px 7px 10px;
      margin: 0 auto;
      overflow: visible;
    }
    <?php endif; ?>
    .invoice-thermal .a4-only { display: none !important; }
    .invoice-thermal .th-brand {
      text-align: center;
      margin: 0 0 6px;
      padding: 0 0 6px;
      border-bottom: 1px dashed #94a3b8;
    }
    .invoice-thermal .th-brand .logo {
      display: block;
      margin: 0 auto 4px;
      max-height: 40px;
      max-width: 70%;
    }
    .invoice-thermal .th-brand .logo-placeholder {
      display: block;
      margin: 0 auto 4px;
      width: 70%;
      height: 28px;
      line-height: 28px;
      font-size: 8px;
    }
    .invoice-thermal .th-brand .shop-name {
      margin: 0;
      font-size: 11px;
      font-weight: 700;
      color: #0f172a;
      line-height: 1.25;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }
    .invoice-thermal .th-brand .inv-title {
      margin: 3px 0 0;
      font-size: 12px;
      letter-spacing: 0.08em;
      font-weight: 700;
    }
    .invoice-thermal .th-brand .inv-sub {
      display: block;
      margin-top: 2px;
      font-size: 7.5px;
      color: #64748b;
      letter-spacing: 0.02em;
    }
    .invoice-thermal .th-inv-meta {
      width: 100%;
      border-collapse: collapse;
      margin: 0 0 7px;
      table-layout: fixed;
    }
    .invoice-thermal .th-inv-meta td {
      width: 50%;
      vertical-align: top;
      padding: 0 2px;
      border: none;
    }
    .invoice-thermal .th-inv-meta td:last-child { text-align: right; }
    .invoice-thermal .th-inv-meta .lbl {
      display: block;
      font-size: 7px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #64748b;
      margin-bottom: 1px;
    }
    .invoice-thermal .th-inv-meta .val {
      display: block;
      font-size: 9px;
      font-weight: 700;
      color: #0f172a;
      word-break: break-word;
    }
    .invoice-thermal .meta-box {
      margin-bottom: 7px !important;
      border: 1px solid #94a3b8;
    }
    .invoice-thermal .meta-box thead { display: none; }
    .invoice-thermal .meta-box > tbody > tr > td {
      display: block !important;
      width: 100% !important;
      box-sizing: border-box;
      border: none !important;
      padding: 0 !important;
    }
    .invoice-thermal .meta-box > tbody > tr > td + td {
      border-top: 1px dashed #cbd5e1 !important;
    }
    .invoice-thermal .meta-box .meta-section-label {
      display: block;
      background: #f1f5f9;
      font-size: 7.5px;
      font-weight: 700;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      padding: 4px 6px;
      color: #334155;
      border-bottom: 1px solid #e2e8f0;
    }
    .invoice-thermal .meta-panel {
      width: 100%;
      border-collapse: collapse;
    }
    .invoice-thermal .meta-panel td {
      padding: 2px 6px;
      font-size: 8.5px;
      border: none !important;
      vertical-align: top;
      line-height: 1.35;
    }
    .invoice-thermal .meta-panel tr:first-child td { padding-top: 5px; }
    .invoice-thermal .meta-panel tr:last-child td { padding-bottom: 5px; }
    .invoice-thermal .meta-panel .meta-lbl {
      width: 52px;
      color: #64748b;
      font-size: 7.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.02em;
      white-space: nowrap;
      padding-right: 4px;
    }
    .invoice-thermal .meta-panel .meta-val {
      font-weight: 700;
      color: #0f172a;
      word-break: break-word;
    }
    .invoice-thermal .meta-panel .meta-val-soft { font-weight: 500; color: #334155; }
    .invoice-thermal .meta-section {
      margin: 0;
      padding: 4px 6px 2px;
      border-top: 1px solid #e2e8f0;
      color: #64748b;
      font-size: 7.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      background: #f8fafc;
    }
    .invoice-thermal .th-kv {
      width: 100%;
      border-collapse: collapse;
      margin: 0 0 8px;
      border: 1px solid #94a3b8;
      table-layout: fixed;
    }
    .invoice-thermal .th-kv td {
      padding: 4px 6px;
      border-bottom: 1px solid #e2e8f0;
      vertical-align: top;
      font-size: 8.5px;
      line-height: 1.3;
    }
    .invoice-thermal .th-kv tr:last-child td { border-bottom: none; }
    .invoice-thermal .th-kv .k {
      width: 38%;
      color: #64748b;
      font-size: 7.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.03em;
      white-space: nowrap;
    }
    .invoice-thermal .th-kv .v {
      width: 62%;
      text-align: right;
      font-weight: 700;
      color: #0f172a;
      word-break: break-all;
      overflow-wrap: anywhere;
    }
    .invoice-thermal .items-table {
      margin-top: 0 !important;
      border: 1px solid #94a3b8;
    }
    .invoice-thermal .items-table th {
      background: #f1f5f9 !important;
      font-size: 7.5px !important;
      padding: 4px 3px !important;
      text-transform: uppercase;
      letter-spacing: 0.03em;
      border-color: #94a3b8 !important;
    }
    .invoice-thermal .items-table td {
      padding: 4px 3px !important;
      font-size: 8.5px !important;
      border-color: #cbd5e1 !important;
      vertical-align: top;
    }
    .invoice-thermal .items-table th:first-child,
    .invoice-thermal .items-table td:first-child {
      width: 7%;
      text-align: center;
    }
    .invoice-thermal .items-table th:nth-child(3),
    .invoice-thermal .items-table td:nth-child(3) {
      width: 12%;
      text-align: center;
    }
    .invoice-thermal .items-table th:last-child,
    .invoice-thermal .items-table td:last-child {
      width: 26%;
      white-space: normal;
      word-break: break-word;
      overflow-wrap: anywhere;
      font-size: 7.5px !important;
    }
    .invoice-thermal .items-table td.text-right {
      padding-right: 2px !important;
    }
    .invoice-thermal .group-row td {
      background: #e2e8f0 !important;
      font-size: 7.5px !important;
      padding: 4px 3px !important;
      line-height: 1.3;
      white-space: normal;
      overflow: visible;
      word-wrap: break-word;
      overflow-wrap: anywhere;
    }
    .invoice-thermal .group-row .group-meta {
      display: inline;
      margin-left: 4px;
      font-size: 7.5px;
      color: #475569;
      font-weight: 500;
    }
    .invoice-thermal .pkg-row td {
      background: #f8fafc !important;
      font-size: 8px !important;
      font-weight: 700;
    }
    .invoice-thermal .prod-row td { font-size: 8px !important; color: #1e293b; }
    .invoice-thermal .prod-row .prod-indent { padding-left: 4px; }
    .invoice-thermal .total-row td {
      background: #f1f5f9 !important;
      color: #0f172a !important;
      font-size: 9px !important;
      border-color: #94a3b8 !important;
      padding: 5px 3px !important;
    }
    .invoice-thermal .words-row td {
      font-size: 7.5px !important;
      padding: 5px 4px !important;
      background: #f8fafc !important;
      line-height: 1.4;
    }
    .invoice-thermal .line-meta {
      display: block;
      font-size: 7px;
      color: #64748b;
      font-weight: 500;
      margin-top: 1px;
      letter-spacing: 0.01em;
    }
    .invoice-thermal .gst-summary {
      width: 100%;
      border-collapse: collapse;
      margin-top: 7px;
      border: 1px solid #94a3b8;
      font-size: 8.5px;
    }
    .invoice-thermal .gst-summary td {
      border-bottom: 1px solid #e2e8f0;
      border-left: none;
      border-right: none;
      border-top: none;
      padding: 4px 6px;
    }
    .invoice-thermal .gst-summary tr:last-child td {
      border-bottom: none;
      background: #f1f5f9;
      font-size: 9px;
    }
    .invoice-thermal .gst-summary td:last-child { text-align: right; font-weight: 700; }
    .invoice-thermal #invoice {
      margin-top: 8px !important;
      border-top: 1px dashed #94a3b8;
      padding-top: 6px;
    }
    .invoice-thermal #invoice td {
      display: block !important;
      width: 100% !important;
      text-align: center !important;
      padding: 2px 0 !important;
    }
    .invoice-thermal .footer-note {
      font-size: 7px;
      color: #64748b;
      text-align: center !important;
      line-height: 1.4;
    }
    .invoice-thermal .footer-note p { margin: 0 0 2px; }
    .invoice-thermal .sign-block {
      margin-top: 10px;
      text-align: center;
      font-size: 8px;
    }
    .invoice-thermal .dn-cut {
      margin-top: 10px;
      padding-top: 8px;
      border-top: 1.5px dashed #94a3b8;
    }
    .invoice-thermal .dn-cut-hint {
      font-size: 7.5px;
      margin: 0 0 6px;
      letter-spacing: 0.06em;
    }
    .invoice-thermal .dn-slip th {
      font-size: 8px;
      padding: 4px 5px;
      text-align: center;
    }
    .invoice-thermal .dn-slip td {
      font-size: 8px;
      padding: 4px 5px;
    }
    .invoice-thermal .dn-slip .dn-lbl {
      width: 32%;
      font-size: 7px;
      white-space: normal;
    }
    .invoice-thermal .dn-slip .dn-val {
      font-size: 8px;
      word-break: break-word;
    }
    .invoice-thermal .inv-qr {
      width: 96px;
      height: 96px;
      margin: 0 auto;
    }
    .invoice-thermal .inv-qr-wrap {
      text-align: center;
      margin: 8px 0 4px;
    }
    <?php endif; ?>
  </style>
  <?php if ($is_mono): ?>
  <style>
    body.invoice-thermal, body.invoice-thermal * {
      color: #000 !important;
      border-color: #000 !important;
      background-color: #fff !important;
      box-shadow: none !important;
      text-shadow: none !important;
    }
  </style>
  <?php endif; ?>
</head>

<body class="invoice<?= $is_thermal ? ' invoice-thermal' : '' ?>">
  <?php $thermal_pdf_frame = ($is_thermal && empty($d['html_preview'])); ?>
  <?php if ($thermal_pdf_frame): ?>
  <table class="th-pdf-frame" width="100%" cellpadding="10" cellspacing="0" border="0">
    <tr>
      <td style="padding:10pt 9pt;">
  <?php endif; ?>
  <div class="panel-body" id="page-wrap">
    <?php
    $order_date_raw = isset($d['order_date']) ? $d['order_date'] : '';
    $date_parts = explode('|', $order_date_raw);
    $date_str = trim($date_parts[0]);
    $time_str = isset($date_parts[1]) ? trim($date_parts[1]) : '';
    $doc_title = !empty($d['document_title']) ? trim((string) $d['document_title']) : 'Tax Invoice';
    if ($doc_title === '') {
      $doc_title = 'Tax Invoice';
    }
    $doc_sub = 'Original for Recipient' . ($is_pos_order ? ' · POS Counter' : '');
    $txn_show = '-';
    if (!empty($order->payment_id)) {
      $txn_show = $order->payment_id;
    } elseif (!empty($order->txn_id)) {
      $txn_show = $order->txn_id;
    }
    $order_no_show = isset($d['order_unique_id']) ? $d['order_unique_id'] : (isset($order->order_unique_id) ? $order->order_unique_id : '-');
    $order_qr_src = '';
    $order_qr_id = trim((string) $order_no_show);
    if ($order_qr_id !== '' && $order_qr_id !== '-') {
      try {
        $qr_ci = function_exists('get_instance') ? get_instance() : null;
        if ($qr_ci) {
          $qr_ci->load->helper('qrcode');
          $qr_ci->load->model('Pdf_model');
          $qr_payload = erp_order_qr_payload($order_qr_id);
          if ($qr_payload !== '') {
            $order_qr_src = $qr_ci->Pdf_model->generate_qr_base64($qr_payload);
          }
        }
      } catch (Exception $e) {
        $order_qr_src = '';
      }
    }
    ?>
    <?php if ($is_thermal): ?>
    <div class="th-brand">
      <?php if (!empty($logo_src)): ?>
        <img src="<?= htmlspecialchars($logo_src) ?>" alt="Logo" class="logo">
      <?php elseif (!empty($d['logo_placeholder'])): ?>
        <div class="logo-placeholder">Company logo</div>
      <?php endif; ?>
      <p class="shop-name"><?= htmlspecialchars($company_name) ?></p>
      <h1 class="inv-title"><?= htmlspecialchars($doc_title) ?></h1>
      <span class="inv-sub"><?= htmlspecialchars($doc_sub) ?></span>
    </div>
    <table class="th-inv-meta">
      <tr>
        <td>
          <span class="lbl">Invoice No</span>
          <span class="val"><?= htmlspecialchars(isset($d['invoice_no']) ? $d['invoice_no'] : '-') ?></span>
        </td>
        <td>
          <span class="lbl">Invoice Date</span>
          <span class="val"><?= htmlspecialchars(isset($d['invoice_date']) ? $d['invoice_date'] : '-') ?></span>
        </td>
      </tr>
    </table>
    <?php else: ?>
    <table class="invoice-header" style="width: 100%; border-collapse: collapse; margin: 0 0 8px 0;">
      <tr>
        <td style="width: 28%; text-align: left; vertical-align: middle; padding: 0;">
          <?php if (!empty($logo_src)): ?>
            <img src="<?= htmlspecialchars($logo_src) ?>" alt="Logo" class="logo" style="display: block;">
          <?php elseif (!empty($d['logo_placeholder'])): ?>
            <div class="logo-placeholder">Company logo</div>
          <?php else: ?>
            <p style="font-size: 15px; color: #0f172a; margin: 0;"><b><?= htmlspecialchars($company_name) ?></b></p>
          <?php endif; ?>
        </td>
        <td style="width: 34%; text-align: center; vertical-align: middle; padding: 0 8px;">
          <h1 class="inv-title"><?= htmlspecialchars($doc_title) ?></h1>
          <span class="inv-sub"><?= htmlspecialchars($doc_sub) ?></span>
        </td>
        <td style="width: 38%; vertical-align: middle; padding: 0;">
          <table style="width: 100%; border-collapse: collapse;">
            <tr>
              <td style="text-align: right; vertical-align: middle; padding: 0 10px 0 0; font-size: 10px; line-height: 1.45;">
                <div><span style="color:#64748b;">Invoice No</span><br><b><?= htmlspecialchars(isset($d['invoice_no']) ? $d['invoice_no'] : '-') ?></b></div>
                <div style="margin-top: 6px;"><span style="color:#64748b;">Invoice Date</span><br><b><?= htmlspecialchars(isset($d['invoice_date']) ? $d['invoice_date'] : '-') ?></b></div>
              </td>
              <?php if ($order_qr_src !== ''): ?>
              <td style="width: 92px; text-align: center; vertical-align: middle; padding: 0;">
                <img class="inv-qr" src="<?= htmlspecialchars($order_qr_src) ?>" width="84" height="84" alt="Order QR" style="display: block; margin: 0 auto;">
                <p class="inv-qr-cap" style="text-align: center;">Scan order</p>
              </td>
              <?php endif; ?>
            </tr>
          </table>
        </td>
      </tr>
    </table>
    <?php endif; ?>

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
            <?php if ($is_thermal): ?><span class="meta-section-label">Sold By</span><?php endif; ?>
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
            <?php if ($is_thermal): ?><span class="meta-section-label">Customer details</span><?php endif; ?>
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
                  // Avoid duplicating last name when first already includes it
                  $stu_full = $stu_first;
                  if ($stu_last !== '') {
                    if ($stu_first === '' || !preg_match('/\b' . preg_quote($stu_last, '/') . '\b/iu', $stu_first)) {
                      $stu_full = trim($stu_first . ' ' . $stu_last);
                    }
                  }
                  if ($stu_full === '') {
                    $stu_full = '-';
                  }
                ?>
                <?php if ($is_thermal): ?>
                <tr>
                  <td class="meta-lbl">Name</td>
                  <td class="meta-val"><?= htmlspecialchars($stu_full) ?></td>
                </tr>
                <tr>
                  <td class="meta-lbl">Roll</td>
                  <td class="meta-val"><?= htmlspecialchars($stu_roll !== '' ? $stu_roll : '-') ?></td>
                </tr>
                <?php else: ?>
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
                <?php endif; ?>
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

    <?php if ($is_thermal): ?>
    <table class="th-kv">
      <tr>
        <td class="k">Order No</td>
        <td class="v"><?= htmlspecialchars($order_no_show) ?></td>
      </tr>
      <tr>
        <td class="k">Order Date</td>
        <td class="v"><?= htmlspecialchars($date_str) ?><?= $time_str !== '' ? ', ' . htmlspecialchars($time_str) : '' ?></td>
      </tr>
      <tr>
        <td class="k">Payment</td>
        <td class="v"><?= htmlspecialchars($payment_method_display) ?></td>
      </tr>
      <tr>
        <td class="k">Place of Supply</td>
        <td class="v"><?= htmlspecialchars($place_of_supply) ?></td>
      </tr>
      <tr>
        <td class="k">Txn / Payment ID</td>
        <td class="v"><?= htmlspecialchars($txn_show) ?></td>
      </tr>
    </table>
    <?php else: ?>
    <table class="order-strip" style="width:100%; border-collapse:collapse; margin-bottom: 10px;">
      <tr>
        <td style="width:20%;">
          <span class="chip-lbl">Order No</span>
          <span class="chip-val"><?= htmlspecialchars($order_no_show) ?></span>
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
          <span class="chip-val" style="font-size:9px; word-break:break-all;"><?= htmlspecialchars($txn_show) ?></span>
        </td>
      </tr>
    </table>
    <?php endif; ?>

    <table id="invoice_1" class="table items-table" style="margin-top: 2px;">
      <thead>
        <?php if ($is_thermal): ?>
        <tr>
          <th style="width:8%;">#</th>
          <th class="text-left" style="width:52%;">Description</th>
          <th style="width:12%;">Qty</th>
          <th class="text-right" style="width:28%;">Amount</th>
        </tr>
        <?php else: ?>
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
        <?php endif; ?>
      </thead>
      <tbody>
        <?php
        $sr = 1;
        $total_qty = 0;
        $total_taxable = 0;
        $total_gst = 0;
        $total_incl = 0;
        // Must match real column count (thermal=4; IGST=9, CGST/SGST=11) or Dompdf clips the right border
        $colspan_all = $is_thermal ? 4 : ($is_igst ? 9 : 11);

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
                <?= htmlspecialchars($header) ?><?php if (!empty($meta_bits)): ?><span class="group-meta"> · <?= htmlspecialchars(implode(' · ', $meta_bits)) ?></span><?php endif; ?>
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
                      <?php if ($is_thermal): ?>
                        <span class="line-meta">HSN <?= htmlspecialchars($hsn) ?> · GST <?= rtrim(rtrim(number_format($gst_pct, 2, '.', ''), '0'), '.') ?>% · Rate <?= price_format_decimal($unit_rate) ?></span>
                      <?php endif; ?>
                    </td>
                    <?php if ($is_thermal): ?>
                      <td style="border: 1px solid #333; padding: 6px;"><?= $qty ?></td>
                      <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= $currency ?> <?= price_format_decimal($tp) ?></td>
                    <?php else: ?>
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
                    <?php endif; ?>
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
                  <td class="text-left" style="border: 1px solid #333; padding: 6px;">
                    <?= htmlspecialchars($pkg['name']) ?>
                    <?php if ($is_thermal): ?>
                      <span class="line-meta">HSN <?= htmlspecialchars($hsn) ?> · GST <?= rtrim(rtrim(number_format($gst_pct, 2, '.', ''), '0'), '.') ?>% · Rate <?= price_format_decimal($unit_rate) ?></span>
                    <?php endif; ?>
                  </td>
                  <?php if ($is_thermal): ?>
                    <td style="border: 1px solid #333; padding: 6px;"><?= $qty ?></td>
                    <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= $currency ?> <?= price_format_decimal($tp) ?></td>
                  <?php else: ?>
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
                  <?php endif; ?>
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
                      <?php if ($is_thermal): ?>
                        <td style="border: 1px solid #333; padding: 6px;"><?= (int) $prod['qty'] ?></td>
                        <td class="text-right" style="border: 1px solid #333; padding: 6px;">-</td>
                      <?php else: ?>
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
                      <?php endif; ?>
                    </tr>
                    <?php
                  }
                }
              }
            }
            if (!empty($inv_deliver_later_items) || $inv_deliver_later_note !== '') {
              ?>
              <tr class="pkg-row" style="background: #f8fafc;">
                <td class="text-left" colspan="<?= $colspan_all ?>" style="border: 1px solid #333; padding: 6px; color: #0f172a; font-weight: 700;">
                  Package: Deliver Later (Paid — Pending Delivery)
                </td>
              </tr>
              <?php foreach ($inv_deliver_later_items as $_inv_dl):
                $_dl_price = isset($_inv_dl['price']) ? (float) $_inv_dl['price'] : 0.0;
                $_dl_qty = isset($_inv_dl['qty']) ? max(1, (int) $_inv_dl['qty']) : 1;
              ?>
                <tr class="prod-row" style="background: #ffffff;">
                  <td style="border: 1px solid #333; padding: 6px;">—</td>
                  <td class="text-left" style="border: 1px solid #333; padding: 6px;">
                    <span class="prod-indent"><?= htmlspecialchars($_inv_dl['name']) ?></span>
                    <?php if (!empty($_inv_dl['pkg'])): ?>
                      <span style="color: #6b7280; font-size: 9px;"> (from <?= htmlspecialchars($_inv_dl['pkg']) ?>)</span>
                    <?php endif; ?>
                  </td>
                  <?php if ($is_thermal): ?>
                    <td style="border: 1px solid #333; padding: 6px;"><?= $_dl_qty ?></td>
                    <td class="text-right" style="border: 1px solid #333; padding: 6px; font-weight: 600;"><?= $currency ?> <?= price_format_decimal($_dl_price) ?></td>
                  <?php else: ?>
                    <td colspan="<?= $is_igst ? 6 : 8 ?>" style="border: 1px solid #333; padding: 6px; text-align: right; color: #475569; font-weight: 600;">Deliver Later (Included in Total)</td>
                    <td class="text-right" style="border: 1px solid #333; padding: 6px; font-weight: 600;"><?= $currency ?> <?= price_format_decimal($_dl_price) ?></td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
              <?php if ($inv_deliver_later_note !== ''): ?>
                <tr class="prod-row" style="background: #ffffff;">
                  <td colspan="<?= $colspan_all ?>" class="text-left" style="border: 1px solid #333; padding: 6px; color: #334155; font-size: 10px;">
                    <strong>Note:</strong> <?= htmlspecialchars($inv_deliver_later_note) ?>
                  </td>
                </tr>
              <?php endif; ?>
              <?php
              $inv_deliver_later_items = array();
              $inv_deliver_later_note = '';
            }
            if (!empty($inv_unselected_items) || $inv_unselected_note !== '') {
              ?>
              <tr class="pkg-row" style="background: #fff7ed;">
                <td class="text-left" colspan="<?= $colspan_all ?>" style="border: 1px solid #333; padding: 6px; color: #9a3412; font-weight: 700;">
                  Unselected Items from Bookset
                </td>
              </tr>
              <?php foreach ($inv_unselected_items as $_inv_ui): ?>
                <tr class="prod-row" style="background: #fffaf5;">
                  <td style="border: 1px solid #333; padding: 6px; color: #9a3412;">—</td>
                  <td class="text-left" style="border: 1px solid #333; padding: 6px; color: #9a3412;">
                    <span class="prod-indent"><?= htmlspecialchars($_inv_ui['name']) ?></span>
                    <?php if (!empty($_inv_ui['pkg'])): ?>
                      <span style="color: #6b7280; font-size: 9px;"> (from <?= htmlspecialchars($_inv_ui['pkg']) ?>)</span>
                    <?php endif; ?>
                  </td>
                  <?php if ($is_thermal): ?>
                    <td style="border: 1px solid #333; padding: 6px; color: #9a3412;">0</td>
                    <td class="text-right" style="border: 1px solid #333; padding: 6px; color: #9a3412; font-weight: 600;">Unselected</td>
                  <?php else: ?>
                    <td colspan="<?= $is_igst ? 7 : 9 ?>" style="border: 1px solid #333; padding: 6px; text-align: right; color: #9a3412; font-weight: 600;">Unselected</td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
              <?php if ($inv_unselected_note !== ''): ?>
                <tr class="prod-row" style="background: #fffaf5;">
                  <td colspan="<?= $colspan_all ?>" class="text-left" style="border: 1px solid #333; padding: 6px; color: #7c2d12; font-size: 10px;">
                    <strong>Note:</strong> <?= htmlspecialchars($inv_unselected_note) ?>
                  </td>
                </tr>
              <?php endif; ?>
              <?php
              $inv_unselected_items = array();
              $inv_unselected_note = '';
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
                <td class="text-left" style="border: 1px solid #333; padding: 6px;">
                  <?= $desc ?>
                  <?php if ($is_thermal): ?>
                    <span class="line-meta">HSN <?= htmlspecialchars($hsn) ?> · GST <?= rtrim(rtrim(number_format($gst_pct, 2, '.', ''), '0'), '.') ?>% · Rate <?= price_format_decimal($unit_rate) ?></span>
                  <?php endif; ?>
                </td>
                <?php if ($is_thermal): ?>
                  <td style="border: 1px solid #333; padding: 6px;"><?= $qty ?></td>
                  <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= $currency ?> <?= price_format_decimal($total_price) ?></td>
                <?php else: ?>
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
                <?php endif; ?>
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
            <?php if ($is_thermal): ?>
              <td style="border: 1px solid #333; padding: 6px;">-</td>
              <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= $currency ?>
                <?= price_format_decimal($delivery_charge) ?></td>
            <?php else: ?>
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
            <?php endif; ?>
          </tr>
        <?php endif; ?>

        <?php
        $display_total = $total_incl;
        if (isset($d['payable_amt']) && (float) $d['payable_amt'] > 0) {
          $display_total = (float) $d['payable_amt'];
        }
        ?>
        <?php if ($is_thermal): ?>
        <tr class="total-row">
          <td colspan="2" class="text-left">Total</td>
          <td class="text-center"><?= $total_qty ?></td>
          <td class="text-right"><?= $currency ?> <?= price_format_decimal($display_total) ?></td>
        </tr>
        <tr class="words-row">
          <td colspan="4" class="text-left">
            <b>Amount in words:</b>
            <?= function_exists('rupees_word') ? rupees_word($display_total) : (function_exists('price_format_decimal') ? price_format_decimal($display_total) : number_format($display_total, 2)) . ' Only' ?>
          </td>
        </tr>
        <?php else: ?>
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
        <?php endif; ?>
      </tbody>
    </table>

    <?php if ($is_thermal): ?>
    <table class="gst-summary">
      <tr>
        <td>Taxable</td>
        <td class="text-right"><?= $currency ?> <?= price_format_decimal($total_taxable) ?></td>
      </tr>
      <?php if ($is_igst): ?>
      <tr>
        <td>IGST</td>
        <td class="text-right"><?= $currency ?> <?= price_format_decimal($total_gst) ?></td>
      </tr>
      <?php else: ?>
      <tr>
        <td>CGST</td>
        <td class="text-right"><?= $currency ?> <?= price_format_decimal($total_gst / 2) ?></td>
      </tr>
      <tr>
        <td>SGST</td>
        <td class="text-right"><?= $currency ?> <?= price_format_decimal($total_gst / 2) ?></td>
      </tr>
      <?php endif; ?>
      <tr>
        <td><b>Grand Total</b></td>
        <td class="text-right"><b><?= $currency ?> <?= price_format_decimal($display_total) ?></b></td>
      </tr>
    </table>
    <?php endif; ?>

    <table id="invoice" style="width:100%; margin-top: 14px; border-collapse: collapse;">
      <tr>
        <td class="text-left footer-note" style="padding: 6px 4px; width: <?= $is_thermal ? '100%' : '65%' ?>; vertical-align: top;"<?= $is_thermal ? ' colspan="2"' : '' ?>>
          <p><b style="color:#0f172a;">Declaration:</b> The goods sold are intended for end user consumption and not for resale. This invoice is not a demand for payment.</p>
          <p style="margin-top:4px;">E.&O.E. | Reverse charge: No</p>
          <?php if (!empty($shop_2_address)): ?>
            <p style="margin-top: 6px;"><b style="color:#0f172a;">Shop No 2:</b> <?= nl2br(htmlspecialchars($shop_2_address)) ?></p>
          <?php endif; ?>
        </td>
        <?php if (!$is_thermal): ?>
        <td class="text-right" style="padding: 6px 4px; width: 35%; vertical-align: top;">
          <p style="margin-bottom: 28px;"><b>For <?= htmlspecialchars($company_name) ?></b></p>
          <p><b>Authorized Signatory</b></p>
        </td>
        <?php endif; ?>
      </tr>
      <?php if ($is_thermal): ?>
      <tr>
        <td colspan="2" class="sign-block">
          <p style="margin: 0 0 16px;"><b>For <?= htmlspecialchars($company_name) ?></b></p>
          <p style="margin: 0;"><b>Authorized Signatory</b></p>
        </td>
      </tr>
      <?php endif; ?>
    </table>

    <?php if ($is_thermal && $order_qr_src !== ''): ?>
    <div class="inv-qr-wrap">
      <img class="inv-qr" src="<?= htmlspecialchars($order_qr_src) ?>" width="88" height="88" alt="Order QR" style="display: block; margin: 0 auto;">
      <p class="inv-qr-cap" style="text-align: center;">Scan order</p>
    </div>
    <?php endif; ?>

    <?php if (!empty($d['show_delivery_slip'])):
      $dn_order = isset($d['order_unique_id']) ? $d['order_unique_id'] : (isset($order->order_unique_id) ? $order->order_unique_id : '-');
      $dn_invoice = isset($d['invoice_no']) ? $d['invoice_no'] : (isset($order->invoice_no) ? $order->invoice_no : '-');
      $dn_customer = $bill_name !== '' ? $bill_name : '-';
      $dn_school = !empty($order->school_name) ? trim((string) $order->school_name) : '';
      if ($dn_school === '' && !empty($items_arr) && is_array($items_arr)) {
        foreach ($items_arr as $_dn_it) {
          $sn = '';
          if (is_object($_dn_it) && !empty($_dn_it->school_name)) {
            $sn = trim((string) $_dn_it->school_name);
          } elseif (is_array($_dn_it) && !empty($_dn_it['school_name'])) {
            $sn = trim((string) $_dn_it['school_name']);
          }
          if ($sn !== '') {
            $dn_school = $sn;
            break;
          }
        }
      }
      $dn_students = array();
      if (!empty($student_details) && is_array($student_details)) {
        foreach ($student_details as $_dn_s) {
          if (!is_array($_dn_s)) {
            continue;
          }
          $_dn_f = isset($_dn_s['f_name']) ? trim((string) $_dn_s['f_name']) : '';
          $_dn_l = isset($_dn_s['l_name']) ? trim((string) $_dn_s['l_name']) : '';
          $_dn_r = isset($_dn_s['roll_number']) ? trim((string) $_dn_s['roll_number']) : '';
          if ($_dn_f === '' && $_dn_l === '' && $_dn_r === '') {
            continue;
          }
          // Avoid "Aarav Sharma Sharma" when first name already includes last
          $_dn_full = $_dn_f;
          if ($_dn_l !== '') {
            $already = ($_dn_f !== '' && preg_match('/(?:^|\s)' . preg_quote($_dn_l, '/') . '$/iu', $_dn_f));
            if ($_dn_f === '' || !$already) {
              $_dn_full = trim($_dn_f . ' ' . $_dn_l);
            }
          }
          $dn_students[] = array(
            'name' => $_dn_full,
            'roll' => $_dn_r,
          );
        }
      }
    ?>
    <div class="dn-cut">
      <p class="dn-cut-hint">✂ Cut here — Delivery Note</p>
      <?php
        $dn_detail_rows = 3 + (!empty($dn_students) ? count($dn_students) : 1) + (!empty($is_thermal) ? 1 : 0);
      ?>
      <table class="dn-slip">
        <thead>
          <tr>
            <th colspan="<?= $order_qr_src !== '' ? 5 : 4 ?>">Delivery Note</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="dn-lbl">Order No</td>
            <td class="dn-val"><?= htmlspecialchars((string) $dn_order) ?></td>
            <td class="dn-lbl">Invoice No</td>
            <td class="dn-val"><?= htmlspecialchars((string) $dn_invoice) ?></td>
            <?php if ($order_qr_src !== ''): ?>
            <td class="dn-qr" rowspan="<?= (int) $dn_detail_rows ?>">
              <img class="inv-qr" src="<?= htmlspecialchars($order_qr_src) ?>" width="84" height="84" alt="Order QR" style="display: block; margin: 0 auto;">
              <p class="inv-qr-cap" style="text-align: center;">Scan order</p>
            </td>
            <?php endif; ?>
          </tr>
          <tr>
            <td class="dn-lbl">Customer</td>
            <td class="dn-val" colspan="3"><?= htmlspecialchars((string) $dn_customer) ?></td>
          </tr>
          <?php
            $dn_amt = isset($display_total) ? (float) $display_total : (isset($total_invoice_value) ? (float) $total_invoice_value : 0);
            $dn_amt_text = (isset($currency) ? $currency : '₹') . ' ' . (function_exists('price_format_decimal') ? price_format_decimal($dn_amt) : number_format($dn_amt, 2));
          ?>
          <?php if (!empty($is_thermal)): ?>
          <tr>
            <td class="dn-lbl">School</td>
            <td class="dn-val" colspan="3"><?= htmlspecialchars($dn_school !== '' ? $dn_school : '-') ?></td>
          </tr>
          <tr>
            <td class="dn-lbl">INV Amt</td>
            <td class="dn-val" colspan="3"><?= htmlspecialchars($dn_amt_text) ?></td>
          </tr>
          <?php else: ?>
          <tr>
            <td class="dn-lbl">School</td>
            <td class="dn-val"><?= htmlspecialchars($dn_school !== '' ? $dn_school : '-') ?></td>
            <td class="dn-lbl">INV Amt</td>
            <td class="dn-val"><?= htmlspecialchars($dn_amt_text) ?></td>
          </tr>
          <?php endif; ?>
          <?php if (!empty($dn_students)): ?>
            <?php foreach ($dn_students as $i => $dn_stu): ?>
              <tr>
                <td class="dn-lbl"><?= count($dn_students) > 1 ? ('Student ' . ($i + 1)) : 'Student' ?></td>
                <td class="dn-val"><?= htmlspecialchars($dn_stu['name'] !== '' ? $dn_stu['name'] : '-') ?></td>
                <td class="dn-lbl">Roll</td>
                <td class="dn-val"><?= htmlspecialchars($dn_stu['roll'] !== '' ? $dn_stu['roll'] : '-') ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td class="dn-lbl">Student</td>
              <td class="dn-val" colspan="3">-</td>
            </tr>
          <?php endif; ?>
          <tr>
            <td class="dn-lbl">Received by</td>
            <td colspan="<?= $order_qr_src !== '' ? 4 : 3 ?>" style="height: 28px;"></td>
          </tr>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
  <?php if (!empty($thermal_pdf_frame)): ?>
      </td>
    </tr>
  </table>
  <?php endif; ?>
</body>

</html>