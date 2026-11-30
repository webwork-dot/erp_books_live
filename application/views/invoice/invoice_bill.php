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

// Fallback when no address
$bill_name = !empty($shipping['name']) ? $shipping['name'] : (isset($d['user_name']) ? $d['user_name'] : '');
$bill_name = trim(preg_replace('/\s*\(\s*\)\s*/', '', (string) $bill_name));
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
  <style>
    body.invoice {
      font-family: DejaVu Sans, sans-serif;
      font-size: 10px;
      color: #1f2937;
      margin: 14px;
      line-height: 1.35;
    }
    body.invoice p { margin: 0; padding: 0; }
    .logo { max-height: 64px; max-width: 200px; }
    .m-t-10 { margin-top: 10px; }
    .table { width: 100%; border-collapse: collapse; table-layout: fixed; }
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
    #page-wrap { max-width: 100%; }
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
      font-size: 9px;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      padding: 6px 10px;
      text-align: left;
    }
    .meta-box td { padding: 10px; }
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
    <table class="invoice-header" style="width: 100%; border-collapse: collapse; margin-bottom: 12px;">
      <tr>
        <td style="width: 34%; text-align: left; vertical-align: middle; padding: 0;">
          <?php if (!empty($logo_src)): ?>
            <img src="<?= htmlspecialchars($logo_src) ?>" alt="Logo" class="logo" style="display: block;">
          <?php else: ?>
            <p style="font-size: 15px; color: #0f172a; margin: 0;"><b><?= htmlspecialchars($company_name) ?></b></p>
          <?php endif; ?>
        </td>
        <td style="width: 32%; text-align: center; vertical-align: middle; padding: 0 6px;">
          <h1 class="inv-title">Tax Invoice</h1>
          <span class="inv-sub">Original for Recipient<?= $is_pos_order ? ' · POS Counter' : '' ?></span>
        </td>
        <td style="width: 34%; text-align: right; vertical-align: middle; padding: 0; font-size: 10px; line-height: 1.55;">
          <div><span style="color:#64748b;">Invoice No</span><br><b><?= htmlspecialchars($d['invoice_no']) ?></b></div>
          <div style="margin-top: 6px;"><span style="color:#64748b;">Invoice Date</span><br><b><?= htmlspecialchars($d['invoice_date']) ?></b></div>
        </td>
      </tr>
    </table>

    <table class="table meta-box" style="margin-bottom: 8px;">
      <thead>
        <tr>
          <th style="width: 50%;">Sold By</th>
          <th style="width: 50%;">Bill To</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="text-left">
            <p class="kv"><span class="lbl">Name</span> <span class="val"><?= htmlspecialchars($company_name) ?></span></p>
            <?php if ($company_address): ?>
              <div class="kv kv-block"><span class="lbl">Address</span><span class="val"><?= htmlspecialchars($company_address) ?></span></div>
            <?php endif; ?>
            <?php if ($company_phone): ?>
              <p class="kv"><span class="lbl">Contact</span> <span class="val"><?= htmlspecialchars($company_phone) ?></span></p>
            <?php endif; ?>
            <p class="kv"><span class="lbl">PAN</span> <span class="val"><?= htmlspecialchars($company_pan) ?></span></p>
            <p class="kv" style="margin-bottom:0;"><span class="lbl">GSTIN</span> <span class="val"><?= htmlspecialchars($company_gstin) ?></span></p>
          </td>
          <td class="text-left">
            <p class="kv"><span class="lbl">Name</span> <span class="val"><?= htmlspecialchars($bill_name ?: '-') ?></span></p>
            <div class="kv kv-block"><span class="lbl">Address</span><span class="val"><?= htmlspecialchars($full_address ?: '-') ?></span></div>
            <?php if ($bill_email): ?>
              <p class="kv"><span class="lbl">Email</span> <span class="val"><?= htmlspecialchars($bill_email) ?></span></p>
            <?php endif; ?>
            <?php if ($bill_phone): ?>
              <p class="kv"><span class="lbl">Phone</span> <span class="val"><?= htmlspecialchars($bill_phone) ?></span></p>
            <?php endif; ?>
            <p class="kv" style="margin-bottom:0;"><span class="lbl">GSTIN</span> <span class="val">URP</span></p>
          </td>
        </tr>
      </tbody>
    </table>

    <table class="order-strip" style="width:100%; border-collapse:collapse; margin-bottom: 10px;">
      <tr>
        <td style="width:20%;">
          <span class="chip-lbl">Order No</span>
          <span class="chip-val"><?= htmlspecialchars($d['order_unique_id']) ?></span>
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
        // Parse booksets dynamically from items_arr if available
        $has_bookset_json = false;
        $parsed_bookset_rows = array();

        if (!empty($items_arr)) {
          foreach ($items_arr as $item) {
            if (isset($item->order_type) && $item->order_type == 'bookset') {
              $packages_list = array();
              if (!empty($item->bookset_packages_json)) {
                $json = json_decode($item->bookset_packages_json, true);
                if (isset($json['packages'])) {
                  $packages_list = $json['packages'];
                }
              }

              $selected_ids = array_filter(explode(',', $item->package_id ?? ''));

              if (!empty($packages_list) && !empty($selected_ids)) {
                $has_bookset_json = true;
                foreach ($packages_list as $pkg) {
                  $pkg_id = $pkg['package_id'];
                  if (in_array($pkg_id, $selected_ids)) {
                    $qty = (int) $item->product_qty;
                    $tp = (float) $pkg['package_offer_price'] * $qty;
                    $gst_pct = (float) $pkg['gst'];
                    $gst_amt = ($gst_pct > 0) ? ($tp * ($gst_pct / 100) / (1 + ($gst_pct / 100))) : 0;
                    $taxable = $tp - $gst_amt;

                    $parsed_bookset_rows[] = array(
                      'desc' => $pkg['package_name'],
                      'hsn' => $pkg['hsn'] ?? '4901',
                      'qty' => $qty,
                      'taxable' => $taxable,
                      'gst_pct' => $gst_pct,
                      'gst_amt' => $gst_amt,
                      'total_price' => $tp
                    );
                  }
                }
              }
            }
          }
        }

        $sr = 1;
        $total_qty = 0;
        $total_taxable = 0;
        $total_gst = 0;
        $total_incl = 0;

        // BOOKSET: display expanded products from packages or individual items
        if ($order_type_label == 'Bookset' && $has_bookset_json) {
          $bookset_display_name = 'Bookset';
          if (!empty($items_arr)) {
            foreach ($items_arr as $it) {
              if (isset($it->order_type) && ($it->order_type == 'bookset' || $it->order_type == 'package') && !empty($it->product_title)) {
                $bookset_display_name = trim($it->product_title);
                break;
              }
            }
          }
          ?>
          <tr class="group-row">
            <td colspan="<?= $is_igst ? 10 : 12 ?>" class="text-left">Bookset: <?= htmlspecialchars($bookset_display_name) ?></td>
          </tr>
          <?php
          foreach ($parsed_bookset_rows as $row_data) {
            $pname = $row_data['desc'];
            $qty = $row_data['qty'];
            $taxable = $row_data['taxable'];
            $gst_pct = $row_data['gst_pct'];
            $gst_amt = $row_data['gst_amt'];
            $tp = $row_data['total_price'];
            $hsn = $row_data['hsn'];
            $unit_rate = ($qty > 0) ? ($tp / $qty) : 0;

            $total_qty += $qty;
            $total_taxable += $taxable;
            $total_gst += $gst_amt;
            $total_incl += $tp;
            ?>
            <tr>
              <td style="border: 1px solid #333; padding: 6px;"><?= $sr++ ?></td>
              <td class="text-left" style="border: 1px solid #333; padding: 6px;"><small
                  class="book-pack"><?= htmlspecialchars($pname) ?></small></td>
              <td style="border: 1px solid #333; padding: 6px;"><?= htmlspecialchars($hsn) ?></td>
              <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($unit_rate) ?>
              </td>
              <td style="border: 1px solid #333; padding: 6px;"><?= $qty ?></td>
              <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($taxable) ?>
              </td>
              <?php if ($is_igst): ?>
                <td style="border: 1px solid #333; padding: 6px;"><?= $gst_pct ?></td>
                <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt) ?>
                </td>
              <?php else: ?>
                <td style="border: 1px solid #333; padding: 6px;"><?= ($gst_pct / 2) ?></td>
                <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt / 2) ?>
                </td>
                <td style="border: 1px solid #333; padding: 6px;"><?= ($gst_pct / 2) ?></td>
                <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt / 2) ?>
                </td>
              <?php endif; ?>
              <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= $currency ?>
                <?= price_format_decimal($tp) ?></td>
            </tr>
            <?php
          }
        } elseif ($order_type_label == 'Bookset' && !empty($bookset_products)) {
          $bookset_display_name = 'Bookset';
          if (!empty($items_arr)) {
            foreach ($items_arr as $it) {
              if (isset($it->order_type) && ($it->order_type == 'bookset' || $it->order_type == 'package') && !empty($it->product_title)) {
                $bookset_display_name = trim($it->product_title);
                break;
              }
            }
          }
          ?>
          <tr class="group-row">
            <td colspan="<?= $is_igst ? 10 : 12 ?>" class="text-left">Bookset: <?= htmlspecialchars($bookset_display_name) ?></td>
          </tr>
          <?php
          $packages = array();
          foreach ($bookset_products as $bp) {
            $pkg_id = isset($bp->package_id) ? $bp->package_id : 0;
            $pkg_name = isset($bp->package_name) ? $bp->package_name : '';
            if (!isset($packages[$pkg_id]))
              $packages[$pkg_id] = array('name' => $pkg_name, 'products' => array());
            $packages[$pkg_id]['products'][] = $bp;
          }

          foreach ($packages as $pkg_id => $pkg_data) {
            foreach ($pkg_data['products'] as $bp) {
              $pname = isset($bp->product_name) ? $bp->product_name : 'Product';
              $qty = isset($bp->quantity) ? (int) $bp->quantity : 1;
              $tp = isset($bp->total_price) ? floatval($bp->total_price) : 0;
              $gst_pct = isset($bp->gst) ? (float) $bp->gst : 18;
              $gst_amt = ($gst_pct > 0) ? ($tp * ($gst_pct / 100) / (1 + ($gst_pct / 100))) : 0;
              $taxable = $tp - $gst_amt;
              $hsn = isset($bp->hsn) ? $bp->hsn : '4901';
              $unit_rate = ($qty > 0) ? ($tp / $qty) : 0;

              $total_qty += $qty;
              $total_taxable += $taxable;
              $total_gst += $gst_amt;
              $total_incl += $tp;
              ?>
              <tr>
                <td style="border: 1px solid #333; padding: 6px;"><?= $sr++ ?></td>
                <td class="text-left" style="border: 1px solid #333; padding: 6px;"><small
                    class="book-pack"><?= htmlspecialchars($pname) ?></small></td>
                <td style="border: 1px solid #333; padding: 6px;"><?= htmlspecialchars($hsn) ?></td>
                <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($unit_rate) ?>
                </td>
                <td style="border: 1px solid #333; padding: 6px;"><?= $qty ?></td>
                <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($taxable) ?>
                </td>
                <?php if ($is_igst): ?>
                  <td style="border: 1px solid #333; padding: 6px;"><?= $gst_pct ?></td>
                  <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt) ?>
                  </td>
                <?php else: ?>
                  <td style="border: 1px solid #333; padding: 6px;"><?= ($gst_pct / 2) ?></td>
                  <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt / 2) ?>
                  </td>
                  <td style="border: 1px solid #333; padding: 6px;"><?= ($gst_pct / 2) ?></td>
                  <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt / 2) ?>
                  </td>
                <?php endif; ?>
                <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= $currency ?>
                  <?= price_format_decimal($tp) ?></td>
              </tr>
              <?php
            }
          }
        } elseif ($order_type_label == 'Bookset' && !empty($items_arr)) {
          // Fallback: no bookset_products, use items_arr
          $item_count = count($items_arr);
          $inv_per = ($item_count > 0 && $total_invoice_value > 0) ? ($total_invoice_value / $item_count) : 0;
          foreach ($items_arr as $item) {
            $desc = isset($item->product_title) ? $item->product_title : (isset($item->product_name) ? $item->product_name : '');
            $qty = isset($item->product_qty) ? (int) $item->product_qty : 1;
            $tp = isset($item->total_price) ? floatval($item->total_price) : $inv_per;
            $gst_amt = isset($item->total_gst_amt) ? floatval($item->total_gst_amt) : ($tp * 0.18 / 1.18);
            $taxable = isset($item->excl_price_total) && $item->excl_price_total > 0 ? floatval($item->excl_price_total) : ($tp - $gst_amt);
            $gst_pct = isset($item->product_gst) ? floatval($item->product_gst) : 18;
            $hsn = isset($item->hsn) ? $item->hsn : '4901';
            $unit_rate = isset($item->product_price) && $item->product_price > 0 ? (float) $item->product_price : (($qty > 0) ? ($tp / $qty) : 0);
            $total_qty += $qty;
            $total_taxable += $taxable;
            $total_gst += $gst_amt;
            $total_incl += $tp;
            $school = !empty($order->school_name) ? htmlspecialchars($order->school_name) . '<br>' : '';
            ?>
            <tr>
              <td style="border: 1px solid #333; padding: 6px;"><?= $sr++ ?></td>
              <td class="text-left" style="border: 1px solid #333; padding: 6px;"><?= $school ?><small
                  class="book-pack"><?= htmlspecialchars($desc) ?></small></td>
              <td style="border: 1px solid #333; padding: 6px;"><?= htmlspecialchars($hsn) ?></td>
              <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($unit_rate) ?>
              </td>
              <td style="border: 1px solid #333; padding: 6px;"><?= $qty ?></td>
              <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($taxable) ?>
              </td>
              <?php if ($is_igst): ?>
                <td style="border: 1px solid #333; padding: 6px;"><?= $gst_pct ?></td>
                <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt) ?>
                </td>
              <?php else: ?>
                <td style="border: 1px solid #333; padding: 6px;"><?= ($gst_pct / 2) ?></td>
                <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt / 2) ?>
                </td>
                <td style="border: 1px solid #333; padding: 6px;"><?= ($gst_pct / 2) ?></td>
                <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt / 2) ?>
                </td>
              <?php endif; ?>
              <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= $currency ?>
                <?= price_format_decimal($tp) ?></td>
            </tr>
            <?php
          }
        } else {
          // INDIVIDUAL / UNIFORM: flat product list from products (tbl_order_items)
          foreach ($items_arr as $p_obj):
            $qty = isset($p_obj->product_qty) ? (int) $p_obj->product_qty : 1;
            $total_price = isset($p_obj->total_price) ? (float) $p_obj->total_price : 0;
            $gst_amt = isset($p_obj->total_gst_amt) ? (float) $p_obj->total_gst_amt : 0;
            $taxable = isset($p_obj->excl_price_total) && $p_obj->excl_price_total > 0 ? (float) $p_obj->excl_price_total : ($total_price - $gst_amt);
            $gst_pct = isset($p_obj->product_gst) ? (float) $p_obj->product_gst : 0;
            $hsn = isset($p_obj->hsn) ? $p_obj->hsn : '4901';
            $unit_rate = isset($p_obj->product_price) && $p_obj->product_price > 0 ? (float) $p_obj->product_price : (($qty > 0) ? ($total_price / $qty) : 0);

            $total_qty += $qty;
            $total_taxable += $taxable;
            $total_gst += $gst_amt;
            $total_incl += $total_price;

            $line_product_id = isset($p_obj->product_id) ? (int) $p_obj->product_id : 0;
            $is_cloth_item = !empty($p_obj->is_cloth)
              || (isset($p_obj->order_type) && in_array(strtolower((string) $p_obj->order_type), array('cloth', 'cloths'), true))
              || ($line_product_id > 0 && !empty($cloth_product_ids[$line_product_id]));
            $school_str = '';
            if (!$is_cloth_item) {
              $item_school = !empty($p_obj->school_name) ? $p_obj->school_name : (!empty($order->school_name) ? $order->school_name : '');
              $school_str = !empty($item_school) ? '<b>' . htmlspecialchars($item_school) . '</b><br>' : '';
            }

            $desc = htmlspecialchars(isset($p_obj->product_title) ? $p_obj->product_title : '');
            $is_uniform_or_variation = (isset($p_obj->order_type) && $p_obj->order_type == 'uniform')
              || (!$is_cloth_item && isset($p_obj->is_variation) && $p_obj->is_variation == 1);
            if ($is_uniform_or_variation) {
              if (empty($p_obj->class_name) && empty($p_obj->size_name) && !empty($p_obj->variation_name)) {
                $desc .= '<br><small>' . htmlspecialchars($p_obj->variation_name) . '</small>';
              }
              if (!empty($p_obj->class_name)) {
                $desc .= '<br><small>Class: ' . htmlspecialchars($p_obj->class_name) . '</small>';
              }
              if (!empty($p_obj->size_name)) {
                $desc .= '<br><small>Size: ' . htmlspecialchars($p_obj->size_name) . '</small>';
              }
              if (!empty($p_obj->hsn)) {
                $desc .= '<br><small>HSN: ' . htmlspecialchars($p_obj->hsn) . '</small>';
              }
            } elseif ($is_cloth_item) {
              if (!empty($p_obj->size_name)) {
                $desc .= '<br><small>Size: ' . htmlspecialchars($p_obj->size_name) . '</small>';
              } elseif (!empty($p_obj->variation_name)) {
                $desc .= '<br><small>' . htmlspecialchars($p_obj->variation_name) . '</small>';
              }
            }

            $desc = $school_str . $desc;

            // If requested to show HSN "only for uniforms", we can conditionally clear it for non-uniforms
            // But since the column is HSN, we'll display what's in the DB.
            ?>
            <tr>
              <td style="border: 1px solid #333; padding: 6px;"><?= $sr++ ?></td>
              <td class="text-left" style="border: 1px solid #333; padding: 6px;"><?= $desc ?></td>
              <td style="border: 1px solid #333; padding: 6px;"><?= htmlspecialchars($hsn) ?></td>
              <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($unit_rate) ?>
              </td>
              <td style="border: 1px solid #333; padding: 6px;"><?= $qty ?></td>
              <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($taxable) ?>
              </td>
              <?php if ($is_igst): ?>
                <td style="border: 1px solid #333; padding: 6px;"><?= $gst_pct ?></td>
                <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt) ?>
                </td>
              <?php else: ?>
                <td style="border: 1px solid #333; padding: 6px;"><?= ($gst_pct / 2) ?></td>
                <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt / 2) ?>
                </td>
                <td style="border: 1px solid #333; padding: 6px;"><?= ($gst_pct / 2) ?></td>
                <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= price_format_decimal($gst_amt / 2) ?>
                </td>
              <?php endif; ?>
              <td class="text-right" style="border: 1px solid #333; padding: 6px;"><?= $currency ?>
                <?= price_format_decimal($total_price) ?></td>
            </tr>
          <?php endforeach;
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
          <td colspan="<?= $is_igst ? 8 : 10 ?>" class="text-left"><b>Amount in words</b></td>
          <td class="text-right">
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