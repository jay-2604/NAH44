<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Invest - NAH44</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Main CSS -->
  <link href="css/style.css" rel="stylesheet">
  <link href="css/footer.css" rel="stylesheet">

  <style>
    /* ====== HERO ====== */
    .about-hero-top {
      background: #23272b;
      color: #fff;
      padding: 44px 0;
      text-align: center;
    }
    .about-hero-top h1 {
      font-size: 48px;
      font-weight: 700;
      margin-bottom: 8px;
    }
    .about-hero-top p { color: rgba(255,255,255,0.88); }

    /* ====== CUSTOMIZATION ====== */
    .about-hero { padding: 72px 0 64px; background: #fff; }
    .about-poster {
      width: 100%; border-radius: 10px;
      box-shadow: 0 16px 30px rgba(2,6,23,0.06);
    }
    .about-heading-eyebrow { color: #ffd400; font-weight: 700; letter-spacing: .08em; margin-bottom: 10px; }
    .about-title { font-size: 34px; font-weight: 700; color: #1f2937; margin-bottom: 22px; }

    .feature-row { display:flex; align-items:center; gap:16px; margin-bottom:20px; }
    .feature-icon {
      width:60px; height:60px; border-radius:12px;
      display:flex; align-items:center; justify-content:center;
      background:#fff; box-shadow:0 4px 12px rgba(2,6,23,0.08); font-size:24px; color:#1f2937;
    }
    .feature-text h6 { margin:0; font-weight:700; }
    .feature-text p { margin:0; color:#6b7280; font-size:.95rem; }

    .btn-brochure {
      background:#ff5a3d; color:#fff; border:none;
      padding:10px 18px; border-radius:8px; font-weight:700;
      box-shadow:0 6px 18px rgba(255,90,61,0.14); text-decoration:none;
    }
    .store-badges img { height:42px; margin-right:8px; }

    /* ====== PARKING TAG ====== */
    .parking-section { padding: 80px 0; background: #fff; }
    .parking-subtitle { text-transform:uppercase; font-weight:600; color:#9ca3af; font-size:.9rem; margin-bottom:12px; }
    .parking-title { font-size:38px; font-weight:700; margin-bottom:24px; color:#1f2937; }
    .parking-list { list-style:none; padding:0; margin:0; }
    .parking-list li {
      margin-bottom:16px; font-size:1.05rem; padding-left:28px; position:relative;
    }
    .parking-list li::before {
      content: "\f00c"; font-family: "Font Awesome 6 Free"; font-weight:900;
      color:#ffd400; position:absolute; left:0;
    }
    .parking-text { color:#6b7280; margin-top:10px; font-size:1rem; }

    .parking-image { width:100%; max-width:520px; display:block; margin-left:auto; }

    /* ====== TEAM ====== */
    .team-section { padding: 100px 0; }
    .team-eyebrow { color:#ffd400; font-weight:700; letter-spacing:.06em; font-size:.9rem; margin-bottom:12px; }
    .team-title { font-size:36px; font-weight:700; color:#1f2937; margin-bottom:20px; }
    .team-text { color:#6b7280; font-size:1.05rem; margin-bottom:30px; }
    .btn-yellow { background:#ffd400; color:#111; font-weight:700; border:none; border-radius:50px; padding:12px 32px; }
    .team-card img {
      width:180px; height:180px; object-fit:cover; border-radius:50%; margin-bottom:15px;
      box-shadow:0 10px 25px rgba(2,6,23,0.08);
    }
    .team-card h5 { font-weight:700; margin-bottom:6px; color:#1f2937; }
    .team-card p { color:#9ca3af; font-size:.9rem; margin:0; letter-spacing:.06em; }

    /* ====== METRICS & REVIEWS ====== */
    .metrics-reviews-section { padding: 72px 0; background: #fff; }
    .mr-title { font-size:36px; font-weight:700; color:#1f2937; margin-bottom:6px; line-height:1.05; }
    .mr-sub { color:#6b7280; margin-bottom:18px; }
    .metric-card { background:transparent; padding:8px 12px; }
    .metric-icon {
      width:72px; height:72px; border-radius:14px; margin: 0 auto 10px;
      display:flex; align-items:center; justify-content:center;
      background: linear-gradient(180deg,#fff6f0,#f3f7ff);
      box-shadow: 0 10px 30px rgba(2,6,23,0.04);
      color:#6b7280; font-size:26px;
    }
    .metric-number { font-size:34px; font-weight:700; color:#1f2937; margin-bottom:6px; }
    .metric-label { color:#6b7280; font-size:.95rem; }

    .review-card {
      background:#fff; border-radius:14px; padding:28px;
      box-shadow:0 18px 40px rgba(2,6,23,0.06); min-height:210px;
      display:flex; flex-direction:column; justify-content:space-between;
      border:1px solid rgba(2,6,23,0.03);
    }
    .review-card .stars { color:#ffd400; font-size:18px; margin-bottom:10px; letter-spacing:3px; }
    .review-card .review-text { color:#475569; line-height:1.6; margin-bottom:18px; font-size:.98rem; }

    /* ====== GET IN TOUCH ====== */
    .contact-section { padding: 90px 0; background: #fff; }
    .contact-eyebrow { color:#ffd400; font-weight:700; letter-spacing: .05em; font-size:.9rem; margin-bottom:10px; }
    .contact-title { font-size:34px; font-weight:700; color:#1f2937; margin-bottom:20px; line-height:1.2; }
    .contact-intro { color:#6b7280; margin-bottom:24px; }

    .contact-info-item { display:flex; align-items:flex-start; gap:16px; margin-bottom:18px; }
    .contact-icon { color:#ffd400; font-size:22px; flex-shrink:0; width:34px; }
    .contact-info-item h6 { font-weight:700; margin:0; }
    .contact-info-item p { margin:0; color:#6b7280; }

    .contact-image { width:100%; max-width:520px; display:block; }

    /* ====== FLOATING WHATSAPP ====== */
    .float-wa {
      position: fixed; right: 18px; bottom: 18px; width: 54px; height: 54px;
      border-radius: 50%; background: #25D366; display:flex; align-items:center;
      justify-content:center; box-shadow: 0 8px 22px rgba(0,0,0,.18); color:#fff;
      font-size:22px; z-index:2000;
    }

    @media (max-width: 991px) {
      .about-title, .team-title, .contact-title { text-align:center; }
      .feature-row { flex-direction:column; text-align:center; gap:10px; }
      .contact-info-item { justify-content:center; text-align:center; }
      .contact-image { margin: 0 auto 30px; }
    }
  </style>
</head>

<body>

  <!-- HERO -->
  <section class="about-hero-top">
    <div class="container">
      <h1>Invest</h1>
      <!-- <p>Know more about NAH44 — custom solutions for safer streets.</p> -->
    </div>
  </section>

  <!-- CUSTOMIZATION -->
  <section class="about-hero">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-6">
          <img src="images/about-poster.jpg" alt="NAH44 Poster - Scan the code" class="about-poster">
        </div>

        <div class="col-lg-6">
          <div class="about-heading-eyebrow">— CUSTOMIZATION?</div>
          <h2 class="about-title">Do you know, we also do customizations.</h2>
          <p class="text-muted">We create co-branded tags and QR solutions for housing societies, garages and parking operators. Our team helps you onboard and manage vehicle logs with a simple scan.</p>

          <div class="feature-row">
            <div class="feature-icon"><i class="fa-solid fa-lightbulb"></i></div>
            <div class="feature-text">
              <h6>Housing Societies</h6>
              <p>Maintain vehicle logs from our QR and manage visitor parking.</p>
            </div>
          </div>

          <div class="feature-row">
            <div class="feature-icon"><i class="fa-solid fa-gears"></i></div>
            <div class="feature-text">
              <h6>Garages</h6>
              <p>Co-branded tags for customer loyalty and easy contact.</p>
            </div>
          </div>

          <div class="feature-row">
            <div class="feature-icon"><i class="fa-solid fa-square-parking"></i></div>
            <div class="feature-text">
              <h6>Parking</h6>
              <p>Manage parking with ease. Integrate logs and reports.</p>
            </div>
          </div>

          <div class="d-flex align-items-center flex-wrap gap-3 mt-3">
            <a href="files/NAH44-brochure.pdf" class="btn-brochure" download>Download Brochure</a>

            <div class="store-badges d-flex align-items-center">
              <a href="#" aria-label="Google Play"><img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play"></a>
              <a href="#" aria-label="App Store"><img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="App Store"></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- PARKING TAG -->
  <section class="parking-section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="parking-subtitle">THE CAR PARKING TAG.</div>
          <h2 class="parking-title">Durable and One-time purchase Parking Tag.</h2>

          <ul class="parking-list">
            <li>Upload Files</li>
            <p class="parking-text">Add your vehicle documents, access with OTP — keep your documents safe and accessible only to you.</p>

            <li>Vehicle IN and Out Logs</li>
            <p class="parking-text">Track vehicle movements for secure societies and parking lots.</p>

            <li>One-time Buy</li>
            <p class="parking-text">Buy once, use forever — physical tag + QR/NFC options available.</p>
          </ul>
        </div>

        <div class="col-lg-6 text-center">
          <img src="images/parking-tag.png" alt="Parking Tag Demo" class="parking-image">
        </div>
      </div>
    </div>
  </section>

  <!-- TEAM -->
  <section class="team-section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5">
          <div class="team-eyebrow">— MEET THE TEAM</div>
          <h2 class="team-title">We have a team that our customers love.</h2>
          <p class="team-text">We work together to build something people love, care for and share. We are a small passionate team focused on privacy-first features.</p>
          <a href="products.php" class="btn btn-yellow">Check our products</a>
        </div>

        <div class="col-lg-7">
          <div class="row justify-content-center text-center g-4">
            <div class="col-md-4 team-card">
              <img src="images/team1.jpg" alt="Chief Executive Rahul">
              <h5>Chief Executive</h5>
              <p>RAHUL JHA</p>
            </div>

            <div class="col-md-4 team-card">
              <img src="images/team2.jpg" alt="Chief Operations">
              <h5>Chief Operations</h5>
              <p>A.R RIZVI</p>
            </div>

            <div class="col-md-4 team-card">
              <img src="images/team3.jpg" alt="Customer Relations">
              <h5>Customer Relations</h5>
              <p>HIRA</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- METRICS & REVIEWS -->
  <section class="metrics-reviews-section">
    <div class="container">
      <div class="row align-items-end mb-5">
        <div class="col-lg-6">
          <h2 class="mr-title">We Make Tech,<br> for Privacy.</h2>
          <p class="mr-sub">We are a customer-centric team building private contact tools for all.</p>
        </div>

        <div class="col-lg-6">
          <div class="row text-center g-4">
            <div class="col-4">
              <div class="metric-icon"><i class="fa-solid fa-bullseye"></i></div>
              <div class="metric-number"><span class="counter" data-to="950000" data-format="comma">0</span>+</div>
              <div class="metric-label">Active tags</div>
            </div>
            <div class="col-4">
              <div class="metric-icon"><i class="fa-solid fa-chart-line"></i></div>
              <div class="metric-number"><span class="counter" data-to="4">0</span>x</div>
              <div class="metric-label">Revenue Growth</div>
            </div>
            <div class="col-4">
              <div class="metric-icon"><i class="fa-solid fa-people-group"></i></div>
              <div class="metric-number"><span class="counter" data-to="98.7" data-decimals="1">0</span>%</div>
              <div class="metric-label">Customer Satisfaction</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Review cards -->
      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="review-card">
            <div class="stars">★★★★★</div>
            <p class="review-text">Good idea and execution.. need to add option for calling also using virtual number system.</p>
            <div class="review-author">Google Review</div>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="review-card">
            <div class="stars">★★★★★</div>
            <p class="review-text">A must have for all vehicles. More and more people should start using this.</p>
            <div class="review-author">Amazon Customer</div>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="review-card">
            <div class="stars">★★★★★</div>
            <p class="review-text">I love it. It's a wonderful product — now you don't have to leave your number when you park.</p>
            <div class="review-author">Amazon Customer</div>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="review-card">
            <div class="stars">★★★★★</div>
            <p class="review-text">Good idea and execution.. need to add option for calling also using virtual number system.</p>
            <div class="review-author">Google Review</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- GET IN TOUCH (image left, content right) -->
  <section class="contact-section" aria-labelledby="contact-heading">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <!-- illustration: place image in images/contact-illustration.png -->
          <img src="images/contact-illustration.png" alt="Contact illustration" class="contact-image">
        </div>

        <div class="col-lg-6">
          <div id="contact-heading" class="contact-eyebrow">— GET IN TOUCH</div>
          <h2 class="contact-title">Got any questions? Don't hesitate to get in touch.</h2>
          <p class="contact-intro">We are happy to answer product, partnership or customization queries. Reach us on WhatsApp or call — we try to reply quickly.</p>

          <div class="contact-info-item">
            <div class="contact-icon" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></div>
            <div>
              <h6>Address</h6>
              <p>9-1-125/124 ,Kattedan, Rajendrangar ,Laxmi Guda ,Hyderabad ,Rangareddy ,Telangana ,500077 .</p>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-icon" aria-hidden="true"><i class="fa-solid fa-phone"></i></div>
            <div>
              <h6>Phone</h6>
              <p>+91 9032 6778 53<br><small class="text-muted">WhatsApp: +91 9032 6778 53</small></p>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-icon" aria-hidden="true"><i class="fa-solid fa-envelope"></i></div>
            <div>
              <h6>E-mail</h6>
              <p><a href="mailto:Info@nah44.com">Info@nah44.com</a></p>
            </div>
          </div>

          <div class="mt-3">
            <a href="https://wa.me/918069409475" class="btn btn-outline-dark me-2" aria-label="WhatsApp chat">
              <i class="fa-brands fa-whatsapp"></i> WhatsApp us
            </a>
            <a href="contact.php" class="btn btn-primary">Contact Form</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Floating WhatsApp -->
  <a href="https://wa.me/918069409475" class="float-wa" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
  </a>

  <?php include 'footer.php'; ?>

  <!-- Bootstrap JS (include once) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Your site script (submenu, counters, etc.) -->
  <script src="js/script.js"></script>
</body>
</html>
