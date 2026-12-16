<style>
.nb-form .nb-section-title { color: var(--vendor-primary, #6f42c1); font-size: 0.88rem; font-weight: 650; margin: 0; }
.nb-form .form-label { font-size: 0.75rem; font-weight: 600; margin-bottom: 0.15rem; }
.nb-form .card { border: 1px solid #e6ebf2; border-radius: 10px; }
.nb-form .card-body { padding: 0.8rem 0.95rem !important; }
.nb-form textarea.form-control { min-height: 48px; }
.nb-form .select2-container { width: 100% !important; }
.nb-form .nb-head {
	display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
	margin-bottom: 0.55rem; padding-bottom: 0.45rem; border-bottom: 1px solid #eef2f7;
}
.nb-form .nb-field { margin-bottom: 0.5rem; }
.nb-form .nb-field:last-child { margin-bottom: 0; }
.nb-form .nb-page-head {
	display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;
	margin-bottom: 0.65rem; position: sticky; top: 56px; z-index: 40;
	background: var(--erp-surface, #F5F6F8); padding: 0.45rem 0; margin-top: -0.15rem;
	border-bottom: 1px solid #eef2f7; box-shadow: 0 6px 12px -8px rgba(15, 23, 42, 0.12);
}
.nb-form .nb-page-head-left { display: flex; align-items: center; gap: 0.5rem; min-width: 0; }
.nb-form .nb-page-actions { display: flex; align-items: center; gap: 0.5rem; }
.nb-form .nb-select-wrap { display: flex; gap: 0.35rem; align-items: stretch; }
.nb-form .nb-select-wrap .select2-container { flex: 1; min-width: 0; }
.nb-form .nb-add-btn {
	flex-shrink: 0; width: 34px; min-height: 31px; padding: 0;
	display: inline-flex; align-items: center; justify-content: center;
}
.nb-form .nb-image-box {
	display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;
	padding: 0.55rem 0.65rem; border: 1px dashed #d5dbe6; border-radius: 10px; background: #fafbfd;
}
.nb-form .nb-image-icon {
	width: 40px; height: 40px; border-radius: 8px; flex-shrink: 0;
	display: inline-flex; align-items: center; justify-content: center;
	background: #f3eefc; color: var(--vendor-primary, #6f42c1); font-size: 1rem;
}
.nb-form .nb-image-meta { flex: 1 1 140px; min-width: 0; }
.nb-form .nb-image-meta .nb-image-title { font-size: 0.78rem; font-weight: 650; color: #343a40; margin: 0; }
.nb-form .nb-image-meta .nb-image-hint { font-size: 0.68rem; color: #8a94a6; margin: 0.1rem 0 0; }
.nb-form .nb-image-file { flex: 1 1 160px; max-width: 100%; }
.nb-form .input-group { flex-wrap: nowrap !important; }
.nb-form .nb-price-prefix {
	font-size: 0.75rem; font-weight: 600; color: #6c757d; background: #f4f6f9; border-color: #dee2e6;
	min-width: 2rem; justify-content: center;
}
.nb-form .nb-price-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.55rem; }
.nb-form .nb-price-hint { font-size: 0.65rem; color: #8a94a6; margin-top: 0.15rem; line-height: 1.2; }
.nb-form .nb-type-row {
	display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; flex-wrap: wrap;
	margin-top: 0.65rem; padding-top: 0.55rem; border-top: 1px solid #eef2f7;
}
.nb-form .nb-type-label { font-size: 0.72rem; font-weight: 600; color: #6c757d; margin: 0; }
.nb-form .nb-type-pills { display: flex; gap: 0.4rem; flex-wrap: wrap; }
.nb-form .nb-type-pill { position: relative; margin: 0; cursor: pointer; user-select: none; }
.nb-form .nb-type-pill input { position: absolute; opacity: 0; pointer-events: none; }
.nb-form .nb-type-pill span {
	display: inline-flex; align-items: center; gap: 0.3rem;
	padding: 0.28rem 0.65rem; border-radius: 999px; font-size: 0.72rem; font-weight: 600;
	border: 1px solid #d8dee8; background: #fff; color: #495057; transition: all .15s ease;
}
.nb-form .nb-type-pill input:checked + span {
	border-color: var(--vendor-primary, #6f42c1); background: #f3eefc; color: var(--vendor-primary, #6f42c1);
}
.nb-form .nb-type-pill:hover span { border-color: #b9c2d0; }
.nb-form .nb-status-toggle {
	position: relative; display: inline-flex; align-items: center; gap: 0.45rem;
	margin: 0; cursor: pointer; user-select: none;
}
.nb-form .nb-status-toggle input {
	position: absolute; opacity: 0; width: 1px; height: 1px; pointer-events: none;
}
.nb-form .nb-status-track {
	position: relative; width: 2.55rem; height: 1.35rem; flex-shrink: 0;
	border-radius: 999px; background: #d8dee8; border: 1px solid #cfd6e1;
	transition: background .18s ease, border-color .18s ease;
}
.nb-form .nb-status-track::after {
	content: ""; position: absolute; top: 1px; left: 1px;
	width: 1.05rem; height: 1.05rem; border-radius: 50%;
	background: #fff; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.18);
	transition: transform .18s ease;
}
.nb-form .nb-status-toggle input:checked + .nb-status-track {
	background: var(--vendor-primary, #6f42c1); border-color: var(--vendor-primary, #6f42c1);
}
.nb-form .nb-status-toggle input:checked + .nb-status-track::after {
	transform: translateX(1.15rem);
}
.nb-form .nb-status-toggle input:focus-visible + .nb-status-track {
	outline: 2px solid rgba(111, 66, 193, 0.35); outline-offset: 2px;
}
.nb-form .nb-status-text {
	font-size: 0.72rem; font-weight: 650; color: #8a94a6; min-width: 3.2rem;
}
.nb-form .nb-status-toggle input:checked ~ .nb-status-text { color: var(--vendor-primary, #6f42c1); }
.nb-form .nb-status-text::before { content: "Inactive"; }
.nb-form .nb-status-toggle input:checked ~ .nb-status-text::before { content: "Active"; }
.nb-form .nb-subhead {
	display: flex; align-items: center; gap: 0.45rem;
	font-size: 0.68rem; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase;
	color: #8a94a6; margin: 0.65rem 0 0.4rem;
}
.nb-form .nb-subhead:first-of-type { margin-top: 0; }
.nb-form .nb-subhead::after { content: ""; flex: 1; height: 1px; background: #eef2f7; }
.nb-form .nb-codes-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.5rem; }
.nb-form .ckeditor { min-height: 100px; }
.nb-form .nb-cols { align-items: stretch; }
.nb-form .nb-cols > [class*="col-"] { display: flex; flex-direction: column; gap: 0.5rem; }
.nb-form .nb-cols .card { width: 100%; }
.nb-form .nb-accordion-btn {
	display: flex; align-items: center; justify-content: space-between; gap: 0.65rem; width: 100%;
	padding: 0.15rem 0.1rem; margin: 0; border: 0; background: transparent; text-align: left; cursor: pointer;
	border-radius: 8px; transition: background .15s ease;
}
.nb-form .nb-accordion-btn:hover { background: #f7f8fb; }
.nb-form .nb-accordion-btn:focus-visible { outline: 2px solid rgba(111, 66, 193, 0.3); outline-offset: 2px; }
.nb-form .nb-accordion-left {
	display: flex; align-items: center; gap: 0.55rem; min-width: 0; pointer-events: none;
}
.nb-form .nb-accordion-icon {
	width: 30px; height: 30px; border-radius: 8px; flex-shrink: 0;
	display: inline-flex; align-items: center; justify-content: center;
	background: #f3eefc; color: var(--vendor-primary, #6f42c1); font-size: 0.9rem;
}
.nb-form .nb-accordion-copy { min-width: 0; }
.nb-form .nb-accordion-copy .nb-section-title { display: block; line-height: 1.2; }
.nb-form .nb-accordion-hint {
	display: block; font-size: 0.66rem; color: #8a94a6; font-weight: 500; margin-top: 0.1rem;
}
.nb-form .nb-accordion-chevron {
	width: 1.35rem; height: 1.35rem; flex-shrink: 0; border-radius: 999px;
	background-color: #f1f3f7;
	background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%236c757d'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
	background-repeat: no-repeat; background-position: center; background-size: 0.75rem;
	transition: transform .2s ease, background-color .15s ease;
}
.nb-form .nb-accordion-btn:not(.collapsed) .nb-accordion-chevron {
	transform: rotate(180deg); background-color: #f3eefc;
}
.nb-form .nb-accordion-body { padding-top: 0.55rem; }
.nb-form .card.nb-accordion > .card-body { padding-top: 0.55rem !important; padding-bottom: 0.55rem !important; }
.nb-form .card.nb-accordion > .card-body > .nb-head { margin-bottom: 0; padding-bottom: 0; border-bottom: 0; }
.nb-form .card.nb-accordion.is-open > .card-body {
	padding-top: 0.7rem !important; padding-bottom: 0.8rem !important;
}
.nb-form .card.nb-accordion.is-open > .card-body > .nb-head {
	margin-bottom: 0.55rem; padding-bottom: 0.45rem; border-bottom: 1px solid #eef2f7;
}
.nb-form #image-preview { display: block; width: 100%; }
.nb-form #image-preview .image-preview-item { display: inline-block; vertical-align: top; }
.nb-form { padding-bottom: 0.25rem; }
@media (max-width: 575.98px) {
	.nb-form .nb-price-grid,
	.nb-form .nb-codes-grid { grid-template-columns: 1fr; }
}
</style>

<?php echo form_open_multipart(base_url('products/notebooks/edit/' . $notebook['id']), array('id' => 'notebook-form', 'class' => 'nb-form', 'autocomplete' => 'off')); ?>

<div class="nb-page-head">
	<div class="nb-page-head-left">
		<a href="<?php echo base_url('products/notebooks'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6 class="mb-0">Edit Notebook</h6>
			<small class="text-muted"><?php echo htmlspecialchars($notebook['product_name']); ?></small>
		</div>
	</div>
	<div class="nb-page-actions">
		<a href="<?php echo base_url('products/notebooks'); ?>" class="btn btn-outline-secondary btn-sm">
			<i class="isax isax-close-circle me-1"></i>Cancel
		</a>
		<button type="submit" class="btn btn-primary btn-sm">
			<i class="isax isax-tick-circle me-1"></i>Update Notebook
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

<div class="row g-2 nb-cols">
	<!-- LEFT -->
	<div class="col-lg-6">
		<div class="card">
			<div class="card-body">
				<div class="nb-head">
					<div class="nb-section-title"><i class="isax isax-note-1 me-1"></i>Details</div>
					<?php
					$is_active = !isset($notebook['status']) || $notebook['status'] === 'active';
					$is_active = set_value('status', $is_active ? 'active' : 'inactive') === 'active';
					?>
					<input type="hidden" name="status" value="inactive">
					<label class="nb-status-toggle" for="nb_status" title="Product status">
						<input type="checkbox" name="status" id="nb_status" value="active" <?php echo $is_active ? 'checked' : ''; ?>>
						<span class="nb-status-track" aria-hidden="true"></span>
						<span class="nb-status-text"></span>
					</label>
				</div>

				<div class="nb-subhead">Identity</div>
				<div class="row g-2">
					<div class="col-md-6">
						<div class="nb-field">
							<label class="form-label">Brand <span class="text-danger">*</span></label>
							<div class="nb-select-wrap">
								<select name="brand_id" id="brand_id" class="form-select form-select-sm no-select2" required data-placeholder="Select Brand">
									<option value=""></option>
									<?php if (!empty($brands)): ?>
										<?php foreach ($brands as $brand): ?>
											<option value="<?php echo $brand['id']; ?>" <?php echo (isset($notebook) && $notebook['brand_id'] == $brand['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($brand['name']); ?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
								<button type="button" class="btn btn-outline-primary btn-sm nb-add-btn" data-bs-toggle="modal" data-bs-target="#addBrandModal" title="Add Brand">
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
						'field_hint' => 'The wholesaler you buy this notebook from.',
						'field_selected' => (int) set_value('purchase_vendor_id', isset($purchase_vendor_id) ? $purchase_vendor_id : 0),
						'field_wrap' => 'nb-field',
						'purchase_vendors' => isset($purchase_vendors) ? $purchase_vendors : array(),
					)); ?>
					<div class="col-md-6">
						<div class="nb-field">
							<label class="form-label">Product Name <span class="text-danger">*</span></label>
							<input type="text" name="product_name" id="product_name" class="form-control form-control-sm" value="<?php echo set_value('product_name', isset($notebook) ? $notebook['product_name'] : ''); ?>" placeholder="Display name" required>
							<?php echo form_error('product_name', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
				</div>

				<div class="nb-subhead">Notebook specs</div>
				<div class="row g-2">
					<div class="col-md-4">
						<div class="nb-field">
							<label class="form-label">Size</label>
							<input type="text" name="size" id="size" class="form-control form-control-sm" value="<?php echo set_value('size', isset($notebook) ? $notebook['size'] : ''); ?>" placeholder="e.g. A4, A5">
						</div>
					</div>
					<div class="col-md-4">
						<div class="nb-field">
							<label class="form-label">Binding Type</label>
							<select name="binding_type" id="binding_type" class="form-select form-select-sm no-select2" data-placeholder="Select binding">
								<option value=""></option>
								<option value="center_binding" <?php echo (isset($notebook) && $notebook['binding_type'] == 'center_binding') ? 'selected' : set_select('binding_type', 'center_binding'); ?>>Center Binding</option>
								<option value="perfect_binding" <?php echo (isset($notebook) && $notebook['binding_type'] == 'perfect_binding') ? 'selected' : set_select('binding_type', 'perfect_binding'); ?>>Perfect Binding</option>
								<option value="spiral_binding" <?php echo (isset($notebook) && $notebook['binding_type'] == 'spiral_binding') ? 'selected' : set_select('binding_type', 'spiral_binding'); ?>>Spiral Binding</option>
							</select>
						</div>
					</div>
					<div class="col-md-4">
						<div class="nb-field mb-0">
							<label class="form-label">No. Of Pages</label>
							<input type="number" name="no_of_pages" id="no_of_pages" class="form-control form-control-sm" value="<?php echo set_value('no_of_pages', isset($notebook) ? $notebook['no_of_pages'] : ''); ?>" min="1" placeholder="—">
						</div>
					</div>
				</div>

				<div class="nb-subhead">Codes</div>
				<div class="nb-codes-grid">
					<div class="nb-field mb-0">
						<label class="form-label">ISBN / Bar Code / SKU</label>
						<input type="text" name="isbn" id="isbn" class="form-control form-control-sm" value="<?php echo set_value('isbn', isset($notebook) ? $notebook['isbn'] : ''); ?>" placeholder="Optional">
					</div>
					<div class="nb-field mb-0">
						<label class="form-label">School Set Code</label>
						<input type="text" name="product_code" id="product_code" class="form-control form-control-sm" value="<?php echo set_value('product_code', isset($notebook) ? $notebook['product_code'] : ''); ?>" placeholder="Optional">
					</div>
				</div>

				<div class="nb-subhead">Stock rules</div>
				<div class="row g-2">
					<div class="col-md-6">
						<div class="nb-field mb-0">
							<label class="form-label">Min Quantity <span class="text-danger">*</span></label>
							<input type="number" name="min_quantity" id="min_quantity" class="form-control form-control-sm" value="<?php echo set_value('min_quantity', isset($notebook) ? $notebook['min_quantity'] : 1); ?>" min="1" placeholder="1" required>
							<?php echo form_error('min_quantity', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
					<div class="col-md-6">
						<div class="nb-field mb-0">
							<label class="form-label">Days To Exchange</label>
							<input type="number" name="days_to_exchange" id="days_to_exchange" class="form-control form-control-sm" value="<?php echo set_value('days_to_exchange', isset($notebook) ? $notebook['days_to_exchange'] : ''); ?>" min="0" placeholder="0">
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card nb-accordion" id="nbDescCard">
			<div class="card-body">
				<div class="nb-head">
					<button type="button" class="nb-accordion-btn collapsed" data-bs-toggle="collapse" data-bs-target="#nbDescCollapse" aria-expanded="false" aria-controls="nbDescCollapse">
						<span class="nb-accordion-left">
							<span class="nb-accordion-icon"><i class="isax isax-document-text"></i></span>
							<span class="nb-accordion-copy">
								<span class="nb-section-title">Description</span>
								<span class="nb-accordion-hint">Pointers & product copy</span>
							</span>
						</span>
						<span class="nb-accordion-chevron" aria-hidden="true"></span>
					</button>
				</div>
				<div id="nbDescCollapse" class="collapse">
					<div class="nb-accordion-body">
						<div class="nb-field">
							<label class="form-label">Pointers / Highlights</label>
							<textarea name="pointers" id="pointers" class="form-control ckeditor" rows="3"><?php echo set_value('pointers', isset($notebook) ? $notebook['pointers'] : ''); ?></textarea>
						</div>
						<div class="nb-field mb-0">
							<label class="form-label">Product Description <span class="text-danger">*</span></label>
							<textarea name="product_description" id="product_description" class="form-control ckeditor" rows="3"><?php echo set_value('product_description', isset($notebook) ? $notebook['product_description'] : ''); ?></textarea>
							<?php echo form_error('product_description', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card nb-accordion" id="nbPackCard">
			<div class="card-body">
				<div class="nb-head">
					<button type="button" class="nb-accordion-btn collapsed" data-bs-toggle="collapse" data-bs-target="#nbPackCollapse" aria-expanded="false" aria-controls="nbPackCollapse">
						<span class="nb-accordion-left">
							<span class="nb-accordion-icon"><i class="isax isax-box-1"></i></span>
							<span class="nb-accordion-copy">
								<span class="nb-section-title">Packaging Size</span>
								<span class="nb-accordion-hint">Length, width, height & weight</span>
							</span>
						</span>
						<span class="nb-accordion-chevron" aria-hidden="true"></span>
					</button>
				</div>
				<div id="nbPackCollapse" class="collapse">
					<div class="nb-accordion-body">
						<div class="row g-2">
							<div class="col-6">
								<div class="nb-field">
									<label class="form-label">Length (cm)</label>
									<input type="number" name="packaging_length" id="packaging_length" class="form-control form-control-sm" value="<?php echo set_value('packaging_length', isset($notebook) ? $notebook['packaging_length'] : ''); ?>" step="0.01" min="0">
								</div>
							</div>
							<div class="col-6">
								<div class="nb-field">
									<label class="form-label">Width (cm)</label>
									<input type="number" name="packaging_width" id="packaging_width" class="form-control form-control-sm" value="<?php echo set_value('packaging_width', isset($notebook) ? $notebook['packaging_width'] : ''); ?>" step="0.01" min="0">
								</div>
							</div>
							<div class="col-6">
								<div class="nb-field mb-0">
									<label class="form-label">Height (cm)</label>
									<input type="number" name="packaging_height" id="packaging_height" class="form-control form-control-sm" value="<?php echo set_value('packaging_height', isset($notebook) ? $notebook['packaging_height'] : ''); ?>" step="0.01" min="0">
								</div>
							</div>
							<div class="col-6">
								<div class="nb-field mb-0">
									<label class="form-label">Weight (gm)</label>
									<input type="number" name="packaging_weight" id="packaging_weight" class="form-control form-control-sm" value="<?php echo set_value('packaging_weight', isset($notebook) ? $notebook['packaging_weight'] : ''); ?>" step="0.01" min="0">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card nb-accordion" id="nbMetaCard">
			<div class="card-body">
				<div class="nb-head">
					<button type="button" class="nb-accordion-btn collapsed" data-bs-toggle="collapse" data-bs-target="#nbMetaCollapse" aria-expanded="false" aria-controls="nbMetaCollapse">
						<span class="nb-accordion-left">
							<span class="nb-accordion-icon"><i class="isax isax-global"></i></span>
							<span class="nb-accordion-copy">
								<span class="nb-section-title">Meta Details</span>
								<span class="nb-accordion-hint">SEO title, keywords & description</span>
							</span>
						</span>
						<span class="nb-accordion-chevron" aria-hidden="true"></span>
					</button>
				</div>
				<div id="nbMetaCollapse" class="collapse">
					<div class="nb-accordion-body">
						<div class="nb-field">
							<label class="form-label">Meta Title</label>
							<input type="text" name="meta_title" id="meta_title" class="form-control form-control-sm" value="<?php echo set_value('meta_title', isset($notebook) ? $notebook['meta_title'] : ''); ?>">
						</div>
						<div class="nb-field">
							<label class="form-label">Meta Keywords</label>
							<textarea name="meta_keywords" id="meta_keywords" class="form-control form-control-sm" rows="2"><?php echo set_value('meta_keywords', isset($notebook) ? $notebook['meta_keywords'] : ''); ?></textarea>
						</div>
						<div class="nb-field mb-0">
							<label class="form-label">Meta Description</label>
							<textarea name="meta_description" id="meta_description" class="form-control form-control-sm" rows="2"><?php echo set_value('meta_description', isset($notebook) ? $notebook['meta_description'] : ''); ?></textarea>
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
				<div class="nb-head">
					<div class="nb-section-title"><i class="isax isax-money-4 me-1"></i>Price</div>
				</div>
				<div class="nb-price-grid">
					<div class="nb-field mb-0">
						<label class="form-label">Cost Price</label>
						<div class="input-group input-group-sm">
							<span class="input-group-text nb-price-prefix">₹</span>
							<input type="number" name="cost_price" id="cost_price" class="form-control form-control-sm" value="<?php echo set_value('cost_price', isset($notebook['cost_price']) ? $notebook['cost_price'] : ''); ?>" step="0.01" min="0" placeholder="0.00">
						</div>
						<div class="nb-price-hint">Auto from PO if blank</div>
						<?php echo form_error('cost_price', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
					</div>
					<div class="nb-field mb-0">
						<label class="form-label">MRP <span class="text-danger">*</span></label>
						<div class="input-group input-group-sm">
							<span class="input-group-text nb-price-prefix">₹</span>
							<input type="number" name="mrp" id="mrp" class="form-control form-control-sm" value="<?php echo set_value('mrp', isset($notebook) ? $notebook['mrp'] : ''); ?>" step="0.01" min="0" placeholder="0.00" required>
						</div>
						<small class="text-danger fs-12" id="mrp_error" style="display:none;">MRP cannot be less than Selling Price</small>
						<?php echo form_error('mrp', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
					</div>
					<div class="nb-field mb-0">
						<label class="form-label">Selling (Incl. GST) <span class="text-danger">*</span></label>
						<div class="input-group input-group-sm">
							<span class="input-group-text nb-price-prefix">₹</span>
							<input type="number" name="selling_price" id="selling_price" class="form-control form-control-sm" value="<?php echo set_value('selling_price', isset($notebook) ? $notebook['selling_price'] : ''); ?>" step="0.01" min="0" placeholder="0.00" required>
						</div>
						<div class="nb-price-hint">Must be ≤ MRP</div>
						<small class="text-danger fs-12" id="selling_price_error" style="display:none;">Selling Price cannot be greater than MRP</small>
						<?php echo form_error('selling_price', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
					</div>
				</div>
				<div class="nb-type-row">
					<p class="nb-type-label">Product Type</p>
					<div class="nb-type-pills">
						<label class="nb-type-pill">
							<input type="checkbox" name="is_individual" id="is_individual" value="1" <?php echo set_checkbox('is_individual', '1', isset($notebook['is_individual']) && $notebook['is_individual'] == 1); ?>>
							<span><i class="isax isax-box"></i> Individual</span>
						</label>
						<label class="nb-type-pill">
							<input type="checkbox" name="is_set" id="is_set" value="1" <?php echo set_checkbox('is_set', '1', isset($notebook['is_set']) && $notebook['is_set'] == 1); ?>>
							<span><i class="isax isax-element-3"></i> Set</span>
						</label>
						<?php $show_web_nb = !isset($notebook['show_on_website']) || (int) $notebook['show_on_website'] === 1; ?>
						<input type="hidden" name="show_on_website" value="0">
						<label class="nb-type-pill" title="Check to show this product on the website; uncheck for System / POS only">
							<input type="checkbox" name="show_on_website" id="show_on_website" value="1" <?php echo set_checkbox('show_on_website', '1', $show_web_nb); ?>>
							<span><i class="isax isax-global"></i> Show on Website</span>
						</label>
					</div>
				</div>
			</div>
		</div>

		<div class="card">
			<div class="card-body">
				<div class="nb-head">
					<div class="nb-section-title"><i class="isax isax-receipt-2 me-1"></i>Tax</div>
				</div>
				<div class="row g-2">
					<div class="col-md-6">
						<div class="nb-field mb-0">
							<label class="form-label">GST (%) <span class="text-danger">*</span></label>
							<input type="number" name="gst_percentage" id="gst_percentage" class="form-control form-control-sm" value="<?php echo set_value('gst_percentage', isset($notebook) ? $notebook['gst_percentage'] : 0); ?>" step="0.01" min="0" max="100" required>
							<?php echo form_error('gst_percentage', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
					<div class="col-md-6">
						<div class="nb-field mb-0">
							<label class="form-label">HSN</label>
							<input type="text" name="hsn" id="hsn" class="form-control form-control-sm" value="<?php echo set_value('hsn', isset($notebook) ? $notebook['hsn'] : ''); ?>" placeholder="Optional">
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card">
			<div class="card-body">
				<div class="nb-head">
					<div class="nb-section-title"><i class="isax isax-gallery me-1"></i>Images</div>
				</div>
				<div class="nb-image-box">
					<div class="nb-image-icon"><i class="isax isax-document-upload"></i></div>
					<div class="nb-image-meta">
						<p class="nb-image-title">Product images</p>
						<p class="nb-image-hint">440×530 · Leave empty to keep existing · Drag to reorder</p>
					</div>
					<div class="nb-image-file">
						<input type="file" name="images[]" id="images" class="form-control form-control-sm" accept="image/*" multiple>
					</div>
				</div>
				<div id="image-preview" class="mt-2 image-sortable-container" style="min-height: 50px;">
					<?php if (isset($notebook_images) && !empty($notebook_images)): ?>
						<?php
						$main_image_id = null;
						foreach ($notebook_images as $img):
							if (isset($img['is_main']) && $img['is_main'] == 1) {
								$main_image_id = $img['id'];
							}
						endforeach;
						?>
						<?php foreach ($notebook_images as $img):
							$stored_path = trim($img['image_path']);
							if (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0) {
								$image_url = $stored_path;
							} else {
								$image_url = get_vendor_domain_url() . '/' . $stored_path;
							}
						?>
							<div class="image-preview-item existing-image" data-image-id="<?php echo $img['id']; ?>" style="position: relative; display: inline-block; margin: 3px; cursor: move; vertical-align: top; width: 120px;">
								<img src="<?php echo $image_url; ?>" alt="Notebook Image" style="width: 120px; height: 120px; object-fit: cover; border: 2px solid #ddd; border-radius: 4px 4px 0 0; display: block;" onerror="<?php echo vendor_product_img_fallback_onerror(); ?>">
								<div class="image-buttons" style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.75); display: flex; gap: 2px; padding: 3px; border-radius: 0 0 4px 4px; z-index: 10;">
									<button type="button" class="btn btn-sm set-main-existing-btn" data-image-id="<?php echo $img['id']; ?>" style="font-size: 10px; padding: 3px 6px; flex: 1; line-height: 1.2; border: none; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; <?php echo ($img['id'] == $main_image_id) ? 'background: #28a745; color: #fff;' : 'background: #007bff; color: #fff;'; ?>">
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

<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/image-sortable.js'); ?>"></script>
<script>
(function ($) {
	function initNbSelect($el, opts) {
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
		initNbSelect($select, {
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
			if (collapseId === 'nbDescCollapse') ensureCkEditors();
		});
		panel.addEventListener('hidden.bs.collapse', function () {
			card.classList.remove('is-open');
		});
	}

	window.validatePrice = function () {
		var mrp = parseFloat(document.getElementById('mrp').value) || 0;
		var sellingPrice = parseFloat(document.getElementById('selling_price').value) || 0;
		var mrpError = document.getElementById('mrp_error');
		var sellingPriceError = document.getElementById('selling_price_error');
		var mrpInput = document.getElementById('mrp');
		var sellingPriceInput = document.getElementById('selling_price');

		if (mrpError) mrpError.style.display = 'none';
		if (sellingPriceError) sellingPriceError.style.display = 'none';
		if (mrpInput) mrpInput.classList.remove('is-invalid');
		if (sellingPriceInput) sellingPriceInput.classList.remove('is-invalid');

		if (mrp > 0 && sellingPrice > 0 && sellingPrice > mrp) {
			if (mrpError) mrpError.style.display = 'block';
			if (sellingPriceError) sellingPriceError.style.display = 'block';
			if (mrpInput) mrpInput.classList.add('is-invalid');
			if (sellingPriceInput) sellingPriceInput.classList.add('is-invalid');
			if (typeof toastr !== 'undefined') {
				toastr.error('Selling Price cannot be greater than MRP.', 'Price Validation');
			} else {
				alert('Selling Price cannot be greater than MRP.');
			}
			return false;
		}
		return true;
	};

	window.addBrand = function () {
		var name = document.getElementById('brand_name').value;
		var description = document.getElementById('brand_description').value;
		if (!name) { alert('Please enter a name'); return; }
		var formData = new FormData();
		formData.append('name', name);
		formData.append('description', description);
		fetch('<?php echo base_url('products/notebooks/add_brand'); ?>', { method: 'POST', body: formData })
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

	(function initEditFormHandlers() {
		function runHandlers() {
			var deletedImageIds = [];
			var deletedInput = document.getElementById('deleted_image_ids');
			var mainImageInput = document.getElementById('main_image_id');
			var orderInput = document.getElementById('image_order');
			var container = document.getElementById('image-preview');

			if (!container) return;

			var draggedElement = null;
			var isProcessingDrop = false;

			container.querySelectorAll('.set-main-existing-btn').forEach(function (btn) {
				var newBtn = btn.cloneNode(true);
				btn.parentNode.replaceChild(newBtn, btn);
				newBtn.addEventListener('click', function (e) {
					e.preventDefault();
					e.stopPropagation();
					var imageId = this.getAttribute('data-image-id');
					if (mainImageInput) mainImageInput.value = imageId;
					document.querySelectorAll('.set-main-existing-btn').forEach(function (b) {
						var btnImageId = b.getAttribute('data-image-id');
						if (btnImageId == imageId) {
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
				var newBtn = btn.cloneNode(true);
				btn.parentNode.replaceChild(newBtn, btn);
				newBtn.addEventListener('click', function (e) {
					e.preventDefault();
					e.stopPropagation();
					var imageId = this.getAttribute('data-image-id');
					if (confirm('Are you sure you want to remove this image?')) {
						if (deletedImageIds.indexOf(imageId) === -1) {
							deletedImageIds.push(imageId);
						}
						if (deletedInput) deletedInput.value = deletedImageIds.join(',');
						var imageItem = this.closest('.image-preview-item');
						if (imageItem) imageItem.style.display = 'none';
						updateImageOrder();
					}
				});
			});

			function updateImageOrder() {
				if (orderInput && container) {
					var allItems = Array.from(container.querySelectorAll('.existing-image'));
					var visible = allItems.filter(function (item) { return item.style.display !== 'none'; });
					orderInput.value = visible.map(function (item) {
						return item.getAttribute('data-image-id');
					}).join(',');
				}
			}

			container.querySelectorAll('.existing-image').forEach(function (img) {
				img.draggable = true;
				img.addEventListener('dragstart', function (e) {
					draggedElement = this;
					this.style.opacity = '0.5';
					e.dataTransfer.effectAllowed = 'move';
				});
				img.addEventListener('dragover', function (e) {
					if (e.preventDefault) e.preventDefault();
					e.dataTransfer.dropEffect = 'move';
					if (this !== draggedElement && this.classList.contains('existing-image')) {
						this.style.border = '2px dashed #007bff';
					}
					return false;
				});
				img.addEventListener('dragleave', function () {
					this.style.border = '';
				});
				img.addEventListener('drop', function (e) {
					if (e.preventDefault) e.preventDefault();
					if (e.stopPropagation) e.stopPropagation();
					if (isProcessingDrop) return false;
					if (draggedElement !== this && this.classList.contains('existing-image')) {
						isProcessingDrop = true;
						var targetParent = this.parentNode;
						var allItemsBefore = Array.from(container.querySelectorAll('.existing-image'));
						var draggedIndex = allItemsBefore.indexOf(draggedElement);
						var targetIndex = allItemsBefore.indexOf(this);
						if (draggedIndex !== -1 && targetIndex !== -1 && draggedIndex !== targetIndex) {
							if (draggedIndex < targetIndex) {
								var targetNext = this.nextSibling;
								if (targetNext) targetParent.insertBefore(draggedElement, targetNext);
								else targetParent.appendChild(draggedElement);
							} else {
								targetParent.insertBefore(draggedElement, this);
							}
							void container.offsetHeight;
							updateImageOrder();
						}
						isProcessingDrop = false;
					}
					this.style.border = '';
					return false;
				});
				img.addEventListener('dragend', function () {
					this.style.opacity = '1';
					container.querySelectorAll('.existing-image').forEach(function (item) {
						item.style.border = '';
					});
					draggedElement = null;
				});
			});

			updateImageOrder();
		}

		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', function () {
				setTimeout(runHandlers, 300);
			});
		} else {
			setTimeout(runHandlers, 300);
		}
		setTimeout(runHandlers, 1000);
	})();

	window.deleteImage = function (imageId) {
		if (!confirm('Are you sure you want to delete this image?')) return;
		fetch('<?php echo base_url('products/notebooks/delete_image/'); ?>' + imageId, {
			method: 'POST',
			headers: { 'X-Requested-With': 'XMLHttpRequest' }
		})
			.then(function (r) { return r.json(); })
			.then(function (data) {
				if (data.status === 'success') {
					var imageElement = document.querySelector('[data-image-id="' + imageId + '"]');
					if (imageElement) imageElement.remove();
					var preview = document.getElementById('image-preview');
					if (preview && preview.children.length === 0) {
						preview.innerHTML = '<p class="text-muted fs-12">No images</p>';
					}
				} else if (typeof toastr !== 'undefined') {
					toastr.error(data.message || 'Failed to delete image', 'Error');
				} else {
					alert(data.message || 'Failed to delete image');
				}
			})
			.catch(function () {
				if (typeof toastr !== 'undefined') {
					toastr.error('An error occurred while deleting the image.', 'Error');
				} else {
					alert('An error occurred while deleting the image.');
				}
			});
	};

	document.addEventListener('DOMContentLoaded', function () {
		wireAccordion('nbDescCard', 'nbDescCollapse');
		wireAccordion('nbPackCard', 'nbPackCollapse');
		wireAccordion('nbMetaCard', 'nbMetaCollapse');

		var form = document.getElementById('notebook-form');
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
					var panel = document.getElementById('nbDescCollapse');
					if (panel && !panel.classList.contains('show') && window.bootstrap) {
						bootstrap.Collapse.getOrCreateInstance(panel).show();
					}
					ensureCkEditors();
					alert('Please enter a product description.');
					return;
				}
				if (!validatePrice()) {
					e.preventDefault();
				}
			});
		}
	});

	$(function () {
		initNbSelect($('#brand_id'), { placeholder: 'Select Brand', allowClear: true });
		initNbSelect($('#purchase_vendor_id'), { placeholder: 'Select supplier', allowClear: true });
		initNbSelect($('#binding_type'), { placeholder: 'Select binding', allowClear: true, minimumResultsForSearch: Infinity });

		var mrpInput = document.getElementById('mrp');
		var sellingPriceInput = document.getElementById('selling_price');
		if (mrpInput && sellingPriceInput) {
			mrpInput.addEventListener('input', validatePrice);
			mrpInput.addEventListener('blur', validatePrice);
			sellingPriceInput.addEventListener('input', validatePrice);
			sellingPriceInput.addEventListener('blur', validatePrice);
		}
	});
})(jQuery);
</script>