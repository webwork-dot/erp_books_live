	<!-- Start Footer -->
	<div class="footer erp-footer d-sm-flex align-items-center justify-content-between py-2 px-4 border-top footer-responsive">
		<p class="mb-0">&copy; <?php echo date('Y'); ?> <?php echo isset($current_vendor['name']) ? htmlspecialchars($current_vendor['name']) : 'Vendor'; ?>. All rights reserved.</p>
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

<!-- Bootstrap Core JS -->
<script src="<?php echo base_url('assets/template/js/bootstrap.bundle.min.js'); ?>"></script> 

<!-- Select2 JS (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- SweetAlert2 JS (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Toastr JS -->
<script src="<?php echo base_url('assets/template/plugins/toastr/toastr.min.js'); ?>"></script>

<!-- Simplebar JS -->
<script src="<?php echo base_url('assets/template/plugins/simplebar/simplebar.min.js'); ?>"></script>

<!-- Custom JS -->
<script src="<?php echo base_url('assets/template/js/script.js'); ?>"></script>
<script>
var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';

/* Attach CSRF to all POST */
$.ajaxSetup({
    beforeSend: function (xhr, settings) {

        if (settings.type === 'POST') {

            if (typeof settings.data === 'string') {
                settings.data += '&' + csrfName + '=' + csrfHash;
            } else {
                settings.data = settings.data || {};
                settings.data[csrfName] = csrfHash;
            }
        }
    }
});

/* Update CSRF only if returned */
$(document).ajaxComplete(function (event, xhr) {

    try {
        var response = xhr.responseJSON || JSON.parse(xhr.responseText);

        if (response && response.csrf && response.csrf.hash) {
            csrfHash = response.csrf.hash;
        }

    } catch (e) {
    }

});
</script>
<script>
(function ($) {
	if (!$ || !$.fn) return;
	function updateFilterBadge($bar) {
		var count = 0;
		$bar.find('.erp-filter-extra').find('input, select, textarea').each(function () {
			var v = ($(this).val() || '').toString().trim();
			if (v !== '') count++;
		});
		var $badge = $bar.find('.erp-filter-badge');
		$badge.text(count > 0 ? count : '');
		$badge.toggleClass('is-zero', count === 0);
	}
	$(document).on('click', '.erp-filter-more', function (e) {
		e.preventDefault();
		var $bar = $(this).closest('.erp-filter-bar');
		$bar.toggleClass('is-expanded');
		var open = $bar.hasClass('is-expanded');
		$(this).find('.erp-filter-more-label').text(open ? 'Fewer filters' : 'More filters');
		$(this).find('.erp-filter-chevron').css('transform', open ? 'rotate(180deg)' : '');
	});
	$(document).on('change input', '.erp-filter-bar .erp-filter-extra input, .erp-filter-bar .erp-filter-extra select', function () {
		updateFilterBadge($(this).closest('.erp-filter-bar'));
	});
	function initErpSelect2(context) {
		if (!$.fn.select2) return;
		var $root = $(context || document);
		$root.find('.erp-filter-bar select, .page-wrapper .content select.form-select, .page-wrapper .content select.select, .page-wrapper .content select.form-control').each(function () {
			var $el = $(this);
			if ($el.hasClass('no-select2') || $el.data('select2')) return;
			if ($el.attr('multiple')) return;
			if ($el.closest('.posb, .modal, .dataTables_wrapper').length) return;
			if ($el.find('option').length > 400) {
				$el.select2({
					theme: 'bootstrap-5',
					width: '100%',
					placeholder: $el.find('option:first').text() || 'Select',
					allowClear: true,
					minimumResultsForSearch: 8
				});
			} else {
				$el.select2({
					theme: 'bootstrap-5',
					width: '100%',
					placeholder: $el.find('option:first').text() || 'Select',
					allowClear: !!$el.find('option[value=""]').length,
					minimumResultsForSearch: 8
				});
			}
		});
	}
	$(function () {
		$('.erp-filter-bar').each(function () {
			var $bar = $(this);
			updateFilterBadge($bar);
			var hasExtra = false;
			$bar.find('.erp-filter-extra').find('input, select, textarea').each(function () {
				if ((($(this).val() || '') + '').trim() !== '') hasExtra = true;
			});
			if (hasExtra) {
				$bar.addClass('is-expanded');
				$bar.find('.erp-filter-more-label').text('Fewer filters');
			}
		});
		initErpSelect2(document);

		/* Ensure kebab menus use fixed Popper so they stay inside the viewport */
		if (window.bootstrap && bootstrap.Dropdown) {
			document.querySelectorAll('.erp-row-actions [data-bs-toggle="dropdown"]').forEach(function (btn) {
				bootstrap.Dropdown.getOrCreateInstance(btn, {
					popperConfig: function (defaultConfig) {
						return Object.assign({}, defaultConfig, {
							strategy: 'fixed',
							modifiers: (defaultConfig.modifiers || []).concat([
								{ name: 'preventOverflow', options: { boundary: 'viewport', padding: 8 } },
								{ name: 'flip', options: { fallbackPlacements: ['top-end', 'bottom-start', 'top-start'] } }
							])
						});
					}
				});
			});
		}
	});
	window.initErpSelect2 = initErpSelect2;
})(window.jQuery);
</script>

</body>
</html>

