<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>NAH44 Shop - NAH44</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap (already used in navbar.php, but safe to include here) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome (optional if not already loaded) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Your main stylesheet -->
  <link href="css/style.css" rel="stylesheet">
  
  <link href="css/footer.css" rel="stylesheet">

  <style>
    /* Small adjustments specifically for shop page */
    .shop-hero {
      background: #23272b;
      color: #fff;
      padding: 44px 0;
      text-align: center;
    }
    .shop-hero h1 { font-size: 48px; margin: 0 0 8px; font-weight:700; letter-spacing:0.6px; }
    .shop-hero p { color: rgba(255,255,255,0.85); margin:0; font-size:16px; }

    /* product card tweaks (uses classes already in style.css) */
    .product-grid { margin-top: 48px; margin-bottom: 64px; }
    .product-card { height: 100%; display:flex; flex-direction:column; justify-content:space-between; padding-bottom:12px; }
    .product-media img { transition: transform .28s ease; }
    .product-media img:hover { transform: scale(1.03); }

    /* price row */
    .product-bottom { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-top:12px; }
    .product-price { font-weight:700; color:#2c3e50; }

    /* small floating whatsapp button like screenshot */
    .float-wa {
      position: fixed;
      right: 18px;
      bottom: 18px;
      z-index: 2000;
      width: 54px; height:54px;
      border-radius: 50%;
      background: #25D366;
      display:flex; align-items:center; justify-content:center;
      box-shadow: 0 8px 22px rgba(0,0,0,.18);
      color: #fff; font-size:22px;
    }
  </style>
</head>
<body>

<!-- Hero / Title -->
<section class="shop-hero">
  <div class="container">
    <h1>NAH44 Shop</h1>
    <p>Some of our products. Checkout, try and you will understand.</p>
  </div>
</section>

<!-- Products Grid -->
<section class="products-showcase product-grid">
  <div class="container">
    <div class="row g-4">
      <!-- Product 1 -->
      <div class="col-12 col-md-6 col-lg-3">
        <article class="product-card rounded-4 p-3">
          <div class="product-media rounded-4 overflow-hidden shadow-sm">
            <img src="images/prod-car-tag.jpg" alt="NAH44 Car & Bike Parking Tag" class="img-fluid">
          </div>

          <div class="mt-3">
            <h5 class="product-title">NAH44 Car and Bike Parking Tag, Contact Vehicle Owner without sharing contact details.</h5>
            <div class="product-bottom">
              <div class="product-price">₹ 499</div>
              <a href="cart.php" class="btn btn-warning btn-sm rounded-4 product-cta">
                <i class="fa-solid fa-bag-shopping me-1"></i> Add to Cart
              </a>
            </div>
          </div>
        </article>
      </div>

      <!-- Product 2 -->
      <div class="col-12 col-md-6 col-lg-3">
        <article class="product-card rounded-4 p-3">
          <div class="product-media rounded-4 overflow-hidden shadow-sm">
            <img src="images/prod-bike-tags.jpg" alt="2 NAH44 Bike Tags" class="img-fluid">
          </div>

          <div class="mt-3">
            <h5 class="product-title">2 NAH44 Bike Tags, (1 For Bike, 1 For Helmet). Get Help in emergency and Wrong Parking</h5>
            <div class="product-bottom">
              <div class="product-price">₹ 499</div>
              <a href="cart.php" class="btn btn-warning btn-sm rounded-4 product-cta">
                <i class="fa-solid fa-bag-shopping me-1"></i> Add to Cart
              </a>
            </div>
          </div>
        </article>
      </div>

      <!-- Product 3 -->
      <div class="col-12 col-md-6 col-lg-3">
        <article class="product-card rounded-4 p-3">
          <div class="product-media rounded-4 overflow-hidden shadow-sm">
            <img src="images/prod-founders-card.jpg" alt="NFC and QR enabled Smart NAH44 Business Card" class="img-fluid">
          </div>

          <div class="mt-3">
            <h5 class="product-title">NFC and QR enabled Smart NAH44 Business Card, Best for freelancers and Influencers</h5>
            <div class="product-bottom">
              <div class="product-price">₹ 599</div>
              <a href="cart.php" class="btn btn-warning btn-sm rounded-4 product-cta">
                <i class="fa-solid fa-bag-shopping me-1"></i> Add to Cart
              </a>
            </div>
          </div>
        </article>
      </div>

      <!-- Product 4 -->
      <div class="col-12 col-md-6 col-lg-3">
        <article class="product-card rounded-4 p-3">
          <div class="product-media rounded-4 overflow-hidden shadow-sm">
            <img src="images/prod-lostfound.jpg" alt="Lost and Found Tag (3 Tags)" class="img-fluid">
          </div>

          <div class="mt-3">
            <h5 class="product-title">(3 Tags) Lost and Found tag, Use With Pets, bags, Purse and passport. (2 Sticker and 1 Ring)</h5>
            <div class="product-bottom">
              <div class="product-price">₹ 499</div>
              <a href="cart.php" class="btn btn-warning btn-sm rounded-4 product-cta">
                <i class="fa-solid fa-bag-shopping me-1"></i> Add to Cart
              </a>
            </div>
          </div>
        </article>
      </div>
    </div>

    <!-- second row (repeat to mimic screenshot with 4 visible items) -->
    <div class="row g-4 mt-2">
      <!-- Reuse same layout for additional cards, or duplicate above and swap images/text -->
      <div class="col-12 col-md-6 col-lg-3">
        <article class="product-card rounded-4 p-3">
          <div class="product-media rounded-4 overflow-hidden shadow-sm">
            <img src="images/prod-car-tag-2.jpg" alt="NAH44 Car Tag Variant" class="img-fluid">
          </div>
          <div class="mt-3">
            <h5 class="product-title">NAH44 Tag (Sticker) - Dashboard / Windshield friendly</h5>
            <div class="product-bottom">
              <div class="product-price">₹ 299</div>
              <a href="cart.php" class="btn btn-warning btn-sm rounded-4 product-cta">
                <i class="fa-solid fa-bag-shopping me-1"></i> Add to Cart
              </a>
            </div>
          </div>
        </article>
      </div>

      <div class="col-12 col-md-6 col-lg-3">
        <article class="product-card rounded-4 p-3">
          <div class="product-media rounded-4 overflow-hidden shadow-sm">
            <img src="images/prod-helmet-tag.jpg" alt="Helmet Tag" class="img-fluid">
          </div>
          <div class="mt-3">
            <h5 class="product-title">Helmet Tag - Stick & Go (Small)</h5>
            <div class="product-bottom">
              <div class="product-price">₹ 199</div>
              <a href="cart.php" class="btn btn-warning btn-sm rounded-4 product-cta">
                <i class="fa-solid fa-bag-shopping me-1"></i> Add to Cart
              </a>
            </div>
          </div>
        </article>
      </div>

      <div class="col-12 col-md-6 col-lg-3">
        <article class="product-card rounded-4 p-3">
          <div class="product-media rounded-4 overflow-hidden shadow-sm">
            <img src="images/prod-business-card-2.jpg" alt="Business Card - Bundle" class="img-fluid">
          </div>
          <div class="mt-3">
            <h5 class="product-title">Business Card Bundle - NFC + QR (2 pcs)</h5>
            <div class="product-bottom">
              <div class="product-price">₹ 899</div>
              <a href="cart.php" class="btn btn-warning btn-sm rounded-4 product-cta">
                <i class="fa-solid fa-bag-shopping me-1"></i> Add to Cart
              </a>
            </div>
          </div>
        </article>
      </div>

      <div class="col-12 col-md-6 col-lg-3">
        <article class="product-card rounded-4 p-3">
          <div class="product-media rounded-4 overflow-hidden shadow-sm">
            <img src="images/prod-accessory-pack.jpg" alt="Accessory Pack" class="img-fluid">
          </div>
          <div class="mt-3">
            <h5 class="product-title">Accessory Pack (Sticker, Ring, Key Tag)</h5>
            <div class="product-bottom">
              <div class="product-price">₹ 349</div>
              <a href="cart.php" class="btn btn-warning btn-sm rounded-4 product-cta">
                <i class="fa-solid fa-bag-shopping me-1"></i> Add to Cart
              </a>
            </div>
          </div>
        </article>
      </div>
    </div>

    <!-- Shop CTA -->
    <div class="text-center mt-5">
      <a href="cart.php" class="btn btn-dark btn-lg rounded-4 px-5">Go to Checkout</a>
    </div>

  </div>
</section>

<!-- =========================
     Currency selector + Feature strip (Free Shipping / Live Support / 2-Years Warranty)
     Insert this after the product grid and before the floating WA button / footer include
     ========================= -->
<section class="shop-utils-section py-4 bg-white">
  <div class="container">
    <!-- Currency selector -->
    <div class="row mb-4">
      <div class="col-lg-6 mx-auto">
        <label for="currencySelect" class="form-label text-secondary fw-semibold">Change Currency</label>
        <select id="currencySelect" class="form-select rounded-pill py-3">
          <option value="INR">Rs (India)</option>
          <option value="USD">USD (United States)</option>
          <option value="AED">AED (UAE)</option>
        </select>
      </div>
    </div>
  </div>
</section>

<!-- Feature strip -->
<section class="shop-features-strip py-5">
  <div class="container">
    <div class="row align-items-start gy-4">

      <div class="col-md-4">
        <div class="feature-block d-flex gap-3">
          <div class="feature-icon-wrap">
            <i class="fa-solid fa-truck-fast fa-2x"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-1">Free Shipping</h5>
            <p class="text-muted mb-0">We will ship the order within 6 hrs of order confirmation. The courier company usually takes about 3 days for delivery.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="feature-block d-flex gap-3">
          <div class="feature-icon-wrap">
            <i class="fa-solid fa-headset fa-2x"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-1">Live Support</h5>
            <p class="text-muted mb-0">Live WhatsApp Support — get your questions answered anytime. Write us on WhatsApp @ +91 9032 6778 53</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="feature-block d-flex gap-3">
          <div class="feature-icon-wrap">
            <i class="fa-solid fa-shield-halved fa-2x"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-1">2-Years Warranty</h5>
            <p class="text-muted mb-0">We provide 2 years warranty for our products and services. Reach out for any issues and we'll help quickly.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- WhatsApp floating CTA -->
<a href="https://wa.me/919032677853" class="float-wa" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
  <i class="fa-brands fa-whatsapp"></i>
</a>

<?php include 'footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  (function(){
    const select = document.getElementById('currencySelect');
    // currency rates (simple demo); replace with live rates when ready
    const rates = { INR: 1, USD: 0.012, AED: 0.044 }; // 1 INR -> 0.012 USD etc (example)
    const symbol = { INR: '₹', USD: '$', AED: 'د.إ' };

    // restore selection
    const saved = localStorage.getItem('shop_currency') || 'INR';
    select.value = saved;

    function formatPrice(valueInINR, cur) {
      const r = rates[cur] || 1;
      const v = valueInINR * r;
      // show rounded value (2 decimals for USD/AED, integer for INR)
      if (cur === 'INR') return symbol[cur] + ' ' + Math.round(v);
      return symbol[cur] + ' ' + v.toFixed(2);
    }

    function updatePrices(cur) {
      document.querySelectorAll('.product-price').forEach(el => {
        // We store the base price in data-base attribute on product-price, if present.
        // If not present, we try to parse the number from the element text (fallback).
        const base = el.dataset.base ? parseFloat(el.dataset.base) : (function(){
          const txt = el.textContent.replace(/[^\d.]/g,'').trim();
          return txt ? parseFloat(txt) : 0;
        })();

        el.textContent = formatPrice(base, cur);
      });
    }

    // initialize: add data-base attributes if missing (reads current numeric text)
    document.querySelectorAll('.product-price').forEach(el => {
      if (!el.dataset.base) {
        const txt = el.textContent.replace(/[^\d.]/g,'').trim();
        el.dataset.base = txt ? parseFloat(txt) : 0;
      }
    });

    // set initial prices
    updatePrices(saved);

    // handle change
    select.addEventListener('change', (e) => {
      const cur = e.target.value;
      localStorage.setItem('shop_currency', cur);
      updatePrices(cur);
    });
  })();
</script>

</body>
</html>
