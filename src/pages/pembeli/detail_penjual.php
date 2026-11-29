<?php session_start(); ?>
﻿<!DOCTYPE html>
<html lang="id">
<head>
  <script src="../../assets/js/buyer-guard.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Staplr - Detail Penjual</title>
  <link rel="stylesheet" href="../../assets/css/styles.css?v=20261129">
  <style>
    /* ── Dropdown Filter Fungsional ── */
    .dropdown-filter {
      position: relative;
      cursor: pointer;
      user-select: none;
    }
    .dropdown-filter svg {
      transition: transform 0.2s ease;
      flex-shrink: 0;
    }
    .dropdown-filter.dd-open svg {
      transform: rotate(180deg);
    }
    .dropdown-menu {
      display: none;
      position: absolute;
      top: calc(100% + 6px);
      left: 0;
      min-width: 160px;
      background: #ffffff;
      border: 1.5px solid #E2E8F0;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
      z-index: 999;
      padding: 0.4rem 0;
      list-style: none;
      margin: 0;
    }
    .dropdown-menu.open {
      display: block;
    }
    .dropdown-menu li {
      padding: 0.6rem 1.1rem;
      font-size: 0.85rem;
      font-weight: 500;
      color: #374151;
      cursor: pointer;
      transition: background 0.12s;
    }
    .dropdown-menu li:hover {
      background: #F0F4FF;
      color: #152C4E;
    }
    .dropdown-menu li:first-child {
      border-radius: 10px 10px 0 0;
    }
    .dropdown-menu li:last-child {
      border-radius: 0 0 10px 10px;
    }
  </style></head>
<body class="detail-body">

  <!-- Top Navigation Header -->
  <header class="detail-navbar">
    <a id="backLink" href="dashboard_buyer.php" class="back-btn-circle" aria-label="Kembali">
      <svg class="back-arrow-icon" viewBox="0 0 24 24" fill="none">
        <path d="M19 12H5M12 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </a>
    <h1 class="detail-page-heading">Detail Penjual</h1>
    <div class="navbar-actions">
      <a href="../notifikasi.php" class="notification-bell-btn" aria-label="Notifikasi" style="text-decoration:none">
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
    </div>
  </header>

  <!-- Main Detail Content -->
  <main class="detail-container">
    <!-- Banner Image -->
    <div class="banner-container">
      <img id="bannerImg" src="../../assets/img/banner_pt_telur_makmur.png" alt="Banner Peternakan" class="banner-img">
    </div>

    <!-- Merchant Header Info -->
    <div class="merchant-info-header">
      <div>
        <div class="merchant-title-row">
          <h2 id="merchantName" class="merchant-main-title">Memuat…</h2>
          <span class="verified-badge">
            <span class="verified-dot"></span> Mitra Terverifikasi
          </span>
        </div>
        <p id="merchantDesc" class="merchant-subtitle-desc">—</p>
      </div>
      <div class="merchant-action-buttons">
        <button type="button" class="btn-hubungi-penjual" id="btnHubungiPenjual">Hubungi Penjual</button>
        <button type="button" class="btn-bagikan-profil" id="btnBagikanProfil">Bagikan Profil</button>
      </div>
    </div>

    <!-- Meta Badges -->
    <div class="meta-badges-row">
      <div class="meta-pill">
        <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zM7 10h2v7H7zm4-3h2v10h-2zm4 5h2v5h-2z"/></svg>
        Total Stok: <strong id="metaStok">—</strong>
      </div>
      <div class="meta-pill">
        <svg viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
        Terdaftar Sejak: <strong id="metaTerdaftar">—</strong>
      </div>
      <div class="meta-pill">
        <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
        Lokasi: <strong id="metaLokasi">—</strong>
      </div>
    </div>

    <!-- Tentang Peternakan -->
    <section class="about-section">
      <h3 class="section-heading-lg">Tentang Peternakan</h3>
      <p id="aboutText" class="about-description">Memuat…</p>
    </section>

    <!-- Daftar Produk -->
    <section class="products-section">
      <div class="products-section-header">
        <h3 class="section-heading-lg">Daftar Produk</h3>
        <div class="filters-row">
          <!-- Filter Jenis -->
          <div class="dropdown-filter" id="ddJenis" onclick="toggleDropdown('ddJenis')">
            <span id="labelJenis">Semua Jenis</span>
            <svg viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/></svg>
            <ul class="dropdown-menu" id="menuJenis">
              <li onclick="setFilter(event,'jenis','semua','Semua Jenis')">Semua Jenis</li>
              <li onclick="setFilter(event,'jenis','omega','Omega')">Omega</li>
              <li onclick="setFilter(event,'jenis','kampung','Kampung')">Kampung</li>
              <li onclick="setFilter(event,'jenis','ras','Ayam Ras')">Ayam Ras</li>
            </ul>
          </div>
          <!-- Filter Grade -->
          <div class="dropdown-filter" id="ddGrade" onclick="toggleDropdown('ddGrade')">
            <span id="labelGrade">Semua Grade</span>
            <svg viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/></svg>
            <ul class="dropdown-menu" id="menuGrade">
              <li onclick="setFilter(event,'grade','semua','Semua Grade')">Semua Grade</li>
              <li onclick="setFilter(event,'grade','grade-a','Grade A')">Grade A</li>
              <li onclick="setFilter(event,'grade','grade-b','Grade B')">Grade B</li>
              <li onclick="setFilter(event,'grade','grade-c','Grade C')">Grade C</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- 5 Product Cards Grid -->
      <div class="product-cards-grid" id="productGrid">
        <p style="text-align:center;padding:1rem;color:#6B7280;">Memuat produk…</p>
      </div>
    </section>
  </main>

  <!-- JavaScript to dynamically load unique merchant data based on query parameter ID -->
  <script>
    const urlParams = new URLSearchParams(window.location.search);
    const sellerId = urlParams.get('id') || urlParams.get('seller') || '1';

    // ---- Identitas penjual asli dari API ----
    var penjualNama = '';
    var penjualEmail = '';
    function muatPenjual() {
      fetch('../../api/penjual.php?id=' + encodeURIComponent(sellerId))
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res || !res.ok || !res.data) {
            document.getElementById('merchantName').innerText = 'Penjual tidak ditemukan.';
            return;
          }
          var s = res.data;
          penjualNama = s.nama || '';
          penjualEmail = s.email || '';
          document.getElementById('merchantName').innerText = (s.nama || '').toUpperCase();
          document.getElementById('merchantDesc').innerText = s.email || '';
          document.getElementById('aboutText').innerText = (s.nama || 'Penjual') + ' — akun perusahaan di Staplr, menjual ' + s.jumlah_produk + ' produk.';
          var stokEl = document.getElementById('metaStok');
          if (stokEl) stokEl.innerText = Number(s.total_stok).toLocaleString('id-ID') + ' kg';
          var daftarEl = document.getElementById('metaTerdaftar');
          if (daftarEl) daftarEl.innerText = String(s.created_at || '').slice(0, 4) || '—';
          var lokasiEl = document.getElementById('metaLokasi');
          if (lokasiEl) {
            var lokasi = [s.kota || '', s.provinsi || ''].filter(function (x) { return x; }).join(', ');
            lokasiEl.innerText = lokasi || '—';
          }
          muatProduk();
        })
        .catch(function () {
          document.getElementById('merchantName').innerText = 'Gagal memuat penjual.';
        });
    }

    // Pindah ke halaman Detail Produk (bawa id produk asli).
    function requestProduct(btn) {
      const card = btn.closest('.product-card');
      const produkId = card.getAttribute('data-id');
      if (!produkId) return;
      window.location.href = 'produk_detail.php?id=' + encodeURIComponent(produkId);
    }

    // Daftar Produk dari database (API katalog), hanya milik penjual ini.
    function muatProduk() {
      var grid = document.getElementById('productGrid');
      if (!grid) return;
      fetch('../../api/katalog.php?perusahaan_id=' + encodeURIComponent(sellerId))
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok || !res.data || !res.data.produk || !res.data.produk.length) {
            grid.innerHTML = '<p style="text-align:center;padding:1rem;color:#6B7280;">Belum ada produk.</p>';
            return;
          }
          grid.innerHTML = res.data.produk.map(function (pr, i) {
            var nama = pr.nama || '';
            var jenis = /kampung/i.test(nama) ? 'kampung' : (/omega/i.test(nama) ? 'omega' : 'ras');
            var grade = /grade a/i.test(nama) ? 'grade-a' : (/grade b/i.test(nama) ? 'grade-b' : (/grade c/i.test(nama) ? 'grade-c' : ''));
            var badge = /grade a/i.test(nama) ? 'Grade A' : (/grade b/i.test(nama) ? 'Grade B' : (/grade c/i.test(nama) ? 'Grade C' : ''));
            // Gambar: foto asli bila ada, kalau tidak gambar sesuai jenis
            // (kampung/omega punya gambar sendiri; jenis lain pakai grade A).
            var imgJatuh = /kampung/i.test(nama) ? '../../assets/img/prod_kampung.png' : (/omega/i.test(nama) ? '../../assets/img/prod_omega.png' : '../../assets/img/prod_grade_a.png');
            var img = pr.gambar ? '../../assets/img/' + pr.gambar : imgJatuh;
            return '<article class="product-card" data-id="' + pr.id + '" data-jenis="' + jenis + '" data-grade="' + grade + '">'
              + '<div class="product-img-box"><img src="' + img + '" alt="' + nama + '" class="product-cover-img"></div>'
              + '<div class="product-card-body">'
              + (badge ? '<span class="badge-grade ' + grade + '"><span class="badge-dot-inner"></span> ' + badge + '</span>' : '')
              + '<h4 class="product-item-title">' + nama + '</h4>'
              + '<div class="product-price-display">Rp ' + Number(pr.harga_per_kg).toLocaleString('id-ID') + ' <span>/ kg</span></div>'
              + '<button type="button" class="btn-product-detail" onclick="requestProduct(this)">Lihat Detail</button>'
              + '</div></article>';
          }).join('');
        })
        .catch(function () {
          grid.innerHTML = '<p style="text-align:center;padding:1rem;color:#6B7280;">Gagal memuat produk. Periksa koneksi atau login kembali.</p>';
        });
    }
    muatPenjual();

    /* ── State filter aktif ── */
    let activeJenis = 'semua';
    let activeGrade = 'semua';

    function toggleDropdown(id) {
      const menus = ['menuJenis', 'menuGrade'];
      menus.forEach(m => {
        if (m !== 'menu' + id.replace('dd','')) {
          document.getElementById(m).classList.remove('open');
          document.getElementById(id === 'ddJenis' ? 'ddGrade' : 'ddJenis').classList.remove('dd-open');
        }
      });
      const menu = document.getElementById('menu' + id.replace('dd',''));
      const dd   = document.getElementById(id);
      menu.classList.toggle('open');
      dd.classList.toggle('dd-open');
    }

    function setFilter(e, type, value, label) {
      e.stopPropagation();
      if (type === 'jenis') {
        activeJenis = value;
        document.getElementById('labelJenis').textContent = label;
        document.getElementById('menuJenis').classList.remove('open');
        document.getElementById('ddJenis').classList.remove('dd-open');
      } else {
        activeGrade = value;
        document.getElementById('labelGrade').textContent = label;
        document.getElementById('menuGrade').classList.remove('open');
        document.getElementById('ddGrade').classList.remove('dd-open');
      }
      applyFilters();
    }

    function applyFilters() {
      const cards = document.querySelectorAll('.product-card');
      let visible = 0;
      cards.forEach(card => {
        const jenis = card.getAttribute('data-jenis');
        const grade = card.getAttribute('data-grade');
        const matchJenis = activeJenis === 'semua' || jenis === activeJenis;
        const matchGrade = activeGrade === 'semua' || grade === activeGrade;
        if (matchJenis && matchGrade) {
          card.style.display = '';
          visible++;
        } else {
          card.style.display = 'none';
        }
      });
    }

    // Tutup dropdown saat klik di luar
    document.addEventListener('click', function(e) {
      ['ddJenis','ddGrade'].forEach(id => {
        const dd = document.getElementById(id);
        if (dd && !dd.contains(e.target)) {
          dd.classList.remove('dd-open');
          const menuId = 'menu' + id.replace('dd','');
          document.getElementById(menuId).classList.remove('open');
        }
      });
    });

    // Smart Back Button
    const backBtn = document.getElementById('backLink');
    if (backBtn) {
      backBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (window.history.length > 1) {
          window.history.back();
        } else if (document.referrer && document.referrer !== window.location.href) {
          window.location.href = document.referrer;
        } else {
          window.location.href = 'dashboard_buyer.php';
        }
      });
    }

    // Toast kecil untuk umpan balik tombol Hubungi / Bagikan.
    var dpToastEl = document.getElementById('dpToast');
    var dpToastTimer = null;
    function dpShowToast(pesan) {
      if (!dpToastEl) return;
      dpToastEl.textContent = pesan;
      dpToastEl.style.opacity = '1';
      dpToastEl.style.transform = 'translateX(-50%) translateY(0)';
      if (dpToastTimer) clearTimeout(dpToastTimer);
      dpToastTimer = setTimeout(function () {
        dpToastEl.style.opacity = '0';
        dpToastEl.style.transform = 'translateX(-50%) translateY(20px)';
      }, 3000);
    }
    function dpSalin(teks, pesanOk) {
      function done(ok) { dpShowToast(ok ? pesanOk : 'Gagal menyalin. Salin manual: ' + teks); }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(teks).then(function () { done(true); }, function () { done(false); });
      } else {
        var ta = document.createElement('textarea');
        ta.value = teks;
        document.body.appendChild(ta);
        ta.select();
        var ok = false;
        try { ok = document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(ta);
        done(ok);
      }
    }
    // Hubungi Penjual: email penjual asli dari API. Chat di dalam
    // aplikasi belum ada — itu butuh fitur pesan tersendiri.
    var btnHubungi = document.getElementById('btnHubungiPenjual');
    if (btnHubungi) {
      btnHubungi.addEventListener('click', function () {
        var email = penjualEmail || 'perusahaan@staplr.com';
        var nama = penjualNama || 'penjual';
        window.location.href = 'mailto:' + email + '?subject=' + encodeURIComponent('Pertanyaan tentang ' + nama + ' di Staplr');
        dpShowToast('Membuka aplikasi email untuk menghubungi penjual…');
      });
    }
    // Bagikan Profil: salin tautan halaman ini.
    var btnBagikan = document.getElementById('btnBagikanProfil');
    if (btnBagikan) {
      btnBagikan.addEventListener('click', function () {
        dpSalin(window.location.href, 'Tautan profil disalin ke clipboard.');
      });
    }
  </script>
  <div id="dpToast" style="position:fixed;left:50%;bottom:24px;transform:translateX(-50%) translateY(20px);background:#111827;color:#fff;padding:10px 18px;border-radius:999px;font-size:14px;box-shadow:0 8px 24px rgba(0,0,0,.25);opacity:0;pointer-events:none;transition:opacity .25s,transform .25s;z-index:9999;"></div>
  <script>
    // Badge lonceng asli: jumlah notifikasi belum dibaca dari API.
    (function () {
      var badge = document.getElementById('notifBadgeRed');
      if (!badge) return;
      fetch('../../api/notifikasi.php').then(function (r) { return r.json(); }).then(function (res) {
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
