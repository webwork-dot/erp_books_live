<style type="text/css">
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
   /* Deliver at School tag */
   .badge-deliver-school {
      background-color: #dc3545 !important;
      color: #fff !important;
   }
   .badge-deliver-store {
      background-color: #1565c0 !important;
      border: 1px solid #0d47a1;
      color: #fff !important;
      padding: 0.35em 0.65em;
      border-radius: 4px;
   }
   .badge-deliver-stall {
      background-color: #7c3aed !important;
      border: 1px solid #6d28d9;
      color: #fff !important;
      padding: 0.35em 0.65em;
      border-radius: 4px;
   }
</style>

<div class="erp-orders-shell mobile_view home">

   <link rel="stylesheet" href="<?php echo base_url() ?>assets/alertify/alertify.min.css" />
   <link rel="stylesheet" href="<?php echo base_url() ?>assets/alertify/default.min.css" />
   <script src="<?php echo base_url() ?>assets/alertify/alertify.min.js"></script>

   <?php
   $orders_base = !empty($orders_base_path) ? rtrim($orders_base_path, '/') : 'orders';
   $type_scope_label = !empty($order_type_scope_label) ? $order_type_scope_label : 'Orders';
   $failed_title = !empty($order_type_scope) ? ($type_scope_label . ' · Failed Payment') : 'Failed Payment';
   $this->load->view('vendor/layouts/partials/page_topbar', array(
      'title' => $failed_title,
      'subtitle' => 'Home · ' . $type_scope_label . ' · Failed Payment',
      'back_url' => base_url('dashboard'),
      'actions_html' => ''
   ));
   $this->load->view('vendor/orders/_order_tabs', array(
      'order_status' => isset($order_status) ? $order_status : 'failed_payment',
      'orders_base_path' => $orders_base,
      'order_counts' => isset($order_counts) ? $order_counts : array()
   ));
   ?>

   <form method="get" action="<?php echo base_url($orders_base . '/failed-payment'); ?>" class="erp-filter-bar">
      <div class="erp-filter-row">
         <div class="erp-filter-field is-search">
            <label class="erp-filter-label">Search</label>
            <div class="erp-filter-search">
               <i class="isax isax-search-normal-1"></i>
               <input type="text" name="keywords" class="form-control" value="<?php echo isset($filter_data['keywords']) ? htmlspecialchars($filter_data['keywords']) : ''; ?>" placeholder="Order ID, name, phone...">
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
         <div class="erp-filter-field">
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
         <div class="erp-filter-field">
            <label class="erp-filter-label">Pincode</label>
            <input type="text" name="pincode" class="form-control" value="<?php echo isset($filter_data['pincode']) ? htmlspecialchars($filter_data['pincode']) : ''; ?>" placeholder="Pincode">
         </div>
         <div class="erp-filter-actions">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <a href="<?php echo base_url($orders_base . '/failed-payment'); ?>" class="erp-filter-reset">
               <i class="isax isax-refresh"></i> Reset
            </a>
         </div>
      </div>
   </form>

   <div class="row">
      <div class="col-12">
         <div class="erp-table-card card mrg_bottom">
            <div class="erp-table-card-head">
               <h6>Failed Payment</h6>
               <div class="erp-table-meta">Orders (<?php echo (int)$total_count; ?>)</div>
            </div>

            <div class="col-md-12 table-responsive px-3 pb-2">
               <table class="table table-bordered table-hover align-middle erp-table">
                  <thead>
                     <tr>
                        <th>Order ID</th>
                        <th>Order Type</th>
                        <th>User Name</th>
                        <th>User Phone</th>
                        <th>Product Name</th>
                        <th>Address</th>
                        <th>School</th>
                        <th>Grade</th>
                        <th>Delivery</th>
                        <th>Order Date</th>
                        <th>Payment Method</th>
                        <th>Payment Status</th>
                        <th>Payment ID</th>
                        <th>Razorpay Order ID</th>
                        <th class="cat_action_list">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php
                     if (!empty($order_list)):
                        foreach ($order_list as $key => $item): ?>
                           <tr class="item_holder">
                              <td><a href="<?php echo base_url(rtrim($orders_base, '/') . '/view/' . $item['order_unique_id']); ?>"><?php echo $item['order_unique_id']; ?></a></td>
                              <td><?php echo isset($item['order_type']) ? $item['order_type'] : '-'; ?></td>
                              <td><?php echo $item['user_name']; ?></td>
                              <td><?php echo $item['user_phone']; ?></td>
                              <td><?php echo isset($item['product_name']) ? $item['product_name'] : '-'; ?></td>
                              <td><?php echo isset($item['address']) ? $item['address'] : '-'; ?></td>
                              <td><?php echo isset($item['school_name']) ? $item['school_name'] : '-'; ?></td>
                              <td><?php echo isset($item['grade_name']) ? $item['grade_name'] : '-'; ?></td>
                              <td><?php 
                                  $dm = isset($item['delivery_mode']) ? $item['delivery_mode'] : ((isset($item['is_deliver_at_school']) && $item['is_deliver_at_school']) ? 'school' : 'home');
                                  if ($dm === 'at_stall' || $dm === 'at-stall') {
                                      $dm = 'stall';
                                  }
                                  if ($dm === 'store') {
                                      echo '<span class="badge badge-deliver-store">Collect at Store</span>';
                                  } elseif ($dm === 'school' || (isset($item['is_deliver_at_school']) && $item['is_deliver_at_school'])) {
                                      echo '<span class="badge badge-deliver-school">Deliver at School</span>';
                                  } elseif ($dm === 'stall') {
                                      echo '<span class="badge badge-deliver-stall">At Stall</span>';
                                  } else {
                                      echo '<span class="badge badge-address">Deliver at Home</span>';
                                  }
                              ?></td>
                              <td><?php echo $item['date']; ?></td>
                              <td><?php 
                                  if(isset($item['payment_method'])) {
                                      $payment_method_display = $item['payment_method'];
                                      if($payment_method_display == 'payment_at_school' || $payment_method_display == 'payment_at_scho') {
                                          $payment_method_display = 'Payment at School';
                                      } elseif($payment_method_display == 'cod') {
                                          $payment_method_display = 'Cash On Delivery';
                                      } else {
                                          $payment_method_display = ucfirst(str_replace('_', ' ', $payment_method_display));
                                      }
                                      echo $payment_method_display;
                                  } else {
                                      echo '-';
                                  }
                              ?></td>
                              <td>
                                 <span class="badge badge-<?php echo ($item['payment_status'] == 'pending') ? 'warning' : 'danger'; ?>">
                                    <?php echo strtoupper($item['payment_status']); ?>
                                 </span>
                              </td>
                              <td><?php echo $item['payment_id']; ?></td>
                              <td><?php echo isset($item['razorpay_order_id']) ? $item['razorpay_order_id'] : '-'; ?></td>
                               <td nowrap="">
                                  <a href="<?php echo base_url(rtrim($orders_base, '/') . '/view/' . $item['order_unique_id']); ?>" class="btn btn-primary btn-sm btn_edit" data-toggle="tooltip" title="View Details"><i class="fa fa-eye"></i></a>
                                  <button class="btn btn-success btn-sm btn-mark-success" data-id="<?php echo $item['order_unique_id']; ?>" data-toggle="tooltip" title="Mark as Success"><i class="fa fa-check"></i></button>
                               </td>
                           </tr>
                        <?php endforeach; 
                     else:
                        $has_filters = !empty($filter_data['keywords']) || !empty($filter_data['pincode']) || !empty($filter_data['school']) || !empty($filter_data['grade']);
                        $this->load->view('vendor/layouts/partials/empty_state', array(
                           'colspan' => 14,
                           'icon' => 'card',
                           'message' => 'No failed payments found.',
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
                  <div class="erp-pager-meta">
                     <?php echo !empty($total_count) ? ((int)$total_count . ' records') : '0 records'; ?>
                  </div>
                  <?php if (isset($pagination) && !empty($pagination)): ?>
                     <nav aria-label="Page navigation"><?php echo $pagination; ?></nav>
                  <?php else: ?>
                     <div></div>
                  <?php endif; ?>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<script>
   $(document).ready(function() {
      // Date range picker
      if ($('input[name="date_range"]').length) {
         $('input[name="date_range"]').daterangepicker({
            opens: 'left',
            locale: {
               format: 'DD-MM-YYYY',
               cancelLabel: 'Clear'
            },
         }, function(start, end, label) {
            console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
         });
      }

      // Mark payment as success
      $('.btn-mark-success').on('click', function(e) {
         e.preventDefault();
         var orderId = $(this).data('id');
         
         alertify.confirm('Confirm Action', 'Are you sure you want to mark the payment for order ' + orderId + ' as Success? This will move the order to the New Order queue for processing.', function() {
            $.ajax({
               url: '<?php echo base_url("orders/mark_as_success"); ?>',
               type: 'POST',
               data: {
                  order_unique_id: orderId,
                  <?php echo $this->security->get_csrf_token_name(); ?>: '<?php echo $this->security->get_csrf_hash(); ?>'
               },
               dataType: 'json',
               success: function(response) {
                  if (response && (response.status == 200 || response.status == '200')) {
                     alertify.success(response.message || 'Payment marked as success.');
                     setTimeout(function() {
                        location.reload();
                     }, 1000);
                  } else {
                     alertify.error((response && response.message) ? response.message : 'Failed to mark payment.');
                  }
               },
               error: function(xhr) {
                  var msg = 'An error occurred. Please try again.';
                  try {
                     var r = JSON.parse(xhr.responseText);
                     if (r && r.message) msg = r.message;
                  } catch (e) {}
                  alertify.error(msg);
               }
            });
         }, function() {
            // Cancelled
         });
      });
   });
</script>

