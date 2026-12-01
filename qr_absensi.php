<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f5f2e9">
  <title>QR Absensi Aktif</title>
  <style>
    :root {
      color-scheme: light;
      --page: #f5f2e9;
      --surface: #fffefa;
      --ink: #20372d;
      --ink-muted: #52635a;
      --line: #c9d0c7;
      --green: #24533e;
      --rust: #963f2e;
      --focus: #a64e2d;
    }

    :root[data-theme="dark"] {
      color-scheme: dark;
      --page: #17231d;
      --surface: #202f27;
      --ink: #f0f2e9;
      --ink-muted: #c0cabe;
      --line: #506257;
      --green: #a8cfb3;
      --rust: #f0a08a;
      --focus: #f0a08a;
    }

    * { box-sizing: border-box; }

    body {
      min-width: 320px;
      min-height: 100vh;
      margin: 0;
      background: var(--page);
      color: var(--ink);
      font-family: Arial, sans-serif;
    }

    button, a { cursor: pointer; }

    :focus-visible {
      outline: 3px solid var(--focus);
      outline-offset: 3px;
    }

    .topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      width: min(100% - 32px, 1100px);
      min-height: 64px;
      margin-inline: auto;
      border-bottom: 1px solid var(--line);
    }

    .topbar strong { font-size: 1rem; }

    .actions {
      display: flex;
      gap: 8px;
    }

    .btn {
      min-height: 44px;
      border: 1px solid var(--line);
      border-radius: 6px;
      padding: 9px 13px;
      background: var(--surface);
      color: var(--ink);
      font: 700 0.88rem Arial, sans-serif;
      text-decoration: none;
    }

    .btn:hover { border-color: var(--green); }

    main {
      display: grid;
      grid-template-columns: minmax(0, 1fr) minmax(280px, 380px);
      gap: clamp(24px, 5vw, 72px);
      align-items: center;
      width: min(100% - 32px, 1100px);
      min-height: calc(100vh - 64px);
      margin-inline: auto;
      padding-block: 32px;
    }

    .qr-panel {
      display: grid;
      place-items: center;
      min-height: 520px;
    }

    .qr-box {
      display: grid;
      place-items: center;
      width: min(70vh, 520px);
      max-width: 100%;
      aspect-ratio: 1;
      border: 1px solid var(--line);
      border-radius: 12px;
      background: #ffffff;
      padding: clamp(12px, 3vw, 28px);
      box-shadow: 0 16px 40px rgba(32, 55, 45, 0.12);
    }

    .qr-box svg {
      width: 100%;
      height: 100%;
    }

    .info-panel {
      border-left: 3px solid var(--green);
      padding-left: 20px;
    }

    h1 {
      margin: 0 0 12px;
      font-size: clamp(2rem, 5vw, 4rem);
      letter-spacing: -0.05em;
      line-height: 0.95;
    }

    .session-info {
      margin: 0 0 22px;
      color: var(--ink-muted);
      font-size: 1.05rem;
      line-height: 1.55;
    }

    .session-info strong {
      display: block;
      color: var(--ink);
      font-size: 1.15rem;
    }

    .summary {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 8px;
      margin: 0;
    }

    .summary-item {
      border: 1px solid var(--line);
      border-radius: 8px;
      padding: 12px;
      background: var(--surface);
    }

    .summary-item span {
      display: block;
      color: var(--ink-muted);
      font-size: 0.78rem;
    }

    .summary-item strong {
      display: block;
      margin-top: 2px;
      font-size: 1.8rem;
    }

    .notice {
      border: 1px solid var(--rust);
      border-radius: 8px;
      padding: 16px;
      background: var(--surface);
    }

    .notice strong { display: block; margin-bottom: 4px; }

    @media (max-width: 760px) {
      main {
        grid-template-columns: 1fr;
        min-height: auto;
      }

      .qr-panel {
        min-height: 0;
      }

      .qr-box {
        width: min(82vw, 520px);
      }

      .info-panel {
        border-left: 0;
        border-top: 3px solid var(--green);
        padding: 18px 0 0;
      }

      h1 { font-size: 2.2rem; }
    }

    @media (prefers-reduced-motion: reduce) {
      * { scroll-behavior: auto !important; }
    }

    @media print {
      .topbar { display: none; }
      main { width: 100%; min-height: 100vh; }
      body { background: #ffffff; }
    }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js" defer></script>
</head>
<body>
  <header class="topbar">
    <strong>Sie Perlengkapan</strong>
    <div class="actions">
      <button class="btn" id="theme-toggle" type="button" aria-pressed="false">Mode gelap</button>
      <button class="btn" id="print-page" type="button">Cetak</button>
    </div>
  </header>

  <main>
    <section class="qr-panel" id="qr-panel" aria-label="QR Code absensi aktif">
      <div class="qr-box" id="qr-box"></div>
    </section>
    <section class="info-panel" id="info-panel" aria-live="polite">
      <p>Memuat informasi sesi...</p>
    </section>
  </main>

  <script>
    const THEME_KEY = "makasi_theme_v1";
    const themeToggle = document.querySelector("#theme-toggle");
    const qrBox = document.querySelector("#qr-box");
    const infoPanel = document.querySelector("#info-panel");

    function applyTheme(theme) {
      const isDark = theme === "dark";
      document.documentElement.dataset.theme = isDark ? "dark" : "light";
      themeToggle.setAttribute("aria-pressed", String(isDark));
      themeToggle.textContent = isDark ? "Mode terang" : "Mode gelap";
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

    function formatDate(value) {
      const [year, month, day] = String(value).split("-").map(Number);
      const date = new Date(year, month - 1, day);
      if (Number.isNaN(date.getTime())) return value;
      return new Intl.DateTimeFormat("id-ID", {
        weekday: "long",
        day: "numeric",
        month: "long",
        year: "numeric"
      }).format(date);
    }

    async function api(action, params = {}) {
      const query = new URLSearchParams(Object.assign({ action }, params));
      const response = await fetch(`api.php?${query.toString()}`);
      const data = await response.json().catch(() => null);
      if (!response.ok || !data || data.error) {
        throw new Error((data && data.error) || "Permintaan ke server gagal.");
      }
      return data;
    }

    async function init() {
      const params = new URLSearchParams(window.location.search);
      const date = params.get("date") || "";
      const session = params.get("session") || "";
      const token = params.get("token") || "";

      try {
        const sessionResult = await api("checkin_session", { date, session, token });
        if (!sessionResult.valid) throw new Error("Sesi QR ini tidak aktif.");

        if (typeof window.qrcode !== "function") {
          throw new Error("Pustaka QR belum siap. Muat ulang halaman.");
        }

        const checkInUrl = new URL("checkin.php", window.location.href);
        checkInUrl.searchParams.set("date", date);
        checkInUrl.searchParams.set("session", session);
        checkInUrl.searchParams.set("token", token);

        const qr = window.qrcode(0, "M");
        qr.addData(checkInUrl.toString());
        qr.make();
        qrBox.innerHTML = qr.createSvgTag({ scalable: true, margin: 1 });

        const records = await api("attendance");
        const sessionRecords = records.filter((item) =>
          item.date === date && item.session === session
        );
        const present = sessionRecords.filter((item) => item.status === "Hadir").length;
        const lateOrExcused = sessionRecords.filter((item) =>
          item.status === "Terlambat" || item.status === "Izin"
        ).length;
        const absent = sessionRecords.filter((item) => item.status === "Tidak hadir").length;
        const pending = sessionRecords.filter((item) => item.status === "Belum dicek").length;

        infoPanel.innerHTML = `
          <h1>Scan untuk absen</h1>
          <p class="session-info">
            <strong>${escapeHtml(formatDate(date))}</strong>
            Sesi: ${escapeHtml(session)}
          </p>
          <div class="summary" aria-label="Ringkasan absensi sesi">
            <div class="summary-item"><span>Total tercatat</span><strong>${sessionRecords.length}</strong></div>
            <div class="summary-item"><span>Hadir</span><strong>${present}</strong></div>
            <div class="summary-item"><span>Terlambat / Izin</span><strong>${lateOrExcused}</strong></div>
            <div class="summary-item"><span>Tidak hadir / Belum dicek</span><strong>${absent + pending}</strong></div>
          </div>`;
      } catch (error) {
        qrBox.innerHTML = "";
        infoPanel.innerHTML = `
          <div class="notice" role="alert">
            <strong>QR tidak aktif</strong>
            <span>${escapeHtml(error.message)}</span>
          </div>`;
      }
    }

    themeToggle.addEventListener("click", () => {
      const nextTheme = document.documentElement.dataset.theme === "dark" ? "light" : "dark";
      applyTheme(nextTheme);
      try { localStorage.setItem(THEME_KEY, nextTheme); } catch {}
    });

    document.querySelector("#print-page").addEventListener("click", () => window.print());

    try {
      const savedTheme = localStorage.getItem(THEME_KEY);
      if (savedTheme === "dark" || savedTheme === "light") applyTheme(savedTheme);
    } catch {}

    init();
  </script>
</body>
</html>
