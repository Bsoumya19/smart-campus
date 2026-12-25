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
      background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #1d4ed8 100%);
      color: #ffffff;
      display: flex;
      flex-direction: column;
    }
    .top-banner {
      width: 100%;
      background: #ffffff;
      color: #0f172a;
      border-bottom: 5px solid #f59e0b;
      padding: 22px 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 24px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
    }
    .top-banner img {
      height: 92px;
      width: 92px;
      object-fit: contain;
      flex-shrink: 0;
    }
    .college-text {
      text-align: center;
    }
    .college-text h2 {
      font-size: 26px;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: 0.4px;
      line-height: 1.25;
    }
    .college-text .dept {
      font-size: 15px;
      font-weight: 700;
      color: #1e40af;
      margin-top: 4px;
    }
    .college-text .year {
      font-size: 13.5px;
      font-weight: 600;
      color: #64748b;
      margin-top: 2px;
    }
    .main-area {
      flex: 1;
      width: 100%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 44px 32px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
    .badge {
      display: inline-block;
      background: rgba(245, 158, 11, 0.18);
      color: #fcd34d;
      border: 1px solid rgba(252, 211, 77, 0.5);
      font-size: 13px;
      font-weight: 800;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      padding: 7px 20px;
      border-radius: 999px;
      margin-bottom: 16px;
    }
    .project-title {
      font-size: 46px;
      font-weight: 900;
      color: #ffffff;
      letter-spacing: 0.3px;
      margin-bottom: 12px;
      text-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
    }
    .tagline {
      font-size: 17px;
      color: #cbd5e1;
      max-width: 720px;
      margin-bottom: 38px;
      line-height: 1.5;
    }
    .cards-row {
      width: 100%;
      display: grid;
      grid-template-columns: 1.4fr 1fr;
      gap: 24px;
      margin-bottom: 38px;
      text-align: left;
    }
    .glass-card {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.22);
      border-left: 5px solid #38bdf8;
      border-radius: 18px;
      padding: 26px 30px;
    }
    .glass-card.guide {
      border-left-color: #f59e0b;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .glass-card h4 {
      font-size: 13px;
      text-transform: uppercase;
      letter-spacing: 1.1px;
      color: #93c5fd;
      margin-bottom: 14px;
    }
    .glass-card.guide h4 {
      color: #fcd34d;
    }
    .students-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px 20px;
    }
    .students-grid p {
      font-size: 16px;
      font-weight: 600;
      color: #ffffff;
    }
    .guide-name {
      font-size: 22px;
      font-weight: 800;
      color: #ffffff;
      margin-bottom: 6px;
    }
    .guide-sub {
      font-size: 15px;
      color: #e2e8f0;
    }
    .enter-btn {
      display: inline-block;
      background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
      color: #0f172a;
      text-decoration: none;
      font-size: 18px;
      font-weight: 800;
      padding: 16px 48px;
      border-radius: 14px;
      box-shadow: 0 12px 30px rgba(245, 158, 11, 0.35);
      transition: transform 0.15s, box-shadow 0.15s;
    }
    .enter-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 16px 36px rgba(245, 158, 11, 0.5);
    }
    @media (max-width: 768px) {
      .top-banner { flex-direction: column; padding: 18px 20px; gap: 12px; }
      .college-text h2 { font-size: 20px; }
      .project-title { font-size: 30px; }
      .cards-row, .students-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <header class="top-banner">
    <img src="college_logo.png" alt="GNDEC Logo" onerror="this.style.display='none'">
    <div class="college-text">
      <h2>GURU NANAK DEV ENGINEERING COLLEGE, BIDAR - 585403, KARNATAKA</h2>
      <div class="dept">DEPARTMENT OF COMPUTER SCIENCE AND ENGINEERING</div>
      <div class="year">ACADEMIC YEAR 2026 – 2027</div>
    </div>
  </header>

  <main class="main-area">
    <div class="badge">Mini Project</div>
    <h1 class="project-title">SmartCampus Lost &amp; Found</h1>
    <p class="tagline">A Smart Campus Portal for Reporting, Intelligent Matching &amp; Secure OTP Handover of Lost Belongings</p>

    <div class="cards-row">
      <div class="glass-card">
        <h4>Submitted By</h4>
        <div class="students-grid">
          <p>1. SOUMYA (3GN24CS149)</p>
          <p>2. SOPHIYA RANI (3GN24CS148)</p>
          <p>3. VIJAYLAXMI (3GN24CS176)</p>
          <p>4. BHAVANI (3GN25CS400)</p>
        </div>
      </div>

      <div class="glass-card guide">
        <h4>Under the Guidance of</h4>
        <div class="guide-name">Prof. Aishwarya</div>
        <div class="guide-sub">Dept. of Computer Science &amp; Engineering<br>GNDEC, Bidar</div>
      </div>
    </div>

    <a class="enter-btn" href="home.php">Enter Website →</a>
  </main>
</body>
</html>



