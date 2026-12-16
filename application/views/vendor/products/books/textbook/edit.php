<?php
$textbook_grades = isset($textbook_grades) ? $textbook_grades : array();
$selected_grade_ids = array();
foreach ($textbook_grades as $textbook_grade) {
	$selected_grade_ids[] = $textbook_grade['grade_id'];
}
$textbook_ages = isset($textbook_ages) ? $textbook_ages : array();
$selected_age_ids = array();
foreach ($textbook_ages as $textbook_age) {
	$selected_age_ids[] = $textbook_age['age_id'];
}
$textbook_subjects = isset($textbook_subjects) ? $textbook_subjects : array();
$selected_subject_ids = array();
foreach ($textbook_subjects as $textbook_subject) {
	$selected_subject_ids[] = $textbook_subject['subject_id'];
}
$grade_age_type = isset($textbook['grade_age_type']) ? $textbook['grade_age_type'] : '';
?>
<style>
.tbx-form .tbx-section-title { color: var(--vendor-primary, #6f42c1); font-size: 0.88rem; font-weight: 650; margin: 0; }
.tbx-form .form-label { font-size: 0.75rem; font-weight: 600; margin-bottom: 0.15rem; }
.tbx-form .card { border: 1px solid #e6ebf2; border-radius: 10px; }
.tbx-form .card-body { padding: 0.8rem 0.95rem !important; }
.tbx-form textarea.form-control { min-height: 48px; }
.tbx-form .select2-container { width: 100% !important; }
.tbx-form .tbx-head {
	display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
	margin-bottom: 0.55rem; padding-bottom: 0.45rem; border-bottom: 1px solid #eef2f7;
}
.tbx-form .tbx-field { margin-bottom: 0.5rem; }
.tbx-form .tbx-field:last-child { margin-bottom: 0; }
.tbx-form .tbx-page-head {
	display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;
	margin-bottom: 0.65rem; position: sticky; top: 56px; z-index: 40;
	background: var(--erp-surface, #F5F6F8); padding: 0.45rem 0; margin-top: -0.15rem;
	border-bottom: 1px solid #eef2f7; box-shadow: 0 6px 12px -8px rgba(15, 23, 42, 0.12);
}
.tbx-form .tbx-page-head-left { display: flex; align-items: center; gap: 0.5rem; min-width: 0; }
.tbx-form .tbx-page-actions { display: flex; align-items: center; gap: 0.5rem; }
.tbx-form .tbx-select-wrap { display: flex; gap: 0.35rem; align-items: stretch; }
.tbx-form .tbx-select-wrap .select2-container { flex: 1; min-width: 0; }
.tbx-form .tbx-add-btn {
	flex-shrink: 0; width: 34px; min-height: 31px; padding: 0;
	display: inline-flex; align-items: center; justify-content: center;
}
.tbx-form .tbx-image-box {
	display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;
	padding: 0.55rem 0.65rem; border: 1px dashed #d5dbe6; border-radius: 10px; background: #fafbfd;
}
.tbx-form .tbx-image-icon {
	width: 40px; height: 40px; border-radius: 8px; flex-shrink: 0;
	display: inline-flex; align-items: center; justify-content: center;
	background: #f3eefc; color: var(--vendor-primary, #6f42c1); font-size: 1rem;
}
.tbx-form .tbx-image-meta { flex: 1 1 140px; min-width: 0; }
.tbx-form .tbx-image-meta .tbx-image-title { font-size: 0.78rem; font-weight: 650; color: #343a40; margin: 0; }
.tbx-form .tbx-image-meta .tbx-image-hint { font-size: 0.68rem; color: #8a94a6; margin: 0.1rem 0 0; }
.tbx-form .tbx-image-file { flex: 1 1 160px; max-width: 100%; }
.tbx-form .input-group { flex-wrap: nowrap !important; }
.tbx-form .tbx-price-prefix {
	font-size: 0.75rem; font-weight: 600; color: #6c757d; background: #f4f6f9; border-color: #dee2e6;
	min-width: 2rem; justify-content: center;
}
.tbx-form .tbx-price-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.55rem; }
.tbx-form .tbx-price-hint { font-size: 0.65rem; color: #8a94a6; margin-top: 0.15rem; line-height: 1.2; }
.tbx-form .tbx-type-row {
	display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; flex-wrap: wrap;
	margin-top: 0.65rem; padding-top: 0.55rem; border-top: 1px solid #eef2f7;
}
.tbx-form .tbx-type-label { font-size: 0.72rem; font-weight: 600; color: #6c757d; margin: 0; }
.tbx-form .tbx-type-pills { display: flex; gap: 0.4rem; flex-wrap: wrap; }
.tbx-form .tbx-type-pill { position: relative; margin: 0; cursor: pointer; user-select: none; }
.tbx-form .tbx-type-pill input { position: absolute; opacity: 0; pointer-events: none; }
.tbx-form .tbx-type-pill span {
	display: inline-flex; align-items: center; gap: 0.3rem;
	padding: 0.28rem 0.65rem; border-radius: 999px; font-size: 0.72rem; font-weight: 600;
	border: 1px solid #d8dee8; background: #fff; color: #495057; transition: all .15s ease;
}
.tbx-form .tbx-type-pill input:checked + span {
	border-color: var(--vendor-primary, #6f42c1); background: #f3eefc; color: var(--vendor-primary, #6f42c1);
}
.tbx-form .tbx-type-pill:hover span { border-color: #b9c2d0; }
.tbx-form .tbx-subhead {
	display: flex; align-items: center; gap: 0.45rem;
	font-size: 0.68rem; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase;
	color: #8a94a6; margin: 0.65rem 0 0.4rem;
}
.tbx-form .tbx-subhead:first-of-type { margin-top: 0; }
.tbx-form .tbx-subhead::after { content: ""; flex: 1; height: 1px; background: #eef2f7; }
.tbx-form .tbx-codes-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.5rem; }
.tbx-form .ckeditor { min-height: 100px; }
.tbx-form .tbx-cols { align-items: stretch; }
.tbx-form .tbx-cols > [class*="col-"] { display: flex; flex-direction: column; gap: 0.5rem; }
.tbx-form .tbx-cols .card { width: 100%; }
.tbx-form .tbx-accordion-btn {
	display: flex; align-items: center; justify-content: space-between; gap: 0.65rem; width: 100%;
	padding: 0.15rem 0.1rem; margin: 0; border: 0; background: transparent; text-align: left; cursor: pointer;
	border-radius: 8px; transition: background .15s ease;
}
.tbx-form .tbx-accordion-btn:hover { background: #f7f8fb; }
.tbx-form .tbx-accordion-btn:focus-visible { outline: 2px solid rgba(111, 66, 193, 0.3); outline-offset: 2px; }
.tbx-form .tbx-accordion-left {
	display: flex; align-items: center; gap: 0.55rem; min-width: 0; pointer-events: none;
}
.tbx-form .tbx-accordion-icon {
	width: 30px; height: 30px; border-radius: 8px; flex-shrink: 0;
	display: inline-flex; align-items: center; justify-content: center;
	background: #f3eefc; color: var(--vendor-primary, #6f42c1); font-size: 0.9rem;
}
.tbx-form .tbx-accordion-copy { min-width: 0; }
.tbx-form .tbx-accordion-copy .tbx-section-title { display: block; line-height: 1.2; }
.tbx-form .tbx-accordion-hint {
	display: block; font-size: 0.66rem; color: #8a94a6; font-weight: 500; margin-top: 0.1rem;
}
.tbx-form .tbx-accordion-chevron {
	width: 1.35rem; height: 1.35rem; flex-shrink: 0; border-radius: 999px;
	background-color: #f1f3f7;
	background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%236c757d'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
	background-repeat: no-repeat; background-position: center; background-size: 0.75rem;
	transition: transform .2s ease, background-color .15s ease;
}
.tbx-form .tbx-accordion-btn:not(.collapsed) .tbx-accordion-chevron {
	transform: rotate(180deg); background-color: #f3eefc;
}
.tbx-form .tbx-accordion-body { padding-top: 0.55rem; }
.tbx-form .card.tbx-accordion > .card-body { padding-top: 0.55rem !important; padding-bottom: 0.55rem !important; }
.tbx-form .card.tbx-accordion > .card-body > .tbx-head { margin-bottom: 0; padding-bottom: 0; border-bottom: 0; }
.tbx-form .card.tbx-accordion.is-open > .card-body {
	padding-top: 0.7rem !important; padding-bottom: 0.8rem !important;
}
.tbx-form .card.tbx-accordion.is-open > .card-body > .tbx-head {
	margin-bottom: 0.55rem; padding-bottom: 0.45rem; border-bottom: 1px solid #eef2f7;
}
.tbx-form { padding-bottom: 0.25rem; }
@media (max-width: 575.98px) {
	.tbx-form .tbx-price-grid,
	.tbx-form .tbx-codes-grid { grid-template-columns: 1fr; }
}
</style>

<?php echo form_open_multipart(base_url('products/textbook/edit/' . $textbook['id']), array('id' => 'textbook-form', 'class' => 'tbx-form', 'autocomplete' => 'off')); ?>

<div class="tbx-page-head">
	<div class="tbx-page-head-left">
		<a href="<?php echo base_url('products/textbook'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6 class="mb-0">Edit Textbook</h6>
			<small class="text-muted">Update textbook product</small>
		</div>
	</div>
	<div class="tbx-page-actions">
		<a href="<?php echo base_url('products/textbook'); ?>" class="btn btn-outline-secondary btn-sm">
			<i class="isax isax-close-circle me-1"></i>Cancel
		</a>
		<button type="submit" class="btn btn-primary btn-sm">
			<i class="isax isax-tick-circle me-1"></i>Update Textbook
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

<div class="row g-2 tbx-cols">
	<!-- LEFT -->
	<div class="col-lg-6">
		<div class="card">
			<div class="card-body">
				<div class="tbx-head">
					<div class="tbx-section-title"><i class="isax isax-note-1 me-1"></i>Details</div>
				</div>

				<div class="tbx-subhead">Identity</div>
				<div class="row g-2">
					<div class="col-md-6">
						<div class="tbx-field">
							<label class="form-label">Publisher <span class="text-danger">*</span></label>
							<div class="tbx-select-wrap">
								<select name="publisher_id" id="publisher_id" class="form-select form-select-sm no-select2" required data-placeholder="Select Publisher">
									<option value=""></option>
									<?php if (!empty($publishers)): ?>
										<?php foreach ($publishers as $publisher): ?>
											<option value="<?php echo $publisher['id']; ?>" data-purchase-vendor="<?php echo isset($publisher['purchase_vendor_id']) ? (int) $publisher['purchase_vendor_id'] : 0; ?>" <?php echo ($textbook['publisher_id'] == $publisher['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($publisher['name']); ?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
								<button type="button" class="btn btn-outline-primary btn-sm tbx-add-btn" data-bs-toggle="modal" data-bs-target="#addPublisherModal" title="Add Publisher">
									<i class="isax isax-add"></i>
								</button>
							</div>
							<?php echo form_error('publisher_id', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
					<?php
					$pub_vendor_selected = (int) set_value('publisher_purchase_vendor_id');
					if ($pub_vendor_selected <= 0 && !empty($publishers) && !empty($textbook['publisher_id'])) {
						foreach ($publishers as $publisher_row) {
							if ((int) $publisher_row['id'] === (int) $textbook['publisher_id']) {
								$pub_vendor_selected = isset($publisher_row['purchase_vendor_id']) ? (int) $publisher_row['purchase_vendor_id'] : 0;
								break;
							}
						}
					}
					$this->load->view('vendor/products/_purchase_vendor_field', array(
						'field_name' => 'publisher_purchase_vendor_id',
						'field_id' => 'publisher_purchase_vendor_id',
						'field_label' => 'Publisher purchase vendor',
						'field_hint' => 'Who you buy this publisher’s books from. Used when the book has no supplier of its own.',
						'field_selected' => $pub_vendor_selected,
						'field_wrap' => 'tbx-field',
						'purchase_vendors' => isset($purchase_vendors) ? $purchase_vendors : array(),
					));
					$this->load->view('vendor/products/_purchase_vendor_field', array(
						'field_name' => 'purchase_vendor_id',
						'field_id' => 'purchase_vendor_id',
						'field_label' => 'Preferred supplier',
						'field_hint' => 'Optional. Overrides the publisher purchase vendor for this book only.',
						'field_selected' => (int) set_value('purchase_vendor_id', isset($purchase_vendor_id) ? $purchase_vendor_id : 0),
						'field_wrap' => 'tbx-field',
						'purchase_vendors' => isset($purchase_vendors) ? $purchase_vendors : array(),
					));
					?>
					<div class="col-md-6">
						<div class="tbx-field">
							<label class="form-label">Board <span class="text-danger">*</span></label>
							<select name="board_id" id="board_id" class="form-select form-select-sm no-select2" required data-placeholder="Select Board">
								<option value=""></option>
								<?php if (!empty($boards)): ?>
									<?php foreach ($boards as $board): ?>
										<option value="<?php echo $board['id']; ?>" <?php echo ($textbook['board_id'] == $board['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($board['board_name']); ?></option>
									<?php endforeach; ?>
								<?php endif; ?>
							</select>
							<?php echo form_error('board_id', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
					<div class="col-md-6">
						<div class="tbx-field">
							<label class="form-label">Grade / Age <span class="text-danger">*</span></label>
							<select name="grade_age_type" id="grade_age_type" class="form-select form-select-sm no-select2" required data-placeholder="Select Option">
								<option value=""></option>
								<option value="grade" <?php echo ($grade_age_type == 'grade') ? 'selected' : ''; ?>>Grade</option>
								<option value="age" <?php echo ($grade_age_type == 'age') ? 'selected' : ''; ?>>Age</option>
							</select>
							<?php echo form_error('grade_age_type', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
					<div class="col-md-6" id="gradeFieldsContainer" style="display: <?php echo ($grade_age_type == 'grade') ? 'block' : 'none'; ?>;">
						<div class="tbx-field">
							<label class="form-label">Grade <span class="text-danger">*</span></label>
							<div class="tbx-select-wrap">
								<select name="grades[]" id="grades" class="form-select form-select-sm no-select2" multiple data-placeholder="Select grades">
									<?php if (!empty($grades)): ?>
										<?php foreach ($grades as $grade): ?>
											<option value="<?php echo $grade['id']; ?>" <?php echo (in_array($grade['id'], $selected_grade_ids)) ? 'selected' : ''; ?>><?php echo htmlspecialchars($grade['name']); ?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
								<button type="button" class="btn btn-outline-primary btn-sm tbx-add-btn" data-bs-toggle="modal" data-bs-target="#addGradeModal" title="Add Grade">
									<i class="isax isax-add"></i>
								</button>
							</div>
							<?php echo form_error('grades', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
					<div class="col-md-6" id="ageFieldsContainer" style="display: <?php echo ($grade_age_type == 'age') ? 'block' : 'none'; ?>;">
						<div class="tbx-field">
							<label class="form-label">Age <span class="text-danger">*</span></label>
							<div class="tbx-select-wrap">
								<select name="ages[]" id="ages" class="form-select form-select-sm no-select2" multiple data-placeholder="Select ages">
									<?php if (!empty($ages)): ?>
										<?php foreach ($ages as $age): ?>
											<option value="<?php echo $age['id']; ?>" <?php echo (in_array($age['id'], $selected_age_ids)) ? 'selected' : ''; ?>><?php echo htmlspecialchars($age['name']); ?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
								<button type="button" class="btn btn-outline-primary btn-sm tbx-add-btn" data-bs-toggle="modal" data-bs-target="#addAgeModal" title="Add Age">
									<i class="isax isax-add"></i>
								</button>
							</div>
							<?php echo form_error('ages', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
					<div class="col-md-6">
						<div class="tbx-field">
							<label class="form-label">Subject <span class="text-danger">*</span></label>
							<div class="tbx-select-wrap">
								<select name="subjects[]" id="subjects" class="form-select form-select-sm no-select2" required data-placeholder="Select Subject">
									<option value=""></option>
									<?php if (!empty($subjects)): ?>
										<?php foreach ($subjects as $subject): ?>
											<option value="<?php echo $subject['id']; ?>" <?php echo (in_array($subject['id'], $selected_subject_ids)) ? 'selected' : ''; ?>><?php echo htmlspecialchars($subject['name']); ?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
								<button type="button" class="btn btn-outline-primary btn-sm tbx-add-btn" data-bs-toggle="modal" data-bs-target="#addSubjectModal" title="Add Subject">
									<i class="isax isax-add"></i>
								</button>
							</div>
							<?php echo form_error('subjects', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
					<div class="col-12">
						<div class="tbx-field mb-0">
							<label class="form-label">Product Name <span class="text-danger">*</span></label>
							<input type="text" name="product_name" id="product_name" class="form-control form-control-sm" value="<?php echo set_value('product_name', $textbook['product_name']); ?>" placeholder="Display name" required>
							<?php echo form_error('product_name', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
				</div>

				<div class="tbx-subhead">Codes</div>
				<div class="tbx-codes-grid">
					<div class="tbx-field mb-0">
						<label class="form-label">ISBN / Barcode <span class="text-danger">*</span></label>
						<input type="text" name="isbn" id="isbn" class="form-control form-control-sm" value="<?php echo set_value('isbn', $textbook['isbn']); ?>" placeholder="Required" required>
						<?php echo form_error('isbn', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
					</div>
					<div class="tbx-field mb-0">
						<label class="form-label">School Set Code</label>
						<input type="text" name="product_code" id="product_code" class="form-control form-control-sm" value="<?php echo set_value('product_code', $textbook['product_code']); ?>" placeholder="Optional">
					</div>
				</div>

				<div class="tbx-subhead">Stock rules</div>
				<div class="row g-2">
					<div class="col-md-6">
						<div class="tbx-field mb-0">
							<label class="form-label">Min Quantity <span class="text-danger">*</span></label>
							<input type="number" name="min_quantity" id="min_quantity" class="form-control form-control-sm" value="<?php echo set_value('min_quantity', $textbook['min_quantity']); ?>" min="1" placeholder="1" required>
							<?php echo form_error('min_quantity', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
					<div class="col-md-6">
						<div class="tbx-field mb-0">
							<label class="form-label">Days To Exchange</label>
							<input type="number" name="days_to_exchange" id="days_to_exchange" class="form-control form-control-sm" value="<?php echo set_value('days_to_exchange', $textbook['days_to_exchange']); ?>" min="0" placeholder="0">
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card tbx-accordion" id="tbxDescCard">
			<div class="card-body">
				<div class="tbx-head">
					<button type="button" class="tbx-accordion-btn collapsed" data-bs-toggle="collapse" data-bs-target="#tbxDescCollapse" aria-expanded="false" aria-controls="tbxDescCollapse">
						<span class="tbx-accordion-left">
							<span class="tbx-accordion-icon"><i class="isax isax-document-text"></i></span>
							<span class="tbx-accordion-copy">
								<span class="tbx-section-title">Description</span>
								<span class="tbx-accordion-hint">Pointers & product copy</span>
							</span>
						</span>
						<span class="tbx-accordion-chevron" aria-hidden="true"></span>
					</button>
				</div>
				<div id="tbxDescCollapse" class="collapse">
					<div class="tbx-accordion-body">
						<div class="tbx-field">
							<label class="form-label">Pointers / Highlights</label>
							<textarea name="pointers" id="pointers" class="form-control ckeditor" rows="3"><?php echo set_value('pointers', $textbook['pointers']); ?></textarea>
						</div>
						<div class="tbx-field mb-0">
							<label class="form-label">Product Description <span class="text-danger">*</span></label>
							<textarea name="product_description" id="product_description" class="form-control ckeditor" rows="3"><?php echo set_value('product_description', $textbook['product_description']); ?></textarea>
							<?php echo form_error('product_description', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card tbx-accordion" id="tbxPackCard">
			<div class="card-body">
				<div class="tbx-head">
					<button type="button" class="tbx-accordion-btn collapsed" data-bs-toggle="collapse" data-bs-target="#tbxPackCollapse" aria-expanded="false" aria-controls="tbxPackCollapse">
						<span class="tbx-accordion-left">
							<span class="tbx-accordion-icon"><i class="isax isax-box-1"></i></span>
							<span class="tbx-accordion-copy">
								<span class="tbx-section-title">Packaging Size</span>
								<span class="tbx-accordion-hint">Length, width, height & weight</span>
							</span>
						</span>
						<span class="tbx-accordion-chevron" aria-hidden="true"></span>
					</button>
				</div>
				<div id="tbxPackCollapse" class="collapse">
					<div class="tbx-accordion-body">
						<div class="row g-2">
							<div class="col-6">
								<div class="tbx-field">
									<label class="form-label">Length (cm)</label>
									<input type="number" name="packaging_length" id="packaging_length" class="form-control form-control-sm" value="<?php echo set_value('packaging_length', $textbook['packaging_length']); ?>" step="0.01" min="0">
								</div>
							</div>
							<div class="col-6">
								<div class="tbx-field">
									<label class="form-label">Width (cm)</label>
									<input type="number" name="packaging_width" id="packaging_width" class="form-control form-control-sm" value="<?php echo set_value('packaging_width', $textbook['packaging_width']); ?>" step="0.01" min="0">
								</div>
							</div>
							<div class="col-6">
								<div class="tbx-field mb-0">
									<label class="form-label">Height (cm)</label>
									<input type="number" name="packaging_height" id="packaging_height" class="form-control form-control-sm" value="<?php echo set_value('packaging_height', $textbook['packaging_height']); ?>" step="0.01" min="0">
								</div>
							</div>
							<div class="col-6">
								<div class="tbx-field mb-0">
									<label class="form-label">Weight (gm)</label>
									<input type="number" name="packaging_weight" id="packaging_weight" class="form-control form-control-sm" value="<?php echo set_value('packaging_weight', $textbook['packaging_weight']); ?>" step="0.01" min="0">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card tbx-accordion" id="tbxMetaCard">
			<div class="card-body">
				<div class="tbx-head">
					<button type="button" class="tbx-accordion-btn collapsed" data-bs-toggle="collapse" data-bs-target="#tbxMetaCollapse" aria-expanded="false" aria-controls="tbxMetaCollapse">
						<span class="tbx-accordion-left">
							<span class="tbx-accordion-icon"><i class="isax isax-global"></i></span>
							<span class="tbx-accordion-copy">
								<span class="tbx-section-title">Meta Details</span>
								<span class="tbx-accordion-hint">SEO title, keywords & description</span>
							</span>
						</span>
						<span class="tbx-accordion-chevron" aria-hidden="true"></span>
					</button>
				</div>
				<div id="tbxMetaCollapse" class="collapse">
					<div class="tbx-accordion-body">
						<div class="tbx-field">
							<label class="form-label">Meta Title</label>
							<input type="text" name="meta_title" id="meta_title" class="form-control form-control-sm" value="<?php echo set_value('meta_title', $textbook['meta_title']); ?>">
						</div>
						<div class="tbx-field">
							<label class="form-label">Meta Keywords</label>
							<textarea name="meta_keywords" id="meta_keywords" class="form-control form-control-sm" rows="2"><?php echo set_value('meta_keywords', $textbook['meta_keywords']); ?></textarea>
						</div>
						<div class="tbx-field mb-0">
							<label class="form-label">Meta Description</label>
							<textarea name="meta_description" id="meta_description" class="form-control form-control-sm" rows="2"><?php echo set_value('meta_description', $textbook['meta_description']); ?></textarea>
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
				<div class="tbx-head">
					<div class="tbx-section-title"><i class="isax isax-money-4 me-1"></i>Price</div>
				</div>
				<div class="tbx-price-grid">
					<div class="tbx-field mb-0">
						<label class="form-label">Cost Price</label>
						<div class="input-group input-group-sm">
							<span class="input-group-text tbx-price-prefix">₹</span>
							<input type="number" name="cost_price" id="cost_price" class="form-control form-control-sm" value="<?php echo set_value('cost_price', isset($textbook['cost_price']) ? $textbook['cost_price'] : ''); ?>" step="0.01" min="0" placeholder="0.00">
						</div>
						<div class="tbx-price-hint">Auto from PO if blank</div>
						<?php echo form_error('cost_price', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
					</div>
					<div class="tbx-field mb-0">
						<label class="form-label">MRP <span class="text-danger">*</span></label>
						<div class="input-group input-group-sm">
							<span class="input-group-text tbx-price-prefix">₹</span>
							<input type="number" name="mrp" id="mrp" class="form-control form-control-sm" value="<?php echo set_value('mrp', $textbook['mrp']); ?>" step="0.01" min="0" placeholder="0.00" required>
						</div>
						<small class="text-danger fs-12" id="mrp_error" style="display:none;">MRP must be higher than Selling Price</small>
						<?php echo form_error('mrp', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
					</div>
					<div class="tbx-field mb-0">
						<label class="form-label">Selling (Incl. GST) <span class="text-danger">*</span></label>
						<div class="input-group input-group-sm">
							<span class="input-group-text tbx-price-prefix">₹</span>
							<input type="number" name="selling_price" id="selling_price" class="form-control form-control-sm" value="<?php echo set_value('selling_price', $textbook['selling_price']); ?>" step="0.01" min="0" placeholder="0.00" required>
						</div>
						<div class="tbx-price-hint">Must be ≤ MRP</div>
						<small class="text-danger fs-12" id="selling_price_error" style="display:none;">Selling Price must be lower than MRP</small>
						<?php echo form_error('selling_price', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
					</div>
				</div>
				<div class="tbx-type-row">
					<p class="tbx-type-label">Product Type</p>
					<div class="tbx-type-pills">
						<label class="tbx-type-pill">
							<input type="checkbox" name="is_individual" id="is_individual" value="1" <?php echo set_checkbox('is_individual', '1', isset($textbook['is_individual']) && $textbook['is_individual'] == 1); ?>>
							<span><i class="isax isax-box"></i> Individual</span>
						</label>
						<label class="tbx-type-pill">
							<input type="checkbox" name="is_set" id="is_set" value="1" <?php echo set_checkbox('is_set', '1', isset($textbook['is_set']) && $textbook['is_set'] == 1); ?>>
							<span><i class="isax isax-element-3"></i> Set</span>
						</label>
						<?php $show_web_tb = !isset($textbook['show_on_website']) || (int) $textbook['show_on_website'] === 1; ?>
						<input type="hidden" name="show_on_website" value="0">
						<label class="tbx-type-pill" title="Check to show this product on the website; uncheck for System / POS only">
							<input type="checkbox" name="show_on_website" id="show_on_website" value="1" <?php echo set_checkbox('show_on_website', '1', $show_web_tb); ?>>
							<span><i class="isax isax-global"></i> Show on Website</span>
						</label>
					</div>
				</div>
			</div>
		</div>

		<div class="card">
			<div class="card-body">
				<div class="tbx-head">
					<div class="tbx-section-title"><i class="isax isax-receipt-2 me-1"></i>Tax</div>
				</div>
				<div class="row g-2">
					<div class="col-md-6">
						<div class="tbx-field mb-0">
							<label class="form-label">GST (%) <span class="text-danger">*</span></label>
							<input type="number" name="gst_percentage" id="gst_percentage" class="form-control form-control-sm" value="<?php echo set_value('gst_percentage', $textbook['gst_percentage']); ?>" step="0.01" min="0" max="100" required>
							<?php echo form_error('gst_percentage', '<div class="text-danger fs-12 mt-1">', '</div>'); ?>
						</div>
					</div>
					<div class="col-md-6">
						<div class="tbx-field mb-0">
							<label class="form-label">HSN</label>
							<input type="text" name="hsn" id="hsn" class="form-control form-control-sm" value="<?php echo set_value('hsn', $textbook['hsn']); ?>" placeholder="Optional">
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card">
			<div class="card-body">
				<div class="tbx-head">
					<div class="tbx-section-title"><i class="isax isax-gallery me-1"></i>Images</div>
				</div>
				<div class="tbx-image-box">
					<div class="tbx-image-icon"><i class="isax isax-document-upload"></i></div>
					<div class="tbx-image-meta">
						<p class="tbx-image-title">Product images</p>
						<p class="tbx-image-hint">440×530 · Multiple · Drag to reorder · Leave empty to keep existing</p>
					</div>
					<div class="tbx-image-file">
						<input type="file" name="images[]" id="images" class="form-control form-control-sm" accept="image/*" multiple>
					</div>
				</div>
				<div id="image-preview" class="mt-2 image-sortable-container">
					<?php if (isset($textbook_images) && !empty($textbook_images)): ?>
						<?php
						$main_image_id = null;
						foreach ($textbook_images as $img):
							if (isset($img['is_main']) && $img['is_main'] == 1) {
								$main_image_id = $img['id'];
							}
						endforeach;
						?>
						<?php foreach ($textbook_images as $img):
							$stored_path = trim($img['image_path']);
							if (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0) {
								$image_url = $stored_path;
							} else {
								$image_url = get_vendor_domain_url() . '/' . ltrim($stored_path, '/');
							}
						?>
							<div class="image-preview-item existing-image" data-image-id="<?php echo $img['id']; ?>" style="position: relative; display: inline-block; margin: 3px; cursor: move; vertical-align: top;">
								<img src="<?php echo $image_url; ?>" alt="Textbook Image" style="width: 120px; height: 120px; object-fit: cover; border: 2px solid #ddd; border-radius: 4px 4px 0 0; display: block;" onerror="<?php echo vendor_product_img_fallback_onerror(); ?>">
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

<!-- Add Publisher Modal -->
<div class="modal fade" id="addPublisherModal" tabindex="-1" aria-labelledby="addPublisherModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="addPublisherModalLabel">Add Publisher</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="addPublisherForm">
					<div class="mb-2">
						<label class="form-label">Name <span class="text-danger">*</span></label>
						<input type="text" name="name" id="publisher_name" class="form-control form-control-sm" required>
					</div>
					<div class="mb-2">
						<label class="form-label">Description</label>
						<textarea name="description" id="publisher_description" class="form-control form-control-sm" rows="2"></textarea>
					</div>
					<div class="mb-0">
						<label class="form-label">Purchase vendor</label>
						<select id="new_publisher_purchase_vendor_id" class="form-select form-select-sm">
							<option value="">Select purchase vendor</option>
							<?php if (!empty($purchase_vendors)): foreach ($purchase_vendors as $pv): ?>
								<option value="<?php echo (int) $pv['id']; ?>"><?php echo htmlspecialchars($pv['vendor_name']); ?></option>
							<?php endforeach; endif; ?>
						</select>
					</div>
				</form>
			</div>
			<div class="modal-footer py-2">
				<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary btn-sm" onclick="addPublisher()">Add Publisher</button>
			</div>
		</div>
	</div>
</div>

<!-- Add Grade Modal -->
<div class="modal fade" id="addGradeModal" tabindex="-1" aria-labelledby="addGradeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="addGradeModalLabel">Add Grade</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="addGradeForm">
					<div class="mb-2">
						<label class="form-label">Name <span class="text-danger">*</span></label>
						<input type="text" name="name" id="grade_name" class="form-control form-control-sm" required>
					</div>
					<div class="mb-0">
						<label class="form-label">Description</label>
						<textarea name="description" id="grade_description" class="form-control form-control-sm" rows="2"></textarea>
					</div>
				</form>
			</div>
			<div class="modal-footer py-2">
				<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary btn-sm" onclick="addGrade()">Add Grade</button>
			</div>
		</div>
	</div>
</div>

<!-- Add Age Modal -->
<div class="modal fade" id="addAgeModal" tabindex="-1" aria-labelledby="addAgeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="addAgeModalLabel">Add Age</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="addAgeForm">
					<div class="mb-2">
						<label class="form-label">Name <span class="text-danger">*</span></label>
						<input type="text" name="name" id="age_name" class="form-control form-control-sm" required>
					</div>
					<div class="mb-0">
						<label class="form-label">Description</label>
						<textarea name="description" id="age_description" class="form-control form-control-sm" rows="2"></textarea>
					</div>
				</form>
			</div>
			<div class="modal-footer py-2">
				<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary btn-sm" onclick="addAge()">Add Age</button>
			</div>
		</div>
	</div>
</div>

<!-- Add Subject Modal -->
<div class="modal fade" id="addSubjectModal" tabindex="-1" aria-labelledby="addSubjectModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="addSubjectModalLabel">Add Subject</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="addSubjectForm">
					<div class="mb-2">
						<label class="form-label">Name <span class="text-danger">*</span></label>
						<input type="text" name="name" id="subject_name" class="form-control form-control-sm" required>
					</div>
					<div class="mb-0">
						<label class="form-label">Description</label>
						<textarea name="description" id="subject_description" class="form-control form-control-sm" rows="2"></textarea>
					</div>
				</form>
			</div>
			<div class="modal-footer py-2">
				<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary btn-sm" onclick="addSubject()">Add Subject</button>
			</div>
		</div>
	</div>
</div>

<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/image-sortable.js'); ?>"></script>
<script>
(function ($) {
	function initTbxSelect($el, opts) {
		if (!$.fn.select2 || !$el.length) return;
		if ($el.data('select2')) {
			$el.select2('destroy');
		}
		$el.select2($.extend({
			theme: 'bootstrap-5',
			width: '100%',
			placeholder: $el.data('placeholder') || 'Select',
			allowClear: !!$el.find('option[value=""]').length || !!$el.prop('multiple'),
			minimumResultsForSearch: 8
		}, opts || {}));
	}

	function reinitSelect($select, selectedId, selectedName, multi) {
		if ($select.hasClass('select2-hidden-accessible')) {
			$select.select2('destroy');
		}
		var option = new Option(selectedName, selectedId, true, true);
		$select.append(option);
		initTbxSelect($select, {
			placeholder: $select.data('placeholder') || 'Select',
			allowClear: true,
			multiple: !!multi,
			minimumResultsForSearch: multi ? 0 : 8
		});
		$select.trigger('change');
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
			if (collapseId === 'tbxDescCollapse') ensureCkEditors();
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

	window.toggleGradeAgeFields = function () {
		var gradeAgeType = document.getElementById('grade_age_type').value;
		var gradeContainer = document.getElementById('gradeFieldsContainer');
		var ageContainer = document.getElementById('ageFieldsContainer');
		var grades = document.getElementById('grades');
		var ages = document.getElementById('ages');

		if (gradeAgeType === 'grade') {
			gradeContainer.style.display = 'block';
			ageContainer.style.display = 'none';
			grades.required = true;
			ages.required = false;
			setTimeout(function () {
				initTbxSelect($('#grades'), {
					placeholder: 'Select grades',
					allowClear: true,
					multiple: true,
					minimumResultsForSearch: 0
				});
			}, 50);
		} else if (gradeAgeType === 'age') {
			gradeContainer.style.display = 'none';
			ageContainer.style.display = 'block';
			ages.required = true;
			grades.required = false;
			setTimeout(function () {
				initTbxSelect($('#ages'), {
					placeholder: 'Select ages',
					allowClear: true,
					multiple: true,
					minimumResultsForSearch: 0
				});
			}, 50);
		} else {
			gradeContainer.style.display = 'none';
			ageContainer.style.display = 'none';
			grades.required = false;
			ages.required = false;
		}
	};

	window.deleteImage = function (imageId) {
		if (!confirm('Are you sure you want to delete this image?')) {
			return;
		}
		fetch('<?php echo base_url('products/textbook/delete_image/'); ?>' + imageId, {
			method: 'POST',
			headers: { 'X-Requested-With': 'XMLHttpRequest' }
		})
			.then(function (r) { return r.json(); })
			.then(function (data) {
				if (data.status === 'success') {
					var imageElement = document.querySelector('[data-image-id="' + imageId + '"]');
					if (imageElement) {
						imageElement.remove();
					}
					var preview = document.getElementById('image-preview');
					if (preview && preview.children.length === 0) {
						preview.innerHTML = '<p class="text-muted">No images</p>';
					}
				} else {
					alert(data.message || 'Failed to delete image');
				}
			})
			.catch(function () { alert('An error occurred'); });
	};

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

	window.addPublisher = function () {
		var name = document.getElementById('publisher_name').value;
		var description = document.getElementById('publisher_description').value;
		var purchaseVendor = document.getElementById('new_publisher_purchase_vendor_id');
		if (!name) { alert('Please enter a name'); return; }
		var formData = new FormData();
		formData.append('name', name);
		formData.append('description', description);
		formData.append('purchase_vendor_id', purchaseVendor ? purchaseVendor.value : '');
		fetch('<?php echo base_url('products/textbook/add_publisher'); ?>', { method: 'POST', body: formData })
			.then(function (r) { return r.json(); })
			.then(function (data) {
				if (data.status === 'success') {
					reinitSelect($('#publisher_id'), data.id, data.name, false);
					var added = document.querySelector('#publisher_id option[value="' + data.id + '"]');
					if (added) added.setAttribute('data-purchase-vendor', data.purchase_vendor_id || '');
					var linked = document.getElementById('publisher_purchase_vendor_id');
					if (linked) {
						linked.value = data.purchase_vendor_id || '';
						if (window.jQuery) jQuery(linked).trigger('change');
					}
					document.getElementById('addPublisherForm').reset();
					var nameInput = document.getElementById('publisher_name');
					nameInput.placeholder = 'Added: ' + data.name + ' (add another or close)';
					setTimeout(function () { nameInput.placeholder = ''; }, 3000);
				} else {
					alert(data.message || 'Failed to add publisher');
				}
			})
			.catch(function () { alert('An error occurred'); });
	};

	window.addGrade = function () {
		var name = document.getElementById('grade_name').value;
		var description = document.getElementById('grade_description').value;
		if (!name) { alert('Please enter a name'); return; }
		var formData = new FormData();
		formData.append('name', name);
		formData.append('description', description);
		fetch('<?php echo base_url('products/textbook/add_grade'); ?>', { method: 'POST', body: formData })
			.then(function (r) { return r.json(); })
			.then(function (data) {
				if (data.status === 'success') {
					reinitSelect($('#grades'), data.id, data.name, true);
					document.getElementById('addGradeForm').reset();
					var nameInput = document.getElementById('grade_name');
					nameInput.placeholder = 'Added: ' + data.name + ' (add another or close)';
					setTimeout(function () { nameInput.placeholder = ''; }, 3000);
				} else {
					alert(data.message || 'Failed to add grade');
				}
			})
			.catch(function () { alert('An error occurred'); });
	};

	window.addAge = function () {
		var name = document.getElementById('age_name').value;
		var description = document.getElementById('age_description').value;
		if (!name) { alert('Please enter a name'); return; }
		var formData = new FormData();
		formData.append('name', name);
		formData.append('description', description);
		fetch('<?php echo base_url('products/textbook/add_age'); ?>', { method: 'POST', body: formData })
			.then(function (r) { return r.json(); })
			.then(function (data) {
				if (data.status === 'success') {
					reinitSelect($('#ages'), data.id, data.name, true);
					document.getElementById('addAgeForm').reset();
					var nameInput = document.getElementById('age_name');
					nameInput.placeholder = 'Added: ' + data.name + ' (add another or close)';
					setTimeout(function () { nameInput.placeholder = ''; }, 3000);
				} else {
					alert(data.message || 'Failed to add age');
				}
			})
			.catch(function () { alert('An error occurred'); });
	};

	window.addSubject = function () {
		var name = document.getElementById('subject_name').value;
		var description = document.getElementById('subject_description').value;
		if (!name) { alert('Please enter a name'); return; }
		var formData = new FormData();
		formData.append('name', name);
		formData.append('description', description);
		fetch('<?php echo base_url('products/textbook/add_subject'); ?>', { method: 'POST', body: formData })
			.then(function (r) { return r.json(); })
			.then(function (data) {
				if (data.status === 'success') {
					reinitSelect($('#subjects'), data.id, data.name, false);
					document.getElementById('addSubjectForm').reset();
					var nameInput = document.getElementById('subject_name');
					nameInput.placeholder = 'Added: ' + data.name + ' (add another or close)';
					setTimeout(function () { nameInput.placeholder = ''; }, 3000);
				} else {
					alert(data.message || 'Failed to add subject');
				}
			})
			.catch(function () { alert('An error occurred'); });
	};

	$(function () {
		initTbxSelect($('#publisher_id'), { placeholder: 'Select Publisher', allowClear: true });
		initTbxSelect($('#publisher_purchase_vendor_id'), { placeholder: 'Select purchase vendor', allowClear: true });
		initTbxSelect($('#purchase_vendor_id'), { placeholder: 'Select supplier', allowClear: true });
		initTbxSelect($('#board_id'), { placeholder: 'Select Board', allowClear: true });
		$('#publisher_id').on('change', function () {
			var opt = this.options[this.selectedIndex];
			var vendorId = opt ? (opt.getAttribute('data-purchase-vendor') || '') : '';
			var linked = document.getElementById('publisher_purchase_vendor_id');
			if (linked) {
				linked.value = vendorId;
				$(linked).trigger('change');
			}
		});
		initTbxSelect($('#grade_age_type'), { placeholder: 'Select Option', allowClear: true, minimumResultsForSearch: Infinity });
		initTbxSelect($('#subjects'), { placeholder: 'Select Subject', allowClear: true });
		$('#grade_age_type').on('change', toggleGradeAgeFields);
		toggleGradeAgeFields();

		wireAccordion('tbxDescCard', 'tbxDescCollapse');
		wireAccordion('tbxPackCard', 'tbxPackCollapse');
		wireAccordion('tbxMetaCard', 'tbxMetaCollapse');
		setTimeout(initEditFormHandlers, 200);

		var form = document.getElementById('textbook-form');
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
					var panel = document.getElementById('tbxDescCollapse');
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