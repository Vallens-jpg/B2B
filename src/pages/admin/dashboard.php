<!DOCTYPE html>
<html lang="id">
<head>
  <script src="../../assets/js/admin-guard.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Staplr Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    /* Design tokens — disamakan dengan branch perusahaan (dashboard.css :root) */
    :root {
      --font-main: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      --color-navy: #122f51;
      --color-navy-dark: #0d223c;
      --color-yellow: #ffc700;
      --color-avatar-green: #155f50;
      --color-bg-main: #f8fafc;
      --color-card-bg: #ffffff;
      --color-border: #e8ecf2;
      --color-text-dark: #0f172a;
      --color-text-muted: #64748b;
      --sidebar-width: 215px;
      --radius-card: 16px;
      --radius-pill: 999px;
      --shadow-card: 0 2px 12px -2px rgba(18, 47, 81, 0.04);
    }

    /* Transisi halaman: fade-in halus saat pindah halaman. */
    @keyframes staplr-fade-in { from { opacity: 0; } to { opacity: 1; } }
    @media (prefers-reduced-motion: no-preference) {
      body { animation: staplr-fade-in 0.25s ease-out; }
    }

    /* ==========================================================
       STAPLR ADMIN - DASHBOARD (PIXEL-PERFECT REPLICA)
       Reference: media_1793680693993_c2b7f3e8.png
       ========================================================== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    body {
      display: flex;
      min-height: 100vh;
      background: #f8fafc;
      color: #0f2a4a;
      overflow-x: hidden;
    }

    /* ============ SIDEBAR ============ */
    .sidebar {
      width: 215px;
      flex-shrink: 0;
      background: linear-gradient(180deg, #87ab95 0%, #afc5aa 30%, #ebedc8 55%, #d2dcba 75%, #82a78f 100%);
      padding: 20px 14px;
      display: flex;
      flex-direction: column;
      position: sticky;
      top: 0;
      height: 100vh;
      overflow-y: auto;
      border-right: 1px solid rgba(0, 0, 0, 0.04);
    }

    .sidebar-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 2px 8px 18px;
      text-decoration: none;
      user-select: none;
    }

    .sidebar-brand-icon {
      height: 34px;
      width: auto;
      object-fit: contain;
      filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.08));
    }

    .sidebar-brand-name {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 1.25rem;
      font-weight: 800;
      color: #122f51;
      letter-spacing: -0.02em;
    }

    .sidebar-brand-dot {
      color: #ffc700;
      font-size: 1.1rem;
      line-height: 1;
    }

    .menu {
      display: flex;
      flex-direction: column;
      gap: 3px;
    }

    .menu-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 9px 12px;
      border-radius: 12px;
      font-size: 0.92rem;
      font-weight: 600;
      text-decoration: none;
      color: #1a3327;
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
      white-space: nowrap;
    }

    .menu-item .icon {
      width: 20px;
      height: 20px;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .menu-item .icon svg {
      width: 100%;
      height: 100%;
      display: block;
      stroke: #ffc700;
      stroke-width: 2.2;
      stroke-linecap: round;
      stroke-linejoin: round;
      fill: none;
    }

    .menu-item.active .icon svg {
      fill: rgba(255, 199, 0, 0.25);
    }

    .menu-item:hover {
      background: rgba(255, 255, 255, 0.28);
      color: #0d2218;
    }

    .menu-item.active {
      background: rgba(255, 255, 255, 0.52);
      color: #0b1f14;
      font-weight: 700;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    /* ============ MAIN LAYOUT ============ */
    .main {
      flex: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
    }

    /* ============ TOPBAR ============ */
    .topbar {
      background: #ffffff;
      padding: 18px 36px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid #e8ecf2;
    }

    .topbar h1 {
      font-size: 1.45rem;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: -0.02em;
    }

    .admin-profile {
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 14.5px;
      font-weight: 600;
      color: #0f2a4a;
      cursor: pointer;
      padding: 6px 12px;
      border-radius: 20px;
      transition: background 0.15s ease;
    }

    .admin-profile:hover {
      background: #f1f5f9;
    }

    .admin-avatar {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: #155f50;
      flex-shrink: 0;
    }

    /* ============ POPUP PROFIL ADMIN (dropdown di topbar) ============ */
    .topbar-actions {
      display: flex;
      align-items: center;
      gap: 10px;
      position: relative;
    }

    .admin-profile .chevron {
      width: 15px;
      height: 15px;
      stroke: #64748b;
      flex-shrink: 0;
      transition: transform 0.2s ease;
    }

    .admin-profile.open .chevron {
      transform: rotate(180deg);
    }

    .admin-dropdown {
      position: absolute;
      top: calc(100% + 10px);
      right: 0;
      width: 248px;
      background: #ffffff;
      border: 1px solid #e8ecf2;
      border-radius: 16px;
      box-shadow: 0 12px 32px -8px rgba(18, 47, 81, 0.18);
      padding: 8px;
      display: none;
      z-index: 100;
    }

    .admin-dropdown.show {
      display: block;
    }

    .dropdown-head {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 12px;
    }

    .dropdown-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #155f50;
      flex-shrink: 0;
    }

    .dropdown-name {
      font-size: 14px;
      font-weight: 700;
      color: #0f172a;
      letter-spacing: -0.01em;
    }

    .dropdown-status {
      display: flex;
      align-items: center;
      gap: 6px;
      margin-top: 2px;
      font-size: 12px;
      font-weight: 600;
      color: #16a34a;
    }

    .dropdown-status::before {
      content: '';
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #22c55e;
    }

    .dropdown-divider {
      height: 1px;
      background: #f1f5f9;
      margin: 4px 4px 6px;
    }

    .dropdown-logout {
      display: flex;
      align-items: center;
      gap: 9px;
      width: 100%;
      padding: 10px 12px;
      border: none;
      border-radius: 10px;
      background: transparent;
      color: #dc2626;
      font-family: inherit;
      font-size: 13.5px;
      font-weight: 700;
      text-align: left;
      cursor: pointer;
      transition: background 0.15s ease;
    }

    .dropdown-logout:hover {
      background: #fef2f2;
    }

    .dropdown-logout svg {
      width: 17px;
      height: 17px;
      stroke: #dc2626;
      flex-shrink: 0;
    }

    /* ============ CONTENT ============ */
    .content {
      padding: 24px 36px 36px;
      flex: 1;
    }

    /* ============ 4 STAT CARDS ============ */
    .stat-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin-bottom: 24px;
    }

    .stat-card {
      background: #ffffff;
      border: 1px solid #e8ecf2;
      border-radius: 16px;
      padding: 22px 24px;
      box-shadow: 0 2px 12px -2px rgba(18, 47, 81, 0.04);
      cursor: pointer;
      transition: all 0.15s ease;
    }

    .stat-card:hover {
      border-color: #cbd5e1;
      box-shadow: 0 4px 12px rgba(15, 42, 74, 0.08);
      transform: translateY(-2px);
    }

    .stat-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 12px;
    }

    .stat-label {
      font-size: 14px;
      color: #64748b;
      font-weight: 500;
    }

    .stat-icon {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .stat-icon svg {
      width: 19px;
      height: 19px;
    }

    .stat-icon.blue   { background: #eff6ff; }
    .stat-icon.amber  { background: #fef3c7; }
    .stat-icon.red    { background: #fee2e2; }
    .stat-icon.emerald{ background: #ecfdf5; }

    .stat-value {
      font-size: 30px;
      font-weight: 800;
      color: #0f2a4a;
      letter-spacing: -0.5px;
      margin-bottom: 0;
      line-height: 1.15;
    }

    /* ============ STATISTIK TRANSAKSI BULANAN (CHART) ============ */
    .chart-card {
      background: #ffffff;
      border: 1px solid #e8ecf2;
      border-radius: 16px;
      padding: 24px 26px 26px;
      box-shadow: 0 2px 12px -2px rgba(18, 47, 81, 0.04);
    }

    .chart-head {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      margin-bottom: 22px;
    }

    .chart-head h2 {
      font-size: 18px;
      font-weight: 800;
      color: #0f2a4a;
      letter-spacing: -0.2px;
      margin-bottom: 0;
    }

    .btn-period {
      background: #0f2a4a;
      color: #ffffff;
      border: none;
      font-size: 13px;
      font-weight: 600;
      padding: 7px 18px;
      border-radius: 999px;
      cursor: pointer;
      transition: all 0.15s ease;
    }

    .btn-period:hover {
      background: #17385f;
    }

    /* Outer chart plot area container */
    .chart-plot {
      background: #f8fafc;
      border: 1px solid #e8ecf2;
      border-radius: 12px;
      padding: 16px 12px 14px 12px;
    }

    .chart-svg {
      width: 100%;
      height: auto;
      display: block;
    }

    /* Legenda garis grafik */
    .chart-legend {
      display: flex;
      gap: 1.25rem;
      padding: 0 4px 12px;
      font-size: 0.82rem;
      font-weight: 600;
      color: #64748b;
    }
    .legend-item { display: inline-flex; align-items: center; gap: 0.4rem; }
    .legend-dot { width: 10px; height: 10px; border-radius: 9999px; display: inline-block; }

    /* ============ TOAST NOTIFICATION ============ */
    .toast-container {
      position: fixed;
      bottom: 24px;
      right: 24px;
      z-index: 9999;
      display: flex;
      flex-direction: column;
      gap: 10px;
      pointer-events: none;
    }

    .toast {
      pointer-events: auto;
      min-width: 300px;
      max-width: 420px;
      background: #0f2a4a;
      color: #ffffff;
      border-radius: 10px;
      padding: 12px 18px;
      box-shadow: 0 10px 25px -5px rgba(15, 42, 74, 0.4), 0 8px 10px -6px rgba(0, 0, 0, 0.2);
      display: flex;
      align-items: center;
      gap: 12px;
      animation: slideToastIn 0.25s cubic-bezier(0.16, 1, 0.3, 1);
      transition: opacity 0.25s, transform 0.25s;
    }

    .toast.toast-leave {
      opacity: 0;
      transform: translateX(30px);
    }

    @keyframes slideToastIn {
      from { opacity: 0; transform: translateY(20px) scale(0.95); }
      to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .toast-icon {
      width: 22px;
      height: 22px;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .toast-icon svg {
      width: 100%;
      height: 100%;
    }

    .toast-message {
      font-size: 13.5px;
      font-weight: 600;
      line-height: 1.4;
      flex: 1;
    }

    /* ============ TABEL ORDER TERBARU (desain .table-card yang sama
       dengan halaman admin dispute / manajemen-user) ============ */
    .orders-card {
      margin-top: 24px;
    }

    .orders-head {
      padding: 22px 26px 0;
    }

    .orders-head h2 {
      font-size: 18px;
      font-weight: 800;
      color: #0f2a4a;
      letter-spacing: -0.2px;
    }

    .table-card {
      background: #ffffff;
      border: 1px solid #e8ecf2;
      border-radius: 16px;
      box-shadow: 0 2px 12px -2px rgba(18, 47, 81, 0.04);
      overflow: hidden;
    }

    .table-container {
      width: 100%;
      overflow-x: auto;
    }

    .table-container table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }

    .table-container thead {
      background: #f8fafc;
      border-bottom: 1px solid #e2e8f0;
    }

    .table-container thead th {
      background: #f8fafc;
      padding: 15px 20px;
      font-size: 13px;
      font-weight: 700;
      color: #64748b;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      white-space: nowrap;
    }

    .table-container tbody tr {
      border-bottom: 1px solid #edf1f6;
      transition: background-color 0.1s ease;
    }

    .table-container tbody tr:hover {
      background-color: #fbfcfe;
    }

    .table-container tbody td {
      padding: 16px 20px;
      font-size: 14px;
      color: #334155;
      vertical-align: middle;
      white-space: nowrap;
    }

    .td-id {
      font-weight: 700;
      color: #0f2a4a;
      font-size: 13.5px;
    }

    .badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 12px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 600;
      white-space: nowrap;
      height: 26px;
      box-sizing: border-box;
    }

    .badge-dot {
      font-size: 9px;
      line-height: 1;
    }

    .badge-pending {
      background: #fff4cc;
      color: #8a6400;
      border: 1px solid #fde68a;
    }

    .badge-waiting {
      background: #e0f2fe;
      color: #0369a1;
      border: 1px solid #bae6fd;
    }

    .badge-approved {
      background: #e3f6ec;
      color: #14803f;
      border: 1px solid #a7f3d0;
    }

    .badge-rejected {
      background: #fde8e8;
      color: #b42318;
      border: 1px solid #fecaca;
    }

    .btn-detail {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      height: 35px;
      padding: 0 18px;
      background: #ffffff;
      border: 1px solid #d0d5dd;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 600;
      color: #0f2a4a;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.15s ease;
      white-space: nowrap;
      font-family: inherit;
    }

    .btn-detail:hover {
      background: #f8fafc;
      border-color: #cbd5e1;
    }

    .card-footer {
      padding: 14px 22px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-top: 1px solid #edf1f6;
      background: #ffffff;
    }

    .footer-info {
      font-size: 13px;
      color: #64748b;
      font-weight: 500;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1200px) {
      .stat-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 820px) {
      body {
        flex-direction: column;
      }
      .sidebar {
        width: 100%;
        height: auto;
        position: static;
        padding: 20px;
      }
      .topbar {
        padding: 0 20px;
      }
      .content {
        padding: 20px;
      }
      .stat-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <!-- ==================== SIDEBAR ==================== -->
  <aside class="sidebar">
    <a href="dashboard.php" class="sidebar-brand" title="Dashboard Staplr"><img src="../../assets/img/logo-transparent.png" alt="Staplr Icon" class="sidebar-brand-icon"><span class="sidebar-brand-name">Staplr<span class="sidebar-brand-dot">.</span></span></a>

    <!-- Navigation Menu -->
    <nav class="menu">
      <!-- 1. Dashboard (Active) -->
      <a class="menu-item active" href="dashboard.php">
        <span class="icon">
          <svg viewBox="0 0 24 24" fill="rgba(255,199,0,0.25)" stroke="#ffc700" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
        </span>
        <span>Dashboard</span>
      </a>

      <!-- 2. Verifikasi -->
      <a class="menu-item" href="verifikasi.php">
        <span class="icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="#ffc700" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 L20 6 V11 C20 16 16.5 20 12 21 C7.5 20 4 16 4 11 V6 Z"/><path d="M9 12 L11 14 L15 10"/></svg>
        </span>
        <span>Verifikasi</span>
      </a>

      <!-- 3. Dispute -->
      <a class="menu-item" href="dispute.php">
        <span class="icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="#ffc700" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </span>
        <span>Dispute</span>
      </a>

      <!-- 4. Keuangan -->
      <a class="menu-item" href="keuangan.php">
        <span class="icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="#ffc700" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
        </span>
        <span>Keuangan</span>
      </a>

      <!-- 5. Manajemen User -->
      <a class="menu-item" href="manajemen-user.php">
        <span class="icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="#ffc700" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20 C2.5 16 5.5 14 9 14 C12.5 14 15.5 16 15.5 20"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14.5 C18 14.5 20 16 20.5 18"/></svg>
        </span>
        <span>Manajemen User</span>
      </a>

      <!-- 6. Riwayat -->
      <a class="menu-item" href="riwayat.php">
        <span class="icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="#ffc700" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </span>
        <span>Riwayat</span>
      </a>
    </nav>
  </aside>

  <!-- ==================== MAIN CONTENT ==================== -->
  <main class="main">
    <!-- Topbar -->
    <header class="topbar">
      <h1>Dashboard</h1>
      <div class="topbar-actions">
        <div class="admin-profile" id="adminProfileBtn" title="Profil Admin">
          <div class="admin-avatar"></div>
          <span>Admin</span>
          <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
        </div>

        <div class="admin-dropdown" id="adminDropdown">
          <div class="dropdown-head">
            <div class="dropdown-avatar"></div>
            <div>
              <div class="dropdown-name">Superadmin Staplr</div>
              <div class="dropdown-status">Aktif</div>
            </div>
          </div>
          <div class="dropdown-divider"></div>
          <button type="button" class="dropdown-logout" id="btnLogout">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Keluar
          </button>
        </div>
      </div>
    </header>

    <!-- Content Area -->
    <section class="content">

      <!-- ===== 4 Stat Cards ===== -->
      <div class="stat-grid">
        <!-- 1. Total User -->
        <div class="stat-card" id="cardTotalUser" title="Lihat data Total User">
          <div class="stat-head">
            <span class="stat-label">Total User</span>
            <div class="stat-icon blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="#0F2A4A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
              </svg>
            </div>
          </div>
          <!-- Nilai diisi dari ../../api/admin/pengguna.php. -->
          <div class="stat-value" id="statTotalUser">0</div>
        </div>

        <!-- 2. Verifikasi Pending -->
        <div class="stat-card" id="cardVerifikasi" title="Lihat Verifikasi Pending">
          <div class="stat-head">
            <span class="stat-label">Verifikasi Pending</span>
            <div class="stat-icon amber">
              <svg viewBox="0 0 24 24" fill="none" stroke="#0F2A4A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <polyline points="12 6 12 12 16 14"/>
              </svg>
            </div>
          </div>
          <div class="stat-value" id="statVerifikasiPending">0</div>
        </div>

        <!-- 3. Dispute Terbuka -->
        <div class="stat-card" id="cardDispute" title="Lihat Dispute Terbuka">
          <div class="stat-head">
            <span class="stat-label">Dispute Terbuka</span>
            <div class="stat-icon red">
              <svg viewBox="0 0 24 24" fill="none" stroke="#0F2A4A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
              </svg>
            </div>
          </div>
          <div class="stat-value" id="statDisputeTerbuka">0</div>
        </div>

        <!-- 4. Saldo Admin -->
        <div class="stat-card" id="cardSaldo" title="Lihat Saldo Admin">
          <div class="stat-head">
            <span class="stat-label">Saldo Admin</span>
            <div class="stat-icon emerald">
              <svg viewBox="0 0 24 24" fill="none" stroke="#0F2A4A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="5" width="20" height="14" rx="3"/>
                <line x1="2" y1="10" x2="22" y2="10"/>
                <rect x="15" y="13" width="3" height="2" rx="0.5" fill="#0F2A4A"/>
              </svg>
            </div>
          </div>
          <div class="stat-value" id="statSaldoAdmin">Rp 0</div>
        </div>
      </div>

      <!-- ===== Chart Card: Statistik Transaksi Bulanan ===== -->
      <div class="chart-card">
        <div class="chart-head">
          <div>
            <h2>Statistik Transaksi Bulanan</h2>
          </div>
          <button class="btn-period" id="btnPeriod">Tahun ini</button>
        </div>
        <div class="chart-legend">
          <span class="legend-item"><span class="legend-dot" style="background:#3b82f6"></span> Total Transaksi</span>
          <span class="legend-item"><span class="legend-dot" style="background:#22c55e"></span> Fee Platform</span>
        </div>

        <!-- Inner Plot Container -->
        <div class="chart-plot">
          <svg class="chart-svg" viewBox="0 0 712 360" preserveAspectRatio="xMidYMid meet">
            <defs>
              <linearGradient id="blueAreaGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#3b82f6" stop-opacity="0.22"/>
                <stop offset="100%" stop-color="#3b82f6" stop-opacity="0.04"/>
              </linearGradient>
            </defs>

            <!-- 5 Horizontal Grid Lines -->
            <g stroke="#e2e8f0" stroke-width="1">
              <line x1="48" y1="56"  x2="698" y2="56"/>
              <line x1="48" y1="112" x2="698" y2="112"/>
              <line x1="48" y1="168" x2="698" y2="168"/>
              <line x1="48" y1="224" x2="698" y2="224"/>
              <line x1="48" y1="280" x2="698" y2="280"/>
              <line x1="48" y1="336" x2="698" y2="336" stroke="#cbd5e1"/>
            </g>

            <!-- Y-Axis Labels -->
            <g id="chartYLabels" font-family="'Plus Jakarta Sans', sans-serif" font-size="11" fill="#94a3b8" text-anchor="start" font-weight="500">
              <text x="14" y="59">Rp 0</text>
              <text x="14" y="115">Rp 0</text>
              <text x="14" y="171">Rp 0</text>
              <text x="14" y="227">Rp 0</text>
              <text x="14" y="283">Rp 0</text>
            </g>

            <!-- Blue Area Fill -->
            <polygon id="chartBlueArea"
              points="55,336 119,336 189,336 260,336 329,336 400,336 471,336 539,336 611,336 677,336 677,336 55,336"
              fill="url(#blueAreaGrad)"
            />

            <!-- Blue Solid Line (Statistik Transaksi) -->
            <polyline id="chartBlueLine"
              points="55,336 119,336 189,336 260,336 329,336 400,336 471,336 539,336 611,336 677,336"
              fill="none"
              stroke="#3b82f6"
              stroke-width="2.5"
              stroke-linecap="round"
              stroke-linejoin="round"
            />

            <!-- Blue Data Dots -->
            <g id="chartBlueDots" fill="#3b82f6">
              <circle cx="55"  cy="175" r="3.5"/>
              <circle cx="119" cy="163" r="3.5"/>
              <circle cx="189" cy="133" r="3.5"/>
              <circle cx="260" cy="149" r="3.5"/>
              <circle cx="329" cy="105" r="3.5"/>
              <circle cx="400" cy="93"  r="3.5"/>
              <circle cx="471" cy="76"  r="3.5"/>
              <circle cx="539" cy="82"  r="3.5"/>
              <circle cx="611" cy="71"  r="3.5"/>
              <circle cx="677" cy="61"  r="3.5"/>
            </g>

            <!-- Green Dashed Line (Pendapatan Komisi) -->
            <polyline id="chartGreenLine"
              points="55,336 119,336 189,336 260,336 329,336 400,336 471,336 539,336 611,336 677,336"
              fill="none"
              stroke="#22c55e"
              stroke-width="2"
              stroke-dasharray="5 4"
              stroke-linecap="round"
              stroke-linejoin="round"
            />

            <!-- Green Data Dots -->
            <g id="chartGreenDots" fill="#22c55e">
              <circle cx="55"  cy="320" r="3"/>
              <circle cx="119" cy="318" r="3"/>
              <circle cx="189" cy="316" r="3"/>
              <circle cx="260" cy="316" r="3"/>
              <circle cx="329" cy="313" r="3"/>
              <circle cx="400" cy="311" r="3"/>
              <circle cx="471" cy="309" r="3"/>
              <circle cx="539" cy="310" r="3"/>
              <circle cx="611" cy="309" r="3"/>
              <circle cx="677" cy="308" r="3"/>
            </g>

            <!-- Month Labels (di dalam SVG supaya selalu sejajar dengan titik) -->
            <g id="chartXLabels" font-family="'Plus Jakarta Sans', sans-serif" font-size="11" fill="#94a3b8" text-anchor="middle" font-weight="500">
              <text x="55" y="356">Jan</text>
              <text x="119" y="356">Feb</text>
              <text x="189" y="356">Mar</text>
              <text x="260" y="356">Apr</text>
              <text x="329" y="356">Mei</text>
              <text x="400" y="356">Jun</text>
              <text x="471" y="356">Jul</text>
              <text x="539" y="356">Agu</text>
              <text x="611" y="356">Sep</text>
              <text x="677" y="356">Okt</text>
            </g>
          </svg>
        </div>
      </div>

      <!-- ===== Daftar Order Terbaru (dari ../../api/admin/order_list.php) ===== -->
      <div class="table-card orders-card">
        <div class="orders-head">
          <h2>Order Terbaru</h2>
        </div>
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>ID ORDER</th>
                <th>PEMBELI</th>
                <th>PRODUK</th>
                <th>JUMLAH</th>
                <th>TOTAL</th>
                <th>STATUS</th>
                <th>AKSI</th>
              </tr>
            </thead>
            <tbody id="orderTableBody">
              <tr>
                <td colspan="7" style="text-align: center; padding: 32px 20px; color: #64748b;">Memuat daftar order…</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="card-footer">
          <span class="footer-info" id="orderFooterInfo">Memuat daftar order…</span>
        </div>
      </div>

    </section>
  </main>

  <!-- ==================== TOAST CONTAINER ==================== -->
  <div class="toast-container" id="toastContainer"></div>

  <!-- ==================== JAVASCRIPT ==================== -->
  <script>
    (function() {
      const toastContainer = document.getElementById('toastContainer');

      function showToast(message, type) {
        type = type || 'info';
        const toast = document.createElement('div');
        toast.className = 'toast';
        let iconSvg = '';
        if (type === 'success') {
          iconSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>';
        } else if (type === 'warning') {
          iconSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>';
        } else {
          iconSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>';
        }
        toast.innerHTML = '<div class="toast-icon">' + iconSvg + '</div><div class="toast-message">' + message + '</div>';
        toastContainer.appendChild(toast);
        setTimeout(function() {
          toast.classList.add('toast-leave');
          setTimeout(function() {
            if (toast.parentNode) toast.parentNode.removeChild(toast);
          }, 250);
        }, 3200);
      }

      // Total User asli dari API (pengguna.php).
      let totalUserReal = null;
      let periodeLabel = 'tahun ini';

      // Stat card clicks
      document.getElementById('cardTotalUser').addEventListener('click', function() {
        if (totalUserReal === null) {
          showToast('Total user belum dapat dimuat (pastikan sudah login sebagai admin).', 'info');
          return;
        }
        showToast('Total User terdaftar: ' + totalUserReal + ' user aktif di platform Staplr.', 'info');
      });

      document.getElementById('cardVerifikasi').addEventListener('click', function() {
        window.location.href = 'verifikasi.php';
      });

      document.getElementById('cardDispute').addEventListener('click', function() {
        window.location.href = 'dispute.php';
      });

      document.getElementById('cardSaldo').addEventListener('click', function() {
        window.location.href = 'keuangan.php';
      });

      // Period button
      document.getElementById('btnPeriod').addEventListener('click', function() {
        showToast('Menampilkan statistik transaksi ' + periodeLabel + '.', 'info');
      });

      // Data asli dari API admin (butuh login sebagai admin).
      function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
          return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
      }

      function orderBadge(status) {
        if (status === 'selesai') return '<span class="badge badge-approved"><span class="badge-dot">●</span> Selesai</span>';
        if (status === 'dibatalkan') return '<span class="badge badge-rejected"><span class="badge-dot">●</span> Dibatalkan</span>';
        if (status === 'menunggu_bayar') return '<span class="badge badge-pending"><span class="badge-dot">●</span> Menunggu Bayar</span>';
        if (status === 'menunggu_konfirmasi') return '<span class="badge badge-pending"><span class="badge-dot">●</span> Menunggu Konfirmasi</span>';
        var label = status.replace(/_/g, ' ');
        label = label.charAt(0).toUpperCase() + label.slice(1);
        return '<span class="badge badge-waiting"><span class="badge-dot">●</span> ' + esc(label) + '</span>';
      }

      function formatRupiahSingkat(nilai) {
        var n = Math.round(Number(nilai || 0));
        if (n >= 1000000000) return 'Rp ' + (n / 1000000000).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' M';
        if (n >= 1000000) return 'Rp ' + (n / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' jt';
        if (n >= 1000) return 'Rp ' + (n / 1000).toLocaleString('id-ID', { maximumFractionDigits: 0 }) + ' rb';
        return 'Rp ' + n.toLocaleString('id-ID');
      }

      // Grafik bulanan dari order asli: 10 bulan terakhir (berakhir bulan ini).
      function gambarGrafikBulanan(orders) {
        var BULAN_ID = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        var X = [55, 119, 189, 260, 329, 400, 471, 539, 611, 677];
        var sekarang = new Date();
        var bulan = [];
        for (var i = 9; i >= 0; i--) {
          var d = new Date(sekarang.getFullYear(), sekarang.getMonth() - i, 1);
          bulan.push({ y: d.getFullYear(), m: d.getMonth(), label: BULAN_ID[d.getMonth()] });
        }
        var totalBulanan = bulan.map(function () { return 0; });
        var feeBulanan = bulan.map(function () { return 0; });
        orders.forEach(function (o) {
          var mm = String(o.created_at || '').match(/^(\d{4})-(\d{2})/);
          if (!mm) return;
          var idx = -1;
          for (var j = 0; j < bulan.length; j++) {
            if (bulan[j].y === Number(mm[1]) && bulan[j].m === Number(mm[2]) - 1) { idx = j; break; }
          }
          if (idx >= 0) {
            totalBulanan[idx] += Number(o.total || 0) + Number(o.fee || 0);
            feeBulanan[idx] += Number(o.fee || 0);
          }
        });
        var max = Math.max.apply(null, totalBulanan.concat([1]));
        function yDari(v) { return Math.round(336 - (v / max) * 280); }
        var pts = totalBulanan.map(function (v, i) { return X[i] + ',' + yDari(v); });
        var ptsFee = feeBulanan.map(function (v, i) { return X[i] + ',' + yDari(v); });
        document.getElementById('chartBlueLine').setAttribute('points', pts.join(' '));
        document.getElementById('chartBlueArea').setAttribute('points', pts.join(' ') + ' 677,336 55,336');
        document.getElementById('chartGreenLine').setAttribute('points', ptsFee.join(' '));
        document.querySelectorAll('#chartBlueDots circle').forEach(function (c, i) { c.setAttribute('cy', yDari(totalBulanan[i])); });
        document.querySelectorAll('#chartGreenDots circle').forEach(function (c, i) { c.setAttribute('cy', yDari(feeBulanan[i])); });
        var langkah = [1, 0.8, 0.6, 0.4, 0.2];
        document.querySelectorAll('#chartYLabels text').forEach(function (el, i) { el.textContent = formatRupiahSingkat(max * langkah[i]); });
        document.querySelectorAll('#chartXLabels text').forEach(function (el, i) { el.textContent = bulan[i].label; });
        periodeLabel = bulan[0].label + ' ' + bulan[0].y + ' \u2013 ' + bulan[9].label + ' ' + bulan[9].y;
      }

      fetch('../../api/admin/order_list.php')
        .then(function (r) { return r.json(); })
        .then(function (res) {
          var tbody = document.getElementById('orderTableBody');
          var footer = document.getElementById('orderFooterInfo');
          if (!res.ok || !Array.isArray(res.data)) throw new Error((res && res.error) || 'API order gagal');
          gambarGrafikBulanan(res.data);
          var orders = res.data.slice(0, 5);
          if (!orders.length) {
            tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 32px 20px; color: #64748b;">Belum ada order.</td></tr>';
            footer.textContent = 'Menampilkan 0 dari 0 order';
            return;
          }
          tbody.innerHTML = orders.map(function (o) {
            return '<tr>'
              + '<td class="td-id">#' + o.id + '</td>'
              + '<td>' + esc(o.nama_buyer) + '</td>'
              + '<td>' + esc(o.nama_produk) + '</td>'
              + '<td>' + Number(o.jumlah_kg).toLocaleString('id-ID') + ' kg</td>'
              + '<td>Rp ' + Number(o.total).toLocaleString('id-ID') + '</td>'
              + '<td>' + orderBadge(o.status) + '</td>'
              + '<td><a class="btn-detail" href="../order_detail.php?id=' + o.id + '">Detail</a></td>'
              + '</tr>';
          }).join('');
          footer.textContent = 'Menampilkan ' + orders.length + ' order terbaru dari ' + res.data.length + ' order';
        })
        .catch(function () {
          document.getElementById('orderTableBody').innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 32px 20px; color: #64748b;">Gagal memuat daftar order. Pastikan sudah login sebagai admin dan online_marketplace_v2.sql sudah dijalankan.</td></tr>';
          document.getElementById('orderFooterInfo').textContent = 'Daftar order tidak dapat dimuat';
        });

      fetch('../../api/admin/pengguna.php')
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok || !Array.isArray(res.data)) return;
          totalUserReal = res.data.length;
          document.getElementById('statTotalUser').textContent = totalUserReal.toLocaleString('id-ID');
        })
        .catch(function () { /* biarkan 0 kalau API gagal */ });

      // Verifikasi Pending asli (perusahaan dengan status verifikasi 'belum').
      fetch('../../api/admin/verifikasi.php')
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok || !res.data || !Array.isArray(res.data.perusahaan)) return;
          var pending = res.data.perusahaan.filter(function (u) { return (u.verifikasi_status || 'belum') === 'belum'; }).length;
          document.getElementById('statVerifikasiPending').textContent = pending.toLocaleString('id-ID');
        })
        .catch(function () {});

      // Dispute Terbuka asli (status diajukan + diproses).
      fetch('../../api/dispute/list.php')
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok || !res.data || !Array.isArray(res.data.dispute)) return;
          var terbuka = res.data.dispute.filter(function (d) { return d.status === 'diajukan' || d.status === 'diproses'; }).length;
          document.getElementById('statDisputeTerbuka').textContent = terbuka.toLocaleString('id-ID');
        })
        .catch(function () {});

      // Saldo Admin asli (dana escrow yang masih ditahan).
      fetch('../../api/admin/keuangan.php')
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok || !res.data || !res.data.ringkasan) return;
          document.getElementById('statSaldoAdmin').textContent = formatRupiahSingkat(res.data.ringkasan.masih_ditahan);
        })
        .catch(function () {});

      // Admin profile
      document.getElementById('adminProfileBtn').addEventListener('click', function() {
        toggleAdminDropdown(event);
      });
    })();
  </script>

  <!-- Popup profil admin -->
  <script>
    function toggleAdminDropdown(e) {
      if (e) e.stopPropagation();
      document.getElementById('adminDropdown').classList.toggle('show');
      document.getElementById('adminProfileBtn').classList.toggle('open');
    }
    function closeAdminDropdown() {
      var d = document.getElementById('adminDropdown');
      var b = document.getElementById('adminProfileBtn');
      if (d) d.classList.remove('show');
      if (b) b.classList.remove('open');
    }
    document.addEventListener('click', function(e) {
      if (!e.target.closest('.topbar-actions')) closeAdminDropdown();
    });
    document.getElementById('btnLogout').addEventListener('click', function() {
      // Langsung keluar tanpa confirm(): dialog bawaan browser membuat
      // halaman menggantung dan menghalangi logout.
      closeAdminDropdown();
      fetch('../../api/auth/logout.php').then(function() {
        window.location.href = '../login.php';
      });
    });
  </script>
</body>
</html>
