<style>
  .order-page {
    --ov-border: #e5e9f0;
    --ov-muted: #64748b;
    --ov-text: #0f172a;
    --ov-surface: #f7f9fc;
    --ov-accent: var(--vendor-primary, #25404C);
    --ov-accent-soft: color-mix(in srgb, var(--ov-accent) 10%, #fff);
    --ov-radius: 14px;
    --ov-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.04);
    padding: 0.85rem 0.35rem 1.75rem;
  }

  .order-page .ov-topbar {
    margin-bottom: 1rem !important;
    gap: 0.65rem;
  }

  .order-page .ov-topbar .btn {
    border-radius: 999px;
    font-weight: 600;
    padding: 0.4rem 0.9rem;
  }

  .order-page .ov-layout > [class*="col-"] {
    display: flex;
    flex-direction: column;
    gap: 0.85rem;
  }

  .order-page .card {
    border: 1px solid var(--ov-border);
    border-radius: var(--ov-radius);
    box-shadow: var(--ov-shadow);
    background: #fff;
    overflow: hidden;
    margin-bottom: 0 !important;
  }

  .order-page .card-body {
    padding: 1rem 1.1rem;
  }

  .order-page .ov-card-header,
  .order-page .card-header.ov-card-header {
    background: #fff;
    font-weight: 700;
    font-size: 0.84rem;
    color: var(--ov-text);
    border-bottom: 1px solid var(--ov-border);
    padding: 0.85rem 1.1rem;
    letter-spacing: -0.01em;
    display: flex;
    align-items: center;
    gap: 0.45rem;
  }

  .order-page .ov-card-header h6 {
    margin: 0;
    font-size: inherit;
    font-weight: inherit;
  }

  .order-page .ov-card-header i {
    width: 1.55rem;
    height: 1.55rem;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--ov-accent-soft);
    color: var(--ov-accent);
    font-size: 0.78rem;
  }

  .order-page .ov-order-header {
    background:
      linear-gradient(135deg, color-mix(in srgb, var(--ov-accent) 8%, #fff) 0%, #fff 42%, #fff 100%);
    border-color: color-mix(in srgb, var(--ov-accent) 16%, var(--ov-border));
  }

  .order-page .ov-order-header .card-body {
    padding: 0.75rem 1rem;
  }

  .order-page .ov-order-header-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem 1rem;
    flex-wrap: wrap;
  }

  .order-page .ov-order-title-row {
    display: flex;
    align-items: baseline;
    flex-wrap: wrap;
    gap: 0.35rem 0.65rem;
    min-width: 0;
  }

  .order-page .ov-order-kicker {
    display: none;
  }

  .order-page .ov-order-header h5 {
    font-size: 1.15rem;
    font-weight: 750;
    color: var(--ov-text);
    letter-spacing: -0.02em;
    margin: 0;
    line-height: 1.25;
  }

  .order-page .ov-order-date {
    color: var(--ov-muted);
    font-size: 0.78rem;
    white-space: nowrap;
  }

  .order-page .ov-order-header-actions {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    flex-wrap: wrap;
    justify-content: flex-end;
    flex: 1 1 auto;
  }

  .order-page .ov-order-header-actions .btn {
    border-radius: 999px;
    font-weight: 700;
    padding: 0.32rem 0.75rem;
    font-size: 0.78rem;
  }

  .order-page .ov-order-header .badge {
    padding: 0.32em 0.62em;
    font-size: 0.68rem;
  }

  .order-page .ov-order-meta {
    display: contents;
  }

  .order-page .ov-order-badges {
    gap: 0.4rem;
    justify-content: flex-end;
    max-width: 100%;
  }

  .order-page .badge {
    padding: 0.42em 0.72em;
    font-size: 0.72rem;
    font-weight: 700;
    border-radius: 999px;
    border: 1px solid transparent;
    line-height: 1.2;
  }

  .order-page .ov-badge-source-pos {
    background: color-mix(in srgb, var(--ov-accent) 92%, #000) !important;
    color: #fff !important;
  }

  .order-page .ov-badge-source-app {
    background: #0f766e !important;
    color: #fff !important;
  }

  .order-page .ov-badge-source-web {
    background: #475569 !important;
    color: #fff !important;
  }

  .order-page .ov-badge-type {
    background: var(--ov-accent-soft) !important;
    color: var(--ov-accent) !important;
    border-color: color-mix(in srgb, var(--ov-accent) 24%, var(--ov-border)) !important;
  }

  .order-page .badge-address {
    background: #eff6ff !important;
    border-color: #bfdbfe !important;
    color: #1d4ed8 !important;
  }

  .order-page .badge-payment-school,
  .order-page .badge-deliver-school {
    background: #fff7ed !important;
    border-color: #fed7aa !important;
    color: #c2410c !important;
    font-size: 0.72rem !important;
    border-radius: 999px;
  }

  .order-page .badge-deliver-store {
    background: #eff6ff !important;
    border-color: #93c5fd !important;
    color: #1d4ed8 !important;
    font-size: 0.72rem !important;
    border-radius: 999px;
    padding: 0.42em 0.72em;
  }

  .order-page .badge-danger,
  .order-page .bg-danger {
    background: #fef2f2 !important;
    border: 1px solid #fecaca !important;
    color: #b91c1c !important;
  }

  .order-page .badge-success,
  .order-page .bg-success {
    background: #ecfdf5 !important;
    border: 1px solid #a7f3d0 !important;
    color: #047857 !important;
  }

  .order-page .badge-warning,
  .order-page .bg-warning {
    background: #fffbeb !important;
    border: 1px solid #fde68a !important;
    color: #b45309 !important;
  }

  .order-page .badge-info,
  .order-page .bg-info {
    background: #eff6ff !important;
    border: 1px solid #bfdbfe !important;
    color: #1d4ed8 !important;
  }

  .order-page .ov-products-card .ov-card-header {
    justify-content: space-between;
  }

  .order-page .ov-products-count {
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--ov-muted);
    background: var(--ov-surface);
    border: 1px solid var(--ov-border);
    border-radius: 999px;
    padding: 0.2rem 0.55rem;
  }

  .order-page table td {
    vertical-align: middle;
  }

  .order-page .ov-products-table {
    margin: 0;
  }

  .order-page .ov-products-table thead th {
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--ov-muted);
    border-bottom: 1px solid var(--ov-border);
    padding: 0.7rem 1rem;
    background: var(--ov-surface) !important;
  }

  .order-page .ov-products-table tbody td {
    padding: 0.95rem 1rem;
    border-bottom: 1px solid #eef2f7;
    font-size: 0.875rem;
    color: var(--ov-text);
  }

  .order-page .ov-products-table tbody tr:last-child td {
    border-bottom: none;
  }

  .order-page .ov-products-table tbody tr:hover td {
    background: #fbfdff;
  }

  .order-page .ov-bookset-panel {
    padding: 0.7rem 1rem;
    border-bottom: 1px solid var(--ov-border);
    background: color-mix(in srgb, var(--ov-accent) 4%, #fff);
  }

  .order-page .ov-bookset-panel-main {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
  }

  .order-page .ov-bookset-student {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    min-width: 0;
  }

  .order-page .ov-bookset-panel-icon {
    width: 2.15rem;
    height: 2.15rem;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--ov-accent-soft);
    color: var(--ov-accent);
    flex-shrink: 0;
    font-size: 0.85rem;
  }

  .order-page .ov-bookset-student-text {
    min-width: 0;
  }

  .order-page .ov-bookset-student-text .label {
    display: block;
    font-size: 0.62rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--ov-muted);
    margin-bottom: 0.05rem;
  }

  .order-page .ov-bookset-student-text strong {
    display: block;
    font-size: 0.92rem;
    font-weight: 750;
    color: var(--ov-text);
    line-height: 1.25;
  }

  .order-page .ov-bookset-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem;
    align-items: center;
    flex: 1 1 220px;
  }

  .order-page .ov-bookset-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    max-width: 100%;
    padding: 0.28rem 0.55rem;
    border-radius: 999px;
    border: 1px solid var(--ov-border);
    background: #fff;
    font-size: 0.74rem;
    color: #334155;
    line-height: 1.2;
  }

  .order-page .ov-bookset-chip i {
    font-size: 0.68rem;
    color: var(--ov-accent);
    opacity: 0.85;
  }

  .order-page .ov-bookset-chip em {
    font-style: normal;
    font-weight: 700;
    color: var(--ov-muted);
    font-size: 0.64rem;
    text-transform: uppercase;
    letter-spacing: 0.03em;
  }

  .order-page .ov-bookset-chip b {
    font-weight: 700;
    color: var(--ov-text);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    max-width: 220px;
  }

  .order-page .ov-bookset-thumb {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    border: 1px solid color-mix(in srgb, var(--ov-accent) 20%, var(--ov-border));
    background: var(--ov-accent-soft);
    color: var(--ov-accent);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
  }

  .order-page .ov-bookset-sku {
    background: var(--ov-accent-soft);
    border-bottom: 1px solid color-mix(in srgb, var(--ov-accent) 18%, var(--ov-border));
    font-weight: 700;
    font-size: 0.78rem;
    padding: 0.7rem 1rem !important;
    color: var(--ov-accent);
  }

  .order-page .ov-package-head {
    background: #f1f5f9;
    border-bottom: 1px solid var(--ov-border);
    font-weight: 700;
    font-size: 0.8rem;
    padding: 0.65rem 1rem !important;
    color: var(--ov-text);
  }

  .order-page .ov-package-head.is-empty {
    background: color-mix(in srgb, var(--ov-accent) 7%, #fff);
    border-left: 3px solid var(--ov-accent);
  }

  .order-page td.ov-package-head.is-empty .ov-package-price {
    float: right;
    font-weight: 750;
    color: var(--ov-accent);
    white-space: nowrap;
  }

  .order-page td.ov-package-head.is-empty::after {
    content: '';
    display: table;
    clear: both;
  }

  .order-page .ov-nested-product td:nth-child(2) {
    padding-left: 1.15rem;
    border-left: 2px solid color-mix(in srgb, var(--ov-accent) 22%, transparent);
  }

  .order-page .product-image {
    width: 56px;
    height: 56px;
    object-fit: cover;
    border: 1px solid var(--ov-border);
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
  }

  .order-page .product-image--placeholder {
    background: var(--ov-surface);
    width: 56px;
    height: 56px;
    border-radius: 10px;
    border: 1px dashed #cbd5e1;
    color: #94a3b8;
  }

  .order-page .ov-product-main {
    min-width: 0;
  }

  .order-page .ov-product-title {
    font-size: 0.92rem;
    font-weight: 700;
    color: var(--ov-text);
    margin: 0 0 0.3rem;
    line-height: 1.35;
  }

  .order-page .ov-meta-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem;
    margin: 0.3rem 0;
  }

  .order-page .ov-meta-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.28rem;
    background: var(--ov-surface);
    border: 1px solid var(--ov-border);
    border-radius: 999px;
    padding: 0.18rem 0.55rem;
    font-size: 0.7rem;
    color: #475569;
  }

  .order-page .ov-meta-chip i {
    font-size: 0.62rem;
    opacity: 0.75;
  }

  .order-page .ov-meta-chip strong {
    color: var(--ov-text);
    font-weight: 700;
  }

  .order-page .ov-school-line {
    font-size: 0.74rem;
    color: var(--ov-muted);
    display: flex;
    align-items: center;
    gap: 0.35rem;
    margin-top: 0.2rem;
  }

  .order-page .ov-price-cell {
    font-weight: 700;
    white-space: nowrap;
  }

  .order-page .ov-price-cell small {
    font-size: 0.7rem;
    font-weight: 500;
  }

  .order-page .ov-sku-cell,
  .order-page .ov-qty-cell {
    font-variant-numeric: tabular-nums;
    color: #334155;
  }

  .order-page .ov-qty-pill {
    display: inline-flex;
    min-width: 1.8rem;
    height: 1.8rem;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    background: var(--ov-surface);
    border: 1px solid var(--ov-border);
    font-weight: 700;
    font-size: 0.8rem;
  }

  .order-page .ov-totals-footer {
    background: linear-gradient(180deg, #fbfdff 0%, var(--ov-surface) 100%) !important;
    border-top: 1px solid var(--ov-border);
    padding: 1rem 1.2rem 1.15rem;
  }

  .order-page .ov-totals-row {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 1.5rem;
    margin-top: 0.45rem;
  }

  .order-page .ov-totals-row:first-child {
    margin-top: 0;
  }

  .order-page .ov-totals-label {
    color: var(--ov-muted);
    font-size: 0.82rem;
    font-weight: 600;
  }

  .order-page .ov-totals-value {
    min-width: 7.5rem;
    text-align: right;
    font-weight: 700;
    color: var(--ov-text);
    font-variant-numeric: tabular-nums;
  }

  .order-page .ov-totals-grand {
    margin-top: 0.75rem;
    padding-top: 0.85rem;
    border-top: 1px dashed #dbe3ee;
  }

  .order-page .ov-totals-grand .ov-totals-label,
  .order-page .ov-totals-grand .ov-totals-value {
    color: var(--ov-text);
    font-size: 1rem;
    font-weight: 750;
  }

  .order-page .ov-info-panel {
    padding: 0.75rem 0.85rem;
    border-radius: 10px;
    border: 1px solid var(--ov-border);
    background: var(--ov-surface);
    font-size: 0.84rem;
  }

  .order-page .ov-info-panel--store {
    border-color: color-mix(in srgb, #2563eb 28%, var(--ov-border));
    background: #eff6ff;
  }

  .order-page .ov-info-panel--student {
    border-color: color-mix(in srgb, #d97706 28%, var(--ov-border));
    background: #fffbeb;
  }

  .order-page .ov-child-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: var(--ov-accent-soft);
    color: var(--ov-accent);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .order-page .sticky-sidebar {
    position: sticky;
    top: 1rem;
  }

  .order-page .sticky-sidebar .card-body {
    font-size: 0.875rem;
  }

  .order-page .ov-alert-pending {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
    border-radius: 12px;
    padding: 0.85rem 0.95rem;
    margin-bottom: 0;
  }

  .order-page .ov-alert-pending strong {
    display: block;
    margin-bottom: 0.15rem;
  }

  .order-page .ov-action-cta {
    border-radius: 12px;
    font-weight: 700;
    padding: 0.8rem 1rem;
    box-shadow: 0 8px 18px color-mix(in srgb, #16a34a 22%, transparent);
  }

  .order-page .ov-shipper-grid {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    gap: 0.55rem;
    align-items: center;
  }

  .order-page .ov-shipper-or {
    font-size: 0.72rem;
    font-weight: 750;
    color: var(--ov-muted);
    text-align: center;
  }

  .order-page .ov-shipper-grid .btn {
    border-radius: 12px;
    font-weight: 700;
    white-space: normal;
    min-height: 3.1rem;
  }

  .order-page .ov-dl-list {
    display: grid;
    gap: 0.65rem;
  }

  .order-page .ov-dl-row {
    display: flex;
    justify-content: space-between;
    gap: 0.75rem;
    align-items: baseline;
  }

  .order-page .ov-dl-row span:first-child {
    color: var(--ov-muted);
    font-size: 0.78rem;
    font-weight: 600;
  }

  .order-page .ov-dl-row span:last-child {
    text-align: right;
    font-weight: 650;
    color: var(--ov-text);
  }

  .order-page .ov-person-name {
    font-weight: 750;
    color: var(--ov-text);
    margin-bottom: 0.15rem;
  }

  .order-page .ov-person-meta {
    color: var(--ov-muted);
    font-size: 0.82rem;
  }

  .timeline-item {
    border-left: 2px solid #28a745;
    padding-left: 10px;
    margin-left: 5px;
    margin-bottom: 15px;
    position: relative;
  }

  .timeline-item:before {
    content: '';
    position: absolute;
    left: -6px;
    top: 0;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #28a745;
  }

  .timeline-item.completed {
    border-left-color: #28a745;
  }

  .timeline-item.completed:before {
    background: #28a745;
  }

  .timeline-item.pending {
    border-left-color: #ffc107;
  }

  .timeline-item.pending:before {
    background: #ffc107;
  }

  .order-page .btn-outline-warning {
    color: var(--warning);
    background-color: #fff;
    border-color: var(--warning) !important;
  }

  .order-page .btn-outline-secondary {
    color: #475569 !important;
    background-color: #fff;
    border-color: #cbd5e1 !important;
  }

  .order-page .btn-outline-secondary:hover {
    color: #0f172a !important;
    background-color: #f8fafc !important;
    border-color: #94a3b8 !important;
  }

  @media (max-width: 991.98px) {
    .order-page .sticky-sidebar {
      position: static;
    }
  }
</style>

<?php
$currency = isset($order_data[0]->currency) ? $order_data[0]->currency : 'INR';
$currency_code = $currency;
$ci = &get_instance();

// Calculate totals
$_total_price = 0; // Subtotal (GST-inclusive for booksets / products)
$_total_qty = 0;
$_total_tax = 0; // GST portion included in prices
$_gst_inclusive = true; // Selling / discounted prices are GST-inclusive overall

if (!function_exists('order_view_extract_incl_gst')) {
  function order_view_extract_incl_gst($amount, $percent) {
    $amount = (float) $amount;
    $percent = (float) $percent;
    if ($amount <= 0 || $percent <= 0) {
      return 0.0;
    }
    return $amount - ($amount * (100 / (100 + $percent)));
  }
}

if (!function_exists('order_view_lookup_product_gst')) {
  function order_view_lookup_product_gst($ci, $product_type, $product_id) {
    $product_id = (int) $product_id;
    if ($product_id <= 0 || empty($product_type)) {
      return 0.0;
    }
    $table = '';
    if ($product_type === 'textbook') $table = 'erp_textbooks';
    elseif ($product_type === 'notebook') $table = 'erp_notebooks';
    elseif ($product_type === 'stationery') $table = 'erp_stationery';
    if ($table === '' || !$ci->db->table_exists($table)) {
      return 0.0;
    }
    $col = $ci->db->field_exists('gst_percentage', $table) ? 'gst_percentage' : ($ci->db->field_exists('gst', $table) ? 'gst' : '');
    if ($col === '') {
      return 0.0;
    }
    $row = $ci->db->select($col . ' as gst_pct')->where('id', $product_id)->get($table)->row_array();
    return $row ? (float) $row['gst_pct'] : 0.0;
  }
}

// For bookset orders, calculate total from bookset_products if available
if (isset($order_type) && $order_type == 'bookset' && !empty($bookset_products)) {
  // unit_price / total_price are GST-INCLUSIVE
  $package_totals = array(); // Track package totals to avoid double counting
  foreach ($bookset_products as $bookset_product) {
    $line_incl = 0.0;
    if (isset($bookset_product->unit_price) && $bookset_product->unit_price > 0 && isset($bookset_product->quantity)) {
      $line_incl = (float) $bookset_product->unit_price * (int) $bookset_product->quantity;
    } elseif (isset($bookset_product->total_price) && $bookset_product->total_price > 0) {
      $line_incl = (float) $bookset_product->total_price;
    } elseif (isset($bookset_product->package_price) && $bookset_product->package_price > 0) {
      $pkg_id = isset($bookset_product->package_id) ? $bookset_product->package_id : 0;
      if (!isset($package_totals[$pkg_id])) {
        $package_totals[$pkg_id] = (float) $bookset_product->package_price;
        $line_incl = $package_totals[$pkg_id];
      }
    }
    $_total_price += $line_incl;

    // Prefer stored gst amt; else extract from inclusive price using catalog GST%
    if (isset($bookset_product->total_gst_amt) && (float)$bookset_product->total_gst_amt > 0) {
      $_total_tax += (float) $bookset_product->total_gst_amt;
    } elseif (isset($bookset_product->gst_amount) && (float)$bookset_product->gst_amount > 0) {
      $_total_tax += (float) $bookset_product->gst_amount;
    } else {
      $gst_pct = isset($bookset_product->gst) ? (float)$bookset_product->gst : 0;
      if ($gst_pct <= 0 && !empty($bookset_product->product_id)) {
        $gst_pct = order_view_lookup_product_gst($ci, isset($bookset_product->product_type) ? $bookset_product->product_type : '', $bookset_product->product_id);
      }
      $_total_tax += order_view_extract_incl_gst($line_incl, $gst_pct);
    }

    $_total_qty += isset($bookset_product->quantity) ? (int) $bookset_product->quantity : 1;
  }

  // If still 0, try to get from order items
  if ($_total_price == 0) {
    foreach ($items_arr as $val) {
      if (isset($val->order_type) && $val->order_type == 'bookset') {
        // Try to get from erp_bookset_order_products table directly
        if ($this->db->table_exists('erp_bookset_order_products')) {
          $order_products = $this->db->select('SUM(total_price) as total')
            ->from('erp_bookset_order_products')
            ->where('order_id', isset($order_data[0]->id) ? $order_data[0]->id : 0)
            ->get()
            ->row();
          if (!empty($order_products) && isset($order_products->total) && $order_products->total > 0) {
            $_total_price = (float) $order_products->total;
            break;
          }
        }

        // Fallback: use excl_price_total (pre-tax) if available, otherwise total_price
        if (isset($val->excl_price_total) && $val->excl_price_total > 0) {
          $_total_price += (float) $val->excl_price_total;
        } elseif (isset($val->total_price) && $val->total_price > 0) {
          $_total_price += (float) $val->total_price;
        } elseif (isset($val->product_price) && $val->product_price > 0) {
          $_total_price += (float) $val->product_price * (isset($val->product_qty) ? (int) $val->product_qty : 1);
        } else {
          // Last resort: try to calculate from packages
          if (!empty($val->package_id)) {
            $package_ids_array = explode(',', $val->package_id);
            $package_ids_array = array_filter(array_map('trim', $package_ids_array));
            if (!empty($package_ids_array) && $this->db->table_exists('erp_bookset_packages')) {
              $packages = $this->db->select('package_price, package_offer_price')
                ->from('erp_bookset_packages')
                ->where_in('id', $package_ids_array)
                ->get()
                ->result();
              foreach ($packages as $pkg) {
                $pkg_price = ($pkg->package_offer_price > 0) ? (float) $pkg->package_offer_price : (float) $pkg->package_price;
                $_total_price += $pkg_price;
              }
            }
          }
        }
        $_total_qty += isset($val->product_qty) ? (int) $val->product_qty : 1;
        break; // Only process first bookset item
      }
    }
  }
} else {
  // Regular individual/uniform items — prices are GST-inclusive; show extracted GST
  foreach ($items_arr as $val) {
    $row_incl = isset($val->total_price) && $val->total_price > 0
      ? (float) $val->total_price
      : (isset($val->product_price) && $val->product_price > 0
        ? (float) $val->product_price * (isset($val->product_qty) ? (int) $val->product_qty : 1)
        : 0);
    // If only excl is stored, rebuild inclusive = excl + gst
    if ($row_incl <= 0 && isset($val->excl_price_total) && $val->excl_price_total > 0) {
      $row_incl = (float) $val->excl_price_total + (isset($val->total_gst_amt) ? (float)$val->total_gst_amt : 0);
    }
    $_total_price += $row_incl;

    if (isset($val->total_gst_amt) && $val->total_gst_amt > 0) {
      $_total_tax += (float) $val->total_gst_amt;
    } elseif (isset($val->product_gst) && $val->product_gst > 0 && $row_incl > 0) {
      $_total_tax += order_view_extract_incl_gst($row_incl, $val->product_gst);
    }

    $_total_qty += isset($val->product_qty) ? (int) $val->product_qty : 1;
  }

  // Fallback to order-level gst_total if line tax missing
  if ($_total_tax == 0 && !empty($order_data[0]) && isset($order_data[0]->gst_total) && $order_data[0]->gst_total > 0) {
    $_total_tax = (float) $order_data[0]->gst_total;
  }
}

// Bookset: also pull GST from order item JSON packages if still 0
if (isset($order_type) && $order_type == 'bookset' && $_total_tax <= 0 && !empty($items_arr)) {
  foreach ($items_arr as $val) {
    if (empty($val->order_type) || $val->order_type !== 'bookset') continue;
    if (!empty($val->total_gst_amt) && (float)$val->total_gst_amt > 0) {
      $_total_tax = (float) $val->total_gst_amt;
      break;
    }
    if (!empty($val->bookset_packages_json)) {
      $pj = json_decode($val->bookset_packages_json, true);
      if (!empty($pj['packages']) && is_array($pj['packages'])) {
        foreach ($pj['packages'] as $pkg) {
          $_total_tax += (float)($pkg['gst_amount'] ?? 0);
        }
      }
    }
    break;
  }
}

// Final fallback: If total is still 0 for bookset orders, use order's payable_amt or total_amt
if ($_total_price == 0 && isset($order_type) && $order_type == 'bookset' && !empty($order_data[0])) {
  if (isset($order_data[0]->payable_amt) && $order_data[0]->payable_amt > 0) {
    $_total_price = (float) $order_data[0]->payable_amt;
  } elseif (isset($order_data[0]->total_amt) && $order_data[0]->total_amt > 0) {
    $_total_price = (float) $order_data[0]->total_amt;
  }
}

// Get status badge
$status_badge = 'badge-warning';
$status_text = 'Pending';
if ($order_data[0]->payment_status == 'pending') {
  $status_badge = 'badge-danger';
  $status_text = 'Payment Pending';
} else {
  switch ($order_data[0]->order_status) {
    case '1':
      $status_badge = 'badge-warning';
      $status_text = 'Pending';
      break;
    case '2':
      $status_badge = 'badge-info';
      $status_text = 'Processing';
      break;
    case '6':
      $status_badge = 'badge-primary';
      $status_text = 'Ready for Shipment';
      break;
    case '3':
      $status_badge = 'badge-primary';
      $status_text = 'Out for Delivery';
      break;
    case '4':
      $status_badge = 'badge-success';
      $status_text = 'Delivered';
      break;
    case '7':
      $status_badge = 'badge-danger';
      $status_text = 'Return';
      break;
    default:
      $status_badge = 'badge-secondary';
      $status_text = 'Cancelled';
      break;
  }
}

// Get payment method display name
$payment_method_display = 'Cash On Delivery';
if ($order_data[0]->payment_method == 'cod') {
  $payment_method_display = 'Cash On Delivery';
} elseif ($order_data[0]->payment_method == 'cashfree') {
  $payment_method_display = 'Cashfree';
} elseif ($order_data[0]->payment_method == 'razorpay') {
  $payment_method_display = 'Razorpay';
} elseif ($order_data[0]->payment_method == 'payment_at_school' || $order_data[0]->payment_method == 'payment_at_scho') {
  $payment_method_display = 'Payment at School';
} else {
  $payment_method_display = ucfirst(str_replace('_', ' ', $order_data[0]->payment_method));
}

$cancellation_reason = '';
if (!empty($additional_status)) {
  for ($i = count($additional_status) - 1; $i >= 0; $i--) {
    $status_row = $additional_status[$i];
    if (isset($status_row->status_title) && (string) $status_row->status_title === '5' && !empty($status_row->status_desc)) {
      $status_desc = trim($status_row->status_desc);
      if (preg_match('/Reason\s*:\s*(.*)$/i', $status_desc, $matches) && !empty($matches[1])) {
        $cancellation_reason = trim($matches[1]);
      } else {
        $cancellation_reason = $status_desc;
      }
      break;
    }
  }
}
if (empty($cancellation_reason) && !empty($order_data[0]->remark)) {
  $cancellation_reason = trim($order_data[0]->remark);
}
?>

<div class="container-fluid order-page">
  <!-- BACK BUTTON, TIMELINE & MOVE BACK -->
  <div class="erp-page-topbar ov-topbar">
    <div class="erp-page-topbar-left">
      <a href="<?php echo base_url('orders'); ?>" class="btn btn-secondary btn-sm">
        <i class="fa fa-arrow-left"></i> Back to Orders
      </a>
      <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
        data-bs-target="#orderTimelineModal">
        <i class="fa fa-history"></i> Order Timeline
      </button>
      <?php $os = (string) $order_data[0]->order_status; ?>
      <?php if ($os === '1'): ?>
        <button type="button" class="btn btn-outline-danger btn-sm"
          onclick="cancelOrder('<?= $order_data[0]->order_unique_id ?>', this)">
          <i class="fa fa-times me-1"></i> Cancel Order
        </button>
      <?php endif; ?>
    </div>
    <div class="erp-page-topbar-right">
      <?php if ($order_data[0]->payment_status == 'success'): ?>
        <?php if ($os == '2' || $os == 2): ?>
          <button type="button" class="btn btn-outline-secondary btn-sm"
            onclick="moveBackToPending('<?= $order_data[0]->order_unique_id ?>', this)">
            <i class="fa fa-arrow-left me-1"></i> Move Back to New Order
          </button>
          <?php
        endif; ?>
        <?php if ($os == '6' || $os == 6): ?>
          <button type="button" class="btn btn-outline-secondary btn-sm"
            onclick="unmarkReadyToShip('<?= $order_data[0]->order_unique_id ?>', this)">
            <i class="fa fa-arrow-left me-1"></i> Move Back to Processing
          </button>
          <?php
        endif; ?>
        <?php if ($os == '3' || $os == 3): ?>
          <button type="button" class="btn btn-outline-secondary btn-sm"
            onclick="moveBackToProcessing('<?= $order_data[0]->order_unique_id ?>', this)">
            <i class="fa fa-arrow-left me-1"></i> Move Back to Processing
          </button>
          <?php
        endif; ?>
      <?php endif; ?>
    </div>
  </div>

  <div class="row ov-layout g-3">

    <!-- LEFT SIDE (70%) -->
    <div class="col-lg-8">

      <!-- ORDER HEADER -->
      <div class="card ov-order-header">
        <div class="card-body">
          <div class="ov-order-header-top">
            <div class="ov-order-title-row">
              <h5>Order #<?= $order_data[0]->order_unique_id ?></h5>
              <span class="ov-order-date"><?= date('D, M d, Y · h:i A', strtotime($order_data[0]->order_date)); ?></span>
            </div>
            <div class="ov-order-header-actions">
              <span class="badge <?= $status_badge ?>"><?= $status_text ?></span>
              <?php
                $header_source = isset($order_data[0]->source) ? strtolower(trim((string) $order_data[0]->source)) : '';
                if ($header_source === 'pos'): ?>
                <span class="badge ov-badge-source-pos">POS</span>
              <?php elseif ($header_source === 'app'): ?>
                <span class="badge ov-badge-source-app">App</span>
              <?php else: ?>
                <span class="badge ov-badge-source-web">Website</span>
              <?php endif; ?>
              <?php if (isset($order_type) && $order_type == 'bookset'): ?>
                <span class="badge ov-badge-type">Bookset</span>
              <?php elseif (isset($order_type) && $order_type == 'uniform'): ?>
                <span class="badge ov-badge-type">Uniform</span>
              <?php else: ?>
                <span class="badge ov-badge-type">Individual</span>
              <?php endif; ?>
              <?php if (isset($is_payment_at_school) && $is_payment_at_school): ?>
                <span class="badge badge-pill badge-payment-school">Payment at School</span>
              <?php endif; ?>
              <?php
                $view_delivery_mode = isset($delivery_mode) ? $delivery_mode : ((isset($is_deliver_at_school) && $is_deliver_at_school) ? 'school' : 'home');
                if ($view_delivery_mode === 'store'): ?>
                <span class="badge badge-pill badge-deliver-store">Collect at Store</span>
              <?php elseif ($view_delivery_mode === 'school' || (isset($is_deliver_at_school) && $is_deliver_at_school)): ?>
                <span class="badge badge-pill badge-deliver-school">Deliver at School</span>
              <?php else: ?>
                <span class="badge badge-pill badge-address">Deliver at Home</span>
              <?php endif; ?>
              <?php if ($order_data[0]->payment_status == 'success' && $order_data[0]->order_status != 5): ?>
                <?php if (!empty($order_data[0]->invoice_url) && file_exists(FCPATH . $order_data[0]->invoice_url)): ?>
                  <a href="<?php echo base_url($order_data[0]->invoice_url); ?>" class="btn btn-sm btn-success"
                    target="_blank">
                    <i class="fa fa-download"></i> Invoice
                  </a>
                <?php else: ?>
                  <a href="<?php echo base_url('orders/download_invoice/' . $order_data[0]->order_unique_id); ?>"
                    class="btn btn-sm btn-success" target="_blank">
                    <i class="fa fa-download"></i> Invoice
                  </a>
                <?php endif; ?>
              <?php endif; ?>
            </div>
          </div>
          <?php if ((string) $order_data[0]->order_status === '5' && !empty($cancellation_reason)): ?>
            <div class="mt-2"><small><strong>Cancellation Reason:</strong>
                <?= htmlspecialchars($cancellation_reason) ?></small></div>
          <?php endif; ?>
        </div>
      </div>



      <!-- PRODUCTS CARD -->
      <div class="card ov-products-card">
        <div class="card-header ov-card-header">
          <span><i class="fa fa-box"></i> <?= (isset($order_type) && $order_type == 'bookset') ? 'Bookset' : 'Products' ?></span>
          <span class="ov-products-count"><?= (int) $_total_qty ?> item<?= ((int) $_total_qty === 1) ? '' : 's' ?></span>
        </div>
        <?php if (isset($order_type) && $order_type == 'bookset' && !empty($bookset_info)):
          $ov_student_name = trim(
            (isset($bookset_info->f_name) ? $bookset_info->f_name : '') . ' ' .
            (isset($bookset_info->m_name) ? $bookset_info->m_name : '') . ' ' .
            (isset($bookset_info->s_name) ? $bookset_info->s_name : '')
          );
          ?>
          <div class="ov-bookset-panel">
            <div class="ov-bookset-panel-main">
              <div class="ov-bookset-student">
                <span class="ov-bookset-panel-icon"><i class="fa fa-user"></i></span>
                <div class="ov-bookset-student-text">
                  <span class="label">Student</span>
                  <strong><?= $ov_student_name !== '' ? htmlspecialchars($ov_student_name) : '—' ?></strong>
                </div>
              </div>
              <div class="ov-bookset-chips">
                <?php if (!empty($bookset_info->school_name)): ?>
                  <span class="ov-bookset-chip" title="<?= htmlspecialchars($bookset_info->school_name) ?>">
                    <i class="fa fa-school"></i>
                    <em>School</em>
                    <b><?= htmlspecialchars($bookset_info->school_name) ?></b>
                  </span>
                <?php endif; ?>
                <?php if (!empty($bookset_info->grade_name)): ?>
                  <span class="ov-bookset-chip">
                    <i class="fa fa-graduation-cap"></i>
                    <em>Grade</em>
                    <b><?= htmlspecialchars($bookset_info->grade_name) ?></b>
                  </span>
                <?php endif; ?>
                <?php if (!empty($bookset_info->board_name)): ?>
                  <span class="ov-bookset-chip">
                    <i class="fa fa-book"></i>
                    <em>Board</em>
                    <b><?= htmlspecialchars($bookset_info->board_name) ?></b>
                  </span>
                <?php endif; ?>
                <?php if (!empty($bookset_info->roll_number)): ?>
                  <span class="ov-bookset-chip">
                    <i class="fa fa-id-badge"></i>
                    <em>Roll</em>
                    <b><?= htmlspecialchars($bookset_info->roll_number) ?></b>
                  </span>
                <?php endif; ?>
                <?php if (!empty($bookset_info->dob)): ?>
                  <span class="ov-bookset-chip">
                    <i class="fa fa-calendar"></i>
                    <em>DOB</em>
                    <b><?= date('d-m-Y', strtotime($bookset_info->dob)) ?></b>
                  </span>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endif; ?>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0 ov-products-table">
              <thead>
                <tr>
                  <th style="width: 72px;"></th>
                  <th>Product</th>
                  <th width="110" class="text-center">SKU</th>
                  <th width="72" class="text-center">Qty</th>
                  <th width="130" class="text-end">Price</th>
                </tr>
              </thead>
              <tbody>
                <?php
                // Display bookset products if order type is bookset
                if (isset($order_type) && $order_type == 'bookset') {
                  // Use the new structure from items_arr (packages and books arrays)
                  $bookset_found = false;
                  foreach ($items_arr as $item) {
                    if (isset($item->order_type) && $item->order_type == 'bookset' && !empty($item->packages)) {
                      $bookset_found = true;

                      // Display bookset SKU row first
                      if (!empty($item->product_sku)) {
                        ?>
                        <tr>
                          <td colspan="5" class="ov-bookset-sku">
                            Bookset SKU: <?= htmlspecialchars($item->product_sku) ?>
                          </td>
                        </tr>
                        <?php
                      }

                      // Display each package and its books
                      foreach ($item->packages as $package) {
                        $pkg_has_products = !empty($package['books']);
                        ?>
                        <tr>
                          <td colspan="5" class="ov-package-head<?= !$pkg_has_products ? ' is-empty' : '' ?>">
                            <span>Package: <?= htmlspecialchars($package['package_name']) ?></span>
                            <?php if (!$pkg_has_products): ?>
                              <span class="ov-package-price"><?= $currency_code . ' ' . number_format($package['package_price'], 2) ?></span>
                              <?php
                            endif; ?>
                          </td>
                        </tr>
                        <?php

                        // Display each book in this package
                        foreach ($package['books'] as $book) {
                          // Get product image
                          $product_image = '';
                          if (!empty($book['product_id'])) {
                            $product_id = $book['product_id'];
                            $product_type = $book['product_type'];

                            $img_query = null;
                            if ($product_type == 'textbook' && $this->db->table_exists('erp_textbook_images')) {
                              $img_query = $this->db->select('image_path')
                                ->from('erp_textbook_images')
                                ->where('textbook_id', $product_id)
                                ->where('is_main', 1)
                                ->limit(1)
                                ->get();
                              if ($img_query->num_rows() == 0) {
                                $img_query = $this->db->select('image_path')
                                  ->from('erp_textbook_images')
                                  ->where('textbook_id', $product_id)
                                  ->order_by('image_order', 'ASC')
                                  ->limit(1)
                                  ->get();
                              }
                            } elseif ($product_type == 'notebook' && $this->db->table_exists('erp_notebook_images')) {
                              $img_query = $this->db->select('image_path')
                                ->from('erp_notebook_images')
                                ->where('notebook_id', $product_id)
                                ->where('is_main', 1)
                                ->limit(1)
                                ->get();
                              if ($img_query->num_rows() == 0) {
                                $img_query = $this->db->select('image_path')
                                  ->from('erp_notebook_images')
                                  ->where('notebook_id', $product_id)
                                  ->order_by('image_order', 'ASC')
                                  ->limit(1)
                                  ->get();
                              }
                            } elseif ($product_type == 'stationery' && $this->db->table_exists('erp_stationery_images')) {
                              $img_query = $this->db->select('image_path')
                                ->from('erp_stationery_images')
                                ->where('stationery_id', $product_id)
                                ->where('is_main', 1)
                                ->limit(1)
                                ->get();
                              if ($img_query->num_rows() == 0) {
                                $img_query = $this->db->select('image_path')
                                  ->from('erp_stationery_images')
                                  ->where('stationery_id', $product_id)
                                  ->order_by('image_order', 'ASC')
                                  ->limit(1)
                                  ->get();
                              }
                            }

                            if ($img_query && $img_query->num_rows() > 0) {
                              $product_image = $img_query->row()->image_path;
                            }
                          }
                          ?>
                          <tr class="ov-product-row ov-nested-product">
                            <td>
                              <?php if (!empty($product_image)):
                                $stored_path = trim($product_image);
                                if (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0) {
                                  $img_url = $stored_path;
                                } else {
                                  $img_url = get_vendor_domain_url() . '/' . ltrim($stored_path, '/');
                                }
                                ?>
                                <img src="<?= $img_url ?>" alt="Product Image" class="product-image">
                                <?php
                              else: ?>
                                <img src="<?= base_url('assets/images/no-image.png') ?>" alt="No Image" class="product-image">
                                <?php
                              endif; ?>
                            </td>
                            <td>
                              <div class="ov-product-main">
                                <div class="ov-product-title"><?= htmlspecialchars($book['product_name']) ?></div>
                                <?php if (!empty($book['isbn'])): ?>
                                  <span class="ov-meta-chip">ISBN: <strong><?= htmlspecialchars($book['isbn']) ?></strong></span>
                                  <?php
                                endif; ?>
                              </div>
                            </td>
                            <td class="text-center"><?= !empty($book['sku']) ? htmlspecialchars($book['sku']) : '-' ?></td>
                            <td class="text-center ov-qty-cell"><span class="ov-qty-pill"><?= (int) $book['quantity'] ?></span></td>
                            <td class="text-end ov-price-cell">
                              <?php
                              $book_unit = (float)$book['unit_price'];
                              $book_qty = (int)$book['quantity'];
                              $book_line = isset($book['total_price']) ? (float)$book['total_price'] : ($book_unit * $book_qty);
                              $book_gst_pct = isset($book['gst']) ? (float)$book['gst'] : 0;
                              if ($book_gst_pct <= 0 && !empty($book['product_id'])) {
                                $book_gst_pct = order_view_lookup_product_gst($ci, isset($book['product_type']) ? $book['product_type'] : '', $book['product_id']);
                              }
                              $book_gst_amt = isset($book['gst_amount']) ? (float)$book['gst_amount'] : order_view_extract_incl_gst($book_line, $book_gst_pct);
                              echo $currency_code . ' ' . number_format($book_unit, 2);
                              echo '<br><small class="text-muted">Incl. GST';
                              if ($book_gst_pct > 0) {
                                echo ' (' . number_format($book_gst_pct, 0) . '% · ' . $currency_code . ' ' . number_format($book_gst_amt, 2) . ')';
                              }
                              echo '</small>';
                              if ($book_qty > 1) {
                                echo '<br><small class="text-muted">(' . $currency_code . ' ' . number_format($book_line, 2) . ' total)</small>';
                              }
                              ?>
                            </td>
                          </tr>
                          <?php
                        }
                      }

                      break; // Only process first bookset item
                    }
                  }

                  // Fallback to old bookset_products structure if new structure not found
                  if (!$bookset_found && !empty($bookset_products)) {
                    // Group bookset products by package
                    $packages = array();
                    foreach ($bookset_products as $bookset_product) {
                      $package_id = $bookset_product->package_id;
                      if (!isset($packages[$package_id])) {
                        $packages[$package_id] = array(
                          'package_name' => $bookset_product->package_name,
                          'package_price' => $bookset_product->package_price,
                          'products' => array()
                        );
                      }
                      $packages[$package_id]['products'][] = $bookset_product;
                    }

                    // Calculate package prices based on products or stored price
                    foreach ($packages as $package_id => &$package_data) {
                      $calculated_package_price = 0;
                      $has_products = !empty($package_data['products']);

                      if ($has_products) {
                        // Calculate total from products: sum of (quantity * unit_price or discounted_mrp)
                        foreach ($package_data['products'] as $product) {
                          $product_price = 0;
                          if (isset($product->unit_price) && $product->unit_price > 0) {
                            $product_price = (float) $product->unit_price;
                          } elseif (isset($product->discounted_mrp) && $product->discounted_mrp > 0) {
                            $product_price = (float) $product->discounted_mrp;
                          } elseif (isset($product->total_price) && $product->total_price > 0) {
                            $product_price = (float) $product->total_price;
                          }

                          $quantity = isset($product->quantity) ? (int) $product->quantity : 1;
                          $calculated_package_price += $product_price * $quantity;
                        }
                      } else {
                        // No products, use the stored package price
                        $calculated_package_price = (float) $package_data['package_price'];
                      }

                      // Update the package price
                      $package_data['package_price'] = $calculated_package_price;
                    }

                    // Display bookset SKU row first (from tbl_order_items)
                    $bookset_sku = '';
                    foreach ($items_arr as $item) {
                      if (isset($item->order_type) && $item->order_type == 'bookset' && !empty($item->product_sku)) {
                        $bookset_sku = $item->product_sku;
                        break;
                      }
                    }
                    if (!empty($bookset_sku)) {
                      ?>
                      <tr>
                        <td colspan="5" class="ov-bookset-sku">
                          Bookset SKU: <?= htmlspecialchars($bookset_sku) ?>
                        </td>
                      </tr>
                      <?php
                    }

                    // Display each package and its products
                    foreach ($packages as $package_id => $package_data) {
                      $pkg_has_products = !empty($package_data['products']);
                      ?>
                      <tr>
                        <td colspan="5" class="ov-package-head<?= !$pkg_has_products ? ' is-empty' : '' ?>">
                          <span>Package: <?= htmlspecialchars($package_data['package_name']) ?></span>
                          <?php if (!$pkg_has_products): ?>
                            <span class="ov-package-price"><?= $currency_code . ' ' . number_format($package_data['package_price'], 2) ?></span>
                            <?php
                          endif; ?>
                        </td>
                      </tr>
                      <?php
                      foreach ($package_data['products'] as $bookset_product) {
                        // Get product image - fetch from legacy tables with fallback to first image when is_main not set
                        $product_image = '';
                        if (!empty($bookset_product->product_id)) {
                          $product_id = $bookset_product->product_id;
                          $product_type = $bookset_product->product_type;

                          $img_query = null;
                          if ($product_type == 'textbook' && $this->db->table_exists('erp_textbook_images')) {
                            $img_query = $this->db->select('image_path')
                              ->from('erp_textbook_images')
                              ->where('textbook_id', $product_id)
                              ->where('is_main', 1)
                              ->limit(1)
                              ->get();
                            if ($img_query->num_rows() == 0) {
                              $img_query = $this->db->select('image_path')
                                ->from('erp_textbook_images')
                                ->where('textbook_id', $product_id)
                                ->order_by('image_order', 'ASC')
                                ->limit(1)
                                ->get();
                            }
                          } elseif ($product_type == 'notebook' && $this->db->table_exists('erp_notebook_images')) {
                            $img_query = $this->db->select('image_path')
                              ->from('erp_notebook_images')
                              ->where('notebook_id', $product_id)
                              ->where('is_main', 1)
                              ->limit(1)
                              ->get();
                            if ($img_query->num_rows() == 0) {
                              $img_query = $this->db->select('image_path')
                                ->from('erp_notebook_images')
                                ->where('notebook_id', $product_id)
                                ->order_by('image_order', 'ASC')
                                ->limit(1)
                                ->get();
                            }
                          } elseif ($product_type == 'stationery' && $this->db->table_exists('erp_stationery_images')) {
                            $img_query = $this->db->select('image_path')
                              ->from('erp_stationery_images')
                              ->where('stationery_id', $product_id)
                              ->where('is_main', 1)
                              ->limit(1)
                              ->get();
                            if ($img_query->num_rows() == 0) {
                              $img_query = $this->db->select('image_path')
                                ->from('erp_stationery_images')
                                ->where('stationery_id', $product_id)
                                ->order_by('image_order', 'ASC')
                                ->limit(1)
                                ->get();
                            }
                          }

                          if ($img_query && $img_query->num_rows() > 0) {
                            $product_image = $img_query->row()->image_path;
                          }
                        }
                        ?>
                        <tr class="ov-product-row ov-nested-product">
                          <td>
                            <?php if (!empty($product_image)):
                              $stored_path = trim($product_image);
                              if (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0) {
                                $img_url = $stored_path;
                              } else {
                                $img_url = get_vendor_domain_url() . '/' . ltrim($stored_path, '/');
                              }
                              ?>
                              <img src="<?= $img_url ?>" class="product-image"
                                onerror="this.onerror=null; this.src='<?php echo base_url('assets/template/img/placeholder-image.png'); ?>';" />
                              <?php
                            else: ?>
                              <div class="product-image product-image--placeholder d-flex align-items-center justify-content-center">
                                <i class="fa fa-image text-muted"></i>
                              </div>
                              <?php
                            endif; ?>
                          </td>
                          <td>
                            <div class="ov-product-main">
                              <div class="ov-product-title"><?= htmlspecialchars($bookset_product->product_name) ?></div>
                              <span class="ov-meta-chip">Type: <strong><?= ucfirst($bookset_product->product_type) ?></strong></span>
                            </div>
                          </td>
                          <td class="text-center">
                            <?= !empty($bookset_product->product_sku) ? htmlspecialchars($bookset_product->product_sku) : '-' ?>
                          </td>
                          <td class="text-center"><?= $bookset_product->quantity ?></td>
                          <td class="text-end ov-price-cell">
                            <?php
                            // Calculate unit price with fallbacks (GST-inclusive)
                            $display_unit_price = 0;
                            if (isset($bookset_product->unit_price) && $bookset_product->unit_price > 0) {
                              $display_unit_price = (float) $bookset_product->unit_price;
                            } elseif (isset($bookset_product->total_price) && $bookset_product->total_price > 0 && isset($bookset_product->quantity) && $bookset_product->quantity > 0) {
                              $display_unit_price = (float) $bookset_product->total_price / (int) $bookset_product->quantity;
                            } elseif (isset($bookset_product->package_price) && $bookset_product->package_price > 0) {
                              $display_unit_price = (float) $bookset_product->package_price;
                            }
                            $bp_qty = isset($bookset_product->quantity) ? (int)$bookset_product->quantity : 1;
                            $bp_line = isset($bookset_product->total_price) && $bookset_product->total_price > 0
                              ? (float)$bookset_product->total_price
                              : ($display_unit_price * $bp_qty);
                            $bp_gst_pct = isset($bookset_product->gst) ? (float)$bookset_product->gst : 0;
                            if ($bp_gst_pct <= 0 && !empty($bookset_product->product_id)) {
                              $bp_gst_pct = order_view_lookup_product_gst($ci, isset($bookset_product->product_type) ? $bookset_product->product_type : '', $bookset_product->product_id);
                            }
                            $bp_gst_amt = isset($bookset_product->total_gst_amt) && $bookset_product->total_gst_amt > 0
                              ? (float)$bookset_product->total_gst_amt
                              : order_view_extract_incl_gst($bp_line, $bp_gst_pct);
                            echo $currency_code . ' ' . number_format($display_unit_price, 2);
                            echo '<br><small class="text-muted">Incl. GST';
                            if ($bp_gst_pct > 0) {
                              echo ' (' . number_format($bp_gst_pct, 0) . '% · ' . $currency_code . ' ' . number_format($bp_gst_amt, 2) . ')';
                            }
                            echo '</small>';
                            ?>
                          </td>
                        </tr>
                        <?php
                      }
                    }
                  } // Close fallback if (!$bookset_found && !empty($bookset_products))

                  // No package/product lines — show the bookset order item itself
                  if (!$bookset_found && empty($bookset_products)) {
                    $bookset_line_shown = false;
                    foreach ($items_arr as $bs_item) {
                      if (!isset($bs_item->order_type) || $bs_item->order_type !== 'bookset') {
                        continue;
                      }
                      $bs_name = !empty($bs_item->product_name) ? $bs_item->product_name : 'Bookset';
                      $bs_sku = !empty($bs_item->product_sku) ? $bs_item->product_sku : '-';
                      $bs_qty = isset($bs_item->product_qty) ? (int) $bs_item->product_qty : 1;
                      if ($bs_qty <= 0) {
                        $bs_qty = 1;
                      }
                      $bs_price = 0;
                      if (isset($bs_item->total_price) && (float) $bs_item->total_price > 0) {
                        $bs_price = (float) $bs_item->total_price;
                      } elseif (isset($bs_item->product_price) && (float) $bs_item->product_price > 0) {
                        $bs_price = (float) $bs_item->product_price * $bs_qty;
                      } elseif ($_total_price > 0) {
                        $bs_price = (float) $_total_price;
                      } elseif (!empty($order_data[0]->payable_amt)) {
                        $bs_price = (float) $order_data[0]->payable_amt - (isset($order_data[0]->delivery_charge) ? (float) $order_data[0]->delivery_charge : 0);
                      }
                      $bs_unit = $bs_qty > 0 ? ($bs_price / $bs_qty) : $bs_price;
                      $bookset_line_shown = true;
                      ?>
                      <tr class="ov-product-row">
                        <td>
                          <div class="ov-bookset-thumb"><i class="fa fa-book"></i></div>
                        </td>
                        <td>
                          <div class="ov-product-main">
                            <div class="ov-product-title"><?= htmlspecialchars($bs_name) ?></div>
                            <div class="ov-meta-chips">
                              <span class="ov-meta-chip">Type: <strong>Bookset package</strong></span>
                            </div>
                          </div>
                        </td>
                        <td class="text-center ov-sku-cell"><?= htmlspecialchars($bs_sku) ?></td>
                        <td class="text-center ov-qty-cell"><span class="ov-qty-pill"><?= $bs_qty ?></span></td>
                        <td class="text-end ov-price-cell">
                          <?= $currency_code . ' ' . number_format($bs_unit, 2) ?>
                          <br><small class="text-muted">Incl. GST</small>
                          <?php if ($bs_qty > 1): ?>
                            <br><small class="text-muted">(<?= $currency_code . ' ' . number_format($bs_price, 2) ?> total)</small>
                          <?php endif; ?>
                        </td>
                      </tr>
                      <?php
                      break;
                    }
                    if (!$bookset_line_shown) {
                      ?>
                      <tr>
                        <td colspan="5" class="text-center text-muted py-4">No bookset products found for this order.</td>
                      </tr>
                      <?php
                    }
                  }
                } // Close main bookset if condition
                else {
                  // Display regular order items
                  foreach ($items_arr as $key => $val) {
                    // Get product image - for individual products, use product_image set in controller
                    $product_image = '';
                    if ($val->order_type == 'individual' && isset($val->product_image) && !empty($val->product_image)) {
                      // Use thumbnail_img from tbl_order_items for individual products
                      $product_image = $val->product_image;
                    } elseif (isset($val->product_id) && !empty($val->product_id)) {
                      $product_id = $val->product_id;

                      // Fallback: Determine product type from order_type or check tables
                      $product_type = '';
                      if (isset($val->order_type)) {
                        if ($val->order_type == 'uniform') {
                          $product_type = 'uniform';
                        } elseif ($val->order_type == 'textbook' || $val->order_type == 'notebook' || $val->order_type == 'stationery') {
                          $product_type = $val->order_type;
                        }
                      }

                      // If we couldn't determine from order_type, try to detect from tables
                      if (empty($product_type)) {
                        // Check if it's a uniform
                        if ($this->db->table_exists('erp_uniforms')) {
                          $uniform_check = $this->db->select('id')->from('erp_uniforms')->where('id', $product_id)->limit(1)->get();
                          if ($uniform_check->num_rows() > 0) {
                            $product_type = 'uniform';
                          }
                        }

                        // Check if it's a textbook
                        if (empty($product_type) && $this->db->table_exists('erp_textbooks')) {
                          $textbook_check = $this->db->select('id')->from('erp_textbooks')->where('id', $product_id)->limit(1)->get();
                          if ($textbook_check->num_rows() > 0) {
                            $product_type = 'textbook';
                          }
                        }

                        // Check if it's a notebook
                        if (empty($product_type) && $this->db->table_exists('erp_notebooks')) {
                          $notebook_check = $this->db->select('id')->from('erp_notebooks')->where('id', $product_id)->limit(1)->get();
                          if ($notebook_check->num_rows() > 0) {
                            $product_type = 'notebook';
                          }
                        }

                        // Check if it's stationery
                        if (empty($product_type) && $this->db->table_exists('erp_stationery')) {
                          $stationery_check = $this->db->select('id')->from('erp_stationery')->where('id', $product_id)->limit(1)->get();
                          if ($stationery_check->num_rows() > 0) {
                            $product_type = 'stationery';
                          }
                        }
                      }

                      // Fetch image based on product type (fallback only)
                      if ($product_type == 'uniform') {
                        $img_query = $this->db->select('image_path')
                          ->from('erp_uniform_images')
                          ->where('uniform_id', $product_id)
                          ->where('is_main', 1)
                          ->limit(1)
                          ->get();
                      } elseif ($product_type == 'textbook') {
                        $img_query = $this->db->select('image_path')
                          ->from('erp_textbook_images')
                          ->where('textbook_id', $product_id)
                          ->where('is_main', 1)
                          ->limit(1)
                          ->get();
                      } elseif ($product_type == 'notebook') {
                        $img_query = $this->db->select('image_path')
                          ->from('erp_notebook_images')
                          ->where('notebook_id', $product_id)
                          ->where('is_main', 1)
                          ->limit(1)
                          ->get();
                      } elseif ($product_type == 'stationery') {
                        if ($this->db->table_exists('erp_stationery_images')) {
                          $img_query = $this->db->select('image_path')
                            ->from('erp_stationery_images')
                            ->where('stationery_id', $product_id)
                            ->where('is_main', 1)
                            ->limit(1)
                            ->get();
                        } else {
                          $img_query = null;
                        }
                      } else {
                        // For individual products, check the main products table
                        $img_query = $this->db->select('image_path')
                          ->from('product_images')
                          ->where('product_id', $product_id)
                          ->where('is_main', 1)
                          ->limit(1)
                          ->get();
                      }

                      if (isset($img_query) && $img_query && $img_query->num_rows() > 0) {
                        $product_image = $img_query->row()->image_path;
                      }
                    }
                    ?>
                    <tr class="ov-product-row">
                      <td>
                        <?php if (!empty($product_image)):
                          $stored_path = trim($product_image);
                          if (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0) {
                            $img_url = $stored_path;
                          } else {
                            $img_url = get_vendor_domain_url() . '/' . ltrim($stored_path, '/');
                          }
                          ?>
                          <img src="<?= $img_url ?>" class="product-image"
                            onerror="this.onerror=null; this.src='<?php echo base_url('assets/template/img/placeholder-image.png'); ?>';" />
                          <?php
                        else: ?>
                          <div class="product-image product-image--placeholder d-flex align-items-center justify-content-center">
                            <i class="fa fa-image text-muted"></i>
                          </div>
                          <?php
                        endif; ?>
                      </td>
                      <td>
                        <div class="ov-product-main product-details-ui">
                          <h6 class="ov-product-title">
                            <?= isset($val->product_title) ? htmlspecialchars($val->product_title) : (isset($val->product_name) ? htmlspecialchars($val->product_name) : 'N/A') ?>
                          </h6>
                          
                          <?php if (isset($val->is_variation) && $val->is_variation == 1 && isset($val->variation_name) && $val->variation_name != '' && empty($val->class_name) && empty($val->size_name)): ?>
                            <div class="ov-meta-chips"><span class="ov-meta-chip"><?= htmlspecialchars($val->variation_name) ?></span></div>
                          <?php endif; ?>
                          
                          <div class="ov-meta-chips">
                            <?php if (!empty($val->class_name)): ?>
                              <span class="ov-meta-chip">
                                <i class="fa fa-graduation-cap"></i> Class: <strong><?= htmlspecialchars($val->class_name) ?></strong>
                              </span>
                            <?php endif; ?>
                            
                            <?php if (!empty($val->size_name)): ?>
                              <span class="ov-meta-chip">
                                <i class="fa fa-arrows-alt"></i> Size: <strong><?= htmlspecialchars($val->size_name) ?></strong>
                              </span>
                            <?php endif; ?>
                            
                            <?php if (((isset($product_type) && $product_type == 'uniform') || (isset($val->is_variation) && $val->is_variation == 1)) && !empty($val->hsn)): ?>
                              <span class="ov-meta-chip">
                                <i class="fa fa-tag"></i> HSN: <strong><?= htmlspecialchars($val->hsn) ?></strong>
                              </span>
                            <?php endif; ?>
                          </div>
                          
                          <?php if (!empty($val->school_name)): ?>
                            <div class="ov-school-line">
                              <i class="fa fa-university"></i> <?= htmlspecialchars($val->school_name) ?>
                            </div>
                          <?php endif; ?>
                        </div>
                      </td>
                      <td class="text-center ov-sku-cell"><?= isset($val->product_sku) ? htmlspecialchars($val->product_sku) : '-' ?>
                      </td>
                      <td class="text-center ov-qty-cell"><span class="ov-qty-pill"><?= isset($val->product_qty) ? $val->product_qty : '1' ?></span></td>
                      <td class="text-end ov-price-cell">
                        <?= $currency_code . ' ' . number_format(isset($val->product_price) ? $val->product_price : 0, 2) ?>
                        <?php
                        $row_total = isset($val->total_price) && $val->total_price > 0 
                          ? (float) $val->total_price 
                          : (isset($val->product_price) ? (float) $val->product_price * (isset($val->product_qty) ? (int) $val->product_qty : 1) : 0);
                        $row_gst_pct = isset($val->product_gst) ? (float)$val->product_gst : 0;
                        $row_gst_amt = isset($val->total_gst_amt) ? (float)$val->total_gst_amt : order_view_extract_incl_gst($row_total, $row_gst_pct);
                        ?>
                        <br><small class="text-muted">Incl. GST<?php if ($row_gst_pct > 0): ?> (<?= number_format($row_gst_pct, 0) ?>% · <?= $currency_code . ' ' . number_format($row_gst_amt, 2) ?>)<?php endif; ?></small>
                        <?php if (isset($val->product_qty) && (int) $val->product_qty > 1): ?>
                          <br><small class="text-muted">(<?= $currency_code . ' ' . number_format($row_total, 2) ?> total)</small>
                        <?php endif; ?>
                      </td>
                    </tr>
                    <?php
                  }
                }
                ?>
              </tbody>
            </table>
          </div>

          <!-- Order Summary Footer -->
          <div class="card-footer ov-totals-footer">
            <div class="ov-totals-row">
              <span class="ov-totals-label">Subtotal (Incl. GST)</span>
              <span class="ov-totals-value"><?= $currency_code . ' ' . number_format($_total_price, 2) ?></span>
            </div>
            <?php if ($_total_tax > 0): ?>
              <div class="ov-totals-row">
                <span class="ov-totals-label">GST (Included)</span>
                <span class="ov-totals-value"><?= $currency_code . ' ' . number_format($_total_tax, 2) ?></span>
              </div>
            <?php endif; ?>
            <?php if (!empty($order_data[0]->coupon_code) && isset($order_data[0]->discount_amt) && $order_data[0]->discount_amt > 0): ?>
              <div class="ov-totals-row">
                <span class="ov-totals-label">Coupon (<?= htmlspecialchars($order_data[0]->coupon_code) ?>)</span>
                <span class="ov-totals-value">- <?= $currency_code . ' ' . number_format($order_data[0]->discount_amt, 2) ?></span>
              </div>
            <?php endif; ?>
            <div class="ov-totals-row">
              <span class="ov-totals-label">Delivery Charge</span>
              <span class="ov-totals-value"><?= isset($order_data[0]->delivery_charge) && $order_data[0]->delivery_charge > 0 ? '+ ' . $currency_code . ' ' . number_format($order_data[0]->delivery_charge, 2) : 'Free' ?></span>
            </div>
            <?php if (isset($order_data[0]->wallet_amount) && $order_data[0]->wallet_amount > 0): ?>
              <div class="ov-totals-row">
                <span class="ov-totals-label">Wallet Used</span>
                <span class="ov-totals-value">- <?= $currency_code . ' ' . number_format($order_data[0]->wallet_amount, 2) ?></span>
              </div>
            <?php endif; ?>
            <div class="ov-totals-row ov-totals-grand">
              <span class="ov-totals-label">Total</span>
              <span class="ov-totals-value">
                <?php
                // Inclusive prices already contain GST — do not add tax again
                $calculated_total = $_total_price + (isset($order_data[0]->delivery_charge) ? (float) $order_data[0]->delivery_charge : 0);
                $calculated_total -= (isset($order_data[0]->discount_amt) ? (float) $order_data[0]->discount_amt : 0);
                $calculated_total -= (isset($order_data[0]->wallet_amount) ? (float) $order_data[0]->wallet_amount : 0);

                // Use payable_amt if available, otherwise use calculated total
                $final_total = isset($order_data[0]->payable_amt) && $order_data[0]->payable_amt > 0
                  ? (float) $order_data[0]->payable_amt
                  : $calculated_total;
                echo $currency_code . ' ' . number_format($final_total, 2);
                ?>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT PANEL (30%) - Sticky -->
    <div class="col-lg-4 sticky-sidebar">

      <!-- ORDER ACTIONS CARD -->
      <div class="card">
        <div class="card-header ov-card-header">
          <i class="fa fa-bolt"></i> Order Actions
        </div>
        <div class="card-body">
          <?php
          $current_status = $order_data[0]->order_status;
          $has_shipping_label = !empty($order_data[0]->shipping_label);
          // Also check shipping_label_generated field if it exists
          if (isset($order_data[0]->shipping_label_generated) && $order_data[0]->shipping_label_generated == 1) {
            $has_shipping_label = true;
          }
          $courier = isset($order_data[0]->courier) ? $order_data[0]->courier : '';
          $erp_courier_id = isset($order_data[0]->erp_courier_id) ? (int) $order_data[0]->erp_courier_id : 0;
          $awb_no = isset($order_data[0]->awb_no) ? trim($order_data[0]->awb_no) : '';
          $has_courier_selected = ($courier == 'manual' && $erp_courier_id > 0);
          ?>
          <?php if ($order_data[0]->payment_status != 'success'): ?>
            <?php
            $view_order_source = isset($order_data[0]->source) ? strtolower(trim((string)$order_data[0]->source)) : '';
            $view_pay_status = strtolower(trim((string)$order_data[0]->payment_status));
            $view_pay_method = isset($order_data[0]->payment_method) ? strtolower(trim((string)$order_data[0]->payment_method)) : '';
            $is_pos_pending = ($view_order_source === 'pos') && (
              $view_pay_status === 'pending' || $view_pay_status === 'failed' || $view_pay_status === 'unpaid'
              || $view_pay_method === 'pending'
            );
            ?>
            <div class="ov-alert-pending">
              <strong><i class="fa fa-exclamation-triangle me-1"></i> Payment Pending/Failed</strong>
              This order cannot be processed until payment is marked as success.
            </div>
            <?php if ($is_pos_pending): ?>
            <div class="d-grid mt-3">
              <a class="btn btn-success btn-lg ov-action-cta" href="<?php echo base_url('pos-books?collect=' . rawurlencode((string)$order_data[0]->order_unique_id)); ?>">
                <i class="fa fa-cash-register me-2"></i> Mark Payment in POS
              </a>
            </div>
            <?php else: ?>
            <div class="d-grid mt-3">
              <button class="btn btn-success btn-lg ov-action-cta btn-mark-success-detail" data-id="<?php echo $order_data[0]->order_unique_id; ?>">
                <i class="fa fa-check me-2"></i> Mark Payment as Success
              </button>
            </div>
            <?php endif; ?>
          <?php else: ?>


            <!-- Status 1 & 2: Pending / Processing - Shipper selection & Self Delivery flow (exclude 6 - Ready for Shipment) -->
            <?php if ($current_status == '1' || $current_status == 1 || $current_status == '2' || $current_status == 2): ?>
              <?php if (empty($courier)): ?>
                <!-- Shipper Selection -->
                <div class="mb-3">
                  <p class="text-muted mb-3 text-center mb-2"><strong>Select Shipping Method</strong><br />
                    <small class="text-muted">Assign a shipper to deliver your order</small>
                  </p>

                  <div class="ov-shipper-grid">
                    <button type="button" class="btn btn-outline-primary"
                      onclick="selectShipper('<?= $order_data[0]->id ?>', 'manual', this)">
                      <i class="fa fa-truck"></i> Self Delivery
                    </button>
                    <span class="ov-shipper-or">OR</span>
                    <button type="button" class="btn btn-outline-info" data-bs-toggle="modal"
                      data-bs-target="#thirdPartyShippingModal">
                      <i class="fa fa-shipping-fast"></i> 3rd Party
                    </button>
                  </div>
                </div>
                <?php
              elseif ($courier == 'manual'): ?>
                <!-- Self Delivery - Flow: 1) Generate Label, 2) Select Courier, 3) Ready to Ship -->
                <div class="mb-3">
                  <div class="alert alert-light border d-flex align-items-center mb-3">
                    <i class="fa fa-truck text-primary me-2"></i>
                    <span><strong>Self Delivery</strong> Selected</span>
                  </div>
                </div>
                <?php if (!$has_shipping_label && ($current_status == '2' || $current_status == 2)): ?>
                  <!-- Step 1: Generate shipping label first -->
                  <div class="d-grid">
                    <a href="<?php echo base_url('orders/generate_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                      class="btn btn-primary btn-lg" id="generateLabelBtn" onclick="showGenerateLoading(this); return true;">
                      <span id="generateLabelText">
                        <i class="fa fa-file-pdf me-2"></i> Generate Shipping Label
                      </span>
                      <span id="generateLabelSpinner" style="display: none;">
                        <i class="fa fa-spinner fa-spin me-2"></i> Generating...
                      </span>
                    </a>
                  </div>
                  <?php
                elseif (!$has_courier_selected): ?>
                  <!-- Step 2: After label generated, select courier -->
                  <div class="alert alert-light border mb-2 small">
                    <i class="fa fa-check-circle text-success me-1"></i> Shipping label generated
                  </div>
                  <div class="row" style="margin: 0;">
                    <div class="col-6" style="padding: 5px;">
                      <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                        class="btn btn-info btn-lg w-100" target="_blank" style="width: 100%;">
                        <i class="fa fa-download me-2"></i> Download Label
                      </a>
                    </div>
                    <div class="col-6" style="padding: 5px;">
                      <button type="button" class="btn btn-primary btn-lg w-100" data-bs-toggle="modal"
                        data-bs-target="#selectCourierModal" style="width: 100%;">
                        <i class="fa fa-truck me-2"></i> Select Courier
                      </button>
                    </div>
                  </div>
                  <?php
                else: ?>
                  <!-- Step 3: Label + Courier selected - Ready to Ship or Out for Delivery -->
                  <div class="alert alert-light border mb-2 small">
                    <strong>Courier:</strong>
                    <?= htmlspecialchars(isset($courier_info['courier_name']) ? $courier_info['courier_name'] : '-') ?>
                    <?php if (!empty($awb_no)): ?><br><strong>AWB:</strong> <code><?= htmlspecialchars($awb_no) ?></code><?php
                    endif; ?>
                    <a href="#" class="ms-2" data-bs-toggle="modal" data-bs-target="#selectCourierModal">Edit</a>
                  </div>
                  <div class="row" style="margin: 0;">
                    <div class="col-6" style="padding: 5px;">
                      <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                        class="btn btn-info btn-lg w-100" target="_blank" style="width: 100%;">
                        <i class="fa fa-download"></i> Download
                      </a>
                    </div>
                    <div class="col-6" style="padding: 5px;">
                      <button type="button" class="btn btn-warning btn-lg w-100"
                        onclick="markReadyToShip('<?= $order_data[0]->order_unique_id ?>', this)" style="width: 100%;">
                        <i class="fa fa-check-square-o"></i> Ready to Ship
                      </button>
                    </div>
                  </div>
                  <div class="text-center mt-2">
                    <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id . '?regenerate=1'); ?>"
                      class="text-muted small text-decoration-none" target="_blank" title="Regenerate Label">
                      <i class="fa fa-sync-alt me-1"></i> Regenerate Label
                    </a>
                  </div>
                  <?php
                endif; ?>
                <?php
              elseif ($courier == '3rd_party' || $courier == 'shiprocket'): ?>
                <!-- 3rd Party - Show provider info -->
                <?php
                $third_party_provider = isset($order_data[0]->third_party_provider) ? $order_data[0]->third_party_provider : 'shiprocket';
                $provider_label = ucfirst($third_party_provider);
                if ($provider_label == 'Bigship')
                  $provider_label = 'Big Ship';
                ?>
                <div class="mb-3">
                  <div class="alert alert-info border-0 mb-3">
                    <div class="d-flex align-items-center mb-2">
                      <i class="fa fa-shipping-fast me-2"></i>
                      <strong>3rd Party Shipping</strong>
                    </div>
                    <small class="text-muted"><?= htmlspecialchars($provider_label) ?></small>
                    <?php if (!empty($order_data[0]->pkg_length_cm) || !empty($order_data[0]->pkg_weight_kg)): ?>
                      <div class="mt-2 small">
                        <strong>Dimensions:</strong>
                        L: <?= htmlspecialchars($order_data[0]->pkg_length_cm ?? '-') ?> cm ×
                        B: <?= htmlspecialchars($order_data[0]->pkg_breadth_cm ?? '-') ?> cm ×
                        H: <?= htmlspecialchars($order_data[0]->pkg_height_cm ?? '-') ?> cm,
                        W: <?= htmlspecialchars($order_data[0]->pkg_weight_kg ?? '-') ?> kg
                      </div>
                      <?php
                    endif; ?>
                    <?php if (!empty($order_data[0]->awb_no)): ?>
                      <div class="mt-2">
                        <strong>AWB:</strong> <code><?= htmlspecialchars($order_data[0]->awb_no) ?></code>
                      </div>
                      <?php
                    endif; ?>
                  </div>
                </div>
                <?php if ($has_shipping_label): ?>
                  <div class="row" style="margin: 0;">
                    <div class="col-6" style="padding: 5px;">
                      <button type="button" class="btn btn-warning btn-lg w-100"
                        onclick="markReadyToShip('<?= $order_data[0]->order_unique_id ?>', this)" style="width: 100%;">
                        <i class="fa fa-check-square-o"></i> Ready to Ship
                      </button>
                    </div>
                    <div class="col-6" style="padding: 5px;">
                      <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                        class="btn btn-outline-info btn-lg w-100" target="_blank" style="width: 100%;">
                        <i class="fa fa-download"></i> Download
                      </a>
                    </div>
                  </div>
                  <div class="text-center mt-2">
                    <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id . '?regenerate=1'); ?>"
                      class="text-muted small text-decoration-none" target="_blank" title="Regenerate Label">
                      <i class="fa fa-sync-alt me-1"></i> Regenerate Label
                    </a>
                  </div>
                <?php else: ?>
                  <div class="d-grid mb-2">
                    <a href="<?php echo base_url('orders/generate_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                      class="btn btn-primary btn-lg" id="generateLabelBtn" onclick="showGenerateLoading(this); return true;">
                      <span id="generateLabelText">
                        <i class="fa fa-file-pdf me-2"></i> Generate Shipping Label
                      </span>
                      <span id="generateLabelSpinner" style="display: none;">
                        <i class="fa fa-spinner fa-spin me-2"></i> Generating...
                      </span>
                    </a>
                  </div>
                <?php endif; ?>
                <?php
              endif; ?>
              <?php
            endif; ?>

            <!-- Status 6: Ready for Shipment - Warehouse marked ready, show Out for Delivery button -->
            <?php if ($current_status == '6' || $current_status == 6): ?>
              <?php if ($has_shipping_label): ?>
                <div class="row" style="margin: 0;">
                  <div class="col-6" style="padding: 5px;">
                    <button type="button" class="btn btn-success btn-lg w-100"
                      onclick="moveToOutForDelivery('<?= $order_data[0]->order_unique_id ?>', this)" style="width: 100%;">
                      <i class="fa fa-truck"></i> Out for Delivery
                    </button>
                  </div>
                  <div class="col-6" style="padding: 5px;">
                    <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                      class="btn btn-outline-info btn-lg w-100" target="_blank" style="width: 100%;">
                      <i class="fa fa-download"></i> Download Label
                    </a>
                  </div>
                </div>
                <div class="text-center mt-2">
                  <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id . '?regenerate=1'); ?>"
                    class="text-muted small text-decoration-none" target="_blank" title="Regenerate Label">
                    <i class="fa fa-sync-alt me-1"></i> Regenerate Label
                  </a>
                </div>
                <?php
              else: ?>
                <div class="d-grid">
                  <button type="button" class="btn btn-success btn-lg"
                    onclick="moveToOutForDelivery('<?= $order_data[0]->order_unique_id ?>', this)">
                    <i class="fa fa-truck me-2"></i> Out for Delivery
                  </button>
                </div>
                <?php
              endif; ?>
              <div class="row mt-2" style="margin: 0;">
                <div class="col-12" style="padding: 5px;">
                  <button type="button" class="btn btn-outline-warning btn-lg w-100"
                    onclick="unmarkReadyToShip('<?= $order_data[0]->order_unique_id ?>', this)" style="width: 100%;">
                    <i class="fa fa-undo"></i> Unmark Ready (Move Back to Processing)
                  </button>
                </div>
              </div>
              <?php
            endif; ?>

            <!-- Status 3: Out for Delivery - Show Delivered button + Move back to Processing -->
            <?php if ($current_status == '3' || $current_status == 3): ?>
              <?php if ($has_shipping_label): ?>
                <div class="row" style="margin: 0;">
                  <div class="col-6" style="padding: 5px;">
                    <button type="button" class="btn btn-success btn-lg w-100"
                      onclick="moveToDelivered('<?= $order_data[0]->order_unique_id ?>', this)" style="width: 100%;">
                      <i class="fa fa-check-circle"></i> Delivered
                    </button>
                  </div>
                  <div class="col-6" style="padding: 5px;">
                    <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                      class="btn btn-outline-info btn-lg w-100" target="_blank" style="width: 100%;">
                      <i class="fa fa-download"></i> Download
                    </a>
                  </div>
                </div>
                <?php
              else: ?>
                <div class="d-grid">
                  <button type="button" class="btn btn-success btn-lg"
                    onclick="moveToDelivered('<?= $order_data[0]->order_unique_id ?>', this)">
                    <i class="fa fa-check-circle me-2"></i> Mark as Delivered
                  </button>
                </div>
                <?php
              endif; ?>
              <?php
            endif; ?>

            <!-- Status 4: Delivered - Show info only -->
            <?php if ($current_status == '4' || $current_status == 4): ?>
              <div class="alert alert-success border-0 mb-3">
                <div class="d-flex align-items-center mb-2">
                  <i class="fa fa-check-circle me-2"></i>
                  <strong>Order Delivered</strong>
                </div>
                <?php if (!empty($order_data[0]->delivery_date)): ?>
                  <small class="text-muted">
                    <?= date('D, M d, Y, h:i A', strtotime($order_data[0]->delivery_date)) ?>
                  </small>
                  <?php
                endif; ?>
              </div>
              <?php if ($has_shipping_label): ?>
                <div class="d-grid">
                  <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                    class="btn btn-outline-info" target="_blank">
                    <i class="fa fa-download me-2"></i> Download Label
                  </a>
                </div>
                <?php
              endif; ?>
              <?php
            endif; ?>
          <?php endif; ?>
        </div>
      </div>

      <?php
      // Courier Information - show for self delivery when shipping label generated
      $show_courier_block = ($courier == 'manual' && $has_shipping_label && $erp_courier_id > 0);
      $courier_name_display = isset($courier_info['courier_name']) ? $courier_info['courier_name'] : '-';
      ?>
      <?php if ($show_courier_block): ?>
        <?php $shipping_no = isset($order_data[0]->ship_order_id) ? trim($order_data[0]->ship_order_id) : ''; ?>
        <!-- COURIER INFORMATION CARD (Self Delivery) - Compact -->
        <div class="card">
          <div class="card-header ov-card-header">
            <i class="fa fa-truck"></i> Courier
          </div>
          <div class="card-body py-2 small">
            <div class="d-flex flex-wrap gap-2 align-items-center">
              <span class="text-primary fw-bold"><?= htmlspecialchars($courier_name_display) ?></span>
              <?php if (!empty($shipping_no)): ?>
                <span>·</span>
                <span><strong>Shipping #:</strong> <code class="px-1"><?= htmlspecialchars($shipping_no) ?></code></span>
                <?php
              endif; ?>
              <?php if (!empty($awb_no)): ?>
                <span>·</span>
                <span><strong>AWB:</strong> <code class="px-1"><?= htmlspecialchars($awb_no) ?></code></span>
                <?php
              endif; ?>
            </div>
            <?php if (!empty($order_data[0]->track_url)):
              $track_url_display = $order_data[0]->track_url;
              $track_url_href = $track_url_display;
              if (!empty($awb_no)) {
                $track_url_href = str_replace(array('{{tracking_id}}', '{tracking_id}', '{{awb}}', '{awb}'), $awb_no, $track_url_display);
              }
              ?>
              <div class="mt-1">
                <a href="<?= htmlspecialchars($track_url_href) ?>" target="_blank" rel="noopener" class="text-break"
                  style="font-size: 0.8rem;">
                  <?= htmlspecialchars(strlen($track_url_display) > 45 ? substr($track_url_display, 0, 45) . '…' : $track_url_display) ?>
                </a>
              </div>
              <?php
            endif; ?>
            <?php if (!empty($order_data[0]->track_date)): ?>
              <div class="mt-1 text-muted" style="font-size: 0.75rem;">
                <i class="fa fa-clock-o me-1"></i><?= date('d M Y, h:i A', strtotime($order_data[0]->track_date)) ?>
              </div>
              <?php
            endif; ?>
          </div>
        </div>
        <?php
      endif; ?>

      <!-- PACKAGE WEIGHT & BOOKSET INFO CARD -->
      <div class="card">
        <div class="card-header ov-card-header">
          <i class="fa fa-weight"></i> Package Information
        </div>
        <div class="card-body">
          <?php
          // Display total package weight
          $total_weight_gm = isset($order_data[0]->total_weight_gm) ? (float) $order_data[0]->total_weight_gm : 0;
          if ($total_weight_gm > 0) {
            $total_weight_kg = $total_weight_gm / 1000;
            ?>
            <div class="mb-3">
              <div class="d-flex align-items-center">
                <i class="fa fa-weight me-2 text-primary"></i>
                <div>
                  <strong>Total Package Weight:</strong><br>
                  <span class="text-muted">
                    <?= number_format($total_weight_gm, 2) ?> gm
                    (<?= number_format($total_weight_kg, 2) ?> kg)
                  </span>
                </div>
              </div>
            </div>
            <?php
          } else {
            ?>
            <div class="mb-3">
              <div class="d-flex align-items-center">
                <i class="fa fa-weight me-2 text-muted"></i>
                <div>
                  <strong>Total Package Weight:</strong><br>
                  <span class="text-muted">Not available</span>
                </div>
              </div>
            </div>
            <?php
          }

          // Display bookset information if order is bookset
          if (isset($order_type) && $order_type == 'bookset' && !empty($bookset_info)) {
            $side_student = trim(
              (isset($bookset_info->f_name) ? $bookset_info->f_name : '') . ' ' .
              (isset($bookset_info->m_name) ? $bookset_info->m_name : '') . ' ' .
              (isset($bookset_info->s_name) ? $bookset_info->s_name : '')
            );
            ?>
            <hr class="my-3">
            <div class="ov-info-panel ov-info-panel--student">
              <strong class="mb-2 d-block">Bookset Details</strong>
              <?php if (!empty($bookset_info->school_name)): ?>
                <div class="mb-2">
                  <i class="fa fa-school me-2 text-info"></i>
                  <strong>School:</strong> <?= htmlspecialchars($bookset_info->school_name) ?>
                </div>
                <?php
              endif; ?>
              <?php if (!empty($bookset_info->board_name)): ?>
                <div class="mb-2">
                  <i class="fa fa-book me-2 text-success"></i>
                  <strong>Board:</strong> <?= htmlspecialchars($bookset_info->board_name) ?>
                </div>
                <?php
              endif; ?>
              <?php if (!empty($bookset_info->grade_name)): ?>
                <div class="mb-2">
                  <i class="fa fa-graduation-cap me-2 text-warning"></i>
                  <strong>Grade:</strong> <?= htmlspecialchars($bookset_info->grade_name) ?>
                </div>
                <?php
              endif; ?>
              <?php if ($side_student !== ''): ?>
                <div class="mb-2">
                  <i class="fa fa-user me-2 text-primary"></i>
                  <strong>Student:</strong> <?= htmlspecialchars($side_student) ?>
                </div>
                <?php
              endif; ?>
              <?php if (!empty($bookset_info->roll_number)): ?>
                <div class="mb-2">
                  <i class="fa fa-id-card me-2 text-muted"></i>
                  <strong>Roll:</strong> <?= htmlspecialchars($bookset_info->roll_number) ?>
                </div>
                <?php
              endif; ?>
            </div>
            <?php
          }

          // Display uniform order school/branch information (like bookset)
          if (isset($order_type) && $order_type == 'uniform' && !empty($uniform_info) && (!empty($uniform_info->school_name) || !empty($uniform_info->branch_name))) {
            ?>
            <hr class="my-3">
            <div>
              <strong class="mb-2 d-block">Uniform Order Details:</strong>
              <?php if (!empty($uniform_info->school_name)): ?>
                <div class="mb-2">
                  <i class="fa fa-school me-2 text-info"></i>
                  <strong>School:</strong> <?= htmlspecialchars($uniform_info->school_name) ?>
                </div>
                <?php
              endif; ?>
              <?php if (!empty($uniform_info->branch_name)): ?>
                <div class="mb-2">
                  <i class="fa fa-building me-2 text-primary"></i>
                  <strong>Branch:</strong> <?= htmlspecialchars($uniform_info->branch_name) ?>
                </div>
                <?php
              endif; ?>
              <?php if (!empty($uniform_info->address)): ?>
                <div class="mb-2 text-muted small">
                  <i class="fa fa-map-marker-alt me-2"></i>
                  <?= htmlspecialchars($uniform_info->address) ?>
                </div>
                <?php
              endif; ?>
            </div>
            <?php
          }

          $view_delivery_mode = 'home';
          if (isset($delivery_mode) && is_string($delivery_mode) && $delivery_mode !== '') {
            $view_delivery_mode = strtolower(trim($delivery_mode));
          } elseif (!empty($is_deliver_at_school)) {
            $view_delivery_mode = 'school';
          }
          if (!in_array($view_delivery_mode, array('home', 'school', 'store'), true)) {
            $view_delivery_mode = 'home';
          }
          ?>

          <?php if ($view_delivery_mode === 'store'): ?>
            <hr class="my-3">
            <div>
              <strong class="mb-2 d-block">Collect at Store:</strong>
              <div class="mb-2 ov-info-panel ov-info-panel--store">
                <i class="fa fa-store me-2 text-primary"></i>
                <?= nl2br(htmlspecialchars(!empty($store_address) ? $store_address : 'Store address not recorded')) ?>
                <?php if (!empty($store_pincode)): ?>
                  <div class="text-muted small mt-1">Pincode: <?= htmlspecialchars($store_pincode) ?></div>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>

          <?php
          // Deliver at School: School/Branch with address
          if ($view_delivery_mode === 'school' && isset($is_deliver_at_school) && $is_deliver_at_school && ((!empty($uniform_info) && !empty($uniform_info->display_name)) || !empty($address_arr[0]->address))) {
            ?>
            <hr class="my-3">
            <div>
              <strong class="mb-2 d-block">Delivery (School/Branch):</strong>
              <div class="mb-2">
                <i class="fa fa-school me-2 text-danger"></i>
                <strong><?= htmlspecialchars((!empty($uniform_info) && !empty($uniform_info->display_name)) ? $uniform_info->display_name : $address_arr[0]->address) ?></strong>
              </div>
              <?php if (!empty($uniform_info) && !empty($uniform_info->address)): ?>
                <div class="mb-2 text-muted small">
                  <i class="fa fa-map-marker-alt me-2"></i>
                  <?= htmlspecialchars($uniform_info->address) ?>
                </div>
                <?php
              endif; ?>
            </div>
            <?php
          }

          // Student details for school delivery only
          if ($view_delivery_mode === 'school' && isset($is_deliver_at_school) && $is_deliver_at_school) {
            ?>
            <hr class="my-3">
            <div>
              <strong class="mb-2 d-block">Student Details (Deliver at School):</strong>
              <?php if (!empty($uniform_student_details)): ?>
                <?php foreach ($uniform_student_details as $stu): ?>
                  <div class="mb-3 ov-info-panel ov-info-panel--student">
                    <?php if (!empty($stu->f_name)): ?>
                      <div><strong>Name:</strong> <?= htmlspecialchars($stu->f_name) ?></div><?php
                    endif; ?>
                    <?php if (!empty($stu->grade)): ?>
                      <div><strong>Grade:</strong> <?= htmlspecialchars($stu->grade) ?></div><?php
                    endif; ?>
                    <?php if (!empty($stu->roll_number)): ?>
                      <div><strong>Roll Number:</strong> <?= htmlspecialchars($stu->roll_number) ?></div><?php
                    endif; ?>
                    <?php if (!empty($stu->remarks)): ?>
                      <div><strong>Remarks:</strong> <?= htmlspecialchars($stu->remarks) ?></div><?php
                    endif; ?>
                  </div>
                  <?php
                endforeach; ?>
                <?php
              else: ?>
                <div class="text-muted small">No student details</div>
                <?php
              endif; ?>
            </div>
            <?php
          }
          ?>
        </div>
      </div>


      <!-- SOURCE INFO CARD -->
      <?php if (isset($order_data[0]->source) && $order_data[0]->source == 'app'): ?>
        <div class="card">
          <div class="card-header ov-card-header">
            <i class="fa fa-mobile"></i> App Source Details
          </div>
          <div class="card-body">
            <div class="d-flex flex-column gap-2">
              <div>
                <span class="badge bg-primary text-white">Source: Mobile App</span>
              </div>
              <?php if (!empty($agent_name)): ?>
                <div>
                  <i class="fa fa-user-circle me-1 text-muted"></i>
                  <strong>Agent:</strong> <?= htmlspecialchars($agent_name) ?>
                </div>
              <?php endif; ?>
              <?php if (!empty($app_school_name)): ?>
                <div>
                  <i class="fa fa-school me-1 text-muted"></i>
                  <strong>School:</strong> <?= htmlspecialchars($app_school_name) ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <!-- CUSTOMER CARD -->
      <div class="card">
        <div class="card-header ov-card-header">
          <i class="fa fa-user"></i> Customer
        </div>
        <div class="card-body">
          <div class="ov-person-name"><?= htmlspecialchars(isset($address_arr[0]->name) ? $address_arr[0]->name : $order_data[0]->user_name) ?></div>
          <div class="ov-person-meta">
            <?= htmlspecialchars(isset($address_arr[0]->mobile_no) ? $address_arr[0]->mobile_no : $order_data[0]->user_phone) ?>
          </div>
        </div>
      </div>

      <?php if (!empty($children_data)): ?>
        <!-- CHILDREN DETAILS CARD -->
        <div class="card">
          <div class="card-header ov-card-header">
            <i class="fa fa-child"></i> Children Details
          </div>
          <div class="card-body p-0">
            <?php foreach ($children_data as $i => $child): ?>
              <div class="d-flex align-items-center px-3 py-2 <?= $i > 0 ? 'border-top' : '' ?>">
                <div class="me-3 ov-child-avatar text-center">
                  <small class="fw-bold text-primary"><?= $i + 1 ?></small>
                </div>
                <div>
                  <div class="fw-bold text-dark">
                    <?= htmlspecialchars(isset($child['name']) ? $child['name'] : (isset($child['childName']) ? $child['childName'] : '—')) ?>
                  </div>
                  <?php if (!empty($child['grade'])): ?>
                    <div class="text-muted small"><i
                        class="fa fa-graduation-cap me-1"></i><?= htmlspecialchars($child['grade']) ?></div>
                    <?php
                  endif; ?>
                </div>
              </div>
              <?php
            endforeach; ?>
          </div>
        </div>
        <?php
      endif; ?>

      <!-- ADDRESS CARD -->
      <div class="card">
        <div class="card-header ov-card-header">
          <i class="fa fa-map-marker-alt"></i>
          <?php
            $addr_card_title = 'Billing & Shipping Address';
            if (isset($delivery_mode)) {
              if ($delivery_mode === 'store') $addr_card_title = 'Customer / Collect at Store';
              elseif ($delivery_mode === 'school') $addr_card_title = 'Customer / School Delivery';
              elseif ($delivery_mode === 'home') $addr_card_title = 'Shipping Address';
            }
            echo htmlspecialchars($addr_card_title);
          ?>
        </div>
        <div class="card-body">
          <?php if (isset($delivery_mode) && $delivery_mode === 'store'): ?>
            <div class="mb-2">
              <span class="badge badge-pill badge-deliver-store">Collect at Store</span>
            </div>
            <div><b><?= htmlspecialchars($order_data[0]->user_name) ?></b></div>
            <div class="text-muted"><?= htmlspecialchars($order_data[0]->user_phone) ?></div>
            <div class="mt-2 text-muted small">
              <?= nl2br(htmlspecialchars(!empty($store_address) ? $store_address : 'No home shipping address — customer collects at store.')) ?>
              <?php if (!empty($store_pincode)): ?>
                <div class="mt-1">Pincode: <?= htmlspecialchars($store_pincode) ?></div>
              <?php endif; ?>
            </div>
          <?php elseif (isset($address_arr[0])):
            $addr = $address_arr[0];
            $use_school_address = (isset($is_deliver_at_school) && $is_deliver_at_school && !empty($uniform_info) && !empty($uniform_info->display_name));
            $addr_line_empty = empty($addr->address) && empty($addr->city) && empty($addr->state) && empty($addr->pincode);
            ?>
            <div><b><?= htmlspecialchars(clean_recipient_name($addr->name ?? '', $order_data[0]->user_name ?? '')) ?></b></div>
            <div class="text-muted"><?= htmlspecialchars($addr->mobile_no) ?></div>
            <div class="mt-2">
              <?php
              if ($use_school_address) {
                echo htmlspecialchars($uniform_info->display_name);
                if (!empty($uniform_info->address)) {
                  echo '<br><span class="text-muted">' . htmlspecialchars($uniform_info->address) . '</span>';
                }
              } elseif ($addr_line_empty) {
                echo '<span class="text-muted">No shipping address recorded.</span>';
              } else {
                $address_parts = array();
                if (!empty($addr->address))
                  $address_parts[] = htmlspecialchars($addr->address);
                if (!empty($addr->city))
                  $address_parts[] = htmlspecialchars($addr->city);
                if (!empty($addr->state))
                  $address_parts[] = htmlspecialchars($addr->state);
                if (!empty($addr->pincode))
                  $address_parts[] = htmlspecialchars($addr->pincode);
                if (!empty($addr->country))
                  $address_parts[] = htmlspecialchars($addr->country);
                echo implode(', ', $address_parts);
              }
              ?>
            </div>
            <?php if (!$use_school_address && !empty($addr->landmark)): ?>
              <div class="mt-1 text-muted">
                <small>Landmark: <?= htmlspecialchars($addr->landmark) ?></small>
              </div>
              <?php
            endif; ?>
            <?php
          else: ?>
            <div class="text-muted">No address available</div>
            <?php
          endif; ?>
        </div>
      </div>

      <!-- PAYMENT CARD -->
      <div class="card">
        <div class="card-header ov-card-header">
          <i class="fa fa-credit-card"></i> Payment
        </div>
        <div class="card-body">
          <div class="ov-dl-list">
            <div class="ov-dl-row">
              <span>Method</span>
              <span>
                <?php if (isset($is_payment_at_school) && $is_payment_at_school): ?>
                  <span class="badge badge-payment-school"><?= htmlspecialchars($payment_method_display) ?></span>
                <?php else: ?>
                  <?= htmlspecialchars($payment_method_display) ?>
                <?php endif; ?>
              </span>
            </div>
            <div class="ov-dl-row">
              <span>Date</span>
              <span><?= date('d M Y, h:i A', strtotime($order_data[0]->order_date)); ?></span>
            </div>
            <?php if (!empty($order_data[0]->payment_id)): ?>
              <div class="ov-dl-row">
                <span>Payment ID</span>
                <span class="text-break"><?= htmlspecialchars($order_data[0]->payment_id) ?></span>
              </div>
            <?php endif; ?>
            <?php if (!empty($order_data[0]->razorpay_order_id)): ?>
              <div class="ov-dl-row">
                <span>Razorpay Order</span>
                <span class="text-break"><?= htmlspecialchars($order_data[0]->razorpay_order_id) ?></span>
              </div>
            <?php endif; ?>
            <?php if (!empty($order_data[0]->invoice_no)): ?>
              <div class="ov-dl-row">
                <span>Invoice #</span>
                <span><?= htmlspecialchars($order_data[0]->invoice_no) ?></span>
              </div>
            <?php endif; ?>
            <?php if (!empty($order_data[0]->txn_id)): ?>
              <div class="ov-dl-row">
                <span>Tran. ID</span>
                <span class="text-break"><?= htmlspecialchars($order_data[0]->txn_id) ?></span>
              </div>
            <?php endif; ?>
            <div class="ov-dl-row ov-totals-grand" style="margin-top:0.35rem;padding-top:0.65rem;">
              <span>Amount</span>
              <span>
                <?php
                // Prices are GST-inclusive — do not add $_total_tax again
                $payment_total = $_total_price + (isset($order_data[0]->delivery_charge) ? (float) $order_data[0]->delivery_charge : 0);
                $payment_total -= (isset($order_data[0]->discount_amt) ? (float) $order_data[0]->discount_amt : 0);
                $payment_total -= (isset($order_data[0]->wallet_amount) ? (float) $order_data[0]->wallet_amount : 0);
                $final_payment = isset($order_data[0]->payable_amt) && $order_data[0]->payable_amt > 0
                  ? (float) $order_data[0]->payable_amt
                  : $payment_total;
                echo $currency_code . ' ' . number_format($final_payment, 2);
                ?>
              </span>
            </div>
          </div>
        </div>
      </div>


    </div>

  </div>
</div>

<!-- Order Timeline Modal -->
<div class="modal fade" id="orderTimelineModal" tabindex="-1" aria-labelledby="orderTimelineModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="orderTimelineModalLabel">Order Timeline</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php
        date_default_timezone_set('Asia/Kolkata');
        if (empty($timeline_items) || !is_array($timeline_items)) {
          $timeline_items = array(
            array(
              'status' => 'Order Placed',
              'date' => $order_data[0]->order_date,
              'completed' => true,
              'notes' => '',
              'who' => '',
              'from' => ''
            )
          );
        }
        foreach ($timeline_items as $item) {
          $class = !empty($item['completed']) ? 'completed' : 'pending';
          $display_date = '';
          if (!empty($item['date']) && $item['date'] != '0000-00-00 00:00:00') {
            try {
              $date_obj = new DateTime($item['date']);
              $date_obj->setTimezone(new DateTimeZone('Asia/Kolkata'));
              $display_date = $date_obj->format('D, M d, Y, h:i A');
            } catch (Exception $e) {
              $display_date = date('D, M d, Y, h:i A', strtotime($item['date']));
            }
          } else {
            $display_date = !empty($item['date']) ? date('D, M d, Y, h:i A', strtotime($item['date'])) : '';
          }
          $who = !empty($item['who']) ? $item['who'] : '';
          $from = !empty($item['from']) ? $item['from'] : '';
          $notes = !empty($item['notes']) ? $item['notes'] : '';
          // Prefer structured Who/From from notes when missing
          if (($who === '' || $from === '') && $notes !== '') {
            if (preg_match('/Who:\s*([^·]+)/i', $notes, $wm) && $who === '') {
              $who = trim($wm[1]);
            }
            if (preg_match('/From:\s*([^·]+)/i', $notes, $fm) && $from === '') {
              $from = trim($fm[1]);
            }
          }
          // Clean localhost IP display
          $from = preg_replace('/\s*\(::1\)\s*/', ' (localhost)', $from);
          $from = preg_replace('/\s*\(127\.0\.0\.1\)\s*/', ' (localhost)', $from);
          // Remove duplicated Who/When/From segments from notes body
          if ($notes !== '') {
            $note_parts = preg_split('/\s*·\s*/u', $notes);
            $clean_parts = array();
            foreach ($note_parts as $np) {
              $np = trim($np);
              if ($np === '') continue;
              if (preg_match('/^(Who|When|From)\s*:/i', $np)) continue;
              $clean_parts[] = $np;
            }
            $notes = implode(' · ', $clean_parts);
          }
          ?>
          <div class="timeline-item <?= $class ?>">
            <div><b>✔ <?= htmlspecialchars($item['status']) ?></b></div>
            <small class="text-muted"><?= htmlspecialchars($display_date) ?></small>
            <?php if ($who !== '' || $from !== ''): ?>
              <div class="mt-1">
                <?php if ($who !== ''): ?>
                  <small class="d-block text-dark"><strong>Who:</strong> <?= htmlspecialchars($who) ?></small>
                <?php endif; ?>
                <?php if ($from !== ''): ?>
                  <small class="d-block text-muted"><strong>From:</strong> <?= htmlspecialchars($from) ?></small>
                <?php endif; ?>
              </div>
            <?php endif; ?>
            <?php if ($notes !== ''): ?>
              <div class="mt-1"><small class="text-muted"><?= htmlspecialchars($notes) ?></small></div>
            <?php endif; ?>
          </div>
          <?php
        }
        ?>
      </div>
    </div>
  </div>
</div>
<!-- 3rd Party Shipping Modal -->
<div class="modal fade" id="thirdPartyShippingModal" tabindex="-1" aria-labelledby="thirdPartyShippingModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">

      <!-- Header -->
      <div class="modal-header">
        <h5 class="modal-title" id="thirdPartyShippingModalLabel">
          3rd Party Shipping
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Body -->
      <div class="modal-body">

        <!-- Provider Selection -->
        <div class="mb-4">
          <label class="form-label fw-bold">Select 3rd Party Provider</label>
          <div id="thirdPartyProvidersContainer" class="d-flex gap-2 flex-wrap">
            <span class="text-muted">Loading providers...</span>
          </div>
          <input type="hidden" id="thirdPartyProvider">
        </div>

        <!-- Pickup Address -->
        <div class="mb-4" id="pickupAddressSection" style="display:none;">
          <label class="form-label fw-bold">Pickup Address</label>
          <select id="pickupAddressSelect" class="form-select">
            <option value="">Select Pickup Address</option>
          </select>
        </div>

        <!-- Package Dimensions -->
        <div class="mb-3">
          <label class="form-label fw-bold">Package Dimensions</label>
          <div class="row g-2">
            <div class="col-6 col-md-3">
              <label class="form-label small text-muted">Length (cm)</label>
              <input type="number" id="pkgLength" class="form-control" min="0" step="0.01" placeholder="0" value="<?= !empty($order_data[0]->pkg_length_cm) && (float)$order_data[0]->pkg_length_cm > 0 ? (float)$order_data[0]->pkg_length_cm : 42 ?>">
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small text-muted">Breadth (cm)</label>
              <input type="number" id="pkgBreadth" class="form-control" min="0" step="0.01" placeholder="0" value="<?= !empty($order_data[0]->pkg_breadth_cm) && (float)$order_data[0]->pkg_breadth_cm > 0 ? (float)$order_data[0]->pkg_breadth_cm : 30 ?>">
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small text-muted">Height (cm)</label>
              <input type="number" id="pkgHeight" class="form-control" min="0" step="0.01" placeholder="0" value="<?= !empty($order_data[0]->pkg_height_cm) && (float)$order_data[0]->pkg_height_cm > 0 ? (float)$order_data[0]->pkg_height_cm : 17 ?>">
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small text-muted">Weight (kg)</label>
              <input type="number" id="pkgWeight" class="form-control" min="0" step="0.01" placeholder="0" value="<?= !empty($order_data[0]->pkg_weight_kg) && (float)$order_data[0]->pkg_weight_kg > 0 ? (float)$order_data[0]->pkg_weight_kg : (!empty($order_data[0]->total_weight_gm) && (float)$order_data[0]->total_weight_gm > 0 ? round((float)$order_data[0]->total_weight_gm / 1000, 2) : 5) ?>">
            </div>
          </div>
        </div>


        <div class="mb-3" id="velocityScheduleSection" style="display:none;">
          <label class="form-label fw-bold">Pickup Schedule (Velocity Only)</label>
          <div class="row g-2">
            <div class="col-md-4">
              <input type="date" id="scheduleDate" class="form-control">
            </div>
            <div class="col-md-4">
              <input type="time" id="fromTime" class="form-control">
            </div>
            <div class="col-md-4">
              <input type="time" id="toTime" class="form-control">
            </div>
          </div>
        </div>


      </div>

      <!-- Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          Cancel
        </button>



        <button type="button" class="btn btn-primary" id="saveThirdPartyBtn" disabled
          onclick="saveThirdPartyShipping()">
          <span id="saveBtnText">
            <i class="fa fa-save me-1"></i> Save & Continue
          </span>
          <span id="saveBtnLoader" style="display:none;">
            <i class="fa fa-spinner fa-spin me-1"></i> Processing...
          </span>
        </button>

      </div>

    </div>
  </div>
</div>
<!-- Select Courier & AWB Modal (Self Delivery) -->
<div class="modal fade" id="selectCourierModal" tabindex="-1" aria-labelledby="selectCourierModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="selectCourierModalLabel">Select Courier</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="courierStep1" class="courier-step">
          <p class="text-muted mb-3">Select the courier for this order:</p>
          <div id="courierListContainer" class="list-group">
            <div id="courierListLoading" class="text-center py-4">
              <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span>
              </div>
              <p class="mt-2 text-muted">Loading couriers...</p>
            </div>
            <div id="courierListEmpty" class="alert alert-warning" style="display: none;">No couriers found. Please add
              couriers in <a href="<?php echo base_url('couriers'); ?>">Couriers</a> first.</div>
          </div>
        </div>
        <div id="courierStep2" class="courier-step mt-3" style="display: none;">
          <hr>
          <p class="text-muted mb-2">AWB / Tracking Number <small class="text-muted">(optional - leave blank to
              skip)</small>:</p>
          <input type="text" id="awbNumberInput" class="form-control form-control-lg" placeholder="e.g. 123456789012"
            maxlength="50">
          <input type="hidden" id="selectedCourierId" value="">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="saveCourierAwbBtn" onclick="saveCourierAndAwb()" disabled>
          <i class="fa fa-save me-1"></i> Save & Continue
        </button>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript for Order Actions -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  // Function to show loading spinner for generate label button
  function showGenerateLoading(btn) {
    var btnElement = $(btn);
    var textSpan = $('#generateLabelText');
    var spinnerSpan = $('#generateLabelSpinner');

    // Disable button and show loading
    btnElement.prop('disabled', true).addClass('disabled');
    textSpan.hide();
    spinnerSpan.show();

    // The page will redirect, so the loading will be visible until redirect
    // If redirect fails, we can add a timeout to re-enable (optional)
    setTimeout(function () {
      // Re-enable after 30 seconds if still on page (fallback)
      btnElement.prop('disabled', false).removeClass('disabled');
      textSpan.show();
      spinnerSpan.hide();
    }, 30000);
  }

  // Function to show loading spinner for regenerate label button
  function showRegenerateLoading(btn) {
    var btnElement = $(btn);
    var textSpan = $('#regenerateLabelText');
    var spinnerSpan = $('#regenerateLabelSpinner');

    // Disable button and show loading
    btnElement.prop('disabled', true).addClass('disabled');
    textSpan.hide();
    spinnerSpan.show();

    // The page will redirect, so the loading will be visible until redirect
    // If redirect fails, we can add a timeout to re-enable (optional)
    setTimeout(function () {
      // Re-enable after 30 seconds if still on page (fallback)
      btnElement.prop('disabled', false).removeClass('disabled');
      textSpan.show();
      spinnerSpan.hide();
    }, 30000);
  }
  /*
  function moveToProcessing(orderUniqueId, btnElement) {
    // Disable button and show loading state
    var $btn = $(btnElement);
    var originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');

    $.ajax({
      url: '<?php echo base_url("orders/move_to_processing_single"); ?>',
  type: 'POST',
    data: {
    order_unique_id: orderUniqueId
  },
  dataType: 'json',
    success: function(response) {
      if (response.status == '200') {
        location.reload();
      } else {
        alert(response.message || 'Error updating order status');
        $btn.prop('disabled', false).html(originalText);
      }
    },
  error: function() {
    alert('Error updating order status. Please try again.');
    $btn.prop('disabled', false).html(originalText);
  }
    });
  }*/

  function selectShipper(orderId, courierType, btnElement) {

    Swal.fire({
      title: 'Are you sure?',
      text: "You want to assign this courier?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, assign it!'
    }).then((result) => {

      if (result.isConfirmed) {

        var $btn = $(btnElement);
        var originalText = $btn.html();
        $btn.prop('disabled', true)
          .html('<i class="fa fa-spinner fa-spin"></i> Processing...');

        $.ajax({
          url: '<?php echo base_url("orders/bulk_set_shipper"); ?>',
          type: 'POST',
          data: {
            order_ids: [orderId],
            courier: courierType,
            <?php echo $this->security->get_csrf_token_name(); ?>: '<?php echo $this->security->get_csrf_hash(); ?>'
          },
          dataType: 'json',
          success: function (response) {
            if (response.status == '200') {

              Swal.fire({
                icon: 'success',
                title: 'Assigned!',
                text: 'Courier assigned successfully.',
                timer: 1500,
                showConfirmButton: false
              }).then(() => {
                location.reload();
              });

            } else {
              Swal.fire('Error', response.message || 'Error setting shipper', 'error');
              $btn.prop('disabled', false).html(originalText);
            }
          },
          error: function (xhr) {
            let msg = 'Error setting shipper. Please try again.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
              msg = xhr.responseJSON.message;
            }

            Swal.fire('Error', msg, 'error');
            $btn.prop('disabled', false).html(originalText);
          }
        });

      }

    });
  }

  function moveToOutForDelivery(orderUniqueId, btnElement) {
    // Disable button and show loading state
    var $btn = $(btnElement);
    var originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');

    $.ajax({
      url: '<?php echo base_url("orders/move_to_out_for_delivery_single"); ?>',
      type: 'POST',
      data: {
        order_unique_id: orderUniqueId
      },
      dataType: 'json',
      success: function (response) {
        if (response.status == '200') {
          location.reload();
        } else {
          alert(response.message || 'Error updating order status');
          $btn.prop('disabled', false).html(originalText);
        }
      },
      error: function () {
        alert('Error updating order status. Please try again.');
        $btn.prop('disabled', false).html(originalText);
      }
    });
  }

  function moveToDelivered(orderUniqueId, btnElement) {
    // Disable button and show loading state
    var $btn = $(btnElement);
    var originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');

    $.ajax({
      url: '<?php echo base_url("orders/move_to_delivered_single"); ?>',
      type: 'POST',
      data: {
        order_unique_id: orderUniqueId
      },
      dataType: 'json',
      success: function (response) {
        if (response.status == '200') {
          location.reload();
        } else {
          alert(response.message || 'Error updating order status');
          $btn.prop('disabled', false).html(originalText);
        }
      },
      error: function () {
        alert('Error updating order status. Please try again.');
        $btn.prop('disabled', false).html(originalText);
      }
    });
  }

  // 3rd Party Shipping Modal (single order reuses bulk_save_third_party_shipping)
  var orderIdForThirdParty = '<?= (int) ($order_data[0]->id ?? 0) ?>';
  var orderUniqueIdForThirdParty = '<?= addslashes($order_data[0]->order_unique_id ?? '') ?>';


  // Select Courier Modal - load couriers when modal opens
  var orderUniqueIdForCourier = '<?= $order_data[0]->order_unique_id ?>';
  var existingCourierId = '<?= isset($order_data[0]->erp_courier_id) && $order_data[0]->erp_courier_id ? (int) $order_data[0]->erp_courier_id : 0 ?>';
  var existingAwbNo = '<?= isset($order_data[0]->awb_no) ? addslashes(trim($order_data[0]->awb_no)) : "" ?>';
  $('#selectCourierModal').on('show.bs.modal', function () {
    $('#courierListLoading').show();
    $('#courierListEmpty').hide();
    $('#courierStep2').hide();
    $('#selectedCourierId').val('');
    $('#awbNumberInput').val(existingAwbNo);
    $('#saveCourierAwbBtn').prop('disabled', true);
    $('#courierListContainer .list-group-item-action').remove();

    $.get('<?php echo base_url("orders/get_order_couriers"); ?>', function (data) {
      $('#courierListLoading').hide();
      if (data.success && data.couriers && data.couriers.length > 0) {
        data.couriers.forEach(function (c) {
          var item = $('<a href="#" class="list-group-item list-group-item-action courier-item" data-id="' + c.id + '" data-name="' + (c.courier_name || '').replace(/"/g, '&quot;') + '">' + (c.courier_name || 'Courier #' + c.id) + '</a>');
          $('#courierListContainer').append(item);
        });
        if (existingCourierId > 0) {
          $('#selectedCourierId').val(existingCourierId);
          $('#courierListContainer .courier-item[data-id="' + existingCourierId + '"]').addClass('active');
          $('#courierStep2').show();
          $('#saveCourierAwbBtn').prop('disabled', false);
        }
        $('#courierListContainer .courier-item').on('click', function (e) {
          e.preventDefault();
          var id = $(this).data('id');
          $('#selectedCourierId').val(id);
          $('#courierListContainer .courier-item').removeClass('active');
          $(this).addClass('active');
          $('#courierStep2').show();
          $('#awbNumberInput').focus();
          $('#saveCourierAwbBtn').prop('disabled', false);
        });
      } else {
        $('#courierListEmpty').show();
      }
    }).fail(function () {
      $('#courierListLoading').hide();
      $('#courierListEmpty').text('Failed to load couriers.').show();
    });
  });

  function saveCourierAndAwb() {
    var courierId = $('#selectedCourierId').val();
    var awbNo = $('#awbNumberInput').val().trim();
    if (!courierId || courierId == '0') {
      alert('Please select a courier.');
      return;
    }
    var $btn = $('#saveCourierAwbBtn');
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Saving...');

    $.ajax({
      url: '<?php echo base_url("orders/save_order_courier_awb"); ?>',
      type: 'POST',
      data: {
        order_unique_id: orderUniqueIdForCourier,
        erp_courier_id: courierId,
        awb_no: awbNo,
        <?php echo $this->security->get_csrf_token_name(); ?>: '<?php echo $this->security->get_csrf_hash(); ?>'
      },
      dataType: 'json',
      success: function (response) {
        if (response.status == '200') {
          $('#selectCourierModal').modal('hide');
          location.reload();
        } else {
          alert(response.message || 'Failed to save.');
          $btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Save & Continue');
        }
      },
      error: function () {
        alert('Error saving. Please try again.');
        $btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Save & Continue');
      }
    });
  }

  function markReadyToShip(orderUniqueId, btnElement) {
    // Disable button and show loading state
    var $btn = $(btnElement);
    var originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');

    $.ajax({
      url: '<?php echo base_url("orders/mark_ready_to_ship"); ?>',
      type: 'POST',
      data: {
        order_unique_id: orderUniqueId
      },
      dataType: 'json',
      success: function (response) {
        if (response.status == '200') {
          location.reload();
        } else {
          alert(response.message || 'Error marking order ready to ship');
          $btn.prop('disabled', false).html(originalText);
        }
      },
      error: function () {
        alert('Error marking order ready to ship. Please try again.');
        $btn.prop('disabled', false).html(originalText);
      }
    });
  }

  function unmarkReadyToShip(orderUniqueId, btnElement) {
    // Disable button and show loading state
    var $btn = $(btnElement);
    var originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');

    $.ajax({
      url: '<?php echo base_url("orders/unmark_ready_to_ship"); ?>',
      type: 'POST',
      data: {
        order_unique_id: orderUniqueId
      },
      dataType: 'json',
      success: function (response) {
        if (response.status == '200') {
          location.reload();
        } else {
          alert(response.message || 'Error unmarking order ready to ship');
          $btn.prop('disabled', false).html(originalText);
        }
      },
      error: function () {
        alert('Error unmarking order ready to ship. Please try again.');
        $btn.prop('disabled', false).html(originalText);
      }
    });
  }

  function moveBackToProcessing(orderUniqueId, btnElement) {
    Swal.fire({
      title: 'Move back to Processing?',
      text: 'This will move the order back to Processing and reset all shipping details (label, courier, AWB, tracking). Continue?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, move back'
    }).then(function (result) {
      if (!result.isConfirmed) return;
      var $btn = $(btnElement);
      var originalText = $btn.html();
      $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');
      $.ajax({
        url: '<?php echo base_url("orders/move_back_to_processing_single"); ?>',
        type: 'POST',
        data: { order_unique_id: orderUniqueId },
        dataType: 'json',
        success: function (response) {
          if (response.status == '200') {
            Swal.fire({ title: 'Success', text: response.message || 'Order moved back to Processing.', icon: 'success' }).then(function () { location.reload(); });
          } else {
            Swal.fire({ title: 'Error', text: response.message || 'Error moving order back.', icon: 'error' });
            $btn.prop('disabled', false).html(originalText);
          }
        },
        error: function () {
          Swal.fire({ title: 'Error', text: 'Error moving order back. Please try again.', icon: 'error' });
          $btn.prop('disabled', false).html(originalText);
        }
      });
    });
  }

  function moveBackToPending(orderUniqueId, btnElement) {
    Swal.fire({
      title: 'Move back to New Order?',
      text: 'This will move the order back to New Order and reset all processing/shipping details (including 3rd party shipping). Continue?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, move back'
    }).then(function (result) {
      if (!result.isConfirmed) return;
      var $btn = $(btnElement);
      var originalText = $btn.html();
      $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');
      $.ajax({
        url: '<?php echo base_url("orders/move_back_to_pending_single"); ?>',
        type: 'POST',
        data: { order_unique_id: orderUniqueId },
        dataType: 'json',
        success: function (response) {
          if (response.status == '200') {
            Swal.fire({ title: 'Success', text: response.message || 'Order moved back to New Order.', icon: 'success' }).then(function () { location.reload(); });
          } else {
            Swal.fire({ title: 'Error', text: response.message || 'Error moving order back.', icon: 'error' });
            $btn.prop('disabled', false).html(originalText);
          }
        },
        error: function () {
          Swal.fire({ title: 'Error', text: 'Error moving order back. Please try again.', icon: 'error' });
          $btn.prop('disabled', false).html(originalText);
        }
      });
    });
  }
  function cancelOrder(orderUniqueId, btnElement) {
    Swal.fire({
      title: 'Cancel Order?',
      text: 'Please provide a reason / remark for cancelling this order:',
      input: 'textarea',
      inputPlaceholder: 'Enter cancellation remark...',
      inputAttributes: {
        'aria-label': 'Type your cancellation remark here',
        'rows': 3
      },
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Yes, Cancel Order',
      cancelButtonText: 'Keep Order',
      inputValidator: function (value) {
        if (!value || !value.trim()) {
          return 'Cancellation remark is required!';
        }
      }
    }).then(function (result) {
      if (!result.isConfirmed) return;
      var remark = (result.value || '').trim();
      if (!remark) return;

      var $btn = $(btnElement);
      var originalText = $btn.html();
      $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Cancelling...');
      $.ajax({
        url: '<?php echo base_url("orders/bulk_cancel_orders"); ?>',
        type: 'POST',
        data: { 
          order_ids: [<?= (int)$order_data[0]->id ?>],
          order_unique_id: orderUniqueId,
          remark: remark
        },
        dataType: 'json',
        success: function (response) {
          if (response.status == '200') {
            Swal.fire({ title: 'Cancelled!', text: response.message || 'Order has been cancelled successfully.', icon: 'success' }).then(function () { location.reload(); });
          } else {
            Swal.fire({ title: 'Error', text: response.message || 'Error cancelling order.', icon: 'error' });
            $btn.prop('disabled', false).html(originalText);
          }
        },
        error: function () {
          Swal.fire({ title: 'Error', text: 'Error cancelling order. Please try again.', icon: 'error' });
          $btn.prop('disabled', false).html(originalText);
        }
      });
    });
  }

</script>

<script>
  $('#thirdPartyShippingModal').on('show.bs.modal', function () {

    $('#thirdPartyProvider').val('');
    $('#pickupAddressSection').hide();
    $('#pickupAddressSelect').html('<option value="">Select Pickup Address</option>');
    $('#velocityScheduleSection').hide();
    $('#saveThirdPartyBtn').prop('disabled', true);
    $('#saveBtnText').show();
    $('#saveBtnLoader').hide();
    $('#thirdPartyProvidersContainer').html('<span class="text-muted">Loading providers...</span>');

    var defaultLength = '<?= !empty($order_data[0]->pkg_length_cm) && (float)$order_data[0]->pkg_length_cm > 0 ? (float)$order_data[0]->pkg_length_cm : 42 ?>';
    var defaultBreadth = '<?= !empty($order_data[0]->pkg_breadth_cm) && (float)$order_data[0]->pkg_breadth_cm > 0 ? (float)$order_data[0]->pkg_breadth_cm : 30 ?>';
    var defaultHeight = '<?= !empty($order_data[0]->pkg_height_cm) && (float)$order_data[0]->pkg_height_cm > 0 ? (float)$order_data[0]->pkg_height_cm : 17 ?>';
    var defaultWeight = '<?= !empty($order_data[0]->pkg_weight_kg) && (float)$order_data[0]->pkg_weight_kg > 0 ? (float)$order_data[0]->pkg_weight_kg : (!empty($order_data[0]->total_weight_gm) && (float)$order_data[0]->total_weight_gm > 0 ? round((float)$order_data[0]->total_weight_gm / 1000, 2) : 5) ?>';

    if (!$('#pkgLength').val() || parseFloat($('#pkgLength').val()) <= 0) {
      $('#pkgLength').val(defaultLength);
    }
    if (!$('#pkgBreadth').val() || parseFloat($('#pkgBreadth').val()) <= 0) {
      $('#pkgBreadth').val(defaultBreadth);
    }
    if (!$('#pkgHeight').val() || parseFloat($('#pkgHeight').val()) <= 0) {
      $('#pkgHeight').val(defaultHeight);
    }
    if (!$('#pkgWeight').val() || parseFloat($('#pkgWeight').val()) <= 0) {
      $('#pkgWeight').val(defaultWeight);
    }

    $.get('<?php echo base_url("vendor/orders/get_active_shipping_providers"); ?>', function (res) {

      if (res.success && res.providers.length > 0) {

        var html = '';

        res.providers.forEach(function (p) {
          html += `
            <button type="button"
                class="btn btn-outline-primary third-party-option"
                data-provider="${p.provider}">
              ${p.provider.charAt(0).toUpperCase() + p.provider.slice(1)}
            </button>`;
        });

        $('#thirdPartyProvidersContainer').html(html);

      } else {
        $('#thirdPartyProvidersContainer').html(
          '<span class="text-danger">No active providers found</span>'
        );
      }

    }, 'json');
  });


  // Provider Click
  $(document).on('click', '.third-party-option', function () {

    var provider = $(this).data('provider');

    $('.third-party-option').removeClass('active');
    $(this).addClass('active');

    $('#thirdPartyProvider').val(provider);

    loadPickupAddresses(provider);
    validateThirdPartyForm();
  });


  /* =========================================
    GLOBAL CSRF SETUP
  ========================================= */

  var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
  var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';


  /* =========================================
    SAVE THIRD PARTY SHIPPING (USING BULK ENDPOINT)
  ========================================= */
  function saveThirdPartyShipping() {

    var $btn = $('#saveThirdPartyBtn');
    if ($btn.prop('disabled')) return;

    var provider = $('#thirdPartyProvider').val();
    var pickup = $('#pickupAddressSelect').val();
    var length = parseFloat($('#pkgLength').val()) || 0;
    var breadth = parseFloat($('#pkgBreadth').val()) || 0;
    var height = parseFloat($('#pkgHeight').val()) || 0;
    var weight = parseFloat($('#pkgWeight').val()) || 0;
    var scheduleDate = $('#scheduleDate').val();
    var fromTime = $('#fromTime').val();
    var toTime = $('#toTime').val();

    if (!orderIdForThirdParty) {
      Swal.fire('Error', 'Invalid order ID.', 'warning');
      return;
    }

    if (!provider || !pickup) {
      Swal.fire('Error', 'Select provider & pickup address.', 'warning');
      return;
    }

    if (weight <= 0) {
      Swal.fire('Error', 'Enter valid weight.', 'warning');
      return;
    }

    if (length <= 0 || breadth <= 0 || height <= 0) {
      Swal.fire('Error', 'Package dimensions must be greater than 0.', 'warning');
      return;
    }

    if (provider.toLowerCase() === 'velocity') {
      if (!scheduleDate || !fromTime || !toTime) {
        Swal.fire('Error', 'Pickup schedule is required for Velocity.', 'warning');
        return;
      }

      let now = new Date();
      let selectedDate = new Date(scheduleDate + 'T' + fromTime);

      // Past date check
      if (selectedDate < now) {
        Swal.fire('Error', 'Pickup time cannot be in the past.', 'warning');
        return;
      }

      // Time comparison
      if (fromTime >= toTime) {
        Swal.fire('Error', 'From Time must be earlier than To Time.', 'warning');
        return;
      }

      // Optional: Minimum 30 minutes window
      let from = new Date(scheduleDate + 'T' + fromTime);
      let to = new Date(scheduleDate + 'T' + toTime);

      let diffMinutes = (to - from) / 60000;

      if (diffMinutes < 30) {
        Swal.fire('Error', 'Pickup window must be at least 30 minutes.', 'warning');
        return;
      }
    }

    var ajaxData = {
      order_ids: [orderIdForThirdParty],
      third_party_provider: provider,
      pickup_address_id: pickup,
      length: length,
      breadth: breadth,
      height: height,
      weight: weight
    };
    ajaxData[csrfName] = csrfHash;

    if (provider.toLowerCase() === 'velocity') {
      ajaxData.schedule_date = scheduleDate;
      ajaxData.from_Time = fromTime;
      ajaxData.to_Time = toTime;
    }

    $btn.prop('disabled', true);
    $('#saveBtnText').hide();
    $('#saveBtnLoader').show();

    $.ajax({
      url: '<?php echo base_url("orders/bulk_save_third_party_shipping"); ?>',
      type: 'POST',
      dataType: 'json',
      data: ajaxData
    })
      .done(function (res) {
        if (res.csrf && res.csrf.hash) {
          csrfHash = res.csrf.hash;
        }

        if (res.status === '200') {
          var failedData = res.data && typeof res.data === 'object' && Object.keys(res.data).length > 0;
          if (failedData) {
            $btn.prop('disabled', false);
            $('#saveBtnText').show();
            $('#saveBtnLoader').hide();

            var failedMsg = '';
            for (var ord in res.data) {
              failedMsg += res.data[ord] + '\n';
            }
            Swal.fire({
              title: 'Shipping allocation failed',
              html: '<p class="text-start mb-2">' + (res.message || 'Booking failed.') + '</p>' +
                    '<pre class="text-start small bg-light p-2 rounded mb-0" style="max-height: 200px; overflow: auto; white-space: pre-wrap;">' + failedMsg.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</pre>',
              icon: 'error',
              customClass: { confirmButton: 'btn btn-primary' },
              buttonsStyling: false
            });
          } else {
            Swal.fire({
              title: 'Success',
              text: res.message || '3rd party shipping saved.',
              icon: 'success',
              customClass: { confirmButton: 'btn btn-primary' },
              buttonsStyling: false
            }).then(() => location.reload());
          }
        } else {
          $btn.prop('disabled', false);
          $('#saveBtnText').show();
          $('#saveBtnLoader').hide();

          var errDetail = res.data && typeof res.data === 'object' && Object.keys(res.data).length > 0
            ? '<pre class="text-start small bg-light p-2 rounded mt-2" style="white-space: pre-wrap;">' + Object.keys(res.data).map(function(k){ return (Object.keys(res.data).length > 1 ? k + ': ' : '') + res.data[k]; }).join('\n').replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</pre>'
            : '';

          Swal.fire({
            title: 'Shipping allocation failed',
            html: '<p class="mb-0">' + (res.message || 'Could not assign shipping. Please try again.').replace(/\n/g, '<br>') + '</p>' + errDetail,
            icon: 'error',
            customClass: { confirmButton: 'btn btn-primary' },
            buttonsStyling: false
          });
        }
      })
      .fail(function () {
        $btn.prop('disabled', false);
        $('#saveBtnText').show();
        $('#saveBtnLoader').hide();
        Swal.fire({
          title: 'Request failed',
          text: 'Please check your connection and try again.',
          icon: 'error',
          customClass: { confirmButton: 'btn btn-primary' },
          buttonsStyling: false
        });
      });
  }


  function loadPickupAddresses(provider) {

    if (!provider) return;

    if (provider.toLowerCase() === 'velocity') {
      $('#velocityScheduleSection').slideDown();
      let now = new Date();
      let today = now.toISOString().split('T')[0];

      // Set minimum selectable date
      $('#scheduleDate').attr('min', today);

      $('#scheduleDate').prop('required', true);
      $('#fromTime').prop('required', true);
      $('#toTime').prop('required', true);

      $('#scheduleDate').val(today);
      $('#fromTime').val('09:00');
      $('#toTime').val('18:00');

    } else {

      $('#velocityScheduleSection').slideUp();

      $('#scheduleDate').prop('required', false).val('').removeAttr('min');
      $('#fromTime').prop('required', false).val('');
      $('#toTime').prop('required', false).val('');
    }


    $('#pickupAddressSection').show();
    $('#pickupAddressSelect').html('<option value="">Loading...</option>');

    $.ajax({
      url: '<?php echo base_url("vendor/orders/get_provider_pickup_addresses"); ?>',
      type: 'POST',
      dataType: 'json',
      data: {
        provider: provider
      }
    })
      .done(function (res) {
        if (res.csrf && res.csrf.hash) {
          csrfHash = res.csrf.hash;
        }

        if (res.success && res.data && res.data.length > 0) {

          var options = '<option value="">Select Pickup Address</option>';

          res.data.forEach(function (addr) {
            options += '<option value="' + addr.value + '">' +
              addr.name +
              '</option>';
          });

          $('#pickupAddressSelect').html(options);
          validateThirdPartyForm();

        } else {

          $('#pickupAddressSelect').html(
            '<option value="">No pickup address found</option>'
          );
          validateThirdPartyForm();
        }

      })
      .fail(function () {

        $('#pickupAddressSelect').html(
          '<option value="">Error loading pickup addresses</option>'
        );
        validateThirdPartyForm();
      });
  }


  function validateThirdPartyForm() {
    var provider = $('#thirdPartyProvider').val();
    var pickup = $('#pickupAddressSelect').val();
    var length = parseFloat($('#pkgLength').val()) || 0;
    var breadth = parseFloat($('#pkgBreadth').val()) || 0;
    var height = parseFloat($('#pkgHeight').val()) || 0;
    var weight = parseFloat($('#pkgWeight').val()) || 0;

    if (provider && pickup && weight > 0 && length > 0 && breadth > 0 && height > 0) {
      $('#saveThirdPartyBtn').prop('disabled', false);
    } else {
      $('#saveThirdPartyBtn').prop('disabled', true);
    }
  }
  $(document).on('change keyup',
    '#thirdPartyProvider, #pickupAddressSelect, #pkgLength, #pkgBreadth, #pkgHeight, #pkgWeight',
    function () {
      validateThirdPartyForm();
    }
  );
  $('#pickupAddressSelect').on('change', function () {
    validateThirdPartyForm();
  });

  $(document).on('click', '.btn-mark-success-detail', function(e) {
    e.preventDefault();
    var orderId = $(this).data('id');
    
    alertify.confirm('Confirm Action', 'Are you sure you want to mark the payment for order ' + orderId + ' as Success? This will enable processing and shipping actions for this order.', function() {
      $.ajax({
        url: '<?php echo base_url("orders/mark_as_success"); ?>',
        type: 'POST',
        data: {
          order_unique_id: orderId,
          <?php echo $this->security->get_csrf_token_name(); ?>: '<?php echo $this->security->get_csrf_hash(); ?>'
        },
        dataType: 'json',
        success: function(response) {
          if (response.status == 200) {
            alertify.success(response.message);
            setTimeout(function() {
              location.reload();
            }, 1000);
          } else {
            alertify.error(response.message);
          }
        },
        error: function() {
          alertify.error('An error occurred. Please try again.');
        }
      });
    }, function() {
      // Cancelled
    });
  });

</script>