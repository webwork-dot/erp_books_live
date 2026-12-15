<style>
  .order-page {
    --ov-border: #e5e9f0;
    --ov-muted: #64748b;
    --ov-text: #0f172a;
    --ov-surface: #f7f9fc;
    --ov-accent: var(--vendor-primary, #25404C);
    --ov-accent-soft: color-mix(in srgb, var(--ov-accent) 10%, #fff);
    --ov-radius: 14px;
    --ov-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.04);
    padding: 0.85rem 0.35rem 1.75rem;
  }

  .order-page .row.ov-layout {
    --bs-gutter-y: 0;
    margin-top: 0 !important;
  }

  .order-page .ov-below-items {
    --bs-gutter-y: 0.7rem;
    margin-top: 0 !important;
  }

  .order-page .ov-below-items .ov-info-card .card-header.ov-card-header {
    padding: 0.62rem 0.85rem;
    font-size: 0.78rem;
  }

  .order-page .ov-below-items .ov-info-card .ov-card-header i {
    width: 1.35rem;
    height: 1.35rem;
    border-radius: 7px;
    font-size: 0.68rem;
  }

  .order-page .ov-info-card .card-body {
    padding: 0.75rem 0.85rem 0.85rem;
    display: flex;
    flex-direction: column;
    gap: 0.55rem;
  }

  .order-page .ov-below-items .ov-info-card .card-body {
    padding: 0.65rem 0.8rem 0.75rem;
    gap: 0.45rem;
  }

  .order-page .ov-addr-person {
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 0.5rem;
    align-items: center;
  }

  .order-page .ov-addr-avatar {
    width: 2rem;
    height: 2rem;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--ov-accent-soft);
    color: var(--ov-accent);
    font-size: 0.78rem;
    flex-shrink: 0;
  }

  .order-page .ov-addr-person strong {
    display: block;
    font-size: 0.86rem;
    font-weight: 750;
    color: var(--ov-text);
    line-height: 1.2;
  }

  .order-page .ov-addr-person a,
  .order-page .ov-addr-person .ov-addr-phone {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    margin-top: 0.1rem;
    color: var(--ov-muted);
    font-size: 0.76rem;
    font-weight: 600;
    text-decoration: none;
  }

  .order-page .ov-addr-person a:hover {
    color: var(--ov-accent);
  }

  .order-page .ov-addr-panel {
    padding: 0.55rem 0.7rem;
    border-radius: 10px;
    border: 1px solid var(--ov-border);
    background:
      linear-gradient(180deg, color-mix(in srgb, var(--ov-accent) 4%, #fff) 0%, #f8fafc 100%);
  }

  .order-page .ov-addr-panel.is-store {
    border-color: color-mix(in srgb, #2563eb 28%, var(--ov-border));
    background: linear-gradient(180deg, #eff6ff 0%, #f8fafc 100%);
  }

  .order-page .ov-addr-panel.is-school {
    border-color: color-mix(in srgb, #d97706 28%, var(--ov-border));
    background: linear-gradient(180deg, #fffbeb 0%, #f8fafc 100%);
  }

  .order-page .ov-addr-label {
    display: block;
    margin-bottom: 0.2rem;
    font-size: 0.58rem;
    font-weight: 750;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--ov-muted);
  }

  .order-page .ov-addr-line {
    font-size: 0.8rem;
    font-weight: 650;
    color: var(--ov-text);
    line-height: 1.35;
  }

  .order-page .ov-addr-line .muted {
    display: block;
    margin-top: 0.15rem;
    color: var(--ov-muted);
    font-weight: 550;
    font-size: 0.74rem;
  }

  .order-page .ov-addr-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 0.3rem;
    margin-top: 0.4rem;
  }

  .order-page .ov-addr-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.18rem 0.45rem;
    border-radius: 999px;
    border: 1px solid var(--ov-border);
    background: #fff;
    color: var(--ov-muted);
    font-size: 0.68rem;
    font-weight: 650;
  }

  .order-page .ov-side-row {
    padding: 0.7rem 0.8rem;
    border-radius: 12px;
    border: 1px solid var(--ov-border);
    background: #fff;
    box-shadow: var(--ov-shadow);
  }

  .order-page .ov-side-row-head {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    margin-bottom: 0.55rem;
    font-size: 0.78rem;
    font-weight: 750;
    color: var(--ov-text);
  }

  .order-page .ov-side-row-head i {
    width: 1.45rem;
    height: 1.45rem;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--ov-accent-soft);
    color: var(--ov-accent);
    font-size: 0.7rem;
  }

  .order-page .ov-side-metrics {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.45rem;
  }

  .order-page .ov-side-metrics.is-single {
    grid-template-columns: 1fr;
  }
  .order-page .ov-kv-list {
    display: flex;
    flex-direction: column;
  }
  .order-page .ov-kv-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 0.55rem 0;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.84rem;
  }
  .order-page .ov-kv-row:first-child {
    padding-top: 0;
  }
  .order-page .ov-kv-row:last-child {
    padding-bottom: 0;
    border-bottom: 0;
  }
  .order-page .ov-kv-label {
    color: #64748b;
    font-weight: 500;
    font-size: 0.78rem;
    flex-shrink: 0;
  }
  .order-page .ov-kv-val {
    color: #0f172a;
    font-weight: 600;
    text-align: right;
    min-width: 0;
    word-break: break-word;
  }
  .order-page .ov-kv-val.is-amt {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
  }

  .order-page .ov-side-metric {
    display: flex;
    flex-direction: column;
    gap: 0.12rem;
    min-width: 0;
    padding: 0.45rem 0.55rem;
    border-radius: 9px;
    border: 1px solid var(--ov-border);
    background: var(--ov-surface);
  }

  .order-page .ov-side-metric .label {
    font-size: 0.58rem;
    font-weight: 750;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--ov-muted);
    line-height: 1;
  }

  .order-page .ov-side-metric .value {
    font-size: 0.82rem;
    font-weight: 750;
    color: var(--ov-text);
    line-height: 1.25;
    word-break: break-word;
  }

  .order-page .ov-side-metric .value .sub {
    margin-left: 0.2rem;
    font-size: 0.74rem;
    font-weight: 600;
    color: var(--ov-muted);
  }

  .order-page .ov-side-metric .value code {
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 0.76rem;
    font-weight: 650;
    color: #334155;
  }

  .order-page .ov-package-extra {
    margin-top: 0.45rem;
    padding: 0.55rem 0.7rem;
    border-radius: 10px;
    border: 1px solid var(--ov-border);
    background: #fff;
    box-shadow: var(--ov-shadow);
  }

  .order-page .ov-package-extra > strong {
    display: block;
    margin-bottom: 0.3rem;
    font-size: 0.74rem;
    font-weight: 750;
    color: var(--ov-text);
  }

  .order-page .ov-student-hero {
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 0.5rem;
    align-items: center;
    padding: 0.55rem 0.7rem;
    border-radius: 10px;
    border: 1px solid color-mix(in srgb, var(--ov-accent) 18%, var(--ov-border));
    background:
      linear-gradient(135deg, color-mix(in srgb, var(--ov-accent) 8%, #fff) 0%, #f8fafc 55%, #fff 100%);
  }

  .order-page .ov-student-hero .ov-addr-avatar {
    width: 2rem;
    height: 2rem;
    border-radius: 999px;
    background: var(--ov-accent);
    color: #fff;
  }

  .order-page .ov-student-hero .label {
    display: block;
    font-size: 0.56rem;
    font-weight: 750;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--ov-muted);
    margin-bottom: 0.05rem;
  }

  .order-page .ov-student-hero strong {
    display: block;
    font-size: 0.88rem;
    font-weight: 800;
    color: var(--ov-text);
    line-height: 1.2;
  }

  .order-page .ov-student-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.4rem;
  }

  .order-page .ov-student-row {
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 0.4rem;
    align-items: center;
    padding: 0.4rem 0.5rem;
    border-radius: 8px;
    border: 1px solid var(--ov-border);
    background: #fff;
    min-width: 0;
  }

  .order-page .ov-student-row.is-wide {
    grid-column: 1 / -1;
  }

  .order-page .ov-student-row .ov-meta-icon {
    width: 1.55rem;
    height: 1.55rem;
    border-radius: 7px;
    font-size: 0.65rem;
  }

  .order-page .ov-student-row .label {
    display: block;
    font-size: 0.56rem;
    font-weight: 750;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--ov-muted);
    line-height: 1.1;
  }

  .order-page .ov-student-row strong {
    display: block;
    font-size: 0.78rem;
    font-weight: 750;
    color: var(--ov-text);
    line-height: 1.25;
    word-break: break-word;
  }

  @media (max-width: 991.98px) {
    .order-page .ov-below-items .ov-below-col {
      flex: 0 0 100%;
      max-width: 100%;
    }
  }

  .order-page .ov-layout > [class*="col-"] {
    display: flex;
    flex-direction: column;
    gap: 0.85rem;
  }

  .order-page .card {
    border: 1px solid var(--ov-border);
    border-radius: var(--ov-radius);
    box-shadow: var(--ov-shadow);
    background: #fff;
    overflow: hidden;
    margin-bottom: 0 !important;
  }

  .order-page .card-body {
    padding: 1rem 1.1rem;
  }

  .order-page .ov-card-header,
  .order-page .card-header.ov-card-header {
    background: #fff;
    font-weight: 700;
    font-size: 0.84rem;
    color: var(--ov-text);
    border-bottom: 1px solid var(--ov-border);
    padding: 0.85rem 1.1rem;
    letter-spacing: -0.01em;
    display: flex;
    align-items: center;
    gap: 0.45rem;
  }

  .order-page .ov-card-header h6 {
    margin: 0;
    font-size: inherit;
    font-weight: inherit;
  }

  .order-page .ov-card-header i {
    width: 1.55rem;
    height: 1.55rem;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--ov-accent-soft);
    color: var(--ov-accent);
    font-size: 0.78rem;
  }

  .order-page .card.ov-summary-bar {
    margin-bottom: 1.15rem !important;
    padding-bottom: 0.75rem;
    background:
      linear-gradient(135deg, color-mix(in srgb, var(--ov-accent) 7%, #fff) 0%, #fff 38%, #fff 100%);
    border-color: color-mix(in srgb, var(--ov-accent) 14%, var(--ov-border));
  }

  .order-page .ov-summary-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 0.75rem 1.25rem;
    padding: 0.65rem 1rem;
  }
  .order-page .ov-summary-bar-group {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.75rem 1.5rem;
    min-width: 0;
  }
  .order-page .ov-summary-pill-item {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    min-width: 0;
  }
  .order-page .ov-summary-pill-ico {
    width: 2rem;
    height: 2rem;
    border-radius: 9px;
    background: #eef2ff;
    color: #4f46e5;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    flex-shrink: 0;
  }
  .order-page .ov-summary-pill-ico.is-student {
    background: #ecfdf5;
    color: #059669;
  }
  .order-page .ov-summary-pill-text {
    display: flex;
    flex-direction: column;
    line-height: 1.25;
    min-width: 0;
  }
  .order-page .ov-summary-pill-label {
    font-size: 0.66rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
  }
  .order-page .ov-summary-pill-val {
    font-size: 0.84rem;
    font-weight: 600;
    color: #0f172a;
    white-space: nowrap;
  }
  .order-page .ov-summary-pill-val .sep {
    color: #94a3b8;
    font-weight: 400;
    margin: 0 0.3rem;
  }
  .order-page .ov-summary-pill-val .muted {
    color: #475569;
    font-weight: 500;
  }

  .order-page .ov-summary-nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 0.75rem 1rem;
    padding: 0.15rem 0;
    margin-bottom: 0.75rem;
  }
  .order-page .ov-summary-nav-left {
    display: flex;
    align-items: flex-start;
    gap: 0.65rem;
    min-width: 0;
    flex: 1 1 auto;
  }
  .order-page .ov-summary-nav-right {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.45rem;
    margin-left: auto;
    flex: 0 0 auto;
  }

  .order-page .ov-summary-nav .btn {
    border-radius: 999px;
    font-weight: 650;
    font-size: 0.76rem;
    padding: 0.32rem 0.75rem;
    white-space: nowrap;
  }
  .order-page .ov-summary-nav .ov-btn-icon {
    width: 2rem;
    height: 2rem;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 0.15rem;
  }

  .order-page .ov-summary-order,
  .order-page .ov-summary-block {
    min-width: 0;
    position: relative;
  }

  .order-page .ov-summary-block {
    padding-left: 1.25rem;
  }

  .order-page .ov-summary-block:first-child {
    padding-left: 0;
  }

  .order-page .ov-summary-block::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0.15rem;
    bottom: 0.15rem;
    width: 1px;
    background: color-mix(in srgb, var(--ov-accent) 16%, var(--ov-border));
  }

  .order-page .ov-summary-block:first-child::before {
    display: none;
  }

  .order-page .ov-summary-block.is-courier {
    margin-left: auto;
  }

  .order-page .ov-summary-order {
    display: grid;
    gap: 0.35rem;
    flex: 1 1 auto;
    min-width: 0;
  }

  .order-page .ov-summary-id-row {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    min-width: 0;
  }

  .order-page .ov-summary-id-main {
    display: flex;
    flex-direction: column;
    gap: 0.12rem;
    min-width: 0;
    flex: 1 1 auto;
  }

  .order-page .ov-summary-order h5 {
    font-size: 1.12rem;
    font-weight: 780;
    color: var(--ov-text);
    letter-spacing: -0.025em;
    margin: 0;
    line-height: 1.15;
  }

  .order-page .ov-summary-date {
    display: inline-flex;
    align-items: center;
    gap: 0.28rem;
    color: var(--ov-muted);
    font-size: 0.72rem;
    font-weight: 550;
    white-space: nowrap;
    line-height: 1.25;
  }
  .order-page .ov-summary-date i {
    font-size: 0.68rem;
    opacity: 0.85;
  }

  .order-page .ov-summary-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.35rem;
  }

  .order-page .ov-summary-actions .btn {
    border-radius: 999px;
    font-weight: 700;
    padding: 0.28rem 0.7rem;
    font-size: 0.74rem;
  }

  .order-page .ov-order-qr-thumb {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    padding: 2px;
    border-radius: 9px;
    border: 1px solid color-mix(in srgb, var(--ov-accent) 14%, #e2e8f0);
    background: #fff;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    flex-shrink: 0;
  }
  .order-page .ov-order-qr-thumb:hover {
    border-color: color-mix(in srgb, var(--ov-accent) 35%, #cbd5e1);
  }
  .order-page .ov-order-qr-thumb img {
    width: 36px;
    height: 36px;
    display: block;
    image-rendering: pixelated;
  }

  .order-page .ov-summary-badges {
    display: flex;
    align-items: center;
    gap: 0.32rem;
    flex-wrap: wrap;
  }

  .order-page .ov-summary-badges .badge {
    display: inline-flex;
    align-items: center;
    gap: 0.28rem;
    padding: 0.34em 0.65em;
    font-size: 0.66rem;
    font-weight: 700;
    letter-spacing: 0.01em;
    border-radius: 999px;
    line-height: 1.2;
    border: 1px solid transparent;
  }
  .order-page .ov-summary-badges .badge i {
    font-size: 0.62rem;
    opacity: 0.9;
  }
  .order-page .ov-summary-cancel {
    font-size: 0.72rem;
    color: #b91c1c;
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 8px;
    padding: 0.35rem 0.55rem;
    line-height: 1.35;
  }

  .order-page .ov-summary-block {
    display: grid;
    gap: 0.15rem;
    align-content: center;
  }

  .order-page .ov-summary-label {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.62rem;
    font-weight: 750;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--ov-muted);
  }

  .order-page .ov-summary-label i {
    font-size: 0.68rem;
    color: var(--ov-accent);
  }

  .order-page .ov-summary-block strong {
    font-size: 0.86rem;
    font-weight: 750;
    color: var(--ov-text);
    line-height: 1.25;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .order-page .ov-summary-block span {
    font-size: 0.76rem;
    color: var(--ov-muted);
    line-height: 1.25;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .order-page .ov-summary-block code {
    font-size: 0.74rem;
    color: #be185d;
    background: #fdf2f8;
    border-radius: 4px;
    padding: 0.05rem 0.28rem;
  }

  @media (max-width: 1199.98px) {
    .order-page .ov-summary-inner {
      grid-template-columns: auto 1fr 1fr;
      grid-template-areas:
        "nav order order"
        "customer customer courier";
      padding-bottom: 1.05rem;
    }

    .order-page .ov-summary-nav { grid-area: nav; }
    .order-page .ov-summary-order { grid-area: order; }
    .order-page .ov-summary-block.is-customer { grid-area: customer; }
    .order-page .ov-summary-block.is-courier { grid-area: courier; }

    .order-page .ov-summary-block.is-customer::before {
      display: none;
    }
  }

  @media (max-width: 767.98px) {
    .order-page {
      padding: 0.25rem 0.05rem 4rem;
      overflow-x: clip;
      --ov-radius: 10px;
    }

    .order-page .ov-summary-inner {
      grid-template-columns: 1fr;
      grid-template-areas:
        "nav"
        "order"
        "customer"
        "courier";
      padding: 0.55rem 0.65rem 0.7rem;
    }

    .order-page .ov-summary-nav {
      display: flex;
      flex-direction: column;
      align-items: stretch;
      gap: 0.4rem;
      margin-bottom: 0.5rem;
    }

    .order-page .ov-summary-nav-left {
      width: 100%;
      align-items: flex-start;
      gap: 0.45rem;
    }

    .order-page .ov-summary-nav .ov-btn-icon {
      width: 1.75rem;
      height: 1.75rem;
      font-size: 0.75rem;
    }

    .order-page .ov-summary-nav .btn {
      font-size: 0.7rem;
      padding: 0.22rem 0.5rem;
      min-height: 0 !important;
    }

    .order-page .ov-summary-nav-right {
      width: 100%;
      margin-left: 0;
      display: flex;
      flex-wrap: wrap;
      gap: 0.3rem;
    }

    .order-page .ov-summary-nav-right > .d-inline-flex,
    .order-page .ov-summary-nav-right > [class*="warehouse"],
    .order-page .ov-wh-chip {
      flex: 1 1 100%;
      width: 100%;
      max-width: 100%;
      height: auto !important;
      min-height: 0 !important;
      padding: 0.25rem 0.55rem !important;
      font-size: 0.72rem !important;
      justify-content: flex-start;
      flex-wrap: wrap;
      border-radius: 7px !important;
    }

    .order-page .ov-summary-nav-right .btn {
      flex: 1 1 calc(33.333% - 0.25rem);
      min-width: calc(33.333% - 0.25rem);
      justify-content: center;
      min-height: 0 !important;
      margin: 0;
      padding: 0.28rem 0.35rem !important;
      font-size: 0.7rem !important;
    }

    .order-page .ov-summary-order h5 {
      font-size: 1rem;
      word-break: break-word;
    }

    .order-page .ov-summary-id-row {
      gap: 0.45rem;
    }

    .order-page .ov-order-qr-thumb {
      width: 36px;
      height: 36px;
    }
    .order-page .ov-order-qr-thumb img {
      width: 32px;
      height: 32px;
    }

    .order-page .ov-summary-date {
      white-space: normal;
      font-size: 0.68rem;
    }

    .order-page .ov-summary-badges {
      gap: 0.25rem;
    }

    .order-page .ov-summary-badges .badge {
      padding: 0.28em 0.55em;
      font-size: 0.6rem;
    }

    .order-page .ov-summary-order,
    .order-page .ov-summary-block {
      padding-left: 0;
    }

    .order-page .ov-summary-order::before,
    .order-page .ov-summary-block::before {
      display: none;
    }

    .order-page .ov-summary-block strong,
    .order-page .ov-summary-block span {
      white-space: normal;
    }

    .order-page .ov-summary-pill-ico {
      width: 1.55rem;
      height: 1.55rem;
      font-size: 0.72rem;
      border-radius: 7px;
    }

    .order-page .ov-summary-pill-label {
      font-size: 0.58rem;
    }

    .order-page .ov-summary-pill-val {
      white-space: normal;
      font-size: 0.75rem;
    }

    .order-page .card.ov-summary-bar {
      margin-bottom: 0.55rem !important;
      padding-bottom: 0.45rem;
    }

    .order-page .ov-layout > [class*="col-"] {
      gap: 0.5rem;
    }

    .order-page .card-body {
      padding: 0.6rem 0.7rem !important;
    }

    .order-page .ov-card-header,
    .order-page .card-header.ov-card-header {
      padding: 0.5rem 0.7rem !important;
      font-size: 0.74rem !important;
      gap: 0.35rem;
    }

    .order-page .ov-card-header i {
      width: 1.25rem;
      height: 1.25rem;
      font-size: 0.65rem;
      border-radius: 6px;
    }

    .order-page .ov-actions-card .btn,
    .order-page .ov-actions-card .btn-lg {
      width: 100%;
      justify-content: center;
    }

    .order-page .ov-actions-card .d-grid .btn,
    .order-page .ov-action-cta {
      min-height: 0 !important;
      padding: 0.5rem 0.75rem !important;
      font-size: 0.82rem !important;
    }

    .order-page .ov-alert-pending {
      padding: 0.55rem 0.65rem;
      font-size: 0.75rem;
    }

    .order-page table.ov-totals,
    .order-page .ov-totals-table {
      font-size: 0.75rem;
    }

    .order-page .ov-totals-label small {
      display: block;
      font-size: 0.65rem;
    }

    .order-page tr.is-grand .ov-totals-label,
    .order-page tr.is-grand .ov-totals-value {
      font-size: 0.84rem;
    }

    .order-page .badge {
      padding: 0.28em 0.55em;
      font-size: 0.62rem;
    }

    .order-page .ov-meta-item {
      gap: 0.4rem;
      padding: 0.4rem 0.5rem;
      border-radius: 9px;
    }

    .order-page .ov-meta-icon {
      width: 1.55rem;
      height: 1.55rem;
      border-radius: 7px;
      font-size: 0.68rem;
    }

    .order-page .ov-meta-item strong {
      font-size: 0.74rem;
      line-height: 1.25;
    }

    .order-page .ov-meta-item .label {
      font-size: 0.55rem;
    }

    .order-page .ov-bookset-panel {
      padding: 0.55rem 0.65rem;
    }

    .order-page .ov-bookset-thumb,
    .order-page .ov-product-thumb {
      width: 36px;
      height: 36px;
      border-radius: 8px;
      font-size: 0.85rem;
    }

    .order-page .ov-bs-root {
      padding: 0.45rem 0.55rem;
      gap: 0.45rem;
    }

    .order-page .ov-bs-root-icon {
      width: 1.55rem;
      height: 1.55rem;
      font-size: 0.7rem;
    }

    .order-page .ov-bs-root-title {
      font-size: 0.78rem !important;
      line-height: 1.25;
    }

    .order-page .ov-bs-root-label {
      font-size: 0.58rem;
    }

    .order-page .ov-bs-chip {
      font-size: 0.62rem;
      padding: 0.1rem 0.35rem;
    }

    .order-page .ov-bs-package {
      padding-left: 0.55rem;
    }

    .order-page .ov-bs-leaf-title {
      font-size: 0.72rem;
      white-space: normal;
    }

    .order-page .ov-bs-leaf-price {
      font-size: 0.72rem;
    }

    .order-page .ov-bs-empty {
      font-size: 0.7rem;
      padding: 0.35rem 0;
    }

    /* Summary nav: tighter stack (~90px instead of ~135px) */
    .order-page .ov-summary-nav {
      gap: 0.3rem;
      margin-bottom: 0.35rem;
    }

    .order-page .ov-summary-nav-left {
      gap: 0.35rem;
    }

    .order-page .ov-summary-order {
      gap: 0.2rem;
    }

    .order-page .ov-summary-order h5 {
      font-size: 0.88rem;
      line-height: 1.15;
    }

    .order-page .ov-summary-date {
      font-size: 0.64rem;
      margin: 0;
    }

    .order-page .ov-wh-chip {
      padding: 0.15rem 0.45rem !important;
      font-size: 0.68rem !important;
      gap: 0.25rem !important;
    }

    .order-page .ov-summary-nav-right {
      gap: 0.25rem;
    }

    .order-page .ov-summary-nav-right .btn {
      padding: 0.2rem 0.3rem !important;
      font-size: 0.66rem !important;
      border-radius: 7px;
    }

    /* Package head: single compact row */
    .order-page .ov-bs-tree {
      padding: 0.45rem 0.55rem 0.55rem !important;
    }

    .order-page .ov-bs-package-head,
    .order-page .ov-bs-package-head.is-empty {
      padding: 0.3rem 0.45rem;
      gap: 0.3rem;
      border-radius: 6px;
      align-items: flex-start;
    }

    .order-page .ov-bs-package-title-wrap {
      gap: 0.3rem;
      flex: 1 1 auto;
      min-width: 0;
    }

    .order-page .ov-bs-package-rail {
      width: 0.95rem;
      height: 0.95rem;
      font-size: 0.7rem;
      margin-top: 0.1rem;
    }

    .order-page .ov-bs-package-name {
      font-size: 0.72rem !important;
      font-weight: 650;
      line-height: 1.2;
      margin: 0;
    }

    .order-page .ov-bs-package-aside {
      gap: 0.25rem;
    }

    .order-page .ov-bs-package-count {
      min-height: 0;
      padding: 0.02rem 0.3rem;
      font-size: 0.58rem;
    }

    .order-page .ov-bs-package-price {
      font-size: 0.72rem !important;
    }

    .order-page .ov-bs-package-head .ov-bs-gst {
      font-size: 0.58rem;
      padding: 0.05rem 0.28rem;
    }

    /* Totals footer: full-bleed, denser rows */
    .order-page .ov-totals-footer {
      padding: 0.45rem 0.55rem 0.55rem !important;
      justify-content: stretch;
    }

    .order-page .ov-totals-table-wrap {
      max-width: none;
      width: 100%;
    }

    .order-page .ov-totals-table th,
    .order-page .ov-totals-table td {
      padding: 0.35rem 0.55rem !important;
      font-size: 0.74rem !important;
    }

    .order-page .ov-totals-table thead th {
      font-size: 0.58rem !important;
      padding: 0.3rem 0.55rem !important;
    }

    .order-page .ov-totals-table .ov-totals-label small {
      font-size: 0.6rem;
      margin-top: 0.05rem;
    }

    .order-page .ov-totals-table .ov-totals-value {
      width: auto;
      padding-left: 0.5rem !important;
    }

    .order-page tr.is-grand td {
      padding-top: 0.45rem !important;
      padding-bottom: 0.45rem !important;
    }

    .order-page tr.is-grand .ov-totals-label,
    .order-page tr.is-grand .ov-totals-value {
      font-size: 0.8rem !important;
    }
  }

  .order-page .badge {
    padding: 0.42em 0.72em;
    font-size: 0.72rem;
    font-weight: 700;
    border-radius: 999px;
    border: 1px solid transparent;
    line-height: 1.2;
  }

  .order-page .ov-badge-source-pos {
    background: color-mix(in srgb, var(--ov-accent) 92%, #000) !important;
    color: #fff !important;
  }

  .order-page .ov-badge-source-app {
    background: #0f766e !important;
    color: #fff !important;
  }

  .order-page .ov-badge-source-web {
    background: #475569 !important;
    color: #fff !important;
  }

  .order-page .ov-badge-type {
    background: var(--ov-accent-soft) !important;
    color: var(--ov-accent) !important;
    border-color: color-mix(in srgb, var(--ov-accent) 24%, var(--ov-border)) !important;
  }

  .order-page .badge-address {
    background: #eff6ff !important;
    border-color: #bfdbfe !important;
    color: #1d4ed8 !important;
  }

  .order-page .badge-payment-school,
  .order-page .badge-deliver-school {
    background: #fff7ed !important;
    border-color: #fed7aa !important;
    color: #c2410c !important;
    font-size: 0.72rem !important;
    border-radius: 999px;
  }

  .order-page .badge-deliver-store {
    background: #eff6ff !important;
    border-color: #93c5fd !important;
    color: #1d4ed8 !important;
    font-size: 0.72rem !important;
    border-radius: 999px;
    padding: 0.42em 0.72em;
  }

  .order-page .badge-deliver-stall {
    background: #f5f3ff !important;
    border-color: #c4b5fd !important;
    color: #6d28d9 !important;
    font-size: 0.72rem !important;
    border-radius: 999px;
    padding: 0.42em 0.72em;
  }

  .order-page .badge-danger,
  .order-page .bg-danger {
    background: #fef2f2 !important;
    border: 1px solid #fecaca !important;
    color: #b91c1c !important;
  }

  .order-page .badge-success,
  .order-page .bg-success {
    background: #ecfdf5 !important;
    border: 1px solid #a7f3d0 !important;
    color: #047857 !important;
  }

  .order-page .badge-warning,
  .order-page .bg-warning {
    background: #fffbeb !important;
    border: 1px solid #fde68a !important;
    color: #b45309 !important;
  }

  .order-page .badge-info,
  .order-page .bg-info {
    background: #eff6ff !important;
    border: 1px solid #bfdbfe !important;
    color: #1d4ed8 !important;
  }

  .order-page .ov-products-card .ov-card-header {
    justify-content: space-between;
    padding: 0.8rem 1.05rem;
  }

  .order-page .ov-products-count {
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--ov-muted);
    background: var(--ov-surface);
    border: 1px solid var(--ov-border);
    border-radius: 999px;
    padding: 0.2rem 0.55rem;
  }

  .order-page table td {
    vertical-align: middle;
  }

  .order-page .ov-products-table {
    margin: 0;
  }

  .order-page .ov-products-table thead th {
    font-size: 0.66rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--ov-muted);
    border-bottom: 1px solid var(--ov-border);
    padding: 0.62rem 1rem;
    background: #fbfcfe !important;
  }

  .order-page .ov-products-table tbody td {
    padding: 0.85rem 1rem;
    border-bottom: 1px solid #eef2f7;
    font-size: 0.875rem;
    color: var(--ov-text);
  }

  .order-page .ov-products-table tbody tr:last-child td {
    border-bottom: none;
  }

  .order-page .ov-products-table tbody tr:hover td {
    background: #fbfdff;
  }

  .order-page .ov-meta-panel {
    padding: 0.85rem 1rem;
    border-bottom: 1px solid var(--ov-border);
    background:
      linear-gradient(180deg, color-mix(in srgb, var(--ov-accent) 5%, #fff) 0%, #f8fafc 100%);
  }

  .order-page .ov-meta-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 0.55rem;
    align-items: stretch;
  }

  @media (max-width: 1199.98px) {
    .order-page .ov-meta-grid {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }
  }

  @media (max-width: 767.98px) {
    .order-page .ov-meta-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  .order-page .ov-meta-item {
    min-width: 0;
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 0.55rem;
    align-items: center;
    padding: 0.55rem 0.65rem;
    border: 1px solid var(--ov-border);
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
  }

  .order-page .ov-meta-item.is-primary {
    border-color: color-mix(in srgb, var(--ov-accent) 22%, var(--ov-border));
    background: color-mix(in srgb, var(--ov-accent) 6%, #fff);
  }

  .order-page .ov-meta-icon {
    width: 2rem;
    height: 2rem;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: var(--ov-accent-soft);
    color: var(--ov-accent);
    font-size: 0.78rem;
  }

  .order-page .ov-meta-item.is-primary .ov-meta-icon {
    background: var(--ov-accent);
    color: #fff;
  }

  .order-page .ov-meta-copy {
    min-width: 0;
    display: grid;
    gap: 0.08rem;
  }

  .order-page .ov-meta-item .label {
    display: block;
    font-size: 0.6rem;
    font-weight: 750;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--ov-muted);
    line-height: 1.1;
  }

  .order-page .ov-meta-item strong {
    font-size: 0.84rem;
    font-weight: 750;
    color: var(--ov-text);
    line-height: 1.3;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .order-page .ov-meta-item.is-wide {
    grid-column: span 2;
  }

  .order-page .ov-meta-item.is-wide strong {
    white-space: normal;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
  }

  @media (max-width: 1199.98px) {
    .order-page .ov-meta-item.is-wide {
      grid-column: span 2;
    }
  }

  @media (max-width: 767.98px) {
    .order-page .ov-meta-item.is-wide {
      grid-column: span 2;
    }
  }

  /* legacy aliases kept for safety */
  .order-page .ov-bookset-panel {
    padding: 0.85rem 1rem;
    border-bottom: 1px solid var(--ov-border);
    background:
      linear-gradient(180deg, color-mix(in srgb, var(--ov-accent) 5%, #fff) 0%, #f8fafc 100%);
  }

  .order-page .ov-bookset-thumb,
  .order-page .ov-product-thumb {
    width: 52px;
    height: 52px;
    border-radius: 12px;
    border: 1px solid color-mix(in srgb, var(--ov-accent) 20%, var(--ov-border));
    background: var(--ov-accent-soft);
    color: var(--ov-accent);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
  }

  .order-page .ov-bookset-sku {
    background: var(--ov-accent-soft);
    border-bottom: 1px solid color-mix(in srgb, var(--ov-accent) 18%, var(--ov-border));
    font-weight: 700;
    font-size: 0.78rem;
    padding: 0.7rem 1rem !important;
    color: var(--ov-accent);
  }

  .order-page .ov-package-head {
    background: #f1f5f9;
    border-bottom: 1px solid var(--ov-border);
    font-weight: 700;
    font-size: 0.8rem;
    padding: 0.65rem 1rem !important;
    color: var(--ov-text);
  }

  .order-page .ov-package-head.is-empty {
    background: color-mix(in srgb, var(--ov-accent) 7%, #fff);
    border-left: 3px solid var(--ov-accent);
  }

  .order-page td.ov-package-head.is-empty .ov-package-price {
    float: right;
    font-weight: 750;
    color: var(--ov-accent);
    white-space: nowrap;
  }

  .order-page td.ov-package-head.is-empty::after {
    content: '';
    display: table;
    clear: both;
  }

  /* Bookset tree: Bookset → Package → Products */
  .order-page.order-page--bookset .ov-bs-tree {
    --ov-tree-line: #cbd5e1;
    --ov-tree-gutter: 1.25rem;
    padding: 0.75rem 0.85rem 0.9rem;
  }

  .order-page .ov-bs-root {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.55rem 0.65rem;
    margin-bottom: 0.55rem;
    background: #f8fafc;
    border: 1px solid var(--ov-border);
    border-radius: 10px;
  }

  .order-page .ov-bs-root-icon {
    width: 1.9rem;
    height: 1.9rem;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--ov-accent-soft);
    border: 1px solid color-mix(in srgb, var(--ov-accent) 18%, var(--ov-border));
    color: var(--ov-accent);
    font-size: 0.85rem;
    flex-shrink: 0;
  }

  .order-page .ov-bs-root-body {
    min-width: 0;
    flex: 1;
  }

  .order-page .ov-bs-root-label {
    display: block;
    font-size: 0.62rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--ov-muted);
    margin-bottom: 0.1rem;
  }

  .order-page .ov-bs-root-title {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--ov-text);
    line-height: 1.3;
  }

  .order-page .ov-bs-root-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.28rem;
    align-items: center;
    justify-content: flex-end;
    flex-shrink: 0;
    margin-left: auto;
  }

  .order-page .ov-bs-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.14rem 0.45rem;
    border-radius: 6px;
    background: #f8fafc;
    border: 1px solid var(--ov-border);
    font-size: 0.7rem;
    font-weight: 600;
    color: #334155;
    line-height: 1.2;
  }

  .order-page .ov-bs-chip i {
    color: var(--ov-accent);
    font-size: 0.65rem;
  }

  .order-page .ov-bs-chip code {
    font-size: 0.68rem;
    color: var(--ov-accent);
    background: transparent;
    padding: 0;
  }

  .order-page .ov-bs-chip.is-gst {
    background: color-mix(in srgb, #0f766e 8%, #fff);
    border-color: color-mix(in srgb, #0f766e 25%, var(--ov-border));
    color: #0f766e;
  }

  .order-page .ov-bs-packages {
    list-style: none;
    margin: 0;
    padding: 0 0 0 0.7rem;
    border-left: 1px solid var(--ov-tree-line);
  }

  .order-page .ov-bs-package {
    position: relative;
    padding: 0 0 0.4rem 1rem;
  }

  .order-page .ov-bs-package::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0.9rem;
    width: 0.85rem;
    height: 1px;
    background: var(--ov-tree-line);
  }

  .order-page .ov-bs-package:last-child {
    border-left: 1px solid #fff;
    margin-left: -1px;
    padding-bottom: 0;
  }

  .order-page .ov-bs-package:last-child::after {
    content: '';
    position: absolute;
    left: -1px;
    top: 0;
    height: 0.9rem;
    width: 1px;
    background: var(--ov-tree-line);
  }

  .order-page .ov-bs-package-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    flex-wrap: wrap;
    padding: 0.45rem 0.6rem;
    background: #fff;
    border: 1px solid var(--ov-border);
    border-radius: 8px;
  }

  .order-page .ov-bs-package-head.is-empty {
    background: #fafbfc;
  }

  .order-page .ov-bs-package-title-wrap {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    min-width: 0;
  }

  .order-page .ov-bs-package-rail {
    width: 1.1rem;
    height: 1.1rem;
    border-radius: 4px;
    background: transparent;
    border: 0;
    color: #ca8a04;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    flex-shrink: 0;
  }

  .order-page .ov-bs-package-copy {
    min-width: 0;
  }

  .order-page .ov-bs-package-label {
    display: none;
  }

  .order-page .ov-bs-package-name {
    margin: 0;
    font-size: 0.84rem;
    font-weight: 700;
    color: var(--ov-text);
    line-height: 1.25;
  }

  .order-page .ov-bs-package-aside {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    flex-shrink: 0;
    flex-wrap: wrap;
    justify-content: flex-end;
  }

  .order-page .ov-bs-package-count {
    display: inline-flex;
    align-items: center;
    min-height: 1.2rem;
    padding: 0.05rem 0.4rem;
    border-radius: 5px;
    background: #f8fafc;
    border: 1px solid var(--ov-border);
    font-size: 0.66rem;
    font-weight: 700;
    color: #475569;
  }

  .order-page .ov-bs-package-price {
    font-size: 0.8rem;
    font-weight: 750;
    color: var(--ov-accent);
    white-space: nowrap;
  }

  .order-page .ov-bs-leaves {
    list-style: none;
    margin: 0.35rem 0 0.2rem;
    padding: 0 0 0 0.95rem;
    border-left: 1px solid var(--ov-tree-line);
  }

  .order-page .ov-bs-leaf {
    position: relative;
    padding: 0.2rem 0 0.2rem 0.85rem;
  }

  .order-page .ov-bs-leaf::before {
    content: '';
    position: absolute;
    left: 0;
    top: 1.15rem;
    width: 0.7rem;
    height: 1px;
    background: var(--ov-tree-line);
  }

  .order-page .ov-bs-leaf:last-child {
    border-left: 1px solid #fff;
    margin-left: -1px;
  }

  .order-page .ov-bs-leaf:last-child::after {
    content: '';
    position: absolute;
    left: -1px;
    top: 0;
    height: 1.15rem;
    width: 1px;
    background: var(--ov-tree-line);
  }

  .order-page .ov-bs-leaf-card {
    display: grid;
    grid-template-columns: 28px minmax(0, 1fr) auto;
    gap: 0.45rem;
    align-items: center;
    padding: 0.4rem 0.55rem;
    background: #fff;
    border: 1px solid var(--ov-border);
    border-radius: 8px;
  }

  .order-page .ov-bs-leaf-card .product-image,
  .order-page .ov-bs-leaf-card .product-image--placeholder {
    width: 28px;
    height: 28px;
    border-radius: 5px;
    object-fit: cover;
  }

  .order-page .ov-bs-leaf-main {
    min-width: 0;
  }

  .order-page .ov-bs-leaf-title {
    margin: 0;
    font-size: 0.8rem;
    font-weight: 650;
    color: var(--ov-text);
    line-height: 1.25;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .order-page .ov-bs-leaf-meta {
    display: flex;
    flex-wrap: nowrap;
    gap: 0.35rem;
    margin-top: 0.1rem;
    align-items: center;
    overflow: hidden;
  }

  .order-page .ov-bs-leaf-meta .ov-bs-chip {
    padding: 0;
    border: 0;
    background: transparent;
    color: var(--ov-muted);
    font-size: 0.66rem;
    font-weight: 550;
  }

  .order-page .ov-bs-leaf-aside {
    text-align: right;
    flex-shrink: 0;
  }

  .order-page .ov-bs-leaf-price {
    display: block;
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--ov-text);
    white-space: nowrap;
  }

  .order-page .ov-bs-leaf-sub {
    display: block;
    margin-top: 0.05rem;
    font-size: 0.64rem;
    color: var(--ov-muted);
    white-space: nowrap;
  }

  .order-page .ov-bs-gst {
    display: inline-flex;
    align-items: center;
    padding: 0.05rem 0.35rem;
    border-radius: 999px;
    background: color-mix(in srgb, #0f766e 10%, #fff);
    border: 1px solid color-mix(in srgb, #0f766e 22%, var(--ov-border));
    color: #0f766e;
    font-size: 0.62rem;
    font-weight: 750;
    letter-spacing: 0.02em;
    white-space: nowrap;
  }

  .order-page .sticky-sidebar .ov-below-items {
    display: flex;
    flex-direction: column;
    gap: 0.7rem;
    margin: 0;
  }

  .order-page .sticky-sidebar .ov-below-items > [class*="col-"] {
    flex: 0 0 auto;
    width: 100%;
    max-width: 100%;
    padding: 0;
  }

  .order-page .ov-bs-empty {
    padding: 1.1rem 0.85rem;
    text-align: left;
    color: var(--ov-muted);
    font-size: 0.82rem;
  }

  @media (max-width: 767.98px) {
    .order-page .ov-bs-leaf-card {
      grid-template-columns: 40px minmax(0, 1fr);
    }
    .order-page .ov-bs-leaf-aside {
      grid-column: 2;
      text-align: left;
    }
  }

  .order-page .ov-nested-product td:nth-child(2) {
    padding-left: 1.15rem;
    border-left: 2px solid color-mix(in srgb, var(--ov-accent) 22%, transparent);
  }

  .order-page .product-image {
    width: 52px;
    height: 52px;
    object-fit: cover;
    border: 1px solid var(--ov-border);
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
  }

  .order-page .product-image--placeholder {
    background: var(--ov-surface);
    width: 52px;
    height: 52px;
    border-radius: 12px;
    border: 1px dashed #cbd5e1;
    color: #94a3b8;
  }

  .order-page .ov-product-main {
    min-width: 0;
  }

  .order-page .ov-product-title {
    font-size: 0.92rem;
    font-weight: 700;
    color: var(--ov-text);
    margin: 0 0 0.3rem;
    line-height: 1.35;
  }

  .order-page .ov-meta-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem;
    margin: 0.3rem 0;
  }

  .order-page .ov-meta-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.28rem;
    background: var(--ov-surface);
    border: 1px solid var(--ov-border);
    border-radius: 999px;
    padding: 0.18rem 0.55rem;
    font-size: 0.7rem;
    color: #475569;
  }

  .order-page .ov-meta-chip i {
    font-size: 0.62rem;
    opacity: 0.75;
  }

  .order-page .ov-meta-chip strong {
    color: var(--ov-text);
    font-weight: 700;
  }

  .order-page .ov-school-line {
    font-size: 0.74rem;
    color: var(--ov-muted);
    display: flex;
    align-items: center;
    gap: 0.35rem;
    margin-top: 0.2rem;
  }

  .order-page .ov-price-cell {
    font-weight: 700;
    white-space: nowrap;
  }

  .order-page .ov-price-cell small {
    font-size: 0.7rem;
    font-weight: 500;
  }

  .order-page .ov-sku-cell,
  .order-page .ov-qty-cell {
    font-variant-numeric: tabular-nums;
    color: #334155;
  }

  .order-page .ov-qty-pill {
    display: inline-flex;
    min-width: 1.8rem;
    height: 1.8rem;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    background: var(--ov-surface);
    border: 1px solid var(--ov-border);
    font-weight: 700;
    font-size: 0.8rem;
  }

  .order-page .ov-totals-footer {
    background: linear-gradient(180deg, #fbfdff 0%, var(--ov-surface) 100%) !important;
    border-top: 1px solid var(--ov-border);
    padding: 0.75rem 1rem 0.85rem !important;
    display: flex;
    justify-content: flex-end;
  }

  .order-page .ov-totals-table-wrap {
    width: 100%;
    max-width: 420px;
  }

  .order-page .ov-totals-table {
    width: 100%;
    margin: 0;
    border-collapse: collapse;
    border: 1px solid var(--ov-border);
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
  }

  .order-page .ov-totals-table th,
  .order-page .ov-totals-table td {
    padding: 0.55rem 1.1rem;
    border-bottom: 1px solid var(--ov-border);
    font-size: 0.84rem;
    vertical-align: middle;
  }

  .order-page .ov-totals-table thead th {
    background: #f1f5f9;
    color: var(--ov-muted);
    font-size: 0.68rem;
    font-weight: 750;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    border-bottom-color: var(--ov-border);
  }

  .order-page .ov-totals-table tbody tr:last-child td {
    border-bottom: 0;
  }

  .order-page .ov-totals-table .ov-totals-label {
    color: var(--ov-text);
    font-weight: 650;
  }

  .order-page .ov-totals-table .ov-totals-label small {
    display: block;
    margin-top: 0.1rem;
    color: var(--ov-muted);
    font-size: 0.72rem;
    font-weight: 550;
  }

  .order-page .ov-totals-table .ov-totals-value {
    text-align: right;
    font-weight: 750;
    color: var(--ov-text);
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
    width: 9.5rem;
  }

  .order-page .ov-totals-table .is-muted .ov-totals-label,
  .order-page .ov-totals-table .is-muted .ov-totals-value {
    color: var(--ov-muted);
    font-weight: 600;
  }

  .order-page .ov-totals-table .is-deduct .ov-totals-value {
    color: #b91c1c;
  }

  .order-page .ov-totals-table .is-add .ov-totals-value {
    color: #047857;
  }

  .order-page .ov-totals-table .is-grand td {
    background: color-mix(in srgb, var(--ov-accent) 6%, #fff);
    border-top: 1px solid color-mix(in srgb, var(--ov-accent) 18%, var(--ov-border));
    padding-top: 0.7rem;
    padding-bottom: 0.7rem;
  }

  .order-page .ov-totals-table .is-grand .ov-totals-label,
  .order-page .ov-totals-table .is-grand .ov-totals-value {
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--ov-text);
  }

  .order-page .ov-info-panel {
    padding: 0.75rem 0.85rem;
    border-radius: 10px;
    border: 1px solid var(--ov-border);
    background: var(--ov-surface);
    font-size: 0.84rem;
  }

  .order-page .ov-info-panel--store {
    border-color: color-mix(in srgb, #2563eb 28%, var(--ov-border));
    background: #eff6ff;
  }

  .order-page .ov-info-panel--student {
    border-color: color-mix(in srgb, #d97706 28%, var(--ov-border));
    background: #fffbeb;
  }

  .order-page .ov-child-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: var(--ov-accent-soft);
    color: var(--ov-accent);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .order-page .sticky-sidebar {
    position: sticky;
    top: 1rem;
  }

  .order-page .sticky-sidebar .card-body {
    font-size: 0.875rem;
  }

  .order-page .ov-actions-card .card-body {
    padding: 0.9rem 1rem 1rem;
  }

  .order-page .ov-alert-pending {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
    border-radius: 9px;
    padding: 0.5rem 0.7rem;
    margin-bottom: 0;
    font-size: 0.78rem;
    line-height: 1.35;
  }

  .order-page .ov-alert-pending.is-pay-later {
    background: #fffbeb;
    border-color: #fde68a;
    color: #92400e;
  }

  .order-page .ov-alert-pending strong {
    display: block;
    font-size: 0.8rem;
    margin-bottom: 0.1rem;
  }

  .order-page .ov-status-panel {
    display: flex;
    align-items: flex-start;
    gap: 0.7rem;
    padding: 0.85rem 0.9rem;
    border-radius: 12px;
    border: 1px solid var(--ov-border);
    background: var(--ov-surface);
    margin-bottom: 0.75rem;
  }

  .order-page .ov-status-panel.is-done {
    border-color: #a7f3d0;
    background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%);
  }

  .order-page .ov-status-panel.is-info {
    border-color: #bfdbfe;
    background: #eff6ff;
  }

  .order-page .ov-status-panel.is-warn {
    border-color: #fde68a;
    background: #fffbeb;
  }

  .order-page .ov-status-icon {
    width: 2.2rem;
    height: 2.2rem;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: #fff;
    border: 1px solid transparent;
    font-size: 1rem;
  }

  .order-page .ov-status-panel.is-done .ov-status-icon {
    color: #047857;
    border-color: #a7f3d0;
    background: #d1fae5;
  }

  .order-page .ov-status-panel.is-info .ov-status-icon {
    color: #1d4ed8;
    border-color: #bfdbfe;
    background: #dbeafe;
  }

  .order-page .ov-status-panel.is-warn .ov-status-icon {
    color: #b45309;
    border-color: #fde68a;
    background: #fef3c7;
  }

  .order-page .ov-status-copy {
    min-width: 0;
  }

  .order-page .ov-status-copy strong {
    display: block;
    font-size: 0.9rem;
    font-weight: 750;
    color: var(--ov-text);
    line-height: 1.25;
  }

  .order-page .ov-status-copy span {
    display: block;
    margin-top: 0.15rem;
    font-size: 0.76rem;
    color: var(--ov-muted);
  }

  .order-page .ov-action-cta,
  .order-page .ov-actions-card .btn {
    border-radius: 11px;
    font-weight: 700;
    font-size: 0.84rem;
    padding: 0.7rem 0.9rem;
    line-height: 1.25;
  }

  .order-page .ov-action-cta {
    box-shadow: 0 8px 18px color-mix(in srgb, #16a34a 22%, transparent);
  }

  .order-page .ov-actions-card .btn-lg {
    padding: 0.78rem 0.95rem;
    font-size: 0.86rem;
  }

  .order-page .ov-actions-card .btn i {
    opacity: 0.92;
  }

  .order-page .ov-actions-card .btn-outline-info,
  .order-page .ov-actions-card .btn-outline-primary,
  .order-page .ov-actions-card .btn-outline-warning {
    background: #fff;
  }

  .order-page .ov-actions-card .btn-outline-info {
    border-color: #93c5fd;
    color: #1d4ed8;
  }

  .order-page .ov-actions-card .btn-outline-info:hover {
    background: #eff6ff;
    border-color: #60a5fa;
    color: #1e40af;
  }

  .order-page .ov-actions-card .btn-primary {
    background: var(--ov-accent);
    border-color: var(--ov-accent);
  }

  .order-page .ov-actions-card .btn-info {
    background: #2563eb;
    border-color: #2563eb;
  }

  .order-page .ov-action-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.5rem;
  }

  .order-page .ov-action-grid .btn {
    width: 100%;
    white-space: normal;
    min-height: 2.85rem;
  }

  .order-page .ov-action-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.3rem;
    margin-top: 0.55rem;
    width: 100%;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--ov-muted);
    text-decoration: none;
  }

  .order-page .ov-action-link:hover {
    color: var(--ov-accent);
  }

  .order-page .ov-action-note {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.55rem 0.7rem;
    border-radius: 10px;
    border: 1px solid var(--ov-border);
    background: #fff;
    font-size: 0.78rem;
    color: #334155;
    margin-bottom: 0.55rem;
  }

  .order-page .ov-action-note i {
    color: #059669;
  }

  .order-page .ov-shipper-intro {
    text-align: center;
    margin-bottom: 0.75rem;
  }

  .order-page .ov-shipper-intro strong {
    display: block;
    font-size: 0.88rem;
    color: var(--ov-text);
    margin-bottom: 0.15rem;
  }

  .order-page .ov-shipper-intro span {
    font-size: 0.76rem;
    color: var(--ov-muted);
  }

  .order-page .ov-shipper-grid {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    gap: 0.55rem;
    align-items: center;
  }

  .order-page .ov-shipper-or {
    font-size: 0.72rem;
    font-weight: 750;
    color: var(--ov-muted);
    text-align: center;
  }

  .order-page .ov-shipper-grid .btn {
    border-radius: 12px;
    font-weight: 700;
    white-space: normal;
    min-height: 3.1rem;
  }

  .order-page .ov-dl-list {
    display: grid;
    gap: 0.65rem;
  }

  .order-page .ov-dl-row {
    display: flex;
    justify-content: space-between;
    gap: 0.75rem;
    align-items: baseline;
  }

  .order-page .ov-dl-row span:first-child {
    color: var(--ov-muted);
    font-size: 0.78rem;
    font-weight: 600;
  }

  .order-page .ov-dl-row span:last-child {
    text-align: right;
    font-weight: 650;
    color: var(--ov-text);
  }

  .order-page .ov-person-name {
    font-weight: 750;
    color: var(--ov-text);
    margin-bottom: 0.15rem;
  }

  .order-page .ov-person-meta {
    color: var(--ov-muted);
    font-size: 0.82rem;
  }

  .timeline-item {
    border-left: 2px solid #28a745;
    padding-left: 10px;
    margin-left: 5px;
    margin-bottom: 15px;
    position: relative;
  }

  .timeline-item:before {
    content: '';
    position: absolute;
    left: -6px;
    top: 0;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #28a745;
  }

  .timeline-item.completed {
    border-left-color: #28a745;
  }

  .timeline-item.completed:before {
    background: #28a745;
  }

  .timeline-item.pending {
    border-left-color: #ffc107;
  }

  .timeline-item.pending:before {
    background: #ffc107;
  }

  .order-page .btn-outline-warning {
    color: var(--warning);
    background-color: #fff;
    border-color: var(--warning) !important;
  }

  .order-page .btn-outline-secondary {
    color: #475569 !important;
    background-color: #fff;
    border-color: #cbd5e1 !important;
  }

  .order-page .btn-outline-secondary:hover {
    color: #0f172a !important;
    background-color: #f8fafc !important;
    border-color: #94a3b8 !important;
  }

  @media (max-width: 991.98px) {
    .order-page .sticky-sidebar {
      position: static;
    }
  }

  /* Final mobile polish — last so it beats earlier !important rules */
  @media (max-width: 767.98px) {
    /* Less outer padding around the page / cards */
    .order-page {
      padding: 0.15rem 0 3.5rem !important;
    }

    .order-page .ov-layout.g-3,
    .order-page .row.ov-layout {
      --bs-gutter-x: 0.5rem;
      --bs-gutter-y: 0.55rem;
      margin-top: 0 !important;
    }

    .order-page .card {
      border-radius: 10px !important;
    }

    .order-page .card-body {
      padding: 0.55rem 0.65rem !important;
    }

    .order-page .ov-card-header,
    .order-page .card-header.ov-card-header {
      padding: 0.45rem 0.65rem !important;
      font-size: 0.74rem !important;
    }

    .order-page .ov-products-card .card-body.p-0 {
      padding: 0 !important;
    }

    /* Summary nav: clearer bands, not cramped */
    .order-page .ov-summary-nav {
      gap: 0.55rem !important;
      margin-bottom: 0.55rem !important;
      padding: 0.15rem 0 0.35rem !important;
    }

    .order-page .ov-summary-nav-left {
      gap: 0.5rem !important;
      padding-bottom: 0.45rem !important;
      border-bottom: 1px solid #e8edf3;
    }

    .order-page .ov-summary-order {
      gap: 0.32rem !important;
    }

    .order-page .ov-summary-id-row {
      align-items: flex-start !important;
    }

    .order-page .ov-summary-order h5 {
      font-size: 1rem !important;
      margin: 0 !important;
      letter-spacing: -0.02em;
    }

    .order-page .ov-summary-date {
      white-space: normal !important;
      font-size: 0.68rem !important;
      color: #64748b !important;
    }

    .order-page .ov-summary-badges {
      gap: 0.28rem !important;
    }

    .order-page .ov-summary-badges .badge {
      font-size: 0.62rem !important;
      padding: 0.3em 0.55em !important;
    }

    .order-page .ov-summary-nav-right {
      gap: 0.4rem !important;
      padding-top: 0.05rem;
    }

    .order-page .ov-wh-chip {
      min-height: 0 !important;
      height: auto !important;
      padding: 0.35rem 0.55rem !important;
      font-size: 0.72rem !important;
      line-height: 1.3 !important;
      border-radius: 8px !important;
    }

    .order-page .ov-summary-nav-right .btn {
      min-height: 0 !important;
      padding: 0.38rem 0.45rem !important;
      font-size: 0.72rem !important;
      line-height: 1.2 !important;
      border-radius: 8px !important;
    }

    /* Bookset tree + empty state */
    .order-page .ov-bs-tree {
      padding: 0.45rem 0.55rem 0.5rem !important;
    }

    .order-page .ov-bs-root {
      padding: 0.4rem 0.5rem !important;
      margin-bottom: 0.4rem !important;
      gap: 0.45rem !important;
    }

    .order-page .ov-bs-root-title {
      font-size: 0.78rem !important;
      line-height: 1.3 !important;
    }

    .order-page .ov-bs-package-head,
    .order-page .ov-bs-package-head.is-empty {
      flex-wrap: wrap !important;
      padding: 0.35rem 0.45rem !important;
      gap: 0.3rem 0.4rem !important;
      align-items: center !important;
    }

    .order-page .ov-bs-package-name {
      font-size: 0.74rem !important;
      line-height: 1.25 !important;
      white-space: normal !important;
      max-width: none;
    }

    .order-page .ov-bs-package-aside {
      flex-wrap: wrap !important;
      gap: 0.25rem !important;
    }

    .order-page .ov-bs-package-count {
      font-size: 0.6rem !important;
      padding: 0.1rem 0.35rem !important;
      min-height: 0 !important;
    }

    .order-page .ov-bs-package-price {
      font-size: 0.74rem !important;
    }

    .order-page .ov-bs-empty {
      margin: 0.25rem 0 0.1rem !important;
      padding: 0.4rem 0.55rem !important;
      font-size: 0.7rem !important;
      line-height: 1.3 !important;
      color: #64748b !important;
      background: #f8fafc !important;
      border: 1px dashed #e2e8f0 !important;
      border-radius: 8px !important;
      min-height: 0 !important;
    }

    /* Totals — compact but readable */
    .order-page .ov-totals-footer {
      padding: 0.4rem 0.5rem 0.45rem !important;
      justify-content: stretch !important;
    }

    .order-page .ov-totals-table-wrap {
      max-width: none !important;
      width: 100% !important;
    }

    .order-page .ov-totals-table {
      border-radius: 8px !important;
    }

    .order-page .ov-totals-table th,
    .order-page .ov-totals-table td {
      padding: 0.32rem 0.5rem !important;
      font-size: 0.72rem !important;
      line-height: 1.3 !important;
    }

    .order-page .ov-totals-table thead th {
      padding: 0.28rem 0.5rem !important;
      font-size: 0.58rem !important;
    }

    .order-page .ov-totals-table .ov-totals-label small {
      font-size: 0.58rem !important;
    }

    .order-page .ov-totals-table .ov-totals-value {
      width: auto !important;
    }

    .order-page .ov-totals-table tr.is-grand td {
      padding: 0.4rem 0.5rem !important;
      font-size: 0.8rem !important;
    }

    /* Order actions: space above when stacked under content */
    .order-page .sticky-sidebar .ov-actions-card,
    .order-page .ov-actions-card {
      margin-top: 0.75rem !important;
    }

    .order-page .ov-actions-card .card-body {
      padding: 0.65rem 0.7rem !important;
    }

    .order-page .ov-actions-card .ov-alert-pending {
      padding: 0.5rem 0.6rem !important;
      font-size: 0.74rem !important;
      margin-bottom: 0.55rem !important;
    }

    .order-page .ov-actions-card .btn-lg,
    .order-page .ov-action-cta {
      min-height: 0 !important;
      padding: 0.55rem 0.75rem !important;
      font-size: 0.84rem !important;
    }
  }
</style>

<?php
$currency = isset($order_data[0]->currency) ? $order_data[0]->currency : 'INR';
$currency_code = $currency;
$ci = &get_instance();

// Calculate totals
$_total_price = 0; // Subtotal (GST-inclusive for booksets / products)
$_total_qty = 0;
$_total_tax = 0; // GST portion included in prices
$_gst_inclusive = true; // Selling / discounted prices are GST-inclusive overall

if (!function_exists('order_view_extract_incl_gst')) {
  function order_view_extract_incl_gst($amount, $percent) {
    $amount = (float) $amount;
    $percent = (float) $percent;
    if ($amount <= 0 || $percent <= 0) {
      return 0.0;
    }
    return $amount - ($amount * (100 / (100 + $percent)));
  }
}

if (!function_exists('order_view_lookup_product_gst')) {
  function order_view_lookup_product_gst($ci, $product_type, $product_id, $sku = '', $isbn = '') {
    $product_id = (int) $product_id;
    $product_type = strtolower(trim((string) $product_type));
    $sku = trim((string) $sku);
    $isbn = trim((string) $isbn);
    $table = '';
    if ($product_type === 'textbook' || $product_type === 'textbooks' || $product_type === '') $table = 'erp_textbooks';
    elseif ($product_type === 'notebook' || $product_type === 'notebooks') $table = 'erp_notebooks';
    elseif ($product_type === 'stationery') $table = 'erp_stationery';
    if ($table === '' || !$ci->db->table_exists($table)) {
      return 0.0;
    }
    $col = $ci->db->field_exists('gst_percentage', $table) ? 'gst_percentage' : ($ci->db->field_exists('gst', $table) ? 'gst' : '');
    if ($col === '') {
      return 0.0;
    }
    if ($product_id > 0) {
    $row = $ci->db->select($col . ' as gst_pct')->where('id', $product_id)->get($table)->row_array();
      if ($row && (float) $row['gst_pct'] > 0) return (float) $row['gst_pct'];
    }
    if ($sku !== '' && $ci->db->field_exists('sku', $table)) {
      $row = $ci->db->select($col . ' as gst_pct')->where('sku', $sku)->limit(1)->get($table)->row_array();
      if ($row && (float) $row['gst_pct'] > 0) return (float) $row['gst_pct'];
    }
    if ($isbn !== '' && $ci->db->field_exists('isbn', $table)) {
      $row = $ci->db->select($col . ' as gst_pct')->where('isbn', $isbn)->limit(1)->get($table)->row_array();
      if ($row && (float) $row['gst_pct'] > 0) return (float) $row['gst_pct'];
    }
    // If type was empty, try other catalogs once
    if ($product_type === '') {
      foreach (array('erp_notebooks', 'erp_stationery') as $alt) {
        if (!$ci->db->table_exists($alt)) continue;
        $alt_col = $ci->db->field_exists('gst_percentage', $alt) ? 'gst_percentage' : ($ci->db->field_exists('gst', $alt) ? 'gst' : '');
        if ($alt_col === '') continue;
        if ($product_id > 0) {
          $row = $ci->db->select($alt_col . ' as gst_pct')->where('id', $product_id)->get($alt)->row_array();
          if ($row && (float) $row['gst_pct'] > 0) return (float) $row['gst_pct'];
        }
      }
    }
    return 0.0;
  }
}

// For bookset orders, calculate total from bookset_products if available
if (isset($order_type) && $order_type == 'bookset' && !empty($bookset_products)) {
  // unit_price / total_price are GST-INCLUSIVE
  $package_totals = array(); // Track package totals to avoid double counting
  foreach ($bookset_products as $bookset_product) {
    $line_incl = 0.0;
    if (isset($bookset_product->unit_price) && $bookset_product->unit_price > 0 && isset($bookset_product->quantity)) {
      $line_incl = (float) $bookset_product->unit_price * (int) $bookset_product->quantity;
    } elseif (isset($bookset_product->total_price) && $bookset_product->total_price > 0) {
      $line_incl = (float) $bookset_product->total_price;
    } elseif (isset($bookset_product->package_price) && $bookset_product->package_price > 0) {
      $pkg_id = isset($bookset_product->package_id) ? $bookset_product->package_id : 0;
      if (!isset($package_totals[$pkg_id])) {
        $package_totals[$pkg_id] = (float) $bookset_product->package_price;
        $line_incl = $package_totals[$pkg_id];
      }
    }
    $_total_price += $line_incl;

    // Prefer stored gst amt; else extract from inclusive price using catalog GST%
    if (isset($bookset_product->total_gst_amt) && (float)$bookset_product->total_gst_amt > 0) {
      $_total_tax += (float) $bookset_product->total_gst_amt;
    } elseif (isset($bookset_product->gst_amount) && (float)$bookset_product->gst_amount > 0) {
      $_total_tax += (float) $bookset_product->gst_amount;
    } else {
      $gst_pct = isset($bookset_product->gst) ? (float)$bookset_product->gst : 0;
      if ($gst_pct <= 0 && !empty($bookset_product->product_id)) {
        $gst_pct = order_view_lookup_product_gst($ci, isset($bookset_product->product_type) ? $bookset_product->product_type : '', $bookset_product->product_id);
      }
      $_total_tax += order_view_extract_incl_gst($line_incl, $gst_pct);
    }

    $_total_qty += isset($bookset_product->quantity) ? (int) $bookset_product->quantity : 1;
  }

  // If still 0, try to get from order items
  if ($_total_price == 0) {
    foreach ($items_arr as $val) {
      if (isset($val->order_type) && $val->order_type == 'bookset') {
        // Try to get from erp_bookset_order_products table directly
        if ($this->db->table_exists('erp_bookset_order_products')) {
          $order_products = $this->db->select('SUM(total_price) as total')
            ->from('erp_bookset_order_products')
            ->where('order_id', isset($order_data[0]->id) ? $order_data[0]->id : 0)
            ->get()
            ->row();
          if (!empty($order_products) && isset($order_products->total) && $order_products->total > 0) {
            $_total_price = (float) $order_products->total;
            break;
          }
        }

        // Fallback: use excl_price_total (pre-tax) if available, otherwise total_price
        if (isset($val->excl_price_total) && $val->excl_price_total > 0) {
          $_total_price += (float) $val->excl_price_total;
        } elseif (isset($val->total_price) && $val->total_price > 0) {
          $_total_price += (float) $val->total_price;
        } elseif (isset($val->product_price) && $val->product_price > 0) {
          $_total_price += (float) $val->product_price * (isset($val->product_qty) ? (int) $val->product_qty : 1);
        } else {
          // Last resort: try to calculate from packages
          if (!empty($val->package_id)) {
            $package_ids_array = explode(',', $val->package_id);
            $package_ids_array = array_filter(array_map('trim', $package_ids_array));
            if (!empty($package_ids_array) && $this->db->table_exists('erp_bookset_packages')) {
              $packages = $this->db->select('package_price, package_offer_price')
                ->from('erp_bookset_packages')
                ->where_in('id', $package_ids_array)
                ->get()
                ->result();
              foreach ($packages as $pkg) {
                $pkg_price = ($pkg->package_offer_price > 0) ? (float) $pkg->package_offer_price : (float) $pkg->package_price;
                $_total_price += $pkg_price;
              }
            }
          }
        }
        $_total_qty += isset($val->product_qty) ? (int) $val->product_qty : 1;
        break; // Only process first bookset item
      }
    }
  }
} else {
  // Regular individual/uniform items — prices are GST-inclusive; show extracted GST
  foreach ($items_arr as $val) {
    $row_incl = isset($val->total_price) && $val->total_price > 0
        ? (float) $val->total_price
        : (isset($val->product_price) && $val->product_price > 0
          ? (float) $val->product_price * (isset($val->product_qty) ? (int) $val->product_qty : 1)
        : 0);
    // If only excl is stored, rebuild inclusive = excl + gst
    if ($row_incl <= 0 && isset($val->excl_price_total) && $val->excl_price_total > 0) {
      $row_incl = (float) $val->excl_price_total + (isset($val->total_gst_amt) ? (float)$val->total_gst_amt : 0);
    }
    $_total_price += $row_incl;

    if (isset($val->total_gst_amt) && $val->total_gst_amt > 0) {
      $_total_tax += (float) $val->total_gst_amt;
    } elseif (isset($val->product_gst) && $val->product_gst > 0 && $row_incl > 0) {
      $_total_tax += order_view_extract_incl_gst($row_incl, $val->product_gst);
    }

    $_total_qty += isset($val->product_qty) ? (int) $val->product_qty : 1;
  }

  // Fallback to order-level gst_total if line tax missing
  if ($_total_tax == 0 && !empty($order_data[0]) && isset($order_data[0]->gst_total) && $order_data[0]->gst_total > 0) {
    $_total_tax = (float) $order_data[0]->gst_total;
  }
}

// Bookset: also pull GST from order item JSON packages if still 0
if (isset($order_type) && $order_type == 'bookset' && $_total_tax <= 0 && !empty($items_arr)) {
  foreach ($items_arr as $val) {
    if (empty($val->order_type) || $val->order_type !== 'bookset') continue;
    if (!empty($val->total_gst_amt) && (float)$val->total_gst_amt > 0) {
      $_total_tax = (float) $val->total_gst_amt;
      break;
    }
    if (!empty($val->bookset_packages_json)) {
      $pj = json_decode($val->bookset_packages_json, true);
      if (!empty($pj['packages']) && is_array($pj['packages'])) {
        foreach ($pj['packages'] as $pkg) {
          $_total_tax += (float)($pkg['gst_amount'] ?? 0);
        }
      }
    }
    break;
  }
}

// Final fallback: If total is still 0 for bookset orders, use order's payable_amt or total_amt
if ($_total_price == 0 && isset($order_type) && $order_type == 'bookset' && !empty($order_data[0])) {
  if (isset($order_data[0]->payable_amt) && $order_data[0]->payable_amt > 0) {
    $_total_price = (float) $order_data[0]->payable_amt;
  } elseif (isset($order_data[0]->total_amt) && $order_data[0]->total_amt > 0) {
    $_total_price = (float) $order_data[0]->total_amt;
  }
}

// Get status badge
$status_badge = 'badge-warning';
$status_text = 'Pending';
if ($order_data[0]->payment_status == 'pending') {
  $status_badge = 'badge-danger';
  $status_text = 'Payment Pending';
} else {
  switch ($order_data[0]->order_status) {
    case '1':
      $status_badge = 'badge-warning';
      $status_text = 'Pending';
      break;
    case '2':
      $status_badge = 'badge-info';
      $status_text = 'Processing';
      break;
    case '6':
      $status_badge = 'badge-primary';
      $status_text = 'Ready for Shipment';
      break;
    case '3':
      $status_badge = 'badge-primary';
      $status_text = 'Out for Delivery';
      break;
    case '4':
      $status_badge = 'badge-success';
      $status_text = 'Delivered';
      break;
    case '7':
      $status_badge = 'badge-danger';
      $status_text = 'Return';
      break;
    default:
      $status_badge = 'badge-secondary';
      $status_text = 'Cancelled';
      break;
  }
}

// Get payment method display name
$payment_method_display = 'Cash On Delivery';
if ($order_data[0]->payment_method == 'cod') {
  $payment_method_display = 'Cash On Delivery';
} elseif ($order_data[0]->payment_method == 'cashfree') {
  $payment_method_display = 'Cashfree';
} elseif ($order_data[0]->payment_method == 'razorpay') {
  $payment_method_display = 'Razorpay';
} elseif ($order_data[0]->payment_method == 'payment_at_school' || $order_data[0]->payment_method == 'payment_at_scho' || $order_data[0]->payment_method == 'pay_later') {
  $payment_method_display = 'Pay Later';
} else {
  $payment_method_display = ucfirst(str_replace('_', ' ', $order_data[0]->payment_method));
}

$cancellation_reason = '';
if (!empty($additional_status)) {
  for ($i = count($additional_status) - 1; $i >= 0; $i--) {
    $status_row = $additional_status[$i];
    if (isset($status_row->status_title) && (string) $status_row->status_title === '5' && !empty($status_row->status_desc)) {
      $status_desc = trim($status_row->status_desc);
      if (stripos($status_desc, 'Marked as Refunded') === 0) {
        continue;
      }
      if (preg_match('/Reason\s*:\s*(.*)$/i', $status_desc, $matches) && !empty($matches[1])) {
        $cancellation_reason = trim($matches[1]);
      } else {
        $cancellation_reason = $status_desc;
      }
      break;
    }
  }
}
if (empty($cancellation_reason) && !empty($order_data[0]->remark)) {
  $cancellation_reason = trim($order_data[0]->remark);
}
?>

<?php
  $_ov_scope = !empty($order_type_scope) ? preg_replace('/[^a-z0-9_-]/i', '', (string) $order_type_scope) : '';
  if ($_ov_scope === '' && !empty($order_type)) {
    $_ov_raw = strtolower(trim((string) $order_type));
    if ($_ov_raw === 'shoes') $_ov_raw = 'shoe';
    if (in_array($_ov_raw, array('bookset', 'uniform', 'individual', 'shoe'), true)) {
      $_ov_scope = $_ov_raw;
    } elseif (in_array($_ov_raw, array('textbook', 'notebook', 'stationery'), true)) {
      $_ov_scope = 'individual';
    }
  }
?>
<div class="container-fluid order-page<?php echo $_ov_scope !== '' ? ' order-page--' . htmlspecialchars($_ov_scope) : ''; ?>"<?php echo $_ov_scope !== '' ? ' data-order-type="' . htmlspecialchars($_ov_scope) . '"' : ''; ?>>
  <?php
  $os = (string) $order_data[0]->order_status;
  $current_status = $order_data[0]->order_status;
  $has_shipping_label = !empty($order_data[0]->shipping_label);
  if (isset($order_data[0]->shipping_label_generated) && $order_data[0]->shipping_label_generated == 1) {
    $has_shipping_label = true;
  }
  $courier = isset($order_data[0]->courier) ? $order_data[0]->courier : '';
  $erp_courier_id = isset($order_data[0]->erp_courier_id) ? (int) $order_data[0]->erp_courier_id : 0;
  $awb_no = isset($order_data[0]->awb_no) ? trim($order_data[0]->awb_no) : '';
  $has_courier_selected = ($courier == 'manual' && $erp_courier_id > 0);
  $show_courier_block = ($courier == 'manual' && $has_shipping_label && $erp_courier_id > 0);
  $courier_name_display = isset($courier_info['courier_name']) ? $courier_info['courier_name'] : '-';
  $shipping_no = isset($order_data[0]->ship_order_id) ? trim($order_data[0]->ship_order_id) : '';
  $ov_customer_name = isset($address_arr[0]->name) ? $address_arr[0]->name : (isset($order_data[0]->user_name) ? $order_data[0]->user_name : '');
  $ov_customer_phone = isset($address_arr[0]->mobile_no) ? $address_arr[0]->mobile_no : (isset($order_data[0]->user_phone) ? $order_data[0]->user_phone : '');
  $header_source = isset($order_data[0]->source) ? strtolower(trim((string) $order_data[0]->source)) : '';
  $view_delivery_mode = isset($delivery_mode) ? $delivery_mode : ((isset($is_deliver_at_school) && $is_deliver_at_school) ? 'school' : 'home');
  $view_delivery_mode = strtolower(trim((string) $view_delivery_mode));
  if ($view_delivery_mode === 'at_stall' || $view_delivery_mode === 'at-stall') {
    $view_delivery_mode = 'stall';
  }
  if (!in_array($view_delivery_mode, array('home', 'school', 'store', 'stall'), true)) {
    $view_delivery_mode = 'home';
  }
  ?>

  <div class="ov-summary-nav">
      <div class="ov-summary-nav-left">
      <?php
        $orders_back_href = !empty($orders_back_url) ? $orders_back_url : base_url(!empty($orders_base_path) ? $orders_base_path : 'orders');
      ?>
      <a href="<?php echo htmlspecialchars($orders_back_href); ?>" class="btn btn-secondary btn-sm ov-btn-icon" title="Back" aria-label="Back">
          <i class="fa fa-arrow-left"></i>
      </a>
      <div class="ov-summary-order">
        <?php
          $ov_is_paid_cancelled = (
            in_array(strtolower(trim((string)$order_data[0]->payment_status)), array('success', 'paid', 'captured'), true)
            && (string)$order_data[0]->order_status === '5'
          );
          $ov_is_refunded = !empty($order_data[0]->is_refund);
          $ov_has_invoice_btn = ($order_data[0]->payment_status == 'success' && $order_data[0]->order_status != 5);
        ?>
        <div class="ov-summary-id-row">
          <div class="ov-summary-id-main">
            <h5>Order #<?= htmlspecialchars((string)$order_data[0]->order_unique_id) ?></h5>
            <span class="ov-summary-date">
              <i class="fa fa-clock" aria-hidden="true"></i>
              <?= date('D, M j, Y · g:i A', strtotime($order_data[0]->order_date)); ?>
            </span>
          </div>
          <?php if (!empty($order_qr_url)): ?>
            <a href="<?php echo htmlspecialchars($order_qr_url); ?>" target="_blank" class="ov-order-qr-thumb" title="Order QR (<?= htmlspecialchars(!empty($order_qr_payload) ? $order_qr_payload : '') ?>)" aria-label="Order QR code">
              <img src="<?php echo htmlspecialchars($order_qr_url); ?>" alt="Order QR" width="36" height="36" loading="lazy">
            </a>
          <?php endif; ?>
        </div>
        <div class="ov-summary-badges">
          <span class="badge <?= $status_badge ?>"><?= $status_text ?></span>
          <?php if ($ov_is_paid_cancelled): ?>
            <?php if ($ov_is_refunded): ?>
              <span class="badge bg-success"><i class="fa fa-check"></i> Refunded</span>
            <?php else: ?>
              <span class="badge bg-warning text-dark"><i class="fa fa-undo"></i> Refund Pending</span>
            <?php endif; ?>
          <?php endif; ?>
          <?php if ($header_source === 'pos'): ?>
            <span class="badge ov-badge-source-pos"><i class="fa fa-desktop"></i> POS</span>
          <?php elseif ($header_source === 'app'): ?>
            <span class="badge ov-badge-source-app"><i class="fa fa-mobile"></i> App</span>
          <?php else: ?>
            <span class="badge ov-badge-source-web"><i class="fa fa-globe"></i> Website</span>
          <?php endif; ?>
          <?php if (isset($is_payment_at_school) && $is_payment_at_school): ?>
            <span class="badge badge-pill badge-payment-school"><i class="fa fa-calendar"></i> Pay Later</span>
          <?php endif; ?>
          <?php if ($view_delivery_mode === 'store'): ?>
            <span class="badge badge-pill badge-deliver-store"><i class="fa fa-store"></i> Collect at Store</span>
          <?php elseif ($view_delivery_mode === 'stall'): ?>
            <span class="badge badge-pill badge-deliver-stall"><i class="fa fa-map-marker"></i> Collect at Stall</span>
          <?php elseif ($view_delivery_mode === 'school' || (isset($is_deliver_at_school) && $is_deliver_at_school)): ?>
            <span class="badge badge-pill badge-deliver-school"><i class="fa fa-graduation-cap"></i> Deliver at School</span>
          <?php else: ?>
            <span class="badge badge-pill badge-address"><i class="fa fa-home"></i> Deliver at Home</span>
          <?php endif; ?>
        </div>
        <?php if ($ov_has_invoice_btn || $ov_is_paid_cancelled): ?>
          <div class="ov-summary-actions">
            <?php if ($ov_has_invoice_btn): ?>
              <a href="<?php echo base_url('orders/download_invoice/' . $order_data[0]->order_unique_id); ?>"
                class="btn btn-sm btn-success" download>
                <i class="fa fa-download"></i> Invoice
              </a>
            <?php endif; ?>
            <?php if ($ov_is_paid_cancelled): ?>
              <button type="button" class="btn btn-sm <?= $ov_is_refunded ? 'btn-outline-success' : 'btn-warning' ?>"
                data-bs-toggle="modal" data-bs-target="#markRefundModal">
                <i class="fa <?= $ov_is_refunded ? 'fa-check-circle' : 'fa-undo' ?> me-1"></i>
                <?= $ov_is_refunded ? 'Refunded · Edit Note' : 'Mark as Refunded' ?>
              </button>
            <?php endif; ?>
          </div>
        <?php endif; ?>
        <?php if ((string) $order_data[0]->order_status === '5' && !empty($cancellation_reason)): ?>
          <div class="ov-summary-cancel"><strong>Cancelled:</strong> <?= htmlspecialchars($cancellation_reason) ?></div>
        <?php endif; ?>
      </div>
      </div>
      <div class="ov-summary-nav-right">
      <?php if (!empty($ov_stock_warehouses)): ?>
        <div class="ov-wh-chip d-inline-flex align-items-center gap-1" style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;padding:3px 10px;font-size:0.8rem;height:31px;">
          <i class="fa fa-warehouse text-primary" style="font-size:0.78rem;"></i>
          <span class="text-muted fw-semibold">Warehouse:</span>
          <?php if (count($ov_stock_warehouses) === 1): ?>
            <span class="fw-semibold text-dark"><?= htmlspecialchars($ov_stock_warehouses[0]['name']) ?></span>
            <input type="hidden" id="ovStockWarehouseSelect" value="<?= (int) $ov_stock_warehouses[0]['id'] ?>">
          <?php else: ?>
            <select id="ovStockWarehouseSelect" class="form-select form-select-sm border-0 bg-transparent py-0 ps-1 pe-4 fw-semibold" style="width:auto;min-width:150px;font-size:0.8rem;box-shadow:none;">
              <?php foreach ($ov_stock_warehouses as $_owh): ?>
                <option value="<?= (int) $_owh['id'] ?>" <?= ((int) $_owh['id'] === (int) $ov_selected_stock_wh_id) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($_owh['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
        data-bs-target="#orderTimelineModal">
          <i class="fa fa-history"></i> Timeline
      </button>
      <?php
        $ov_pos_books_enabled = false;
        if (!empty($pos_books_feature_enabled)) {
          $ov_pos_books_enabled = true;
        }
        if (!$ov_pos_books_enabled && isset($enabled_features) && is_array($enabled_features)) {
          foreach ($enabled_features as $feature_row) {
            if (!is_array($feature_row) && !is_object($feature_row)) {
              continue;
            }
            $fr = is_object($feature_row) ? (array) $feature_row : $feature_row;
            $feature_slug = '';
            if (!empty($fr['slug'])) {
              $feature_slug = strtolower(trim((string) $fr['slug']));
            } elseif (!empty($fr['feature_slug'])) {
              $feature_slug = strtolower(trim((string) $fr['feature_slug']));
            }
            $feature_name = !empty($fr['name']) ? strtolower(trim((string) $fr['name'])) : (!empty($fr['feature_name']) ? strtolower(trim((string) $fr['feature_name'])) : '');
            $slug_norm = str_replace(array('_', ' '), '-', $feature_slug);
            if (
              $slug_norm === 'pos-books'
              || $feature_slug === 'pos_books'
              || strpos($slug_norm, 'pos-book') !== false
              || (strpos($feature_name, 'pos') !== false && strpos($feature_name, 'book') !== false)
            ) {
              $ov_pos_books_enabled = true;
              break;
            }
          }
        }
        // Sidebar already proves POS Books is on for this vendor when the counter link exists in layout vars
        if (!$ov_pos_books_enabled && isset($header_pos_books_enabled) && $header_pos_books_enabled) {
          $ov_pos_books_enabled = true;
        }
        $ov_type_order = isset($order_data[0]->type_order) ? strtolower(trim((string) $order_data[0]->type_order)) : '';
        $ov_item_types = array();
        if (!empty($items_arr) && is_array($items_arr)) {
          foreach ($items_arr as $_it) {
            if (!empty($_it->order_type)) {
              $ov_item_types[] = strtolower(trim((string) $_it->order_type));
            }
          }
        }
        $ov_books_scope = array('bookset', 'package', 'pos_books', 'textbook', 'notebook', 'stationery', 'individual');
        $ov_is_books_order = in_array($ov_type_order, $ov_books_scope, true)
          || (isset($order_type) && in_array(strtolower((string) $order_type), $ov_books_scope, true))
          || count(array_intersect($ov_item_types, $ov_books_scope)) > 0;
        $ov_pay_st = isset($order_data[0]->payment_status) ? strtolower(trim((string) $order_data[0]->payment_status)) : '';
        $ov_is_refunded = !empty($order_data[0]->is_refund) || $ov_pay_st === 'refunded' || (string)$os === '7';
        $ov_dm = isset($order_data[0]->delivery_mode) ? strtolower(trim((string) $order_data[0]->delivery_mode)) : '';
        if ($ov_dm === '' && isset($order_data[0]->deliver_at_school)) {
          $ov_dm = !empty($order_data[0]->deliver_at_school) ? 'school' : 'home';
        }
        $ov_is_home = ($ov_dm === '' || $ov_dm === 'home' || $ov_dm === 'delivery');
        $ov_blocked_status = in_array((string)$os, array('4', '5', '7'), true) || $ov_is_refunded || ($ov_is_home && (string)$os === '3');
        $ov_can_edit_in_pos = !$ov_blocked_status && $ov_pos_books_enabled && $ov_is_books_order;
        $ov_can_cancel = ((string)$os === '1') && !$ov_blocked_status;
      ?>
      <?php if ($ov_can_edit_in_pos): ?>
        <a href="<?php echo base_url('pos-books?edit=' . rawurlencode((string) $order_data[0]->order_unique_id)); ?>"
          class="btn btn-outline-success btn-sm">
          <i class="fa fa-edit"></i> Edit
        </a>
      <?php endif; ?>
      <?php if ($ov_can_cancel): ?>
        <button type="button" class="btn btn-outline-danger btn-sm"
          onclick="cancelOrder('<?= $order_data[0]->order_unique_id ?>', this)">
            <i class="fa fa-times"></i> Cancel
        </button>
      <?php endif; ?>
      <?php if ($order_data[0]->payment_status == 'success'): ?>
        <?php if ($os == '2' || $os == 2): ?>
          <button type="button" class="btn btn-outline-secondary btn-sm"
            onclick="moveBackToPending('<?= $order_data[0]->order_unique_id ?>', this)">
              <i class="fa fa-undo"></i> To New
          </button>
          <?php endif; ?>
        <?php if ($os == '6' || $os == 6): ?>
          <button type="button" class="btn btn-outline-secondary btn-sm"
            onclick="unmarkReadyToShip('<?= $order_data[0]->order_unique_id ?>', this)">
              <i class="fa fa-undo"></i> To Processing
          </button>
          <?php endif; ?>
        <?php if ($os == '3' || $os == 3): ?>
          <button type="button" class="btn btn-outline-secondary btn-sm"
            onclick="moveBackToProcessing('<?= $order_data[0]->order_unique_id ?>', this)">
              <i class="fa fa-undo"></i> To Processing
          </button>
          <?php endif; ?>
      <?php endif; ?>
      </div>
  </div>


  <div class="row ov-layout g-3">

    <!-- LEFT SIDE (70%) -->
    <div class="col-lg-8">

      <!-- PRODUCTS CARD -->
      <?php
        $ov_products_title = 'Products';
        $ov_products_icon = 'fa-box';
        if (isset($order_type) && $order_type == 'bookset') {
          $ov_products_title = 'Bookset';
          $ov_products_icon = 'fa-book';
        } elseif (isset($order_type) && $order_type == 'uniform') {
          $ov_products_title = 'Uniform';
          $ov_products_icon = 'fa-tags';
        }
      ?>
      <?php
        $ov_bs_school = !empty($bookset_info->school_name) ? trim((string) $bookset_info->school_name) : '';
        $ov_bs_grade = !empty($bookset_info->grade_name) ? trim((string) $bookset_info->grade_name) : '';
        $ov_bs_board = !empty($bookset_info->board_name) ? trim((string) $bookset_info->board_name) : '';
      ?>
      <?php if ($ov_bs_school !== '' || $ov_bs_grade !== '' || $ov_bs_board !== ''): ?>
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1" style="padding: 0.7rem 1rem; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);">
        <?php if ($ov_bs_school !== ''): ?>
          <div class="d-flex align-items-center gap-2" style="font-size: 1.1rem; font-weight: 700; color: #0f172a; line-height: 1.3;">
            <i class="fa fa-university text-primary"></i>
            <span><?= htmlspecialchars($ov_bs_school) ?></span>
          </div>
        <?php endif; ?>
        <?php if ($ov_bs_grade !== '' || $ov_bs_board !== ''): ?>
          <div class="d-flex flex-wrap align-items-center gap-2" style="font-size: 0.85rem; color: #334155;">
            <?php if ($ov_bs_grade !== ''): ?>
              <span><i class="fa fa-graduation-cap text-primary me-1"></i><span class="text-muted">Grade:</span> <strong><?= htmlspecialchars($ov_bs_grade) ?></strong></span>
            <?php endif; ?>
            <?php if ($ov_bs_grade !== '' && $ov_bs_board !== ''): ?>
              <span class="text-muted">·</span>
            <?php endif; ?>
            <?php if ($ov_bs_board !== ''): ?>
              <span><i class="fa fa-certificate text-primary me-1"></i><span class="text-muted">Board:</span> <strong><?= htmlspecialchars($ov_bs_board) ?></strong></span>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>
      <div class="card ov-products-card">
        <div class="card-header ov-card-header">
          <span><i class="fa <?= $ov_products_icon ?>"></i> <?= htmlspecialchars($ov_products_title) ?></span>
          <span class="ov-products-count"><?= (int) $_total_qty ?> item<?= ((int) $_total_qty === 1) ? '' : 's' ?></span>
        </div>
        <?php if (isset($order_type) && $order_type == 'uniform' && !empty($uniform_info) && (!empty($uniform_info->school_name) || !empty($uniform_info->branch_name))): ?>
          <div class="ov-meta-panel">
            <div class="ov-meta-grid">
              <?php if (!empty($uniform_info->school_name)): ?>
                <div class="ov-meta-item is-primary is-wide">
                  <span class="ov-meta-icon"><i class="fa fa-school"></i></span>
                  <div class="ov-meta-copy">
                    <span class="label">School</span>
                    <strong><?= htmlspecialchars($uniform_info->school_name) ?></strong>
                  </div>
                </div>
              <?php endif; ?>
              <?php if (!empty($uniform_info->branch_name)): ?>
                <div class="ov-meta-item">
                  <span class="ov-meta-icon"><i class="fa fa-building"></i></span>
                  <div class="ov-meta-copy">
                    <span class="label">Branch</span>
                    <strong><?= htmlspecialchars($uniform_info->branch_name) ?></strong>
                  </div>
                </div>
              <?php endif; ?>
              <?php if (!empty($uniform_info->address)): ?>
                <div class="ov-meta-item is-wide">
                  <span class="ov-meta-icon"><i class="fa fa-map-marker"></i></span>
                  <div class="ov-meta-copy">
                    <span class="label">Address</span>
                    <strong><?= htmlspecialchars($uniform_info->address) ?></strong>
                  </div>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>
        <div class="card-body p-0">
          <?php if (isset($order_type) && $order_type == 'bookset'):
            if (!function_exists('ov_bs_product_image_url')) {
              function ov_bs_product_image_url($ci, $product_id, $product_type) {
                          $product_image = '';
                $product_id = (int) $product_id;
                $product_type = strtolower(trim((string) $product_type));
                if ($product_id <= 0) return '';
                            $img_query = null;
                if ($product_type == 'textbook' && $ci->db->table_exists('erp_textbook_images')) {
                  $img_query = $ci->db->select('image_path')->from('erp_textbook_images')->where('textbook_id', $product_id)->where('is_main', 1)->limit(1)->get();
                              if ($img_query->num_rows() == 0) {
                    $img_query = $ci->db->select('image_path')->from('erp_textbook_images')->where('textbook_id', $product_id)->order_by('image_order', 'ASC')->limit(1)->get();
                  }
                } elseif ($product_type == 'notebook' && $ci->db->table_exists('erp_notebook_images')) {
                  $img_query = $ci->db->select('image_path')->from('erp_notebook_images')->where('notebook_id', $product_id)->where('is_main', 1)->limit(1)->get();
                              if ($img_query->num_rows() == 0) {
                    $img_query = $ci->db->select('image_path')->from('erp_notebook_images')->where('notebook_id', $product_id)->order_by('image_order', 'ASC')->limit(1)->get();
                  }
                } elseif ($product_type == 'stationery' && $ci->db->table_exists('erp_stationery_images')) {
                  $img_query = $ci->db->select('image_path')->from('erp_stationery_images')->where('stationery_id', $product_id)->where('is_main', 1)->limit(1)->get();
                              if ($img_query->num_rows() == 0) {
                    $img_query = $ci->db->select('image_path')->from('erp_stationery_images')->where('stationery_id', $product_id)->order_by('image_order', 'ASC')->limit(1)->get();
                  }
                }
                            if ($img_query && $img_query->num_rows() > 0) {
                              $product_image = $img_query->row()->image_path;
                            }
                if ($product_image === '') return '';
                                $stored_path = trim($product_image);
                                if (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0) {
                  return $stored_path;
                }
                return get_vendor_domain_url() . '/' . ltrim($stored_path, '/');
              }
            }

            $ov_bs_item = null;
            $ov_bs_packages = array();
            $ov_bs_pkg_seen = array();
            foreach ($items_arr as $_bs_it) {
              if (!isset($_bs_it->order_type) || $_bs_it->order_type != 'bookset') {
                continue;
              }
              if ($ov_bs_item === null) {
                $ov_bs_item = $_bs_it;
              }
              if (!empty($_bs_it->packages) && is_array($_bs_it->packages)) {
                foreach ($_bs_it->packages as $_pkg) {
                  $pkg_key = !empty($_pkg['package_id']) ? ('id:' . (int) $_pkg['package_id']) : ('name:' . strtolower(trim(isset($_pkg['package_name']) ? $_pkg['package_name'] : '')));
                  if (isset($ov_bs_pkg_seen[$pkg_key])) {
                    // Merge books into existing package if needed
                    $idx = $ov_bs_pkg_seen[$pkg_key];
                    if (!empty($_pkg['books']) && is_array($_pkg['books'])) {
                      $ov_bs_packages[$idx]['books'] = array_merge($ov_bs_packages[$idx]['books'], $_pkg['books']);
                    }
                    continue;
                  }
                  $ov_bs_pkg_seen[$pkg_key] = count($ov_bs_packages);
                  $ov_bs_packages[] = array(
                    'package_id' => isset($_pkg['package_id']) ? $_pkg['package_id'] : 0,
                    'package_name' => isset($_pkg['package_name']) ? $_pkg['package_name'] : 'Package',
                    'package_price' => isset($_pkg['package_price']) ? (float) $_pkg['package_price'] : 0,
                    'package_gst' => isset($_pkg['package_gst']) ? (float) $_pkg['package_gst'] : (isset($_bs_it->product_gst) ? (float) $_bs_it->product_gst : 0),
                    'books' => !empty($_pkg['books']) && is_array($_pkg['books']) ? $_pkg['books'] : array(),
                  );
                }
              }
            }

            if (empty($ov_bs_packages) && !empty($bookset_products)) {
              $pkg_map = array();
              foreach ($bookset_products as $bp) {
                $pid = isset($bp->package_id) ? $bp->package_id : 0;
                if (!isset($pkg_map[$pid])) {
                  $pkg_map[$pid] = array(
                    'package_id' => $pid,
                    'package_name' => isset($bp->package_name) ? $bp->package_name : 'Package',
                    'package_price' => isset($bp->package_price) ? (float) $bp->package_price : 0,
                    'package_gst' => isset($bp->package_gst) ? (float) $bp->package_gst : 0,
                    'books' => array(),
                  );
                }
                $pkg_map[$pid]['books'][] = array(
                  'product_type' => isset($bp->product_type) ? $bp->product_type : '',
                  'product_id' => isset($bp->product_id) ? $bp->product_id : 0,
                  'product_name' => isset($bp->product_name) ? $bp->product_name : '',
                  'sku' => !empty($bp->product_sku) ? $bp->product_sku : (isset($bp->sku) ? $bp->sku : ''),
                  'isbn' => isset($bp->isbn) ? $bp->isbn : (isset($bp->product_isbn) ? $bp->product_isbn : ''),
                  'quantity' => isset($bp->quantity) ? (int) $bp->quantity : 1,
                  'unit_price' => isset($bp->unit_price) ? (float) $bp->unit_price : 0,
                  'total_price' => isset($bp->total_price) ? (float) $bp->total_price : 0,
                  'gst' => isset($bp->gst) ? (float) $bp->gst : 0,
                  'gst_amount' => isset($bp->total_gst_amt) ? (float) $bp->total_gst_amt : (isset($bp->gst_amount) ? (float) $bp->gst_amount : 0),
                );
              }
              $ov_bs_packages = array_values($pkg_map);
            }

            // Ordered snapshot JSON (do not depend on live catalog package/product IDs)
            if (empty($ov_bs_packages)) {
              foreach ($items_arr as $_bs_it) {
                if (!isset($_bs_it->order_type) || $_bs_it->order_type != 'bookset' || empty($_bs_it->bookset_packages_json)) {
                  continue;
                }
                $pj = json_decode($_bs_it->bookset_packages_json, true);
                if (!is_array($pj) || empty($pj['packages']) || !is_array($pj['packages'])) {
                  continue;
                }
                foreach ($pj['packages'] as $_jp) {
                  if (!is_array($_jp)) {
                    continue;
                  }
                  $jp_price = 0.0;
                  if (!empty($_jp['package_offer_price'])) $jp_price = (float) $_jp['package_offer_price'];
                  elseif (!empty($_jp['package_price'])) $jp_price = (float) $_jp['package_price'];
                  elseif (!empty($_jp['total_with_gst'])) $jp_price = (float) $_jp['total_with_gst'];
                  $jp_books = array();
                  if (!empty($_jp['products']) && is_array($_jp['products'])) {
                    foreach ($_jp['products'] as $_prod) {
                      if (!is_array($_prod)) continue;
                      $jp_books[] = array(
                        'product_type' => isset($_prod['product_type']) ? $_prod['product_type'] : '',
                        'product_id' => isset($_prod['product_id']) ? $_prod['product_id'] : 0,
                        'product_name' => !empty($_prod['display_name']) ? $_prod['display_name'] : (!empty($_prod['product_name']) ? $_prod['product_name'] : 'Product'),
                        'sku' => !empty($_prod['product_sku']) ? $_prod['product_sku'] : (isset($_prod['sku']) ? $_prod['sku'] : ''),
                        'isbn' => !empty($_prod['product_isbn']) ? $_prod['product_isbn'] : (isset($_prod['isbn']) ? $_prod['isbn'] : ''),
                        'quantity' => isset($_prod['quantity']) ? (int) $_prod['quantity'] : 1,
                        'unit_price' => isset($_prod['unit_price']) ? (float) $_prod['unit_price'] : 0,
                        'total_price' => isset($_prod['total_price']) ? (float) $_prod['total_price'] : 0,
                        'gst' => isset($_prod['gst']) ? (float) $_prod['gst'] : (isset($_jp['gst']) ? (float) $_jp['gst'] : 0),
                        'gst_amount' => isset($_prod['gst_amount']) ? (float) $_prod['gst_amount'] : 0,
                      );
                    }
                  }
                  $ov_bs_packages[] = array(
                    'package_id' => isset($_jp['package_id']) ? $_jp['package_id'] : 0,
                    'package_name' => !empty($_jp['package_name']) ? $_jp['package_name'] : 'Package',
                    'package_price' => $jp_price,
                    'package_gst' => isset($_jp['gst']) ? (float) $_jp['gst'] : 0,
                    'books' => $jp_books,
                  );
                }
              }
            }

            $ov_bs_name = '';
            $ov_bs_sku = '';
            if ($ov_bs_item) {
              if (!empty($ov_bs_item->product_name)) $ov_bs_name = trim((string) $ov_bs_item->product_name);
              elseif (!empty($ov_bs_item->product_title)) $ov_bs_name = trim((string) $ov_bs_item->product_title);
              if (!empty($ov_bs_item->product_sku)) $ov_bs_sku = trim((string) $ov_bs_item->product_sku);
              if ($ov_bs_name === '' && !empty($ov_bs_item->product_id) && $this->db->table_exists('erp_booksets')) {
                $bs_row = $this->db->select('bookset_name')->from('erp_booksets')->where('id', (int) $ov_bs_item->product_id)->limit(1)->get()->row();
                if ($bs_row && !empty($bs_row->bookset_name)) $ov_bs_name = $bs_row->bookset_name;
              }
            }
            if ($ov_bs_name === '' && !empty($bookset_info) && is_object($bookset_info)) {
              $ov_bs_name = trim(implode(' · ', array_filter(array(
                !empty($bookset_info->school_name) ? $bookset_info->school_name : '',
                !empty($bookset_info->grade_name) ? $bookset_info->grade_name : '',
              ))));
            }
            if ($ov_bs_name === '') $ov_bs_name = 'Bookset';
            // Strip " — PackageName" suffixes so the root shows the bookset title only
            foreach ($ov_bs_packages as $_p_clean) {
              if (empty($_p_clean['package_name'])) continue;
              $pkg_suffix = ' — ' . $_p_clean['package_name'];
              if (substr($ov_bs_name, -strlen($pkg_suffix)) === $pkg_suffix) {
                $ov_bs_name = trim(substr($ov_bs_name, 0, -strlen($pkg_suffix)));
              }
            }
            // Drop internal labels accidentally stored in bookset_name / product_title
            $ov_bs_name = trim(preg_replace('/\s+/u', ' ', preg_replace('/\s*\((with|without)\s+products\)\s*/iu', ' ', $ov_bs_name)));
            if ($ov_bs_name === '') $ov_bs_name = 'Bookset';

            $ov_bs_removed_by_pkg = array();
            if (!empty($items_arr) && is_array($items_arr)) {
              foreach ($items_arr as $_bs_it_rem) {
                if (empty($_bs_it_rem->bookset_packages_json)) continue;
                $pj_rem = json_decode($_bs_it_rem->bookset_packages_json, true);
                if (!is_array($pj_rem) || empty($pj_rem['packages']) || !is_array($pj_rem['packages'])) continue;
                foreach ($pj_rem['packages'] as $_jp_rem) {
                  if (!is_array($_jp_rem)) continue;
                  $rem_is_it = isset($_jp_rem['is_it']) ? strtolower(trim((string) $_jp_rem['is_it'])) : 'mandatory';
                  if ($rem_is_it === 'optional') continue;
                  if (!empty($_jp_rem['removed_products']) && is_array($_jp_rem['removed_products'])) {
                    $rpid = isset($_jp_rem['package_id']) ? (int) $_jp_rem['package_id'] : 0;
                    $ov_bs_removed_by_pkg[$rpid] = $_jp_rem['removed_products'];
                  }
                }
              }
            }

            $ov_bs_product_count = 0;
            foreach ($ov_bs_packages as $_p) {
              $ov_bs_product_count += count($_p['books']);
            }
          ?>
            <div class="ov-bs-tree">
              <div class="ov-bs-root">
                <div class="ov-bs-root-icon"><i class="fa fa-book"></i></div>
                <div class="ov-bs-root-body">
                  <h3 class="ov-bs-root-title"><?= htmlspecialchars($ov_bs_name) ?></h3>
                              </div>
                <div class="ov-bs-root-meta">
                  <span class="ov-bs-chip"><?= (int) count($ov_bs_packages) ?> package<?= count($ov_bs_packages) === 1 ? '' : 's' ?> · <?= (int) $ov_bs_product_count ?> item<?= $ov_bs_product_count === 1 ? '' : 's' ?></span>
                            </div>
              </div>

              <?php if (!empty($ov_bs_packages)): ?>
                <ul class="ov-bs-packages">
                  <?php foreach ($ov_bs_packages as $package):
                    $pkg_books = $package['books'];
                    $pkg_has_products = !empty($pkg_books);
                    $pkg_count = count($pkg_books);
                    $pkg_subtotal = 0.0;
                    $pkg_gst_rates = array();
                    $pkg_gst_amt = 0.0;
                    $pkg_fallback_gst = isset($package['package_gst']) ? (float) $package['package_gst'] : 0;
                    if ($pkg_fallback_gst <= 0 && !empty($package['package_id']) && $this->db->table_exists('erp_bookset_packages') && $this->db->field_exists('gst', 'erp_bookset_packages')) {
                      $pkg_gst_row = $this->db->select('gst')->from('erp_bookset_packages')->where('id', (int) $package['package_id'])->limit(1)->get()->row();
                      if ($pkg_gst_row) $pkg_fallback_gst = (float) $pkg_gst_row->gst;
                    }
                    if ($pkg_fallback_gst <= 0 && !empty($package['package_id']) && !empty($order_data[0]->id) && $this->db->table_exists('tbl_package_gst_summary')) {
                      $pkg_sum = $this->db->select('gst')->from('tbl_package_gst_summary')
                        ->where('order_id', (int) $order_data[0]->id)
                        ->where('package_id', (int) $package['package_id'])
                        ->limit(1)->get()->row();
                      if ($pkg_sum) $pkg_fallback_gst = (float) $pkg_sum->gst;
                    }
                    foreach ($pkg_books as &$_bk_ref) {
                      $bk_unit = (float) (isset($_bk_ref['unit_price']) ? $_bk_ref['unit_price'] : 0);
                      $bk_qty = (int) (isset($_bk_ref['quantity']) ? $_bk_ref['quantity'] : 1);
                      if ($bk_qty <= 0) $bk_qty = 1;
                      $bk_line = isset($_bk_ref['total_price']) && (float) $_bk_ref['total_price'] > 0
                        ? (float) $_bk_ref['total_price']
                        : ($bk_unit * $bk_qty);
                      $bk_gst_pct = isset($_bk_ref['gst']) ? (float) $_bk_ref['gst'] : 0;
                      $bk_sku = !empty($_bk_ref['sku']) ? $_bk_ref['sku'] : (!empty($_bk_ref['product_sku']) ? $_bk_ref['product_sku'] : '');
                      $bk_isbn = !empty($_bk_ref['isbn']) ? $_bk_ref['isbn'] : '';
                      if ($bk_gst_pct <= 0) {
                        $bk_gst_pct = order_view_lookup_product_gst(
                          $ci,
                          isset($_bk_ref['product_type']) ? $_bk_ref['product_type'] : '',
                          isset($_bk_ref['product_id']) ? $_bk_ref['product_id'] : 0,
                          $bk_sku,
                          $bk_isbn
                        );
                      }
                      if ($bk_gst_pct <= 0 && $pkg_fallback_gst > 0) {
                        $bk_gst_pct = $pkg_fallback_gst;
                      }
                      $bk_gst_amt = isset($_bk_ref['gst_amount']) && (float) $_bk_ref['gst_amount'] > 0
                        ? (float) $_bk_ref['gst_amount']
                        : order_view_extract_incl_gst($bk_line, $bk_gst_pct);
                      $_bk_ref['_unit'] = $bk_unit;
                      $_bk_ref['_qty'] = $bk_qty;
                      $_bk_ref['_line'] = $bk_line;
                      $_bk_ref['_gst_pct'] = $bk_gst_pct;
                      $_bk_ref['_gst_amt'] = $bk_gst_amt;
                      $pkg_subtotal += $bk_line;
                      $pkg_gst_amt += $bk_gst_amt;
                      $pkg_gst_rates[number_format($bk_gst_pct, 2, '.', '')] = $bk_gst_pct;
                    }
                    unset($_bk_ref);
                    if ($pkg_subtotal <= 0 && !empty($package['package_price'])) {
                      $pkg_subtotal = (float) $package['package_price'];
                    }
                    if (empty($pkg_gst_rates) && $pkg_fallback_gst > 0) {
                      $pkg_gst_rates[number_format($pkg_fallback_gst, 2, '.', '')] = $pkg_fallback_gst;
                      if ($pkg_gst_amt <= 0) {
                        $pkg_gst_amt = order_view_extract_incl_gst($pkg_subtotal, $pkg_fallback_gst);
                      }
                    }
                    // Always surface a package GST label (0% is valid for many textbooks)
                    if (empty($pkg_gst_rates)) {
                      $pkg_gst_rates[number_format($pkg_fallback_gst, 2, '.', '')] = $pkg_fallback_gst;
                    }
                    $pkg_gst_label = '';
                    if (count($pkg_gst_rates) === 1) {
                      $pkg_gst_label = number_format(reset($pkg_gst_rates), 0) . '%';
                    } elseif (count($pkg_gst_rates) > 1) {
                      $sorted = array_values($pkg_gst_rates);
                      sort($sorted);
                      $pkg_gst_label = implode('/', array_map(function ($r) { return number_format($r, 0) . '%'; }, $sorted));
                    }
                  ?>
                    <li class="ov-bs-package">
                      <div class="ov-bs-package-head<?= !$pkg_has_products ? ' is-empty' : '' ?>">
                        <div class="ov-bs-package-title-wrap">
                          <span class="ov-bs-package-rail"><i class="fa fa-folder-open"></i></span>
                          <div class="ov-bs-package-copy">
                            <span class="ov-bs-package-label">Package</span>
                            <h4 class="ov-bs-package-name"><?= htmlspecialchars($package['package_name']) ?></h4>
                            </div>
                          </div>
                        <div class="ov-bs-package-aside">
                          <span class="ov-bs-package-count"><?= (int) $pkg_count ?> item<?= $pkg_count === 1 ? '' : 's' ?></span>
                          <?php if ($pkg_gst_label !== ''): ?>
                            <span class="ov-bs-gst" title="<?= $pkg_gst_amt > 0 ? ('GST amt ' . $currency_code . ' ' . number_format($pkg_gst_amt, 2)) : 'GST ' . $pkg_gst_label ?>">GST <?= htmlspecialchars($pkg_gst_label) ?></span>
                          <?php endif; ?>
                          <?php if ($pkg_subtotal > 0): ?>
                            <span class="ov-bs-package-price"><?= $currency_code . ' ' . number_format($pkg_subtotal, 2) ?></span>
                          <?php endif; ?>
                        </div>
                      </div>

                      <?php if ($pkg_has_products): ?>
                        <ul class="ov-bs-leaves">
                          <?php foreach ($pkg_books as $book):
                            $img_url = ov_bs_product_image_url($this, isset($book['product_id']) ? $book['product_id'] : 0, isset($book['product_type']) ? $book['product_type'] : '');
                            $book_unit = isset($book['_unit']) ? (float) $book['_unit'] : 0;
                            $book_qty = isset($book['_qty']) ? (int) $book['_qty'] : 1;
                            $book_line = isset($book['_line']) ? (float) $book['_line'] : 0;
                            $book_gst_pct = isset($book['_gst_pct']) ? (float) $book['_gst_pct'] : 0;
                            $book_gst_amt = isset($book['_gst_amt']) ? (float) $book['_gst_amt'] : 0;
                            $book_sku = !empty($book['sku']) ? trim((string) $book['sku']) : (!empty($book['product_sku']) ? trim((string) $book['product_sku']) : '');
                            $book_isbn = !empty($book['isbn']) ? trim((string) $book['isbn']) : '';
                            $book_code = ($book_isbn !== '') ? $book_isbn : (($book_sku !== '' && $book_sku !== '-') ? $book_sku : '');
                          ?>
                            <li class="ov-bs-leaf">
                              <div class="ov-bs-leaf-card">
                                <?php if ($img_url !== ''): ?>
                                  <img src="<?= htmlspecialchars($img_url) ?>" alt="" class="product-image" onerror="<?php echo vendor_product_img_fallback_onerror(); ?>">
                                <?php else: ?>
                                  <img src="<?php echo htmlspecialchars(vendor_product_fallback_image_url()); ?>" alt="" class="product-image is-favicon-fallback">
                                <?php endif; ?>
                                <div class="ov-bs-leaf-main">
                                  <h5 class="ov-bs-leaf-title" title="<?= htmlspecialchars(isset($book['product_name']) ? $book['product_name'] : 'Product') ?>"><?= htmlspecialchars(isset($book['product_name']) ? $book['product_name'] : 'Product') ?></h5>
                                  <div class="ov-bs-leaf-meta">
                                    <span class="ov-bs-gst">GST <?= number_format($book_gst_pct, 0) ?>%</span>
                                    <?php if (!empty($ov_stock_warehouses)):
                                      $_bk_pt = strtolower(trim((string) (isset($book['product_type']) ? $book['product_type'] : '')));
                                      if ($_bk_pt !== 'notebook' && $_bk_pt !== 'textbook') {
                                        $_bk_pt = ($_bk_pt === '') ? 'stationery' : $_bk_pt;
                                      }
                                      $_bk_pid = isset($book['product_id']) ? (int) $book['product_id'] : 0;
                                      $_bk_skey = $_bk_pt . ':' . $_bk_pid;
                                      $_bk_cur_wh = (int) $ov_selected_stock_wh_id;
                                      $_bk_stk = isset($ov_stock_by_wh_key[$_bk_cur_wh][$_bk_skey]) ? (float) $ov_stock_by_wh_key[$_bk_cur_wh][$_bk_skey] : 0.0;
                                      $_bk_stk_bg = ($_bk_stk >= $book_qty) ? '#ecfdf5' : (($_bk_stk > 0) ? '#fffbeb' : '#fef2f2');
                                      $_bk_stk_fg = ($_bk_stk >= $book_qty) ? '#047857' : (($_bk_stk > 0) ? '#b45309' : '#b91c1c');
                                      $_bk_stk_bd = ($_bk_stk >= $book_qty) ? '#a7f3d0' : (($_bk_stk > 0) ? '#fde68a' : '#fecaca');
                                    ?>
                                      <span class="ov-bs-stock-badge" data-stock-key="<?= htmlspecialchars($_bk_skey) ?>" data-need="<?= (int) $book_qty ?>" style="display:inline-flex;align-items:center;gap:3px;padding:1px 7px;border-radius:999px;font-size:0.72rem;font-weight:600;background:<?= $_bk_stk_bg ?>;color:<?= $_bk_stk_fg ?>;border:1px solid <?= $_bk_stk_bd ?>;">
                                        Stock: <?= rtrim(rtrim(number_format($_bk_stk, 2, '.', ''), '0'), '.') ?>
                                      </span>
                                    <?php endif; ?>
                                    <?php if ($book_qty > 1): ?>
                                      <span class="ov-bs-chip">×<?= $book_qty ?></span>
                                    <?php endif; ?>
                                    <?php if ($book_code !== ''): ?>
                                      <span class="ov-bs-chip"><?= htmlspecialchars($book_code) ?></span>
                                    <?php endif; ?>
                                  </div>
                                </div>
                                <div class="ov-bs-leaf-aside">
                                  <span class="ov-bs-leaf-price"><?= $currency_code . ' ' . number_format($book_unit, 2) ?></span>
                                  <?php if ($book_qty > 1): ?>
                                    <span class="ov-bs-leaf-sub"><?= $currency_code . ' ' . number_format($book_line, 2) ?></span>
                                  <?php endif; ?>
                                </div>
                              </div>
                            </li>
                          <?php endforeach; ?>
                        </ul>
                      <?php else: ?>
                        <div class="ov-bs-empty">No products listed for this package.</div>
                      <?php endif; ?>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php else: ?>
                <div class="ov-bs-empty">No bookset packages or products found for this order.</div>
              <?php endif; ?>
            </div>
          <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover mb-0 ov-products-table">
              <thead>
                <tr>
                  <th style="width: 64px;">Image</th>
                  <th>Product</th>
                  <th width="110" class="text-center">SKU</th>
                  <th width="72" class="text-center">Qty</th>
                  <th width="130" class="text-end">Price</th>
                      </tr>
              </thead>
              <tbody>
                      <?php
                  // Display regular order items
                  foreach ($items_arr as $key => $val) {
                    // Get product image - for individual products, use product_image set in controller
                    $product_image = '';
                    if ($val->order_type == 'individual' && isset($val->product_image) && !empty($val->product_image)) {
                      // Use thumbnail_img from tbl_order_items for individual products
                      $product_image = $val->product_image;
                    } elseif (isset($val->product_id) && !empty($val->product_id)) {
                      $product_id = $val->product_id;

                      // Fallback: Determine product type from order_type or check tables
                      $product_type = '';
                      if (isset($val->order_type)) {
                        if ($val->order_type == 'uniform') {
                          $product_type = 'uniform';
                        } elseif ($val->order_type == 'textbook' || $val->order_type == 'notebook' || $val->order_type == 'stationery') {
                          $product_type = $val->order_type;
                        }
                      }

                      // If we couldn't determine from order_type, try to detect from tables
                      if (empty($product_type)) {
                        // Check if it's a uniform
                        if ($this->db->table_exists('erp_uniforms')) {
                          $uniform_check = $this->db->select('id')->from('erp_uniforms')->where('id', $product_id)->limit(1)->get();
                          if ($uniform_check->num_rows() > 0) {
                            $product_type = 'uniform';
                          }
                        }

                        // Check if it's a textbook
                        if (empty($product_type) && $this->db->table_exists('erp_textbooks')) {
                          $textbook_check = $this->db->select('id')->from('erp_textbooks')->where('id', $product_id)->limit(1)->get();
                          if ($textbook_check->num_rows() > 0) {
                            $product_type = 'textbook';
                          }
                        }

                        // Check if it's a notebook
                        if (empty($product_type) && $this->db->table_exists('erp_notebooks')) {
                          $notebook_check = $this->db->select('id')->from('erp_notebooks')->where('id', $product_id)->limit(1)->get();
                          if ($notebook_check->num_rows() > 0) {
                            $product_type = 'notebook';
                          }
                        }

                        // Check if it's stationery
                        if (empty($product_type) && $this->db->table_exists('erp_stationery')) {
                          $stationery_check = $this->db->select('id')->from('erp_stationery')->where('id', $product_id)->limit(1)->get();
                          if ($stationery_check->num_rows() > 0) {
                            $product_type = 'stationery';
                          }
                        }
                      }

                      // Fetch image based on product type (fallback only)
                      if ($product_type == 'uniform') {
                        $img_query = $this->db->select('image_path')
                          ->from('erp_uniform_images')
                          ->where('uniform_id', $product_id)
                          ->where('is_main', 1)
                          ->limit(1)
                          ->get();
                      } elseif ($product_type == 'textbook') {
                        $img_query = $this->db->select('image_path')
                          ->from('erp_textbook_images')
                          ->where('textbook_id', $product_id)
                          ->where('is_main', 1)
                          ->limit(1)
                          ->get();
                      } elseif ($product_type == 'notebook') {
                        $img_query = $this->db->select('image_path')
                          ->from('erp_notebook_images')
                          ->where('notebook_id', $product_id)
                          ->where('is_main', 1)
                          ->limit(1)
                          ->get();
                      } elseif ($product_type == 'stationery') {
                        if ($this->db->table_exists('erp_stationery_images')) {
                          $img_query = $this->db->select('image_path')
                            ->from('erp_stationery_images')
                            ->where('stationery_id', $product_id)
                            ->where('is_main', 1)
                            ->limit(1)
                            ->get();
                        } else {
                          $img_query = null;
                        }
                      } else {
                        // For individual products, check the main products table
                        $img_query = $this->db->select('image_path')
                          ->from('product_images')
                          ->where('product_id', $product_id)
                          ->where('is_main', 1)
                          ->limit(1)
                          ->get();
                      }

                      if (isset($img_query) && $img_query && $img_query->num_rows() > 0) {
                        $product_image = $img_query->row()->image_path;
                      }
                    }
                    ?>
                    <tr class="ov-product-row">
                      <td>
                        <?php if (!empty($product_image)):
                          $stored_path = trim($product_image);
                          if (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0) {
                            $img_url = $stored_path;
                          } else {
                            $img_url = get_vendor_domain_url() . '/' . ltrim($stored_path, '/');
                          }
                          ?>
                          <img src="<?= $img_url ?>" class="product-image"
                            onerror="<?php echo vendor_product_img_fallback_onerror(); ?>" />
                          <?php
                        else: ?>
                          <img src="<?php echo htmlspecialchars(vendor_product_fallback_image_url()); ?>" alt="" class="product-image is-favicon-fallback">
                          <?php
                        endif; ?>
                      </td>
                      <td>
                        <div class="ov-product-main product-details-ui">
                          <h6 class="ov-product-title">
                            <?= isset($val->product_title) ? htmlspecialchars($val->product_title) : (isset($val->product_name) ? htmlspecialchars($val->product_name) : 'N/A') ?>
                          </h6>
                          
                          <?php if (isset($val->is_variation) && $val->is_variation == 1 && isset($val->variation_name) && $val->variation_name != '' && empty($val->class_name) && empty($val->size_name)): ?>
                            <div class="ov-meta-chips"><span class="ov-meta-chip"><?= htmlspecialchars($val->variation_name) ?></span></div>
                          <?php endif; ?>
                          
                          <div class="ov-meta-chips">
                            <?php if (!empty($val->class_name)): ?>
                              <span class="ov-meta-chip">
                                <i class="fa fa-graduation-cap"></i> Class: <strong><?= htmlspecialchars($val->class_name) ?></strong>
                              </span>
                            <?php endif; ?>
                            
                            <?php if (!empty($val->size_name)): ?>
                              <span class="ov-meta-chip">
                                <i class="fa fa-arrows-alt"></i> Size: <strong><?= htmlspecialchars($val->size_name) ?></strong>
                              </span>
                            <?php endif; ?>
                            
                            <?php if (((isset($product_type) && $product_type == 'uniform') || (isset($val->is_variation) && $val->is_variation == 1)) && !empty($val->hsn)): ?>
                              <span class="ov-meta-chip">
                                <i class="fa fa-tag"></i> HSN: <strong><?= htmlspecialchars($val->hsn) ?></strong>
                              </span>
                            <?php endif; ?>
                          </div>
                          
                          <?php if (!empty($val->school_name)): ?>
                            <div class="ov-school-line">
                              <i class="fa fa-university"></i> <?= htmlspecialchars($val->school_name) ?>
                            </div>
                          <?php endif; ?>
                        </div>
                      </td>
                      <td class="text-center ov-sku-cell"><?= isset($val->product_sku) ? htmlspecialchars($val->product_sku) : '-' ?>
                      </td>
                      <td class="text-center ov-qty-cell"><span class="ov-qty-pill"><?= isset($val->product_qty) ? $val->product_qty : '1' ?></span></td>
                      <td class="text-end ov-price-cell">
                        <?= $currency_code . ' ' . number_format(isset($val->product_price) ? $val->product_price : 0, 2) ?>
                          <?php
                          $row_total = isset($val->total_price) && $val->total_price > 0 
                            ? (float) $val->total_price 
                          : (isset($val->product_price) ? (float) $val->product_price * (isset($val->product_qty) ? (int) $val->product_qty : 1) : 0);
                        $row_gst_pct = isset($val->product_gst) ? (float)$val->product_gst : 0;
                        $row_gst_amt = isset($val->total_gst_amt) ? (float)$val->total_gst_amt : order_view_extract_incl_gst($row_total, $row_gst_pct);
                          ?>
                        <br><small class="text-muted">Incl. GST<?php if ($row_gst_pct > 0): ?> (<?= number_format($row_gst_pct, 0) ?>% · <?= $currency_code . ' ' . number_format($row_gst_amt, 2) ?>)<?php endif; ?></small>
                        <?php if (isset($val->product_qty) && (int) $val->product_qty > 1): ?>
                          <br><small class="text-muted">(<?= $currency_code . ' ' . number_format($row_total, 2) ?> total)</small>
                        <?php endif; ?>
                      </td>
                    </tr>
                    <?php
                }
                ?>
              </tbody>
            </table>
          </div>
          <?php endif; ?>

          <!-- Order Summary Footer -->
          <?php
            $ov_delivery = isset($order_data[0]->delivery_charge) ? (float) $order_data[0]->delivery_charge : 0;
            $ov_discount = isset($order_data[0]->discount_amt) ? (float) $order_data[0]->discount_amt : 0;
            $ov_wallet = isset($order_data[0]->wallet_amount) ? (float) $order_data[0]->wallet_amount : 0;
            $ov_taxable = max(0, (float) $_total_price - (float) $_total_tax);
            $ov_cgst = $_total_tax > 0 ? round(((float) $_total_tax) / 2, 2) : 0;
            $ov_sgst = $_total_tax > 0 ? round(((float) $_total_tax) - $ov_cgst, 2) : 0;
            $calculated_total = (float) $_total_price + $ov_delivery - $ov_discount - $ov_wallet;
            $final_total = isset($order_data[0]->payable_amt) && $order_data[0]->payable_amt > 0
              ? (float) $order_data[0]->payable_amt
              : $calculated_total;
          ?>
          <div class="card-footer ov-totals-footer">
            <div class="ov-totals-table-wrap">
            <table class="ov-totals-table">
              <thead>
                <tr>
                  <th>Particulars</th>
                  <th class="text-end">Amount</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="ov-totals-label">
                    Items Subtotal
                    <small>Inclusive of GST · <?= (int) $_total_qty ?> item<?= ((int) $_total_qty === 1) ? '' : 's' ?></small>
                  </td>
                  <td class="ov-totals-value"><?= $currency_code . ' ' . number_format($_total_price, 2) ?></td>
                </tr>
                <?php if ($_total_tax > 0): ?>
                  <tr class="is-muted">
                    <td class="ov-totals-label">
                      Taxable Value
                      <small>Items value excluding GST</small>
                    </td>
                    <td class="ov-totals-value"><?= $currency_code . ' ' . number_format($ov_taxable, 2) ?></td>
                  </tr>
                  <tr class="is-muted">
                    <td class="ov-totals-label">
                      CGST
                      <small>Included in item prices</small>
                    </td>
                    <td class="ov-totals-value"><?= $currency_code . ' ' . number_format($ov_cgst, 2) ?></td>
                  </tr>
                  <tr class="is-muted">
                    <td class="ov-totals-label">
                      SGST
                      <small>Included in item prices</small>
                    </td>
                    <td class="ov-totals-value"><?= $currency_code . ' ' . number_format($ov_sgst, 2) ?></td>
                  </tr>
                  <tr>
                    <td class="ov-totals-label">
                      Total GST
                      <small>Already included in items subtotal</small>
                    </td>
                    <td class="ov-totals-value"><?= $currency_code . ' ' . number_format($_total_tax, 2) ?></td>
                  </tr>
                <?php endif; ?>
                <?php if ($ov_discount > 0): ?>
                  <tr class="is-deduct">
                    <td class="ov-totals-label">
                      Coupon Discount
                      <?php if (!empty($order_data[0]->coupon_code)): ?>
                        <small>Code: <?= htmlspecialchars($order_data[0]->coupon_code) ?></small>
                      <?php endif; ?>
                    </td>
                    <td class="ov-totals-value">- <?= $currency_code . ' ' . number_format($ov_discount, 2) ?></td>
                  </tr>
                <?php endif; ?>
                <tr class="<?= $ov_delivery > 0 ? 'is-add' : '' ?>">
                  <td class="ov-totals-label">Delivery Charge</td>
                  <td class="ov-totals-value">
                    <?= $ov_delivery > 0
                      ? '+ ' . $currency_code . ' ' . number_format($ov_delivery, 2)
                      : 'Free' ?>
                  </td>
                </tr>
                <?php if ($ov_wallet > 0): ?>
                  <tr class="is-deduct">
                    <td class="ov-totals-label">Wallet Used</td>
                    <td class="ov-totals-value">- <?= $currency_code . ' ' . number_format($ov_wallet, 2) ?></td>
                  </tr>
                <?php endif; ?>
                <tr class="is-grand">
                  <td class="ov-totals-label">Grand Total / Payable</td>
                  <td class="ov-totals-value"><?= $currency_code . ' ' . number_format($final_total, 2) ?></td>
                </tr>
              </tbody>
            </table>
              </div>
              </div>
            </div>
                </div>

    </div>

    <!-- RIGHT PANEL (30%) - Sticky -->
    <div class="col-lg-4 sticky-sidebar">

      <!-- ORDER ACTIONS CARD -->
      <div class="card ov-actions-card">
        <div class="card-header ov-card-header">
          <i class="fa fa-bolt"></i> Order Actions
        </div>
        <div class="card-body">
          <?php if ($order_data[0]->payment_status != 'success'): ?>
          <?php
            $view_order_source = isset($order_data[0]->source) ? strtolower(trim((string)$order_data[0]->source)) : '';
            $view_pay_status = strtolower(trim((string)$order_data[0]->payment_status));
            $view_pay_method = isset($order_data[0]->payment_method) ? strtolower(trim((string)$order_data[0]->payment_method)) : '';
            $is_pos_pending = ($view_order_source === 'pos') && (
              $view_pay_status === 'pending' || $view_pay_status === 'failed' || $view_pay_status === 'unpaid'
              || $view_pay_method === 'pending'
            );
            $is_pay_later_method = in_array($view_pay_method, array('pay_later', 'payment_at_school', 'payment_at_scho'), true);
            ?>
            <?php if ($is_pay_later_method): ?>
            <div class="ov-alert-pending is-pay-later">
              <strong><i class="fa fa-clock me-1"></i> Pay Later &mdash; Payment Pending</strong>
              Collect payment and mark it as paid to proceed with order processing.
            </div>
            <?php else: ?>
            <div class="ov-alert-pending">
              <strong><i class="fa fa-exclamation-triangle me-1"></i> Payment Pending/Failed</strong>
              This order cannot be processed until payment is marked as success.
            </div>
            <?php endif; ?>
            <?php $ov_is_pickup_flow = in_array($view_delivery_mode, array('store', 'stall', 'school'), true); ?>
            <?php if ($ov_is_pickup_flow || $is_pos_pending || (!empty($ov_pos_books_enabled) && !empty($ov_is_books_order))): ?>
            <div class="d-grid mt-3">
              <a class="btn btn-success btn-lg ov-action-cta" href="<?php echo base_url('pos-books?collect=' . rawurlencode((string)$order_data[0]->order_unique_id)); ?>">
                <i class="fa fa-cash-register me-2"></i> Mark Payment in POS
              </a>
            </div>
            <?php else: ?>
            <div class="d-grid mt-3">
              <button class="btn btn-success btn-lg ov-action-cta btn-mark-success-detail" data-id="<?php echo $order_data[0]->order_unique_id; ?>">
                <i class="fa fa-check me-2"></i> Mark Payment as Success
              </button>
            </div>
            <?php endif; ?>
          <?php elseif (in_array($view_delivery_mode, array('store', 'stall', 'school'), true)): ?>
            <?php if ((string)$current_status === '5'): ?>
              <div class="ov-alert-pending">
                <strong><i class="fa fa-times-circle me-1"></i> Order Cancelled</strong>
                <?php echo !empty($order_data[0]->is_refund) ? 'This order has been cancelled and refunded.' : 'This order has been cancelled.'; ?>
              </div>
            <?php elseif ((string)$current_status === '4'): ?>
              <div class="ov-status-panel is-done">
                <span class="ov-status-icon"><i class="fa fa-check"></i></span>
                <div class="ov-status-copy">
                  <strong>Order delivered</strong>
                  <span>
                    <?php if (!empty($order_data[0]->delivery_date)): ?>
                      <?= date('D, M d, Y · h:i A', strtotime($order_data[0]->delivery_date)) ?>
                    <?php else: ?>
                      Delivery completed
                    <?php endif; ?>
                  </span>
                </div>
              </div>
              <div class="d-grid mt-2">
                <a href="<?php echo base_url('orders/download_invoice/' . rawurlencode((string)$order_data[0]->order_unique_id) . '?print=1'); ?>"
                  class="btn btn-outline-primary btn-lg ov-action-cta" target="_blank">
                  <i class="fa fa-print me-2"></i> Print Invoice
                </a>
              </div>
            <?php else: ?>
              <?php
              $pickup_action_hint = 'Mark delivered once handed over to customer';
              if ($view_delivery_mode === 'store') {
                $pickup_action_hint = 'Collect at Store · Mark delivered once customer collects the order';
              } elseif ($view_delivery_mode === 'stall') {
                $pickup_action_hint = 'Collect at Stall · Mark delivered once handed over at stall';
              } elseif ($view_delivery_mode === 'school') {
                $pickup_action_hint = 'Deliver at School · Mark delivered once handed over at school';
              }
              ?>
              <div class="ov-status-panel is-info">
                <span class="ov-status-icon"><i class="fa fa-box-open"></i></span>
                <div class="ov-status-copy">
                  <strong>Paid &amp; Pending Delivery</strong>
                  <span><?= htmlspecialchars($pickup_action_hint) ?></span>
                </div>
              </div>
              <div class="d-grid gap-2">
                <button type="button" class="btn btn-success btn-lg ov-action-cta"
                  onclick="moveToDelivered('<?= $order_data[0]->order_unique_id ?>', this)">
                  <i class="fa fa-check-circle me-2"></i> Mark Delivered
                </button>
                <a href="<?php echo base_url('orders/download_invoice/' . rawurlencode((string)$order_data[0]->order_unique_id) . '?print=1'); ?>"
                  class="btn btn-outline-primary btn-lg ov-action-cta" target="_blank">
                  <i class="fa fa-print me-2"></i> Print Invoice
                </a>
              </div>
            <?php endif; ?>
          <?php else: ?>


            <!-- Status 1 & 2: Pending / Processing - Shipper selection & Self Delivery flow (exclude 6 - Ready for Shipment) -->
            <?php if ($current_status == '1' || $current_status == 1 || $current_status == '2' || $current_status == 2): ?>
              <?php if (empty($courier)): ?>
                <!-- Shipper Selection -->
                <div class="mb-1">
                  <div class="ov-shipper-intro">
                    <strong>Select shipping method</strong>
                    <span>Assign a shipper to deliver this order</span>
                  </div>

                  <div class="ov-shipper-grid">
                    <button type="button" class="btn btn-outline-primary"
                      onclick="selectShipper('<?= $order_data[0]->id ?>', 'manual', this)">
                        <i class="fa fa-truck"></i> Self Delivery
                      </button>
                    <span class="ov-shipper-or">OR</span>
                    <button type="button" class="btn btn-outline-info" data-bs-toggle="modal"
                      data-bs-target="#thirdPartyShippingModal">
                        <i class="fa fa-shipping-fast"></i> 3rd Party
                      </button>
                  </div>
                </div>
                <?php
              elseif ($courier == 'manual'): ?>
                <!-- Self Delivery - Flow: 1) Generate Label, 2) Select Courier, 3) Ready to Ship -->
                <div class="ov-status-panel is-info">
                  <span class="ov-status-icon"><i class="fa fa-truck"></i></span>
                  <div class="ov-status-copy">
                    <strong>Self Delivery</strong>
                    <span>Selected for this order</span>
                  </div>
                </div>
                <?php if (!$has_shipping_label && ($current_status == '2' || $current_status == 2)): ?>
                  <!-- Step 1: Generate shipping label first -->
                  <div class="d-grid">
                    <a href="<?php echo base_url('orders/generate_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                      class="btn btn-primary btn-lg ov-action-cta" id="generateLabelBtn" onclick="showGenerateLoading(this); return true;">
                      <span id="generateLabelText">
                        <i class="fa fa-file-pdf me-2"></i> Generate Shipping Label
                      </span>
                      <span id="generateLabelSpinner" style="display: none;">
                        <i class="fa fa-spinner fa-spin me-2"></i> Generating...
                      </span>
                    </a>
                  </div>
                  <?php
                elseif (!$has_courier_selected): ?>
                  <!-- Step 2: After label generated, select courier -->
                  <div class="ov-action-note">
                    <i class="fa fa-check-circle"></i> Shipping label generated
                  </div>
                  <div class="ov-action-grid">
                      <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                      class="btn btn-outline-info btn-lg" target="_blank">
                      <i class="fa fa-download me-1"></i> Download Label
                    </a>
                    <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal"
                      data-bs-target="#selectCourierModal">
                      <i class="fa fa-truck me-1"></i> Select Courier
                      </button>
                  </div>
                  <?php
                else: ?>
                  <!-- Step 3: Label + Courier selected - Ready to Ship or Out for Delivery -->
                  <div class="ov-status-panel is-warn">
                    <span class="ov-status-icon"><i class="fa fa-truck"></i></span>
                    <div class="ov-status-copy">
                      <strong><?= htmlspecialchars(isset($courier_info['courier_name']) ? $courier_info['courier_name'] : 'Courier selected') ?></strong>
                      <span>
                        <?php if (!empty($awb_no)): ?>AWB: <?= htmlspecialchars($awb_no) ?><?php else: ?>Ready for next step<?php endif; ?>
                        · <a href="#" data-bs-toggle="modal" data-bs-target="#selectCourierModal">Edit</a>
                      </span>
                  </div>
                  </div>
                  <div class="ov-action-grid">
                      <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                      class="btn btn-outline-info btn-lg" target="_blank">
                      <i class="fa fa-download me-1"></i> Download
                    </a>
                    <button type="button" class="btn btn-warning btn-lg"
                      onclick="markReadyToShip('<?= $order_data[0]->order_unique_id ?>', this)">
                      <i class="fa fa-check-square-o me-1"></i> Ready to Ship
                      </button>
                    </div>
                    <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id . '?regenerate=1'); ?>"
                    class="ov-action-link" target="_blank" title="Regenerate Label">
                    <i class="fa fa-sync-alt"></i> Regenerate Label
                    </a>
                  <?php
                endif; ?>
                <?php
              elseif ($courier == '3rd_party' || $courier == 'shiprocket'): ?>
                <!-- 3rd Party - Show provider info -->
                <?php
                $third_party_provider = isset($order_data[0]->third_party_provider) ? $order_data[0]->third_party_provider : 'shiprocket';
                $provider_label = ucfirst($third_party_provider);
                if ($provider_label == 'Bigship')
                  $provider_label = 'Big Ship';
                ?>
                <div class="ov-status-panel is-info">
                  <span class="ov-status-icon"><i class="fa fa-shipping-fast"></i></span>
                  <div class="ov-status-copy">
                      <strong>3rd Party Shipping</strong>
                    <span>
                      <?= htmlspecialchars($provider_label) ?>
                      <?php if (!empty($order_data[0]->awb_no)): ?>
                        · AWB <?= htmlspecialchars($order_data[0]->awb_no) ?>
                      <?php endif; ?>
                    </span>
                    <?php if (!empty($order_data[0]->pkg_length_cm) || !empty($order_data[0]->pkg_weight_kg)): ?>
                      <span>
                        L <?= htmlspecialchars($order_data[0]->pkg_length_cm ?? '-') ?> ×
                        B <?= htmlspecialchars($order_data[0]->pkg_breadth_cm ?? '-') ?> ×
                        H <?= htmlspecialchars($order_data[0]->pkg_height_cm ?? '-') ?> cm ·
                        W <?= htmlspecialchars($order_data[0]->pkg_weight_kg ?? '-') ?> kg
                      </span>
                    <?php endif; ?>
                  </div>
                </div>
                <?php if ($has_shipping_label): ?>
                  <div class="ov-action-grid">
                    <button type="button" class="btn btn-warning btn-lg"
                      onclick="markReadyToShip('<?= $order_data[0]->order_unique_id ?>', this)">
                      <i class="fa fa-check-square-o me-1"></i> Ready to Ship
                      </button>
                      <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                      class="btn btn-outline-info btn-lg" target="_blank">
                      <i class="fa fa-download me-1"></i> Download
                      </a>
                    </div>
                    <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id . '?regenerate=1'); ?>"
                    class="ov-action-link" target="_blank" title="Regenerate Label">
                    <i class="fa fa-sync-alt"></i> Regenerate Label
                    </a>
                <?php else: ?>
                  <div class="d-grid">
                    <a href="<?php echo base_url('orders/generate_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                      class="btn btn-primary btn-lg ov-action-cta" id="generateLabelBtn" onclick="showGenerateLoading(this); return true;">
                      <span id="generateLabelText">
                        <i class="fa fa-file-pdf me-2"></i> Generate Shipping Label
                      </span>
                      <span id="generateLabelSpinner" style="display: none;">
                        <i class="fa fa-spinner fa-spin me-2"></i> Generating...
                      </span>
                    </a>
                  </div>
                <?php endif; ?>
                <?php
              endif; ?>
              <?php
            endif; ?>

            <!-- Status 6: Ready for Shipment - Warehouse marked ready, show Out for Delivery button -->
            <?php if ($current_status == '6' || $current_status == 6): ?>
              <div class="ov-status-panel is-warn">
                <span class="ov-status-icon"><i class="fa fa-box"></i></span>
                <div class="ov-status-copy">
                  <strong>Ready for shipment</strong>
                  <span>Mark out for delivery when the courier picks up</span>
                </div>
              </div>
              <?php if ($has_shipping_label): ?>
                <div class="ov-action-grid">
                  <button type="button" class="btn btn-success btn-lg ov-action-cta"
                    onclick="moveToOutForDelivery('<?= $order_data[0]->order_unique_id ?>', this)">
                    <i class="fa fa-truck me-1"></i> Out for Delivery
                    </button>
                    <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                    class="btn btn-outline-info btn-lg" target="_blank">
                    <i class="fa fa-download me-1"></i> Download Label
                    </a>
                  </div>
                  <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id . '?regenerate=1'); ?>"
                  class="ov-action-link" target="_blank" title="Regenerate Label">
                  <i class="fa fa-sync-alt"></i> Regenerate Label
                  </a>
                <?php
              else: ?>
                <div class="d-grid">
                  <button type="button" class="btn btn-success btn-lg ov-action-cta"
                    onclick="moveToOutForDelivery('<?= $order_data[0]->order_unique_id ?>', this)">
                    <i class="fa fa-truck me-2"></i> Out for Delivery
                  </button>
                </div>
                <?php
              endif; ?>
              <div class="d-grid mt-2">
                <button type="button" class="btn btn-outline-warning"
                  onclick="unmarkReadyToShip('<?= $order_data[0]->order_unique_id ?>', this)">
                  <i class="fa fa-undo me-1"></i> Unmark Ready
                  </button>
              </div>
              <?php
            endif; ?>

            <!-- Status 3: Out for Delivery - Show Delivered button + Move back to Processing -->
            <?php if ($current_status == '3' || $current_status == 3): ?>
              <div class="ov-status-panel is-info">
                <span class="ov-status-icon"><i class="fa fa-shipping-fast"></i></span>
                <div class="ov-status-copy">
                  <strong>Out for delivery</strong>
                  <span>Confirm once the customer receives the order</span>
                </div>
              </div>
              <?php if ($has_shipping_label): ?>
                <div class="ov-action-grid">
                  <button type="button" class="btn btn-success btn-lg ov-action-cta"
                    onclick="moveToDelivered('<?= $order_data[0]->order_unique_id ?>', this)">
                    <i class="fa fa-check-circle me-1"></i> Delivered
                    </button>
                    <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                    class="btn btn-outline-info btn-lg" target="_blank">
                    <i class="fa fa-download me-1"></i> Download
                    </a>
                </div>
                <?php
              else: ?>
                <div class="d-grid">
                  <button type="button" class="btn btn-success btn-lg ov-action-cta"
                    onclick="moveToDelivered('<?= $order_data[0]->order_unique_id ?>', this)">
                    <i class="fa fa-check-circle me-2"></i> Mark as Delivered
                  </button>
                </div>
                <?php
              endif; ?>
              <?php
            endif; ?>

            <!-- Status 4: Delivered - Show info only -->
            <?php if ($current_status == '4' || $current_status == 4): ?>
              <div class="ov-status-panel is-done">
                <span class="ov-status-icon"><i class="fa fa-check"></i></span>
                <div class="ov-status-copy">
                  <strong>Order delivered</strong>
                  <span>
                <?php if (!empty($order_data[0]->delivery_date)): ?>
                      <?= date('D, M d, Y · h:i A', strtotime($order_data[0]->delivery_date)) ?>
                    <?php else: ?>
                      Delivery completed
                    <?php endif; ?>
                  </span>
                </div>
              </div>
              <?php if ($has_shipping_label): ?>
                <div class="d-grid">
                  <a href="<?php echo base_url('orders/download_shipping_label/' . $order_data[0]->order_unique_id); ?>"
                    class="btn btn-outline-info btn-lg" target="_blank">
                    <i class="fa fa-download me-2"></i> Download Label
                  </a>
                </div>
                <?php
              endif; ?>
              <?php
            endif; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- CUSTOMER & STUDENT CARD -->
      <?php
        $ov_stu_name = '';
        $ov_stu_meta = array();
        if (!empty($uniform_student_details) && is_array($uniform_student_details)) {
          $_st0 = $uniform_student_details[0];
          $_fn = trim((string) ($_st0->f_name ?? ''));
          $_mn = trim((string) ($_st0->m_name ?? ''));
          $_sn = trim((string) ($_st0->s_name ?? ($_st0->l_name ?? '')));
          $ov_stu_name = trim(implode(' ', array_filter(array($_fn, $_mn, $_sn), function($v) { return $v !== ''; })));
          if (!empty($_st0->grade)) $ov_stu_meta[] = 'Grade: ' . trim((string) $_st0->grade);
          if (!empty($_st0->roll_number)) $ov_stu_meta[] = 'Roll: ' . trim((string) $_st0->roll_number);
          if (!empty($_st0->dob)) $ov_stu_meta[] = 'DOB: ' . trim((string) $_st0->dob);
        } elseif (!empty($items_arr) && is_array($items_arr)) {
          $_it0 = $items_arr[0];
          $_fn = !empty($_it0->f_name) ? trim((string) $_it0->f_name) : (!empty($bookset_info->f_name) ? trim((string) $bookset_info->f_name) : '');
          $_mn = !empty($_it0->m_name) ? trim((string) $_it0->m_name) : (!empty($bookset_info->m_name) ? trim((string) $bookset_info->m_name) : '');
          $_sn = !empty($_it0->s_name) ? trim((string) $_it0->s_name) : (!empty($_it0->l_name) ? trim((string) $_it0->l_name) : (!empty($bookset_info->s_name) ? trim((string) $bookset_info->s_name) : ''));
          if ($_sn === '' && !empty($_it0->bookset_packages_json)) {
            $_bpj = json_decode((string) $_it0->bookset_packages_json, true);
            if (is_array($_bpj)) {
              if (!empty($_bpj['s_name'])) $_sn = trim((string) $_bpj['s_name']);
              elseif (!empty($_bpj['l_name'])) $_sn = trim((string) $_bpj['l_name']);
              elseif (!empty($_bpj['last_name'])) $_sn = trim((string) $_bpj['last_name']);
            }
          }
          $ov_stu_name = trim(implode(' ', array_filter(array($_fn, $_mn, $_sn), function($v) { return $v !== ''; })));
          if (!empty($_it0->roll_number)) $ov_stu_meta[] = 'Roll: ' . trim((string) $_it0->roll_number);
          elseif (!empty($_it0->roll_no)) $ov_stu_meta[] = 'Roll: ' . trim((string) $_it0->roll_no);
          if (!empty($_it0->dob)) $ov_stu_meta[] = 'DOB: ' . trim((string) $_it0->dob);
        }
        $ov_has_student = ($ov_stu_name !== '' || !empty($ov_stu_meta));
      ?>
      <div class="card">
        <div class="card-header ov-card-header">
          <i class="fa fa-user"></i> <?= $ov_has_student ? 'Customer & Student' : 'Customer' ?>
        </div>
        <div class="card-body py-2 px-3">
          <div class="ov-kv-list">
            <div class="ov-kv-row">
              <span class="ov-kv-label">Customer</span>
              <span class="ov-kv-val"><?= htmlspecialchars($ov_customer_name) ?></span>
            </div>
            <?php if (!empty($ov_customer_phone)): ?>
            <div class="ov-kv-row">
              <span class="ov-kv-label">Phone</span>
              <span class="ov-kv-val"><a href="tel:<?= htmlspecialchars($ov_customer_phone) ?>" class="text-decoration-none"><?= htmlspecialchars($ov_customer_phone) ?></a></span>
            </div>
            <?php endif; ?>
            <?php
              $ov_customer_email = !empty($order_data[0]->user_email) ? trim((string) $order_data[0]->user_email) : (!empty($order_data[0]->email) ? trim((string) $order_data[0]->email) : '');
            ?>
            <?php if ($ov_customer_email !== ''): ?>
            <div class="ov-kv-row">
              <span class="ov-kv-label">Email</span>
              <span class="ov-kv-val"><a href="mailto:<?= htmlspecialchars($ov_customer_email) ?>" class="text-decoration-none"><?= htmlspecialchars($ov_customer_email) ?></a></span>
            </div>
            <?php endif; ?>
            <?php if ($ov_has_student): ?>
              <?php if ($ov_stu_name !== ''): ?>
              <div class="ov-kv-row">
                <span class="ov-kv-label">Student</span>
                <span class="ov-kv-val"><?= htmlspecialchars($ov_stu_name) ?></span>
              </div>
              <?php endif; ?>
              <?php if (!empty($ov_stu_meta)): ?>
              <div class="ov-kv-row">
                <span class="ov-kv-label">Details</span>
                <span class="ov-kv-val"><?= htmlspecialchars(implode(' · ', $ov_stu_meta)) ?></span>
              </div>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- PAYMENT ROW -->
      <?php
        $payment_total = $_total_price + (isset($order_data[0]->delivery_charge) ? (float) $order_data[0]->delivery_charge : 0);
        $payment_total -= (isset($order_data[0]->discount_amt) ? (float) $order_data[0]->discount_amt : 0);
        $payment_total -= (isset($order_data[0]->wallet_amount) ? (float) $order_data[0]->wallet_amount : 0);
        $final_payment = isset($order_data[0]->payable_amt) && $order_data[0]->payable_amt > 0
          ? (float) $order_data[0]->payable_amt
          : $payment_total;

        $ov_pay_st_raw = strtolower(trim((string) ($order_data[0]->payment_status ?? '')));
        $ov_pay_is_paid = in_array($ov_pay_st_raw, array('success', 'paid', 'captured'), true);
        $ov_pay_is_failed = in_array($ov_pay_st_raw, array('failed', 'failure', 'cancelled', 'canceled'), true);
        if ($ov_pay_is_paid) {
          $ov_pay_badge_cls = 'bg-success';
          $ov_pay_badge_txt = 'Paid';
        } elseif ($ov_pay_is_failed) {
          $ov_pay_badge_cls = 'bg-danger';
          $ov_pay_badge_txt = 'Failed';
        } else {
          $ov_pay_badge_cls = 'bg-warning text-dark';
          $ov_pay_badge_txt = 'Payment Pending';
        }
        $ov_pay_method_raw = strtolower(trim((string) ($order_data[0]->payment_method ?? '')));
        $ov_is_online_pay = in_array($ov_pay_method_raw, array('razorpay', 'cashfree', 'online', 'upi', 'card', 'netbanking', 'wallet', 'payu', 'stripe', 'phonepe'), true)
          || !empty($order_data[0]->payment_id)
          || !empty($order_data[0]->razorpay_order_id)
          || !empty($order_data[0]->txn_id);
      ?>
      <div class="card">
        <div class="card-header ov-card-header d-flex align-items-center justify-content-between">
          <span><i class="fa fa-credit-card"></i> Payment</span>
          <span class="badge <?= $ov_pay_badge_cls ?>" style="font-size: 0.7rem;"><?= $ov_pay_badge_txt ?></span>
        </div>
        <div class="card-body py-2 px-3">
          <div class="ov-kv-list">
            <div class="ov-kv-row">
              <span class="ov-kv-label">Amount</span>
              <span class="ov-kv-val is-amt"><?= $currency_code . ' ' . number_format($final_payment, 2) ?></span>
            </div>
            <div class="ov-kv-row">
              <span class="ov-kv-label">Method</span>
              <span class="ov-kv-val"><?= htmlspecialchars($payment_method_display) ?></span>
            </div>
            <?php if (!$ov_pay_is_paid): ?>
            <div class="ov-kv-row">
              <span class="ov-kv-label">Status</span>
              <span class="ov-kv-val text-warning-emphasis"><?= $ov_pay_is_failed ? 'Payment Failed' : 'Pending Collection' ?></span>
            </div>
            <?php endif; ?>
            <?php if ($ov_is_online_pay): ?>
              <?php if (!empty($order_data[0]->payment_id)): ?>
              <div class="ov-kv-row">
                <span class="ov-kv-label">Payment ID</span>
                <span class="ov-kv-val"><code><?= htmlspecialchars($order_data[0]->payment_id) ?></code></span>
              </div>
              <?php endif; ?>
              <?php if (!empty($order_data[0]->razorpay_order_id)): ?>
              <div class="ov-kv-row">
                <span class="ov-kv-label">Gateway Order</span>
                <span class="ov-kv-val"><code><?= htmlspecialchars($order_data[0]->razorpay_order_id) ?></code></span>
              </div>
              <?php endif; ?>
              <?php if (!empty($order_data[0]->txn_id)): ?>
              <div class="ov-kv-row">
                <span class="ov-kv-label">Transaction ID</span>
                <span class="ov-kv-val"><code><?= htmlspecialchars($order_data[0]->txn_id) ?></code></span>
              </div>
              <?php endif; ?>
            <?php endif; ?>
            <?php if (!empty($order_data[0]->invoice_no)): ?>
            <div class="ov-kv-row">
              <span class="ov-kv-label">Invoice</span>
              <span class="ov-kv-val"><?= htmlspecialchars($order_data[0]->invoice_no) ?></span>
            </div>
            <?php endif; ?>
            <?php
              // Refund summary (for both cancelled refunds and edit-order partial refunds)
              $ov_ref_amt = isset($order_data[0]->refund_amt) ? (float) $order_data[0]->refund_amt : 0.0;
              $ov_ref_done = !empty($order_data[0]->is_refund);
              $ov_ref_by = '';
              $ov_ref_at = !empty($order_data[0]->refunded_at) ? (string) $order_data[0]->refunded_at : '';
              $ov_pr_decoded = !empty($order_data[0]->payment_response) ? json_decode((string) $order_data[0]->payment_response, true) : null;
              if (is_array($ov_pr_decoded) && !empty($ov_pr_decoded['refunded_by'])) {
                $ov_ref_by = trim((string) $ov_pr_decoded['refunded_by']);
              }
              if ($ov_ref_at === '' && is_array($ov_pr_decoded) && !empty($ov_pr_decoded['recorded_at']) && $ov_ref_amt > 0) {
                $ov_ref_at = (string) $ov_pr_decoded['recorded_at'];
              }

              // Build Payment History from pos_activity & order_status
              $ov_pay_history = array();
              if (!empty($pos_activity) && is_array($pos_activity)) {
                foreach ($pos_activity as $_pa) {
                  $_meta = array();
                  if (!empty($_pa->meta_json)) {
                    $_dm = json_decode((string) $_pa->meta_json, true);
                    if (is_array($_dm)) $_meta = $_dm;
                  }
                  $_ev = strtolower(trim((string) (isset($_pa->event_type) ? $_pa->event_type : '')));
                  $_who = !empty($_pa->actor_name) ? trim((string) $_pa->actor_name) : (!empty($_meta['actor_name']) ? trim((string) $_meta['actor_name']) : '');
                  $_when = !empty($_pa->created_at) ? (string) $_pa->created_at : '';
                  $_amt = isset($_meta['amount_received']) ? (float) $_meta['amount_received'] : 0.0;
                  $_pm = !empty($_meta['payment_method']) ? strtoupper((string) $_meta['payment_method']) : '';
                  $_pa_ref = isset($_meta['refund_amt']) ? (float) $_meta['refund_amt'] : 0.0;
                  $_pa_ref_done = !empty($_meta['is_refund']) || !empty($_meta['mark_refunded']);

                  if ($_pa_ref > 0 && $ov_ref_by === '' && $_who !== '') {
                    $ov_ref_by = $_who;
                  }
                  if ($_pa_ref > 0 && $ov_ref_at === '' && $_when !== '') {
                    $ov_ref_at = $_when;
                  }

                  if ($_amt > 0) {
                    $lbl = (strpos($_ev, 'edit') !== false) ? 'Extra Payment Collected' : ((strpos($_ev, 'collect') !== false || strpos($_ev, 'mark') !== false) ? 'Payment Collected' : 'Payment Received');
                    $ov_pay_history[] = array(
                      'label' => $lbl,
                      'amount' => $_amt,
                      'is_refund' => false,
                      'method' => $_pm,
                      'who' => $_who,
                      'when' => $_when,
                    );
                  }
                  if ($_pa_ref > 0) {
                    $ov_pay_history[] = array(
                      'label' => $_pa_ref_done ? 'Refunded' : 'Refund Pending',
                      'amount' => $_pa_ref,
                      'is_refund' => true,
                      'method' => '',
                      'who' => $_who,
                      'when' => $_when,
                    );
                  }
                }
              }
              if ($ov_ref_by === '' && !empty($timeline_items) && is_array($timeline_items)) {
                foreach ($timeline_items as $_ti) {
                  $_t_notes = isset($_ti['notes']) ? (string) $_ti['notes'] : '';
                  $_t_st = isset($_ti['status']) ? (string) $_ti['status'] : '';
                  if (stripos($_t_notes, 'refund') !== false || stripos($_t_st, 'refund') !== false) {
                    if (!empty($_ti['who'])) {
                      $ov_ref_by = trim((string) $_ti['who']);
                      break;
                    } elseif (preg_match('/by\s+([^·\n(]+)/i', $_t_notes, $_rm_who)) {
                      $ov_ref_by = trim($_rm_who[1]);
                      break;
                    }
                  }
                }
              }

              // If no initial payment entry was in pos_activity (e.g. storefront / online / marked earlier), prepend Initial Payment
              $ov_has_positive_pay = false;
              foreach ($ov_pay_history as $_ph_chk) {
                if (empty($_ph_chk['is_refund']) && $_ph_chk['amount'] > 0) {
                  $ov_has_positive_pay = true;
                  break;
                }
              }
              if (!$ov_has_positive_pay && ($ov_pay_is_paid || $ov_ref_amt > 0)) {
                $ov_init_amt = 0.0;
                if (is_array($ov_pr_decoded) && !empty($ov_pr_decoded['already_paid_before'])) {
                  $ov_init_amt = (float) $ov_pr_decoded['already_paid_before'];
                } elseif ($ov_ref_amt > 0) {
                  $ov_init_amt = $final_payment + $ov_ref_amt;
                } else {
                  $ov_init_amt = $final_payment;
                }
                if ($ov_init_amt > 0) {
                  array_unshift($ov_pay_history, array(
                    'label' => 'Initial Payment',
                    'amount' => $ov_init_amt,
                    'is_refund' => false,
                    'method' => $payment_method_display,
                    'who' => '',
                    'when' => !empty($order_data[0]->order_date) ? (string) $order_data[0]->order_date : '',
                  ));
                }
              }
              $ov_net_after_refund = $final_payment;
              if ($ov_ref_amt > 0 && is_array($ov_pr_decoded) && isset($ov_pr_decoded['new_payable'])) {
                $ov_net_after_refund = (float) $ov_pr_decoded['new_payable'];
              }
            ?>
            <?php if ($ov_ref_amt > 0 || $ov_ref_done): ?>
            <div class="ov-kv-row">
              <span class="ov-kv-label">Refund</span>
              <span class="ov-kv-val <?= $ov_ref_done ? 'text-success' : 'text-warning-emphasis' ?> fw-bold">
                -<?= $currency_code . ' ' . number_format($ov_ref_amt, 2) ?>
                <span class="badge <?= $ov_ref_done ? 'bg-success' : 'bg-warning text-dark' ?> ms-1" style="font-size:0.65rem;"><?= $ov_ref_done ? 'Refunded' : 'Pending' ?></span>
              </span>
            </div>
            <?php if ($ov_ref_by !== ''): ?>
            <div class="ov-kv-row">
              <span class="ov-kv-label">Refunded By</span>
              <span class="ov-kv-val"><?= htmlspecialchars($ov_ref_by) ?></span>
            </div>
            <?php endif; ?>
            <?php if ($ov_ref_at !== ''): ?>
            <div class="ov-kv-row">
              <span class="ov-kv-label">Refunded On</span>
              <span class="ov-kv-val"><?= htmlspecialchars(date('d M Y, h:i A', strtotime($ov_ref_at))) ?></span>
            </div>
            <?php endif; ?>
            <?php endif; ?>
          </div>
          <?php if (!empty($ov_pay_history)): ?>
            <div class="mt-2 pt-2" style="border-top: 1px dashed #e2e8f0;">
              <div class="text-muted fw-semibold mb-1" style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.03em;">Payment History</div>
              <ul class="list-unstyled mb-0" style="font-size:0.78rem;">
                <?php foreach ($ov_pay_history as $_ph): ?>
                  <li class="d-flex justify-content-between align-items-start gap-2 py-1" style="border-bottom:1px solid #f1f5f9;">
                    <div>
                      <div class="fw-semibold <?= $_ph['is_refund'] ? 'text-danger' : 'text-dark' ?>"><?= htmlspecialchars($_ph['label']) ?><?php if ($_ph['method'] !== ''): ?> <span class="text-muted fw-normal">· <?= htmlspecialchars($_ph['method']) ?></span><?php endif; ?></div>
                      <div class="text-muted" style="font-size:0.72rem;">
                        <?php if ($_ph['who'] !== ''): ?>By <?= htmlspecialchars($_ph['who']) ?><?php endif; ?>
                        <?php if ($_ph['who'] !== '' && $_ph['when'] !== ''): ?> · <?php endif; ?>
                        <?php if ($_ph['when'] !== ''): ?><?= htmlspecialchars(date('d M Y, h:i A', strtotime($_ph['when']))) ?><?php endif; ?>
                      </div>
                    </div>
                    <span class="fw-bold text-nowrap <?= $_ph['is_refund'] ? 'text-danger' : 'text-success' ?>">
                      <?= $_ph['is_refund'] ? '-' : '+' ?><?= $currency_code . ' ' . number_format($_ph['amount'], 2) ?>
                    </span>
                  </li>
                <?php endforeach; ?>
              </ul>
              <?php if ($ov_ref_amt > 0): ?>
                <div class="d-flex justify-content-between align-items-center pt-2 mt-1" style="border-top:1px dashed #cbd5e1;font-size:0.8rem;">
                  <span class="fw-bold text-dark">Final Amount After Refund</span>
                  <span class="fw-bold text-primary"><?= $currency_code . ' ' . number_format($ov_net_after_refund, 2) ?></span>
                </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <?php if (!empty($ov_is_paid_cancelled) && !empty($ov_is_refunded)): ?>
      <div class="ov-side-row" style="border-color: #bbf7d0; background: #f0fdf4;">
        <div class="ov-side-row-head d-flex align-items-center justify-content-between" style="color: #166534;">
          <span><i class="fa fa-undo"></i> Refund Details</span>
          <button type="button" class="btn btn-xs btn-outline-success py-0 px-2" style="font-size: 0.72rem;"
            data-bs-toggle="modal" data-bs-target="#markRefundModal">
            <i class="fa fa-pencil me-1"></i> Edit Note
          </button>
        </div>
        <div class="ov-side-metrics">
          <div class="ov-side-metric">
            <span class="label">Refund Amount</span>
            <span class="value text-success"><?= $currency_code . ' ' . number_format((float)($order_data[0]->refund_amt ?? 0), 2) ?></span>
          </div>
          <?php if (!empty($order_data[0]->refund_type)): ?>
          <div class="ov-side-metric">
            <span class="label">Refund Mode</span>
            <span class="value"><?= htmlspecialchars(ucfirst(str_replace('_', ' ', (string)$order_data[0]->refund_type))) ?></span>
          </div>
          <?php endif; ?>
          <?php if (!empty($order_data[0]->refund_txnid)): ?>
          <div class="ov-side-metric">
            <span class="label">Ref / UTR</span>
            <span class="value"><code><?= htmlspecialchars($order_data[0]->refund_txnid) ?></code></span>
          </div>
          <?php endif; ?>
          <?php if (!empty($order_data[0]->refunded_at)): ?>
          <div class="ov-side-metric">
            <span class="label">Refunded On</span>
            <span class="value"><?= htmlspecialchars(date('d M Y, h:i A', strtotime($order_data[0]->refunded_at))) ?></span>
          </div>
          <?php endif; ?>
          <?php if (!empty($order_data[0]->refund_note)): ?>
          <div class="ov-side-metric" style="grid-column: 1 / -1;">
            <span class="label">Note</span>
            <span class="value" style="font-weight: 500;"><?= nl2br(htmlspecialchars($order_data[0]->refund_note)) ?></span>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- PACKAGE ROW (Home delivery only) -->
      <?php
        $total_weight_gm = isset($order_data[0]->total_weight_gm) ? (float) $order_data[0]->total_weight_gm : 0;
        $total_weight_kg = $total_weight_gm > 0 ? $total_weight_gm / 1000 : 0;
      ?>
      <?php if ($view_delivery_mode === 'home'): ?>
      <div class="ov-side-row">
        <div class="ov-side-row-head"><i class="fa fa-weight"></i> Package</div>
        <div class="ov-side-metrics is-single">
          <div class="ov-side-metric">
            <span class="label">Weight</span>
            <span class="value">
              <?php if ($total_weight_gm > 0): ?>
                <?= number_format($total_weight_gm, 2) ?> gm
                <span class="sub">(<?= number_format($total_weight_kg, 2) ?> kg)</span>
              <?php else: ?>
                Not available
              <?php endif; ?>
            </span>
          </div>
        </div>
      </div>
      <?php endif; ?>

          <?php
            $ov_school_id_lookup = 0;
            if (!empty($bookset_info->school_id)) {
              $ov_school_id_lookup = (int) $bookset_info->school_id;
            } elseif (!empty($uniform_info->school_id)) {
              $ov_school_id_lookup = (int) $uniform_info->school_id;
            }
            $ov_school_row = null;
            if ($ov_school_id_lookup > 0 && isset($this) && isset($this->db) && $this->db->table_exists('erp_schools')) {
              $ov_school_row = $this->db->where('id', $ov_school_id_lookup)->get('erp_schools')->row();
            }
          ?>
          <?php if ($view_delivery_mode === 'store'): ?>
        <div class="ov-package-extra">
          <strong>Collect at Store</strong>
          <div class="ov-info-panel ov-info-panel--store mb-0">
                <i class="fa fa-store me-2 text-primary"></i>
                <?= nl2br(htmlspecialchars(!empty($store_address) ? $store_address : 'Store address not recorded')) ?>
                <?php if (!empty($store_pincode)): ?>
                  <div class="text-muted small mt-1">Pincode: <?= htmlspecialchars($store_pincode) ?></div>
                <?php endif; ?>
              </div>
            </div>
          <?php elseif ($view_delivery_mode === 'stall'): ?>
            <?php
              $ov_stall_note_txt = ($ov_school_row && !empty($ov_school_row->stall_note))
                ? trim((string) $ov_school_row->stall_note)
                : 'You have to pickup your order from the stall. Please keep your order confirmation ready when you visit.';
            ?>
        <div class="ov-package-extra">
          <strong>Collect at Stall</strong>
          <div class="ov-info-panel mb-0">
                <i class="fa fa-store me-2" style="color:#7c3aed;"></i>
                <strong>Note:-</strong> <?= nl2br(htmlspecialchars($ov_stall_note_txt)) ?>
              </div>
            </div>
          <?php elseif ($view_delivery_mode === 'school'): ?>
            <?php
              $ov_sch_name = '';
              if (!empty($uniform_info->display_name)) {
                $ov_sch_name = (string) $uniform_info->display_name;
              } elseif (!empty($bookset_info->school_name)) {
                $ov_sch_name = (string) $bookset_info->school_name;
              } elseif ($ov_school_row && !empty($ov_school_row->school_name)) {
                $ov_sch_name = (string) $ov_school_row->school_name;
              }
              $ov_sch_addr = '';
              if (!empty($uniform_info->address)) {
                $ov_sch_addr = (string) $uniform_info->address;
              } elseif ($ov_school_row && !empty($ov_school_row->address)) {
                $ov_sch_addr = (string) $ov_school_row->address;
              } elseif (!empty($address_arr[0]->address)) {
                $ov_sch_addr = (string) $address_arr[0]->address;
              }
            ?>
        <div class="ov-package-extra">
          <strong>Deliver at School</strong>
          <div class="ov-info-panel ov-info-panel--student mb-0">
            <?php if ($ov_sch_name !== ''): ?>
              <div><i class="fa fa-school me-1 text-danger"></i> <strong><?= htmlspecialchars($ov_sch_name) ?></strong></div>
            <?php endif; ?>
            <?php if ($ov_sch_addr !== ''): ?>
              <div class="text-muted small mt-1"><i class="fa fa-map-marker-alt me-1"></i> <?= nl2br(htmlspecialchars($ov_sch_addr)) ?></div>
            <?php elseif ($ov_sch_name === ''): ?>
              <div class="text-muted small">School address not recorded</div>
            <?php endif; ?>
          </div>
            </div>
          <?php else: ?>
            <?php
              $ov_home_addr = isset($address_arr[0]) ? $address_arr[0] : null;
              $ov_home_name = !empty($ov_home_addr->name) ? (string) $ov_home_addr->name : (string) ($order_data[0]->user_name ?? '');
              $ov_home_phone = !empty($ov_home_addr->mobile_no) ? (string) $ov_home_addr->mobile_no : (string) ($order_data[0]->user_phone ?? '');
              $ov_home_parts = array();
              if ($ov_home_addr) {
                if (!empty($ov_home_addr->address)) $ov_home_parts[] = trim((string) $ov_home_addr->address);
                if (!empty($ov_home_addr->landmark)) $ov_home_parts[] = trim((string) $ov_home_addr->landmark);
                $cs = array_filter(array(
                  !empty($ov_home_addr->city) ? trim((string) $ov_home_addr->city) : '',
                  !empty($ov_home_addr->state) ? trim((string) $ov_home_addr->state) : '',
                  !empty($ov_home_addr->pincode) ? trim((string) $ov_home_addr->pincode) : ''
                ));
                if (!empty($cs)) $ov_home_parts[] = implode(', ', $cs);
              }
            ?>
        <div class="ov-package-extra">
          <strong>Deliver at Home</strong>
          <div class="ov-info-panel mb-0">
            <?php if ($ov_home_name !== '' || $ov_home_phone !== ''): ?>
              <div class="mb-1">
                <strong><?= htmlspecialchars($ov_home_name) ?></strong>
                <?php if ($ov_home_phone !== ''): ?>
                  <span class="text-muted"> · <?= htmlspecialchars($ov_home_phone) ?></span>
                <?php endif; ?>
              </div>
            <?php endif; ?>
            <?php if (!empty($ov_home_parts)): ?>
              <div class="text-muted small"><i class="fa fa-map-marker-alt me-1"></i> <?= nl2br(htmlspecialchars(implode(', ', $ov_home_parts))) ?></div>
            <?php else: ?>
              <div class="text-muted small">Delivery address not recorded</div>
            <?php endif; ?>
          </div>
            </div>
          <?php endif; ?>

      <!-- UNSELECTED FROM BOOKSET CARD -->
      <?php
        $ov_all_unselected = array();
        if (!empty($ov_bs_removed_by_pkg) && is_array($ov_bs_removed_by_pkg)) {
          $pkg_name_map = array();
          if (!empty($ov_bs_packages) && is_array($ov_bs_packages)) {
            foreach ($ov_bs_packages as $_bp) {
              $pid = isset($_bp['package_id']) ? (int) $_bp['package_id'] : 0;
              if ($pid > 0 && !empty($_bp['package_name'])) {
                $pkg_name_map[$pid] = (string) $_bp['package_name'];
              }
            }
          }
          foreach ($ov_bs_removed_by_pkg as $_pid => $_rlist) {
            if (!is_array($_rlist)) continue;
            $from_pkg = isset($pkg_name_map[(int) $_pid]) ? $pkg_name_map[(int) $_pid] : '';
            foreach ($_rlist as $_rm) {
              $rn = !empty($_rm['display_name']) ? (string) $_rm['display_name'] : (!empty($_rm['product_name']) ? (string) $_rm['product_name'] : '');
              if ($rn !== '') {
                $ov_all_unselected[] = array('name' => $rn, 'pkg' => $from_pkg);
              }
            }
          }
        }
        $ov_unselected_note = '';
        $ov_note_sources = array();
        if (!empty($order_data[0]->remark)) {
          $ov_note_sources[] = (string) $order_data[0]->remark;
        }
        if (!empty($order_data[0]->payment_response)) {
          $_pr_arr = json_decode((string) $order_data[0]->payment_response, true);
          if (is_array($_pr_arr) && !empty($_pr_arr['notes'])) {
            $ov_note_sources[] = (string) $_pr_arr['notes'];
          }
        }
        if (!empty($pos_activity) && is_array($pos_activity)) {
          foreach ($pos_activity as $_pa_n) {
            if (!empty($_pa_n->meta_json)) {
              $_pm_n = json_decode((string) $_pa_n->meta_json, true);
              if (is_array($_pm_n) && !empty($_pm_n['notes'])) {
                $ov_note_sources[] = (string) $_pm_n['notes'];
              }
            }
          }
        }
        foreach ($ov_note_sources as $_nsrc) {
          if (preg_match('/Unselected note:\s*([^|·\n]+)/i', $_nsrc, $_unm)) {
            $ov_unselected_note = trim($_unm[1]);
            break;
          }
        }
      ?>
      <?php if (!empty($ov_all_unselected) || $ov_unselected_note !== ''): ?>
        <div class="card mb-3">
          <div class="card-header ov-card-header" style="background:#fff7ed;color:#9a3412;border-bottom:1px solid #fed7aa;">
            <i class="fa fa-minus-circle me-1"></i> Unselected from Bookset
          </div>
          <div class="card-body py-2 px-3">
            <?php if (!empty($ov_all_unselected)): ?>
              <ul class="list-unstyled mb-0" style="font-size:0.82rem;">
                <?php foreach ($ov_all_unselected as $_ui): ?>
                  <li class="py-1" style="border-bottom:1px dashed #fed7aa;">
                    <span class="fw-semibold" style="color:#9a3412;"><?= htmlspecialchars($_ui['name']) ?></span>
                    <?php if ($_ui['pkg'] !== ''): ?>
                      <span class="text-muted" style="font-size:0.75rem;"> (from <?= htmlspecialchars($_ui['pkg']) ?>)</span>
                    <?php endif; ?>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
            <?php if ($ov_unselected_note !== ''): ?>
              <div class="mt-2 pt-2" style="border-top:1px solid #fed7aa;font-size:0.8rem;color:#7c2d12;">
                <strong>Note:</strong> <?= htmlspecialchars($ov_unselected_note) ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>

      <!-- DELIVER LATER FROM BOOKSET CARD -->
      <?php
        $ov_deliver_later_products = isset($deliver_later_products) && is_array($deliver_later_products) ? $deliver_later_products : array();
        $ov_deliver_later_note = '';
        if (!empty($ov_note_sources) && is_array($ov_note_sources)) {
          foreach ($ov_note_sources as $_nsrc_dl) {
            if (preg_match('/Deliver later note:\s*([^|·\n]+)/i', $_nsrc_dl, $_dlm)) {
              $ov_deliver_later_note = trim($_dlm[1]);
              break;
            }
          }
        }
        $ov_dl_pending = 0;
        foreach ($ov_deliver_later_products as $_dlc) {
          if (empty($_dlc['is_delivered'])) $ov_dl_pending++;
        }
      ?>
      <?php if (!empty($ov_deliver_later_products) || $ov_deliver_later_note !== ''): ?>
        <div class="card mb-3">
          <div class="card-header ov-card-header" style="background:#eff6ff;color:#1d4ed8;border-bottom:1px solid #bfdbfe;">
            <i class="fa fa-clock me-1"></i> Deliver Later
            <?php if ($ov_dl_pending > 0): ?>
              <span class="badge bg-warning text-dark ms-1"><?= (int) $ov_dl_pending ?> pending</span>
            <?php else: ?>
              <span class="badge bg-success ms-1">All handed over</span>
            <?php endif; ?>
          </div>
          <div class="card-body py-2 px-3">
            <?php if (!empty($ov_deliver_later_products)): ?>
              <ul class="list-unstyled mb-0" style="font-size:0.82rem;">
                <?php foreach ($ov_deliver_later_products as $_dli):
                  $_done = !empty($_dli['is_delivered']);
                ?>
                  <li class="py-2 dl-item-row d-flex align-items-start justify-content-between gap-2"
                      style="border-bottom:1px dashed #bfdbfe;"
                      data-order-id="<?= (int) $_dli['order_id'] ?>"
                      data-item-key="<?= htmlspecialchars((string) $_dli['item_key']) ?>"
                      data-product-name="<?= htmlspecialchars(isset($_dli['product_name']) ? $_dli['product_name'] : '') ?>"
                      data-need="<?= (int) (isset($_dli['quantity']) ? $_dli['quantity'] : 1) ?>"
                      data-stock-key="<?= htmlspecialchars(isset($_dli['stock_key']) ? (string) $_dli['stock_key'] : '') ?>">
                    <div class="flex-grow-1">
                      <div class="fw-semibold dl-product-name" style="color:#1e3a8a;"><?= htmlspecialchars(isset($_dli['product_name']) ? $_dli['product_name'] : '') ?></div>
                      <?php if (!empty($_dli['package_name'])): ?>
                        <div class="text-muted" style="font-size:0.75rem;">from <?= htmlspecialchars($_dli['package_name']) ?> · Qty <?= (int) $_dli['quantity'] ?></div>
                      <?php endif; ?>
                      <?php if (!empty($_dli['note'])): ?>
                        <div class="mt-1" style="font-size:0.78rem;color:#1e3a8a;"><strong>Note:</strong> <?= htmlspecialchars((string) $_dli['note']) ?></div>
                      <?php endif; ?>
                      <div class="mt-1 dl-status">
                        <?php if ($_done): ?>
                          <span class="badge bg-success">Delivered</span>
                        <?php else: ?>
                          <span class="badge bg-warning text-dark">Pending</span>
                        <?php endif; ?>
                      </div>
                      <div class="small text-muted mt-1 dl-meta">
                        <?php if ($_done): ?>
                          <?= htmlspecialchars(!empty($_dli['delivered_by']) ? $_dli['delivered_by'] : '—') ?>
                          · <?= !empty($_dli['delivered_at']) ? htmlspecialchars(date('d M Y H:i', strtotime($_dli['delivered_at']))) : '—' ?>
                        <?php else: ?>
                          Pending handover
                        <?php endif; ?>
                      </div>
                    </div>
                    <div class="dl-action text-nowrap">
                      <?php if (!$_done): ?>
                        <button type="button" class="btn btn-sm btn-primary btn-dl-mark-delivered">Mark Delivered</button>
                      <?php else: ?>
                        <button type="button" class="btn btn-sm btn-outline-secondary btn-dl-unmark-delivered">Undo</button>
                      <?php endif; ?>
                    </div>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
            <?php if ($ov_deliver_later_note !== ''): ?>
              <div class="mt-2 pt-2" style="border-top:1px solid #bfdbfe;font-size:0.8rem;color:#1e3a8a;">
                <strong>Note:</strong> <?= htmlspecialchars($ov_deliver_later_note) ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
        <script>
          window.ovStockWarehouses = <?= json_encode(array_map(function ($w) {
            return array('id' => (int) $w['id'], 'name' => (string) $w['name']);
          }, !empty($ov_stock_warehouses) ? $ov_stock_warehouses : array())); ?>;
          window.ovStockByWhKey = <?= json_encode(!empty($ov_stock_by_wh_key) ? $ov_stock_by_wh_key : new stdClass()); ?>;
          window.ovSelectedStockWhId = <?= (int) (!empty($ov_selected_stock_wh_id) ? $ov_selected_stock_wh_id : 0) ?>;
        </script>
        <?php $this->load->view('vendor/orders/_deliver_later_confirm', array(
          'ov_stock_warehouses' => !empty($ov_stock_warehouses) ? $ov_stock_warehouses : array(),
          'ov_selected_stock_wh_id' => !empty($ov_selected_stock_wh_id) ? $ov_selected_stock_wh_id : 0,
          'ov_stock_by_wh_key' => !empty($ov_stock_by_wh_key) ? $ov_stock_by_wh_key : array(),
        )); ?>
      <?php endif; ?>

<!-- Mark Delivered · warehouse + stock preview -->
<div class="modal fade" id="ovMarkDeliveredModal" tabindex="-1" aria-labelledby="ovMarkDeliveredModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ovMarkDeliveredModalLabel">
          <i class="fa fa-check-circle text-success me-1"></i> Mark Delivered
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="mb-3 text-muted">Confirm handover and choose which warehouse stock will be deducted from.</p>
        <label class="form-label fw-semibold" for="ovDeliverWhSelect">
          <i class="fa fa-warehouse me-1"></i> Warehouse
        </label>
        <select id="ovDeliverWhSelect" class="form-select mb-3"></select>
        <div class="table-responsive border rounded">
          <table class="table table-sm mb-0 align-middle" style="font-size:0.85rem;">
            <thead class="table-light">
              <tr>
                <th>Product</th>
                <th class="text-center" style="width:80px;">Need</th>
                <th class="text-center" style="width:110px;">In stock</th>
              </tr>
            </thead>
            <tbody id="ovDeliverWhStockBody"></tbody>
          </table>
        </div>
        <p class="small text-muted mb-0 mt-2">Changing warehouse updates the stock preview above. Deduction uses this warehouse when you confirm.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-success" id="ovDeliverWhConfirmBtn">
          <i class="fa fa-check me-1"></i> Confirm Mark Delivered
        </button>
      </div>
    </div>
  </div>
</div>

      <!-- SOURCE INFO CARD -->
      <?php if (isset($order_data[0]->source) && $order_data[0]->source == 'app'): ?>
        <div class="card">
          <div class="card-header ov-card-header">
            <i class="fa fa-mobile"></i> App Source Details
          </div>
          <div class="card-body">
            <div class="d-flex flex-column gap-2">
              <div>
                <span class="badge bg-primary text-white">Source: Mobile App</span>
              </div>
              <?php if (!empty($agent_name)): ?>
                <div>
                  <i class="fa fa-user-circle me-1 text-muted"></i>
                  <strong>Agent:</strong> <?= htmlspecialchars($agent_name) ?>
                </div>
              <?php endif; ?>
              <?php if (!empty($app_school_name)): ?>
                <div>
                  <i class="fa fa-school me-1 text-muted"></i>
                  <strong>School:</strong> <?= htmlspecialchars($app_school_name) ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <?php if (!empty($children_data)): ?>
        <!-- CHILDREN DETAILS CARD -->
        <div class="card">
          <div class="card-header ov-card-header">
            <i class="fa fa-child"></i> Children Details
          </div>
          <div class="card-body p-0">
            <?php foreach ($children_data as $i => $child): ?>
              <div class="d-flex align-items-center px-3 py-2 <?= $i > 0 ? 'border-top' : '' ?>">
                <div class="me-3 ov-child-avatar text-center">
                  <small class="fw-bold text-primary"><?= $i + 1 ?></small>
                </div>
                <div>
                  <div class="fw-bold text-dark">
                    <?= htmlspecialchars(isset($child['name']) ? $child['name'] : (isset($child['childName']) ? $child['childName'] : '—')) ?>
                  </div>
                  <?php if (!empty($child['grade'])): ?>
                    <div class="text-muted small"><i
                        class="fa fa-graduation-cap me-1"></i><?= htmlspecialchars($child['grade']) ?></div>
                    <?php
                  endif; ?>
                </div>
              </div>
              <?php
            endforeach; ?>
          </div>
        </div>
        <?php
      endif; ?>

      </div>

        </div>
</div>

<!-- Order Timeline Modal -->
<div class="modal fade" id="orderTimelineModal" tabindex="-1" aria-labelledby="orderTimelineModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="orderTimelineModalLabel">Order Timeline</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php
        $this->load->view('vendor/orders/timeline_partial', array(
          'order_no' => !empty($order_data[0]->order_unique_id) ? $order_data[0]->order_unique_id : '',
          'order_data' => isset($order_data) ? $order_data : array(),
          'timeline_items' => isset($timeline_items) && is_array($timeline_items) ? $timeline_items : array()
        ));
        ?>
      </div>
    </div>
  </div>
</div>
<!-- 3rd Party Shipping Modal -->
<div class="modal fade" id="thirdPartyShippingModal" tabindex="-1" aria-labelledby="thirdPartyShippingModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">

      <!-- Header -->
      <div class="modal-header">
        <h5 class="modal-title" id="thirdPartyShippingModalLabel">
          3rd Party Shipping
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Body -->
      <div class="modal-body">

        <!-- Provider Selection -->
        <div class="mb-4">
          <label class="form-label fw-bold">Select 3rd Party Provider</label>
          <div id="thirdPartyProvidersContainer" class="d-flex gap-2 flex-wrap">
            <span class="text-muted">Loading providers...</span>
          </div>
          <input type="hidden" id="thirdPartyProvider">
        </div>

        <!-- Pickup Address -->
        <div class="mb-4" id="pickupAddressSection" style="display:none;">
          <label class="form-label fw-bold">Pickup Address</label>
          <select id="pickupAddressSelect" class="form-select">
            <option value="">Select Pickup Address</option>
          </select>
        </div>

        <!-- Package Dimensions -->
        <div class="mb-3">
          <label class="form-label fw-bold">Package Dimensions</label>
          <div class="row g-2">
            <div class="col-6 col-md-3">
              <label class="form-label small text-muted">Length (cm)</label>
              <input type="number" id="pkgLength" class="form-control" min="0" step="0.01" placeholder="0" value="<?= !empty($order_data[0]->pkg_length_cm) && (float)$order_data[0]->pkg_length_cm > 0 ? (float)$order_data[0]->pkg_length_cm : 42 ?>">
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small text-muted">Breadth (cm)</label>
              <input type="number" id="pkgBreadth" class="form-control" min="0" step="0.01" placeholder="0" value="<?= !empty($order_data[0]->pkg_breadth_cm) && (float)$order_data[0]->pkg_breadth_cm > 0 ? (float)$order_data[0]->pkg_breadth_cm : 30 ?>">
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small text-muted">Height (cm)</label>
              <input type="number" id="pkgHeight" class="form-control" min="0" step="0.01" placeholder="0" value="<?= !empty($order_data[0]->pkg_height_cm) && (float)$order_data[0]->pkg_height_cm > 0 ? (float)$order_data[0]->pkg_height_cm : 17 ?>">
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small text-muted">Weight (kg)</label>
              <input type="number" id="pkgWeight" class="form-control" min="0" step="0.01" placeholder="0" value="<?= !empty($order_data[0]->pkg_weight_kg) && (float)$order_data[0]->pkg_weight_kg > 0 ? (float)$order_data[0]->pkg_weight_kg : (!empty($order_data[0]->total_weight_gm) && (float)$order_data[0]->total_weight_gm > 0 ? round((float)$order_data[0]->total_weight_gm / 1000, 2) : 5) ?>">
            </div>
          </div>
        </div>


        <div class="mb-3" id="velocityScheduleSection" style="display:none;">
          <label class="form-label fw-bold">Pickup Schedule (Velocity Only)</label>
          <div class="row g-2">
            <div class="col-md-4">
              <input type="date" id="scheduleDate" class="form-control">
            </div>
            <div class="col-md-4">
              <input type="time" id="fromTime" class="form-control">
            </div>
            <div class="col-md-4">
              <input type="time" id="toTime" class="form-control">
            </div>
          </div>
        </div>


      </div>

      <!-- Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          Cancel
        </button>



        <button type="button" class="btn btn-primary" id="saveThirdPartyBtn" disabled
          onclick="saveThirdPartyShipping()">
          <span id="saveBtnText">
            <i class="fa fa-save me-1"></i> Save & Continue
          </span>
          <span id="saveBtnLoader" style="display:none;">
            <i class="fa fa-spinner fa-spin me-1"></i> Processing...
          </span>
        </button>

      </div>

    </div>
  </div>
</div>
<!-- Select Courier & AWB Modal (Self Delivery) -->
<div class="modal fade" id="selectCourierModal" tabindex="-1" aria-labelledby="selectCourierModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="selectCourierModalLabel">Select Courier</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="courierStep1" class="courier-step">
          <p class="text-muted mb-3">Select the courier for this order:</p>
          <div id="courierListContainer" class="list-group">
            <div id="courierListLoading" class="text-center py-4">
              <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span>
              </div>
              <p class="mt-2 text-muted">Loading couriers...</p>
            </div>
            <div id="courierListEmpty" class="alert alert-warning" style="display: none;">No couriers found. Please add
              couriers in <a href="<?php echo base_url('couriers'); ?>">Couriers</a> first.</div>
          </div>
        </div>
        <div id="courierStep2" class="courier-step mt-3" style="display: none;">
          <hr>
          <p class="text-muted mb-2">AWB / Tracking Number <small class="text-muted">(optional - leave blank to
              skip)</small>:</p>
          <input type="text" id="awbNumberInput" class="form-control form-control-lg" placeholder="e.g. 123456789012"
            maxlength="50">
          <input type="hidden" id="selectedCourierId" value="">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="saveCourierAwbBtn" onclick="saveCourierAndAwb()" disabled>
          <i class="fa fa-save me-1"></i> Save & Continue
        </button>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript for Order Actions -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  // Function to show loading spinner for generate label button
  function showGenerateLoading(btn) {
    var btnElement = $(btn);
    var textSpan = $('#generateLabelText');
    var spinnerSpan = $('#generateLabelSpinner');

    // Disable button and show loading
    btnElement.prop('disabled', true).addClass('disabled');
    textSpan.hide();
    spinnerSpan.show();

    // The page will redirect, so the loading will be visible until redirect
    // If redirect fails, we can add a timeout to re-enable (optional)
    setTimeout(function () {
      // Re-enable after 30 seconds if still on page (fallback)
      btnElement.prop('disabled', false).removeClass('disabled');
      textSpan.show();
      spinnerSpan.hide();
    }, 30000);
  }

  // Function to show loading spinner for regenerate label button
  function showRegenerateLoading(btn) {
    var btnElement = $(btn);
    var textSpan = $('#regenerateLabelText');
    var spinnerSpan = $('#regenerateLabelSpinner');

    // Disable button and show loading
    btnElement.prop('disabled', true).addClass('disabled');
    textSpan.hide();
    spinnerSpan.show();

    // The page will redirect, so the loading will be visible until redirect
    // If redirect fails, we can add a timeout to re-enable (optional)
    setTimeout(function () {
      // Re-enable after 30 seconds if still on page (fallback)
      btnElement.prop('disabled', false).removeClass('disabled');
      textSpan.show();
      spinnerSpan.hide();
    }, 30000);
  }
  /*
  function moveToProcessing(orderUniqueId, btnElement) {
    // Disable button and show loading state
    var $btn = $(btnElement);
    var originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');

    $.ajax({
      url: '<?php echo base_url("orders/move_to_processing_single"); ?>',
  type: 'POST',
    data: {
    order_unique_id: orderUniqueId
  },
  dataType: 'json',
    success: function(response) {
      if (response.status == '200') {
        location.reload();
      } else {
        alert(response.message || 'Error updating order status');
        $btn.prop('disabled', false).html(originalText);
      }
    },
  error: function() {
    alert('Error updating order status. Please try again.');
    $btn.prop('disabled', false).html(originalText);
  }
    });
  }*/

  function selectShipper(orderId, courierType, btnElement) {

    Swal.fire({
      title: 'Are you sure?',
      text: "You want to assign this courier?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, assign it!'
    }).then((result) => {

      if (result.isConfirmed) {

        var $btn = $(btnElement);
        var originalText = $btn.html();
        $btn.prop('disabled', true)
          .html('<i class="fa fa-spinner fa-spin"></i> Processing...');

        $.ajax({
          url: '<?php echo base_url("orders/bulk_set_shipper"); ?>',
          type: 'POST',
          data: {
            order_ids: [orderId],
            courier: courierType,
            <?php echo $this->security->get_csrf_token_name(); ?>: '<?php echo $this->security->get_csrf_hash(); ?>'
          },
          dataType: 'json',
          success: function (response) {
            if (response.status == '200') {

              Swal.fire({
                icon: 'success',
                title: 'Assigned!',
                text: 'Courier assigned successfully.',
                timer: 1500,
                showConfirmButton: false
              }).then(() => {
                location.reload();
              });

            } else {
              Swal.fire('Error', response.message || 'Error setting shipper', 'error');
              $btn.prop('disabled', false).html(originalText);
            }
          },
          error: function (xhr) {
            let msg = 'Error setting shipper. Please try again.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
              msg = xhr.responseJSON.message;
            }

            Swal.fire('Error', msg, 'error');
            $btn.prop('disabled', false).html(originalText);
          }
        });

      }

    });
  }

  function revertDeliveredSingle(orderUniqueId, btnElement) {
    if (!confirm('Undo Delivered and move order ' + orderUniqueId + ' back to Paid & Pending Delivery?')) return;
    var $btn = $(btnElement);
    var originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Reverting...');
    $.ajax({
      url: '<?php echo base_url("orders/revert_delivered_single"); ?>',
      type: 'POST',
      data: { order_unique_id: orderUniqueId },
      dataType: 'json',
      success: function (response) {
        if (response && String(response.status) === '200') {
          location.reload();
        } else {
          alert((response && response.message) ? response.message : 'Failed to revert delivery status');
          $btn.prop('disabled', false).html(originalText);
        }
      },
      error: function () {
        alert('Error reverting delivery status. Please try again.');
        $btn.prop('disabled', false).html(originalText);
      }
    });
  }

  function revertPaymentSingle(orderUniqueId, btnElement) {
    if (!confirm('Undo Payment and move order ' + orderUniqueId + ' back to Payment Pending?')) return;
    var $btn = $(btnElement);
    var originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Reverting...');
    $.ajax({
      url: '<?php echo base_url("orders/revert_payment_single"); ?>',
      type: 'POST',
      data: { order_unique_id: orderUniqueId },
      dataType: 'json',
      success: function (response) {
        if (response && String(response.status) === '200') {
          location.reload();
        } else {
          alert((response && response.message) ? response.message : 'Failed to revert payment status');
          $btn.prop('disabled', false).html(originalText);
        }
      },
      error: function () {
        alert('Error reverting payment status. Please try again.');
        $btn.prop('disabled', false).html(originalText);
      }
    });
  }

  function moveToOutForDelivery(orderUniqueId, btnElement) {
    // Disable button and show loading state
    var $btn = $(btnElement);
    var originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');

    $.ajax({
      url: '<?php echo base_url("orders/move_to_out_for_delivery_single"); ?>',
      type: 'POST',
      data: {
        order_unique_id: orderUniqueId,
        warehouse_id: ($('#ovStockWarehouseSelect').length ? ($('#ovStockWarehouseSelect').val() || 0) : 0)
      },
      dataType: 'json',
      success: function (response) {
        if (response.status == '200') {
          location.reload();
        } else {
          alert(response.message || 'Error updating order status');
          $btn.prop('disabled', false).html(originalText);
        }
      },
      error: function () {
        alert('Error updating order status. Please try again.');
        $btn.prop('disabled', false).html(originalText);
      }
    });
  }

  function collectOrderStockLines() {
    var lines = [];
    var seen = {};
    document.querySelectorAll('.ov-bs-stock-badge[data-stock-key]').forEach(function (b) {
      var key = b.getAttribute('data-stock-key') || '';
      if (!key || seen[key]) return;
      seen[key] = true;
      var card = b.closest('.ov-bs-leaf-card') || b.closest('.ov-bs-leaf') || b.parentElement;
      var titleEl = card ? card.querySelector('.ov-bs-leaf-title') : null;
      var name = titleEl ? titleEl.textContent.trim() : key;
      var need = parseFloat(b.getAttribute('data-need') || '1') || 1;
      lines.push({ key: key, name: name, need: need });
    });
    return lines;
  }

  function stockQtyForWh(whId, key) {
    var map = window.ovStockByWhKey || {};
    var wh = map[whId] || map[String(whId)] || {};
    return parseFloat(wh[key] || 0) || 0;
  }

  function renderOvDeliverStockPreview() {
    var body = document.getElementById('ovDeliverWhStockBody');
    var sel = document.getElementById('ovDeliverWhSelect');
    if (!body || !sel) return;
    var whId = sel.value;
    var lines = window.__ovDeliverPendingLines || collectOrderStockLines();
    if (!lines.length) {
      body.innerHTML = '<tr><td colspan="3" class="text-muted text-center py-2">No tracked stock lines on this order.</td></tr>';
      return;
    }
    var html = '';
    lines.forEach(function (ln) {
      var have = stockQtyForWh(whId, ln.key);
      var ok = have >= ln.need;
      var warn = have > 0 && !ok;
      var color = ok ? '#047857' : (warn ? '#b45309' : '#b91c1c');
      var bg = ok ? '#ecfdf5' : (warn ? '#fffbeb' : '#fef2f2');
      html += '<tr>' +
        '<td>' + $('<div>').text(ln.name || ln.key).html() + '</td>' +
        '<td class="text-center fw-semibold">×' + ln.need + '</td>' +
        '<td class="text-center"><span style="display:inline-block;padding:2px 8px;border-radius:999px;font-weight:600;background:' + bg + ';color:' + color + ';">' +
          (Math.round(have * 100) / 100) +
        '</span></td></tr>';
    });
    body.innerHTML = html;
  }

  function openMarkDeliveredModal(orderUniqueId, btnElement) {
    var warehouses = window.ovStockWarehouses || [];
    var $btn = $(btnElement);
    window.__ovDeliverPending = { orderUniqueId: orderUniqueId, btn: $btn, original: $btn.html() };
    window.__ovDeliverPendingLines = collectOrderStockLines();

    if (!warehouses.length) {
      submitMarkDelivered(orderUniqueId, $btn, 0);
      return;
    }

    var sel = document.getElementById('ovDeliverWhSelect');
    var pageWh = document.getElementById('ovStockWarehouseSelect');
    var pref = (pageWh && pageWh.value) ? pageWh.value : String(window.ovSelectedStockWhId || warehouses[0].id);
    if (sel) {
      sel.innerHTML = '';
      warehouses.forEach(function (w) {
        var opt = document.createElement('option');
        opt.value = String(w.id);
        opt.textContent = w.name || ('Warehouse #' + w.id);
        if (String(w.id) === String(pref)) opt.selected = true;
        sel.appendChild(opt);
      });
      if (!sel.value) sel.value = String(warehouses[0].id);
    }
    renderOvDeliverStockPreview();
    var modalEl = document.getElementById('ovMarkDeliveredModal');
    if (modalEl && window.bootstrap && bootstrap.Modal) {
      bootstrap.Modal.getOrCreateInstance(modalEl).show();
    } else {
      var whId = sel ? (parseInt(sel.value || '0', 10) || 0) : 0;
      submitMarkDelivered(orderUniqueId, $btn, whId);
    }
  }

  function submitMarkDelivered(orderUniqueId, $btn, warehouseId) {
    var originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');
    $.ajax({
      url: '<?php echo base_url("orders/move_to_delivered_single"); ?>',
      type: 'POST',
      data: {
        order_unique_id: orderUniqueId,
        warehouse_id: warehouseId || 0
      },
      dataType: 'json',
      success: function (response) {
        if (response.status == '200') {
          location.reload();
        } else {
          alert(response.message || 'Error updating order status');
          $btn.prop('disabled', false).html(originalText);
        }
      },
      error: function () {
        alert('Error updating order status. Please try again.');
        $btn.prop('disabled', false).html(originalText);
      }
    });
  }

  function moveToDelivered(orderUniqueId, btnElement) {
    openMarkDeliveredModal(orderUniqueId, btnElement);
  }

  // 3rd Party Shipping Modal (single order reuses bulk_save_third_party_shipping)
  var orderIdForThirdParty = '<?= (int) ($order_data[0]->id ?? 0) ?>';
  var orderUniqueIdForThirdParty = '<?= addslashes($order_data[0]->order_unique_id ?? '') ?>';


  // Select Courier Modal - load couriers when modal opens
  var orderUniqueIdForCourier = '<?= $order_data[0]->order_unique_id ?>';
  var existingCourierId = '<?= isset($order_data[0]->erp_courier_id) && $order_data[0]->erp_courier_id ? (int) $order_data[0]->erp_courier_id : 0 ?>';
  var existingAwbNo = '<?= isset($order_data[0]->awb_no) ? addslashes(trim($order_data[0]->awb_no)) : "" ?>';
  $('#selectCourierModal').on('show.bs.modal', function () {
    $('#courierListLoading').show();
    $('#courierListEmpty').hide();
    $('#courierStep2').hide();
    $('#selectedCourierId').val('');
    $('#awbNumberInput').val(existingAwbNo);
    $('#saveCourierAwbBtn').prop('disabled', true);
    $('#courierListContainer .list-group-item-action').remove();

    $.get('<?php echo base_url("orders/get_order_couriers"); ?>', function (data) {
      $('#courierListLoading').hide();
      if (data.success && data.couriers && data.couriers.length > 0) {
        data.couriers.forEach(function (c) {
          var item = $('<a href="#" class="list-group-item list-group-item-action courier-item" data-id="' + c.id + '" data-name="' + (c.courier_name || '').replace(/"/g, '&quot;') + '">' + (c.courier_name || 'Courier #' + c.id) + '</a>');
          $('#courierListContainer').append(item);
        });
        if (existingCourierId > 0) {
          $('#selectedCourierId').val(existingCourierId);
          $('#courierListContainer .courier-item[data-id="' + existingCourierId + '"]').addClass('active');
          $('#courierStep2').show();
          $('#saveCourierAwbBtn').prop('disabled', false);
        }
        $('#courierListContainer .courier-item').on('click', function (e) {
          e.preventDefault();
          var id = $(this).data('id');
          $('#selectedCourierId').val(id);
          $('#courierListContainer .courier-item').removeClass('active');
          $(this).addClass('active');
          $('#courierStep2').show();
          $('#awbNumberInput').focus();
          $('#saveCourierAwbBtn').prop('disabled', false);
        });
      } else {
        $('#courierListEmpty').show();
      }
    }).fail(function () {
      $('#courierListLoading').hide();
      $('#courierListEmpty').text('Failed to load couriers.').show();
    });
  });

  function saveCourierAndAwb() {
    var courierId = $('#selectedCourierId').val();
    var awbNo = $('#awbNumberInput').val().trim();
    if (!courierId || courierId == '0') {
      alert('Please select a courier.');
      return;
    }
    var $btn = $('#saveCourierAwbBtn');
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Saving...');

    $.ajax({
      url: '<?php echo base_url("orders/save_order_courier_awb"); ?>',
      type: 'POST',
      data: {
        order_unique_id: orderUniqueIdForCourier,
        erp_courier_id: courierId,
        awb_no: awbNo,
        <?php echo $this->security->get_csrf_token_name(); ?>: '<?php echo $this->security->get_csrf_hash(); ?>'
      },
      dataType: 'json',
      success: function (response) {
        if (response.status == '200') {
          $('#selectCourierModal').modal('hide');
          location.reload();
        } else {
          alert(response.message || 'Failed to save.');
          $btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Save & Continue');
        }
      },
      error: function () {
        alert('Error saving. Please try again.');
        $btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Save & Continue');
      }
    });
  }

  function markReadyToShip(orderUniqueId, btnElement) {
    // Disable button and show loading state
    var $btn = $(btnElement);
    var originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');

    $.ajax({
      url: '<?php echo base_url("orders/mark_ready_to_ship"); ?>',
      type: 'POST',
      data: {
        order_unique_id: orderUniqueId
      },
      dataType: 'json',
      success: function (response) {
        if (response.status == '200') {
          location.reload();
        } else {
          alert(response.message || 'Error marking order ready to ship');
          $btn.prop('disabled', false).html(originalText);
        }
      },
      error: function () {
        alert('Error marking order ready to ship. Please try again.');
        $btn.prop('disabled', false).html(originalText);
      }
    });
  }

  function unmarkReadyToShip(orderUniqueId, btnElement) {
    // Disable button and show loading state
    var $btn = $(btnElement);
    var originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');

    $.ajax({
      url: '<?php echo base_url("orders/unmark_ready_to_ship"); ?>',
      type: 'POST',
      data: {
        order_unique_id: orderUniqueId
      },
      dataType: 'json',
      success: function (response) {
        if (response.status == '200') {
          location.reload();
        } else {
          alert(response.message || 'Error unmarking order ready to ship');
          $btn.prop('disabled', false).html(originalText);
        }
      },
      error: function () {
        alert('Error unmarking order ready to ship. Please try again.');
        $btn.prop('disabled', false).html(originalText);
      }
    });
  }

  function moveBackToProcessing(orderUniqueId, btnElement) {
    Swal.fire({
      title: 'Move back to Processing?',
      text: 'This will move the order back to Processing and reset all shipping details (label, courier, AWB, tracking). Continue?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, move back'
    }).then(function (result) {
      if (!result.isConfirmed) return;
      var $btn = $(btnElement);
      var originalText = $btn.html();
      $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');
      $.ajax({
        url: '<?php echo base_url("orders/move_back_to_processing_single"); ?>',
        type: 'POST',
        data: { order_unique_id: orderUniqueId },
        dataType: 'json',
        success: function (response) {
          if (response.status == '200') {
            Swal.fire({ title: 'Success', text: response.message || 'Order moved back to Processing.', icon: 'success' }).then(function () { location.reload(); });
          } else {
            Swal.fire({ title: 'Error', text: response.message || 'Error moving order back.', icon: 'error' });
            $btn.prop('disabled', false).html(originalText);
          }
        },
        error: function () {
          Swal.fire({ title: 'Error', text: 'Error moving order back. Please try again.', icon: 'error' });
          $btn.prop('disabled', false).html(originalText);
        }
      });
    });
  }

  function moveBackToPending(orderUniqueId, btnElement) {
    Swal.fire({
      title: 'Move back to New Order?',
      text: 'This will move the order back to New Order and reset all processing/shipping details (including 3rd party shipping). Continue?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, move back'
    }).then(function (result) {
      if (!result.isConfirmed) return;
      var $btn = $(btnElement);
      var originalText = $btn.html();
      $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');
      $.ajax({
        url: '<?php echo base_url("orders/move_back_to_pending_single"); ?>',
        type: 'POST',
        data: { order_unique_id: orderUniqueId },
        dataType: 'json',
        success: function (response) {
          if (response.status == '200') {
            Swal.fire({ title: 'Success', text: response.message || 'Order moved back to New Order.', icon: 'success' }).then(function () { location.reload(); });
          } else {
            Swal.fire({ title: 'Error', text: response.message || 'Error moving order back.', icon: 'error' });
            $btn.prop('disabled', false).html(originalText);
          }
        },
        error: function () {
          Swal.fire({ title: 'Error', text: 'Error moving order back. Please try again.', icon: 'error' });
          $btn.prop('disabled', false).html(originalText);
        }
      });
    });
  }
  function cancelOrder(orderUniqueId, btnElement) {
    Swal.fire({
      title: 'Cancel Order?',
      text: 'Please provide a reason / remark for cancelling this order:',
      input: 'textarea',
      inputPlaceholder: 'Enter cancellation remark...',
      inputAttributes: {
        'aria-label': 'Type your cancellation remark here',
        'rows': 3
      },
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Yes, Cancel Order',
      cancelButtonText: 'Keep Order',
      inputValidator: function (value) {
        if (!value || !value.trim()) {
          return 'Cancellation remark is required!';
        }
      }
    }).then(function (result) {
      if (!result.isConfirmed) return;
      var remark = (result.value || '').trim();
      if (!remark) return;

      var $btn = $(btnElement);
      var originalText = $btn.html();
      $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Cancelling...');
      $.ajax({
        url: '<?php echo base_url("orders/bulk_cancel_orders"); ?>',
        type: 'POST',
        data: { 
          order_ids: [<?= (int)$order_data[0]->id ?>],
          order_unique_id: orderUniqueId,
          remark: remark
        },
        dataType: 'json',
        success: function (response) {
          if (response.status == '200') {
            Swal.fire({ title: 'Cancelled!', text: response.message || 'Order has been cancelled successfully.', icon: 'success' }).then(function () { location.reload(); });
          } else {
            Swal.fire({ title: 'Error', text: response.message || 'Error cancelling order.', icon: 'error' });
            $btn.prop('disabled', false).html(originalText);
          }
        },
        error: function () {
          Swal.fire({ title: 'Error', text: 'Error cancelling order. Please try again.', icon: 'error' });
          $btn.prop('disabled', false).html(originalText);
        }
      });
    });
  }

</script>

<script>
  $('#thirdPartyShippingModal').on('show.bs.modal', function () {

    $('#thirdPartyProvider').val('');
    $('#pickupAddressSection').hide();
    $('#pickupAddressSelect').html('<option value="">Select Pickup Address</option>');
    $('#velocityScheduleSection').hide();
    $('#saveThirdPartyBtn').prop('disabled', true);
    $('#saveBtnText').show();
    $('#saveBtnLoader').hide();
    $('#thirdPartyProvidersContainer').html('<span class="text-muted">Loading providers...</span>');

    var defaultLength = '<?= !empty($order_data[0]->pkg_length_cm) && (float)$order_data[0]->pkg_length_cm > 0 ? (float)$order_data[0]->pkg_length_cm : 42 ?>';
    var defaultBreadth = '<?= !empty($order_data[0]->pkg_breadth_cm) && (float)$order_data[0]->pkg_breadth_cm > 0 ? (float)$order_data[0]->pkg_breadth_cm : 30 ?>';
    var defaultHeight = '<?= !empty($order_data[0]->pkg_height_cm) && (float)$order_data[0]->pkg_height_cm > 0 ? (float)$order_data[0]->pkg_height_cm : 17 ?>';
    var defaultWeight = '<?= !empty($order_data[0]->pkg_weight_kg) && (float)$order_data[0]->pkg_weight_kg > 0 ? (float)$order_data[0]->pkg_weight_kg : (!empty($order_data[0]->total_weight_gm) && (float)$order_data[0]->total_weight_gm > 0 ? round((float)$order_data[0]->total_weight_gm / 1000, 2) : 5) ?>';

    if (!$('#pkgLength').val() || parseFloat($('#pkgLength').val()) <= 0) {
      $('#pkgLength').val(defaultLength);
    }
    if (!$('#pkgBreadth').val() || parseFloat($('#pkgBreadth').val()) <= 0) {
      $('#pkgBreadth').val(defaultBreadth);
    }
    if (!$('#pkgHeight').val() || parseFloat($('#pkgHeight').val()) <= 0) {
      $('#pkgHeight').val(defaultHeight);
    }
    if (!$('#pkgWeight').val() || parseFloat($('#pkgWeight').val()) <= 0) {
      $('#pkgWeight').val(defaultWeight);
    }

    $.get('<?php echo base_url("vendor/orders/get_active_shipping_providers"); ?>', function (res) {

      if (res.success && res.providers.length > 0) {

        var html = '';

        res.providers.forEach(function (p) {
          html += `
            <button type="button"
                class="btn btn-outline-primary third-party-option"
                data-provider="${p.provider}">
              ${p.provider.charAt(0).toUpperCase() + p.provider.slice(1)}
            </button>`;
        });

        $('#thirdPartyProvidersContainer').html(html);

      } else {
        $('#thirdPartyProvidersContainer').html(
          '<span class="text-danger">No active providers found</span>'
        );
      }

    }, 'json');
  });


  // Provider Click
  $(document).on('click', '.third-party-option', function () {

    var provider = $(this).data('provider');

    $('.third-party-option').removeClass('active');
    $(this).addClass('active');

    $('#thirdPartyProvider').val(provider);

    loadPickupAddresses(provider);
    validateThirdPartyForm();
  });


  /* =========================================
    GLOBAL CSRF SETUP
  ========================================= */

  var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
  var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';


  /* =========================================
    SAVE THIRD PARTY SHIPPING (USING BULK ENDPOINT)
  ========================================= */
  function saveThirdPartyShipping() {

    var $btn = $('#saveThirdPartyBtn');
    if ($btn.prop('disabled')) return;

    var provider = $('#thirdPartyProvider').val();
    var pickup = $('#pickupAddressSelect').val();
    var length = parseFloat($('#pkgLength').val()) || 0;
    var breadth = parseFloat($('#pkgBreadth').val()) || 0;
    var height = parseFloat($('#pkgHeight').val()) || 0;
    var weight = parseFloat($('#pkgWeight').val()) || 0;
    var scheduleDate = $('#scheduleDate').val();
    var fromTime = $('#fromTime').val();
    var toTime = $('#toTime').val();

    if (!orderIdForThirdParty) {
      Swal.fire('Error', 'Invalid order ID.', 'warning');
      return;
    }

    if (!provider || !pickup) {
      Swal.fire('Error', 'Select provider & pickup address.', 'warning');
      return;
    }

    if (weight <= 0) {
      Swal.fire('Error', 'Enter valid weight.', 'warning');
      return;
    }

    if (length <= 0 || breadth <= 0 || height <= 0) {
      Swal.fire('Error', 'Package dimensions must be greater than 0.', 'warning');
      return;
    }

    if (provider.toLowerCase() === 'velocity') {
      if (!scheduleDate || !fromTime || !toTime) {
        Swal.fire('Error', 'Pickup schedule is required for Velocity.', 'warning');
        return;
      }

      let now = new Date();
      let selectedDate = new Date(scheduleDate + 'T' + fromTime);

      // Past date check
      if (selectedDate < now) {
        Swal.fire('Error', 'Pickup time cannot be in the past.', 'warning');
        return;
      }

      // Time comparison
      if (fromTime >= toTime) {
        Swal.fire('Error', 'From Time must be earlier than To Time.', 'warning');
        return;
      }

      // Optional: Minimum 30 minutes window
      let from = new Date(scheduleDate + 'T' + fromTime);
      let to = new Date(scheduleDate + 'T' + toTime);

      let diffMinutes = (to - from) / 60000;

      if (diffMinutes < 30) {
        Swal.fire('Error', 'Pickup window must be at least 30 minutes.', 'warning');
        return;
      }
    }

    var ajaxData = {
      order_ids: [orderIdForThirdParty],
      third_party_provider: provider,
      pickup_address_id: pickup,
      length: length,
      breadth: breadth,
      height: height,
      weight: weight
    };
    ajaxData[csrfName] = csrfHash;

    if (provider.toLowerCase() === 'velocity') {
      ajaxData.schedule_date = scheduleDate;
      ajaxData.from_Time = fromTime;
      ajaxData.to_Time = toTime;
    }

    $btn.prop('disabled', true);
    $('#saveBtnText').hide();
    $('#saveBtnLoader').show();

    $.ajax({
      url: '<?php echo base_url("orders/bulk_save_third_party_shipping"); ?>',
      type: 'POST',
      dataType: 'json',
      data: ajaxData
    })
      .done(function (res) {
        if (res.csrf && res.csrf.hash) {
          csrfHash = res.csrf.hash;
        }

        if (res.status === '200') {
          var failedData = res.data && typeof res.data === 'object' && Object.keys(res.data).length > 0;
          if (failedData) {
            $btn.prop('disabled', false);
            $('#saveBtnText').show();
            $('#saveBtnLoader').hide();

            var failedMsg = '';
            for (var ord in res.data) {
              failedMsg += res.data[ord] + '\n';
            }
            Swal.fire({
              title: 'Shipping allocation failed',
              html: '<p class="text-start mb-2">' + (res.message || 'Booking failed.') + '</p>' +
                    '<pre class="text-start small bg-light p-2 rounded mb-0" style="max-height: 200px; overflow: auto; white-space: pre-wrap;">' + failedMsg.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</pre>',
              icon: 'error',
              customClass: { confirmButton: 'btn btn-primary' },
              buttonsStyling: false
            });
          } else {
            Swal.fire({
              title: 'Success',
              text: res.message || '3rd party shipping saved.',
              icon: 'success',
              customClass: { confirmButton: 'btn btn-primary' },
              buttonsStyling: false
            }).then(() => location.reload());
          }
        } else {
          $btn.prop('disabled', false);
          $('#saveBtnText').show();
          $('#saveBtnLoader').hide();

          var errDetail = res.data && typeof res.data === 'object' && Object.keys(res.data).length > 0
            ? '<pre class="text-start small bg-light p-2 rounded mt-2" style="white-space: pre-wrap;">' + Object.keys(res.data).map(function(k){ return (Object.keys(res.data).length > 1 ? k + ': ' : '') + res.data[k]; }).join('\n').replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</pre>'
            : '';

          Swal.fire({
            title: 'Shipping allocation failed',
            html: '<p class="mb-0">' + (res.message || 'Could not assign shipping. Please try again.').replace(/\n/g, '<br>') + '</p>' + errDetail,
            icon: 'error',
            customClass: { confirmButton: 'btn btn-primary' },
            buttonsStyling: false
          });
        }
      })
      .fail(function () {
        $btn.prop('disabled', false);
        $('#saveBtnText').show();
        $('#saveBtnLoader').hide();
        Swal.fire({
          title: 'Request failed',
          text: 'Please check your connection and try again.',
          icon: 'error',
          customClass: { confirmButton: 'btn btn-primary' },
          buttonsStyling: false
        });
      });
  }


  function loadPickupAddresses(provider) {

    if (!provider) return;

    if (provider.toLowerCase() === 'velocity') {
      $('#velocityScheduleSection').slideDown();
      let now = new Date();
      let today = now.toISOString().split('T')[0];

      // Set minimum selectable date
      $('#scheduleDate').attr('min', today);

      $('#scheduleDate').prop('required', true);
      $('#fromTime').prop('required', true);
      $('#toTime').prop('required', true);

      $('#scheduleDate').val(today);
      $('#fromTime').val('09:00');
      $('#toTime').val('18:00');

    } else {

      $('#velocityScheduleSection').slideUp();

      $('#scheduleDate').prop('required', false).val('').removeAttr('min');
      $('#fromTime').prop('required', false).val('');
      $('#toTime').prop('required', false).val('');
    }


    $('#pickupAddressSection').show();
    $('#pickupAddressSelect').html('<option value="">Loading...</option>');

    $.ajax({
      url: '<?php echo base_url("vendor/orders/get_provider_pickup_addresses"); ?>',
      type: 'POST',
      dataType: 'json',
      data: {
        provider: provider
      }
    })
      .done(function (res) {
        if (res.csrf && res.csrf.hash) {
          csrfHash = res.csrf.hash;
        }

        if (res.success && res.data && res.data.length > 0) {

          var options = '<option value="">Select Pickup Address</option>';

          res.data.forEach(function (addr) {
            options += '<option value="' + addr.value + '">' +
              addr.name +
              '</option>';
          });

          $('#pickupAddressSelect').html(options);
          validateThirdPartyForm();

        } else {

          $('#pickupAddressSelect').html(
            '<option value="">No pickup address found</option>'
          );
          validateThirdPartyForm();
        }

      })
      .fail(function () {

        $('#pickupAddressSelect').html(
          '<option value="">Error loading pickup addresses</option>'
        );
        validateThirdPartyForm();
      });
  }


  function validateThirdPartyForm() {
    var provider = $('#thirdPartyProvider').val();
    var pickup = $('#pickupAddressSelect').val();
    var length = parseFloat($('#pkgLength').val()) || 0;
    var breadth = parseFloat($('#pkgBreadth').val()) || 0;
    var height = parseFloat($('#pkgHeight').val()) || 0;
    var weight = parseFloat($('#pkgWeight').val()) || 0;

    if (provider && pickup && weight > 0 && length > 0 && breadth > 0 && height > 0) {
      $('#saveThirdPartyBtn').prop('disabled', false);
    } else {
      $('#saveThirdPartyBtn').prop('disabled', true);
    }
  }
  $(document).on('change keyup',
    '#thirdPartyProvider, #pickupAddressSelect, #pkgLength, #pkgBreadth, #pkgHeight, #pkgWeight',
    function () {
      validateThirdPartyForm();
    }
  );
  $('#pickupAddressSelect').on('change', function () {
    validateThirdPartyForm();
  });

  $(document).on('click', '.btn-mark-success-detail', function(e) {
    e.preventDefault();
    var orderId = $(this).data('id');

    Swal.fire({
      title: 'Confirm Action',
      text: 'Mark payment for order ' + orderId + ' as Success? This will enable processing and shipping actions for this order.',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Yes, mark success',
      cancelButtonText: 'Cancel'
    }).then(function(result) {
      if (!result.isConfirmed) {
        return;
      }
      $.ajax({
        url: '<?php echo base_url("orders/mark_as_success"); ?>',
        type: 'POST',
        data: {
          order_unique_id: orderId,
          <?php echo $this->security->get_csrf_token_name(); ?>: '<?php echo $this->security->get_csrf_hash(); ?>'
        },
        dataType: 'json',
        success: function(response) {
          if (response && (response.status == 200 || response.status == '200')) {
            Swal.fire({
              title: 'Success',
              text: response.message || 'Payment marked as success.',
              icon: 'success'
            }).then(function() {
              location.reload();
            });
          } else {
            Swal.fire('Error', (response && response.message) ? response.message : 'Failed to mark payment.', 'error');
          }
        },
        error: function(xhr) {
          var msg = 'An error occurred. Please try again.';
          try {
            var r = JSON.parse(xhr.responseText);
            if (r && r.message) msg = r.message;
          } catch (err) {}
          Swal.fire('Error', msg, 'error');
        }
      });
    });
  });

</script>

<?php if (!empty($ov_is_paid_cancelled)): ?>
<div class="modal fade" id="markRefundModal" tabindex="-1" aria-labelledby="markRefundModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header py-2">
        <h6 class="modal-title mb-0" id="markRefundModalLabel"><?= !empty($ov_is_refunded) ? 'Update Live Refund Note' : 'Mark Order as Refunded' ?> — #<?= htmlspecialchars($order_data[0]->order_unique_id) ?></h6>
        <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="markRefundForm">
        <div class="modal-body py-3">
          <input type="hidden" name="order_unique_id" value="<?= htmlspecialchars($order_data[0]->order_unique_id) ?>">
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label for="rf_amt" class="form-label small fw-semibold">Refund Amount (₹)</label>
              <input type="number" step="0.01" min="0.01" class="form-control form-control-sm" id="rf_amt" name="refund_amt"
                value="<?= htmlspecialchars(!empty($order_data[0]->refund_amt) && (float)$order_data[0]->refund_amt > 0 ? $order_data[0]->refund_amt : ($order_data[0]->payable_amt ?: $order_data[0]->total_amt)) ?>" required>
            </div>
            <div class="col-md-6">
              <label for="rf_type" class="form-label small fw-semibold">Refund Mode</label>
              <select class="form-select form-select-sm" id="rf_type" name="refund_type">
                <option value="bank_account" <?= (($order_data[0]->refund_type ?? '') === 'bank_account' || empty($order_data[0]->refund_type)) ? 'selected' : '' ?>>Original Source / Bank</option>
                <option value="wallet" <?= (($order_data[0]->refund_type ?? '') === 'wallet') ? 'selected' : '' ?>>Store Wallet</option>
              </select>
            </div>
          </div>
          <div class="mb-3">
            <label for="rf_txnid" class="form-label small fw-semibold">Transaction / UTR Reference <small class="text-muted">(Optional)</small></label>
            <input type="text" class="form-control form-control-sm" id="rf_txnid" name="refund_txnid" maxlength="50"
              value="<?= htmlspecialchars($order_data[0]->refund_txnid ?? '') ?>" placeholder="e.g. rfnd_... or UTR number">
          </div>
          <div class="mb-0">
            <label for="rf_note" class="form-label small fw-semibold">Live Refund Note <small class="text-muted">(Shown to customer on storefront)</small></label>
            <textarea class="form-control form-control-sm" id="rf_note" name="refund_note" rows="3" maxlength="1000"
              placeholder="e.g. Refund initiated via Razorpay. Amount will reflect in your account within 3–5 business days."><?= htmlspecialchars($order_data[0]->refund_note ?? '') ?></textarea>
          </div>
        </div>
        <div class="modal-footer py-2">
          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-sm btn-success" id="rfSubmitBtn">
            <i class="fa fa-check me-1"></i> <?= !empty($ov_is_refunded) ? 'Save Refund Details' : 'Confirm & Mark Refunded' ?>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
jQuery(function($) {
  $('#markRefundForm').on('submit', function(e) {
    e.preventDefault();
    var $btn = $('#rfSubmitBtn');
    $btn.prop('disabled', true);
    $.ajax({
      url: '<?= base_url('orders/mark_refunded') ?>',
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function(res) {
        if (res && String(res.status) === '200') {
          location.reload();
        } else {
          alert((res && res.message) ? res.message : 'Failed to save refund details.');
          $btn.prop('disabled', false);
        }
      },
      error: function() {
        alert('Network error. Please try again.');
        $btn.prop('disabled', false);
      }
    });
  });
});
</script>
<?php endif; ?>

<script>
window.ovStockWarehouses = window.ovStockWarehouses || <?= json_encode(array_map(function ($w) {
  return array('id' => (int) $w['id'], 'name' => (string) $w['name']);
}, !empty($ov_stock_warehouses) ? $ov_stock_warehouses : array())); ?>;
window.ovStockByWhKey = window.ovStockByWhKey || <?= json_encode(!empty($ov_stock_by_wh_key) ? $ov_stock_by_wh_key : new stdClass()); ?>;
window.ovSelectedStockWhId = window.ovSelectedStockWhId || <?= (int) (!empty($ov_selected_stock_wh_id) ? $ov_selected_stock_wh_id : 0) ?>;
</script>
<?php if (!empty($ov_stock_warehouses)): ?>
<script>
(function() {
  var stockMap = window.ovStockByWhKey || {};
  var sel = document.getElementById('ovStockWarehouseSelect');
  if (!sel) return;
  function refreshBadges() {
    var whId = sel.value;
    var whStock = stockMap[whId] || stockMap[String(whId)] || {};
    var badges = document.querySelectorAll('.ov-bs-stock-badge[data-stock-key]');
    for (var i = 0; i < badges.length; i++) {
      var b = badges[i];
      var key = b.getAttribute('data-stock-key');
      var need = parseFloat(b.getAttribute('data-need') || '1') || 1;
      var qty = parseFloat(whStock[key] || 0);
      var label = (Math.round(qty * 100) / 100).toString();
      b.textContent = 'Stock: ' + label;
      if (qty >= need) {
        b.style.background = '#ecfdf5';
        b.style.color = '#047857';
        b.style.borderColor = '#a7f3d0';
      } else if (qty > 0) {
        b.style.background = '#fffbeb';
        b.style.color = '#b45309';
        b.style.borderColor = '#fde68a';
      } else {
        b.style.background = '#fef2f2';
        b.style.color = '#b91c1c';
        b.style.borderColor = '#fecaca';
      }
    }
  }
  if (sel.tagName === 'SELECT') {
    sel.addEventListener('change', refreshBadges);
  }
})();
</script>
<?php endif; ?>
<script>
(function () {
  var deliverSel = document.getElementById('ovDeliverWhSelect');
  if (deliverSel) {
    deliverSel.addEventListener('change', function () {
      if (typeof renderOvDeliverStockPreview === 'function') renderOvDeliverStockPreview();
      var pageWh = document.getElementById('ovStockWarehouseSelect');
      if (pageWh && pageWh.tagName === 'SELECT') {
        pageWh.value = deliverSel.value;
        pageWh.dispatchEvent(new Event('change'));
      }
      window.ovSelectedStockWhId = parseInt(deliverSel.value || '0', 10) || 0;
    });
  }
  var confirmBtn = document.getElementById('ovDeliverWhConfirmBtn');
  if (confirmBtn) {
    confirmBtn.addEventListener('click', function () {
      var pending = window.__ovDeliverPending;
      if (!pending || !pending.orderUniqueId) return;
      var whId = deliverSel ? (parseInt(deliverSel.value || '0', 10) || 0) : 0;
      if (!whId && (window.ovStockWarehouses || []).length) {
        alert('Select a warehouse to deduct stock from.');
        return;
      }
      var modalEl = document.getElementById('ovMarkDeliveredModal');
      if (modalEl && window.bootstrap && bootstrap.Modal) {
        var inst = bootstrap.Modal.getInstance(modalEl);
        if (inst) inst.hide();
      }
      submitMarkDelivered(pending.orderUniqueId, pending.btn, whId);
    });
  }
})();
</script>
<?php $this->load->view('vendor/orders/_order_scanner'); ?>
<?php
  $ov_scan_pay = strtolower(trim((string)($order_data[0]->payment_status ?? '')));
  $ov_scan_paid = in_array($ov_scan_pay, array('success', 'paid', 'captured'), true);
  $ov_scan_can_deliver = !empty($order_from_scan)
    && $ov_scan_paid
    && (string)$order_data[0]->order_status !== '4'
    && (string)$order_data[0]->order_status !== '5';
  $ov_scan_invoice = base_url('orders/download_invoice/' . rawurlencode((string)$order_data[0]->order_unique_id) . '?print=1');
?>
<?php if ($ov_scan_can_deliver): ?>
<script>
(function () {
  function showScanPaid() {
    var el = document.getElementById('erpScanPaidModal');
    if (!el || typeof bootstrap === 'undefined') return;
    document.getElementById('erpScanPaidOrderId').textContent = <?php echo json_encode((string)$order_data[0]->order_unique_id); ?>;
    document.getElementById('erpScanPaidMeta').textContent = <?php echo json_encode(trim(($ov_customer_name ?: '') . (($ov_customer_name && $ov_customer_phone) ? ' · ' : '') . ($ov_customer_phone ?: ''))); ?>;
    var cleanUrl = window.location.href.split('#')[0].replace(/([?&])scan=1(&|$)/, function (_, a, b) {
      return b === '&' ? a : '';
    }).replace(/[?&]$/, '');
    document.getElementById('erpScanPaidView').href = cleanUrl;
    window.__erpScanPaidSeed = {
      order_unique_id: <?php echo json_encode((string)$order_data[0]->order_unique_id); ?>,
      invoice_url: <?php echo json_encode($ov_scan_invoice); ?>,
      view_url: cleanUrl,
      warehouse_id: <?php echo (int)(!empty($ov_selected_stock_wh_id) ? $ov_selected_stock_wh_id : 0); ?>
    };
    var modal = bootstrap.Modal.getOrCreateInstance
      ? bootstrap.Modal.getOrCreateInstance(el)
      : new bootstrap.Modal(el);
    modal.show();
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', showScanPaid);
  } else {
    setTimeout(showScanPaid, 250);
  }
})();
</script>
<?php endif; ?>