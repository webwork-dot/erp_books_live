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

<?php
	$pos_app_embed_foot = !empty($pos_app_embed)
		|| ((string)$this->input->get('from') === 'pos-app')
		|| ((int)$this->session->userdata('pos_app_mode') === 1 && strpos((string)uri_string(), 'pos-books') === 0);
?>
<?php if ($pos_app_embed_foot): ?>
<button type="button" class="pos-sell-cartbar" id="posSellCartBar" hidden>
	<span class="pos-sell-cartbar-left">
		<svg class="i"><use href="#pos-i-bag"/></svg>
		<span id="posSellCartBarText">0 items</span>
	</span>
	<span class="pos-sell-cartbar-right">Checkout<svg class="i"><use href="#pos-i-right"/></svg></span>
</button>
<?php
	$this->load->view('vendor/pos_app/nav', array(
		'nav_active' => 'sell',
		'waiting_badge' => 0,
	));
?>
<?php endif; ?>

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

<?php if (!empty($pos_app_embed_foot)): ?>

<div class="pos-sheet-veil" id="posSchoolVeil"></div>
<div class="pos-sheet-veil" id="posBooksetVeil"></div>
<div class="pos-sheet-veil" id="posProductFilterVeil"></div>
<div class="pos-sheet pos-school-sheet" id="posSchoolSheet" role="dialog" aria-modal="true" aria-labelledby="posSchoolSheetTitle">
	<div class="pos-more-handle" aria-hidden="true"></div>
	<h2 id="posSchoolSheetTitle">Choose school</h2>
	<label class="pos-sell-sbox pos-school-search" for="posSchoolFilter">
		<svg class="i"><use href="#pos-i-search"/></svg>
		<input type="search" id="posSchoolFilter" placeholder="Search schools" autocomplete="off">
	</label>
	<div class="pos-school-list" id="posSchoolList" role="listbox" aria-label="Schools"></div>
	<button type="button" class="pos-btn lite" id="posSchoolSheetClose">Close</button>
</div>
<div class="pos-sheet pos-product-filter-sheet" id="posProductFilterSheet" role="dialog" aria-modal="true" aria-labelledby="posProductFilterTitle">
	<div class="pos-more-handle" aria-hidden="true"></div>
	<div class="pos-product-filter-head">
		<h2 id="posProductFilterTitle">Filters</h2>
		<button type="button" class="pos-product-filter-clear" id="posProductFilterClear">Clear</button>
	</div>
	<div class="pos-product-filter-body" id="posProductFilterBody"></div>
	<button type="button" class="pos-btn" id="posProductFilterApply">Show results</button>
</div>

<script>
(function () {
	function schoolLabel() {
		var sel = document.getElementById('posSchool');
		var lab = document.getElementById('posSellSchoolLabel');
		var btn = document.getElementById('posSellSchoolBtn');
		if (!sel || !lab) return;
		var opt = sel.options[sel.selectedIndex];
		var name = (opt && opt.value) ? opt.textContent.trim() : 'Select school';
		lab.textContent = name;
		if (btn) btn.title = (opt && opt.value) ? ('School: ' + name) : 'Choose school';
	}

	function setSchool(id, name) {
		var sel = document.getElementById('posSchool');
		if (!sel) return;
		id = String(id || '');
		var found = false;
		Array.prototype.forEach.call(sel.options, function (opt) {
			if (String(opt.value) === id) {
				opt.selected = true;
				found = true;
			} else {
				opt.selected = false;
			}
		});
		if (!found && id) {
			var o = document.createElement('option');
			o.value = id;
			o.textContent = name || ('School #' + id);
			o.selected = true;
			sel.appendChild(o);
		}
		sel.value = id;
		/* Never use Select2 in Sell embed — it fights the bottom sheet */
		if (window.jQuery) {
			try {
				if (jQuery(sel).data('select2')) jQuery(sel).select2('destroy');
			} catch (e) {}
			jQuery(sel).val(id).trigger('change');
		} else {
			sel.dispatchEvent(new Event('change', { bubbles: true }));
		}
		schoolLabel();
		if (typeof window.posReloadBooksetsAfterSchool === 'function') {
			window.setTimeout(function () { window.posReloadBooksetsAfterSchool(); }, 30);
		} else {
			var btn = document.getElementById('posBooksetSearchBtn');
			if (btn) btn.click();
		}
	}

	function buildSchoolList(filter) {
		var sel = document.getElementById('posSchool');
		var list = document.getElementById('posSchoolList');
		if (!sel || !list) return;
		var q = String(filter || '').trim().toLowerCase();
		var cur = String(sel.value || '');
		var html = '';
		Array.prototype.forEach.call(sel.options, function (opt) {
			if (!opt.value) return;
			var name = String(opt.textContent || '').trim();
			if (q && name.toLowerCase().indexOf(q) === -1) return;
			html += '<button type="button" class="pos-school-row' + (String(opt.value) === cur ? ' is-on' : '') + '" role="option" data-id="' + opt.value + '" aria-selected="' + (String(opt.value) === cur ? 'true' : 'false') + '">' +
				'<span>' + name.replace(/</g, '&lt;') + '</span>' +
				(String(opt.value) === cur ? '<svg class="i"><use href="#pos-i-check"/></svg>' : '') +
			'</button>';
		});
		list.innerHTML = html || '<div class="pos-school-empty">No schools match</div>';
	}

	function openSchoolSheet() {
		var sheet = document.getElementById('posSchoolSheet');
		var veil = document.getElementById('posSchoolVeil');
		var filter = document.getElementById('posSchoolFilter');
		var locked = document.getElementById('posSchoolLocked');
		if (locked && locked.value) return;
		/* Close any stray Select2 menus from the hidden school field */
		if (window.jQuery) {
			try {
				var $s = jQuery('#posSchool');
				if ($s.data('select2')) $s.select2('close');
				jQuery('.select2-container--open').removeClass('select2-container--open');
				jQuery('.select2-dropdown').remove();
			} catch (e) {}
		}
		buildSchoolList('');
		if (filter) filter.value = '';
		if (sheet) sheet.classList.add('open');
		if (veil) veil.classList.add('open');
		if (filter) setTimeout(function () { filter.focus(); }, 50);
	}
	window.posOpenSchoolSheet = openSchoolSheet;

	function closeSchoolSheet() {
		var sheet = document.getElementById('posSchoolSheet');
		var veil = document.getElementById('posSchoolVeil');
		if (sheet) sheet.classList.remove('open');
		if (veil) veil.classList.remove('open');
	}

	document.addEventListener('DOMContentLoaded', function () {
		var schoolSel = document.getElementById('posSchool');
		if (schoolSel) {
			/* Keep native select for existing POS JS; hide Select2 chrome */
			schoolSel.classList.add('no-select2', 'pos-school-native');
			if (window.jQuery) {
				try {
					if (jQuery(schoolSel).data('select2')) jQuery(schoolSel).select2('destroy');
				} catch (e) {}
				jQuery(schoolSel).nextAll('.select2-container').remove();
			}
			var wrap = schoolSel.closest('label');
			if (wrap) wrap.classList.add('pos-school-native-wrap');
		}

		schoolLabel();
		if (schoolSel) {
			schoolSel.addEventListener('change', schoolLabel);
			/* Preselected stall school → load booksets */
			if (schoolSel.value) {
				setTimeout(function () {
					schoolLabel();
					if (typeof window.posReloadBooksetsAfterSchool === 'function') {
						window.posReloadBooksetsAfterSchool();
					} else {
						var btn = document.getElementById('posBooksetSearchBtn');
						if (btn) btn.click();
						else schoolSel.dispatchEvent(new Event('change', { bubbles: true }));
					}
				}, 200);
			}
		}

		var schoolBtn = document.getElementById('posSellSchoolBtn');
		if (schoolBtn) schoolBtn.addEventListener('click', function (e) {
			e.preventDefault();
			openSchoolSheet();
		});
		var veil = document.getElementById('posSchoolVeil');
		if (veil) veil.addEventListener('click', closeSchoolSheet);
		var bsVeil = document.getElementById('posBooksetVeil');
		if (bsVeil) {
			bsVeil.addEventListener('click', function () {
				var back = document.getElementById('posBooksetBackBtn');
				if (back) back.click();
			});
		}
		var closeBtn = document.getElementById('posSchoolSheetClose');
		if (closeBtn) closeBtn.addEventListener('click', closeSchoolSheet);
		var filter = document.getElementById('posSchoolFilter');
		if (filter) {
			filter.addEventListener('input', function () { buildSchoolList(filter.value); });
		}
		var list = document.getElementById('posSchoolList');
		if (list) {
			list.addEventListener('click', function (e) {
				var row = e.target.closest('[data-id]');
				if (!row) return;
				setSchool(row.getAttribute('data-id'), (row.querySelector('span') || row).textContent.trim());
				closeSchoolSheet();
			});
		}

		var sellSearch = document.getElementById('posSellSearch');
		if (sellSearch) {
			sellSearch.addEventListener('input', function () {
				var tab = document.querySelector('.pos-sell-seg [aria-selected="true"]');
				var isProd = tab && tab.getAttribute('data-pos-tab') === 'products';
				if (isProd) {
					var ps = document.getElementById('posSearch');
					if (ps) {
						ps.value = sellSearch.value;
						ps.dispatchEvent(new Event('input', { bubbles: true }));
					}
				} else {
					var bs = document.getElementById('posBooksetSearch');
					if (bs) {
						bs.value = sellSearch.value;
						bs.dispatchEvent(new Event('input', { bubbles: true }));
					}
				}
			});
		}
		function syncSellFilterBtn() {
			var btn = document.getElementById('posSellFilterBtn');
			if (!btn) return;
			var tab = document.querySelector('.pos-sell-seg [aria-selected="true"]');
			var isProd = tab && tab.getAttribute('data-pos-tab') === 'products';
			btn.hidden = !isProd;
			document.body.classList.toggle('pos-sell-products-tab', !!isProd);
		}
		function openProductFilterSheet() {
			var sheet = document.getElementById('posProductFilterSheet');
			var veil = document.getElementById('posProductFilterVeil');
			if (typeof window.posMountProductFilters === 'function') window.posMountProductFilters();
			if (sheet) sheet.classList.add('open');
			if (veil) veil.classList.add('open');
		}
		function closeProductFilterSheet() {
			var sheet = document.getElementById('posProductFilterSheet');
			var veil = document.getElementById('posProductFilterVeil');
			if (sheet) sheet.classList.remove('open');
			if (veil) veil.classList.remove('open');
		}
		window.posOpenProductFilterSheet = openProductFilterSheet;
		window.posCloseProductFilterSheet = closeProductFilterSheet;

		document.querySelectorAll('.pos-sell-seg [data-pos-tab]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				document.querySelectorAll('.pos-sell-seg [data-pos-tab]').forEach(function (b) {
					b.classList.toggle('is-on', b === btn);
					b.setAttribute('aria-selected', b === btn ? 'true' : 'false');
				});
				var erpTab = document.querySelector('.posb-tab[data-pos-tab="' + btn.getAttribute('data-pos-tab') + '"]');
				if (erpTab) erpTab.click();
				syncSellFilterBtn();
				closeProductFilterSheet();
			});
		});
		syncSellFilterBtn();

		var filterBtn = document.getElementById('posSellFilterBtn');
		if (filterBtn) {
			filterBtn.addEventListener('click', function (e) {
				e.preventDefault();
				openProductFilterSheet();
			});
		}
		var filterVeil = document.getElementById('posProductFilterVeil');
		if (filterVeil) filterVeil.addEventListener('click', closeProductFilterSheet);
		var filterApply = document.getElementById('posProductFilterApply');
		if (filterApply) {
			filterApply.addEventListener('click', function () {
				closeProductFilterSheet();
				if (typeof window.posApplyProductFilters === 'function') window.posApplyProductFilters();
			});
		}
		var filterClear = document.getElementById('posProductFilterClear');
		if (filterClear) {
			filterClear.addEventListener('click', function () {
				if (typeof window.posClearProductFilters === 'function') window.posClearProductFilters();
			});
		}

		var cartBar = document.getElementById('posSellCartBar');
		if (cartBar) {
			cartBar.addEventListener('click', function () {
				document.body.classList.add('pos-sell-checkout-open');
				var cart = document.querySelector('.posb-cart');
				if (cart) cart.scrollIntoView({ behavior: 'smooth', block: 'start' });
			});
		}
		document.querySelectorAll('[data-checkout-back], #posCheckoutHeadBack').forEach(function (b) {
			b.addEventListener('click', function () {
				if (document.getElementById('posCheckoutStep') && document.getElementById('posCheckoutStep').value === '1') {
					document.body.classList.remove('pos-sell-checkout-open');
				}
			});
		});
	});
})();
(function () {
	function applyDisplayMode() {
		var standalone = false;
		try {
			standalone = window.matchMedia('(display-mode: standalone)').matches
				|| window.matchMedia('(display-mode: fullscreen)').matches
				|| window.matchMedia('(display-mode: minimal-ui)').matches;
		} catch (e) {}
		if (window.navigator.standalone === true) standalone = true;
		document.body.classList.toggle('pos-app--standalone', standalone);
		document.body.classList.toggle('pos-app--browser', !standalone);
	}
	applyDisplayMode();
	try {
		var mq = window.matchMedia('(display-mode: standalone)');
		if (mq.addEventListener) mq.addEventListener('change', applyDisplayMode);
		else if (mq.addListener) mq.addListener(applyDisplayMode);
	} catch (e) {}
})();
</script>
<?php endif; ?>

</body>
</html>

