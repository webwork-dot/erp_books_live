<style type="text/css">
   .swal2-title{ font-size: 1.5rem!important; }
   
   .tab-navigation {
    padding: 8px 15px;
    background: white;
    border-top-left-radius: 8px;
    color: black;
    margin-right: 2px;
    border-top-right-radius: 8px;
    box-shadow: 0px 0px 4px rgba(0, 0, 0, 0.1);
   }
   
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
</style>

<div class="erp-orders-shell mobile_view home">

   <link rel="stylesheet" href="<?php echo base_url() ?>assets/alertify/alertify.min.css" />
   <link rel="stylesheet" href="<?php echo base_url() ?>assets/alertify/default.min.css" />
   <script src="<?php echo base_url() ?>assets/alertify/alertify.min.js"></script>

   <?php
   $orders_base = !empty($orders_base_path) ? rtrim($orders_base_path, '/') : 'orders';
   $type_scope_label = !empty($order_type_scope_label) ? $order_type_scope_label : 'Orders';
   $cancelled_title = !empty($order_type_scope) ? ($type_scope_label . ' · Cancelled') : 'Cancelled Orders';
   $this->load->view('vendor/layouts/partials/page_topbar', array(
      'title' => $cancelled_title,
      'subtitle' => 'Home · ' . $type_scope_label . ' · Cancelled',
      'back_url' => base_url('dashboard'),
      'actions_html' => ''
   ));
   $this->load->view('vendor/orders/_order_tabs', array(
      'order_status' => isset($order_status) ? $order_status : 'cancelled',
      'orders_base_path' => $orders_base,
      'order_counts' => isset($order_counts) ? $order_counts : array()
   ));
   ?>

   <form method="get" action="<?php echo base_url($orders_base . '/cancelled-orders'); ?>" class="erp-filter-bar">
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
            <a href="<?php echo base_url($orders_base . '/cancelled-orders'); ?>" class="erp-filter-reset">
               <i class="isax isax-refresh"></i> Reset
            </a>
         </div>
      </div>
   </form>

   <div class="row">
      <div class="col-12">
         <div class="erp-table-card card mrg_bottom">
            <div class="erp-table-card-head">
               <h6>Cancelled Orders</h6>
               <div class="erp-table-meta">Orders (<?php echo (int)$total_count; ?>)</div>
            </div>

            <div class="col-md-12 table-responsive px-3 pb-2">
               <table class="table table-bordered table-hover align-middle erp-table">
                  <thead>
                     <tr>
                        <th>Order ID</th>
                        <th class="cat_action_list">Action</th>
                        <th>Order Type</th>
                        <th>User ID</th>
                        <th>Product Name</th>
                        <th>Address</th>
                        <th>School</th>
                        <th>Grade</th>
                        <th>Order Date</th>
                        <th>Cancelled Date</th>
                        <th>Payable Amount</th>
                        <th>Refund Amount</th>
                        <th>Payment Status</th>
                        <th>Cancellation Reason</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php
                     if (!empty($order_list)):
                        foreach ($order_list as $key => $item): ?>
                           <tr class="item_holder">
                              <td><a href="<?php echo base_url(rtrim($orders_base, '/') . '/view/' . $item['order_unique_id']); ?>"><?php echo $item['order_unique_id']; ?></a></td>
                              <td nowrap="">
                                 <a href="<?php echo base_url(rtrim($orders_base, '/') . '/view/' . $item['order_unique_id']); ?>" class="btn btn-sm btn-primary btn_edit" data-toggle="tooltip" title="View Details"><i class="fa fa-eye"></i></a>
                              </td>
                              <td><?php echo isset($item['order_type']) ? $item['order_type'] : '-'; ?></td>
                              <td><?php echo isset($item['user_id']) ? $item['user_id'] : '-'; ?></td>
                              <td><?php echo isset($item['product_name']) ? $item['product_name'] : '-'; ?></td>
                              <td><?php echo isset($item['address']) ? $item['address'] : '-'; ?></td>
                              <td><?php echo isset($item['school_name']) ? $item['school_name'] : '-'; ?></td>
                              <td><?php echo isset($item['grade_name']) ? $item['grade_name'] : '-'; ?></td>
                              <td><?php echo $item['order_date']; ?></td>
                              <td><?php echo $item['cancelled_date']; ?></td>
                              <td><?php echo isset($item['payable_amt']) ? number_format($item['payable_amt'], 2) : '0.00'; ?></td>
                              <td><?php echo isset($item['refund_amt']) ? number_format($item['refund_amt'], 2) : '0.00'; ?></td>
                              <td>
                                 <span class="badge badge-<?php echo ($item['payment_status'] == 'success') ? 'success' : 'info'; ?>">
                                    <?php echo strtoupper($item['payment_status']); ?>
                                 </span>
                              </td>
                              <td>
                                 <?php
                                 $cancel_reason = '-';
                                 if (!empty($item['id'])) {
                                    $cancel_status = $this->db->select('status_desc')->from('tbl_order_status')->where('order_id', (int)$item['id'])->where('status_title', '5')->order_by('id', 'DESC')->limit(1)->get()->row();
                                    if (!empty($cancel_status) && !empty($cancel_status->status_desc)) {
                                       $status_desc = trim($cancel_status->status_desc);
                                       if (preg_match('/Reason\s*:\s*(.*)$/i', $status_desc, $matches) && !empty($matches[1])) {
                                          $cancel_reason = htmlspecialchars(trim($matches[1]));
                                       } else {
                                          $cancel_reason = htmlspecialchars($status_desc);
                                       }
                                    }
                                 }
                                 echo $cancel_reason;
                                 ?>
                              </td>
                           </tr>
                        <?php endforeach; 
                     else:
                        $has_filters = !empty($filter_data['keywords']) || !empty($filter_data['pincode']) || !empty($filter_data['school']) || !empty($filter_data['grade']);
                        $this->load->view('vendor/layouts/partials/empty_state', array(
                           'colspan' => 14,
                           'icon' => 'close-circle',
                           'message' => 'No cancelled orders found.',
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
   });
</script>


