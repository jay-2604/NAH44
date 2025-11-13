<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>NAH44 Updates - NAH44</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap (safe to include) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Site CSS -->
  <link href="css/style.css" rel="stylesheet">
  <link href="css/footer.css" rel="stylesheet">

  <style>
    /* Page hero */
    .update-hero {
      background: #23272b;
      color: #fff;
      padding: 44px 0;
      text-align: center;
    }
    .update-hero h1 { font-size: 40px; font-weight:700; margin:0 0 6px; }
    .update-hero p { color: rgba(255,255,255,0.88); margin:0; }

    /* Updates grid */
    .updates-section {
      padding: 48px 0 96px;
      background: #fff;
    }
    .updates-grid .card {
      border: 0;
      border-radius: 14px;
      padding: 30px;
      box-shadow: 0 10px 30px rgba(2,6,23,0.06);
      transition: transform .18s ease, box-shadow .18s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .updates-grid .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 18px 40px rgba(2,6,23,0.09);
    }

    .updates-grid .card-title {
      font-size: 22px;
      font-weight: 700;
      color: #1f2937;
      margin-bottom: 14px;
      line-height: 1.25;
    }
    .updates-grid .card-text {
      color: #6b7280;
      line-height: 1.7;
      margin-bottom: 22px;
      font-size: 15px;
    }

    .updates-grid .card-footer {
      background: transparent;
      border-top: 1px solid rgba(15,23,42,0.03);
      padding: 14px 0 0;
      margin-top: 8px;
      color: #6b7280;
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .updates-grid .card-footer i {
      color: #c7d2fe;
      font-size: 14px;
    }

    /* Responsive columns */
    @media (min-width: 1200px) {
      /* 4 columns on xl */
      .updates-grid .col-xl-3 { margin-bottom: 24px; }
    }
    @media (min-width: 768px) and (max-width:1199px) {
      /* 3 columns on md-lg */
      .updates-grid .col-md-4 { margin-bottom: 24px; }
    }
    @media (max-width: 767px) {
      .updates-grid .col-12 { margin-bottom: 18px; }
      .update-hero h1 { font-size: 28px; }
    }

    /* subtle card inner divider like screenshot spacing */
    .updates-grid .card .meta {
      display:flex;
      align-items:center;
      gap:12px;
      color:#9ca3af;
      font-size:13px;
    }
  </style>
</head>
<body>

  <!-- Hero -->
  <section class="update-hero">
    <div class="container">
      <h1>NAH44 Updates</h1>
      <p>We will keep you posted about our News and Updates. Do subscribe.</p>
    </div>
  </section>

  <!-- Cards Grid -->
  <section class="updates-section">
    <div class="container">
      <div class="row updates-grid g-4">

        <!-- Card 1 -->
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
          <article class="card">
            <div>
              <h3 class="card-title">How to Simplify Society Parking Management With NAH44 Tag</h3>
              <p class="card-text">Simplify Parking Management With NAH44 tag — implementing the NAH44 Tag system in your residential society is a straightforward process that can be tailored to...</p>
            </div>
            <div class="card-footer">
              <i class="fa-regular fa-calendar"></i>
              <div class="meta">November 8, 2025</div>
            </div>
          </article>
        </div>

        <!-- Card 2 -->
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
          <article class="card">
            <div>
              <h3 class="card-title">How to Use NAH44 Tag NFC Feature Without Internet</h3>
              <p class="card-text">Learn the steps to use NAH44 Tag NFC feature when you don't have an internet connection or a QR scanner available on the phone.</p>
            </div>
            <div class="card-footer">
              <i class="fa-regular fa-calendar"></i>
              <div class="meta">October 30, 2025</div>
            </div>
          </article>
        </div>

        <!-- Card 3 -->
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
          <article class="card">
            <div>
              <h3 class="card-title">How NFC Makes Car NAH44 Tag Faster and Easier to Use</h3>
              <p class="card-text">Tap your smartphone to instantly connect with car owners via NFC. NFC technology simplifies the process of connecting and contacting the vehicle owner.</p>
            </div>
            <div class="card-footer">
              <i class="fa-regular fa-calendar"></i>
              <div class="meta">October 12, 2025</div>
            </div>
          </article>
        </div>

        <!-- Card 4 -->
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
          <article class="card">
            <div>
              <h3 class="card-title">How Delivery Riders Can Avoid Delays Using NAH44 Bike Tag</h3>
              <p class="card-text">NAH44 Bike Tag helps delivery riders avoid delays by allowing quick access to the receiver or vehicle owner in case of obstacles or parking issues.</p>
            </div>
            <div class="card-footer">
              <i class="fa-regular fa-calendar"></i>
              <div class="meta">September 25, 2025</div>
            </div>
          </article>
        </div>

        <!-- Card 5 -->
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
          <article class="card">
            <div>
              <h3 class="card-title">Improve Community Parking with QR Tags</h3>
              <p class="card-text">A step-by-step guide to adding QR tags in common areas and using a simple workflow to manage vehicle logs and visitor information.</p>
            </div>
            <div class="card-footer">
              <i class="fa-regular fa-calendar"></i>
              <div class="meta">September 10, 2025</div>
            </div>
          </article>
        </div>

        <!-- Card 6 -->
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
          <article class="card">
            <div>
              <h3 class="card-title">NAH44 Tag: Privacy-First Contact System</h3>
              <p class="card-text">How our masked-calls and OTP-secured contact flow protects owner privacy while allowing urgent contact when needed.</p>
            </div>
            <div class="card-footer">
              <i class="fa-regular fa-calendar"></i>
              <div class="meta">August 28, 2025</div>
            </div>
          </article>
        </div>

        <!-- Card 7 -->
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
          <article class="card">
            <div>
              <h3 class="card-title">Setting Up Co-Branded Tags for Businesses</h3>
              <p class="card-text">Co-branded tags can help shops and garages build customer trust — here's how to order and set them up with a business dashboard.</p>
            </div>
            <div class="card-footer">
              <i class="fa-regular fa-calendar"></i>
              <div class="meta">August 5, 2025</div>
            </div>
          </article>
        </div>

        <!-- Card 8 -->
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
          <article class="card">
            <div>
              <h3 class="card-title">App Updates: Faster Scan & Masked SMS</h3>
              <p class="card-text">What’s new in the latest app release: faster scan times, improved delivery reliability and better language support.</p>
            </div>
            <div class="card-footer">
              <i class="fa-regular fa-calendar"></i>
              <div class="meta">July 19, 2025</div>
            </div>
          </article>
        </div>

        <!-- Card 9 -->
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
          <article class="card">
            <div>
              <h3 class="card-title">Case Study: How A Mall Reduced Tows With NAH44</h3>
              <p class="card-text">A practical case study showing measurable reduction in towing incidents after deploying NAH44 tags across a mall parking area.</p>
            </div>
            <div class="card-footer">
              <i class="fa-regular fa-calendar"></i>
              <div class="meta">June 30, 2025</div>
            </div>
          </article>
        </div>

        <!-- Card 10 -->
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
          <article class="card">
            <div>
              <h3 class="card-title">Emergency Features: Add & Manage Contact Numbers</h3>
              <p class="card-text">How to add emergency contact details in the dashboard and manage access with secure OTP validation.</p>
            </div>
            <div class="card-footer">
              <i class="fa-regular fa-calendar"></i>
              <div class="meta">June 12, 2025</div>
            </div>
          </article>
        </div>

        <!-- Card 11 -->
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
          <article class="card">
            <div>
              <h3 class="card-title">Franchise Program: How to Become a Reseller</h3>
              <p class="card-text">Join our reseller program — investment details, marketing support, and how we help you start fulfilling local orders.</p>
            </div>
            <div class="card-footer">
              <i class="fa-regular fa-calendar"></i>
              <div class="meta">May 5, 2025</div>
            </div>
          </article>
        </div>

        <!-- Card 12 -->
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
          <article class="card">
            <div>
              <h3 class="card-title">Security & Data: Where We Host Your Data</h3>
              <p class="card-text">We employ industry standard encryption and host data on reliable cloud servers in India — here’s a short overview of our practices.</p>
            </div>
            <div class="card-footer">
              <i class="fa-regular fa-calendar"></i>
              <div class="meta">April 1, 2025</div>
            </div>
          </article>
        </div>

      </div>
    </div>
  </section>

  <!-- WhatsApp floating button -->
  <a href="https://wa.me/919032677853" class="float-wa" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
  </a>

  <?php include 'footer.php'; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Optional site JS -->
  <script src="js/script.js"></script>
</body>
</html>
