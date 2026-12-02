/**
 * Safe Select2 helpers for bookset add/edit forms.
 * Prevents double-init (footer + page) and destroy/close errors.
 */
(function (global) {
	'use strict';

	var DEFAULT_OPTS = {
		theme: 'bootstrap-5',
		width: '100%',
		minimumResultsForSearch: 8
	};

	function withJQuery($) {
		if (!$ || !$.fn || typeof $.fn.select2 !== 'function') {
			return null;
		}

		function destroy($els) {
			if (!$els || !$els.length) {
				return;
			}
			$els.each(function () {
				var $el = $(this);
				if ($el.data('select2')) {
					try {
						$el.select2('close');
					} catch (e) {}
					try {
						$el.select2('destroy');
					} catch (e) {}
				}
				$el.removeClass('select2-hidden-accessible');
				$el.removeAttr('data-select2-id aria-hidden tabindex');
				$el.next('span.select2.select2-container').remove();
			});
		}

		function init($els, options) {
			if (!$els || !$els.length) {
				return;
			}
			var opts = $.extend({}, DEFAULT_OPTS, options || {});
			$els.each(function () {
				var $el = $(this);
				destroy($el);
				$el.select2(opts);
			});
		}

		/** Init only when not already Select2 (avoids footer+page double widgets). */
		function ensure($els, options) {
			if (!$els || !$els.length) {
				return;
			}
			var opts = $.extend({}, DEFAULT_OPTS, options || {});
			$els.each(function () {
				var $el = $(this);
				if ($el.data('select2')) {
					return;
				}
				destroy($el);
				$el.select2(opts);
			});
		}

		function open($el) {
			if (!$el || !$el.length || !$el.data('select2')) {
				return;
			}
			try {
				$el.select2('open');
			} catch (e) {}
		}

		function val($el) {
			if (!$el || !$el.length) {
				return null;
			}
			if ($el.data('select2')) {
				return $el.select2('val');
			}
			return $el.val();
		}

		return {
			defaultOpts: DEFAULT_OPTS,
			destroy: destroy,
			init: init,
			ensure: ensure,
			open: open,
			val: val
		};
	}

	global.BooksetSelect2 = {
		withJQuery: withJQuery
	};
})(window);
