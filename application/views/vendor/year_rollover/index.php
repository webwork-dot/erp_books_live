<div class="content">
	<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
		<div>
			<h4 class="mb-1">Carry Forward Catalog to <?php echo htmlspecialchars($target_period['label']); ?></h4>
			<p class="text-muted mb-0" style="font-size: 0.88rem;">
				Select which <strong>Booksets</strong>, <strong>Uniforms</strong>, and <strong>Shoes</strong> from
				<strong><?php echo htmlspecialchars($source_period['label']); ?></strong> you want to carry forward.
				Product stock remains continuous across years.
			</p>
		</div>
		<form method="post" action="<?php echo base_url('year-rollover/skip'); ?>" class="m-0">
			<button type="submit" class="btn btn-outline-secondary btn-sm">Skip for now / Start Fresh</button>
		</form>
	</div>

	<form method="post" action="<?php echo base_url('year-rollover/execute'); ?>" id="rolloverWizardForm">
		<!-- Step Pills -->
		<ul class="nav nav-pills mb-3 gap-2" id="rolloverStepTabs" role="tablist">
			<li class="nav-item" role="presentation">
				<button class="nav-link active" data-step="1" type="button">
					1. Booksets <span class="badge bg-light text-dark ms-1" id="cntBooksets"><?php echo count($booksets); ?></span>
				</button>
			</li>
			<li class="nav-item" role="presentation">
				<button class="nav-link" data-step="2" type="button">
					2. Uniforms <span class="badge bg-light text-dark ms-1" id="cntUniforms"><?php echo count($uniforms); ?></span>
				</button>
			</li>
			<li class="nav-item" role="presentation">
				<button class="nav-link" data-step="3" type="button">
					3. Shoes <span class="badge bg-light text-dark ms-1" id="cntShoes"><?php echo count($shoes); ?></span>
				</button>
			</li>
			<li class="nav-item" role="presentation">
				<button class="nav-link" data-step="4" type="button">
					4. Review &amp; Confirm
				</button>
			</li>
		</ul>

		<!-- Step 1: Booksets -->
		<div class="card rollover-step-pane" data-step="1">
			<div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
				<h5 class="mb-0">Step 1: Select Booksets</h5>
				<div class="d-flex gap-2">
					<button type="button" class="btn btn-sm btn-outline-primary rollover-select-all" data-group="bookset">Select All</button>
					<button type="button" class="btn btn-sm btn-outline-secondary rollover-deselect-all" data-group="bookset">Clear</button>
				</div>
			</div>
			<div class="card-body">
				<?php if (empty($booksets)): ?>
					<p class="text-muted mb-0">No booksets found in <?php echo htmlspecialchars($source_period['label']); ?>.</p>
				<?php else: ?>
					<div class="table-responsive">
						<table class="table table-sm table-hover align-middle mb-0">
							<thead>
								<tr>
									<th style="width: 36px;"></th>
									<th>School</th>
									<th>Board</th>
									<th>Grade</th>
									<th>Bookset Name</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($booksets as $bs): ?>
									<?php $done = !empty($carried_booksets[(int)$bs['id']]); ?>
									<tr>
										<td>
											<input type="checkbox" class="form-check-input rollover-cb" data-group="bookset" name="bookset_ids[]"
												value="<?php echo (int)$bs['id']; ?>" <?php echo $done ? 'disabled' : 'checked'; ?>>
										</td>
										<td><?php echo htmlspecialchars($bs['school_name'] ?? '-'); ?></td>
										<td><?php echo htmlspecialchars($bs['board_name'] ?? '-'); ?></td>
										<td><?php echo htmlspecialchars($bs['grade_name'] ?? '-'); ?></td>
										<td><?php echo htmlspecialchars($bs['bookset_name'] ?: ('Bookset #' . (int)$bs['id'])); ?></td>
										<td>
											<?php if ($done): ?>
												<span class="badge bg-success-subtle text-success">Already carried</span>
											<?php else: ?>
												<span class="badge bg-light text-dark"><?php echo htmlspecialchars($bs['status'] ?? 'active'); ?></span>
											<?php endif; ?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			</div>
			<div class="card-footer d-flex justify-content-end">
				<button type="button" class="btn btn-primary rollover-next" data-next="2">Next: Uniforms &rarr;</button>
			</div>
		</div>

		<!-- Step 2: Uniforms -->
		<div class="card rollover-step-pane d-none" data-step="2">
			<div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
				<h5 class="mb-0">Step 2: Select Uniforms</h5>
				<div class="d-flex gap-2">
					<button type="button" class="btn btn-sm btn-outline-primary rollover-select-all" data-group="uniform">Select All</button>
					<button type="button" class="btn btn-sm btn-outline-secondary rollover-deselect-all" data-group="uniform">Clear</button>
				</div>
			</div>
			<div class="card-body">
				<?php if (empty($uniforms)): ?>
					<p class="text-muted mb-0">No uniforms found in <?php echo htmlspecialchars($source_period['label']); ?>.</p>
				<?php else: ?>
					<div class="table-responsive">
						<table class="table table-sm table-hover align-middle mb-0">
							<thead>
								<tr>
									<th style="width: 36px;"></th>
									<th>School</th>
									<th>Uniform Name</th>
									<th>Type</th>
									<th>Gender</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($uniforms as $u): ?>
									<?php $done = !empty($carried_uniforms[(int)$u['id']]); ?>
									<tr>
										<td>
											<input type="checkbox" class="form-check-input rollover-cb" data-group="uniform" name="uniform_ids[]"
												value="<?php echo (int)$u['id']; ?>" <?php echo $done ? 'disabled' : 'checked'; ?>>
										</td>
										<td><?php echo htmlspecialchars($u['school_name'] ?? '-'); ?></td>
										<td><?php echo htmlspecialchars($u['product_name'] ?? '-'); ?></td>
										<td><?php echo htmlspecialchars($u['type_name'] ?? '-'); ?></td>
										<td><?php echo htmlspecialchars(ucfirst($u['gender'] ?? '-')); ?></td>
										<td>
											<?php if ($done): ?>
												<span class="badge bg-success-subtle text-success">Already carried</span>
											<?php else: ?>
												<span class="badge bg-light text-dark"><?php echo htmlspecialchars($u['status'] ?? 'active'); ?></span>
											<?php endif; ?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			</div>
			<div class="card-footer d-flex justify-content-between">
				<button type="button" class="btn btn-outline-secondary rollover-next" data-next="1">&larr; Back</button>
				<button type="button" class="btn btn-primary rollover-next" data-next="3">Next: Shoes &rarr;</button>
			</div>
		</div>

		<!-- Step 3: Shoes -->
		<div class="card rollover-step-pane d-none" data-step="3">
			<div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
				<h5 class="mb-0">Step 3: Select Shoes</h5>
				<div class="d-flex gap-2">
					<button type="button" class="btn btn-sm btn-outline-primary rollover-select-all" data-group="shoe">Select All</button>
					<button type="button" class="btn btn-sm btn-outline-secondary rollover-deselect-all" data-group="shoe">Clear</button>
				</div>
			</div>
			<div class="card-body">
				<?php if (empty($shoes)): ?>
					<p class="text-muted mb-0">No shoes found in <?php echo htmlspecialchars($source_period['label']); ?>.</p>
				<?php else: ?>
					<div class="table-responsive">
						<table class="table table-sm table-hover align-middle mb-0">
							<thead>
								<tr>
									<th style="width: 36px;"></th>
									<th>School</th>
									<th>Shoe Name</th>
									<th>Type</th>
									<th>Gender</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($shoes as $sh): ?>
									<?php $done = !empty($carried_uniforms[(int)$sh['id']]); ?>
									<tr>
										<td>
											<input type="checkbox" class="form-check-input rollover-cb" data-group="shoe" name="shoe_ids[]"
												value="<?php echo (int)$sh['id']; ?>" <?php echo $done ? 'disabled' : 'checked'; ?>>
										</td>
										<td><?php echo htmlspecialchars($sh['school_name'] ?? '-'); ?></td>
										<td><?php echo htmlspecialchars($sh['product_name'] ?? '-'); ?></td>
										<td><?php echo htmlspecialchars($sh['type_name'] ?? '-'); ?></td>
										<td><?php echo htmlspecialchars(ucfirst($sh['gender'] ?? '-')); ?></td>
										<td>
											<?php if ($done): ?>
												<span class="badge bg-success-subtle text-success">Already carried</span>
											<?php else: ?>
												<span class="badge bg-light text-dark"><?php echo htmlspecialchars($sh['status'] ?? 'active'); ?></span>
											<?php endif; ?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			</div>
			<div class="card-footer d-flex justify-content-between">
				<button type="button" class="btn btn-outline-secondary rollover-next" data-next="2">&larr; Back</button>
				<button type="button" class="btn btn-primary rollover-next" data-next="4">Next: Review &rarr;</button>
			</div>
		</div>

		<!-- Step 4: Review & Confirm -->
		<div class="card rollover-step-pane d-none" data-step="4">
			<div class="card-header">
				<h5 class="mb-0">Step 4: Review &amp; Confirm Carry Forward</h5>
			</div>
			<div class="card-body">
				<p class="mb-3">You are carrying forward the following items from <strong><?php echo htmlspecialchars($source_period['label']); ?></strong> into <strong><?php echo htmlspecialchars($target_period['label']); ?></strong>:</p>
				<div class="row g-3 mb-3">
					<div class="col-md-4">
						<div class="border rounded p-3 text-center">
							<div class="text-muted small">Booksets Selected</div>
							<div class="fs-3 fw-bold" id="revBooksets">0</div>
						</div>
					</div>
					<div class="col-md-4">
						<div class="border rounded p-3 text-center">
							<div class="text-muted small">Uniforms Selected</div>
							<div class="fs-3 fw-bold" id="revUniforms">0</div>
						</div>
					</div>
					<div class="col-md-4">
						<div class="border rounded p-3 text-center">
							<div class="text-muted small">Shoes Selected</div>
							<div class="fs-3 fw-bold" id="revShoes">0</div>
						</div>
					</div>
				</div>
				<div class="alert alert-info mb-0">
					Physical inventory stock is continuous and will not be reset. Historical <?php echo htmlspecialchars($source_period['label']); ?> orders and catalog records remain intact.
				</div>
			</div>
			<div class="card-footer d-flex justify-content-between">
				<button type="button" class="btn btn-outline-secondary rollover-next" data-next="3">&larr; Back</button>
				<button type="submit" class="btn btn-success">Carry Forward Selected Items</button>
			</div>
		</div>
	</form>
</div>

<script>
(function() {
	function showStep(step) {
		document.querySelectorAll('.rollover-step-pane').forEach(function(el) {
			el.classList.toggle('d-none', el.getAttribute('data-step') !== String(step));
		});
		document.querySelectorAll('#rolloverStepTabs .nav-link').forEach(function(btn) {
			btn.classList.toggle('active', btn.getAttribute('data-step') === String(step));
		});
		updateCounts();
	}
	function updateCounts() {
		var bs = document.querySelectorAll('.rollover-cb[data-group="bookset"]:checked').length;
		var un = document.querySelectorAll('.rollover-cb[data-group="uniform"]:checked').length;
		var sh = document.querySelectorAll('.rollover-cb[data-group="shoe"]:checked').length;
		document.getElementById('revBooksets').textContent = bs;
		document.getElementById('revUniforms').textContent = un;
		document.getElementById('revShoes').textContent = sh;
	}
	document.querySelectorAll('#rolloverStepTabs .nav-link').forEach(function(btn) {
		btn.addEventListener('click', function() { showStep(this.getAttribute('data-step')); });
	});
	document.querySelectorAll('.rollover-next').forEach(function(btn) {
		btn.addEventListener('click', function() { showStep(this.getAttribute('data-next')); });
	});
	document.querySelectorAll('.rollover-select-all').forEach(function(btn) {
		btn.addEventListener('click', function() {
			var g = this.getAttribute('data-group');
			document.querySelectorAll('.rollover-cb[data-group="' + g + '"]:not(:disabled)').forEach(function(cb) { cb.checked = true; });
			updateCounts();
		});
	});
	document.querySelectorAll('.rollover-deselect-all').forEach(function(btn) {
		btn.addEventListener('click', function() {
			var g = this.getAttribute('data-group');
			document.querySelectorAll('.rollover-cb[data-group="' + g + '"]:not(:disabled)').forEach(function(cb) { cb.checked = false; });
			updateCounts();
		});
	});
	document.querySelectorAll('.rollover-cb').forEach(function(cb) {
		cb.addEventListener('change', updateCounts);
	});
	updateCounts();
})();
</script>
