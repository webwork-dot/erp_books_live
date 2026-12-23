<style type="text/css">
   .tab-navigation {
    padding: 8px 15px;
    background: white;
    border-top-left-radius: 8px;
    color: black;
    margin-right: 2px;
    border-top-right-radius: 8px;
    box-shadow: 0px 0px 4px rgba(0, 0, 0, 0.1);
   }

   .tab-navigation.active {
      background: #4caf50;
      border-top-left-radius: 8px;
      border-top-right-radius: 8px;
      border-bottom-right-radius: 0px;
      border-bottom-left-radius: 0px;
      box-shadow: 0px 0px 0px rgba(0, 0, 0, 0.0);
      color: white;
   }   
   .swal2-title{ font-size: 1.5rem!important; }
   
   /* Pagination Styles */
   .pagination_item_block {
      margin-top: 20px;
      margin-bottom: 20px;
   }
   
   .pagination_item_block .pagination {
      margin-bottom: 0;
      display: flex;
      flex-wrap: wrap;
      gap: 5px;
   }
   
   .pagination_item_block .pagination .page-item {
      margin: 0;
   }
   
   .pagination_item_block .pagination .page-link {
      padding: 8px 12px;
      margin: 0;
      border: 1px solid #dee2e6;
      color: #495057;
      background-color: #fff;
      border-radius: 4px;
      text-decoration: none;
      display: inline-block;
      min-width: 38px;
      text-align: center;
   }
   
   .pagination_item_block .pagination .page-link:hover {
      background-color: #e9ecef;
      border-color: #adb5bd;
      color: #495057;
   }
   
   .pagination_item_block .pagination .page-item.active .page-link {
      background-color: #007bff;
      border-color: #007bff;
      color: #fff;
      z-index: 1;
   }
   
   .pagination_item_block .pagination .page-item.disabled .page-link {
      color: #6c757d;
      pointer-events: none;
      background-color: #fff;
      border-color: #dee2e6;
      opacity: 0.6;
   }
   
   /* Order count badges on tabs */
   .tab-navigation .badge {
      font-size: 0.75rem;
      padding: 0.25em 0.5em;
      border-radius: 10px;
      font-weight: 600;
   }
   
   .tab-navigation.active .badge {
      background-color: rgba(255, 255, 255, 0.3) !important;
      color: white !important;
   }
   
   /* Status labels - base */
   .label {
      display: inline-block;
      padding: 0.35em 0.65em;
      font-size: 12px;
      font-weight: 600;
      line-height: 1;
      text-align: center;
      white-space: nowrap;
      vertical-align: baseline;
      border-radius: 4px;
      border: 1px solid transparent;
   }
   
   /* Order status labels - outline style */
   .label-default {
    background-color: #6c757d !important;
    color: white;
    
   }
   
   .label-warning {
    background-color: rgb(255 133 0) !important;
    color: white;
   }

   .label-primary {
    background-color: #007bff !important;
    color: white;
   }
   .label-info {
    background-color: #17a2b8 !important;
    color: white;
   }
   
   .label-success {
    background-color: #28a745 !important;
    color: white;
   }


   .badge-payment-school {
     
      background-color: #007bff !important;
      color: #fff !important;
      padding: 0.35em 0.65em;
      border-radius: 4px;
   }

   .badge-deliver-school, .badge-payment-school {
    background-color: #ef1e36;
    color: #fff !important;
    padding: 0.35em 0.65em;
    border-radius: 4px;
   }
   /* Collect at Store */
   .badge-deliver-store {
      background-color: #1565c0 !important;
      border: 1px solid #0d47a1;
      color: #fff !important;
      padding: 0.35em 0.65em;
      border-radius: 4px;
   }
   /* At Stall */
   .badge-deliver-stall {
      background-color: #7c3aed !important;
      border: 1px solid #6d28d9;
      color: #fff !important;
      padding: 0.35em 0.65em;
      border-radius: 4px;
   }
   /* Deliver at Address - outline style */
   .badge-address {
      background-color: rgb(239 30 54 / 9%) !important;
      border: 1px solid #ef1e36;
      color: #ef1e36 !important;
      padding: 0.35em 0.65em;
      border-radius: 4px;
   }
   /* Cash On Delivery - outline style */
   .badge-payment-cod {
      background-color: rgb(0 123 255 / 9%) !important;
      border: 1px solid #007bff;
      color: #007bff !important;
      font-size: 12px !important;
      border-radius: 4px;
      padding: 0.35em 0.65em;
   }
   /* Other payment methods - outline style */
   .badge-payment-other {
      background-color: rgba(108, 117, 125, 0.15) !important;
      border: 1px solid #6c757d;
      color: #6c757d !important;
      padding: 0.35em 0.65em;
      border-radius: 4px;
   }
   .erp-action-dropdown {
      position: relative;
      display: inline-block;
   }
   .erp-action-trigger {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 28px;
      height: 28px;
      border-radius: 6px;
      border: 1px solid transparent;
      background: transparent;
      color: #475569;
      cursor: pointer;
      transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
   }
   .erp-action-dropdown:hover .erp-action-trigger,
   .erp-action-trigger:focus {
      background: #f1f5f9;
      border-color: #cbd5e1;
      color: #0f172a;
   }
   .erp-action-menu {
      display: none;
      position: fixed;
      min-width: 155px;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
      padding: 4px;
      z-index: 9999;
      text-align: left;
   }
   .erp-action-dropdown:hover .erp-action-menu,
   .erp-action-dropdown:focus-within .erp-action-menu {
      display: block;
   }
   .erp-action-menu .erp-action-item {
      display: flex;
      align-items: center;
      gap: 8px;
      width: 100%;
      padding: 6px 10px;
      border: none;
      background: transparent;
      color: #334155;
      font-size: 13px;
      font-weight: 500;
      border-radius: 6px;
      text-decoration: none;
      cursor: pointer;
      white-space: nowrap;
   }
   .erp-action-menu .erp-action-item:hover {
      background: #f1f5f9;
      color: #0f172a;
   }
   .erp-action-menu .erp-action-item i {
      width: 14px;
      text-align: center;
      color: #64748b;
   }
   .erp-action-menu .erp-action-item:hover i {
      color: #2563eb;
   }
</style>

<?php
   $orders_base = !empty($orders_base_path) ? rtrim($orders_base_path, '/') : 'orders';
   $type_scope_label = !empty($order_type_scope_label) ? $order_type_scope_label : 'Orders';
   if (!function_exists('erp_orders_view_href')) {
      function erp_orders_view_href($orders_base, $item) {
         $id = isset($item['order_unique_id']) ? $item['order_unique_id'] : '';
         $base = rtrim((string) $orders_base, '/');
         $dt_qs = (isset($_GET['delivery_type']) && trim((string) $_GET['delivery_type']) !== '')
            ? ('?delivery_type=' . urlencode(trim((string) $_GET['delivery_type'])))
            : '';
         if ($base !== '' && $base !== 'orders') {
            return base_url($base . '/view/' . $id) . $dt_qs;
         }
         $t = strtolower(trim((string) (isset($item['type_order']) ? $item['type_order'] : (isset($item['order_type']) ? $item['order_type'] : ''))));
         if ($t === 'shoes') $t = 'shoe';
         if ($t === 'package') $t = 'bookset';
         if (in_array($t, array('textbook', 'notebook', 'stationery'), true)) $t = 'individual';
         if (in_array($t, array('bookset', 'uniform', 'individual', 'shoe'), true)) {
            return base_url('orders/' . $t . '/view/' . $id) . $dt_qs;
         }
         return base_url('orders/view/' . $id) . $dt_qs;
      }
   }
   $orders_page_title = 'All Orders';
   if ($order_status == 'pending') $orders_page_title = 'New Order';
   elseif ($order_status == 'processing') $orders_page_title = 'Processing';
   elseif ($order_status == 'ready_for_shipment') $orders_page_title = 'Ready for Shipment';
   elseif ($order_status == 'out_for_delivery') $orders_page_title = 'Out for Delivery';
   elseif ($order_status == 'delivered') $orders_page_title = 'Delivered';
   elseif ($order_status == 'undelivered') $orders_page_title = 'Not Delivered Yet';
   elseif ($order_status == 'return') $orders_page_title = 'Return';
   elseif ($order_status == 'cancelled') $orders_page_title = 'Cancelled';
   elseif ($order_status == 'failed_payment') $orders_page_title = 'Failed Payment';
   elseif ($order_status == 'payment_pending') $orders_page_title = 'Payment Pending';
   elseif ($order_status == 'paid_pending_delivery') $orders_page_title = 'Paid & Pending Delivery';
   elseif ($order_status == 'cancelled_refunded') $orders_page_title = 'Cancelled & Refunded';
   elseif (!empty($order_status) && $order_status != 'all') $orders_page_title = ucfirst(str_replace('_', ' ', $order_status));

   $active_dt_val = isset($filter_data['delivery_type']) ? strtolower(trim((string)$filter_data['delivery_type'])) : '';
   $is_deliver_later_view = !empty($is_deliver_later_view) || ($active_dt_val === 'deliver_later');
   $is_pickup_flow = !empty($is_pickup_flow) || in_array($active_dt_val, array('store', 'stall', 'school'), true);
   $hide_pickup_pay_pending_cols = $is_pickup_flow || $is_deliver_later_view;
   $show_pickup_invoice_col = ($is_pickup_flow && in_array($order_status, array('all', '', 'paid_pending_delivery', 'delivered'), true))
      || $is_deliver_later_view;
   $is_stall_view = (strtolower(trim((string)($filter_data['delivery_type'] ?? ''))) === 'stall');
   $pickup_dt_qs = $active_dt_val !== '' ? ('?delivery_type=' . urlencode($active_dt_val)) : '';
   $pc = isset($pickup_counts) && is_array($pickup_counts) ? $pickup_counts : array();
   $deliver_later_products = isset($deliver_later_products) && is_array($deliver_later_products) ? $deliver_later_products : array();
   $dl_tab = isset($dl_tab) ? strtolower(trim((string) $dl_tab)) : 'products';
   if (!in_array($dl_tab, array('orders', 'products', 'reports'), true)) {
      $dl_tab = 'products';
   }
   $dl_pending_count = 0;
   $dl_delivered_count = 0;
   foreach ($deliver_later_products as $_dlp) {
      if (!empty($_dlp['is_delivered'])) {
         $dl_delivered_count++;
      } else {
         $dl_pending_count++;
      }
   }

   if ($is_deliver_later_view) {
      $orders_page_title = 'Deliver Later';
   }
   if (!empty($order_type_scope)) {
      $orders_page_title = $type_scope_label . ' · ' . $orders_page_title;
   }

   $oc = isset($order_counts) && is_array($order_counts) ? $order_counts : array();
   $kpi_pending = isset($oc['pending']) ? (int)$oc['pending'] : 0;
   $kpi_processing = isset($oc['processing']) ? (int)$oc['processing'] : 0;
   $kpi_ready = isset($oc['ready_for_shipment']) ? (int)$oc['ready_for_shipment'] : 0;
   $kpi_out = isset($oc['out_for_delivery']) ? (int)$oc['out_for_delivery'] : 0;
   $kpi_cancelled = isset($oc['cancelled']) ? (int)$oc['cancelled'] : 0;
   $kpi_failed = isset($oc['failed_payment']) ? (int)$oc['failed_payment'] : 0;
   $kpi_total = $kpi_pending + $kpi_processing + $kpi_ready + $kpi_out + (isset($oc['delivered']) ? (int)$oc['delivered'] : 0) + (isset($oc['return']) ? (int)$oc['return'] : 0) + $kpi_cancelled + $kpi_failed;

   $orders_reset_url = base_url($orders_base . '/' . (($order_status && $order_status != 'all') ? $order_status : ''));
   $orders_reset_url = rtrim($orders_reset_url, '/');
   if (!empty($filter_data['delivery_type'])) {
      $orders_reset_url .= '?delivery_type=' . urlencode(trim((string) $filter_data['delivery_type']));
   }
?>
<div class="erp-orders-shell mobile_view home">

   <link rel="stylesheet" href="<?php echo base_url() ?>assets/alertify/alertify.min.css" />
   <link rel="stylesheet" href="<?php echo base_url() ?>assets/alertify/default.min.css" />
   <script src="<?php echo base_url() ?>assets/alertify/alertify.min.js"></script>
   <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/bootstrap-select.css">
   <script src="<?php echo base_url(); ?>assets/dist/js/bootstrap-select.js"></script>

   <?php
   $topbar_actions_html = '';
   if ($is_stall_view && !empty($stall_warehouses) && is_array($stall_warehouses)) {
      $sel_sid = isset($selected_stall_id) ? (int)$selected_stall_id : 0;
      $topbar_actions_html = '<div class="d-flex align-items-center gap-2" style="flex-shrink:0;">'
         . '<label for="topbarStallSelect" class="small fw-semibold text-muted mb-0 text-nowrap"><i class="fa fa-store me-1"></i>Stall:</label>'
         . '<div style="width:260px;min-width:260px;max-width:260px;">'
         . '<select id="topbarStallSelect" class="form-select form-select-sm" style="width:100%;">';
      if (count($stall_warehouses) > 1 || $sel_sid === 0) {
         $topbar_actions_html .= '<option value="0"' . ($sel_sid === 0 ? ' selected' : '') . '>All Stalls</option>';
      }
      foreach ($stall_warehouses as $_sw) {
         $_sw_id = (int)$_sw['id'];
         $_sw_nm = htmlspecialchars((string)$_sw['warehouse_name']);
         $topbar_actions_html .= '<option value="' . $_sw_id . '"' . ($sel_sid === $_sw_id ? ' selected' : '') . '>' . $_sw_nm . '</option>';
      }
      $topbar_actions_html .= '</select></div></div>'
         . '<script>(function(){var initStallSelect=function(){var s=document.getElementById("topbarStallSelect");if(!s)return;var onChg=function(val){var u=new URL(window.location.href);if(val&&val!=="0"){u.searchParams.set("stall_id",val);}else{u.searchParams.delete("stall_id");}u.searchParams.set("delivery_type","stall");window.location.href=u.toString();};if(window.jQuery&&jQuery.fn&&jQuery.fn.select2){if(jQuery(s).hasClass("select2-hidden-accessible")){jQuery(s).select2("destroy");}jQuery(s).select2({width:"100%",dropdownAutoWidth:false,minimumResultsForSearch:4,placeholder:"Select Stall"}).on("change",function(){onChg(this.value);});}else{s.addEventListener("change",function(){onChg(this.value);});}};if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",initStallSelect);}else{initStallSelect();}})();</script>';
   }
   $this->load->view('vendor/layouts/partials/page_topbar', array(
      'title' => $orders_page_title,
      'subtitle' => 'Home · ' . $type_scope_label . ' · ' . preg_replace('/^.*·\s*/', '', $orders_page_title),
      'back_url' => base_url('dashboard'),
      'actions_html' => $topbar_actions_html
   ));
   ?>

   <?php if ($is_deliver_later_view): ?>
   <?php
      $dl_base_qs = array('delivery_type' => 'deliver_later');
      if (!empty($filter_data['keywords'])) $dl_base_qs['keywords'] = $filter_data['keywords'];
      if (!empty($filter_data['school'])) $dl_base_qs['school'] = $filter_data['school'];
      if (!empty($filter_data['grade'])) $dl_base_qs['grade'] = $filter_data['grade'];
      if (!empty($filter_data['payment_method'])) $dl_base_qs['payment_method'] = $filter_data['payment_method'];
      if (!empty($filter_data['per_page'])) $dl_base_qs['per_page'] = $filter_data['per_page'];
      $dl_orders_url = base_url($orders_base . '/all') . '?' . http_build_query(array_merge($dl_base_qs, array('dl_tab' => 'orders')));
      $dl_products_url = base_url($orders_base . '/all') . '?' . http_build_query(array_merge($dl_base_qs, array('dl_tab' => 'products')));
      $dl_reports_url = base_url($orders_base . '/all') . '?' . http_build_query(array_merge($dl_base_qs, array('dl_tab' => 'reports')));
   ?>
   <div class="erp-tabs mb-3" role="tablist">
      <a class="erp-tab <?php echo $dl_tab === 'products' ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($dl_products_url); ?>">
         Products <span class="badge"><?php echo (int) $dl_pending_count; ?></span>
      </a>
      <a class="erp-tab <?php echo $dl_tab === 'orders' ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($dl_orders_url); ?>">
         Orders <span class="badge"><?php echo (int) (isset($total_count) ? $total_count : 0); ?></span>
      </a>
      <a class="erp-tab <?php echo $dl_tab === 'reports' ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($dl_reports_url); ?>">
         <i class="isax isax-chart-2 me-1"></i>Reports
      </a>
   </div>
   <?php endif; ?>

   <?php if (!$is_deliver_later_view): ?>
   <?php
   if ($is_pickup_flow) {
      $kpi_cards = array(
         array(
            'label' => 'Total Orders',
            'value' => isset($pc['total']) ? (int)$pc['total'] : 0,
            'theme' => 'is-blue',
            'icon' => 'isax-chart-2',
            'url' => base_url($orders_base) . $pickup_dt_qs,
            'active' => ($order_status == 'all' || $order_status == '' || empty($order_status)),
         ),
         array(
            'label' => 'Payment Pending',
            'value' => isset($pc['payment_pending']) ? (int)$pc['payment_pending'] : 0,
            'theme' => 'is-amber',
            'icon' => 'isax-clock',
            'url' => base_url($orders_base . '/payment_pending') . $pickup_dt_qs,
            'active' => ($order_status == 'payment_pending'),
         ),
         array(
            'label' => 'Paid & Pending Delivery',
            'value' => isset($pc['paid_pending_delivery']) ? (int)$pc['paid_pending_delivery'] : 0,
            'theme' => 'is-purple',
            'icon' => 'isax-box-tick',
            'url' => base_url($orders_base . '/paid_pending_delivery') . $pickup_dt_qs,
            'active' => ($order_status == 'paid_pending_delivery'),
         ),
         array(
            'label' => 'Delivered',
            'value' => isset($pc['delivered']) ? (int)$pc['delivered'] : 0,
            'theme' => 'is-green',
            'icon' => 'isax-tick-circle',
            'url' => base_url($orders_base . '/delivered') . $pickup_dt_qs,
            'active' => ($order_status == 'delivered'),
         ),
         array(
            'label' => 'Cancelled & Refunded',
            'value' => isset($pc['cancelled_refunded']) ? (int)$pc['cancelled_refunded'] : 0,
            'theme' => 'is-red',
            'icon' => 'isax-close-circle',
            'url' => base_url($orders_base . '/cancelled_refunded') . $pickup_dt_qs,
            'active' => ($order_status == 'cancelled_refunded' || $order_status == 'cancelled'),
         ),
      );
   } else {
      $kpi_cards = array(
         array(
            'label' => 'Successful Orders',
            'value' => $kpi_total,
            'theme' => 'is-blue',
            'icon' => 'isax-chart-2',
            'url' => base_url($orders_base) . $pickup_dt_qs,
            'active' => ($order_status == 'all' || $order_status == '' || empty($order_status)),
         ),
         array(
            'label' => 'New Order',
            'value' => $kpi_pending,
            'theme' => 'is-purple',
            'icon' => 'isax-add-circle',
            'url' => base_url($orders_base . '/pending') . $pickup_dt_qs,
            'active' => ($order_status == 'pending'),
         ),
         array(
            'label' => 'Processing',
            'value' => $kpi_processing,
            'theme' => 'is-amber',
            'icon' => 'isax-refresh',
            'url' => base_url($orders_base . '/processing') . $pickup_dt_qs,
            'active' => ($order_status == 'processing'),
         ),
         array(
            'label' => 'Ready to Ship',
            'value' => $kpi_ready,
            'theme' => 'is-green',
            'icon' => 'isax-box-tick',
            'url' => base_url($orders_base . '/ready_for_shipment') . $pickup_dt_qs,
            'active' => ($order_status == 'ready_for_shipment'),
         ),
         array(
            'label' => 'Out for Delivery',
            'value' => $kpi_out,
            'theme' => 'is-teal',
            'icon' => 'isax-truck-fast',
            'url' => base_url($orders_base . '/out_for_delivery') . $pickup_dt_qs,
            'active' => ($order_status == 'out_for_delivery'),
         ),
         array(
            'label' => 'Cancelled / Failed',
            'value' => $kpi_cancelled + $kpi_failed,
            'theme' => 'is-red',
            'icon' => 'isax-close-circle',
            'url' => base_url($orders_base . '/cancelled-orders') . $pickup_dt_qs,
            'active' => ($order_status == 'cancelled' || $order_status == 'failed_payment'),
         ),
      );
   }
   ?>
   <div class="erp-kpi-row">
      <?php foreach ($kpi_cards as $card): ?>
         <a href="<?php echo $card['url']; ?>" class="erp-kpi-card <?php echo $card['theme']; ?><?php echo !empty($card['active']) ? ' is-active' : ''; ?>">
            <div class="erp-kpi-copy">
               <div class="erp-kpi-label"><?php echo htmlspecialchars($card['label']); ?></div>
               <div class="erp-kpi-value"><?php echo number_format((int) $card['value']); ?></div>
            </div>
            <span class="erp-kpi-icon" aria-hidden="true"><i class="isax <?php echo $card['icon']; ?>"></i></span>
         </a>
      <?php endforeach; ?>
   </div>

   <?php
   $this->load->view('vendor/orders/_order_tabs', array(
      'order_status' => isset($order_status) ? $order_status : 'all',
      'orders_base_path' => $orders_base,
      'pickup_counts' => $pc,
      'order_counts' => array(
         'pending' => $kpi_pending,
         'processing' => $kpi_processing,
         'ready_for_shipment' => $kpi_ready,
         'out_for_delivery' => $kpi_out,
         'cancelled' => $kpi_cancelled,
         'failed_payment' => $kpi_failed,
         'delivered' => isset($oc['delivered']) ? (int)$oc['delivered'] : 0,
         'return' => isset($oc['return']) ? (int)$oc['return'] : 0,
      )
   ));
   ?>
   <?php endif; ?>

   <form method="get" action="<?php echo base_url(($order_status && $order_status != 'all') ? ($orders_base . '/' . $order_status) : $orders_base); ?>" class="erp-filter-bar erp-filter-live is-flat" autocomplete="off">
      <input type="hidden" name="per_page" value="<?php echo isset($filter_data['per_page']) ? (int)$filter_data['per_page'] : 10; ?>">
      <div class="erp-filter-row">
         <div class="erp-filter-field is-search">
            <label class="erp-filter-label">Search</label>
            <div class="erp-filter-search">
               <i class="isax isax-search-normal-1"></i>
               <input type="text" name="keywords" class="form-control" value="<?php echo isset($filter_data['keywords']) ? htmlspecialchars($filter_data['keywords']) : ''; ?>" placeholder="Order ID, name, phone, invoice..." autocomplete="off">
            </div>
         </div>
         <div class="erp-filter-field">
            <label class="erp-filter-label">School</label>
            <select name="school" class="form-select">
               <option value="">All Schools</option>
               <?php if (!empty($schools)): foreach ($schools as $school): ?>
                  <option value="<?php echo $school['id']; ?>" <?php echo (isset($filter_data['school']) && $filter_data['school'] == $school['id']) ? 'selected' : ''; ?>>
                     <?php echo htmlspecialchars($school['name']); ?>
                  </option>
               <?php endforeach; endif; ?>
            </select>
         </div>
         <div class="erp-filter-field is-grade">
            <label class="erp-filter-label">Grade</label>
            <select name="grade" class="form-select">
               <option value="">All Grades</option>
               <?php if (!empty($grades)): foreach ($grades as $grade): ?>
                  <option value="<?php echo $grade['id']; ?>" <?php echo (isset($filter_data['grade']) && $filter_data['grade'] == $grade['id']) ? 'selected' : ''; ?>>
                     <?php echo htmlspecialchars($grade['name']); ?>
                  </option>
               <?php endforeach; endif; ?>
            </select>
         </div>
         <?php if (!$is_pickup_flow && !$is_deliver_later_view): ?>
         <div class="erp-filter-field is-pin">
            <label class="erp-filter-label">Pincode</label>
            <div class="erp-filter-search">
               <i class="isax isax-location"></i>
               <input type="text" name="pincode" class="form-control" inputmode="numeric" maxlength="10" value="<?php echo isset($filter_data['pincode']) ? htmlspecialchars($filter_data['pincode']) : ''; ?>" placeholder="Pincode" autocomplete="off">
            </div>
         </div>
         <?php endif; ?>
         <div class="erp-filter-field is-pay">
            <label class="erp-filter-label">Payment</label>
            <select name="payment_method" class="form-select">
               <option value="">All Methods</option>
               <option value="cod" <?php echo (isset($filter_data['payment_method']) && $filter_data['payment_method'] == 'cod') ? 'selected' : ''; ?>>Cash On Delivery</option>
               <option value="non_cod" <?php echo (isset($filter_data['payment_method']) && $filter_data['payment_method'] == 'non_cod') ? 'selected' : ''; ?>>Online / Non-COD</option>
               <option value="payment_at_school" <?php echo (isset($filter_data['payment_method']) && $filter_data['payment_method'] == 'payment_at_school') ? 'selected' : ''; ?>>Pay Later</option>
            </select>
         </div>
         <?php if (!empty($filter_data['delivery_type'])): ?>
            <input type="hidden" name="delivery_type" value="<?php echo htmlspecialchars($filter_data['delivery_type']); ?>">
         <?php endif; ?>
         <?php if ($is_deliver_later_view): ?>
            <input type="hidden" name="dl_tab" value="<?php echo htmlspecialchars($dl_tab); ?>">
            <?php if ($dl_tab === 'reports' && !empty($dl_rpt)): ?>
               <input type="hidden" name="rpt" value="<?php echo htmlspecialchars($dl_rpt); ?>">
            <?php endif; ?>
         <?php endif; ?>
         <?php if (!empty($selected_stall_id)): ?>
            <input type="hidden" name="stall_id" value="<?php echo (int)$selected_stall_id; ?>">
         <?php endif; ?>
         <div class="erp-filter-actions">
            <a href="<?php echo htmlspecialchars($orders_reset_url); ?>" class="erp-filter-reset" title="Reset filters">
               <i class="isax isax-refresh"></i> Reset
            </a>
         </div>
      </div>
   </form>

   <?php if ($is_deliver_later_view && $dl_tab === 'reports'): ?>
   <?php $this->load->view('vendor/orders/_pending_books_report', array(
      'report' => isset($pending_books_report) ? $pending_books_report : array(),
      'dl_rpt' => isset($dl_rpt) ? $dl_rpt : 'schools',
      'dl_report_base_qs' => array_merge($dl_base_qs, array('dl_tab' => 'reports')),
      'dl_report_base_url' => base_url($orders_base . '/all'),
      'order_type_scope' => isset($order_type_scope) ? $order_type_scope : '',
   )); ?>
   <?php elseif ($is_deliver_later_view && $dl_tab === 'products'): ?>
   <div class="row">
      <div class="col-12">
         <div class="erp-table-card card mrg_bottom">
            <div class="erp-table-card-head">
               <div class="erp-table-card-title">
                  <div class="erp-table-meta">
                     Deliver Later products
                     <span class="badge badge-warning ms-1"><?php echo (int) $dl_pending_count; ?> pending</span>
                     <?php if ($dl_delivered_count > 0): ?>
                        <span class="badge badge-success ms-1"><?php echo (int) $dl_delivered_count; ?> delivered</span>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
            <div class="col-md-12 table-responsive">
               <table class="table table-bordered table-hover align-middle erp-table" id="dlProductsTable">
                  <thead>
                     <tr>
                        <th>Order</th>
                        <th>Student</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Package</th>
                        <th class="text-center">Qty</th>
                        <th>Note</th>
                        <th>School</th>
                        <th>Status</th>
                        <th>Delivered By</th>
                        <th>Delivered At</th>
                        <th class="text-center">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php if (empty($deliver_later_products)): ?>
                        <?php
                        $this->load->view('vendor/layouts/partials/empty_state', array(
                           'colspan' => 12,
                           'icon' => 'box-1',
                           'message' => 'No deliver-later products found.',
                           'submessage' => 'Create a POS order with Deliver Later items to see them here.'
                        ));
                        ?>
                     <?php else: ?>
                        <?php
                        $view_base = !empty($order_type_scope)
                           ? ('orders/' . $order_type_scope . '/view/')
                           : 'orders/view/';
                        foreach ($deliver_later_products as $dlp):
                           $ouid = isset($dlp['order_unique_id']) ? (string) $dlp['order_unique_id'] : '';
                           $view_url = $ouid !== '' ? base_url($view_base . rawurlencode($ouid) . '?delivery_type=deliver_later') : '#';
                           $is_dl_done = !empty($dlp['is_delivered']);
                        ?>
                        <tr class="dl-product-row <?php echo $is_dl_done ? 'table-success' : ''; ?>"
                            data-order-id="<?php echo (int) $dlp['order_id']; ?>"
                            data-item-key="<?php echo htmlspecialchars((string) $dlp['item_key']); ?>"
                            data-product-name="<?php echo htmlspecialchars(isset($dlp['product_name']) ? $dlp['product_name'] : ''); ?>"
                            data-need="<?php echo (int) (isset($dlp['quantity']) ? $dlp['quantity'] : 1); ?>"
                            data-stock-key="<?php echo htmlspecialchars(isset($dlp['stock_key']) ? (string) $dlp['stock_key'] : ''); ?>">
                           <td>
                              <a href="<?php echo htmlspecialchars($view_url); ?>" class="fw-semibold text-decoration-none">
                                 <?php echo htmlspecialchars($ouid !== '' ? $ouid : ('#' . (int) $dlp['order_id'])); ?>
                              </a>
                              <div class="small text-muted"><?php echo !empty($dlp['order_date']) ? htmlspecialchars(date('d M Y', strtotime($dlp['order_date']))) : ''; ?></div>
                           </td>
                           <td>
                              <?php if (!empty($dlp['student_name'])): ?>
                                 <div class="fw-semibold"><?php echo htmlspecialchars($dlp['student_name']); ?></div>
                              <?php else: ?>
                                 <span class="text-muted">—</span>
                              <?php endif; ?>
                              <?php
                              $dl_st_meta = array();
                              if (!empty($dlp['grade'])) $dl_st_meta[] = $dlp['grade'];
                              if (!empty($dlp['roll_number'])) $dl_st_meta[] = 'Roll ' . $dlp['roll_number'];
                              ?>
                              <?php if (!empty($dl_st_meta)): ?>
                                 <div class="small text-muted"><?php echo htmlspecialchars(implode(' · ', $dl_st_meta)); ?></div>
                              <?php endif; ?>
                           </td>
                           <td>
                              <div><?php echo htmlspecialchars(isset($dlp['user_name']) ? $dlp['user_name'] : ''); ?></div>
                              <div class="small text-muted"><?php echo htmlspecialchars(isset($dlp['user_phone']) ? $dlp['user_phone'] : ''); ?></div>
                           </td>
                           <td>
                              <div class="fw-semibold dl-product-name"><?php echo htmlspecialchars(isset($dlp['product_name']) ? $dlp['product_name'] : ''); ?></div>
                              <?php if (!empty($dlp['bookset_name'])): ?>
                                 <div class="small text-muted"><?php echo htmlspecialchars($dlp['bookset_name']); ?></div>
                              <?php endif; ?>
                           </td>
                           <td class="small text-muted"><?php echo htmlspecialchars(isset($dlp['package_name']) ? $dlp['package_name'] : '—'); ?></td>
                           <td class="text-center"><?php echo (int) (isset($dlp['quantity']) ? $dlp['quantity'] : 1); ?></td>
                           <td><?php echo !empty($dlp['note']) ? htmlspecialchars($dlp['note']) : '<span class="text-muted">—</span>'; ?></td>
                           <td><?php echo !empty($dlp['school_name']) ? htmlspecialchars($dlp['school_name']) : '<span class="text-muted">—</span>'; ?></td>
                           <td class="dl-status">
                              <?php if ($is_dl_done): ?>
                                 <span class="badge bg-success">Delivered</span>
                              <?php else: ?>
                                 <span class="badge bg-warning text-dark">Pending</span>
                              <?php endif; ?>
                           </td>
                           <td class="dl-by text-nowrap"><?php echo $is_dl_done && !empty($dlp['delivered_by']) ? htmlspecialchars($dlp['delivered_by']) : '—'; ?></td>
                           <td class="dl-at text-nowrap">
                              <?php
                              if ($is_dl_done && !empty($dlp['delivered_at'])) {
                                 echo htmlspecialchars(date('d M Y H:i', strtotime($dlp['delivered_at'])));
                              } else {
                                 echo '—';
                              }
                              ?>
                           </td>
                           <td class="text-center text-nowrap dl-action">
                              <?php if (!$is_dl_done): ?>
                                 <button type="button" class="btn btn-sm btn-primary btn-dl-mark-delivered">Mark Delivered</button>
                              <?php else: ?>
                                 <button type="button" class="btn btn-sm btn-outline-secondary btn-dl-unmark-delivered">Undo</button>
                              <?php endif; ?>
                           </td>
                        </tr>
                        <?php endforeach; ?>
                     <?php endif; ?>
                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </div>
   <?php $this->load->view('vendor/orders/_deliver_later_confirm', array(
      'ov_stock_warehouses' => !empty($ov_stock_warehouses) ? $ov_stock_warehouses : array(),
      'ov_selected_stock_wh_id' => !empty($ov_selected_stock_wh_id) ? $ov_selected_stock_wh_id : 0,
      'ov_stock_by_wh_key' => !empty($ov_stock_by_wh_key) ? $ov_stock_by_wh_key : array(),
   )); ?>
   <?php else: ?>

   <div class="row">
	   <?php if (!$is_pickup_flow && ($order_status == 'processing' || $order_status == 'ready_for_shipment' || $order_status == 'out_for_delivery')):  
         $count_3rd_party = 0;
         $count_self_delivery = 0;
         if (!empty($order_list)) {
            foreach ($order_list as $item_cnt) {
               $c_type = isset($item_cnt['courier']) ? strtolower($item_cnt['courier']) : '';
               if (!empty($c_type) && $c_type !== 'manual') {
                  $count_3rd_party++;
               } else {
                  $count_self_delivery++;
               }
            }
         }
      ?>
		  <div class="erp-tabs erp-tabs-sub" id="courierFilterTabs" role="tablist">
			 <button type="button" class="erp-tab active" id="tab-third-party" role="tab" data-courier-filter="third_party">
				3rd Party <span class="badge" id="count_third_party"><?php echo (int)$count_3rd_party; ?></span>
			 </button>
			 <button type="button" class="erp-tab" id="tab-self-delivery" role="tab" data-courier-filter="manual">
				Self Delivery <span class="badge" id="count_self_delivery"><?php echo (int)$count_self_delivery; ?></span>
			 </button>
		  </div>
	   <?php endif; ?>
      <div class="col-12">
         <!-- <div class="card f-filter">
            <div class="card-body py-1 my-0"> -->
               <div class="erp-table-card card mrg_bottom">

                  <?php if ($is_pickup_flow): ?>
                     <?php if ($order_status == 'paid_pending_delivery'): ?>
                        <?php echo form_open(base_url('orders/move_to_delivered'), ['id' => 'form_', 'class' => 'add-ajax-redirect-form', 'enctype' => 'multipart/form-data']); ?>
                     <?php endif; ?>
                  <?php elseif ($order_status == 'all' || $order_status == ''): ?>
                     <!-- No form for "All Orders" view -->
                  <?php elseif ($order_status == 'pending'): ?>
                     <?php echo form_open(base_url('orders/move_to_processing'), ['id' => 'form_', 'class' => 'add-ajax-redirect-form', 'enctype' => 'multipart/form-data']); ?>
                  <?php elseif ($order_status == 'processing'): ?>
                     <?php echo form_open(base_url('orders/move_to_ready_for_shipment'), ['id' => 'form_', 'class' => 'add-ajax-redirect-form', 'enctype' => 'multipart/form-data']); ?>
                  <?php elseif ($order_status == 'ready_for_shipment'): ?>
                     <?php echo form_open(base_url('orders/move_to_out_for_delivery'), ['id' => 'form_', 'class' => 'add-ajax-redirect-form', 'enctype' => 'multipart/form-data']); ?>
                  <?php elseif ($order_status == 'out_for_delivery'): ?>
                     <?php echo form_open(base_url('orders/move_to_delivered'), ['id' => 'form_', 'class' => 'add-ajax-redirect-form', 'enctype' => 'multipart/form-data']); ?>
                  <?php endif; ?>

                  <div class="col-md-12">
                     <div class="erp-table-card-head">
                        <?php
                        $initial_header_count = (!$is_pickup_flow && ($order_status == 'processing' || $order_status == 'ready_for_shipment' || $order_status == 'out_for_delivery')) ? (isset($count_3rd_party) ? $count_3rd_party : $total_count) : $total_count;
                        $export_params = array_filter(array(
                           'order_status' => $order_status ?: 'all',
                           'keywords' => isset($filter_data['keywords']) ? $filter_data['keywords'] : '',
                           'pincode' => isset($filter_data['pincode']) ? $filter_data['pincode'] : '',
                           'school' => isset($filter_data['school']) ? $filter_data['school'] : '',
                           'grade' => isset($filter_data['grade']) ? $filter_data['grade'] : '',
                           'payment_method' => isset($filter_data['payment_method']) ? $filter_data['payment_method'] : '',
                           'delivery_type' => isset($filter_data['delivery_type']) ? $filter_data['delivery_type'] : '',
                           'date_range' => isset($filter_data['date_range']) ? $filter_data['date_range'] : ''
                        ));
                        $export_url = base_url($orders_base . '/export?' . http_build_query($export_params));
                        ?>
                        <div class="erp-table-card-title">
                           <h6 class="mb-0"><?php echo htmlspecialchars($orders_page_title); ?></h6>
                           <div class="erp-table-meta">Orders (<span id="page_total_count"><?= $initial_header_count; ?></span>)</div>
                        </div>

                        <div class="erp-table-actions">
                           <a href="<?php echo htmlspecialchars($export_url); ?>" class="erp-action-btn is-export" target="_blank" title="Export current list to Excel">
                              <i class="fa fa-file-excel-o"></i>
                              <span>Export</span>
                           </a>
                        <?php if ($is_pickup_flow): ?>
                           <?php if ($order_status == 'paid_pending_delivery'): ?>
                              <button type="button" name="button" id="btn_delivered" value="update" class="erp-action-btn is-primary" disabled title="Mark selected orders as delivered">
                                 <i class="fa fa-check-circle"></i>
                                 <span>Mark Delivered</span>
                                 <em class="total_orders">0</em>
                              </button>
                           <?php endif; ?>
                        <?php elseif ($order_status == 'all' || $order_status == ''): ?>
                        <?php elseif ($order_status == 'pending'): ?>
                           <button type="button" id="btn_bulk_self_delivery" class="erp-action-btn is-self" disabled title="Assign self delivery">
                              <i class="fa fa-truck"></i>
                              <span>Self Delivery</span>
                              <em class="total_orders">0</em>
                           </button>
                           <?php if (!empty($stock_deduct_mode) && $stock_deduct_mode === 'manual'): ?>
                              <select name="warehouse_id" id="stock_deduct_warehouse_id" class="form-select form-select-sm" style="width:auto;min-width:180px;" required>
                                 <option value="">Deduct from warehouse…</option>
                                 <?php if (!empty($stock_warehouses)): foreach ($stock_warehouses as $wh): ?>
                                    <option value="<?php echo (int)$wh['id']; ?>"><?php echo htmlspecialchars((string)$wh['warehouse_name']); ?></option>
                                 <?php endforeach; endif; ?>
                              </select>
                           <?php endif; ?>
                           <button type="button" id="btn_bulk_3rd_party" class="erp-action-btn is-party" disabled title="Assign 3rd party courier">
                              <i class="fa fa-shipping-fast"></i>
                              <span>3rd Party</span>
                              <em class="total_orders">0</em>
                           </button>
                           <button type="button" id="btn_bulk_cancel" class="erp-action-btn is-danger" disabled title="Cancel selected orders">
                              <i class="fa fa-times"></i>
                              <span>Cancel</span>
                              <em class="total_orders">0</em>
                           </button>
                        <?php elseif ($order_status == 'processing'): ?>
                           <button type="button" id="btn_process" class="erp-action-btn is-primary" disabled title="Move to ready for shipment">
                              <i class="fa fa-check"></i>
                              <span>Ready Shipment</span>
                              <em class="total_orders">0</em>
                           </button>
                           <button type="button" id="btn_bulk_print_labels" class="erp-action-btn is-print" disabled title="Print shipping labels">
                              <i class="fa fa-print"></i>
                              <span>Print Labels</span>
                              <em class="total_orders">0</em>
                           </button>
                           <button type="button" id="btn_bulk_download_labels" class="erp-action-btn is-download" disabled title="Download shipping labels PDF">
                              <span id="bulkLabelsText">
                                 <i class="fa fa-file-pdf-o"></i>
                                 <span>Download Labels</span>
                                 <em class="total_orders">0</em>
                              </span>
                              <span id="bulkLabelsSpinner" style="display:none;">
                                 <i class="fa fa-spinner fa-spin"></i>
                                 <span>Generating…</span>
                              </span>
                           </button>
                        <?php elseif ($order_status == 'ready_for_shipment'): ?>
                           <button type="button" id="btn_bulk_print_labels" class="erp-action-btn is-print" disabled title="Print shipping labels">
                              <i class="fa fa-print"></i>
                              <span>Print Labels</span>
                              <em class="total_orders">0</em>
                           </button>
                           <button type="button" id="btn_bulk_download_labels" class="erp-action-btn is-download" disabled title="Download shipping labels PDF">
                              <span id="bulkLabelsText">
                                 <i class="fa fa-file-pdf-o"></i>
                                 <span>Download Labels</span>
                                 <em class="total_orders">0</em>
                              </span>
                              <span id="bulkLabelsSpinner" style="display:none;">
                                 <i class="fa fa-spinner fa-spin"></i>
                                 <span>Generating…</span>
                              </span>
                           </button>
                           <button type="button" name="button" id="btn_out_for_delivery" value="update" class="erp-action-btn is-primary" disabled title="Move to out for delivery">
                              <i class="fa fa-motorcycle"></i>
                              <span>Out for Delivery</span>
                              <em class="total_orders">0</em>
                           </button>
                        <?php elseif ($order_status == 'out_for_delivery'): ?>
                           <button type="button" name="button" id="btn_delivered" value="update" class="erp-action-btn is-primary" disabled title="Mark as delivered">
                              <i class="fa fa-check-circle"></i>
                              <span>Delivered</span>
                              <em class="total_orders">0</em>
                           </button>
                        <?php endif; ?>
                        <?php
                        $show_bulk_change_delivery = !$is_deliver_later_view && ($is_pickup_flow
                           ? !in_array($order_status, array('delivered', 'cancelled_refunded', 'return'), true)
                           : ($order_status == 'pending' || $order_status == 'all' || $order_status == ''));
                        ?>
                        <?php if ($show_bulk_change_delivery): ?>
                           <button type="button" id="btn_bulk_change_delivery" class="erp-action-btn" disabled title="Bulk change delivery type (School, Store, or Stall)">
                              <i class="fa fa-exchange-alt"></i>
                              <span>Change Delivery</span>
                              <em class="total_orders">0</em>
                           </button>
                        <?php endif; ?>
                        </div>
                     </div>
                  </div>

                  <div class="col-md-12 table-responsive">
                     <table class="table table-bordered table-hover align-middle erp-table">
                        <thead>
                           <tr>
                              <?php
                              $has_checkbox_col = $is_deliver_later_view
                                 ? false
                                 : ($is_pickup_flow
                                    ? ($order_status == 'paid_pending_delivery' || $order_status == 'payment_pending' || $order_status == 'all' || $order_status == '')
                                    : ($order_status == 'all' || $order_status == 'payment_pending' || $order_status == 'pending' || $order_status == '' || $order_status == 'processing' || $order_status == 'ready_for_shipment' || $order_status == 'out_for_delivery'));
                              ?>
                              <?php if ($has_checkbox_col): ?>
                                 <th class="erp-select-cell text-center" style="width:44px;">
                                    <div class="form-check d-inline-flex justify-content-center m-0">
                                       <input type="checkbox" class="form-check-input package_change" id="checkAll_order" value="1" title="Select all">
                                    </div>
                                 </th>
                                 <th class="cat_action_list">Action</th>
                              <?php endif; ?>
                              <th>Order ID</th>
                              <?php if ($is_stall_view): ?>
                                 <th>Stall Name</th>
                              <?php endif; ?>
                              <?php if (!$has_checkbox_col): ?>
                                 <th class="cat_action_list">Action</th>
                              <?php endif; ?>
                              <?php if ($order_status == 'all' || $order_status == '' || $is_deliver_later_view): ?>
                                 <th>Status</th>
                              <?php endif; ?>
                              <?php if (!$hide_pickup_pay_pending_cols): ?>
                              <th>Source</th>
                              <th>Delivery</th>
                              <?php endif; ?>
                              <th>Payment Method</th>
                              <th>User Details</th>
                              <th><?php echo $is_deliver_later_view ? 'Deliver Later Items' : 'Product Name'; ?></th>
                              <?php if (!$hide_pickup_pay_pending_cols): ?>
                              <th>Address</th>
                              <?php if (!$is_pickup_flow): ?>
                              <th>Pincode</th>
                              <?php endif; ?>
                              <?php endif; ?>
                              <th>School</th>
                              <th>Grade</th>
                              <?php if (isset($order_type_scope) && $order_type_scope === 'bookset'): ?>
                                 <th>Board</th>
                              <?php endif; ?>
                              <th nowrap="">
                                 <?php
                                 if ($is_deliver_later_view || $order_status == 'all' || $order_status == '' || $order_status == 'pending') {
                                    echo 'Order Date';
                                 } elseif ($order_status == 'processing') {
                                    echo 'Processing Date';
                                 } elseif ($order_status == 'ready_for_shipment') {
                                    echo 'Ready Date';
                                 } elseif ($order_status == 'out_for_delivery') {
                                    echo 'Shipment Date';
                                 } elseif ($order_status == 'delivered') {
                                    echo $is_pickup_flow ? 'Order Date' : 'Delivery Date';
                                 } elseif ($order_status == 'return') {
                                    echo 'Return Date';
                                 } else {
                                    echo 'Order Date';
                                 }
                                 ?>
                              </th>
                              <?php if ($is_pickup_flow && $order_status === 'paid_pending_delivery'): ?>
                                 <th nowrap="">Payment Date</th>
                              <?php elseif ($is_pickup_flow && $order_status === 'delivered'): ?>
                                 <th nowrap="">Delivered Date</th>
                              <?php elseif ($is_pickup_flow && $order_status === 'cancelled_refunded'): ?>
                                 <th nowrap="">Cancelled Date</th>
                              <?php endif; ?>
                              <?php if ($show_pickup_invoice_col): ?>
                              <th>Invoice Number</th>
                              <?php elseif (!$is_pickup_flow && !$is_deliver_later_view && $order_status !== 'pending'): ?>
                              <th>Shipping Company</th>
                              <th>AWB Number</th>
                              <th>Invoice Number</th>
                              <?php endif; ?>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                           $i = 1;
                           $ci = &get_instance();
						   $prev_has_label = null;
                           $show_label_batches = (!$is_pickup_flow && ($order_status == 'processing' || $order_status == 'ready_for_shipment'));
                           if (!empty($order_list)):
                              foreach ($order_list as $key => $item): 
									$has_label = $show_label_batches && (!empty($item['shipping_label']) || !empty($item['awb_no']));
                                 // Section divider between printed and awaiting-label batches
                                 if ($show_label_batches && $prev_has_label === true && $has_label === false):
                                    $colspan = 16;
                                 ?>
                                 <tr class="table-light">
                                    <td colspan="<?php echo $colspan; ?>" class="py-2 text-muted small fw-bold">
                                       <i class="fa fa-print me-1"></i> ——— Awaiting Label ———
                                    </td>
                                 </tr>
                                 <?php
                                 endif;
                                 $prev_has_label = $has_label;
                                 // Determine if order is actionable (can be moved to next status)
                                 $row_pay_status_l = strtolower(trim((string)($item['payment_status'] ?? '')));
                                 $row_is_paid = in_array($row_pay_status_l, array('success', 'paid', 'captured'), true);
                                 $row_is_delivered = ((string)($item['status'] ?? '') === '4');
                                 $row_is_cancelled = ((string)($item['status'] ?? '') === '5');
                                 $is_actionable = false;
                                 if ($is_pickup_flow) {
                                    if ($order_status == 'paid_pending_delivery') {
                                       $is_actionable = ($row_is_paid && !$row_is_delivered && !$row_is_cancelled);
                                    } elseif ($order_status == 'payment_pending' || $order_status == 'all' || $order_status == '') {
                                       $is_actionable = (!$row_is_delivered && !$row_is_cancelled);
                                    }
                                 } elseif ($order_status == 'all' || $order_status == '' || $order_status == 'payment_pending') {
                                    $is_actionable = (!$row_is_delivered && !$row_is_cancelled && ($item['status'] == '1' || $item['status'] == '2' || $item['status'] == '6' || $item['status'] == '3' || $item['status'] == '0' || $item['status'] == ''));
                                 } else {
                                    $is_actionable = ($order_status == 'pending' || $order_status == 'processing' || $order_status == 'ready_for_shipment' || $order_status == 'out_for_delivery');
                                 }
                                 
                                 // Get status label and class
                                 $status_label = '';
                                 $status_class = '';
                                 if ($is_pickup_flow || $is_deliver_later_view) {
                                    if ($row_is_cancelled) {
                                       $status_label = !empty($item['is_refund']) ? 'Cancelled · Refunded' : 'Cancelled';
                                       $status_class = 'label-default';
                                    } elseif ($row_is_delivered) {
                                       $status_label = 'Delivered';
                                       $status_class = 'label-success';
                                    } elseif (!$row_is_paid) {
                                       $status_label = 'Payment Pending';
                                       $status_class = 'label-warning';
                                    } else {
                                       $status_label = $is_deliver_later_view ? 'Pending Handover' : 'Paid · Pending Delivery';
                                       $status_class = 'label-primary';
                                    }
                                 } else {
                                 switch ($item['status']) {
                                    case '1':
                                       $status_label = 'New Order';
                                       $status_class = 'label-default';
                                       break;
                                    case '2':
                                       $status_label = 'Processing';
                                       $status_class = 'label-warning';
                                       break;
                                    case '6':
                                       $status_label = 'Ready for Shipment';
                                       $status_class = 'label-primary';
                                       break;
                                    case '3':
                                       $status_label = 'Out for Delivery';
                                       $status_class = 'label-info';
                                       break;
                                    case '4':
                                       $status_label = 'Delivered';
                                       $status_class = 'label-success';
                                       break;
                                    case '7':
                                       $status_label = 'Return';
                                       $status_class = 'label-danger';
                                       break;
                                    default:
                                       $status_label = 'Unknown';
                                       $status_class = 'label-default';
                                       break;
                                 }
                                 }
                                 $is_payment_at_school = isset($item['is_payment_at_school']) && $item['is_payment_at_school'];
                                 $is_deliver_at_school = isset($item['is_deliver_at_school']) && $item['is_deliver_at_school'];
                                 $courier_type = isset($item['courier']) ? $item['courier'] : '';
                              ?>
                                 <tr class="item_holder" data-courier="<?php echo htmlspecialchars($courier_type); ?>" data-order-unique-id="<?php echo htmlspecialchars(isset($item['order_unique_id']) ? $item['order_unique_id'] : ''); ?>">
                                    <?php if ($has_checkbox_col): ?>
                                       <td class="erp-select-cell text-center">
                                          <div class="form-check d-inline-flex justify-content-center m-0">
                                             <input type="checkbox"
                                                class="form-check-input package_change order_id"
                                                id="order_<?php echo (int)$item['id']; ?>"
                                                name="order_id[]"
                                                value="<?php echo (int)$item['id']; ?>"
                                                onclick="getCount()"
                                                <?php echo $is_actionable ? '' : 'disabled'; ?>
                                                title="<?php echo $is_actionable ? 'Select order' : 'Not available for bulk action'; ?>">
                                          </div>
                                       </td>
                                       <td class="text-nowrap text-center">
                                          <div class="erp-action-dropdown">
                                             <button type="button" class="erp-action-trigger" aria-label="Order Actions">
                                                <i class="fa fa-ellipsis-v"></i>
                                             </button>
                                             <div class="erp-action-menu">
                                                <?php
                                                   $row_st_code = (string)(isset($item['status']) ? $item['status'] : (isset($item['order_status']) ? $item['order_status'] : ''));
                                                   $row_pay_st = strtolower(trim((string)(isset($item['payment_status']) ? $item['payment_status'] : '')));
                                                   $row_is_refunded = !empty($item['is_refund']) || $row_pay_st === 'refunded' || $row_st_code === '7';
                                                   $row_dm_norm = strtolower(trim((string)(isset($item['delivery_mode']) ? $item['delivery_mode'] : ($is_deliver_at_school ? 'school' : 'home'))));
                                                   if ($row_dm_norm === 'at_stall' || $row_dm_norm === 'at-stall') $row_dm_norm = 'stall';
                                                   $row_is_home = ($row_dm_norm === '' || $row_dm_norm === 'home' || $row_dm_norm === 'delivery');
                                                   $row_can_edit = !$row_is_cancelled && !$row_is_delivered && !$row_is_refunded
                                                      && !in_array($row_st_code, array('4', '5', '7'), true)
                                                      && !($row_is_home && $row_st_code === '3');
                                                ?>
                                                <?php if ($row_can_edit): ?>
                                                <a href="<?php echo base_url('pos-books?edit=' . rawurlencode((string)$item['order_unique_id'])); ?>" class="erp-action-item">
                                                   <i class="fa fa-edit"></i> Edit Order
                                                </a>
                                                <?php endif; ?>
                                                <?php if ($is_pickup_flow): ?>
                                                   <?php if (!$row_is_paid && !$row_is_cancelled): ?>
                                                   <a href="<?php echo base_url('pos-books?collect=' . rawurlencode((string)$item['order_unique_id'])); ?>" class="erp-action-item">
                                                      <i class="fa fa-cash-register"></i> Mark Payment in POS
                                                   </a>
                                                   <?php endif; ?>
                                                   <?php if ($row_is_paid && !$row_is_delivered && !$row_is_cancelled): ?>
                                                   <button type="button" class="erp-action-item btn-pickup-mark-delivered" data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>">
                                                      <i class="fa fa-check-circle"></i> Mark Delivered
                                                   </button>
                                                   <?php endif; ?>
                                                   <?php if ($row_is_paid && !$row_is_cancelled): ?>
                                                   <a href="<?php echo base_url('orders/download_invoice/' . rawurlencode((string)$item['order_unique_id']) . '?print=1'); ?>" target="_blank" class="erp-action-item">
                                                      <i class="fa fa-print"></i> Print Invoice
                                                   </a>
                                                   <?php endif; ?>
                                                   <?php if ($row_is_delivered && !$row_is_cancelled): ?>
                                                   <button type="button" class="erp-action-item text-warning btn-pickup-revert-delivered" data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>">
                                                      <i class="fa fa-undo"></i> Undo Delivered
                                                   </button>
                                                   <?php elseif ($row_is_paid && !$row_is_delivered && !$row_is_cancelled): ?>
                                                   <button type="button" class="erp-action-item text-warning btn-pickup-revert-payment" data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>">
                                                      <i class="fa fa-undo"></i> Undo Payment
                                                   </button>
                                                   <?php endif; ?>
                                                   <?php if ($row_is_cancelled): ?>
                                                   <a href="<?php echo erp_orders_view_href($orders_base, $item); ?>" class="erp-action-item btn_edit">
                                                      <i class="fa fa-eye"></i> View Details
                                                   </a>
                                                   <?php endif; ?>
                                                   <button type="button" class="erp-action-item btn-timeline" data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>">
                                                      <i class="fa fa-history"></i> Order Timeline
                                                   </button>
                                                   <?php
                                                      $cdt_cur_dm = strtolower(trim((string)(isset($item['delivery_mode']) ? $item['delivery_mode'] : ($is_deliver_at_school ? 'school' : 'home'))));
                                                      if ($cdt_cur_dm === 'at_stall' || $cdt_cur_dm === 'at-stall') $cdt_cur_dm = 'stall';
                                                      $can_change_delivery = !$row_is_cancelled && !$row_is_delivered && !($row_is_paid && $cdt_cur_dm === 'home') && ($cdt_cur_dm !== 'home' || (string)($item['status'] ?? '') === '1');
                                                   ?>
                                                   <?php if ($can_change_delivery): ?>
                                                   <button type="button" class="erp-action-item btn-change-delivery"
                                                      data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>"
                                                      data-user-id="<?php echo (int)(isset($item['user_id']) ? $item['user_id'] : 0); ?>"
                                                      data-current-delivery="<?php echo htmlspecialchars($cdt_cur_dm); ?>"
                                                      data-customer-name="<?php echo htmlspecialchars(isset($item['user_name']) ? $item['user_name'] : ''); ?>"
                                                      data-customer-phone="<?php echo htmlspecialchars(isset($item['user_phone']) ? $item['user_phone'] : ''); ?>">
                                                      <i class="fa fa-exchange-alt"></i> Change Delivery Type
                                                   </button>
                                                   <?php endif; ?>
                                                   <?php if (!$row_is_cancelled && !$row_is_delivered && $cdt_cur_dm === 'home'): ?>
                                                   <button type="button" class="erp-action-item btn-edit-order-address"
                                                      data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>"
                                                      data-user-id="<?php echo (int)(isset($item['user_id']) ? $item['user_id'] : 0); ?>"
                                                      data-customer-name="<?php echo htmlspecialchars(isset($item['user_name']) ? $item['user_name'] : ''); ?>"
                                                      data-customer-phone="<?php echo htmlspecialchars(isset($item['user_phone']) ? $item['user_phone'] : ''); ?>">
                                                      <i class="fa fa-map-marker-alt"></i> Edit Address
                                                   </button>
                                                   <?php endif; ?>
                                                <?php else: ?>
                                                <a href="<?php echo erp_orders_view_href($orders_base, $item); ?>" class="erp-action-item btn_edit">
                                                   <i class="fa fa-eye"></i> View Details
                                                </a>
                                                <button type="button" class="erp-action-item btn-timeline" data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>">
                                                   <i class="fa fa-history"></i> Order Timeline
                                                </button>
                                                <?php
                                                   $cdt_cur_dm = strtolower(trim((string)(isset($item['delivery_mode']) ? $item['delivery_mode'] : ($is_deliver_at_school ? 'school' : 'home'))));
                                                   if ($cdt_cur_dm === 'at_stall' || $cdt_cur_dm === 'at-stall') $cdt_cur_dm = 'stall';
                                                   $can_change_delivery = !$row_is_cancelled && !$row_is_delivered && !($row_is_paid && $cdt_cur_dm === 'home') && ($cdt_cur_dm !== 'home' || (string)($item['status'] ?? '') === '1');
                                                ?>
                                                <?php if ($can_change_delivery): ?>
                                                <button type="button" class="erp-action-item btn-change-delivery"
                                                   data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>"
                                                   data-user-id="<?php echo (int)(isset($item['user_id']) ? $item['user_id'] : 0); ?>"
                                                   data-current-delivery="<?php echo htmlspecialchars($cdt_cur_dm); ?>"
                                                   data-customer-name="<?php echo htmlspecialchars(isset($item['user_name']) ? $item['user_name'] : ''); ?>"
                                                   data-customer-phone="<?php echo htmlspecialchars(isset($item['user_phone']) ? $item['user_phone'] : ''); ?>">
                                                   <i class="fa fa-exchange-alt"></i> Change Delivery Type
                                                </button>
                                                <?php endif; ?>
                                                <?php if (!$row_is_cancelled && !$row_is_delivered && $cdt_cur_dm === 'home'): ?>
                                                <button type="button" class="erp-action-item btn-edit-order-address"
                                                   data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>"
                                                   data-user-id="<?php echo (int)(isset($item['user_id']) ? $item['user_id'] : 0); ?>"
                                                   data-customer-name="<?php echo htmlspecialchars(isset($item['user_name']) ? $item['user_name'] : ''); ?>"
                                                   data-customer-phone="<?php echo htmlspecialchars(isset($item['user_phone']) ? $item['user_phone'] : ''); ?>">
                                                   <i class="fa fa-map-marker-alt"></i> Edit Address
                                                </button>
                                                <?php endif; ?>
                                                <?php if ($order_status == 'processing'): ?>
                                                <button type="button" class="erp-action-item btn-print" data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>">
                                                   <i class="fa fa-print"></i> Print Label
                                                </button>
                                                <?php endif; ?>
                                                <?php endif; ?>
                                             </div>
                                          </div>
                                       </td>
                                    <?php endif; ?>
                                    <td class="text-nowrap">
                                       <a href="<?php echo erp_orders_view_href($orders_base, $item); ?>" class="text-primary fw-bold" style="text-decoration: underline;"><?php echo $item['order_unique_id']; ?></a>
                                       <?php if ($has_label): ?>
                                       <i class="fa fa-print text-success ms-1" data-toggle="tooltip" title="Label Printed"></i>
                                       <?php endif; ?>
                                    </td>
                                    <?php if ($is_stall_view): ?>
                                       <td class="text-nowrap"><?php echo !empty($item['stall_name']) ? htmlspecialchars($item['stall_name']) : '<span class="text-muted">—</span>'; ?></td>
                                    <?php endif; ?>
                                    <?php if (!$has_checkbox_col): ?>
                                       <td class="text-nowrap text-center">
                                          <div class="erp-action-dropdown">
                                             <button type="button" class="erp-action-trigger" aria-label="Order Actions">
                                                <i class="fa fa-ellipsis-v"></i>
                                             </button>
                                             <div class="erp-action-menu">
                                                <?php
                                                   $row_st_code = (string)(isset($item['status']) ? $item['status'] : (isset($item['order_status']) ? $item['order_status'] : ''));
                                                   $row_pay_st = strtolower(trim((string)(isset($item['payment_status']) ? $item['payment_status'] : '')));
                                                   $row_is_refunded = !empty($item['is_refund']) || $row_pay_st === 'refunded' || $row_st_code === '7';
                                                   $row_dm_norm = strtolower(trim((string)(isset($item['delivery_mode']) ? $item['delivery_mode'] : ($is_deliver_at_school ? 'school' : 'home'))));
                                                   if ($row_dm_norm === 'at_stall' || $row_dm_norm === 'at-stall') $row_dm_norm = 'stall';
                                                   $row_is_home = ($row_dm_norm === '' || $row_dm_norm === 'home' || $row_dm_norm === 'delivery');
                                                   $row_can_edit = !$row_is_cancelled && !$row_is_delivered && !$row_is_refunded
                                                      && !in_array($row_st_code, array('4', '5', '7'), true)
                                                      && !($row_is_home && $row_st_code === '3');
                                                ?>
                                                <?php if ($row_can_edit): ?>
                                                <a href="<?php echo base_url('pos-books?edit=' . rawurlencode((string)$item['order_unique_id'])); ?>" class="erp-action-item">
                                                   <i class="fa fa-edit"></i> Edit Order
                                                </a>
                                                <?php endif; ?>
                                                <?php if ($is_pickup_flow): ?>
                                                   <?php if (!$row_is_paid && !$row_is_cancelled): ?>
                                                   <a href="<?php echo base_url('pos-books?collect=' . rawurlencode((string)$item['order_unique_id'])); ?>" class="erp-action-item">
                                                      <i class="fa fa-cash-register"></i> Mark Payment in POS
                                                   </a>
                                                   <?php endif; ?>
                                                   <?php if ($row_is_paid && !$row_is_delivered && !$row_is_cancelled): ?>
                                                   <button type="button" class="erp-action-item btn-pickup-mark-delivered" data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>">
                                                      <i class="fa fa-check-circle"></i> Mark Delivered
                                                   </button>
                                                   <?php endif; ?>
                                                   <?php if ($row_is_paid && !$row_is_cancelled): ?>
                                                   <a href="<?php echo base_url('orders/download_invoice/' . rawurlencode((string)$item['order_unique_id']) . '?print=1'); ?>" target="_blank" class="erp-action-item">
                                                      <i class="fa fa-print"></i> Print Invoice
                                                   </a>
                                                   <?php endif; ?>
                                                   <?php if ($row_is_delivered && !$row_is_cancelled): ?>
                                                   <button type="button" class="erp-action-item text-warning btn-pickup-revert-delivered" data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>">
                                                      <i class="fa fa-undo"></i> Undo Delivered
                                                   </button>
                                                   <?php elseif ($row_is_paid && !$row_is_delivered && !$row_is_cancelled): ?>
                                                   <button type="button" class="erp-action-item text-warning btn-pickup-revert-payment" data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>">
                                                      <i class="fa fa-undo"></i> Undo Payment
                                                   </button>
                                                   <?php endif; ?>
                                                   <?php if ($row_is_cancelled): ?>
                                                   <a href="<?php echo erp_orders_view_href($orders_base, $item); ?>" class="erp-action-item btn_edit">
                                                      <i class="fa fa-eye"></i> View Details
                                                   </a>
                                                   <?php endif; ?>
                                                   <button type="button" class="erp-action-item btn-timeline" data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>">
                                                      <i class="fa fa-history"></i> Order Timeline
                                                   </button>
                                                   <?php
                                                      $cdt_cur_dm = strtolower(trim((string)(isset($item['delivery_mode']) ? $item['delivery_mode'] : ($is_deliver_at_school ? 'school' : 'home'))));
                                                      if ($cdt_cur_dm === 'at_stall' || $cdt_cur_dm === 'at-stall') $cdt_cur_dm = 'stall';
                                                      $can_change_delivery = !$row_is_cancelled && !$row_is_delivered && !($row_is_paid && $cdt_cur_dm === 'home') && ($cdt_cur_dm !== 'home' || (string)($item['status'] ?? '') === '1');
                                                   ?>
                                                   <?php if ($can_change_delivery): ?>
                                                   <button type="button" class="erp-action-item btn-change-delivery"
                                                      data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>"
                                                      data-user-id="<?php echo (int)(isset($item['user_id']) ? $item['user_id'] : 0); ?>"
                                                      data-current-delivery="<?php echo htmlspecialchars($cdt_cur_dm); ?>"
                                                      data-customer-name="<?php echo htmlspecialchars(isset($item['user_name']) ? $item['user_name'] : ''); ?>"
                                                      data-customer-phone="<?php echo htmlspecialchars(isset($item['user_phone']) ? $item['user_phone'] : ''); ?>">
                                                      <i class="fa fa-exchange-alt"></i> Change Delivery Type
                                                   </button>
                                                   <?php endif; ?>
                                                   <?php if (!$row_is_cancelled && !$row_is_delivered && $cdt_cur_dm === 'home'): ?>
                                                   <button type="button" class="erp-action-item btn-edit-order-address"
                                                      data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>"
                                                      data-user-id="<?php echo (int)(isset($item['user_id']) ? $item['user_id'] : 0); ?>"
                                                      data-customer-name="<?php echo htmlspecialchars(isset($item['user_name']) ? $item['user_name'] : ''); ?>"
                                                      data-customer-phone="<?php echo htmlspecialchars(isset($item['user_phone']) ? $item['user_phone'] : ''); ?>">
                                                      <i class="fa fa-map-marker-alt"></i> Edit Address
                                                   </button>
                                                   <?php endif; ?>
                                                <?php else: ?>
                                                <a href="<?php echo erp_orders_view_href($orders_base, $item); ?>" class="erp-action-item btn_edit">
                                                   <i class="fa fa-eye"></i> View Details
                                                </a>
                                                <button type="button" class="erp-action-item btn-timeline" data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>">
                                                   <i class="fa fa-history"></i> Order Timeline
                                                </button>
                                                <?php
                                                   $cdt_cur_dm = strtolower(trim((string)(isset($item['delivery_mode']) ? $item['delivery_mode'] : ($is_deliver_at_school ? 'school' : 'home'))));
                                                   if ($cdt_cur_dm === 'at_stall' || $cdt_cur_dm === 'at-stall') $cdt_cur_dm = 'stall';
                                                   $can_change_delivery = !$row_is_cancelled && !$row_is_delivered && !($row_is_paid && $cdt_cur_dm === 'home') && ($cdt_cur_dm !== 'home' || (string)($item['status'] ?? '') === '1');
                                                ?>
                                                <?php if ($can_change_delivery): ?>
                                                <button type="button" class="erp-action-item btn-change-delivery"
                                                   data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>"
                                                   data-user-id="<?php echo (int)(isset($item['user_id']) ? $item['user_id'] : 0); ?>"
                                                   data-current-delivery="<?php echo htmlspecialchars($cdt_cur_dm); ?>"
                                                   data-customer-name="<?php echo htmlspecialchars(isset($item['user_name']) ? $item['user_name'] : ''); ?>"
                                                   data-customer-phone="<?php echo htmlspecialchars(isset($item['user_phone']) ? $item['user_phone'] : ''); ?>">
                                                   <i class="fa fa-exchange-alt"></i> Change Delivery Type
                                                </button>
                                                <?php endif; ?>
                                                <?php if (!$row_is_cancelled && !$row_is_delivered && $cdt_cur_dm === 'home'): ?>
                                                <button type="button" class="erp-action-item btn-edit-order-address"
                                                   data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>"
                                                   data-user-id="<?php echo (int)(isset($item['user_id']) ? $item['user_id'] : 0); ?>"
                                                   data-customer-name="<?php echo htmlspecialchars(isset($item['user_name']) ? $item['user_name'] : ''); ?>"
                                                   data-customer-phone="<?php echo htmlspecialchars(isset($item['user_phone']) ? $item['user_phone'] : ''); ?>">
                                                   <i class="fa fa-map-marker-alt"></i> Edit Address
                                                </button>
                                                <?php endif; ?>
                                                <?php if ($order_status == 'processing'): ?>
                                                <button type="button" class="erp-action-item btn-print" data-order-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>">
                                                   <i class="fa fa-print"></i> Print Label
                                                </button>
                                                <?php endif; ?>
                                                <?php endif; ?>
                                             </div>
                                          </div>
                                       </td>
                                    <?php endif; ?>
                                    <?php if ($order_status == 'all' || $order_status == '' || $is_deliver_later_view): ?>
                                       <td class="text-nowrap"><span class="label <?php echo $status_class; ?>"><?php echo $status_label; ?></span></td>
                                    <?php endif; ?>
                                    <?php
                                        $dm = isset($item['delivery_mode']) ? $item['delivery_mode'] : ($is_deliver_at_school ? 'school' : 'home');
                                        if ($dm === 'at_stall' || $dm === 'at-stall') {
                                            $dm = 'stall';
                                        }
                                    ?>
                                    <?php if (!$hide_pickup_pay_pending_cols): ?>
                                    <td class="text-nowrap">
                                       <?php
                                          $src = strtolower(trim((string)($item['source'] ?? 'web')));
                                          if ($src === 'pos') {
                                             echo '<span class="badge bg-primary">POS</span>';
                                             $ps = strtolower(trim((string)($item['payment_status'] ?? '')));
                                             $pm = strtolower(trim((string)($item['payment_method'] ?? '')));
                                             if ($ps === 'pending' || $pm === 'pending') {
                                                echo ' <span class="badge" style="background:#f59e0b;color:#fff;">Payment Pending</span>';
                                             }
                                          } elseif ($src === 'app' || $src === 'android' || $src === 'ios') {
                                             echo '<span class="badge bg-info text-dark">App</span>';
                                          } else {
                                             echo '<span class="badge bg-secondary">Website</span>';
                                          }
                                       ?>
                                    </td>
                                    <td class="text-nowrap"><?php
                                        if ($dm === 'store') {
                                            echo '<span class="badge badge-pill badge-deliver-store">Collect at Store</span>';
                                        } elseif ($dm === 'stall') {
                                            echo '<span class="badge badge-pill badge-deliver-school">Collect at Stall</span>';
                                        } elseif ($dm === 'school' || $is_deliver_at_school) {
                                            echo '<span class="badge badge-pill badge-deliver-school">Deliver at School</span>';
                                        } elseif ($dm === 'stall') {
                                            echo '<span class="badge badge-pill badge-deliver-stall">At Stall</span>';
                                        } else {
                                            echo '<span class="badge badge-pill badge-address">Deliver at Home</span>';
                                        }
                                    ?></td>
                                    <?php endif; ?>
                                    <td class="text-nowrap"><?php 
                                        $payment_method_raw = strtolower(trim((string)($item['payment_method'] ?? '')));
                                        $payment_status_raw = strtolower(trim((string)($item['payment_status'] ?? '')));
                                        $is_pay_later = in_array($payment_method_raw, array('payment_at_school', 'payment_at_scho', 'pay_later'), true);
                                        $is_payment_completed = in_array($payment_status_raw, array('success', 'paid', 'captured'), true);

                                        $payment_method_display = $item['payment_method'];
                                        if ($is_pay_later) {
                                            $payment_method_display = 'Pay Later';
                                            echo '<span class="badge badge-pill badge-payment-school">' . htmlspecialchars($payment_method_display) . '</span>';
                                        } elseif ($payment_method_raw === 'cod') {
                                            $payment_method_display = 'Cash On Delivery';
                                            echo '<span class="badge badge-pill badge-payment-cod">' . htmlspecialchars($payment_method_display) . '</span>';
                                        } else {
                                            $payment_method_display = ucfirst(str_replace('_', ' ', $payment_method_display));
                                            echo '<span class="badge badge-pill badge-payment-other">' . htmlspecialchars($payment_method_display) . '</span>';
                                        }
                                        if (($order_status === 'cancelled' || $order_status === 'cancelled_refunded' || $row_is_cancelled) && $is_payment_completed) {
                                            if (!empty($item['is_refund'])) {
                                                echo ' <span class="badge bg-success ms-1">Refunded</span>';
                                            } else {
                                                echo ' <span class="badge bg-warning text-dark ms-1">Refund Pending</span>';
                                            }
                                        } elseif ($order_status !== 'cancelled' && !$row_is_cancelled && $is_payment_completed && $is_pay_later) {
                                            echo ' <span class="badge bg-success ms-1">Paid</span>';
                                        }
                                    ?></td>
                                    <td class="text-nowrap">
                                       <span class="fw-semibold"><?php echo $item['user_name']; ?></span><?php if (!empty($item['user_phone'])): ?><span class="text-muted fw-semibold" style="font-size: 14px;"> · <?php echo $item['user_phone']; ?></span><?php endif; ?>
                                    </td>
                                    <?php
                                       $product_name = isset($item['product_name']) ? trim(preg_replace('/\s+/', ' ', (string)$item['product_name'])) : '';
                                       if (!$is_deliver_later_view && $product_name !== '' && ((isset($order_type_scope) && $order_type_scope === 'bookset') || strpos($product_name, ' — ') !== false)) {
                                          $_pn_parts = array_map('trim', explode(',', $product_name));
                                          $_bs_names = array();
                                          foreach ($_pn_parts as $_pnp) {
                                             if ($_pnp === '') continue;
                                             $_base = preg_split('/\s+[—–]\s+/u', $_pnp, 2);
                                             $_bn = trim($_base[0]);
                                             if ($_bn !== '' && !in_array($_bn, $_bs_names, true)) {
                                                $_bs_names[] = $_bn;
                                             }
                                          }
                                          if (!empty($_bs_names)) {
                                             $product_name = implode(', ', $_bs_names);
                                          }
                                       }
                                       $address_text = isset($item['address']) ? trim(preg_replace('/\s+/', ' ', (string)$item['address'])) : '';
                                       $school_name = isset($item['school_name']) ? trim(preg_replace('/\s+/', ' ', (string)$item['school_name'])) : '';
                                       $addr_l = strtolower($address_text);
                                       if ($dm === 'store' || $address_text === '' || $address_text === '-' || in_array($addr_l, array('store pickup', 'counter sale', 'deliver at school', 'pickup', 'collect at store'), true)) {
                                          $address_text = '';
                                       }
                                    ?>
                                    <td><span class="<?php echo (isset($order_type_scope) && $order_type_scope === 'bookset') ? '' : 'erp-cell-clamp'; ?>" title="<?php echo htmlspecialchars($product_name !== '' ? $product_name : '-'); ?>"><?php echo $product_name !== '' ? htmlspecialchars($product_name) : '-'; ?></span></td>
                                    <?php if (!$hide_pickup_pay_pending_cols): ?>
                                    <td><span class="erp-cell-clamp" title="<?php echo htmlspecialchars($address_text !== '' ? $address_text : '-'); ?>"><?php echo $address_text !== '' ? htmlspecialchars($address_text) : '-'; ?></span></td>
                                    <?php if (!$is_pickup_flow): ?>
                                    <td class="text-nowrap"><?php echo !empty($item['pincode']) && $item['pincode'] !== '-' ? htmlspecialchars($item['pincode']) : '-'; ?></td>
                                    <?php endif; ?>
                                    <?php endif; ?>
                                    <td><span class="erp-cell-clamp" title="<?php echo htmlspecialchars($school_name !== '' ? $school_name : '-'); ?>"><?php echo $school_name !== '' ? htmlspecialchars($school_name) : '-'; ?></span></td>
                                    <td class="text-nowrap"><?php echo isset($item['grade_name']) ? $item['grade_name'] : '-'; ?></td>
                                    <?php if (isset($order_type_scope) && $order_type_scope === 'bookset'): ?>
                                       <td class="text-nowrap"><?php echo isset($item['board_name']) && $item['board_name'] !== '' ? htmlspecialchars($item['board_name']) : '-'; ?></td>
                                    <?php endif; ?>
                                    <td class="text-nowrap"><?php echo $item['date']; ?></td>
                                    <?php if ($is_pickup_flow && $order_status === 'paid_pending_delivery'): ?>
                                       <td class="text-nowrap"><?php echo !empty($item['payment_date']) ? htmlspecialchars($item['payment_date']) : $item['date']; ?></td>
                                    <?php elseif ($is_pickup_flow && $order_status === 'delivered'): ?>
                                       <td class="text-nowrap"><?php echo !empty($item['delivery_date']) && strpos($item['delivery_date'], '1970') === false ? htmlspecialchars($item['delivery_date']) : $item['date']; ?></td>
                                    <?php elseif ($is_pickup_flow && $order_status === 'cancelled_refunded'): ?>
                                       <td class="text-nowrap"><?php echo !empty($item['cancelled_date']) && strpos($item['cancelled_date'], '1970') === false ? htmlspecialchars($item['cancelled_date']) : $item['date']; ?></td>
                                    <?php endif; ?>
                                    <?php if ($show_pickup_invoice_col): ?>
                                    <td class="text-nowrap"><?php echo $item['invoice_no']; ?></td>
                                    <?php elseif (!$is_pickup_flow && !$is_deliver_later_view && $order_status !== 'pending'): ?>
                                    <td class="text-nowrap">
                                       <?php
                                       $display_courier = '-';
                                       // Prefer explicit 3rd party provider label when available
                                       if (!empty($item['third_party_provider'])) {
                                          $display_courier = ucfirst($item['third_party_provider']);
                                       } elseif (!empty($item['courier_name']) && $item['courier_name'] !== '-') {
                                          $display_courier = $item['courier_name'];
                                       } elseif (!empty($courier_type)) {
                                          $display_courier = ucfirst(str_replace('_', ' ', $courier_type));
                                       }
                                       echo htmlspecialchars($display_courier);
                                       ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <?php
                                        if (!empty($item['awb_no'])) {
                                           echo '<code>' . htmlspecialchars($item['awb_no']) . '</code>';
                                        } else {
                                           echo '<span class="text-muted">-</span>';
                                        }

                                        // If self-delivery ('manual') AND courier is assigned (erp_courier_id is not empty)
                                        if ($courier_type === 'manual' && !empty($item['erp_courier_id']) && $order_status !== 'delivered' && $item['status'] != '4'): 
                                        ?>
                                           <button type="button" class="btn btn-xs btn-outline-secondary ms-1 py-0 px-1 btn-edit-awb" 
                                                   data-order-unique-id="<?php echo htmlspecialchars($item['order_unique_id']); ?>" 
                                                   data-courier-id="<?php echo htmlspecialchars($item['erp_courier_id']); ?>"
                                                   data-awb="<?php echo htmlspecialchars($item['awb_no'] ?? ''); ?>"
                                                   title="<?php echo !empty($item['awb_no']) ? 'Edit AWB' : 'Add AWB'; ?>"
                                                   style="padding: 1px 4px; font-size: 10px;">
                                              <i class="fa fa-pencil"></i>
                                           </button>
                                        <?php endif; ?>
                                     </td>
                                    <td class="text-nowrap"><?php echo $item['invoice_no']; ?></td>
                                    <?php endif; ?>
                                 </tr>
                              <?php endforeach;
                              // Hidden empty row — shown when courier sub-tab filters all rows out
                              $courier_empty_colspan = $is_deliver_later_view ? 11 : 16;
                              if (!$is_deliver_later_view) {
                                 if ($order_status == 'all' || $order_status == '') {
                                    $courier_empty_colspan = 17;
                                 } elseif ($order_status == 'pending') {
                                    $courier_empty_colspan = 13;
                                 }
                              }
                              $this->load->view('vendor/layouts/partials/empty_state', array(
                                 'colspan' => $courier_empty_colspan,
                                 'icon' => 'receipt-item',
                                 'message' => 'No orders found.',
                                 'submessage' => 'Nothing in this delivery type right now.',
                                 'row_id' => 'erpCourierEmptyRow',
                                 'hidden' => true
                              ));
                           else:
                              $colspan = $is_deliver_later_view ? 11 : 15;
                              if (!$is_deliver_later_view) {
                                 if ($order_status == 'all' || $order_status == '') {
                                    $colspan = 17;
                                 } elseif ($order_status == 'pending') {
                                    $colspan = 13;
                                 } elseif ($order_status == 'processing' || $order_status == 'ready_for_shipment' || $order_status == 'out_for_delivery') {
                                    $colspan = 16;
                                 } else {
                                    $colspan = 14;
                                 }
                              }
                              $has_filters = !empty($filter_data['keywords']) || !empty($filter_data['pincode']) || !empty($filter_data['school']) || !empty($filter_data['grade']) || !empty($filter_data['payment_method']) || !empty($filter_data['delivery_type']);
                              $this->load->view('vendor/layouts/partials/empty_state', array(
                                 'colspan' => $colspan,
                                 'icon' => 'receipt-item',
                                 'message' => 'No orders found.',
                                 'submessage' => $has_filters ? 'Try changing your filters.' : ''
                              ));
                           endif; ?>
                        </tbody>
                     </table>
                     <div class="clearfix"></div>
                  </div>

                  <div class="clearfix"></div>
                  <div class="col-md-12 col-xs-12 px-0">
                     <div class="erp-pager pagination_item_block">
                        <?php
                        $total_pages = isset($total_pages) ? (int)$total_pages : 0;
                        $current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
                        $pagination_base = isset($pagination_base) ? $pagination_base : 'orders';
                        $pg_filters = isset($filter_data) ? array_filter((array)$filter_data) : array();
                        unset($pg_filters['order_status']); // Remove order_status since it's already in the URL path
                        // Prepare link filters (ensure page is not present so merging works correctly)
                        $pg_link_filters = $pg_filters;
                        unset($pg_link_filters['page']);
                        unset($pg_filters['page']); // Remove page so it doesn't override our pagination links
                        $per_page_val = isset($filter_data['per_page']) ? (int)$filter_data['per_page'] : 10;
                        if ($per_page_val < 1) { $per_page_val = 10; }
                        $allowed_per_page = array(10, 25, 50, 100);
                        $total_count_val = isset($total_count) ? (int)$total_count : 0;
                        $list_count = !empty($order_list) ? count($order_list) : 0;
                        $showing_from = $list_count > 0 ? (($current_page - 1) * $per_page_val) + 1 : 0;
                        $showing_to = $list_count > 0 ? min($total_count_val, $showing_from + $list_count - 1) : 0;
                        if ($showing_from < 0) { $showing_from = 0; }
                        ?>
                        <?php
                        $pg_params_for_perpage = $pg_filters;
                        unset($pg_params_for_perpage['per_page'], $pg_params_for_perpage['page'], $pg_params_for_perpage['order_status']);
                        $pg_params_str = http_build_query(array_filter($pg_params_for_perpage));
                        ?>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                           <span class="erp-pager-meta mb-0" id="erpPagerMeta">
                              <?php echo $list_count > 0 ? ('Showing ' . $showing_from . '–' . $showing_to . ' of ' . $total_count_val) : '0 records'; ?>
                           </span>
                           <span class="erp-pager-rows">
                              <span>Rows</span>
                              <select class="form-select form-select-sm no-select2" id="perPageSelect" style="width:auto;min-width:72px;" data-base="<?php echo htmlspecialchars(base_url($pagination_base), ENT_QUOTES); ?>" data-params="<?php echo htmlspecialchars($pg_params_str, ENT_QUOTES); ?>">
                                 <?php foreach ($allowed_per_page as $opt): ?>
                                    <option value="<?php echo $opt; ?>" <?php echo ($per_page_val == $opt) ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                                 <?php endforeach; ?>
                              </select>
                           </span>
                        </div>
                        <?php if (!empty($order_list) && $total_pages > 1): 
                           // Calculate sliding window for pagination (show ~10 pages at a time)
                           $window_size = 10;
                           $half_window = 4; // 4 on each side + current = 9, plus first/last = ~10 visible
                           
                           // Calculate start and end of the window
                           if ($current_page <= $half_window) {
                              $window_start = 1;
                              $window_end = min($window_size, $total_pages);
                           } elseif ($current_page > $total_pages - $half_window) {
                              $window_start = max(1, $total_pages - $window_size + 1);
                              $window_end = $total_pages;
                           } else {
                              $window_start = max(1, $current_page - $half_window);
                              $window_end = min($total_pages, $current_page + $half_window);
                           }
                           
                           // Ensure we don't go beyond total pages
                           $window_start = max(1, $window_start);
                           $window_end = min($total_pages, $window_end);
                        ?>
                           <nav aria-label="Page navigation" class="d-flex justify-content-center flex-grow-1">
                              <ul class="pagination mb-0 justify-content-center">
                                 <?php if ($current_page > 1): ?>
                                    <li class="page-item">
                                       <a class="page-link" href="<?php echo base_url($pagination_base . '?' . http_build_query(array_merge($pg_link_filters, array('page' => $current_page - 1)))); ?>" aria-label="Previous">&lsaquo;</a>
                                    </li>
                                 <?php else: ?>
                                    <li class="page-item disabled">
                                       <span class="page-link">&lsaquo;</span>
                                    </li>
                                 <?php endif; ?>

                                 <?php if ($window_start > 1): ?>
                                    <li class="page-item">
                                       <a class="page-link" href="<?php echo base_url($pagination_base . '?' . http_build_query(array_merge($pg_link_filters, array('page' => 1)))); ?>">1</a>
                                    </li>
                                    <?php if ($window_start > 2): ?>
                                       <li class="page-item disabled">
                                          <span class="page-link">...</span>
                                       </li>
                                    <?php endif; ?>
                                 <?php endif; ?>

                                 <?php for ($i = $window_start; $i <= $window_end; $i++): ?>
                                    <?php if ($i == $current_page): ?>
                                       <li class="page-item active">
                                          <span class="page-link"><?php echo $i; ?></span>
                                       </li>
                                    <?php else: ?>
                                       <li class="page-item">
                                          <a class="page-link" href="<?php echo base_url($pagination_base . '?' . http_build_query(array_merge($pg_link_filters, array('page' => $i)))); ?>"><?php echo $i; ?></a>
                                       </li>
                                    <?php endif; ?>
                                 <?php endfor; ?>

                                 <?php if ($window_end < $total_pages): ?>
                                    <?php if ($window_end < $total_pages - 1): ?>
                                       <li class="page-item disabled">
                                          <span class="page-link">...</span>
                                       </li>
                                    <?php endif; ?>
                                    <li class="page-item">
                                       <a class="page-link" href="<?php echo base_url($pagination_base . '?' . http_build_query(array_merge($pg_link_filters, array('page' => $total_pages)))); ?>"><?php echo $total_pages; ?></a>
                                    </li>
                                 <?php endif; ?>

                                 <?php if ($current_page < $total_pages): ?>
                                    <li class="page-item">
                                       <a class="page-link" href="<?php echo base_url($pagination_base . '?' . http_build_query(array_merge($pg_link_filters, array('page' => $current_page + 1)))); ?>" aria-label="Next">&rsaquo;</a>
                                    </li>
                                 <?php else: ?>
                                    <li class="page-item disabled">
                                       <span class="page-link">&rsaquo;</span>
                                    </li>
                                 <?php endif; ?>
                              </ul>
                           </nav>
                        <?php elseif (isset($pagination) && !empty($pagination)): ?>
                           <nav aria-label="Page navigation"><?php echo $pagination; ?></nav>
                        <?php else: ?>
                           <div></div>
                        <?php endif; ?>
                     </div>
                  </div>

                  <?php if ($is_pickup_flow): ?>
                     <?php if ($order_status == 'paid_pending_delivery'): ?>
                        <input type="submit" name="submit_orderc" class="submit_orderc" value="1" style="display:none;">
                        <?php echo form_close(); ?>
                     <?php endif; ?>
                  <?php elseif ($order_status == 'pending'): ?>
                     <input type="submit" name="submit_orderc" class="submit_orderc" value="1" style="display:none;">
                     <?php echo form_close(); ?>
                  <?php elseif ($order_status == 'processing'): ?>
                     <input type="submit" name="submit_orderc" class="submit_orderc" value="1" style="display:none;">
                     <?php echo form_close(); ?>
                  <?php elseif ($order_status == 'ready_for_shipment'): ?>
                     <input type="submit" name="submit_orderc" class="submit_orderc" value="1" style="display:none;">
                     <?php echo form_close(); ?>
                  <?php elseif ($order_status == 'out_for_delivery'): ?>
                     <input type="submit" name="submit_orderc" class="submit_orderc" value="1" style="display:none;">
                     <?php echo form_close(); ?>
                  <?php endif; ?>
               </div>
            <!-- </div>
         </div> -->
      </div>
   </div>
   <?php endif; /* deliver_later products tab vs orders list */ ?>
</div>

<!-- Hidden form for bulk shipping label download (must be outside other forms) -->
<form id="bulkDownloadShippingForm"
      method="post"
      action="<?php echo base_url('orders/bulk_download_shipping_labels'); ?>"
      target="_blank"
      style="display:none;">
   <input type="hidden"
          name="<?php echo $this->security->get_csrf_token_name(); ?>"
          value="<?php echo $this->security->get_csrf_hash(); ?>">
</form>

<!-- Bulk download progress modal -->
<div id="bulkDownloadProgressModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" style="background: rgba(0,0,0,0.6);">
   <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
         <div class="modal-body text-center py-5">
            <div class="mb-3">
               <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                  <span class="visually-hidden">Loading...</span>
               </div>
            </div>
            <h5 class="mb-2">Generating shipping labels...</h5>
            <p class="text-muted mb-3" id="bulkDownloadProgressText">0 / 0</p>
            <div class="progress" style="height: 8px;">
               <div id="bulkDownloadProgressBar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- 3rd Party Shipping Modal -->
<div class="modal fade" id="thirdPartyShippingModal" tabindex="-1" aria-labelledby="thirdPartyShippingModalLabel"  data-bs-backdrop="static"  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">

      <!-- Header -->
      <div class="modal-header">
        <h5 class="modal-title" id="thirdPartyShippingModalLabel">
          Bulk 3rd Party Shipping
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
          <label class="form-label fw-bold">Package Dimensions (Applies to ALL selected orders)</label>
          <div class="row g-2">
            <div class="col-6 col-md-3">
              <label class="form-label small text-muted">Length (cm)</label>
              <input type="number" id="pkgLength" class="form-control" min="0" step="0.01" value="42" placeholder="0">
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small text-muted">Breadth (cm)</label>
              <input type="number" id="pkgBreadth" class="form-control" min="0" step="0.01" value="30" placeholder="0">
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small text-muted">Height (cm)</label>
              <input type="number" id="pkgHeight" class="form-control" min="0" step="0.01"  value="17" placeholder="0">
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small text-muted">Weight (kg)</label>
              <input type="number" id="pkgWeight" class="form-control" min="0" step="0.01" value="5" placeholder="0">
            </div>
          </div>
        </div>
		
		 
        <div class="mb-3" id="velocityScheduleSection" style="display:none;">
          <label class="form-label fw-bold">Pickup Schedule (Velocity Only)</label>
          <div class="row g-2">
            <div class="col-md-4">
              <input type="date" id="scheduleDate"  class="form-control">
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

		<button type="button" class="btn btn-primary" id="saveThirdPartyBtn" disabled onclick="saveBulkThirdPartyShipping()">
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

<!-- Order Timeline Modal -->
<div class="modal fade" id="orderTimelineListModal" tabindex="-1" aria-labelledby="orderTimelineListModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="orderTimelineListModalLabel">Order Timeline</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body" id="orderTimelineListModalBody">
            <div class="text-center py-4"><i class="fa fa-spinner fa-spin fa-2x text-muted"></i></div>
         </div>
      </div>
   </div>
</div>

<!-- Hidden Print Area -->
<div id="print-area" style="display:none;"></div>

<script>
   $(document).ready(function() {
      // Per-page selector - use JS redirect to avoid nested form issues
      $('#perPageSelect').on('change', function() {
         var base = $(this).data('base');
         var params = $(this).data('params') || '';
         var perPage = $(this).val();
         var sep = base.indexOf('?') >= 0 ? '&' : '?';
         var q = params ? (params + '&') : '';
         q += 'per_page=' + perPage + '&page=1';
         window.location.href = base + sep + q;
      });

      // Date range picker
      if ($('input[name="daterange"]').length) {
         $('input[name="daterange"]').daterangepicker({
            opens: 'left',
            locale: {
               format: 'DD-MM-YYYY',
               cancelLabel: 'Clear'
            },
         }, function(start, end, label) {
            console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
         });
      }

      // Pickup flow (Store / Stall / School) - Mark Delivered with optional warehouse
      var pickupWarehouses = <?php echo json_encode(!empty($stock_warehouses) ? array_map(function ($w) {
         return array('id' => (int) $w['id'], 'name' => isset($w['warehouse_name']) ? (string) $w['warehouse_name'] : (isset($w['name']) ? (string) $w['name'] : ''));
      }, $stock_warehouses) : array()); ?>;
      $(document).on('click', '.btn-pickup-mark-delivered', function(e) {
         e.preventDefault();
         var $btn = $(this);
         var orderId = $btn.data('order-id');
         if (!orderId) return;

         var swalOpts = {
            title: 'Mark Order as Delivered?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, Mark Delivered',
            cancelButtonText: 'Cancel'
         };
         if (pickupWarehouses.length) {
            var optsHtml = pickupWarehouses.map(function (w) {
               return '<option value="' + w.id + '">' + $('<div>').text(w.name || ('#' + w.id)).html() + '</option>';
            }).join('');
            swalOpts.html = '<p class="mb-2 text-start">Confirm that order <strong>' + $('<div>').text(orderId).html() + '</strong> has been handed over.</p>' +
               '<label class="form-label text-start d-block fw-semibold">Warehouse (stock deduct)</label>' +
               '<select id="swalPickupWh" class="form-select">' + optsHtml + '</select>';
            swalOpts.focusConfirm = false;
            swalOpts.preConfirm = function () {
               var el = document.getElementById('swalPickupWh');
               return el ? (parseInt(el.value || '0', 10) || 0) : 0;
            };
         } else {
            swalOpts.text = 'Confirm that order ' + orderId + ' has been handed over / delivered.';
         }

         Swal.fire(swalOpts).then(function(result) {
            if (!result.isConfirmed) return;
            var warehouseId = (typeof result.value === 'number') ? result.value : 0;
            $btn.prop('disabled', true);
            $.ajax({
               url: '<?php echo base_url("orders/move_to_delivered_single"); ?>',
               type: 'POST',
               dataType: 'json',
               data: { order_unique_id: orderId, warehouse_id: warehouseId },
               success: function(res) {
                  if (res && String(res.status) === '200') {
                     Swal.fire({
                        icon: 'success',
                        title: 'Delivered',
                        text: res.message || 'Order marked as delivered.',
                        timer: 1400,
                        showConfirmButton: false
                     }).then(function() {
                        window.location.reload();
                     });
                  } else {
                     $btn.prop('disabled', false);
                     Swal.fire('Error', (res && res.message) ? res.message : 'Failed to mark order as delivered.', 'error');
                  }
               },
               error: function() {
                  $btn.prop('disabled', false);
                  Swal.fire('Error', 'Request failed while updating order status.', 'error');
               }
            });
         });
      });

      // Pickup flow - Undo Delivered
      $(document).on('click', '.btn-pickup-revert-delivered', function(e) {
         e.preventDefault();
         var $btn = $(this);
         var orderId = $btn.data('order-id');
         if (!orderId) return;
         Swal.fire({
            title: 'Undo Delivered?',
            text: 'Move order ' + orderId + ' back to Paid & Pending Delivery?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d97706',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, Undo Delivered',
            cancelButtonText: 'Cancel'
         }).then(function(result) {
            if (!result.isConfirmed) return;
            $btn.prop('disabled', true);
            $.ajax({
               url: '<?php echo base_url("orders/revert_delivered_single"); ?>',
               type: 'POST',
               dataType: 'json',
               data: { order_unique_id: orderId },
               success: function(res) {
                  if (res && String(res.status) === '200') {
                     Swal.fire({ icon: 'success', title: 'Reverted', text: res.message || 'Delivery reverted.', timer: 1400, showConfirmButton: false }).then(function() { window.location.reload(); });
                  } else {
                     $btn.prop('disabled', false);
                     Swal.fire('Error', (res && res.message) ? res.message : 'Failed to revert delivery.', 'error');
                  }
               },
               error: function() {
                  $btn.prop('disabled', false);
                  Swal.fire('Error', 'Request failed while reverting delivery.', 'error');
               }
            });
         });
      });

      // Pickup flow - Undo Payment
      $(document).on('click', '.btn-pickup-revert-payment', function(e) {
         e.preventDefault();
         var $btn = $(this);
         var orderId = $btn.data('order-id');
         if (!orderId) return;
         Swal.fire({
            title: 'Undo Payment?',
            text: 'Move order ' + orderId + ' back to Payment Pending?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d97706',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, Undo Payment',
            cancelButtonText: 'Cancel'
         }).then(function(result) {
            if (!result.isConfirmed) return;
            $btn.prop('disabled', true);
            $.ajax({
               url: '<?php echo base_url("orders/revert_payment_single"); ?>',
               type: 'POST',
               dataType: 'json',
               data: { order_unique_id: orderId },
               success: function(res) {
                  if (res && String(res.status) === '200') {
                     Swal.fire({ icon: 'success', title: 'Reverted', text: res.message || 'Payment reverted to pending.', timer: 1400, showConfirmButton: false }).then(function() { window.location.reload(); });
                  } else {
                     $btn.prop('disabled', false);
                     Swal.fire('Error', (res && res.message) ? res.message : 'Failed to revert payment.', 'error');
                  }
               },
               error: function() {
                  $btn.prop('disabled', false);
                  Swal.fire('Error', 'Request failed while reverting payment.', 'error');
               }
            });
         });
      });

      // Change Delivery Type modal + handler
      var cdtDefaultShipping = <?php echo json_encode(isset($default_shipping_charge) ? (float)$default_shipping_charge : 60.0); ?>;
      var cdtStatesList = <?php echo json_encode(isset($cdt_states) && is_array($cdt_states) ? $cdt_states : array()); ?>;
      var cdtCitiesUrl = <?php echo json_encode(base_url('orders/cdt_cities')); ?>;
      var cdtAddressesUrl = <?php echo json_encode(base_url('orders/cdt_customer_addresses')); ?>;
      var cdtSavedAddresses = [];

      if (!$('#changeDeliveryTypeModal').length) {
         var stateOptsHtml = '<option value="">Select state</option>';
         for (var si = 0; si < cdtStatesList.length; si++) {
            var st = cdtStatesList[si];
            var stId = st.id || st.state_id || '';
            var stName = st.name || st.state_name || '';
            if (!stName) continue;
            stateOptsHtml += '<option value="' + $('<div>').text(stName).html() + '" data-state-id="' + $('<div>').text(stId).html() + '">' + $('<div>').text(stName).html() + '</option>';
         }
         $('body').append(
            '<div class="modal fade" id="changeDeliveryTypeModal" tabindex="-1" aria-hidden="true">' +
               '<div class="modal-dialog modal-dialog-centered">' +
                  '<div class="modal-content">' +
                     '<div class="modal-header py-2">' +
                        '<h6 class="modal-title mb-0"><i class="fa fa-exchange-alt me-1"></i> Change Delivery Type — <span id="cdtOrderIdLabel"></span></h6>' +
                        '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>' +
                     '</div>' +
                     '<div class="modal-body">' +
                        '<input type="hidden" id="cdtOrderId">' +
                        '<input type="hidden" id="cdtUserId">' +
                        '<div class="mb-3">' +
                           '<label class="form-label fw-semibold small">Delivery Type <span class="text-danger">*</span></label>' +
                           '<select id="cdtDeliveryMode" class="form-select form-select-sm">' +
                              '<option value="home">Deliver at Home</option>' +
                              '<option value="school">Deliver at School</option>' +
                              '<option value="store">Collect at Store</option>' +
                              '<option value="stall">Collect at Stall</option>' +
                           '</select>' +
                        '</div>' +
                        '<div id="cdtHomeFields" style="display:none;">' +
                           '<div id="cdtSavedAddressesWrap" class="mb-2" style="display:none;">' +
                              '<label class="form-label fw-semibold small mb-1">Load Saved Address</label>' +
                              '<select id="cdtSavedAddressSelect" class="form-select form-select-sm"></select>' +
                           '</div>' +
                           '<div class="mb-2">' +
                              '<label class="form-label fw-semibold small">Delivery Charge (₹) <span class="text-danger">*</span></label>' +
                              '<input type="number" id="cdtDeliveryCharge" class="form-control form-control-sm" min="0" step="1" value="' + cdtDefaultShipping + '">' +
                           '</div>' +
                           '<div class="row g-2 mb-2">' +
                              '<div class="col-6"><label class="form-label small mb-1">Recipient Name</label><input type="text" id="cdtName" class="form-control form-control-sm"></div>' +
                              '<div class="col-6"><label class="form-label small mb-1">Phone</label><input type="text" id="cdtPhone" class="form-control form-control-sm"></div>' +
                           '</div>' +
                           '<div class="mb-2"><label class="form-label small mb-1">Address <span class="text-danger">*</span></label><textarea id="cdtAddress" class="form-control form-control-sm" rows="2" placeholder="House / Flat / Street"></textarea></div>' +
                           '<div class="row g-2 mb-2">' +
                              '<div class="col-4"><label class="form-label small mb-1">Pincode <span class="text-danger">*</span></label><input type="text" id="cdtPincode" class="form-control form-control-sm" maxlength="10"></div>' +
                              '<div class="col-4"><label class="form-label small mb-1">State <span class="text-danger">*</span></label><select id="cdtState" class="form-select form-select-sm">' + stateOptsHtml + '</select></div>' +
                              '<div class="col-4"><label class="form-label small mb-1">City <span class="text-danger">*</span></label><select id="cdtCity" class="form-select form-select-sm"><option value="">Select city</option></select></div>' +
                           '</div>' +
                           '<div class="mb-1"><label class="form-label small mb-1">Landmark (optional)</label><input type="text" id="cdtLandmark" class="form-control form-control-sm"></div>' +
                        '</div>' +
                     '</div>' +
                     '<div class="modal-footer py-2">' +
                        '<button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>' +
                        '<button type="button" class="btn btn-sm btn-primary" id="cdtSaveBtn">Save Delivery Type</button>' +
                     '</div>' +
                  '</div>' +
               '</div>' +
            '</div>'
         );
      }

      function cdtLoadCities(preferCity) {
         var $state = $('#cdtState');
         var $city = $('#cdtCity');
         var stateId = $state.find('option:selected').attr('data-state-id') || '';
         if (!stateId) {
            $city.html('<option value="">Select city</option>');
            return;
         }
         $city.html('<option value="">Loading cities...</option>');
         $.getJSON(cdtCitiesUrl, { state_id: stateId })
            .done(function(res) {
               var items = (res && Array.isArray(res.items)) ? res.items : [];
               var html = '<option value="">Select city</option>';
               var matched = false;
               var preferNorm = String(preferCity || '').trim().toLowerCase();
               for (var i = 0; i < items.length; i++) {
                  var cname = items[i].name || items[i].city_name || '';
                  if (!cname) continue;
                  var sel = (preferNorm && cname.toLowerCase() === preferNorm) ? ' selected' : '';
                  if (sel) matched = true;
                  html += '<option value="' + $('<div>').text(cname).html() + '"' + sel + '>' + $('<div>').text(cname).html() + '</option>';
               }
               if (preferCity && !matched) {
                  html += '<option value="' + $('<div>').text(preferCity).html() + '" selected>' + $('<div>').text(preferCity).html() + '</option>';
               }
               $city.html(html);
            })
            .fail(function() {
               $city.html('<option value="">Select city</option>');
            });
      }

      function cdtSelectStateByName(stateName, preferCity) {
         var $state = $('#cdtState');
         var target = String(stateName || '').trim().toLowerCase();
         var found = false;
         $state.find('option').each(function() {
            if ($(this).val().toLowerCase() === target && target !== '') {
               $state.val($(this).val());
               found = true;
               return false;
            }
         });
         if (!found) $state.val('');
         cdtLoadCities(preferCity || '');
      }

      function cdtLoadSavedAddresses(userId, orderUniqueId, phone) {
         cdtSavedAddresses = [];
         $('#cdtSavedAddressesWrap').hide();
         $('#cdtSavedAddressSelect').html('');
         var uid = parseInt(userId, 10) || 0;
         var oid = String(orderUniqueId || '').trim();
         var ph = String(phone || '').trim();
         if (uid <= 0 && !oid && !ph) return;
         $.getJSON(cdtAddressesUrl, { user_id: uid, order_unique_id: oid, phone: ph })
            .done(function(res) {
               var items = (res && Array.isArray(res.items)) ? res.items : [];
               if (!items.length) return;
               cdtSavedAddresses = items;
               var html = '<option value="">-- Select an existing address --</option>';
               for (var i = 0; i < items.length; i++) {
                  var a = items[i];
                  var parts = [a.name, a.address, a.city, a.state, a.pincode].filter(Boolean);
                  html += '<option value="' + i + '">' + $('<div>').text(parts.join(', ')).html() + '</option>';
               }
               $('#cdtSavedAddressSelect').html(html);
               $('#cdtSavedAddressesWrap').show();
            });
      }

      function toggleCdtHomeFields() {
         var isHome = $('#cdtDeliveryMode').val() === 'home';
         $('#cdtHomeFields').toggle(isHome);
         if (isHome) {
            cdtLoadSavedAddresses($('#cdtUserId').val(), $('#cdtOrderId').val(), $('#cdtPhone').val());
         }
      }
      $(document).on('change', '#cdtDeliveryMode', toggleCdtHomeFields);
      $(document).on('change', '#cdtState', function() { cdtLoadCities(''); });
      $(document).on('change', '#cdtSavedAddressSelect', function() {
         var idx = parseInt($(this).val(), 10);
         if (isNaN(idx) || !cdtSavedAddresses[idx]) return;
         var a = cdtSavedAddresses[idx];
         if (a.name) $('#cdtName').val(a.name);
         if (a.mobile_no) $('#cdtPhone').val(a.mobile_no);
         $('#cdtAddress').val(a.address || '');
         $('#cdtPincode').val(a.pincode || '');
         $('#cdtLandmark').val(a.landmark || '');
         cdtSelectStateByName(a.state || '', a.city || '');
      });

      $(document).on('click', '.btn-change-delivery', function() {
         var $btn = $(this);
         var oid = $btn.data('order-id') || '';
         var uid = parseInt($btn.data('user-id'), 10) || 0;
         var cur = String($btn.data('current-delivery') || 'home').toLowerCase();
         if (cur === 'at_stall' || cur === 'at-stall') cur = 'stall';
         if (['home', 'school', 'store', 'stall'].indexOf(cur) === -1) cur = 'home';
         $('#cdtOrderId').val(oid);
         $('#cdtUserId').val(uid);
         $('#cdtOrderIdLabel').text(oid);
         $('#cdtDeliveryMode').val(cur);
         $('#cdtDeliveryCharge').val(cdtDefaultShipping);
         $('#cdtName').val($btn.data('customer-name') || '');
         $('#cdtPhone').val($btn.data('customer-phone') || '');
         $('#cdtAddress').val('');
         $('#cdtPincode').val('');
         $('#cdtLandmark').val('');
         cdtSelectStateByName('Maharashtra', '');
         toggleCdtHomeFields();
         var modalEl = document.getElementById('changeDeliveryTypeModal');
         if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
         } else {
            $('#changeDeliveryTypeModal').modal('show');
         }
      });

      $(document).on('click', '#cdtSaveBtn', function() {
         var $btn = $(this);
         var mode = $('#cdtDeliveryMode').val();
         if (mode === 'home') {
            if (!$('#cdtAddress').val().trim() || !$('#cdtCity').val().trim() || !$('#cdtState').val().trim() || !$('#cdtPincode').val().trim()) {
               Swal.fire('Missing Address', 'Please enter Address, Pincode, City, and State for Home delivery.', 'warning');
               return;
            }
         }
         $btn.prop('disabled', true).text('Saving...');
         $.ajax({
            url: '<?php echo base_url("orders/change_delivery_type"); ?>',
            type: 'POST',
            dataType: 'json',
            data: {
               order_unique_id: $('#cdtOrderId').val(),
               delivery_mode: mode,
               delivery_charge: $('#cdtDeliveryCharge').val(),
               name: $('#cdtName').val(),
               mobile_no: $('#cdtPhone').val(),
               address: $('#cdtAddress').val(),
               pincode: $('#cdtPincode').val(),
               city: $('#cdtCity').val(),
               state: $('#cdtState').val(),
               landmark: $('#cdtLandmark').val()
            },
            success: function(res) {
               $btn.prop('disabled', false).text('Save Delivery Type');
               if (res && String(res.status) === '200') {
                  Swal.fire({ icon: 'success', title: 'Updated', text: res.message || 'Delivery type updated.', timer: 1400, showConfirmButton: false }).then(function() { window.location.reload(); });
               } else {
                  Swal.fire('Error', (res && res.message) ? res.message : 'Failed to update delivery type.', 'error');
               }
            },
            error: function() {
               $btn.prop('disabled', false).text('Save Delivery Type');
               Swal.fire('Error', 'Request failed while updating delivery type.', 'error');
            }
         });
      });

      // Edit Order Address modal (for Home delivery orders, including paid orders)
      var eoaGetAddressUrl = <?php echo json_encode(base_url('orders/get_order_address')); ?>;
      var eoaUpdateAddressUrl = <?php echo json_encode(base_url('orders/update_order_address')); ?>;
      var eoaSavedAddresses = [];

      if (!$('#editOrderAddressModal').length) {
         var eoaStateOptsHtml = '<option value="">Select state</option>';
         for (var esi = 0; esi < cdtStatesList.length; esi++) {
            var est = cdtStatesList[esi];
            var estId = est.id || est.state_id || '';
            var estName = est.name || est.state_name || '';
            if (!estName) continue;
            eoaStateOptsHtml += '<option value="' + $('<div>').text(estName).html() + '" data-state-id="' + $('<div>').text(estId).html() + '">' + $('<div>').text(estName).html() + '</option>';
         }
         $('body').append(
            '<div class="modal fade" id="editOrderAddressModal" tabindex="-1" aria-hidden="true">' +
               '<div class="modal-dialog modal-dialog-centered">' +
                  '<div class="modal-content">' +
                     '<div class="modal-header py-2">' +
                        '<h6 class="modal-title mb-0"><i class="fa fa-map-marker-alt me-1"></i> Edit Shipping Address — <span id="eoaOrderIdLabel"></span></h6>' +
                        '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>' +
                     '</div>' +
                     '<div class="modal-body">' +
                        '<input type="hidden" id="eoaOrderId">' +
                        '<input type="hidden" id="eoaUserId">' +
                        '<div id="eoaSavedAddressesWrap" class="mb-2" style="display:none;">' +
                           '<label class="form-label fw-semibold small mb-1">Load Saved Address</label>' +
                           '<select id="eoaSavedAddressSelect" class="form-select form-select-sm"></select>' +
                        '</div>' +
                        '<div class="row g-2 mb-2">' +
                           '<div class="col-6"><label class="form-label small mb-1">Recipient Name</label><input type="text" id="eoaName" class="form-control form-control-sm"></div>' +
                           '<div class="col-6"><label class="form-label small mb-1">Phone</label><input type="text" id="eoaPhone" class="form-control form-control-sm"></div>' +
                        '</div>' +
                        '<div class="mb-2"><label class="form-label small mb-1">Address <span class="text-danger">*</span></label><textarea id="eoaAddress" class="form-control form-control-sm" rows="2" placeholder="House / Flat / Street"></textarea></div>' +
                        '<div class="row g-2 mb-2">' +
                           '<div class="col-4"><label class="form-label small mb-1">Pincode <span class="text-danger">*</span></label><input type="text" id="eoaPincode" class="form-control form-control-sm" maxlength="10"></div>' +
                           '<div class="col-4"><label class="form-label small mb-1">State <span class="text-danger">*</span></label><select id="eoaState" class="form-select form-select-sm">' + eoaStateOptsHtml + '</select></div>' +
                           '<div class="col-4"><label class="form-label small mb-1">City <span class="text-danger">*</span></label><select id="eoaCity" class="form-select form-select-sm"><option value="">Select city</option></select></div>' +
                        '</div>' +
                        '<div class="mb-1"><label class="form-label small mb-1">Landmark (optional)</label><input type="text" id="eoaLandmark" class="form-control form-control-sm"></div>' +
                     '</div>' +
                     '<div class="modal-footer py-2">' +
                        '<button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>' +
                        '<button type="button" class="btn btn-sm btn-primary" id="eoaSaveBtn">Save Address</button>' +
                     '</div>' +
                  '</div>' +
               '</div>' +
            '</div>'
         );
      }

      function eoaLoadCities(stateId, preselectCity) {
         var $city = $('#eoaCity');
         if (!stateId) {
            $city.html('<option value="">Select city</option>');
            if (preselectCity) {
               $city.append($('<option>').val(preselectCity).text(preselectCity)).val(preselectCity);
            }
            return;
         }
         $city.html('<option value="">Loading cities...</option>');
         $.getJSON(cdtCitiesUrl, { state_id: stateId }).done(function(res) {
            var items = (res && res.items) ? res.items : [];
            $city.html('<option value="">Select city</option>');
            var matched = '';
            var target = String(preselectCity || '').trim().toLowerCase();
            for (var i = 0; i < items.length; i++) {
               var cname = items[i].name || items[i].city_name || '';
               if (!cname) continue;
               $city.append($('<option>').val(cname).text(cname));
               if (target && cname.toLowerCase() === target) matched = cname;
            }
            if (matched) {
               $city.val(matched);
            } else if (preselectCity) {
               $city.append($('<option>').val(preselectCity).text(preselectCity)).val(preselectCity);
            }
         }).fail(function() {
            $city.html('<option value="">Select city</option>');
            if (preselectCity) {
               $city.append($('<option>').val(preselectCity).text(preselectCity)).val(preselectCity);
            }
         });
      }

      function eoaSelectStateByName(stateName, preselectCity) {
         var $state = $('#eoaState');
         var target = String(stateName || '').trim().toLowerCase();
         var foundVal = '';
         var foundId = '';
         $state.find('option').each(function() {
            var v = String($(this).val() || '');
            if (target && v.toLowerCase() === target) {
               foundVal = v;
               foundId = $(this).data('state-id') || '';
               return false;
            }
         });
         if (!foundVal && stateName) {
            $state.append($('<option>').val(stateName).text(stateName));
            foundVal = stateName;
         }
         $state.val(foundVal);
         eoaLoadCities(foundId, preselectCity);
      }

      $(document).on('change', '#eoaState', function() {
         var stId = $(this).find('option:selected').data('state-id') || '';
         eoaLoadCities(stId, '');
      });

      $(document).on('change', '#eoaSavedAddressSelect', function() {
         var idx = parseInt($(this).val(), 10);
         if (isNaN(idx) || !eoaSavedAddresses[idx]) return;
         var a = eoaSavedAddresses[idx];
         if (a.name) $('#eoaName').val(a.name);
         if (a.mobile_no) $('#eoaPhone').val(a.mobile_no);
         $('#eoaAddress').val(a.address || '');
         $('#eoaPincode').val(a.pincode || '');
         $('#eoaLandmark').val(a.landmark || '');
         eoaSelectStateByName(a.state || '', a.city || '');
      });

      $(document).on('click', '.btn-edit-order-address', function() {
         var $btn = $(this);
         var oid = $btn.data('order-id') || '';
         var uid = parseInt($btn.data('user-id'), 10) || 0;
         var phone = $btn.data('customer-phone') || '';

         $('#eoaOrderId').val(oid);
         $('#eoaUserId').val(uid);
         $('#eoaOrderIdLabel').text(oid);
         $('#eoaName').val($btn.data('customer-name') || '');
         $('#eoaPhone').val(phone);
         $('#eoaAddress').val('');
         $('#eoaPincode').val('');
         $('#eoaLandmark').val('');
         $('#eoaSavedAddressesWrap').hide();
         eoaSavedAddresses = [];

         var modalEl = document.getElementById('editOrderAddressModal');
         if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
         } else {
            $('#editOrderAddressModal').modal('show');
         }

         // Fetch current order shipping address
         $.getJSON(eoaGetAddressUrl, { order_unique_id: oid }).done(function(res) {
            if (res && String(res.status) === '200' && res.address) {
               var a = res.address;
               if (a.name) $('#eoaName').val(a.name);
               if (a.mobile_no) $('#eoaPhone').val(a.mobile_no);
               $('#eoaAddress').val(a.address || '');
               $('#eoaPincode').val(a.pincode || '');
               $('#eoaLandmark').val(a.landmark || '');
               eoaSelectStateByName(a.state || 'Maharashtra', a.city || '');
            } else {
               eoaSelectStateByName('Maharashtra', '');
            }
         }).fail(function() {
            eoaSelectStateByName('Maharashtra', '');
         });

         // Load saved customer addresses
         $.getJSON(cdtAddressesUrl, { user_id: uid, order_unique_id: oid, phone: phone }).done(function(res) {
            eoaSavedAddresses = (res && res.items) ? res.items : [];
            if (eoaSavedAddresses.length > 0) {
               var $sel = $('#eoaSavedAddressSelect').html('<option value="">— Select a saved address —</option>');
               for (var i = 0; i < eoaSavedAddresses.length; i++) {
                  var sa = eoaSavedAddresses[i];
                  var lbl = [sa.address, sa.city, sa.state, sa.pincode].filter(Boolean).join(', ');
                  $sel.append($('<option>').val(i).text(lbl));
               }
               $('#eoaSavedAddressesWrap').show();
            }
         });
      });

      $(document).on('click', '#eoaSaveBtn', function() {
         var $btn = $(this);
         if (!$('#eoaAddress').val().trim() || !$('#eoaCity').val().trim() || !$('#eoaState').val().trim() || !$('#eoaPincode').val().trim()) {
            Swal.fire('Missing Address', 'Please enter Address, Pincode, City, and State.', 'warning');
            return;
         }
         $btn.prop('disabled', true).text('Saving...');
         $.ajax({
            url: eoaUpdateAddressUrl,
            type: 'POST',
            dataType: 'json',
            data: {
               order_unique_id: $('#eoaOrderId').val(),
               name: $('#eoaName').val(),
               mobile_no: $('#eoaPhone').val(),
               address: $('#eoaAddress').val(),
               pincode: $('#eoaPincode').val(),
               city: $('#eoaCity').val(),
               state: $('#eoaState').val(),
               landmark: $('#eoaLandmark').val()
            },
            success: function(res) {
               $btn.prop('disabled', false).text('Save Address');
               if (res && String(res.status) === '200') {
                  Swal.fire({ icon: 'success', title: 'Updated', text: res.message || 'Shipping address updated.', timer: 1400, showConfirmButton: false }).then(function() { window.location.reload(); });
               } else {
                  Swal.fire('Error', (res && res.message) ? res.message : 'Failed to update address.', 'error');
               }
            },
            error: function() {
               $btn.prop('disabled', false).text('Save Address');
               Swal.fire('Error', 'Request failed while updating address.', 'error');
            }
         });
      });

      // Bulk Change Delivery Type modal (School, Store, Stall only — cannot bulk switch to Home)
      var bcdUrl = <?php echo json_encode(base_url('orders/bulk_change_delivery_type')); ?>;
      if (!$('#bulkChangeDeliveryModal').length) {
         $('body').append(
            '<div class="modal fade" id="bulkChangeDeliveryModal" tabindex="-1" aria-hidden="true">' +
               '<div class="modal-dialog modal-dialog-centered modal-sm">' +
                  '<div class="modal-content">' +
                     '<div class="modal-header py-2">' +
                        '<h6 class="modal-title mb-0"><i class="fa fa-exchange-alt me-1"></i> Bulk Change Delivery Type</h6>' +
                        '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>' +
                     '</div>' +
                     '<div class="modal-body">' +
                        '<p class="small text-muted mb-2">Update delivery type for <strong id="bcdCountLabel">0</strong> selected order(s):</p>' +
                        '<div class="mb-2">' +
                           '<label class="form-label fw-semibold small">New Delivery Type <span class="text-danger">*</span></label>' +
                           '<select id="bcdDeliveryMode" class="form-select form-select-sm">' +
                              '<option value="">— Select delivery type —</option>' +
                              '<option value="school">Deliver at School</option>' +
                              '<option value="store">Collect at Store</option>' +
                              '<option value="stall">Collect at Stall</option>' +
                           '</select>' +
                        '</div>' +
                        '<p class="small text-muted mb-0" style="font-size:11px;">Note: Bulk switching to Home delivery is disabled because each Home order requires a shipping address.</p>' +
                     '</div>' +
                     '<div class="modal-footer py-2">' +
                        '<button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>' +
                        '<button type="button" class="btn btn-sm btn-primary" id="bcdSaveBtn">Update Orders</button>' +
                     '</div>' +
                  '</div>' +
               '</div>' +
            '</div>'
         );
      }

      $(document).on('click', '#btn_bulk_change_delivery', function() {
         var ids = [];
         $('tr.item_holder:visible input[name="order_id[]"]:not(:disabled):checked').each(function() {
            ids.push($(this).val());
         });
         if (!ids.length) {
            Swal.fire('No Orders Selected', 'Please select at least one order.', 'warning');
            return;
         }
         $('#bcdCountLabel').text(ids.length);
         $('#bcdDeliveryMode').val('');
         var modalEl = document.getElementById('bulkChangeDeliveryModal');
         if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
         } else {
            $('#bulkChangeDeliveryModal').modal('show');
         }
      });

      $(document).on('click', '#bcdSaveBtn', function() {
         var $btn = $(this);
         var mode = $('#bcdDeliveryMode').val();
         if (!mode || ['school', 'store', 'stall'].indexOf(mode) === -1) {
            Swal.fire('Select Delivery Type', 'Please choose School, Store, or Stall.', 'warning');
            return;
         }
         var ids = [];
         $('tr.item_holder:visible input[name="order_id[]"]:not(:disabled):checked').each(function() {
            ids.push($(this).val());
         });
         if (!ids.length) {
            Swal.fire('No Orders Selected', 'Please select at least one order.', 'warning');
            return;
         }
         $btn.prop('disabled', true).text('Updating...');
         $.ajax({
            url: bcdUrl,
            type: 'POST',
            dataType: 'json',
            data: {
               order_ids: ids,
               delivery_mode: mode
            },
            success: function(res) {
               $btn.prop('disabled', false).text('Update Orders');
               if (res && String(res.status) === '200') {
                  Swal.fire({ icon: 'success', title: 'Updated', text: res.message || 'Delivery types updated.', timer: 1600, showConfirmButton: false }).then(function() { window.location.reload(); });
               } else {
                  Swal.fire('Error', (res && res.message) ? res.message : 'Failed to update delivery types.', 'error');
               }
            },
            error: function() {
               $btn.prop('disabled', false).text('Update Orders');
               Swal.fire('Error', 'Request failed while updating delivery types.', 'error');
            }
         });
      });

      // Order Timeline button - load timeline via AJAX and show modal
      $('.btn-timeline').on('click', function() {
         var orderId = $(this).data('order-id');
         var $modal = $('#orderTimelineListModal');
         var $body = $('#orderTimelineListModalBody');
         $body.html('<div class="text-center py-4"><i class="fa fa-spinner fa-spin fa-2x text-muted"></i></div>');
         $modal.find('.modal-title').text('Order Timeline - ' + orderId);
         if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var modal = new bootstrap.Modal($modal[0]);
            modal.show();
         } else {
            $modal.modal('show');
         }
         $.get('<?php echo base_url("orders/get_order_timeline/"); ?>' + encodeURIComponent(orderId))
            .done(function(html) {
               $body.html(html);
            })
            .fail(function() {
               $body.html('<p class="text-danger">Failed to load timeline.</p>');
            });
      });

      // Print Label button - open print page in new window (avoids AJAX/popup layout issues)
      $(document).on('click', '.btn-print', function() {
         var orderId = $(this).data('order-id');
         if (!orderId) return;
         var printUrl = '<?php echo base_url("orders/print_label/"); ?>' + encodeURIComponent(orderId);
         window.open(printUrl, 'PrintLabel_' + orderId, 'width=800,height=600,scrollbars=yes,resizable=yes');
      });

      // Check all checkbox
      $("#checkAll_order").click(function() {
         $('.order_id').not(this).prop('checked', this.checked);
         getCount();
      });

      // Update button visibility on checkbox change
      $('.order_id').on('change', function() {
         getCount();
      });

      // Move to Ready Shipment button click
      $("#btn_process").click(function(e) {
         e.preventDefault();
         $('tr.item_holder:hidden input[name="order_id[]"]').prop('checked', false);
         var selectedCount = $('tr.item_holder:visible input[name="order_id[]"]:checked').length;
         var $btn = $(this);

         // Don't proceed if button is disabled or no orders selected
         if ($btn.prop('disabled') || selectedCount === 0) {
            return false;
         }

         $btn.prop('disabled', true).html('Please wait...<i class="fa fa-spinner fa-spin" aria-hidden="true"></i>');

         Swal.fire({
            title: 'Are you sure?',
            text: "You are about to move " + selectedCount + " order(s) to Ready Shipment. Are you sure you want to proceed?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes',
            cancelButtonText: 'Cancel'
         }).then((result) => {
            if (result.isConfirmed) {
               // Submit form
               document.getElementsByClassName("submit_orderc")[0].click();
            } else {
               $btn.prop('disabled', false).html('Move to Ready Shipment (<span class="total_orders">' + selectedCount + '</span>)');
               Swal.close();
            }
         });
      });

      // Move to Out for Delivery button click
      $("#btn_out_for_delivery").click(function(e) {
         e.preventDefault();
         $('tr.item_holder:hidden input[name="order_id[]"]').prop('checked', false);
         var selectedCount = $('tr.item_holder:visible input[name="order_id[]"]:checked').length;
         var $btn = $(this);

         // Don't proceed if button is disabled or no orders selected
         if ($btn.prop('disabled') || selectedCount === 0) {
            return false;
         }

         $btn.prop('disabled', true).html('Please wait...<i class="fa fa-spinner fa-spin" aria-hidden="true"></i>');

         Swal.fire({
            title: 'Are you sure?',
            text: "You are about to move " + selectedCount + " order(s) to Out for Delivery. Are you sure you want to proceed?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes',
            cancelButtonText: 'Cancel'
         }).then((result) => {
            if (result.isConfirmed) {
               // Submit form
               document.getElementsByClassName("submit_orderc")[0].click();
            } else {
               $btn.prop('disabled', false).html('Move to Out for Delivery (<span class="total_orders">' + selectedCount + '</span>)');
               Swal.close();
            }
         });
      });

      // Move to Delivered button click
      $("#btn_delivered").click(function(e) {
         e.preventDefault();
         $('tr.item_holder:hidden input[name="order_id[]"]').prop('checked', false);
         var selectedCount = $('tr.item_holder:visible input[name="order_id[]"]:checked').length;
         var $btn = $(this);

         // Don't proceed if button is disabled or no orders selected
         if ($btn.prop('disabled') || selectedCount === 0) {
            return false;
         }

         $btn.prop('disabled', true).html('Please wait...<i class="fa fa-spinner fa-spin" aria-hidden="true"></i>');

         Swal.fire({
            title: 'Are you sure?',
            text: "You are about to move " + selectedCount + " order(s) to Delivered. Are you sure you want to proceed?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes',
            cancelButtonText: 'Cancel'
         }).then((result) => {
            if (result.isConfirmed) {
               // Submit form
               document.getElementsByClassName("submit_orderc")[0].click();
            } else {
               $btn.prop('disabled', false).html('Move to Delivered (<span class="total_orders">' + selectedCount + '</span>)');
               Swal.close();
            }
         });
      });
   });

   function getCount() {
      if (typeof updateSelectedCount === 'function') {
         updateSelectedCount();
      }
   }


	 $('.add-ajax-redirect-form').submit(function(e) {
        e.preventDefault();
        $(".loader").show();
        $('.btn_verify').attr("disabled", true)
        $('.btn_verify').html('<i class="fa fa-spinner fa-spin" aria-hidden="true" style="font-size: 14px;color: #fff;"></i> Processing');
        var url = $(this).attr('action');
        var form = $('.add-ajax-redirect-form')[0];

        // FormData object
        var data = new FormData(form);

            $.ajax({
            type: 'POST',
            url: url,
            async: true,
            dataType: 'json',
            data: data,
            processData: false,
            contentType: false,
            success: function(res) {
            if (res.status == '200') {
                 $(".loader").fadeOut("slow");
                 if (res.challan_url) {
                    var dlLink = document.createElement('a');
                    dlLink.href = res.challan_url;
                    dlLink.target = '_blank';
                    dlLink.download = '';
                    document.body.appendChild(dlLink);
                    dlLink.click();
                    document.body.removeChild(dlLink);
                    Swal.fire({
                       title: "Success!",
                       text: res.message,
                       icon: "success",
                       showCancelButton: true,
                       confirmButtonText: '<i class="fa fa-file-pdf-o me-1"></i> Download Delivery Challan',
                       cancelButtonText: 'Done',
                       customClass: {
                          confirmButton: "btn btn-primary",
                          cancelButton: "btn btn-outline-secondary ms-2"
                       },
                       buttonsStyling: !1
                    }).then(function(r) {
                       if (r.isConfirmed) {
                          window.open(res.challan_url, '_blank');
                       }
                       location.reload();
                    });
                 } else {
                    Swal.fire({
                       title: "Success!",
                       text:  res.message,
                       icon: "success",
                       customClass: {
                          confirmButton: "btn btn-primary"
                       },
                       buttonsStyling: !1
                    }).then(() => { location.reload()});
                 }
            }
            else{
				if (res.errors && typeof res.errors === 'object') {
					$.each(res.errors, function(key, value){
						$('[name="'+key+'"]').addClass('is-invalid');
						$('[name="'+key+'"]').next().html(value);
						if(value == ""){
							$('[name="'+key+'"]').removeClass('is-invalid');
							$('[name="'+key+'"]').addClass('is-valid');
						}
					});
				}
				$(".loader").fadeOut("slow");
				$('.btn_verify').html('<i class="fa fa-save"></i>  Save');
				$('.btn_verify').attr("disabled", false);
				var t = $('input[name="order_id[]"]:checked').length;
            $('#btn_process').html('Move to Ready Shipment (<span class="total_orders">'+t+'</span>)');
				$("#btn_process").prop('disabled', false);
				Swal.fire({
					title: "Allocation failed",
               text: res.message || "Orders could not be moved to ready shipment. Please try again or contact support.",
					icon: "error",
					customClass: { confirmButton: "btn btn-primary" },
					buttonsStyling: false
				});
          }
         },
			error: function(xhr, status, err) {
				$(".loader").fadeOut("slow");
				$('.btn_verify').html('<i class="fa fa-save"></i>  Save');
				$('.btn_verify').attr("disabled", false);
				var t = $('input[name="order_id[]"]:checked').length;
            $('#btn_process').html('Move to Ready Shipment (<span class="total_orders">'+t+'</span>)');
				$("#btn_process").prop('disabled', false);
				Swal.fire({
					title: "Allocation failed",
					text: "Request failed. Please check your connection and try again.",
					icon: "error",
					customClass: { confirmButton: "btn btn-primary" },
					buttonsStyling: false
				});
			}
        });
        return false;
    });
</script>



<script>
$(document).ready(function(){

    /* =========================================
       CHECKBOX HANDLING
    ========================================= */

    $("#checkAll_order").on('change', function(){
        var isChecked = $(this).prop("checked");
        $("tr.item_holder:visible input[name='order_id[]']:not(:disabled)").prop("checked", isChecked);
        $("tr.item_holder:hidden input[name='order_id[]']").prop("checked", false);
        updateSelectedCount();
    });

    $(document).on('change', '.order_id', function(){
        updateSelectedCount();
    });

    function updateSelectedCount(){
        var count = $('tr.item_holder:visible input[name="order_id[]"]:not(:disabled):checked').length;
        var totalVisible = $('tr.item_holder:visible input[name="order_id[]"]:not(:disabled)').length;
        $(".total_orders").html(count);

        var enable = count > 0;

        $("#btn_process").prop('disabled', !enable);
        $("#btn_bulk_self_delivery").prop('disabled', !enable);
        $("#btn_bulk_3rd_party").prop('disabled', !enable);
        $("#btn_bulk_cancel").prop('disabled', !enable);
        $("#btn_out_for_delivery").prop('disabled', !enable);
        $("#btn_delivered").prop('disabled', !enable);
        $("#btn_bulk_download_labels").prop('disabled', !enable);
        $("#btn_bulk_print_labels").prop('disabled', !enable);
        $("#btn_bulk_change_delivery").prop('disabled', !enable);

        if (totalVisible > 0 && count === totalVisible) {
            $("#checkAll_order").prop('checked', true);
        } else {
            $("#checkAll_order").prop('checked', false);
        }
    }

    /* =========================================
       DIRECT AWB EDITING (SELF DELIVERY)
    ========================================= */
    $(document).on('click', '.btn-edit-awb', function(e) {
        e.preventDefault();
        var $btn = $(this);
        var orderUniqueId = $btn.data('order-unique-id');
        var courierId = $btn.data('courier-id');
        var existingAwb = $btn.data('awb') || '';

        Swal.fire({
            title: 'Update AWB Number',
            input: 'text',
            inputLabel: 'AWB / Tracking Number:',
            inputValue: existingAwb,
            placeholder: 'e.g. 123456789012',
            showCancelButton: true,
            confirmButtonText: 'Save',
            cancelButtonText: 'Cancel',
            customClass: {
                confirmButton: 'btn btn-primary me-2',
                cancelButton: 'btn btn-outline-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                var awbNo = result.value.trim();
                
                Swal.fire({
                    title: 'Saving...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '<?php echo base_url("orders/save_order_courier_awb"); ?>',
                    type: 'POST',
                    data: {
                        order_unique_id: orderUniqueId,
                        erp_courier_id: courierId,
                        awb_no: awbNo,
                        '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == '200') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Saved!',
                                text: 'AWB number updated successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Failed',
                                text: response.message || 'Failed to save AWB.',
                                customClass: { confirmButton: 'btn btn-primary' },
                                buttonsStyling: false
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Request failed. Please try again.',
                            customClass: { confirmButton: 'btn btn-primary' },
                            buttonsStyling: false
                        });
                    }
                });
            }
        });
    });


    /* =========================================
       BULK SELF DELIVERY
    ========================================= */

    $("#btn_bulk_self_delivery").on('click', function(){

        var orderIds = getSelectedOrders();
        if(orderIds.length === 0) return;

        var warehouseId = $('#stock_deduct_warehouse_id').length ? ($('#stock_deduct_warehouse_id').val() || '') : '';
        if ($('#stock_deduct_warehouse_id').length && !warehouseId) {
            Swal.fire('Warehouse required', 'Select a warehouse to deduct stock before processing.', 'warning');
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: "Assign Self Delivery to " + orderIds.length + " order(s)?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, assign'
        }).then(function(result){

            if(!result.isConfirmed) return;

            $.ajax({
                url: '<?php echo site_url("orders/bulk_set_shipper"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    order_ids: orderIds,
                    courier: 'manual',
                    warehouse_id: warehouseId
                }
            }).done(function(res){

                if(res.status === '200'){
                    Swal.fire('Success', res.message, 'success')
                        .then(()=> location.reload());
                }else{
                    Swal.fire('Error', res.message || 'Failed', 'error');
                }

            });

        });

    });

    /* =========================================
       BULK CANCEL ORDERS (PENDING)
    ========================================= */
    $("#btn_bulk_cancel").on('click', function(){
        var orderIds = getSelectedOrders();
        if(orderIds.length === 0) return;

        Swal.fire({
            title: 'Cancel ' + orderIds.length + ' Order(s)?',
            text: 'Please provide a cancellation remark / reason for these orders:',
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
            confirmButtonText: 'Yes, Cancel ' + orderIds.length + ' Order(s)',
            cancelButtonText: 'Keep Orders',
            inputValidator: function(value) {
                if (!value || !value.trim()) {
                    return 'Cancellation remark is required!';
                }
            }
        }).then(function(result){
            if(!result.isConfirmed) return;
            var remark = (result.value || '').trim();
            if(!remark) return;

            var $btn = $("#btn_bulk_cancel");
            var originalHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Cancelling...');

            $.ajax({
                url: '<?php echo site_url("orders/bulk_cancel_orders"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    order_ids: orderIds,
                    remark: remark
                }
            }).done(function(res){
                if(res.status === '200' || res.status === 200){
                    Swal.fire({
                        title: 'Cancelled!',
                        text: res.message || 'Orders have been cancelled successfully.',
                        icon: 'success'
                    }).then(function(){
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: res.message || 'Failed to cancel orders.',
                        icon: 'error'
                    });
                    $btn.prop('disabled', false).html(originalHtml);
                }
            }).fail(function(){
                Swal.fire({
                    title: 'Error',
                    text: 'Request failed. Please try again.',
                    icon: 'error'
                });
                $btn.prop('disabled', false).html(originalHtml);
            });
        });
    });


    /* =========================================
       BULK 3RD PARTY MODAL
    ========================================= */

    $("#btn_bulk_3rd_party").on('click', function(){

        if(getSelectedOrders().length === 0) return;

        var modal = new bootstrap.Modal(document.getElementById('thirdPartyShippingModal'));
        modal.show();
    });


    $('#thirdPartyShippingModal').on('show.bs.modal', function(){

        resetBulkShippingModal();

        $('#thirdPartyProvidersContainer').html('<span class="text-muted">Loading providers...</span>');

		$.get('<?php echo base_url("vendor/orders/get_active_shipping_providers"); ?>', function(res) {

			if (res.success && res.providers.length > 0) {

				var html = '';

				res.providers.forEach(function(p) {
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


    /* =========================================
       PROVIDER CLICK
    ========================================= */

    $(document).on('click', '.third-party-option', function(){

        $('.third-party-option').removeClass('active');
        $(this).addClass('active');

        var provider = $(this).data('provider');

        $('#thirdPartyProvider').val(provider);

        loadPickupAddresses(provider);

        validateBulkShipping();

    });


    /* =========================================
       LOAD PICKUP ADDRESSES
    ========================================= */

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

			} else {

				$('#pickupAddressSelect').html(
					'<option value="">No pickup address found</option>'
				);
			}

		})
		.fail(function () {

			$('#pickupAddressSelect').html(
				'<option value="">Error loading pickup addresses</option>'
			);
		});
	}


    /* =========================================
       VALIDATION
    ========================================= */

    function validateBulkShipping(){

        var provider = $('#thirdPartyProvider').val();
        var pickup   = $('#pickupAddressSelect').val();
        var weight   = parseFloat($('#pkgWeight').val()) || 0;

        if(provider && pickup && weight > 0){
            $('#saveThirdPartyBtn').prop('disabled', false);
        } else {
            $('#saveThirdPartyBtn').prop('disabled', true);
        }
    }

    $(document).on('change keyup',
        '#thirdPartyProvider, #pickupAddressSelect, #pkgLength, #pkgBreadth, #pkgHeight, #pkgWeight',
        validateBulkShipping
    );


    /* =========================================
       SAVE BULK SHIPPING
    ========================================= */

    window.saveBulkThirdPartyShipping = function(){

        var provider = $('#thirdPartyProvider').val();
        var pickup   = $('#pickupAddressSelect').val();
        var weight   = parseFloat($('#pkgWeight').val()) || 0;
        var orderIds = getSelectedOrders();

        if(orderIds.length === 0){
            Swal.fire('Error','No orders selected','warning');
            return;
        }

        if(!provider || !pickup || weight <= 0){
            Swal.fire('Error','Fill all required fields','warning');
            return;
        }

        var warehouseId = $('#stock_deduct_warehouse_id').length ? ($('#stock_deduct_warehouse_id').val() || '') : '';
        if ($('#stock_deduct_warehouse_id').length && !warehouseId) {
            Swal.fire('Warehouse required', 'Select a warehouse to deduct stock before processing.', 'warning');
            return;
        }

        var data = {
            order_ids: orderIds,
            third_party_provider: provider,
            pickup_address_id: pickup,
            length: $('#pkgLength').val(),
            breadth: $('#pkgBreadth').val(),
            height: $('#pkgHeight').val(),
            weight: weight,
            warehouse_id: warehouseId
        };

        if(provider.toLowerCase() === 'velocity'){
            data.schedule_date = $('#scheduleDate').val();
            data.from_Time     = $('#fromTime').val();
            data.to_Time       = $('#toTime').val();
        }

        $('#saveThirdPartyBtn').prop('disabled', true);
        $('#saveBtnText').hide();
        $('#saveBtnLoader').show();

        $.ajax({
            url: '<?php echo base_url("orders/bulk_save_third_party_shipping"); ?>',
            type: 'POST',
            dataType: 'json',
            data: data
        }).done(function(res){

            if(res.status === '200'){
                var failedData = res.data && typeof res.data === 'object' && Object.keys(res.data).length > 0;
                if (failedData) {
                    var failedList = '';
                    for (var ord in res.data) { failedList += '• ' + ord + ': ' + res.data[ord] + '\n'; }
                    Swal.fire({
                        title: 'Shipping allocation completed with errors',
                        html: '<p class="text-start mb-2">' + (res.message || 'Some orders could not be assigned.') + '</p>' +
                              '<pre class="text-start small bg-light p-2 rounded mb-0" style="max-height: 200px; overflow: auto;">' + failedList.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</pre>',
                        icon: 'warning',
                        customClass: { confirmButton: 'btn btn-primary' },
                        buttonsStyling: false
                    }).then(function(){ location.reload(); });
                } else {
                    Swal.fire('Success', res.message, 'success').then(function(){ location.reload(); });
                }
            } else {
                $('#saveThirdPartyBtn').prop('disabled', false);
                $('#saveBtnText').show();
                $('#saveBtnLoader').hide();
                var errDetail = res.data && typeof res.data === 'object' && Object.keys(res.data).length > 0
                    ? '<pre class="text-start small bg-light p-2 rounded mt-2">' + Object.keys(res.data).map(function(k){ return k + ': ' + res.data[k]; }).join('\n').replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</pre>'
                    : '';
                Swal.fire({
                    title: 'Shipping allocation failed',
                    html: '<p>' + (res.message || 'Orders could not be assigned. Please try again or contact support.') + '</p>' + errDetail,
                    icon: 'error',
                    customClass: { confirmButton: 'btn btn-primary' },
                    buttonsStyling: false
                });
            }

        }).fail(function(xhr, status, err){
            $('#saveThirdPartyBtn').prop('disabled', false);
            $('#saveBtnText').show();
            $('#saveBtnLoader').hide();
            Swal.fire({
                title: 'Shipping allocation failed',
                text: 'Request failed. Please check your connection and try again.',
                icon: 'error',
                customClass: { confirmButton: 'btn btn-primary' },
                buttonsStyling: false
            });
        });

    };


    /* =========================================
       HELPERS
    ========================================= */

    function getSelectedOrders(){
        var ids = [];
        $('tr.item_holder:visible input[name="order_id[]"]:checked').each(function(){
            ids.push($(this).val());
        });
        return ids;
    }

    function resetBulkShippingModal(){
        $('#thirdPartyProvider').val('');
        $('#pickupAddressSection').hide();
        $('#velocityScheduleSection').hide();
        //$('#pkgLength, #pkgBreadth, #pkgHeight, #pkgWeight').val('');
        $('#saveThirdPartyBtn').prop('disabled', true);
        $('#saveBtnText').show();
        $('#saveBtnLoader').hide();
    }

});

// Apply courier filter (Self Delivery vs 3rd Party) – used on load and tab click
function applyCourierFilter(courierFilter) {
    var count3rd = 0;
    var countSelf = 0;
    var visibleCount = 0;

    $('tr.item_holder').each(function(){
        var rowCourier = ($(this).data('courier') || '').toString().toLowerCase();
        var is3rdParty = (rowCourier && rowCourier !== 'manual');

        if (is3rdParty) {
            count3rd++;
        } else {
            countSelf++;
        }

        if (courierFilter === 'manual') {
            if (!is3rdParty) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        } else if (courierFilter === 'third_party') {
            if (is3rdParty) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        } else {
            $(this).show();
            visibleCount++;
        }
    });

    // Update tab badges
    $('#count_third_party').text(count3rd);
    $('#count_self_delivery').text(countSelf);

    // Update page title total
    if ($('#courierFilterTabs').length) {
        $('#page_total_count').text(visibleCount);
    }

    // Show empty state when this courier tab has no visible rows
    var $emptyRow = $('#erpCourierEmptyRow');
    if ($emptyRow.length) {
        if (visibleCount === 0) {
            $emptyRow.show();
        } else {
            $emptyRow.hide();
        }
    }
    if ($('#erpPagerMeta').length) {
        $('#erpPagerMeta').text(visibleCount > 0 ? (visibleCount + ' visible') : '0 records');
    }

    // Handle divider rows (Awaiting Label)
    $('tr.table-light').each(function(){
        var hasVisibleAfter = $(this).nextAll('tr.item_holder:visible').length > 0;
        var hasVisibleBefore = $(this).prevAll('tr.item_holder:visible').length > 0;
        if (hasVisibleAfter && hasVisibleBefore) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });

    // Clear selections and uncheck hidden checkboxes
    $('tr.item_holder:hidden input[name="order_id[]"]').prop('checked', false);
    $("#checkAll_order").prop('checked', false);
    $("input[name='order_id[]']").prop('checked', false);
    if (typeof updateSelectedCount === 'function') {
        updateSelectedCount();
    } else {
        $(".total_orders").html(0);
        $("#btn_process, #btn_bulk_self_delivery, #btn_bulk_3rd_party, #btn_bulk_cancel, #btn_out_for_delivery, #btn_delivered, #btn_bulk_download_labels, #btn_bulk_print_labels, #btn_bulk_change_delivery").prop('disabled', true);
    }
}

// On page load: apply filter for whichever courier tab is active (prevents mixed rows initially)
$(document).ready(function(){
    if (!$('#courierFilterTabs').length) return;

    var $activeTab = $('#courierFilterTabs [data-courier-filter].active').first();
    var courierFilter = $activeTab.length ? $activeTab.data('courier-filter') : 'third_party';

    if (courierFilter) {
        applyCourierFilter(courierFilter);
    }
});

// Courier filter tabs (Self Delivery vs 3rd Party)
$(document).on('click', '#courierFilterTabs [data-courier-filter]', function(){
    var courierFilter = $(this).data('courier-filter');

    $('#courierFilterTabs [data-courier-filter]').removeClass('active');
    $(this).addClass('active');

    applyCourierFilter(courierFilter);

    // Show bulk shipping label buttons for both Self Delivery and 3rd Party tabs
    $('#btn_bulk_download_labels, #btn_bulk_print_labels').show();
});

// Bulk print shipping labels - open single page with all labels (one print = all pages)
$(document).on('click', '#btn_bulk_print_labels', function(){
    var orderUniqueIds = [];
    $('tr.item_holder:visible input[name="order_id[]"]:checked').each(function(){
        var $row = $(this).closest('tr.item_holder');
        var uid = $row.data('order-unique-id');
        if (uid) orderUniqueIds.push(uid);
    });
    if (orderUniqueIds.length === 0) {
        if (typeof Swal !== 'undefined') Swal.fire('Select orders first');
        else alert('Select orders first');
        return;
    }
    var $form = $('<form method="post" action="<?php echo base_url("orders/print_labels_bulk"); ?>" target="_blank" style="display:none;">');
    $form.append('<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">');
    orderUniqueIds.forEach(function(uid){
        $form.append($('<input>', { type: 'hidden', name: 'order_unique_ids[]', value: uid }));
    });
    $('body').append($form);
    $form.submit();
    $form.remove();
});

// Bulk download shipping labels (with progress modal)
$(document).on('click', '#btn_bulk_download_labels', function(){

    var orderIds = [];

    $('tr.item_holder:visible input[name="order_id[]"]:checked').each(function(){
        orderIds.push($(this).val());
    });

    if(orderIds.length === 0){
        if (typeof Swal !== 'undefined') {
            Swal.fire('Select orders first');
        }
        return;
    }

    var total = orderIds.length;
    var progressModal = new bootstrap.Modal(document.getElementById('bulkDownloadProgressModal'));
    var $progressText = $('#bulkDownloadProgressText');
    var $progressBar = $('#bulkDownloadProgressBar');
    var progressInterval = null;
    var currentProgress = 0;

    var updateProgress = function(n, label) {
        currentProgress = Math.min(n, total);
        var pct = total > 0 ? Math.round((currentProgress / total) * 100) : 0;
        $progressText.text(currentProgress + ' / ' + total);
        $progressBar.css('width', pct + '%').attr('aria-valuenow', pct).text(pct + '%');
        if (label) {
            $progressText.closest('.modal-body').find('h5').text(label);
        }
    };

    $('#btn_bulk_download_labels').prop('disabled', true);
    $('#bulkLabelsText').hide();
    $('#bulkLabelsSpinner').show();

    updateProgress(0, 'Generating shipping labels...');
    progressModal.show();

    // Simulate progress (0 -> total over time while request runs)
    progressInterval = setInterval(function(){
        if (currentProgress < total) {
            updateProgress(currentProgress + 1);
        }
    }, 500);

    var formData = new FormData();
    formData.append('<?php echo $this->security->get_csrf_token_name(); ?>', '<?php echo $this->security->get_csrf_hash(); ?>');
    orderIds.forEach(function(id){
        formData.append('order_ids[]', id);
    });

    fetch('<?php echo site_url('orders/bulk_download_shipping_labels'); ?>', {
        method: 'POST',
        body: formData
    }).then(function(response) {
        clearInterval(progressInterval);
        updateProgress(total, 'Preparing download...');
        var contentType = response.headers.get('Content-Type') || '';
        if (contentType.indexOf('application/zip') !== -1 || contentType.indexOf('application/octet-stream') !== -1) {
            return response.blob();
        }
        return response.text().then(function(text) {
            throw new Error('Server returned an error. ' + (text.indexOf('error') !== -1 ? 'Please check selected orders.' : ''));
        });
    }).then(function(blob) {
        updateProgress(total, 'Download complete!');
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = 'shipping_labels_' + new Date().toISOString().slice(0,10) + '.zip';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
        setTimeout(function(){
            progressModal.hide();
            $('#btn_bulk_download_labels').prop('disabled', false);
            $('#bulkLabelsText').show();
            $('#bulkLabelsSpinner').hide();
        }, 1200);
    }).catch(function(err) {
        clearInterval(progressInterval);
        progressModal.hide();
        $('#btn_bulk_download_labels').prop('disabled', false);
        $('#bulkLabelsText').show();
        $('#bulkLabelsSpinner').hide();
        if (typeof Swal !== 'undefined') {
            Swal.fire('Error', err.message || 'Failed to download shipping labels.', 'error');
        } else {
            alert('Failed to download: ' + (err.message || 'Unknown error'));
        }
    });
});

$(document).on('mouseenter focusin', '.erp-action-dropdown', function() {
    var $dd = $(this);
    var $trigger = $dd.find('.erp-action-trigger');
    var $menu = $dd.find('.erp-action-menu');
    if (!$trigger.length || !$menu.length) return;
    var rect = $trigger[0].getBoundingClientRect();
    $menu.css({ display: 'block', visibility: 'hidden', top: 0, left: 0 });
    var menuH = $menu.outerHeight();
    var menuW = $menu.outerWidth();
    var top = rect.bottom;
    if (top + menuH > window.innerHeight - 8 && rect.top - menuH > 8) {
        top = rect.top - menuH;
    }
    var left = rect.left;
    if (left + menuW > window.innerWidth - 8) {
        left = Math.max(8, window.innerWidth - menuW - 8);
    }
    $menu.css({ top: top + 'px', left: left + 'px', visibility: 'visible', display: '' });
});
</script>
<?php $this->load->view('vendor/orders/_order_scanner'); ?>