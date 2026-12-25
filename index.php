<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SmartCampus Lost &amp; Found — GNDEC Bidar</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: radial-gradient(circle at top right, #1e40af 0%, #0f172a 55%, #020617 100%);
      padding: 24px;
      color: #0f172a;
    }
    .cover-card {
      background: #ffffff;
      max-width: 820px;
      width: 100%;
      border-radius: 24px;
      padding: 40px 36px;
      text-align: center;
      border-top: 7px solid #f59e0b;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45);
      position: relative;
    }
    .logo-wrap {
      width: 120px;
      height: 120px;
      margin: 0 auto 16px auto;
      border-radius: 50%;
      background: #ffffff;
      border: 3px solid #e2e8f0;
      box-shadow: 0 8px 20px rgba(30, 58, 138, 0.15);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      padding: 6px;
    }
    .logo-wrap img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }
    .college {
      font-size: 24px;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: 0.4px;
      line-height: 1.3;
      margin-bottom: 6px;
    }
    .dept {
      font-size: 14.5px;
      color: #1e40af;
      font-weight: 700;
      letter-spacing: 0.5px;
      margin-bottom: 4px;
    }
    .year {
      font-size: 13px;
      color: #64748b;
      font-weight: 600;
      margin-bottom: 22px;
    }
    .divider {
      height: 1px;
      background: linear-gradient(to right, transparent, #cbd5e1, transparent);
      margin: 0 auto 22px auto;
      width: 85%;
    }
    .badge {
      display: inline-block;
      background: #fef3c7;
      color: #b45309;
      border: 1px solid #fde68a;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      padding: 6px 16px;
      border-radius: 999px;
      margin-bottom: 10px;
    }
    .project {
      font-size: 32px;
      font-weight: 900;
      background: linear-gradient(90deg, #1e3a8a, #2563eb);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 8px;
      line-height: 1.25;
    }
    .tagline {
      font-size: 14.5px;
      color: #475569;
      margin-bottom: 26px;
    }
    .info-grid {
      display: grid;
      grid-template-columns: 1.35fr 1fr;
      gap: 18px;
      text-align: left;
      margin-bottom: 30px;
    }
    .info-box {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-left: 4px solid #2563eb;
      border-radius: 14px;
      padding: 18px 20px;
    }
    .info-box.guide {
      border-left-color: #f59e0b;
    }
    .info-box h4 {
      font-size: 11.5px;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: #64748b;
      margin-bottom: 10px;
    }
    .info-box p {
      font-size: 14.5px;
      font-weight: 600;
      color: #0f172a;
      line-height: 1.65;
    }
    .enter-btn {
      display: inline-block;
      background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
      color: #ffffff;
      text-decoration: none;
      font-size: 16.5px;
      font-weight: 700;
      padding: 15px 42px;
      border-radius: 14px;
      box-shadow: 0 10px 24px rgba(37, 99, 235, 0.35);
      transition: transform 0.15s, box-shadow 0.15s;
    }
    .enter-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 28px rgba(37, 99, 235, 0.45);
    }
    @media (max-width: 640px) {
      .info-grid { grid-template-columns: 1fr; }
      .college { font-size: 19px; }
      .project { font-size: 24px; }
      .cover-card { padding: 28px 20px; }
    }
  </style>
</head>
<body>
  <div class="cover-card">
    <div class="logo-wrap" id="logoBox">
      <img src="college_logo.png" alt="GNDEC Logo" onerror="document.getElementById('logoBox').style.display='none';">
    </div>

    <div class="college">GURU NANAK DEV ENGINEERING COLLEGE<br>BIDAR - 585403, KARNATAKA</div>
    <div class="dept">DEPARTMENT OF COMPUTER SCIENCE AND ENGINEERING</div>
    <div class="year">ACADEMIC YEAR 2026 – 2027</div>

    <div class="divider"></div>

    <div class="badge">Mini Project</div>
    <h1 class="project">SmartCampus Lost &amp; Found</h1>
    <p class="tagline">A Smart Campus Portal for Reporting, Matching &amp; Secure OTP Handover of Lost Belongings</p>

    <div class="info-grid">
      <div class="info-box">
        <h4>Submitted By</h4>
        <p>1. SOUMYA (3GN24CS149)</p>
        <p>2. SOPHIYA RANI (3GN24CS148)</p>
        <p>3. VIJAYLAXMI (3GN24CS176)</p>
        <p>4. BHAVANI (3GN25CS400)</p>
      </div>
      <div class="info-box guide">
        <h4>Under the Guidance of</h4>
        <p style="font-size: 16px;">Prof. Aishwarya</p>
        <p style="font-weight: 500; color: #475569; margin-top: 4px;">Dept. of Computer Science &amp; Engineering</p>
        <p style="font-weight: 500; color: #64748b; font-size: 13px;">GNDEC, Bidar</p>
      </div>
    </div>

    <a class="enter-btn" href="home.php">Enter Website →</a>
  </div>
</body>
</html>


