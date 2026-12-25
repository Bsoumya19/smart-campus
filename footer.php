<?php
$radarZones = [];
$recoveryRate = 0;
if (isset($conn) && $conn instanceof mysqli) {
    $rRes = @$conn->query(
        "SELECT location, COUNT(*) AS cnt 
         FROM items 
         WHERE status = 'active' AND approval_status = 'approved' 
         GROUP BY location 
         ORDER BY cnt DESC 
         LIMIT 5"
    );
    if ($rRes) {
        while ($row = $rRes->fetch_assoc()) {
            $radarZones[] = $row;
        }
    }
    $totRes = @$conn->query("SELECT COUNT(*) AS t, SUM(status = 'returned') AS r FROM items");
    if ($totRes && ($tr = $totRes->fetch_assoc()) && (int)$tr['t'] > 0) {
        $recoveryRate = (int)round(((int)$tr['r'] / (int)$tr['t']) * 100);
    }
}
?>
</main>

<!-- Fun Mood Toast Banner -->
<div id="scMoodToast" style="display:none;position:fixed;top:84px;left:50%;transform:translateX(-50%);background:rgba(15,23,42,0.95);border:1px solid #fbbf24;color:#fef08a;padding:10px 22px;border-radius:999px;font-weight:700;font-size:14px;box-shadow:0 12px 30px rgba(0,0,0,0.5);z-index:9999;"></div>

<div style="background:rgba(15,23,42,0.85);border-top:1px solid rgba(56,189,248,0.25);padding:10px 0;overflow:hidden;white-space:nowrap;margin-top:40px;">
  <div style="display:inline-block;animation:tickerMove 24s linear infinite;font-size:13.5px;font-weight:600;color:#7dd3fc;">
    ✦ GNDEC SmartCampus Live Portal • 🧠 AI Similarity Engine • 📱 Smart QR Tags • 🔐 4-Digit OTP Handover • 🎙️ Voice AI Assistant Active
  </div>
</div>

<footer>SmartCampus Lost &amp; Found · Developed by CSE Team (GNDEC Bidar)</footer>

<!-- Live Campus Radar Button -->
<button id="scRadarBtn" onclick="toggleScRadar()" title="Live Campus Radar" style="position:fixed;bottom:92px;right:24px;width:52px;height:52px;border-radius:50%;border:2px solid #38bdf8;background:#0f172a;color:#38bdf8;font-size:22px;cursor:pointer;box-shadow:0 10px 25px rgba(56,189,248,0.35);z-index:999;">📡</button>

<div id="scRadarBox" style="display:none;position:fixed;bottom:154px;right:24px;width:300px;max-width:calc(100vw - 48px);background:#090e1c;border:1px solid #38bdf8;border-radius:20px;padding:16px;box-shadow:0 20px 50px rgba(0,0,0,0.75);z-index:999;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
    <strong style="color:#7dd3fc;font-size:13.5px;">📡 Live Campus Zone Radar</strong>
    <span onclick="toggleScRadar()" style="cursor:pointer;color:#94a3b8;font-weight:bold;">✕</span>
  </div>
  <div style="width:100px;height:100px;margin:0 auto 10px;border-radius:50%;border:2px solid #38bdf8;background:radial-gradient(circle,rgba(56,189,248,0.2),#0f172a);position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:conic-gradient(from 0deg,rgba(56,189,248,0.6),transparent 45%);animation:radarSweep 2.5s linear infinite;border-radius:50%;"></div>
  </div>
  <div style="background:rgba(16,185,129,0.14);border:1px solid rgba(52,211,153,0.35);border-radius:10px;padding:6px 10px;margin-bottom:10px;font-size:12px;color:#6ee7b7;font-weight:700;">
    🏆 Campus Recovery Rate: <?= $recoveryRate ?>%
  </div>
  <div style="text-align:left;font-size:12.5px;display:flex;flex-direction:column;gap:6px;">
    <?php if (!empty($radarZones)): ?>
      <?php foreach ($radarZones as $rz): ?>
        <div style="display:flex;justify-content:space-between;background:rgba(255,255,255,0.06);padding:6px 10px;border-radius:10px;">
          <span style="color:#e2e8f0;">📍 <?= htmlspecialchars($rz['location']) ?></span>
          <strong style="color:#4ade80;"><?= (int)$rz['cnt'] ?> active</strong>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div style="color:#94a3b8;text-align:center;">No active zone reports yet.</div>
    <?php endif; ?>
  </div>
</div>

<!-- Direct Voice Mic & AI Assistant Buttons -->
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

<canvas id="scConfetti" style="position:fixed;inset:0;pointer-events:none;z-index:9998;"></canvas>

<style>
@keyframes tickerMove { 0% { transform: translateX(60%); } 100% { transform: translateX(-100%); } }
@keyframes radarSweep { to { transform: rotate(360deg); } }
@keyframes laserScan {
  0% { top: 0%; opacity: 1; }
  100% { top: 100%; opacity: 0; }
}
@keyframes clickPop {
  0% { transform: translate(-50%,-50%) scale(0.4); opacity: 1; }
  100% { transform: translate(-50%,-140%) scale(1.3); opacity: 0; }
}
.mic-listening { background: #dc2626 !important; box-shadow: 0 0 15px #ef4444; }
.card-scanning { position: relative; overflow: hidden; }
.card-scanning::after {
  content: '';
  position: absolute;
  left: 0; right: 0; height: 3px;
  background: linear-gradient(90deg, transparent, #38bdf8, #fde047, transparent);
  box-shadow: 0 0 14px #38bdf8;
  animation: laserScan 1.1s ease-in-out infinite;
}
.click-sparkle {
  position: fixed;
  pointer-events: none;
  font-size: 16px;
  z-index: 9999;
  animation: clickPop 0.7s ease-out forwards;
}
</style>

<script>
// 1. Pleasant Chime Sound Generator (No external audio files needed)
function playFunChime(type) {
  try {
    var ctx = new (window.AudioContext || window.webkitAudioContext)();
    var osc = ctx.createOscillator();
    var gain = ctx.createGain();
    osc.connect(gain);
    gain.connect(ctx.destination);
    osc.type = 'sine';
    var now = ctx.currentTime;
    if (type === 'hero') {
      osc.frequency.setValueAtTime(523.25, now);
      osc.frequency.setValueAtTime(659.25, now + 0.1);
      osc.frequency.setValueAtTime(783.99, now + 0.2);
    } else {
      osc.frequency.setValueAtTime(440, now);
      osc.frequency.setValueAtTime(554.37, now + 0.12);
    }
    gain.gain.setValueAtTime(0.08, now);
    gain.gain.exponentialRampToValueAtTime(0.001, now + 0.45);
    osc.start(now);
    osc.stop(now + 0.45);
  } catch (e) {}
}

// 2. Show Fun Mood Banner
function showMoodBanner(msg) {
  var t = document.getElementById('scMoodToast');
  t.textContent = msg;
  t.style.display = 'block';
  clearTimeout(window.scMoodTimer);
  window.scMoodTimer = setTimeout(function() { t.style.display = 'none'; }, 3200);
}

// 3. Confetti + Emoji Burst Function
function launchCelebration(emojis) {
  var c = document.getElementById('scConfetti'), ctx = c.getContext('2d');
  c.width = window.innerWidth; c.height = window.innerHeight;
  var cols = ['#38bdf8','#f59e0b','#a855f7','#22c55e','#f43f5e'];
  var ps = Array.from({length:65}, function(_, idx) {
    return {
      x: Math.random() * c.width,
      y: Math.random() * -180,
      r: Math.random() * 6 + 4,
      c: cols[idx % cols.length],
      emoji: (emojis && idx % 6 === 0) ? emojis[idx % emojis.length] : null,
      vy: Math.random() * 3 + 2.2,
      vx: (Math.random() - 0.5) * 2.2
    };
  });
  var f = 0;
  ctx.font = '22px serif';
    function loop() {
ctx.clearRect(0, 0, c.width, c.height);
ps.forEach(function(p) {
p.x += p.vx; p.y += p.vy;
if (p.emoji) ctx.fillText(p.emoji, p.x, p.y);
else { ctx.fillStyle = p.c; ctx.fillRect(p.x, p.y, p.r, p.r); }
});
if (++f < 130) requestAnimationFrame(loop);
else ctx.clearRect(0, 0, c.width, c.height);
}
loop();
}
// 4. Trigger Fun Reaction on Login, Report Submit, or Approval
(function() {
var ok = document.querySelector('.alert:not(.error)');
if (ok) {
var txt = ok.textContent.toLowerCase();
if (txt.includes('welcome') || txt.includes('logged')) {
showMoodBanner('🕵️‍♂️ Detective Mode ON! Welcome back to SmartCampus');
launchCelebration(['🕵️‍♂️', '🔍', '✨']);
} else {
showMoodBanner('🎉 Awesome! Action Completed Successfully');
launchCelebration(['🎉', '🌟', '✅']);
}
}
})();
// 5. Fun Reaction when switching Lost vs Found on report.php
var typeSel = document.getElementById('itemTypeSelect');
if (typeSel) {
typeSel.addEventListener('change', function() {
if (this.value === 'found') {
showMoodBanner('🌟 Campus Hero Mode! Thanks for helping return a belonging');
launchCelebration(['🌟', '🤝', '💛']);
playFunChime('hero');
} else {
showMoodBanner('🕵️‍♂️ Detective Mode ON! Let’s track down your item');
playFunChime('soft');
}
});
}
// 6. Live Laser Scan Effect while Searching on items.php
var filterForm = document.querySelector('.filter-bar');
if (filterForm) {
var qInput = filterForm.querySelector('input[name="q"]');
if (qInput) {
qInput.addEventListener('input', function() {
showMoodBanner('🔍 Scanning campus items for "' + this.value + '"...');
document.querySelectorAll('.item-card').forEach(function(card) {
card.classList.add('card-scanning');
clearTimeout(card.scanT);
card.scanT = setTimeout(function() { card.classList.remove('card-scanning'); }, 1200);
});
});
}
}
// 7. Cute Click Sparkles anywhere on page
document.addEventListener('click', function(e) {
if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
var sp = document.createElement('span');
sp.className = 'click-sparkle';
sp.textContent = ['✨', '✦', '💫'][Math.floor(Math.random() * 3)];
sp.style.left = e.clientX + 'px';
sp.style.top = e.clientY + 'px';
document.body.appendChild(sp);
setTimeout(function() { sp.remove(); }, 700);
});
// 8. Voice & AI Assistant Logic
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








