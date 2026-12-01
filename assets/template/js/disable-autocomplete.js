/**
 * Disable browser autofill / form field recommendations app-wide.
 */
(function () {
	function disableEl(el) {
		if (!el || el.nodeType !== 1) return;
		var tag = (el.tagName || '').toLowerCase();
		if (tag === 'form') {
			el.setAttribute('autocomplete', 'off');
			return;
		}
		if (tag === 'input' || tag === 'textarea' || tag === 'select') {
			var type = (el.getAttribute('type') || '').toLowerCase();
			if (type === 'hidden' || type === 'checkbox' || type === 'radio' || type === 'file' || type === 'submit' || type === 'button') {
				return;
			}
			// Chrome often ignores "off" for credentials — use a non-standard token.
			if (!el.getAttribute('autocomplete') || el.getAttribute('autocomplete') === 'on') {
				el.setAttribute('autocomplete', type === 'password' ? 'new-password' : 'off');
			}
			el.setAttribute('autocorrect', 'off');
			el.setAttribute('autocapitalize', 'off');
			el.setAttribute('spellcheck', 'false');
		}
	}

	function scan(root) {
		root = root || document;
		if (root.querySelectorAll) {
			root.querySelectorAll('form, input, textarea, select').forEach(disableEl);
		}
	}

	function boot() {
		if (document.documentElement) {
			document.documentElement.setAttribute('autocomplete', 'off');
		}
		if (document.body) {
			document.body.setAttribute('autocomplete', 'off');
		}
		scan(document);

		if (window.MutationObserver) {
			var obs = new MutationObserver(function (mutations) {
				mutations.forEach(function (m) {
					if (!m.addedNodes) return;
					m.addedNodes.forEach(function (node) {
						if (node.nodeType !== 1) return;
						disableEl(node);
						scan(node);
					});
				});
			});
			obs.observe(document.documentElement, { childList: true, subtree: true });
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
