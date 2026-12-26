</main>

<div style="background:rgba(15,23,42,0.85);border-top:1px solid rgba(56,189,248,0.25);padding:10px 0;overflow:hidden;white-space:nowrap;margin-top:40px;">
  <div style="display:inline-block;animation:tickerMove 24s linear infinite;font-size:13.5px;font-weight:600;color:#7dd3fc;">
    ✦ GNDEC SmartCampus Live Portal • 🧠 AI Similarity Engine • 📱 Smart QR Tags • 🔐 4-Digit OTP Handover • 🎙️ Voice AI Assistant Active
  </div>
</div>

<footer>SmartCampus Lost &amp; Found · Developed by CSE Team (GNDEC Bidar)</footer>

<button id="scRadarBtn" onclick="toggleScRadar()" title="Campus Radar" style="position:fixed;bottom:92px;right:24px;width:52px;height:52px;border-radius:50%;border:2px solid #38bdf8;background:#0f172a;color:#38bdf8;font-size:22px;cursor:pointer;z-index:999;">📡</button>

<div id="scRadarBox" style="display:none;position:fixed;bottom:154px;right:24px;width:280px;background:#090e1c;border:1px solid #38bdf8;border-radius:18px;padding:16px;text-align:center;z-index:999;">
  <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
    <strong style="color:#7dd3fc;font-size:13px;">📡 GNDEC Campus Radar</strong>
    <span onclick="toggleScRadar()" style="cursor:pointer;color:#94a3b8;">✕</span>
  </div>
  <div style="width:110px;height:110px;margin:0 auto 10px;border-radius:50%;border:2px solid #38bdf8;background:radial-gradient(circle,rgba(56,189,248,0.2),#0f172a);position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:conic-gradient(from 0deg,rgba(56,189,248,0.6),transparent 45%);animation:radarSweep 2.5s linear infinite;border-radius:50%;"></div>
  </div>
  <p style="font-size:12px;color:#cbd5e1;">Active Zones: Main Block, Library, Canteen, Lab, Parking</p>
</div>

<button id="scDirectMic" onclick="quickVoiceAsk()" title="Speak to AI" style="position:fixed;bottom:24px;right:92px;width:54px;height:54px;border-radius:50%;border:2px solid #38bdf8;background:#0284c7;color:#fff;font-size:22px;cursor:pointer;z-index:999;">🎙️</button>

<button id="scBotBtn" onclick="toggleScBot()" title="AI Assistant" style="position:fixed;bottom:24px;right:24px;width:58px;height:58px;border-radius:50%;border:2px solid #fde047;background:linear-gradient(135deg,#2563eb,#7c3aed);color:#fff;font-size:26px;cursor:pointer;z-index:999;">🤖</button>

<div id="scBotBox" style="display:none;position:fixed;bottom:94px;right:24px;width:330px;max-width:calc(100vw - 48px);background:#0b1120;border:1px solid #38bdf8;border-radius:20px;box-shadow:0 20px 50px rgba(0,0,0,0.7);overflow:hidden;z-index:999;">
  <div style="background:linear-gradient(90deg,#1e3a8a,#4c1d95);padding:12px 16px;display:flex;justify-content:space-between;align-items:center;">
    <strong style="color:#fff;font-size:14px;">🤖 SmartCampus Voice AI</strong>
    <div>
      <button type="button" id="scVoiceToggle" onclick="toggleScVoice()" style="background:rgba(255,255,255,0.2);border:none;color:#fff;border-radius:6px;padding:2px 8px;cursor:pointer;">🔊</button>
      <span onclick="toggleScBot()" style="cursor:pointer;color:#fff;margin-left:8px;font-weight:bold;">✕</span>
    </div>
  </div>
  <div id="scBotMsgs" style="padding:12px;max-height:190px;overflow-y:auto;font-size:13px;color:#e2e8f0;display:flex;flex-direction:column;gap:8px;">
    <div style="background:rgba(56,189,248,0.18);padding:9px 12px;border-radius:12px;">Hi! Tap 🎙️ to speak or click a question below.</div>
  </div>
  <div style="padding:8px 10px;display:flex;flex-wrap:wrap;gap:6px;border-top:1px solid rgba(255,255,255,0.1);">
    <button type="button" onclick="handleBotQuery('How to report an item?')" style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);color:#fff;padding:4px 9px;border-radius:999px;font-size:11px;cursor:pointer;">Report item?</button>
    <button type="button" onclick="handleBotQuery('How does OTP work?')" style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);color:#fff;padding:4px 9px;border-radius:999px;font-size:11px;cursor:pointer;">OTP security?</button>
    <button type="button" onclick="handleBotQuery('What is Smart QR Tag?')" style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);color:#fff;padding:4px 9px;border-radius:999px;font-size:11px;cursor:pointer;">QR Tag?</button>
  </div>
  <form onsubmit="event.preventDefault();sendTypedBot();" style="padding:9px 10px;display:flex;gap:6px;align-items:center;border-top:1px solid rgba(255,255,255,0.1);">
    <button type="button" id="scMicBtn" onclick="startScMic()" style="width:36px;height:36px;border-radius:50%;border:none;background:#2563eb;color:#fff;font-size:15px;cursor:pointer;flex-shrink:0;">🎙️</button>
    <input id="scBotInput" type="text" placeholder="Type or speak..." style="margin:0;padding:7px 11px;font-size:13px;border-radius:999px;">
    <button type="submit" style="background:#f59e0b;color:#0f172a;border:none;border-radius:999px;padding:7px 13px;font-weight:800;font-size:12px;cursor:pointer;">Send</button>
  </form>
</div>

<div id="scToastBox" style="position:fixed;top:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:10px;pointer-events:none;"></div>

<style>
@keyframes tickerMove { 0% { transform: translateX(60%); } 100% { transform: translateX(-100%); } }
@keyframes radarSweep { to { transform: rotate(360deg); } }
@keyframes slideInToast { 0% { opacity: 0; transform: translateX(70px) scale(0.88); } 100% { opacity: 1; transform: translateX(0) scale(1); } }
@keyframes floatEmoji { 0% { opacity: 1; transform: translateY(0) scale(0.8); } 100% { opacity: 0; transform: translateY(-160px) scale(1.6); } }
@keyframes radarPulse { 0% { box-shadow: 0 0 0 0 rgba(56,189,248,0.8); } 100% { box-shadow: 0 0 0 22px rgba(56,189,248,0); } }
@keyframes confettiFall { 0% { opacity: 1; transform: translateY(-20px) rotate(0deg); } 100% { opacity: 0; transform: translateY(100vh) rotate(720deg); } }
.mic-listening { background: #dc2626 !important; box-shadow: 0 0 15px #ef4444; }
.bot-reacting { transform: scale(1.22) rotate(12deg); box-shadow: 0 0 28px #fde047 !important; transition: 0.3s; }
.radar-ping { animation: radarPulse 0.9s ease-out 2; background: #0284c7 !important; color: #fff !important; }
</style>
<script>
var scVoiceOn = true;
function toggleScVoice() {
  scVoiceOn = !scVoiceOn;
  document.getElementById('scVoiceToggle').textContent = scVoiceOn ? '🔊' : '🔇';
  if (!scVoiceOn && window.speechSynthesis) window.speechSynthesis.cancel();
}
function speakScText(t) {
  if (!scVoiceOn || !window.speechSynthesis) return;
  window.speechSynthesis.cancel();
  var u = new SpeechSynthesisUtterance(t);
  u.lang = 'en-US';
  window.speechSynthesis.speak(u);
}
function addBubble(t, user) {
  var box = document.getElementById('scBotMsgs');
  if (!box) return;
  var d = document.createElement('div');
  d.textContent = t;
  d.style.cssText = user
    ? 'align-self:flex-end;background:#2563eb;color:#fff;padding:7px 11px;border-radius:12px;'
    : 'background:rgba(56,189,248,0.18);padding:9px 11px;border-radius:12px;';
  box.appendChild(d);
  box.scrollTop = box.scrollHeight;
}
function toggleScBot() {
  var b = document.getElementById('scBotBox');
  document.getElementById('scRadarBox').style.display = 'none';
  var open = b.style.display !== 'block';
  b.style.display = open ? 'block' : 'none';
  if (open) speakScText('Hello! Tap the microphone or ask me a question.');
}
function toggleScRadar() {
  var r = document.getElementById('scRadarBox');
  document.getElementById('scBotBox').style.display = 'none';
  r.style.display = r.style.display === 'block' ? 'none' : 'block';
}
function quickVoiceAsk() {
  document.getElementById('scRadarBox').style.display = 'none';
  document.getElementById('scBotBox').style.display = 'block';
  startScMic();
}
function sendTypedBot() {
  var i = document.getElementById('scBotInput');
  var v = i.value.trim();
  if (!v) return;
  i.value = '';
  handleBotQuery(v);
}
function handleBotQuery(raw) {
  var q = raw.toLowerCase();
  var ans = 'I can help you report lost items, generate Smart QR tags, or explain our 4-digit OTP handover process.';
  if (q.includes('report') || q.includes('lost') || q.includes('found')) {
    ans = 'Log in and click Report Lost or Found Item. Upload a photo, select the campus zone, and add a Secret Question for found items.';
  } else if (q.includes('otp') || q.includes('claim') || q.includes('verify')) {
    ans = 'Answer the owner secret question to claim an item. Once Admin approves, a 4-digit Handover OTP appears on your Dashboard.';
  } else if (q.includes('qr') || q.includes('tag') || q.includes('scan')) {
    ans = 'Open your reported item page and click Generate QR Code to print a smart tag for anonymous recovery.';
  } else if (q.includes('team') || q.includes('college') || q.includes('guide') || q.includes('who')) {
    ans = 'Developed by Soumya, Sophiya Rani, Vijaylaxmi, and Bhavani under Professor Aishwarya at GNDEC Bidar.';
  }
  addBubble(raw, true);
  addBubble(ans, false);
  speakScText(ans);
}
function startScMic() {
  var SR = window.SpeechRecognition || window.webkitSpeechRecognition;
  if (!SR) { addBubble('Use Chrome or Edge for voice mic.', false); return; }
  var m1 = document.getElementById('scMicBtn');
  var m2 = document.getElementById('scDirectMic');
  var rec = new SR();
  rec.lang = 'en-US';
  m1.classList.add('mic-listening');
  m2.classList.add('mic-listening');
  addBubble('🎙️ Listening...', false);
  rec.onresult = function(e) { handleBotQuery(e.results[0][0].transcript); };
  rec.onerror = function(e) { addBubble('Mic error: ' + e.error, false); };
  rec.onend = function() { m1.classList.remove('mic-listening'); m2.classList.remove('mic-listening'); };
  rec.start();
}
</script>
<script>
function playScChime(type) {
  try {
    var Ctx = window.AudioContext || window.webkitAudioContext;
    if (!Ctx) return;
    var c = new Ctx(), o = c.createOscillator(), g = c.createGain();
    o.connect(g); g.connect(c.destination);
    o.type = 'sine';
    o.frequency.setValueAtTime(type === 'celebrate' ? 587 : 440, c.currentTime);
    o.frequency.exponentialRampToValueAtTime(type === 'celebrate' ? 880 : 660, c.currentTime + 0.15);
    g.gain.setValueAtTime(0.06, c.currentTime);
    g.gain.exponentialRampToValueAtTime(0.001, c.currentTime + 0.25);
    o.start(); o.stop(c.currentTime + 0.25);
  } catch (e) {}
}

function launchConfetti() {
  var cols = ['#38bdf8', '#22c55e', '#fde047', '#a855f7', '#f43f5e'];
  for (var i = 0; i < 22; i++) {
    var cf = document.createElement('span');
    cf.style.cssText = 'position:fixed;top:0;left:' + (Math.random() * 100) +
      'vw;width:8px;height:8px;border-radius:2px;background:' + cols[i % cols.length] +
      ';pointer-events:none;z-index:9999;animation:confettiFall ' + (1.4 + Math.random()) + 's linear forwards;';
    document.body.appendChild(cf);
    setTimeout(function(el) { el.remove(); }, 2500, cf);
  }
}

function triggerScReaction(emoji, title, sub, col, opts) {
  opts = opts || {};
  var box = document.getElementById('scToastBox');
  if (!box) return;
  playScChime(opts.confetti ? 'celebrate' : 'ping');
  if (opts.confetti) launchConfetti();

  var t = document.createElement('div');
  t.style.cssText = 'background:rgba(15,23,42,0.96);border-left:4px solid ' + (col || '#38bdf8') +
    ';border-radius:14px;padding:12px 16px;color:#fff;box-shadow:0 14px 34px rgba(0,0,0,0.65);' +
    'display:flex;align-items:center;gap:12px;min-width:265px;max-width:345px;animation:slideInToast 0.35s ease;';

  var ic = document.createElement('span');
  ic.textContent = emoji;
  ic.style.fontSize = '27px';

  var tw = document.createElement('div');
  var te = document.createElement('div');
  te.textContent = title;
  te.style.cssText = 'font-weight:700;font-size:13.5px;color:#f8fafc;';
  var se = document.createElement('div');
  se.textContent = sub;
  se.style.cssText = 'font-size:12px;color:#94a3b8;margin-top:2px;';

  tw.appendChild(te); tw.appendChild(se);
  t.appendChild(ic); t.appendChild(tw);
  box.appendChild(t);

  var bb = document.getElementById('scBotBtn');
  if (bb) {
    bb.classList.add('bot-reacting');
    setTimeout(function() { bb.classList.remove('bot-reacting'); }, 900);
  }
  if (opts.radar) {
    var rb = document.getElementById('scRadarBtn');
    if (rb) {
      rb.classList.add('radar-ping');
      setTimeout(function() { rb.classList.remove('radar-ping'); }, 1800);
    }
  }
  for (var i = 0; i < 7; i++) {
    var fl = document.createElement('span');
    fl.textContent = emoji;
    fl.style.cssText = 'position:fixed;bottom:90px;right:' + (30 + Math.random() * 150) +
      'px;font-size:24px;pointer-events:none;z-index:9999;animation:floatEmoji 1.6s ease-out forwards;';
    document.body.appendChild(fl);
    setTimeout(function(el) { el.remove(); }, 1650, fl);
  }
  setTimeout(function() {
    t.style.opacity = '0';
    t.style.transition = 'opacity 0.4s';
    setTimeout(function() { t.remove(); }, 400);
  }, 4200);
}

document.addEventListener('DOMContentLoaded', function() {
  var p = new URLSearchParams(window.location.search);
  var prev = document.referrer.toLowerCase();
  var logged = document.querySelector('a[href*="logout" i],button[onclick*="logout" i]');

  if ((prev.includes('login') && !window.location.href.toLowerCase().includes('login')) ||
      sessionStorage.getItem('sc_just_logged_in') === '1' ||
      p.get('login') === 'success' ||
      (logged && !sessionStorage.getItem('sc_welcomed_session'))) {
    sessionStorage.removeItem('sc_just_logged_in');
    sessionStorage.setItem('sc_welcomed_session', '1');
    triggerScReaction('🎉', 'Welcome Back to SmartCampus!', 'AI Matching & Campus Radar are live for you.', '#22c55e', {confetti: true, radar: true});
  }

  var sq = p.get('search') || p.get('q') || p.get('keyword') || sessionStorage.getItem('sc_last_search');
  var it = p.get('type') || p.get('status');
  var bodyTxt = (document.body.innerText || '').toLowerCase();

  if (sq) {
    sessionStorage.removeItem('sc_last_search');
    if (bodyTxt.includes('no items found') || bodyTxt.includes('0 results') || bodyTxt.includes('no records')) {
      triggerScReaction('🕵️', 'No Exact Match Yet', 'AI Alert activated for "' + sq + '"!', '#f59e0b', {radar: true});
    } else {
      triggerScReaction('🎯', 'Smart Matches Found!', 'Showing campus results for "' + sq + '"', '#38bdf8', {confetti: true, radar: true});
    }
  } else if (it && it.toLowerCase() === 'lost') {
    triggerScReaction('😟', 'Viewing Lost Items', 'Hope we find it soon! Check AI Smart Matches.', '#f59e0b');
  } else if (it && it.toLowerCase() === 'found') {
    triggerScReaction('🙌', 'Viewing Found Items', 'Found something yours? Verify with Secret Question!', '#10b981');
  }

  if (sessionStorage.getItem('sc_action_done')) {
    var act = sessionStorage.getItem('sc_action_done');
    sessionStorage.removeItem('sc_action_done');
    if (act === 'report') triggerScReaction('🚀', 'Report Broadcasted!', 'AI Similarity Engine scanning GNDEC zones now.', '#22c55e', {confetti: true, radar: true});
    if (act === 'claim') triggerScReaction('🔑', 'Claim & OTP Request Sent!', 'Check your Dashboard for 4-Digit Handover OTP.', '#fde047', {confetti: true});
  }

  var st = null;
  document.querySelectorAll('input[type="text"],input[type="search"]').forEach(function(inp) {
    if (inp.id === 'scBotInput') return;
    inp.addEventListener('input', function() {
      clearTimeout(st);
      var v = inp.value.trim();
      if (v.length >= 2) {
        st = setTimeout(function() {
          triggerScReaction('🔍', 'Scanning Campus Database...', 'AI checking matches for "' + v + '"', '#38bdf8', {radar: true});
        }, 700);
      }
    });
  });

  document.querySelectorAll('select').forEach(function(sel) {
    sel.addEventListener('change', function() {
      var val = sel.options[sel.selectedIndex] ? sel.options[sel.selectedIndex].text : '';
      if (val) triggerScReaction('📍', 'Campus Zone Filter: ' + val, 'Radar locked onto ' + val + ' sector!', '#38bdf8', {radar: true});
    });
  });

  document.addEventListener('click', function(e) {
    var b = e.target.closest('button,a');
    if (!b) return;
    var tx = (b.innerText || '').trim().toLowerCase();
    var hf = (b.getAttribute('href') || '').toLowerCase();
    if (tx.includes('logout') || hf.includes('logout')) {
      sessionStorage.removeItem('sc_welcomed_session');
      triggerScReaction('👋', 'Logged Out Safely', 'See you soon at GNDEC SmartCampus!', '#94a3b8');
    } else if (tx === 'lost' || tx === 'lost items' || tx.includes('only lost')) {
      triggerScReaction('😟', 'Viewing Lost Items', 'Hope we find it soon! Check AI Smart Matches.', '#f59e0b');
    } else if (tx === 'found' || tx === 'found items' || tx.includes('only found')) {
      triggerScReaction('🙌', 'Viewing Found Items', 'Found something yours? Verify with Secret Question!', '#10b981');
    } else if (tx.includes('qr') || hf.includes('qr')) {
      triggerScReaction('📱', 'Smart QR Tag Activated!', 'Ready for anonymous scan & recovery.', '#a855f7');
    } else if (tx.includes('claim') || hf.includes('claim')) {
      triggerScReaction('🔑', 'Ownership Verification', 'Answer Secret Question to unlock 4-Digit OTP!', '#fde047');
    }
  });

  document.querySelectorAll('form').forEach(function(form) {
    form.addEventListener('submit', function() {
      var pw = form.querySelector('input[type="password"]');
      var si = form.querySelector('input[type="search"],input[name*="search"],input[name*="q"],input[placeholder*="Search" i]');
      var fi = form.querySelector('input[type="file"]');
      var otp = form.querySelector('input[name*="otp" i],input[name*="answer" i],input[name*="secret" i]');
      if (pw) {
        sessionStorage.setItem('sc_just_logged_in', '1');
        triggerScReaction('🔐', 'Logging In...', 'Verifying your GNDEC SmartCampus account!', '#a855f7');
      } else if (fi) {
        sessionStorage.setItem('sc_action_done', 'report');
        triggerScReaction('🚀', 'Broadcasting Item Report...', 'Uploading to GNDEC SmartCampus AI Engine!', '#22c55e', {radar: true});
      } else if (otp) {
        sessionStorage.setItem('sc_action_done', 'claim');
        triggerScReaction('🛡️', 'Verifying Ownership & OTP...', 'Checking security match!', '#fde047');
      } else if (si && si.value.trim() !== '') {
        sessionStorage.setItem('sc_last_search', si.value.trim());
        triggerScReaction('🧠', 'AI Search Activated!', 'Looking for "' + si.value.trim() + '" across campus...', '#38bdf8', {radar: true});
      }
    });
  });
});
</script>
</body>
</html>





















