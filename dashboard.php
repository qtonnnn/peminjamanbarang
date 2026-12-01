<!doctype html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f5f2e9">
  <title>Dashboard Peminjaman Barang</title>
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

    a,
    button {
      cursor: pointer;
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

    button {
      font: inherit;
    }

    button,
    input,
    select,
    textarea {
      font-family: var(--font-interface);
    }

    button:disabled {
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
      gap: 16px;
      min-height: 48px;
      border-bottom: 1px solid var(--line);
      padding-bottom: 14px;
    }

    .wordmark {
      display: inline-flex;
      align-items: center;
      flex: 0 0 auto;
      min-height: 44px;
      color: var(--ink);
      font-size: 0.96rem;
      font-weight: 750;
      letter-spacing: -0.02em;
      text-decoration: none;
    }

    .topbar-actions {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 18px;
      min-width: 0;
    }

    .topbar nav {
      display: flex;
      flex-wrap: wrap;
      justify-content: flex-end;
      gap: 8px 16px;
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

    .data-note {
      margin: 0 0 10px;
      color: var(--ink-muted);
      font-size: 0.84rem;
    }

    .app-status {
      margin: 0 0 12px;
      color: var(--rust);
      font-size: 0.88rem;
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
      margin-bottom: 32px;
    }

    .summary-item {
      min-width: 0;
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

    .summary-value.is-due {
      color: var(--rust);
    }

    .attendance-section {
      margin-bottom: 32px;
      border-top: 1px solid var(--line);
      padding-top: 20px;
    }

    .attendance-heading {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 14px;
    }

    .attendance-heading h2 {
      margin: 0 0 3px;
      font-size: 1.2rem;
      letter-spacing: -0.02em;
    }

    .attendance-heading p {
      margin: 0;
      color: var(--ink-muted);
      font-size: 0.88rem;
    }

    .attendance-summary {
      display: grid;
      grid-template-columns: minmax(0, 1.3fr) repeat(3, minmax(0, 1fr));
      border: 1px solid var(--line);
      border-radius: 7px;
      background: var(--surface);
    }

    .attendance-feature,
    .attendance-stat {
      min-width: 0;
      padding: 12px 16px;
    }

    .attendance-feature {
      border-radius: 6px 0 0 6px;
      background: var(--green-soft);
    }

    .attendance-feature span,
    .attendance-stat span {
      display: block;
      color: var(--ink-muted);
      font-size: 0.82rem;
      font-weight: 600;
      overflow-wrap: anywhere;
    }

    .attendance-feature strong,
    .attendance-stat strong {
      display: block;
      margin-top: 3px;
      font-size: 1.35rem;
      font-weight: 750;
      line-height: 1.2;
    }

    .attendance-feature strong {
      color: var(--green);
      font-size: 1.7rem;
    }

    .attendance-stat {
      border-left: 1px solid var(--line);
    }

    .attendance-footnote {
      margin: 8px 0 0;
      color: var(--ink-muted);
      font-size: 0.8rem;
    }

    .dashboard-grid {
      display: grid;
      grid-template-columns: minmax(0, 1.65fr) minmax(220px, 0.85fr);
      align-items: start;
      gap: 34px;
    }

    .primary-section {
      min-width: 0;
      border-top: 2px solid var(--green);
      padding-top: 20px;
    }

    .section-heading {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 14px;
      margin-bottom: 16px;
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
      text-align: right;
    }

    .loan-list,
    .returned-list,
    .quick-links {
      margin: 0;
      padding: 0;
      list-style: none;
    }

    .loan-item {
      display: grid;
      grid-template-columns: minmax(0, 1fr) auto;
      align-items: start;
      gap: 16px;
      border-bottom: 1px solid var(--line);
      padding: 16px 0;
    }

    .loan-item:first-child {
      padding-top: 4px;
    }

    .loan-main {
      min-width: 0;
    }

    .loan-item h3 {
      overflow-wrap: anywhere;
      margin: 0 0 4px;
      font-size: 1.02rem;
    }

    .loan-meta {
      margin: 0;
      color: var(--ink-muted);
      font-size: 0.88rem;
      overflow-wrap: anywhere;
    }

    .loan-date {
      min-width: 145px;
      text-align: right;
    }

    .loan-date time {
      display: block;
      font-weight: 700;
    }

    .status {
      display: inline-block;
      margin-top: 4px;
      color: var(--green);
      font-size: 0.82rem;
      font-weight: 700;
    }

    .status.is-late {
      color: var(--rust);
    }

    .status.is-due {
      color: var(--rust);
    }

    .state-box {
      border: 1px dashed var(--line);
      border-radius: 7px;
      padding: 24px 18px;
      background: var(--surface);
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

    .btn:hover {
      border-color: var(--green);
      background: var(--surface-muted);
      color: var(--ink);
    }

    .btn:active {
      border-color: var(--rust);
    }

    .btn--primary {
      border-color: var(--green);
      background: var(--green);
      color: #fffefa;
    }

    :root[data-theme="dark"] .btn--primary {
      color: #17231d;
    }

    .btn--primary:hover {
      border-color: var(--green-hover);
      background: var(--green-hover);
      color: var(--surface);
    }

    .section-link {
      display: inline-flex;
      align-items: center;
      min-height: 44px;
      margin-top: 16px;
      font-size: 0.9rem;
      font-weight: 650;
      text-underline-offset: 4px;
    }

    .side-stack {
      display: grid;
      gap: 30px;
    }

    .side-section {
      min-width: 0;
    }

    .side-section h2 {
      margin: 0 0 12px;
      font-size: 1.12rem;
      letter-spacing: -0.02em;
    }

    .quick-links {
      border-top: 1px solid var(--line);
    }

    .quick-links li {
      border-bottom: 1px solid var(--line);
    }

    .quick-links a {
      display: block;
      min-height: 52px;
      padding: 12px 4px;
      font-weight: 680;
      text-decoration: none;
    }

    .quick-links a:hover {
      background: var(--surface-muted);
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    .returned-list li {
      border-top: 1px solid var(--line);
      padding: 10px 0;
    }

    .returned-list time {
      display: block;
      color: var(--ink-muted);
      font-size: 0.8rem;
    }

    .returned-list strong {
      display: block;
      overflow-wrap: anywhere;
      font-size: 0.92rem;
    }

    .returned-list span {
      display: block;
      color: var(--ink-muted);
      font-size: 0.84rem;
      overflow-wrap: anywhere;
    }

    .side-empty {
      margin-bottom: 0;
      color: var(--ink-muted);
      font-size: 0.9rem;
    }

    .page-footer {
      margin-top: 36px;
      border-top: 1px solid var(--line);
      padding-top: 15px;
      color: var(--ink-muted);
      font-size: 0.82rem;
    }

    @media (max-width: 780px) {
      .summary-strip {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }

      .attendance-summary {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }

      .attendance-stat:nth-child(3),
      .attendance-stat:nth-child(4) {
        border-top: 1px solid var(--line);
      }

      .attendance-stat:nth-child(3) {
        border-left: 0;
      }

      .dashboard-grid {
        grid-template-columns: minmax(0, 1.35fr) minmax(190px, 0.85fr);
        gap: 24px;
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
        gap: 8px;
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

      .attendance-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 8px;
      }

      .dashboard-grid {
        grid-template-columns: 1fr;
        gap: 30px;
      }

      .side-stack {
        gap: 24px;
      }

      .section-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 5px;
      }

      .section-heading p {
        text-align: left;
      }

      .loan-item {
        grid-template-columns: minmax(0, 1fr);
        gap: 6px;
      }

      .loan-date {
        text-align: left;
      }
    }

    @media (max-width: 360px) {
      .page-shell {
        width: min(100% - 20px, 520px);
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
      <a class="wordmark" href="dashboard.php">Peminjaman barang</a>
      <div class="topbar-actions">
        <nav class="main-nav" aria-label="Navigasi halaman">
          <a class="nav-link" href="dashboard.php" aria-current="page">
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
          <a class="nav-link" href="riwayatpeminjamanbarang.php">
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
        <p class="data-note">Data dibaca dari database MySQL.</p>
        <p class="app-status" id="app-status" role="status" aria-live="polite" hidden></p>
        <h1 id="page-title">Ringkasan peminjaman</h1>
        <p class="intro-copy">Pantau barang yang masih dipinjam dan tanggal pengembaliannya.</p>
      </section>

      <section class="summary-strip" aria-label="Ringkasan status peminjaman">
        <div class="summary-item">
          <span class="summary-label">Masih dipinjam</span>
          <strong class="summary-value" id="stat-active">0</strong>
        </div>
        <div class="summary-item">
          <span class="summary-label">Jatuh tempo hari ini</span>
          <strong class="summary-value is-due" id="stat-due-today">0</strong>
        </div>
        <div class="summary-item">
          <span class="summary-label">Terlambat</span>
          <strong class="summary-value is-late" id="stat-overdue">0</strong>
        </div>
        <div class="summary-item">
          <span class="summary-label">Sudah dikembalikan</span>
          <strong class="summary-value" id="stat-returned">0</strong>
        </div>
      </section>

      <section class="attendance-section" aria-labelledby="attendance-title">
        <div class="attendance-heading">
          <div>
            <h2 id="attendance-title">Kehadiran hari ini</h2>
            <p>Rekap catatan dari semua sesi</p>
          </div>
          <a class="btn" href="absensi.php">Buka absensi</a>
        </div>
        <div id="attendance-content" aria-live="polite">
          <div class="state-box" role="status">
            <h3>Memuat ringkasan absensi</h3>
            <p>Sedang membaca catatan kehadiran hari ini.</p>
          </div>
        </div>
      </section>

      <div class="dashboard-grid">
        <section class="primary-section" aria-labelledby="active-title">
          <div class="section-heading">
            <h2 id="active-title">Pengembalian terdekat</h2>
            <p id="active-count">Memuat data...</p>
          </div>
          <div id="active-content" aria-live="polite">
            <div class="state-box" role="status">
              <h3>Memuat data peminjaman</h3>
              <p>Sedang membaca catatan dari database.</p>
            </div>
          </div>
        </section>

        <aside class="side-stack" aria-label="Akses dan pengembalian terbaru">
          <section class="side-section" aria-labelledby="quick-links-title">
            <h2 id="quick-links-title">Akses cepat</h2>
            <ul class="quick-links">
              <li><a href="index.php#form-peminjaman">Catat peminjaman</a></li>
              <li><a href="riwayatpeminjamanbarang.php">Buka riwayat pengembalian</a></li>
              <li><a href="absensi.php">Buka absensi sie perlengkapan</a></li>
            </ul>
          </section>

          <section class="side-section" aria-labelledby="returned-title">
            <h2 id="returned-title">Terakhir dikembalikan</h2>
            <div id="returned-content" aria-live="polite">
              <p class="side-empty">Memuat data...</p>
            </div>
            <a class="section-link" href="riwayatpeminjamanbarang.php">Lihat seluruh riwayat</a>
          </section>
        </aside>
      </div>
    </main>

    <footer class="page-footer">
      Ringkasan mengikuti catatan pada database MySQL. Buka halaman riwayat untuk mencari atau mengekspor arsip.
    </footer>
  </div>

  <script>
    const THEME_KEY = "makasi_theme_v1";
    const themeToggle = document.querySelector("#theme-toggle");
    const appStatus = document.querySelector("#app-status");
    const attendanceContent = document.querySelector("#attendance-content");
    const activeCount = document.querySelector("#active-count");
    const activeContent = document.querySelector("#active-content");
    const returnedContent = document.querySelector("#returned-content");
    const statActive = document.querySelector("#stat-active");
    const statDueToday = document.querySelector("#stat-due-today");
    const statOverdue = document.querySelector("#stat-overdue");
    const statReturned = document.querySelector("#stat-returned");
    let entries = [];
    let attendanceRecords = [];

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

    async function loadData() {
      const [entryList, attendanceList] = await Promise.all([api("entries"), api("attendance")]);
      entries = entryList;
      attendanceRecords = attendanceList;
    }

    function applyTheme(theme) {
      const isDark = theme === "dark";
      document.documentElement.dataset.theme = isDark ? "dark" : "light";
      themeToggle.setAttribute("aria-pressed", String(isDark));
      themeToggle.textContent = isDark ? "Mode terang" : "Mode gelap";
    }

    function loadSavedTheme() {
      try {
        const saved = window.localStorage.getItem(THEME_KEY);
        if (saved === "dark" || saved === "light") applyTheme(saved);
      } catch {
        // The current page remains usable when browser storage is unavailable.
      }
    }

    function localDateString(date = new Date()) {
      const year = date.getFullYear();
      const month = String(date.getMonth() + 1).padStart(2, "0");
      const day = String(date.getDate()).padStart(2, "0");
      return `${year}-${month}-${day}`;
    }

    function parseLocalDate(value) {
      const [year, month, day] = value.split("-").map(Number);
      return new Date(year, month - 1, day);
    }

    function formatDate(value) {
      return new Intl.DateTimeFormat("id-ID", {
        day: "numeric",
        month: "long",
        year: "numeric"
      }).format(parseLocalDate(value));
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

    function renderError() {
      activeCount.textContent = "Gagal memuat data";
      statActive.textContent = "-";
      statDueToday.textContent = "-";
      statOverdue.textContent = "-";
      statReturned.textContent = "-";
      activeContent.innerHTML = `
        <div class="state-box is-error" role="alert">
          <h3>Data peminjaman tidak dapat dibaca</h3>
          <p>Periksa koneksi server dan database MySQL. Data yang gagal dimuat tidak ditampilkan sebagai ringkasan.</p>
          <a class="btn" href="index.php">Buka formulir peminjaman</a>
        </div>`;
      returnedContent.innerHTML = '<p class="side-empty">Riwayat tidak tersedia saat data gagal dibaca.</p>';
    }

    function renderAttendanceSummary() {
      try {
        const today = localDateString();
        const todayRecords = attendanceRecords.filter((record) => record.date === today);

        if (todayRecords.length === 0) {
          attendanceContent.innerHTML = `
            <div class="state-box">
              <h3>Belum ada catatan absensi hari ini</h3>
              <p>Catatan dari semua sesi pada hari ini akan muncul di sini.</p>
            </div>`;
          return;
        }

        const presentCount = todayRecords.filter((record) => record.status === "Hadir").length;
        const lateOrExcusedCount = todayRecords.filter(
          (record) => record.status === "Terlambat" || record.status === "Izin"
        ).length;
        const absentCount = todayRecords.filter((record) => record.status === "Tidak hadir").length;

        attendanceContent.innerHTML = `
          <div class="attendance-summary" role="group" aria-label="Ringkasan catatan absensi semua sesi">
            <div class="attendance-feature">
              <span>Hadir</span>
              <strong>${presentCount}</strong>
            </div>
            <div class="attendance-stat">
              <span>Catatan hari ini</span>
              <strong>${todayRecords.length}</strong>
            </div>
            <div class="attendance-stat">
              <span>Terlambat / izin</span>
              <strong>${lateOrExcusedCount}</strong>
            </div>
            <div class="attendance-stat">
              <span>Tidak hadir</span>
              <strong>${absentCount}</strong>
            </div>
          </div>
          <p class="attendance-footnote">Angka dihitung per catatan, digabung dari semua sesi. Total termasuk status belum dicek.</p>`;
      } catch {
        attendanceContent.innerHTML = `
          <div class="state-box is-error" role="alert">
            <h3>Ringkasan absensi tidak dapat dimuat</h3>
            <p>Data absensi gagal dimuat dari server.</p>
          </div>`;
      }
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

    function renderDashboard() {
      updateNavBadges();
      renderAttendanceSummary();

      const today = localDateString();
      const activeEntries = entries
        .filter((entry) => !entry.returnedDate)
        .sort((a, b) => a.returnDate.localeCompare(b.returnDate));
      const returnedEntries = entries
        .filter((entry) => Boolean(entry.returnedDate))
        .sort((a, b) => b.returnedDate.localeCompare(a.returnedDate));
      const dueTodayCount = activeEntries.filter((entry) => entry.returnDate === today).length;
      const overdueCount = activeEntries.filter((entry) => entry.returnDate < today).length;

      statActive.textContent = String(activeEntries.length);
      statDueToday.textContent = String(dueTodayCount);
      statOverdue.textContent = String(overdueCount);
      statReturned.textContent = String(returnedEntries.length);
      activeCount.textContent = `${activeEntries.length} catatan aktif`;

      if (activeEntries.length === 0) {
        activeContent.innerHTML = entries.length === 0
          ? `
            <div class="state-box">
              <h3>Belum ada catatan peminjaman</h3>
              <p>Peminjaman yang dicatat akan muncul di sini beserta rencana pengembaliannya.</p>
              <a class="btn btn--primary" href="index.php#form-peminjaman">Catat peminjaman</a>
            </div>`
          : `
            <div class="state-box">
              <h3>Tidak ada barang yang masih dipinjam</h3>
              <p>Semua catatan yang tersimpan sudah ditandai dikembalikan.</p>
              <a class="btn" href="riwayatpeminjamanbarang.php">Buka riwayat pengembalian</a>
            </div>`;
      } else {
        const items = activeEntries.slice(0, 6).map((entry) => {
          const isLate = entry.returnDate < today;
          const isDueToday = entry.returnDate === today;
          const status = isLate ? "Terlambat" : isDueToday ? "Jatuh tempo hari ini" : "Belum jatuh tempo";
          const statusClass = isLate ? "is-late" : isDueToday ? "is-due" : "";
          return `
            <li class="loan-item">
              <div class="loan-main">
                <h3>${escapeHtml(entry.name)}</h3>
                <p class="loan-meta">${Number(entry.quantity)} unit · Pemilik: ${escapeHtml(entry.owner)}</p>
              </div>
              <div class="loan-date">
                <time datetime="${entry.returnDate}">${formatDate(entry.returnDate)}</time>
                <span class="status${statusClass ? ` ${statusClass}` : ""}">${status}</span>
              </div>
            </li>`;
        }).join("");

        activeContent.innerHTML = `
          <ul class="loan-list">${items}</ul>
          <a class="section-link" href="index.php#rencana-pengembalian">Buka daftar peminjaman aktif</a>`;
      }

      if (returnedEntries.length === 0) {
        returnedContent.innerHTML = '<p class="side-empty">Belum ada barang yang ditandai dikembalikan.</p>';
      } else {
        const items = returnedEntries.slice(0, 3).map((entry) => `
          <li>
            <time datetime="${entry.returnedDate}">${formatDate(entry.returnedDate)}</time>
            <strong>${escapeHtml(entry.name)}</strong>
            <span>${Number(entry.quantity)} unit · ${escapeHtml(entry.owner)}</span>
          </li>`).join("");
        returnedContent.innerHTML = `<ul class="returned-list">${items}</ul>`;
      }
    }

    loadSavedTheme();

    (async () => {
      try {
        await loadData();
      } catch (error) {
        updateNavBadges();
        renderError();
        return;
      }
      renderDashboard();
    })();

    themeToggle.addEventListener("click", () => {
      const nextTheme = document.documentElement.dataset.theme === "dark" ? "light" : "dark";
      applyTheme(nextTheme);
      try {
        window.localStorage.setItem(THEME_KEY, nextTheme);
        appStatus.hidden = true;
        appStatus.textContent = "";
      } catch {
        appStatus.textContent = "Tema berubah di halaman ini, tetapi preferensinya tidak dapat disimpan.";
        appStatus.hidden = false;
      }
    });

    window.addEventListener("storage", (event) => {
      if (event.key === THEME_KEY) {
        applyTheme(event.newValue === "dark" ? "dark" : "light");
      }
    });
  </script>
</body>
</html>
