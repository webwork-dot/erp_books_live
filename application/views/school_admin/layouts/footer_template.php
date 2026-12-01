	<div class="footer erp-footer d-sm-flex align-items-center justify-content-between py-2 px-4 border-top footer-responsive">
		<p class="mb-0">&copy; <?php echo date('Y'); ?> <?php echo isset($current_vendor['name']) ? htmlspecialchars($current_vendor['name']) : 'School'; ?>. All rights reserved.</p>
		<p class="mb-0">Version 1.0.0</p>
	</div>
	
	<style>
		@media (min-width: 992px) {
			.footer-responsive {
				margin-left: 200px;
			}
		}
	</style>

</div>

<script src="<?php echo base_url('assets/template/js/bootstrap.bundle.min.js'); ?>"></script> 
<script src="<?php echo base_url('assets/template/plugins/simplebar/simplebar.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/template/plugins/toastr/toastr.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/erp-toastr.js'); ?>"></script>
<script src="<?php echo base_url('assets/template/js/script.js'); ?>"></script>
<script src="<?php echo base_url('assets/template/js/disable-autocomplete.js'); ?>"></script>

</body>
</html>
