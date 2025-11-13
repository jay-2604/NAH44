<?php include 'navbar.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Cart — NAH44</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- site CSS -->
  <link href="css/style.css" rel="stylesheet">
  <link href="css/footer.css" rel="stylesheet">

  <style>
    :root{
      --muted:#6b7280;
      --text:#20303a;
      --accent:#facc15;
      --bg:#fff;
    }
    body {
      margin:0;
      background: #ffffff;
      color: #374151;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }

    .cart-hero {
      background: #23272b;
      color: #fff;
      padding: 44px 0;
      text-align: center;
    }
    .cart-hero h1 { font-size: 48px; margin: 0 0 8px; font-weight:700; letter-spacing:0.6px; }
    .cart-hero p { color: rgba(255,255,255,0.85); margin:0; font-size:16px; }

    .cart-section { padding: 36px 0 80px; }
    .cart-table thead th { border-bottom: 1px solid #eef2f7; padding-bottom: 18px; color:#374151; font-weight:600; }
    .cart-table tbody td { vertical-align: middle; padding: 28px 12px; border-top: 1px solid #f8fafc; color:#374151; }

    .product-thumb { width: 90px; height: 90px; object-fit: cover; border-radius: 6px; box-shadow: 0 6px 18px rgba(0,0,0,0.03); }
    .product-title { font-weight:700; color:var(--text); margin-bottom:6px; font-size:16px; }
    .product-price-small { color:var(--muted); font-size:13px; margin-top:6px; }

    .qty-select {
      min-width:76px;
      border-radius:10px;
      border:1px solid #eef2f7;
      padding:8px 12px;
      background:#fff;
      box-shadow: 0 4px 14px rgba(16,24,40,0.03) inset;
      font-weight:500;
      appearance: none;
    }
    .qty-wrap { display:inline-flex; align-items:center; justify-content:center; }

    .trash { color:var(--muted); cursor:pointer; font-size:18px; }

    .order-summary {
      background: #fff;
      border-radius: 10px;
      padding: 28px;
      border: 1px solid #f1f5f9;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.03);
    }
    .summary-row { display:flex; justify-content:space-between; align-items:center; padding: 14px 0; border-bottom: 1px solid #f3f4f6; color:#374151; }
    .summary-row:last-child { border-bottom:none; font-weight:700; font-size:18px; }
    .checkout-btn {
      background: var(--accent);
      color: #141414;
      border-radius: 10px;
      padding: 14px 20px;
      width: 100%;
      font-size: 18px;
      font-weight:600;
      border: none;
      margin-top:18px;
    }
    .checkout-btn:hover { background:#eab308; }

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
      box-shadow: 0 8px 22px rgba(0,0,0,0.18);
      color: #fff;
      font-size: 22px;
      z-index: 2000;
    }

    @media (max-width: 991px) {
      .product-thumb { width:72px; height:72px; }
      .cart-table thead { display:none; }
      .cart-table tbody td { display:block; padding:12px 0; }
      .order-summary { margin-top:24px; }
    }
  </style>
</head>
<body>

  <!-- Title -->
  <section class="cart-hero">
    <div class="container">
      <h1>Cart</h1>
    </div>
  </section>

  <!-- Main -->
  <section class="cart-section">
    <div class="container">
      <div class="row gx-5">

        <!-- Left: Product list -->
        <div class="col-lg-8">
          <table class="table cart-table">
            <thead>
              <tr>
                <th style="width:58%;">Product</th>
                <th style="width:18%; text-align:center;">Quantity</th>
                <th style="width:16%; text-align:right;">Total</th>
                <th style="width:8%;"></th>
              </tr>
            </thead>
            <tbody id="cart-body">
              <!-- Frontend-only mock row (duplicate for more products if desired) -->
              <tr class="cart-row" data-price="499">
                <td>
                  <div class="d-flex align-items-center gap-3">
                    <img class="product-thumb" src="images/etag-card.png" alt="Product">
                    <div>
                      <div class="product-title">Car Parking Tag (Pack of 2), Allow pe...</div>
                      <div class="product-price-small">(<span>₹</span>499)</div>
                    </div>
                  </div>
                </td>

                <td style="text-align:center;">
                  <div class="qty-wrap">
                    <!-- onchange uses updateRow from js/script.js -->
                    <select class="qty-select" onchange="updateRow(this)">
                      <option value="1" selected>1</option>
                      <option value="2">2</option>
                      <option value="3">3</option>
                      <option value="4">4</option>
                    </select>
                  </div>
                </td>

                <td style="text-align:right;">
                  <div class="row-total" style="font-weight:600; font-size:16px;">₹ <span class="row-total-num">499</span></div>
                </td>

                <td style="text-align:center;">
                  <!-- onclick uses removeRow from js/script.js -->
                  <i class="fa-regular fa-trash-can trash" title="Remove item" onclick="removeRow(this)"></i>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Right: Order summary -->
        <div class="col-lg-4">
          <div class="order-summary">
            <h4 style="margin:0 0 18px; font-weight:700; color:var(--text);">Order Summary</h4>

            <div class="summary-row">
              <div>Subtotal</div>
              <div>₹ <span id="subtotal">499</span></div>
            </div>

            <div class="summary-row">
              <div>Shipping</div>
              <div>Free</div>
            </div>

            <div class="summary-row" style="border-top:1px solid #f3f4f6; margin-top:12px; padding-top:18px;">
              <div>Grand Total</div>
              <div>₹ <span id="grandtotal">499</span></div>
            </div>

            <button class="checkout-btn" onclick="checkoutNow()">Checkout Now !</button>
          </div>
        </div>

      </div>
    </div>
  </section>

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

  <!-- WhatsApp Floating -->
  <a href="https://wa.me/919032677853" class="float-wa" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
  </a>

  <?php include 'footer.php'; ?>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Your existing script file (where you appended the cart helpers) -->
  <script src="js/script.js"></script>

  <!-- Optional inline fallback to initialize totals if script.js didn't run yet -->
  <script>
    // If recalcTotals exists (from script.js), call it on load; harmless if function is already called.
    document.addEventListener('DOMContentLoaded', function () {
      if (typeof window.recalcTotals === 'function') {
        try { window.recalcTotals(); } catch (e) { console.error(e); }
      }
    });
  </script>
</body>
</html>
