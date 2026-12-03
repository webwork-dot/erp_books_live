<?php
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Product Reviews',
	'subtitle' => 'Home · Reviews',
	'back_url' => base_url('dashboard')
));
$filters = isset($filters) && is_array($filters) ? $filters : array();
$total = isset($total) ? (int)$total : 0;
$current_page = isset($current_page) ? max(1, (int)$current_page) : 1;
$per_page = isset($per_page) ? max(1, (int)$per_page) : 20;
$total_pages = isset($total_pages) ? (int)$total_pages : 0;
$widget_layout = isset($widget_layout) ? $widget_layout : 'carousel';
?>

<style>
.rv-stars{color:#f5a623;letter-spacing:1px;white-space:nowrap}
.rv-status{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:600}
.rv-status.approved{background:#e8f8ef;color:#0f7a3a}
.rv-status.pending{background:#fff7e6;color:#b36b00}
.rv-status.rejected{background:#fdecea;color:#b42318}
.rv-prod{display:flex;align-items:center;gap:10px;min-width:180px}
.rv-prod img{width:40px;height:40px;border-radius:50%;object-fit:cover;background:#f3f4f6}
.rv-prod .meta{font-size:12px;color:#6b7280}
.rv-actions .btn{padding:4px 8px}
#reviewModal .form-label .req{color:#e11d48}
#reviewModal .product-picked{display:flex;align-items:center;justify-content:space-between;gap:12px;border:1px solid #e5e7eb;border-radius:10px;padding:12px;background:#fafafa}
#reviewModal .product-picked .left{display:flex;gap:10px;align-items:center}
#reviewModal .product-search-results{position:absolute;z-index:20;left:0;right:0;background:#fff;border:1px solid #e5e7eb;border-radius:8px;max-height:220px;overflow:auto;display:none}
#reviewModal .product-search-results button{display:block;width:100%;text-align:left;border:0;background:#fff;padding:10px 12px;border-bottom:1px solid #f3f4f6}
#reviewModal .product-search-results button:hover{background:#f9fafb}
.layout-pick{display:flex;gap:8px;flex-wrap:wrap}
.layout-pick label{border:1px solid #d1d5db;border-radius:999px;padding:8px 16px;cursor:pointer;margin:0}
.layout-pick input{display:none}
.layout-pick label.on{border-color:#f97316;color:#ea580c;font-weight:600}
</style>

<?php echo form_open(base_url('reviews'), array('method' => 'get', 'class' => 'erp-filter-bar')); ?>
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>" placeholder="Customer, product, review...">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Type</label>
			<select name="product_type" class="form-select">
				<option value="">All Types</option>
				<?php foreach (array('product' => 'Books / Products', 'stationery' => 'Stationery', 'uniform' => 'Uniforms') as $k => $label): ?>
					<option value="<?php echo $k; ?>" <?php echo (isset($filters['product_type']) && $filters['product_type'] === $k) ? 'selected' : ''; ?>><?php echo $label; ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Status</label>
			<select name="status" class="form-select">
				<option value="">All Status</option>
				<option value="approved" <?php echo (isset($filters['status']) && $filters['status'] === 'approved') ? 'selected' : ''; ?>>Approved</option>
				<option value="pending" <?php echo (isset($filters['status']) && $filters['status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
				<option value="rejected" <?php echo (isset($filters['status']) && $filters['status'] === 'rejected') ? 'selected' : ''; ?>>Rejected</option>
			</select>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Rating</label>
			<select name="rating" class="form-select">
				<option value="">All</option>
				<?php for ($i = 5; $i >= 1; $i--): ?>
					<option value="<?php echo $i; ?>" <?php echo (isset($filters['rating']) && (int)$filters['rating'] === $i) ? 'selected' : ''; ?>><?php echo $i; ?> Stars</option>
				<?php endfor; ?>
			</select>
		</div>
		<div class="erp-filter-actions">
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo base_url('reviews'); ?>" class="erp-filter-reset"><i class="isax isax-refresh"></i> Reset</a>
		</div>
	</div>
<?php echo form_close(); ?>

<div class="erp-table-card card">
	<div class="erp-table-card-head d-flex align-items-center justify-content-between flex-wrap gap-2">
		<div>
			<h6 class="mb-0">Reviews</h6>
			<div class="erp-table-meta"><?php echo $total; ?> total</div>
		</div>
		<div class="d-flex gap-2">
			<button type="button" class="btn btn-outline-secondary btn-sm" id="btnReviewSettings"><i class="isax isax-setting-2"></i> Settings</button>
			<button type="button" class="btn btn-primary btn-sm" id="btnAddReview"><i class="isax isax-add"></i> Add Review Manually</button>
		</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>#</th>
						<th>Product</th>
						<th>Customer Info</th>
						<th>Rating</th>
						<th>Review</th>
						<th>Status</th>
						<th>Date</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($reviews)): ?>
						<?php $sr = (($current_page - 1) * $per_page) + 1; foreach ($reviews as $r): ?>
							<?php
								$meta = isset($r['product_meta']) ? $r['product_meta'] : array();
								$name = !empty($meta['name']) ? $meta['name'] : ($r['prod_name'] ?? 'Product');
								$sku = $meta['sku'] ?? '';
								$img = !empty($meta['image']) ? base_url($meta['image']) : base_url('assets/img/icons/product-placeholder.svg');
								$stars = (float) $r['rating'];
								$status = $r['status'] ?? 'approved';
								$dt = trim(($r['rating_date'] ?? '') . ' ' . ($r['rating_time'] ?? ''));
								$dt_fmt = $dt ? date('d M Y, h:i a', strtotime($dt)) : '-';
								$title = trim((string)($r['rating_title'] ?? ''));
								$desc = trim((string)($r['rating_desc'] ?? ''));
							?>
							<tr>
								<td class="text-nowrap"><?php echo $sr++; ?></td>
								<td>
									<div class="rv-prod">
										<img src="<?php echo htmlspecialchars($img); ?>" alt="">
										<div>
											<div class="fw-semibold"><?php echo htmlspecialchars($name); ?></div>
											<div class="meta">
												<?php echo htmlspecialchars(ucfirst($r['product_type'])); ?>
												<?php if ($sku !== ''): ?> · SKU: <?php echo htmlspecialchars($sku); ?><?php endif; ?>
												<?php if (!empty($r['is_global'])): ?> · <span class="text-warning">Global</span><?php endif; ?>
											</div>
										</div>
									</div>
								</td>
								<td>
									<span class="fw-semibold"><?php echo htmlspecialchars($r['cust_name']); ?></span>
									<div class="text-muted small">
										<?php
											$bits = array();
											if (!empty($r['cust_city'])) $bits[] = $r['cust_city'];
											if (!empty($r['cust_email'])) $bits[] = $r['cust_email'];
											echo htmlspecialchars(implode(' · ', $bits));
										?>
									</div>
								</td>
								<td>
									<span class="rv-stars"><?php echo str_repeat('★', (int)round($stars)); ?><?php echo str_repeat('☆', 5 - (int)round($stars)); ?></span>
									<span class="ms-1"><?php echo number_format($stars, 1); ?></span>
								</td>
								<td style="max-width:280px">
									<?php if ($title !== ''): ?><div class="fw-semibold"><?php echo htmlspecialchars($title); ?></div><?php endif; ?>
									<span class="erp-cell-clamp" title="<?php echo htmlspecialchars($desc); ?>"><?php echo htmlspecialchars(strlen($desc) > 90 ? substr($desc, 0, 90) . '…' : $desc); ?></span>
								</td>
								<td><span class="rv-status <?php echo htmlspecialchars($status); ?>">● <?php echo ucfirst($status); ?></span></td>
								<td class="text-nowrap small"><?php echo htmlspecialchars($dt_fmt); ?></td>
								<td class="text-end rv-actions text-nowrap">
									<button type="button" class="btn btn-sm btn-light btn-view" data-id="<?php echo (int)$r['id']; ?>" title="View"><i class="isax isax-eye"></i></button>
									<button type="button" class="btn btn-sm btn-light btn-edit" data-id="<?php echo (int)$r['id']; ?>" title="Edit"><i class="isax isax-edit"></i></button>
									<?php if ($status === 'approved'): ?>
										<button type="button" class="btn btn-sm btn-light btn-status" data-id="<?php echo (int)$r['id']; ?>" data-status="rejected" title="Reject"><i class="isax isax-close-circle"></i></button>
									<?php else: ?>
										<button type="button" class="btn btn-sm btn-light btn-status" data-id="<?php echo (int)$r['id']; ?>" data-status="approved" title="Approve"><i class="isax isax-tick-circle"></i></button>
									<?php endif; ?>
									<button type="button" class="btn btn-sm btn-light text-danger btn-delete" data-id="<?php echo (int)$r['id']; ?>" title="Delete"><i class="isax isax-trash"></i></button>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="8" class="text-center text-muted py-4">No reviews yet. Click “Add Review Manually” to create one.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<?php if ($total_pages > 1): ?>
			<nav class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2" aria-label="Reviews pagination">
				<div class="text-muted small">Page <?php echo (int)$current_page; ?> of <?php echo (int)$total_pages; ?></div>
				<ul class="pagination pagination-sm mb-0">
					<?php
						$qbase = is_array($filters) ? $filters : array();
						$prev = max(1, $current_page - 1);
						$next = min($total_pages, $current_page + 1);
						$start = max(1, $current_page - 2);
						$end = min($total_pages, $current_page + 2);
					?>
					<li class="page-item <?php echo $current_page <= 1 ? 'disabled' : ''; ?>">
						<?php if ($current_page > 1): ?>
							<a class="page-link" href="<?php echo base_url('reviews?' . http_build_query(array_merge($qbase, array('page' => $prev)))); ?>">&lsaquo;</a>
						<?php else: ?>
							<span class="page-link">&lsaquo;</span>
						<?php endif; ?>
					</li>
					<?php if ($start > 1): ?>
						<li class="page-item">
							<a class="page-link" href="<?php echo base_url('reviews?' . http_build_query(array_merge($qbase, array('page' => 1)))); ?>">1</a>
						</li>
						<?php if ($start > 2): ?>
							<li class="page-item disabled"><span class="page-link">…</span></li>
						<?php endif; ?>
					<?php endif; ?>
					<?php for ($p = $start; $p <= $end; $p++): ?>
						<li class="page-item <?php echo $p === $current_page ? 'active' : ''; ?>">
							<?php if ($p === $current_page): ?>
								<span class="page-link"><?php echo $p; ?></span>
							<?php else: ?>
								<a class="page-link" href="<?php echo base_url('reviews?' . http_build_query(array_merge($qbase, array('page' => $p)))); ?>"><?php echo $p; ?></a>
							<?php endif; ?>
						</li>
					<?php endfor; ?>
					<?php if ($end < $total_pages): ?>
						<?php if ($end < $total_pages - 1): ?>
							<li class="page-item disabled"><span class="page-link">…</span></li>
						<?php endif; ?>
						<li class="page-item">
							<a class="page-link" href="<?php echo base_url('reviews?' . http_build_query(array_merge($qbase, array('page' => $total_pages)))); ?>"><?php echo $total_pages; ?></a>
						</li>
					<?php endif; ?>
					<li class="page-item <?php echo $current_page >= $total_pages ? 'disabled' : ''; ?>">
						<?php if ($current_page < $total_pages): ?>
							<a class="page-link" href="<?php echo base_url('reviews?' . http_build_query(array_merge($qbase, array('page' => $next)))); ?>">&rsaquo;</a>
						<?php else: ?>
							<span class="page-link">&rsaquo;</span>
						<?php endif; ?>
					</li>
				</ul>
			</nav>
		<?php endif; ?>
	</div>
</div>

<!-- Add / Edit Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="reviewModalTitle">Add Review Manually</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form id="reviewForm" enctype="multipart/form-data">
				<input type="hidden" name="id" id="rv_id" value="">
				<input type="hidden" name="product_id" id="rv_product_id" value="">
				<input type="hidden" name="product_type" id="rv_product_type" value="product">
				<input type="hidden" name="prod_name" id="rv_prod_name" value="">
				<input type="hidden" name="status" value="approved">
				<div class="modal-body">
					<div class="mb-3 position-relative">
						<label class="form-label">Product <span class="req">*</span></label>
						<div id="productPicked" class="product-picked d-none">
							<div class="left">
								<div>
									<div class="fw-semibold" id="pickedName">—</div>
									<div class="text-muted small" id="pickedMeta"></div>
								</div>
							</div>
							<button type="button" class="btn btn-sm btn-outline-warning" id="btnChangeProduct"><i class="isax isax-search-normal-1"></i> Change</button>
						</div>
						<div id="productSearchWrap">
							<input type="text" class="form-control" id="productSearch" placeholder="Search product by name or SKU..." autocomplete="off">
							<div class="product-search-results" id="productSearchResults"></div>
						</div>
					</div>

					<div class="row g-3">
						<div class="col-md-6">
							<label class="form-label">Customer Name <span class="req">*</span></label>
							<input type="text" class="form-control" name="cust_name" id="rv_cust_name" placeholder="e.g. John Doe" required>
						</div>
						<div class="col-md-6">
							<label class="form-label">Customer Email</label>
							<input type="email" class="form-control" name="cust_email" id="rv_cust_email" placeholder="e.g. john@example.com">
						</div>
						<div class="col-md-6">
							<label class="form-label">City / Location</label>
							<input type="text" class="form-control" name="cust_city" id="rv_cust_city" placeholder="e.g. Mumbai">
						</div>
						<div class="col-md-6">
							<label class="form-label">Rating (1 to 5) <span class="req">*</span></label>
							<select class="form-select" name="rating" id="rv_rating" required>
								<?php for ($i = 5; $i >= 1; $i--): ?>
									<option value="<?php echo $i; ?>"><?php echo $i; ?> Stars <?php echo str_repeat('★', $i); ?></option>
								<?php endfor; ?>
							</select>
						</div>
						<div class="col-md-6">
							<label class="form-label">Review Date <span class="req">*</span></label>
							<input type="date" class="form-control" name="rating_date" id="rv_rating_date" required value="<?php echo date('Y-m-d'); ?>">
						</div>
						<div class="col-md-6">
							<label class="form-label">Review Time <span class="req">*</span></label>
							<input type="time" class="form-control" name="rating_time" id="rv_rating_time" required value="<?php echo date('H:i'); ?>">
						</div>
						<div class="col-12">
							<label class="form-label">Review Headline</label>
							<input type="text" class="form-control" name="rating_title" id="rv_rating_title" placeholder="e.g. Absolutely loved it!">
						</div>
						<div class="col-12">
							<label class="form-label">Review Description <span class="req">*</span></label>
							<textarea class="form-control" name="rating_desc" id="rv_rating_desc" rows="4" placeholder="Enter full customer review text..." required></textarea>
						</div>
						<div class="col-12">
							<div class="form-check mt-2">
								<input class="form-check-input" type="checkbox" name="is_global" id="rv_is_global" value="1">
								<label class="form-check-label" for="rv_is_global">Make Review Global</label>
								<div class="text-muted small">Unchecked = product-specific only</div>
							</div>
						</div>
						<div class="col-12">
							<label class="form-label">Photos</label>
							<input type="file" class="form-control" name="photos[]" id="rv_photos" accept="image/*" multiple>
						</div>
						<div class="col-12">
							<span class="rv-status approved">● Directly Approved &amp; Published</span>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-warning text-white" id="rvSaveBtn">Save Review</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Settings Modal -->
<div class="modal fade" id="settingsModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><i class="isax isax-setting-2 text-warning"></i> Storefront Review Settings</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form id="settingsForm">
				<div class="modal-body">
					<h6 class="mb-1">Product Page Widget Layout</h6>
					<p class="text-muted small">Select how product reviews will be rendered on PDP (Product Detail Page) storefronts.</p>
					<div class="layout-pick" id="layoutPick">
						<?php foreach (array('carousel' => 'Carousel', 'grid' => 'Grid', 'list' => 'List') as $k => $label): ?>
							<label class="<?php echo $widget_layout === $k ? 'on' : ''; ?>">
								<input type="radio" name="widget_layout" value="<?php echo $k; ?>" <?php echo $widget_layout === $k ? 'checked' : ''; ?>>
								<?php echo $label; ?>
							</label>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-warning text-white">Save Settings</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var reviewModalEl = document.getElementById('reviewModal');
	var settingsModalEl = document.getElementById('settingsModal');
	var searchTimer = null;
	var urls = {
		search: <?php echo json_encode(base_url('reviews/search_products')); ?>,
		get: <?php echo json_encode(base_url('reviews/get_review/')); ?>,
		save: <?php echo json_encode(base_url('reviews/save')); ?>,
		status: <?php echo json_encode(base_url('reviews/update_status')); ?>,
		del: <?php echo json_encode(base_url('reviews/delete_review')); ?>,
		settings: <?php echo json_encode(base_url('reviews/save_settings')); ?>
	};

	function getModal(el) {
		if (!el || !window.bootstrap || !bootstrap.Modal) return null;
		return bootstrap.Modal.getOrCreateInstance(el);
	}
	function showModal(el) {
		var m = getModal(el);
		if (m) m.show();
	}
	function hideModal(el) {
		var m = getModal(el);
		if (m) m.hide();
	}
	function toast(msg, ok) {
		if (window.toastr) { ok ? toastr.success(msg) : toastr.error(msg); }
		else { alert(msg); }
	}

	function resetForm() {
		var form = document.getElementById('reviewForm');
		if (form) form.reset();
		document.getElementById('rv_id').value = '';
		document.getElementById('rv_product_id').value = '';
		document.getElementById('rv_product_type').value = 'product';
		document.getElementById('rv_prod_name').value = '';
		document.getElementById('productPicked').classList.add('d-none');
		document.getElementById('productSearchWrap').classList.remove('d-none');
		document.getElementById('productSearch').value = '';
		document.getElementById('productSearchResults').style.display = 'none';
		document.getElementById('reviewModalTitle').textContent = 'Add Review Manually';
		document.getElementById('rvSaveBtn').style.display = '';
		document.getElementById('rv_rating_date').value = '<?php echo date('Y-m-d'); ?>';
		document.getElementById('rv_rating_time').value = '<?php echo date('H:i'); ?>';
	}

	function pickProduct(p) {
		document.getElementById('rv_product_id').value = p.id;
		document.getElementById('rv_product_type').value = p.product_type || 'product';
		document.getElementById('rv_prod_name').value = p.name || '';
		document.getElementById('pickedName').textContent = p.name || 'Product';
		var bits = [];
		if (p.sku) bits.push('SKU: ' + p.sku);
		if (p.price) bits.push('₹' + Number(p.price).toLocaleString('en-IN'));
		bits.push(p.product_type || 'product');
		document.getElementById('pickedMeta').textContent = bits.join(' · ');
		document.getElementById('productPicked').classList.remove('d-none');
		document.getElementById('productSearchWrap').classList.add('d-none');
		document.getElementById('productSearchResults').style.display = 'none';
	}

	var btnAdd = document.getElementById('btnAddReview');
	if (btnAdd) {
		btnAdd.addEventListener('click', function(e) {
			e.preventDefault();
			resetForm();
			showModal(reviewModalEl);
		});
	}
	var btnSettings = document.getElementById('btnReviewSettings');
	if (btnSettings) {
		btnSettings.addEventListener('click', function(e) {
			e.preventDefault();
			showModal(settingsModalEl);
		});
	}
	var btnChange = document.getElementById('btnChangeProduct');
	if (btnChange) {
		btnChange.addEventListener('click', function() {
			document.getElementById('productPicked').classList.add('d-none');
			document.getElementById('productSearchWrap').classList.remove('d-none');
			document.getElementById('productSearch').focus();
		});
	}

	var productSearch = document.getElementById('productSearch');
	if (productSearch) {
		productSearch.addEventListener('input', function() {
			var q = this.value.trim();
			clearTimeout(searchTimer);
			searchTimer = setTimeout(function() {
				var box = document.getElementById('productSearchResults');
				if (q.length < 1) { box.style.display = 'none'; return; }
				fetch(urls.search + '?q=' + encodeURIComponent(q))
					.then(function(r) { return r.json(); })
					.then(function(json) {
						if (!json.success) { box.style.display = 'none'; return; }
						var rows = json.data || [];
						if (!rows.length) {
							box.innerHTML = '<div class="p-2 text-muted">No products found</div>';
						} else {
							box.innerHTML = rows.map(function(p, idx) {
								var meta = [p.sku ? ('SKU: ' + p.sku) : '', p.price ? ('₹' + Number(p.price).toLocaleString('en-IN')) : '', p.product_type].filter(Boolean).join(' · ');
								return '<button type="button" data-idx="' + idx + '"><strong></strong><br><small class="text-muted"></small></button>';
							}).join('');
							box.querySelectorAll('button[data-idx]').forEach(function(btn) {
								var p = rows[parseInt(btn.getAttribute('data-idx'), 10)];
								btn.querySelector('strong').textContent = p.name || '';
								btn.querySelector('small').textContent = [p.sku ? ('SKU: ' + p.sku) : '', p.price ? ('₹' + Number(p.price).toLocaleString('en-IN')) : '', p.product_type].filter(Boolean).join(' · ');
								btn.addEventListener('click', function() { pickProduct(p); });
							});
						}
						box.style.display = 'block';
					})
					.catch(function() { box.style.display = 'none'; });
			}, 250);
		});
	}

	document.querySelectorAll('#layoutPick label').forEach(function(lab) {
		lab.addEventListener('click', function() {
			document.querySelectorAll('#layoutPick label').forEach(function(l) { l.classList.remove('on'); });
			this.classList.add('on');
		});
	});

	function loadReview(id, edit) {
		fetch(urls.get + id)
			.then(function(r) { return r.json(); })
			.then(function(json) {
				if (!json.success) { toast(json.message || 'Not found', false); return; }
				var d = json.data;
				resetForm();
				document.getElementById('reviewModalTitle').textContent = edit ? 'Edit Review' : 'View Review';
				document.getElementById('rv_id').value = d.id;
				pickProduct({
					id: d.product_id,
					name: (d.product_meta && d.product_meta.name) || d.prod_name,
					sku: (d.product_meta && d.product_meta.sku) || '',
					price: (d.product_meta && d.product_meta.price) || 0,
					product_type: d.product_type
				});
				document.getElementById('rv_cust_name').value = d.cust_name || '';
				document.getElementById('rv_cust_email').value = d.cust_email || '';
				document.getElementById('rv_cust_city').value = d.cust_city || '';
				document.getElementById('rv_rating').value = String(parseInt(d.rating, 10) || 5);
				document.getElementById('rv_rating_date').value = d.rating_date || '';
				document.getElementById('rv_rating_time').value = (d.rating_time || '').slice(0, 5);
				document.getElementById('rv_rating_title').value = d.rating_title || '';
				document.getElementById('rv_rating_desc').value = d.rating_desc || '';
				document.getElementById('rv_is_global').checked = Number(d.is_global) === 1;
				document.getElementById('rvSaveBtn').style.display = edit ? '' : 'none';
				showModal(reviewModalEl);
			})
			.catch(function() { toast('Failed to load review', false); });
	}

	document.querySelectorAll('.btn-view').forEach(function(btn) {
		btn.addEventListener('click', function() { loadReview(btn.getAttribute('data-id'), false); });
	});
	document.querySelectorAll('.btn-edit').forEach(function(btn) {
		btn.addEventListener('click', function() { loadReview(btn.getAttribute('data-id'), true); });
	});
	document.querySelectorAll('.btn-status').forEach(function(btn) {
		btn.addEventListener('click', function() {
			var fd = new FormData();
			fd.append('id', btn.getAttribute('data-id'));
			fd.append('status', btn.getAttribute('data-status'));
			fetch(urls.status, { method: 'POST', body: fd })
				.then(function(r) { return r.json(); })
				.then(function(json) {
					toast(json.message || (json.success ? 'Updated' : 'Failed'), !!json.success);
					if (json.success) location.reload();
				})
				.catch(function() { toast('Request failed', false); });
		});
	});
	document.querySelectorAll('.btn-delete').forEach(function(btn) {
		btn.addEventListener('click', function() {
			if (!confirm('Delete this review permanently?')) return;
			var fd = new FormData();
			fd.append('id', btn.getAttribute('data-id'));
			fetch(urls.del, { method: 'POST', body: fd })
				.then(function(r) { return r.json(); })
				.then(function(json) {
					toast(json.message || (json.success ? 'Deleted' : 'Failed'), !!json.success);
					if (json.success) location.reload();
				})
				.catch(function() { toast('Request failed', false); });
		});
	});

	var reviewForm = document.getElementById('reviewForm');
	if (reviewForm) {
		reviewForm.addEventListener('submit', function(e) {
			e.preventDefault();
			if (!document.getElementById('rv_product_id').value) {
				toast('Please select a product', false);
				return;
			}
			fetch(urls.save, { method: 'POST', body: new FormData(reviewForm) })
				.then(function(r) { return r.json(); })
				.then(function(json) {
					toast(json.message || (json.success ? 'Saved' : 'Failed'), !!json.success);
					if (json.success) location.reload();
				})
				.catch(function() { toast('Request failed', false); });
		});
	}

	var settingsForm = document.getElementById('settingsForm');
	if (settingsForm) {
		settingsForm.addEventListener('submit', function(e) {
			e.preventDefault();
			fetch(urls.settings, { method: 'POST', body: new FormData(settingsForm) })
				.then(function(r) { return r.json(); })
				.then(function(json) {
					toast(json.message || (json.success ? 'Saved' : 'Failed'), !!json.success);
					if (json.success) hideModal(settingsModalEl);
				})
				.catch(function() { toast('Request failed', false); });
		});
	}
});
</script>
