<?php
$period = isset($period) && is_array($period) ? $period : array('label' => '');
$groups = isset($groups) && is_array($groups) ? $groups : array();
$unassigned = isset($unassigned) && is_array($unassigned) ? $unassigned : array();
$covered = isset($covered) && is_array($covered) ? $covered : array();
$lines = isset($lines) && is_array($lines) ? $lines : array();
$companies = isset($companies) ? $companies : array();
$warehouses = isset($warehouses) ? $warehouses : array();
$filters = isset($filters) && is_array($filters) ? $filters : array();
$filter_options = isset($filter_options) && is_array($filter_options) ? $filter_options : array();
$publishers = isset($filter_options['publishers']) ? $filter_options['publishers'] : array();
$grades = isset($filter_options['grades']) ? $filter_options['grades'] : array();
$booksets = isset($filter_options['booksets']) ? $filter_options['booksets'] : array();
$types = isset($filter_options['types']) ? $filter_options['types'] : array();
$fmt_qty = function ($n) {
	return htmlspecialchars(rtrim(rtrim(number_format((float) $n, 3, '.', ''), '0'), '.'));
};
$selected = function ($current, $value) {
	return (string) $current === (string) $value ? 'selected' : '';
};
ob_start();
?>
<a href="<?php echo base_url('purchase-in/requirements'); ?>" class="btn btn-outline-primary btn-sm">Back to requirements</a>
<?php
$actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Review Purchase',
	'subtitle' => 'Home · Purchase · School requirements · ' . (isset($period['label']) ? $period['label'] : ''),
	'back_url' => base_url('purchase-in/requirements'),
	'actions_html' => $actions,
));
$has_requirement = !empty($lines) || !empty($booksets) || !empty($groups) || !empty($unassigned) || !empty($covered);
?>

<?php if (!$has_requirement): ?>
	<div class="erp-table-card card">
		<div class="card-body">
			<p class="mb-0">Enter how many sets each school needs, then come back here. Products without a set count are not ordered.</p>
		</div>
	</div>
<?php else: ?>
	<form method="get" action="<?php echo base_url('purchase-in/requirements/review'); ?>" class="erp-filter-bar">
		<div class="erp-filter-row">
			<div class="erp-filter-field">
				<label class="erp-filter-label">Publisher</label>
				<select name="publisher_id" class="form-select">
					<option value="">All publishers</option>
					<?php foreach ($publishers as $id => $name): ?>
						<option value="<?php echo (int) $id; ?>" <?php echo $selected(isset($filters['publisher_id']) ? $filters['publisher_id'] : '', $id); ?>><?php echo htmlspecialchars($name); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="erp-filter-field">
				<label class="erp-filter-label">Warehouse</label>
				<select name="warehouse_id" class="form-select">
					<option value="">All warehouses</option>
					<?php foreach ($warehouses as $wh): ?>
						<option value="<?php echo (int) $wh['id']; ?>" <?php echo $selected(isset($filters['warehouse_id']) ? $filters['warehouse_id'] : '', $wh['id']); ?>><?php echo htmlspecialchars($wh['warehouse_name']); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="erp-filter-field">
				<label class="erp-filter-label">Grade</label>
				<select name="grade_id" class="form-select">
					<option value="">All grades</option>
					<?php foreach ($grades as $id => $name): ?>
						<option value="<?php echo (int) $id; ?>" <?php echo $selected(isset($filters['grade_id']) ? $filters['grade_id'] : '', $id); ?>><?php echo htmlspecialchars($name); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="erp-filter-field">
				<label class="erp-filter-label">Bookset</label>
				<select name="bookset_id" class="form-select">
					<option value="">All booksets</option>
					<?php foreach ($booksets as $id => $name): ?>
						<option value="<?php echo (int) $id; ?>" <?php echo $selected(isset($filters['bookset_id']) ? $filters['bookset_id'] : '', $id); ?>><?php echo htmlspecialchars($name); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="erp-filter-field">
				<label class="erp-filter-label">Type</label>
				<select name="type" class="form-select">
					<option value="">All types</option>
					<?php foreach ($types as $id => $name): ?>
						<option value="<?php echo htmlspecialchars($id); ?>" <?php echo $selected(isset($filters['type']) ? $filters['type'] : '', $id); ?>><?php echo htmlspecialchars($name); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="erp-filter-actions">
				<button type="submit" class="btn btn-primary btn-sm">Filter</button>
				<a href="<?php echo base_url('purchase-in/requirements/review'); ?>" class="btn btn-outline-secondary btn-sm" title="Reset">
					<i class="isax isax-refresh"></i>
				</a>
			</div>
		</div>
	</form>

	<form method="post" action="<?php echo base_url('purchase-in/requirements/po'); ?>" id="reqPoForm">
		<?php foreach (array('publisher_id', 'warehouse_id', 'grade_id', 'bookset_id', 'type') as $filter_key): ?>
			<input type="hidden" name="<?php echo $filter_key; ?>" value="<?php echo htmlspecialchars((string) (isset($filters[$filter_key]) ? $filters[$filter_key] : '')); ?>">
		<?php endforeach; ?>
		<div class="erp-table-card card">
			<div class="erp-table-card-head">
				<h6>Requirement and stock</h6>
				<div class="erp-table-meta"><?php echo count($lines); ?> products</div>
				<?php if (!empty($lines)): ?>
					<div class="erp-table-actions">
						<button type="submit" class="btn btn-primary btn-sm" id="reqAddPo" disabled>
							<i class="isax isax-add me-1"></i>Add purchase order
						</button>
					</div>
				<?php endif; ?>
			</div>
			<div class="card-body pt-0">
				<?php if (empty($lines)): ?>
					<p class="mb-0">No products match these filters.</p>
				<?php else: ?>
					<p class="text-muted small mb-2">Tick the products to buy. The purchase order opens with each product and the quantity still to order, which you can change before saving.</p>
					<div class="table-responsive">
						<table class="table table-bordered table-hover align-middle erp-table mb-0">
							<thead>
								<tr>
									<th style="width:36px;" class="text-center">
										<input type="checkbox" class="form-check-input m-0" id="reqPickAll" title="Select all" aria-label="Select all">
									</th>
									<th>Product</th>
									<th>Type</th>
									<th>Publisher</th>
									<th class="text-end">Mandatory required</th>
									<th class="text-end">Optional required</th>
									<th class="text-end">In stock</th>
									<th class="text-end">Covered by stock</th>
									<th class="text-end">Still to order</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($lines as $line): ?>
									<?php
									$type_badge = 'erp-badge-gray';
									if ($line['product_type'] === 'textbook') {
										$type_badge = 'erp-badge-blue';
									} elseif ($line['product_type'] === 'notebook') {
										$type_badge = 'erp-badge-green';
									} elseif ($line['product_type'] === 'stationery') {
										$type_badge = 'erp-badge-amber';
									}
									?>
									<tr>
										<td class="text-center">
											<input type="checkbox" class="form-check-input m-0 req-pick" name="line_key[]" value="<?php echo htmlspecialchars((string) $line['line_key']); ?>" aria-label="<?php echo htmlspecialchars($line['product_name']); ?>">
										</td>
										<td><?php echo htmlspecialchars($line['product_name']); ?></td>
										<td><span class="erp-badge <?php echo $type_badge; ?>"><?php echo htmlspecialchars($line['type_label']); ?></span></td>
										<td><?php echo htmlspecialchars($line['publisher_name'] !== '' ? $line['publisher_name'] : '—'); ?></td>
										<td class="text-end"><?php echo $fmt_qty(isset($line['mandatory_qty']) ? $line['mandatory_qty'] : 0); ?></td>
										<td class="text-end"><?php echo $fmt_qty(isset($line['optional_qty']) ? $line['optional_qty'] : 0); ?></td>
										<td class="text-end"><?php echo $fmt_qty($line['stock']); ?></td>
										<td class="text-end"><?php echo $fmt_qty($line['covered_by_stock']); ?></td>
										<td class="text-end"><?php echo $fmt_qty($line['qty']); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</form>
	<script>
	(function () {
		var form = document.getElementById('reqPoForm');
		if (!form) return;
		var all = document.getElementById('reqPickAll');
		var btn = document.getElementById('reqAddPo');
		function boxes() { return form.querySelectorAll('.req-pick'); }
		function sync() {
			var list = boxes();
			var n = 0;
			Array.prototype.forEach.call(list, function (cb) { if (cb.checked) n++; });
			if (btn) btn.disabled = n === 0;
			if (all) {
				all.checked = list.length > 0 && n === list.length;
				all.indeterminate = n > 0 && n < list.length;
			}
		}
		if (all) {
			all.addEventListener('change', function () {
				var on = all.checked;
				Array.prototype.forEach.call(boxes(), function (cb) { cb.checked = on; });
				sync();
			});
		}
		Array.prototype.forEach.call(boxes(), function (cb) {
			cb.addEventListener('change', sync);
		});
		form.addEventListener('submit', function (e) {
			var n = 0;
			Array.prototype.forEach.call(boxes(), function (cb) { if (cb.checked) n++; });
			if (!n) e.preventDefault();
		});
	})();
	</script>

	<?php if (!empty($groups)): ?>
		<form method="post" action="<?php echo base_url('purchase-in/requirements/create'); ?>" id="reqReviewForm">
			<?php if (!empty($groups)): ?>
				<div class="erp-filter-bar">
					<div class="erp-filter-row">
						<div class="erp-filter-field">
							<label class="erp-filter-label">Company</label>
							<select name="company_id" class="form-select" required>
								<option value="">Select company</option>
								<?php foreach ($companies as $co): ?>
									<option value="<?php echo (int) $co['id']; ?>"><?php echo htmlspecialchars($co['company_name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="erp-filter-field">
							<label class="erp-filter-label">Deliver to warehouse</label>
							<select name="warehouse_id" class="form-select" required>
								<option value="">Select warehouse</option>
								<?php foreach ($warehouses as $wh): ?>
									<option value="<?php echo (int) $wh['id']; ?>"><?php echo htmlspecialchars($wh['warehouse_name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="erp-filter-field">
							<label class="erp-filter-label">Expected date</label>
							<input type="date" name="expected_date" class="form-control" value="">
						</div>
					</div>
				</div>
			<?php endif; ?>

			<?php $line_index = 0; ?>
			<?php foreach ($groups as $group): ?>
				<div class="erp-table-card card">
					<div class="erp-table-card-head">
						<h6><?php echo htmlspecialchars($group['supplier_name']); ?></h6>
						<div class="erp-table-meta"><span class="erp-badge erp-badge-blue"><?php echo count($group['lines']); ?> to order</span></div>
					</div>
					<div class="card-body pt-0">
						<div class="table-responsive">
							<table class="table table-bordered table-hover align-middle erp-table mb-0">
								<thead>
									<tr>
										<th>Product</th>
										<th class="text-end">Need</th>
										<th class="text-end">In stock</th>
										<th class="text-end">Open PO</th>
										<th class="text-end">Qty</th>
										<th class="text-end">Rate</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($group['lines'] as $line): ?>
										<tr>
											<td>
												<?php echo htmlspecialchars($line['product_name']); ?>
												<input type="hidden" name="items[<?php echo $line_index; ?>][product_id]" value="<?php echo (int) $line['product_id']; ?>">
											</td>
											<td class="text-end"><?php echo $fmt_qty($line['demand']); ?></td>
											<td class="text-end"><?php echo $fmt_qty($line['stock']); ?></td>
											<td class="text-end"><?php echo $fmt_qty($line['open_qty']); ?></td>
											<td style="width:110px;">
												<input type="number" min="0" step="0.001" class="form-control form-control-sm text-end" name="items[<?php echo $line_index; ?>][qty]" value="<?php echo htmlspecialchars((string) $line['qty']); ?>">
											</td>
											<td style="width:120px;">
												<input type="number" min="0" step="0.01" class="form-control form-control-sm text-end" name="items[<?php echo $line_index; ?>][rate]" value="<?php echo htmlspecialchars(number_format((float) $line['rate'], 2, '.', '')); ?>">
											</td>
										</tr>
										<?php $line_index++; ?>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			<?php endforeach; ?>

			<?php if (!empty($groups)): ?>
				<div class="d-flex justify-content-end mb-3">
					<button type="submit" class="btn btn-primary btn-sm">
						<i class="isax isax-tick-circle me-1"></i>Create purchase orders
					</button>
				</div>
			<?php endif; ?>
		</form>
	<?php endif; ?>
<?php endif; ?>
