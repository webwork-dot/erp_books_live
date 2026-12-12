<?php
	$item = isset($item) && is_array($item) ? $item : array();
	$filters = isset($filters) && is_array($filters) ? $filters : array();
	$history = isset($history) && is_array($history) ? $history : array();
	$last_purchase = isset($last_purchase) && is_array($last_purchase) ? $last_purchase : array();
	$last_sale = isset($last_sale) && is_array($last_sale) ? $last_sale : array();
	$performance = isset($performance) && is_array($performance) ? $performance : array();
	$has_uniform_feature = !empty($has_uniform_feature);
	$placeholder_img = function_exists('vendor_product_fallback_image_url')
		? vendor_product_fallback_image_url()
		: base_url('assets/template/img/favicon.png');
	$vendor_logo_img = $placeholder_img;
	$img_url = $vendor_logo_img;
	$is_logo_fallback = TRUE;
	if (!empty($item['image_path'])) {
		$img_path = trim((string)$item['image_path']);
		$img_url = (strpos($img_path, 'http://') === 0 || strpos($img_path, 'https://') === 0)
			? $img_path
			: (rtrim(get_vendor_domain_url(), '/') . '/' . ltrim($img_path, '/'));
		$is_logo_fallback = FALSE;
	}
	$meta_bits = array();
	if (!empty($item['type_name']) && $item['type_name'] !== '-') {
		$meta_bits[] = $item['type_name'];
	}
	if (!empty($item['variation_key']) && $item['variation_key'] !== 'default') {
		$meta_bits[] = 'Size ' . $item['variation_key'];
	}
	if ($has_uniform_feature && !empty($item['school_name']) && $item['school_name'] !== '-') {
		$school_bit = $item['school_name'];
		if (!empty($item['branch_name']) && $item['branch_name'] !== '-') {
			$school_bit .= ' / ' . $item['branch_name'];
		}
		$meta_bits[] = $school_bit;
	}
	$fmt_money = function ($v) {
		if ($v === null || $v === '') {
			return '-';
		}
		return '₹ ' . number_format((float)$v, 2);
	};
	$base_qs = array(
		'item_type' => isset($filters['item_type']) ? $filters['item_type'] : '',
		'item_ref_id' => isset($filters['item_ref_id']) ? (int)$filters['item_ref_id'] : 0,
		'variation_key' => isset($filters['variation_key']) ? $filters['variation_key'] : 'default',
		'school_id' => isset($filters['school_id']) ? (int)$filters['school_id'] : 0,
		'branch_id' => isset($filters['branch_id']) ? (int)$filters['branch_id'] : 0,
		'warehouse_id' => isset($filters['warehouse_id']) ? (int)$filters['warehouse_id'] : 0
	);
	$warehouses = isset($warehouses) && is_array($warehouses) ? $warehouses : array();
	$filter_warehouse_id = isset($filters['warehouse_id']) ? (int)$filters['warehouse_id'] : 0;
	$back_wh_qs = $filter_warehouse_id > 0 ? ('?warehouse_id=' . $filter_warehouse_id) : '';
?>
<div class="stock-hist-page">
	<div class="d-flex align-items-center gap-2 mb-2">
		<a href="<?php echo base_url('products/stock_management' . $back_wh_qs); ?>" class="stock-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6 class="mb-0">Stock History</h6>
			<small class="text-muted">Ledger, purchases, sales &amp; performance</small>
		</div>
	</div>

	<style>
	.stock-back-btn {
		width: 32px;
		height: 32px;
		border-radius: 50%;
		border: 1px solid #cbd5e1;
		background: #fff;
		color: #334155;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		text-decoration: none;
		flex-shrink: 0;
		line-height: 1;
		font-size: 0.95rem;
	}
	.stock-back-btn:hover {
		background: #f8fafc;
		color: #0f172a;
		border-color: #94a3b8;
	}
	.stock-hist-page .sh-card {
		background: #fff;
		border: 1px solid #d8e0ea;
		border-radius: 6px;
		padding: 0.45rem 0.6rem;
		margin-bottom: 0.5rem;
	}
	.stock-hist-page .sh-top {
		display: flex;
		flex-wrap: wrap;
		gap: 0.55rem 0.75rem;
		align-items: flex-start;
		justify-content: space-between;
	}
	.stock-hist-page .sh-product {
		display: flex;
		gap: 0.5rem;
		align-items: flex-start;
		min-width: 0;
		flex: 1 1 200px;
	}
	.stock-hist-page .sh-thumb {
		width: 44px;
		height: 44px;
		object-fit: contain;
		border-radius: 4px;
		border: 1px solid #e2e8f0;
		background: #fff;
		flex: 0 0 auto;
		padding: 5px;
		box-sizing: border-box;
	}
	.stock-hist-page .sh-thumb.is-logo-fallback {
		filter: grayscale(1) contrast(0.95);
		opacity: 0.72;
	}
	.stock-hist-page .sh-name {
		font-size: 0.88rem;
		font-weight: 700;
		color: #0f172a;
		line-height: 1.25;
		margin: 0;
	}
	.stock-hist-page .sh-meta {
		font-size: 0.68rem;
		color: #64748b;
		line-height: 1.3;
	}
	.stock-hist-page .sh-balance {
		border: 1px solid #fdba74;
		background: #fff7ed;
		border-radius: 6px;
		padding: 0.35rem 0.55rem;
		text-align: right;
		min-width: 110px;
	}
	.stock-hist-page .sh-balance .lbl {
		display: block;
		font-size: 0.62rem;
		font-weight: 700;
		letter-spacing: .04em;
		text-transform: uppercase;
		color: #9a3412;
	}
	.stock-hist-page .sh-balance .val {
		font-size: 1.05rem;
		font-weight: 800;
		line-height: 1.2;
		color: <?php echo ((float)$current_qty <= 0) ? '#b91c1c' : '#0f172a'; ?>;
	}
	.stock-hist-page .sh-metrics {
		display: grid;
		grid-template-columns: repeat(3, minmax(0, 1fr));
		gap: 0.55rem;
		margin-top: 0.55rem;
		width: 100%;
	}
	@media (max-width: 900px) {
		.stock-hist-page .sh-metrics { grid-template-columns: 1fr; }
	}
	.stock-hist-page .sh-metric {
		border: 1px solid #e2e8f0;
		border-radius: 6px;
		padding: 0.45rem 0.6rem;
		background: #f8fafc;
		min-width: 0;
		display: flex;
		flex-direction: column;
		gap: 0.2rem;
		min-height: 72px;
	}
	.stock-hist-page .sh-metric .lbl {
		font-size: 0.62rem;
		font-weight: 700;
		letter-spacing: .05em;
		text-transform: uppercase;
		color: #64748b;
		line-height: 1.2;
	}
	.stock-hist-page .sh-metric .who {
		font-size: 0.78rem;
		font-weight: 650;
		color: #0f172a;
		line-height: 1.3;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
		overflow: hidden;
	}
	.stock-hist-page .sh-metric .who a {
		color: inherit;
		text-decoration: none;
	}
	.stock-hist-page .sh-metric .who a:hover {
		color: var(--vendor-primary, #7539ff);
		text-decoration: underline;
	}
	.stock-hist-page .sh-metric .who .sub {
		font-weight: 500;
		color: #64748b;
	}
	.stock-hist-page .sh-metric .sh-foot {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 0.5rem;
		margin-top: auto;
	}
	.stock-hist-page .sh-metric .when {
		font-size: 0.68rem;
		color: #94a3b8;
		line-height: 1.2;
	}
	.stock-hist-page .sh-metric .amt {
		font-size: 0.78rem;
		font-weight: 700;
		white-space: nowrap;
		padding: 0.1rem 0.4rem;
		border-radius: 4px;
	}
	.stock-hist-page .sh-metric .amt-buy {
		background: #dcfce7;
		color: #166534;
	}
	.stock-hist-page .sh-metric .amt-sell {
		background: #dbeafe;
		color: #1d4ed8;
	}
	.stock-hist-page .sh-metric .empty {
		font-size: 0.78rem;
		color: #94a3b8;
		margin-top: 0.15rem;
	}
	.stock-hist-page .sh-metric .perf-grid {
		display: grid;
		grid-template-columns: 1fr 1fr;
		gap: 0.35rem 0.75rem;
		margin-top: 0.1rem;
		width: 100%;
	}
	.stock-hist-page .sh-metric .perf-grid .cell .k {
		font-size: 0.62rem;
		color: #64748b;
		display: block;
		line-height: 1.15;
		margin-bottom: 0.05rem;
	}
	.stock-hist-page .sh-metric .perf-grid .cell .v {
		font-size: 0.9rem;
		font-weight: 750;
		color: #15803d;
		line-height: 1.2;
	}
	.stock-hist-page .sh-metric .perf-grid .cell .v-muted {
		font-size: 0.78rem;
		font-weight: 650;
		color: #334155;
	}
	.stock-hist-page .sh-filters {
		display: flex;
		flex-wrap: wrap;
		align-items: flex-end;
		gap: 0.4rem 0.55rem;
		width: 100%;
	}
	.stock-hist-page .sh-filters .sf {
		display: flex;
		flex-direction: column;
		min-width: 0;
		flex: 1 1 0;
	}
	.stock-hist-page .sh-filters label {
		font-size: 0.65rem;
		font-weight: 600;
		margin-bottom: 0.05rem;
		color: #475569;
	}
	.stock-hist-page .sh-filters .form-control-sm,
	.stock-hist-page .sh-filters .form-select-sm {
		height: 30px;
		min-height: 30px;
		padding: 0.15rem 0.4rem;
		font-size: 0.75rem;
		width: 100%;
	}
	.stock-hist-page .sh-filters .sf-actions {
		display: flex;
		align-items: center;
		gap: 0.35rem;
		height: 30px;
		flex: 0 0 auto;
	}
	.stock-hist-page .sh-filters .sf-actions .btn {
		height: 30px;
		min-height: 30px;
		padding: 0 0.7rem;
		font-size: 0.72rem;
		line-height: 1;
		display: inline-flex;
		align-items: center;
	}
	.stock-hist-page .ref-link {
		color: var(--vendor-primary, #7539ff);
		font-weight: 650;
		text-decoration: none;
	}
	.stock-hist-page .ref-link:hover {
		text-decoration: underline;
	}
	.stock-hist-page .sh-table-wrap {
		border: 1px solid #d8e0ea;
		border-radius: 6px;
		overflow: auto;
		background: #fff;
	}
	.stock-hist-page .sh-table-wrap .table {
		margin-bottom: 0;
		min-width: 780px;
		border-collapse: collapse;
	}
	.stock-hist-page .sh-table-wrap th,
	.stock-hist-page .sh-table-wrap td {
		padding: 0.28rem 0.4rem !important;
		font-size: 0.74rem;
		vertical-align: middle;
		border-color: #c5d0de !important;
		white-space: nowrap;
	}
	.stock-hist-page .sh-table-wrap thead th {
		background: var(--vendor-sidebar-bg, var(--vendor-primary, #1e293b)) !important;
		color: #fff !important;
		font-size: 0.65rem;
		text-transform: uppercase;
		letter-spacing: .03em;
		font-weight: 650;
	}
	.stock-hist-page .badge-in {
		display: inline-flex;
		align-items: center;
		gap: 0.15rem;
		background: #dcfce7;
		color: #166534;
		font-size: 0.68rem;
		font-weight: 700;
		padding: 0.1rem 0.35rem;
		border-radius: 3px;
	}
	.stock-hist-page .badge-out {
		display: inline-flex;
		align-items: center;
		gap: 0.15rem;
		background: #fee2e2;
		color: #b91c1c;
		font-size: 0.68rem;
		font-weight: 700;
		padding: 0.1rem 0.35rem;
		border-radius: 3px;
	}
	.stock-hist-page .ref-badge {
		display: inline-block;
		font-size: 0.65rem;
		font-weight: 650;
		padding: 0.1rem 0.35rem;
		border-radius: 3px;
		background: #e2e8f0;
		color: #334155;
		text-transform: capitalize;
	}
	.stock-hist-page .ref-badge.purchase { background: #dcfce7; color: #166534; }
	.stock-hist-page .ref-badge.order,
	.stock-hist-page .ref-badge.pos { background: #ffedd5; color: #9a3412; }
	.stock-hist-page .ref-badge.cancel { background: #fee2e2; color: #b91c1c; }
	.stock-hist-page .ref-badge.adjustment { background: #1e293b; color: #fff; }
	.stock-hist-page .ref-badge.import { background: #e0e7ff; color: #3730a3; }
	.stock-hist-page .ref-badge.opening { background: #dbeafe; color: #1d4ed8; }
	.stock-hist-page .sh-filters .sf-wh { flex: 1.2 1 140px; }
	.stock-hist-page .sh-tfoot td {
		background: #f8fafc;
		font-weight: 650;
		font-size: 0.74rem;
	}
	.stock-hist-page .sh-in { color: #166534; }
	.stock-hist-page .sh-out { color: #b91c1c; }
	</style>

	<div class="sh-card">
		<div class="sh-top">
			<div class="sh-product">
				<img
					src="<?php echo htmlspecialchars($img_url); ?>"
					alt=""
					class="sh-thumb<?php echo !empty($is_logo_fallback) ? ' is-favicon-fallback' : ''; ?>"
					data-vendor-logo="<?php echo htmlspecialchars($vendor_logo_img); ?>"
					onerror="<?php echo vendor_product_img_fallback_onerror(); ?>">
				<div class="min-w-0">
					<p class="sh-name"><?php echo htmlspecialchars((string)$item['product_name']); ?></p>
					<div class="sh-meta"><?php echo htmlspecialchars(implode(' · ', $meta_bits)); ?></div>
					<div class="sh-meta">Opening: <?php echo (int)round((float)$opening_qty); ?></div>
				</div>
			</div>
			<div class="sh-balance">
				<span class="lbl">Stock Balance</span>
				<span class="val"><?php echo number_format((float)$current_qty, 0); ?></span>
			</div>
		</div>
		<?php
			$has_purchase = !empty($last_purchase['rate']) || (!empty($last_purchase['vendor_name']) && $last_purchase['vendor_name'] !== '-');
			$has_sale = !empty($last_sale['price']) || (!empty($last_sale['customer_name']) && $last_sale['customer_name'] !== '-');
			$purchase_title = isset($last_purchase['vendor_name']) ? (string)$last_purchase['vendor_name'] : '';
			if (!empty($last_purchase['po_no'])) {
				$purchase_title .= ' (' . $last_purchase['po_no'] . ')';
			}
			$sale_title = isset($last_sale['customer_name']) ? (string)$last_sale['customer_name'] : '';
			if (!empty($last_sale['order_no'])) {
				$sale_title .= ' (' . $last_sale['order_no'] . ')';
			}
		?>
		<div class="sh-metrics">
			<div class="sh-metric">
				<div class="lbl">Last Purchase</div>
				<?php if ($has_purchase): ?>
					<div class="who" title="<?php echo htmlspecialchars($purchase_title); ?>">
						<?php echo htmlspecialchars((string)$last_purchase['vendor_name']); ?>
						<?php if (!empty($last_purchase['po_no'])): ?>
							<?php if (!empty($last_purchase['po_url'])): ?>
								<span class="sub">(<a href="<?php echo htmlspecialchars((string)$last_purchase['po_url']); ?>"><?php echo htmlspecialchars((string)$last_purchase['po_no']); ?></a>)</span>
							<?php else: ?>
								<span class="sub">(<?php echo htmlspecialchars((string)$last_purchase['po_no']); ?>)</span>
							<?php endif; ?>
						<?php endif; ?>
					</div>
					<div class="sh-foot">
						<span class="when"><?php echo htmlspecialchars((string)(isset($last_purchase['date']) ? $last_purchase['date'] : '-')); ?></span>
						<span class="amt amt-buy"><?php echo $fmt_money(isset($last_purchase['rate']) ? $last_purchase['rate'] : null); ?></span>
					</div>
				<?php else: ?>
					<div class="empty">No purchase yet</div>
				<?php endif; ?>
			</div>
			<div class="sh-metric">
				<div class="lbl">Last Sale</div>
				<?php if ($has_sale): ?>
					<div class="who" title="<?php echo htmlspecialchars($sale_title); ?>">
						<?php echo htmlspecialchars((string)$last_sale['customer_name']); ?>
						<?php if (!empty($last_sale['order_no'])): ?>
							<?php if (!empty($last_sale['order_url'])): ?>
								<span class="sub">(<a href="<?php echo htmlspecialchars((string)$last_sale['order_url']); ?>"><?php echo htmlspecialchars((string)$last_sale['order_no']); ?></a>)</span>
							<?php else: ?>
								<span class="sub">(<?php echo htmlspecialchars((string)$last_sale['order_no']); ?>)</span>
							<?php endif; ?>
						<?php endif; ?>
					</div>
					<div class="sh-foot">
						<span class="when"><?php echo htmlspecialchars((string)(isset($last_sale['date']) ? $last_sale['date'] : '-')); ?></span>
						<span class="amt amt-sell"><?php echo $fmt_money(isset($last_sale['price']) ? $last_sale['price'] : null); ?></span>
					</div>
				<?php else: ?>
					<div class="empty">No sale yet</div>
				<?php endif; ?>
			</div>
			<div class="sh-metric">
				<div class="lbl">Performance Metrics</div>
				<div class="perf-grid">
					<div class="cell">
						<span class="k">Avg. Profit</span>
						<span class="v"><?php echo $fmt_money(isset($performance['avg_profit']) ? $performance['avg_profit'] : null); ?></span>
					</div>
					<div class="cell">
						<span class="k">Margin</span>
						<span class="v"><?php echo isset($performance['margin_pct']) ? number_format((float)$performance['margin_pct'], 1) . '%' : '-'; ?></span>
					</div>
					<div class="cell">
						<span class="k">Avg. Acquisition</span>
						<span class="v v-muted"><?php echo $fmt_money(isset($performance['avg_acquisition']) ? $performance['avg_acquisition'] : null); ?></span>
					</div>
					<div class="cell">
						<span class="k">Avg. Selling</span>
						<span class="v v-muted"><?php echo $fmt_money(isset($performance['avg_selling']) ? $performance['avg_selling'] : null); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="sh-card">
		<form method="get" action="<?php echo base_url('products/stock_management/history'); ?>" class="sh-filters">
			<?php foreach ($base_qs as $k => $v): ?>
				<?php if ($k === 'warehouse_id') { continue; } ?>
				<input type="hidden" name="<?php echo htmlspecialchars($k); ?>" value="<?php echo htmlspecialchars((string)$v); ?>">
			<?php endforeach; ?>
			<div class="sf sf-wh">
				<label>Warehouse</label>
				<select name="warehouse_id" class="form-select form-select-sm">
					<option value="0" <?php echo ($filter_warehouse_id <= 0) ? 'selected' : ''; ?>>All Warehouses</option>
					<?php foreach ($warehouses as $w): ?>
						<option value="<?php echo (int)$w['id']; ?>" <?php echo ($filter_warehouse_id === (int)$w['id']) ? 'selected' : ''; ?>>
							<?php echo htmlspecialchars((string)$w['name']); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="sf sf-date">
				<label>From</label>
				<input type="date" name="date_from" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)(isset($filters['date_from']) ? $filters['date_from'] : '')); ?>">
			</div>
			<div class="sf sf-date">
				<label>To</label>
				<input type="date" name="date_to" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)(isset($filters['date_to']) ? $filters['date_to'] : '')); ?>">
			</div>
			<div class="sf sf-dir">
				<label>Type</label>
				<select name="direction" class="form-select form-select-sm">
					<option value="ALL" <?php echo ((string)$filters['direction'] === 'ALL') ? 'selected' : ''; ?>>All Types</option>
					<option value="IN" <?php echo ((string)$filters['direction'] === 'IN') ? 'selected' : ''; ?>>Stock In</option>
					<option value="OUT" <?php echo ((string)$filters['direction'] === 'OUT') ? 'selected' : ''; ?>>Stock Out</option>
				</select>
			</div>
			<div class="sf sf-ref">
				<label>Reference</label>
				<select name="ref_type" class="form-select form-select-sm">
					<?php
						$ref = isset($filters['ref_type']) ? (string)$filters['ref_type'] : 'all';
						$ref_opts = array('all' => 'All References', 'purchase' => 'Purchase', 'order' => 'Sales Order', 'pos' => 'POS', 'adjust' => 'Adjustment', 'import' => 'Import', 'opening' => 'Opening');
						foreach ($ref_opts as $rk => $rl):
					?>
						<option value="<?php echo htmlspecialchars($rk); ?>" <?php echo ($ref === $rk) ? 'selected' : ''; ?>><?php echo htmlspecialchars($rl); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="sf-actions">
				<button type="submit" class="btn btn-sm btn-primary">Apply</button>
				<a href="<?php echo base_url('products/stock_management/history?' . http_build_query($base_qs)); ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
			</div>
		</form>
	</div>

	<div class="sh-table-wrap mb-2">
		<table class="table table-sm table-bordered">
			<thead>
				<tr>
					<th>Sr.</th>
					<th>Date &amp; Time</th>
					<th>Warehouse</th>
					<th>Type</th>
					<th>Qty</th>
					<th>Balance</th>
					<th>Reference</th>
					<th>Ref Type</th>
					<th>By</th>
					<th>Remarks</th>
				</tr>
			</thead>
			<tbody>
				<?php if (!empty($history)): ?>
					<?php foreach ($history as $row): ?>
						<tr>
							<td><?php echo (int)$row['sr']; ?></td>
							<td><?php echo htmlspecialchars((string)$row['created_at']); ?></td>
							<td><?php echo htmlspecialchars((string)(isset($row['warehouse_name']) ? $row['warehouse_name'] : '-')); ?></td>
							<td>
								<?php if ($row['direction'] === 'IN'): ?>
									<span class="badge-in">&darr; IN</span>
								<?php else: ?>
									<span class="badge-out">&uarr; OUT</span>
								<?php endif; ?>
							</td>
							<td><?php echo number_format((float)$row['qty'], 0); ?></td>
							<td><?php echo number_format((float)$row['qty_after'], 0); ?></td>
							<td>
								<?php if (!empty($row['reference_url'])): ?>
									<a class="ref-link" href="<?php echo htmlspecialchars((string)$row['reference_url']); ?>"><?php echo htmlspecialchars((string)$row['reference']); ?></a>
								<?php else: ?>
									<?php echo htmlspecialchars((string)$row['reference']); ?>
								<?php endif; ?>
							</td>
							<td><span class="ref-badge <?php echo htmlspecialchars((string)$row['source']); ?>"><?php echo htmlspecialchars((string)$row['source']); ?></span></td>
							<td><?php echo htmlspecialchars((string)($row['actor'] !== '' ? $row['actor'] : '-')); ?></td>
							<td style="max-width:160px; white-space:normal;"><?php echo htmlspecialchars((string)($row['remarks'] !== '' ? $row['remarks'] : '-')); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php else: ?>
					<tr>
						<td colspan="10" class="text-center text-muted py-3">No history found for this item</td>
					</tr>
				<?php endif; ?>
			</tbody>
			<?php if (!empty($history) || (float)$total_in > 0 || (float)$total_out > 0): ?>
			<tfoot>
				<tr class="sh-tfoot">
					<td colspan="4">Totals</td>
					<td colspan="6">
						<span class="sh-in">&darr; IN: <?php echo number_format((float)$total_in, 0); ?></span>
						&nbsp;&nbsp;
						<span class="sh-out">&uarr; OUT: <?php echo number_format((float)$total_out, 0); ?></span>
					</td>
				</tr>
			</tfoot>
			<?php endif; ?>
		</table>
	</div>

	<?php if (!empty($total_pages) && (int)$total_pages > 1): ?>
	<div class="d-flex justify-content-end mb-1">
		<nav>
			<ul class="pagination pagination-sm mb-0">
				<?php
					$page_params = array_merge($base_qs, array(
						'direction' => isset($filters['direction']) ? $filters['direction'] : 'ALL',
						'ref_type' => isset($filters['ref_type']) ? $filters['ref_type'] : 'all',
						'date_from' => isset($filters['date_from']) ? $filters['date_from'] : '',
						'date_to' => isset($filters['date_to']) ? $filters['date_to'] : ''
					));
					$cp = (int)$current_page;
					$tp = (int)$total_pages;
				?>
				<?php if ($cp > 1): ?>
					<li class="page-item"><a class="page-link" href="<?php echo base_url('products/stock_management/history?' . http_build_query(array_merge($page_params, array('page' => $cp - 1)))); ?>">Prev</a></li>
				<?php endif; ?>
				<?php for ($p = max(1, $cp - 2); $p <= min($tp, $cp + 2); $p++): ?>
					<li class="page-item <?php echo ($p === $cp) ? 'active' : ''; ?>">
						<a class="page-link" href="<?php echo base_url('products/stock_management/history?' . http_build_query(array_merge($page_params, array('page' => $p)))); ?>"><?php echo $p; ?></a>
					</li>
				<?php endfor; ?>
				<?php if ($cp < $tp): ?>
					<li class="page-item"><a class="page-link" href="<?php echo base_url('products/stock_management/history?' . http_build_query(array_merge($page_params, array('page' => $cp + 1)))); ?>">Next</a></li>
				<?php endif; ?>
			</ul>
		</nav>
	</div>
	<?php endif; ?>
</div>
