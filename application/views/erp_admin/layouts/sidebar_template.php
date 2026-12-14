		<!-- Sidenav Menu Start -->
		<div class="two-col-sidebar" id="two-col-sidebar">
			<div class="sidebar" id="sidebar-two">

				<style>
				/* Sidebar section titles */
				#sidebar-two .sidebar-menu .menu-title,
				#sidebar-two .sidebar-menu .menu-title span {
					font-size: 0.68rem !important;
					font-weight: 600 !important;
					letter-spacing: 0.06em;
					text-transform: uppercase;
					color: rgba(255,255,255,0.38) !important;
					opacity: 1 !important;
				}
				#sidebar-two .sidebar-menu {
					padding: 8px 6px 0 !important;
					margin-top: 0 !important;
				}
				#sidebar-two .sidebar-menu .menu-title {
					margin: 0.75rem 0 0.25rem;
					padding: 0 0.45rem;
				}
				#sidebar-two .sidebar-menu .menu-title:first-child { margin-top: 0.15rem; }
				#sidebar-two .sidebar-menu li a span { text-transform: none; }
				#sidebar-two .sidebar-menu > ul > li {
					margin-bottom: 10px !important;
				}
				#sidebar-two .sidebar-menu > ul > li > ul {
					margin-bottom: 8px !important;
					padding-bottom: 4px !important;
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li {
					margin-bottom: 2px !important;
				}

				/* Stable icon column + tighter left spacing */
				#sidebar-two .sidebar-menu > ul > li > ul > li > a {
					display: flex !important;
					align-items: center;
					gap: 0.5rem;
					min-height: 38px;
					padding: 0.4rem 0.5rem !important;
					border-radius: 8px;
					margin: 0 !important;
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li > a > i.isax {
					flex: 0 0 1.1rem;
					width: 1.1rem;
					height: 1.1rem;
					font-size: 1rem;
					line-height: 1.1rem;
					display: inline-flex;
					align-items: center;
					justify-content: center;
					opacity: 0.92;
					margin: 0 !important;
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li > a > span:not(.menu-arrow):not(.sidebar-count-badge):not(.sidebar-count-dot) {
					flex: 1 1 auto;
					min-width: 0;
					line-height: 1.25;
					font-weight: 550;
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li > a .menu-arrow {
					margin-left: auto;
					flex: 0 0 auto;
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li > a.active,
				#sidebar-two .sidebar-menu > ul > li > ul > li.active > a,
				#sidebar-two .sidebar-menu > ul > li > ul li a.active,
				#sidebar-two .sidebar-menu > ul > li.active > a {
					font-weight: 700 !important;
					background: rgba(255, 255, 255, 0.22) !important;
					color: #ffffff !important;
					border-left: 3px solid #ffffff !important;
					box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.12);
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li > a.active > i.isax,
				#sidebar-two .sidebar-menu > ul > li > ul > li.active > a > i.isax,
				#sidebar-two .sidebar-menu > ul > li > ul li a.active > i.isax,
				#sidebar-two .sidebar-menu > ul > li.active > a > i.isax,
				#sidebar-two .sidebar-menu > ul > li > ul > li > a.active > span,
				#sidebar-two .sidebar-menu > ul > li > ul > li.active > a > span,
				#sidebar-two .sidebar-menu > ul > li > ul li a.active > span,
				#sidebar-two .sidebar-menu > ul > li.active > a > span {
					color: #ffffff !important;
					opacity: 1 !important;
				}
				#sidebar-two {
					display: flex;
					flex-direction: column;
					height: 100%;
					overflow: hidden;
				}
				#sidebar-two .sidebar-logo {
					position: relative !important;
					top: auto !important;
					left: auto !important;
					right: auto !important;
					bottom: auto !important;
					flex: 0 0 auto;
					width: 100% !important;
					height: 56px !important;
					max-height: 56px !important;
					min-height: 56px !important;
					overflow: hidden !important;
					z-index: 3;
					background: #fff;
				}
				#sidebar-two .sidebar-logo .logo,
				#sidebar-two .sidebar-logo .logo img {
					max-height: 40px !important;
					width: auto !important;
					height: auto !important;
					object-fit: contain !important;
				}
				#sidebar-two .sidebar-search {
					flex: 0 0 auto;
					position: relative;
					z-index: 1;
				}
				/* Theme offsets [data-simplebar] by 56px for a fixed logo — cancel that
				   since logo is already in normal document flow. */
				#sidebar-two .sidebar-inner,
				#sidebar-two [data-simplebar],
				#sidebar-two .slimScrollDiv {
					top: 0 !important;
					height: auto !important;
					flex: 1 1 auto;
					min-height: 0;
					overflow: hidden;
					display: flex;
					flex-direction: column;
					position: relative !important;
					z-index: 1;
					width: 100%;
				}
				#sidebar-two #sidebar-menu {
					flex: 1 1 auto;
					min-height: 0;
					margin-top: 0 !important;
					overflow-y: auto;
					overflow-x: hidden;
					scroll-behavior: auto;
					overscroll-behavior: contain;
					justify-content: flex-start !important;
					height: auto !important;
				}
				#sidebar-two .sidebar-footer {
					flex: 0 0 auto;
					margin-top: auto;
				}

				/* Collapsed (mini) sidebar — icons only */
				@media (min-width: 992px) {
					.mini-sidebar #sidebar-two .sidebar-search {
						display: none !important;
					}
					.mini-sidebar #sidebar-two .sidebar-menu .menu-title {
						display: none !important;
					}
					.mini-sidebar #sidebar-two .sidebar-menu > ul > li > ul > li > a {
						justify-content: center !important;
						padding: 0.45rem 0.25rem !important;
						gap: 0 !important;
					}
					.mini-sidebar #sidebar-two .sidebar-menu > ul > li > ul > li > a > span:not(.menu-arrow),
					.mini-sidebar #sidebar-two .sidebar-menu > ul > li > ul > li > a .menu-arrow {
						display: none !important;
					}
					.mini-sidebar #sidebar-two .sidebar-menu > ul > li > ul > li.submenu > ul {
						display: none !important;
					}
					.mini-sidebar #sidebar-two .sidebar-menu > ul > li > ul > li > a.active,
					.mini-sidebar #sidebar-two .sidebar-menu > ul > li > ul > li.active > a {
						border-left-width: 0 !important;
					}
					.mini-sidebar #sidebar-two .sidebar-logo .logo {
						display: none !important;
					}
					.mini-sidebar #sidebar-two .sidebar-logo .logo-small {
						display: flex !important;
						align-items: center;
						justify-content: center;
						width: 100%;
						height: 100%;
					}
					.mini-sidebar #sidebar-two .sidebar-logo .logo-small img {
						width: 28px !important;
						height: 28px !important;
						max-width: 28px !important;
						max-height: 28px !important;
						object-fit: contain !important;
						border-radius: 6px;
					}
					.mini-sidebar.expand-menu .two-col-sidebar,
					.mini-sidebar.expand-menu #two-col-sidebar {
						width: 72px !important;
					}
					.mini-sidebar.expand-menu .two-col-sidebar .sidebar,
					.mini-sidebar.expand-menu #sidebar-two {
						width: 72px !important;
						left: 0 !important;
					}
					.mini-sidebar.expand-menu .header {
						left: 72px !important;
					}
					.mini-sidebar.expand-menu .page-wrapper {
						margin-left: 72px !important;
					}
					.mini-sidebar.expand-menu #sidebar-two .sidebar-search,
					.mini-sidebar.expand-menu #sidebar-two .sidebar-menu .menu-title,
					.mini-sidebar.expand-menu #sidebar-two .sidebar-menu > ul > li > ul > li > a > span:not(.menu-arrow),
					.mini-sidebar.expand-menu #sidebar-two .sidebar-menu > ul > li > ul > li > a .menu-arrow,
					.mini-sidebar.expand-menu #sidebar-two .sidebar-menu > ul > li > ul > li.submenu > ul,
					.mini-sidebar.expand-menu #sidebar-two .sidebar-logo .logo {
						display: none !important;
					}
					.mini-sidebar.expand-menu #sidebar-two .sidebar-logo .logo-small {
						display: flex !important;
					}
					.mini-sidebar.expand-menu #sidebar-two .sidebar-menu > ul > li > ul > li > a {
						justify-content: center !important;
						padding: 0.45rem 0.25rem !important;
						gap: 0 !important;
					}
				}
				</style>

				<!-- Start Logo -->
				<div class="sidebar-logo">
					<?php
					$logo_url = base_url('assets/images/logo.png');
					$favicon_small = base_url('assets/template/img/favicon.png');
					?>
					<a href="<?php echo base_url('erp-admin/dashboard'); ?>" class="logo">
						<img
							src="<?php echo $logo_url; ?>"
							alt="Logo"
							onerror="this.src='<?php echo base_url('assets/images/logo.png'); ?>'"
						>
					</a>
					<a href="<?php echo base_url('erp-admin/dashboard'); ?>" class="logo-small" style="display:none;">
						<img
							src="<?php echo htmlspecialchars($favicon_small); ?>"
							alt="Icon"
							onerror="this.src='<?php echo base_url('assets/template/img/favicon.png'); ?>'"
						>
					</a>
				</div>
				<!-- End Logo -->

				<!-- Search -->
				<div class="sidebar-search">
					<div class="input-icon-end position-relative">
						<input type="text" class="form-control" placeholder="Search">
						<span class="input-icon-addon">
							<i class="isax isax-search-normal"></i>
						</span>
					</div>
				</div>
				<!-- /Search -->

				<!--- Sidenav Menu -->
				<div class="sidebar-inner" id="sidebarInner">
					<div id="sidebar-menu" class="sidebar-menu">
						<ul>
							<li class="menu-title"><span>Main</span></li>
							<li>
								<ul>
									<li>
										<a href="<?php echo base_url('erp-admin/dashboard'); ?>" class="<?php echo (uri_string() == 'erp-admin/dashboard' || uri_string() == 'erp-admin') ? 'active' : ''; ?>">
											<i class="isax isax-element-45"></i><span>Dashboard</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('erp-admin/vendors'); ?>" class="<?php echo (strpos(uri_string(), 'erp-admin/vendors') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-shapes5"></i><span>Vendors</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('erp-admin/features'); ?>" class="<?php echo (strpos(uri_string(), 'erp-admin/features') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-category-25"></i><span>Features</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('erp-admin/notification-templates'); ?>" class="<?php echo (strpos(uri_string(), 'erp-admin/notification-templates') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-message-programming"></i><span>Notification Types</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('erp-admin/users'); ?>" class="<?php echo (strpos(uri_string(), 'erp-admin/users') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-profile-2user5"></i><span>Users</span>
										</a>
									</li>
								</ul>
							</li>
						</ul>
						<div class="sidebar-footer">
							<ul class="menu-list">
								<li>
									<a href="<?php echo base_url('erp-admin/account-settings'); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Settings"><i class="isax isax-setting-25"></i></a>
								</li>
								<li>
									<a href="<?php echo base_url('erp-admin/auth/logout'); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Logout"><i class="isax isax-login-15"></i></a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Sidenav Menu End -->
