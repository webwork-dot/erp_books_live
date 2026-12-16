<style>
.stn-form .stn-section-title { color: var(--vendor-primary, #6f42c1); font-size: 0.88rem; font-weight: 650; margin: 0; }
.stn-form .form-label { font-size: 0.75rem; font-weight: 600; margin-bottom: 0.15rem; }
.stn-form .card { border: 1px solid #e6ebf2; border-radius: 10px; }
.stn-form .card-body { padding: 0.8rem 0.95rem !important; }
.stn-form textarea.form-control { min-height: 48px; }
.stn-form .select2-container { width: 100% !important; }
.stn-form .stn-head {
	display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
	margin-bottom: 0.55rem; padding-bottom: 0.45rem; border-bottom: 1px solid #eef2f7;
}
.stn-form .stn-field { margin-bottom: 0.5rem; }
.stn-form .stn-field:last-child { margin-bottom: 0; }
.stn-form .stn-page-head {
	display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;
	margin-bottom: 0.65rem; position: sticky; top: 56px; z-index: 40;
	background: var(--erp-surface, #F5F6F8); padding: 0.45rem 0; margin-top: -0.15rem;
	border-bottom: 1px solid #eef2f7; box-shadow: 0 6px 12px -8px rgba(15, 23, 42, 0.12);
}
.stn-form .stn-page-head-left { display: flex; align-items: center; gap: 0.5rem; min-width: 0; }
.stn-form .stn-page-actions { display: flex; align-items: center; gap: 0.5rem; }
.stn-form .stn-select-wrap { display: flex; gap: 0.35rem; align-items: stretch; }
.stn-form .stn-select-wrap .select2-container { flex: 1; min-width: 0; }
.stn-form .stn-add-btn {
	flex-shrink: 0; width: 34px; min-height: 31px; padding: 0;
	display: inline-flex; align-items: center; justify-content: center;
}
.stn-form .stn-image-box {
	display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;
	padding: 0.55rem 0.65rem; border: 1px dashed #d5dbe6; border-radius: 10px; background: #fafbfd;
}
.stn-form .stn-image-icon {
	width: 40px; height: 40px; border-radius: 8px; flex-shrink: 0;
	display: inline-flex; align-items: center; justify-content: center;
	background: #f3eefc; color: var(--vendor-primary, #6f42c1); font-size: 1rem;
}
.stn-form .stn-image-meta { flex: 1 1 140px; min-width: 0; }
.stn-form .stn-image-meta .stn-image-title { font-size: 0.78rem; font-weight: 650; color: #343a40; margin: 0; }
.stn-form .stn-image-meta .stn-image-hint { font-size: 0.68rem; color: #8a94a6; margin: 0.1rem 0 0; }
.stn-form .stn-image-file { flex: 1 1 160px; max-width: 100%; }
.stn-form .input-group { flex-wrap: nowrap !important; }
.stn-form .stn-price-prefix {
	font-size: 0.75rem; font-weight: 600; color: #6c757d; background: #f4f6f9; border-color: #dee2e6;
	min-width: 2rem; justify-content: center;
}
.stn-form .stn-price-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.55rem; }
.stn-form .stn-price-hint { font-size: 0.65rem; color: #8a94a6; margin-top: 0.15rem; line-height: 1.2; }
.stn-form .stn-status-toggle {
	position: relative; display: inline-flex; align-items: center; gap: 0.45rem;
	margin: 0; cursor: pointer; user-select: none;
}
.stn-form .stn-status-toggle input {
	position: absolute; opacity: 0; width: 1px; height: 1px; pointer-events: none;
}
.stn-form .stn-status-track {
	position: relative; width: 2.55rem; height: 1.35rem; flex-shrink: 0;
	border-radius: 999px; background: #d8dee8; border: 1px solid #cfd6e1;
	transition: background .18s ease, border-color .18s ease;
}
.stn-form .stn-status-track::after {
	content: ""; position: absolute; top: 1px; left: 1px;
	width: 1.05rem; height: 1.05rem; border-radius: 50%;
	background: #fff; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.18);
	transition: transform .18s ease;
}
.stn-form .stn-status-toggle input:checked + .stn-status-track {
	background: var(--vendor-primary, #6f42c1); border-color: var(--vendor-primary, #6f42c1);
}
.stn-form .stn-status-toggle input:checked + .stn-status-track::after {
	transform: translateX(1.15rem);
}
.stn-form .stn-status-toggle input:focus-visible + .stn-status-track {
	outline: 2px solid rgba(111, 66, 193, 0.35); outline-offset: 2px;
}
.stn-form .stn-status-text {
	font-size: 0.72rem; font-weight: 650; color: #8a94a6; min-width: 3.2rem;
}
.stn-form .stn-status-toggle input:checked ~ .stn-status-text { color: var(--vendor-primary, #6f42c1); }
.stn-form .stn-status-text::before { content: "Inactive"; }
.stn-form .stn-status-toggle input:checked ~ .stn-status-text::before { content: "Active"; }
.stn-form .stn-subhead {
	display: flex; align-items: center; gap: 0.45rem;
	font-size: 0.68rem; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase;
	color: #8a94a6; margin: 0.65rem 0 0.4rem;
}
.stn-form .stn-subhead:first-of-type { margin-top: 0; }
.stn-form .stn-subhead::after {
	content: ""; flex: 1; height: 1px; background: #eef2f7;
}
.stn-form .stn-codes-grid {
	display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.5rem;
}
.stn-form .ckeditor { min-height: 100px; }
.stn-form .stn-cols { align-items: stretch; }
.stn-form .stn-cols > [class*="col-"] { display: flex; flex-direction: column; gap: 0.5rem; }
.stn-form .stn-cols .card { width: 100%; }
.stn-form .stn-accordion-btn {
	display: flex; align-items: center; justify-content: space-between; gap: 0.65rem; width: 100%;
	padding: 0.15rem 0.1rem; margin: 0; border: 0; background: transparent; text-align: left; cursor: pointer;
	border-radius: 8px; transition: background .15s ease;
}
.stn-form .stn-accordion-btn:hover { background: #f7f8fb; }
.stn-form .stn-accordion-btn:focus-visible { outline: 2px solid rgba(111, 66, 193, 0.3); outline-offset: 2px; }
.stn-form .stn-accordion-left {
	display: flex; align-items: center; gap: 0.55rem; min-width: 0; pointer-events: none;
}
.stn-form .stn-accordion-icon {
	width: 30px; height: 30px; border-radius: 8px; flex-shrink: 0;
	display: inline-flex; align-items: center; justify-content: center;
	background: #f3eefc; color: var(--vendor-primary, #6f42c1); font-size: 0.9rem;
}
.stn-form .stn-accordion-copy { min-width: 0; }
.stn-form .stn-accordion-copy .stn-section-title { display: block; line-height: 1.2; }
.stn-form .stn-accordion-hint {
	display: block; font-size: 0.66rem; color: #8a94a6; font-weight: 500; margin-top: 0.1rem;
}
.stn-form .stn-accordion-chevron {
	width: 1.35rem; height: 1.35rem; flex-shrink: 0; border-radius: 999px;
	background-color: #f1f3f7;
	background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%236c757d'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
	background-repeat: no-repeat; background-position: center; background-size: 0.75rem;
	transition: transform .2s ease, background-color .15s ease;
}
.stn-form .stn-accordion-btn:not(.collapsed) .stn-accordion-chevron {
	transform: rotate(180deg); background-color: #f3eefc;
}
.stn-form .stn-accordion-body { padding-top: 0.55rem; }
.stn-form .card.stn-accordion > .card-body { padding-top: 0.55rem !important; padding-bottom: 0.55rem !important; }
.stn-form .card.stn-accordion > .card-body > .stn-head { margin-bottom: 0; padding-bottom: 0; border-bottom: 0; }
.stn-form .card.stn-accordion.is-open > .card-body {
	padding-top: 0.7rem !important; padding-bottom: 0.8rem !important;
}
.stn-form .card.stn-accordion.is-open > .card-body > .stn-head {
	margin-bottom: 0.55rem; padding-bottom: 0.45rem; border-bottom: 1px solid #eef2f7;
}
.stn-form { padding-bottom: 0.25rem; }
@media (max-width: 575.98px) {
	.stn-form .stn-price-grid,
	.stn-form .stn-codes-grid { grid-template-columns: 1fr; }
}
</style>

<?php echo form_open_multipart(base_url('products/stationery/edit/' . $stationery['id']), array('id' => 'stationery-form', 'class' => 'stn-form', 'autocomplete' => 'off')); ?>

<div class="stn-page-head">
	<div class="stn-page-head-left">
		<a href="<?php echo base_url('products/stationery'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
	<div>
			<h6 class="mb-0">Edit Stationery</h6>
			<small class="text-muted">Update stationery product</small>
		</div>
	</div>
	<div class="stn-page-actions">
		<a href="<?php echo base_url('products/stationery'); ?>" class="btn btn-outline-secondary btn-sm">
			<i class="isax isax-close-circle me-1"></i>Cancel
		</a>
		<button type="submit" class="btn btn-primary btn-sm">
			<i class="isax isax-tick-circle me-1"></i>Update Stationery
		</button>
	</div>
</div>

<?php if (validation_errors()): ?>
	<div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
		<strong>Please fix the following errors:</strong>
		<ul class="mb-0 mt-1 fs-13">
			<?php echo validation_errors('<li>', '</li>'); ?>
		</ul>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>

<div class="row g-2 stn-cols">
	<!-- LEFT -->
	<div class="col-lg-6">
		<div class="card">
			<div class="card-body">
				<div class="stn-head">
					<div class="stn-section-title"><i class="isax isax-note-1 me-1"></i>Details</div>
					<?php
					$is_active = ((string) set_value('status', $stationery['status']) === 'active');
					?>
					<input type="hidden" name="status" value="inactive">
					<div class="d-flex align-items-center gap-3 flex-wrap">
						<?php $show_web_st = !isset($stationery['show_on_website']) || (int) $stationery['show_on_website'] === 1; ?>
						<input type="hidden" name="show_on_website" value="0">
						<label class="form-check form-switch mb-0 d-inline-flex align-items-center gap-2" title="Enable to show this product on the website; disable for System / POS only">
							<input type="checkbox" class="form-check-input m-0" name="show_on_website" id="stn_show_on_website" value="1" <?php echo $show_web_st ? 'checked' : ''; ?>>
							<span class="small fw-semibold">Show on Website</span>
						</label>
						<label class="stn-status-toggle" for="stn_status" title="Product status">
							<input type="checkbox" name="status" id="stn_status" value="active" <?php echo $is_active ? 'checked' : ''; ?>>
							<span class="stn-status-track" aria-hidden="true"></span>
							<span class="stn-status-text"></span>
						</label>
					</div>
				</div>

				<div class="stn-subhead">Identity</div>
				<div class="row g-2">
					<div class="col-md-5">
						<div class="stn-field">
							<label class="form-label">Category <span class="text-danger">*</span></label>
							<div class="stn-select-wrap">
								<select name="category_id" id="category_id" class="form-select form-select-sm no-select2" required data-placeholder="Select Category">
									<option value=""></option>
									<?php if (!empty($categories)): ?>
										<?php foreach ($categories as $category): ?>
											<option value="<?php echo $category['id']; ?>" <?php echo ($stationery['category_id'] == $category['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($category['name']); ?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
								<button type="button" class="btn btn-outline-primary btn-sm stn-add-btn" data-bs-toggle="modal" data-bs-target="#addCategoryModal" title="Add Category">
									<i class="isax isax-add"></i>
								</button>
							</div>
							<?php echo form_error('category_id', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
					<div class="col-md-7">
						<div class="stn-field">
							<label class="form-label">Product Name <span class="text-danger">*</span></label>
							<input type="text" name="product_name" id="product_name" class="form-control form-control-sm" value="<?php echo set_value('product_name', $stationery['product_name']); ?>" placeholder="Display name" required>
							<?php echo form_error('product_name', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
					<div class="col-md-6">
						<div class="stn-field mb-0">
							<label class="form-label">Brand <span class="text-danger">*</span></label>
							<div class="stn-select-wrap">
								<select name="brand_id" id="brand_id" class="form-select form-select-sm no-select2" required data-placeholder="Select Brand">
									<option value=""></option>
									<?php if (!empty($brands)): ?>
										<?php foreach ($brands as $brand): ?>
											<option value="<?php echo $brand['id']; ?>" <?php echo (isset($stationery['brand_id']) && $stationery['brand_id'] == $brand['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($brand['name']); ?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
								<button type="button" class="btn btn-outline-primary btn-sm stn-add-btn" data-bs-toggle="modal" data-bs-target="#addBrandModal" title="Add Brand">
									<i class="isax isax-add"></i>
								</button>
							</div>
							<?php echo form_error('brand_id', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
					<?php $this->load->view('vendor/products/_purchase_vendor_field', array(
						'field_name' => 'purchase_vendor_id',
						'field_id' => 'purchase_vendor_id',
						'field_label' => 'Preferred supplier',
						'field_hint' => 'The wholesaler you buy this stationery from.',
						'field_selected' => (int) set_value('purchase_vendor_id', isset($purchase_vendor_id) ? $purchase_vendor_id : 0),
						'field_wrap' => 'stn-field',
						'purchase_vendors' => isset($purchase_vendors) ? $purchase_vendors : array(),
					)); ?>
					<div class="col-md-6">
						<div class="stn-field mb-0">
							<label class="form-label">Colour <span class="text-danger">*</span></label>
							<div class="stn-select-wrap">
								<select name="colour_id" id="colour_id" class="form-select form-select-sm no-select2" required data-placeholder="Select Colour">
									<option value=""></option>
									<?php if (!empty($colours)): ?>
										<?php foreach ($colours as $colour): ?>
											<option value="<?php echo $colour['id']; ?>" <?php echo (isset($stationery['colour_id']) && $stationery['colour_id'] == $colour['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($colour['name']); ?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
								<button type="button" class="btn btn-outline-primary btn-sm stn-add-btn" data-bs-toggle="modal" data-bs-target="#addColourModal" title="Add Colour">
									<i class="isax isax-add"></i>
								</button>
							</div>
							<?php echo form_error('colour_id', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
				</div>

				<div class="stn-subhead">Codes</div>
				<div class="stn-codes-grid">
					<div class="stn-field mb-0">
						<label class="form-label">ISBN / Barcode</label>
						<input type="text" name="isbn" id="isbn" class="form-control form-control-sm" value="<?php echo set_value('isbn', $stationery['isbn']); ?>" placeholder="Optional">
					</div>
					<div class="stn-field mb-0">
						<label class="form-label">SKU</label>
						<input type="text" name="sku" id="sku" class="form-control form-control-sm" value="<?php echo set_value('sku', $stationery['sku']); ?>" placeholder="Product code">
					</div>
					<div class="stn-field mb-0">
						<label class="form-label">School Set Code</label>
						<input type="text" name="product_code" id="product_code" class="form-control form-control-sm" value="<?php echo set_value('product_code', $stationery['product_code']); ?>" placeholder="Optional">
					</div>
				</div>

				<div class="stn-subhead">Stock rules</div>
				<div class="row g-2">
					<div class="col-md-6">
						<div class="stn-field mb-0">
							<label class="form-label">Min Quantity <span class="text-danger">*</span></label>
							<input type="number" name="min_quantity" id="min_quantity" class="form-control form-control-sm" value="<?php echo set_value('min_quantity', $stationery['min_quantity']); ?>" min="1" placeholder="1" required>
							<?php echo form_error('min_quantity', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
					<div class="col-md-6">
						<div class="stn-field mb-0">
							<label class="form-label">Days To Exchange</label>
							<input type="number" name="days_to_exchange" id="days_to_exchange" class="form-control form-control-sm" value="<?php echo set_value('days_to_exchange', $stationery['days_to_exchange']); ?>" min="0" placeholder="0">
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card stn-accordion" id="stnDescCard">
			<div class="card-body">
				<div class="stn-head">
					<button type="button" class="stn-accordion-btn collapsed" data-bs-toggle="collapse" data-bs-target="#stnDescCollapse" aria-expanded="false" aria-controls="stnDescCollapse">
						<span class="stn-accordion-left">
							<span class="stn-accordion-icon"><i class="isax isax-document-text"></i></span>
							<span class="stn-accordion-copy">
								<span class="stn-section-title">Description</span>
								<span class="stn-accordion-hint">Pointers & product copy</span>
							</span>
						</span>
						<span class="stn-accordion-chevron" aria-hidden="true"></span>
					</button>
				</div>
				<div id="stnDescCollapse" class="collapse">
					<div class="stn-accordion-body">
						<div class="stn-field">
							<label class="form-label">Pointers / Highlights</label>
							<textarea name="pointers" id="pointers" class="form-control ckeditor" rows="3"><?php echo set_value('pointers', $stationery['pointers']); ?></textarea>
						</div>
						<div class="stn-field mb-0">
							<label class="form-label">Product Description <span class="text-danger">*</span></label>
							<textarea name="product_description" id="product_description" class="form-control ckeditor" rows="3"><?php echo set_value('product_description', $stationery['product_description']); ?></textarea>
							<?php echo form_error('product_description', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card stn-accordion" id="stnPackCard">
			<div class="card-body">
				<div class="stn-head">
					<button type="button" class="stn-accordion-btn collapsed" data-bs-toggle="collapse" data-bs-target="#stnPackCollapse" aria-expanded="false" aria-controls="stnPackCollapse">
						<span class="stn-accordion-left">
							<span class="stn-accordion-icon"><i class="isax isax-box-1"></i></span>
							<span class="stn-accordion-copy">
								<span class="stn-section-title">Packaging Size</span>
								<span class="stn-accordion-hint">Length, width, height & weight</span>
							</span>
						</span>
						<span class="stn-accordion-chevron" aria-hidden="true"></span>
					</button>
				</div>
				<div id="stnPackCollapse" class="collapse">
					<div class="stn-accordion-body">
						<div class="row g-2">
							<div class="col-6">
								<div class="stn-field">
									<label class="form-label">Length (cm)</label>
									<input type="number" name="packaging_length" id="packaging_length" class="form-control form-control-sm" value="<?php echo set_value('packaging_length', $stationery['packaging_length']); ?>" step="0.01" min="0">
								</div>
							</div>
							<div class="col-6">
								<div class="stn-field">
									<label class="form-label">Width (cm)</label>
									<input type="number" name="packaging_width" id="packaging_width" class="form-control form-control-sm" value="<?php echo set_value('packaging_width', $stationery['packaging_width']); ?>" step="0.01" min="0">
								</div>
							</div>
							<div class="col-6">
								<div class="stn-field mb-0">
									<label class="form-label">Height (cm)</label>
									<input type="number" name="packaging_height" id="packaging_height" class="form-control form-control-sm" value="<?php echo set_value('packaging_height', $stationery['packaging_height']); ?>" step="0.01" min="0">
								</div>
							</div>
							<div class="col-6">
								<div class="stn-field mb-0">
									<label class="form-label">Weight (gm)</label>
									<input type="number" name="packaging_weight" id="packaging_weight" class="form-control form-control-sm" value="<?php echo set_value('packaging_weight', $stationery['packaging_weight']); ?>" step="0.01" min="0">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card stn-accordion" id="stnMetaCard">
			<div class="card-body">
				<div class="stn-head">
					<button type="button" class="stn-accordion-btn collapsed" data-bs-toggle="collapse" data-bs-target="#stnMetaCollapse" aria-expanded="false" aria-controls="stnMetaCollapse">
						<span class="stn-accordion-left">
							<span class="stn-accordion-icon"><i class="isax isax-global"></i></span>
							<span class="stn-accordion-copy">
								<span class="stn-section-title">Meta Details</span>
								<span class="stn-accordion-hint">SEO title, keywords & description</span>
							</span>
						</span>
						<span class="stn-accordion-chevron" aria-hidden="true"></span>
					</button>
				</div>
				<div id="stnMetaCollapse" class="collapse">
					<div class="stn-accordion-body">
						<div class="stn-field">
							<label class="form-label">Meta Title</label>
							<input type="text" name="meta_title" id="meta_title" class="form-control form-control-sm" value="<?php echo set_value('meta_title', $stationery['meta_title']); ?>">
						</div>
						<div class="stn-field">
							<label class="form-label">Meta Keywords</label>
							<textarea name="meta_keywords" id="meta_keywords" class="form-control form-control-sm" rows="2"><?php echo set_value('meta_keywords', $stationery['meta_keywords']); ?></textarea>
						</div>
						<div class="stn-field mb-0">
							<label class="form-label">Meta Description</label>
							<textarea name="meta_description" id="meta_description" class="form-control form-control-sm" rows="2"><?php echo set_value('meta_description', $stationery['meta_description']); ?></textarea>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- RIGHT -->
	<div class="col-lg-6">
		<div class="card">
			<div class="card-body">
				<div class="stn-head">
					<div class="stn-section-title"><i class="isax isax-money-4 me-1"></i>Price</div>
				</div>
				<div class="stn-price-grid">
					<div class="stn-field mb-0">
						<label class="form-label">Cost Price</label>
						<div class="input-group input-group-sm">
							<span class="input-group-text stn-price-prefix">₹</span>
							<input type="number" name="cost_price" id="cost_price" class="form-control form-control-sm" value="<?php echo set_value('cost_price', isset($stationery['cost_price']) ? $stationery['cost_price'] : ''); ?>" step="0.01" min="0" placeholder="0.00">
						</div>
						<div class="stn-price-hint">Auto from PO if blank</div>
						<?php echo form_error('cost_price', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
					</div>
					<div class="stn-field mb-0">
						<label class="form-label">MRP <span class="text-danger">*</span></label>
						<div class="input-group input-group-sm">
							<span class="input-group-text stn-price-prefix">₹</span>
							<input type="number" name="mrp" id="mrp" class="form-control form-control-sm" value="<?php echo set_value('mrp', $stationery['mrp']); ?>" step="0.01" min="0" placeholder="0.00" required>
						</div>
						<?php echo form_error('mrp', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
					</div>
					<div class="stn-field mb-0">
						<label class="form-label">Selling (Incl. GST) <span class="text-danger">*</span></label>
						<div class="input-group input-group-sm">
							<span class="input-group-text stn-price-prefix">₹</span>
							<input type="number" name="selling_price" id="selling_price" class="form-control form-control-sm" value="<?php echo set_value('selling_price', $stationery['selling_price']); ?>" step="0.01" min="0" placeholder="0.00" required>
						</div>
						<div class="stn-price-hint">Must be ≤ MRP</div>
						<?php echo form_error('selling_price', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						<div id="selling_price_error" class="text-danger fs-12 mt-1" style="display: none;">Selling price must be ≤ MRP</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card">
			<div class="card-body">
				<div class="stn-head">
					<div class="stn-section-title"><i class="isax isax-receipt-2 me-1"></i>Tax</div>
				</div>
				<div class="row g-2">
					<div class="col-md-6">
						<div class="stn-field mb-0">
							<label class="form-label">GST (%) <span class="text-danger">*</span></label>
							<select name="gst_percentage" id="gst_percentage" class="form-select form-select-sm no-select2" required data-placeholder="Select GST %">
								<option value=""></option>
								<?php
								$current_gst = set_value('gst_percentage', floatval($stationery['gst_percentage']));
								$gst_options = [0, 5, 12, 18, 28];
								foreach ($gst_options as $gst_val):
									$selected = ($current_gst != '' && floatval($current_gst) == $gst_val) ? 'selected' : '';
									if (empty($selected) && !empty(set_value('gst_percentage'))) {
										$selected = (set_value('gst_percentage') == $gst_val) ? 'selected' : '';
									}
								?>
									<option value="<?php echo $gst_val; ?>" <?php echo $selected; ?>><?php echo $gst_val; ?>%</option>
								<?php endforeach; ?>
								<?php if (!empty($current_gst) && !in_array(floatval($current_gst), $gst_options)): ?>
									<option value="<?php echo htmlspecialchars($current_gst); ?>" selected><?php echo htmlspecialchars($current_gst); ?>%</option>
								<?php endif; ?>
							</select>
							<?php echo form_error('gst_percentage', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
					<input type="hidden" name="gst_type" id="gst_type" value="<?php echo set_value('gst_type', $stationery['gst_type']); ?>">
					<div class="col-md-6">
						<div class="stn-field mb-0">
							<label class="form-label">HSN</label>
							<input type="text" name="hsn" id="hsn" class="form-control form-control-sm" value="<?php echo set_value('hsn', $stationery['hsn']); ?>">
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card">
			<div class="card-body">
				<div class="stn-head">
					<div class="stn-section-title"><i class="isax isax-gallery me-1"></i>Images</div>
				</div>
				<div class="stn-image-box">
					<div class="stn-image-icon"><i class="isax isax-document-upload"></i></div>
					<div class="stn-image-meta">
						<p class="stn-image-title">Product images</p>
						<p class="stn-image-hint">440×530 · Multiple · Drag to reorder · Leave empty to keep existing</p>
					</div>
					<div class="stn-image-file">
						<input type="file" name="images[]" id="images" class="form-control form-control-sm" accept="image/*" multiple>
					</div>
				</div>
				<div id="image-preview" class="mt-2 image-sortable-container">
								<?php if (isset($stationery_images) && !empty($stationery_images)): ?>
									<?php 
									$main_image_id = null;
									foreach ($stationery_images as $img): 
										if (isset($img['is_main']) && $img['is_main'] == 1) {
											$main_image_id = $img['id'];
										}
									endforeach;
									?>
									<?php foreach ($stationery_images as $img):
										$stored_path = trim($img['image_path']);
										if (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0) {
											$image_url = $stored_path;
										} else {
											$image_url = get_vendor_domain_url() . '/' . ltrim($stored_path, '/');
										}
									?>
										<div class="image-preview-item existing-image" data-image-id="<?php echo $img['id']; ?>" style="position: relative; display: inline-block; margin: 3px; cursor: move; vertical-align: top;">
											<img src="<?php echo $image_url; ?>" alt="Stationery Image" style="width: 120px; height: 120px; object-fit: cover; border: 2px solid #ddd; border-radius: 4px 4px 0 0; display: block;" onerror="<?php echo vendor_product_img_fallback_onerror(); ?>">
											<div class="image-buttons" style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.75); display: flex; gap: 2px; padding: 3px; border-radius: 0 0 4px 4px;">
												<button type="button" class="btn btn-sm set-main-existing-btn" data-image-id="<?php echo $img['id']; ?>" style="font-size: 10px; padding: 3px 6px; flex: 1; line-height: 1.2; border: none; white-space: nowrap; <?php echo ($img['id'] == $main_image_id) ? 'background: #28a745; color: #fff;' : 'background: #007bff; color: #fff;'; ?>">
													<?php echo ($img['id'] == $main_image_id) ? 'Main' : 'Set Main'; ?>
												</button>
												<button type="button" class="btn btn-sm btn-danger remove-existing-image-btn" data-image-id="<?php echo $img['id']; ?>" style="font-size: 10px; padding: 3px 6px; flex: 0 0 auto; line-height: 1.2; border: none; min-width: 28px;">
													<i class="isax isax-trash" style="font-size: 11px;"></i>
												</button>
											</div>
										</div>
									<?php endforeach; ?>
								<?php endif; ?>
							</div>
							<input type="hidden" name="image_order" id="image_order" value="">
							<input type="hidden" name="main_image_id" id="main_image_id" value="<?php echo isset($main_image_id) ? $main_image_id : ''; ?>">
							<input type="hidden" name="deleted_image_ids" id="deleted_image_ids" value="">
						</div>
							</div>
						</div>
					</div>
				
<?php echo form_close(); ?>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="addCategoryModalLabel">Add Category</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="addCategoryForm">
					<div class="mb-2">
						<label class="form-label">Name <span class="text-danger">*</span></label>
						<input type="text" name="name" id="category_name" class="form-control form-control-sm" required>
					</div>
					<div class="mb-0">
						<label class="form-label">Description</label>
						<textarea name="description" id="category_description" class="form-control form-control-sm" rows="2"></textarea>
					</div>
				</form>
			</div>
			<div class="modal-footer py-2">
				<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary btn-sm" onclick="addCategory()">Add Category</button>
			</div>
		</div>
	</div>
</div>

<!-- Add Brand Modal -->
<div class="modal fade" id="addBrandModal" tabindex="-1" aria-labelledby="addBrandModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="addBrandModalLabel">Add Brand</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="addBrandForm">
					<div class="mb-2">
						<label class="form-label">Name <span class="text-danger">*</span></label>
						<input type="text" name="name" id="brand_name" class="form-control form-control-sm" required>
					</div>
					<div class="mb-0">
						<label class="form-label">Description</label>
						<textarea name="description" id="brand_description" class="form-control form-control-sm" rows="2"></textarea>
					</div>
				</form>
			</div>
			<div class="modal-footer py-2">
				<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary btn-sm" onclick="addBrand()">Add Brand</button>
			</div>
		</div>
	</div>
</div>

<!-- Add Colour Modal -->
<div class="modal fade" id="addColourModal" tabindex="-1" aria-labelledby="addColourModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="addColourModalLabel">Add Colour</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="addColourForm">
					<div class="mb-2">
						<label class="form-label">Name <span class="text-danger">*</span></label>
						<input type="text" name="name" id="colour_name" class="form-control form-control-sm" required>
					</div>
					<div class="mb-0">
						<label class="form-label">Description</label>
						<textarea name="description" id="colour_description" class="form-control form-control-sm" rows="2"></textarea>
					</div>
				</form>
			</div>
			<div class="modal-footer py-2">
				<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary btn-sm" onclick="addColour()">Add Colour</button>
			</div>
		</div>
	</div>
</div>

<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/image-sortable.js'); ?>"></script>
<script>
(function ($) {
	function initStnSelect($el, opts) {
		if (!$.fn.select2 || !$el.length) return;
		if ($el.data('select2')) {
			$el.select2('destroy');
		}
		$el.select2($.extend({
			theme: 'bootstrap-5',
			width: '100%',
			placeholder: $el.data('placeholder') || 'Select',
			allowClear: !!$el.find('option[value=""]').length,
			minimumResultsForSearch: 8
		}, opts || {}));
	}

	function reinitSelect($select, selectedId, selectedName) {
		if ($select.hasClass('select2-hidden-accessible')) {
				$select.select2('destroy');
		}
		var option = new Option(selectedName, selectedId, true, true);
		$select.append(option);
		initStnSelect($select, {
			placeholder: $select.data('placeholder') || 'Select',
			allowClear: true
		});
	}

	var ckEditorsReady = false;
	function ensureCkEditors() {
		if (ckEditorsReady) return;
		if (typeof CKEDITOR === 'undefined') {
			setTimeout(ensureCkEditors, 100);
		return;
	}
		if (document.getElementById('product_description') && !CKEDITOR.instances['product_description']) {
			CKEDITOR.replace('product_description');
		}
		if (document.getElementById('pointers') && !CKEDITOR.instances['pointers']) {
			CKEDITOR.replace('pointers');
		}
		ckEditorsReady = true;
	}

	function wireAccordion(cardId, collapseId) {
		var card = document.getElementById(cardId);
		var panel = document.getElementById(collapseId);
		if (!card || !panel) return;
		panel.addEventListener('shown.bs.collapse', function () {
			card.classList.add('is-open');
			if (collapseId === 'stnDescCollapse') ensureCkEditors();
		});
		panel.addEventListener('hidden.bs.collapse', function () {
			card.classList.remove('is-open');
		});
	}

	function initEditFormHandlers() {
		var deletedImageIds = [];
		var deletedInput = document.getElementById('deleted_image_ids');
		var mainImageInput = document.getElementById('main_image_id');

		document.querySelectorAll('.set-main-existing-btn').forEach(function (btn) {
			btn.addEventListener('click', function (e) {
			e.preventDefault();
				var imageId = this.getAttribute('data-image-id');
			if (mainImageInput) {
				mainImageInput.value = imageId;
			}
				document.querySelectorAll('.set-main-existing-btn').forEach(function (b) {
				if (b.getAttribute('data-image-id') == imageId) {
					b.textContent = 'Main';
					b.style.background = '#28a745';
					b.style.color = '#fff';
				} else {
					b.textContent = 'Set Main';
					b.style.background = '#007bff';
					b.style.color = '#fff';
				}
			});
		});
	});
	
		document.querySelectorAll('.remove-existing-image-btn').forEach(function (btn) {
			btn.addEventListener('click', function (e) {
			e.preventDefault();
				var imageId = this.getAttribute('data-image-id');
			if (confirm('Are you sure you want to remove this image?')) {
				if (deletedImageIds.indexOf(imageId) === -1) {
					deletedImageIds.push(imageId);
				}
				if (deletedInput) {
					deletedInput.value = deletedImageIds.join(',');
				}
					var imageItem = this.closest('.image-preview-item');
				if (imageItem) {
					imageItem.style.display = 'none';
				}
			}
		});
	});
	
		document.querySelectorAll('.existing-image').forEach(function (img) {
		img.draggable = true;
			img.addEventListener('dragstart', function (e) {
			this.style.opacity = '0.5';
			e.dataTransfer.effectAllowed = 'move';
		});
			img.addEventListener('dragend', function () {
			this.style.opacity = '1';
		});
	});
	}
	
	window.deleteImage = function (imageId) {
	if (!confirm('Are you sure you want to delete this image?')) {
		return;
	}
	fetch('<?php echo base_url('products/stationery/delete_image/'); ?>' + imageId, {
		method: 'POST',
			headers: { 'X-Requested-With': 'XMLHttpRequest' }
	})
			.then(function (r) { return r.json(); })
			.then(function (data) {
		if (data.status === 'success') {
			location.reload();
		} else {
			alert(data.message || 'Failed to delete image');
		}
	})
			.catch(function () { alert('An error occurred'); });
	};

	document.addEventListener('DOMContentLoaded', function () {
		wireAccordion('stnDescCard', 'stnDescCollapse');
		wireAccordion('stnPackCard', 'stnPackCollapse');
		wireAccordion('stnMetaCard', 'stnMetaCollapse');
		setTimeout(initEditFormHandlers, 200);

		var form = document.getElementById('stationery-form');
		if (form) {
			form.addEventListener('submit', function (e) {
				if (typeof CKEDITOR !== 'undefined') {
					for (var name in CKEDITOR.instances) {
						if (Object.prototype.hasOwnProperty.call(CKEDITOR.instances, name)) {
							CKEDITOR.instances[name].updateElement();
						}
					}
				}
				var desc = document.getElementById('product_description');
				var descVal = desc ? String(desc.value || '').replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim() : '';
				if (!descVal) {
					e.preventDefault();
					var panel = document.getElementById('stnDescCollapse');
					if (panel && !panel.classList.contains('show') && window.bootstrap) {
						bootstrap.Collapse.getOrCreateInstance(panel).show();
					}
					ensureCkEditors();
					alert('Please enter a product description.');
				}
			});
		}
	});

	window.addCategory = function () {
		var name = document.getElementById('category_name').value;
		var description = document.getElementById('category_description').value;
		if (!name) { alert('Please enter a name'); return; }
		var formData = new FormData();
		formData.append('name', name);
		formData.append('description', description);
		fetch('<?php echo base_url('products/stationery/add_category'); ?>', { method: 'POST', body: formData })
			.then(function (r) { return r.json(); })
			.then(function (data) {
				if (data.status === 'success') {
					reinitSelect($('#category_id'), data.id, data.name);
					document.getElementById('addCategoryForm').reset();
					var nameInput = document.getElementById('category_name');
					nameInput.placeholder = 'Added: ' + data.name + ' (add another or close)';
					setTimeout(function () { nameInput.placeholder = ''; }, 3000);
				} else {
					alert(data.message || 'Failed to add category');
				}
			})
			.catch(function () { alert('An error occurred'); });
	};

	window.addBrand = function () {
		var name = document.getElementById('brand_name').value;
		var description = document.getElementById('brand_description').value;
		if (!name) { alert('Please enter a name'); return; }
		var formData = new FormData();
		formData.append('name', name);
		formData.append('description', description);
		fetch('<?php echo base_url('products/stationery/add_brand'); ?>', { method: 'POST', body: formData })
			.then(function (r) { return r.json(); })
			.then(function (data) {
				if (data.status === 'success') {
					reinitSelect($('#brand_id'), data.id, data.name);
					document.getElementById('addBrandForm').reset();
					var nameInput = document.getElementById('brand_name');
					nameInput.placeholder = 'Added: ' + data.name + ' (add another or close)';
					setTimeout(function () { nameInput.placeholder = ''; }, 3000);
				} else {
					alert(data.message || 'Failed to add brand');
				}
			})
			.catch(function () { alert('An error occurred'); });
	};

	window.addColour = function () {
		var name = document.getElementById('colour_name').value;
		var description = document.getElementById('colour_description').value;
		if (!name) { alert('Please enter a name'); return; }
		var formData = new FormData();
		formData.append('name', name);
		formData.append('description', description);
		fetch('<?php echo base_url('products/stationery/add_colour'); ?>', { method: 'POST', body: formData })
			.then(function (r) { return r.json(); })
			.then(function (data) {
				if (data.status === 'success') {
					reinitSelect($('#colour_id'), data.id, data.name);
					document.getElementById('addColourForm').reset();
					var nameInput = document.getElementById('colour_name');
					nameInput.placeholder = 'Added: ' + data.name + ' (add another or close)';
					setTimeout(function () { nameInput.placeholder = ''; }, 3000);
				} else {
					alert(data.message || 'Failed to add colour');
				}
			})
			.catch(function () { alert('An error occurred'); });
	};

	$(function () {
		initStnSelect($('#category_id'), { placeholder: 'Select Category', allowClear: true });
		initStnSelect($('#brand_id'), { placeholder: 'Select Brand', allowClear: true });
		initStnSelect($('#purchase_vendor_id'), { placeholder: 'Select supplier', allowClear: true });
		initStnSelect($('#colour_id'), { placeholder: 'Select Colour', allowClear: true });
		initStnSelect($('#gst_percentage'), { placeholder: 'Select GST %', allowClear: true, minimumResultsForSearch: Infinity });

	var mrpField = document.getElementById('mrp');
	var sellingPriceField = document.getElementById('selling_price');
	var errorDiv = document.getElementById('selling_price_error');
		if (mrpField && sellingPriceField && errorDiv) {
	function validatePrices() {
		var mrp = parseFloat(mrpField.value) || 0;
		var sellingPrice = parseFloat(sellingPriceField.value) || 0;
		if (mrp > 0 && sellingPrice > 0 && sellingPrice > mrp) {
			errorDiv.style.display = 'block';
			sellingPriceField.setCustomValidity('Selling price must be less than or equal to MRP');
			sellingPriceField.classList.add('is-invalid');
		} else {
			errorDiv.style.display = 'none';
			sellingPriceField.setCustomValidity('');
			sellingPriceField.classList.remove('is-invalid');
		}
	}
	mrpField.addEventListener('input', validatePrices);
	mrpField.addEventListener('change', validatePrices);
	sellingPriceField.addEventListener('input', validatePrices);
	sellingPriceField.addEventListener('change', validatePrices);
	validatePrices();
		}
});
})(jQuery);
</script>