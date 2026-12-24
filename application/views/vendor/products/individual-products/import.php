<!-- Start Breadcrumb -->
<div class="d-flex d-block align-items-center justify-content-between flex-wrap gap-3 mb-3">
	<div>
		<h6><a href="<?php echo base_url('products/individual-products'); ?>"><i class="isax isax-arrow-left me-2"></i>Bulk Import Individual Products</a></h6>
	</div>
	<div class="d-flex gap-2">
		<a href="<?php echo base_url('products/individual-products/import/all'); ?>" class="btn btn-primary">
			<i class="isax isax-document-download"></i> Download all products
		</a>
		<a href="<?php echo base_url('products/individual-products/import/template'); ?>" class="btn btn-outline-primary">
			<i class="isax isax-document-download"></i> Download Website Template
		</a>
		<a href="<?php echo base_url('products/individual-products'); ?>" class="btn btn-outline-secondary">Back to List</a>
	</div>
</div>
<!-- End Breadcrumb -->

<div class="row">
	<div class="col-lg-8">
		<div class="card mb-3">
			<div class="card-body">
				<h2 class="border-bottom pb-3 mb-3">Upload Excel File</h2>
				<?php echo form_open_multipart(base_url('products/individual-products/import')); ?>
					<div class="mb-3">
						<label class="form-label">Excel file (.xlsx) <span class="text-danger">*</span></label>
						<input type="file" name="import_file" class="form-control" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
						<small class="text-muted fs-13">Upload the all-products file or the blank template. Row 1 must contain column headers. Maximum size is 15 MB. Images and variation prices are not imported.</small>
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
					<li class="mb-2">Download <strong>all products</strong> to edit the current individual products, or download the blank website template to add rows.</li>
					<li class="mb-2">Fill the <strong>Individual Products</strong> sheet. Columns follow the add form, without images or variation grids.</li>
					<li class="mb-2">Category and subcategory can be picked from the list or typed. An existing name saves that master id. A new name is added on confirm. A vendor can have at most 3 parent categories.</li>
					<li class="mb-2">A product that already has size or colour prices is updated on these base fields only. Variation prices stay unchanged.</li>
					<li><strong>ISBN is required.</strong> The same ISBN updates that product. A new ISBN creates a product with no variations. A blank ISBN is an error.</li>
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
