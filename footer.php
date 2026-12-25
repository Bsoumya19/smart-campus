<?php
// Fetch live active item counts per campus location for Radar
$radarZones = [];
if (isset($conn) && $conn instanceof mysqli) {
    $rRes = @$conn->query(
        "SELECT location, COUNT(*) AS cnt 
         FROM items 
         WHERE status = 'active' AND approval_status = 'approved' 
         GROUP BY location 
         ORDER BY cnt DESC 
         LIMIT 6"
    );
    if ($rRes) {
        while ($row = $rRes->fetch_assoc()) {
            $radarZones[] = $row;
        }
    }
}
?>
</main>

<div style="background:rgba(15,23,42,0.85);border-top:1px solid rgba(56,189,248,0.25);padding:10px 0;overflow:hidden;white-space:nowrap;margin-top:40px;">
  <div style="display:inline-block;animation:tickerMove 24s linear infinite;font-size:13.5px;font-weight:600;color:#7dd3fc;">
    ✦ GNDEC SmartCampus Live Portal • 🧠 AI Similarity Engine • 📱 Smart QR Tags • 🔐 4-Digit OTP Handover • 🎙️ Voice AI Assistant Active
  </div>
</div>

<footer>SmartCampus Lost &amp; Found · Developed by CSE Team (GNDEC Bidar)</footer>

<button id="scRadarBtn" onclick="toggleScRadar()" title="Live Campus Radar" style="position:fixed;bottom:92px;right:24px;width:52px;height:52px;border-radius:50%;border:2px solid #38bdf8;background:#0f172a;color:#38bdf8;font-size:22px;cursor:pointer;box-shadow:0 10px 25px rgba(56,189,248,0.35);z-index:999;">📡</button>

<div id="scRadarBox" style="display:none;position:fixed;bottom:154px;right:24px;width:300px;max-width:calc(100vw - 48px);background:#090e1c;border:1px solid #38bdf8;border-radius:20px;padding:16px;box-shadow:0 20px 50px rgba(0,0,0,0.75);z-index:999;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
    <strong style="color:#7dd3fc;font-size:13.5px;">📡 Live Campus Zone Radar</strong>
    <span onclick="toggleScRadar()" style="cursor:pointer;color:#94a3b8;font-weight:bold;">✕</span>
  </div>
  <div style="width:105px;height:105px;margin:0 auto 12px;border-radius:50%;border:2px solid #38bdf8;background:radial-gradient(circle,rgba(56,189,248,0.2),#0f172a);position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:conic-gradient(from 0deg,rgba(56,189,248,0.6),transparent 45%);animation:radarSweep 2.5s linear infinite;border-radius:50%;"></div>
    <span style="position:absolute;top:30%;left:32%;width:7px;height:7px;background:#22c55e;border-radius:50%;box-shadow:0 0 8px #22c55e;"></span>
    <span style="position:absolute;top:62%;left:60%;width:7px;height:7px;background:#f59e0b;border-radius:50%;box-shadow:0 0 8px #f59e0b;"></span>
  </div>

  <div style="text-align:left;font-size:12.5px;display:flex;flex-direction:column;gap:6px;margin-bottom:10px;">
    <?php if (!empty($radarZones)): ?>
      <?php foreach ($radarZones as $rz): ?>
        <div style="display:flex;justify-content:space-between;align-items:center;background:rgba(255,255,255,0.06);padding:6px 10px;border-radius:10px;">
          <span style="color:#e2e8f0;">📍 <?= htmlspecialchars($rz['location']) ?></span>
          <strong style="color:#4ade80;"><?= (int)$rz['cnt'] ?> active</strong>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div style="color:#94a3b8;text-align:center;padding:6px;">No active zone reports right now.</div>
    <?php endif; ?>
  </div>

  <div style="text-align:center;font-size:11px;color:#4ade80;font-weight:700;">● Live MySQL Zone Telemetry</div>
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

<style>
@keyframes tickerMove { 0% { transform: translateX(60%); } 100% { transform: translateX(-100%); } }
@keyframes radarSweep { to { transform: rotate(360deg); } }
.mic-listening { background: #dc2626 !important; box-shadow: 0 0 15px #ef4444; }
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









