<link rel="stylesheet" href="<?php echo base_url('assets/css/site-settings.css'); ?>">
<style>.banner-card { background: transparent !important; }</style>

<?php
$receipt_config = (isset($receipt_config) && is_array($receipt_config)) ? $receipt_config : array('default_id' => 'tax_invoice', 'templates' => array());
$receipt_templates = !empty($receipt_config['templates']) && is_array($receipt_config['templates']) ? $receipt_config['templates'] : array();
$page_size_labels = array('a4' => 'A4', 'a5' => 'A5', '80mm' => '80mm thermal', '58mm' => '58mm thermal');
if (empty($receipt_templates)) {
	$receipt_templates = array(
		array('id' => 'tax_invoice', 'name' => 'Tax Invoice', 'page_size' => 'a4', 'preset_key' => 'tax_invoice', 'is_default' => true),
		array('id' => 'classic_delivery_note', 'name' => 'Classic with Delivery Note', 'page_size' => 'a4', 'preset_key' => 'classic_delivery_note', 'is_default' => false),
		array('id' => 'tax_invoice_80mm', 'name' => 'Tax Invoice 80mm Thermal', 'page_size' => '80mm', 'preset_key' => 'tax_invoice_80mm', 'is_default' => false),
		array('id' => 'classic_delivery_note_80mm', 'name' => 'Classic Delivery Note 80mm', 'page_size' => '80mm', 'preset_key' => 'classic_delivery_note_80mm', 'is_default' => false),
	);
}
?>

<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title"><?php echo $page_heading; ?></h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                <li class="breadcrumb-item active"><?php echo $page_heading; ?></li>
            </ul>
        </div>
    </div>
</div>

<?php echo form_open_multipart('site-settings/save', array('id' => 'site-settings-form', 'class' => 'custom-form')); ?>
<input type="hidden" name="active_tab" id="active_tab" value="general">

<div class="erp-settings-shell">
	<aside class="erp-settings-nav" aria-label="Settings sections">
		<p class="erp-settings-nav-title">Settings</p>
		<ul class="nav" id="site-settings-tabs" role="tablist">
			<li class="nav-item" role="presentation">
				<button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab" aria-controls="general" aria-selected="true">
					<i class="fas fa-info-circle"></i><span>Site General</span>
				</button>
			</li>
			<li class="nav-item" role="presentation">
				<button class="nav-link" id="branding-tab" data-bs-toggle="tab" data-bs-target="#branding" type="button" role="tab" aria-controls="branding" aria-selected="false">
					<i class="fas fa-palette"></i><span>Site Branding</span>
				</button>
			</li>
			<li class="nav-item" role="presentation">
				<button class="nav-link" id="seo-tab" data-bs-toggle="tab" data-bs-target="#seo" type="button" role="tab" aria-controls="seo" aria-selected="false">
					<i class="fas fa-search"></i><span>Site SEO</span>
				</button>
			</li>
			<li class="nav-item" role="presentation">
				<button class="nav-link" id="advanced-tab" data-bs-toggle="tab" data-bs-target="#advanced" type="button" role="tab" aria-controls="advanced" aria-selected="false">
					<i class="fas fa-cogs"></i><span>Site Advanced</span>
				</button>
			</li>
			<li class="nav-item" role="presentation">
				<button class="nav-link" id="banner-tab" data-bs-toggle="tab" data-bs-target="#banner" type="button" role="tab" aria-controls="banner" aria-selected="false">
					<i class="fas fa-images"></i><span>Site Banner</span>
				</button>
			</li>
			<?php if (!empty($purchase_in_enabled)): ?>
			<li class="nav-item" role="presentation">
				<button class="nav-link" id="purchase-in-tab" data-bs-toggle="tab" data-bs-target="#purchase-in" type="button" role="tab" aria-controls="purchase-in" aria-selected="false">
					<i class="fas fa-box"></i><span>Purchase In</span>
				</button>
			</li>
			<?php endif; ?>
			<li class="nav-item" role="presentation">
				<button class="nav-link" id="invoice-template-tab" data-bs-toggle="tab" data-bs-target="#invoice-template" type="button" role="tab" aria-controls="invoice-template" aria-selected="false">
					<i class="fas fa-file-invoice"></i><span>Invoice Template</span>
				</button>
			</li>
		</ul>
	</aside>

	<div class="erp-settings-main">
		<div class="tab-content erp-settings-panel" id="site-settings-tab-content">
			<!-- General Tab -->
			<div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
				<div class="erp-settings-panel-head">
					<div class="erp-settings-panel-head-main">
						<span class="erp-settings-panel-kicker">Site</span>
						<h4>General</h4>
						<p>Storefront identity, checkout defaults, and delivery limits.</p>
					</div>
				</div>

				<div class="erp-settings-stack">
					<section class="erp-settings-section">
						<div class="erp-settings-section-head">
							<span class="erp-settings-section-icon"><i class="fas fa-store"></i></span>
							<div>
								<h5>Storefront identity</h5>
								<p>Name and short description shown on your live site.</p>
							</div>
						</div>
						<div class="erp-settings-section-body">
							<div class="row g-3">
								<div class="col-md-6">
									<div class="form-group mb-0">
										<label for="site_title">Site Title</label>
										<input type="text" class="form-control" id="site_title" name="site_title"
											value="<?php echo isset($settings['site_title']) ? htmlspecialchars($settings['site_title']) : ''; ?>"
											placeholder="Enter your site title">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group mb-0">
										<label for="site_description">Site Description</label>
										<textarea class="form-control" id="site_description" name="site_description" rows="2"
											placeholder="Enter site description"><?php echo isset($settings['site_description']) ? htmlspecialchars($settings['site_description']) : ''; ?></textarea>
									</div>
								</div>
							</div>
						</div>
					</section>

					<section class="erp-settings-section">
						<div class="erp-settings-section-head">
							<span class="erp-settings-section-icon"><i class="fas fa-receipt"></i></span>
							<div>
								<h5>Checkout &amp; orders</h5>
								<p>Shipping fee, order numbers, invoice initials, and series reset month.</p>
							</div>
						</div>
						<div class="erp-settings-section-body">
							<div class="row g-3">
								<div class="col-md-6">
									<div class="form-group mb-0">
										<label for="shipping_charge" class="erp-settings-label-with-tip">
											Shipping Charge
											<span class="erp-settings-tip" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="top" title="Used for website home delivery and POS when delivery is at home.">
												<i class="fas fa-info-circle" aria-hidden="true"></i>
											</span>
										</label>
										<div class="input-group erp-settings-input-group">
											<span class="input-group-text">₹</span>
											<input type="number" step="0.01" min="0" class="form-control" id="shipping_charge" name="shipping_charge"
												value="<?php echo isset($settings['shipping_charge']) ? htmlspecialchars($settings['shipping_charge']) : '60.00'; ?>"
												placeholder="e.g. 60.00">
										</div>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group mb-0">
										<label for="order_prefix" class="erp-settings-label-with-tip">
											Order Prefix
											<span class="erp-settings-tip" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="top" title="Website orders like KIR-0001. Blank uses the first 3 letters of the vendor name. Shared with POS when POS Order Prefix is blank.">
												<i class="fas fa-info-circle" aria-hidden="true"></i>
											</span>
										</label>
										<input type="text" class="form-control" id="order_prefix" name="order_prefix" maxlength="10"
											value="<?php echo isset($settings['order_prefix']) ? htmlspecialchars($settings['order_prefix']) : ''; ?>"
											placeholder="e.g. KIR, WWW, ORD">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group mb-0">
										<label for="invoice_prefix" class="erp-settings-label-with-tip">
											Invoice Prefix
											<span class="erp-settings-tip" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="top" title="Becomes INV/26-27/001 (prefix / period / sequence). Resets on the selected reset month. Shared with POS when POS Invoice Prefix is blank.">
												<i class="fas fa-info-circle" aria-hidden="true"></i>
											</span>
										</label>
										<input type="text" class="form-control" id="invoice_prefix" name="invoice_prefix" maxlength="10"
											value="<?php echo isset($settings['invoice_prefix']) && $settings['invoice_prefix'] !== '' ? htmlspecialchars($settings['invoice_prefix']) : 'INV'; ?>"
											placeholder="INV">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group mb-0">
										<?php
										$selected_reset_month = isset($settings['invoice_reset_month']) && (int)$settings['invoice_reset_month'] >= 1 && (int)$settings['invoice_reset_month'] <= 12
											? (int)$settings['invoice_reset_month']
											: 4;
										$is_reset_month_locked = !empty($settings['invoice_reset_month_locked']);
										$custom_reset_months = array(
											1  => 'January (Jan – Dec)',
											2  => 'February (Feb – Jan)',
											3  => 'March (Mar – Feb)',
											5  => 'May (May – Apr)',
											6  => 'June (Jun – May)',
											7  => 'July (Jul – Jun)',
											8  => 'August (Aug – Jul)',
											9  => 'September (Sep – Aug)',
											10 => 'October (Oct – Sep)',
											11 => 'November (Nov – Oct)',
											12 => 'December (Dec – Nov)',
										);
										?>
										<label for="invoice_reset_month" class="erp-settings-label-with-tip">
											Invoice Series Reset Month
											<?php if ($is_reset_month_locked): ?>
												<span class="badge bg-secondary-subtle text-secondary ms-1" style="font-size: 0.7rem; font-weight: 600;"><i class="fas fa-lock me-1"></i>Locked</span>
											<?php endif; ?>
											<span class="erp-settings-tip" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="top" title="Choose when the accounting year and invoice numbering sequence reset. Once saved, only Super Admin can change it.">
												<i class="fas fa-info-circle" aria-hidden="true"></i>
											</span>
										</label>
										<select class="form-select" id="invoice_reset_month" name="invoice_reset_month" <?php echo $is_reset_month_locked ? 'disabled' : ''; ?>>
											<option value="4" <?php echo $selected_reset_month === 4 ? 'selected' : ''; ?>>Financial Year (Apr – Mar)</option>
											<optgroup label="Custom Reset Month">
												<?php foreach ($custom_reset_months as $m_val => $m_label): ?>
													<option value="<?php echo $m_val; ?>" <?php echo $selected_reset_month === $m_val ? 'selected' : ''; ?>><?php echo htmlspecialchars($m_label); ?></option>
												<?php endforeach; ?>
											</optgroup>
										</select>
										<?php if ($is_reset_month_locked): ?>
											<small class="form-text text-muted">Locked after initial setup. Contact Super Admin to change.</small>
										<?php else: ?>
											<small class="form-text text-muted">Once saved, this setting locks and can only be changed by Super Admin.</small>
										<?php endif; ?>
									</div>
								</div>
							</div>

							<hr class="my-3" style="border-color: var(--erp-border, #E6E8EC); opacity: 1;">
							<div class="mb-2 d-flex align-items-center gap-2">
								<div class="fw-semibold mb-0" style="font-size: 0.86rem;">POS numbering</div>
								<span class="erp-settings-tip" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="top" title="Leave blank to continue the same website order/invoice series. Set a different prefix to run a separate locked series (no clashes across staff).">
									<i class="fas fa-info-circle" aria-hidden="true"></i>
								</span>
							</div>
							<div class="row g-3">
								<div class="col-md-6">
									<div class="form-group mb-0">
										<label for="pos_order_prefix" class="erp-settings-label-with-tip">
											POS Order Prefix
											<span class="erp-settings-tip" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="top" title="Blank = same series as Order Prefix. Different value = its own sequential series (e.g. POS-0001).">
												<i class="fas fa-info-circle" aria-hidden="true"></i>
											</span>
										</label>
										<input type="text" class="form-control" id="pos_order_prefix" name="pos_order_prefix" maxlength="10"
											value="<?php echo isset($settings['pos_order_prefix']) ? htmlspecialchars($settings['pos_order_prefix']) : ''; ?>"
											placeholder="Same as Order Prefix">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group mb-0">
										<label for="pos_invoice_prefix" class="erp-settings-label-with-tip">
											POS Invoice Prefix
											<span class="erp-settings-tip" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="top" title="Blank = same invoice series as Invoice Prefix. Different value = separate FY series (e.g. POSINV/26-27/001).">
												<i class="fas fa-info-circle" aria-hidden="true"></i>
											</span>
										</label>
										<input type="text" class="form-control" id="pos_invoice_prefix" name="pos_invoice_prefix" maxlength="10"
											value="<?php echo isset($settings['pos_invoice_prefix']) ? htmlspecialchars($settings['pos_invoice_prefix']) : ''; ?>"
											placeholder="Same as Invoice Prefix">
									</div>
								</div>
							</div>

							<hr class="my-3" style="border-color: var(--erp-border, #E6E8EC); opacity: 1;">
							<?php
							$allow_order_cancel = !empty($settings['allow_order_cancel']) ? 1 : 0;
							$allow_paid_order_cancel = !empty($settings['allow_paid_order_cancel']) ? 1 : 0;
							$allow_paid_order_refund = !empty($settings['allow_paid_order_refund']) ? 1 : 0;
							$cancel_policy_note = isset($settings['cancel_policy_note']) ? (string)$settings['cancel_policy_note'] : '';
							?>
							<div class="mb-2 d-flex align-items-center gap-2">
								<div class="fw-semibold mb-0" style="font-size: 0.86rem;">Storefront Cancellation &amp; Refund Policy</div>
								<span class="erp-settings-tip" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="top" title="Controls whether customers can cancel Pending (New) orders on the storefront, and whether paid orders are eligible for cancellation and refund.">
									<i class="fas fa-info-circle" aria-hidden="true"></i>
								</span>
							</div>
							<div class="row g-3">
								<div class="col-md-4">
									<div class="form-check form-switch">
										<input class="form-check-input" type="checkbox" id="allow_order_cancel" name="allow_order_cancel" value="1" <?php echo $allow_order_cancel ? 'checked' : ''; ?>>
										<label class="form-check-label fw-medium" for="allow_order_cancel">Allow Order Cancellation</label>
										<div class="text-muted small">Show Cancel button on storefront for Pending (New) orders.</div>
									</div>
								</div>
								<div class="col-md-4" id="paidCancelToggleWrap" style="<?php echo $allow_order_cancel ? '' : 'opacity:0.5;'; ?>">
									<div class="form-check form-switch">
										<input class="form-check-input" type="checkbox" id="allow_paid_order_cancel" name="allow_paid_order_cancel" value="1" <?php echo $allow_paid_order_cancel ? 'checked' : ''; ?> <?php echo $allow_order_cancel ? '' : 'disabled'; ?>>
										<label class="form-check-label fw-medium" for="allow_paid_order_cancel">Allow Cancel for Paid Orders</label>
										<div class="text-muted small">Off = only Pay Later / unpaid orders can be cancelled.</div>
									</div>
								</div>
								<div class="col-md-4" id="paidRefundToggleWrap" style="<?php echo ($allow_order_cancel && $allow_paid_order_cancel) ? '' : 'opacity:0.5;'; ?>">
									<div class="form-check form-switch">
										<input class="form-check-input" type="checkbox" id="allow_paid_order_refund" name="allow_paid_order_refund" value="1" <?php echo $allow_paid_order_refund ? 'checked' : ''; ?> <?php echo ($allow_order_cancel && $allow_paid_order_cancel) ? '' : 'disabled'; ?>>
										<label class="form-check-label fw-medium" for="allow_paid_order_refund">Refund Paid Amount</label>
										<div class="text-muted small">Notify customers that paid cancelled orders will be refunded.</div>
									</div>
								</div>
								<div class="col-12" id="cancelPolicyNoteWrap" style="<?php echo $allow_order_cancel ? '' : 'display:none;'; ?>">
									<div class="form-group mb-0">
										<label for="cancel_policy_note" class="form-label">Cancellation / Refund Policy Note <small class="text-muted">(Optional — shown in storefront cancel modal)</small></label>
										<input type="text" class="form-control" id="cancel_policy_note" name="cancel_policy_note" maxlength="500"
											value="<?php echo htmlspecialchars($cancel_policy_note); ?>"
											placeholder="e.g. Paid orders cancelled before processing are refunded within 5–7 working days.">
									</div>
								</div>
							</div>
							<script>
							(function() {
								var master = document.getElementById('allow_order_cancel');
								var paid = document.getElementById('allow_paid_order_cancel');
								var refund = document.getElementById('allow_paid_order_refund');
								var paidWrap = document.getElementById('paidCancelToggleWrap');
								var refundWrap = document.getElementById('paidRefundToggleWrap');
								var noteWrap = document.getElementById('cancelPolicyNoteWrap');
								function syncPolicyToggles() {
									var mOn = !!(master && master.checked);
									if (paid) { paid.disabled = !mOn; if (!mOn) paid.checked = false; }
									if (paidWrap) paidWrap.style.opacity = mOn ? '1' : '0.5';
									var pOn = mOn && !!(paid && paid.checked);
									if (refund) { refund.disabled = !pOn; if (!pOn) refund.checked = false; }
									if (refundWrap) refundWrap.style.opacity = pOn ? '1' : '0.5';
									if (noteWrap) noteWrap.style.display = mOn ? '' : 'none';
								}
								if (master) master.addEventListener('change', syncPolicyToggles);
								if (paid) paid.addEventListener('change', syncPolicyToggles);
							})();
							</script>
						</div>
					</section>

					<section class="erp-settings-section">
						<div class="erp-settings-section-head">
							<span class="erp-settings-section-icon"><i class="fas fa-map-marker-alt"></i></span>
							<div>
								<h5>National delivery limits</h5>
								<p>Applies when a school uses the National Delivery Block. Defaults to Maharashtra / Pune if empty.</p>
							</div>
						</div>
						<div class="erp-settings-section-body">
							<div class="row g-3">
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label for="delivery_state_name">Delivery State</label>
										<input type="text" class="form-control" id="delivery_state_name" name="delivery_state_name"
											value="<?php echo isset($settings['delivery_state_name']) && $settings['delivery_state_name'] !== '' ? htmlspecialchars($settings['delivery_state_name']) : 'Maharashtra'; ?>"
											placeholder="Maharashtra">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label for="delivery_city_name">Delivery City</label>
										<input type="text" class="form-control" id="delivery_city_name" name="delivery_city_name"
											value="<?php echo isset($settings['delivery_city_name']) && $settings['delivery_city_name'] !== '' ? htmlspecialchars($settings['delivery_city_name']) : 'Pune'; ?>"
											placeholder="Pune">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label for="delivery_pincode">Allowed Pincode(s)</label>
										<input type="text" class="form-control" id="delivery_pincode" name="delivery_pincode"
											value="<?php echo isset($settings['delivery_pincode']) ? htmlspecialchars($settings['delivery_pincode']) : ''; ?>"
											placeholder="e.g. 411001, 411007">
										<small class="form-text text-muted">Optional. Comma-separated. Empty = any pincode in the city.</small>
									</div>
								</div>
							</div>
						</div>
					</section>
				</div>
			</div>

                    <!-- Branding Tab -->
                    <div class="tab-pane fade" id="branding" role="tabpanel" aria-labelledby="branding-tab">
						<div class="erp-settings-panel-head">
							<h4>Site Branding</h4>
							<p>Logo and favicon used on your live storefront.</p>
						</div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="logo">Site Logo</label>
                                    <input type="file" class="form-control form-control-sm" id="logo" name="logo" accept="image/*" onchange="previewLogo(this)">
                                    <small class="form-text text-muted">Recommended: 200x60px, Max: 2MB</small>

                                    <!-- Current Logo Display -->
                                    <?php if (isset($settings['logo_path']) && !empty($settings['logo_path'])): ?>
                                        <div class="mt-2 p-2 border rounded bg-light">
                                            <small class="text-muted d-block mb-1">Current Logo:</small>
                                            <img src="<?php echo base_url($settings['logo_path']); ?>" alt="Current Logo" style="max-width: 150px; max-height: 45px;" class="border">
                                            <a href="<?php echo base_url('site-settings/delete-logo'); ?>" class="btn btn-sm btn-outline-danger ms-2" onclick="return confirm('Are you sure you want to delete the logo?')">
                                                <i class="fas fa-trash"></i> Remove
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Logo Preview -->
                                    <div id="logo-preview" class="mt-2" style="display: none;">
                                        <small class="text-muted d-block mb-1">New Logo Preview:</small>
                                        <img id="logo-preview-img" src="" alt="Logo Preview" style="max-width: 150px; max-height: 45px;" class="border rounded">
                                        <button type="button" class="btn btn-sm btn-outline-secondary ms-2" onclick="clearLogoPreview()">
                                            <i class="fas fa-times"></i> Clear
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="favicon">Favicon</label>
                                    <input type="file" class="form-control form-control-sm" id="favicon" name="favicon" accept=".ico,.png,.gif,.jpg" onchange="previewFavicon(this)">
                                    <small class="form-text text-muted">Recommended: 32x32px, Max: 512KB</small>

                                    <!-- Current Favicon Display -->
                                    <?php if (isset($settings['favicon_path']) && !empty($settings['favicon_path'])): ?>
                                        <div class="mt-2 p-2 border rounded bg-light">
                                            <small class="text-muted d-block mb-1">Current Favicon:</small>
                                            <img src="<?php echo base_url($settings['favicon_path']); ?>" alt="Current Favicon" style="width: 32px; height: 32px;" class="border rounded">
                                            <a href="<?php echo base_url('site-settings/delete-favicon'); ?>" class="btn btn-sm btn-outline-danger ms-2" onclick="return confirm('Are you sure you want to delete the favicon?')">
                                                <i class="fas fa-trash"></i> Remove
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Favicon Preview -->
                                    <div id="favicon-preview" class="mt-2" style="display: none;">
                                        <small class="text-muted d-block mb-1">New Favicon Preview:</small>
                                        <img id="favicon-preview-img" src="" alt="Favicon Preview" style="width: 32px; height: 32px;" class="border rounded">
                                        <button type="button" class="btn btn-sm btn-outline-secondary ms-2" onclick="clearFaviconPreview()">
                                            <i class="fas fa-times"></i> Clear
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                 
                    <!-- SEO Tab -->
                    <div class="tab-pane fade" id="seo" role="tabpanel" aria-labelledby="seo-tab">
						<div class="erp-settings-panel-head">
							<h4>Site SEO</h4>
							<p>Search engine title, keywords, and description.</p>
						</div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="meta_title" class="form-label">
                                        Meta Title
                                        <span class="badge bg-info ms-1" id="title-count">0/60</span>
                                    </label>
                                    <input type="text" class="form-control" id="meta_title" name="meta_title"
                                           value="<?php echo isset($settings['meta_title']) ? htmlspecialchars($settings['meta_title']) : ''; ?>"
                                           placeholder="Enter page title for search engines"
                                           maxlength="255">
                                    <small class="form-text text-muted">Appears in search results and browser tabs.</small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="meta_keywords" class="form-label">
                                        Meta Keywords
                                        <span class="badge bg-info ms-1" id="keywords-count">0</span>
                                    </label>
                                    <textarea class="form-control" id="meta_keywords" name="meta_keywords" rows="2"
                                              placeholder="keyword1, keyword2, keyword3"><?php echo isset($settings['meta_keywords']) ? htmlspecialchars($settings['meta_keywords']) : ''; ?></textarea>
                                    <small class="form-text text-muted">Comma-separated keywords for SEO.</small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="meta_description" class="form-label">
                                        Meta Description
                                        <span class="badge bg-info ms-1" id="description-count">0/160</span>
                                    </label>
                                    <textarea class="form-control" id="meta_description" name="meta_description" rows="3"
                                              placeholder="Brief description for search engines"><?php echo isset($settings['meta_description']) ? htmlspecialchars($settings['meta_description']) : ''; ?></textarea>
                                    <small class="form-text text-muted">Appears under your page title in search results.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Advanced Tab -->
                    <div class="tab-pane fade" id="advanced" role="tabpanel" aria-labelledby="advanced-tab">
						<div class="erp-settings-panel-head">
							<h4>Site Advanced</h4>
							<p>Enable or disable custom live-site settings.</p>
						</div>
                        <div class="row">
                            <div class="col-md-12">
                                <h5 class="mb-3">Additional Options</h5>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                               <?php echo (isset($settings['is_active']) && $settings['is_active']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="is_active">
                                            Enable custom site settings
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">When enabled, these settings will be applied to your live site</small>
                                </div>
                            </div>
                        </div>
                    </div>
                                
                    <?php if (!empty($purchase_in_enabled)): ?>
                    <?php
                        $pi_settings = isset($purchase_in_settings) && is_array($purchase_in_settings) ? $purchase_in_settings : array();
                        $pi_mode = isset($pi_settings['stock_deduct_mode']) ? (string)$pi_settings['stock_deduct_mode'] : 'automatic';
                        if ($pi_mode !== 'manual') {
                            $pi_mode = 'automatic';
                        }
                    ?>
                    <!-- Purchase In Tab -->
                    <div class="tab-pane fade" id="purchase-in" role="tabpanel" aria-labelledby="purchase-in-tab">
						<div class="erp-settings-panel-head">
							<div class="erp-settings-panel-head-main">
								<span class="erp-settings-panel-kicker">Inventory</span>
								<h4>Purchase In</h4>
								<p>Control website stock deduction and the content printed on purchase order invoices.</p>
							</div>
						</div>

						<div class="erp-settings-stack">
							<section class="erp-settings-section">
								<div class="erp-settings-section-head">
									<span class="erp-settings-section-icon"><i class="fas fa-warehouse"></i></span>
									<div>
										<h5>Website stock deduction</h5>
										<p>Choose how inventory is deducted when a customer places an order.</p>
									</div>
								</div>
								<div class="erp-settings-section-body">
									<div class="erp-settings-choice-grid" role="radiogroup" aria-label="Stock deduction mode">
										<label class="erp-settings-choice<?php echo $pi_mode === 'automatic' ? ' is-selected' : ''; ?>" for="mode_automatic">
											<input class="form-check-input" type="radio" name="stock_deduct_mode" id="mode_automatic" value="automatic" <?php echo $pi_mode === 'automatic' ? 'checked' : ''; ?>>
											<span class="erp-settings-choice-body">
												<span class="erp-settings-choice-title">Automatic</span>
												<span class="erp-settings-choice-desc">Deduct from the location with the highest stock when the order is placed.</span>
											</span>
										</label>
										<label class="erp-settings-choice<?php echo $pi_mode === 'manual' ? ' is-selected' : ''; ?>" for="mode_manual">
											<input class="form-check-input" type="radio" name="stock_deduct_mode" id="mode_manual" value="manual" <?php echo $pi_mode === 'manual' ? 'checked' : ''; ?>>
											<span class="erp-settings-choice-body">
												<span class="erp-settings-choice-title">Manual</span>
												<span class="erp-settings-choice-desc">Pick a warehouse when moving the order to processing.</span>
											</span>
										</label>
									</div>
								</div>
							</section>

							<section class="erp-settings-section">
								<div class="erp-settings-section-head">
									<span class="erp-settings-section-icon"><i class="fas fa-file-invoice"></i></span>
									<div>
										<h5>PO invoice content</h5>
										<p>Terms, declaration, and signature used on the Purchase Order PDF.</p>
									</div>
								</div>
								<div class="erp-settings-section-body">
									<div class="erp-settings-stack" style="gap: 1rem;">
										<div class="form-group mb-0">
											<label for="po_terms">Terms &amp; Conditions</label>
											<textarea class="form-control ckeditor" id="po_terms" name="po_terms" rows="5" placeholder="Enter terms & conditions for PO invoice"><?php echo isset($settings['po_terms']) ? $settings['po_terms'] : ''; ?></textarea>
										</div>
										<div class="form-group mb-0">
											<label for="po_declaration">Declaration</label>
											<textarea class="form-control ckeditor" id="po_declaration" name="po_declaration" rows="4" placeholder="Enter declaration text for PO invoice"><?php echo isset($settings['po_declaration']) ? $settings['po_declaration'] : ''; ?></textarea>
										</div>
										<div class="form-group mb-0">
											<label for="po_signature">Authorised Signature</label>
											<input type="file" class="form-control" id="po_signature" name="po_signature" accept="image/*">
											<small class="form-text text-muted">PNG/JPG, max 2MB. Shown under “Authorised Signatory” on the PO invoice.</small>
											<?php if (!empty($settings['po_signature_path'])): ?>
											<div class="erp-settings-media-chip mt-2">
												<img src="<?php echo base_url(ltrim((string)$settings['po_signature_path'], '/')); ?>" alt="Current signature">
												<div>
													<span class="erp-settings-media-label">Current signature</span>
												</div>
											</div>
											<?php endif; ?>
										</div>
									</div>
								</div>
							</section>
						</div>
                    </div>
                    <?php endif; ?>

                    <!-- Banner Tab -->
                    <div class="tab-pane fade" id="banner" role="tabpanel" aria-labelledby="banner-tab">
						<div class="erp-settings-panel-head">
							<h4>Site Banner</h4>
							<p>Upload and manage storefront banner images.</p>
						</div>
                        <div class="row">
                            <div class="col-md-12">
                                <h5 class="mb-3">Manage Banners</h5>
                                <p class="text-muted">Upload multiple banner images for your site. Recommended: 1200x400px, Max: 5MB each.</p>
                            </div>
                        </div>
                                        
                        <!-- Upload New Banner Section -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Add New Banner</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="banner_image">Banner Image(s)</label>
                                            <input type="file" class="form-control form-control-sm" id="banner_image" name="banner_image" accept="image/*" onchange="previewBanner(this)" multiple>
                                            <small class="form-text text-muted">Select one or more image files to upload as banners. Recommended: 1200x400px, Max: 5MB each.</small>
                                                            
                                            <!-- Banner Preview -->
                                            <div id="banner-preview" class="mt-2" style="display: none;">
                                                <small class="text-muted d-block mb-1">Banner Preview:</small>
                                                <img id="banner-preview-img" src="" alt="Banner Preview" style="max-width: 100%; max-height: 200px;" class="border rounded">
                                                <button type="button" class="btn btn-sm btn-outline-secondary ms-2" onclick="clearBannerPreview()">
                                                    <i class="fas fa-times"></i> Clear
                                                </button>
                                            </div>
                                        </div>
                                                        
                                        <div class="row mt-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="banner_alt_text">Alt Text</label>
                                                    <input type="text" class="form-control form-control-sm" id="banner_alt_text" name="banner_alt_text" placeholder="Alternative text for accessibility">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="banner_caption">Caption</label>
                                                    <input type="text" class="form-control form-control-sm" id="banner_caption" name="banner_caption" placeholder="Caption for the banner">
                                                </div>
                                            </div>
                                        </div>
                                                        
                                        <div class="form-group mt-3">
                                            <label for="banner_sort_order">Display Order</label>
                                            <input type="number" class="form-control form-control-sm" id="banner_sort_order" name="banner_sort_order" min="0" value="0" placeholder="Sort order (lower numbers appear first)">
                                        </div>
                                                        
                                        <div class="form-check mt-3">
                                            <input class="form-check-input" type="checkbox" id="banner_is_active" name="banner_is_active" value="1" checked>
                                            <label class="form-check-label" for="banner_is_active">
                                                Make this banner active
                                            </label>
                                        </div>
										<div class="mt-3">
											<button type="button" class="btn btn-primary" id="upload-banner-btn" onclick="uploadBanner()">
												<i class="fas fa-upload"></i> Upload Banner
											</button>
										</div>
									</div><!-- /.card-body -->
								</div><!-- /.card -->
                            </div>
                        </div>
                                        
                        <!-- Existing Banners List -->
                        <div class="row">
                            <div class="col-md-12">
                                <h6>Current Banners</h6>
                                <div id="existing-banners-list">
                                    <?php 
                                    // Get all banners for this vendor
                                    $banners = isset($banners) ? $banners : array();
                                    if (!empty($banners)): 
                                        echo '<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">';
                                        foreach($banners as $banner):
                                    ?>
                                    <div class="col banner-item" data-banner-id="<?php echo $banner['id']; ?>">
                                        <div class="card h-100 banner-card" style="background: #f8f9fa !important; border: 1px solid #e9ecef !important;">
                                            <img src="<?php echo base_url($banner['banner_image']); ?>" alt="<?php echo htmlspecialchars($banner['alt_text']); ?>" class="card-img-top banner-preview">
                                            <div class="card-body p-2">
                                                <h6 class="card-title text-truncate" title="<?php echo htmlspecialchars($banner['caption']); ?>"><?php echo htmlspecialchars($banner['caption']); ?></h6>
                                                <div class="banner-meta text-muted small" style="padding-top: 5px; border-top: 1px solid #e9ecef; margin-top: 5px;">
                                                    <span class="badge bg-light text-dark border">#<?php echo $banner['sort_order']; ?></span>
                                                    <span class="badge <?php echo $banner['is_active'] ? 'bg-success' : 'bg-danger'; ?> ms-1">
                                                        <?php echo $banner['is_active'] ? 'Active' : 'Inactive'; ?>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="card-footer p-2 text-center" style="background: #f1f3f5 !important; border-top: 1px solid #e9ecef !important;">
                                                <button type="button" class="btn btn-sm btn-outline-primary btn-icon" title="Edit" onclick="editBanner(<?php echo $banner['id']; ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger btn-icon" title="Delete" onclick="deleteBanner(<?php echo $banner['id']; ?>)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <?php 
                                        endforeach;
                                        echo '</div>';
                                    else: 
                                    ?>
                                    <div class="alert alert-info mb-0">No banners uploaded yet. Add your first banner using the form above.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

					<!-- Invoice Template Tab: Tax Invoice + Classic with Delivery Note -->
					<div class="tab-pane fade" id="invoice-template" role="tabpanel" aria-labelledby="invoice-template-tab">
						<div class="erp-settings-panel-head">
							<h4>Invoice Template</h4>
							<p>Same confirmed Tax Invoice layout. Delivery Note adds a cuttable slip; 80mm is the thermal roll size.</p>
						</div>
						<div id="receipt-tpl-grid" class="receipt-tpl-grid">
							<?php foreach ($receipt_templates as $tpl_card):
								$tid = isset($tpl_card['id']) ? $tpl_card['id'] : '';
								$tname = isset($tpl_card['name']) ? $tpl_card['name'] : 'Invoice';
								$tps = isset($tpl_card['page_size']) ? $tpl_card['page_size'] : 'a4';
								$tps_label = isset($page_size_labels[$tps]) ? $page_size_labels[$tps] : strtoupper($tps);
								$tpreset = isset($tpl_card['preset_key']) ? $tpl_card['preset_key'] : $tid;
								$tis_default = !empty($tpl_card['is_default']) || (isset($receipt_config['default_id']) && $receipt_config['default_id'] === $tid);
								$is_delivery = (
									$tid === 'classic_delivery_note'
									|| $tid === 'classic_delivery_note_80mm'
									|| $tpreset === 'classic_delivery_note'
									|| $tpreset === 'classic_delivery_note_80mm'
								);
								$is_80mm = (
									$tid === 'tax_invoice_80mm'
									|| $tid === 'classic_delivery_note_80mm'
									|| $tpreset === 'tax_invoice_80mm'
									|| $tpreset === 'classic_delivery_note_80mm'
									|| $tps === '80mm'
								);
								$mini_class = 'preset-tax-invoice'
									. ($is_delivery ? ' preset-delivery-note' : '')
									. ($is_80mm ? ' preset-thermal-80 is-narrow' : '');
								$badge = $is_80mm
									? ($is_delivery ? '80mm + Slip' : '80mm Thermal')
									: ($is_delivery ? 'Delivery Note' : 'Invoice');
							?>
							<div class="receipt-tpl-card<?php echo $tis_default ? ' is-default' : ''; ?>" data-template-id="<?php echo htmlspecialchars($tid); ?>">
								<div class="receipt-tpl-card-head">
									<h6><?php echo htmlspecialchars($tname); ?></h6>
									<div class="receipt-tpl-badges">
										<span class="receipt-tpl-badge"><?php echo htmlspecialchars($badge); ?></span>
										<?php if ($tis_default): ?>
											<span class="receipt-tpl-badge is-default"><i class="fas fa-check"></i> Default</span>
										<?php endif; ?>
									</div>
								</div>
								<div class="receipt-tpl-preview">
									<div class="receipt-tpl-mini <?php echo htmlspecialchars($mini_class); ?>">
										<div class="inv-mini-head">
											<div class="inv-mini-logo"></div>
											<div class="inv-mini-title">TAX INVOICE</div>
										</div>
										<div class="inv-mini-meta">
											<div class="line w50"></div>
											<div class="line w40"></div>
										</div>
										<div class="rule"></div>
										<div class="table-row"><div class="line dark"></div><div class="line"></div><div class="line"></div><div class="line"></div></div>
										<div class="table-row"><div class="line"></div><div class="line"></div><div class="line"></div><div class="line"></div></div>
										<div class="table-row"><div class="line"></div><div class="line"></div><div class="line"></div><div class="line"></div></div>
										<div class="tot"></div>
									</div>
								</div>
								<div class="receipt-tpl-meta mt-2"><?php echo htmlspecialchars($tps_label); ?> · <?php echo htmlspecialchars($tname); ?></div>
								<div class="receipt-tpl-actions">
									<button type="button" class="btn btn-outline-secondary btn-preview-receipt" data-id="<?php echo htmlspecialchars($tid); ?>">Preview</button>
									<?php if ($tis_default): ?>
										<button type="button" class="btn btn-outline-primary" disabled>Default</button>
									<?php else: ?>
										<button type="button" class="btn btn-outline-primary btn-set-default-receipt" data-id="<?php echo htmlspecialchars($tid); ?>">Set Default</button>
									<?php endif; ?>
									<button type="button" class="btn btn-outline-secondary btn-customize-receipt" data-id="<?php echo htmlspecialchars($tid); ?>" data-preset="<?php echo htmlspecialchars($tpreset); ?>">Customize</button>
								</div>
							</div>
							<?php endforeach; ?>
						</div>
					</div>
                </div>

				<div class="erp-settings-footer">
					<button type="submit" class="btn btn-primary" id="save-settings-btn">
						<i class="fas fa-save"></i> Save All Settings
					</button>
					<a href="<?php echo base_url('dashboard'); ?>" class="btn btn-outline-secondary">Cancel</a>
				</div>
			</div>
</div>
<?php echo form_close(); ?>

<!-- Banner Edit Modal -->
<div class="modal fade" id="bannerEditModal" tabindex="-1" aria-labelledby="bannerEditModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="bannerEditModalLabel">Edit Banner</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-6">
						<div class="banner-preview-container text-center p-3" style="background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 0.375rem;">
							<img id="modal_banner_image" src="" alt="Banner Preview" style="max-width: 100%; height: auto; max-height: 300px; object-fit: contain;" class="border rounded">
							<p class="text-muted mt-2">Current Banner Image</p>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group mb-3">
							<label for="modal_banner_alt_text">Alt Text</label>
							<input type="text" class="form-control" id="modal_banner_alt_text" name="modal_banner_alt_text" placeholder="Alternative text for accessibility">
						</div>
						<div class="form-group mb-3">
							<label for="modal_banner_caption">Caption</label>
							<input type="text" class="form-control" id="modal_banner_caption" name="modal_banner_caption" placeholder="Caption for the banner">
						</div>
						<div class="form-group mb-3">
							<label for="modal_banner_sort_order">Display Order</label>
							<input type="number" class="form-control" id="modal_banner_sort_order" name="modal_banner_sort_order" min="0" value="0" placeholder="Sort order (lower numbers appear first)">
						</div>
						<div class="form-check mb-3">
							<input class="form-check-input" type="checkbox" id="modal_banner_is_active" name="modal_banner_is_active" value="1">
							<label class="form-check-label" for="modal_banner_is_active">Make this banner active</label>
						</div>
						<div class="form-group mb-3">
							<label for="modal_new_banner_image">Replace Banner Image (optional)</label>
							<input type="file" class="form-control" id="modal_new_banner_image" name="modal_new_banner_image" accept="image/*">
							<small class="form-text text-muted">Leave empty to keep current image</small>
						</div>
						<input type="hidden" id="modal_banner_id" name="modal_banner_id">
						<input type="hidden" id="modal_banner_image_url" name="modal_banner_image_url">
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" id="saveBannerChangesBtn">Save Changes</button>
			</div>
		</div>
	</div>
</div>

<!-- Invoice Template Customize Modal -->
<div class="modal fade" id="receiptCustomizeModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Customize invoice template</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<input type="hidden" id="receipt_edit_id" value="tax_invoice">
				<input type="hidden" id="receipt_edit_preset" value="tax_invoice">
				<div class="row g-3">
					<div class="col-md-8">
						<label class="form-label" for="receipt_edit_name">Name</label>
						<input type="text" class="form-control" id="receipt_edit_name" value="Tax Invoice">
					</div>
					<div class="col-md-4">
						<label class="form-label" for="receipt_edit_page_size">Paper size</label>
						<select class="form-select" id="receipt_edit_page_size">
							<option value="a4">A4</option>
							<option value="a5">A5</option>
							<option value="80mm">80mm thermal</option>
							<option value="58mm">58mm thermal</option>
						</select>
					</div>
					<div class="col-12">
						<p class="text-muted small mb-0">Layout matches the Invoice download (Tax Invoice / Bill of Supply). Only paper size changes the PDF output.</p>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" id="receipt_save_customize_btn">Save template</button>
			</div>
		</div>
	</div>
</div>

<script type="application/json" id="receipt-config-json"><?php echo json_encode($receipt_config); ?></script>

<style>
/* Banner cards (local) */
.banner-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
}

.form-control-sm {
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
}

/* Color Picker Styling */
.form-control-color {
    width: 50px;
    height: 36px;
    padding: 0;
    border: 2px solid #e9ecef;
    border-radius: 0.375rem;
    cursor: pointer;
}

.input-group-sm .form-control {
    font-size: 0.875rem;
    padding: 0.375rem 0.75rem;
}

.input-group .form-control {
    border-left: none;
}

.input-group .form-control:focus {
    border-left: 1px solid #ced4da;
    box-shadow: none;
}

/* Form Labels */
.form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
}

/* Form Text */
.form-text {
    font-size: 0.85rem;
    color: #6c757d;
    margin-top: 0.375rem;
}

.form-text.text-muted {
    color: #6c757d !important;
}

/* Current File Display */
.mt-1 img {
    border-radius: 4px;
    border: 1px solid #dee2e6;
}

/* Button Styling */
.btn-xs {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
    border-radius: 0.25rem;
}

.btn-danger {
    background-color: #dc3545;
    border-color: #dc3545;
}

.btn-danger:hover {
    background-color: #c82333;
    border-color: #bd2130;
}

/* Section Headers */
.mb-3 h5 {
    color: #495057;
    font-weight: 600;
    margin-bottom: 1rem;
}

/* Character Counters */
.badge {
    font-size: 0.75rem;
    font-weight: 500;
}

/* Banner Card Styles */
.banner-card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    transition: box-shadow 0.15s ease-in-out;
    border: 1px solid #e9ecef;
}

/* Override sidebar gradient for banner section */
[data-sidebarbg=sidebarbg1] .welcome-banner, [data-sidebarbg=sidebarbg1] [class*="banner"] {
    background: #f8f9fa !important;
}

.banner-card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.banner-preview {
    height: 120px;
    object-fit: cover;
    border-bottom: 1px solid #e9ecef;
}

.banner-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.btn-icon {
    padding: 0.25rem 0.5rem;
    margin: 0 0.1rem;
}

.btn-icon i {
    font-size: 0.875rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .nav-tabs {
        flex-wrap: wrap;
    }

    .nav-tabs .nav-link {
        padding: 0.75rem 1rem;
        font-size: 0.9rem;
    }

    .tab-content {
        padding: 1rem 0;
    }
}
</style>

<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script>
// Define base URL for AJAX requests
var base_url = '<?php echo rtrim(base_url(), "/") . "/"; ?>';

function initPoContentEditors() {
	if (typeof CKEDITOR === 'undefined') {
		setTimeout(initPoContentEditors, 100);
		return;
	}
	['po_terms', 'po_declaration'].forEach(function(id) {
		var el = document.getElementById(id);
		if (!el) return;
		if (CKEDITOR.instances[id]) {
			return;
		}
		CKEDITOR.replace(id, {
			height: 160,
			toolbar: [
				{ name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'RemoveFormat'] },
				{ name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent'] },
				{ name: 'links', items: ['Link', 'Unlink'] },
				{ name: 'document', items: ['Source'] }
			],
			removePlugins: 'elementspath',
			resize_enabled: true
		});
	});
}

window.addEventListener('load', function() {
	setTimeout(initPoContentEditors, 300);
});

// Wait for jQuery to be loaded
function initSiteSettings() {
    if (typeof jQuery === 'undefined') {
        // jQuery not loaded yet, wait and try again
        setTimeout(initSiteSettings, 100);
        return;
    }

    $(document).ready(function() {
        if (window.bootstrap && bootstrap.Tooltip) {
            document.querySelectorAll('.erp-settings-tip[data-bs-toggle="tooltip"]').forEach(function(el) {
                new bootstrap.Tooltip(el);
            });
        } else if (typeof $.fn.tooltip === 'function') {
            $('.erp-settings-tip[data-bs-toggle="tooltip"]').tooltip();
        }

        // Track active tab + open from hash (e.g. #purchase-in)
        function setActiveTabInput(tabId) {
            var clean = (tabId || 'general').replace(/^#/, '');
            $('#active_tab').val(clean);
        }
        $('#site-settings-tabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
            var target = $(e.target).attr('data-bs-target') || '';
            setActiveTabInput(target);
            if (history.replaceState) {
                history.replaceState(null, '', target || window.location.pathname);
            }
            if (target === '#purchase-in') {
                initPoContentEditors();
                if (typeof CKEDITOR !== 'undefined') {
                    ['po_terms', 'po_declaration'].forEach(function(id) {
                        if (CKEDITOR.instances[id]) {
                            CKEDITOR.instances[id].resize('100%', 160);
                        }
                    });
                }
            }
        });
        var hash = (window.location.hash || '').replace(/^#/, '');
        if (hash === 'print-receipt') {
            hash = 'invoice-template';
            if (history.replaceState) {
                history.replaceState(null, '', '#invoice-template');
            }
        }
        if (hash) {
            var $tabBtn = $('#site-settings-tabs button[data-bs-target="#' + hash + '"]');
            if ($tabBtn.length) {
                var tab = bootstrap.Tab.getOrCreateInstance($tabBtn[0]);
                tab.show();
                setActiveTabInput(hash);
            }
        }

        // Sync color picker with text input
        $('input[type="color"]').on('input', function() {
            const textInput = $(this).parent().find('input[type="text"]');
            if (textInput.length) {
                textInput.val(this.value);
            }
        });

        // Sync text input with color picker (for manual entry)
        $('.input-group input[type="text"]').on('input', function() {
            const colorInput = $(this).parent().find('input[type="color"]');
            if (colorInput.length && /^#[0-9A-F]{6}$/i.test(this.value)) {
                colorInput.val(this.value);
            }
        });

        // Character counters for SEO fields
        $('#meta_title').on('input', function() {
            const count = $(this).val().length;
            $('#title-count').text(count + '/60');
            $('#title-count').removeClass('bg-info bg-warning bg-danger');
            if (count > 50) {
                $('#title-count').addClass('bg-warning');
            }
            if (count > 60) {
                $('#title-count').addClass('bg-danger');
            } else {
                $('#title-count').addClass('bg-info');
            }
        });

        $('#meta_keywords').on('input', function() {
            const keywords = $(this).val().split(',').filter(k => k.trim().length > 0);
            $('#keywords-count').text(keywords.length);
        });

        $('#meta_description').on('input', function() {
            const count = $(this).val().length;
            $('#description-count').text(count + '/160');
            $('#description-count').removeClass('bg-info bg-warning bg-danger');
            if (count > 150) {
                $('#description-count').addClass('bg-warning');
            }
            if (count > 160) {
                $('#description-count').addClass('bg-danger');
            } else {
                $('#description-count').addClass('bg-info');
            }
        });

        // Initialize character counts
        $('#meta_title').trigger('input');
        $('#meta_keywords').trigger('input');
        $('#meta_description').trigger('input');
    });
}

// Initialize when page loads
initSiteSettings();

// Form submission debugging
function initFormDebugging() {
    if (typeof jQuery === 'undefined') {
        setTimeout(initFormDebugging, 100);
        return;
    }

    $('#site-settings-form').on('submit', function(e) {
        console.log('Form submitted');

        if (typeof CKEDITOR !== 'undefined') {
            for (var name in CKEDITOR.instances) {
                if (CKEDITOR.instances.hasOwnProperty(name)) {
                    CKEDITOR.instances[name].updateElement();
                }
            }
        }

        // Check logo file input
        var logoInput = $('#logo')[0];
        if (logoInput && logoInput.files && logoInput.files.length > 0) {
            console.log('Logo file selected:', logoInput.files[0].name, 'Size:', logoInput.files[0].size, 'Type:', logoInput.files[0].type);
        } else {
            console.log('No logo file selected');
        }

        // Check favicon file input
        var faviconInput = $('#favicon')[0];
        if (faviconInput && faviconInput.files && faviconInput.files.length > 0) {
            console.log('Favicon file selected:', faviconInput.files[0].name, 'Size:', faviconInput.files[0].size, 'Type:', faviconInput.files[0].type);
        } else {
            console.log('No favicon file selected');
        }

        // Show loading state
        $('#save-settings-btn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
    });
}

initFormDebugging();

// Logo preview function
function previewLogo(input) {
    if (typeof jQuery === 'undefined') {
        setTimeout(function() { previewLogo(input); }, 100);
        return;
    }

    if (input.files && input.files[0]) {
        const file = input.files[0];

        // Validate file type
        if (!file.type.match('image.*')) {
            alert('Please select a valid image file.');
            input.value = '';
            return;
        }

        // Validate file size (2MB max)
        if (file.size > 2 * 1024 * 1024) {
            alert('File size must be less than 2MB.');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            $('#logo-preview-img').attr('src', e.target.result);
            $('#logo-preview').show();
        };
        reader.readAsDataURL(file);
    }
}

// Clear logo preview
function clearLogoPreview() {
    if (typeof jQuery === 'undefined') {
        setTimeout(clearLogoPreview, 100);
        return;
    }

    $('#logo').val('');
    $('#logo-preview').hide();
    $('#logo-preview-img').attr('src', '');
}

// Favicon preview function
function previewFavicon(input) {
    if (typeof jQuery === 'undefined') {
        setTimeout(function() { previewFavicon(input); }, 100);
        return;
    }

    if (input.files && input.files[0]) {
        const file = input.files[0];

        // Validate file type
        if (!file.type.match('image.*')) {
            alert('Please select a valid image file.');
            input.value = '';
            return;
        }

        // Validate file size (512KB max)
        if (file.size > 512 * 1024) {
            alert('File size must be less than 512KB.');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            $('#favicon-preview-img').attr('src', e.target.result);
            $('#favicon-preview').show();
        };
        reader.readAsDataURL(file);
    }
}

// Clear favicon preview
function clearFaviconPreview() {
    if (typeof jQuery === 'undefined') {
        setTimeout(clearFaviconPreview, 100);
        return;
    }

    $('#favicon').val('');
    $('#favicon-preview').hide();
    $('#favicon-preview-img').attr('src', '');
}

// Banner preview function
function previewBanner(input) {
    if (typeof jQuery === 'undefined') {
        setTimeout(function() { previewBanner(input); }, 100);
        return;
    }

    if (input.files && input.files[0]) {
        const file = input.files[0];

        // Validate file type
        if (!file.type.match('image.*')) {
            alert('Please select a valid image file.');
            input.value = '';
            return;
        }

        // Validate file size (5MB max)
        if (file.size > 5 * 1024 * 1024) {
            alert('File size must be less than 5MB.');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            $('#banner-preview-img').attr('src', e.target.result);
            $('#banner-preview').show();
        };
        reader.readAsDataURL(file);
    }
}

// Clear banner preview
function clearBannerPreview() {
    if (typeof jQuery === 'undefined') {
        setTimeout(clearBannerPreview, 100);
        return;
    }

    $('#banner_image').val('');
    $('#banner-preview').hide();
    $('#banner-preview-img').attr('src', '');
}

// Edit banner function
function editBanner(bannerId) {
    if (typeof jQuery === 'undefined') {
        setTimeout(function() { editBanner(bannerId); }, 100);
        return;
    }
				
    // Show loading state
    $('#saveBannerChangesBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Loading...');
    
    // Fetch banner data via AJAX
    $.get(base_url + 'site-settings/get-banner-data/' + bannerId, function(response) {
        if (response.status === 'success') {
            // Populate the modal with banner data
            var bannerImagePath = response.data.banner_image;
            // Check if banner image path is valid
            if (bannerImagePath && typeof bannerImagePath === 'string') {
                // The base_url includes the vendor domain (e.g., http://localhost/books_erp/vendor/)
                // But the image path is relative to the site root
                // So we need to construct the proper URL
                if (bannerImagePath.startsWith('http')) {
                    // If it's already a full URL, use it as is
                    $('#modal_banner_image').attr('src', bannerImagePath);
                } else {
                    // Construct the proper image URL by using the window origin and removing vendor part
                    var fullPageUrl = window.location.href;
                    var siteUrl = window.location.protocol + '//' + window.location.host + '/';
                    $('#modal_banner_image').attr('src', siteUrl + bannerImagePath);
                }
            } else {
                // Set a placeholder or empty image if path is invalid
                $('#modal_banner_image').attr('src', 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
            }
            $('#modal_banner_alt_text').val(response.data.alt_text);
            $('#modal_banner_caption').val(response.data.caption);
            $('#modal_banner_sort_order').val(response.data.sort_order);
            $('#modal_banner_is_active').prop('checked', response.data.is_active == 1);
            $('#modal_banner_id').val(bannerId);
            
            // Reset the file input
            $('#modal_new_banner_image').val('');
            
            // Open the modal
            $('#bannerEditModal').modal('show');
            
            // Re-enable button
            $('#saveBannerChangesBtn').prop('disabled', false).html('Save Changes');
        } else {
            alert('Error: ' + response.message);
            $('#saveBannerChangesBtn').prop('disabled', false).html('Save Changes');
        }
    }, 'json').fail(function() {
        alert('An error occurred while fetching banner data.');
        $('#saveBannerChangesBtn').prop('disabled', false).html('Save Changes');
    });
}

// Delete banner function
function deleteBanner(bannerId) {
    if (confirm('Are you sure you want to delete this banner?')) {
        // Send AJAX request to delete the banner
        $.post(base_url + 'site-settings/delete-banner-ajax/' + bannerId, function(response) {
            if (response.status === 'success') {
                // Remove the banner item from the list
                $('[data-banner-id=' + bannerId + ']').fadeOut(function() {
                    $(this).remove();
                    // Show message if no banners left
                    if ($('#existing-banners-list .banner-item').length === 0) {
                        $('#existing-banners-list').html('<div class="alert alert-info">No banners uploaded yet. Add your first banner using the form above.</div>');
                    }
                });
                alert(response.message);
            } else {
                alert('Error: ' + response.message);
            }
        }, 'json').fail(function() {
            alert('An error occurred while trying to delete the banner.');
        });
    }
}

// Upload banner function
function uploadBanner() {
    var formData = new FormData();
    
    // Check if we're updating an existing banner
    var bannerIdForEdit = $('#banner_id_for_edit').val();
    var isUpdate = bannerIdForEdit && bannerIdForEdit.length > 0;
    
    // Get the selected files
    var bannerFiles = document.getElementById('banner_image').files;
    
    // For updates, we might not have new files
    if (!isUpdate && bannerFiles.length === 0) {
        alert('Please select at least one banner image to upload.');
        return;
    }
    
    // Add each file to the form data (only for new uploads or if files are selected for update)
    if (bannerFiles.length > 0) {
        for (var i = 0; i < bannerFiles.length; i++) {
            var file = bannerFiles[i];
            
            // Validate file type
            if (!file.type.match('image.*')) {
                alert('Please select a valid image file for banner ' + (i+1) + '.');
                return;
            }
            
            // Validate file size (5MB max)
            if (file.size > 5 * 1024 * 1024) {
                alert('File size for banner ' + (i+1) + ' must be less than 5MB.');
                return;
            }
            
            // Add file to form data
            formData.append('banner_images[]', file);
        }
    }
    
    // Add other form fields
    formData.append('alt_text', $('#banner_alt_text').val());
    formData.append('caption', $('#banner_caption').val());
    formData.append('sort_order', $('#banner_sort_order').val());
    formData.append('is_active', $('#banner_is_active').is(':checked') ? 1 : 0);
    
    // Add banner ID if updating
    if (isUpdate) {
        formData.append('banner_id', bannerIdForEdit);
    }  
    
    // Disable the upload button to prevent multiple clicks
    $('#upload-banner-btn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> ' + (isUpdate ? 'Updating...' : 'Uploading...'));
    
    // Send AJAX request to upload/update the banner
    $.ajax({
        url: base_url + 'site-settings/' + (isUpdate ? 'update-banner-ajax' : 'add-banner-ajax'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.status === 'success') {
                // Reset the form only if it was a new upload or files were provided
                if (!isUpdate || bannerFiles.length > 0) {
                    $('#banner_image').val('');
                    clearBannerPreview();
                }
                
                // Reset form fields if it was an update
                if (isUpdate) {
                    $('#banner_alt_text').val('');
                    $('#banner_caption').val('');
                    $('#banner_sort_order').val('0');
                    $('#banner_is_active').prop('checked', true);
                    $('#banner_id_for_edit').remove();
                    $('#upload-banner-btn').html('<i class="fas fa-upload"></i> Upload Banner');
                }
                
                // Reload the banners list
                loadBannersList();
                
                alert(response.message);
            } else {
                alert('Error: ' + response.message);
            }
            
            // Re-enable the upload button
            $('#upload-banner-btn').prop('disabled', false).html('<i class="fas fa-upload"></i> Upload Banner');
        },
        error: function(xhr, status, error) {
            console.error('Banner operation error:', xhr.responseText);
            alert('An error occurred while ' + (isUpdate ? 'updating' : 'uploading') + ' the banner: ' + error);
            
            // Re-enable the upload button
            $('#upload-banner-btn').prop('disabled', false).html((isUpdate ? '<i class="fas fa-upload"></i> Upload Banner' : '<i class="fas fa-upload"></i> Upload Banner'));
        }
    });
}

// Function to load banners list
function loadBannersList() {
    // Reload the page to update the banner list
    location.reload();
}

// Save banner changes from modal
function saveBannerChanges() {
    if (typeof jQuery === 'undefined') {
        setTimeout(saveBannerChanges, 100);
        return;
    }
    
    var bannerId = $('#modal_banner_id').val();
    var formData = new FormData();
    
    // Add form fields
    formData.append('alt_text', $('#modal_banner_alt_text').val());
    formData.append('caption', $('#modal_banner_caption').val());
    formData.append('sort_order', $('#modal_banner_sort_order').val());
    formData.append('is_active', $('#modal_banner_is_active').is(':checked') ? 1 : 0);
    formData.append('banner_id', bannerId);
    
    // Add new image file if provided
    var newImageFile = document.getElementById('modal_new_banner_image').files[0];
    if (newImageFile) {
        // Validate file type
        if (!newImageFile.type.match('image.*')) {
            alert('Please select a valid image file.');
            return;
        }
        
        // Validate file size (5MB max)
        if (newImageFile.size > 5 * 1024 * 1024) {
            alert('File size must be less than 5MB.');
            return;
        }
        
        formData.append('banner_images[]', newImageFile);
    } else {
        // If no new image is provided, still send an empty flag to distinguish from regular updates
        formData.append('no_new_image', '1');
    }
    
    // Disable the save button to prevent multiple clicks
    $('#saveBannerChangesBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
    
    // Send AJAX request to update the banner
    $.ajax({
        url: base_url + 'site-settings/update-banner-ajax',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.status === 'success') {
                // Close the modal
                $('#bannerEditModal').modal('hide');
                
                // Reload the banners list
                loadBannersList();
                
                alert(response.message);
            } else {
                alert('Error: ' + response.message);
            }
            
            // Re-enable the save button
            $('#saveBannerChangesBtn').prop('disabled', false).html('Save Changes');
        },
        error: function(xhr, status, error) {
            console.error('Banner update error:', xhr.responseText);
            alert('An error occurred while updating the banner: ' + error);
            
            // Re-enable the save button
            $('#saveBannerChangesBtn').prop('disabled', false).html('Save Changes');
        }
    });
}

// Update the banner form to use our custom upload function instead of submitting the main form
$(document).ready(function() {
    // Prevent the banner form from being submitted with the main form
    $('#banner_image').closest('form').find('button[type="submit"], input[type="submit"]').click(function(e) {
        // Don't submit banner image with the main form
        if ($(this).closest('#site-settings-form').length) {
            // Temporarily remove banner image from form submission
            $('#banner_image').attr('name', '');
            
            // Restore after a brief moment
            setTimeout(function() {
                $('#banner_image').attr('name', 'banner_image');
            }, 100);
        }
    });
    
    // Handle save banner changes button click
	$('#saveBannerChangesBtn').click(function() {
        saveBannerChanges();
    });

	// —— Invoice template (Tax Invoice / download invoice UI) ——
	var receiptConfig = {};
	try {
		var cfgEl = document.getElementById('receipt-config-json');
		receiptConfig = cfgEl ? JSON.parse(cfgEl.textContent || '{}') : {};
	} catch (e) {
		receiptConfig = { templates: [] };
	}

	function findReceiptTpl(id) {
		var list = (receiptConfig && receiptConfig.templates) ? receiptConfig.templates : [];
		for (var i = 0; i < list.length; i++) {
			if (list[i].id === id) return list[i];
		}
		return list.length ? list[0] : null;
	}

	function reloadReceiptPage() {
		window.location.href = base_url + 'site-settings#invoice-template';
		window.location.reload();
	}

	$(document).on('click', '.btn-preview-receipt', function() {
		var id = $(this).data('id') || 'tax_invoice';
		window.open(base_url + 'site-settings/receipt-template/preview/' + encodeURIComponent(id), '_blank');
	});

	$(document).on('click', '.btn-set-default-receipt', function() {
		var id = $(this).data('id');
		if (!id) return;
		var $btn = $(this).prop('disabled', true).text('Saving...');
		$.post(base_url + 'site-settings/receipt-template/set-default', {
			template_id: id
		}, function(resp) {
			if (resp && resp.success) {
				reloadReceiptPage();
			} else {
				$btn.prop('disabled', false).text('Set Default');
				alert((resp && resp.message) ? resp.message : 'Could not set default');
			}
		}, 'json').fail(function() {
			$btn.prop('disabled', false).text('Set Default');
			alert('Request failed');
		});
	});

	$(document).on('click', '.btn-customize-receipt', function() {
		var id = $(this).data('id') || 'tax_invoice';
		var preset = $(this).data('preset') || id;
		var tpl = findReceiptTpl(id) || { id: id, name: 'Invoice', page_size: 'a4', preset_key: preset };
		$('#receipt_edit_id').val(tpl.id || id);
		$('#receipt_edit_name').val(tpl.name || 'Invoice');
		$('#receipt_edit_page_size').val(tpl.page_size || 'a4');
		$('#receipt_edit_preset').val(tpl.preset_key || preset);
		var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('receiptCustomizeModal'));
		modal.show();
	});

	$('#receipt_save_customize_btn').on('click', function() {
		var id = $('#receipt_edit_id').val() || 'tax_invoice';
		var $btn = $(this).prop('disabled', true).text('Saving...');
		$.post(base_url + 'site-settings/receipt-template/save', {
			template_id: id,
			name: $('#receipt_edit_name').val(),
			page_size: $('#receipt_edit_page_size').val(),
			preset_key: $('#receipt_edit_preset').val() || 'tax_invoice',
			fields: JSON.stringify({})
		}, function(resp) {
			$btn.prop('disabled', false).text('Save template');
			if (resp && resp.success) {
				var modal = bootstrap.Modal.getInstance(document.getElementById('receiptCustomizeModal'));
				if (modal) modal.hide();
				reloadReceiptPage();
			} else {
				alert((resp && resp.message) ? resp.message : 'Save failed');
			}
		}, 'json').fail(function() {
			$btn.prop('disabled', false).text('Save template');
			alert('Request failed');
		});
	});
});
</script>
