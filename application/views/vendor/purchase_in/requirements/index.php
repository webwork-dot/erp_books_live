<?php
$filters = isset($filters) && is_array($filters) ? $filters : array();
$filter_options = isset($filter_options) && is_array($filter_options) ? $filter_options : array();
$boards = isset($filter_options['boards']) ? $filter_options['boards'] : array();
$grades = isset($filter_options['grades']) ? $filter_options['grades'] : array();
$school_selected = !empty($filters['school_id']);
$tab = isset($tab) && $tab === 'excluded' ? 'excluded' : 'booksets';
$active_count = isset($active_count) ? (int) $active_count : 0;
$excluded_count = isset($excluded_count) ? (int) $excluded_count : 0;
$tab_query = $filters;
unset($tab_query['list']);
$period = isset($period) && is_array($period) ? $period : array('label' => '', 'period_key' => '');
$total_items = isset($total_items) ? (int) $total_items : 0;
$current_page = isset($current_page) ? max(1, (int) $current_page) : 1;
$total_pages = isset($total_pages) ? (int) $total_pages : 1;
$return_query = isset($_SERVER['QUERY_STRING']) ? (string) $_SERVER['QUERY_STRING'] : '';
$reset_url = base_url('purchase-in/requirements');
ob_start();
?>
<button type="submit" form="schoolReqForm" name="action" value="save" class="btn btn-outline-primary btn-sm">
	<i class="isax isax-tick-circle me-1"></i>Save set counts
</button>
<button type="submit" form="schoolReqForm" name="action" value="review" class="btn btn-primary btn-sm">
	<i class="isax isax-clipboard-text me-1"></i>Review purchase
</button>
<?php
$actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'School Requirements',
	'subtitle' => 'Home · Purchase · ' . (isset($period['label']) ? $period['label'] : ''),
	'back_url' => base_url('purchase-in/orders'),
	'actions_html' => $actions,
));
?>

<form method="get" action="<?php echo base_url('purchase-in/requirements'); ?>" class="erp-filter-bar" id="reqListFilters">
	<input type="hidden" name="tab" value="<?php echo $tab === 'excluded' ? 'excluded' : 'booksets'; ?>">
	<div class="erp-filter-row">
		<div class="erp-filter-field">
			<label class="erp-filter-label">School</label>
			<select name="school_id" class="form-select">
				<option value="">Select school</option>
				<?php if (!empty($schools)): foreach ($schools as $school): ?>
					<option value="<?php echo (int) $school['id']; ?>" <?php echo (isset($filters['school_id']) && (int) $filters['school_id'] === (int) $school['id']) ? 'selected' : ''; ?>>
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
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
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
	}
	Array.prototype.forEach.call(form.querySelectorAll('select'), function (sel) {
		sel.addEventListener('change', function () {
			if (!ready) return;
			form.submit();
		});
	});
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
					'message' => 'Select a school to load its booksets.',
				)); ?>
			<?php elseif (empty($items)): ?>
				<?php $this->load->view('vendor/layouts/partials/empty_state', array(
					'icon' => 'box',
					'message' => $tab === 'excluded'
						? 'No excluded booksets.'
						: 'No booksets with products for this school. Change the board or grade, or add products to a bookset.',
				)); ?>
			<?php else: ?>
				<div class="table-responsive">
					<table class="table table-bordered table-hover align-middle erp-table">
						<thead>
							<tr>
								<th>Bookset</th>
								<th>Standard</th>
								<th>Board</th>
								<th style="width:140px;">Sets required</th>
								<th style="width:180px;">Purchase</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($items as $item): ?>
								<?php $bid = (int) $item['id']; ?>
								<tr>
									<td><?php
										$bookset_label = trim((string) $item['bookset_name']);
										echo htmlspecialchars($bookset_label !== '' ? $bookset_label : '—');
									?></td>
									<td><?php echo htmlspecialchars($item['grade_name'] ?: '-'); ?></td>
									<td><?php echo htmlspecialchars($item['board_name'] ?: '-'); ?></td>
									<td>
										<input type="number" min="0" step="1" class="form-control form-control-sm" name="sets[<?php echo $bid; ?>]" value="<?php echo (int) $item['sets_required']; ?>">
									</td>
									<td>
										<?php if ($tab === 'excluded'): ?>
											<button type="submit" name="include_bookset" value="<?php echo $bid; ?>" class="btn btn-sm btn-outline-primary">Include</button>
										<?php else: ?>
											<button type="submit" name="exclude_bookset" value="<?php echo $bid; ?>" class="btn btn-sm btn-outline-danger">Exclude</button>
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
