<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>NAH44 Car and Bike Parking Tag | NAH44</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Site CSS -->
  <link href="css/style.css" rel="stylesheet">
  <link href="css/footer.css" rel="stylesheet">

  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: #fff;
      color: #1f2937;
    }

    /* === PRODUCT SECTION === */
    .product-section {
      padding: 80px 40px;
    }

    .product-image img {
      width: 100%;
      border-radius: 12px;
    }

    .product-details {
      padding-left: 40px;
    }

    .product-details h2 {
      font-size: 30px;
      font-weight: 700;
      color: #111827;
      margin-bottom: 18px;
      line-height: 1.3;
    }

    .currency-select { margin-bottom: 10px; }

    .price {
      font-size: 22px;
      font-weight: 600;
      color: #000;
      margin-bottom: 10px;
    }

    .rating i { color: #facc15; margin-right: 2px; }

    .product-desc {
      font-size: 16px;
      line-height: 1.7;
      color: #4b5563;
      margin-top: 20px;
      margin-bottom: 30px;
    }

    /* === BUTTONS === */
    .btn-cart {
      background: #ffd400;
      border: none;
      color: #000;
      font-weight: 600;
      padding: 14px 24px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
      margin-right: 12px;
    }

    .btn-cart i { margin-right: 8px; }
    .btn-cart:hover { background: #ffcc00; }

    .btn-outline-cart {
      background: #fff;
      border: 2px solid #000;
      color: #000;
      font-weight: 600;
      padding: 14px 24px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .btn-outline-cart i { margin-right: 8px; }
    .btn-outline-cart:hover { background: #000; color: #ffd400; }

    .know-more {
      display: inline-block;
      margin-top: 18px;
      font-weight: 500;
      text-decoration: none;
      color: #2563eb;
    }
    .know-more:hover { text-decoration: underline; }

    /* === PRODUCT TABS === */
    .product-tabs {
      padding: 60px 40px 100px;
      border-top: 1px solid #eee;
    }

    .nav-tabs .nav-link {
      border: none;
      font-weight: 600;
      color: #4b5563;
      font-size: 17px;
    }

    .nav-tabs .nav-link.active {
      color: #facc15;
      border-bottom: 3px solid #facc15;
    }

    .tab-content {
      padding-top: 40px;
      color: #374151;
      font-size: 16px;
      line-height: 1.8;
    }

    .tab-content strong { color: #111; }

    .highlight-box {
      border-left: 4px solid #facc15;
      padding-left: 16px;
      margin: 20px 0;
    }

    .highlight-box p { margin: 8px 0; }

    /* Responsive */
    @media (max-width: 991px) {
      .product-section { padding: 60px 20px; }
      .product-details { padding-left: 0; margin-top: 30px; }
      .product-details h2 { font-size: 24px; }
      .product-tabs { padding: 40px 20px; }
    }

    /* === WHATSAPP FLOAT === */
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
      box-shadow: 0 8px 22px rgba(0,0,0,.18);
      color: #fff;
      font-size: 22px;
      z-index: 2000;
    }

    /* === DISQUS STYLING WRAPPER === */
    #disqus_thread {
      margin-top: 30px;
    }
  </style>
</head>

<body>

  <!-- PRODUCT SECTION -->
  <section class="product-section">
    <div class="container">
      <div class="row align-items-center">
        <!-- LEFT: IMAGE -->
        <div class="col-lg-6 col-md-12 product-image">
          <img src="images/carpark-tag.jpg" alt="NAH44 Car and Bike Parking Tag">
        </div>

        <!-- RIGHT: CONTENT -->
        <div class="col-lg-6 col-md-12 product-details">
          <h2>NAH44 Car and Bike Parking Tag,<br>Contact Vehicle Owner without sharing contact details.</h2>

          <div class="currency-select">
            <label for="currency" class="form-label fw-semibold small text-muted">Change Currency</label>
            <select id="currency" class="form-select w-auto d-inline-block ms-2" style="display:inline-block;">
              <option>Rs (India)</option>
              <option>$ (USD)</option>
              <option>€ (Euro)</option>
            </select>
          </div>

          <div class="price">₹ 499</div>

          <div class="rating mb-3">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>

          <p class="product-desc">
            We park our vehicles every day in public places, BUT have we ever thought if the parked vehicle is creating any issues, and if it does, how come someone can reach us? 
            Many of us leave our contact number, which is not a solution.
          </p>

          <a href="cart.php" class="btn btn-cart">
            <i class="fa-solid fa-cart-shopping"></i> Add to Cart
          </a>
          <a href="cart.php" class="btn btn-outline-cart">
            <i class="fa-solid fa-cart-arrow-down"></i> Visit cart
          </a>

          <br>
          <a href="parking-tag.php" class="know-more">Know More</a>
        </div>
      </div>
    </div>
  </section>

  <!-- PRODUCT DETAILS / COMMENTS / DELIVERY -->
  <section class="product-tabs">
    <div class="container">
      <ul class="nav nav-tabs" id="productTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab">Product Details</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="comments-tab" data-bs-toggle="tab" data-bs-target="#comments" type="button" role="tab">Comments</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="delivery-tab" data-bs-toggle="tab" data-bs-target="#delivery" type="button" role="tab">Delivery</button>
        </li>
      </ul>

      <div class="tab-content">
        <!-- Product Details -->
        <div class="tab-pane fade show active" id="details" role="tabpanel">
          <p>We park our vehicles every day in public places, BUT have we ever thought if the parked vehicle is creating any issues, and if it does how come someone can reach us?</p>

          <p>Many of us leave our contact number, which is not a solution but instead more privacy-related problems. Also, access to pen and paper is not always convenient.</p>

          <p><strong>We created this parking Tag, Which is SIMPLE and YET very EFFECTIVE. It Solves the MOST IGNORED yet common Problem.</strong></p>

          <p>Using this Parking Tag, ANYONE with a simple smartphone can contact you if your parked vehicle is creating any issues.</p>

          <div class="highlight-box">
            <p>• If the lights were left on overnight (can cause battery drainage).</p>
            <p>• The vehicle is in a No-Parking area or blocking someone’s exit.</p>
            <p>• Car windows are left open, flat tires, or any other issue with the vehicle.</p>
          </div>

          <p>People call cranes or cops, but to be honest, no one wants their car towed away. If they have the option to contact the vehicle owner, they will contact the owner as the owner may come faster than the cops — and it’s also more polite.</p>

          <p>The contact details are not shared in this process. The call is masked and SMS / WhatsApp is sent by NAH44 Server.</p>

          <p><strong>You can also store emergency contact details here.</strong></p>
        </div>

        <!-- Comments -->
        <div class="tab-pane fade" id="comments" role="tabpanel">
          <h5 class="mb-4">Customer Comments</h5>

          <!-- DISQUS COMMENT SECTION -->
          <div id="disqus_thread"></div>
          <script>
            var disqus_config = function () {
              this.page.url = window.location.href;
              this.page.identifier = "carpark_comments";
            };
            (function() { 
              var d = document, s = d.createElement('script');
              s.src = 'https://YOUR-DISQUS-SHORTNAME.disqus.com/embed.js';  // <-- Replace with your Disqus shortname
              s.setAttribute('data-timestamp', +new Date());
              (d.head || d.body).appendChild(s);
            })();
          </script>
          <noscript>Please enable JavaScript to view the comments powered by Disqus.</noscript>
        </div>

        <!-- Delivery -->
        <div class="tab-pane fade" id="delivery" role="tabpanel">
          <p>We will ship the order within 6 hrs of order confirmation, The delivery is usually by Delhivery, Shadowfax or bluedart. The courier company takes about 3 days for delivery. The Delivery is free of cost from NAH44.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Floating WhatsApp -->
  <a href="https://wa.me/918069409475" class="float-wa" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
  </a>

  <?php include 'footer.php'; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
