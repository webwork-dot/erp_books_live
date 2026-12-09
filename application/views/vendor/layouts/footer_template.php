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

<!-- SweetAlert2 JS (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Toastr JS + ERP toast wrapper -->
<script src="<?php echo base_url('assets/template/plugins/toastr/toastr.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/erp-toastr.js'); ?>"></script>

<!-- Simplebar JS -->
<script src="<?php echo base_url('assets/template/plugins/simplebar/simplebar.min.js'); ?>"></script>

<!-- Custom JS -->
<script src="<?php echo base_url('assets/template/js/script.js'); ?>"></script>
<script src="<?php echo base_url('assets/template/js/disable-autocomplete.js'); ?>"></script>
<script>
(function ($) {
	if (!$ || !$.fn) return;
	function syncVendorSidebarState() {
		try {
			localStorage.setItem('vendorSidebarCollapsed', $('body').hasClass('mini-sidebar') ? '1' : '0');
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
	$(document).on('mouseover.vendorNoHoverExpand mouseenter.vendorNoHoverExpand', function () {
		if ($('body').hasClass('expand-menu')) {
			$('body').removeClass('expand-menu');
		}
	});
	$(document).on('click', '#toggle_btn', function () {
		$('body').removeClass('expand-menu');
		setTimeout(syncVendorSidebarState, 120);
	});
	$(function () {
		$('body').removeClass('expand-menu');
		syncVendorSidebarState();
	});
})(window.jQuery);
</script>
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

	/* Live filters: apply on select change / debounced text input (no Filter button) */
	var erpLiveFilterTimers = {};
	var ERP_LIVE_FOCUS_KEY = 'erpLiveFilterFocus';
	function erpLiveFilterSerialize($form) {
		var parts = [];
		$form.find('input, select, textarea').each(function () {
			var $el = $(this);
			var name = $el.attr('name');
			if (!name || $el.is(':disabled') || $el.attr('type') === 'submit' || $el.attr('type') === 'button') return;
			var val = ($el.val() || '').toString();
			if (val === '') return;
			parts.push(encodeURIComponent(name) + '=' + encodeURIComponent(val));
		});
		parts.sort();
		return parts.join('&');
	}
	function erpLiveFilterRememberFocus($form) {
		try {
			var el = document.activeElement;
			if (!el || !$form.has(el).length) return;
			var name = el.getAttribute('name');
			if (!name) return;
			sessionStorage.setItem(ERP_LIVE_FOCUS_KEY, JSON.stringify({
				action: $form.attr('action') || '',
				name: name,
				start: typeof el.selectionStart === 'number' ? el.selectionStart : null,
				end: typeof el.selectionEnd === 'number' ? el.selectionEnd : null
			}));
		} catch (e) {}
	}
	function erpLiveFilterRestoreFocus() {
		var raw;
		try { raw = sessionStorage.getItem(ERP_LIVE_FOCUS_KEY); } catch (e) { return; }
		if (!raw) return;
		try { sessionStorage.removeItem(ERP_LIVE_FOCUS_KEY); } catch (e) {}
		var data;
		try { data = JSON.parse(raw); } catch (e) { return; }
		if (!data || !data.name) return;
		var $form = $('.erp-filter-bar.erp-filter-live').filter(function () {
			return !data.action || ($(this).attr('action') || '') === data.action;
		}).first();
		if (!$form.length) $form = $('.erp-filter-bar.erp-filter-live').first();
		var $field = $form.find('[name="' + data.name + '"]').filter('input, textarea').first();
		if (!$field.length) return;
		var el = $field.get(0);
		setTimeout(function () {
			el.focus();
			if (typeof el.setSelectionRange === 'function' && data.start !== null && data.end !== null) {
				try { el.setSelectionRange(data.start, data.end); } catch (e) {}
			}
		}, 0);
	}
	function erpLiveFilterSubmit($form, fromField) {
		if (!$form.length || $form.data('live-submitting')) return;
		var next = erpLiveFilterSerialize($form);
		var current = $form.data('live-snapshot');
		if (typeof current === 'undefined') {
			current = erpLiveFilterSerialize($form);
			$form.data('live-snapshot', current);
		}
		if (next === current) return;
		if (fromField && fromField.focus) {
			fromField.focus();
			erpLiveFilterRememberFocus($form);
		} else {
			erpLiveFilterRememberFocus($form);
		}
		$form.data('live-submitting', true);
		$form.addClass('is-submitting');
		$form[0].submit();
	}
	$(function () {
		$('.erp-filter-bar.erp-filter-live').each(function () {
			$(this).data('live-snapshot', erpLiveFilterSerialize($(this)));
		});
		erpLiveFilterRestoreFocus();
	});
	$(document).on('change', '.erp-filter-bar.erp-filter-live select', function () {
		erpLiveFilterSubmit($(this).closest('form'));
	});
	$(document).on('input', '.erp-filter-bar.erp-filter-live input[type="text"], .erp-filter-bar.erp-filter-live input:not([type])', function () {
		var $input = $(this);
		var $form = $input.closest('form');
		var key = $form.attr('action') || 'live';
		clearTimeout(erpLiveFilterTimers[key]);
		erpLiveFilterTimers[key] = setTimeout(function () {
			erpLiveFilterSubmit($form, $input.get(0));
		}, 450);
	});
	$(document).on('keydown', '.erp-filter-bar.erp-filter-live input[type="text"], .erp-filter-bar.erp-filter-live input:not([type])', function (e) {
		if (e.key !== 'Enter') return;
		e.preventDefault();
		var $input = $(this);
		var $form = $input.closest('form');
		var key = $form.attr('action') || 'live';
		clearTimeout(erpLiveFilterTimers[key]);
		erpLiveFilterSubmit($form, $input.get(0));
	});

	function initErpSelect2(context) {
		if (!$.fn.select2) return;
		var $root = $(context || document);
		$root.find('.erp-filter-bar select, .page-wrapper .content select.form-select, .page-wrapper .content select.select, .page-wrapper .content select.form-control').each(function () {
			var $el = $(this);
			if ($el.hasClass('no-select2') || $el.data('select2')) return;
			if ($el.attr('id') === 'perPageSelect') return;
			if ($el.closest('.erp-pager, .pagination_item_block').length) return;
			if ($el.hasClass('form-select-sm') && $el.find('option').length <= 8) return;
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

		/* Keep pager row-select native (no Select2 double chevron) */
		$('#perPageSelect.select2-hidden-accessible, .erp-pager select.select2-hidden-accessible, .pagination_item_block select.select2-hidden-accessible').each(function () {
			if ($(this).data('select2')) {
				$(this).select2('destroy');
			}
		});

		/* Row action kebabs: fixed Popper + open on hover (click still works for touch) */
		if (window.bootstrap && bootstrap.Dropdown) {
			function erpRowActionsDropdown(btn) {
				return bootstrap.Dropdown.getOrCreateInstance(btn, {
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
			}

			function bindErpRowActionHover(wrap) {
				if (!wrap || wrap.getAttribute('data-erp-hover-bound') === '1') return;
				var btn = wrap.querySelector('[data-bs-toggle="dropdown"]');
				if (!btn) return;
				wrap.setAttribute('data-erp-hover-bound', '1');
				var hideTimer = null;
				var dd = erpRowActionsDropdown(btn);

				wrap.addEventListener('mouseenter', function () {
					if (hideTimer) {
						clearTimeout(hideTimer);
						hideTimer = null;
					}
					/* Close other open row-action menus first */
					document.querySelectorAll('.erp-row-actions.show').forEach(function (openWrap) {
						if (openWrap === wrap) return;
						var openBtn = openWrap.querySelector('[data-bs-toggle="dropdown"]');
						if (openBtn) erpRowActionsDropdown(openBtn).hide();
					});
					dd.show();
				});

				wrap.addEventListener('mouseleave', function () {
					hideTimer = setTimeout(function () {
						dd.hide();
						hideTimer = null;
					}, 140);
				});
			}

			document.querySelectorAll('.erp-row-actions').forEach(bindErpRowActionHover);

			/* Bind for rows added later (AJAX / re-render) */
			if (!window._erpRowActionsHoverObserver) {
				window._erpRowActionsHoverObserver = new MutationObserver(function (mutations) {
					mutations.forEach(function (m) {
						m.addedNodes && m.addedNodes.forEach(function (node) {
							if (!node || node.nodeType !== 1) return;
							if (node.classList && node.classList.contains('erp-row-actions')) {
								bindErpRowActionHover(node);
							}
							node.querySelectorAll && node.querySelectorAll('.erp-row-actions').forEach(bindErpRowActionHover);
						});
					});
				});
				window._erpRowActionsHoverObserver.observe(document.body, { childList: true, subtree: true });
			}
		}
	});
	window.initErpSelect2 = initErpSelect2;
})(window.jQuery);
</script>

<?php
$__cur_uri = function_exists('uri_string') ? trim((string)uri_string(), '/') : '';
if (!empty($rollover_prompt) && strpos($__cur_uri, 'year-rollover') === false):
?>
<div class="modal fade" id="yearRolloverPromptModal" tabindex="-1" aria-labelledby="yearRolloverPromptLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="yearRolloverPromptLabel">New Accounting Year: <?php echo htmlspecialchars($rollover_prompt['target_period']['label']); ?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<p class="mb-2">
					Welcome to <strong><?php echo htmlspecialchars($rollover_prompt['target_period']['label']); ?></strong>!
					Would you like to carry forward your catalog from <strong><?php echo htmlspecialchars($rollover_prompt['source_period']['label']); ?></strong>?
				</p>
				<ul class="list-group list-group-flush mb-3">
					<li class="list-group-item d-flex justify-content-between align-items-center px-0">
						<span>Booksets</span>
						<span class="badge bg-primary rounded-pill"><?php echo (int)$rollover_prompt['booksets_count']; ?></span>
					</li>
					<li class="list-group-item d-flex justify-content-between align-items-center px-0">
						<span>Uniforms</span>
						<span class="badge bg-primary rounded-pill"><?php echo (int)$rollover_prompt['uniforms_count']; ?></span>
					</li>
					<li class="list-group-item d-flex justify-content-between align-items-center px-0">
						<span>Shoes</span>
						<span class="badge bg-primary rounded-pill"><?php echo (int)$rollover_prompt['shoes_count']; ?></span>
					</li>
				</ul>
				<p class="text-muted small mb-0">You can choose exactly which items to carry forward. Product stock remains continuous.</p>
			</div>
			<div class="modal-footer d-flex justify-content-between">
				<form method="post" action="<?php echo base_url('year-rollover/skip'); ?>" class="m-0">
					<button type="submit" class="btn btn-outline-secondary btn-sm">Skip / Start Fresh</button>
				</form>
				<a href="<?php echo base_url('year-rollover'); ?>" class="btn btn-primary">Choose Items to Carry Forward &rarr;</a>
			</div>
		</div>
	</div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
	var el = document.getElementById('yearRolloverPromptModal');
	if (el && window.bootstrap && bootstrap.Modal) {
		var m = new bootstrap.Modal(el);
		m.show();
	}
});
</script>
<?php endif; ?>

</body>
</html>

