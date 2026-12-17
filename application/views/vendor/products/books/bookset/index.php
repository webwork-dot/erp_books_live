<?php
$copy_next_period = isset($copy_next_period) && is_array($copy_next_period) ? $copy_next_period : null;
$carried_bookset_ids = isset($carried_bookset_ids) && is_array($carried_bookset_ids) ? $carried_bookset_ids : array();
ob_start();
if (!empty($copy_next_period)): ?>
	<button type="button" class="btn btn-outline-primary btn-sm" onclick="submitBooksetCopy('selected')">
		<i class="isax isax-copy me-1"></i> Copy selected to <?php echo htmlspecialchars($copy_next_period['label']); ?>
	</button>
	<button type="button" class="btn btn-primary btn-sm" onclick="submitBooksetCopy('all')">
		<i class="isax isax-copy me-1"></i> Copy all to <?php echo htmlspecialchars($copy_next_period['label']); ?>
	</button>
<?php endif;
if (isset($active_tab) && $active_tab == 'with_product'): ?>
	<a href="<?php echo base_url('products/bookset/package/add_with_products'); ?>" class="btn btn-primary btn-sm">
		<i class="isax isax-add me-1"></i> Add Bookset with Products
	</a>
<?php elseif (isset($active_tab) && $active_tab == 'without_product'): ?>
	<a href="<?php echo base_url('products/bookset/package/add_without_products'); ?>" class="btn btn-primary btn-sm">
		<i class="isax isax-add me-1"></i> Add Bookset without Products
	</a>
<?php
endif;
$bookset_actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Manage Booksets',
	'subtitle' => 'Home · Products · Booksets',
	'back_url' => base_url('dashboard'),
	'actions_html' => $bookset_actions
));
?>

<div class="erp-tabs" role="tablist">
	<a class="erp-tab <?php echo (isset($active_tab) && $active_tab == 'with_product') ? 'active' : ''; ?>" href="<?php echo base_url('products/bookset?tab=with_product'); ?>">
		<i class="isax isax-box-1"></i> Bookset with Product
	</a>
	<a class="erp-tab <?php echo (isset($active_tab) && $active_tab == 'without_product') ? 'active' : ''; ?>" href="<?php echo base_url('products/bookset?tab=without_product'); ?>">
		<i class="isax isax-box"></i> Bookset without Product
	</a>
</div>

<?php
$bookset_extra = 0;
if (!empty($filters['type'])) $bookset_extra++;
if (!empty($filters['school_id'])) $bookset_extra++;
if (!empty($filters['board_id'])) $bookset_extra++;
if (!empty($filters['grade_id'])) $bookset_extra++;
$bookset_reset = base_url('products/bookset?tab=' . (isset($active_tab) ? $active_tab : 'with_product'));
?>
<form method="get" action="<?php echo base_url('products/bookset'); ?>" class="erp-filter-bar <?php echo $bookset_extra > 0 ? 'is-expanded' : ''; ?>">
	<input type="hidden" name="tab" value="<?php echo isset($active_tab) ? htmlspecialchars($active_tab) : 'with_product'; ?>">
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>" placeholder="Product Name, ISBN, SKU...">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Status</label>
			<select name="status" class="form-select select">
				<option value="">All Status</option>
				<option value="active" <?php echo (isset($filters['status']) && $filters['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
				<option value="inactive" <?php echo (isset($filters['status']) && $filters['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
			</select>
		</div>
		<div class="erp-filter-actions">
			<button type="button" class="erp-filter-more">
				<i class="isax isax-filter"></i>
				<span class="erp-filter-more-label"><?php echo $bookset_extra > 0 ? 'Fewer filters' : 'More filters'; ?></span>
				<span class="erp-filter-badge <?php echo $bookset_extra ? '' : 'is-zero'; ?>"><?php echo $bookset_extra ?: ''; ?></span>
				<i class="isax isax-arrow-down-1 erp-filter-chevron"></i>
			</button>
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo htmlspecialchars($bookset_reset); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
	<div class="erp-filter-extra">
		<div class="erp-filter-field">
			<label class="erp-filter-label">Type</label>
			<select name="type" class="form-select select">
				<option value="">All Types</option>
				<?php if (!empty($types)): foreach ($types as $type): ?>
					<option value="<?php echo $type['id']; ?>" <?php echo (isset($filters['type']) && $filters['type'] == $type['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($type['name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">School</label>
			<select name="school_id" class="form-select select">
				<option value="">All Schools</option>
				<?php if (!empty($schools)): foreach ($schools as $school): ?>
					<option value="<?php echo $school['id']; ?>" <?php echo (isset($filters['school_id']) && $filters['school_id'] == $school['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($school['school_name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Board</label>
			<select name="board_id" class="form-select select">
				<option value="">All Boards</option>
				<?php if (!empty($boards)): foreach ($boards as $board): ?>
					<option value="<?php echo $board['id']; ?>" <?php echo (isset($filters['board_id']) && $filters['board_id'] == $board['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($board['board_name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Grade</label>
			<select name="grade_id" class="form-select select">
				<option value="">All Grades</option>
				<?php if (!empty($grades)): foreach ($grades as $grade): ?>
					<option value="<?php echo $grade['id']; ?>" <?php echo (isset($filters['grade_id']) && $filters['grade_id'] == $grade['id']) ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($grade['name']); ?>
					</option>
				<?php endforeach; endif; ?>
			</select>
		</div>
	</div>
</form>

<style>
.bookset-list {
	width: 100%;
	min-width: 1040px;
	table-layout: fixed;
	margin-bottom: 0;
}
.bookset-list col.bs-col-school { width: 22%; }
.bookset-list col.bs-col-board { width: 11%; }
.bookset-list col.bs-col-grade { width: 12%; }
.bookset-list col.bs-col-web { width: 210px; }
.bookset-list col.bs-col-actions { width: 188px; }
.page-wrapper .content .erp-table-card table.bookset-list > tbody > tr.bookset-row {
	cursor: pointer;
}
.page-wrapper .content .erp-table-card table.bookset-list > tbody > tr.bookset-row > td {
	background-color: #fff;
	vertical-align: middle;
}
.page-wrapper .content .erp-table-card table.bookset-list > tbody > tr.bookset-row.is-alt > td {
	background-color: #EEF2F6;
}
.page-wrapper .content .erp-table-card table.bookset-list > tbody > tr.bookset-row:hover > td,
.page-wrapper .content .erp-table-card table.bookset-list > tbody.is-open > tr.bookset-row > td {
	background-color: #E8F5EE;
}
.page-wrapper .content .erp-table-card table.bookset-list > tbody > tr.bookset-detail > td,
.page-wrapper .content .erp-table-card table.bookset-list > tbody > tr.bookset-detail:hover > td {
	padding: 0 !important;
	border: 0 !important;
	background: transparent !important;
	line-height: 0;
}
.page-wrapper .content .erp-table-card table.bookset-list > tbody.is-open > tr.bookset-detail > td,
.page-wrapper .content .erp-table-card table.bookset-list > tbody.is-open > tr.bookset-detail:hover > td {
	border-bottom: 1px solid #E6E8EC !important;
	background: #f8fafc !important;
	line-height: normal;
}
.bookset-school {
	display: flex;
	align-items: center;
	gap: 0.65rem;
	min-width: 0;
}
.bookset-thumb,
.bookset-thumb-fallback {
	width: 40px;
	height: 48px;
	border-radius: 6px;
	flex: 0 0 40px;
	object-fit: cover;
	border: 1px solid #e8eef5;
	background: #f1f5f9;
}
.bookset-cell-text {
	display: block;
	min-width: 0;
	overflow: hidden;
	text-overflow: ellipsis;
	white-space: nowrap;
	font-weight: 600;
	color: #0f172a;
}
.bookset-chips {
	display: flex;
	flex-wrap: nowrap;
	gap: 0.3rem;
}
.bookset-chip {
	display: inline-flex;
	align-items: center;
	gap: 0.25rem;
	padding: 0.12rem 0.45rem;
	border-radius: 999px;
	font-size: 0.72rem;
	font-weight: 700;
	background: #f1f5f9;
	color: #334155;
	border: 1px solid #e2e8f0;
	white-space: nowrap;
}
.bookset-chip i { font-size: 0.78rem; }
.bookset-actions {
	display: inline-flex;
	align-items: center;
	gap: 0.35rem;
	justify-content: flex-end;
}
.bookset-web-switch {
	display: inline-flex;
	align-items: center;
	gap: 0.35rem;
	margin: 0;
	padding: 0.22rem 0.5rem;
	border: 1px solid #e2e8f0;
	border-radius: 8px;
	background: #fff;
	font-size: 0.72rem;
	font-weight: 700;
	color: #0f172a;
	white-space: nowrap;
	cursor: pointer;
}
.bookset-web-switch input {
	margin: 0;
	cursor: pointer;
}
.bookset-web-switch.is-saving {
	opacity: 0.6;
}
.bookset-toggle {
	width: 32px;
	height: 32px;
	border-radius: 8px;
	border: 1px solid #e2e8f0;
	background: #fff;
	color: #475569;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	transition: transform .15s ease, background .15s ease;
}
.bookset-card.is-open .bookset-toggle {
	background: #f8fafc;
	transform: rotate(180deg);
}
.bookset-action-btn {
	width: 32px;
	height: 32px;
	padding: 0 !important;
	display: inline-flex !important;
	align-items: center;
	justify-content: center;
	border-radius: 8px !important;
}
.bookset-body {
	padding: 0.85rem 1rem 1rem;
	background: #f8fafc;
}
.bookset-package {
	background: #fff;
	border: 1px solid #e8eef5;
	border-radius: 10px;
	padding: 0.85rem;
	margin-bottom: 0.7rem;
}
.bookset-package:last-child { margin-bottom: 0; }
.bookset-package-head {
	display: flex;
	align-items: flex-start;
	justify-content: space-between;
	gap: 0.75rem;
	margin-bottom: 0.65rem;
}
.bookset-package-title {
	display: flex;
	align-items: center;
	flex-wrap: wrap;
	gap: 0.4rem;
	min-width: 0;
	margin: 0;
	font-size: 0.92rem;
	font-weight: 750;
	color: #0f172a;
}
.bookset-package-title i {
	color: var(--vendor-primary, #0f766e);
}
.bookset-package-tags {
	display: flex;
	flex-wrap: wrap;
	gap: 0.3rem;
	justify-content: flex-end;
}
.bookset-tag {
	display: inline-flex;
	align-items: center;
	padding: 0.18rem 0.5rem;
	border-radius: 6px;
	font-size: 0.68rem;
	font-weight: 750;
	letter-spacing: .02em;
}
.bookset-tag.is-cat {
	background: color-mix(in srgb, var(--vendor-primary, #0f766e) 12%, #fff);
	color: var(--vendor-primary, #0f766e);
}
.bookset-tag.is-type {
	background: #ecfeff;
	color: #0e7490;
}
.bookset-tag.is-weight {
	background: #f1f5f9;
	color: #475569;
}
.bookset-empty-pkg {
	margin: 0;
	color: #94a3b8;
	font-size: 0.8rem;
}
.bookset-products-wrap {
	width: 100%;
	overflow-x: auto;
}
.bookset-products {
	width: 100%;
	min-width: 640px;
	table-layout: fixed;
	margin-bottom: 0;
}
.bookset-products col.bs-col-num { width: 48px; }
.bookset-products col.bs-col-qty { width: 72px; }
.bookset-products col.bs-col-mrp { width: 148px; }
.bookset-products th.bs-num,
.bookset-products td.bs-num,
.bookset-products th.bs-qty,
.bookset-products td.bs-qty {
	text-align: center !important;
}
.bookset-products th.bs-mrp,
.bookset-products td.bs-mrp {
	text-align: right !important;
	white-space: nowrap;
}
.bookset-products td.bs-name,
.bookset-products td.bs-display {
	overflow-wrap: anywhere;
	word-break: break-word;
}
</style>

<!-- Bookset List -->
<form method="post" action="<?php echo base_url('products/bookset/copy-next-year'); ?>" id="booksetCopyForm">
	<input type="hidden" name="copy_mode" id="booksetCopyMode" value="selected">
<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Booksets</h6>
		<div class="erp-table-meta"><?php echo (int)$total_booksets; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<?php if (!empty($bookset_list)): ?>
			<?php $show_website_col = isset($active_tab) && $active_tab == 'with_product'; ?>
			<div class="table-responsive">
			<table class="table table-hover align-middle erp-table bookset-list">
				<colgroup>
					<col class="bs-col-school">
					<col class="bs-col-board">
					<col class="bs-col-grade">
					<col class="bs-col-content">
					<?php if ($show_website_col): ?><col class="bs-col-web"><?php endif; ?>
					<col class="bs-col-actions">
				</colgroup>
				<thead>
					<tr>
						<th>School</th>
						<th>Board</th>
						<th>Grade</th>
						<th>Content</th>
						<?php if ($show_website_col): ?><th>Website</th><?php endif; ?>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
			<?php $bookset_row = 0; foreach ($bookset_list as $bookset): $bookset_row++; ?>
				<?php
				$is_bookset = isset($bookset['type']) && $bookset['type'] == 'bookset';
				$bookset_id = $bookset['id'];
				$pkg_count = (int)($bookset['package_count'] ?? 0);
				$prod_count = (int)($bookset['product_count'] ?? 0);
				$image_url = '';
				if (!empty($bookset['thumbnail'])) {
					$stored_path = trim($bookset['thumbnail']);
					if (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0) {
						$image_url = $stored_path;
					} else {
						$image_url = get_vendor_domain_url().'/' . $stored_path;
					}
				}
				?>
				<?php $already_copied = !empty($carried_bookset_ids[(int) $bookset_id]); ?>
				<tbody class="bookset-card" data-bookset-card>
					<tr class="bookset-row bookset-card-head<?php echo ($bookset_row % 2 === 0) ? ' is-alt' : ''; ?>" data-bs-toggle="collapse" data-bs-target="#bookset_<?php echo $bookset_id; ?>" aria-expanded="false" aria-controls="bookset_<?php echo $bookset_id; ?>">
						<td>
							<div class="bookset-school">
								<?php if (!empty($copy_next_period) && $is_bookset): ?>
									<div onclick="event.stopPropagation();">
										<?php if ($already_copied): ?>
											<span class="erp-badge erp-badge-green">In <?php echo htmlspecialchars($copy_next_period['label']); ?></span>
										<?php else: ?>
											<input type="checkbox" class="form-check-input" name="bookset_ids[]" value="<?php echo (int) $bookset_id; ?>" aria-label="Select bookset">
										<?php endif; ?>
									</div>
								<?php endif; ?>
								<?php if ($image_url): ?>
									<img class="bookset-thumb" src="<?php echo htmlspecialchars($image_url); ?>" alt="" onerror="<?php echo vendor_product_img_fallback_onerror(); ?>">
								<?php else: ?>
									<img class="bookset-thumb is-favicon-fallback" src="<?php echo htmlspecialchars(vendor_product_fallback_image_url()); ?>" alt="">
								<?php endif; ?>
								<span class="bookset-cell-text" title="<?php echo htmlspecialchars($bookset['school_name'] ?: '-'); ?>"><?php echo htmlspecialchars($bookset['school_name'] ?: '-'); ?></span>
							</div>
						</td>
						<td><span class="bookset-cell-text" title="<?php echo htmlspecialchars($bookset['board_name'] ?: '-'); ?>"><?php echo htmlspecialchars($bookset['board_name'] ?: '-'); ?></span></td>
						<td><span class="bookset-cell-text" title="<?php echo htmlspecialchars($bookset['grade_name'] ?: '-'); ?>"><?php echo htmlspecialchars($bookset['grade_name'] ?: '-'); ?></span></td>
						<td>
							<div class="bookset-chips">
								<?php if ($is_bookset): ?>
									<span class="bookset-chip"><i class="isax isax-box-1"></i><?php echo $pkg_count; ?> package<?php echo $pkg_count === 1 ? '' : 's'; ?></span>
								<?php endif; ?>
								<span class="bookset-chip"><i class="isax isax-book"></i><?php echo $prod_count; ?> product<?php echo $prod_count === 1 ? '' : 's'; ?></span>
							</div>
						</td>
						<?php if ($show_website_col): ?>
							<td onclick="event.stopPropagation();">
								<?php if ($is_bookset): ?>
									<?php $show_on_website = !isset($bookset['show_products_on_website']) || (int) $bookset['show_products_on_website'] === 1; ?>
									<label class="bookset-web-switch" title="Turn this off to hide the product list and item prices on the storefront. Products stay on this bookset and on orders.">
										<input type="checkbox" class="form-check-input js-bookset-web" data-bookset-id="<?php echo (int) $bookset_id; ?>" <?php echo $show_on_website ? 'checked' : ''; ?> aria-label="<?php echo $show_on_website ? 'Visible products' : 'No visible products'; ?>">
										<span><?php echo $show_on_website ? 'Visible products' : 'No visible products'; ?></span>
									</label>
								<?php endif; ?>
							</td>
						<?php endif; ?>
						<td>
							<div class="bookset-actions">
							<span class="bookset-toggle" id="icon_<?php echo $bookset_id; ?>"><i class="isax isax-arrow-down-1"></i></span>
							<?php if ($is_bookset): ?>
								<a href="<?php echo base_url('products/bookset/edit/' . $bookset_id); ?>" class="btn btn-sm btn-outline-primary bookset-action-btn" data-bs-toggle="tooltip" title="Edit" onclick="event.stopPropagation(); window.location.href = this.href; return false;">
									<i class="isax isax-edit"></i>
								</a>
								<a href="<?php echo base_url('products/bookset/duplicate/' . $bookset_id); ?>" class="btn btn-sm btn-outline-secondary bookset-action-btn" data-bs-toggle="tooltip" title="Duplicate" onclick="event.stopPropagation(); window.location.href = this.href; return false;">
									<i class="isax isax-copy"></i>
								</a>
								<a href="<?php echo base_url('products/bookset/delete/' . $bookset_id); ?>" onclick="event.stopPropagation(); return confirm('Are you sure you want to delete this bookset? This will also delete all associated packages and products.');" class="btn btn-sm btn-outline-danger bookset-action-btn" data-bs-toggle="tooltip" title="Delete">
									<i class="isax isax-trash"></i>
								</a>
							<?php else: ?>
								<a href="<?php echo base_url('products/bookset/package/delete/' . $bookset['id']); ?>" onclick="event.stopPropagation(); return confirm('Are you sure you want to delete this package?');" class="btn btn-sm btn-outline-danger bookset-action-btn" data-bs-toggle="tooltip" title="Delete">
									<i class="isax isax-trash"></i>
								</a>
							<?php endif; ?>
							</div>
						</td>
					</tr>
					<tr class="bookset-detail">
						<td colspan="<?php echo $show_website_col ? 6 : 5; ?>">
					<div id="bookset_<?php echo $bookset_id; ?>" class="collapse">
						<div class="bookset-body">
							<?php if (!empty($bookset['packages'])): ?>
								<?php foreach ($bookset['packages'] as $package): ?>
									<div class="bookset-package">
										<div class="bookset-package-head">
											<h6 class="bookset-package-title">
												<i class="isax isax-box-1"></i>
												<span><?php echo htmlspecialchars($package['package_name']); ?></span>
												<?php if (!empty($package['category'])): ?>
													<span class="bookset-tag is-cat"><?php echo htmlspecialchars(ucfirst($package['category'])); ?></span>
												<?php endif; ?>
											</h6>
											<div class="bookset-package-tags">
												<span class="bookset-tag is-type"><?php echo htmlspecialchars(ucfirst($package['is_it'] ?? 'N/A')); ?></span>
												<span class="bookset-tag is-weight">Weight: <?php echo number_format($package['package_weight'] ?? 0, 2); ?> gm</span>
											</div>
										</div>
										<?php if (!empty($package['products'])): ?>
											<div class="bookset-products-wrap">
												<table class="table table-bordered table-hover align-middle erp-table bookset-products mb-0">
													<colgroup>
														<col class="bs-col-num">
														<col class="bs-col-name">
														<col class="bs-col-display">
														<col class="bs-col-qty">
														<col class="bs-col-mrp">
													</colgroup>
													<thead>
														<tr>
															<th class="bs-num">#</th>
															<th>Product Name</th>
															<th>Display Name</th>
															<th class="bs-qty">Qty</th>
															<th class="bs-mrp">Discounted MRP</th>
														</tr>
													</thead>
													<tbody>
														<?php foreach ($package['products'] as $idx => $product): ?>
															<?php
															$pname = $product['product_name'] ?? $product['name'] ?? $product['display_name'] ?? '-';
															$dname = $product['display_name'] ?? $pname;
															?>
															<tr>
																<td class="bs-num"><?php echo $idx + 1; ?></td>
																<td class="bs-name"><?php echo htmlspecialchars($pname); ?></td>
																<td class="bs-display"><?php echo htmlspecialchars($dname); ?></td>
																<td class="bs-qty fw-semibold"><?php echo (int)$product['quantity']; ?></td>
																<td class="bs-mrp fw-semibold">₹<?php echo number_format((float)$product['discounted_mrp'], 2); ?></td>
															</tr>
														<?php endforeach; ?>
													</tbody>
												</table>
											</div>
										<?php else: ?>
											<p class="bookset-empty-pkg">No products in this package</p>
										<?php endif; ?>
									</div>
								<?php endforeach; ?>
							<?php else: ?>
								<p class="bookset-empty-pkg">No packages found</p>
							<?php endif; ?>
						</div>
					</div>
						</td>
					</tr>
				</tbody>
			<?php endforeach; ?>
			</table>
			</div>
		<?php else:
			$this->load->view('vendor/layouts/partials/empty_state', array(
				'icon' => 'box',
				'message' => 'No booksets found.',
			));
		endif; ?>

		<?php if (!empty($bookset_list)): ?>
			<div class="erp-pager">
				<?php if ($total_pages > 1): ?>
					<nav aria-label="Page navigation">
						<ul class="pagination mb-0">
							<?php if ($current_page > 1): ?>
								<li class="page-item">
									<a class="page-link" href="<?php echo base_url('products/bookset?' . http_build_query(array_merge($filters, array('page' => $current_page - 1, 'tab' => isset($active_tab) ? $active_tab : 'with_product')))); ?>" aria-label="Previous">&lsaquo;</a>
								</li>
							<?php else: ?>
								<li class="page-item disabled">
									<span class="page-link">&lsaquo;</span>
								</li>
							<?php endif; ?>

							<?php for ($i = 1; $i <= $total_pages; $i++): ?>
								<?php if ($i == $current_page): ?>
									<li class="page-item active">
										<span class="page-link"><?php echo $i; ?></span>
									</li>
								<?php else: ?>
									<li class="page-item">
										<a class="page-link" href="<?php echo base_url('products/bookset?' . http_build_query(array_merge($filters, array('page' => $i, 'tab' => isset($active_tab) ? $active_tab : 'with_product')))); ?>"><?php echo $i; ?></a>
									</li>
								<?php endif; ?>
							<?php endfor; ?>

							<?php if ($current_page < $total_pages): ?>
								<li class="page-item">
									<a class="page-link" href="<?php echo base_url('products/bookset?' . http_build_query(array_merge($filters, array('page' => $current_page + 1, 'tab' => isset($active_tab) ? $active_tab : 'with_product')))); ?>" aria-label="Next">&rsaquo;</a>
								</li>
							<?php else: ?>
								<li class="page-item disabled">
									<span class="page-link">&rsaquo;</span>
								</li>
							<?php endif; ?>
						</ul>
					</nav>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</div>
</form>

<script>
function submitBooksetCopy(mode) {
	var form = document.getElementById('booksetCopyForm');
	var modeInput = document.getElementById('booksetCopyMode');
	if (!form || !modeInput) return;
	modeInput.value = mode;
	if (mode === 'all') {
		if (!confirm('Copy every bookset in this year into the next year? Products stay as they are, and set counts are not copied.')) return;
	} else {
		var checked = form.querySelectorAll('input[name="bookset_ids[]"]:checked');
		if (!checked.length) {
			alert('Select at least one bookset.');
			return;
		}
	}
	form.submit();
}
document.addEventListener('DOMContentLoaded', function() {
	document.querySelectorAll('.js-bookset-web').forEach(function(input) {
		input.addEventListener('click', function(event) {
			event.stopPropagation();
		});
		input.addEventListener('change', function() {
			var box = this;
			var booksetId = box.getAttribute('data-bookset-id');
			var label = box.closest('.bookset-web-switch');
			var previous = !box.checked;
			function paintLabel() {
				var text = box.checked ? 'Visible products' : 'No visible products';
				var span = label ? label.querySelector('span') : null;
				if (span) span.textContent = text;
				box.setAttribute('aria-label', text);
			}
			paintLabel();
			if (label) label.classList.add('is-saving');
			box.disabled = true;
			var body = new URLSearchParams();
			body.set('show_products_on_website', box.checked ? '1' : '0');
			function notify(type, message) {
				var options = { preventDuplicates: false, timeOut: 5000, extendedTimeOut: 1000, positionClass: 'toast-top-right', progressBar: true, closeButton: true };
				if (window.ErpToast && typeof window.ErpToast[type] === 'function') {
					window.ErpToast[type](message, '', options);
					return;
				}
				if (window.toastr && typeof window.toastr[type] === 'function') {
					window.toastr[type](message, type === 'success' ? 'Success' : 'Error', options);
				}
			}
			fetch('<?php echo base_url('products/bookset/show-on-website/'); ?>' + booksetId, {
				method: 'POST',
				headers: { 'X-Requested-With': 'XMLHttpRequest' },
				body: body
			}).then(function(response) {
				return response.json().catch(function() { return null; });
			}).then(function(data) {
				if (!data || data.status !== 'success') {
					box.checked = previous;
					paintLabel();
					notify('error', (data && data.message) ? data.message : 'Could not update the website setting.');
					return;
				}
				notify('success', data.message || (box.checked ? 'Products will show on the website.' : 'Products are hidden on the website.'));
			}).catch(function() {
				box.checked = previous;
				paintLabel();
				notify('error', 'Could not update the website setting.');
			}).finally(function() {
				box.disabled = false;
				if (label) label.classList.remove('is-saving');
			});
		});
	});
	document.querySelectorAll('[data-bookset-card]').forEach(function(card) {
		var trigger = card.querySelector('.bookset-card-head');
		var targetSel = trigger ? trigger.getAttribute('data-bs-target') : '';
		var panel = targetSel ? document.querySelector(targetSel) : null;
		if (!panel) return;
		panel.addEventListener('show.bs.collapse', function() { card.classList.add('is-open'); });
		panel.addEventListener('hidden.bs.collapse', function() { card.classList.remove('is-open'); });
	});
});
</script>
