<!doctype html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f5f2e9">
  <title>Form Peminjaman Barang</title>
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

    .section-heading {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 14px;
      margin-bottom: 20px;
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
      padding: clamp(20px, 4vw, 32px);
      background: var(--surface);
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 18px 20px;
    }

    .field {
      min-width: 0;
    }

    .field--wide {
      grid-column: 1 / -1;
    }

    .field label,
    .field-label {
      display: block;
      margin-bottom: 7px;
      color: var(--ink);
      font-size: 0.92rem;
      font-weight: 680;
    }

    .required-mark {
      color: var(--rust);
    }

    .field input:not([type="file"]),
    .field textarea {
      width: 100%;
      border: 1px solid var(--line);
      border-radius: 5px;
      padding: 10px 12px;
      background: var(--surface);
      color: var(--ink);
    }

    .field input:not([type="file"]) {
      min-height: 48px;
    }

    .field textarea {
      min-height: 88px;
      resize: vertical;
    }

    .field input::placeholder,
    .field textarea::placeholder {
      color: var(--ink-muted);
      opacity: 0.9;
    }

    .field input:not([type="file"]):hover,
    .field textarea:hover {
      border-color: var(--green);
    }

    .field input:not([type="file"]):active,
    .field textarea:active {
      background: var(--surface-muted);
    }

    button:disabled,
    input:disabled {
      cursor: not-allowed;
      opacity: 0.6;
    }

    .field-hint {
      display: block;
      margin-top: 6px;
      color: var(--ink-muted);
      font-size: 0.82rem;
    }

    .image-picker {
      display: flex;
      min-height: 94px;
      align-items: center;
      gap: 16px;
      border: 1px dashed var(--line);
      border-radius: 6px;
      padding: 14px;
      background: var(--page);
    }

    .image-picker:hover {
      border-color: var(--green);
      background: var(--green-soft);
    }

    .image-picker:active {
      transform: translateY(1px);
    }

    .visually-hidden:focus-visible + .image-picker {
      outline: 3px solid var(--focus);
      outline-offset: 3px;
    }

    .image-preview {
      display: none;
      width: 68px;
      height: 68px;
      flex: 0 0 68px;
      border-radius: 4px;
      object-fit: cover;
    }

    .image-preview.is-visible {
      display: block;
    }

    .image-picker-copy strong {
      display: block;
      font-size: 0.94rem;
    }

    .image-picker-copy span {
      display: block;
      margin-top: 2px;
      color: var(--ink-muted);
      font-size: 0.83rem;
    }

    .visually-hidden {
      position: absolute;
      width: 1px;
      height: 1px;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      white-space: nowrap;
      clip-path: inset(50%);
    }

    .form-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 18px;
      margin-top: 24px;
      border-top: 1px solid var(--line);
      padding-top: 20px;
    }

    .privacy-note {
      max-width: 450px;
      margin: 0;
      color: var(--ink-muted);
      font-size: 0.83rem;
    }

    .submit-button {
      min-height: 48px;
      flex: 0 0 auto;
      border: 1px solid var(--green);
      border-radius: 5px;
      padding: 10px 18px;
      background: var(--green);
      color: #fffefa;
      font-weight: 700;
    }

    :root[data-theme="dark"] .submit-button {
      color: #17231d;
    }

    .submit-button:hover {
      border-color: var(--green-hover);
      background: var(--green-hover);
      color: var(--surface);
    }

    .submit-button:active,
    .theme-toggle:active {
      transform: translateY(1px);
    }

    .return-section {
      margin-top: 34px;
      border-top: 2px solid var(--green);
      padding-top: 25px;
    }

    .schedule-toolbar {
      display: flex;
      flex-wrap: wrap;
      align-items: end;
      gap: 12px;
      margin-bottom: 16px;
    }

    .schedule-toolbar .field {
      flex: 1 1 240px;
    }

    .schedule-toolbar-reset {
      min-height: 48px;
      border: 1px solid var(--line);
      border-radius: 5px;
      padding: 8px 14px;
      background: var(--surface);
      color: var(--ink);
      font-size: 0.88rem;
      font-weight: 650;
    }

    .schedule-toolbar-reset:hover:not(:disabled) {
      border-color: var(--green);
      background: var(--surface-muted);
    }

    .schedule-list {
      display: grid;
      gap: 10px;
      margin: 0;
      padding: 0;
      list-style: none;
    }

    .schedule-item {
      display: grid;
      grid-template-columns: minmax(0, 1fr) auto;
      align-items: center;
      gap: 16px;
      border: 1px solid var(--line);
      border-radius: 7px;
      padding: 16px 18px;
      background: var(--surface);
    }

    .schedule-item h3 {
      margin: 0 0 3px;
      font-size: 1rem;
    }

    .schedule-item p {
      margin: 0;
      color: var(--ink-muted);
      font-size: 0.88rem;
    }

    .schedule-date {
      min-width: 132px;
      text-align: right;
    }

    .schedule-date time {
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

    .status.is-due {
      color: var(--rust);
    }

    .schedule-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 12px;
      clear: left;
    }

    .schedule-actions button,
    .edit-dialog-actions button {
      min-height: 44px;
      border: 1px solid var(--line);
      border-radius: 5px;
      padding: 8px 12px;
      background: var(--surface);
      color: var(--ink);
      font: inherit;
      font-family: var(--font-interface);
      font-size: 0.88rem;
      font-weight: 650;
    }

    .schedule-actions button:hover,
    .edit-dialog-actions button:hover {
      background: var(--surface-muted);
    }

    .schedule-actions .return-button {
      border-color: var(--green);
      background: var(--green);
      color: #fffefa;
    }

    :root[data-theme="dark"] .schedule-actions .return-button {
      color: #17231d;
    }

    .schedule-actions .return-button:hover {
      border-color: var(--green-hover);
      background: var(--green-hover);
      color: var(--surface);
    }

    .edit-dialog {
      width: min(100% - 32px, 560px);
      max-height: min(90vh, 720px);
      overflow: auto;
      border: 1px solid var(--line);
      border-radius: 8px;
      padding: 24px;
      background: var(--surface);
      color: var(--ink);
    }

    .edit-dialog::backdrop {
      background: rgb(0 0 0 / 55%);
    }

    .edit-dialog h2 {
      margin: 0 0 18px;
      font-size: 1.2rem;
    }

    .edit-dialog-form {
      display: grid;
      gap: 14px;
    }

    .edit-dialog-actions {
      display: flex;
      justify-content: flex-end;
      gap: 8px;
      margin-top: 6px;
    }

    .empty-state {
      border: 1px dashed var(--line);
      border-radius: 7px;
      padding: 24px;
      background: var(--surface);
    }

    .empty-state h3 {
      margin-bottom: 5px;
      font-size: 1rem;
    }

    .empty-state p {
      margin-bottom: 0;
      color: var(--ink-muted);
      font-size: 0.9rem;
    }

    .reminder-note {
      margin-top: 16px;
      border-left: 3px solid var(--rust);
      padding: 12px 15px;
      background: var(--rust-soft);
      color: var(--ink);
      font-size: 0.89rem;
    }

    .reminder-note strong {
      display: block;
      margin-bottom: 2px;
    }

    .reminder-note p {
      margin: 0;
    }

    .page-footer {
      margin-top: 30px;
      border-top: 1px solid var(--line);
      padding-top: 15px;
      color: var(--ink-muted);
      font-size: 0.82rem;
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
        min-height: 44px;
        padding: 7px 10px;
        font-size: 0.84rem;
      }

      .intro {
        padding-block: 32px 22px;
      }

      .form-grid {
        grid-template-columns: 1fr;
        gap: 16px;
      }

      .field--wide {
        grid-column: auto;
      }

      .form-footer {
        align-items: stretch;
        flex-direction: column;
      }

      .submit-button {
        width: 100%;
      }

      .section-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 5px;
      }

      .schedule-item {
        grid-template-columns: 1fr;
        gap: 9px;
      }

      .schedule-date {
        text-align: left;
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
      <a class="wordmark" href="#atas">Peminjaman barang</a>
      <div class="topbar-actions">
        <nav class="main-nav" aria-label="Navigasi halaman">
          <a class="nav-link" href="dashboard.php">
            <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="5" rx="1.5"/><rect x="13" y="10" width="8" height="11" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/></svg>
            <span>Dashboard</span>
            <span class="nav-badge nav-badge--alert" data-badge="dashboard" hidden></span>
          </a>
          <a class="nav-link" href="#rencana-pengembalian">
            <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2h6v2"/><path d="M9 11h6"/><path d="M9 15h4"/></svg>
            <span>Aktif</span>
            <span class="nav-badge" data-badge="active" hidden></span>
          </a>
          <a class="nav-link nav-link--primary" href="index.php" aria-current="page">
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
        <p class="draft-note">Data peminjaman tersimpan di database MySQL.</p>
        <h1 id="page-title">Catat peminjaman barang</h1>
        <p class="intro-copy">Masukkan detail barang dan tanggal pengembalian agar rencana peminjaman mudah dipantau.</p>
      </section>

      <section id="form-peminjaman" aria-labelledby="form-title">
        <div class="section-heading">
          <h2 id="form-title">Detail peminjaman</h2>
          <p>Kolom bertanda <span class="required-mark" aria-hidden="true">*</span> wajib diisi</p>
        </div>

        <form class="form-panel" id="borrow-form">
          <div class="form-grid">
            <div class="field field--wide">
              <span class="field-label">Foto barang <span class="field-hint">Opsional, ambil foto atau unggah gambar dari perangkat.</span></span>
              <input class="visually-hidden" id="item-image" name="item-image" type="file" accept="image/*">
              <label class="image-picker" for="item-image">
                <img class="image-preview" id="image-preview" alt="Pratinjau gambar barang yang dipilih" width="68" height="68">
                <span class="image-picker-copy">
                  <strong id="image-picker-title">Ambil atau unggah foto</strong>
                  <span id="image-picker-hint">Ketuk untuk mengambil foto atau memilih gambar</span>
                </span>
              </label>
            </div>

            <div class="field">
              <label for="item-name">Nama barang <span class="required-mark" aria-hidden="true">*</span></label>
              <input id="item-name" name="item-name" type="text" placeholder="Contoh: Proyektor" required maxlength="100">
            </div>

            <div class="field">
              <label for="quantity">Jumlah dipinjam <span class="required-mark" aria-hidden="true">*</span></label>
              <input id="quantity" name="quantity" type="number" min="1" step="1" placeholder="1" required>
            </div>

            <div class="field">
              <label for="borrow-date">Tanggal dipinjam <span class="required-mark" aria-hidden="true">*</span></label>
              <input id="borrow-date" name="borrow-date" type="date" required aria-describedby="borrow-date-hint">
              <span class="field-hint" id="borrow-date-hint">Pilih hari ini atau tanggal sebelumnya.</span>
            </div>

            <div class="field">
              <label for="return-date">Rencana pengembalian <span class="required-mark" aria-hidden="true">*</span></label>
              <input id="return-date" name="return-date" type="date" required>
            </div>

            <div class="field">
              <label for="owner-name">Nama pemilik <span class="required-mark" aria-hidden="true">*</span></label>
              <input id="owner-name" name="owner-name" type="text" placeholder="Nama pemilik barang" required maxlength="100">
            </div>

            <div class="field">
              <label for="owner-phone">Nomor telepon pemilik <span class="required-mark" aria-hidden="true">*</span></label>
              <input id="owner-phone" name="owner-phone" type="tel" autocomplete="tel" placeholder="Contoh: 081234567890" required maxlength="20">
            </div>

            <div class="field">
              <label for="loan-purpose">Keperluan peminjaman <span class="field-hint">Opsional</span></label>
              <textarea id="loan-purpose" name="loan-purpose" rows="3" maxlength="500" placeholder="Contoh: Presentasi rapat bulanan"></textarea>
            </div>

            <div class="field">
              <label for="item-condition">Kondisi barang saat dipinjam <span class="field-hint">Opsional</span></label>
              <textarea id="item-condition" name="item-condition" rows="3" maxlength="500" placeholder="Contoh: Lengkap dengan tas dan kabel"></textarea>
            </div>
          </div>

          <div class="form-footer">
            <p class="privacy-note">Data disimpan di server melalui database MySQL sehingga tersinkron dengan halaman riwayat.</p>
            <button class="submit-button" type="submit">Tambahkan ke daftar</button>
          </div>
        </form>
      </section>

      <section class="return-section" id="rencana-pengembalian" aria-labelledby="return-title">
        <div class="section-heading">
          <h2 id="return-title">Rencana pengembalian</h2>
          <p>Tanggal jatuh tempo dari barang yang dicatat</p>
        </div>
        <div class="schedule-toolbar">
          <div class="field">
            <label for="active-search">Cari nama barang atau pemilik</label>
            <input id="active-search" type="search" placeholder="Contoh: Proyektor atau Budi">
          </div>
          <button class="schedule-toolbar-reset" id="reset-active-search" type="button" disabled>Reset</button>
        </div>
        <div id="schedule-content" aria-live="polite">
          <div class="empty-state">
            <h3>Belum ada rencana pengembalian</h3>
            <p>Catatan yang ditambahkan melalui formulir akan muncul di bagian ini.</p>
          </div>
        </div>
      </section>
    </main>

    <dialog class="edit-dialog" id="edit-dialog" aria-labelledby="edit-title">
      <form class="edit-dialog-form" id="edit-form">
        <h2 id="edit-title">Edit catatan peminjaman</h2>
        <div class="field">
          <label for="edit-item-name">Nama barang <span class="required-mark" aria-hidden="true">*</span></label>
          <input id="edit-item-name" name="item-name" type="text" required maxlength="100">
        </div>
        <div class="field">
          <label for="edit-quantity">Jumlah dipinjam <span class="required-mark" aria-hidden="true">*</span></label>
          <input id="edit-quantity" name="quantity" type="number" min="1" step="1" required>
        </div>
        <div class="field">
          <label for="edit-owner-name">Nama pemilik <span class="required-mark" aria-hidden="true">*</span></label>
          <input id="edit-owner-name" name="owner-name" type="text" required maxlength="100">
        </div>
        <div class="field">
          <label for="edit-owner-phone">Nomor telepon pemilik <span class="required-mark" aria-hidden="true">*</span></label>
          <input id="edit-owner-phone" name="owner-phone" type="tel" required maxlength="20">
        </div>
        <div class="field">
          <label for="edit-return-date">Rencana pengembalian <span class="required-mark" aria-hidden="true">*</span></label>
          <input id="edit-return-date" name="return-date" type="date" required>
        </div>
        <div class="field">
          <label for="edit-loan-purpose">Keperluan peminjaman <span class="field-hint">Opsional</span></label>
          <textarea id="edit-loan-purpose" name="loan-purpose" rows="3" maxlength="500"></textarea>
        </div>
        <div class="field">
          <label for="edit-item-condition">Kondisi barang saat dipinjam <span class="field-hint">Opsional</span></label>
          <textarea id="edit-item-condition" name="item-condition" rows="3" maxlength="500"></textarea>
        </div>
        <div class="edit-dialog-actions">
          <button type="button" id="cancel-edit">Batal</button>
          <button class="return-button" type="submit">Simpan perubahan</button>
        </div>
      </form>
    </dialog>

    <footer class="page-footer">
      Data peminjaman tersimpan pada database MySQL.
    </footer>
  </div>

  <script src="includes/image-compression.js"></script>
  <script>
    const form = document.querySelector("#borrow-form");
    const imageInput = document.querySelector("#item-image");
    const imagePreview = document.querySelector("#image-preview");
    const imageTitle = document.querySelector("#image-picker-title");
    const imageHint = document.querySelector("#image-picker-hint");
    const scheduleContent = document.querySelector("#schedule-content");
    const activeSearchInput = document.querySelector("#active-search");
    const resetActiveSearchBtn = document.querySelector("#reset-active-search");
    const borrowDateInput = document.querySelector("#borrow-date");
    const returnDateInput = document.querySelector("#return-date");
    const itemNameInput = document.querySelector("#item-name");
    const ownerNameInput = document.querySelector("#owner-name");
    const themeToggle = document.querySelector("#theme-toggle");
    const editDialog = document.querySelector("#edit-dialog");
    const editForm = document.querySelector("#edit-form");
    const editItemNameInput = document.querySelector("#edit-item-name");
    const editOwnerNameInput = document.querySelector("#edit-owner-name");
    const editReturnDateInput = document.querySelector("#edit-return-date");
    const THEME_KEY = "makasi_theme_v1";
    const entries = [];
    let previewUrl = "";
    let imageSelectionId = 0;
    let imageCompressionPromise = Promise.resolve();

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
      entries.splice(0, entries.length, ...(await api("entries")));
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

    function localDateString(date = new Date()) {
      const year = date.getFullYear();
      const month = String(date.getMonth() + 1).padStart(2, "0");
      const day = String(date.getDate()).padStart(2, "0");
      return `${year}-${month}-${day}`;
    }

    function parseLocalDate(value) {
      const [year, month, day] = String(value).split("-").map(Number);
      return new Date(year, month - 1, day);
    }

    function formatDate(value) {
      const date = parseLocalDate(value);
      if (Number.isNaN(date.getTime())) return "-";
      return new Intl.DateTimeFormat("id-ID", {
        day: "numeric",
        month: "long",
        year: "numeric"
      }).format(date);
    }

    function updateDateConstraints() {
      borrowDateInput.max = localDateString();
      returnDateInput.min = borrowDateInput.value;
      if (returnDateInput.value && returnDateInput.value < borrowDateInput.value) {
        returnDateInput.value = borrowDateInput.value;
      }
    }

    function renderSchedule() {
      const activeEntries = entries.filter((entry) => !entry.returnedDate);
      const query = activeSearchInput.value.trim().toLowerCase();
      resetActiveSearchBtn.disabled = !query;

      if (activeEntries.length === 0) {
        scheduleContent.innerHTML = `
          <div class="empty-state">
            <h3>Belum ada rencana pengembalian aktif</h3>
            <p>Catatan yang ditambahkan melalui formulir akan muncul di sini. Barang yang sudah dikembalikan tersimpan di halaman <a href="riwayatpeminjamanbarang.php">Riwayat</a>.</p>
          </div>`;
        return;
      }

      const filteredEntries = query
        ? activeEntries.filter((entry) => {
          const haystack = `${entry.name || ""} ${entry.owner || ""}`.toLowerCase();
          return haystack.includes(query);
        })
        : activeEntries;

      if (filteredEntries.length === 0) {
        scheduleContent.innerHTML = `
          <div class="empty-state">
            <h3>Tidak ada peminjaman aktif yang cocok</h3>
            <p>Tidak ditemukan barang atau pemilik yang sesuai dengan "${escapeHtml(activeSearchInput.value.trim())}".</p>
          </div>`;
        return;
      }

      const today = localDateString();
      const sortedEntries = [...filteredEntries].sort((a, b) => a.returnDate.localeCompare(b.returnDate));
      const items = sortedEntries.map((entry) => {
        const due = entry.returnDate <= today;
        const statusText = entry.returnDate < today
          ? "Terlambat"
          : due ? "Jatuh tempo hari ini" : "Belum jatuh tempo";
        const image = entry.imageUrl
          ? `<img src="${escapeHtml(entry.imageUrl)}" alt="" width="44" height="44" style="float:left;object-fit:cover;border-radius:4px;margin-right:12px">`
          : "";

        return `
          <li class="schedule-item">
            <div>
              ${image}
              <h3>${escapeHtml(entry.name)}</h3>
              <p>${entry.quantity} barang · Pemilik: ${escapeHtml(entry.owner)}</p>
              ${entry.purpose ? `<p><strong>Keperluan:</strong> ${escapeHtml(entry.purpose)}</p>` : ""}
              ${entry.condition ? `<p><strong>Kondisi saat dipinjam:</strong> ${escapeHtml(entry.condition)}</p>` : ""}
              ${entry.lastRemindedAt ? `<p><strong>Terakhir diingatkan WA:</strong> ${escapeHtml(entry.lastRemindedAt)}</p>` : ""}
              <div class="schedule-actions">
                <button class="return-button" type="button" data-action="return" data-entry-id="${entry.id}">Tandai Dikembalikan</button>
                <button type="button" data-action="remind" data-entry-id="${entry.id}">Kirim WA ke Admin</button>
                <button type="button" data-action="edit" data-entry-id="${entry.id}">Edit</button>
                <button type="button" data-action="delete" data-entry-id="${entry.id}">Hapus</button>
              </div>
            </div>
            <div class="schedule-date">
              <time datetime="${entry.returnDate}">${formatDate(entry.returnDate)}</time>
              <span class="status${due ? " is-due" : ""}">${statusText}</span>
            </div>
          </li>`;
      }).join("");

      const dueCount = sortedEntries.filter((entry) => entry.returnDate <= today).length;
      const reminder = dueCount > 0
        ? `<div class="reminder-note" role="status"><strong>Perlu perhatian admin</strong><p>Ada ${dueCount} rencana pengembalian yang jatuh tempo atau terlewat.</p><div class="schedule-actions" style="margin-top:10px"><button class="return-button" type="button" data-action="remind-due">Kirim Rekap WA ke Admin</button></div></div>`
        : "";

      scheduleContent.innerHTML = `<ul class="schedule-list">${items}</ul>${reminder}`;
    }

    function scheduleMidnightRefresh() {
      const now = new Date();
      const tomorrow = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1);
      window.setTimeout(() => {
        updateDateConstraints();
        renderSchedule();
        scheduleMidnightRefresh();
      }, tomorrow.getTime() - now.getTime());
    }

    function escapeHtml(value) {
      return value.replace(/[&<>"']/g, (character) => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
      })[character]);
    }

    loadSavedTheme();
    borrowDateInput.value = localDateString();
    returnDateInput.value = localDateString();
    updateDateConstraints();

    (async () => {
      try {
        await loadEntries();
      } catch (error) {
        window.alert(error.message);
      }
      renderSchedule();
      updateNavBadges();
    })();

    [
      [itemNameInput, "Masukkan nama barang."],
      [ownerNameInput, "Masukkan nama pemilik."],
      [editItemNameInput, "Masukkan nama barang."],
      [editOwnerNameInput, "Masukkan nama pemilik."]
    ].forEach(([input, message]) => {
      input.addEventListener("input", () => {
        input.setCustomValidity(input.value.trim() ? "" : message);
      });
    });

    borrowDateInput.addEventListener("change", updateDateConstraints);
    activeSearchInput.addEventListener("input", renderSchedule);
    activeSearchInput.addEventListener("search", renderSchedule);
    resetActiveSearchBtn.addEventListener("click", () => {
      activeSearchInput.value = "";
      renderSchedule();
      activeSearchInput.focus();
    });

    scheduleContent.addEventListener("click", async (event) => {
      if (!(event.target instanceof Element)) return;
      const actionButton = event.target.closest("button[data-action]");
      if (!actionButton) return;

      if (actionButton.dataset.action === "remind-due") {
        const originalText = actionButton.textContent;
        actionButton.disabled = true;
        actionButton.textContent = "Mengirim WA...";
        try {
          const result = await api("entry.remind_due", {});
          await loadEntries();
          renderSchedule();
          window.alert(
            `Rekap pengingat WA ke admin selesai diproses.\nDilaporkan: ${result.sent}\nDilewati (sudah dilaporkan hari ini): ${result.skipped}\nGagal: ${result.failed}`
          );
        } catch (error) {
          window.alert(error.message);
        } finally {
          actionButton.disabled = false;
          actionButton.textContent = originalText;
        }
        return;
      }

      const entryId = Number(actionButton.dataset.entryId);
      const entry = entries.find((item) => item.id === entryId);
      if (!entry) return;

      if (actionButton.dataset.action === "remind") {
        const originalText = actionButton.textContent;
        actionButton.disabled = true;
        actionButton.textContent = "Mengirim WA...";
        try {
          const result = await api("entry.remind", { id: entry.id });
          entry.lastRemindedAt = result.entry.lastRemindedAt;
          renderSchedule();
          window.alert(`Pengingat WA untuk "${entry.name}" berhasil dikirim ke admin.`);
        } catch (error) {
          window.alert(error.message);
        } finally {
          actionButton.disabled = false;
          actionButton.textContent = originalText;
        }
      } else if (actionButton.dataset.action === "return") {
        try {
          const updated = await api("entry.return", { id: entry.id });
          entry.returnedDate = updated.returnedDate;
        } catch (error) {
          window.alert(error.message);
          return;
        }
        renderSchedule();
        updateNavBadges();
      } else if (actionButton.dataset.action === "edit") {
        editForm.dataset.entryId = String(entry.id);
        editForm.elements.namedItem("item-name").value = entry.name;
        editForm.elements.namedItem("quantity").value = String(entry.quantity);
        editForm.elements.namedItem("owner-name").value = entry.owner;
        editForm.elements.namedItem("owner-phone").value = entry.phone;
        editForm.elements.namedItem("loan-purpose").value = entry.purpose;
        editForm.elements.namedItem("item-condition").value = entry.condition;
        editReturnDateInput.min = entry.borrowDate;
        editReturnDateInput.value = entry.returnDate;
        editDialog.showModal();
      } else if (actionButton.dataset.action === "delete") {
        if (!window.confirm(`Hapus catatan "${entry.name}"?`)) return;
        try {
          await api("entry.delete", { id: entry.id });
        } catch (error) {
          window.alert(error.message);
          return;
        }
        entries.splice(entries.indexOf(entry), 1);
        renderSchedule();
        updateNavBadges();
      }
    });

    document.querySelector("#cancel-edit").addEventListener("click", () => {
      editDialog.close();
    });

    editForm.addEventListener("submit", async (event) => {
      event.preventDefault();
      if (!editForm.reportValidity()) return;

      const entryId = Number(editForm.dataset.entryId);
      const entry = entries.find((item) => item.id === entryId);
      if (!entry) return;

      const formData = new FormData(editForm);
      let updated;
      try {
        updated = await api("entry.update", {
          id: entryId,
          name: String(formData.get("item-name")).trim(),
          quantity: Number(formData.get("quantity")),
          owner: String(formData.get("owner-name")).trim(),
          phone: String(formData.get("owner-phone")).trim(),
          returnDate: String(formData.get("return-date")),
          purpose: String(formData.get("loan-purpose")).trim(),
          condition: String(formData.get("item-condition")).trim()
        });
      } catch (error) {
        window.alert(error.message);
        return;
      }
      Object.assign(entry, updated);
      editDialog.close();
      renderSchedule();
      updateNavBadges();
    });

    function readCompressedImage(file) {
      return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onload = async () => {
          const img = new Image();
          img.onload = async () => {
            try {
              resolve(await window.compressImageData(img, { maxDimension: 240 }));
            } catch (error) {
              reject(error);
            }
          };
          img.onerror = () => reject(new Error("File gambar tidak dapat dibuka."));
          img.src = String(reader.result);
        };
        reader.onerror = () => reject(new Error("File gambar gagal dibaca."));
        reader.readAsDataURL(file);
      });
    }

    imageInput.addEventListener("change", () => {
      const selectionId = ++imageSelectionId;
      const file = imageInput.files[0];
      previewUrl = "";
      imagePreview.removeAttribute("src");
      imagePreview.classList.remove("is-visible");
      if (!file) return;
      if (!file.type.startsWith("image/")) {
        imageInput.setCustomValidity("Pilih file gambar.");
        imageInput.reportValidity();
        imageInput.setCustomValidity("");
        imageInput.value = "";
        return;
      }
      imageInput.setCustomValidity("");
      imageTitle.textContent = file.name;
      imageHint.textContent = "Sedang mengompres foto...";
      imageCompressionPromise = (async () => {
        try {
          const compressedImage = await readCompressedImage(file);
          if (selectionId !== imageSelectionId) return;
          previewUrl = compressedImage;
          imagePreview.src = previewUrl;
          imagePreview.classList.add("is-visible");
          imageHint.textContent = "Foto dikompres otomatis dan siap ditambahkan ke catatan";
        } catch (error) {
          if (selectionId !== imageSelectionId) return;
          previewUrl = "";
          imageInput.value = "";
          imageHint.textContent = "Foto gagal diproses. Silakan pilih gambar lain.";
          window.alert(error.message);
        }
      })();
    });

    form.addEventListener("submit", async (event) => {
      event.preventDefault();
      updateDateConstraints();
      if (!form.reportValidity()) return;

      while (true) {
        const selectionId = imageSelectionId;
        await imageCompressionPromise;
        if (selectionId === imageSelectionId) break;
      }

      const formData = new FormData(form);
      let created;
      imageInput.disabled = true;
      try {
        created = await api("entry.create", {
          name: String(formData.get("item-name")).trim(),
          quantity: Number(formData.get("quantity")),
          borrowDate: String(formData.get("borrow-date")),
          returnDate: String(formData.get("return-date")),
          owner: String(formData.get("owner-name")).trim(),
          phone: String(formData.get("owner-phone")).trim(),
          purpose: String(formData.get("loan-purpose")).trim(),
          condition: String(formData.get("item-condition")).trim(),
          imageUrl: previewUrl
        });
      } catch (error) {
        imageInput.disabled = false;
        window.alert(error.message);
        return;
      }
      entries.push(created);

      form.reset();
      imageSelectionId += 1;
      imageInput.disabled = false;
      borrowDateInput.value = localDateString();
      returnDateInput.value = localDateString();
      previewUrl = "";
      imagePreview.removeAttribute("src");
      imagePreview.classList.remove("is-visible");
      imageTitle.textContent = "Ambil atau unggah foto";
      imageHint.textContent = "Ketuk untuk mengambil foto atau memilih gambar";
      updateDateConstraints();
      activeSearchInput.value = "";
      renderSchedule();
      updateNavBadges();
      document.querySelector("#rencana-pengembalian").scrollIntoView({ behavior: "smooth", block: "start" });
    });

    scheduleMidnightRefresh();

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
  </script>
</body>
</html>