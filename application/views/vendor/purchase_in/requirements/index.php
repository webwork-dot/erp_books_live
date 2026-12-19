<?php
$filters = isset($filters) && is_array($filters) ? $filters : array();
$filter_options = isset($filter_options) && is_array($filter_options) ? $filter_options : array();
$boards = isset($filter_options['boards']) ? $filter_options['boards'] : array();
$grades = isset($filter_options['grades']) ? $filter_options['grades'] : array();
$school_ids = array();
if (!empty($filters['school_ids']) && is_array($filters['school_ids'])) {
	$school_ids = $filters['school_ids'];
} elseif (!empty($filters['school_id'])) {
	$school_ids = is_array($filters['school_id']) ? $filters['school_id'] : array($filters['school_id']);
}
$school_ids = array_values(array_unique(array_filter(array_map('intval', $school_ids))));
$school_selected = !empty($school_ids);
$show_school_column = count($school_ids) > 1;
$tab = isset($tab) && $tab === 'excluded' ? 'excluded' : 'booksets';
$active_count = isset($active_count) ? (int) $active_count : 0;
$excluded_count = isset($excluded_count) ? (int) $excluded_count : 0;
$tab_query = $filters;
unset($tab_query['list'], $tab_query['school_ids']);
$purchase_filters = isset($purchase_filters) && is_array($purchase_filters) ? $purchase_filters : array();
foreach (array(
	'publisher_id' => 'po_publisher_id',
	'warehouse_id' => 'po_warehouse_id',
	'grade_id' => 'po_grade_id',
	'bookset_id' => 'po_bookset_id',
	'type' => 'po_type',
) as $purchase_key => $purchase_param) {
	if (!empty($purchase_filters[$purchase_key])) {
		$tab_query[$purchase_param] = $purchase_filters[$purchase_key];
	}
}
$period = isset($period) && is_array($period) ? $period : array('label' => '', 'period_key' => '');
$total_items = isset($total_items) ? (int) $total_items : 0;
$current_page = isset($current_page) ? max(1, (int) $current_page) : 1;
$total_pages = isset($total_pages) ? (int) $total_pages : 1;
$return_query = isset($_SERVER['QUERY_STRING']) ? (string) $_SERVER['QUERY_STRING'] : '';
$reset_url = base_url('purchase-in/requirements');
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'School Requirements',
	'subtitle' => 'Home · Purchase · ' . (isset($period['label']) ? $period['label'] : ''),
	'back_url' => base_url('purchase-in/orders'),
));
?>

<style>
.erp-filter-field.is-school { flex: 1.8 1 240px; min-width: 240px; }
#reqListFilters .select2-container .select2-selection--multiple { min-height: 38px !important; }
#reqPurchaseBody .req-school-gap td {
	height: 12px;
	padding: 0;
	border: 0 !important;
	background: transparent !important;
}
#reqPurchaseBody .req-school-group td {
	background: #e8eef1 !important;
	border-color: #d5dee3 !important;
	color: #25404C;
	padding: 0.55rem 0.75rem;
	vertical-align: middle;
}
#reqPurchaseBody .req-school-group:hover td { background: #e8eef1 !important; }
#reqPurchaseBody .req-school-head {
	display: flex;
	align-items: center;
	gap: 0.55rem;
	min-height: 28px;
}
#reqPurchaseBody .req-school-index {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 1.45rem;
	height: 1.45rem;
	border-radius: 999px;
	background: #25404C;
	color: #fff;
	font-size: 0.72rem;
	font-weight: 700;
	flex: 0 0 auto;
}
#reqPurchaseBody .req-school-kicker {
	font-size: 0.66rem;
	font-weight: 700;
	letter-spacing: 0.07em;
	text-transform: uppercase;
	color: #5c7380;
	flex: 0 0 auto;
}
#reqPurchaseBody .req-school-name {
	color: #25404C;
	font-size: 0.92rem;
	font-weight: 700;
	line-height: 1.2;
}
#reqPurchaseBody .req-school-count {
	margin-left: auto;
	padding: 0.16rem 0.55rem;
	border-radius: 999px;
	background: #fff;
	color: #25404C;
	font-size: 0.74rem;
	font-weight: 600;
	white-space: nowrap;
}
#reqPurchaseBody .req-school-group .form-check-input {
	border-color: #94a8b2;
	background-color: #fff;
}
#reqPurchaseBody tr.req-school-product td:first-child {
	box-shadow: inset 3px 0 0 #25404C;
}
</style>
<form method="get" action="<?php echo base_url('purchase-in/requirements'); ?>" class="erp-filter-bar" id="reqListFilters">
	<input type="hidden" name="tab" value="<?php echo $tab === 'excluded' ? 'excluded' : 'booksets'; ?>">
	<?php foreach (array(
		'publisher_id' => 'po_publisher_id',
		'warehouse_id' => 'po_warehouse_id',
		'grade_id' => 'po_grade_id',
		'bookset_id' => 'po_bookset_id',
		'type' => 'po_type',
	) as $purchase_key => $purchase_param): ?>
		<?php if (!empty($purchase_filters[$purchase_key])): ?>
			<input type="hidden" name="<?php echo $purchase_param; ?>" value="<?php echo htmlspecialchars((string) $purchase_filters[$purchase_key]); ?>">
		<?php endif; ?>
	<?php endforeach; ?>
	<div class="erp-filter-row">
		<div class="erp-filter-field is-school">
			<label class="erp-filter-label">School</label>
			<select name="school_id[]" class="form-select" multiple data-placeholder="Select schools">
				<?php if (!empty($schools)): foreach ($schools as $school): ?>
					<option value="<?php echo (int) $school['id']; ?>" <?php echo in_array((int) $school['id'], $school_ids, TRUE) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($school['school_name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Board</label>
			<select name="board_id" class="form-select">
				<option value="">All boards</option>
				<?php foreach ($boards as $board): ?>
					<option value="<?php echo (int) $board['id']; ?>" <?php echo (isset($filters['board_id']) && (int) $filters['board_id'] === (int) $board['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($board['board_name']); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Grade</label>
			<select name="grade_id" class="form-select">
				<option value="">All grades</option>
				<?php foreach ($grades as $grade): ?>
					<option value="<?php echo (int) $grade['id']; ?>" <?php echo (isset($filters['grade_id']) && (int) $filters['grade_id'] === (int) $grade['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($grade['name']); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>" placeholder="Bookset name" <?php echo $school_selected ? '' : 'disabled'; ?>>
			</div>
		</div>
		<div class="erp-filter-actions">
			<a href="<?php echo htmlspecialchars($reset_url); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
</form>
<script>
(function () {
	var form = document.getElementById('reqListFilters');
	if (!form) return;
	var ready = false;
	function boot() {
		if (!window.jQuery || !jQuery.fn || !jQuery.fn.select2) return;
		jQuery(form).find('select').each(function () {
			var $el = jQuery(this);
			var multiple = !!$el.prop('multiple');
			if ($el.data('select2')) $el.select2('destroy');
			$el.select2({
				theme: 'bootstrap-5',
				width: '100%',
				placeholder: $el.data('placeholder') || $el.find('option:first').text() || 'Select',
				allowClear: true,
				closeOnSelect: !multiple,
				minimumResultsForSearch: 0
			});
		});
		ready = true;
		var schoolSelect = form.querySelector('select[name="school_id[]"]');
		function schoolKey() {
			if (!schoolSelect) return '';
			return Array.prototype.map.call(schoolSelect.selectedOptions, function (opt) { return opt.value; }).sort().join(',');
		}
		var schoolSnapshot = schoolKey();
		jQuery(form).find('select').not(schoolSelect).off('.reqList').on('select2:select.reqList select2:clear.reqList', function () {
			submitFilters();
		});
		if (schoolSelect) {
			jQuery(schoolSelect).off('.reqList').on('select2:close.reqList select2:clear.reqList', function () {
				if (schoolKey() !== schoolSnapshot) submitFilters();
			});
		}
	}
	function submitFilters() {
		if (!ready) return;
		Array.prototype.forEach.call(form.querySelectorAll('input, select'), function (el) {
			if (el.name === 'tab' || el.name === 'school_id[]') {
				if (el.name === 'school_id[]' && !el.value) el.disabled = true;
				return;
			}
			if (el.value === '' || el.value === '0') {
				el.disabled = true;
			}
		});
		form.submit();
	}
	var search = form.querySelector('input[name="search"]');
	var searchTimer = null;
	if (search) {
		search.addEventListener('input', function () {
			clearTimeout(searchTimer);
			searchTimer = setTimeout(submitFilters, 400);
		});
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
</script>

<?php if ($school_selected): ?>
	<?php
	$bookset_tab_url = base_url('purchase-in/requirements?' . http_build_query(array_merge($tab_query, array('tab' => 'booksets'))));
	$excluded_tab_url = base_url('purchase-in/requirements?' . http_build_query(array_merge($tab_query, array('tab' => 'excluded'))));
	?>
	<div class="erp-tabs" role="tablist">
		<a class="erp-tab <?php echo $tab === 'booksets' ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($bookset_tab_url); ?>">
			Booksets <span class="badge"><?php echo $active_count; ?></span>
		</a>
		<a class="erp-tab <?php echo $tab === 'excluded' ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($excluded_tab_url); ?>">
			Excluded <span class="badge"><?php echo $excluded_count; ?></span>
		</a>
	</div>
<?php endif; ?>

<form method="post" action="<?php echo base_url('purchase-in/requirements'); ?>" id="schoolReqForm">
	<input type="hidden" name="return_query" value="<?php echo htmlspecialchars($return_query); ?>">
	<div class="erp-table-card card">
		<div class="erp-table-card-head">
			<h6>Booksets for <?php echo htmlspecialchars(isset($period['label']) ? $period['label'] : ''); ?></h6>
			<div class="erp-table-meta"><?php echo $total_items; ?> total</div>
		</div>
		<div class="card-body pt-0">
			<?php if (!$school_selected): ?>
				<?php $this->load->view('vendor/layouts/partials/empty_state', array(
					'icon' => 'box',
					'message' => 'Select one or more schools to load their booksets.',
				)); ?>
			<?php elseif (empty($items)): ?>
				<?php $this->load->view('vendor/layouts/partials/empty_state', array(
					'icon' => 'box',
					'message' => $tab === 'excluded'
						? 'No excluded booksets.'
						: 'No booksets with products for the selected schools. Change the board or grade, or add products to a bookset.',
				)); ?>
			<?php else: ?>
				<div class="table-responsive">
					<table class="table table-bordered table-hover align-middle erp-table">
						<thead>
							<tr>
								<th>Bookset</th>
								<?php if ($show_school_column): ?>
									<th>School</th>
								<?php endif; ?>
								<th>Standard</th>
								<th>Board</th>
								<th style="width:140px;">Sets required</th>
								<th style="width:180px;">Purchase</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($items as $item): ?>
								<?php $bid = (int) $item['id']; ?>
								<tr class="<?php echo $tab === 'excluded' ? '' : 'req-bookset-row'; ?>" data-bookset-id="<?php echo $bid; ?>" data-grade-id="<?php echo (int) $item['grade_id']; ?>" data-school-id="<?php echo (int) $item['school_id']; ?>">
									<td><?php
										$bookset_label = trim((string) $item['bookset_name']);
										echo htmlspecialchars($bookset_label !== '' ? $bookset_label : '—');
									?></td>
									<?php if ($show_school_column): ?>
										<td><?php echo htmlspecialchars($item['school_name'] ?: '-'); ?></td>
									<?php endif; ?>
									<td><?php echo htmlspecialchars($item['grade_name'] ?: '-'); ?></td>
									<td><?php echo htmlspecialchars($item['board_name'] ?: '-'); ?></td>
									<td>
										<input type="number" min="0" step="1" class="form-control form-control-sm<?php echo $tab === 'excluded' ? '' : ' js-req-sets'; ?>" name="sets[<?php echo $bid; ?>]" value="<?php echo (int) $item['sets_required']; ?>">
									</td>
									<td>
										<?php if ($tab === 'excluded'): ?>
											<button type="submit" name="include_bookset" value="<?php echo $bid; ?>" class="btn btn-sm btn-outline-primary">Include</button>
										<?php else: ?>
											<button type="button" class="btn btn-sm btn-outline-danger js-req-hide">Exclude</button>
										<?php endif; ?>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
				<?php if ($total_pages > 1): ?>
					<nav class="erp-pager" aria-label="Page navigation">
						<ul class="pagination mb-0">
							<?php
							$qs = $tab_query;
							$qs['tab'] = $tab;
							for ($i = 1; $i <= $total_pages; $i++):
								$qs['page'] = $i;
								$url = base_url('purchase-in/requirements?' . http_build_query($qs));
							?>
								<li class="page-item <?php echo $i === $current_page ? 'active' : ''; ?>">
									<?php if ($i === $current_page): ?>
										<span class="page-link"><?php echo $i; ?></span>
									<?php else: ?>
										<a class="page-link" href="<?php echo htmlspecialchars($url); ?>"><?php echo $i; ?></a>
									<?php endif; ?>
								</li>
							<?php endfor; ?>
						</ul>
					</nav>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</div>
</form>
<?php if ($school_selected): ?>
	<?php
	$purchase_inputs = isset($purchase_inputs) && is_array($purchase_inputs) ? $purchase_inputs : array('products' => array(), 'booksets' => array());
	$purchase_filter_options = isset($purchase_filter_options) && is_array($purchase_filter_options) ? $purchase_filter_options : array();
	$purchase_publishers = isset($purchase_filter_options['publishers']) ? $purchase_filter_options['publishers'] : array();
	$purchase_grades = isset($purchase_filter_options['grades']) ? $purchase_filter_options['grades'] : array();
	$purchase_booksets = isset($purchase_filter_options['booksets']) ? $purchase_filter_options['booksets'] : array();
	$purchase_types = isset($purchase_filter_options['types']) ? $purchase_filter_options['types'] : array();
	$purchase_warehouses = isset($purchase_warehouses) && is_array($purchase_warehouses) ? $purchase_warehouses : array();
	$purchase_selected = function ($current, $value) {
		return (string) $current === (string) $value ? 'selected' : '';
	};
	$purchase_reset = $filters;
	unset($purchase_reset['list'], $purchase_reset['school_ids']);
	$purchase_reset['tab'] = $tab;
	$purchase_reset_url = base_url('purchase-in/requirements?' . http_build_query($purchase_reset));
	?>
	<form method="get" action="<?php echo base_url('purchase-in/requirements'); ?>" class="erp-filter-bar mt-3" id="reqPurchaseFilters">
		<?php foreach ($school_ids as $school_id): ?>
			<input type="hidden" name="school_id[]" value="<?php echo (int) $school_id; ?>">
		<?php endforeach; ?>
		<?php if (!empty($filters['board_id'])): ?>
			<input type="hidden" name="board_id" value="<?php echo (int) $filters['board_id']; ?>">
		<?php endif; ?>
		<?php if (!empty($filters['grade_id'])): ?>
			<input type="hidden" name="grade_id" value="<?php echo (int) $filters['grade_id']; ?>">
		<?php endif; ?>
		<?php if (!empty($filters['search'])): ?>
			<input type="hidden" name="search" value="<?php echo htmlspecialchars($filters['search']); ?>">
		<?php endif; ?>
		<?php if ($tab === 'excluded'): ?>
			<input type="hidden" name="tab" value="excluded">
		<?php endif; ?>
		<div class="erp-filter-row">
			<div class="erp-filter-field">
				<label class="erp-filter-label">Publisher</label>
				<select name="po_publisher_id" class="form-select">
					<option value="">All publishers</option>
					<?php foreach ($purchase_publishers as $id => $name): ?>
						<option value="<?php echo (int) $id; ?>" <?php echo $purchase_selected(isset($purchase_filters['publisher_id']) ? $purchase_filters['publisher_id'] : '', $id); ?>><?php echo htmlspecialchars($name); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="erp-filter-field">
				<label class="erp-filter-label">Warehouse</label>
				<select name="po_warehouse_id" class="form-select">
					<option value="">All warehouses</option>
					<?php foreach ($purchase_warehouses as $wh): ?>
						<option value="<?php echo (int) $wh['id']; ?>" <?php echo $purchase_selected(isset($purchase_filters['warehouse_id']) ? $purchase_filters['warehouse_id'] : '', $wh['id']); ?>><?php echo htmlspecialchars($wh['warehouse_name']); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="erp-filter-field">
				<label class="erp-filter-label">Grade</label>
				<select name="po_grade_id" class="form-select">
					<option value="">All grades</option>
					<?php foreach ($purchase_grades as $id => $name): ?>
						<option value="<?php echo (int) $id; ?>" <?php echo $purchase_selected(isset($purchase_filters['grade_id']) ? $purchase_filters['grade_id'] : '', $id); ?>><?php echo htmlspecialchars($name); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="erp-filter-field">
				<label class="erp-filter-label">Bookset</label>
				<select name="po_bookset_id" class="form-select">
					<option value="">All booksets</option>
					<?php foreach ($purchase_booksets as $id => $name): ?>
						<option value="<?php echo (int) $id; ?>" <?php echo $purchase_selected(isset($purchase_filters['bookset_id']) ? $purchase_filters['bookset_id'] : '', $id); ?>><?php echo htmlspecialchars($name); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="erp-filter-field">
				<label class="erp-filter-label">Type</label>
				<select name="po_type" class="form-select">
					<option value="">All types</option>
					<?php foreach ($purchase_types as $id => $name): ?>
						<option value="<?php echo htmlspecialchars($id); ?>" <?php echo $purchase_selected(isset($purchase_filters['type']) ? $purchase_filters['type'] : '', $id); ?>><?php echo htmlspecialchars($name); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="erp-filter-actions">
				<a href="<?php echo htmlspecialchars($purchase_reset_url); ?>" class="erp-filter-reset" title="Reset">
					<i class="isax isax-refresh"></i>
				</a>
			</div>
		</div>
	</form>
	<form method="post" action="<?php echo base_url('purchase-in/requirements/po'); ?>" id="reqPoForm" class="mt-3">
		<input type="hidden" name="return_query" value="<?php echo htmlspecialchars($return_query); ?>">
		<?php foreach ($school_ids as $school_id): ?>
			<input type="hidden" name="school_id[]" value="<?php echo (int) $school_id; ?>">
		<?php endforeach; ?>
		<?php foreach (array('publisher_id', 'warehouse_id', 'grade_id', 'bookset_id', 'type') as $purchase_key): ?>
			<input type="hidden" name="<?php echo $purchase_key; ?>" value="<?php echo htmlspecialchars((string) (isset($purchase_filters[$purchase_key]) ? $purchase_filters[$purchase_key] : '')); ?>">
		<?php endforeach; ?>
		<div id="reqPoScope"></div>
		<div class="erp-table-card card">
			<div class="erp-table-card-head">
				<h6>Purchase list</h6>
				<div class="erp-table-meta" id="reqPurchaseMeta">0 products</div>
				<div class="erp-table-actions">
					<button type="submit" class="btn btn-primary btn-sm" id="reqAddPo" disabled>
						<i class="isax isax-add me-1"></i>Add purchase order
					</button>
				</div>
			</div>
			<div class="card-body pt-0">
				<p class="text-muted small mb-2">Products are listed by school. Quantities follow the set counts of the included booksets. An excluded bookset is left out.</p>
				<p class="mb-0" id="reqPurchaseEmpty" hidden>No products to order for the selected schools.</p>
				<div class="table-responsive" id="reqPurchaseTableWrap">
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
						<tbody id="reqPurchaseBody"></tbody>
					</table>
				</div>
			</div>
		</div>
	</form>
	<script>
	(function () {
		var form = document.getElementById('reqPurchaseFilters');
		if (!form) return;
		var ready = false;
		function boot() {
			if (!window.jQuery || !jQuery.fn || !jQuery.fn.select2) return;
			jQuery(form).find('select').each(function () {
				var $el = jQuery(this);
				if ($el.data('select2')) $el.select2('destroy');
				$el.select2({
					theme: 'bootstrap-5',
					width: '100%',
					placeholder: $el.find('option:first').text() || 'Select',
					allowClear: true,
					minimumResultsForSearch: 0
				});
			});
			ready = true;
			jQuery(form).find('select').off('.reqPurchase').on('select2:select.reqPurchase select2:clear.reqPurchase', function () {
				if (!ready) return;
				submitFilters();
			});
		}
		function submitFilters() {
			Array.prototype.forEach.call(form.querySelectorAll('input, select'), function (el) {
				if (el.name !== 'school_id[]' && el.name !== 'tab' && (el.value === '' || el.value === '0')) {
					el.disabled = true;
				}
			});
			form.submit();
		}
		form.addEventListener('submit', function () {
			Array.prototype.forEach.call(form.querySelectorAll('input, select'), function (el) {
				if (el.name !== 'school_id[]' && el.name !== 'tab' && (el.value === '' || el.value === '0')) {
					el.disabled = true;
				}
			});
		});
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', boot);
		} else {
			boot();
		}
	})();
	(function () {
		var form = document.getElementById('reqPoForm');
		var body = document.getElementById('reqPurchaseBody');
		if (!form || !body) return;
		var sheet = <?php echo json_encode($purchase_inputs, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
		if (!sheet.products || Array.isArray(sheet.products)) sheet.products = {};
		if (!sheet.booksets || Array.isArray(sheet.booksets)) sheet.booksets = {};
		var pageBooksetIds = {};
		<?php
		$page_ids = isset($purchase_page_bookset_ids) && is_array($purchase_page_bookset_ids) ? $purchase_page_bookset_ids : array();
		foreach ($page_ids as $page_id):
		?>
		pageBooksetIds[<?php echo json_encode((string) (int) $page_id); ?>] = true;
		<?php endforeach; ?>
		var all = document.getElementById('reqPickAll');
		var btn = document.getElementById('reqAddPo');
		var meta = document.getElementById('reqPurchaseMeta');
		var empty = document.getElementById('reqPurchaseEmpty');
		var wrap = document.getElementById('reqPurchaseTableWrap');
		var scope = document.getElementById('reqPoScope');
		function boxes() { return form.querySelectorAll('.req-pick'); }
		function schoolBoxes(schoolId) {
			return form.querySelectorAll('.req-pick[data-school-id="' + schoolId + '"]');
		}
		function sync() {
			var list = boxes();
			var n = 0;
			Array.prototype.forEach.call(list, function (cb) { if (cb.checked) n++; });
			if (btn) btn.disabled = n === 0;
			if (all) {
				all.checked = list.length > 0 && n === list.length;
				all.indeterminate = n > 0 && n < list.length;
			}
			Array.prototype.forEach.call(form.querySelectorAll('.req-school-pick'), function (schoolCb) {
				var group = schoolBoxes(schoolCb.getAttribute('data-school-id') || '');
				var picked = 0;
				Array.prototype.forEach.call(group, function (cb) { if (cb.checked) picked++; });
				schoolCb.checked = group.length > 0 && picked === group.length;
				schoolCb.indeterminate = picked > 0 && picked < group.length;
			});
		}
		function filterValue(name) {
			var el = document.querySelector('#reqPurchaseFilters [name="' + name + '"]');
			return el ? String(el.value || '') : '';
		}
		function fmtQty(n) {
			var rounded = Math.round((Number(n) || 0) * 1000) / 1000;
			var text = rounded.toFixed(3);
			return text.replace(/\.?0+$/, '') || '0';
		}
		function escapeHtml(value) {
			return String(value == null ? '' : value)
				.replace(/&/g, '&amp;')
				.replace(/</g, '&lt;')
				.replace(/>/g, '&gt;')
				.replace(/"/g, '&quot;');
		}
		function badgeClass(type) {
			if (type === 'textbook') return 'erp-badge-blue';
			if (type === 'notebook') return 'erp-badge-green';
			if (type === 'stationery') return 'erp-badge-amber';
			return 'erp-badge-gray';
		}
		function includedBooksets() {
			var rows = [];
			var seen = {};
			Array.prototype.forEach.call(document.querySelectorAll('#schoolReqForm tr.req-bookset-row'), function (row) {
				var id = String(row.getAttribute('data-bookset-id') || '');
				if (!id) return;
				var input = row.querySelector('.js-req-sets');
				var sets = input ? parseInt(input.value, 10) : 0;
				if (isNaN(sets) || sets < 0) sets = 0;
				seen[id] = true;
				rows.push({
					id: id,
					sets: sets,
					gradeId: String(row.getAttribute('data-grade-id') || ''),
					schoolId: String(row.getAttribute('data-school-id') || '')
				});
			});
			Object.keys(sheet.booksets || {}).forEach(function (id) {
				if (seen[id] || pageBooksetIds[id]) return;
				var spec = sheet.booksets[id] || {};
				var sets = parseInt(spec.sets_required, 10);
				if (isNaN(sets) || sets < 0) sets = 0;
				rows.push({
					id: String(id),
					sets: sets,
					gradeId: String(spec.grade_id || ''),
					schoolId: String(spec.school_id || '')
				});
			});
			return rows;
		}
		function paint() {
			var publisher = filterValue('po_publisher_id');
			var grade = filterValue('po_grade_id');
			var bookset = filterValue('po_bookset_id');
			var type = filterValue('po_type');
			var checked = {};
			Array.prototype.forEach.call(boxes(), function (cb) {
				if (cb.checked) checked[cb.value] = true;
			});
			var schools = {};
			var scopeRows = [];
			includedBooksets().forEach(function (row) {
				if (bookset && row.id !== bookset) return;
				if (grade && row.gradeId !== grade) return;
				scopeRows.push({ id: row.id, sets: row.sets });
				var spec = sheet.booksets[row.id];
				if (!spec || !row.sets) return;
				var schoolId = String(spec.school_id || row.schoolId || '');
				if (!schoolId) return;
				if (!schools[schoolId]) {
					schools[schoolId] = {
						schoolId: schoolId,
						schoolName: spec.school_name || ('School #' + schoolId),
						products: {}
					};
				}
				(spec.lines || []).forEach(function (line) {
					var product = sheet.products[line.key];
					if (!product) return;
					if (type && product.product_type !== type) return;
					if (publisher && String(product.publisher_id || 0) !== publisher) return;
					if (!schools[schoolId].products[line.key]) {
						schools[schoolId].products[line.key] = { mandatory: 0, optional: 0, product: product };
					}
					schools[schoolId].products[line.key].mandatory += row.sets * (parseFloat(line.mandatory) || 0);
					schools[schoolId].products[line.key].optional += row.sets * (parseFloat(line.optional) || 0);
				});
			});
			var schoolIds = Object.keys(schools).filter(function (schoolId) {
				return Object.keys(schools[schoolId].products).some(function (key) {
					var row = schools[schoolId].products[key];
					return (row.mandatory + row.optional) > 0;
				});
			});
			schoolIds.sort(function (a, b) {
				return String(schools[a].schoolName).localeCompare(String(schools[b].schoolName));
			});
			var productCount = 0;
			var html = [];
			var left = {};
			schoolIds.forEach(function (schoolId, schoolIndex) {
				var group = schools[schoolId];
				var keys = Object.keys(group.products).filter(function (key) {
					return (group.products[key].mandatory + group.products[key].optional) > 0;
				});
				keys.sort(function (a, b) {
					return String(group.products[a].product.product_name).localeCompare(String(group.products[b].product.product_name));
				});
				productCount += keys.length;
				if (html.length) {
					html.push('<tr class="req-school-gap" aria-hidden="true"><td colspan="9"></td></tr>');
				}
				html.push('<tr class="req-school-group">'
					+ '<td class="text-center"><input type="checkbox" class="form-check-input m-0 req-school-pick" data-school-id="' + escapeHtml(schoolId) + '" aria-label="Select all products for ' + escapeHtml(group.schoolName) + '"></td>'
					+ '<td colspan="8"><div class="req-school-head">'
					+ '<span class="req-school-index">' + (schoolIndex + 1) + '</span>'
					+ '<span class="req-school-kicker">School</span>'
					+ '<strong class="req-school-name">' + escapeHtml(group.schoolName) + '</strong>'
					+ '<span class="req-school-count">' + keys.length + (keys.length === 1 ? ' product' : ' products') + '</span>'
					+ '</div></td>'
					+ '</tr>');
				keys.forEach(function (key) {
					var row = group.products[key];
					var product = row.product;
					var demand = row.mandatory + row.optional;
					if (!left[key]) {
						left[key] = {
							stock: parseFloat(product.stock) || 0,
							open: parseFloat(product.open_qty) || 0
						};
					}
					var stock = parseFloat(product.stock) || 0;
					var covered = Math.min(left[key].stock, demand);
					left[key].stock = Math.max(0, left[key].stock - covered);
					var afterStock = Math.max(0, demand - covered);
					var openUsed = Math.min(left[key].open, afterStock);
					left[key].open = Math.max(0, left[key].open - openUsed);
					var still = Math.max(0, afterStock - openUsed);
					var pickKey = schoolId + '|' + product.line_key;
					var publisherName = product.publisher_name ? product.publisher_name : '—';
					html.push('<tr class="req-school-product" data-school-id="' + escapeHtml(schoolId) + '">'
						+ '<td class="text-center"><input type="checkbox" class="form-check-input m-0 req-pick" name="line_key[]" data-school-id="' + escapeHtml(schoolId) + '" value="' + escapeHtml(pickKey) + '"' + (checked[pickKey] ? ' checked' : '') + ' aria-label="' + escapeHtml(product.product_name) + '"></td>'
						+ '<td>' + escapeHtml(product.product_name) + '</td>'
						+ '<td><span class="erp-badge ' + badgeClass(product.product_type) + '">' + escapeHtml(product.type_label) + '</span></td>'
						+ '<td>' + escapeHtml(publisherName) + '</td>'
						+ '<td class="text-end">' + fmtQty(row.mandatory) + '</td>'
						+ '<td class="text-end">' + fmtQty(row.optional) + '</td>'
						+ '<td class="text-end">' + fmtQty(stock) + '</td>'
						+ '<td class="text-end">' + fmtQty(covered) + '</td>'
						+ '<td class="text-end">' + fmtQty(still) + '</td>'
						+ '</tr>');
				});
			});
			body.innerHTML = html.join('');
			if (meta) {
				meta.textContent = productCount + (productCount === 1 ? ' product' : ' products')
					+ (schoolIds.length ? (' · ' + schoolIds.length + (schoolIds.length === 1 ? ' school' : ' schools')) : '');
			}
			if (empty) empty.hidden = productCount > 0;
			if (wrap) wrap.hidden = productCount === 0;
			if (scope) {
				scope.innerHTML = scopeRows.map(function (row) {
					return '<input type="hidden" name="bookset_ids[]" value="' + escapeHtml(row.id) + '">'
						+ '<input type="hidden" name="sets[' + escapeHtml(row.id) + ']" value="' + row.sets + '">';
				}).join('');
			}
			sync();
		}
		window.reqPurchaseRefresh = paint;
		var coverageUrl = <?php echo json_encode(base_url('purchase-in/requirements/coverage')); ?>;
		var coverageRequest = null;
		window.reqPurchaseRefreshCoverage = function () {
			var keys = Object.keys(sheet.products || {});
			if (!keys.length) return;
			if (coverageRequest) coverageRequest.abort();
			var controller = window.AbortController ? new AbortController() : null;
			coverageRequest = controller;
			var body = new URLSearchParams();
			keys.forEach(function (key) { body.append('line_key[]', key); });
			body.set('warehouse_id', filterValue('po_warehouse_id') || '0');
			fetch(coverageUrl, {
				method: 'POST',
				headers: {
					'X-Requested-With': 'XMLHttpRequest',
					'Content-Type': 'application/x-www-form-urlencoded'
				},
				body: body.toString(),
				credentials: 'same-origin',
				signal: controller ? controller.signal : undefined
			}).then(function (response) { return response.json(); }).then(function (data) {
				if (!data || data.status !== 'success' || !data.coverage) return;
				Object.keys(data.coverage).forEach(function (key) {
					if (!sheet.products[key]) return;
					sheet.products[key].stock = data.coverage[key].stock;
					sheet.products[key].open_qty = data.coverage[key].open_qty;
				});
				paint();
			}).catch(function (error) {
				if (error && error.name === 'AbortError') return;
			});
		};
		window.addEventListener('storage', function (event) {
			if (event.key === 'erp_req_po_saved') window.reqPurchaseRefreshCoverage();
		});
		window.addEventListener('focus', function () {
			window.reqPurchaseRefreshCoverage();
		});
		if (all) {
			all.addEventListener('change', function () {
				var on = all.checked;
				Array.prototype.forEach.call(boxes(), function (cb) { cb.checked = on; });
				sync();
			});
		}
		body.addEventListener('change', function (e) {
			if (!e.target) return;
			if (e.target.classList.contains('req-school-pick')) {
				var on = e.target.checked;
				Array.prototype.forEach.call(schoolBoxes(e.target.getAttribute('data-school-id') || ''), function (cb) {
					cb.checked = on;
				});
				sync();
				return;
			}
			if (e.target.classList.contains('req-pick')) sync();
		});
		var listForm = document.getElementById('schoolReqForm');
		if (listForm) {
			listForm.addEventListener('input', function (e) {
				if (e.target && e.target.classList.contains('js-req-sets')) paint();
			});
		}
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			paint();
			var n = 0;
			Array.prototype.forEach.call(boxes(), function (cb) { if (cb.checked) n++; });
			if (!n) return;
			if (btn) btn.disabled = true;
			fetch(form.action, {
				method: 'POST',
				body: new FormData(form),
				headers: { 'X-Requested-With': 'XMLHttpRequest' },
				credentials: 'same-origin'
			}).then(function (response) {
				return response.json().then(function (data) {
					return { ok: response.ok, data: data };
				});
			}).then(function (result) {
				if (btn) sync();
				var data = result.data || {};
				if (!result.ok || data.status !== 'success' || !data.redirect) {
					var message = data.message || 'Could not open the purchase order.';
					if (window.ErpToast) window.ErpToast.error(message);
					return;
				}
				var link = document.createElement('a');
				link.href = data.redirect;
				link.target = '_blank';
				link.rel = 'opener';
				document.body.appendChild(link);
				link.click();
				link.remove();
			}).catch(function () {
				if (btn) sync();
				if (window.ErpToast) window.ErpToast.error('Could not open the purchase order.');
			});
		});
		paint();
	})();
	</script>
<?php endif; ?>
<script>
(function () {
	var form = document.getElementById('schoolReqForm');
	if (!form) return;
	var timers = {};
	var requests = {};
	function saveInput(input) {
		var match = String(input.name || '').match(/^sets\[(\d+)\]$/);
		if (!match) return;
		var id = match[1];
		var sets = parseInt(input.value, 10);
		if (isNaN(sets) || sets < 0) sets = 0;
		if (requests[id]) requests[id].abort();
		var controller = window.AbortController ? new AbortController() : null;
		if (controller) requests[id] = controller;
		var body = new URLSearchParams();
		body.set('action', 'save');
		body.set('sets[' + id + ']', String(sets));
		fetch(form.action, {
			method: 'POST',
			headers: {
				'X-Requested-With': 'XMLHttpRequest',
				'Content-Type': 'application/x-www-form-urlencoded'
			},
			body: body.toString(),
			signal: controller ? controller.signal : undefined
		}).then(function (response) {
			if (!response.ok) throw new Error('save failed');
			return response.json();
		}).then(function (data) {
			if (!data || data.status !== 'success') throw new Error('save failed');
		}).catch(function (error) {
			if (error && error.name === 'AbortError') return;
			var message = 'Could not save the set count.';
			if (window.ErpToast) window.ErpToast.error(message);
			else if (window.toastr) window.toastr.error(message);
		});
	}
	function schedule(input) {
		var key = input.name;
		clearTimeout(timers[key]);
		timers[key] = setTimeout(function () { saveInput(input); }, 400);
	}
	window.reqSaveSetCounts = function () {
		Array.prototype.forEach.call(form.querySelectorAll('.js-req-sets'), saveInput);
	};
	form.addEventListener('input', function (e) {
		if (e.target && e.target.classList.contains('js-req-sets')) schedule(e.target);
	});
	form.addEventListener('change', function (e) {
		if (e.target && e.target.classList.contains('js-req-sets')) saveInput(e.target);
	});
})();
document.querySelectorAll('.js-req-hide').forEach(function (btn) {
	btn.addEventListener('click', function () {
		var row = btn.closest('tr');
		if (!row) return;
		row.remove();
		if (window.reqPurchaseRefresh) window.reqPurchaseRefresh();
		if (window.reqSaveSetCounts) window.reqSaveSetCounts();
		var meta = document.querySelector('#schoolReqForm .erp-table-meta');
		if (meta) {
			var left = document.querySelectorAll('#schoolReqForm tbody tr').length;
			meta.textContent = left + ' total';
		}
		var badge = document.querySelector('.erp-tab.active .badge');
		if (badge) {
			var count = parseInt(badge.textContent, 10);
			if (!isNaN(count) && count > 0) badge.textContent = String(count - 1);
		}
	});
});
</script>
