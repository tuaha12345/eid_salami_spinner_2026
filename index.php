<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🌙</text></svg>">
  <title> ঈদ সালামি স্পিনার!</title>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@400;600;800&family=Hind+Siliguri:wght@300;400;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --green-dark: #0d4a2e;
      --green-mid: #176b3f;
      --green-light: #23a05a;
      --gold: #f5c842;
      --gold-dark: #c9a020;
      --red: #e63946;
      --cream: #fdf6e3;
      --white: #ffffff;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      background: var(--green-dark);
      font-family: 'Hind Siliguri', sans-serif;
      min-height: 100vh;
      overflow-x: hidden;
      position: relative;
    }

    .stars {
      position: fixed;
      inset: 0;
      pointer-events: none;
      z-index: 0;
      overflow: hidden;
    }
    .star {
      position: absolute;
      background: var(--gold);
      border-radius: 50%;
      animation: twinkle var(--dur) ease-in-out infinite alternate;
      opacity: 0.7;
    }
    @keyframes twinkle { from { opacity: 0.2; transform: scale(0.8); } to { opacity: 1; transform: scale(1.2); } }

    .pattern-bg {
      position: fixed;
      inset: 0;
      pointer-events: none;
      z-index: 0;
      background-image:
        radial-gradient(circle at 20% 20%, rgba(245,200,66,0.07) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(35,160,90,0.12) 0%, transparent 50%);
    }

    .header {
      position: relative;
      z-index: 10;
      text-align: center;
      padding: 36px 20px 8px;
    }
    .moon-row {
      font-size: 2.8rem;
      letter-spacing: 8px;
      animation: float 3s ease-in-out infinite;
    }
    @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }

    h1 {
      font-family: 'Baloo Da 2', cursive;
      font-size: clamp(2.2rem, 6vw, 3.8rem);
      font-weight: 800;
      color: var(--gold);
      text-shadow: 0 2px 18px rgba(245,200,66,0.4), 0 0 40px rgba(245,200,66,0.2);
      line-height: 1.1;
      margin-top: 6px;
    }
    h1 span { color: var(--white); }

    .subtitle {
      margin-top: 10px;
      font-size: 1.08rem;
      color: rgba(255,255,255,0.75);
      letter-spacing: 0.5px;
    }

    .main {
      position: relative;
      z-index: 10;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 24px;
      padding: 20px 16px 40px;
    }

    /* Wheel container */
    .wheel-wrap {
      position: relative;
      width: min(420px, 92vw);
      height: min(420px, 92vw);
      filter: drop-shadow(0 8px 40px rgba(0,0,0,0.5));
      transition: opacity 0.4s, transform 0.4s;
    }
    .wheel-wrap.hidden {
      opacity: 0;
      pointer-events: none;
      transform: scale(0.85);
      height: 0;
      overflow: hidden;
    }

    canvas#wheel {
      width: 100%;
      height: 100%;
      display: block;
    }

    .pointer {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 0;
      height: 0;
      z-index: 20;
      pointer-events: none;
    }
    .pointer-pin {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 22px;
      height: 22px;
      background: var(--white);
      border-radius: 50%;
      border: 3px solid var(--gold-dark);
      box-shadow: 0 2px 8px rgba(0,0,0,0.4);
      z-index: 21;
    }
    .arrow-right {
      position: absolute;
      right: -22px;
      top: 50%;
      transform: translateY(-50%);
      width: 0;
      height: 0;
      border-top: 18px solid transparent;
      border-bottom: 18px solid transparent;
      border-left: 32px solid var(--gold);
      filter: drop-shadow(0 2px 4px rgba(0,0,0,0.4));
      z-index: 22;
    }

    .spin-btn-wrap {
      transition: opacity 0.4s, transform 0.4s;
    }
    .spin-btn-wrap.hidden {
      opacity: 0;
      pointer-events: none;
      height: 0;
      overflow: hidden;
    }

    .spin-btn {
      font-family: 'Baloo Da 2', cursive;
      font-size: 1.35rem;
      font-weight: 800;
      padding: 16px 52px;
      background: linear-gradient(135deg, var(--gold) 0%, #ffaa00 100%);
      color: var(--green-dark);
      border: none;
      border-radius: 60px;
      cursor: pointer;
      box-shadow: 0 6px 28px rgba(245,200,66,0.4), 0 2px 0 var(--gold-dark);
      transition: transform 0.12s, box-shadow 0.12s;
      letter-spacing: 1px;
      position: relative;
      overflow: hidden;
    }
    .spin-btn:hover:not(:disabled) {
      transform: translateY(-3px) scale(1.04);
      box-shadow: 0 10px 32px rgba(245,200,66,0.55), 0 2px 0 var(--gold-dark);
    }
    .spin-btn:active:not(:disabled) { transform: scale(0.97); }
    .spin-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
    .spin-btn::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(120deg, transparent 30%, rgba(255,255,255,0.35) 50%, transparent 70%);
      transform: translateX(-100%);
      transition: transform 0.5s;
    }
    .spin-btn:hover::after { transform: translateX(100%); }

    /* ========= NOTE DISPLAY ========= */
    .note-display {
      display: none;
      flex-direction: column;
      align-items: center;
      gap: 20px;
      animation: popIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .note-display.show { display: flex; }

    @keyframes popIn {
      from { opacity: 0; transform: scale(0.6) translateY(30px) rotate(-5deg); }
      to   { opacity: 1; transform: scale(1) translateY(0) rotate(0deg); }
    }

    .note-svg-wrap {
      filter: drop-shadow(0 16px 48px rgba(0,0,0,0.6)) drop-shadow(0 4px 12px rgba(0,0,0,0.4));
      animation: noteFloat 3s ease-in-out infinite;
    }
    @keyframes noteFloat {
      0%,100% { transform: translateY(0) rotate(-1deg); }
      50%      { transform: translateY(-10px) rotate(1deg); }
    }

    .note-msg {
      background: linear-gradient(135deg, rgba(23,107,63,0.85) 0%, rgba(13,74,46,0.95) 100%);
      border: 2px solid var(--gold);
      border-radius: 20px;
      padding: 20px 32px;
      text-align: center;
      max-width: 400px;
      width: 100%;
      box-shadow: 0 8px 40px rgba(0,0,0,0.3), inset 0 1px 0 rgba(255,255,255,0.1);
    }
    .note-msg .msg-emoji { font-size: 2rem; }
    .note-msg .msg-text {
      margin-top: 8px;
      font-size: 1.05rem;
      color: var(--white);
      line-height: 1.6;
      font-weight: 600;
    }

    .replay-btn {
      font-family: 'Baloo Da 2', cursive;
      font-size: 1.1rem;
      font-weight: 800;
      padding: 14px 44px;
      background: transparent;
      color: var(--gold);
      border: 2px solid var(--gold);
      border-radius: 60px;
      cursor: pointer;
      transition: all 0.2s;
      letter-spacing: 1px;
    }
    .replay-btn:hover {
      background: var(--gold);
      color: var(--green-dark);
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(245,200,66,0.4);
    }

    /* Confetti */
    .confetti-piece {
      position: fixed;
      width: 10px;
      height: 14px;
      top: -20px;
      border-radius: 2px;
      animation: confettiFall linear forwards;
      pointer-events: none;
      z-index: 9999;
    }
    @keyframes confettiFall {
      0% { transform: translateY(0) rotate(0deg) translateX(0); opacity: 1; }
      80% { opacity: 1; }
      100% { transform: translateY(100vh) rotate(720deg) translateX(var(--drift)); opacity: 0; }
    }

    .footer {
      position: relative;
      z-index: 10;
      text-align: center;
      padding: 16px;
      color: rgba(255,255,255,0.35);
      font-size: 0.82rem;
    }

    .ornament {
      display: flex;
      align-items: center;
      gap: 12px;
      color: var(--gold);
      font-size: 1.2rem;
      opacity: 0.5;
    }
    .ornament::before, .ornament::after {
      content: '';
      flex: 1;
      height: 1px;
      background: linear-gradient(90deg, transparent, var(--gold), transparent);
    }

    .lanterns {
      display: flex;
      justify-content: center;
      gap: 28px;
      font-size: 2.4rem;
      animation: swayLanterns 3s ease-in-out infinite alternate;
    }
    @keyframes swayLanterns {
      from { transform: rotate(-3deg); }
      to { transform: rotate(3deg); }
    }

    .tick-flash {
      position: absolute;
      top: 50%;
      right: -30px;
      transform: translateY(-50%);
      width: 10px;
      height: 10px;
      background: var(--gold);
      border-radius: 50%;
      pointer-events: none;
      opacity: 0;
    }
    .tick-flash.active { animation: tickFlash 0.1s ease; }
    @keyframes tickFlash { 0%{opacity:1;transform:translateY(-50%) scale(1.5)} 100%{opacity:0;transform:translateY(-50%) scale(0.5)} }

    /* 0 taka sad screen */
    .zero-overlay {
      display: none;
      flex-direction: column;
      align-items: center;
      gap: 16px;
      animation: popIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .zero-overlay.show { display: flex; }
    .zero-big {
      font-family: 'Baloo Da 2', cursive;
      font-size: clamp(5rem, 20vw, 10rem);
      font-weight: 800;
      color: #888;
      text-shadow: 0 4px 24px rgba(0,0,0,0.5);
      line-height: 1;
      animation: shakeSad 0.5s ease 0.3s;
    }
    @keyframes shakeSad {
      0%,100%{transform:translateX(0)} 20%{transform:translateX(-10px)} 40%{transform:translateX(10px)} 60%{transform:translateX(-8px)} 80%{transform:translateX(8px)}
    }
    .zero-msg {
      background: linear-gradient(135deg, rgba(80,30,30,0.9) 0%, rgba(40,10,10,0.95) 100%);
      border: 2px solid #888;
      border-radius: 20px;
      padding: 20px 32px;
      text-align: center;
      max-width: 400px;
      width: 100%;
    }
    .zero-msg .msg-emoji { font-size: 2.4rem; }
    .zero-msg .msg-text {
      margin-top: 8px;
      font-size: 1.05rem;
      color: #ccc;
      line-height: 1.6;
      font-weight: 600;
    }

    /* ======= SPONSOR SECTION ======= */
    .sponsor-section {
      position: relative;
      z-index: 10;
      text-align: center;
      padding: 28px 20px 36px;
      border-top: 1px solid rgba(245,200,66,0.15);
      margin-top: 8px;
    }
    .sponsor-title {
      font-family: 'Hind Siliguri', sans-serif;
      font-size: 0.78rem;
      font-weight: 600;
      color: rgba(255,255,255,0.35);
      letter-spacing: 3px;
      text-transform: uppercase;
      margin-bottom: 18px;
    }
    .sponsor-list {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 28px;
      flex-wrap: wrap;
    }
    .sponsor-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 8px;
      text-decoration: none;
      transition: transform 0.2s;
    }
    .sponsor-item:hover { transform: translateY(-3px) scale(1.06); }
    .sponsor-logo {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid rgba(245,200,66,0.4);
      box-shadow: 0 4px 16px rgba(0,0,0,0.4);
      background: rgba(255,255,255,0.08);
    }
    .sponsor-name {
      font-family: 'Hind Siliguri', sans-serif;
      font-size: 0.72rem;
      color: rgba(255,255,255,0.45);
      max-width: 80px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    /* ======= NOTE SVG RESPONSIVE ======= */
    .note-svg-wrap svg {
      width: min(360px, 90vw);
      height: auto;
    }

    /* ======= MOBILE RESPONSIVE ======= */
    @media (max-width: 480px) {
      .header { padding: 24px 16px 6px; }
      .moon-row { font-size: 2rem; letter-spacing: 4px; }
      h1 { font-size: clamp(1.8rem, 8vw, 2.6rem); }
      .subtitle { font-size: 0.92rem; }
      .lanterns { font-size: 1.8rem; gap: 18px; }

      /* Wheel: leave room for arrow on right */
      .main { padding: 14px 8px 32px; gap: 18px; }
      .wheel-wrap {
        width: min(340px, 82vw);
        height: min(340px, 82vw);
        margin-right: 28px; /* space for arrow pointer */
      }
      .arrow-right {
        right: -18px;
        border-top: 14px solid transparent;
        border-bottom: 14px solid transparent;
        border-left: 24px solid var(--gold);
      }
      .tick-flash { right: -24px; }

      /* Spin button */
      .spin-btn { font-size: 1.1rem; padding: 14px 36px; }

      /* Note card */
      .note-msg { padding: 16px 18px; }
      .note-msg .msg-text { font-size: 0.92rem; }
      .note-msg .msg-emoji { font-size: 1.6rem; }

      /* Zero screen */
      .zero-big { font-size: clamp(3.5rem, 18vw, 6rem); }
      .zero-msg { padding: 16px 18px; }
      .zero-msg .msg-text { font-size: 0.92rem; }
      .zero-msg .msg-emoji { font-size: 1.8rem; }

      /* Replay button */
      .replay-btn { font-size: 0.95rem; padding: 12px 32px; }

      /* Ornament */
      .ornament { font-size: 0.85rem; gap: 8px; }

      /* Sponsor */
      .sponsor-section { padding: 20px 16px 28px; }
      .sponsor-list { gap: 18px; }
      .sponsor-logo { width: 50px; height: 50px; }
      .sponsor-name { font-size: 0.65rem; max-width: 68px; }

      /* Footer */
      .footer { font-size: 0.74rem; padding: 12px 16px; }
    }

    @media (max-width: 360px) {
      .wheel-wrap {
        width: 78vw;
        height: 78vw;
        margin-right: 24px;
      }
      h1 { font-size: 1.6rem; }
      .spin-btn { font-size: 1rem; padding: 12px 28px; }
    }
  </style>
</head>
<body>

<!-- Sound -->
<audio id="fahSound" src="sounds/fahhh.mp3" preload="auto"></audio>

<!-- 500tk video overlay -->
<div id="videoOverlay" style="display:none;position:fixed;inset:0;z-index:9998;background:rgba(0,0,0,0.95);justify-content:center;align-items:center;flex-direction:column;gap:12px;padding:16px;">
  <video id="taka500Video" src="videos/500tk.mp4" playsinline style="width:100%;max-width:560px;max-height:75vh;border-radius:14px;box-shadow:0 8px 48px rgba(0,0,0,0.8);object-fit:contain;"></video>
  <p style="color:rgba(255,255,255,0.4);font-family:'Hind Siliguri',sans-serif;font-size:0.82rem;text-align:center;">ভিডিও শেষ হলে result দেখাবে...</p>
</div>

<div class="stars" id="stars"></div>
<div class="pattern-bg"></div>

<div class="header">
  <div class="moon-row">🌙 ✨ 🌙</div>
  <h1>ঈদ <span>সালামি</span> স্পিনার!</h1>
  <p class="subtitle">সালামি চাইতে যাওয়ার আগে মানসিক প্রস্তুতি নিন 😂</p>
  <br>
  <div class="lanterns">🏮 🏮 🏮</div>
</div>

<div class="main">

  <!-- WHEEL -->
  <div class="wheel-wrap" id="wheelWrap">
    <canvas id="wheel" width="420" height="420"></canvas>
    <div class="pointer"><div class="pointer-pin"></div></div>
    <div class="arrow-right" id="arrow"></div>
    <div class="tick-flash" id="tickFlash"></div>
  </div>

  <!-- SPIN BUTTON -->
  <div class="spin-btn-wrap" id="spinBtnWrap">
    <button class="spin-btn" id="spinBtn" onclick="spin()">🎰 ঘোরাও!</button>
  </div>

  <!-- NOTE DISPLAY (non-zero result) -->
  <div class="note-display" id="noteDisplay">
    <div class="note-svg-wrap" id="noteSvgWrap"></div>
    <div class="note-msg" id="noteMsg">
      <div class="msg-emoji" id="noteEmoji"></div>
      <div class="msg-text" id="noteMsgText"></div>
    </div>
    <button class="replay-btn" onclick="resetGame()">🔄 আবার খেলো!</button>
  </div>

  <!-- ZERO TAKA DISPLAY -->
  <div class="zero-overlay" id="zeroOverlay">
    <div class="zero-big">০ টাকা</div>
    <div class="zero-msg">
      <div class="msg-emoji">💀😭🪦</div>
      <div class="msg-text" id="zeroMsgText"></div>
    </div>
    <button class="replay-btn" onclick="resetGame()">🔄 আবার চেষ্টা করো!</button>
  </div>

  <div class="ornament">✦ ঈদ মুবারাক — এখন সালামি চাইতে যাও ✦</div>
</div>

<div class="footer">Made with 😭 &amp; হাসির কান্না for Eid 2026 • সালামি না পেলে আমাদের দোষ নেই 🙏</div>

<!-- SPONSOR SECTION -->
<div class="sponsor-section">
  <div class="sponsor-title">✦ --- spontaneous by --- ✦</div>
  <div class="sponsor-list">
    <a class="sponsor-item" href="https://www.facebook.com/anwartvo03" target="_blank" rel="noopener">
      <img class="sponsor-logo" src="https://graph.facebook.com/anwartvo03/picture?type=large" alt="Sponsor 1" onerror="this.src='https://ui-avatars.com/api/?name=S1&background=176b3f&color=f5c842&size=60'"/>
      <span class="sponsor-name">anwartvo03</span>
    </a>
    
        <a class="sponsor-item" href="https://www.facebook.com/ProthomAluNews.bd" target="_blank" rel="noopener">
      <img class="sponsor-logo" src="https://scontent.fdac41-1.fna.fbcdn.net/v/t39.30808-6/548269600_753302551023085_1377695016537212016_n.jpg?_nc_cat=110&ccb=1-7&_nc_sid=1d70fc&_nc_ohc=0n1J6vRjnf4Q7kNvwFHNQTh&_nc_oc=Adq34FwJqopjPYvJBADc7BsRUTXQSS5VHFojCGRCkqYIBhL82TMpBNdb2Fuv-hTxrLc&_nc_zt=23&_nc_ht=scontent.fdac41-1.fna&_nc_gid=YmpF2AeqKevLQM-FRdpGQw&_nc_ss=8&oh=00_AfxawZYXt9QtHOb_EXSCZ3AyLMQLcY3wZFWTDsPysspHfw&oe=69C0FC0C" alt="Sponsor 1" onerror="this.src='https://ui-avatars.com/api/?name=S1&background=176b3f&color=f5c842&size=60'"/>
      <span class="sponsor-name">Prothom Alu</span>
    </a>

    <a class="sponsor-item" href="https://www.facebook.com/jawratv49" target="_blank" rel="noopener">
      <img class="sponsor-logo" src="https://graph.facebook.com/jawratv49/picture?type=large" alt="Sponsor 3" onerror="this.src='https://ui-avatars.com/api/?name=S3&background=176b3f&color=f5c842&size=60'"/>
      <span class="sponsor-name">jawratv49</span>
    </a>
  </div>
</div>

<script>
  // Stars
  const starsEl = document.getElementById('stars');
  for (let i = 0; i < 60; i++) {
    const s = document.createElement('div');
    s.className = 'star';
    const size = Math.random() * 3 + 1;
    s.style.cssText = `width:${size}px;height:${size}px;left:${Math.random()*100}%;top:${Math.random()*100}%;--dur:${1.5+Math.random()*3}s;animation-delay:${Math.random()*3}s;`;
    starsEl.appendChild(s);
  }

  // ======= SEGMENTS =======
  const segments = [
    { label: '০ টাকা',   amount: 0,    color: '#3a3a4a', text: '#aaa' },
    { label: '১ টাকা',   amount: 1,    color: '#c0392b', text: '#fff' },
    { label: '২ টাকা',   amount: 2,    color: '#e67e22', text: '#fff' },
    { label: '৫ টাকা',   amount: 5,    color: '#8B6914', text: '#fff' },
    { label: '১০ টাকা',  amount: 10,   color: '#7B1A1A', text: '#fff' },
    { label: '০ টাকা',   amount: 0,    color: '#2e2e3e', text: '#999' },
    { label: '২০ টাকা',  amount: 20,   color: '#4a7c2f', text: '#fff' },
    { label: '৫০ টাকা',  amount: 50,   color: '#6c3483', text: '#fff' },
    { label: '১০০ টাকা', amount: 100,  color: '#1a4f9c', text: '#fff' },
    { label: '২০০ টাকা', amount: 200,  color: '#b06000', text: '#fff' },
    { label: '৫০০ টাকা', amount: 500,  color: '#0e6b3a', text: '#fff' },
    { label: '১০০০ টাকা',amount: 1000, color: '#8B1A1A', text: '#ffd700' },
  ];

  const NUM = segments.length;
  const ARC = (2 * Math.PI) / NUM;

  // ======= CANVAS =======
  const canvas = document.getElementById('wheel');
  const ctx = canvas.getContext('2d');
  const SIZE = 420;
  canvas.width = SIZE;
  canvas.height = SIZE;
  const CX = SIZE/2, CY = SIZE/2, R = SIZE/2 - 14;

  let currentAngle = 0;
  let spinning = false;

  function drawWheel(angle) {
    ctx.clearRect(0, 0, SIZE, SIZE);
    const grad = ctx.createRadialGradient(CX, CY, R-10, CX, CY, R+10);
    grad.addColorStop(0, 'rgba(245,200,66,0.6)');
    grad.addColorStop(1, 'transparent');
    ctx.beginPath(); ctx.arc(CX,CY,R+10,0,2*Math.PI); ctx.fillStyle=grad; ctx.fill();
    ctx.beginPath(); ctx.arc(CX,CY,R+6,0,2*Math.PI); ctx.lineWidth=6; ctx.strokeStyle='#f5c842'; ctx.stroke();

    for (let i=0; i<NUM; i++) {
      const sa = angle + i*ARC, ea = sa + ARC;
      const seg = segments[i];
      ctx.beginPath(); ctx.moveTo(CX,CY); ctx.arc(CX,CY,R,sa,ea); ctx.closePath();
      ctx.fillStyle = seg.color; ctx.fill();
      ctx.beginPath(); ctx.moveTo(CX,CY); ctx.arc(CX,CY,R,sa,ea); ctx.closePath();
      ctx.strokeStyle='rgba(255,255,255,0.25)'; ctx.lineWidth=1.5; ctx.stroke();
      ctx.save(); ctx.translate(CX,CY); ctx.rotate(sa+ARC/2);
      ctx.textAlign='right'; ctx.fillStyle=seg.text;
      ctx.font=`bold ${NUM>8?13:15}px 'Hind Siliguri',sans-serif`;
      ctx.shadowColor='rgba(0,0,0,0.6)'; ctx.shadowBlur=4;
      ctx.fillText(seg.label, R-12, 5); ctx.restore();
    }

    ctx.beginPath(); ctx.arc(CX,CY,38,0,2*Math.PI);
    const cG = ctx.createRadialGradient(CX-8,CY-8,0,CX,CY,38);
    cG.addColorStop(0,'#ffe066'); cG.addColorStop(1,'#c9a020');
    ctx.fillStyle=cG; ctx.fill(); ctx.lineWidth=3; ctx.strokeStyle='#fff'; ctx.stroke();
    ctx.font='22px serif'; ctx.textAlign='center'; ctx.textBaseline='middle';
    ctx.shadowColor='transparent'; ctx.fillText('🌙',CX,CY);
  }
  drawWheel(currentAngle);

  // ======= MESSAGES =======
  const messages = {
    0:    { msg: "শূন্য! একদম শূন্য! তোমার হাত ভরে সালামি দেওয়ার বদলে সবাই তোমার মুখের দিকে তাকিয়ে হাসছে! কান্না আটকাও ভাই! 😭 তুমি আজ officially সালামি-less।", emoji: "💀😭🪦" },
    1:    { msg: "১ টাকা! ভাই তুমি কি সত্যিই সালামি চাইতে গিয়েছিলে নাকি ভিক্ষা করতে গিয়েছিলে? 😭 এই টাকায় কি করবে এখন, ফ্রেমে বাঁধাও?", emoji: "😭🖼️" },
    2:    { msg: "২ টাকা পেয়ে তুমি কি হাসলে নাকি কাঁদলে? 😂 মুখের expression টা এখন নিশ্চয়ই অসাধারণ একটা কিছু হয়েছে!", emoji: "😂😐" },
    5:    { msg: "৫ টাকা! তুমি এত বড় হইছো, এত পড়ালেখা করলে — শেষমেশ ৫ টাকার মালিক! 🎓 তোমার জীবনের সাফল্য এটাই।", emoji: "😅🎓" },
    10:   { msg: "১০ টাকা পেয়ে তুমি মনে মনে কি বললে? 'শুকরিয়া' নাকি 'এইটুকু?!' 😤 মুখে হাসি কিন্তু ভেতরে আগ্নেয়গিরি!", emoji: "🌋😇" },
    20:   { msg: "২০ টাকা! তুমি এখন ভাবছো এই টাকায় কি কিনবে, তাই না? 😄 সত্যি কথা বলো — মাথায় চিপসের প্যাকেট আসছে!", emoji: "👑🍟" },
    50:   { msg: "৫০ টাকা! তুমি নিশ্চয়ই সেলাম দেওয়ার সময় সবচেয়ে মিষ্টি হাসিটা দিয়েছিলে, তাই না? 😁 ইনভেস্টমেন্ট সফল!", emoji: "😁💼" },
    100:  { msg: "১০০ টাকা! তুমি কি জুমার নামাজে গিয়েছিলে নাকি পরীক্ষায় ভালো করেছিলে? যাই হোক, এইবার তুমি একটু VIP! 😎", emoji: "😎💯" },
    200:  { msg: "২০০ টাকা! ভাই তুমি কি এই ঈদে extra মিষ্টি ছিলে? নাকি কেউ সত্যিই তোমাকে ভালোবাসে? 😍 এই টাকায় ভালো কিছু খাও!", emoji: "🎉💵😍" },
    500:  { msg: "৫০০ টাকা?! তুমি কি গোপনে কোনো ভালো কাজ করেছিলে? নাকি সারাবছর এত ভালো ছিলে যে সবাই অবাক?! 🤩 তোমার দিন আজ!", emoji: "🤩🔥💰" },
    1000: { msg: "১০০০ টাকা?! তুমি কি সত্যিই এটা বিশ্বাস করছো? 😱 ভাই স্ক্রিনশট নাও, সেভ করো — এই মুহূর্ত জীবনে একবারই আসে! তুমি legend! 👑", emoji: "🤑👑🏆" },
  };

  // ======= CURRENCY NOTE SVGs =======
  // Colors roughly matching real BD taka notes
  const noteStyles = {
    1:    { bg1:'#9e9e9e', bg2:'#bdbdbd', stripe:'#757575', numColor:'#1a1a1a', label:'এক টাকা' },
    2:    { bg1:'#78909c', bg2:'#90a4ae', stripe:'#546e7a', numColor:'#fff',    label:'দুই টাকা' },
    5:    { bg1:'#7b5e3a', bg2:'#a0744a', stripe:'#5d4037', numColor:'#fff',    label:'পাঁচ টাকা' },
    10:   { bg1:'#8e2424', bg2:'#b03030', stripe:'#6b1a1a', numColor:'#ffd700', label:'দশ টাকা' },
    20:   { bg1:'#4a7c2f', bg2:'#5e9c3a', stripe:'#355c1f', numColor:'#fff',    label:'বিশ টাকা' },
    50:   { bg1:'#6c3483', bg2:'#8e44ad', stripe:'#512e6f', numColor:'#ffd700', label:'পঞ্চাশ টাকা' },
    100:  { bg1:'#1565c0', bg2:'#1e88e5', stripe:'#0d47a1', numColor:'#ffd700', label:'একশত টাকা' },
    200:  { bg1:'#b06000', bg2:'#d4800a', stripe:'#8a4a00', numColor:'#fff',    label:'দুইশত টাকা' },
    500:  { bg1:'#1b5e20', bg2:'#2e7d32', stripe:'#0a3d10', numColor:'#ffd700', label:'পাঁচশত টাকা' },
    1000: { bg1:'#7b1414', bg2:'#9e2020', stripe:'#5c0e0e', numColor:'#ffd700', label:'এক হাজার টাকা' },
  };

  function makeBDNote(amount) {
    const n = noteStyles[amount];
    const numStr = toBengaliNum(amount);
    const w = 360, h = 170;

    return `<svg viewBox="0 0 ${w} ${h}" xmlns="http://www.w3.org/2000/svg" style="width:min(360px,90vw);height:auto;border-radius:14px;display:block;">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="${n.bg1}"/>
      <stop offset="100%" stop-color="${n.bg2}"/>
    </linearGradient>
    <linearGradient id="shine" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="rgba(255,255,255,0.18)"/>
      <stop offset="100%" stop-color="rgba(0,0,0,0.12)"/>
    </linearGradient>
    <pattern id="dots" x="0" y="0" width="18" height="18" patternUnits="userSpaceOnUse">
      <circle cx="9" cy="9" r="1.2" fill="rgba(255,255,255,0.08)"/>
    </pattern>
    <filter id="noteShadow"><feDropShadow dx="0" dy="3" stdDeviation="4" flood-opacity="0.3"/></filter>
  </defs>

  <!-- Note body -->
  <rect width="${w}" height="${h}" rx="14" fill="url(#bg)" filter="url(#noteShadow)"/>
  <rect width="${w}" height="${h}" rx="14" fill="url(#dots)"/>
  <rect width="${w}" height="${h}" rx="14" fill="url(#shine)"/>

  <!-- Left color band -->
  <rect x="0" y="0" width="54" height="${h}" rx="14" fill="${n.stripe}" opacity="0.9"/>
  <rect x="40" y="0" width="14" height="${h}" fill="${n.bg1}" opacity="0.5"/>

  <!-- Right color band -->
  <rect x="${w-54}" y="0" width="54" height="${h}" rx="14" fill="${n.stripe}" opacity="0.7"/>
  <rect x="${w-54}" y="0" width="14" height="${h}" fill="${n.bg2}" opacity="0.5"/>

  <!-- Border -->
  <rect x="2" y="2" width="${w-4}" height="${h-4}" rx="12" fill="none" stroke="rgba(255,255,255,0.35)" stroke-width="1.5"/>

  <!-- Inner double border -->
  <rect x="62" y="10" width="${w-124}" height="${h-20}" rx="8" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="1" stroke-dasharray="4,3"/>

  <!-- Decorative geometric circles left -->
  <circle cx="27" cy="${h/2}" r="20" fill="none" stroke="rgba(255,255,255,0.25)" stroke-width="1.5"/>
  <circle cx="27" cy="${h/2}" r="13" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="1"/>
  <circle cx="27" cy="${h/2}" r="6"  fill="rgba(255,255,255,0.15)"/>

  <!-- Decorative geometric circles right -->
  <circle cx="${w-27}" cy="${h/2}" r="20" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="1.5"/>
  <circle cx="${w-27}" cy="${h/2}" r="13" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="1"/>
  <circle cx="${w-27}" cy="${h/2}" r="6"  fill="rgba(255,255,255,0.12)"/>

  <!-- Horizontal lines decoration -->
  <line x1="68" y1="24" x2="${w-68}" y2="24" stroke="rgba(255,255,255,0.15)" stroke-width="0.8"/>
  <line x1="68" y1="${h-24}" x2="${w-68}" y2="${h-24}" stroke="rgba(255,255,255,0.15)" stroke-width="0.8"/>

  <!-- Bangladesh text top -->
  <text x="${w/2}" y="30" text-anchor="middle" font-family="'Hind Siliguri',sans-serif" font-size="11" font-weight="600" fill="rgba(255,255,255,0.65)" letter-spacing="3">বাংলাদেশ ব্যাংক</text>

  <!-- Big denomination number CENTER -->
  <text x="${w/2}" y="${h/2+28}" text-anchor="middle" font-family="'Baloo Da 2',cursive" font-size="72" font-weight="800" fill="${n.numColor}" opacity="0.95"
    style="text-shadow:0 2px 8px rgba(0,0,0,0.4)">${numStr}</text>

  <!-- Label below number -->
  <text x="${w/2}" y="${h-18}" text-anchor="middle" font-family="'Hind Siliguri',sans-serif" font-size="11" font-weight="600" fill="rgba(255,255,255,0.65)" letter-spacing="2">${n.label}</text>

  <!-- Corner numerals -->
  <text x="68" y="26" font-family="'Baloo Da 2',cursive" font-size="13" font-weight="700" fill="rgba(255,255,255,0.5)">${numStr}</text>
  <text x="${w-68}" y="26" text-anchor="end" font-family="'Baloo Da 2',cursive" font-size="13" font-weight="700" fill="rgba(255,255,255,0.5)">${numStr}</text>
  <text x="68" y="${h-14}" font-family="'Baloo Da 2',cursive" font-size="13" font-weight="700" fill="rgba(255,255,255,0.5)">${numStr}</text>
  <text x="${w-68}" y="${h-14}" text-anchor="end" font-family="'Baloo Da 2',cursive" font-size="13" font-weight="700" fill="rgba(255,255,255,0.5)">${numStr}</text>

  <!-- Shimmer overlay -->
  <rect width="${w}" height="${h}" rx="14" fill="url(#shine)" opacity="0.4"/>
</svg>`;
  }

  function toBengaliNum(n) {
    const bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
    return String(n).split('').map(d => /[0-9]/.test(d) ? bn[+d] : d).join('');
  }

  // ======= SPIN LOGIC =======
  function spin() {
    if (spinning) return;
    spinning = true;
    document.getElementById('spinBtn').disabled = true;

    const winIdx = Math.floor(Math.random() * NUM);
    const extraSpins = (5 + Math.floor(Math.random() * 5)) * 2 * Math.PI;
    const targetAngle = -(winIdx + 0.5) * ARC + (Math.random() - 0.5) * ARC * 0.6;
    const totalSpin = extraSpins + ((targetAngle - currentAngle) % (2*Math.PI) + 2*Math.PI) % (2*Math.PI);
    const finalAngle = currentAngle + totalSpin;

    const duration = 4500 + Math.random() * 1000;
    const startTime = performance.now();
    const startAngle = currentAngle;
    let lastSegIdx = -1;

    function easeOut(t) { return 1 - Math.pow(1-t, 4); }

    function animate(now) {
      const elapsed = now - startTime;
      const t = Math.min(elapsed / duration, 1);
      currentAngle = startAngle + totalSpin * easeOut(t);
      drawWheel(currentAngle);

      const norm = ((currentAngle%(2*Math.PI))+2*Math.PI)%(2*Math.PI);
      const segIdx = Math.floor((((-norm)+2*Math.PI)%(2*Math.PI))/ARC)%NUM;
      if (segIdx !== lastSegIdx) { lastSegIdx = segIdx; flashTick(); }

      if (t < 1) {
        requestAnimationFrame(animate);
      } else {
        currentAngle = finalAngle;
        drawWheel(currentAngle);
        spinning = false;
        showResult(segments[winIdx]);
      }
    }
    requestAnimationFrame(animate);
  }

  function flashTick() {
    const tf = document.getElementById('tickFlash');
    tf.classList.remove('active');
    void tf.offsetWidth;
    tf.classList.add('active');
  }

  // Video filenames per amount — all using 500tk.mp4 as placeholder for now
  const videoFiles = {
    1: 'videos/1tk.mp4',
    2: 'videos/2tk.mp4',
    5: 'videos/5tk.mp4',
    10: 'videos/10tk.mp4',
    20: 'videos/20tk.mp4',
    50: 'videos/50tk.mp4',
    100: 'videos/100tk.mp4',
    200: 'videos/200tk.mp4',
    500: 'videos/500tk.mp4',
    1000: 'videos/1000tk.mp4',
  };

  function showResult(seg) {
    document.getElementById('wheelWrap').classList.add('hidden');
    document.getElementById('spinBtnWrap').classList.add('hidden');

    const info = messages[seg.amount];

    if (seg.amount === 0) {
      const audio = document.getElementById('fahSound');
      audio.currentTime = 0;
      audio.play().catch(()=>{});
      // Play second time after first ends
      audio.onended = () => {
        audio.onended = null;
        audio.currentTime = 0;
        audio.play().catch(()=>{});
      };
      document.getElementById('zeroMsgText').textContent = info.msg;
      document.getElementById('zeroOverlay').classList.add('show');

    } else {
      // Play video first, then show note result
      const overlay = document.getElementById('videoOverlay');
      const vid = document.getElementById('taka500Video');
      vid.src = videoFiles[seg.amount];
      overlay.style.display = 'flex';
      vid.currentTime = 0;
      vid.play().catch(()=>{});

      function afterVideo() {
        vid.onended = null;
        overlay.style.display = 'none';
        showNoteResult(seg, info);
      }
      vid.onended = afterVideo;
      // Fallback after 6s
      setTimeout(() => {
        if (overlay.style.display !== 'none') afterVideo();
      }, 6000);
    }
  }

  function show500Result(seg, info) {
    document.getElementById('noteSvgWrap').innerHTML = makeBDNote(seg.amount);
    document.getElementById('noteEmoji').textContent = info.emoji;
    document.getElementById('noteMsgText').textContent = info.msg;
    document.getElementById('noteDisplay').classList.add('show');
    launchConfetti(80);
  }

  function showNoteResult(seg, info) {
    document.getElementById('noteSvgWrap').innerHTML = makeBDNote(seg.amount);
    document.getElementById('noteEmoji').textContent = info.emoji;
    document.getElementById('noteMsgText').textContent = info.msg;
    document.getElementById('noteDisplay').classList.add('show');
    if (seg.amount >= 100) launchConfetti(seg.amount >= 500 ? 80 : 40);
  }

  function resetGame() {
    document.getElementById('wheelWrap').classList.remove('hidden');
    document.getElementById('spinBtnWrap').classList.remove('hidden');
    document.getElementById('noteDisplay').classList.remove('show');
    document.getElementById('zeroOverlay').classList.remove('show');
    document.getElementById('videoOverlay').style.display = 'none';
    const vid = document.getElementById('taka500Video');
    vid.pause(); vid.currentTime = 0;
    document.getElementById('spinBtn').disabled = false;
    document.getElementById('spinBtn').textContent = '🎰 ঘোরাও!';
    currentAngle = 0;
    drawWheel(currentAngle);
  }

  function launchConfetti(count) {
    const colors = ['#f5c842','#e63946','#23a05a','#3498db','#9b59b6','#e67e22','#ffffff'];
    for (let i=0; i<count; i++) {
      setTimeout(() => {
        const c = document.createElement('div');
        c.className = 'confetti-piece';
        const drift = (Math.random()-0.5)*300;
        c.style.cssText = `left:${Math.random()*100}%;background:${colors[Math.floor(Math.random()*colors.length)]};animation-duration:${2+Math.random()*2}s;animation-delay:${Math.random()*0.5}s;transform:rotate(${Math.random()*360}deg);--drift:${drift}px;width:${6+Math.random()*8}px;height:${8+Math.random()*10}px;`;
        document.body.appendChild(c);
        setTimeout(()=>c.remove(), 4500);
      }, i*30);
    }
  }

// ======= VISIT COUNTER =======
  fetch('counter.php?action=hit').catch(()=>{});
</script>
</body>
</html>