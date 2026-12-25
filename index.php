<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SmartCampus Lost &amp; Found — GNDEC Bidar</title>
  <link rel="preconnect" href="https://googleapis.com">
  <link href="https://googleapis.com" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html, body {
      width: 100%;
      min-height: 100vh;
      font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
      background: #060d1f;
      color: #f8fafc;
      overflow-x: hidden;
    }
    .bg-glow {
      position: fixed;
      inset: 0;
      background:
        radial-gradient(circle at 15% 15%, rgba(37, 99, 235, 0.35), transparent 42%),
        radial-gradient(circle at 85% 25%, rgba(245, 158, 11, 0.22), transparent 40%),
        radial-gradient(circle at 50% 90%, rgba(14, 165, 233, 0.22), transparent 45%),
        linear-gradient(160deg, #060d1f 0%, #0f172a 55%, #091326 100%);
      z-index: 0;
    }
    .grid-overlay {
      position: fixed;
      inset: 0;
      background-image:
        linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
      background-size: 44px 44px;
      z-index: 0;
      pointer-events: none;
    }
    .page-wrap {
      position: relative;
      z-index: 1;
      max-width: 1180px;
      min-height: 100vh;
      margin: 0 auto;
      padding: 28px 28px 36px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 28px;
    }
    /* College Header Bar */
    .college-header {
      background: rgba(255, 255, 255, 0.97);
      color: #0f172a;
      border-radius: 22px;
      padding: 20px 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 24px;
      border-bottom: 5px solid #f59e0b;
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.38);
    }
    .logo-ring {
      width: 96px;
      height: 96px;
      border-radius: 50%;
      padding: 6px;
      background: linear-gradient(135deg, #f59e0b, #2563eb);
      box-shadow: 0 8px 22px rgba(30, 58, 138, 0.25);
      flex-shrink: 0;
    }
    .logo-inner {
      width: 100%;
      height: 100%;
      border-radius: 50%;
      background: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      padding: 4px;
    }
    .logo-inner img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }
    .college-info {
      text-align: center;
    }
    .college-info h2 {
      font-size: 24px;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: -0.2px;
      line-height: 1.25;
    }
    .college-info .dept {
      font-size: 14.5px;
      font-weight: 700;
      color: #1d4ed8;
      margin-top: 5px;
      letter-spacing: 0.4px;
    }
    .college-info .year-pill {
      display: inline-block;
      margin-top: 7px;
      background: #fef3c7;
      color: #92400e;
      font-size: 12px;
      font-weight: 800;
      padding: 4px 14px;
      border-radius: 999px;
      letter-spacing: 0.8px;
    }
    /* Hero Project Title */
    .hero-center {
      text-align: center;
      padding: 6px 12px;
    }
    .project-tag {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(56, 189, 248, 0.14);
      border: 1px solid rgba(56, 189, 248, 0.35);
      color: #7dd3fc;
      font-size: 12.5px;
      font-weight: 700;
      letter-spacing: 1.4px;
      text-transform: uppercase;
      padding: 7px 18px;
      border-radius: 999px;
      margin-bottom: 14px;
    }
    .hero-center h1 {
      font-size: 50px;
      font-weight: 800;
      letter-spacing: -0.8px;
      line-height: 1.15;
      background: linear-gradient(90deg, #ffffff 0%, #bae6fd 50%, #fde68a 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 12px;
    }
    .hero-center p {
      font-size: 16.5px;
      color: #cbd5e1;
      max-width: 720px;
      margin: 0 auto;
      line-height: 1.55;
    }
    /* Team & Guide Cards */
    .details-grid {
      display: grid;
      grid-template-columns: 1.55fr 1fr;
      gap: 22px;
    }
    .card-glass {
      background: rgba(255, 255, 255, 0.06);
      backdrop-filter: blur(14px);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 20px;
      padding: 24px 28px;
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.28);
    }
    .card-label {
      font-size: 12px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 1.3px;
      color: #38bdf8;
      margin-bottom: 16px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .card-glass.guide .card-label {
      color: #fbbf24;
    }
    .student-list {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }
    .student-item {
      background: rgba(15, 23, 42, 0.55);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 12px;
      padding: 12px 15px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }
    .student-name {
      font-size: 14.5px;
      font-weight: 700;
      color: #ffffff;
    }
    .usn-badge {
      background: rgba(37, 99, 235, 0.35);
      border: 1px solid rgba(96, 165, 250, 0.45);
      color: #bfdbfe;
      font-size: 12px;
      font-weight: 700;
      padding: 4px 10px;
      border-radius: 8px;
      white-space: nowrap;
    }
    .guide-box {
      display: flex;
      flex-direction: column;
      justify-content: center;
      height: calc(100% - 30px);
    }
    .guide-name {
      font-size: 24px;
      font-weight: 800;
      color: #ffffff;
      margin-bottom: 6px;
    }
    .guide-dept {
      font-size: 14.5px;
      color: #cbd5e1;
      line-height: 1.5;
    }
    /* CTA Footer */
    .cta-wrap {
      text-align: center;
    }
    .enter-btn {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: linear-gradient(135deg, #f59e0b 0%, #eab308 100%);
      color: #0f172a;
      text-decoration: none;
      font-size: 17.5px;
      font-weight: 800;
      padding: 16px 46px;
      border-radius: 16px;
      box-shadow: 0 14px 34px rgba(245, 158, 11, 0.38);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .enter-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 20px 42px rgba(245, 158, 11, 0.52);
    }
    @media (max-width: 860px) {
      .college-header { flex-direction: column; text-align: center; padding: 20px; }
      .college-info h2 { font-size: 19px; }
      .hero-center h1 { font-size: 32px; }
      .details-grid, .student-list { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <div class="bg-glow"></div>
  <div class="grid-overlay"></div>

  <div class="page-wrap">
    <header class="college-header">
      <div class="logo-ring" id="logoRing">
        <div class="logo-inner">
          <img src="college_logo.png" alt="GNDEC Logo" onerror="document.getElementById('logoRing').style.display='none';">
        </div>
      </div>
      <div class="college-info">
        <h2>GURU NANAK DEV ENGINEERING COLLEGE, BIDAR - 585403, KARNATAKA</h2>
        <div class="dept">DEPARTMENT OF COMPUTER SCIENCE AND ENGINEERING</div>
        <span class="year-pill">ACADEMIC YEAR 2026 – 2027</span>
      </div>
    </header>

    <section class="hero-center">
      <div class="project-tag">✦ Mini Project Presentation Portal</div>
      <h1>SmartCampus Lost &amp; Found</h1>
      <p>An Intelligent Campus Portal for Reporting, Smart Matching &amp; Secure OTP Handover of Lost Belongings</p>
    </section>

    <section class="details-grid">
      <div class="card-glass">
        <div class="card-label">● Submitted By</div>
        <div class="student-list">
          <div class="student-item">
            <span class="student-name">1. SOUMYA</span>
            <span class="usn-badge">3GN24CS149</span>
          </div>
          <div class="student-item">
            <span class="student-name">2. SOPHIYA RANI</span>
            <span class="usn-badge">3GN24CS148</span>
          </div>
          <div class="student-item">
            <span class="student-name">3. VIJAYLAXMI</span>
            <span class="usn-badge">3GN24CS176</span>
          </div>
          <div class="student-item">
            <span class="student-name">4. BHAVANI</span>
            <span class="usn-badge">3GN25CS400</span>
          </div>
        </div>
      </div>

      <div class="card-glass guide">
        <div class="card-label">★ Under the Guidance of</div>
        <div class="guide-box">
          <div class="guide-name">Prof. Aishwarya</div>
          <div class="guide-dept">Department of Computer Science &amp; Engineering<br>Guru Nanak Dev Engineering College, Bidar</div>
        </div>
      </div>
    </section>

    <div class="cta-wrap">
      <a class="enter-btn" href="home.php">Enter Website <span>→</span></a>
    </div>
  </div>
</body>
</html>




