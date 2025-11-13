<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>NAH44 - Vehicle Contact System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/footer.css" rel="stylesheet">
</head>
<body>

<!-- =========================
     1️⃣ Video Carousel Section
     ========================= -->
<div id="carouselVideoControls" class="carousel slide" data-bs-ride="carousel" data-bs-interval="8000">
  <div class="carousel-inner">

    <!-- Slide 1 -->
    <div class="carousel-item active">
      <video class="d-block w-100" autoplay muted loop playsinline preload="metadata">
        <source src="images/video1.mp4" type="video/mp4">
      </video>
      <div class="carousel-caption d-none d-md-block">
        <h5>Welcome to the World of Privacy!</h5>
        <p>Allow people to contact you safely about your parked vehicle.</p>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item">
      <video class="d-block w-100" autoplay muted loop playsinline preload="metadata">
        <source src="https://assets.mixkit.co/videos/preview/mixkit-silhouette-of-a-car-on-a-hill-3458-large.mp4" type="video/mp4">
      </video>
      <div class="carousel-caption d-none d-md-block">
        <h5>Secure & Anonymous</h5>
        <p>Share your contact safely without exposing personal details.</p>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="carousel-item">
      <video class="d-block w-100" autoplay muted loop playsinline preload="metadata">
        <source src="https://assets.mixkit.co/videos/preview/mixkit-driving-on-a-wet-road-3456-large.mp4" type="video/mp4">
      </video>
      <div class="carousel-caption d-none d-md-block">
        <h5>Smart Vehicle Communication</h5>
        <p>Innovative ways to reach out without compromising your privacy.</p>
      </div>
    </div>

  </div>

  <!-- Arrows -->
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselVideoControls" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselVideoControls" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
  </button>
</div>

<!-- =========================
     2️⃣ NAH44 Content Section
     ========================= -->
<section class="py-5 bg-light text-center">
  <div class="container">
    <!-- Top text and logo -->
    <div class="mb-4">
      <img src="images/NAH44-logo.png" alt="NAH44 Logo" class="mb-3" style="height:45px;">
      <p class="text-muted fs-6 mb-0">
        <strong>NAH44.ME</strong> by NAH44. (V3) NAH44 is being Re-branded as <strong>NAH44.me</strong>,
        all services and tags will remain active as usual always.
        It’s just re-branding the name. Company name remains <strong>NAH44</strong>.
      </p>
    </div>

    <hr class="my-5" style="max-width:800px; margin:auto;">

    <!-- Heading -->
    <h2 class="fw-bold mb-5" style="color:#2c3e50;">Car NAH44 Tag, Features.</h2>

    <!-- Features row -->
    <div class="row justify-content-center g-4">

      <!-- Feature 1 -->
      <div class="col-md-4">
        <div class="p-4 h-100 shadow-sm bg-white rounded-4">
          <div class="icon mb-3">
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center"
                 style="width:60px; height:60px; background-color:#000;">
              <i class="fa-solid fa-car text-warning fs-3"></i>
            </div>
          </div>
          <h5 class="fw-bold mb-2">Car & Bike NAH44 Tag</h5>
          <p class="text-muted mb-3">
            Your contact details will not be shared, but anyone who has any issue with your parked vehicle can contact you.
          </p>
          <a href="parking-tag.php" class="fw-semibold text-warning text-decoration-none">Learn More <i class="fa-solid fa-arrow-right-long ms-1"></i></a>
        </div>
      </div>

      <!-- Feature 2 -->
      <div class="col-md-4">
        <div class="p-4 h-100 shadow-sm bg-white rounded-4">
          <div class="icon mb-3">
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center"
                 style="width:60px; height:60px; background-color:#e8f5e9;">
              <i class="fa-solid fa-phone text-success fs-3"></i>
            </div>
          </div>
          <h5 class="fw-bold mb-2">Masked Calls</h5>
          <p class="text-muted mb-3">
            Your phone number is kept private. You will get Masked Calls, SMS, and WhatsApp messages securely.
          </p>
          <a href="parking-tag.php" class="fw-semibold text-success text-decoration-none">Learn More <i class="fa-solid fa-arrow-right-long ms-1"></i></a>
        </div>
      </div>

      <!-- Feature 3 -->
      <div class="col-md-4">
        <div class="p-4 h-100 shadow-sm bg-white rounded-4">
          <div class="icon mb-3">
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center"
                 style="width:60px; height:60px; background-color:#fdecec;">
              <i class="fa-solid fa-file-pdf text-danger fs-3"></i>
            </div>
          </div>
          <h5 class="fw-bold mb-2">Instant PDF Delivery</h5>
          <p class="text-muted mb-3">
            Need instant delivery? Get instant delivery on your WhatsApp and Email as a PDF. Works offline as well.
          </p>
          <a href="parking-tag.php" class="fw-semibold text-danger text-decoration-none">Learn More <i class="fa-solid fa-arrow-right-long ms-1"></i></a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- =========================
     3️⃣ Product Hero (Image Left, Content Right)
     ========================= -->
<section class="product-hero py-5">
  <div class="container">
    <div class="row align-items-center g-5">
      
      <!-- Left: Product Image -->
      <div class="col-lg-6">
        <!-- Replace with your image path -->
        <img src="images/NAH44-qr-card.png" alt="NAH44 QR Vehicle Tag" class="img-fluid product-hero-img shadow rounded-4">
      </div>

      <!-- Right: Content -->
      <div class="col-lg-6">
        <p class="text-uppercase fw-semibold mb-2 text-muted small letter-1">Car and Bike Parking Tag</p>
        <h2 class="display-6 fw-bold mb-4 product-hero-title">
          Privacy and Security at its Best,<br> NAH44 Vehicle Parking Tag.
        </h2>

        <div class="row g-4 mb-4 product-hero-features">
          <div class="col-sm-6">
            <div class="d-flex">
              <span class="num-badge me-3">1.</span>
              <div>
                <h6 class="fw-semibold mb-1">Private Contact</h6>
                <p class="text-muted mb-0">Your contact details are not shared when someone contacts you.</p>
              </div>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="d-flex">
              <span class="num-badge me-3">2.</span>
              <div>
                <h6 class="fw-semibold mb-1">WhatsApp Update</h6>
                <p class="text-muted mb-0">Receive updates on WhatsApp, SMS, and masked calls.</p>
              </div>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="d-flex">
              <span class="num-badge me-3">3.</span>
              <div>
                <h6 class="fw-semibold mb-1">Upload Files</h6>
                <p class="text-muted mb-0">Add vehicle documents; access securely with OTP.</p>
              </div>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="d-flex">
              <span class="num-badge me-3">4.</span>
              <div>
                <h6 class="fw-semibold mb-1">Emergency Call</h6>
                <p class="text-muted mb-0">Add your emergency contact details in the tag.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Amazon badge (optional) -->
        <div class="mb-4">
          <!-- Replace with your badge image or link -->
          <a href="#" aria-label="Buy on Amazon">
            <img src="images/amazonlogo.png" alt="Buy on Amazon" style="height:42px;">
          </a>
        </div>

        <!-- Add to Cart button -->
        <div class="d-grid">
          <a href="cart.php" class="btn btn-warning btn-lg fw-semibold rounded-4 shadow-sm">
            <i class="fa-solid fa-bag-shopping me-2"></i> Add to Cart
          </a>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- =========================
     4️⃣ Masked Calls / WhatsApp / Emergency (text left, image right)
     ========================= -->
<section class="feature-masked py-5">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Left: Content -->
      <div class="col-lg-6">
        <p class="text-uppercase fw-semibold text-muted small ls-1 mb-2">The Car Parking Tag.</p>

        <h2 class="display-6 fw-bold mb-4 feature-title">
          Masked Calls, SMS, WhatsApp <br class="d-none d-md-inline"> and Emergency Help.
        </h2>

        <!-- Bullets (accordion-style look without JS) -->
        <div class="feature-bullets">

          <div class="feature-bullet">
            <button class="bullet-head" type="button" aria-expanded="true">
              <span class="chev"></span> Upload Files
            </button>
            <p class="bullet-body">
              Add your vehicle documents, access with OTP.
            </p>
          </div>

          <div class="feature-bullet">
            <button class="bullet-head" type="button" aria-expanded="false">
              <span class="chev"></span> Vehicle IN and Out Logs
            </button>
            <p class="bullet-body">
              Societies and corporate can manage vehicle entry logs using the same Tag.
            </p>
          </div>

          <div class="feature-bullet">
            <button class="bullet-head" type="button" aria-expanded="false">
              <span class="chev"></span> One time Buy
            </button>
            <p class="bullet-body">
              Buy the tag once, and access all free services always.
            </p>
          </div>
        </div>

        <!-- Amazon badge -->
        <div class="mt-4 mb-4">
          <!-- replace with your badge if you have one -->
          <a href="#" aria-label="Buy on Amazon">
            <img src="images/amazonlogo.png" alt="Buy now on Amazon" style="height:42px;">
          </a>
        </div>

        <!-- Add to Cart -->
        <div class="d-grid">
          <a href="cart.php" class="btn btn-warning btn-lg fw-semibold rounded-4 feature-cart-btn">
            <i class="fa-solid fa-bag-shopping me-2"></i> Add to Cart
          </a>
        </div>
      </div>

      <!-- Right: Image -->
      <div class="col-lg-6">
        <!-- Replace with your high-res image that matches the screenshot -->
        <img src="images/feature-phone.png" class="img-fluid shadow-sm rounded-4 feature-phone-img"
             alt="Masked Call / WhatsApp UI">
      </div>

    </div>
  </div>
</section>

<!-- =========================
     5️⃣ Availability Section
     ========================= -->
<section class="availability-section py-5 bg-white">
  <div class="container">
    <div class="row align-items-center mb-5">
      <div class="col-md-8">
        <p class="text-uppercase fw-semibold text-muted small ls-1 mb-2">We Are</p>
        <h2 class="fw-bold mb-3" style="color:#2c3e50;">
          We are available on Blinkit, Amazon, Flipkart and in your heart.
        </h2>
      </div>
      <div class="col-md-4">
        <p class="text-muted small mb-0">
          Try our service online to get free and fast delivery.
          Try Blinkit if you are in Noida, Burgeon or Ghaziabad —
          in other cities, try Amazon.
        </p>
      </div>
    </div>

    <!-- Logos Grid -->
    <div class="row justify-content-center g-4 text-center">
      <div class="col-6 col-sm-4 col-md-2">
        <div class="brand-card shadow-sm">
          <img src="images/amazonlogo.png" alt="Amazon" class="img-fluid">
        </div>
      </div>

      <div class="col-6 col-sm-4 col-md-2">
        <div class="brand-card shadow-sm">
          <img src="images/blinkitlogo.png" alt="Blinkit" class="img-fluid">
        </div>
      </div>

      <div class="col-6 col-sm-4 col-md-2">
        <div class="brand-card shadow-sm">
          <img src="images/flipkartlogo.png" alt="Flipkart" class="img-fluid">
        </div>
      </div>

      <div class="col-6 col-sm-4 col-md-2">
        <div class="brand-card shadow-sm">
          <img src="images/googleplaylogo.png" alt="Google Play" class="img-fluid">
        </div>
      </div>

      <div class="col-6 col-sm-4 col-md-2">
        <div class="brand-card shadow-sm">
          <img src="images/appstorelogo.png" alt="App Store" class="img-fluid">
        </div>
      </div>
    </div>
  </div>
</section>


<!-- =========================
     6️⃣ What We Do (image left, text right)
     ========================= -->
<section class="whatwedo-section py-5 bg-white">
  <div class="container">

    <!-- Eyebrow + Big Title -->
    <div class="text-center mb-5">
      <p class="text-uppercase text-muted small ls-1 mb-2">What we do?</p>
      <h2 class="display-6 fw-bold mb-0" style="color:#2c3e50;">
        Offline tags, Enable disable calls and <br class="d-none d-md-inline">
        More, Get APP to manage your tags.
      </h2>
    </div>

    <div class="row align-items-center g-5">
      <!-- Left: Image -->
      <div class="col-lg-6">
        <!-- Replace with your asset -->
        <img src="images/whatwedo-phone.png"
             alt="App screenshot showing tag controls"
             class="img-fluid rounded-4 shadow-sm whatwedo-img">
      </div>

      <!-- Right: Content -->
      <div class="col-lg-6">
        <h4 class="fw-bold mb-2" style="color:#2c3e50;">Car / Bike Parking tag</h4>
        <p class="text-muted mb-4">
          Your contact details will not be shared, but anyone who has any issue
          with your parked vehicle can contact you. We will send you WhatsApp,
          SMS and Masked call.
        </p>

        <ul class="list-unstyled whatwedo-list">
          <li><i class="fa-solid fa-circle-check me-3"></i>Masked Calls + WhatsApp.</li>
          <li><i class="fa-solid fa-circle-check me-3"></i>Emergency Call.</li>
          <li><i class="fa-solid fa-circle-check me-3"></i>One time Buy</li>
          <li><i class="fa-solid fa-circle-check me-3"></i>Vehicle IN and Out Logs</li>
          <li><i class="fa-solid fa-circle-check me-3"></i>Fast Tag Recharge</li>
          <li><i class="fa-solid fa-circle-check me-3"></i>Insurance and PUC reminders</li>
        </ul>

        <a href="parking-tag.php" class="btn btn-dark btn-lg rounded-4 fw-semibold NAH44-apply-btn">
          More Details </a>
      </div>
    </div>
  </div>
</section>


<!-- =========================
     7️⃣ Get NAH44 Tag for Your Business
     ========================= -->
<section class="NAH44-business-section py-5 bg-white">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Left Content -->
      <div class="col-lg-6">
        <h3 class="fw-bold mb-3" style="color:#2c3e50;">Get NAH44 tag for your business</h3>
        <p class="text-muted mb-4">
          Tag with your logo and name. Manage vehicle logs and get special CRM access.
        </p>

        <ul class="list-unstyled NAH44-business-list mb-4">
          <li><i class="fa-solid fa-circle-check me-3"></i>Add your staff to manage vehicle logs</li>
          <li><i class="fa-solid fa-circle-check me-3"></i>Get logo when scanned.</li>
          <li><i class="fa-solid fa-circle-check me-3"></i>Get special CRM access to manage your tags</li>
          <li><i class="fa-solid fa-circle-check me-3"></i>Increase customer loyalty and get branding</li>
          <li><i class="fa-solid fa-circle-check me-3"></i>Dedicated support manager</li>
        </ul>

        <!-- Apply Now button -->
        <a href="https://wa.me/919032677853" class="btn btn-dark btn-lg rounded-4 fw-semibold NAH44-apply-btn">
          Apply Now <i class="fa-brands fa-whatsapp ms-2"></i>
        </a>
      </div>

      <!-- Right Image -->
      <div class="col-lg-6 text-center">
        <img src="images/NAH44-business.png"
             alt="NAH44 tag business co-branded example"
             class="img-fluid rounded-4 shadow-sm NAH44-business-img">
      </div>
    </div>
  </div>
</section>

<!-- =========================
     8️⃣ We Make Tech, for Privacy + Stats & Reviews
     ========================= -->
<section class="metrics-reviews py-5 bg-white">
  <div class="container">
    <div class="row align-items-end gy-4 mb-4">
      <div class="col-lg-6">
        <h2 class="fw-bold mb-2" style="color:#2c3e50;">We Make Tech,<br class="d-none d-md-inline"> for Privacy.</h2>
        <p class="text-muted mb-0">We are customer centric team.</p>
      </div>

      <!-- Stats -->
      <div class="col-lg-6">
        <div class="row text-center g-4">

          <div class="col-4">
            <div class="stat-icon mb-2">
              <i class="fa-solid fa-bullseye"></i>
            </div>
            <div class="h3 fw-bold mb-0" style="color:#2c3e50;">
              <span
                class="counter"
                data-to="950000"
                data-duration="1800"
                data-format="comma"
                data-suffix="+"></span>
            </div>
            <div class="text-muted small">Active tags</div>
          </div>

          <div class="col-4">
            <div class="stat-icon mb-2">
              <i class="fa-solid fa-chart-line"></i>
            </div>
            <div class="h3 fw-bold mb-0" style="color:#2c3e50;">
              <span class="counter" data-to="4" data-duration="1200" data-suffix="x"></span>
            </div>
            <div class="text-muted small">Revenue Growth</div>
          </div>

          <div class="col-4">
            <div class="stat-icon mb-2">
              <i class="fa-solid fa-people-group"></i>
            </div>
            <div class="h3 fw-bold mb-0" style="color:#2c3e50;">
              <span class="counter" data-to="98.7" data-decimals="1" data-duration="1600" data-suffix="%"></span>
            </div>
            <div class="text-muted small">Customer Satisfaction</div>
          </div>

        </div>
      </div>
    </div>

    <!-- Reviews -->
    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <div class="review-card h-100">
          <div class="quote">“</div>
          <div class="stars" aria-label="5 stars">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
          <p class="review-text">
            Good idea and execution.. need to add option for calling also using virtual number system.
          </p>
          <div class="review-author">Google Review</div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="review-card h-100">
          <div class="quote">“</div>
          <div class="stars" aria-label="5 stars">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
          <p class="review-text">
            A must have for all vehicles. More and more people should start using this.
          </p>
          <div class="review-author">Amazon Customer</div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="review-card h-100">
          <div class="quote">“</div>
          <div class="stars" aria-label="5 stars">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
          <p class="review-text">
            I love it. It’s a wonderful product—now you don’t have to leave your number when you park.
          </p>
          <div class="review-author">Amazon Customer</div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="review-card h-100">
          <div class="quote">“</div>
          <div class="stars" aria-label="5 stars">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
          <p class="review-text">
            Good idea and execution.. need to add option for calling also using virtual number system.
          </p>
          <div class="review-author">Google Review</div>
        </div>
      </div>
    </div>

  </div>
</section>


<!-- =========================
     9️⃣ Products Showcase
     ========================= -->
<section class="products-showcase py-5 bg-white">
  <div class="container">

    <!-- Heading -->
    <div class="text-center mb-5">
      <h2 class="fw-bold mb-2" style="color:#2c3e50;">Checkout our products.</h2>
      <p class="lead text-muted mb-0">Visit shop to buy and enter the world of privacy !</p>
    </div>

    <!-- Products -->
    <div class="row g-4">

      <!-- Product 1 -->
      <div class="col-md-6 col-lg-4">
        <article class="product-card h-100">
          <div class="product-media">
            <img src="images/prod-car-tag.jpg" alt="NAH44 Car & Bike Parking Tag" class="img-fluid">
          </div>

          <h5 class="product-title">
            NAH44 Car and Bike Parking Tag, Contact Vehicle Owner without sharing contact details.
          </h5>

          <div class="product-price text-muted">₹ 499</div>

          <a href="cart.php" class="btn btn-warning w-100 rounded-4 fw-semibold product-cta">
            <i class="fa-solid fa-bag-shopping me-2"></i> Add to Cart
          </a>
        </article>
      </div>

      <!-- Product 2 -->
      <div class="col-md-6 col-lg-4">
        <article class="product-card h-100">
          <div class="product-media">
            <img src="images/prod-bike-tags.jpg" alt="2 NAH44 Bike Tags" class="img-fluid">
          </div>

          <h5 class="product-title">
            2 NAH44 Bike Tags, (1 For Bike, 1 For Helmet). Get Help in emergency and Wrong Parking
          </h5>

          <div class="product-price text-muted">₹ 499</div>

          <a href="cart.php" class="btn btn-warning w-100 rounded-4 fw-semibold product-cta">
            <i class="fa-solid fa-bag-shopping me-2"></i> Add to Cart
          </a>
        </article>
      </div>

      <!-- Product 3 -->
      <div class="col-md-6 col-lg-4">
        <article class="product-card h-100">
          <div class="product-media">
            <img src="images/prod-founders-card.jpg" alt="NFC & QR enabled Smart NAH44 Business Card" class="img-fluid">
          </div>

          <h5 class="product-title">
            NFC and QR enabled Smart NAH44 Business Card, Best for freelancers and Influencers
          </h5>

          <div class="product-price text-muted">₹ 599</div>

          <a href="cart.php" class="btn btn-warning w-100 rounded-4 fw-semibold product-cta">
            <i class="fa-solid fa-bag-shopping me-2"></i> Add to Cart
          </a>
        </article>
      </div>

    </div>

    <!-- Shop button -->
    <div class="text-center mt-4">
      <a href="shop.php" class="btn btn-dark btn-lg rounded-4 px-5">Shop</a>
    </div>

  </div>
</section>

<!-- =========================
     🔟 Some of our Special Points
     ========================= -->
<section class="special-points-section py-5 bg-white">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Left: Heading -->
      <div class="col-lg-5">
        <p class="text-uppercase text-muted small ls-1 mb-2">Something Special</p>
        <h2 class="fw-bold mb-3" style="color:#2c3e50;">Some of our<br>Special Points.</h2>
        <p class="text-muted lead mb-0">
          The NAH44, ALL in ONE APP, brings the best features to manage your NAH44 tags.
        </p>
      </div>

      <!-- Right: Icons grid -->
      <div class="col-lg-7">
        <div class="row row-cols-2 row-cols-md-4 g-4 text-center">

          <div class="col">
            <div class="feature-tile">
              <div class="feature-icon"><i class="fa-solid fa-car-burst"></i></div>
              <div class="feature-label">Vehicle Insurance reminders</div>
            </div>
          </div>

          <div class="col">
            <div class="feature-tile">
              <div class="feature-icon"><i class="fa-solid fa-grip-lines-vertical"></i></div>
              <div class="feature-label">Boom Barrier Integration</div>
            </div>
          </div>

          <div class="col">
            <div class="feature-tile">
              <div class="feature-icon"><i class="fa-solid fa-location-dot"></i></div>
              <div class="feature-label">Location Tracking</div>
            </div>
          </div>

          <div class="col">
            <div class="feature-tile">
              <div class="feature-icon"><i class="fa-solid fa-droplet"></i></div>
              <div class="feature-label">Waterproof / Durable Tags</div>
            </div>
          </div>

          <div class="col">
            <div class="feature-tile">
              <div class="feature-icon"><i class="fa-solid fa-user-secret"></i></div>
              <div class="feature-label">Privacy</div>
            </div>
          </div>

          <div class="col">
            <div class="feature-tile">
              <div class="feature-icon"><i class="fa-solid fa-phone"></i></div>
              <div class="feature-label">Masked Calls</div>
            </div>
          </div>

          <div class="col">
            <div class="feature-tile">
              <div class="feature-icon"><i class="fa-solid fa-video"></i></div>
              <div class="feature-label">Video Calls</div>
            </div>
          </div>

          <div class="col">
            <div class="feature-tile">
              <div class="feature-icon"><i class="fa-brands fa-whatsapp"></i></div>
              <div class="feature-label">WhatsApp Integration</div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>


<!-- =========================
     12️⃣ APP MANAGEMENT SECTION
     ========================= -->
<section class="app-management-section py-5">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 text-center">
        <img src="images/app-management-1.png" alt="App Management Screen 1" class="img-fluid phone-mockup">
        <img src="images/app-management-2.png" alt="App Management Screen 2" class="img-fluid phone-mockup ms-n3">
      </div>
      <div class="col-lg-6">
        <p class="text-uppercase text-primary fw-semibold small mb-2">Manage your tag from App</p>
        <h2 class="fw-bold mb-3" style="color:#2c3e50;">APP Management</h2>
        <p class="text-muted mb-4">
          Enable, disable calls, SMS, WhatsApp. Check scan locations, fasTag, download eTag on WhatsApp
          and more. Manage your tag anytime anywhere, disable the complete tag or transfer to a new owner.
        </p>
        <a href="#" class="fw-semibold text-primary text-decoration-none">Buy Now →</a>
      </div>
    </div>
  </div>
</section>


<!-- =========================
     13️⃣ SEARCH + PDF COPY SECTION
     ========================= -->
<section class="search-pdf-section py-5">
  <div class="container-fluid px-4">
    <div class="row g-0">

      <!-- Search Any Vehicle -->
      <div class="col-lg-6 p-5 bg-success-subtle search-section">
        <p class="text-uppercase small text-success fw-semibold mb-2">Search</p>
        <h2 class="fw-bold mb-3" style="color:#2c3e50;">Search Any Vehicle.</h2>
        <p class="text-muted mb-4">
          Search for any vehicle in India even without a tag. Mask call them in case of any urgency
          with their car.
        </p>
        <a href="#" class="fw-semibold text-success text-decoration-none">Download App →</a>

        <div class="mt-4 d-flex justify-content-center justify-content-lg-start gap-3">
          <img src="images/search-vehicle-1.png" alt="Search Vehicle Screen 1" class="img-fluid phone-mockup">
          <img src="images/search-vehicle-2.png" alt="Search Vehicle Screen 2" class="img-fluid phone-mockup">
        </div>
      </div>

      <!-- Free PDF Copy -->
      <div class="col-lg-6 p-5 bg-danger-subtle pdf-section">
        <p class="text-uppercase small text-danger fw-semibold mb-2">Free eTag</p>
        <h2 class="fw-bold mb-3" style="color:#2c3e50;">Free PDF Copy</h2>
        <p class="text-muted mb-4">
          Get instant eTag delivery. Works even offline. Login to download now. Get free replacement
          of physical tag.
        </p>
        <a href="#" class="fw-semibold text-danger text-decoration-none">Login →</a>

        <div class="mt-4 d-flex justify-content-center justify-content-lg-start gap-3">
          <img src="images/free-pdf-1.png" alt="Free PDF Copy Screen 1" class="img-fluid phone-mockup">
          <img src="images/free-pdf-2.png" alt="Free PDF Copy Screen 2" class="img-fluid phone-mockup">
        </div>
      </div>

    </div>
  </div>
</section>


<!-- =========================
     14️⃣ Franchise (video left, content right)
     ========================= -->
<section class="franchise-section py-5 bg-white">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Left: Video -->
      <div class="col-lg-6">
        <div class="video-card ratio ratio-16x9 rounded-4 overflow-hidden shadow-sm">
          <!-- Replace src/poster with your files -->
          <video id="franchiseVideo" class="w-100 h-100" preload="metadata" poster="images/franchise-poster.jpg">
            <source src="videos/franchise.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>

          <!-- Play button overlay -->
          <button class="video-play" type="button" aria-label="Play video">
            <span class="play-icon"></span>
          </button>
        </div>
      </div>

      <!-- Right: Content -->
      <div class="col-lg-6">
        <p class="text-uppercase text-muted small ls-1 mb-2">Let's get franchise and work together.</p>
        <h2 class="fw-bold mb-4" style="color:#2c3e50;">Did you say, Franchise ?</h2>

        <div class="row gy-4">
          <div class="col-sm-6 d-flex">
            <div class="feat-icon me-3"><i class="fa-solid fa-lightbulb"></i></div>
            <div>
              <h5 class="fw-semibold mb-1">2L Min Investment.</h5>
              <p class="text-muted mb-0">Start your reselling or franchise with 2L investment.</p>
            </div>
          </div>

          <div class="col-sm-6 d-flex">
            <div class="feat-icon me-3"><i class="fa-solid fa-people-group"></i></div>
            <div>
              <h5 class="fw-semibold mb-1">Exclusive Rights</h5>
              <p class="text-muted mb-0">City wise exclusive rights.</p>
            </div>
          </div>

          <div class="col-sm-6 d-flex">
            <div class="feat-icon me-3"><i class="fa-solid fa-bullhorn"></i></div>
            <div>
              <h5 class="fw-semibold mb-1">Free Marketing</h5>
              <p class="text-muted mb-0">We will cover your 50% marketing cost.</p>
            </div>
          </div>

          <div class="col-sm-6 d-flex">
            <div class="feat-icon me-3"><i class="fa-solid fa-boxes-packing"></i></div>
            <div>
              <h5 class="fw-semibold mb-1">Order fulfillment</h5>
              <p class="text-muted mb-0">We can fulfil your orders on COD.</p>
            </div>
          </div>

          <div class="col-sm-6 d-flex">
            <div class="feat-icon me-3"><i class="fa-solid fa-user-tie"></i></div>
            <div>
              <h5 class="fw-semibold mb-1">Dedicated Manager</h5>
              <p class="text-muted mb-0">Dedicated support to assist and grow.</p>
            </div>
          </div>

          <div class="col-sm-6 d-flex">
            <div class="feat-icon me-3"><i class="fa-solid fa-handshake"></i></div>
            <div>
              <h5 class="fw-semibold mb-1">Sell assist</h5>
              <p class="text-muted mb-0">We will train your staff to sell and grow.</p>
            </div>
          </div>
        </div>

        <div class="mt-4">
          <a href="https://wa.me/919032677853" class="btn btn-warning btn-lg rounded-4 fw-semibold franchise-cta">
            Talk to franchise manager
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- =========================
     15️⃣ Trusted Users / Investment Section
     ========================= -->
<section class="trusted-section text-center py-5 bg-white">
  <div class="container">
    <h2 class="fw-bold mb-4" style="color:#2c3e50;">
      Trusted by 950,000 users, Buy the tag<br>
      today to join the world of privacy.
    </h2>

    <div class="row justify-content-center mb-4">
      <div class="col-6 col-md-4 mb-3 mb-md-0">
        <h2 class="fw-bold text-warning mb-1">950,000+</h2>
        <p class="text-muted mb-0">Active users</p>
      </div>
      <div class="col-6 col-md-4 mb-3 mb-md-0">
        <h2 class="fw-bold text-warning mb-1">100K+</h2>
        <p class="text-muted mb-0">APP Downloads</p>
      </div>
      <div class="col-6 col-md-4">
        <h2 class="fw-bold text-warning mb-1">4x</h2>
        <p class="text-muted mb-0">Revenue Growth</p>
      </div>
    </div>

    <a href="https://wa.me/919032677853" class="btn btn-warning btn-lg fw-semibold rounded-4 px-5 mt-2 invest-btn">
      Invest us. (40 CR Valuation)
    </a>
  </div>
</section>



<?php include 'footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
