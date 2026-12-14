<?php
	$locations = isset($locations) && is_array($locations) ? $locations : array();
	$schools = isset($schools) && is_array($schools) ? $schools : array();
?>
<div class="posb">
	<div class="posb-topbar">
		<div class="posb-topbar-left">
			<a href="<?php echo base_url('dashboard'); ?>" class="page-back-btn" title="Back" aria-label="Back">
				<i class="isax isax-arrow-left-2"></i>
			</a>
			<div>
				<h6 class="mb-0">POS Counter</h6>
				<small class="text-muted">Books · Notebooks · Stationery · Booksets</small>
			</div>
		</div>
		<div class="posb-topbar-right">
			<div class="posb-loc<?php echo !empty($staff_warehouse_locked) ? ' is-locked' : ''; ?>">
				<span class="posb-loc-icon"><i class="isax isax-house"></i></span>
				<span class="posb-loc-text">
					<span class="posb-loc-label">Warehouse <em>*</em></span>
					<select id="posLocation" class="posb-select2<?php echo !empty($staff_warehouse_locked) ? ' no-select2' : ''; ?>" title="Select warehouse" data-placeholder="Select warehouse"<?php echo !empty($staff_warehouse_locked) ? ' disabled' : ''; ?>>
						<?php if (empty($locations)): ?>
							<option value="">No assigned warehouse</option>
						<?php else: ?>
							<?php foreach ($locations as $i => $loc): ?>
								<option value="<?php echo (int)$loc['id']; ?>"<?php echo $i === 0 ? ' selected' : ''; ?>>
									<?php echo htmlspecialchars((string)$loc['name']); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
					<?php if (!empty($staff_warehouse_locked) && !empty($locations[0]['id'])): ?>
						<input type="hidden" id="posLocationLocked" value="<?php echo (int)$locations[0]['id']; ?>">
					<?php endif; ?>
				</span>
			</div>
			<a href="<?php echo base_url('pos-books/sales'); ?>" class="btn btn-outline-secondary btn-sm">
				<i class="isax isax-receipt-item me-1"></i>Sales
			</a>
		</div>
	</div>

	<div id="posMsg" class="posb-msg" role="status" aria-live="polite"></div>

	<div class="posb-grid" id="posGrid" data-pos-phase="browse">
		<section class="posb-catalog card" id="posCatalogPanel">
			<div class="posb-tabs">
				<button type="button" class="posb-tab active" data-pos-tab="booksets">
					<i class="isax isax-teacher"></i><span>Booksets</span>
				</button>
				<button type="button" class="posb-tab" data-pos-tab="products">
					<i class="isax isax-book"></i><span>Products</span>
				</button>
			</div>

			<div id="posTabProducts" class="posb-pane d-none">
				<?php
				if (!isset($pf_publishers)) { $pf_publishers = array(); }
				if (!isset($pf_boards)) { $pf_boards = array(); }
				if (!isset($pf_grades)) { $pf_grades = array(); }
				if (!isset($pf_ages)) { $pf_ages = array(); }
				if (!isset($pf_st_cats)) { $pf_st_cats = array(); }
				if (!isset($pf_st_brands)) { $pf_st_brands = array(); }
				if (!isset($pf_st_colours)) { $pf_st_colours = array(); }
				?>
				<div class="posb-search">
					<div class="posb-search-bar">
						<div class="posb-search-field">
							<i class="isax isax-search-normal-1"></i>
							<input type="text" id="posSearch" placeholder="Search name, SKU or ISBN" autocomplete="off">
						</div>
						<button type="button" class="posb-stock-chip" id="posFltInStockBtn" aria-pressed="false" title="Show only products with stock">
							<span class="posb-stock-dot"></span>
							<span>In stock</span>
						</button>
						<input type="checkbox" id="posFltInStock" class="visually-hidden" tabindex="-1">
					</div>

					<div class="posb-toolbar">
						<div class="posb-type-chips" id="posTypeChips" role="tablist" aria-label="Product type">
							<button type="button" class="posb-chip active" data-type="" role="tab" aria-selected="true">All</button>
							<button type="button" class="posb-chip" data-type="textbook" role="tab" aria-selected="false">Textbook</button>
							<button type="button" class="posb-chip" data-type="notebook" role="tab" aria-selected="false">Notebook</button>
							<button type="button" class="posb-chip" data-type="stationery" role="tab" aria-selected="false">Stationery</button>
							<button type="button" class="posb-chip" data-type="individual" role="tab" aria-selected="false">Individual</button>
						</div>
						<button type="button" class="posb-clear-filters d-none" id="posClearFilters" title="Clear filters">Clear</button>
					</div>

					<select id="posType" class="d-none" aria-hidden="true">
						<option value="">All types</option>
						<option value="textbook">Textbook</option>
						<option value="notebook">Notebook</option>
						<option value="stationery">Stationery</option>
						<option value="individual">Individual</option>
					</select>

					<div class="posb-filter-panel" id="posSubTextbook" hidden>
						<label class="posb-flt">
							<span>Publisher</span>
							<select id="posFltPublisher" class="posb-select2">
								<option value="">All</option>
								<?php foreach ($pf_publishers as $pub): ?>
									<option value="<?php echo (int)$pub['id']; ?>"><?php echo htmlspecialchars((string)$pub['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
						<label class="posb-flt">
							<span>Board</span>
							<select id="posFltBoard" class="posb-select2">
								<option value="">All</option>
								<?php foreach ($pf_boards as $b): ?>
									<option value="<?php echo (int)$b['id']; ?>"><?php echo htmlspecialchars((string)$b['board_name']); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
						<label class="posb-flt posb-flt-sm">
							<span>Type</span>
							<select id="posFltGradeAgeType" class="posb-select2">
								<option value="">Any</option>
								<option value="grade">Grade</option>
								<option value="age">Age</option>
							</select>
						</label>
						<label class="posb-flt" id="posFltGradeWrap" hidden>
							<span>Grade</span>
							<select id="posFltGrade" class="posb-select2">
								<option value="">All</option>
								<?php foreach ($pf_grades as $g): ?>
									<option value="<?php echo (int)$g['id']; ?>"><?php echo htmlspecialchars((string)$g['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
						<label class="posb-flt" id="posFltAgeWrap" hidden>
							<span>Age</span>
							<select id="posFltAge" class="posb-select2">
								<option value="">All</option>
								<?php foreach ($pf_ages as $a): ?>
									<option value="<?php echo (int)$a['id']; ?>"><?php echo htmlspecialchars((string)$a['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
					</div>

					<div class="posb-filter-panel" id="posSubNotebook" hidden>
						<label class="posb-flt">
							<span>Brand</span>
							<select id="posFltNotebookBrand" class="posb-select2">
								<option value="">All brands</option>
								<?php foreach ($pf_publishers as $pub): ?>
									<option value="<?php echo (int)$pub['id']; ?>"><?php echo htmlspecialchars((string)$pub['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
					</div>

					<div class="posb-filter-panel" id="posSubStationery" hidden>
						<label class="posb-flt">
							<span>Category</span>
							<select id="posFltCategory" class="posb-select2">
								<option value="">All</option>
								<?php foreach ($pf_st_cats as $cat): ?>
									<option value="<?php echo (int)$cat['id']; ?>"><?php echo htmlspecialchars((string)$cat['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
						<label class="posb-flt">
							<span>Brand</span>
							<select id="posFltBrand" class="posb-select2">
								<option value="">All</option>
								<?php foreach ($pf_st_brands as $br): ?>
									<option value="<?php echo (int)$br['id']; ?>"><?php echo htmlspecialchars((string)$br['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
						<label class="posb-flt">
							<span>Colour</span>
							<select id="posFltColour" class="posb-select2">
								<option value="">All</option>
								<?php foreach ($pf_st_colours as $cl): ?>
									<option value="<?php echo (int)$cl['id']; ?>"><?php echo htmlspecialchars((string)$cl['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
					</div>
				</div>
				<div id="posSearchResults" class="posb-results">
					<div class="posb-empty compact"><small class="text-muted">Loading products…</small></div>
				</div>
			</div>

			<div id="posTabBooksets" class="posb-pane">
				<div class="posb-search">
					<div class="posb-toolbar">
						<div class="posb-type-chips" id="posBooksetProductChips" role="tablist" aria-label="Bookset product type">
							<button type="button" class="posb-chip active" data-has-products="" role="tab" aria-selected="true">All</button>
							<button type="button" class="posb-chip" data-has-products="1" role="tab" aria-selected="false">With products</button>
							<button type="button" class="posb-chip" data-has-products="0" role="tab" aria-selected="false">Without products</button>
						</div>
						<button type="button" class="posb-clear-filters d-none" id="posClearBooksetFilters" title="Clear filters">Clear</button>
					</div>
					<input type="hidden" id="posBooksetHasProducts" value="">
					<div class="posb-filter-panel posb-bs-filter-panel" id="posBooksetFilters">
						<div class="posb-bs-search-row">
							<div class="posb-search-field">
								<i class="isax isax-search-normal-1"></i>
								<input type="text" id="posBooksetSearch" placeholder="Search bookset name" autocomplete="off">
							</div>
							<button type="button" class="posb-stock-chip" id="posBooksetSearchBtn" title="Search booksets">
								<i class="isax isax-search-normal-1"></i>
								<span>Search</span>
							</button>
						</div>
						<label class="posb-flt">
							<span>School <em>*</em></span>
							<select id="posSchool" class="posb-select2">
								<option value="">Select school</option>
								<?php foreach ($schools as $s): ?>
									<option value="<?php echo (int)$s['id']; ?>"><?php echo htmlspecialchars((string)$s['school_name']); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
						<label class="posb-flt">
							<span>Board</span>
							<select id="posBoard" class="posb-select2"><option value="">All boards</option></select>
						</label>
						<label class="posb-flt">
							<span>Class</span>
							<select id="posGrade" class="posb-select2"><option value="">All classes</option></select>
						</label>
					</div>
				</div>
				<div class="posb-bs-steps" id="posBooksetSteps">
					<div class="posb-bs-step is-active" id="posBooksetStep1" data-bs-step="1">
						<div class="posb-results-meta">
							<span id="posBooksetCount">Step 1 · Booksets</span>
							<span>Select one</span>
						</div>
						<div id="posBooksetList" class="posb-bs-list">
							<div class="posb-empty">
								<div class="posb-empty-icon"><i class="isax isax-teacher"></i></div>
								<div class="fw-semibold">Select a school</div>
								<small class="text-muted">Choose a school to load booksets</small>
							</div>
						</div>
					</div>
					<div class="posb-bs-step" id="posBooksetStep2" data-bs-step="2" hidden>
						<div class="posb-bs-step2-bar">
							<button type="button" class="posb-bs-back" id="posBooksetBackBtn" title="Back to booksets">
								<i class="isax isax-arrow-left-2"></i>
								<span>Back</span>
							</button>
							<div class="posb-bs-step2-title">
								<strong id="posBooksetDetailTitle">Packages</strong>
								<small id="posBooksetDetailHint">Select packages to add</small>
							</div>
						</div>
						<div id="posBooksetDetail" class="posb-bs-detail">
							<div class="posb-empty compact">
								<div class="posb-empty-icon sm"><i class="isax isax-box"></i></div>
								<small class="text-muted">Select a bookset to view packages</small>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<section class="posb-order-review card" id="posOrderReviewPanel" hidden data-review-mode="cart">
			<div class="posb-order-review-head">
				<div>
					<h6 class="mb-0" id="posOrderReviewTitle">Your order</h6>
					<small class="text-muted" id="posOrderReviewCount">0 items</small>
				</div>
				<button type="button" class="btn btn-outline-secondary btn-sm" id="posBackToProducts" title="Go back to product selection">
					<i class="isax isax-arrow-left-2 me-1"></i>Add products
				</button>
			</div>
			<div class="posb-order-review-body" id="posOrderReviewList">
				<div class="posb-empty compact">
					<div class="posb-empty-icon sm"><i class="isax isax-shopping-cart"></i></div>
					<small class="text-muted">Cart is empty</small>
				</div>
			</div>
			<div class="posb-order-review-bottom" id="posOrderReviewBottom">
				<div class="posb-order-review-body posb-order-summary-body" id="posOrderSummaryPanel" hidden>
					<div class="posb-summary" id="posCheckoutSummary"></div>
				</div>
				<div class="posb-order-review-foot" id="posOrderReviewFoot">
					<div class="posb-total-row"><span>Subtotal</span><strong id="posOrderReviewSubtotal">₹0.00</strong></div>
					<div class="posb-total-row muted" id="posOrderReviewTaxableRow" style="display:none"><span>Taxable</span><strong id="posOrderReviewTaxable">₹0.00</strong></div>
					<div class="posb-total-row muted" id="posOrderReviewGstRow" style="display:none"><span>GST</span><strong id="posOrderReviewGst">₹0.00</strong></div>
					<div class="posb-total-row muted" id="posOrderReviewDiscRow" style="display:none"><span id="posOrderReviewDiscLabel">Discount</span><strong id="posOrderReviewDisc">−₹0.00</strong></div>
					<div class="posb-total-row muted" id="posOrderReviewShipRow" style="display:none"><span>Shipping</span><strong id="posOrderReviewShip">₹0.00</strong></div>
					<div class="posb-total-row payable" id="posOrderReviewPayableRow"><span>Payable</span><strong id="posOrderReviewPayable">₹0.00</strong></div>
					<small class="text-muted" id="posOrderReviewFootHint">Use checkout on the right to continue</small>
				</div>
			</div>
		</section>

		<aside class="posb-cart card">
			<div class="posb-cart-head" id="posCartHead">
				<div class="posb-cart-head-browse" id="posCartHeadBrowse">
				<div>
					<h6 class="mb-0">Current Sale</h6>
					<small class="text-muted" id="posCartCount">0 items</small>
				</div>
				<button type="button" class="btn btn-link btn-sm text-danger p-0" id="posClearCart" title="Clear cart">Clear</button>
				</div>
				<div class="posb-checkout-chosen" id="posCartHeadCheckout" hidden>
					<button type="button" class="posb-checkout-back" id="posCheckoutHeadBack" data-checkout-back="1" title="Back">
						<i class="isax isax-arrow-left-2"></i>
						<span>Back</span>
					</button>
					<div class="posb-checkout-chosen-copy">
						<small id="posCheckoutHeadStep">Step 2 · Details</small>
						<strong id="posCheckoutChosenLabel">—</strong>
					</div>
				</div>
			</div>

			<div id="posCart" class="posb-cart-body">
				<div class="posb-empty compact">
					<div class="posb-empty-icon sm"><i class="isax isax-shopping-cart"></i></div>
					<small class="text-muted">Cart is empty</small>
				</div>
			</div>

			<div class="posb-cart-foot" id="posCartFoot" data-checkout-step="1">
				<input type="hidden" id="posSaleMode" value="">
				<input type="hidden" id="posCheckoutStep" value="1">
				<input type="hidden" id="posDeliverMode" value="">

				<div class="posb-checkout-steps" id="posCheckoutSteps" aria-hidden="true" data-max-step="3">
					<div class="posb-checkout-step is-active" data-step-dot="1">
						<span class="posb-checkout-step-dot">1</span>
						<span class="posb-checkout-step-label" data-step-label>Type</span>
					</div>
					<span class="posb-checkout-step-line" data-step-line="2"></span>
					<div class="posb-checkout-step" data-step-dot="2">
						<span class="posb-checkout-step-dot">2</span>
						<span class="posb-checkout-step-label" data-step-label>Details</span>
					</div>
					<span class="posb-checkout-step-line" data-step-line="3"></span>
					<div class="posb-checkout-step" data-step-dot="3">
						<span class="posb-checkout-step-dot">3</span>
						<span class="posb-checkout-step-label" data-step-label>Summary</span>
					</div>
					<span class="posb-checkout-step-line" data-step-line="4" hidden></span>
					<div class="posb-checkout-step" data-step-dot="4" hidden>
						<span class="posb-checkout-step-dot">4</span>
						<span class="posb-checkout-step-label" data-step-label>Pay</span>
					</div>
					<span class="posb-checkout-step-line" data-step-line="5" hidden></span>
					<div class="posb-checkout-step" data-step-dot="5" hidden>
						<span class="posb-checkout-step-dot">5</span>
						<span class="posb-checkout-step-label" data-step-label>Done</span>
					</div>
				</div>

				<div class="posb-checkout-pane is-active" id="posCheckoutStep1" data-checkout-pane="1">
					<div class="posb-checkout-scroll">
						<div class="posb-pay-label">Step 1 · Checkout type <span class="posb-req">*</span></div>
						<div class="posb-mode" id="posSaleModeChips" role="radiogroup" aria-label="Checkout type">
							<button type="button" class="posb-mode-btn posb-mode-deliver" data-mode="order_deliver_pay" title="Deliver and collect payment now at the counter">
								<span class="posb-mode-ico"><i class="isax isax-tick-circle"></i></span>
								<span class="posb-mode-copy">
									<strong>Deliver + pay</strong>
									<small>At counter</small>
								</span>
							</button>
							<button type="button" class="posb-mode-btn posb-mode-order" data-mode="order_only" title="Place order only — payment and delivery pending">
								<span class="posb-mode-ico"><i class="isax isax-document-text"></i></span>
								<span class="posb-mode-copy">
									<strong>Order only</strong>
									<small>Pay later</small>
								</span>
							</button>
							<button type="button" class="posb-mode-btn posb-mode-pay" data-mode="order_pay" title="Collect payment now — deliver later">
								<span class="posb-mode-ico"><i class="isax isax-card"></i></span>
								<span class="posb-mode-copy">
									<strong>Pay now</strong>
									<small>Deliver later</small>
								</span>
							</button>
						</div>
						<div class="posb-mode-hint" id="posSaleModeHint">Select a checkout type to continue</div>
					</div>
					<button type="button" class="btn btn-primary posb-checkout-btn" data-checkout-next="2" disabled id="posCheckoutContinue">
						<span class="posb-checkout-label">Continue<i class="isax isax-arrow-right-3"></i></span>
					</button>
				</div>

				<div class="posb-checkout-pane" id="posCheckoutStep2" data-checkout-pane="2" hidden>
					<div class="posb-checkout-scroll">
					<div class="posb-pay-label">Customer</div>
					<div class="posb-customer posb-customer-stack" id="posCustomerSimple">
						<div class="posb-field posb-customer-phone-wrap">
							<label for="posCustomerPhone">Phone <span class="posb-req">*</span></label>
							<input type="text" id="posCustomerPhone" class="form-control form-control-sm" placeholder="10-digit mobile" inputmode="tel" autocomplete="tel" maxlength="15">
							<div class="posb-customer-suggest" id="posCustomerSuggest" hidden></div>
							<input type="hidden" id="posCustomerUserId" value="0">
						</div>
						<div class="posb-field">
							<label for="posCustomerName">Customer name <span class="posb-req">*</span></label>
							<input type="text" id="posCustomerName" class="form-control form-control-sm" placeholder="Name (new or selected)" autocomplete="name">
						</div>
					</div>
					<small class="posb-customer-hint" id="posCustomerHint">Enter phone to pick an existing customer, or continue to add a new one.</small>

					<div id="posOrderOnlyBlock" class="posb-order-only is-hidden">
						<div class="posb-pay-label">Student details</div>
						<div class="posb-student-grid">
							<div class="posb-field">
								<label for="posStuFirst">First name <span id="posStuFirstReq" class="posb-req">*</span><span id="posStuFirstOpt" class="posb-opt is-hidden">(optional)</span></label>
								<input type="text" id="posStuFirst" class="form-control form-control-sm" autocomplete="off">
							</div>
							<div class="posb-field">
								<label for="posStuLast">Last name <span id="posStuLastReq" class="posb-req">*</span><span id="posStuLastOpt" class="posb-opt is-hidden">(optional)</span></label>
								<input type="text" id="posStuLast" class="form-control form-control-sm" autocomplete="off">
							</div>
							<div class="posb-field">
								<label for="posStuDob">Date of birth <span class="posb-opt">(optional)</span></label>
								<input type="date" id="posStuDob" class="form-control form-control-sm" max="">
							</div>
							<div class="posb-field">
								<label for="posStuRoll">Roll no <span class="posb-opt">(optional)</span></label>
								<input type="text" id="posStuRoll" class="form-control form-control-sm" inputmode="numeric" autocomplete="off">
							</div>
						</div>

						<div class="posb-pay-label" id="posDeliverLabel">Delivery <span class="posb-req">*</span></div>
						<div class="posb-deliver" id="posDeliverChips" role="radiogroup" aria-label="Delivery">
							<button type="button" class="posb-deliver-btn posb-deliver-school" data-deliver="school" title="Deliver at school">
								<span class="posb-deliver-ico"><i class="isax isax-teacher"></i></span>
								<span class="posb-deliver-copy"><strong>At school</strong><small>School delivery</small></span>
							</button>
							<button type="button" class="posb-deliver-btn posb-deliver-store" data-deliver="store" title="Pickup at store">
								<span class="posb-deliver-ico"><i class="isax isax-shop"></i></span>
								<span class="posb-deliver-copy"><strong>At store</strong><small>Store pickup</small></span>
							</button>
							<button type="button" class="posb-deliver-btn posb-deliver-stall" data-deliver="stall" title="Pickup at stall">
								<span class="posb-deliver-ico"><i class="isax isax-shop-add"></i></span>
								<span class="posb-deliver-copy"><strong>At stall</strong><small>Stall pickup</small></span>
							</button>
							<button type="button" class="posb-deliver-btn posb-deliver-home" data-deliver="home" title="Home delivery — address next">
								<span class="posb-deliver-ico"><i class="isax isax-home-2"></i></span>
								<span class="posb-deliver-copy"><strong>At home</strong><small>Needs address</small></span>
							</button>
						</div>
					</div>

					<div id="posPayHostDetails">
					<div id="posPayBlock" class="is-hidden">
						<div class="posb-pay-label">How are they paying? <span class="posb-req">*</span></div>
						<div class="posb-pay-channel" id="posPayChannelChips" role="radiogroup" aria-label="Payment type">
							<button type="button" class="posb-pay-channel-btn posb-pay-ch-online" data-pay-channel="online" title="Online payment gateway">
								<span class="posb-pay-channel-ico"><i class="isax isax-global"></i></span>
								<span class="posb-pay-channel-copy">
									<strong>Online Payment</strong>
									<small>Pay via gateway</small>
								</span>
							</button>
							<button type="button" class="posb-pay-channel-btn posb-pay-ch-mark" data-pay-channel="mark" title="Record cash, UPI scanner, or card machine">
								<span class="posb-pay-channel-ico"><i class="isax isax-tick-circle"></i></span>
								<span class="posb-pay-channel-copy">
									<strong>Offline payment</strong>
									<small>Cash · UPI Scanner · Card Machine</small>
								</span>
							</button>
						</div>
						<input type="hidden" id="posPayChannel" value="">

						<div id="posPayOnlinePanel" class="posb-pay-online is-hidden">
							<div class="posb-pay-online-note" id="posPayOnlineNote">
								<strong>Online payment</strong>
								<span id="posPayOnlineHint">Customer will pay via the configured gateway.</span>
							</div>
						</div>
						<form method="post" id="posCcavenueForm" action="<?php echo htmlspecialchars(base_url('pos-books/ccavenue-pay'), ENT_QUOTES, 'UTF-8'); ?>" style="display:none;">
							<input type="hidden" name="merchant_id" value="">
							<input type="hidden" name="tid" value="">
							<input type="hidden" name="order_id" value="">
							<input type="hidden" name="amount" value="">
							<input type="hidden" name="currency" value="INR">
							<input type="hidden" name="redirect_url" value="">
							<input type="hidden" name="cancel_url" value="">
							<input type="hidden" name="language" value="EN">
							<input type="hidden" name="billing_name" value="">
							<input type="hidden" name="billing_address" value="">
							<input type="hidden" name="billing_city" value="">
							<input type="hidden" name="billing_state" value="">
							<input type="hidden" name="billing_zip" value="">
							<input type="hidden" name="billing_country" value="India">
							<input type="hidden" name="billing_tel" value="">
							<input type="hidden" name="billing_email" value="">
							<input type="hidden" name="delivery_name" value="">
							<input type="hidden" name="delivery_address" value="">
							<input type="hidden" name="delivery_city" value="">
							<input type="hidden" name="delivery_state" value="">
							<input type="hidden" name="delivery_zip" value="">
							<input type="hidden" name="delivery_country" value="India">
							<input type="hidden" name="delivery_tel" value="">
							<input type="hidden" name="merchant_param1" value="">
							<input type="hidden" name="merchant_param2" value="">
							<input type="hidden" name="customer_identifier" value="">
						</form>

						<div id="posPayMarkPanel" class="is-hidden">
							<div class="posb-pay-label">Tender <span class="posb-req">*</span></div>
				<div class="posb-pay" id="posPayChips">
								<button type="button" class="posb-pay-btn posb-pay-cash active" data-pay="cash"><i class="isax isax-money"></i><span>Cash</span></button>
								<button type="button" class="posb-pay-btn posb-pay-upi" data-pay="upi"><i class="isax isax-scan-barcode"></i><span>UPI Scanner</span></button>
								<button type="button" class="posb-pay-btn posb-pay-card" data-pay="card"><i class="isax isax-card"></i><span>Card Machine</span></button>
				</div>
				<select id="posPayment" class="d-none" aria-hidden="true">
								<option value="cash" selected>Cash</option>
								<option value="upi">UPI Scanner</option>
								<option value="card">Card Machine</option>
				</select>
							<div class="posb-pay-label">Payment information</div>
							<div class="posb-pay-info">
								<div class="posb-field posb-pay-info-full">
									<label for="posPayAmtReceived">Amount received (₹) · rounded</label>
									<input type="number" id="posPayAmtReceived" class="form-control form-control-sm" min="0" step="1" placeholder="Payable amount" readonly tabindex="-1">
								</div>
							</div>
						</div>

						<div id="posEditPaymentPanel" class="posb-edit-pay is-hidden">
							<div class="posb-pay-label">Order payment</div>
							<div class="posb-edit-pay-grid">
								<div><span class="text-muted">Already paid</span><strong id="posEditAlreadyPaid">₹0</strong></div>
								<div><span class="text-muted">New total</span><strong id="posEditNewTotal">₹0</strong></div>
							</div>
							<div id="posEditDueWrap" class="posb-edit-pay-due is-hidden">
								<span>Amount due</span>
								<strong id="posEditDue">₹0</strong>
							</div>
							<div id="posEditRefundWrap" class="posb-edit-pay-refund is-hidden">
								<div class="d-flex justify-content-between align-items-center gap-2">
									<span>Refund due <strong id="posEditRefund">₹0</strong></span>
									<label class="posb-edit-refund-mark mb-0">
										<input type="checkbox" id="posEditMarkRefunded"> Mark refunded
									</label>
								</div>
							</div>
							<p class="posb-edit-pay-note mb-0">Order number stays the same. Stock is not changed until Processing.</p>
						</div>

				<div class="posb-discount">
							<input type="hidden" id="posDiscountType" value="amount">
							<table class="posb-discount-table" aria-label="Order discount">
								<thead>
									<tr>
										<th scope="col">Type</th>
										<th scope="col">%</th>
										<th scope="col">Amount</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td class="posb-discount-type-cell">Order Discount</td>
										<td>
											<input type="number" id="posDiscountPct" class="form-control form-control-sm" min="0" max="100" step="0.01" value="" placeholder="" inputmode="decimal">
										</td>
										<td>
											<input type="number" id="posDiscount" class="form-control form-control-sm" min="0" step="0.01" value="" placeholder="" inputmode="decimal">
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
					</div>
				</div>

					<button type="button" class="btn btn-primary posb-checkout-btn" data-checkout-next="3" id="posCheckoutContinue2">
						<span class="posb-checkout-label" id="posStep2NextLabel">Continue<i class="isax isax-arrow-right-3"></i></span>
					</button>
				</div>

				<div class="posb-checkout-pane" id="posCheckoutStep3Address" data-checkout-pane="3a" hidden>
					<div class="posb-checkout-scroll">
					<div id="posShipAddress" class="posb-ship">
						<div id="posSavedAddrWrap" class="posb-saved-addr is-hidden">
							<div class="posb-pay-label">Saved addresses</div>
							<div class="posb-saved-addr-list" id="posSavedAddrList" role="radiogroup" aria-label="Saved addresses"></div>
							<button type="button" class="posb-saved-addr-new" id="posSavedAddrNew" data-addr-id="0">
								<strong>+ New address</strong>
								<small>Enter a different shipping address</small>
							</button>
							<input type="hidden" id="posShipAddressId" value="0">
						</div>
						<div class="posb-ship-grid" id="posShipFormGrid">
							<div class="posb-field">
								<label for="posShipName">Name <span class="posb-req">*</span></label>
								<input type="text" id="posShipName" class="form-control form-control-sm" autocomplete="name">
							</div>
							<div class="posb-field">
								<label for="posShipMobile">Mobile no <span class="posb-req">*</span></label>
								<input type="text" id="posShipMobile" class="form-control form-control-sm" inputmode="tel" autocomplete="tel">
							</div>
							<div class="posb-field">
								<label for="posShipPincode">Pincode <span class="posb-req">*</span></label>
								<input type="text" id="posShipPincode" class="form-control form-control-sm" inputmode="numeric" maxlength="10">
							</div>
							<div class="posb-field">
								<label for="posShipState">State <span class="posb-req">*</span></label>
								<select id="posShipState" class="form-select form-select-sm">
									<option value="">Select state</option>
								</select>
							</div>
							<div class="posb-field">
								<label for="posShipCity">City <span class="posb-req">*</span></label>
								<select id="posShipCity" class="form-select form-select-sm" disabled>
									<option value="">Select city</option>
								</select>
							</div>
							<div class="posb-field posb-field-full">
								<label for="posShipAddressLine">Full address <span class="posb-req">*</span></label>
								<textarea id="posShipAddressLine" class="form-control form-control-sm posb-ship-address" rows="4" placeholder="House no., Building Name, Area"></textarea>
								<small class="posb-ship-charge-hint" id="posShipChargeHint"></small>
							</div>
							<div class="posb-field">
								<label for="posShipLandmark">Landmark <span class="posb-opt">(optional)</span></label>
								<input type="text" id="posShipLandmark" class="form-control form-control-sm">
							</div>
							<div class="posb-field">
								<label for="posShipAltMobile">Alternate mobile <span class="posb-opt">(optional)</span></label>
								<input type="text" id="posShipAltMobile" class="form-control form-control-sm" inputmode="tel">
							</div>
						</div>
					</div>
					</div>
					<button type="button" class="btn btn-primary posb-checkout-btn" data-checkout-next="4" id="posCheckoutContinue3">
						<span class="posb-checkout-label" id="posStep3NextLabel">Continue<i class="isax isax-arrow-right-3"></i></span>
					</button>
				</div>

				<div class="posb-checkout-pane" id="posCheckoutStepPayment" data-checkout-pane="payment" hidden>
					<div class="posb-checkout-scroll">
						<div id="posPayHostPayment"></div>
					</div>
					<button type="button" class="btn btn-primary posb-checkout-btn" data-checkout-next="5" data-checkout-force-summary="1" id="posCheckoutContinuePay">
						<span class="posb-checkout-label">Continue to summary<i class="isax isax-arrow-right-3"></i></span>
					</button>
				</div>

				<div class="posb-checkout-pane" id="posCheckoutStep3Summary" data-checkout-pane="summary" hidden>
					<div class="posb-pay-label">Ready to place</div>
					<p class="posb-summary-side-hint">Review the order summary on the left, then confirm below.</p>
				<div class="posb-totals">
					<div class="posb-total-row"><span>Subtotal</span><strong id="posSubtotal">₹0.00</strong></div>
						<div class="posb-total-row muted" id="posTaxableRow" style="display:none"><span>Taxable</span><strong id="posTaxableVal">₹0.00</strong></div>
						<div class="posb-total-row muted" id="posGstRow" style="display:none"><span>GST</span><strong id="posGstVal">₹0.00</strong></div>
						<div class="posb-total-row muted" id="posDiscountRow"><span id="posDiscountRowLabel">Discount</span><strong id="posDiscountVal">−₹0.00</strong></div>
						<div class="posb-total-row muted" id="posShipChargeRow" style="display:none"><span>Shipping</span><strong id="posShipChargeVal">₹0.00</strong></div>
					<div class="posb-total-row payable"><span>Payable</span><strong id="posPayable">₹0.00</strong></div>
				</div>
				<button type="button" id="posCheckoutBtn" class="btn btn-primary posb-checkout-btn">
						<span class="posb-checkout-label" id="posCheckoutLabel"><i class="isax isax-tick-circle me-1"></i>Complete Sale</span>
					<span class="posb-checkout-amt" id="posCheckoutAmt">₹0.00</span>
				</button>
				</div>
			</div>
		</aside>
	</div>
</div>

<div class="modal fade" id="posInvoicePrintModal" tabindex="-1" aria-labelledby="posInvoicePrintModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 920px;">
		<div class="modal-content">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="posInvoicePrintModalLabel">Invoice</h6>
				<div class="d-flex align-items-center gap-2 ms-auto">
					<button type="button" class="btn btn-sm btn-primary" id="posInvoicePrintBtn">
						<i class="fa fa-print me-1"></i>Print
					</button>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
			</div>
			<div class="modal-body p-0" style="height: 78vh; background: #f8fafc;">
				<iframe id="posInvoicePrintFrame" title="Invoice preview" style="width:100%;height:100%;border:0;display:block;background:#fff;"></iframe>
			</div>
		</div>
	</div>
</div>

<style>
.posb {
	--posb-accent: var(--vendor-sidebar-bg, var(--vendor-primary, #4f46e5));
	--posb-border: #e2e8f0;
	--posb-soft: #f8fafc;
	--posb-text: #0f172a;
	--posb-muted: #64748b;
	--posb-shell-offset: 108px;
	--posb-ctrl-h: 30px;
	margin: -0.35rem 0 0;
	display: flex;
	flex-direction: column;
	height: calc(100dvh - var(--posb-shell-offset));
	max-height: calc(100dvh - var(--posb-shell-offset));
	overflow: hidden;
	gap: 0.45rem;
}
.page-wrapper .content:has(> .posb) {
	overflow: hidden;
	padding-top: 0.65rem !important;
	padding-bottom: 0.35rem !important;
}
.posb-topbar {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.5rem;
	flex-wrap: nowrap;
	margin-bottom: 0;
	flex: 0 0 auto;
	min-height: 0;
}
.posb-topbar-left h6 {
	font-size: 0.95rem;
	line-height: 1.15;
}
.posb-topbar-left small {
	font-size: 0.68rem;
	line-height: 1.1;
}
.posb-topbar-left, .posb-topbar-right {
	display: flex;
	align-items: center;
	gap: 0.65rem;
	flex-wrap: wrap;
}
.posb-loc {
	display: inline-flex;
	align-items: center;
	gap: 0.55rem;
	background: #fff;
	border: 1px solid var(--posb-border);
	border-radius: 10px;
	padding: 0.28rem 0.45rem 0.28rem 0.4rem;
	min-width: 260px;
	max-width: 320px;
	margin: 0;
	cursor: default;
	box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
	transition: border-color .15s, box-shadow .15s;
}
.posb-loc:focus-within {
	border-color: var(--posb-accent);
	box-shadow: 0 0 0 3px color-mix(in srgb, var(--posb-accent) 16%, transparent);
}
.posb-loc-icon {
	width: 30px;
	height: 30px;
	border-radius: 8px;
	background: color-mix(in srgb, var(--posb-accent) 12%, #fff);
	color: var(--posb-accent);
	display: grid;
	place-items: center;
	flex: 0 0 30px;
	font-size: 0.95rem;
}
.posb-loc-text {
	display: flex;
	flex-direction: column;
	min-width: 0;
	flex: 1;
	gap: 0.05rem;
	line-height: 1.1;
}
.posb-loc-label {
	font-size: 0.62rem;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: .05em;
	color: var(--posb-muted);
}
.posb-loc-label em {
	color: #dc2626;
	font-style: normal;
	font-weight: 800;
}
.posb-loc .select2-container,
.posb-loc-text > .select2-container {
	width: 100% !important;
	display: block !important;
	position: relative !important;
	height: auto !important;
	clip: auto !important;
	clip-path: none !important;
	overflow: visible !important;
	margin: 0 !important;
	padding: 0 !important;
	opacity: 1 !important;
	visibility: visible !important;
	pointer-events: auto !important;
	z-index: auto !important;
}
.posb-loc.is-locked #posLocation {
	display: block !important;
	width: 100% !important;
	border: 0 !important;
	background: transparent !important;
	box-shadow: none !important;
	padding: 0 !important;
	min-height: 28px;
	height: 28px;
	line-height: 28px;
	font-size: 0.82rem;
	font-weight: 650;
	color: var(--posb-text);
	appearance: none;
	-webkit-appearance: none;
	pointer-events: none;
	cursor: default;
}
.posb-loc .select2-container .select2-selection--single {
	min-height: 28px !important;
	height: 28px !important;
	border: 0 !important;
	background: transparent !important;
	box-shadow: none !important;
	border-radius: 0 !important;
}
.posb-loc .select2-container .select2-selection--single .select2-selection__rendered {
	padding-left: 0 !important;
	padding-right: 1.4rem !important;
	line-height: 28px !important;
	font-size: 0.82rem !important;
	font-weight: 650 !important;
	color: var(--posb-text) !important;
}
.posb-loc .select2-container .select2-selection--single .select2-selection__arrow {
	height: 26px !important;
	right: 0 !important;
}
.posb-loc .select2-container.select2-container--focus .select2-selection--single,
.posb-loc .select2-container.select2-container--open .select2-selection--single {
	border: 0 !important;
	box-shadow: none !important;
}
.posb-results-meta {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 0.35rem 0.55rem;
	font-size: 0.72rem;
	color: var(--posb-muted);
	border-bottom: 1px solid #e8eef5;
	background: #fff;
	position: sticky;
	top: 0;
	z-index: 1;
}
.posb-wh-line {
	display: flex;
	flex-wrap: wrap;
	gap: 0.2rem;
	margin-top: 0.2rem;
}
.posb-wh-pill {
	font-size: 0.6rem;
	font-weight: 650;
	padding: 0.05rem 0.35rem;
	border-radius: 999px;
	background: #f1f5f9;
	color: #334155;
	border: 1px solid #e2e8f0;
}
.posb-wh-pill.has { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
.posb-wh-pill.zero { opacity: .5; }

.posb-grid {
	display: grid;
	grid-template-columns: minmax(0, 1fr) minmax(280px, 360px);
	gap: 0.55rem;
	align-items: stretch;
	flex: 1 1 auto;
	min-height: 0;
	height: 100%;
	overflow: hidden;
}
/* Portrait / narrow tablet: keep viewport shell so product list scrolls internally */
@media (max-width: 991.98px) {
	.posb {
		--posb-shell-offset: 96px;
		height: calc(100dvh - var(--posb-shell-offset));
		max-height: calc(100dvh - var(--posb-shell-offset));
		overflow: hidden;
	}
	.page-wrapper .content:has(> .posb) {
		overflow: hidden;
		padding-top: 0.45rem !important;
		padding-bottom: 0.25rem !important;
	}
	.posb-grid {
		grid-template-columns: 1fr;
		grid-template-rows: minmax(0, 1fr) minmax(200px, 34%);
		height: 100%;
		max-height: 100%;
		overflow: hidden;
		gap: 0.45rem;
	}
	.posb-catalog,
	.posb-cart,
	.posb-order-review {
		height: 100%;
		max-height: 100%;
		min-height: 0;
		overflow: hidden;
	}
	.posb-grid[data-pos-phase="checkout"] {
		grid-template-rows: minmax(0, 1fr) minmax(240px, 42%);
	}
	.posb-results,
	.posb-bs-list,
	.posb-bs-detail,
	.posb-bs-pkg-scroll,
	.posb-cart-body {
		overflow-y: auto;
		-webkit-overflow-scrolling: touch;
		overscroll-behavior: contain;
	}
}

.posb .card {
	border: 1px solid var(--posb-border);
	border-radius: 12px;
	box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
	overflow: hidden;
}
.posb-catalog {
	display: flex;
	flex-direction: column;
	min-height: 0;
	height: 100%;
	max-height: 100%;
	overflow: hidden;
}
.posb-grid[data-pos-phase="checkout"] .posb-catalog { display: none !important; }
.posb-grid[data-pos-phase="browse"] .posb-order-review { display: none !important; }
.posb-order-review {
	display: flex;
	flex-direction: column;
	min-height: 0;
	height: 100%;
	max-height: 100%;
	overflow: hidden;
}
.posb-order-review[hidden] { display: none !important; }
.posb-order-review-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.5rem;
	padding: 0.5rem 0.7rem;
	background: #f8fafc;
	border-bottom: 1px solid var(--posb-border);
	flex: 0 0 auto;
}
.posb-order-review-body {
	flex: 1 1 auto;
	min-height: 0;
	overflow: auto;
	padding: 0.5rem 0.7rem;
}
.posb-order-review-foot {
	flex: 0 0 auto;
	border-top: 1px solid var(--posb-border);
	padding: 0.5rem 0.7rem 0.6rem;
	background: #f8fafc;
}
.posb-order-review-foot .posb-total-row {
	margin-bottom: 0.25rem;
}
.posb-order-review .posb-cart-line.is-bookset {
	pointer-events: auto;
}
.posb-order-review .posb-cart-line.is-bookset .posb-cart-line-bot {
	display: flex !important;
	justify-content: flex-end;
	margin-top: 0.25rem;
}
.posb-order-review .posb-cart-line:not(.is-bookset) .posb-cart-line-bot {
	display: grid !important;
	pointer-events: auto;
	align-items: center;
	column-gap: 0.35rem;
}
.posb-order-review .posb-cart-line:not(.is-bookset) .posb-qty {
	pointer-events: auto;
}
.posb-order-review .posb-cart-line:not(.is-bookset) .posb-cart-qty-pill {
	display: none;
}
.posb-cart-stock {
	display: inline-flex;
	vertical-align: middle;
	margin: 0;
	flex: 0 0 auto;
}
.posb-cart-stock-row {
	display: none;
}
.posb-cart-qty-pill {
	display: none;
	margin-left: 0.3rem;
	font-size: 0.62rem;
	font-weight: 750;
	color: #475569;
	background: #f1f5f9;
	border-radius: 999px;
	padding: 0.08rem 0.35rem;
}
.posb-order-review .posb-cart-line.is-bookset .posb-cart-qty-pill {
	display: inline-flex;
	vertical-align: middle;
}
.posb-order-review .posb-cart-meta .posb-stock,
.posb-order-review .posb-cart-pkg-meta .posb-stock,
.posb-order-review .posb-cart-makeable {
	display: inline-flex;
	vertical-align: middle;
}
.posb-cart-meta {
	display: flex;
	flex-wrap: wrap;
	align-items: center;
	gap: 0.15rem 0.2rem;
}
.posb-grid[data-pos-phase="checkout"] .posb-cart-body,
.posb-cart:has(.posb-cart-foot[data-checkout-pane="details"]) .posb-cart-body,
.posb-cart:has(.posb-cart-foot[data-checkout-pane="address"]) .posb-cart-body,
.posb-cart:has(.posb-cart-foot[data-checkout-pane="payment"]) .posb-cart-body,
.posb-cart:has(.posb-cart-foot[data-checkout-pane="summary"]) .posb-cart-body {
	display: none !important;
}
.posb-cart-head-browse {
	display: flex;
	align-items: center;
	justify-content: space-between;
	width: 100%;
	gap: 0.5rem;
}
.posb-cart-head-browse[hidden],
.posb-cart-head .posb-checkout-chosen[hidden] {
	display: none !important;
}
.posb-cart-head .posb-checkout-chosen {
	width: 100%;
	margin: 0;
	padding: 0;
	border: 0;
	background: transparent;
	border-radius: 0;
}
.posb-tabs {
	display: flex;
	gap: 0.25rem;
	padding: 0.35rem 0.55rem 0;
	background: var(--posb-soft);
	border-bottom: 1px solid var(--posb-border);
	flex: 0 0 auto;
}
.posb-tab {
	border: 0;
	background: transparent;
	color: var(--posb-muted);
	font-size: 0.78rem;
	font-weight: 600;
	padding: 0.38rem 0.7rem;
	border-radius: 8px 8px 0 0;
	display: inline-flex;
	align-items: center;
	gap: 0.35rem;
	cursor: pointer;
}
.posb-tab.active {
	background: #fff;
	color: var(--posb-text);
	box-shadow: 0 -1px 0 #fff;
	border: 1px solid var(--posb-border);
	border-bottom-color: #fff;
	margin-bottom: -1px;
}
.posb-pane {
	display: flex;
	flex-direction: column;
	flex: 1;
	min-height: 0;
	padding: 0.45rem 0.55rem;
	background: #fff;
	overflow: hidden;
}
.posb-search {
	margin-bottom: 0.35rem;
	display: flex;
	flex-direction: column;
	gap: 0.3rem;
	flex: 0 0 auto;
}
.posb-search-bar {
	display: flex;
	align-items: stretch;
	gap: 0.35rem;
}
.posb-search-field {
	display: flex;
	align-items: center;
	gap: 0.4rem;
	flex: 1;
	min-width: 0;
	border: 1px solid var(--posb-border);
	border-radius: 8px;
	padding: 0.28rem 0.55rem;
	min-height: var(--posb-ctrl-h);
	height: var(--posb-ctrl-h);
	background: var(--posb-soft);
	transition: border-color .15s, box-shadow .15s, background .15s;
}
.posb-search-field:focus-within {
	border-color: var(--posb-accent);
	background: #fff;
	box-shadow: 0 0 0 3px color-mix(in srgb, var(--posb-accent) 16%, transparent);
}
.posb-search-field i { color: var(--posb-muted); font-size: 0.9rem; flex: 0 0 auto; }
.posb-search-field input {
	border: 0;
	outline: none;
	width: 100%;
	min-width: 0;
	font-size: 0.8rem;
	line-height: 1.2;
	background: transparent;
	color: var(--posb-text);
}
.posb-search-field input::placeholder { color: #94a3b8; }
.posb-stock-chip {
	display: inline-flex;
	align-items: center;
	gap: 0.3rem;
	flex: 0 0 auto;
	border: 1px solid var(--posb-border);
	background: #fff;
	color: #475569;
	border-radius: 8px;
	padding: 0 0.6rem;
	min-height: var(--posb-ctrl-h);
	height: var(--posb-ctrl-h);
	font-size: 0.7rem;
	font-weight: 650;
	cursor: pointer;
	white-space: nowrap;
	transition: background .15s, border-color .15s, color .15s;
}
.posb-stock-chip:hover { border-color: #cbd5e1; background: var(--posb-soft); }
.posb-stock-chip.is-on {
	background: #ecfdf5;
	border-color: #6ee7b7;
	color: #047857;
}
.posb-stock-dot {
	width: 7px;
	height: 7px;
	border-radius: 50%;
	background: #cbd5e1;
	flex: 0 0 auto;
}
.posb-stock-chip.is-on .posb-stock-dot { background: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18); }
.posb-toolbar {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.5rem;
}
.posb-type-chips {
	display: inline-flex;
	flex-wrap: nowrap;
	gap: 0;
	padding: 3px;
	background: var(--posb-soft);
	border: 1px solid var(--posb-border);
	border-radius: 10px;
	overflow-x: auto;
	max-width: 100%;
	scrollbar-width: none;
}
.posb-type-chips::-webkit-scrollbar { display: none; }
.posb-chip {
	border: 0;
	background: transparent;
	color: #64748b;
	border-radius: 6px;
	padding: 0.2rem 0.5rem;
	font-size: 0.68rem;
	font-weight: 650;
	cursor: pointer;
	white-space: nowrap;
	line-height: 1.15;
	transition: background .12s, color .12s;
}
.posb-chip:hover { color: var(--posb-text); }
.posb-chip.active {
	background: #fff;
	color: var(--posb-text);
	box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
}
.posb-clear-filters {
	border: 0;
	background: transparent;
	color: #dc2626;
	font-size: 0.7rem;
	font-weight: 650;
	padding: 0.2rem 0.35rem;
	cursor: pointer;
	white-space: nowrap;
}
.posb-clear-filters:hover { text-decoration: underline; }
.posb-filter-panel {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
	gap: 0.3rem;
	padding: 0.35rem;
	background: var(--posb-soft);
	border: 1px solid var(--posb-border);
	border-radius: 8px;
	animation: posbFilterIn .16s ease;
}
.posb-filter-panel[hidden] { display: none !important; }
@keyframes posbFilterIn {
	from { opacity: 0; transform: translateY(-3px); }
	to { opacity: 1; transform: translateY(0); }
}
.visually-hidden {
	position: absolute !important;
	width: 1px !important;
	height: 1px !important;
	padding: 0 !important;
	margin: -1px !important;
	overflow: hidden !important;
	clip: rect(0, 0, 0, 0) !important;
	white-space: nowrap !important;
	border: 0 !important;
}
.posb-flt {
	display: flex;
	flex-direction: column;
	gap: 0.15rem;
	min-width: 0;
	margin: 0;
}
.posb-flt > span {
	font-size: 0.6rem;
	font-weight: 700;
	letter-spacing: .04em;
	text-transform: uppercase;
	color: var(--posb-muted);
	line-height: 1;
	padding-left: 0.1rem;
}
/* Hide native selects only once Select2 has initialized them. */
.posb select.posb-select2.select2-hidden-accessible,
.posb-flt select.posb-select2.select2-hidden-accessible {
	border: 0 !important;
	clip: rect(0 0 0 0) !important;
	height: 1px !important;
	width: 1px !important;
	margin: -1px !important;
	overflow: hidden !important;
	padding: 0 !important;
	position: absolute !important;
	left: 0 !important;
	top: 0 !important;
	white-space: nowrap !important;
	opacity: 0 !important;
	pointer-events: none !important;
	visibility: hidden !important;
	appearance: none !important;
	-webkit-appearance: none !important;
	z-index: -1 !important;
}
.posb-flt {
	position: relative;
}
.posb-flt > .select2-container {
	width: 100% !important;
	display: block !important;
	position: relative !important;
	height: auto !important;
	clip: auto !important;
	clip-path: none !important;
	overflow: visible !important;
	margin: 0 !important;
	padding: 0 !important;
	opacity: 1 !important;
	visibility: visible !important;
	pointer-events: auto !important;
	z-index: auto !important;
}
.posb-flt > .select2-container ~ .select2-container {
	display: none !important; /* orphaned duplicate containers */
}
.posb-flt-sm { max-width: none; }
.posb-flt[hidden] { display: none !important; }
.posb .select2-container { width: 100% !important; }
.posb .select2-container .select2-selection--single {
	min-height: var(--posb-ctrl-h);
	height: var(--posb-ctrl-h);
	border: 1px solid #e2e8f0;
	border-radius: 7px;
	background-color: #fff;
	background-image: none !important; /* prevent Bootstrap form-select chevron doubling Select2 arrow */
	padding: 0;
}
.posb .select2-container .select2-selection--single .select2-selection__rendered {
	line-height: calc(var(--posb-ctrl-h) - 2px);
	padding-left: 0.45rem;
	padding-right: 1.8rem;
	font-size: 0.72rem;
	font-weight: 550;
	color: var(--posb-text);
}
.posb .select2-container .select2-selection--single .select2-selection__arrow {
	height: calc(var(--posb-ctrl-h) - 2px);
	width: 20px;
	right: 2px;
	top: 1px;
	background: none !important;
}
.posb .select2-container .select2-selection--single .select2-selection__arrow b {
	border-color: #94a3b8 transparent transparent transparent;
	margin-top: -2px;
	margin-left: -5px;
}
.posb .select2-container .select2-selection--single .select2-selection__clear {
	position: absolute;
	right: 20px;
	top: 0;
	height: calc(var(--posb-ctrl-h) - 2px);
	line-height: calc(var(--posb-ctrl-h) - 2px);
	margin: 0;
	padding: 0 2px;
	font-size: 0.9rem;
	color: #94a3b8;
	float: none !important;
}
.posb .select2-container.select2-container--focus .select2-selection--single,
.posb .select2-container.select2-container--open .select2-selection--single {
	border-color: var(--posb-accent);
	box-shadow: 0 0 0 2px color-mix(in srgb, var(--posb-accent) 18%, transparent);
}
/* Dropdown is attached to body — define accents here (not under .posb). */
.posb-select2-dropdown {
	--posb-dd-accent: var(--vendor-sidebar-bg, var(--vendor-primary, #25404C));
	border-color: #cbd5e1 !important;
	border-radius: 10px !important;
	font-size: 0.82rem;
	min-width: 240px;
	box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
	z-index: 2000 !important;
	overflow: hidden !important;
	background: #fff !important;
}
.select2-container--open {
	z-index: 2000 !important;
}
.posb-select2-dropdown .select2-search--dropdown {
	position: relative;
	z-index: 2;
	padding: 0.45rem !important;
	background: #fff !important;
	border-bottom: 1px solid #eef2f7;
}
.posb-select2-dropdown .select2-search--dropdown .select2-search__field {
	border: 1px solid #cbd5e1 !important;
	border-radius: 7px !important;
	padding: 0.4rem 0.55rem !important;
	font-size: 0.82rem !important;
	background: #fff !important;
	color: #0f172a !important;
	box-shadow: none !important;
}
.posb-select2-dropdown .select2-search--dropdown .select2-search__field:focus {
	border-color: var(--posb-dd-accent) !important;
	box-shadow: 0 0 0 2px color-mix(in srgb, var(--posb-dd-accent) 18%, transparent) !important;
	color: #0f172a !important;
}
.posb-select2-dropdown .select2-results {
	position: relative;
	z-index: 1;
	background: #fff;
}
.posb-select2-dropdown .select2-results__options {
	padding: 4px !important;
}
.posb-select2-dropdown .select2-results__option {
	padding: 0.48rem 0.65rem !important;
	line-height: 1.35;
	font-weight: 500;
	color: #1e293b !important;
	border-radius: 6px !important;
}
.posb-select2-dropdown .select2-results__option--highlighted,
.posb-select2-dropdown .select2-results__option--highlighted[aria-selected],
.posb-select2-dropdown .select2-results__option--highlighted[aria-selected="true"],
.posb-select2-dropdown .select2-results__option--highlighted.select2-results__option--selectable {
	background: var(--posb-dd-accent) !important;
	background-image: none !important;
	color: #ffffff !important;
}
.posb-select2-dropdown .select2-results__option--highlighted *,
.posb-select2-dropdown .select2-results__option--highlighted[aria-selected] * {
	color: #ffffff !important;
}
.posb-select2-dropdown .select2-results__option[aria-selected="true"]:not(.select2-results__option--highlighted) {
	background: #f1f5f9 !important;
	color: #0f172a !important;
	font-weight: 600 !important;
}
@media (max-width: 700px) {
	.posb-filter-panel { grid-template-columns: repeat(2, minmax(0, 1fr)); }
	.posb-search-bar { flex-wrap: wrap; }
	.posb-stock-chip { min-height: var(--posb-ctrl-h); flex: 1; justify-content: center; }
}

.posb-results,
.posb-bs-list,
.posb-bs-detail,
.posb-cart-body {
	overflow-x: hidden;
	overflow-y: auto;
	min-height: 0;
	-webkit-overflow-scrolling: touch;
}
.posb-results {
	flex: 1 1 auto;
	border: 1px solid var(--posb-border);
	border-radius: 10px;
	background: var(--posb-soft);
	max-height: none;
}
.posb-empty {
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	gap: 0.25rem;
	text-align: center;
	padding: 2.5rem 1rem;
	color: var(--posb-text);
}
.posb-empty.compact { padding: 1.25rem 0.75rem; }
.posb-empty-icon {
	width: 48px;
	height: 48px;
	border-radius: 12px;
	background: #fff;
	border: 1px solid var(--posb-border);
	display: grid;
	place-items: center;
	color: var(--posb-muted);
	margin-bottom: 0.35rem;
}
.posb-empty-icon.sm { width: 36px; height: 36px; border-radius: 10px; }

.posb-item {
	width: 100%;
	border: 0;
	border-bottom: 1px solid #eef2f7;
	background: #fff;
	padding: 0.32rem 0.5rem;
	text-align: left;
	display: flex;
	align-items: center;
	gap: 0.45rem;
	cursor: pointer;
	transition: background .12s;
}
.posb-results .posb-item:nth-child(even),
.posb-bs-list .posb-item:nth-child(even) {
	background: #f4f7fb;
}
.posb-item:hover { background: #eef4ff; }
.posb-item:hover .posb-add-hint { opacity: 1; transform: translateY(0); }
.posb-item:last-child { border-bottom: 0; }
.posb-item-media {
	width: 36px;
	height: 36px;
	flex: 0 0 36px;
	border-radius: 7px;
	overflow: hidden;
	border: 1px solid var(--posb-border);
	background: #f1f5f9;
}
.posb-item-media img {
	width: 100%;
	height: 100%;
	object-fit: cover;
	display: block;
}
.posb-item-body { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 0.1rem; }
.posb-item-top { display: flex; justify-content: space-between; gap: 0.55rem; align-items: center; }
.posb-item-copy { min-width: 0; }
.posb-item-name {
	font-weight: 700;
	font-size: 0.8rem;
	color: var(--posb-text);
	line-height: 1.25;
	text-transform: capitalize;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.posb-item-meta {
	display: flex;
	flex-wrap: nowrap;
	align-items: center;
	gap: 0.3rem;
	font-size: 0.65rem;
	color: var(--posb-muted);
	margin-top: 0.05rem;
	text-transform: capitalize;
	overflow: hidden;
}
.posb-item-meta > span:not(.posb-badge) {
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
	max-width: 140px;
}
.posb-item-right {
	text-align: right;
	flex-shrink: 0;
	display: flex;
	flex-direction: column;
	align-items: flex-end;
	gap: 0.12rem;
	min-width: 72px;
}
.posb-item-price { font-weight: 800; font-size: 0.86rem; color: var(--posb-text); letter-spacing: -0.01em; }
.posb-add-hint {
	font-size: 0.6rem;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: .04em;
	color: var(--posb-accent);
	opacity: 0;
	transform: translateY(2px);
	transition: opacity .12s, transform .12s;
}
.posb-stock {
	display: inline-flex;
	align-items: center;
	gap: 0.15rem;
	font-size: 0.6rem;
	font-weight: 700;
	padding: 0.06rem 0.34rem;
	border-radius: 999px;
	background: #ecfdf5;
	color: #047857;
	white-space: nowrap;
	max-width: 100%;
	overflow: hidden;
	text-overflow: ellipsis;
}
.posb-stock.low { background: #fff7ed; color: #c2410c; }
.posb-stock.out {
	background: #fef2f2;
	color: #b91c1c;
	letter-spacing: 0.01em;
	text-transform: none;
	font-size: 0.6rem;
	padding: 0.06rem 0.34rem;
}
.posb-cart-line-bot .posb-cart-stock {
	justify-self: start;
	min-width: 0;
}
.posb-cart-line-bot .posb-cart-remove {
	justify-self: end;
}
.posb-badge {
	display: inline-block;
	font-size: 0.58rem;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: .03em;
	padding: 0.08rem 0.32rem;
	border-radius: 4px;
	background: #eef2ff;
	color: #4338ca;
	flex: 0 0 auto;
}

.posb-bs-filter-panel {
	grid-template-columns: repeat(3, minmax(0, 1fr));
}
.posb-bs-search-row {
	grid-column: 1 / -1;
	display: flex;
	align-items: center;
	gap: 0.4rem;
	min-width: 0;
}
.posb-bs-search-row .posb-search-field {
	flex: 1 1 auto;
	min-width: 0;
	height: var(--posb-ctrl-h);
	min-height: var(--posb-ctrl-h);
	padding: 0 0.55rem;
	border-radius: 7px;
	background: #ffffff;
}
.posb-bs-search-row .posb-search-field input {
	height: 100% !important;
	min-height: 0 !important;
	padding: 0 !important;
}
.posb-bs-search-row .posb-stock-chip {
	flex: 0 0 auto;
	height: var(--posb-ctrl-h);
	min-height: var(--posb-ctrl-h);
	padding: 0 0.75rem;
	border-radius: 7px;
	background: var(--posb-accent, #4f46e5);
	border: 1px solid var(--posb-accent, #4f46e5);
	color: #ffffff;
	font-size: 0.75rem;
	font-weight: 600;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: 0.3rem;
	white-space: nowrap;
	transition: background .15s ease, box-shadow .15s ease, transform .1s ease;
}
.posb-bs-search-row .posb-stock-chip:hover {
	filter: brightness(0.95);
	box-shadow: 0 2px 8px rgba(79, 70, 229, 0.25);
}
.posb-bs-search-row .posb-stock-chip:active {
	transform: scale(0.98);
}
.posb-flt > span em {
	color: #dc2626;
	font-style: normal;
	font-weight: 800;
}
@media (max-width: 767.98px) {
	.posb-bs-filter-panel { grid-template-columns: 1fr; }
}
/* Consistent filter panel styling (keep controls compact for laptop height) */
.posb-bs-filter-panel {
	background: #f8fafc;
	border: 1px solid var(--posb-border);
	border-radius: 8px;
	padding: 0.4rem 0.45rem;
	gap: 0.35rem 0.45rem;
}
.posb-bs-filter-panel > * {
	min-width: 0;
}
.posb-bs-filter-panel label {
	display: block;
	font-size: 0.62rem;
	font-weight: 700;
	letter-spacing: 0.04em;
	text-transform: uppercase;
	color: var(--posb-muted);
	margin-bottom: 0.12rem;
}
.posb-bs-filter-panel .form-control,
.posb-bs-filter-panel .form-select,
.posb-bs-filter-panel .select2-container,
.posb-bs-filter-panel .select2-selection__rendered,
.posb-filter-panel .form-control,
.posb-filter-panel .form-select,
.posb-filter-panel .select2-container,
.posb-filter-panel .select2-selection__rendered {
	text-transform: none !important;
	letter-spacing: 0 !important;
	font-weight: 500 !important;
	color: #1e293b !important;
}
.posb-bs-filter-panel .form-control,
.posb-bs-filter-panel .form-select,
.posb-filter-panel .form-control,
.posb-filter-panel .form-select {
	height: var(--posb-ctrl-h);
	min-height: var(--posb-ctrl-h);
	font-size: 0.74rem;
	border-radius: 7px;
	border-color: #cbd5e1;
	background-color: #ffffff;
	padding-top: 0;
	padding-bottom: 0;
}
@media (max-width: 1366px) {
	.posb {
		--posb-shell-offset: 100px;
		--posb-ctrl-h: 28px;
		gap: 0.4rem;
	}
	.posb-grid {
		grid-template-columns: minmax(0, 1fr) minmax(270px, 330px);
		gap: 0.45rem;
	}
	.posb-topbar-left small { display: none; }
	.posb-loc { min-width: 220px; max-width: 280px; padding: 0.18rem 0.35rem 0.18rem 0.3rem; }
	.posb-loc-icon { width: 26px; height: 26px; flex-basis: 26px; font-size: 0.85rem; }
}
/* Short laptop / landscape screens — reclaim vertical space for the product list */
@media (max-height: 900px) {
	.posb {
		--posb-shell-offset: 92px;
		--posb-ctrl-h: 28px;
		gap: 0.35rem;
	}
	.page-wrapper .content:has(> .posb) {
		padding-top: 0.45rem !important;
		padding-bottom: 0.25rem !important;
	}
	.posb-topbar-left small { display: none; }
	.posb-tabs { padding: 0.25rem 0.45rem 0; }
	.posb-tab { padding: 0.3rem 0.55rem; font-size: 0.74rem; }
	.posb-pane { padding: 0.35rem 0.45rem; }
	.posb-search { margin-bottom: 0.25rem; gap: 0.25rem; }
	.posb-bs-filter-panel,
	.posb-filter-panel { padding: 0.3rem; gap: 0.28rem; }
	.posb-item { padding: 0.28rem 0.45rem; gap: 0.4rem; }
	.posb-item-media { width: 32px; height: 32px; flex-basis: 32px; }
	.posb-item-name { font-size: 0.76rem; }
	.posb-empty { padding: 1.25rem 0.75rem; }
	.posb-empty.compact { padding: 0.75rem 0.5rem; }
	.posb-empty-icon { width: 36px; height: 36px; margin-bottom: 0.2rem; }
	.posb-cart-head { padding: 0.4rem 0.65rem; min-height: 0; }
	.posb-cart-line {
		padding: 0.4rem 0.55rem;
		column-gap: 0.4rem;
		row-gap: 0.2rem;
		grid-template-columns: 40px minmax(0, 1fr) auto;
	}
	.posb-cart-thumb,
	.posb-cart-line:not(.is-bookset) > .posb-cart-thumb {
		width: 40px;
		min-height: 40px;
		flex-basis: 40px;
	}
	.posb-cart-thumb { height: 40px; }
	.posb-cart-foot { padding: 0.45rem 0.65rem 0.55rem; }
	.posb-order-review-head,
	.posb-order-review-body,
	.posb-order-review-foot { padding: 0.45rem 0.65rem; }
	.posb-bs-step2-bar { padding: 0.35rem 0.55rem; }
	.posb-results-meta { padding: 0.25rem 0.45rem; }
	.posb-checkout-steps { margin-bottom: 0.4rem; padding: 0.25rem 0.3rem 0.3rem; }
}
@media (max-height: 760px) {
	.posb {
		--posb-shell-offset: 84px;
		--posb-ctrl-h: 26px;
	}
	.posb-topbar .btn span,
	.posb-topbar .btn .me-1 { display: none; }
	.posb-tab span { display: none; }
	.posb-tab { padding: 0.28rem 0.5rem; }
	.posb-stock-chip span { display: none; }
	.posb-bs-search-row .posb-stock-chip span { display: none; }
	.posb-bs-search-row .posb-stock-chip { padding: 0 0.55rem; }
}
.posb-bs-steps {
	display: flex;
	flex-direction: column;
	flex: 1 1 auto;
	min-height: 0;
	overflow: hidden;
}
.posb-bs-step {
	display: flex;
	flex-direction: column;
	min-height: 0;
	height: 100%;
	border: 1px solid var(--posb-border);
	border-radius: 10px;
	background: var(--posb-soft);
	overflow: hidden;
}
.posb-bs-step[hidden] {
	display: none !important;
}
.posb-bs-step .posb-results-meta {
	border-radius: 0;
	border-bottom: 1px solid #e8eef5;
	flex: 0 0 auto;
	gap: 0.5rem;
}
.posb-bs-step2-bar {
	display: flex;
	align-items: center;
	gap: 0.55rem;
	padding: 0.55rem 0.7rem;
	border-bottom: 1px solid #e8eef5;
	background: #fff;
	flex: 0 0 auto;
}
.posb-bs-makeable {
	margin-left: auto;
	flex: 0 0 auto;
}
.posb-cart-makeable {
	display: inline-flex;
	vertical-align: middle;
}
.posb-cart-pkg-meta .posb-stock {
	margin-left: 0.15rem;
}
.posb-bs-step2-title {
	min-width: 0;
	flex: 1;
	display: flex;
	flex-direction: column;
	gap: 0.05rem;
}
.posb-bs-step2-title strong {
	font-size: 0.84rem;
	font-weight: 700;
	color: var(--posb-text);
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
	line-height: 1.25;
}
.posb-bs-step2-title small {
	font-size: 0.68rem;
	color: var(--posb-muted);
	font-weight: 600;
}
.posb-bs-back {
	display: inline-flex;
	align-items: center;
	gap: 0.25rem;
	border: 1px solid var(--posb-border);
	background: #fff;
	color: #334155;
	border-radius: 8px;
	padding: 0.35rem 0.55rem;
	font-size: 0.72rem;
	font-weight: 700;
	cursor: pointer;
	flex: 0 0 auto;
}
.posb-bs-back:hover {
	background: var(--posb-soft);
	border-color: #cbd5e1;
}
.posb-bs-list, .posb-bs-detail {
	flex: 1 1 auto;
	overflow-x: hidden;
	overflow-y: auto;
	min-height: 0;
	background: transparent;
	border: 0;
	border-radius: 0;
	max-height: none;
}
.posb-bs-detail {
	background: #fff;
	padding: 0;
	display: flex;
	flex-direction: column;
	overflow: hidden;
}
.posb-bs-pkg-scroll {
	flex: 1 1 auto;
	overflow-x: hidden;
	overflow-y: auto;
	min-height: 0;
	padding: 0.15rem 0 0.35rem;
}
.posb-bs-list .posb-item.is-active {
	background: #eef2ff;
	box-shadow: inset 3px 0 0 var(--posb-accent);
}
#posTabBooksets.is-step-2 .posb-search {
	display: none;
}
.posb-pkg {
	border: 0;
	border-bottom: 1px solid #f1f5f9;
	border-radius: 0;
	padding: 0.55rem 0.85rem 0.65rem;
	margin: 0;
	display: flex;
	flex-direction: column;
	gap: 0.4rem;
	background: #fff;
	cursor: pointer;
	transition: background .12s;
}
.posb-pkg:hover { background: #f8fafc; }
.posb-pkg.is-checked { background: #f8faff; }
.posb-pkg.is-locked {
	background: #fafbfc;
	cursor: default;
}
.posb-pkg.is-locked:hover { background: #fafbfc; }
.posb-pkg.is-locked .posb-pkg-name { color: #475569; }
.posb-pkg.is-locked .posb-pkg-price { color: #64748b; font-weight: 650; }
.posb-pkg-top {
	display: flex;
	justify-content: space-between;
	gap: 0.75rem;
	align-items: center;
	width: 100%;
}
.posb-pkg-main {
	display: flex;
	align-items: center;
	gap: 0.55rem;
	min-width: 0;
	flex: 1;
}
.posb-pkg-check {
	width: 1rem;
	height: 1rem;
	accent-color: var(--posb-accent);
	flex: 0 0 auto;
	cursor: pointer;
	margin: 0;
}
.posb-pkg-check:disabled {
	cursor: default;
	accent-color: #94a3b8;
}
.posb-pkg-name {
	font-weight: 650;
	font-size: 0.8rem;
	color: var(--posb-text);
	line-height: 1.3;
}
.posb-pkg-meta {
	font-size: 0.66rem;
	color: var(--posb-muted);
	margin-top: 0.1rem;
}
.posb-pkg-price {
	font-weight: 750;
	font-size: 0.84rem;
	color: var(--posb-text);
	letter-spacing: -0.01em;
	white-space: nowrap;
	flex: 0 0 auto;
	display: flex;
	flex-direction: column;
	align-items: flex-end;
	gap: 0.2rem;
}
.posb-pkg-items {
	list-style: none;
	margin: 0 0 0 1.55rem;
	padding: 0;
	display: flex;
	flex-direction: column;
	gap: 0;
	border: 1px solid #eef2f7;
	border-radius: 8px;
	background: #f8fafc;
	overflow: hidden;
}
.posb-pkg-item {
	display: flex;
	align-items: center;
	flex-wrap: nowrap;
	gap: 0.65rem;
	padding: 0.4rem 0.55rem;
	font-size: 0.72rem;
	line-height: 1.3;
	color: #475569;
	border-bottom: 1px solid #eef2f7;
	background: transparent;
}
.posb-pkg-item .posb-dl-label,
.posb-pkg-item .posb-pkg-item-price {
	flex: 0 0 auto;
	white-space: nowrap;
}
.posb-dl-label {
	display: inline-flex;
	align-items: center;
	gap: 0.35rem;
	margin: 0 0.5rem 0 0;
	padding: 0;
	border: 0;
	background: transparent;
	cursor: pointer;
	user-select: none;
	font-size: 0.68rem;
	font-weight: 600;
	color: #64748b;
	line-height: 1.2;
}
.posb-dl-label .posb-dl-check {
	margin: 0;
	flex: 0 0 auto;
	width: 14px;
	height: 14px;
	cursor: pointer;
	accent-color: #2563eb;
}
.posb-dl-label.is-active,
.posb-dl-label:has(.posb-dl-check:checked) {
	color: #1d4ed8;
}
.posb-dl-label .posb-dl-text {
	white-space: nowrap;
}
.posb-pkg-item:last-child { border-bottom: 0; }
.posb-pkg-item-main {
	display: flex;
	align-items: flex-start;
	gap: 0.4rem;
	min-width: 0;
}
.posb-pkg-item-idx {
	flex: 0 0 auto;
	width: 1.05rem;
	height: 1.05rem;
	margin-top: 0.05rem;
	border-radius: 4px;
	background: #e2e8f0;
	color: #64748b;
	font-size: 0.62rem;
	font-weight: 700;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	line-height: 1;
}
.posb-pkg-item-copy {
	min-width: 0;
	flex: 1;
	display: flex;
	flex-direction: column;
	gap: 0.08rem;
}
.posb-pkg-item-name {
	font-weight: 600;
	color: #334155;
	display: -webkit-box;
	-webkit-line-clamp: 2;
	-webkit-box-orient: vertical;
	overflow: hidden;
	word-break: break-word;
}
.posb-pkg-item-sub {
	display: flex;
	align-items: center;
	flex-wrap: wrap;
	gap: 0.3rem 0.45rem;
	font-size: 0.64rem;
	color: #94a3b8;
	font-weight: 600;
}
.posb-pkg-item-qty {
	display: inline-flex;
	align-items: center;
	padding: 0.05rem 0.32rem;
	border-radius: 4px;
	background: #e2e8f0;
	color: #475569;
	font-weight: 700;
	font-size: 0.6rem;
	letter-spacing: 0.02em;
	white-space: nowrap;
}
.posb-pkg-item-price {
	font-weight: 700;
	color: #0f172a;
	white-space: nowrap;
	flex: 0 0 auto;
	font-variant-numeric: tabular-nums;
	font-size: 0.74rem;
	letter-spacing: -0.01em;
}
.posb-pkg.is-locked .posb-pkg-items {
	background: #f1f5f9;
	border-color: #e2e8f0;
}
.posb-pkg-item-check {
	margin: 0.12rem 0.25rem 0 0;
	flex: 0 0 auto;
	width: 14px;
	height: 14px;
	cursor: pointer;
	accent-color: var(--posb-accent, #4f46e5);
}
.posb-pkg-item.is-unchecked {
	opacity: 0.55;
}
.posb-pkg-item.is-unchecked .posb-pkg-item-name {
	text-decoration: line-through;
	color: #64748b;
}
.posb-pkg-item.is-unchecked .posb-dl-label {
	display: none !important;
}
.posb-bs-removed-note {
	display: none;
	margin: 0.45rem 0 0;
	padding: 0.45rem 0.65rem;
	border-radius: 8px;
	background: #fff7ed;
	border: 1px solid #fed7aa;
	color: #9a3412;
	font-size: 0.72rem;
	line-height: 1.35;
}
.posb-bs-removed-note.is-visible {
	display: block;
}
.posb-cart-removed {
	margin: 0.35rem 0 0 0.35rem;
	padding: 0.3rem 0.55rem;
	border-radius: 6px;
	background: #fff7ed;
	border: 1px solid #fed7aa;
	color: #9a3412;
	font-size: 0.68rem;
	line-height: 1.3;
}
.posb-pkg.is-checked:not(.is-locked) .posb-pkg-items {
	background: #f5f8ff;
	border-color: #e0e7ff;
}
.posb-pkg-type {
	display: none;
}
.posb-bs-rule {
	display: none;
	margin: 0;
	padding: 0.4rem 0.85rem;
	border-bottom: 1px solid #fed7aa;
	background: #fff7ed;
	color: #9a3412;
	font-size: 0.72rem;
	font-weight: 650;
	line-height: 1.35;
	flex: 0 0 auto;
}
.posb-bs-rule.is-visible { display: block; }
.posb-bs-rule.ok {
	background: #ecfdf5;
	border-bottom-color: #a7f3d0;
	color: #047857;
}
.posb-bs-rule.err {
	background: #fef2f2;
	border-bottom-color: #fecaca;
	color: #b91c1c;
}
.posb-bs-section {
	margin: 0;
	padding: 0.45rem 0.85rem 0.2rem;
	font-size: 0.66rem;
	font-weight: 750;
	text-transform: uppercase;
	letter-spacing: .05em;
	color: #94a3b8;
	background: #fff;
}
.posb-bs-add-wrap {
	flex: 0 0 auto;
	padding: 0.65rem 0.75rem;
	border-top: 1px solid #e8eef5;
	background: #fff;
}
.posb-bs-add-selected {
	width: 100%;
	border: 0;
	border-radius: 10px;
	background: var(--posb-accent);
	color: #fff;
	font-size: 0.8rem;
	font-weight: 700;
	padding: 0.7rem 0.9rem;
	cursor: pointer;
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.75rem;
	box-shadow: 0 1px 2px rgba(37, 99, 235, 0.18);
}
.posb-bs-add-selected span {
	font-weight: 650;
	opacity: 0.95;
}
.posb-bs-add-selected strong {
	font-size: 0.9rem;
	letter-spacing: -0.01em;
}
.posb-bs-add-selected:disabled {
	opacity: 0.45;
	cursor: not-allowed;
	box-shadow: none;
}

.posb-cart {
	display: flex;
	flex-direction: column;
	min-height: 0;
	height: 100%;
	max-height: 100%;
	overflow: hidden;
}
.posb-cart-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	padding: 0.45rem 0.7rem;
	border-bottom: 1px solid var(--posb-border);
	background: var(--posb-soft);
	flex: 0 0 auto;
	min-height: 0;
}
.posb-cart-head h6 {
	font-size: 0.88rem;
	line-height: 1.15;
	margin: 0;
}
.posb-cart-head small {
	font-size: 0.68rem;
	line-height: 1.1;
}
.posb-cart-body {
	flex: 1 1 auto;
	max-height: none;
	min-height: 0;
	overflow-x: hidden;
	overflow-y: auto;
	background: #fff;
}
.posb-cart-line {
	display: grid;
	grid-template-columns: 48px minmax(0, 1fr) auto;
	grid-template-rows: auto auto;
	grid-template-areas:
		"thumb name amt"
		"thumb bot  bot";
	column-gap: 0.45rem;
	row-gap: 0.25rem;
	align-items: start;
	padding: 0.45rem 0.6rem;
	border-bottom: 1px solid #eef2f7;
}
.posb-cart-line.is-short {
	background: linear-gradient(90deg, #fff7ed 0%, #fff 48%);
}
.posb-cart-line.is-oos {
	background: linear-gradient(90deg, #fef2f2 0%, #fff 48%);
}
.posb-cart-line:not(.is-bookset) > .posb-cart-thumb {
	grid-area: thumb;
	align-self: stretch;
	width: 44px;
	height: auto;
	min-height: 44px;
	flex: none;
}
.posb-cart-line:not(.is-bookset) > .posb-cart-name { grid-area: name; min-width: 0; }
.posb-cart-line:not(.is-bookset) > .posb-cart-amt { grid-area: amt; }
.posb-cart-line:not(.is-bookset) > .posb-cart-line-bot { grid-area: bot; }
.posb-cart-main { display: flex; gap: 0.4rem; align-items: flex-start; min-width: 0; }
.posb-cart-thumb {
	width: 44px;
	height: 44px;
	border-radius: 8px;
	overflow: hidden;
	border: 1px solid var(--posb-border);
	background: #f1f5f9;
	flex: 0 0 44px;
}
.posb-cart-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
.posb-cart-thumb img.is-favicon-fallback,
.posb-item-media img.is-favicon-fallback {
	filter: grayscale(1) contrast(0.95);
	opacity: 0.72;
	object-fit: contain;
	padding: 5px;
	box-sizing: border-box;
	background: #fff;
}
.posb-cart-line-top { display: contents; }
.posb-cart-copy { min-width: 0; flex: 1; }
.posb-cart-name {
	font-size: 0.8rem;
	font-weight: 650;
	line-height: 1.3;
	text-transform: capitalize;
	display: -webkit-box;
	-webkit-line-clamp: 2;
	-webkit-box-orient: vertical;
	overflow: hidden;
}
.posb-cart-line:not(.is-bookset) .posb-cart-meta { display: none; }
.posb-cart-amt {
	font-size: 0.82rem;
	font-weight: 750;
	color: var(--posb-text);
	white-space: nowrap;
	align-self: start;
	line-height: 1.3;
	justify-self: end;
}
.posb-cart-line-bot {
	display: grid;
	grid-template-columns: auto minmax(0, 1fr) auto;
	align-items: center;
	column-gap: 0.4rem;
	min-width: 0;
	width: 100%;
}
.posb-cart-group {
	border-bottom: 1px solid #e8eef5;
	background: #fff;
}
.posb-cart-group-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.5rem;
	padding: 0.55rem 0.85rem 0.25rem;
}
.posb-cart-group-title {
	font-size: 0.72rem;
	font-weight: 750;
	color: #64748b;
	text-transform: uppercase;
	letter-spacing: .04em;
	min-width: 0;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.posb-cart-group-sum {
	font-size: 0.72rem;
	font-weight: 700;
	color: #334155;
	white-space: nowrap;
	display: inline-flex;
	align-items: center;
	gap: 0.35rem;
	flex-wrap: wrap;
	justify-content: flex-end;
}
.posb-cart-line.is-bookset {
	position: relative;
	display: block;
	padding: 0.55rem 0.7rem 0.6rem 1.35rem;
	border-bottom: 1px solid #f1f5f9;
	background: #fff;
}
.posb-cart-line.is-bookset::before {
	content: "";
	position: absolute;
	left: 0.65rem;
	top: 0;
	bottom: 0;
	width: 1.5px;
	background: #cbd5e1;
}
.posb-cart-line.is-bookset:last-child::before {
	bottom: auto;
	height: 1.1rem;
}
.posb-cart-line.is-bookset::after {
	content: "";
	position: absolute;
	left: 0.65rem;
	top: 1.1rem;
	width: 0.55rem;
	height: 1.5px;
	background: #cbd5e1;
}
.posb-cart-pkg-head {
	display: flex;
	align-items: flex-start;
	justify-content: space-between;
	gap: 0.5rem;
	width: 100%;
}
.posb-cart-pkg-head-main {
	flex: 1 1 auto;
	min-width: 0;
}
.posb-cart-pkg-head-right {
	flex: 0 0 auto;
	display: inline-flex;
	align-items: center;
	gap: 0.4rem;
}
.posb-cart-line.is-bookset > .posb-cart-line-bot {
	grid-column: 1 / -1;
}
.posb-cart-line.is-bookset .posb-cart-main { gap: 0; width: 100%; }
.posb-cart-line.is-bookset .posb-cart-main > .min-w-0 { flex: 1 1 auto; width: 100%; }
.posb-cart-pkg-name {
	font-size: 0.8rem;
	font-weight: 700;
	color: var(--posb-text);
	line-height: 1.3;
}
.posb-cart-pkg-meta {
	display: flex;
	flex-wrap: wrap;
	align-items: center;
	gap: 0.3rem 0.45rem;
	margin-top: 0.18rem;
	font-size: 0.66rem;
	color: var(--posb-muted);
	font-weight: 600;
}
.posb-cart-pkg-books {
	position: relative;
	list-style: none;
	margin: 0.45rem 0 0;
	padding: 0.25rem 0 0.1rem 0.95rem;
	width: 100%;
	display: grid;
	gap: 0.3rem;
}
.posb-cart-pkg-books::before {
	content: "";
	position: absolute;
	left: 0.32rem;
	top: 0.1rem;
	bottom: 0.65rem;
	width: 1.5px;
	background: #dbe4ef;
}
.posb-cart-pkg-book {
	position: relative;
	display: flex;
	align-items: flex-start;
	justify-content: space-between;
	gap: 0.5rem;
	padding: 0.32rem 0.5rem;
	border-radius: 7px;
	background: #f8fafc;
	border: 1px solid #e8eef5;
	font-size: 0.72rem;
	line-height: 1.35;
	color: #334155;
	width: 100%;
}
.posb-cart-pkg-book::before {
	content: "";
	position: absolute;
	left: -0.63rem;
	top: 0.85rem;
	width: 0.63rem;
	height: 1.5px;
	background: #dbe4ef;
}
.posb-cart-pkg-book-name {
	min-width: 0;
	font-weight: 600;
}
.posb-cart-pkg-book-qty {
	flex: 0 0 auto;
	color: #64748b;
	font-weight: 700;
	white-space: nowrap;
}
.posb-cart-pkg-book-meta {
	display: inline-flex;
	align-items: center;
	gap: 0.45rem;
	flex: 0 0 auto;
	white-space: nowrap;
}
.posb-cart-pkg-book-price {
	font-size: 0.72rem;
	font-weight: 700;
	color: #0f172a;
	font-variant-numeric: tabular-nums;
}
.posb-order-review .posb-cart-group {
	border: 1px solid #e2e8f0;
	border-radius: 10px;
	margin-bottom: 0.65rem;
	overflow: hidden;
	background: #fff;
}
.posb-order-review .posb-cart-group:last-child {
	margin-bottom: 0;
}
.posb-order-review .posb-cart-group-head {
	background: #f8fafc;
	border-bottom: 1px solid #e8eef5;
	padding: 0.55rem 0.85rem;
}
.posb-order-review .posb-cart-group-title {
	color: #0f172a;
	font-size: 0.78rem;
}
.posb-order-review .posb-cart-line.is-bookset {
	position: relative;
	padding: 0.55rem 0.85rem 0.55rem 1.85rem;
	border-bottom: 1px dashed #e2e8f0;
}
.posb-order-review .posb-cart-line.is-bookset:last-child {
	border-bottom: 0;
}
.posb-order-review .posb-cart-line.is-bookset::before {
	content: '';
	position: absolute;
	left: 0.95rem;
	top: 0;
	bottom: 0;
	width: 2px;
	background: #cbd5e1;
}
.posb-order-review .posb-cart-line.is-bookset:last-child::before {
	bottom: auto;
	height: 1.15rem;
}
.posb-order-review .posb-cart-line.is-bookset::after {
	content: '';
	position: absolute;
	left: 0.95rem;
	top: 1.15rem;
	width: 0.65rem;
	height: 2px;
	background: #cbd5e1;
}
.posb-order-review .posb-cart-pkg-books {
	position: relative;
	margin: 0.4rem 0 0 0.35rem;
	padding: 0.15rem 0 0.15rem 0.95rem;
	background: transparent;
	border: 0;
	border-left: 2px solid #cbd5e1;
	border-radius: 0;
	gap: 0.22rem;
}
.posb-order-review .posb-cart-pkg-books::before {
	display: none;
}
.posb-order-review .posb-cart-pkg-book {
	position: relative;
	padding: 0.16rem 0.35rem;
	border-radius: 5px;
}
.posb-order-review .posb-cart-pkg-book::before {
	content: '';
	position: absolute;
	left: -0.95rem;
	top: 0.62rem;
	width: 0.7rem;
	height: 1.5px;
	background: #cbd5e1;
}
.posb-cart-pill {
	display: inline-flex;
	align-items: center;
	padding: 0.05rem 0.35rem;
	border-radius: 4px;
	background: #eef2ff;
	color: #4338ca;
	font-size: 0.6rem;
	font-weight: 750;
	letter-spacing: .02em;
	text-transform: uppercase;
}
.posb-cart-pill.is-optional { background: #ecfdf5; color: #047857; }
.posb-cart-pill.is-mo { background: #fff7ed; color: #c2410c; }
.posb-cart-line.is-bookset .posb-cart-amt {
	align-self: start;
	padding-top: 0.1rem;
}
.posb-qty {
	display: inline-grid;
	grid-template-columns: 28px 34px 28px;
	align-items: stretch;
	border: 1px solid #dbe3ee;
	border-radius: 8px;
	overflow: hidden;
	background: #fff;
	flex: 0 0 auto;
	height: 30px;
	box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8);
}
.posb-qty button {
	border: 0;
	margin: 0;
	padding: 0;
	background: #f1f5f9;
	width: 28px;
	height: 100%;
	font-size: 0.95rem;
	font-weight: 700;
	line-height: 1;
	color: #334155;
	cursor: pointer;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	transition: background .12s ease, color .12s ease;
}
.posb-qty button:hover {
	background: #e2e8f0;
	color: #0f172a;
}
.posb-qty button:active {
	background: #cbd5e1;
}
.posb-qty button[data-qty-dec] {
	border-right: 1px solid #e2e8f0;
}
.posb-qty button[data-qty-inc] {
	border-left: 1px solid #e2e8f0;
}
.posb-qty input {
	width: 100%;
	min-width: 0;
	border: 0;
	margin: 0;
	padding: 0;
	text-align: center;
	font-size: 0.78rem;
	font-weight: 750;
	color: var(--posb-text);
	height: 100%;
	outline: none;
	background: #fff;
	-moz-appearance: textfield;
	appearance: textfield;
}
.posb-qty input::-webkit-outer-spin-button,
.posb-qty input::-webkit-inner-spin-button {
	-webkit-appearance: none;
	margin: 0;
}
.posb-qty input:focus {
	background: #f8fafc;
}
.posb-cart-remove {
	border: 0;
	background: transparent;
	color: #dc2626;
	width: 28px;
	height: 28px;
	padding: 0;
	cursor: pointer;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	border-radius: 7px;
	font-size: 0.95rem;
	line-height: 1;
	transition: background .12s ease, color .12s ease;
}
.posb-cart-remove:hover {
	background: #fef2f2;
	color: #b91c1c;
}
.posb-cart-remove i {
	font-size: 0.95rem;
	line-height: 1;
}
.posb-mode {
	display: grid;
	grid-template-columns: repeat(3, minmax(0, 1fr));
	gap: 0.4rem;
	margin-bottom: 0.45rem;
	padding: 0.1rem 0;
	min-width: 0;
	width: 100%;
	box-sizing: border-box;
}
.posb-mode-btn {
	--mode-bg: #eef2ff;
	--mode-fg: #3730a3;
	--mode-muted: #6366f1;
	--mode-border: #c7d2fe;
	--mode-solid: #4f46e5;
	--mode-solid-deep: #4338ca;
	--mode-solid-shadow: rgba(79, 70, 229, 0.28);
	appearance: none;
	position: relative;
	width: 100%;
	min-width: 0;
	border: 1.5px solid var(--mode-border);
	background: var(--mode-bg);
	border-radius: 10px;
	padding: 0.45rem 0.25rem 0.4rem;
	cursor: pointer;
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	gap: 0.28rem;
	text-align: center;
	color: var(--mode-fg);
	box-shadow: none;
	opacity: 1;
	transform: none;
	transition: background .16s ease, border-color .16s ease, box-shadow .16s ease, transform .16s ease, opacity .16s ease, filter .16s ease;
}
.posb-mode-btn:hover {
	border-color: var(--mode-solid);
	box-shadow: 0 1px 5px rgba(15, 23, 42, 0.05);
}
.posb-mode:has(.posb-mode-btn.active) .posb-mode-btn:not(.active) {
	opacity: 0.55;
	filter: grayscale(0.15);
}
.posb-mode:has(.posb-mode-btn.active) .posb-mode-btn:not(.active):hover {
	opacity: 0.85;
	filter: none;
}
.posb-mode-ico {
	flex: 0 0 auto;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 1.55rem;
	height: 1.55rem;
	border-radius: 999px;
	background: #fff;
	color: var(--mode-solid);
	font-size: 0.78rem;
	box-shadow: 0 0 0 1px color-mix(in srgb, var(--mode-solid) 28%, transparent);
	transition: background .16s ease, color .16s ease, box-shadow .16s ease, transform .16s ease;
}
.posb-mode-copy {
	display: flex;
	flex-direction: column;
	align-items: center;
	gap: 0.08rem;
	min-width: 0;
	width: 100%;
}
.posb-mode-btn strong {
	font-size: 0.68rem;
	font-weight: 750;
	color: var(--mode-fg);
	line-height: 1.15;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
	max-width: 100%;
}
.posb-mode-btn small {
	font-size: 0.58rem;
	color: var(--mode-muted);
	font-weight: 600;
	line-height: 1.1;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
	max-width: 100%;
}
.posb-mode-deliver {
	--mode-bg: #ecfdf5;
	--mode-fg: #065f46;
	--mode-muted: #059669;
	--mode-border: #a7f3d0;
	--mode-solid: #059669;
	--mode-solid-deep: #047857;
	--mode-solid-shadow: rgba(5, 150, 105, 0.35);
}
.posb-mode-order {
	--mode-bg: #fff7ed;
	--mode-fg: #9a3412;
	--mode-muted: #ea580c;
	--mode-border: #fdba74;
	--mode-solid: #ea580c;
	--mode-solid-deep: #c2410c;
	--mode-solid-shadow: rgba(234, 88, 12, 0.35);
}
.posb-mode-pay {
	--mode-bg: #eff6ff;
	--mode-fg: #1e3a8a;
	--mode-muted: #2563eb;
	--mode-border: #93c5fd;
	--mode-solid: #2563eb;
	--mode-solid-deep: #1d4ed8;
	--mode-solid-shadow: rgba(37, 99, 235, 0.35);
}
.posb-mode-btn.active {
	background: linear-gradient(180deg, var(--mode-solid) 0%, var(--mode-solid-deep) 100%);
	border-color: var(--mode-solid-deep);
	color: #fff;
	opacity: 1;
	filter: none;
	box-shadow:
		inset 0 0 0 2px rgba(255, 255, 255, 0.55),
		0 4px 12px var(--mode-solid-shadow);
	transform: none;
	z-index: 1;
}
.posb-mode-btn:disabled,
.posb-mode-btn.is-disabled {
	opacity: 0.42;
	cursor: not-allowed;
	filter: grayscale(0.45);
	box-shadow: none;
	transform: none;
}
.posb-mode-btn.active .posb-mode-ico {
	background: #fff;
	color: var(--mode-solid-deep);
	box-shadow: 0 1px 4px rgba(15, 23, 42, 0.18);
	transform: scale(1.05);
}
.posb-mode-btn.active strong,
.posb-mode-btn.active small {
	color: #fff;
}
.posb-mode-btn.active small {
	opacity: 0.92;
}
.posb-mode-btn.active::after {
	content: "";
	position: absolute;
	top: 0.32rem;
	right: 0.32rem;
	width: 0.5rem;
	height: 0.5rem;
	border-radius: 999px;
	background: #fff;
}
.posb-mode-hint {
	font-size: 0.68rem;
	font-weight: 650;
	color: #c2410c;
	margin: -0.35rem 0 0.65rem;
}
.posb-mode-hint.is-ok {
	color: #047857;
}
.posb-req { color: #dc2626; font-weight: 800; }
#posPayBlock.is-hidden { display: none; }
.posb-pkg-item-stock {
	display: inline-flex;
	align-items: center;
	font-size: 0.62rem;
	font-weight: 750;
	white-space: nowrap;
	padding: 0.08rem 0.35rem;
	border-radius: 999px;
	background: #ecfdf5;
	color: #047857;
}
.posb-pkg-item-stock.is-low {
	background: #fff7ed;
	color: #c2410c;
}
.posb-pkg-item-stock.is-out {
	background: #fef2f2;
	color: #b91c1c;
}
.posb-pkg-item-stock.is-na {
	background: #f1f5f9;
	color: #64748b;
}

.posb-cart-foot {
	border-top: 1px solid var(--posb-border);
	padding: 0.5rem 0.7rem 0.6rem;
	background: #fff;
	flex: 0 0 auto;
	min-height: 0;
	display: flex;
	flex-direction: column;
	overflow: hidden;
}
.posb-grid[data-pos-phase="checkout"] .posb-cart-foot {
	flex: 1 1 auto;
	padding: 0.45rem 0.55rem 0.55rem;
}
.posb-cart-foot[data-checkout-pane="details"],
.posb-cart-foot[data-checkout-pane="address"],
.posb-cart-foot[data-checkout-pane="payment"],
.posb-cart-foot[data-checkout-pane="summary"] {
	padding: 0.35rem 0.45rem 0.45rem;
}
.posb-checkout-steps {
	display: flex;
	align-items: flex-start;
	gap: 0.2rem;
	margin-bottom: 0.65rem;
	padding: 0.35rem 0.4rem 0.4rem;
	border: 1px solid #e8eef5;
	border-radius: 10px;
	background: linear-gradient(180deg, #fff 0%, #f8fafc 100%);
	flex: 0 0 auto;
	min-width: 0;
	width: 100%;
	box-sizing: border-box;
}
.posb-checkout-pane.is-active {
	flex: 1 1 auto;
	min-height: 0;
	display: flex;
	flex-direction: column;
	overflow: hidden;
	padding: 0;
	margin: 0;
}
.posb-checkout-scroll {
	flex: 1 1 auto;
	min-height: 0;
	overflow-x: hidden;
	overflow-y: auto;
	padding: 0;
	margin: 0 0 0.35rem;
}
#posCheckoutStep2 .posb-checkout-scroll {
	padding: 0;
	margin-bottom: 0.3rem;
}
.posb-checkout-step {
	display: flex;
	flex-direction: column;
	align-items: center;
	gap: 0.18rem;
	min-width: 0;
	flex: 0 0 auto;
	max-width: 3.6rem;
}
.posb-checkout-step-dot {
	width: 1.45rem;
	height: 1.45rem;
	border-radius: 999px;
	border: 1.5px solid #dbe3ee;
	background: #fff;
	color: #94a3b8;
	font-size: 0.68rem;
	font-weight: 750;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	line-height: 1;
	transition: background .15s ease, border-color .15s ease, color .15s ease, box-shadow .15s ease;
}
.posb-checkout-step-label {
	font-size: 0.58rem;
	font-weight: 700;
	letter-spacing: 0.01em;
	color: #94a3b8;
	line-height: 1.1;
	text-align: center;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
	max-width: 100%;
	text-transform: capitalize;
}
.posb-checkout-step.is-active .posb-checkout-step-dot {
	background: var(--posb-accent);
	border-color: var(--posb-accent);
	color: #fff;
	box-shadow: 0 0 0 3px color-mix(in srgb, var(--posb-accent) 18%, transparent);
}
.posb-checkout-step.is-active .posb-checkout-step-label {
	color: var(--posb-accent);
}
.posb-checkout-step.is-done .posb-checkout-step-dot {
	background: color-mix(in srgb, var(--posb-accent) 14%, #fff);
	border-color: var(--posb-accent);
	color: var(--posb-accent);
}
.posb-checkout-step.is-done .posb-checkout-step-label {
	color: #64748b;
}
.posb-checkout-step-line {
	flex: 1 1 auto;
	min-width: 0.35rem;
	height: 2px;
	margin-top: 0.68rem;
	border-radius: 999px;
	background: #e2e8f0;
	align-self: flex-start;
	transition: background .15s ease;
}
.posb-checkout-step-line.is-done {
	background: color-mix(in srgb, var(--posb-accent) 55%, #e2e8f0);
}
.posb-checkout-pane[hidden] { display: none !important; }
.posb-checkout-chosen {
	display: flex;
	align-items: center;
	gap: 0.55rem;
	margin-bottom: 0.65rem;
	padding: 0.45rem 0.55rem;
	border: 1px solid color-mix(in srgb, var(--posb-accent) 25%, #e2e8f0);
	background: color-mix(in srgb, var(--posb-accent) 6%, #fff);
	border-radius: 9px;
}
.posb-checkout-back {
	border: 1px solid var(--posb-border);
	background: #fff;
	border-radius: 7px;
	padding: 0.28rem 0.45rem;
	display: inline-flex;
	align-items: center;
	gap: 0.25rem;
	font-size: 0.68rem;
	font-weight: 700;
	color: #475569;
	cursor: pointer;
	flex: 0 0 auto;
}
.posb-checkout-back:hover { background: #f8fafc; }
.posb-checkout-chosen-copy {
	min-width: 0;
	display: flex;
	flex-direction: column;
	gap: 0.05rem;
}
.posb-checkout-chosen-copy small {
	font-size: 0.62rem;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: .04em;
	color: var(--posb-muted);
}
.posb-checkout-chosen-copy strong {
	font-size: 0.78rem;
	font-weight: 750;
	color: var(--posb-text);
	line-height: 1.25;
}
.posb-customer {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 0.4rem;
	margin-bottom: 0.2rem;
}
.posb-customer.posb-customer-stack {
	grid-template-columns: 1fr;
	gap: 0.45rem;
}
.posb-customer-phone-wrap {
	position: relative;
}
.posb-customer-suggest {
	position: absolute;
	left: 0;
	right: 0;
	top: calc(100% + 2px);
	z-index: 40;
	background: #fff;
	border: 1px solid var(--posb-border);
	border-radius: 8px;
	box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
	max-height: 180px;
	overflow: auto;
	padding: 0.25rem;
}
.posb-customer-suggest[hidden] { display: none !important; }
.posb-customer-opt {
	width: 100%;
	border: 0;
	background: transparent;
	text-align: left;
	padding: 0.45rem 0.55rem;
	border-radius: 6px;
	cursor: pointer;
	display: flex;
	flex-direction: column;
	gap: 0.1rem;
}
.posb-customer-opt:hover,
.posb-customer-opt.is-active {
	background: color-mix(in srgb, var(--posb-accent) 10%, #fff);
}
.posb-customer-opt strong {
	font-size: 0.78rem;
	font-weight: 700;
	color: var(--posb-text);
}
.posb-customer-opt small {
	font-size: 0.68rem;
	color: var(--posb-muted);
	font-weight: 600;
}
.posb-customer-opt.is-new strong { color: var(--posb-accent); }
.posb-customer-hint {
	display: block;
	font-size: 0.64rem;
	color: var(--posb-muted);
	font-weight: 600;
	margin-bottom: 0.55rem;
}
.posb-customer-hint.is-match { color: #15803d; }
.posb-customer-hint.is-new { color: var(--posb-accent); }
.posb-customer.is-locked input[readonly],
.posb-customer.is-locked input:disabled {
	background: #f1f5f9;
	color: #475569;
	cursor: not-allowed;
	opacity: 1;
}
.posb-customer-hint.is-locked { color: #64748b; }
.posb-checkout-steps [data-step-dot][hidden],
.posb-checkout-steps [data-step-line][hidden] {
	display: none !important;
}
.posb-customer.is-hidden,
.posb-order-only.is-hidden { display: none !important; }
.posb-order-only { margin-bottom: 0.65rem; }
.posb-summary {
	border: 1px solid #e2e8f0;
	border-radius: 10px;
	background: #ffffff;
	padding: 0.45rem 0.65rem;
	margin-bottom: 0.4rem;
	display: flex;
	flex-direction: column;
	gap: 0.35rem;
	box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
	max-height: 220px;
	overflow: auto;
}
.posb-summary-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.4rem;
	padding-bottom: 0.25rem;
	border-bottom: 1px solid #f1f5f9;
}
.posb-summary-head-title {
	font-size: 0.72rem;
	font-weight: 750;
	color: #0f172a;
	margin: 0;
}
.posb-summary-mode {
	display: inline-flex;
	align-items: center;
	font-size: 0.6rem;
	font-weight: 750;
	padding: 0.12rem 0.45rem;
	border-radius: 999px;
	background: #eef2ff;
	color: #3730a3;
	white-space: nowrap;
}
.posb-summary-hint {
	display: none;
}
.posb-summary-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
	gap: 0.3rem 0.4rem;
}
.posb-summary-cell {
	min-width: 0;
	padding: 0.28rem 0.45rem;
	border-radius: 7px;
	background: #f8fafc;
	border: 1px solid #e8eef5;
}
.posb-summary-cell.is-wide {
	grid-column: 1 / -1;
}
.posb-summary-cell-label {
	display: block;
	font-size: 0.56rem;
	font-weight: 700;
	letter-spacing: 0.04em;
	text-transform: uppercase;
	color: #64748b;
	margin-bottom: 0.06rem;
	line-height: 1.1;
}
.posb-summary-cell-value {
	display: block;
	font-size: 0.74rem;
	font-weight: 700;
	color: #0f172a;
	line-height: 1.2;
	word-break: break-word;
}
.posb-summary-amt {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.5rem;
	padding: 0.32rem 0.6rem;
	border-radius: 8px;
	background: #ecfdf5;
	border: 1px solid #a7f3d0;
}
.posb-summary-amt span {
	font-size: 0.68rem;
	font-weight: 700;
	color: #047857;
}
.posb-summary-amt strong {
	font-size: 0.88rem;
	font-weight: 800;
	color: #065f46;
	letter-spacing: -0.01em;
}
.posb-summary-row {
	display: flex;
	justify-content: space-between;
	gap: 0.75rem;
	font-size: 0.72rem;
	line-height: 1.35;
}
.posb-summary-row span { color: var(--posb-muted); font-weight: 650; flex: 0 0 auto; }
.posb-summary-row strong {
	color: var(--posb-text);
	font-weight: 700;
	text-align: right;
	min-width: 0;
	word-break: break-word;
}
.posb-summary-items {
	border-top: 1px dashed #e2e8f0;
	margin-top: 0.2rem;
	padding-top: 0.35rem;
	display: flex;
	flex-direction: column;
	gap: 0.22rem;
}
.posb-summary-items-top {
	border-top: 0;
	border-bottom: 1px dashed #e2e8f0;
	margin-top: 0;
	margin-bottom: 0.15rem;
	padding-top: 0;
	padding-bottom: 0.4rem;
}
.posb-summary-item {
	display: flex;
	justify-content: space-between;
	gap: 0.5rem;
	font-size: 0.7rem;
	color: #475569;
}
.posb-summary-item em {
	font-style: normal;
	font-weight: 650;
	color: #334155;
	white-space: nowrap;
}
@media (max-width: 720px) {
	.posb-summary-grid { grid-template-columns: 1fr; }
}
.posb-opt { color: var(--posb-muted); font-weight: 600; font-size: 0.9em; }
.posb-opt.is-hidden,
.posb-req.is-hidden { display: none !important; }
.posb-student-grid,
.posb-ship-grid {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 0.45rem 0.4rem;
	margin-bottom: 0.65rem;
}
.posb-field label {
	display: block;
	font-size: 0.68rem;
	font-weight: 650;
	color: #475569;
	margin-bottom: 0.18rem;
}
.posb-field-full { grid-column: 1 / -1; }
.posb-deliver {
	display: grid;
	grid-template-columns: repeat(2, minmax(0, 1fr));
	gap: 0.35rem;
	margin-bottom: 0.65rem;
}
.posb-deliver.is-store-only {
	grid-template-columns: 1fr;
}
.posb-deliver.is-store-only .posb-deliver-btn[hidden] {
	display: none !important;
}
.posb-deliver-btn {
	--del-bg: #eef2ff;
	--del-fg: #3730a3;
	--del-muted: #6366f1;
	--del-border: #c7d2fe;
	--del-solid: #4f46e5;
	--del-shadow: rgba(79, 70, 229, 0.28);
	appearance: none;
	width: 100%;
	min-width: 0;
	border: 1px solid var(--del-border);
	background: var(--del-bg);
	border-radius: 9px;
	padding: 0.4rem 0.35rem;
	cursor: pointer;
	display: flex;
	flex-direction: column;
	align-items: center;
	gap: 0.2rem;
	text-align: center;
	color: var(--del-fg);
	transition: background .14s ease, border-color .14s ease, box-shadow .14s ease, transform .14s ease;
}
.posb-deliver-btn:hover {
	border-color: var(--del-solid);
	box-shadow: 0 1px 5px rgba(15, 23, 42, 0.05);
}
.posb-deliver-ico {
	flex: 0 0 auto;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 1.45rem;
	height: 1.45rem;
	border-radius: 7px;
	background: #fff;
	color: var(--del-solid);
	font-size: 0.78rem;
	box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
}
.posb-deliver-copy {
	display: flex;
	flex-direction: column;
	gap: 0.02rem;
	min-width: 0;
	width: 100%;
}
.posb-deliver-btn strong {
	font-size: 0.7rem;
	font-weight: 750;
	color: var(--del-fg);
	line-height: 1.15;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.posb-deliver-btn small {
	font-size: 0.56rem;
	color: var(--del-muted);
	font-weight: 600;
	line-height: 1.15;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.posb-deliver-school {
	--del-bg: #ecfdf5;
	--del-fg: #065f46;
	--del-muted: #059669;
	--del-border: #a7f3d0;
	--del-solid: #10b981;
	--del-shadow: rgba(16, 185, 129, 0.3);
}
.posb-deliver-store {
	--del-bg: #eff6ff;
	--del-fg: #1e3a8a;
	--del-muted: #2563eb;
	--del-border: #93c5fd;
	--del-solid: #3b82f6;
	--del-shadow: rgba(59, 130, 246, 0.3);
}
.posb-deliver-stall {
	--del-bg: #f5f3ff;
	--del-fg: #5b21b6;
	--del-muted: #7c3aed;
	--del-border: #c4b5fd;
	--del-solid: #8b5cf6;
	--del-shadow: rgba(139, 92, 246, 0.3);
}
.posb-deliver-home {
	--del-bg: #fff7ed;
	--del-fg: #9a3412;
	--del-muted: #ea580c;
	--del-border: #fdba74;
	--del-solid: #f97316;
	--del-shadow: rgba(249, 115, 22, 0.3);
}
.posb-deliver-btn.active {
	background: var(--del-solid);
	border-color: var(--del-solid);
	color: #fff;
	box-shadow: 0 6px 16px var(--del-shadow);
	transform: translateY(-1px);
}
.posb-deliver-btn.active .posb-deliver-ico {
	background: rgba(255, 255, 255, 0.2);
	color: #fff;
	box-shadow: none;
}
.posb-deliver-btn.active strong,
.posb-deliver-btn.active small {
	color: #fff;
}
.posb-summary-side-hint {
	font-size: 0.72rem;
	color: var(--posb-muted);
	font-weight: 600;
	margin: 0 0 0.65rem;
	line-height: 1.35;
}
.posb-order-review-bottom {
	flex: 0 0 auto;
	display: flex;
	flex-direction: column;
	min-height: 0;
	border-top: 1px solid var(--posb-border);
	background: #fff;
}
.posb-order-review[data-review-mode="cart"] #posOrderSummaryPanel {
	display: none !important;
}
.posb-order-review[data-review-mode="summary"] #posOrderReviewList,
.posb-order-review[data-review-mode="payment"] #posOrderReviewList {
	flex: 1 1 auto;
	min-height: 0;
	max-height: none;
	border-bottom: 0;
}
.posb-order-review[data-review-mode="summary"] .posb-order-review-bottom,
.posb-order-review[data-review-mode="payment"] .posb-order-review-bottom {
	display: grid;
	grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
	align-items: stretch;
	flex: 0 0 auto;
	min-height: 0;
}
.posb-order-review[data-review-mode="summary"] #posOrderSummaryPanel,
.posb-order-review[data-review-mode="payment"] #posOrderSummaryPanel {
	display: block !important;
	flex: none;
	max-height: none;
	min-height: 0;
	overflow: auto;
	background: #f8fafc;
	border-right: 1px solid var(--posb-border);
}
.posb-order-review[data-review-mode="summary"] #posOrderReviewFoot,
.posb-order-review[data-review-mode="payment"] #posOrderReviewFoot {
	border-top: 0;
	justify-content: center;
	background: #fff;
	padding: 0.55rem 0.85rem;
}
.posb-order-summary-body {
	flex: 1 1 auto;
	min-height: 0;
	overflow: auto;
	padding: 0.55rem 0.75rem;
}
.posb-order-summary-body .posb-summary {
	max-height: none;
	margin-bottom: 0;
	overflow: visible;
	border: 0;
	box-shadow: none;
	background: transparent;
	padding: 0;
	gap: 0;
}
.posb-od {
	display: flex;
	flex-direction: column;
	gap: 0.45rem;
	min-width: 0;
}
.posb-od-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.5rem;
}
.posb-od-title {
	font-size: 0.7rem;
	font-weight: 750;
	letter-spacing: 0.02em;
	text-transform: uppercase;
	color: #64748b;
}
.posb-od-badge {
	display: inline-flex;
	align-items: center;
	font-size: 0.62rem;
	font-weight: 750;
	padding: 0.14rem 0.45rem;
	border-radius: 999px;
	background: #eef2ff;
	color: #3730a3;
	white-space: nowrap;
}
.posb-od-person {
	display: flex;
	align-items: center;
	gap: 0.55rem;
	min-width: 0;
}
.posb-od-avatar {
	width: 34px;
	height: 34px;
	border-radius: 9px;
	flex: 0 0 34px;
	display: grid;
	place-items: center;
	background: color-mix(in srgb, var(--posb-accent) 12%, #fff);
	color: var(--posb-accent);
	font-size: 0.95rem;
	border: 1px solid color-mix(in srgb, var(--posb-accent) 18%, #e2e8f0);
}
.posb-od-person-copy {
	min-width: 0;
	display: flex;
	flex-direction: column;
	gap: 0.08rem;
}
.posb-od-person-copy strong {
	font-size: 0.88rem;
	font-weight: 750;
	color: #0f172a;
	line-height: 1.2;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.posb-od-person-copy span {
	display: inline-flex;
	align-items: center;
	gap: 0.28rem;
	font-size: 0.72rem;
	font-weight: 600;
	color: #475569;
	line-height: 1.15;
}
.posb-od-person-copy span i { font-size: 0.78rem; color: #94a3b8; }
.posb-od-person-copy span.is-muted { color: #94a3b8; font-weight: 550; }
.posb-od-chips {
	display: flex;
	flex-wrap: wrap;
	gap: 0.3rem;
}
.posb-od-chip {
	display: inline-flex;
	align-items: center;
	gap: 0.28rem;
	padding: 0.18rem 0.5rem;
	border-radius: 999px;
	font-size: 0.68rem;
	font-weight: 700;
	line-height: 1.2;
	border: 1px solid #e2e8f0;
	background: #fff;
	color: #334155;
}
.posb-od-chip i { font-size: 0.78rem; }
.posb-od-chip.is-home { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }
.posb-od-chip.is-store { background: #f8fafc; border-color: #e2e8f0; color: #475569; }
.posb-od-chip.is-online { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
.posb-od-chip.is-offline { background: #fff7ed; border-color: #fed7aa; color: #c2410c; }
.posb-od-chip.is-neutral { background: #f1f5f9; border-color: #e2e8f0; color: #64748b; }
.posb-od-meta {
	display: flex;
	flex-direction: column;
	gap: 0.22rem;
	padding-top: 0.15rem;
	border-top: 1px dashed #e2e8f0;
}
.posb-od-meta-row {
	display: grid;
	grid-template-columns: 14px auto minmax(0, 1fr);
	align-items: start;
	gap: 0.3rem 0.35rem;
	font-size: 0.72rem;
	line-height: 1.3;
	min-width: 0;
}
.posb-od-meta-row i {
	font-size: 0.78rem;
	color: #94a3b8;
	margin-top: 0.12rem;
}
.posb-od-meta-row em {
	font-style: normal;
	font-weight: 700;
	font-size: 0.62rem;
	letter-spacing: 0.03em;
	text-transform: uppercase;
	color: #94a3b8;
	margin-top: 0.1rem;
}
.posb-od-meta-row span {
	font-weight: 650;
	color: #0f172a;
	min-width: 0;
	word-break: break-word;
}
.posb-od-meta-row.is-wide {
	grid-template-columns: 14px auto minmax(0, 1fr);
}
@media (max-width: 900px) {
	.posb-order-review[data-review-mode="summary"] .posb-order-review-bottom,
	.posb-order-review[data-review-mode="payment"] .posb-order-review-bottom {
		grid-template-columns: 1fr;
	}
	.posb-order-review[data-review-mode="summary"] #posOrderSummaryPanel,
	.posb-order-review[data-review-mode="payment"] #posOrderSummaryPanel {
		border-right: 0;
		border-bottom: 1px solid var(--posb-border);
	}
}
.posb-ship-address {
	min-height: 6.5rem;
	height: 6.5rem;
	resize: vertical;
	line-height: 1.45;
}
.posb-ship-charge-hint {
	display: block;
	margin-top: 0.35rem;
	font-size: 0.68rem;
	font-weight: 650;
	color: var(--posb-muted);
}
.posb-ship {
	border: 1px solid #e8eef5;
	border-radius: 10px;
	padding: 0.55rem 0.6rem 0.2rem;
	background: #fafbfc;
	margin-bottom: 0.55rem;
}
.posb-saved-addr { margin-bottom: 0.55rem; }
.posb-saved-addr.is-hidden { display: none !important; }
.posb-saved-addr-list {
	display: flex;
	flex-direction: column;
	gap: 0.3rem;
	margin-bottom: 0.35rem;
}
.posb-saved-addr-btn,
.posb-saved-addr-new {
	width: 100%;
	border: 1px solid var(--posb-border);
	background: #fff;
	border-radius: 9px;
	padding: 0.45rem 0.55rem;
	text-align: left;
	cursor: pointer;
	display: flex;
	flex-direction: column;
	gap: 0.08rem;
}
.posb-saved-addr-btn strong,
.posb-saved-addr-new strong {
	font-size: 0.74rem;
	font-weight: 750;
	color: #334155;
}
.posb-saved-addr-btn small,
.posb-saved-addr-new small {
	font-size: 0.62rem;
	color: var(--posb-muted);
	font-weight: 600;
	line-height: 1.25;
}
.posb-saved-addr-btn.active,
.posb-saved-addr-new.active {
	border-color: var(--posb-accent);
	background: color-mix(in srgb, var(--posb-accent) 8%, #fff);
}
.posb-saved-addr-btn.active strong,
.posb-saved-addr-new.active strong { color: var(--posb-accent); }
.posb-ship-grid.is-locked .form-control,
.posb-ship-grid.is-locked .form-select {
	background: #f1f5f9;
	pointer-events: none;
}
.posb-pay-label {
	font-size: 0.7rem;
	font-weight: 700;
	color: var(--posb-muted);
	text-transform: uppercase;
	letter-spacing: .04em;
	margin-bottom: 0.35rem;
}
.posb-pay-channel {
	display: flex;
	flex-direction: column;
	gap: 0.35rem;
	margin-bottom: 0.75rem;
}
.posb-pay-channel-btn {
	--ch-bg: #f8fafc;
	--ch-fg: #334155;
	--ch-muted: #64748b;
	--ch-border: #e2e8f0;
	--ch-solid: #64748b;
	--ch-shadow: rgba(100, 116, 139, 0.25);
	appearance: none;
	width: 100%;
	border: 1px solid var(--ch-border);
	background: var(--ch-bg);
	border-radius: 10px;
	padding: 0.5rem 0.65rem;
	display: flex;
	align-items: center;
	gap: 0.55rem;
	text-align: left;
	cursor: pointer;
	color: var(--ch-fg);
	transition: background .14s ease, border-color .14s ease, box-shadow .14s ease, transform .14s ease;
}
.posb-pay-channel-btn:hover {
	border-color: var(--ch-solid);
	box-shadow: 0 1px 5px rgba(15, 23, 42, 0.06);
}
.posb-pay-ch-online {
	--ch-bg: #eff6ff;
	--ch-fg: #1e3a8a;
	--ch-muted: #2563eb;
	--ch-border: #93c5fd;
	--ch-solid: #3b82f6;
	--ch-shadow: rgba(59, 130, 246, 0.3);
}
.posb-pay-ch-mark {
	--ch-bg: #ecfdf5;
	--ch-fg: #065f46;
	--ch-muted: #059669;
	--ch-border: #a7f3d0;
	--ch-solid: #10b981;
	--ch-shadow: rgba(16, 185, 129, 0.3);
}
.posb-pay-channel-btn.active {
	background: var(--ch-solid);
	border-color: var(--ch-solid);
	color: #fff;
	box-shadow: 0 6px 16px var(--ch-shadow);
	transform: translateY(-1px);
}
.posb-pay-channel-ico {
	width: 2rem;
	height: 2rem;
	border-radius: 8px;
	background: #fff;
	color: var(--ch-solid);
	display: inline-flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
	font-size: 0.95rem;
	box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
}
.posb-pay-channel-btn.active .posb-pay-channel-ico {
	background: rgba(255, 255, 255, 0.22);
	color: #fff;
	box-shadow: none;
}
.posb-pay-channel-copy {
	display: flex;
	flex-direction: column;
	gap: 0.08rem;
	min-width: 0;
	flex: 1 1 auto;
}
.posb-pay-channel-copy strong {
	font-size: 0.8rem;
	font-weight: 750;
	line-height: 1.2;
	color: var(--ch-fg);
}
.posb-pay-channel-copy small {
	font-size: 0.65rem;
	font-weight: 600;
	line-height: 1.2;
	color: var(--ch-muted);
}
.posb-pay-channel-btn.active strong,
.posb-pay-channel-btn.active small {
	color: #fff;
}
.posb-pay-channel-btn.is-disabled,
.posb-pay-channel-btn:disabled {
	opacity: 0.55;
	cursor: not-allowed;
	filter: grayscale(0.35);
}
.posb-pay-online-note {
	display: flex;
	flex-direction: column;
	gap: 0.25rem;
	padding: 0.7rem 0.8rem;
	border-radius: 10px;
	background: #eff6ff;
	border: 1px solid #bfdbfe;
	margin-bottom: 0.65rem;
	font-size: 0.74rem;
	color: #1e40af;
	line-height: 1.35;
}
.posb-pay-online-note strong {
	font-size: 0.78rem;
	color: #1e3a8a;
}
#posPayMarkPanel.is-hidden,
#posPayOnlinePanel.is-hidden {
	display: none;
}
.posb-pay-info {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 0.45rem 0.55rem;
	margin-bottom: 0.65rem;
}
.posb-pay-info .posb-pay-info-full {
	grid-column: 1 / -1;
}
.posb-pay-info .posb-field label {
	font-size: 0.7rem;
	font-weight: 600;
	margin-bottom: 0.2rem;
}
.posb-pay {
	display: grid;
	grid-template-columns: repeat(3, 1fr);
	gap: 0.4rem;
	margin-bottom: 0.7rem;
}
.posb-edit-pay {
	margin-top: 0.65rem;
	padding: 0.65rem 0.7rem;
	border: 1px solid #bbf7d0;
	border-radius: 10px;
	background: #f0fdf4;
}
.posb-edit-pay.is-hidden,
.posb-edit-pay-due.is-hidden,
.posb-edit-pay-refund.is-hidden {
	display: none !important;
}
.posb-edit-pay-grid {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 0.45rem;
	margin-bottom: 0.45rem;
}
.posb-edit-pay-grid > div {
	display: flex;
	flex-direction: column;
	gap: 0.1rem;
	font-size: 0.72rem;
}
.posb-edit-pay-grid strong {
	font-size: 0.9rem;
	color: #0f172a;
}
.posb-edit-pay-due,
.posb-edit-pay-refund {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.5rem;
	padding: 0.4rem 0.5rem;
	border-radius: 8px;
	font-size: 0.78rem;
	font-weight: 650;
	margin-bottom: 0.4rem;
}
.posb-edit-pay-due {
	background: #fff7ed;
	border: 1px solid #fed7aa;
	color: #9a3412;
}
.posb-edit-pay-refund {
	background: #eff6ff;
	border: 1px solid #bfdbfe;
	color: #1e40af;
}
.posb-edit-refund-mark {
	display: inline-flex;
	align-items: center;
	gap: 0.3rem;
	font-size: 0.72rem;
	font-weight: 600;
	cursor: pointer;
}
.posb-edit-pay-note {
	font-size: 0.68rem;
	color: #64748b;
}
#posPayAmtReceived[readonly] {
	background: #f8fafc;
	color: #0f172a;
	font-weight: 700;
	cursor: default;
}
.posb-pay-btn {
	--t-bg: #f8fafc;
	--t-fg: #334155;
	--t-border: #e2e8f0;
	--t-solid: #64748b;
	--t-shadow: rgba(100, 116, 139, 0.22);
	appearance: none;
	border: 1px solid var(--t-border);
	background: var(--t-bg);
	border-radius: 9px;
	padding: 0.45rem 0.2rem;
	font-size: 0.68rem;
	font-weight: 700;
	color: var(--t-fg);
	display: flex;
	flex-direction: column;
	align-items: center;
	gap: 0.2rem;
	cursor: pointer;
	transition: background .14s ease, border-color .14s ease, box-shadow .14s ease, transform .14s ease;
}
.posb-pay-btn i { font-size: 1rem; color: var(--t-solid); }
.posb-pay-btn span { line-height: 1.1; }
.posb-pay-cash { --t-bg: #ecfdf5; --t-fg: #065f46; --t-border: #a7f3d0; --t-solid: #10b981; --t-shadow: rgba(16, 185, 129, 0.28); }
.posb-pay-upi { --t-bg: #eff6ff; --t-fg: #1e3a8a; --t-border: #93c5fd; --t-solid: #3b82f6; --t-shadow: rgba(59, 130, 246, 0.28); }
.posb-pay-card { --t-bg: #f5f3ff; --t-fg: #5b21b6; --t-border: #c4b5fd; --t-solid: #8b5cf6; --t-shadow: rgba(139, 92, 246, 0.28); }
.posb-pay-btn:hover {
	border-color: var(--t-solid);
	box-shadow: 0 1px 4px rgba(15, 23, 42, 0.06);
}
.posb-pay-btn.active {
	background: var(--t-solid);
	border-color: var(--t-solid);
	color: #fff;
	box-shadow: 0 5px 14px var(--t-shadow);
	transform: translateY(-1px);
}
.posb-pay-btn.active i { color: #fff; }
.posb-discount {
	margin: 0.55rem 0 0.35rem;
}
.posb-discount-table {
	width: 100%;
	border-collapse: collapse;
	table-layout: fixed;
	font-size: 0.72rem;
	border: 1px solid #d1d5db;
	border-radius: 6px;
	overflow: hidden;
	background: #fff;
}
.posb-discount-table thead th {
	background: #111827;
	color: #fff;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.02em;
	padding: 0.35rem 0.4rem;
	text-align: left;
	border-right: 1px solid #374151;
	white-space: nowrap;
}
.posb-discount-table thead th:last-child {
	border-right: 0;
}
.posb-discount-table tbody td {
	padding: 0.35rem 0.4rem;
	border-top: 1px solid #e5e7eb;
	border-right: 1px solid #e5e7eb;
	vertical-align: middle;
	background: #fff;
}
.posb-discount-table tbody td:last-child {
	border-right: 0;
}
.posb-discount-type-cell {
	font-weight: 750;
	color: #111827;
	white-space: nowrap;
}
.posb-discount-table th:nth-child(1),
.posb-discount-table td:nth-child(1) { width: 40%; }
.posb-discount-table th:nth-child(2),
.posb-discount-table td:nth-child(2) { width: 28%; }
.posb-discount-table th:nth-child(3),
.posb-discount-table td:nth-child(3) { width: 32%; }
.posb-discount-table input.form-control {
	width: 100%;
	min-width: 0;
	padding: 0.28rem 0.35rem;
	font-size: 0.72rem;
	border-radius: 6px;
	text-align: right;
}

.posb-totals {
	background: var(--posb-soft);
	border: 1px solid var(--posb-border);
	border-radius: 10px;
	padding: 0.55rem 0.7rem;
	margin-bottom: 0.65rem;
}
.posb-total-row {
	display: flex;
	justify-content: space-between;
	align-items: center;
	font-size: 0.8rem;
	padding: 0.12rem 0;
}
.posb-total-row.muted { color: var(--posb-muted); }
.posb-total-row.payable {
	margin-top: 0.25rem;
	padding-top: 0.4rem;
	border-top: 1px dashed #cbd5e1;
	font-size: 0.95rem;
}
.posb-total-row.payable strong { font-size: 1.15rem; color: var(--posb-accent); }

.posb-checkout-btn {
	width: 100%;
	flex: 0 0 auto;
	display: flex !important;
	align-items: center;
	justify-content: center;
	padding: 0.7rem 0.95rem !important;
	border-radius: 10px !important;
	font-weight: 700;
	background: var(--posb-accent) !important;
	border-color: var(--posb-accent) !important;
	margin-top: auto;
	text-align: center;
}
.posb-checkout-btn:disabled { opacity: .65; }
.posb-checkout-label {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: 0.35rem;
	width: 100%;
}
.posb-checkout-label i {
	margin: 0 !important;
	font-size: 0.95em;
}
.posb-checkout-label .isax-arrow-right-3 {
	order: 2;
}
.posb-checkout-amt {
	background: rgba(255,255,255,.18);
	padding: 0.2rem 0.55rem;
	border-radius: 999px;
	font-size: 0.85rem;
}
.posb-msg {
	flex: 0 0 auto;
	display: none;
	align-items: flex-start;
	gap: 0.45rem;
	margin: 0;
	font-size: 0.76rem;
	line-height: 1.35;
	border-radius: 8px;
	padding: 0.4rem 0.55rem 0.4rem 0.65rem;
	max-width: 100%;
}
.posb-msg:not(:empty) {
	display: flex;
}
.posb-msg.ok {
	color: #047857;
	background: #ecfdf5;
	border: 1px solid #a7f3d0;
}
.posb-msg.err {
	color: #b91c1c;
	background: #fef2f2;
	border: 1px solid #fecaca;
}
.posb-msg-body {
	flex: 1 1 auto;
	min-width: 0;
}
.posb-msg-close {
	flex: 0 0 auto;
	border: 0;
	background: transparent;
	color: inherit;
	opacity: 0.7;
	padding: 0;
	margin: 0;
	line-height: 1;
	font-size: 1rem;
	cursor: pointer;
	width: 1.25rem;
	height: 1.25rem;
	display: grid;
	place-items: center;
	border-radius: 4px;
}
.posb-msg-close:hover { opacity: 1; background: rgba(15, 23, 42, 0.06); }
.posb-msg a { font-weight: 700; }
.posb-msg .posb-invoice-btn {
	display: inline-flex;
	align-items: center;
	gap: 0.35rem;
	margin-left: 0.35rem;
	vertical-align: middle;
	border-radius: 999px;
	font-weight: 700;
	padding: 0.28rem 0.7rem;
	font-size: 0.74rem;
	line-height: 1.2;
	text-decoration: none;
}
.posb-msg .posb-invoice-btn i {
	font-size: 0.72rem;
}
.posb-item.flash { animation: posbFlash .45s ease; }
@keyframes posbFlash {
	0% { background: #dbeafe; }
	100% { background: #fff; }
}
</style>

<script>
(function () {
	var urls = {
		locations: <?php echo json_encode(base_url('pos-books/locations')); ?>,
		search: <?php echo json_encode(base_url('pos-books/search')); ?>,
		booksets: <?php echo json_encode(base_url('pos-books/booksets')); ?>,
		booksetDetail: <?php echo json_encode(base_url('pos-books/bookset-detail/')); ?>,
		boards: <?php echo json_encode(base_url('pos-books/boards')); ?>,
		grades: <?php echo json_encode(base_url('pos-books/grades')); ?>,
		cities: <?php echo json_encode(base_url('pos-books/cities')); ?>,
		customers: <?php echo json_encode(base_url('pos-books/customers')); ?>,
		customerAddresses: <?php echo json_encode(base_url('pos-books/customer-addresses')); ?>,
		checkout: <?php echo json_encode(base_url('pos-books/checkout')); ?>,
		pendingOrder: <?php echo json_encode(base_url('pos-books/pending-order')); ?>,
		markPayment: <?php echo json_encode(base_url('pos-books/mark-payment')); ?>,
		initiateOnline: <?php echo json_encode(base_url('pos-books/initiate-online')); ?>,
		verifyRazorpay: <?php echo json_encode(base_url('pos-books/verify-razorpay')); ?>,
		editOrder: <?php echo json_encode(base_url('pos-books/edit-order')); ?>,
		updateOrder: <?php echo json_encode(base_url('pos-books/update-order')); ?>,
		salesView: <?php echo json_encode(base_url('orders/view/')); ?>,
		ordersView: <?php echo json_encode(base_url('orders/view/')); ?>,
		markDelivered: <?php echo json_encode(base_url('orders/move_to_delivered_single')); ?>,
		downloadInvoice: <?php echo json_encode(base_url('orders/download_invoice/')); ?>,
		placeholder: <?php echo json_encode(isset($default_product_image) ? $default_product_image : (function_exists('vendor_product_fallback_image_url') ? vendor_product_fallback_image_url() : base_url('assets/template/img/favicon.png'))); ?>
	};
	var posStates = <?php echo json_encode(isset($pos_states) && is_array($pos_states) ? $pos_states : array()); ?>;
	var posShippingCharge = <?php echo json_encode(isset($pos_shipping_charge) ? (float)$pos_shipping_charge : 60.0); ?>;
	var paymentConfig = <?php echo json_encode(isset($payment_config) && is_array($payment_config) ? $payment_config : array('configured' => false, 'checkout_method' => '', 'label' => 'Pay Online', 'razorpay_key_id' => '')); ?>;

	var cart = [];
	var searchTimer = null;
	var booksetTimer = null;
	var saleRef = 'POSB' + Date.now() + Math.floor(Math.random() * 900 + 100);
	var suppressFilterSearch = false;
	var booksetsLoadedOnce = false;
	var collectOrder = null;
	var editOrder = null;
	var editOriginalCart = [];
	function getUnselectedNotesText() {
		var parts = [];
		Object.keys(unselectedBooksetNotes).forEach(function (k) {
			var v = String(unselectedBooksetNotes[k] || '').trim();
			if (v) parts.push('Unselected note: ' + v);
		});
		var dlParts = [];
		Object.keys(deliverLaterBooksetNotes).forEach(function (k) {
			var v = String(deliverLaterBooksetNotes[k] || '').trim();
			if (!v) return;
			var el = document.querySelector('[data-deliver-later-note-bs="' + k + '"]');
			var nm = el ? (el.getAttribute('data-deliver-later-item-name') || '') : '';
			dlParts.push(nm ? (nm + ': ' + v) : v);
		});
		if (dlParts.length) parts.push('Deliver later note: ' + dlParts.join('; '));
		return parts.join(' | ');
	}
	var removedBooksetPackages = {};
	var unselectedBooksetNotes = {};
	var deliverLaterBooksetNotes = {};
	var deliverLaterItemsMap = {};
	document.addEventListener('input', function (e) {
		var inp = e.target && e.target.closest ? e.target.closest('[data-unselected-note-bs]') : null;
		if (inp) {
			var key = inp.getAttribute('data-unselected-note-bs') || '';
			unselectedBooksetNotes[key] = inp.value || '';
			document.querySelectorAll('[data-unselected-note-bs]').forEach(function (other) {
				if (other !== inp && (other.getAttribute('data-unselected-note-bs') || '') === key) {
					other.value = inp.value || '';
				}
			});
			return;
		}
		var dlInp = e.target && e.target.closest ? e.target.closest('[data-deliver-later-note-bs]') : null;
		if (dlInp) {
			var dlKey = dlInp.getAttribute('data-deliver-later-note-bs') || '';
			deliverLaterBooksetNotes[dlKey] = dlInp.value || '';
			document.querySelectorAll('[data-deliver-later-note-bs]').forEach(function (other) {
				if (other !== dlInp && (other.getAttribute('data-deliver-later-note-bs') || '') === dlKey) {
					other.value = dlInp.value || '';
				}
			});
		}
	});
	document.addEventListener('change', function (e) {
		var dlCheck = e.target && e.target.classList && e.target.classList.contains('posb-dl-check') ? e.target : null;
		if (!dlCheck) return;
		e.stopPropagation();
		var pkgId = dlCheck.getAttribute('data-pkg-id') || '';
		var compIdx = dlCheck.getAttribute('data-comp-idx') || '';
		var key = pkgId + ':' + compIdx;
		var li = dlCheck.closest('.posb-pkg-item');
		var label = dlCheck.closest('.posb-dl-label');
		var cb = li ? li.querySelector('.posb-pkg-item-check') : null;
		if (cb && !cb.checked) {
			cb.checked = true;
			cb.dispatchEvent(new Event('change', { bubbles: true }));
		}
		if (dlCheck.checked) {
			deliverLaterItemsMap[key] = true;
			if (label) label.classList.add('is-active');
			if (li) li.classList.add('is-deliver-later');
		} else {
			delete deliverLaterItemsMap[key];
			if (label) label.classList.remove('is-active');
			if (li) li.classList.remove('is-deliver-later');
		}
		if (typeof syncBooksetSelectionUI === 'function') {
			syncBooksetSelectionUI();
		}
		if (typeof renderCart === 'function') {
			renderCart();
		}
	});

	function isCollectMode() {
		return !!(collectOrder && (
			collectOrder.order_unique_id ||
			(collectOrder.order && collectOrder.order.order_unique_id)
		));
	}

	function isEditMode() {
		return !!(editOrder && editOrder.order && editOrder.order.order_unique_id);
	}

	function collectRefFromUrl() {
		try {
			var u = new URL(window.location.href);
			return (u.searchParams.get('collect') || u.searchParams.get('order') || '').trim();
		} catch (e) {
			var m = /[?&](?:collect|order)=([^&]+)/.exec(window.location.search || '');
			return m ? decodeURIComponent(m[1]) : '';
		}
	}

	function editRefFromUrl() {
		try {
			var u = new URL(window.location.href);
			return (u.searchParams.get('edit') || '').trim();
		} catch (e) {
			var m = /[?&]edit=([^&]+)/.exec(window.location.search || '');
			return m ? decodeURIComponent(m[1]) : '';
		}
	}

	function editAlreadyPaid() {
		if (!editOrder) return 0;
		var n = parseFloat(editOrder.already_paid);
		return isNaN(n) ? 0 : Math.max(0, n);
	}

	function syncEditPaymentPanel() {
		var panel = document.getElementById('posEditPaymentPanel');
		if (!panel) return;
		if (!isEditMode()) {
			panel.classList.add('is-hidden');
			return;
		}
		var totals = computeCartTotals();
		var newTotal = totals && totals.payable > 0 ? totals.payable : 0;
		var paid = editAlreadyPaid();
		panel.classList.toggle('is-hidden', !(paid > 0.009));
		var delta = Math.round((newTotal - paid) * 100) / 100;
		var paidEl = document.getElementById('posEditAlreadyPaid');
		var totalEl = document.getElementById('posEditNewTotal');
		var dueWrap = document.getElementById('posEditDueWrap');
		var dueEl = document.getElementById('posEditDue');
		var refundWrap = document.getElementById('posEditRefundWrap');
		var refundEl = document.getElementById('posEditRefund');
		var markPay = document.getElementById('posPayMarkPanel');
		var channelWrap = document.getElementById('posPayChannelChips');
		if (paidEl) paidEl.textContent = money(paid);
		if (totalEl) totalEl.textContent = money(newTotal);
		if (dueWrap && dueEl) {
			dueWrap.classList.toggle('is-hidden', !(delta > 0.009));
			dueEl.textContent = money(Math.max(0, delta));
		}
		if (refundWrap && refundEl) {
			refundWrap.classList.toggle('is-hidden', !(delta < -0.009));
			refundEl.textContent = money(Math.abs(Math.min(0, delta)));
		}
		var needCollect = delta > 0.009;
		if (markPay) markPay.classList.toggle('is-hidden', !needCollect);
		if (channelWrap) channelWrap.classList.toggle('is-hidden', !needCollect);
		if (needCollect) {
			document.getElementById('posPayChannel').value = 'mark';
			document.querySelectorAll('#posPayChannelChips .posb-pay-channel-btn').forEach(function (b) {
				b.classList.toggle('active', b.getAttribute('data-pay-channel') === 'mark');
			});
			var amtEl = document.getElementById('posPayAmtReceived');
			if (amtEl) amtEl.value = String(Math.round(delta));
			syncPayChannelUI();
		}
	}

	function select2Ready() {
		return (typeof window.jQuery !== 'undefined' && window.jQuery.fn && window.jQuery.fn.select2);
	}

	function destroySelect2(el) {
		if (!el || !select2Ready()) return;
		var $ = window.jQuery;
		var $el = $(el);
		$el.off('.posbNativeGuard');
		if ($el.data('select2') || $el.hasClass('select2-hidden-accessible')) {
			try { $el.select2('destroy'); } catch (e) {}
		}
		// Remove only this select's leftover container (not every container in the label).
		$el.nextAll('.select2-container').remove();
		$el.removeClass('select2-hidden-accessible')
			.removeAttr('data-select2-id tabindex aria-hidden aria-labelledby aria-controls');
	}

	function guardNativeSelect(el) {
		if (!el || !select2Ready()) return;
		var $ = window.jQuery;
		var $el = $(el);
		// Stop the browser native picker from opening beside Select2.
		$el.off('.posbNativeGuard').on('mousedown.posbNativeGuard click.posbNativeGuard focus.posbNativeGuard keydown.posbNativeGuard', function (e) {
			e.preventDefault();
			e.stopPropagation();
			return false;
		});
		el.setAttribute('tabindex', '-1');
		el.setAttribute('aria-hidden', 'true');
	}

	function initOneSelect2(el) {
		if (!select2Ready() || !el) return;
		if (el.classList && el.classList.contains('no-select2')) return;
		var $ = window.jQuery;
		var $el = $(el);
		destroySelect2(el);
		// Must attach dropdown to body — .posb .card has overflow:hidden and clips the menu.
		var isLocation = (el.id === 'posLocation');
		$el.select2({
			width: '100%',
			dropdownParent: $(document.body),
			placeholder: ($el.data('placeholder') || $el.find('option[value=""]').first().text() || 'Select'),
			allowClear: !isLocation && !!$el.find('option[value=""]').length,
			minimumResultsForSearch: isLocation ? 8 : 0,
			dropdownCssClass: 'posb-select2-dropdown',
			templateResult: formatPosSelect2Label,
			templateSelection: formatPosSelect2Label
		});
		$el.next('.select2-container').removeClass('select2-hidden-accessible').removeAttr('aria-hidden tabindex');
		guardNativeSelect(el);
	}

	var POS_KEEP_UPPER = /^(CBSE|ICSE|IGCSE|IB|SSC|HSC|NCERT|GST|POS|KG|UKG|LKG|JR|SR|I|II|III|IV|V|VI|VII|VIII|IX|X|XI|XII)$/;
	function formatPosSelect2Label(item) {
		if (!item || !item.text) return item ? item.text : '';
		var txt = String(item.text).trim();
		if (!txt) return txt;
		// Convert ALL-CAPS or inconsistent text to clean Title Case while preserving acronyms
		if (txt === txt.toUpperCase() && /[A-Z]{2,}/.test(txt)) {
			txt = txt.toLowerCase().replace(/(^|[\s,\-\/\(\)\.]+)([a-z]+)/g, function (m, sep, word) {
				var up = word.toUpperCase();
				if (POS_KEEP_UPPER.test(up)) return sep + up;
				return sep + word.charAt(0).toUpperCase() + word.slice(1);
			});
		}
		return txt;
	}

	function initPosSelect2(selector) {
		if (!select2Ready()) return;
		var $ = window.jQuery;
		$(selector || '.posb .posb-select2').each(function () {
			initOneSelect2(this);
		});
	}

	function setSelectValue(id, value) {
		var el = document.getElementById(id);
		if (!el) return;
		el.value = value == null ? '' : String(value);
		if (select2Ready() && window.jQuery(el).hasClass('select2-hidden-accessible')) {
			window.jQuery(el).val(el.value).trigger('change');
		}
	}

	function money(n) {
		return '₹' + (Number(n) || 0).toFixed(2);
	}

	function locId() {
		var locked = document.getElementById('posLocationLocked');
		if (locked) {
			var lv = parseInt(locked.value, 10);
			if (lv > 0) return lv;
		}
		var el = document.getElementById('posLocation');
		var v = el ? parseInt(el.value, 10) : 0;
		return v > 0 ? v : 0;
	}

	function setMsg(html, ok) {
		var el = document.getElementById('posMsg');
		if (!el) return;
		el.className = 'posb-msg' + (html ? (ok ? ' ok' : ' err') : '');
		if (!html) {
			el.innerHTML = '';
			return;
		}
		el.innerHTML = '<div class="posb-msg-body">' + html + '</div>' +
			'<button type="button" class="posb-msg-close" id="posMsgClose" title="Dismiss" aria-label="Dismiss">&times;</button>';
	}

	/** Same green pill style as order-page Invoice download button. */
	function invoiceDownloadBtn(url) {
		return '<a href="' + url + '" class="btn btn-sm btn-success posb-invoice-btn" target="_blank" rel="noopener">' +
			'<i class="fa fa-download"></i> Invoice</a>';
	}

	function cartKey(item) {
		if (item.line_type === 'bookset_package') {
			return 'bs:' + item.bookset_id + ':' + item.package_id;
		}
		return 'p:' + item.product_id;
	}

	function cartCount() {
		var n = 0;
		cart.forEach(function (l) { n += l.qty; });
		return n;
	}

	function addToCart(item) {
		var key = cartKey(item);
		for (var i = 0; i < cart.length; i++) {
			if (cartKey(cart[i]) === key) {
				cart[i].qty += item.qty || 1;
				if (item.qty_available !== null && item.qty_available !== undefined && item.qty_available !== '') {
					cart[i].qty_available = item.qty_available;
				}
				if (item.stock_by_location) {
					cart[i].stock_by_location = item.stock_by_location;
				}
				if (item.makeable_qty !== null && item.makeable_qty !== undefined) {
					cart[i].makeable_qty = item.makeable_qty;
				}
				if (item.components) cart[i].components = item.components;
				renderCart();
				return;
			}
		}
		cart.push(item);
		renderCart();
	}

	function stockClass(qty) {
		qty = Number(qty) || 0;
		if (qty <= 0) return 'out';
		if (qty <= 5) return 'low';
		return '';
	}

	/** Resolve stock for the selected warehouse + best other location. */
	function resolveLineStockInfo(line) {
		var rows = (line && line.stock_by_location) ? line.stock_by_location : [];
		var selectedId = Number(locId()) || 0;
		var atSelected = null;
		var bestOther = null;
		var total = 0;
		rows.forEach(function (r) {
			var q = Number(r.qty) || 0;
			total += q;
			if (selectedId > 0 && Number(r.location_id) === selectedId) {
				atSelected = { qty: q, name: r.name || 'Selected warehouse' };
			} else if (q > 0 && (!bestOther || q > bestOther.qty)) {
				bestOther = { qty: q, name: r.name || 'Other location' };
			}
		});
		if (atSelected === null) {
			if (line && line.qty_available !== null && line.qty_available !== undefined && line.qty_available !== '') {
				atSelected = { qty: Number(line.qty_available) || 0, name: 'Selected warehouse' };
			} else if (selectedId <= 0) {
				atSelected = { qty: total, name: 'All locations' };
			} else {
				atSelected = { qty: 0, name: 'Selected warehouse' };
			}
		}
		return { atSelected: atSelected, bestOther: bestOther, total: total };
	}

	function productStockBadge(qtyOrLine, cartQty) {
		var info = null;
		var n;
		if (qtyOrLine && typeof qtyOrLine === 'object') {
			info = resolveLineStockInfo(qtyOrLine);
			n = info.atSelected ? Number(info.atSelected.qty) : NaN;
			cartQty = cartQty != null ? cartQty : (Number(qtyOrLine.qty) || 1);
		} else {
			n = Number(qtyOrLine);
			cartQty = cartQty != null ? Number(cartQty) : 1;
		}
		if (n === null || n === undefined || isNaN(n)) {
			return '<span class="posb-stock out" title="Stock n/a">n/a</span>';
		}
		var need = Math.max(1, Number(cartQty) || 1);
		if (n <= 0) {
			if (info && info.bestOther && info.bestOther.qty > 0) {
				var otherName = String(info.bestOther.name || 'other');
				if (otherName.length > 14) otherName = otherName.slice(0, 12) + '…';
				return '<span class="posb-stock low" title="None in selected warehouse; ' +
					escapeHtml(info.bestOther.name) + ' has ' + info.bestOther.qty +
					'">' + escapeHtml(otherName) + ': ' + info.bestOther.qty + '</span>';
			}
			return '<span class="posb-stock out" title="No stock in selected warehouse">Out of stock</span>';
		}
		if (need > n) {
			return '<span class="posb-stock low" title="Cart qty ' + need + ' exceeds available ' + n +
				'">Only ' + n + '</span>';
		}
		return '<span class="posb-stock ' + stockClass(n) + '" title="' + n + ' in selected warehouse">' + n + ' left</span>';
	}

	function computeMakeableQty(components) {
		var comps = components || [];
		var minUnits = null;
		var worstShort = 0;
		var hasStockable = false;
		comps.forEach(function (c) {
			if (!c || c.qty_available === null || c.qty_available === undefined || c.qty_available === '') return;
			hasStockable = true;
			var needed = Math.max(1, Number(c.quantity) || 1);
			var stock = Number(c.qty_available) || 0;
			var units = Math.floor(stock / needed);
			if (minUnits === null || units < minUnits) minUnits = units;
			if (stock < needed) {
				var short = Math.ceil(needed - stock);
				if (short > worstShort) worstShort = short;
			}
		});
		if (!hasStockable || minUnits === null) return null;
		if (minUnits <= 0 && worstShort > 0) return -worstShort;
		return minUnits;
	}

	function makeableBadge(qty, opts) {
		opts = opts || {};
		if (qty === null || qty === undefined || qty === '') {
			return opts.allowEmpty ? '' : '<span class="posb-stock out" title="Stock n/a">n/a</span>';
		}
		var n = Number(qty);
		if (isNaN(n)) return opts.allowEmpty ? '' : '<span class="posb-stock out">n/a</span>';
		if (n <= 0) {
			var shortTitle = n < 0
				? ('Out of stock — short by ' + Math.abs(n))
				: 'Out of stock';
			return '<span class="posb-stock out" title="' + escapeHtml(shortTitle) + '">Out of stock</span>';
		}
		return '<span class="posb-stock ' + stockClass(n) + '" title="Can make ~' + n + ' from warehouse stock">' + n + '</span>';
	}

	function pkgTypePill(isIt) {
		var t = isIt || 'mandatory';
		if (t === 'optional') return '<span class="posb-cart-pill is-optional">Optional</span>';
		if (t === 'mandatory+optional') return '<span class="posb-cart-pill is-mo">Choice</span>';
		return '<span class="posb-cart-pill">Included</span>';
	}

	function renderCartLineQty(idx, qty) {
		return '<div class="posb-qty">' +
			'<button type="button" data-qty-dec="' + idx + '" aria-label="Decrease">−</button>' +
			'<input type="number" min="1" class="qty-input" data-idx="' + idx + '" value="' + qty + '">' +
			'<button type="button" data-qty-inc="' + idx + '" aria-label="Increase">+</button>' +
		'</div>';
	}

	function renderProductCartLine(line, idx) {
				var lineTotal = line.unit_price * line.qty - (line.discount || 0);
				var thumb = line.image_url || urls.placeholder;
		var thumbIsFallback = !line.image_url || thumb === urls.placeholder;
		var info = resolveLineStockInfo(line);
		var avail = info.atSelected ? Number(info.atSelected.qty) : 0;
		var need = Math.max(1, Number(line.qty) || 1);
		var stateCls = '';
		if (avail <= 0 && !(info.bestOther && info.bestOther.qty > 0)) stateCls = ' is-oos';
		else if (avail <= 0 || need > avail) stateCls = ' is-short';
		var stockHtml = productStockBadge(line, line.qty);
		return '<div class="posb-cart-line' + stateCls + '" title="' + escapeHtml(line.name) + '">' +
						'<div class="posb-cart-thumb"><img' + (thumbIsFallback ? ' class="is-favicon-fallback"' : '') + ' src="' + escapeHtml(thumb) + '" alt="" onerror="this.onerror=null;this.classList.add(\'is-favicon-fallback\');this.src=\'' + urls.placeholder + '\';"></div>' +
			'<div class="posb-cart-name">' + displayTitle(line.name) + '</div>' +
					'<div class="posb-cart-amt">' + money(lineTotal) + '</div>' +
					'<div class="posb-cart-line-bot">' +
				renderCartLineQty(idx, line.qty) +
				'<span class="posb-cart-stock">' + stockHtml + '</span>' +
				'<button type="button" class="posb-cart-remove" data-remove="' + idx + '" title="Remove" aria-label="Remove"><i class="isax isax-trash"></i></button>' +
					'</div></div>';
	}

	function renderBooksetComponentList(line) {
		var comps = line.components || [];
		if (!comps.length) return '';
		var pkgQty = Math.max(1, Number(line.qty) || 1);
		var html = '<ul class="posb-cart-pkg-books">';
		comps.forEach(function (c) {
			var name = c.display_name || c.product_name || c.name || ('Item #' + (c.legacy_product_id || c.product_id || c.id || ''));
			var perPkg = Math.max(1, Number(c.quantity) || Number(c.qty) || 1);
			var totalQty = perPkg * pkgQty;
			var stockHtml = '';
			if (c.qty_available !== null && c.qty_available !== undefined && c.qty_available !== '') {
				var avail = Number(c.qty_available);
				if (!isNaN(avail)) {
					if (avail <= 0) {
						stockHtml = '<span class="posb-stock out" title="Out of stock in selected warehouse">Out of stock</span>';
					} else if (avail < totalQty) {
						stockHtml = '<span class="posb-stock low" title="Warehouse stock: ' + avail + ' (need ' + totalQty + ')">' + avail + ' in stock</span>';
					} else {
						stockHtml = '<span class="posb-stock ' + stockClass(avail) + '" title="Warehouse stock: ' + avail + '">' + avail + ' in stock</span>';
					}
				}
			}
			var rawPrice = (c.unit_price !== undefined && c.unit_price !== null && c.unit_price !== '') ? Number(c.unit_price)
				: ((c.price !== undefined && c.price !== null && c.price !== '') ? Number(c.price)
				: ((c.mrp !== undefined && c.mrp !== null && c.mrp !== '') ? Number(c.mrp) : 0));
			var priceHtml = (!isNaN(rawPrice) && rawPrice > 0)
				? '<span class="posb-cart-pkg-book-price">' + money(rawPrice * totalQty) + '</span>'
				: '';
			var fromPkgHtml = c._from_package
				? ' <span style="font-size:11px;color:#64748b;font-weight:500;">(from ' + escapeHtml(c._from_package) + ')</span>'
				: '';
			html += '<li class="posb-cart-pkg-book">' +
				'<span class="posb-cart-pkg-book-name">' + escapeHtml(name) + fromPkgHtml + '</span>' +
				'<span class="posb-cart-pkg-book-meta">' +
					stockHtml +
					priceHtml +
					'<span class="posb-cart-pkg-book-qty">×' + totalQty + '</span>' +
				'</span>' +
			'</li>';
		});
		html += '</ul>';
		return html;
	}

	function renderBooksetCartLine(line, idx) {
		var lineTotal = line.unit_price * line.qty - (line.discount || 0);
		var comps = line.components || [];
		var makeable = (line.makeable_qty !== null && line.makeable_qty !== undefined)
			? line.makeable_qty
			: computeMakeableQty(comps);
		var metaBits = [];
		metaBits.push(pkgTypePill(line.pkg_is_it));
		if (comps.length) metaBits.push(comps.length + ' book' + (comps.length === 1 ? '' : 's'));
		if (line.qty > 1) metaBits.push(money(line.unit_price) + ' each');
		if (makeable !== null) {
			metaBits.push('<span class="posb-cart-makeable">' + makeableBadge(makeable) + '</span>');
		}
		metaBits.push('<span class="posb-cart-qty-pill">×' + line.qty + '</span>');
		var removeHtml = (isCollectMode() && !isEditMode())
			? ''
			: '<button type="button" class="posb-cart-remove" data-remove="' + idx + '" title="Remove" aria-label="Remove"><i class="isax isax-trash"></i></button>';
		return '<div class="posb-cart-line is-bookset">' +
			'<div class="posb-cart-pkg-head">' +
				'<div class="posb-cart-pkg-head-main">' +
					'<div class="posb-cart-pkg-name">' + escapeHtml(line.package_name || line.name) + '</div>' +
					'<div class="posb-cart-pkg-meta">' + metaBits.join('') + '</div>' +
				'</div>' +
				'<div class="posb-cart-pkg-head-right">' +
					'<div class="posb-cart-amt">' + money(lineTotal) + '</div>' +
					removeHtml +
				'</div>' +
			'</div>' +
			renderBooksetComponentList(line) +
		'</div>';
	}

	function buildCartHtml() {
		if (!cart.length) {
			if (isEditMode() && editOriginalCart.length) {
				var origHtml = '<div class="posb-edit-existing-box" style="padding:10px;border:1px dashed #cbd5e1;border-radius:10px;background:#f8fafc;">' +
					'<div style="font-weight:700;font-size:12.5px;color:#0f172a;margin-bottom:4px;">Current order items (' + editOriginalCart.length + ')</div>' +
					'<div style="font-size:11.5px;color:#64748b;margin-bottom:8px;">Add items from the left to replace them, or continue without editing items.</div>' +
					'<ul style="list-style:none;padding:0;margin:0 0 10px 0;max-height:140px;overflow:auto;font-size:12px;">';
				editOriginalCart.forEach(function (ol) {
					var oAmt = (Number(ol.unit_price) || 0) * (Number(ol.qty) || 1) - (Number(ol.discount) || 0);
					origHtml += '<li style="display:flex;justify-content:space-between;gap:8px;padding:3px 0;border-bottom:1px solid #e2e8f0;">' +
						'<span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + escapeHtml(ol.package_name || ol.name || 'Item') + ' ×' + (ol.qty || 1) + '</span>' +
						'<strong style="flex-shrink:0;">' + money(oAmt) + '</strong>' +
					'</li>';
				});
				origHtml += '</ul>' +
					'<div style="display:flex;flex-direction:column;gap:6px;">' +
						'<button type="button" class="btn btn-sm btn-success w-100" data-edit-keep-items="1"><i class="isax isax-tick-circle me-1"></i>Continue without editing items</button>' +
						'<button type="button" class="btn btn-sm btn-outline-secondary w-100" data-edit-load-items="1"><i class="isax isax-edit-2 me-1"></i>Load existing items into cart</button>' +
					'</div>' +
				'</div>';
				return origHtml;
			}
			return '<div class="posb-empty compact"><div class="posb-empty-icon sm"><i class="isax isax-shopping-cart"></i></div><small class="text-muted">Cart is empty</small></div>';
		}
		var html = '';
		var rendered = {};
		cart.forEach(function (line, idx) {
			if (rendered[idx]) return;
			if (line.line_type !== 'bookset_package') {
				html += renderProductCartLine(line, idx);
				rendered[idx] = true;
				return;
			}
			var booksetId = line.bookset_id;
			var booksetName = line.bookset_name || 'Bookset';
			var groupHtml = '';
			var groupTotal = 0;
			var pkgCount = 0;
			var groupMakeable = null;
			var deliverLaterComps = [];
			var deliverLaterTotal = 0;
			var unselectedComps = [];
			var unselectedTotal = 0;
			cart.forEach(function (pkgLine, pkgIdx) {
				if (pkgLine.line_type !== 'bookset_package' || pkgLine.bookset_id !== booksetId) return;
				groupTotal += (pkgLine.unit_price * pkgLine.qty) - (pkgLine.discount || 0);
				groupHtml += renderBooksetCartLine(pkgLine, pkgIdx);
				rendered[pkgIdx] = true;
				pkgCount += 1;
				var mq = (pkgLine.makeable_qty !== null && pkgLine.makeable_qty !== undefined)
					? pkgLine.makeable_qty
					: computeMakeableQty(pkgLine.components || []);
				if (mq !== null && (groupMakeable === null || mq < groupMakeable)) groupMakeable = mq;
				var fromPkgName = pkgLine.package_name || pkgLine.name || '';
				(pkgLine.components || []).forEach(function (cc, ccIdx) {
					var dlKey = String(pkgLine.package_id || '') + ':' + String(cc._orig_idx !== undefined ? cc._orig_idx : ccIdx);
					if (deliverLaterItemsMap[dlKey]) {
						var cQty = Math.max(1, Number(cc.quantity) || 1);
						var cUnit = Number(cc.unit_price) || 0;
						deliverLaterTotal += cUnit * cQty;
						deliverLaterComps.push(Object.assign({}, cc, { _from_package: fromPkgName, _dl_key: dlKey }));
					}
				});
				var pkgTypeNorm = String(pkgLine.pkg_is_it || 'mandatory').toLowerCase();
				if (pkgTypeNorm === 'mandatory' && Array.isArray(pkgLine.removed_components) && pkgLine.removed_components.length) {
					pkgLine.removed_components.forEach(function (rc) {
						unselectedComps.push(Object.assign({}, rc, { _from_package: fromPkgName }));
						unselectedTotal += (Number(rc.unit_price) || 0) * Math.max(1, Number(rc.quantity) || 1);
					});
				}
			});
			var removedPkgs = (removedBooksetPackages[String(booksetId)] || []).filter(function (rp) {
				return !cart.some(function (cl) {
					return cl && cl.line_type === 'bookset_package' && cl.bookset_id === booksetId &&
						((rp.package_id && cl.package_id === rp.package_id) || (cl.package_name || cl.name) === rp.name);
				});
			});
			removedPkgs.forEach(function (rp) {
				var rpPrice = Number(rp.unit_price) || 0;
				var rpSuffix = rp.pkg_is_it === 'mandatory+optional' ? ' (required choice — none selected)' : ' (entire package)';
				unselectedComps.push({ display_name: rp.name + rpSuffix, quantity: 1, unit_price: rpPrice });
				unselectedTotal += rpPrice;
			});
			var deliverLaterPkgHtml = '';
			if (deliverLaterComps.length) {
				var dlRowsHtml = '<ul class="posb-cart-comp-list" style="list-style:none;padding:4px 10px 8px 22px;margin:0;">';
				deliverLaterComps.forEach(function (dlc) {
					var dnm = dlc.display_name || dlc.product_name || dlc.name || 'Item';
					var dNote = deliverLaterBooksetNotes[dlc._dl_key] || '';
					var dAmt = (Number(dlc.unit_price) || 0) * Math.max(1, Number(dlc.quantity) || 1);
					dlRowsHtml += '<li style="padding:5px 0;border-bottom:1px solid #eef2f7;">' +
						'<div style="display:flex;justify-content:space-between;align-items:center;gap:6px;font-size:12px;">' +
							'<span style="color:#334155;font-weight:500;">' + escapeHtml(dnm) + (dlc._from_package ? ' <span style="color:#64748b;font-weight:400;font-size:11px;">(from ' + escapeHtml(dlc._from_package) + ')</span>' : '') + '</span>' +
							'<span style="color:#0f172a;font-weight:600;white-space:nowrap;">' + money(dAmt) + '</span>' +
						'</div>' +
						'<div style="margin-top:4px;">' +
							'<input type="text" class="form-control form-control-sm" data-deliver-later-note-bs="' + escapeHtml(dlc._dl_key) + '" data-deliver-later-item-name="' + escapeHtml(dnm) + '" value="' + escapeHtml(dNote) + '" placeholder="Note for ' + escapeHtml(dnm) + ' (optional)...">' +
						'</div>' +
					'</li>';
				});
				dlRowsHtml += '</ul>';
				deliverLaterPkgHtml = '<div class="posb-cart-line is-bookset">' +
					'<div class="posb-cart-pkg-head">' +
						'<div class="posb-cart-pkg-head-main">' +
							'<div class="posb-cart-pkg-name">Deliver Later</div>' +
							'<div class="posb-cart-pkg-meta">' +
								'<span class="posb-cart-pkg-tag">DELIVER LATER · INCLUDED IN TOTAL</span>' +
								'<span>' + deliverLaterComps.length + ' item' + (deliverLaterComps.length === 1 ? '' : 's') + '</span>' +
							'</div>' +
						'</div>' +
						'<div class="posb-cart-pkg-head-right">' +
							'<div class="posb-cart-amt">' + money(deliverLaterTotal) + '</div>' +
						'</div>' +
					'</div>' +
					dlRowsHtml +
				'</div>';
			}
			var unselectedPkgHtml = '';
			if (unselectedComps.length) {
				var bsNoteKey = String(booksetId || '');
				var bsNoteVal = unselectedBooksetNotes[bsNoteKey] || '';
				var minusAmtHtml = unselectedTotal > 0
					? ('<div class="posb-cart-amt" style="color:#dc2626;">-' + money(unselectedTotal) + '</div>')
					: ('<div class="posb-cart-amt" style="color:#64748b;">-' + money(0) + '</div>');
				unselectedPkgHtml = '<div class="posb-cart-line is-bookset">' +
					'<div class="posb-cart-pkg-head">' +
						'<div class="posb-cart-pkg-head-main">' +
							'<div class="posb-cart-pkg-name">Unselected</div>' +
							'<div class="posb-cart-pkg-meta">' +
								'<span class="posb-cart-pkg-tag">UNSELECTED · DEDUCTED</span>' +
								'<span>' + unselectedComps.length + ' item' + (unselectedComps.length === 1 ? '' : 's') + '</span>' +
							'</div>' +
						'</div>' +
						'<div class="posb-cart-pkg-head-right">' +
							minusAmtHtml +
						'</div>' +
					'</div>' +
					renderBooksetComponentList({ components: unselectedComps, qty: 1 }) +
					'<div style="padding:6px 10px 8px 22px;">' +
						'<input type="text" class="form-control form-control-sm" data-unselected-note-bs="' + escapeHtml(bsNoteKey) + '" value="' + escapeHtml(bsNoteVal) + '" placeholder="Add note for unselected items (optional)...">' +
					'</div>' +
				'</div>';
			}
			html += '<div class="posb-cart-group">' +
				'<div class="posb-cart-group-head">' +
					'<div class="posb-cart-group-title" title="' + escapeHtml(booksetName) + '">' + escapeHtml(booksetName) + '</div>' +
					'<div class="posb-cart-group-sum">' +
						(groupMakeable !== null ? makeableBadge(groupMakeable) + ' ' : '') +
						pkgCount + ' pkg · ' + money(groupTotal) +
					'</div>' +
				'</div>' +
					groupHtml +
					deliverLaterPkgHtml +
					unselectedPkgHtml +
			'</div>';
		});
		return html;
	}

	function setPosPhase(phase) {
		var grid = document.getElementById('posGrid');
		var catalog = document.getElementById('posCatalogPanel');
		var review = document.getElementById('posOrderReviewPanel');
		var next = phase === 'checkout' ? 'checkout' : 'browse';
		if (grid) grid.setAttribute('data-pos-phase', next);
		if (catalog) catalog.hidden = next === 'checkout';
		if (review) review.hidden = next !== 'checkout';
	}

	var discountSyncLock = false;

	function getDiscountType() {
		var t = ((document.getElementById('posDiscountType') || {}).value || 'amount').trim().toLowerCase();
		return t === 'percent' ? 'percent' : 'amount';
	}

	function cartSubtotalOnly() {
		var subtotal = 0;
		cart.forEach(function (l) {
			var qty = Math.max(1, Number(l.qty) || 1);
			var unit = Math.max(0, Number(l.unit_price) || 0);
			var lineDisc = Math.max(0, Number(l.discount) || 0);
			subtotal += Math.max(0, (unit * qty) - lineDisc);
		});
		return subtotal;
	}

	function formatDiscNum(n) {
		if (isNaN(n) || n < 0) n = 0;
		return (Math.round(n * 100) / 100).toFixed(2);
	}

	function syncLinkedDiscountFields(source) {
		if (discountSyncLock) return;
		discountSyncLock = true;
		var sub = cartSubtotalOnly();
		var typeEl = document.getElementById('posDiscountType');
		var pctEl = document.getElementById('posDiscountPct');
		var amtEl = document.getElementById('posDiscount');
		if (!pctEl || !amtEl) {
			discountSyncLock = false;
			return;
		}
		var pctRaw = (pctEl.value || '').trim();
		var amtRaw = (amtEl.value || '').trim();
		if (source === 'percent') {
			if (typeEl) typeEl.value = 'percent';
			if (pctRaw === '') {
				amtEl.value = '';
			} else {
				var pct = parseFloat(pctRaw);
				if (isNaN(pct) || pct < 0) pct = 0;
				if (pct > 100) {
					pct = 100;
					pctEl.value = '100';
				}
				amtEl.value = pct > 0 ? formatDiscNum(Math.min(sub, sub * (pct / 100))) : '';
			}
		} else if (source === 'amount') {
			if (typeEl) typeEl.value = 'amount';
			if (amtRaw === '') {
				pctEl.value = '';
			} else {
				var amt = parseFloat(amtRaw);
				if (isNaN(amt) || amt < 0) amt = 0;
				if (amt > sub && sub > 0) {
					amt = sub;
					amtEl.value = formatDiscNum(sub);
				}
				pctEl.value = (amt > 0 && sub > 0) ? formatDiscNum((amt / sub) * 100) : '';
			}
		} else {
			// Soft refresh: only keep the linked pair in sync if a value is present
			var type = getDiscountType();
			if (type === 'percent') {
				if (pctRaw === '') {
					if (amtRaw !== '' && parseFloat(amtRaw) > 0) {
						/* leave amount as-is until user edits */
					} else {
						amtEl.value = '';
					}
				} else {
					var p = parseFloat(pctRaw);
					if (isNaN(p) || p < 0) p = 0;
					if (p > 100) p = 100;
					amtEl.value = p > 0 ? formatDiscNum(Math.min(sub, sub * (p / 100))) : '';
				}
			} else {
				if (amtRaw === '') {
					pctEl.value = '';
				} else {
					var a = parseFloat(amtRaw);
					if (isNaN(a) || a < 0) a = 0;
					if (a > sub) a = sub;
					pctEl.value = (a > 0 && sub > 0) ? formatDiscNum((a / sub) * 100) : '';
				}
			}
		}
		discountSyncLock = false;
	}

	function computeCartTotals() {
		var subtotal = 0;
		var taxable = 0;
		var gstTotal = 0;
		var hasGst = false;
		cart.forEach(function (l) {
			var qty = Math.max(1, Number(l.qty) || 1);
			var unit = Math.max(0, Number(l.unit_price) || 0);
			var lineDisc = Math.max(0, Number(l.discount) || 0);
			var incl = Math.max(0, (unit * qty) - lineDisc);
			var rate = Math.max(0, Number(l.gst) || 0);
			subtotal += incl;
			if (rate > 0) {
				hasGst = true;
				var excl = incl / (1 + (rate / 100));
				taxable += excl;
				gstTotal += incl - excl;
			} else {
				taxable += incl;
			}
		});
		syncLinkedDiscountFields();
		var discType = getDiscountType();
		var pctEl = document.getElementById('posDiscountPct');
		var amtEl = document.getElementById('posDiscount');
		var pctVal = pctEl ? parseFloat(pctEl.value) : 0;
		var amtVal = amtEl ? parseFloat(amtEl.value) : 0;
		if (isNaN(pctVal) || pctVal < 0) pctVal = 0;
		if (isNaN(amtVal) || amtVal < 0) amtVal = 0;
		var discountAmt = Math.min(subtotal, Math.round(amtVal * 100) / 100);
		var ship = currentShippingCharge();
		var payable = Math.max(0, subtotal - discountAmt + ship);
		return {
			subtotal: subtotal,
			taxable: Math.round(taxable * 100) / 100,
			gst_total: Math.round(gstTotal * 100) / 100,
			has_gst: hasGst && gstTotal > 0.004,
			discount_type: discType,
			discount_input: discType === 'percent' ? pctVal : amtVal,
			discount_pct: Math.round(pctVal * 100) / 100,
			discount_amt: discountAmt,
			shipping: ship,
			payable: payable
		};
	}

	function discountLabel(totals) {
		if (!totals || !(totals.discount_amt > 0)) return 'Order Discount';
		if (totals.discount_type === 'percent' || (totals.discount_pct > 0)) {
			return 'Order Discount (' + (Math.round((totals.discount_pct || totals.discount_input || 0) * 100) / 100) + '%)';
		}
		return 'Order Discount';
	}

	function renderCart() {
		var box = document.getElementById('posCart');
		var reviewBox = document.getElementById('posOrderReviewList');
		var count = cartCount();
		var countLabel = count + (count === 1 ? ' item' : ' items');
		document.getElementById('posCartCount').textContent = countLabel;
		var reviewCount = document.getElementById('posOrderReviewCount');
		if (reviewCount) reviewCount.textContent = countLabel;

		var html = buildCartHtml();
		if (box) box.innerHTML = html;
		if (reviewBox) reviewBox.innerHTML = html;

		var totals = computeCartTotals();
		var subEl = document.getElementById('posSubtotal');
		var discVal = document.getElementById('posDiscountVal');
		var discRow = document.getElementById('posDiscountRow');
		var discRowLabel = document.getElementById('posDiscountRowLabel');
		var taxableRow = document.getElementById('posTaxableRow');
		var taxableVal = document.getElementById('posTaxableVal');
		var gstRow = document.getElementById('posGstRow');
		var gstVal = document.getElementById('posGstVal');
		var shipRow = document.getElementById('posShipChargeRow');
		var shipVal = document.getElementById('posShipChargeVal');
		var payEl = document.getElementById('posPayable');
		var amtEl = document.getElementById('posCheckoutAmt');
		var reviewSub = document.getElementById('posOrderReviewSubtotal');
		var reviewTaxableRow = document.getElementById('posOrderReviewTaxableRow');
		var reviewTaxable = document.getElementById('posOrderReviewTaxable');
		var reviewGstRow = document.getElementById('posOrderReviewGstRow');
		var reviewGst = document.getElementById('posOrderReviewGst');
		var reviewDiscRow = document.getElementById('posOrderReviewDiscRow');
		var reviewDiscLabel = document.getElementById('posOrderReviewDiscLabel');
		var reviewDisc = document.getElementById('posOrderReviewDisc');
		var reviewShipRow = document.getElementById('posOrderReviewShipRow');
		var reviewShip = document.getElementById('posOrderReviewShip');
		var reviewPay = document.getElementById('posOrderReviewPayable');

		if (subEl) subEl.textContent = money(totals.subtotal);
		if (discVal) discVal.textContent = '−' + money(totals.discount_amt);
		if (discRowLabel) discRowLabel.textContent = discountLabel(totals);
		if (discRow) discRow.style.display = totals.discount_amt > 0 ? '' : 'none';
		if (taxableRow) taxableRow.style.display = totals.has_gst ? '' : 'none';
		if (taxableVal) taxableVal.textContent = money(totals.taxable);
		if (gstRow) gstRow.style.display = totals.has_gst ? '' : 'none';
		if (gstVal) gstVal.textContent = money(totals.gst_total);
		if (shipRow) shipRow.style.display = totals.shipping > 0 ? '' : 'none';
		if (shipVal) shipVal.textContent = money(totals.shipping);
		if (payEl) payEl.textContent = money(totals.payable);
		if (amtEl) amtEl.textContent = money(totals.payable);
		syncPayAmountReceived();
		syncEditPaymentPanel();

		if (reviewSub) reviewSub.textContent = money(totals.subtotal);
		if (reviewTaxableRow) reviewTaxableRow.style.display = totals.has_gst ? '' : 'none';
		if (reviewTaxable) reviewTaxable.textContent = money(totals.taxable);
		if (reviewGstRow) reviewGstRow.style.display = totals.has_gst ? '' : 'none';
		if (reviewGst) reviewGst.textContent = money(totals.gst_total);
		if (reviewDiscRow) reviewDiscRow.style.display = totals.discount_amt > 0 ? '' : 'none';
		if (reviewDiscLabel) reviewDiscLabel.textContent = discountLabel(totals);
		if (reviewDisc) reviewDisc.textContent = '−' + money(totals.discount_amt);
		if (reviewShipRow) reviewShipRow.style.display = totals.shipping > 0 ? '' : 'none';
		if (reviewShip) reviewShip.textContent = money(totals.shipping);
		if (reviewPay) reviewPay.textContent = money(totals.payable);

		var shipHint = document.getElementById('posShipChargeHint');
		if (shipHint) {
			shipHint.textContent = totals.shipping > 0
				? ('Home delivery shipping charge: ' + money(totals.shipping) + ' (from site settings)')
				: '';
		}
		syncSaleModeUI();
		if (typeof refreshLeftSummary === 'function') {
			refreshLeftSummary();
		}
	}

	function currentShippingCharge() {
		if (needsStudentDeliverySteps() && getDeliverMode() === 'home') {
			var n = parseFloat(posShippingCharge);
			return (!isNaN(n) && n > 0) ? n : 0;
		}
		return 0;
	}

	function getSaleMode() {
		return ((document.getElementById('posSaleMode') || {}).value || '').trim();
	}

	function saleModeLabel(mode) {
		if (isEditMode()) return 'Edit order';
		if (isCollectMode()) return 'Mark payment';
		if (mode === 'order_only') return 'Place order only';
		if (mode === 'order_pay') return 'Pay now';
		if (mode === 'order_deliver_pay') return 'Delivery + pay now';
		return '—';
	}

	function getCheckoutStep() {
		var n = parseInt((document.getElementById('posCheckoutStep') || {}).value, 10);
		return (n >= 2 && n <= 5) ? n : 1;
	}

	function needsStudentDeliverySteps() {
		if (isEditMode() || isCollectMode()) return true;
		var mode = getSaleMode();
		// Pay now (order_pay) also needs where-to-deliver so the order lands in the right Bookset Orders bucket.
		return mode === 'order_only' || mode === 'order_deliver_pay' || mode === 'order_pay';
	}

	function needsPaymentStep() {
		if (isEditMode() || isCollectMode()) return true;
		return getSaleMode() === 'order_deliver_pay';
	}

	function cartHasBookset() {
		return cart.some(function (l) {
			return l && l.line_type === 'bookset_package';
		});
	}

	function studentNamesRequired() {
		return needsStudentDeliverySteps() && cartHasBookset();
	}

	function syncStudentNameRequiredUi() {
		var required = studentNamesRequired();
		['posStuFirstReq', 'posStuLastReq'].forEach(function (id) {
			var el = document.getElementById(id);
			if (el) el.classList.toggle('is-hidden', !required);
		});
		['posStuFirstOpt', 'posStuLastOpt'].forEach(function (id) {
			var el = document.getElementById(id);
			if (el) el.classList.toggle('is-hidden', required);
		});
	}

	function needsAddressStep() {
		return needsStudentDeliverySteps() && getDeliverMode() === 'home';
	}

	function getCheckoutFlowPanes() {
		if (isEditMode()) {
			var editPanes = ['type', 'details'];
			if (needsAddressStep()) editPanes.push('address');
			editPanes.push('payment');
			editPanes.push('summary');
			return editPanes;
		}
		if (isCollectMode()) {
			var collectPanes = [];
			if (needsAddressStep()) collectPanes.push('address');
			collectPanes.push('payment');
			collectPanes.push('summary');
			return collectPanes;
		}
		var panes = ['type', 'details'];
		if (needsAddressStep()) panes.push('address');
		if (needsPaymentStep()) panes.push('payment');
		panes.push('summary');
		return panes;
	}

	function checkoutMaxStep() {
		return getCheckoutFlowPanes().length;
	}

	function paneKindToStep(paneKind) {
		var panes = getCheckoutFlowPanes();
		var idx = panes.indexOf(paneKind);
		return idx >= 0 ? (idx + 1) : 1;
	}

	function stepToPaneKind(step) {
		var panes = getCheckoutFlowPanes();
		var idx = Math.max(0, Math.min(panes.length - 1, (parseInt(step, 10) || 1) - 1));
		return panes[idx] || 'type';
	}

	function previousPaneKind(paneKind) {
		var panes = getCheckoutFlowPanes();
		var idx = panes.indexOf(paneKind);
		if (idx <= 0) return panes[0] || (isCollectMode() ? 'details' : 'type');
		return panes[idx - 1];
	}

	function placePayBlock(hostId) {
		var block = document.getElementById('posPayBlock');
		var host = document.getElementById(hostId);
		if (block && host && block.parentNode !== host) {
			host.appendChild(block);
		}
	}

	function placeDeliverChips(hostId) {
		var chips = document.getElementById('posDeliverChips');
		var host = document.getElementById(hostId);
		var detailsHost = document.getElementById('posOrderOnlyBlock');
		var collectWrap = document.getElementById('posCollectDeliverWrap');
		if (!chips) return;
		if (host && chips.parentNode !== host) {
			host.appendChild(chips);
		} else if (!host && detailsHost && chips.parentNode !== detailsHost) {
			// Restore after the student grid / before any leftover hosts
			detailsHost.appendChild(chips);
		}
		if (collectWrap) {
			collectWrap.classList.toggle('is-hidden', !(isCollectMode() && hostId === 'posCollectDeliverHost'));
		}
	}

	function getCustomerUserId() {
		return parseInt((document.getElementById('posCustomerUserId') || {}).value, 10) || 0;
	}

	function setShipAddressId(id) {
		var el = document.getElementById('posShipAddressId');
		if (el) el.value = String(id || 0);
	}

	function getShipAddressId() {
		return parseInt((document.getElementById('posShipAddressId') || {}).value, 10) || 0;
	}

	function canAdjustCartQty(idx) {
		if (isCollectMode() && !isEditMode()) return false;
		var line = cart[idx];
		return !!(line && line.line_type !== 'bookset_package' && !line.locked);
	}

	function adjustCartQty(idx, nextQty) {
		if (!canAdjustCartQty(idx)) return false;
		var n = parseInt(nextQty, 10);
		cart[idx].qty = isNaN(n) || n < 1 ? 1 : n;
		renderCart();
		return true;
	}

	function setShipFormLocked(locked) {
		var grid = document.getElementById('posShipFormGrid');
		if (grid) grid.classList.toggle('is-locked', !!locked);
	}

	function clearSavedAddrActive() {
		document.querySelectorAll('#posSavedAddrList .posb-saved-addr-btn, #posSavedAddrNew').forEach(function (b) {
			b.classList.remove('active');
		});
	}

	function clearShipFormFields() {
		['posShipName', 'posShipMobile', 'posShipPincode', 'posShipAddressLine', 'posShipLandmark', 'posShipAltMobile'].forEach(function (id) {
			var el = document.getElementById(id);
			if (el) el.value = '';
		});
		var stateSel = document.getElementById('posShipState');
		var citySel = document.getElementById('posShipCity');
		if (stateSel) stateSel.value = '';
		if (citySel) {
			citySel.innerHTML = '<option value="">Select city</option>';
			citySel.disabled = true;
		}
		setShipAddressId(0);
	}

	function fillShipFormFromAddress(addr) {
		addr = addr || {};
		var setVal = function (id, v) {
			var el = document.getElementById(id);
			if (el) el.value = v == null ? '' : String(v);
		};
		setVal('posShipName', addr.name || '');
		setVal('posShipMobile', addr.phone || '');
		setVal('posShipPincode', addr.pincode || '');
		setVal('posShipAddressLine', addr.address || '');
		setVal('posShipLandmark', addr.landmark || '');
		setVal('posShipAltMobile', addr.alternate_phone || '');
		fillStatesSelect();
		var stateSel = document.getElementById('posShipState');
		var citySel = document.getElementById('posShipCity');
		var stateRaw = (addr.state || '').toString().trim();
		var cityName = (addr.city || '').trim();
		if (stateSel && stateRaw) {
			var matched = false;
			var stateLower = stateRaw.toLowerCase();
			Array.prototype.forEach.call(stateSel.options, function (opt) {
				var byName = (opt.value || '').toLowerCase() === stateLower;
				var byId = String(opt.getAttribute('data-id') || '') === stateRaw;
				if (byName || byId) {
					stateSel.value = opt.value;
					matched = true;
				}
			});
			if (!matched) {
				var opt = document.createElement('option');
				opt.value = stateRaw;
				opt.textContent = stateRaw;
				stateSel.appendChild(opt);
				stateSel.value = stateRaw;
			}
			loadCitiesForState({ preferCity: cityName });
		} else if (citySel && cityName) {
			citySel.innerHTML = '<option value="">Select city</option><option value="' + escapeHtml(cityName) + '" selected>' + escapeHtml(cityName) + '</option>';
			citySel.disabled = false;
		}
	}

	function selectSavedAddress(addr, btn, opts) {
		opts = opts || {};
		clearSavedAddrActive();
		if (btn) btn.classList.add('active');
		if (!addr || !addr.id) {
			setShipAddressId(0);
			setShipFormLocked(false);
			if (!opts.keepForm) clearShipFormFields();
			var newBtn = document.getElementById('posSavedAddrNew');
			if (newBtn) newBtn.classList.add('active');
			refreshLeftSummary();
			return;
		}
		setShipAddressId(addr.id);
		if (!opts.keepForm) fillShipFormFromAddress(addr);
		setShipFormLocked(true);
		refreshLeftSummary();
	}

	function resetSavedAddressUi() {
		var wrap = document.getElementById('posSavedAddrWrap');
		var list = document.getElementById('posSavedAddrList');
		if (list) list.innerHTML = '';
		if (wrap) {
			wrap.classList.add('is-hidden');
			wrap._addresses = [];
		}
		setShipAddressId(0);
		setShipFormLocked(false);
		clearSavedAddrActive();
	}

	function shipFormHasManualData() {
		var ids = ['posShipName', 'posShipMobile', 'posShipPincode', 'posShipAddressLine', 'posShipLandmark', 'posShipAltMobile'];
		for (var i = 0; i < ids.length; i++) {
			var el = document.getElementById(ids[i]);
			if (el && (el.value || '').trim()) return true;
		}
		var city = document.getElementById('posShipCity');
		var state = document.getElementById('posShipState');
		if (city && (city.value || '').trim()) return true;
		if (state && (state.value || '').trim()) return true;
		return false;
	}

	function renderSavedAddresses(items) {
		var wrap = document.getElementById('posSavedAddrWrap');
		var list = document.getElementById('posSavedAddrList');
		var newBtn = document.getElementById('posSavedAddrNew');
		if (!wrap || !list) return;
		list.innerHTML = '';
		wrap._addresses = items || [];
		if (!items || !items.length) {
			wrap.classList.add('is-hidden');
			setShipFormLocked(false);
			return;
		}
		wrap.classList.remove('is-hidden');
		var currentId = getShipAddressId();
		var keepExisting = currentId > 0 || shipFormHasManualData();
		var matchedBtn = null;
		var matchedAddr = null;
		var firstBtn = null;
		var firstAddr = null;
		items.forEach(function (addr, idx) {
			var btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'posb-saved-addr-btn';
			btn.setAttribute('data-addr-id', String(addr.id));
			var line = [addr.address, addr.city, addr.state, addr.pincode].filter(Boolean).join(', ');
			btn.innerHTML = '<strong>' + escapeHtml(addr.name || 'Address') +
				(addr.type ? ' · ' + escapeHtml(addr.type) : '') + '</strong>' +
				'<small>' + escapeHtml(line || 'No address text') +
				(addr.phone ? ' · ' + escapeHtml(addr.phone) : '') + '</small>';
			btn.addEventListener('click', function () {
				selectSavedAddress(addr, btn);
			});
			list.appendChild(btn);
			if (idx === 0) {
				firstBtn = btn;
				firstAddr = addr;
			}
			if (currentId > 0 && Number(addr.id) === currentId) {
				matchedBtn = btn;
				matchedAddr = addr;
			}
		});
		if (matchedAddr) {
			selectSavedAddress(matchedAddr, matchedBtn, { keepForm: true });
		} else if (keepExisting) {
			selectSavedAddress(null, newBtn, { keepForm: true });
		} else if (firstAddr) {
			selectSavedAddress(firstAddr, firstBtn);
		}
		if (newBtn) {
			newBtn.onclick = function () {
				selectSavedAddress(null, newBtn);
				var cn = (document.getElementById('posCustomerName').value || '').trim();
				var cp = (document.getElementById('posCustomerPhone').value || '').trim();
				if (cn) document.getElementById('posShipName').value = cn;
				if (cp) document.getElementById('posShipMobile').value = cp;
				fillStatesSelect();
				document.getElementById('posShipName').focus();
			};
		}
	}

	function loadCustomerSavedAddresses() {
		var wrap = document.getElementById('posSavedAddrWrap');
		var userId = getCustomerUserId();
		if (!wrap) return Promise.resolve();
		if (userId <= 0) {
			wrap.classList.add('is-hidden');
			if (!shipFormHasManualData()) {
				setShipAddressId(0);
				setShipFormLocked(false);
			}
			return Promise.resolve();
		}
		wrap.classList.remove('is-hidden');
		var list = document.getElementById('posSavedAddrList');
		if (list) list.innerHTML = '<small class="text-muted">Loading saved addresses…</small>';
		return fetch(urls.customerAddresses + '?user_id=' + encodeURIComponent(userId))
			.then(function (r) { return r.json(); })
			.then(function (res) {
				renderSavedAddresses((res && res.items) ? res.items : []);
			})
			.catch(function () {
				renderSavedAddresses([]);
			});
	}

	function checkoutStepShortLabel(paneKind) {
		if (paneKind === 'type') return 'Type';
		if (paneKind === 'details') return isCollectMode() ? 'Delivery' : 'Details';
		if (paneKind === 'address') return 'Address';
		if (paneKind === 'payment') return 'Pay';
		if (paneKind === 'summary') return 'Done';
		return 'Step';
	}

	function syncCheckoutStepDots(activeStep) {
		var panes = getCheckoutFlowPanes();
		var max = panes.length;
		var stepsEl = document.getElementById('posCheckoutSteps');
		if (stepsEl) stepsEl.setAttribute('data-max-step', String(max));
		document.querySelectorAll('#posCheckoutSteps [data-step-dot]').forEach(function (dot) {
			var n = parseInt(dot.getAttribute('data-step-dot'), 10);
			var show = n <= max;
			dot.hidden = !show;
			if (show) {
				dot.classList.toggle('is-active', n === activeStep);
				dot.classList.toggle('is-done', n < activeStep);
				var label = dot.querySelector('[data-step-label]');
				if (label) label.textContent = checkoutStepShortLabel(panes[n - 1]);
			} else {
				dot.classList.remove('is-active', 'is-done');
			}
		});
		document.querySelectorAll('#posCheckoutSteps [data-step-line]').forEach(function (line) {
			var n = parseInt(line.getAttribute('data-step-line'), 10);
			var show = n <= max;
			line.hidden = !show;
			line.classList.toggle('is-done', show && n <= activeStep);
		});
	}

	function syncCartHeadCheckout(paneKind) {
		var browse = document.getElementById('posCartHeadBrowse');
		var checkout = document.getElementById('posCartHeadCheckout');
		var stepLabel = document.getElementById('posCheckoutHeadStep');
		var chosenLabel = document.getElementById('posCheckoutChosenLabel');
		var backBtn = document.getElementById('posCheckoutHeadBack');
		var showCheckoutHead = paneKind === 'details' || paneKind === 'address' || paneKind === 'payment' || paneKind === 'summary';
		if (browse) browse.hidden = showCheckoutHead;
		if (checkout) checkout.hidden = !showCheckoutHead;
		syncLeftReviewMode(paneKind);
		if (!showCheckoutHead) return;

		var mode = getSaleMode();
		var modeText = isCollectMode() ? 'Mark payment' : saleModeLabel(mode);
		var stepNo = paneKindToStep(paneKind);
		var prev = previousPaneKind(paneKind);
		var panes = getCheckoutFlowPanes();
		var isFirstPane = panes.length && panes[0] === paneKind;
		if (paneKind === 'details') {
			if (stepLabel) stepLabel.textContent = 'Step ' + stepNo + ' · Details';
			if (chosenLabel) chosenLabel.textContent = modeText;
			if (backBtn) {
				backBtn.hidden = false;
				backBtn.removeAttribute('data-collect-stay');
				backBtn.setAttribute('data-checkout-back', String(paneKindToStep(prev)));
				backBtn.removeAttribute('data-checkout-summary-back');
			}
		} else if (paneKind === 'address') {
			if (stepLabel) stepLabel.textContent = 'Step ' + stepNo + ' · Address';
			if (chosenLabel) chosenLabel.textContent = 'Home delivery';
			if (backBtn) {
				if (isCollectMode() && isFirstPane) {
					backBtn.hidden = true;
					backBtn.removeAttribute('data-checkout-back');
					backBtn.setAttribute('data-collect-stay', '1');
					backBtn.removeAttribute('data-checkout-summary-back');
				} else {
					backBtn.hidden = false;
					backBtn.removeAttribute('data-collect-stay');
					backBtn.setAttribute('data-checkout-back', String(paneKindToStep(prev)));
					backBtn.removeAttribute('data-checkout-summary-back');
				}
			}
		} else if (paneKind === 'payment') {
			if (stepLabel) stepLabel.textContent = 'Step ' + stepNo + ' · Payment';
			if (chosenLabel) chosenLabel.textContent = isCollectMode() ? 'Mark payment' : 'Collect payment';
			if (backBtn) {
				if (isCollectMode() && isFirstPane) {
					backBtn.hidden = true;
					backBtn.removeAttribute('data-checkout-back');
					backBtn.setAttribute('data-collect-stay', '1');
					backBtn.removeAttribute('data-checkout-summary-back');
				} else {
					backBtn.hidden = false;
					backBtn.removeAttribute('data-collect-stay');
					backBtn.setAttribute('data-checkout-back', String(paneKindToStep(prev)));
					backBtn.removeAttribute('data-checkout-summary-back');
				}
			}
		} else {
			if (stepLabel) stepLabel.textContent = 'Step ' + stepNo + ' · Summary';
			if (chosenLabel) chosenLabel.textContent = isCollectMode() ? 'Confirm payment' : 'Review & place';
			if (backBtn) {
				backBtn.hidden = false;
				backBtn.removeAttribute('data-collect-stay');
				backBtn.setAttribute('data-checkout-summary-back', '1');
				backBtn.removeAttribute('data-checkout-back');
			}
		}
	}

	function syncLeftReviewMode(paneKind) {
		var panel = document.getElementById('posOrderReviewPanel');
		var list = document.getElementById('posOrderReviewList');
		var summaryPanel = document.getElementById('posOrderSummaryPanel');
		var title = document.getElementById('posOrderReviewTitle');
		var count = document.getElementById('posOrderReviewCount');
		var footHint = document.getElementById('posOrderReviewFootHint');
		var mode = getSaleMode();
		var isPayPane = paneKind === 'payment' || (paneKind === 'details' && mode === 'order_pay');
		var isSummary = paneKind === 'summary';
		var reviewMode = isSummary ? 'summary' : (isPayPane ? 'payment' : 'cart');
		if (panel) panel.setAttribute('data-review-mode', reviewMode);
		if (list) list.hidden = false;
		if (summaryPanel) summaryPanel.hidden = !(isSummary || isPayPane);
		if (title) {
			if (isEditMode()) title.textContent = isSummary ? 'Order summary' : 'Order items';
			else if (isSummary) title.textContent = 'Order summary';
			else if (isPayPane) title.textContent = 'Payment · Order';
			else title.textContent = 'Your order';
		}
		if (count) {
			var n = cartCount();
			var itemsLabel = n + (n === 1 ? ' item' : ' items');
			if (isEditMode() && !isSummary) {
				var ouid = (editOrder && editOrder.order && editOrder.order.order_unique_id) ? String(editOrder.order.order_unique_id) : '';
				count.textContent = (ouid ? (ouid + ' · ') : '') + itemsLabel;
			} else if (isSummary) {
				count.textContent = 'Step ' + paneKindToStep('summary') + ' · Review & place · ' + itemsLabel;
			} else if (isPayPane) {
				count.textContent = 'Step ' + paneKindToStep(paneKind === 'payment' ? 'payment' : 'details') + ' · Payment · ' + itemsLabel;
			} else {
				count.textContent = itemsLabel;
			}
		}
		if (footHint) {
			if (isEditMode()) footHint.textContent = 'Edit items here or add products; save from the right';
			else if (isPayPane) footHint.textContent = 'Choose Online or Offline payment on the right';
			else if (isSummary) footHint.textContent = 'Confirm on the right to place the order';
			else footHint.textContent = 'Use checkout on the right to continue';
		}
		if (isSummary || isPayPane) renderCheckoutSummary();
	}

	function setCheckoutStep(step, opts) {
		opts = opts || {};
		var mode = getSaleMode();
		var hasMode = mode === 'order_deliver_pay' || mode === 'order_only' || mode === 'order_pay';
		var paneKind = opts.pane || stepToPaneKind(step);
		if (opts.forceSummary || opts.pane === 'summary') paneKind = 'summary';
		if (!hasMode && paneKind !== 'type') paneKind = 'type';

		var next = paneKindToStep(paneKind);
		var stepEl = document.getElementById('posCheckoutStep');
		var foot = document.getElementById('posCartFoot');
		var pane1 = document.getElementById('posCheckoutStep1');
		var pane2 = document.getElementById('posCheckoutStep2');
		var paneAddr = document.getElementById('posCheckoutStep3Address');
		var panePay = document.getElementById('posCheckoutStepPayment');
		var paneSum = document.getElementById('posCheckoutStep3Summary');
		if (stepEl) stepEl.value = String(next);
		if (foot) {
			foot.setAttribute('data-checkout-step', String(next));
			foot.setAttribute('data-checkout-pane', paneKind);
			foot.setAttribute('data-max-step', String(checkoutMaxStep()));
		}
		if (pane1) {
			pane1.hidden = paneKind !== 'type';
			pane1.classList.toggle('is-active', paneKind === 'type');
		}
		if (pane2) {
			pane2.hidden = paneKind !== 'details';
			pane2.classList.toggle('is-active', paneKind === 'details');
		}
		if (paneAddr) {
			paneAddr.hidden = paneKind !== 'address';
			paneAddr.classList.toggle('is-active', paneKind === 'address');
		}
		if (panePay) {
			panePay.hidden = paneKind !== 'payment';
			panePay.classList.toggle('is-active', paneKind === 'payment');
		}
		if (paneSum) {
			paneSum.hidden = paneKind !== 'summary';
			paneSum.classList.toggle('is-active', paneKind === 'summary');
		}

		if (needsPaymentStep()) {
			if (paneKind === 'payment') placePayBlock('posPayHostPayment');
			else placePayBlock('posPayHostDetails');
		} else {
			placePayBlock('posPayHostDetails');
		}
		placeDeliverChips(null);

		syncCheckoutStepDots(next);
		syncCartHeadCheckout(paneKind);
		var useCheckoutPhase = paneKind === 'details' || paneKind === 'address'
			|| paneKind === 'payment' || paneKind === 'summary';
		setPosPhase(useCheckoutPhase ? 'checkout' : 'browse');
		syncSaleModeUI();
		if (paneKind === 'details') {
			var focusEl = document.getElementById('posCustomerPhone');
			if (focusEl && !isEditMode() && !(focusEl.value || '').trim()) focusEl.focus();
		} else if (paneKind === 'address') {
			fillStatesSelect();
			loadCustomerSavedAddresses().then(function () {
				var shipName = document.getElementById('posShipName');
				if (shipName && !shipName.value) {
					var cn = (document.getElementById('posCustomerName').value || '').trim();
					if (cn) shipName.value = cn;
				}
				var shipMobile = document.getElementById('posShipMobile');
				if (shipMobile && !shipMobile.value) {
					var cp = (document.getElementById('posCustomerPhone').value || '').trim();
					if (cp) shipMobile.value = cp;
				}
				var formGrid = document.getElementById('posShipFormGrid');
				var formLocked = formGrid && formGrid.classList.contains('is-locked');
				if (shipName && !formLocked && !(shipName.value || '').trim()) {
					shipName.focus();
				}
			});
		} else if (paneKind === 'payment') {
			syncPayChannelUI();
			renderCheckoutSummary();
		} else if (paneKind === 'summary') {
			renderCheckoutSummary();
		} else if (paneKind === 'type') {
			var search = document.getElementById('posSearch');
			if (search) search.focus();
		}
	}

	function getDeliverMode() {
		return ((document.getElementById('posDeliverMode') || {}).value || '').trim();
	}

	function setDeliverMode(mode) {
		var next = (mode || '').trim();
		document.getElementById('posDeliverMode').value = next;
		document.querySelectorAll('#posDeliverChips .posb-deliver-btn').forEach(function (b) {
			b.classList.toggle('active', b.getAttribute('data-deliver') === next);
		});
	}

	function deliverLabel(mode) {
		if (mode === 'school') return 'At school';
		if (mode === 'store') return 'At store';
		if (mode === 'stall') return 'At stall';
		if (mode === 'home') return 'At home';
		return '—';
	}

	function syncDeliverUI() {
		var mode = getSaleMode();
		var lockedDelivery = isCollectMode() || isEditMode();
		// Edit & mark-payment modes: delivery cannot be changed (only address if home delivery).
		// New Delivery+pay now sales: store only.
		var storeOnly = mode === 'order_deliver_pay' && !lockedDelivery;
		var labelEl = document.getElementById('posDeliverLabel');
		var chips = document.getElementById('posDeliverChips');
		if (labelEl) labelEl.hidden = lockedDelivery;
		if (chips) {
			chips.hidden = lockedDelivery;
			chips.classList.toggle('is-store-only', storeOnly);
		}
		document.querySelectorAll('#posDeliverChips .posb-deliver-btn').forEach(function (btn) {
			var deliver = btn.getAttribute('data-deliver') || '';
			var allow = !lockedDelivery && (!storeOnly || deliver === 'store');
			btn.hidden = !allow;
			btn.disabled = !allow;
			btn.setAttribute('aria-hidden', allow ? 'false' : 'true');
		});
		if (storeOnly) {
			setDeliverMode('store');
		}
	}

	function roundedPayableAmount() {
		var totals = computeCartTotals();
		var payable = totals && totals.payable > 0 ? totals.payable : 0;
		return payable > 0 ? Math.round(payable) : 0;
	}

	function moneyWhole(n) {
		return '₹' + (Math.round(Number(n) || 0));
	}

	function renderCheckoutSummary() {
		var box = document.getElementById('posCheckoutSummary');
		if (!box) return;
		var mode = getSaleMode();
		var review = document.getElementById('posOrderReviewPanel');
		var reviewMode = review ? (review.getAttribute('data-review-mode') || '') : '';
		var html = '';

		html += '<div class="posb-od">' +
			'<div class="posb-od-head">' +
				'<span class="posb-od-title">Order details</span>' +
				'<span class="posb-od-badge">' + escapeHtml(saleModeLabel(mode) || 'Checkout') + '</span>' +
			'</div>';

		if (reviewMode !== 'payment' && reviewMode !== 'summary') {
			html += '<div class="posb-summary-items posb-summary-items-top">';
			cart.forEach(function (l) {
				var lineTotal = (l.unit_price * l.qty) - (l.discount || 0);
				html += '<div class="posb-summary-item"><span>' + escapeHtml(l.name) + ' ×' + l.qty + '</span><em>' + money(lineTotal) + '</em></div>';
			});
			html += '</div>';
		}

		var cName = (document.getElementById('posCustomerName').value || '').trim();
		var cPhoneRaw = (document.getElementById('posCustomerPhone').value || '').trim();
		var cPhoneDigits = cPhoneRaw.replace(/\D+/g, '');
		if (cPhoneDigits.length > 10) cPhoneDigits = cPhoneDigits.slice(-10);
		var phoneShow = cPhoneDigits || cPhoneRaw || '';

		html += '<div class="posb-od-person">' +
			'<div class="posb-od-avatar" aria-hidden="true"><i class="isax isax-user"></i></div>' +
			'<div class="posb-od-person-copy">' +
				'<strong>' + escapeHtml(cName || 'Walk-in customer') + '</strong>' +
				(phoneShow
					? '<span><i class="isax isax-call"></i>' + escapeHtml(phoneShow) + '</span>'
					: '<span class="is-muted">No phone</span>') +
			'</div>' +
		'</div>';

		var chips = [];
		var metaRows = [];
		var deliverMode = getDeliverMode();
		var isHomeDelivery = deliverMode === 'home';

		if (needsStudentDeliverySteps()) {
			var first = (document.getElementById('posStuFirst').value || '').trim();
			var last = (document.getElementById('posStuLast').value || '').trim();
			var dob = (document.getElementById('posStuDob').value || '').trim();
			var roll = (document.getElementById('posStuRoll').value || '').trim();
			var studentName = (first + ' ' + last).trim();
			if (studentName) metaRows.push({ icon: 'teacher', label: 'Student', value: studentName });
			if (dob) metaRows.push({ icon: 'calendar', label: 'DOB', value: dob });
			if (roll) metaRows.push({ icon: 'document-text', label: 'Roll', value: roll });
		}

		// Delivery: always a type chip; address line only for At home
		if (deliverMode || needsStudentDeliverySteps()) {
			var deliv = deliverLabel(deliverMode) || '—';
			var delivIcon = isHomeDelivery ? 'location' : (deliverMode === 'school' ? 'teacher' : 'shop');
			var delivTone = isHomeDelivery ? 'home' : (deliverMode === 'store' || deliverMode === 'stall' ? 'store' : 'neutral');
			chips.push({ icon: delivIcon, text: deliv, tone: delivTone });

			if (isHomeDelivery) {
				var addrLine = (document.getElementById('posShipAddressLine').value || '').trim();
				var city = (document.getElementById('posShipCity').value || '').trim();
				var state = (document.getElementById('posShipState').value || '').trim();
				var pin = (document.getElementById('posShipPincode').value || '').trim();
				var shipBits = [addrLine, city, state, pin].filter(Boolean);
				// Only show Address when home delivery has a real street address
				if (addrLine) {
					metaRows.push({ icon: 'map', label: 'Address', value: shipBits.join(', '), wide: true });
				}
			}
		}

		if (mode !== 'order_only') {
			var channel = (document.getElementById('posPayChannel').value || '').trim();
			var paymentLabel = '';
			var payTone = 'neutral';
			if (channel === 'online') {
				paymentLabel = 'Online';
				payTone = 'online';
			} else if (channel === 'mark') {
				var pay = (document.getElementById('posPayment').value || 'cash');
				var tenderLabels = { cash: 'Cash', upi: 'UPI', card: 'Card' };
				paymentLabel = tenderLabels[pay] || pay.toUpperCase();
				payTone = 'offline';
			} else {
				paymentLabel = 'Payment pending';
			}
			chips.push({ icon: 'wallet-money', text: paymentLabel, tone: payTone });
		}

		if (chips.length) {
			html += '<div class="posb-od-chips">';
			chips.forEach(function (chip) {
				html += '<span class="posb-od-chip is-' + escapeHtml(chip.tone || 'neutral') + '">' +
					'<i class="isax isax-' + escapeHtml(chip.icon || 'info-circle') + '"></i>' +
					escapeHtml(chip.text) +
				'</span>';
			});
			html += '</div>';
		}

		if (metaRows.length) {
			html += '<div class="posb-od-meta">';
			metaRows.forEach(function (row) {
				html += '<div class="posb-od-meta-row' + (row.wide ? ' is-wide' : '') + '">' +
					'<i class="isax isax-' + escapeHtml(row.icon || 'info-circle') + '"></i>' +
					'<em>' + escapeHtml(row.label) + '</em>' +
					'<span>' + escapeHtml(row.value) + '</span>' +
				'</div>';
			});
			html += '</div>';
		}

		html += '</div>';
		box.innerHTML = html;
	}

	function fillStatesSelect() {
		var sel = document.getElementById('posShipState');
		if (!sel) return;
		var already = sel.getAttribute('data-filled') === '1';
		if (!already) {
			var html = '<option value="">Select state</option>';
			(posStates || []).forEach(function (st) {
				html += '<option value="' + escapeHtml(st.name || '') + '" data-id="' + (st.id || '') + '">' + escapeHtml(st.name || '') + '</option>';
			});
			sel.innerHTML = html;
			sel.setAttribute('data-filled', '1');
		}
		if (!(sel.value || '').trim()) {
			var matched = false;
			for (var i = 0; i < sel.options.length; i++) {
				var txt = (sel.options[i].value || sel.options[i].textContent || '');
				if (/^maharashtra$/i.test(txt.trim())) {
					sel.selectedIndex = i;
					matched = true;
					break;
				}
			}
			initOneSelect2(sel);
			if (matched) {
				loadCitiesForState({ preferCity: 'Pune' });
			}
		} else {
			initOneSelect2(sel);
		}
	}

	function loadCitiesForState(opts) {
		opts = opts || {};
		var preferCity = opts.preferCity || '';
		var stateSel = document.getElementById('posShipState');
		var citySel = document.getElementById('posShipCity');
		if (!stateSel || !citySel) return;
		var opt = stateSel.options[stateSel.selectedIndex];
		var stateId = opt ? (opt.getAttribute('data-id') || '') : '';
		var keepCity = (citySel.value || '').trim();
		citySel.innerHTML = '<option value="">Select city</option>';
		citySel.disabled = true;
		initOneSelect2(citySel);
		if (!stateId) return;
		fetch(urls.cities + '?state_id=' + encodeURIComponent(stateId))
			.then(function (r) { return r.json(); })
			.then(function (res) {
				var rows = (res && res.items) ? res.items : [];
				var html = '<option value="">Select city</option>';
				rows.forEach(function (c) {
					html += '<option value="' + escapeHtml(c.name || '') + '">' + escapeHtml(c.name || '') + '</option>';
				});
				citySel.innerHTML = html;
				citySel.disabled = false;
				var want = preferCity || keepCity;
				if (want) {
					for (var i = 0; i < citySel.options.length; i++) {
						if ((citySel.options[i].value || '').toLowerCase() === want.toLowerCase()) {
							citySel.selectedIndex = i;
							break;
						}
					}
				}
				initOneSelect2(citySel);
				refreshLeftSummary();
			})
			.catch(function () {
				citySel.disabled = false;
				initOneSelect2(citySel);
				refreshLeftSummary();
			});
	}

	var customerLookupTimer = null;
	var customerSuggestItems = [];

	function setCustomerHint(text, kind) {
		var hint = document.getElementById('posCustomerHint');
		if (!hint) return;
		hint.textContent = text || '';
		hint.classList.remove('is-match', 'is-new', 'is-locked');
		if (kind === 'match') hint.classList.add('is-match');
		if (kind === 'new') hint.classList.add('is-new');
		if (kind === 'locked') hint.classList.add('is-locked');
	}

	function setCustomerFieldsLocked(locked) {
		var wrap = document.getElementById('posCustomerSimple');
		var phoneEl = document.getElementById('posCustomerPhone');
		var nameEl = document.getElementById('posCustomerName');
		if (wrap) wrap.classList.toggle('is-locked', !!locked);
		[phoneEl, nameEl].forEach(function (el) {
			if (!el) return;
			el.readOnly = !!locked;
			el.setAttribute('aria-readonly', locked ? 'true' : 'false');
			if (locked) el.blur();
		});
		hideCustomerSuggest();
		if (locked) {
			setCustomerHint('Customer is locked for this order edit — phone and name cannot be changed.', 'locked');
		} else {
			setCustomerHint('Enter phone to pick an existing customer, or continue to add a new one.');
		}
	}

	function hideCustomerSuggest() {
		var box = document.getElementById('posCustomerSuggest');
		if (box) {
			box.hidden = true;
			box.innerHTML = '';
		}
		customerSuggestItems = [];
	}

	function leftSummaryVisible() {
		var review = document.getElementById('posOrderReviewPanel');
		if (!review || review.hidden) return false;
		var mode = review.getAttribute('data-review-mode') || '';
		if (mode === 'payment' || mode === 'summary') return true;
		var foot = document.getElementById('posCartFoot');
		var pane = foot ? (foot.getAttribute('data-checkout-pane') || '') : '';
		return pane === 'details' || pane === 'address' || pane === 'summary';
	}

	function refreshLeftSummary() {
		if (!leftSummaryVisible()) return;
		renderCheckoutSummary();
	}

	function applyCustomerSelection(item) {
		if (isEditMode()) return;
		var phoneEl = document.getElementById('posCustomerPhone');
		var nameEl = document.getElementById('posCustomerName');
		var idEl = document.getElementById('posCustomerUserId');
		if (!item) {
			if (idEl) idEl.value = '0';
			setCustomerHint('New customer — enter name; account will be created on checkout.', 'new');
			hideCustomerSuggest();
			refreshLeftSummary();
			if (nameEl && !nameEl.value) nameEl.focus();
			return;
		}
		if (phoneEl) phoneEl.value = item.phone || phoneEl.value;
		if (nameEl) nameEl.value = item.name || '';
		if (idEl) idEl.value = String(item.id || 0);
		setCustomerHint('Existing customer selected.', 'match');
		hideCustomerSuggest();
		refreshLeftSummary();
	}

	function renderCustomerSuggest(items, phoneDigits) {
		var box = document.getElementById('posCustomerSuggest');
		if (!box) return;
		customerSuggestItems = items || [];
		var html = '';
		customerSuggestItems.forEach(function (it, idx) {
			html += '<button type="button" class="posb-customer-opt" data-customer-idx="' + idx + '">' +
				'<strong>' + escapeHtml(it.name || 'Customer') + '</strong>' +
				'<small>' + escapeHtml(it.phone || '') + (it.email ? ' · ' + escapeHtml(it.email) : '') + '</small>' +
			'</button>';
		});
		var exact = customerSuggestItems.some(function (it) {
			return String(it.phone || '').replace(/\D+/g, '').slice(-10) === phoneDigits.slice(-10);
		});
		if (phoneDigits.length >= 10 && !exact) {
			html += '<button type="button" class="posb-customer-opt is-new" data-customer-new="1">' +
				'<strong>+ Add new customer</strong>' +
				'<small>' + escapeHtml(phoneDigits.slice(-10)) + ' — enter name below</small>' +
			'</button>';
		} else if (!customerSuggestItems.length && phoneDigits.length >= 3) {
			html += '<button type="button" class="posb-customer-opt is-new" data-customer-new="1">' +
				'<strong>+ Add new customer</strong>' +
				'<small>No matches — create with this phone</small>' +
			'</button>';
		}
		if (!html) {
			hideCustomerSuggest();
			return;
		}
		box.innerHTML = html;
		box.hidden = false;
	}

	function lookupCustomersByPhone() {
		if (isEditMode()) {
			hideCustomerSuggest();
			return;
		}
		var phoneEl = document.getElementById('posCustomerPhone');
		var idEl = document.getElementById('posCustomerUserId');
		var digits = ((phoneEl && phoneEl.value) || '').replace(/\D+/g, '');
		if (idEl) idEl.value = '0';
		if (digits.length < 3) {
			hideCustomerSuggest();
			setCustomerHint('Enter phone to pick an existing customer, or continue to add a new one.');
			return;
		}
		fetch(urls.customers + '?q=' + encodeURIComponent(digits))
			.then(function (r) { return r.json(); })
			.then(function (res) {
				var items = (res && res.items) ? res.items : [];
				renderCustomerSuggest(items, digits);
				if (digits.length >= 10) {
					var exact = items.find(function (it) {
						return String(it.phone || '').replace(/\D+/g, '').slice(-10) === digits.slice(-10);
					});
					if (exact) {
						setCustomerHint('Match found — select from the list or keep typing a new number.', 'match');
					} else {
						setCustomerHint('No exact match — add as new customer with name below.', 'new');
					}
				} else {
					setCustomerHint(items.length ? 'Select a customer from the list.' : 'Keep typing the phone number…');
				}
			})
			.catch(function () {
				hideCustomerSuggest();
			});
	}

	function getPayChannel() {
		return (document.getElementById('posPayChannel').value || '').trim();
	}

	function syncPayChannelUI() {
		var channel = getPayChannel();
		var onlinePanel = document.getElementById('posPayOnlinePanel');
		var markPanel = document.getElementById('posPayMarkPanel');
		if (onlinePanel) onlinePanel.classList.toggle('is-hidden', channel !== 'online');
		if (markPanel) markPanel.classList.toggle('is-hidden', channel !== 'mark');
		document.querySelectorAll('#posPayChannelChips .posb-pay-channel-btn').forEach(function (b) {
			b.classList.toggle('active', b.getAttribute('data-pay-channel') === channel);
		});
		if (channel === 'mark') syncPayAmountReceived();
		refreshLeftSummary();
	}

	function syncPayAmountReceived() {
		var amtEl = document.getElementById('posPayAmtReceived');
		if (!amtEl) return;
		var rounded = roundedPayableAmount();
		if (isEditMode()) {
			var totals = computeCartTotals();
			var newTotal = totals && totals.payable > 0 ? totals.payable : 0;
			var due = Math.round(Math.max(0, newTotal - editAlreadyPaid()));
			amtEl.value = due > 0 ? String(due) : '';
			amtEl.placeholder = due > 0 ? String(due) : 'Amount due';
			amtEl.step = '1';
			return;
		}
		amtEl.value = rounded > 0 ? String(rounded) : '';
		amtEl.placeholder = rounded > 0 ? String(rounded) : 'Payable amount';
		amtEl.step = '1';
	}

	function validatePayForm() {
		var channel = getPayChannel();
		if (!channel) return 'Select Online Payment or Offline payment.';
		if (channel === 'online') {
			if (!paymentConfig || !paymentConfig.configured) {
				return 'Online payment gateway is not configured. Set it in Admin → Vendor → Payment Gateway, or use Offline payment.';
			}
			return '';
		}
		if (channel === 'mark') {
			var tender = (document.getElementById('posPayment').value || '').trim();
			if (tender !== 'cash' && tender !== 'upi' && tender !== 'card') {
				return 'Select tender: Cash, UPI Scanner, or Card Machine.';
			}
			syncPayAmountReceived();
		}
		return '';
	}

	function refreshOnlinePayHint() {
		var onlineBtn = document.querySelector('#posPayChannelChips .posb-pay-ch-online');
		var hint = document.getElementById('posPayOnlineHint');
		var configured = !!(paymentConfig && paymentConfig.configured);
		if (onlineBtn) {
			onlineBtn.classList.toggle('is-disabled', !configured);
			onlineBtn.disabled = !configured;
			onlineBtn.title = configured
				? (paymentConfig.label || 'Online payment gateway')
				: 'Configure gateway in Admin → Vendor → Payment Gateway';
			var small = onlineBtn.querySelector('small');
			if (small) small.textContent = configured ? (paymentConfig.label || 'Pay via gateway') : 'Not configured';
		}
		if (hint) {
			hint.textContent = configured
				? ('Customer pays with ' + (paymentConfig.label || paymentConfig.checkout_method || 'gateway') + '. Order is created first, then payment opens.')
				: 'No gateway configured. Choose Offline payment, or set Razorpay / CCAvenue / HDFC in Admin → Vendor.';
		}
	}

	function startOnlinePaymentFlow(payPayload, orderMeta) {
		var payment = (payPayload && payPayload.payment) ? payPayload.payment : payPayload;
		var gateway = (payment && payment.gateway) || (payPayload && payPayload.gateway) || '';
		if (!payment || !gateway) {
			setMsg('Online payment could not start.', false);
			return;
		}
		if (gateway === 'razorpay') {
			openPosRazorpay(payment, orderMeta || {});
			return;
		}
		if (gateway === 'ccavenue' && payment.ccavenue_data) {
			submitPosCcavenue(payment.ccavenue_data);
			return;
		}
		if (gateway === 'hdfc' && payment.url) {
			window.location.href = payment.url;
			return;
		}
		setMsg('Unsupported online gateway response.', false);
	}

	function submitPosCcavenue(data) {
		var form = document.getElementById('posCcavenueForm');
		if (!form || !data) {
			setMsg('CCAvenue form missing.', false);
			return;
		}
		Object.keys(data).forEach(function (k) {
			if (form.elements[k]) form.elements[k].value = data[k] != null ? data[k] : '';
		});
		form.submit();
	}

	function ensureRazorpayScript(cb) {
		if (window.Razorpay) {
			cb();
			return;
		}
		var s = document.createElement('script');
		s.src = 'https://checkout.razorpay.com/v1/checkout.js';
		s.onload = function () { cb(); };
		s.onerror = function () { setMsg('Could not load Razorpay checkout.', false); };
		document.head.appendChild(s);
	}

	function openPosRazorpay(obj, orderMeta) {
		var key = obj.razorpay_key_id || (paymentConfig && paymentConfig.razorpay_key_id) || '';
		if (!key || !obj.razorpay_order_id) {
			setMsg('Razorpay is not ready for this order.', false);
			return;
		}
		ensureRazorpayScript(function () {
			var options = {
				key: key,
				amount: Math.round((parseFloat(obj.pay_amount) || 0) * 100),
				currency: (obj.data && obj.data.currency) ? obj.data.currency : 'INR',
				name: <?php echo json_encode(isset($current_vendor['name']) ? $current_vendor['name'] : 'POS'); ?>,
				description: 'POS order payment',
				order_id: obj.razorpay_order_id,
				prefill: {
					name: (obj.data && obj.data.username) ? obj.data.username : '',
					email: (obj.data && obj.data.email) ? obj.data.email : '',
					contact: (obj.data && obj.data.phone_number) ? obj.data.phone_number : ''
				},
				handler: function (response) {
					setMsg('Verifying Razorpay payment…', true);
					fetch(urls.verifyRazorpay, {
						method: 'POST',
						headers: { 'Content-Type': 'application/json' },
						body: JSON.stringify({
							razorpay_order_id: response.razorpay_order_id,
							razorpay_payment_id: response.razorpay_payment_id,
							razorpay_signature: response.razorpay_signature
						})
					})
						.then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
						.then(function (res) {
							if (!res.body || res.body.status !== 'success') {
								setMsg((res.body && res.body.message) ? res.body.message : 'Payment verification failed.', false);
								return;
							}
							var ouid = res.body.order_unique_id || (orderMeta && orderMeta.order_unique_id) || '';
							var oid = res.body.order_id || (orderMeta && orderMeta.order_id) || 0;
							var viewUrl = urls.ordersView + encodeURIComponent(ouid);
							var invoiceUrl = res.body.invoice_url || (urls.downloadInvoice + encodeURIComponent(ouid));
							setMsg('Payment successful: <strong>' + escapeHtml(ouid) + '</strong> · <a href="' + viewUrl + '">View</a> ' + invoiceDownloadBtn(invoiceUrl), true);
							promptAfterSaveOrder(ouid, viewUrl, invoiceUrl, true, 'placed', false);
							resetPosCounterAfterSale();
						})
						.catch(function () {
							setMsg('Network error verifying payment.', false);
						});
				},
				modal: {
					ondismiss: function () {
						setMsg('Payment window closed. Order is unpaid — use Collect payment or try Online again.', false);
					}
				}
			};
			var rzp = new window.Razorpay(options);
			rzp.open();
		});
	}

	function resetPosCounterAfterSale() {
		collectOrder = null;
		try {
			var u = new URL(window.location.href);
			u.searchParams.delete('collect');
			u.searchParams.delete('order');
			window.history.replaceState({}, '', u.pathname + (u.search || '') + (u.hash || ''));
		} catch (e) { /* ignore */ }
		cart = [];
		saleRef = 'POSB' + Date.now() + Math.floor(Math.random() * 900 + 100);
		document.getElementById('posDiscount').value = '';
		var pctReset = document.getElementById('posDiscountPct');
		if (pctReset) pctReset.value = '';
		var descReset = document.getElementById('posDiscountDesc');
		if (descReset) descReset.value = '';
		document.getElementById('posDiscountType').value = 'amount';
		document.getElementById('posCustomerName').value = '';
		document.getElementById('posCustomerPhone').value = '';
		var cuid = document.getElementById('posCustomerUserId');
		if (cuid) cuid.value = '0';
		hideCustomerSuggest();
		setCustomerHint('Enter phone to pick an existing customer, or continue to add a new one.');
		document.getElementById('posSaleMode').value = '';
		document.querySelectorAll('#posSaleModeChips .posb-mode-btn').forEach(function (b) { b.classList.remove('active'); });
		['posStuFirst','posStuLast','posStuDob','posStuRoll','posShipName','posShipMobile','posShipPincode','posShipAddressLine','posShipLandmark','posShipAltMobile','posPayAmtReceived'].forEach(function (id) {
			var el = document.getElementById(id);
			if (el) el.value = '';
		});
		document.getElementById('posPayChannel').value = '';
		document.querySelectorAll('#posPayChannelChips .posb-pay-channel-btn').forEach(function (b) { b.classList.remove('active'); });
		document.querySelectorAll('#posPayChips .posb-pay-btn').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-pay') === 'cash'); });
		var paySel = document.getElementById('posPayment');
		if (paySel) paySel.value = 'cash';
		syncPayChannelUI();
		document.getElementById('posDeliverMode').value = '';
		document.querySelectorAll('#posDeliverChips .posb-deliver-btn').forEach(function (b) { b.classList.remove('active'); });
		var stateSel = document.getElementById('posShipState');
		var citySel = document.getElementById('posShipCity');
		if (stateSel) stateSel.value = '';
		if (citySel) { citySel.innerHTML = '<option value="">Select city</option>'; citySel.disabled = true; }
		resetSavedAddressUi();
		syncDeliverUI();
		setCheckoutStep(1);
		renderCart();
		var searchEl = document.getElementById('posSearch');
		if (searchEl) searchEl.focus();
	}

	function validateStep2Form() {
		var mode = getSaleMode();
		var name = (document.getElementById('posCustomerName').value || '').trim();
		var phone = (document.getElementById('posCustomerPhone').value || '').replace(/\D+/g, '');
		if (needsStudentDeliverySteps()) {
			var first = (document.getElementById('posStuFirst').value || '').trim();
			var last = (document.getElementById('posStuLast').value || '').trim();
			var dob = (document.getElementById('posStuDob').value || '').trim();
			var deliver = getDeliverMode();
			if (phone.length < 10) return 'Enter a valid 10-digit customer phone.';
			if (!name) return 'Enter customer name (or select an existing customer).';
			if (studentNamesRequired()) {
				if (!first) return 'Enter student first name (required for bookset orders).';
				if (!last) return 'Enter student last name (required for bookset orders).';
			}
			if (dob) {
				var d = new Date(dob);
				var today = new Date();
				today.setHours(23, 59, 59, 999);
				if (d > today) return 'Date of birth cannot be in the future.';
			}
			if (!isEditMode() && !isCollectMode() && mode === 'order_deliver_pay') {
				if (deliver !== 'store') {
					setDeliverMode('store');
				}
				return '';
			}
			if (deliver !== 'school' && deliver !== 'store' && deliver !== 'stall' && deliver !== 'home') {
				return 'Select delivery: at school, at store, at stall, or at home.';
			}
			return '';
		}
		if (phone && phone.length < 10) return 'Enter a valid 10-digit customer phone.';
		if (phone && !name) return 'Enter customer name (or select an existing customer).';
		if (name && !phone) return 'Enter customer phone.';
		var payErr = validatePayForm();
		if (payErr) return payErr;
		return '';
	}

	function validateAddressForm() {
		var name = (document.getElementById('posShipName').value || '').trim();
		var mobile = (document.getElementById('posShipMobile').value || '').trim();
		var pin = (document.getElementById('posShipPincode').value || '').trim();
		var state = (document.getElementById('posShipState').value || '').trim();
		var city = (document.getElementById('posShipCity').value || '').trim();
		var addr = (document.getElementById('posShipAddressLine').value || '').trim();
		if (!name) return 'Enter shipping name.';
		if (!mobile) return 'Enter shipping mobile number.';
		if (!pin) return 'Enter pincode.';
		if (!state) return 'Select state.';
		if (!city) return 'Select city.';
		if (!addr) return 'Enter full address.';
		return '';
	}

	function validateOrderOnlyForm() {
		var step2Err = validateStep2Form();
		if (step2Err) return step2Err;
		if (getDeliverMode() === 'home') {
			return validateAddressForm();
		}
		return '';
	}

	function syncSaleModeUI() {
		var mode = getSaleMode();
		var hasMode = mode === 'order_deliver_pay' || mode === 'order_only' || mode === 'order_pay';
		var showStudentDelivery = needsStudentDeliverySteps();
		var showPayOnDetails = mode === 'order_pay' && !needsPaymentStep();
		var step = getCheckoutStep();
		var foot = document.getElementById('posCartFoot');
		var paneKind = foot ? (foot.getAttribute('data-checkout-pane') || 'type') : 'type';
		var payBlock = document.getElementById('posPayBlock');
		var orderOnlyBlock = document.getElementById('posOrderOnlyBlock');
		var label = document.getElementById('posCheckoutLabel');
		var payableLabel = document.querySelector('.posb-total-row.payable span');
		var hint = document.getElementById('posSaleModeHint');
		var chips = document.getElementById('posSaleModeChips');
		var btn = document.getElementById('posCheckoutBtn');
		var continueBtn = document.getElementById('posCheckoutContinue');
		var continue2 = document.getElementById('posCheckoutContinue2');
		var step2NextLabel = document.getElementById('posStep2NextLabel');
		var step3NextLabel = document.getElementById('posStep3NextLabel');

		if (needsPaymentStep()) {
			if (paneKind === 'payment') placePayBlock('posPayHostPayment');
			else placePayBlock('posPayHostDetails');
		} else {
			placePayBlock('posPayHostDetails');
		}

		if (payBlock) {
			var showPay = (showPayOnDetails && paneKind === 'details') || (needsPaymentStep() && paneKind === 'payment');
			payBlock.classList.toggle('is-hidden', !showPay);
			if (showPay) syncPayChannelUI();
		}
		if (orderOnlyBlock) {
			orderOnlyBlock.classList.toggle('is-hidden', !showStudentDelivery);
			if (showStudentDelivery) {
				var dob = document.getElementById('posStuDob');
				if (dob && !dob.getAttribute('max')) {
					dob.setAttribute('max', new Date().toISOString().slice(0, 10));
				}
			}
		}
		syncDeliverUI();
		syncStudentNameRequiredUi();
		var orderOnlyBtn = document.querySelector('#posSaleModeChips .posb-mode-btn[data-mode="order_only"]');
		if (orderOnlyBtn) {
			var disableOrderOnly = isEditMode() || isCollectMode();
			orderOnlyBtn.disabled = disableOrderOnly;
			orderOnlyBtn.classList.toggle('is-disabled', disableOrderOnly);
			orderOnlyBtn.setAttribute('aria-disabled', disableOrderOnly ? 'true' : 'false');
			orderOnlyBtn.title = disableOrderOnly
				? 'Disabled — order is already created'
				: 'Place order only — payment and delivery pending';
			if (disableOrderOnly && orderOnlyBtn.classList.contains('active')) {
				orderOnlyBtn.classList.remove('active');
			}
		}
		if (chips) chips.classList.toggle('is-required', !hasMode && cart.length > 0 && step === 1);
		if (hint) {
			if (isEditMode()) {
				hint.textContent = '';
				hint.className = 'posb-mode-hint is-ok';
				hint.hidden = true;
			} else if (isCollectMode()) {
				hint.textContent = getDeliverMode() === 'home'
					? 'Mark payment for existing order — confirm address if needed, then collect payment'
					: 'Mark payment for existing order — collect payment';
				hint.className = 'posb-mode-hint is-ok';
				hint.hidden = false;
			} else if (!hasMode) {
				hint.textContent = cart.length ? 'Select a checkout type to continue' : 'Add items, then choose a checkout type';
				hint.className = 'posb-mode-hint';
				hint.hidden = false;
			} else {
				hint.textContent = mode === 'order_only'
					? 'Place order only — payment + delivery pending'
					: (mode === 'order_pay' ? 'Pay now — choose delivery place, then collect payment' : 'Delivery + pay now — store delivery only, then payment');
				hint.className = 'posb-mode-hint is-ok';
				hint.hidden = false;
			}
		}
		if (continueBtn) continueBtn.disabled = !hasMode || cart.length === 0;
		if (continue2) continue2.disabled = cart.length === 0 || !hasMode;
		if (step2NextLabel) {
			if (showStudentDelivery && getDeliverMode() === 'home') {
				step2NextLabel.innerHTML = 'Continue to address<i class="isax isax-arrow-right-3"></i>';
			} else if (needsPaymentStep()) {
				step2NextLabel.innerHTML = 'Continue to payment<i class="isax isax-arrow-right-3"></i>';
			} else {
				step2NextLabel.innerHTML = 'Continue to summary<i class="isax isax-arrow-right-3"></i>';
			}
		}
		if (step3NextLabel) {
			if (needsPaymentStep()) {
				step3NextLabel.innerHTML = 'Continue to payment<i class="isax isax-arrow-right-3"></i>';
			} else {
				step3NextLabel.innerHTML = 'Continue to summary<i class="isax isax-arrow-right-3"></i>';
			}
		}
		syncCheckoutStepDots(step);
		syncCartHeadCheckout(paneKind);
		if (label) {
			if (isEditMode()) {
				label.innerHTML = '<i class="isax isax-edit me-1"></i>Save Order';
			} else if (isCollectMode()) {
				label.innerHTML = '<i class="isax isax-tick-circle me-1"></i>Offline payment';
			} else if (mode === 'order_only') {
				label.innerHTML = '<i class="isax isax-document-text me-1"></i>Place Order';
			} else if (mode === 'order_pay') {
				label.innerHTML = '<i class="isax isax-card me-1"></i>Collect Payment';
			} else {
				label.innerHTML = '<i class="isax isax-tick-circle me-1"></i>Complete Sale';
			}
		}
		if (payableLabel) {
			payableLabel.textContent = (mode === 'order_only' && !isCollectMode() && !isEditMode()) ? 'Order total' : 'Payable';
		}
		if (btn) btn.disabled = cart.length === 0 || (!hasMode && !isEditMode()) || paneKind !== 'summary';
		if (paneKind === 'summary' || paneKind === 'payment') renderCheckoutSummary();
		var clearBtn = document.getElementById('posClearCart');
		if (clearBtn) clearBtn.style.display = (isCollectMode() && !isEditMode()) ? 'none' : '';
		var backProducts = document.getElementById('posBackToProducts');
		if (backProducts) {
			backProducts.style.display = '';
			if (isCollectMode() && !isEditMode()) {
				backProducts.innerHTML = '<i class="isax isax-edit-2 me-1"></i>Edit Order';
				backProducts.title = 'Switch to Edit Order flow to change booksets, products, or details';
			} else {
				backProducts.innerHTML = '<i class="isax isax-arrow-left-2 me-1"></i>Add products';
				backProducts.title = 'Go back to product selection';
			}
		}
		if (isEditMode()) {
			var payBlockEdit = document.getElementById('posPayBlock');
			if (payBlockEdit && paneKind === 'payment') {
				payBlockEdit.classList.remove('is-hidden');
				syncEditPaymentPanel();
			}
		}
	}

	function escapeHtml(s) {
		return String(s || '').replace(/[&<>"']/g, function (c) {
			return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]);
		});
	}

	/* Lowercase so CSS text-transform:capitalize works on ALL-CAPS titles */
	function displayTitle(s) {
		return escapeHtml(String(s || '').toLowerCase());
	}

	function emptySearchHtml(msg, sub) {
		return '<div class="posb-empty"><div class="posb-empty-icon"><i class="isax isax-box"></i></div>' +
			'<div class="fw-semibold">' + escapeHtml(msg) + '</div>' +
			(sub ? '<small class="text-muted">' + escapeHtml(sub) + '</small>' : '') + '</div>';
	}

	function warehousePills(it) {
		var rows = it.stock_by_location || [];
		var withStock = rows.filter(function (wh) { return (Number(wh.qty) || 0) > 0; });
		var html = '<div class="posb-wh-line">';
		if (!withStock.length) {
			html += '<span class="posb-wh-pill zero">No stock in warehouses</span>';
		} else {
			withStock.forEach(function (wh) {
				html += '<span class="posb-wh-pill has">' +
					escapeHtml(wh.name) + ': <strong>' + (Number(wh.qty) || 0) + '</strong></span>';
			});
		}
		html += '</div>';
		return html;
	}

	function renderProductRows(items, totalHint) {
		var html = '<div class="posb-results-meta"><span>' + (totalHint || (items.length + ' products')) + '</span><span>Click to add</span></div>';
		items.forEach(function (it) {
			var sc = stockClass(it.qty_available);
			var img = it.image_url || urls.placeholder;
			var imgIsFallback = !it.image_url || img === urls.placeholder;
			var metaBits = [];
			if (it.sku) metaBits.push('SKU ' + escapeHtml(it.sku));
			if (it.isbn) metaBits.push('ISBN ' + escapeHtml(it.isbn));
			html += '<button type="button" class="posb-item" data-pid="' + it.id + '">' +
				'<div class="posb-item-media">' +
					'<img' + (imgIsFallback ? ' class="is-favicon-fallback"' : '') + ' src="' + escapeHtml(img) + '" alt="" loading="lazy" onerror="this.onerror=null;this.classList.add(\'is-favicon-fallback\');this.src=\'' + urls.placeholder.replace(/'/g, "\\'") + '\';">' +
				'</div>' +
				'<div class="posb-item-body">' +
					'<div class="posb-item-top">' +
						'<div class="posb-item-copy">' +
							'<div class="posb-item-name" title="' + escapeHtml(it.product_name) + '">' + displayTitle(it.product_name) + '</div>' +
							'<div class="posb-item-meta">' +
								'<span class="posb-badge">' + escapeHtml(it.type) + '</span>' +
								(metaBits.length ? '<span>' + metaBits.join(' · ') + '</span>' : '') +
							'</div>' +
							warehousePills(it) +
						'</div>' +
						'<div class="posb-item-right">' +
							'<div class="posb-item-price">' + money(it.selling_price) + '</div>' +
							'<span class="posb-stock ' + sc + '">' + it.qty_available + '</span>' +
							'<span class="posb-add-hint">Add</span>' +
						'</div>' +
					'</div>' +
				'</div>' +
			'</button>';
		});
		return html;
	}

	function val(id) {
		var el = document.getElementById(id);
		return el ? String(el.value || '') : '';
	}

	function collectFilters() {
		return {
			publisher_id: val('posFltPublisher'),
			board_id: val('posFltBoard'),
			grade_age_type: val('posFltGradeAgeType'),
			grade_id: val('posFltGrade'),
			age_id: val('posFltAge'),
			category_id: val('posFltCategory'),
			brand_id: val('posFltBrand'),
			colour_id: val('posFltColour'),
			notebook_brand_id: val('posFltNotebookBrand'),
			in_stock_only: (document.getElementById('posFltInStock') && document.getElementById('posFltInStock').checked) ? '1' : '0'
		};
	}

	function syncGradeAgeWrap() {
		var t = val('posFltGradeAgeType');
		var gradeWrap = document.getElementById('posFltGradeWrap');
		var ageWrap = document.getElementById('posFltAgeWrap');
		var wasSuppressed = suppressFilterSearch;
		suppressFilterSearch = true;
		if (gradeWrap) gradeWrap.hidden = (t !== 'grade');
		if (ageWrap) ageWrap.hidden = (t !== 'age');
		if (t !== 'grade') setSelectValue('posFltGrade', '');
		if (t !== 'age') setSelectValue('posFltAge', '');
		suppressFilterSearch = wasSuppressed;
		if (t === 'grade') initOneSelect2(document.getElementById('posFltGrade'));
		if (t === 'age') initOneSelect2(document.getElementById('posFltAge'));
	}

	function clearTypeFilters(type) {
		suppressFilterSearch = true;
		if (type !== 'textbook') {
			['posFltPublisher', 'posFltBoard', 'posFltGradeAgeType', 'posFltGrade', 'posFltAge'].forEach(function (id) {
				setSelectValue(id, '');
			});
			syncGradeAgeWrap();
		}
		if (type !== 'notebook') {
			setSelectValue('posFltNotebookBrand', '');
		}
		if (type !== 'stationery') {
			['posFltCategory', 'posFltBrand', 'posFltColour'].forEach(function (id) {
				setSelectValue(id, '');
			});
		}
		suppressFilterSearch = false;
	}

	function hasActiveFilters() {
		var f = collectFilters();
		return !!(f.publisher_id || f.board_id || f.grade_age_type || f.grade_id || f.age_id
			|| f.category_id || f.brand_id || f.colour_id || f.notebook_brand_id
			|| f.in_stock_only === '1');
	}

	function syncClearBtn() {
		var btn = document.getElementById('posClearFilters');
		if (!btn) return;
		btn.classList.toggle('d-none', !hasActiveFilters());
	}

	function syncStockChip() {
		var cb = document.getElementById('posFltInStock');
		var chip = document.getElementById('posFltInStockBtn');
		if (!cb || !chip) return;
		chip.classList.toggle('is-on', !!cb.checked);
		chip.setAttribute('aria-pressed', cb.checked ? 'true' : 'false');
	}

	function syncSubfilters() {
		var type = document.getElementById('posType').value || '';
		var tb = document.getElementById('posSubTextbook');
		var nb = document.getElementById('posSubNotebook');
		var st = document.getElementById('posSubStationery');
		if (tb) tb.hidden = (type !== 'textbook');
		if (nb) nb.hidden = (type !== 'notebook');
		if (st) st.hidden = (type !== 'stationery');
		clearTypeFilters(type);
		if (type === 'textbook') initPosSelect2('#posSubTextbook .posb-select2');
		if (type === 'notebook') initPosSelect2('#posSubNotebook .posb-select2');
		if (type === 'stationery') initPosSelect2('#posSubStationery .posb-select2');
		syncClearBtn();
	}

	function doSearch(exactEnter) {
		var q = document.getElementById('posSearch').value.trim();
		var type = document.getElementById('posType').value;
		var box = document.getElementById('posSearchResults');
		var f = collectFilters();
		var qs = '?q=' + encodeURIComponent(q)
			+ '&type=' + encodeURIComponent(type)
			+ '&location_id=' + locId()
			+ '&publisher_id=' + encodeURIComponent(f.publisher_id)
			+ '&board_id=' + encodeURIComponent(f.board_id)
			+ '&grade_age_type=' + encodeURIComponent(f.grade_age_type)
			+ '&grade_id=' + encodeURIComponent(f.grade_id)
			+ '&age_id=' + encodeURIComponent(f.age_id)
			+ '&category_id=' + encodeURIComponent(f.category_id)
			+ '&brand_id=' + encodeURIComponent(f.brand_id)
			+ '&colour_id=' + encodeURIComponent(f.colour_id)
			+ '&notebook_brand_id=' + encodeURIComponent(f.notebook_brand_id)
			+ '&in_stock_only=' + encodeURIComponent(f.in_stock_only);
		box.innerHTML = '<div class="posb-empty compact"><small class="text-muted">' + (q ? 'Searching…' : 'Loading products…') + '</small></div>';
		fetch(urls.search + qs)
			.then(function (r) { return r.json(); })
			.then(function (res) {
				var items = (res && res.items) ? res.items : [];
				if (exactEnter && q && items.length) {
					var exact = null;
					for (var i = 0; i < items.length; i++) {
						if (items[i].exact_match) { exact = items[i]; break; }
					}
					if (exact) {
						pushProduct(exact);
						document.getElementById('posSearch').value = '';
						doSearch(false);
						return;
					}
				}
				if (!items.length) {
					box.innerHTML = emptySearchHtml('No products found', q ? 'Try another name, SKU or ISBN' : 'No active products in catalog');
					box._items = [];
					refreshCartStockFromResults([]);
					return;
				}
				var hint = (res.count || items.length) + ' products';
				if (type) hint += ' · ' + type;
				box.innerHTML = renderProductRows(items, hint);
				box._items = items;
				refreshCartStockFromResults(items);
			})
			.catch(function () {
				box.innerHTML = emptySearchHtml('Failed to load products', 'Please try again');
			});
	}

	function pushProduct(it) {
		addToCart({
			line_type: 'product',
			product_id: it.id,
			name: it.product_name,
			meta: it.type || '',
			qty: 1,
			unit_price: Number(it.selling_price) || 0,
			discount: 0,
			gst: Number(it.gst) || 0,
			image_url: it.image_url || '',
			qty_available: (it.qty_available !== null && it.qty_available !== undefined) ? it.qty_available : null,
			stock_by_location: it.stock_by_location || []
		});
	}

	function syncBooksetClearBtn() {
		var btn = document.getElementById('posClearBooksetFilters');
		if (!btn) return;
		var q = (document.getElementById('posBooksetSearch') || {}).value || '';
		var active = !!(q.trim()
			|| val('posSchool')
			|| val('posBoard')
			|| val('posGrade')
			|| val('posBooksetHasProducts') !== '');
		btn.classList.toggle('d-none', !active);
	}

	function schoolRequiredHtml() {
		return '<div class="posb-empty"><div class="posb-empty-icon"><i class="isax isax-teacher"></i></div>' +
			'<div class="fw-semibold">Select a school</div>' +
			'<small class="text-muted">Choose a school to load booksets</small></div>';
	}

	function resetBooksetDetail() {
		var box = document.getElementById('posBooksetDetail');
		var title = document.getElementById('posBooksetDetailTitle');
		var hint = document.getElementById('posBooksetDetailHint');
		if (title) title.textContent = 'Packages';
		if (hint) hint.textContent = 'Select packages to add';
		if (!box) return;
		box._detail = null;
		box.innerHTML = '<div class="posb-empty compact"><div class="posb-empty-icon sm"><i class="isax isax-box"></i></div><small class="text-muted">Select a bookset to view packages</small></div>';
	}

	function showBooksetStep(step) {
		var tab = document.getElementById('posTabBooksets');
		var step1 = document.getElementById('posBooksetStep1');
		var step2 = document.getElementById('posBooksetStep2');
		var isStep2 = step === 2;
		if (step1) {
			step1.hidden = isStep2;
			step1.classList.toggle('is-active', !isStep2);
		}
		if (step2) {
			step2.hidden = !isStep2;
			step2.classList.toggle('is-active', isStep2);
		}
		if (tab) tab.classList.toggle('is-step-2', isStep2);
		if (!isStep2) {
			document.querySelectorAll('#posBooksetList .posb-item').forEach(function (el) {
				el.classList.remove('is-active');
			});
		}
	}

	function fillSelectOptions(el, placeholder, rows, idKey, nameKey) {
		if (!el) return;
		destroySelect2(el);
		var html = '<option value="">' + escapeHtml(placeholder) + '</option>';
		(rows || []).forEach(function (row) {
			html += '<option value="' + escapeHtml(row[idKey]) + '">' + escapeHtml(row[nameKey]) + '</option>';
		});
		el.innerHTML = html;
		initOneSelect2(el);
	}

	function setBooksetFilterEnabled(enabled) {
		var board = document.getElementById('posBoard');
		var grade = document.getElementById('posGrade');
		if (board) board.disabled = !enabled;
		if (grade) grade.disabled = !enabled;
		if (select2Ready()) {
			if (board) window.jQuery(board).prop('disabled', !enabled);
			if (grade) window.jQuery(grade).prop('disabled', !enabled);
		}
	}

	function loadBoards() {
		var sid = document.getElementById('posSchool').value;
		var board = document.getElementById('posBoard');
		var grade = document.getElementById('posGrade');
		fillSelectOptions(board, 'All boards', [], 'id', 'board_name');
		fillSelectOptions(grade, 'All classes', [], 'id', 'grade_name');
		syncBooksetClearBtn();
		if (!sid) {
			setBooksetFilterEnabled(false);
			loadBooksets();
			return;
		}
		setBooksetFilterEnabled(true);
		fetch(urls.boards + '?school_id=' + encodeURIComponent(sid))
			.then(function (r) { return r.json(); })
			.then(function (res) {
				fillSelectOptions(board, 'All boards', res.boards || [], 'id', 'board_name');
				loadGrades();
			})
			.catch(function () {
				fillSelectOptions(board, 'All boards', [], 'id', 'board_name');
				loadBooksets();
			});
	}

	function loadGrades() {
		var sid = document.getElementById('posSchool').value;
		var bid = document.getElementById('posBoard').value;
		var grade = document.getElementById('posGrade');
		syncBooksetClearBtn();
		if (!sid) {
			fillSelectOptions(grade, 'All classes', [], 'id', 'grade_name');
			loadBooksets();
			return;
		}
		fetch(urls.grades + '?school_id=' + encodeURIComponent(sid) + '&board_id=' + encodeURIComponent(bid))
			.then(function (r) { return r.json(); })
			.then(function (res) {
				fillSelectOptions(grade, 'All classes', res.grades || [], 'id', 'grade_name');
				loadBooksets();
			})
			.catch(function () {
				fillSelectOptions(grade, 'All classes', [], 'id', 'grade_name');
				loadBooksets();
			});
	}

	function focusSelect2SearchField() {
		var field = document.querySelector('.select2-container--open .select2-search__field');
		if (!field) return false;
		field.focus();
		try { field.select(); } catch (e) {}
		return document.activeElement === field;
	}

	function focusSchoolSearch() {
		if (!select2Ready()) return;
		var $ = window.jQuery;
		var schoolEl = document.getElementById('posSchool');
		if (!schoolEl) return;
		var $school = $(schoolEl);
		if (!$school.data('select2')) {
			initOneSelect2(schoolEl);
			$school = $(schoolEl);
		}

		$school.off('select2:open.posbFocus').on('select2:open.posbFocus', function () {
			window.setTimeout(function () {
				if (!focusSelect2SearchField()) {
					window.setTimeout(focusSelect2SearchField, 40);
				}
			}, 0);
		});

		// Tab button still holds focus briefly — open after the click finishes.
		window.setTimeout(function () {
			try { $school.select2('open'); } catch (e) {}
			window.setTimeout(function () {
				focusSelect2SearchField();
			}, 30);
		}, 80);
	}

	function loadBooksets() {
		var box = document.getElementById('posBooksetList');
		var countEl = document.getElementById('posBooksetCount');
		var q = (document.getElementById('posBooksetSearch') || {}).value || '';
		var schoolId = document.getElementById('posSchool').value;
		var hasProducts = val('posBooksetHasProducts');
		showBooksetStep(1);
		resetBooksetDetail();
		syncBooksetClearBtn();
		if (!schoolId) {
			if (countEl) countEl.textContent = 'Step 1 · Booksets';
			box.innerHTML = schoolRequiredHtml();
			booksetsLoadedOnce = false;
			return;
		}
		box.innerHTML = '<div class="posb-empty compact"><small class="text-muted">Loading…</small></div>';
		var qs = '?q=' + encodeURIComponent(q.trim()) +
			'&school_id=' + encodeURIComponent(schoolId) +
			'&board_id=' + encodeURIComponent(document.getElementById('posBoard').value) +
			'&grade_id=' + encodeURIComponent(document.getElementById('posGrade').value) +
			'&has_products=' + encodeURIComponent(hasProducts) +
			'&location_id=' + encodeURIComponent(locId());
		fetch(urls.booksets + qs)
			.then(function (r) { return r.json(); })
			.then(function (res) {
				var items = res.items || [];
				if (countEl) countEl.textContent = 'Step 1 · ' + items.length + (items.length === 1 ? ' bookset' : ' booksets');
				if (!items.length) {
					box.innerHTML = '<div class="posb-empty"><div class="posb-empty-icon"><i class="isax isax-teacher"></i></div><div class="fw-semibold">No booksets found</div><small class="text-muted">Try another board, class or product type</small></div>';
					return;
				}
				var html = '';
				items.forEach(function (it) {
					var metaBits = [];
					if (it.board_name) metaBits.push(escapeHtml(it.board_name));
					if (it.grade_name) metaBits.push(escapeHtml(it.grade_name));
					var kind = Number(it.has_products) === 1 ? 'with products' : 'without products';
					var makeable = (it.makeable_qty !== null && it.makeable_qty !== undefined) ? it.makeable_qty : null;
					html += '<button type="button" class="posb-item" data-bsid="' + it.id + '">' +
						'<div class="posb-item-body" style="width:100%">' +
							'<div class="posb-item-top">' +
								'<div class="posb-item-copy">' +
									'<div class="posb-item-name" title="' + escapeHtml(it.bookset_name) + '">' + displayTitle(it.bookset_name) + '</div>' +
									'<div class="posb-item-meta">' +
										'<span class="posb-badge">' + kind + '</span>' +
										(metaBits.length ? '<span>' + metaBits.join(' · ') + '</span>' : '') +
									'</div>' +
								'</div>' +
								'<div class="posb-item-right">' +
									(Number(it.has_products) === 1 ? makeableBadge(makeable) : '') +
									'<span class="posb-add-hint" style="opacity:1;transform:none">View</span>' +
								'</div>' +
							'</div>' +
						'</div>' +
					'</button>';
				});
				box.innerHTML = html;
				booksetsLoadedOnce = true;
			})
			.catch(function () {
				if (countEl) countEl.textContent = 'Booksets';
				box.innerHTML = '<div class="posb-empty compact"><small class="text-danger">Failed to load booksets</small></div>';
			});
	}

	function pkgTypeLabel(isIt) {
		if (isIt === 'mandatory') return 'Mandatory';
		if (isIt === 'optional') return 'Optional';
		if (isIt === 'mandatory+optional') return 'Mand. + Opt.';
		return isIt || '';
	}

	function pkgTypeClass(isIt) {
		if (isIt === 'mandatory') return 'is-mandatory';
		if (isIt === 'optional') return 'is-optional';
		if (isIt === 'mandatory+optional') return 'is-mo';
		return '';
	}

	function pkgDisplayPrice(pkg) {
		var price = Number(pkg.selling_price) || 0;
		if (price > 0) return price;
		var comps = pkg.components || [];
		var sum = 0;
		comps.forEach(function (c) {
			sum += (Number(c.unit_price) || 0) * Math.max(1, Number(c.quantity) || 1);
		});
		return sum;
	}

	function renderPkgItems(pkg, pkgChecked) {
		var comps = pkg.components || [];
		if (!comps.length) return '';
		var html = '<ul class="posb-pkg-items">';
		comps.forEach(function (c, idx) {
			var qty = Math.max(1, Number(c.quantity) || 1);
			var unit = Number(c.unit_price) || 0;
			var line = unit * qty;
			var name = c.display_name || ('Item #' + (c.legacy_product_id || c.id || ''));
			var hasStock = c.qty_available !== null && c.qty_available !== undefined && c.qty_available !== '';
			var stock = hasStock ? Number(c.qty_available) : NaN;
			var stockCls = ' is-na';
			var stockLabel = 'Stock n/a';
			if (hasStock && !isNaN(stock)) {
				if (stock < qty || stock <= 0) {
					stockCls = ' is-out';
					stockLabel = 'Out of stock';
				} else if (stock <= 5) {
					stockCls = ' is-low';
					stockLabel = stock + ' in stock';
				} else {
					stockCls = '';
					stockLabel = stock + ' in stock';
				}
			}
			var stockHtml = '<span class="posb-pkg-item-stock' + stockCls + '">' + stockLabel + '</span>';
			var subBits = [stockHtml];
			if (qty > 1) subBits.push('<span class="posb-pkg-item-qty">Qty ' + qty + '</span>');
			if (qty > 1 && unit > 0) subBits.push('<span>' + money(unit) + ' each</span>');
			var itemChecked = !!pkgChecked;
			var dlKey = String(pkg.id) + ':' + String(idx);
			var isDl = itemChecked && !!deliverLaterItemsMap[dlKey];
			html += '<li class="posb-pkg-item' + (itemChecked ? '' : ' is-unchecked') + (isDl ? ' is-deliver-later' : '') + '" data-comp-idx="' + idx + '">' +
				'<label class="posb-pkg-item-main" style="cursor:pointer;margin:0;flex:1 1 auto;">' +
					'<input type="checkbox" class="posb-pkg-item-check" data-pkg-id="' + pkg.id + '" data-comp-idx="' + idx + '"' + (itemChecked ? ' checked' : '') + '>' +
					'<span class="posb-pkg-item-idx">' + (idx + 1) + '</span>' +
					'<div class="posb-pkg-item-copy">' +
						'<span class="posb-pkg-item-name" title="' + escapeHtml(name) + '">' + escapeHtml(name) + '</span>' +
						'<div class="posb-pkg-item-sub">' + subBits.join('') + '</div>' +
					'</div>' +
				'</label>' +
				'<label class="posb-dl-label' + (isDl ? ' is-active' : '') + '" title="Mark this item to deliver later">' +
					'<input type="checkbox" class="posb-dl-check" data-pkg-id="' + pkg.id + '" data-comp-idx="' + idx + '"' + (isDl ? ' checked' : '') + '>' +
					'<span class="posb-dl-text">Deliver Later</span>' +
				'</label>' +
				'<span class="posb-pkg-item-price">' + money(line) + '</span>' +
			'</li>';
		});
		html += '</ul>';
		return html;
	}

	function renderPkgRow(pkg, opts) {
		opts = opts || {};
		var locked = !!opts.locked;
		var checked = !!opts.checked;
		var disabled = !!opts.disabled || locked;
		var cls = 'posb-pkg' + (locked ? ' is-locked' : '') + (checked ? ' is-checked' : '');
		var count = pkg.components ? pkg.components.length : 0;
		var makeable = (pkg.makeable_qty !== null && pkg.makeable_qty !== undefined)
			? pkg.makeable_qty
			: computeMakeableQty(pkg.components || []);
		var meta = locked
			? ('Included · ' + count + ' item' + (count === 1 ? '' : 's'))
			: (count + ' item' + (count === 1 ? '' : 's'));
		var price = pkgDisplayPrice(pkg);
		return '<div class="' + cls + '" data-pkg-row="' + pkg.id + '">' +
			'<label class="posb-pkg-top" style="cursor:pointer;margin:0;">' +
			'<div class="posb-pkg-main">' +
				'<input type="checkbox" class="posb-pkg-check" data-pkg-id="' + pkg.id + '" data-pkg-type="' + escapeHtml(pkg.is_it || '') + '"' +
					(checked ? ' checked' : '') + (disabled ? ' disabled' : '') + '>' +
				'<div class="min-w-0">' +
					'<div class="posb-pkg-name">' + escapeHtml(pkg.package_name) + '</div>' +
					'<div class="posb-pkg-meta">' + meta + '</div>' +
				'</div>' +
			'</div>' +
				'<div class="posb-pkg-price">' +
					makeableBadge(makeable, { allowEmpty: true }) +
					'<span class="posb-pkg-price-val">' + money(price) + '</span>' +
				'</div>' +
			'</label>' +
			renderPkgItems(pkg, checked) +
		'</div>';
	}

	function getPackageSelectionData(pkg, row) {
		var comps = (pkg && pkg.components) ? pkg.components : [];
		if (!comps.length || !row) {
			return {
				selected: comps.slice(),
				removed: [],
				price: pkgDisplayPrice(pkg),
				allChecked: true
			};
		}
		var itemCbs = row.querySelectorAll('.posb-pkg-item-check');
		if (!itemCbs.length) {
			return {
				selected: comps.slice(),
				removed: [],
				price: pkgDisplayPrice(pkg),
				allChecked: true
			};
		}
		var selected = [];
		var removed = [];
		var selSum = 0;
		itemCbs.forEach(function (icb) {
			var cidx = parseInt(icb.getAttribute('data-comp-idx'), 10);
			var c = comps[cidx];
			if (!c) return;
			var li = icb.closest('.posb-pkg-item');
			if (li) li.classList.toggle('is-unchecked', !icb.checked);
			if (icb.checked) {
				selected.push(Object.assign({}, c, { _orig_idx: cidx }));
				selSum += (Number(c.unit_price) || 0) * Math.max(1, Number(c.quantity) || 1);
			} else {
				removed.push(c);
			}
		});
		var allChecked = (removed.length === 0);
		var price = allChecked ? pkgDisplayPrice(pkg) : selSum;
		return {
			selected: selected,
			removed: removed,
			price: price,
			allChecked: allChecked
		};
	}

	function syncBooksetSelectionUI() {
		var box = document.getElementById('posBooksetDetail');
		var detail = box && box._detail;
		if (!detail) return;
		var map = {};
		(detail.packages || []).forEach(function (p) { map[p.id] = p; });
		var requiredMo = parseInt(detail.mandatory_packages, 10) || 0;
		var selectedMo = 0;
		var total = 0;
		var removedItems = [];
		var removedTotal = 0;
		box.querySelectorAll('.posb-pkg-check').forEach(function (cb) {
			var row = cb.closest('[data-pkg-row]');
			var pkg = map[parseInt(cb.getAttribute('data-pkg-id'), 10)];
			var pkgType = (cb.getAttribute('data-pkg-type') || 'mandatory').toLowerCase();
			if (row) row.classList.toggle('is-checked', !!cb.checked);
			if (pkg && row) {
				var selInfo = getPackageSelectionData(pkg, row);
				var priceEl = row.querySelector('.posb-pkg-price-val');
				if (priceEl) {
					priceEl.textContent = money(cb.checked ? selInfo.price : pkgDisplayPrice(pkg));
				}
				if (pkgType !== 'optional') {
					if (!cb.checked) {
						var pkgComps = (pkg.components && pkg.components.length) ? pkg.components : [];
						if (pkgComps.length) {
							pkgComps.forEach(function (rc) {
								var rQty = Math.max(1, Number(rc.quantity) || 1);
								var rUnit = Number(rc.unit_price) || 0;
								var rLine = rUnit * rQty;
								removedTotal += rLine;
								removedItems.push({ comp: rc, qty: rQty, unit: rUnit, line: rLine });
							});
						} else {
							var pPrice = pkgDisplayPrice(pkg);
							removedTotal += pPrice;
							removedItems.push({ comp: { display_name: pkg.package_name + ' (entire package)' }, qty: 1, unit: pPrice, line: pPrice });
						}
					} else if (selInfo.removed.length) {
						selInfo.removed.forEach(function (rc) {
							var rQty = Math.max(1, Number(rc.quantity) || 1);
							var rUnit = Number(rc.unit_price) || 0;
							var rLine = rUnit * rQty;
							removedTotal += rLine;
							removedItems.push({ comp: rc, qty: rQty, unit: rUnit, line: rLine });
						});
					}
				}
			}
			if (cb.checked) {
				total += 1;
				if (pkgType === 'mandatory+optional') selectedMo += 1;
			}
		});
		var rule = box.querySelector('#posBooksetRule');
		var btn = box.querySelector('#posBooksetAddSelected');
		var totalEl = box.querySelector('#posBooksetSelTotal');
		var countEl = box.querySelector('#posBooksetSelCount');
		var remNote = box.querySelector('#posBooksetRemovedNote');
		if (totalEl) totalEl.textContent = money(getBooksetSelectionTotal());
		if (countEl) countEl.textContent = total + ' selected';
		if (remNote) {
			if (removedItems.length) {
				remNote.style.display = '';
				var remItemsHtml = '<ul class="posb-pkg-items">';
				removedItems.forEach(function (ri, idx) {
					var c = ri.comp || {};
					var nm = c.display_name || c.product_name || ('Item #' + (c.legacy_product_id || c.id || ''));
					var hasStock = c.qty_available !== null && c.qty_available !== undefined && c.qty_available !== '';
					var stock = hasStock ? Number(c.qty_available) : NaN;
					var stockCls = ' is-na';
					var stockLabel = 'Stock n/a';
					if (hasStock && !isNaN(stock)) {
						if (stock < ri.qty || stock <= 0) {
							stockCls = ' is-out';
							stockLabel = 'Out of stock';
						} else if (stock <= 5) {
							stockCls = ' is-low';
							stockLabel = stock + ' in stock';
						} else {
							stockCls = '';
							stockLabel = stock + ' in stock';
						}
					}
					var subBits = ['<span class="posb-pkg-item-stock' + stockCls + '">' + stockLabel + '</span>'];
					if (ri.qty > 1) subBits.push('<span class="posb-pkg-item-qty">Qty ' + ri.qty + '</span>');
					if (ri.qty > 1 && ri.unit > 0) subBits.push('<span>' + money(ri.unit) + ' each</span>');
					remItemsHtml += '<li class="posb-pkg-item">' +
						'<div class="posb-pkg-item-main" style="flex:1 1 auto;">' +
							'<span class="posb-pkg-item-idx">' + (idx + 1) + '</span>' +
							'<div class="posb-pkg-item-copy">' +
								'<span class="posb-pkg-item-name" title="' + escapeHtml(nm) + '">' + escapeHtml(nm) + '</span>' +
								'<div class="posb-pkg-item-sub">' + subBits.join('') + '</div>' +
							'</div>' +
						'</div>' +
						'<span class="posb-pkg-item-price">' + money(ri.line) + '</span>' +
					'</li>';
				});
				remItemsHtml += '</ul>';
				var bsLeftNoteKey = String((detail && detail.id) ? detail.id : '');
				var bsLeftNoteVal = unselectedBooksetNotes[bsLeftNoteKey] || '';
				remNote.innerHTML =
					'<div class="posb-bs-section">Unselected</div>' +
					'<div class="posb-pkg">' +
						'<div class="posb-pkg-top">' +
							'<div class="posb-pkg-main">' +
								'<div class="min-w-0">' +
									'<div class="posb-pkg-name">Unselected</div>' +
									'<div class="posb-pkg-meta">' + removedItems.length + ' item' + (removedItems.length === 1 ? '' : 's') + '</div>' +
								'</div>' +
							'</div>' +
							'<div class="posb-pkg-price">' +
								'<span class="posb-pkg-price-val" style="color:#dc2626;">-' + money(removedTotal) + '</span>' +
							'</div>' +
						'</div>' +
						remItemsHtml +
						'<div style="padding:6px 12px 10px 12px;">' +
							'<input type="text" class="form-control form-control-sm" data-unselected-note-bs="' + escapeHtml(bsLeftNoteKey) + '" value="' + escapeHtml(bsLeftNoteVal) + '" placeholder="Add note for unselected items (optional)...">' +
						'</div>' +
					'</div>';
			} else {
				remNote.style.display = 'none';
				remNote.innerHTML = '';
			}
		}
		var dlNote = box.querySelector('#posBooksetDeliverLaterNote');
		if (dlNote) {
			var dlItems = [];
			var dlTotal = 0;
			box.querySelectorAll('.posb-pkg-check').forEach(function (pkgCb) {
				var row = pkgCb.closest('[data-pkg-row]');
				if (!row) return;
				var pid = String(pkgCb.getAttribute('data-pkg-id') || '');
				var pkgNameEl = row.querySelector('.posb-pkg-name');
				var pkgName = pkgNameEl ? pkgNameEl.textContent.trim() : '';
				row.querySelectorAll('.posb-pkg-item-check:checked').forEach(function (icb) {
					var cidx = String(icb.getAttribute('data-comp-idx') || '');
					var dlKey = pid + ':' + cidx;
					if (!deliverLaterItemsMap[dlKey]) return;
					var li = icb.closest('.posb-pkg-item');
					var nmEl = li ? li.querySelector('.posb-pkg-item-name') : null;
					var prEl = li ? li.querySelector('.posb-pkg-item-price') : null;
					var nm = nmEl ? nmEl.textContent.trim() : 'Item';
					var prText = prEl ? prEl.textContent.trim() : '';
					var prNum = parseFloat(prText.replace(/[^0-9.]/g, '')) || 0;
					dlTotal += prNum;
					dlItems.push({ key: dlKey, name: nm, pkg: pkgName, priceText: prText });
				});
			});
			if (dlItems.length) {
				dlNote.style.display = '';
				var dlListHtml = '<ul class="posb-pkg-items">';
				dlItems.forEach(function (di, idx) {
					var itemNoteVal = deliverLaterBooksetNotes[di.key] || '';
					dlListHtml += '<li class="posb-pkg-item" style="flex-wrap:wrap;row-gap:6px;">' +
						'<div class="posb-pkg-item-main" style="flex:1 1 auto;">' +
							'<span class="posb-pkg-item-idx">' + (idx + 1) + '</span>' +
							'<div class="posb-pkg-item-copy">' +
								'<span class="posb-pkg-item-name">' + escapeHtml(di.name) + '</span>' +
								(di.pkg ? '<div class="posb-pkg-item-sub"><span>from ' + escapeHtml(di.pkg) + '</span></div>' : '') +
							'</div>' +
						'</div>' +
						'<span class="posb-pkg-item-price">' + escapeHtml(di.priceText) + '</span>' +
						'<div style="flex:0 0 100%;padding-left:28px;">' +
							'<input type="text" class="form-control form-control-sm" data-deliver-later-note-bs="' + escapeHtml(di.key) + '" data-deliver-later-item-name="' + escapeHtml(di.name) + '" value="' + escapeHtml(itemNoteVal) + '" placeholder="Note for ' + escapeHtml(di.name) + ' (optional)...">' +
						'</div>' +
					'</li>';
				});
				dlListHtml += '</ul>';
				dlNote.innerHTML =
					'<div class="posb-bs-section">Deliver Later (Included in Total)</div>' +
					'<div class="posb-pkg">' +
						'<div class="posb-pkg-top">' +
							'<div class="posb-pkg-main">' +
								'<div class="min-w-0">' +
									'<div class="posb-pkg-name">Deliver Later</div>' +
									'<div class="posb-pkg-meta">' + dlItems.length + ' item' + (dlItems.length === 1 ? '' : 's') + ' · Paid now, deliver later</div>' +
								'</div>' +
							'</div>' +
							'<div class="posb-pkg-price">' +
								'<span class="posb-pkg-price-val">' + money(dlTotal) + '</span>' +
							'</div>' +
						'</div>' +
						dlListHtml +
					'</div>';
			} else {
				dlNote.style.display = 'none';
				dlNote.innerHTML = '';
			}
		}
		if (rule) {
			if (requiredMo > 0) {
				var ok = selectedMo === requiredMo;
				rule.className = 'posb-bs-rule is-visible ' + (ok ? 'ok' : (selectedMo > requiredMo ? 'err' : ''));
				rule.textContent = ok
					? ('Selected ' + selectedMo + ' of ' + requiredMo + ' required choices')
					: ('Choose exactly ' + requiredMo + ' package' + (requiredMo === 1 ? '' : 's') + ' from this group');
			} else {
				rule.className = 'posb-bs-rule';
				rule.textContent = '';
			}
		}
		if (btn) {
			btn.disabled = total <= 0;
		}
		var qtyWrap = box.querySelector('#posBooksetQtyWrap');
		var qtyVal = box.querySelector('#posBooksetQtyVal');
		var addLabel = box.querySelector('#posBooksetAddLabel');
		var bsInCartQty = 0;
		if (detail && detail.id) {
			cart.forEach(function (cl) {
				if (cl && cl.line_type === 'bookset_package' && Number(cl.bookset_id) === Number(detail.id)) {
					bsInCartQty = Math.max(bsInCartQty, Number(cl.qty) || 1);
				}
			});
		}
		if (qtyWrap && qtyVal) {
			if (bsInCartQty > 0) {
				qtyWrap.style.display = 'flex';
				qtyVal.textContent = String(bsInCartQty);
			} else {
				qtyWrap.style.display = 'none';
			}
		}
		if (addLabel) {
			addLabel.textContent = bsInCartQty > 0 ? 'Add +1 more' : 'Add to cart';
		}
	}

	function getBooksetSelectionTotal() {
		var box = document.getElementById('posBooksetDetail');
		var detail = box && box._detail;
		if (!detail) return 0;
		var map = {};
		(detail.packages || []).forEach(function (p) { map[p.id] = p; });
		var total = 0;
		box.querySelectorAll('.posb-pkg-check:checked').forEach(function (cb) {
			var pkg = map[parseInt(cb.getAttribute('data-pkg-id'), 10)];
			var row = cb.closest('[data-pkg-row]');
			if (pkg) total += getPackageSelectionData(pkg, row).price;
		});
		return total;
	}

	function addBooksetSelectionToCart() {
		var box = document.getElementById('posBooksetDetail');
		var detail = box && box._detail;
		if (!detail) return;
		var selected = [];
		var map = {};
		(detail.packages || []).forEach(function (p) { map[p.id] = p; });
		box.querySelectorAll('.posb-pkg-check:checked').forEach(function (cb) {
			var pkg = map[parseInt(cb.getAttribute('data-pkg-id'), 10)];
			var row = cb.closest('[data-pkg-row]');
			if (!pkg) return;
			var selInfo = getPackageSelectionData(pkg, row);
			if ((pkg.components || []).length > 0 && !selInfo.selected.length) return;
			selected.push({ pkg: pkg, selInfo: selInfo });
		});
		if (!selected.length) {
			setMsg('Select at least one package or item.', false);
			return;
		}
		var selectedIds = {};
		var selectedMoCount = 0;
		selected.forEach(function (entry) {
			selectedIds[entry.pkg.id] = true;
			if (String(entry.pkg.is_it || '').toLowerCase() === 'mandatory+optional') {
				selectedMoCount += 1;
			}
		});
		var requiredMo = parseInt(detail.mandatory_packages, 10) || 0;
		var bsKey = String(detail.id || '');
		if (bsKey) {
			if (!removedBooksetPackages[bsKey]) removedBooksetPackages[bsKey] = [];
			(detail.packages || []).forEach(function (pkg) {
				if (selectedIds[pkg.id]) return;
				var pType = String(pkg.is_it || 'mandatory').toLowerCase();
				var shouldTrack = (pType === 'mandatory') || (pType === 'mandatory+optional' && requiredMo > 0 && selectedMoCount === 0);
				if (!shouldTrack) return;
				var exists = removedBooksetPackages[bsKey].some(function (rp) {
					return (pkg.id && rp.package_id === pkg.id) || rp.name === pkg.package_name;
				});
				if (!exists) {
					removedBooksetPackages[bsKey].push({
						package_id: pkg.id,
						name: pkg.package_name,
						pkg_is_it: pType,
						unit_price: pkgDisplayPrice(pkg)
					});
				}
			});
		}
		selected.forEach(function (entry) {
			var pkg = entry.pkg;
			var selInfo = entry.selInfo;
			var isOptional = String(pkg.is_it || 'mandatory').toLowerCase() === 'optional';
			var selComps = selInfo.selected || [];
			var remComps = isOptional ? [] : (selInfo.removed || []);
			addToCart({
				line_type: 'bookset_package',
				bookset_id: detail.id,
				package_id: pkg.id,
				bookset_name: detail.bookset_name || ('Bookset #' + detail.id),
				package_name: pkg.package_name,
				pkg_is_it: pkg.is_it || 'mandatory',
				name: (detail.bookset_name || 'Bookset') + ' — ' + pkg.package_name,
				meta: 'bookset · ' + pkgTypeLabel(pkg.is_it),
				qty: 1,
				unit_price: selInfo.price,
				discount: 0,
				gst: Number(pkg.gst) || 0,
				components: selComps,
				removed_components: remComps,
				makeable_qty: computeMakeableQty(selComps)
			});
		});
		setMsg('Added ' + selected.length + ' package' + (selected.length === 1 ? '' : 's') + ' to cart.', true);
	}

	function loadBooksetDetail(id) {
		var box = document.getElementById('posBooksetDetail');
		var title = document.getElementById('posBooksetDetailTitle');
		box.innerHTML = '<div class="posb-empty compact"><small class="text-muted">Loading packages…</small></div>';
		fetch(urls.booksetDetail + id + '?location_id=' + locId())
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (!res || res.status !== 'success') {
					box.innerHTML = '<div class="posb-empty compact"><small class="text-danger">Failed to load bookset</small></div>';
					return;
				}
				var it = res.item;
				var pkgs = it.packages || [];
				var hint = document.getElementById('posBooksetDetailHint');
				if (title) title.textContent = it.bookset_name || 'Packages';
				var mandatory = [];
				var optional = [];
				var mandOpt = [];
				pkgs.forEach(function (pkg) {
					var t = pkg.is_it || 'mandatory';
					if (t === 'optional') optional.push(pkg);
					else if (t === 'mandatory+optional') mandOpt.push(pkg);
					else mandatory.push(pkg);
				});
				var requiredMo = parseInt(it.mandatory_packages, 10) || 0;
				if (!mandOpt.length) requiredMo = 0;
				it.mandatory_packages = requiredMo;
				if (hint) {
					var bits = [pkgs.length + ' package' + (pkgs.length === 1 ? '' : 's')];
					if (mandatory.length) bits.push(mandatory.length + ' included');
					if (mandOpt.length) bits.push('choose ' + requiredMo);
					if (optional.length) bits.push(optional.length + ' optional');
					var mq = (it.makeable_qty !== null && it.makeable_qty !== undefined) ? it.makeable_qty : null;
					if (mq !== null) {
						bits.push(mq <= 0 ? 'out of stock' : ('can make ~' + mq));
					}
					hint.textContent = bits.join(' · ');
					hint.setAttribute('data-makeable', mq === null ? '' : String(mq));
				}
				var step2Bar = document.querySelector('.posb-bs-step2-bar');
				if (step2Bar) {
					var existingBadge = step2Bar.querySelector('.posb-bs-makeable');
					if (existingBadge) existingBadge.remove();
					var mqBar = (it.makeable_qty !== null && it.makeable_qty !== undefined) ? it.makeable_qty : null;
					if (mqBar !== null) {
						var badgeWrap = document.createElement('div');
						badgeWrap.className = 'posb-bs-makeable';
						badgeWrap.innerHTML = makeableBadge(mqBar);
						step2Bar.appendChild(badgeWrap);
					}
				}

				showBooksetStep(2);
				if (!pkgs.length) {
					box.innerHTML = '<div class="posb-empty compact"><small class="text-muted">No packages</small></div>';
					box._detail = it;
					return;
				}

				var html = '';
				html += '<div class="posb-bs-rule" id="posBooksetRule"></div>';
				html += '<div class="posb-bs-pkg-scroll">';

				if (mandatory.length) {
					html += '<div class="posb-bs-section">Included</div>';
					mandatory.forEach(function (pkg) {
						html += renderPkgRow(pkg, { locked: false, checked: true });
					});
				}
				if (mandOpt.length) {
					html += '<div class="posb-bs-section">Choose ' + requiredMo + ' of ' + mandOpt.length + '</div>';
					mandOpt.forEach(function (pkg) {
						html += renderPkgRow(pkg, { locked: false, checked: false });
					});
				}
				if (optional.length) {
					html += '<div class="posb-bs-section">Optional</div>';
					optional.forEach(function (pkg) {
						html += renderPkgRow(pkg, { locked: false, checked: false });
					});
				}
				html += '<div id="posBooksetDeliverLaterNote" style="display:none;"></div>';
				html += '<div id="posBooksetRemovedNote" style="display:none;"></div>';
				html += '</div>';

				html += '<div class="posb-bs-add-wrap" style="display:flex;align-items:center;gap:8px;">' +
					'<div id="posBooksetQtyWrap" style="display:none;align-items:center;gap:4px;background:#f1f5f9;border:1px solid #cbd5e1;border-radius:8px;padding:4px 6px;flex-shrink:0;">' +
						'<button type="button" class="btn btn-sm btn-light" id="posBooksetQtyDec" style="padding:2px 8px;font-weight:700;" title="Decrease quantity">−</button>' +
						'<span id="posBooksetQtyVal" style="min-width:24px;text-align:center;font-weight:700;font-size:13px;">1</span>' +
						'<button type="button" class="btn btn-sm btn-light" id="posBooksetQtyInc" style="padding:2px 8px;font-weight:700;" title="Increase quantity">+</button>' +
					'</div>' +
					'<button type="button" class="posb-bs-add-selected" id="posBooksetAddSelected" style="flex:1 1 auto;">' +
						'<span><span id="posBooksetAddLabel">Add to cart</span> · <span id="posBooksetSelCount">0 selected</span></span>' +
						'<strong id="posBooksetSelTotal">₹0.00</strong>' +
					'</button></div>';

				box.innerHTML = html;
				box._detail = it;
				// In Edit Order mode, reflect the existing order's selected/unselected packages & items on the left
				if (isEditMode() && editOriginalCart.length) {
					var origForBs = editOriginalCart.filter(function (ol) {
						return ol && ol.line_type === 'bookset_package' && Number(ol.bookset_id) === Number(it.id);
					});
					if (origForBs.length) {
						var origByPkgId = {};
						origForBs.forEach(function (ol) {
							if (ol.package_id) origByPkgId[Number(ol.package_id)] = ol;
						});
						box.querySelectorAll('.posb-pkg-check').forEach(function (cb) {
							var pid = parseInt(cb.getAttribute('data-pkg-id'), 10) || 0;
							var row = cb.closest('[data-pkg-row]');
							var origLine = origByPkgId[pid] || null;
							if (!origLine) {
								cb.checked = false;
								if (row) {
									row.querySelectorAll('.posb-pkg-item-check').forEach(function (icb) {
										icb.checked = false;
										var li = icb.closest('.posb-pkg-item');
										if (li) li.classList.add('is-unchecked');
									});
								}
							} else {
								cb.checked = true;
								var remSet = {};
								(origLine.removed_components || []).forEach(function (rc) {
									var rnm = String(rc.display_name || rc.product_name || rc.name || '').trim().toLowerCase();
									if (rnm) remSet[rnm] = true;
								});
								if (row && Object.keys(remSet).length) {
									row.querySelectorAll('.posb-pkg-item-check').forEach(function (icb) {
										var li = icb.closest('.posb-pkg-item');
										var nmEl = li ? li.querySelector('.posb-pkg-item-name') : null;
										var nmTxt = nmEl ? String(nmEl.textContent || '').trim().toLowerCase() : '';
										if (nmTxt && remSet[nmTxt]) {
											icb.checked = false;
											if (li) li.classList.add('is-unchecked');
										}
									});
								}
							}
						});
					}
				}
				syncBooksetSelectionUI();
			});
	}

	function componentsFromBooksetJson(it) {
		var raw = it && (it.bookset_packages_json || it.bookset_packages);
		if (!raw) return { bookset_name: '', package_name: '', components: [] };
		var parsed = raw;
		if (typeof raw === 'string') {
			try { parsed = JSON.parse(raw); } catch (e) { return { bookset_name: '', package_name: '', components: [] }; }
		}
		if (!parsed || typeof parsed !== 'object') return { bookset_name: '', package_name: '', components: [] };
		var booksetName = parsed.bookset_name || '';
		var packageName = '';
		var pkgIsIt = 'mandatory';
		var comps = [];
		var removedComps = [];
		var pkgs = parsed.packages || [];
		if (pkgs.length) {
			var pkg = pkgs[0] || {};
			packageName = pkg.package_name || '';
			if (pkg.is_it) pkgIsIt = String(pkg.is_it).toLowerCase();
			(pkg.products || []).forEach(function (p) {
				comps.push({
					id: parseInt(p.id, 10) || 0,
					display_name: p.display_name || p.product_name || p.name || 'Item',
					product_name: p.product_name || p.display_name || '',
					quantity: parseInt(p.quantity, 10) || 1,
					unit_price: parseFloat(p.unit_price) || 0,
					product_id: parseInt(p.product_id, 10) || 0,
					erp_product_id: parseInt(p.erp_product_id, 10) || 0,
					legacy_product_id: parseInt(p.product_id, 10) || 0,
					qty_available: (p.qty_available !== undefined && p.qty_available !== null && p.qty_available !== '') ? Number(p.qty_available) : null
				});
			});
			if (pkgIsIt !== 'optional' && Array.isArray(pkg.removed_products)) {
				pkg.removed_products.forEach(function (rp) {
					removedComps.push({
						display_name: rp.display_name || rp.product_name || rp.name || 'Item',
						product_name: rp.product_name || rp.display_name || '',
						quantity: parseInt(rp.quantity, 10) || 1,
						unit_price: parseFloat(rp.unit_price) || 0,
						product_id: parseInt(rp.product_id, 10) || 0
					});
				});
			}
		}
		var booksetId = parseInt(parsed.bookset_id || parsed.id || 0, 10) || 0;
		return { bookset_id: booksetId, bookset_name: booksetName, package_name: packageName, pkg_is_it: pkgIsIt, components: comps, removed_components: removedComps };
	}

	function mapPendingItemsToCart(items, booksetProducts, opts) {
		opts = opts || {};
		var lockLines = (opts.locked !== false);
		var bpRows = booksetProducts || [];
		var byItemId = {};
		var byPkgId = {};
		bpRows.forEach(function (bp) {
			if (!bp) return;
			var oid = parseInt(bp.order_item_id, 10) || 0;
			var pid = parseInt(bp.package_id, 10) || 0;
			var comp = {
				display_name: bp.product_name || bp.display_name || 'Item',
				product_name: bp.product_name || '',
				quantity: parseInt(bp.quantity, 10) || 1,
				unit_price: parseFloat(bp.unit_price) || 0,
				product_id: parseInt(bp.product_id, 10) || 0,
				erp_product_id: parseInt(bp.erp_product_id, 10) || 0,
				legacy_product_id: parseInt(bp.product_id, 10) || 0,
				qty_available: (bp.qty_available !== undefined && bp.qty_available !== null && bp.qty_available !== '') ? Number(bp.qty_available) : null
			};
			if (oid > 0) {
				if (!byItemId[oid]) byItemId[oid] = [];
				byItemId[oid].push(comp);
			}
			if (pid > 0) {
				if (!byPkgId[pid]) byPkgId[pid] = [];
				byPkgId[pid].push(comp);
			}
		});
		var next = [];
		(items || []).forEach(function (it) {
			if (!it) return;
			var orderType = String(it.order_type || it.category || '').toLowerCase();
			var isBookset = orderType === 'bookset' || !!it.package_id || String(it.product_sku || '').indexOf('BOOKSET-') === 0;
			var qty = parseInt(it.product_qty, 10) || parseInt(it.qty, 10) || 1;
			var unit = parseFloat(it.product_price != null ? it.product_price : it.unit_price) || 0;
			var disc = parseFloat(it.discount_amt != null ? it.discount_amt : it.discount) || 0;
			var name = it.product_title || it.name || it.product_name || 'Item';
			var gst = parseFloat(it.product_gst != null ? it.product_gst : it.gst) || 0;
			if (isBookset) {
				var fromJson = componentsFromBooksetJson(it);
				var itemId = parseInt(it.id, 10) || 0;
				var packageId = parseInt(it.package_id, 10) || 0;
				var comps = (itemId && byItemId[itemId]) ? byItemId[itemId]
					: (packageId && byPkgId[packageId] ? byPkgId[packageId] : (fromJson.components || []));
				var packageName = fromJson.package_name || it.package_name || '';
				if (!packageName && name.indexOf('—') >= 0) {
					packageName = name.split('—').slice(1).join('—').trim();
				}
				if (!packageName) packageName = name;
				var booksetName = fromJson.bookset_name || it.bookset_name || '';
				if (!booksetName && name.indexOf('—') >= 0) {
					booksetName = name.split('—')[0].trim();
				}
				if (!booksetName) booksetName = 'Bookset';
				next.push({
					line_type: 'bookset_package',
					bookset_id: parseInt(it.bookset_id, 10) || parseInt(fromJson.bookset_id, 10) || parseInt(it.product_id, 10) || 0,
					package_id: packageId,
					bookset_name: booksetName,
					package_name: packageName,
					pkg_is_it: fromJson.pkg_is_it || 'mandatory',
					name: name,
					qty: qty,
					unit_price: unit,
					discount: disc,
					gst: gst,
					components: comps,
					removed_components: fromJson.removed_components || [],
					meta: 'Bookset',
					locked: lockLines
				});
			} else {
				next.push({
					line_type: 'product',
					product_id: parseInt(it.erp_product_id, 10) || parseInt(it.product_id, 10) || 0,
					name: name,
					qty: qty,
					unit_price: unit,
					discount: disc,
					gst: gst,
					qty_available: (it.qty_available !== undefined && it.qty_available !== null && it.qty_available !== '') ? Number(it.qty_available) : null,
					stock_by_location: Array.isArray(it.stock_by_location) ? it.stock_by_location : null,
					meta: orderType || 'Product',
					locked: lockLines
				});
			}
		});
		return next;
	}

	function openCatalogForOrderCart(sourceCart) {
		var list = Array.isArray(sourceCart) ? sourceCart : cart;
		var firstBooksetId = 0;
		for (var i = 0; i < list.length; i++) {
			if (list[i] && list[i].bookset_id && parseInt(list[i].bookset_id, 10) > 0) {
				firstBooksetId = parseInt(list[i].bookset_id, 10);
				break;
			}
		}
		if (firstBooksetId > 0) {
			var bsTab = document.querySelector('#posCatalogPanel [data-pos-tab="booksets"]');
			if (bsTab && !bsTab.classList.contains('active')) bsTab.click();
			showBooksetStep(2);
			loadBooksetDetail(firstBooksetId);
		} else if (list.length > 0) {
			var prodTab = document.querySelector('#posCatalogPanel [data-pos-tab="products"]');
			if (prodTab && !prodTab.classList.contains('active')) prodTab.click();
		}
	}

	function applyCollectOrder(data) {
		collectOrder = data || null;
		if (!collectOrder || !collectOrder.order) {
			setMsg('Could not load order for payment.', false);
			return;
		}
		var order = collectOrder.order;
		cart = mapPendingItemsToCart(collectOrder.items || [], collectOrder.bookset_products || []);
		saleRef = String(order.order_unique_id || saleRef);

		var discAmt = parseFloat(order.discount_amt) || 0;
		var discEl = document.getElementById('posDiscount');
		var discPctEl = document.getElementById('posDiscountPct');
		var discTypeEl = document.getElementById('posDiscountType');
		if (discEl) discEl.value = discAmt > 0 ? String(discAmt) : '';
		if (discPctEl) discPctEl.value = '';
		if (discTypeEl) discTypeEl.value = 'amount';

		var phone = String(order.user_phone || order.user_mobile || order.customer_phone || order.mobile_no || '').replace(/\D+/g, '');
		if (phone.length > 10) phone = phone.slice(-10);
		var name = String(order.user_name || order.customer_name || order.name || '').trim();
		document.getElementById('posCustomerPhone').value = phone;
		document.getElementById('posCustomerName').value = name;
		var cuid = document.getElementById('posCustomerUserId');
		if (cuid) cuid.value = String(parseInt(order.user_id, 10) || 0);

		var stu = collectOrder.student || {};
		var stuFirst = String(stu.f_name || '').trim();
		var stuLast = String(stu.s_name || '').trim();
		if (stuFirst && !stuLast && /\s+/.test(stuFirst)) {
			var stuParts = stuFirst.split(/\s+/);
			stuFirst = stuParts.shift() || '';
			stuLast = stuParts.join(' ');
		}
		document.getElementById('posStuFirst').value = stuFirst;
		document.getElementById('posStuLast').value = stuLast;
		document.getElementById('posStuDob').value = stu.dob || '';
		document.getElementById('posStuRoll').value = stu.roll_no || '';

		var deliver = collectOrder.delivery_mode || 'store';
		document.getElementById('posSaleMode').value = 'order_pay';
		document.querySelectorAll('#posSaleModeChips .posb-mode-btn').forEach(function (b) {
			b.classList.toggle('active', b.getAttribute('data-mode') === 'order_pay');
		});
		setDeliverMode(deliver);

		var addr = collectOrder.address || null;
		if (addr) {
			document.getElementById('posShipName').value = addr.name || name || '';
			document.getElementById('posShipMobile').value = addr.mobile_no || phone || '';
			document.getElementById('posShipPincode').value = addr.pincode || '';
			document.getElementById('posShipAddressLine').value = addr.address || '';
			document.getElementById('posShipLandmark').value = addr.landmark || '';
			document.getElementById('posShipAltMobile').value = addr.alter_mobile_no || '';
			fillStatesSelect();
			var stateSel = document.getElementById('posShipState');
			if (stateSel && addr.state) {
				for (var si = 0; si < stateSel.options.length; si++) {
					if ((stateSel.options[si].value || '').toLowerCase() === String(addr.state).toLowerCase()) {
						stateSel.selectedIndex = si;
						break;
					}
				}
				loadCitiesForState({ preferCity: addr.city || '' });
			}
		}

		document.getElementById('posPayChannel').value = 'mark';
		document.querySelectorAll('#posPayChannelChips .posb-pay-channel-btn').forEach(function (b) {
			b.classList.toggle('active', b.getAttribute('data-pay-channel') === 'mark');
		});
		document.querySelectorAll('#posPayChips .posb-pay-btn').forEach(function (b) {
			b.classList.toggle('active', b.getAttribute('data-pay') === 'cash');
		});
		var paySel = document.getElementById('posPayment');
		if (paySel) paySel.value = 'cash';
		syncPayChannelUI();

		var payable = Math.round(parseFloat(order.payable_amt) || 0);
		var amtEl = document.getElementById('posPayAmtReceived');
		if (amtEl) amtEl.value = payable > 0 ? String(payable) : '';

		var locFromOrder = parseInt(order.location_id || order.warehouse_id || 0, 10) || 0;
		if (locFromOrder > 0) {
			var locEl = document.getElementById('posLocation');
			if (locEl && locEl.querySelector('option[value="' + String(locFromOrder) + '"]')) {
				locEl.value = String(locFromOrder);
				if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
					window.jQuery(locEl).trigger('change.select2');
				}
			}
		}

		renderCart();
		setCheckoutStep(paneKindToStep('payment'), { pane: 'payment' });
		setMsg('Mark payment for <strong>' + escapeHtml(order.order_unique_id) + '</strong> (Pay now · Deliver later). Use <strong>Edit Order</strong> if you want to modify items.', true);
	}

	function bootCollectFromUrl() {
		var ref = collectRefFromUrl();
		if (!ref) return;
		setMsg('Loading order ' + escapeHtml(ref) + ' for payment…', true);
		fetch(urls.pendingOrder + '?order=' + encodeURIComponent(ref) + '&location_id=' + encodeURIComponent(locId()), {
			headers: { 'Accept': 'application/json' }
		})
			.then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
			.then(function (res) {
				if (!res.body || res.body.status !== 'success') {
					collectOrder = null;
					setMsg((res.body && res.body.message) ? res.body.message : 'Could not load order for payment.', false);
					return;
				}
				applyCollectOrder(res.body);
			})
			.catch(function () {
				collectOrder = null;
				setMsg('Network error loading order for payment.', false);
			});
	}

	function applyEditOrder(data) {
		editOrder = data || null;
		collectOrder = null;
		if (!editOrder || !editOrder.order) {
			setMsg('Could not load order for edit.', false);
			return;
		}
		var order = editOrder.order;
		editOriginalCart = mapPendingItemsToCart(editOrder.items || [], editOrder.bookset_products || [], { locked: false });
		// Pre-fill any saved Unselected note from order remark / payment_response
		var savedUnselectedNote = '';
		var noteSrcs = [];
		if (order.remark) noteSrcs.push(String(order.remark));
		if (order.payment_response) {
			try {
				var prObj = typeof order.payment_response === 'string' ? JSON.parse(order.payment_response) : order.payment_response;
				if (prObj && prObj.notes) noteSrcs.push(String(prObj.notes));
			} catch (e) {}
		}
		for (var nsi = 0; nsi < noteSrcs.length; nsi++) {
			var nm = noteSrcs[nsi].match(/Unselected note:\s*([^|·\n]+)/i);
			if (nm && nm[1]) {
				savedUnselectedNote = nm[1].trim();
				break;
			}
		}
		if (savedUnselectedNote) {
			editOriginalCart.forEach(function (ol) {
				if (ol && ol.bookset_id) {
					unselectedBooksetNotes[String(ol.bookset_id)] = savedUnselectedNote;
				}
			});
		}
		cart = [];
		saleRef = String(order.order_unique_id || saleRef);

		var discAmt = parseFloat(order.discount_amt) || 0;
		var discEl = document.getElementById('posDiscount');
		var discPctEl = document.getElementById('posDiscountPct');
		var discTypeEl = document.getElementById('posDiscountType');
		if (discEl) discEl.value = discAmt > 0 ? String(discAmt) : '';
		if (discPctEl) discPctEl.value = '';
		if (discTypeEl) discTypeEl.value = 'amount';

		var phone = String(order.user_phone || order.user_mobile || order.customer_phone || order.mobile_no || '').replace(/\D+/g, '');
		if (phone.length > 10) phone = phone.slice(-10);
		var name = String(order.user_name || order.customer_name || order.name || '').trim();
		document.getElementById('posCustomerPhone').value = phone;
		document.getElementById('posCustomerName').value = name;
		var cuid = document.getElementById('posCustomerUserId');
		if (cuid) cuid.value = String(parseInt(order.user_id, 10) || 0);
		setCustomerFieldsLocked(true);

		var stu = editOrder.student || {};
		var stuFirst = String(stu.f_name || '').trim();
		var stuLast = String(stu.s_name || '').trim();
		if (stuFirst && !stuLast && /\s+/.test(stuFirst)) {
			var stuParts = stuFirst.split(/\s+/);
			stuFirst = stuParts.shift() || '';
			stuLast = stuParts.join(' ');
		}
		document.getElementById('posStuFirst').value = stuFirst;
		document.getElementById('posStuLast').value = stuLast;
		document.getElementById('posStuDob').value = stu.dob || '';
		document.getElementById('posStuRoll').value = stu.roll_no || '';

		var deliver = editOrder.delivery_mode || 'store';
		var initialEditMode = (deliver === 'store') ? 'order_deliver_pay' : 'order_pay';
		document.getElementById('posSaleMode').value = initialEditMode;
		document.querySelectorAll('#posSaleModeChips .posb-mode-btn').forEach(function (b) {
			b.classList.toggle('active', b.getAttribute('data-mode') === initialEditMode);
		});
		setDeliverMode(deliver);

		var addr = editOrder.address || null;
		if (addr) {
			var shipAddrIdEl = document.getElementById('posShipAddressId');
			if (shipAddrIdEl && addr.id) shipAddrIdEl.value = String(parseInt(addr.id, 10) || 0);
			document.getElementById('posShipName').value = addr.name || name || '';
			document.getElementById('posShipMobile').value = addr.mobile_no || phone || '';
			document.getElementById('posShipPincode').value = addr.pincode || '';
			document.getElementById('posShipAddressLine').value = addr.address || '';
			document.getElementById('posShipLandmark').value = addr.landmark || '';
			document.getElementById('posShipAltMobile').value = addr.alter_mobile_no || '';
			fillStatesSelect();
			var stateSel = document.getElementById('posShipState');
			if (stateSel && addr.state) {
				for (var si = 0; si < stateSel.options.length; si++) {
					if ((stateSel.options[si].value || '').toLowerCase() === String(addr.state).toLowerCase()) {
						stateSel.selectedIndex = si;
						break;
					}
				}
				loadCitiesForState({ preferCity: addr.city || '' });
			}
		}

		document.getElementById('posPayChannel').value = 'mark';
		document.querySelectorAll('#posPayChannelChips .posb-pay-channel-btn').forEach(function (b) {
			b.classList.toggle('active', b.getAttribute('data-pay-channel') === 'mark');
		});
		var existingPayMethod = String(order.payment_method || '').toLowerCase().trim();
		var matchedPayMethod = 'cash';
		document.querySelectorAll('#posPayChips .posb-pay-btn').forEach(function (b) {
			if (b.getAttribute('data-pay') === existingPayMethod) matchedPayMethod = existingPayMethod;
		});
		document.querySelectorAll('#posPayChips .posb-pay-btn').forEach(function (b) {
			b.classList.toggle('active', b.getAttribute('data-pay') === matchedPayMethod);
		});
		var paySel = document.getElementById('posPayment');
		if (paySel) paySel.value = matchedPayMethod;
		var markRefund = document.getElementById('posEditMarkRefunded');
		if (markRefund) markRefund.checked = !!(editOrder.is_refund);

		var locFromOrder = parseInt(order.location_id || order.warehouse_id || 0, 10) || 0;
		if (locFromOrder > 0) {
			var locEl = document.getElementById('posLocation');
			if (locEl && locEl.querySelector('option[value="' + String(locFromOrder) + '"]')) {
				locEl.value = String(locFromOrder);
				if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
					window.jQuery(locEl).trigger('change.select2');
				}
			}
		}

		renderCart();
		syncEditPaymentPanel();
		setCheckoutStep(1, { pane: 'type' });
		openCatalogForOrderCart(editOriginalCart);
		setMsg('Editing order <strong>' + escapeHtml(order.order_unique_id) + '</strong> — add new items from the left, or click <strong>Continue without editing items</strong> to keep existing items.', true);
	}

	function bootEditFromUrl() {
		var ref = editRefFromUrl();
		if (!ref) return false;
		setMsg('Loading order ' + escapeHtml(ref) + ' for edit…', true);
		fetch(urls.editOrder + '?order=' + encodeURIComponent(ref) + '&location_id=' + encodeURIComponent(locId()), {
			headers: { 'Accept': 'application/json' }
		})
			.then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
			.then(function (res) {
				if (!res.body || res.body.status !== 'success') {
					editOrder = null;
					setMsg((res.body && res.body.message) ? res.body.message : 'Could not load order for edit.', false);
					return;
				}
				applyEditOrder(res.body);
			})
			.catch(function () {
				editOrder = null;
				setMsg('Network error loading order for edit.', false);
			});
		return true;
	}

	function submitUpdateOrder() {
		if (!isEditMode()) return;
		if (!cart.length) {
			setMsg('Cart is empty.', false);
			return;
		}
		if (locId() <= 0) {
			setMsg('Select a warehouse first.', false);
			return;
		}
		var deliverMode = (editOrder && editOrder.delivery_mode) ? editOrder.delivery_mode : (getDeliverMode() || 'store');
		if (deliverMode === 'home') {
			var addrErr = validateAddressForm();
			if (addrErr) {
				setMsg(addrErr, false);
				setCheckoutStep(paneKindToStep('address'), { pane: 'address' });
				return;
			}
		}
		var totals = computeCartTotals();
		var newTotal = totals.payable || 0;
		var paid = editAlreadyPaid();
		var delta = Math.round((newTotal - paid) * 100) / 100;
		var collectRemaining = delta > 0.009;
		if (collectRemaining) {
			var payGateErr = validatePayForm();
			if (payGateErr) {
				setMsg(payGateErr, false);
				setCheckoutStep(paneKindToStep('payment'), { pane: 'payment' });
				return;
			}
		}
		var paymentMethod = document.getElementById('posPayment').value || 'cash';
		var shipping = null;
		if (deliverMode === 'home') {
			shipping = {
				address_id: parseInt((document.getElementById('posShipAddressId') || {}).value, 10) || 0,
				name: (document.getElementById('posShipName').value || '').trim(),
				mobile_no: (document.getElementById('posShipMobile').value || '').trim(),
				pincode: (document.getElementById('posShipPincode').value || '').trim(),
				state: (document.getElementById('posShipState').value || '').trim(),
				city: (document.getElementById('posShipCity').value || '').trim(),
				address: (document.getElementById('posShipAddressLine').value || '').trim(),
				landmark: (document.getElementById('posShipLandmark').value || '').trim(),
				alter_mobile_no: (document.getElementById('posShipAltMobile').value || '').trim()
			};
		}
		var items = cart.map(function (l) {
			var row = {
				line_type: l.line_type,
				product_id: l.product_id || 0,
				bookset_id: l.bookset_id || 0,
				package_id: l.package_id || 0,
				name: l.name,
				qty: l.qty,
				unit_price: l.unit_price,
				discount: l.discount || 0
			};
			if (l.line_type === 'bookset_package' && Array.isArray(l.components) && l.components.length) {
				row.selected_component_ids = [];
				row.deliver_later_component_ids = [];
				l.components.forEach(function (c, cIdx) {
					if (c.id) row.selected_component_ids.push(String(c.id));
					if (c.legacy_product_id || c.product_id) row.selected_component_ids.push('lp:' + (c.legacy_product_id || c.product_id));
					if (c.erp_product_id) row.selected_component_ids.push('ep:' + c.erp_product_id);
					var dlKey1 = String(l.package_id || '') + ':' + String(c._orig_idx !== undefined ? c._orig_idx : cIdx);
					if (deliverLaterItemsMap[dlKey1]) {
						if (c.id) row.deliver_later_component_ids.push(String(c.id));
						if (c.legacy_product_id || c.product_id) row.deliver_later_component_ids.push('lp:' + (c.legacy_product_id || c.product_id));
						if (c.erp_product_id) row.deliver_later_component_ids.push('ep:' + c.erp_product_id);
					}
				});
			}
			return row;
		});
		var markRefunded = !!(document.getElementById('posEditMarkRefunded') && document.getElementById('posEditMarkRefunded').checked);
		var payload = {
			order_unique_id: editOrder.order.order_unique_id,
			order_id: editOrder.order.id,
			location_id: locId(),
			customer_name: (document.getElementById('posCustomerName').value || '').trim(),
			customer_phone: (document.getElementById('posCustomerPhone').value || '').trim(),
			student: {
				f_name: (document.getElementById('posStuFirst').value || '').trim(),
				s_name: (document.getElementById('posStuLast').value || '').trim(),
				dob: (document.getElementById('posStuDob').value || '').trim(),
				roll_no: (document.getElementById('posStuRoll').value || '').trim()
			},
			delivery_mode: deliverMode,
			delivery_charge: totals.shipping || 0,
			shipping: shipping,
			discount_type: (document.getElementById('posDiscountType') || {}).value || 'amount',
			discount_amt: parseFloat((document.getElementById('posDiscount') || {}).value) || 0,
			discount_value: parseFloat((document.getElementById('posDiscount') || {}).value) || 0,
			items: items,
			collect_remaining: collectRemaining ? 1 : 0,
			mark_refunded: markRefunded ? 1 : 0,
			payment_method: collectRemaining ? paymentMethod : '',
			payment_info: collectRemaining ? {
				channel: 'edit',
				tender: paymentMethod,
				amount_received: Math.round(delta),
				reference: '',
				notes: getUnselectedNotesText()
			} : (getUnselectedNotesText() ? { notes: getUnselectedNotesText() } : {})
		};
		var btn = document.getElementById('posCheckoutBtn');
		btn.disabled = true;
		setMsg('Saving order edits…', true);
		fetch(urls.updateOrder, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify(payload)
		})
			.then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
			.then(function (res) {
				btn.disabled = false;
				if (!res.body || res.body.status !== 'success') {
					setMsg((res.body && res.body.message) ? res.body.message : 'Failed to update order.', false);
					return;
				}
				var ouid = res.body.order_unique_id || editOrder.order.order_unique_id;
				var viewUrl = urls.ordersView + encodeURIComponent(ouid);
				var invoiceUrl = (res.body.invoice_url) ? res.body.invoice_url : (urls.downloadInvoice + encodeURIComponent(ouid));
				var extra = '';
				if (res.body.refund_amt > 0) {
					extra = res.body.is_refund
						? (' · Refund ₹' + Math.round(res.body.refund_amt) + ' marked')
						: (' · Refund due ₹' + Math.round(res.body.refund_amt));
				} else if (res.body.delta > 0) {
					extra = ' · Collected remaining';
				}
				var payOk = String(res.body.payment_status || '') === 'success' || !!res.body.invoice_url;
				setMsg('Order <strong>' + escapeHtml(ouid) + '</strong> updated' + extra +
					' · <a href="' + viewUrl + '">View order</a>' +
					(payOk ? (' ' + invoiceDownloadBtn(invoiceUrl)) : ''), true);
				editOrder = null;
				editOriginalCart = [];
				removedBooksetPackages = {};
				unselectedBooksetNotes = {};
				setCustomerFieldsLocked(false);
				promptAfterSaveOrder(ouid, viewUrl, invoiceUrl, payOk);
				try {
					var u = new URL(window.location.href);
					u.searchParams.delete('edit');
					window.history.replaceState({}, '', u.pathname + (u.search || '') + (u.hash || ''));
				} catch (e) { /* ignore */ }
				cart = [];
				saleRef = 'POSB' + Date.now() + Math.floor(Math.random() * 900 + 100);
				document.getElementById('posDiscount').value = '';
				var pctReset = document.getElementById('posDiscountPct');
				if (pctReset) pctReset.value = '';
				document.getElementById('posDiscountType').value = 'amount';
				document.getElementById('posCustomerName').value = '';
				document.getElementById('posCustomerPhone').value = '';
				var cuid2 = document.getElementById('posCustomerUserId');
				if (cuid2) cuid2.value = '0';
				document.getElementById('posSaleMode').value = '';
				document.querySelectorAll('#posSaleModeChips .posb-mode-btn').forEach(function (b) { b.classList.remove('active'); });
				['posStuFirst','posStuLast','posStuDob','posStuRoll','posShipName','posShipMobile','posShipPincode','posShipAddressLine','posShipLandmark','posShipAltMobile','posPayAmtReceived'].forEach(function (id) {
					var el = document.getElementById(id);
					if (el) el.value = '';
				});
				var markRefund2 = document.getElementById('posEditMarkRefunded');
				if (markRefund2) markRefund2.checked = false;
				syncEditPaymentPanel();
				setCheckoutStep(1);
				renderCart();
			})
			.catch(function () {
				btn.disabled = false;
				setMsg('Network error while updating order.', false);
			});
	}

	function promptDeliverAfterPayment(ouid, viewUrl, invoiceUrl) {
		var runDeliver = function () {
			var fd = new FormData();
			fd.append('order_unique_id', ouid);
			setMsg('Marking order <strong>' + escapeHtml(ouid) + '</strong> as delivered…', true);
			fetch(urls.markDelivered, { method: 'POST', body: fd })
				.then(function (r) { return r.json(); })
				.then(function (dRes) {
					if (dRes && String(dRes.status) === '200') {
						setMsg('Payment marked &amp; order <strong>' + escapeHtml(ouid) + '</strong> marked as <strong>Delivered</strong> · <a href="' + viewUrl + '">View order</a> ' + invoiceDownloadBtn(invoiceUrl), true);
					} else {
						setMsg('Payment marked for <strong>' + escapeHtml(ouid) + '</strong>, but delivery could not be marked: ' + escapeHtml((dRes && dRes.message) ? dRes.message : 'Please mark delivery from order page.') + ' · <a href="' + viewUrl + '">View order</a> ' + invoiceDownloadBtn(invoiceUrl), false);
					}
				})
				.catch(function () {
					setMsg('Payment marked for <strong>' + escapeHtml(ouid) + '</strong>, but network error occurred while marking delivery. · <a href="' + viewUrl + '">View order</a> ' + invoiceDownloadBtn(invoiceUrl), false);
				});
		};

		if (window.Swal && typeof window.Swal.fire === 'function') {
			window.Swal.fire({
				title: 'Mark Delivery Now?',
				html: 'Payment has been recorded for <strong>' + escapeHtml(ouid) + '</strong>.<br>Do you want to mark this order as <strong>Delivered</strong> too?',
				icon: 'question',
				showCancelButton: true,
				confirmButtonText: 'Yes, Mark Delivered',
				cancelButtonText: 'No, Deliver Later',
				confirmButtonColor: '#059669'
			}).then(function (choice) {
				if (choice && choice.isConfirmed) {
					runDeliver();
				}
			});
		} else if (window.confirm('Payment recorded for ' + ouid + '. Do you want to mark this order as Delivered too?')) {
			runDeliver();
		}
	}

	function openInvoicePrintModal(printUrl, ouid) {
		var modalEl = document.getElementById('posInvoicePrintModal');
		var frameEl = document.getElementById('posInvoicePrintFrame');
		var titleEl = document.getElementById('posInvoicePrintModalLabel');
		var printBtn = document.getElementById('posInvoicePrintBtn');
		if (!modalEl || !frameEl) {
			window.open(printUrl, '_blank');
			return;
		}
		if (titleEl) titleEl.textContent = ouid ? ('Invoice · ' + ouid) : 'Invoice';
		frameEl.src = printUrl;
		if (printBtn) {
			printBtn.onclick = function () {
				try {
					if (frameEl.contentWindow) {
						frameEl.contentWindow.focus();
						frameEl.contentWindow.print();
					}
				} catch (e) { /* ignore */ }
			};
		}
		if (window.bootstrap && window.bootstrap.Modal) {
			window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
		} else if (window.jQuery && window.jQuery.fn && window.jQuery.fn.modal) {
			window.jQuery(modalEl).modal('show');
		}
	}

	function promptAfterSaveOrder(ouid, viewUrl, invoiceUrl, payOk, actionLabel, alreadyDelivered) {
		var verb = actionLabel || 'updated';
		var printUrl = invoiceUrl + (invoiceUrl.indexOf('?') >= 0 ? '&print=1' : '?print=1');
		var runDeliver = function () {
			var fd = new FormData();
			fd.append('order_unique_id', ouid);
			setMsg('Marking order <strong>' + escapeHtml(ouid) + '</strong> as delivered…', true);
			fetch(urls.markDelivered, { method: 'POST', body: fd })
				.then(function (r) { return r.json(); })
				.then(function (dRes) {
					if (dRes && String(dRes.status) === '200') {
						setMsg('Order <strong>' + escapeHtml(ouid) + '</strong> ' + verb + ' &amp; marked as <strong>Delivered</strong> · <a href="' + viewUrl + '">View order</a> ' + (payOk ? invoiceDownloadBtn(invoiceUrl) : ''), true);
					} else {
						setMsg('Order <strong>' + escapeHtml(ouid) + '</strong> ' + verb + ', but delivery could not be marked: ' + escapeHtml((dRes && dRes.message) ? dRes.message : 'Please mark delivery from order page.') + ' · <a href="' + viewUrl + '">View order</a> ' + (payOk ? invoiceDownloadBtn(invoiceUrl) : ''), false);
					}
				})
				.catch(function () {
					setMsg('Order <strong>' + escapeHtml(ouid) + '</strong> ' + verb + ', but network error occurred while marking delivery. · <a href="' + viewUrl + '">View order</a> ' + (payOk ? invoiceDownloadBtn(invoiceUrl) : ''), false);
				});
		};

		if (window.Swal && typeof window.Swal.fire === 'function') {
			window.Swal.fire({
				title: verb === 'placed' ? 'Order Placed!' : 'Order Saved!',
				html: 'Order <strong>' + escapeHtml(ouid) + '</strong> has been ' + verb + '.<br>What would you like to do next?',
				icon: 'success',
				showConfirmButton: !!payOk,
				confirmButtonText: 'Print Invoice',
				confirmButtonColor: '#2563eb',
				showDenyButton: !alreadyDelivered,
				denyButtonText: 'Mark Delivery',
				denyButtonColor: '#059669',
				showCancelButton: true,
				cancelButtonText: 'Start New Order'
			}).then(function (choice) {
				if (!choice) return;
				if (choice.isConfirmed && payOk) {
					openInvoicePrintModal(printUrl, ouid);
				} else if (choice.isDenied) {
					runDeliver();
				} else if (choice.isDismissed) {
					window.location.href = <?php echo json_encode(base_url('pos-books')); ?>;
				}
			});
		} else {
			if (payOk && window.confirm('Order ' + ouid + ' saved. Print invoice now?')) {
				openInvoicePrintModal(printUrl, ouid);
			}
			if (window.confirm('Do you want to mark order ' + ouid + ' as Delivered?')) {
				runDeliver();
			}
		}
	}

	function submitMarkPayment() {
		if (!isCollectMode()) return;
		var deliverMode = (collectOrder && collectOrder.delivery_mode) ? collectOrder.delivery_mode : getDeliverMode();
		if (!deliverMode) {
			deliverMode = 'store';
		}
		if (deliverMode === 'home') {
			var addrErr = validateAddressForm();
			if (addrErr) {
				setMsg(addrErr, false);
				setCheckoutStep(paneKindToStep('address'), { pane: 'address' });
				return;
			}
		}
		var payGateErr = validatePayForm();
		if (payGateErr) {
			setMsg(payGateErr, false);
			setCheckoutStep(paneKindToStep('payment'), { pane: 'payment' });
			return;
		}
		var payChannel = getPayChannel();
		var paymentMethod = document.getElementById('posPayment').value || 'cash';
		var checkoutTotals = computeCartTotals();
		var shipping = null;
		if (deliverMode === 'home') {
			shipping = {
				address_id: parseInt((document.getElementById('posShipAddressId') || {}).value, 10) || 0,
				name: (document.getElementById('posShipName').value || '').trim(),
				mobile_no: (document.getElementById('posShipMobile').value || '').trim(),
				pincode: (document.getElementById('posShipPincode').value || '').trim(),
				state: (document.getElementById('posShipState').value || '').trim(),
				city: (document.getElementById('posShipCity').value || '').trim(),
				address: (document.getElementById('posShipAddressLine').value || '').trim(),
				landmark: (document.getElementById('posShipLandmark').value || '').trim(),
				alter_mobile_no: (document.getElementById('posShipAltMobile').value || '').trim()
			};
		}
		var btn = document.getElementById('posCheckoutBtn');
		if (payChannel === 'online') {
			btn.disabled = true;
			setMsg('Starting online payment…', true);
			fetch(urls.initiateOnline, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({
					order_unique_id: collectOrder.order.order_unique_id,
					order_id: collectOrder.order.id
				})
			})
				.then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
				.then(function (res) {
					btn.disabled = false;
					if (!res.body || res.body.status !== 'success') {
						setMsg((res.body && res.body.message) ? res.body.message : 'Could not start online payment.', false);
						return;
					}
					startOnlinePaymentFlow(res.body, {
						order_id: res.body.order_id,
						order_unique_id: res.body.order_unique_id
					});
				})
				.catch(function () {
					btn.disabled = false;
					setMsg('Network error starting online payment.', false);
				});
			return;
		}
		var payload = {
			order_unique_id: collectOrder.order.order_unique_id,
			order_id: collectOrder.order.id,
			payment_method: paymentMethod,
			payment_info: {
				channel: 'mark',
				tender: paymentMethod,
				amount_received: roundedPayableAmount() || checkoutTotals.payable,
				reference: '',
				notes: getUnselectedNotesText()
			},
			delivery_mode: deliverMode,
			delivery_charge: checkoutTotals.shipping,
			shipping: shipping
		};
		btn.disabled = true;
		setMsg('Marking payment…', true);
		fetch(urls.markPayment, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify(payload)
		})
			.then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
			.then(function (res) {
				btn.disabled = false;
				if (!res.body || res.body.status !== 'success') {
					setMsg((res.body && res.body.message) ? res.body.message : 'Failed to mark payment.', false);
					return;
				}
				var ouid = res.body.order_unique_id || collectOrder.order.order_unique_id;
				var oid = res.body.order_id || collectOrder.order.id;
				var viewUrl = urls.ordersView + encodeURIComponent(ouid);
				var invoiceUrl = (res.body.invoice_url) ? res.body.invoice_url : (urls.downloadInvoice + encodeURIComponent(ouid));
				setMsg('Payment marked for <strong>' + escapeHtml(ouid) + '</strong>' +
					(res.body.marked_by ? (' by ' + escapeHtml(res.body.marked_by)) : '') +
					(res.body.marked_at ? (' at ' + escapeHtml(res.body.marked_at)) : '') +
					' · <a href="' + viewUrl + '">View order</a>' +
					' ' + invoiceDownloadBtn(invoiceUrl), true);
				promptDeliverAfterPayment(ouid, viewUrl, invoiceUrl);
				collectOrder = null;
				try {
					var u = new URL(window.location.href);
					u.searchParams.delete('collect');
					u.searchParams.delete('order');
					window.history.replaceState({}, '', u.pathname + (u.search || '') + (u.hash || ''));
				} catch (e) { /* ignore */ }
				cart = [];
				saleRef = 'POSB' + Date.now() + Math.floor(Math.random() * 900 + 100);
				document.getElementById('posDiscount').value = '';
				var pctReset = document.getElementById('posDiscountPct');
				if (pctReset) pctReset.value = '';
				document.getElementById('posDiscountType').value = 'amount';
				document.getElementById('posCustomerName').value = '';
				document.getElementById('posCustomerPhone').value = '';
				var cuid = document.getElementById('posCustomerUserId');
				if (cuid) cuid.value = '0';
				document.getElementById('posSaleMode').value = '';
				document.querySelectorAll('#posSaleModeChips .posb-mode-btn').forEach(function (b) { b.classList.remove('active'); });
				['posStuFirst','posStuLast','posStuDob','posStuRoll','posShipName','posShipMobile','posShipPincode','posShipAddressLine','posShipLandmark','posShipAltMobile','posPayAmtReceived'].forEach(function (id) {
					var el = document.getElementById(id);
					if (el) el.value = '';
				});
				document.getElementById('posPayChannel').value = '';
				document.querySelectorAll('#posPayChannelChips .posb-pay-channel-btn').forEach(function (b) { b.classList.remove('active'); });
				document.querySelectorAll('#posPayChips .posb-pay-btn').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-pay') === 'cash'); });
				var paySel = document.getElementById('posPayment');
				if (paySel) paySel.value = 'cash';
				syncPayChannelUI();
				document.getElementById('posDeliverMode').value = '';
				document.querySelectorAll('#posDeliverChips .posb-deliver-btn').forEach(function (b) { b.classList.remove('active'); });
				syncDeliverUI();
				setCheckoutStep(1);
				renderCart();
			})
			.catch(function () {
				btn.disabled = false;
				setMsg('Network error while marking payment.', false);
			});
	}

	function checkout() {
		if (isEditMode()) {
			var footEdit = document.getElementById('posCartFoot');
			var paneEdit = footEdit ? (footEdit.getAttribute('data-checkout-pane') || '') : '';
			if (paneEdit !== 'summary') {
				setCheckoutStep(paneKindToStep('summary'), { forceSummary: true, pane: 'summary' });
				return;
			}
			submitUpdateOrder();
			return;
		}
		if (isCollectMode()) {
			var footCollect = document.getElementById('posCartFoot');
			var paneCollect = footCollect ? (footCollect.getAttribute('data-checkout-pane') || '') : '';
			if (paneCollect !== 'summary') {
				setCheckoutStep(paneKindToStep('summary'), { forceSummary: true, pane: 'summary' });
				return;
			}
			submitMarkPayment();
			return;
		}
		if (!cart.length) {
			setMsg('Cart is empty.', false);
			return;
		}
		if (locId() <= 0) {
			setMsg('Select a warehouse first.', false);
			var locWrap = document.querySelector('.posb-loc');
			if (locWrap) locWrap.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
			return;
		}
		var mode = getSaleMode();
		if (mode !== 'order_deliver_pay' && mode !== 'order_only' && mode !== 'order_pay') {
			setMsg('Select a checkout type first.', false);
			setCheckoutStep(1);
			var chips = document.getElementById('posSaleModeChips');
			if (chips) chips.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
			return;
		}
		var foot = document.getElementById('posCartFoot');
		var paneKind = foot ? (foot.getAttribute('data-checkout-pane') || '') : '';
		if (paneKind !== 'summary') {
			setCheckoutStep(3, { forceSummary: true, pane: 'summary' });
			return;
		}
		if (mode === 'order_only') {
			var onlyErr = validateOrderOnlyForm();
			if (onlyErr) {
				setMsg(onlyErr, false);
				if (onlyErr.toLowerCase().indexOf('shipping') >= 0 || onlyErr.toLowerCase().indexOf('address') >= 0 || onlyErr.toLowerCase().indexOf('pincode') >= 0 || onlyErr.toLowerCase().indexOf('city') >= 0 || onlyErr.toLowerCase().indexOf('state') >= 0 || onlyErr.toLowerCase().indexOf('mobile') >= 0) {
					setCheckoutStep(3, { pane: 'address' });
				} else {
					setCheckoutStep(2);
				}
				return;
			}
		}
		var btn = document.getElementById('posCheckoutBtn');
		btn.disabled = true;
		var pendingMsg = mode === 'order_only' ? 'Placing order…' : (mode === 'order_pay' ? 'Collecting payment…' : 'Processing sale…');
		setMsg(pendingMsg, true);

		var customerName = document.getElementById('posCustomerName').value.trim() || 'Walk-in Customer';
		var customerPhone = (document.getElementById('posCustomerPhone').value || '').replace(/\D+/g, '');
		if (customerPhone.length > 10) customerPhone = customerPhone.slice(-10);
		var student = null;
		var shipping = null;
		var deliverMode = '';
		if (needsStudentDeliverySteps()) {
			student = {
				f_name: (document.getElementById('posStuFirst').value || '').trim(),
				s_name: (document.getElementById('posStuLast').value || '').trim(),
				dob: (document.getElementById('posStuDob').value || '').trim(),
				roll_no: (document.getElementById('posStuRoll').value || '').trim()
			};
			deliverMode = mode === 'order_deliver_pay' ? 'store' : getDeliverMode();
			if (mode === 'order_deliver_pay') {
				setDeliverMode('store');
			}
			if (deliverMode === 'home') {
				shipping = {
					address_id: parseInt((document.getElementById('posShipAddressId') || {}).value, 10) || 0,
					name: (document.getElementById('posShipName').value || '').trim(),
					mobile_no: (document.getElementById('posShipMobile').value || '').trim(),
					pincode: (document.getElementById('posShipPincode').value || '').trim(),
					state: (document.getElementById('posShipState').value || '').trim(),
					city: (document.getElementById('posShipCity').value || '').trim(),
					address: (document.getElementById('posShipAddressLine').value || '').trim(),
					landmark: (document.getElementById('posShipLandmark').value || '').trim(),
					alter_mobile_no: (document.getElementById('posShipAltMobile').value || '').trim()
				};
				if (!shipping.name) shipping.name = customerName;
				if (!shipping.mobile_no) shipping.mobile_no = customerPhone;
			}
		}

		if (mode !== 'order_only') {
			var payGateErr = validatePayForm();
			if (payGateErr) {
				btn.disabled = false;
				setMsg(payGateErr, false);
				setCheckoutStep(paneKindToStep(needsPaymentStep() ? 'payment' : 'details'), {
					pane: needsPaymentStep() ? 'payment' : 'details'
				});
				return;
			}
		}

		var checkoutTotals = computeCartTotals();
		var payChannel = mode === 'order_only' ? '' : getPayChannel();
		var paymentMethod = 'pending';
		var paymentInfo = getUnselectedNotesText() ? { notes: getUnselectedNotesText() } : null;
		if (mode !== 'order_only') {
			paymentMethod = (payChannel === 'online')
				? ((paymentConfig && paymentConfig.checkout_method) || 'online')
				: (document.getElementById('posPayment').value || 'cash');
			syncPayAmountReceived();
			paymentInfo = {
				channel: payChannel,
				tender: paymentMethod,
				amount_received: roundedPayableAmount() || checkoutTotals.payable,
				reference: '',
				notes: getUnselectedNotesText()
			};
		}

		var payload = {
			sale_ref: saleRef,
			location_id: locId(),
			customer_name: customerName,
			customer_phone: customerPhone,
			sale_mode: mode,
			payment_method: paymentMethod,
			payment_channel: payChannel,
			payment_info: paymentInfo,
			discount_amt: checkoutTotals.discount_amt,
			discount_type: checkoutTotals.discount_type,
			discount_value: checkoutTotals.discount_input,
			delivery_mode: deliverMode,
			delivery_charge: checkoutTotals.shipping,
			student: student,
			shipping: shipping,
			items: cart.map(function (l) {
				var row = {
					line_type: l.line_type,
					qty: l.qty,
					unit_price: l.unit_price,
					discount: l.discount || 0,
					name: l.name
				};
				if (l.line_type === 'product') {
					row.product_id = l.product_id;
				} else {
					row.bookset_id = l.bookset_id;
					row.package_id = l.package_id;
					if (Array.isArray(l.components) && l.components.length) {
						row.selected_component_ids = [];
						l.components.forEach(function (c) {
							if (c.id) row.selected_component_ids.push(String(c.id));
							if (c.legacy_product_id || c.product_id) row.selected_component_ids.push('lp:' + (c.legacy_product_id || c.product_id));
							if (c.erp_product_id) row.selected_component_ids.push('ep:' + c.erp_product_id);
						});
					}
				}
				return row;
			})
		};
		fetch(urls.checkout, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify(payload)
		})
			.then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
			.then(function (res) {
				btn.disabled = false;
				if (!res.body || res.body.status !== 'success') {
					setMsg((res.body && res.body.message) ? res.body.message : 'Checkout failed', false);
					renderCart();
					return;
				}
				var oid = res.body.order_id;
				var ouid = res.body.order_unique_id;
				if (res.body.awaiting_online_payment && res.body.payment) {
					setMsg('Order <strong>' + escapeHtml(ouid) + '</strong> created — opening online payment…', true);
					startOnlinePaymentFlow(res.body, { order_id: oid, order_unique_id: ouid });
					return;
				}
				var inv = res.body.invoice_url || '';
				var doneLabel = mode === 'order_only' ? 'Order placed (payment pending)' : (mode === 'order_pay' ? 'Order paid' : 'Sale completed');
				var viewUrl = urls.ordersView + encodeURIComponent(ouid);
				var invoiceUrl = inv || (urls.downloadInvoice + encodeURIComponent(ouid));
				var custNote = '';
				if (res.body.customer_user_id) {
					custNote = res.body.customer_created
						? ' · New customer created'
						: ' · Linked to existing customer';
				}
				// Invoice download only when payment was recorded (not order_only).
				var payOk = (mode !== 'order_only');
				var alreadyDelivered = (mode === 'deliver_pay');
				setMsg(doneLabel + ': <strong>' + escapeHtml(ouid) + '</strong>' +
					' · <a href="' + viewUrl + '">View</a>' +
					custNote +
					(payOk ? (' ' + invoiceDownloadBtn(invoiceUrl)) : ''), true);
				promptAfterSaveOrder(ouid, viewUrl, invoiceUrl, payOk, 'placed', alreadyDelivered);
				resetPosCounterAfterSale();
			})
			.catch(function () {
				btn.disabled = false;
				setMsg('Network error during checkout', false);
				renderCart();
			});
	}

	document.querySelectorAll('[data-pos-tab]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			document.querySelectorAll('[data-pos-tab]').forEach(function (b) { b.classList.remove('active'); });
			btn.classList.add('active');
			var tab = btn.getAttribute('data-pos-tab');
			document.getElementById('posTabProducts').classList.toggle('d-none', tab !== 'products');
			document.getElementById('posTabBooksets').classList.toggle('d-none', tab !== 'booksets');
			if (tab === 'products') {
				document.getElementById('posSearch').focus();
			} else if (tab === 'booksets') {
				btn.blur();
				showBooksetStep(1);
				window.setTimeout(function () {
					initPosSelect2('#posBooksetFilters .posb-select2');
					setBooksetFilterEnabled(!!val('posSchool'));
					loadBooksets();
					focusSchoolSearch();
				}, 50);
			}
		});
	});

	document.querySelectorAll('#posTypeChips .posb-chip').forEach(function (chip) {
		chip.addEventListener('click', function () {
			document.querySelectorAll('#posTypeChips .posb-chip').forEach(function (c) {
				c.classList.remove('active');
				c.setAttribute('aria-selected', 'false');
			});
			chip.classList.add('active');
			chip.setAttribute('aria-selected', 'true');
			document.getElementById('posType').value = chip.getAttribute('data-type') || '';
			syncSubfilters();
			doSearch(false);
		});
	});

	['posFltPublisher', 'posFltBoard', 'posFltGradeAgeType', 'posFltGrade', 'posFltAge',
		'posFltNotebookBrand', 'posFltCategory', 'posFltBrand', 'posFltColour'].forEach(function (id) {
		var el = document.getElementById(id);
		if (!el) return;
		el.addEventListener('change', function () {
			if (suppressFilterSearch) return;
			if (id === 'posFltGradeAgeType') syncGradeAgeWrap();
			syncClearBtn();
			doSearch(false);
		});
	});

	var inStockBtn = document.getElementById('posFltInStockBtn');
	var inStockEl = document.getElementById('posFltInStock');
	if (inStockBtn && inStockEl) {
		inStockBtn.addEventListener('click', function () {
			inStockEl.checked = !inStockEl.checked;
			syncStockChip();
			syncClearBtn();
			doSearch(false);
		});
	}

	var clearBtn = document.getElementById('posClearFilters');
	if (clearBtn) {
		clearBtn.addEventListener('click', function () {
			if (inStockEl) inStockEl.checked = false;
			syncStockChip();
			clearTypeFilters('');
			syncClearBtn();
			doSearch(false);
		});
	}

	document.querySelectorAll('#posSaleModeChips .posb-mode-btn').forEach(function (btn) {
		btn.addEventListener('click', function () {
			if (btn.disabled) return;
			if ((isEditMode() || isCollectMode()) && btn.getAttribute('data-mode') === 'order_only') return;
			document.querySelectorAll('#posSaleModeChips .posb-mode-btn').forEach(function (b) { b.classList.remove('active'); });
			btn.classList.add('active');
			document.getElementById('posSaleMode').value = btn.getAttribute('data-mode') || 'order_deliver_pay';
			syncSaleModeUI();
			syncCheckoutStepDots(getCheckoutStep());
		});
	});

	var customerPhoneEl = document.getElementById('posCustomerPhone');
	if (customerPhoneEl) {
		customerPhoneEl.addEventListener('input', function () {
			if (isEditMode()) return;
			var idEl = document.getElementById('posCustomerUserId');
			if (idEl) idEl.value = '0';
			clearTimeout(customerLookupTimer);
			customerLookupTimer = setTimeout(lookupCustomersByPhone, 280);
			refreshLeftSummary();
		});
		customerPhoneEl.addEventListener('focus', function () {
			if (isEditMode()) return;
			var digits = (customerPhoneEl.value || '').replace(/\D+/g, '');
			if (digits.length >= 3) lookupCustomersByPhone();
		});
		customerPhoneEl.addEventListener('keydown', function (e) {
			if (isEditMode()) {
				e.preventDefault();
				return;
			}
			if (e.key === 'Escape') hideCustomerSuggest();
		});
	}
	var customerNameEl = document.getElementById('posCustomerName');
	if (customerNameEl) {
		customerNameEl.addEventListener('keydown', function (e) {
			if (isEditMode()) e.preventDefault();
		});
	}
	var customerSuggestEl = document.getElementById('posCustomerSuggest');
	if (customerSuggestEl) {
		customerSuggestEl.addEventListener('click', function (e) {
			if (isEditMode()) {
				e.preventDefault();
				return;
			}
			var neu = e.target.closest('[data-customer-new]');
			if (neu) {
				e.preventDefault();
				applyCustomerSelection(null);
				return;
			}
			var opt = e.target.closest('[data-customer-idx]');
			if (!opt) return;
			e.preventDefault();
			var idx = parseInt(opt.getAttribute('data-customer-idx'), 10);
			if (!isNaN(idx) && customerSuggestItems[idx]) {
				applyCustomerSelection(customerSuggestItems[idx]);
			}
		});
	}
	document.addEventListener('click', function (e) {
		if (e.target.closest('#posCustomerSimple')) return;
		hideCustomerSuggest();
	});

	document.getElementById('posBackToProducts').addEventListener('click', function () {
		if (isCollectMode() && !isEditMode() && collectOrder && collectOrder.order && collectOrder.order.order_unique_id) {
			window.location.href = '<?php echo base_url('pos-books'); ?>?edit=' + encodeURIComponent(collectOrder.order.order_unique_id);
			return;
		}
		setCheckoutStep(1);
		setPosPhase('browse');
		setMsg('Add or change products, then continue checkout.', true);
	});
	document.querySelectorAll('#posDeliverChips .posb-deliver-btn').forEach(function (btn) {
		btn.addEventListener('click', function () {
			if (isCollectMode() || isEditMode()) {
				return;
			}
			if (getSaleMode() === 'order_deliver_pay' && btn.getAttribute('data-deliver') !== 'store') {
				setDeliverMode('store');
				setMsg('Delivery + pay now is store delivery only.', false);
				return;
			}
			setDeliverMode(btn.getAttribute('data-deliver') || '');
			syncSaleModeUI();
			syncCheckoutStepDots(getCheckoutStep());
			renderCart();
			refreshLeftSummary();
		});
	});
	var shipStateEl = document.getElementById('posShipState');
	if (shipStateEl) {
		var onShipStateChange = function () {
			loadCitiesForState();
			refreshLeftSummary();
		};
		shipStateEl.addEventListener('change', onShipStateChange);
		if (window.jQuery) {
			window.jQuery(shipStateEl).on('change.posShip', onShipStateChange);
		}
	}
	var shipCityEl = document.getElementById('posShipCity');
	if (shipCityEl && window.jQuery) {
		window.jQuery(shipCityEl).on('change.posShip', function () {
			refreshLeftSummary();
		});
	}

	document.getElementById('posCartFoot').addEventListener('click', function (e) {
		var nextBtn = e.target.closest('[data-checkout-next]');
		if (nextBtn) {
			e.preventDefault();
			if (!cart.length) {
				setMsg('Add items to the cart first.', false);
				return;
			}
			var mode = getSaleMode();
			if (mode !== 'order_deliver_pay' && mode !== 'order_only' && mode !== 'order_pay') {
				setMsg('Select a checkout type first.', false);
				syncSaleModeUI();
				return;
			}
			var forceSummary = nextBtn.getAttribute('data-checkout-force-summary') === '1';
			var paneNow = document.getElementById('posCartFoot').getAttribute('data-checkout-pane') || '';
			if (paneNow === 'type' || paneNow === '') {
				setCheckoutStep(2, { pane: 'details' });
				return;
			}
			if (paneNow === 'details') {
				var step2Err = validateStep2Form();
				if (step2Err) {
					setMsg(step2Err, false);
					return;
				}
				if (needsAddressStep() && !forceSummary) {
					setCheckoutStep(3, { pane: 'address' });
					return;
				}
				if (needsPaymentStep() && !forceSummary) {
					setCheckoutStep(paneKindToStep('payment'), { pane: 'payment' });
					return;
				}
				setCheckoutStep(paneKindToStep('summary'), { forceSummary: true, pane: 'summary' });
				return;
			}
			if (paneNow === 'address') {
				var addrErr = validateAddressForm();
				if (addrErr) {
					setMsg(addrErr, false);
					return;
				}
				if (needsPaymentStep() && !forceSummary) {
					setCheckoutStep(paneKindToStep('payment'), { pane: 'payment' });
					return;
				}
				setCheckoutStep(paneKindToStep('summary'), { forceSummary: true, pane: 'summary' });
				return;
			}
			if (paneNow === 'payment') {
				if (needsAddressStep()) {
					var payAddrErr = validateAddressForm();
					if (payAddrErr) {
						setMsg(payAddrErr, false);
						setCheckoutStep(paneKindToStep('address'), { pane: 'address' });
						return;
					}
				}
				var payStepErr = validatePayForm();
				if (payStepErr) {
					setMsg(payStepErr, false);
					return;
				}
				setCheckoutStep(paneKindToStep('summary'), { forceSummary: true, pane: 'summary' });
				return;
			}
			setCheckoutStep(paneKindToStep('summary'), { forceSummary: true, pane: 'summary' });
			return;
		}
	});

	document.getElementById('posCartHead').addEventListener('click', function (e) {
		var summaryBack = e.target.closest('[data-checkout-summary-back]');
		if (summaryBack) {
			e.preventDefault();
			var prev = previousPaneKind('summary');
			setCheckoutStep(paneKindToStep(prev), { pane: prev });
			return;
		}
		var stayCollect = e.target.closest('[data-collect-stay]');
		if (stayCollect) {
			e.preventDefault();
			return;
		}
		var backBtn = e.target.closest('[data-checkout-back]');
		if (backBtn) {
			e.preventDefault();
			var backTo = parseInt(backBtn.getAttribute('data-checkout-back'), 10) || 1;
			var backPane = stepToPaneKind(backTo);
			// Collect mode never returns to checkout-type or details selection
			if (isCollectMode() && (backPane === 'type' || backPane === 'details')) {
				var firstCollectPane = getCheckoutFlowPanes()[0] || 'payment';
				setCheckoutStep(paneKindToStep(firstCollectPane), { pane: firstCollectPane });
				return;
			}
			setCheckoutStep(backTo, { pane: backPane });
		}
	});

	document.querySelectorAll('#posPayChannelChips .posb-pay-channel-btn').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var ch = btn.getAttribute('data-pay-channel') || '';
			if (ch === 'online' && !(paymentConfig && paymentConfig.configured)) {
				setMsg('Online payment gateway is not configured. Set Razorpay, CCAvenue, or HDFC in Admin → Vendor → Payment Gateway.', false);
				return;
			}
			document.getElementById('posPayChannel').value = ch;
			syncPayChannelUI();
		});
	});
	refreshOnlinePayHint();
	document.querySelectorAll('#posPayChips .posb-pay-btn').forEach(function (btn) {
		btn.addEventListener('click', function () {
			document.querySelectorAll('#posPayChips .posb-pay-btn').forEach(function (b) { b.classList.remove('active'); });
			btn.classList.add('active');
			document.getElementById('posPayment').value = btn.getAttribute('data-pay') || 'cash';
			refreshLeftSummary();
		});
	});
	var cartFootEl = document.getElementById('posCartFoot');
	if (cartFootEl) {
		cartFootEl.addEventListener('input', function (e) {
			var t = e.target;
			if (!t || !t.id) return;
			if (/^(posCustomer|posStu|posShip|posPay|posDiscount)/.test(t.id)) {
				refreshLeftSummary();
			}
		});
		cartFootEl.addEventListener('change', function (e) {
			var t = e.target;
			if (!t || !t.id) return;
			if (/^(posCustomer|posStu|posShip|posPay|posDiscount)/.test(t.id)) {
				refreshLeftSummary();
			}
		});
	}
	syncPayChannelUI();
	setCheckoutStep(1);

	document.getElementById('posSearch').addEventListener('input', function () {
		clearTimeout(searchTimer);
		searchTimer = setTimeout(function () { doSearch(false); }, 250);
	});
	document.getElementById('posSearch').addEventListener('keydown', function (e) {
		if (e.key === 'Enter') {
			e.preventDefault();
			doSearch(true);
		}
	});
	function refreshCartStockFromResults(items) {
		if (!cart.length || !items || !items.length) return;
		var byId = {};
		items.forEach(function (it) {
			if (it && it.id) byId[String(it.id)] = it;
		});
		var changed = false;
		cart.forEach(function (line) {
			if (!line || line.line_type === 'bookset') return;
			var it = byId[String(line.product_id || line.id || '')];
			if (!it) return;
			var next = (it.qty_available !== null && it.qty_available !== undefined) ? it.qty_available : null;
			if (line.qty_available !== next) {
				line.qty_available = next;
				changed = true;
			}
			if (it.stock_by_location) {
				line.stock_by_location = it.stock_by_location;
			}
		});
		if (changed) renderCart();
	}

	function handleLocationChange() {
		doSearch(false);
		if (document.getElementById('posTabBooksets') && !document.getElementById('posTabBooksets').classList.contains('d-none')) {
			if (typeof loadBooksets === 'function') loadBooksets();
		}
		if (isCollectMode() && collectOrder && collectOrder.order) {
			fetch(urls.pendingOrder + '?order=' + encodeURIComponent(collectOrder.order.order_unique_id) + '&location_id=' + encodeURIComponent(locId()), {
				headers: { 'Accept': 'application/json' }
			})
				.then(function (r) { return r.json(); })
				.then(function (body) {
					if (body && body.status === 'success') {
						cart = mapPendingItemsToCart(body.items || [], body.bookset_products || []);
						renderCart();
					}
				})
				.catch(function () {});
		} else if (isEditMode() && editOrder && editOrder.order) {
			fetch(urls.editOrder + '?order=' + encodeURIComponent(editOrder.order.order_unique_id) + '&location_id=' + encodeURIComponent(locId()), {
				headers: { 'Accept': 'application/json' }
			})
				.then(function (r) { return r.json(); })
				.then(function (body) {
					if (body && body.status === 'success') {
						var fresh = mapPendingItemsToCart(body.items || [], body.bookset_products || [], { locked: false });
						var stockByCompKey = {};
						fresh.forEach(function (fl) {
							(fl.components || []).forEach(function (fc) {
								var k = String(fc.erp_product_id || fc.product_id || fc.display_name || '');
								if (k) stockByCompKey[k] = fc.qty_available;
							});
						});
						cart.forEach(function (l) {
							(l.components || []).forEach(function (c) {
								var k = String(c.erp_product_id || c.product_id || c.display_name || '');
								if (k && Object.prototype.hasOwnProperty.call(stockByCompKey, k)) {
									c.qty_available = stockByCompKey[k];
								}
							});
						});
						renderCart();
					}
				})
				.catch(function () {});
		}
	}

	function bindLocationSelect2Change() {
		var locEl = document.getElementById('posLocation');
		if (!locEl || !window.jQuery) return;
		window.jQuery(locEl).off('change.posLoc select2:select.posLoc').on('change.posLoc select2:select.posLoc', function () {
			handleLocationChange();
		});
	}

	function ensureLocationsLoaded() {
		var locEl = document.getElementById('posLocation');
		if (!locEl) return;
		if (locEl.classList.contains('no-select2') || document.getElementById('posLocationLocked')) return;
		if (locId() > 0) return;
		fetch(urls.locations, { headers: { 'Accept': 'application/json' } })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				var items = (res && Array.isArray(res.locations)) ? res.locations : [];
				if (!items.length) return;
				var html = '';
				items.forEach(function (loc, idx) {
					html += '<option value="' + String(parseInt(loc.id, 10) || 0) + '"' + (idx === 0 ? ' selected' : '') + '>' + escapeHtml(loc.name || '') + '</option>';
				});
				locEl.innerHTML = html;
				if (select2Ready()) {
					initOneSelect2(locEl);
					bindLocationSelect2Change();
				}
				handleLocationChange();
			})
			.catch(function () {});
	}

	(function bindLocationChange() {
		var locEl = document.getElementById('posLocation');
		if (!locEl) return;
		locEl.addEventListener('change', handleLocationChange);
	})();

	document.getElementById('posSearchResults').addEventListener('click', function (e) {
		var btn = e.target.closest('[data-pid]');
		if (!btn) return;
		var id = parseInt(btn.getAttribute('data-pid'), 10);
		var items = document.getElementById('posSearchResults')._items || [];
		for (var i = 0; i < items.length; i++) {
			if (items[i].id === id) {
				pushProduct(items[i]);
				btn.classList.add('flash');
				break;
			}
		}
	});

	function bindBooksetSelectChange() {
		if (select2Ready()) {
			var $ = window.jQuery;
			$('#posSchool').off('change.posbBs').on('change.posbBs', function () { loadBoards(); });
			$('#posBoard').off('change.posbBs').on('change.posbBs', function () { loadGrades(); });
			$('#posGrade').off('change.posbBs').on('change.posbBs', function () {
				syncBooksetClearBtn();
				loadBooksets();
			});
		} else {
			document.getElementById('posSchool').onchange = function () { loadBoards(); };
			document.getElementById('posBoard').onchange = function () { loadGrades(); };
			document.getElementById('posGrade').onchange = function () {
				syncBooksetClearBtn();
				loadBooksets();
			};
		}
	}
	bindBooksetSelectChange();
	setBooksetFilterEnabled(false);
	document.querySelectorAll('#posBooksetProductChips .posb-chip').forEach(function (chip) {
		chip.addEventListener('click', function () {
			document.querySelectorAll('#posBooksetProductChips .posb-chip').forEach(function (c) {
				c.classList.remove('active');
				c.setAttribute('aria-selected', 'false');
			});
			chip.classList.add('active');
			chip.setAttribute('aria-selected', 'true');
			document.getElementById('posBooksetHasProducts').value = chip.getAttribute('data-has-products') || '';
			loadBooksets();
		});
	});
	document.getElementById('posBooksetSearchBtn').addEventListener('click', loadBooksets);
	document.getElementById('posBooksetSearch').addEventListener('input', function () {
		clearTimeout(booksetTimer);
		booksetTimer = setTimeout(loadBooksets, 250);
	});
	document.getElementById('posBooksetSearch').addEventListener('keydown', function (e) {
		if (e.key === 'Enter') {
			e.preventDefault();
			loadBooksets();
		}
	});
	document.getElementById('posClearBooksetFilters').addEventListener('click', function () {
		document.getElementById('posBooksetSearch').value = '';
		document.getElementById('posBooksetHasProducts').value = '';
		document.querySelectorAll('#posBooksetProductChips .posb-chip').forEach(function (c) {
			var isAll = (c.getAttribute('data-has-products') || '') === '';
			c.classList.toggle('active', isAll);
			c.setAttribute('aria-selected', isAll ? 'true' : 'false');
		});
		setSelectValue('posSchool', '');
		document.getElementById('posBoard').innerHTML = '<option value="">All boards</option>';
		document.getElementById('posGrade').innerHTML = '<option value="">All classes</option>';
		initOneSelect2(document.getElementById('posBoard'));
		initOneSelect2(document.getElementById('posGrade'));
		loadBooksets();
	});

	document.getElementById('posBooksetList').addEventListener('click', function (e) {
		var btn = e.target.closest('[data-bsid]');
		if (!btn) return;
		document.querySelectorAll('#posBooksetList .posb-item').forEach(function (el) { el.classList.remove('is-active'); });
		btn.classList.add('is-active');
		loadBooksetDetail(parseInt(btn.getAttribute('data-bsid'), 10));
	});
	document.getElementById('posBooksetBackBtn').addEventListener('click', function () {
		showBooksetStep(1);
		resetBooksetDetail();
	});

	document.getElementById('posBooksetDetail').addEventListener('change', function (e) {
		if (e.target.matches('.posb-pkg-item-check')) {
			var row = e.target.closest('[data-pkg-row]');
			if (row) {
				var pkgCb = row.querySelector('.posb-pkg-check');
				var anyChecked = row.querySelectorAll('.posb-pkg-item-check:checked').length > 0;
				if (pkgCb) pkgCb.checked = anyChecked;
			}
			syncBooksetSelectionUI();
			return;
		}
		if (!e.target.matches('.posb-pkg-check')) return;
		var type = e.target.getAttribute('data-pkg-type') || '';
		var detail = document.getElementById('posBooksetDetail')._detail;
		var requiredMo = detail ? (parseInt(detail.mandatory_packages, 10) || 0) : 0;
		if (type === 'mandatory+optional' && e.target.checked && requiredMo > 0) {
			var selectedMo = 0;
			document.querySelectorAll('#posBooksetDetail .posb-pkg-check[data-pkg-type="mandatory+optional"]:checked').forEach(function () {
				selectedMo += 1;
			});
			if (selectedMo > requiredMo) {
				e.target.checked = false;
				setMsg('You can select only ' + requiredMo + ' Mand.+Opt. package' + (requiredMo === 1 ? '' : 's') + '.', false);
			}
		}
		var pkgRow = e.target.closest('[data-pkg-row]');
		if (pkgRow) {
			pkgRow.querySelectorAll('.posb-pkg-item-check').forEach(function (icb) {
				icb.checked = !!e.target.checked;
			});
		}
		syncBooksetSelectionUI();
	});
	document.getElementById('posBooksetDetail').addEventListener('click', function (e) {
		var incBtn = e.target.closest('#posBooksetQtyInc');
		var decBtn = e.target.closest('#posBooksetQtyDec');
		if (incBtn || decBtn) {
			var box = document.getElementById('posBooksetDetail');
			var detail = box && box._detail;
			if (!detail || !detail.id) return;
			var delta = incBtn ? 1 : -1;
			var changed = false;
			for (var ci = cart.length - 1; ci >= 0; ci--) {
				var cl = cart[ci];
				if (cl && cl.line_type === 'bookset_package' && Number(cl.bookset_id) === Number(detail.id)) {
					var nextQty = (Number(cl.qty) || 1) + delta;
					if (nextQty <= 0) {
						cart.splice(ci, 1);
					} else {
						cl.qty = nextQty;
					}
					changed = true;
				}
			}
			if (changed) {
				renderCart();
				syncBooksetSelectionUI();
			}
			return;
		}
		var btn = e.target.closest('#posBooksetAddSelected');
		if (!btn) return;
		addBooksetSelectionToCart();
		syncBooksetSelectionUI();
	});

	function onCartQtyInput(e) {
		if (!e.target.matches('.qty-input')) return;
		var idx = parseInt(e.target.getAttribute('data-idx'), 10);
		adjustCartQty(idx, e.target.value);
	}
	function onCartQtyClick(e) {
		var rem = e.target.closest('[data-remove]');
		if (rem) {
			var rIdx = parseInt(rem.getAttribute('data-remove'), 10);
			var removedLine = cart[rIdx];
			if (removedLine && removedLine.line_type === 'bookset_package' && removedLine.bookset_id) {
				var rPkgType = String(removedLine.pkg_is_it || 'mandatory').toLowerCase();
				if (rPkgType === 'mandatory' || rPkgType === 'mandatory+optional') {
					var bsKey = String(removedLine.bookset_id);
					if (!removedBooksetPackages[bsKey]) removedBooksetPackages[bsKey] = [];
					var rPkgId = removedLine.package_id || 0;
					var rPkgName = removedLine.package_name || removedLine.name || 'Package';
					var alreadyTracked = removedBooksetPackages[bsKey].some(function (rp) {
						return (rPkgId && rp.package_id === rPkgId) || rp.name === rPkgName;
					});
					if (!alreadyTracked) {
						removedBooksetPackages[bsKey].push({ package_id: rPkgId, name: rPkgName, pkg_is_it: rPkgType });
					}
				}
			}
			cart.splice(rIdx, 1);
			renderCart();
			return;
		}
		var inc = e.target.closest('[data-qty-inc]');
		if (inc) {
			var i = parseInt(inc.getAttribute('data-qty-inc'), 10);
			if (cart[i] && canAdjustCartQty(i)) adjustCartQty(i, cart[i].qty + 1);
			return;
		}
		var dec = e.target.closest('[data-qty-dec]');
		if (dec) {
			var d = parseInt(dec.getAttribute('data-qty-dec'), 10);
			if (cart[d] && canAdjustCartQty(d)) adjustCartQty(d, Math.max(1, cart[d].qty - 1));
			return;
		}
		var keepBtn = e.target.closest('[data-edit-keep-items]');
		if (keepBtn && isEditMode() && editOriginalCart.length) {
			cart = editOriginalCart.map(function (item) { return Object.assign({}, item); });
			renderCart();
			syncEditPaymentPanel();
			setCheckoutStep(paneKindToStep('details'), { pane: 'details' });
			setMsg('Keeping existing order items for <strong>' + escapeHtml(editOrder.order.order_unique_id) + '</strong>. Review details and save.', true);
			return;
		}
		var loadBtn = e.target.closest('[data-edit-load-items]');
		if (loadBtn && isEditMode() && editOriginalCart.length) {
			cart = editOriginalCart.map(function (item) { return Object.assign({}, item); });
			renderCart();
			syncEditPaymentPanel();
			setMsg('Loaded existing items into cart. Add or remove items, then click Continue.', true);
		}
	}
	document.getElementById('posCart').addEventListener('input', onCartQtyInput);
	document.getElementById('posCart').addEventListener('click', onCartQtyClick);
	var reviewListEl = document.getElementById('posOrderReviewList');
	if (reviewListEl) {
		reviewListEl.addEventListener('input', onCartQtyInput);
		reviewListEl.addEventListener('click', onCartQtyClick);
	}
	document.getElementById('posClearCart').addEventListener('click', function () {
		if (!cart.length) return;
		if (confirm('Clear the current cart?')) {
			cart = [];
			removedBooksetPackages = {};
			document.getElementById('posSaleMode').value = '';
			document.querySelectorAll('#posSaleModeChips .posb-mode-btn').forEach(function (b) { b.classList.remove('active'); });
			setCheckoutStep(1);
			renderCart();
			setMsg('', true);
		}
	});
	var discPctEl = document.getElementById('posDiscountPct');
	var discAmtEl = document.getElementById('posDiscount');
	if (discPctEl) {
		discPctEl.addEventListener('input', function () {
			syncLinkedDiscountFields('percent');
			renderCart();
		});
		discPctEl.addEventListener('blur', function () {
			var raw = (discPctEl.value || '').trim();
			if (raw === '') {
				discPctEl.value = '';
			} else {
				var p = parseFloat(raw);
				if (isNaN(p) || p <= 0) discPctEl.value = '';
				else discPctEl.value = formatDiscNum(Math.min(100, p));
			}
			syncLinkedDiscountFields('percent');
			renderCart();
		});
	}
	if (discAmtEl) {
		discAmtEl.addEventListener('input', function () {
			syncLinkedDiscountFields('amount');
			renderCart();
		});
		discAmtEl.addEventListener('blur', function () {
			var raw = (discAmtEl.value || '').trim();
			var sub = cartSubtotalOnly();
			if (raw === '') {
				discAmtEl.value = '';
			} else {
				var a = parseFloat(raw);
				if (isNaN(a) || a <= 0) discAmtEl.value = '';
				else {
					if (a > sub) a = sub;
					discAmtEl.value = formatDiscNum(a);
				}
			}
			syncLinkedDiscountFields('amount');
			renderCart();
		});
	}
	document.getElementById('posCheckoutBtn').addEventListener('click', checkout);

	renderCart();
	doSearch(false);
	showBooksetStep(1);
	loadBooksets();
	if (!bootEditFromUrl()) {
		bootCollectFromUrl();
	}

	function bootPosSelect2(tries) {
		tries = tries || 0;
		if (select2Ready()) {
			var locElBoot = document.getElementById('posLocation');
			if (locElBoot && !locElBoot.classList.contains('no-select2')) {
				initOneSelect2(locElBoot);
				bindLocationSelect2Change();
				ensureLocationsLoaded();
			} else if (locId() > 0) {
				handleLocationChange();
			}
			initPosSelect2('#posBooksetFilters .posb-select2');
			bindBooksetSelectChange();
			setBooksetFilterEnabled(!!val('posSchool'));
			if (!collectRefFromUrl() && !editRefFromUrl()) {
				focusSchoolSearch();
			}
			return;
		}
		if (tries < 120) {
			setTimeout(function () { bootPosSelect2(tries + 1); }, 50);
		} else if (locId() > 0) {
			handleLocationChange();
		}
	}
	bootPosSelect2(0);

	(function bindPosMsgAutoClear() {
		var root = document.querySelector('.posb');
		var foot = document.getElementById('posCartFoot');
		function clearErrMsg() {
			var msg = document.getElementById('posMsg');
			if (msg && msg.classList.contains('err')) {
				setMsg('', true);
			}
		}
		if (foot) {
			foot.addEventListener('input', clearErrMsg);
			foot.addEventListener('change', clearErrMsg);
			foot.addEventListener('click', function (e) {
				if (e.target && e.target.closest('.posb-mode-btn, .posb-deliver-btn, .posb-pay-channel-btn, .posb-pay-btn, .posb-saved-addr-btn, .posb-saved-addr-new')) {
					clearErrMsg();
				}
			});
		}
		if (root) {
			root.addEventListener('click', function (e) {
				if (e.target && e.target.closest('#posMsgClose')) {
					setMsg('', true);
				}
			});
		}
	})();
})();
</script>
