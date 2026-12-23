/**
 * Standalone POS Sell — catalog + scroll checkout.
 * Does not touch the desktop pos-books counter.
 * Package sheet: unselect items + deliver-later (same idea as POS mockup / order JSON).
 */
(function () {
	'use strict';
	var CFG = window.POS_SELL_CFG || {};
	var urls = CFG.urls || {};
	var SHIP = Number(CFG.shipping) || 0;
	var PLACEHOLDER = CFG.placeholder || '';

	var PAY = CFG.payment || {};
	var S = {
		tab: 'sets',
		school: Number(CFG.schoolId) || 0,
		schoolName: schoolTitle(CFG.schoolName || ''),
		schoolLocked: !!CFG.schoolLocked,
		locationId: 0,
		prodType: '',
		prodStockOnly: false,
		setHas: '', /* '' all, '1' with products, '0' without */
		cart: [],
		payChannel: 'mark', /* online | mark | later */
		pay: 'cash', /* offline tender */
		deliverWhen: '', /* now | later — required on step 3 */
		give: '', /* store | school | stall | home — required origin */
		stallLocationId: 0,
		locations: [],
		got: null,
		disc: 0,
		dt: 'amt',
		discOpen: false,
		draft: null,
		editIdx: null,
		busy: false,
		coStep: 1, /* 1 cart · 2 customer · 3 delivery */
		collectOrderId: '', /* unpaid order collect/mark-payment mode */
		collectMeta: null,
		editOrderId: '', /* edit existing order — cart + delivery, customer locked */
		editMeta: null,
		customerLocked: false
	};

	var CO_STEPS = {
		1: { title: 'Review cart', next: 'Customer' },
		2: { title: 'Customer', next: 'Choose delivery options' },
		3: { title: 'Delivery', next: null }
	};

	var TENDERS = [
		['cash', 'Cash', 'pos-i-cash'],
		['upi', 'UPI Scanner', 'pos-i-qr'],
		['card', 'Card Machine', 'pos-i-card']
	];
	var WHENS = [
		['now', 'Deliver now', 'pos-i-hand'],
		['later', 'Deliver later', 'pos-i-clock']
	];
	var GIVES = [
		['store', 'Store', 'pos-i-store'],
		['school', 'School', 'pos-i-school'],
		['stall', 'Stall', 'pos-i-stall'],
		['home', 'Home', 'pos-i-truck']
	];
	var GN = {
		store: 'Collect at store',
		school: 'Deliver at school',
		stall: 'Collect at stall',
		home: 'Home delivery'
	};
	var ORIGINS = { store: 1, school: 1, stall: 1, home: 1 };

	function $(id) { return document.getElementById(id); }
	function esc(s) {
		return String(s == null ? '' : s)
			.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}
	/** Title-case school names so ALL CAPS DB values look consistent in the UI. */
	function schoolTitle(s) {
		s = String(s == null ? '' : s).trim().replace(/\s+/g, ' ');
		if (!s) return '';
		return s.toLowerCase().replace(/\b([a-z0-9])/g, function (m, c) {
			return c.toUpperCase();
		});
	}
	/** Title-case product/package labels (keeps short ALL-CAPS tokens like JEE, CBSE). */
	function displayTitle(s) {
		s = String(s == null ? '' : s).trim().replace(/\s+/g, ' ');
		if (!s) return '';
		return s.replace(/[A-Za-z][A-Za-z'’-]*/g, function (word) {
			if (word.length <= 3 && word === word.toUpperCase()) return word;
			return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
		});
	}
	function money(n) { return '₹' + (Number(n) || 0).toFixed(2); }
	function inr(n) {
		n = Math.round(Number(n) || 0);
		return '₹' + n.toLocaleString('en-IN');
	}
	function ic(id) {
		return '<svg class="i"><use href="#' + id + '"/></svg>';
	}
	function toast(msg, kind) {
		if (window.posAppToast) window.posAppToast(msg, kind || 'ok');
	}
	function digits() {
		return String(($('posSellPhone') && $('posSellPhone').value) || '').replace(/\D+/g, '').slice(-10);
	}
	function draftKey() {
		return 'pos-sell-draft:v2:' + String(CFG.vendorId || 0);
	}

	function persist() {
		try {
			if (isEditMode() || isCollectMode()) return;
			if (!S.cart.length) {
				localStorage.removeItem(draftKey());
				return;
			}
			localStorage.setItem(draftKey(), JSON.stringify({
				saved_at: Date.now(),
				school: S.school,
				schoolName: S.schoolName,
				cart: S.cart,
				payChannel: S.payChannel,
				pay: S.pay,
				deliverWhen: S.deliverWhen,
				give: S.give,
				stallLocationId: S.stallLocationId
			}));
		} catch (e) {}
	}

	function normalizeGive(g) {
		g = String(g || '').toLowerCase();
		if (g === 'now') return 'store'; /* legacy draft */
		return ORIGINS[g] ? g : '';
	}

	function restore() {
		try {
			var raw = localStorage.getItem(draftKey());
			if (!raw) return;
			var d = JSON.parse(raw);
			if (!d || !Array.isArray(d.cart) || !d.cart.length) return;
			if (d.saved_at && Date.now() - Number(d.saved_at) > 7 * 86400000) {
				localStorage.removeItem(draftKey());
				return;
			}
			S.cart = d.cart;
			if (d.school && !S.schoolLocked) {
				var sid = Number(d.school) || 0;
				var allowed = allowedSchools();
				var ok = !CFG.schoolsScoped || allowed.some(function (s) { return Number(s.id) === sid; });
				if (ok) {
					S.school = sid || S.school;
					S.schoolName = schoolTitle(d.schoolName || S.schoolName);
				}
			}
			if (d.payChannel === 'online' || d.payChannel === 'mark' || d.payChannel === 'later') {
				S.payChannel = (d.payChannel === 'online' && !gatewayConfigured()) ? 'mark' : d.payChannel;
			}
			if (d.pay) S.pay = d.pay;
			if (d.deliverWhen === 'now' || d.deliverWhen === 'later') S.deliverWhen = d.deliverWhen;
			else if (d.give === 'now') S.deliverWhen = 'now';
			/* Legacy “give now” was not an origin — leave empty so stall/store staff default applies */
			if (d.give === 'now') S.give = '';
			else S.give = normalizeGive(d.give);
			if (d.stallLocationId) S.stallLocationId = Number(d.stallLocationId) || 0;
		} catch (e) {}
	}

	function orderLocationId() {
		if (S.give === 'stall' && S.stallLocationId) return Number(S.stallLocationId) || 0;
		return Number(S.locationId) || 0;
	}

	function stallWarehouseId() {
		if (S.give !== 'stall' || !S.stallLocationId) return 0;
		var loc = (S.locations || []).find(function (l) {
			return Number(l.id) === Number(S.stallLocationId);
		});
		return loc ? (Number(loc.location_ref_id) || 0) : 0;
	}

	/** Staff counter type (stall/store/school) → default “order from”. */
	function staffDefaultOrigin() {
		var t = String(CFG.locationType || '').toLowerCase();
		if (t === 'stall' || t === 'store' || t === 'school') return t;
		return '';
	}

	function applyStaffOriginDefault(force) {
		var def = staffDefaultOrigin();
		if (!def) return;
		/* Stall/school/store staff: prefer counter type until cashier picks another origin */
		if (!force && S._originTouched) return;
		if (!force && S.give && S.give !== def && S.give !== 'store') return;
		S.give = def;
		if (def === 'stall') {
			ensureStallLocationSelected();
		} else {
			S.stallLocationId = 0;
		}
	}

	function ensureStallLocationSelected() {
		var locs = S.locations || [];
		if (!locs.length) return;
		if (S.stallLocationId) {
			var ok = locs.some(function (l) { return Number(l.id) === Number(S.stallLocationId); });
			if (ok) return;
		}
		S.stallLocationId = Number(locs[0].id) || 0;
		if (!S.locationId) S.locationId = S.stallLocationId;
	}

	function cartCount() {
		return S.cart.reduce(function (a, l) { return a + (Number(l.q) || 1); }, 0);
	}

	function lineUnit(l) {
		if (l.k === 'prod') return Number(l.p.p) || 0;
		return setPrice(l.d);
	}

	function setPrice(d) {
		if (!d || !d.pk) return 0;
		return d.pk.filter(pkOn).reduce(function (a, p) { return a + pkPrice(p); }, 0);
	}

	function pkOn(p) {
		var items = p.items || [];
		if (items.length) return items.some(function (i) { return i.on; });
		return !!p.on;
	}

	function pkListPrice(p) {
		var items = p.items || [];
		var pkgAmt = Number(p.price) || 0;
		if (pkgAmt > 0) return pkgAmt;
		return items.reduce(function (a, i) {
			return a + (Number(i.p) || 0) * (Number(i.q) || 1);
		}, 0);
	}

	function pkPrice(p) {
		var items = p.items || [];
		if (!items.length) return pkOn(p) ? (Number(p.price) || 0) : 0;
		var sum = items.reduce(function (a, i) {
			return a + (i.on ? (Number(i.p) || 0) * (Number(i.q) || 1) : 0);
		}, 0);
		var pkgAmt = Number(p.price) || 0;
		if (pkgAmt > 0 && items.length && items.every(function (i) { return i.on; })) return pkgAmt;
		return sum;
	}

	function itemLow(i) {
		if (!i || i.stock == null || i.stock === '') return false;
		var stock = Number(i.stock);
		if (isNaN(stock)) return false;
		return stock < (Number(i.q) || 1);
	}

	function itemStockLabel(i) {
		if (!i || i.stock == null || i.stock === '') {
			return '<span class="pos-sell-st is-na">Stock n/a</span>';
		}
		var n = Number(i.stock);
		if (isNaN(n)) return '<span class="pos-sell-st is-na">Stock n/a</span>';
		var need = Math.max(1, Number(i.q) || 1);
		if (n <= 0 || n < need) {
			return '<span class="pos-sell-st is-out">Out of stock</span>';
		}
		if (n <= 5) {
			return '<span class="pos-sell-st is-low">' + n + ' in stock</span>';
		}
		return '<span class="pos-sell-st is-ok">' + n + ' in stock</span>';
	}

	function pkgMakeableFromItems(p) {
		var items = (p.items || []).filter(function (i) { return i.on; });
		if (!items.length) {
			if (p.makeable === null || p.makeable === undefined || p.makeable === '') return null;
			var m = Number(p.makeable);
			return isNaN(m) ? null : m;
		}
		var mq = null;
		var any = false;
		items.forEach(function (i) {
			if (i.stock == null || i.stock === '') return;
			var stock = Number(i.stock);
			if (isNaN(stock)) return;
			any = true;
			var per = Math.floor(stock / Math.max(1, Number(i.q) || 1));
			if (mq === null || per < mq) mq = per;
		});
		return any ? mq : (p.makeable != null && p.makeable !== '' ? Number(p.makeable) : null);
	}

	function pkgStockLabel(p) {
		var mq = pkgMakeableFromItems(p);
		if (mq === null || mq === undefined || isNaN(Number(mq))) {
			return '<span class="pos-sell-st is-na">Stock n/a</span>';
		}
		var n = Number(mq);
		if (n <= 0) return '<span class="pos-sell-st is-out">Out of stock</span>';
		if (n <= 5) return '<span class="pos-sell-st is-low">~' + n + ' sets</span>';
		return '<span class="pos-sell-st is-ok">~' + n + ' sets</span>';
	}

	function setPkgOn(pkg, on) {
		var items = pkg.items || [];
		if (items.length) {
			items.forEach(function (i) {
				i.on = !!on;
				if (!on) {
					i.later = false;
					i.laterNote = '';
				}
			});
		} else {
			pkg.on = !!on;
			if (!on) {
				pkg.later = false;
				pkg.laterNote = '';
			}
		}
	}

	function laterBtn(idAttr, id, pressed, label) {
		return '<button type="button" class="pos-sell-lt" ' + idAttr + '="' + esc(id) + '" aria-pressed="' + !!pressed + '" aria-label="' + esc(label || 'Give later') + '">' +
			ic('pos-i-clock') + '<span>Later</span></button>';
	}

	function collectPkgExtras(d) {
		var unselected = [];
		var later = [];
		(d.pk || []).forEach(function (p) {
			var items = p.items || [];
			if (!items.length) {
				if (!pkOn(p) && p.is === 'mandatory') {
					unselected.push({ kind: 'pkg', id: p.id, n: p.n, from: 'Mandatory', note: p.unselectedNote || '' });
				}
				if (pkOn(p) && p.later) {
					later.push({ kind: 'pkg', id: p.id, n: p.n, from: '', note: p.laterNote || '' });
				}
				return;
			}
			items.forEach(function (i) {
				if (!i.on && p.is === 'mandatory') {
					unselected.push({ kind: 'item', id: i.id, n: i.n, from: p.n, note: i.unselectedNote || '' });
				}
				if (i.on && i.later) {
					later.push({ kind: 'item', id: i.id, pkgId: p.id, n: i.n, from: p.n, note: i.laterNote || '' });
				}
			});
		});
		return { unselected: unselected, later: later };
	}

	function pkgExtrasHtml(d) {
		var x = collectPkgExtras(d);
		var html = '';
		if (x.unselected.length) {
			html += '<div class="pos-sell-sum-block is-off">' +
				'<div class="pos-sell-sum-h">Unselected <span>' + x.unselected.length + '</span></div>' +
				'<ul class="pos-sell-sum-list">' + x.unselected.map(function (row) {
					return '<li><b>' + esc(row.n) + '</b>' +
						(row.from ? '<span>' + esc(row.from) + '</span>' : '') +
					'</li>';
				}).join('') + '</ul>' +
				'<label class="pos-sell-sum-note">Note' +
					'<textarea id="posSellUnselNote" rows="2" placeholder="Why these were left out…">' +
						esc(d.unselectedNote || '') +
					'</textarea>' +
				'</label>' +
			'</div>';
		}
		if (x.later.length) {
			html += '<div class="pos-sell-sum-block is-later">' +
				'<div class="pos-sell-sum-h">Deliver later <span>' + x.later.length + '</span></div>' +
				'<ul class="pos-sell-sum-list">' + x.later.map(function (row) {
					var key = row.kind === 'pkg' ? ('pkg:' + row.id) : ('it:' + row.id);
					return '<li class="has-note">' +
						'<b>' + esc(row.n) + '</b>' +
						(row.from ? '<span>' + esc(row.from) + '</span>' : '') +
						'<label class="pos-sell-sum-note">Note for this ' + (row.kind === 'pkg' ? 'package' : 'book') +
							'<textarea data-later-note="' + esc(key) + '" rows="2" placeholder="When / how this will be given…">' +
								esc(row.note || '') +
							'</textarea>' +
						'</label>' +
					'</li>';
				}).join('') + '</ul>' +
			'</div>';
		}
		return html;
	}

	function savePkgNotesFromDom() {
		var d = S.draft;
		if (!d) return;
		var unEl = $('posSellUnselNote');
		if (unEl) d.unselectedNote = unEl.value;
		var noteMap = {};
		document.querySelectorAll('#posSellPkgBody [data-later-note]').forEach(function (el) {
			noteMap[String(el.getAttribute('data-later-note') || '')] = el.value;
		});
		(d.pk || []).forEach(function (p) {
			var pkgKey = 'pkg:' + p.id;
			if (Object.prototype.hasOwnProperty.call(noteMap, pkgKey)) {
				p.laterNote = noteMap[pkgKey];
			}
			(p.items || []).forEach(function (i) {
				var itKey = 'it:' + i.id;
				if (Object.prototype.hasOwnProperty.call(noteMap, itKey)) {
					i.laterNote = noteMap[itKey];
				}
			});
		});
	}

	function booksetNotesPayload() {
		var bits = [];
		S.cart.forEach(function (l) {
			if (l.k !== 'set' || !l.d) return;
			var u = String(l.d.unselectedNote || '').trim();
			if (u) bits.push('Unselected note: ' + u.replace(/[|·\n]+/g, ' '));
			(l.d.pk || []).forEach(function (p) {
				if (!(p.items || []).length && p.later) {
					var pn = String(p.laterNote || '').trim();
					if (pn) bits.push('Deliver later note (' + String(p.n || 'Package').replace(/[|·\n]+/g, ' ') + '): ' + pn.replace(/[|·\n]+/g, ' '));
					return;
				}
				(p.items || []).forEach(function (i) {
					if (!(i.on && i.later)) return;
					var n = String(i.laterNote || '').trim();
					if (!n) return;
					bits.push('Deliver later note (' + String(i.n || 'Item').replace(/[|·\n]+/g, ' ') + '): ' + n.replace(/[|·\n]+/g, ' '));
				});
			});
		});
		return bits.join(' · ');
	}

	function hasSet() {
		return S.cart.some(function (l) { return l.k === 'set'; });
	}

	function syncCustFields() {
		var withSet = hasSet();
		var stu = $('posSellFStu');
		var names = $('posSellNames');
		var extraWrap = $('posSellExtraWrap');
		var moreBtn = $('posSellMoreBtn');
		var moreF = $('posSellMoreF');
		if (stu) stu.hidden = false;
		if (names) names.classList.add('is-two');
		if (extraWrap) extraWrap.hidden = !withSet;
		if (moreBtn && moreF) {
			moreBtn.hidden = !withSet || !moreF.hidden;
		}
		syncFloatLabels();
	}

	function setPhoneCustomerOk(on) {
		var wrap = document.querySelector('#posSellFPhone .pos-f-phone-wrap');
		var ok = $('posSellPhoneOk');
		if (wrap) wrap.classList.toggle('is-matched', !!on);
		if (ok) ok.hidden = !on;
	}

	function syncFloatLabels(root) {
		var scope = root || document;
		var fields = scope.querySelectorAll ? scope.querySelectorAll('.pos-f.is-float') : [];
		Array.prototype.forEach.call(fields, function (f) {
			var ctrl = f.querySelector('input, textarea, select');
			if (!ctrl) return;
			var filled = f.classList.contains('is-date') || String(ctrl.value || '').length > 0;
			f.classList.toggle('is-filled', filled);
		});
	}

	function bindFloatLabels() {
		var co = $('posSellCheckout') || document;
		co.addEventListener('input', function (e) {
			var f = e.target.closest && e.target.closest('.pos-f.is-float');
			if (f) syncFloatLabels(f.parentNode || co);
		});
		co.addEventListener('change', function (e) {
			var f = e.target.closest && e.target.closest('.pos-f.is-float');
			if (f) syncFloatLabels(f.parentNode || co);
		});
		co.addEventListener('focusin', function (e) {
			var f = e.target.closest && e.target.closest('.pos-f.is-float');
			if (f) f.classList.add('is-focus');
		});
		co.addEventListener('focusout', function (e) {
			var f = e.target.closest && e.target.closest('.pos-f.is-float');
			if (f) {
				f.classList.remove('is-focus');
				syncFloatLabels(f);
			}
		});
		syncFloatLabels(co);
	}

	function totals() {
		if (S.collectMeta && S.collectMeta.order) {
			var payAmt = Number(S.collectMeta.order.payable_amt);
			if (isNaN(payAmt)) payAmt = Number(S.collectMeta.order.total_amt) || 0;
			var pay = Math.round(payAmt);
			return { sub: payAmt, disc: 0, ship: 0, raw: payAmt, pay: pay, round: pay - payAmt };
		}
		var sub = S.cart.reduce(function (a, l) { return a + lineUnit(l) * (Number(l.q) || 1); }, 0);
		var disc = 0; /* POS sell: amount is final — no checkout discount */
		var ship = S.give === 'home' && S.cart.length ? SHIP : 0;
		var raw = sub - disc + ship;
		var pay = Math.round(raw);
		return { sub: sub, disc: disc, ship: ship, raw: raw, pay: pay, round: pay - raw };
	}

	function isCollectMode() {
		return !!S.collectOrderId;
	}

	function isEditMode() {
		return !!S.editOrderId;
	}

	function applyCustomerLock(on) {
		S.customerLocked = !!on;
		var cust = $('posSellCust');
		if (cust) cust.classList.toggle('is-locked', S.customerLocked);
		['posSellPhone', 'posSellName', 'posSellStu', 'posSellMid', 'posSellRoll'].forEach(function (id) {
			var el = $(id);
			if (!el) return;
			el.readOnly = S.customerLocked;
			el.disabled = false;
		});
		var match = $('posSellMatch');
		if (match && S.customerLocked) match.hidden = true;
		var hd = cust && cust.querySelector('.pos-co-cust-hd p');
		if (hd) {
			hd.textContent = S.customerLocked
				? 'Customer is locked for this order. You can still change products and delivery.'
				: 'Start with the mobile number to find an existing parent.';
		}
		var paySec = $('posSellPaySec');
		if (paySec) paySec.hidden = S.customerLocked;
	}

	function compKey(row) {
		if (!row || typeof row !== 'object') return '';
		var eid = Number(row.erp_product_id) || 0;
		if (eid > 0) return 'e' + eid;
		var pid = Number(row.product_id || row.legacy_product_id || row.id) || 0;
		if (pid > 0) return 'p' + pid;
		var n = String(row.display_name || row.product_name || row.n || '').trim().toLowerCase();
		return n ? ('n:' + n) : '';
	}

	function parseOrderPkgJson(it) {
		var raw = it && (it.bookset_packages_json || it.bookset_packages);
		if (!raw) return null;
		var parsed = raw;
		if (typeof raw === 'string') {
			try { parsed = JSON.parse(raw); } catch (e) { return null; }
		}
		return (parsed && typeof parsed === 'object') ? parsed : null;
	}

	function detailPkgsFromItem(it) {
		var pkgs = (it.packages || []).map(function (pkg) {
			var isIt = String(pkg.is_it || 'mandatory').toLowerCase();
			var kind = isIt === 'optional' ? 'optional'
				: (isIt === 'mandatory+optional' || isIt === 'choose' ? 'choose' : 'mandatory');
			var comps = pkg.components || pkg.products || pkg.items || [];
			var items = comps.map(function (p) {
				return {
					id: p.id || p.product_id || p.erp_product_id,
					n: p.display_name || p.product_name || p.name || 'Item',
					q: Number(p.quantity) || 1,
					p: Number(p.unit_price) || 0,
					on: kind === 'mandatory',
					later: false,
					laterNote: '',
					stock: p.qty_available,
					_erp: Number(p.erp_product_id) || 0,
					_pid: Number(p.legacy_product_id || p.product_id) || 0
				};
			});
			return {
				id: pkg.id,
				n: pkg.package_name || pkg.name || 'Package',
				is: kind,
				price: Number(pkg.selling_price != null ? pkg.selling_price : (pkg.package_offer_price != null ? pkg.package_offer_price : pkg.package_price)) || 0,
				on: kind === 'mandatory' && !items.length,
				later: false,
				laterNote: '',
				makeable: (pkg.makeable_qty !== null && pkg.makeable_qty !== undefined) ? pkg.makeable_qty : null,
				items: items
			};
		});
		return pkgs;
	}

	function applySavedPkgState(pkg, saved) {
		if (!pkg) return;
		if (!saved) {
			pkg.on = false;
			(pkg.items || []).forEach(function (i) { i.on = false; i.later = false; });
			return;
		}
		var products = Array.isArray(saved.products) ? saved.products : [];
		var removed = Array.isArray(saved.removed_products) ? saved.removed_products : [];
		var later = Array.isArray(saved.deliver_later_products) ? saved.deliver_later_products : [];
		var onMap = {};
		var offMap = {};
		var laterMap = {};
		var laterNotes = {};
		products.forEach(function (r) { var k = compKey(r); if (k) onMap[k] = true; });
		removed.forEach(function (r) { var k = compKey(r); if (k) offMap[k] = true; });
		later.forEach(function (r) {
			var k = compKey(r);
			if (!k) return;
			laterMap[k] = true;
			onMap[k] = true;
			if (r.note) laterNotes[k] = String(r.note);
		});
		var items = pkg.items || [];
		if (!items.length) {
			pkg.on = true;
			var unitLater = later.some(function (r) {
				return String(r.product_type || '') === 'package' || !compKey(r) || Number(r.product_id) === Number(pkg.id);
			});
			pkg.later = unitLater || (later.length > 0 && !products.length);
			if (pkg.later && later[0] && later[0].note) pkg.laterNote = String(later[0].note);
			return;
		}
		var hasList = products.length || removed.length || later.length;
		items.forEach(function (i) {
			var keys = [
				compKey({ erp_product_id: i._erp, product_id: i._pid, id: i.id, display_name: i.n }),
				compKey({ id: i.id, display_name: i.n }),
				'p' + (Number(i.id) || 0),
				'e' + (Number(i._erp) || 0)
			].filter(Boolean);
			var isOn = false;
			var isLater = false;
			var note = '';
			keys.forEach(function (k) {
				if (onMap[k]) isOn = true;
				if (offMap[k]) isOn = false;
				if (laterMap[k]) { isOn = true; isLater = true; }
				if (laterNotes[k]) note = laterNotes[k];
			});
			if (!hasList) isOn = pkg.is === 'mandatory';
			i.on = isOn;
			i.later = isLater;
			i.laterNote = note;
		});
		pkg.on = items.some(function (i) { return i.on; });
	}

	function fetchBooksetDetail(id) {
		return fetch(urls.booksetDetail + id + '?location_id=' + encodeURIComponent(S.locationId || 0), { credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (!res || res.status !== 'success' || !res.item) return null;
				return res.item;
			})
			.catch(function () { return null; });
	}

	function rebuildCartFromEdit(res) {
		var items = Array.isArray(res.items) ? res.items : [];
		var groups = {};
		var productLines = [];
		items.forEach(function (it) {
			if (!it) return;
			var orderType = String(it.order_type || it.category || '').toLowerCase();
			var j = parseOrderPkgJson(it);
			var isBookset = orderType === 'bookset' || !!it.package_id || !!j || String(it.product_sku || '').indexOf('BOOKSET-') === 0;
			var qty = parseInt(it.product_qty, 10) || 1;
			if (isBookset) {
				var bid = (j && Number(j.bookset_id)) || Number(it.product_id) || Number(it.bookset_id) || 0;
				if (bid <= 0) return;
				if (!groups[bid]) {
					groups[bid] = { id: bid, qty: qty, packages: {}, name: (j && j.bookset_name) || '' };
				}
				groups[bid].qty = Math.max(groups[bid].qty, qty);
				var pkgList = (j && Array.isArray(j.packages)) ? j.packages : [];
				if (!pkgList.length) {
					pkgList = [{
						package_id: Number(it.package_id) || 0,
						package_name: String(it.product_title || '').split(/\s+[—–-]\s+/).slice(1).join(' — ') || 'Package',
						package_price: Number(it.product_price) || 0,
						products: [],
						removed_products: [],
						deliver_later_products: []
					}];
				}
				pkgList.forEach(function (pk) {
					var pid = Number(pk.package_id) || 0;
					var key = pid > 0 ? String(pid) : ('n:' + String(pk.package_name || '').toLowerCase());
					groups[bid].packages[key] = pk;
				});
				if (!groups[bid].name && j && j.bookset_name) groups[bid].name = j.bookset_name;
			} else {
				productLines.push({
					k: 'prod',
					key: 'p:' + (Number(it.product_id) || 0),
					q: qty,
					p: {
						id: Number(it.product_id) || 0,
						n: it.product_title || it.product_name || 'Product',
						p: Number(it.product_price) || 0,
						s: null,
						img: it.thumbnail_img || '',
						type: orderType || ''
					}
				});
			}
		});

		var bids = Object.keys(groups);
		return Promise.all(bids.map(function (bid) {
			return fetchBooksetDetail(bid).then(function (it) {
				var g = groups[bid];
				if (!it) {
					/* Fallback: build a minimal set line from saved packages only */
					var pk = Object.keys(g.packages).map(function (k) {
						var saved = g.packages[k];
						return {
							id: Number(saved.package_id) || 0,
							n: saved.package_name || 'Package',
							is: 'mandatory',
							price: Number(saved.package_offer_price != null ? saved.package_offer_price : saved.package_price) || 0,
							on: true,
							later: false,
							laterNote: '',
							items: (saved.products || []).map(function (pr) {
								return {
									id: pr.id || pr.product_id || pr.erp_product_id,
									n: pr.display_name || pr.product_name || 'Item',
									q: Number(pr.quantity) || 1,
									p: Number(pr.unit_price) || 0,
									on: true,
									later: false,
									laterNote: ''
								};
							})
						};
					});
					pk.forEach(function (p) {
						var saved = g.packages[String(p.id)] || g.packages['n:' + String(p.n || '').toLowerCase()];
						applySavedPkgState(p, saved || { products: p.items, removed_products: [], deliver_later_products: [] });
					});
					return {
						k: 'set',
						key: 'edit:' + bid,
						q: g.qty || 1,
						d: {
							id: Number(bid),
							name: g.name || 'Bookset',
							sn: '',
							board: '',
							cls: '',
							pk: pk,
							need: 0
						}
					};
				}
				var pkgs = detailPkgsFromItem(it);
				pkgs.forEach(function (p) {
					var saved = g.packages[String(p.id)] || null;
					if (!saved) {
						Object.keys(g.packages).forEach(function (k) {
							var s = g.packages[k];
							if (!saved && String(s.package_name || '').toLowerCase() === String(p.n || '').toLowerCase()) saved = s;
						});
					}
					applySavedPkgState(p, saved);
				});
				if (it.school_id && !S.school) {
					S.school = Number(it.school_id) || 0;
					S.schoolName = schoolTitle(it.school_name || S.schoolName);
				}
				return {
					k: 'set',
					key: 'edit:' + bid + ':' + Date.now(),
					q: g.qty || 1,
					d: {
						id: Number(it.id) || Number(bid),
						name: it.bookset_name || g.name || 'Bookset',
						sn: it.school_name || '',
						board: it.board_name || '',
						cls: it.grade_name || it.class_name || '',
						pk: pkgs,
						need: parseInt(it.mandatory_packages, 10) || 0
					}
				};
			});
		})).then(function (setLines) {
			S.cart = setLines.filter(Boolean).concat(productLines);
			rSchoolLabel();
		});
	}

	function setDisplayTitle(d) {
		d = d || {};
		var cls = String(d.cls || '').trim();
		if (cls) {
			if (/^class\s+/i.test(cls)) return cls.replace(/^class\s+/i, 'Class ');
			if (/\d/.test(cls) || cls.length <= 6) return 'Class ' + cls;
			return cls;
		}
		var name = String(d.name || '').trim();
		var school = String(d.sn || '').trim();
		if (school && name) {
			var escRe = school.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
			name = name.replace(new RegExp('^' + escRe + '\\s*', 'i'), '').trim();
		}
		name = name.replace(/\s*book\s*set\s*$/i, '').replace(/^[-–—:,\s]+|[-–—:,\s]+$/g, '').trim();
		if (!name) return 'Bookset';
		if (/^\d/.test(name) || /^(nursery|lkg|ukg)\b/i.test(name)) return (/^class\s+/i.test(name) ? name : 'Class ' + name);
		return name;
	}

	function lineTitle(l) {
		if (l.k === 'prod') return l.p.n;
		return setDisplayTitle(l.d);
	}

	function statusPill(kind, label) {
		return '<span class="pos-co-pill is-' + kind + '">' + esc(label) + '</span>';
	}

	/** Packages → books tree: selected + deliver-later (with amount). Unselected/notes only in summary. */
	function setLineTree(l) {
		if (!l || l.k !== 'set' || !l.d || !l.d.pk) return '';
		var pkgs = (l.d.pk || []).filter(pkOn);
		if (!pkgs.length) return '<p class="pos-co-tree-empty">No packages selected</p>';
		var tree = '<ul class="pos-co-tree">' + pkgs.map(function (p) {
			var allItems = p.items || [];
			var showItems = allItems.filter(function (i) { return i.on; });
			var unitLater = !allItems.length && p.later;
			var pkPriceShow = money(pkPrice(p));
			var its = '';
			if (showItems.length) {
				its = '<ul class="pos-co-its">' + showItems.map(function (i) {
					var lineAmt = (Number(i.p) || 0) * (Number(i.q) || 1);
					var cls = 'pos-co-it' + (i.later ? ' is-later' : '');
					return '<li class="' + cls + '">' +
						'<span class="pos-co-it-n">' +
							'<span class="pos-co-it-title">' + esc(displayTitle(i.n)) +
								(i.q > 1 ? ' <em>×' + i.q + '</em>' : '') +
							'</span>' +
							(i.later ? statusPill('later', 'Later') : '') +
						'</span>' +
						'<span class="num pos-co-it-p">' + money(lineAmt) + '</span>' +
					'</li>';
				}).join('') + '</ul>';
			} else if (unitLater) {
				its = '<p class="pos-co-pk-later">' + statusPill('later', 'Deliver later') + '</p>';
			}
			return '<li class="pos-co-pk' + (unitLater ? ' is-later' : '') + '">' +
				'<div class="pos-co-pk-h">' +
					'<span class="pos-co-pk-n">' + esc(displayTitle(p.n)) +
						(p.is === 'optional' ? statusPill('opt', 'Optional') : '') +
						(unitLater ? statusPill('later', 'Later') : '') +
					'</span>' +
					'<span class="num pos-co-pk-p">' + pkPriceShow + '</span>' +
				'</div>' + its +
			'</li>';
		}).join('') + '</ul>';

		var extras = collectPkgExtras(l.d);
		var foot = '';
		if (extras.unselected.length) {
			foot += '<div class="pos-co-extra is-off">' +
				'<div class="pos-co-extra-h">Unselected <span>' + extras.unselected.length + '</span></div>' +
				'<ul class="pos-co-extra-list">' + extras.unselected.map(function (row) {
					return '<li><b>' + esc(displayTitle(row.n)) + '</b>' +
						(row.from ? '<span>' + esc(displayTitle(row.from)) + '</span>' : '') +
					'</li>';
				}).join('') + '</ul>' +
				(l.d.unselectedNote
					? '<p class="pos-co-extra-note">' + esc(l.d.unselectedNote) + '</p>'
					: '') +
			'</div>';
		}
		if (extras.later.length) {
			foot += '<div class="pos-co-extra is-later">' +
				'<div class="pos-co-extra-h">Deliver later <span>' + extras.later.length + '</span></div>' +
				'<ul class="pos-co-extra-list">' + extras.later.map(function (row) {
					return '<li><b>' + esc(displayTitle(row.n)) + '</b>' +
						(row.from ? '<span>' + esc(displayTitle(row.from)) + '</span>' : '') +
						(row.note ? '<em>' + esc(row.note) + '</em>' : '') +
					'</li>';
				}).join('') + '</ul>' +
			'</div>';
		}
		return tree + foot;
	}

	function setLineSub(l) {
		if (!l || l.k !== 'set' || !l.d) return '';
		var extras = collectPkgExtras(l.d);
		var onCount = 0;
		(l.d.pk || []).filter(pkOn).forEach(function (p) {
			var items = p.items || [];
			if (!items.length) {
				onCount += 1;
				return;
			}
			items.forEach(function (i) { if (i.on) onCount++; });
		});
		var bits = [];
		bits.push(onCount + (onCount === 1 ? ' item' : ' items'));
		if (extras.unselected.length) bits.push(extras.unselected.length + ' unselected');
		if (extras.later.length) bits.push(extras.later.length + ' later');
		return bits.join(' · ');
	}

	function setLineSubHtml(l) {
		if (!l || l.k !== 'set' || !l.d) return '';
		var extras = collectPkgExtras(l.d);
		var onCount = 0;
		(l.d.pk || []).filter(pkOn).forEach(function (p) {
			var items = p.items || [];
			if (!items.length) { onCount += 1; return; }
			items.forEach(function (i) { if (i.on) onCount++; });
		});
		return '<p class="pos-co-li-sub">' +
			'<span>' + onCount + (onCount === 1 ? ' item' : ' items') + '</span>' +
			(extras.unselected.length ? statusPill('off', extras.unselected.length + ' unselected') : '') +
			(extras.later.length ? statusPill('later', extras.later.length + ' later') : '') +
		'</p>';
	}

	/* ---------- Catalog render ---------- */
	function rSchoolLabel() {
		var lab = $('posSellSchoolLabel');
		if (lab) lab.textContent = S.schoolName ? schoolTitle(S.schoolName) : 'Select school';
	}

	function rCartBar() {
		var wrap = $('posSellCartBarWrap');
		var text = $('posSellCartBarText');
		var n = cartCount();
		var t = totals();
		if (!wrap) return;
		if (n <= 0) {
			wrap.hidden = true;
			document.body.classList.remove('pos-sell-has-cart');
			return;
		}
		wrap.hidden = false;
		document.body.classList.add('pos-sell-has-cart');
		if (text) {
			text.innerHTML = n + (n === 1 ? ' item' : ' items') + ', <b class="num">' + money(t.pay) + '</b>';
		}
		persist();
	}

	function cov(txt, id) {
		var short = String(txt || '').replace(/^class\s+/i, '');
		var isWide = short.length > 3 || !/\d/.test(short);
		var covTxt = isWide ? short.slice(0, 4) : short.replace(/[^\dA-Za-z]/g, '').slice(0, 2);
		if (!covTxt) covTxt = '·';
		var c = Math.abs(Number(id) || 0) % 7;
		return '<span class="pos-sell-cov c' + c + (isWide ? ' w' : '') + '" aria-hidden="true">' + esc(covTxt) + '</span>';
	}

	function makeableHtml(qty) {
		if (qty === null || qty === undefined || qty === '') {
			return '<span class="pos-sell-mk is-na" title="Stock n/a">Stock n/a</span>';
		}
		var n = Number(qty);
		if (isNaN(n)) return '<span class="pos-sell-mk is-na">Stock n/a</span>';
		if (n <= 0) {
			return '<span class="pos-sell-mk is-out" title="Out of stock">Out of stock</span>';
		}
		var cls = n <= 5 ? 'is-low' : 'is-ok';
		return '<span class="pos-sell-mk ' + cls + '" title="Can make ~' + n + ' from warehouse stock">~' + n + ' sets</span>';
	}

	function rShelf(items) {
		var box = $('posSellShelf');
		if (!box) return;
		if (!S.school) {
			box.innerHTML = '<div class="pos-sell-empty">' +
				'<div class="pos-sell-empty-ico" aria-hidden="true">' + ic('pos-i-school') + '</div>' +
				'<b>Select a school</b>' +
				'<span>Choose a school above to load booksets</span>' +
			'</div>';
			return;
		}
		if (!items || !items.length) {
			box.innerHTML = '<div class="pos-sell-empty">' +
				'<div class="pos-sell-empty-ico" aria-hidden="true">' + ic('pos-i-bag') + '</div>' +
				'<b>No booksets found</b>' +
				'<span>Try another school or search</span>' +
			'</div>';
			return;
		}
		var count = items.length;
		var head = '<div class="pos-sell-bs-bar">' +
			'<span>Step 1 · ' + count + (count === 1 ? ' bookset' : ' booksets') + '</span>' +
			'<span>Select one</span>' +
		'</div>';
		box.innerHTML = head + items.map(function (it) {
			var title = String(it.bookset_name || ('Bookset #' + it.id)).trim();
			var board = String(it.board_name || '').trim();
			var grade = String(it.grade_name || '').trim();
			var metaBits = [];
			if (board) metaBits.push(board);
			if (grade) metaBits.push(grade);
			var hasProducts = Number(it.has_products) === 1;
			var kind = hasProducts ? 'With products' : 'Without products';
			var makeable = (it.makeable_qty !== null && it.makeable_qty !== undefined) ? it.makeable_qty : null;
			var inCart = S.cart.filter(function (l) {
				return l.k === 'set' && String(l.d.id) === String(it.id);
			}).reduce(function (a, l) { return a + l.q; }, 0);
			return '<button type="button" class="pos-sell-cl' + (inCart ? ' in' : '') + '" data-bsid="' + it.id + '">' +
				'<span class="pos-sell-cl-main">' +
					'<span class="pos-sell-cl-copy">' +
						'<span class="pos-sell-cl-title">' +
							'<span class="pos-sell-cl-name">' + esc(displayTitle(title)) + '</span>' +
							(inCart ? '<span class="pos-sell-q" aria-label="' + inCart + ' in cart">' + inCart + '</span>' : '') +
						'</span>' +
						'<span class="pos-sell-cl-meta">' +
							'<span class="pos-sell-cl-badge' + (hasProducts ? '' : ' is-plain') + '">' + esc(kind) + '</span>' +
							(metaBits.length ? '<span class="pos-sell-cl-sub">' + esc(metaBits.join(' · ')) + '</span>' : '') +
							(hasProducts ? makeableHtml(makeable) : '') +
						'</span>' +
					'</span>' +
					'<span class="pos-sell-cl-right">' +
						'<span class="pos-sell-cl-view">View</span>' +
					'</span>' +
				'</span>' +
			'</button>';
		}).join('');
	}

	function isFaviconImg(url) {
		var u = String(url || '').toLowerCase();
		if (!u) return false;
		if (PLACEHOLDER && u === String(PLACEHOLDER).toLowerCase()) return true;
		return /favicon|vendors_logos|\/logo|placeholder|default[-_]?product/.test(u);
	}

	function prodThumb(url, letter, idx) {
		if (!url) {
			return '<span class="pos-sell-cov c' + ((idx || 0) % 7) + '">' + esc(letter || '?') + '</span>';
		}
		var fb = isFaviconImg(url) ? ' class="is-favicon-fallback"' : '';
		return '<img src="' + esc(url) + '" alt="" loading="lazy"' + fb + '>';
	}

	function prodQtyStep(id, q, name) {
		return '<div class="pos-step">' +
			'<button type="button" data-pq="' + esc(id) + '" data-d="-1" aria-label="One less ' + esc(name || '') + '">' + ic('pos-i-minus') + '</button>' +
			'<b class="num">' + q + '</b>' +
			'<button type="button" data-pq="' + esc(id) + '" data-d="1" aria-label="One more ' + esc(name || '') + '">' + ic('pos-i-plus') + '</button>' +
		'</div>';
	}

	function rProducts(items) {
		var box = $('posSellPlist');
		if (!box) return;
		if (!items || !items.length) {
			box.innerHTML = '<div class="pos-sell-empty"><b>No products</b><span>Try another search</span></div>';
			return;
		}
		box.innerHTML = items.map(function (it, idx) {
			var qty = Number(it.qty_available) || 0;
			var img = it.image_url || PLACEHOLDER;
			var inCart = S.cart.filter(function (l) {
				return l.k === 'prod' && String(l.p.id) === String(it.id);
			}).reduce(function (a, l) { return a + l.q; }, 0);
			var letter = String(it.product_name || '?').charAt(0).toUpperCase();
			var name = it.product_name || 'Product';
			return '<div class="pos-sell-pr' + (inCart ? ' in' : '') + '" data-pid="' + it.id + '">' +
				'<span class="pos-sell-pr-media">' + prodThumb(img, letter, idx) + '</span>' +
				'<span class="pos-sell-pr-body">' +
					'<b class="pos-sell-pr-name">' + esc(name) + '</b>' +
					'<span class="pos-sell-pr-meta">' +
						'<span class="pos-sell-pr-price num">' + money(it.selling_price) + '</span>' +
						'<span class="pos-sell-pr-stock' + (qty <= 0 ? ' no' : '') + '">' + (qty > 0 ? qty + ' in stock' : 'No stock') + '</span>' +
					'</span>' +
				'</span>' +
				(inCart
					? prodQtyStep(it.id, inCart, name)
					: '<button type="button" class="pos-sell-pr-add" data-padd="' + it.id + '" aria-label="Add ' + esc(name) + '">' + ic('pos-i-plus') + '</button>') +
			'</div>';
		}).join('');
	}

	function loadBooksets() {
		var box = $('posSellShelf');
		if (!S.school) {
			rShelf([]);
			return;
		}
		if (box) box.innerHTML = '<div class="pos-sell-empty"><span>Loading…</span></div>';
		var qs = '?school_id=' + encodeURIComponent(S.school) +
			'&location_id=' + encodeURIComponent(S.locationId) +
			'&q=' + encodeURIComponent(($('posSellSearch') && S.tab === 'sets' ? $('posSellSearch').value : '') || '') +
			((S.setHas === '0' || S.setHas === '1') ? '&has_products=' + encodeURIComponent(S.setHas) : '');
		fetch(urls.booksets + qs, { credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				rShelf((res && res.items) || []);
			})
			.catch(function () {
				if (box) box.innerHTML = '<div class="pos-sell-empty"><b>Failed to load</b></div>';
			});
	}

	var searchTimer = null;

	function syncFilterBtn() {
		var btn = $('posSellFilterBtn');
		var dot = $('posSellFilterDot');
		if (!btn) return;
		btn.hidden = false;
		var active = S.tab === 'sets'
			? (S.setHas === '0' || S.setHas === '1')
			: !!(S.prodType || S.prodStockOnly);
		if (dot) dot.hidden = !active;
		btn.classList.toggle('is-active', active);
		var label = S.tab === 'sets' ? 'Bookset filters' : 'Product filters';
		btn.title = label;
		btn.setAttribute('aria-label', label);
	}

	var filterDraft = { type: '', stock: false, has: '' };

	function syncFilterSheetUi() {
		var sets = $('posSellFilterSets');
		var prod = $('posSellFilterProd');
		if (sets) sets.hidden = S.tab !== 'sets';
		if (prod) prod.hidden = S.tab !== 'prod';
		var typeChips = document.querySelectorAll('#posSellFilterProd [data-sell-type]');
		typeChips.forEach(function (chip) {
			var on = String(chip.getAttribute('data-sell-type') || '') === String(filterDraft.type || '');
			chip.classList.toggle('is-on', on);
			chip.setAttribute('aria-pressed', on ? 'true' : 'false');
		});
		var hasChips = document.querySelectorAll('#posSellFilterSets [data-sell-has]');
		hasChips.forEach(function (chip) {
			var on = String(chip.getAttribute('data-sell-has') || '') === String(filterDraft.has || '');
			chip.classList.toggle('is-on', on);
			chip.setAttribute('aria-pressed', on ? 'true' : 'false');
		});
		var stock = $('posSellFilterStock');
		if (stock) stock.checked = !!filterDraft.stock;
	}

	function liftSheet(sheet, veil) {
		if (!sheet) return;
		if (veil) document.body.appendChild(veil);
		document.body.appendChild(sheet);
	}

	function openFilterSheet() {
		filterDraft.type = S.prodType || '';
		filterDraft.stock = !!S.prodStockOnly;
		filterDraft.has = S.setHas || '';
		syncFilterSheetUi();
		var sheet = $('posSellFilterSheet');
		var veil = $('posSellFilterVeil');
		liftSheet(sheet, veil);
		if (sheet) sheet.classList.add('open');
		if (veil) veil.classList.add('open');
	}

	function closeFilterSheet() {
		var sheet = $('posSellFilterSheet');
		var veil = $('posSellFilterVeil');
		if (sheet) sheet.classList.remove('open');
		if (veil) veil.classList.remove('open');
	}

	function loadProducts() {
		var box = $('posSellPlist');
		var q = ($('posSellSearch') && $('posSellSearch').value) || '';
		if (box) box.innerHTML = '<div class="pos-sell-empty"><span>Loading…</span></div>';
		var qs = '?q=' + encodeURIComponent(q) +
			'&location_id=' + encodeURIComponent(S.locationId) +
			'&limit=80' +
			(S.prodType ? '&type=' + encodeURIComponent(S.prodType) : '') +
			(S.prodStockOnly ? '&in_stock_only=1' : '');
		fetch(urls.search + qs, { credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				var items = (res && (res.items || res.products)) || [];
				rProducts(items);
				if (box) box._items = items;
			})
			.catch(function () {
				if (box) box.innerHTML = '<div class="pos-sell-empty"><b>Failed to load</b></div>';
			});
	}

	function setTab(tab) {
		S.tab = tab;
		var sets = $('posSellSetsPane');
		var prod = $('posSellProdPane');
		var tSets = $('posSellTabSets');
		var tProd = $('posSellTabProd');
		if (sets) sets.hidden = tab !== 'sets';
		if (prod) prod.hidden = tab !== 'prod';
		if (tSets) {
			tSets.classList.toggle('is-on', tab === 'sets');
			tSets.setAttribute('aria-selected', tab === 'sets' ? 'true' : 'false');
		}
		if (tProd) {
			tProd.classList.toggle('is-on', tab === 'prod');
			tProd.setAttribute('aria-selected', tab === 'prod' ? 'true' : 'false');
		}
		syncFilterBtn();
		if (tab === 'prod') loadProducts();
		else loadBooksets();
	}

	/* ---------- Package sheet (unselect + deliver later) ---------- */
	function openPkgSheet(detail) {
		S.draft = detail;
		if (detail.unselectedNote == null) detail.unselectedNote = '';
		(detail.pk || []).forEach(function (p) {
			var items = p.items || [];
			if (!items.length) {
				p.on = p.is === 'mandatory' ? true : !!p.on;
				if (p.later == null) p.later = false;
				if (p.laterNote == null) p.laterNote = '';
				return;
			}
			items.forEach(function (i) {
				if (p.is === 'mandatory') i.on = true;
				else if (i.on == null) i.on = false;
				if (i.later == null) i.later = false;
				if (i.laterNote == null) i.laterNote = '';
			});
		});
		rPkg();
		var sheet = $('posSellPkgSheet');
		var veil = $('posSellPkgVeil');
		liftSheet(sheet, veil);
		if (sheet) sheet.classList.add('open');
		if (veil) veil.classList.add('open');
	}

	function closePkgSheet() {
		var sheet = $('posSellPkgSheet');
		var veil = $('posSellPkgVeil');
		if (sheet) sheet.classList.remove('open');
		if (veil) veil.classList.remove('open');
		S.draft = null;
	}

	function editSetLine(idx) {
		var l = S.cart[Number(idx)];
		if (!l || l.k !== 'set' || !l.d) return;
		S.editIdx = Number(idx);
		openPkgSheet(JSON.parse(JSON.stringify(l.d)));
	}

	function rPkg() {
		var d = S.draft;
		if (!d) return;
		savePkgNotesFromDom();
		var head = $('posSellPkgHead');
		var body = $('posSellPkgBody');
		var foot = $('posSellPkgFoot');
		var grade = d.cls || d.grade_name || '';
		if (head) {
			head.innerHTML = cov(grade || d.name, d.id) +
				'<h2>' + esc(d.name) + '<p>' + esc(d.sn || '') + (d.board ? ', ' + esc(d.board) : '') + '</p></h2>' +
				'<button type="button" class="pos-ib" id="posSellPkgClose" aria-label="Close">' + ic('pos-i-x') + '</button>';
		}
		var mandatory = [];
		var choose = [];
		var optional = [];
		(d.pk || []).forEach(function (p) {
			if (p.is === 'optional') optional.push(p);
			else if (p.is === 'choose' || p.is === 'mandatory+optional') choose.push(p);
			else mandatory.push(p);
		});
		var need = Number(d.need) || 0;
		var html = '';
		function pkgCard(p, role) {
			var on = pkOn(p);
			var nItems = (p.items || []).length;
			var onCount = (p.items || []).filter(function (i) { return i.on; }).length;
			var laterCount = (p.items || []).filter(function (i) { return i.on && i.later; }).length;
			var offCount = nItems ? (nItems - onCount) : 0;
			var metaBits = [];
			if (nItems > 0) {
				metaBits.push(nItems + (nItems === 1 ? ' product' : ' products'));
				if (on && offCount) metaBits.push(offCount + ' unselected');
				if (on && laterCount) metaBits.push(laterCount + ' later');
			}
			if (p.is === 'optional') metaBits.push('Optional');
			if (on && !nItems && p.later) metaBits.push('Deliver later');
			var meta = metaBits.join(' · ');
			var pkgStock = pkgStockLabel(p);
			var itemsHtml = '';
			if (on && nItems) {
				itemsHtml = '<ul class="pos-sell-tree" role="group" aria-label="' + esc(p.n) + ' products">' +
					(p.items || []).map(function (i) {
						var stateBit = !i.on
							? '<span class="pos-sell-nm-off">Unselected</span>'
							: (i.later ? '<span class="pos-sell-nm-later">Deliver later</span>' : '');
						var qtyBit = i.q > 1 ? (i.q + ' × ' + money(i.p)) : '';
						var sub = [qtyBit, itemStockLabel(i), stateBit].filter(Boolean).join(' · ');
						return '<li class="pos-sell-tree-node' + (i.on ? '' : ' is-off') + (i.later ? ' is-later' : '') + (itemLow(i) ? ' is-oos' : '') + '">' +
							'<div class="pos-sell-it">' +
								'<div class="pos-sell-tg' + (i.on ? ' on' : '') + (i.later ? ' is-later' : '') + '" data-it="' + esc(i.id) + '" role="checkbox" aria-checked="' + !!i.on + '" tabindex="0">' +
									'<span class="pos-sell-box">' + (i.on ? ic('pos-i-check') : '') + '</span>' +
									'<span class="pos-sell-nm">' +
										'<span class="pos-sell-nm-t">' + esc(displayTitle(i.n)) + '</span>' +
										(sub ? '<span class="pos-sell-nm-m">' + sub + '</span>' : '') +
									'</span>' +
									'<span class="pos-sell-pk-side">' +
										'<span class="num pos-sell-pk-amt">' + money((Number(i.p) || 0) * (Number(i.q) || 1)) + '</span>' +
										(i.on
											? '<button type="button" class="pos-sell-lt" data-it-lt="' + esc(i.id) + '" aria-pressed="' + !!i.later + '" aria-label="Give ' + esc(i.n) + ' later">' +
												ic('pos-i-clock') + '<span>Later</span></button>'
											: '<span class="pos-sell-lt pos-sell-lt-ph" aria-hidden="true"></span>') +
									'</span>' +
								'</div>' +
							'</div>' +
						'</li>';
					}).join('') +
				'</ul>';
			}
			var unitLater = on && !nItems
				? laterBtn('data-pk-lt', p.id, p.later, 'Give ' + p.n + ' later')
				: '';
			return '<div class="pos-card pos-sell-pk-card' + (on ? ' is-open' : '') + (on && p.later && !nItems ? ' is-later' : '') + '">' +
				'<div class="pos-sell-pk' + (on ? ' on' : '') + '" data-pk="' + esc(p.id) + '" role="' + role + '" aria-checked="' + on + '" aria-expanded="' + (on && nItems > 0) + '" tabindex="0">' +
					'<div class="pos-sell-pk-row">' +
						'<span class="pos-sell-box' + (role === 'radio' ? ' r' : '') + '">' + (on ? ic('pos-i-check') : '') + '</span>' +
						'<span class="pos-sell-pk-copy">' +
							'<span class="pos-sell-pk-n">' + esc(displayTitle(p.n)) + '</span>' +
							'<span class="pos-sell-pk-m">' +
								(meta ? esc(meta) + ' · ' : '') + pkgStock +
							'</span>' +
						'</span>' +
						'<span class="pos-sell-pk-side">' +
							'<span class="num pos-sell-pk-amt">' + money(on ? pkPrice(p) : pkListPrice(p)) + '</span>' +
							unitLater +
						'</span>' +
					'</div>' +
				'</div>' + itemsHtml +
			'</div>';
		}
		var outOfStock = (d.pk || []).reduce(function (acc, p) {
			return acc.concat((p.items || []).filter(function (i) { return i.on && itemLow(i) && !i.later; }));
		}, []);
		if (outOfStock.length) {
			html += '<div class="pos-sell-note">' +
				'<span>' + (outOfStock.length === 1 ? '1 item has' : outOfStock.length + ' items have') +
				' no stock. You can still sell.</span>' +
				'<button type="button" id="posSellAllLater">Give later</button>' +
			'</div>';
		}
		if (mandatory.length) {
			html += '<div class="pos-sell-sec">Mandatory</div>';
			mandatory.forEach(function (p) { html += pkgCard(p, 'checkbox'); });
		}
		if (choose.length) {
			html += '<div class="pos-sell-sec">Choose ' + need + '</div>';
			choose.forEach(function (p) { html += pkgCard(p, need === 1 ? 'radio' : 'checkbox'); });
		}
		if (optional.length) {
			html += '<div class="pos-sell-sec">Optional</div>';
			optional.forEach(function (p) { html += pkgCard(p, 'checkbox'); });
		}
		html += pkgExtrasHtml(d);
		if (body) body.innerHTML = html || '<div class="pos-sell-empty"><span>No packages</span></div>';
		var allLaterBtn = $('posSellAllLater');
		if (allLaterBtn) {
			allLaterBtn.onclick = function () {
				savePkgNotesFromDom();
				(S.draft.pk || []).forEach(function (p) {
					(p.items || []).forEach(function (i) {
						if (i.on && itemLow(i)) i.later = true;
					});
					if (!(p.items || []).length && pkOn(p) && itemLow({ stock: null })) { /* no-op */ }
				});
				rPkg();
			};
		}

		var selChoose = choose.filter(pkOn).length;
		var onAny = (d.pk || []).some(pkOn);
		var ok = onAny && (!choose.length || selChoose === need || (need <= 0 && selChoose >= 0));
		if (choose.length && need > 0) ok = onAny && selChoose === need;
		else if (!choose.length) ok = onAny;

		if (foot) {
			foot.innerHTML = '<p>Total<b class="num">' + money(setPrice(d)) + '</b></p>' +
				'<button type="button" class="pos-btn" id="posSellPkgAdd"' + (ok ? '' : ' disabled') + '>' +
				(ok ? 'Add to cart' : (choose.length && need ? 'Choose ' + need : 'Pick a package')) +
				'</button>';
		}
		var closeBtn = $('posSellPkgClose');
		if (closeBtn) closeBtn.onclick = function () {
			S.editIdx = null;
			closePkgSheet();
		};
		var addBtn = $('posSellPkgAdd');
		if (addBtn) {
			if (S.editIdx != null && ok) addBtn.textContent = 'Update cart';
			addBtn.onclick = function () {
				if (addBtn.disabled) return;
				var editing = S.editIdx != null;
				putSet();
				closePkgSheet();
				toast((d.name || 'Bookset') + (editing ? ' updated' : ' added'));
				rSell();
			};
		}
	}

	function putSet() {
		var d = S.draft;
		if (!d) return;
		savePkgNotesFromDom();
		var key = JSON.stringify([d.id, (d.pk || []).map(function (p) {
			return (p.items || []).length
				? (p.items || []).map(function (i) { return [!!i.on, !!i.later]; })
				: [!!p.on, !!p.later];
		})]);
		var payload = { k: 'set', key: key, d: JSON.parse(JSON.stringify(d)), q: 1 };
		if (S.editIdx != null && S.cart[S.editIdx] && S.cart[S.editIdx].k === 'set') {
			payload.q = S.cart[S.editIdx].q || 1;
			S.cart[S.editIdx] = payload;
			S.editIdx = null;
			return;
		}
		var same = S.cart.find(function (l) { return l.key === key; });
		if (same) same.q++;
		else S.cart.push(payload);
	}

	function loadBooksetDetail(id) {
		fetch(urls.booksetDetail + id + '?location_id=' + encodeURIComponent(S.locationId), { credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (!res || res.status !== 'success' || !res.item) {
					toast('Failed to load bookset', 'error');
					return;
				}
				var it = res.item;
				var pkgs = (it.packages || []).map(function (pkg) {
					var isIt = String(pkg.is_it || 'mandatory').toLowerCase();
					var kind = isIt === 'optional' ? 'optional'
						: (isIt === 'mandatory+optional' || isIt === 'choose' ? 'choose' : 'mandatory');
					var comps = pkg.components || pkg.products || pkg.items || [];
					var items = comps.map(function (p) {
						return {
							id: p.id || p.product_id || p.erp_product_id,
							n: p.display_name || p.product_name || p.name || 'Item',
							q: Number(p.quantity) || 1,
							p: Number(p.unit_price) || 0,
							on: kind === 'mandatory',
							later: false,
							laterNote: '',
							stock: p.qty_available
						};
					});
					return {
						id: pkg.id,
						n: pkg.package_name || pkg.name || 'Package',
						is: kind,
						price: Number(pkg.selling_price != null ? pkg.selling_price : (pkg.package_offer_price != null ? pkg.package_offer_price : pkg.package_price)) || 0,
						on: kind === 'mandatory' && !items.length,
						later: false,
						laterNote: '',
						makeable: (pkg.makeable_qty !== null && pkg.makeable_qty !== undefined) ? pkg.makeable_qty : null,
						items: items
					};
				});
				var need = parseInt(it.mandatory_packages, 10) || 0;
				openPkgSheet({
					id: it.id,
					name: it.bookset_name || ('Bookset #' + it.id),
					sn: S.schoolName,
					board: it.board_name || '',
					cls: it.grade_name || '',
					need: need,
					pk: pkgs
				});
			})
			.catch(function () { toast('Network error', 'error'); });
	}

	function addProduct(it) {
		var line = S.cart.find(function (l) { return l.k === 'prod' && String(l.p.id) === String(it.id); });
		if (line) line.q++;
		else {
			S.cart.push({
				k: 'prod',
				q: 1,
				p: {
					id: it.id,
					n: it.product_name,
					p: Number(it.selling_price) || 0,
					s: it.qty_available,
					img: it.image_url || '',
					type: it.type || ''
				}
			});
		}
		toast('Added to cart');
		rSell();
	}

	/* ---------- Checkout ---------- */
	function setCoStep(step) {
		var next = Math.max(1, Math.min(3, Number(step) || 1));
		var changed = next !== S.coStep;
		S.coStep = next;
		var co = $('posSellCheckout');
		if (co) co.setAttribute('data-co-step', String(S.coStep));
		document.querySelectorAll('#posSellCheckout [data-co-pane]').forEach(function (pane) {
			var n = Number(pane.getAttribute('data-co-pane'));
			pane.hidden = n !== S.coStep;
		});
		var meta = CO_STEPS[S.coStep] || {};
		var title = $('posSellCoTitle');
		if (title) {
			if (isCollectMode()) {
				title.textContent = S.coStep === 2 ? 'Mark payment' : ('Order #' + (S.collectOrderId || ''));
			} else if (isEditMode()) {
				title.textContent = S.coStep === 1 ? 'Edit items' : (S.coStep === 2 ? 'Customer' : 'Delivery');
			} else {
				title.textContent = meta.title || 'Checkout';
			}
		}
		var eye = $('posSellCoEye');
		if (eye) {
			if (isCollectMode()) {
				eye.textContent = 'Collect · #' + (S.collectOrderId || '');
			} else if (isEditMode()) {
				eye.textContent = 'Edit · #' + (S.editOrderId || '');
			} else {
				eye.textContent = 'Step ' + S.coStep + ' of 3';
			}
		}
		var clearBtn = $('posSellCoClear');
		if (clearBtn) clearBtn.textContent = isEditMode() ? 'Cancel' : 'Clear';
		if (changed) {
			var scroll = $('posSellCoScroll');
			if (scroll) scroll.scrollTop = 0;
			if (S.coStep === 2 && !isEditMode()) {
				setTimeout(function () {
					var phone = $('posSellPhone');
					if (phone) {
						phone.focus();
						if (typeof phone.select === 'function' && phone.value) phone.select();
					}
				}, 60);
			}
		}
	}

	function openCheckout() {
		if (!S.cart.length && !isCollectMode() && !isEditMode()) return;
		document.body.classList.add('pos-sell-checkout-open');
		var co = $('posSellCheckout');
		if (co) {
			co.hidden = false;
			co.classList.add('open');
		}
		S.coStep = 0;
		setCoStep(isCollectMode() ? 2 : 1);
		rCheckout();
	}

	function closeCheckout() {
		document.body.classList.remove('pos-sell-checkout-open');
		S.coStep = 1;
		var co = $('posSellCheckout');
		if (co) {
			co.classList.remove('open');
			co.hidden = true;
		}
	}

	function coBack() {
		if (S.coStep > 1) {
			setCoStep(S.coStep - 1);
			rCheckout();
			return;
		}
		closeCheckout();
	}

	function coNext() {
		if (isCollectMode()) {
			if (!validateCustomer()) return;
			placeCollectPayment();
			return;
		}
		if (S.coStep === 1) {
			if (!S.cart.length) {
				toast('Add items to the cart first', 'error');
				return;
			}
			setCoStep(2);
			rCheckout();
			return;
		}
		if (S.coStep === 2) {
			if (!validateCustomer()) return;
			setCoStep(3);
			rCheckout();
			return;
		}
		placeOrder();
	}

	function validateCustomer() {
		if (isEditMode() && S.customerLocked) {
			['posSellFPhone', 'posSellFName', 'posSellFStu'].forEach(function (id) {
				var el = $(id);
				if (el) el.classList.remove('bad');
			});
			return true;
		}
		var bad = [];
		function mark(id, ok) {
			var el = $(id);
			if (!el) return;
			el.classList.toggle('bad', !ok);
			if (!ok) bad.push(id);
		}
		mark('posSellFPhone', digits().length === 10);
		mark('posSellFName', !!(($('posSellName') && $('posSellName').value.trim())));
		var stu = (($('posSellStu') && $('posSellStu').value) || '').trim().split(/\s+/).filter(Boolean);
		mark('posSellFStu', stu.length > 1 && !!stu[0] && !!stu[1]);
		if (bad.length) {
			setCoStep(2);
			var f = $(bad[0]);
			if (f) {
				f.scrollIntoView({ block: 'center' });
				var inp = f.querySelector('input,textarea');
				if (inp) inp.focus();
			}
			toast('Check customer details', 'error');
			return false;
		}
		return true;
	}

	function validateGive() {
		ensurePayLaterGive();
		setCoStep(3);
		if (S.deliverWhen !== 'now' && S.deliverWhen !== 'later') {
			toast('Choose deliver now or later', 'error');
			return false;
		}
		if (S.payChannel === 'later' && S.deliverWhen === 'now') {
			toast('Pay later orders cannot be delivered now', 'error');
			return false;
		}
		if (!ORIGINS[S.give]) {
			toast('Select where this order is from', 'error');
			return false;
		}
		if (S.give === 'stall') {
			var stallOk = !!S.stallLocationId;
			var stallPick = $('posSellStallPick');
			if (stallPick) stallPick.classList.toggle('is-bad', !stallOk);
			if (!stallOk) {
				toast('Select the stall for this order', 'error');
				if (stallPick) stallPick.scrollIntoView({ block: 'center' });
				return false;
			}
		}
		if (S.give !== 'home') return true;
		var bad = [];
		function mark(id, ok) {
			var el = $(id);
			if (!el) return;
			el.classList.toggle('bad', !ok);
			if (!ok) bad.push(id);
		}
		mark('posSellFAdd', !!(($('posSellAline') && $('posSellAline').value.trim())));
		mark('posSellFPin', /^\d{6}$/.test(($('posSellPin') && $('posSellPin').value) || ''));
		mark('posSellFCity', !!(($('posSellCity') && $('posSellCity').value.trim())));
		mark('posSellFState', !!(($('posSellState') && $('posSellState').value.trim())));
		if (bad.length) {
			var f = $(bad[0]);
			if (f) {
				f.scrollIntoView({ block: 'center' });
				var inp = f.querySelector('input,textarea');
				if (inp) inp.focus();
			}
			toast('Check delivery address', 'error');
			return false;
		}
		return true;
	}

	function stepHtml(kind, key, q, label) {
		return '<div class="pos-step" role="group" aria-label="' + esc(label) + ' quantity">' +
			'<button type="button" data-bump="' + kind + '" data-k="' + esc(key) + '" data-d="-1" aria-label="Decrease">' + ic('pos-i-minus') + '</button>' +
			'<b class="num">' + q + '</b>' +
			'<button type="button" data-bump="' + kind + '" data-k="' + esc(key) + '" data-d="1" aria-label="Increase">' + ic('pos-i-plus') + '</button>' +
		'</div>';
	}

	function rCheckout() {
		var t = totals();
		var lines = $('posSellLines');
		if (lines) {
			if (isCollectMode() && S.collectMeta && Array.isArray(S.collectMeta.items)) {
				lines.innerHTML = S.collectMeta.items.map(function (it) {
					var title = String(it.product_title || it.name || 'Item');
					var qty = Number(it.product_qty) || 1;
					var amt = Number(it.total_price != null ? it.total_price : it.product_price) || 0;
					var parts = title.split(/\s+[—–-]\s+/);
					return '<div class="pos-co-li is-prod is-collect">' +
						'<div class="t">' +
							'<div class="pos-co-li-kicker">' +
								'<span class="pos-co-kind is-product">Ordered</span>' +
								'<span class="num pos-co-li-amt">' + money(amt) + '</span>' +
							'</div>' +
							'<div class="a"><span>' + esc(displayTitle(parts[0] || title)) + '</span></div>' +
							(parts[1] ? '<p class="pos-co-li-school">' + esc(displayTitle(parts[1])) + '</p>' : '') +
							'<div class="b"><div>×' + qty + '</div></div>' +
						'</div></div>';
				}).join('') || '<div class="pos-sell-empty"><b>No items</b></div>';
			} else if (!S.cart.length) {
				lines.innerHTML = '<div class="pos-sell-empty"><b>Cart is empty</b><span>Tap a class or product to start a sale.</span></div>';
			} else {
				lines.innerHTML = S.cart.map(function (l, i) {
					var title = lineTitle(l);
					var total = money(lineUnit(l) * l.q);
					var step = stepHtml(l.k === 'set' ? 'cq' : 'pq', l.k === 'set' ? String(i) : String(l.p.id), l.q, title);
					if (l.k === 'set') {
						var school = schoolTitle(l.d.sn || '');
						var board = String(l.d.board || '').trim();
						var metaBits = [];
						if (school) metaBits.push(school);
						if (board) metaBits.push(board);
						return '<div class="pos-co-li is-set" data-ci="' + i + '">' +
							'<div class="pos-co-li-hd">' +
								'<div class="pos-co-li-hd-t">' +
									'<div class="pos-co-li-kicker">' +
										'<span class="pos-co-kind is-bookset">Bookset</span>' +
										'<span class="num pos-co-li-amt">' + total + '</span>' +
									'</div>' +
									'<b class="pos-co-li-title">' + esc(displayTitle(title)) + '</b>' +
									(metaBits.length ? '<p class="pos-co-li-school">' + esc(metaBits.join(' · ')) + '</p>' : '') +
									setLineSubHtml(l) +
								'</div>' +
							'</div>' +
							setLineTree(l) +
							'<div class="pos-co-li-ft">' +
								'<button type="button" class="pos-co-link-inline" data-change-set="' + i + '">Change items</button>' +
								step +
							'</div>' +
						'</div>';
					}
					var media = l.p.img
						? '<span class="pos-sell-pr-media">' + prodThumb(l.p.img, String(l.p.n || '?').charAt(0).toUpperCase(), i) + '</span>'
						: cov(l.p.n, l.p.id);
					return '<div class="pos-co-li is-prod">' + media +
						'<div class="t">' +
							'<div class="pos-co-li-kicker">' +
								'<span class="pos-co-kind is-product">Product</span>' +
								'<span class="num pos-co-li-amt">' + total + '</span>' +
							'</div>' +
							'<div class="a"><span>' + esc(displayTitle(title)) + '</span></div>' +
							'<div class="b"><div>' + money(l.p.p) + ' each</div>' + step + '</div>' +
						'</div></div>';
				}).join('');
			}
		}

		renderPaySection(t);

		ensurePayLaterGive();
		var whens = $('posSellWhen');
		if (whens) {
			var payLater = S.payChannel === 'later';
			whens.innerHTML = WHENS.map(function (w) {
				var blocked = payLater && w[0] === 'now';
				var on = S.deliverWhen === w[0];
				var cls = [];
				if (on) cls.push('is-on');
				if (blocked) cls.push('is-disabled');
				return '<button type="button" role="radio" aria-checked="' + on + '" data-when="' + w[0] + '"' +
					(cls.length ? ' class="' + cls.join(' ') + '"' : '') +
					(blocked ? ' disabled aria-disabled="true"' : '') + '>' +
					ic(w[2]) + '<span>' + esc(w[1]) + '</span></button>';
			}).join('');
			whens.classList.toggle('is-pay-later', payLater);
		}
		var gives = $('posSellGives');
		if (gives) {
			gives.innerHTML = GIVES.map(function (g) {
				var on = S.give === g[0];
				return '<button type="button" role="radio" aria-checked="' + on + '" data-give="' + g[0] + '"' + (on ? ' class="is-on"' : '') + '>' +
					ic(g[2]) + '<span>' + esc(g[1]) + '</span></button>';
			}).join('');
		}
		renderStallPick();
		var hint = $('posSellGiveH');
		if (hint) {
			var laterCount = 0;
			S.cart.forEach(function (l) {
				if (l.k !== 'set' || !l.d) return;
				(l.d.pk || []).forEach(function (p) {
					if (!pkOn(p)) return;
					if (!(p.items || []).length) {
						if (p.later) laterCount++;
						return;
					}
					(p.items || []).forEach(function (i) {
						if (i.on && i.later) laterCount++;
					});
				});
			});
			if (S.payChannel === 'later') {
				hint.textContent = 'Pay later orders stay undelivered. Choose where the order is from.';
			} else if (!S.deliverWhen) {
				hint.textContent = 'Choose deliver now or later, then where this order is from.';
			} else if (!S.give) {
				hint.textContent = S.deliverWhen === 'now'
					? 'Select store, school, stall, or home — delivery is recorded with who paid and when.'
					: 'Select where to hold or deliver after. Scan the order when books are given.';
			} else if (S.give === 'home') {
				hint.textContent = 'Adds ' + money(SHIP) + ' shipping.';
			} else if (S.deliverWhen === 'now') {
				hint.textContent = laterCount
					? (laterCount + ' item' + (laterCount > 1 ? 's' : '') + ' still marked later in the bookset.')
					: ('Delivering now from ' + (GN[S.give] || S.give).toLowerCase() + '.');
			} else {
				hint.textContent = (GN[S.give] || '') + '. Scan the order when the books are given.';
			}
		}
		var addr = $('posSellAddr');
		if (addr) addr.hidden = S.give !== 'home';

		var sum = $('posSellSum');
		if (sum) {
			S.disc = 0;
			S.discOpen = false;
			sum.innerHTML =
				'<div><span>Subtotal</span><span class="num">' + money(t.sub) + '</span></div>' +
				(t.ship > 0 ? '<div><span>Shipping</span><span class="num">' + money(t.ship) + '</span></div>' : '') +
				(Math.abs(t.round) > 0.001 ? '<div><span>Round off</span><span class="num">' + (t.round > 0 ? '+' : '') + money(t.round) + '</span></div>' : '') +
				'<div class="tot"><span>Total</span><span class="num">' + inr(t.pay) + '</span></div>';
		}

		syncCustFields();
		setCoStep(S.coStep);

		var bar = $('posSellPayBar');
		if (bar) {
			var nextMeta = CO_STEPS[S.coStep];
			if (isCollectMode()) {
				bar.classList.remove('is-step3');
				if (S.coStep < 2) {
					bar.innerHTML = '<p>Due<b class="num">' + inr(t.pay) + '</b></p>' +
						'<button type="button" class="pos-btn" id="posSellCoNext">Mark payment' + ic('pos-i-right') + '</button>';
					var cnext = $('posSellCoNext');
					if (cnext) cnext.onclick = function () { setCoStep(2); rCheckout(); };
				} else {
					var clabel = payBarLabel();
					bar.innerHTML = '<p>Due<b class="num">' + inr(t.pay) + '</b></p>' +
						'<button type="button" class="pos-btn" id="posSellPlace">' + ic(clabel[1]) + esc(clabel[0]) + '</button>';
					var cplace = $('posSellPlace');
					if (cplace) cplace.onclick = placeCollectPayment;
				}
			} else if (S.coStep < 3) {
				var nextLabel = isEditMode()
					? (S.coStep === 1 ? 'Customer' : 'Delivery')
					: ((nextMeta && nextMeta.next) || 'Continue');
				bar.innerHTML = '<p>Total<b class="num">' + inr(t.pay) + '</b></p>' +
					'<button type="button" class="pos-btn" id="posSellCoNext">' +
						esc(nextLabel) + ic('pos-i-right') +
					'</button>';
				var nextBtn = $('posSellCoNext');
				if (nextBtn) nextBtn.onclick = coNext;
				bar.classList.remove('is-step3');
			} else {
				var label = payBarLabel();
				bar.innerHTML = '<button type="button" class="pos-btn" id="posSellPlace">' + ic(label[1]) + esc(label[0]) + '</button>';
				bar.classList.add('is-step3');
				var place = $('posSellPlace');
				if (place) place.onclick = placeOrder;
			}
		}
		persist();
	}

	function renderStallPick() {
		var box = $('posSellStallPick');
		var list = $('posSellStallList');
		if (!box || !list) return;
		var show = S.give === 'stall';
		box.hidden = !show;
		if (!show) {
			box.classList.remove('is-bad');
			list.innerHTML = '';
			return;
		}
		var locs = S.locations || [];
		if (!S.stallLocationId && locs.length === 1) {
			S.stallLocationId = Number(locs[0].id) || 0;
			if (!S.locationId) S.locationId = S.stallLocationId;
		}
		if (!locs.length) {
			list.innerHTML = '<p class="pos-stall-empty">No stalls assigned to this account.</p>';
			box.classList.add('is-bad');
			return;
		}
		box.classList.toggle('is-bad', !S.stallLocationId);
		box.classList.toggle('is-single', locs.length === 1);
		list.innerHTML = locs.map(function (l) {
			var id = Number(l.id) || 0;
			var on = id === Number(S.stallLocationId);
			var name = String(l.name || ('Stall #' + id)).trim();
			return '<button type="button" class="pos-stall-btn' + (on ? ' is-on' : '') + '" role="radio" aria-checked="' + on + '" data-stall="' + id + '">' +
				'<span class="pos-stall-btn-ico">' + ic('pos-i-stall') + '</span>' +
				'<span class="pos-stall-btn-copy">' +
					'<strong>' + esc(displayTitle(name)) + '</strong>' +
					'<small>' + (on ? 'Selected for this order' : 'Tap to use this stall') + '</small>' +
				'</span>' +
				(on ? '<span class="pos-stall-btn-check" aria-hidden="true">' + ic('pos-i-check') + '</span>' : '') +
			'</button>';
		}).join('');
	}

	function gatewayLabel() {
		return (PAY && PAY.label) || (PAY && PAY.checkout_method) || 'gateway';
	}

	function gatewayConfigured() {
		return !!(PAY && PAY.configured && PAY.checkout_method);
	}

	/** School payment mode: 0=later only, 1=online only, 2=both — Pay later only if 0 or 2 */
	function schoolAllowsPayLater() {
		var sid = Number(S.school) || 0;
		if (sid <= 0) return false;
		var list = allowedSchools();
		var row = null;
		for (var i = 0; i < list.length; i++) {
			if (Number(list[i].id) === sid) {
				row = list[i];
				break;
			}
		}
		if (!row) return false;
		var mode = Number(row.is_payment_required);
		if (isNaN(mode)) mode = 1;
		return mode === 0 || mode === 2;
	}

	/** Pay later cannot mark books as delivered now. */
	function ensurePayLaterGive() {
		if (S.payChannel === 'later' && S.deliverWhen === 'now') {
			S.deliverWhen = 'later';
		}
		S.give = normalizeGive(S.give);
	}

	function ensurePayChannelAllowed() {
		if (S.payChannel === 'later' && !schoolAllowsPayLater()) {
			S.payChannel = 'mark';
		}
		ensurePayLaterGive();
		if (S.payChannel === 'online' && !gatewayConfigured()) {
			S.payChannel = 'mark';
		}
	}

	function payBarLabel() {
		if (isEditMode()) return ['Save changes', 'pos-i-check'];
		if (S.payChannel === 'online') {
			return ['Pay with ' + gatewayLabel(), 'pos-i-globe'];
		}
		if (S.payChannel === 'later' && !isCollectMode()) return ['Place order', 'pos-i-check'];
		return ({
			cash: [isCollectMode() ? 'Mark cash paid' : 'Take cash', 'pos-i-cash'],
			upi: [isCollectMode() ? 'Mark UPI paid' : 'Confirm UPI', 'pos-i-qr'],
			card: [isCollectMode() ? 'Mark card paid' : 'Card paid', 'pos-i-card']
		})[S.pay] || [isCollectMode() ? 'Mark payment' : 'Place order', 'pos-i-check'];
	}

	function renderPaySection(t) {
		ensurePayChannelAllowed();
		var ch = $('posSellPayCh');
		var markBox = $('posSellPayMark');
		var laterBox = $('posSellPayLater');
		var pays = $('posSellPays');
		var payx = $('posSellPayX');
		var paySec = $('posSellPaySec');
		if (paySec) paySec.hidden = isEditMode();
		if (isEditMode()) {
			if (ch) ch.innerHTML = '';
			if (markBox) { markBox.hidden = true; markBox.classList.add('is-hidden'); }
			if (laterBox) { laterBox.hidden = true; laterBox.classList.add('is-hidden'); }
			if (pays) pays.innerHTML = '';
			if (payx) payx.innerHTML = '';
			return;
		}
		var channels = [
			['online', 'Online Payment', gatewayConfigured() ? gatewayLabel() : 'Not configured', 'pos-i-globe'],
			['mark', 'Offline payment', 'Cash · UPI · Card', 'pos-i-cash']
		];
		if (!isCollectMode() && schoolAllowsPayLater()) {
			channels.push(['later', 'Pay later', 'Order only · collect later', 'pos-i-clock']);
		}
		if (isCollectMode() && S.payChannel === 'later') {
			S.payChannel = 'mark';
		}
		if (ch) {
			ch.innerHTML = channels.map(function (row) {
				var on = S.payChannel === row[0];
				var disabled = row[0] === 'online' && !gatewayConfigured();
				return '<button type="button" class="pos-pay-ch-btn' + (on ? ' is-on' : '') + (disabled ? ' is-disabled' : '') + '" data-pay-ch="' + row[0] + '"' +
					(disabled ? ' disabled aria-disabled="true"' : '') + ' role="radio" aria-checked="' + on + '">' +
					'<span class="pos-pay-ch-ico">' + ic(row[3]) + '</span>' +
					'<span class="pos-pay-ch-copy"><strong>' + esc(row[1]) + '</strong><small>' + esc(row[2]) + '</small></span>' +
				'</button>';
			}).join('');
		}
		var isMark = S.payChannel === 'mark';
		var isLater = S.payChannel === 'later';

		if (markBox) {
			markBox.hidden = !isMark;
			markBox.classList.toggle('is-hidden', !isMark);
		}
		if (laterBox) {
			laterBox.hidden = !isLater;
			laterBox.classList.toggle('is-hidden', !isLater);
		}
		if (pays) {
			pays.innerHTML = isMark
				? TENDERS.map(function (row) {
					var on = S.pay === row[0];
					return '<button type="button" role="radio" aria-checked="' + on + '" data-pay="' + row[0] + '"' + (on ? ' class="is-on"' : '') + '>' +
						ic(row[2]) + '<span>' + esc(row[1]) + '</span></button>';
				}).join('')
				: '';
		}
		if (payx) {
			if (isMark && S.pay === 'upi') {
				payx.innerHTML = '<p class="pos-co-hint">Ask the customer to pay on your UPI scanner, then confirm.</p>';
			} else if (isMark && S.pay === 'card') {
				payx.innerHTML = '<p class="pos-co-hint">Charge the card machine first, then confirm below.</p>';
			} else {
				payx.innerHTML = '';
			}
		}
	}

	function validateCheckout() {
		return validateCustomer() && validateGive();
	}

	function buildPayload() {
		var t = totals();
		var stuRaw = (($('posSellStu') && $('posSellStu').value) || '').trim().split(/\s+/);
		var items = [];
		S.cart.forEach(function (l) {
			if (l.k === 'prod') {
				items.push({
					line_type: 'product',
					product_id: l.p.id,
					name: l.p.n,
					qty: l.q,
					unit_price: l.p.p,
					discount: 0
				});
				return;
			}
			(l.d.pk || []).filter(pkOn).forEach(function (p) {
				var selected = (p.items || []).filter(function (i) { return i.on; }).map(function (i) { return String(i.id); });
				var laterItems = (p.items || []).filter(function (i) { return i.on && i.later; });
				var laterIds = laterItems.map(function (i) { return String(i.id); });
				var laterNotes = {};
				laterItems.forEach(function (i) {
					var n = String(i.laterNote || '').trim();
					if (n) laterNotes[String(i.id)] = n;
				});
				var unitLater = !!(!(p.items || []).length && p.later);
				items.push({
					line_type: 'bookset_package',
					bookset_id: l.d.id,
					package_id: p.id,
					name: (l.d.name || 'Bookset') + ' — ' + p.n,
					qty: l.q,
					unit_price: Number(pkPrice(p).toFixed(2)),
					discount: 0,
					selected_component_ids: selected,
					deliver_later_component_ids: laterIds,
					deliver_later_notes: laterNotes,
					deliver_later_package: unitLater,
					deliver_later_package_note: unitLater ? String(p.laterNote || '').trim() : ''
				});
			});
		});
		var give = normalizeGive(S.give) || 'store';
		var deliverNow = S.deliverWhen === 'now';
		var later = S.payChannel === 'later';
		var online = S.payChannel === 'online';
		var method = later ? 'pending'
			: (online ? ((PAY && PAY.checkout_method) || 'online') : S.pay);
		var channel = later ? '' : (online ? 'online' : 'mark');
		var bookNotes = booksetNotesPayload();
		var payInfo = null;
		if (!later) {
			if (online) {
				payInfo = { channel: 'online', tender: '', amount_received: t.pay, reference: '', notes: bookNotes };
			} else {
				payInfo = {
					channel: 'mark',
					tender: S.pay,
					amount_received: S.pay === 'cash' && S.got ? S.got : t.pay,
					reference: '',
					notes: bookNotes
				};
			}
		} else if (bookNotes) {
			payInfo = { channel: '', tender: '', amount_received: 0, reference: '', notes: bookNotes };
		}
		var stallWh = stallWarehouseId();
		return {
			sale_ref: 'POSB' + Date.now(),
			location_id: orderLocationId(),
			stall_id: stallWh || null,
			customer_name: (($('posSellName') && $('posSellName').value) || '').trim(),
			customer_phone: digits(),
			actor_name: CFG.actorName || 'Staff',
			sale_mode: later ? 'order_only' : (deliverNow && !online ? 'order_deliver_pay' : 'order_pay'),
			payment_method: method,
			payment_channel: channel,
			payment_info: payInfo,
			notes: bookNotes,
			discount_type: 'amount',
			discount_value: 0,
			discount_amt: 0,
			delivery_mode: give,
			deliver_when: deliverNow ? 'now' : 'later',
			delivery_charge: t.ship,
			student: {
				f_name: stuRaw[0] || '',
				s_name: stuRaw.slice(1).join(' '),
				m_name: (($('posSellMid') && $('posSellMid').value) || '').trim(),
				roll_no: ($('posSellRoll') && $('posSellRoll').value) || ''
			},
			shipping: give === 'home' ? {
				name: (($('posSellName') && $('posSellName').value) || '').trim(),
				mobile_no: digits(),
				pincode: ($('posSellPin') && $('posSellPin').value) || '',
				state: ($('posSellState') && $('posSellState').value) || '',
				city: ($('posSellCity') && $('posSellCity').value) || '',
				address: ($('posSellAline') && $('posSellAline').value) || '',
				landmark: ($('posSellLand') && $('posSellLand').value) || ''
			} : null,
			items: items
		};
	}

	function submitCcavenue(data) {
		var form = $('posSellCcavenueForm');
		if (!form || !data) {
			toast('CCAvenue form missing', 'error');
			return;
		}
		Object.keys(data).forEach(function (k) {
			if (form.elements[k]) form.elements[k].value = data[k] != null ? data[k] : '';
		});
		form.submit();
	}

	function startOnlinePayment(res) {
		var payment = res.payment || {};
		var gateway = res.gateway || payment.gateway || (PAY && PAY.checkout_method) || '';
		if (gateway === 'ccavenue' && payment.ccavenue_data) {
			clearCart(true);
			submitCcavenue(payment.ccavenue_data);
			return;
		}
		if (gateway === 'hdfc' && payment.url) {
			clearCart(true);
			window.location.href = payment.url;
			return;
		}
		if (gateway === 'razorpay') {
			toast('Razorpay checkout is available on the desktop counter for now.', 'error');
			return;
		}
		toast('Online payment could not start', 'error');
	}

	function placeCollectPayment() {
		if (S.busy || !isCollectMode()) return;
		ensurePayChannelAllowed();
		if (!validateCustomer()) return;
		if (S.payChannel === 'online' && !gatewayConfigured()) {
			toast('Online payment gateway is not configured in Admin', 'error');
			return;
		}
		if (S.payChannel === 'online') {
			toast('Use offline cash / UPI / card to mark payment here', 'error');
			S.payChannel = 'mark';
			rCheckout();
			return;
		}
		S.busy = true;
		var btn = $('posSellPlace');
		if (btn) btn.disabled = true;
		var t = totals();
		var body = {
			order_unique_id: S.collectOrderId,
			payment_method: S.pay || 'cash',
			actor_name: CFG.actorName || 'Staff',
			payment_info: {
				channel: 'mark',
				tender: S.pay || 'cash',
				amount_received: S.pay === 'cash' && S.got ? S.got : t.pay,
				reference: '',
				notes: ''
			}
		};
		fetch(urls.markPayment, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			credentials: 'same-origin',
			body: JSON.stringify(body)
		}).then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
			.then(function (res) {
				S.busy = false;
				if (btn) btn.disabled = false;
				if (!res.j || res.j.status !== 'success') {
					toast((res.j && res.j.message) || 'Could not mark payment', 'error');
					return;
				}
				var ouid = res.j.order_unique_id || S.collectOrderId;
				S.collectOrderId = '';
				S.collectMeta = null;
				clearCart(true);
				closeCheckout();
				toast(ouid ? ('Payment marked · ' + ouid) : 'Payment marked');
				window.setTimeout(function () {
					window.location.href = (urls.orderBase || '/pos-app/order/') + encodeURIComponent(ouid);
				}, 350);
			})
			.catch(function () {
				S.busy = false;
				if (btn) btn.disabled = false;
				toast('Network error', 'error');
			});
	}

	function loadCollectOrder(ref) {
		ref = String(ref || '').trim();
		if (!ref || !urls.pendingOrder) return Promise.resolve(false);
		toast('Loading order…');
		return fetch(urls.pendingOrder + '?order=' + encodeURIComponent(ref), { credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (!res || res.status !== 'success' || !res.order) {
					toast((res && res.message) || 'Order not awaiting payment', 'error');
					return false;
				}
				S.collectOrderId = String(res.order.order_unique_id || ref);
				S.collectMeta = res;
				S.cart = [];
				S.payChannel = 'mark';
				S.pay = 'cash';
				S.got = null;
				S.deliverWhen = 'later';
				S.give = normalizeGive(res.delivery_mode) || staffDefaultOrigin() || 'store';
				S._originTouched = true;
				if (S.give === 'stall') ensureStallLocationSelected();

				var phoneEl = $('posSellPhone');
				var nameEl = $('posSellName');
				var stuEl = $('posSellStu');
				var rollEl = $('posSellRoll');
				var midEl = $('posSellMid');
				if (phoneEl) phoneEl.value = String(res.order.user_phone || '').replace(/\D+/g, '').slice(-10);
				if (nameEl) nameEl.value = String(res.order.user_name || '').trim();
				var stu = res.student || {};
				var stuName = [stu.f_name, stu.s_name].filter(Boolean).join(' ').trim();
				if (stuEl && stuName) stuEl.value = stuName;
				if (rollEl && stu.roll_no) rollEl.value = String(stu.roll_no);
				if (midEl && stu.m_name) midEl.value = String(stu.m_name);

				var more = $('posSellMoreF');
				var moreBtn = $('posSellMoreBtn');
				if (more && (stu.roll_no || stu.m_name)) {
					more.hidden = false;
					if (moreBtn) moreBtn.hidden = true;
				}
				syncFloatLabels($('posSellCheckout') || document);
				openCheckout();
				setCoStep(2);
				rCheckout();
				toast('Collect payment for #' + S.collectOrderId);
				return true;
			})
			.catch(function () {
				toast('Could not load order', 'error');
				return false;
			});
	}

	function saveEditOrder() {
		if (S.busy || !isEditMode()) return;
		if (!S.cart.length) {
			toast('Add at least one item', 'error');
			return;
		}
		ensurePayLaterGive();
		if (!validateGive()) {
			toast('Choose delivery options', 'error');
			setCoStep(3);
			rCheckout();
			return;
		}
		if (!orderLocationId()) {
			toast(S.give === 'stall' ? 'Select a stall for this order' : 'No warehouse location available', 'error');
			return;
		}
		S.busy = true;
		var btn = $('posSellPlace');
		if (btn) btn.disabled = true;
		var body = buildPayload();
		body.order_unique_id = S.editOrderId;
		body.sale_ref = 'EDIT-' + S.editOrderId;
		delete body.sale_mode;
		delete body.payment_channel;
		body.payment_method = '';
		body.payment_info = { channel: 'edit', tender: '', amount_received: 0, reference: '', notes: body.notes || '' };
		fetch(urls.updateOrder, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			credentials: 'same-origin',
			body: JSON.stringify(body)
		}).then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
			.then(function (res) {
				S.busy = false;
				if (btn) btn.disabled = false;
				if (!res.j || res.j.status !== 'success') {
					toast((res.j && res.j.message) || 'Could not save changes', 'error');
					return;
				}
				var ouid = res.j.order_unique_id || S.editOrderId;
				var leaveId = ouid;
				clearCart(true);
				closeCheckout();
				toast(leaveId ? ('Order ' + leaveId + ' updated') : 'Order updated');
				window.setTimeout(function () {
					window.location.href = (urls.orderBase || '/pos-app/order/') + encodeURIComponent(leaveId);
				}, 350);
			})
			.catch(function () {
				S.busy = false;
				if (btn) btn.disabled = false;
				toast('Network error', 'error');
			});
	}

	function loadEditOrder(ref) {
		ref = String(ref || '').trim();
		if (!ref || !urls.editOrder) return Promise.resolve(false);
		toast('Loading order…');
		return fetch(urls.editOrder + '?order=' + encodeURIComponent(ref) + '&location_id=' + encodeURIComponent(S.locationId || 0), { credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (!res || res.status !== 'success' || !res.order) {
					toast((res && res.message) || 'Order cannot be edited', 'error');
					return false;
				}
				S.collectOrderId = '';
				S.collectMeta = null;
				S.editOrderId = String(res.order.order_unique_id || ref);
				S.editMeta = res;
				S.payChannel = 'mark';
				S.pay = 'cash';
				S.got = null;
				S.deliverWhen = 'later';
				S.give = normalizeGive(res.delivery_mode) || 'store';
				S._originTouched = true;
				if (S.give === 'stall') ensureStallLocationSelected();

				var phoneEl = $('posSellPhone');
				var nameEl = $('posSellName');
				var stuEl = $('posSellStu');
				var rollEl = $('posSellRoll');
				var midEl = $('posSellMid');
				if (phoneEl) phoneEl.value = String(res.order.user_phone || '').replace(/\D+/g, '').slice(-10);
				if (nameEl) nameEl.value = String(res.order.user_name || '').trim();
				var stu = res.student || {};
				var stuName = [stu.f_name, stu.s_name].filter(Boolean).join(' ').trim();
				if (stuEl && stuName) stuEl.value = stuName;
				if (rollEl && stu.roll_no) rollEl.value = String(stu.roll_no);
				if (midEl && stu.m_name) midEl.value = String(stu.m_name);
				var addr = res.address || {};
				if ($('posSellAline') && addr.address) $('posSellAline').value = String(addr.address);
				if ($('posSellPin') && addr.pincode) $('posSellPin').value = String(addr.pincode);
				if ($('posSellCity') && addr.city) $('posSellCity').value = String(addr.city);
				if ($('posSellState') && addr.state) $('posSellState').value = String(addr.state);
				if ($('posSellLand') && addr.landmark) $('posSellLand').value = String(addr.landmark);

				var more = $('posSellMoreF');
				var moreBtn = $('posSellMoreBtn');
				if (more && (stu.roll_no || stu.m_name)) {
					more.hidden = false;
					if (moreBtn) moreBtn.hidden = true;
				}
				applyCustomerLock(true);
				syncFloatLabels($('posSellCheckout') || document);
				setPhoneCustomerOk(true);

				return rebuildCartFromEdit(res).then(function () {
					if (!S.cart.length) {
						toast('No editable items on this order', 'error');
						return false;
					}
					openCheckout();
					setCoStep(1);
					rCheckout();
					rSell();
					toast('Editing #' + S.editOrderId);
					return true;
				});
			})
			.catch(function () {
				toast('Could not load order', 'error');
				return false;
			});
	}

	function placeOrder() {
		if (isCollectMode()) {
			placeCollectPayment();
			return;
		}
		if (isEditMode()) {
			saveEditOrder();
			return;
		}
		if (S.busy) return;
		if (!S.cart.length) return;
		ensurePayLaterGive();
		if (!validateCheckout()) {
			toast('Check the highlighted fields', 'error');
			return;
		}
		if (!orderLocationId()) {
			toast(S.give === 'stall' ? 'Select a stall for this order' : 'No warehouse location available', 'error');
			return;
		}
		if (S.payChannel === 'online' && !gatewayConfigured()) {
			toast('Online payment gateway is not configured in Admin', 'error');
			return;
		}
		S.busy = true;
		var btn = $('posSellPlace');
		if (btn) btn.disabled = true;
		var body = buildPayload();
		var wantOnline = S.payChannel === 'online';
		fetch(urls.checkout, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			credentials: 'same-origin',
			body: JSON.stringify(body)
		}).then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
			.then(function (res) {
				S.busy = false;
				if (btn) btn.disabled = false;
				if (!res.j || res.j.status !== 'success') {
					toast((res.j && res.j.message) || 'Checkout failed', 'error');
					return;
				}
				if (wantOnline && res.j.awaiting_online_payment) {
					toast('Opening ' + gatewayLabel() + '…');
					startOnlinePayment(res.j);
					return;
				}
				var ouid = res.j.order_unique_id || res.j.order_no || '';
				clearCart(true);
				closeCheckout();
				toast(ouid ? ('Order ' + ouid + ' placed') : 'Order placed');
				if (ouid) {
					window.setTimeout(function () {
						window.location.href = (urls.orderBase || '/pos-app/order/') + encodeURIComponent(ouid) + '?placed=1';
					}, 350);
				}
			})
			.catch(function () {
				S.busy = false;
				if (btn) btn.disabled = false;
				toast('Network error', 'error');
			});
	}

	function clearCart(silent) {
		if (isEditMode() && !silent) {
			var ouid = S.editOrderId;
			S.editOrderId = '';
			S.editMeta = null;
			applyCustomerLock(false);
			closeCheckout();
			if (ouid) {
				window.location.href = (urls.orderBase || '/pos-app/order/') + encodeURIComponent(ouid);
				return;
			}
		}
		S.cart = [];
		S.payChannel = 'mark';
		S.pay = 'cash';
		S.deliverWhen = '';
		S.give = '';
		S.stallLocationId = 0;
		S._originTouched = false;
		S.collectOrderId = '';
		S.collectMeta = null;
		S.editOrderId = '';
		S.editMeta = null;
		applyCustomerLock(false);
		applyStaffOriginDefault(true);
		S.got = null;
		S.disc = 0;
		S.discOpen = false;
		['posSellPhone', 'posSellName', 'posSellStu', 'posSellMid', 'posSellRoll', 'posSellAline', 'posSellPin', 'posSellCity', 'posSellLand'].forEach(function (id) {
			var el = $(id);
			if (el) el.value = '';
		});
		var more = $('posSellMoreF');
		if (more) more.hidden = true;
		var moreBtn = $('posSellMoreBtn');
		if (moreBtn) moreBtn.hidden = false;
		var match = $('posSellMatch');
		if (match) {
			match.innerHTML = '';
			match.hidden = true;
		}
		syncFloatLabels($('posSellCheckout') || document);
		persist();
		if (!silent) toast('Cart cleared');
		rSell();
	}

	function rSell() {
		rSchoolLabel();
		rCartBar();
		if (S.tab === 'prod') {
			var box = $('posSellPlist');
			if (box && box._items) rProducts(box._items);
			else loadProducts();
		} else {
			loadBooksets();
		}
		if (document.body.classList.contains('pos-sell-checkout-open')) rCheckout();
	}

	/* ---------- Schools ---------- */
	function openSchoolSheet() {
		if (S.schoolLocked) return;
		var sheet = $('posSellSchoolSheet');
		var veil = $('posSellSchoolVeil');
		liftSheet(sheet, veil);
		if (sheet) sheet.classList.add('open');
		if (veil) veil.classList.add('open');
		buildSchoolList('');
		var f = $('posSellSchoolFilter');
		if (f) { f.value = ''; setTimeout(function () { f.focus(); }, 40); }
	}
	function closeSchoolSheet() {
		var sheet = $('posSellSchoolSheet');
		var veil = $('posSellSchoolVeil');
		if (sheet) sheet.classList.remove('open');
		if (veil) veil.classList.remove('open');
	}
	function allowedSchools() {
		return Array.isArray(CFG.schools) ? CFG.schools : [];
	}

	function renderSchoolRows(items, q) {
		var list = $('posSellSchoolList');
		if (!list) return;
		q = String(q || '').toLowerCase();
		items = (items || []).filter(function (s) {
			var n = String(s.school_name || s.name || '').toLowerCase();
			return !q || n.indexOf(q) >= 0;
		});
		list.innerHTML = items.map(function (s) {
			var id = s.id;
			var name = schoolTitle(s.school_name || s.name || ('School #' + id));
			var on = String(id) === String(S.school);
			return '<button type="button" class="pos-school-row' + (on ? ' is-on' : '') + '" data-id="' + id + '" data-name="' + esc(name) + '">' +
				'<span class="pos-school-row-name">' + esc(name) + '</span>' +
				(on ? ic('pos-i-check') : '<span></span>') +
			'</button>';
		}).join('') || '<div class="pos-school-empty">No schools match</div>';
	}

	function buildSchoolList(q) {
		var list = $('posSellSchoolList');
		if (!list) return;
		/* Staff stall/school scope: only assigned schools (never full catalog) */
		if (CFG.schoolsScoped) {
			renderSchoolRows(allowedSchools(), q);
			return;
		}
		list.innerHTML = '<div class="pos-school-empty">Loading…</div>';
		fetch(urls.schools, { credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				renderSchoolRows((res && (res.items || res.schools)) || [], q);
			})
			.catch(function () {
				list.innerHTML = '<div class="pos-school-empty">Failed to load</div>';
			});
	}

	function loadLocations() {
		return fetch(urls.locations, { credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				var locs = (res && res.locations) || [];
				S.locations = locs;
				if (locs.length && !S.locationId) S.locationId = Number(locs[0].id) || 0;
				if (S.stallLocationId) {
					var still = locs.some(function (l) { return Number(l.id) === Number(S.stallLocationId); });
					if (!still) S.stallLocationId = 0;
				}
				applyStaffOriginDefault(false);
				if (S.give === 'stall') ensureStallLocationSelected();
			})
			.catch(function () {});
	}

	/* ---------- Events ---------- */
	function bump(kind, key, d) {
		var line = null;
		if (kind === 'pq') {
			line = S.cart.find(function (l) { return l.k === 'prod' && String(l.p.id) === String(key); });
		} else {
			line = S.cart[Number(key)];
		}
		if (!line) return;
		line.q += d;
		if (line.q < 1) {
			var i = S.cart.indexOf(line);
			if (i >= 0) S.cart.splice(i, 1);
			toast(lineTitle(line) + ' removed');
		}
		rSell();
		if (!S.cart.length) closeCheckout();
	}

	function bind() {
		bindFloatLabels();
		var schoolBtn = $('posSellSchoolBtn');
		if (schoolBtn) {
			if (S.schoolLocked) {
				schoolBtn.disabled = true;
				schoolBtn.setAttribute('aria-disabled', 'true');
				schoolBtn.classList.add('is-locked');
			}
			schoolBtn.addEventListener('click', openSchoolSheet);
		}
		var schoolClose = $('posSellSchoolClose');
		if (schoolClose) schoolClose.addEventListener('click', closeSchoolSheet);
		var schoolVeil = $('posSellSchoolVeil');
		if (schoolVeil) schoolVeil.addEventListener('click', closeSchoolSheet);
		var schoolFilter = $('posSellSchoolFilter');
		if (schoolFilter) schoolFilter.addEventListener('input', function () { buildSchoolList(schoolFilter.value); });
		var schoolList = $('posSellSchoolList');
		if (schoolList) schoolList.addEventListener('click', function (e) {
			var row = e.target.closest('[data-id]');
			if (!row) return;
			S.school = Number(row.getAttribute('data-id')) || 0;
			S.schoolName = schoolTitle(row.getAttribute('data-name') || '');
			ensurePayChannelAllowed();
			closeSchoolSheet();
			rSchoolLabel();
			loadBooksets();
			persist();
			if (document.body.classList.contains('pos-sell-checkout-open')) rCheckout();
		});

		var tSets = $('posSellTabSets');
		var tProd = $('posSellTabProd');
		if (tSets) tSets.addEventListener('click', function () { setTab('sets'); });
		if (tProd) tProd.addEventListener('click', function () { setTab('prod'); });
		syncFilterBtn();

		var filterBtn = $('posSellFilterBtn');
		if (filterBtn) filterBtn.addEventListener('click', openFilterSheet);
		var filterVeil = $('posSellFilterVeil');
		if (filterVeil) filterVeil.addEventListener('click', closeFilterSheet);
		var filterBody = $('posSellFilterBody');
		if (filterBody) {
			filterBody.addEventListener('click', function (e) {
				var typeChip = e.target.closest('[data-sell-type]');
				if (typeChip) {
					filterDraft.type = String(typeChip.getAttribute('data-sell-type') || '');
					syncFilterSheetUi();
					return;
				}
				var hasChip = e.target.closest('[data-sell-has]');
				if (!hasChip) return;
				filterDraft.has = String(hasChip.getAttribute('data-sell-has') || '');
				syncFilterSheetUi();
			});
			filterBody.addEventListener('change', function (e) {
				if (e.target && e.target.id === 'posSellFilterStock') {
					filterDraft.stock = !!e.target.checked;
				}
			});
		}
		var filterApply = $('posSellFilterApply');
		if (filterApply) filterApply.addEventListener('click', function () {
			var stock = $('posSellFilterStock');
			if (stock) filterDraft.stock = !!stock.checked;
			S.prodType = filterDraft.type || '';
			S.prodStockOnly = !!filterDraft.stock;
			S.setHas = filterDraft.has === '0' || filterDraft.has === '1' ? filterDraft.has : '';
			syncFilterBtn();
			closeFilterSheet();
			if (S.tab === 'prod') loadProducts();
			else loadBooksets();
		});
		var filterClear = $('posSellFilterClear');
		if (filterClear) filterClear.addEventListener('click', function () {
			if (S.tab === 'sets') {
				filterDraft.has = '';
				S.setHas = '';
			} else {
				filterDraft.type = '';
				filterDraft.stock = false;
				S.prodType = '';
				S.prodStockOnly = false;
			}
			syncFilterSheetUi();
			syncFilterBtn();
			if (S.tab === 'prod') loadProducts();
			else loadBooksets();
		});

		var search = $('posSellSearch');
		if (search) {
			search.addEventListener('input', function () {
				clearTimeout(searchTimer);
				searchTimer = setTimeout(function () {
					if (S.tab === 'prod') loadProducts();
					else loadBooksets();
				}, 280);
			});
		}

		var shelf = $('posSellShelf');
		if (shelf) shelf.addEventListener('click', function (e) {
			var btn = e.target.closest('[data-bsid]');
			if (!btn) return;
			loadBooksetDetail(btn.getAttribute('data-bsid'));
		});

		var plist = $('posSellPlist');
		if (plist) plist.addEventListener('click', function (e) {
			if (!plist._items) return;
			var stepBtn = e.target.closest('[data-pq]');
			if (stepBtn) {
				e.preventDefault();
				bump('pq', stepBtn.getAttribute('data-pq'), Number(stepBtn.getAttribute('data-d')) || 0);
				return;
			}
			var addBtn = e.target.closest('[data-padd]');
			if (!addBtn) return;
			var id = String(addBtn.getAttribute('data-padd'));
			var it = plist._items.find(function (x) { return String(x.id) === id; });
			if (it) addProduct(it);
		});

		var pkgBody = $('posSellPkgBody');
		if (pkgBody) pkgBody.addEventListener('click', function (e) {
			if (!S.draft) return;
			var itLt = e.target.closest('[data-it-lt]');
			if (itLt) {
				e.preventDefault();
				e.stopPropagation();
				var ltId = String(itLt.getAttribute('data-it-lt'));
				(S.draft.pk || []).forEach(function (p) {
					(p.items || []).forEach(function (i) {
						if (String(i.id) !== ltId || !i.on) return;
						i.later = !i.later;
						if (!i.later) i.laterNote = '';
					});
				});
				rPkg();
				return;
			}
			var pkLt = e.target.closest('[data-pk-lt]');
			if (pkLt) {
				e.preventDefault();
				e.stopPropagation();
				var pltId = String(pkLt.getAttribute('data-pk-lt'));
				var pltPkg = (S.draft.pk || []).find(function (p) { return String(p.id) === pltId; });
				if (pltPkg && pkOn(pltPkg)) {
					pltPkg.later = !pltPkg.later;
					if (!pltPkg.later) pltPkg.laterNote = '';
				}
				rPkg();
				return;
			}
			var pkBtn = e.target.closest('[data-pk]');
			if (pkBtn) {
				var pid = String(pkBtn.getAttribute('data-pk'));
				var pkg = (S.draft.pk || []).find(function (p) { return String(p.id) === pid; });
				if (!pkg) return;
				var on = pkOn(pkg);
				if ((pkg.is === 'choose' || pkg.is === 'mandatory+optional') && !on && Number(S.draft.need) === 1) {
					(S.draft.pk || []).filter(function (p) {
						return p.is === 'choose' || p.is === 'mandatory+optional';
					}).forEach(function (p) { setPkgOn(p, false); });
				}
				setPkgOn(pkg, !on);
				rPkg();
				return;
			}
			var itBtn = e.target.closest('[data-it]');
			if (itBtn) {
				var iid = String(itBtn.getAttribute('data-it'));
				(S.draft.pk || []).forEach(function (p) {
					(p.items || []).forEach(function (i) {
						if (String(i.id) !== iid) return;
						i.on = !i.on;
						if (!i.on) {
							i.later = false;
							i.laterNote = '';
						}
					});
				});
				rPkg();
			}
		});
		var pkgVeil = $('posSellPkgVeil');
		if (pkgVeil) pkgVeil.addEventListener('click', function () {
			S.editIdx = null;
			closePkgSheet();
		});

		var cartBar = $('posSellCartBar');
		if (cartBar) cartBar.addEventListener('click', openCheckout);
		var coBackBtn = $('posSellCoBack');
		if (coBackBtn) coBackBtn.addEventListener('click', coBack);
		var coClear = $('posSellCoClear');
		if (coClear) coClear.addEventListener('click', function () {
			if (isEditMode()) {
				if (confirm('Cancel editing and go back to the order?')) clearCart(false);
				return;
			}
			if (!S.cart.length) return;
			if (confirm('Clear the current cart?')) {
				clearCart(false);
				closeCheckout();
			}
		});

		var moreBtn = $('posSellMoreBtn');
		if (moreBtn) moreBtn.addEventListener('click', function () {
			var f = $('posSellMoreF');
			if (!f) return;
			f.hidden = false;
			moreBtn.hidden = true;
			var roll = $('posSellRoll');
			if (roll) setTimeout(function () { roll.focus(); }, 40);
		});

		document.addEventListener('click', function (e) {
			var stallBtn = e.target.closest('#posSellStallList [data-stall]');
			if (stallBtn) {
				S.stallLocationId = Number(stallBtn.getAttribute('data-stall')) || 0;
				if (S.stallLocationId) S.locationId = S.stallLocationId;
				var pick = $('posSellStallPick');
				if (pick) pick.classList.remove('is-bad');
				rCheckout();
				return;
			}
			var payCh = e.target.closest('[data-pay-ch]');
			if (payCh && !payCh.disabled) {
				var nextCh = payCh.getAttribute('data-pay-ch') || 'mark';
				if (nextCh === 'later' && !schoolAllowsPayLater()) {
					toast('Pay later is not enabled for this school', 'error');
					return;
				}
				S.payChannel = nextCh;
				ensurePayLaterGive();
				if (S.payChannel === 'mark' && (S.pay === 'later' || !S.pay)) S.pay = 'cash';
				S.got = null;
				rCheckout();
				return;
			}
			var pay = e.target.closest('#posSellPays [data-pay]');
			if (pay) {
				S.pay = pay.getAttribute('data-pay');
				S.payChannel = 'mark';
				S.got = null;
				rCheckout();
				return;
			}
			var whenBtn = e.target.closest('#posSellWhen [data-when]');
			if (whenBtn && !whenBtn.disabled) {
				var nextWhen = whenBtn.getAttribute('data-when');
				if (nextWhen === 'now' && S.payChannel === 'later') {
					toast('Pay later orders cannot be delivered now', 'error');
					return;
				}
				S.deliverWhen = nextWhen;
				rCheckout();
				return;
			}
			var give = e.target.closest('#posSellGives [data-give]');
			if (give) {
				S.give = normalizeGive(give.getAttribute('data-give'));
				S._originTouched = true;
				if (S.give !== 'stall') S.stallLocationId = 0;
				else ensureStallLocationSelected();
				rCheckout();
				return;
			}
			var got = e.target.closest('[data-got]');
			if (got) {
				var v = Number(got.getAttribute('data-got'));
				S.got = S.got === v ? null : v;
				rCheckout();
				return;
			}
			var bumpBtn = e.target.closest('[data-bump]');
			if (bumpBtn) {
				bump(bumpBtn.getAttribute('data-bump'), bumpBtn.getAttribute('data-k'), Number(bumpBtn.getAttribute('data-d')) || 0);
				return;
			}
			var changeSet = e.target.closest('[data-change-set]');
			if (changeSet) {
				editSetLine(changeSet.getAttribute('data-change-set'));
			}
		});

		var phone = $('posSellPhone');
		if (phone) {
			var custTimer = null;
			phone.addEventListener('input', function () {
				clearTimeout(custTimer);
				setPhoneCustomerOk(false);
				var d = digits();
				var match = $('posSellMatch');
				if (d.length < 4) {
					if (match) {
						match.innerHTML = '';
						match.hidden = true;
					}
					return;
				}
				custTimer = setTimeout(function () {
					fetch(urls.customers + '?q=' + encodeURIComponent(d), { credentials: 'same-origin' })
						.then(function (r) { return r.json(); })
						.then(function (res) {
							var items = (res && res.items) || [];
							if (!match) return;
							if (!items.length) {
								match.innerHTML = '';
								match.hidden = true;
								return;
							}
							match.hidden = false;
							match.innerHTML = items.slice(0, 5).map(function (c) {
								var nm = c.name || c.username || 'Customer';
								var ph = c.phone || '';
								var av = String(nm).replace(/[^A-Za-z]/g, ' ').trim().split(/\s+/).slice(0, 2).map(function (w) {
									return w.charAt(0).toUpperCase();
								}).join('') || '?';
								return '<button type="button" data-cname="' + esc(nm) + '" data-cphone="' + esc(ph) + '">' +
									'<span class="pos-co-match-av">' + esc(av) + '</span>' +
									'<span class="pos-co-match-t"><b>' + esc(nm) + '</b><span>' + esc(ph) + '</span></span>' +
								'</button>';
							}).join('');
						}).catch(function () {});
				}, 250);
			});
		}
		var matchBox = $('posSellMatch');
		if (matchBox) matchBox.addEventListener('click', function (e) {
			var btn = e.target.closest('[data-cname]');
			if (!btn) return;
			if ($('posSellName')) $('posSellName').value = btn.getAttribute('data-cname') || '';
			var ph = (btn.getAttribute('data-cphone') || '').replace(/\D+/g, '').slice(-10);
			if ($('posSellPhone') && ph) $('posSellPhone').value = ph;
			setPhoneCustomerOk(true);
			syncFloatLabels($('posSellCust') || document);
			matchBox.hidden = false;
			matchBox.innerHTML = '<p class="pos-co-match-ok">' + ic('pos-i-check') + ' Customer selected</p>';
		});
	}

	function boot() {
		var collectRef = String(CFG.collectOrder || '').trim();
		var editRef = String(CFG.editOrder || '').trim();
		if (!collectRef || !editRef) {
			try {
				var q = new URLSearchParams(window.location.search || '');
				if (!collectRef) collectRef = String(q.get('collect') || '').trim();
				if (!editRef) editRef = String(q.get('edit') || '').trim();
			} catch (e) {}
		}
		if (editRef) collectRef = '';
		if (!collectRef && !editRef) restore();
		/* Stall default: auto-select assigned school; keep draft only if still allowed */
		var cfgSid = Number(CFG.schoolId) || 0;
		if (cfgSid > 0) {
			var stillOk = S.school > 0 && (!CFG.schoolsScoped || allowedSchools().some(function (s) {
				return Number(s.id) === Number(S.school);
			}));
			if (S.schoolLocked || !stillOk) {
				S.school = cfgSid;
				S.schoolName = schoolTitle(CFG.schoolName || S.schoolName);
			}
		}
		applyStaffOriginDefault(false);
		rSchoolLabel();
		bind();
		loadLocations().then(function () {
			rSell();
			if (editRef) loadEditOrder(editRef);
			else if (collectRef) loadCollectOrder(collectRef);
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
