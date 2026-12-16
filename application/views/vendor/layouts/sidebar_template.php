		<!-- Sidenav Menu Start -->
		<?php
		$this->load->helper('common');
		$this->load->helper('vendor_staff');
		?>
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
					margin-top: 0 !important; /* logo is in-flow below; do not use theme's fixed-logo offset */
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
					margin-left: 0.35rem;
					flex: 0 0 auto;
				}
				#sidebar-two .sidebar-menu .sidebar-count-badge {
					display: inline-flex !important;
					align-items: center;
					justify-content: center;
					min-width: 18px;
					height: 18px;
					padding: 0 5px;
					margin-left: 0.35rem;
					border-radius: 999px;
					font-size: 0.65rem;
					font-weight: 700;
					line-height: 1;
					letter-spacing: 0;
					background: #ef4444 !important;
					color: #ffffff !important;
					flex: 0 0 auto !important;
					width: auto !important;
					box-shadow: none !important;
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li.submenu > a > .sidebar-count-badge {
					margin-left: 0.35rem;
					margin-right: 0;
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li > a .menu-arrow {
					margin-left: auto;
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li.submenu > ul > li > a .sidebar-count-badge {
					margin-left: auto;
				}
				/* Parent dropdown (Orders / Schools) */
				#sidebar-two .sidebar-menu > ul > li > ul > li.submenu > a.subdrop {
					background: rgba(255, 255, 255, 0.1) !important;
					border-left: 0 !important;
					box-shadow: none !important;
				}

				/* Nested links — flat indented list, no dashes/panels */
				#sidebar-two .sidebar-menu > ul > li > ul > li.submenu > ul {
					margin: 0.15rem 0 0.35rem !important;
					padding: 0 !important;
					border: 0 !important;
					background: transparent !important;
					list-style: none !important;
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li.submenu > ul > li {
					margin: 0 !important;
					padding: 0 !important;
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li.submenu > ul > li > a {
					position: relative !important;
					display: flex !important;
					align-items: center !important;
					min-height: 32px !important;
					padding: 0.3rem 0.65rem 0.3rem 2.35rem !important;
					margin: 1px 0 !important;
					border-radius: 8px !important;
					border: 0 !important;
					border-left: 0 !important;
					font-size: 0.82rem !important;
					font-weight: 500 !important;
					line-height: 1.25 !important;
					color: rgba(255, 255, 255, 0.72) !important;
					background: transparent !important;
					box-shadow: none !important;
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li.submenu > ul > li > a::before {
					content: "" !important;
					display: block !important;
					position: absolute !important;
					left: 1.15rem !important;
					top: 50% !important;
					transform: translateY(-50%);
					width: 6px !important;
					height: 6px !important;
					border-radius: 50% !important;
					background: rgba(255, 255, 255, 0.38) !important;
					opacity: 1 !important;
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li.submenu > ul > li > a:hover {
					color: #ffffff !important;
					background: rgba(255, 255, 255, 0.08) !important;
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li.submenu > ul > li > a:hover::before {
					background: #ffffff !important;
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
				#sidebar-two .sidebar-menu > ul > li > ul > li.submenu > ul > li > a.active,
				#sidebar-two .sidebar-menu > ul > li > ul > li.submenu > ul > li.active > a {
					background: rgba(255, 255, 255, 0.18) !important;
					color: #ffffff !important;
					font-weight: 700 !important;
					border-left: 3px solid #ffffff !important;
					box-shadow: none !important;
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li.submenu > ul > li > a.active::before,
				#sidebar-two .sidebar-menu > ul > li > ul > li.submenu > ul > li.active > a::before {
					background: #ffffff !important;
					box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.2);
				}
				#sidebar-two {
					display: flex;
					flex-direction: column;
					height: 100%;
					overflow: hidden;
				}
				/* Theme uses position:fixed for .sidebar-logo which lets menu slide under it.
				   Keep logo in normal flex flow so Dashboard never sits behind it. */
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
				#sidebar-two .sidebar-inner {
					flex: 1 1 auto;
					min-height: 0;
					overflow: hidden;
					display: flex;
					flex-direction: column;
					position: relative;
					z-index: 1;
				}
				#sidebar-two #sidebar-menu {
					flex: 1 1 auto;
					min-height: 0;
					overflow-y: auto;
					overflow-x: hidden;
					scroll-behavior: auto;
					overscroll-behavior: contain;
				}
				#sidebar-two .sidebar-footer {
					flex: 0 0 auto;
				}

				/* Collapsed (mini) sidebar — icons only; content width expands via theme .mini-sidebar */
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
					/* Keep collapsed even if theme adds .expand-menu on hover */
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
						$this->load->helper('common');
						$logo_url = get_simple_vendor_logo_url();
						$favicon_small = (isset($current_vendor['favicon']) && !empty($current_vendor['favicon']) && file_exists(FCPATH . $current_vendor['favicon']))
							? base_url($current_vendor['favicon'])
							: base_url('assets/template/img/favicon.png');
					?>

					<a href="<?= base_url('dashboard'); ?>" class="logo">
						<img
							src="<?= $logo_url; ?>"
							alt="Logo"
							onerror="this.src='<?= base_url('assets/images/logo.png'); ?>'"
						>
					</a>
					<a href="<?= base_url('dashboard'); ?>" class="logo-small" style="display:none;">
						<img
							src="<?= htmlspecialchars($favicon_small); ?>"
							alt="Icon"
							onerror="this.src='<?= base_url('assets/template/img/favicon.png'); ?>'"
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
							<?php
							$current_uri = uri_string();
							$is_schools_section = (strpos($current_uri, 'schools') !== false || strpos($current_uri, 'branches') !== false || strpos($current_uri, 'boards') !== false);

							$schools_parent_active = $is_schools_section ? 'active subdrop' : '';
							$schools_all_active = ($current_uri === 'schools' || $current_uri === 'schools/index') ? 'active' : '';
							$schools_branches_active = strpos($current_uri, 'branches') !== false ? 'active' : '';
							$schools_boards_active = strpos($current_uri, 'schools/boards') !== false ? 'active' : '';
							$schools_classes_active = (strpos($current_uri, 'schools/classes') !== false || strpos($current_uri, 'classes') !== false) ? 'active' : '';
							$schools_grades_active = strpos($current_uri, 'schools/grades') !== false ? 'active' : '';

							$sidebar_new_order_counts = isset($sidebar_new_order_counts) && is_array($sidebar_new_order_counts)
								? $sidebar_new_order_counts
								: (isset($data['sidebar_new_order_counts']) && is_array($data['sidebar_new_order_counts']) ? $data['sidebar_new_order_counts'] : array());

							$enabled_feature_slugs = array();
							if (isset($enabled_features) && is_array($enabled_features)) {
								foreach ($enabled_features as $ef) {
									if (!empty($ef['slug'])) {
										$enabled_feature_slugs[] = strtolower((string) $ef['slug']);
									}
								}
							}

							$typed_order_menus = array(
								array(
									'scope' => 'bookset',
									'label' => 'Bookset Orders',
									'icon' => 'isax-book',
									'slugs' => array('bookset', 'booksets')
								),
								array(
									'scope' => 'uniform',
									'label' => 'Uniform Orders',
									'icon' => 'isax-shopping-bag',
									'slugs' => array('uniforms', 'uniform')
								),
								array(
									'scope' => 'shoe',
									'label' => 'Shoe Orders',
									'icon' => 'isax-shopping-bag',
									'slugs' => array('shoes', 'shoe')
								),
								array(
									'scope' => 'individual',
									'label' => 'Individual Orders',
									'icon' => 'isax-box-1',
									'slugs' => array('individual', 'individual-product', 'individual_product', 'individual-products', 'individual_products', 'stationery', 'textbook', 'textbooks', 'notebook', 'notebooks', 'cloth', 'cloths')
								),
							);

							$visible_typed_order_menus = array();
							foreach ($typed_order_menus as $tom) {
								$matched = empty($enabled_feature_slugs);
								if (!$matched) {
									foreach ($tom['slugs'] as $slug_check) {
										if (in_array($slug_check, $enabled_feature_slugs, true)) {
											$matched = true;
											break;
										}
									}
								}
								if ($matched) {
									$visible_typed_order_menus[] = $tom;
								}
							}
							if (empty($visible_typed_order_menus)) {
								$visible_typed_order_menus = $typed_order_menus;
							}

							if (!function_exists('sidebar_orders_status_active')) {
								function sidebar_orders_status_active($uri, $scope, $status_slug) {
									$typed = 'orders/' . $scope . '/' . $status_slug;
									$untyped = 'orders/' . $status_slug;
									if ($status_slug === 'all') {
										// Only highlight typed "all" on that type's own list — never on bare /orders
										return ($uri === 'orders/' . $scope || $uri === 'orders/' . $scope . '/all') ? 'active' : '';
									}
									if (strpos($uri, $typed) !== false) {
										return 'active';
									}
									// Only mark untyped active when not inside another typed path
									if (strpos($uri, 'orders/') === 0 && preg_match('#^orders/(bookset|uniform|individual|shoe)(/|$)#', $uri)) {
										return '';
									}
									return (strpos($uri, $untyped) !== false) ? 'active' : '';
								}
							}
							?>

							<?php if (vendor_has_module('dashboard')): ?>
							<li class="menu-title"><span>Overview</span></li>
							<li>
								<ul>
									<li>
										<a href="<?php echo base_url('dashboard'); ?>" class="<?php echo (strpos($current_uri, 'dashboard') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-element-3"></i><span>Dashboard</span>
										</a>
									</li>
								</ul>
							</li>
							<?php endif; ?>

							<?php if (vendor_has_module('orders') && !empty($visible_typed_order_menus)): ?>
							<li class="menu-title"><span>Orders</span></li>
							<li>
								<ul>
									<?php
									$sidebar_pos_books_enabled = false;
									if (isset($enabled_features) && is_array($enabled_features)) {
										foreach ($enabled_features as $_ef_sb) {
											$_ef_slug = isset($_ef_sb['slug']) ? strtolower(trim((string) $_ef_sb['slug'])) : '';
											if ($_ef_slug === 'pos-books' || $_ef_slug === 'pos_books') {
												$sidebar_pos_books_enabled = true;
												break;
											}
										}
									}
									$current_delivery_type = strtolower(trim((string) $this->input->get('delivery_type')));
									foreach ($visible_typed_order_menus as $tom):
										$scope = $tom['scope'];
										$base = 'orders/' . $scope;
										$type_pending = isset($sidebar_new_order_counts[$scope]) ? (int) $sidebar_new_order_counts[$scope] : 0;
										$is_typed_view = (bool) preg_match('#^orders/' . preg_quote($scope, '#') . '/view(/|$)#', $current_uri);
										$type_section_active = ((strpos($current_uri, $base) !== false) || $is_typed_view) ? 'active subdrop' : '';
										// Bookset / uniform / shoe / individual all use delivery-channel menus
										// (At Store / Home / Stall / School) so stall staff get At Stall everywhere.
										$status_links = array();
										if ($sidebar_pos_books_enabled && vendor_has_module('orders_store')) {
											$status_links[] = array('delivery_type' => 'store', 'label' => 'At Store', 'path' => $base . '/payment_pending?delivery_type=store');
										}
										if (vendor_has_module('orders_home')) {
											$status_links[] = array('delivery_type' => 'address', 'label' => 'At Home', 'path' => $base . '/pending?delivery_type=address');
										}
										if ($sidebar_pos_books_enabled && vendor_has_module('orders_stall')) {
											$status_links[] = array('delivery_type' => 'stall', 'label' => 'At Stall', 'path' => $base . '/payment_pending?delivery_type=stall');
										}
										if (vendor_has_module('orders_school')) {
											$status_links[] = array('delivery_type' => 'school', 'label' => 'At School', 'path' => $base . '/payment_pending?delivery_type=school');
										}
										if ($sidebar_pos_books_enabled && $scope === 'bookset') {
											$status_links[] = array('delivery_type' => 'deliver_later', 'label' => 'Deliver Later', 'path' => $base . '/all?delivery_type=deliver_later&dl_tab=products');
										}
										if (empty($status_links) && vendor_has_module('orders')) {
											// Fallback classic pipeline when only "Orders (All)" is set and no channel modules apply.
											$status_links = array(
												array('slug' => 'pending', 'label' => 'New Order', 'path' => $base . '/pending', 'badge' => true),
												array('slug' => 'processing', 'label' => 'Processing', 'path' => $base . '/processing'),
												array('slug' => 'ready_for_shipment', 'label' => 'Ready for Shipment', 'path' => $base . '/ready_for_shipment'),
												array('slug' => 'out_for_delivery', 'label' => 'Out for Delivery', 'path' => $base . '/out_for_delivery'),
												array('slug' => 'delivered', 'label' => 'Delivered', 'path' => $base . '/delivered'),
											);
										}
									?>
									<?php if (!empty($status_links)): ?>
									<li class="submenu">
										<a href="javascript:void(0);" class="<?php echo $type_section_active; ?>">
											<i class="isax <?php echo htmlspecialchars($tom['icon']); ?>"></i>
											<span><?php echo htmlspecialchars($tom['label']); ?><?php if ($type_pending > 0): ?> <span class="sidebar-count-badge" title="<?php echo $type_pending; ?> new order(s)"><?php echo $type_pending > 99 ? '99+' : $type_pending; ?></span><?php endif; ?></span>
											<span class="menu-arrow"></span>
										</a>
										<ul>
											<?php foreach ($status_links as $sl):
												if (!empty($sl['delivery_type'])) {
													$link_active = (strpos($current_uri, $base) !== false && $current_delivery_type === $sl['delivery_type']) ? 'active' : '';
												} else {
													$link_active = sidebar_orders_status_active($current_uri, $scope, $sl['slug']);
												}
											?>
											<li>
												<a href="<?php echo base_url($sl['path']); ?>" class="<?php echo $link_active; ?>">
													<?php echo htmlspecialchars($sl['label']); ?>
													<?php if (!empty($sl['badge']) && $type_pending > 0): ?>
														<span class="sidebar-count-badge"><?php echo $type_pending > 99 ? '99+' : $type_pending; ?></span>
													<?php endif; ?>
												</a>
											</li>
											<?php endforeach; ?>
										</ul>
									</li>
									<?php endif; ?>
									<?php endforeach; ?>
								</ul>
							</li>
							<?php endif; ?>

							<?php
							$pos_feature_enabled = false;
							$pos_books_feature_enabled = false;
							$purchase_in_feature_enabled = false;
							if (isset($enabled_features) && is_array($enabled_features)) {
								foreach ($enabled_features as $feature_row) {
									$feature_slug = '';
									if (isset($feature_row['slug'])) {
										$feature_slug = strtolower(trim((string)$feature_row['slug']));
									} elseif (isset($feature_row['feature_slug'])) {
										$feature_slug = strtolower(trim((string)$feature_row['feature_slug']));
									}

									if ($feature_slug === 'pos') {
										$pos_feature_enabled = true;
									}
									if ($feature_slug === 'pos-books' || $feature_slug === 'pos_books') {
										$pos_books_feature_enabled = true;
									}
									if ($feature_slug === 'purchase-in-category' || $feature_slug === 'purchase_in' || $feature_slug === 'purchase-in') {
										$purchase_in_feature_enabled = true;
									}
								}
							}
							$total_products_count = isset($total_products_count) ? $total_products_count : 0;
							$has_features = isset($enabled_features) && !empty($enabled_features);
							$can_products = vendor_has_module('products');
							$can_stock = vendor_has_module('stock_management');
							$show_products = ($can_products || $can_stock) && ($total_products_count > 0 || $has_features);
							$catalog_icon_map = array(
								'bookset' => 'isax-book',
								'booksets' => 'isax-book',
								'stationery' => 'isax-note-2',
								'textbook' => 'isax-book-1',
								'textbooks' => 'isax-book-1',
								'notebook' => 'isax-note',
								'notebooks' => 'isax-note',
								'individual' => 'isax-box-1',
								'individual-product' => 'isax-box-1',
								'individual_product' => 'isax-box-1',
								'individual-products' => 'isax-box-1',
								'uniforms' => 'isax-shopping-bag',
								'cloths' => 'isax-shopping-bag',
								'shoes' => 'isax-shopping-bag',
								'shoe' => 'isax-shopping-bag',
								'stock_management' => 'isax-box-tick',
								'stock-management' => 'isax-box-tick',
								'inventory' => 'isax-box-search'
							);
							?>
							<?php if ($show_products && isset($enabled_features) && !empty($enabled_features)): ?>
							<?php
								$chart_kind_param = isset($_GET['kind']) ? strtolower(trim((string) $_GET['kind'])) : '';
								// master-size-charts contains the substring "size-charts" — check master first and exclude it.
								$on_master_size_charts_page = (strpos($current_uri, 'master-size-charts') !== false || strpos($current_uri, 'master_size_charts') !== false);
								$on_size_charts_page = !$on_master_size_charts_page && (
									strpos($current_uri, 'size-charts') !== false || strpos($current_uri, 'size_charts') !== false
								);

								$individual_parent_slugs = array('individual', 'individual-product', 'individual_product', 'individual-products');
								$individual_child_slugs = array('stationery', 'textbook', 'textbooks', 'notebook', 'notebooks');
								$catalog_skip_slugs = array('pos', 'pos-books', 'pos_books', 'purchase-in-category', 'purchase_in', 'purchase-in');

								$catalog_feature_url = function ($slug) {
									$slug = strtolower(trim((string) $slug));
									if ($slug === 'uniforms' || $slug === 'uniform') {
										return base_url('products/uniforms');
									}
									if ($slug === 'shoes' || $slug === 'shoe') {
										return base_url('products/shoes');
									}
									if ($slug === 'cloths') {
										return base_url('products/cloths');
									}
									if ($slug === 'stationery') {
										return base_url('products/stationery');
									}
									if ($slug === 'textbook' || $slug === 'textbooks') {
										return base_url('products/textbook');
									}
									if ($slug === 'notebook' || $slug === 'notebooks') {
										return base_url('products/notebooks');
									}
									if (in_array($slug, array('individual', 'individual-product', 'individual_product', 'individual-products'), true)) {
										return base_url('products/individual-products');
									}
									return base_url('products/' . $slug);
								};

								// Nest Stationery / Textbook / Notebook under Individual
								$individual_parent_feature = NULL;
								$individual_nested_features = array();
								$sidebar_features = array();
								foreach ($enabled_features as $_feat) {
									$_slug = strtolower(trim((string) $_feat['slug']));
									if (in_array($_slug, $catalog_skip_slugs, true)) {
										continue;
									}
									$is_stock_slug = ($_slug === 'stock_management' || $_slug === 'stock-management' || $_slug === 'inventory');
									if ($is_stock_slug && !$can_stock) {
										continue;
									}
									if (!$is_stock_slug && !$can_products) {
										continue;
									}
									if (in_array($_slug, $individual_child_slugs, true)) {
										$individual_nested_features[] = $_feat;
										continue;
									}
									if (in_array($_slug, $individual_parent_slugs, true)) {
										$individual_parent_feature = $_feat;
									}
									$sidebar_features[] = $_feat;
								}
								// If stationery/textbook/notebook are enabled but Individual is not, still show an Individual group
								if ($individual_parent_feature === NULL && !empty($individual_nested_features)) {
									$individual_parent_feature = array(
										'id' => 0,
										'name' => 'Individual',
										'slug' => 'individual-products',
									);
									$sidebar_features[] = $individual_parent_feature;
								}

								// Preferred child order under Individual
								$individual_child_order = array('stationery' => 1, 'textbook' => 2, 'textbooks' => 2, 'notebook' => 3, 'notebooks' => 3);
								usort($individual_nested_features, function ($a, $b) use ($individual_child_order) {
									$sa = strtolower(trim((string) $a['slug']));
									$sb = strtolower(trim((string) $b['slug']));
									$oa = isset($individual_child_order[$sa]) ? $individual_child_order[$sa] : 99;
									$ob = isset($individual_child_order[$sb]) ? $individual_child_order[$sb] : 99;
									if ($oa === $ob) {
										return strcasecmp((string) $a['name'], (string) $b['name']);
									}
									return $oa - $ob;
								});
							?>
							<?php foreach ($sidebar_features as $feature): ?>
								<?php
								$catalog_skip_slug = strtolower(trim((string)$feature['slug']));
								$is_individual_section = in_array($catalog_skip_slug, $individual_parent_slugs, true);

								$has_subcategories = isset($enabled_subcategories[$feature['id']]) && !empty($enabled_subcategories[$feature['id']]);
								$is_active_parent = (strpos(uri_string(), 'products/' . $feature['slug']) !== false)
									|| ($catalog_skip_slug === 'shoes' && strpos(uri_string(), 'products/shoes') !== false)
									|| ($is_individual_section && (
										strpos(uri_string(), 'products/individual-products') !== false
										|| strpos(uri_string(), 'products/stationery') !== false
										|| strpos(uri_string(), 'products/textbook') !== false
										|| strpos(uri_string(), 'products/notebooks') !== false
										|| strpos(uri_string(), 'products/notebook') !== false
									));
								$feature_icon = isset($catalog_icon_map[$catalog_skip_slug]) ? $catalog_icon_map[$catalog_skip_slug] : 'isax-category';
								$feature_url = $catalog_feature_url($feature['slug']);

								// Shared size-chart tables tagged by product_kind (shoe vs uniform).
								$is_shoe_feature = in_array($catalog_skip_slug, array('shoes', 'shoe'), true);
								$is_uniform_feature = in_array($catalog_skip_slug, array('uniforms', 'uniform', 'cloths'), true);
								$show_size_chart_links = ($is_shoe_feature || $is_uniform_feature);
								$chart_kind = $is_shoe_feature ? 'shoe' : 'uniform';
								if ($is_shoe_feature) {
									$size_chart_label = 'Shoe Size Charts';
									$size_guide_label = 'Shoe Size Guides';
								} elseif ($catalog_skip_slug === 'cloths') {
									$size_chart_label = 'Cloth Size Charts';
									$size_guide_label = 'Cloth Size Guides';
								} else {
									$size_chart_label = 'Uniform Size Charts';
									$size_guide_label = 'Uniform Size Guides';
								}
								$chart_kind_active = ($chart_kind_param === $chart_kind) || ($chart_kind_param === '' && $chart_kind === 'uniform');
								$size_charts_uri_active = ($on_size_charts_page && $chart_kind_active) ? 'active' : '';
								$master_size_charts_uri_active = ($on_master_size_charts_page && $chart_kind_active) ? 'active' : '';

								$section_title = htmlspecialchars($feature['name']);
								$feat_slug_lc = strtolower(trim((string)$feature['slug']));
								$show_stock_transfer = ($can_stock && ($feat_slug_lc === 'stock_management' || $feat_slug_lc === 'stock-management'));
								if ($show_stock_transfer) {
									// Stall staff with one assigned location cannot transfer between warehouses.
									$__st_staff_id = (int) $this->session->userdata('vendor_staff_id');
									if ($__st_staff_id > 0) {
										$__st_wh = $this->session->userdata('vendor_staff_warehouse_ids');
										$__st_wh_n = is_array($__st_wh) ? count(array_filter(array_map('intval', $__st_wh))) : 0;
										if ($__st_wh_n < 2) {
											$show_stock_transfer = false;
										}
									}
								}
								$show_as_individual_group = ($is_individual_section && (!empty($individual_nested_features) || $has_subcategories));
								?>
							<li class="menu-title"><span><?php echo $section_title; ?></span></li>
							<li>
								<ul>
									<?php if ($show_as_individual_group): ?>
										<?php if (!empty($feature['id'])): ?>
										<li>
											<a href="<?php echo $feature_url; ?>" class="<?php echo (strpos(uri_string(), 'products/individual-products') !== false || strpos(uri_string(), 'products/' . $feature['slug']) !== false) && strpos(uri_string(), 'products/stationery') === false && strpos(uri_string(), 'products/textbook') === false && strpos(uri_string(), 'products/notebook') === false ? 'active' : ''; ?>">
												<i class="isax <?php echo htmlspecialchars($feature_icon); ?>"></i><span><?php echo htmlspecialchars($feature['name']); ?></span>
											</a>
										</li>
										<?php endif; ?>
										<?php if ($has_subcategories): ?>
											<?php foreach ($enabled_subcategories[$feature['id']] as $subcat): ?>
												<li>
													<a href="<?php echo base_url('products/' . $feature['slug'] . '/' . $subcat['slug']); ?>" class="<?php echo (strpos(uri_string(), 'products/' . $feature['slug'] . '/' . $subcat['slug']) !== false) ? 'active' : ''; ?>">
														<?php echo htmlspecialchars($subcat['name']); ?>
													</a>
												</li>
											<?php endforeach; ?>
										<?php endif; ?>
										<?php foreach ($individual_nested_features as $nested): ?>
											<?php
												$nested_slug = strtolower(trim((string) $nested['slug']));
												$nested_url = $catalog_feature_url($nested_slug);
												$nested_icon = isset($catalog_icon_map[$nested_slug]) ? $catalog_icon_map[$nested_slug] : 'isax-category';
												$nested_active = (strpos(uri_string(), 'products/' . $nested_slug) !== false)
													|| ($nested_slug === 'textbook' && strpos(uri_string(), 'products/textbook') !== false)
													|| (($nested_slug === 'notebook' || $nested_slug === 'notebooks') && strpos(uri_string(), 'products/notebooks') !== false)
													|| ($nested_slug === 'stationery' && strpos(uri_string(), 'products/stationery') !== false);
											?>
											<li>
												<a href="<?php echo $nested_url; ?>" class="<?php echo $nested_active ? 'active' : ''; ?>">
													<i class="isax <?php echo htmlspecialchars($nested_icon); ?>"></i><span><?php echo htmlspecialchars($nested['name']); ?></span>
												</a>
											</li>
										<?php endforeach; ?>
									<?php elseif ($has_subcategories): ?>
										<li class="submenu">
											<a href="<?php echo $feature_url; ?>" class="<?php echo $is_active_parent ? 'active subdrop' : ''; ?>">
												<i class="isax <?php echo htmlspecialchars($feature_icon); ?>"></i><span><?php echo htmlspecialchars($feature['name']); ?></span>
												<span class="menu-arrow" onclick="event.stopPropagation(); event.preventDefault(); toggleSubmenu(this);" style="cursor: pointer; pointer-events: auto;"></span>
											</a>
											<ul>
												<?php foreach ($enabled_subcategories[$feature['id']] as $subcat): ?>
													<li>
														<a href="<?php echo base_url('products/' . $feature['slug'] . '/' . $subcat['slug']); ?>" class="<?php echo (strpos(uri_string(), 'products/' . $feature['slug'] . '/' . $subcat['slug']) !== false) ? 'active' : ''; ?>">
															<?php echo htmlspecialchars($subcat['name']); ?>
														</a>
													</li>
												<?php endforeach; ?>
											</ul>
										</li>
									<?php else: ?>
										<li>
											<a href="<?php echo $feature_url; ?>" class="<?php echo $is_active_parent ? 'active' : ''; ?>">
												<i class="isax <?php echo htmlspecialchars($feature_icon); ?>"></i><span><?php echo htmlspecialchars($feature['name']); ?></span>
											</a>
										</li>
									<?php endif; ?>

									<?php if ($show_size_chart_links): ?>
										<li>
											<a href="<?php echo base_url('size-charts?kind=' . $chart_kind); ?>" class="<?php echo $size_charts_uri_active; ?>">
												<i class="isax isax-ruler"></i><span><?php echo htmlspecialchars($size_chart_label); ?></span>
											</a>
										</li>
										<li>
											<a href="<?php echo base_url('master-size-charts?kind=' . $chart_kind); ?>" class="<?php echo $master_size_charts_uri_active; ?>">
												<i class="isax isax-image"></i><span><?php echo htmlspecialchars($size_guide_label); ?></span>
											</a>
										</li>
									<?php endif; ?>

									<?php if ($show_stock_transfer): ?>
										<li>
											<a href="<?php echo base_url('products/stock_transfer'); ?>" class="<?php echo (strpos($current_uri, 'products/stock_transfer') !== false) ? 'active' : ''; ?>">
												<i class="isax isax-layer"></i><span>Stock Transfer</span>
											</a>
										</li>
									<?php endif; ?>
								</ul>
							</li>
							<?php endforeach; ?>
							<?php endif; ?>

							<?php if (vendor_has_module('schools')): ?>
							<li class="menu-title"><span>Schools</span></li>
							<li>
								<ul>
									<li class="submenu">
										<a href="javascript:void(0);" class="<?php echo $schools_parent_active; ?>">
											<i class="isax isax-teacher"></i><span>Schools</span>
											<span class="menu-arrow"></span>
										</a>
										<ul>
											<li><a href="<?php echo base_url('schools'); ?>" class="<?php echo $schools_all_active; ?>">All Schools</a></li>
											<li><a href="<?php echo base_url('branches'); ?>" class="<?php echo $schools_branches_active; ?>">Branches</a></li>
											<li><a href="<?php echo base_url('schools/boards'); ?>" class="<?php echo $schools_boards_active; ?>">Boards</a></li>
											<li><a href="<?php echo base_url('classes'); ?>" class="<?php echo $schools_classes_active; ?>">Classes</a></li>
											<li><a href="<?php echo base_url('schools/grades'); ?>" class="<?php echo $schools_grades_active; ?>">Grades</a></li>
										</ul>
									</li>
								</ul>
							</li>
							<?php endif; ?>

							<?php if (vendor_has_module('pos')): ?>
							<?php
								// Staff with POS module always get counter links; page itself still feature-gates.
								$pos_books_counter_active = (strpos($current_uri, 'pos-books') !== false && strpos($current_uri, 'pos-books/sales') === false) ? 'active' : '';
								$pos_books_sales_active = strpos($current_uri, 'pos-books/sales') !== false ? 'active' : '';
							?>
							<li class="menu-title"><span>Sell</span></li>
							<li>
								<ul>
									<li>
										<a href="<?php echo base_url('pos-books'); ?>" class="<?php echo $pos_books_counter_active; ?>">
											<i class="isax isax-card-pos"></i><span>POS Counter</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('pos-books/sales'); ?>" class="<?php echo $pos_books_sales_active; ?>">
											<i class="isax isax-receipt-2"></i><span>POS Sales</span>
										</a>
									</li>
									<?php if ($pos_feature_enabled): ?>
									<li>
										<a href="<?php echo base_url('pos-agents'); ?>" class="<?php echo (strpos($current_uri, 'pos-agents') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-profile-circle"></i><span>POS Agents</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('pos-school-qr'); ?>" class="<?php echo (strpos($current_uri, 'pos-school-qr') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-scanner"></i><span>School UPI QR</span>
										</a>
									</li>
									<?php endif; ?>
								</ul>
							</li>
							<?php endif; ?>

							<?php
								// Warehouses admin menu is separate from Stock Management.
								$can_warehouses_menu = vendor_has_module('warehouses');
								$warehouses_menu_active = (strpos($current_uri, 'warehouses') !== false || strpos($current_uri, 'purchase-in/warehouses') !== false) ? 'active' : '';
							?>
							<?php if ($can_warehouses_menu): ?>
							<li class="menu-title"><span>Warehouses</span></li>
							<li>
								<ul>
									<li>
										<a href="<?php echo base_url('warehouses'); ?>" class="<?php echo $warehouses_menu_active; ?>">
											<i class="isax isax-courthouse"></i><span>Warehouse</span>
										</a>
									</li>
								</ul>
							</li>
							<?php endif; ?>

							<?php if (vendor_has_module('purchase_in') && $purchase_in_feature_enabled): ?>
							<?php
								$pi_vendors_active = strpos($current_uri, 'purchase-in/vendors') !== false ? 'active' : '';
								$pi_companies_active = strpos($current_uri, 'purchase-in/companies') !== false ? 'active' : '';
								$pi_orders_active = strpos($current_uri, 'purchase-in/orders') !== false ? 'active' : '';
								$pi_requirements_active = strpos($current_uri, 'purchase-in/requirements') !== false ? 'active' : '';
								$pi_receipts_active = strpos($current_uri, 'purchase-in/receipts') !== false ? 'active' : '';
								$pi_logs_active = strpos($current_uri, 'purchase-in/logs') !== false ? 'active' : '';
							?>
							<li class="menu-title"><span>Purchase</span></li>
							<li>
								<ul>
									<li>
										<a href="<?php echo base_url('purchase-in/vendors'); ?>" class="<?php echo $pi_vendors_active; ?>">
											<i class="isax isax-user-tag"></i><span>Vendors</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('purchase-in/companies'); ?>" class="<?php echo $pi_companies_active; ?>">
											<i class="isax isax-building"></i><span>Companies</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('purchase-in/orders'); ?>" class="<?php echo $pi_orders_active; ?>">
											<i class="isax isax-clipboard-text"></i><span>Purchase Order</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('purchase-in/requirements'); ?>" class="<?php echo $pi_requirements_active; ?>">
											<i class="isax isax-book"></i><span>School Requirements</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('purchase-in/receipts'); ?>" class="<?php echo $pi_receipts_active; ?>">
											<i class="isax isax-box-tick"></i><span>Purchase Receipt</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('purchase-in/logs'); ?>" class="<?php echo $pi_logs_active; ?>">
											<i class="isax isax-clock"></i><span>Activity Logs</span>
										</a>
									</li>
								</ul>
							</li>
							<?php endif; ?>

							<?php if (vendor_has_module('customers')): ?>
							<li class="menu-title"><span>Customers</span></li>
							<li>
								<ul>
									<li>
										<a href="<?php echo base_url('customers'); ?>" class="<?php echo (strpos($current_uri, 'customers') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-people"></i><span>Customers</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('concerns'); ?>" class="<?php echo (strpos($current_uri, 'concerns') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-messages-2"></i><span>Concerns</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('reviews'); ?>" class="<?php echo (strpos($current_uri, 'reviews') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-star-1"></i><span>Reviews</span>
										</a>
									</li>
								</ul>
							</li>
							<?php endif; ?>

							<?php if (vendor_has_module('reports')): ?>
							<li class="menu-title"><span>Reports</span></li>
							<li>
								<ul>
									<li>
										<a href="<?php echo base_url('reports'); ?>" class="<?php echo (strpos($current_uri, 'reports') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-chart-21"></i><span>Reports</span>
										</a>
									</li>
								</ul>
							</li>
							<?php endif; ?>

							<?php if (vendor_has_module('settings') || vendor_has_module('staff')): ?>
							<li class="menu-title"><span>Settings</span></li>
							<li>
								<ul>
									<?php if (vendor_has_module('settings')): ?>
									<li>
										<a href="<?php echo base_url('site-settings'); ?>" class="<?php echo (strpos($current_uri, 'site-settings') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-setting-2"></i><span>Settings</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('couriers'); ?>" class="<?php echo (strpos($current_uri, 'couriers') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-truck-fast"></i><span>Couriers</span>
										</a>
									</li>
									<?php endif; ?>
									<?php if (vendor_has_module('staff')): ?>
									<li>
										<a href="<?php echo base_url('staff'); ?>" class="<?php echo (strpos($current_uri, 'staff') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-people"></i><span>Staff</span>
										</a>
									</li>
									<?php endif; ?>
								</ul>
							</li>
							<?php endif; ?>
						</ul>
						<script>
						function toggleSubmenu(arrowElement) {
							var $arrow = $(arrowElement);
							var $link = $arrow.parent('a');
							var $submenu = $link.next('ul');
							
							if ($link.hasClass('subdrop')) {
								$link.removeClass('subdrop');
								$submenu.slideUp(250);
							} else {
								$('.sidebar-menu a.subdrop').removeClass('subdrop');
								$('.sidebar-menu li.submenu > a').next('ul').not($submenu).slideUp(200);
								$link.addClass('subdrop');
								$submenu.slideDown(250);
							}
						}

						function getSidebarLeafActive() {
							var menu = document.getElementById('sidebar-menu');
							if (!menu) return null;
							// Prefer the deepest selected item (child page), not the parent section link.
							var nested = menu.querySelectorAll('li.submenu ul a.active');
							if (nested.length) return nested[nested.length - 1];
							var topLevel = menu.querySelectorAll('li:not(.submenu) > a.active');
							if (topLevel.length) return topLevel[topLevel.length - 1];
							return menu.querySelector('a.active');
						}

						function keepSidebarActiveInView() {
							var active = getSidebarLeafActive();
							var scroller = document.getElementById('sidebar-menu');
							if (!active || !scroller) return;

							// Manual scroll only on the sidebar menu — never scrollIntoView (that also moves the page).
							var sRect = scroller.getBoundingClientRect();
							var aRect = active.getBoundingClientRect();
							var current = scroller.scrollTop;
							var relTop = (aRect.top - sRect.top) + current;
							var itemH = aRect.height || 40;
							var viewH = scroller.clientHeight || 0;
							if (viewH <= 0) return;

							var padding = 24;
							var visibleTop = current + padding;
							var visibleBottom = current + viewH - padding;
							var itemBottom = relTop + itemH;

							if (relTop >= visibleTop && itemBottom <= visibleBottom) {
								return; // already properly in view
							}

							var target = relTop - Math.max(padding, Math.floor(viewH * 0.28));
							var maxScroll = Math.max(0, scroller.scrollHeight - viewH);
							if (target < 0) target = 0;
							if (target > maxScroll) target = maxScroll;
							scroller.scrollTop = target;
						}
						
						$(document).ready(function() {
							$('.sidebar-menu li.submenu > a').on('click', function(e) {
								if ($(e.target).hasClass('menu-arrow') || $(e.target).closest('.menu-arrow').length > 0) {
									e.preventDefault();
									e.stopPropagation();
									return false;
								}
							});

							// Expand active branches instantly (no slide jump on load)
							$('.sidebar-menu li.submenu').each(function() {
								var $li = $(this);
								var $parentLink = $li.children('a').first();
								var hasActiveChild = $li.find('ul a.active').length > 0;
								if ($parentLink.hasClass('subdrop') || hasActiveChild) {
									$parentLink.addClass('subdrop');
									// Keep parent highlight only via existing PHP class; do not force extra active for scroll targeting
									$parentLink.next('ul').show();
								} else if ($parentLink.hasClass('active') && !$parentLink.next('ul').length) {
									$parentLink.next('ul').show();
								}
							});

							keepSidebarActiveInView();
							setTimeout(keepSidebarActiveInView, 100);
							setTimeout(keepSidebarActiveInView, 400);
						});
						</script>
					</div>
					<div class="sidebar-footer" style="margin-top: auto; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1);">
                        <ul class="menu-list" style="display: flex; gap: 10px; list-style: none; padding: 0; margin: 0;">
                            <li>
                                <a href="<?php echo base_url('site-settings'); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Settings"><i class="isax isax-setting-2"></i></a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('logout'); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Logout"><i class="isax isax-login-15"></i></a>
                            </li>
                        </ul>
					</div>
				</div>
			</div>
		</div>
		<!-- Sidenav Menu End -->

