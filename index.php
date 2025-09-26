<?php
// index.php - simple front page template inspired by siwscollege.edu.in
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>SIWS - Sample Front Page</title>
  <style>
    /* Basic reset */
    * { box-sizing: border-box; margin:0; padding:0; font-family: Arial, Helvetica, sans-serif; }
    body { line-height:1.45; color:#222; background:#f8f9fb; }

    /* Header / nav */
    header{ background:#03254c; color:#fff; }
    .container{ max-width:1100px; margin:0 auto; padding:0 16px; }
    .topbar{ display:flex; align-items:center; justify-content:space-between; padding:12px 0; }
    .brand{ display:flex; align-items:center; gap:12px; }
    .brand img{ height:56px; width:56px; object-fit:contain; border-radius:6px; background:#fff; padding:4px }
    nav ul{ list-style:none; display:flex; gap:18px; align-items:center; }
    nav a{ color:#fff; text-decoration:none; font-weight:600; font-size:15px; opacity:0.95 }
    .cta { background:#ffd100; color:#03254c; padding:8px 14px; border-radius:8px; font-weight:700; text-decoration:none; }

    /* Hero */
    .hero{ display:flex; gap:28px; align-items:center; padding:48px 0; }
    .hero-left{ flex:1; }
    .eyebrow{ color:#ffd100; font-weight:700; margin-bottom:8px; }
    .hero h1{ font-size:32px; color:#031a38; margin-bottom:12px; }
    .hero p{ color:#334154; margin-bottom:18px; max-width:620px; }

    .hero-actions{ display:flex; gap:12px; }
    .btn{ padding:10px 16px; border-radius:8px; text-decoration:none; font-weight:700; display:inline-block; }
    .btn-primary{ background:#03254c; color:#fff; }
    .btn-secondary{ background:#e6eef9; color:#03254c; }

    .hero-right{ flex:1; text-align:center; }
    .hero-illustration{ height:260px; background:linear-gradient(180deg,#e8f0ff,#fff); border-radius:12px; display:flex; align-items:center; justify-content:center; color:#254a88; font-weight:700; }

    /* Quick-link cards */
    .cards{ display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px; margin-top:22px; }
    .card{ background:#fff; padding:16px; border-radius:10px; box-shadow:0 6px 14px rgba(16,40,80,0.06); }
    .card h4{ margin-bottom:8px; color:#03254c; }
    .card p{ color:#556; font-size:14px; }

    /* Programs / grid */
    .section{ padding:36px 0; }
    .grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:18px; }
    .prog{ background:#fff; padding:18px; border-radius:10px; box-shadow:0 6px 14px rgba(16,40,80,0.04); }
    .prog h3{ margin-bottom:6px; color:#03254c; }
    .prog small{ display:block; color:#667; margin-bottom:10px; }

    /* Footer */
    footer{ background:#031a38; color:#cfe6ff; padding:30px 0; margin-top:28px; }
    .footer-grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:18px; }
    footer a{ color:inherit; text-decoration:none; display:block; margin:6px 0; font-size:14px; }

    /* responsive */
    @media (max-width:760px){
      .hero{ flex-direction:column; text-align:left; }
      nav ul{ display:none; }
    }
  </style>
</head>
<body>

<header>
  <div class="container topbar">
    <div class="brand">
      <img src="assets/logo-placeholder.png" alt="SIWS Logo" />
      <div>
        <div style="font-weight:800; font-size:18px">S.I.W.S. College</div>
        <div style="font-size:12px; opacity:0.85">N. R. Swamy College of Commerce &amp; Smt. Thirumalai College of Science</div>
      </div>
    </div>

    <nav>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#programs">Programs</a></li>
        <li><a href="#admissions">Admissions</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>

    <div>
      <a class="cta" href="#admissions">Apply Now</a>
    </div>
  </div>
</header>

<main class="container">
  <section class="hero">
    <div class="hero-left">
      <div class="eyebrow">Let’s Come and Do</div>
      <h1>Engage • Learn • Grow — Build your future with SIWS</h1>
      <p>SIWS offers diverse opportunities to enrich your college experience across academics, societies and national programs like NSS & NCC. Explore courses, admissions, and campus life.</p>

      <div class="hero-actions">
        <a class="btn btn-primary" href="#programs">Explore Programs</a>
        <a class="btn btn-secondary" href="#admissions">Admission Links</a>
      </div>

      <div class="cards" style="margin-top:18px;">
        <div class="card">
          <h4>National Service Scheme (NSS)</h4>
          <p>Community engagement and social service activities for students.</p>
        </div>
        <div class="card">
          <h4>National Cadet Corps (NCC)</h4>
          <p>Leadership and discipline through cadet training programs.</p>
        </div>
        <div class="card">
          <h4>Academic Societies</h4>
          <p>Music Circle, English Literary Association, Value Lab and more.</p>
        </div>
      </div>
    </div>

    <div class="hero-right">
      <div class="hero-illustration">Hero Image / Slider</div>
    </div>
  </section>

  <section id="programs" class="section">
    <h2 style="color:#03254c; margin-bottom:12px;">Undergraduate &amp; Postgraduate Programs</h2>
    <div class="grid">
      <div class="prog">
        <h3>B.Sc. — Physics</h3>
        <small>Duration: 3 years</small>
        <p>Lab-based degree with practical exposure in physics concepts and instrumentation.</p>
      </div>
      <div class="prog">
        <h3>B.Sc. — Chemistry</h3>
        <small>Duration: 3 years</small>
        <p>Well-equipped chemistry labs and experienced faculty.</p>
      </div>
      <div class="prog">
        <h3>B.Com. — Accountancy</h3>
        <small>Duration: 3 years</small>
        <p>Strong commerce program with placement assistance and industry links.</p>
      </div>
      <div class="prog">
        <h3>BMS</h3>
        <small>AICTE approved — 3 years</small>
        <p>Management studies with practical projects and internships.</p>
      </div>
    </div>
  </section>

  <section id="admissions" class="section">
    <h2 style="color:#03254c; margin-bottom:12px;">Admissions</h2>
    <div style="display:flex; gap:12px; flex-wrap:wrap;">
      <div style="flex:1; min-width:260px; background:#fff; padding:14px; border-radius:10px; box-shadow:0 6px 14px rgba(16,40,80,0.04);">
        <h4>Admission Links</h4>
        <p>Find prospectus, fee structure, merit lists and application links.</p>
        <a href="#" style="font-weight:700; text-decoration:none; color:#03254c;">Visit Admission Portal →</a>
      </div>

      <div style="flex:1; min-width:260px; background:#fff; padding:14px; border-radius:10px; box-shadow:0 6px 14px rgba(16,40,80,0.04);">
        <h4>Examination & Academic Calendar</h4>
        <p>Examination calendar, results and notices for academic years.</p>
        <a href="#" style="font-weight:700; text-decoration:none; color:#03254c;">Examination Section →</a>
      </div>
    </div>
  </section>

  <section id="about" class="section">
    <h2 style="color:#03254c; margin-bottom:12px;">About SIWS</h2>
    <p style="max-width:900px; color:#445">S.I.W.S. Degree College in Commerce and Economics (est. 1980) and Smt. Thirumalai College of Science (est. 1990) aim to produce socially responsible and intellectually capable citizens through knowledge empowerment.</p>
  </section>

  <section id="contact" class="section">
    <h2 style="color:#03254c; margin-bottom:12px;">Contact Us</h2>
    <div style="display:flex; gap:18px; flex-wrap:wrap;">
      <div style="flex:1; min-width:260px; background:#fff; padding:14px; border-radius:10px; box-shadow:0 6px 14px rgba(16,40,80,0.04);">
        <strong>Address</strong>
        <p>S.I.W.S. College, Plot No. 337, Sewree Wadala Estate, Major R. Parameshwaran Marg, Mumbai – 400 031</p>
        <p>Email: siws@siwscollege.edu.in</p>
        <p>Phone: 022-24180390</p>
      </div>

      <div style="flex:1; min-width:260px;">
        <form style="background:#fff; padding:14px; border-radius:10px; box-shadow:0 6px 14px rgba(16,40,80,0.04);">
          <label style="display:block; margin-bottom:8px;">Your name</label>
          <input style="width:100%; padding:8px; margin-bottom:10px;" type="text" />
          <label style="display:block; margin-bottom:8px;">Email</label>
          <input style="width:100%; padding:8px; margin-bottom:10px;" type="email" />
          <label style="display:block; margin-bottom:8px;">Message</label>
          <textarea style="width:100%; padding:8px; min-height:90px;"></textarea>
          <button style="margin-top:10px; padding:10px 12px; background:#03254c; color:#fff; border:none; border-radius:8px;">Send</button>
        </form>
      </div>
    </div>
  </section>
</main>

<footer>
  <div class="container">
    <div class="footer-grid">
      <div>
        <h4 style="color:#fff;">S.I.W.S. College</h4>
        <p style="color:#cfe6ff; max-width:320px; font-size:14px;">Committed to excellence in education and holistic development.</p>
      </div>
      <div>
        <h4 style="color:#fff;">Quick links</h4>
        <a href="#">Admissions</a>
        <a href="#">Examination</a>
        <a href="#">Programs</a>
      </div>
      <div>
        <h4 style="color:#fff;">Connect</h4>
        <a href="#">Contact</a>
        <a href="#">Alumni</a>
      </div>
      <div>
        <h4 style="color:#fff;">Address</h4>
        <p style="color:#cfe6ff; font-size:14px;">Plot No. 337, Sewree Wadala Estate, Mumbai - 400031</p>
      </div>
    </div>
    <div style="text-align:center; margin-top:18px; color:#bcd8ff;">&copy; <?php echo date('Y'); ?> S.I.W.S. College — Sample Front Page</div>
  </div>
</footer>

</body>
</html>

