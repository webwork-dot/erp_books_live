<!DOCTYPE html>
<html lang="en">
<head>
	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title><?php echo isset($title) ? $title . ' | ' : ''; ?>ERP Admin - Multi-Tenant System</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Multi-Tenant School Ecommerce ERP System">
	<meta name="keywords" content="erp, multi-tenant, school, ecommerce, management">
	<meta name="author" content="ERP Team">

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url('assets/template/img/favicon.png'); ?>">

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

	<!-- Vendor Sidebar Color Customization (shared shell) -->
	<link rel="stylesheet" href="<?php echo base_url('assets/css/vendor-sidebar-colors.css'); ?>">

	<!-- Toastr CSS (base + ERP custom) -->
	<link rel="stylesheet" href="<?php echo base_url('assets/template/plugins/toastr/toatr.css'); ?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/css/erp-toastr.css'); ?>">

	<!-- Logo Fix - Responsive Logo Sizing -->
	<link rel="stylesheet" href="<?php echo base_url('assets/css/vendor-logo-fix.css'); ?>">

	<!-- jQuery (must be loaded early for sidebar and other scripts) -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body data-sidebarbg="sidebarbg1" autocomplete="off">
	<script>
	(function () {
		try {
			if (localStorage.getItem('adminSidebarCollapsed') === '1') {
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
					$logo_url = base_url('assets/images/logo.png');
					$logo_fallback = base_url('assets/template/img/logo.svg');
					$logo_white_fallback = base_url('assets/template/img/logo-white.svg');
					?>
					<a href="<?php echo base_url('erp-admin/dashboard'); ?>" class="logo">
						<img src="<?php echo $logo_url; ?>" alt="Logo" onerror="this.src='<?php echo $logo_fallback; ?>'">
					</a>
					<a href="<?php echo base_url('erp-admin/dashboard'); ?>" class="dark-logo">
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
					$header_user_name = isset($current_user['username']) ? $current_user['username'] : 'Admin';
					$header_user_email = isset($current_user['email']) ? $current_user['email'] : '';
					$search_url = base_url('erp-admin/search');
					?>
					<div class="nav user-menu nav-list d-flex align-items-center w-100 header-toolbar">
						<!-- Search -->
						<div class="header-search-wrap d-flex align-items-center flex-grow-1 pe-2 pe-lg-3">
							<form method="get" action="<?php echo $search_url; ?>" class="header-search-form" role="search" id="headerSearchForm" autocomplete="off">
								<span class="header-search-icon" aria-hidden="true">
									<i class="isax isax-search-normal-1"></i>
								</span>
								<input
									type="text"
									name="q"
									id="headerSearchInput"
									class="form-control header-search-input"
									placeholder="Search vendors, users, domains..."
									value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
									aria-label="Global search"
									autocomplete="off"
									spellcheck="false"
								>
								<button type="button" class="header-search-clear" id="headerSearchClear" title="Clear" aria-label="Clear search" hidden>
									<i class="isax isax-close-circle"></i>
								</button>
							</form>
						</div>
						<!-- /Search -->

						<div class="header-actions d-flex align-items-center">
							<!-- User Dropdown -->
							<div class="dropdown profile-dropdown">
								<button type="button" class="profile-dropdown-toggle dropdown-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Account menu">
									<span class="profile-dropdown-avatar">
										<span class="profile-dropdown-avatar-fallback"><i class="isax isax-user"></i></span>
									</span>
									<span class="profile-dropdown-meta d-none d-md-flex">
										<span class="profile-dropdown-name"><?php echo htmlspecialchars($header_user_name); ?></span>
									</span>
									<span class="profile-dropdown-caret" aria-hidden="true"></span>
								</button>
								<div class="dropdown-menu dropdown-menu-end profile-dropdown-menu">
									<div class="profile-dropdown-head">
										<span class="profile-dropdown-avatar profile-dropdown-avatar-lg">
											<span class="profile-dropdown-avatar-fallback"><i class="isax isax-user"></i></span>
										</span>
										<div class="profile-dropdown-head-text">
											<div class="profile-dropdown-head-name"><?php echo htmlspecialchars($header_user_name); ?></div>
											<?php if ($header_user_email !== ''): ?>
												<div class="profile-dropdown-head-email"><?php echo htmlspecialchars($header_user_email); ?></div>
											<?php else: ?>
												<div class="profile-dropdown-head-email">Administrator</div>
											<?php endif; ?>
										</div>
									</div>
									<div class="profile-dropdown-divider"></div>
									<a class="dropdown-item profile-dropdown-item" href="<?php echo base_url('erp-admin/account-settings'); ?>">
										<span class="profile-dropdown-item-icon"><i class="isax isax-profile-circle"></i></span>
										<span>Profile Settings</span>
									</a>
									<a class="dropdown-item profile-dropdown-item" href="<?php echo base_url('erp-admin/reports'); ?>">
										<span class="profile-dropdown-item-icon"><i class="isax isax-document-text"></i></span>
										<span>Reports</span>
									</a>
									<div class="profile-dropdown-divider"></div>
									<a class="dropdown-item profile-dropdown-item profile-dropdown-logout" href="<?php echo base_url('erp-admin/auth/logout'); ?>">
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
					var form = document.getElementById('headerSearchForm');
					var input = document.getElementById('headerSearchInput');
					var clearBtn = document.getElementById('headerSearchClear');
					if (!form || !input) return;

					function syncClear() {
						if (!clearBtn) return;
						clearBtn.hidden = !input.value;
					}

					input.addEventListener('input', syncClear);
					if (clearBtn) {
						clearBtn.addEventListener('click', function () {
							input.value = '';
							syncClear();
							input.focus();
						});
					}
					syncClear();
				})();
				</script>

			</div>
		</div>
		<!-- Topbar End -->
