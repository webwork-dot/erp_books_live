<?php $kind_q = !empty($kind_query) ? $kind_query : 'kind=uniform'; ?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
	<div>
		<h6 class="mb-0 fs-14"><a href="<?php echo base_url('size-charts?' . $kind_q); ?>"><i class="isax isax-arrow-left me-1"></i><?php echo htmlspecialchars(!empty($page_title) ? $page_title : 'Add Size Chart'); ?></a></h6>
	</div>
</div>

<div class="card">
	<div class="card-body">
		<form method="post" action="<?php echo base_url('size-charts/add?' . $kind_q); ?>">
			<input type="hidden"
				name="<?php echo $this->security->get_csrf_token_name(); ?>"
				value="<?php echo $this->security->get_csrf_hash(); ?>">
			<input type="hidden" name="kind" value="<?php echo htmlspecialchars(!empty($product_kind) ? $product_kind : 'uniform'); ?>">
			<div class="mb-3">
				<label class="form-label">Chart Name <span class="text-danger">*</span></label>
				<input type="text" name="chart_name" class="form-control" required value="<?php echo set_value('chart_name'); ?>">
				<?php echo form_error('chart_name', '<small class="text-danger">', '</small>'); ?>
			</div>
			<div class="mb-3">
				<label class="form-label">Description</label>
				<textarea name="description" class="form-control" rows="3"><?php echo set_value('description'); ?></textarea>
			</div>
			<div class="mb-3">
				<label class="form-label">Status</label>
				<select name="status" class="form-select">
					<option value="active" <?php echo set_select('status', 'active', TRUE); ?>>Active</option>
					<option value="inactive" <?php echo set_select('status', 'inactive'); ?>>Inactive</option>
				</select>
			</div>

			<div class="mb-2">
				<label class="form-label">Sizes <span class="text-danger">*</span></label>
				<small class="text-muted d-block mb-2">Enter sizes separated by commas (e.g., S, M, L, XL) or one per line</small>
				<textarea name="sizes" class="form-control" rows="5" required placeholder="S, M, L, XL"><?php echo set_value('sizes'); ?></textarea>
				<?php echo form_error('sizes', '<small class="text-danger">', '</small>'); ?>
			</div>

			<div class="mt-3 d-flex gap-2 justify-content-end">
				<a href="<?php echo base_url('size-charts?' . $kind_q); ?>" class="btn btn-outline-secondary">Cancel</a>
				<button type="submit" class="btn btn-primary">Save</button>
			</div>
		</form>
	</div>
</div>
