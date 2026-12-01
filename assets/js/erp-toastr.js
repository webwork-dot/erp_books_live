/**
 * ERP custom toastr wrapper — app-wide notifications.
 * Requires toastr + jQuery. Exposes window.ErpToast and configures defaults.
 */
(function (window, $) {
	'use strict';

	var DEFAULT_TITLES = {
		success: 'Success',
		error: 'Error',
		warning: 'Warning',
		info: 'Info'
	};

	function applyDefaults() {
		if (typeof window.toastr === 'undefined') {
			return false;
		}
		window.toastr.options = {
			closeButton: true,
			debug: false,
			newestOnTop: true,
			progressBar: true,
			positionClass: 'toast-top-right',
			preventDuplicates: true,
			onclick: null,
			showDuration: 250,
			hideDuration: 250,
			timeOut: 4500,
			extendedTimeOut: 1500,
			showEasing: 'swing',
			hideEasing: 'linear',
			showMethod: 'fadeIn',
			hideMethod: 'fadeOut',
			tapToDismiss: true,
			escapeHtml: true
		};
		return true;
	}

	function normalizeType(type) {
		type = String(type || 'info').toLowerCase();
		if (type === 'danger' || type === 'failed' || type === 'fail') return 'error';
		if (type === 'ok' || type === 'done') return 'success';
		if (type === 'warn') return 'warning';
		if (['success', 'error', 'warning', 'info'].indexOf(type) === -1) return 'info';
		return type;
	}

	function show(type, message, title, options) {
		if (!message) return null;
		if (!applyDefaults()) {
			if (window.console && console.warn) {
				console.warn('ErpToast: toastr is not loaded', message);
			}
			return null;
		}
		type = normalizeType(type);
		var fn = window.toastr[type] || window.toastr.info;
		var resolvedTitle = (title === undefined || title === null || title === '')
			? DEFAULT_TITLES[type]
			: title;
		return fn.call(window.toastr, String(message), resolvedTitle, options || {});
	}

	var ErpToast = {
		success: function (message, title, options) {
			return show('success', message, title, options);
		},
		error: function (message, title, options) {
			return show('error', message, title, options);
		},
		warning: function (message, title, options) {
			return show('warning', message, title, options);
		},
		info: function (message, title, options) {
			return show('info', message, title, options);
		},
		show: show,
		clear: function () {
			if (window.toastr) window.toastr.clear();
		},
		fromFlash: function (items) {
			if (!items || !items.length) return;
			items.forEach(function (item) {
				if (!item || !item.message) return;
				show(item.type || 'info', item.message, item.title);
			});
		}
	};

	window.ErpToast = ErpToast;

	function bootFlash() {
		if (window.__ERP_FLASH_TOASTS && window.__ERP_FLASH_TOASTS.length) {
			ErpToast.fromFlash(window.__ERP_FLASH_TOASTS);
			window.__ERP_FLASH_TOASTS = [];
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			applyDefaults();
			bootFlash();
		});
	} else {
		applyDefaults();
		bootFlash();
	}
})(window, window.jQuery);