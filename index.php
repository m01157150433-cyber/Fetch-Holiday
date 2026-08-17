<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Penang Public Holidays</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,500;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <style>
    :root {
      --ink: #12232a;
      --muted: #5a6f78;
      --line: rgba(18, 35, 42, 0.1);
      --surface: rgba(255, 255, 255, 0.82);
      --surface-solid: #ffffff;
      --teal: #0f6e6a;
      --teal-deep: #0a4f4c;
      --teal-soft: #d7efed;
      --amber: #e8a317;
      --amber-soft: #fff3d1;
      --coral: #d95a3d;
      --shadow: 0 18px 50px rgba(10, 40, 45, 0.14);
      --radius: 20px;
      --radius-sm: 12px;
      --font-display: "Fraunces", Georgia, serif;
      --font-body: "Figtree", system-ui, sans-serif;
    }

    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      margin: 0;
      min-height: 100vh;
      font-family: var(--font-body);
      color: var(--ink);
      background:
        radial-gradient(900px 520px at 8% -10%, rgba(15, 110, 106, 0.28), transparent 55%),
        radial-gradient(700px 480px at 92% 8%, rgba(232, 163, 23, 0.22), transparent 50%),
        radial-gradient(600px 400px at 70% 100%, rgba(217, 90, 61, 0.12), transparent 55%),
        linear-gradient(160deg, #e8f4f2 0%, #f7faf9 42%, #eef6f4 100%);
      background-attachment: fixed;
    }

    .page {
      width: min(1120px, calc(100% - 2rem));
      margin: 0 auto;
      padding: 1.5rem 0 3rem;
    }

    /* Hero */
    .hero {
      display: grid;
      gap: 1.25rem;
      padding: 1.75rem 0 1.25rem;
      animation: rise 0.7s ease both;
    }
    .brand {
      font-family: var(--font-display);
      font-size: clamp(2rem, 5vw, 3.15rem);
      font-weight: 700;
      line-height: 1.05;
      letter-spacing: -0.02em;
      margin: 0;
      color: var(--teal-deep);
    }
    .brand span { color: var(--coral); }
    .tagline {
      margin: 0;
      max-width: 36rem;
      color: var(--muted);
      font-size: 1.05rem;
      line-height: 1.5;
    }
    .hero-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 0.55rem;
      align-items: center;
    }
    .chip {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.4rem 0.75rem;
      border-radius: 999px;
      background: rgba(255,255,255,0.7);
      border: 1px solid var(--line);
      font-size: 0.85rem;
      color: var(--muted);
      backdrop-filter: blur(8px);
    }
    .chip strong { color: var(--ink); font-weight: 600; }

    /* Controls */
    .toolbar {
      display: grid;
      grid-template-columns: 1fr auto;
      gap: 0.85rem;
      align-items: end;
      padding: 1rem;
      background: var(--surface);
      border: 1px solid rgba(255,255,255,0.7);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      backdrop-filter: blur(14px);
      animation: rise 0.75s ease 0.08s both;
    }
    @media (max-width: 720px) {
      .toolbar { grid-template-columns: 1fr; }
    }
    .field label {
      display: block;
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--muted);
      margin-bottom: 0.4rem;
      letter-spacing: 0.02em;
      text-transform: uppercase;
    }
    .year-row {
      display: flex;
      gap: 0.5rem;
      align-items: center;
      flex-wrap: wrap;
    }
    .select-wrap {
      position: relative;
      flex: 1;
      min-width: 140px;
    }
    select, .search-input, textarea {
      width: 100%;
      appearance: none;
      border: 1px solid var(--line);
      background: var(--surface-solid);
      color: var(--ink);
      border-radius: var(--radius-sm);
      padding: 0.85rem 1rem;
      font: inherit;
      font-size: 1rem;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    select {
      padding-right: 2.4rem;
      font-weight: 600;
      cursor: pointer;
    }
    .select-wrap::after {
      content: "";
      position: absolute;
      right: 1rem;
      top: 50%;
      width: 0.45rem;
      height: 0.45rem;
      border-right: 2px solid var(--muted);
      border-bottom: 2px solid var(--muted);
      transform: translateY(-60%) rotate(45deg);
      pointer-events: none;
    }
    select:focus, .search-input:focus, textarea:focus {
      border-color: var(--teal);
      box-shadow: 0 0 0 3px rgba(15, 110, 106, 0.18);
    }
    .btn {
      border: none;
      cursor: pointer;
      font: inherit;
      font-weight: 600;
      border-radius: var(--radius-sm);
      padding: 0.85rem 1.2rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.45rem;
      transition: transform 0.15s ease, background 0.2s, box-shadow 0.2s;
    }
    .btn:active { transform: translateY(1px); }
    .btn-primary {
      background: linear-gradient(135deg, var(--teal) 0%, var(--teal-deep) 100%);
      color: #fff;
      box-shadow: 0 10px 24px rgba(15, 110, 106, 0.28);
      min-width: 160px;
    }
    .btn-primary:hover { filter: brightness(1.05); }
    .btn-primary:disabled {
      opacity: 0.65;
      cursor: wait;
      filter: none;
    }
    .btn-ghost {
      background: transparent;
      color: var(--teal-deep);
      border: 1px solid var(--line);
    }
    .btn-ghost:hover { background: var(--teal-soft); }
    .btn-warn {
      background: var(--amber);
      color: #3a2a00;
    }
    .btn-outline-warn {
      background: transparent;
      border: 1px solid rgba(232, 163, 23, 0.55);
      color: #8a5f00;
    }
    .btn-icon {
      width: 36px;
      height: 36px;
      padding: 0;
      border-radius: 10px;
      background: #fff;
      border: 1px solid var(--line);
      color: var(--ink);
    }
    .btn-icon:hover:not(:disabled) { background: var(--teal-soft); }
    .btn-icon:disabled { opacity: 0.4; cursor: not-allowed; }

    /* Stats */
    .stats {
      display: none;
      grid-template-columns: repeat(3, 1fr);
      gap: 0.75rem;
      margin-top: 1rem;
      animation: rise 0.55s ease both;
    }
    .stats.is-visible { display: grid; }
    @media (max-width: 640px) {
      .stats { grid-template-columns: 1fr; }
    }
    .stat-card {
      background: var(--surface);
      border: 1px solid rgba(255,255,255,0.75);
      border-radius: var(--radius);
      padding: 1.1rem 1.2rem;
      box-shadow: var(--shadow);
      backdrop-filter: blur(12px);
      position: relative;
      overflow: hidden;
    }
    .stat-card::before {
      content: "";
      position: absolute;
      inset: 0 auto 0 0;
      width: 4px;
      background: var(--teal);
    }
    .stat-card.next::before { background: var(--coral); }
    .stat-card.avg::before { background: var(--amber); }
    .stat-label {
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--muted);
      font-weight: 600;
      margin-bottom: 0.35rem;
    }
    .stat-value {
      font-family: var(--font-display);
      font-size: 1.85rem;
      font-weight: 700;
      line-height: 1.1;
      color: var(--ink);
    }
    .stat-sub {
      margin-top: 0.35rem;
      font-size: 0.85rem;
      color: var(--muted);
    }
    .source-line {
      display: none;
      margin-top: 0.65rem;
      font-size: 0.82rem;
      color: var(--muted);
      text-align: right;
    }
    .source-line.is-visible { display: block; }

    /* Layout */
    .layout {
      display: grid;
      grid-template-columns: minmax(0, 1.55fr) minmax(280px, 0.9fr);
      gap: 1rem;
      margin-top: 1rem;
      align-items: start;
    }
    @media (max-width: 900px) {
      .layout { grid-template-columns: 1fr; }
      .calendar-panel { order: -1; position: static !important; }
    }

    .panel {
      background: var(--surface);
      border: 1px solid rgba(255,255,255,0.75);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      backdrop-filter: blur(14px);
      overflow: hidden;
      animation: rise 0.7s ease 0.12s both;
    }
    .panel-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 0.75rem;
      padding: 1rem 1.15rem;
      border-bottom: 1px solid var(--line);
      background: rgba(255,255,255,0.55);
    }
    .panel-title {
      margin: 0;
      font-family: var(--font-display);
      font-size: 1.2rem;
      font-weight: 700;
    }
    .panel-body { padding: 1rem 1.15rem 1.25rem; }
    .search-wrap { position: relative; max-width: 240px; width: 100%; }
    .search-wrap i {
      position: absolute;
      left: 0.85rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--muted);
      pointer-events: none;
    }
    .search-input { padding-left: 2.3rem; padding-top: 0.65rem; padding-bottom: 0.65rem; }

    /* Month sections */
    .month-block {
      border: 1px solid var(--line);
      border-radius: 14px;
      overflow: hidden;
      margin-bottom: 0.85rem;
      background: #fff;
      scroll-margin-top: 1rem;
      transition: box-shadow 0.2s;
    }
    .month-block:last-child { margin-bottom: 0; }
    .month-block.is-empty { opacity: 0.55; }
    .month-block.is-filtered-out { display: none; }
    .month-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.75rem 1rem;
      background: linear-gradient(180deg, #f7fbfa, #eef6f4);
      cursor: pointer;
      user-select: none;
    }
    .month-head:hover { background: var(--teal-soft); }
    .month-name { font-weight: 700; }
    .badge {
      min-width: 1.6rem;
      height: 1.6rem;
      padding: 0 0.45rem;
      border-radius: 999px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 0.78rem;
      font-weight: 700;
      background: var(--teal-soft);
      color: var(--teal-deep);
    }
    .badge.has { background: var(--amber-soft); color: #8a5f00; }

    .holiday-table {
      width: 100%;
      border-collapse: collapse;
    }
    .holiday-table th {
      text-align: left;
      font-size: 0.72rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--muted);
      padding: 0.55rem 1rem;
      border-top: 1px solid var(--line);
      background: #fafcfc;
    }
    .holiday-table td {
      padding: 0.8rem 1rem;
      border-top: 1px solid var(--line);
      vertical-align: middle;
    }
    .holiday-table tr:hover td { background: rgba(15, 110, 106, 0.04); }
    .holiday-table tr.is-past td { opacity: 0.55; }
    .holiday-table tr.is-next td {
      background: rgba(217, 90, 61, 0.06);
    }
    .col-date { width: 22%; font-weight: 600; white-space: nowrap; }
    .col-day { width: 16%; color: var(--muted); }
    .holiday-name { color: var(--coral); font-weight: 600; }
    .empty-row td {
      color: var(--muted);
      font-style: italic;
      text-align: center;
      padding: 1rem;
    }

    /* Calendar */
    .calendar-panel { position: sticky; top: 1rem; }
    .cal-nav { display: flex; gap: 0.35rem; }
    .cal-title-row {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      gap: 0.5rem;
      margin-bottom: 0.85rem;
    }
    #calTitle {
      font-family: var(--font-display);
      font-size: 1.15rem;
      font-weight: 700;
      margin: 0;
    }
    #calHint { font-size: 0.8rem; color: var(--muted); }
    .calendar-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 6px;
    }
    .cal-dow {
      text-align: center;
      font-size: 0.72rem;
      font-weight: 700;
      color: var(--muted);
      padding: 0.25rem 0;
      text-transform: uppercase;
      letter-spacing: 0.03em;
    }
    .cal-cell {
      aspect-ratio: 1;
      min-height: 38px;
      border: 1px solid var(--line);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #fff;
      font-size: 0.9rem;
      font-weight: 500;
      user-select: none;
      transition: transform 0.12s ease, background 0.15s, border-color 0.15s;
    }
    .cal-cell.muted {
      background: rgba(18, 35, 42, 0.03);
      color: #a8b5bb;
      border-style: dashed;
    }
    .cal-cell.holiday {
      background: var(--amber-soft);
      border-color: rgba(232, 163, 23, 0.55);
      color: #6d4a00;
      font-weight: 700;
      cursor: pointer;
    }
    .cal-cell.holiday:hover {
      transform: translateY(-2px);
      background: #ffe7a8;
    }
    .cal-cell.holiday.is-selected {
      outline: 2px solid var(--coral);
      outline-offset: 1px;
    }
    .cal-cell.today {
      box-shadow: inset 0 0 0 2px var(--teal);
    }
    .legend {
      display: flex;
      flex-wrap: wrap;
      gap: 0.85rem;
      margin-top: 0.9rem;
      font-size: 0.8rem;
      color: var(--muted);
    }
    .legend-item { display: inline-flex; align-items: center; gap: 0.4rem; }
    .legend-box {
      width: 14px;
      height: 14px;
      border-radius: 4px;
      border: 1px solid var(--line);
      display: inline-block;
    }
    .legend-holiday { background: var(--amber-soft); border-color: rgba(232, 163, 23, 0.55); }
    .legend-today { box-shadow: inset 0 0 0 2px var(--teal); background: #fff; }
    .legend-normal { background: #fff; }

    .day-detail {
      display: none;
      margin-top: 0.95rem;
      padding: 0.85rem 0.95rem;
      border-radius: 12px;
      background: linear-gradient(135deg, rgba(15,110,106,0.08), rgba(232,163,23,0.1));
      border: 1px solid var(--line);
      animation: fadeIn 0.25s ease;
    }
    .day-detail.is-visible { display: block; }
    .day-detail h4 {
      margin: 0 0 0.35rem;
      font-size: 0.95rem;
      font-family: var(--font-display);
    }
    .day-detail p {
      margin: 0;
      color: var(--coral);
      font-weight: 600;
    }
    .day-detail .meta {
      margin-top: 0.25rem;
      font-size: 0.82rem;
      color: var(--muted);
      font-weight: 500;
    }

    /* Alerts / loading / import */
    .alert {
      margin-top: 1rem;
      padding: 0.9rem 1rem;
      border-radius: 12px;
      border: 1px solid;
      display: none;
      animation: fadeIn 0.25s ease;
    }
    .alert.is-visible { display: block; }
    .alert-danger {
      background: #fff1ee;
      border-color: #f0c2b8;
      color: #8a2e1c;
    }
    .alert-warning {
      background: #fff8e8;
      border-color: #f0d89a;
      color: #7a5a00;
    }
    .alert-success {
      background: #eaf7f4;
      border-color: #b7e0d8;
      color: #0a4f4c;
    }
    .loading {
      display: none;
      align-items: center;
      gap: 0.75rem;
      margin-top: 1rem;
      padding: 0.85rem 1rem;
      border-radius: 12px;
      background: rgba(255,255,255,0.7);
      border: 1px solid var(--line);
      color: var(--teal-deep);
      font-weight: 600;
    }
    .loading.is-visible { display: flex; }
    .spinner {
      width: 1.15rem;
      height: 1.15rem;
      border: 2px solid rgba(15, 110, 106, 0.2);
      border-top-color: var(--teal);
      border-radius: 50%;
      animation: spin 0.7s linear infinite;
    }

    .import-box {
      display: none;
      margin-top: 1rem;
      padding: 1rem;
      border-radius: var(--radius);
      background: #fffaf0;
      border: 1px dashed rgba(232, 163, 23, 0.6);
      animation: fadeIn 0.3s ease;
    }
    .import-box.is-visible { display: block; }
    .import-box h3 {
      margin: 0 0 0.4rem;
      font-size: 1rem;
      font-family: var(--font-display);
    }
    .import-box p {
      margin: 0 0 0.75rem;
      font-size: 0.88rem;
      color: var(--muted);
      line-height: 1.45;
    }
    .import-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
      margin-top: 0.75rem;
      align-items: center;
    }
    .hint {
      font-size: 0.8rem;
      color: var(--muted);
    }

    .empty-state {
      text-align: center;
      padding: 2.5rem 1rem;
      color: var(--muted);
    }
    .empty-state i {
      font-size: 2rem;
      color: var(--teal);
      opacity: 0.7;
    }
    .empty-state p { margin: 0.6rem 0 0; }

    .footer-note {
      margin-top: 1.5rem;
      text-align: center;
      font-size: 0.8rem;
      color: var(--muted);
      animation: rise 0.8s ease 0.2s both;
    }

    @keyframes rise {
      from { opacity: 0; transform: translateY(12px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation: none !important;
        transition: none !important;
      }
    }
  </style>
</head>
<body>
  <div class="page">
    <header class="hero">
      <h1 class="brand">Penang <span>Public Holidays</span></h1>
      <p class="tagline">Browse official Penang holidays by year — plan leave, check the calendar, and jump straight to what is next.</p>
      <div class="hero-meta">
        <span class="chip"><i class="bi bi-geo-alt"></i> Penang, Malaysia</span>
        <span class="chip"><i class="bi bi-calendar3"></i> Best coverage <strong>2026–2028</strong></span>
        <span class="chip" id="todayChip"><i class="bi bi-clock"></i> Today</span>
      </div>
    </header>

    <section class="toolbar" aria-label="Year controls">
      <div class="field">
        <label for="yearSelect">Select year</label>
        <div class="year-row">
          <div class="select-wrap">
            <select id="yearSelect" aria-label="Holiday year"></select>
          </div>
        </div>
      </div>
      <button id="btnFetch" class="btn btn-primary" type="button">
        <i class="bi bi-arrow-repeat"></i>
        <span id="btnFetchLabel">Refresh</span>
      </button>
    </section>

    <div id="alertBox" class="alert" role="status"></div>

    <div id="importBox" class="import-box">
      <h3><i class="bi bi-shield-exclamation"></i> Fallback import</h3>
      <p>
        If the live source is blocked, open
        <a href="https://publicholidays.com.my/Penang/" target="_blank" rel="noopener">publicholidays.com.my/Penang</a>,
        copy the page HTML (or the holidays table), and paste it below.
      </p>
      <textarea id="importHtml" rows="5" placeholder="Paste HTML containing table.publicholidays…"></textarea>
      <div class="import-actions">
        <button id="btnImport" class="btn btn-warn" type="button">
          <i class="bi bi-file-earmark-arrow-down"></i> Import &amp; display
        </button>
        <button id="btnSaveCache" class="btn btn-outline-warn" type="button">
          <i class="bi bi-save"></i> Save to cache
        </button>
        <span class="hint">Saving cache keeps future loads working offline from the server.</span>
      </div>
    </div>

    <div id="loading" class="loading" aria-live="polite">
      <div class="spinner" aria-hidden="true"></div>
      <span>Loading holidays…</span>
    </div>

    <div class="stats" id="stats">
      <div class="stat-card">
        <div class="stat-label">Total holidays</div>
        <div class="stat-value" id="statTotal">0</div>
        <div class="stat-sub">in selected year</div>
      </div>
      <div class="stat-card avg">
        <div class="stat-label">Monthly average</div>
        <div class="stat-value" id="statAvg">0.0</div>
        <div class="stat-sub">holidays per month</div>
      </div>
      <div class="stat-card next">
        <div class="stat-label">Next holiday</div>
        <div class="stat-value" id="statNext">—</div>
        <div class="stat-sub" id="statNextName">relative to today</div>
      </div>
    </div>
    <div class="source-line" id="statSource"></div>

    <div class="layout">
      <section class="panel" aria-label="Holiday list">
        <div class="panel-head">
          <h2 class="panel-title" id="listTitle">Holidays</h2>
          <div class="search-wrap">
            <i class="bi bi-search"></i>
            <input
              type="search"
              id="searchInput"
              class="search-input"
              placeholder="Filter holidays…"
              aria-label="Filter holidays"
              disabled
            />
          </div>
        </div>
        <div class="panel-body" id="result">
          <div class="empty-state">
            <i class="bi bi-calendar-heart"></i>
            <p>Pick a year — holidays load automatically.</p>
          </div>
        </div>
      </section>

      <aside class="panel calendar-panel" aria-label="Calendar">
        <div class="panel-head">
          <h2 class="panel-title"><i class="bi bi-calendar-week"></i> Calendar</h2>
          <div class="cal-nav">
            <button class="btn-icon" id="calPrev" type="button" title="Previous month" aria-label="Previous month">
              <i class="bi bi-chevron-left"></i>
            </button>
            <button class="btn-icon" id="calNext" type="button" title="Next month" aria-label="Next month">
              <i class="bi bi-chevron-right"></i>
            </button>
          </div>
        </div>
        <div class="panel-body">
          <div class="cal-title-row">
            <h3 id="calTitle">—</h3>
            <span id="calHint">Loading…</span>
          </div>
          <div class="calendar-grid" id="calendarGrid"></div>
          <div class="legend">
            <span class="legend-item"><span class="legend-box legend-holiday"></span> Holiday</span>
            <span class="legend-item"><span class="legend-box legend-today"></span> Today</span>
            <span class="legend-item"><span class="legend-box legend-normal"></span> Normal</span>
          </div>
          <div class="day-detail" id="dayDetail">
            <h4 id="dayDetailDate">—</h4>
            <p id="dayDetailName">—</p>
            <div class="meta" id="dayDetailMeta"></div>
          </div>
        </div>
      </aside>
    </div>

    <p class="footer-note">Data for planning only. Confirm official gazetted dates when booking leave.</p>
  </div>

  <script>
    const monthNames = [
      "January","February","March","April","May","June",
      "July","August","September","October","November","December"
    ];
    const monthMap = { Jan:1, Feb:2, Mar:3, Apr:4, May:5, Jun:6, Jul:7, Aug:8, Sep:9, Oct:10, Nov:11, Dec:12 };

    function $(id){ return document.getElementById(id); }
    function escapeHtml(str) {
      return String(str)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");
    }

    let holidayKeySet = new Set();
    let holidayByKey = {};
    let calendarYear = null;
    let calendarMonth = null;
    let currentHolidays = [];
    let currentYear = null;
    let selectedDayKey = null;

    function setAlert(type, message) {
      const box = $("alertBox");
      if (!message) {
        box.className = "alert";
        box.innerHTML = "";
        return;
      }
      box.className = `alert alert-${type} is-visible`;
      box.innerHTML = message;
    }

    function showLoading(on){
      $("loading").classList.toggle("is-visible", on);
      $("btnFetch").disabled = on;
      $("btnFetchLabel").textContent = on ? "Loading…" : "Refresh";
    }

    function parseToDateObj(dateStr, year){
      const parts = dateStr.split(" ");
      if (parts.length !== 2) return null;
      const day = parseInt(parts[0], 10);
      const mon = monthMap[parts[1]];
      if (!day || !mon) return null;
      return new Date(year, mon - 1, day);
    }

    function toKey(dateObj){
      const y = dateObj.getFullYear();
      const m = String(dateObj.getMonth() + 1).padStart(2, "0");
      const d = String(dateObj.getDate()).padStart(2, "0");
      return `${y}-${m}-${d}`;
    }

    function buildHolidayMaps(holidays, year){
      const set = new Set();
      const map = {};
      for (const h of holidays) {
        const d = parseToDateObj(h.date, year);
        if (!d) continue;
        const key = toKey(d);
        set.add(key);
        map[key] = { ...h, _dateObj: d };
      }
      return { set, map };
    }

    function showDayDetail(key){
      const detail = $("dayDetail");
      const info = holidayByKey[key];
      if (!info) {
        detail.classList.remove("is-visible");
        selectedDayKey = null;
        return;
      }
      selectedDayKey = key;
      $("dayDetailDate").textContent = info._dateObj.toLocaleDateString("en-MY", {
        weekday: "long", day: "numeric", month: "long", year: "numeric"
      });
      $("dayDetailName").textContent = info.holiday;
      $("dayDetailMeta").textContent = info.weekday ? `${info.weekday} · public holiday` : "Public holiday";
      detail.classList.add("is-visible");
    }

    function renderCalendar(year, monthIdx){
      calendarYear = year;
      calendarMonth = monthIdx;

      const grid = $("calendarGrid");
      grid.innerHTML = "";

      $("calTitle").textContent = `${monthNames[monthIdx]} ${year}`;
      $("calHint").textContent = holidayKeySet.size ? "Tap a yellow day for details" : "No holiday data loaded";

      const today = new Date();
      today.setHours(0,0,0,0);

      const dows = ["Mon","Tue","Wed","Thu","Fri","Sat","Sun"];
      for (const dow of dows) {
        const el = document.createElement("div");
        el.className = "cal-dow";
        el.textContent = dow;
        grid.appendChild(el);
      }

      const first = new Date(year, monthIdx, 1);
      const daysInMonth = new Date(year, monthIdx + 1, 0).getDate();
      const startOffset = (first.getDay() + 6) % 7;

      for (let i = 0; i < startOffset; i++) {
        const el = document.createElement("div");
        el.className = "cal-cell muted";
        el.setAttribute("aria-hidden", "true");
        grid.appendChild(el);
      }

      for (let day = 1; day <= daysInMonth; day++) {
        const dateObj = new Date(year, monthIdx, day);
        dateObj.setHours(0,0,0,0);
        const key = toKey(dateObj);

        const el = document.createElement("button");
        el.type = "button";
        el.className = "cal-cell";
        el.textContent = String(day);
        el.setAttribute("aria-label", `${day} ${monthNames[monthIdx]}`);

        if (holidayKeySet.has(key)) {
          el.classList.add("holiday");
          const name = holidayByKey[key]?.holiday || "Holiday";
          el.title = name;
          el.setAttribute("aria-label", `${day} ${monthNames[monthIdx]}: ${name}`);
          el.addEventListener("click", () => {
            showDayDetail(key);
            renderCalendar(calendarYear, calendarMonth);
            const block = document.getElementById(`month-${dateObj.getMonth()}`);
            if (block) block.scrollIntoView({ behavior: "smooth", block: "nearest" });
          });
        } else {
          el.disabled = true;
          el.style.cursor = "default";
        }

        if (dateObj.getTime() === today.getTime()) el.classList.add("today");
        if (selectedDayKey === key) el.classList.add("is-selected");

        grid.appendChild(el);
      }

      $("calPrev").disabled = (monthIdx === 0);
      $("calNext").disabled = (monthIdx === 11);
    }

    function groupByMonth(holidays, year){
      const byMonth = Array.from({length: 12}, () => []);
      for (const h of holidays) {
        const d = parseToDateObj(h.date, year);
        if (!d) continue;
        byMonth[d.getMonth()].push({ ...h, _dateObj: d });
      }
      for (const m of byMonth) m.sort((a,b) => a._dateObj - b._dateObj);
      return byMonth;
    }

    function findNextHoliday(holidays, year){
      const today = new Date();
      today.setHours(0,0,0,0);
      let next = null;
      let nextH = null;
      for (const h of holidays) {
        const d = parseToDateObj(h.date, year);
        if (!d) continue;
        if (d >= today && (!next || d < next)) {
          next = d;
          nextH = h;
        }
      }
      return { next, nextH };
    }

    function render(byMonth, year){
      const today = new Date();
      today.setHours(0,0,0,0);
      const { next } = findNextHoliday(currentHolidays, year);
      const nextKey = next ? toKey(next) : null;

      const out = [];
      for (let i = 0; i < 12; i++) {
        const list = byMonth[i];
        const isEmpty = list.length === 0;
        out.push(`
          <article class="month-block${isEmpty ? " is-empty" : ""}" id="month-${i}" data-month="${i}">
            <div class="month-head" role="button" tabindex="0" data-jump-month="${i}" aria-label="Jump calendar to ${monthNames[i]}">
              <span class="month-name">${monthNames[i]}</span>
              <span class="badge${list.length ? " has" : ""}">${list.length}</span>
            </div>
            <div class="table-wrap">
              <table class="holiday-table">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Day</th>
                    <th>Holiday</th>
                  </tr>
                </thead>
                <tbody>
                  ${list.length ? list.map(h => {
                    const key = toKey(h._dateObj);
                    const isPast = h._dateObj < today;
                    const isNext = nextKey === key;
                    return `
                      <tr class="${isPast ? "is-past" : ""}${isNext ? " is-next" : ""}" data-search="${escapeHtml((h.holiday + " " + h.date + " " + h.weekday).toLowerCase())}">
                        <td class="col-date">${escapeHtml(h.date)}</td>
                        <td class="col-day">${escapeHtml(h.weekday)}</td>
                        <td class="holiday-name">${escapeHtml(h.holiday)}${isNext ? ' <span class="chip" style="padding:0.15rem 0.45rem;font-size:0.7rem;margin-left:0.35rem;"><strong>Next</strong></span>' : ""}</td>
                      </tr>
                    `;
                  }).join("") : `<tr class="empty-row"><td colspan="3">No holidays this month</td></tr>`}
                </tbody>
              </table>
            </div>
          </article>
        `);
      }

      $("result").innerHTML = out.join("");
      $("listTitle").textContent = `${year} Public Holidays`;
      $("searchInput").disabled = false;

      $("result").querySelectorAll("[data-jump-month]").forEach(el => {
        const jump = () => {
          const m = parseInt(el.getAttribute("data-jump-month"), 10);
          renderCalendar(year, m);
          selectedDayKey = null;
          $("dayDetail").classList.remove("is-visible");
        };
        el.addEventListener("click", jump);
        el.addEventListener("keydown", (e) => {
          if (e.key === "Enter" || e.key === " ") {
            e.preventDefault();
            jump();
          }
        });
      });
    }

    function applyFilter(query){
      const q = (query || "").trim().toLowerCase();
      const blocks = $("result").querySelectorAll(".month-block");
      blocks.forEach(block => {
        const rows = block.querySelectorAll("tbody tr[data-search]");
        if (!rows.length) {
          block.classList.toggle("is-filtered-out", !!q);
          return;
        }
        let visible = 0;
        rows.forEach(row => {
          const match = !q || row.getAttribute("data-search").includes(q);
          row.style.display = match ? "" : "none";
          if (match) visible++;
        });
        block.classList.toggle("is-filtered-out", q && visible === 0);
        const badge = block.querySelector(".badge");
        if (badge && q) badge.textContent = String(visible);
        else if (badge) badge.textContent = String(rows.length);
      });
    }

    function renderStats(holidays, year){
      $("stats").classList.add("is-visible");
      $("statTotal").textContent = holidays.length;
      $("statAvg").textContent = (holidays.length / 12).toFixed(1);

      const { next, nextH } = findNextHoliday(holidays, year);
      if (next) {
        $("statNext").textContent = next.toLocaleDateString("en-US", { month: "short", day: "numeric" });
        const days = Math.round((next - new Date(new Date().setHours(0,0,0,0))) / 86400000);
        const when = days === 0 ? "Today" : days === 1 ? "Tomorrow" : `in ${days} days`;
        $("statNextName").textContent = `${nextH.holiday} · ${when}`;
      } else {
        $("statNext").textContent = "—";
        $("statNextName").textContent = year < new Date().getFullYear()
          ? "All holidays have passed"
          : "No upcoming holiday this year";
      }
    }

    function applyData(holidays, year, sourceLabel){
      currentHolidays = holidays;
      currentYear = year;
      selectedDayKey = null;
      $("dayDetail").classList.remove("is-visible");

      renderStats(holidays, year);
      if (sourceLabel) {
        $("statSource").textContent = `Data source: ${sourceLabel}`;
        $("statSource").classList.add("is-visible");
      } else {
        $("statSource").classList.remove("is-visible");
      }

      const maps = buildHolidayMaps(holidays, year);
      holidayKeySet = maps.set;
      holidayByKey = maps.map;

      render(groupByMonth(holidays, year), year);
      $("searchInput").value = "";

      const defaultMonth = (year === new Date().getFullYear()) ? new Date().getMonth() : 0;
      renderCalendar(year, defaultMonth);

      const { next } = findNextHoliday(holidays, year);
      if (next && year === new Date().getFullYear()) {
        showDayDetail(toKey(next));
        renderCalendar(year, next.getMonth());
      }
    }

    function extractFromHtml(htmlText) {
      const parser = new DOMParser();
      const doc = parser.parseFromString(htmlText, "text/html");
      const rows = doc.querySelectorAll("table.publicholidays tbody tr");
      const holidays = [];
      for (const tr of rows) {
        const tds = tr.querySelectorAll("td");
        if (tds.length < 3) continue;
        const date = (tds[0].textContent || "").trim();
        const weekday = (tds[1].textContent || "").trim();
        const holiday = (tds[2].textContent || "").trim();
        if (!/^\d{1,2}\s+[A-Za-z]{3}$/.test(date)) continue;
        if (!holiday) continue;
        holidays.push({ date, weekday, holiday });
      }
      const seen = new Set();
      const unique = [];
      for (const h of holidays) {
        const key = (h.date + "|" + h.holiday).toLowerCase();
        if (seen.has(key)) continue;
        seen.add(key);
        unique.push(h);
      }
      return unique;
    }

    async function fetchHolidays(){
      const year = parseInt($("yearSelect").value, 10);
      setAlert(null, "");
      $("importBox").classList.remove("is-visible");
      showLoading(true);

      try {
        const res = await fetch(`api.php?year=${year}`);
        const data = await res.json();
        showLoading(false);

        if (!data.success) {
          setAlert(
            "danger",
            `<b>Could not load holidays.</b> ${escapeHtml(data.error || "Failed to fetch data.")}<br><small>Use the fallback importer below if the source is blocked.</small>`
          );
          $("importBox").classList.add("is-visible");
          return;
        }

        const holidays = Array.isArray(data.holidays) ? data.holidays : [];
        applyData(holidays, year, data.source || "");
      } catch (e) {
        showLoading(false);
        setAlert("danger", `<b>Network error:</b> ${escapeHtml(e.message)}`);
        $("importBox").classList.add("is-visible");
      }
    }

    (function init(){
      const y = new Date().getFullYear();
      $("todayChip").innerHTML = `<i class="bi bi-clock"></i> ${new Date().toLocaleDateString("en-MY", {
        weekday: "short", day: "numeric", month: "short", year: "numeric"
      })}`;

      const sel = $("yearSelect");
      const builtinYears = new Set([2026, 2027, 2028]);
      sel.innerHTML = "";
      for (let i = 2018; i <= 2030; i++) {
        const opt = document.createElement("option");
        opt.value = String(i);
        opt.textContent = builtinYears.has(i) ? `${i} (ready)` : String(i);
        if (i === y) opt.selected = true;
        sel.appendChild(opt);
      }
      // Prefer current year; if outside range, fall back to nearest built-in year
      if (y < 2018 || y > 2030) {
        sel.value = builtinYears.has(y) ? String(y) : "2026";
      }

      // Empty calendar shell
      renderCalendar(parseInt(sel.value, 10), (parseInt(sel.value, 10) === y) ? new Date().getMonth() : 0);

      $("btnFetch").addEventListener("click", fetchHolidays);
      sel.addEventListener("change", fetchHolidays);

      $("searchInput").addEventListener("input", (e) => applyFilter(e.target.value));

      $("calPrev").addEventListener("click", () => {
        if (calendarYear === null || calendarMonth === null) return;
        if (calendarMonth <= 0) return;
        selectedDayKey = null;
        $("dayDetail").classList.remove("is-visible");
        renderCalendar(calendarYear, calendarMonth - 1);
      });
      $("calNext").addEventListener("click", () => {
        if (calendarYear === null || calendarMonth === null) return;
        if (calendarMonth >= 11) return;
        selectedDayKey = null;
        $("dayDetail").classList.remove("is-visible");
        renderCalendar(calendarYear, calendarMonth + 1);
      });

      $("btnImport").addEventListener("click", () => {
        const year = parseInt($("yearSelect").value, 10);
        const html = $("importHtml").value || "";
        const holidays = extractFromHtml(html);
        if (!holidays.length) {
          setAlert("warning", "Import failed: no valid holiday rows found. Paste HTML that contains <code>table.publicholidays</code>.");
          return;
        }
        setAlert(null, "");
        applyData(holidays, year, "imported (browser)");
      });

      $("btnSaveCache").addEventListener("click", async () => {
        const year = parseInt($("yearSelect").value, 10);
        const html = $("importHtml").value || "";
        const holidays = extractFromHtml(html);
        if (!holidays.length) {
          setAlert("warning", "Nothing to save: import some holidays first.");
          return;
        }
        try {
          const res = await fetch("api.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ action: "cache", year, holidays })
          });
          const data = await res.json();
          if (!data.success) {
            setAlert("danger", `<b>Save failed:</b> ${escapeHtml(data.error || "Unknown error")}`);
            return;
          }
          setAlert("success", "Saved to PHP cache. You can use <b>Refresh</b> normally next time.");
        } catch (e) {
          setAlert("danger", `<b>Save failed:</b> ${escapeHtml(e.message)}`);
        }
      });

      // Auto-load current year on open
      fetchHolidays();
    })();
  </script>
</body>
</html>
