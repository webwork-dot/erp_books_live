<?php
$default_school_id = isset($default_school_id) ? (int)$default_school_id : 0;
$default_school_name = isset($default_school_name) ? (string)$default_school_name : '';
$staff_school_locked = !empty($staff_school_locked);
$pos_vendor_id = isset($pos_vendor_id) ? (int)$pos_vendor_id : 0;
$pos_shipping_charge = isset($pos_shipping_charge) ? (float)$pos_shipping_charge : 60.0;
$placeholder_image = isset($placeholder_image) ? (string)$placeholder_image : base_url('assets/template/img/favicon.png');
$school_label = 'Select school';
if ($default_school_name !== '') {
	$parts = explode(' ', strtolower(preg_replace('/\s+/', ' ', trim($default_school_name))));
	$school_label = implode(' ', array_map(function ($w) {
		return $w === '' ? '' : (strtoupper($w[0]) . strtolower(substr($w, 1)));
	}, $parts));
}
?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
	<symbol id="pos-i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
	<symbol id="pos-i-minus" viewBox="0 0 24 24"><path d="M5 12h14"/></symbol>
	<symbol id="pos-i-truck" viewBox="0 0 24 24"><path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7.5" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/></symbol>
	<symbol id="pos-i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="M12 8v5l3 2"/></symbol>
	<symbol id="pos-i-card" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18M7 14h3"/></symbol>
	<symbol id="pos-i-tag" viewBox="0 0 24 24"><path d="M3 12V4h8l10 10-8 7zM7.5 8h.01"/></symbol>
	<symbol id="pos-i-filter" viewBox="0 0 24 24"><path d="M4 5h16l-6 7.5V19l-4 2v-8.5L4 5z"/></symbol>
</svg>

<div class="pos-sell" id="posSellApp"
	data-vendor="<?php echo (int)$pos_vendor_id; ?>"
	data-school="<?php echo (int)$default_school_id; ?>"
	data-school-locked="<?php echo $staff_school_locked ? '1' : '0'; ?>"
	data-ship="<?php echo htmlspecialchars((string)$pos_shipping_charge); ?>"
	data-placeholder="<?php echo htmlspecialchars($placeholder_image); ?>">

	<section class="pos-sell-catalog" id="posSellCatalog">
		<header class="pos-sell-top">
			<div class="pos-sell-hr">
				<a href="<?php echo base_url('pos-app'); ?>" class="pos-sell-back" id="posSellBack" aria-label="Back to home">
					<svg class="i"><use href="#pos-i-back"/></svg>
				</a>
				<button type="button" class="pos-sell-sel" id="posSellSchoolBtn" title="Choose school"<?php echo $staff_school_locked ? ' disabled' : ''; ?>>
					<span class="pos-sell-sel-ico" aria-hidden="true"><svg class="i"><use href="#pos-i-school"/></svg></span>
					<span class="pos-sell-sel-copy">
						<small>School</small>
						<em id="posSellSchoolLabel"><?php echo htmlspecialchars($school_label); ?></em>
					</span>
					<?php if (!$staff_school_locked): ?>
					<span class="pos-sell-sel-chev" aria-hidden="true"><svg class="i"><use href="#pos-i-down"/></svg></span>
					<?php endif; ?>
				</button>
			</div>
			<div class="pos-sell-hr" style="margin-top:8px">
				<label class="pos-sell-sbox" for="posSellSearch">
					<svg class="i"><use href="#pos-i-search"/></svg>
					<input type="search" id="posSellSearch" placeholder="Book name, SKU or ISBN" autocomplete="off">
				</label>
				<button type="button" class="pos-sell-filter-btn" id="posSellFilterBtn" title="Filters" aria-label="Filters">
					<svg class="i"><use href="#pos-i-filter"/></svg>
					<span class="pos-sell-filter-dot" id="posSellFilterDot" hidden></span>
				</button>
			</div>
			<div class="pos-sell-seg" role="tablist" aria-label="Catalog">
				<button type="button" role="tab" class="is-on" data-tab="sets" id="posSellTabSets" aria-selected="true">Booksets</button>
				<button type="button" role="tab" data-tab="prod" id="posSellTabProd" aria-selected="false">Products</button>
			</div>
		</header>

		<div class="pos-sell-scroll" id="posSellSetsPane">
			<div class="pos-sell-shelf" id="posSellShelf"></div>
		</div>
		<div class="pos-sell-scroll" id="posSellProdPane" hidden>
			<div class="pos-sell-plist" id="posSellPlist"></div>
		</div>

		<div class="pos-sell-cartbar-wrap" id="posSellCartBarWrap" hidden>
			<button type="button" class="pos-btn pos-sell-cartbar-btn" id="posSellCartBar">
				<span class="pos-sell-cartbar-left">
					<svg class="i"><use href="#pos-i-bag"/></svg>
					<span id="posSellCartBarText">0 items</span>
				</span>
				<span class="pos-sell-cartbar-right">Checkout<svg class="i"><use href="#pos-i-right"/></svg></span>
			</button>
		</div>
	</section>

	<aside class="pos-co" id="posSellCheckout" aria-label="Checkout" hidden data-co-step="1">
		<div class="pos-co-ab">
			<button type="button" class="pos-ib" id="posSellCoBack" aria-label="Back">
				<svg class="i"><use href="#pos-i-back"/></svg>
			</button>
			<div class="pos-co-ab-mid">
				<p class="pos-co-ab-eye" id="posSellCoEye">Step 1 of 3</p>
				<h2 id="posSellCoTitle">Review cart</h2>
			</div>
			<button type="button" class="pos-co-link" id="posSellCoClear">Clear</button>
		</div>
		<div class="pos-co-scroll" id="posSellCoScroll">
			<div class="pos-co-cs">
				<section class="pos-co-step" data-co-pane="1" id="posSellStepCart">
					<div class="pos-card" id="posSellLines"></div>
				</section>

				<section class="pos-co-step" data-co-pane="2" id="posSellStepCust" hidden>
				<section class="pos-card pos-co-pad pos-co-cust" id="posSellCust">
					<header class="pos-co-cust-hd">
						<h3><svg class="i"><use href="#pos-i-user"/></svg>Customer</h3>
						<p>Start with the mobile number to find an existing parent.</p>
					</header>
					<label class="pos-f pos-f-phone is-float" id="posSellFPhone">
						<span class="pos-f-phone-wrap">
							<span class="pos-f-prefix" aria-hidden="true">+91</span>
							<span class="pos-f-phone-field">
								<input id="posSellPhone" inputmode="numeric" autocomplete="tel" maxlength="10" placeholder=" ">
								<span class="pos-f-float">Mobile number</span>
							</span>
							<span class="pos-f-phone-ok" id="posSellPhoneOk" hidden aria-hidden="true">
								<svg class="i"><use href="#pos-i-check"/></svg>
							</span>
						</span>
						<em>Enter a 10-digit mobile number</em>
					</label>
					<div class="pos-co-match" id="posSellMatch" hidden></div>
					<div class="pos-co-cust-names" id="posSellNames">
						<label class="pos-f is-float" id="posSellFName">
							<input id="posSellName" autocomplete="name" placeholder=" ">
							<span class="pos-f-float">Parent name</span>
							<em>Enter the parent’s name</em>
						</label>
						<label class="pos-f is-float" id="posSellFStu">
							<input id="posSellStu" autocomplete="off" placeholder=" ">
							<span class="pos-f-float">Student full name</span>
							<em>Enter first name and surname</em>
						</label>
					</div>
					<div class="pos-co-cust-extra-wrap" id="posSellExtraWrap">
						<button type="button" class="pos-co-more" id="posSellMoreBtn">
							<svg class="i"><use href="#pos-i-plus"/></svg>
							<span>Add middle name &amp; roll number</span>
						</button>
						<div class="pos-co-cust-extra" id="posSellMoreF" hidden>
							<label class="pos-f is-float">
								<input id="posSellMid" autocomplete="off" placeholder=" ">
								<span class="pos-f-float">Middle name</span>
							</label>
							<label class="pos-f is-float">
								<input id="posSellRoll" inputmode="numeric" placeholder=" ">
								<span class="pos-f-float">Roll number</span>
							</label>
						</div>
					</div>
				</section>

				<section class="pos-card pos-co-pad" id="posSellPaySec">
					<h3><svg class="i"><use href="#pos-i-cash"/></svg>Payment</h3>
					<div class="pos-pay-ch" id="posSellPayCh" role="radiogroup" aria-label="Payment type"></div>
					<div id="posSellPayMark" hidden>
						<div class="pos-opt pos-opt-tender" id="posSellPays" role="radiogroup" aria-label="Offline tender"></div>
						<div id="posSellPayX"></div>
					</div>
					<div id="posSellPayLater" class="pos-pay-later" hidden>
						<p class="pos-co-hint">Places an unpaid order only. Collect payment when you scan it later. Books cannot be given until then.</p>
					</div>
				</section>

				</section>

				<section class="pos-co-step" data-co-pane="3" id="posSellStepPay" hidden>
				<section class="pos-card pos-co-pad" id="posSellGiveSec">
					<h3><svg class="i"><use href="#pos-i-truck"/></svg>Delivery</h3>
					<p class="pos-co-sublab">Delivering</p>
					<div class="pos-opt pos-opt-when" id="posSellWhen" role="radiogroup" aria-label="Deliver now or later"></div>
					<p class="pos-co-sublab">Order from</p>
					<div class="pos-opt" id="posSellGives" role="radiogroup" aria-label="Where is this order from"></div>
					<div id="posSellStallPick" class="pos-stall-pick" hidden>
						<p class="pos-co-sublab">Which stall</p>
						<div class="pos-stall-list" id="posSellStallList" role="radiogroup" aria-label="Stall"></div>
						<em class="pos-stall-err" id="posSellStallErr">Choose the stall</em>
					</div>
					<p class="pos-co-hint" id="posSellGiveH"></p>
					<div id="posSellAddr" hidden style="margin-top:14px">
						<label class="pos-f is-float is-area" id="posSellFAdd">
							<textarea id="posSellAline" placeholder=" "></textarea>
							<span class="pos-f-float">House, building, area</span>
							<em>Enter the address</em>
						</label>
						<div class="pos-co-two">
							<label class="pos-f is-float" id="posSellFPin">
								<input id="posSellPin" inputmode="numeric" maxlength="6" placeholder=" ">
								<span class="pos-f-float">Pincode</span>
								<em>Enter 6 digits</em>
							</label>
							<label class="pos-f is-float" id="posSellFCity">
								<input id="posSellCity" placeholder=" ">
								<span class="pos-f-float">City</span>
								<em>Enter the city</em>
							</label>
						</div>
						<div class="pos-co-two">
							<label class="pos-f is-float" id="posSellFState">
								<input id="posSellState" value="Maharashtra" placeholder=" ">
								<span class="pos-f-float">State</span>
								<em>Enter the state</em>
							</label>
							<label class="pos-f is-float">
								<input id="posSellLand" placeholder=" ">
								<span class="pos-f-float">Landmark (optional)</span>
							</label>
						</div>
					</div>
				</section>

				<form method="post" id="posSellCcavenueForm" action="<?php echo htmlspecialchars(base_url('pos-books/ccavenue-pay'), ENT_QUOTES, 'UTF-8'); ?>" style="display:none;">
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
					<input type="hidden" name="merchant_param3" value="">
					<input type="hidden" name="merchant_param4" value="">
					<input type="hidden" name="merchant_param5" value="">
					<input type="hidden" name="promo_code" value="">
					<input type="hidden" name="customer_identifier" value="">
					<input type="hidden" name="encRequest" value="">
					<input type="hidden" name="access_code" value="">
				</form>

				<section class="pos-card pos-co-pad pos-co-sum" id="posSellSum"></section>
				</section>
			</div>
		</div>
		<div class="pos-co-pb" id="posSellPayBar"></div>
	</aside>
</div>

<!-- School sheet -->
<div class="pos-sheet-veil" id="posSellSchoolVeil"></div>
<div class="pos-sheet pos-school-sheet" id="posSellSchoolSheet" role="dialog" aria-modal="true" aria-labelledby="posSellSchoolTitle">
	<h2 id="posSellSchoolTitle">Choose school</h2>
	<label class="pos-sbox" for="posSellSchoolFilter">
		<svg class="i"><use href="#pos-i-search"/></svg>
		<input type="search" id="posSellSchoolFilter" placeholder="Search schools" autocomplete="off">
	</label>
	<div class="pos-school-list" id="posSellSchoolList" role="listbox" aria-label="Schools"></div>
	<button type="button" class="pos-btn lite" id="posSellSchoolClose">Close</button>
</div>

<!-- Product filter sheet -->
<div class="pos-sheet-veil" id="posSellFilterVeil"></div>
<div class="pos-sheet pos-product-filter-sheet" id="posSellFilterSheet" role="dialog" aria-modal="true" aria-labelledby="posSellFilterTitle">
	<div class="pos-product-filter-head">
		<h2 id="posSellFilterTitle">Filters</h2>
		<button type="button" class="pos-product-filter-clear" id="posSellFilterClear">Clear</button>
	</div>
	<div class="pos-product-filter-body" id="posSellFilterBody">
		<div id="posSellFilterSets">
			<p class="pos-sell-flt-label">Booksets</p>
			<div class="pos-sell-flt-chips" role="group" aria-label="Booksets">
				<button type="button" class="pos-chip is-on" data-sell-has="" aria-pressed="true">All</button>
				<button type="button" class="pos-chip" data-sell-has="1" aria-pressed="false">With products</button>
				<button type="button" class="pos-chip" data-sell-has="0" aria-pressed="false">Without products</button>
			</div>
		</div>
		<div id="posSellFilterProd" hidden>
			<p class="pos-sell-flt-label">Product type</p>
			<div class="pos-sell-flt-chips" role="group" aria-label="Product type">
				<button type="button" class="pos-chip is-on" data-sell-type="" aria-pressed="true">All</button>
				<button type="button" class="pos-chip" data-sell-type="textbook" aria-pressed="false">Textbooks</button>
				<button type="button" class="pos-chip" data-sell-type="notebook" aria-pressed="false">Notebooks</button>
				<button type="button" class="pos-chip" data-sell-type="stationery" aria-pressed="false">Stationery</button>
				<button type="button" class="pos-chip" data-sell-type="individual" aria-pressed="false">Individual</button>
			</div>
			<label class="pos-sell-flt-stock">
				<input type="checkbox" id="posSellFilterStock">
				<span>In stock only</span>
			</label>
		</div>
	</div>
	<button type="button" class="pos-btn" id="posSellFilterApply">Show results</button>
</div>

<!-- Package sheet -->
<div class="pos-sheet-veil" id="posSellPkgVeil"></div>
<div class="pos-sheet pos-sell-pkg-sheet" id="posSellPkgSheet" role="dialog" aria-modal="true">
	<div class="pos-sell-pkg-sh" id="posSellPkgHead"></div>
	<div class="pos-sell-pkg-scroll" id="posSellPkgBody"></div>
	<div class="pos-sell-pkg-pb" id="posSellPkgFoot"></div>
</div>

<script>
window.POS_SELL_CFG = {
	urls: {
		locations: <?php echo json_encode(base_url('pos-books/locations')); ?>,
		schools: <?php echo json_encode(base_url('pos-books/schools')); ?>,
		booksets: <?php echo json_encode(base_url('pos-books/booksets')); ?>,
		booksetDetail: <?php echo json_encode(base_url('pos-books/bookset-detail/')); ?>,
		search: <?php echo json_encode(base_url('pos-books/search')); ?>,
		customers: <?php echo json_encode(base_url('pos-books/customers')); ?>,
		checkout: <?php echo json_encode(base_url('pos-books/checkout')); ?>,
		pendingOrder: <?php echo json_encode(base_url('pos-books/pending-order')); ?>,
		markPayment: <?php echo json_encode(base_url('pos-books/mark-payment')); ?>,
		editOrder: <?php echo json_encode(base_url('pos-books/edit-order')); ?>,
		updateOrder: <?php echo json_encode(base_url('pos-books/update-order')); ?>,
		orders: <?php echo json_encode(base_url('pos-app/orders')); ?>,
		orderBase: <?php echo json_encode(base_url('pos-app/order/')); ?>,
		home: <?php echo json_encode(base_url('pos-app')); ?>,
		ccavenuePay: <?php echo json_encode(base_url('pos-books/ccavenue-pay')); ?>
	},
	vendorId: <?php echo (int)$pos_vendor_id; ?>,
	schoolId: <?php echo (int)$default_school_id; ?>,
	schoolName: <?php echo json_encode($default_school_name); ?>,
	schoolLocked: <?php echo $staff_school_locked ? 'true' : 'false'; ?>,
	schoolsScoped: <?php echo !empty($sell_schools_scoped) ? 'true' : 'false'; ?>,
	schools: <?php echo json_encode(isset($sell_schools) && is_array($sell_schools) ? $sell_schools : array()); ?>,
	shipping: <?php echo json_encode($pos_shipping_charge); ?>,
	placeholder: <?php echo json_encode($placeholder_image); ?>,
	actorName: <?php echo json_encode(isset($staff_name) ? (string)$staff_name : 'Staff'); ?>,
	locationType: <?php echo json_encode(isset($location_type) ? (string)$location_type : ''); ?>,
	collectOrder: <?php echo json_encode(isset($collect_order) ? (string)$collect_order : ''); ?>,
	editOrder: <?php echo json_encode(isset($edit_order) ? (string)$edit_order : ''); ?>,
	payment: <?php echo json_encode(isset($payment_config) && is_array($payment_config) ? $payment_config : array('configured' => false, 'checkout_method' => '', 'label' => 'Pay Online')); ?>
};
</script>
<script src="<?php echo base_url('assets/js/pos-app-sell.js'); ?>?v=54"></script>
