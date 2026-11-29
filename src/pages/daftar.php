<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - Staplr</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <style>
    :root {
      --accent: #F59E0B;
      --accent-hover: #E59008;
      --text-light: #ffffff;
      --text-muted-light: rgba(255, 255, 255, 0.85);
      --text-dark: #0F172A;
      --border: rgba(255, 255, 255, 0.35);
      --card-bg: rgba(15, 23, 42, 0.55);
      --input-bg: rgba(255, 255, 255, 0.98);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    html,
    body {
      height: 100%;
      overflow: auto;
    }

    body {
      color: var(--text-light);
      background: #0f1f17;
      min-height: 100vh;
    }

    .auth-page {
      position: relative;
      min-height: 100vh;
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .auth-bg {
      position: fixed;
      inset: 0;
      z-index: 0;
    }

    .auth-bg-image {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
    }

    .auth-bg-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(90deg,
          rgba(9, 27, 21, 0.96) 0%,
          rgba(9, 27, 21, 0.92) 38%,
          rgba(9, 27, 21, 0.72) 62%,
          rgba(9, 27, 21, 0.48) 100%);
    }

    .auth-left {
      position: relative;
      z-index: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 60px 64px;
      gap: 32px;
      min-height: 100vh;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      color: var(--text-light);
    }

    .brand-logo {
      height: 52px;
      width: auto;
    }

    .brand-text {
      font-size: 1.6rem;
      font-weight: 800;
      display: flex;
      align-items: center;
      gap: 6px;
      letter-spacing: -0.01em;
    }

    .brand-dot {
      color: var(--accent);
    }

    .left-content {
      display: grid;
      gap: 26px;
      max-width: 520px;
    }

    .trusted-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 18px;
      border-radius: 999px;
      background: rgba(245, 158, 11, 0.95);
      color: #111827;
      font-weight: 800;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      font-size: 0.78rem;
      width: fit-content;
      box-shadow: 0 18px 40px -20px rgba(245, 158, 11, 0.9);
    }

    .left-heading {
      font-size: clamp(2.6rem, 4vw, 4rem);
      font-weight: 800;
      line-height: 1.08;
      letter-spacing: -0.04em;
    }

    .left-subtitle {
      font-size: 1.02rem;
      color: var(--text-muted-light);
      max-width: 460px;
    }

    .benefit-list {
      display: grid;
      gap: 16px;
      margin-top: 10px;
    }

    .benefit-item {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .benefit-icon {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(245, 158, 11, 0.95);
      color: #111827;
    }

    .benefit-text {
      font-size: 1rem;
      font-weight: 600;
    }

    .auth-right {
      position: relative;
      z-index: 1;
      display: flex;
      align-items: flex-start;
      justify-content: center;
      padding: 48px 48px;
      min-height: 100vh;
    }

    .form-card {
      width: 100%;
      max-width: 440px;
      border-radius: 20px;
      border: 1px solid rgba(255, 255, 255, 0.4);
      background: var(--card-bg);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      box-shadow: 0 60px 120px -80px rgba(15, 23, 42, 0.95);
      overflow: hidden;
    }

    .form-card-inner {
      display: grid;
      gap: 18px;
      padding: 28px 32px;
    }

    .form-header {
      text-align: center;
      display: grid;
      gap: 8px;
    }

    .form-title {
      font-size: 1.8rem;
      font-weight: 800;
      letter-spacing: -0.02em;
    }

    .form-subtitle {
      color: var(--text-muted-light);
    }

    .tab-switcher {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      background: rgba(15, 23, 42, 0.55);
      border-radius: 999px;
      border: 1px solid rgba(255, 255, 255, 0.25);
      padding: 4px;
    }

    .tab-btn {
      border: none;
      background: transparent;
      color: var(--text-muted-light);
      font-weight: 600;
      padding: 8px 14px;
      border-radius: 999px;
      cursor: pointer;
    }

    .tab-btn.active {
      background: linear-gradient(90deg, rgba(245, 158, 11, 0.98) 0%, rgba(251, 191, 36, 0.98) 100%);
      color: #111827;
      box-shadow: 0 14px 40px -18px rgba(245, 158, 11, 0.95);
    }

    .tab-dot {
      color: #F59E0B;
      font-size: 1.1em;
    }

    .tab-btn.active .tab-dot {
      color: #111827;
    }

    /* Tab Radio CSS-only */
    .tab-radio { display: none; }

    /* Default: tab Pembeli aktif */
    #tab-pembeli:checked ~ .tab-switcher .tab-btn[for="tab-pembeli"],
    #tab-perusahaan:checked ~ .tab-switcher .tab-btn[for="tab-perusahaan"] {
      background: linear-gradient(90deg, rgba(245, 158, 11, 0.98) 0%, rgba(251, 191, 36, 0.98) 100%);
      color: #111827;
      box-shadow: 0 14px 40px -18px rgba(245, 158, 11, 0.95);
    }
    #tab-perusahaan:checked ~ .tab-switcher .tab-btn[for="tab-perusahaan"] .tab-dot { color: #111827; }

    /* Field Perusahaan: tampil hanya saat tab perusahaan aktif */
    .company-field { display: none; }
    #tab-perusahaan:checked ~ * .company-field { display: grid; }
    #tab-pembeli:checked ~ * .company-field { display: none; }

    .form-grid {
      display: grid;
      gap: 14px;
    }

    .field {
      display: grid;
      gap: 8px;
    }

    .field-label {
      font-weight: 600;
    }

    .field-input {
      width: 100%;
      border-radius: 10px;
      border: 1px solid transparent;
      background: var(--input-bg);
      color: var(--text-dark);
      padding: 9px 12px;
      font-size: 0.96rem;
      font-family: inherit;
    }

    .field-input::placeholder {
      color: #94A3B8;
    }

    .field-input:focus {
      outline: 2px solid rgba(245, 158, 11, 0.35);
    }

    .cta-btn {
      border: none;
      background: linear-gradient(90deg, #F59E0B 0%, #FBBF24 100%);
      color: #111827;
      font-weight: 800;
      padding: 14px 16px;
      border-radius: 999px;
      font-size: 1rem;
      cursor: pointer;
      box-shadow: 0 8px 32px -8px rgba(245, 158, 11, 0.7);
      letter-spacing: 0.01em;
      transition: box-shadow 0.2s, transform 0.1s;
    }

    .cta-btn:hover {
      background: linear-gradient(90deg, #E59008 0%, #F59E0B 100%);
      box-shadow: 0 12px 40px -10px rgba(245, 158, 11, 0.85);
      transform: translateY(-1px);
    }

    .form-footer {
      text-align: center;
      color: var(--text-muted-light);
      font-size: 0.95rem;
    }

    .form-footer a {
      color: #FBBF24;
      font-weight: 700;
      text-decoration: none;
    }

    .form-footer a:hover {
      text-decoration: underline;
    }

    /* Langkah verifikasi OTP (6 kotak, mengikuti pola verifikasi_otp.php). */
    .otp-step { display: none; gap: 14px; }
    .otp-step.tampil { display: grid; }
    .otp-email { font-weight: 700; text-align: center; }
    /* Banner mode tes (pola verifikasi_otp.php): kode OTP tampil di layar. */
    .banner-tes { display: none; width: 100%; background: #fffbeb; border: 1px solid #fde68a; color: #92400e; font-size: 14px; border-radius: 10px; padding: 10px 14px; text-align: left; }
    .banner-tes.tampil { display: block; }
    .banner-tes strong { font-size: 18px; letter-spacing: 2px; }
    .otp-inputs { display: flex; gap: 8px; justify-content: center; }
    .otp-box { width: 46px; height: 54px; border-radius: 10px; border: 1.5px solid transparent; background: var(--input-bg); color: var(--text-dark); text-align: center; font-size: 22px; font-weight: 700; font-family: inherit; }
    .otp-box:focus { outline: 2px solid rgba(245, 158, 11, 0.6); }
    .otp-error { display: none; color: #FCA5A5; font-size: 0.9rem; text-align: center; }
    .otp-error.tampil { display: block; }
    .kirim-ulang { font-size: 0.9rem; color: var(--text-muted-light); text-align: center; }
    .kirim-ulang button { background: none; border: none; padding: 0; font-size: 0.9rem; font-weight: 700; color: #FBBF24; cursor: pointer; font-family: inherit; }
    .kirim-ulang button:disabled { color: #94A3B8; cursor: default; }
    .otp-kembali { display: block; text-align: center; font-size: 0.9rem; color: var(--text-muted-light); cursor: pointer; background: none; border: none; width: 100%; font-family: inherit; }

    @media (max-width: 1080px) {
      html,
      body {
        height: auto;
        overflow: auto;
      }

      .auth-page {
        height: auto;
        min-height: 100vh;
        grid-template-columns: 1fr;
      }

      .auth-left {
        display: none;
      }

      .auth-right {
        padding: 32px 18px;
        min-height: 100vh;
        align-items: flex-start;
      }

      .form-card-inner {
        padding: 32px 26px;
      }
    }
  </style>
</head>

<body>
  <div class="auth-page">
    <div class="auth-bg">
      <img src="../assets/img/farm-original.jpg" alt="Peternakan ayam" class="auth-bg-image">
      <div class="auth-bg-overlay"></div>
    </div>

    <div class="auth-left">
      <a class="brand" href="../index.html">
        <img src="../assets/img/logo-staplr.png" alt="Staplr" class="brand-logo">
        <div class="brand-text">
          <span class="brand-dot">•</span> Staplr
        </div>
      </a>

      <div class="left-content">
        <div class="trusted-badge">
          <span>PLATFORM TERPERCAYA</span>
        </div>
        <div>
          <h1 class="left-heading">Selamat Datang</h1>
          <p class="left-subtitle">
            Pasokan telur ayam partai besar lebih mudah, aman, dan transparan langsung dari peternak terverifikasi.
          </p>
        </div>
        <div class="benefit-list">
          <div class="benefit-item">
            <div class="benefit-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
            </div>
            <span class="benefit-text">Harga grosir transparan & kompetitif</span>
          </div>
          <div class="benefit-item">
            <div class="benefit-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
            </div>
            <span class="benefit-text">Transaksi aman dengan sistem terproteksi</span>
          </div>
          <div class="benefit-item">
            <div class="benefit-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
            </div>
            <span class="benefit-text">Jaringan peternak terverifikasi di seluruh Indonesia</span>
          </div>
        </div>
      </div>

      <div></div>
    </div>

    <div class="auth-right">
      <div class="form-card">
        <div class="form-card-inner">
          <div class="form-header">
            <h2 class="form-title">Daftar Akun Baru</h2>
            <p class="form-subtitle">Buat akun untuk mulai menggunakan layanan kami.</p>
          </div>

          <!-- Tab radio inputs harus di luar .tab-switcher tapi di dalam .form-card-inner -->
          <input type="radio" name="acc-type" id="tab-pembeli" class="tab-radio" checked>
          <input type="radio" name="acc-type" id="tab-perusahaan" class="tab-radio">

          <div class="tab-switcher">
            <label class="tab-btn" for="tab-pembeli">Pembeli</label>
            <label class="tab-btn" for="tab-perusahaan"><span class="tab-dot">•</span> Perusahaan</label>
          </div>

          <form class="form-grid" id="registerForm">
            <div class="field">
              <label class="field-label" for="full-name">Nama Lengkap</label>
              <input class="field-input" id="full-name" name="nama" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="field">
              <label class="field-label" for="email">Email</label>
              <input class="field-input" id="email" name="email" type="email" placeholder="nama@email.com" required>
            </div>
            <div class="field">
              <label class="field-label" for="password">Kata Sandi</label>
              <input class="field-input" id="password" name="password" type="password" placeholder="••••••••" required>
            </div>
            <button class="cta-btn" type="submit">Daftar Sekarang</button>
          </form>

          <!-- Langkah 2 pendaftaran: verifikasi OTP yang dikirim ke email. -->
          <div class="otp-step" id="otpStep">
            <div class="form-header">
              <h2 class="form-title">Verifikasi OTP</h2>
              <p class="otp-email" id="otpEmailTersamar"></p>
            </div>
            <div class="banner-tes" id="bannerTes"></div>
            <p class="otp-error" id="otpError"></p>
            <div class="otp-inputs" id="otpInputs">
              <input class="otp-box" type="text" inputmode="numeric" maxlength="1" autocomplete="one-time-code">
              <input class="otp-box" type="text" inputmode="numeric" maxlength="1">
              <input class="otp-box" type="text" inputmode="numeric" maxlength="1">
              <input class="otp-box" type="text" inputmode="numeric" maxlength="1">
              <input class="otp-box" type="text" inputmode="numeric" maxlength="1">
              <input class="otp-box" type="text" inputmode="numeric" maxlength="1">
            </div>
            <button class="cta-btn" type="button" id="otpVerifyBtn">Verifikasi</button>
            <p class="kirim-ulang">Belum menerima kode? <button type="button" id="otpResendBtn">Kirim Ulang</button></p>
            <button type="button" class="otp-kembali" id="otpBackBtn">Kembali ke form pendaftaran</button>
          </div>

          <div class="form-footer">
            Sudah punya akun? <a href="login.php">Masuk</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Pendaftaran asli lewat api/auth/register.php (role dari tab yang aktif).
    // Langkah 2: bila API menjawab butuh_otp, tampilkan langkah verifikasi OTP.
    // Data pendaftaran tersimpan untuk kirim ulang (panggil register.php lagi).
    let daftarData = null;

    // Label nama ikut tab: perusahaan mendaftar dengan nama perusahaan,
    // pembeli dengan nama lengkap (isinya sama dengan halaman profil).
    function sesuaikanLabelNama() {
      const perusahaan = document.getElementById('tab-perusahaan').checked;
      const label = document.querySelector('label[for="full-name"]');
      const input = document.getElementById('full-name');
      if (label) label.textContent = perusahaan ? 'Nama Perusahaan' : 'Nama Lengkap';
      if (input) input.placeholder = perusahaan ? 'Masukkan nama perusahaan' : 'Masukkan nama lengkap';
    }
    document.getElementById('tab-pembeli').addEventListener('change', sesuaikanLabelNama);
    document.getElementById('tab-perusahaan').addEventListener('change', sesuaikanLabelNama);
    sesuaikanLabelNama();

    function redirectDashboard(role) {
      window.location.href = role === 'perusahaan'
        ? 'perusahaan/dashboard_perusahaan.php'
        : 'pembeli/dashboard_buyer.php';
    }

    document.getElementById('registerForm').addEventListener('submit', async function (e) {
      e.preventDefault();
      const nama = document.getElementById('full-name').value.trim();
      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value;
      const role = document.getElementById('tab-perusahaan').checked ? 'perusahaan' : 'pembeli';
      if (!nama || !email || !password) {
        alert('Nama, email, dan password wajib diisi.');
        return;
      }
      daftarData = { nama: nama, email: email, password: password, role: role };
      try {
        const res = await fetch('../api/auth/register.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(daftarData)
        });
        const data = await res.json();
        if (!data.ok) {
          alert(data.error || 'Pendaftaran gagal.');
          return;
        }
        // Akun baru dibuat setelah OTP terverifikasi.
        if (data.data && data.data.butuh_otp) {
          tampilkanOtpStep(data.data.email_tersamar || email, data.data.kode_uji);
          return;
        }
        redirectDashboard(role);
      } catch (err) {
        alert('Gagal menghubungi server.');
      }
    });

    // ---- Langkah OTP (6 kotak, mengikuti pola verifikasi_otp.php) ----
    const otpStep = document.getElementById('otpStep');
    const otpError = document.getElementById('otpError');
    const otpBoxes = Array.prototype.slice.call(document.querySelectorAll('#otpInputs .otp-box'));
    const otpVerifyBtn = document.getElementById('otpVerifyBtn');
    const otpResendBtn = document.getElementById('otpResendBtn');
    let timerUlang = null;

    function tampilOtpError(msg) {
      otpError.textContent = msg;
      otpError.classList.add('tampil');
    }

    function sembunyiOtpError() {
      otpError.classList.remove('tampil');
    }

    // MODE TES: tampilkan kode OTP di layar (hanya bila server mengirim kode_uji).
    function tampilkanBannerTes(kodeUji) {
      const banner = document.getElementById('bannerTes');
      if (!banner) return;
      if (kodeUji) {
        banner.innerHTML = 'Mode tes &mdash; kode OTP Anda: <strong>' + kodeUji + '</strong>';
        banner.classList.add('tampil');
      } else {
        banner.textContent = '';
        banner.classList.remove('tampil');
      }
    }

    function tampilkanOtpStep(emailTersamar, kodeUji) {
      document.getElementById('otpEmailTersamar').textContent =
        'Masukkan 6 digit kode yang dikirim ke ' + emailTersamar;
      tampilkanBannerTes(kodeUji);
      document.getElementById('registerForm').style.display = 'none';
      otpStep.classList.add('tampil');
      sembunyiOtpError();
      bersihkanKotakOtp();
      mulaiJedaUlang();
    }

    function sembunyikanOtpStep() {
      otpStep.classList.remove('tampil');
      document.getElementById('registerForm').style.display = '';
    }

    function bersihkanKotakOtp() {
      otpBoxes.forEach(function (b) { b.value = ''; });
      if (otpBoxes[0]) otpBoxes[0].focus();
    }

    function ambilKodeOtp() {
      return otpBoxes.map(function (b) { return b.value; }).join('');
    }

    // Jeda kirim ulang 60 detik (sama dengan jeda di server).
    function mulaiJedaUlang() {
      let sisa = 60;
      otpResendBtn.disabled = true;
      otpResendBtn.textContent = 'Kirim Ulang (' + sisa + ' dtk)';
      clearInterval(timerUlang);
      timerUlang = setInterval(function () {
        sisa -= 1;
        if (sisa <= 0) {
          clearInterval(timerUlang);
          otpResendBtn.disabled = false;
          otpResendBtn.textContent = 'Kirim Ulang';
        } else {
          otpResendBtn.textContent = 'Kirim Ulang (' + sisa + ' dtk)';
        }
      }, 1000);
    }

    otpBoxes.forEach(function (box, i) {
      box.addEventListener('input', function () {
        box.value = box.value.replace(/[^0-9]/g, '').slice(0, 1);
        if (box.value && i < otpBoxes.length - 1) otpBoxes[i + 1].focus();
      });
      box.addEventListener('keydown', function (e) {
        if (e.key === 'Backspace' && !box.value && i > 0) otpBoxes[i - 1].focus();
        if (e.key === 'Enter') otpVerifyBtn.click();
      });
      box.addEventListener('paste', function (e) {
        e.preventDefault();
        const teks = (e.clipboardData.getData('text') || '').replace(/[^0-9]/g, '').slice(0, 6);
        teks.split('').forEach(function (ch, j) {
          if (otpBoxes[j]) otpBoxes[j].value = ch;
        });
        if (teks.length) otpBoxes[Math.min(teks.length, 5)].focus();
      });
    });

    otpVerifyBtn.addEventListener('click', async function () {
      sembunyiOtpError();
      const kode = ambilKodeOtp();
      if (kode.length !== 6) {
        tampilOtpError('Masukkan 6 digit kode OTP.');
        return;
      }
      otpVerifyBtn.disabled = true;
      try {
        const res = await fetch('../api/auth/otp_verifikasi.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email: daftarData.email, kode: kode, tujuan: 'registrasi' })
        });
        const hasil = await res.json();
        if (!hasil.ok) {
          tampilOtpError(hasil.error || 'Verifikasi gagal.');
          bersihkanKotakOtp();
          return;
        }
        redirectDashboard(hasil.data && hasil.data.role ? hasil.data.role : daftarData.role);
      } catch (err) {
        tampilOtpError('Gagal menghubungi server.');
      } finally {
        otpVerifyBtn.disabled = false;
      }
    });

    // Kirim ulang = panggil register.php lagi dengan data yang sama.
    otpResendBtn.addEventListener('click', async function () {
      sembunyiOtpError();
      otpResendBtn.disabled = true;
      try {
        const res = await fetch('../api/auth/register.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(daftarData)
        });
        const hasil = await res.json();
        if (!hasil.ok) {
          tampilOtpError(hasil.error || 'Gagal meminta kode baru.');
          otpResendBtn.disabled = false;
          otpResendBtn.textContent = 'Kirim Ulang';
          return;
        }
        bersihkanKotakOtp();
        tampilkanBannerTes(hasil.data && hasil.data.kode_uji);
        mulaiJedaUlang();
      } catch (err) {
        tampilOtpError('Gagal menghubungi server.');
        otpResendBtn.disabled = false;
        otpResendBtn.textContent = 'Kirim Ulang';
      }
    });

    document.getElementById('otpBackBtn').addEventListener('click', sembunyikanOtpStep);
  </script>
</body>

</html>
