<!doctype html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f5f2e9">
  <title>Riwayat Peminjaman Barang</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,400;8..60,600;8..60,700&display=swap" rel="stylesheet">
  <style>
    :root {
      color-scheme: light;
      --font-reading: "Tiempos Text", "Tiempos", "Source Serif 4", Georgia, serif;
      --font-interface: "Styrene A", "Styrene", "Archivo", Arial, sans-serif;
      --page: #f5f2e9;
      --surface: #fffefa;
      --surface-muted: #ece9df;
      --ink: #20372d;
      --ink-muted: #52635a;
      --line: #c9d0c7;
      --green: #24533e;
      --green-hover: #183e2d;
      --green-soft: #e4eee6;
      --rust: #963f2e;
      --rust-soft: #f6e8e2;
      --focus: #a64e2d;
    }

    :root[data-theme="dark"] {
      color-scheme: dark;
      --page: #17231d;
      --surface: #202f27;
      --surface-muted: #293a31;
      --ink: #f0f2e9;
      --ink-muted: #c0cabe;
      --line: #506257;
      --green: #a8cfb3;
      --green-hover: #c1e0c9;
      --green-soft: #2a4033;
      --rust: #f0a08a;
      --rust-soft: #462e2a;
      --focus: #f0a08a;
    }

    * {
      box-sizing: border-box;
    }

    body {
      min-width: 0;
      margin: 0;
      background: var(--page);
      color: var(--ink);
      font-family: var(--font-reading);
      line-height: 1.5;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    nav,
    button,
    input,
    select,
    textarea,
    label,
    .wordmark,
    .status,
    .status-label,
    .summary-label,
    .summary-value {
      font-family: var(--font-interface);
    }

    button,
    a,
    label,
    input,
    select {
      cursor: pointer;
    }

    input,
    select,
    button {
      font: inherit;
    }

    button,
    input,
    select,
    textarea {
      font-family: var(--font-interface);
    }

    a {
      color: var(--green);
    }

    a:hover {
      color: var(--green-hover);
    }

    a:active {
      color: var(--rust);
    }

    button:disabled,
    input:disabled,
    select:disabled {
      cursor: not-allowed;
      opacity: 0.55;
    }

    :focus-visible {
      outline: 3px solid var(--focus);
      outline-offset: 3px;
    }

    .page-shell {
      width: min(100% - 32px, 920px);
      margin-inline: auto;
      padding-block: 20px 56px;
    }

    .topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      min-height: 48px;
      border-bottom: 1px solid var(--line);
      padding-bottom: 14px;
    }

    .wordmark {
      color: var(--ink);
      font-size: 0.96rem;
      font-weight: 750;
      letter-spacing: -0.02em;
      text-decoration: none;
    }

    .topbar-actions {
      display: flex;
      align-items: center;
      gap: 18px;
    }

    .topbar nav {
      display: flex;
      flex-wrap: wrap;
      gap: 16px;
    }

    .topbar nav a {
      display: inline-flex;
      align-items: center;
      min-height: 44px;
      font-size: 0.9rem;
      font-weight: 600;
      text-decoration-thickness: 1px;
      text-underline-offset: 4px;
    }

    .topbar nav a[aria-current="page"] {
      color: var(--ink);
      text-decoration-thickness: 2px;
    }

    .nav-icon,
    .nav-icon-wrap {
      display: none;
    }

    .nav-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 20px;
      height: 20px;
      margin-left: 6px;
      padding: 0 6px;
      border-radius: 999px;
      background: var(--green-soft);
      color: var(--green);
      font-size: 0.74rem;
      font-weight: 700;
      line-height: 1;
    }

    .nav-badge--alert {
      background: var(--rust);
      color: #fffefa;
    }

    :root[data-theme="dark"] .nav-badge--alert {
      color: #17231d;
    }

    .nav-badge[hidden] {
      display: none;
    }

    .theme-toggle {
      min-height: 44px;
      border: 1px solid var(--line);
      border-radius: 6px;
      padding: 8px 12px;
      background: var(--surface);
      color: var(--ink);
      font-weight: 650;
    }

    .theme-toggle:hover {
      background: var(--surface-muted);
    }

    .theme-toggle:active,
    .btn:active {
      transform: translateY(1px);
    }

    .intro {
      max-width: 670px;
      padding-block: 42px 28px;
    }

    .draft-note {
      margin: 0 0 10px;
      color: var(--ink-muted);
      font-size: 0.84rem;
    }

    h1,
    h2,
    h3,
    p {
      margin-top: 0;
    }

    h1 {
      max-width: 600px;
      margin-bottom: 10px;
      font-size: clamp(2rem, 5vw, 3.2rem);
      letter-spacing: -0.055em;
      line-height: 1.08;
    }

    .intro-copy {
      max-width: 560px;
      margin-bottom: 0;
      color: var(--ink-muted);
      font-size: 1.04rem;
    }

    .summary-strip {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 10px;
      margin-bottom: 24px;
    }

    .summary-item {
      border: 1px solid var(--line);
      border-radius: 7px;
      padding: 14px 16px;
      background: var(--surface);
    }

    .summary-label {
      display: block;
      color: var(--ink-muted);
      font-size: 0.82rem;
      font-weight: 600;
    }

    .summary-value {
      display: block;
      margin-top: 4px;
      font-size: 1.55rem;
      font-weight: 750;
      letter-spacing: -0.03em;
      line-height: 1.15;
    }

    .summary-value.is-late {
      color: var(--rust);
    }

    .summary-value.is-ontime {
      color: var(--green);
    }

    .filter-panel {
      border: 1px solid var(--line);
      border-radius: 10px;
      padding: clamp(16px, 3vw, 24px);
      background: var(--surface);
      margin-bottom: 28px;
    }

    .filter-grid {
      display: grid;
      grid-template-columns: 1.6fr 1fr 1fr 1fr 1fr;
      gap: 14px;
    }

    .field {
      min-width: 0;
    }

    .field label {
      display: block;
      margin-bottom: 6px;
      color: var(--ink);
      font-size: 0.86rem;
      font-weight: 680;
    }

    .field input,
    .field select {
      width: 100%;
      min-height: 44px;
      border: 1px solid var(--line);
      border-radius: 5px;
      padding: 8px 11px;
      background: var(--surface);
      color: var(--ink);
    }

    .field input:hover:not(:disabled),
    .field select:hover:not(:disabled) {
      border-color: var(--green);
    }

    .filter-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-top: 16px;
      border-top: 1px solid var(--line);
      padding-top: 14px;
    }

    .filter-group {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 44px;
      border: 1px solid var(--line);
      border-radius: 5px;
      padding: 8px 14px;
      background: var(--surface);
      color: var(--ink);
      font-size: 0.88rem;
      font-weight: 650;
      text-decoration: none;
    }

    .btn:hover:not(:disabled) {
      border-color: var(--green);
      background: var(--surface-muted);
    }

    .btn--primary {
      border-color: var(--green);
      background: var(--green);
      color: #fffefa;
    }

    :root[data-theme="dark"] .btn--primary {
      color: #17231d;
    }

    .btn--primary:hover:not(:disabled) {
      border-color: var(--green-hover);
      background: var(--green-hover);
      color: var(--surface);
    }

    .btn--danger {
      border-color: var(--rust);
      color: var(--rust);
    }

    .btn--danger:hover:not(:disabled) {
      background: var(--rust-soft);
      border-color: var(--rust);
    }

    .history-section {
      border-top: 2px solid var(--green);
      padding-top: 24px;
    }

    .section-heading {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 14px;
      margin-bottom: 18px;
    }

    .section-heading h2 {
      margin-bottom: 0;
      font-size: 1.35rem;
      letter-spacing: -0.025em;
    }

    .section-heading p {
      margin-bottom: 0;
      color: var(--ink-muted);
      font-size: 0.9rem;
    }

    .history-list {
      display: grid;
      gap: 10px;
      margin: 0;
      padding: 0;
      list-style: none;
    }

    .history-item {
      display: grid;
      grid-template-columns: minmax(0, 1fr) auto;
      align-items: start;
      gap: 16px;
      border: 1px solid var(--line);
      border-radius: 7px;
      padding: 16px 18px;
      background: var(--surface);
    }

    .history-main {
      min-width: 0;
    }

    .history-thumb {
      float: left;
      width: 48px;
      height: 48px;
      object-fit: cover;
      border-radius: 4px;
      margin-right: 12px;
      margin-bottom: 4px;
      border: 1px solid var(--line);
    }

    .history-item h3 {
      margin: 0 0 4px;
      font-size: 1.02rem;
    }

    .history-meta {
      margin: 0 0 4px;
      color: var(--ink-muted);
      font-size: 0.88rem;
    }

    .history-note {
      margin: 4px 0 0;
      color: var(--ink-muted);
      font-size: 0.86rem;
    }

    .history-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 12px;
      clear: left;
    }

    .history-actions .btn {
      min-height: 44px;
      padding: 6px 12px;
      font-size: 0.84rem;
    }

    .history-date {
      min-width: 152px;
      text-align: right;
    }

    .history-date time {
      display: block;
      font-weight: 700;
    }

    .history-date-label {
      display: block;
      color: var(--ink-muted);
      font-size: 0.78rem;
    }

    .status {
      display: inline-block;
      margin-top: 4px;
      font-size: 0.82rem;
      font-weight: 700;
      color: var(--green);
    }

    .status.is-late {
      color: var(--rust);
    }

    .state-box {
      border: 1px dashed var(--line);
      border-radius: 7px;
      padding: 26px 20px;
      background: var(--surface);
      text-align: center;
    }

    .state-box h3 {
      margin-bottom: 6px;
      font-size: 1.04rem;
    }

    .state-box p {
      margin-bottom: 14px;
      color: var(--ink-muted);
      font-size: 0.9rem;
    }

    .state-box p:last-child {
      margin-bottom: 0;
    }

    .state-box.is-error {
      border-style: solid;
      border-color: var(--rust);
      background: var(--rust-soft);
    }

    .page-footer {
      margin-top: 32px;
      border-top: 1px solid var(--line);
      padding-top: 15px;
      color: var(--ink-muted);
      font-size: 0.82rem;
    }

    @media (max-width: 780px) {
      .summary-strip {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }

      .filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }

      .field--search {
        grid-column: 1 / -1;
      }
    }

    @media (max-width: 620px) {
      .page-shell {
        width: min(100% - 24px, 520px);
        padding-top: 12px;
        padding-bottom: calc(92px + env(safe-area-inset-bottom));
      }

      .topbar {
        align-items: center;
        flex-wrap: nowrap;
      }

      .topbar-actions {
        width: auto;
        min-width: 0;
        align-items: center;
        flex-direction: row;
        gap: 8px;
      }

      .topbar .main-nav {
        position: fixed;
        right: 0;
        bottom: 0;
        left: 0;
        z-index: 40;
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        align-items: end;
        gap: 2px;
        border-top: 1px solid var(--line);
        padding: 6px 6px calc(6px + env(safe-area-inset-bottom));
        background: var(--surface);
      }

      .topbar .nav-link {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        min-height: 50px;
        padding: 4px 2px;
        border-radius: 6px;
        color: var(--ink-muted);
        font-size: 0.72rem;
        font-weight: 650;
        text-align: center;
        text-decoration: none;
      }

      .topbar .nav-link[aria-current="page"] {
        color: var(--green);
      }

      .topbar .nav-link:hover {
        background: var(--surface-muted);
      }

      .nav-icon {
        display: block;
        flex: 0 0 auto;
      }

      .nav-link--primary {
        color: var(--ink);
        font-weight: 750;
      }

      .nav-link--primary .nav-icon-wrap {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 32px;
        margin-top: -12px;
        border: 2px solid var(--surface);
        border-radius: 10px;
        background: var(--green);
        color: #fffefa;
      }

      :root[data-theme="dark"] .nav-link--primary .nav-icon-wrap {
        color: #17231d;
      }

      .topbar .nav-link {
        position: relative;
      }

      .topbar .nav-badge {
        position: absolute;
        top: 2px;
        right: calc(50% - 22px);
        min-width: 18px;
        height: 18px;
        margin-left: 0;
        padding: 0 5px;
        border: 1.5px solid var(--surface);
        background: var(--green);
        color: #fffefa;
        font-size: 0.66rem;
      }

      :root[data-theme="dark"] .topbar .nav-badge {
        color: #17231d;
      }

      .topbar .nav-badge--alert {
        background: var(--rust);
      }

      .nav-link--primary .nav-badge {
        top: -6px;
        right: calc(50% - 26px);
      }

      .theme-toggle {
        padding: 7px 10px;
        font-size: 0.84rem;
      }

      .intro {
        padding-block: 32px 22px;
      }

      .filter-grid {
        grid-template-columns: 1fr;
      }

      .filter-actions {
        flex-direction: column;
        align-items: stretch;
      }

      .filter-group {
        flex-direction: column;
      }

      .filter-group .btn {
        width: 100%;
      }

      .section-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 5px;
      }

      .history-item {
        grid-template-columns: 1fr;
        gap: 10px;
      }

      .history-date {
        text-align: left;
      }
    }

    @media print {
      body {
        background: #ffffff;
        color: #000000;
      }

      .topbar,
      .filter-panel,
      .history-actions,
      .page-footer {
        display: none !important;
      }

      .page-shell {
        width: 100%;
        padding: 0;
      }

      .summary-item,
      .history-item {
        border-color: #999999;
        break-inside: avoid;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      *,
      *::before,
      *::after {
        scroll-behavior: auto !important;
        transition-duration: 0.01ms !important;
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
      }
    }
  </style>
</head>
<body>
  <div class="page-shell">
    <header class="topbar">
      <a class="wordmark" href="index.php">Peminjaman barang</a>
      <div class="topbar-actions">
        <nav class="main-nav" aria-label="Navigasi halaman">
          <a class="nav-link" href="dashboard.php">
            <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="5" rx="1.5"/><rect x="13" y="10" width="8" height="11" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/></svg>
            <span>Dashboard</span>
            <span class="nav-badge nav-badge--alert" data-badge="dashboard" hidden></span>
          </a>
          <a class="nav-link" href="index.php#rencana-pengembalian">
            <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2h6v2"/><path d="M9 11h6"/><path d="M9 15h4"/></svg>
            <span>Aktif</span>
            <span class="nav-badge" data-badge="active" hidden></span>
          </a>
          <a class="nav-link nav-link--primary" href="index.php">
            <span class="nav-icon-wrap" aria-hidden="true"><svg class="nav-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M5 12h14"/></svg></span>
            <span>Catat</span>
            <span class="nav-badge" data-badge="today" hidden></span>
          </a>
          <a class="nav-link" href="riwayatpeminjamanbarang.php" aria-current="page">
            <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="4" rx="1"/><path d="M5 8v11a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8"/><path d="M10 12h4"/></svg>
            <span>Riwayat</span>
            <span class="nav-badge" data-badge="history" hidden></span>
          </a>
          <a class="nav-link" href="absensi.php">
            <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="7" r="4"/><path d="M3 20v-1a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5v1"/><path d="m16 11 2 2 4-4"/></svg>
            <span>Absensi</span>
            <span class="nav-badge" data-badge="attendance" hidden></span>
          </a>
        </nav>
        <button class="theme-toggle" id="theme-toggle" type="button" aria-pressed="false">Mode gelap</button>
      </div>
    </header>

    <main id="atas">
      <section class="intro" aria-labelledby="page-title">
        <p class="draft-note">Data riwayat dibaca dari database MySQL.</p>
        <h1 id="page-title">Riwayat peminjaman barang</h1>
        <p class="intro-copy">Arsip barang yang sudah ditandai kembali, lengkap dengan status ketepatan waktu dan ekspor laporan admin.</p>
      </section>

      <section class="summary-strip" aria-label="Ringkasan riwayat peminjaman">
        <div class="summary-item">
          <span class="summary-label">Total selesai</span>
          <strong class="summary-value" id="stat-total">0</strong>
        </div>
        <div class="summary-item">
          <span class="summary-label">Tepat waktu</span>
          <strong class="summary-value is-ontime" id="stat-ontime">0</strong>
        </div>
        <div class="summary-item">
          <span class="summary-label">Terlambat</span>
          <strong class="summary-value is-late" id="stat-late">0</strong>
        </div>
        <div class="summary-item">
          <span class="summary-label">Total unit</span>
          <strong class="summary-value" id="stat-units">0</strong>
        </div>
      </section>

      <section class="filter-panel" aria-label="Filter dan ekspor riwayat">
        <div class="filter-grid">
          <div class="field field--search">
            <label for="search-input">Cari barang, pemilik, atau telepon</label>
            <input id="search-input" type="search" placeholder="Contoh: Proyektor atau 0812">
          </div>
          <div class="field">
            <label for="status-filter">Status kembali</label>
            <select id="status-filter">
              <option value="all">Semua status</option>
              <option value="ontime">Tepat waktu</option>
              <option value="late">Terlambat</option>
            </select>
          </div>
          <div class="field">
            <label for="date-from">Kembali dari</label>
            <input id="date-from" type="date">
          </div>
          <div class="field">
            <label for="date-to">Kembali sampai</label>
            <input id="date-to" type="date">
          </div>
          <div class="field">
            <label for="sort-order">Urutkan</label>
            <select id="sort-order">
              <option value="returned-desc">Terbaru kembali</option>
              <option value="returned-asc">Terlama kembali</option>
              <option value="name-asc">Nama barang (A-Z)</option>
            </select>
          </div>
        </div>

        <div class="filter-actions">
          <div class="filter-group">
            <button class="btn" id="reset-filters" type="button">Reset filter</button>
          </div>
          <div class="filter-group">
            <button class="btn btn--primary" id="export-csv" type="button">Ekspor CSV</button>
            <button class="btn" id="print-history" type="button">Cetak</button>
            <button class="btn btn--danger" id="clear-history" type="button">Hapus semua riwayat</button>
          </div>
        </div>
      </section>

      <section class="history-section" aria-labelledby="history-title">
        <div class="section-heading">
          <h2 id="history-title">Daftar arsip pengembalian</h2>
          <p id="history-count">Memuat catatan...</p>
        </div>

        <div id="history-content" aria-live="polite">
          <div class="state-box">
            <h3>Memuat riwayat peminjaman</h3>
            <p>Sedang membaca data catatan dari database.</p>
          </div>
        </div>
      </section>
    </main>

    <footer class="page-footer">
      Riwayat disinkronkan dengan halaman formulir melalui database MySQL.
    </footer>
  </div>

  <script>
    const THEME_KEY = "makasi_theme_v1";

    const themeToggle = document.querySelector("#theme-toggle");
    const searchInput = document.querySelector("#search-input");
    const statusFilter = document.querySelector("#status-filter");
    const dateFromInput = document.querySelector("#date-from");
    const dateToInput = document.querySelector("#date-to");
    const sortOrderSelect = document.querySelector("#sort-order");
    const resetFiltersBtn = document.querySelector("#reset-filters");
    const exportCsvBtn = document.querySelector("#export-csv");
    const printHistoryBtn = document.querySelector("#print-history");
    const clearHistoryBtn = document.querySelector("#clear-history");
    const historyContent = document.querySelector("#history-content");
    const historyCount = document.querySelector("#history-count");

    const statTotal = document.querySelector("#stat-total");
    const statOntime = document.querySelector("#stat-ontime");
    const statLate = document.querySelector("#stat-late");
    const statUnits = document.querySelector("#stat-units");

    let allEntries = [];
    let loadError = "";

    function applyTheme(theme) {
      const isDark = theme === "dark";
      document.documentElement.dataset.theme = isDark ? "dark" : "light";
      themeToggle.setAttribute("aria-pressed", String(isDark));
      themeToggle.textContent = isDark ? "Mode terang" : "Mode gelap";
    }

    function loadSavedTheme() {
      try {
        const saved = window.localStorage.getItem(THEME_KEY);
        if (saved === "dark" || saved === "light") {
          applyTheme(saved);
        }
      } catch {
        // Ignore storage errors
      }
    }

    async function api(action, body) {
      const options = body
        ? { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(body) }
        : undefined;
      const response = await fetch(`api.php?action=${encodeURIComponent(action)}`, options);
      const data = await response.json().catch(() => null);
      if (!response.ok || !data || data.error) {
        throw new Error((data && data.error) || "Permintaan ke server gagal.");
      }
      return data;
    }

    async function loadEntries() {
      loadError = "";
      try {
        allEntries = await api("entries");
      } catch (error) {
        allEntries = [];
        loadError = error.message;
      }
    }

    function parseLocalDate(value) {
      const [year, month, day] = String(value).split("-").map(Number);
      return new Date(year, month - 1, day);
    }

    function formatDate(value) {
      if (!value) return "-";
      const date = parseLocalDate(value);
      if (Number.isNaN(date.getTime())) return "-";
      return new Intl.DateTimeFormat("id-ID", {
        day: "numeric",
        month: "long",
        year: "numeric"
      }).format(date);
    }

    function daysLate(entry) {
      if (!entry.returnedDate || !entry.returnDate) return 0;
      const returned = parseLocalDate(entry.returnedDate);
      const planned = parseLocalDate(entry.returnDate);
      if (Number.isNaN(returned.getTime()) || Number.isNaN(planned.getTime())) return 0;
      const diffMs = returned.getTime() - planned.getTime();
      return Math.max(0, Math.round(diffMs / 86400000));
    }

    function normalizeWhatsAppUrl(phone, entry) {
      const digits = String(phone || "").replace(/\D/g, "");
      if (!digits) return "";
      const international = digits.startsWith("0")
        ? `62${digits.slice(1)}`
        : digits.startsWith("62")
          ? digits
          : `62${digits}`;
      const message = `Halo ${entry.owner}, konfirmasi terkait arsip peminjaman barang "${entry.name}" (${entry.quantity} unit) yang dikembalikan pada ${formatDate(entry.returnedDate)}.`;
      return `https://wa.me/${international}?text=${encodeURIComponent(message)}`;
    }

    function escapeHtml(value) {
      return String(value).replace(/[&<>"']/g, (character) => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
      })[character]);
    }

    function getReturnedEntries() {
      return allEntries.filter((entry) => Boolean(entry && entry.returnedDate));
    }

    function getFilteredEntries(returnedEntries) {
      const query = searchInput.value.trim().toLowerCase();
      const status = statusFilter.value;
      const dateFrom = dateFromInput.value;
      const dateTo = dateToInput.value;
      const sortOrder = sortOrderSelect.value;

      const filtered = returnedEntries.filter((entry) => {
        if (query) {
          const haystack = `${entry.name || ""} ${entry.owner || ""} ${entry.phone || ""}`.toLowerCase();
          if (!haystack.includes(query)) return false;
        }
        const lateDays = daysLate(entry);
        if (status === "ontime" && lateDays > 0) return false;
        if (status === "late" && lateDays === 0) return false;
        if (dateFrom && entry.returnedDate < dateFrom) return false;
        if (dateTo && entry.returnedDate > dateTo) return false;
        return true;
      });

      filtered.sort((a, b) => {
        if (sortOrder === "returned-asc") {
          return String(a.returnedDate).localeCompare(String(b.returnedDate));
        }
        if (sortOrder === "name-asc") {
          return String(a.name || "").localeCompare(String(b.name || ""), "id-ID");
        }
        return String(b.returnedDate).localeCompare(String(a.returnedDate));
      });

      return filtered;
    }

    function hasActiveFilters() {
      return Boolean(
        searchInput.value.trim() ||
        statusFilter.value !== "all" ||
        dateFromInput.value ||
        dateToInput.value ||
        sortOrderSelect.value !== "returned-desc"
      );
    }

    function updateSummary(returnedEntries) {
      const total = returnedEntries.length;
      const lateCount = returnedEntries.filter((entry) => daysLate(entry) > 0).length;
      const ontimeCount = total - lateCount;
      const totalUnits = returnedEntries.reduce((sum, entry) => sum + (Number(entry.quantity) || 0), 0);

      statTotal.textContent = String(total);
      statOntime.textContent = String(ontimeCount);
      statLate.textContent = String(lateCount);
      statUnits.textContent = String(totalUnits);
    }

    async function updateNavBadges() {
      let counts;
      try {
        counts = await api("counts");
      } catch {
        counts = { dashboard: 0, active: 0, today: 0, history: 0, attendance: 0 };
      }
      document.querySelectorAll("[data-badge]").forEach((badge) => {
        const value = counts[badge.dataset.badge] || 0;
        if (value > 0) {
          badge.textContent = value > 99 ? "99+" : String(value);
          badge.hidden = false;
        } else {
          badge.hidden = true;
          badge.textContent = "";
        }
      });
    }

    function renderHistory() {
      updateNavBadges();
      if (loadError) {
        updateSummary([]);
        historyCount.textContent = "Gagal memuat data";
        exportCsvBtn.disabled = true;
        printHistoryBtn.disabled = true;
        clearHistoryBtn.disabled = true;
        resetFiltersBtn.disabled = !hasActiveFilters();
        historyContent.innerHTML = `
          <div class="state-box is-error" role="alert">
            <h3>Riwayat tidak dapat dimuat</h3>
            <p>${escapeHtml(loadError)}</p>
          </div>`;
        return;
      }

      const returnedEntries = getReturnedEntries();
      updateSummary(returnedEntries);

      const filtered = getFilteredEntries(returnedEntries);
      resetFiltersBtn.disabled = !hasActiveFilters();
      exportCsvBtn.disabled = filtered.length === 0;
      printHistoryBtn.disabled = filtered.length === 0;
      clearHistoryBtn.disabled = returnedEntries.length === 0;

      if (returnedEntries.length === 0) {
        historyCount.textContent = "0 catatan selesai";
        historyContent.innerHTML = `
          <div class="state-box">
            <h3>Belum ada riwayat pengembalian</h3>
            <p>Barang yang ditandai "Tandai Dikembalikan" di halaman utama akan tercatat di sini.</p>
            <a class="btn btn--primary" href="index.php">Buka halaman peminjaman</a>
          </div>`;
        return;
      }

      if (filtered.length === 0) {
        historyCount.textContent = `0 dari ${returnedEntries.length} catatan`;
        historyContent.innerHTML = `
          <div class="state-box">
            <h3>Tidak ada riwayat yang cocok</h3>
            <p>Ubah kata kunci pencarian, status, atau rentang tanggal untuk melihat catatan lain.</p>
            <button class="btn" type="button" data-action="reset-inline">Reset filter</button>
          </div>`;
        return;
      }

      historyCount.textContent = `Menampilkan ${filtered.length} dari ${returnedEntries.length} catatan`;

      const itemsHtml = filtered.map((entry) => {
        const lateDays = daysLate(entry);
        const isLate = lateDays > 0;
        const statusText = isLate ? `Terlambat ${lateDays} hari` : "Tepat waktu";
        const waUrl = normalizeWhatsAppUrl(entry.phone, entry);
        const imageHtml = entry.imageUrl
          ? `<img class="history-thumb" src="${escapeHtml(entry.imageUrl)}" alt="" width="48" height="48">`
          : "";

        return `
          <li class="history-item">
            <div class="history-main">
              ${imageHtml}
              <h3>${escapeHtml(entry.name)}</h3>
              <p class="history-meta">${Number(entry.quantity) || 1} barang · Pemilik: ${escapeHtml(entry.owner)} · Telp: ${escapeHtml(entry.phone)}</p>
              <p class="history-meta">Dipinjam ${formatDate(entry.borrowDate)} · Rencana ${formatDate(entry.returnDate)}</p>
              ${entry.purpose ? `<p class="history-note"><strong>Keperluan:</strong> ${escapeHtml(entry.purpose)}</p>` : ""}
              ${entry.condition ? `<p class="history-note"><strong>Kondisi:</strong> ${escapeHtml(entry.condition)}</p>` : ""}
              <div class="history-actions">
                ${waUrl ? `<a class="btn" href="${waUrl}" target="_blank" rel="noopener noreferrer">Chat WA</a>` : ""}
                <button class="btn" type="button" data-action="restore" data-entry-id="${entry.id}">Kembalikan ke aktif</button>
                <button class="btn btn--danger" type="button" data-action="delete" data-entry-id="${entry.id}">Hapus</button>
              </div>
            </div>
            <div class="history-date">
              <span class="history-date-label">Dikembalikan</span>
              <time datetime="${escapeHtml(entry.returnedDate)}">${formatDate(entry.returnedDate)}</time>
              <span class="status${isLate ? " is-late" : ""}">${statusText}</span>
            </div>
          </li>`;
      }).join("");

      historyContent.innerHTML = `<ul class="history-list">${itemsHtml}</ul>`;
    }

    function resetFilters() {
      searchInput.value = "";
      statusFilter.value = "all";
      dateFromInput.value = "";
      dateToInput.value = "";
      sortOrderSelect.value = "returned-desc";
      renderHistory();
    }

    function exportCsv() {
      const rows = getFilteredEntries(getReturnedEntries());
      if (rows.length === 0) return;

      const headers = [
        "Nama Barang",
        "Jumlah",
        "Nama Pemilik",
        "Nomor Telepon",
        "Tanggal Dipinjam",
        "Rencana Pengembalian",
        "Tanggal Dikembalikan",
        "Status",
        "Keperluan",
        "Kondisi"
      ];

      const escapeCsv = (value) => {
        const text = String(value ?? "").replace(/"/g, '""');
        return `"${text}"`;
      };

      const lines = [
        headers.map(escapeCsv).join(","),
        ...rows.map((entry) => {
          const lateDays = daysLate(entry);
          const status = lateDays > 0 ? `Terlambat ${lateDays} hari` : "Tepat waktu";
          return [
            entry.name,
            entry.quantity,
            entry.owner,
            entry.phone,
            entry.borrowDate,
            entry.returnDate,
            entry.returnedDate,
            status,
            entry.purpose || "",
            entry.condition || ""
          ].map(escapeCsv).join(",");
        })
      ];

      const blob = new Blob(["\uFEFF" + lines.join("\r\n")], { type: "text/csv;charset=utf-8;" });
      const url = URL.createObjectURL(blob);
      const link = document.createElement("a");
      link.href = url;
      link.download = `riwayat-peminjaman-${new Date().toISOString().slice(0, 10)}.csv`;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(url);
    }

    [searchInput, statusFilter, dateFromInput, dateToInput, sortOrderSelect].forEach((control) => {
      control.addEventListener("input", renderHistory);
      control.addEventListener("change", renderHistory);
    });

    resetFiltersBtn.addEventListener("click", resetFilters);
    exportCsvBtn.addEventListener("click", exportCsv);
    printHistoryBtn.addEventListener("click", () => window.print());

    clearHistoryBtn.addEventListener("click", async () => {
      const returnedCount = getReturnedEntries().length;
      if (returnedCount === 0) return;
      if (!window.confirm(`Hapus permanen seluruh ${returnedCount} catatan riwayat pengembalian?`)) return;
      try {
        await api("entry.clear_history");
      } catch (error) {
        window.alert(error.message);
        return;
      }
      allEntries = allEntries.filter((entry) => !entry.returnedDate);
      renderHistory();
      updateNavBadges();
    });

    historyContent.addEventListener("click", async (event) => {
      if (!(event.target instanceof Element)) return;
      const actionBtn = event.target.closest("button[data-action]");
      if (!actionBtn) return;

      const action = actionBtn.dataset.action;
      if (action === "reset-inline") {
        resetFilters();
        return;
      }

      const entryId = Number(actionBtn.dataset.entryId);
      const entryIndex = allEntries.findIndex((item) => Number(item.id) === entryId);
      if (entryIndex === -1) return;

      const entry = allEntries[entryIndex];
      if (action === "restore") {
        try {
          const updated = await api("entry.restore", { id: entry.id });
          entry.returnedDate = updated.returnedDate;
        } catch (error) {
          window.alert(error.message);
          return;
        }
        renderHistory();
        updateNavBadges();
      } else if (action === "delete") {
        if (!window.confirm(`Hapus permanen riwayat "${entry.name}"?`)) return;
        try {
          await api("entry.delete", { id: entry.id });
        } catch (error) {
          window.alert(error.message);
          return;
        }
        allEntries.splice(entryIndex, 1);
        renderHistory();
        updateNavBadges();
      }
    });

    themeToggle.addEventListener("click", () => {
      const nextTheme = document.documentElement.dataset.theme === "dark" ? "light" : "dark";
      applyTheme(nextTheme);
      try {
        window.localStorage.setItem(THEME_KEY, nextTheme);
      } catch {
        // Ignore storage errors
      }
    });

    window.addEventListener("storage", (event) => {
      if (event.key === THEME_KEY && (event.newValue === "dark" || event.newValue === "light")) {
        applyTheme(event.newValue);
      }
    });

    loadSavedTheme();

    (async () => {
      await loadEntries();
      renderHistory();
    })();
  </script>
</body>
</html>
