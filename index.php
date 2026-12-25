<?php
$logo_file = 'college_logo.png.jpeg';
if (!file_exists(__DIR__ . '/' . $logo_file)) {
    foreach (['college_logo.png', 'college_logo.jpg', 'college_logo.jpeg', 'logo.png', 'logo.jpg'] as $c) {
        if (file_exists(__DIR__ . '/' . $c)) {
            $logo_file = $c;
            break;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SmartCampus Lost &amp; Found — GNDEC Bidar</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html, body {
      width: 100%;
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #0b1120;
      color: #f8fafc;
      overflow-x: hidden;
    }
    /* Animated ambient background */
    .bg-mesh {
      position: fixed;
      inset: 0;
      background:
        radial-gradient(circle at 12% 18%, rgba(37, 99, 235, 0.42), transparent 38%),
        radial-gradient(circle at 88% 20%, rgba(245, 158, 11, 0.28), transparent 36%),
        radial-gradient(circle at 50% 88%, rgba(6, 182, 212, 0.25), transparent 44%),
        linear-gradient(155deg, #070d19 0%, #0f172a 50%, #111c38 100%);
      z-index: 0;
    }
    .wrapper {
      position: relative;
      z-index: 1;
      max-width: 1220px;
      min-height: 100vh;
      margin: 0 auto;
      padding: 28px 28px 38px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 26px;
    }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(18px); }
      to { opacity: 1; transform: translateY(0); }
    }
    /* Top College Showcase */
    .college-hero {
      background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
      color: #0f172a;
      border-radius: 26px;
      padding: 26px 36px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 32px;
      border-top: 6px solid #f59e0b;
      box-shadow: 0 24px 55px rgba(0, 0, 0, 0.45);
      animation: fadeUp 0.5s ease both;
    }
    /* Large Prominent Logo Frame */
    .logo-medal {
      width: 165px;
      height: 165px;
      border-radius: 50%;
      background: #ffffff;
      border: 4px solid #1e3a8a;
      box-shadow: 0 12px 30px rgba(30, 58, 138, 0.22), 0 0 0 6px rgba(245, 158, 11, 0.25);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      flex-shrink: 0;
      padding: 6px;
    }
    .logo-medal img {
      width: 118%;
      height: 118%;
      object-fit: cover;
      object-position: center 14%;
    }
    .college-meta {
      text-align: center;
    }
    .college-meta h2 {
      font-size: 27px;
      font-weight: 900;
      color: #0f172a;
      letter-spacing: 0.2px;
      line-height: 1.25;
    }
    .college-meta .dept {
      font-size: 16px;
      font-weight: 800;
      color: #1d4ed8;
      margin-top: 7px;
      letter-spacing: 0.5px;
    }
    .college-meta .year-tag {
      display: inline-block;
      margin-top: 10px;
      background: linear-gradient(90deg, #fef3c7, #fde68a);
      color: #92400e;
      border: 1px solid #f59e0b;
      font-size: 13px;
      font-weight: 800;
      padding: 5px 18px;
      border-radius: 999px;
      letter-spacing: 0.8px;
    }
    /* Center Project Banner */
    .project-stage {
      text-align: center;
      padding: 10px 16px;
      animation: fadeUp 0.65s ease both;
    }
    .project-kicker {
      display: inline-block;
      background: rgba(245, 158, 11, 0.16);
      border: 1px solid rgba(251, 191, 36, 0.45);
      color: #fcd34d;
      font-size: 13px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 1.6px;
      padding: 7px 20px;
      border-radius: 999px;
      margin-bottom: 14px;
    }
    .project-stage h1 {
      font-size: 54px;
      font-weight: 900;
      letter-spacing: -0.8px;
      line-height: 1.12;
      background: linear-gradient(90deg, #ffffff 0%, #7dd3fc 50%, #fde68a 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 12px;
    }
    .project-stage p {
      font-size: 17px;
      color: #cbd5e1;
      max-width: 740px;
      margin: 0 auto 18px auto;
      line-height: 1.55;
    }
    .feature-pills {
      display: flex;
      justify-content: center;
      gap: 12px;
      flex-wrap: wrap;
    }
    .feature-pills span {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.16);
      color: #e2e8f0;
      font-size: 13px;
      font-weight: 600;
      padding: 6px 15px;
      border-radius: 999px;
    }
    /* Team & Guide Cards */
    .bottom-grid {
      display: grid;
      grid-template-columns: 1.6fr 1fr;
      gap: 24px;
      animation: fadeUp 0.8s ease both;
    }
    .panel-glass {
      background: rgba(255, 255, 255, 0.07);
      backdrop-filter: blur(16px);
      border: 1px solid rgba(255, 255, 255, 0.16);
      border-radius: 22px;
      padding: 24px 28px;
      box-shadow: 0 18px 42px rgba(0, 0, 0, 0.35);
    }
    .panel-heading {
      font-size: 12.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 1.4px;
      color: #38bdf8;
      margin-bottom: 16px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .panel-glass.guide .panel-heading {
      color: #fbbf24;
    }
    .team-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }
    .member-card {
      background: rgba(15, 23, 42, 0.65);
      border: 1px solid rgba(255, 255, 255, 0.12);
      border-radius: 14px;
      padding: 13px 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      transition: transform 0.2s, border-color 0.2s;
    }
    .member-card:hover {
      transform: translateY(-2px);
      border-color: #38bdf8;
    }
    .member-name {
      font-size: 15px;
      font-weight: 700;
      color: #ffffff;
    }
    .member-usn {
      background: linear-gradient(135deg, #2563eb, #1d4ed8);
      color: #ffffff;
      font-size: 12px;
      font-weight: 700;
      padding: 4px 10px;
      border-radius: 8px;
      white-space: nowrap;
    }
    .guide-info {
      display: flex;
      flex-direction: column;
      justify-content: center;
      height: calc(100% - 30px);
    }
    .guide-title {
      font-size: 26px;
      font-weight: 800;
      color: #ffffff;
      margin-bottom: 6px;
    }
    .guide-sub {
      font-size: 15px;
      color: #cbd5e1;
      line-height: 1.5;
    }
    /* CTA Button */
    .cta-center {
      text-align: center;
      animation: fadeUp 0.95s ease both;
    }
    .enter-portal {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      background: linear-gradient(135deg, #f59e0b 0%, #eab308 100%);
      color: #0f172a;
      text-decoration: none;
      font-size: 18px;
      font-weight: 900;
      padding: 17px 52px;
      border-radius: 16px;
      box-shadow: 0 14px 36px rgba(245, 158, 11, 0.45);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .enter-portal:hover {
      transform: translateY(-3px) scale(1.02);
      box-shadow: 0 20px 44px rgba(245, 158, 11, 0.6);
    }
    @media (max-width: 880px) {
      .college-hero { flex-direction: column; text-align: center; padding: 24px 20px; gap: 18px; }
      .logo-medal { width: 140px; height: 140px; }
      .college-meta h2 { font-size: 20px; }
      .project-stage h1 { font-size: 34px; }
      .bottom-grid, .team-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <div class="bg-mesh"></div>

  <div class="wrapper">
    <header class="college-hero">
      <div class="logo-medal">
        <img src="<?= htmlspecialchars($logo_file) ?>" alt="GNDEC Bidar Logo">
      </div>
      <div class="college-meta">
        <h2>GURU NANAK DEV ENGINEERING COLLEGE, BIDAR - 585403, KARNATAKA</h2>
        <div class="dept">DEPARTMENT OF COMPUTER SCIENCE AND ENGINEERING</div>
        <span class="year-tag">ACADEMIC YEAR 2026 – 2027</span>
      </div>
    </header>

    <section class="project-stage">
      <div class="project-kicker">✦ Mini Project Presentation</div>
      <h1>SmartCampus Lost &amp; Found</h1>
      <p>An Intelligent Campus Portal for Reporting, Smart Matching &amp; Secure OTP Handover of Lost Belongings</p>
      <div class="feature-pills">
        <span>🔍 Smart Match Alerts</span>
        <span>📱 QR Smart Tags</span>
        <span>🔐 Secret Question &amp; OTP Verification</span>
      </div>
    </section>

    <section class="bottom-grid">
      <div class="panel-glass">
        <div class="panel-heading">● Submitted By</div>
        <div class="team-grid">
          <div class="member-card">
            <span class="member-name">1. SOUMYA</span>
            <span class="member-usn">3GN24CS149</span>
          </div>
          <div class="member-card">
            <span class="member-name">2. SOPHIYA RANI</span>
            <span class="member-usn">3GN24CS148</span>
          </div>
          <div class="member-card">
            <span class="member-name">3. VIJAYLAXMI</span>
            <span class="member-usn">3GN24CS176</span>
          </div>
          <div class="member-card">
            <span class="member-name">4. BHAVANI</span>
            <span class="member-usn">3GN25CS400</span>
          </div>
        </div>
      </div>

      <div class="panel-glass guide">
        <div class="panel-heading">★ Under the Guidance of</div>
        <div class="guide-info">
          <div class="guide-title">Prof. Aishwarya</div>
          <div class="guide-sub">Department of Computer Science &amp; Engineering<br>Guru Nanak Dev Engineering College, Bidar</div>
        </div>
      </div>
    </section>

    <div class="cta-center">
      <a class="enter-portal" href="home.php">Enter Website <span>→</span></a>
    </div>






