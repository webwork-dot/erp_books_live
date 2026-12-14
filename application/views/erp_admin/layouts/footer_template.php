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
				transition: margin-left 0.2s ease;
			}
			.mini-sidebar .footer-responsive,
			.mini-sidebar.expand-menu .footer-responsive {
				margin-left: 72px;
			}
		}
	</style>

</div>
<!-- End Wrapper -->

	<!-- Bootstrap Core JS -->
	<script src="<?php echo base_url('assets/template/js/bootstrap.bundle.min.js'); ?>"></script> 

	<!-- Select2 JS (CDN) -->
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

	<!-- Simplebar JS -->
	<script src="<?php echo base_url('assets/template/plugins/simplebar/simplebar.min.js'); ?>"></script>

	<!-- Toastr JS + ERP toast wrapper -->
	<script src="<?php echo base_url('assets/template/plugins/toastr/toastr.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/js/erp-toastr.js'); ?>"></script>

	<!-- Datatable JS -->
	<script src="<?php echo base_url('assets/template/js/jquery.dataTables.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/template/js/dataTables.bootstrap5.min.js'); ?>"></script>

	<!-- Custom JS -->
	<script src="<?php echo base_url('assets/template/js/script.js'); ?>"></script>
	<script src="<?php echo base_url('assets/template/js/disable-autocomplete.js'); ?>"></script>
	<script>
	(function ($) {
		if (!$ || !$.fn) return;
		function syncAdminSidebarState() {
			try {
				localStorage.setItem('adminSidebarCollapsed', $('body').hasClass('mini-sidebar') ? '1' : '0');
			} catch (e) {}
			var btn = document.getElementById('toggle_btn');
			if (btn) {
				var collapsed = $('body').hasClass('mini-sidebar');
				btn.setAttribute('title', collapsed ? 'Expand sidebar' : 'Collapse sidebar');
				btn.setAttribute('aria-label', collapsed ? 'Expand sidebar' : 'Collapse sidebar');
				btn.classList.toggle('active', !collapsed);
			}
		}
		// Theme opens mini-sidebar on hover via document mouseover — disable that.
		$(document).off('mouseover');
		$(document).on('mouseover.adminNoHoverExpand mouseenter.adminNoHoverExpand', function () {
			if ($('body').hasClass('expand-menu')) {
				$('body').removeClass('expand-menu');
			}
		});
		$(document).on('click', '#toggle_btn', function () {
			$('body').removeClass('expand-menu');
			setTimeout(syncAdminSidebarState, 120);
		});
		$(function () {
			$('body').removeClass('expand-menu');
			syncAdminSidebarState();
		});
	})(window.jQuery);
	</script>

	<!-- Initialize Select2 -->
	<script>
		$(document).ready(function() {
			if ($.fn.select2) {
				$('.select').select2({
					theme: 'bootstrap-5',
					width: '100%'
				});
			}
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
