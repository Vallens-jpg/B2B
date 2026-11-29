<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Staplr - Profil Pengguna</title>
  <link rel="stylesheet" href="../assets/css/styles.css?v=20261129">
  <style>
    /* ==========================================================================
       Halaman Profil Pengguna Styles
       ========================================================================== */
    body.profil-page-body {
      background-color: #FAF6ED;
      min-height: 100vh;
      font-family: var(--font-family, 'Plus Jakarta Sans', sans-serif);
      color: #111827;
      margin: 0;
      padding: 0;
      padding-bottom: 6rem;
    }

    .profil-main-container {
      max-width: 1120px;
      margin: 0 auto;
      padding: 2.75rem 2rem 0 2rem;
    }

    /* 2-Column Grid Layout */
    .profil-grid-layout {
      display: grid;
      grid-template-columns: 290px 1fr;
      gap: 1.75rem;
      align-items: start;
    }

    /* Left Card: Avatar & Summary */
    .profil-avatar-card {
      background-color: #ffffff;
      border: 1px solid #E5E7EB;
      border-radius: 16px;
      padding: 3rem 2rem;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }

    .profil-gradient-circle {
      width: 110px;
      height: 110px;
      border-radius: 50%;
      background: radial-gradient(circle at 35% 35%, #22c55e 0%, #15803d 55%, #064e3b 100%);
      margin-bottom: 1.5rem;
      box-shadow: inset 0 -4px 8px rgba(0, 0, 0, 0.2);
    }

    .profil-business-name {
      font-size: 1.15rem;
      font-weight: 800;
      color: #111827;
      margin: 0 0 0.35rem 0;
    }

    .profil-business-email {
      font-size: 0.885rem;
      color: #6B7280;
      font-weight: 500;
      margin: 0;
    }

    /* Right Column: Forms & Actions */
    .profil-forms-column {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .profil-card {
      background-color: #ffffff;
      border: 1px solid #E5E7EB;
      border-radius: 16px;
      padding: 2rem 2.25rem;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }

    .profil-section-heading {
      font-size: 1.15rem;
      font-weight: 800;
      color: #111827;
      margin: 0 0 1.5rem 0;
    }

    /* Form Grid Rows */
    .form-row-two-col {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.25rem;
      margin-bottom: 1.25rem;
    }

    .form-group-item {
      display: flex;
      flex-direction: column;
      gap: 0.45rem;
    }

    .form-group-item.full-width {
      margin-bottom: 0;
    }

    .profil-input-label {
      font-size: 0.8rem;
      font-weight: 700;
      color: #111827;
    }

    .profil-input-field {
      width: 100%;
      background-color: #ffffff;
      border: 1.5px solid #E2E8F0;
      border-radius: 10px;
      padding: 0.75rem 1rem;
      font-size: 0.885rem;
      color: #111827;
      font-family: inherit;
      outline: none;
      box-sizing: border-box;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .profil-input-field:focus {
      border-color: #94A3B8;
      box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15);
    }

    /* Select Dropdown */
    .profil-select-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }

    .profil-select-field {
      width: 100%;
      background-color: #ffffff;
      border: 1.5px solid #E2E8F0;
      border-radius: 10px;
      padding: 0.75rem 2.5rem 0.75rem 1rem;
      font-size: 0.885rem;
      color: #111827;
      font-family: inherit;
      outline: none;
      box-sizing: border-box;
      appearance: none;
      cursor: pointer;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .profil-select-field:focus {
      border-color: #94A3B8;
      box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15);
    }

    .profil-select-arrow {
      position: absolute;
      right: 1rem;
      pointer-events: none;
      width: 18px;
      height: 18px;
      stroke: #6B7280;
      stroke-width: 2.2;
      fill: none;
    }

    /* Bottom Action Buttons */
    .profil-action-buttons {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      gap: 1rem;
      margin-top: 0.25rem;
    }

    .btn-profil-batal {
      background-color: #ffffff;
      border: 1.5px solid #E2E8F0;
      border-radius: 10px;
      padding: 0.75rem 2rem;
      font-size: 0.875rem;
      font-weight: 700;
      color: #111827;
      text-decoration: none;
      cursor: pointer;
      font-family: inherit;
      transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .btn-profil-batal:hover {
      background-color: #F8FAFC;
      border-color: #CBD5E1;
    }

    .btn-profil-simpan {
      background-color: #152C4E;
      color: #ffffff;
      border: none;
      border-radius: 10px;
      padding: 0.75rem 1.85rem;
      font-size: 0.875rem;
      font-weight: 700;
      cursor: pointer;
      font-family: inherit;
      transition: background-color 0.15s ease;
    }

    .btn-profil-simpan:hover {
      background-color: #0F203A;
    }

    /* Responsive */
    @media (max-width: 860px) {
      .profil-grid-layout {
        grid-template-columns: 1fr;
      }
      .profil-avatar-card {
        padding: 2rem;
      }
      .form-row-two-col {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body class="profil-page-body">

  <!-- Navbar Header -->
  <header class="dashboard-navbar">
    <div class="navbar-inner">
      <a href="pembeli/dashboard_buyer.php" class="brand-header" style="text-decoration: none;">
        <img src="../assets/img/logo/logo staplr.png" alt="Staplr Logo" class="brand-logo-img">
        <div class="brand-title-group">
          <span class="brand-dot"></span>
          <span class="brand-name">Staplr</span>
        </div>
      </a>

      <nav class="nav-pills-container">
        <a href="pembeli/dashboard_buyer.php" class="nav-pill-item">
          <svg class="nav-pill-icon" viewBox="0 0 24 24" fill="none">
            <rect x="3" y="3" width="7" height="7" rx="1.5" stroke="currentColor"/>
            <rect x="14" y="3" width="7" height="7" rx="1.5" stroke="currentColor"/>
            <rect x="3" y="14" width="7" height="7" rx="1.5" stroke="currentColor"/>
            <rect x="14" y="14" width="7" height="7" rx="1.5" stroke="currentColor"/>
          </svg>
          Dashboard
        </a>
        <a href="pembeli/order_list.php" class="nav-pill-item">
          <svg class="nav-pill-icon" viewBox="0 0 24 24" fill="none">
            <rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor"/>
            <path d="M16 2v4M8 2v4M3 10h18" stroke="currentColor" stroke-linecap="round"/>
          </svg>
          Pesanan
        </a>
        <a href="dispute_list.php" class="nav-pill-item">
          <svg class="nav-pill-icon" viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="9" stroke="currentColor"/>
            <path d="M12 8v5M12 16h.01" stroke="currentColor" stroke-linecap="round" stroke-width="3"/>
          </svg>
          Dispute
        </a>
        <a href="pembeli/pesanan_disetujui.php" class="nav-pill-item">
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
            <a href="notifikasi.php" class="notif-footer-link">Lihat Semua Notifikasi</a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content Container -->
  <main class="profil-main-container">
    <div class="profil-grid-layout">

      <!-- Left Column: Avatar & Business Summary Card -->
      <aside class="profil-avatar-card">
        <div class="profil-gradient-circle"></div>
        <h2 class="profil-business-name" id="displayBusinessName">Memuat…</h2>
        <p class="profil-business-email" id="displayEmail">—</p>
        <p class="profil-business-email" id="displayRole">—</p>
        <a href="logout.php" class="btn-profil-logout">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
            <polyline points="16 17 21 12 16 7"></polyline>
            <line x1="21" y1="12" x2="9" y2="12"></line>
          </svg>
          <span>Keluar dari Akun</span>
        </a>
      </aside>

      <!-- Right Column: Form Sections & Actions -->
      <section class="profil-forms-column">

        <!-- 1. Informasi Usaha Card -->
        <div class="profil-card">
          <h2 class="profil-section-heading" id="judulInfoUsaha">Informasi Usaha</h2>

          <div class="form-row-two-col">
            <div class="form-group-item">
              <label for="namaUsaha" class="profil-input-label" id="labelNamaUsaha">Nama Usaha</label>
              <input type="text" id="namaUsaha" class="profil-input-field" value="">
            </div>
            <div class="form-group-item">
              <label for="emailUsaha" class="profil-input-label">Email</label>
              <input type="email" id="emailUsaha" class="profil-input-field" value="">
            </div>
          </div>

          <div class="form-row-two-col" id="nibNpwpRow" style="display:none;">
            <div class="form-group-item">
              <label for="nibUsaha" class="profil-input-label">NIB</label>
              <input type="text" id="nibUsaha" class="profil-input-field" value="" placeholder="Nomor Induk Berusaha" maxlength="30">
            </div>
            <div class="form-group-item">
              <label for="npwpUsaha" class="profil-input-label">NPWP</label>
              <input type="text" id="npwpUsaha" class="profil-input-field" value="" placeholder="NPWP perusahaan" maxlength="20">
            </div>
          </div>

        </div>

        <!-- 1b. Lokasi (hanya perusahaan; tampil di Detail Penjual & filter Dashboard Pembeli) -->
        <div class="profil-card" id="lokasiCard" style="display:none;">
          <h2 class="profil-section-heading">Lokasi</h2>

          <div class="form-row-two-col">
            <div class="form-group-item">
              <label for="alamatUsaha" class="profil-input-label">Alamat</label>
              <input type="text" id="alamatUsaha" class="profil-input-field" value="" placeholder="Contoh: Jl. Merdeka No. 12">
            </div>
            <div class="form-group-item">
              <label for="kotaUsaha" class="profil-input-label">Kota / Kabupaten</label>
              <input type="text" id="kotaUsaha" class="profil-input-field" value="" placeholder="Contoh: Madiun">
            </div>
          </div>

          <div class="form-row-two-col">
            <div class="form-group-item">
              <label for="provinsiUsaha" class="profil-input-label">Provinsi</label>
              <input type="text" id="provinsiUsaha" class="profil-input-field" value="" placeholder="Contoh: Jawa Timur">
            </div>
          </div>

        </div>

        <!-- 2. Rekening Bank Card (tujuan refund/pencairan; hanya pembeli & perusahaan) -->
        <div class="profil-card" id="rekeningCard" style="display:none;">
          <h2 class="profil-section-heading">Rekening Bank</h2>
          <p style="color:#64748b; font-size:.9rem; margin:.25rem 0 1rem;">Rekening tujuan pengembalian dana (refund) bila pesanan dibatalkan atau dispute diputuskan uang kembali, dan pencairan dana perusahaan.</p>

          <div class="form-row-two-col">
            <div class="form-group-item">
              <label for="namaBank" class="profil-input-label">Nama Bank</label>
              <input type="text" id="namaBank" class="profil-input-field" value="" placeholder="Contoh: BCA">
            </div>
            <div class="form-group-item">
              <label for="noRekening" class="profil-input-label">Nomor Rekening</label>
              <input type="text" id="noRekening" class="profil-input-field" value="" placeholder="Contoh: 1234567890">
            </div>
          </div>

          <div class="form-row-two-col">
            <div class="form-group-item">
              <label for="atasNama" class="profil-input-label">Atas Nama</label>
              <input type="text" id="atasNama" class="profil-input-field" value="" placeholder="Nama pemilik rekening">
            </div>
          </div>

        </div>

        <div id="profilMsg" style="display:none; margin-bottom:1rem; padding:.75rem 1rem; border-radius:8px; font-weight:600;"></div>

        <!-- Bottom Action Buttons -->
        <div class="profil-action-buttons">
          <a href="pembeli/dashboard_buyer.php" class="btn-profil-batal" id="btnProfilBatal">Batal</a>
          <button type="button" class="btn-profil-simpan" onclick="simpanProfil()">
            Simpan Perubahan
          </button>
        </div>

      </section>

    </div>
  </main>

  <!-- Floating Navigation for Prototype Walkthrough -->

  <script>
    // ---- Profil asli dari API me.php ----
    (function () {
      const labelRole = { pembeli: 'Pembeli', perusahaan: 'Perusahaan', admin: 'Admin' };
      fetch('../api/auth/me.php')
        .then(function (r) {
          if (r.status === 401) { window.location.href = 'login.php'; return null; }
          return r.json();
        })
        .then(function (res) {
          if (!res || !res.ok || !res.data) return;
          const u = res.data;
          if (u.nama) {
            document.getElementById('displayBusinessName').innerText = u.nama;
            const namaUsaha = document.getElementById('namaUsaha');
            if (namaUsaha) namaUsaha.value = u.nama;
            document.querySelectorAll('.user-name-text').forEach(function (el) { el.innerText = u.nama; });
            const avatar = document.querySelector('.user-avatar-circle');
            if (avatar) {
              const inisial = u.nama.trim().split(/\s+/).slice(0, 2).map(function (w) { return w.charAt(0).toUpperCase(); }).join('');
              avatar.innerText = inisial || 'U';
            }
          }
          if (u.email) {
            document.getElementById('displayEmail').innerText = u.email;
            const emailUsaha = document.getElementById('emailUsaha');
            if (emailUsaha) emailUsaha.value = u.email;
          }
          if (u.role) {
            const roleEl = document.getElementById('displayRole');
            if (roleEl) roleEl.innerText = labelRole[u.role] || u.role;
          }
          // Rekening bank: tampil hanya untuk pembeli & perusahaan
          // (admin tidak punya rekening di database).
          if (u.role === 'pembeli' || u.role === 'perusahaan') {
            const rk = document.getElementById('rekeningCard');
            if (rk) rk.style.display = '';
            const nb = document.getElementById('namaBank');
            if (nb) nb.value = u.nama_bank || '';
            const nr = document.getElementById('noRekening');
            if (nr) nr.value = u.no_rekening || '';
            const an = document.getElementById('atasNama');
            if (an) an.value = u.atas_nama || '';
          }
          // NIB/NPWP: hanya perusahaan.
          if (u.role === 'perusahaan') {
            const nn = document.getElementById('nibNpwpRow');
            if (nn) nn.style.display = '';
            const nibEl = document.getElementById('nibUsaha');
            if (nibEl) nibEl.value = u.nib || '';
            const npwpEl = document.getElementById('npwpUsaha');
            if (npwpEl) npwpEl.value = u.npwp || '';
          }
          // Lokasi: hanya perusahaan.
          if (u.role === 'perusahaan') {
            const lk = document.getElementById('lokasiCard');
            if (lk) lk.style.display = '';
            const al = document.getElementById('alamatUsaha');
            if (al) al.value = u.alamat || '';
            const kt = document.getElementById('kotaUsaha');
            if (kt) kt.value = u.kota || '';
            const pv = document.getElementById('provinsiUsaha');
            if (pv) pv.value = u.provinsi || '';
          }
          // Label nama & judul kartu ikut peran (bukan "Usaha" untuk semua).
          const labelNama = document.getElementById('labelNamaUsaha');
          const judulInfo = document.getElementById('judulInfoUsaha');
          if (u.role === 'perusahaan') {
            if (labelNama) labelNama.innerText = 'Nama Perusahaan';
            if (judulInfo) judulInfo.innerText = 'Informasi Usaha';
          } else if (u.role === 'pembeli') {
            if (labelNama) labelNama.innerText = 'Nama Lengkap';
            if (judulInfo) judulInfo.innerText = 'Informasi Pembeli';
          } else {
            if (labelNama) labelNama.innerText = 'Nama Lengkap';
            if (judulInfo) judulInfo.innerText = 'Informasi Akun';
          }
          // Tombol Batal kembali ke dashboard sesuai peran.
          const btnBatal = document.getElementById('btnProfilBatal');
          if (btnBatal) {
            btnBatal.href = u.role === 'admin' ? 'admin/dashboard.php' : (u.role === 'perusahaan' ? 'perusahaan/dashboard_perusahaan.php' : 'pembeli/dashboard_buyer.php');
          }
        })
        .catch(function () { /* biarkan nilai netral bila API gagal */ });
    })();

    // Pesan di halaman (bukan alert bawaan browser, supaya selalu terlihat).
    function tampilkanPesanProfil(teks, sukses) {
      var el = document.getElementById('profilMsg');
      if (!el) return;
      el.innerText = teks;
      el.style.display = 'block';
      el.style.background = sukses ? '#dcfce7' : '#fee2e2';
      el.style.color = sukses ? '#166534' : '#991b1b';
    }

    // Simpan profil ke database lewat API (bukan hanya ubah tampilan).
    function simpanProfil() {
      const nama = document.getElementById('namaUsaha').value.trim();
      const email = document.getElementById('emailUsaha').value.trim();
      if (!nama || !email) {
        tampilkanPesanProfil('Nama dan email wajib diisi.', false);
        return;
      }
      const payload = { nama: nama, email: email };
      const rk = document.getElementById('rekeningCard');
      if (rk && rk.style.display !== 'none') {
        payload.nama_bank = document.getElementById('namaBank').value.trim();
        payload.no_rekening = document.getElementById('noRekening').value.trim();
        payload.atas_nama = document.getElementById('atasNama').value.trim();
      }
      const nn = document.getElementById('nibNpwpRow');
      if (nn && nn.style.display !== 'none') {
        payload.nib = document.getElementById('nibUsaha').value.trim();
        payload.npwp = document.getElementById('npwpUsaha').value.trim();
      }
      const lk = document.getElementById('lokasiCard');
      if (lk && lk.style.display !== 'none') {
        payload.alamat = document.getElementById('alamatUsaha').value.trim();
        payload.kota = document.getElementById('kotaUsaha').value.trim();
        payload.provinsi = document.getElementById('provinsiUsaha').value.trim();
      }
      fetch('../api/auth/update.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok) {
            tampilkanPesanProfil(res.error || 'Gagal menyimpan profil.', false);
            return;
          }
          document.getElementById('displayBusinessName').innerText = res.data.nama;
          document.getElementById('displayEmail').innerText = res.data.email;
          document.querySelectorAll('.user-name-text').forEach(function (el) { el.innerText = res.data.nama; });
          tampilkanPesanProfil('Perubahan profil berhasil disimpan!', true);
        })
        .catch(function () { tampilkanPesanProfil('Gagal menghubungi server.', false); });
    }

    // Dropdown notification helpers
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
      fetch('../api/notifikasi/tandai-dibaca.php', { method: 'POST' }).catch(function () {});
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
      fetch('../api/notifikasi.php')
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
            return '<a href="order_detail.php?id=' + n.order_id + '" class="notif-item' + (n.dibaca ? '' : ' unread') + '">'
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
      fetch('../api/auth/me.php').then(function (r) { return r.json(); }).then(function (res) {
        if (!res || !res.ok || !res.data || !res.data.nama) return;
        var nama = res.data.nama;
        var inisial = nama.trim().split(/\s+/).map(function (w) { return w.charAt(0); }).slice(0, 2).join('').toUpperCase();
        document.querySelectorAll('.user-avatar-circle, .ulasan-user-avatar, .pd-user-avatar').forEach(function (el) { el.textContent = inisial; });
        document.querySelectorAll('.user-name-text').forEach(function (el) { el.textContent = nama; });
      }).catch(function () {});
    })();
  </script>
  <script src="../assets/js/buyer-profile.js"></script>
</body>
</html>
