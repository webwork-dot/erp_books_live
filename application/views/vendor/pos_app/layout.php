<?php
$vendor_name = !empty($current_vendor['name']) ? (string)$current_vendor['name'] : 'POS';
$page_title = isset($title) ? (string)$title : 'POS';
$staff_name = isset($staff_name) ? (string)$staff_name : 'Staff';
$nav_active = isset($nav_active) ? (string)$nav_active : (isset($page) ? (string)$page : 'home');
$body_html = isset($body_html) ? $body_html : '';
$vendor_logo = isset($vendor_logo) ? (string)$vendor_logo : '';
$vendor_app_icon = isset($vendor_app_icon) && $vendor_app_icon !== ''
	? (string)$vendor_app_icon
	: ($vendor_logo !== '' ? $vendor_logo : base_url('assets/img/pos-app-icon-192.png'));
$location_label = isset($location_label) ? (string)$location_label : 'Counter';
$theme_primary = isset($theme_primary) && $theme_primary !== '' ? (string)$theme_primary : '#14548f';
$waiting_badge = isset($waiting_count) ? (int)$waiting_count : 0;
$brand_initials = strtoupper(substr(preg_replace('/\s+/', '', $vendor_name), 0, 2));
if ($brand_initials === '') {
	$brand_initials = 'POS';
}
$scan_lookup_url = isset($scan_lookup_url) ? (string)$scan_lookup_url : base_url('orders/scan_lookup');
$flash_error = $this->session->flashdata('error');
$flash_success = $this->session->flashdata('success');
// Skip noisy staff-login toast on POS (already shown in More).
if (is_string($flash_success) && preg_match('/^Staff login/i', $flash_success)) {
	$flash_success = '';
}
/* Inside POS already — never toast the web-ERP App-only redirect message (sticky flash race). */
if (is_string($flash_error) && stripos($flash_error, 'App-only') !== false) {
	$flash_error = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, maximum-scale=1, interactive-widget=resizes-content">
	<meta name="theme-color" content="<?php echo htmlspecialchars($theme_primary); ?>">
	<meta name="mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
	<meta name="apple-mobile-web-app-title" content="<?php echo htmlspecialchars($vendor_name); ?>">
	<title><?php echo htmlspecialchars($page_title . ' · ' . $vendor_name); ?></title>
	<link rel="manifest" href="<?php echo base_url('pos-app/manifest.webmanifest'); ?>">
	<link rel="icon" href="<?php echo htmlspecialchars($vendor_app_icon); ?>">
	<link rel="shortcut icon" href="<?php echo htmlspecialchars($vendor_app_icon); ?>">
	<link rel="apple-touch-icon" href="<?php echo htmlspecialchars($vendor_app_icon); ?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/css/pos-app.css'); ?>?v=105">
	<style>:root { --pos-blue: <?php echo htmlspecialchars($theme_primary); ?>; }</style>
</head>
<body class="pos-app pos-app--browser pos-app--<?php echo htmlspecialchars($nav_active); ?>">
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
	<symbol id="pos-i-home" viewBox="0 0 24 24"><path d="M4 11 12 4l8 7v8a1 1 0 0 1-1 1h-4v-6H9v6H5a1 1 0 0 1-1-1z"/></symbol>
	<symbol id="pos-i-bag" viewBox="0 0 24 24"><path d="M4 8h16l-1 12H5zM8 8V7a4 4 0 0 1 8 0v1"/></symbol>
	<symbol id="pos-i-list" viewBox="0 0 24 24"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6"/></symbol>
	<symbol id="pos-i-qr" viewBox="0 0 24 24"><path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h2v2M20 14v6h-6v-2M18 17h.01"/></symbol>
	<symbol id="pos-i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4.5 20.5c1-4 4-6 7.5-6s6.5 2 7.5 6"/></symbol>
	<symbol id="pos-i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/></symbol>
	<symbol id="pos-i-back" viewBox="0 0 24 24"><path d="M19 12H5M11 6l-6 6 6 6"/></symbol>
	<symbol id="pos-i-x" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></symbol>
	<symbol id="pos-i-cash" viewBox="0 0 24 24"><rect x="3" y="6.5" width="18" height="11" rx="1.5"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/></symbol>
	<symbol id="pos-i-hand" viewBox="0 0 24 24"><path d="M4 9.5 12 5l8 4.5v7L12 21l-8-4.5zM4 9.5l8 4.5 8-4.5M12 14v7"/></symbol>
	<symbol id="pos-i-print" viewBox="0 0 24 24"><path d="M7 9V4h10v5M7 17H4v-8h16v8h-3M7 14h10v6H7z"/></symbol>
	<symbol id="pos-i-edit" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16z"/></symbol>
	<symbol id="pos-i-check" viewBox="0 0 24 24"><path d="m5 12.5 4.5 4.5L19 7"/></symbol>
	<symbol id="pos-i-right" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></symbol>
	<symbol id="pos-i-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
	<symbol id="pos-i-store" viewBox="0 0 24 24"><path d="M4 10v10h16V10M3 9l2-5h14l2 5a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0M10 20v-5h4v5"/></symbol>
	<symbol id="pos-i-stall" viewBox="0 0 24 24"><path d="M4 9h16L18 4H6zM6 9v11M18 9v11M6 14h12"/></symbol>
	<symbol id="pos-i-school" viewBox="0 0 24 24"><path d="m2.5 9 9.5-4.5L21.5 9 12 13.5zM6.5 11v5c3 2.5 8 2.5 11 0v-5M21.5 9v5"/></symbol>
	<symbol id="pos-i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
	<symbol id="pos-i-minus" viewBox="0 0 24 24"><path d="M5 12h14"/></symbol>
	<symbol id="pos-i-truck" viewBox="0 0 24 24"><path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7.5" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/></symbol>
	<symbol id="pos-i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="M12 8v5l3 2"/></symbol>
	<symbol id="pos-i-card" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18M7 14h3"/></symbol>
	<symbol id="pos-i-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3.5 3 14.5 0 18M12 3c-3 3.5-3 14.5 0 18"/></symbol>
	<symbol id="pos-i-tag" viewBox="0 0 24 24"><path d="M3 12V4h8l10 10-8 7zM7.5 8h.01"/></symbol>
</svg>

<div class="pos-shell pos-app-frame">
	<?php $this->load->view('vendor/pos_app/nav', array(
		'nav_active' => $nav_active,
		'waiting_badge' => $waiting_badge,
	)); ?>
	<div class="pos-main">
		<?php echo $body_html; ?>
	</div>
</div>

<!-- Scan sheet -->
<div class="pos-sheet-veil" id="posScanVeil"></div>
<div class="pos-sheet" id="posScanSheet" role="dialog" aria-modal="true" aria-labelledby="posScanTitle">
	<h2 id="posScanTitle">Scan order</h2>
	<label class="pos-sbox" for="posAppScanInput">
		<svg class="i"><use href="#pos-i-search"/></svg>
		<input type="text" id="posAppScanInput" placeholder="Order # or scan QR" autocomplete="off" autocorrect="off" spellcheck="false">
	</label>
	<div class="pos-scan-actions">
		<button type="button" class="pos-btn" id="posAppStartCam">Start camera</button>
		<button type="button" class="pos-btn lite sm" id="posAppStopCam" disabled>Stop</button>
	</div>
	<div id="posAppScanReader" class="pos-scan-reader"></div>
	<div class="pos-scan-status" id="posAppScanStatus"></div>
	<button type="button" class="pos-btn lite" id="posScanClose" style="margin-top:0.75rem;">Close</button>
</div>

<!-- More sheet -->
<div class="pos-sheet-veil" id="posMoreVeil"></div>
<div class="pos-sheet pos-more-sheet" id="posMoreSheet" role="dialog" aria-modal="true" aria-labelledby="posMoreTitle">
	<div class="pos-more-handle" aria-hidden="true"></div>
	<h2 id="posMoreTitle">Account</h2>
	<?php
		$more_type = isset($location_type) ? (string)$location_type : 'store';
		$more_place = isset($location_place_name) && $location_place_name !== ''
			? (string)$location_place_name
			: (string)$location_label;
		$type_short = array('store' => 'Store', 'stall' => 'Stall', 'school' => 'School');
		$more_type_word = isset($type_short[$more_type]) ? $type_short[$more_type] : 'Counter';
		$more_icon = $more_type === 'school' ? 'pos-i-school' : ($more_type === 'stall' ? 'pos-i-stall' : 'pos-i-store');
		$more_initials = strtoupper(substr(preg_replace('/\s+/', '', (string)$staff_name), 0, 2));
		if ($more_initials === '') { $more_initials = 'ST'; }
	?>
	<div class="pos-card pos-more-profile">
		<span class="pos-more-avatar" aria-hidden="true"><?php echo htmlspecialchars($more_initials); ?></span>
		<div class="pos-more-profile-text">
			<strong><?php echo htmlspecialchars($staff_name); ?></strong>
			<span><?php echo htmlspecialchars($vendor_name); ?></span>
		</div>
	</div>
	<div class="pos-card pos-more-loc">
		<span class="pos-more-loc-icon" aria-hidden="true">
			<svg class="i"><use href="#<?php echo $more_icon; ?>"/></svg>
		</span>
		<div class="pos-more-loc-text">
			<em>Selling from</em>
			<strong><?php echo htmlspecialchars($more_type_word); ?> · <?php echo htmlspecialchars($more_place); ?></strong>
		</div>
	</div>
	<div class="pos-card pos-more-list">
		<?php if ((int)$this->session->userdata('vendor_staff_app_only') !== 1): ?>
			<a href="<?php echo base_url('dashboard'); ?>">
				<svg class="i"><use href="#pos-i-home"/></svg>
				<span>Open ERP dashboard</span>
				<svg class="i pos-more-chev"><use href="#pos-i-right"/></svg>
			</a>
		<?php endif; ?>
		<a href="<?php echo base_url('auth/logout'); ?>" class="danger">
			<svg class="i"><use href="#pos-i-x"/></svg>
			<span>Sign out</span>
		</a>
	</div>
	<button type="button" class="pos-btn lite" id="posMoreClose">Close</button>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
(function () {
	var LOOKUP = <?php echo json_encode($scan_lookup_url); ?>;
	var ORDER_BASE = <?php echo json_encode(base_url('pos-app/order/')); ?>;
	var html5Qr = null;
	var busy = false;
	var input = document.getElementById('posAppScanInput');
	var statusEl = document.getElementById('posAppScanStatus');
	var sheet = document.getElementById('posScanSheet');
	var veil = document.getElementById('posScanVeil');
	var moreSheet = document.getElementById('posMoreSheet');
	var moreVeil = document.getElementById('posMoreVeil');

	function setStatus(msg, isErr) {
		if (!statusEl) return;
		statusEl.textContent = msg || '';
		statusEl.className = 'pos-scan-status' + (isErr ? ' is-err' : '');
	}

	function openSheet(el, v) {
		if (!el || !v) return;
		el.classList.add('open');
		v.classList.add('open');
	}
	function closeSheet(el, v) {
		if (!el || !v) return;
		el.classList.remove('open');
		v.classList.remove('open');
	}

	function stopCamera() {
		var stopBtn = document.getElementById('posAppStopCam');
		var startBtn = document.getElementById('posAppStartCam');
		if (html5Qr) {
			html5Qr.stop().then(function () { html5Qr.clear(); html5Qr = null; }).catch(function () { html5Qr = null; });
		}
		if (stopBtn) stopBtn.disabled = true;
		if (startBtn) startBtn.disabled = false;
	}

	function lookupCode(code) {
		code = (code || '').trim();
		if (!code || busy) return;
		busy = true;
		setStatus('Looking up…', false);
		fetch(LOOKUP, {
			method: 'POST',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
			body: 'code=' + encodeURIComponent(code),
			credentials: 'same-origin'
		}).then(function (r) { return r.json(); }).then(function (data) {
			if (!data || !data.success) {
				setStatus((data && data.message) ? data.message : 'Order not found', true);
				busy = false;
				return;
			}
			setStatus('Opening ' + data.order_unique_id + '…', false);
			stopCamera();
			window.location.href = ORDER_BASE + encodeURIComponent(data.order_unique_id);
		}).catch(function () {
			setStatus('Network error. Try again.', true);
			busy = false;
		});
	}

	function startCamera() {
		if (typeof Html5Qrcode === 'undefined') {
			setStatus('Camera library failed to load.', true);
			return;
		}
		if (html5Qr) return;
		html5Qr = new Html5Qrcode('posAppScanReader');
		html5Qr.start(
			{ facingMode: 'environment' },
			{ fps: 12, qrbox: { width: 240, height: 240 }, aspectRatio: 1 },
			function (decoded) { if (!busy) lookupCode(decoded); },
			function () {}
		).then(function () {
			document.getElementById('posAppStartCam').disabled = true;
			document.getElementById('posAppStopCam').disabled = false;
			setStatus('Camera ready — point at order QR', false);
		}).catch(function (err) {
			html5Qr = null;
			setStatus('Camera error: ' + (err && err.message ? err.message : 'permission denied'), true);
		});
	}

	function openScan() {
		openSheet(sheet, veil);
		setStatus('', false);
		busy = false;
		if (input) { input.value = ''; setTimeout(function () { input.focus(); }, 50); }
	}
	function closeScan() {
		stopCamera();
		closeSheet(sheet, veil);
	}

	var navScan = document.getElementById('posNavScan');
	if (navScan) navScan.addEventListener('click', function (e) { e.preventDefault(); openScan(); });
	document.querySelectorAll('[data-pos-open-scan]').forEach(function (btn) {
		btn.addEventListener('click', function (e) { e.preventDefault(); openScan(); });
	});
	if (veil) veil.addEventListener('click', closeScan);
	var closeBtn = document.getElementById('posScanClose');
	if (closeBtn) closeBtn.addEventListener('click', closeScan);

	function openMore() { openSheet(moreSheet, moreVeil); }
	var navMore = document.getElementById('posNavMore');
	if (navMore) navMore.addEventListener('click', function (e) {
		e.preventDefault();
		openMore();
	});
	var homeAccount = document.getElementById('posHomeAccount');
	if (homeAccount) homeAccount.addEventListener('click', function (e) {
		e.preventDefault();
		openMore();
	});
	if (moreVeil) moreVeil.addEventListener('click', function () { closeSheet(moreSheet, moreVeil); });
	var moreClose = document.getElementById('posMoreClose');
	if (moreClose) moreClose.addEventListener('click', function () { closeSheet(moreSheet, moreVeil); });

	/* Deep links from Sell dock: /pos-app#scan | #more */
	function applyHash() {
		var h = (location.hash || '').toLowerCase();
		if (h === '#scan') openScan();
		else if (h === '#more') openMore();
	}
	applyHash();
	window.addEventListener('hashchange', applyHash);

	if (input) {
		input.addEventListener('keydown', function (e) {
			if (e.key === 'Enter') {
				e.preventDefault();
				lookupCode(input.value);
				input.select();
			}
		});
	}
	var startCam = document.getElementById('posAppStartCam');
	var stopCam = document.getElementById('posAppStopCam');
	if (startCam) startCam.addEventListener('click', startCamera);
	if (stopCam) stopCam.addEventListener('click', stopCamera);

	window.posAppOpenScan = openScan;
})();

(function () {
	var host = document.getElementById('posToastHost');
	if (!host) {
		host = document.createElement('div');
		host.id = 'posToastHost';
		host.className = 'pos-toast-host';
		host.setAttribute('aria-live', 'polite');
		document.body.appendChild(host);
	}
	function dismiss(el) {
		if (!el) return;
		el.classList.add('is-out');
		setTimeout(function () { if (el.parentNode) el.parentNode.removeChild(el); }, 200);
	}
	function toast(msg, kind) {
		msg = String(msg || '').trim();
		if (!msg) return;
		var el = document.createElement('div');
		el.className = 'pos-toast' + (kind === 'error' ? ' is-error' : ' is-ok');
		el.setAttribute('role', 'status');
		var text = document.createElement('span');
		text.textContent = msg;
		var btn = document.createElement('button');
		btn.type = 'button';
		btn.textContent = 'OK';
		btn.addEventListener('click', function () { dismiss(el); });
		el.appendChild(text);
		el.appendChild(btn);
		host.appendChild(el);
		setTimeout(function () { dismiss(el); }, 5000);
	}
	window.posAppToast = toast;
	var flashOk = <?php echo json_encode((string)$flash_success); ?>;
	var flashErr = <?php echo json_encode((string)$flash_error); ?>;
	if (flashErr) toast(flashErr, 'error');
	if (flashOk) toast(flashOk, 'ok');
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

/* Pull-to-refresh (works in browser + installed app; native PTR is blocked by app shell) */
(function () {
	var shell = document.querySelector('.pos-shell');
	if (!shell) return;
	var ptr = document.createElement('div');
	ptr.className = 'pos-ptr';
	ptr.setAttribute('aria-hidden', 'true');
	ptr.innerHTML = '<div class="pos-ptr-pill"><span class="pos-ptr-spin"></span><span class="pos-ptr-text">Pull to refresh</span></div>';
	shell.appendChild(ptr);
	var label = ptr.querySelector('.pos-ptr-text');
	var startY = 0;
	var pulling = false;
	var armed = false;
	var loading = false;
	var pull = 0;
	var THRESHOLD = 72;

	function scrollParent(el) {
		var node = el;
		while (node && node !== document.body) {
			if (node.classList && (node.classList.contains('pos-scroll') || node.classList.contains('pos-main'))) {
				if (node.scrollHeight > node.clientHeight + 2) return node;
			}
			var style = window.getComputedStyle(node);
			var oy = style.overflowY;
			if ((oy === 'auto' || oy === 'scroll') && node.scrollHeight > node.clientHeight + 2) {
				return node;
			}
			node = node.parentElement;
		}
		return document.querySelector('.pos-scroll') || document.querySelector('.pos-main');
	}

	function atTop(scroller) {
		if (!scroller) return true;
		return (scroller.scrollTop || 0) <= 1;
	}

	function setState(kind, dist) {
		ptr.classList.remove('is-pulling', 'is-ready', 'is-loading');
		if (kind) ptr.classList.add(kind);
		if (label) {
			if (kind === 'is-loading') label.textContent = 'Refreshing…';
			else if (kind === 'is-ready') label.textContent = 'Release to refresh';
			else label.textContent = 'Pull to refresh';
		}
		if (dist != null && (kind === 'is-pulling' || kind === 'is-ready')) {
			var y = Math.min(dist * 0.45, 88);
			ptr.querySelector('.pos-ptr-pill').style.transform = 'translateY(calc(' + y + 'px + var(--pos-safe-t)))';
		} else if (kind !== 'is-loading') {
			ptr.querySelector('.pos-ptr-pill').style.transform = '';
		}
	}

	function refresh() {
		loading = true;
		setState('is-loading');
		window.setTimeout(function () {
			window.location.reload();
		}, 180);
	}

	document.addEventListener('touchstart', function (e) {
		if (loading || e.touches.length !== 1) return;
		if (document.querySelector('.pos-sheet.open')) return;
		var scroller = scrollParent(e.target);
		if (!atTop(scroller)) {
			pulling = false;
			return;
		}
		startY = e.touches[0].clientY;
		pulling = true;
		armed = false;
		pull = 0;
	}, { passive: true });

	document.addEventListener('touchmove', function (e) {
		if (!pulling || loading || e.touches.length !== 1) return;
		var scroller = scrollParent(e.target);
		if (!atTop(scroller)) {
			pulling = false;
			setState('');
			return;
		}
		pull = e.touches[0].clientY - startY;
		if (pull < 8) {
			setState('');
			armed = false;
			return;
		}
		armed = pull >= THRESHOLD;
		setState(armed ? 'is-ready' : 'is-pulling', pull);
	}, { passive: true });

	document.addEventListener('touchend', function () {
		if (!pulling || loading) return;
		pulling = false;
		if (armed) refresh();
		else setState('');
		armed = false;
		pull = 0;
	});

	document.addEventListener('touchcancel', function () {
		pulling = false;
		armed = false;
		pull = 0;
		if (!loading) setState('');
	});
})();

if ('serviceWorker' in navigator) {
	navigator.serviceWorker.register(<?php echo json_encode(base_url('pos-app/sw.js')); ?>, { scope: <?php echo json_encode(base_url()); ?> }).catch(function () {});
}
</script>
</body>
</html>
