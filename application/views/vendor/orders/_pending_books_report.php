<?php
$report = (isset($report) && is_array($report)) ? $report : array();
$sum = isset($report['summary']) ? $report['summary'] : array('students_total' => 0, 'students_pending' => 0, 'students_cleared' => 0, 'pending_qty' => 0, 'collected_qty' => 0, 'schools' => 0);
$schools = isset($report['schools']) ? $report['schools'] : array();
$books = isset($report['books']) ? $report['books'] : array();
$students = isset($report['students']) ? $report['students'] : array();
$dl_rpt = isset($dl_rpt) ? $dl_rpt : 'schools';
$base_qs = isset($dl_report_base_qs) ? $dl_report_base_qs : array();
$base_url = isset($dl_report_base_url) ? $dl_report_base_url : '';
$rpt_url = function ($rpt, $extra = array()) use ($base_url, $base_qs) {
   return $base_url . '?' . http_build_query(array_merge($base_qs, array('rpt' => $rpt), $extra));
};
$view_base = !empty($order_type_scope) ? ('orders/' . $order_type_scope . '/view/') : 'orders/view/';
$cleared_pct = $sum['students_total'] > 0 ? round($sum['students_cleared'] * 100 / $sum['students_total']) : 0;

$student_rows = $students;
if ($dl_rpt === 'pending' || $dl_rpt === 'cleared') {
   $student_rows = array_values(array_filter($students, function ($s) use ($dl_rpt) {
      return $s['status'] === $dl_rpt;
   }));
}

$rpt_tabs = array(
   'schools' => array('School-wise', $sum['schools']),
   'students' => array('Student-wise', $sum['students_total']),
   'books' => array('Book-wise', count($books)),
   'pending' => array('Still pending', $sum['students_pending']),
   'cleared' => array('Collected', $sum['students_cleared']),
);
?>
<style>
   .pbr-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; margin-bottom: 16px; }
   .pbr-kpi { background: #fff; border: 1px solid #e7eaf0; border-radius: 10px; padding: 14px 16px; }
   .pbr-kpi-label { font-size: 12px; color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: .03em; }
   .pbr-kpi-value { font-size: 26px; font-weight: 700; line-height: 1.2; margin-top: 4px; color: #111827; }
   .pbr-kpi-sub { font-size: 12px; color: #6b7280; margin-top: 2px; }
   .pbr-kpi.is-pending .pbr-kpi-value { color: #b45309; }
   .pbr-kpi.is-cleared .pbr-kpi-value { color: #15803d; }
   .pbr-progress { height: 6px; background: #fde7c7; border-radius: 4px; overflow: hidden; margin-top: 8px; }
   .pbr-progress > span { display: block; height: 100%; background: #16a34a; }
   .pbr-books { margin: 0; padding-left: 16px; font-size: 13px; }
   .pbr-books li { margin: 1px 0; }
   .pbr-mini-bar { display: inline-block; width: 70px; height: 6px; background: #fde7c7; border-radius: 4px; overflow: hidden; vertical-align: middle; margin-right: 6px; }
   .pbr-mini-bar > span { display: block; height: 100%; background: #16a34a; }
   .pbr-head-actions { display: flex; align-items: center; gap: 8px; }
   @media print {
      .erp-filter-form, .erp-tabs, .pbr-head-actions, .pbr-no-print { display: none !important; }
   }
</style>

<div class="pbr-kpis">
   <div class="pbr-kpi">
      <div class="pbr-kpi-label">Students with pending books</div>
      <div class="pbr-kpi-value"><?php echo (int) $sum['students_total']; ?></div>
      <div class="pbr-kpi-sub">across <?php echo (int) $sum['schools']; ?> school<?php echo $sum['schools'] == 1 ? '' : 's'; ?></div>
   </div>
   <div class="pbr-kpi is-cleared">
      <div class="pbr-kpi-label">Collected (cleared)</div>
      <div class="pbr-kpi-value"><?php echo (int) $sum['students_cleared']; ?></div>
      <div class="pbr-kpi-sub"><?php echo (int) $cleared_pct; ?>% of students</div>
      <div class="pbr-progress"><span style="width: <?php echo (int) $cleared_pct; ?>%"></span></div>
   </div>
   <div class="pbr-kpi is-pending">
      <div class="pbr-kpi-label">Still pending</div>
      <div class="pbr-kpi-value"><?php echo (int) $sum['students_pending']; ?></div>
      <div class="pbr-kpi-sub">students waiting for books</div>
   </div>
   <div class="pbr-kpi is-pending">
      <div class="pbr-kpi-label">Books pending</div>
      <div class="pbr-kpi-value"><?php echo (int) $sum['pending_qty']; ?></div>
      <div class="pbr-kpi-sub"><?php echo (int) $sum['collected_qty']; ?> already handed over</div>
   </div>
</div>

<div class="erp-tabs erp-tabs-sub mb-3" role="tablist">
   <?php foreach ($rpt_tabs as $key => $t): ?>
      <a class="erp-tab <?php echo $dl_rpt === $key ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($rpt_url($key)); ?>">
         <?php echo htmlspecialchars($t[0]); ?> <span class="badge"><?php echo (int) $t[1]; ?></span>
      </a>
   <?php endforeach; ?>
</div>

<div class="row">
   <div class="col-12">
      <div class="erp-table-card card mrg_bottom">
         <div class="erp-table-card-head">
            <div class="erp-table-card-title">
               <div class="erp-table-meta">
                  <?php
                  $titles = array(
                     'schools' => 'School-wise pending book report',
                     'students' => 'Student-wise pending book report',
                     'books' => 'Book-wise pending quantity',
                     'pending' => 'Students whose books are still pending',
                     'cleared' => 'Students whose pending books have been collected',
                  );
                  echo htmlspecialchars($titles[$dl_rpt]);
                  ?>
               </div>
            </div>
            <div class="pbr-head-actions">
               <a href="<?php echo htmlspecialchars($rpt_url($dl_rpt, array('export' => 'csv'))); ?>" class="btn btn-sm btn-outline-secondary">
                  <i class="isax isax-document-download me-1"></i>Export CSV
               </a>
               <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                  <i class="isax isax-printer me-1"></i>Print
               </button>
            </div>
         </div>
         <div class="col-md-12 table-responsive">

         <?php if ($dl_rpt === 'schools'): ?>
            <table class="table table-bordered table-hover align-middle erp-table">
               <thead>
                  <tr>
                     <th>School</th>
                     <th class="text-center">Students</th>
                     <th class="text-center">Still pending</th>
                     <th class="text-center">Collected</th>
                     <th>Progress</th>
                     <th class="text-center">Books pending</th>
                     <th class="text-center">Books delivered</th>
                     <th class="text-center pbr-no-print">View</th>
                  </tr>
               </thead>
               <tbody>
               <?php if (empty($schools)): ?>
                  <tr><td colspan="8" class="text-center text-muted py-4">No pending books found for these filters.</td></tr>
               <?php else: foreach ($schools as $s):
                  $pct = $s['students_total'] > 0 ? round($s['students_cleared'] * 100 / $s['students_total']) : 0;
                  $school_qs = !empty($s['school_id']) ? array('school' => $s['school_id']) : array();
               ?>
                  <tr>
                     <td class="fw-semibold"><?php echo htmlspecialchars($s['school_name']); ?></td>
                     <td class="text-center"><?php echo (int) $s['students_total']; ?></td>
                     <td class="text-center"><?php echo $s['students_pending'] > 0 ? '<span class="badge bg-warning text-dark">' . (int) $s['students_pending'] . '</span>' : '0'; ?></td>
                     <td class="text-center"><?php echo $s['students_cleared'] > 0 ? '<span class="badge bg-success">' . (int) $s['students_cleared'] . '</span>' : '0'; ?></td>
                     <td class="text-nowrap small"><span class="pbr-mini-bar"><span style="width: <?php echo (int) $pct; ?>%"></span></span><?php echo (int) $pct; ?>%</td>
                     <td class="text-center fw-semibold"><?php echo (int) $s['pending_qty']; ?></td>
                     <td class="text-center"><?php echo (int) $s['collected_qty']; ?></td>
                     <td class="text-center text-nowrap pbr-no-print">
                        <?php if (!empty($school_qs)): ?>
                           <a href="<?php echo htmlspecialchars($rpt_url('pending', $school_qs)); ?>" class="btn btn-sm btn-outline-primary">Students</a>
                           <a href="<?php echo htmlspecialchars($rpt_url('books', $school_qs)); ?>" class="btn btn-sm btn-outline-secondary">Books</a>
                        <?php else: ?>—<?php endif; ?>
                     </td>
                  </tr>
               <?php endforeach; ?>
                  <tr class="fw-bold">
                     <td>Total</td>
                     <td class="text-center"><?php echo (int) $sum['students_total']; ?></td>
                     <td class="text-center"><?php echo (int) $sum['students_pending']; ?></td>
                     <td class="text-center"><?php echo (int) $sum['students_cleared']; ?></td>
                     <td class="small"><?php echo (int) $cleared_pct; ?>%</td>
                     <td class="text-center"><?php echo (int) $sum['pending_qty']; ?></td>
                     <td class="text-center"><?php echo (int) $sum['collected_qty']; ?></td>
                     <td class="pbr-no-print"></td>
                  </tr>
               <?php endif; ?>
               </tbody>
            </table>

         <?php elseif ($dl_rpt === 'books'): ?>
            <table class="table table-bordered table-hover align-middle erp-table">
               <thead>
                  <tr>
                     <th>#</th>
                     <th>Book</th>
                     <th class="text-center">Pending qty</th>
                     <th class="text-center">Delivered qty</th>
                     <th class="text-center">Students waiting</th>
                     <th>Schools waiting</th>
                  </tr>
               </thead>
               <tbody>
               <?php if (empty($books)): ?>
                  <tr><td colspan="6" class="text-center text-muted py-4">No pending books found for these filters.</td></tr>
               <?php else: $i = 0; foreach ($books as $b): $i++; ?>
                  <tr class="<?php echo $b['pending_qty'] > 0 ? '' : 'table-success'; ?>">
                     <td class="text-muted"><?php echo $i; ?></td>
                     <td>
                        <div class="fw-semibold"><?php echo htmlspecialchars($b['product_name']); ?></div>
                        <?php if ($b['product_type'] !== ''): ?><div class="small text-muted text-capitalize"><?php echo htmlspecialchars($b['product_type']); ?></div><?php endif; ?>
                     </td>
                     <td class="text-center fw-bold"><?php echo $b['pending_qty'] > 0 ? '<span class="text-warning-emphasis">' . (int) $b['pending_qty'] . '</span>' : '0'; ?></td>
                     <td class="text-center"><?php echo (int) $b['collected_qty']; ?></td>
                     <td class="text-center"><?php echo (int) $b['students_waiting']; ?></td>
                     <td class="small"><?php echo !empty($b['schools']) ? htmlspecialchars(implode(', ', $b['schools'])) : '<span class="text-muted">—</span>'; ?></td>
                  </tr>
               <?php endforeach; endif; ?>
               </tbody>
            </table>

         <?php else: ?>
            <table class="table table-bordered table-hover align-middle erp-table">
               <thead>
                  <tr>
                     <th>Student</th>
                     <th>School / Grade</th>
                     <th>Parent</th>
                     <th>Order</th>
                     <th>Pending books</th>
                     <th>Collected books</th>
                     <th>Status</th>
                  </tr>
               </thead>
               <tbody>
               <?php if (empty($student_rows)): ?>
                  <tr><td colspan="7" class="text-center text-muted py-4">
                     <?php echo $dl_rpt === 'cleared' ? 'No student has collected their pending books yet.' : ($dl_rpt === 'pending' ? 'No students are waiting for books.' : 'No pending books found for these filters.'); ?>
                  </td></tr>
               <?php else: foreach ($student_rows as $st):
                  $ouid = (string) $st['order_unique_id'];
                  $view_url = $ouid !== '' ? base_url($view_base . rawurlencode($ouid) . '?delivery_type=deliver_later') : '#';
               ?>
                  <tr class="<?php echo $st['status'] === 'cleared' ? 'table-success' : ''; ?>">
                     <td>
                        <div class="fw-semibold"><?php echo htmlspecialchars($st['student_name'] !== '' ? $st['student_name'] : $st['parent_name']); ?></div>
                        <?php if ($st['roll_number'] !== ''): ?><div class="small text-muted">Roll <?php echo htmlspecialchars($st['roll_number']); ?></div><?php endif; ?>
                     </td>
                     <td>
                        <div><?php echo htmlspecialchars($st['school_name']); ?></div>
                        <?php if ($st['grade'] !== ''): ?><div class="small text-muted"><?php echo htmlspecialchars($st['grade']); ?></div><?php endif; ?>
                     </td>
                     <td>
                        <div><?php echo htmlspecialchars($st['parent_name']); ?></div>
                        <div class="small text-muted"><?php echo htmlspecialchars($st['phone']); ?></div>
                     </td>
                     <td class="text-nowrap">
                        <a href="<?php echo htmlspecialchars($view_url); ?>" class="fw-semibold text-decoration-none"><?php echo htmlspecialchars($ouid !== '' ? $ouid : ('#' . (int) $st['order_id'])); ?></a>
                        <div class="small text-muted"><?php echo $st['order_date'] !== '' ? htmlspecialchars(date('d M Y', strtotime($st['order_date']))) : ''; ?></div>
                     </td>
                     <td>
                        <?php if (!empty($st['pending_books'])): ?>
                           <ul class="pbr-books"><?php foreach ($st['pending_books'] as $bk): ?><li><?php echo htmlspecialchars($bk); ?></li><?php endforeach; ?></ul>
                        <?php else: ?><span class="text-muted">—</span><?php endif; ?>
                     </td>
                     <td>
                        <?php if (!empty($st['collected_books'])): ?>
                           <ul class="pbr-books text-muted"><?php foreach ($st['collected_books'] as $bk): ?><li><?php echo htmlspecialchars($bk); ?></li><?php endforeach; ?></ul>
                        <?php else: ?><span class="text-muted">—</span><?php endif; ?>
                     </td>
                     <td class="text-nowrap">
                        <?php if ($st['status'] === 'pending'): ?>
                           <span class="badge bg-warning text-dark"><?php echo (int) $st['pending_qty']; ?> pending</span>
                        <?php else: ?>
                           <span class="badge bg-success">Collected</span>
                           <?php if ($st['last_collected_at'] !== ''): ?><div class="small text-muted mt-1"><?php echo htmlspecialchars(date('d M Y', strtotime($st['last_collected_at']))); ?></div><?php endif; ?>
                        <?php endif; ?>
                     </td>
                  </tr>
               <?php endforeach; endif; ?>
               </tbody>
            </table>
         <?php endif; ?>

         </div>
      </div>
   </div>
</div>
