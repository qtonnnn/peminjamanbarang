<!doctype html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f5f2e9">
  <title>Absensi Sie Perlengkapan</title>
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
    textarea,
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
      max-width: 620px;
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

    .session-bar {
      display: grid;
      grid-template-columns: 1fr 1.2fr auto;
      align-items: end;
      gap: 14px;
      border: 1px solid var(--line);
      border-radius: 10px;
      padding: clamp(16px, 3vw, 22px);
      background: var(--surface);
      margin-bottom: 20px;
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

    .summary-value.is-present {
      color: var(--green);
    }

    .summary-value.is-absent {
      color: var(--rust);
    }

    .qr-grid {
      display: grid;
      grid-template-columns: 1.15fr 1fr;
      gap: 20px;
      margin-bottom: 28px;
    }

    .panel-box {
      border: 1px solid var(--line);
      border-radius: 10px;
      padding: clamp(16px, 3vw, 22px);
      background: var(--surface);
    }

    .panel-box h2 {
      margin: 0 0 6px;
      font-size: 1.15rem;
      letter-spacing: -0.02em;
    }

    .panel-copy {
      margin: 0 0 14px;
      color: var(--ink-muted);
      font-size: 0.88rem;
    }

    .qr-preview {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 16px;
      margin-top: 14px;
      border-top: 1px solid var(--line);
      padding-top: 14px;
    }

    .qr-canvas-box {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 156px;
      height: 156px;
      padding: 8px;
      border: 1px solid var(--line);
      border-radius: 6px;
      background: #ffffff;
      flex: 0 0 auto;
    }

    .qr-canvas-box {
      appearance: none;
      cursor: pointer;
    }

    .qr-canvas-box:hover {
      border-color: var(--green);
    }

    .qr-canvas-box svg {
      width: 100%;
      height: 100%;
      display: block;
    }

    .qr-meta {
      min-width: 0;
      flex: 1 1 180px;
    }

    .qr-url {
      margin: 0 0 10px;
      color: var(--ink-muted);
      font-size: 0.8rem;
      word-break: break-all;
    }

    .qr-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }

    .qr-actions .btn {
      flex: 1 1 150px;
    }

    .qr-dialog {
      width: min(92vw, 620px);
      border: 1px solid var(--line);
      border-radius: 12px;
      padding: 0;
      background: var(--surface);
      color: var(--ink);
    }

    .qr-dialog::backdrop {
      background: rgba(23, 35, 29, 0.78);
    }

    .qr-dialog-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      border-bottom: 1px solid var(--line);
      padding: 14px 18px;
    }

    .qr-dialog-header h2 {
      margin: 0;
      font-size: 1.1rem;
    }

    .qr-dialog-body {
      display: grid;
      gap: 14px;
      padding: 18px;
      text-align: center;
    }

    .qr-dialog-canvas {
      display: flex;
      align-items: center;
      justify-content: center;
      width: min(68vw, 420px);
      aspect-ratio: 1;
      margin-inline: auto;
      border: 1px solid var(--line);
      border-radius: 8px;
      background: #ffffff;
      padding: 14px;
    }

    .qr-dialog-canvas svg {
      width: 100%;
      height: 100%;
    }

    .qr-dialog-info {
      margin: 0;
      color: var(--ink-muted);
      font-size: 0.92rem;
    }

    .roster-form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-bottom: 12px;
    }

    .roster-list {
      margin: 14px 0 0;
      padding: 0;
      list-style: none;
      border-top: 1px solid var(--line);
      max-height: 220px;
      overflow-y: auto;
    }

    .roster-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      border-bottom: 1px solid var(--line);
      padding: 8px 0;
      font-size: 0.88rem;
    }

    .roster-item strong {
      display: block;
    }

    .roster-item span {
      display: block;
      color: var(--ink-muted);
      font-size: 0.8rem;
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
    }

    .form-panel {
      border: 1px solid var(--line);
      border-radius: 10px;
      padding: clamp(18px, 3.5vw, 28px);
      background: var(--surface);
      margin-bottom: 28px;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px 20px;
    }

    .field {
      min-width: 0;
    }

    .field--wide {
      grid-column: 1 / -1;
    }

    .field label {
      display: block;
      margin-bottom: 6px;
      color: var(--ink);
      font-size: 0.88rem;
      font-weight: 680;
    }

    .required-mark {
      color: var(--rust);
    }

    .field-hint {
      color: var(--ink-muted);
      font-size: 0.82rem;
      font-weight: 400;
    }

    .field input,
    .field select,
    .field textarea {
      width: 100%;
      min-height: 44px;
      border: 1px solid var(--line);
      border-radius: 5px;
      padding: 8px 11px;
      background: var(--surface);
      color: var(--ink);
    }

    .field textarea {
      min-height: 76px;
      resize: vertical;
    }

    .field input:hover:not(:disabled),
    .field select:hover:not(:disabled),
    .field textarea:hover:not(:disabled) {
      border-color: var(--green);
    }

    .form-footer {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      margin-top: 20px;
      border-top: 1px solid var(--line);
      padding-top: 16px;
    }

    .privacy-note {
      margin: 0;
      color: var(--ink-muted);
      font-size: 0.83rem;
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

    .attendance-section {
      border-top: 2px solid var(--green);
      padding-top: 24px;
      margin-bottom: 28px;
    }

    .toolbar {
      display: flex;
      flex-wrap: wrap;
      align-items: end;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 18px;
    }

    .toolbar-filters {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      flex: 1 1 340px;
    }

    .toolbar-filters .field {
      flex: 1 1 180px;
    }

    .toolbar-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }

    .attendance-list {
      display: grid;
      gap: 10px;
      margin: 0;
      padding: 0;
      list-style: none;
    }

    .attendance-item {
      display: grid;
      grid-template-columns: minmax(0, 1fr) auto;
      align-items: start;
      gap: 16px;
      border: 1px solid var(--line);
      border-radius: 7px;
      padding: 16px 18px;
      background: var(--surface);
    }

    .attendance-item h3 {
      margin: 0 0 4px;
      font-size: 1.02rem;
    }

    .attendance-meta {
      margin: 0 0 4px;
      color: var(--ink-muted);
      font-size: 0.88rem;
    }

    .attendance-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 12px;
    }

    .attendance-actions .btn {
      padding: 6px 12px;
      font-size: 0.84rem;
    }

    .attendance-status-col {
      min-width: 144px;
      text-align: right;
    }

    .status-label {
      display: inline-block;
      font-size: 0.84rem;
      font-weight: 700;
      color: var(--green);
    }

    .status-label.is-absent {
      color: var(--rust);
    }

    .status-label.is-pending {
      color: var(--ink-muted);
    }

    .time-info {
      display: block;
      margin-top: 4px;
      color: var(--ink-muted);
      font-size: 0.82rem;
    }

    .attendance-captures {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 12px;
    }

    .capture-thumb-btn {
      display: inline-flex;
      flex-direction: column;
      align-items: flex-start;
      gap: 5px;
      padding: 6px;
      border: 1px solid var(--line);
      border-radius: 6px;
      background: var(--surface-alt);
      color: var(--ink);
      font: inherit;
      font-size: 0.78rem;
      font-weight: 600;
      cursor: pointer;
      transition: border-color 140ms ease;
    }

    .capture-thumb-btn:hover {
      border-color: var(--ink-muted);
    }

    .capture-thumb-btn img {
      display: block;
      width: 96px;
      height: 72px;
      object-fit: cover;
      border-radius: 4px;
      background: #111827;
    }

    .photo-dialog {
      max-width: 760px;
    }

    .photo-dialog-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 16px;
      width: 100%;
    }

    .photo-figure {
      margin: 0;
      border: 1px solid var(--line);
      border-radius: 8px;
      padding: 10px;
      background: var(--surface-alt);
    }

    .photo-figure img {
      display: block;
      width: 100%;
      max-height: 360px;
      object-fit: contain;
      border-radius: 6px;
      background: #111827;
    }

    .photo-figure figcaption {
      margin-top: 8px;
      font-size: 0.84rem;
      font-weight: 600;
      color: var(--ink);
      text-align: center;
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

    @media (max-width: 760px) {
      .session-bar {
        grid-template-columns: 1fr 1fr;
      }

      .session-bar .btn {
        grid-column: 1 / -1;
      }

      .summary-strip {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }

      .qr-grid {
        grid-template-columns: 1fr;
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

      .session-bar,
      .form-grid {
        grid-template-columns: 1fr;
      }

      .field--wide {
        grid-column: auto;
      }

      .form-footer,
      .toolbar {
        align-items: stretch;
        flex-direction: column;
      }

      .toolbar-actions {
        flex-direction: column;
      }

      .toolbar-actions .btn,
      .form-footer .btn {
        width: 100%;
      }

      .section-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 5px;
      }

      .attendance-item {
        grid-template-columns: 1fr;
        gap: 10px;
      }

      .attendance-status-col {
        text-align: left;
      }
    }

    @media print {
      body {
        background: #ffffff;
        color: #000000;
      }

      .topbar,
      .form-panel,
      .toolbar,
      .attendance-actions,
      .session-bar .btn,
      .page-footer {
        display: none !important;
      }

      .page-shell {
        width: 100%;
        padding: 0;
      }

      .session-bar,
      .summary-item,
      .attendance-item {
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
          <a class="nav-link" href="riwayatpeminjamanbarang.php">
            <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="4" rx="1"/><path d="M5 8v11a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8"/><path d="M10 12h4"/></svg>
            <span>Riwayat</span>
            <span class="nav-badge" data-badge="history" hidden></span>
          </a>
          <a class="nav-link" href="absensi.php" aria-current="page">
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
        <p class="draft-note">Data absensi tersimpan di database MySQL.</p>
        <h1 id="page-title">Absensi sie perlengkapan</h1>
        <p class="intro-copy">Catat kehadiran anggota sie perlengkapan per tanggal dan sesi acara agar pembagian tugas jaga serta logistik tetap terpantau.</p>
      </section>

      <section class="session-bar" aria-label="Pilih tanggal dan sesi acara">
        <div class="field">
          <label for="session-date">Tanggal kegiatan</label>
          <input id="session-date" type="date">
        </div>
        <div class="field">
          <label for="session-name">Sesi / Shift acara</label>
          <select id="session-name">
            <option value="Loading / Persiapan">Loading / Persiapan</option>
            <option value="Hari H - Pagi">Hari H - Pagi</option>
            <option value="Hari H - Siang">Hari H - Siang</option>
            <option value="Hari H - Malam">Hari H - Malam</option>
            <option value="Bongkar / Selesai">Bongkar / Selesai</option>
          </select>
        </div>
        <button class="btn" id="copy-roster" type="button">Salin anggota sesi terakhir</button>
      </section>

      <section class="summary-strip" aria-label="Ringkasan kehadiran sesi ini">
        <div class="summary-item">
          <span class="summary-label">Total anggota</span>
          <strong class="summary-value" id="stat-total">0</strong>
        </div>
        <div class="summary-item">
          <span class="summary-label">Hadir</span>
          <strong class="summary-value is-present" id="stat-present">0</strong>
        </div>
        <div class="summary-item">
          <span class="summary-label">Terlambat / Izin</span>
          <strong class="summary-value" id="stat-late-excused">0</strong>
        </div>
        <div class="summary-item">
          <span class="summary-label">Tidak hadir</span>
          <strong class="summary-value is-absent" id="stat-absent">0</strong>
        </div>
      </section>

      <section class="qr-grid" aria-label="QR Code absensi dan daftar NIM">
        <div class="panel-box">
          <h2>QR Code absensi sesi</h2>
          <p class="panel-copy">Buat QR Code untuk tanggal dan sesi terpilih. User yang scan akan diarahkan ke halaman input NIM.</p>
          <button class="btn btn--primary" id="generate-qr-btn" type="button">Buat QR Absensi</button>
          <div class="qr-preview" id="qr-preview" hidden>
            <button class="qr-canvas-box" id="qr-canvas-box" type="button" aria-label="Perbesar QR Code absensi"></button>
            <div class="qr-meta">
              <p class="qr-url" id="qr-url-text"></p>
              <div class="qr-actions">
                <a class="btn" id="qr-display-link" href="qr_absensi.php">Tampil untuk presentasi</a>
                <a class="btn" id="qr-test-link" href="checkin.php" target="_blank" rel="noopener noreferrer">Buka check-in</a>
              </div>
            </div>
          </div>
        </div>

        <div class="panel-box">
          <h2>Daftar NIM terdaftar</h2>
          <p class="panel-copy">Set NIM anggota sie perlengkapan yang diizinkan absen lewat QR.</p>
          <form id="roster-form">
            <div class="roster-form-grid">
              <div class="field">
                <label for="roster-nim">NIM <span class="required-mark" aria-hidden="true">*</span></label>
                <input id="roster-nim" name="roster-nim" type="text" placeholder="Contoh: 2301001" required maxlength="30">
              </div>
              <div class="field">
                <label for="roster-name">Nama <span class="required-mark" aria-hidden="true">*</span></label>
                <input id="roster-name" name="roster-name" type="text" placeholder="Contoh: Budi Santoso" required maxlength="100">
              </div>
              <div class="field field--wide">
                <label for="roster-role">Tugas <span class="field-hint">Opsional</span></label>
                <input id="roster-role" name="roster-role" type="text" placeholder="Contoh: Audio / Gudang" maxlength="100">
              </div>
            </div>
            <button class="btn" type="submit">Tambahkan NIM</button>
          </form>
          <ul class="roster-list" id="roster-list" aria-live="polite"></ul>
        </div>
      </section>

      <section class="attendance-section" aria-labelledby="attendance-list-title">
        <div class="section-heading">
          <h2 id="attendance-list-title">Daftar kehadiran sesi ini</h2>
          <p id="attendance-count">Memuat catatan...</p>
        </div>

        <div class="toolbar">
          <div class="toolbar-filters">
            <div class="field">
              <label for="search-member">Cari nama atau tugas</label>
              <input id="search-member" type="search" placeholder="Cari anggota...">
            </div>
            <div class="field">
              <label for="filter-status">Filter status</label>
              <select id="filter-status">
                <option value="all">Semua status</option>
                <option value="Hadir">Hadir</option>
                <option value="Terlambat">Terlambat</option>
                <option value="Izin">Izin</option>
                <option value="Tidak hadir">Tidak hadir</option>
                <option value="Belum dicek">Belum dicek</option>
              </select>
            </div>
          </div>

          <div class="toolbar-actions">
            <button class="btn btn--primary" id="export-csv" type="button">Ekspor CSV</button>
            <button class="btn" id="print-attendance" type="button">Cetak</button>
            <button class="btn btn--danger" id="clear-session" type="button">Hapus sesi ini</button>
          </div>
        </div>

        <div id="attendance-content" aria-live="polite">
          <div class="state-box">
            <h3>Memuat daftar absensi</h3>
            <p>Sedang membaca catatan kehadiran dari database.</p>
          </div>
        </div>
      </section>

      <section aria-labelledby="attendance-form-title">
        <div class="section-heading">
          <h2 id="attendance-form-title">Catat kehadiran anggota</h2>
          <p>Kolom bertanda <span class="required-mark" aria-hidden="true">*</span> wajib diisi</p>
        </div>

        <form class="form-panel" id="attendance-form">
          <div class="form-grid">
            <div class="field">
              <label for="member-name">Nama anggota <span class="required-mark" aria-hidden="true">*</span></label>
              <input id="member-name" name="member-name" type="text" placeholder="Contoh: Budi Santoso" required maxlength="100">
            </div>

            <div class="field">
              <label for="member-role">Tugas / Penempatan <span class="field-hint">Opsional</span></label>
              <input id="member-role" name="member-role" type="text" placeholder="Contoh: Jaga gudang, Audio, Proyektor" maxlength="100">
            </div>

            <div class="field">
              <label for="member-status">Status kehadiran <span class="required-mark" aria-hidden="true">*</span></label>
              <select id="member-status" name="member-status" required>
                <option value="Hadir">Hadir</option>
                <option value="Terlambat">Terlambat</option>
                <option value="Izin">Izin</option>
                <option value="Tidak hadir">Tidak hadir</option>
                <option value="Belum dicek">Belum dicek</option>
              </select>
            </div>

            <div class="field">
              <label for="check-in-time">Jam datang <span class="field-hint">Opsional</span></label>
              <input id="check-in-time" name="check-in-time" type="time">
            </div>

            <div class="field field--wide">
              <label for="member-note">Catatan <span class="field-hint">Opsional</span></label>
              <textarea id="member-note" name="member-note" rows="2" maxlength="300" placeholder="Contoh: Izin menyusul setelah kuliah jam 13.00"></textarea>
            </div>
          </div>

          <div class="form-footer">
            <p class="privacy-note">Catatan absensi disimpan per tanggal dan sesi di database MySQL.</p>
            <button class="btn btn--primary" type="submit">Simpan kehadiran</button>
          </div>
        </form>
      </section>
    </main>

    <footer class="page-footer">
      Data absensi dan peminjaman barang tersimpan pada database MySQL.
    </footer>
  </div>

    <dialog class="qr-dialog" id="qr-dialog" aria-labelledby="qr-dialog-title">
      <div class="qr-dialog-header">
        <h2 id="qr-dialog-title">QR Absensi Aktif</h2>
        <button class="btn" id="close-qr-dialog" type="button">Tutup</button>
      </div>
      <div class="qr-dialog-body">
        <div class="qr-dialog-canvas" id="qr-dialog-canvas" aria-label="QR Code absensi diperbesar"></div>
        <p class="qr-dialog-info" id="qr-dialog-info"></p>
      </div>
    </dialog>

    <dialog class="qr-dialog photo-dialog" id="photo-dialog" aria-labelledby="photo-dialog-title">
      <div class="qr-dialog-header">
        <h2 id="photo-dialog-title">Bukti Foto Kehadiran</h2>
        <button class="btn" id="close-photo-dialog" type="button">Tutup</button>
      </div>
      <div class="qr-dialog-body">
        <div class="photo-dialog-grid" id="photo-dialog-grid"></div>
        <p class="qr-dialog-info" id="photo-dialog-info"></p>
      </div>
    </dialog>

  <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js" defer></script>
  <script>
    const THEME_KEY = "makasi_theme_v1";

    const themeToggle = document.querySelector("#theme-toggle");
    const sessionDateInput = document.querySelector("#session-date");
    const sessionNameSelect = document.querySelector("#session-name");
    const copyRosterBtn = document.querySelector("#copy-roster");
    const attendanceForm = document.querySelector("#attendance-form");
    const memberNameInput = document.querySelector("#member-name");
    const memberStatusSelect = document.querySelector("#member-status");
    const checkInTimeInput = document.querySelector("#check-in-time");
    const searchMemberInput = document.querySelector("#search-member");
    const filterStatusSelect = document.querySelector("#filter-status");
    const exportCsvBtn = document.querySelector("#export-csv");
    const printAttendanceBtn = document.querySelector("#print-attendance");
    const clearSessionBtn = document.querySelector("#clear-session");
    const attendanceContent = document.querySelector("#attendance-content");
    const attendanceCount = document.querySelector("#attendance-count");

    const statTotal = document.querySelector("#stat-total");
    const statPresent = document.querySelector("#stat-present");
    const statLateExcused = document.querySelector("#stat-late-excused");
    const statAbsent = document.querySelector("#stat-absent");

    const generateQrBtn = document.querySelector("#generate-qr-btn");
    const qrPreview = document.querySelector("#qr-preview");
    const qrCanvasBox = document.querySelector("#qr-canvas-box");
    const qrUrlText = document.querySelector("#qr-url-text");
    const qrTestLink = document.querySelector("#qr-test-link");
    const qrDisplayLink = document.querySelector("#qr-display-link");
    const photoDialog = document.querySelector("#photo-dialog");
    const photoDialogTitle = document.querySelector("#photo-dialog-title");
    const photoDialogGrid = document.querySelector("#photo-dialog-grid");
    const photoDialogInfo = document.querySelector("#photo-dialog-info");
    const closePhotoDialog = document.querySelector("#close-photo-dialog");
    const qrDialog = document.querySelector("#qr-dialog");
    const qrDialogCanvas = document.querySelector("#qr-dialog-canvas");
    const qrDialogInfo = document.querySelector("#qr-dialog-info");
    const closeQrDialog = document.querySelector("#close-qr-dialog");
    const rosterForm = document.querySelector("#roster-form");
    const rosterNimInput = document.querySelector("#roster-nim");
    const rosterNameInput = document.querySelector("#roster-name");
    const rosterListEl = document.querySelector("#roster-list");

    let records = [];
    let members = [];
    let qrSessions = {};
    let loadError = "";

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
      loadError = "";
      try {
        const [attendanceList, memberList, sessionMap] = await Promise.all([
          api("attendance"),
          api("members"),
          api("qr_sessions")
        ]);
        records = attendanceList;
        members = memberList;
        qrSessions = sessionMap;
      } catch (error) {
        records = [];
        members = [];
        qrSessions = {};
        loadError = error.message;
      }
    }

    async function refreshRecords() {
      try {
        records = await api("attendance");
      } catch (error) {
        window.alert(error.message);
      }
    }

    async function refreshMembers() {
      try {
        members = await api("members");
      } catch (error) {
        window.alert(error.message);
      }
    }

    function localDateString(date = new Date()) {
      const year = date.getFullYear();
      const month = String(date.getMonth() + 1).padStart(2, "0");
      const day = String(date.getDate()).padStart(2, "0");
      return `${year}-${month}-${day}`;
    }

    function currentTimeString(date = new Date()) {
      const hours = String(date.getHours()).padStart(2, "0");
      const minutes = String(date.getMinutes()).padStart(2, "0");
      return `${hours}:${minutes}`;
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
        if (saved === "dark" || saved === "light") {
          applyTheme(saved);
        }
      } catch {
        // Ignore storage errors
      }
    }

    function renderRoster() {
      if (members.length === 0) {
        rosterListEl.innerHTML = `<li class="roster-item"><span>Belum ada NIM terdaftar. Tambahkan NIM di atas sebelum uji coba scan QR.</span></li>`;
        return;
      }
      rosterListEl.innerHTML = members.map((member) => `
        <li class="roster-item">
          <div>
            <strong>${escapeHtml(member.nim)} · ${escapeHtml(member.name)}</strong>
            <span>${member.role ? escapeHtml(member.role) : "Anggota sie perlengkapan"}</span>
          </div>
          <button class="btn btn--danger" type="button" data-action="delete-member" data-nim="${escapeHtml(member.nim)}">Hapus</button>
        </li>`).join("");
    }

    function sessionKey(date, session) {
      return `${date}::${session}`;
    }

    function renderCurrentQr() {
      const key = sessionKey(sessionDateInput.value, sessionNameSelect.value);
      const token = qrSessions[key];
      if (!token) {
        qrPreview.hidden = true;
        return;
      }
      const checkInUrl = new URL("checkin.php", window.location.href);
      checkInUrl.searchParams.set("date", sessionDateInput.value);
      checkInUrl.searchParams.set("session", sessionNameSelect.value);
      checkInUrl.searchParams.set("token", token);
      const urlString = checkInUrl.toString();

      qrUrlText.textContent = urlString;
      qrTestLink.href = urlString;
      const displayUrl = new URL("qr_absensi.php", window.location.href);
      displayUrl.searchParams.set("date", sessionDateInput.value);
      displayUrl.searchParams.set("session", sessionNameSelect.value);
      displayUrl.searchParams.set("token", token);
      qrDisplayLink.href = displayUrl.toString();
      if (typeof window.qrcode === "function") {
        const qr = window.qrcode(0, "M");
        qr.addData(urlString);
        qr.make();
        qrCanvasBox.innerHTML = qr.createSvgTag({ scalable: true, margin: 0 });
      } else {
        qrCanvasBox.textContent = "QR offline (klik link di samping untuk uji coba)";
      }
      qrPreview.hidden = false;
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

    function getSessionRecords() {
      const date = sessionDateInput.value;
      const session = sessionNameSelect.value;
      return records.filter((item) => item.date === date && item.session === session);
    }

    function getFilteredSessionRecords(sessionRecords = getSessionRecords()) {
      const query = searchMemberInput.value.trim().toLowerCase();
      const statusFilter = filterStatusSelect.value;
      return sessionRecords.filter((item) => {
        if (query) {
          const haystack = `${item.name || ""} ${item.role || ""} ${item.note || ""}`.toLowerCase();
          if (!haystack.includes(query)) return false;
        }
        if (statusFilter !== "all" && item.status !== statusFilter) return false;
        return true;
      });
    }

    function updateSummary(sessionRecords) {
      const total = sessionRecords.length;
      const present = sessionRecords.filter((item) => item.status === "Hadir").length;
      const lateOrExcused = sessionRecords.filter((item) => item.status === "Terlambat" || item.status === "Izin").length;
      const absent = sessionRecords.filter((item) => item.status === "Tidak hadir").length;

      statTotal.textContent = String(total);
      statPresent.textContent = String(present);
      statLateExcused.textContent = String(lateOrExcused);
      statAbsent.textContent = String(absent);
    }

    function statusClass(status) {
      if (status === "Tidak hadir") return " is-absent";
      if (status === "Belum dicek") return " is-pending";
      return "";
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

    function renderAttendance() {
      updateNavBadges();
      if (loadError) {
        updateSummary([]);
        attendanceCount.textContent = "Gagal memuat data";
        exportCsvBtn.disabled = true;
        printAttendanceBtn.disabled = true;
        clearSessionBtn.disabled = true;
        attendanceContent.innerHTML = `
          <div class="state-box is-error" role="alert">
            <h3>Absensi tidak dapat dimuat</h3>
            <p>${escapeHtml(loadError)}</p>
          </div>`;
        return;
      }

      const sessionRecords = getSessionRecords();
      updateSummary(sessionRecords);

      const hasOtherSession = records.some(
        (item) => item.date !== sessionDateInput.value || item.session !== sessionNameSelect.value
      );
      copyRosterBtn.disabled = !hasOtherSession;

      const filtered = getFilteredSessionRecords(sessionRecords);

      exportCsvBtn.disabled = filtered.length === 0;
      printAttendanceBtn.disabled = filtered.length === 0;
      clearSessionBtn.disabled = sessionRecords.length === 0;

      if (sessionRecords.length === 0) {
        attendanceCount.textContent = "0 anggota tercatat";
        attendanceContent.innerHTML = `
          <div class="state-box">
            <h3>Belum ada absensi untuk sesi ini</h3>
            <p>Tambahkan anggota melalui formulir di atas${hasOtherSession ? ", atau salin daftar anggota dari sesi sebelumnya" : ""}.</p>
          </div>`;
        return;
      }

      if (filtered.length === 0) {
        attendanceCount.textContent = `0 dari ${sessionRecords.length} anggota`;
        attendanceContent.innerHTML = `
          <div class="state-box">
            <h3>Tidak ada anggota yang cocok</h3>
            <p>Ubah kata kunci pencarian atau pilih "Semua status" untuk melihat seluruh daftar.</p>
            <button class="btn" type="button" data-action="reset-filter">Reset filter</button>
          </div>`;
        return;
      }

      attendanceCount.textContent = `Menampilkan ${filtered.length} dari ${sessionRecords.length} anggota`;

      const itemsHtml = filtered.map((item) => {
        const timeParts = [];
        if (item.checkIn) timeParts.push(`Datang ${escapeHtml(item.checkIn)}`);
        if (item.checkOut) timeParts.push(`Pulang ${escapeHtml(item.checkOut)}`);

        const captureThumbs = [];
        if (item.selfieUrl) {
          captureThumbs.push(`
            <button class="capture-thumb-btn" type="button" data-action="view-photos" data-id="${item.id}">
              <img src="${escapeHtml(item.selfieUrl)}" alt="Foto wajah ${escapeHtml(item.name)}" loading="lazy">
              <span>Foto Wajah</span>
            </button>`);
        }
        if (item.environmentUrl) {
          captureThumbs.push(`
            <button class="capture-thumb-btn" type="button" data-action="view-photos" data-id="${item.id}">
              <img src="${escapeHtml(item.environmentUrl)}" alt="Foto lingkungan ${escapeHtml(item.name)}" loading="lazy">
              <span>Foto Lingkungan</span>
            </button>`);
        }

        return `
          <li class="attendance-item">
            <div>
              <h3>${escapeHtml(item.name)}</h3>
              <p class="attendance-meta">${item.role ? `Tugas: ${escapeHtml(item.role)}` : "Anggota sie perlengkapan"}</p>
              ${item.note ? `<p class="attendance-meta"><strong>Catatan:</strong> ${escapeHtml(item.note)}</p>` : ""}
              ${captureThumbs.length > 0 ? `<div class="attendance-captures">${captureThumbs.join("")}</div>` : ""}
              <div class="attendance-actions">
                ${item.status !== "Hadir" ? `<button class="btn btn--primary" type="button" data-action="mark-present" data-id="${item.id}">Tandai Hadir</button>` : ""}
                ${item.status !== "Tidak hadir" ? `<button class="btn" type="button" data-action="mark-absent" data-id="${item.id}">Tidak hadir</button>` : ""}
                ${(item.status === "Hadir" || item.status === "Terlambat") && !item.checkOut ? `<button class="btn" type="button" data-action="checkout" data-id="${item.id}">Catat pulang</button>` : ""}
                <button class="btn btn--danger" type="button" data-action="delete" data-id="${item.id}">Hapus</button>
              </div>
            </div>
            <div class="attendance-status-col">
              <span class="status-label${statusClass(item.status)}">${escapeHtml(item.status)}</span>
              ${timeParts.length > 0 ? `<span class="time-info">${timeParts.join(" · ")}</span>` : ""}
            </div>
          </li>`;
      }).join("");

      attendanceContent.innerHTML = `<ul class="attendance-list">${itemsHtml}</ul>`;
    }

    function exportCsv() {
      const rows = getFilteredSessionRecords();
      if (rows.length === 0) return;

      const headers = ["Tanggal", "Sesi", "Nama Anggota", "Tugas", "Status", "Jam Datang", "Jam Pulang", "Catatan"];
      const escapeCsv = (value) => `"${String(value ?? "").replace(/"/g, '""')}"`;

      const lines = [
        headers.map(escapeCsv).join(","),
        ...rows.map((item) => [
          item.date,
          item.session,
          item.name,
          item.role || "",
          item.status,
          item.checkIn || "",
          item.checkOut || "",
          item.note || ""
        ].map(escapeCsv).join(","))
      ];

      const blob = new Blob(["\uFEFF" + lines.join("\r\n")], { type: "text/csv;charset=utf-8;" });
      const url = URL.createObjectURL(blob);
      const link = document.createElement("a");
      link.href = url;
      link.download = `absensi-perlengkapan-${sessionDateInput.value}.csv`;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(url);
    }

    memberNameInput.addEventListener("input", () => {
      memberNameInput.setCustomValidity(memberNameInput.value.trim() ? "" : "Masukkan nama anggota.");
    });

    memberStatusSelect.addEventListener("change", () => {
      if ((memberStatusSelect.value === "Hadir" || memberStatusSelect.value === "Terlambat") && !checkInTimeInput.value) {
        checkInTimeInput.value = currentTimeString();
      } else if (memberStatusSelect.value === "Izin" || memberStatusSelect.value === "Tidak hadir" || memberStatusSelect.value === "Belum dicek") {
        checkInTimeInput.value = "";
      }
    });

    attendanceForm.addEventListener("submit", async (event) => {
      event.preventDefault();
      if (!attendanceForm.reportValidity()) return;

      const formData = new FormData(attendanceForm);
      const memberName = String(formData.get("member-name")).trim();
      const duplicate = getSessionRecords().some(
        (item) => item.name.toLowerCase() === memberName.toLowerCase()
      );
      if (duplicate && !window.confirm(`"${memberName}" sudah tercatat pada sesi ini. Tetap tambahkan lagi?`)) {
        return;
      }

      try {
        await api("attendance.create", {
          date: sessionDateInput.value,
          session: sessionNameSelect.value,
          name: memberName,
          role: String(formData.get("member-role")).trim(),
          status: String(formData.get("member-status")),
          checkIn: String(formData.get("check-in-time") || ""),
          note: String(formData.get("member-note")).trim()
        });
        await refreshRecords();
      } catch (error) {
        window.alert(error.message);
        return;
      }

      attendanceForm.reset();
      memberStatusSelect.value = "Hadir";
      checkInTimeInput.value = currentTimeString();
      renderAttendance();
    });

    copyRosterBtn.addEventListener("click", async () => {
      const currentDate = sessionDateInput.value;
      const currentSession = sessionNameSelect.value;
      const otherRecords = records.filter((item) => item.date !== currentDate || item.session !== currentSession);
      if (otherRecords.length === 0) return;

      const lastRecord = otherRecords[otherRecords.length - 1];
      let result;
      try {
        result = await api("attendance.copy_roster", {
          date: currentDate,
          session: currentSession,
          sourceDate: lastRecord.date,
          sourceSession: lastRecord.session
        });
        await refreshRecords();
      } catch (error) {
        window.alert(error.message);
        return;
      }

      if (result.added > 0) {
        renderAttendance();
      } else {
        window.alert("Semua anggota dari sesi terakhir sudah ada di sesi ini.");
      }
    });

    attendanceContent.addEventListener("click", async (event) => {
      if (!(event.target instanceof Element)) return;
      const btn = event.target.closest("button[data-action]");
      if (!btn) return;

      const action = btn.dataset.action;
      if (action === "reset-filter") {
        searchMemberInput.value = "";
        filterStatusSelect.value = "all";
        renderAttendance();
        return;
      }

      const id = Number(btn.dataset.id);
      const item = records.find((entry) => Number(entry.id) === id);
      if (!item) return;

      if (action === "view-photos") {
        const figures = [];
        if (item.selfieUrl) {
          figures.push(`
            <figure class="photo-figure">
              <img src="${escapeHtml(item.selfieUrl)}" alt="Foto wajah ${escapeHtml(item.name)}">
              <figcaption>Foto Wajah</figcaption>
            </figure>`);
        }
        if (item.environmentUrl) {
          figures.push(`
            <figure class="photo-figure">
              <img src="${escapeHtml(item.environmentUrl)}" alt="Foto lingkungan ${escapeHtml(item.name)}">
              <figcaption>Foto Lingkungan</figcaption>
            </figure>`);
        }
        if (figures.length === 0) return;
        photoDialogTitle.textContent = `Bukti Foto: ${item.name}`;
        photoDialogGrid.innerHTML = figures.join("");
        photoDialogInfo.textContent = `${item.date} | ${item.session}${item.checkIn ? ` | Datang ${item.checkIn}` : ""}`;
        photoDialog.showModal();
        return;
      }

      try {
        if (action === "mark-present") {
          await api("attendance.update", {
            id: item.id,
            status: "Hadir",
            checkIn: item.checkIn || currentTimeString()
          });
        } else if (action === "mark-absent") {
          await api("attendance.update", { id: item.id, status: "Tidak hadir", checkIn: "", checkOut: "" });
        } else if (action === "checkout") {
          await api("attendance.update", { id: item.id, checkOut: currentTimeString() });
        } else if (action === "delete") {
          if (!window.confirm(`Hapus catatan absensi "${item.name}"?`)) return;
          await api("attendance.delete", { id: item.id });
        } else {
          return;
        }
        await refreshRecords();
      } catch (error) {
        window.alert(error.message);
        return;
      }
      renderAttendance();
    });

    [sessionDateInput, sessionNameSelect, searchMemberInput, filterStatusSelect].forEach((el) => {
      el.addEventListener("input", renderAttendance);
      el.addEventListener("change", renderAttendance);
    });

    [sessionDateInput, sessionNameSelect].forEach((el) => {
      el.addEventListener("change", renderCurrentQr);
    });

    generateQrBtn.addEventListener("click", async () => {
      const key = sessionKey(sessionDateInput.value, sessionNameSelect.value);
      if (!qrSessions[key]) {
        try {
          const result = await api("qr_session.create", {
            date: sessionDateInput.value,
            session: sessionNameSelect.value
          });
          qrSessions[key] = result.token;
        } catch (error) {
          window.alert(error.message);
          return;
        }
      }
      renderCurrentQr();
    });

    qrCanvasBox.addEventListener("click", () => {
      if (typeof window.qrcode !== "function") {
        window.alert("QR belum siap. Muat ulang halaman lalu coba lagi.");
        return;
      }

      const key = sessionKey(sessionDateInput.value, sessionNameSelect.value);
      const token = qrSessions[key];
      if (!token) return;

      const checkInUrl = new URL("checkin.php", window.location.href);
      checkInUrl.searchParams.set("date", sessionDateInput.value);
      checkInUrl.searchParams.set("session", sessionNameSelect.value);
      checkInUrl.searchParams.set("token", token);

      const qr = window.qrcode(0, "M");
      qr.addData(checkInUrl.toString());
      qr.make();
      qrDialogCanvas.innerHTML = qr.createSvgTag({ scalable: true, margin: 1 });

      const sessionRecords = getSessionRecords();
      const present = sessionRecords.filter((item) => item.status === "Hadir").length;
      qrDialogInfo.textContent =
        `${sessionDateInput.value} | ${sessionNameSelect.value} | Hadir: ${present} dari ${sessionRecords.length} anggota`;

      qrDialog.showModal();
    });

    closeQrDialog.addEventListener("click", () => qrDialog.close());

    qrDialog.addEventListener("click", (event) => {
      if (event.target === qrDialog) qrDialog.close();
    });

    closePhotoDialog.addEventListener("click", () => photoDialog.close());

    photoDialog.addEventListener("click", (event) => {
      if (event.target === photoDialog) photoDialog.close();
    });

    [
      [rosterNimInput, "Masukkan NIM anggota."],
      [rosterNameInput, "Masukkan nama anggota."]
    ].forEach(([input, msg]) => {
      input.addEventListener("input", () => {
        input.setCustomValidity(input.value.trim() ? "" : msg);
      });
    });

    rosterForm.addEventListener("submit", async (event) => {
      event.preventDefault();
      if (!rosterForm.reportValidity()) return;
      const formData = new FormData(rosterForm);
      try {
        await api("member.create", {
          nim: String(formData.get("roster-nim")).trim(),
          name: String(formData.get("roster-name")).trim(),
          role: String(formData.get("roster-role")).trim()
        });
        await refreshMembers();
      } catch (error) {
        window.alert(error.message);
        return;
      }
      rosterForm.reset();
      renderRoster();
    });

    rosterListEl.addEventListener("click", async (event) => {
      if (!(event.target instanceof Element)) return;
      const btn = event.target.closest('button[data-action="delete-member"]');
      if (!btn) return;
      try {
        await api("member.delete", { nim: btn.dataset.nim });
        await refreshMembers();
      } catch (error) {
        window.alert(error.message);
        return;
      }
      renderRoster();
    });

    exportCsvBtn.addEventListener("click", exportCsv);
    printAttendanceBtn.addEventListener("click", () => window.print());

    clearSessionBtn.addEventListener("click", async () => {
      const sessionRecords = getSessionRecords();
      if (sessionRecords.length === 0) return;
      if (!window.confirm(`Hapus seluruh ${sessionRecords.length} catatan absensi pada sesi ini?`)) return;
      try {
        await api("attendance.clear_session", {
          date: sessionDateInput.value,
          session: sessionNameSelect.value
        });
        await refreshRecords();
      } catch (error) {
        window.alert(error.message);
        return;
      }
      renderAttendance();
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
    sessionDateInput.value = localDateString();
    checkInTimeInput.value = currentTimeString();

    (async () => {
      await loadData();
      renderRoster();
      renderCurrentQr();
      renderAttendance();
    })();
  </script>
</body>
</html>
