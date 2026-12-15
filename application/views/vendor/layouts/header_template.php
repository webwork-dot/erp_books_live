<!DOCTYPE html>
<html lang="en">
<head>
	<!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo isset($title) ? $title . ' | ' : ''; ?><?php echo isset($current_vendor['name']) ? htmlspecialchars($current_vendor['name']) : 'Vendor'; ?> Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Vendor Dashboard">
	<meta name="keywords" content="vendor, dashboard, erp">
	<meta name="author" content="ERP Team">

	<!-- Favicon -->
	<?php 
	$favicon_url = function_exists('get_vendor_favicon_url')
		? get_vendor_favicon_url()
		: ((isset($current_vendor['favicon']) && !empty($current_vendor['favicon']) && file_exists(FCPATH . $current_vendor['favicon']))
			? base_url($current_vendor['favicon'])
			: base_url('assets/template/img/favicon.png'));
	?>
	<link rel="shortcut icon" type="image/x-icon" href="<?php echo htmlspecialchars($favicon_url); ?>">
	<script>window.ERP_VENDOR_FAVICON=<?php echo json_encode($favicon_url); ?>;</script>

	<!-- Apple Touch Icon -->
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo base_url('assets/template/img/apple-touch-icon.png'); ?>">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="<?php echo base_url('assets/template/css/bootstrap.min.css'); ?>">

	<!-- Tabler Icon CSS -->
	<link rel="stylesheet" href="<?php echo base_url('assets/template/plugins/tabler-icons/tabler-icons.min.css'); ?>">

	<!-- Fontawesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Simplebar CSS -->
    <link rel="stylesheet" href="<?php echo base_url('assets/template/plugins/simplebar/simplebar.min.css'); ?>">

	<!-- Select2 CSS (CDN) -->
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
	<!-- Select2 Bootstrap-5 Theme -->
	<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">

	<!-- Iconsax CSS -->
	<link rel="stylesheet" href="<?php echo base_url('assets/template/css/iconsax.css'); ?>">

	<!-- Main CSS -->
	<link rel="stylesheet" href="<?php echo base_url('assets/template/css/style.css'); ?>">

	<!-- Custom Theme CSS (Override template styles) -->
	<link rel="stylesheet" href="<?php echo base_url('assets/css/theme.css'); ?>?v=<?php echo @filemtime(FCPATH . 'assets/css/theme.css') ?: time(); ?>">

	<style>
	.page-back-btn,
	.stock-back-btn {
		width: 32px;
		height: 32px;
		border-radius: 50%;
		border: 1px solid #cbd5e1;
		background: #fff;
		color: #334155;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		text-decoration: none;
		flex-shrink: 0;
		line-height: 1;
		font-size: 0.95rem;
	}
	.page-back-btn:hover,
	.stock-back-btn:hover {
		background: #f8fafc;
		color: #0f172a;
		border-color: #94a3b8;
	}
	</style>
	
	<!-- Vendor Sidebar Color Customization -->
	<link rel="stylesheet" href="<?php echo base_url('assets/css/vendor-sidebar-colors.css'); ?>">
	
	<!-- Toastr CSS (base + ERP custom) -->
	<link rel="stylesheet" href="<?php echo base_url('assets/template/plugins/toastr/toatr.css'); ?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/css/erp-toastr.css'); ?>">
	
	<!-- Vendor Logo Fix - Responsive Logo Sizing -->
	<link rel="stylesheet" href="<?php echo base_url('assets/css/vendor-logo-fix.css'); ?>">
	
	<!-- jQuery (must be loaded early for sidebar and other scripts) -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	
	<?php
	// Handle sidebar color - support both hex codes and predefined themes
	$sidebar_color = isset($current_vendor['sidebar_color']) && !empty($current_vendor['sidebar_color']) ? $current_vendor['sidebar_color'] : 'sidebarbg1';
	$is_hex_color = preg_match('/^#[0-9A-Fa-f]{6}$/', $sidebar_color);
	$body_attr = '';
	$inline_style = '';
	
	if ($is_hex_color) {
		// For hex codes, use a custom data attribute and apply via CSS variables
		$body_attr = 'data-sidebarbg="custom" data-custom-color="' . htmlspecialchars($sidebar_color) . '"';
		
		// Generate darker and lighter shades for theme consistency
		$hex = str_replace('#', '', $sidebar_color);
		$r = hexdec(substr($hex, 0, 2));
		$g = hexdec(substr($hex, 2, 2));
		$b = hexdec(substr($hex, 4, 2));
		
		// Calculate darker shade (reduce brightness by 20%)
		$dark_r = max(0, floor($r * 0.8));
		$dark_g = max(0, floor($g * 0.8));
		$dark_b = max(0, floor($b * 0.8));
		$dark_color = sprintf('#%02x%02x%02x', $dark_r, $dark_g, $dark_b);
		
		// Calculate lighter shade (increase brightness, blend with white)
		$light_r = min(255, floor($r + (255 - $r) * 0.85));
		$light_g = min(255, floor($g + (255 - $g) * 0.85));
		$light_b = min(255, floor($b + (255 - $b) * 0.85));
		$light_color = sprintf('#%02x%02x%02x', $light_r, $light_g, $light_b);

		// Calculate hover color (slightly darker than primary)
		$hover_r = max(0, floor($r * 0.9));
		$hover_g = max(0, floor($g * 0.9));
		$hover_b = max(0, floor($b * 0.9));
		$hover_color = sprintf('#%02x%02x%02x', $hover_r, $hover_g, $hover_b);

		// Calculate transparent color (light tint of the primary color)
		$transparent_r = min(255, floor($r + (255 - $r) * 0.95));
		$transparent_g = min(255, floor($g + (255 - $g) * 0.95));
		$transparent_b = min(255, floor($b + (255 - $b) * 0.95));
		$transparent_color = sprintf('#%02x%02x%02x', $transparent_r, $transparent_g, $transparent_b);

		$inline_style = '<style>
[data-sidebarbg="custom"] {
	--vendor-primary: ' . htmlspecialchars($sidebar_color) . ';
	--vendor-primary-dark: ' . htmlspecialchars($dark_color) . ';
	--vendor-primary-light: ' . htmlspecialchars($light_color) . ';
	--vendor-primary-hover: ' . htmlspecialchars($hover_color) . ';
	--vendor-primary-transparent: ' . htmlspecialchars($transparent_color) . ';
	--vendor-sidebar-bg: ' . htmlspecialchars($sidebar_color) . ';
	--vendor-sidebar-text: #ffffff;
	--vendor-sidebar-hover: rgba(255, 255, 255, 0.12);
	--vendor-sidebar-active: rgba(255, 255, 255, 0.24);
}
[data-sidebarbg="custom"] #two-col-sidebar {
	background-image: none !important;
	background-color: var(--vendor-sidebar-bg) !important;
}
[data-sidebarbg="custom"] #two-col-sidebar::before {
	display: none !important;
}
[data-sidebarbg="custom"] #two-col-sidebar .twocol-mini,
[data-sidebarbg="custom"] #two-col-sidebar .sidebar {
	background: var(--vendor-sidebar-bg) !important;
	background-image: none !important;
}
[data-sidebarbg="custom"] .sidebar .sidebar-menu,
[data-sidebarbg="custom"] .sidebar .sidebar-menu a,
[data-sidebarbg="custom"] .sidebar .sidebar-menu span,
[data-sidebarbg="custom"] .sidebar .sidebar-menu li {
	color: var(--vendor-sidebar-text) !important;
}
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul > li.menu-title,
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul > li.menu-title span {
	color: color-mix(in srgb, var(--vendor-sidebar-text) 40%, transparent) !important;
	opacity: 1 !important;
	font-weight: 600 !important;
}
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul > li > a,
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul > li ul li a {
	color: var(--vendor-sidebar-text) !important;
}
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul > li ul li a:hover,
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul li .submenu > a.subdrop,
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul > li > a:hover {
	background: var(--vendor-sidebar-hover) !important;
	color: var(--vendor-sidebar-text) !important;
}
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul > li ul > li.active a,
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul > li ul li a.active,
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul > li.active > a {
	background: var(--vendor-sidebar-active) !important;
	color: #ffffff !important;
	font-weight: 700 !important;
	border-left: 3px solid #ffffff !important;
	box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.12);
}
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul > li ul li a i,
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul > li ul li a svg,
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul > li > a i,
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul > li > a svg {
	color: var(--vendor-sidebar-text) !important;
}
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul > li > a span,
[data-sidebarbg="custom"] .sidebar .sidebar-menu > ul > li ul li a span {
	color: var(--vendor-sidebar-text) !important;
}
[data-sidebarbg="custom"] .btn-primary {
	background-color: var(--vendor-primary) !important;
	border-color: var(--vendor-primary) !important;
}
[data-sidebarbg="custom"] .btn-primary:hover {
	background-color: var(--vendor-primary-dark) !important;
	border-color: var(--vendor-primary-dark) !important;
}
[data-sidebarbg="custom"] .header .header-action-pos {
	background: var(--vendor-primary) !important;
	border-color: var(--vendor-primary-dark) !important;
	box-shadow: 0 4px 10px color-mix(in srgb, var(--vendor-primary) 28%, transparent) !important;
}
[data-sidebarbg="custom"] .header .header-action-pos:hover {
	background: var(--vendor-primary-dark) !important;
	border-color: var(--vendor-primary-dark) !important;
}
[data-sidebarbg="custom"] .badge-primary,
[data-sidebarbg="custom"] .badge-info {
	background-color: var(--vendor-primary) !important;
}
[data-sidebarbg="custom"] .welcome-banner,
[data-sidebarbg="custom"] [class*="banner"] {
	background: linear-gradient(135deg, var(--vendor-primary) 0%, var(--vendor-primary-dark) 100%) !important;
}
</style>';
	} else {
		// For predefined themes, use the standard data attribute
		$body_attr = 'data-sidebarbg="' . htmlspecialchars($sidebar_color) . '"';
	}
	?>
	<?php echo $inline_style; ?>

</head>

<body <?php echo $body_attr; ?> autocomplete="off">
	<script>
	(function () {
		try {
			if (localStorage.getItem('vendorSidebarCollapsed') === '1') {
				document.body.classList.add('mini-sidebar');
			}
		} catch (e) {}
	})();
	</script>

	<!-- Begin Wrapper -->
	<div class="main-wrapper">		

		<!-- Topbar Start -->
		<div class="header">						
			<div class="main-header">
				
				<!-- Logo -->
				<div class="header-left">
					<?php 
					// Use vendor logo if available, otherwise use default
					$logo_url = (isset($current_vendor['logo']) && !empty($current_vendor['logo']) && file_exists(FCPATH . $current_vendor['logo'])) 
						? base_url($current_vendor['logo']) 
						: base_url('assets/images/logo.png');
					$logo_fallback = base_url('assets/template/img/logo.svg');
					$logo_white_fallback = base_url('assets/template/img/logo-white.svg');
					?>
					<a href="<?php echo base_url('dashboard'); ?>" class="logo">
						<img src="<?php echo $logo_url; ?>" alt="Logo" onerror="this.src='<?php echo $logo_fallback; ?>'">
					</a>
					<a href="<?php echo base_url('dashboard'); ?>" class="dark-logo">
						<img src="<?php echo $logo_url; ?>" alt="Logo" onerror="this.src='<?php echo $logo_white_fallback; ?>'">
					</a>
					<a href="javascript:void(0);" id="toggle_btn" class="vendor-sidebar-toggle" title="Collapse sidebar" aria-label="Collapse sidebar">
						<span class="vendor-sidebar-toggle-ico" aria-hidden="true">
							<svg viewBox="0 0 20 20" width="16" height="16" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path class="vendor-sidebar-toggle-chev" d="M12.5 5L7.5 10l5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</span>
					</a>
				</div>

				<!-- Sidebar Menu Toggle Button -->
				<a id="mobile_btn" class="mobile_btn" href="#sidebar">
					<span class="bar-icon">
						<span></span>
						<span></span>
						<span></span>
					</span>
				</a>

				<div class="header-user">
					<?php
					date_default_timezone_set('Asia/Kolkata');
					$header_vendor_name = isset($current_vendor['name']) ? $current_vendor['name'] : 'Vendor';
					$header_welcome_date = date('D, d M Y');
					$header_welcome_time = date('h:i A');
					$this->load->helper('common');
					$search_url = base_url('search');
					?>
					<div class="nav user-menu nav-list d-flex align-items-center w-100 header-toolbar">
						<!-- Search -->
						<div class="header-search-wrap d-flex align-items-center flex-grow-1 pe-2 pe-lg-3">
							<form method="get" action="<?php echo $search_url; ?>" class="header-search-form" role="search" id="headerSearchForm" data-suggest-url="<?php echo base_url('search/suggest'); ?>" autocomplete="off">
								<span class="header-search-icon" aria-hidden="true">
									<i class="isax isax-search-normal-1"></i>
								</span>
								<input
									type="text"
									name="q"
									id="headerSearchInput"
									class="form-control header-search-input"
									placeholder="Search orders, phone, AWB…"
									value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
									aria-label="Global search"
									aria-autocomplete="list"
									aria-controls="headerSearchDropdown"
									aria-expanded="false"
									autocomplete="off"
									spellcheck="false"
								>
								<button type="button" class="header-search-clear" id="headerSearchClear" title="Clear" aria-label="Clear search" hidden>
									<i class="isax isax-close-circle"></i>
								</button>
								<div class="header-search-dropdown" id="headerSearchDropdown" hidden>
									<div class="header-search-scopes" role="tablist" aria-label="Search type">
										<button type="button" class="header-search-scope is-active" data-scope="all" role="tab" aria-selected="true">All</button>
										<button type="button" class="header-search-scope" data-scope="orders" role="tab" aria-selected="false">Orders</button>
										<button type="button" class="header-search-scope" data-scope="customers" role="tab" aria-selected="false">Customers</button>
										<button type="button" class="header-search-scope" data-scope="schools" role="tab" aria-selected="false">Schools</button>
										<button type="button" class="header-search-scope" data-scope="products" role="tab" aria-selected="false">Products</button>
									</div>
									<div class="header-search-body" id="headerSearchBody">
										<div class="header-search-empty">
											<div class="header-search-empty-title">Quick search</div>
											<div class="header-search-hints">
												<span><i class="isax isax-receipt-item"></i> Order #</span>
												<span><i class="isax isax-call"></i> Phone</span>
												<span><i class="isax isax-truck-fast"></i> AWB / Ship #</span>
												<span><i class="isax isax-user"></i> Customer</span>
											</div>
											<div class="header-search-empty-note">Type at least 2 characters</div>
										</div>
									</div>
									<div class="header-search-footer" id="headerSearchFooter" hidden>
										<button type="submit" class="header-search-footer-btn">
											<span>View all results</span>
											<i class="isax isax-arrow-right-3"></i>
										</button>
									</div>
								</div>
							</form>
						</div>
						<!-- /Search -->

						<div class="header-actions d-flex align-items-center">
							<?php if (!empty($available_periods) && !empty($active_period)): ?>
								<div class="dropdown me-1 me-md-2" id="headerYearSwitcherWrap">
									<button type="button"
										class="btn btn-sm header-year-btn <?php echo !empty($active_period['is_current']) ? 'btn-outline-secondary' : 'btn-warning text-dark'; ?> dropdown-toggle d-inline-flex align-items-center gap-1"
										data-bs-toggle="dropdown" aria-expanded="false"
										title="Switch Accounting Year: <?php echo htmlspecialchars($active_period['label']); ?>"
										aria-label="Accounting year <?php echo htmlspecialchars($active_period['label']); ?>">
										<i class="isax isax-calendar-1" aria-hidden="true"></i>
										<span class="header-year-label"><?php echo htmlspecialchars($active_period['label']); ?></span>
									</button>
									<ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width: 190px;">
										<li class="dropdown-header text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.04em;">Accounting Year</li>
										<?php foreach ($available_periods as $p_opt): ?>
											<?php $is_sel = ($p_opt['period_key'] === $active_period['period_key']); ?>
											<li>
												<form method="post" action="<?php echo base_url('site-settings/switch-year'); ?>" class="m-0">
													<input type="hidden" name="period_key" value="<?php echo htmlspecialchars($p_opt['period_key']); ?>">
													<input type="hidden" name="redirect_url" value="<?php echo htmlspecialchars(current_url() . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '')); ?>">
													<button type="submit" class="dropdown-item d-flex align-items-center justify-content-between <?php echo $is_sel ? 'active' : ''; ?>">
														<span><?php echo htmlspecialchars($p_opt['label']); ?></span>
														<?php if (!empty($p_opt['is_current'])): ?>
															<span class="badge <?php echo $is_sel ? 'bg-light text-primary' : 'bg-success-subtle text-success'; ?> ms-2" style="font-size: 0.65rem;">Current</span>
														<?php endif; ?>
													</button>
												</form>
											</li>
										<?php endforeach; ?>
										<?php if (!empty($rollover_prompt)): ?>
											<li><hr class="dropdown-divider"></li>
											<li>
												<a class="dropdown-item text-primary fw-semibold" href="<?php echo base_url('year-rollover'); ?>">
													<i class="fas fa-sync-alt me-1"></i> Carry Forward Catalog
												</a>
											</li>
										<?php endif; ?>
									</ul>
								</div>
							<?php endif; ?>
							<?php
							$header_pos_books_enabled = false;
							if (isset($enabled_features) && is_array($enabled_features)) {
								foreach ($enabled_features as $feature_row) {
									$feature_slug = '';
									if (isset($feature_row['slug'])) {
										$feature_slug = strtolower(trim((string)$feature_row['slug']));
									} elseif (isset($feature_row['feature_slug'])) {
										$feature_slug = strtolower(trim((string)$feature_row['feature_slug']));
									}
									if ($feature_slug === 'pos-books' || $feature_slug === 'pos_books') {
										$header_pos_books_enabled = true;
										break;
									}
								}
							}
							?>
							<?php
							$this->load->helper('vendor_staff');
							$is_pos_books_page = (strpos((string)uri_string(), 'pos-books') !== false);
							// Staff/owner with POS module; page itself still enforces the pos-books feature.
							$header_show_pos = !$is_pos_books_page && vendor_has_module('pos');
							?>
							<?php if ($header_show_pos): ?>
								<a href="<?php echo base_url('pos-books'); ?>" class="header-action-btn header-action-pos" title="Open POS Counter" aria-label="Open POS Counter">
									<span class="header-action-btn-icon"><i class="isax isax-shop"></i></span>
									<span class="header-action-btn-label">POS</span>
								</a>
							<?php endif; ?>
							<!-- User Dropdown -->
							<?php
							$user_logo = '';
							if (isset($current_vendor['logo']) && !empty($current_vendor['logo']) && file_exists(FCPATH . $current_vendor['logo'])) {
								$user_logo = base_url($current_vendor['logo']);
							}
							$vendor_name = $header_vendor_name;
							$vendor_email = isset($current_vendor['email']) ? $current_vendor['email'] : '';
							$logout_url = base_url('logout');
							$header_staff_id = (int) $this->session->userdata('vendor_staff_id');
							$header_is_staff = $header_staff_id > 0;
							$header_staff_name = trim((string) $this->session->userdata('vendor_staff_name'));
							$header_display_name = $header_is_staff
								? ($header_staff_name !== '' ? $header_staff_name : 'Staff')
								: $vendor_name;
							?>
							<div class="dropdown profile-dropdown">
								<button type="button" class="profile-dropdown-toggle dropdown-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Account menu">
									<span class="profile-dropdown-avatar">
										<?php if (!empty($user_logo)): ?>
											<img src="<?php echo $user_logo; ?>" alt="">
										<?php else: ?>
											<span class="profile-dropdown-avatar-fallback"><i class="isax isax-user"></i></span>
										<?php endif; ?>
									</span>
									<span class="profile-dropdown-meta d-none d-md-flex">
										<span class="profile-dropdown-name"><?php echo htmlspecialchars($header_display_name); ?></span>
										<?php if ($header_is_staff): ?>
											<span class="badge bg-info text-dark ms-1" style="font-size:10px;font-weight:600;">Staff</span>
										<?php endif; ?>
									</span>
									<span class="profile-dropdown-caret" aria-hidden="true"></span>
								</button>
								<div class="dropdown-menu dropdown-menu-end profile-dropdown-menu">
									<div class="profile-dropdown-head">
										<span class="profile-dropdown-avatar profile-dropdown-avatar-lg">
											<?php if (!empty($user_logo)): ?>
												<img src="<?php echo $user_logo; ?>" alt="">
											<?php else: ?>
												<span class="profile-dropdown-avatar-fallback"><i class="isax isax-user"></i></span>
											<?php endif; ?>
										</span>
										<div class="profile-dropdown-head-text">
											<div class="profile-dropdown-head-name">
												<?php echo htmlspecialchars($header_display_name); ?>
												<?php if ($header_is_staff): ?>
													<span class="badge bg-info text-dark ms-1" style="font-size:10px;font-weight:600;">Staff login</span>
												<?php endif; ?>
											</div>
											<?php if ($header_is_staff): ?>
												<div class="profile-dropdown-head-email"><?php echo htmlspecialchars($vendor_name); ?> · Staff</div>
											<?php elseif ($vendor_email !== ''): ?>
												<div class="profile-dropdown-head-email"><?php echo htmlspecialchars($vendor_email); ?></div>
											<?php endif; ?>
										</div>
									</div>
									<div class="profile-dropdown-divider"></div>
									<a class="dropdown-item profile-dropdown-item" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#profileModal">
										<span class="profile-dropdown-item-icon"><i class="isax isax-profile-circle"></i></span>
										<span>Profile Information</span>
									</a>
									<a class="dropdown-item profile-dropdown-item" href="<?php echo base_url('site-settings'); ?>">
										<span class="profile-dropdown-item-icon"><i class="isax isax-setting-2"></i></span>
										<span>Settings</span>
									</a>
									<div class="profile-dropdown-divider"></div>
									<a class="dropdown-item profile-dropdown-item profile-dropdown-logout" href="<?php echo $logout_url; ?>">
										<span class="profile-dropdown-item-icon"><i class="isax isax-logout"></i></span>
										<span>Sign Out</span>
									</a>
								</div>
							</div>

						</div>
					</div>
				</div>
				<script>
				(function () {
					var el = document.getElementById('header-ist-clock');
					if (el) {
						var fmt = new Intl.DateTimeFormat('en-IN', {
							timeZone: 'Asia/Kolkata',
							hour: '2-digit',
							minute: '2-digit',
							hour12: true
						});
						var tick = function () {
							el.textContent = fmt.format(new Date()).replace(/\u202f/g, ' ').toUpperCase();
						};
						tick();
						setInterval(tick, 30000);
					}

					var form = document.getElementById('headerSearchForm');
					var input = document.getElementById('headerSearchInput');
					var dropdown = document.getElementById('headerSearchDropdown');
					var body = document.getElementById('headerSearchBody');
					var footer = document.getElementById('headerSearchFooter');
					var clearBtn = document.getElementById('headerSearchClear');
					if (!form || !input || !dropdown || !body) return;

					var suggestUrl = form.getAttribute('data-suggest-url') || '';
					var scope = 'all';
					var timer = null;
					var reqId = 0;
					var open = false;
					var activeIndex = -1;
					var icons = {
						orders: 'isax-receipt-item',
						customers: 'isax-user',
						schools: 'isax-teacher',
						products: 'isax-book'
					};
					var labels = {
						orders: 'Orders',
						customers: 'Customers',
						schools: 'Schools',
						products: 'Products'
					};

					function setOpen(next) {
						open = !!next;
						dropdown.hidden = !open;
						form.classList.toggle('is-open', open);
						input.setAttribute('aria-expanded', open ? 'true' : 'false');
					}

					function syncClear() {
						if (!clearBtn) return;
						clearBtn.hidden = !input.value;
					}

					function escapeHtml(str) {
						return String(str == null ? '' : str)
							.replace(/&/g, '&amp;')
							.replace(/</g, '&lt;')
							.replace(/>/g, '&gt;')
							.replace(/"/g, '&quot;')
							.replace(/'/g, '&#39;');
					}

					function emptyState(message) {
						return '' +
							'<div class="header-search-empty">' +
								'<div class="header-search-empty-title">Quick search</div>' +
								'<div class="header-search-hints">' +
									'<span><i class="isax isax-receipt-item"></i> Order #</span>' +
									'<span><i class="isax isax-call"></i> Phone</span>' +
									'<span><i class="isax isax-truck-fast"></i> AWB / Ship #</span>' +
									'<span><i class="isax isax-user"></i> Customer</span>' +
								'</div>' +
								'<div class="header-search-empty-note">' + escapeHtml(message || 'Type at least 2 characters') + '</div>' +
							'</div>';
					}

					function renderLoading() {
						body.innerHTML = '<div class="header-search-loading"><span class="header-search-spinner"></span> Searching…</div>';
						if (footer) footer.hidden = true;
						activeIndex = -1;
					}

					function renderResults(data, q) {
						var sections = ['orders', 'customers', 'schools', 'products'];
						var html = '';
						var flat = [];
						sections.forEach(function (key) {
							var items = (data && data[key]) ? data[key] : [];
							if (!items.length) return;
							html += '<div class="header-search-group">';
							html += '<div class="header-search-group-title">' + escapeHtml(labels[key]) + '</div>';
							items.forEach(function (item) {
								var idx = flat.length;
								flat.push(item.url);
								html += '<a class="header-search-item" href="' + escapeHtml(item.url) + '" data-index="' + idx + '" role="option">';
								html += '<span class="header-search-item-icon"><i class="isax ' + icons[key] + '"></i></span>';
								html += '<span class="header-search-item-main">';
								html += '<span class="header-search-item-title">' + escapeHtml(item.title || '') + '</span>';
								if (item.subtitle || item.meta) {
									html += '<span class="header-search-item-sub">' + escapeHtml([item.subtitle, item.meta].filter(Boolean).join(' · ')) + '</span>';
								}
								html += '</span>';
								if (item.status) {
									html += '<span class="header-search-item-badge">' + escapeHtml(item.status) + '</span>';
								}
								html += '</a>';
							});
							html += '</div>';
						});

						if (!html) {
							body.innerHTML = emptyState('No matches for “' + q + '”');
							if (footer) footer.hidden = false;
							activeIndex = -1;
							return;
						}

						body.innerHTML = html;
						if (footer) footer.hidden = false;
						activeIndex = -1;
					}

					function markActive(index) {
						var items = body.querySelectorAll('.header-search-item');
						items.forEach(function (node) { node.classList.remove('is-active'); });
						if (index < 0 || index >= items.length) {
							activeIndex = -1;
							return;
						}
						activeIndex = index;
						items[index].classList.add('is-active');
						items[index].scrollIntoView({ block: 'nearest' });
					}

					function fetchSuggest() {
						var q = input.value.trim();
						syncClear();
						if (q.length < 2) {
							body.innerHTML = emptyState();
							if (footer) footer.hidden = true;
							return;
						}
						if (!suggestUrl) return;
						var myId = ++reqId;
						renderLoading();
						var url = suggestUrl + '?q=' + encodeURIComponent(q) + '&scope=' + encodeURIComponent(scope);
						fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
							.then(function (res) { return res.json(); })
							.then(function (data) {
								if (myId !== reqId) return;
								renderResults(data || {}, q);
							})
							.catch(function () {
								if (myId !== reqId) return;
								body.innerHTML = emptyState('Could not load suggestions');
								if (footer) footer.hidden = false;
							});
					}

					function scheduleFetch() {
						clearTimeout(timer);
						timer = setTimeout(fetchSuggest, 220);
					}

					input.addEventListener('focus', function () {
						setOpen(true);
						if (input.value.trim().length >= 2) fetchSuggest();
						else {
							body.innerHTML = emptyState();
							if (footer) footer.hidden = true;
						}
					});

					input.addEventListener('input', function () {
						setOpen(true);
						scheduleFetch();
					});

					if (clearBtn) {
						clearBtn.addEventListener('click', function () {
							input.value = '';
							syncClear();
							body.innerHTML = emptyState();
							if (footer) footer.hidden = true;
							input.focus();
							setOpen(true);
						});
					}

					form.querySelectorAll('.header-search-scope').forEach(function (btn) {
						btn.addEventListener('click', function () {
							form.querySelectorAll('.header-search-scope').forEach(function (b) {
								b.classList.remove('is-active');
								b.setAttribute('aria-selected', 'false');
							});
							btn.classList.add('is-active');
							btn.setAttribute('aria-selected', 'true');
							scope = btn.getAttribute('data-scope') || 'all';
							setOpen(true);
							fetchSuggest();
						});
					});

					input.addEventListener('keydown', function (e) {
						if (e.key === 'Escape') {
							setOpen(false);
							input.blur();
							return;
						}
						var items = body.querySelectorAll('.header-search-item');
						if (!items.length) return;
						if (e.key === 'ArrowDown') {
							e.preventDefault();
							setOpen(true);
							markActive(activeIndex < items.length - 1 ? activeIndex + 1 : 0);
						} else if (e.key === 'ArrowUp') {
							e.preventDefault();
							setOpen(true);
							markActive(activeIndex > 0 ? activeIndex - 1 : items.length - 1);
						} else if (e.key === 'Enter' && activeIndex >= 0 && items[activeIndex]) {
							e.preventDefault();
							window.location.href = items[activeIndex].getAttribute('href');
						}
					});

					document.addEventListener('click', function (e) {
						if (!form.contains(e.target)) setOpen(false);
					});

					syncClear();
				})();
				</script>

			</div>
		</div>
		<!-- Topbar End -->

