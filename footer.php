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
        <div style="background:rgba(56,189,248,0.18);padding:9px 12px;border-radius:12px;">
            Hi! Tap 🎙️ to speak or click a question below.
        </div>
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
@keyframes tickerMove {
    0% { transform: translateX(60%); }
    100% { transform: translateX(-100%); }
}

@keyframes radarSweep {
    to { transform: rotate(360deg); }
}

.mic-listening {
    background: #dc2626 !important;
    box-shadow: 0 0 15px #ef4444;
}

@keyframes slideInToast {
    0% {
        opacity: 0;
        transform: translateX(60px) scale(0.9);
    }
    100% {
        opacity: 1;
        transform: translateX(0) scale(1);
    }
}

@keyframes floatEmoji {
    0% {
        opacity: 1;
        transform: translateY(0) scale(0.8);
    }
    100% {
        opacity: 0;
        transform: translateY(-140px) scale(1.5);
    }
}

.bot-reacting {
    transform: scale(1.2) rotate(12deg);
    box-shadow: 0 0 25px #fde047 !important;
    transition: 0.3s;
}
</style>

<script>
// ==========================================
// SMARTCAMPUS VOICE AI
// ==========================================

var scVoiceOn = true;

function toggleScVoice() {
    scVoiceOn = !scVoiceOn;
    document.getElementById('scVoiceToggle').textContent = scVoiceOn ? '🔊' : '🔇';
    if (!scVoiceOn && window.speechSynthesis) {
        window.speechSynthesis.cancel();
    }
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
    if (open) {
        speakScText('Hello! Tap the microphone or ask me a question.');
    }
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
    if (!SR) {
        addBubble('Use Chrome or Edge for voice mic.', false);
        return;
    }

    var m1 = document.getElementById('scMicBtn');
    var m2 = document.getElementById('scDirectMic');
    var rec = new SR();
    rec.lang = 'en-US';

    m1.classList.add('mic-listening');
    m2.classList.add('mic-listening');
    addBubble('🎙️ Listening...', false);

    rec.onresult = function(e) {
        handleBotQuery(e.results[0][0].transcript);
    };

    rec.onerror = function(e) {
        addBubble('Mic error: ' + e.error, false);
    };

    rec.onend = function() {
        m1.classList.remove('mic-listening');
        m2.classList.remove('mic-listening');
    };

    rec.start();
}

// ==========================================
// SMARTCAMPUS LIVE REACTION SYSTEM
// ==========================================

var reactionBox = document.createElement('div');
reactionBox.id = 'scToastBox';
reactionBox.style.cssText = 'position:fixed;top:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:10px;pointer-events:none;';
document.body.appendChild(reactionBox);
function triggerScReaction(emoji, title, subtitle, color) {
var box = document.getElementById('scToastBox');
if (!box) return;
var toast = document.createElement('div');
toast.style.cssText =
'background:rgba(15,23,42,0.95);border-left:4px solid ' + (color || '#38bdf8') +
';border-radius:14px;padding:12px 16px;color:#fff;' +
'box-shadow:0 12px 30px rgba(0,0,0,0.6);display:flex;align-items:center;gap:12px;' +
'min-width:260px;max-width:340px;animation:slideInToast 0.35s ease;';
var icon = document.createElement('span');
icon.textContent = emoji;
icon.style.fontSize = '26px';
var textWrap = document.createElement('div');
var tEl = document.createElement('div');
tEl.textContent = title;
tEl.style.cssText = 'font-weight:700;font-size:13.5px;color:#f8fafc;';
var sEl = document.createElement('div');
sEl.textContent = subtitle;
sEl.style.cssText = 'font-size:12px;color:#94a3b8;margin-top:2px;';
textWrap.appendChild(tEl);
textWrap.appendChild(sEl);
toast.appendChild(icon);
toast.appendChild(textWrap);
box.appendChild(toast);
var botBtn = document.getElementById('scBotBtn');
if (botBtn) {
botBtn.classList.add('bot-reacting');
setTimeout(function() {
botBtn.classList.remove('bot-reacting');
}, 900);
}
for (var i = 0; i < 6; i++) {
var fl = document.createElement('span');
fl.textContent = emoji;
fl.style.cssText =
'position:fixed;bottom:90px;right:' + (30 + Math.random() * 140) +
'px;font-size:24px;pointer-events:none;z-index:9999;animation:floatEmoji 1.6s ease-out forwards;';
document.body.appendChild(fl);
setTimeout(function(el) {
el.remove();
}, 1650, fl);
}
setTimeout(function() {
toast.style.opacity = '0';
toast.style.transition = 'opacity 0.4s';
setTimeout(function() {
toast.remove();
}, 400);
}, 4200);
}
// ==========================================
// AUTOMATIC PAGE & LIVE CLICK REACTIONS
// ==========================================
document.addEventListener('DOMContentLoaded', function() {
var params = new URLSearchParams(window.location.search);
var prevPage = document.referrer.toLowerCase();
// 1) LOGIN WELCOME REACTION
var isLoggedInPage = document.querySelector('a[href*="logout" i], button[onclick*="logout" i]');
if (
(prevPage.includes('login') && !window.location.href.toLowerCase().includes('login')) ||
sessionStorage.getItem('sc_just_logged_in') === '1' ||
params.get('login') === 'success' ||
(isLoggedInPage && !sessionStorage.getItem('sc_welcomed_session'))
) {
sessionStorage.removeItem('sc_just_logged_in');
sessionStorage.setItem('sc_welcomed_session', '1');
triggerScReaction(
'🎉',
'Welcome Back to SmartCampus!',
'AI Matching & Campus Radar are live for you.',
'#22c55e'
);
}
// 2) URL BASED SEARCH / LOST / FOUND
var savedSearch = sessionStorage.getItem('sc_last_search');
var searchQuery = params.get('search') || params.get('q') || params.get('keyword') || savedSearch;
var itemType = params.get('type') || params.get('status');
if (searchQuery) {
sessionStorage.removeItem('sc_last_search');
triggerScReaction('🔍', 'Scanning Campus Database...', 'AI checking matches for "' + searchQuery + '"', '#38bdf8');
} else if (itemType && itemType.toLowerCase() === 'lost') {
triggerScReaction('😟', 'Viewing Lost Items', 'Hope we find it soon! Check AI Smart Matches.', '#f59e0b');
} else if (itemType && itemType.toLowerCase() === 'found') {
triggerScReaction('🙌', 'Viewing Found Items', 'Found something yours? Verify with Secret Question!', '#10b981');
}
// 3) LIVE SEARCH INPUT DETECTION (Type karte hi chalega)
var searchTimer = null;
document.querySelectorAll('input[type="text"], input[type="search"]').forEach(function(inp) {
if (inp.id === 'scBotInput') return;
inp.addEventListener('input', function() {
clearTimeout(searchTimer);
var val = inp.value.trim();
if (val.length >= 2) {
searchTimer = setTimeout(function() {
triggerScReaction('🔍', 'Scanning Campus Database...', 'AI checking matches for "' + val + '"', '#38bdf8');
}, 700);
}
});
});
// 4) LOST / FOUND TAB OR BUTTON CLICK REACTION
document.addEventListener('click', function(e) {
var btn = e.target.closest('button, a');
if (!btn) return;
var txt = (btn.innerText || '').trim().toLowerCase();
if (txt === 'lost' || txt === 'lost items' || txt.includes('only lost')) {
triggerScReaction('😟', 'Viewing Lost Items', 'Hope we find it soon! Check AI Smart Matches.', '#f59e0b');
} else if (txt === 'found' || txt === 'found items' || txt.includes('only found')) {
triggerScReaction('🙌', 'Viewing Found Items', 'Found something yours? Verify with Secret Question!', '#10b981');
}
});
// 5) FORM SUBMISSION REACTIONS
document.querySelectorAll('form').forEach(function(form) {
form.addEventListener('submit', function() {
var hasPassword = form.querySelector('input[type="password"]');
var searchInput = form.querySelector('input[type="search"], input[name*="search"], input[name*="q"], input[placeholder*="Search" i]');
if (hasPassword) {
sessionStorage.setItem('sc_just_logged_in', '1');
triggerScReaction('🔐', 'Logging In...', 'Verifying your GNDEC SmartCampus account!', '#a855f7');
} else if (searchInput && searchInput.value.trim() !== '') {
sessionStorage.setItem('sc_last_search', searchInput.value.trim());
triggerScReaction('🧠', 'AI Search Activated!', 'Looking for "' + searchInput.value.trim() + '" across campus...', '#38bdf8');
}
});
});
});















