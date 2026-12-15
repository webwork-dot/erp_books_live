<?php
// Timeline partial - used by get_order_timeline (orders list)
date_default_timezone_set('Asia/Kolkata');

$od = !empty($order_data) && isset($order_data[0]) ? $order_data[0] : null;
$summary_source = '';
$summary_delivery = '';
$summary_payment = '';
$summary_payment_paid = false;
$summary_customer = '';

if ($od) {
  $src_raw = isset($od->source) ? strtolower(trim((string)$od->source)) : 'web';
  $summary_source = $src_raw === 'pos' ? 'POS Counter' : (($src_raw === 'app' || $src_raw === 'android' || $src_raw === 'ios') ? 'App' : 'Website');

  $dm = '';
  if (!empty($od->delivery_type)) {
    $dt = strtolower(trim((string)$od->delivery_type));
    if ($dt === 'pickup' || $dt === 'store') $dm = 'Collect at Store';
    elseif ($dt === 'school') $dm = 'Deliver at School';
    elseif ($dt === 'stall' || $dt === 'at_stall' || $dt === 'at-stall') $dm = 'At Stall';
    elseif ($dt === 'delivery' || $dt === 'home') $dm = 'Deliver at Home';
  }
  if ($dm === '' && !empty($od->is_deliver_at_school)) $dm = 'Deliver at School';
  if ($dm === '') $dm = 'Deliver at Home';
  $summary_delivery = $dm;

  $pm_raw = isset($od->payment_method) ? strtolower(trim((string)$od->payment_method)) : '';
  $ps_raw = isset($od->payment_status) ? strtolower(trim((string)$od->payment_status)) : '';
  $is_pay_later = in_array($pm_raw, array('payment_at_school', 'payment_at_scho', 'pay_later'), true)
    || in_array($ps_raw, array('payment_at_school', 'payment_at_scho', 'pay_later'), true);
  if ($is_pay_later) {
    $pm_label = 'Pay Later';
  } elseif ($pm_raw === 'cod') {
    $pm_label = 'Cash on Delivery';
  } elseif ($pm_raw !== '' && $pm_raw !== 'pending') {
    $pm_label = ucwords(str_replace('_', ' ', $pm_raw));
  } else {
    $pm_label = 'Online';
  }

  $has_payment_event = false;
  if (!empty($timeline_items) && is_array($timeline_items)) {
    foreach ($timeline_items as $_ti) {
      if (!empty($_ti['status']) && stripos((string)$_ti['status'], 'Payment Marked') !== false) {
        $has_payment_event = true;
        break;
      }
    }
  }
  $summary_payment_paid = in_array($ps_raw, array('paid', 'captured'), true)
    || ($ps_raw === 'success' && ((!$is_pay_later && $pm_raw !== 'cod') || $has_payment_event));
  $summary_payment = $pm_label . ' · ' . ($summary_payment_paid ? 'Paid' : ($ps_raw === 'failed' ? 'Failed' : 'Pending'));

  if (!empty($od->user_name)) {
    $summary_customer = trim((string)$od->user_name);
  }
}

// Extract who marked payment & who marked delivery for quick audit badges
$payment_marked_by = '';
$delivery_marked_by = '';
if (!empty($timeline_items) && is_array($timeline_items)) {
  foreach ($timeline_items as $_ti) {
    $_st = isset($_ti['status']) ? (string)$_ti['status'] : '';
    $_who = !empty($_ti['who']) ? trim((string)$_ti['who']) : '';
    if ($_who === '' && !empty($_ti['notes']) && preg_match('/Who:\s*([^·]+)/i', (string)$_ti['notes'], $_wm)) {
      $_who = trim($_wm[1]);
    }
    if ($_who !== '') {
      if (stripos($_st, 'Payment') !== false && $payment_marked_by === '') {
        $payment_marked_by = $_who;
      }
      if ((stripos($_st, 'Delivered') !== false || stripos($_st, 'Delivery') !== false) && $delivery_marked_by === '') {
        $delivery_marked_by = $_who;
      }
    }
  }
}
?>
<style>
.tl-wrap {
  font-family: inherit;
}
.tl-header {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  padding: 12px 14px;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  margin-bottom: 16px;
}
.tl-order-id {
  font-size: 15px;
  font-weight: 700;
  color: #0f172a;
  letter-spacing: 0.2px;
}
.tl-pills {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}
.tl-pill {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 3px 9px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 600;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  color: #334155;
}
.tl-pill.paid {
  background: #ecfdf5;
  border-color: #a7f3d0;
  color: #065f46;
}
.tl-pill.pending {
  background: #fffbeb;
  border-color: #fde68a;
  color: #92400e;
}
.tl-audit-bar {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 14px;
}
.tl-audit-chip {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 5px 10px;
  border-radius: 8px;
  font-size: 12px;
  background: #eff6ff;
  border: 1px solid #bfdbfe;
  color: #1e40af;
}
.tl-list {
  position: relative;
  padding-left: 28px;
  margin: 0;
}
.tl-list::before {
  content: '';
  position: absolute;
  left: 11px;
  top: 6px;
  bottom: 6px;
  width: 2px;
  background: #e2e8f0;
}
.tl-step {
  position: relative;
  margin-bottom: 14px;
}
.tl-step:last-child {
  margin-bottom: 0;
}
.tl-dot {
  position: absolute;
  left: -28px;
  top: 2px;
  width: 24px;
  height: 24px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 11px;
  color: #ffffff;
  background: #16a34a;
  box-shadow: 0 0 0 3px #ffffff;
}
.tl-step.is-pending .tl-dot { background: #f59e0b; }
.tl-step.is-payment .tl-dot { background: #2563eb; }
.tl-step.is-delivery .tl-dot { background: #0d9488; }
.tl-step.is-cancelled .tl-dot { background: #dc2626; }
.tl-step.is-refunded .tl-dot { background: #16a34a; }
.tl-detail-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 5px;
  margin-top: 6px;
}
.tl-detail-chip {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 2px 8px;
  border-radius: 6px;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  font-size: 11.5px;
  color: #334155;
  line-height: 1.4;
}
.tl-detail-chip .k {
  color: #64748b;
  font-weight: 600;
}
.tl-detail-chip .v {
  color: #0f172a;
  font-weight: 600;
}
.tl-note-line {
  margin-top: 6px;
  font-size: 12px;
  color: #475569;
  background: #f8fafc;
  border-left: 2.5px solid #cbd5e1;
  padding: 4px 8px;
  border-radius: 0 5px 5px 0;
}
.tl-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  padding: 10px 12px;
}
.tl-card-top {
  display: flex;
  flex-wrap: wrap;
  align-items: baseline;
  justify-content: space-between;
  gap: 6px;
}
.tl-title {
  font-size: 13.5px;
  font-weight: 700;
  color: #0f172a;
}
.tl-date {
  font-size: 12px;
  color: #64748b;
  white-space: nowrap;
}
.tl-meta {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  margin-top: 6px;
}
.tl-meta-tag {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  font-size: 12px;
  padding: 2px 8px;
  border-radius: 6px;
  background: #f1f5f9;
  color: #334155;
}
.tl-meta-tag.actor {
  background: #eef2ff;
  color: #3730a3;
  font-weight: 600;
}
.tl-notes {
  margin-top: 6px;
  font-size: 12.5px;
  color: #475569;
  line-height: 1.45;
}
</style>

<?php
  $summary_phone = ($od && !empty($od->user_phone)) ? trim((string)$od->user_phone) : '';
  $summary_email = ($od && !empty($od->user_email)) ? trim((string)$od->user_email) : (($od && !empty($od->email)) ? trim((string)$od->email) : '');
  $timeline_embed = !empty($timeline_embed);
?>
<div class="tl-wrap<?= $timeline_embed ? ' is-embed' : '' ?>">
  <?php if (!$timeline_embed): ?>
  <div class="tl-header">
    <div style="width:100%;">
      <div class="tl-order-id">Order Number:- <?= htmlspecialchars($order_no) ?></div>
      <div class="d-flex flex-wrap align-items-center gap-3 mt-1 text-muted" style="font-size:12.5px;">
        <?php if ($summary_customer !== ''): ?>
          <span>Customer: <strong class="text-dark"><?= htmlspecialchars($summary_customer) ?></strong></span>
        <?php endif; ?>
        <?php if ($summary_phone !== ''): ?>
          <span>Phone: <strong class="text-dark"><?= htmlspecialchars($summary_phone) ?></strong></span>
        <?php endif; ?>
        <?php if ($summary_email !== ''): ?>
          <span>Email: <strong class="text-dark"><?= htmlspecialchars($summary_email) ?></strong></span>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php if ($payment_marked_by !== '' || $delivery_marked_by !== ''): ?>
    <div class="tl-audit-bar">
      <?php if ($payment_marked_by !== ''): ?>
        <span class="tl-audit-chip"><i class="fa fa-check-circle"></i> Payment marked by: <strong><?= htmlspecialchars($payment_marked_by) ?></strong></span>
      <?php endif; ?>
      <?php if ($delivery_marked_by !== ''): ?>
        <span class="tl-audit-chip"><i class="fa fa-truck"></i> Delivery marked by: <strong><?= htmlspecialchars($delivery_marked_by) ?></strong></span>
      <?php endif; ?>
    </div>
  <?php endif; ?>
  <?php endif; ?>

  <div class="tl-list">
  <?php
  if (empty($timeline_items) || !is_array($timeline_items)) {
    $order_date_display = '';
    if ($od && !empty($od->order_date) && $od->order_date != '0000-00-00 00:00:00') {
      try {
        $date_obj = new DateTime($od->order_date);
        $date_obj->setTimezone(new DateTimeZone('Asia/Kolkata'));
        $order_date_display = $date_obj->format('D, M d, Y, h:i A');
      } catch (Exception $e) {
        $order_date_display = date('D, M d, Y, h:i A', strtotime($od->order_date));
      }
    }
    ?>
    <div class="tl-step">
      <div class="tl-dot"><i class="fa fa-check"></i></div>
      <div class="tl-card">
        <div class="tl-card-top">
          <span class="tl-title">Order Placed</span>
          <span class="tl-date"><?= htmlspecialchars($order_date_display) ?></span>
        </div>
      </div>
    </div>
    <?php
  } else {
    foreach ($timeline_items as $item) {
      $status_text = isset($item['status']) ? (string)$item['status'] : '';
      $raw_notes_check = isset($item['notes']) ? (string)$item['notes'] : '';
      $is_refund_step = (stripos($status_text, 'Refund') !== false)
        || (stripos($raw_notes_check, 'Marked as Refunded') !== false);
      if ($is_refund_step) {
        $status_text = 'Refunded';
      }
      $step_class = !empty($item['completed']) ? 'is-completed' : 'is-pending';
      $icon_class = 'fa-check';
      if ($is_refund_step) {
        $step_class = 'is-refunded';
        $icon_class = 'fa-undo';
      } elseif (stripos($status_text, 'Cancel') !== false) {
        $step_class = 'is-cancelled';
        $icon_class = 'fa-times';
      } elseif (stripos($status_text, 'Payment') !== false) {
        $step_class = 'is-payment';
        $icon_class = 'fa-inr';
      } elseif (stripos($status_text, 'Deliver') !== false || stripos($status_text, 'Ship') !== false || stripos($status_text, 'Courier') !== false) {
        $step_class = 'is-delivery';
        $icon_class = 'fa-truck';
      } elseif (stripos($status_text, 'Placed') !== false) {
        $icon_class = 'fa-shopping-bag';
      }

      $display_date = '';
      if (!empty($item['date']) && $item['date'] != '0000-00-00 00:00:00') {
        try {
          $date_obj = new DateTime($item['date']);
          $date_obj->setTimezone(new DateTimeZone('Asia/Kolkata'));
          $display_date = $date_obj->format('D, M d, Y, h:i A');
        } catch (Exception $e) {
          $display_date = date('D, M d, Y, h:i A', strtotime($item['date']));
        }
      }

      $who = !empty($item['who']) ? trim((string)$item['who']) : '';
      $from = !empty($item['from']) ? trim((string)$item['from']) : '';
      $notes = !empty($item['notes']) ? trim((string)$item['notes']) : '';
      if (($who === '' || $from === '') && $notes !== '') {
        if (preg_match('/Who:\s*([^·]+)/i', $notes, $wm) && $who === '') {
          $who = trim($wm[1]);
        }
        if (preg_match('/From:\s*([^·]+)/i', $notes, $fm) && $from === '') {
          $from = trim($fm[1]);
        }
      }
      $who = preg_replace('/\s*\(user\s*#?\s*\d+\)\s*/i', '', $who);
      $who = trim($who);
      $from = preg_replace('/\s*\((::1|127\.0\.0\.1|localhost)\)\s*/i', '', $from);
      $from = trim($from);
      if (strcasecmp($from, 'web') === 0) {
        $from = 'Website';
      }

      $detail_chips = array();
      $note_lines = array();
      $seen_keys = array();
      if ($notes !== '') {
        $note_parts = preg_split('/\s*·\s*/u', $notes);
        foreach ($note_parts as $np) {
          $np = trim($np);
          if ($np === '') continue;
          if (preg_match('/^(Who|When|From)\s*:/i', $np)) continue;
          // Skip internal/raw POS remark tokens
          if (preg_match('/^POS for Books\s*:/i', $np)) continue;
          if (preg_match('/^delivery\s*=\s*\w+$/i', $np)) continue;
          if (strcasecmp($np, 'payment pending') === 0) continue;
          // Avoid repeating summary fields already shown in header for Order Placed
          if (stripos($status_text, 'Order Placed') !== false && preg_match('/^(Source|Customer)\s*:/i', $np)) continue;

          // Normalize "Marked as Refunded — ₹2,148.00" -> Amount: ₹2,148.00
          if (preg_match('/^Marked as Refunded\s*[—–-]\s*(.+)$/iu', $np, $rm)) {
            $np = 'Amount: ' . trim($rm[1]);
          }

          if (preg_match('/^([^:]{2,24})\s*:\s*(.+)$/u', $np, $kv)) {
            $k = trim($kv[1]);
            $v = trim($kv[2]);
            $k_low = strtolower($k);
            // Deduplicate Payable when Amount is already shown
            if ($k_low === 'payable' && isset($seen_keys['amount'])) continue;
            if (isset($seen_keys[$k_low])) continue;
            $seen_keys[$k_low] = true;

            // Friendly value formatting
            if ($k_low === 'payment' && strcasecmp($v, 'CASH') === 0) {
              $v = 'Cash';
            } elseif ($k_low === 'delivery' && strcasecmp($v, 'At store') === 0) {
              $v = 'Collect at Store';
            } elseif ($k_low === 'ref') {
              $k = 'Ref / UTR';
            }

            if ($k_low === 'note' || $k_low === 'reason') {
              $note_lines[] = $k . ': ' . $v;
            } else {
              $detail_chips[] = array('k' => $k, 'v' => $v);
            }
          } else {
            $note_lines[] = $np;
          }
        }
      }
      ?>
      <div class="tl-step <?= $step_class ?>">
        <div class="tl-dot"><i class="fa <?= $icon_class ?>"></i></div>
        <div class="tl-card">
          <div class="tl-card-top">
            <span class="tl-title"><?= htmlspecialchars($status_text) ?></span>
            <?php if ($display_date !== ''): ?>
              <span class="tl-date"><?= htmlspecialchars($display_date) ?></span>
            <?php endif; ?>
          </div>
          <?php if ($who !== '' || $from !== ''): ?>
            <div class="tl-meta">
              <?php if ($who !== ''): ?>
                <span class="tl-meta-tag actor"><i class="fa fa-user"></i> By: <?= htmlspecialchars($who) ?></span>
              <?php endif; ?>
              <?php if ($from !== ''): ?>
                <span class="tl-meta-tag"><i class="fa fa-desktop"></i> <?= htmlspecialchars($from) ?></span>
              <?php endif; ?>
            </div>
          <?php endif; ?>
          <?php if (!empty($detail_chips)): ?>
            <div class="tl-detail-chips">
              <?php foreach ($detail_chips as $chip): ?>
                <span class="tl-detail-chip"><span class="k"><?= htmlspecialchars($chip['k']) ?>:</span> <span class="v"><?= htmlspecialchars($chip['v']) ?></span></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <?php if (!empty($note_lines)): ?>
            <?php foreach ($note_lines as $nl): ?>
              <div class="tl-note-line"><?= htmlspecialchars($nl) ?></div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
      <?php
    }
  }
  ?>
  </div>
</div>
