<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>🌙 Admin — ঈদ সালামি স্পিনার</title>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@400;600;800&family=Hind+Siliguri:wght@300;400;600;700&display=swap" rel="stylesheet"/>
  <style>
    :root {
      --green-dark: #0d4a2e;
      --green-mid: #176b3f;
      --gold: #f5c842;
      --gold-dark: #c9a020;
      --white: #ffffff;
      --card-bg: rgba(23,107,63,0.45);
      --card-border: rgba(245,200,66,0.25);
    }

    * { margin:0; padding:0; box-sizing:border-box; }

    body {
      background: #080f0a;
      font-family: 'Hind Siliguri', sans-serif;
      min-height: 100vh;
      color: var(--white);
      overflow-x: hidden;
    }

    /* Grid background */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image:
        linear-gradient(rgba(245,200,66,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(245,200,66,0.03) 1px, transparent 1px);
      background-size: 40px 40px;
      pointer-events: none;
      z-index: 0;
    }

    /* Glow blobs */
    body::after {
      content: '';
      position: fixed;
      top: -200px; left: -200px;
      width: 600px; height: 600px;
      background: radial-gradient(circle, rgba(23,107,63,0.18) 0%, transparent 70%);
      pointer-events: none;
      z-index: 0;
    }

    .page {
      position: relative;
      z-index: 1;
      max-width: 900px;
      margin: 0 auto;
      padding: 40px 20px 60px;
    }

    /* ---- LOGIN SCREEN ---- */
    .login-screen {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      gap: 20px;
    }
    .login-box {
      background: rgba(13,74,46,0.7);
      border: 1px solid var(--card-border);
      border-radius: 24px;
      padding: 40px 48px;
      text-align: center;
      width: min(400px, 92vw);
      box-shadow: 0 8px 48px rgba(0,0,0,0.5);
      backdrop-filter: blur(10px);
    }
    .login-icon { font-size: 3rem; margin-bottom: 12px; }
    .login-title {
      font-family: 'Baloo Da 2', cursive;
      font-size: 1.6rem;
      font-weight: 800;
      color: var(--gold);
      margin-bottom: 6px;
    }
    .login-sub {
      font-size: 0.88rem;
      color: rgba(255,255,255,0.45);
      margin-bottom: 28px;
    }
    .login-input {
      width: 100%;
      padding: 14px 20px;
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(245,200,66,0.3);
      border-radius: 14px;
      color: var(--white);
      font-family: 'Hind Siliguri', sans-serif;
      font-size: 1rem;
      outline: none;
      margin-bottom: 14px;
      text-align: center;
      letter-spacing: 4px;
    }
    .login-input::placeholder { letter-spacing: 1px; color: rgba(255,255,255,0.25); }
    .login-input:focus { border-color: var(--gold); }
    .login-btn {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, var(--gold) 0%, #ffaa00 100%);
      color: var(--green-dark);
      border: none;
      border-radius: 14px;
      font-family: 'Baloo Da 2', cursive;
      font-size: 1.1rem;
      font-weight: 800;
      cursor: pointer;
      transition: transform 0.12s, box-shadow 0.12s;
    }
    .login-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(245,200,66,0.4); }
    .login-err {
      margin-top: 10px;
      font-size: 0.85rem;
      color: #ff6b6b;
      display: none;
    }

    /* ---- DASHBOARD ---- */
    .dashboard { display: none; }
    .dashboard.show { display: block; }

    .dash-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 36px;
      flex-wrap: wrap;
      gap: 12px;
    }
    .dash-title-wrap h1 {
      font-family: 'Baloo Da 2', cursive;
      font-size: clamp(1.6rem, 5vw, 2.4rem);
      font-weight: 800;
      color: var(--gold);
      line-height: 1.1;
    }
    .dash-title-wrap p {
      font-size: 0.85rem;
      color: rgba(255,255,255,0.4);
      margin-top: 4px;
    }
    .logout-btn {
      padding: 10px 24px;
      background: transparent;
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 30px;
      color: rgba(255,255,255,0.5);
      font-family: 'Hind Siliguri', sans-serif;
      font-size: 0.85rem;
      cursor: pointer;
      transition: all 0.2s;
    }
    .logout-btn:hover { border-color: rgba(255,100,100,0.5); color: #ff9999; }

    /* Stats grid */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 16px;
      margin-bottom: 32px;
    }
    .stat-card {
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      border-radius: 20px;
      padding: 28px 24px;
      position: relative;
      overflow: hidden;
      backdrop-filter: blur(8px);
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(0,0,0,0.3); }
    .stat-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--gold), transparent);
    }
    .stat-label {
      font-size: 0.78rem;
      font-weight: 600;
      color: rgba(255,255,255,0.4);
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 10px;
    }
    .stat-value {
      font-family: 'Baloo Da 2', cursive;
      font-size: clamp(2.4rem, 6vw, 3.6rem);
      font-weight: 800;
      color: var(--gold);
      line-height: 1;
      text-shadow: 0 2px 16px rgba(245,200,66,0.35);
    }
    .stat-value.loading::after {
      content: '';
      display: inline-block;
      width: 8px; height: 8px;
      background: var(--gold);
      border-radius: 50%;
      animation: pulse 0.8s ease infinite;
      vertical-align: middle;
      margin-left: 4px;
    }
    @keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.3;transform:scale(0.6)} }
    .stat-sub {
      font-size: 0.78rem;
      color: rgba(255,255,255,0.3);
      margin-top: 6px;
    }
    .stat-icon {
      position: absolute;
      right: 18px; top: 18px;
      font-size: 1.8rem;
      opacity: 0.18;
    }

    /* Refresh button */
    .refresh-row {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 28px;
      flex-wrap: wrap;
    }
    .refresh-btn {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 10px 22px;
      background: rgba(245,200,66,0.1);
      border: 1px solid rgba(245,200,66,0.3);
      border-radius: 30px;
      color: var(--gold);
      font-family: 'Hind Siliguri', sans-serif;
      font-size: 0.9rem;
      cursor: pointer;
      transition: all 0.2s;
    }
    .refresh-btn:hover { background: rgba(245,200,66,0.2); }
    .refresh-btn svg { transition: transform 0.5s; }
    .refresh-btn:hover svg { transform: rotate(180deg); }
    .last-updated {
      font-size: 0.78rem;
      color: rgba(255,255,255,0.25);
    }

    /* Divider */
    .section-title {
      font-family: 'Baloo Da 2', cursive;
      font-size: 1.1rem;
      font-weight: 700;
      color: rgba(255,255,255,0.5);
      margin-bottom: 16px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .section-title::after {
      content: '';
      flex: 1;
      height: 1px;
      background: rgba(255,255,255,0.08);
    }

    /* Sponsor cards */
    .sponsor-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 14px;
      margin-bottom: 32px;
    }
    .sponsor-card {
      background: rgba(255,255,255,0.04);
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 16px;
      padding: 18px 20px;
      display: flex;
      align-items: center;
      gap: 14px;
      text-decoration: none;
      transition: all 0.2s;
    }
    .sponsor-card:hover {
      background: rgba(245,200,66,0.07);
      border-color: rgba(245,200,66,0.25);
      transform: translateY(-2px);
    }
    .sponsor-avatar {
      width: 48px; height: 48px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid rgba(245,200,66,0.3);
      flex-shrink: 0;
      background: rgba(255,255,255,0.08);
    }
    .sponsor-info { flex: 1; min-width: 0; }
    .sponsor-handle {
      font-size: 0.88rem;
      font-weight: 600;
      color: rgba(255,255,255,0.75);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .sponsor-tag {
      font-size: 0.72rem;
      color: var(--gold);
      opacity: 0.6;
      margin-top: 2px;
    }
    .fb-icon { color: #4a9eff; font-size: 1.1rem; }

    /* Footer */
    .dash-footer {
      text-align: center;
      padding-top: 24px;
      border-top: 1px solid rgba(255,255,255,0.06);
      font-size: 0.78rem;
      color: rgba(255,255,255,0.2);
    }
    .back-link {
      display: inline-block;
      margin-top: 10px;
      color: var(--gold);
      opacity: 0.5;
      text-decoration: none;
      font-size: 0.82rem;
      transition: opacity 0.2s;
    }
    .back-link:hover { opacity: 1; }
  </style>
</head>
<body>

<!-- ===== LOGIN ===== -->
<div class="login-screen" id="loginScreen">
  <div class="login-box">
    <div class="login-icon">🔐</div>
    <div class="login-title">Admin Panel</div>
    <div class="login-sub">ঈদ সালামি স্পিনার • Dashboard</div>
    <input class="login-input" type="password" id="passInput" placeholder="পাসওয়ার্ড দিন" autocomplete="off"
      onkeydown="if(event.key==='Enter') doLogin()"/>
    <button class="login-btn" onclick="doLogin()">🔓 প্রবেশ করুন</button>
    <div class="login-err" id="loginErr">❌ পাসওয়ার্ড ভুল!</div>
  </div>
</div>

<!-- ===== DASHBOARD ===== -->
<div class="page">
  <div class="dashboard" id="dashboard">

    <div class="dash-header">
      <div class="dash-title-wrap">
        <h1>🌙 Admin Dashboard</h1>
        <p>ঈদ সালামি স্পিনার — Visitor Analytics</p>
      </div>
      <button class="logout-btn" onclick="doLogout()">🚪 Logout</button>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">👁️</div>
        <div class="stat-label">মোট ভিজিটর</div>
        <div class="stat-value loading" id="totalVisits">—</div>
        <div class="stat-sub">সব সময় মিলিয়ে</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">📅</div>
        <div class="stat-label">আজকের ভিজিট</div>
        <div class="stat-value loading" id="todayVisits">—</div>
        <div class="stat-sub" id="todayDate">লোড হচ্ছে...</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">🌐</div>
        <div class="stat-label">Counter Status</div>
        <div class="stat-value" id="counterStatus" style="font-size:1.4rem">⏳</div>
        <div class="stat-sub" id="counterMsg">চেক করা হচ্ছে...</div>
      </div>
    </div>

    <!-- Refresh -->
    <div class="refresh-row">
      <button class="refresh-btn" onclick="fetchStats()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M23 4v6h-6M1 20v-6h6"/>
          <path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/>
        </svg>
        Refresh
      </button>
      <span class="last-updated" id="lastUpdated">—</span>
    </div>

    <!-- 7-day history -->
    <div id="historySection" style="display:none;margin-bottom:28px;">
      <div class="section-title">গত ৭ দিনের ভিজিট</div>
      <div style="background:rgba(23,107,63,0.3);border:1px solid rgba(245,200,66,0.15);border-radius:16px;padding:20px 16px 12px;">
        <div id="historyWrap" style="display:flex;gap:8px;align-items:flex-end;height:90px;"></div>
      </div>
    </div>

    <!-- Sponsors -->
    <div class="section-title">স্পন্দন তালিকা</div>
    <div class="sponsor-grid">
      <a class="sponsor-card" href="https://www.facebook.com/anwartvo03" target="_blank" rel="noopener">
        <img class="sponsor-avatar" src="https://graph.facebook.com/anwartvo03/picture?type=large" alt="Sponsor 1"
          onerror="this.src='https://ui-avatars.com/api/?name=A&background=176b3f&color=f5c842&size=48'"/>
        <div class="sponsor-info">
          <div class="sponsor-handle">anwartvo03</div>
          <div class="sponsor-tag">স্পনসর ১ · <span class="fb-icon">f</span> Facebook</div>
        </div>
      </a>
      <a class="sponsor-card" href="https://www.facebook.com/profile.php?id=100084826561674" target="_blank" rel="noopener">
        <img class="sponsor-avatar" src="https://graph.facebook.com/100084826561674/picture?type=large" alt="Sponsor 2"
          onerror="this.src='https://ui-avatars.com/api/?name=S2&background=176b3f&color=f5c842&size=48'"/>
        <div class="sponsor-info">
          <div class="sponsor-handle">Sponsor ২</div>
          <div class="sponsor-tag">স্পনসর ২ · <span class="fb-icon">f</span> Facebook</div>
        </div>
      </a>
      <a class="sponsor-card" href="https://www.facebook.com/jawratv49" target="_blank" rel="noopener">
        <img class="sponsor-avatar" src="https://graph.facebook.com/jawratv49/picture?type=large" alt="Sponsor 3"
          onerror="this.src='https://ui-avatars.com/api/?name=J&background=176b3f&color=f5c842&size=48'"/>
        <div class="sponsor-info">
          <div class="sponsor-handle">jawratv49</div>
          <div class="sponsor-tag">স্পনসর ৩ · <span class="fb-icon">f</span> Facebook</div>
        </div>
      </a>
    </div>

    <!-- Footer -->
    <div class="dash-footer">
      ঈদ সালামি স্পিনার Admin Panel • Eid 2026
      <br>
      <a class="back-link" href="index.html">← মূল পেজে ফিরে যাও</a>
    </div>

  </div>
</div>

<script>
  // ======= PASSWORD =======
  const PASS = 'admin'; // এখানে পাসওয়ার্ড পরিবর্তন করো

  function doLogin() {
    const val = document.getElementById('passInput').value;
    if (val === PASS) {
      sessionStorage.setItem('admin_auth', '1');
      document.getElementById('loginScreen').style.display = 'none';
      document.getElementById('dashboard').classList.add('show');
      fetchStats();
      setTodayDate();
    } else {
      const err = document.getElementById('loginErr');
      err.style.display = 'block';
      document.getElementById('passInput').value = '';
      document.getElementById('passInput').focus();
      setTimeout(() => err.style.display = 'none', 2500);
    }
  }

  function doLogout() {
    sessionStorage.removeItem('admin_auth');
    document.getElementById('dashboard').classList.remove('show');
    document.getElementById('loginScreen').style.display = 'flex';
  }

  // Auto-login if session exists
  window.addEventListener('load', () => {
    if (sessionStorage.getItem('admin_auth') === '1') {
      document.getElementById('loginScreen').style.display = 'none';
      document.getElementById('dashboard').classList.add('show');
      fetchStats();
      setTodayDate();
    }
  });

  // ======= STATS =======
  function setTodayDate() {
    const d = new Date();
    const months = ['জানুয়ারি','ফেব্রুয়ারি','মার্চ','এপ্রিল','মে','জুন','জুলাই','আগস্ট','সেপ্টেম্বর','অক্টোবর','নভেম্বর','ডিসেম্বর'];
    document.getElementById('todayDate').textContent = `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
  }

  function toBn(n) {
    if (!n && n !== 0) return '—';
    const bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
    return String(n).replace(/[0-9]/g, d => bn[+d]);
  }

  function setLoading(id) {
    const el = document.getElementById(id);
    el.textContent = '—';
    el.classList.add('loading');
  }

  function setVal(id, val) {
    const el = document.getElementById(id);
    el.textContent = toBn(val);
    el.classList.remove('loading');
  }

  async function fetchStats() {
    setLoading('totalVisits');
    setLoading('todayVisits');
    document.getElementById('counterStatus').textContent = '⏳';
    document.getElementById('counterMsg').textContent = 'লোড হচ্ছে...';

    try {
      const res = await fetch('counter.php?action=get');
      if (!res.ok) throw new Error('HTTP ' + res.status);
      const data = await res.json();

      if (data.status !== 'ok') throw new Error('bad response');

      setVal('totalVisits', data.total);
      setVal('todayVisits', data.today);

      document.getElementById('counterStatus').textContent = '✅';
      document.getElementById('counterMsg').textContent = 'সংযুক্ত ও সক্রিয়';

      // Load history if available
      try {
        const hRes = await fetch('counter.php?action=history');
        const hData = await hRes.json();
        if (hData.history) renderHistory(hData.history);
      } catch(e) {}

    } catch(e) {
      setVal('totalVisits', '?');
      setVal('todayVisits', '?');
      document.getElementById('counterStatus').textContent = '❌';
      document.getElementById('counterMsg').textContent = 'counter.php খুঁজে পাওয়া যায়নি';
    }

    const now = new Date();
    document.getElementById('lastUpdated').textContent =
      `সর্বশেষ আপডেট: ${now.getHours()}:${String(now.getMinutes()).padStart(2,'0')}:${String(now.getSeconds()).padStart(2,'0')}`;
  }

  function renderHistory(history) {
    const wrap = document.getElementById('historyWrap');
    if (!wrap) return;
    const entries = Object.entries(history).slice(0, 7);
    if (!entries.length) return;
    const max = Math.max(...entries.map(e => e[1]), 1);
    wrap.innerHTML = entries.map(([date, count]) => {
      const d = date; // YYYYMMDD
      const label = `${d.slice(6,8)}/${d.slice(4,6)}`;
      const pct = Math.round((count / max) * 100);
      return `<div style="display:flex;flex-direction:column;align-items:center;gap:4px;flex:1;">
        <div style="font-size:0.72rem;color:var(--gold);font-weight:700;">${toBn(count)}</div>
        <div style="width:100%;background:rgba(255,255,255,0.06);border-radius:4px;height:60px;display:flex;align-items:flex-end;overflow:hidden;">
          <div style="width:100%;height:${pct}%;background:linear-gradient(180deg,var(--gold),#c9a020);border-radius:4px;transition:height 0.6s ease;"></div>
        </div>
        <div style="font-size:0.65rem;color:rgba(255,255,255,0.35);">${label}</div>
      </div>`;
    }).join('');
    document.getElementById('historySection').style.display = 'block';
  }

  // Enter key on password
  document.addEventListener('keydown', e => {
    if (e.key === 'Enter' && document.getElementById('loginScreen').style.display !== 'none') doLogin();
  });
</script>
</body>
</html>