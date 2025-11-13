<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Franchise | NAH44</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Site Styles -->
  <link href="css/style.css" rel="stylesheet">
  <link href="css/footer.css" rel="stylesheet">

  <style>
    body {
      background: #fafafa;
      color: #1f2937;
      font-family: "Poppins", sans-serif;
    }

    /* === CARD WRAPPER === */
    .franchise-wrapper {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 60px 20px;
    }

    .franchise-card {
      background: #fff;
      max-width: 780px;
      width: 100%;
      border-radius: 12px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
      overflow: hidden;
      padding-bottom: 30px;
    }

    /* === BANNER === */
    .franchise-banner {
      background: #ffd400;
      text-align: center;
      padding: 50px 20px 40px;
      background-image: repeating-linear-gradient(-45deg, #ffd400 0 58px, #fff 58px 80px);
    }

    .franchise-banner h1 {
      font-size: 54px;
      font-weight: 900;
      color: #000;
      margin-bottom: 8px;
    }

    .franchise-banner h2 {
      font-size: 22px;
      font-weight: 700;
      text-transform: uppercase;
      color: #000;
      margin-bottom: 15px;
    }

    .franchise-banner p {
      color: #111;
      font-size: 15px;
      line-height: 1.5;
      max-width: 640px;
      margin: 0 auto;
    }

    /* === CONTENT === */
    .franchise-content {
      padding: 30px 40px;
    }

    .investment-box {
      background: #ffd400;
      border-radius: 8px;
      padding: 10px 18px;
      font-weight: 700;
      display: inline-block;
      margin: 20px 0;
      color: #111;
    }

    .assured-box {
      border: 2px dashed #8c63ff;
      border-radius: 10px;
      background: #fff;
      padding: 20px;
      margin: 20px 0 30px;
    }

    .assured-box h6 {
      font-weight: 700;
      font-size: 17px;
      margin-bottom: 8px;
      color: #111;
    }

    .assured-box p {
      color: #4b5563;
      font-size: 15px;
      margin: 0;
      line-height: 1.6;
    }

    .start-franchise-bar {
      background: #ffd400;
      text-align: center;
      padding: 12px 16px;
      font-weight: 700;
      font-size: 20px;
      border-radius: 8px;
      margin-bottom: 20px;
    }

    .services-grid {
      text-align: center;
      margin-bottom: 18px;
    }

    .service-item {
      display: inline-block;
      width: 80px;
      margin: 10px;
      color: #4b5563;
    }

    .service-item .icon {
      font-size: 28px;
      margin-bottom: 6px;
      color: #333;
    }

    .buy-cta {
      display: block;
      text-align: center;
      border: 2px solid #111;
      border-radius: 8px;
      padding: 12px;
      font-weight: 700;
      color: #111;
      text-decoration: none;
      margin: 18px 0 10px;
      background: #fff;
      transition: all 0.2s ease;
    }

    .buy-cta:hover { background: #f9fafb; }

    /* === SUPPORT === */
    .support-section h6 {
      font-weight: 700;
      font-size: 16px;
      margin-bottom: 10px;
      color: #111;
    }

    .support-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .support-list li {
      position: relative;
      padding-left: 28px;
      margin-bottom: 8px;
      font-size: 15px;
      color: #374151;
    }

    .support-list li::before {
      content: "\2713";
      position: absolute;
      left: 0;
      color: #111;
    }

    /* === STACKED IMAGES === */
    .gallery img {
      width: 100%;
      border-radius: 12px;
      box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
      margin-bottom: 18px;
      transition: transform 0.3s ease;
    }

    .gallery img:hover { transform: scale(1.02); }

    /* === SHARE SECTION === */
    .share-section {
      text-align: center;
      margin-top: 30px;
    }

    .share-section h6 {
      font-weight: 600;
      font-size: 16px;
      color: #111;
      margin-bottom: 15px;
    }

    .share-btn, .callback-btn {
      display: block;
      width: 100%;
      border: none;
      border-radius: 6px;
      font-size: 17px;
      font-weight: 600;
      padding: 12px;
      margin-top: 10px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .share-btn {
      background: #fff;
      border: 2px solid #ccc;
    }

    .share-btn i {
      color: #25D366;
      margin-right: 6px;
    }

    .callback-btn {
      background: #000;
      color: #ffd400;
    }

    .callback-btn:hover {
      opacity: 0.9;
    }

    @media (max-width: 768px) {
      .franchise-banner h1 { font-size: 42px; }
      .franchise-banner h2 { font-size: 18px; }
      .franchise-content { padding: 25px; }
    }
  </style>
</head>
<body>

<div class="franchise-wrapper">
  <div class="franchise-card">

    <!-- BANNER -->
    <div class="franchise-banner">
      <h1>FRANCHISE</h1>
      <h2>MAKE ASSURED 50K / M</h2>
      <p>Min investment 1.7L Required, exclusive rights available city based. We will assist you in setting up business, social media, and more.</p>
    </div>

    <!-- CONTENT -->
    <div class="franchise-content">

      <div class="investment-box">Minimum Investment 1.7L Rs.</div>
      <h5>Franchise with NAH44 Tags</h5>
      <p>Start Re-Selling and become our partner in your city for NAH44 Tags. We will get you orders, marketing materials and more.</p>

      <div class="assured-box">
        <h6>Make assured Min 50k / Month</h6>
        <p>You buy stock, we will send you orders, we will get you shipping company and everything. You get paid for all orders you ship from NAH44 business. (Min Stock 1K)</p>
      </div>

      <div class="start-franchise-bar">Start Franchise</div>

      <!-- SERVICES GRID -->
      <div class="services-grid">
        <div class="service-item"><div class="icon"><i class="fa-solid fa-phone-volume"></i></div><span>Masked Audio Calls</span></div>
        <div class="service-item"><div class="icon"><i class="fa-brands fa-whatsapp"></i></div><span>WhatsApp Notifications</span></div>
        <div class="service-item"><div class="icon"><i class="fa-solid fa-file-pdf"></i></div><span>PDF eTag (Offline)</span></div>
        <div class="service-item"><div class="icon"><i class="fa-solid fa-video"></i></div><span>Masked Video Calls</span></div>
      </div>

      <a href="#" class="buy-cta">Buy 200 Pack Now, COD Avail</a>

      <div class="support-section">
        <h6>Our Support and Promise</h6>
        <ul class="support-list">
          <li>Pamphlets, Brochure, Standee, Sales Pitch, Videos & Pictures.</li>
          <li>Certificate, Agreements & Booklets.</li>
          <li>Dedicated Manager.</li>
          <li>Exclusive Rights In Your City*</li>
        </ul>
      </div>

      <!-- STACKED IMAGES -->
      <div class="gallery mt-4">
        <img src="images/franchise1.jpg" alt="Franchise Promotion 1">
        <img src="images/franchise2.jpg" alt="Franchise Promotion 2">
        <img src="images/franchise3.jpg" alt="Franchise Promotion 3">
      </div>

      <!-- SHARE & CALL SECTION -->
      <div class="share-section">
        <img src="images/franchise-share.jpg" alt="Share Promo" class="img-fluid rounded mb-3 shadow">
        <h6>Share With Someone who can be interested.</h6>
        <button class="share-btn">
          <i class="fa-brands fa-whatsapp"></i> Share us on WhatsApp
        </button>
        <button class="callback-btn">Get a Call Back</button>
      </div>

    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>

</body>
</html>
