<?php session_start(); ?>
﻿<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Staplr - Detail Pesanan</title>
  <link rel="stylesheet" href="../assets/css/styles.css?v=20261129">
  <style>
    /* ==========================================================================
       Detail Pesanan Specific Styles
       ========================================================================== */
    .dp-body {
      background-color: var(--bg-dashboard);
      min-height: 100vh;
      padding-bottom: 7rem;
    }

    .dp-container {
      max-width: 1100px;
      margin: 0 auto;
      padding: 2rem 2.5rem 0 2.5rem;
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
    }

    /* ===================== PROGRESS CARD ===================== */
    .dp-progress-card {
      background-color: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 14px;
      padding: 1.4rem 1.6rem;
    }

    .dp-progress-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      margin-bottom: 1.1rem;
    }

    .dp-progress-title {
      font-size: 1.05rem;
      font-weight: 800;
      color: #111827;
      margin-bottom: 0.2rem;
    }

    .dp-progress-sub {
      font-size: 0.82rem;
      color: #94a3b8;
    }

    .dp-saat-ini {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      font-size: 0.85rem;
      font-weight: 600;
      color: #64748b;
    }

    .dp-saat-ini svg {
      width: 15px;
      height: 15px;
      stroke: #94a3b8;
      stroke-width: 2;
      fill: none;
    }

    /* Step cards row */
    .dp-steps-row {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 0.75rem;
    }

    .dp-step-card {
      border-radius: 10px;
      padding: 0.8rem 1rem;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    /* Done (green) */
    .dp-step-card.done {
      background-color: #ecfdf5;
      border: 1.5px solid #a7f3d0;
    }

    /* Active (yellow) */
    .dp-step-card.active {
      background-color: #fffbeb;
      border: 1.5px solid #fde68a;
    }

    /* Pending (gray) */
    .dp-step-card.pending {
      background-color: #f8fafc;
      border: 1.5px solid #e5e7eb;
    }

    .dp-step-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    /* Checkmark circle */
    .dp-step-check {
      width: 26px;
      height: 26px;
      border-radius: 50%;
      background-color: #059669;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .dp-step-check svg {
      width: 13px;
      height: 13px;
      stroke: #ffffff;
      stroke-width: 2.8;
      fill: none;
    }

    /* Number circle */
    .dp-step-num {
      width: 26px;
      height: 26px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.82rem;
      font-weight: 800;
      flex-shrink: 0;
    }

    .dp-step-num.active-num {
      background-color: #f59e0b;
      color: #ffffff;
    }

    .dp-step-num.pending-num {
      background-color: #e5e7eb;
      color: #94a3b8;
    }

    /* Status label */
    .dp-step-status {
      font-size: 0.78rem;
      font-weight: 700;
    }

    .dp-step-status.selesai  { color: #059669; }
    .dp-step-status.aktif   { color: #d97706; }
    .dp-step-status.menunggu { color: #94a3b8; }
    .dp-step-status.batal   { color: #dc2626; }

    .dp-step-status.aktif::before {
      content: "● ";
      font-size: 0.6rem;
    }

    /* Step label */
    .dp-step-label {
      font-size: 0.95rem;
      font-weight: 800;
    }

    .dp-step-label.selesai-label  { color: #065f46; }
    .dp-step-label.aktif-label   { color: #92400e; }
    .dp-step-label.pending-label  { color: #94a3b8; }

    /* ===================== MIDDLE GRID ===================== */
    .dp-middle-grid {
      display: grid;
      grid-template-columns: 1fr 320px;
      gap: 1.25rem;
      align-items: start;
    }

    /* ---- Info Supplier Card ---- */
    .dp-info-card {
      background-color: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 14px;
      padding: 1.5rem 1.6rem;
    }

    .dp-info-title {
      font-size: 1.05rem;
      font-weight: 800;
      color: #111827;
      margin-bottom: 1.25rem;
    }

    .dp-info-row {
      margin-bottom: 1.1rem;
    }

    .dp-info-row:last-child {
      margin-bottom: 0;
    }

    .dp-info-label {
      font-size: 0.8rem;
      color: #94a3b8;
      font-weight: 500;
      margin-bottom: 0.25rem;
    }

    .dp-info-value {
      font-size: 1rem;
      font-weight: 700;
      color: #111827;
    }

    /* ---- Status Saat Ini Card ---- */
    .dp-status-card {
      background-color: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 14px;
      padding: 1.5rem 1.6rem;
    }

    .dp-status-title {
      font-size: 1rem;
      font-weight: 800;
      color: #111827;
      margin-bottom: 0.75rem;
    }

    .dp-status-state {
      font-size: 0.975rem;
      font-weight: 800;
      color: #111827;
      margin-bottom: 0.5rem;
    }

    .dp-status-desc {
      font-size: 0.875rem;
      color: #64748b;
      line-height: 1.6;
    }

    /* ===================== RINGKASAN CARD ===================== */
    .dp-ringkasan-card {
      background-color: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 14px;
      padding: 1.4rem 1.6rem;
    }

    .dp-ringkasan-title {
      font-size: 1.05rem;
      font-weight: 800;
      color: #111827;
      margin-bottom: 0.6rem;
    }

    .dp-ringkasan-value {
      font-size: 0.975rem;
      color: #374151;
      font-weight: 500;
    }

    /* ===================== BOTTOM ACTION BAR ===================== */
    .dp-action-bar {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background-color: #ffffff;
      border-top: 1px solid #e5e7eb;
      padding: 1rem 0;
      z-index: 50;
    }

    /* Top Nav Row */
    .dp-top-nav-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 0.25rem;
      gap: 1rem;
    }

    .dp-link-daftar-pesanan {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      font-size: 0.88rem;
      font-weight: 700;
      color: #152C4E;
      text-decoration: none;
      background-color: #ffffff;
      border: 1px solid #cbd5e1;
      padding: 0.5rem 1rem;
      border-radius: 8px;
      transition: all 0.2s ease;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .dp-link-daftar-pesanan:hover {
      background-color: #F0F4FF;
      border-color: #152C4E;
      color: #0F203A;
      transform: translateY(-1px);
    }

    .dp-link-daftar-pesanan svg {
      width: 16px;
      height: 16px;
      stroke: #152C4E;
      flex-shrink: 0;
    }

    .dp-order-id-badge {
      font-size: 0.82rem;
      font-weight: 700;
      color: #64748b;
      background-color: #f1f5f9;
      padding: 0.4rem 0.75rem;
      border-radius: 6px;
      border: 1px solid #e2e8f0;
    }

    .dp-action-bar-inner {
      max-width: 1100px;
      margin: 0 auto;
      padding: 0 2.5rem;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1rem;
    }

    .btn-daftar-pesanan {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.55rem;
      background-color: #ffffff;
      border: 1.5px solid #152C4E;
      color: #152C4E;
      padding: 1rem;
      border-radius: 12px;
      font-size: 0.95rem;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.2s ease;
      box-shadow: 0 2px 6px rgba(21, 44, 78, 0.06);
    }

    .btn-daftar-pesanan:hover {
      background-color: #F0F4FF;
      border-color: #0F203A;
      color: #0F203A;
      transform: translateY(-1px);
    }

    .btn-daftar-pesanan svg {
      width: 18px;
      height: 18px;
      stroke: #152C4E;
      stroke-width: 2;
      fill: none;
      flex-shrink: 0;
    }

    .btn-dispute {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      background-color: #ffffff;
      border: 1.5px solid #d1d5db;
      color: #374151;
      padding: 1rem;
      border-radius: 12px;
      font-size: 0.95rem;
      font-weight: 700;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }

    .btn-dispute:hover {
      background-color: #f8fafc;
    }

    .btn-dispute svg {
      width: 18px;
      height: 18px;
      stroke: #64748b;
      stroke-width: 1.8;
      fill: none;
    }

    .btn-konfirmasi-diterima {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.55rem;
      background-color: var(--primary-navy);
      border: none;
      color: #ffffff;
      padding: 1rem;
      border-radius: 12px;
      font-size: 0.95rem;
      font-weight: 700;
      cursor: pointer;
      transition: background-color 0.2s ease;
      box-shadow: 0 6px 18px rgba(21, 44, 78, 0.2);
    }

    .btn-konfirmasi-diterima:hover {
      background-color: var(--primary-navy-hover);
    }

    .btn-konfirmasi-diterima svg {
      width: 18px;
      height: 18px;
      stroke: #ffffff;
      stroke-width: 2.2;
      fill: none;
    }

    @media (max-width: 900px) {
      .dp-container {
        padding: 1.5rem 1.25rem 0 1.25rem;
      }
      .dp-steps-row {
        grid-template-columns: repeat(2, 1fr);
      }
      .dp-middle-grid {
        grid-template-columns: 1fr;
      }
      .dp-action-bar-inner {
        padding: 0 1.25rem;
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 480px) {
      .dp-steps-row {
        grid-template-columns: 1fr 1fr;
      }
      .dp-action-bar-inner {
        grid-template-columns: 1fr;
      }
    }
  
    /* ---- Bukti Pengiriman ---- */
    .dp-bukti-card {
      background: #fff;
      border: 1.5px solid #E5E7EB;
      border-radius: 14px;
      padding: 1.25rem 1.5rem;
      margin-top: 1.25rem;
    }
    .dp-bukti-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1rem;
    }
    .dp-bukti-title {
      font-size: 0.95rem;
      font-weight: 800;
      color: #152C4E;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .dp-bukti-badge {
      background: #DCFCE7;
      color: #15803D;
      font-size: 0.72rem;
      font-weight: 700;
      padding: 2px 9px;
      border-radius: 9999px;
    }
    .dp-bukti-meta {
      font-size: 0.8rem;
      color: #9CA3AF;
    }
    .dp-bukti-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
      gap: 0.75rem;
    }
    .dp-bukti-thumb {
      position: relative;
      border-radius: 10px;
      overflow: hidden;
      aspect-ratio: 4/3;
      cursor: pointer;
      border: 1.5px solid #E5E7EB;
      background: #F8FAFC;
      transition: transform 0.15s, box-shadow 0.15s;
    }
    .dp-bukti-thumb:hover {
      transform: scale(1.03);
      box-shadow: 0 4px 14px rgba(0,0,0,0.12);
    }
    .dp-bukti-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .dp-bukti-overlay {
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.15s;
    }
    .dp-bukti-thumb:hover .dp-bukti-overlay {
      background: rgba(0,0,0,0.28);
    }
    .dp-bukti-overlay svg {
      opacity: 0;
      transition: opacity 0.15s;
      color: #fff;
    }
    .dp-bukti-thumb:hover .dp-bukti-overlay svg {
      opacity: 1;
    }
    .dp-bukti-caption {
      font-size: 0.75rem;
      color: #6B7280;
      text-align: center;
      margin-top: 0.35rem;
    }
    /* Lightbox */
    .dp-lightbox {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.82);
      z-index: 9999;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 1rem;
    }
    .dp-lightbox.open {
      display: flex;
    }
    .dp-lightbox img {
      max-width: 90vw;
      max-height: 80vh;
      border-radius: 12px;
      box-shadow: 0 8px 40px rgba(0,0,0,0.5);
      object-fit: contain;
    }
    .dp-lightbox-caption {
      color: #fff;
      font-size: 0.9rem;
      opacity: 0.85;
    }
    /* Modal konfirmasi batal (pengganti confirm() native, yang tidak bisa
       diklik di browser otomatis dan menggantung halaman). */
    .dp-confirm {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.55);
      z-index: 9999;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }
    .dp-confirm.open {
      display: flex;
    }
    .dp-confirm-card {
      background: #fff;
      border-radius: 12px;
      padding: 1.25rem 1.5rem;
      max-width: 380px;
      width: 100%;
      box-shadow: 0 8px 40px rgba(0,0,0,0.35);
    }
    .dp-confirm-title {
      font-size: 1.05rem;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 0.5rem;
    }
    .dp-confirm-text {
      font-size: 0.9rem;
      color: #475569;
      margin: 0 0 1.25rem;
    }
    .dp-confirm-actions {
      display: flex;
      gap: 0.75rem;
      justify-content: flex-end;
    }
    .dp-confirm-btn {
      border: none;
      border-radius: 8px;
      padding: 0.55rem 1rem;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
    }
    .dp-confirm-btn.ya {
      background: #dc2626;
      color: #fff;
    }
    .dp-confirm-btn.tidak {
      background: #f1f5f9;
      color: #0f172a;
    }
    .dp-confirm-btn.bayar {
      background: #15803d;
      color: #fff;
    }
    /* Baris rincian di modal simulasi pembayaran. */
    .dp-sim-row {
      display: flex;
      justify-content: space-between;
      gap: 1rem;
      font-size: 0.92rem;
      color: #334155;
      padding: 0.3rem 0;
      border-bottom: 1px solid #f1f5f9;
    }
    .dp-sim-row:last-of-type {
      border-bottom: none;
    }
    .dp-sim-row b {
      color: #0f172a;
      text-align: right;
    }
    .dp-sim-note {
      font-size: 0.85rem;
      color: #64748b;
      margin: 0.75rem 0 0;
    }
    .dp-lightbox-close {
      position: absolute;
      top: 1.25rem;
      right: 1.5rem;
      background: rgba(255,255,255,0.15);
      border: none;
      color: #fff;
      font-size: 1.75rem;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      line-height: 1;
      transition: background 0.15s;
    }
    .dp-lightbox-close:hover { background: rgba(255,255,255,0.28); }
</style>
</head>
<body class="dp-body">

  <!-- Top Navigation Header -->
  <header class="detail-navbar">
    <a id="backLink" href="pembeli/order_list.php" class="back-btn-circle" aria-label="Kembali">
      <svg class="back-arrow-icon" viewBox="0 0 24 24" fill="none">
        <path d="M19 12H5M12 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </a>
    <h1 class="detail-page-heading">Detail Pesanan</h1>
    <div class="navbar-actions">
      <a href="notifikasi.php" class="notification-bell-btn" aria-label="Notifikasi" style="text-decoration:none">
        <svg class="bell-icon" viewBox="0 0 24 24">
          <path d="M12 2a6 6 0 0 0-6 6v3.586l-.707.707A1 1 0 0 0 5 14h14a1 1 0 0 0 .707-1.707L18 11.586V8a6 6 0 0 0-6-6zM10 18a2 2 0 0 0 4 0h-4z"/>
        </svg>
        <span class="notification-badge-red" id="notifBadgeRed" style="display:none"></span>
      </a>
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
          <a href="profil.php" class="buyer-dropdown-item">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
              <circle cx="12" cy="7" r="4"></circle>
            </svg>
            <span>Lihat Profil</span>
          </a>
          <a href="logout.php" class="buyer-dropdown-item logout">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
              <polyline points="16 17 21 12 16 7"></polyline>
              <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
            <span>Logout</span>
          </a>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <div class="dp-container">

    <!-- Top Navigation Row -->
    <div class="dp-top-nav-row">
      <span class="dp-order-id-badge" id="orderIdBadge">—</span>
    </div>

    <!-- Progres Pesanan -->
    <div class="dp-progress-card">
      <div class="dp-progress-header">
        <div>
          <div class="dp-progress-title">Progres Pesanan</div>
          <div class="dp-progress-sub">Tahapan pengiriman pesanan ini.</div>
        </div>
        <div class="dp-saat-ini">
          <svg viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 7v5l3 3" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span id="saatIniText">Saat ini: Menunggu Konfirmasi</span>
        </div>
      </div>

      <div class="dp-steps-row">

        <!-- Step 1 -->
        <div class="dp-step-card active" id="step1">
          <div class="dp-step-top">
            <div class="dp-step-num active-num">1</div>
            <span class="dp-step-status aktif">Aktif</span>
          </div>
          <div class="dp-step-label aktif-label">Menunggu Konfirmasi</div>
        </div>

        <!-- Step 2 -->
        <div class="dp-step-card pending" id="step2">
          <div class="dp-step-top">
            <div class="dp-step-num pending-num">2</div>
            <span class="dp-step-status menunggu">Menunggu</span>
          </div>
          <div class="dp-step-label pending-label">Menunggu Pembayaran</div>
        </div>

        <!-- Step 3 -->
        <div class="dp-step-card pending" id="step3">
          <div class="dp-step-top">
            <div class="dp-step-num pending-num">3</div>
            <span class="dp-step-status menunggu">Menunggu</span>
          </div>
          <div class="dp-step-label pending-label">Diproses</div>
        </div>

        <!-- Step 4 -->
        <div class="dp-step-card pending" id="step4">
          <div class="dp-step-top">
            <div class="dp-step-num pending-num">4</div>
            <span class="dp-step-status menunggu">Menunggu</span>
          </div>
          <div class="dp-step-label pending-label">Dikirim</div>
        </div>

        <!-- Step 5: Menunggu -->
        <div class="dp-step-card pending" id="step5">
          <div class="dp-step-top">
            <div class="dp-step-num pending-num">5</div>
            <span class="dp-step-status menunggu">Menunggu</span>
          </div>
          <div class="dp-step-label pending-label">Diterima</div>
        </div>

      </div>
    </div>

    <!-- Middle Grid -->
    <div class="dp-middle-grid">

      <!-- Informasi Supplier & Produk -->
      <div class="dp-info-card">
        <div class="dp-info-title">Informasi Supplier &amp; Produk</div>

        <div class="dp-info-row">
          <div class="dp-info-label">Supplier</div>
          <div class="dp-info-value" id="supplierName">—</div>
        </div>

        <div class="dp-info-row">
          <div class="dp-info-label">Produk</div>
          <div class="dp-info-value" id="productName">—</div>
        </div>

        <div class="dp-info-row">
          <div class="dp-info-label">Jumlah</div>
          <div class="dp-info-value" id="jumlahInfo">—</div>
        </div>

        <div class="dp-info-row">
          <div class="dp-info-label">Total Harga</div>
          <div class="dp-info-value" id="totalHarga">—</div>
        </div>
      </div>

      <!-- Status Saat Ini -->
      <div class="dp-status-card">
        <div class="dp-status-title">Status Saat Ini</div>
        <div class="dp-status-state">Memuat…</div>
        <div class="dp-status-desc">Memuat status pesanan…</div>
      </div>

      <!-- Bukti Pengiriman dari Penjual: hanya tampil kalau ada data pengiriman asli. -->
      <div class="dp-bukti-card" id="buktiCard" style="display:none;">
        <div class="dp-bukti-header">
          <div class="dp-bukti-title">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#15803D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="18" height="18" rx="2"/>
              <circle cx="8.5" cy="8.5" r="1.5"/>
              <polyline points="21 15 16 10 5 21"/>
            </svg>
            Bukti Pengiriman dari Penjual
          </div>
          <div class="dp-bukti-meta" id="buktiMeta">—</div>
        </div>
        <div class="dp-bukti-grid" style="grid-template-columns: 220px;">
          <div>
            <div class="dp-bukti-thumb" id="buktiFotoThumb">
              <img src="" alt="Bukti pengiriman" id="buktiFotoImg">
              <div class="dp-bukti-overlay">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                  <line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/>
                </svg>
              </div>
            </div>
            <div class="dp-bukti-caption">Foto bukti pengiriman</div>
          </div>
        </div>
      </div>

    </div>

      <!-- Ulasan Anda: hanya tampil kalau pesanan ini sudah diberi ulasan. -->
      <div class="dp-info-card" id="ulasanCard" style="display:none; margin-top:1.25rem;">
        <div class="dp-info-title">Ulasan Anda</div>
        <div class="dp-info-row">
          <div class="dp-info-label">Rating</div>
          <div class="dp-info-value" id="ulasanBintang">—</div>
        </div>
        <div class="dp-info-row">
          <div class="dp-info-label">Komentar</div>
          <div class="dp-info-value" id="ulasanTeks">—</div>
        </div>
      </div>

      <!-- Ditolak perusahaan: hanya tampil kalau pesanan ditolak dengan alasan. -->
      <div class="dp-info-card" id="tolakCard" style="display:none; margin-top:1.25rem;">
        <div class="dp-info-title">Ditolak Perusahaan</div>
        <div class="dp-info-row">
          <div class="dp-info-label">Alasan</div>
          <div class="dp-info-value" id="tolakAlasan">—</div>
        </div>
        <div class="dp-info-row">
          <div class="dp-info-label">Ajukan ulang</div>
          <div class="dp-info-value">Perbaiki pesanan sesuai saran perusahaan, lalu ajukan lagi.</div>
        </div>
        <div style="margin-top:0.75rem;">
          <a href="#" class="btn-konfirmasi-diterima" id="btnAjukanUlang" style="text-decoration:none;">Ajukan Ulang Pesanan</a>
        </div>
      </div>

    <!-- Ringkasan Pembayaran -->
    <div style="display: grid; grid-template-columns: 1fr 320px; gap: 1.25rem;">
      <div class="dp-ringkasan-card">
        <div class="dp-ringkasan-title">Ringkasan Pembayaran</div>
        <div class="dp-ringkasan-value" id="ringkasanValue">—</div>
        <div class="dp-ringkasan-value" id="ringkasanInvoice" style="display:none">—</div>
        <button class="btn-konfirmasi-diterima" id="btnDownloadInvoice" style="display:none; margin-top:0.8rem;" onclick="downloadInvoice()">Download Invoice</button>
      </div>
      <!-- Spacer to align with right column above -->
      <div></div>
    </div>

    <!-- Riwayat Status Pesanan (diisi dari API order/detail.php; tampil hanya bila dibuka dengan ?id=) -->
    <div class="dp-ringkasan-card" id="riwayatCard" style="display:none">
      <div class="dp-ringkasan-title">Riwayat Status</div>
      <div id="riwayatList"></div>
    </div>

  </div>

  <!-- Bottom Action Bar -->
  <div class="dp-action-bar">
    <div class="dp-action-bar-inner">
      <button class="btn-dispute" onclick="ajukanDispute()">
        <svg viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="9"/>
          <line x1="12" y1="8" x2="12" y2="12" stroke-linecap="round"/>
          <circle cx="12" cy="16" r="0.5" fill="#64748b" stroke="none"/>
        </svg>
        Ajukan Dispute
      </button>
      <button class="btn-konfirmasi-diterima" id="btnTerima" style="display:none" onclick="konfirmasiDiterima()">
        <svg viewBox="0 0 24 24">
          <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/>
          <path d="M8 12l3 3 5-5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Konfirmasi Diterima
      </button>
      <button class="btn-konfirmasi-diterima" id="btnBayar" style="display:none" onclick="bayarPesanan()">
        Bayar Sekarang
      </button>
      <button class="btn-dispute" id="btnBatalkan" style="display:none" onclick="batalkanPesanan()">
        Batalkan Pesanan
      </button>
      <button class="btn-konfirmasi-diterima" id="btnKonfirmasi" style="display:none" onclick="konfirmasiPesanan()">
        Konfirmasi Pesanan
      </button>
      <button class="btn-dispute" id="btnTolak" style="display:none" onclick="bukaModalTolakDetail()">
        Tolak Pesanan
      </button>
      <button class="btn-konfirmasi-diterima" id="btnUlasan" style="display:none" onclick="beriUlasan()">
        Beri Ulasan
      </button>
    </div>
  </div>

  <!-- Floating Navigation -->

  <script>
    const urlParams   = new URLSearchParams(window.location.search);
    const orderIdParam = urlParams.get('id');
    // Nilai diisi dari API (?id=); tanpa id, biarkan '—'.
    // Progres pesanan mengikuti status asli dari database.
    // Tahapan: 0 Menunggu Konfirmasi, 1 Menunggu Pembayaran, 2 Diproses, 3 Dikirim, 4 Diterima.
    function updateProgress(status) {
      var labelStatus = { menunggu_konfirmasi: 'Menunggu Konfirmasi', menunggu_bayar: 'Menunggu Pembayaran', dibayar: 'Dibayar', diproses: 'Diproses', dikirim: 'Dikirim', diterima: 'Diterima', selesai: 'Selesai', dibatalkan: 'Dibatalkan' };
      var tahap = { menunggu_konfirmasi: 0, menunggu_bayar: 1, dibayar: 2, diproses: 2, dikirim: 3, diterima: 4, selesai: 5, dibatalkan: -1 };
      var cur = (tahap[status] !== undefined) ? tahap[status] : 0;
      var saatIni = document.getElementById('saatIniText');
      if (saatIni) saatIni.innerText = 'Saat ini: ' + (labelStatus[status] || status);
      var checkSvg = '<div class="dp-step-check"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/></svg></div>';
      for (var i = 1; i <= 5; i++) {
        var card = document.getElementById('step' + i);
        if (!card) continue;
        var top = card.querySelector('.dp-step-top');
        var label = card.querySelector('.dp-step-label');
        if (cur === -1) {
          // Pesanan dibatalkan: semua tahap berhenti dan ditandai Dibatalkan.
          card.className = 'dp-step-card pending';
          if (top) top.innerHTML = '<div class="dp-step-num pending-num">' + i + '</div><span class="dp-step-status batal">Dibatalkan</span>';
          if (label) label.className = 'dp-step-label pending-label';
        } else if (i > cur + 1) {
          card.className = 'dp-step-card pending';
          if (top) top.innerHTML = '<div class="dp-step-num pending-num">' + i + '</div><span class="dp-step-status menunggu">Menunggu</span>';
          if (label) label.className = 'dp-step-label pending-label';
        } else if (i === cur + 1 && cur < 5) {
          card.className = 'dp-step-card active';
          if (top) top.innerHTML = '<div class="dp-step-num active-num">' + i + '</div><span class="dp-step-status aktif">Aktif</span>';
          if (label) label.className = 'dp-step-label aktif-label';
        } else {
          card.className = 'dp-step-card done';
          if (top) top.innerHTML = checkSvg + '<span class="dp-step-status selesai">Selesai</span>';
          if (label) label.className = 'dp-step-label selesai-label';
        }
      }
    }

    // Peran yang login (dari me.php) — tombol aksi pembeli (Bayar, Batalkan,
    // Konfirmasi Diterima, Ulasan, Ajukan Dispute) hanya tampil untuk pembeli.
    // Peran diambil dulu, baru data pesanan dimuat, supaya tombol itu tidak
    // sempat tampil saat halaman dibuka admin/perusahaan.
    var peranLogin = 'pembeli';
    // Data pesanan yang sedang dibuka + apakah pembayaran di server ini
    // berjalan mode simulasi (DEMO_MODE=true, tanpa kunci Xendit).
    var detailOrder = null;
    var dpBayarSimulasi = false;
    // Kalau dibuka dengan ?id=, ambil order asli dari database.
    function muatDetailPesanan() {
      if (!orderIdParam) return;
      fetch('../api/order/detail.php?id=' + encodeURIComponent(orderIdParam))
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok) return;
          var o = res.data.order;
          detailOrder = o;
          dpBayarSimulasi = res.data.bayar_simulasi === true;
          var labelStatusDetail = { menunggu_konfirmasi: 'Menunggu Konfirmasi', menunggu_bayar: 'Menunggu Pembayaran', dibayar: 'Dibayar', diproses: 'Diproses', dikirim: 'Dikirim', diterima: 'Diterima', selesai: 'Selesai', dibatalkan: 'Dibatalkan' };
          updateProgress(o.status);
          var badge = document.getElementById('orderIdBadge');
          if (badge) badge.innerText = '#' + o.id;
          document.getElementById('supplierName').innerText = o.nama_perusahaan || '—';
          document.getElementById('productName').innerText = o.nama_produk;
          document.getElementById('jumlahInfo').innerText = o.jumlah_kg + ' kg @ Rp ' + Number(o.harga_satuan).toLocaleString('id-ID') + ' / kg';
          document.getElementById('totalHarga').innerText = 'Rp ' + Number(o.total_bayar).toLocaleString('id-ID');
          document.getElementById('ringkasanValue').innerText = 'Rp ' + Number(o.total_bayar).toLocaleString('id-ID') + ' [' + (labelStatusDetail[o.status] || o.status) + ']';
          // Nomor invoice + tombol download: tampil hanya setelah pesanan
          // dibayar (dibayar / diproses / dikirim / diterima / selesai).
          var sudahBayar = ['dibayar', 'diproses', 'dikirim', 'diterima', 'selesai'].indexOf(o.status) !== -1;
          var invoiceEl = document.getElementById('ringkasanInvoice');
          if (invoiceEl) {
            if (sudahBayar && o.nomor_invoice) {
              invoiceEl.innerText = 'Nomor Invoice: ' + o.nomor_invoice;
              invoiceEl.style.display = '';
            } else {
              invoiceEl.style.display = 'none';
            }
          }
          var btnInvoice = document.getElementById('btnDownloadInvoice');
          if (btnInvoice) btnInvoice.style.display = (sudahBayar && o.nomor_invoice) ? '' : 'none';
          var stateEl = document.querySelector('.dp-status-state');
          if (stateEl) stateEl.innerText = 'Status: ' + (labelStatusDetail[o.status] || o.status);
          var descEl = document.querySelector('.dp-status-desc');
          if (descEl) descEl.innerText = 'Pesanan #' + o.id + ' — ' + o.nama_produk + ' (' + o.jumlah_kg + ' kg). Total bayar Rp ' + Number(o.total_bayar).toLocaleString('id-ID') + '. Fee platform Rp ' + Number(o.fee).toLocaleString('id-ID') + ' dipotong dari dana perusahaan.';
          var btnBayar = document.getElementById('btnBayar');
          var btnBatal = document.getElementById('btnBatalkan');
          var btnTerima = document.getElementById('btnTerima');
          if (btnBayar && peranLogin === 'pembeli' && o.status === 'menunggu_bayar') btnBayar.style.display = '';
          if (btnBatal && peranLogin === 'pembeli' && (o.status === 'menunggu_konfirmasi' || o.status === 'menunggu_bayar' || o.status === 'dibayar')) btnBatal.style.display = '';
          if (btnTerima && peranLogin === 'pembeli' && (o.status === 'dikirim' || o.status === 'diterima')) btnTerima.style.display = '';
          var btnKonfirmasi = document.getElementById('btnKonfirmasi');
          var btnTolak = document.getElementById('btnTolak');
          if (btnKonfirmasi && peranLogin === 'perusahaan' && o.status === 'menunggu_konfirmasi') btnKonfirmasi.style.display = '';
          if (btnTolak && peranLogin === 'perusahaan' && o.status === 'menunggu_konfirmasi') btnTolak.style.display = '';
          // Ditolak perusahaan: tampilkan alasan + tombol ajukan ulang
          // (hanya bila penolakan tercatat di permintaan, bukan batal pembeli).
          var tolakCard = document.getElementById('tolakCard');
          if (tolakCard) {
            var alasanTolak = o.alasan_penolakan || o.alasan_batal || '';
            if (o.status === 'dibatalkan' && o.alasan_penolakan && peranLogin === 'pembeli') {
              document.getElementById('tolakAlasan').innerText = alasanTolak;
              var btnUlang = document.getElementById('btnAjukanUlang');
              if (btnUlang) btnUlang.href = 'pembeli/checkout.php?id=' + encodeURIComponent(o.produk_id) + '&qty=' + encodeURIComponent(o.jumlah_kg);
              tolakCard.style.display = '';
            } else {
              tolakCard.style.display = 'none';
            }
          }
          var sudahUlas = o.rating !== null && o.rating !== undefined;
          var btnUlasan = document.getElementById('btnUlasan');
          if (btnUlasan && peranLogin === 'pembeli' && o.status === 'selesai' && !sudahUlas) btnUlasan.style.display = '';
          // Ulasan yang sudah tersimpan: tampilkan di kartu, tombol disembunyikan.
          var ulasanCard = document.getElementById('ulasanCard');
          if (ulasanCard) {
            if (sudahUlas) {
              var bintang = '★'.repeat(o.rating) + '☆'.repeat(5 - o.rating);
              document.getElementById('ulasanBintang').innerText = bintang + ' (' + o.rating + '/5)';
              document.getElementById('ulasanTeks').innerText = o.ulasan ? o.ulasan : 'Tanpa komentar.';
              ulasanCard.style.display = '';
            } else {
              ulasanCard.style.display = 'none';
            }
          }
          // Bukti pengiriman berupa foto (wajib saat kirim): kartu hanya
          // tampil kalau ada foto bukti asli.
          var buktiCard = document.getElementById('buktiCard');
          var buktiMeta = document.getElementById('buktiMeta');
          if (buktiCard) {
            if (o.foto_bukti) {
              var srcFoto = '../' + o.foto_bukti;
              var imgFoto = document.getElementById('buktiFotoImg');
              if (imgFoto) imgFoto.src = srcFoto;
              var thumbFoto = document.getElementById('buktiFotoThumb');
              if (thumbFoto) thumbFoto.onclick = function () { bukaLightbox(srcFoto, 'Foto bukti pengiriman'); };
              var meta = [o.jasa_kirim ? o.jasa_kirim : 'Dikirim langsung oleh perusahaan'];
              if (o.resi) meta.push('No. Resi: ' + o.resi);
              if (o.tanggal_kirim) meta.push('Dikirim: ' + new Date(o.tanggal_kirim + 'T00:00:00').toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }));
              if (buktiMeta) buktiMeta.innerText = meta.join(' · ');
              buktiCard.style.display = '';
            } else {
              buktiCard.style.display = 'none';
            }
          }
          // Riwayat status dari API (field: status_lama, status_baru, created_at).
          var riwayat = res.data.riwayat || [];
          var riwayatCard = document.getElementById('riwayatCard');
          var riwayatList = document.getElementById('riwayatList');
          if (riwayatCard && riwayatList) {
            var labelStatus = { menunggu_konfirmasi: 'Menunggu Konfirmasi', menunggu_bayar: 'Menunggu Pembayaran', dibayar: 'Dibayar', diproses: 'Diproses', dikirim: 'Dikirim', diterima: 'Diterima', selesai: 'Selesai', dibatalkan: 'Dibatalkan' };
            if (riwayat.length === 0) {
              riwayatList.innerHTML = '<div class="dp-info-row"><div class="dp-info-value">Belum ada riwayat perubahan status.</div></div>';
            } else {
              riwayatList.innerHTML = riwayat.map(function (r) {
                var lama = r.status_lama ? (labelStatus[r.status_lama] || r.status_lama) : 'Baru dibuat';
                var baru = labelStatus[r.status_baru] || r.status_baru;
                var waktu = r.created_at ? new Date(r.created_at.replace(' ', 'T')).toLocaleString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '';
                return '<div class="dp-info-row"><div class="dp-info-label">' + waktu + '</div><div class="dp-info-value">' + lama + ' &rarr; ' + baru + '</div></div>';
              }).join('');
            }
            riwayatCard.style.display = 'block';
          }
        })
        .catch(function () { /* biarkan tampilan statis kalau API gagal */ });
    }
    // Ambil peran dulu, baru muat data pesanan. Bukan pembeli: sembunyikan
    // tombol Ajukan Dispute dan arahkan tombol kembali ke halaman perannya.
    fetch('../api/auth/me.php').then(function (r) { return r.json(); }).then(function (res) {
      if (res && res.ok && res.data && res.data.role) peranLogin = res.data.role;
      if (peranLogin !== 'pembeli') {
        var btnDispute = document.querySelector('button[onclick="ajukanDispute()"]');
        if (btnDispute) btnDispute.style.display = 'none';
        var bl = document.getElementById('backLink');
        if (bl) bl.href = peranLogin === 'admin' ? 'admin/riwayat.php' : 'perusahaan/dashboard_perusahaan.php';
      }
    }).catch(function () {}).then(function () { muatDetailPesanan(); });

    // Back link — satu tombol kembali. Klik mengutamakan history.back();
    // kalau tidak ada riwayat, pakai href tombol (sudah diisi sesuai peran
    // di atas: admin ke riwayat, perusahaan ke dashboard, pembeli ke daftar).
    var dpesBackBtn = document.getElementById('backLink');
    if (dpesBackBtn) {
      dpesBackBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (window.history.length > 1) {
          window.history.back();
        } else if (document.referrer && document.referrer !== window.location.href) {
          window.location.href = document.referrer;
        } else {
          window.location.href = dpesBackBtn.href;
        }
      });
    }

    // Actions
    function beriUlasan() {
      window.location.href = 'pembeli/ulasan.php?order_id=' + encodeURIComponent(orderIdParam);
    }

    function ajukanDispute() {
      if (!orderIdParam) {
        alert('Buka halaman ini dari Daftar Pesanan.');
        return;
      }
      window.location.href = 'pengajuan_dispute.php?order_id=' + encodeURIComponent(orderIdParam);
    }

    function bayarPesanan() {
      if (!orderIdParam) return;
      // Mode demo: tampilkan dulu modal simulasi + invoice, bayar baru jalan
      // saat pembeli menekan "Bayar (Simulasi)". Mode Xendit: langsung ke
      // bayar.php (redirect ke halaman invoice Xendit).
      if (dpBayarSimulasi && detailOrder) {
        bukaModalSimulasiBayar();
        return;
      }
      kirimBayar();
    }

    function bukaModalSimulasiBayar() {
      var o = detailOrder;
      if (!o) return;
      document.getElementById('simInvoice').innerText = o.nomor_invoice || '—';
      document.getElementById('simProduk').innerText = o.nama_produk || '—';
      document.getElementById('simJumlah').innerText = o.jumlah_kg + ' kg @ Rp ' + Number(o.harga_satuan).toLocaleString('id-ID') + ' / kg';
      document.getElementById('simTotal').innerText = 'Rp ' + Number(o.total_bayar).toLocaleString('id-ID');
      var modal = document.getElementById('dpSimulasiBayar');
      if (modal) modal.classList.add('open');
    }

    function tutupModalSimulasiBayar() {
      var modal = document.getElementById('dpSimulasiBayar');
      if (modal) modal.classList.remove('open');
    }

    function kirimSimulasiBayar() {
      tutupModalSimulasiBayar();
      kirimBayar();
    }

    function kirimBayar() {
      if (!orderIdParam) return;
      var btn = document.getElementById('btnBayar');
      if (btn) btn.disabled = true;
      fetch('../api/order/bayar.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ order_id: Number(orderIdParam) })
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok) { alert(res.error || 'Pembayaran gagal.'); if (btn) btn.disabled = false; return; }
          if (res.data && res.data.invoice_url) { window.location.href = res.data.invoice_url; return; }
          window.location.reload();
        })
        .catch(function () { alert('Gagal menghubungi server.'); if (btn) btn.disabled = false; });
    }

    // Unduh invoice sebagai file HTML mandiri (bisa dibuka di browser dan
    // disimpan sebagai PDF lewat menu print browser). Data diambil dari
    // detailOrder yang sudah dimuat halaman ini, tanpa panggilan API baru.
    function downloadInvoice() {
      var o = detailOrder;
      if (!o || !o.nomor_invoice) return;
      function esc(s) {
        return String(s === null || s === undefined ? '' : s)
          .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
      }
      function rp(n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID'); }
      var labelStatus = { dibayar: 'Dibayar', diproses: 'Diproses', dikirim: 'Dikirim', diterima: 'Diterima', selesai: 'Selesai' };
      var namaFile = 'Invoice-' + String(o.nomor_invoice).replace(/[^A-Za-z0-9._-]/g, '') + '.html';
      var html = '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">'
        + '<title>Invoice ' + esc(o.nomor_invoice) + ' - Staplr</title>'
        + '<style>body{font-family:Arial,Helvetica,sans-serif;color:#111827;margin:40px auto;max-width:640px;padding:0 20px;}'
        + 'h1{font-size:22px;margin:0 0 4px;}p{margin:4px 0;color:#374151;}'
        + 'table{width:100%;border-collapse:collapse;margin:20px 0;}th,td{border:1px solid #d1d5db;padding:8px 10px;text-align:left;font-size:14px;}'
        + 'th{background:#f3f4f6;}td.num,th.num{text-align:right;}.total{font-weight:700;}'
        + '.note{font-size:12px;color:#6b7280;margin-top:24px;}</style></head><body>'
        + '<h1>Invoice Pembayaran</h1><p><b>Staplr</b> - Platform pasokan sembako berbasis escrow</p>'
        + '<p>Nomor Invoice: <b>' + esc(o.nomor_invoice) + '</b><br>'
        + 'Tanggal Pesanan: ' + esc(o.created_at || '-') + '<br>'
        + 'Status: ' + esc(labelStatus[o.status] || o.status) + '</p>'
        + '<p>Pembeli: ' + esc(o.nama_buyer || '-') + '<br>'
        + 'Perusahaan: ' + esc(o.nama_perusahaan || '-') + '</p>'
        + '<table><tr><th>Produk</th><th class="num">Jumlah</th><th class="num">Harga / kg</th><th class="num">Subtotal</th></tr>'
        + '<tr><td>' + esc(o.nama_produk) + '</td><td class="num">' + esc(o.jumlah_kg) + ' kg</td>'
        + '<td class="num">' + rp(o.harga_satuan) + '</td><td class="num">' + rp(o.total_bayar) + '</td></tr></table>'
        + '<p class="total">Total Bayar: ' + rp(o.total_bayar) + '</p>'
        + '<p>Fee platform ' + rp(o.fee) + ' dipotong dari dana perusahaan.</p>'
        + '<p class="note">Dokumen ini dibuat otomatis oleh Staplr sebagai bukti pembayaran pesanan #' + esc(o.id) + '.</p>'
        + '</body></html>';
      var blob = new Blob([html], { type: 'text/html;charset=utf-8' });
      var url = URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = url;
      a.download = namaFile;
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
    }

    function batalkanPesanan() {
      if (!orderIdParam) return;
      // Buka modal konfirmasi (bukan confirm() native).
      var modal = document.getElementById('dpConfirmBatal');
      if (modal) modal.classList.add('open');
    }

    function tutupConfirmBatal() {
      var modal = document.getElementById('dpConfirmBatal');
      if (modal) modal.classList.remove('open');
    }

    function konfirmasiBatalYa() {
      if (!orderIdParam) return;
      tutupConfirmBatal();
      fetch('../api/order/batal.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ order_id: Number(orderIdParam), alasan: 'Dibatalkan pembeli' })
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok) { alert(res.error || 'Pembatalan gagal.'); return; }
          window.location.reload();
        })
        .catch(function () { alert('Gagal menghubungi server.'); });
    }

    function konfirmasiPesanan() {
      if (!orderIdParam) return;
      fetch('../api/order/konfirmasi.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ order_id: Number(orderIdParam), aksi: 'setuju' })
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok) { alert(res.error || 'Konfirmasi gagal.'); return; }
          window.location.reload();
        })
        .catch(function () { alert('Gagal menghubungi server.'); });
    }

    function bukaModalTolakDetail() {
      var input = document.getElementById('inputAlasanTolakDetail');
      if (input) input.value = '';
      var modal = document.getElementById('dpTolakModal');
      if (modal) modal.classList.add('open');
    }

    function tutupModalTolakDetail() {
      var modal = document.getElementById('dpTolakModal');
      if (modal) modal.classList.remove('open');
    }

    function kirimTolakDetail() {
      if (!orderIdParam) return;
      var input = document.getElementById('inputAlasanTolakDetail');
      var alasan = input ? input.value.trim() : '';
      if (!alasan) { alert('Tulis alasan penolakan dulu.'); return; }
      tutupModalTolakDetail();
      fetch('../api/order/konfirmasi.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ order_id: Number(orderIdParam), aksi: 'tolak', alasan: alasan })
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok) { alert(res.error || 'Penolakan gagal.'); return; }
          window.location.reload();
        })
        .catch(function () { alert('Gagal menghubungi server.'); });
    }

    function konfirmasiDiterima() {
      if (!orderIdParam) return;
      fetch('../api/order/terima.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ order_id: Number(orderIdParam) })
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok) { alert(res.error || 'Konfirmasi gagal.'); return; }
          window.location.reload();
        })
        .catch(function () { alert('Gagal menghubungi server.'); });
    }
  
    // ---- Lightbox Bukti Pengiriman ----
    function bukaLightbox(src, caption) {
      const lb = document.getElementById("dpLightbox");
      const img = document.getElementById("dpLightboxImg");
      const cap = document.getElementById("dpLightboxCaption");
      img.src = src;
      // fallback jika src lokal tidak ada
      img.onerror = function() {
        this.src = "https://placehold.co/800x600/e2e8f0/6b7a99?text=Bukti+Pengiriman";
      };
      cap.textContent = caption;
      lb.classList.add("open");
      document.body.style.overflow = "hidden";
    }
    function tutupLightbox() {
      document.getElementById("dpLightbox").classList.remove("open");
      document.body.style.overflow = "";
    }
    document.addEventListener("keydown", function(e) {
      if (e.key === "Escape") tutupLightbox();
    });
</script>

  <!-- Lightbox Bukti Pengiriman -->
  <div class="dp-lightbox" id="dpLightbox" onclick="tutupLightbox()">
    <button class="dp-lightbox-close" onclick="tutupLightbox()" aria-label="Tutup">&times;</button>
    <img id="dpLightboxImg" src="" alt="Bukti Pengiriman">
    <div class="dp-lightbox-caption" id="dpLightboxCaption"></div>
  </div>

  <!-- Modal Konfirmasi Batalkan Pesanan -->
  <div class="dp-confirm" id="dpConfirmBatal" onclick="if (event.target === this) tutupConfirmBatal()">
    <div class="dp-confirm-card">
      <div class="dp-confirm-title">Batalkan pesanan ini?</div>
      <p class="dp-confirm-text">Pesanan yang sudah dibayar akan direfund ke rekening pembeli. Tindakan ini tidak bisa dibatalkan.</p>
      <div class="dp-confirm-actions">
        <button type="button" class="dp-confirm-btn tidak" onclick="tutupConfirmBatal()">Tidak</button>
        <button type="button" class="dp-confirm-btn ya" onclick="konfirmasiBatalYa()">Ya, batalkan</button>
      </div>
    </div>
  </div>
  <div class="dp-confirm" id="dpSimulasiBayar" onclick="if (event.target === this) tutupModalSimulasiBayar()">
    <div class="dp-confirm-card">
      <div class="dp-confirm-title">Simulasi Pembayaran</div>
      <div class="dp-sim-row"><span>Nomor Invoice</span><b id="simInvoice">—</b></div>
      <div class="dp-sim-row"><span>Produk</span><b id="simProduk">—</b></div>
      <div class="dp-sim-row"><span>Jumlah</span><b id="simJumlah">—</b></div>
      <div class="dp-sim-row"><span>Total Bayar</span><b id="simTotal">—</b></div>
      <p class="dp-sim-note">Mode Demo — ini hanya simulasi, tidak ada uang sungguhan yang berpindah.</p>
      <div class="dp-confirm-actions" style="margin-top:1rem">
        <button type="button" class="dp-confirm-btn tidak" onclick="tutupModalSimulasiBayar()">Batal</button>
        <button type="button" class="dp-confirm-btn bayar" onclick="kirimSimulasiBayar()">Bayar (Simulasi)</button>
      </div>
    </div>
  </div>
  <div class="dp-confirm" id="dpTolakModal" onclick="if (event.target === this) tutupModalTolakDetail()">
    <div class="dp-confirm-card">
      <div class="dp-confirm-title">Tolak pesanan ini?</div>
      <p class="dp-confirm-text">Tulis alasan penolakan supaya pembeli bisa mengajukan ulang sesuai saran perusahaan.</p>
      <textarea id="inputAlasanTolakDetail" rows="3" required placeholder="Contoh: Stok telur ayam ras habis minggu ini, silakan pesan telur ayam kampung atau coba lagi minggu depan." style="width:100%; box-sizing:border-box; padding:0.6rem 0.75rem; border:1.5px solid #E2E8F0; border-radius:10px; font-family:inherit; font-size:0.92rem; margin-bottom:0.9rem;"></textarea>
      <div class="dp-confirm-actions">
        <button type="button" class="dp-confirm-btn tidak" onclick="tutupModalTolakDetail()">Batal</button>
        <button type="button" class="dp-confirm-btn ya" onclick="kirimTolakDetail()">Ya, tolak</button>
      </div>
    </div>
  </div>
  <script>
    // Badge lonceng asli: jumlah notifikasi belum dibaca dari API.
    (function () {
      var badge = document.getElementById('notifBadgeRed');
      if (!badge) return;
      fetch('../api/notifikasi.php').then(function (r) { return r.json(); }).then(function (res) {
        if (!res || !res.ok || !res.data || !res.data.notifikasi) return;
        var belum = 0;
        res.data.notifikasi.forEach(function (n) { if (!n.dibaca) belum++; });
        if (belum > 0) { badge.textContent = belum; badge.style.display = ''; }
      }).catch(function () {});
    })();
  </script>
  <script>
    // Avatar & nama dari user yang sedang login (bukan "AD" hardcode).
    (function () {
      fetch('../api/auth/me.php').then(function (r) { return r.json(); }).then(function (res) {
        if (!res || !res.ok || !res.data || !res.data.nama) return;
        var nama = res.data.nama;
        var inisial = nama.trim().split(/\s+/).map(function (w) { return w.charAt(0); }).slice(0, 2).join('').toUpperCase();
        document.querySelectorAll('.user-avatar-circle, .ulasan-user-avatar, .pd-user-avatar').forEach(function (el) { el.textContent = inisial; });
        document.querySelectorAll('.user-name-text').forEach(function (el) { el.textContent = nama; });
        // Label peran di dropdown jangan hardcode "Pembeli (Buyer)".
        var peran = res.data.role || '';
        var labelPeran = peran === 'admin' ? 'Admin' : (peran === 'perusahaan' ? 'Perusahaan' : 'Pembeli (Buyer)');
        document.querySelectorAll('.buyer-dropdown-name').forEach(function (el) { el.textContent = nama; });
        document.querySelectorAll('.buyer-dropdown-role').forEach(function (el) { el.textContent = labelPeran; });
      }).catch(function () {});
    })();
  </script>
  <script src="../assets/js/buyer-profile.js"></script>
</body>
</html>
