<div class="modal fade" id="duplicateProductModal" tabindex="-1" aria-labelledby="duplicateProductModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="duplicateProductModalLabel">Duplicate Product</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form method="post" action="" id="duplicateProductForm">
				<div class="modal-body">
					<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
					<input type="hidden" name="product_id" id="duplicate_product_id" value="">
					<p class="mb-2">Are you sure you want to duplicate this product?</p>
					<p class="mb-0 text-muted">New product name will be: <strong id="duplicate_product_new_name"></strong></p>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary">Duplicate</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
function openDuplicateProductModal(productId, productName, actionUrl, fieldName) {
	var form = document.getElementById('duplicateProductForm');
	var idInput = document.getElementById('duplicate_product_id');
	if (!form || !idInput) return;

	form.setAttribute('action', actionUrl || '');
	idInput.setAttribute('name', fieldName || 'product_id');
	idInput.value = productId || '';
	document.getElementById('duplicate_product_new_name').textContent = (productName || 'Product') + ' copy';

	var modalEl = document.getElementById('duplicateProductModal');
	if (modalEl && window.bootstrap && typeof bootstrap.Modal !== 'undefined') {
		bootstrap.Modal.getOrCreateInstance(modalEl).show();
	}
}
</script>
