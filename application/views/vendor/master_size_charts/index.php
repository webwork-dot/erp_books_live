<?php
$kind_q = !empty($kind_query) ? $kind_query : 'kind=uniform';
$kind_label = (!empty($product_kind) && $product_kind === 'shoe') ? 'Shoe Size Guides' : 'Uniform Size Guides';
$kind_hint = (!empty($product_kind) && $product_kind === 'shoe')
	? 'Image galleries for shoe product pages'
	: 'Image galleries for uniform product pages';
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
	<div>
		<h6 class="mb-0 fs-14"><?php echo htmlspecialchars($kind_label); ?></h6>
		<small class="text-muted"><?php echo htmlspecialchars($kind_hint); ?></small>
	</div>
	<div>
		<a href="<?php echo base_url('master-size-charts/add?' . $kind_q); ?>" class="btn btn-primary btn-sm">
			<i class="isax isax-add"></i> Add Size Guide
		</a>
	</div>
</div>

<div class="card mb-3">
	<div class="card-body">
		<form method="get" action="<?php echo base_url('master-size-charts'); ?>">
			<input type="hidden" name="kind" value="<?php echo htmlspecialchars(!empty($product_kind) ? $product_kind : 'uniform'); ?>">
			<div class="row g-2">
				<div class="col-md-6">
					<input type="text" name="search" class="form-control form-control-sm" placeholder="Search name"
						value="<?php echo htmlspecialchars($this->input->get('search') ?? ''); ?>">
				</div>
				<div class="col-md-3">
					<select name="status" class="form-select form-select-sm">
						<option value="">All Status</option>
						<option value="active" <?php echo (($this->input->get('status') === 'active') ? 'selected' : ''); ?>>Active</option>
						<option value="inactive" <?php echo (($this->input->get('status') === 'inactive') ? 'selected' : ''); ?>>Inactive</option>
					</select>
				</div>
				<div class="col-md-3 d-flex gap-2">
					<button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
					<a href="<?php echo base_url('master-size-charts?' . $kind_q); ?>" class="btn btn-outline-secondary btn-sm w-100">Clear</a>
				</div>
			</div>
		</form>
	</div>
</div>

<div class="card">
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-sm align-middle">
				<thead>
					<tr>
						<th>Name</th>
						<th>Images</th>
						<th>Status</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($charts)): ?>
						<?php foreach ($charts as $chart): ?>
							<tr>
								<td><?php echo htmlspecialchars($chart['name'] ?? ''); ?></td>
								<td><?php echo (int) ($chart['image_count'] ?? 0); ?></td>
								<td><?php echo htmlspecialchars(ucfirst($chart['status'] ?? '')); ?></td>
								<td class="text-end">
									<a href="<?php echo base_url('master-size-charts/edit/' . $chart['id'] . '?' . $kind_q); ?>" class="btn btn-outline-primary btn-sm">Edit</a>
									<a href="<?php echo base_url('master-size-charts/delete/' . $chart['id'] . '?' . $kind_q); ?>" class="btn btn-outline-danger btn-sm"
										onclick="return confirm('Mark this size guide as inactive?');">Delete</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr>
							<td colspan="4" class="text-center text-muted">No size guides found.</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php if (!empty($pagination)): ?>
			<div class="mt-2"><?php echo $pagination; ?></div>
		<?php endif; ?>
	</div>
</div>
