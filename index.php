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
  <link rel="preconnect" href="https://googleapis.com">
  <link href="https://googleapis.com" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html, body {
      width: 100%;
      min-height: 100vh;
      font-family: 'Poppins', 'Segoe UI', sans-serif;
      background: linear-gradient(145deg, #f0f4ff 0%, #ffffff 50%, #fef9ec 100%);
      color: #0f172a;
      display: flex;
      flex-direction: column;
    }
    /* Top Royal Accent Strip */
    .top-strip {
      height: 8px;
      width: 100%;
      background: linear-gradient(90deg, #1e3a8a 0%, #2563eb 50%, #d97706 100%);
    }
    .container {
      flex: 1;
      width: 100%;
      max-width: 1160px;
      margin: 0 auto;
      padding: 28px 28px 36px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 24px;
    }
    /* College Header */
    .college-box {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 22px;
      padding: 22px 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 26px;
      box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
    }
    .logo-frame {
      width: 104px;
      height: 104px;
      border-radius: 50%;
      background: #ffffff;
      border: 3px solid #1e3a8a;
      padding: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      box-shadow: 0 6px 18px rgba(30, 58, 138, 0.14);
      overflow: hidden;
    }
    .logo-frame img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }
    .college-details {
      text-align: center;
    }
    .college-details h2 {
      font-size: 24px;
      font-weight: 800;
      color: #1e3a8a;
      letter-spacing: 0.2px;
      line-height: 1.3;
    }
    .college-details .dept {
      font-size: 14.5px;
      font-weight: 700;
      color: #334155;
      margin-top: 5px;
      letter-spacing: 0.5px;
    }
    .college-details .academic-year {
      display: inline-block;
      margin-top: 8px;
      background: #fef3c7;
      color: #92400e;
      border: 1px solid #fde68a;
      font-size: 12.5px;
      font-weight: 700;
      padding: 4px 16px;
      border-radius: 999px;
      letter-spacing: 0.6px;
    }
    /* Project Hero Center */
    .project-banner {
      background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 65%, #2563eb 100%);
      color: #ffffff;
      border-radius: 24px;
      padding: 36px 32px;
      text-align: center;
      box-shadow: 0 18px 40px rgba(30, 58, 138, 0.22);
      position: relative;
      overflow: hidden;
    }
    .project-banner::after {
      content: '';
      position: absolute;
      right: -60px;
      top: -60px;
      width: 220px;
      height: 220px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.08);
    }
    .mini-pill {
      display: inline-block;
      background: rgba(255, 255, 255, 0.16);
      border: 1px solid rgba(255, 255, 255, 0.3);
      color: #fef08a;
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1.4px;
      padding: 6px 18px;
      border-radius: 999px;
      margin-bottom: 12px;
    }
    .project-banner h1 {
      font-size: 42px;
      font-weight: 800;
      letter-spacing: -0.4px;
      margin-bottom: 10px;
    }
    .project-banner p {
      font-size: 16px;
      color: #dbeafe;
      max-width: 720px;
      margin: 0 auto;
      line-height: 1.55;
    }
    /* Team & Guide Section */
    .info-section {
      display: grid;
      grid-template-columns: 1.55fr 1fr;
      gap: 22px;
    }
    .panel {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 20px;
      padding: 24px 28px;
      box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
    }
    .panel-title {
      font-size: 12.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 1.1px;
      color: #1d4ed8;
      margin-bottom: 16px;
      padding-bottom: 10px;
      border-bottom: 2px solid #eff6ff;
    }
    .panel.guide .panel-title {
      color: #b45309;
      border-bottom-color: #fef3c7;
    }
    .students-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }
    .student-card {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 12px 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }
    .student-card span.name {
      font-size: 14px;
      font-weight: 700;
      color: #0f172a;
    }
    .student-card span.usn {
      background: #dbeafe;
      color: #1e40af;
      font-size: 12px;
      font-weight: 700;
      padding: 4px 10px;
      border-radius: 8px;
      white-space: nowrap;
    }
    .guide-content {
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding-top: 8px;
    }
    .guide-content .g-name {
      font-size: 23px;
      font-weight: 800;
      color: #0f172a;
      margin-bottom: 6px;
    }
    .guide-content .g-role {
      font-size: 14.5px;
      color: #475569;
      line-height: 1.5;
    }
    /* Bottom Action Button */
    .action-area {
      text-align: center;
    }
    .enter-btn {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
      color: #ffffff;
      text-decoration: none;
      font-size: 17px;
      font-weight: 700;
      padding: 16px 46px;
      border-radius: 14px;
      box-shadow: 0 12px 28px rgba(37, 99, 235, 0.3);
      transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .enter-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 16px 34px rgba(37, 99, 235, 0.42);
    }
    @media (max-width: 860px) {
      .college-box { flex-direction: column; padding: 20px; text-align: center; }
      .college-details h2 { font-size: 19px; }
      .project-banner h1 { font-size: 28px; }
      .info-section, .students-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <div class="top-strip"></div>

  <div class="container">
    <header class="college-box">
      <div class="logo-frame">
        <img src="<?= htmlspecialchars($logo_file) ?>" alt="GNDEC Logo">
      </div>
      <div class="college-details">
        <h2>GURU NANAK DEV ENGINEERING COLLEGE, BIDAR - 585403, KARNATAKA</h2>
        <div class="dept">DEPARTMENT OF COMPUTER SCIENCE AND ENGINEERING</div>
        <span class="academic-year">ACADEMIC YEAR 2026 – 2027</span>
      </div>
    </header>

    <section class="project-banner">
      <div class="mini-pill">Mini Project</div>
      <h1>SmartCampus Lost &amp; Found</h1>
      <p>A Smart Campus Portal for Reporting, Intelligent Matching &amp; Secure OTP Handover of Lost Belongings</p>
    </section>

    <section class="info-section">
      <div class="panel">
        <div class="panel-title">Submitted By</div>
        <div class="students-grid">
          <div class="student-card">
            <span class="name">1. SOUMYA</span>
            <span class="usn">3GN24CS149</span>
          </div>
          <div class="student-card">
            <span class="name">2. SOPHIYA RANI</span>
            <span class="usn">3GN24CS148</span>
          </div>
          <div class="student-card">
            <span class="name">3. VIJAYLAXMI</span>
            <span class="usn">3GN24CS176</span>
          </div>
          <div class="student-card">
            <span class="name">4. BHAVANI</span>
            <span class="usn">3GN25CS400</span>
          </div>
        </div>
      </div>

      <div class="panel guide">
        <div class="panel-title">Under the Guidance of</div>
        <div class="guide-content">
          <div class="g-name">Prof. Aishwarya</div>
          <div class="g-role">Department of Computer Science &amp; Engineering<br>GNDEC, Bidar</div>
        </div>
      </div>
    </section>

    <div class="action-area">
      <a class="enter-btn" href="home.php">Enter Website <span>→</span></a>
    </div>
  </div>
</body>
</html>





