<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Free eTag - NAH44</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Site CSS -->
  <link href="css/style.css" rel="stylesheet">
  <link href="css/footer.css" rel="stylesheet">

  <style>
    /* Hero */
    .etag-hero {
      background: #23272b;
      color: #fff;
      padding: 44px 0;
      text-align: center;
    }
    .etag-hero h1 { font-size: 40px; font-weight: 700; margin: 0 0 6px; }
    .etag-hero p { color: rgba(255,255,255,.88); margin: 0; }

    /* Main Section */
    .etag-section { padding: 80px 0; background: #f9fafb; }

    .etag-box {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.06);
      padding: 28px;
      height: 100%;
      text-align: left;
    }

    /* Replica card layout */
    .etag-card-top {
      display: flex;
      gap: 18px;
      align-items: center;
      border-radius: 10px;
      background: #fafafa;
      padding: 14px;
      border: 1px solid #eee;
    }
    .etag-card-top img.qr {
      width: 120px;
      height: auto;
      border-radius: 8px;
      object-fit: cover;
      box-shadow: 0 6px 18px rgba(0,0,0,0.04);
    }
    .etag-card-top .card-info {
      flex: 1;
    }
    .etag-card-top .card-info h4 { margin: 0 0 4px; font-weight:700; }
    .etag-card-top .card-info p { margin: 0; color: #6b7280; font-size: 14px; }

    /* Form */
    .etag-form { margin-top: 18px; }
    .etag-form .form-control {
      border: 1px solid #d1d5db;
      border-radius: 8px;
      padding: 14px 16px;
      margin-bottom: 12px;
      font-size: 15px;
      color: #111827;
      box-shadow: none;
    }

    .vehicle-select {
      border-radius: 8px;
      padding: 12px 14px;
      border: 1px solid #d1d5db;
      width: 100%;
      margin-bottom: 12px;
      font-size: 15px;
    }

    /* Equation / captcha style to match screenshot */
    .equation-row {
      margin-top: 6px;
      margin-bottom: 12px;
    }
    .equation-label {
      font-weight: 800;
      font-size: 18px;
      color: #111827;
      margin-bottom: 6px;
    }
    .equation-help {
      border: 1px solid #e6e6e6;
      background: #fff;
      border-radius: 6px;
      padding: 10px 12px;
      color: #9ca3af;
      font-size: 15px;
      width: 100%;
    }

    /* Big CTA */
    .cta-get {
      background: #facc15;
      border: none;
      color: #000;
      font-weight: 600;
      padding: 14px 20px;
      border-radius: 8px;
      width: 100%;
      font-size: 20px;
      box-shadow: 0 6px 0 rgba(0,0,0,0.02) inset;
    }
    .cta-get:hover { background: #eab308; }

    .small-note {
      margin-top: 10px;
      color: #6b7280;
      font-size: 14px;
    }

    /* for mobile keep spacing comfortable */
    @media (max-width: 991px) {
      .etag-card-top { flex-direction: row; }
    }

  </style>
</head>

<body>

  <!-- Hero -->
  <section class="etag-hero">
    <div class="container">
      <h1>Free eTag</h1>
      <p>Get your NAH44 eTag instantly on WhatsApp & Email.</p>
    </div>
  </section>

  <!-- eTag Section -->
  <section class="etag-section">
    <div class="container">
      <div class="row align-items-center g-5">

        <!-- Left side: QR + Form (replica card) -->
        <div class="col-lg-6 col-md-12">
          <div class="etag-box">

            <!-- top visual (QR / image) -->
            <div class="etag-card-top">
              <img src="images/etag-card.png" alt="NAH44 QR Tag" class="qr">
              <div class="card-info">
                <h4>Get eTag Delivery (Soft Copy)</h4>
                <p>Instant delivery on your WhatsApp & Email. You’ll receive your eTag instantly — ready to use. For physical delivery, choose home delivery below.</p>
              </div>
            </div>

            <!-- replicated form fields -->
            <form class="etag-form" novalidate>
              <input class="form-control" type="text" placeholder="Your Name" required>

              <input class="form-control" type="email" placeholder="Your Email (optional)">

              <input class="form-control" type="tel" placeholder="Your Mobile Number" required>

              <input class="form-control" type="text" placeholder="Your vehicle Number" required>

              <select class="vehicle-select" aria-label="Vehicle type">
                <option value="car" selected>Car</option>
                <option value="bike">Bike</option>
                
              </select>

              <!-- Equation / Captcha block to match screenshot -->
              <div class="equation-row">
                <div class="equation-label">Please Solve the Equation: 2 + 1</div>
                <input class="equation-help" type="text" placeholder="Please Solve the Equation:  2  +  1" aria-label="captcha">
              </div>

              <button class="cta-get" type="submit">
                Get eTag
              </button>

              <div class="small-note">Get Physical Tag Home Delivery.</div>
            </form>

          </div>
        </div>

        <!-- Right side: Description + App -->
        <div class="col-lg-6 col-md-12 etag-right text-center text-lg-start">
          <h3>Get a free NAH44 eTag for your vehicle now</h3>
          <p>Car/Bike NAH44 Tag delivered instantly to your WhatsApp and Email. Enter your details to receive your free sample now. Pay ₹301 later to enable all features.</p>
          <div class="app-buttons mb-3">
            <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play"></a>
            <a href="#"><img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="App Store"></a>
          </div>
          <img src="images/etag-phone.png" alt="WhatsApp eTag" style="max-width:360px; transform:rotate(-6deg); display:block; margin-top:18px;">
        </div>

      </div>
    </div>
  </section>

  <!-- WhatsApp Floating -->
  <a href="https://wa.me/919032677853" class="float-wa" aria-label="Chat on WhatsApp" title="Chat on WhatsApp" style="position:fixed; right:18px; bottom:18px; width:54px; height:54px; border-radius:50%; background:#25D366; display:flex; align-items:center; justify-content:center; box-shadow:0 8px 22px rgba(0,0,0,0.18); color:#fff; font-size:22px; z-index:2000;">
    <i class="fa-brands fa-whatsapp"></i>
  </a>

  <?php include 'footer.php'; ?>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/script.js"></script>

</body>
</html>
