<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$brand = isset($brand) && is_array($brand) ? $brand : array();
$apk = isset($apk) && is_array($apk) ? $apk : array();
$app_name = !empty($brand['app_name']) ? (string)$brand['app_name'] : 'POS Counter';
$vendor_name = !empty($brand['name']) ? (string)$brand['name'] : 'POS';
$primary = !empty($brand['primary']) ? (string)$brand['primary'] : '#14548f';
$icon = !empty($brand['icon']) ? (string)$brand['icon'] : base_url('assets/img/pos-app-icon-192.png');
$share_url = isset($share_url) ? (string)$share_url : base_url('pos-app/get');
$share_host = isset($share_host) ? (string)$share_host : '';
$open_url = isset($open_url) ? (string)$open_url : base_url('auth/login?redirect=pos-app');
$download_url = isset($download_url) ? (string)$download_url : base_url('pos-app/download');
$apk_ready = !empty($apk['ready']);
$apk_size = !empty($apk['size_label']) ? (string)$apk['size_label'] : '';
$apk_updated = !empty($apk['updated']) ? (string)$apk['updated'] : '';
$short_path = preg_replace('#^https?://[^/]+#i', '', $share_url);
if ($short_path === '' || $short_path === '/') {
	$short_path = '/pos-app/get';
}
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
	<link rel="icon" href="<?php echo htmlspecialchars($icon); ?>">
	<link rel="apple-touch-icon" href="<?php echo htmlspecialchars($icon); ?>">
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
		body {
			font: 500 16px/1.45 "Plus Jakarta Sans", system-ui, sans-serif;
			color: var(--ink);
			background: var(--bg);
			padding: calc(18px + var(--safe-t)) 16px calc(28px + var(--safe-b));
		}
		.wrap { max-width: 520px; margin: 0 auto; }
		.head {
			display: flex;
			align-items: center;
			gap: 14px;
			margin-bottom: 18px;
		}
		.head img {
			width: 56px; height: 56px;
			border-radius: 14px;
			object-fit: cover;
			background: #fff;
			box-shadow: 0 4px 14px rgba(18, 40, 63, 0.12);
		}
		.head h1 {
			margin: 0;
			font-size: 1.35rem;
			font-weight: 800;
			line-height: 1.2;
		}
		.head p {
			margin: 4px 0 0;
			color: var(--mute);
			font-size: 0.92rem;
			font-weight: 550;
		}
		.card {
			background: var(--card);
			border-radius: 18px;
			padding: 22px 20px 20px;
			margin-bottom: 14px;
			box-shadow: 0 1px 2px rgba(18, 40, 63, 0.05), 0 8px 24px rgba(18, 40, 63, 0.06);
		}
		.card h2 {
			margin: 0 0 14px;
			font-size: 1.55rem;
			font-weight: 800;
			letter-spacing: -0.02em;
		}
		.card ol {
			margin: 0;
			padding: 0 0 0 1.25rem;
		}
		.card li {
			margin: 0 0 12px;
			padding-left: 4px;
			color: var(--ink);
			font-weight: 550;
			font-size: 0.98rem;
		}
		.card li:last-child { margin-bottom: 0; }
		.card li strong { font-weight: 750; }
		.btn {
			display: flex;
			align-items: center;
			justify-content: center;
			width: 100%;
			min-height: 52px;
			margin-top: 18px;
			border: 0;
			border-radius: 14px;
			background: var(--blue);
			color: #fff;
			font: inherit;
			font-weight: 750;
			font-size: 1.05rem;
			text-decoration: none;
			cursor: pointer;
			text-align: center;
		}
		.btn:active { filter: brightness(0.92); }
		.btn[aria-disabled="true"] {
			background: #c5ccd4;
			color: #48525c;
			pointer-events: none;
		}
		.note {
			margin: 12px 0 0;
			font-size: 0.86rem;
			font-weight: 550;
			color: var(--mute);
			line-height: 1.4;
		}
		.meta {
			margin: 10px 0 0;
			font-size: 0.8rem;
			font-weight: 550;
			color: var(--mute);
			line-height: 1.35;
		}
		.card.is-android .btn { margin-top: 0; margin-bottom: 4px; }
		.card.is-android ol { margin-top: 16px; }
		.pill {
			position: sticky;
			bottom: calc(10px + var(--safe-b));
			display: inline-flex;
			align-items: center;
			justify-content: center;
			margin: 18px auto 0;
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
		.pill-wrap { text-align: center; }
		body.is-ios .card.is-android { order: 2; }
		body.is-android .card.is-ios { order: 2; }
		.stack { display: flex; flex-direction: column; }
		.share-code {
			display: inline;
			font-weight: 750;
			word-break: break-all;
		}
	</style>
</head>
<body>
	<div class="wrap">
		<header class="head">
			<img src="<?php echo htmlspecialchars($icon); ?>" alt="">
			<div>
				<h1><?php echo htmlspecialchars($app_name); ?></h1>
				<p>Install the counter app, then sign in</p>
			</div>
		</header>

		<div class="stack" id="posGetStack">
			<section class="card is-ios" id="posGetIos">
				<h2>iPhone</h2>
				<ol>
					<li>Open <span class="share-code"><?php echo htmlspecialchars($share_host !== '' ? $share_host . $short_path : $short_path); ?></span> in <strong>Safari</strong> (not Chrome, not inside WhatsApp).</li>
					<li>Tap the <strong>Share</strong> button (square with an arrow, at the bottom).</li>
					<li>Scroll down and tap <strong>Add to Home Screen</strong>, then <strong>Add</strong>.</li>
					<li>Open <strong><?php echo htmlspecialchars($app_name); ?></strong> from the home screen and log in.</li>
					<li>When asked, allow <strong>Camera</strong> so you can scan order QR codes.</li>
				</ol>
				<a class="btn" href="<?php echo htmlspecialchars($open_url); ?>">Open <?php echo htmlspecialchars($app_name); ?></a>
				<p class="note">On iPhone, always open the app from the home screen icon — not from Safari or WhatsApp — so it works as a full app.</p>
			</section>

			<section class="card is-android" id="posGetAndroid">
				<?php if ($apk_ready): ?>
					<a class="btn" href="<?php echo htmlspecialchars($download_url); ?>">Download the app<?php echo $apk_size !== '' ? ' (' . htmlspecialchars($apk_size) . ')' : ''; ?></a>
					<p class="meta">Updated <?php echo htmlspecialchars($apk_updated); ?> · the downloaded file must be about <?php echo htmlspecialchars($apk_size); ?>. If it is only a few KB, delete it and download again from this page.</p>
				<?php else: ?>
					<a class="btn" href="<?php echo htmlspecialchars($download_url); ?>" aria-disabled="true">Download the app (coming soon)</a>
					<p class="meta">Android APK is not uploaded yet. Place the file at <strong>uploads/pos-app/pos-counter.apk</strong> on the server, then this button will work.</p>
				<?php endif; ?>
				<ol>
					<li>Open this page in <strong>Chrome</strong> (not inside WhatsApp). Tap <strong>Download the app</strong>. If Chrome warns, tap <strong>Download anyway</strong>.</li>
					<li>Open the phone’s <strong>Files</strong> app → <strong>Downloads</strong> → tap <strong>POS-Counter.apk</strong> (do not open it from inside Chrome).</li>
					<li>If the phone asks, allow <strong>Install unknown apps</strong> for Files / Chrome (only once).</li>
					<li>Tap <strong>Install</strong>, then <strong>Open</strong>.</li>
					<li>Log in with the staff email / mobile and password from your manager.</li>
					<li>When asked, allow <strong>Camera</strong> for scanning order QR codes.</li>
				</ol>
			</section>
		</div>

		<div class="pill-wrap">
			<span class="pill"><?php echo htmlspecialchars($share_host !== '' ? $share_host : 'POS install'); ?></span>
		</div>
	</div>
	<script>
	(function () {
		var ua = navigator.userAgent || '';
		var ios = /iPad|iPhone|iPod/.test(ua) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
		var android = /Android/i.test(ua);
		document.body.classList.toggle('is-ios', ios);
		document.body.classList.toggle('is-android', android && !ios);
	})();
	</script>
</body>
</html>
