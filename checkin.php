<!doctype html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f5f2e9">
  <title>Check-in Absensi Sie Perlengkapan</title>
  <style>
    :root {
      color-scheme: light;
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
      min-width: 320px;
      margin: 0;
      background: var(--page);
      color: var(--ink);
      font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
      line-height: 1.5;
    }

    a,
    button,
    label,
    input {
      cursor: pointer;
    }

    input,
    button {
      font: inherit;
    }

    a {
      color: var(--green);
    }

    a:hover {
      color: var(--green-hover);
    }

    :focus-visible {
      outline: 3px solid var(--focus);
      outline-offset: 3px;
    }

    .page-shell {
      width: min(100% - 32px, 560px);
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
      color: var(--ink);
      font-size: 0.96rem;
      font-weight: 750;
      letter-spacing: -0.02em;
      text-decoration: none;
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
      padding-block: 36px 24px;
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
      margin-bottom: 10px;
      font-size: clamp(1.85rem, 5vw, 2.5rem);
      letter-spacing: -0.045em;
      line-height: 1.1;
    }

    .intro-copy {
      margin-bottom: 0;
      color: var(--ink-muted);
      font-size: 1rem;
    }

    .panel {
      border: 1px solid var(--line);
      border-radius: 10px;
      padding: clamp(20px, 4vw, 28px);
      background: var(--surface);
    }

    .session-meta {
      margin-bottom: 18px;
      border-bottom: 1px solid var(--line);
      padding-bottom: 14px;
    }

    .session-meta p {
      margin: 0 0 4px;
      color: var(--ink-muted);
      font-size: 0.9rem;
    }

    .session-meta strong {
      color: var(--ink);
    }

    .field {
      margin-bottom: 16px;
    }

    .field label {
      display: block;
      margin-bottom: 7px;
      font-size: 0.92rem;
      font-weight: 680;
    }

    .field input {
      width: 100%;
      min-height: 48px;
      border: 1px solid var(--line);
      border-radius: 5px;
      padding: 10px 12px;
      background: var(--surface);
      color: var(--ink);
    }

    .field input:hover {
      border-color: var(--green);
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 48px;
      width: 100%;
      border: 1px solid var(--green);
      border-radius: 5px;
      padding: 10px 18px;
      background: var(--green);
      color: #fffefa;
      font-weight: 700;
      text-decoration: none;
    }

    :root[data-theme="dark"] .btn {
      color: #17231d;
    }

    .btn:hover {
      border-color: var(--green-hover);
      background: var(--green-hover);
      color: var(--surface);
    }

    .btn--secondary {
      margin-top: 10px;
      border-color: var(--line);
      background: var(--surface);
      color: var(--ink);
    }

    :root[data-theme="dark"] .btn--secondary {
      color: var(--ink);
    }

    .btn--secondary:hover {
      border-color: var(--green);
      background: var(--surface-muted);
      color: var(--ink);
    }

    .notice {
      margin-top: 16px;
      border-left: 3px solid var(--rust);
      padding: 12px 14px;
      background: var(--rust-soft);
      color: var(--ink);
      font-size: 0.9rem;
    }

    .notice.is-success {
      border-left-color: var(--green);
      background: var(--green-soft);
    }

    .notice strong {
      display: block;
      margin-bottom: 2px;
    }

    .notice p {
      margin: 0;
    }

    .page-footer {
      margin-top: 28px;
      border-top: 1px solid var(--line);
      padding-top: 14px;
      color: var(--ink-muted);
      font-size: 0.82rem;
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
      <span class="wordmark">Absensi sie perlengkapan</span>
      <button class="theme-toggle" id="theme-toggle" type="button" aria-pressed="false">Mode gelap</button>
    </header>

    <main id="atas">
      <section class="intro" aria-labelledby="page-title">
        <p class="draft-note">Halaman check-in kehadiran anggota sie perlengkapan.</p>
        <h1 id="page-title">Check-in kehadiran</h1>
        <p class="intro-copy" id="page-subtitle">Masukkan NIM Anda yang terdaftar pada sie perlengkapan untuk mencatat kehadiran.</p>
      </section>

      <section class="panel" id="checkin-panel" aria-live="polite">
        <p>Memeriksa sesi QR...</p>
      </section>
    </main>

    <footer class="page-footer">
      Sie Perlengkapan. Silakan tutup halaman ini setelah selesai.
    </footer>
  </div>

  <script>
    const THEME_KEY = "makasi_theme_v1";

    const themeToggle = document.querySelector("#theme-toggle");
    const pageTitle = document.querySelector("#page-title");
    const pageSubtitle = document.querySelector("#page-subtitle");
    const panel = document.querySelector("#checkin-panel");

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
        // Ignore storage errors
      }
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

    async function api(action, params = {}) {
      const query = new URLSearchParams(Object.assign({ action }, params));
      const response = await fetch(`api.php?${query.toString()}`);
      const data = await response.json().catch(() => null);
      if (!response.ok || !data || data.error) {
        throw new Error((data && data.error) || "Permintaan ke server gagal.");
      }
      return data;
    }

    async function apiPost(action, body) {
      const response = await fetch(`api.php?action=${encodeURIComponent(action)}`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(body)
      });
      const data = await response.json().catch(() => null);
      if (!response.ok || !data || data.error) {
        throw new Error((data && data.error) || "Permintaan ke server gagal.");
      }
      return data;
    }

    function formatDate(value) {
      const [year, month, day] = String(value).split("-").map(Number);
      const date = new Date(year, month - 1, day);
      if (Number.isNaN(date.getTime())) return value;
      return new Intl.DateTimeFormat("id-ID", {
        day: "numeric",
        month: "long",
        year: "numeric"
      }).format(date);
    }

    function showSuccessView(member, date, session, timeText, alreadyRecorded) {
      pageTitle.textContent = "Anda berhasil absen";
      pageSubtitle.textContent = alreadyRecorded
        ? "Kehadiran Anda untuk sesi ini sudah tercatat sebelumnya."
        : "Terima kasih, kehadiran Anda telah tercatat. Anda dapat menutup halaman ini.";
      panel.innerHTML = `
        <div class="notice is-success" role="status">
          <strong>${alreadyRecorded ? "Sudah tercatat hadir" : "Absensi berhasil dicatat"}</strong>
          <p>Selamat bertugas, ${escapeHtml(member.name)}.</p>
        </div>
        <div class="session-meta" style="margin-top:16px;margin-bottom:0;border-bottom:0;padding-bottom:0">
          <p>Nama: <strong>${escapeHtml(member.name)}</strong></p>
          <p>NIM: <strong>${escapeHtml(member.nim)}</strong></p>
          ${member.role ? `<p>Tugas: <strong>${escapeHtml(member.role)}</strong></p>` : ""}
          <p>Tanggal kegiatan: <strong>${escapeHtml(formatDate(date))}</strong></p>
          <p>Sesi / Shift: <strong>${escapeHtml(session)}</strong></p>
          ${timeText ? `<p>Jam datang: <strong>${escapeHtml(timeText)}</strong></p>` : ""}
        </div>`;
    }

    async function initCheckIn() {
      const params = new URLSearchParams(window.location.search);
      const date = params.get("date") || "";
      const session = params.get("session") || "";
      const token = params.get("token") || "";

      let valid = false;
      try {
        const result = await api("checkin_session", { date, session, token });
        valid = Boolean(result.valid);
      } catch {
        valid = false;
      }

      if (!valid) {
        panel.innerHTML = `
          <div class="notice" role="alert">
            <strong>Sesi QR tidak valid atau sudah kedaluwarsa</strong>
            <p>Silakan scan ulang QR Code absensi yang aktif untuk sesi kegiatan ini.</p>
          </div>`;
        return;
      }

      panel.innerHTML = `
        <div class="session-meta">
          <p>Tanggal kegiatan: <strong>${escapeHtml(formatDate(date))}</strong></p>
          <p>Sesi / Shift: <strong>${escapeHtml(session)}</strong></p>
        </div>
        <form id="checkin-form">
          <div class="field">
            <label for="checkin-nim">Masukkan NIM Anda</label>
            <input id="checkin-nim" name="nim" type="text" placeholder="Contoh: 2301001" required autocomplete="off" maxlength="30">
          </div>
          <button class="btn" type="submit">Kirim Absensi</button>
        </form>
        <div id="checkin-feedback" aria-live="polite"></div>`;

      const form = document.querySelector("#checkin-form");
      const nimInput = document.querySelector("#checkin-nim");
      const feedback = document.querySelector("#checkin-feedback");
      nimInput.focus();

      form.addEventListener("submit", async (event) => {
        event.preventDefault();
        const nim = nimInput.value.trim();
        if (!nim) {
          nimInput.setCustomValidity("Masukkan NIM terlebih dahulu.");
          nimInput.reportValidity();
          nimInput.setCustomValidity("");
          return;
        }

        let result;
        try {
          result = await apiPost("attendance.checkin", { date, session, token, nim });
        } catch (error) {
          feedback.innerHTML = `
            <div class="notice" role="alert">
              <strong>Absensi ditolak</strong>
              <p>${escapeHtml(error.message)}</p>
            </div>`;
          nimInput.select();
          nimInput.focus();
          return;
        }

        showSuccessView(result.member, result.date, result.session, result.checkIn || "", result.already);
      });
    }

    themeToggle.addEventListener("click", () => {
      const nextTheme = document.documentElement.dataset.theme === "dark" ? "light" : "dark";
      applyTheme(nextTheme);
      try {
        window.localStorage.setItem(THEME_KEY, nextTheme);
      } catch {
        // Ignore storage errors
      }
    });

    loadSavedTheme();
    initCheckIn();
  </script>
</body>
</html>
