<!DOCTYPE html>
<html lang="id">

<head>
  <script src="../../assets/js/perusahaan-guard.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Perusahaan - Staplr B2B</title>
  <meta name="description" content="Dashboard manajemen stok, pesanan, dan produk telur ayam partai besar Staplr.">

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    /* ==========================================================================
       DESIGN TOKENS & RESET
       ========================================================================== */
    :root {
      --font-main: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      --color-navy: #122f51;
      --color-navy-dark: #0d223c;
      --color-yellow: #ffc700;
      --color-yellow-hover: #e6b300;
      --color-avatar-green: #155f50;
      --color-bg-main: #f8fafc;
      --color-card-bg: #ffffff;
      --color-border: #e8ecf2;
      --color-text-dark: #0f172a;
      --color-text-muted: #64748b;
      --color-text-subtle: #94a3b8;
      --sidebar-width: 215px;
      --radius-card: 16px;
      --radius-pill: 999px;
      --shadow-card: 0 2px 12px -2px rgba(18, 47, 81, 0.04);
      --shadow-active-card: 0 10px 24px -4px rgba(18, 47, 81, 0.3);
      --transition-smooth: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Transisi halaman: fade-in halus saat pindah halaman. */
    @keyframes staplr-fade-in { from { opacity: 0; } to { opacity: 1; } }
    @media (prefers-reduced-motion: no-preference) {
      body { animation: staplr-fade-in 0.25s ease-out; }
    }

    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: var(--font-main);
      background-color: var(--color-bg-main);
      color: var(--color-text-dark);
      min-height: 100vh;
      display: flex;
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    button {
      font-family: inherit;
      cursor: pointer;
      border: none;
      background: none;
    }

    /* ==========================================================================
       SIDEBAR (FIGMA EXACT GRADIENT & ICONS)
       ========================================================================== */
    .sidebar {
      width: var(--sidebar-width);
      min-width: var(--sidebar-width);
      min-height: 100vh;
      background: linear-gradient(180deg, #87ab95 0%, #afc5aa 30%, #ebedc8 55%, #d2dcba 75%, #82a78f 100%);
      padding: 20px 14px;
      display: flex;
      flex-direction: column;
      position: sticky;
      top: 0;
      height: 100vh;
      z-index: 100;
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
      color: var(--color-yellow);
      font-size: 1.1rem;
      line-height: 1;
    }

    .sidebar-nav {
      display: flex;
      flex-direction: column;
      gap: 3px;
      margin-top: 4px;
    }

    .sidebar-link {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 9px 12px;
      border-radius: 12px;
      font-size: 0.92rem;
      font-weight: 600;
      color: #1a3327;
      transition: var(--transition-smooth);
      position: relative;
      cursor: pointer;
    }

    .sidebar-link:hover {
      background-color: rgba(255, 255, 255, 0.28);
      color: #0d2218;
      transform: translateX(2px);
    }

    /* Active Item: Light pill with yellow icon & bold dark text */
    .sidebar-link.active {
      background-color: rgba(255, 255, 255, 0.52);
      color: #0b1f14;
      font-weight: 700;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .sidebar-icon {
      width: 20px;
      height: 20px;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .sidebar-icon svg {
      width: 100%;
      height: 100%;
      stroke: var(--color-yellow);
      stroke-width: 2.2;
      stroke-linecap: round;
      stroke-linejoin: round;
      fill: none;
    }

    .sidebar-link.active .sidebar-icon svg {
      fill: rgba(255, 199, 0, 0.25);
    }

    .sidebar-footer {
      margin-top: auto;
      padding-top: 16px;
    }

    .sidebar-back-link {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 9px 12px;
      border-radius: 10px;
      font-size: 0.82rem;
      font-weight: 600;
      color: #1e3a2d;
      background: rgba(255, 255, 255, 0.24);
      transition: var(--transition-smooth);
    }

    .sidebar-back-link:hover {
      background: rgba(255, 255, 255, 0.42);
      color: #0b1f14;
    }

    /* ==========================================================================
       MAIN CONTENT WRAPPER
       ========================================================================== */
    .main-wrapper {
      flex: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
      min-height: 100vh;
      background-color: var(--color-bg-main);
    }

    /* Topbar */
    .topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 18px 36px;
      background-color: #ffffff;
      border-bottom: 1px solid var(--color-border);
    }

    .topbar-left {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .mobile-toggle-btn {
      display: none;
      width: 36px;
      height: 36px;
      border-radius: 8px;
      align-items: center;
      justify-content: center;
      background: #f1f5f9;
      color: var(--color-text-dark);
    }

    .topbar-title {
      font-size: 1.45rem;
      font-weight: 800;
      color: var(--color-text-dark);
      letter-spacing: -0.02em;
    }

    .topbar-right {
      display: flex;
      align-items: center;
      gap: 16px;
      position: relative;
    }

    .profile-pill {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 4px 12px 4px 6px;
      border-radius: var(--radius-pill);
      background-color: #ffffff;
      transition: var(--transition-smooth);
      cursor: pointer;
      user-select: none;
    }

    .profile-pill:hover {
      background-color: #f1f5f9;
    }

    .profile-avatar {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: var(--color-avatar-green);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #ffffff;
      box-shadow: 0 2px 6px rgba(21, 95, 80, 0.25);
    }

    .profile-name {
      font-weight: 700;
      font-size: 0.92rem;
      color: var(--color-text-dark);
    }

    /* Profile Dropdown */
    .profile-dropdown {
      position: absolute;
      top: 48px;
      right: 0;
      width: 230px;
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 10px 28px rgba(0, 0, 0, 0.12);
      border: 1px solid var(--color-border);
      padding: 10px;
      display: none;
      flex-direction: column;
      gap: 4px;
      z-index: 50;
      animation: fadeIn 0.2s ease-out;
    }

    .profile-dropdown.show {
      display: flex;
    }

    .dropdown-header {
      padding: 6px 10px 8px;
      border-bottom: 1px solid #f1f5f9;
      margin-bottom: 4px;
    }

    .dropdown-user-name {
      font-size: 0.88rem;
      font-weight: 700;
      color: var(--color-text-dark);
    }

    .dropdown-user-role {
      font-size: 0.75rem;
      color: var(--color-text-muted);
    }

    .dropdown-item {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 8px 10px;
      border-radius: 8px;
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--color-text-dark);
      transition: var(--transition-smooth);
    }

    .dropdown-item:hover {
      background-color: #f8fafc;
      color: var(--color-navy);
    }

    .dropdown-item.logout {
      color: #dc2626;
      border-top: 1px solid #f1f5f9;
      margin-top: 4px;
      padding-top: 8px;
    }

    .dropdown-item.logout:hover {
      background-color: #fef2f2;
    }

    /* Dashboard Body */
    .dashboard-body {
      padding: 24px 36px 36px;
      display: flex;
      flex-direction: column;
      gap: 20px;
      max-width: 1280px;
      width: 100%;
    }

    /* ==========================================================================
       METRIC STAT CARDS (FIGMA S-1, S-2, S-3, S-4)
       ========================================================================== */
    .metric-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
    }

    .metric-card {
      background-color: var(--color-card-bg);
      border: 1px solid var(--color-border);
      border-radius: var(--radius-card);
      padding: 18px 20px;
      display: flex;
      flex-direction: column;
      gap: 6px;
      position: relative;
      cursor: pointer;
      box-shadow: var(--shadow-card);
      transition: var(--transition-smooth);
      user-select: none;
    }

    .metric-card:hover:not(.active) {
      transform: translateY(-2px);
      box-shadow: 0 6px 18px -3px rgba(18, 47, 81, 0.08);
      border-color: #cbd5e1;
    }

    /* Active Stat Card (Dark Navy with Yellow Dot) */
    .metric-card.active {
      background-color: var(--color-navy);
      border-color: var(--color-navy);
      box-shadow: var(--shadow-active-card);
      transform: translateY(-2px);
    }

    .metric-card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .metric-label {
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--color-text-muted);
      transition: color 0.2s ease;
    }

    .metric-card.active .metric-label {
      color: rgba(255, 255, 255, 0.82);
    }

    /* Yellow Dot Indicator in Top Right Corner */
    .metric-active-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background-color: var(--color-yellow);
      box-shadow: 0 0 8px rgba(255, 199, 0, 0.85);
      display: none;
    }

    .metric-card.active .metric-active-dot {
      display: block;
    }

    .metric-value {
      font-size: 1.65rem;
      font-weight: 800;
      color: var(--color-text-dark);
      letter-spacing: -0.02em;
      line-height: 1.2;
      white-space: nowrap;
      transition: color 0.2s ease;
    }

    .metric-card.active .metric-value {
      color: #ffffff;
    }

    .metric-subtext {
      font-size: 0.76rem;
      font-weight: 500;
      color: var(--color-text-subtle);
      transition: color 0.2s ease;
    }

    .metric-card.active .metric-subtext {
      color: rgba(255, 255, 255, 0.65);
    }

    /* ==========================================================================
       DYNAMIC MAIN PANEL CONTAINER
       ========================================================================== */
    .main-panel-container {
      width: 100%;
      animation: fadeIn 0.3s ease;
    }

    /* --------------------------------------------------------------------------
       VIEW 1 & 2: SINGLE WIDE BAR CHART PANEL
       -------------------------------------------------------------------------- */
    .chart-panel {
      background-color: var(--color-card-bg);
      border: 1px solid var(--color-border);
      border-radius: var(--radius-card);
      padding: 26px 32px 30px;
      box-shadow: var(--shadow-card);
      display: flex;
      flex-direction: column;
      gap: 24px;
      transition: var(--transition-smooth);
    }

    .chart-panel-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 16px;
    }

    .chart-title-wrap {
      display: flex;
      flex-direction: column;
      gap: 3px;
    }

    .chart-title {
      font-size: 1.15rem;
      font-weight: 800;
      color: var(--color-text-dark);
      letter-spacing: -0.01em;
    }

    .chart-subtitle {
      font-size: 0.82rem;
      color: var(--color-text-muted);
      font-weight: 500;
    }

    .chart-total-stat {
      font-size: 1.35rem;
      font-weight: 800;
      color: var(--color-text-dark);
      letter-spacing: -0.01em;
      text-align: right;
    }

    /* Full Chart Box */
    .chart-box {
      display: flex;
      flex-direction: column;
      width: 100%;
    }

    /* Plotting area: Y-axis + Grid + Bars */
    .chart-plot-area {
      display: flex;
      position: relative;
      height: 230px;
      width: 100%;
    }

    /* Y-Axis tick labels on the left */
    .chart-y-axis {
      width: 55px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding-right: 12px;
      user-select: none;
    }

    .y-axis-tick {
      font-size: 0.75rem;
      font-weight: 600;
      color: var(--color-text-subtle);
      text-align: right;
      transform: translateY(-50%);
      line-height: 1;
    }

    .y-axis-tick:last-child {
      transform: translateY(-2px);
    }

    /* Grid lines spanning the width */
    .chart-grid-lines {
      position: absolute;
      left: 55px;
      right: 0;
      top: 0;
      bottom: 0;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      pointer-events: none;
    }

    .grid-line {
      width: 100%;
      height: 1px;
      background-color: #f1f5f9;
    }

    .grid-line.baseline {
      background-color: #e2e8f0;
      height: 1.5px;
    }

    /* Bars Container */
    .chart-bars-layer {
      position: absolute;
      left: 55px;
      right: 0;
      top: 0;
      bottom: 0;
      display: flex;
      align-items: flex-end;
      justify-content: space-around;
      padding: 0 40px;
      z-index: 2;
    }

    .chart-bar-col {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-end;
      height: 100%;
      position: relative;
    }

    .chart-bar-pillar {
      background-color: var(--color-yellow);
      border-radius: 6px 6px 0 0;
      position: relative;
      transition: height 0.6s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.2s ease;
      cursor: pointer;
    }

    .chart-bar-pillar:hover {
      background-color: var(--color-yellow-hover);
      box-shadow: 0 4px 12px rgba(255, 199, 0, 0.35);
    }

    /* Floating Value Above Bar */
    .chart-bar-val {
      position: absolute;
      top: -24px;
      left: 50%;
      transform: translateX(-50%);
      font-size: 0.8rem;
      font-weight: 700;
      color: var(--color-text-dark);
      white-space: nowrap;
      pointer-events: none;
      transition: all 0.3s ease;
    }

    /* Tooltip */
    .bar-tooltip {
      position: absolute;
      bottom: 100%;
      left: 50%;
      transform: translateX(-50%) translateY(-8px);
      background: var(--color-navy);
      color: #ffffff;
      padding: 5px 9px;
      border-radius: 6px;
      font-size: 0.74rem;
      font-weight: 600;
      white-space: nowrap;
      pointer-events: none;
      opacity: 0;
      visibility: hidden;
      transition: all 0.2s ease;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      z-index: 10;
    }

    .bar-tooltip::after {
      content: '';
      position: absolute;
      top: 100%;
      left: 50%;
      transform: translateX(-50%);
      border: 5px solid transparent;
      border-top-color: var(--color-navy);
    }

    .chart-bar-pillar:hover .bar-tooltip {
      opacity: 1;
      visibility: visible;
      transform: translateX(-50%) translateY(-12px);
    }

    /* X-Axis Labels Row */
    .chart-x-axis {
      margin-left: 55px;
      display: flex;
      justify-content: space-around;
      padding: 12px 40px 0;
      user-select: none;
    }

    .x-axis-label {
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--color-text-muted);
      text-align: center;
      white-space: nowrap;
    }

    /* --------------------------------------------------------------------------
       VIEW 3: PESANAN TERBARU TABLE PANEL (DASHBOARD S-3)
       -------------------------------------------------------------------------- */
    .table-panel {
      background-color: var(--color-card-bg);
      border: 1px solid var(--color-border);
      border-radius: var(--radius-card);
      padding: 24px 28px 20px;
      box-shadow: var(--shadow-card);
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .table-panel-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-bottom: 8px;
    }

    .table-panel-title {
      font-size: 1.15rem;
      font-weight: 800;
      color: var(--color-text-dark);
      letter-spacing: -0.01em;
    }

    .btn-view-all {
      background-color: #133054;
      color: #ffffff;
      padding: 7px 18px;
      border-radius: var(--radius-pill);
      font-size: 0.8rem;
      font-weight: 700;
      transition: var(--transition-smooth);
      box-shadow: 0 2px 8px rgba(19, 48, 84, 0.2);
    }

    .btn-view-all:hover {
      background-color: #0b1f38;
      transform: translateY(-1px);
    }

    .table-wrap {
      overflow-x: auto;
      width: 100%;
    }

    /* Daftar pesanan: area scroll dengan header tabel yang tetap terlihat */
    .orders-scroll {
      max-height: 460px;
      overflow-y: auto;
      overflow-x: auto;
      scrollbar-width: thin;
      scrollbar-color: #cbd5e1 transparent;
    }

    .orders-scroll::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }

    .orders-scroll::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 999px;
    }

    .orders-scroll::-webkit-scrollbar-track {
      background: transparent;
    }

    .orders-scroll thead th {
      position: sticky;
      top: 0;
      z-index: 2;
      background: #ffffff;
      box-shadow: inset 0 -1px 0 #edf2f7;
    }

    .orders-table, .products-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }

    .orders-table th, .products-table th {
      font-size: 0.76rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--color-text-subtle);
      padding: 12px 16px;
      border-bottom: 1px solid #edf2f7;
    }

    .orders-table td, .products-table td {
      padding: 16px 16px;
      font-size: 0.88rem;
      border-bottom: 1px solid #f1f5f9;
      color: var(--color-text-dark);
    }

    .orders-table tr:last-child td, .products-table tr:last-child td {
      border-bottom: none;
    }

    .order-code {
      font-weight: 700;
      color: #0f172a;
    }

    .order-customer, .order-product {
      color: #475569;
      font-weight: 500;
    }

    .order-amount {
      font-weight: 700;
      color: #0f172a;
    }

    .order-date {
      color: #64748b;
      font-size: 0.84rem;
    }

    /* Badges */
    .status-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 12px;
      border-radius: var(--radius-pill);
      font-size: 0.78rem;
      font-weight: 700;
      white-space: nowrap;
    }

    .status-badge.diproses {
      background-color: #e0f2fe;
      color: #0369a1;
    }

    .status-badge.baru {
      background-color: #fef3c7;
      color: #b45309;
    }

    .status-badge.selesai {
      background-color: #dcfce7;
      color: #15803d;
    }

    /* Grade badges on product table */
    .grade-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 12px;
      border-radius: var(--radius-pill);
      font-size: 0.78rem;
      font-weight: 700;
      white-space: nowrap;
    }

    .grade-badge.grade-a {
      background-color: #dcfce7;
      color: #15803d;
    }

    .grade-badge.grade-b {
      background-color: #e0f2fe;
      color: #0369a1;
    }

    .grade-badge.grade-c {
      background-color: #f1f5f9;
      color: #475569;
    }

    /* Action buttons in product table */
    .btn-action-edit {
      padding: 5px 14px;
      border-radius: var(--radius-pill);
      font-size: 0.78rem;
      font-weight: 700;
      color: #122f51;
      border: 1px solid #cbd5e1;
      background-color: #ffffff;
      transition: var(--transition-smooth);
      margin-right: 6px;
    }

    .btn-action-edit:hover {
      background-color: #f1f5f9;
      border-color: #94a3b8;
    }

    .btn-action-delete {
      padding: 5px 14px;
      border-radius: var(--radius-pill);
      font-size: 0.78rem;
      font-weight: 700;
      color: #ef4444;
      border: 1px solid #fecaca;
      background-color: #ffffff;
      transition: var(--transition-smooth);
    }

    .btn-action-delete:hover {
      background-color: #fef2f2;
      border-color: #f87171;
    }

    /* --------------------------------------------------------------------------
       VIEW 4: DUAL GREEN CHARTS (DASHBOARD S-4)
       -------------------------------------------------------------------------- */
    .dual-charts-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .green-chart-card {
      background-color: var(--color-card-bg);
      border: 1px solid var(--color-border);
      border-radius: var(--radius-card);
      padding: 24px 26px 28px;
      box-shadow: var(--shadow-card);
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .chart-bar-pillar.green-gradient {
      background: linear-gradient(180deg, #20b05b 0%, #15574f 65%, #11354c 100%);
      border-radius: 4px 4px 0 0;
    }

    .chart-bar-pillar.green-gradient:hover {
      background: linear-gradient(180deg, #28c969 0%, #17665c 65%, #143e59 100%);
      box-shadow: 0 4px 12px rgba(32, 176, 91, 0.35);
    }

    /* --------------------------------------------------------------------------
       VIEW PRODUK & VIEW PESANAN CARD STYLES
       -------------------------------------------------------------------------- */
    .product-mgmt-view {
      display: flex;
      flex-direction: column;
      gap: 20px;
      width: 100%;
      animation: fadeIn 0.3s ease;
    }

    .product-mgmt-card {
      background-color: var(--color-card-bg);
      border: 1px solid var(--color-border);
      border-radius: var(--radius-card);
      padding: 28px 32px 24px;
      box-shadow: var(--shadow-card);
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .product-mgmt-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 16px;
    }

    .product-mgmt-title-wrap {
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .product-mgmt-title {
      font-size: 1.25rem;
      font-weight: 800;
      color: var(--color-text-dark);
      letter-spacing: -0.01em;
    }

    .product-mgmt-subtitle {
      font-size: 0.85rem;
      color: var(--color-text-muted);
    }

    .btn-add-product {
      background-color: #133054;
      color: #ffffff;
      padding: 8px 20px;
      border-radius: var(--radius-pill);
      font-size: 0.85rem;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: var(--transition-smooth);
      box-shadow: 0 3px 10px rgba(19, 48, 84, 0.2);
    }

    .btn-add-product:hover {
      background-color: #0b1f38;
      transform: translateY(-1px);
    }

    .product-mgmt-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-top: 14px;
      border-top: 1px solid #edf2f7;
    }

    .product-count-info {
      font-size: 0.82rem;
      color: var(--color-text-muted);
      font-weight: 500;
    }

    /* Area scroll yang memenuhi tinggi layar (semua daftar dashboard) */
    .view-scroll {
      overflow-y: auto;
      overflow-x: auto;
      scrollbar-width: thin;
      scrollbar-color: #cbd5e1 transparent;
    }

    .view-scroll::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }

    .view-scroll::-webkit-scrollbar-track {
      background: transparent;
    }

    .view-scroll::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }

    .view-scroll::-webkit-scrollbar-thumb:hover {
      background: #b0bdcd;
    }

    .view-scroll thead th {
      position: sticky;
      top: 0;
      z-index: 2;
    }

    .view-scroll .products-table th,
    .view-scroll .orders-table th {
      background: #ffffff;
    }

    /* ==========================================================================
       POPUP MODAL (TAMBAH & EDIT PRODUK - OVERLAY MENIMPA LAYAR DENGAN FIGMA DECOR)
       ========================================================================== */
    .modal-overlay {
      position: fixed;
      inset: 0;
      /* Backdrop transparan elegan yang menimpa menu di belakangnya */
      background: radial-gradient(circle at 80% 20%, rgba(20, 95, 80, 0.72) 0%, rgba(10, 45, 38, 0.78) 100%);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      z-index: 1000;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
      animation: fadeIn 0.2s ease-out;
    }

    .modal-overlay.show {
      display: flex;
    }

    /* Decorative Rings in Figma Backdrop */
    .modal-ring {
      position: absolute;
      border-radius: 50%;
      border: 1.5px solid rgba(255, 255, 255, 0.1);
      pointer-events: none;
    }

    .modal-ring-1 {
      width: 480px;
      height: 480px;
      top: -120px;
      left: -80px;
    }

    .modal-ring-2 {
      width: 600px;
      height: 600px;
      bottom: -150px;
      right: -100px;
    }

    .modal-ring-blue {
      position: absolute;
      width: 320px;
      height: 320px;
      top: 40px;
      left: -40px;
      border-radius: 50%;
      border: 2px solid rgba(56, 189, 248, 0.25);
      pointer-events: none;
    }

    /* Modal Card */
    .modal-card {
      background: #ffffff;
      border-radius: 20px;
      width: 100%;
      max-width: 580px;
      padding: 36px 40px;
      box-shadow: 0 25px 60px -10px rgba(0, 0, 0, 0.35);
      position: relative;
      z-index: 10;
      animation: modalSlideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .modal-header {
      margin-bottom: 24px;
    }

    .modal-title {
      font-size: 1.45rem;
      font-weight: 800;
      color: #122f51;
      letter-spacing: -0.02em;
      margin-bottom: 4px;
    }

    .modal-subtitle {
      font-size: 0.88rem;
      color: #64748b;
    }

    /* Form Grid */
    .modal-form {
      display: flex;
      flex-direction: column;
      gap: 18px;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .form-label {
      font-size: 0.82rem;
      font-weight: 700;
      color: #122f51;
    }

    .form-input, .form-select {
      width: 100%;
      padding: 10px 14px;
      border: 1px solid #dbeafe;
      border-radius: 10px;
      font-family: inherit;
      font-size: 0.92rem;
      font-weight: 500;
      color: #0f172a;
      background-color: #ffffff;
      outline: none;
      transition: var(--transition-smooth);
    }

    .form-input:focus, .form-select:focus {
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .form-select {
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1.5L6 6.5L11 1.5' stroke='%2364748B' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 14px center;
      padding-right: 36px;
      cursor: pointer;
    }

    /* Modal Action Buttons */
    .modal-actions {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 12px;
      margin-top: 10px;
      padding-top: 8px;
    }

    .btn-modal-cancel {
      padding: 10px 24px;
      border-radius: 10px;
      border: 1px solid #cbd5e1;
      background-color: #ffffff;
      color: #122f51;
      font-size: 0.88rem;
      font-weight: 700;
      transition: var(--transition-smooth);
    }

    .btn-modal-cancel:hover {
      background-color: #f1f5f9;
      border-color: #94a3b8;
    }

    .btn-modal-submit {
      padding: 10px 26px;
      border-radius: 10px;
      background-color: #133054;
      color: #ffffff;
      font-size: 0.88rem;
      font-weight: 700;
      transition: var(--transition-smooth);
      box-shadow: 0 3px 10px rgba(19, 48, 84, 0.25);
    }

    .btn-modal-submit:hover {
      background-color: #0b1f38;
      transform: translateY(-1px);
    }

    /* Toast Notification */
    .toast-notification {
      position: fixed;
      bottom: 24px;
      right: 24px;
      background: #122f51;
      color: #ffffff;
      padding: 12px 20px;
      border-radius: 10px;
      font-size: 0.88rem;
      font-weight: 600;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      display: flex;
      align-items: center;
      gap: 10px;
      z-index: 2000;
      transform: translateY(100px);
      opacity: 0;
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .toast-notification.show {
      transform: translateY(0);
      opacity: 1;
    }

    /* ==========================================================================
       RIWAYAT PENJUALAN VIEW
       ========================================================================== */
    .riwayat-view {
      display: none;
      flex-direction: column;
      width: 100%;
      animation: fadeIn 0.3s ease;
    }

    .riwayat-filter-bar {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
      margin-bottom: 14px;
    }

    .riwayat-filter-group {
      display: flex;
      align-items: center;
      gap: 7px;
    }

    .riwayat-filter-label {
      font-size: 0.78rem;
      color: #64748b;
      white-space: nowrap;
    }

    .riwayat-date-range {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .riwayat-date-input {
      width: 132px;
      padding: 7px 8px;
      border: 1px solid #dbe3ec;
      border-radius: 6px;
      background: #ffffff;
      font-family: inherit;
      font-size: 0.78rem;
      font-weight: 500;
      color: #1f2937;
      outline: none;
      cursor: pointer;
    }

    .riwayat-date-input:focus {
      border-color: #a9bcd3;
      box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.12);
    }

    .riwayat-date-input::-webkit-calendar-picker-indicator {
      cursor: pointer;
      opacity: 0.55;
    }

    .riwayat-date-input::-webkit-calendar-picker-indicator:hover {
      opacity: 0.9;
    }

    .riwayat-date-sep {
      font-size: 0.78rem;
      color: #94a3b8;
    }

    .riwayat-select {
      padding: 8px 30px 8px 12px;
      border: 1px solid #dbe3ec;
      border-radius: 6px;
      background-color: #ffffff;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 10px center;
      font-family: inherit;
      font-size: 0.78rem;
      font-weight: 500;
      color: #1f2937;
      appearance: none;
      -webkit-appearance: none;
      cursor: pointer;
      outline: none;
    }

    .riwayat-tabs {
      display: flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 12px;
    }

    .riwayat-tab {
      padding: 7px 16px;
      border: none;
      border-radius: 999px;
      background: transparent;
      font-family: inherit;
      font-size: 0.79rem;
      font-weight: 600;
      color: #475569;
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .riwayat-tab:hover {
      background: #eef2f7;
    }

    .riwayat-tab.active {
      background: #0f2c4c;
      color: #ffffff;
      font-weight: 700;
    }

    .riwayat-card {
      background: #ffffff;
      border: 1px solid #e9eef5;
      border-radius: 10px;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
      overflow: hidden;
    }

    /* Area scroll riwayat: header tabel tetap terlihat saat daftar panjang */
    .riwayat-scroll {
      max-height: 428px;
      overflow-y: auto;
      overflow-x: auto;
      scrollbar-width: thin;
      scrollbar-color: #cbd5e1 transparent;
    }

    .riwayat-scroll::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }

    .riwayat-scroll::-webkit-scrollbar-track {
      background: transparent;
    }

    .riwayat-scroll::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }

    .riwayat-scroll::-webkit-scrollbar-thumb:hover {
      background: #b0bdcd;
    }

    .riwayat-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }

    .riwayat-table th {
      position: sticky;
      top: 0;
      z-index: 2;
      padding: 11px 10px;
      background: #f1f5f9;
      border-bottom: 1px solid #e2e8f0;
      font-size: 0.68rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #64748b;
      white-space: nowrap;
    }

    .riwayat-table td {
      padding: 12px 10px;
      border-bottom: 1px solid #f1f5f9;
      font-size: 0.8rem;
      color: #334155;
    }

    .riwayat-table tbody tr:last-child td {
      border-bottom: none;
    }

    .riwayat-empty {
      padding: 32px 14px !important;
      text-align: center;
      font-size: 0.8rem;
      color: #94a3b8;
    }

    .riwayat-trx-id {
      font-weight: 700;
      color: #0f172a;
      white-space: nowrap;
    }

    .btn-riwayat-detail {
      padding: 6px 14px;
      border: 1px solid #cfd8e3;
      border-radius: 6px;
      background: #ffffff;
      font-family: inherit;
      font-size: 0.75rem;
      font-weight: 600;
      color: #16324f;
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .btn-riwayat-detail:hover {
      background: #f8fafc;
      border-color: #b9c6d6;
    }

    /* Detail Riwayat */
    .riwayat-detail-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 16px;
    }

    .riwayat-detail-title-row {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .riwayat-detail-title {
      font-size: 1rem;
      font-weight: 800;
      color: #0f172a;
    }

    .riwayat-status-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 3px 10px;
      border-radius: 999px;
      background: #dcfce7;
      color: #15803d;
      font-size: 0.71rem;
      font-weight: 700;
      white-space: nowrap;
    }

    .riwayat-status-pill.dibatalkan {
      background: #fee2e2;
      color: #b91c1c;
    }

    .riwayat-detail-id {
      margin-top: 4px;
      font-size: 0.76rem;
      color: #94a3b8;
    }

    .riwayat-detail-actions {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-shrink: 0;
    }

    .riwayat-btn-kembali {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 14px;
      border: 1px solid #d8e0ea;
      border-radius: 6px;
      background: #ffffff;
      font-family: inherit;
      font-size: 0.78rem;
      font-weight: 700;
      color: #16324f;
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .riwayat-btn-kembali:hover {
      background: #f8fafc;
      border-color: #c3cedb;
    }

    .riwayat-btn-invoice {
      padding: 9px 16px;
      border: none;
      border-radius: 6px;
      background: #133054;
      color: #ffffff;
      font-family: inherit;
      font-size: 0.78rem;
      font-weight: 700;
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .riwayat-btn-invoice:hover {
      background: #0b1f38;
    }

    .riwayat-detail-grid {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 260px;
      gap: 16px;
      align-items: start;
    }

    .riwayat-detail-main,
    .riwayat-detail-side {
      display: flex;
      flex-direction: column;
      gap: 14px;
      min-width: 0;
    }

    .riwayat-dcard {
      background: #ffffff;
      border: 1px solid #e9eef5;
      border-radius: 10px;
      padding: 18px 20px;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }

    .riwayat-dcard-title {
      font-size: 0.9rem;
      font-weight: 800;
      color: #0f172a;
      margin-bottom: 14px;
    }

    .riwayat-info-grid {
      display: grid;
      grid-template-columns: 0.9fr 1.3fr 0.9fr;
      gap: 16px;
    }

    .riwayat-info-label {
      font-size: 0.72rem;
      color: #94a3b8;
      margin-bottom: 5px;
    }

    .riwayat-info-value {
      font-size: 0.82rem;
      font-weight: 700;
      color: #1e293b;
      line-height: 1.4;
    }

    .riwayat-item-table {
      width: 100%;
      border-collapse: collapse;
    }

    .riwayat-item-table th {
      padding: 8px 10px;
      border-bottom: 1px solid #eef2f7;
      font-size: 0.68rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: #94a3b8;
      text-align: left;
    }

    .riwayat-item-table td {
      padding: 11px 10px;
      border-bottom: 1px solid #f1f5f9;
      font-size: 0.79rem;
      color: #334155;
    }

    .riwayat-item-table tbody tr:last-child td {
      border-bottom: none;
    }

    .riwayat-sum-row {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 9px;
      font-size: 0.78rem;
      color: #64748b;
    }

    .riwayat-sum-row .value {
      color: #334155;
      font-weight: 600;
      white-space: nowrap;
    }

    .riwayat-sum-divider {
      height: 1px;
      background: #edf2f7;
      margin: 14px 0;
    }

    .riwayat-sum-total {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 8px;
    }

    .riwayat-sum-total span {
      font-size: 0.74rem;
      color: #64748b;
      white-space: nowrap;
    }

    .riwayat-sum-total strong {
      font-size: 0.96rem;
      font-weight: 800;
      color: #0f172a;
      white-space: nowrap;
    }

    .riwayat-terima-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 3px 10px;
      border-radius: 999px;
      background: #dcfce7;
      color: #15803d;
      font-size: 0.7rem;
      font-weight: 700;
    }

    .riwayat-terima-badge.dibatalkan {
      background: #fee2e2;
      color: #b91c1c;
    }

    .riwayat-terima-note {
      margin-top: 10px;
      font-size: 0.74rem;
      line-height: 1.6;
      color: #64748b;
    }

    @media (max-width: 900px) {
      .riwayat-detail-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 768px) {
      .riwayat-filter-bar {
        gap: 10px;
      }

      .riwayat-info-grid {
        grid-template-columns: 1fr;
        gap: 12px;
      }

      .riwayat-detail-header {
        flex-direction: column;
      }

      .riwayat-detail-actions {
        width: 100%;
      }

      .riwayat-btn-kembali,
      .riwayat-btn-invoice {
        flex: 1;
        justify-content: center;
        text-align: center;
      }

      .riwayat-card {
        overflow-x: auto;
      }

      .riwayat-table {
        min-width: 720px;
      }
    }

    @media (max-width: 768px) {
      .dispute-table {
        min-width: 760px;
      }

      .dispute-list-footer {
        flex-wrap: wrap;
      }
    }

    /* --------------------------------------------------------------------------
       PROFIL AKUN VIEW
       -------------------------------------------------------------------------- */
    .profile-view {
      display: none;
      flex-direction: column;
      gap: 20px;
    }

    .profile-view.active {
      display: flex;
    }

    .profile-layout {
      display: grid;
      grid-template-columns: 300px 1fr;
      gap: 24px;
      align-items: start;
    }

    .profile-summary-card {
      background: #ffffff;
      border: 1px solid var(--color-border);
      border-radius: 16px;
      padding: 32px 24px;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      gap: 10px;
      box-shadow: 0 6px 18px -12px rgba(15, 23, 42, 0.25);
    }

    .profile-avatar-large {
      width: 96px;
      height: 96px;
      border-radius: 50%;
      background: linear-gradient(135deg, #1f6f50 0%, #0f3d2c 100%);
      margin-bottom: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: rgba(255, 255, 255, 0.92);
      overflow: hidden;
    }

    .profile-avatar-large svg {
      width: 44px;
      height: 44px;
    }

    .profile-summary-name {
      font-size: 1.12rem;
      font-weight: 800;
      color: var(--color-text-dark);
    }

    .profile-summary-email {
      font-size: 0.86rem;
      color: var(--color-text-muted);
    }

    .profile-verified-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 14px;
      border-radius: var(--radius-pill);
      background: #dcfce7;
      color: #15803d;
      font-size: 0.78rem;
      font-weight: 700;
      margin-top: 4px;
    }

    .profile-verified-dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: #22c55e;
    }

    .profile-form-stack {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .profile-card {
      background: #ffffff;
      border: 1px solid var(--color-border);
      border-radius: 16px;
      padding: 24px 26px 28px;
      box-shadow: 0 6px 18px -14px rgba(15, 23, 42, 0.22);
    }

    .profile-card-title {
      font-size: 1.02rem;
      font-weight: 800;
      color: var(--color-text-dark);
      margin-bottom: 18px;
    }

    .profile-field-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px 22px;
    }

    .profile-field {
      display: flex;
      flex-direction: column;
      gap: 7px;
    }

    .profile-field.full {
      grid-column: 1 / -1;
    }

    .profile-label {
      font-size: 0.8rem;
      font-weight: 700;
      color: var(--color-text-dark);
    }

    .profile-input {
      width: 100%;
      padding: 10px 14px;
      border: 1px solid #cbd5e1;
      border-radius: 10px;
      font-family: inherit;
      font-size: 0.9rem;
      font-weight: 500;
      color: var(--color-text-dark);
      background: #ffffff;
      outline: none;
      transition: var(--transition-smooth);
    }

    .profile-input:focus {
      border-color: #94a3b8;
      box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.18);
    }

    .profile-file-box {
      width: 100%;
      padding: 10px 14px;
      border: 1px solid #cbd5e1;
      border-radius: 10px;
      font-family: inherit;
      font-size: 0.9rem;
      font-weight: 500;
      color: var(--color-text-dark);
      background: #ffffff;
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      user-select: none;
      transition: var(--transition-smooth);
      box-sizing: border-box;
    }

    .profile-file-box:hover {
      border-color: #94a3b8;
      background: #f8fafc;
    }

    .profile-file-box svg {
      width: 18px;
      height: 18px;
      color: #334155;
      flex-shrink: 0;
    }

    select.profile-input {
      appearance: none;
      background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 14px center;
      padding-right: 38px;
      cursor: pointer;
    }

    .profile-actions {
      display: flex;
      justify-content: flex-end;
      gap: 12px;
    }

    .btn-profile-cancel {
      padding: 11px 24px;
      border-radius: 10px;
      border: 1px solid #cbd5e1;
      background: #ffffff;
      color: var(--color-text-dark);
      font-weight: 700;
      font-size: 0.9rem;
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .btn-profile-cancel:hover {
      background: #f8fafc;
    }

    .btn-profile-save {
      padding: 11px 24px;
      border-radius: 10px;
      border: 1px solid #0b1f38;
      background: #0b1f38;
      color: #ffffff;
      font-weight: 700;
      font-size: 0.9rem;
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .btn-profile-save:hover {
      background: #133054;
      transform: translateY(-1px);
    }

    /* --------------------------------------------------------------------------
       DISPUTE VIEW
       -------------------------------------------------------------------------- */
    .dispute-view {
      display: none;
      flex-direction: column;
      gap: 20px;
    }

    .dispute-head {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .dispute-head-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
    }

    .dispute-btn-back {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 7px 14px;
      border: 1px solid #d8e0ea;
      border-radius: 6px;
      background: #ffffff;
      font-family: inherit;
      font-size: 0.78rem;
      font-weight: 700;
      color: #16324f;
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .dispute-btn-back:hover {
      background: #f8fafc;
      border-color: #c3cedb;
    }

    .dispute-title-row {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .dispute-title {
      font-size: 1.18rem;
      font-weight: 800;
      color: var(--color-text-dark);
      letter-spacing: -0.01em;
    }

    .dispute-status-badge {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 5px 14px;
      border-radius: var(--radius-pill);
      background: #fef3c7;
      color: #b45309;
      font-size: 0.77rem;
      font-weight: 700;
    }

    .dispute-status-badge.disetujui {
      background: #dcfce7;
      color: #15803d;
    }

    .dispute-status-badge.ditolak {
      background: #fee2e2;
      color: #b91c1c;
    }

    .dispute-status-badge.menunggu {
      background: #dbeafe;
      color: #1d4ed8;
    }

    .status-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: currentColor;
      flex-shrink: 0;
    }

    .dispute-breadcrumb {
      display: flex;
      align-items: center;
      gap: 7px;
      font-size: 0.79rem;
      color: var(--color-text-muted);
      flex-wrap: wrap;
    }

    .dispute-breadcrumb a {
      transition: var(--transition-smooth);
    }

    .dispute-breadcrumb a:hover {
      color: var(--color-navy);
      text-decoration: underline;
    }

    .dispute-breadcrumb .sep {
      color: #cbd5e1;
    }

    .dispute-breadcrumb .current {
      color: var(--color-text-dark);
      font-weight: 600;
    }

    .dispute-summary {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 18px;
      background: var(--color-card-bg);
      border: 1px solid var(--color-border);
      border-radius: var(--radius-card);
      padding: 18px 24px;
      box-shadow: var(--shadow-card);
    }

    .dispute-summary-label {
      font-size: 0.75rem;
      color: var(--color-text-muted);
      margin-bottom: 5px;
    }

    .dispute-summary-value {
      font-size: 0.92rem;
      font-weight: 700;
      color: var(--color-text-dark);
    }

    .dispute-layout {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 292px;
      gap: 20px;
      align-items: start;
    }

    .dispute-main,
    .dispute-side {
      display: flex;
      flex-direction: column;
      gap: 20px;
      min-width: 0;
    }

    .dispute-card {
      background: var(--color-card-bg);
      border: 1px solid var(--color-border);
      border-radius: var(--radius-card);
      padding: 22px 24px;
      box-shadow: var(--shadow-card);
    }

    .dispute-card-title {
      font-size: 1.02rem;
      font-weight: 800;
      color: var(--color-text-dark);
      margin-bottom: 16px;
    }

    .dispute-thread {
      display: flex;
      flex-direction: column;
    }

    .dispute-message {
      display: grid;
      grid-template-columns: 34px minmax(0, 1fr);
      gap: 12px;
      padding: 16px 0;
      border-bottom: 1px solid #f1f5f9;
    }

    .dispute-message:first-child {
      padding-top: 0;
    }

    .dispute-message:last-child {
      border-bottom: none;
      padding-bottom: 14px;
    }

    .message-avatar {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #ffffff;
      font-size: 0.8rem;
      font-weight: 800;
      flex-shrink: 0;
    }

    .avatar-buyer {
      background: #1e3a5f;
    }

    .avatar-seller {
      background: #15803d;
    }

    .avatar-admin {
      background: #92400e;
    }

    .message-head {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }

    .message-name {
      font-size: 0.86rem;
      font-weight: 800;
      color: var(--color-text-dark);
    }

    .message-role {
      padding: 2px 8px;
      border-radius: 6px;
      font-size: 0.68rem;
      font-weight: 700;
      line-height: 1.5;
    }

    .role-buyer {
      background: #dbeafe;
      color: #1d4ed8;
    }

    .role-seller {
      background: #dcfce7;
      color: #15803d;
    }

    .role-admin {
      background: #fef3c7;
      color: #b45309;
    }

    .message-time {
      font-size: 0.72rem;
      color: var(--color-text-subtle);
    }

    .message-text {
      margin-top: 5px;
      font-size: 0.85rem;
      line-height: 1.6;
      color: #334155;
    }

    .message-attachments {
      display: flex;
      align-items: center;
      gap: 6px;
      flex-wrap: wrap;
      margin-top: 10px;
      font-size: 0.74rem;
      color: var(--color-text-muted);
    }

    .attachment-chip {
      display: inline-flex;
      align-items: center;
      padding: 3px 10px;
      border-radius: 6px;
      background: #f8fafc;
      border: 1px solid var(--color-border);
      font-size: 0.72rem;
      font-weight: 600;
      color: #475569;
    }

    .dispute-composer {
      display: flex;
      flex-direction: column;
      gap: 12px;
      padding-top: 16px;
      border-top: 1px solid #f1f5f9;
    }

    .dispute-composer textarea {
      width: 100%;
      min-height: 72px;
      resize: vertical;
      border: 1px solid var(--color-border);
      border-radius: 10px;
      padding: 12px 14px;
      font-family: inherit;
      font-size: 0.86rem;
      line-height: 1.55;
      color: var(--color-text-dark);
      background: #ffffff;
      outline: none;
      transition: var(--transition-smooth);
    }

    .dispute-composer textarea::placeholder {
      color: var(--color-text-subtle);
    }

    .dispute-composer textarea:focus {
      border-color: #94a3b8;
      box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15);
    }

    .dispute-attachment-preview {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 0.75rem;
      color: var(--color-text-muted);
    }

    .dispute-attachment-preview[hidden] {
      display: none;
    }

    .dispute-composer-actions {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
    }

    .btn-dispute-attach {
      padding: 10px 18px;
      border-radius: 9px;
      border: 1px solid #cbd5e1;
      background: #ffffff;
      font-size: 0.82rem;
      font-weight: 700;
      color: var(--color-text-dark);
      transition: var(--transition-smooth);
    }

    .btn-dispute-attach:hover {
      background: #f8fafc;
    }

    .btn-dispute-send {
      padding: 10px 22px;
      border-radius: 9px;
      background: var(--color-navy);
      color: #ffffff;
      font-size: 0.82rem;
      font-weight: 700;
      transition: var(--transition-smooth);
    }

    .btn-dispute-send:hover {
      background: #1b3f6b;
      transform: translateY(-1px);
    }

    .dispute-steps {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .dispute-step {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 0.86rem;
      font-weight: 500;
      color: var(--color-text-subtle);
    }

    .dispute-step-dot {
      width: 14px;
      height: 14px;
      border-radius: 50%;
      border: 2px solid #cbd5e1;
      background: #ffffff;
      flex-shrink: 0;
    }

    .dispute-step.done {
      color: #334155;
    }

    .dispute-step.done .dispute-step-dot {
      background: #22c55e;
      border-color: #22c55e;
    }

    .dispute-step.current {
      color: var(--color-text-dark);
      font-weight: 700;
    }

    .dispute-step.current .dispute-step-dot {
      background: #facc15;
      border-color: #eab308;
    }

    .dispute-detail-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .dispute-detail-row {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 12px;
      font-size: 0.82rem;
    }

    .dispute-detail-row dt {
      color: var(--color-text-muted);
      max-width: 55%;
    }

    .dispute-detail-row dd {
      font-weight: 700;
      color: var(--color-text-dark);
      text-align: right;
    }

    .dispute-fund-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      font-size: 0.84rem;
      margin-bottom: 8px;
    }

    .dispute-fund-row .label {
      color: var(--color-text-muted);
    }

    .dispute-fund-row .value {
      font-weight: 800;
      color: var(--color-text-dark);
    }

    .badge-frozen {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 10px;
      border-radius: 6px;
      background: #ffe4e6;
      color: #be123c;
      font-size: 0.72rem;
      font-weight: 700;
    }

    .dispute-fund-note {
      margin-top: 12px;
      padding-top: 12px;
      border-top: 1px solid #f1f5f9;
      font-size: 0.74rem;
      line-height: 1.55;
      color: var(--color-text-muted);
    }

    /* Daftar Dispute */
    .dispute-list-view {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .dispute-list-head {
      display: flex;
      flex-direction: column;
      gap: 3px;
    }

    .dispute-list-title {
      font-size: 1.18rem;
      font-weight: 800;
      color: var(--color-text-dark);
      letter-spacing: -0.01em;
    }

    .dispute-list-sub {
      font-size: 0.82rem;
      color: var(--color-text-muted);
    }

    .dispute-tabs {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }

    .dispute-tab {
      padding: 7px 16px;
      border: 1px solid #e2e8f0;
      border-radius: 999px;
      background: #ffffff;
      font-family: inherit;
      font-size: 0.79rem;
      font-weight: 600;
      color: #475569;
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .dispute-tab:hover {
      border-color: #cbd5e1;
      background: #f8fafc;
    }

    .dispute-tab.active {
      background: #0f2c4c;
      border-color: #0f2c4c;
      color: #ffffff;
      font-weight: 700;
    }

    .dispute-table-card {
      background: #ffffff;
      border: 1px solid #e9eef5;
      border-radius: 10px;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
      overflow: hidden;
    }

    .dispute-scroll {
      max-height: 430px;
      overflow-y: auto;
      overflow-x: auto;
      scrollbar-width: thin;
      scrollbar-color: #cbd5e1 transparent;
    }

    .dispute-scroll::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }

    .dispute-scroll::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }

    .dispute-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }

    .dispute-table th {
      position: sticky;
      top: 0;
      z-index: 2;
      padding: 11px 14px;
      background: #f8fafc;
      border-bottom: 1px solid #e8eef5;
      font-size: 0.68rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: #64748b;
      white-space: nowrap;
    }

    .dispute-table td {
      padding: 14px;
      border-bottom: 1px solid #f1f5f9;
      font-size: 0.8rem;
      color: #334155;
      vertical-align: middle;
    }

    .dispute-table tbody tr:last-child td {
      border-bottom: none;
    }

    .dispute-ret-id {
      font-weight: 700;
      color: #0f172a;
      white-space: nowrap;
    }

    .dispute-table td:nth-child(3) {
      white-space: nowrap;
    }

    .dispute-buyer-sub {
      display: block;
      margin-top: 2px;
      font-size: 0.72rem;
      color: #94a3b8;
    }

    .dispute-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: 0.71rem;
      font-weight: 700;
      white-space: nowrap;
    }

    .dispute-badge .status-dot {
      width: 6px;
      height: 6px;
    }

    .dispute-badge.pending {
      background: #fef3c7;
      color: #b45309;
    }

    .dispute-badge.disetujui {
      background: #dcfce7;
      color: #15803d;
    }

    .dispute-badge.ditolak {
      background: #fee2e2;
      color: #b91c1c;
    }

    .btn-dispute-detail {
      padding: 6px 16px;
      border: 1px solid #cfd8e3;
      border-radius: 6px;
      background: #ffffff;
      font-family: inherit;
      font-size: 0.75rem;
      font-weight: 600;
      color: #16324f;
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .btn-dispute-detail:hover {
      background: #f8fafc;
      border-color: #b9c6d6;
    }

    .dispute-list-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: 12px 16px;
      border-top: 1px solid #eef2f7;
    }

    .dispute-list-count {
      font-size: 0.74rem;
      color: #94a3b8;
    }

    .dispute-btn-next {
      padding: 7px 16px;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      background: #ffffff;
      font-family: inherit;
      font-size: 0.76rem;
      font-weight: 600;
      color: #334155;
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .dispute-btn-next:hover {
      background: #f8fafc;
    }

    .dispute-detail {
      display: none;
      flex-direction: column;
      gap: 20px;
    }

    .dispute-empty {
      padding: 34px 16px !important;
      text-align: center;
      color: #94a3b8;
      font-size: 0.8rem;
    }

    /* --------------------------------------------------------------------------
       KEUANGAN / PENCAIRAN DANA VIEW
       -------------------------------------------------------------------------- */
    .keuangan-view {
      display: none;
      flex-direction: column;
      gap: 20px;
    }

    .keuangan-balance-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px;
    }

    .balance-card {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 18px 22px;
      border-radius: 14px;
      background: var(--color-card-bg);
      border: 1px solid var(--color-border);
      box-shadow: var(--shadow-card);
    }

    .balance-card.primary {
      background: var(--color-navy);
      border-color: var(--color-navy);
      box-shadow: 0 16px 32px -22px rgba(18, 47, 81, 0.95);
    }

    .balance-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      background: #f1f5f9;
      color: var(--color-navy);
    }

    .balance-card.primary .balance-icon {
      background: var(--color-yellow);
      color: var(--color-navy);
    }

    .balance-icon svg {
      width: 20px;
      height: 20px;
    }

    .balance-label {
      display: block;
      font-size: 0.78rem;
      color: var(--color-text-muted);
      margin-bottom: 3px;
    }

    .balance-card.primary .balance-label {
      color: rgba(255, 255, 255, 0.72);
    }

    .balance-value {
      font-size: 1.32rem;
      font-weight: 800;
      letter-spacing: -0.02em;
      color: var(--color-text-dark);
      line-height: 1.2;
    }

    .balance-card.primary .balance-value {
      color: #ffffff;
    }

    .pencairan-layout {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 306px;
      gap: 20px;
      align-items: start;
    }

    .pencairan-card {
      background: var(--color-card-bg);
      border: 1px solid var(--color-border);
      border-radius: 14px;
      padding: 22px 24px 24px;
      box-shadow: var(--shadow-card);
    }

    .pencairan-title {
      font-size: 1.02rem;
      font-weight: 800;
      color: var(--color-text-dark);
      margin-bottom: 16px;
    }

    .pencairan-label {
      display: block;
      font-size: 0.78rem;
      font-weight: 700;
      color: var(--color-text-dark);
      margin-bottom: 7px;
    }

    .bank-account-box {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: 11px 16px;
      border: 1px solid var(--color-border);
      border-radius: 10px;
      background: #f8fafc;
      margin-bottom: 16px;
    }

    .bank-name {
      font-size: 0.9rem;
      font-weight: 800;
      letter-spacing: 0.02em;
      color: var(--color-navy);
    }

    .bank-owner {
      margin-top: 2px;
      font-size: 0.75rem;
      color: var(--color-text-muted);
    }

    .badge-utama {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 10px;
      border-radius: 6px;
      background: #dcfce7;
      color: #15803d;
      font-size: 0.72rem;
      font-weight: 700;
      white-space: nowrap;
    }

    .pencairan-field-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px;
    }

    .pencairan-input {
      width: 100%;
      padding: 10px 14px;
      border: 1px solid #cbd5e1;
      border-radius: 9px;
      font-family: inherit;
      font-size: 0.86rem;
      font-weight: 500;
      color: var(--color-text-dark);
      background: #ffffff;
      outline: none;
      transition: var(--transition-smooth);
    }

    .pencairan-input:focus {
      border-color: #94a3b8;
      box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.16);
    }

    .pencairan-input[readonly] {
      background: #f1f5f9;
      color: #475569;
      cursor: default;
    }

    .field-hint {
      display: block;
      margin-top: 6px;
      font-size: 0.72rem;
      color: var(--color-text-subtle);
    }

    .pencairan-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 20px;
    }

    .btn-pencairan-primary {
      padding: 10px 22px;
      border-radius: 9px;
      background: var(--color-navy);
      color: #ffffff;
      font-size: 0.84rem;
      font-weight: 700;
      transition: var(--transition-smooth);
    }

    .btn-pencairan-primary:hover {
      background: #1b3f6b;
      transform: translateY(-1px);
    }

    .btn-pencairan-secondary {
      padding: 10px 22px;
      border-radius: 9px;
      border: 1px solid #cbd5e1;
      background: #ffffff;
      color: var(--color-text-dark);
      font-size: 0.84rem;
      font-weight: 700;
      transition: var(--transition-smooth);
    }

    .btn-pencairan-secondary:hover {
      background: #f8fafc;
    }

    .ringkasan-pencairan-card {
      background: var(--color-card-bg);
      border: 1px solid var(--color-border);
      border-radius: 14px;
      padding: 22px 24px;
      box-shadow: var(--shadow-card);
    }

    .ringkasan-pencairan-title {
      font-size: 1.02rem;
      font-weight: 800;
      color: var(--color-text-dark);
      margin-bottom: 16px;
    }

    .ringkasan-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      font-size: 0.83rem;
      margin-bottom: 10px;
    }

    .ringkasan-row .label {
      color: var(--color-text-muted);
    }

    .ringkasan-row .value {
      font-weight: 600;
      color: #334155;
      text-align: right;
    }

    .ringkasan-divider {
      height: 1px;
      background: #edf2f7;
      margin: 14px 0;
    }

    .ringkasan-total {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      font-size: 0.85rem;
      color: var(--color-text-muted);
    }

    .ringkasan-total strong {
      font-size: 1.06rem;
      font-weight: 800;
      color: var(--color-text-dark);
    }

    .riwayat-pencairan-card {
      background: var(--color-card-bg);
      border: 1px solid var(--color-border);
      border-radius: 14px;
      padding: 20px 24px 22px;
      box-shadow: var(--shadow-card);
    }

    .riwayat-pencairan-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 14px;
    }

    .riwayat-pencairan-title {
      font-size: 1.02rem;
      font-weight: 800;
      color: var(--color-text-dark);
    }

    .btn-unduh-laporan {
      padding: 7px 16px;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      background: #ffffff;
      font-size: 0.78rem;
      font-weight: 700;
      color: #334155;
      transition: var(--transition-smooth);
    }

    .btn-unduh-laporan:hover {
      background: #f8fafc;
    }

    .riwayat-pencairan-card .orders-table th {
      background: #f8fafc;
      color: #64748b;
    }

    .status-badge.gagal {
      background-color: #fee2e2;
      color: #b91c1c;
    }

    /* Modal Sukses Pencairan */
    .pencairan-modal-overlay {
      position: fixed;
      inset: 0;
      z-index: 3000;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 24px;
      background: radial-gradient(circle at 28% 18%, rgba(255, 255, 255, 0.1), transparent 45%),
        linear-gradient(135deg, #1f7a5b 0%, #14573f 100%);
      overflow: hidden;
    }

    .pencairan-modal-overlay.show {
      display: flex;
      animation: fadeIn 0.2s ease-out;
    }

    .pencairan-modal-ring {
      position: absolute;
      border: 1px solid rgba(255, 255, 255, 0.12);
      border-radius: 50%;
      pointer-events: none;
    }

    .pencairan-modal-ring.ring-a {
      width: 460px;
      height: 460px;
      top: -180px;
      right: -140px;
    }

    .pencairan-modal-ring.ring-b {
      width: 320px;
      height: 320px;
      bottom: -120px;
      left: -110px;
    }

    .pencairan-modal-card {
      position: relative;
      width: 100%;
      max-width: 430px;
      background: #ffffff;
      border-radius: 12px;
      padding: 34px 32px 28px;
      text-align: center;
      box-shadow: 0 32px 64px -24px rgba(0, 0, 0, 0.45);
      animation: modalSlideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .pencairan-success-icon {
      width: 78px;
      height: 78px;
      border-radius: 50%;
      background: #22c55e;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 18px;
      box-shadow: 0 12px 24px -12px rgba(34, 197, 94, 0.95);
    }

    .pencairan-success-icon svg {
      width: 34px;
      height: 34px;
      stroke: #ffffff;
      stroke-width: 3;
      fill: none;
      stroke-linecap: round;
      stroke-linejoin: round;
    }

    .pencairan-modal-title {
      font-size: 1.28rem;
      font-weight: 800;
      color: var(--color-navy);
      margin-bottom: 10px;
    }

    .pencairan-modal-amount {
      font-size: 1.85rem;
      font-weight: 800;
      letter-spacing: -0.02em;
      color: #16a34a;
      margin-bottom: 14px;
    }

    .pencairan-modal-note {
      font-size: 0.82rem;
      line-height: 1.6;
      color: var(--color-text-muted);
      margin-bottom: 24px;
    }

    .btn-pencairan-modal-close {
      width: 100%;
      padding: 12px;
      border-radius: 9px;
      background: var(--color-navy);
      color: #ffffff;
      font-size: 0.88rem;
      font-weight: 700;
      transition: var(--transition-smooth);
    }

    .btn-pencairan-modal-close:hover {
      background: #1b3f6b;
    }

    /* Popup Konfirmasi Pencairan */
    .pencairan-review-overlay {
      position: fixed;
      inset: 0;
      z-index: 2900;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 24px;
      background: rgba(8, 27, 45, 0.55);
      backdrop-filter: blur(3px);
      overflow-y: auto;
    }

    .pencairan-review-overlay.show {
      display: flex;
      animation: fadeIn 0.2s ease-out;
    }

    .pencairan-review-card {
      width: 100%;
      max-width: 470px;
      margin: auto;
      background: #ffffff;
      border-radius: 14px;
      padding: 28px;
      box-shadow: 0 32px 64px -24px rgba(0, 0, 0, 0.4);
      animation: modalSlideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .pencairan-review-head {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      margin-bottom: 20px;
    }

    .pencairan-review-icon {
      width: 44px;
      height: 44px;
      flex-shrink: 0;
      border-radius: 50%;
      background: #e8f5ef;
      color: #157a52;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .pencairan-review-icon svg {
      width: 22px;
      height: 22px;
    }

    .pencairan-review-title {
      font-size: 1.1rem;
      font-weight: 800;
      color: var(--color-navy);
      margin-bottom: 3px;
    }

    .pencairan-review-sub {
      font-size: 0.8rem;
      line-height: 1.5;
      color: var(--color-text-muted);
    }

    .pencairan-review-rows {
      border: 1px solid #e8eef5;
      border-radius: 10px;
      background: #f8fafc;
      padding: 4px 16px;
      margin-bottom: 18px;
    }

    .pencairan-review-row {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 16px;
      padding: 12px 0;
      border-bottom: 1px solid #e8eef5;
      font-size: 0.82rem;
    }

    .pencairan-review-row:last-child {
      border-bottom: none;
    }

    .pencairan-review-row .label {
      color: #64748b;
      flex-shrink: 0;
    }

    .pencairan-review-row .value {
      color: #0f172a;
      font-weight: 700;
      text-align: right;
      line-height: 1.45;
    }

    .pencairan-review-row .value small {
      display: block;
      font-size: 0.72rem;
      font-weight: 500;
      color: #94a3b8;
    }

    .pencairan-review-row .value.amount {
      color: #16a34a;
      font-size: 0.95rem;
    }

    .pencairan-review-note {
      font-size: 0.76rem;
      line-height: 1.55;
      color: #92400e;
      background: #fffbeb;
      border: 1px solid #fde68a;
      border-radius: 8px;
      padding: 10px 12px;
      margin-bottom: 20px;
    }

    .pencairan-review-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .pencairan-review-actions .btn-pencairan-secondary,
    .pencairan-review-actions .btn-pencairan-primary {
      flex: 1;
    }

    @media (max-width: 480px) {
      .pencairan-review-card {
        padding: 22px 18px;
      }

      .pencairan-review-actions {
        flex-direction: column-reverse;
      }

      .pencairan-review-actions .btn-pencairan-secondary,
      .pencairan-review-actions .btn-pencairan-primary {
        width: 100%;
      }
    }

    @media (max-width: 1024px) {
      .profile-layout {
        grid-template-columns: 1fr;
      }

      .profile-field-grid {
        grid-template-columns: 1fr;
      }

      .profile-actions {
        justify-content: stretch;
      }

      .btn-profile-cancel,
      .btn-profile-save {
        flex: 1;
      }

      .dispute-layout {
        grid-template-columns: 1fr;
      }

      .dispute-summary {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
      }
    }

    @media (max-width: 900px) {
      .pencairan-layout {
        grid-template-columns: 1fr;
      }

      .pencairan-field-grid {
        grid-template-columns: 1fr;
      }
    }

    /* Animation keyframes */
    @keyframes fadeIn {
      from {
        opacity: 0;
      }
      to {
        opacity: 1;
      }
    }

    @keyframes modalSlideUp {
      from {
        opacity: 0;
        transform: translateY(20px) scale(0.97);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    /* ==========================================================================
       RESPONSIVE ADAPTATIONS
       ========================================================================== */
    @media (max-width: 1100px) {
      .metric-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .dual-charts-grid {
        grid-template-columns: 1fr;
      }

      .chart-bars-layer, .chart-x-axis {
        padding: 0 15px;
      }
    }

    @media (max-width: 768px) {
      .mobile-toggle-btn {
        display: flex;
      }

      .keuangan-balance-grid {
        grid-template-columns: 1fr;
      }

      .pencairan-field-grid {
        grid-template-columns: 1fr;
      }

      .riwayat-pencairan-card {
        padding: 18px 16px;
      }

      .riwayat-pencairan-card .table-wrap {
        overflow-x: auto;
      }

      .pencairan-actions {
        justify-content: stretch;
      }

      .btn-pencairan-primary,
      .btn-pencairan-secondary {
        flex: 1;
        text-align: center;
      }

      .dispute-summary {
        grid-template-columns: 1fr;
      }

      .dispute-card {
        padding: 18px 16px;
      }

      .dispute-composer-actions {
        justify-content: stretch;
      }

      .btn-dispute-attach,
      .btn-dispute-send {
        flex: 1;
        text-align: center;
      }

      .sidebar {
        position: fixed;
        left: -100%;
        top: 0;
        bottom: 0;
        transition: left 0.3s ease;
        box-shadow: 10px 0 30px rgba(0, 0, 0, 0.15);
      }

      .sidebar.open {
        left: 0;
      }

      .sidebar-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.4);
        z-index: 99;
        display: none;
      }

      .sidebar-backdrop.show {
        display: block;
      }

      .topbar {
        padding: 14px 20px;
      }

      .dashboard-body {
        padding: 18px 16px 32px;
        gap: 16px;
      }

      .metric-grid {
        grid-template-columns: 1fr;
        gap: 12px;
      }

      .chart-panel, .table-panel, .green-chart-card, .product-mgmt-card {
        padding: 20px 16px 24px;
        overflow-x: auto;
      }

      .chart-box {
        min-width: 480px;
      }

      .form-row {
        grid-template-columns: 1fr;
        gap: 12px;
      }

      .modal-card {
        padding: 24px 20px;
      }
    }

    /* ==========================================================================
       MODAL CETAK INVOICE
       ========================================================================== */
    .invoice-overlay {
      position: fixed;
      inset: 0;
      z-index: 3200;
      display: none;
      align-items: flex-start;
      justify-content: center;
      padding: 24px;
      background: rgba(15, 23, 42, 0.55);
      overflow-y: auto;
    }

    .invoice-overlay.show {
      display: flex;
      animation: fadeIn 0.2s ease-out;
    }

    .invoice-modal {
      width: 100%;
      max-width: 780px;
      background: #eef2f7;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 24px 60px rgba(15, 23, 42, 0.32);
    }

    .invoice-toolbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: 12px 18px;
      background: #133054;
    }

    .invoice-toolbar-title {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 0.86rem;
      font-weight: 700;
      color: #ffffff;
    }

    .invoice-toolbar-title svg {
      width: 15px;
      height: 15px;
    }

    .invoice-toolbar-actions {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .invoice-btn {
      padding: 7px 14px;
      border-radius: 6px;
      border: 1px solid rgba(255, 255, 255, 0.35);
      background: transparent;
      font-family: inherit;
      font-size: 0.78rem;
      font-weight: 600;
      color: #ffffff;
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .invoice-btn:hover {
      background: rgba(255, 255, 255, 0.14);
    }

    .invoice-btn-primary {
      border-color: #ffffff;
      background: #ffffff;
      color: #133054;
      font-weight: 700;
    }

    .invoice-btn-primary:hover {
      background: #e6edf5;
    }

    .invoice-scroll {
      max-height: calc(100vh - 130px);
      overflow-y: auto;
      padding: 20px;
    }

    .invoice-sheet {
      width: 100%;
      max-width: 720px;
      margin: 0 auto;
      padding: 34px 38px 30px;
      background: #ffffff;
      border: 1px solid #e6ecf3;
      border-radius: 6px;
      box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
      color: #1f2937;
      font-size: 0.76rem;
      line-height: 1.5;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }

    .inv-head {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 20px;
      padding-bottom: 16px;
      border-bottom: 2px solid #133054;
    }

    .inv-brand {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .inv-brand img {
      height: 52px;
      width: auto;
      display: block;
    }

    .inv-brand-name {
      font-size: 0.98rem;
      font-weight: 800;
      color: #0f172a;
      line-height: 1.25;
    }

    .inv-brand-tag {
      font-size: 0.66rem;
      font-weight: 600;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      color: #64748b;
    }

    .inv-doc {
      text-align: right;
    }

    .inv-doc-title {
      font-size: 1.6rem;
      font-weight: 800;
      letter-spacing: 0.08em;
      color: #133054;
      line-height: 1.1;
    }

    .inv-doc-no {
      margin-top: 3px;
      font-size: 0.74rem;
      font-weight: 700;
      color: #475569;
    }

    .inv-meta {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 14px;
      padding: 16px 0;
      border-bottom: 1px solid #eef2f7;
    }

    .inv-label {
      font-size: 0.64rem;
      font-weight: 700;
      letter-spacing: 0.07em;
      text-transform: uppercase;
      color: #94a3b8;
      margin-bottom: 4px;
    }

    .inv-value {
      font-size: 0.8rem;
      font-weight: 700;
      color: #0f172a;
      line-height: 1.4;
    }

    .inv-parties {
      display: grid;
      grid-template-columns: 1.25fr 1fr;
      gap: 20px;
      padding: 16px 0 18px;
    }

    .inv-party-box {
      padding: 12px 14px;
      border: 1px solid #e9eef5;
      border-radius: 6px;
      background: #fbfdff;
    }

    .inv-party-name {
      font-size: 0.86rem;
      font-weight: 800;
      color: #0f172a;
      margin-bottom: 4px;
    }

    .inv-party-line {
      font-size: 0.74rem;
      color: #475569;
      line-height: 1.55;
    }

    .inv-status {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 2px 9px;
      border-radius: 999px;
      background: #dcfce7;
      color: #15803d;
      font-size: 0.68rem;
      font-weight: 700;
    }

    .inv-status.dibatalkan {
      background: #fee2e2;
      color: #b91c1c;
    }

    .inv-items {
      width: 100%;
      border-collapse: collapse;
    }

    .inv-items th {
      padding: 8px 10px;
      background: #f1f5f9;
      border-bottom: 1px solid #dfe7f0;
      font-size: 0.64rem;
      font-weight: 700;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: #64748b;
      text-align: left;
    }

    .inv-items th.num,
    .inv-items td.num {
      text-align: right;
    }

    .inv-items td {
      padding: 10px;
      border-bottom: 1px solid #f1f5f9;
      font-size: 0.78rem;
      color: #1f2937;
    }

    .inv-items .inv-prod {
      font-weight: 700;
      color: #0f172a;
    }

    .inv-summary {
      display: flex;
      justify-content: flex-end;
      margin-top: 16px;
    }

    .inv-summary-box {
      width: 268px;
    }

    .inv-summary-row {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 12px;
      padding: 5px 0;
      font-size: 0.76rem;
      color: #64748b;
    }

    .inv-summary-row span:last-child {
      font-weight: 600;
      color: #1f2937;
      white-space: nowrap;
    }

    .inv-summary-divider {
      height: 1px;
      background: #e2e8f0;
      margin: 7px 0;
    }

    .inv-summary-total {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 12px;
      margin-top: 2px;
      padding: 9px 12px;
      border-radius: 6px;
      background: #133054;
      color: #ffffff;
    }

    .inv-summary-total span {
      font-size: 0.72rem;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.82);
    }

    .inv-summary-total strong {
      font-size: 0.94rem;
      font-weight: 800;
      white-space: nowrap;
    }

    .inv-note {
      margin-top: 22px;
      padding-top: 14px;
      border-top: 1px dashed #dbe3ec;
      font-size: 0.71rem;
      color: #64748b;
      line-height: 1.6;
    }

    .inv-sign {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      gap: 20px;
      margin-top: 26px;
    }

    .inv-sign-note {
      max-width: 330px;
      font-size: 0.7rem;
      color: #94a3b8;
      line-height: 1.6;
    }

    .inv-sign-box {
      min-width: 180px;
      text-align: center;
    }

    .inv-sign-label {
      font-size: 0.7rem;
      color: #64748b;
    }

    .inv-sign-space {
      height: 44px;
    }

    .inv-sign-name {
      padding-top: 6px;
      border-top: 1px solid #cbd5e1;
      font-size: 0.74rem;
      font-weight: 700;
      color: #0f172a;
    }

    @media (max-width: 640px) {
      .invoice-overlay {
        padding: 10px;
      }

      .invoice-sheet {
        padding: 22px 18px;
      }

      .inv-meta,
      .inv-parties {
        grid-template-columns: 1fr;
        gap: 12px;
      }

      .inv-summary-box {
        width: 100%;
      }

      .inv-head {
        flex-direction: column;
      }

      .inv-doc {
        text-align: left;
      }
    }

    /* ==========================================================================
       PESANAN: DAFTAR & FORM PESANAN
       ========================================================================== */
    .pesanan-view {
      display: none;
      flex-direction: column;
      gap: 16px;
      width: 100%;
      animation: fadeIn 0.3s ease;
    }

    .pesanan-list-view {
      display: flex;
      flex-direction: column;
      gap: 16px;
      width: 100%;
    }

    .pesanan-toolbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
    }

    .pesanan-search {
      position: relative;
      width: 310px;
      max-width: 100%;
    }

    .pesanan-search svg {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      width: 15px;
      height: 15px;
      color: #94a3b8;
      pointer-events: none;
    }

    .pesanan-search input {
      width: 100%;
      height: 38px;
      padding: 0 12px 0 36px;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      background: #ffffff;
      font-family: inherit;
      font-size: 0.8rem;
      color: #0f172a;
      outline: none;
      transition: var(--transition-smooth);
    }

    .pesanan-search input::placeholder {
      color: #94a3b8;
    }

    .pesanan-search input:focus {
      border-color: #94a3b8;
      box-shadow: 0 0 0 3px rgba(18, 47, 81, 0.06);
    }

    .btn-pesanan-new {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 9px 16px;
      border-radius: 7px;
      background: var(--color-navy);
      color: #ffffff;
      font-size: 0.8rem;
      font-weight: 700;
      transition: var(--transition-smooth);
    }

    .btn-pesanan-new:hover {
      background: #1b3f6b;
    }

    .btn-pesanan-new span {
      font-size: 1rem;
      line-height: 1;
    }

    .pesanan-tabs {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }

    .pesanan-tab {
      padding: 6px 15px;
      border: 1px solid #e2e8f0;
      border-radius: 999px;
      background: #ffffff;
      color: #475569;
      font-family: inherit;
      font-size: 0.77rem;
      font-weight: 600;
      white-space: nowrap;
      transition: var(--transition-smooth);
    }

    .pesanan-tab:hover {
      border-color: #cbd5e1;
      background: #f8fafc;
    }

    .pesanan-tab.active {
      background: var(--color-navy);
      border-color: var(--color-navy);
      color: #ffffff;
      font-weight: 700;
    }

    .pesanan-table-card {
      background: #ffffff;
      border: 1px solid #e9eef5;
      border-radius: 10px;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
      overflow: hidden;
    }

    .pesanan-scroll {
      max-height: 430px;
    }

    .pesanan-table {
      width: 100%;
      min-width: 760px;
      border-collapse: collapse;
      text-align: left;
    }

    .pesanan-table th {
      position: sticky;
      top: 0;
      z-index: 2;
      padding: 10px;
      background: #f8fafc;
      border-bottom: 1px solid #e8eef5;
      font-size: 0.63rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #64748b;
      white-space: nowrap;
    }

    .pesanan-table td {
      padding: 11px 10px;
      border-bottom: 1px solid #f1f5f9;
      font-size: 0.73rem;
      color: #334155;
      vertical-align: middle;
      white-space: nowrap;
    }

    .pesanan-table tbody tr:last-child td {
      border-bottom: none;
    }

    .pesanan-table tbody tr:hover {
      background: #fbfdff;
    }

    .pesanan-id {
      font-weight: 700;
      color: #0f172a;
    }

    .pesanan-harga {
      color: #0f172a;
      font-weight: 600;
    }

    .pesanan-aksi {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .btn-pesanan-tolak {
      padding: 5px 10px;
      border: 1px solid #fca5a5;
      border-radius: 6px;
      background: #ffffff;
      color: #dc2626;
      font-family: inherit;
      font-size: 0.68rem;
      font-weight: 700;
      transition: var(--transition-smooth);
    }

    .btn-pesanan-tolak:hover {
      background: #fef2f2;
      border-color: #f87171;
    }

    .btn-pesanan-setujui {
      padding: 5px 10px;
      border-radius: 6px;
      background: var(--color-navy);
      color: #ffffff;
      font-family: inherit;
      font-size: 0.68rem;
      font-weight: 700;
      transition: var(--transition-smooth);
    }

    .btn-pesanan-setujui:hover {
      background: #1b3f6b;
    }

    .btn-pesanan-detail {
      padding: 5px 12px;
      border: 1px solid #cfd8e3;
      border-radius: 6px;
      background: #ffffff;
      color: #16324f;
      font-family: inherit;
      font-size: 0.68rem;
      font-weight: 600;
      transition: var(--transition-smooth);
    }

    .btn-pesanan-detail:hover {
      background: #f8fafc;
      border-color: #b9c6d6;
    }

    .pesanan-status {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 3px 8px;
      border-radius: 999px;
      font-size: 0.64rem;
      font-weight: 700;
      white-space: nowrap;
    }

    .pesanan-status .status-dot {
      width: 6px;
      height: 6px;
    }

    .pesanan-status.menunggu-persetujuan {
      background: #fef3c7;
      color: #b45309;
    }

    .pesanan-status.menunggu-pembayaran {
      background: #e0f2fe;
      color: #0369a1;
    }

    .pesanan-status.dikirim {
      background: #e0e7ff;
      color: #3730a3;
    }

    .pesanan-status.selesai {
      background: #dcfce7;
      color: #15803d;
    }

    .pesanan-status.dibatalkan {
      background: #fee2e2;
      color: #b91c1c;
    }

    .pesanan-list-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: 11px 16px;
      border-top: 1px solid #eef2f7;
    }

    .pesanan-count {
      font-size: 0.73rem;
      color: #94a3b8;
    }

    .pesanan-empty {
      padding: 34px 14px !important;
      text-align: center;
      color: #94a3b8;
      font-size: 0.8rem;
    }

    /* Form / Detail Pesanan */
    .pesanan-form-view {
      display: none;
      flex-direction: column;
      gap: 18px;
      width: 100%;
    }

    .pesanan-form-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
    }

    .pesanan-form-title {
      font-size: 1.02rem;
      font-weight: 800;
      letter-spacing: -0.01em;
      color: #0f172a;
    }

    .btn-pesanan-back {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 7px 14px;
      border: 1px solid #d8e0ea;
      border-radius: 6px;
      background: #ffffff;
      font-family: inherit;
      font-size: 0.78rem;
      font-weight: 700;
      color: #16324f;
      transition: var(--transition-smooth);
    }

    .btn-pesanan-back:hover {
      background: #f8fafc;
      border-color: #c3cedb;
    }

    .pesanan-form-layout {
      display: grid;
      grid-template-columns: minmax(0, 1.95fr) minmax(260px, 1fr);
      gap: 20px;
      align-items: start;
      width: 100%;
      max-width: 1000px;
    }

    .pesanan-form-main {
      display: flex;
      flex-direction: column;
      gap: 16px;
      min-width: 0;
    }

    .pesanan-card {
      background: #ffffff;
      border: 1px solid #e9eef5;
      border-radius: 9px;
      padding: 20px 22px;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .pesanan-card-title {
      font-size: 0.83rem;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: -0.01em;
    }

    .pesanan-label {
      display: block;
      font-size: 0.73rem;
      font-weight: 700;
      color: #334155;
      margin-bottom: 6px;
    }

    .pesanan-label .req {
      color: #dc2626;
    }

    .pesanan-input,
    .pesanan-textarea {
      width: 100%;
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      background: #ffffff;
      font-family: inherit;
      font-size: 0.8rem;
      color: #0f172a;
      padding: 9px 12px;
      height: 38px;
      outline: none;
      transition: var(--transition-smooth);
    }

    .pesanan-input:focus,
    .pesanan-textarea:focus {
      border-color: #94a3b8;
      box-shadow: 0 0 0 3px rgba(18, 47, 81, 0.05);
    }

    .pesanan-input[readonly],
    .pesanan-textarea[readonly] {
      background: #f8fafc;
      color: #475569;
    }

    .pesanan-input:disabled {
      background: #f8fafc;
      color: #475569;
      opacity: 1;
    }

    .pesanan-textarea {
      height: auto;
      min-height: 96px;
      resize: vertical;
      line-height: 1.6;
      padding: 10px 12px;
    }

    .pesanan-item-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
    }

    .btn-pesanan-additem {
      padding: 6px 12px;
      border: 1px solid #cfd8e3;
      border-radius: 6px;
      background: #ffffff;
      font-family: inherit;
      font-size: 0.74rem;
      font-weight: 600;
      color: #16324f;
      transition: var(--transition-smooth);
    }

    .btn-pesanan-additem:hover {
      background: #f8fafc;
      border-color: #b9c6d6;
    }

    .pesanan-item-labels {
      display: grid;
      grid-template-columns: minmax(0, 1.35fr) 72px minmax(0, 1.05fr) minmax(0, 1fr) 24px;
      gap: 10px;
      margin-top: 2px;
    }

    .pesanan-item-labels span {
      font-size: 0.72rem;
      font-weight: 700;
      color: #334155;
    }

    .pesanan-item-labels .req {
      color: #dc2626;
    }

    .pesanan-item-row {
      display: grid;
      grid-template-columns: minmax(0, 1.35fr) 72px minmax(0, 1.05fr) minmax(0, 1fr) 24px;
      gap: 10px;
      align-items: center;
      margin-top: 8px;
    }

    .pesanan-item-row .pesanan-input {
      padding-left: 9px;
      padding-right: 9px;
      font-size: 0.76rem;
    }

    .pesanan-date-wrap {
      position: relative;
    }

    .pesanan-date-wrap .pesanan-date-display[readonly] {
      background: #ffffff;
      color: #0f172a;
      cursor: pointer;
    }

    .pesanan-date-wrap .pesanan-date-input {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      opacity: 0;
      cursor: pointer;
    }

    .pesanan-date-wrap .pesanan-date-input::-webkit-calendar-picker-indicator {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      cursor: pointer;
    }

    .pesanan-qty-wrap {
      display: flex;
      height: 38px;
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      overflow: hidden;
      background: #ffffff;
    }

    .pesanan-qty-wrap input {
      width: 100%;
      min-width: 0;
      border: none;
      padding: 0 6px;
      font-family: inherit;
      font-size: 0.8rem;
      text-align: center;
      outline: none;
      color: #0f172a;
      background: transparent;
      -moz-appearance: textfield;
    }

    .pesanan-qty-wrap input::-webkit-outer-spin-button,
    .pesanan-qty-wrap input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    .pesanan-qty-wrap span {
      display: flex;
      align-items: center;
      padding: 0 8px;
      background: #e9eef3;
      color: #475569;
      font-size: 0.72rem;
      font-weight: 700;
      border-left: 1px solid #e2e8f0;
      flex-shrink: 0;
    }

    .pesanan-qty-wrap input:disabled {
      color: #475569;
    }

    .pesanan-item-subtotal[readonly] {
      background: #f8fafc;
    }

    .btn-pesanan-remove {
      width: 26px;
      height: 26px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #94a3b8;
      transition: var(--transition-smooth);
    }

    .btn-pesanan-remove:hover {
      background: #fef2f2;
      color: #dc2626;
    }

    .btn-pesanan-remove[hidden] {
      display: none;
    }

    .pesanan-ship-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    .pesanan-summary-card {
      background: #ffffff;
      border: 1px solid #e9eef5;
      border-radius: 9px;
      padding: 20px 22px;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
      position: sticky;
      top: 20px;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .pesanan-summary-title {
      font-size: 0.9rem;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: -0.01em;
    }

    .pesanan-summary-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      font-size: 0.76rem;
      color: #64748b;
      line-height: 1.5;
    }

    .pesanan-summary-row strong {
      color: #0f172a;
      font-size: 0.8rem;
      font-weight: 700;
      text-align: right;
    }

    .pesanan-summary-divider {
      border-top: 1px solid #eef2f7;
      margin: 2px 0;
    }

    .pesanan-summary-row.pembayaran {
      font-size: 0.82rem;
      font-weight: 700;
      color: #334155;
    }

    .pesanan-summary-row.pembayaran strong {
      font-size: 1rem;
      font-weight: 800;
    }

    .btn-pesanan-proses {
      width: 100%;
      padding: 11px 14px;
      border-radius: 7px;
      background: var(--color-navy);
      color: #ffffff;
      font-family: inherit;
      font-size: 0.82rem;
      font-weight: 700;
      margin-top: 4px;
      transition: var(--transition-smooth);
    }

    .btn-pesanan-proses:hover {
      background: #1b3f6b;
    }

    @media (max-width: 1024px) {
      .pesanan-form-layout {
        grid-template-columns: 1fr;
        max-width: none;
      }

      .pesanan-summary-card {
        position: static;
      }
    }

    @media (max-width: 768px) {
      .pesanan-toolbar {
        align-items: stretch;
      }

      .pesanan-search {
        width: 100%;
      }

      .btn-pesanan-new {
        justify-content: center;
      }

      .pesanan-ship-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 560px) {
      .pesanan-form-head {
        align-items: flex-start;
      }

      .pesanan-card,
      .pesanan-summary-card {
        padding: 16px;
      }

      .pesanan-item-labels {
        display: none;
      }

      .pesanan-item-row {
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eef2f7;
      }

      .pesanan-item-row .pesanan-qty-wrap {
        grid-column: 1;
      }

      .pesanan-item-row .btn-pesanan-remove {
        grid-column: 2;
        justify-self: end;
      }
    }

    /* Cetak: hanya lembar invoice yang tampil */
    @media print {
      @page {
        size: A4;
        margin: 12mm;
      }

      html,
      body {
        background: #ffffff !important;
      }

      body.print-invoice {
        display: block !important;
        overflow: visible !important;
      }

      body.print-invoice > *:not(#invoiceOverlay) {
        display: none !important;
      }

      body.print-invoice #invoiceOverlay {
        display: block !important;
        position: static !important;
        inset: auto !important;
        padding: 0 !important;
        background: none !important;
        overflow: visible !important;
      }

      body.print-invoice .invoice-modal {
        max-width: none !important;
        width: 100% !important;
        background: #ffffff !important;
        border-radius: 0 !important;
        box-shadow: none !important;
      }

      body.print-invoice .invoice-toolbar {
        display: none !important;
      }

      body.print-invoice .invoice-scroll {
        max-height: none !important;
        overflow: visible !important;
        padding: 0 !important;
      }

      body.print-invoice .invoice-sheet {
        max-width: none !important;
        width: 100% !important;
        padding: 0 !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
      }

      .invoice-sheet table {
        page-break-inside: avoid;
      }
    }
  </style>
</head>

<body>

  <!-- Backdrop Mobile Drawer -->
  <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

  <!-- ==========================================================================
       1. SIDEBAR (FIGMA EXACT DESIGN)
       ========================================================================== -->
  <aside class="sidebar" id="sidebar">
    <!-- Brand Logo -->
    <a href="../../index.html" class="sidebar-brand" title="Kembali ke Beranda Staplr">
      <img src="../../assets/img/logo-staplr-transparent.png" alt="Staplr Icon" class="sidebar-brand-icon">
      <div class="sidebar-brand-name">
        <span class="sidebar-brand-dot">•</span> Staplr
      </div>
    </a>

    <!-- Navigation Menu (7 Items Sesuai Figma) -->
    <nav class="sidebar-nav">
      <!-- 1. Dashboard -->
      <a href="#dashboard" class="sidebar-link active" id="navDashboard" onclick="switchMainView('dashboard', event)">
        <span class="sidebar-icon">
          <!-- House / Home Icon -->
          <svg viewBox="0 0 24 24">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
          </svg>
        </span>
        <span>Dashboard</span>
      </a>

      <!-- 2. Produk (Figma "Produk 1") -->
      <a href="#produk" class="sidebar-link" id="navProduk" onclick="switchMainView('produk', event)">
        <span class="sidebar-icon">
          <!-- Package / Box Icon -->
          <svg viewBox="0 0 24 24">
            <line x1="16.5" y1="9.4" x2="7.55" y2="4.24"></line>
            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
            <line x1="12" y1="22.08" x2="12" y2="12"></line>
          </svg>
        </span>
        <span>Produk</span>
      </a>

      <!-- 3. Pesanan (Terhubung langsung ke tampilan Pesanan) -->
      <a href="#pesanan" class="sidebar-link" id="navPesanan" onclick="switchMainView('pesanan', event)">
        <span class="sidebar-icon">
          <!-- Shopping Bag / Order Icon -->
          <svg viewBox="0 0 24 24">
            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <path d="M16 10a4 4 0 0 1-8 0"></path>
          </svg>
        </span>
        <span>Pesanan</span>
      </a>

      <!-- 4. Dispute -->
      <a href="#dispute" class="sidebar-link" id="navDispute" onclick="switchMainView('dispute', event)">
        <span class="sidebar-icon">
          <!-- Shield Alert Icon -->
          <svg viewBox="0 0 24 24">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            <line x1="12" y1="8" x2="12" y2="12"></line>
            <line x1="12" y1="16" x2="12.01" y2="16"></line>
          </svg>
        </span>
        <span>Dispute</span>
      </a>

      <!-- 5. Keuangan -->
      <a href="#keuangan" class="sidebar-link" id="navKeuangan" onclick="switchMainView('keuangan', event)">
        <span class="sidebar-icon">
          <!-- Wallet / Card Icon -->
          <svg viewBox="0 0 24 24">
            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
            <line x1="1" y1="10" x2="23" y2="10"></line>
            <line x1="16" y1="15" x2="18" y2="15"></line>
          </svg>
        </span>
        <span>Keuangan</span>
      </a>

      <!-- 6. Riwayat -->
      <a href="#riwayat" class="sidebar-link" id="navRiwayat" onclick="switchMainView('riwayat', event)">
        <span class="sidebar-icon">
          <!-- History / Clock Icon -->
          <svg viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
          </svg>
        </span>
        <span>Riwayat</span>
      </a>
    </nav>

    <!-- Footer Sidebar: Link Landing Page -->
    <div class="sidebar-footer">
      <a href="../../index.html" class="sidebar-back-link">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="19" y1="12" x2="5" y2="12"></line>
          <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        <span>Ke Landing Page</span>
      </a>
    </div>
  </aside>

  <!-- ==========================================================================
       2. MAIN CONTENT AREA
       ========================================================================== -->
  <div class="main-wrapper">
    <!-- Header Topbar -->
    <header class="topbar">
      <div class="topbar-left">
        <button class="mobile-toggle-btn" id="mobileToggle" aria-label="Buka Menu">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
          </svg>
        </button>
        <h1 class="topbar-title" id="pageTitle">Dashboard</h1>
      </div>

      <!-- Profil Sesuai Figma -->
      <div class="topbar-right">
        <div class="profile-pill" id="profilePill" title="Kelola Profil">
          <div class="profile-avatar"></div>
          <span class="profile-name">Profil</span>
        </div>

        <!-- Profile Dropdown -->
        <div class="profile-dropdown" id="profileDropdown">
          <div class="dropdown-header">
            <div class="dropdown-user-name">-</div>
            <div class="dropdown-user-role">Mitra Peternak</div>
          </div>
          <a href="#profil" class="dropdown-item" id="dropdownProfil" onclick="switchMainView('profil', event)">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
              <circle cx="12" cy="7" r="4"></circle>
            </svg>
            Profil Akun
          </a>
          <a href="../login.php" class="dropdown-item logout" onclick="event.preventDefault(); fetch('../../api/auth/logout.php').then(function(){ window.location.href='../login.php'; });">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
              <polyline points="16 17 21 12 16 7"></polyline>
              <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
            Keluar
          </a>
        </div>
      </div>
    </header>

    <!-- Main Content Body -->
    <main class="dashboard-body">

      <!-- ======================================================================
           VIEW A: DASHBOARD METRICS & CHARTS (S-1, S-2, S-3, S-4)
           ====================================================================== -->
      <div id="dashboardViewContainer">
        <!-- Row of 4 Metric Cards -->
        <section class="metric-grid" aria-label="Ringkasan Metrik">
          <!-- Card 1: Stok Produk (Figma S-1) -->
          <article class="metric-card active" data-metric="stok" role="button" tabindex="0">
            <div class="metric-card-header">
              <span class="metric-label">Stok Produk</span>
              <span class="metric-active-dot"></span>
            </div>
            <div class="metric-value" id="metricStok">—</div>
            <div class="metric-subtext">kg tersedia</div>
          </article>

          <!-- Card 2: Pesanan Baru (Figma S-2) -->
          <article class="metric-card" data-metric="pesanan-baru" role="button" tabindex="0">
            <div class="metric-card-header">
              <span class="metric-label">Pesanan Baru</span>
              <span class="metric-active-dot"></span>
            </div>
            <div class="metric-value" id="metricPesananBaru">—</div>
            <div class="metric-subtext">pesanan minggu ini</div>
          </article>

          <!-- Card 3: Pesanan Diproses (Figma S-3) -->
          <article class="metric-card" data-metric="pesanan-proses" role="button" tabindex="0">
            <div class="metric-card-header">
              <span class="metric-label">Pesanan Diproses</span>
              <span class="metric-active-dot"></span>
            </div>
            <div class="metric-value" id="metricDiproses">—</div>
            <div class="metric-subtext">sedang diproses</div>
          </article>

          <!-- Card 4: Pendapatan Minggu Ini (Figma S-4) -->
          <article class="metric-card" data-metric="pendapatan" role="button" tabindex="0">
            <div class="metric-card-header">
              <span class="metric-label">Pendapatan Minggu Ini</span>
              <span class="metric-active-dot"></span>
            </div>
            <div class="metric-value" id="metricPendapatan">—</div>
            <div class="metric-subtext">7 hari terakhir</div>
          </article>
        </section>

        <!-- Dynamic Content Area (Switches S-1, S-2, S-3, S-4) -->
        <div class="main-panel-container" id="mainPanelContainer" style="margin-top: 20px;">
          <!-- Rendered dynamically by JS -->
        </div>
      </div>

      <!-- ======================================================================
           VIEW B: MANAJEMEN PRODUK VIEW (FIGMA "PRODUK 1")
           ====================================================================== -->
      <div id="productViewContainer" class="product-mgmt-view" style="display: none;">
        <div class="product-mgmt-card">
          <header class="product-mgmt-header">
            <div class="product-mgmt-title-wrap">
              <h2 class="product-mgmt-title">Daftar Produk</h2>
              <p class="product-mgmt-subtitle">Kelola produk, harga, dan stok yang Anda jual.</p>
            </div>
            <button class="btn-add-product" onclick="openAddProductModal()">
              <span>+</span> Tambah Produk Baru
            </button>
          </header>

          <div class="table-wrap view-scroll" data-fill-scroll>
            <table class="products-table">
              <thead>
                <tr>
                  <th>JENIS PRODUK</th>
                  <th>GRADE</th>
                  <th>HARGA SATUAN</th>
                  <th>STOK</th>
                  <th>MINIMAL ORDER</th>
                  <th>SATUAN</th>
                  <th>AKSI</th>
                </tr>
              </thead>
              <tbody id="productsTableBody">
                <!-- Rendered dynamically by JS -->
              </tbody>
            </table>
          </div>

          <footer class="product-mgmt-footer">
            <div class="product-count-info" id="productCountInfo">Menampilkan 0 dari 0 produk</div>
          </footer>
        </div>
      </div>

      <!-- ======================================================================
           VIEW C: MANAJEMEN PESANAN VIEW (DASHBOARD S-3 STYLE)
           ====================================================================== -->
      <div id="pesananViewContainer" class="pesanan-view" style="display: none;">

        <!-- Sub-View 1: Daftar Pesanan -->
        <div id="pesananListView" class="pesanan-list-view">

          <div class="pesanan-toolbar">
            <div class="pesanan-search">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="7"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
              </svg>
              <input type="text" id="pesananSearchInput" placeholder="Cari ID Order / Nama Pembeli..." autocomplete="off" oninput="renderPesananTable()">
            </div>
          </div>

          <div class="pesanan-tabs">
            <button class="pesanan-tab active" type="button" onclick="filterPesanan('semua', this)">Semua</button>
            <button class="pesanan-tab" type="button" onclick="filterPesanan('menunggu-konfirmasi', this)">Menunggu Konfirmasi</button>
            <button class="pesanan-tab" type="button" onclick="filterPesanan('menunggu-persetujuan', this)">Menunggu Persetujuan</button>
            <button class="pesanan-tab" type="button" onclick="filterPesanan('menunggu-pembayaran', this)">Menunggu Pembayaran</button>
            <button class="pesanan-tab" type="button" onclick="filterPesanan('dikirim', this)">Dikirim</button>
            <button class="pesanan-tab" type="button" onclick="filterPesanan('selesai', this)">Selesai</button>
            <button class="pesanan-tab" type="button" onclick="filterPesanan('dibatalkan', this)">Dibatalkan</button>
          </div>

          <section class="pesanan-table-card">
            <div class="table-wrap pesanan-scroll view-scroll" data-fill-scroll>
              <table class="pesanan-table">
                <thead>
                  <tr>
                    <th>ID ORDER</th>
                    <th>PEMBELI</th>
                    <th>PRODUK</th>
                    <th>QTY</th>
                    <th>HARGA SATUAN</th>
                    <th>JADWAL KIRIM</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                  </tr>
                </thead>
                <tbody id="pesananTableBody"></tbody>
              </table>
            </div>

            <footer class="pesanan-list-footer">
              <span class="pesanan-count" id="pesananCountInfo">Menampilkan 0 dari 0 pesanan</span>
            </footer>
          </section>
        </div>

        <!-- Sub-View 2: Form / Detail Pesanan -->
        <div id="pesananFormView" class="pesanan-form-view" style="display: none;">
          <header class="pesanan-form-head">
            <h2 class="pesanan-form-title" id="pesananFormTitle">Detail Pesanan</h2>
            <button class="btn-pesanan-back" type="button" onclick="tutupFormPesanan()">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
              </svg>
              Kembali
            </button>
          </header>

          <div class="pesanan-form-layout">
            <div class="pesanan-form-main">

              <section class="pesanan-card">
                <label class="pesanan-label" for="pesananPembeli">Pembeli <span class="req">*</span></label>
                <select class="pesanan-input" id="pesananPembeli">
                </select>
              </section>

              <section class="pesanan-card">
                <div class="pesanan-item-head">
                  <h3 class="pesanan-card-title">Item pesanan</h3>
                  <button class="btn-pesanan-additem" type="button" id="pesananAddItemBtn" onclick="tambahItemPesanan()">+ Tambah Item</button>
                </div>

                <div class="pesanan-item-labels">
                  <span>Produk <span class="req">*</span></span>
                  <span>Qty</span>
                  <span>Harga satuan <span class="req">*</span></span>
                  <span>Subtotal</span>
                  <span></span>
                </div>

                <div id="pesananItems"></div>
              </section>

              <section class="pesanan-card">
                <h3 class="pesanan-card-title">Pengiriman &amp; pembayaran</h3>
                <div class="pesanan-ship-grid">
                  <div class="pesanan-field">
                    <label class="pesanan-label" for="pesananJadwal">Jadwal kirim <span class="req">*</span></label>
                    <div class="pesanan-date-wrap">
                      <input class="pesanan-input pesanan-date-display" id="pesananJadwalDisplay" type="text" value="—" readonly>
                      <input class="pesanan-date-input" id="pesananJadwal" type="date" value="" onchange="syncTanggalPesanan()" onclick="bukaPickerTanggalPesanan(this)">
                    </div>
                  </div>
                  <div class="pesanan-field">
                    <label class="pesanan-label" for="pesananPembayaran">Pembayaran</label>
                    <input class="pesanan-input" id="pesananPembayaran" type="text" placeholder="Rp.">
                  </div>
                </div>
                <div class="pesanan-field">
                  <label class="pesanan-label" for="pesananCatatan">Catatan pesanan</label>
                  <textarea class="pesanan-textarea" id="pesananCatatan"></textarea>
                </div>
              </section>

            </div>

            <aside class="pesanan-summary-card">
              <h3 class="pesanan-summary-title">Ringkasan pesanan</h3>
              <div class="pesanan-summary-row">
                <span id="pesananSummaryStatusLabel">Status awal pesanan</span>
                <span class="pesanan-status menunggu-persetujuan" id="pesananSummaryStatus"><span class="status-dot"></span>Menunggu Persetujuan</span>
              </div>
              <div class="pesanan-summary-row">
                <span>Jumlah item</span>
                <strong id="pesananSummaryQty">—</strong>
              </div>
              <div class="pesanan-summary-row">
                <span>Total pesanan</span>
                <strong id="pesananSummaryTotal">Rp 0</strong>
              </div>
              <div class="pesanan-summary-divider"></div>
              <div class="pesanan-summary-row pembayaran">
                <span>Pembayaran</span>
                <strong id="pesananSummaryBayar">Rp 0</strong>
              </div>
            </aside>
          </div>
        </div>
      </div>

      <!-- ======================================================================
           VIEW E: PROFIL AKUN
           ====================================================================== -->
      <div id="profileViewContainer" class="profile-view">
        <div class="profile-layout">
          <!-- Kartu Ringkasan Profil -->
          <aside class="profile-summary-card">
            <div class="profile-avatar-large"></div>
            <div class="profile-summary-name">-</div>
            <div class="profile-summary-email">-</div>
            <span class="profile-verified-badge">
              <span class="profile-verified-dot"></span>
              Mitra Peternak
            </span>
          </aside>

          <!-- Form Profil -->
          <div class="profile-form-stack">
            <section class="profile-card">
              <h2 class="profile-card-title">Informasi Usaha</h2>
              <div class="profile-field-grid">
                <div class="profile-field">
                  <label class="profile-label" for="profileNamaUsaha">Nama Perusahaan</label>
                  <input class="profile-input" id="profileNamaUsaha" type="text" value="">
                </div>
                <div class="profile-field">
                  <label class="profile-label" for="profileEmail">Email</label>
                  <input class="profile-input" id="profileEmail" type="email" value="">
                </div>
                <div class="profile-field">
                  <label class="profile-label" for="profileTelepon">Nomor Telepon</label>
                  <input class="profile-input" id="profileTelepon" type="text" value="">
                </div>
                <div class="profile-field">
                  <label class="profile-label" for="profileKota">Kota</label>
                  <input class="profile-input" id="profileKota" type="text" value="">
                </div>
                <div class="profile-field full">
                  <label class="profile-label" for="profileAlamat">Alamat Lengkap</label>
                  <input class="profile-input" id="profileAlamat" type="text" value="">
                </div>
                <div class="profile-field">
                  <label class="profile-label" for="profileProvinsi">Provinsi</label>
                  <input class="profile-input" id="profileProvinsi" type="text" value="">
                </div>
                <div class="profile-field">
                  <label class="profile-label" for="profileNibInput">NIB</label>
                  <label class="profile-file-box" for="profileNibInput">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                      <polyline points="14 2 14 8 20 8"></polyline>
                      <line x1="16" y1="13" x2="8" y2="13"></line>
                      <line x1="16" y1="17" x2="8" y2="17"></line>
                      <line x1="10" y1="9" x2="8" y2="9"></line>
                    </svg>
                    <span id="profileNibName">File NIB</span>
                    <input type="file" id="profileNibInput" hidden accept=".pdf,image/*" onchange="if(this.files[0]) { this.value=''; showToast('Upload NIB belum tersedia — dokumen belum tersimpan'); }">
                  </label>
                </div>
                <div class="profile-field">
                  <label class="profile-label" for="profileNpwpInput">NPWP</label>
                  <label class="profile-file-box" for="profileNpwpInput">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                      <polyline points="14 2 14 8 20 8"></polyline>
                      <line x1="16" y1="13" x2="8" y2="13"></line>
                      <line x1="16" y1="17" x2="8" y2="17"></line>
                      <line x1="10" y1="9" x2="8" y2="9"></line>
                    </svg>
                    <span id="profileNpwpName">File NPWP</span>
                    <input type="file" id="profileNpwpInput" hidden accept=".pdf,image/*" onchange="if(this.files[0]) { this.value=''; showToast('Upload NPWP belum tersedia — dokumen belum tersimpan'); }">
                  </label>
                </div>
              </div>
            </section>

            <section class="profile-card">
              <h2 class="profile-card-title">Pengaturan Rekening Bank</h2>
              <div class="profile-field-grid">
                <div class="profile-field">
                  <label class="profile-label" for="profileBank">Nama Bank</label>
                  <select class="profile-input" id="profileBank">
                    <option value="" selected>— Pilih bank —</option>
                    <option>Bank Mandiri</option>
                    <option>Bank BCA</option>
                    <option>Bank BNI</option>
                    <option>Bank BRI</option>
                    <option>Bank Syariah Indonesia</option>
                  </select>
                </div>
                <div class="profile-field">
                  <label class="profile-label" for="profileNoRek">Nomor Rekening</label>
                  <input class="profile-input" id="profileNoRek" type="text" value="">
                </div>
                <div class="profile-field full">
                  <label class="profile-label" for="profileAtasNama">Atas Nama Rekening</label>
                  <input class="profile-input" id="profileAtasNama" type="text" value="">
                </div>
              </div>
            </section>

            <div class="profile-actions">
              <button class="btn-profile-cancel" type="button" onclick="resetProfileForm()">Batal</button>
              <button class="btn-profile-save" type="button" onclick="simpanProfile()">Simpan Perubahan</button>
            </div>
          </div>
        </div>
      </div>

      <!-- ======================================================================
           VIEW F: DISPUTE
           ====================================================================== -->
      <div id="disputeViewContainer" class="dispute-view" style="display: none;">

        <!-- Sub-View 1: Daftar Dispute -->
        <div id="disputeListView" class="dispute-list-view">
          <header class="dispute-list-head">
            <h2 class="dispute-list-title">Daftar Dispute &amp; Komplain</h2>
            <p class="dispute-list-sub">Tinjau pengajuan Dispute dari pembeli.</p>
          </header>

          <div class="dispute-tabs">
            <button class="dispute-tab active" type="button" onclick="filterDispute('semua', this)">Semua</button>
            <button class="dispute-tab" type="button" onclick="filterDispute('diajukan', this)">Diajukan</button>
            <button class="dispute-tab" type="button" onclick="filterDispute('diproses', this)">Diproses</button>
            <button class="dispute-tab" type="button" onclick="filterDispute('selesai', this)">Selesai</button>
          </div>

          <section class="dispute-table-card">
            <div class="table-wrap dispute-scroll" data-fill-scroll>
              <table class="dispute-table">
                <thead>
                  <tr>
                    <th>ID RETUR / ORDER</th>
                    <th>TGL KOMPLAIN</th>
                    <th>PEMBELI</th>
                    <th>KATEGORI KOMPLAIN</th>
                    <th>BUKTI (MEDIA)</th>
                    <th>KEPUTUSAN</th>
                    <th>AKSI</th>
                  </tr>
                </thead>
                <tbody id="disputeTableBody"></tbody>
              </table>
            </div>

            <footer class="dispute-list-footer">
              <span class="dispute-list-count" id="disputeCountInfo">Memuat dispute…</span>
            </footer>
          </section>
        </div>

        <!-- Sub-View 2: Detail Dispute (komentar 3 role) -->
        <div id="disputeDetailView" class="dispute-detail" style="display: none;">

        <!-- Judul & Breadcrumb -->
        <header class="dispute-head">
          <div class="dispute-head-top">
            <div class="dispute-title-row">
              <h2 class="dispute-title" id="disputeDetailTitle">Dispute —</h2>
              <span class="dispute-status-badge" id="disputeDetailBadge">
                <span class="status-dot"></span>
                <span id="disputeDetailBadgeText">—</span>
              </span>
            </div>
            <button class="dispute-btn-back" type="button" onclick="showDisputeList(event)">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
              </svg>
              Kembali
            </button>
          </div>
          <nav class="dispute-breadcrumb" aria-label="Breadcrumb">
            <a href="#dispute" onclick="showDisputeList(event)">Daftar Dispute</a>
            <span class="sep">/</span>
            <a href="#pesanan" onclick="switchMainView('pesanan', event)" id="disputeBreadcrumbOrder">—</a>
            <span class="sep">/</span>
            <span class="current">Dispute</span>
          </nav>
        </header>

        <!-- Ringkasan Pesanan -->
        <section class="dispute-summary">
          <div class="dispute-summary-item">
            <div class="dispute-summary-label">Buyer</div>
            <div class="dispute-summary-value" id="disputeSummaryBuyer">—</div>
          </div>
          <div class="dispute-summary-item">
            <div class="dispute-summary-label">Perusahaan</div>
            <div class="dispute-summary-value" id="disputeSummaryCompany">—</div>
          </div>
          <div class="dispute-summary-item">
            <div class="dispute-summary-label">Nilai Pesanan</div>
            <div class="dispute-summary-value" id="disputeSummaryValue">—</div>
          </div>
          <div class="dispute-summary-item">
            <div class="dispute-summary-label">Dana Dibekukan</div>
            <div class="dispute-summary-value" id="disputeSummaryFrozen">—</div>
          </div>
        </section>

        <div class="dispute-layout">
          <!-- Diskusi & Bukti -->
          <div class="dispute-main">
            <section class="dispute-card">
              <h3 class="dispute-card-title">Diskusi &amp; Bukti</h3>

              <div class="dispute-thread" id="disputeThread">
              </div>

              <form class="dispute-composer" onsubmit="kirimKomentarDispute(event)">
                <textarea id="disputeCommentInput" placeholder="Tulis komentar Anda..." aria-label="Tulis komentar"></textarea>
                <div class="dispute-composer-actions">
                  <button type="submit" class="btn-dispute-send">Kirim Komentar</button>
                </div>
              </form>
            </section>
          </div>

          <!-- Sidebar Kanan -->
          <aside class="dispute-side">
            <section class="dispute-card">
              <h3 class="dispute-card-title">Status Dispute</h3>
              <ul class="dispute-steps" id="disputeSteps">
                <li class="dispute-step done"><span class="dispute-step-dot"></span>Dibuka</li>
                <li class="dispute-step done"><span class="dispute-step-dot"></span>Menunggu Tanggapan</li>
                <li class="dispute-step current"><span class="dispute-step-dot"></span>Ditinjau Admin</li>
                <li class="dispute-step"><span class="dispute-step-dot"></span>Diputuskan</li>
                <li class="dispute-step"><span class="dispute-step-dot"></span>Ditutup</li>
              </ul>
            </section>

            <section class="dispute-card">
              <h3 class="dispute-card-title">Detail Dispute</h3>
              <dl class="dispute-detail-list">
                <div class="dispute-detail-row">
                  <dt>Jenis</dt>
                  <dd id="disputeDetailJenis">—</dd>
                </div>
                <div class="dispute-detail-row">
                  <dt>Diajukan</dt>
                  <dd id="disputeDetailDiajukan">—</dd>
                </div>
                <div class="dispute-detail-row">
                  <dt>Batas tanggapan Perusahaan</dt>
                  <dd id="disputeDetailBatas">—</dd>
                </div>
              </dl>
            </section>

            <section class="dispute-card">
              <h3 class="dispute-card-title">Dana dibekukan</h3>
              <div class="dispute-fund-row">
                <span class="label">Sisa pelunasan</span>
                <span class="value" id="disputeFundValue">—</span>
              </div>
              <div class="dispute-fund-row">
                <span class="label">Status dana</span>
                <span class="badge-frozen">
                  <span class="status-dot"></span>
                  Dibekukan
                </span>
              </div>
              <p class="dispute-fund-note">Pencairan sisa dana dibekukan otomatis selama dispute berlangsung.</p>
            </section>
          </aside>
        </div>
        </div>
      </div>

      <!-- ======================================================================
           VIEW G: KEUANGAN / PENCAIRAN DANA
           ====================================================================== -->
      <div id="keuanganViewContainer" class="keuangan-view" style="display: none;">

        <!-- Saldo -->
        <section class="keuangan-balance-grid">
          <div class="balance-card primary">
            <div class="balance-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="1" y="5" width="22" height="15" rx="2" ry="2"></rect>
                <line x1="1" y1="10" x2="23" y2="10"></line>
              </svg>
            </div>
            <div>
              <span class="balance-label">Saldo Siap Cair</span>
              <div class="balance-value" id="saldoSiapCair">Rp 0</div>
            </div>
          </div>

          <div class="balance-card">
            <div class="balance-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"></circle>
                <polyline points="12 7 12 12 15 14"></polyline>
              </svg>
            </div>
            <div>
              <span class="balance-label">Saldo Tertahan</span>
              <div class="balance-value" id="saldoTertahan">Rp 0</div>
            </div>
          </div>
        </section>

        <div class="pencairan-layout">
          <!-- Detail / Tinjau Pencairan -->
          <section class="pencairan-card">
            <h2 class="pencairan-title" id="pencairanTitle">Detail Pencairan</h2>

            <!-- State 1: Form -->
            <div id="pencairanFormState">
              <label class="pencairan-label">Rekening Tujuan</label>
              <div class="bank-account-box">
                <div>
                  <div class="bank-name">—</div>
                  <div class="bank-owner">—</div>
                </div>
                <span class="badge-utama">
                  <span class="status-dot"></span>
                  Utama
                </span>
              </div>

              <div class="pencairan-field-grid">
                <div class="pencairan-field">
                  <label class="pencairan-label" for="nominalPencairan">Nominal Pencairan</label>
                  <input class="pencairan-input" id="nominalPencairan" type="text" value="" oninput="updateRingkasanPencairan()" onblur="formatNominalPencairan()">
                  <span class="field-hint" id="maksPencairanHint">Maks. Rp 0</span>
                </div>
                <div class="pencairan-field">
                  <label class="pencairan-label" for="catatanPencairan">Catatan</label>
                  <input class="pencairan-input" id="catatanPencairan" type="text" value="">
                </div>
              </div>

              <div class="pencairan-actions">
                <button class="btn-pencairan-primary" type="button" onclick="bukaTinjauPencairan()">Lanjutkan</button>
              </div>
            </div>

          </section>

          <!-- Ringkasan -->
          <aside class="ringkasan-pencairan-card">
            <h2 class="ringkasan-pencairan-title">Ringkasan Pencairan</h2>
            <div class="ringkasan-row">
              <span class="label">Saldo siap cair</span>
              <span class="value" id="ringkasanSaldo">Rp 0</span>
            </div>
            <div class="ringkasan-row">
              <span class="label">Sudah dicairkan</span>
              <span class="value" id="ringkasanSudahCair">Rp 0</span>
            </div>
            <div class="ringkasan-row">
              <span class="label">Nominal pencairan</span>
              <span class="value" id="ringkasanNominal">Rp 0</span>
            </div>
            <div class="ringkasan-row">
              <span class="label">Biaya admin</span>
              <span class="value">Rp 0</span>
            </div>
            <div class="ringkasan-row">
              <span class="label">Sisa saldo siap cair</span>
              <span class="value" id="ringkasanSisa">Rp 0</span>
            </div>
            <div class="ringkasan-divider"></div>
            <div class="ringkasan-total">
              <span>Total pencairan</span>
              <strong id="ringkasanTotal">Rp 0</strong>
            </div>
          </aside>
        </div>

        <!-- Riwayat -->
        <section class="riwayat-pencairan-card" id="riwayatPencairanCard">
          <header class="riwayat-pencairan-header">
            <h2 class="riwayat-pencairan-title">Riwayat Pencairan</h2>
            <button class="btn-unduh-laporan" type="button" onclick="showToast('Belum ada riwayat pencairan untuk diunduh')">Unduh Laporan</button>
          </header>

          <div class="table-wrap">
            <table class="orders-table">
              <thead>
                <tr>
                  <th>ID PENCAIRAN</th>
                  <th>REKENING</th>
                  <th>JENIS PENCAIRAN</th>
                  <th>NOMINAL</th>
                  <th>STATUS</th>
                  <th>TANGGAL</th>
                </tr>
              </thead>
              <tbody id="riwayatPencairanBody">
                <tr>
                  <td colspan="6" style="text-align: center; color: var(--muted, #888);">Belum ada riwayat pencairan — pencairan belum dicatat di sistem.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </div>

      <!-- ======================================================================
           VIEW H: RIWAYAT PENJUALAN
           ====================================================================== -->
      <div id="riwayatViewContainer" class="riwayat-view" style="display: none;">

        <!-- Sub-View 1: Daftar Riwayat -->
        <div id="riwayatListView">
          <div class="riwayat-filter-bar">
            <div class="riwayat-filter-group">
              <span class="riwayat-filter-label">Rentang Tanggal:</span>
              <div class="riwayat-date-range">
                <input class="riwayat-date-input" id="riwayatTanggalMulai" type="date" max="2027-12-31" aria-label="Tanggal mulai" onchange="renderRiwayatTable()">
                <span class="riwayat-date-sep">–</span>
                <input class="riwayat-date-input" id="riwayatTanggalAkhir" type="date" max="2027-12-31" aria-label="Tanggal akhir" onchange="renderRiwayatTable()">
              </div>
            </div>
          </div>

          <div class="riwayat-tabs">
            <button class="riwayat-tab active" type="button" onclick="filterRiwayat('semua', this)">Semua Status</button>
            <button class="riwayat-tab" type="button" onclick="filterRiwayat('selesai', this)">Selesai (0)</button>
            <button class="riwayat-tab" type="button" onclick="filterRiwayat('dibatalkan', this)">Dibatalkan (0)</button>
          </div>

          <section class="riwayat-card">
            <div class="table-wrap riwayat-scroll" data-fill-scroll>
              <table class="riwayat-table">
                <thead>
                  <tr>
                    <th>ID TRANSAKSI</th>
                    <th>TGL SELESAI</th>
                    <th>PEMBELI</th>
                    <th>DETAIL ITEM</th>
                    <th>TOTAL AKHIR</th>
                    <th>METODE BAYAR</th>
                    <th>AKSI</th>
                  </tr>
                </thead>
                <tbody id="riwayatTableBody"></tbody>
              </table>
            </div>
          </section>
        </div>

        <!-- Sub-View 2: Detail Riwayat -->
        <div id="riwayatDetailView" style="display: none;">
          <div class="riwayat-detail-header">
            <div>
              <div class="riwayat-detail-title-row">
                <h2 class="riwayat-detail-title" id="riwayatDetailTitle">Rincian Transaksi Selesai</h2>
                <span class="riwayat-status-pill" id="riwayatDetailStatus">• —</span>
              </div>
              <div class="riwayat-detail-id" id="riwayatDetailId">-</div>
            </div>

            <div class="riwayat-detail-actions">
              <button class="riwayat-btn-kembali" type="button" onclick="showRiwayatList()">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="19" y1="12" x2="5" y2="12"></line>
                  <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Kembali
              </button>
              <button class="riwayat-btn-invoice" type="button" onclick="bukaInvoice()">Cetak Invoice</button>
            </div>
          </div>

          <div class="riwayat-detail-grid">
            <div class="riwayat-detail-main">
              <section class="riwayat-dcard">
                <h3 class="riwayat-dcard-title">Informasi Pelanggan</h3>
                <div class="riwayat-info-grid">
                  <div>
                    <div class="riwayat-info-label">Pembeli</div>
                    <div class="riwayat-info-value" id="riwayatDetailPembeli">-</div>
                  </div>
                  <div>
                    <div class="riwayat-info-label">Alamat Kirim</div>
                    <div class="riwayat-info-value" id="riwayatDetailAlamat">-</div>
                  </div>
                  <div>
                    <div class="riwayat-info-label">Tanggal Pesan</div>
                    <div class="riwayat-info-value" id="riwayatDetailTanggalPesan">-</div>
                  </div>
                </div>
              </section>

              <section class="riwayat-dcard">
                <h3 class="riwayat-dcard-title">Item Pesanan</h3>
                <table class="riwayat-item-table">
                  <thead>
                    <tr>
                      <th>PRODUK</th>
                      <th>QTY</th>
                      <th>HARGA SATUAN</th>
                      <th>SUBTOTAL</th>
                    </tr>
                  </thead>
                  <tbody id="riwayatItemBody"></tbody>
                </table>
              </section>
            </div>

            <aside class="riwayat-detail-side">
              <section class="riwayat-dcard">
                <h3 class="riwayat-dcard-title">Ringkasan Pembayaran</h3>
                <div class="riwayat-sum-row">
                  <span>Subtotal</span>
                  <span class="value" id="riwayatDetailSubtotal">Rp 0</span>
                </div>
                <div class="riwayat-sum-row">
                  <span>Ongkos Kirim</span>
                  <span class="value" id="riwayatDetailOngkir">Rp 0</span>
                </div>
                <div class="riwayat-sum-row">
                  <span>Biaya Layanan (2,5%)</span>
                  <span class="value" id="riwayatDetailFee">Rp 0</span>
                </div>
                <div class="riwayat-sum-divider"></div>
                <div class="riwayat-sum-total">
                  <span>Total Pembayaran</span>
                  <strong id="riwayatDetailTotal">Rp 0</strong>
                </div>
              </section>

              <section class="riwayat-dcard">
                <h3 class="riwayat-dcard-title">Catatan / Bukti Terima</h3>
                <span class="riwayat-terima-badge" id="riwayatDetailTerimaBadge">• Terkirim &amp; diterima</span>
                <p class="riwayat-terima-note" id="riwayatDetailTerima">-</p>
              </section>
            </aside>
          </div>
        </div>
      </div>

    </main>
  </div>

  <!-- ==========================================================================
       POPUP KONFIRMASI PENCAIRAN DANA
       ========================================================================== -->
  <div class="pencairan-review-overlay" id="pencairanReviewOverlay" onclick="tutupTinjauPencairan(event)">
    <div class="pencairan-review-card" role="dialog" aria-modal="true" aria-labelledby="pencairanReviewTitle" onclick="event.stopPropagation()">
      <div class="pencairan-review-head">
        <div class="pencairan-review-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="5" width="20" height="14" rx="2"></rect>
            <line x1="2" y1="10" x2="22" y2="10"></line>
          </svg>
        </div>
        <div>
          <h2 class="pencairan-review-title" id="pencairanReviewTitle">Tinjau Pencairan</h2>
          <p class="pencairan-review-sub">Periksa kembali detail pencairan sebelum dikonfirmasi.</p>
        </div>
      </div>

      <div class="pencairan-review-rows">
        <div class="pencairan-review-row">
          <span class="label">Rekening Tujuan</span>
          <span class="value" id="pencairanReviewRekening">—</span>
        </div>
        <div class="pencairan-review-row">
          <span class="label">Nominal Pencairan</span>
          <span class="value amount" id="pencairanReviewNominal">Rp 0</span>
        </div>
        <div class="pencairan-review-row">
          <span class="label">Catatan</span>
          <span class="value" id="pencairanReviewCatatan">—</span>
        </div>
        <div class="pencairan-review-row">
          <span class="label">Biaya Admin</span>
          <span class="value">Rp 0</span>
        </div>
      </div>

      <p class="pencairan-review-note">Pencairan belum dapat dicatat — belum ada API pencairan di sistem.</p>

      <div class="pencairan-review-actions">
        <button class="btn-pencairan-secondary" type="button" onclick="tutupTinjauPencairan()">Batal</button>
        <button class="btn-pencairan-primary" type="button" onclick="konfirmasiPencairan()">Konfirmasi Pencairan</button>
      </div>
    </div>
  </div>

  <!-- ==========================================================================
       MODAL SUKSES PENCAIRAN DANA
       ========================================================================== -->
  <div class="pencairan-modal-overlay" id="pencairanModalOverlay">
    <div class="pencairan-modal-ring ring-a"></div>
    <div class="pencairan-modal-ring ring-b"></div>

    <div class="pencairan-modal-card" role="dialog" aria-modal="true" aria-labelledby="pencairanModalTitle">
      <div class="pencairan-success-icon">
        <svg viewBox="0 0 24 24">
          <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
      </div>
      <h2 class="pencairan-modal-title" id="pencairanModalTitle">Pencairan Belum Dapat Dicatat</h2>
      <div class="pencairan-modal-amount" id="pencairanModalNominal">Rp 0</div>
      <p class="pencairan-modal-note">Pencairan belum dapat dicatat — belum ada API pencairan di sistem.</p>
      <button class="btn-pencairan-modal-close" type="button" onclick="tutupModalPencairan()">Tutup</button>
    </div>
  </div>

  <!-- ==========================================================================
       3. POPUP MODAL (TAMBAH / EDIT PRODUK DENGAN BACKDROP FIGMA YANG MENIMPA LAYAR)
       ========================================================================== -->
  <div class="modal-overlay" id="productModalOverlay" onclick="handleBackdropClick(event)">
    <!-- Decorative Backdrop Rings -->
    <div class="modal-ring modal-ring-1"></div>
    <div class="modal-ring modal-ring-2"></div>
    <div class="modal-ring-blue"></div>

    <div class="modal-card" id="productModalCard" onclick="event.stopPropagation()">
      <div class="modal-header">
        <h2 class="modal-title" id="modalTitle">Tambah Produk Baru</h2>
        <p class="modal-subtitle" id="modalSubtitle">Lengkapi detail produk yang akan Anda jual.</p>
      </div>

      <form class="modal-form" id="productForm" onsubmit="handleProductFormSubmit(event)">
        <!-- Hidden input for edit mode index -->
        <input type="hidden" id="editProductIndex" value="-1">

        <!-- Row 1: Jenis Produk & Grade -->
        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="inputJenisProduk">Jenis Produk</label>
            <select class="form-select" id="inputJenisProduk" required>
              <option value="Telur Ayam Ras">Telur Ayam Ras</option>
              <option value="Telur Ayam Kampung">Telur Ayam Kampung</option>
              <option value="Telur Omega">Telur Omega</option>
              <option value="Beras">Beras</option>
              <option value="Gula Pasir">Gula Pasir</option>
              <option value="Minyak Goreng">Minyak Goreng</option>
              <option value="Tepung Terigu">Tepung Terigu</option>
              <option value="Garam">Garam</option>
              <option value="Kopi">Kopi</option>
              <option value="Teh">Teh</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="inputGrade">Grade</label>
            <select class="form-select" id="inputGrade" required>
              <option value="A">A</option>
              <option value="B">B</option>
              <option value="C">C</option>
            </select>
          </div>
        </div>

        <!-- Row 1b: Nama jenis lain (tampil bila Jenis Produk = Lainnya) -->
        <div class="form-row" id="rowJenisLain" style="display:none;">
          <div class="form-group">
            <label class="form-label" for="inputJenisLain">Nama Jenis Produk</label>
            <input type="text" class="form-input" id="inputJenisLain" placeholder="Contoh: Beras Premium">
          </div>
        </div>

        <!-- Row 2: Harga Partai & Stok -->
        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="inputHarga">Harga Partai</label>
            <input type="text" class="form-input" id="inputHarga" placeholder="Rp 25.000" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="inputStok">Stok</label>
            <input type="text" class="form-input" id="inputStok" placeholder="1.200 kg" required>
          </div>
        </div>

        <!-- Row 3: Minimal Pembelian & Satuan (Hanya Satuan kg, peti/butir/ikat dihapus) -->
        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="inputMinOrder">Minimal Pembelian</label>
            <input type="text" class="form-input" id="inputMinOrder" placeholder="10 kg">
          </div>

          <div class="form-group">
            <label class="form-label" for="inputSatuan">Satuan</label>
            <input type="text" class="form-input" id="inputSatuan" value="KG" readonly style="background-color: #f8fafc; font-weight: 700; color: #122f51; cursor: default;">
          </div>
        </div>

        <!-- Row 4: Foto Produk (opsional; bila kosong dipakai gambar sesuai jenis) -->
        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="inputFotoProduk">Foto Produk (opsional)</label>
            <input type="file" class="form-input" id="inputFotoProduk" accept="image/jpeg,image/png,image/webp">
            <p class="modal-subtitle" style="margin-top:6px;">JPG, PNG, atau WebP, maksimal 5 MB.</p>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="modal-actions">
          <button type="button" class="btn-modal-cancel" onclick="closeProductModal()">Batal</button>
          <button type="submit" class="btn-modal-submit" id="btnModalSubmit">Simpan Produk</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ==========================================================================
       MODAL KIRIM DENGAN FOTO BUKTI PENGIRIMAN
       ========================================================================== -->
  <div class="modal-overlay" id="kirimModalOverlay" onclick="if (event.target === this) tutupModalKirim()">
    <div class="modal-card" onclick="event.stopPropagation()">
      <div class="modal-header">
        <h2 class="modal-title" id="kirimModalTitle">Kirim Pesanan</h2>
        <p class="modal-subtitle" id="kirimModalSubtitle">Lampirkan foto bukti pengiriman, lalu kirim pesanan.</p>
      </div>

      <form class="modal-form" id="kirimForm" onsubmit="handleKirimFormSubmit(event)">
        <div class="form-group">
          <label class="form-label" for="inputFotoKirim">Foto bukti pengiriman (wajib)</label>
          <input type="file" class="form-input" id="inputFotoKirim" accept="image/jpeg,image/png,image/webp" required>
          <p class="modal-subtitle" style="margin-top:6px;">JPG, PNG, atau WebP, maksimal 5 MB.</p>
        </div>

        <div class="modal-actions">
          <button type="button" class="btn-modal-cancel" onclick="tutupModalKirim()">Batal</button>
          <button type="submit" class="btn-modal-submit" id="btnKirimSubmit">Kirim Pesanan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ==========================================================================
       MODAL TOLAK PESANAN (ALASAN PENOLAKAN WAJIB)
       ========================================================================== -->
  <div class="modal-overlay" id="tolakModalOverlay" onclick="if (event.target === this) tutupModalTolak()">
    <div class="modal-card" onclick="event.stopPropagation()">
      <div class="modal-header">
        <h2 class="modal-title" id="tolakModalTitle">Tolak Pesanan</h2>
        <p class="modal-subtitle" id="tolakModalSubtitle">Tulis alasan penolakan supaya pembeli bisa mengajukan ulang sesuai saran perusahaan.</p>
      </div>

      <form class="modal-form" id="tolakForm" onsubmit="handleTolakFormSubmit(event)">
        <div class="form-group">
          <label class="form-label" for="inputAlasanTolak">Alasan penolakan (wajib)</label>
          <textarea class="form-input" id="inputAlasanTolak" rows="3" required placeholder="Contoh: Stok telur ayam ras habis minggu ini, silakan pesan telur ayam kampung atau coba lagi minggu depan."></textarea>
        </div>

        <div class="modal-actions">
          <button type="button" class="btn-modal-cancel" onclick="tutupModalTolak()">Batal</button>
          <button type="submit" class="btn-modal-submit" id="btnTolakSubmit">Tolak Pesanan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ==========================================================================
       MODAL KONFIRMASI HAPUS PRODUK
       ========================================================================== -->
  <div class="modal-overlay" id="hapusModalOverlay" onclick="if (event.target === this) tutupModalHapus()">
    <div class="modal-card" onclick="event.stopPropagation()">
      <div class="modal-header">
        <h2 class="modal-title">Hapus produk ini?</h2>
        <p class="modal-subtitle" id="hapusModalLabel"></p>
      </div>

      <div class="modal-actions">
        <button type="button" class="btn-modal-cancel" onclick="tutupModalHapus()">Batal</button>
        <button type="button" class="btn-modal-submit" onclick="konfirmasiHapusYa()">Ya, hapus</button>
      </div>
    </div>
  </div>

  <!-- ==========================================================================
       MODAL CETAK INVOICE
       ========================================================================== -->
  <div class="invoice-overlay" id="invoiceOverlay" onclick="if (event.target === this) tutupInvoice()">
    <div class="invoice-modal" role="dialog" aria-modal="true" aria-labelledby="invoiceDialogTitle">
      <div class="invoice-toolbar">
        <span class="invoice-toolbar-title" id="invoiceDialogTitle">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="16" y1="13" x2="8" y2="13"></line>
            <line x1="16" y1="17" x2="8" y2="17"></line>
          </svg>
          Pratinjau Invoice
        </span>
        <div class="invoice-toolbar-actions">
          <button class="invoice-btn" type="button" onclick="tutupInvoice()">Tutup</button>
          <button class="invoice-btn invoice-btn-primary" type="button" onclick="cetakInvoice()">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: -2px; margin-right: 4px;">
              <polyline points="6 9 6 2 18 2 18 9"></polyline>
              <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
              <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
            Cetak
          </button>
        </div>
      </div>

      <div class="invoice-scroll">
        <div class="invoice-sheet" id="invoiceSheet">
          <div class="inv-head">
            <div class="inv-brand">
              <img src="../../assets/img/logo-staplr-transparent.png" alt="Staplr">
              <div>
                <div class="inv-brand-name">-</div>
                <div class="inv-brand-tag">Mitra Peternak</div>
              </div>
            </div>
            <div class="inv-doc">
              <div class="inv-doc-title">INVOICE</div>
              <div class="inv-doc-no" id="invNomor">-</div>
            </div>
          </div>

          <div class="inv-meta">
            <div>
              <div class="inv-label">Tanggal Invoice</div>
              <div class="inv-value" id="invTanggal">-</div>
            </div>
            <div>
              <div class="inv-label">Metode Pembayaran</div>
              <div class="inv-value" id="invMetode">-</div>
            </div>
            <div>
              <div class="inv-label">Status Pembayaran</div>
              <div class="inv-value"><span class="inv-status" id="invStatus">• —</span></div>
            </div>
          </div>

          <div class="inv-parties">
            <div class="inv-party-box">
              <div class="inv-label">Ditagihkan Kepada</div>
              <div class="inv-party-name" id="invPembeli">-</div>
              <div class="inv-party-line" id="invAlamat">-</div>
            </div>
            <div class="inv-party-box">
              <div class="inv-label">Penjual</div>
              <div class="inv-party-name">-</div>
              <div class="inv-party-line">—</div>
            </div>
          </div>

          <table class="inv-items">
            <thead>
              <tr>
                <th>Produk</th>
                <th>Qty</th>
                <th class="num">Harga Satuan</th>
                <th class="num">Subtotal</th>
              </tr>
            </thead>
            <tbody id="invItemBody"></tbody>
          </table>

          <div class="inv-summary">
            <div class="inv-summary-box">
              <div class="inv-summary-row">
                <span>Subtotal</span>
                <span id="invSubtotal">Rp 0</span>
              </div>
              <div class="inv-summary-row">
                <span>Ongkos Kirim</span>
                <span id="invOngkir">Rp 0</span>
              </div>
              <div class="inv-summary-row">
                <span>Biaya Layanan (2,5%)</span>
                <span id="invFee">Rp 0</span>
              </div>
              <div class="inv-summary-divider"></div>
              <div class="inv-summary-total">
                <span>Total Pembayaran</span>
                <strong id="invTotal">Rp 0</strong>
              </div>
            </div>
          </div>

          <div class="inv-note" id="invCatatan">-</div>

          <div class="inv-sign">
            <div class="inv-sign-note">
              Invoice ini dibuat secara elektronik oleh Staplr dan sah tanpa tanda tangan basah.
              Terima kasih atas kepercayaan Anda menjadi mitra kami.
            </div>
            <div class="inv-sign-box">
              <div class="inv-sign-label">Hormat kami,</div>
              <div class="inv-sign-space"></div>
              <div class="inv-sign-name">-</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Toast Notification -->
  <div class="toast-notification" id="toastNotification">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <polyline points="20 6 9 17 4 12"></polyline>
    </svg>
    <span id="toastMessage">Operasi berhasil!</span>
  </div>

  <!-- ==========================================================================
       4. JAVASCRIPT LOGIC
       ========================================================================== -->
  <script>
    /* --------------------------------------------------------------------------
       A. DASHBOARD S-1, S-2, S-3, S-4 CONFIGURATIONS
       -------------------------------------------------------------------------- */
    const DASHBOARD_CONFIGS = {
      'stok': {
        type: 'single-chart',
        title: 'Stok produk',
        subtitle: 'Total stok tersedia',
        total: '—',
        maxVal: 1,
        yTicks: [1, 0],
        formatY: (val) => val === 0 ? '0' : val.toLocaleString('id-ID'),
        bars: []
      },
      'pesanan-baru': {
        type: 'single-chart',
        title: 'Pesanan baru per hari',
        subtitle: 'Jumlah pesanan',
        total: '—',
        maxVal: 1,
        yTicks: [1, 0],
        formatY: (val) => val.toString(),
        bars: []
      },
      'pesanan-proses': {
        type: 'table',
        title: 'Pesanan Terbaru',
        buttonText: 'Lihat Semua',
        orders: []
      },
      'pendapatan': {
        type: 'dual-charts',
        chartLeft: {
          title: 'Volume produk (kg)',
          subtitle: 'Pendapatan minggu ini',
          total: '—',
          maxVal: 1,
          yTicks: [1, 0],
          formatY: (val) => val === 0 ? '0' : val.toLocaleString('id-ID'),
          bars: []
        },
        chartRight: {
          title: 'Pendapatan (Rp juta)',
          subtitle: 'Pendapatan minggu ini',
          total: '—',
          maxVal: 1,
          yTicks: [1, 0],
          formatY: (val) => val === 0 ? '0' : val.toString(),
          bars: []
        }
      }
    };

    /* --------------------------------------------------------------------------
       B. DATA PRODUK (Hanya Satuan kg)
       -------------------------------------------------------------------------- */
    // Produk dari database (API katalog, hanya produk milik perusahaan yang login).
    // Bentuk datanya disamakan dengan yang dipakai renderProductsTable().
    let PRODUCTS_DATA = [];
    function muatProdukPerusahaan() {
      return fetch('../../api/katalog.php?perusahaan_id=saya')
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok || !res.data || !res.data.produk) { showToast('Gagal memuat produk: ' + (res.error || 'tidak diketahui')); return; }
          PRODUCTS_DATA = res.data.produk.map(function (pr) {
            var namaAsli = pr.nama || '';
            var isTelur = /telur/i.test(namaAsli);
            var gradeKey = '';
            var jenis = namaAsli;
            if (isTelur) {
              // Produk telur: petakan nama ke jenis + grade seperti semula.
              gradeKey = /grade b/i.test(namaAsli) ? 'B' : (/grade c/i.test(namaAsli) ? 'C' : 'A');
              jenis = /kampung/i.test(namaAsli) ? 'Telur Ayam Kampung' : (/omega/i.test(namaAsli) ? 'Telur Omega' : 'Telur Ayam Ras');
            } else {
              // Bukan telur: jenis = nama apa adanya tanpa akhiran " Grade X".
              jenis = namaAsli.replace(/\s+grade\s+[abc]\s*$/i, '');
            }
            return {
              id: pr.id,
              namaAsli: namaAsli,
              deskripsi: pr.deskripsi || '',
              jenis: jenis,
              grade: gradeKey ? 'Grade ' + gradeKey : '—',
              gradeKey: gradeKey,
              harga: 'Rp ' + Number(pr.harga_per_kg).toLocaleString('id-ID'),
              stok: Number(pr.stok_kg).toLocaleString('id-ID') + ' kg',
              stokKg: Number(pr.stok_kg),
              // Minimal order tidak ada kolomnya di tabel produk dan tidak
              // disimpan api/produk/simpan.php, jadi ditampilkan '-' saja
              // (sebelumnya '10 kg' karangan untuk semua produk).
              minOrder: '—',
              satuan: 'kg',
              gambar: pr.gambar || ''
            };
          });
          renderProductsTable();
          bangunDashboard();
        })
        .catch(function () { /* biarkan tabel kosong kalau katalog gagal dimuat */ });
    }
    muatProdukPerusahaan();

    /* --------------------------------------------------------------------------
       C. VIEW SWITCHER (DASHBOARD VS PRODUK VS PESANAN)
       -------------------------------------------------------------------------- */
    function switchMainView(viewName, event) {
      if (event) event.preventDefault();

      const navDashboard = document.getElementById('navDashboard');
      const navProduk = document.getElementById('navProduk');
      const navPesanan = document.getElementById('navPesanan');
      const navDispute = document.getElementById('navDispute');
      const navKeuangan = document.getElementById('navKeuangan');
      const navRiwayat = document.getElementById('navRiwayat');
      const pageTitle = document.getElementById('pageTitle');
      const dashboardView = document.getElementById('dashboardViewContainer');
      const productView = document.getElementById('productViewContainer');
      const pesananView = document.getElementById('pesananViewContainer');
      const profileView = document.getElementById('profileViewContainer');
      const disputeView = document.getElementById('disputeViewContainer');
      const keuanganView = document.getElementById('keuanganViewContainer');
      const riwayatView = document.getElementById('riwayatViewContainer');

      // Update sidebar active classes
      document.querySelectorAll('.sidebar-link').forEach(link => link.classList.remove('active'));

      // Hide all views
      dashboardView.style.display = 'none';
      productView.style.display = 'none';
      if (pesananView) pesananView.style.display = 'none';
      if (profileView) profileView.style.display = 'none';
      if (disputeView) disputeView.style.display = 'none';
      if (keuanganView) keuanganView.style.display = 'none';
      if (riwayatView) riwayatView.style.display = 'none';

      if (viewName === 'produk') {
        if (navProduk) navProduk.classList.add('active');
        pageTitle.textContent = 'Manajemen Produk';
        productView.style.display = 'flex';
        renderProductsTable();
        window.location.hash = 'produk';
      } else if (viewName === 'pesanan') {
        if (navPesanan) navPesanan.classList.add('active');
        pageTitle.textContent = 'Daftar Pesanan';
        if (pesananView) pesananView.style.display = 'flex';
        showPesananList();
        window.location.hash = 'pesanan';
      } else if (viewName === 'profil') {
        pageTitle.textContent = 'Profil Akun';
        if (profileView) profileView.style.display = 'flex';
        window.location.hash = 'profil';
      } else if (viewName === 'dispute') {
        if (navDispute) navDispute.classList.add('active');
        pageTitle.textContent = 'Dispute';
        if (disputeView) disputeView.style.display = 'flex';
        showDisputeList();
        muatDisputePerusahaan();
        window.location.hash = 'dispute';
      } else if (viewName === 'keuangan') {
        if (navKeuangan) navKeuangan.classList.add('active');
        pageTitle.textContent = 'Pencairan Dana';
        if (keuanganView) keuanganView.style.display = 'flex';
        kembaliKeDetailPencairan();
        window.location.hash = 'keuangan';
      } else if (viewName === 'riwayat') {
        if (navRiwayat) navRiwayat.classList.add('active');
        pageTitle.textContent = 'Riwayat Penjualan';
        if (riwayatView) riwayatView.style.display = 'flex';
        showRiwayatList();
        renderRiwayatTable();
        window.location.hash = 'riwayat';
      } else {
        if (navDashboard) navDashboard.classList.add('active');
        pageTitle.textContent = 'Dashboard';
        dashboardView.style.display = 'block';
        window.location.hash = 'dashboard';
      }
    }

    /* --------------------------------------------------------------------------
       D. DASHBOARD METRIC SELECTION (S-1, S-2, S-3, S-4)
       -------------------------------------------------------------------------- */
    let metricAktif = 'stok';

    function selectMetric(metricKey) {
      if (!DASHBOARD_CONFIGS[metricKey]) return;
      metricAktif = metricKey;

      document.querySelectorAll('.metric-card').forEach(card => {
        if (card.dataset.metric === metricKey) {
          card.classList.add('active');
        } else {
          card.classList.remove('active');
        }
      });

      renderPanel(DASHBOARD_CONFIGS[metricKey]);
    }

    /* --------------------------------------------------------------------------
       D2. DASHBOARD DARI DATA ASLI (produk & pesanan dari API)
       -------------------------------------------------------------------------- */
    function tujuhHariTerakhir() {
      const namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
      const out = [];
      const now = new Date();
      for (let i = 6; i >= 0; i--) {
        const d = new Date(now.getFullYear(), now.getMonth(), now.getDate() - i);
        const key = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
        out.push({ key: key, label: namaHari[d.getDay()] });
      }
      return out;
    }

    function batasAtasBagus(nilai) {
      if (nilai <= 0) return 1;
      const pangkat = Math.pow(10, Math.floor(Math.log10(nilai)));
      const n = nilai / pangkat;
      const bagus = n <= 1 ? 1 : (n <= 2 ? 2 : (n <= 5 ? 5 : 10));
      return bagus * pangkat;
    }

    function setTeks(id, teks) {
      const el = document.getElementById(id);
      if (el) el.textContent = teks;
    }

    function bangunDashboard() {
      const hari7 = tujuhHariTerakhir();
      const kunci7 = {};
      hari7.forEach(function (h) { kunci7[h.key] = true; });

      // --- Kartu metrik ---
      let totalStok = 0;
      PRODUCTS_DATA.forEach(function (pr) { totalStok += Number(pr.stokKg) || 0; });
      setTeks('metricStok', totalStok.toLocaleString('id-ID'));

      let baruMingguIni = 0;
      let diproses = 0;
      let pendapatan = 0;
      const perHariPesanan = {};
      const perHariKg = {};
      const perHariRp = {};
      hari7.forEach(function (h) { perHariPesanan[h.key] = 0; perHariKg[h.key] = 0; perHariRp[h.key] = 0; });
      PESANAN_DATA.forEach(function (o) {
        if (o.statusDb === 'diproses') diproses += 1;
        const tgl = o.jadwal || '';
        if (!kunci7[tgl]) return;
        baruMingguIni += 1;
        perHariPesanan[tgl] += 1;
        (o.items || []).forEach(function (it) { perHariKg[tgl] += Number(it.qty) || 0; });
        if (['dibayar', 'diproses', 'dikirim', 'diterima', 'selesai'].indexOf(o.statusDb) !== -1) {
          pendapatan += Number(o.pembayaran) || 0;
          perHariRp[tgl] += Number(o.pembayaran) || 0;
        }
      });
      setTeks('metricPesananBaru', String(baruMingguIni));
      setTeks('metricDiproses', String(diproses));
      setTeks('metricPendapatan', 'Rp ' + pendapatan.toLocaleString('id-ID'));

      // --- Panel stok: batang dari stok tiap produk ---
      const stokBars = PRODUCTS_DATA.map(function (pr) {
        const label = pr.namaAsli || pr.jenis;
        const nilai = Number(pr.stokKg) || 0;
        return { label: label, value: nilai, displayVal: nilai.toLocaleString('id-ID') };
      });
      const maksStok = batasAtasBagus(Math.max.apply(null, stokBars.map(function (b) { return b.value; }).concat([0])));
      DASHBOARD_CONFIGS['stok'] = {
        type: 'single-chart',
        title: 'Stok produk',
        subtitle: 'Total stok tersedia',
        total: totalStok.toLocaleString('id-ID') + ' kg',
        maxVal: maksStok,
        yTicks: [maksStok, Math.round(maksStok * 2 / 3), Math.round(maksStok / 3), 0],
        formatY: (val) => val === 0 ? '0' : val.toLocaleString('id-ID'),
        bars: stokBars
      };

      // --- Panel pesanan baru: jumlah per hari, 7 hari terakhir ---
      const baruBars = hari7.map(function (h) {
        const n = perHariPesanan[h.key] || 0;
        return { label: h.label, value: n, displayVal: String(n) };
      });
      const maksBaru = batasAtasBagus(Math.max.apply(null, baruBars.map(function (b) { return b.value; }).concat([0])));
      DASHBOARD_CONFIGS['pesanan-baru'] = {
        type: 'single-chart',
        title: 'Pesanan baru per hari',
        subtitle: 'Jumlah pesanan',
        total: baruMingguIni + ' pesanan',
        maxVal: maksBaru,
        yTicks: [maksBaru, Math.round(maksBaru * 2 / 3), Math.round(maksBaru / 3), 0],
        formatY: (val) => val.toString(),
        bars: baruBars
      };

      // --- Panel pesanan terbaru: 5 pesanan terakhir yang asli ---
      const petaStatus = {
        'menunggu-pembayaran': ['Menunggu Bayar', 'baru'],
        'menunggu-persetujuan': ['Menunggu Persetujuan', 'baru'],
        'diproses': ['Diproses', 'diproses'],
        'dikirim': ['Dikirim', 'diproses'],
        'diterima': ['Diterima', 'selesai'],
        'selesai': ['Selesai', 'selesai'],
        'dibatalkan': ['Dibatalkan', 'gagal']
      };
      const terbaru = PESANAN_DATA.slice(0, 5).map(function (o) {
        const st = petaStatus[o.status] || [o.status, 'baru'];
        const item = (o.items && o.items[0]) || {};
        return {
          id: '#ORD-2026-' + String(o.orderId || '').padStart(3, '0'),
          buyer: o.pembeli || 'Pembeli',
          product: item.produk || '-',
          total: 'Rp ' + (Number(o.pembayaran) || 0).toLocaleString('id-ID'),
          date: o.jadwalLabel || o.jadwal || '-',
          status: st[0],
          statusClass: st[1]
        };
      });
      DASHBOARD_CONFIGS['pesanan-proses'] = {
        type: 'table',
        title: 'Pesanan Terbaru',
        buttonText: 'Lihat Semua',
        orders: terbaru
      };

      // --- Panel pendapatan: volume (kg) & rupiah per hari ---
      const volBars = hari7.map(function (h) {
        const n = perHariKg[h.key] || 0;
        return { label: h.label, value: n, displayVal: n.toLocaleString('id-ID') };
      });
      const rpBars = hari7.map(function (h) {
        const jt = (perHariRp[h.key] || 0) / 1000000;
        return { label: h.label, value: Math.round(jt * 10) / 10, displayVal: jt.toLocaleString('id-ID', { maximumFractionDigits: 1 }) };
      });
      const maksVol = batasAtasBagus(Math.max.apply(null, volBars.map(function (b) { return b.value; }).concat([0])));
      const maksRp = batasAtasBagus(Math.max.apply(null, rpBars.map(function (b) { return b.value; }).concat([0])));
      const totalKg = volBars.reduce(function (s, b) { return s + b.value; }, 0);
      DASHBOARD_CONFIGS['pendapatan'] = {
        type: 'dual-charts',
        chartLeft: {
          title: 'Volume produk (kg)',
          subtitle: 'Pendapatan minggu ini',
          total: totalKg.toLocaleString('id-ID') + ' kg',
          maxVal: maksVol,
          yTicks: [maksVol, Math.round(maksVol * 2 / 3), Math.round(maksVol / 3), 0],
          formatY: (val) => val === 0 ? '0' : val.toLocaleString('id-ID'),
          bars: volBars
        },
        chartRight: {
          title: 'Pendapatan (Rp juta)',
          subtitle: 'Pendapatan minggu ini',
          total: 'Rp ' + (pendapatan / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' jt',
          maxVal: maksRp,
          yTicks: [maksRp, Math.round(maksRp * 2 / 3 * 10) / 10, Math.round(maksRp / 3 * 10) / 10, 0],
          formatY: (val) => val === 0 ? '0' : val.toString(),
          bars: rpBars
        }
      };

      renderPanel(DASHBOARD_CONFIGS[metricAktif]);
    }

    function renderPanel(config) {
      const container = document.getElementById('mainPanelContainer');

      if (config.type === 'single-chart') {
        container.innerHTML = createSingleChartHTML(config);
        setupChartAnimation(container, config.bars, config.maxVal);
      } else if (config.type === 'table') {
        container.innerHTML = createTableHTML(config);
      } else if (config.type === 'dual-charts') {
        container.innerHTML = createDualChartsHTML(config);
        setupChartAnimation(container.querySelector('#leftGreenChart'), config.chartLeft.bars, config.chartLeft.maxVal);
        setupChartAnimation(container.querySelector('#rightGreenChart'), config.chartRight.bars, config.chartRight.maxVal);
      }
    }

    function createSingleChartHTML(cfg) {
      const isNarrow = cfg.bars.length > 5;
      const barWidth = isNarrow ? '36px' : '52px';

      let yTicksHTML = '';
      let gridHTML = '';
      cfg.yTicks.forEach((tick, idx) => {
        const isBaseline = (idx === cfg.yTicks.length - 1);
        yTicksHTML += `<div class="y-axis-tick">${cfg.formatY(tick)}</div>`;
        gridHTML += `<div class="grid-line ${isBaseline ? 'baseline' : ''}"></div>`;
      });

      let barsHTML = '';
      let labelsHTML = '';
      cfg.bars.forEach((bar) => {
        barsHTML += `
          <div class="chart-bar-col" style="width: ${barWidth};">
            <div class="chart-bar-pillar" style="height: 0%; width: 100%;">
              <span class="chart-bar-val">${bar.displayVal}</span>
              <div class="bar-tooltip">${bar.label}: ${bar.displayVal}</div>
            </div>
          </div>
        `;
        labelsHTML += `<div class="x-axis-label" style="width: ${barWidth};">${bar.label}</div>`;
      });

      return `
        <section class="chart-panel">
          <header class="chart-panel-header">
            <div class="chart-title-wrap">
              <h2 class="chart-title">${cfg.title}</h2>
              <p class="chart-subtitle">${cfg.subtitle}</p>
            </div>
            <div class="chart-total-stat">${cfg.total}</div>
          </header>
          <div class="chart-box">
            <div class="chart-plot-area">
              <div class="chart-y-axis">${yTicksHTML}</div>
              <div class="chart-grid-lines">${gridHTML}</div>
              <div class="chart-bars-layer">${barsHTML}</div>
            </div>
            <div class="chart-x-axis">${labelsHTML}</div>
          </div>
        </section>
      `;
    }

    function createTableHTML(cfg) {
      let rowsHTML = '';
      cfg.orders.forEach(order => {
        rowsHTML += `
          <tr>
            <td class="order-code">${order.id}</td>
            <td class="order-customer">${order.buyer}</td>
            <td class="order-product">${order.product}</td>
            <td class="order-amount">${order.total}</td>
            <td class="order-date">${order.date}</td>
            <td>
              <span class="status-badge ${order.statusClass}">
                • ${order.status}
              </span>
            </td>
          </tr>
        `;
      });

      return `
        <section class="table-panel">
          <header class="table-panel-header">
            <h2 class="table-panel-title">${cfg.title}</h2>
          </header>
          <div class="table-wrap">
            <table class="orders-table">
              <thead>
                <tr>
                  <th>NO. PESANAN</th>
                  <th>PEMBELI</th>
                  <th>PRODUK</th>
                  <th>TOTAL</th>
                  <th>TANGGAL</th>
                  <th>STATUS</th>
                </tr>
              </thead>
              <tbody>
                ${rowsHTML}
              </tbody>
            </table>
          </div>
        </section>
      `;
    }

    function createDualChartsHTML(cfg) {
      function renderSingleGreenBox(chartCfg, id) {
        const barWidth = '28px';

        let yTicksHTML = '';
        let gridHTML = '';
        chartCfg.yTicks.forEach((tick, idx) => {
          const isBaseline = (idx === chartCfg.yTicks.length - 1);
          yTicksHTML += `<div class="y-axis-tick">${chartCfg.formatY(tick)}</div>`;
          gridHTML += `<div class="grid-line ${isBaseline ? 'baseline' : ''}"></div>`;
        });

        let barsHTML = '';
        let labelsHTML = '';
        chartCfg.bars.forEach((bar) => {
          barsHTML += `
            <div class="chart-bar-col" style="width: ${barWidth};">
              <div class="chart-bar-pillar green-gradient" style="height: 0%; width: 100%;">
                <span class="chart-bar-val">${bar.displayVal}</span>
                <div class="bar-tooltip">${bar.label}: ${bar.displayVal}</div>
              </div>
            </div>
          `;
          labelsHTML += `<div class="x-axis-label" style="width: ${barWidth};">${bar.label}</div>`;
        });

        return `
          <div class="green-chart-card" id="${id}">
            <header class="chart-panel-header">
              <div class="chart-title-wrap">
                <h2 class="chart-title">${chartCfg.title}</h2>
                <p class="chart-subtitle">${chartCfg.subtitle}</p>
              </div>
              <div class="chart-total-stat">${chartCfg.total}</div>
            </header>
            <div class="chart-box">
              <div class="chart-plot-area" style="height: 200px;">
                <div class="chart-y-axis" style="width: 44px;">${yTicksHTML}</div>
                <div class="chart-grid-lines" style="left: 44px;">${gridHTML}</div>
                <div class="chart-bars-layer" style="left: 44px; padding: 0 16px;">${barsHTML}</div>
              </div>
              <div class="chart-x-axis" style="margin-left: 44px; padding: 10px 16px 0;">${labelsHTML}</div>
            </div>
          </div>
        `;
      }

      return `
        <div class="dual-charts-grid">
          ${renderSingleGreenBox(cfg.chartLeft, 'leftGreenChart')}
          ${renderSingleGreenBox(cfg.chartRight, 'rightGreenChart')}
        </div>
      `;
    }

    function setupChartAnimation(rootEl, barsData, maxVal) {
      if (!rootEl) return;
      const pillars = rootEl.querySelectorAll('.chart-bar-pillar');
      setTimeout(() => {
        pillars.forEach((pillar, idx) => {
          if (barsData[idx]) {
            const percent = Math.min(100, Math.max(3, (barsData[idx].value / maxVal) * 100));
            pillar.style.height = `${percent}%`;
          }
        });
      }, 40);
    }

    /* --------------------------------------------------------------------------
       E. MANAJEMEN PRODUK TABLE (RENDER, EDIT, HAPUS)
       -------------------------------------------------------------------------- */
    function renderProductsTable() {
      const tbody = document.getElementById('productsTableBody');
      const countInfo = document.getElementById('productCountInfo');
      if (!tbody) return;
      tbody.innerHTML = '';

      PRODUCTS_DATA.forEach((prod, index) => {
        const gradeClass = prod.gradeKey === 'A' ? 'grade-a' : (prod.gradeKey === 'B' ? 'grade-b' : 'grade-c');
        const gradeCell = prod.gradeKey
          ? `<span class="grade-badge ${gradeClass}">• Grade ${prod.gradeKey}</span>`
          : '—';
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td><strong>${prod.namaAsli || prod.jenis}</strong></td>
          <td>
            ${gradeCell}
          </td>
          <td>${prod.harga}</td>
          <td>${prod.stok}</td>
          <td>${prod.minOrder}</td>
          <td>${prod.satuan}</td>
          <td>
            <button class="btn-action-edit" onclick="openEditProductModal(${index})">Edit</button>
            <button class="btn-action-delete" onclick="handleDeleteProduct(${index})">Hapus</button>
          </td>
        `;
        tbody.appendChild(tr);
      });

      if (countInfo) {
        countInfo.textContent = `Menampilkan 1-${PRODUCTS_DATA.length} dari ${PRODUCTS_DATA.length} produk`;
      }

      syncFillScroll();
    }

    let hapusProdukIndex = null;

    function handleDeleteProduct(index) {
      const item = PRODUCTS_DATA[index];
      if (!item || !item.id) { showToast('Produk ini belum tersimpan di database'); return; }
      const labelHapus = item.gradeKey ? (item.jenis + ' (Grade ' + item.gradeKey + ')') : (item.namaAsli || item.jenis);
      hapusProdukIndex = index;
      document.getElementById('hapusModalLabel').textContent = 'Produk "' + labelHapus + '" akan dihapus.';
      document.getElementById('hapusModalOverlay').classList.add('show');
    }

    function tutupModalHapus() {
      document.getElementById('hapusModalOverlay').classList.remove('show');
      hapusProdukIndex = null;
    }

    function konfirmasiHapusYa() {
      const index = hapusProdukIndex;
      tutupModalHapus();
      if (index === null || index === undefined) { return; }
      const item = PRODUCTS_DATA[index];
      if (!item || !item.id) { return; }
      fetch('../../api/produk/hapus.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ produk_id: item.id })
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok) { showToast('Gagal menghapus: ' + (res.error || 'tidak diketahui')); return; }
          muatProdukPerusahaan();
          showToast('Produk berhasil dihapus');
        })
        .catch(function () { showToast('Gagal menghapus produk. Pastikan sudah login sebagai perusahaan.'); });
    }

    /* --------------------------------------------------------------------------
       F. POPUP MODAL (TAMBAH & EDIT PRODUK - FIGMA EXACT, HANYA SATUAN KG)
       -------------------------------------------------------------------------- */
    const modalOverlay = document.getElementById('productModalOverlay');
    const modalTitle = document.getElementById('modalTitle');
    const modalSubtitle = document.getElementById('modalSubtitle');
    const btnModalSubmit = document.getElementById('btnModalSubmit');
    const editIndexInput = document.getElementById('editProductIndex');

    const inputJenis = document.getElementById('inputJenisProduk');
    const inputGrade = document.getElementById('inputGrade');
    const inputHarga = document.getElementById('inputHarga');
    const inputStok = document.getElementById('inputStok');
    const inputMinOrder = document.getElementById('inputMinOrder');
    const inputSatuan = document.getElementById('inputSatuan');

    // Dynamic Grade Options: Telur Ayam Kampung & Telur Omega only have Grade A
    // Setiap jenis produk punya grade A, B, dan C — bukan hanya A.
    function updateGradeOptions(selectedGrade = 'A') {
      inputGrade.innerHTML = '';

      ['A', 'B', 'C'].forEach(g => {
        const opt = document.createElement('option');
        opt.value = g;
        opt.textContent = g;
        inputGrade.appendChild(opt);
      });
      if (['A', 'B', 'C'].includes(selectedGrade)) {
        inputGrade.value = selectedGrade;
      } else {
        inputGrade.value = 'A';
      }
    }

    // Listen to Jenis Produk changes to adjust Grade options
    // Jenis yang memakai grade hanya produk telur; jenis lain bebas
    // (Beras, Gula Pasir, dst.) dan tidak memakai grade.
    const JENIS_TELUR = ['Telur Ayam Ras', 'Telur Ayam Kampung', 'Telur Omega'];
    const JENIS_TETAP = JENIS_TELUR.concat(['Beras', 'Gula Pasir', 'Minyak Goreng', 'Tepung Terigu', 'Garam', 'Kopi', 'Teh']);

    // Nonaktifkan pilihan grade untuk jenis non-telur, dan tampilkan isian
    // "Nama Jenis Produk" bila Jenis Produk = Lainnya.
    function sesuaikanGradeDenganJenis() {
      const isTelur = JENIS_TELUR.indexOf(inputJenis.value) !== -1;
      inputGrade.disabled = !isTelur;
      const rowLain = document.getElementById('rowJenisLain');
      if (rowLain) rowLain.style.display = inputJenis.value === 'Lainnya' ? '' : 'none';
    }

    inputJenis.addEventListener('change', () => {
      sesuaikanGradeDenganJenis();
      updateGradeOptions(inputGrade.value);
    });

    // Open Modal: Tambah Produk Baru
    function openAddProductModal() {
      modalTitle.textContent = 'Tambah Produk Baru';
      modalSubtitle.textContent = 'Lengkapi detail produk yang akan Anda jual.';
      btnModalSubmit.textContent = 'Simpan Produk';
      editIndexInput.value = '-1';

      // Reset form: kolom isian dikosongkan supaya tidak ada angka karangan
      // yang ikut tersimpan (placeholder di HTML hanya contoh format).
      // Jenis/grade tetap pada pilihan pertama karena itu pilihan select,
      // bukan isian angka; satuan selalu KG.
      inputJenis.value = 'Telur Ayam Ras';
      updateGradeOptions('A');
      sesuaikanGradeDenganJenis();
      const inputLainBaru = document.getElementById('inputJenisLain');
      if (inputLainBaru) inputLainBaru.value = '';
      inputHarga.value = '';
      inputStok.value = '';
      inputMinOrder.value = '';
      inputSatuan.value = 'KG';

      modalOverlay.classList.add('show');
    }

    // Open Modal: Edit Produk
    function openEditProductModal(index) {
      const prod = PRODUCTS_DATA[index];
      if (!prod) return;

      modalTitle.textContent = 'Edit Produk';
      modalSubtitle.textContent = 'Perbarui detail produk Anda.';
      btnModalSubmit.textContent = 'Simpan Perubahan';
      editIndexInput.value = index;

      // Jenis yang tidak ada di daftar pilihan tetap dibuka lewat "Lainnya"
      // dengan nama aslinya di isian nama jenis.
      if (JENIS_TETAP.indexOf(prod.jenis) !== -1) {
        inputJenis.value = prod.jenis;
      } else {
        inputJenis.value = 'Lainnya';
        const inputLainEdit = document.getElementById('inputJenisLain');
        if (inputLainEdit) inputLainEdit.value = prod.namaAsli || prod.jenis;
      }
      updateGradeOptions(prod.gradeKey);
      sesuaikanGradeDenganJenis();
      inputHarga.value = prod.harga;
      inputStok.value = prod.stok;
      // Minimal order tidak tersimpan di database: jangan isi '-' ke
      // dalam input, biarkan kosong.
      inputMinOrder.value = (prod.minOrder && prod.minOrder !== '—') ? prod.minOrder : '';
      inputSatuan.value = 'KG';

      modalOverlay.classList.add('show');
    }

    // Close Modal
    function closeProductModal() {
      modalOverlay.classList.remove('show');
    }

    function handleBackdropClick(e) {
      if (e.target === modalOverlay) {
        closeProductModal();
      }
    }

    // Handle Form Submit (Add or Update)
    function handleProductFormSubmit(e) {
      e.preventDefault();
      const index = parseInt(editIndexInput.value, 10);
      const gradeSelected = inputGrade.value;

      const jenisDipilih = inputJenis.value;
      const isTelur = JENIS_TELUR.indexOf(jenisDipilih) !== -1;
      const jenisLain = ((document.getElementById('inputJenisLain') || {}).value || '').trim();
      // Nama jenis: telur pakai pilihan; "Lainnya" pakai isian bebas;
      // pilihan tetap non-telur (Beras, Gula, dst.) pakai namanya sendiri.
      const jenisProduk = isTelur ? jenisDipilih : (jenisDipilih === 'Lainnya' ? jenisLain : jenisDipilih);
      if (!jenisProduk) { showToast('Isi dulu nama jenis produknya.'); return; }

      const productPayload = {
        jenis: jenisProduk,
        grade: isTelur ? ('Grade ' + gradeSelected) : '—',
        gradeKey: isTelur ? gradeSelected : '',
        harga: inputHarga.value,
        stok: inputStok.value,
        minOrder: inputMinOrder.value,
        satuan: 'KG'
      };

      // Nama produk: skema telur seperti semula (Ras selalu pakai grade;
      // Kampung/Omega tanpa grade untuk A, pakai grade untuk B/C);
      // produk non-telur memakai nama jenisnya apa adanya.
      var namaProduk;
      if (jenisDipilih === 'Telur Ayam Ras') {
        namaProduk = 'Telur Ayam Grade ' + gradeSelected;
      } else if (!isTelur) {
        namaProduk = jenisProduk;
      } else if (gradeSelected === 'A') {
        namaProduk = jenisProduk;
      } else {
        namaProduk = jenisProduk + ' Grade ' + gradeSelected;
      }
      var produkId = (index >= 0 && index < PRODUCTS_DATA.length && PRODUCTS_DATA[index].id) ? PRODUCTS_DATA[index].id : 0;
      // Edit: pertahankan deskripsi lama dari database (modal tidak punya
      // kolom deskripsi) supaya edit tidak menghapusnya jadi kosong.
      var deskripsiLama = (produkId && PRODUCTS_DATA[index] && PRODUCTS_DATA[index].deskripsi) ? PRODUCTS_DATA[index].deskripsi : '';
      var hargaNum = parseInt(String(productPayload.harga).replace(/[^0-9]/g, ''), 10) || 0;
      // Stok tampil format Indonesia ("1.200 kg"): hapus titik pemisah ribuan
      // DULU sebelum parseFloat — kalau tidak, "1.200" terbaca 1,2 kg.
      var stokNum = parseFloat(String(productPayload.stok).replace(/\./g, '').replace(',', '.').replace(/[^0-9.]/g, '')) || 0;
      // Foto produk (opsional): bila dipilih, unggah dulu, lalu simpan
      // produk dengan nama file-nya; bila tidak dipilih, pertahankan
      // foto lama (mode edit) atau biarkan kosong (produk baru).
      var gambarLama = (produkId && PRODUCTS_DATA[index] && PRODUCTS_DATA[index].gambar) ? PRODUCTS_DATA[index].gambar : '';
      var inputFoto = document.getElementById('inputFotoProduk');
      var fileFoto = inputFoto && inputFoto.files && inputFoto.files[0] ? inputFoto.files[0] : null;
      function kirimSimpan(gambarBaru) {
        fetch('../../api/produk/simpan.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            id: produkId,
            nama: namaProduk,
            deskripsi: deskripsiLama,
            harga_per_kg: hargaNum,
            stok_kg: stokNum,
            satuan: 'kg',
            gambar: gambarBaru || gambarLama
          })
        })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            if (!res.ok) { showToast('Gagal menyimpan: ' + (res.error || 'tidak diketahui')); return; }
            showToast(produkId ? 'Detail produk berhasil diperbarui' : 'Produk baru berhasil ditambahkan');
            muatProdukPerusahaan();
          })
          .catch(function () { showToast('Gagal menyimpan produk. Pastikan sudah login sebagai perusahaan.'); });
      }
      if (fileFoto) {
        var dataFoto = new FormData();
        dataFoto.append('foto', fileFoto);
        fetch('../../api/produk/upload_foto.php', { method: 'POST', body: dataFoto })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            if (!res.ok) { showToast('Gagal mengunggah foto: ' + (res.error || 'tidak diketahui')); return; }
            kirimSimpan(res.data.foto || '');
          })
          .catch(function () { showToast('Gagal mengunggah foto produk.'); });
      } else {
        kirimSimpan('');
      }

      closeProductModal();
    }

    // Show Toast Notification
    function showToast(message) {
      const toast = document.getElementById('toastNotification');
      const toastMsg = document.getElementById('toastMessage');
      toastMsg.textContent = message;
      toast.classList.add('show');
      setTimeout(() => {
        toast.classList.remove('show');
      }, 3000);
    }

    /* --------------------------------------------------------------------------
       F2. PROFIL AKUN LOGIC
       -------------------------------------------------------------------------- */
    // Profil dari database (api/auth/me.php): nama, email, telepon, kota,
    // alamat, bank, nomor rekening, dan atas nama tersimpan di tabel
    // perusahaan (skema v2) dan dimuat di sini.
    const PROFILE_FIELD_IDS = [
      'profileNamaUsaha',
      'profileEmail',
      'profileTelepon',
      'profileKota',
      'profileAlamat',
      'profileProvinsi',
      'profileBank',
      'profileNoRek',
      'profileAtasNama'
    ];

    // Nilai profil yang tersimpan (dipakai saat tombol Batal ditekan)
    let profileSaved = {};
    PROFILE_FIELD_IDS.forEach(function (id) {
      const el = document.getElementById(id);
      profileSaved[id] = el ? el.value : '';
    });

    // Nama perusahaan tampil di beberapa tempat: kartu ringkasan profil,
    // menu pengguna, dan nama penjual di invoice.
    function terapkanNamaPerusahaan(nama) {
      const dropdownNama = document.querySelector('.dropdown-user-name');
      if (dropdownNama) dropdownNama.textContent = nama;
      document.querySelectorAll('.inv-brand-name, .inv-sign-name').forEach(function (el) {
        el.textContent = nama;
      });
      const penjualInvoice = document.querySelectorAll('.inv-party-name');
      // Penjual adalah kotak pihak kedua di modal invoice.
      if (penjualInvoice.length > 1) penjualInvoice[1].textContent = nama;
    }

    function muatProfilPerusahaan() {
      return fetch('../../api/auth/me.php')
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok || !res.data) {
            if (res && res.error) showToast('Gagal memuat profil: ' + res.error);
            return;
          }
          const nama = res.data.nama || '';
          const email = res.data.email || '';
          const isi = function (id, nilai) {
            const el = document.getElementById(id);
            if (el) el.value = nilai;
            profileSaved[id] = nilai;
          };
          isi('profileNamaUsaha', nama);
          isi('profileEmail', email);
          isi('profileTelepon', res.data.telepon || '');
          isi('profileKota', res.data.kota || '');
          isi('profileAlamat', res.data.alamat || '');
          isi('profileProvinsi', res.data.provinsi || '');
          isi('profileBank', res.data.nama_bank || '');
          isi('profileNoRek', res.data.no_rekening || '');
          isi('profileAtasNama', res.data.atas_nama || nama);
          terapkanRekening(res.data.nama_bank || '', res.data.no_rekening || '', res.data.atas_nama || nama);
          applyProfileSummary();
          terapkanNamaPerusahaan(nama);
        })
        .catch(function () { /* biarkan form kosong kalau API gagal dimuat */ });
    }
    muatProfilPerusahaan();

    // Rekening tujuan pencairan: tampil di kotak rekening + baris tinjauan.
    function terapkanRekening(bank, noRek, atasNama) {
      const namaBankEl = document.querySelector('.bank-account-box .bank-name');
      if (namaBankEl) namaBankEl.textContent = (bank && noRek) ? (bank + ' · ' + noRek) : (bank || noRek || '—');
      const pemilikEl = document.querySelector('.bank-account-box .bank-owner');
      if (pemilikEl) pemilikEl.textContent = atasNama || '—';
      const tinjauEl = document.getElementById('pencairanReviewRekening');
      if (tinjauEl) tinjauEl.textContent = (bank && noRek) ? (bank + ' · ' + noRek + (atasNama ? ' (' + atasNama + ')' : '')) : '—';
    }

    function resetProfileForm() {
      PROFILE_FIELD_IDS.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = profileSaved[id] || '';
      });
      const nibName = document.getElementById('profileNibName');
      const npwpName = document.getElementById('profileNpwpName');
      if (nibName) nibName.textContent = 'File NIB';
      if (npwpName) npwpName.textContent = 'File NPWP';
      applyProfileSummary();
      showToast('Perubahan dibatalkan');
    }

    function applyProfileSummary() {
      const summaryName = document.querySelector('.profile-summary-name');
      const summaryEmail = document.querySelector('.profile-summary-email');
      if (summaryName) summaryName.textContent = profileSaved.profileNamaUsaha || '-';
      if (summaryEmail) summaryEmail.textContent = profileSaved.profileEmail || '-';
    }

    function simpanProfile() {
      const namaEl = document.getElementById('profileNamaUsaha');
      const emailEl = document.getElementById('profileEmail');

      if (namaEl && !namaEl.value.trim()) {
        namaEl.focus();
        showToast('Nama usaha wajib diisi');
        return;
      }

      if (emailEl && !emailEl.value.trim()) {
        emailEl.focus();
        showToast('Email wajib diisi');
        return;
      }

      // Semua kolom profil tersimpan lewat api/auth/update.php
      // (nama, email, telepon, kota, alamat, provinsi, bank, nomor rekening, atas nama).
      const ambil = function (id) {
        const el = document.getElementById(id);
        return el ? el.value.trim() : '';
      };
      fetch('../../api/auth/update.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          nama: namaEl.value.trim(),
          email: emailEl.value.trim(),
          telepon: ambil('profileTelepon'),
          kota: ambil('profileKota'),
          alamat: ambil('profileAlamat'),
          provinsi: ambil('profileProvinsi'),
          nama_bank: ambil('profileBank'),
          no_rekening: ambil('profileNoRek'),
          atas_nama: ambil('profileAtasNama')
        })
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok) {
            showToast(res.error || 'Gagal menyimpan profil');
            return;
          }
          profileSaved.profileNamaUsaha = res.data.nama;
          profileSaved.profileEmail = res.data.email;
          profileSaved.profileAtasNama = namaEl.value.trim();
          const atasNamaEl = document.getElementById('profileAtasNama');
          if (atasNamaEl) atasNamaEl.value = profileSaved.profileAtasNama;
          PROFILE_FIELD_IDS.forEach(function (id) {
            const el = document.getElementById(id);
            if (el) profileSaved[id] = el.value;
          });
          terapkanRekening(ambil('profileBank'), ambil('profileNoRek'), ambil('profileAtasNama'));

          applyProfileSummary();
          terapkanNamaPerusahaan(res.data.nama);
          showToast('Perubahan profil berhasil disimpan');

          // Kembali otomatis ke Dashboard setelah perubahan tersimpan
          setTimeout(() => {
            switchMainView('dashboard');
          }, 800);
        })
        .catch(function () { showToast('Gagal menyimpan profil'); });
    }

    /* --------------------------------------------------------------------------
       F3. DISPUTE LOGIC
       -------------------------------------------------------------------------- */
    let DISPUTE_DATA = [];

    function muatDisputePerusahaan() {
      return fetch('../../api/dispute/list.php')
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok || !res.data || !res.data.dispute) return;
          DISPUTE_DATA = res.data.dispute.map(function (d) {
            let keputusan = 'ditinjau';
            let label = 'Diajukan';
            if (d.status === 'diproses') { keputusan = 'ditinjau'; label = 'Diproses'; }
            else if (d.status === 'selesai' && d.putusan === 'uang_kembali') { keputusan = 'disetujui'; label = 'Disetujui'; }
            else if (d.status === 'selesai') { keputusan = 'ditolak'; label = 'Ditolak'; }
            const tgl = (d.created_at || '').slice(0, 10);
            return {
              id: '#DSP-' + String(d.id).padStart(4, '0'),
              disputeId: d.id,
              order: '#ORD-2026-' + String(d.order_id).padStart(3, '0'),
              orderId: d.order_id,
              tanggal: tgl ? new Date(tgl + 'T00:00:00').toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) : '-',
              pembeli: d.nama_buyer || 'Pembeli',
              pembeliDetail: d.nama_buyer || 'Pembeli',
              perusahaan: d.nama_perusahaan || '—',
              kategori: d.judul || '-',
              bukti: '—',
              keputusan: keputusan,
              keputusanLabel: label,
              status: d.status,
              putusan: d.putusan,
              judul: d.judul,
              nama_produk: d.nama_produk,
              total_bayar: d.total_bayar,
              jumlah_kg: d.jumlah_kg
            };
          });
          renderDisputeTable();
        })
        .catch(function () { /* biarkan tabel kosong kalau API gagal dimuat */ });
    }

    let disputeFilter = 'semua';
    let disputeAktifId = null;

    function disputeSesuaiFilter() {
      return DISPUTE_DATA.filter(item => disputeFilter === 'semua' || item.status === disputeFilter);
    }

    function renderDisputeTable() {
      const tbody = document.getElementById('disputeTableBody');
      if (!tbody) return;

      const data = disputeSesuaiFilter();
      const countEl = document.getElementById('disputeCountInfo');

      if (!data.length) {
        tbody.innerHTML = `
          <tr>
            <td class="dispute-empty" colspan="7">Belum ada dispute pada status ini.</td>
          </tr>
        `;
        if (countEl) countEl.textContent = 'Menampilkan 0 dari 0 retur';
        syncFillScroll();
        return;
      }

      tbody.innerHTML = data.map(item => `
        <tr>
          <td class="dispute-ret-id">${item.id}</td>
          <td>${item.tanggal}</td>
          <td>${item.pembeliDetail}</td>
          <td>${item.kategori}</td>
          <td>${item.bukti}</td>
          <td>
            <span class="dispute-badge ${item.keputusan === 'ditinjau' ? 'pending' : item.keputusan}">
              <span class="status-dot"></span>${item.keputusanLabel}
            </span>
          </td>
          <td><button class="btn-dispute-detail" type="button" onclick="openDisputeDetail('${item.id}')">Detail</button></td>
        </tr>
      `).join('');

      if (countEl) {
        countEl.textContent = `Menampilkan 1–${data.length} dari ${data.length} retur`;
      }

      syncFillScroll();
    }

    function filterDispute(status, btn) {
      disputeFilter = status;
      document.querySelectorAll('.dispute-tab').forEach(tab => tab.classList.remove('active'));
      if (btn) btn.classList.add('active');
      renderDisputeTable();
    }

    function showDisputeList(event) {
      if (event) event.preventDefault();

      const list = document.getElementById('disputeListView');
      const detail = document.getElementById('disputeDetailView');
      if (list) list.style.display = 'flex';
      if (detail) detail.style.display = 'none';

      if (window.location.hash !== '#dispute') {
        window.location.hash = 'dispute';
      }

      const pageTitle = document.getElementById('pageTitle');
      if (pageTitle) pageTitle.textContent = 'Dispute';

      const scroller = document.querySelector('.dispute-scroll');
      if (scroller) scroller.scrollTop = 0;
    }

    function escapeHtmlDispute(nilai) {
      return String(nilai == null ? '' : nilai).replace(/[&<>"']/g, function (ch) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch];
      });
    }

    function formatTanggalDispute(iso) {
      if (!iso) return '—';
      const d = new Date(String(iso).replace(' ', 'T'));
      if (isNaN(d.getTime())) return String(iso).slice(0, 10);
      return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
    }

    function bukaThreadDispute(item, detail, pesanList) {
      const list = document.getElementById('disputeListView');
      const detailView = document.getElementById('disputeDetailView');
      if (list) list.style.display = 'none';
      if (detailView) detailView.style.display = 'flex';

      const setText = (elId, value) => {
        const el = document.getElementById(elId);
        if (el) el.textContent = value;
      };

      const esc = detail.escrow || null;
      const danaDitahan = esc ? Math.max(0, (Number(esc.jumlah_ditahan) || 0) - (Number(esc.dp_cair) || 0) - (Number(esc.sisa_cair) || 0)) : 0;

      setText('disputeDetailTitle', 'Dispute ' + item.id);
      setText('disputeDetailBadgeText', item.keputusanLabel);
      setText('disputeBreadcrumbOrder', item.order);
      setText('disputeSummaryBuyer', detail.nama_buyer || '—');
      setText('disputeSummaryCompany', detail.nama_perusahaan || '—');
      setText('disputeSummaryValue', formatRupiah(detail.total_bayar || 0));
      setText('disputeSummaryFrozen', formatRupiah(danaDitahan));
      setText('disputeDetailJenis', detail.judul || '—');
      setText('disputeDetailDiajukan', formatTanggalDispute(detail.created_at));
      setText('disputeDetailBatas', '—');
      setText('disputeFundValue', formatRupiah(danaDitahan));

      const badge = document.getElementById('disputeDetailBadge');
      if (badge) {
        badge.className = 'dispute-status-badge' + (item.keputusan === 'ditinjau' ? '' : ' ' + item.keputusan);
      }

      // Alur asli dispute: Dibuka -> Diproses -> Diputuskan
      const langkah = ['Dibuka', 'Diproses', 'Diputuskan'];
      let stepDone = 0;
      let stepCurrent = 0;
      if (detail.status === 'diproses') { stepDone = 1; stepCurrent = 1; }
      else if (detail.status === 'selesai') { stepDone = 3; stepCurrent = -1; }
      const steps = document.getElementById('disputeSteps');
      if (steps) {
        steps.innerHTML = langkah.map((label, index) => {
          let cls = 'dispute-step';
          if (index < stepDone) cls += ' done';
          if (index === stepCurrent) cls += ' current';
          return `<li class="${cls}"><span class="dispute-step-dot"></span>${label}</li>`;
        }).join('');
      }

      // Diskusi: pesan pembuka (deskripsi pembeli) + balasan dari API
      const peran = { 'pembeli': ['buyer', 'Buyer'], 'perusahaan': ['seller', 'Perusahaan'], 'admin': ['admin', 'Admin'] };
      function artikelPesan(nama, role, waktu, teks, lampiran) {
        const p = peran[role] || ['buyer', 'Buyer'];
        const inisial = (nama || '?').trim().charAt(0).toUpperCase();
        return `
          <article class="dispute-message">
            <div class="message-avatar avatar-${p[0]}">${escapeHtmlDispute(inisial)}</div>
            <div class="message-body">
              <div class="message-head">
                <span class="message-name">${escapeHtmlDispute(nama)}</span>
                <span class="message-role role-${p[0]}">${p[1]}</span>
                <span class="message-time">${escapeHtmlDispute(waktu)}</span>
              </div>
              <p class="message-text">${escapeHtmlDispute(teks)}</p>
              ${lampiran ? `
                <div class="message-attachments">
                  <span>Lampiran:</span>
                  <span class="attachment-chip">${escapeHtmlDispute(lampiran)}</span>
                </div>
              ` : ''}
            </div>
          </article>
        `;
      }
      const thread = document.getElementById('disputeThread');
      if (thread) {
        let html = artikelPesan(detail.nama_buyer || 'Pembeli', 'pembeli', formatTanggalDispute(detail.created_at), detail.deskripsi || '', detail.bukti_foto || '');
        (pesanList || []).forEach(function (ps) {
          html += artikelPesan(ps.nama || '', ps.role || 'pembeli', formatTanggalDispute(ps.created_at), ps.pesan || '', '');
        });
        thread.innerHTML = html;
      }

      const composerInput = document.getElementById('disputeCommentInput');
      if (composerInput) composerInput.value = '';

      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function openDisputeDetail(id) {
      const item = DISPUTE_DATA.find(row => row.id === id);
      if (!item) return;
      disputeAktifId = id;
      Promise.all([
        fetch('../../api/dispute/detail.php?id=' + encodeURIComponent(item.disputeId)).then(function (r) { return r.json(); }),
        fetch('../../api/dispute/pesan.php?dispute_id=' + encodeURIComponent(item.disputeId)).then(function (r) { return r.json(); })
      ]).then(function (hasil) {
        const detailRes = hasil[0];
        const pesanRes = hasil[1];
        if (!detailRes.ok || !detailRes.data) {
          showToast('Gagal memuat dispute: ' + (detailRes.error || 'tidak diketahui'));
          return;
        }
        const pesanList = (pesanRes.ok && pesanRes.data && pesanRes.data.pesan) ? pesanRes.data.pesan : [];
        bukaThreadDispute(item, detailRes.data, pesanList);
      }).catch(function () { showToast('Gagal memuat dispute.'); });
    }


    function kirimKomentarDispute(event) {
      if (event) event.preventDefault();

      const input = document.getElementById('disputeCommentInput');
      const text = input ? input.value.trim() : '';

      if (!text) {
        showToast('Komentar tidak boleh kosong');
        if (input) input.focus();
        return;
      }

      const aktif = DISPUTE_DATA.find(item => item.id === disputeAktifId);
      if (!aktif) return;

      fetch('../../api/dispute/pesan.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ dispute_id: aktif.disputeId, pesan: text })
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok) {
            showToast('Gagal mengirim: ' + (res.error || 'tidak diketahui'));
            return;
          }
          if (input) input.value = '';
          showToast('Komentar berhasil dikirim');
          openDisputeDetail(disputeAktifId);
        })
        .catch(function () { showToast('Gagal mengirim komentar.'); });
    }

    /* --------------------------------------------------------------------------
       F3B. PESANAN LOGIC
       -------------------------------------------------------------------------- */
    const PESANAN_STATUS = {
      'menunggu-konfirmasi': { label: 'Menunggu Konfirmasi', cls: 'menunggu-pembayaran' },
      'menunggu-persetujuan': { label: 'Menunggu Persetujuan', cls: 'menunggu-persetujuan' },
      'menunggu-pembayaran': { label: 'Menunggu Pembayaran', cls: 'menunggu-pembayaran' },
      'diproses': { label: 'Diproses', cls: 'menunggu-pembayaran' },
      'diterima': { label: 'Diterima', cls: 'dikirim' },
      'dikirim': { label: 'Dikirim', cls: 'dikirim' },
      'selesai': { label: 'Selesai', cls: 'selesai' },
      'dibatalkan': { label: 'Dibatalkan', cls: 'dibatalkan' }
    };

    // Pesanan dari database (API order/list) — order yang sama yang dibuat
    // pembeli, dilihat dari sisi perusahaan. Status database dipetakan ke
    // status halaman ini: menunggu_konfirmasi -> menunggu-konfirmasi (perlu
    // dikonfirmasi dulu), menunggu_bayar -> menunggu-pembayaran,
    // dibayar -> menunggu-persetujuan (perlu diproses), diproses -> diproses,
    // dikirim -> dikirim, diterima -> diterima, selesai -> selesai.
    let PESANAN_DATA = [];
    let PENCARIAN_ROWS = [];
    function muatPesananPerusahaan() {
      return fetch('../../api/order/list.php')
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok || !res.data || !res.data.orders) return;
          var petaStatus = {
            'menunggu_konfirmasi': 'menunggu-konfirmasi',
            'menunggu_bayar': 'menunggu-pembayaran',
            'dibayar': 'menunggu-persetujuan',
            'diproses': 'diproses',
            'dikirim': 'dikirim',
            'diterima': 'diterima',
            'selesai': 'selesai',
            'dibatalkan': 'dibatalkan'
          };
          PESANAN_DATA = res.data.orders.map(function (o) {
            var tgl = (o.created_at || '').slice(0, 10);
            return {
              id: '#' + o.id,
              orderId: o.id,
              pembeli: o.nama_buyer || 'Pembeli',
              jadwal: tgl,
              jadwalLabel: tgl ? formatTanggalPesanan(tgl) : '-',
              status: petaStatus[o.status] || o.status,
              statusDb: o.status,
              catatan: 'Total bayar Rp ' + Number(o.total_bayar).toLocaleString('id-ID'),
              pembayaran: o.total_bayar,
              // Data escrow dari api/order/list.php (dihitung dari pencairan tahap 1/2).
              // Dipakai hitungSaldoEscrow() untuk saldo pencairan.
              escrow: (o.jumlah_ditahan != null) ? {
                jumlah_ditahan: Number(o.jumlah_ditahan) || 0,
                dp_cair: Number(o.dp_cair) || 0,
                sisa_cair: Number(o.sisa_cair) || 0,
                dp_pending: (o.dp_pending != null) ? Number(o.dp_pending) : null,
                sisa_pending: (o.sisa_pending != null) ? Number(o.sisa_pending) : null,
                sudah_cair: Number(o.sudah_cair) || 0,
                status: o.escrow_status || null
              } : null,
              items: [{ produk: o.nama_produk, qty: o.jumlah_kg, harga: o.harga_satuan }]
            };
          });
          renderPesananTable();
          bangunDashboard();
          bangunRiwayatDariPesanan();
          hitungSaldoEscrow();
          PENCARIAN_ROWS = res.data.pencairan || [];
          renderRiwayatPencairan();
        })
        .catch(function () { /* biarkan tabel kosong kalau API gagal dimuat */ });
    }
    muatPesananPerusahaan();

    let pesananFilter = 'semua';
    let pesananMode = 'list';
    let pesananAktifId = null;

    function escapeHtmlPesanan(nilai) {
      return String(nilai == null ? '' : nilai).replace(/[&<>"']/g, function (ch) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch];
      });
    }

    function pesananTotal(order) {
      return order.items.reduce(function (sum, item) {
        return sum + (Number(item.qty) || 0) * (Number(item.harga) || 0);
      }, 0);
    }

    function pesananJumlah(order) {
      return order.items.reduce(function (sum, item) {
        return sum + (Number(item.qty) || 0);
      }, 0);
    }

    function formatTanggalPesanan(iso) {
      if (!iso) return '-';
      const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
      const tanggal = new Date(iso + 'T00:00:00');
      if (isNaN(tanggal.getTime())) return iso;
      return tanggal.getDate() + ' ' + bulan[tanggal.getMonth()] + ' ' + tanggal.getFullYear();
    }

    function ringkasProdukPesanan(order) {
      return order.items.map(function (item) { return item.produk; }).join(', ');
    }

    function hargaSatuanPesanan(order) {
      if (order.items.length === 1) return formatRupiah(order.items[0].harga);
      return '—';
    }

    function pesananSesuaiFilter() {
      const input = document.getElementById('pesananSearchInput');
      const kataKunci = input ? input.value.toLowerCase().trim() : '';

      return PESANAN_DATA.filter(function (order) {
        const cocokStatus = pesananFilter === 'semua' || order.status === pesananFilter;
        const cocokCari = !kataKunci ||
          order.id.toLowerCase().includes(kataKunci) ||
          order.pembeli.toLowerCase().includes(kataKunci);
        return cocokStatus && cocokCari;
      });
    }

    function renderPesananTable() {
      const tbody = document.getElementById('pesananTableBody');
      if (!tbody) return;

      const data = pesananSesuaiFilter();
      const countEl = document.getElementById('pesananCountInfo');

      if (!data.length) {
        tbody.innerHTML = '<tr><td class="pesanan-empty" colspan="8">Belum ada pesanan pada status ini.</td></tr>';
        if (countEl) countEl.textContent = 'Menampilkan 0 dari 0 pesanan';
        syncFillScroll();
        return;
      }

      tbody.innerHTML = data.map(function (order) {
        const status = PESANAN_STATUS[order.status] || { label: order.status, cls: '' };
        const aksi = order.status === 'menunggu-konfirmasi'
          ? '<button class="btn-pesanan-tolak" type="button" onclick="aksiPesanan(\'' + order.id + '\', \'tolak\')">Tolak</button>' +
            '<button class="btn-pesanan-setujui" type="button" onclick="aksiPesanan(\'' + order.id + '\', \'konfirmasi\')">Konfirmasi</button>'
          : (order.status === 'menunggu-persetujuan'
          ? '<button class="btn-pesanan-tolak" type="button" onclick="aksiPesanan(\'' + order.id + '\', \'tolak\')">Tolak</button>' +
            '<button class="btn-pesanan-setujui" type="button" onclick="aksiPesanan(\'' + order.id + '\', \'setujui\')">Setujui</button>'
          : (order.status === 'diproses'
            ? '<button class="btn-pesanan-setujui" type="button" onclick="aksiPesanan(\'' + order.id + '\', \'kirim\')">Kirim</button>'
            : '<button class="btn-pesanan-detail" type="button" onclick="aksiPesanan(\'' + order.id + '\', \'detail\')">Detail</button>'));

        return '<tr>' +
          '<td class="pesanan-id">' + escapeHtmlPesanan(order.id) + '</td>' +
          '<td>' + escapeHtmlPesanan(order.pembeli) + '</td>' +
          '<td>' + escapeHtmlPesanan(ringkasProdukPesanan(order)) + '</td>' +
          '<td>' + pesananJumlah(order) + '</td>' +
          '<td class="pesanan-harga">' + hargaSatuanPesanan(order) + '</td>' +
          '<td>' + escapeHtmlPesanan(order.jadwalLabel || formatTanggalPesanan(order.jadwal)) + '</td>' +
          '<td><span class="pesanan-status ' + status.cls + '"><span class="status-dot"></span>' + status.label + '</span></td>' +
          '<td><div class="pesanan-aksi">' + aksi + '</div></td>' +
          '</tr>';
      }).join('');

      if (countEl) {
        countEl.textContent = 'Menampilkan 1-' + data.length + ' dari ' + data.length + ' pesanan';
      }

      syncFillScroll();
    }

    function filterPesanan(status, btn) {
      pesananFilter = status;
      document.querySelectorAll('.pesanan-tab').forEach(function (tab) { tab.classList.remove('active'); });
      if (btn) btn.classList.add('active');
      renderPesananTable();
    }

    function showPesananList(event) {
      if (event) event.preventDefault();

      const list = document.getElementById('pesananListView');
      const form = document.getElementById('pesananFormView');
      if (list) list.style.display = 'flex';
      if (form) form.style.display = 'none';

      pesananMode = 'list';
      const pageTitle = document.getElementById('pageTitle');
      if (pageTitle) pageTitle.textContent = 'Daftar Pesanan';

      if (window.location.hash !== '#pesanan') {
        window.location.hash = 'pesanan';
      }

      renderPesananTable();
    }

    function itemPesananRowHTML(item) {
      const qty = Number(item.qty) || 1;
      const harga = Number(item.harga) || 0;

      return '<div class="pesanan-item-row">' +
        '<input class="pesanan-input pesanan-item-produk" type="text" value="' + escapeHtmlPesanan(item.produk || '') + '" placeholder="Nama produk" oninput="hitungPesanan()">' +
        '<div class="pesanan-qty-wrap">' +
          '<input class="pesanan-item-qty" type="number" min="1" step="1" value="' + qty + '" oninput="hitungPesanan()">' +
          '<span>Kg</span>' +
        '</div>' +
        '<input class="pesanan-input pesanan-item-harga" type="text" value="' + (harga ? formatRupiah(harga) : '') + '" placeholder="Rp 0" oninput="hitungPesanan()" onblur="formatHargaPesanan(this)">' +
        '<input class="pesanan-input pesanan-item-subtotal" type="text" value="' + formatRupiah(qty * harga) + '" readonly>' +
        '<button class="btn-pesanan-remove" type="button" onclick="hapusItemPesanan(this)" title="Hapus item" aria-label="Hapus item">' +
          '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">' +
            '<line x1="18" y1="6" x2="6" y2="18"></line>' +
            '<line x1="6" y1="6" x2="18" y2="18"></line>' +
          '</svg>' +
        '</button>' +
      '</div>';
    }

    function formatHargaPesanan(input) {
      input.value = formatRupiah(parseRupiah(input.value));
      hitungPesanan();
    }

    function syncTanggalPesanan() {
      const input = document.getElementById('pesananJadwal');
      const display = document.getElementById('pesananJadwalDisplay');
      if (display) {
        display.value = input && input.value ? formatTanggalPesanan(input.value) : '';
      }
    }

    function bukaPickerTanggalPesanan(input) {
      if (!input || input.disabled || typeof input.showPicker !== 'function') return;
      try {
        input.showPicker();
      } catch (err) {
        /* picker tidak tersedia, input tetap bisa dipilih manual */
      }
    }

    function hitungPesanan() {
      const rows = Array.from(document.querySelectorAll('#pesananItems .pesanan-item-row'));
      let totalQty = 0;
      let total = 0;

      rows.forEach(function (row) {
        const qtyInput = row.querySelector('.pesanan-item-qty');
        const hargaInput = row.querySelector('.pesanan-item-harga');
        const subtotalInput = row.querySelector('.pesanan-item-subtotal');
        const qty = parseInt(qtyInput ? qtyInput.value : '', 10) || 0;
        const harga = parseRupiah(hargaInput ? hargaInput.value : '');
        const subtotal = qty * harga;

        if (subtotalInput) subtotalInput.value = formatRupiah(subtotal);
        totalQty += qty;
        total += subtotal;
      });

      const qtyEl = document.getElementById('pesananSummaryQty');
      const totalEl = document.getElementById('pesananSummaryTotal');
      const bayarEl = document.getElementById('pesananSummaryBayar');

      if (qtyEl) qtyEl.textContent = totalQty + ' produk';
      if (totalEl) totalEl.textContent = formatRupiah(total);

      const bayarInput = document.getElementById('pesananPembayaran');
      const bayar = parseRupiah(bayarInput ? bayarInput.value : '');
      if (bayarEl) bayarEl.textContent = formatRupiah(bayar > 0 ? bayar : total);

      rows.forEach(function (row) {
        const removeBtn = row.querySelector('.btn-pesanan-remove');
        if (removeBtn) removeBtn.hidden = pesananMode === 'detail' || rows.length <= 1;
      });
    }

    function tambahItemPesanan() {
      const container = document.getElementById('pesananItems');
      if (!container) return;

      const lastRow = container.querySelector('.pesanan-item-row:last-child');
      const produk = lastRow ? lastRow.querySelector('.pesanan-item-produk').value : '';
      const harga = lastRow ? parseRupiah(lastRow.querySelector('.pesanan-item-harga').value) : 0;

      container.insertAdjacentHTML('beforeend', itemPesananRowHTML({
        produk: produk,
        qty: 1,
        harga: harga > 0 ? harga : 0
      }));

      hitungPesanan();
    }

    function hapusItemPesanan(btn) {
      const rows = document.querySelectorAll('#pesananItems .pesanan-item-row');
      if (rows.length <= 1) return;
      const row = btn.closest('.pesanan-item-row');
      if (row) row.remove();
      hitungPesanan();
    }

    function setStatusPesananSummary(statusKey, label) {
      const meta = PESANAN_STATUS[statusKey] || { label: statusKey, cls: '' };
      const labelEl = document.getElementById('pesananSummaryStatusLabel');
      const badgeEl = document.getElementById('pesananSummaryStatus');

      if (labelEl) labelEl.textContent = label;
      if (badgeEl) {
        badgeEl.className = 'pesanan-status ' + meta.cls;
        badgeEl.innerHTML = '<span class="status-dot"></span>' + meta.label;
      }
    }

    function setPesananFormReadonly(readonly) {
      const pembeli = document.getElementById('pesananPembeli');
      const jadwal = document.getElementById('pesananJadwal');
      if (pembeli) pembeli.disabled = readonly;
      if (jadwal) jadwal.disabled = readonly;

      ['pesananPembayaran', 'pesananCatatan'].forEach(function (id) {
        const el = document.getElementById(id);
        if (el) el.readOnly = readonly;
      });

      document.querySelectorAll('#pesananItems input').forEach(function (input) {
        input.readOnly = readonly;
        if (input.type === 'number') input.disabled = readonly;
      });

      document.querySelectorAll('#pesananItems .btn-pesanan-remove').forEach(function (btn) {
        btn.hidden = true;
      });

      const addBtn = document.getElementById('pesananAddItemBtn');
      if (addBtn) addBtn.hidden = readonly;

      const prosesBtn = document.getElementById('pesananProsesBtn');
      if (prosesBtn) prosesBtn.hidden = readonly;
    }


    function openDetailPesanan(id) {
      const order = PESANAN_DATA.find(function (row) { return row.id === id; });
      if (!order) return;

      pesananMode = 'detail';
      pesananAktifId = id;

      const title = document.getElementById('pesananFormTitle');
      const pembeli = document.getElementById('pesananPembeli');
      const jadwal = document.getElementById('pesananJadwal');
      const pembayaran = document.getElementById('pesananPembayaran');
      const catatan = document.getElementById('pesananCatatan');
      const items = document.getElementById('pesananItems');

      if (title) title.textContent = 'Detail Pesanan ' + order.id;

      if (pembeli) {
        const adaOpsi = Array.from(pembeli.options).some(function (opt) { return opt.value === order.pembeli; });
        if (!adaOpsi) {
          const opt = document.createElement('option');
          opt.value = order.pembeli;
          opt.textContent = order.pembeli;
          pembeli.appendChild(opt);
        }
        pembeli.value = order.pembeli;
      }

      if (jadwal) jadwal.value = order.jadwal;
      syncTanggalPesanan();
      if (pembayaran) pembayaran.value = order.pembayaran ? formatRupiah(order.pembayaran) : '';
      if (catatan) catatan.value = order.catatan || '';
      if (items) {
        items.innerHTML = order.items.map(itemPesananRowHTML).join('');
      }

      setPesananFormReadonly(true);
      setStatusPesananSummary(order.status, 'Status pesanan');

      const list = document.getElementById('pesananListView');
      const form = document.getElementById('pesananFormView');
      if (list) list.style.display = 'none';
      if (form) form.style.display = 'flex';

      hitungPesanan();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function tutupFormPesanan(event) {
      if (event) event.preventDefault();
      showPesananList();
    }

    function aksiPesanan(id, aksi) {
      const order = PESANAN_DATA.find(function (row) { return row.id === id; });
      if (!order) { showToast('Pesanan tidak ditemukan. Muat ulang halaman.'); return; }

      if (aksi === 'detail') {
        openDetailPesanan(id);
        return;
      }

      // Konfirmasi = setujui pesanan yang menunggu konfirmasi (jadi
      // menunggu pembayaran, pembeli menerima notifikasi); Tolak = batalkan
      // (pesanan yang menunggu konfirmasi wajib pakai alasan; pesanan yang
      // sudah dibayar dibatalkan lewat batal.php, dana kembali ke pembeli);
      // Setujui = proses order yang sudah dibayar; Kirim = kirim order yang
      // sedang diproses (DP 50% cair).
      var orderIdNum = order.orderId || parseInt(String(id).replace(/[^0-9]/g, ''), 10) || 0;
      function panggilOrderApi(namaFile, pesanSukses, tambahan) {
        var body = { order_id: orderIdNum };
        if (tambahan) { Object.keys(tambahan).forEach(function (k) { body[k] = tambahan[k]; }); }
        fetch('../../api/order/' + namaFile + '.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(body)
        })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            if (!res.ok) { showToast('Gagal: ' + (res.error || 'tidak diketahui')); return; }
            showToast(pesanSukses);
            muatPesananPerusahaan();
          })
          .catch(function () { showToast('Gagal menghubungi server. Pastikan sudah login sebagai perusahaan.'); });
      }
      if (aksi === 'konfirmasi') {
        panggilOrderApi('konfirmasi', 'Pesanan ' + id + ' dikonfirmasi, pembeli bisa membayar', { aksi: 'setuju' });
        return;
      }

      if (aksi === 'setujui') {
        panggilOrderApi('proses', 'Pesanan ' + id + ' disetujui dan diproses');
        return;
      }

      if (aksi === 'tolak') {
        // Menunggu konfirmasi: tolak wajib pakai alasan (modal).
        if (order.statusDb === 'menunggu_konfirmasi') {
          bukaModalTolak(id, orderIdNum);
          return;
        }
        panggilOrderApi('batal', 'Pesanan ' + id + ' ditolak');
        return;
      }

      if (aksi === 'kirim') {
        // Bukti pengiriman berupa foto (wajib): buka modal kirim dengan
        // input file yang terlihat, supaya pemilih foto selalu bisa dibuka.
        bukaModalKirim(id, orderIdNum);
        return;
      }
    }

    // Modal kirim: input file terlihat di dalam modal (bukan input
    // tersembunyi yang dipicu lewat .click(), yang tidak membuka pemilih
    // foto di beberapa browser).
    var kirimOrderId = null;
    var kirimOrderIdNum = 0;
    function bukaModalKirim(id, orderIdNum) {
      kirimOrderId = id;
      kirimOrderIdNum = orderIdNum;
      var input = document.getElementById('inputFotoKirim');
      if (input) input.value = '';
      var overlay = document.getElementById('kirimModalOverlay');
      if (overlay) overlay.classList.add('show');
    }
    function tutupModalKirim() {
      var overlay = document.getElementById('kirimModalOverlay');
      if (overlay) overlay.classList.remove('show');
      kirimOrderId = null;
    }

    // Modal tolak: alasan penolakan wajib (dipakai tombol Tolak pada
    // pesanan yang masih menunggu konfirmasi).
    var tolakOrderId = null;
    var tolakOrderIdNum = 0;
    function bukaModalTolak(id, orderIdNum) {
      tolakOrderId = id;
      tolakOrderIdNum = orderIdNum;
      var input = document.getElementById('inputAlasanTolak');
      if (input) input.value = '';
      var overlay = document.getElementById('tolakModalOverlay');
      if (overlay) overlay.classList.add('show');
    }
    function tutupModalTolak() {
      var overlay = document.getElementById('tolakModalOverlay');
      if (overlay) overlay.classList.remove('show');
      tolakOrderId = null;
    }
    function handleTolakFormSubmit(event) {
      event.preventDefault();
      var input = document.getElementById('inputAlasanTolak');
      var alasan = input ? input.value.trim() : '';
      if (!alasan) { showToast('Tulis alasan penolakan dulu'); return; }
      fetch('../../api/order/konfirmasi.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ order_id: tolakOrderIdNum, aksi: 'tolak', alasan: alasan })
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok) { showToast('Gagal: ' + (res.error || 'tidak diketahui')); return; }
          tutupModalTolak();
          showToast('Pesanan ' + tolakOrderId + ' ditolak');
          muatPesananPerusahaan();
        })
        .catch(function () { showToast('Gagal menghubungi server. Pastikan sudah login sebagai perusahaan.'); });
    }
    function handleKirimFormSubmit(event) {
      event.preventDefault();
      var input = document.getElementById('inputFotoKirim');
      var file = input && input.files && input.files[0];
      if (!file) { showToast('Pilih foto bukti pengiriman dulu'); return; }
      if (file.size > 5 * 1024 * 1024) { showToast('Ukuran foto maksimal 5 MB'); return; }
      var data = new FormData();
      data.append('order_id', kirimOrderIdNum);
      data.append('foto', file);
      fetch('../../api/order/kirim.php', { method: 'POST', body: data })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok) { showToast('Gagal: ' + (res.error || 'tidak diketahui')); return; }
          var doneId = kirimOrderId;
          tutupModalKirim();
          showToast('Pesanan ' + doneId + ' dikirim (DP 50% cair)');
          muatPesananPerusahaan();
        })
        .catch(function () { showToast('Gagal menghubungi server. Pastikan sudah login sebagai perusahaan.'); });
    }


    /* --------------------------------------------------------------------------
       F4. KEUANGAN / PENCAIRAN DANA LOGIC
       -------------------------------------------------------------------------- */
    // Saldo pencairan dari tabel pencairan (api/order/list.php, dipakai ulang
    // dari PESANAN_DATA). Aturannya sama dengan api/order/kirim.php dan
    // terima.php: pencairan tahap 1 dibuat saat dikirim, tahap 2 saat selesai.
    // Siap cair = baris tahap 1/2 yang masih 'pending' (belum dicatat cair
    // admin). Sudah dicairkan = baris yang statusnya 'berhasil'.
    // Tertahan = jumlah yang masih ditahan
    // (jumlah_ditahan - dp_cair - sisa_cair) untuk order yang sudah dibayar
    // dan dananya belum dikembalikan. Order 'menunggu_bayar' belum dibayar
    // jadi tidak dihitung; escrow 'kembali' (dibatalkan / putusan uang
    // kembali) dananya sudah kembali ke pembeli.
    let saldoSiapCair = 0;
    let nominalPencairanAktif = 0;

    function hitungSaldoEscrow() {
      var siap = 0;
      var tertahan = 0;
      var sudahCair = 0;
      PESANAN_DATA.forEach(function (o) {
        if (!o.escrow || o.statusDb === 'menunggu_bayar') return;
        var ditahan = Number(o.escrow.jumlah_ditahan) || 0;
        var dp = Number(o.escrow.dp_cair) || 0;
        var sisa = Number(o.escrow.sisa_cair) || 0;
        var dpPending = (o.escrow.dp_pending != null) ? Number(o.escrow.dp_pending) : dp;
        var sisaPending = (o.escrow.sisa_pending != null) ? Number(o.escrow.sisa_pending) : sisa;
        siap += dpPending + sisaPending;
        sudahCair += Number(o.escrow.sudah_cair) || 0;
        if (o.escrow.status === 'ditahan' || o.escrow.status === 'cair_dp') {
          tertahan += Math.max(0, ditahan - dp - sisa);
        }
      });
      saldoSiapCair = Math.round(siap);
      tertahan = Math.round(tertahan);
      sudahCair = Math.round(sudahCair);
      var elSiap = document.getElementById('saldoSiapCair');
      if (elSiap) elSiap.textContent = formatRupiah(saldoSiapCair);
      var elTertahan = document.getElementById('saldoTertahan');
      if (elTertahan) elTertahan.textContent = formatRupiah(tertahan);
      var elSudah = document.getElementById('ringkasanSudahCair');
      if (elSudah) elSudah.textContent = formatRupiah(sudahCair);
      var elRingkasan = document.getElementById('ringkasanSaldo');
      if (elRingkasan) elRingkasan.textContent = formatRupiah(saldoSiapCair);
      var elMaks = document.getElementById('maksPencairanHint');
      if (elMaks) elMaks.textContent = 'Maks. ' + formatRupiah(saldoSiapCair);
      updateRingkasanPencairan();
    }

    function formatRupiah(nilai) {
      return 'Rp ' + Number(nilai || 0).toLocaleString('id-ID');
    }

    function parseRupiah(nilai) {
      const angka = String(nilai || '').replace(/[^\d]/g, '');
      return parseInt(angka, 10) || 0;
    }

    function updateRingkasanPencairan() {
      const input = document.getElementById('nominalPencairan');
      if (!input) return;

      const nominal = parseRupiah(input.value);
      const sisa = Math.max(saldoSiapCair - nominal, 0);

      const elNominal = document.getElementById('ringkasanNominal');
      const elSisa = document.getElementById('ringkasanSisa');
      const elTotal = document.getElementById('ringkasanTotal');

      if (elNominal) elNominal.textContent = formatRupiah(nominal);
      if (elSisa) elSisa.textContent = formatRupiah(sisa);
      if (elTotal) elTotal.textContent = formatRupiah(nominal);
    }

    function formatNominalPencairan() {
      const input = document.getElementById('nominalPencairan');
      if (!input) return;

      input.value = formatRupiah(parseRupiah(input.value));
      updateRingkasanPencairan();
    }

    function bukaTinjauPencairan() {
      const input = document.getElementById('nominalPencairan');
      const catatan = document.getElementById('catatanPencairan');
      const nominal = parseRupiah(input ? input.value : '');

      if (nominal <= 0) {
        showToast('Nominal pencairan wajib diisi');
        if (input) input.focus();
        return;
      }

      if (nominal > saldoSiapCair) {
        showToast('Nominal melebihi saldo siap cair');
        if (input) input.focus();
        return;
      }

      nominalPencairanAktif = nominal;

      const reviewNominal = document.getElementById('pencairanReviewNominal');
      const reviewCatatan = document.getElementById('pencairanReviewCatatan');
      if (reviewNominal) reviewNominal.textContent = formatRupiah(nominal);
      if (reviewCatatan) reviewCatatan.textContent = catatan && catatan.value.trim() ? catatan.value.trim() : '—';

      const overlay = document.getElementById('pencairanReviewOverlay');
      if (overlay) {
        overlay.classList.add('show');
        overlay.scrollTop = 0;
      }
      document.body.style.overflow = 'hidden';
    }

    function tutupTinjauPencairan(event) {
      if (event && event.target !== event.currentTarget) return;

      const overlay = document.getElementById('pencairanReviewOverlay');
      if (overlay) overlay.classList.remove('show');
      document.body.style.overflow = '';

      const input = document.getElementById('nominalPencairan');
      if (input) input.focus();
    }

    function kembaliKeDetailPencairan() {
      const formState = document.getElementById('pencairanFormState');
      const riwayat = document.getElementById('riwayatPencairanCard');
      const title = document.getElementById('pencairanTitle');

      if (formState) formState.hidden = false;
      if (riwayat) riwayat.hidden = false;
      if (title) title.textContent = 'Detail Pencairan';

      const reviewOverlay = document.getElementById('pencairanReviewOverlay');
      if (reviewOverlay) reviewOverlay.classList.remove('show');

      const successOverlay = document.getElementById('pencairanModalOverlay');
      if (successOverlay) successOverlay.classList.remove('show');

      document.body.style.overflow = '';
    }

    function renderRiwayatPencairan() {
      var body = document.getElementById('riwayatPencairanBody');
      if (!body) return;
      body.innerHTML = '';
      if (!PENCARIAN_ROWS.length) {
        body.innerHTML = '<tr><td colspan="6" style="text-align: center; color: var(--muted, #888);">Belum ada riwayat pencairan — pencairan belum dicatat di sistem.</td></tr>';
        return;
      }
      PENCARIAN_ROWS.forEach(function (p) {
        var tr = document.createElement('tr');
        var tanggal = p.tanggal_cair || p.created_at || '';
        var tgl = tanggal.slice(0, 10);
        var jam = tanggal.length > 10 ? tanggal.slice(11, 16) : '';
        var labelTahap = p.tahap === 1 ? 'DP 50%' : (p.tahap === 2 ? 'Pelunasan' : 'Tahap ' + p.tahap);
        var rekening = (p.nama_bank || '—') + ' · ' + (p.no_rekening || '—');
        var status = p.status === 'berhasil' ? 'Sudah dicairkan' : 'Menunggu transfer';
        tr.innerHTML = '<td>' + (p.external_id || ('#' + p.id)) + '</td>' +
          '<td>' + rekening + '</td>' +
          '<td>' + labelTahap + ' — Order #' + p.order_id + '</td>' +
          '<td>' + formatRupiah(Math.round(Number(p.nominal || 0))) + '</td>' +
          '<td>' + status + '</td>' +
          '<td>' + (tgl ? formatTanggalPesanan(tgl) : '-') + (jam ? ' ' + jam : '') + '</td>';
        body.appendChild(tr);
      });
    }

    function konfirmasiPencairan() {
      // Pencairan dicatat oleh admin (api/admin/pencairan.php); perusahaan
      // tidak bisa mencatat sendiri, jadi jangan tampilkan modal sukses palsu.
      const reviewOverlay = document.getElementById('pencairanReviewOverlay');
      if (reviewOverlay) reviewOverlay.classList.remove('show');
      document.body.style.overflow = '';
      nominalPencairanAktif = 0;
      showToast('Pencairan dicatat oleh admin. Hubungi admin untuk mencairkan dana.');
    }

    function tutupModalPencairan() {
      const modal = document.getElementById('pencairanModalOverlay');
      if (modal) modal.classList.remove('show');
      document.body.style.overflow = '';

      nominalPencairanAktif = 0;
      kembaliKeDetailPencairan();
      showToast('Pencairan belum dicatat. Hubungi admin untuk mencairkan dana.');
    }

    document.addEventListener('keydown', event => {
      if (event.key !== 'Escape') return;
      const reviewOverlay = document.getElementById('pencairanReviewOverlay');
      if (reviewOverlay && reviewOverlay.classList.contains('show')) {
        tutupTinjauPencairan();
      }
    });

    /* --------------------------------------------------------------------------
       F5. RIWAYAT PENJUALAN LOGIC
       -------------------------------------------------------------------------- */
    // Riwayat penjualan dari database: order milik perusahaan ini yang sudah
    // selesai atau dibatalkan (api/order/list.php, dipakai ulang dari
    // PESANAN_DATA). Order yang masih berjalan tetap di tampilan Pesanan.
    // Beberapa kolom tidak tersimpan di database: alamat pembeli (tabel users
    // tidak punya kolom alamat), metode bayar, dan ongkir — ditampilkan '-'
    // atau 0, bukan dikarang.
    let RIWAYAT_DATA = [];

    function nomorInvoiceOrder(orderId, isoTanggal) {
      // Format yang sama dengan api/order/create.php: INV-YYYYMMDD-000001.
      var ymd = String(isoTanggal || '').slice(0, 10).replace(/-/g, '');
      return 'INV-' + ymd + '-' + String(orderId).padStart(6, '0');
    }

    function petakanRiwayat(o) {
      var tglPesan = String(o.jadwal || '').slice(0, 10);
      var item = (o.items && o.items[0]) || { produk: '-', qty: 0, harga: 0 };
      var totalBarang = (Number(item.qty) || 0) * (Number(item.harga) || 0);
      var totalBayar = Number(o.pembayaran) || totalBarang;
      var fee = totalBayar - totalBarang;
      var selesai = o.statusDb === 'selesai';
      return {
        orderId: o.orderId,
        id: '#TRX-' + o.orderId,
        invoiceNomor: nomorInvoiceOrder(o.orderId, tglPesan),
        iso: tglPesan,
        tglSelesai: tglPesan ? formatTanggalPesanan(tglPesan) : '-',
        pembeli: o.pembeli || 'Pembeli',
        alamat: '-',
        tglPesan: tglPesan ? formatTanggalPesanan(tglPesan) : '-',
        metode: '-',
        status: selesai ? 'selesai' : 'dibatalkan',
        items: [{ produk: item.produk || '-', qty: Number(item.qty) || 0, harga: Number(item.harga) || 0 }],
        ongkir: 0,
        fee: fee,
        totalBarang: totalBarang,
        totalBayar: totalBayar,
        totalAkhir: formatRupiah(totalBayar),
        terima: selesai ? 'Selesai pada ' + (tglPesan ? formatTanggalPesanan(tglPesan) : '-') : 'Dibatalkan'
      };
    }

    // Lengkapi tanggal selesai/batal yang sebenarnya dari riwayat status
    // order (api/order/detail.php) beserta alasan pembatalan.
    function perkayaRiwayat(trx) {
      return fetch('../../api/order/detail.php?id=' + trx.orderId)
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok || !res.data || !res.data.order) return;
          var order = res.data.order;
          var riwayat = res.data.riwayat || [];
          var cari = trx.status === 'selesai' ? 'selesai' : 'dibatalkan';
          var entri = null;
          for (var i = riwayat.length - 1; i >= 0; i--) {
            if (riwayat[i].status_baru === cari) { entri = riwayat[i]; break; }
          }
          var tgl = entri ? String(entri.created_at || '').slice(0, 10)
            : (order.updated_at ? String(order.updated_at).slice(0, 10) : trx.iso);
          trx.iso = tgl;
          trx.tglSelesai = formatTanggalPesanan(tgl);
          if (trx.status === 'selesai') {
            trx.terima = 'Selesai pada ' + trx.tglSelesai;
          } else if (order.alasan_batal) {
            trx.terima = order.alasan_batal;
          }
        })
        .catch(function () { /* biarkan tanggal order kalau detail gagal dimuat */ });
    }

    function bangunRiwayatDariPesanan() {
      var selesai = PESANAN_DATA.filter(function (o) { return o.statusDb === 'selesai' || o.statusDb === 'dibatalkan'; });
      RIWAYAT_DATA = selesai.map(petakanRiwayat);
      renderRiwayatTable();
      Promise.all(RIWAYAT_DATA.map(perkayaRiwayat)).then(function () { renderRiwayatTable(); });
    }

    let riwayatFilter = 'semua';
    let riwayatAktifId = null;

    function hitungSubtotalRiwayat(trx) {
      return (trx.items || []).reduce((sum, item) => sum + item.qty * item.harga, 0);
    }

    function riwayatSesuaiFilter() {
      // Filter Metode Bayar dihapus: metode bayar tidak tersimpan di
      // database (trx.metode selalu '-'), jadi pilihannya tidak pernah
      // bisa cocok. Tersisa filter status dan rentang tanggal.
      const mulaiEl = document.getElementById('riwayatTanggalMulai');
      const akhirEl = document.getElementById('riwayatTanggalAkhir');
      const mulai = mulaiEl ? mulaiEl.value : '';
      const akhir = akhirEl ? akhirEl.value : '';

      return RIWAYAT_DATA.filter(trx => {
        const cocokStatus = riwayatFilter === 'semua' || trx.status === riwayatFilter;
        const cocokTanggal = (!mulai || (trx.iso && trx.iso >= mulai)) && (!akhir || (trx.iso && trx.iso <= akhir));
        return cocokStatus && cocokTanggal;
      });
    }

    function syncFillScroll() {
      document.querySelectorAll('[data-fill-scroll]').forEach(el => {
        if (!el.offsetParent) return;

        const rect = el.getBoundingClientRect();
        const body = el.closest('.dashboard-body');
        const padBottom = body ? parseFloat(getComputedStyle(body).paddingBottom) || 0 : 36;
        const card = el.closest('.product-mgmt-card, .dispute-table-card, .pesanan-table-card, .riwayat-card');
        const after = card ? Math.max(0, card.getBoundingClientRect().bottom - rect.bottom) : 0;
        const available = window.innerHeight - rect.top - after - padBottom - 2;

        el.style.maxHeight = Math.max(150, Math.floor(available)) + 'px';
      });
    }

    window.addEventListener('resize', syncFillScroll);

    function renderRiwayatTable() {
      const tbody = document.getElementById('riwayatTableBody');
      if (!tbody) return;

      const data = riwayatSesuaiFilter();

      // Jumlah tab mengikuti data asli.
      const tabSelesai = document.querySelector('.riwayat-tab[onclick*="\'selesai\'"]');
      if (tabSelesai) tabSelesai.textContent = 'Selesai (' + RIWAYAT_DATA.filter(function (t) { return t.status === 'selesai'; }).length + ')';
      const tabBatal = document.querySelector('.riwayat-tab[onclick*="\'dibatalkan\'"]');
      if (tabBatal) tabBatal.textContent = 'Dibatalkan (' + RIWAYAT_DATA.filter(function (t) { return t.status === 'dibatalkan'; }).length + ')';

      if (!data.length) {
        tbody.innerHTML = `
          <tr>
            <td class="riwayat-empty" colspan="7">Tidak ada transaksi pada rentang tanggal dan filter ini.</td>
          </tr>
        `;
        syncFillScroll();
        return;
      }

      tbody.innerHTML = data.map(trx => {
        const item = (trx.items && trx.items[0]) || { produk: '-', qty: 0 };
        return `
          <tr>
            <td class="riwayat-trx-id">${trx.id}</td>
            <td>${trx.tglSelesai}</td>
            <td>${trx.pembeli}</td>
            <td>${item.produk} (${item.qty} Kg)</td>
            <td>${trx.totalAkhir}</td>
            <td>${trx.metode}</td>
            <td><button class="btn-riwayat-detail" type="button" onclick="openRiwayatDetail('${trx.id}')">Detail</button></td>
          </tr>
        `;
      }).join('');

      syncFillScroll();
    }

    function filterRiwayat(status, btn) {
      riwayatFilter = status;
      document.querySelectorAll('.riwayat-tab').forEach(tab => tab.classList.remove('active'));
      if (btn) btn.classList.add('active');
      renderRiwayatTable();
    }

    function showRiwayatList() {
      const list = document.getElementById('riwayatListView');
      const detail = document.getElementById('riwayatDetailView');
      if (list) list.style.display = 'block';
      if (detail) detail.style.display = 'none';

      const scroller = document.querySelector('.riwayat-scroll');
      if (scroller) scroller.scrollTop = 0;

      syncFillScroll();

      const pageTitle = document.getElementById('pageTitle');
      if (pageTitle) pageTitle.textContent = 'Riwayat Penjualan';
    }

    function openRiwayatDetail(id) {
      const trx = RIWAYAT_DATA.find(item => item.id === id);
      if (!trx) return;

      riwayatAktifId = id;

      const list = document.getElementById('riwayatListView');
      const detail = document.getElementById('riwayatDetailView');
      if (list) list.style.display = 'none';
      if (detail) detail.style.display = 'block';

      const isSelesai = trx.status === 'selesai';

      const titleEl = document.getElementById('riwayatDetailTitle');
      if (titleEl) titleEl.textContent = isSelesai ? 'Rincian Transaksi Selesai' : 'Rincian Transaksi Dibatalkan';

      const statusEl = document.getElementById('riwayatDetailStatus');
      if (statusEl) {
        statusEl.textContent = `• ${isSelesai ? 'Selesai' : 'Dibatalkan'} · ${trx.tglSelesai}`;
        statusEl.classList.toggle('dibatalkan', !isSelesai);
      }

      const idEl = document.getElementById('riwayatDetailId');
      if (idEl) idEl.textContent = trx.id;

      const setText = (elId, value) => {
        const el = document.getElementById(elId);
        if (el) el.textContent = value;
      };

      setText('riwayatDetailPembeli', trx.pembeli);
      setText('riwayatDetailAlamat', trx.alamat);
      setText('riwayatDetailTanggalPesan', trx.tglPesan);

      const itemBody = document.getElementById('riwayatItemBody');
      if (itemBody) {
        itemBody.innerHTML = (trx.items || []).map(item => `
          <tr>
            <td>${item.produk}</td>
            <td>${item.qty} Kg</td>
            <td>${formatRupiah(item.harga)}</td>
            <td>${formatRupiah(item.qty * item.harga)}</td>
          </tr>
        `).join('');
      }

      const subtotal = hitungSubtotalRiwayat(trx);
      const ongkir = trx.ongkir || 0;
      const fee = trx.fee || 0;

      setText('riwayatDetailSubtotal', formatRupiah(subtotal));
      setText('riwayatDetailOngkir', formatRupiah(ongkir));
      setText('riwayatDetailFee', formatRupiah(fee));
      setText('riwayatDetailTotal', formatRupiah(subtotal + fee + ongkir));

      const badgeEl = document.getElementById('riwayatDetailTerimaBadge');
      if (badgeEl) {
        badgeEl.textContent = isSelesai ? '• Terkirim & diterima' : '• Dibatalkan';
        badgeEl.classList.toggle('dibatalkan', !isSelesai);
      }
      setText('riwayatDetailTerima', trx.terima);

      const pageTitle = document.getElementById('pageTitle');
      if (pageTitle) pageTitle.textContent = 'Detail Riwayat';

      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    /* --------------------------------------------------------------------------
       F6. CETAK INVOICE
       -------------------------------------------------------------------------- */
    function bukaInvoice(id) {
      const trx = RIWAYAT_DATA.find(item => item.id === (id || riwayatAktifId));
      if (!trx) {
        showToast('Pilih transaksi terlebih dahulu');
        return;
      }

      const overlay = document.getElementById('invoiceOverlay');
      if (!overlay) return;

      const subtotal = hitungSubtotalRiwayat(trx);
      const ongkir = trx.ongkir || 0;
      const fee = trx.fee || 0;
      const isSelesai = trx.status === 'selesai';

      const setText = (elId, value) => {
        const el = document.getElementById(elId);
        if (el) el.textContent = value;
      };

      setText('invNomor', trx.invoiceNomor || '-');
      setText('invTanggal', trx.tglSelesai);
      setText('invMetode', trx.metode);
      setText('invPembeli', trx.pembeli);
      setText('invAlamat', trx.alamat);
      setText('invSubtotal', formatRupiah(subtotal));
      setText('invOngkir', formatRupiah(ongkir));
      setText('invFee', formatRupiah(fee));
      setText('invTotal', formatRupiah(trx.totalBayar != null ? trx.totalBayar : subtotal + fee + ongkir));
      setText('invCatatan', trx.terima);

      const statusEl = document.getElementById('invStatus');
      if (statusEl) {
        statusEl.textContent = isSelesai ? '• Lunas' : '• Dibatalkan';
        statusEl.classList.toggle('dibatalkan', !isSelesai);
      }

      const itemBody = document.getElementById('invItemBody');
      if (itemBody) {
        itemBody.innerHTML = (trx.items || []).map(item => `
          <tr>
            <td class="inv-prod">${item.produk}</td>
            <td>${item.qty} Kg</td>
            <td class="num">${formatRupiah(item.harga)}</td>
            <td class="num">${formatRupiah(item.qty * item.harga)}</td>
          </tr>
        `).join('');
      }

      overlay.classList.add('show');
      document.body.classList.add('print-invoice');
      document.body.style.overflow = 'hidden';
    }

    function tutupInvoice() {
      const overlay = document.getElementById('invoiceOverlay');
      if (overlay) overlay.classList.remove('show');
      document.body.classList.remove('print-invoice');
      document.body.style.overflow = '';
    }

    function cetakInvoice() {
      if (!document.getElementById('invoiceOverlay')?.classList.contains('show')) return;
      window.print();
    }

    window.addEventListener('afterprint', () => {
      if (document.body.classList.contains('print-invoice')) {
        showToast('Invoice berhasil dicetak');
      }
    });

    document.addEventListener('keydown', event => {
      if (event.key === 'Escape') tutupInvoice();
    });

    /* --------------------------------------------------------------------------
       H. GLOBAL EVENT LISTENERS & INITIALIZATION
       -------------------------------------------------------------------------- */
    // Metric cards click
    document.querySelectorAll('.metric-card').forEach(card => {
      card.addEventListener('click', () => {
        selectMetric(card.dataset.metric);
      });
      card.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          selectMetric(card.dataset.metric);
        }
      });
    });

    // Profile Dropdown Toggle
    const profilePill = document.getElementById('profilePill');
    const profileDropdown = document.getElementById('profileDropdown');

    profilePill.addEventListener('click', (e) => {
      e.stopPropagation();
      profileDropdown.classList.toggle('show');
    });

    document.addEventListener('click', () => {
      profileDropdown.classList.remove('show');
    });

    // Mobile Sidebar Drawer
    const mobileToggle = document.getElementById('mobileToggle');
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');

    if (mobileToggle) {
      mobileToggle.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        backdrop.classList.toggle('show');
      });
    }

    if (backdrop) {
      backdrop.addEventListener('click', () => {
        sidebar.classList.remove('open');
        backdrop.classList.remove('show');
      });
    }

    // Initial render
    document.addEventListener('DOMContentLoaded', () => {
      // Selalu render panel dashboard agar tidak kosong saat dibuka dari view lain
      renderPanel(DASHBOARD_CONFIGS['stok']);

      if (window.location.hash === '#produk') {
        switchMainView('produk');
      } else if (window.location.hash === '#pesanan') {
        switchMainView('pesanan');
      } else if (window.location.hash === '#profil') {
        switchMainView('profil');
      } else if (window.location.hash === '#dispute') {
        switchMainView('dispute');
      } else if (window.location.hash === '#keuangan') {
        switchMainView('keuangan');
      } else if (window.location.hash === '#riwayat') {
        switchMainView('riwayat');
      }
    });
  </script>
</body>

</html>
