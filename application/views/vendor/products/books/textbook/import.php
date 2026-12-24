<!-- Start Breadcrumb -->
<div class="d-flex d-block align-items-center justify-content-between flex-wrap gap-3 mb-3">
	<div>
		<h6><a href="<?php echo base_url('products/textbook'); ?>"><i class="isax isax-arrow-left me-2"></i>Bulk Import Textbooks</a></h6>
	</div>
	<div class="d-flex gap-2">
		<a href="<?php echo base_url('products/textbook/import/all'); ?>" class="btn btn-primary">
			<i class="isax isax-document-download"></i> Download all products
		</a>
		<a href="<?php echo base_url('products/textbook/import/template?target=website'); ?>"
		   id="downloadTemplateBtn"
		   data-base-url="<?php echo base_url('products/textbook/import/template'); ?>"
		   class="btn btn-outline-primary">
			<i class="isax isax-document-download"></i> <span id="downloadTemplateLabel">Download Website Template</span>
		</a>
		<a href="<?php echo base_url('products/textbook'); ?>" class="btn btn-outline-secondary">Back to List</a>
	</div>
</div>
<!-- End Breadcrumb -->

<div class="row">
	<div class="col-lg-8">
		<div class="card mb-3">
			<div class="card-body">
				<h2 class="border-bottom pb-3 mb-3">Upload Excel File</h2>
				<?php echo form_open_multipart(base_url('products/textbook/import')); ?>
					<?php if (!empty($has_pos_books)): ?>
					<div class="mb-3">
						<label class="form-label fw-semibold">Import For <span class="text-danger">*</span></label>
						<div class="d-flex flex-wrap gap-3">
							<label class="border rounded p-2 px-3 d-flex align-items-start gap-2 cursor-pointer flex-grow-1" style="min-width: 220px;">
								<input type="radio" name="import_target" value="website" class="form-check-input mt-1" checked>
								<span>
									<strong class="d-block">Website (Visible on Storefront)</strong>
									<small class="text-muted">All existing required fields apply. Products show on website.</small>
								</span>
							</label>
							<label class="border rounded p-2 px-3 d-flex align-items-start gap-2 cursor-pointer flex-grow-1" style="min-width: 220px;">
								<input type="radio" name="import_target" value="system" class="form-check-input mt-1">
								<span>
									<strong class="d-block">System Only (POS / Internal)</strong>
									<small class="text-muted">Only <strong>Product Name, ISBN, MRP, Selling Price</strong> required. Publisher optional. Hidden from website.</small>
								</span>
							</label>
						</div>
					</div>
					<?php endif; ?>
					<div class="mb-3">
						<label class="form-label">Excel file (.xlsx) <span class="text-danger">*</span></label>
						<input type="file" name="import_file" class="form-control" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
						<small class="text-muted fs-13">Upload the all-products file or the blank template. Row 1 must contain column headers. Maximum size is 15 MB. Images are not imported.</small>
					</div>
					<button type="submit" class="btn btn-primary">
						<i class="isax isax-eye me-1"></i> Preview Import
					</button>
				<?php echo form_close(); ?>
			</div>
		</div>
	</div>
	<div class="col-lg-4">
		<div class="card mb-3">
			<div class="card-body">
				<h2 class="border-bottom pb-3 mb-3">Instructions</h2>
				<ul class="mb-0 ps-3">
					<li class="mb-2">Download <strong>all products</strong> to edit the current textbooks, or download the blank website template to add rows.</li>
					<li class="mb-2">Fill the <strong>Textbooks</strong> sheet. Website columns match the product form, including cost price.</li>
					<li class="mb-2">Publisher, board, grades, ages, subjects, and types can be picked from the list or typed. An existing name saves that master id. A new name is added on confirm.</li>
					<li class="mb-2">Grade/Age, Is Individual, Is Set, and Status stay as fixed choices. Grades, ages, subjects, and types can use several names separated by commas.</li>
					<li class="mb-2"><strong>ISBN is required.</strong> The same ISBN updates that textbook. A new ISBN creates a product. A blank ISBN is an error.</li>
					<li>Products are saved to both the textbook catalog and the unified product table.</li>
				</ul>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view('vendor/products/_book_import_preview'); ?>

<?php if (!empty($import_results)): ?>
	<div class="card">
		<div class="card-body">
			<h2 class="border-bottom pb-3 mb-3">Import Results</h2>
			<div class="row mb-3">
				<div class="col-md-3"><strong>Total rows:</strong> <?php echo (int) $import_results['total']; ?></div>
				<div class="col-md-3 text-success"><strong>Created:</strong> <?php echo (int) $import_results['created']; ?></div>
				<div class="col-md-3 text-primary"><strong>Updated:</strong> <?php echo (int) $import_results['updated']; ?></div>
				<div class="col-md-3 text-danger"><strong>Failed:</strong> <?php echo (int) $import_results['failed']; ?></div>
			</div>
			<?php if (!empty($import_results['rows'])): ?>
				<div class="table-responsive">
					<table class="table table-bordered table-sm">
						<thead>
							<tr>
								<th style="width:80px;">Row</th>
								<th style="width:100px;">Status</th>
								<th>Message</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($import_results['rows'] as $row): ?>
								<tr class="<?php echo $row['status'] === 'failed' ? 'table-danger' : ($row['status'] === 'updated' ? 'table-info' : ''); ?>">
									<td><?php echo (int) $row['line']; ?></td>
									<td><?php echo htmlspecialchars(ucfirst($row['status'])); ?></td>
									<td><?php echo htmlspecialchars($row['message']); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endif; ?>
		</div>
	</div>
<?php endif; ?>

<script>
(function() {
	var btn = document.getElementById('downloadTemplateBtn');
	var lbl = document.getElementById('downloadTemplateLabel');
	if (!btn) return;
	var baseUrl = btn.getAttribute('data-base-url') || '';
	function syncTemplateLink() {
		var checked = document.querySelector('input[name="import_target"]:checked');
		var target = (checked && checked.value === 'system') ? 'system' : 'website';
		btn.setAttribute('href', baseUrl + '?target=' + target);
		if (lbl) {
			lbl.textContent = target === 'system' ? 'Download System Template' : 'Download Website Template';
		}
	}
	document.querySelectorAll('input[name="import_target"]').forEach(function(el) {
		el.addEventListener('change', syncTemplateLink);
	});
	syncTemplateLink();
})();
</script>
