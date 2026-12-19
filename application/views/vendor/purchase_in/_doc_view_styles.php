<style>
.po-doc .form-label { font-size: 0.72rem; font-weight: 600; margin-bottom: 0.2rem; color: #475569; }
.po-doc .card { border: 1px solid #d8e0ea; border-radius: 8px; }
.po-page-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.85rem 1rem;
	margin-bottom: 0.7rem;
}
.po-page-head-main { display: flex; align-items: center; gap: 0.65rem; min-width: 0; }
.po-page-head h6 { font-size: 1.05rem; font-weight: 700; color: #0f172a; margin: 0; }
.po-page-head-actions { display: flex; flex-wrap: wrap; gap: 0.4rem; justify-content: flex-end; }
.po-page-meta { display: flex; align-items: stretch; gap: 0.45rem; flex: 0 0 auto; }
.po-page-meta-item {
	display: flex;
	flex-direction: column;
	justify-content: center;
	min-width: 132px;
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
.po-page-meta-item strong {
	font-size: 0.82rem;
	font-weight: 700;
	color: #0f172a;
}
.po-head-card { border-radius: 10px; }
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
.po-party-name { font-size: 0.86rem; font-weight: 700; color: #0f172a; }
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
.po-party-meta { display: flex; flex-wrap: wrap; gap: 0.2rem 0.7rem; color: #475569; }
.po-party-address { margin-top: 0.2rem; color: #334155; }
.po-line-group {
	border: 1px solid #d5deea;
	border-radius: 10px;
	margin-bottom: 0.75rem;
	background: #fff;
	overflow: hidden;
	box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
}
.po-line-group.has-school { border-color: #c5d2d8; }
.po-line-group.has-school .po-group-head {
	background: #e8eef1;
	border-bottom-color: #d5dee3;
}
.po-group-head {
	display: flex;
	align-items: center;
	gap: 0.45rem;
	padding: 0.45rem 0.65rem;
	min-height: 42px;
	background: #f8fafc;
	border-bottom: 1px solid #e2e8f0;
}
.po-group-kicker {
	font-size: 0.62rem;
	font-weight: 700;
	letter-spacing: 0.06em;
	text-transform: uppercase;
	color: #47606c;
}
.po-group-name { font-size: 0.82rem; font-weight: 700; color: #25404C; }
.po-lines, .po-charges {
	border: 1px solid #c5d0de;
	border-collapse: collapse;
	width: 100%;
	margin: 0;
}
.po-line-group .po-lines { border-left: 0; border-right: 0; border-bottom: 0; }
.po-lines th, .po-lines td,
.po-charges th, .po-charges td {
	border: 1px solid #c5d0de !important;
	padding: 0.32rem 0.4rem !important;
	font-size: 0.78rem;
	vertical-align: middle;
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
.po-lines tbody td { background: #fffdf8; }
.po-line-group.has-school .po-lines tbody td:first-child { box-shadow: inset 3px 0 0 #25404C; }
.po-close-split {
	display: grid;
	grid-template-columns: minmax(0, 1fr) minmax(280px, 0.92fr);
	gap: 0.85rem;
	margin-top: 0.15rem;
	align-items: start;
}
.po-notes-box {
	min-height: 72px;
	padding: 0.5rem 0.6rem;
	border: 1px solid #e2e8f0;
	border-radius: 8px;
	background: #fff;
	font-size: 0.78rem;
	color: #334155;
	white-space: pre-wrap;
}
.po-totals-panel .po-charges { width: 100%; }
.po-totals-panel .po-charges th.po-amt,
.po-totals-panel .po-charges td.po-amt {
	width: 30%;
	text-align: right;
	font-weight: 700;
	font-variant-numeric: tabular-nums;
	white-space: nowrap;
}
.po-totals-panel .po-charges td.po-item { width: 34%; font-weight: 600; color: #334155; white-space: nowrap; }
.po-totals-panel .po-charges td.po-detail { width: 36%; color: #475569; }
.po-charges tbody td { background: #fff; }
.po-charges tfoot td { background: #f1f5f9; font-weight: 700; }
.po-grand { font-size: 0.95rem; font-weight: 800; color: #0f172a; }
.po-activity { margin-top: 0.85rem; }
.po-activity-item { border-top: 1px solid #eef2f6; padding: 0.55rem 0; }
.po-activity-item:first-child { border-top: 0; }
.po-activity-meta { font-size: 0.74rem; color: #64748b; }
.po-activity-lines { margin: 0.25rem 0 0; padding-left: 1.1rem; font-size: 0.76rem; color: #334155; }
.po-status-chip {
	display: inline-flex;
	align-items: center;
	padding: 0.12rem 0.45rem;
	border-radius: 999px;
	background: #eef2ff;
	color: #3730a3;
	font-size: 0.72rem;
	font-weight: 700;
	text-transform: capitalize;
}
@media (max-width: 991.98px) {
	.po-page-head, .po-close-split { flex-wrap: wrap; }
	.po-party-grid, .po-close-split { grid-template-columns: 1fr; }
}
</style>
