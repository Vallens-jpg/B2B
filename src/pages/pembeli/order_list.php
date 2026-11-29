<?php session_start(); ?>
﻿<!DOCTYPE html>
<html lang="id">
<head>
  <script src="../../assets/js/buyer-guard.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Staplr - Status Pesanan</title>
  <link rel="stylesheet" href="../../assets/css/styles.css?v=20261129">
  <style>
    /* ==========================================================================
       Menu Pesanan / Status Pesanan Hub Styles
       ========================================================================== */
    body.pesanan-page-body {
      background-color: #FAF6ED;
      min-height: 100vh;
      font-family: var(--font-family, 'Plus Jakarta Sans', sans-serif);
      color: #111827;
      margin: 0;
      padding: 0;
      padding-bottom: 6rem;
    }

    .pesanan-container {
      max-width: 1240px;
      margin: 0 auto;
      padding: 2.25rem 2.5rem 0 2.5rem;
    }

    /* Section Headings */
    .pesanan-section-title {
      font-size: 1.45rem;
      font-weight: 800;
      color: #111827;
      letter-spacing: -0.01em;
      margin-bottom: 1.25rem;
    }

    /* 1. Status Pesanan (Yellow Cards Grid) */
    .status-cards-grid {
      display: grid;
      grid-template-columns: repeat(6, 1fr);
      gap: 1.25rem;
      margin-bottom: 2.25rem;
    }

    .status-summary-card {
      background-color: #FFC200;
      border-radius: 14px;
      padding: 1.25rem 1.5rem;
      box-shadow: 0 4px 12px rgba(255, 194, 0, 0.22);
      cursor: pointer;
      transition: transform 0.15s ease, box-shadow 0.15s ease, opacity 0.15s ease;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      min-height: 110px;
    }

    .status-summary-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(255, 194, 0, 0.35);
    }

    .status-summary-card.active-filter {
      outline: 3px solid #111827;
      outline-offset: 2px;
    }

    .status-card-label {
      font-size: 1.05rem;
      font-weight: 700;
      color: #111827;
    }

    .status-card-count {
      font-size: 2.35rem;
      font-weight: 800;
      color: #111827;
      line-height: 1;
      margin-top: 0.5rem;
    }

    /* 2. Pencarian & Filter */
    .filter-section {
      margin-bottom: 2.25rem;
    }

    .filter-bar {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .filter-input-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }

    .filter-input-wrap.search-wrap {
      flex: 1;
    }

    .filter-input-wrap.date-wrap {
      width: 250px;
    }

    .filter-icon {
      position: absolute;
      left: 1.1rem;
      width: 19px;
      height: 19px;
      stroke: #9CA3AF;
      stroke-width: 2;
      fill: none;
      pointer-events: none;
    }

    .filter-input {
      width: 100%;
      background-color: #ffffff;
      border: 1.5px solid #E2E8F0;
      border-radius: 12px;
      padding: 0.85rem 1.1rem 0.85rem 2.85rem;
      font-size: 0.925rem;
      color: #111827;
      font-family: inherit;
      outline: none;
      box-sizing: border-box;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .filter-input::placeholder {
      color: #9CA3AF;
    }

    .filter-input:focus {
      border-color: #94A3B8;
      box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15);
    }

    .filter-btn-cari {
      background-color: #152C4E;
      color: #ffffff;
      border: none;
      border-radius: 10px;
      padding: 0.85rem 2.5rem;
      font-size: 0.95rem;
      font-weight: 800;
      cursor: pointer;
      font-family: inherit;
      transition: background-color 0.15s ease;
      white-space: nowrap;
    }

    .filter-btn-cari:hover {
      background-color: #0F203A;
    }

    /* 3. Daftar Kartu Pesanan */
    .order-card {
      background-color: #ffffff;
      border: 1px solid #E5E7EB;
      border-radius: 16px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
      margin-bottom: 1.5rem;
      overflow: hidden;
      transition: box-shadow 0.15s ease;
    }

    .order-card:hover {
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
    }

    /* Top Row of Card */
    .order-card-top {
      padding: 1.35rem 1.75rem;
      display: flex;
      align-items: center;
      gap: 1.75rem;
      flex-wrap: wrap;
    }

    .order-prod-thumb {
      width: 72px;
      height: 72px;
      border-radius: 10px;
      object-fit: cover;
      flex-shrink: 0;
    }

    .order-meta-item {
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }

    .order-meta-label {
      font-size: 0.78rem;
      color: #6B7280;
      font-weight: 500;
    }

    .order-meta-value {
      font-size: 0.95rem;
      font-weight: 800;
      color: #111827;
    }

    .order-status-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background-color: #FEF3C7;
      color: #92400E;
      font-size: 0.8rem;
      font-weight: 700;
      padding: 3px 14px;
      border-radius: 9999px;
      margin-top: 2px;
    }

    .order-status-badge.selesai {
      background-color: #DEF7EC;
      color: #03543F;
    }

    /* Middle Row of Card */
    .order-card-middle {
      border-top: 1px solid #F1F5F9;
      padding: 1.15rem 1.75rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1.5rem;
      flex-wrap: wrap;
    }

    .order-items-info {
      display: flex;
      align-items: center;
      gap: 3.5rem;
      flex-wrap: wrap;
    }

    .order-item-col {
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }

    .order-item-label {
      font-size: 0.76rem;
      color: #6B7280;
      font-weight: 500;
    }

    .order-item-val {
      font-size: 0.95rem;
      font-weight: 800;
      color: #111827;
    }

    /* Action Buttons Row */
    .order-card-actions {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      flex-wrap: wrap;
    }

    .btn-pill-action {
      background-color: #ffffff;
      border: 1.5px solid #111827;
      border-radius: 9999px;
      padding: 0.55rem 1.25rem;
      font-size: 0.82rem;
      font-weight: 700;
      color: #111827;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      cursor: pointer;
      font-family: inherit;
      transition: background-color 0.15s ease, transform 0.1s ease;
      white-space: nowrap;
    }

    .btn-pill-action:hover {
      background-color: #F8FAFC;
      transform: translateY(-1px);
    }

    .btn-pill-action svg {
      width: 15px;
      height: 15px;
      stroke: currentColor;
      stroke-width: 2.2;
      fill: none;
    }

    /* Bottom Status Dispute Bar */
    .order-dispute-bar {
      background-color: #F8FAFC;
      border-top: 1px solid #F1F5F9;
      padding: 0.75rem 1.75rem;
      display: flex;
      align-items: center;
      gap: 0.55rem;
      font-size: 0.82rem;
      color: #6B7280;
      font-weight: 500;
    }

    .order-dispute-bar svg {
      width: 16px;
      height: 16px;
      stroke: #6B7280;
      stroke-width: 2;
      fill: none;
      flex-shrink: 0;
    }

    .order-dispute-bar a {
      color: #152C4E;
      font-weight: 700;
      text-decoration: underline;
      margin-left: 0.35rem;
    }

    /* Responsive */
    @media (max-width: 992px) {
      .status-cards-grid {
        grid-template-columns: repeat(2, 1fr);
      }
      .filter-bar {
        flex-direction: column;
        align-items: stretch;
      }
      .filter-input-wrap.date-wrap {
        width: 100%;
      }
      .filter-btn-cari {
        width: 100%;
      }
      .order-items-info {
        gap: 1.5rem;
      }
    }

    @media (max-width: 640px) {
      .pesanan-container {
        padding: 1.25rem 1rem 0 1rem;
      }
      .order-card-top,
      .order-card-middle {
        padding: 1rem 1.25rem;
      }
      .order-card-actions {
        width: 100%;
        justify-content: flex-start;
      }
      .btn-pill-action {
        flex: 1;
        justify-content: center;
      }
    }
  </style>
</head>
<body class="pesanan-page-body">

  <!-- Navbar Header -->
  <header class="dashboard-navbar">
    <div class="navbar-inner">
      <a href="dashboard_buyer.php" class="brand-header" style="text-decoration: none;">
        <img src="../../assets/img/logo/logo staplr.png" alt="Staplr Logo" class="brand-logo-img">
        <div class="brand-title-group">
          <span class="brand-dot"></span>
          <span class="brand-name">Staplr</span>
        </div>
      </a>

      <nav class="nav-pills-container">
        <a href="dashboard_buyer.php" class="nav-pill-item">
          <svg class="nav-pill-icon" viewBox="0 0 24 24" fill="none">
            <rect x="3" y="3" width="7" height="7" rx="1.5" stroke="currentColor"/>
            <rect x="14" y="3" width="7" height="7" rx="1.5" stroke="currentColor"/>
            <rect x="3" y="14" width="7" height="7" rx="1.5" stroke="currentColor"/>
            <rect x="14" y="14" width="7" height="7" rx="1.5" stroke="currentColor"/>
          </svg>
          Dashboard
        </a>
        <a href="order_list.php" class="nav-pill-item active">
          <svg class="nav-pill-icon" viewBox="0 0 24 24" fill="none">
            <rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor"/>
            <path d="M16 2v4M8 2v4M3 10h18" stroke="currentColor" stroke-linecap="round"/>
          </svg>
          Pesanan
        </a>
        <a href="../dispute_list.php" class="nav-pill-item">
          <svg class="nav-pill-icon" viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="9" stroke="currentColor"/>
            <path d="M12 8v5M12 16h.01" stroke="currentColor" stroke-linecap="round" stroke-width="3"/>
          </svg>
          Dispute
        </a>
        <a href="pesanan_disetujui.php" class="nav-pill-item">
          <svg class="nav-pill-icon" viewBox="0 0 24 24" fill="none">
            <polyline points="20 6 9 17 4 12" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          Disetujui
        </a>
      </nav>

      <div class="navbar-actions notif-dropdown-wrapper">
        <button type="button" class="notification-bell-btn" id="notifBellBtn" onclick="toggleNotificationDropdown(event)" aria-label="Notifikasi">
          <svg class="bell-icon" viewBox="0 0 24 24">
            <path d="M12 2a6 6 0 0 0-6 6v3.586l-.707.707A1 1 0 0 0 5 14h14a1 1 0 0 0 .707-1.707L18 11.586V8a6 6 0 0 0-6-6zM10 18a2 2 0 0 0 4 0h-4z"/>
          </svg>
          <span class="notification-badge-red" id="notifBadgeRed" style="display:none">0</span>
        </button>
        <div class="buyer-profile-wrapper">
          <div class="user-profile-capsule" onclick="toggleBuyerProfileDropdown(event)" role="button" tabindex="0" aria-haspopup="true" aria-expanded="false" title="Menu Pengguna">
            <div class="user-avatar-circle">AD</div>
            <span class="user-name-text">Buyer</span>
            <svg class="profile-dropdown-arrow" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </div>
          <div class="buyer-profile-dropdown" id="buyerProfileDropdown">
            <div class="buyer-dropdown-header">
              <div class="buyer-dropdown-name">Buyer</div>
              <div class="buyer-dropdown-role">Pembeli (Buyer)</div>
            </div>
            <a href="../profil.php" class="buyer-dropdown-item">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
              </svg>
              <span>Lihat Profil</span>
            </a>
            <a href="../logout.php" class="buyer-dropdown-item logout">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
              </svg>
              <span>Logout</span>
            </a>
          </div>
        </div>

        <!-- Notification Popover Card -->
        <div class="notif-dropdown" id="notifDropdown">
          <div class="notif-header">
            <span class="notif-title">Notifikasi</span>
            <button type="button" class="notif-mark-read" onclick="markAllAsRead(event)">Tandai semua dibaca</button>
          </div>

          <div class="notif-list" id="ddNotifList">
            <div class="notif-item"><div class="notif-content"><p class="notif-item-body">Memuat notifikasi…</p></div></div>
          </div>

          <div class="notif-footer">
            <a href="../notifikasi.php" class="notif-footer-link">Lihat Semua Notifikasi</a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="pesanan-container">

    <!-- 1. Status Pesanan Cards -->
    <h1 class="pesanan-section-title">Status Pesanan</h1>
    <div class="status-cards-grid">
      <div class="status-summary-card active-filter" onclick="filterByStatus('semua', this)">
        <span class="status-card-label">Semua</span>
        <span class="status-card-count" id="countSemua">—</span>
      </div>
      <div class="status-summary-card" onclick="filterByStatus('menunggu_konfirmasi', this)">
        <span class="status-card-label">Menunggu Konfirmasi</span>
        <span class="status-card-count" id="countMenungguKonfirmasi">—</span>
      </div>
      <div class="status-summary-card" onclick="filterByStatus('belum_bayar', this)">
        <span class="status-card-label">Belum Bayar</span>
        <span class="status-card-count" id="countBelumBayar">—</span>
      </div>
      <div class="status-summary-card" onclick="filterByStatus('dibayar', this)">
        <span class="status-card-label">Dibayar</span>
        <span class="status-card-count" id="countDibayar">—</span>
      </div>
      <div class="status-summary-card" onclick="filterByStatus('dikirim', this)">
        <span class="status-card-label">Dikirim</span>
        <span class="status-card-count" id="countDikirim">—</span>
      </div>
      <div class="status-summary-card" onclick="filterByStatus('selesai', this)">
        <span class="status-card-label">Selesai</span>
        <span class="status-card-count" id="countSelesai">—</span>
      </div>
    </div>

    <!-- 2. Pencarian & Filter -->
    <section class="filter-section">
      <h2 class="pesanan-section-title">Pencarian &amp; filter</h2>
      <div class="filter-bar">
        <div class="filter-input-wrap search-wrap">
          <svg class="filter-icon" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
          <input
            type="text"
            id="searchInput"
            class="filter-input"
            placeholder="cari order id/supplier"
            oninput="searchOrders()"
          >
        </div>
        <div class="filter-input-wrap date-wrap">
          <svg class="filter-icon" viewBox="0 0 24 24">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
          <input
            type="text"
            id="dateInput"
            class="filter-input"
            placeholder="filter tgl"
            onfocus="(this.type='date')"
            onblur="(this.type=this.value?'date':'text')"
            onchange="searchOrders()"
          >
        </div>
        <button type="button" class="filter-btn-cari" onclick="searchOrders()">
          cari
        </button>
      </div>
    </section>

    <!-- 3. Daftar Kartu Pesanan -->
    <section>
      <h2 class="pesanan-section-title">Daftar kartu pesanan</h2>

      <div id="ordersList">
        <p style="padding:1rem;">Memuat pesanan…</p>
      </div>
    </section>

  </main>

  <!-- Floating Navigation for Prototype Walkthrough -->

  <script>
    // Daftar pesanan asli dari database (API order/list). Mengganti kartu contoh statis.
    (function () {
      var list = document.getElementById('ordersList');
      function rp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
      // Penghitung status dihitung dari pesanan asli, bukan angka contoh.
      function updateCounts(orders) {
        var c = { semua: orders.length, menunggu_konfirmasi: 0, belum_bayar: 0, dibayar: 0, dikirim: 0, selesai: 0 };
        orders.forEach(function (o) {
          if (o.status === 'menunggu_konfirmasi') c.menunggu_konfirmasi++;
          if (o.status === 'menunggu_bayar') c.belum_bayar++;
          if (o.status === 'dibayar') c.dibayar++;
          if (o.status === 'dikirim') c.dikirim++;
          if (o.status === 'selesai') c.selesai++;
        });
        var ids = { semua: 'countSemua', menunggu_konfirmasi: 'countMenungguKonfirmasi', belum_bayar: 'countBelumBayar', dibayar: 'countDibayar', dikirim: 'countDikirim', selesai: 'countSelesai' };
        Object.keys(ids).forEach(function (k) { var el = document.getElementById(ids[k]); if (el) el.innerText = c[k]; });
      }
      // Kunci filter per status (dipakai atribut data-status di kartu).
      function filterKey(status) {
        if (status === 'menunggu_bayar') return 'belum_bayar';
        if (status === 'dikirim') return 'dikirim';
        if (status === 'selesai') return 'selesai';
        return status;
      }
      // Label status untuk badge kartu (bukan kode mentah database).
      function labelStatusKartu(status) {
        var peta = { menunggu_konfirmasi: 'Menunggu Konfirmasi', menunggu_bayar: 'Belum Bayar', dibayar: 'Dibayar', diproses: 'Diproses', dikirim: 'Dikirim', diterima: 'Diterima', selesai: 'Selesai', dibatalkan: 'Dibatalkan' };
        return peta[status] || status;
      }
      fetch('../../api/order/list.php')
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok || !res.data || !res.data.orders) { list.innerHTML = '<p style="padding:1rem;">Gagal memuat pesanan. Periksa koneksi atau login kembali.</p>'; return; }
          if (!res.data.orders.length) {
            updateCounts([]);
            list.innerHTML = '<p style="padding:1rem;">Belum ada pesanan. Buat pesanan dari halaman produk.</p>';
            return;
          }
          updateCounts(res.data.orders);
          list.innerHTML = res.data.orders.map(function (o) {
            return '<article class="order-card" data-status="' + filterKey(o.status) + '" data-supplier="' + (o.nama_perusahaan || '').replace(/"/g, '&quot;') + '" data-orderid="#' + o.id + '">'
              + '<div class="order-card-top">'
              + '<div class="order-meta-item" style="min-width:120px;"><span class="order-meta-label">tanggal :</span><span class="order-meta-value">' + (o.created_at || '-') + '</span></div>'
              + '<div class="order-meta-item" style="min-width:140px;"><span class="order-meta-label">order id :</span><span class="order-meta-value">#' + o.id + '</span></div>'
              + '<div class="order-meta-item" style="min-width:110px;"><span class="order-meta-label">status pesanan :</span><span class="order-status-badge">' + labelStatusKartu(o.status) + '</span></div>'
              + '</div>'
              + '<div class="order-card-middle"><div class="order-items-info">'
              + '<div class="order-item-col" style="min-width:170px;"><span class="order-item-label">produk :</span><span class="order-item-val">' + o.nama_produk + '</span></div>'
              + '<div class="order-item-col"><span class="order-item-label">jumlah :</span><span class="order-item-val">' + o.jumlah_kg + ' kg</span></div>'
              + '<div class="order-item-col"><span class="order-item-label">total bayar :</span><span class="order-item-val">' + rp(o.total_bayar) + '</span></div>'
              + '</div></div>'
              + '<div class="order-card-actions"><a href="../order_detail.php?id=' + o.id + '" class="btn-lihat-detail">Lihat Detail</a></div>'
              + '</article>';
          }).join('');
        })
        .catch(function () { list.innerHTML = '<p style="padding:1rem;">Gagal memuat pesanan. Periksa koneksi atau login kembali.</p>'; });
    })();
  </script>
  <script>
    let currentFilter = 'semua';

    function filterByStatus(status, cardEl) {
      currentFilter = status;
      document.querySelectorAll('.status-summary-card').forEach(el => el.classList.remove('active-filter'));
      cardEl.classList.add('active-filter');
      searchOrders();
    }

    function searchOrders() {
      const q = document.getElementById('searchInput').value.toLowerCase().trim();
      const cards = document.querySelectorAll('.order-card');

      cards.forEach(card => {
        const status = card.getAttribute('data-status');
        const supplier = (card.getAttribute('data-supplier') || '').toLowerCase();
        const orderId = (card.getAttribute('data-orderid') || '').toLowerCase();

        let matchesStatus = (currentFilter === 'semua') || (status === currentFilter);
        let matchesQuery = !q || supplier.includes(q) || orderId.includes(q);

        if (matchesStatus && matchesQuery) {
          card.style.display = 'block';
        } else {
          card.style.display = 'none';
        }
      });
    }

    function toggleNotificationDropdown(e) {
      if (e) e.stopPropagation();
      const dd = document.getElementById('notifDropdown');
      if (dd) {
        dd.classList.toggle('show');
      }
    }

    function markAllAsRead(e) {
      if (e) {
        e.preventDefault();
        e.stopPropagation();
      }
      // Simpan ke database supaya tidak kembali setelah muat ulang.
      fetch('../../api/notifikasi/tandai-dibaca.php', { method: 'POST' }).catch(function () {});
      const badgeRed = document.getElementById('notifBadgeRed');
      if (badgeRed) badgeRed.style.display = 'none';

      const badgeItem = document.getElementById('notifBadgeItem');
      if (badgeItem) badgeItem.style.display = 'none';

      document.querySelectorAll('.notif-item.unread').forEach(item => {
        item.classList.remove('unread');
      });
    }

    // ---- Dropdown lonceng dari API notifikasi (riwayat_status) ----
    (function () {
      var ddList = document.getElementById('ddNotifList');
      var badge = document.getElementById('notifBadgeRed');
      function escapeHtml(s) {
        return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
      }
      fetch('../../api/notifikasi.php')
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!ddList) return;
          if (!res || !res.ok || !res.data || !res.data.notifikasi || !res.data.notifikasi.length) {
            ddList.innerHTML = '<div class="notif-item"><div class="notif-content"><p class="notif-item-body">Belum ada notifikasi.</p></div></div>';
            if (badge) badge.style.display = 'none';
            return;
          }
          var items = res.data.notifikasi;
          ddList.innerHTML = items.slice(0, 3).map(function (n) {
            return '<a href="../order_detail.php?id=' + n.order_id + '" class="notif-item' + (n.dibaca ? '' : ' unread') + '">'
              + '<div class="notif-icon-circle green"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg></div>'
              + '<div class="notif-content"><div class="notif-item-top"><span class="notif-item-title">' + escapeHtml(n.judul) + '</span></div>'
              + '<p class="notif-item-body">' + escapeHtml(n.isi) + '</p></div></a>';
          }).join('');
          var belum = 0;
          items.forEach(function (n) { if (!n.dibaca) belum++; });
          if (badge) {
            if (belum > 0) {
              badge.innerText = belum;
              badge.style.display = '';
            } else {
              badge.style.display = 'none';
            }
          }
        })
        .catch(function () { /* biarkan placeholder bila API gagal */ });
    })();

    document.addEventListener('click', function (e) {
      const dd = document.getElementById('notifDropdown');
      const btn = document.getElementById('notifBellBtn');
      if (dd && dd.classList.contains('show')) {
        if (!dd.contains(e.target) && !btn.contains(e.target)) {
          dd.classList.remove('show');
        }
      }
    });
  </script>
  <script>
    // Avatar & nama dari user yang sedang login (bukan "AD" hardcode).
    (function () {
      fetch('../../api/auth/me.php').then(function (r) { return r.json(); }).then(function (res) {
        if (!res || !res.ok || !res.data || !res.data.nama) return;
        var nama = res.data.nama;
        var inisial = nama.trim().split(/\s+/).map(function (w) { return w.charAt(0); }).slice(0, 2).join('').toUpperCase();
        document.querySelectorAll('.user-avatar-circle, .ulasan-user-avatar, .pd-user-avatar').forEach(function (el) { el.textContent = inisial; });
        document.querySelectorAll('.user-name-text').forEach(function (el) { el.textContent = nama; });
      }).catch(function () {});
    })();
  </script>
  <script src="../../assets/js/buyer-profile.js"></script>
</body>
</html>
