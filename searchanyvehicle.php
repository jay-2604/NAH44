<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Search Vehicle - NAH44</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Site CSS -->
  <link href="css/style.css" rel="stylesheet">
  <link href="css/footer.css" rel="stylesheet">

  <style>
    /* Hero Section */
    .search-hero {
      background: #23272b;
      color: #fff;
      padding: 44px 0;
      text-align: center;
    }
    .search-hero h1 {
      font-size: 40px;
      font-weight: 700;
      margin: 0 0 6px;
    }
    .search-hero p {
      color: rgba(255, 255, 255, 0.88);
      margin: 0;
    }

    /* Feature Section */
    .feature-section {
      padding: 80px 0;
      background: #f9fafb;
    }

    .feature-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
      padding: 40px;
      height: 100%;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .feature-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08);
    }

    .feature-card h3 {
      font-size: 24px;
      font-weight: 700;
      color: #111827;
      margin-bottom: 16px;
    }

    .feature-card p {
      color: #374151;
      font-size: 16px;
      line-height: 1.7;
      margin-bottom: 28px;
    }

    .app-buttons img {
      height: 42px;
      margin-right: 12px;
      transition: transform 0.2s ease;
    }

    .app-buttons img:hover {
      transform: scale(1.05);
    }

    .phone-preview {
      max-width: 240px;
      display: block;
      margin: 20px auto 0;
    }

    /* Responsive */
    @media (max-width: 991px) {
      .feature-card {
        margin-bottom: 30px;
      }
    }

    /* WhatsApp Floating Button */
    .float-wa {
      position: fixed;
      right: 18px;
      bottom: 18px;
      width: 54px;
      height: 54px;
      border-radius: 50%;
      background: #25D366;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 8px 22px rgba(0, 0, 0, 0.18);
      color: #fff;
      font-size: 22px;
      z-index: 2000;
    }
  </style>
</head>

<body>

  <!-- Hero -->
  <section class="search-hero">
    <div class="container">
      <h1>Search Vehicle</h1>
      <p>Search any vehicle in India — with call masking and secure access.</p>
    </div>
  </section>

  <!-- Features Section -->
  <section class="feature-section">
    <div class="container">
      <div class="row g-4">
        <!-- Left Card -->
        <div class="col-lg-6 col-md-12">
          <div class="feature-card">
            <h3>Feature available only on APP</h3>
            <p>Please download the APP to search 1 vehicle in 24 hours for free and upgrade to Pro for more searches.</p>
            <div class="app-buttons">
              <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play"></a>
              <a href="#"><img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="App Store"></a>
            </div>
            <img src="images/app-preview.png" alt="App Screenshot" class="phone-preview">
          </div>
        </div>

        <!-- Right Card -->
        <div class="col-lg-6 col-md-12">
          <div class="feature-card">
            <h3>Search for Vehicle in India</h3>
            <p>You will need to download the APP to call vehicle owners. You can make 1 free search if they have a NAH44 tag. All calls are spam protected and privacy secured.</p>
            <div class="app-buttons">
              <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play"></a>
              <a href="#"><img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="App Store"></a>
            </div>
            
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- WhatsApp Floating Button -->
  <a href="https://wa.me/919032677853" class="float-wa" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
  </a>

  <?php include 'footer.php'; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
