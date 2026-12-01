	<!-- Start Footer -->
	<div class="footer erp-footer d-sm-flex align-items-center justify-content-between py-2 px-4 border-top footer-responsive">
		<p class="mb-0">&copy; <?php echo date('Y'); ?> ERP System. All rights reserved.</p>
		<p class="mb-0">Version 1.0.0</p>
	</div>
	<!-- End Footer -->
	
	<style>
		/* Apply margin-left only on large screens (desktop) */
		@media (min-width: 992px) {
			.footer-responsive {
				margin-left: 200px;
			}
		}
	</style>

</div>
<!-- End Wrapper -->

	<!-- jQuery -->
	<script src="<?php echo base_url('assets/template/js/jquery-3.7.1.min.js'); ?>"></script>

	<!-- Bootstrap Core JS -->
	<script src="<?php echo base_url('assets/template/js/bootstrap.bundle.min.js'); ?>"></script> 
	
	<!-- Daterangepikcer JS -->
	<script src="<?php echo base_url('assets/template/js/moment.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/template/plugins/daterangepicker/daterangepicker.js'); ?>"></script>

	<!-- Simplebar JS -->
	<script src="<?php echo base_url('assets/template/plugins/simplebar/simplebar.min.js'); ?>"></script>

	<!-- Datetimepicker JS -->
	<script src="<?php echo base_url('assets/template/js/bootstrap-datetimepicker.min.js'); ?>"></script>

	<!-- Select2 JS -->
	<script src="<?php echo base_url('assets/template/plugins/select2/js/select2.min.js'); ?>"></script>

	<!-- Chart JS -->
	<script src="<?php echo base_url('assets/template/plugins/apexchart/apexcharts.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/template/plugins/apexchart/chart-data.js'); ?>"></script>

	<!-- Datatable JS -->
	<script src="<?php echo base_url('assets/template/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/template/js/dataTables.bootstrap5.min.js'); ?>"></script>

	<!-- Toastr JS + ERP toast wrapper -->
	<script src="<?php echo base_url('assets/template/plugins/toastr/toastr.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/js/erp-toastr.js'); ?>"></script>

	<!-- Custom JS -->
	<script src="<?php echo base_url('assets/template/js/script.js'); ?>"></script>
	<script src="<?php echo base_url('assets/template/js/disable-autocomplete.js'); ?>"></script>

	<!-- Initialize Select2 -->
	<script>
		$(document).ready(function() {
			$('.select').select2({
				theme: 'bootstrap-5',
				width: '100%'
			});
		});
		
		// Toggle password visibility
		function togglePassword(inputId) {
			var input = document.getElementById(inputId);
			var eyeIcon = document.getElementById(inputId + '-eye');
			
			if (input.type === 'password') {
				input.type = 'text';
				eyeIcon.classList.remove('isax-eye');
				eyeIcon.classList.add('isax-eye-slash');
			} else {
				input.type = 'password';
				eyeIcon.classList.remove('isax-eye-slash');
				eyeIcon.classList.add('isax-eye');
			}
		}
		
		
		  function isNumberKey(evt, element) {
			var charCode = (evt.which) ? evt.which : event.keyCode
			if (charCode > 31 && (charCode < 48 || charCode > 57) && !(charCode == 46))
				return false;
			else {
				var len = $(element).val().length;
				var index = $(element).val().indexOf('.');
				if (index > 0 && charCode == 46) {
					return false;
				}
				if (index > 0) {
					var CharAfterdot = (len + 1) - index;
					if (CharAfterdot > 100) {
						return false;
					}
				}

			}
			return true;
		}

	</script>

</body>
</html>

