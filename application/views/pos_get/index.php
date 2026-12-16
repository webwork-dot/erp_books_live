<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$brand = isset($brand) && is_array($brand) ? $brand : array();
$apk = isset($apk) && is_array($apk) ? $apk : array();
$app_name = !empty($brand['app_name']) ? (string)$brand['app_name'] : 'POS Counter';
$vendor_name = !empty($brand['name']) ? (string)$brand['name'] : 'POS';
$primary = !empty($brand['primary']) ? (string)$brand['primary'] : '#14548f';
$icon = !empty($brand['icon']) ? (string)$brand['icon'] : base_url('assets/img/webwork-favicon-192.png');
$favicon = !empty($brand['favicon']) ? (string)$brand['favicon'] : $icon;
$favicon32 = !empty($brand['favicon32']) ? (string)$brand['favicon32'] : $favicon;
$logo = !empty($brand['logo']) ? (string)$brand['logo'] : base_url('assets/images/logo.png');
$share_url = isset($share_url) ? (string)$share_url : base_url('pos-app/get');
$share_host = isset($share_host) ? (string)$share_host : '';
$open_url = isset($open_url) ? (string)$open_url : base_url('auth/login?redirect=pos-app');
$pos_url = isset($pos_url) ? (string)$pos_url : base_url('pos-app');
$download_url = isset($download_url) ? (string)$download_url : base_url('pos-app/download');
$apk_ready = !empty($apk['ready']);
$apk_size = !empty($apk['size_label']) ? (string)$apk['size_label'] : '';
$apk_updated = !empty($apk['updated']) ? (string)$apk['updated'] : '';
$apk_version = !empty($apk['version']) ? (string)$apk['version'] : '';
$apk_notes = !empty($apk['notes']) ? (string)$apk['notes'] : '';
$apk_changelog = isset($apk['changelog']) && is_array($apk['changelog']) ? $apk['changelog'] : array();
$tagline = !empty($brand['tagline']) ? (string)$brand['tagline'] : 'One app for every store — your shop branding appears after login';
$master_host = isset($master_host) ? (string)$master_host : 'erp.webwork.co.in';
$short_path = preg_replace('#^https?://[^/]+#i', '', $share_url);
if ($short_path === '' || $short_path === '/') {
	$short_path = '/pos-app/get';
}
$host_display = $share_host !== '' ? $share_host : $master_host;
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, maximum-scale=1">
	<meta name="theme-color" content="<?php echo htmlspecialchars($primary); ?>">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
	<meta name="apple-mobile-web-app-title" content="<?php echo htmlspecialchars($app_name); ?>">
	<title>Get <?php echo htmlspecialchars($app_name); ?></title>
	<link rel="icon" type="image/png" href="<?php echo htmlspecialchars($favicon); ?>?v=4">
	<link rel="apple-touch-icon" href="<?php echo htmlspecialchars($favicon); ?>?v=4">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
	<style>
		:root {
			--blue: <?php echo htmlspecialchars($primary); ?>;
			--ink: #15202b;
			--mute: #5a6673;
			--line: #e6e8eb;
			--bg: #e8eef4;
			--card: #fff;
			--safe-t: env(safe-area-inset-top, 0px);
			--safe-b: env(safe-area-inset-bottom, 0px);
		}
		* { box-sizing: border-box; }
		html, body { margin: 0; min-height: 100%; }
		html { -webkit-text-size-adjust: 100%; text-size-adjust: 100%; }
		body {
			font: 500 14px/1.4 "Plus Jakarta Sans", system-ui, sans-serif;
			color: var(--ink);
			background: var(--bg);
			padding: calc(14px + var(--safe-t)) 14px calc(22px + var(--safe-b));
		}
		.wrap { max-width: 520px; margin: 0 auto; }
		.head {
			display: flex;
			align-items: center;
			gap: 14px;
			margin-bottom: 18px;
		}
		.head img {
			width: auto;
			height: 34px;
			max-width: 168px;
			object-fit: contain;
			background: transparent;
			flex: none;
		}
		.head h1 {
			margin: 0;
			font-size: 1.15rem;
			font-weight: 800;
			line-height: 1.2;
		}
		.head p {
			margin: 2px 0 0;
			color: var(--mute);
			font-size: 0.82rem;
			font-weight: 550;
		}
		.ver-chip {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			margin-top: 8px;
			padding: 4px 10px;
			border-radius: 999px;
			background: rgba(20, 84, 143, 0.1);
			color: var(--blue);
			font-size: 0.75rem;
			font-weight: 700;
		}
		.card {
			background: var(--card);
			border-radius: 18px;
			padding: 22px 20px 20px;
			margin-bottom: 14px;
			box-shadow: 0 1px 2px rgba(18, 40, 63, 0.05), 0 8px 24px rgba(18, 40, 63, 0.06);
		}
		.card h2 {
			margin: 0 0 4px;
			font-size: 1.05rem;
			font-weight: 800;
			letter-spacing: -0.02em;
		}
		.card .lead {
			margin: 0 0 12px;
			color: var(--mute);
			font-size: 0.82rem;
			font-weight: 550;
		}
		.card ol {
			margin: 0;
			padding: 0 0 0 1.25rem;
		}
		.card li {
			margin: 0 0 8px;
			padding-left: 2px;
			color: var(--ink);
			font-weight: 550;
			font-size: 0.86rem;
		}
		.card li:last-child { margin-bottom: 0; }
		.card li strong { font-weight: 750; }
		.btn {
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			width: 100%;
			min-height: 44px;
			margin-top: 4px;
			border: 0;
			border-radius: 12px;
			background: var(--blue);
			color: #fff;
			font: inherit;
			font-weight: 700;
			font-size: 0.92rem;
			text-decoration: none;
			cursor: pointer;
			text-align: center;
		}
		.btn:active { filter: brightness(0.92); }
		.btn-ghost {
			background: #f1f5f9;
			color: var(--ink);
			margin-top: 10px;
		}
		.meta {
			margin: 12px 0 16px;
			font-size: 0.8rem;
			font-weight: 550;
			color: var(--mute);
			line-height: 1.45;
		}
		.meta strong { color: var(--ink); font-weight: 700; }
		.notes {
			margin: 0 0 14px;
			padding: 10px 12px;
			border-radius: 12px;
			background: #f8fafc;
			border: 1px solid var(--line);
			font-size: 0.84rem;
			font-weight: 550;
			color: var(--mute);
			line-height: 1.4;
		}
		.host-box {
			margin: 0 0 14px;
			padding: 12px 14px;
			border-radius: 12px;
			background: #f0f7ff;
			border: 1px dashed rgba(20, 84, 143, 0.35);
			font-size: 0.92rem;
			font-weight: 700;
			word-break: break-all;
			color: var(--blue);
		}
		.host-box span {
			display: block;
			font-size: 0.72rem;
			font-weight: 650;
			color: var(--mute);
			margin-bottom: 4px;
			text-transform: uppercase;
			letter-spacing: 0.04em;
		}
		.step-switch {
			display: block;
			width: 100%;
			margin: 2px 0 0;
			padding: 8px 4px 0;
			border: 0;
			background: none;
			color: var(--blue);
			font: inherit;
			font-size: 0.86rem;
			font-weight: 700;
			line-height: 1.3;
			text-align: center;
			text-decoration: underline;
			text-underline-offset: 3px;
			cursor: pointer;
			white-space: nowrap;
		}
		.step-pane[hidden] { display: none !important; }
		.pill-wrap { text-align: center; margin-top: 18px; }
		.pill {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			padding: 8px 14px;
			border-radius: 999px;
			background: #fff;
			color: var(--mute);
			font-size: 0.78rem;
			font-weight: 650;
			box-shadow: 0 4px 16px rgba(18, 40, 63, 0.1);
			max-width: 100%;
			overflow: hidden;
			text-overflow: ellipsis;
			white-space: nowrap;
		}
		.share-code { font-weight: 750; word-break: break-all; }
		.changelog {
			margin: 0 0 14px;
			padding: 0;
			list-style: none;
		}
		.changelog li {
			margin: 0 0 8px;
			padding: 8px 10px;
			border-radius: 10px;
			background: #f8fafc;
			font-size: 0.82rem;
			font-weight: 550;
			color: var(--mute);
		}
		.changelog li b { color: var(--ink); }
		.changelog li:last-child { margin-bottom: 0; }
		.warn {
			margin: 10px 0 0;
			font-size: 0.82rem;
			font-weight: 600;
			color: #b45309;
			line-height: 1.4;
		}
	</style>
</head>
<body>
	<div class="wrap">
		<header class="head">
			<img src="<?php echo htmlspecialchars($logo); ?>" alt="Web Work">
			<div>
				<h1><?php echo htmlspecialchars($app_name); ?></h1>
				<p>Install on your phone, then sign in</p>
			</div>
		</header>

		<section class="card" id="posSteps">
			<div class="step-pane" id="posAndroid">
				<h2>Android</h2>
				<p class="lead">Download the new version and install it over the app already on this phone. Do not delete Web Work POS first.</p>

				<?php if ($apk_ready): ?>
					<a class="btn" id="posApkDownload" href="<?php echo htmlspecialchars($download_url); ?>">
						Download the app<?php echo $apk_size !== '' ? ' (' . htmlspecialchars($apk_size) . ')' : ''; ?>
					</a>
					<p class="meta">
						<?php if ($apk_version !== ''): ?>Version <?php echo htmlspecialchars($apk_version); ?> · <?php endif; ?>
						Updated <?php echo htmlspecialchars($apk_updated !== '' ? $apk_updated : '—'); ?>
						· the downloaded file must be about <?php echo htmlspecialchars($apk_size !== '' ? $apk_size : '1.5 MB'); ?>.
						If it is only a few KB, delete it and download again from this page.
					</p>
				<?php else: ?>
					<a class="btn" href="<?php echo htmlspecialchars($download_url); ?>">Download the app</a>
					<p class="warn">The app file is not on the server yet.</p>
				<?php endif; ?>

				<ol>
					<li>Open this page in <strong>Chrome</strong> (not inside WhatsApp). Tap <strong>Download the app</strong>. If Chrome warns, tap <strong>Download anyway</strong>.</li>
					<li>When the download finishes, tap the file. Android shows <strong>Update</strong>. That replaces this app. Do not uninstall it first.</li>
					<li>If asked, allow <strong>Install unknown apps</strong> for Chrome or Files (only once), then tap <strong>Update</strong>.</li>
					<li>Sign in with the staff email / mobile and password from your manager.</li>
					<li>Allow <strong>Camera</strong> when asked so you can scan order QR codes.</li>
				</ol>
				<a class="btn btn-ghost" href="<?php echo htmlspecialchars($open_url); ?>">Already installed? Open Web Work POS</a>
			</div>

			<div class="step-pane" id="posIos" hidden>
				<h2>iPhone</h2>
				<p class="lead">Add Web Work POS to your Home Screen, then log in.</p>
				<ol>
					<li>Open <span class="share-code"><?php echo htmlspecialchars($master_host); ?>/pos-app</span> in <strong>Safari</strong> (not Chrome, not inside WhatsApp).</li>
					<li>Tap the <strong>Share</strong> button (square with an arrow, at the bottom).</li>
					<li>Tap <strong>Add to Home Screen</strong>, then <strong>Add</strong>.</li>
					<li>Open <strong>Web Work POS</strong> from the home screen and sign in.</li>
					<li>Allow <strong>Camera</strong> when asked so you can scan order QR codes.</li>
				</ol>
				<a class="btn" href="<?php echo htmlspecialchars($open_url); ?>">Open Web Work POS</a>
			</div>
		</section>

		<button type="button" class="step-switch" id="posStepSwitch">Using iPhone? Show iPhone steps</button>

		<div class="pill-wrap">
			<span class="pill"><?php echo htmlspecialchars($host_display); ?><?php echo $apk_version !== '' ? ' · v' . htmlspecialchars($apk_version) : ''; ?></span>
		</div>
	</div>
	<script>
	(function () {
		var ua = navigator.userAgent || '';
		var inApp = /WebworkPOS\//.test(ua) || /;\s*wv\)/i.test(ua);
		if (!inApp) return;
		document.querySelectorAll('a[href]').forEach(function (a) {
			var href = a.href || '';
			if (!/^https:\/\/erp\.webwork\.co\.in\//i.test(href)) return;
			if (/^https:\/\/href\.li\/\?/i.test(href)) return;
			a.href = 'https://href.li/?' + href;
		});
	})();
	</script>
	<script>
	(function () {
		var btn = document.getElementById('posStepSwitch');
		var android = document.getElementById('posAndroid');
		var ios = document.getElementById('posIos');
		if (!btn || !android || !ios) return;
		function show(which) {
			var iphone = which === 'ios';
			android.hidden = iphone;
			ios.hidden = !iphone;
			btn.textContent = iphone ? 'Using Android? Show Android steps' : 'Using iPhone? Show iPhone steps';
		}
		btn.addEventListener('click', function () {
			show(ios.hidden ? 'ios' : 'android');
		});
		var ua = navigator.userAgent || '';
		var isIos = /iPad|iPhone|iPod/.test(ua) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
		show(isIos ? 'ios' : 'android');
	})();
	</script>
</body>
</html>
