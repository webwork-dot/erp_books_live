<?php
	$suggested = isset($suggested_po) && is_array($suggested_po) ? $suggested_po : array('po_no' => 'PO-0001/26-27', 'fy_label' => '26-27');
	$companies = isset($companies) ? $companies : array();
	$warehouses = isset($warehouses) ? $warehouses : array();
	$suppliers = isset($suppliers) ? $suppliers : array();
	$pf = isset($product_filters) && is_array($product_filters) ? $product_filters : array();
	$pf_publishers = isset($pf['publishers']) ? $pf['publishers'] : array();
	$pf_boards = isset($pf['boards']) ? $pf['boards'] : array();
	$pf_grades = isset($pf['grades']) ? $pf['grades'] : array();
	$pf_ages = isset($pf['ages']) ? $pf['ages'] : array();
	$pf_st_cats = isset($pf['stationery_categories']) ? $pf['stationery_categories'] : array();
	$pf_st_brands = isset($pf['stationery_brands']) ? $pf['stationery_brands'] : array();
	$pf_st_colours = isset($pf['stationery_colours']) ? $pf['stationery_colours'] : array();
	$pf_schools = isset($pf['schools']) ? $pf['schools'] : array();
	$pf_uniform_types = isset($pf['uniform_types']) ? $pf['uniform_types'] : array();
	$pf_shoe_types = isset($pf['shoe_types']) ? $pf['shoe_types'] : array();
	$has_textbook_feature = !empty($has_textbook_feature);
	$has_notebook_feature = !empty($has_notebook_feature);
	$has_stationery_feature = !empty($has_stationery_feature);
	$has_uniform_feature = !empty($has_uniform_feature);
	$has_shoe_feature = !empty($has_shoe_feature);
	$active_suppliers = array();
	foreach ($suppliers as $s) {
		if (!isset($s['status']) || (int)$s['status'] === 1) {
			$active_suppliers[] = $s;
		}
	}
?>
<style>
.po-form .form-label { font-size: 0.72rem; font-weight: 600; margin-bottom: 0.2rem; color: #475569; }
.po-form .card { border: 1px solid #d8e0ea; border-radius: 8px; }
.po-form .card-body { padding: 0.55rem 0.7rem; }
.po-form .form-control-sm, .po-form .form-select-sm { min-height: 30px; padding-top: 0.2rem; padding-bottom: 0.2rem; font-size: 0.78rem; }
.po-page-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.85rem 1rem;
	margin-bottom: 0.7rem;
}
.po-page-head-main { display: flex; align-items: center; gap: 0.65rem; min-width: 0; }
.po-page-head h6 { font-size: 1.05rem; font-weight: 700; color: #0f172a; margin: 0; }
.po-page-meta { display: flex; align-items: stretch; gap: 0.45rem; flex: 0 0 auto; }
.po-page-meta-item {
	display: flex;
	flex-direction: column;
	justify-content: center;
	min-width: 148px;
	padding: 0.28rem 0.6rem 0.32rem;
	border: 1px solid #e2e8f0;
	border-radius: 8px;
	background: #fff;
}
.po-page-meta-item span {
	font-size: 0.64rem;
	font-weight: 700;
	letter-spacing: 0.04em;
	text-transform: uppercase;
	color: #64748b;
	line-height: 1.2;
}
.po-page-meta-item input {
	border: 0;
	padding: 0;
	height: auto;
	min-height: 0;
	background: transparent !important;
	box-shadow: none;
	font-size: 0.82rem;
	font-weight: 700;
	color: #0f172a;
}
.po-page-meta-item input:focus { outline: none; box-shadow: none; }
.po-head-card { border-radius: 10px; overflow: visible; }
.po-head-card .card-body { padding: 0.75rem; }
.po-party-grid {
	display: grid;
	grid-template-columns: repeat(3, minmax(0, 1fr));
	gap: 0.65rem;
}
.po-party-col {
	min-width: 0;
	border: 1px solid #e2e8f0;
	border-radius: 10px;
	background: #fff;
	padding: 0.65rem 0.7rem 0.7rem;
}
.po-party-col .form-label { margin-bottom: 0.3rem; }
.po-party-col .select2-container--default .select2-selection--single {
	height: 38px !important;
	border-color: #cbd5e1;
	border-radius: 8px;
}
.po-party-col .select2-container--default .select2-selection--single .select2-selection__rendered {
	line-height: 36px;
	padding-left: 0.65rem;
	font-weight: 600;
}
.po-party-col .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; }
.po-party-detail {
	margin-top: 0.5rem;
	min-height: 72px;
	padding: 0.45rem 0.55rem;
	border-radius: 8px;
	background: #f8fafc;
	color: #334155;
	font-size: 0.74rem;
	line-height: 1.4;
}
.po-party-detail.is-empty { color: #94a3b8; display: flex; align-items: center; }
.po-party-meta { display: flex; flex-wrap: wrap; gap: 0.2rem 0.7rem; color: #475569; }
.po-party-address { margin-top: 0.2rem; color: #334155; }
.po-close-split {
	display: grid;
	grid-template-columns: minmax(0, 1fr) minmax(280px, 0.92fr);
	gap: 0.85rem;
	margin-top: 0.7rem;
	align-items: start;
}
.po-notes { min-width: 0; }
.po-notes textarea {
	height: 72px;
	min-height: 72px;
	resize: vertical;
	border-radius: 8px;
}
.po-totals-panel { min-width: 0; }
.po-totals-panel .po-charges { width: 100%; margin: 0; }
.po-totals-panel .po-charges th.po-amt,
.po-totals-panel .po-charges td.po-amt {
	width: 30%;
	text-align: right;
	font-weight: 700;
	font-variant-numeric: tabular-nums;
	white-space: nowrap;
	color: #0f172a;
}
.po-totals-panel .po-charges td.po-item {
	width: 34%;
	font-weight: 600;
	color: #334155;
	white-space: nowrap;
}
.po-totals-panel .po-charges td.po-detail { width: 36%; }
.po-totals-panel .po-charges .form-control {
	height: 28px;
	min-height: 28px;
	background: #fff;
}
.po-totals-panel .po-charges .form-check {
	padding-left: 1.3rem;
	margin: 0;
	min-height: 0;
}
.po-totals-panel .po-charges .form-check-input {
	margin-left: -1.3rem;
	margin-top: 0.15rem;
}
.po-totals-panel .po-charges .form-check-label {
	margin: 0;
	font-size: 0.75rem;
	font-weight: 600;
	color: #334155;
}
.po-totals-panel .po-charges tfoot td { font-size: 0.82rem; font-weight: 700; }
.po-totals-panel .po-grand {
	background: transparent;
	color: #0f172a;
	padding: 0;
	min-width: 0;
	font-size: 0.95rem;
	font-weight: 800;
	border-radius: 0;
}
#discount_percent { width: 88px; }
#discount_amount,
#other_charges_amount { text-align: right; }
@media (max-width: 991.98px) {
	.po-close-split { grid-template-columns: 1fr; }
}
@media (max-width: 575.98px) {
	.po-charges { width: 100%; }
	.po-charges th, .po-charges td { padding: 0.22rem 0.28rem !important; }
	.po-charges .form-control { min-width: 0; width: 100%; }
	.po-totals-panel .po-grand { min-width: 0; font-size: 0.88rem; padding: 0; }
}
@media (max-width: 991.98px) {
	.po-page-head { flex-wrap: wrap; }
	.po-party-grid { grid-template-columns: 1fr; }
}
@media (max-width: 575.98px) {
	.po-page-meta { width: 100%; }
	.po-page-meta-item { flex: 1 1 0; min-width: 0; }
}
.po-lines .taxable-lbl { font-weight: 600; white-space: nowrap; color: #0f172a; }
.po-lines .gst-pct-lbl, .po-lines .gst-amt-lbl { white-space: nowrap; color: #334155; }
.po-lines-card { overflow: visible; }
.po-lines-card .card-body { overflow: visible; }
.po-lines-wrap { overflow-x: auto; overflow-y: visible; }
.po-lines .line-total-lbl { font-weight: 700; white-space: nowrap; }
.po-lines .hsn-lbl { font-size: 0.75rem; white-space: nowrap; color: #334155; }
.po-line-group {
	border: 1px solid #d5deea;
	border-radius: 10px;
	margin-bottom: 0.75rem;
	background: #fff;
	overflow: visible;
	box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
}
.po-line-group.is-active { border-color: #fdba74; box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.12); }
.po-line-group.has-school { border-color: #c5d2d8; }
.po-line-group.has-school.is-active { border-color: #fdba74; }
.po-line-group.has-school .po-group-head {
	background: #e8eef1;
	border-bottom-color: #d5dee3;
}
.po-line-group.has-school .po-group-id {
	background: #fff;
	border-color: #d5dee3;
}
.po-line-group.has-school .po-group-kicker,
.po-line-group.has-school .po-group-school-label { color: #47606c; }
.po-line-group.has-school .po-group-num {
	background: #25404C;
	color: #fff;
}
.po-group-head {
	display: flex;
	flex-wrap: wrap;
	align-items: center;
	gap: 0.4rem 0.55rem;
	padding: 0.45rem 0.65rem;
	min-height: 48px;
	background: #f8fafc;
	border-bottom: 1px solid #e2e8f0;
	border-radius: 10px 10px 0 0;
}
.po-group-id {
	display: inline-flex;
	align-items: center;
	gap: 0.35rem;
	flex: 0 0 auto;
	height: 38px;
	padding: 0 0.55rem 0 0.22rem;
	border-radius: 999px;
	background: #fff;
	border: 1px solid #dbe3ee;
}
.po-group-kicker {
	font-size: 0.62rem;
	font-weight: 700;
	letter-spacing: 0.06em;
	text-transform: uppercase;
	color: #64748b;
	padding-left: 0.35rem;
}
.po-group-num {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	min-width: 1.35rem;
	height: 1.35rem;
	border-radius: 999px;
	background: var(--vendor-sidebar-bg, var(--vendor-primary, #7539ff));
	color: #fff;
	font-size: 0.72rem;
	font-weight: 700;
}
.po-group-school-label {
	margin: 0;
	flex: 0 0 auto;
	color: #475569;
	font-size: 0.72rem;
	font-weight: 700;
	letter-spacing: 0.02em;
	line-height: 38px;
	white-space: nowrap;
}
.po-group-head .po-group-school-wrap {
	flex: 1 1 220px;
	min-width: 180px;
}
.po-group-school {
	height: 38px;
	min-height: 38px;
	border-color: #cbd5e1;
	background-color: #fff;
	font-size: 0.78rem;
	font-weight: 600;
	color: #0f172a;
}
.po-group-school-wrap .select2-container { width: 100% !important; }
.po-form .po-group-school-wrap .select2-container--default .select2-selection--single {
	height: 38px !important;
	min-height: 38px;
	border-color: #cbd5e1;
	background-color: #fff;
}
.po-form .po-group-school-wrap .select2-container--default .select2-selection--single .select2-selection__rendered {
	line-height: 36px;
	font-weight: 600;
	color: #0f172a;
}
.po-form .po-group-school-wrap .select2-container--default .select2-selection--single .select2-selection__arrow {
	height: 36px;
	top: 1px;
}
.po-form .po-group-school-wrap .select2-container--default .select2-selection--single .select2-selection__clear {
	height: 36px;
	line-height: 36px;
}
.po-group-school-wrap .select2-container--default .select2-selection--single .select2-selection__placeholder {
	font-weight: 600;
	color: #64748b;
}
.po-line-group.has-school .po-group-school,
.po-line-group.has-school .po-group-school-wrap .select2-container--default .select2-selection--single {
	border-color: #a5b4fc;
	background-color: #f8faff;
}
.po-group-head .po-group-wh-wrap {
	flex: 1 1 200px;
	min-width: 170px;
}
.po-group-wh {
	height: 38px;
	min-height: 38px;
	border-color: #cbd5e1;
	background-color: #fff;
	font-size: 0.78rem;
	font-weight: 600;
	color: #0f172a;
}
.po-group-wh.is-other {
	border-color: #f59e0b;
	background-color: #fffbeb;
}
.po-group-wh-wrap .select2-container { width: 100% !important; }
.po-form .po-group-wh-wrap .select2-container--default .select2-selection--single {
	height: 38px !important;
	min-height: 38px;
	border-color: #cbd5e1;
	background-color: #fff;
}
.po-form .po-group-wh-wrap .select2-container--default .select2-selection--single .select2-selection__rendered {
	line-height: 36px;
	font-weight: 600;
	color: #0f172a;
}
.po-form .po-group-wh-wrap .select2-container--default .select2-selection--single .select2-selection__arrow {
	height: 36px;
	top: 1px;
}
.po-form .po-group-wh-wrap.is-other .select2-container--default .select2-selection--single {
	border-color: #f59e0b;
	background-color: #fffbeb;
}
.po-form .po-group-wh-wrap .select2-container--disabled .select2-selection--single {
	background-color: #f1f5f9;
	cursor: not-allowed;
}
.po-wh-opt { display: inline-flex; align-items: center; gap: 0.4rem; min-width: 0; max-width: 100%; }
.po-wh-opt i { flex: 0 0 auto; font-size: 0.95rem; color: #64748b; }
.po-wh-opt-name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.po-wh-opt-tag {
	flex: 0 0 auto;
	padding: 0 0.4rem;
	border-radius: 999px;
	font-size: 0.62rem;
	font-weight: 700;
	line-height: 1.35rem;
	letter-spacing: 0.02em;
	background: #e2e8f0;
	color: #475569;
}
.po-wh-opt.is-other i { color: #d97706; }
.po-wh-opt.is-other .po-wh-opt-tag { background: #fde68a; color: #92400e; }
.po-wh-opt.is-locked .po-wh-opt-tag { background: #e2e8f0; color: #64748b; }
.po-group-actions {
	margin-left: auto;
	display: flex;
	align-items: center;
	gap: 0.35rem;
	flex: 0 0 auto;
}
.po-group-actions .btn {
	height: 38px;
	display: inline-flex;
	align-items: center;
	font-size: 0.72rem;
	font-weight: 600;
	padding: 0 0.75rem;
	white-space: nowrap;
}
@media (max-width: 767.98px) {
	.po-group-head .po-group-school-wrap,
	.po-group-head .po-group-wh-wrap { flex: 1 1 100%; min-width: 0; }
	.po-group-actions { margin-left: 0; width: 100%; }
	.po-group-actions .btn { flex: 1 1 auto; justify-content: center; }
}
.po-add-table-bar { display: flex; justify-content: flex-start; margin: 0.1rem 0 0.55rem; }
.po-add-table-bar .btn { font-weight: 600; }
.po-line-group .po-lines { border: 0; border-radius: 0 0 10px 10px; overflow: hidden; }
.po-line-group .po-lines thead th:first-child { border-left: 0 !important; }
.po-line-group .po-lines thead th:last-child { border-right: 0 !important; }
.po-line-group .po-lines tfoot td:first-child { border-left: 0 !important; border-bottom: 0 !important; }
.po-line-group .po-lines tfoot td:last-child { border-right: 0 !important; border-bottom: 0 !important; }
.po-line-group .po-lines tfoot td { border-bottom: 0 !important; }
.po-lines,
.po-charges {
	border: 1px solid #c5d0de;
	border-collapse: collapse;
}
.po-lines th, .po-lines td,
.po-charges th, .po-charges td {
	border: 1px solid #c5d0de !important;
	padding: 0.28rem 0.4rem !important;
}
.po-lines thead th,
.po-charges thead th {
	background: var(--vendor-sidebar-bg, var(--vendor-primary, #7539ff)) !important;
	color: #fff !important;
	font-size: 0.68rem;
	text-transform: uppercase;
	letter-spacing: .03em;
	white-space: nowrap;
}
.po-lines tbody td { vertical-align: middle; background: #fffdf8; }
.po-lines tbody td.po-prod-cell { overflow: visible; position: relative; }
.po-lines tfoot td { background: #f1f5f9; font-size: 0.75rem; }
.po-charges tbody td { background: #fff; font-size: 0.75rem; vertical-align: middle; }
.po-charges tfoot td { background: #f1f5f9; }
.po-lines .form-control, .po-lines .form-select,
.po-charges .form-control { font-size: 0.78rem; min-height: 28px; padding: 0.15rem 0.35rem; }
.po-product-dd {
	position: fixed;
	z-index: 1080;
	background: #fff;
	border: 1px solid #c5d0de;
	border-radius: 8px;
	max-height: 420px;
	overflow: auto;
	box-shadow: 0 14px 36px rgba(15,23,42,.18);
	display: none;
	min-width: 520px;
}
.po-product-dd .dd-head {
	position: sticky;
	top: 0;
	z-index: 2;
	background: #f8fafc;
	border-bottom: 1px solid #e2e8f0;
	padding: 0.4rem 0.55rem;
	display: flex;
	gap: 0.35rem;
	flex-wrap: wrap;
	align-items: center;
}
.po-product-dd .dd-chip {
	border: 1px solid #cbd5e1;
	background: #fff;
	border-radius: 999px;
	padding: 0.1rem 0.55rem;
	font-size: 0.68rem;
	cursor: pointer;
	color: #334155;
}
.po-product-dd .dd-chip.active {
	background: var(--vendor-sidebar-bg, #1e293b);
	border-color: transparent;
	color: #fff;
}
.po-product-dd .dd-hint { margin-left: auto; font-size: 0.65rem; color: #94a3b8; }
.po-product-dd .item { padding: 0.45rem 0.65rem; cursor: pointer; border-bottom: 1px solid #eef2f7; display: grid; grid-template-columns: 1fr auto; gap: 0.35rem 0.75rem; align-items: center; }
.po-product-dd .item:hover,
.po-product-dd .item.active { background: #fff7ed; }
.po-product-dd .item .name { font-weight: 600; font-size: 0.8rem; line-height: 1.25; }
.po-product-dd .item .meta { font-size: 0.68rem; color: #64748b; }
.po-product-dd .item .stock { font-size: 0.72rem; font-weight: 650; white-space: nowrap; }
.po-sys-badge {
	display: inline-block;
	font-size: 0.62rem;
	font-weight: 700;
	letter-spacing: 0.02em;
	color: #0369a1;
	background: #e0f2fe;
	border-radius: 3px;
	padding: 0.05rem 0.35rem;
	margin-left: 0.35rem;
	vertical-align: middle;
	white-space: nowrap;
}
.po-product-dd .item .stock.in { color: #15803d; }
.po-product-dd .item .stock.out { color: #b91c1c; }
.po-prod-wrap .btn-browse-prod {
	position: absolute;
	right: 24px;
	top: 50%;
	transform: translateY(-50%);
	width: 20px;
	height: 20px;
	border: 0;
	background: transparent;
	color: #64748b;
	padding: 0;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	border-radius: 50%;
	cursor: pointer;
}
.po-prod-wrap .btn-browse-prod:hover { color: var(--vendor-primary, #7539ff); background: #eef2ff; }
.po-prod-wrap .prod-search { padding-right: 2.6rem; }
.po-prod-wrap.has-value .prod-search { padding-right: 2.6rem; }
.po-prod-wrap.has-value .btn-browse-prod { right: 24px; }
#poProductModal .modal-dialog { max-width: 980px; }
#poHistoryModal .modal-dialog { max-width: 760px; }
#poHistoryModal .modal-content {
	border: 0;
	border-radius: 12px;
	overflow: hidden;
	box-shadow: 0 18px 40px rgba(15, 23, 42, 0.18);
}
#poHistoryModal .modal-header {
	align-items: flex-start;
	gap: 0.75rem;
	padding: 0.85rem 1rem;
	background: var(--vendor-sidebar-bg, var(--vendor-primary, #25404C));
	color: #fff;
	border-bottom: 0;
}
#poHistoryModal .po-hist-kicker {
	font-size: 0.66rem;
	font-weight: 700;
	letter-spacing: 0.06em;
	text-transform: uppercase;
	color: rgba(255,255,255,0.72);
	margin-bottom: 0.15rem;
}
#poHistoryModal .modal-title {
	font-size: 0.95rem;
	font-weight: 700;
	line-height: 1.3;
	color: #fff;
}
#poHistoryModal .modal-body { padding: 0.9rem 1rem 0.75rem; background: #f8fafc; }
#poHistoryModal .po-hist-stats {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 0.65rem;
	margin-bottom: 0.8rem;
}
#poHistoryModal .po-hist-stat {
	padding: 0.6rem 0.75rem;
	border: 1px solid #d8e0ea;
	border-radius: 8px;
	background: #fff;
}
#poHistoryModal .po-hist-stat span {
	display: block;
	font-size: 0.68rem;
	font-weight: 700;
	letter-spacing: 0.03em;
	text-transform: uppercase;
	color: #64748b;
	margin-bottom: 0.15rem;
}
#poHistoryModal .po-hist-stat strong {
	display: block;
	font-size: 1.05rem;
	font-weight: 700;
	color: #0f172a;
}
#poHistoryModal .po-hist-stat.is-rate strong { color: var(--vendor-primary, #25404C); }
#poHistoryModal .po-hist-table-wrap {
	border: 1px solid #c5d0de;
	border-radius: 8px;
	overflow: hidden;
	background: #fff;
}
#poHistoryModal .po-hist-table { margin: 0; }
#poHistoryModal .po-hist-table th,
#poHistoryModal .po-hist-table td {
	border-color: #e2e8f0;
	padding: 0.42rem 0.55rem;
	font-size: 0.76rem;
	vertical-align: middle;
}
#poHistoryModal .po-hist-table thead th {
	background: var(--vendor-sidebar-bg, var(--vendor-primary, #25404C));
	color: #fff;
	font-size: 0.66rem;
	font-weight: 700;
	letter-spacing: 0.03em;
	text-transform: uppercase;
	white-space: nowrap;
	border-color: transparent;
}
#poHistoryModal .po-hist-table tbody tr:hover td { background: #f8fafc; }
#poHistoryModal .po-hist-empty {
	padding: 1.35rem 0.75rem !important;
	color: #64748b;
	font-size: 0.8rem;
}
#poHistoryModal .use-rate {
	font-size: 0.68rem;
	font-weight: 700;
	padding: 0.15rem 0.5rem;
	background: var(--vendor-primary, #25404C);
	border-color: var(--vendor-primary, #25404C);
}
#poHistoryModal .modal-footer {
	padding: 0.55rem 1rem;
	background: #fff;
	border-top: 1px solid #e2e8f0;
}
#poHistoryModal .modal-footer .btn { font-size: 0.75rem; font-weight: 600; }
#poProductModal .po-pick-chips .btn { font-size: 0.72rem; padding: 0.2rem 0.55rem; }
#poProductModal .table thead th { font-size: 0.7rem; white-space: nowrap; }
#poProductModal .table td { font-size: 0.78rem; vertical-align: middle; }
#poProductModal .po-pick-row { cursor: pointer; }
#poProductModal .po-pick-row:hover,
#poProductModal .po-pick-row.active { background: #fff7ed; }
#poProductModal .po-subfilters { border: 1px solid #e2e8f0; border-radius: 6px; padding: 0.55rem 0.65rem; background: #f8fafc; margin-bottom: 0.55rem; display: none; }
#poProductModal .po-subfilters.show { display: block; }
#poProductModal .po-subfilters .sa-title { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #64748b; margin-bottom: 0.35rem; }
#poProductModal .po-subfilters .form-label { font-size: 0.68rem; margin-bottom: 0.1rem; font-weight: 600; }
#poProductModal .po-subfilters .form-select-sm { min-height: 28px; font-size: 0.75rem; padding-top: 0.15rem; padding-bottom: 0.15rem; }
.po-tax-bar { background: #eef1f5; border: 1px solid #c5d0de; border-radius: 6px; padding: 0.35rem 0.55rem; font-size: 0.72rem; }
.po-tax-bar span { margin-right: 0.85rem; }
.po-tax-bar .tax { color: #2563eb; font-weight: 600; }
.po-grand { background: var(--vendor-sidebar-bg, var(--vendor-primary, #7539ff)); color: #fff; border-radius: 4px; padding: 0.35rem 0.75rem; font-weight: 800; font-size: 1.15rem; letter-spacing: 0.01em; display: inline-block; min-width: 7.5rem; text-align: right; }
.po-active-row { box-shadow: inset 3px 0 0 #f97316; }
.po-actions { display: inline-flex; flex-direction: row; align-items: center; gap: 0.25rem; white-space: nowrap; }
.po-actions .btn { flex: 0 0 auto; padding: 0.15rem 0.35rem; }
.po-line-meta { display: inline-flex; flex-direction: row; align-items: center; gap: 0.3rem; white-space: nowrap; }
.po-line-meta .line-no { min-width: 1rem; font-weight: 600; font-size: 0.75rem; }
.po-line-meta .btn-hist { color: var(--vendor-primary, #7539ff); line-height: 1; padding: 0; border: 0; background: transparent; display: inline-flex; align-items: center; }
.po-line-meta .btn-hist i { font-size: 0.95rem; }
.po-shortcuts {
	display: flex;
	flex-wrap: wrap;
	gap: 0.28rem;
	margin-top: 0.28rem;
}
.po-shortcuts span {
	display: inline-flex;
	align-items: center;
	gap: 0.22rem;
	padding: 0.1rem 0.42rem;
	border: 1px solid #d5deea;
	border-radius: 999px;
	background: #f8fafc;
	color: #475569;
	font-size: 0.66rem;
	line-height: 1.3;
	white-space: nowrap;
}
.po-shortcuts kbd {
	display: inline-block;
	padding: 0;
	font-size: 0.64rem;
	font-weight: 700;
	border: 0;
	background: transparent;
	color: #334155;
}
.po-form .select2-container { width: 100% !important; }
.po-form .select2-container--default .select2-selection--single {
	min-height: 30px;
	height: 30px;
	border: 1px solid #ced4da;
	border-radius: 0.25rem;
	padding: 0;
	position: relative;
}
.po-form .select2-container--default .select2-selection--single .select2-selection__rendered {
	line-height: 28px;
	padding-left: 0.5rem;
	padding-right: 2.4rem;
	font-size: 0.78rem;
	color: #212529;
}
.po-form .select2-container--default .select2-selection--single .select2-selection__arrow {
	height: 28px;
	right: 4px;
	top: 1px;
}
.po-form .select2-container--default .select2-selection--single .select2-selection__clear {
	position: absolute;
	right: 22px;
	top: 0;
	height: 28px;
	line-height: 28px;
	margin: 0;
	padding: 0 4px;
	font-size: 1rem;
	color: #64748b;
	float: none !important;
}
.po-form .select2-container--default .select2-selection--single .select2-selection__clear:hover {
	color: #dc2626;
}
.po-form .select2-dropdown { font-size: 0.78rem; border-color: #ced4da; }
.po-form .select2-results__option { padding: 0.3rem 0.55rem; }
.po-prod-wrap { position: relative; display: block; }
.po-prod-wrap .prod-search { padding-right: 1.7rem; }
.po-prod-wrap .btn-clear-prod {
	position: absolute;
	right: 4px;
	top: 50%;
	transform: translateY(-50%);
	width: 20px;
	height: 20px;
	border: 0;
	background: transparent;
	color: #64748b;
	padding: 0;
	line-height: 1;
	display: none;
	align-items: center;
	justify-content: center;
	border-radius: 50%;
	cursor: pointer;
}
.po-prod-wrap .btn-clear-prod i { font-size: 0.85rem; }
.po-prod-wrap .btn-clear-prod:hover { color: #dc2626; background: #fee2e2; }
.po-prod-wrap.has-value .btn-clear-prod { display: inline-flex; }
</style>

<?php
	$edit_po = isset($edit_po) && is_array($edit_po) ? $edit_po : NULL;
	$is_edit_mode = !empty($edit_po['id']);
	$po_has_receipts = !empty($po_has_receipts);
	$edit_po_date = $is_edit_mode && !empty($edit_po['po_date']) ? $edit_po['po_date'] : date('Y-m-d');
?>
<div class="po-page-head">
	<div class="po-page-head-main">
		<a href="<?php echo base_url('purchase-in/orders'); ?>" class="page-back-btn" title="Back" aria-label="Back">
			<i class="isax isax-arrow-left-2"></i>
		</a>
		<div>
			<h6><?php echo $is_edit_mode ? 'Edit Purchase Order' : 'New Purchase Order'; ?></h6>
			<div class="po-shortcuts">
				<span><kbd>Enter</kbd> next</span>
				<span><kbd>↑</kbd><kbd>↓</kbd> products</span>
				<span><kbd>F2</kbd> browse</span>
				<span><kbd>Ctrl</kbd>+<kbd>S</kbd> save</span>
				<span><kbd>Ctrl</kbd>+<kbd>I</kbd> add</span>
				<span><kbd>Ctrl</kbd>+<kbd>D</kbd> delete</span>
				<span><kbd>Ctrl</kbd>+<kbd>H</kbd> history</span>
			</div>
		</div>
	</div>
	<div class="po-page-meta">
		<label class="po-page-meta-item" for="po_date">
			<span>PO Date</span>
			<input type="date" id="po_date" class="form-control form-control-sm" value="<?php echo htmlspecialchars($edit_po_date); ?>" disabled>
		</label>
		<label class="po-page-meta-item" for="po_no">
			<span>PO No · FY <?php echo htmlspecialchars((string)$suggested['fy_label']); ?></span>
			<input type="text" id="po_no" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$suggested['po_no']); ?>" readonly>
		</label>
	</div>
</div>

<div class="po-form" id="poForm">
	<input type="hidden" id="po_id" value="<?php echo $is_edit_mode ? (int)$edit_po['id'] : ''; ?>">
	<?php if ($is_edit_mode && $po_has_receipts): ?>
		<div class="alert alert-warning py-2 px-3 mb-2">Company, warehouse and vendor stay locked because this order already has a receipt. Quantity cannot go below what was received.</div>
	<?php endif; ?>
	<div class="card po-head-card mb-2">
		<div class="card-body">
			<div class="po-party-grid">
				<div class="po-party-col" id="boxCompany">
					<label class="form-label" for="company_id">Company <span class="text-danger">*</span></label>
					<select id="company_id" class="form-select form-select-sm po-select2">
						<option value="">Select company</option>
						<?php foreach ($companies as $c): ?>
							<option value="<?php echo (int)$c['id']; ?>" <?php echo ($is_edit_mode && (int)$edit_po['company_id'] === (int)$c['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars((string)$c['company_name']); ?></option>
						<?php endforeach; ?>
					</select>
					<div class="po-party-detail is-empty" data-field="body">Billing details appear here</div>
				</div>
				<div class="po-party-col" id="boxWarehouse">
					<label class="form-label" for="warehouse_id">Warehouse <span class="text-danger">*</span></label>
					<select id="warehouse_id" class="form-select form-select-sm po-select2">
						<option value="">Select warehouse</option>
						<?php foreach ($warehouses as $w): if ((int)$w['status'] !== 1) continue; ?>
							<option value="<?php echo (int)$w['id']; ?>" <?php echo ($is_edit_mode && (int)$edit_po['warehouse_id'] === (int)$w['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars((string)$w['warehouse_name']); ?></option>
						<?php endforeach; ?>
					</select>
					<div class="po-party-detail is-empty" data-field="body">Shipping details appear here</div>
				</div>
				<div class="po-party-col" id="boxVendor">
					<label class="form-label" for="purchase_vendor_id">Vendor <span class="text-danger">*</span></label>
					<select id="purchase_vendor_id" class="form-select form-select-sm po-select2">
						<option value="">Select vendor</option>
						<?php foreach ($active_suppliers as $s): ?>
							<option value="<?php echo (int)$s['id']; ?>" <?php echo ($is_edit_mode && (int)$edit_po['purchase_vendor_id'] === (int)$s['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars((string)$s['vendor_name']); ?></option>
						<?php endforeach; ?>
					</select>
					<div class="po-party-detail is-empty" data-field="body">Select a vendor to see GST, contact and address</div>
				</div>
			</div>
		</div>
	</div>

	<div class="row g-2">
		<div class="col-12">
			<div class="card po-lines-card mb-2">
				<div class="card-body">
					<div id="poLineGroups"></div>
					<div class="po-add-table-bar">
						<button type="button" class="btn btn-outline-primary btn-sm" id="btnAddPoTable"><i class="isax isax-add me-1"></i>Add table</button>
					</div>
					<div class="po-close-split">
						<div class="po-notes">
							<label class="form-label" for="po_notes">Narration (PO)</label>
							<textarea id="po_notes" class="form-control form-control-sm" rows="2" placeholder="Narration for PO invoice"></textarea>
						</div>
						<div class="po-totals-panel">
							<table class="po-charges" id="taxBar">
								<thead>
									<tr>
										<th>Particulars</th>
										<th>Details</th>
										<th class="po-amt">Amount</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td class="po-item">Basic</td>
										<td class="po-detail"></td>
										<td class="po-amt" id="sumBasic">₹0.00</td>
									</tr>
									<tr>
										<td class="po-item">Discount</td>
										<td class="po-detail"><input type="number" step="0.01" min="0" class="form-control form-control-sm" id="discount_percent" value="" placeholder="%" title="Discount % on Basic"></td>
										<td class="po-amt"><input type="number" step="0.01" min="0" class="form-control form-control-sm" id="discount_amount" value="" placeholder="Amount" title="Discount amount"></td>
									</tr>
									<tr>
										<td class="po-item">Taxable</td>
										<td class="po-detail"></td>
										<td class="po-amt" id="sumTaxable">₹0.00</td>
									</tr>
									<tr>
										<td class="po-item">GST</td>
										<td class="po-detail"></td>
										<td class="po-amt" id="sumGst">₹0.00</td>
									</tr>
									<tr>
										<td class="po-item">Other charges</td>
										<td class="po-detail"><input type="text" class="form-control form-control-sm" id="other_charges_desc" placeholder="Description"></td>
										<td class="po-amt"><input type="number" step="0.01" min="0" class="form-control form-control-sm" id="other_charges_amount" value="" placeholder="Amount"></td>
									</tr>
									<tr>
										<td class="po-item">
											<div class="form-check mb-0">
												<input class="form-check-input" type="checkbox" id="apply_round_off">
												<label class="form-check-label" for="apply_round_off">Round off</label>
											</div>
										</td>
										<td class="po-detail"></td>
										<td class="po-amt" id="roundOffAmt"></td>
									</tr>
								</tbody>
								<tfoot>
									<tr>
										<td colspan="2">Grand Total</td>
										<td class="po-amt"><span class="po-grand" id="grandTotal">₹0.00</span></td>
									</tr>
								</tfoot>
							</table>
							<span class="d-none" id="effDiscount"></span>
							<span class="d-none" id="effOther"></span>
							<span class="d-none" id="effRound"></span>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>

	<div class="d-flex justify-content-end gap-2 mt-2 mb-3">
		<a href="<?php echo base_url('purchase-in/orders'); ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
		<button type="button" class="btn btn-primary btn-sm" id="btnSavePo"><i class="isax isax-tick-circle me-1"></i><?php echo $is_edit_mode ? 'Update Purchase Order' : 'Save Purchase Order'; ?></button>
	</div>
</div>

<!-- Smart product picker modal -->
<div class="modal fade" id="poProductModal" tabindex="-1">
	<div class="modal-dialog modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header py-2" style="background:var(--vendor-sidebar-bg,#1e293b);color:#fff;">
				<h6 class="modal-title mb-0">Find Product</h6>
				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<div class="row g-2 align-items-end mb-2">
					<div class="col-md-8">
						<label class="form-label mb-1" style="font-size:0.72rem;">Search (name / SKU / code / HSN — multi word)</label>
						<input type="text" id="poPickSearch" class="form-control form-control-sm" placeholder="e.g. a4 long 164  or  arihant chemistry" autocomplete="off">
					</div>
					<div class="col-md-4">
						<label class="form-label mb-1" style="font-size:0.72rem;">In stock only</label>
						<div class="form-check form-switch mt-1">
							<input class="form-check-input" type="checkbox" id="poPickInStock">
							<label class="form-check-label" for="poPickInStock" style="font-size:0.75rem;">Show stocked first</label>
						</div>
					</div>
				</div>
				<div class="po-pick-chips d-flex flex-wrap gap-1 mb-2" id="poPickTypes">
					<button type="button" class="btn btn-sm btn-dark" data-type="all">All</button>
					<?php if ($has_textbook_feature): ?>
						<button type="button" class="btn btn-sm btn-outline-secondary" data-type="textbook">Textbook</button>
					<?php endif; ?>
					<?php if ($has_notebook_feature): ?>
						<button type="button" class="btn btn-sm btn-outline-secondary" data-type="notebook">Notebook</button>
					<?php endif; ?>
					<?php if ($has_stationery_feature): ?>
						<button type="button" class="btn btn-sm btn-outline-secondary" data-type="stationery">Stationery</button>
					<?php endif; ?>
					<button type="button" class="btn btn-sm btn-outline-secondary" data-type="individual">Individual</button>
					<?php if ($has_uniform_feature): ?>
						<button type="button" class="btn btn-sm btn-outline-secondary" data-type="uniform">Uniform</button>
					<?php endif; ?>
					<?php if ($has_shoe_feature): ?>
						<button type="button" class="btn btn-sm btn-outline-secondary" data-type="shoe">Shoe</button>
					<?php endif; ?>
				</div>

				<div class="po-subfilters" id="poSubTextbook">
					<div class="sa-title">Textbook filters</div>
					<div class="row g-2">
						<div class="col-md-3">
							<label class="form-label">Publisher</label>
							<select id="poFltPublisher" class="form-select form-select-sm">
								<option value="">All Publishers</option>
								<?php foreach ($pf_publishers as $pub): ?>
									<option value="<?php echo (int)$pub['id']; ?>"><?php echo htmlspecialchars((string)$pub['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-3">
							<label class="form-label">Board</label>
							<select id="poFltBoard" class="form-select form-select-sm">
								<option value="">All Boards</option>
								<?php foreach ($pf_boards as $b): ?>
									<option value="<?php echo (int)$b['id']; ?>"><?php echo htmlspecialchars((string)$b['board_name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-2">
							<label class="form-label">Grade / Age</label>
							<select id="poFltGradeAgeType" class="form-select form-select-sm">
								<option value="">Select type</option>
								<option value="grade">Grade</option>
								<option value="age">Age</option>
							</select>
						</div>
						<div class="col-md-2" id="poFltGradeWrap">
							<label class="form-label">Grade</label>
							<select id="poFltGrade" class="form-select form-select-sm">
								<option value="">All Grades</option>
								<?php foreach ($pf_grades as $g): ?>
									<option value="<?php echo (int)$g['id']; ?>"><?php echo htmlspecialchars((string)$g['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-2" id="poFltAgeWrap" style="display:none;">
							<label class="form-label">Age</label>
							<select id="poFltAge" class="form-select form-select-sm">
								<option value="">All Ages</option>
								<?php foreach ($pf_ages as $a): ?>
									<option value="<?php echo (int)$a['id']; ?>"><?php echo htmlspecialchars((string)$a['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>

				<div class="po-subfilters" id="poSubNotebook">
					<div class="sa-title">Notebook filters</div>
					<div class="row g-2">
						<div class="col-md-4">
							<label class="form-label">Brand / Publisher</label>
							<select id="poFltNotebookBrand" class="form-select form-select-sm">
								<option value="">All Brands</option>
								<?php foreach ($pf_publishers as $pub): ?>
									<option value="<?php echo (int)$pub['id']; ?>"><?php echo htmlspecialchars((string)$pub['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>

				<div class="po-subfilters" id="poSubUniform">
					<div class="sa-title">Uniform filters</div>
					<div class="row g-2">
						<div class="col-md-4">
							<label class="form-label">School</label>
							<select id="poFltUniformSchool" class="form-select form-select-sm">
								<option value="">All Schools</option>
								<?php foreach ($pf_schools as $sch): ?>
									<option value="<?php echo (int)$sch['id']; ?>"><?php echo htmlspecialchars((string)$sch['school_name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-4">
							<label class="form-label">Uniform Type</label>
							<select id="poFltUniformType" class="form-select form-select-sm">
								<option value="">All Types</option>
								<?php foreach ($pf_uniform_types as $ut): ?>
									<option value="<?php echo (int)$ut['id']; ?>"><?php echo htmlspecialchars((string)$ut['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>

				<div class="po-subfilters" id="poSubShoe">
					<div class="sa-title">Shoe filters</div>
					<div class="row g-2">
						<div class="col-md-4">
							<label class="form-label">School</label>
							<select id="poFltShoeSchool" class="form-select form-select-sm">
								<option value="">All Schools</option>
								<?php foreach ($pf_schools as $sch): ?>
									<option value="<?php echo (int)$sch['id']; ?>"><?php echo htmlspecialchars((string)$sch['school_name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-4">
							<label class="form-label">Shoe Type</label>
							<select id="poFltShoeType" class="form-select form-select-sm">
								<option value="">All Types</option>
								<?php foreach ($pf_shoe_types as $ut): ?>
									<option value="<?php echo (int)$ut['id']; ?>"><?php echo htmlspecialchars((string)$ut['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>

				<div class="po-subfilters" id="poSubStationery">
					<div class="sa-title">Stationery filters</div>
					<div class="row g-2">
						<div class="col-md-4">
							<label class="form-label">Category</label>
							<select id="poFltCategory" class="form-select form-select-sm">
								<option value="">All Categories</option>
								<?php foreach ($pf_st_cats as $cat): ?>
									<option value="<?php echo (int)$cat['id']; ?>"><?php echo htmlspecialchars((string)$cat['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-4">
							<label class="form-label">Brand</label>
							<select id="poFltBrand" class="form-select form-select-sm">
								<option value="">All Brands</option>
								<?php foreach ($pf_st_brands as $br): ?>
									<option value="<?php echo (int)$br['id']; ?>"><?php echo htmlspecialchars((string)$br['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-4">
							<label class="form-label">Colour</label>
							<select id="poFltColour" class="form-select form-select-sm">
								<option value="">All Colours</option>
								<?php foreach ($pf_st_colours as $cl): ?>
									<option value="<?php echo (int)$cl['id']; ?>"><?php echo htmlspecialchars((string)$cl['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>

				<div class="d-flex justify-content-between align-items-center mb-1">
					<small class="text-muted" id="poPickCount">Type to search · check multiple · Add Selected</small>
					<small class="text-muted">Space toggle · Enter add selected</small>
				</div>
				<div class="table-responsive border rounded" style="max-height:420px;">
					<table class="table table-sm table-hover mb-0">
						<thead class="table-light sticky-top">
							<tr>
								<th style="width:36px" class="text-center">
									<input type="checkbox" class="form-check-input m-0" id="poPickSelectAll" title="Select all">
								</th>
								<th style="width:36px">#</th>
								<th>Product</th>
								<th style="width:95px">Type</th>
								<th style="width:110px">SKU / Code</th>
								<th style="width:70px" class="text-end">Stock</th>
								<th style="width:80px" class="text-end">CP</th>
								<th style="width:70px"></th>
							</tr>
						</thead>
						<tbody id="poPickBody">
							<tr><td colspan="8" class="text-center text-muted py-4">Start typing to find products</td></tr>
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer py-2">
				<small class="text-muted me-auto" id="poPickSelectedCount">0 selected</small>
				<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary btn-sm" id="poPickAddSelected" disabled>
					<i class="isax isax-add me-1"></i>Add Selected
				</button>
			</div>
		</div>
	</div>
</div>

<!-- Product history modal -->
<div class="modal fade" id="poHistoryModal" tabindex="-1">
	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header">
				<div>
					<div class="po-hist-kicker">Purchase history</div>
					<h6 class="modal-title mb-0" id="poHistoryTitle">Product</h6>
				</div>
				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="po-hist-stats">
					<div class="po-hist-stat is-rate">
						<span>Last Purchase</span>
						<strong id="histLastPurchase">₹0.00</strong>
					</div>
					<div class="po-hist-stat">
						<span>Current Stock</span>
						<strong id="histStock">0</strong>
					</div>
				</div>
				<div class="table-responsive po-hist-table-wrap">
					<table class="table table-sm po-hist-table mb-0">
						<thead>
							<tr>
								<th style="width:42px">#</th>
								<th>Date</th>
								<th>Vendor</th>
								<th>PO No</th>
								<th class="text-end">Qty</th>
								<th class="text-end">Rate</th>
								<th style="width:64px"></th>
							</tr>
						</thead>
						<tbody id="histBody"></tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<small class="text-muted me-auto">Press Esc to close</small>
				<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<script>
(function(){
	var urls = {
		party: <?php echo json_encode(base_url('purchase-in/party-details')); ?>,
		warehouses: <?php echo json_encode(base_url('purchase-in/warehouses-by-company')); ?>,
		search: <?php echo json_encode(base_url('purchase-in/product-search')); ?>,
		history: <?php echo json_encode(base_url('purchase-in/product-history')); ?>,
		save: <?php echo json_encode(base_url('purchase-in/orders/save')); ?>
	};
	var companyStateId = 0, warehouseStateId = 0, vendorStateId = 0, activeRow = null, openDd = null, openInput = null, ddIndex = -1;
	var discountSource = 'percent';
	var pickType = 'all', pickIndex = -1, pickRows = [], pickTimer = null, pickForRow = null, ddType = 'all', searchSeq = 0;

	function currentProdFilters(){
		var schoolId = '';
		var uniformTypeId = '';
		if (pickType === 'uniform') {
			schoolId = (document.getElementById('poFltUniformSchool') || {}).value || '';
			uniformTypeId = (document.getElementById('poFltUniformType') || {}).value || '';
		} else if (pickType === 'shoe') {
			schoolId = (document.getElementById('poFltShoeSchool') || {}).value || '';
			uniformTypeId = (document.getElementById('poFltShoeType') || {}).value || '';
		}
		return {
			publisher_id: (document.getElementById('poFltPublisher') || {}).value || '',
			board_id: (document.getElementById('poFltBoard') || {}).value || '',
			grade_age_type: (document.getElementById('poFltGradeAgeType') || {}).value || '',
			grade_id: (document.getElementById('poFltGrade') || {}).value || '',
			age_id: (document.getElementById('poFltAge') || {}).value || '',
			category_id: (document.getElementById('poFltCategory') || {}).value || '',
			brand_id: (document.getElementById('poFltBrand') || {}).value || '',
			colour_id: (document.getElementById('poFltColour') || {}).value || '',
			notebook_brand_id: (document.getElementById('poFltNotebookBrand') || {}).value || '',
			school_id: schoolId,
			uniform_type_id: uniformTypeId
		};
	}
	function syncSubFilterPanels(type){
		var tb = document.getElementById('poSubTextbook');
		var nb = document.getElementById('poSubNotebook');
		var st = document.getElementById('poSubStationery');
		var uni = document.getElementById('poSubUniform');
		var shoe = document.getElementById('poSubShoe');
		if (tb) tb.classList.toggle('show', type === 'textbook');
		if (nb) nb.classList.toggle('show', type === 'notebook');
		if (st) st.classList.toggle('show', type === 'stationery');
		if (uni) uni.classList.toggle('show', type === 'uniform');
		if (shoe) shoe.classList.toggle('show', type === 'shoe');
		syncGradeAgeWrap();
	}
	function syncGradeAgeWrap(){
		var t = (document.getElementById('poFltGradeAgeType') || {}).value || '';
		var gw = document.getElementById('poFltGradeWrap');
		var aw = document.getElementById('poFltAgeWrap');
		if (gw) gw.style.display = (t === 'age') ? 'none' : '';
		if (aw) aw.style.display = (t === 'age') ? '' : 'none';
		if (t !== 'grade' && document.getElementById('poFltGrade')) document.getElementById('poFltGrade').value = '';
		if (t !== 'age' && document.getElementById('poFltAge')) document.getElementById('poFltAge').value = '';
	}
	function clearTypeSubFilters(type){
		if (type !== 'textbook') {
			['poFltPublisher','poFltBoard','poFltGradeAgeType','poFltGrade','poFltAge'].forEach(function(id){
				var el = document.getElementById(id); if (el) el.value = '';
			});
		}
		if (type !== 'notebook') {
			var nb = document.getElementById('poFltNotebookBrand'); if (nb) nb.value = '';
		}
		if (type !== 'stationery') {
			['poFltCategory','poFltBrand','poFltColour'].forEach(function(id){
				var el = document.getElementById(id); if (el) el.value = '';
			});
		}
		if (type !== 'uniform') {
			['poFltUniformSchool','poFltUniformType'].forEach(function(id){
				var el = document.getElementById(id); if (el) el.value = '';
			});
		}
		if (type !== 'shoe') {
			['poFltShoeSchool','poFltShoeType'].forEach(function(id){
				var el = document.getElementById(id); if (el) el.value = '';
			});
		}
		syncGradeAgeWrap();
	}

	function money(n){ return '₹' + (Number(n)||0).toFixed(2); }
	function num(n){ return (Number(n)||0).toFixed(2); }
	function blankIfZero(n){
		var v = Number(n)||0;
		return v ? num(v) : '';
	}
	function blankMoneyIfZero(n){
		var v = Number(n)||0;
		return v ? money(v) : '';
	}
	function fieldNum(el){
		if (!el) return 0;
		var raw = (el.value === undefined || el.value === null) ? '' : String(el.value).trim();
		if (raw === '') return 0;
		return Number(raw)||0;
	}
	function focusField(el){ if (!el) return; el.focus(); if (el.select) try { el.select(); } catch(e){} }
	function ddItems(){ return openDd ? openDd.querySelectorAll('.item[data-selectable="1"]') : []; }
	function highlightDd(idx){
		var items = ddItems();
		Array.prototype.forEach.call(items, function(it){ it.classList.remove('active'); });
		if (!items.length) { ddIndex = -1; return; }
		if (idx < 0) idx = items.length - 1;
		if (idx >= items.length) idx = 0;
		ddIndex = idx;
		items[ddIndex].classList.add('active');
		if (items[ddIndex].scrollIntoView) items[ddIndex].scrollIntoView({ block: 'nearest' });
	}
	function pickDdItem(){
		var items = ddItems();
		if (!items.length || ddIndex < 0 || !items[ddIndex]) return false;
		items[ddIndex].click();
		return true;
	}
	function deleteActiveRow(){
		if (!activeRow) return;
		var btn = activeRow.querySelector('.btn-del');
		if (btn) btn.click();
	}
	function savePo(){
		var btn = document.getElementById('btnSavePo');
		if (btn && !btn.disabled) btn.click();
	}

	function renderParty(boxId, data){
		var el = document.querySelector('#'+boxId+' [data-field="body"]');
		if (!el) return;
		if (!data) {
			el.classList.add('is-empty');
			el.textContent = boxId === 'boxWarehouse' ? 'Shipping details appear here' : (boxId === 'boxVendor' ? 'Select a vendor to see GST, contact and address' : 'Billing details appear here');
			return;
		}
		el.classList.remove('is-empty');
		var meta = [];
		if (data.gst) meta.push('GST '+esc(data.gst));
		if (data.fssai) meta.push('FSSAI '+esc(data.fssai));
		if (data.contact) meta.push('Contact '+esc(data.contact));
		if (data.phone) meta.push(esc(data.phone));
		var address = (data.address && data.address !== '-') ? data.address : '';
		if (!meta.length && !address) {
			el.classList.add('is-empty');
			el.textContent = 'No details on file';
			return;
		}
		var html = meta.length ? '<div class="po-party-meta">'+meta.map(function(item){ return '<span>'+item+'</span>'; }).join('')+'</div>' : '';
		if (address) html += '<div class="po-party-address">'+esc(address)+'</div>';
		el.innerHTML = html;
	}
	function esc(s){ var d=document.createElement('div'); d.textContent=s==null?'':String(s); return d.innerHTML; }
	var poSchools = <?php
		$__po_schools = array();
		if (!empty($schools) && is_array($schools)) {
			foreach ($schools as $__sch) {
				$__po_schools[] = array(
					'id' => (int)$__sch['id'],
					'name' => isset($__sch['school_name']) ? (string)$__sch['school_name'] : ''
				);
			}
		}
		echo json_encode($__po_schools, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	?>;
	function schoolSelectHtml(selectedId){
		var sel = String(selectedId || '');
		var html = '<select class="form-select form-select-sm po-group-school" title="School for every product in this table. Leave as No school if none.">';
		html += '<option value="">No school</option>';
		poSchools.forEach(function(s){
			html += '<option value="'+esc(String(s.id))+'"'+(sel === String(s.id) ? ' selected' : '')+'>'+esc(s.name)+'</option>';
		});
		html += '</select>';
		return html;
	}
	var poWarehouseNames = <?php
		$__po_wh_names = array();
		foreach ($warehouses as $__w) {
			$__po_wh_names[(string)(int)$__w['id']] = (string)$__w['warehouse_name'];
		}
		echo json_encode((object)$__po_wh_names, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	?>;
	/** Per-table delivery warehouse. Empty value = the PO's main warehouse. */
	function groupWarehouseSelectHtml(selectedId){
		return '<select class="form-select form-select-sm po-group-wh" data-selected="'+esc(String(selectedId || ''))+'" title="Warehouse this table\'s products are delivered to"></select>';
	}
	function mainWarehouseId(){
		var main = document.getElementById('warehouse_id');
		return main ? String(main.value || '') : '';
	}
	function syncGroupWarehouseSelect(sel){
		var main = document.getElementById('warehouse_id');
		var mainId = mainWarehouseId();
		var want = sel.options.length ? String(sel.value || '') : String(sel.getAttribute('data-selected') || '');
		if (want === mainId) want = '';
		var mainName = mainId ? (poWarehouseNames[mainId] || '') : '';
		var html = '<option value="">'+esc(mainName || 'Choose the PO warehouse first')+'</option>';
		var seen = {};
		var others = 0;
		Array.prototype.forEach.call(main ? main.options : [], function(o){
			if (!o.value || o.value === mainId) return;
			seen[o.value] = true;
			others++;
			html += '<option value="'+esc(o.value)+'">'+esc(o.textContent)+'</option>';
		});
		if (want && !seen[want]) {
			html += '<option value="'+esc(want)+'">'+esc((poWarehouseNames[want] || ('Warehouse #' + want)) + ' (not linked to company)')+'</option>';
		}
		sel.innerHTML = html;
		sel.value = want;
		sel.setAttribute('data-selected', want);
		var locked = sel.getAttribute('data-locked') === '1';
		sel.disabled = locked || (!others && !want);
		if (locked) {
			sel.title = 'Locked: stock for this table was already received into this warehouse.';
		} else if (!others && !want) {
			sel.title = mainId
				? 'Only one warehouse is linked to this company. Link more warehouses to deliver a table elsewhere.'
				: 'Choose the PO warehouse first.';
		} else {
			sel.title = "Warehouse this table's products are delivered to";
		}
		syncGroupWarehouseLook(sel);
	}
	function syncGroupWarehouseLook(sel){
		var other = !!sel.value;
		sel.classList.toggle('is-other', other);
		var wrap = sel.closest ? sel.closest('.po-group-wh-wrap') : null;
		if (wrap) {
			wrap.classList.toggle('is-other', other);
			wrap.title = sel.title;
		}
		if (select2Ready()) {
			var $el = window.jQuery(sel);
			if ($el.hasClass('select2-hidden-accessible')) $el.trigger('change.select2');
		}
	}
	function warehouseOptionView(sel, opt){
		var $ = window.jQuery;
		var isMain = !opt.id;
		var locked = sel.getAttribute('data-locked') === '1';
		var tag = locked ? 'Received' : (isMain ? 'Same as PO' : 'Other');
		var $row = $('<span class="po-wh-opt"></span>')
			.toggleClass('is-other', !isMain)
			.toggleClass('is-locked', locked);
		$row.append('<i class="isax isax-building-4"></i>');
		$row.append($('<span class="po-wh-opt-name"></span>').text(opt.text || ''));
		if (mainWarehouseId()) $row.append($('<span class="po-wh-opt-tag"></span>').text(tag));
		return $row;
	}
	function initGroupWarehouseSelect(group){
		if (!group || !select2Ready()) return;
		var sel = group.querySelector('.po-group-wh');
		if (!sel) return;
		var $el = window.jQuery(sel);
		if ($el.hasClass('select2-hidden-accessible')) $el.select2('destroy');
		$el.select2({
			width: '100%',
			minimumResultsForSearch: 8,
			templateSelection: function(opt){ return warehouseOptionView(sel, opt); },
			templateResult: function(opt){ return opt.id === undefined ? opt.text : warehouseOptionView(sel, opt); }
		});
	}
	function syncGroupWarehouseOptions(){
		Array.prototype.forEach.call(document.querySelectorAll('#poLineGroups .po-group-wh'), syncGroupWarehouseSelect);
	}
	function groupWarehouseId(group){
		var sel = group ? group.querySelector('.po-group-wh') : null;
		return sel ? String(sel.value || '') : '';
	}
	function lineRows(){
		return document.querySelectorAll('#poLineGroups .po-lines tbody tr');
	}
	function groupOf(tr){
		return tr && tr.closest ? tr.closest('.po-line-group') : null;
	}
	function groupSchoolMeta(group){
		var sel = group ? group.querySelector('.po-group-school') : null;
		if (!sel) return { school_id: '', school_name: '' };
		var id = sel.value || '';
		var name = '';
		if (id && sel.selectedIndex >= 0 && sel.options[sel.selectedIndex]) {
			name = sel.options[sel.selectedIndex].textContent || '';
		}
		return { school_id: id, school_name: name };
	}
	function lineSchoolMeta(tr){
		return groupSchoolMeta(groupOf(tr));
	}
	function setGroupSchool(group, schoolId, schoolName){
		if (!group) return;
		var sel = group.querySelector('.po-group-school');
		if (!sel) return;
		var id = schoolId ? String(schoolId) : '';
		if (id && !Array.prototype.some.call(sel.options, function(o){ return o.value === id; }) && schoolName) {
			var opt = document.createElement('option');
			opt.value = id;
			opt.textContent = schoolName;
			sel.appendChild(opt);
		}
		sel.value = id;
		sel.setAttribute('data-prev', id);
		syncGroupLook(group);
	}
	function syncGroupLook(group){
		if (!group) return;
		var sel = group.querySelector('.po-group-school');
		group.classList.toggle('has-school', !!(sel && sel.value));
	}
	function refreshGroupRemoveButtons(){
		var groups = document.querySelectorAll('#poLineGroups .po-line-group');
		Array.prototype.forEach.call(groups, function(group){
			var btn = group.querySelector('.btn-remove-table');
			if (btn) btn.style.display = groups.length > 1 ? '' : 'none';
		});
	}
	function groupHasProductConflict(group, schoolId){
		var sid = String(schoolId || '');
		var conflict = false;
		Array.prototype.forEach.call(group.querySelectorAll('.po-lines tbody tr'), function(tr){
			if (conflict) return;
			var pid = tr.querySelector('.prod-id') ? tr.querySelector('.prod-id').value : '';
			if (pid && findSameProductSchoolLine(pid, sid, tr)) conflict = true;
		});
		return conflict;
	}
	function refreshSchoolSelect(sel){
		if (!sel || !select2Ready()) return;
		var $el = window.jQuery(sel);
		if ($el.hasClass('select2-hidden-accessible')) {
			$el.trigger('change.select2');
		}
	}
	function initGroupSchoolSelect(group){
		if (!group || !select2Ready()) return;
		var sel = group.querySelector('.po-group-school');
		if (!sel) return;
		var $ = window.jQuery;
		var $el = $(sel);
		if ($el.hasClass('select2-hidden-accessible')) {
			$el.select2('destroy');
		}
		$el.select2({
			width: '100%'
		});
	}
	function initAllGroupSchoolSelects(){
		Array.prototype.forEach.call(document.querySelectorAll('#poLineGroups .po-line-group'), function(group){
			initGroupSchoolSelect(group);
			initGroupWarehouseSelect(group);
		});
	}
	function bindGroup(group){
		var sel = group.querySelector('.po-group-school');
		if (sel) {
			var onSchoolChange = function(){
				var prev = sel.getAttribute('data-prev') || '';
				if (groupHasProductConflict(group, sel.value || '')) {
					alert('A product in this table is already listed for that school. Choose a different school, or keep the products in one table.');
					sel.value = prev;
					refreshSchoolSelect(sel);
					syncGroupLook(group);
					return;
				}
				sel.setAttribute('data-prev', sel.value || '');
				syncGroupLook(group);
			};
			sel.addEventListener('focus', function(){
				sel.setAttribute('data-prev', sel.value || '');
			});
			if (window.jQuery) {
				window.jQuery(sel).off('change.poGroupSchool select2:opening.poGroupSchool').on('select2:opening.poGroupSchool', function(){
					sel.setAttribute('data-prev', sel.value || '');
				}).on('change.poGroupSchool', onSchoolChange);
			} else {
				sel.addEventListener('change', onSchoolChange);
			}
		}
		var addBtn = group.querySelector('.btn-add-table-row');
		if (addBtn) {
			addBtn.addEventListener('click', function(){ addRow(null, group); });
		}
		var removeBtn = group.querySelector('.btn-remove-table');
		if (removeBtn) {
			removeBtn.addEventListener('click', function(){
				var groups = document.querySelectorAll('#poLineGroups .po-line-group');
				if (groups.length <= 1) return;
				Array.prototype.forEach.call(group.querySelectorAll('.po-lines tbody tr'), function(tr){
					if (tr._productDd && tr._productDd.parentNode) tr._productDd.parentNode.removeChild(tr._productDd);
					if (activeRow === tr) activeRow = null;
				});
				if (select2Ready()) {
					var $school = window.jQuery(group.querySelector('.po-group-school'));
					if ($school.length && $school.hasClass('select2-hidden-accessible')) {
						$school.select2('destroy');
					}
					var $wh = window.jQuery(group.querySelector('.po-group-wh'));
					if ($wh.length && $wh.hasClass('select2-hidden-accessible')) {
						$wh.select2('destroy');
					}
				}
				group.remove();
				renumber();
				recalc();
				refreshGroupRemoveButtons();
				var next = document.querySelector('#poLineGroups .po-lines tbody tr');
				if (next) setActive(next);
			});
		}
	}
	function addLineGroup(schoolId, schoolName, withEmptyRow, warehouseId){
		var wrap = document.getElementById('poLineGroups');
		var group = document.createElement('div');
		group.className = 'po-line-group';
		group.innerHTML =
			'<div class="po-group-head">'+
				'<div class="po-group-id"><span class="po-group-kicker">Table</span><span class="po-group-num">1</span></div>'+
				'<span class="po-group-school-label">School</span>'+
				'<div class="po-group-school-wrap">'+
					schoolSelectHtml(schoolId || '')+
				'</div>'+
				'<span class="po-group-school-label">Deliver to</span>'+
				'<div class="po-group-wh-wrap">'+
					groupWarehouseSelectHtml(warehouseId || '')+
				'</div>'+
				'<div class="po-group-actions">'+
					'<button type="button" class="btn btn-outline-primary btn-sm btn-add-table-row">Add row</button>'+
					'<button type="button" class="btn btn-outline-danger btn-sm btn-remove-table">Remove table</button>'+
				'</div>'+
			'</div>'+
			'<div class="po-lines-wrap">'+
				'<table class="table table-sm po-lines mb-0">'+
					'<thead><tr>'+
						'<th style="width:48px">#</th>'+
						'<th>Product</th>'+
						'<th style="width:78px">HSN</th>'+
						'<th style="width:70px">Qty</th>'+
						'<th style="width:95px">Base Rate</th>'+
						'<th style="width:80px" title="Item discount % applied before GST">Disc %</th>'+
						'<th style="width:100px">Taxable</th>'+
						'<th style="width:70px">GST %</th>'+
						'<th style="width:90px">GST Amt</th>'+
						'<th style="width:100px">Total</th>'+
						'<th style="width:90px">Actions</th>'+
					'</tr></thead>'+
					'<tbody></tbody>'+
					'<tfoot><tr>'+
						'<td></td>'+
						'<td class="text-end fw-semibold">Table totals</td>'+
						'<td></td>'+
						'<td class="fw-semibold po-foot-qty"></td>'+
						'<td class="fw-semibold po-foot-rate"></td>'+
						'<td></td>'+
						'<td class="fw-semibold po-foot-taxable"></td>'+
						'<td></td>'+
						'<td class="fw-semibold po-foot-gst"></td>'+
						'<td class="fw-semibold po-foot-total"></td>'+
						'<td></td>'+
					'</tr></tfoot>'+
				'</table>'+
			'</div>';
		wrap.appendChild(group);
		setGroupSchool(group, schoolId || '', schoolName || '');
		var whSel = group.querySelector('.po-group-wh');
		syncGroupWarehouseSelect(whSel);
		var onWhChange = function(){
			whSel.setAttribute('data-selected', whSel.value || '');
			syncGroupWarehouseLook(whSel);
		};
		if (window.jQuery) {
			window.jQuery(whSel).off('change.poGroupWh').on('change.poGroupWh', onWhChange);
		} else {
			whSel.addEventListener('change', onWhChange);
		}
		bindGroup(group);
		if (withEmptyRow !== false) addRow(null, group);
		syncGroupLook(group);
		initGroupSchoolSelect(group);
		initGroupWarehouseSelect(group);
		renumber();
		refreshGroupRemoveButtons();
		return group;
	}
	/** Same product may appear on multiple lines only when the table school differs. */
	function findSameProductSchoolLine(productId, schoolId, excludeTr){
		if (!productId) return null;
		var sid = String(schoolId || '');
		var found = null;
		Array.prototype.forEach.call(lineRows(), function(tr){
			if (found || tr === excludeTr) return;
			var pid = tr.querySelector('.prod-id').value;
			if (!pid || String(pid) !== String(productId)) return;
			var other = lineSchoolMeta(tr).school_id || '';
			if (String(other) === sid) found = tr;
		});
		return found;
	}
	function isSystemProduct(p){
		if (!p) return false;
		if (p.is_system === 1 || p.is_system === true || p.is_system === '1') return true;
		if (p.show_on_website === 0 || p.show_on_website === '0') return true;
		return false;
	}

	function loadParty(type, id, boxId, stateCb){
		if (type === 'warehouse') syncGroupWarehouseOptions();
		if (!id) { renderParty(boxId, null); if (stateCb) stateCb(0); return; }
		fetch(urls.party+'?type='+encodeURIComponent(type)+'&id='+id)
			.then(function(r){ return r.json(); })
			.then(function(res){
				if (res.status === 'success') {
					renderParty(boxId, res.data);
					if (stateCb) stateCb(res.data.state_id||0);
					recalc();
				}
			});
	}

	function select2Ready(){
		return (typeof window.jQuery !== 'undefined' && window.jQuery.fn && window.jQuery.fn.select2);
	}
	function optionCount(sel){
		var n = 0;
		Array.prototype.forEach.call(sel.options, function(o){ if (o.value) n++; });
		return n;
	}
	function autoSelectIfOne(sel){
		if (!sel.value && optionCount(sel) === 1) {
			for (var i = 0; i < sel.options.length; i++) {
				if (sel.options[i].value) {
					sel.value = sel.options[i].value;
					break;
				}
			}
			return !!sel.value;
		}
		return false;
	}
	function refreshSelect2($el){
		if (!select2Ready()) return;
		var $ = window.jQuery;
		if ($el.hasClass('select2-hidden-accessible')) {
			$el.trigger('change.select2');
		}
	}
	function initPoSelect2(){
		if (!select2Ready()) return;
		var $ = window.jQuery;
		$('.po-select2').each(function(){
			var $el = $(this);
			if ($el.hasClass('select2-hidden-accessible')) {
				$el.select2('destroy');
			}
			$el.select2({
				width: '100%',
				placeholder: $el.find('option[value=""]').text() || 'Choose...',
				allowClear: true
			});
		});
		$('#company_id').off('change.poSel').on('change.poSel', function(){
			loadParty('company', this.value, 'boxCompany', function(sid){ companyStateId = sid; });
			filterWarehouses(this.value);
		});
		$('#warehouse_id').off('change.poSel').on('change.poSel', function(){
			loadParty('warehouse', this.value, 'boxWarehouse', function(sid){ warehouseStateId = sid; });
		});
		$('#purchase_vendor_id').off('change.poSel').on('change.poSel', function(){
			loadParty('vendor', this.value, 'boxVendor', function(sid){ vendorStateId = sid; });
		});
	}
	function applyDefaultSelections(){
		var company = document.getElementById('company_id');
		var vendor = document.getElementById('purchase_vendor_id');
		var warehouse = document.getElementById('warehouse_id');
		var companyChanged = autoSelectIfOne(company);
		var vendorChanged = autoSelectIfOne(vendor);
		if (select2Ready()) {
			var $ = window.jQuery;
			if (companyChanged) $('#company_id').trigger('change');
			else if (company.value) {
				loadParty('company', company.value, 'boxCompany', function(sid){ companyStateId = sid; });
				filterWarehouses(company.value);
			}
			if (vendorChanged) $('#purchase_vendor_id').trigger('change');
			else if (vendor.value) loadParty('vendor', vendor.value, 'boxVendor', function(sid){ vendorStateId = sid; });
			if (!companyChanged && autoSelectIfOne(warehouse)) {
				$('#warehouse_id').trigger('change');
			} else if (warehouse.value) {
				loadParty('warehouse', warehouse.value, 'boxWarehouse', function(sid){ warehouseStateId = sid; });
			}
			refreshSelect2($('#company_id'));
			refreshSelect2($('#purchase_vendor_id'));
			refreshSelect2($('#warehouse_id'));
		} else {
			if (companyChanged || company.value) {
				loadParty('company', company.value, 'boxCompany', function(sid){ companyStateId = sid; });
				filterWarehouses(company.value);
			}
			if (vendorChanged || vendor.value) {
				loadParty('vendor', vendor.value, 'boxVendor', function(sid){ vendorStateId = sid; });
			}
			if (autoSelectIfOne(warehouse) || warehouse.value) {
				loadParty('warehouse', warehouse.value, 'boxWarehouse', function(sid){ warehouseStateId = sid; });
			}
		}
	}

	function filterWarehouses(companyId){
		var sel = document.getElementById('warehouse_id');
		var current = sel.value;
		fetch(urls.warehouses+'?company_id='+companyId)
			.then(function(r){ return r.json(); })
			.then(function(res){
				sel.innerHTML = '<option value="">Choose...</option>';
				(res.warehouses||[]).forEach(function(w){
					var o = document.createElement('option');
					o.value = w.id; o.textContent = w.warehouse_name;
					sel.appendChild(o);
				});
				if (current && Array.prototype.some.call(sel.options, function(o){ return o.value === String(current); })) {
					sel.value = current;
				} else {
					sel.value = '';
					autoSelectIfOne(sel);
				}
				if (select2Ready()) {
					var $ = window.jQuery;
					var $wh = $('#warehouse_id');
					if ($wh.hasClass('select2-hidden-accessible')) {
						$wh.select2('destroy');
					}
					$wh.select2({
						width: '100%',
						placeholder: 'Choose...',
						allowClear: true
					});
					$wh.off('change.poSel').on('change.poSel', function(){
						loadParty('warehouse', this.value, 'boxWarehouse', function(sid){ warehouseStateId = sid; });
					});
					$wh.trigger('change');
				} else {
					loadParty('warehouse', sel.value, 'boxWarehouse', function(sid){ warehouseStateId = sid; });
				}
			});
	}

	document.getElementById('company_id').addEventListener('change', function(){
		if (select2Ready()) return;
		loadParty('company', this.value, 'boxCompany', function(sid){ companyStateId = sid; });
		filterWarehouses(this.value);
	});
	document.getElementById('warehouse_id').addEventListener('change', function(){
		if (select2Ready()) return;
		loadParty('warehouse', this.value, 'boxWarehouse', function(sid){ warehouseStateId = sid; });
	});
	document.getElementById('purchase_vendor_id').addEventListener('change', function(){
		if (select2Ready()) return;
		loadParty('vendor', this.value, 'boxVendor', function(sid){ vendorStateId = sid; });
	});
	['discount_percent','discount_amount','other_charges_amount','apply_round_off'].forEach(function(id){
		document.getElementById(id).addEventListener('input', function(){
			if (id === 'discount_percent') discountSource = 'percent';
			if (id === 'discount_amount') discountSource = 'amount';
			recalc();
		});
		document.getElementById(id).addEventListener('change', function(){
			if (id === 'discount_percent') discountSource = 'percent';
			if (id === 'discount_amount') discountSource = 'amount';
			recalc();
		});
	});

	function addRow(prefill, group){
		if (!group) {
			group = (activeRow && groupOf(activeRow)) || document.querySelector('#poLineGroups .po-line-group');
		}
		if (!group) group = addLineGroup('', '', false);
		var tbody = group.querySelector('.po-lines tbody');
		var tr = document.createElement('tr');
		tr.className = 'po-line';
		tr.innerHTML =
			'<td><div class="po-line-meta"><span class="line-no">1</span><button type="button" class="btn-hist" title="Purchase history"><i class="isax isax-eye"></i></button></div></td>'+
			'<td class="po-prod-cell" style="min-width:220px">'+
				'<div class="po-prod-wrap">'+
					'<input type="text" class="form-control form-control-sm prod-search" placeholder="Type few words… F2 browse" autocomplete="off">'+
					'<button type="button" class="btn-browse-prod" title="Browse products (F2)" tabindex="-1"><i class="isax isax-search-normal-1"></i></button>'+
					'<button type="button" class="btn-clear-prod" title="Clear product" tabindex="-1"><i class="isax isax-close-circle"></i></button>'+
				'</div>'+
				'<input type="hidden" class="prod-id"><input type="hidden" class="prod-type"><input type="hidden" class="prod-hsn"><input type="hidden" class="prod-gst" value=""><input type="hidden" class="prod-name"><input type="hidden" class="prod-stock" value=""><input type="hidden" class="prod-disc" value=""><input type="hidden" class="line-gst-amount" value=""><input type="hidden" class="po-item-id" value="">'+
			'</td>'+
			'<td><span class="hsn-lbl"></span></td>'+
			'<td><input type="number" min="1" step="1" inputmode="numeric" class="form-control form-control-sm qty" value="1"></td>'+
			'<td><input type="number" min="0" step="0.01" class="form-control form-control-sm rate" value="" placeholder=""></td>'+
			'<td><input type="number" min="0" max="100" step="0.01" class="form-control form-control-sm disc-pct" value="" placeholder="0" title="Discount % before GST"></td>'+
			'<td><span class="taxable-lbl">₹0.00</span></td>'+
			'<td><span class="gst-pct-lbl"></span></td>'+
			'<td><span class="gst-amt-lbl"></span></td>'+
			'<td><span class="line-total-lbl"></span></td>'+
			'<td><div class="po-actions">'+
				'<button type="button" class="btn btn-success btn-sm btn-add" title="Add row"><i class="isax isax-add"></i></button>'+
				'<button type="button" class="btn btn-danger btn-sm btn-del" title="Remove row"><i class="isax isax-trash"></i></button>'+
			'</div></td>';
		tbody.appendChild(tr);
		var dd = document.createElement('div');
		dd.className = 'po-product-dd';
		document.body.appendChild(dd);
		tr._productDd = dd;
		bindRow(tr);
		if (prefill) applyProduct(tr, prefill);
		if (prefill && prefill.id) {
			var itemIdEl = tr.querySelector('.po-item-id');
			if (itemIdEl) itemIdEl.value = prefill.id;
		}
		if (prefill) {
			var discPctEl = tr.querySelector('.disc-pct');
			if (discPctEl && prefill.discount_percent !== undefined && prefill.discount_percent !== null && prefill.discount_percent !== '') {
				discPctEl.value = prefill.discount_percent;
			} else if (discPctEl && Number(prefill.discount) > 0 && Number(prefill.qty) > 0 && Number(prefill.rate) > 0) {
				var basicPref = Number(prefill.qty) * Number(prefill.rate);
				if (basicPref > 0) discPctEl.value = ((Number(prefill.discount) / basicPref) * 100).toFixed(2);
			}
			syncLineDiscount(tr);
		}
		renumber();
		setActive(tr);
		recalc();
		if (prefill && tr.querySelector('.prod-id').value) {
			hideProductDd();
			focusField(tr.querySelector('.qty'));
		} else {
			var searchInput = tr.querySelector('.prod-search');
			focusField(searchInput);
			setTimeout(function () {
				if (document.activeElement !== searchInput) return;
				if ((tr.querySelector('.prod-id').value || '') !== '') return;
				searchProducts(tr, searchInput.value, ddType);
			}, 0);
		}
		return tr;
	}

	function hideProductDd(){
		searchSeq++;
		if (openDd) {
			openDd.style.display = 'none';
			openDd = null;
			openInput = null;
			ddIndex = -1;
		}
	}

	function placeProductDd(input, dd){
		var rect = input.getBoundingClientRect();
		var width = Math.min(Math.max(rect.width, 560), window.innerWidth - 16);
		var left = rect.left;
		if (left + width > window.innerWidth - 8) {
			left = Math.max(8, window.innerWidth - width - 8);
		}
		var top = rect.bottom + 4;
		var maxH = Math.min(420, Math.max(220, window.innerHeight - top - 12));
		dd.style.left = left + 'px';
		dd.style.top = top + 'px';
		dd.style.width = width + 'px';
		dd.style.maxHeight = maxH + 'px';
		dd.style.display = 'block';
		openDd = dd;
		openInput = input;
	}

	function bindRow(tr){
		tr.querySelector('.btn-add').addEventListener('click', function(){ addRow(null, groupOf(tr)); });
		tr.querySelector('.btn-del').addEventListener('click', function(){
			var group = groupOf(tr);
			var rows = group ? group.querySelectorAll('.po-lines tbody tr') : lineRows();
			if (rows.length <= 1) {
				clearProduct(tr);
				focusField(tr.querySelector('.prod-search'));
				return;
			}
			if (tr._productDd && tr._productDd.parentNode) {
				tr._productDd.parentNode.removeChild(tr._productDd);
			}
			if (openDd === tr._productDd) hideProductDd();
			var prev = tr.previousElementSibling;
			var next = tr.nextElementSibling;
			tr.remove();
			renumber();
			recalc();
			var focusTr = next || prev || (group && group.querySelector('.po-lines tbody tr')) || document.querySelector('#poLineGroups .po-lines tbody tr');
			if (focusTr) {
				setActive(focusTr);
				focusField(focusTr.querySelector('.prod-search'));
			}
		});
		tr.querySelector('.btn-hist').addEventListener('click', function(){ openHistory(tr); });
		['qty','rate','disc-pct'].forEach(function(cls){
			var el = tr.querySelector('.'+cls);
			if (!el) return;
			el.addEventListener('input', function(){
				if (cls === 'qty') {
					var raw = String(el.value || '');
					if (raw.indexOf('.') !== -1 || raw.indexOf(',') !== -1 || raw.indexOf('e') !== -1 || raw.indexOf('E') !== -1) {
						el.value = raw.split(/[.,eE]/)[0].replace(/[^\d]/g, '');
					}
				}
				if (cls === 'qty' || cls === 'rate' || cls === 'disc-pct') syncLineDiscount(tr);
				setActive(tr);
				recalc();
			});
			if (cls === 'qty') {
				el.addEventListener('keydown', function(e){
					if (e.key === '.' || e.key === ',' || e.key === 'e' || e.key === 'E' || e.key === '+' || e.key === '-') e.preventDefault();
				});
			}
			el.addEventListener('focus', function(){ setActive(tr); hideProductDd(); });
		});
		tr.addEventListener('click', function(){ setActive(tr); });

		var input = tr.querySelector('.prod-search');
		var qty = tr.querySelector('.qty');
		var rate = tr.querySelector('.rate');
		var clearBtn = tr.querySelector('.btn-clear-prod');
		var browseBtn = tr.querySelector('.btn-browse-prod');
		var timer = null;
		function syncClearBtn(){
			var wrap = tr.querySelector('.po-prod-wrap');
			if (!wrap) return;
			if ((input.value || '').trim() !== '' || tr.querySelector('.prod-id').value) wrap.classList.add('has-value');
			else wrap.classList.remove('has-value');
		}
		tr._syncClearBtn = syncClearBtn;
		if (clearBtn) {
			clearBtn.addEventListener('click', function(e){
				e.preventDefault();
				e.stopPropagation();
				clearProduct(tr);
				focusField(input);
			});
		}
		if (browseBtn) {
			browseBtn.addEventListener('click', function(e){
				e.preventDefault();
				e.stopPropagation();
				openProductPicker(tr, input.value);
			});
		}
		input.addEventListener('focus', function(){
			setActive(tr);
			if ((input.value || '').trim().length >= 1) searchProducts(tr, input.value, ddType);
		});
		input.addEventListener('input', function(){
			if (!input.value.trim()) {
				tr.querySelector('.prod-id').value = '';
				tr.querySelector('.prod-name').value = '';
			}
			syncClearBtn();
			clearTimeout(timer);
			timer = setTimeout(function(){ searchProducts(tr, input.value, ddType); }, 160);
		});
		syncClearBtn();
		input.addEventListener('keydown', function(e){
			if (e.key === 'F2') {
				e.preventDefault();
				openProductPicker(tr, input.value);
				return;
			}
			if (e.key === 'ArrowDown') {
				e.preventDefault();
				if (!openDd || openDd.style.display === 'none') searchProducts(tr, input.value, ddType);
				else highlightDd(ddIndex < 0 ? 0 : ddIndex + 1);
			} else if (e.key === 'ArrowUp') {
				e.preventDefault();
				if (openDd && openDd.style.display !== 'none') highlightDd(ddIndex < 0 ? 0 : ddIndex - 1);
			} else if (e.key === 'Enter') {
				e.preventDefault();
				if (openDd && openDd.style.display !== 'none' && ddItems().length) {
					if (ddIndex < 0) highlightDd(0);
					pickDdItem();
				} else if (tr.querySelector('.prod-id').value) {
					focusField(qty);
				} else if ((input.value || '').trim().length >= 1) {
					openProductPicker(tr, input.value);
				} else {
					searchProducts(tr, input.value, ddType);
				}
			} else if (e.key === 'Escape') {
				hideProductDd();
			} else if (e.key === 'Tab' && !e.shiftKey) {
				hideProductDd();
			}
		});
		qty.addEventListener('keydown', function(e){
			if (e.key === 'Enter') {
				e.preventDefault();
				focusField(rate);
			}
		});
		rate.addEventListener('keydown', function(e){
			if (e.key === 'Enter') {
				e.preventDefault();
				recalc();
				var next = tr.nextElementSibling;
				if (next) {
					setActive(next);
					focusField(next.querySelector('.prod-search'));
				} else {
					addRow(null, groupOf(tr));
				}
			}
		});
	}

	document.addEventListener('click', function(e){
		if (!openDd) return;
		if (openInput && (openInput === e.target || (openInput.closest && openInput.closest('.po-prod-wrap') && openInput.closest('.po-prod-wrap').contains(e.target)))) return;
		if (openDd.contains(e.target)) return;
		hideProductDd();
	});
	window.addEventListener('scroll', function(){
		if (openDd && openInput) placeProductDd(openInput, openDd);
	}, true);
	window.addEventListener('resize', function(){
		if (openDd && openInput) placeProductDd(openInput, openDd);
	});

	function fetchProducts(q, type, limit){
		var f = currentProdFilters();
		var url = urls.search
			+ '?q=' + encodeURIComponent(q || '')
			+ '&type=' + encodeURIComponent(type || 'all')
			+ '&limit=' + (limit || 60)
			+ '&publisher_id=' + encodeURIComponent(f.publisher_id)
			+ '&board_id=' + encodeURIComponent(f.board_id)
			+ '&grade_age_type=' + encodeURIComponent(f.grade_age_type)
			+ '&grade_id=' + encodeURIComponent(f.grade_id)
			+ '&age_id=' + encodeURIComponent(f.age_id)
			+ '&category_id=' + encodeURIComponent(f.category_id)
			+ '&brand_id=' + encodeURIComponent(f.brand_id)
			+ '&colour_id=' + encodeURIComponent(f.colour_id)
			+ '&notebook_brand_id=' + encodeURIComponent(f.notebook_brand_id)
			+ '&school_id=' + encodeURIComponent(f.school_id || '')
			+ '&uniform_type_id=' + encodeURIComponent(f.uniform_type_id || '');
		return fetch(url).then(function(r){ return r.json(); });
	}

	function renderDdHead(dd, tr, q){
		var head = document.createElement('div');
		head.className = 'dd-head';
		var ddTypes = ['all'];
		<?php if ($has_textbook_feature): ?>ddTypes.push('textbook');<?php endif; ?>
		<?php if ($has_notebook_feature): ?>ddTypes.push('notebook');<?php endif; ?>
		<?php if ($has_stationery_feature): ?>ddTypes.push('stationery');<?php endif; ?>
		ddTypes.push('individual');
		<?php if ($has_uniform_feature): ?>ddTypes.push('uniform');<?php endif; ?>
		<?php if ($has_shoe_feature): ?>ddTypes.push('shoe');<?php endif; ?>
		ddTypes.forEach(function(t){
			var chip = document.createElement('button');
			chip.type = 'button';
			chip.className = 'dd-chip' + (ddType === t ? ' active' : '');
			chip.textContent = t === 'all' ? 'All' : (t.charAt(0).toUpperCase() + t.slice(1));
			chip.addEventListener('mousedown', function(ev){ ev.preventDefault(); });
			chip.addEventListener('click', function(){
				ddType = t;
				pickType = t;
				clearTypeSubFilters(t);
				searchProducts(tr, q, ddType);
			});
			head.appendChild(chip);
		});
		var hint = document.createElement('span');
		hint.className = 'dd-hint';
		hint.textContent = 'F2 full search';
		head.appendChild(hint);
		dd.appendChild(head);
	}

	function searchProducts(tr, q, type){
		var dd = tr._productDd;
		var input = tr.querySelector('.prod-search');
		var mySeq = ++searchSeq;
		type = type || ddType || 'all';
		dd.innerHTML = '<div class="item text-muted">Searching…</div>';
		placeProductDd(input, dd);
		fetchProducts(q, type, 50)
			.then(function(res){
				if (mySeq !== searchSeq) return;
				var items = res.products || [];
				dd.innerHTML = '';
				renderDdHead(dd, tr, q);
				if (!items.length) {
					var empty = document.createElement('div');
					empty.className = 'item text-muted';
					empty.textContent = (q ? 'No match for “'+q+'”' : 'Type a few letters, or press F2 to browse');
					dd.appendChild(empty);
					placeProductDd(input, dd);
					ddIndex = -1;
					return;
				}
				items.forEach(function(p){
					var el = document.createElement('div');
					el.className = 'item';
					el.setAttribute('data-selectable', '1');
					var stock = Number(p.stock)||0;
					var cat = String(p.category || '');
					var isbnVal = String(p.isbn || '');
					if (!isbnVal && cat.toLowerCase() === 'textbook' && p.sku) {
						isbnVal = String(p.sku);
					}
					var metaParts = [];
					if (cat) metaParts.push(esc(cat));
					if (isSystemProduct(p)) metaParts.push('System');
					if (isbnVal) metaParts.push('ISBN ' + esc(isbnVal));
					else if (p.sku) metaParts.push(esc(p.sku));
					if (p.product_code && p.product_code !== isbnVal && p.product_code !== p.sku) {
						metaParts.push(esc(p.product_code));
					}
					if (p.hsn) metaParts.push('HSN ' + esc(p.hsn));
					if (p.cost_price) metaParts.push('CP ₹' + num(p.cost_price));
					el.innerHTML =
						'<div><div class="name">'+esc(p.product_name)+(isSystemProduct(p)?' <span class="po-sys-badge">System</span>':'')+'</div>'+
						'<div class="meta">'+metaParts.join(' · ')+'</div></div>'+
						'<div class="stock '+(stock>0?'in':'out')+'">'+(stock>0?('Instock '+stock):'Out of stock')+'</div>';
					el.addEventListener('mousedown', function(ev){ ev.preventDefault(); });
					el.addEventListener('click', function(){
						if (!applyProduct(tr, p, false)) return;
						hideProductDd();
						recalc();
						focusField(tr.querySelector('.qty'));
					});
					dd.appendChild(el);
				});
				placeProductDd(input, dd);
				ddIndex = -1;
				highlightDd(0);
			})
			.catch(function(){
				if (mySeq !== searchSeq) return;
				dd.innerHTML = '<div class="item text-danger">Search failed</div>';
				placeProductDd(input, dd);
			});
	}

	function openProductPicker(tr, q){
		pickForRow = tr;
		setActive(tr);
		hideProductDd();
		var modalEl = document.getElementById('poProductModal');
		var searchEl = document.getElementById('poPickSearch');
		searchEl.value = q || '';
		pickType = ddType || 'all';
		Array.prototype.forEach.call(document.querySelectorAll('#poPickTypes [data-type]'), function(btn){
			var on = btn.getAttribute('data-type') === pickType;
			btn.classList.toggle('btn-dark', on);
			btn.classList.toggle('btn-outline-secondary', !on);
		});
		syncSubFilterPanels(pickType);
		var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
		modal.show();
		setTimeout(function(){
			focusField(searchEl);
			runProductPickerSearch();
		}, 180);
	}

	function highlightPick(idx){
		var rows = document.querySelectorAll('#poPickBody .po-pick-row');
		Array.prototype.forEach.call(rows, function(r){ r.classList.remove('active'); });
		if (!rows.length) { pickIndex = -1; return; }
		if (idx < 0) idx = rows.length - 1;
		if (idx >= rows.length) idx = 0;
		pickIndex = idx;
		rows[pickIndex].classList.add('active');
		rows[pickIndex].scrollIntoView({ block: 'nearest' });
	}

	function updatePickSelectedUi(){
		var boxes = document.querySelectorAll('#poPickBody .po-pick-check:checked');
		var n = boxes.length;
		var countEl = document.getElementById('poPickSelectedCount');
		var btn = document.getElementById('poPickAddSelected');
		if (countEl) countEl.textContent = n + ' selected';
		if (btn) {
			btn.disabled = n === 0;
			btn.innerHTML = '<i class="isax isax-add me-1"></i>Add Selected' + (n ? ' ('+n+')' : '');
		}
		var all = document.getElementById('poPickSelectAll');
		var allBoxes = document.querySelectorAll('#poPickBody .po-pick-check');
		if (all) {
			all.checked = allBoxes.length > 0 && n === allBoxes.length;
			all.indeterminate = n > 0 && n < allBoxes.length;
		}
	}

	function getCheckedPickProducts(){
		var selected = [];
		Array.prototype.forEach.call(document.querySelectorAll('#poPickBody .po-pick-check:checked'), function(cb){
			var idx = parseInt(cb.getAttribute('data-idx'), 10);
			if (pickRows[idx]) selected.push(pickRows[idx]);
		});
		return selected;
	}

	function rowIsEmpty(tr){
		if (!tr) return true;
		var id = tr.querySelector('.prod-id');
		var name = tr.querySelector('.prod-name');
		var search = tr.querySelector('.prod-search');
		return !(id && id.value) && !(name && name.value) && !(search && (search.value||'').trim());
	}

	function applyProductsToPo(products){
		if (!products || !products.length || !pickForRow) return;
		var target = pickForRow;
		var firstTr = null;
		var skipped = 0;
		var applied = 0;
		products.forEach(function(p, i){
			var tr;
			if (applied === 0 && rowIsEmpty(target)) {
				tr = target;
			} else {
				tr = addRow(null, groupOf(target));
			}
			if (!applyProduct(tr, p, false)) {
				skipped++;
				if (tr !== target && rowIsEmpty(tr)) {
					tr.querySelector('.btn-del').click();
				}
				return;
			}
			applied++;
			if (!firstTr) firstTr = tr;
		});
		if (skipped && !applied) {
			alert('That product is already in this school table. Add it in a table with a different school.');
			return;
		}
		if (skipped) {
			alert(skipped + ' item(s) skipped — same product already listed for that school.');
		}
		recalc();
		bootstrap.Modal.getInstance(document.getElementById('poProductModal')).hide();
		setTimeout(function(){
			if (firstTr) focusField(firstTr.querySelector('.qty'));
		}, 150);
	}

	function selectPickRow(){
		var checked = getCheckedPickProducts();
		if (checked.length) {
			applyProductsToPo(checked);
			return;
		}
		if (pickIndex < 0 || !pickRows[pickIndex] || !pickForRow) return;
		applyProductsToPo([pickRows[pickIndex]]);
	}

	function togglePickCheckbox(idx){
		var cb = document.querySelector('#poPickBody .po-pick-check[data-idx="'+idx+'"]');
		if (!cb) return;
		cb.checked = !cb.checked;
		updatePickSelectedUi();
	}

	function runProductPickerSearch(){
		var q = document.getElementById('poPickSearch').value || '';
		var inStock = document.getElementById('poPickInStock').checked;
		document.getElementById('poPickBody').innerHTML = '<tr><td colspan="8" class="text-center text-muted py-3">Searching…</td></tr>';
		var all = document.getElementById('poPickSelectAll');
		if (all) { all.checked = false; all.indeterminate = false; }
		updatePickSelectedUi();
		fetchProducts(q, pickType, 80).then(function(res){
			var items = res.products || [];
			if (inStock) {
				items = items.slice().sort(function(a,b){
					var as = Number(a.stock)||0, bs = Number(b.stock)||0;
					if (as > 0 && bs <= 0) return -1;
					if (bs > 0 && as <= 0) return 1;
					return 0;
				});
			}
			pickRows = items;
			pickIndex = -1;
			document.getElementById('poPickCount').textContent = items.length
				? (items.length + ' product' + (items.length === 1 ? '' : 's') + (q ? ' for “'+q+'”' : '') + ' · tick to multi-select')
				: 'No products found';
			var body = document.getElementById('poPickBody');
			if (!items.length) {
				body.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">No products found. Try fewer / different words.</td></tr>';
				updatePickSelectedUi();
				return;
			}
			body.innerHTML = items.map(function(p, i){
				var stock = Number(p.stock)||0;
				var sysBadge = isSystemProduct(p) ? ' <span class="po-sys-badge">System</span>' : '';
				var typeCell = esc(p.category||p.product_type||'-') + (isSystemProduct(p) ? ' · System' : '');
				return '<tr class="po-pick-row" data-idx="'+i+'">'+
					'<td class="text-center"><input type="checkbox" class="form-check-input m-0 po-pick-check" data-idx="'+i+'"></td>'+
					'<td>'+(i+1)+'</td>'+
					'<td><div class="fw-semibold">'+esc(p.product_name)+sysBadge+'</div>'+(p.hsn ? '<small class="text-muted">HSN '+esc(p.hsn)+'</small>' : '')+'</td>'+
					'<td>'+typeCell+'</td>'+
					'<td><small>'+esc(p.sku||'-')+(p.product_code ? '<br>'+esc(p.product_code) : '')+'</small></td>'+
					'<td class="text-end '+(stock>0?'text-success fw-semibold':'text-danger')+'">'+stock+'</td>'+
					'<td class="text-end">'+(p.cost_price ? num(p.cost_price) : '-')+'</td>'+
					'<td><button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 use-prod">Use</button></td>'+
				'</tr>';
			}).join('');
			Array.prototype.forEach.call(body.querySelectorAll('.po-pick-row'), function(row){
				row.addEventListener('click', function(e){
					var idx = parseInt(row.getAttribute('data-idx'), 10);
					pickIndex = idx;
					highlightPick(idx);
					if (e.target && e.target.classList.contains('use-prod')) {
						e.preventDefault();
						applyProductsToPo([pickRows[idx]]);
						return;
					}
					if (e.target && (e.target.classList.contains('po-pick-check') || e.target.type === 'checkbox')) {
						updatePickSelectedUi();
						return;
					}
					togglePickCheckbox(idx);
				});
				row.addEventListener('dblclick', function(e){
					if (e.target && e.target.type === 'checkbox') return;
					pickIndex = parseInt(row.getAttribute('data-idx'), 10);
					applyProductsToPo([pickRows[pickIndex]]);
				});
			});
			Array.prototype.forEach.call(body.querySelectorAll('.po-pick-check'), function(cb){
				cb.addEventListener('click', function(e){ e.stopPropagation(); });
				cb.addEventListener('change', updatePickSelectedUi);
			});
			highlightPick(0);
			updatePickSelectedUi();
		});
	}

	document.getElementById('poPickSearch').addEventListener('input', function(){
		clearTimeout(pickTimer);
		pickTimer = setTimeout(runProductPickerSearch, 140);
	});
	document.getElementById('poPickInStock').addEventListener('change', runProductPickerSearch);
	Array.prototype.forEach.call(document.querySelectorAll('#poPickTypes [data-type]'), function(btn){
		btn.addEventListener('click', function(){
			pickType = btn.getAttribute('data-type') || 'all';
			ddType = pickType;
			Array.prototype.forEach.call(document.querySelectorAll('#poPickTypes [data-type]'), function(b){
				var on = b.getAttribute('data-type') === pickType;
				b.classList.toggle('btn-dark', on);
				b.classList.toggle('btn-outline-secondary', !on);
			});
			clearTypeSubFilters(pickType);
			syncSubFilterPanels(pickType);
			runProductPickerSearch();
			focusField(document.getElementById('poPickSearch'));
		});
	});
	['poFltPublisher','poFltBoard','poFltGradeAgeType','poFltGrade','poFltAge','poFltNotebookBrand','poFltCategory','poFltBrand','poFltColour','poFltUniformSchool','poFltUniformType','poFltShoeSchool','poFltShoeType'].forEach(function(id){
		var el = document.getElementById(id);
		if (!el) return;
		el.addEventListener('change', function(){
			if (id === 'poFltGradeAgeType') syncGradeAgeWrap();
			runProductPickerSearch();
		});
	});
	document.getElementById('poPickSearch').addEventListener('keydown', function(e){
		if (e.key === 'ArrowDown') { e.preventDefault(); highlightPick(pickIndex < 0 ? 0 : pickIndex + 1); }
		else if (e.key === 'ArrowUp') { e.preventDefault(); highlightPick(pickIndex < 0 ? 0 : pickIndex - 1); }
		else if (e.key === ' ') {
			if (pickIndex >= 0) { e.preventDefault(); togglePickCheckbox(pickIndex); }
		}
		else if (e.key === 'Enter') { e.preventDefault(); selectPickRow(); }
	});
	document.getElementById('poPickSelectAll').addEventListener('change', function(){
		var on = this.checked;
		Array.prototype.forEach.call(document.querySelectorAll('#poPickBody .po-pick-check'), function(cb){ cb.checked = on; });
		updatePickSelectedUi();
	});
	document.getElementById('poPickAddSelected').addEventListener('click', function(){
		var selected = getCheckedPickProducts();
		if (!selected.length) return;
		applyProductsToPo(selected);
	});

	function syncLineGstDisplay(tr, gstPct, gstAmt){
		var gstPctEl = tr.querySelector('.gst-pct-lbl');
		var gstAmtEl = tr.querySelector('.gst-amt-lbl');
		var gstHidden = tr.querySelector('.line-gst-amount');
		if (gstPctEl) gstPctEl.textContent = blankIfZero(gstPct);
		if (gstAmtEl) gstAmtEl.textContent = blankIfZero(gstAmt);
		if (gstHidden) gstHidden.value = gstAmt ? num(gstAmt) : '';
	}

	function clearProduct(tr){
		tr.querySelector('.prod-search').value = '';
		tr.querySelector('.prod-id').value = '';
		tr.querySelector('.prod-type').value = '';
		tr.querySelector('.prod-hsn').value = '';
		var hsnLbl = tr.querySelector('.hsn-lbl');
		if (hsnLbl) hsnLbl.textContent = '';
		tr.querySelector('.prod-gst').value = '';
		tr.querySelector('.prod-name').value = '';
		tr.querySelector('.prod-stock').value = '';
		tr.querySelector('.prod-disc').value = '';
		tr.querySelector('.rate').value = '';
		tr.querySelector('.qty').value = 1;
		tr.querySelector('.taxable-lbl').textContent = money(0);
		var totalLbl = tr.querySelector('.line-total-lbl');
		if (totalLbl) totalLbl.textContent = '';
		syncLineGstDisplay(tr, 0, 0);
		hideProductDd();
		if (tr._syncClearBtn) tr._syncClearBtn();
		setActive(tr);
		recalc();
	}

	function applyProduct(tr, p, openModal){
		var pid = p.id || p.product_id || '';
		var schoolId = lineSchoolMeta(tr).school_id || '';
		if (pid && findSameProductSchoolLine(pid, schoolId, tr)) {
			alert('This product is already in this school table. Add it in a table with a different school.');
			return false;
		}
		tr.querySelector('.prod-search').value = p.product_name || '';
		tr.querySelector('.prod-id').value = pid;
		tr.querySelector('.prod-type').value = p.product_type || '';
		tr.querySelector('.prod-hsn').value = p.hsn || '';
		var hsnShow = tr.querySelector('.hsn-lbl');
		if (hsnShow) hsnShow.textContent = p.hsn ? String(p.hsn) : '';
		var gstPct = Number(p.gst_percent)||0;
		tr.querySelector('.prod-gst').value = gstPct ? String(gstPct) : '';
		tr.querySelector('.prod-name').value = p.product_name || '';
		tr.querySelector('.prod-stock').value = p.stock || '';
		tr.querySelector('.rate').value = '';
		syncLineGstDisplay(tr, gstPct, 0);
		if (tr._syncClearBtn) tr._syncClearBtn();
		setActive(tr);
		recalc();
		if (openModal) {
			setTimeout(function(){ openHistory(tr); }, 50);
		}
		return true;
	}

	function renumber(){
		Array.prototype.forEach.call(document.querySelectorAll('#poLineGroups .po-line-group'), function(group, gi){
			var num = group.querySelector('.po-group-num');
			if (num) num.textContent = String(gi+1);
			Array.prototype.forEach.call(group.querySelectorAll('.po-lines tbody tr'), function(tr, i){
				tr.querySelector('.line-no').textContent = String(i+1);
			});
		});
	}

	function setActive(tr){
		Array.prototype.forEach.call(lineRows(), function(r){ r.classList.remove('po-active-row'); });
		Array.prototype.forEach.call(document.querySelectorAll('#poLineGroups .po-line-group'), function(g){
			g.classList.remove('is-active');
		});
		tr.classList.add('po-active-row');
		var activeGroup = groupOf(tr);
		if (activeGroup) activeGroup.classList.add('is-active');
		activeRow = tr;
		refreshLineAmounts(tr);
	}

	function syncLineDiscount(tr){
		if (!tr) return;
		var qty = fieldNum(tr.querySelector('.qty'));
		var rate = fieldNum(tr.querySelector('.rate'));
		var pct = fieldNum(tr.querySelector('.disc-pct'));
		if (pct < 0) pct = 0;
		if (pct > 100) pct = 100;
		var basic = qty * rate;
		var discAmt = Math.round((basic * pct / 100) * 100) / 100;
		tr.querySelector('.prod-disc').value = discAmt ? String(discAmt) : '';
		return discAmt;
	}

	function roundMoney(n){
		return Math.round((Number(n) || 0) * 100) / 100;
	}

	function refreshLineAmounts(tr){
		if (!tr) return;
		syncLineDiscount(tr);
		recalc();
	}

	function collectLines(){
		var lines = [];
		Array.prototype.forEach.call(lineRows(), function(tr){
			var name = tr.querySelector('.prod-name').value || tr.querySelector('.prod-search').value;
			if (!name) return;
			syncLineDiscount(tr);
			var qty = fieldNum(tr.querySelector('.qty'));
			var rate = fieldNum(tr.querySelector('.rate'));
			var gst = fieldNum(tr.querySelector('.prod-gst'));
			var discPct = fieldNum(tr.querySelector('.disc-pct'));
			var disc = fieldNum(tr.querySelector('.prod-disc'));
			var gross = roundMoney(qty * rate);
			if (disc > gross) disc = gross;
			var basic = Math.max(0, roundMoney(gross - disc));
			var sch = lineSchoolMeta(tr);
			lines.push({
				tr: tr,
				po_item_id: (tr.querySelector('.po-item-id') && tr.querySelector('.po-item-id').value) ? tr.querySelector('.po-item-id').value : '',
				product_id: tr.querySelector('.prod-id').value || null,
				product_type: tr.querySelector('.prod-type').value || '',
				product_name: name,
				hsn: tr.querySelector('.prod-hsn').value || '',
				school_id: sch.school_id || null,
				school_name: sch.school_name || '',
				warehouse_id: groupWarehouseId(groupOf(tr)) || null,
				gst_percent: gst,
				qty: qty,
				rate: rate,
				discount_percent: discPct,
				discount: disc,
				basic: basic,
				taxable: basic,
				gst_amount: 0
			});
		});
		return lines;
	}

	function applyOrderDiscount(lines, discountAmount){
		var basic = 0;
		lines.forEach(function(l){ basic += l.basic; });
		basic = roundMoney(basic);
		var dAmt = roundMoney(discountAmount);
		if (dAmt < 0) dAmt = 0;
		if (dAmt > basic) dAmt = basic;
		var allocated = 0;
		var taxable = 0;
		var gstTotal = 0;
		lines.forEach(function(l, i){
			var share = 0;
			if (i === lines.length - 1) share = roundMoney(dAmt - allocated);
			else {
				share = basic > 0 ? roundMoney(dAmt * l.basic / basic) : 0;
				allocated = roundMoney(allocated + share);
			}
			if (share > l.basic) share = l.basic;
			l.taxable = Math.max(0, roundMoney(l.basic - share));
			l.gst_amount = roundMoney(l.taxable * l.gst_percent / 100);
			taxable = roundMoney(taxable + l.taxable);
			gstTotal = roundMoney(gstTotal + l.gst_amount);
			if (l.tr) {
				l.tr.querySelector('.taxable-lbl').textContent = money(l.taxable);
				syncLineGstDisplay(l.tr, l.gst_percent, l.gst_amount);
				var totalLbl = l.tr.querySelector('.line-total-lbl');
				if (totalLbl) totalLbl.textContent = blankMoneyIfZero(l.taxable + l.gst_amount);
				var gstHidden = l.tr.querySelector('.line-gst-amount');
				if (gstHidden) gstHidden.value = l.gst_amount ? String(l.gst_amount) : '';
			}
		});
		return { basic: basic, discount: dAmt, taxable: taxable, gstTotal: gstTotal };
	}

	function recalc(){
		var lines = collectLines();
		var pctEl = document.getElementById('discount_percent');
		var amtEl = document.getElementById('discount_amount');
		var dPct = fieldNum(pctEl);
		var dAmt = fieldNum(amtEl);
		var orderBasic = 0;
		lines.forEach(function(l){ orderBasic += l.basic; });
		orderBasic = roundMoney(orderBasic);
		if (discountSource === 'amount') {
			if (dAmt > orderBasic) dAmt = orderBasic;
			dPct = orderBasic > 0 ? roundMoney(dAmt * 100 / orderBasic) : 0;
			if (document.activeElement !== pctEl) pctEl.value = blankIfZero(dPct);
		} else {
			if (dPct > 100) dPct = 100;
			dAmt = roundMoney(orderBasic * dPct / 100);
			if (document.activeElement !== amtEl) amtEl.value = blankIfZero(dAmt);
		}
		var priced = applyOrderDiscount(lines, dAmt);
		var pricedByRow = [];
		lines.forEach(function(l){ if (l.tr) pricedByRow.push(l); });
		Array.prototype.forEach.call(document.querySelectorAll('#poLineGroups .po-line-group'), function(group){
			var gQty = 0, gRate = 0, gTaxable = 0, gGst = 0, gTotal = 0;
			Array.prototype.forEach.call(group.querySelectorAll('.po-lines tbody tr'), function(tr){
				var name = (tr.querySelector('.prod-name') && tr.querySelector('.prod-name').value) || (tr.querySelector('.prod-search') && tr.querySelector('.prod-search').value) || '';
				if (!name) {
					var emptyTax = tr.querySelector('.taxable-lbl');
					if (emptyTax) emptyTax.textContent = money(0);
					return;
				}
				var line = null;
				for (var i = 0; i < pricedByRow.length; i++) {
					if (pricedByRow[i].tr === tr) { line = pricedByRow[i]; break; }
				}
				if (!line) return;
				gQty += line.qty;
				gRate += line.rate;
				gTaxable += line.taxable;
				gGst += line.gst_amount;
				gTotal += line.taxable + line.gst_amount;
			});
			var fq = group.querySelector('.po-foot-qty');
			var fr = group.querySelector('.po-foot-rate');
			var ft = group.querySelector('.po-foot-taxable');
			var fg = group.querySelector('.po-foot-gst');
			var ftot = group.querySelector('.po-foot-total');
			if (fq) fq.textContent = gQty ? String(gQty) : '';
			if (fr) fr.textContent = blankIfZero(gRate);
			if (ft) ft.textContent = money(gTaxable);
			if (fg) fg.textContent = blankMoneyIfZero(gGst);
			if (ftot) ftot.textContent = blankMoneyIfZero(gTotal);
		});
		document.getElementById('sumBasic').textContent = blankMoneyIfZero(priced.basic) || money(0);
		document.getElementById('sumTaxable').textContent = blankMoneyIfZero(priced.taxable) || money(0);
		document.getElementById('sumGst').textContent = blankMoneyIfZero(priced.gstTotal) || money(0);

		var other = fieldNum(document.getElementById('other_charges_amount'));
		var sub = priced.taxable + priced.gstTotal + other;
		var roundOff = 0;
		if (document.getElementById('apply_round_off').checked) {
			var rounded = Math.round(sub);
			roundOff = rounded - sub;
			sub = rounded;
		}
		document.getElementById('effDiscount').textContent = blankIfZero(priced.discount);
		document.getElementById('effOther').textContent = blankIfZero(other);
		document.getElementById('roundOffAmt').textContent = blankIfZero(roundOff);
		document.getElementById('effRound').textContent = blankIfZero(roundOff);
		document.getElementById('grandTotal').textContent = money(sub);
	}

	function openHistory(tr){
		var pid = tr.querySelector('.prod-id').value;
		var name = tr.querySelector('.prod-name').value || tr.querySelector('.prod-search').value || 'Product';
		document.getElementById('poHistoryTitle').textContent = name;
		document.getElementById('histStock').textContent = tr.querySelector('.prod-stock').value || '0';
		document.getElementById('histBody').innerHTML = '<tr><td colspan="7" class="po-hist-empty text-center">Loading...</td></tr>';
		var modal = new bootstrap.Modal(document.getElementById('poHistoryModal'));
		modal.show();
		if (!pid) {
			document.getElementById('histLastPurchase').textContent = '₹0.00';
			document.getElementById('histBody').innerHTML = '<tr><td colspan="7" class="po-hist-empty text-center">Select a product first</td></tr>';
			return;
		}
		fetch(urls.history+'?product_id='+pid)
			.then(function(r){ return r.json(); })
			.then(function(res){
				document.getElementById('histLastPurchase').textContent = money(res.last_purchase||0);
				var rows = res.history || [];
				if (!rows.length) {
					document.getElementById('histBody').innerHTML = '<tr><td colspan="7" class="po-hist-empty text-center">No purchase history</td></tr>';
					return;
				}
				document.getElementById('histBody').innerHTML = rows.map(function(h,i){
					var d = h.po_date ? new Date(h.po_date) : null;
					var ds = d ? d.toLocaleDateString('en-GB', {day:'2-digit', month:'short', year:'numeric'}) : '-';
					return '<tr>'+
						'<td>'+(i+1)+'</td><td>'+esc(ds)+'</td><td>'+esc(h.vendor_name||'-')+'</td>'+
						'<td>'+esc(h.po_no||'-')+'</td><td class="text-end">'+esc(h.qty)+'</td><td class="text-end">₹'+num(h.rate)+'</td>'+
						'<td class="text-end"><button type="button" class="btn btn-sm btn-primary use-rate" data-rate="'+esc(h.rate)+'">Use</button></td></tr>';
				}).join('');
				Array.prototype.forEach.call(document.querySelectorAll('#histBody .use-rate'), function(btn){
					btn.addEventListener('click', function(){
						tr.querySelector('.rate').value = btn.getAttribute('data-rate');
						recalc();
						bootstrap.Modal.getInstance(document.getElementById('poHistoryModal')).hide();
						setTimeout(function(){ focusField(tr.querySelector('.rate')); }, 200);
					});
				});
			});
	}

	document.getElementById('btnSavePo').addEventListener('click', function(){
		var btn = this;
		var lines = collectLines().map(function(l){
			return {
				po_item_id: l.po_item_id || '',
				product_id: l.product_id,
				product_type: l.product_type,
				product_name: l.product_name,
				hsn: l.hsn,
				school_id: l.school_id,
				school_name: l.school_name,
				warehouse_id: l.warehouse_id,
				gst_percent: l.gst_percent,
				qty: l.qty,
				rate: l.rate,
				discount_percent: l.discount_percent,
				discount: l.discount
			};
		});
		if (!document.getElementById('company_id').value || !document.getElementById('warehouse_id').value || !document.getElementById('purchase_vendor_id').value) {
			alert('Company, Warehouse and Vendor are required.');
			return;
		}
		if (!lines.length) { alert('Add at least one product line.'); return; }
		var incomplete = lines.filter(function(l){ return !(Number(l.qty) > 0); });
		if (incomplete.length) {
			alert('Each line needs quantity greater than 0.');
			return;
		}
		var fractional = lines.filter(function(l){ return Math.abs(Number(l.qty) - Math.round(Number(l.qty))) > 0.0001; });
		if (fractional.length) {
			alert('Quantity must be a whole number.');
			return;
		}
		var seenPair = {};
		for (var di = 0; di < lines.length; di++) {
			var lid = String(lines[di].product_id || '');
			if (!lid) continue;
			var lkey = lid + '|' + String(lines[di].school_id || '');
			if (seenPair[lkey]) {
				alert('Same product appears twice for the same school. Keep one line, or put the duplicate in a table with a different school.');
				return;
			}
			seenPair[lkey] = true;
		}
		var fd = new FormData();
		fd.append('company_id', document.getElementById('company_id').value);
		fd.append('warehouse_id', document.getElementById('warehouse_id').value);
		fd.append('purchase_vendor_id', document.getElementById('purchase_vendor_id').value);
		fd.append('po_date', document.getElementById('po_date').value);
		fd.append('without_gst', 0);
		fd.append('direct_purchase', 0);
		fd.append('discount_percent', document.getElementById('discount_percent').value||0);
		fd.append('discount_amount', document.getElementById('discount_amount').value||0);
		fd.append('transport_percent', 0);
		fd.append('transport_amount', 0);
		fd.append('other_charges_desc', document.getElementById('other_charges_desc').value||'');
		fd.append('other_charges_amount', document.getElementById('other_charges_amount').value||0);
		fd.append('apply_round_off', document.getElementById('apply_round_off').checked ? 1 : 0);
		fd.append('notes', (document.getElementById('po_notes') && document.getElementById('po_notes').value) ? document.getElementById('po_notes').value : '');
		fd.append('items', JSON.stringify(lines));
		var poIdEl = document.getElementById('po_id');
		if (poIdEl && poIdEl.value) {
			fd.append('po_id', poIdEl.value);
		}
		btn.disabled = true;
		fetch(urls.save, { method:'POST', body: fd, credentials:'same-origin' })
			.then(function(r){ return r.json(); })
			.then(function(res){
				btn.disabled = false;
				if (res.status === 'success') {
					allowPoLeave = true;
					try {
						localStorage.setItem('erp_req_po_saved', String(Date.now()));
						if (window.opener && !window.opener.closed && typeof window.opener.reqPurchaseRefreshCoverage === 'function') {
							window.opener.reqPurchaseRefreshCoverage();
						}
					} catch (e) {}
					window.location.href = res.redirect || <?php echo json_encode(base_url('purchase-in/orders')); ?>;
				} else {
					alert(res.message || 'Failed to save');
				}
			})
			.catch(function(){ btn.disabled = false; alert('Failed to save'); });
	});

	document.addEventListener('keydown', function(e){
		var tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : '';
		var inModal = !!(e.target && e.target.closest && e.target.closest('.modal.show'));
		if (e.key === 'Escape') {
			if (openDd && openDd.style.display !== 'none') {
				hideProductDd();
				e.preventDefault();
				return;
			}
		}
		if (!(e.ctrlKey || e.metaKey)) return;
		var key = (e.key || '').toLowerCase();
		if (key === 's') {
			e.preventDefault();
			savePo();
			return;
		}
		if (inModal) return;
		if (key === 'i') {
			e.preventDefault();
			addRow(null, activeRow ? groupOf(activeRow) : null);
			return;
		}
		if (key === 'd') {
			if (tag === 'input' || tag === 'textarea' || tag === 'select') return;
			e.preventDefault();
			deleteActiveRow();
			return;
		}
		if (key === 'h') {
			e.preventDefault();
			if (activeRow) openHistory(activeRow);
		}
	});

	var btnAddPoTable = document.getElementById('btnAddPoTable');
	if (btnAddPoTable) {
		btnAddPoTable.addEventListener('click', function(){
			var group = addLineGroup('', '', true);
			var first = group.querySelector('.po-lines tbody tr');
			if (first) {
				setActive(first);
				focusField(first.querySelector('.prod-search'));
			}
		});
	}
	var seedLines = <?php echo json_encode(isset($prefill_lines) && is_array($prefill_lines) ? array_values($prefill_lines) : array(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
	if (seedLines.length) {
		var firstSeed = null;
		var seedGroups = {};
		var seedOrder = [];
		seedLines.forEach(function (p) {
			var key = String(p.school_id || p.schoolId || '');
			if (!key && (p.school_name || p.schoolName)) key = 'name:' + String(p.school_name || p.schoolName);
			key += '|wh:' + String(p.warehouse_id || '');
			if (!seedGroups[key]) {
				seedGroups[key] = [];
				seedOrder.push(key);
			}
			seedGroups[key].push(p);
		});
		seedOrder.forEach(function(key){
			var rows = seedGroups[key];
			var sample = rows[0] || {};
			var group = addLineGroup(sample.school_id || sample.schoolId || '', sample.school_name || sample.schoolName || '', false, sample.warehouse_id || '');
			var receivedInGroup = rows.some(function(p){ return Number(p.qty_received) > 0; });
			if (receivedInGroup) {
				var lockWh = group.querySelector('.po-group-wh');
				lockWh.setAttribute('data-locked', '1');
				syncGroupWarehouseSelect(lockWh);
			}
			rows.forEach(function (p) {
				var tr = addRow(p, group);
				var qty = tr.querySelector('.qty');
				if (qty && p.qty !== '' && p.qty !== null && !isNaN(Number(p.qty))) qty.value = String(Math.max(0, Math.round(Number(p.qty))));
				var rate = tr.querySelector('.rate');
				if (rate && Number(p.rate) > 0) rate.value = p.rate;
				var discPct = tr.querySelector('.disc-pct');
				if (discPct) {
					if (p.discount_percent !== undefined && p.discount_percent !== null && p.discount_percent !== '' && !isNaN(Number(p.discount_percent))) {
						discPct.value = p.discount_percent;
					} else if (Number(p.discount) > 0 && Number(qty && qty.value) > 0 && Number(rate && rate.value) > 0) {
						var b = Number(qty.value) * Number(rate.value);
						if (b > 0) discPct.value = ((Number(p.discount) / b) * 100).toFixed(2);
					}
					syncLineDiscount(tr);
				}
				if (!firstSeed) firstSeed = tr;
			});
		});
		recalc();
		if (firstSeed) {
			setActive(firstSeed);
			focusField(firstSeed.querySelector('.qty'));
		}
	} else {
		addLineGroup('', '', true);
	}
	function bootSelects(){
		initPoSelect2();
		initAllGroupSchoolSelects();
		applyDefaultSelections();
	}
	var allowPoLeave = false;
	var poLeaveBaseline = '';
	function poFormSnapshot(){
		var parts = [];
		['company_id','warehouse_id','purchase_vendor_id','discount_percent','discount_amount','other_charges_desc','other_charges_amount','po_notes'].forEach(function(id){
			var el = document.getElementById(id);
			parts.push(id + '=' + (el ? String(el.value || '') : ''));
		});
		var roundEl = document.getElementById('apply_round_off');
		parts.push('round=' + (roundEl && roundEl.checked ? '1' : '0'));
		document.querySelectorAll('#poLineGroups .po-line-group').forEach(function(group, gi){
			var school = group.querySelector('.po-group-school');
			parts.push('g' + gi + '=' + (school ? String(school.value || '') : '') + '@' + groupWarehouseId(group));
			group.querySelectorAll('.po-lines tbody tr').forEach(function(tr, ri){
				var name = tr.querySelector('.prod-name');
				var search = tr.querySelector('.prod-search');
				var qty = tr.querySelector('.qty');
				var rate = tr.querySelector('.rate');
				var disc = tr.querySelector('.disc-pct');
				parts.push([gi, ri, name ? name.value : '', search ? search.value : '', qty ? qty.value : '', rate ? rate.value : '', disc ? disc.value : ''].join(':'));
			});
		});
		return parts.join('|');
	}
	var editPoMode = <?php echo $is_edit_mode ? 'true' : 'false'; ?>;
	function poFormHasData(){
		if (allowPoLeave) return false;
		if (!editPoMode && seedLines.length) return true;
		return poLeaveBaseline !== '' && poFormSnapshot() !== poLeaveBaseline;
	}
	function confirmPoLeave(){
		if (!poFormHasData()) return true;
		return window.confirm('This purchase order has unsaved data. Leave this page?');
	}
	window.addEventListener('beforeunload', function(e){
		if (!poFormHasData()) return;
		e.preventDefault();
		e.returnValue = '';
	});
	document.addEventListener('click', function(e){
		var link = e.target.closest && e.target.closest('a[href]');
		if (!link || !poFormHasData()) return;
		if (link.target === '_blank' || link.hasAttribute('download')) return;
		var href = link.getAttribute('href') || '';
		if (!href || href.charAt(0) === '#' || href.indexOf('javascript:') === 0) return;
		if (!confirmPoLeave()) {
			e.preventDefault();
			e.stopPropagation();
			return;
		}
		allowPoLeave = true;
	}, true);

	function finishPoBoot(){
		bootSelects();
		<?php if ($is_edit_mode): ?>
		var editCharges = <?php echo json_encode(array(
			'discount_percent' => isset($edit_po['discount_percent']) ? $edit_po['discount_percent'] : '',
			'discount_amount' => isset($edit_po['discount_amount']) ? $edit_po['discount_amount'] : '',
			'other_charges_desc' => isset($edit_po['other_charges_desc']) ? $edit_po['other_charges_desc'] : '',
			'other_charges_amount' => isset($edit_po['other_charges_amount']) ? $edit_po['other_charges_amount'] : '',
			'apply_round_off' => !empty($edit_po['apply_round_off']),
			'notes' => isset($edit_po['notes']) ? $edit_po['notes'] : '',
			'lock_parties' => $po_has_receipts
		), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
		if (editCharges.discount_percent !== '' && Number(editCharges.discount_percent) > 0) {
			document.getElementById('discount_percent').value = editCharges.discount_percent;
		}
		if (editCharges.discount_amount !== '' && Number(editCharges.discount_amount) > 0) {
			document.getElementById('discount_amount').value = editCharges.discount_amount;
		}
		document.getElementById('other_charges_desc').value = editCharges.other_charges_desc || '';
		if (editCharges.other_charges_amount !== '' && Number(editCharges.other_charges_amount) > 0) {
			document.getElementById('other_charges_amount').value = editCharges.other_charges_amount;
		}
		document.getElementById('apply_round_off').checked = !!editCharges.apply_round_off;
		if (document.getElementById('po_notes')) document.getElementById('po_notes').value = editCharges.notes || '';
		if (editCharges.lock_parties) {
			['company_id', 'warehouse_id', 'purchase_vendor_id'].forEach(function(id){
				var el = document.getElementById(id);
				if (el) el.disabled = true;
			});
		}
		if (typeof recalc === 'function') recalc();
		<?php endif; ?>
		setTimeout(function(){ poLeaveBaseline = poFormSnapshot(); }, 500);
	}
	if (select2Ready()) {
		finishPoBoot();
	} else {
		var tries = 0;
		var t = setInterval(function(){
			tries++;
			if (select2Ready() || tries > 40) {
				clearInterval(t);
				finishPoBoot();
			}
		}, 50);
	}
})();
</script>
