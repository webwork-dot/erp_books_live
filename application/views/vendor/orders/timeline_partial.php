<?php
// Timeline partial - used by get_order_timeline (orders list) and can match order view design
date_default_timezone_set('Asia/Kolkata');
?>
<style>
.timeline-list-modal .timeline-item {
  border-left: 2px solid #28a745;
  padding-left: 10px;
  margin-left: 5px;
  margin-bottom: 15px;
  position: relative;
}
.timeline-list-modal .timeline-item:before {
  content: '';
  position: absolute;
  left: -6px;
  top: 0;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background: #28a745;
}
.timeline-list-modal .timeline-item.completed { border-left-color: #28a745; }
.timeline-list-modal .timeline-item.completed:before { background: #28a745; }
.timeline-list-modal .timeline-item.pending { border-left-color: #ffc107; }
.timeline-list-modal .timeline-item.pending:before { background: #ffc107; }
</style>
<div class="timeline-list-modal">
  <h6 class="mb-3"><?= htmlspecialchars($order_no) ?></h6>
  <?php
  if (empty($timeline_items) || !is_array($timeline_items)) {
    $od = $order_data[0];
    $order_date_display = '';
    if (!empty($od->order_date) && $od->order_date != '0000-00-00 00:00:00') {
      try {
        $date_obj = new DateTime($od->order_date);
        $date_obj->setTimezone(new DateTimeZone('Asia/Kolkata'));
        $order_date_display = $date_obj->format('D, M d, Y, h:i A');
      } catch (Exception $e) {
        $order_date_display = date('D, M d, Y, h:i A', strtotime($od->order_date));
      }
    } else {
      $order_date_display = date('D, M d, Y, h:i A', strtotime($od->order_date));
    }
    ?>
    <div class="timeline-item completed">
      <div><b>✔ Order Placed</b></div>
      <small class="text-muted"><?= htmlspecialchars($order_date_display) ?></small>
    </div>
    <?php
  } else {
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
      if (($who === '' || $from === '') && $notes !== '') {
        if (preg_match('/Who:\s*([^·]+)/i', $notes, $wm) && $who === '') {
          $who = trim($wm[1]);
        }
        if (preg_match('/From:\s*([^·]+)/i', $notes, $fm) && $from === '') {
          $from = trim($fm[1]);
        }
      }
      $from = preg_replace('/\s*\(::1\)\s*/', ' (localhost)', $from);
      $from = preg_replace('/\s*\(127\.0\.0\.1\)\s*/', ' (localhost)', $from);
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
  }
  ?>
</div>
