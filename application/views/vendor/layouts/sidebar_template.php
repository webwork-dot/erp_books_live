		<!-- Sidenav Menu Start -->
		<?php $this->load->helper('common'); ?>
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
				#sidebar-two .sidebar-menu > ul > li > ul > li > a > span:not(.menu-arrow) {
					flex: 1 1 auto;
					min-width: 0;
					line-height: 1.25;
					font-weight: 550;
				}
				#sidebar-two .sidebar-menu > ul > li > ul > li > a .menu-arrow {
					margin-left: auto;
					flex: 0 0 auto;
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
							$is_orders_section = (strpos($current_uri, 'orders') !== false || (isset($current_page) && in_array($current_page, ['Orders', 'Order Details'])));
							$is_schools_section = (strpos($current_uri, 'schools') !== false || strpos($current_uri, 'branches') !== false || strpos($current_uri, 'boards') !== false);

							$orders_parent_active = $is_orders_section ? 'active subdrop' : '';
							$orders_all_active = ($current_uri === 'orders' || $current_uri === 'orders/index') ? 'active' : '';
							$orders_pending_active = strpos($current_uri, 'orders/pending') !== false ? 'active' : '';
							$orders_processing_active = strpos($current_uri, 'orders/processing') !== false ? 'active' : '';
							$orders_ready_active = strpos($current_uri, 'orders/ready_for_shipment') !== false ? 'active' : '';
							$orders_ofd_active = strpos($current_uri, 'orders/out_for_delivery') !== false ? 'active' : '';
							$orders_delivered_active = strpos($current_uri, 'orders/delivered') !== false ? 'active' : '';
							$orders_return_active = strpos($current_uri, 'orders/return') !== false ? 'active' : '';
							$orders_cancelled_active = strpos($current_uri, 'orders/cancelled-orders') !== false ? 'active' : '';
							$orders_failed_payment_active = strpos($current_uri, 'orders/failed-payment') !== false ? 'active' : '';

							$schools_parent_active = $is_schools_section ? 'active subdrop' : '';
							$schools_all_active = ($current_uri === 'schools' || $current_uri === 'schools/index') ? 'active' : '';
							$schools_branches_active = strpos($current_uri, 'branches') !== false ? 'active' : '';
							$schools_boards_active = strpos($current_uri, 'schools/boards') !== false ? 'active' : '';
							$schools_classes_active = (strpos($current_uri, 'schools/classes') !== false || strpos($current_uri, 'classes') !== false) ? 'active' : '';
							?>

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

							<li class="menu-title"><span>Orders</span></li>
							<li>
								<ul>
									<li class="submenu">
										<a href="javascript:void(0);" class="<?php echo $orders_parent_active; ?>">
											<i class="isax isax-bag-2"></i><span>Orders</span>
											<span class="menu-arrow"></span>
										</a>
										<ul>
											<li><a href="<?php echo base_url('orders'); ?>" class="<?php echo $orders_all_active; ?>">All Orders</a></li>
											<li><a href="<?php echo base_url('orders/pending'); ?>" class="<?php echo $orders_pending_active; ?>">New Order</a></li>
											<li><a href="<?php echo base_url('orders/processing'); ?>" class="<?php echo $orders_processing_active; ?>">Processing</a></li>
											<li><a href="<?php echo base_url('orders/ready_for_shipment'); ?>" class="<?php echo $orders_ready_active; ?>">Ready for Shipment</a></li>
											<li><a href="<?php echo base_url('orders/out_for_delivery'); ?>" class="<?php echo $orders_ofd_active; ?>">Out for Delivery</a></li>
											<li><a href="<?php echo base_url('orders/delivered'); ?>" class="<?php echo $orders_delivered_active; ?>">Delivered</a></li>
											<li><a href="<?php echo base_url('orders/return'); ?>" class="<?php echo $orders_return_active; ?>">Return / Refund</a></li>
											<li><a href="<?php echo base_url('orders/cancelled-orders'); ?>" class="<?php echo $orders_cancelled_active; ?>">Cancelled</a></li>
											<li><a href="<?php echo base_url('orders/failed-payment'); ?>" class="<?php echo $orders_failed_payment_active; ?>">Failed Payment</a></li>
										</ul>
									</li>
								</ul>
							</li>

							<li class="menu-title"><span>Customer & Support</span></li>
							<li>
								<ul>
									<li>
										<a href="<?php echo base_url('customers'); ?>" class="<?php echo (strpos($current_uri, 'customers') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-people"></i><span>Customers</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('concerns'); ?>" class="<?php echo (strpos($current_uri, 'concerns') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-messages-2"></i><span>Customer Concerns</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('reviews'); ?>" class="<?php echo (strpos($current_uri, 'reviews') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-star-1"></i><span>Product Reviews</span>
										</a>
									</li>
								</ul>
							</li>

							<li class="menu-title"><span>Operations</span></li>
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
										</ul>
									</li>
									<li>
										<a href="<?php echo base_url('couriers'); ?>" class="<?php echo (strpos($current_uri, 'couriers') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-truck-fast"></i><span>Couriers</span>
										</a>
									</li>
								</ul>
							</li>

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
							?>
							<?php if ($pos_feature_enabled): ?>
							<li class="menu-title"><span>POS</span></li>
							<li>
								<ul>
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
								</ul>
							</li>
							<?php endif; ?>
							<?php if ($pos_books_feature_enabled): ?>
							<?php
								$pos_books_counter_active = (strpos($current_uri, 'pos-books') !== false && strpos($current_uri, 'pos-books/sales') === false) ? 'active' : '';
								$pos_books_sales_active = strpos($current_uri, 'pos-books/sales') !== false ? 'active' : '';
							?>
							<li class="menu-title"><span>POS for Books</span></li>
							<li>
								<ul>
									<li>
										<a href="<?php echo base_url('pos-books'); ?>" class="<?php echo $pos_books_counter_active; ?>">
											<i class="isax isax-card-pos"></i><span>Counter</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('pos-books/sales'); ?>" class="<?php echo $pos_books_sales_active; ?>">
											<i class="isax isax-receipt-2"></i><span>Sales</span>
										</a>
									</li>
								</ul>
							</li>
							<?php endif; ?>
							<?php 
							$total_products_count = isset($total_products_count) ? $total_products_count : 0;
							$has_features = isset($enabled_features) && !empty($enabled_features);
							$show_products = ($total_products_count > 0 || $has_features);
							?>
							<?php if ($show_products): ?>
							<?php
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
									'uniforms' => 'isax-shopping-bag',
									'cloths' => 'isax-shopping-bag',
									'shoes' => 'isax-shopping-bag',
									'shoe' => 'isax-shopping-bag',
									'stock_management' => 'isax-box-tick',
									'stock-management' => 'isax-box-tick',
									'inventory' => 'isax-box-search'
								);
							?>
							<li class="menu-title"><span>Catalog</span></li>
							<li>
								<ul>
									<?php if (isset($enabled_features) && !empty($enabled_features)): ?>
									<?php $size_charts_menu_rendered = false; ?>
									<?php foreach ($enabled_features as $feature): ?>
										<?php 
										// Skip POS / POS Books / Purchase In in Catalog; they have their own sidebar sections
										$catalog_skip_slug = strtolower(trim((string)$feature['slug']));
										if ($catalog_skip_slug === 'pos' || $catalog_skip_slug === 'pos-books' || $catalog_skip_slug === 'pos_books' || $catalog_skip_slug === 'purchase-in-category' || $catalog_skip_slug === 'purchase_in' || $catalog_skip_slug === 'purchase-in') {
											continue;
										}
										
										$has_subcategories = isset($enabled_subcategories[$feature['id']]) && !empty($enabled_subcategories[$feature['id']]);
										$is_active_parent = (strpos(uri_string(), 'products/' . $feature['slug']) !== false)
											|| ($catalog_skip_slug === 'shoes' && strpos(uri_string(), 'products/shoes') !== false);
										$feature_icon = isset($catalog_icon_map[$catalog_skip_slug]) ? $catalog_icon_map[$catalog_skip_slug] : 'isax-category';
										
										// For uniforms and stationery, use specific routes
										$feature_url = '';
										if ($feature['slug'] == 'uniforms') {
											$feature_url = base_url('products/uniforms');
										} elseif ($feature['slug'] == 'shoes' || $feature['slug'] == 'shoe') {
											$feature_url = base_url('products/shoes');
										} elseif ($feature['slug'] == 'cloths') {
											$feature_url = base_url('products/cloths');
										} elseif ($feature['slug'] == 'stationery') {
											$feature_url = base_url('products/stationery');
										} else {
											$feature_url = base_url('products/' . $feature['slug']);
										}
										$_show_size_charts = in_array($catalog_skip_slug, array('uniforms', 'uniform', 'cloths', 'shoes', 'shoe'), true);
										$_render_size_charts_now = ($_show_size_charts && !$size_charts_menu_rendered);
										if ($_render_size_charts_now) {
											$size_charts_menu_rendered = true;
										}
										?>
										<?php if ($has_subcategories): ?>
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
											<?php if ($_render_size_charts_now): ?>
												<li>
													<a href="<?php echo base_url('size-charts'); ?>" class="<?php echo (strpos($current_uri, 'size-charts') !== false || strpos($current_uri, 'size_charts') !== false) ? 'active' : ''; ?>">
														<i class="isax isax-ruler"></i><span>Size Charts</span>
													</a>
												</li>
												<li>
													<a href="<?php echo base_url('master-size-charts'); ?>" class="<?php echo (strpos($current_uri, 'master-size-charts') !== false || strpos($current_uri, 'master_size_charts') !== false) ? 'active' : ''; ?>">
														<i class="isax isax-image"></i><span>Master Size Charts</span>
													</a>
												</li>
											<?php endif; ?>
										<?php else: ?>
											<li>
												<a href="<?php echo $feature_url; ?>" class="<?php echo $is_active_parent ? 'active' : ''; ?>">
													<i class="isax <?php echo htmlspecialchars($feature_icon); ?>"></i><span><?php echo htmlspecialchars($feature['name']); ?></span>
												</a>
											</li>
											<?php if ($_render_size_charts_now): ?>
												<li>
													<a href="<?php echo base_url('size-charts'); ?>" class="<?php echo (strpos($current_uri, 'size-charts') !== false || strpos($current_uri, 'size_charts') !== false) ? 'active' : ''; ?>">
														<i class="isax isax-ruler"></i><span>Size Charts</span>
													</a>
												</li>
												<li>
													<a href="<?php echo base_url('master-size-charts'); ?>" class="<?php echo (strpos($current_uri, 'master-size-charts') !== false || strpos($current_uri, 'master_size_charts') !== false) ? 'active' : ''; ?>">
														<i class="isax isax-image"></i><span>Master Size Charts</span>
													</a>
												</li>
											<?php endif; ?>
										<?php endif; ?>
										<?php
										// Stock Transfer sits under Stock Management when Purchase In is enabled
										$feat_slug_lc = strtolower(trim((string)$feature['slug']));
										if ($purchase_in_feature_enabled && ($feat_slug_lc === 'stock_management' || $feat_slug_lc === 'stock-management')):
										?>
											<li>
												<a href="<?php echo base_url('products/stock_transfer'); ?>" class="<?php echo (strpos($current_uri, 'products/stock_transfer') !== false) ? 'active' : ''; ?>">
													<i class="isax isax-layer"></i><span>Stock Transfer</span>
												</a>
											</li>
										<?php endif; ?>
									<?php endforeach; ?>
									<?php endif; ?>
								</ul>
							</li>
							<?php endif; ?>

							<?php if ($purchase_in_feature_enabled): ?>
							<?php
								$pi_vendors_active = strpos($current_uri, 'purchase-in/vendors') !== false ? 'active' : '';
								$pi_companies_active = strpos($current_uri, 'purchase-in/companies') !== false ? 'active' : '';
								$pi_warehouses_active = strpos($current_uri, 'purchase-in/warehouses') !== false ? 'active' : '';
								$pi_orders_active = strpos($current_uri, 'purchase-in/orders') !== false ? 'active' : '';
								$pi_receipts_active = strpos($current_uri, 'purchase-in/receipts') !== false ? 'active' : '';
								$pi_logs_active = strpos($current_uri, 'purchase-in/logs') !== false ? 'active' : '';
							?>
							<li class="menu-title"><span>Purchase In</span></li>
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
										<a href="<?php echo base_url('purchase-in/warehouses'); ?>" class="<?php echo $pi_warehouses_active; ?>">
											<i class="isax isax-courthouse"></i><span>Warehouse</span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url('purchase-in/orders'); ?>" class="<?php echo $pi_orders_active; ?>">
											<i class="isax isax-clipboard-text"></i><span>Purchase Order</span>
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

							<li class="menu-title"><span>Analytics</span></li>
							<li>
								<ul>
									<li>
										<a href="<?php echo base_url('reports'); ?>" class="<?php echo (strpos($current_uri, 'reports') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-chart-21"></i><span>Reports</span>
										</a>
									</li>
								</ul>
							</li>

							<li class="menu-title"><span>Settings</span></li>
							<li>
								<ul>
									<li>
										<a href="<?php echo base_url('site-settings'); ?>" class="<?php echo (strpos($current_uri, 'site-settings') !== false) ? 'active' : ''; ?>">
											<i class="isax isax-setting-2"></i><span>Site Settings</span>
										</a>
									</li>
								</ul>
							</li>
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
                                <a href="<?php echo base_url('site-settings'); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Site Settings"><i class="isax isax-setting-2"></i></a>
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

