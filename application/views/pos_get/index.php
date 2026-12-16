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
			margin: 0 0 6px;
			font-size: 1.4rem;
			font-weight: 800;
			letter-spacing: -0.02em;
		}
		.card .lead {
			margin: 0 0 16px;
			color: var(--mute);
			font-size: 0.9rem;
			font-weight: 550;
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
			gap: 8px;
			width: 100%;
			min-height: 52px;
			margin-top: 4px;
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
		.ios-toggle {
			width: 100%;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			padding: 16px 18px;
			border: 0;
			border-radius: 18px;
			background: var(--card);
			box-shadow: 0 1px 2px rgba(18, 40, 63, 0.05), 0 8px 24px rgba(18, 40, 63, 0.06);
			font: inherit;
			font-weight: 750;
			font-size: 1.05rem;
			color: var(--ink);
			cursor: pointer;
			text-align: left;
		}
		.ios-toggle .hint {
			font-size: 0.8rem;
			font-weight: 550;
			color: var(--mute);
			display: block;
			margin-top: 2px;
		}
		.ios-toggle .chev {
			flex: none;
			width: 28px; height: 28px;
			border-radius: 999px;
			background: #f1f5f9;
			display: grid;
			place-items: center;
			transition: transform .2s ease;
		}
		.ios-toggle[aria-expanded="true"] .chev { transform: rotate(180deg); }
		.ios-panel {
			display: none;
			margin-top: 12px;
		}
		.ios-panel.is-open { display: block; }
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
			<img src="<?php echo htmlspecialchars($icon); ?>" alt="">
			<div>
				<h1><?php echo htmlspecialchars($app_name); ?></h1>
				<p><?php echo htmlspecialchars($tagline); ?></p>
				<?php if ($apk_version !== ''): ?>
					<span class="ver-chip">v<?php echo htmlspecialchars($apk_version); ?><?php echo $apk_updated !== '' ? ' · ' . htmlspecialchars($apk_updated) : ''; ?></span>
				<?php endif; ?>
			</div>
		</header>

		<section class="card is-android" id="posGetAndroid">
			<h2>Android</h2>
			<p class="lead">Install the <strong>Webwork</strong> app. After login, your shop database, logo, and colours load automatically.</p>

			<?php if ($apk_ready): ?>
				<a class="btn" id="posApkDownload" href="<?php echo htmlspecialchars($download_url); ?>">
					Download the app<?php echo $apk_size !== '' ? ' (' . htmlspecialchars($apk_size) . ')' : ''; ?>
				</a>
				<p class="meta">
					<?php if ($apk_version !== ''): ?><strong>Version <?php echo htmlspecialchars($apk_version); ?></strong> · <?php endif; ?>
					Updated <?php echo htmlspecialchars($apk_updated !== '' ? $apk_updated : '—'); ?>
					· the downloaded file must be about <strong><?php echo htmlspecialchars($apk_size !== '' ? $apk_size : '1.5 MB'); ?></strong>.
					If it is only a few KB, delete it and download again from this page.
				</p>
				<?php if ($apk_notes !== ''): ?>
					<p class="notes"><?php echo htmlspecialchars($apk_notes); ?></p>
				<?php endif; ?>
			<?php else: ?>
				<a class="btn" href="<?php echo htmlspecialchars($download_url); ?>">Download the app</a>
				<p class="warn">APK file is missing on the server. Upload <strong>uploads/pos-app/pos-counter.apk</strong> and bump <strong>version.json</strong>.</p>
			<?php endif; ?>

			<?php if (!empty($apk_changelog)): ?>
				<ul class="changelog" aria-label="Recent updates">
					<?php foreach (array_slice($apk_changelog, 0, 4) as $row): ?>
						<?php
							$cv = isset($row['version']) ? (string)$row['version'] : '';
							$cd = isset($row['date']) ? (string)$row['date'] : '';
							$ct = isset($row['text']) ? (string)$row['text'] : '';
							if ($ct === '') continue;
						?>
						<li>
							<?php if ($cv !== '' || $cd !== ''): ?>
								<b><?php echo htmlspecialchars(trim($cv . ($cd !== '' ? ' · ' . $cd : ''))); ?></b><br>
							<?php endif; ?>
							<?php echo htmlspecialchars($ct); ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<ol>
				<li>Open this page in <strong>Chrome</strong> (not inside WhatsApp). Tap <strong>Download the app</strong>. If Chrome warns, tap <strong>Download anyway</strong>.</li>
				<li>Open the phone’s <strong>Files</strong> app → <strong>Downloads</strong> → tap <strong>POS-Counter.apk</strong> / <strong>Webwork</strong> (do not open it from inside Chrome).</li>
				<li>If asked, allow <strong>Install unknown apps</strong> for Files (only once), then tap <strong>Install</strong> → <strong>Open</strong>.</li>
				<li>The app opens <strong>Webwork</strong> login. Sign in with the staff email / mobile and password from your manager.</li>
				<li>After login, your shop name, logo, and orders appear (Kirti, Ganesh, etc. — whichever account you use).</li>
				<li>Allow <strong>Camera</strong> when asked so you can scan order QR codes.</li>
			</ol>
			<a class="btn btn-ghost" href="<?php echo htmlspecialchars($open_url); ?>">Already installed? Open Webwork login</a>
		</section>

		<button type="button" class="ios-toggle" id="posIosToggle" aria-expanded="false" aria-controls="posGetIos">
			<span>
				Using iPhone?
				<span class="hint">Tap to show Add to Home Screen steps</span>
			</span>
			<span class="chev" aria-hidden="true">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="m6 9 6 6 6-6"/></svg>
			</span>
		</button>

		<div class="ios-panel" id="posGetIos" hidden>
			<section class="card is-ios" style="margin-top:0;">
				<h2>iPhone</h2>
				<p class="lead">No APK on iPhone — add <strong>Webwork</strong> to your Home Screen, then log in.</p>
				<ol>
					<li>Open <span class="share-code"><?php echo htmlspecialchars($master_host); ?>/pos-app</span> in <strong>Safari</strong> (not Chrome, not inside WhatsApp).</li>
					<li>If asked to log in, sign in with your staff account first (or Add to Home Screen from the login / app screen).</li>
					<li>Tap the <strong>Share</strong> button (square with an arrow, at the bottom).</li>
					<li>Scroll and tap <strong>Add to Home Screen</strong>, then <strong>Add</strong> (name it <strong>Webwork</strong> if asked).</li>
					<li>Open <strong>Webwork</strong> from the home screen — your shop branding loads after login.</li>
					<li>Allow <strong>Camera</strong> when asked for scanning QR codes.</li>
				</ol>
				<a class="btn" href="<?php echo htmlspecialchars($open_url); ?>">Open Webwork login</a>
				<p class="meta">Always open from the home screen icon — not from Safari or WhatsApp — so it works as a full app.</p>
			</section>
		</div>

		<div class="pill-wrap">
			<span class="pill"><?php echo htmlspecialchars($host_display); ?><?php echo $apk_version !== '' ? ' · v' . htmlspecialchars($apk_version) : ''; ?></span>
		</div>
	</div>
	<script>
	(function () {
		var btn = document.getElementById('posIosToggle');
		var panel = document.getElementById('posGetIos');
		if (btn && panel) {
			btn.addEventListener('click', function () {
				var open = btn.getAttribute('aria-expanded') === 'true';
				btn.setAttribute('aria-expanded', open ? 'false' : 'true');
				panel.hidden = open;
				panel.classList.toggle('is-open', !open);
			});
			/* Auto-open iPhone steps on iOS devices */
			var ua = navigator.userAgent || '';
			var ios = /iPad|iPhone|iPod/.test(ua) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
			if (ios) {
				btn.click();
				panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		}
		try {
			localStorage.setItem('pos_store_host', <?php echo json_encode($host_display); ?>);
		} catch (e) {}
	})();
	</script>
</body>
</html>
