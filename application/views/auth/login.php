<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$branding = (isset($branding) && is_array($branding)) ? $branding : array();
$mode = isset($branding['mode']) ? $branding['mode'] : 'admin';
$brand_name = isset($branding['name']) ? $branding['name'] : 'Web Work';
$tagline = isset($branding['tagline']) ? $branding['tagline'] : 'Sign in to continue';
$logo = isset($branding['logo']) ? $branding['logo'] : base_url('assets/images/logo.png');
$logo_fallback = isset($branding['logo_fallback']) ? $branding['logo_fallback'] : base_url('assets/template/img/logo.svg');
$primary = isset($branding['primary']) ? $branding['primary'] : '#0B1F3A';
$accent = isset($branding['accent']) ? $branding['accent'] : '#C8102E';
$panel_text = isset($branding['panel_text']) ? $branding['panel_text'] : '#F7F4EF';
$form_action = isset($branding['form_action']) ? $branding['form_action'] : 'auth/login';
$page_title = isset($title) ? $title : 'Login';
$is_vendor = ($mode === 'vendor');
$login_redirect = isset($login_redirect) ? (string)$login_redirect : '';
if ($login_redirect === '') {
	$login_redirect = (string)$this->input->get_post('redirect');
}
$login_redirect = ltrim(trim($login_redirect), '/');
$is_pos_login = ($login_redirect !== '' && preg_match('#^pos-app(/|$)#', $login_redirect));
$initials = '';
foreach (preg_split('/\s+/', trim($brand_name)) as $part) {
	if ($part !== '') {
		$initials .= strtoupper(substr($part, 0, 1));
	}
	if (strlen($initials) >= 2) break;
}
if ($initials === '') $initials = 'WW';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, maximum-scale=1">
	<meta name="theme-color" content="<?php echo htmlspecialchars($primary); ?>">
	<title><?php echo htmlspecialchars($is_pos_login ? ($brand_name . ' POS') : $page_title); ?></title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="<?php echo base_url('assets/template/css/iconsax.css'); ?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/template/plugins/toastr/toatr.css'); ?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/css/erp-toastr.css'); ?>">
	<style>
		:root {
			--brand-primary: <?php echo htmlspecialchars($primary); ?>;
			--brand-accent: <?php echo htmlspecialchars($accent); ?>;
			--panel-text: <?php echo htmlspecialchars($panel_text); ?>;
			--ink: #142033;
			--muted: #5b677a;
			--line: #e4e8ef;
			--surface: #ffffff;
			--page: #f3f5f8;
			--danger: #b42318;
			--danger-bg: #fef3f2;
			--ok: #067647;
			--ok-bg: #ecfdf3;
			--radius: 18px;
			--shadow: 0 24px 60px rgba(15, 23, 42, 0.12);
		}

		* { box-sizing: border-box; margin: 0; padding: 0; }

		body {
			min-height: 100vh;
			font-family: 'Inter', 'Segoe UI', Roboto, sans-serif;
			color: var(--ink);
			background: var(--page);
		}

		.login-shell {
			min-height: 100vh;
			display: grid;
			grid-template-columns: 1.05fr 0.95fr;
		}

		.login-brand {
			position: relative;
			overflow: hidden;
			padding: 3rem;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			color: var(--panel-text);
			/* Solid vendor sidebar color (same as dashboard sidebar / btn-primary) */
			background: var(--brand-primary);
		}
		.login-brand::after {
			content: "";
			position: absolute;
			inset: 0;
			background:
				radial-gradient(900px 420px at 0% 0%, color-mix(in srgb, #fff 12%, transparent), transparent 55%),
				radial-gradient(700px 380px at 100% 100%, color-mix(in srgb, #000 18%, transparent), transparent 50%);
			pointer-events: none;
		}

		.login-brand::before {
			content: "";
			position: absolute;
			inset: 0;
			z-index: 0;
			background-image:
				linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
				linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
			background-size: 42px 42px;
			mask-image: linear-gradient(180deg, rgba(0,0,0,0.55), transparent 85%);
			pointer-events: none;
		}
		.login-brand::after {
			z-index: 0;
		}

		.brand-top,
		.brand-main,
		.brand-foot {
			position: relative;
			z-index: 1;
		}

		.brand-mark {
			display: inline-flex;
			align-items: center;
			gap: 0.85rem;
		}

		.brand-logo-wrap {
			width: 64px;
			height: 64px;
			border-radius: 16px;
			background: rgba(255,255,255,0.12);
			border: 1px solid rgba(255,255,255,0.18);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			overflow: hidden;
			backdrop-filter: blur(8px);
		}

		.brand-logo-wrap img {
			max-width: 78%;
			max-height: 78%;
			object-fit: contain;
		}

		.brand-logo-fallback {
			font-family: 'Inter', 'Segoe UI', Roboto, sans-serif;
			font-size: 1.35rem;
			font-weight: 700;
			letter-spacing: -0.03em;
			color: #fff;
		}

		.brand-eyebrow {
			font-size: 0.78rem;
			font-weight: 600;
			letter-spacing: 0.14em;
			text-transform: uppercase;
			opacity: 0.78;
		}

		.brand-main h1 {
			font-family: 'Inter', 'Segoe UI', Roboto, sans-serif;
			font-size: clamp(2.2rem, 4vw, 3.4rem);
			line-height: 1.08;
			letter-spacing: -0.03em;
			max-width: 12ch;
			margin: 1.25rem 0 1rem;
		}

		.brand-main p {
			max-width: 34ch;
			font-size: 1.05rem;
			line-height: 1.6;
			opacity: 0.86;
		}

		.brand-pills {
			display: flex;
			flex-wrap: wrap;
			gap: 0.55rem;
			margin-top: 1.75rem;
		}

		.brand-pill {
			display: inline-flex;
			align-items: center;
			gap: 0.4rem;
			padding: 0.45rem 0.75rem;
			border-radius: 999px;
			background: rgba(255,255,255,0.1);
			border: 1px solid rgba(255,255,255,0.14);
			font-size: 0.82rem;
			font-weight: 500;
		}

		.brand-foot {
			font-size: 0.85rem;
			opacity: 0.7;
		}

		.login-panel {
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 2rem;
			background:
				radial-gradient(700px 280px at 100% 0%, color-mix(in srgb, var(--brand-accent) 10%, transparent), transparent 60%),
				var(--page);
		}

		.login-card {
			width: 100%;
			max-width: 420px;
			background: var(--surface);
			border: 1px solid var(--line);
			border-radius: var(--radius);
			box-shadow: var(--shadow);
			padding: 2rem 2rem 1.75rem;
			animation: rise 0.55s ease both;
		}

		@keyframes rise {
			from { opacity: 0; transform: translateY(14px); }
			to { opacity: 1; transform: translateY(0); }
		}

		.login-card-head {
			margin-bottom: 1.5rem;
		}

		.login-card-head .mobile-brand {
			display: none;
			align-items: center;
			gap: 0.75rem;
			margin-bottom: 1.25rem;
		}

		.mobile-brand .mini-logo {
			width: 44px;
			height: 44px;
			border-radius: 12px;
			background: color-mix(in srgb, var(--brand-primary) 10%, #fff);
			border: 1px solid var(--line);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			overflow: hidden;
		}

		.mobile-brand .mini-logo img {
			max-width: 75%;
			max-height: 75%;
			object-fit: contain;
		}

		.pos-brand-sub {
			font-size: 0.8rem;
			color: var(--muted);
			margin-top: 0.1rem;
		}

		.login-card-head h2 {
			font-family: 'Inter', 'Segoe UI', Roboto, sans-serif;
			font-size: 1.85rem;
			letter-spacing: -0.03em;
			margin-bottom: 0.35rem;
		}

		.login-card-head p {
			color: var(--muted);
			font-size: 0.95rem;
			line-height: 1.5;
		}

		.mode-chip {
			display: inline-flex;
			align-items: center;
			gap: 0.35rem;
			margin-bottom: 0.85rem;
			padding: 0.3rem 0.65rem;
			border-radius: 999px;
			font-size: 0.72rem;
			font-weight: 650;
			letter-spacing: 0.06em;
			text-transform: uppercase;
			background: color-mix(in srgb, var(--brand-primary) 10%, #fff);
			color: var(--brand-primary);
			border: 1px solid color-mix(in srgb, var(--brand-primary) 18%, #fff);
		}

		.alert {
			padding: 0.8rem 0.9rem;
			border-radius: 12px;
			font-size: 0.88rem;
			line-height: 1.45;
			margin-bottom: 1rem;
			border: 1px solid transparent;
		}

		.alert-error {
			background: var(--danger-bg);
			color: var(--danger);
			border-color: #fecdca;
		}

		.alert-success {
			background: var(--ok-bg);
			color: var(--ok);
			border-color: #abeFC6;
		}

		.form-group {
			margin-bottom: 1rem;
		}

		.form-group label {
			display: block;
			margin-bottom: 0.4rem;
			font-size: 0.88rem;
			font-weight: 550;
			color: #334155;
		}

		.input-shell {
			position: relative;
		}

		.input-shell .leading {
			position: absolute;
			left: 0.9rem;
			top: 50%;
			transform: translateY(-50%);
			color: #94a3b8;
			font-size: 16px;
			pointer-events: none;
		}

		.form-control {
			width: 100%;
			height: 48px;
			padding: 0 0.95rem 0 2.55rem;
			border: 1px solid var(--line);
			border-radius: 12px;
			background: #fbfcfe;
			font: inherit;
			font-size: 0.95rem;
			color: var(--ink);
			transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
		}

		.form-control:focus {
			outline: none;
			background: #fff;
			border-color: color-mix(in srgb, var(--brand-primary) 45%, #cbd5e1);
			box-shadow: 0 0 0 4px color-mix(in srgb, var(--brand-primary) 14%, transparent);
		}

		.password-wrapper .form-control {
			padding-right: 2.75rem;
		}

		.password-toggle {
			position: absolute;
			right: 0.75rem;
			top: 50%;
			transform: translateY(-50%);
			border: 0;
			background: transparent;
			color: #94a3b8;
			cursor: pointer;
			padding: 0.25rem;
			display: inline-flex;
		}

		.password-toggle:hover { color: var(--ink); }

		.form-error {
			margin-top: 0.35rem;
			color: var(--danger);
			font-size: 0.8rem;
		}

		.btn-login {
			width: 100%;
			height: 50px;
			margin-top: 0.35rem;
			border: 1px solid var(--brand-primary);
			border-radius: 12px;
			background: var(--brand-primary);
			color: #fff;
			font: inherit;
			font-size: 0.98rem;
			font-weight: 650;
			cursor: pointer;
			box-shadow: 0 10px 24px color-mix(in srgb, var(--brand-primary) 28%, transparent);
			transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease, border-color 0.15s ease;
		}

		.btn-login:hover {
			background: var(--brand-accent);
			border-color: var(--brand-accent);
			transform: translateY(-1px);
		}

		.btn-login:active {
			transform: translateY(0);
		}

		.login-meta {
			margin-top: 1.15rem;
			text-align: center;
			font-size: 0.8rem;
			color: #8b95a7;
		}

		@media (max-width: 960px) {
			.login-shell {
				grid-template-columns: 1fr;
			}
			.login-brand {
				min-height: 240px;
				padding: 1.5rem 1.35rem 1.75rem;
			}
			.brand-main h1 {
				max-width: none;
				font-size: 2rem;
				margin: 0.85rem 0 0.55rem;
			}
			.brand-pills { display: none; }
			.brand-foot { display: none; }
			.login-panel { padding: 1.25rem; }
			.login-card-head .mobile-brand { display: flex; }
		}

		@media (max-width: 480px) {
			.login-card {
				padding: 1.35rem 1.15rem 1.25rem;
				border-radius: 14px;
			}
		}

		/* Fallback when color-mix unsupported */
		@supports not (background: color-mix(in srgb, red 50%, blue)) {
			.login-brand::after { display: none; }
			.btn-login {
				box-shadow: 0 10px 24px rgba(11, 31, 58, 0.25);
			}
		}

		/* —— Staff POS login: flat app screen, no card —— */
		body.login--pos {
			font-family: "Plus Jakarta Sans", Inter, "Segoe UI", sans-serif;
			background: linear-gradient(165deg, var(--brand-primary) 0%, #1a3039 42%, #15252d 100%);
			color: #fff;
		}
		body.login--pos .login-shell {
			grid-template-columns: 1fr;
			min-height: 100vh;
			min-height: 100dvh;
		}
		body.login--pos .login-brand { display: none !important; }
		body.login--pos .login-panel {
			display: flex;
			flex-direction: column;
			align-items: stretch;
			justify-content: flex-start;
			padding: 0;
			background: transparent;
			width: 100%;
			max-width: 420px;
			margin: 0 auto;
			min-height: 100vh;
			min-height: 100dvh;
		}
		body.login--pos .login-card {
			display: flex;
			flex-direction: column;
			flex: 1;
			width: 100%;
			max-width: none;
			margin: 0;
			padding: 0;
			border: 0;
			border-radius: 0;
			box-shadow: none;
			background: transparent;
			animation: none;
		}
		body.login--pos .pos-login-hero {
			padding: calc(2rem + env(safe-area-inset-top, 0px)) 1.5rem 1.75rem;
			text-align: center;
		}
		body.login--pos .pos-login-logo {
			width: 88px;
			height: 88px;
			margin: 0 auto 1rem;
			border-radius: 22px;
			background: #fff;
			padding: 10px;
			display: flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 12px 32px rgba(0, 0, 0, 0.22);
		}
		body.login--pos .pos-login-logo img {
			max-width: 100%;
			max-height: 100%;
			object-fit: contain;
		}
		body.login--pos .pos-login-hero h1 {
			margin: 0 0 0.25rem;
			font-size: 1.55rem;
			font-weight: 800;
			letter-spacing: -0.04em;
			color: #fff;
		}
		body.login--pos .pos-login-hero .pos-login-tag {
			display: inline-flex;
			align-items: center;
			gap: 0.35rem;
			margin: 0.55rem 0 0.65rem;
			padding: 0.32rem 0.75rem;
			border-radius: 999px;
			font-size: 0.7rem;
			font-weight: 700;
			letter-spacing: 0.08em;
			text-transform: uppercase;
			color: #fff;
			background: rgba(255, 255, 255, 0.14);
			border: 1px solid rgba(255, 255, 255, 0.2);
		}
		body.login--pos .pos-login-hero p {
			margin: 0 auto;
			max-width: 16rem;
			font-size: 0.9rem;
			font-weight: 500;
			line-height: 1.4;
			color: rgba(255, 255, 255, 0.72);
		}
		body.login--pos .pos-login-body {
			flex: 1;
			background: #f4f7f8;
			color: var(--ink);
			border-radius: 28px 28px 0 0;
			padding: 1.6rem 1.35rem calc(1.5rem + env(safe-area-inset-bottom, 0px));
			box-shadow: 0 -8px 32px rgba(0, 0, 0, 0.12);
		}
		body.login--pos .login-card-head { display: none; }
		body.login--pos .pos-login-body h2 {
			margin: 0 0 0.25rem;
			font-size: 1.25rem;
			font-weight: 800;
			letter-spacing: -0.03em;
			color: var(--ink);
		}
		body.login--pos .pos-login-body .pos-login-lead {
			margin: 0 0 1.25rem;
			font-size: 0.88rem;
			font-weight: 500;
			color: var(--muted);
		}
		body.login--pos .form-group label {
			font-weight: 600;
			font-size: 0.8rem;
			color: #334155;
		}
		body.login--pos .form-control {
			height: 52px;
			border-radius: 14px;
			font-weight: 500;
			background: #fff;
			border-color: #d8e2e8;
		}
		body.login--pos .form-control:focus {
			border-color: var(--brand-primary);
			box-shadow: 0 0 0 4px color-mix(in srgb, var(--brand-primary) 16%, transparent);
		}
		body.login--pos .btn-login {
			height: 54px;
			margin-top: 0.65rem;
			border-radius: 14px;
			font-weight: 700;
			font-size: 1rem;
			box-shadow: 0 10px 22px color-mix(in srgb, var(--brand-primary) 32%, transparent);
		}
		body.login--pos .btn-login:hover {
			background: color-mix(in srgb, var(--brand-primary) 88%, #000);
			border-color: color-mix(in srgb, var(--brand-primary) 88%, #000);
		}
		body.login--pos .login-meta {
			margin-top: 1.15rem;
			font-size: 0.78rem;
			font-weight: 500;
			color: #8b95a7;
		}
		/* Tablet: the POS login fills the screen in portrait and landscape. */
		@media (min-width: 740px) {
			body.login--pos .login-panel {
				max-width: none;
				width: 100%;
			}
			body.login--pos .pos-login-hero {
				padding-left: 2.5rem;
				padding-right: 2.5rem;
			}
			body.login--pos .pos-login-hero p {
				max-width: 36rem;
			}
			body.login--pos .pos-login-body {
				padding-left: 2.5rem;
				padding-right: 2.5rem;
			}
		}
	</style>
</head>
<body class="<?php echo $is_pos_login ? 'login--pos' : ''; ?>">
	<div class="login-shell">
		<?php if (!$is_pos_login): ?>
		<aside class="login-brand" aria-hidden="false">
			<div class="brand-top">
				<div class="brand-mark">
					<div class="brand-logo-wrap">
						<img
							src="<?php echo htmlspecialchars($logo); ?>"
							alt="<?php echo htmlspecialchars($brand_name); ?>"
							onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';"
						>
						<span class="brand-logo-fallback" style="display:none;"><?php echo htmlspecialchars($initials); ?></span>
					</div>
					<div>
						<div class="brand-eyebrow"><?php echo $is_vendor ? 'Vendor Portal' : 'Platform Admin'; ?></div>
						<div style="font-weight: 650; font-size: 1.05rem; margin-top: 0.15rem;"><?php echo htmlspecialchars($brand_name); ?></div>
					</div>
				</div>
			</div>

			<div class="brand-main">
				<h1><?php echo $is_vendor ? 'Welcome back to your store ops.' : 'Run every school store from one place.'; ?></h1>
				<p><?php echo htmlspecialchars($tagline); ?></p>
				<div class="brand-pills">
					<?php if ($is_vendor): ?>
						<span class="brand-pill"><i class="isax isax-bag-2"></i> Orders</span>
						<span class="brand-pill"><i class="isax isax-box"></i> Inventory</span>
						<span class="brand-pill"><i class="isax isax-shop"></i> POS</span>
					<?php else: ?>
						<span class="brand-pill"><i class="isax isax-building"></i> Multi-tenant</span>
						<span class="brand-pill"><i class="isax isax-profile-2user"></i> Vendors</span>
						<span class="brand-pill"><i class="isax isax-setting-2"></i> Controls</span>
					<?php endif; ?>
				</div>
			</div>

			<div class="brand-foot">
				© <?php echo date('Y'); ?> <?php echo htmlspecialchars($brand_name); ?>
			</div>
		</aside>
		<?php endif; ?>

		<main class="login-panel">
			<div class="login-card">
				<?php if ($is_pos_login): ?>
				<div class="pos-login-hero">
					<div class="pos-login-logo">
						<img src="<?php echo htmlspecialchars($logo); ?>" alt="<?php echo htmlspecialchars($brand_name); ?>" onerror="this.style.display='none'">
					</div>
					<h1><?php echo htmlspecialchars($brand_name); ?></h1>
					<span class="pos-login-tag"><i class="isax isax-mobile"></i> App login</span>
					<p>Staff credentials for scan, sell &amp; collect</p>
				</div>
				<div class="pos-login-body">
					<h2>Sign in</h2>
					<p class="pos-login-lead">App-only staff can use this screen — not the web ERP.</p>
				<?php else: ?>
				<div class="login-card-head">
					<div class="mobile-brand">
						<span class="mini-logo">
							<img src="<?php echo htmlspecialchars($logo); ?>" alt="<?php echo htmlspecialchars($brand_name); ?>" onerror="this.style.display='none'">
						</span>
						<div>
							<strong><?php echo htmlspecialchars($brand_name); ?></strong>
							<div class="pos-brand-sub"><?php echo $is_vendor ? 'Vendor login' : 'Admin login'; ?></div>
						</div>
					</div>
					<span class="mode-chip">
						<i class="isax <?php echo $is_vendor ? 'isax-shop' : 'isax-lock'; ?>"></i>
						<?php echo $is_vendor ? 'Vendor' : 'Admin'; ?>
					</span>
					<h2>Sign in</h2>
					<p><?php echo $is_vendor
						? 'Use your ' . htmlspecialchars($brand_name) . ' credentials to open the dashboard.'
						: 'Sign in with your platform account to manage vendors and settings.'; ?></p>
				</div>
				<?php endif; ?>

				<?php
				$login_toasts = array();
				if (!empty($error)) {
					$login_toasts[] = array('type' => 'error', 'message' => (string)$error);
				}
				if (!empty($success)) {
					$login_toasts[] = array('type' => 'success', 'message' => (string)$success);
				}
				if (!empty($debug_info)) {
					$login_toasts[] = array('type' => 'info', 'message' => (string)$debug_info);
				}
				if (!empty($login_toasts)): ?>
					<script>window.__ERP_FLASH_TOASTS = <?php echo json_encode($login_toasts); ?>;</script>
				<?php endif; ?>

				<?php echo form_open($form_action, array('class' => 'login-form', 'autocomplete' => 'on')); ?>
					<?php if ($is_pos_login): ?>
						<input type="hidden" name="redirect" value="<?php echo htmlspecialchars($login_redirect, ENT_QUOTES, 'UTF-8'); ?>">
					<?php endif; ?>
					<div class="form-group">
						<label for="username">Username</label>
						<div class="input-shell">
							<i class="isax isax-user leading"></i>
							<input
								type="text"
								name="username"
								id="username"
								class="form-control"
								placeholder="Enter username"
								value="<?php echo set_value('username'); ?>"
								required
								autofocus
							>
						</div>
						<?php echo form_error('username', '<div class="form-error">', '</div>'); ?>
					</div>

					<div class="form-group">
						<label for="password">Password</label>
						<div class="input-shell password-wrapper">
							<i class="isax isax-lock leading"></i>
							<input
								type="password"
								name="password"
								id="password"
								class="form-control"
								placeholder="Enter password"
								required
							>
							<button type="button" class="password-toggle" onclick="togglePassword()" aria-label="Show password">
								<i class="isax isax-eye" id="password-eye"></i>
							</button>
						</div>
						<?php echo form_error('password', '<div class="form-error">', '</div>'); ?>
					</div>

					<button type="submit" class="btn-login"><?php echo $is_pos_login ? 'Open POS' : 'Sign In'; ?></button>
				<?php echo form_close(); ?>

				<div class="login-meta">
					<?php if ($is_pos_login): ?>
						POS app · <?php echo htmlspecialchars($brand_name); ?>
						· <a href="<?php echo site_url('pos-app/get'); ?>" style="color:inherit;font-weight:650;">Install steps</a>
					<?php elseif ($is_vendor && !empty($vendor_domain)): ?>
						Signed branding for <strong><?php echo htmlspecialchars($vendor_domain); ?></strong>
					<?php else: ?>
						Secure access · ERP Admin console
					<?php endif; ?>
				</div>
				<?php if ($is_pos_login): ?></div><?php endif; ?>
			</div>
		</main>
	</div>

	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="<?php echo base_url('assets/template/plugins/toastr/toastr.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/js/erp-toastr.js'); ?>"></script>
	<script>
		function togglePassword() {
			var input = document.getElementById('password');
			var eye = document.getElementById('password-eye');
			if (!input || !eye) return;
			if (input.type === 'password') {
				input.type = 'text';
				eye.classList.remove('isax-eye');
				eye.classList.add('isax-eye-slash');
			} else {
				input.type = 'password';
				eye.classList.remove('isax-eye-slash');
				eye.classList.add('isax-eye');
			}
		}
	</script>
	<?php if (!empty($is_pos_login)): ?>
	<script>
	(function () {
		var swUrl = <?php echo json_encode(base_url('pos-app/sw.js')); ?>;
		var authScope = <?php echo json_encode(rtrim(base_url('auth'), '/') . '/'); ?>;
		if ('serviceWorker' in navigator) {
			navigator.serviceWorker.getRegistrations().then(function (regs) {
				regs.forEach(function (reg) {
					var script = (reg.active && reg.active.scriptURL) || (reg.waiting && reg.waiting.scriptURL) || '';
					if (script.indexOf('/pos-app/sw.js') !== -1 && reg.scope.replace(/\/$/, '') === <?php echo json_encode(rtrim(base_url(), '/')); ?>) {
						reg.unregister();
					}
				});
			}).catch(function () {});
			navigator.serviceWorker.register(swUrl, { scope: authScope }).catch(function () {});
		}
		var veil = document.createElement('div');
		veil.id = 'posNetRetry';
		veil.hidden = true;
		veil.innerHTML = '<div class="pos-net-card" role="dialog" aria-modal="true" aria-labelledby="posNetTitle">'
			+ '<h2 id="posNetTitle">No internet</h2>'
			+ '<p>Sign in needs a connection. Check the internet, then retry.</p>'
			+ '<button type="button" id="posNetRetryBtn">Retry</button>'
			+ '</div>';
		document.body.appendChild(veil);
		var style = document.createElement('style');
		style.textContent = '#posNetRetry{position:fixed;inset:0;z-index:5000;display:grid;place-items:center;padding:24px;background:rgba(18,40,63,.42);color:#15202b}'
			+ '#posNetRetry[hidden]{display:none}'
			+ '.pos-net-card{width:min(100%,360px);background:#fff;border-radius:18px;padding:24px 20px;text-align:center;box-shadow:0 8px 28px rgba(18,40,63,.12);font-family:system-ui,sans-serif;color:#15202b}'
			+ '.pos-net-card h2{margin:0 0 8px;font-size:1.2rem;color:#15202b}'
			+ '.pos-net-card p{margin:0 0 16px;color:#5a6673}'
			+ '.pos-net-card button{width:100%;min-height:48px;border:0;border-radius:12px;background:#14548f;color:#fff;font:inherit;font-weight:700}';
		document.head.appendChild(style);
		function showRetry() { veil.hidden = false; }
		function hideRetry() { veil.hidden = true; }
		function retry() {
			if (!navigator.onLine) { showRetry(); return; }
			location.reload();
		}
		var btn = document.getElementById('posNetRetryBtn');
		if (btn) btn.addEventListener('click', retry);
		window.addEventListener('offline', showRetry);
		window.addEventListener('online', hideRetry);
		if (!navigator.onLine) showRetry();
		var form = document.querySelector('form.login-form');
		if (form) {
			form.addEventListener('submit', function (e) {
				if (navigator.onLine) return;
				e.preventDefault();
				showRetry();
			});
		}
		document.addEventListener('click', function (e) {
			var link = e.target && e.target.closest ? e.target.closest('a[href]') : null;
			if (!link || navigator.onLine) return;
			var href = link.getAttribute('href') || '';
			if (!href || href.charAt(0) === '#') return;
			e.preventDefault();
			showRetry();
		}, true);
	})();
	</script>
	<?php endif; ?>
</body>
</html>
