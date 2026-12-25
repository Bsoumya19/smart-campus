</main>

<!-- Top Neon Scroll Progress Bar -->
<div id="scScrollBar" style="
  position: fixed;
  top: 0;
  left: 0;
  height: 3px;
  width: 0%;
  background: linear-gradient(90deg, #38bdf8, #a855f7, #f59e0b);
  z-index: 9999;
  transition: width 0.1s ease;
"></div>

<!-- Live Campus Ticker Bar -->
<div style="background: rgba(15, 23, 42, 0.85); border-top: 1px solid rgba(56, 189, 248, 0.25); border-bottom: 1px solid rgba(56, 189, 248, 0.25); padding: 10px 0; overflow: hidden; white-space: nowrap; margin-top: 40px;">
  <div style="display: inline-block; animation: tickerMove 24s linear infinite; font-size: 13.5px; font-weight: 600; color: #7dd3fc;">
    ✦ GNDEC SmartCampus Live Portal &nbsp;&nbsp;•&nbsp;&nbsp;
    🧠 AI Similarity Engine Scanning Campus Reports &nbsp;&nbsp;•&nbsp;&nbsp;
    📱 Print Smart QR Tags for Your Belongings &nbsp;&nbsp;•&nbsp;&nbsp;
    🔐 4-Digit OTP Handover Prevents Fake Claims &nbsp;&nbsp;•&nbsp;&nbsp;
    🎙️ Voice-Enabled Campus AI Guide Active &nbsp;&nbsp;•&nbsp;&nbsp;
  </div>
</div>

<footer>
  SmartCampus Lost &amp; Found · Developed by CSE Team (GNDEC Bidar) · Powered by AI Smart Matching &amp; OTP Verification
</footer>

<!-- Back to Top Rocket Button -->
<button id="scTopBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Back to Top" style="
  display: none;
  position: fixed;
  bottom: 24px;
  left: 24px;
  width: 46px;
  height: 46px;
  border-radius: 50%;
  border: 1px solid rgba(56, 189, 248, 0.45);
  background: rgba(15, 23, 42, 0.9);
  color: #fff;
  font-size: 20px;
  cursor: pointer;
  box-shadow: 0 8px 22px rgba(0,0,0,0.45);
  z-index: 998;
">🚀</button>

<!-- Floating Campus Radar Button -->
<button id="scRadarBtn" onclick="toggleScRadar()" title="Live Campus Radar" style="
  position: fixed;
  bottom: 92px;
  right: 24px;
  width: 52px;
  height: 52px;
  border-radius: 50%;
  border: 2px solid rgba(56, 189, 248, 0.6);
  background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
  color: #38bdf8;
  font-size: 22px;
  cursor: pointer;
  box-shadow: 0 10px 26px rgba(14, 165, 233, 0.4);
  z-index: 999;
  transition: transform 0.2s ease;
">📡</button>

<!-- Live Campus Radar Popup -->
<div id="scRadarBox" style="
  display: none;
  position: fixed;
  bottom: 156px;
  right: 24px;
  width: 300px;
  max-width: calc(100vw - 48px);
  background: rgba(9, 14, 28, 0.95);
  backdrop-filter: blur(20px);
  border: 1px solid rgba(56, 189, 248, 0.45);
  border-radius: 20px;
  padding: 18px;
  text-align: center;
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.65);
  z-index: 999;
">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
    <strong style="color:#7dd3fc; font-size:13.5px;">📡 GNDEC Campus Radar</strong>
    <span onclick="toggleScRadar()" style="cursor:pointer; color:#94a3b8; font-weight:bold;">✕</span>
  </div>
  <div style="
    width: 130px;
    height: 130px;
    margin: 0 auto 12px;
    border-radius: 50%;
    border: 2px solid rgba(56, 189, 248, 0.45);
    background: radial-gradient(circle, rgba(56,189,248,0.18) 0%, rgba(15,23,42,0.9) 70%);
    position: relative;
    overflow: hidden;
  ">
    <div style="
      position: absolute;
      inset: 0;
      background: conic-gradient(from 0deg, rgba(56, 189, 248, 0.55), transparent 45%);
      animation: radarSweep 2.6s linear infinite;
      border-radius: 50%;
    "></div>
    <span style="position:absolute; top:32%; left:30%; width:7px; height:7px; background:#22c55e; border-radius:50%; box-shadow:0 0 8px #22c55e;"></span>
    <span style="position:absolute; top:62%; left:64%; width:7px; height:7px; background:#f59e0b; border-radius:50%; box-shadow:0 0 8px #f59e0b;"></span>
    <span style="position:absolute; top:48%; left:48%; width:6px; height:6px; background:#38bdf8; border-radius:50%;"></span>
  </div>
  <p style="font-size:12.5px; color:#cbd5e1; line-height:1.45;">
    Active Zones: <strong style="color:#fff;">Main Block, Library, Canteen, Computer Lab, Parking</strong>
  </p>
  <span style="display:inline-block; margin-top:8px; font-size:11.5px; color:#4ade80; font-weight:700;">● AI Match Scanner Online</span>
</div>

<!-- Direct Floating Voice Mic Button -->
<button id="scDirectMic" onclick="quickVoiceAsk()" title="Speak to SmartCampus AI" style="
  position: fixed;
  bottom: 24px;
  right: 92px;
  width: 54px;
  height: 54px;
  border-radius: 50%;
  border: 2px solid rgba(56, 189, 248, 0.75);
  background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%);
  color: #ffffff;
  font-size: 23px;
  cursor: pointer;
  box-shadow: 0 10px 26px rgba(2, 132, 199, 0.48);
  z-index: 999;
  transition: transform 0.2s ease;
">🎙️</button>

<!-- Floating SmartCampus Voice & AI Assistant Button -->
<button id="scBotBtn" onclick="toggleScBot()" title="Open Voice & Chat Assistant" style="
  position: fixed;
  bottom: 24px;
  right: 24px;
  width: 58px;
  height: 58px;
  border-radius: 50%;
  border: 2px solid rgba(253, 224, 71, 0.65);
  background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
  color: #ffffff;
  font-size: 26px;
  cursor: pointer;
  box-shadow: 0 12px 30px rgba(37, 99, 235, 0.5);
  z-index: 999;
  transition: transform 0.2s ease;
">🤖</button>

<!-- Chat + Voice Box -->
<div id="scBotBox" style="
  display: none;
  position: fixed;
  bottom: 94px;
  right: 24px;
  width: 340px;
  max-width: calc(100vw - 48px);
  background: rgba(11, 17, 32, 0.96);
  backdrop-filter: blur(22px);
  border: 1px solid rgba(56, 189, 248, 0.45);
  border-radius: 20px;
  box-shadow: 0 22px 55px rgba(0, 0, 0, 0.68);
  overflow: hidden;
  z-index: 999;
">
  <div style="background: linear-gradient(90deg, #1e3a8a, #4c1d95); padding: 13px 16px; display: flex; justify-content: space-between; align-items: center;">
    <strong style="color: #fff; font-size: 14px;">🤖 SmartCampus Voice AI</strong>
    <div style="display:flex; align-items:center; gap:10px;">
      <button type="button" id="scVoiceToggle" onclick="toggleScVoice()" title="Mute/Unmute Voice" style="background:rgba(255,255,255,0.15); border:none; color:#fff; border-radius:8px; padding:3px 8px; cursor:pointer; font-size:13px;">🔊</button>
      <span onclick="toggleScBot()" style="cursor: pointer; color: #cbd5e1; font-weight: bold;">✕</span>
    </div>
  </div>

  <div id="scBotMsgs" style="padding: 14px; max-height: 200px; overflow-y: auto; font-size: 13.5px; color: #e2e8f0; display: flex; flex-direction: column; gap: 10px;">
    <div style="background: rgba(56, 189, 248, 0.15); padding: 10px 12px; border-radius: 12px;">
      Hello! Tap 🎙️ Speak below or click any question. I will reply with voice!
    </div>
  </div>

  <div style="padding: 8px 12px; display: flex; flex-wrap: wrap; gap: 6px; border-top: 1px solid rgba(255,255,255,0.08);">
    <button type="button" onclick="handleBotQuery('How to report an item?')" style="background: rgba(255,255,255,0.09); border: 1px solid rgba(255,255,255,0.18); color: #fff; padding: 5px 10px; border-radius: 999px; font-size: 11.5px; cursor: pointer;">Report item?</button>
    <button type="button" onclick="handleBotQuery('How does OTP work?')" style="background: rgba(255,255,255,0.09); border: 1px solid rgba(255,255,255,0.18); color: #fff; padding: 5px 10px; border-radius: 999px; font-size: 11.5px; cursor: pointer;">OTP security?</button>
    <button type="button" onclick="handleBotQuery('What is Smart QR Tag?')" style="background: rgba(255,255,255,0.09); border: 1px solid rgba(255,255,255,0.18); color: #fff; padding: 5px 10px; border-radius: 999px; font-size: 11.5px; cursor: pointer;">QR Tag?</button>
  </div>

  <form onsubmit="event.preventDefault(); sendTypedBot();" style="padding: 10px 12px; display: flex; gap: 8px; align-items: center; border-top: 1px solid rgba(255,255,255,0.1); background: rgba(5,9,20,0.6);">
    <button type="button" id="scMicBtn" onclick="startScMic()" title="Speak Question" style="
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: 1px solid rgba(56, 189, 248, 0.6);
      background: #2563eb;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      flex-shrink: 0;
    ">🎙️</button>
    <input id="scBotInput" type="text" placeholder="Type or tap mic..." style="margin:0; padding:8px 12px; font-size:13px; border-radius:999px;">
    <button type="submit" style="background:#f59e0b; color:#0f172a; border:none; border-radius:999px; padding:8px 14px; font-weight:800; font-size:12.5px; cursor:pointer;">Send</button>
  </form>
</div>

<canvas id="scConfetti" style="position:fixed; inset:0; pointer-events:none; z-index:9998;"></canvas>

<style>
@keyframes tickerMove {
  0% { transform: translateX(60%); }
  100% { transform: translateX(-100%); }
}
@keyframes radarSweep {
  to { transform: rotate(360deg); }
}
@keyframes micPulse {
  0%, 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.8); }
  50% { box-shadow: 0 0 0 12px rgba(239, 68, 68, 0); }
}
#scBotBtn:hover, #scRadarBtn:hover, #scDirectMic:hover { transform: scale(1.1); }
.mic-listening {
  background: #dc2626 !important;
  border-color: #fca5a5 !important;
  animation: micPulse 1.2s infinite;
}
</style>

<script>
var scVoiceEnabled = true;

function toggleScVoice() {
  scVoiceEnabled = !scVoiceEnabled;
  document.getElementById('scVoiceToggle').textContent = scVoiceEnabled ? '🔊' : '🔇';
  if (!scVoiceEnabled && 'speechSynthesis' in window) {
    window.speechSynthesis.cancel();
  }
}

function speakScText(text) {
  if (!scVoiceEnabled || !('speechSynthesis' in window)) return;
  try {
    window.speechSynthesis.cancel();
    var utter = new SpeechSynthesisUtterance(text);
    utter.lang = 'en-US';
    utter.rate = 1.0;
    window.speechSynthesis.speak(utter);
  } catch (e) {}
}

function appendBotBubble(text, isUser) {
  var msgs = document.getElementById('scBotMsgs');
  var div = document.createElement('div');
  div.textContent = text;
  if (isUser) {
    div.style.cssText = 'align-self:flex-end; background:#2563eb; color:#fff; padding:8px 12px; border-radius:12px;';
} else {
div.style.cssText = 'background:rgba(56,189,248,0.15); padding:10px 12px; border-radius:12px;';
}
msgs.appendChild(div);
msgs.scrollTop = msgs.scrollHeight;
}
function toggleScBot() {
var box = document.getElementById('scBotBox');
document.getElementById('scRadarBox').style.display = 'none';
var opening = (box.style.display !== 'block');
box.style.display = opening ? 'block' : 'none';
if (opening) {
speakScText('Hello! I am SmartCampus Assistant. Tap the microphone or choose a question.');
}
}
function quickVoiceAsk() {
document.getElementById('scRadarBox').style.display = 'none';
document.getElementById('scBotBox').style.display = 'block';
startScMic();
}
function toggleScRadar() {
var box = document.getElementById('scRadarBox');
document.getElementById('scBotBox').style.display = 'none';
box.style.display = (box.style.display === 'block') ? 'none' : 'block';
}
function sendTypedBot() {
var inp = document.getElementById('scBotInput');
var val = inp.value.trim();
if (!val) return;
inp.value = '';
handleBotQuery(val);
}
function handleBotQuery(rawText) {
var q = rawText.toLowerCase();
var ans = '';
if (q.includes('report') || q.includes('lost') || q.includes('found')) {
ans = 'Log in and click Report Lost or Found Item. Upload a photo, select the campus zone, and for found items add a Secret Question to verify the real owner.';
} else if (q.includes('otp') || q.includes('claim') || q.includes('verify')) {
ans = 'To claim a found item, answer the owner secret challenge question. Once Admin approves, a 4-digit Handover OTP appears on your Dashboard for safe pickup.';
} else if (q.includes('qr') || q.includes('tag') || q.includes('scan')) {
ans = 'Open your reported item page and click Generate QR Code. Anyone who scans your printed tag can send you an anonymous recovery message.';
} else if (q.includes('team') || q.includes('college') || q.includes('guide') || q.includes('who')) {
ans = 'This SmartCampus portal was developed by Soumya, Sophiya Rani, Vijaylaxmi, and Bhavani under the guidance of Professor Aishwarya at GNDEC Bidar.';
} else if (q.includes('browse') || q.includes('search')) {
ans = 'Click Browse Items in the top menu to search active lost and found belongings by keyword, type, or category.';
} else {
ans = 'I can help you report lost items, generate Smart QR tags, check AI match alerts, or explain our 4-digit OTP handover process.';
}
appendBotBubble(rawText, true);
appendBotBubble(ans, false);
speakScText(ans);
}
function startScMic() {
var SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
if (!SpeechRec) {
appendBotBubble('Voice mic works in Google Chrome or Microsoft Edge.', false);
speakScText('Voice mic works in Google Chrome or Microsoft Edge.');
return;
}
var mic1 = document.getElementById('scMicBtn');
var mic2 = document.getElementById('scDirectMic');
var rec = new SpeechRec();
rec.lang = 'en-US';
rec.interimResults = false;
rec.maxAlternatives = 1;
mic1.classList.add('mic-listening');
mic2.classList.add('mic-listening');
appendBotBubble('🎙️ Listening... Speak now', false);
rec.onresult = function(event) {
var spoken = event.results[0][0].transcript;
handleBotQuery(spoken);
};
rec.onerror = function(event) {
mic1.classList.remove('mic-listening');
mic2.classList.remove('mic-listening');
appendBotBubble('Mic error (' + event.error + '). Please allow microphone permission.', false);
};
rec.onend = function() {
mic1.classList.remove('mic-listening');
mic2.classList.remove('mic-listening');
};
rec.start();
}
window.addEventListener('scroll', function() {
var h = document.documentElement;
var scrolled = (h.scrollTop / (h.scrollHeight - h.clientHeight)) * 100;
document.getElementById('scScrollBar').style.width = (scrolled || 0) + '%';
document.getElementById('scTopBtn').style.display = (h.scrollTop > 220) ? 'block' : 'none';
});
(function() {
var successAlert = document.querySelector('.alert:not(.error)');
if (!successAlert) return;
var canvas = document.getElementById('scConfetti');
var ctx = canvas.getContext('2d');
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;
var colors = ['#38bdf8', '#f59e0b', '#a855f7', '#22c55e', '#f43f5e'];
var pieces = Array.from({length: 65}, function() {
return {
x: Math.random() * canvas.width,
y: Math.random() * -canvas.height * 0.5,
r: Math.random() * 6 + 4,
c: colors[Math.floor(Math.random() * colors.length)],
vy: Math.random() * 3 + 2,
vx: (Math.random() - 0.5) * 2
};
});
var frames = 0;
function draw() {
ctx.clearRect(0, 0, canvas.width, canvas.height);
pieces.forEach(function(p) {
p.x += p.vx;
p.y += p.vy;
ctx.fillStyle = p.c;
ctx.fillRect(p.x, p.y, p.r, p.r);
});
frames++;
if (frames < 130) requestAnimationFrame(draw);
else ctx.clearRect(0, 0, canvas.width, canvas.height);
}
draw();
})();





